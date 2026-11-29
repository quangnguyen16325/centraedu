<?php

namespace App\Services\Api;

use App\Constants\HocVienAssessmentConstants;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class HocVienQuizApiService
{
    /**
     * Map a quiz question for a native student client.
     *
     * @param object $question
     *
     * @return array
     */
    public function mapQuestion(object $question): array
    {
        $type = (string)($question->type ?? 'multiple_choice');
        $config = $this->sanitizeQuestionConfig($question, $type);

        return [
            'id' => (int)$question->id,
            'parent_id' => isset($question->parent_id) ? (int)$question->parent_id : null,
            'content' => $config['content_template'] ?? $question->content ?? null,
            'content_format' => 'html',
            'type' => $type,
            'answer_type' => $this->resolveAnswerType($type),
            'points' => (float)($question->points ?? 0),
            'options' => $this->mapOptions($question, $config, $type),
            'config' => $config,
        ];
    }

    /**
     * Map homework bank and group questions without exposing grading keys.
     *
     * @param object $question
     *
     * @return array
     */
    public function mapHomeworkQuestion(object $question): array
    {
        $type = (string)($question->loai ?? $question->question_type ?? 'text');
        $mappedType = match ($type) {
            '1_LUA_CHON', 'CHON_MOT' => 'CHON_MOT',
            'NHIEU_LUA_CHON', 'CHON_NHIEU' => 'CHON_NHIEU',
            'TL_NGAN', 'TL_DAI', 'TU_LUAN', 'text' => 'essay',
            'NOI' => 'matching',
            default => $type,
        };
        $source = clone $question;
        $source->content = $question->noi_dung ?? $question->content ?? '';
        $config = $this->sanitizeQuestionConfig($source, $mappedType);
        $raw = json_decode((string)($question->options_json ?? ''), true);
        $options = collect(is_array($raw) ? ($raw['options'] ?? $raw) : [])
            ->filter(fn (mixed $option): bool => is_array($option) && isset($option['label']))
            ->map(fn (array $option): array => [
                'label' => (string)$option['label'],
                'content' => (string)($option['text'] ?? $option['content'] ?? ''),
                'image_url' => $this->buildMediaUrl($option['image'] ?? null),
            ])->values()->all();

        if ('NOI' === $type) {
            $pairs = json_decode((string)($question->pairs_json ?? '[]'), true);
            $pairs = is_array($pairs) ? $pairs : [];
            $config['matching_left'] = array_map(fn (array $pair, int $index): array => ['key' => (string)$index, 'content' => (string)($pair['left'] ?? '')], $pairs, array_keys($pairs));
            $config['matching_options'] = collect($pairs)->pluck('right')->filter()->unique()->sort()->values()->all();
        }

        $children = collect($question->children ?? [])->map(fn ($child): array => $this->mapHomeworkQuestion((object)$child))->values()->all();
        $answerType = match ($type) {
            'CHON_MOT', '1_LUA_CHON', 'AUDIO_CHON_TRANH' => 'label',
            'CHON_NHIEU', 'NHIEU_LUA_CHON' => 'labels',
            'CUM_CAU_HOI', 'DOC_DOAN_TRAC_NGHIEM', 'AUDIO_TRAC_NGHIEM' => 'question_group',
            default => $this->resolveAnswerType($mappedType),
        };
        $supported = isset($question->id) && 'unsupported' !== $answerType
            && !in_array($answerType, ['uploaded_url', 'coordinates'], true)
            && ('question_group' !== $answerType || !empty($children))
            && (!in_array($answerType, ['label', 'labels'], true) || !empty($options))
            && !in_array(false, array_column($children, 'native_supported'), true);

        return [
            'id' => $question->id ?? null,
            'answer_key' => isset($question->id) ? (string)$question->id : null,
            'content' => $config['content_template'] ?? $source->content,
            'content_format' => 'html',
            'type' => $type,
            'answer_type' => $answerType,
            'options' => array_column($options, 'content'),
            'answer_options' => $options,
            'score' => (float)($question->score ?? $question->diem ?? 1),
            'pairs' => [],
            'config' => $config,
            'children' => $children,
            'native_supported' => $supported,
        ];
    }

    /**
     * Map a quiz question for a published result review.
     *
     * @param object $question
     * @param mixed $selectedAnswer
     *
     * @return array
     */
    public function mapResultQuestion(object $question, mixed $selectedAnswer): array
    {
        $item = $this->mapQuestion($question);
        $isMatching = 'matching' === ($question->type ?? null);
        $item['selected_answer'] = $isMatching
            ? $this->mapMatchingResultAnswer($question, $selectedAnswer)
            : $selectedAnswer;
        $item['correct_answer'] = $isMatching
            ? $this->mapMatchingResultAnswer($question, $this->resolveCorrectAnswer($question))
            : $this->resolveCorrectAnswer($question);
        $item['explanation'] = $question->explanation ?? null;
        $answersById = collect($question->answers ?? [])->keyBy('id');
        $item['options'] = collect($item['options'])
            ->map(function (array $option) use ($answersById): array {
                $answer = $answersById->get($option['id']);
                $option['is_correct'] = $answer && 1 === (int)($answer->is_correct ?? 0);

                return $option;
            })
            ->values()
            ->all();

        return $item;
    }

    /**
     * Store an uploaded quiz answer.
     *
     * @param UploadedFile $file
     * @param string $studentCode
     * @param int $attemptId
     * @param object $question
     *
     * @return array
     */
    public function storeAnswerAttachment(
        UploadedFile $file,
        string $studentCode,
        int $attemptId,
        object $question
    ): array {
        $this->ensureAllowedAttachment($file, (string)$question->type);

        $path = $file->store(
            'quiz/submissions/' . $studentCode . '/' . $attemptId,
            'r2'
        );

        if (!$path) {
            throw new RuntimeException('Không thể tải tệp câu trả lời lên.');
        }

        $url = Storage::disk('r2')->url($path);

        return [
            'question_id' => (int)$question->id,
            'answer_value' => $url,
            'attachment' => [
                'file_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                'size_bytes' => (int)$file->getSize(),
                'url' => $url,
            ],
        ];
    }

    /**
     * Resolve the answer payload type for a question.
     *
     * @param string $type
     *
     * @return string
     */
    public function resolveAnswerType(string $type): string
    {
        return match ($type) {
            'single', 'true_false', 'CHON_MOT', 'AUDIO_CHON_TRANH' => 'answer_id',
            'multiple', 'multiple_choice', 'CHON_NHIEU' => 'answer_ids',
            'short_answer', 'long_answer', 'essay' => 'text',
            'matching' => 'matching_map',
            'DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU' => 'blank_map',
            'VUNG_NONG' => 'coordinates',
            'TAI_FILE', 'GHI_AM', 'VIDEO' => 'uploaded_url',
            'AUDIO_TRAC_NGHIEM' => 'question_group',
            default => 'unsupported',
        };
    }

    /**
     * Validate and normalize a quiz answer snapshot.
     *
     * @param array $answers
     * @param iterable $questions
     * @param array $persistedAnswers
     *
     * @return array
     */
    public function normalizeAnswers(array $answers, iterable $questions, array $persistedAnswers = []): array
    {
        $questionsById = collect($questions)->keyBy(fn (object $question): string => (string)$question->id);
        $normalized = [];

        foreach ($answers as $questionId => $answer) {
            $question = $questionsById->get((string)$questionId);

            if (!$question) {
                throw new RuntimeException('Danh sách câu trả lời chứa câu hỏi không hợp lệ.');
            }

            $answerType = $this->resolveAnswerType((string)$question->type);
            $validOptionIds = collect($question->answers ?? [])
                ->pluck('id')
                ->map(fn (mixed $id): int => (int)$id)
                ->all();

            $normalized[(string)$question->id] = match ($answerType) {
                'answer_id' => $this->normalizeAnswerId($answer, $validOptionIds),
                'answer_ids' => $this->normalizeAnswerIds($answer, $validOptionIds),
                'text' => $this->normalizeTextAnswer($answer),
                'matching_map' => $this->normalizeMatchingAnswerMap($answer, $question),
                'blank_map' => $this->normalizeAnswerMap($answer),
                'coordinates' => $this->normalizeCoordinates($answer),
                'uploaded_url' => $this->resolvePersistedUpload($question, $persistedAnswers),
                'question_group' => null,
                default => throw new RuntimeException('Loại câu hỏi chưa được hỗ trợ trên ứng dụng.'),
            };
        }

        foreach ($questionsById as $question) {
            if ('uploaded_url' !== $this->resolveAnswerType((string)$question->type)) {
                continue;
            }

            $persisted = $persistedAnswers[(string)$question->id] ?? null;

            if (is_string($persisted) && '' !== trim($persisted)) {
                $normalized[(string)$question->id] = $persisted;
            }
        }

        return array_filter($normalized, fn (mixed $answer): bool => null !== $answer);
    }

    /**
     * Map safe answer options without exposing correctness.
     *
     * @param object $question
     * @param array $config
     * @param string $type
     *
     * @return array
     */
    private function mapOptions(object $question, array $config, string $type): array
    {
        $pictureOptions = $config['picture_options'] ?? [];

        return collect($question->answers ?? [])
            ->values()
            ->map(function (object $answer, int $index) use ($pictureOptions, $type): array {
                $picture = $pictureOptions[$index] ?? [];

                return [
                    'id' => (int)$answer->id,
                    'content' => $answer->content ?? null,
                    'match_content' => 'matching' === $type ? null : ($answer->match_content ?? null),
                    'image_url' => $picture['image_url'] ?? null,
                    'label' => $picture['label'] ?? null,
                    'sort_order' => (int)($answer->sort_order ?? 0),
                ];
            })
            ->all();
    }

    /**
     * Build safe native configuration without answer keys.
     *
     * @param object $question
     * @param string $type
     *
     * @return array
     */
    private function sanitizeQuestionConfig(object $question, string $type): array
    {
        $raw = json_decode((string)($question->options_json ?? ''), true);
        $raw = is_array($raw) ? $raw : [];
        $content = (string)($raw['content'] ?? $question->content ?? '');
        $isBlankType = in_array($type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'], true);
        $blanks = $isBlankType ? $this->sanitizeBlanks($raw, $content, $type) : [];

        if ($isBlankType) {
            foreach ($raw['blanks'] ?? [] as $index => $blank) {
                if (is_array($blank) && !empty($blank['placeholder'])) {
                    $blankId = (string)($blank['id'] ?? 'b_' . $index);
                    $content = str_replace((string)$blank['placeholder'], '{{' . $blankId . '}}', $content);
                }
            }
        }

        $contentTemplate = $isBlankType ? $this->sanitizeContentTemplate($content, $blanks) : null;
        $pictureOptions = collect($raw['options'] ?? [])
            ->filter(fn (mixed $option): bool => is_array($option))
            ->map(fn (array $option): array => [
                'label' => $option['label'] ?? null,
                'image_url' => $this->buildMediaUrl($option['image'] ?? null),
            ])
            ->values()
            ->all();
        $pool = collect($blanks)
            ->flatMap(fn (array $blank): array => $blank['options'])
            ->merge($this->splitValues($raw['extra_distractors'] ?? []))
            ->filter(fn (mixed $value): bool => '' !== trim((string)$value))
            ->unique()
            ->values()
            ->all();

        return array_filter([
            'content_template' => $contentTemplate,
            'blanks' => empty($blanks) ? null : $blanks,
            'pool' => empty($pool) ? null : $pool,
            'audio_url' => $this->buildMediaUrl($raw['audio'] ?? null),
            'image_url' => $this->buildMediaUrl($raw['image'] ?? null),
            'sample_audio_url' => $this->buildMediaUrl($raw['sample_audio'] ?? null),
            'picture_options' => empty($pictureOptions) ? null : $pictureOptions,
            'matching_options' => 'matching' === $type ? $this->buildMatchingOptions($question) : null,
            'upload' => $this->buildUploadConfig($type),
        ], fn (mixed $value): bool => null !== $value);
    }

    /**
     * Sanitize blank definitions and remove correct answers.
     *
     * @param array $raw
     * @param string $content
     * @param string $type
     *
     * @return array
     */
    private function sanitizeBlanks(array $raw, string $content, string $type): array
    {
        if (!empty($raw['blanks']) && is_array($raw['blanks'])) {
            return collect($raw['blanks'])
                ->filter(fn (mixed $blank): bool => is_array($blank))
                ->map(function (array $blank, int $index) use ($type): array {
                    $options = $this->splitValues($blank['options'] ?? []);

                    if ('DIEN_KHYET' === $type && count($options) <= 1) {
                        $options = [];
                    }

                    return [
                        'id' => (string)($blank['id'] ?? 'b_' . $index),
                        'placeholder' => '{{' . (string)($blank['id'] ?? 'b_' . $index) . '}}',
                        'options' => $options,
                    ];
                })
                ->values()
                ->all();
        }

        if (!empty($raw['extracted_answers']) && is_array($raw['extracted_answers'])) {
            return collect($raw['extracted_answers'])
                ->map(fn (mixed $answer, int $index): array => [
                    'id' => 'b_' . $index,
                    'placeholder' => '{{b_' . $index . '}}',
                    'options' => $this->splitValues($raw['type_config'][$index]['choices'] ?? []),
                ])
                ->values()
                ->all();
        }

        if (!preg_match_all('/\[([^\]]+)\]/', $content, $matches)) {
            return [];
        }

        return collect($matches[1])
            ->map(function (string $value, int $index) use ($type): array {
                $options = collect(explode('|', $value))
                    ->map(fn (string $option): string => ltrim(trim($option), '*'))
                    ->filter()
                    ->values()
                    ->all();

                if ('DIEN_KHYET' === $type && count($options) <= 1) {
                    $options = [];
                }

                return [
                    'id' => 'b_' . $index,
                    'placeholder' => '{{b_' . $index . '}}',
                    'options' => $options,
                ];
            })
            ->all();
    }

    /**
     * Replace encoded answer placeholders with stable blank markers.
     *
     * @param string $content
     * @param array $blanks
     *
     * @return string
     */
    private function sanitizeContentTemplate(string $content, array $blanks): string
    {
        $index = 0;
        $content = preg_replace_callback('/\[[^\]]+\]/', function () use (&$index): string {
            return '{{b_' . $index++ . '}}';
        }, $content) ?? $content;

        foreach ($blanks as $blank) {
            $placeholder = (string)($blank['placeholder'] ?? '');

            if ('' !== $placeholder && !str_contains($content, '{{' . $blank['id'] . '}}')) {
                $content = str_replace($placeholder, '{{' . $blank['id'] . '}}', $content);
            }
        }

        return $content;
    }

    /**
     * Resolve correct answer data for a published result.
     *
     * @param object $question
     *
     * @return mixed
     */
    private function resolveCorrectAnswer(object $question): mixed
    {
        $type = (string)($question->type ?? '');

        if ('matching' === $type) {
            return collect($question->answers ?? [])->mapWithKeys(
                fn (object $answer): array => [(string)$answer->id => (int)$answer->id]
            )->all();
        }

        if (in_array($type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'], true)) {
            return $this->resolveBlankAnswers($question);
        }

        if ('VUNG_NONG' === $type) {
            $config = json_decode((string)($question->options_json ?? ''), true);

            return is_array($config) ? ($config['coords'] ?? $config['coords_text'] ?? null) : null;
        }

        if ('short_answer' === $type) {
            return collect($question->answers ?? [])
                ->filter(fn (object $answer): bool => 1 === (int)($answer->is_correct ?? 0))
                ->pluck('content')
                ->values()
                ->all();
        }

        if (in_array($type, ['long_answer', 'essay', 'TAI_FILE', 'GHI_AM', 'VIDEO', 'AUDIO_TRAC_NGHIEM'], true)) {
            return null;
        }

        $correctIds = collect($question->answers ?? [])
            ->filter(fn (object $answer): bool => 1 === (int)($answer->is_correct ?? 0))
            ->pluck('id')
            ->map(fn (mixed $id): int => (int)$id)
            ->values()
            ->all();

        return in_array($type, ['multiple', 'multiple_choice', 'CHON_NHIEU'], true)
            ? $correctIds
            : ($correctIds[0] ?? null);
    }

    /**
     * Resolve fill-in answer keys for published review.
     *
     * @param object $question
     *
     * @return array
     */
    private function resolveBlankAnswers(object $question): array
    {
        $config = json_decode((string)($question->options_json ?? ''), true);
        $config = is_array($config) ? $config : [];

        if (!empty($config['blanks']) && is_array($config['blanks'])) {
            return collect($config['blanks'])
                ->filter(fn (mixed $blank): bool => is_array($blank) && isset($blank['id']))
                ->mapWithKeys(fn (array $blank): array => [
                    (string)$blank['id'] => $blank['correct'] ?? null,
                ])
                ->all();
        }

        if (!empty($config['extracted_answers']) && is_array($config['extracted_answers'])) {
            return collect($config['extracted_answers'])
                ->mapWithKeys(fn (mixed $answer, int $index): array => ['b_' . $index => $answer])
                ->all();
        }

        $content = (string)($config['content'] ?? $question->content ?? '');

        if (!preg_match_all('/\[([^\]]+)\]/', $content, $matches)) {
            return [];
        }

        return collect($matches[1])->mapWithKeys(function (string $value, int $index): array {
            $options = collect(explode('|', $value))->map(fn (string $option): string => trim($option));
            $correct = $options->first(fn (string $option): bool => str_starts_with($option, '*'));

            return ['b_' . $index => $correct ? ltrim($correct, '*') : $options->first()];
        })->all();
    }

    /**
     * Build an accessible media URL.
     *
     * @param string|null $url
     *
     * @return string|null
     */
    private function buildMediaUrl(?string $url): ?string
    {
        $url = trim((string)$url);

        if ('' === $url) {
            return null;
        }

        $key = $this->resolveR2Key($url);

        if (!$key) {
            return preg_match('#^https?://#i', $url) ? $url : url('/storage/' . ltrim($url, '/'));
        }

        try {
            return Storage::disk('r2')->temporaryUrl($key, CarbonImmutable::now()->addMinutes(15));
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Resolve an R2 object key from a stored media URL.
     *
     * @param string $url
     *
     * @return string|null
     */
    private function resolveR2Key(string $url): ?string
    {
        if (!preg_match('#^https?://#i', $url)) {
            return ltrim(preg_replace('#^storage/#', '', $url), '/');
        }

        $r2Url = rtrim((string)config('filesystems.disks.r2.url'), '/');

        return '' !== $r2Url && str_starts_with($url, $r2Url . '/')
            ? ltrim(substr($url, strlen($r2Url)), '/')
            : null;
    }

    /**
     * Split a configured list into scalar values.
     *
     * @param mixed $values
     *
     * @return array
     */
    private function splitValues(mixed $values): array
    {
        if (is_string($values)) {
            $values = explode('|', $values);
        }

        return is_array($values) ? array_values($values) : [];
    }

    /**
     * Build upload constraints for file-based questions.
     *
     * @param string $questionType
     *
     * @return array|null
     */
    private function buildUploadConfig(string $questionType): ?array
    {
        $mimeTypes = match ($questionType) {
            'GHI_AM' => HocVienAssessmentConstants::QUIZ_AUDIO_MIME_TYPES,
            'VIDEO' => HocVienAssessmentConstants::QUIZ_VIDEO_MIME_TYPES,
            'TAI_FILE' => HocVienAssessmentConstants::QUIZ_DOCUMENT_MIME_TYPES,
            default => null,
        };

        return $mimeTypes ? [
            'max_size_bytes' => HocVienAssessmentConstants::MAX_UPLOAD_SIZE_KB * 1024,
            'accepted_mime_types' => $mimeTypes,
        ] : null;
    }

    /**
     * Ensure an uploaded answer matches its question type.
     *
     * @param UploadedFile $file
     * @param string $questionType
     *
     * @return void
     */
    private function ensureAllowedAttachment(UploadedFile $file, string $questionType): void
    {
        if (!in_array($questionType, HocVienAssessmentConstants::QUIZ_FILE_ANSWER_TYPES, true)) {
            throw new RuntimeException('Câu hỏi này không nhận câu trả lời dạng tệp.');
        }

        $mimeType = strtolower((string)($file->getMimeType() ?: $file->getClientMimeType()));

        if ('GHI_AM' === $questionType && !in_array($mimeType, HocVienAssessmentConstants::QUIZ_AUDIO_MIME_TYPES, true)) {
            throw new RuntimeException('Tệp ghi âm không đúng định dạng được hỗ trợ.');
        }

        if ('VIDEO' === $questionType && !in_array($mimeType, HocVienAssessmentConstants::QUIZ_VIDEO_MIME_TYPES, true)) {
            throw new RuntimeException('Tệp video không đúng định dạng được hỗ trợ.');
        }

        if ('TAI_FILE' === $questionType && !in_array($mimeType, HocVienAssessmentConstants::QUIZ_DOCUMENT_MIME_TYPES, true)) {
            throw new RuntimeException('Tệp câu trả lời không đúng định dạng được hỗ trợ.');
        }
    }

    /**
     * Normalize a single answer ID.
     *
     * @param mixed $answer
     * @param array $validOptionIds
     *
     * @return int
     */
    private function normalizeAnswerId(mixed $answer, array $validOptionIds): int
    {
        if (!is_numeric($answer) || !in_array((int)$answer, $validOptionIds, true)) {
            throw new RuntimeException('Đáp án được chọn không hợp lệ.');
        }

        return (int)$answer;
    }

    /**
     * Normalize multiple answer IDs.
     *
     * @param mixed $answer
     * @param array $validOptionIds
     *
     * @return array
     */
    private function normalizeAnswerIds(mixed $answer, array $validOptionIds): array
    {
        if (!is_array($answer)) {
            throw new RuntimeException('Danh sách đáp án được chọn không hợp lệ.');
        }

        $answerIds = array_values(array_unique(array_map('intval', $answer)));

        if (array_diff($answerIds, $validOptionIds)) {
            throw new RuntimeException('Danh sách đáp án được chọn không hợp lệ.');
        }

        return $answerIds;
    }

    /**
     * Normalize a text answer.
     *
     * @param mixed $answer
     *
     * @return string
     */
    private function normalizeTextAnswer(mixed $answer): string
    {
        if (!is_string($answer) || mb_strlen($answer) > 50000) {
            throw new RuntimeException('Nội dung câu trả lời không hợp lệ.');
        }

        return $answer;
    }

    /**
     * Normalize an answer map.
     *
     * @param mixed $answer
     *
     * @return array
     */
    private function normalizeAnswerMap(mixed $answer): array
    {
        if (!is_array($answer)) {
            throw new RuntimeException('Dữ liệu ghép đáp án không hợp lệ.');
        }

        foreach ($answer as $key => $value) {
            if ((!is_string($key) && !is_int($key)) || (!is_scalar($value) && null !== $value)) {
                throw new RuntimeException('Dữ liệu ghép đáp án không hợp lệ.');
            }
        }

        return $answer;
    }

    /**
     * Normalize matching tokens to the stored answer IDs used by grading.
     *
     * @param mixed $answer
     * @param object $question
     *
     * @return array
     */
    private function normalizeMatchingAnswerMap(mixed $answer, object $question): array
    {
        if (!is_array($answer)) {
            throw new RuntimeException('Dữ liệu ghép đáp án không hợp lệ.');
        }

        $answerIds = collect($question->answers ?? [])->pluck('id')->map(fn (mixed $id): int => (int)$id);
        $targets = $answerIds->mapWithKeys(fn (int $answerId): array => [
            $this->buildMatchingToken((int)$question->id, $answerId) => $answerId,
        ]);
        $normalized = [];

        foreach ($answer as $leftId => $targetToken) {
            if (!is_numeric($leftId)
                || !$answerIds->containsStrict((int)$leftId)
                || !is_string($targetToken)
                || !$targets->has($targetToken)
            ) {
                throw new RuntimeException('Dữ liệu ghép đáp án không hợp lệ.');
            }

            $normalized[(string)(int)$leftId] = $targets->get($targetToken);
        }

        return $normalized;
    }

    /**
     * Build shuffled matching targets without exposing their source answer IDs.
     *
     * @param object $question
     *
     * @return array
     */
    private function buildMatchingOptions(object $question): array
    {
        return collect($question->answers ?? [])
            ->map(fn (object $answer): array => [
                'token' => $this->buildMatchingToken((int)$question->id, (int)$answer->id),
                'content' => $answer->match_content ?? null,
            ])
            ->sortBy('token')
            ->values()
            ->all();
    }

    /**
     * Build an opaque stable token for a matching target.
     *
     * @param int $questionId
     * @param int $answerId
     *
     * @return string
     */
    private function buildMatchingToken(int $questionId, int $answerId): string
    {
        return substr(hash_hmac('sha256', $questionId . ':' . $answerId, (string)config('app.key')), 0, 24);
    }

    /**
     * Map stored matching answer IDs back to native target tokens.
     *
     * @param object $question
     * @param mixed $answer
     *
     * @return array
     */
    private function mapMatchingResultAnswer(object $question, mixed $answer): array
    {
        if (!is_array($answer)) {
            return [];
        }

        return collect($answer)->mapWithKeys(fn (mixed $answerId, mixed $leftId): array => [
            (string)$leftId => $this->buildMatchingToken((int)$question->id, (int)$answerId),
        ])->all();
    }

    /**
     * Normalize hotspot coordinates.
     *
     * @param mixed $answer
     *
     * @return array
     */
    private function normalizeCoordinates(mixed $answer): array
    {
        if (!is_array($answer) || !is_numeric($answer['x'] ?? null) || !is_numeric($answer['y'] ?? null)) {
            throw new RuntimeException('Tọa độ câu trả lời không hợp lệ.');
        }

        $x = (float)$answer['x'];
        $y = (float)$answer['y'];

        if ($x < 0 || $x > 100 || $y < 0 || $y > 100) {
            throw new RuntimeException('Tọa độ câu trả lời không hợp lệ.');
        }

        return ['x' => $x, 'y' => $y];
    }

    /**
     * Resolve a previously uploaded answer URL.
     *
     * @param object $question
     * @param array $persistedAnswers
     *
     * @return string|null
     */
    private function resolvePersistedUpload(object $question, array $persistedAnswers): ?string
    {
        $answer = $persistedAnswers[(string)$question->id] ?? null;

        return is_string($answer) && '' !== trim($answer) ? $answer : null;
    }
}

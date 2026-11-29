<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Repository\Center\ExamRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class JftExamService
{
    public const LANGUAGES = ['ja' => 'Tiếng Nhật', 'en' => 'Tiếng Anh', 'zh' => 'Tiếng Trung', 'vi' => 'Tiếng Việt', 'ko' => 'Tiếng Hàn'];

    public function __construct(private readonly ExamRepository $repository)
    {
    }

    /**
     * Assign configured Mondai scores to countable questions in order.
     *
     * @param int $examId
     *
     * @return void
     */
    public function applyQuestionPoints(int $examId): void
    {
        [$mondais, $questions] = $this->repository->getJftQuestionPointRows($examId);
        $parents = array_fill_keys($questions->pluck('parent_id')->filter()->all(), true);
        $questionsById = $questions->keyBy('id');
        $positions = [];
        $updates = [];

        foreach ($this->orderQuestionTree($questions) as $question) {
            if ('group_header' === $question->type || isset($parents[$question->id])) {
                continue;
            }

            $mondaiId = $question->mondai_id ?: ($questionsById->get($question->parent_id)->mondai_id ?? null);
            $points = json_decode($mondais->get($mondaiId)->question_points_json ?? 'null', true);
            $position = $positions[$mondaiId] ?? 0;
            $positions[$mondaiId] = $position + 1;

            if (is_array($points) && array_key_exists($position, $points) && (float)$question->points !== (float)$points[$position]) {
                $updates[(int)$question->id] = (float)$points[$position];
            }
        }

        $this->repository->updateConfiguredQuestionPoints($examId, $updates);
    }

    /**
     * Validate existing question translations before changing a section language.
     *
     * @param int $examId
     * @param array $sections
     *
     * @return void
     */
    public function validateSectionLanguages(int $examId, array $sections): void
    {
        $existing = $this->repository->getPopulatedSectionLanguages($examId);
        $changed = [];

        foreach ($sections as $section) {
            $current = $existing->get($section['section_code'] ?? '');

            if ($current && !empty($section['prompt_language_code']) && ($current->prompt_language_code ?? '') !== $section['prompt_language_code']) {
                $changed[$section['section_code']] = $section;
            }
        }

        if ([] === $changed) {
            return;
        }

        $questions = $this->repository->getSectionQuestionPrompts($examId, array_keys($changed))->groupBy('section_code');
        $errors = [];

        foreach ($changed as $code => $section) {
            $sectionQuestions = $questions->get($code, collect());
            $questionsById = $sectionQuestions->keyBy('id');
            $languages = collect([$code => $section['prompt_language_code']]);

            foreach ($sectionQuestions as $question) {
                $language = $this->questionPromptLanguage($question, $languages, $questionsById);

                if (!$language) {
                    continue;
                }

                try {
                    $this->prompt($question->content_translations_json ?? null, $language, (string)$question->content, '#' . $question->id);
                } catch (ValidationException $exception) {
                    $errors[] = 'Phần "' . $section['section_name'] . '": ' . $exception->getMessage();
                }
            }
        }

        if ([] !== $errors) {
            throw ValidationException::withMessages(['sections_json' => $errors]);
        }
    }

    /**
     * Group prompt validation messages without changing the validation contract.
     *
     * @param array $messages
     * @param int|null $examId
     *
     * @return array
     */
    public function groupPromptErrors(array $messages, ?int $examId = null): array
    {
        $groups = [];
        $other = [];

        foreach ($messages as $message) {
            if (!preg_match('/^Phần "(.*)": Câu hỏi #([0-9]+) chưa có nội dung (.+?)\. Hãy bổ sung bản ngôn ngữ này hoặc chọn câu hỏi khác\.$/us', $message, $matches)) {
                $other[] = $message;
                continue;
            }

            $key = json_encode([$matches[1], $matches[3]]);
            $groups[$key] ??= ['section_name' => $matches[1], 'language' => $matches[3], 'question_ids' => []];
            $groups[$key]['question_ids'][(int)$matches[2]] = (int)$matches[2];
        }

        $numbers = [];

        if ([] !== $groups && null !== $examId) {
            $outline = $this->repository->getQuestionOutline($examId);
            $parents = array_fill_keys($outline->pluck('parent_id')->filter()->all(), true);
            $number = 0;

            foreach ($this->orderQuestionTree($outline) as $question) {
                if (!isset($parents[$question->id]) && !in_array($question->type, KiemTraCuoiHocPhanConstants::DISPLAY_ONLY_TYPES, true)) {
                    $numbers[$question->id] = ++$number;
                }
            }
        }

        return ['groups' => array_values($groups), 'other' => $other, 'question_numbers' => $numbers];
    }

    /**
     * Preserve existing per-question scores when opening the new editor.
     *
     * @param int $examId
     *
     * @return array
     */
    public function initialQuestionPoints(int $examId): array
    {
        $rows = $this->repository->getLegacyJftScoreRows($examId);
        $parents = array_fill_keys($rows->pluck('parent_id')->filter()->all(), true);
        $slots = [];
        $metadata = $rows->keyBy('mondai_id');

        foreach ($this->orderQuestionTree($rows) as $question) {
            if ('group_header' !== $question->type && !isset($parents[$question->id])) {
                $slots[$question->mondai_id][] = (float)$question->points;
            }
        }

        foreach ($slots as $id => &$points) {
            $count = max(0, (int)$metadata[$id]->question_count);
            $points = array_slice($points, 0, $count);
            $missing = $count - count($points);
            $remaining = max(0, (int)round(((float)$metadata[$id]->total_score - array_sum($points)) * 100));

            for ($index = 0; $index < $missing; $index++) {
                $points[] = (intdiv($remaining, $missing) + ($index < $remaining % $missing ? 1 : 0)) / 100;
            }
        }
        unset($points);

        return $slots;
    }

    /**
     * Load custom scores once for random generation and preview.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function randomPointConfiguration(int $examId): Collection
    {
        return $this->repository->getJftMondaiPoints($examId);
    }

    /**
     * Select learner-facing prompts without replacing the editable source content.
     *
     * @param object $exam
     * @param Collection $questions
     * @param Collection $sections
     *
     * @return Collection
     */
    public function localizeQuestions(object $exam, Collection $questions, Collection $sections): Collection
    {
        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== ($exam->framework_code ?? null)) {
            return $questions;
        }

        $languages = $sections->pluck('prompt_language_code', 'section_code');
        $questionsById = $questions->keyBy('id');

        return $questions->map(function ($question) use ($languages, $questionsById) {
            $language = $this->questionPromptLanguage($question, $languages, $questionsById);

            if (!$language) {
                return $question;
            }

            $localized = clone $question;
            $localized->jft_original_prompt = $question->content;
            $localized->jft_prompt_language = $language;
            $localized->content = $this->prompt($question->content_translations_json ?? null, $language, (string)$question->content, (string)$question->id);

            return $localized;
        });
    }

    /**
     * Prepare authoring display prompts while preserving editable source content.
     *
     * @param object $exam
     * @param Collection $questions
     * @param Collection $sections
     *
     * @return array
     */
    public function authoringPromptContents(object $exam, Collection $questions, Collection $sections): array
    {
        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== ($exam->framework_code ?? null)) {
            return [];
        }

        $languages = $sections->pluck('prompt_language_code', 'section_code');
        $contents = [];

        foreach ($questions as $question) {
            $language = $languages->get($question->section_code ?? '');

            if (!$language || in_array($question->type ?? '', KiemTraCuoiHocPhanConstants::DISPLAY_ONLY_TYPES, true)) {
                continue;
            }

            $translations = $this->translations($question->content_translations_json ?? null);

            if (isset(self::LANGUAGES[$language], $translations[$language])) {
                $contents[$question->id] = $translations[$language];
            }
        }

        return $contents;
    }

    /**
     * Apply selected prompts and scores before creating random snapshots.
     *
     * @param Collection $questions
     * @param object $section
     * @param Collection $mondais
     *
     * @return Collection
     */
    public function configureRandomQuestions(Collection $questions, object $section, Collection $mondais): Collection
    {
        if (empty($section->prompt_language_code) && $mondais->isEmpty()) {
            return $questions;
        }

        $positions = [];

        return $questions->map(function ($question) use ($section, $mondais, &$positions) {
            $question = clone $question;
            $question->noi_dung = $this->prompt($question->content_translations_json ?? null, $section->prompt_language_code ?? null, (string)$question->noi_dung, (string)$question->id);
            $mondaiId = (int)($question->mondai_id ?? 0);
            $points = json_decode($mondais->get($mondaiId)->question_points_json ?? 'null', true);
            $position = $positions[$mondaiId] ?? 0;
            $positions[$mondaiId] = $position + 1;

            if (is_array($points) && array_key_exists($position, $points)) {
                $question->points_override = (float)$points[$position];
            }

            return $question;
        });
    }

    /**
     * Read translations while preserving older clients that omit the option.
     *
     * @param Request $request
     * @param string|null $existing
     *
     * @return array
     */
    public function requestTranslations(Request $request, ?string $existing = null): array
    {
        if ($request->has('content_translations_enabled') && !$request->boolean('content_translations_enabled')) {
            return [];
        }

        $translations = $this->translations($request->input('content_translations', $existing));

        if ($request->boolean('content_translations_enabled') && [] === $translations) {
            throw ValidationException::withMessages(['content_translations' => 'Hãy thêm ít nhất một ngôn ngữ và nhập nội dung câu hỏi.']);
        }

        return $translations;
    }

    /**
     * Normalize question prompt translations.
     *
     * @param mixed $value
     *
     * @return array
     */
    public function translations(mixed $value): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true);

            if (JSON_ERROR_NONE !== json_last_error()) {
                throw ValidationException::withMessages(['content_translations' => 'Dữ liệu nội dung đa ngôn ngữ không hợp lệ.']);
            }
        }

        if (null === $value) {
            return [];
        }

        if (!is_array($value) || count($value) > count(self::LANGUAGES)) {
            throw ValidationException::withMessages(['content_translations' => 'Danh sách ngôn ngữ nội dung câu hỏi không hợp lệ.']);
        }

        foreach ($value as $language => $content) {
            if (!isset(self::LANGUAGES[$language]) || !is_string($content) || mb_strlen($content) > 100000
                || '' === trim(html_entity_decode(strip_tags($content), ENT_QUOTES, 'UTF-8'))) {
                throw ValidationException::withMessages(['content_translations' => 'Mỗi ngôn ngữ phải có nội dung câu hỏi và thuộc danh sách Nhật, Anh, Trung, Việt, Hàn.']);
            }
        }

        return $value;
    }

    /**
     * Check whether an exam uses a single shared timer.
     *
     * @param object $exam
     *
     * @return bool
     */
    public function usesWholeExamTimer(object $exam): bool
    {
        $config = json_decode((string)($exam->config_json ?? ''), true) ?: [];

        return KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === ($exam->framework_code ?? null)
            && 'whole_exam' === ($config['jft_timing_mode'] ?? null);
    }

    /**
     * Check the shared deadline using the stored attempt start.
     *
     * @param object $exam
     * @param object $attempt
     * @param int $graceSeconds
     *
     * @return bool
     */
    public function hasExpired(object $exam, object $attempt, int $graceSeconds = 0): bool
    {
        return $this->usesWholeExamTimer($exam) && !empty($attempt->started_at)
            && now()->greaterThanOrEqualTo(Carbon::parse($attempt->started_at)->addSeconds(max(1, (int)$exam->duration_minutes) * 60 + $graceSeconds));
    }

    /**
     * Reject late answer changes while allowing the final submit to arrive.
     *
     * @param object $exam
     * @param object $attempt
     * @param array $answers
     *
     * @return array
     */
    public function submissionAnswers(object $exam, object $attempt, array $answers): array
    {
        return $this->hasExpired($exam, $attempt, 5)
            ? (json_decode((string)($attempt->answers ?? '{}'), true) ?: []) : $this->sectionAnswers($exam, $attempt, $answers);
    }

    /**
     * Accept changes only to the active section of a shared-clock JFT attempt.
     *
     * @param object $exam
     * @param object $attempt
     * @param array $answers
     * @param array|null $sectionState
     *
     * @return array
     */
    public function sectionAnswers(object $exam, object $attempt, array $answers, ?array $sectionState = null): array
    {
        $state = $sectionState ?? (json_decode((string)($attempt->section_state_json ?? ''), true) ?: []);

        if (!$this->usesWholeExamTimer($exam) || empty($state['sections'])) {
            return $answers;
        }

        $current = $state['sections'][$state['current_section_index'] ?? 0] ?? [];
        $editable = array_fill_keys($current['question_ids'] ?? [], true);
        $stored = json_decode((string)($attempt->answers ?? '{}'), true) ?: [];
        $metadata = array_filter($answers, static fn ($key) => !is_numeric($key), ARRAY_FILTER_USE_KEY);

        return array_replace(array_diff_key($stored, $editable), array_intersect_key($answers, $editable), $metadata);
    }

    /**
     * Select an explicitly configured prompt language without falling back.
     *
     * @param mixed $translations
     * @param string|null $language
     * @param string $fallback
     * @param string $identifier
     *
     * @return string
     */
    public function prompt(mixed $translations, ?string $language, string $fallback, string $identifier): string
    {
        if (null === $language || '' === $language) {
            return $fallback;
        }

        $items = $this->translations($translations);

        if (!isset(self::LANGUAGES[$language]) || !isset($items[$language])) {
            $label = self::LANGUAGES[$language] ?? $language;

            throw ValidationException::withMessages(['content_translations' => "Câu hỏi {$identifier} chưa có nội dung {$label}. Hãy bổ sung bản ngôn ngữ này hoặc chọn câu hỏi khác."]);
        }

        return $items[$language];
    }

    /**
     * Resolve prompt languages consistently for validation and learner display.
     *
     * @param object $question
     * @param Collection $languages
     * @param Collection $questionsById
     *
     * @return string|null
     */
    private function questionPromptLanguage(object $question, Collection $languages, Collection $questionsById): ?string
    {
        $language = $languages->get($question->section_code ?? '');

        if (!$language || in_array($question->type ?? '', KiemTraCuoiHocPhanConstants::DISPLAY_ONLY_TYPES, true)) {
            return null;
        }

        $parentType = $questionsById->get($question->parent_id ?? null)->type ?? null;

        if (empty($question->content_translations_json) && in_array($parentType, ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)) {
            return null;
        }

        return $language;
    }

    /**
     * Keep child score slots in the same order as their displayed parent groups.
     *
     * @param Collection $questions
     *
     * @return array
     */
    private function orderQuestionTree(Collection $questions): array
    {
        $children = $questions->groupBy(fn ($question) => (int)($question->parent_id ?? 0));
        $ordered = [];
        $visited = [];
        $visit = function (object $question) use (&$visit, &$ordered, &$visited, $children): void {
            if (isset($visited[$question->id])) {
                return;
            }

            $visited[$question->id] = true;
            $ordered[] = $question;

            foreach ($children->get((int)$question->id, collect()) as $child) {
                $visit($child);
            }
        };

        foreach ($children->get(0, collect()) as $question) {
            $visit($question);
        }

        foreach ($questions as $question) {
            $visit($question);
        }

        return $ordered;
    }
}

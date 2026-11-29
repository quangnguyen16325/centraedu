<?php

namespace App\Services\Center;

use App\Repository\Center\QuizRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class QuizBankImportService
{
    private const MANUAL_GRADING_TYPES = QuizAttemptAndSubmissionService::MANUAL_GRADING_TYPES;

    public function __construct(
        private readonly QuizRepository $repository
    ) {
    }

    /**
     * Import questions from exam.
     *
     * @param int $quizId
     * @param array $examQuestionIds
     *
     * @return int
     */
    public function importQuestionsFromExam(int $quizId, array $examQuestionIds, callable $addQuestion): int
    {
        $addedCount = 0;
        $questionBankIds = [];

        foreach ($examQuestionIds as $examQuestionId) {
            $rawId = (string)$examQuestionId;

            if (str_starts_with($rawId, 'dethi_qb_')) {
                $questionBankIds[] = (int)str_replace('dethi_qb_', '', $rawId);
                continue;
            }

            $question = DB::table('table_center_exam_question')->find($examQuestionId);

            if (!$question) {
                continue;
            }

            $answers = DB::table('table_center_exam_answer')
                ->where('question_id', $examQuestionId)
                ->get()
                ->map(fn ($answer) => (array)$answer)
                ->toArray();

            if ($addQuestion($quizId, [
                'type' => $question->type,
                'content' => $question->content,
                'explanation' => $question->explanation,
                'answers' => $answers,
            ])) {
                $addedCount++;
            }
        }

        if (!empty($questionBankIds)) {
            $addedCount += $this->importQuestions($quizId, $questionBankIds);
        }

        return $addedCount;
    }

    /**
     * Get ajax group items.
     *
     * @param int $groupId
     *
     * @return Collection
     */
    public function getAjaxGroupItems(int $groupId): Collection
    {
        return DB::table('table_center_question_group_item')
            ->where('group_id', $groupId)
            ->orderBy('thu_tu')
            ->get()
            ->map(fn ($item) => $this->mapGroupItemForPreview($item, $groupId))
            ->values();
    }

    /**
     * Get ajax exams.
     *
     * @return Collection
     */
    public function getAjaxExams(): Collection
    {
        $exams = DB::table('table_center_exam')
            ->select('id', 'title', 'status', DB::raw('(SELECT COUNT(*) FROM table_center_exam_question WHERE exam_id = table_center_exam.id) AS so_cau'))
            ->orderByDesc('id')
            ->get();

        $deThis = DB::table('table_center_de_thi')
            ->select('id', 'ten as title', 'trang_thai_lam as status', 'so_cau')
            ->orderByDesc('id')
            ->get();

        $merged = collect();

        foreach ($exams as $exam) {
            $exam->id = 'exam_' . $exam->id;
            $exam->title = '[Thi HP] ' . $exam->title;
            $merged->push($exam);
        }

        foreach ($deThis as $deThi) {
            $deThi->id = 'dethi_' . $deThi->id;
            $deThi->title = '[Đề thi] ' . $deThi->title;
            $merged->push($deThi);
        }

        return $merged;
    }

    /**
     * Get ajax exam questions.
     *
     * @param string $examId
     *
     * @return array|Collection
     */
    public function getAjaxExamQuestions(string $examId): array|Collection
    {
        if (!str_starts_with($examId, 'dethi_')) {
            $id = (int)str_replace('exam_', '', $examId);
            $questions = $this->repository->getExamQuestions($id);
            $questionIds = $questions->pluck('id')->map(fn ($questionId) => (int)$questionId)->all();
            $answersByQuestion = $this->repository->getAnswersByQuestionIds($questionIds);

            foreach ($questions as $question) {
                $question->answers = $answersByQuestion[(int)$question->id] ?? collect();
            }

            return $questions;
        }

        $id = (int)str_replace('dethi_', '', $examId);
        $deThi = DB::table('table_center_de_thi')->find($id);

        if (!$deThi) {
            return [];
        }

        return $this->getQuestionsFromDeThiSource($deThi);
    }

    /**
     * Import questions.
     *
     * @param int $quizId
     * @param array $qbIds
     *
     * @return int
     */
    public function importQuestions(int $quizId, array $qbIds): int
    {
        $maxOrder = DB::table('table_center_quiz_question')->where('quiz_id', $quizId)->max('sort_order') ?? 0;
        $questions = DB::table('table_center_question_bank')->whereIn('id', $qbIds)->get();
        $added = 0;

        foreach ($questions as $q) {
            if ($this->copyFromBank($quizId, $q, ++$maxOrder)) {
                $added++;
            } else {
                $maxOrder--;
            }
        }

        return $added;
    }

    /**
     * Import group.
     *
     * @param int $quizId
     * @param int $groupId
     *
     * @return int
     */
    public function importGroup(int $quizId, int $groupId): int
    {
        $maxOrder = DB::table('table_center_quiz_question')->where('quiz_id', $quizId)->max('sort_order') ?? 0;
        $added = 0;

        $items = $this->loadGroupItemsForImport(
            DB::table('table_center_question_group_item')
                ->where('group_id', $groupId)
                ->orderBy('thu_tu')
                ->get()
        );

        foreach ($items as $q) {
            if ($this->copyFromBank($quizId, $q, ++$maxOrder)) {
                $added++;
            } else {
                $maxOrder--;
            }
        }

        return $added;
    }

    /**
     * Import group items.
     *
     * @param int $quizId
     * @param array $refs
     *
     * @return int
     */
    public function importGroupItems(int $quizId, array $refs): int
    {
        $maxOrder = DB::table('table_center_quiz_question')->where('quiz_id', $quizId)->max('sort_order') ?? 0;
        $added = 0;

        $items = $this->loadGroupItemsForImport(
            DB::table('table_center_question_group_item')
                ->whereIn('id', collect($refs)
                    ->map(fn ($ref) => $this->parseGroupItemRef((string)$ref)['item_id'] ?? null)
                    ->filter()
                    ->values()
                    ->all())
                ->orderBy('thu_tu')
                ->get()
        )->keyBy('ref_id');

        foreach ($refs as $ref) {
            $parsedRef = $this->parseGroupItemRef((string)$ref);

            if (!$parsedRef) {
                continue;
            }

            $lookup = $parsedRef['group_id'] . ':' . $parsedRef['item_id'];
            $q = $items->get($lookup);

            if (!$q) {
                continue;
            }

            if ($this->copyFromBank($quizId, $q, ++$maxOrder)) {
                $added++;
            } else {
                $maxOrder--;
            }
        }

        return $added;
    }

    /**
     * Generate random quiz.
     *
     * @param int $quizId
     * @param int $count
     * @param int|null $monhocId
     * @param string|null $doKho
     * @param int|null $categoryId
     *
     * @return int
     */
    public function generateRandomQuiz(int $quizId, int $count, ?int $monhocId = null, ?string $doKho = null, ?int $categoryId = null): int
    {
        $query = DB::table('table_center_question_bank');

        if ($monhocId) {
            $query->where('monhoc_id', $monhocId);
        }

        if ($doKho) {
            $query->where('do_kho', $doKho);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $questions = $query->inRandomOrder()->limit($count)->get();
        $added = 0;
        $maxOrder = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)->max('sort_order') ?? 0;

        foreach ($questions as $q) {
            if ($this->copyFromBank($quizId, $q, ++$maxOrder)) {
                $added++;
            } else {
                $maxOrder--;
            }
        }

        return $added;
    }

    /**
     * Get question bank stats.
     *
     * @return array
     */
    public function getQuestionBankStats(): array
    {
        return [
            'total' => DB::table('table_center_question_bank')->count(),
            'by_difficulty' => DB::table('table_center_question_bank')
            ->select('do_kho', DB::raw('COUNT(*) as cnt'))
            ->groupBy('do_kho')->get()->toArray(),
            'by_subject' => DB::table('table_center_question_bank AS qb')
            ->leftJoin('table_center_monhoc AS m', 'qb.monhoc_id', '=', 'm.id')
            ->select('qb.monhoc_id', 'm.ten_monhoc', DB::raw('COUNT(*) as cnt'))
            ->groupBy('qb.monhoc_id', 'm.ten_monhoc')->get()->toArray(),
            'by_category' => DB::table('table_center_question_bank AS qb')
            ->leftJoin('table_center_category AS c', 'qb.category_id', '=', 'c.id')
            ->select('qb.category_id', 'c.ten', DB::raw('COUNT(*) as cnt'))
            ->groupBy('qb.category_id', 'c.ten')->get()->toArray(),
        ];
    }

    /**
     * Map group item for preview.
     *
     * @param object $item
     * @param int $groupId
     *
     * @return stdClass
     */
    private function mapGroupItemForPreview(object $item, int $groupId): stdClass
    {
        $question = new stdClass();
        $question->id = (int)$item->id;
        $question->group_id = $groupId;
        $question->item_id = (int)$item->id;
        $question->ref_id = $groupId . ':' . $item->id;
        $question->question_id = 'group_item:' . $groupId . ':' . $item->id;
        $question->question_bank_id = !empty($item->question_id) ? (int)$item->question_id : null;
        $question->noi_dung = $item->noi_dung;
        $question->loai = strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI'));
        $question->do_kho = $item->do_kho ?? 'trung_binh';
        $question->giai_thich = null;
        $question->pairs_json = null;
        $question->options_json = null;
        $question->dap_an_json = null;
        $question->dap_an_dung = null;
        $question->dap_an_a = null;
        $question->dap_an_b = null;
        $question->dap_an_c = null;
        $question->dap_an_d = null;

        $decoded = json_decode($item->dap_an ?? '[]', true);
        $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');
        $answers = $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []);

        if ($isRich) {
            $question->giai_thich = $decoded['giai_thich'] ?? null;
            $question->pairs_json = $decoded['pairs_json'] ?? null;
            $question->options_json = $decoded['options_json'] ?? null;
            $question->dap_an_json = $decoded['options_json'] ?? null;
            $question->dap_an_dung = $decoded['dap_an_dung'] ?? null;
        }

        if (in_array($question->loai, ['CHON_MOT', 'CHON_NHIEU'], true)) {
            $options = $this->buildPreviewChoiceOptions($answers, $question->options_json, $question->dap_an_dung);

            if (!empty($options)) {
                $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
                $question->dap_an_json = $question->options_json;

                foreach (array_slice($options, 0, 4) as $idx => $option) {
                    $field = 'dap_an_' . strtolower(chr(65 + $idx));
                    $question->{$field} = $option['text'] ?? '';
                }
            }
        } elseif ('NOI' === $question->loai && !$question->pairs_json) {
            $pairs = [];

            foreach ($answers as $answer) {
                $pairs[] = [
                    'left' => $answer['text'] ?? '',
                    'right' => $answer['match_key'] ?? '',
                ];
            }

            $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
            $question->dap_an_json = $question->pairs_json;
        }

        if ('VUNG_NONG' === $question->loai) {
            $options = $this->decodePreviewOptions($question->options_json);

            if ($item->file_dinh_kem && empty($options['image'])) {
                $options['image'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            $question->dap_an_json = $question->options_json;
        }

        if ('AUDIO_TRAC_NGHIEM' === $question->loai) {
            $options = $this->decodePreviewOptions($question->options_json);

            if ($item->file_dinh_kem && empty($options['audio'])) {
                $options['audio'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            $question->dap_an_json = $question->options_json;
            $question->children = $options['children'] ?? [];
        }

        return $question;
    }

    /**
     * Build preview choice options.
     *
     * @param array $legacyAnswers
     * @param mixed $optionsJson
     * @param string|null $dapAnDung
     *
     * @return array
     */
    private function buildPreviewChoiceOptions(array $legacyAnswers, mixed $optionsJson, ?string &$dapAnDung): array
    {
        $options = $this->decodePreviewOptions($optionsJson);

        if (!array_is_list($options)) {
            $options = [];
        }

        if (empty($options) && !empty($legacyAnswers)) {
            $options = [];

            foreach (array_values($legacyAnswers) as $idx => $answer) {
                $label = chr(65 + $idx);
                $isCorrect = !empty($answer['is_correct']);
                $options[] = [
                    'label' => $label,
                    'text' => $answer['text'] ?? '',
                    'is_correct' => $isCorrect,
                ];

                if ($isCorrect) {
                    $dapAnDung = trim(($dapAnDung ? $dapAnDung . ',' : '') . $label, ',');
                }
            }
        }

        return $options;
    }

    /**
     * Decode preview options.
     *
     * @param mixed $optionsJson
     *
     * @return array
     */
    private function decodePreviewOptions(mixed $optionsJson): array
    {
        if (is_array($optionsJson)) {
            return $optionsJson;
        }

        if (!is_string($optionsJson) || '' === trim($optionsJson)) {
            return [];
        }

        $decoded = json_decode($optionsJson, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Copy from bank.
     *
     * @param int $quizId
     * @param object $q
     * @param int $order
     *
     * @return bool
     */
    private function copyFromBank(int $quizId, $q, int $order): bool
    {
        $quiz = DB::table('table_center_quiz')->find($quizId);
        $typeMap = [
            'CHON_MOT' => 'single', 'DUNG_SAI' => 'single', 'CHON_NHIEU' => 'multiple', 'NOI' => 'matching',
            'TL_DAI' => 'long_answer', 'DICH_DOAN' => 'long_answer',
            'TL_NGAN' => 'short_answer', 'DICH_CAU' => 'short_answer', 'VIET_LAI_CAU' => 'short_answer',
            'trac_nghiem' => 'single', 'tu_luan' => 'long_answer',
        ];
        $mappedType = $typeMap[$q->loai] ?? $q->loai ?? 'single';
        $isManual = in_array($mappedType, self::MANUAL_GRADING_TYPES);

        $currentCount = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->where(function ($query) use ($isManual) {
                if ($isManual) {
                    $query->whereIn('type', self::MANUAL_GRADING_TYPES);
                } else {
                    $query->whereNotIn('type', self::MANUAL_GRADING_TYPES);
                }
            })->count();

        if ($isManual) {
            if ($quiz->essay_count > 0 && $currentCount >= $quiz->essay_count) {
                return false;
            }
            $points = $quiz->essay_count > 0 ? (float)$quiz->essay_score / $quiz->essay_count : 0;
        } else {
            if ($quiz->mc_count > 0 && $currentCount >= $quiz->mc_count) {
                return false;
            }
            $points = $quiz->mc_count > 0 ? (float)$quiz->multiple_choice_score / $quiz->mc_count : 0;
        }

        $qId = DB::table('table_center_quiz_question')->insertGetId([
            'quiz_id' => $quizId,
            'parent_id' => null,
            'type' => $mappedType,
            'content' => $q->noi_dung,
            'explanation' => $q->giai_thich ?? null,
            'points' => ('AUDIO_TRAC_NGHIEM' === $mappedType) ? 0 : $points,
            'options_json' => $q->options_json ?? null,
            'sort_order' => $order,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->copyAnswersFromBank($qId, $q, $mappedType);

        $embeddedChildren = $this->extractEmbeddedAudioChildren($q);

        if (!empty($embeddedChildren)) {
            foreach ($embeddedChildren as $cIdx => $child) {
                $childQuestion = $this->normalizeEmbeddedAudioChild($child);
                $childType = $typeMap[$childQuestion->loai] ?? $childQuestion->loai ?? 'single';
                $childId = DB::table('table_center_quiz_question')->insertGetId([
                    'quiz_id' => $quizId,
                    'parent_id' => $qId,
                    'type' => $childType,
                    'content' => $childQuestion->noi_dung,
                    'explanation' => $childQuestion->giai_thich ?? null,
                    'points' => $points,
                    'options_json' => $childQuestion->options_json ?? null,
                    'sort_order' => $cIdx + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->copyAnswersFromBank($childId, $childQuestion, $childType);
            }

            return true;
        }

        $bankQuestionId = (int)($q->bank_question_id ?? $q->id ?? 0);

        if ($bankQuestionId <= 0) {
            return true;
        }

        $bankChildren = DB::table('table_center_question_bank')->where('parent_id', $bankQuestionId)->orderBy('id')->get();

        foreach ($bankChildren as $cIdx => $bc) {
            $childType = $typeMap[$bc->loai] ?? $bc->loai ?? 'single';
            $childId = DB::table('table_center_quiz_question')->insertGetId([
                'quiz_id' => $quizId,
                'parent_id' => $qId,
                'type' => $childType,
                'content' => $bc->noi_dung,
                'explanation' => $bc->giai_thich ?? null,
                'points' => $points,
                'options_json' => $bc->options_json ?? null,
                'sort_order' => $cIdx + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->copyAnswersFromBank($childId, $bc, $childType);
        }

        return true;
    }

    /**
     * Copy answers from bank.
     *
     * @param int $quizQuestionId
     * @param $q
     * @param string $mappedType
     *
     * @return void
     */
    private function copyAnswersFromBank(int $quizQuestionId, $q, string $mappedType): void
    {
        if (in_array($mappedType, ['single', 'multiple', 'CHON_MOT', 'CHON_NHIEU', 'AUDIO_CHON_TRANH'])) {
            $options = ['dap_an_a', 'dap_an_b', 'dap_an_c', 'dap_an_d'];
            $correctLabels = collect(preg_split('/[\s,;|]+/', strtoupper((string)($q->dap_an_dung ?? ''))))
                ->filter()
                ->values()
                ->all();
            $hasClassicOptions = false;

            foreach ($options as $i => $field) {
                if (!empty($q->$field)) {
                    $hasClassicOptions = true;
                    $letter = chr(65 + $i);
                    DB::table('table_center_quiz_answer')->insert([
                        'question_id' => $quizQuestionId,
                        'content' => $q->$field,
                        'is_correct' => in_array($letter, $correctLabels, true) ? 1 : 0,
                        'sort_order' => $i + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            if (!$hasClassicOptions) {
                $optionItems = $this->decodeOptionsJson($q->options_json ?? null);

                foreach ($optionItems as $i => $option) {
                    $text = $option['text'] ?? $option['content'] ?? '';

                    if ('' === $text) {
                        continue;
                    }

                    $label = strtoupper((string)($option['label'] ?? chr(65 + $i)));
                    DB::table('table_center_quiz_answer')->insert([
                        'question_id' => $quizQuestionId,
                        'content' => $text,
                        'is_correct' => !empty($option['is_correct']) || in_array($label, $correctLabels, true) ? 1 : 0,
                        'sort_order' => $i + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        } elseif ('matching' === $mappedType) {
            $pairs = null;

            if (!empty($q->pairs_json)) {
                $pairs = json_decode($q->pairs_json, true);
            } elseif (!empty($q->dap_an_json)) {
                $pairs = json_decode($q->dap_an_json, true);
            }

            if (is_array($pairs)) {
                foreach ($pairs as $i => $pair) {
                    $left = $pair['left'] ?? $pair['text'] ?? $pair['content'] ?? '';
                    $right = $pair['right'] ?? $pair['match_key'] ?? $pair['match_content'] ?? $pair['match'] ?? '';

                    if (empty($left)) {
                        continue;
                    }

                    DB::table('table_center_quiz_answer')->insert([
                        'question_id' => $quizQuestionId,
                        'content' => $left,
                        'match_content' => $right,
                        'is_correct' => 1,
                        'sort_order' => $i + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Load group items for import.
     *
     * @param Collection $items
     *
     * @return Collection
     */
    private function loadGroupItemsForImport(Collection $items): Collection
    {
        return $items->map(function ($item) {
            $question = new stdClass();
            $question->id = (int)$item->id;
            $question->source = 'group_item';
            $question->group_id = (int)($item->group_id ?? 0);
            $question->item_id = (int)$item->id;
            $question->ref_id = $question->group_id . ':' . $question->item_id;
            $question->bank_question_id = !empty($item->question_id) ? (int)$item->question_id : null;
            $question->loai = strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI'));
            $question->do_kho = $item->do_kho ?? 'trung_binh';
            $question->noi_dung = $item->noi_dung;
            $question->giai_thich = null;
            $question->options_json = null;
            $question->pairs_json = null;
            $question->dap_an_dung = null;
            $question->dap_an_a = null;
            $question->dap_an_b = null;
            $question->dap_an_c = null;
            $question->dap_an_d = null;
            $question->children = [];

            $decoded = json_decode($item->dap_an ?? '[]', true);
            $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');
            $answers = $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []);

            if ($isRich) {
                $question->giai_thich = $decoded['giai_thich'] ?? null;
                $question->options_json = $decoded['options_json'] ?? null;
                $question->pairs_json = $decoded['pairs_json'] ?? null;
                $question->dap_an_dung = $decoded['dap_an_dung'] ?? null;
            }

            if (in_array($question->loai, ['CHON_MOT', 'CHON_NHIEU'], true)) {
                $options = $this->buildChoiceOptions($answers, $question->options_json, $question->dap_an_dung);

                if (!empty($options)) {
                    $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);

                    foreach (array_slice($options, 0, 4) as $idx => $option) {
                        $field = 'dap_an_' . strtolower(chr(65 + $idx));
                        $question->{$field} = $option['text'] ?? '';
                    }
                }
            } elseif ('NOI' === $question->loai && !$question->pairs_json) {
                $pairs = [];

                foreach ($answers as $answer) {
                    $pairs[] = [
                        'left' => $answer['text'] ?? '',
                        'right' => $answer['match_key'] ?? '',
                    ];
                }

                $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
            } elseif (!$question->dap_an_dung && !empty($answers)) {
                $question->dap_an_dung = collect($answers)
                    ->filter(fn ($answer) => !empty($answer['is_correct']))
                    ->pluck('text')
                    ->filter()
                    ->implode("\n");
            }

            if ('VUNG_NONG' === $question->loai) {
                $options = $this->decodeOptionsJson($question->options_json);

                if ($item->file_dinh_kem && empty($options['image'])) {
                    $options['image'] = $item->file_dinh_kem;
                }

                $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            }

            if ('AUDIO_TRAC_NGHIEM' === $question->loai) {
                $options = $this->decodeOptionsJson($question->options_json);

                if ($item->file_dinh_kem && empty($options['audio'])) {
                    $options['audio'] = $item->file_dinh_kem;
                }

                $question->children = is_array($options['children'] ?? null) ? $options['children'] : [];
                $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            }

            return $question;
        })->values();
    }

    /**
     * Build choice options.
     *
     * @param array $legacyAnswers
     * @param mixed $optionsJson
     * @param string|null $dapAnDung
     *
     * @return array
     */
    private function buildChoiceOptions(array $legacyAnswers, mixed $optionsJson, ?string &$dapAnDung): array
    {
        $options = $this->decodeOptionsJson($optionsJson);

        if (!array_is_list($options)) {
            $options = [];
        }

        if (empty($options) && !empty($legacyAnswers)) {
            $options = [];

            foreach (array_values($legacyAnswers) as $idx => $answer) {
                $label = chr(65 + $idx);
                $isCorrect = !empty($answer['is_correct']);
                $options[] = [
                    'label' => $label,
                    'text' => $answer['text'] ?? '',
                    'is_correct' => $isCorrect,
                ];

                if ($isCorrect) {
                    $dapAnDung = trim(($dapAnDung ? $dapAnDung . ',' : '') . $label, ',');
                }
            }
        }

        return $options;
    }

    /**
     * Decode options json.
     *
     * @param mixed $optionsJson
     *
     * @return array
     */
    private function decodeOptionsJson(mixed $optionsJson): array
    {
        if (is_array($optionsJson)) {
            return $optionsJson;
        }

        if (!is_string($optionsJson) || '' === trim($optionsJson)) {
            return [];
        }

        $decoded = json_decode($optionsJson, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Extract embedded audio children.
     *
     * @param $q
     *
     * @return array
     */
    private function extractEmbeddedAudioChildren($q): array
    {
        if (is_array($q->children ?? null)) {
            return $q->children;
        }

        $options = $this->decodeOptionsJson($q->options_json ?? null);

        return is_array($options['children'] ?? null) ? $options['children'] : [];
    }

    /**
     * Normalize embedded audio child.
     *
     * @param array $child
     *
     * @return stdClass
     */
    private function normalizeEmbeddedAudioChild(array $child): object
    {
        $question = new stdClass();
        $question->loai = strtoupper((string)($child['loai'] ?? $child['type'] ?? 'CHON_MOT'));
        $question->noi_dung = $child['noi_dung'] ?? $child['content'] ?? '';
        $question->giai_thich = $child['giai_thich'] ?? null;
        $question->pairs_json = null;
        $question->dap_an_dung = null;
        $question->dap_an_a = null;
        $question->dap_an_b = null;
        $question->dap_an_c = null;
        $question->dap_an_d = null;

        $options = collect($child['options'] ?? $child['answers'] ?? [])
            ->map(function ($option, $idx) use (&$question) {
                $label = strtoupper((string)($option['label'] ?? chr(65 + $idx)));

                if (!empty($option['is_correct'])) {
                    $question->dap_an_dung = trim(($question->dap_an_dung ? $question->dap_an_dung . ',' : '') . $label, ',');
                }

                return [
                    'label' => $label,
                    'text' => $option['text'] ?? $option['content'] ?? '',
                    'is_correct' => !empty($option['is_correct']),
                ];
            })
            ->filter(fn ($option) => '' !== $option['text'])
            ->values()
            ->all();

        foreach (array_slice($options, 0, 4) as $idx => $option) {
            $field = 'dap_an_' . strtolower(chr(65 + $idx));
            $question->{$field} = $option['text'];
        }

        $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);

        return $question;
    }

    /**
     * Parse group item ref.
     *
     * @param string $ref
     *
     * @return int[]|null
     */
    private function parseGroupItemRef(string $ref): ?array
    {
        if (preg_match('/^group_item:(\d+):(\d+)$/', $ref, $matches)) {
            return [
                'group_id' => (int)$matches[1],
                'item_id' => (int)$matches[2],
            ];
        }

        if (preg_match('/^(\d+):(\d+)$/', $ref, $matches)) {
            return [
                'group_id' => (int)$matches[1],
                'item_id' => (int)$matches[2],
            ];
        }

        return null;
    }

    /**
     * Get questions from de thi source.
     *
     * @param object $deThi
     *
     * @return array
     */
    private function getQuestionsFromDeThiSource(object $deThi): array
    {
        $questionIds = [];

        if ('auto' === $deThi->nguon_cau_hoi) {
            $total = (int)$deThi->so_cau;
            $phanBoDe = (int)$deThi->phan_bo_de;
            $phanBoTrungBinh = (int)$deThi->phan_bo_tb;
            $phanBoKho = (int)$deThi->phan_bo_kho;
            $soCauDe = round($total * $phanBoDe / 100);
            $soCauTrungBinh = round($total * $phanBoTrungBinh / 100);
            $soCauKho = $total - $soCauDe - $soCauTrungBinh;

            $questionBankQuery = DB::table('table_center_question_bank');

            if ($deThi->monhoc_id) {
                $questionBankQuery->where('monhoc_id', $deThi->monhoc_id);
            }

            if ($deThi->category_id) {
                $questionBankQuery->where('category_id', $deThi->category_id);
            }

            if ($soCauDe > 0) {
                $questionIds = array_merge(
                    $questionIds,
                    (clone $questionBankQuery)->where('do_kho', 'de')->inRandomOrder()->limit($soCauDe)->pluck('id')->toArray()
                );
            }

            if ($soCauTrungBinh > 0) {
                $questionIds = array_merge(
                    $questionIds,
                    (clone $questionBankQuery)->where('do_kho', 'trung_binh')->inRandomOrder()->limit($soCauTrungBinh)->pluck('id')->toArray()
                );
            }

            if ($soCauKho > 0) {
                $questionIds = array_merge(
                    $questionIds,
                    (clone $questionBankQuery)->where('do_kho', 'kho')->inRandomOrder()->limit($soCauKho)->pluck('id')->toArray()
                );
            }
        } elseif ($deThi->noi_dung_json) {
            $json = json_decode($deThi->noi_dung_json, true);
            $questionIds = $json['question_ids'] ?? [];
        }

        if (empty($questionIds)) {
            return [];
        }

        $questionBankQuestions = DB::table('table_center_question_bank')->whereIn('id', $questionIds)->get();
        $questions = [];
        $loaiMap = [
            'CHON_MOT' => 'single',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_DAI' => 'long_answer',
            'TL_NGAN' => 'short_answer',
        ];

        foreach ($questionBankQuestions as $questionBankQuestion) {
            $question = new stdClass();
            $question->id = 'dethi_qb_' . $questionBankQuestion->id;
            $question->content = $questionBankQuestion->noi_dung;
            $question->type = $loaiMap[$questionBankQuestion->loai] ?? 'single';
            $question->answers = [];

            if ('matching' === $question->type) {
                $pairs = json_decode($questionBankQuestion->pairs_json ?? $questionBankQuestion->options_json ?? '[]', true) ?: [];

                foreach ($pairs as $pair) {
                    $answer = new stdClass();
                    $answer->content = $pair['left'] ?? $pair['text'] ?? '';
                    $answer->match_content = $pair['right'] ?? $pair['match_key'] ?? '';
                    $answer->is_correct = 1;

                    if ($answer->content) {
                        $question->answers[] = $answer;
                    }
                }
            } elseif (in_array($question->type, ['single', 'multiple'], true)) {
                foreach (['a', 'b', 'c', 'd'] as $letter) {
                    $field = 'dap_an_' . $letter;

                    if ($questionBankQuestion->$field) {
                        $answer = new stdClass();
                        $answer->content = $questionBankQuestion->$field;
                        $answer->is_correct = ($questionBankQuestion->dap_an_dung === strtoupper($letter)) ? 1 : 0;
                        $question->answers[] = $answer;
                    }
                }
            }

            $questions[] = $question;
        }

        return $questions;
    }
}

<?php

namespace App\Handler\Center\KiemTraCuoiHocPhan;

use App\Services\Center\JftExamService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use stdClass;

class RandomExamHandler
{
    public function __construct(private readonly ?JftExamService $jftExamService = null)
    {
    }

    /**
     * Check whether the question bank pool is sufficient for all sections.
     *
     * @param int $examId
     *
     * @return array
     */
    public function checkPoolSufficiency(int $examId): array
    {
        $sections = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        $issues = [];

        foreach ($sections as $section) {
            $rules = json_decode($section->selection_rules_json ?? '{}', true) ?: [];
            $needed = (int)($section->question_count ?? 0);

            if ($needed <= 0) {
                continue;
            }

            $analysis = $this->analyzeSectionAvailability($section, $rules, $needed);

            if (!$analysis['ok']) {
                $issues[] = [
                    'section_code' => $section->section_code,
                    'section_name' => $section->section_name,
                    'needed' => $needed,
                    'available' => $analysis['available'],
                    'messages' => $analysis['messages'],
                ];
            }
        }

        return ['ok' => empty($issues), 'issues' => $issues];
    }

    /**
     * Generate random questions and snapshot them for one attempt (idempotent).
     *
     * @param int $attemptId
     * @param int $examId
     *
     * @return int
     */
    public function generateAndSnapshot(int $attemptId, int $examId): int
    {
        $existing = DB::table('table_center_exam_attempt_question')
            ->where('attempt_id', $attemptId)
            ->exists();

        if ($existing) {
            return DB::table('table_center_exam_attempt_question')
                ->where('attempt_id', $attemptId)
                ->count();
        }

        $sections = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        $globalOrder = 0;
        $rows = [];
        $usedBankQuestionIds = [];
        $mondaiPoints = $this->jftExamService?->randomPointConfiguration($examId) ?? collect();

        foreach ($sections as $section) {
            $rules = json_decode($section->selection_rules_json ?? '{}', true) ?: [];
            $needed = (int)($section->question_count ?? 0);

            if ($needed <= 0) {
                continue;
            }

            $sectionScore = (float)($section->section_score ?? 0);
            $pointsEach = $needed > 0 ? round($sectionScore / $needed, 4) : 0;

            $picked = $this->pickQuestionsForSection($section, $rules, $needed);
            $picked = $this->ensureUniqueSectionQuestions($section, $rules, $picked, $usedBankQuestionIds, $needed);

            if ($picked->count() !== $needed) {
                throw new RuntimeException('Random exam section "' . ($section->section_name ?? $section->section_code ?? 'N/A') . '" is missing questions.');
            }

            if (!empty($rules['shuffle_questions'])) {
                $picked = $picked->shuffle()->values();
            }

            $childAnswersByParent = $this->loadChildAnswersByParent($picked);
            $picked = $this->jftExamService?->configureRandomQuestions($picked, $section, $mondaiPoints) ?? $picked;

            foreach ($picked as $q) {
                $answers = $this->buildAnswersFromBankQuestion($q, $childAnswersByParent);
                $questionPoints = $this->resolvePickedQuestionPoints($q, $pointsEach);
                $snapshotQuestion = $this->buildRenderableQuestion($q, $section->section_code, $questionPoints, ++$globalOrder, $answers);

                $rows[] = [
                    'attempt_id' => $attemptId,
                    'bank_question_id' => $q->id,
                    'section_code' => $section->section_code,
                    'sort_order' => $snapshotQuestion->sort_order,
                    'points' => $questionPoints,
                    'question_snapshot_json' => json_encode($snapshotQuestion, JSON_UNESCAPED_UNICODE),
                    'answers_snapshot_json' => json_encode($answers, JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $usedBankQuestionIds[] = (int)$q->id;
            }
        }

        if (!empty($rows)) {
            foreach (array_chunk($rows, 50) as $chunk) {
                DB::table('table_center_exam_attempt_question')->insert($chunk);
            }
        }

        return count($rows);
    }

    /**
     * Retrieve snapshotted questions for an attempt as a Collection.
     *
     * @param int $attemptId
     *
     * @return Collection
     */
    public function getSnapshotQuestions(int $attemptId): Collection
    {
        return DB::table('table_center_exam_attempt_question')
            ->where('attempt_id', $attemptId)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($row) {
                $q = json_decode($row->question_snapshot_json ?? '{}') ?: new stdClass();
                $originalQuestionId = (int)($q->id ?? $row->bank_question_id ?? 0);
                $q->content = $q->content ?? ($q->noi_dung ?? '');
                $q->type = $q->type ?? $this->mapBankTypeToExamType((string)($q->loai ?? 'CHON_MOT'));
                $q->explanation = $q->explanation ?? ($q->giai_thich ?? null);
                $q->original_question_id = $originalQuestionId;
                $q->bank_question_id = (int)($row->bank_question_id ?? $originalQuestionId);
                $q->id = (int)$row->id;
                $q->points = (float)$row->points;
                $q->section_code = $row->section_code;
                $q->_snapshot_row_id = $row->id;

                $rawAnswers = json_decode($row->answers_snapshot_json ?? '[]', true) ?: [];

                if (!empty($rawAnswers)) {
                    $q->answers = collect(array_map(fn ($a) => (object)$a, $rawAnswers));
                } else {
                    // Single-question answers stored in noi_dung fields
                    $q->answers = collect();
                }

                return $q;
            });
    }

    /**
     * Build a preview question set for random-per-student exams without creating an attempt.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function buildPreviewQuestions(int $examId): Collection
    {
        $sections = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        $globalOrder = 0;
        $rows = collect();
        $usedBankQuestionIds = [];
        $mondaiPoints = $this->jftExamService?->randomPointConfiguration($examId) ?? collect();

        foreach ($sections as $section) {
            $rules = json_decode($section->selection_rules_json ?? '{}', true) ?: [];
            $needed = (int)($section->question_count ?? 0);

            if ($needed <= 0) {
                continue;
            }

            $sectionScore = (float)($section->section_score ?? 0);
            $pointsEach = $needed > 0 ? round($sectionScore / $needed, 4) : 0;
            $picked = $this->pickQuestionsForSection($section, $rules, $needed);
            $picked = $this->ensureUniqueSectionQuestions($section, $rules, $picked, $usedBankQuestionIds, $needed);

            if ($picked->count() !== $needed) {
                continue;
            }

            if (!empty($rules['shuffle_questions'])) {
                $picked = $picked->shuffle()->values();
            }

            $childAnswersByParent = $this->loadChildAnswersByParent($picked);
            $picked = $this->jftExamService?->configureRandomQuestions($picked, $section, $mondaiPoints) ?? $picked;

            foreach ($picked as $q) {
                $previewQuestion = $this->buildRenderableQuestion(
                    $q,
                    $section->section_code,
                    $this->resolvePickedQuestionPoints($q, $pointsEach),
                    ++$globalOrder,
                    $this->buildAnswersFromBankQuestion($q, $childAnswersByParent)
                );
                $previewQuestion->original_question_id = (int)($previewQuestion->id ?? 0);
                $previewQuestion->bank_question_id = (int)($previewQuestion->id ?? 0);
                $previewQuestion->id = 1000000 + $globalOrder;
                $rows->push($previewQuestion);
                $usedBankQuestionIds[] = (int)$q->id;
            }
        }

        return $rows->sortBy('sort_order')->values();
    }

    /**
     * Map question-bank types to exam-rendering types.
     *
     * @param string $bankType
     *
     * @return string
     */
    private function mapBankTypeToExamType(string $bankType): string
    {
        return match (strtoupper(trim($bankType))) {
            'CHON_MOT' => 'single',
            'DUNG_SAI' => 'true_false',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU' => 'short_answer',
            'TL_DAI', 'DICH_DOAN' => 'long_answer',
            default => strtoupper(trim($bankType)),
        };
    }

    /**
     * Build a renderable exam question object from one bank question.
     *
     * @param object $question
     * @param string $sectionCode
     * @param float $points
     * @param int $sortOrder
     * @param Collection $answers
     *
     * @return object
     */
    private function buildRenderableQuestion(
        object $question,
        string $sectionCode,
        float $points,
        int $sortOrder,
        Collection $answers
    ): object {
        $renderableQuestion = clone $question;
        $renderableQuestion->content = $question->noi_dung ?? ($question->content ?? '');
        $renderableQuestion->type = $question->type ?? $this->mapBankTypeToExamType((string)($question->loai ?? 'CHON_MOT'));
        $renderableQuestion->explanation = $question->giai_thich ?? ($question->explanation ?? null);
        $renderableQuestion->points = $points;
        $renderableQuestion->section_code = $sectionCode;
        $renderableQuestion->sort_order = $sortOrder;
        $renderableQuestion->answers = $answers;

        if (!empty($question->mondai_id)) {
            $renderableQuestion->mondai_id = (int)$question->mondai_id;
            $renderableQuestion->mondai_name = $question->mondai_name ?? null;
            $renderableQuestion->mondai_instructions = $question->mondai_instructions ?? null;
        }

        return $renderableQuestion;
    }

    /**
     * Remove duplicate bank questions already used in prior sections, then fill the gap.
     *
     * @param object $section
     * @param array $rules
     * @param Collection $picked
     * @param array $usedBankQuestionIds
     * @param int $needed
     *
     * @return Collection
     */
    private function ensureUniqueSectionQuestions(
        object $section,
        array $rules,
        Collection $picked,
        array $usedBankQuestionIds,
        int $needed
    ): Collection {
        $sources = $this->getConfiguredSources($rules);
        $usedLookup = array_fill_keys(array_map('intval', $usedBankQuestionIds), true);
        $filtered = $picked
            ->reject(fn ($question) => isset($usedLookup[(int)($question->id ?? 0)]))
            ->unique(fn ($question) => (int)($question->id ?? 0))
            ->values();

        if ($filtered->count() >= $needed) {
            return $filtered->take($needed)->values();
        }

        $sectionQuota = $this->normalizeQuota($rules['difficulty_quota'] ?? null);
        $sectionRatio = $rules['difficulty_ratio'] ?? [];
        $hasSourceQuota = $sources->contains(function (array $source) {
            $ratio = $source['difficulty_ratio'] ?? [];

            return array_sum($this->normalizeQuota($source['difficulty_quota'] ?? null)) > 0
                || (is_array($ratio) && array_sum($ratio) > 0);
        });

        if (array_sum($sectionQuota) > 0 || (is_array($sectionRatio) && array_sum($sectionRatio) > 0) || $hasSourceQuota) {
            return $filtered;
        }

        $currentLookup = $filtered
            ->map(fn ($question) => (int)($question->id ?? 0))
            ->filter(fn ($questionId) => $questionId > 0)
            ->flip()
            ->all();
        $fallbackQuestions = collect();

        if ($sources->isNotEmpty()) {
            $fallbackQuestions = $this->refillConfiguredSourceShortage(
                $section,
                $rules,
                $sources,
                $filtered,
                $usedLookup,
                $needed
            );
            $currentLookup = $filtered
                ->merge($fallbackQuestions)
                ->map(fn ($question) => (int)($question->id ?? 0))
                ->filter(fn ($questionId) => $questionId > 0)
                ->flip()
                ->all();

            return $filtered->merge($fallbackQuestions)->take($needed)->values();
        }

        $remainingNeeded = $needed - ($filtered->count() + $fallbackQuestions->count());

        if ($remainingNeeded <= 0) {
            return $filtered->merge($fallbackQuestions)->take($needed)->values();
        }

        $fallbackPool = $this->buildPool($section, $rules)
            ->reject(function ($question) use ($usedLookup, $currentLookup) {
                $questionId = (int)($question->id ?? 0);

                return isset($usedLookup[$questionId]) || isset($currentLookup[$questionId]);
            })
            ->shuffle()
            ->take($remainingNeeded)
            ->values();

        return $filtered
            ->merge($fallbackQuestions)
            ->merge($fallbackPool)
            ->take($needed)
            ->values();
    }

    /**
     * Refill missing questions while keeping the configured source mapping.
     *
     * @param object $section
     * @param array $rules
     * @param Collection $sources
     * @param Collection $filtered
     * @param array $usedLookup
     * @param int $needed
     *
     * @return Collection
     */
    private function refillConfiguredSourceShortage(
        object $section,
        array $rules,
        Collection $sources,
        Collection $filtered,
        array $usedLookup,
        int $needed
    ): Collection {
        $currentCounts = [];

        foreach ($filtered as $question) {
            $source = $this->findMatchingSourceForQuestion($question, $sources);

            if (!$source) {
                continue;
            }

            $sourceKey = $this->resolveConfiguredSourceKey($source);
            $currentCounts[$sourceKey] = ($currentCounts[$sourceKey] ?? 0) + 1;
        }

        $excludedQuestionIds = array_keys($usedLookup);
        $excludedQuestionIds = array_merge(
            $excludedQuestionIds,
            $filtered
                ->pluck('id')
                ->map(fn ($id) => (int)$id)
                ->all()
        );

        $refilled = collect();

        foreach ($sources as $source) {
            $remainingNeeded = $needed - ($filtered->count() + $refilled->count());

            if ($remainingNeeded <= 0) {
                break;
            }

            $sourceKey = $this->resolveConfiguredSourceKey($source);
            $requestedTotal = $this->getSourceRequestedTotal($source);
            $currentTotal = (int)($currentCounts[$sourceKey] ?? 0);
            $missing = min($remainingNeeded, max(0, $requestedTotal - $currentTotal));

            if ($missing <= 0) {
                continue;
            }

            $sourceFallback = $this->excludePoolQuestionIds(
                $this->buildPoolForSource($section, $rules, $source),
                $excludedQuestionIds
            )
                ->shuffle()
                ->take($missing)
                ->values();

            if ($sourceFallback->isEmpty()) {
                continue;
            }

            $sourceFallback = $this->applySourceContextToQuestions($sourceFallback, $source);
            $refilled = $refilled->merge($sourceFallback);
            $currentCounts[$sourceKey] = $currentTotal + $sourceFallback->count();
            $excludedQuestionIds = array_merge(
                $excludedQuestionIds,
                $sourceFallback
                    ->pluck('id')
                    ->map(fn ($id) => (int)$id)
                    ->all()
            );
        }

        return $refilled->values();
    }

    /**
     * Load child answer rows for the picked bank questions in one query.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    private function loadChildAnswersByParent(Collection $questions): Collection
    {
        $parentIds = $questions
            ->reject(fn ($question) => ($question->source ?? 'bank') === 'group_item')
            ->map(fn ($question) => (int)($question->id ?? 0))
            ->filter(fn (int $questionId) => $questionId > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($parentIds)) {
            return collect();
        }

        return DB::table('table_center_question_bank')
            ->whereIn('parent_id', $parentIds)
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($answer) => (int)$answer->parent_id);
    }

    /**
     * Build answer rows for a bank question.
     *
     * @param object $question
     * @param Collection $childAnswersByParent
     *
     * @return Collection
     */
    private function buildAnswersFromBankQuestion(object $question, Collection $childAnswersByParent): Collection
    {
        if (($question->source ?? 'bank') === 'group_item') {
            return $this->buildInlineAnswersFromBankQuestion($question);
        }

        $childAnswers = $childAnswersByParent->get((int)($question->id ?? 0), collect());

        if ($childAnswers->isNotEmpty()) {
            return $childAnswers->map(function ($answer) {
                $normalized = clone $answer;
                $normalized->content = $answer->content ?? $answer->noi_dung ?? '';

                return $normalized;
            })->values();
        }

        return $this->buildInlineAnswersFromBankQuestion($question);
    }

    /**
     * Build answers from inline bank columns when no child rows exist.
     *
     * @param object $question
     *
     * @return Collection
     */
    private function buildInlineAnswersFromBankQuestion(object $question): Collection
    {
        $answerKeys = ['a', 'b', 'c', 'd'];
        $correctRaw = strtoupper(trim((string)($question->dap_an_dung ?? '')));
        $correctKeys = preg_split('/[^A-Z]+/', $correctRaw, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return collect($answerKeys)
            ->map(function ($key, $index) use ($question, $correctKeys) {
                $contentField = 'dap_an_' . $key;
                $content = trim((string)($question->{$contentField} ?? ''));

                if ('' === $content) {
                    return null;
                }

                $letter = strtoupper($key);

                return (object)[
                    'id' => ($question->id * 10) + $index + 1,
                    'content' => $content,
                    'is_correct' => in_array($letter, $correctKeys, true) ? 1 : 0,
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * Pick questions for a section, respecting difficulty ratio if configured.
     *
     * @param object $section
     * @param array $rules
     * @param int $needed
     *
     * @return Collection
     */
    private function pickQuestionsForSection(object $section, array $rules, int $needed): Collection
    {
        $sources = $this->getConfiguredSources($rules);

        if ($sources->isNotEmpty()) {
            return $this->pickQuestionsForConfiguredSources($section, $rules, $sources, $needed);
        }

        $quota = $rules['difficulty_quota'] ?? [];
        $hasQuota = is_array($quota) && array_sum(array_map('intval', $quota)) > 0;

        if ($hasQuota) {
            return $this->pickQuestionsByDifficultyQuota($section, $rules, $needed, $quota);
        }

        $ratio = $rules['difficulty_ratio'] ?? [];
        $hasDiffRatio = !empty($ratio) && array_sum($ratio) > 0;

        if (!$hasDiffRatio) {
            return $this->buildPool($section, $rules)->shuffle()->take($needed)->values();
        }

        $total = array_sum($ratio);
        $easyQuota = (int)round($needed * ($ratio['de'] ?? 0) / $total);
        $mediumQuota = (int)round($needed * ($ratio['trung_binh'] ?? 0) / $total);
        $hardQuota = $needed - $easyQuota - $mediumQuota;

        $picked = collect();
        $quotas = [
            'de' => max(0, $easyQuota),
            'trung_binh' => max(0, $mediumQuota),
            'kho' => max(0, $hardQuota),
        ];

        foreach ($quotas as $level => $quota) {
            if ($quota <= 0) {
                continue;
            }

            $pool = $this->buildPool($section, $rules, $level);
            $got = $pool->shuffle()->take($quota)->values();
            $picked = $picked->merge($got);
        }

        return $picked->take($needed)->values();
    }

    /**
     * Pick questions by honoring each configured source independently.
     *
     * @param object $section
     * @param array $rules
     * @param Collection $sources
     * @param int $needed
     *
     * @return Collection
     */
    private function pickQuestionsForConfiguredSources(object $section, array $rules, Collection $sources, int $needed): Collection
    {
        $picked = collect();
        $pickedIds = [];

        foreach ($sources as $source) {
            $requestedTotal = $this->getSourceRequestedTotal($source);

            if ($requestedTotal <= 0) {
                continue;
            }

            $sourcePicked = $this->pickQuestionsForSingleSource($section, $rules, $source, $requestedTotal, $pickedIds);

            $picked = $picked->merge($sourcePicked);
            $pickedIds = array_merge($pickedIds, $sourcePicked->pluck('id')->map(fn ($id) => (int)$id)->all());
        }

        return $picked->take($needed)->values();
    }

    /**
     * Pick questions using an exact difficulty quota before fallback fill.
     *
     * @param object $section
     * @param array $rules
     * @param int $needed
     * @param array $quota
     *
     * @return Collection
     */
    private function pickQuestionsByDifficultyQuota(object $section, array $rules, int $needed, array $quota): Collection
    {
        $picked = collect();
        $quotas = [
            'de' => max(0, (int)($quota['de'] ?? 0)),
            'trung_binh' => max(0, (int)($quota['trung_binh'] ?? 0)),
            'kho' => max(0, (int)($quota['kho'] ?? 0)),
        ];

        foreach ($quotas as $level => $levelQuota) {
            if ($levelQuota <= 0) {
                continue;
            }

            $pool = $this->buildPool($section, $rules, $level)
                ->filter(fn ($q) => !$picked->contains('id', $q->id));
            $got = $pool->shuffle()->take($levelQuota)->values();
            $picked = $picked->merge($got);
        }

        return $picked->take($needed)->values();
    }

    /**
     * Pick questions for one configured source.
     *
     * @param object $section
     * @param array $rules
     * @param array $source
     * @param int $requestedTotal
     *
     * @return Collection
     */
    private function pickQuestionsForSingleSource(
        object $section,
        array $rules,
        array $source,
        int $requestedTotal,
        array $excludedQuestionIds = []
    ): Collection {
        $quota = $this->normalizeQuota($source['difficulty_quota'] ?? null);
        $hasQuota = array_sum($quota) > 0;

        if (!$hasQuota) {
            $ratio = $source['difficulty_ratio'] ?? ($rules['difficulty_ratio'] ?? []);
            if (is_array($ratio) && array_sum($this->normalizeQuota($ratio)) > 0) {
                $quota = $this->quotaFromRatio($ratio, $requestedTotal);
                $hasQuota = true;
            }
        }

        if (!$hasQuota) {
            return $this->applySourceContextToQuestions(
                $this->excludePoolQuestionIds($this->buildPoolForSource($section, $rules, $source), $excludedQuestionIds)
                ->shuffle()
                ->take($requestedTotal)
                ->values(),
                $source
            );
        }

        $picked = collect();

        foreach ($quota as $level => $levelQuota) {
            if ($levelQuota <= 0) {
                continue;
            }

            $pool = $this->buildPoolForSource($section, $rules, $source, $level)
                ->filter(fn ($q) => !$picked->contains('id', $q->id));
            $pool = $this->excludePoolQuestionIds($pool, $excludedQuestionIds);
            $got = $pool->shuffle()->take($levelQuota)->values();
            $picked = $picked->merge($got);
        }

        return $this->applySourceContextToQuestions($picked->take($requestedTotal)->values(), $source);
    }

    /**
     * Exclude already picked bank question IDs from a pool.
     *
     * @param Collection $pool
     * @param array $excludedQuestionIds
     *
     * @return Collection
     */
    private function excludePoolQuestionIds(Collection $pool, array $excludedQuestionIds): Collection
    {
        if (empty($excludedQuestionIds)) {
            return $pool;
        }

        $excludedLookup = array_fill_keys(array_map('intval', $excludedQuestionIds), true);

        return $pool
            ->reject(fn ($question) => isset($excludedLookup[(int)($question->id ?? 0)]))
            ->values();
    }

    /**
     * Attach configured source metadata to picked questions.
     *
     * @param Collection $questions
     * @param array $source
     *
     * @return Collection
     */
    private function applySourceContextToQuestions(Collection $questions, array $source): Collection
    {
        $mondaiId = max(0, (int)($source['mondai_id'] ?? 0));

        return $questions->map(function ($question) use ($source, $mondaiId) {
            $normalized = clone $question;
            $normalized->configured_source_key = $this->resolveConfiguredSourceKey($source);

            if ($mondaiId > 0) {
                $normalized->mondai_id = $mondaiId;
                $normalized->mondai_name = $source['mondai_name'] ?? null;
                $normalized->mondai_instructions = $source['mondai_instructions'] ?? null;
            }

            if (isset($source['mondai_points_per_question']) && (float)$source['mondai_points_per_question'] > 0) {
                $normalized->points_override = (float)$source['mondai_points_per_question'];
            }

            return $normalized;
        })->values();
    }

    /**
     * Resolve point value for one picked question.
     *
     * @param object $question
     * @param float $fallbackPoints
     *
     * @return float
     */
    private function resolvePickedQuestionPoints(object $question, float $fallbackPoints): float
    {
        if (isset($question->points_override) && (float)$question->points_override >= 0) {
            return (float)$question->points_override;
        }

        return $fallbackPoints;
    }

    /**
     * Build the eligible question pool for a section.
     *
     * @param object $section
     * @param array $rules
     * @param string|null $doKho
     *
     * @return Collection
     */
    private function buildPool(object $section, array $rules, ?string $doKho = null): Collection
    {
        $sources = collect($rules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source))
            ->values();
        $categoryIds = collect($rules['source_category_ids'] ?? [])
            ->map(fn ($categoryId) => (int)$categoryId)
            ->filter(fn ($categoryId) => $categoryId > 0)
            ->merge(
                $sources
                    ->filter(fn ($source) => ($source['type'] ?? 'category') === 'category')
                    ->map(fn ($source) => (int)($source['category_id'] ?? 0))
                    ->filter(fn ($categoryId) => $categoryId > 0)
            )
            ->unique()
            ->values()
            ->all();
        $groupIds = collect($rules['source_group_ids'] ?? [])
            ->map(fn ($groupId) => (int)$groupId)
            ->filter(fn ($groupId) => $groupId > 0)
            ->merge(
                $sources
                    ->filter(fn ($source) => ($source['type'] ?? 'category') === 'group')
                    ->map(fn ($source) => (int)($source['group_id'] ?? 0))
                    ->filter(fn ($groupId) => $groupId > 0)
            )
            ->unique()
            ->values()
            ->all();

        $subjectId = $rules['source_subject_id'] ?? null;
        $hasExplicitSource = !empty($categoryIds) || !empty($groupIds) || !empty($subjectId);

        if (!$hasExplicitSource) {
            return collect();
        }

        $allowedTypes = $rules['allowed_types'] ?? [];

        if (empty($allowedTypes)) {
            $allowedTypes = json_decode((string)($section->question_types_json ?? '[]'), true) ?: [];
        }

        $pool = collect();

        if (!empty($categoryIds)) {
            $query = DB::table('table_center_question_bank')
                ->whereNull('parent_id');
            $query->whereIn('category_id', $categoryIds);

            if (!empty($allowedTypes)) {
                $query->whereIn('loai', $allowedTypes);
            }

            if ($subjectId) {
                $query->where('monhoc_id', (int)$subjectId);
            }

            if ($doKho) {
                $query->where('do_kho', $doKho);
            }

            $pool = $pool->merge($query->select(
                'id', 'noi_dung', 'content_translations_json', 'loai', 'do_kho',
                'dap_an_a', 'dap_an_b', 'dap_an_c', 'dap_an_d',
                'dap_an_dung', 'options_json', 'pairs_json', 'giai_thich',
                'category_id', 'monhoc_id', 'parent_id'
            )->get());
        }

        if (!empty($groupIds)) {
            $pool = $pool->merge($this->buildGroupPool($groupIds, $allowedTypes, $doKho));
        }

        return $pool
            ->filter(function (object $question) use ($section): bool {
                if (empty($section->prompt_language_code)) {
                    return true;
                }

                $translations = json_decode($question->content_translations_json ?? '{}', true) ?: [];

                return is_string($translations[$section->prompt_language_code] ?? null)
                    && '' !== trim(strip_tags($translations[$section->prompt_language_code]));
            })
            ->unique(fn ($question) => (($question->source ?? 'bank') === 'group_item' ? 'group:' : 'bank:') . ($question->id ?? 0))
            ->values();
    }

    /**
     * Build the eligible pool for a single configured source.
     *
     * @param object $section
     * @param array $rules
     * @param array $source
     * @param string|null $doKho
     *
     * @return Collection
     */
    private function buildPoolForSource(object $section, array $rules, array $source, ?string $doKho = null): Collection
    {
        $sourceRules = $rules;
        $sourceRules['sources'] = [$source];
        $sourceRules['source_category_ids'] = ($source['type'] ?? 'category') === 'category'
            ? [(int)($source['category_id'] ?? 0)]
            : [];
        $sourceRules['source_group_ids'] = ($source['type'] ?? 'category') === 'group'
            ? [(int)($source['group_id'] ?? 0)]
            : [];

        return $this->buildPool($section, $sourceRules, $doKho);
    }

    /**
     * Analyze whether one section can satisfy its random source configuration.
     *
     * @param object $section
     * @param array $rules
     * @param int $needed
     *
     * @return array
     */
    private function analyzeSectionAvailability(object $section, array $rules, int $needed): array
    {
        $messages = [];
        $available = $this->buildPool($section, $rules)->count();
        $sources = $this->getConfiguredSources($rules);

        if ($sources->isEmpty()) {
            if ($available < $needed) {
                $messages[] = 'Nguồn câu hỏi hiện không đủ cho section.';
            }

            $quota = $this->normalizeQuota($rules['difficulty_quota'] ?? null);
            if (array_sum($quota) === 0) {
                $ratio = $rules['difficulty_ratio'] ?? [];
                if (is_array($ratio) && array_sum($this->normalizeQuota($ratio)) > 0) {
                    $quota = $this->quotaFromRatio($ratio, $needed);
                }
            }

            foreach ($quota as $level => $levelQuota) {
                if ($levelQuota <= 0) {
                    continue;
                }
                $difficultyCount = $this->buildPool($section, $rules, $level)->count();
                if ($difficultyCount < $levelQuota) {
                    $messages[] = 'Nguồn chỉ có ' . $difficultyCount . '/' . $levelQuota . ' câu ' . $this->getDifficultyLabel($level) . '.';
                }
            }

            return [
                'ok' => empty($messages),
                'available' => $available,
                'messages' => $messages,
            ];
        }

        $sourceTotal = $sources->sum(fn (array $source) => $this->getSourceRequestedTotal($source));

        if ($sourceTotal !== $needed) {
            $messages[] = 'Tổng số câu của các nguồn chưa khớp số câu section.';
        }

        foreach ($sources as $source) {
            $requestedTotal = $this->getSourceRequestedTotal($source);
            $label = $this->getSourceLabel($source);

            if ($requestedTotal <= 0) {
                continue;
            }

            $sourcePool = $this->buildPoolForSource($section, $rules, $source);

            if ($sourcePool->count() < $requestedTotal) {
                $messages[] = $label . ' chỉ có ' . $sourcePool->count() . '/' . $requestedTotal . ' câu phù hợp.';
            }

            $quota = $this->normalizeQuota($source['difficulty_quota'] ?? null);
            $quotaTotal = array_sum($quota);

            if ($quotaTotal === 0) {
                $ratio = $source['difficulty_ratio'] ?? ($rules['difficulty_ratio'] ?? []);
                if (is_array($ratio) && array_sum($this->normalizeQuota($ratio)) > 0) {
                    $quota = $this->quotaFromRatio($ratio, $requestedTotal);
                    $quotaTotal = array_sum($quota);
                }
            }

            if ($quotaTotal > 0 && $quotaTotal !== $requestedTotal) {
                $messages[] = 'Tổng quota độ khó của ' . $label . ' chưa khớp số câu cần lấy.';
            }

            foreach ($quota as $level => $levelQuota) {
                if ($levelQuota <= 0) {
                    continue;
                }

                $difficultyPool = $this->buildPoolForSource($section, $rules, $source, $level);

                if ($difficultyPool->count() < $levelQuota) {
                    $messages[] = $label . ' không đủ câu ' . $this->getDifficultyLabel($level) . ' (' . $difficultyPool->count() . '/' . $levelQuota . ').';
                }
            }
        }

        return [
            'ok' => empty($messages),
            'available' => $available,
            'messages' => $messages,
        ];
    }

    /**
     * Get explicit configured sources from one rules array.
     *
     * @param array $rules
     *
     * @return Collection
     */
    private function getConfiguredSources(array $rules): Collection
    {
        return collect($rules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source))
            ->values();
    }

    /**
     * Normalize one difficulty quota payload.
     *
     * @param mixed $quota
     *
     * @return array
     */
    private function normalizeQuota(mixed $quota): array
    {
        if (!is_array($quota)) {
            return [
                'de' => 0,
                'trung_binh' => 0,
                'kho' => 0,
            ];
        }

        return [
            'de' => max(0, (int)($quota['de'] ?? 0)),
            'trung_binh' => max(0, (int)($quota['trung_binh'] ?? 0)),
            'kho' => max(0, (int)($quota['kho'] ?? 0)),
        ];
    }

    /**
     * Convert difficulty ratios into an exact question count.
     *
     * @param array $ratio
     * @param int $requestedTotal
     *
     * @return array
     */
    private function quotaFromRatio(array $ratio, int $requestedTotal): array
    {
        $weights = $this->normalizeQuota($ratio);
        $weightTotal = array_sum($weights);
        $quota = ['de' => 0, 'trung_binh' => 0, 'kho' => 0];

        if ($weightTotal <= 0 || $requestedTotal <= 0) {
            return $quota;
        }

        $remainders = [];

        foreach ($weights as $level => $weight) {
            $exact = $requestedTotal * $weight / $weightTotal;
            $quota[$level] = (int)floor($exact);
            $remainders[$level] = $exact - $quota[$level];
        }

        arsort($remainders);
        $remaining = $requestedTotal - array_sum($quota);

        foreach (array_keys($remainders) as $level) {
            if ($remaining <= 0) {
                break;
            }

            $quota[$level]++;
            $remaining--;
        }

        return $quota;
    }

    /**
     * Get requested total for one source.
     *
     * @param array $source
     *
     * @return int
     */
    private function getSourceRequestedTotal(array $source): int
    {
        return max(0, (int)($source['requested_total'] ?? ($source['count'] ?? 0)));
    }

    /**
     * Resolve one stable key for a configured source.
     *
     * @param array $source
     *
     * @return string
     */
    private function resolveConfiguredSourceKey(array $source): string
    {
        $sourceType = (string)($source['type'] ?? 'category');
        $sourceId = 'group' === $sourceType
            ? (int)($source['group_id'] ?? 0)
            : (int)($source['category_id'] ?? 0);

        return $sourceType . ':' . $sourceId . ':mondai:' . (int)($source['mondai_id'] ?? 0);
    }

    /**
     * Find the configured source that one question belongs to.
     *
     * @param object $question
     * @param Collection $sources
     *
     * @return array|null
     */
    private function findMatchingSourceForQuestion(object $question, Collection $sources): ?array
    {
        $configuredSourceKey = trim((string)($question->configured_source_key ?? ''));

        foreach ($sources as $source) {
            if ('' !== $configuredSourceKey && $configuredSourceKey === $this->resolveConfiguredSourceKey($source)) {
                return $source;
            }
        }

        $matchingSources = $sources
            ->filter(fn ($source) => $this->questionBelongsToSource($question, $source))
            ->values();

        if (1 === $matchingSources->count()) {
            return $matchingSources->first();
        }

        return null;
    }

    /**
     * Check whether one question belongs to a configured source.
     *
     * @param object $question
     * @param array $source
     *
     * @return bool
     */
    private function questionBelongsToSource(object $question, array $source): bool
    {
        $sourceType = (string)($source['type'] ?? 'category');

        if ('group' === $sourceType) {
            return (int)($question->group_id ?? 0) > 0
                && (int)($question->group_id ?? 0) === (int)($source['group_id'] ?? 0);
        }

        return (int)($question->category_id ?? 0) > 0
            && (int)($question->category_id ?? 0) === (int)($source['category_id'] ?? 0);
    }

    /**
     * Format one source label for diagnostics.
     *
     * @param array $source
     *
     * @return string
     */
    private function getSourceLabel(array $source): string
    {
        if (($source['type'] ?? 'category') === 'group') {
            return 'Nhóm câu #' . (int)($source['group_id'] ?? 0);
        }

        return 'Danh mục #' . (int)($source['category_id'] ?? 0);
    }

    /**
     * Map difficulty code to a short label.
     *
     * @param string $level
     *
     * @return string
     */
    private function getDifficultyLabel(string $level): string
    {
        return match ($level) {
            'de' => 'dễ',
            'trung_binh' => 'trung bình',
            'kho' => 'khó',
            default => $level,
        };
    }

    /**
     * Build the eligible question pool from configured question groups.
     *
     * @param array $groupIds
     * @param array $allowedTypes
     * @param string|null $doKho
     *
     * @return Collection
     */
    private function buildGroupPool(array $groupIds, array $allowedTypes, ?string $doKho = null): Collection
    {
        $items = DB::table('table_center_question_group_item')
            ->whereIn('group_id', $groupIds)
            ->orderBy('group_id')
            ->orderBy('thu_tu')
            ->get();

        return $items
            ->map(fn ($item) => $this->normalizeGroupPoolItem($item))
            ->filter(function (object $question) use ($allowedTypes, $doKho) {
                if (!empty($allowedTypes) && !in_array($question->loai ?? '', $allowedTypes, true)) {
                    return false;
                }

                if ($doKho && ($question->do_kho ?? null) !== $doKho) {
                    return false;
                }

                return true;
            })
            ->values();
    }

    /**
     * Normalize a question-group item to the random exam pool shape.
     *
     * @param object $item
     *
     * @return object
     */
    private function normalizeGroupPoolItem(object $item): object
    {
        $question = new stdClass();
        $question->id = (int)$item->id;
        $question->source = 'group_item';
        $question->group_id = (int)($item->group_id ?? 0);
        $question->bank_question_id = !empty($item->question_id) ? (int)$item->question_id : null;
        $question->loai = strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI'));
        $question->do_kho = $item->do_kho ?? 'trung_binh';
        $question->noi_dung = $item->noi_dung;
        $question->group_file = $item->file_dinh_kem ?? null;
        $question->group_media_files = $item->media_files ?? null;
        $question->giai_thich = null;
        $question->options_json = null;
        $question->pairs_json = null;
        $question->dap_an_dung = null;
        $question->dap_an_a = null;
        $question->dap_an_b = null;
        $question->dap_an_c = null;
        $question->dap_an_d = null;
        $question->category_id = null;
        $question->monhoc_id = null;
        $question->parent_id = null;

        $decoded = json_decode($item->dap_an ?? '[]', true);
        $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');
        $answers = $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []);

        if ($isRich) {
            $question->content_translations_json = $decoded['content_translations_json'] ?? null;
            $question->giai_thich = $decoded['giai_thich'] ?? null;
            $question->options_json = $decoded['options_json'] ?? null;
            $question->pairs_json = $decoded['pairs_json'] ?? null;
            $question->dap_an_dung = $decoded['dap_an_dung'] ?? null;
        }

        if (in_array($question->loai, ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH'], true)) {
            $options = [];

            foreach (array_values($answers) as $index => $answer) {
                $label = chr(65 + $index);
                $text = $answer['text'] ?? '';
                $options[] = [
                    'label' => $label,
                    'text' => $text,
                    'is_correct' => !empty($answer['is_correct']),
                ];
                $question->{'dap_an_' . strtolower($label)} = $text;
            }

            if (!$question->options_json && !empty($options)) {
                $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            }

            if (!$question->dap_an_dung) {
                $question->dap_an_dung = collect($options)
                    ->filter(fn ($option) => !empty($option['is_correct']))
                    ->pluck('label')
                    ->implode(',');
            }
        } elseif ('NOI' === $question->loai) {
            $pairs = collect($answers)->map(fn ($answer) => [
                'left' => $answer['text'] ?? '',
                'right' => $answer['match_key'] ?? '',
            ])->values()->all();

            if (!$question->pairs_json && !empty($pairs)) {
                $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
            }
        } elseif (!$question->dap_an_dung && !empty($answers)) {
            $question->dap_an_dung = collect($answers)
                ->filter(fn ($answer) => !empty($answer['is_correct']))
                ->pluck('text')
                ->filter()
                ->implode("\n");
        }

        return $question;
    }
}

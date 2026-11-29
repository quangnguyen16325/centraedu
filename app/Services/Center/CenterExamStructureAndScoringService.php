<?php

namespace App\Services\Center;

use App\Common\Constant;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Entity\Center\CenterExam;
use App\Repository\Center\ExamRepository;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CenterExamStructureAndScoringService
{
    public const MANUAL_GRADING_TYPES = KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES;
    public const DISPLAY_ONLY_TYPES = ['group_header'];
    public const QUESTION_BUCKETS = ['objective', 'manual'];
    public const MOCK_TEST_EXAM_KIND = CenterExam::MOCK_TEST_EXAM_KIND;

    public function __construct(
        private readonly CenterExamSchemaAndSectionService $schemaAndSectionService,
        private readonly CenterExamSectionRulesService $sectionRulesService,
        private readonly CenterExamLanguageFrameworkService $languageFrameworkService,
        private readonly ExamRepository $examRepository,
        private readonly CenterExamOutcomeService $outcomeService,
        private readonly JftExamService $jftExamService
    ) {
    }

    /**
     * Recalculate question points for an exam.
     *
     * @param int $examId
     *
     * @return void
     */
    public function recalculatePoints(int $examId): void
    {
        $this->jftExamService?->applyQuestionPoints($examId);

        $exam = DB::table('table_center_exam')->find($examId);

        if (!$exam) {
            return;
        }

        $questionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->select('id', 'type', 'points');

        if ($this->schemaAndSectionService->hasQuestionParentColumn()) {
            $questionQuery->addSelect('parent_id');
        } else {
            $questionQuery->selectRaw('NULL AS parent_id');
        }

        $questions = $questionQuery->get();
        $nestedStructuralParentIds = $this->schemaAndSectionService->collectNestedStructuralParentIds($questions);

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            $mondais = DB::table('table_center_exam_mondai')->where('exam_id', $examId)->get();

            if ($mondais->isNotEmpty()) {
                $this->updateUniformMondaiQuestionPoints($examId, $mondais, $nestedStructuralParentIds);

                $displayOnlyQuestionQuery = DB::table('table_center_exam_question')
                    ->where('exam_id', $examId)
                    ->whereIn('type', self::DISPLAY_ONLY_TYPES);

                $this->updateQuestionPointsIfChanged($displayOnlyQuestionQuery, 0);

                if (!empty($nestedStructuralParentIds)) {
                    $nestedStructuralQuestionQuery = DB::table('table_center_exam_question')
                        ->whereIn('id', $nestedStructuralParentIds);

                    $this->updateQuestionPointsIfChanged($nestedStructuralQuestionQuery, 0);
                }

                if ($this->schemaAndSectionService->hasQuestionSectionColumn() && DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
                    $sections = $this->schemaAndSectionService->getSections($examId);

                    foreach ($sections as $section) {
                        $essayVal = $exam->essay_count > 0 ? (float)$exam->essay_score / $exam->essay_count : 0;
                        $mcVal = $exam->mc_count > 0 ? (float)$exam->multiple_choice_score / $exam->mc_count : 0;

                        $sectionQuestionQuery = DB::table('table_center_exam_question')
                            ->where('exam_id', $examId)
                            ->where('section_code', $section->section_code)
                            ->whereNull('mondai_id')
                            ->whereNotIn('type', self::DISPLAY_ONLY_TYPES);

                        if (!empty($nestedStructuralParentIds)) {
                            $sectionQuestionQuery->whereNotIn('id', $nestedStructuralParentIds);
                        }

                        $this->updateQuestionPointsByTypeIfChanged($sectionQuestionQuery, $essayVal, $mcVal);
                    }
                }

                ExamRepository::forgetExamCache($examId);

                return;
            }
        }

        if ($this->schemaAndSectionService->hasQuestionSectionColumn() && DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            $sections = $this->schemaAndSectionService->getSections($examId);

            if ($sections->isNotEmpty()) {
                foreach ($sections as $section) {
                    $questionCount = max(1, (int)($section->question_count ?? 0));
                    $points = round((float)($section->section_score ?? 0) / $questionCount, 4);

                    $sectionQuestionQuery = DB::table('table_center_exam_question')
                        ->where('exam_id', $examId)
                        ->where('section_code', $section->section_code);

                    if (!empty($nestedStructuralParentIds)) {
                        $sectionQuestionQuery->whereNotIn('id', $nestedStructuralParentIds);
                    }

                    $this->updateQuestionPointsIfChanged($sectionQuestionQuery, $points);
                }

                $essayQuestionQuery = DB::table('table_center_exam_question')
                    ->where('exam_id', $examId)
                    ->whereNull('section_code')
                    ->whereIn('type', self::MANUAL_GRADING_TYPES);

                if (!empty($nestedStructuralParentIds)) {
                    $essayQuestionQuery->whereNotIn('id', $nestedStructuralParentIds);
                }

                $this->updateQuestionPointsIfChanged(
                    $essayQuestionQuery,
                    $exam->essay_count > 0 ? (float)$exam->essay_score / $exam->essay_count : 0
                );

                $objectiveQuestionQuery = DB::table('table_center_exam_question')
                    ->where('exam_id', $examId)
                    ->whereNull('section_code')
                    ->whereNotIn('type', self::DISPLAY_ONLY_TYPES)
                    ->whereNotIn('type', self::MANUAL_GRADING_TYPES);

                if (!empty($nestedStructuralParentIds)) {
                    $objectiveQuestionQuery->whereNotIn('id', $nestedStructuralParentIds);
                }

                $this->updateQuestionPointsIfChanged(
                    $objectiveQuestionQuery,
                    $exam->mc_count > 0 ? (float)$exam->multiple_choice_score / $exam->mc_count : 0
                );

                $displayOnlyQuestionQuery = DB::table('table_center_exam_question')
                    ->where('exam_id', $examId)
                    ->whereIn('type', self::DISPLAY_ONLY_TYPES);

                $this->updateQuestionPointsIfChanged($displayOnlyQuestionQuery, 0);

                if (!empty($nestedStructuralParentIds)) {
                    $nestedStructuralQuestionQuery = DB::table('table_center_exam_question')
                        ->whereIn('id', $nestedStructuralParentIds);

                    $this->updateQuestionPointsIfChanged($nestedStructuralQuestionQuery, 0);
                }

                ExamRepository::forgetExamCache($examId);

                return;
            }
        }

        $mcPoints = $exam->mc_count > 0 ? (float)$exam->multiple_choice_score / $exam->mc_count : 0;
        $essayPoints = $exam->essay_count > 0 ? (float)$exam->essay_score / $exam->essay_count : 0;

        $essayQuestionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->whereIn('type', self::MANUAL_GRADING_TYPES);

        if (!empty($nestedStructuralParentIds)) {
            $essayQuestionQuery->whereNotIn('id', $nestedStructuralParentIds);
        }

        $this->updateQuestionPointsIfChanged($essayQuestionQuery, $essayPoints);

        $objectiveQuestionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->whereNotIn('type', self::DISPLAY_ONLY_TYPES)
            ->whereNotIn('type', self::MANUAL_GRADING_TYPES);

        if (!empty($nestedStructuralParentIds)) {
            $objectiveQuestionQuery->whereNotIn('id', $nestedStructuralParentIds);
        }

        $this->updateQuestionPointsIfChanged($objectiveQuestionQuery, $mcPoints);

        $displayOnlyQuestionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->whereIn('type', self::DISPLAY_ONLY_TYPES);

        $this->updateQuestionPointsIfChanged($displayOnlyQuestionQuery, 0);

        if (!empty($nestedStructuralParentIds)) {
            $nestedStructuralQuestionQuery = DB::table('table_center_exam_question')
                ->whereIn('id', $nestedStructuralParentIds);

            $this->updateQuestionPointsIfChanged($nestedStructuralQuestionQuery, 0);
        }

        ExamRepository::forgetExamCache($examId);
    }

    /**
     * @param int $examId
     * @param array $sections
     *
     * @return void
     */
    public function syncSections(int $examId, array $sections): void
    {
        if (!$this->examRepository->hasTable('table_center_exam_section')) {
            return;
        }

        $hasMondaiTable = $this->examRepository->hasTable('table_center_exam_mondai');
        $hasPassQuestionCountColumn = $this->examRepository->hasColumn('table_center_exam_section', 'pass_question_count');
        $existingSections = $this->examRepository->getSections($examId);
        $this->jftExamService?->validateSectionLanguages($examId, $sections);
        $existingSectionsById = $existingSections->keyBy('id');
        $existingSectionsByCode = $existingSections->keyBy('section_code');
        $existingMondais = $this->examRepository->getMondais($examId);
        $existingMondaisById = $existingMondais->keyBy('id');
        $existingMondaisBySectionAndCode = $this->examRepository->getMondaisGroupedBySectionAndCode($examId);
        $keptSectionIds = [];
        $keptMondaiIds = [];
        $mondaiIdsToRedistribute = [];

        foreach ($sections as $index => $section) {
            if (!is_array($section) || empty($section['section_name'])) {
                continue;
            }

            $questionTypes = $section['question_types'] ?? [];
            $rawRules = $section['selection_rules'] ?? null;
            $selectionRules = is_array($rawRules) ? $rawRules : null;

            if (is_array($selectionRules) && !empty($selectionRules['sources'])) {
                $categoryIds = [];

                foreach ($selectionRules['sources'] as $src) {
                    $catId = (int)($src['category_id'] ?? 0);

                    if ($catId > 0) {
                        $categoryIds[] = $catId;
                    }
                }
                $selectionRules['source_category_ids'] = array_values(array_unique($categoryIds));
            }

            $sectionId = null;
            $sectionPayloadId = (int)($section['id'] ?? 0);
            $sectionCode = $section['section_code'] ?? null;

            if ($sectionPayloadId > 0 && $existingSectionsById->has($sectionPayloadId)) {
                $sectionId = $sectionPayloadId;
            } elseif ($sectionCode && $existingSectionsByCode->has($sectionCode)) {
                $sectionId = (int)$existingSectionsByCode->get($sectionCode)->id;
            }

            $sectionData = [
                'exam_id' => $examId,
                'section_code' => $sectionCode,
                'section_name' => $section['section_name'],
                'skill_code' => $section['skill_code'] ?? null,
                'question_bucket' => in_array($section['question_bucket'] ?? 'objective', self::QUESTION_BUCKETS, true)
                    ? $section['question_bucket']
                    : 'objective',
                'question_count' => max(0, (int)($section['question_count'] ?? 0)),
                'section_score' => (float)($section['section_score'] ?? 0),
                'duration_minutes' => !empty($section['duration_minutes']) ? max(0, (int)$section['duration_minutes']) : null,
                'prompt_language_code' => $section['prompt_language_code'] ?? null,
                'language_code' => $section['language_code'] ?? null,
                'question_types_json' => !empty($questionTypes) ? json_encode(array_values($questionTypes), JSON_UNESCAPED_UNICODE) : null,
                'selection_rules_json' => !empty($selectionRules) ? json_encode($selectionRules, JSON_UNESCAPED_UNICODE) : null,
                'instructions' => $section['instructions'] ?? null,
                'sort_order' => $index + 1,
                'updated_at' => now(),
            ];

            if ($hasPassQuestionCountColumn) {
                $sectionData['pass_question_count'] = max(0, (int)($section['pass_question_count'] ?? 0));
            }

            $sectionData['correct_points'] = isset($section['correct_points']) && '' !== $section['correct_points'] ? (float)$section['correct_points'] : null;
            $sectionData['wrong_points'] = isset($section['wrong_points']) && '' !== $section['wrong_points'] ? (float)$section['wrong_points'] : 0.0;

            if ($sectionId) {
                $this->examRepository->updateSection($sectionId, $examId, $sectionData);
            } else {
                $sectionData['created_at'] = now();
                $sectionId = $this->examRepository->insertSection($sectionData);
            }

            $keptSectionIds[] = (int)$sectionId;

            if ($hasMondaiTable && !empty($section['mondais'])) {
                foreach ($section['mondais'] as $mIndex => $mondai) {
                    $mondaiPayloadId = (int)($mondai['id'] ?? 0);
                    $mondaiCode = $mondai['mondai_code'] ?? null;
                    $mondaiId = null;

                    if ($mondaiPayloadId > 0 && $existingMondaisById->has($mondaiPayloadId)) {
                        $mondaiId = $mondaiPayloadId;
                    } elseif (
                        $mondaiCode
                        && isset($existingMondaisBySectionAndCode[$sectionId])
                        && $existingMondaisBySectionAndCode[$sectionId]->has($mondaiCode)
                    ) {
                        $mondaiId = (int)$existingMondaisBySectionAndCode[$sectionId]->get($mondaiCode)->id;
                    }

                    $mondaiData = [
                        'exam_id' => $examId,
                        'section_id' => $sectionId,
                        'mondai_code' => $mondaiCode,
                        'mondai_name' => $mondai['mondai_name'],
                        'scoring_mode' => $mondai['scoring_mode'] ?? 'uniform',
                        'points_per_question' => (float)($mondai['points_per_question'] ?? 1.00),
                        'total_score' => (float)($mondai['total_score'] ?? 0.00),
                        'question_count' => max(0, (int)($mondai['question_count'] ?? 0)),
                        'question_points_json' => isset($mondai['question_points']) ? json_encode($mondai['question_points']) : null,
                        'instructions' => $mondai['instructions'] ?? null,
                        'sort_order' => $mIndex + 1,
                        'updated_at' => now(),
                    ];

                    if ($mondaiId) {
                        $existingMondai = $existingMondaisById->get($mondaiId);

                        if (
                            $existingMondai
                            && (int)$existingMondai->question_count !== (int)$mondaiData['question_count']
                            && 'custom' === $mondaiData['scoring_mode']
                        ) {
                            $mondaiIdsToRedistribute[] = (int)$mondaiId;
                        }

                        $this->examRepository->updateMondai($mondaiId, $examId, $mondaiData);
                    } else {
                        $mondaiData['created_at'] = now();
                        $mondaiId = $this->examRepository->insertMondai($mondaiData);
                    }

                    $keptMondaiIds[] = (int)$mondaiId;
                }
            }
        }

        $this->examRepository->deleteMondaisExcept($examId, $keptMondaiIds);
        $this->examRepository->deleteSectionsExcept($examId, $keptSectionIds);
        $this->repairMissingMondaiAssignments($examId);
        $this->rebalanceExamQuestionSections($examId);

        foreach ($mondaiIdsToRedistribute as $mondaiId) {
            $this->rebalanceCustomMondaiQuestionPoints($examId, $mondaiId);
        }

        $this->schemaAndSectionService->clearSectionsCache($examId);
        $this->jftExamService?->applyQuestionPoints($examId);
    }

    /**
     * Rebalance question points inside a custom mondai.
     *
     * @param int $examId
     * @param int $mondaiId
     * @param int|null $lockedQuestionId
     *
     * @return void
     */
    public function rebalanceCustomMondaiQuestionPoints(int $examId, int $mondaiId, ?int $lockedQuestionId = null): void
    {
        if ($mondaiId <= 0 || !DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return;
        }

        $mondai = DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->where('id', $mondaiId)
            ->first();

        if (!$mondai || ($mondai->scoring_mode ?? 'uniform') !== 'custom') {
            return;
        }

        if (null !== ($mondai->question_points_json ?? null)) {
            $this->jftExamService?->applyQuestionPoints($examId);

            return;
        }

        $questions = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->where('mondai_id', $mondaiId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'type', 'points', 'parent_id', 'options_json']);

        $countableQuestions = $this->schemaAndSectionService->filterCountableQuestions($questions);

        if ($countableQuestions->isEmpty()) {
            return;
        }

        $totalUnits = max(0, (int)round((float)($mondai->total_score ?? 0) * 10000));
        $lockedQuestion = null;

        if ($lockedQuestionId) {
            $lockedQuestion = $countableQuestions->first(fn ($question) => (int)$question->id === $lockedQuestionId);
        }

        $nestedStructuralParentIds = array_flip($this->schemaAndSectionService->collectNestedStructuralParentIds($questions));
        $preservedQuestions = $countableQuestions
            ->filter(function ($question) use ($nestedStructuralParentIds) {
                return !empty($question->parent_id)
                    && isset($nestedStructuralParentIds[(int)$question->parent_id])
                    && $this->schemaAndSectionService->isNestedChildPointLocked($question);
            })
            ->values();

        if ($lockedQuestion) {
            $preservedQuestions = $preservedQuestions
                ->push($lockedQuestion)
                ->unique(fn ($question) => (int)$question->id)
                ->values();
        }

        if ($preservedQuestions->isNotEmpty()) {
            $preservedIds = array_flip(
                $preservedQuestions
                    ->pluck('id')
                    ->map(fn ($id) => (int)$id)
                    ->all()
            );
            $preservedUnits = $this->applyLockedPointsToQuestions($preservedQuestions, $totalUnits);
            $remainingQuestions = $countableQuestions
                ->reject(fn ($question) => isset($preservedIds[(int)$question->id]))
                ->values();

            if ($remainingQuestions->isEmpty()) {
                return;
            }

            $this->applyDistributedPointsToQuestions($remainingQuestions, $totalUnits - $preservedUnits);

            return;
        }

        $this->applyDistributedPointsToQuestions($countableQuestions, $totalUnits);
    }

    /**
     * Apply an exact point distribution across questions.
     *
     * @param Collection $questions
     * @param int $totalUnits
     *
     * @return void
     */
    public function applyDistributedPointsToQuestions(Collection $questions, int $totalUnits): void
    {
        $count = $questions->count();

        if ($count <= 0) {
            return;
        }

        $totalCents = max(0, (int)round($totalUnits / 100));
        $baseCents = intdiv($totalCents, $count);
        $remainderCents = $totalCents % $count;

        $questions->values()->each(function ($question, $index) use ($baseCents, $remainderCents): void {
            $pointsCents = $baseCents + ($index < $remainderCents ? 1 : 0);

            DB::table('table_center_exam_question')
                ->where('id', $question->id)
                ->update(['points' => $pointsCents / 100]);
        });
    }

    public function reserveNestedQuestionChildrenInSection(?array &$sectionAllocation, ?string $assignedSectionCode, string $parentQuestionType, array $children): bool
    {
        if (null === $sectionAllocation || empty($children)) {
            return true;
        }

        if (!$assignedSectionCode) {
            return false;
        }

        $trialAllocation = $sectionAllocation;
        $this->releaseSectionCapacity($trialAllocation, $assignedSectionCode);

        foreach ($children as $child) {
            $validation = $this->validateQuestionPlacementWithContext($trialAllocation, $parentQuestionType, $assignedSectionCode);

            if (!($validation['ok'] ?? false)) {
                return false;
            }

            $reservedSectionCode = $this->assignSectionCode($trialAllocation, $parentQuestionType, $assignedSectionCode, true);

            if (!$reservedSectionCode) {
                return false;
            }
        }

        $sectionAllocation = $trialAllocation;

        return true;
    }

    /**
     * Build difficulty ratio from exam percentages.
     *
     * @param object|null $exam
     *
     * @return array
     */
    public function buildExamDifficultyRatio(?object $exam): array
    {
        return [
            'de' => max(0, (int)($exam->pct_easy ?? 0)),
            'trung_binh' => max(0, (int)($exam->pct_medium ?? 0)),
            'kho' => max(0, (int)($exam->pct_hard ?? 0)),
        ];
    }

    /**
     * Check selected Mondai capacity.
     *
     * @param int $examId
     * @param int $targetMondaiId
     * @param int $requiredCount
     *
     * @return bool
     */
    public function mondaiHasRemainingCapacity(int $examId, int $targetMondaiId, int $requiredCount = 1): bool
    {
        if ($requiredCount <= 0) {
            return true;
        }

        $capacity = $this->getMondaiImportCapacity($examId, $targetMondaiId);

        return null !== $capacity && $capacity['remaining_count'] >= $requiredCount;
    }

    /**
     * Return selected Mondai import capacity.
     *
     * @param int $examId
     * @param int $targetMondaiId
     *
     * @return array|null
     */
    public function getMondaiImportCapacity(int $examId, int $targetMondaiId): ?array
    {
        if (
            !DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')
            || !DB::getSchemaBuilder()->hasColumn('table_center_exam_question', 'mondai_id')
        ) {
            return null;
        }

        $mondai = DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->where('id', $targetMondaiId)
            ->first();

        if (!$mondai) {
            return null;
        }

        $questionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->where('mondai_id', $targetMondaiId)
            ->select('id', 'type');

        if ($this->schemaAndSectionService->hasQuestionParentColumn()) {
            $questionQuery->addSelect('parent_id');
        } else {
            $questionQuery->selectRaw('NULL AS parent_id');
        }

        $questions = $questionQuery->get();
        $currentCount = $this->schemaAndSectionService->filterCountableQuestions($questions)->count();
        $questionCount = max(0, (int)($mondai->question_count ?? 0));

        return [
            'mondai_name' => (string)($mondai->mondai_name ?? 'Mondai'),
            'question_count' => $questionCount,
            'current_count' => $currentCount,
            'remaining_count' => max(0, $questionCount - $currentCount),
        ];
    }

    /**
     * @param int $examId
     * @param int|null $ignoreQuestionId
     *
     * @return array|null
     */
    public function buildSectionAllocationContext(int $examId, ?int $ignoreQuestionId = null): ?array
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            return null;
        }

        $sections = $this->schemaAndSectionService->getSections($examId);

        if ($sections->isEmpty()) {
            return null;
        }

        $context = [
            'sections' => $sections->map(function ($section) {
                return [
                    'section_code' => $section->section_code,
                    'section_name' => $section->section_name,
                    'question_bucket' => $section->question_bucket ?: 'objective',
                    'question_count' => max(0, (int)($section->question_count ?? 0)),
                    'section_score' => (float)($section->section_score ?? 0),
                    'question_types' => collect(json_decode($section->question_types_json ?? '[]', true) ?: [])
                        ->map(fn ($type) => strtoupper(trim((string)$type)))
                        ->filter()
                        ->values()
                        ->all(),
                    'current_count' => 0,
                    'sort_order' => (int)($section->sort_order ?? 0),
                ];
            })->values()->all(),
        ];

        $sectionIndexByCode = [];

        foreach ($context['sections'] as $index => $section) {
            $sectionIndexByCode[$section['section_code']] = $index;
        }

        $ignoredIds = $this->schemaAndSectionService->expandIgnoredQuestionIds($ignoreQuestionId);
        $questionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId);

        if (!empty($ignoredIds)) {
            $questionQuery->whereNotIn('id', $ignoredIds);
        }

        $questionQuery->orderBy('sort_order')->orderBy('id');

        if ($this->schemaAndSectionService->hasQuestionSectionColumn()) {
            $questionQuery->select('id', 'type', 'sort_order', 'section_code');
        } else {
            $questionQuery->select('id', 'type', 'sort_order')
                ->selectRaw('NULL AS section_code');
        }

        if ($this->schemaAndSectionService->hasQuestionParentColumn()) {
            $questionQuery->addSelect('parent_id');
        } else {
            $questionQuery->selectRaw('NULL AS parent_id');
        }

        $questions = $this->schemaAndSectionService->filterCountableQuestions($questionQuery->get());

        foreach ($questions as $question) {
            $sectionCode = trim((string)($question->section_code ?? ''));

            if ('' !== $sectionCode && array_key_exists($sectionCode, $sectionIndexByCode)) {
                $context['sections'][$sectionIndexByCode[$sectionCode]]['current_count']++;
                continue;
            }

            $this->assignSectionCode($context, (string)($question->type ?? ''), null, false);
        }

        return $context;
    }

    /**
     * @param int $examId
     * @param array $overrideConfig
     *
     * @return array
     */
    public function inspectQuestionStructure(int $examId, array $overrideConfig = []): array
    {
        $exam = DB::table('table_center_exam')->find($examId);

        if (!$exam) {
            return [
                'exam_id' => $examId,
                'has_sections' => false,
                'is_exact_match' => false,
                'has_blocking_issues' => true,
                'configured_total' => 0,
                'current_total' => 0,
                'missing_total' => 0,
                'extra_total' => 0,
                'configured_objective' => 0,
                'configured_manual' => 0,
                'current_objective' => 0,
                'current_manual' => 0,
                'fallback_count' => 0,
                'unmatched_question_count' => 0,
                'sections' => [],
                'issues' => ['Không tìm thấy đề thi cần kiểm tra.'],
                'warning_messages' => [],
                'blocking_message' => 'Không tìm thấy đề thi để kiểm tra cấu trúc câu hỏi.',
                'warning_message' => null,
            ];
        }

        $sections = $this->resolveQuestionStructureAuditSections($examId, $overrideConfig);
        $hasSections = !empty($sections);
        $isRandomPerStudent = ($exam->question_generation_mode ?? 'fixed') === 'random_per_student';

        if ($hasSections) {
            $configuredObjective = 0;
            $configuredManual = 0;

            foreach ($sections as $section) {
                if (($section['question_bucket'] ?? 'objective') === 'manual') {
                    $configuredManual += (int)($section['question_count'] ?? 0);
                } else {
                    $configuredObjective += (int)($section['question_count'] ?? 0);
                }
            }
        } else {
            $configuredObjective = max(0, (int)($overrideConfig['mc_count'] ?? $exam->mc_count ?? 0));
            $configuredManual = max(0, (int)($overrideConfig['essay_count'] ?? $exam->essay_count ?? 0));
        }

        $questionQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($this->schemaAndSectionService->hasQuestionSectionColumn()) {
            $questionQuery->select('id', 'type', 'section_code', 'sort_order');
        } else {
            $questionQuery->select('id', 'type', 'sort_order')
                ->selectRaw('NULL AS section_code');
        }

        if ($this->schemaAndSectionService->hasQuestionParentColumn()) {
            $questionQuery->addSelect('parent_id');
        } else {
            $questionQuery->selectRaw('NULL AS parent_id');
        }

        $questions = $questionQuery->get();
        $countableQuestions = $this->schemaAndSectionService->filterCountableQuestions($questions);

        $currentObjective = 0;
        $currentManual = 0;
        $fallbackCount = 0;
        $unmatchedQuestionCount = 0;

        if ($hasSections) {
            $sectionIndexByCode = [];

            foreach ($sections as $index => $section) {
                $sectionIndexByCode[$section['section_code']] = $index;
            }

            foreach ($countableQuestions as $question) {
                $sectionCode = trim((string)($question->section_code ?? ''));

                if ('' === $sectionCode || !array_key_exists($sectionCode, $sectionIndexByCode)) {
                    continue;
                }

                $sectionIndex = $sectionIndexByCode[$sectionCode];

                if ($isRandomPerStudent && ($sections[$sectionIndex]['question_bucket'] ?? 'objective') === 'objective') {
                    continue;
                }

                $sections[$sectionIndex]['current_count']++;
            }

            foreach ($countableQuestions as $question) {
                $sectionCode = trim((string)($question->section_code ?? ''));

                if ('' !== $sectionCode && array_key_exists($sectionCode, $sectionIndexByCode)) {
                    continue;
                }

                if ($isRandomPerStudent && 'manual' !== $this->schemaAndSectionService->questionBucketForType((string)($question->type ?? ''))) {
                    continue;
                }

                $fallbackIndex = $this->findQuestionStructureAuditSectionIndex($sections, (string)($question->type ?? ''));

                if (null === $fallbackIndex) {
                    $unmatchedQuestionCount++;
                    continue;
                }

                if ($isRandomPerStudent && ($sections[$fallbackIndex]['question_bucket'] ?? 'objective') === 'objective') {
                    continue;
                }

                $sections[$fallbackIndex]['current_count']++;
                $fallbackCount++;
            }
        }

        if ($isRandomPerStudent && $hasSections) {
            foreach ($sections as $index => $section) {
                $configuredRandomCount = $this->countRandomConfiguredQuestionsForSection($section);

                if ($configuredRandomCount <= 0) {
                    continue;
                }

                $sections[$index]['current_count'] = $configuredRandomCount;
            }
        }

        foreach ($sections as $section) {
            if (($section['question_bucket'] ?? 'objective') === 'manual') {
                $currentManual += max(0, (int)($section['current_count'] ?? 0));
            } else {
                $currentObjective += max(0, (int)($section['current_count'] ?? 0));
            }
        }

        if (!$hasSections) {
            foreach ($countableQuestions as $question) {
                if ('manual' === $this->schemaAndSectionService->questionBucketForType((string)($question->type ?? ''))) {
                    $currentManual++;
                } else {
                    $currentObjective++;
                }
            }
        }

        $sectionSummaries = [];
        $issues = [];

        foreach ($sections as $section) {
            $configuredCount = max(0, (int)($section['question_count'] ?? 0));
            $currentCount = max(0, (int)($section['current_count'] ?? 0));
            $difference = $currentCount - $configuredCount;
            $status = 0 === $difference ? 'ok' : ($difference < 0 ? 'missing' : 'extra');

            if ('missing' === $status) {
                $issues[] = 'Section "' . ($section['section_name'] ?: $section['section_code']) . '" đang thiếu ' . abs($difference) . " câu ({$currentCount}/{$configuredCount})";
            } elseif ('extra' === $status) {
                $issues[] = 'Section "' . ($section['section_name'] ?: $section['section_code']) . '" đang dư ' . abs($difference) . " câu ({$currentCount}/{$configuredCount})";
            }

            $sectionSummaries[] = [
                'section_code' => $section['section_code'],
                'section_name' => $section['section_name'],
                'question_bucket' => $section['question_bucket'] ?? 'objective',
                'question_count' => $configuredCount,
                'current_count' => $currentCount,
                'difference' => $difference,
                'status' => $status,
                'is_match' => 'ok' === $status,
                'question_types' => $section['question_types'] ?? [],
            ];
        }

        $configuredTotal = $configuredObjective + $configuredManual;
        $currentTotal = $currentObjective + $currentManual;
        $missingTotal = max($configuredTotal - $currentTotal, 0);
        $extraTotal = max($currentTotal - $configuredTotal, 0);

        if ($missingTotal > 0) {
            $issues[] = "Tổng số câu đang thiếu {$missingTotal} ({$currentTotal}/{$configuredTotal})";
        } elseif ($extraTotal > 0) {
            $issues[] = "Tổng số câu đang dư {$extraTotal} ({$currentTotal}/{$configuredTotal})";
        }

        if ($currentObjective !== $configuredObjective) {
            $deltaObjective = abs($currentObjective - $configuredObjective);
            $issues[] = $currentObjective < $configuredObjective
                ? "Phần trắc nghiệm đang thiếu {$deltaObjective} câu ({$currentObjective}/{$configuredObjective})"
                : "Phần trắc nghiệm đang dư {$deltaObjective} câu ({$currentObjective}/{$configuredObjective})";
        }

        if ($currentManual !== $configuredManual) {
            $deltaManual = abs($currentManual - $configuredManual);
            $issues[] = $currentManual < $configuredManual
                ? "Phần tự luận đang thiếu {$deltaManual} câu ({$currentManual}/{$configuredManual})"
                : "Phần tự luận đang dư {$deltaManual} câu ({$currentManual}/{$configuredManual})";
        }

        if ($unmatchedQuestionCount > 0) {
            $issues[] = "Có {$unmatchedQuestionCount} câu hỏi chưa khớp được với section nào trong cấu trúc hiện tại";
        }

        $warningMessages = [];

        if ($fallbackCount > 0) {
            $warningMessages[] = "Có {$fallbackCount} câu hỏi đang được tự khớp tạm vào section để hiển thị tiến độ. Bạn nên lưu lại cấu hình hoặc cập nhật câu hỏi để đồng bộ hoàn toàn.";
        }

        $issues = array_values(array_unique($issues));
        $warningMessages = array_values(array_unique($warningMessages));
        $isExactMatch = empty($issues);
        $blockingMessage = $isExactMatch
            ? 'Cấu trúc đề hiện đã khớp đúng số lượng câu hỏi theo cấu hình.'
            : 'Đề thi chưa thể lưu hoặc hoàn thành vì số lượng câu hỏi chưa khớp cấu hình: ' . implode(' · ', $issues) . '.';

        return [
            'exam_id' => $examId,
            'has_sections' => $hasSections,
            'is_exact_match' => $isExactMatch,
            'has_blocking_issues' => !$isExactMatch,
            'configured_total' => $configuredTotal,
            'current_total' => $currentTotal,
            'missing_total' => $missingTotal,
            'extra_total' => $extraTotal,
            'configured_objective' => $configuredObjective,
            'configured_manual' => $configuredManual,
            'current_objective' => $currentObjective,
            'current_manual' => $currentManual,
            'fallback_count' => $fallbackCount,
            'unmatched_question_count' => $unmatchedQuestionCount,
            'sections' => $sectionSummaries,
            'issues' => $issues,
            'warning_messages' => $warningMessages,
            'blocking_message' => $blockingMessage,
            'warning_message' => !empty($warningMessages) ? implode(' ', $warningMessages) : null,
        ];
    }

    /**
     * @param array|null $context
     * @param string $questionType
     * @param string|null $preferredSectionCode
     * @param bool $strictPreferred
     *
     * @return string|null
     */
    public function assignSectionCode(?array &$context, string $questionType, ?string $preferredSectionCode = null, bool $strictPreferred = false): ?string
    {
        if (null === $context || empty($context['sections'])) {
            return null;
        }

        $normalizedType = (string)$questionType;
        $preferredSectionCode = $preferredSectionCode ? trim($preferredSectionCode) : null;

        if ($preferredSectionCode) {
            foreach ($context['sections'] as $index => $section) {
                if (($section['section_code'] ?? null) !== $preferredSectionCode) {
                    continue;
                }

                if ($this->sectionAcceptsQuestionType($section, $normalizedType) && $this->sectionHasCapacity($section)) {
                    $context['sections'][$index]['current_count']++;

                    return $preferredSectionCode;
                }

                if ($strictPreferred) {
                    return null;
                }

                break;
            }
        }

        $candidateIndexes = [
            ...$this->findSectionCandidates($context['sections'], $normalizedType, true, true),
            ...$this->findSectionCandidates($context['sections'], $normalizedType, true, false),
        ];

        foreach (array_values(array_unique($candidateIndexes)) as $index) {
            $context['sections'][$index]['current_count']++;

            return $context['sections'][$index]['section_code'] ?? null;
        }

        return null;
    }

    /**
     * @param int $examId
     * @param string $questionType
     * @param string|null $preferredSectionCode
     * @param int|null $ignoreQuestionId
     *
     * @return array{ok: bool, code: string, message: ?string, resolved_section_code: ?string}
     */
    public function validateQuestionPlacement(int $examId, string $questionType, ?string $preferredSectionCode = null, ?int $ignoreQuestionId = null): array
    {
        return $this->validateQuestionPlacementWithContext(
            $this->buildSectionAllocationContext($examId, $ignoreQuestionId),
            $questionType,
            $preferredSectionCode
        );
    }

    /**
     * Get target section selection error message.
     *
     * @param int $examId
     * @param string|null $sectionCode
     *
     * @return string|null
     */
    public function getTargetSectionSelectionError(int $examId, ?string $sectionCode): ?string
    {
        $availableSectionCodes = $this->getExamSectionCodes($examId);

        if (empty($availableSectionCodes)) {
            return null;
        }

        if (!$sectionCode) {
            return 'Vui lòng chọn 1 section trong khung cấu trúc đề trước khi import câu hỏi từ nguồn có sẵn.';
        }

        if (!in_array($sectionCode, $availableSectionCodes, true)) {
            return 'Section đang chọn không còn hợp lệ. Vui lòng chọn lại trong khung cấu trúc đề.';
        }

        return null;
    }

    /**
     * Get question section selection error message.
     *
     * @param int $examId
     * @param string|null $sectionCode
     * @param int|null $parentId
     *
     * @return string|null
     */
    public function getQuestionSectionSelectionError(int $examId, ?string $sectionCode, ?int $parentId = null): ?string
    {
        $availableSectionCodes = $this->getExamSectionCodes($examId);

        if (empty($availableSectionCodes) || $parentId) {
            return null;
        }

        if (!$sectionCode) {
            return 'Đề này đang dùng khung section. Vui lòng chọn 1 section trước khi thêm hoặc sửa câu hỏi.';
        }

        if (!in_array($sectionCode, $availableSectionCodes, true)) {
            return 'Section được chọn cho câu hỏi không hợp lệ. Vui lòng chọn lại.';
        }

        return null;
    }

    /**
     * Get question placement error message.
     *
     * @param int $examId
     * @param string $questionType
     * @param string|null $sectionCode
     * @param int|null $parentId
     * @param int|null $ignoreQuestionId
     *
     * @return string|null
     */
    public function getQuestionPlacementError(
        int $examId,
        string $questionType,
        ?string $sectionCode,
        ?int $parentId = null,
        ?int $ignoreQuestionId = null
    ): ?string {
        $resolvedSectionCode = $this->resolveQuestionPlacementSectionCode($examId, $sectionCode, $parentId, $ignoreQuestionId);
        $validation = $this->validateQuestionPlacement($examId, $questionType, $resolvedSectionCode, $ignoreQuestionId);

        if ($validation['ok'] ?? false) {
            return null;
        }

        return $validation['message'] ?? 'Câu hỏi này không phù hợp với khung cấu trúc đề hiện tại.';
    }

    /**
     * Get question structure blocking message.
     *
     * @param int $examId
     * @param array $overrideConfig
     *
     * @return string|null
     */
    public function getQuestionStructureBlockingMessage(int $examId, array $overrideConfig = []): ?string
    {
        $audit = $this->inspectQuestionStructure($examId, $overrideConfig);

        if ($audit['is_exact_match'] ?? false) {
            return null;
        }

        return $audit['blocking_message'] ?? 'Đề thi chưa khớp đúng số lượng câu hỏi theo cấu hình hiện tại.';
    }

    /**
     * @param array|null $context
     * @param string $questionType
     * @param string|null $preferredSectionCode
     *
     * @return array{ok: bool, code: string, message: ?string, resolved_section_code: ?string}
     */
    public function validateQuestionPlacementWithContext(?array $context, string $questionType, ?string $preferredSectionCode = null): array
    {
        $preferredSectionCode = $preferredSectionCode ? trim($preferredSectionCode) : null;

        if (null === $context || empty($context['sections'])) {
            return [
                'ok' => true,
                'code' => 'no_sections',
                'message' => null,
                'resolved_section_code' => $preferredSectionCode,
            ];
        }

        $typeLabel = $this->questionTypeDisplayName($questionType);
        $bucket = $this->schemaAndSectionService->questionBucketForType($questionType);
        $bucketLabel = $this->questionBucketDisplayName($bucket);

        if ($preferredSectionCode) {
            $preferredSection = collect($context['sections'])
                ->first(fn ($section) => ($section['section_code'] ?? null) === $preferredSectionCode);

            if (!$preferredSection) {
                return [
                    'ok' => false,
                    'code' => 'invalid_section',
                    'message' => 'Section đang chọn không còn hợp lệ. Vui lòng tải lại trang và chọn lại section đích.',
                    'resolved_section_code' => null,
                ];
            }

            $sectionName = (string)($preferredSection['section_name'] ?? $preferredSectionCode);

            if ($bucket !== ($preferredSection['question_bucket'] ?? 'objective')) {
                return [
                    'ok' => false,
                    'code' => 'bucket_mismatch',
                    'message' => "Section \"{$sectionName}\" chỉ nhận câu hỏi nhóm {$this->questionBucketDisplayName((string)($preferredSection['question_bucket'] ?? 'objective'))}. Không thể thêm câu \"{$typeLabel}\" vào đây.",
                    'resolved_section_code' => null,
                ];
            }

            if (!$this->sectionAcceptsQuestionType($preferredSection, $questionType)) {
                $allowedTypesText = $this->formatAllowedQuestionTypes($preferredSection['question_types'] ?? []);

                return [
                    'ok' => false,
                    'code' => 'type_mismatch',
                    'message' => "Section \"{$sectionName}\" không nhận loại câu hỏi \"{$typeLabel}\". Loại đang được cấu hình: {$allowedTypesText}.",
                    'resolved_section_code' => null,
                ];
            }

            if (!$this->sectionHasCapacity($preferredSection)) {
                $configuredCount = max(0, (int)($preferredSection['question_count'] ?? 0));

                return [
                    'ok' => false,
                    'code' => 'section_full',
                    'message' => $configuredCount > 0
                        ? "Section \"{$sectionName}\" đã đủ {$configuredCount} câu theo cấu hình, không thể thêm thêm câu \"{$typeLabel}\"."
                        : "Section \"{$sectionName}\" hiện không còn chỗ trống cho loại câu hỏi \"{$typeLabel}\".",
                    'resolved_section_code' => null,
                ];
            }

            return [
                'ok' => true,
                'code' => 'preferred_ok',
                'message' => null,
                'resolved_section_code' => $preferredSectionCode,
            ];
        }

        $candidateIndexes = [
            ...$this->findSectionCandidates($context['sections'], $questionType, true, true),
        ];
        $resolvedSectionCode = null;

        foreach (array_values(array_unique($candidateIndexes)) as $index) {
            $resolvedSectionCode = $context['sections'][$index]['section_code'] ?? null;

            if ($resolvedSectionCode) {
                break;
            }
        }

        if ($resolvedSectionCode) {
            return [
                'ok' => true,
                'code' => 'matched',
                'message' => null,
                'resolved_section_code' => $resolvedSectionCode,
            ];
        }

        $bucketSections = array_values(array_filter(
            $context['sections'],
            fn ($section) => ($section['question_bucket'] ?? 'objective') === $bucket
        ));

        if (empty($bucketSections)) {
            return [
                'ok' => false,
                'code' => 'bucket_unavailable',
                'message' => "Đề này chưa có section dành cho nhóm câu hỏi {$bucketLabel}, nên không thể thêm câu \"{$typeLabel}\".",
                'resolved_section_code' => null,
            ];
        }

        $typeSections = array_values(array_filter(
            $bucketSections,
            fn ($section) => $this->sectionAcceptsQuestionType($section, $questionType)
        ));

        if (empty($typeSections)) {
            return [
                'ok' => false,
                'code' => 'type_unavailable',
                'message' => "Khung cấu trúc đề hiện chưa có section nào nhận loại câu hỏi \"{$typeLabel}\". Vui lòng chỉnh lại section hoặc đổi loại câu hỏi.",
                'resolved_section_code' => null,
            ];
        }

        return [
            'ok' => false,
            'code' => 'section_full',
            'message' => "Các section nhận loại câu hỏi \"{$typeLabel}\" đã đủ số lượng cấu hình. Hãy tăng số câu của section hoặc chọn section khác phù hợp.",
            'resolved_section_code' => null,
        ];
    }

    /**
     * @param int $examId
     *
     * @return void
     */
    public function rebalanceExamQuestionSections(int $examId): void
    {
        if (!$this->schemaAndSectionService->hasQuestionSectionColumn()) {
            return;
        }

        $questions = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        if ($questions->isEmpty()) {
            return;
        }

        $exam = DB::table('table_center_exam')->find($examId);
        $sectionAllocation = $this->buildSectionAllocationContext($examId);

        if (null === $sectionAllocation) {
            DB::table('table_center_exam_question')
                ->where('exam_id', $examId)
                ->whereNotNull('section_code')
                ->update(['section_code' => null]);

            $this->recalculatePoints($examId);

            return;
        }

        foreach ($sectionAllocation['sections'] as $index => $section) {
            $sectionAllocation['sections'][$index]['current_count'] = 0;
        }

        $mondaisById = [];

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            $mondaisById = DB::table('table_center_exam_mondai')
                ->where('exam_id', $examId)
                ->get()
                ->keyBy('id')
                ->all();
        }

        $assignedSectionsByQuestionId = [];
        $questionSectionUpdates = [];
        $structuralQuestionIds = array_flip($this->schemaAndSectionService->collectNestedStructuralParentIds($questions));
        $nestedAudioParentsByChildId = $questions
            ->filter(fn ($question) => !empty($question->parent_id) && isset($structuralQuestionIds[(int)$question->parent_id]))
            ->mapWithKeys(fn ($question) => [(int)$question->id => (int)$question->parent_id])
            ->all();
        $questionsById = $questions->keyBy('id');
        $structuralQuestions = collect();

        foreach ($questions as $question) {
            if ($this->schemaAndSectionService->isDisplayOnlyQuestionType((string)$question->type) || isset($structuralQuestionIds[(int)$question->id])) {
                $structuralQuestions->push($question);
                continue;
            }

            $preferredSectionCode = $this->extractQuestionSectionCode($question);
            $allocationType = (string)$question->type;

            if (isset($nestedAudioParentsByChildId[(int)$question->id])) {
                $parentQuestion = $questionsById->get($nestedAudioParentsByChildId[(int)$question->id]);

                if ($parentQuestion) {
                    $preferredSectionCode = $this->extractQuestionSectionCode($parentQuestion) ?: $preferredSectionCode;
                    $allocationType = (string)($parentQuestion->type ?? $allocationType);
                }
            }

            $sectionCode = $this->assignSectionCode(
                $sectionAllocation,
                $allocationType,
                $preferredSectionCode,
                false
            );
            $assignedSectionsByQuestionId[$question->id] = $sectionCode;
            $points = $this->schemaAndSectionService->resolveQuestionPoints($exam, $sectionAllocation, $sectionCode, (string)$question->type);
            $mondaiId = !empty($question->mondai_id) ? (int)$question->mondai_id : 0;

            if (!$mondaiId && isset($nestedAudioParentsByChildId[(int)$question->id])) {
                $parentQuestion = $questionsById->get($nestedAudioParentsByChildId[(int)$question->id]);
                $mondaiId = !empty($parentQuestion?->mondai_id) ? (int)$parentQuestion->mondai_id : 0;
            }

            if ($mondaiId > 0 && isset($mondaisById[$mondaiId])) {
                $mondai = $mondaisById[$mondaiId];

                if (($mondai->scoring_mode ?? 'uniform') === 'custom') {
                    $points = isset($question->points) && (float)$question->points > 0
                        ? (float)$question->points
                        : (float)$mondai->points_per_question;
                } else {
                    $points = (float)$mondai->points_per_question;
                }
            }

            if (
                isset($nestedAudioParentsByChildId[(int)$question->id])
                && (float)($question->points ?? 0) > 0
            ) {
                $points = (float)$question->points;
            }

            if ($this->questionSectionOrPointsChanged($question, $sectionCode, $points)) {
                $questionSectionUpdates[] = [
                    'id' => (int)$question->id,
                    'section_code' => $sectionCode,
                    'points' => $points,
                ];
            }
        }

        foreach ($structuralQuestions as $question) {
            $childSectionCode = collect($questions)
                ->first(function ($item) use ($question, $assignedSectionsByQuestionId) {
                    return (int)($item->parent_id ?? 0) === (int)$question->id
                        && array_key_exists($item->id, $assignedSectionsByQuestionId);
                });

            $resolvedSectionCode = $childSectionCode ? ($assignedSectionsByQuestionId[$childSectionCode->id] ?? null) : null;

            if ($this->questionSectionOrPointsChanged($question, $resolvedSectionCode, 0)) {
                $questionSectionUpdates[] = [
                    'id' => (int)$question->id,
                    'section_code' => $resolvedSectionCode,
                    'points' => 0,
                ];
            }
        }

        $this->updateQuestionSectionsAndPoints($questionSectionUpdates);

        if (!empty($questionSectionUpdates)) {
            ExamRepository::forgetExamCache($examId);
        }
    }

    /**
     * @param array $data
     * @param array $sections
     *

     * @return array
     */
    public function prepareExamPayload(array $data, array $sections): array
    {
        $data['exam_mode'] = $data['exam_mode'] ?? 'standard_exam';
        $data['structure_mode'] = $data['structure_mode'] ?? 'manual';
        $data['exam_kind'] = $data['exam_kind'] ?? 'test';
        $data['public_practice_mode'] = $this->schemaAndSectionService->normalizePublicPracticeMode($data['public_practice_mode'] ?? null);
        $data['explanation_visibility_mode'] = $this->schemaAndSectionService->normalizeExplanationVisibilityMode($data['explanation_visibility_mode'] ?? null);
        $data['audio_seek_lock_enabled'] = $this->schemaAndSectionService->normalizeAudioSeekLockEnabled($data['audio_seek_lock_enabled'] ?? null);
        $data['audio_max_plays'] = $this->schemaAndSectionService->normalizeAudioMaxPlays($data['audio_max_plays'] ?? null);
        $data['audience_mode'] = $this->normalizeAudienceModeByExamKind(
            $data['exam_kind'],
            $data['audience_mode'] ?? 'student_only'
        );
        $data['language_code'] = $data['language_code'] ?: null;
        $data['framework_code'] = ($frameworkCode = trim((string)($data['framework_code'] ?? ''))) !== ''
            ? Str::lower($frameworkCode)
            : null;
        $data['level_code'] = ($levelCode = trim((string)($data['level_code'] ?? ''))) !== ''
            ? Str::lower($levelCode)
            : null;

        if ('language_exam' !== $data['exam_mode']) {
            $data['language_code'] = null;
            $data['level_code'] = null;
        }

        if (!$data['framework_code']) {
            $data['framework_code'] = $this->resolveDefaultFrameworkCode($data['exam_mode'], $data['language_code']);
        }

        $this->sectionRulesService->validateExamModeCompatibility($data['exam_mode'], $data['language_code'], $data['framework_code'], $data['level_code']);

        if (isset($data['jft_timing_mode']) && !in_array($data['jft_timing_mode'], ['sections', 'whole_exam'], true)) {
            throw ValidationException::withMessages(['jft_timing_mode' => 'Chế độ thời gian thi không hợp lệ.']);
        }

        if (
            'whole_exam' === ($data['jft_timing_mode'] ?? null)
            && (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== $data['framework_code']
                || !is_numeric($data['duration_minutes'] ?? null)
                || (int)$data['duration_minutes'] < 1 || (int)$data['duration_minutes'] > 600)
        ) {
            throw ValidationException::withMessages(['duration_minutes' => 'Thời gian toàn đề JFT phải từ 1 đến 600 phút.']);
        }

        $effectiveSections = !empty($sections) ? $sections : $this->buildFallbackSections($data);

        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== $data['framework_code']) {
            foreach ($effectiveSections as &$section) {
                $section['prompt_language_code'] = null;

                foreach ($section['mondais'] ?? [] as $index => $mondai) {
                    $section['mondais'][$index]['question_points'] = null;
                }
            }
            unset($section);
        }
        $effectiveSections = $this->alignSectionsWithExamMeta($effectiveSections, $data['exam_mode'], $data['language_code']);
        $this->sectionRulesService->validateSectionSetForExamMode(
            $effectiveSections,
            $data['exam_mode'],
            $data['language_code'],
            $data['framework_code'],
            $data['level_code'],
            $data['structure_mode']
        );

        if (!empty($effectiveSections)) {
            $totals = $this->sectionRulesService->summarizeSections($effectiveSections);
            $data['sections'] = $effectiveSections;
            $data['mc_count'] = $totals['objective_count'];
            $data['essay_count'] = $totals['manual_count'];
            $data['multiple_choice_score'] = $totals['objective_score'];
            $data['essay_score'] = $totals['manual_score'];
            $data['total_score'] = $totals['total_score'];

            if ($totals['duration_minutes'] > 0 && 'whole_exam' !== ($data['jft_timing_mode'] ?? null)) {
                $data['duration_minutes'] = $totals['duration_minutes'];
            }

            $data['exam_type'] = $totals['objective_count'] > 0 && $totals['manual_count'] > 0
                ? 'mixed'
                : ($totals['manual_count'] > 0 ? 'essay' : 'multiple_choice');
        }

        $jlptStandards = $this->schemaAndSectionService->resolveJlptStandards($data);

        if (!empty($jlptStandards)) {
            $data['total_score'] = Constant::JLPT_TOTAL_SCORE;
            $data['pass_points'] = $jlptStandards['pass_points'];
        }

        $jftStandards = $this->resolveJftStandards($data);

        if (!empty($jftStandards)) {
            $data['total_score'] = $jftStandards['total_score'];
            $data['pass_points'] = $jftStandards['pass_points'];
        }

        $data['pass_points'] = $this->schemaAndSectionService->normalizeExamPassPoints(
            $data['pass_points'] ?? null,
            $data['pass_score'] ?? null,
            (float)($data['total_score'] ?? 0)
        );
        $data['pass_score'] = $this->schemaAndSectionService->convertPassPointsToPercent(
            (float)($data['pass_points'] ?? 0),
            (float)($data['total_score'] ?? 0)
        );

        $data['config_json'] = $this->schemaAndSectionService->mergeExamConfig(
            $data['config_json'] ?? null,
            [
                'ui_mode' => $data['exam_mode'],
                'jft_timing_mode' => KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === $data['framework_code']
                    ? ($data['jft_timing_mode'] ?? 'sections') : 'sections',
                'has_sections' => !empty($data['sections']),
                'section_count' => count($data['sections'] ?? []),
                'framework_code' => $data['framework_code'],
                'level_code' => $data['level_code'],
                'jlpt_scoring' => $jlptStandards,
                'jft_scoring' => $jftStandards,
                'public_practice_mode' => $data['public_practice_mode'],
                'explanation_visibility_mode' => $data['explanation_visibility_mode'],
                'audio_seek_lock_enabled' => $data['audio_seek_lock_enabled'],
                'audio_max_plays' => $data['audio_max_plays'],
                'shuffle_questions' => !empty($data['shuffle_questions']),
                'correct_points' => isset($data['correct_points']) && '' !== trim((string)$data['correct_points']) ? (float)$data['correct_points'] : null,
                'wrong_points' => isset($data['wrong_points']) && '' !== trim((string)$data['wrong_points']) ? (float)$data['wrong_points'] : 0.0,
            ]
        );

        return $data;
    }

    /**
     * @param array $sections
     * @param string $examMode
     * @param string|null $languageCode
     *

     * @return array
     */
    public function alignSectionsWithExamMeta(array $sections, string $examMode, ?string $languageCode): array
    {
        return collect($sections)

            ->map(function (array $section) use ($examMode, $languageCode) {
                $section['language_code'] = 'language_exam' === $examMode ? $languageCode : null;

                return $section;
            })

            ->values()

            ->all();
    }

    /**
     * @param string $examMode
     * @param string|null $languageCode
     *

     * @return string|null
     */
    public function resolveDefaultFrameworkCode(string $examMode, ?string $languageCode): ?string
    {
        if ('language_exam' === $examMode) {
            return match ($languageCode) {
                'en', 'ja', 'ko', 'zh' => 'internal_standard',

                default => null,
            };
        }

        return match ($examMode) {
            'basic_quiz' => 'basic_quiz',

            'standard_exam' => 'standard_exam',

            'advanced_custom' => 'advanced_custom',

            default => 'custom',
        };
    }

    /**
     * @param string|null $rawJson
     *

     * @return array
     */
    public function parseSectionsInput(?string $rawJson): array
    {
        $value = trim((string)$rawJson);

        if ('' === $value) {
            return [];
        }

        $decoded = json_decode($value, true);

        if (!is_array($decoded)) {
            throw ValidationException::withMessages([
                'sections_json' => 'Cấu trúc phần thi không hợp lệ. Vui lòng tải lại trang và thử lại.',
            ]);
        }

        if (count($decoded) > 20) {
            throw ValidationException::withMessages([
                'sections_json' => 'Một đề thi chỉ nên có tối đa 20 phần.',
            ]);
        }

        $sections = collect($decoded)

            ->values()

            ->map(fn ($section, $index) => $this->normalizeSection($section, $index))

            ->filter()

            ->values()

            ->all();

        $this->sectionRulesService->validateSectionCodeUniqueness($sections);

        return $sections;
    }

    public function normalizeSection(mixed $section, int $index): ?array
    {
        if (!is_array($section)) {
            return null;
        }

        $sectionName = trim((string)($section['section_name'] ?? ''));
        $skillCode = trim((string)($section['skill_code'] ?? ''));
        $instructions = trim((string)($section['instructions'] ?? ''));
        $questionBucket = trim((string)($section['question_bucket'] ?? 'objective'));
        $questionCount = max(0, (int)($section['question_count'] ?? 0));
        $passQuestionCount = max(0, (int)($section['pass_question_count'] ?? 0));
        $sectionScore = round((float)($section['section_score'] ?? 0), 2);
        $durationMinutes = max(0, (int)($section['duration_minutes'] ?? 0));
        $languageCode = trim((string)($section['language_code'] ?? ''));
        $promptLanguage = trim((string)($section['prompt_language_code'] ?? ''));

        if ('' !== $promptLanguage && !isset(JftExamService::LANGUAGES[$promptLanguage])) {
            throw ValidationException::withMessages(['sections_json' => 'Ngôn ngữ nội dung câu hỏi không được hỗ trợ.']);
        }

        $hasAnyData = '' !== $sectionName
            || '' !== $skillCode
            || '' !== $instructions
            || $questionCount > 0
            || $sectionScore > 0;

        if (!$hasAnyData) {
            return null;
        }

        $questionTypes = $this->sectionRulesService->normalizeQuestionTypeRules($section['question_types'] ?? []);
        $sectionCode = trim((string)($section['section_code'] ?? ''));
        $selectionRules = $this->normalizeSectionSelectionRules($section['selection_rules'] ?? null);

        $normalizedSectionCode = '' !== $sectionCode
            ? Str::slug($sectionCode, '_')
            : Str::slug($sectionName, '_');

        $this->sectionRulesService->validateSectionQuestionTypes($sectionName, $questionBucket, $questionTypes);

        return [
            'id' => max(0, (int)($section['id'] ?? 0)),
            'section_code' => $normalizedSectionCode ?: 'section_' . ($index + 1),
            'section_name' => $sectionName,
            'skill_code' => '' !== $skillCode ? Str::slug($skillCode, '_') : null,
            'question_bucket' => $questionBucket,
            'question_count' => $questionCount,
            'pass_question_count' => 'objective' === $questionBucket ? min($passQuestionCount, $questionCount) : 0,
            'section_score' => $sectionScore,
            'duration_minutes' => $durationMinutes > 0 ? $durationMinutes : null,
            'language_code' => '' !== $languageCode ? $languageCode : null,
            'prompt_language_code' => '' !== $promptLanguage ? $promptLanguage : null,
            'question_types' => $questionTypes,
            'selection_rules' => $selectionRules,
            'instructions' => '' !== $instructions ? $instructions : null,
            'mondais' => $this->normalizeMondais($section['mondais'] ?? [], $index),
            'correct_points' => isset($section['correct_points']) && '' !== $section['correct_points'] ? round((float)$section['correct_points'], 2) : null,
            'wrong_points' => isset($section['wrong_points']) && '' !== $section['wrong_points'] ? (float)$section['wrong_points'] : 0.0,
        ];
    }

    /**
     * Validate exam scoring structure.
     *
     * @param int $examId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateExamScoringStructure(int $examId): void
    {
        $exam = DB::table('table_center_exam')->find($examId);

        if (!$exam || 'ja' !== $exam->language_code || !in_array($exam->framework_code, ['jlpt_like', KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE], true)) {
            return;
        }

        $isJft = KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === $exam->framework_code;
        $requiredTotal = $isJft ? KiemTraCuoiHocPhanConstants::JFT_TOTAL_SCORE : Constant::JLPT_TOTAL_SCORE;
        $examFamily = $isJft ? KiemTraCuoiHocPhanConstants::JFT_SHORT_LABEL : 'JLPT';

        if (abs((float)$exam->total_score - (float)$requiredTotal) > 0.001) {
            throw ValidationException::withMessages([
                'total_score' => 'Tổng điểm đề thi ' . $examFamily . ' bắt buộc phải là ' . $requiredTotal . ' điểm.',
            ]);
        }

        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            return;
        }

        $sections = DB::table('table_center_exam_section')->where('exam_id', $examId)->get();
        $totalSectionsScore = $sections->sum('section_score');

        if (abs($totalSectionsScore - (float)$requiredTotal) > 0.001) {
            throw ValidationException::withMessages([
                'sections_json' => "Tổng điểm của các Phần thi lớn ({$totalSectionsScore}) phải bằng đúng " . $requiredTotal . ' điểm.',
            ]);
        }

        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return;
        }

        foreach ($sections as $sec) {
            $mondais = DB::table('table_center_exam_mondai')
                ->where('section_id', $sec->id)
                ->get();

            if ($mondais->isNotEmpty()) {
                $totalMondaiScore = $mondais->sum('total_score');

                if (abs($totalMondaiScore - $sec->section_score) > 0.001) {
                    throw ValidationException::withMessages([
                        'sections_json' => $isJft
                            ? 'Phần "' . $sec->section_name . '": điểm phần là ' . round((float)$sec->section_score, 2) . '; tổng điểm các Mondai hiện là ' . round((float)$totalMondaiScore, 2) . '. Vui lòng điều chỉnh cho khớp.'
                            : "Tổng điểm của các dạng bài (Mondai) trong phần '{$sec->section_name}' ({$totalMondaiScore}) phải bằng điểm của phần này ({$sec->section_score}).",
                    ]);
                }
            }
        }
    }

    /**
     * Restore missing Mondai tags for questions after structure changes.
     *
     * @param int $examId
     *
     * @return void
     */
    private function repairMissingMondaiAssignments(int $examId): void
    {
        if (
            !DB::getSchemaBuilder()->hasTable('table_center_exam_section')
            || !DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')
            || !DB::getSchemaBuilder()->hasColumn('table_center_exam_question', 'mondai_id')
        ) {
            return;
        }

        $sections = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        if ($sections->isEmpty()) {
            return;
        }

        $mondaisBySection = DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->whereIn('section_id', $sections->pluck('id')->all())
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_id');
        $customMondaiIds = [];

        foreach ($sections as $section) {
            $sectionCode = trim((string)($section->section_code ?? ''));
            $mondais = $mondaisBySection->get($section->id, collect());

            if ('' === $sectionCode || $mondais->isEmpty()) {
                continue;
            }

            $unassignedQuestionIds = DB::table('table_center_exam_question')
                ->where('exam_id', $examId)
                ->where('section_code', $sectionCode)
                ->whereNull('mondai_id')
                ->whereNotIn('type', self::DISPLAY_ONLY_TYPES)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->pluck('id')
                ->all();

            if (empty($unassignedQuestionIds)) {
                continue;
            }

            $assignedCounts = DB::table('table_center_exam_question')
                ->select('mondai_id', DB::raw('COUNT(*) as total'))
                ->where('exam_id', $examId)
                ->where('section_code', $sectionCode)
                ->whereNotNull('mondai_id')
                ->whereNotIn('type', self::DISPLAY_ONLY_TYPES)
                ->groupBy('mondai_id')
                ->pluck('total', 'mondai_id');

            foreach ($mondais as $mondai) {
                if (empty($unassignedQuestionIds)) {
                    break;
                }

                $expectedCount = max(0, (int)($mondai->question_count ?? 0));
                $currentCount = (int)($assignedCounts[(int)$mondai->id] ?? 0);
                $availableCount = max(0, $expectedCount - $currentCount);

                if ($availableCount <= 0) {
                    continue;
                }

                $questionIds = array_splice($unassignedQuestionIds, 0, $availableCount);
                DB::table('table_center_exam_question')
                    ->whereIn('id', $questionIds)
                    ->update(['mondai_id' => $mondai->id]);

                if (($mondai->scoring_mode ?? 'uniform') === 'custom') {
                    $customMondaiIds[] = (int)$mondai->id;
                }
            }
        }

        foreach (array_values(array_unique($customMondaiIds)) as $mondaiId) {
            $this->rebalanceCustomMondaiQuestionPoints($examId, $mondaiId);
        }

        ExamRepository::forgetExamCache($examId);
    }

    private function applyLockedPointsToQuestions(Collection $questions, int $totalUnits): int
    {
        $remainingUnits = max(0, $totalUnits);
        $appliedUnits = 0;

        $questions->values()->each(function ($question) use (&$remainingUnits, &$appliedUnits): void {
            $requestedUnits = max(0, (int)round((float)($question->points ?? 0) * 10000));
            $pointsUnits = min($remainingUnits, $requestedUnits);

            DB::table('table_center_exam_question')
                ->where('id', $question->id)
                ->update(['points' => $pointsUnits / 10000]);

            $remainingUnits -= $pointsUnits;
            $appliedUnits += $pointsUnits;
        });

        return $appliedUnits;
    }

    private function releaseSectionCapacity(array &$sectionAllocation, ?string $sectionCode): void
    {
        if (!$sectionCode || empty($sectionAllocation['sections'])) {
            return;
        }

        foreach ($sectionAllocation['sections'] as $index => $section) {
            if (($section['section_code'] ?? null) !== $sectionCode) {
                continue;
            }

            $sectionAllocation['sections'][$index]['current_count'] = max(0, (int)($section['current_count'] ?? 0) - 1);
            break;
        }
    }

    /**
     * @param object|null $question
     *
     * @return string|null
     */
    private function extractQuestionSectionCode(?object $question): ?string
    {
        if (!$question || !$this->schemaAndSectionService->hasQuestionSectionColumn()) {
            return null;
        }

        return isset($question->section_code) ? (string)$question->section_code : null;
    }

    /**
     * Count configured random questions for one section.
     *
     * @param array $section
     *
     * @return int
     */
    private function countRandomConfiguredQuestionsForSection(array $section): int
    {
        $selectionRules = $section['selection_rules'] ?? null;

        if (!is_array($selectionRules)) {
            $selectionRules = json_decode((string)($section['selection_rules_json'] ?? '{}'), true) ?: [];
        }

        $sources = collect($selectionRules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source))
            ->values();

        if ($sources->isEmpty()) {
            return 0;
        }

        return (int)$sources->sum(function (array $source) {
            $requestedTotal = max(0, (int)($source['requested_total'] ?? ($source['count'] ?? 0)));

            if ($requestedTotal > 0) {
                return $requestedTotal;
            }

            $difficultyQuota = $source['difficulty_quota'] ?? [];

            if (is_array($difficultyQuota)) {
                return array_sum(array_map('intval', $difficultyQuota));
            }

            return 0;
        });
    }

    /**
     * @param int $examId
     * @param array $overrideConfig
     *
     * @return array
     */
    private function resolveQuestionStructureAuditSections(int $examId, array $overrideConfig = []): array
    {
        if (array_key_exists('sections', $overrideConfig)) {
            $source = collect($overrideConfig['sections'] ?? []);
        } else {
            $source = $this->schemaAndSectionService->getSections($examId);
        }

        return $source
            ->map(function ($section) {
                $sectionCode = trim((string)data_get($section, 'section_code'));

                if ('' === $sectionCode) {
                    return null;
                }

                $questionTypes = data_get($section, 'question_types');

                if (!is_array($questionTypes)) {
                    $questionTypes = json_decode((string)data_get($section, 'question_types_json', '[]'), true) ?: [];
                }

                return [
                    'section_code' => $sectionCode,
                    'section_name' => trim((string)data_get($section, 'section_name', $sectionCode)),
                    'question_bucket' => in_array(data_get($section, 'question_bucket', 'objective'), self::QUESTION_BUCKETS, true)
                        ? (string)data_get($section, 'question_bucket', 'objective')
                        : 'objective',
                    'question_count' => max(0, (int)data_get($section, 'question_count', 0)),
                    'selection_rules' => is_array(data_get($section, 'selection_rules')) ? data_get($section, 'selection_rules') : null,
                    'selection_rules_json' => data_get($section, 'selection_rules_json'),
                    'question_types' => collect($questionTypes)
                        ->map(fn ($type) => strtoupper(trim((string)$type)))
                        ->filter()
                        ->values()
                        ->all(),
                    'current_count' => 0,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param array $sections
     * @param string $questionType
     *
     * @return int|null
     */
    private function findQuestionStructureAuditSectionIndex(array $sections, string $questionType): ?int
    {
        foreach ([true, false] as $enforceType) {
            foreach ([true, false] as $requireCapacity) {
                foreach ($sections as $index => $section) {
                    if ($this->schemaAndSectionService->questionBucketForType($questionType) !== ($section['question_bucket'] ?? 'objective')) {
                        continue;
                    }

                    if ($requireCapacity && !$this->sectionHasCapacity($section)) {
                        continue;
                    }

                    if ($enforceType && !$this->sectionAcceptsQuestionType($section, $questionType)) {
                        continue;
                    }

                    return $index;
                }
            }
        }

        return null;
    }

    /**
     * @param int $examId
     *
     * @return array
     */
    private function getExamSectionCodes(int $examId): array
    {
        return $this->schemaAndSectionService->getSections($examId)
            ->pluck('section_code')
            ->map(fn ($code) => trim((string)$code))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param int $examId
     * @param string|null $sectionCode
     * @param int|null $parentId
     * @param int|null $ignoreQuestionId
     *
     * @return string|null
     */
    private function resolveQuestionPlacementSectionCode(
        int $examId,
        ?string $sectionCode,
        ?int $parentId = null,
        ?int $ignoreQuestionId = null
    ): ?string {
        $sectionCode = trim((string)($sectionCode ?? ''));

        if ('' !== $sectionCode) {
            return $sectionCode;
        }

        if (!$parentId) {
            return null;
        }

        $parentQuestion = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->where('id', $parentId)
            ->when($ignoreQuestionId, fn ($query) => $query->where('id', '!=', $ignoreQuestionId))
            ->first();

        if (!$parentQuestion || !isset($parentQuestion->section_code)) {
            return null;
        }

        $parentSectionCode = trim((string)$parentQuestion->section_code);

        return '' !== $parentSectionCode ? $parentSectionCode : null;
    }

    /**
     * @param array $sections
     * @param string $questionType
     * @param bool $enforceType
     * @param bool $requireCapacity
     *
     * @return array
     */
    private function findSectionCandidates(array $sections, string $questionType, bool $enforceType, bool $requireCapacity): array
    {
        $indexes = [];

        foreach ($sections as $index => $section) {
            if ($requireCapacity && !$this->sectionHasCapacity($section)) {
                continue;
            }

            if ($this->schemaAndSectionService->questionBucketForType($questionType) !== ($section['question_bucket'] ?? 'objective')) {
                continue;
            }

            if ($enforceType && !$this->sectionAcceptsQuestionType($section, $questionType)) {
                continue;
            }

            $indexes[] = $index;
        }

        return $indexes;
    }

    /**
     * @param array $section
     * @param string $questionType
     *
     * @return bool
     */
    private function sectionAcceptsQuestionType(array $section, string $questionType): bool
    {
        if ($this->schemaAndSectionService->questionBucketForType($questionType) !== ($section['question_bucket'] ?? 'objective')) {
            return false;
        }

        $allowedTypes = $section['question_types'] ?? [];

        if (empty($allowedTypes)) {
            return true;
        }

        $aliases = $this->questionTypeAliases($questionType);

        foreach ($allowedTypes as $allowedType) {
            if (in_array(strtoupper((string)$allowedType), $aliases, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array $section
     *
     * @return bool
     */
    private function sectionHasCapacity(array $section): bool
    {
        $targetCount = (int)($section['question_count'] ?? 0);

        if ($targetCount <= 0) {
            return true;
        }

        return (int)($section['current_count'] ?? 0) < $targetCount;
    }

    /**
     * @param string $questionType
     *
     * @return array
     */
    private function questionTypeAliases(string $questionType): array
    {
        $type = $this->schemaAndSectionService->normalizeQuestionTypeKey($questionType);

        return match ($type) {
            'SINGLE' => ['SINGLE', 'CHON_MOT', 'DUNG_SAI', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
            'TRAC_NGHIEM' => ['TRAC_NGHIEM', 'SINGLE', 'CHON_MOT', 'DUNG_SAI', 'TN1', '1_LUA_CHON'],
            'CHON_MOT' => ['CHON_MOT', 'SINGLE', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
            'DUNG_SAI' => ['DUNG_SAI', 'SINGLE', 'CHON_MOT', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
            'CHON_HINH_ANH' => ['CHON_HINH_ANH', 'CHON_MOT', 'SINGLE', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
            'MULTIPLE' => ['MULTIPLE', 'CHON_NHIEU', 'TN2', 'NHIEU_LUA_CHON'],
            'CHON_NHIEU' => ['CHON_NHIEU', 'MULTIPLE', 'TN2', 'NHIEU_LUA_CHON'],
            'MATCHING' => ['MATCHING', 'NOI'],
            'NOI' => ['NOI', 'MATCHING'],
            'SHORT_ANSWER' => ['SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU'],
            'TU_LUAN_NGAN' => ['TU_LUAN_NGAN', 'SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU'],
            'TL_NGAN' => ['TL_NGAN', 'SHORT_ANSWER', 'DICH_CAU', 'VIET_LAI_CAU'],
            'DICH_CAU' => ['DICH_CAU', 'TL_NGAN', 'SHORT_ANSWER', 'VIET_LAI_CAU'],
            'VIET_LAI_CAU' => ['VIET_LAI_CAU', 'TL_NGAN', 'SHORT_ANSWER', 'DICH_CAU'],
            'LONG_ANSWER' => ['LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
            'TU_LUAN' => ['TU_LUAN', 'LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
            'TU_LUAN_DAI' => ['TU_LUAN_DAI', 'LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
            'TL_DAI' => ['TL_DAI', 'LONG_ANSWER', 'DICH_DOAN', 'ESSAY'],
            'DICH_DOAN' => ['DICH_DOAN', 'TL_DAI', 'LONG_ANSWER', 'ESSAY'],
            default => [$type],
        };
    }

    /**
     * @param string $questionType
     *
     * @return string
     */
    private function questionTypeDisplayName(string $questionType): string
    {
        $type = $this->schemaAndSectionService->normalizeQuestionTypeKey($questionType);

        return match ($type) {
            'SINGLE', 'CHON_MOT' => '1 đáp án đúng',
            'TRAC_NGHIEM' => '1 đáp án đúng',
            'DUNG_SAI' => 'Đúng / Sai',
            'MULTIPLE', 'CHON_NHIEU' => 'Nhiều đáp án đúng',
            'MATCHING', 'NOI' => 'Câu hỏi nối',
            'DIEN_KHYET' => 'Điền chỗ trống',
            'KEO_THA' => 'Kéo thả',
            'KEO_THA_CHU' => 'Sắp xếp câu / từ',
            'CHON_TU_DROP' => 'Chọn từ dropdown',
            'VUNG_NONG' => 'Hotspot',
            'CHON_HINH_ANH' => 'Chọn hình ảnh',
            'AUDIO_CHON_TRANH' => 'Nghe audio chọn tranh',
            'AUDIO_TRAC_NGHIEM' => 'Nghe audio + câu hỏi con',
            'DOC_DOAN_TRAC_NGHIEM' => 'Đọc đoạn văn + trắc nghiệm',
            'SHORT_ANSWER', 'TL_NGAN' => 'Tự luận ngắn',
            'TU_LUAN_NGAN' => 'Tự luận ngắn',
            'DICH_CAU' => 'Dịch câu',
            'VIET_LAI_CAU' => 'Viết lại câu',
            'LONG_ANSWER', 'TL_DAI' => 'Tự luận dài',
            'TU_LUAN', 'TU_LUAN_DAI' => 'Tự luận dài',
            'DICH_DOAN' => 'Dịch đoạn',
            'TAI_FILE' => 'Tải file',
            'GHI_AM' => 'Ghi âm',
            'VIDEO' => 'Video',
            'ESSAY' => 'Tự luận',
            default => $type,
        };
    }

    /**
     * @param string $bucket
     *
     * @return string
     */
    private function questionBucketDisplayName(string $bucket): string
    {
        return 'manual' === $bucket ? 'tự luận / chấm tay' : 'trắc nghiệm / tự động';
    }

    /**
     * @param array $types
     *
     * @return string
     */
    private function formatAllowedQuestionTypes(array $types): string
    {
        $labels = collect($types)
            ->map(fn ($type) => $this->questionTypeDisplayName((string)$type))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return empty($labels) ? 'chưa cấu hình cụ thể' : implode(', ', $labels);
    }

    /**
     * Update changed question sections and points in batches.
     *
     * @param array $updates
     *
     * @return void
     */
    private function updateQuestionSectionsAndPoints(array $updates): void
    {
        if (empty($updates)) {
            return;
        }

        foreach (array_chunk($updates, 500) as $chunk) {
            $sectionCases = [];
            $pointsCases = [];
            $sectionBindings = [];
            $pointsBindings = [];
            $ids = [];

            foreach ($chunk as $update) {
                $id = (int)$update['id'];
                $ids[] = $id;

                $sectionCases[] = 'WHEN ? THEN ?';
                $sectionBindings[] = $id;
                $sectionBindings[] = $update['section_code'];

                $pointsCases[] = 'WHEN ? THEN ?';
                $pointsBindings[] = $id;
                $pointsBindings[] = $update['points'];
            }

            $idPlaceholders = implode(', ', array_fill(0, count($ids), '?'));
            $sql = 'UPDATE `table_center_exam_question` SET '
                . 'section_code = CASE id ' . implode(' ', $sectionCases) . ' ELSE section_code END, '
                . 'points = CASE id ' . implode(' ', $pointsCases) . ' ELSE points END '
                . 'WHERE id IN (' . $idPlaceholders . ')';

            DB::update($sql, array_merge($sectionBindings, $pointsBindings, $ids));
        }
    }

    /**
     * Update uniform Mondai question points in one statement.
     *
     * @param int $examId
     * @param Collection $mondais
     * @param array $excludedQuestionIds
     *
     * @return void
     */
    private function updateUniformMondaiQuestionPoints(int $examId, Collection $mondais, array $excludedQuestionIds): void
    {
        $pointsByMondaiId = $mondais
            ->filter(function ($mondai) {
                $scoringMode = strtolower(trim((string)($mondai->scoring_mode ?? 'uniform')));

                return '' === $scoringMode || 'uniform' === $scoringMode;
            })
            ->mapWithKeys(fn ($mondai) => [(int)$mondai->id => (float)$mondai->points_per_question])
            ->all();

        if (empty($pointsByMondaiId)) {
            return;
        }

        $caseSql = $this->buildMondaiPointsCaseSql($pointsByMondaiId);

        $query = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->whereIn('mondai_id', array_keys($pointsByMondaiId))
            ->whereNotIn('type', self::DISPLAY_ONLY_TYPES);

        if (!empty($excludedQuestionIds)) {
            $query->whereNotIn('id', $excludedQuestionIds);
        }

        $query
            ->whereRaw('(points IS NULL OR points <> ' . $caseSql . ')')
            ->update(['points' => DB::raw($caseSql)]);
    }

    /**
     * Update question points when the value is different.
     *
     * @param Builder $query
     * @param mixed $points
     *
     * @return void
     */
    private function updateQuestionPointsIfChanged(Builder $query, mixed $points): void
    {
        $this->wherePointsDifferent($query, $points)
            ->update(['points' => $points]);
    }

    /**
     * Update question points by grading type when the value is different.
     *
     * @param Builder $query
     * @param float $manualPoints
     * @param float $objectivePoints
     *
     * @return void
     */
    private function updateQuestionPointsByTypeIfChanged(Builder $query, float $manualPoints, float $objectivePoints): void
    {
        $manualPointsSql = $this->toSqlNumber($manualPoints);
        $objectivePointsSql = $this->toSqlNumber($objectivePoints);
        $manualTypesSql = "'" . implode("','", self::MANUAL_GRADING_TYPES) . "'";
        $caseSql = "CASE WHEN type IN ({$manualTypesSql}) THEN {$manualPointsSql} ELSE {$objectivePointsSql} END";

        $query
            ->whereRaw('(points IS NULL OR points <> ' . $caseSql . ')')
            ->update(['points' => DB::raw($caseSql)]);
    }

    /**
     * Add a points difference condition.
     *
     * @param Builder $query
     * @param mixed $points
     *
     * @return Builder
     */
    private function wherePointsDifferent(Builder $query, mixed $points): Builder
    {
        return $query->where(function (Builder $query) use ($points): void {
            $query->whereNull('points')
                ->orWhere('points', '<>', $points);
        });
    }

    /**
     * Check whether section or points changed.
     *
     * @param object $question
     * @param string|null $sectionCode
     * @param float|int $points
     *
     * @return bool
     */
    private function questionSectionOrPointsChanged(object $question, ?string $sectionCode, float|int $points): bool
    {
        return ($question->section_code ?? null) !== $sectionCode
            || $this->pointsChanged($question->points ?? null, $points);
    }

    /**
     * Check whether points changed.
     *
     * @param mixed $currentPoints
     * @param float|int $newPoints
     *
     * @return bool
     */
    private function pointsChanged(mixed $currentPoints, float|int $newPoints): bool
    {
        if (null === $currentPoints) {
            return true;
        }

        return abs((float)$currentPoints - (float)$newPoints) > 0.0001;
    }

    /**
     * Build Mondai points CASE SQL.
     *
     * @param array $pointsByMondaiId
     *
     * @return string
     */
    private function buildMondaiPointsCaseSql(array $pointsByMondaiId): string
    {
        $cases = [];

        foreach ($pointsByMondaiId as $mondaiId => $points) {
            $cases[] = 'WHEN ' . (int)$mondaiId . ' THEN ' . $this->toSqlNumber((float)$points);
        }

        return 'CASE mondai_id ' . implode(' ', $cases) . ' ELSE points END';
    }

    /**
     * Convert number to SQL-safe string.
     *
     * @param float|int $number
     *
     * @return string
     */
    private function toSqlNumber(float|int $number): string
    {
        return rtrim(rtrim(sprintf('%.10F', $number), '0'), '.') ?: '0';
    }

    /**
     * Resolve JFT scoring standards for an exam payload.
     *
     * @param array $data
     *
     * @return array
     */
    private function resolveJftStandards(array $data): array
    {
        if (
            ($data['exam_mode'] ?? null) !== 'language_exam'
            || ($data['language_code'] ?? null) !== 'ja'
            || ($data['framework_code'] ?? null) !== KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE
        ) {
            return [];
        }

        return $this->outcomeService->jftStandards();
    }

    /**
     * Build sections from legacy exam fields when sections payload is missing.
     *
     * @param array $data
     *
     * @return array
     */
    private function buildFallbackSections(array $data): array
    {
        $examType = (string)($data['exam_type'] ?? 'multiple_choice');
        $objectiveCount = max(0, (int)($data['mc_count'] ?? 0));
        $manualCount = max(0, (int)($data['essay_count'] ?? 0));

        if ($objectiveCount <= 0 && $manualCount <= 0) {
            if ('essay' === $examType) {
                $manualCount = 1;
            } else {
                $objectiveCount = max(1, (int)($data['question_count'] ?? 1));
            }
        }

        if (($data['exam_mode'] ?? 'standard_exam') === 'basic_quiz') {
            $objectiveCount = max(1, $objectiveCount + $manualCount);
            $manualCount = 0;
        }

        $totalScore = max(1, (float)($data['total_score'] ?? 10));
        $objectiveScore = max(0, (float)($data['multiple_choice_score'] ?? 0));
        $manualScore = max(0, (float)($data['essay_score'] ?? 0));

        if ($objectiveCount > 0 && $manualCount > 0 && $objectiveScore <= 0 && $manualScore <= 0) {
            $objectiveScore = round($totalScore / 2, 2);
            $manualScore = round($totalScore - $objectiveScore, 2);
        } elseif ($objectiveCount > 0 && $objectiveScore <= 0) {
            $objectiveScore = $manualScore > 0 ? max(1, $totalScore - $manualScore) : $totalScore;
        } elseif ($manualCount > 0 && $manualScore <= 0) {
            $manualScore = $objectiveScore > 0 ? max(1, $totalScore - $objectiveScore) : $totalScore;
        }

        $durationMinutes = max(0, (int)($data['duration_minutes'] ?? 0));
        $durationParts = $this->splitFallbackSectionDuration($durationMinutes, $objectiveCount, $manualCount);
        $sections = [];

        if ($objectiveCount > 0) {
            $sections[] = [
                'section_code' => 'objective_core',
                'section_name' => 'Phần trắc nghiệm',
                'skill_code' => 'general',
                'question_bucket' => 'objective',
                'question_count' => $objectiveCount,
                'pass_question_count' => 0,
                'section_score' => round($objectiveScore, 2),
                'duration_minutes' => $durationParts['objective'],
                'language_code' => null,
                'question_types' => ['CHON_MOT'],
                'selection_rules' => null,
                'instructions' => null,
            ];
        }

        if ($manualCount > 0) {
            $sections[] = [
                'section_code' => 'manual_core',
                'section_name' => 'Phần tự luận',
                'skill_code' => 'writing',
                'question_bucket' => 'manual',
                'question_count' => $manualCount,
                'pass_question_count' => 0,
                'section_score' => round($manualScore, 2),
                'duration_minutes' => $durationParts['manual'],
                'language_code' => null,
                'question_types' => ['TL_NGAN'],
                'selection_rules' => null,
                'instructions' => null,
            ];
        }

        return $sections;
    }

    /**
     * Split legacy duration across fallback sections.
     *
     * @param int $durationMinutes
     * @param int $objectiveCount
     * @param int $manualCount
     *
     * @return array
     */
    private function splitFallbackSectionDuration(int $durationMinutes, int $objectiveCount, int $manualCount): array
    {
        if ($durationMinutes <= 0) {
            return ['objective' => null, 'manual' => null];
        }

        if ($objectiveCount > 0 && $manualCount > 0) {
            $totalCount = max(1, $objectiveCount + $manualCount);
            $objectiveDuration = max(1, (int)round($durationMinutes * $objectiveCount / $totalCount));

            return [
                'objective' => $objectiveDuration,
                'manual' => max(1, $durationMinutes - $objectiveDuration),
            ];
        }

        return [
            'objective' => $objectiveCount > 0 ? $durationMinutes : null,
            'manual' => $manualCount > 0 ? $durationMinutes : null,
        ];
    }

    /**
     * Normalize audience mode based on exam kind rules.
     *
     * @param string $examKind
     * @param string $audienceMode
     *
     * @return string
     */
    private function normalizeAudienceModeByExamKind(string $examKind, string $audienceMode): string
    {
        if (self::MOCK_TEST_EXAM_KIND !== $examKind) {
            return CenterExam::DEFAULT_AUDIENCE_MODE;
        }

        return CenterExam::GUEST_AUDIENCE_MODE === $audienceMode
            ? CenterExam::GUEST_AUDIENCE_MODE
            : CenterExam::DEFAULT_AUDIENCE_MODE;
    }

    /**
     * Normalize mondais array inside a section.
     *
     * @param mixed $mondais
     * @param int $sectionIndex
     *
     * @return array
     */
    private function normalizeMondais(mixed $mondais, int $sectionIndex): array
    {
        if (!is_array($mondais)) {
            return [];
        }

        return collect($mondais)
            ->values()
            ->map(function ($mondai, $index) {
                if (!is_array($mondai)) {
                    return null;
                }

                $name = trim((string)($mondai['mondai_name'] ?? ''));

                if ('' === $name) {
                    return null;
                }

                $code = trim((string)($mondai['mondai_code'] ?? ''));
                $scoringMode = trim((string)($mondai['scoring_mode'] ?? 'uniform'));

                if (!in_array($scoringMode, ['uniform', 'custom'], true)) {
                    $scoringMode = 'uniform';
                }

                $pointsPerQuestion = (float)($mondai['points_per_question'] ?? 1.00);
                $totalScore = (float)($mondai['total_score'] ?? 0.00);
                $questionCount = max(0, (int)($mondai['question_count'] ?? 0));
                $instructions = trim((string)($mondai['instructions'] ?? ''));
                $questionPoints = $mondai['question_points'] ?? null;

                if (null !== $questionPoints && 'custom' === $scoringMode) {
                    if (!is_array($questionPoints) || count($questionPoints) !== $questionCount || $questionCount > 300) {
                        throw ValidationException::withMessages(['sections_json' => 'Số điểm từng câu phải khớp số câu của Mondai.']);
                    }

                    foreach ($questionPoints as $point) {
                        if (!is_numeric($point) || !is_finite((float)$point) || (float)$point < 0 || (float)$point > 250) {
                            throw ValidationException::withMessages(['sections_json' => 'Điểm từng câu phải từ 0 đến 250.']);
                        }
                    }

                    $questionPoints = array_map(static fn ($point): float => round((float)$point, 2), array_values($questionPoints));
                    $totalScore = round(array_sum($questionPoints), 2);
                }

                return [
                    'id' => max(0, (int)($mondai['id'] ?? 0)),
                    'mondai_code' => '' !== $code ? Str::slug($code, '_') : Str::slug($name, '_'),
                    'mondai_name' => $name,
                    'scoring_mode' => $scoringMode,
                    'question_points' => 'custom' === $scoringMode ? $questionPoints : null,
                    'points_per_question' => $pointsPerQuestion,
                    'total_score' => $totalScore,
                    'question_count' => $questionCount,
                    'instructions' => '' !== $instructions ? $instructions : null,
                    'sort_order' => $index + 1,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Normalize random selection rules for an exam section.
     *
     * @param mixed $rawRules
     *
     * @return array
     */
    private function normalizeSectionSelectionRules(mixed $rawRules): array
    {
        return $this->sectionRulesService->normalizeSectionSelectionRules($rawRules);
    }
}

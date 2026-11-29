<?php

namespace App\Services\Center;

use App\Repository\Center\ExamRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CenterExamQuestionAuthoringService
{
    public function __construct(
        private readonly CenterExamSchemaAndSectionService $schemaAndSectionService,
        private readonly CenterExamStructureAndScoringService $structureAndScoringService,
        private readonly ExamRepository $examRepository,
        private readonly JftExamService $jftExamService
    ) {
    }

    /**
     * Get exam questions.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getQuestions(int $examId): Collection
    {
        $query = DB::table('table_center_exam_question AS q')
            ->where('q.exam_id', $examId);

        $hasSection = $this->schemaAndSectionService->hasQuestionSectionColumn() && $this->schemaAndSectionService->hasTableWithCache('table_center_exam_section');
        $hasMondai = $this->schemaAndSectionService->hasTableWithCache('table_center_exam_mondai');

        if ($hasSection && $hasMondai) {
            $query->leftJoin('table_center_exam_section AS s', function ($join) {
                $join->on('s.exam_id', '=', 'q.exam_id')
                    ->on('s.section_code', '=', 'q.section_code');
            })
                ->leftJoin('table_center_exam_mondai AS m', 'm.id', '=', 'q.mondai_id')
                ->select(
                    'q.*',
                    's.section_name',
                    's.skill_code AS section_skill_code',
                    's.question_bucket AS section_bucket',
                    'm.mondai_name',
                    'm.instructions AS mondai_instructions'
                );
        } elseif ($hasSection) {
            $query->leftJoin('table_center_exam_section AS s', function ($join) {
                $join->on('s.exam_id', '=', 'q.exam_id')
                    ->on('s.section_code', '=', 'q.section_code');
            })->select(
                'q.*',
                's.section_name',
                's.skill_code AS section_skill_code',
                's.question_bucket AS section_bucket'
            );
        } elseif ($hasMondai) {
            $query->leftJoin('table_center_exam_mondai AS m', 'm.id', '=', 'q.mondai_id')
                ->select(
                    'q.*',
                    'm.mondai_name',
                    'm.instructions AS mondai_instructions'
                );
        } else {
            $query->select('q.*');
        }

        $questions = $query
            ->orderBy('q.sort_order')
            ->get();

        $ids = $questions->pluck('id')->toArray();
        $answers = DB::table('table_center_exam_answer')
            ->whereIn('question_id', $ids)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('question_id');

        foreach ($questions as $q) {
            if (!$this->schemaAndSectionService->hasQuestionSectionColumn()) {
                $q->section_code = null;
                $q->section_name = null;
                $q->section_skill_code = null;
                $q->section_bucket = null;
            }

            if (!isset($q->mondai_name)) {
                $q->mondai_name = null;
            }

            if (!isset($q->mondai_instructions)) {
                $q->mondai_instructions = null;
            }

            if (!$this->schemaAndSectionService->hasQuestionParentColumn()) {
                $q->parent_id = null;
            }

            $q->answers = $answers->get($q->id) ?? collect();

            if ($q->answers->isEmpty() && is_string($q->content ?? null) && str_starts_with(trim($q->content), '{')) {
                $decodedContent = json_decode($q->content, true);

                if (
                    is_array($decodedContent)
                    && isset($decodedContent['question'], $decodedContent['options'])
                    && is_array($decodedContent['options'])
                ) {
                    $q->content = (string)$decodedContent['question'];
                    $correctIdx = isset($decodedContent['answer']) ? (int)$decodedContent['answer'] : -1;
                    $q->answers = collect(array_values($decodedContent['options']))
                        ->map(fn ($optText, $idx) => (object)[
                            'id' => $idx + 1,
                            'question_id' => $q->id,
                            'content' => (string)$optText,
                            'match_content' => null,
                            'is_correct' => ($idx === $correctIdx ? 1 : 0),
                            'sort_order' => $idx + 1,
                        ]);
                }
            }

            if ('' === trim((string)($q->type ?? ''))) {
                $q->type = $q->answers->isNotEmpty()
                    ? ($q->answers->where('is_correct', 1)->count() > 1 ? 'multiple' : 'single')
                    : 'long_answer';
            }
        }

        if ($hasMondai && $this->schemaAndSectionService->hasQuestionParentColumn()) {
            $childrenByParent = $questions
                ->filter(fn ($question) => !empty($question->parent_id))
                ->groupBy('parent_id');

            foreach ($questions as $question) {
                if ('group_header' !== strtolower((string)($question->type ?? '')) || !empty($question->mondai_id)) {
                    continue;
                }

                $children = $childrenByParent->get($question->id, collect());
                $mondaiIds = $children->pluck('mondai_id')->filter()->unique()->values();

                if (1 !== $mondaiIds->count()) {
                    continue;
                }

                $child = $children->first(fn ($item) => (int)($item->mondai_id ?? 0) === (int)$mondaiIds->first());
                $question->mondai_id = (int)$mondaiIds->first();
                $question->mondai_name = $child->mondai_name ?? null;
                $question->mondai_instructions = $child->mondai_instructions ?? null;
            }
        }

        return $questions;
    }

    /**
     * Add a question to an exam.
     *
     * @param int $examId
     * @param array $data
     *
     * @return int
     */
    public function addQuestion(int $examId, array $data): int
    {
        $maxOrder = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)->max('sort_order') ?? 0;
        $exam = DB::table('table_center_exam')->find($examId);
        $parentId = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;
        $preferredSectionCode = $data['section_code'] ?? null;
        $children = $this->schemaAndSectionService->normalizeChildrenPayload($data['children'] ?? []);
        $hasNestedChildren = $this->schemaAndSectionService->questionUsesNestedChildren((string)($data['type'] ?? 'single'), $children);

        if (!$preferredSectionCode && $parentId && $this->schemaAndSectionService->hasQuestionParentColumn()) {
            $parentQuestion = DB::table('table_center_exam_question')
                ->where('exam_id', $examId)
                ->where('id', $parentId)
                ->first();

            if ($parentQuestion) {
                $preferredSectionCode = $parentQuestion->section_code ?? null;
            }
        }

        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext($examId);

        if (
            null === $sectionAllocation && !$this->schemaAndSectionService->fitsLegacyQuestionLimit(
                $examId,
                $exam,
                (string)($data['type'] ?? 'single'),
                null,
                $hasNestedChildren ? count($children) : 1
            )
        ) {
            return 0;
        }

        $placementValidation = $this->structureAndScoringService->validateQuestionPlacementWithContext(
            $sectionAllocation,
            (string)($data['type'] ?? 'single'),
            $preferredSectionCode
        );

        if (!($placementValidation['ok'] ?? false)) {
            return 0;
        }

        $assignedSectionCode = $this->reserveValidatedSectionCapacity(
            $sectionAllocation,
            (string)($data['type'] ?? 'single'),
            $placementValidation['resolved_section_code'] ?? $preferredSectionCode
        );

        if (null !== $sectionAllocation && !$assignedSectionCode) {
            return 0;
        }

        if ($hasNestedChildren && !$this->structureAndScoringService->reserveNestedQuestionChildrenInSection($sectionAllocation, $assignedSectionCode, (string)($data['type'] ?? 'single'), $children)) {
            return 0;
        }

        $points = $this->schemaAndSectionService->resolveQuestionPoints($exam, $sectionAllocation, $assignedSectionCode, (string)($data['type'] ?? 'single'));
        $mondaiId = $data['mondai_id'] ?? null;

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_mondai') && !$mondaiId && $assignedSectionCode) {
            $section = DB::table('table_center_exam_section')
                ->where('exam_id', $examId)
                ->where('section_code', $assignedSectionCode)
                ->first();

            if ($section) {
                $firstMondai = DB::table('table_center_exam_mondai')
                    ->where('exam_id', $examId)
                    ->where('section_id', $section->id)
                    ->orderBy('sort_order')
                    ->first();

                if ($firstMondai) {
                    $mondaiId = $firstMondai->id;
                }
            }
        }

        if ($mondaiId) {
            $mondai = DB::table('table_center_exam_mondai')->find($mondaiId);

            if ($mondai) {
                if (isset($mondai->scoring_mode) && 'custom' === $mondai->scoring_mode) {
                    $points = isset($data['points']) ? (float)$data['points'] : (float)$mondai->points_per_question;
                } else {
                    $points = (float)$mondai->points_per_question;
                }
            }
        }

        $requiredMondaiUnits = $hasNestedChildren ? count($children) : ($this->schemaAndSectionService->isDisplayOnlyQuestionType((string)($data['type'] ?? '')) ? 0 : 1);

        if ($mondaiId && !$this->structureAndScoringService->mondaiHasRemainingCapacity($examId, (int)$mondaiId, $requiredMondaiUnits)) {
            return 0;
        }

        $childPoints = $this->schemaAndSectionService->resolveNestedChildPoints($exam, $sectionAllocation, $assignedSectionCode, $children, $points);

        $data = $this->schemaAndSectionService->resolveJftPrompt($exam, $assignedSectionCode, $data);

        $insertData = [
            'exam_id' => $examId,
            'mondai_id' => $mondaiId,
            'type' => $data['type'] ?? 'single',
            'content' => (string)($data['content'] ?? ''),
            'content_translations_json' => $data['content_translations_json'] ?? null,
            'explanation' => $data['explanation'] ?? null,
            'points' => $hasNestedChildren ? 0 : $points,
            'options_json' => $data['options_json'] ?? null,
            'sort_order' => $maxOrder + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $insertData = $this->schemaAndSectionService->withQuestionSectionCode($insertData, $assignedSectionCode);
        $insertData = $this->schemaAndSectionService->withQuestionParentId($insertData, $parentId);

        $qId = DB::table('table_center_exam_question')->insertGetId($insertData);

        if (!empty($data['answers'])) {
            $this->saveAnswers($qId, $data['answers']);
        }

        if ($hasNestedChildren) {
            $this->syncChildren($qId, $examId, $children, $childPoints, $assignedSectionCode);
        }

        if ($mondaiId && $hasNestedChildren) {
            $this->syncMondaiScoringModeForNestedChildren((int)$mondaiId, $children);
        }

        $this->structureAndScoringService->rebalanceExamQuestionSections($examId);
        $this->structureAndScoringService->recalculatePoints($examId);

        if ($mondaiId) {
            $this->structureAndScoringService->rebalanceCustomMondaiQuestionPoints($examId, (int)$mondaiId, $hasNestedChildren ? null : $qId);
        }

        return $qId;
    }

    /**
     * Add a question from request input.
     *
     * @param int $examId
     * @param Request $request
     *
     * @return array
     */
    public function addQuestionFromRequest(int $examId, Request $request): array
    {
        $loai = (string)$request->input('loai', 'CHON_MOT');
        $type = $this->mapRequestQuestionType($loai);
        $sectionCode = $request->filled('section_code') ? trim((string)$request->input('section_code')) : null;
        $parentId = $request->filled('parent_id') ? (int)$request->input('parent_id') : null;
        $sectionMessage = $this->structureAndScoringService->getQuestionSectionSelectionError($examId, $sectionCode, $parentId);

        if (null !== $sectionMessage) {
            return [
                'ok' => false,
                'question_id' => 0,
                'message' => $sectionMessage,
            ];
        }

        $placementMessage = $this->structureAndScoringService->getQuestionPlacementError($examId, $type, $sectionCode, $parentId);

        if (null !== $placementMessage) {
            return [
                'ok' => false,
                'question_id' => 0,
                'message' => $placementMessage,
            ];
        }

        $questionId = $this->addQuestion($examId, $this->buildQuestionPayloadFromRequest($request, $sectionCode, $parentId));

        if (!$questionId) {
            return [
                'ok' => false,
                'question_id' => 0,
                'message' => 'Không thể thêm câu hỏi vì section hoặc bucket tương ứng đã đủ số lượng, hoặc loại câu hỏi không còn phù hợp với cấu trúc đề hiện tại.',
            ];
        }

        return [
            'ok' => true,
            'question_id' => $questionId,
            'message' => null,
        ];
    }

    /**
     * Update a question from request input.
     *
     * @param int $questionId
     * @param Request $request
     *
     * @return array
     */
    public function updateQuestionFromRequest(int $questionId, Request $request): array
    {
        $question = DB::table('table_center_exam_question')->where('id', $questionId)->first();

        if (!$question) {
            return [
                'found' => false,
                'ok' => false,
                'message' => null,
            ];
        }

        $examId = (int)$question->exam_id;
        $loai = (string)$request->input('loai', 'CHON_MOT');
        $type = $this->mapRequestQuestionType($loai);
        $sectionCode = $request->filled('section_code') ? trim((string)$request->input('section_code')) : null;
        $parentId = $request->filled('parent_id') ? (int)$request->input('parent_id') : null;

        if (!$sectionCode && !$parentId) {
            $autoPlacement = $this->structureAndScoringService->validateQuestionPlacement($examId, $type, null, $questionId);

            if (($autoPlacement['ok'] ?? false) && !empty($autoPlacement['resolved_section_code'])) {
                $sectionCode = trim((string)$autoPlacement['resolved_section_code']);
            } elseif (($autoPlacement['ok'] ?? false) === false && !empty($autoPlacement['message'])) {
                return [
                    'found' => true,
                    'ok' => false,
                    'message' => (string)$autoPlacement['message'],
                ];
            }
        }

        $sectionMessage = $this->structureAndScoringService->getQuestionSectionSelectionError($examId, $sectionCode, $parentId);

        if (null !== $sectionMessage) {
            return [
                'found' => true,
                'ok' => false,
                'message' => $sectionMessage,
            ];
        }

        $placementMessage = $this->structureAndScoringService->getQuestionPlacementError($examId, $type, $sectionCode, $parentId, $questionId);

        if (null !== $placementMessage) {
            return [
                'found' => true,
                'ok' => false,
                'message' => $placementMessage,
            ];
        }

        $updated = $this->updateQuestion($questionId, $this->buildQuestionPayloadFromRequest($request, $sectionCode, $parentId, $question));

        if (!$updated) {
            return [
                'found' => true,
                'ok' => false,
                'message' => 'Không thể cập nhật câu hỏi vì cấu trúc đề hiện tại không còn cho phép loại câu hỏi hoặc số lượng này.',
            ];
        }

        return [
            'found' => true,
            'ok' => true,
            'message' => null,
        ];
    }

    /**
     * @param int $questionId
     * @param array $data
     *
     * @return bool
     */
    public function updateQuestion(int $questionId, array $data): bool
    {
        $question = DB::table('table_center_exam_question')->where('id', $questionId)->first();

        if (!$question) {
            return false;
        }

        $originalMondaiId = !empty($question->mondai_id) ? (int)$question->mondai_id : null;
        $exam = DB::table('table_center_exam')->find($question->exam_id);
        $children = $this->schemaAndSectionService->normalizeChildrenPayload($data['children'] ?? []);
        $hasNestedChildren = $this->schemaAndSectionService->questionUsesNestedChildren((string)($data['type'] ?? $question->type ?? 'single'), $children);
        $parentId = array_key_exists('parent_id', $data)
            ? (!empty($data['parent_id']) ? (int)$data['parent_id'] : null)
            : ($question->parent_id ?? null);
        $preferredSectionCode = $data['section_code'] ?? ($question->section_code ?? null);

        if (!$preferredSectionCode && $parentId && $this->schemaAndSectionService->hasQuestionParentColumn()) {
            $parentQuestion = DB::table('table_center_exam_question')
                ->where('exam_id', $question->exam_id)
                ->where('id', $parentId)
                ->where('id', '!=', $questionId)
                ->first();

            if ($parentQuestion) {
                $preferredSectionCode = $parentQuestion->section_code ?? null;
            }
        }

        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext((int)$question->exam_id, $questionId);

        if (
            null === $sectionAllocation && !$this->schemaAndSectionService->fitsLegacyQuestionLimit(
                (int)$question->exam_id,
                $exam,
                (string)($data['type'] ?? 'single'),
                $questionId,
                $hasNestedChildren ? count($children) : 1
            )
        ) {
            return false;
        }

        $placementValidation = $this->structureAndScoringService->validateQuestionPlacementWithContext(
            $sectionAllocation,
            (string)($data['type'] ?? 'single'),
            $preferredSectionCode
        );

        if (!($placementValidation['ok'] ?? false)) {
            return false;
        }

        $assignedSectionCode = $this->reserveValidatedSectionCapacity(
            $sectionAllocation,
            (string)($data['type'] ?? 'single'),
            $placementValidation['resolved_section_code'] ?? $preferredSectionCode
        );

        if (null !== $sectionAllocation && !$assignedSectionCode) {
            return false;
        }

        if ($hasNestedChildren && !$this->structureAndScoringService->reserveNestedQuestionChildrenInSection($sectionAllocation, $assignedSectionCode, (string)($data['type'] ?? $question->type ?? 'single'), $children)) {
            return false;
        }

        $points = $this->schemaAndSectionService->resolveQuestionPoints($exam, $sectionAllocation, $assignedSectionCode, (string)($data['type'] ?? 'single'));
        $mondaiId = array_key_exists('mondai_id', $data) ? $data['mondai_id'] : ($question->mondai_id ?? null);

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_mondai') && !$mondaiId && $assignedSectionCode) {
            $section = DB::table('table_center_exam_section')
                ->where('exam_id', (int)$question->exam_id)
                ->where('section_code', $assignedSectionCode)
                ->first();

            if ($section) {
                $firstMondai = DB::table('table_center_exam_mondai')
                    ->where('exam_id', (int)$question->exam_id)
                    ->where('section_id', $section->id)
                    ->orderBy('sort_order')
                    ->first();

                if ($firstMondai) {
                    $mondaiId = $firstMondai->id;
                }
            }
        }

        if ($mondaiId) {
            $mondai = DB::table('table_center_exam_mondai')->find($mondaiId);

            if ($mondai) {
                if (isset($mondai->scoring_mode) && 'custom' === $mondai->scoring_mode) {
                    $points = isset($data['points']) ? (float)$data['points'] : (float)$mondai->points_per_question;
                } else {
                    $points = (float)$mondai->points_per_question;
                }
            }
        }
        $childPoints = $this->schemaAndSectionService->resolveNestedChildPoints($exam, $sectionAllocation, $assignedSectionCode, $children, $points);

        $data['source_id'] = $questionId;
        $data = $this->schemaAndSectionService->resolveJftPrompt($exam, $assignedSectionCode, $data);

        $updateData = [
            'type' => $data['type'] ?? 'single',
            'mondai_id' => $mondaiId,
            'content' => (string)($data['content'] ?? ''),
            'content_translations_json' => $data['content_translations_json'] ?? null,
            'explanation' => $data['explanation'] ?? null,
            'points' => $hasNestedChildren ? 0 : $points,
            'options_json' => $data['options_json'] ?? null,
            'updated_at' => now(),
        ];
        $updateData = $this->schemaAndSectionService->withQuestionSectionCode($updateData, $assignedSectionCode);
        $updateData = $this->schemaAndSectionService->withQuestionParentId($updateData, $parentId ? (int)$parentId : null);

        DB::table('table_center_exam_question')->where('id', $questionId)->update($updateData);

        DB::table('table_center_exam_answer')->where('question_id', $questionId)->delete();

        if (!empty($data['answers'])) {
            $this->saveAnswers($questionId, $data['answers']);
        }

        if (array_key_exists('children', $data)) {
            $this->syncChildren($questionId, (int)$question->exam_id, $children, $childPoints, $assignedSectionCode);
        }

        if ($mondaiId && $hasNestedChildren) {
            $this->syncMondaiScoringModeForNestedChildren((int)$mondaiId, $children);
        }

        $this->structureAndScoringService->rebalanceExamQuestionSections((int)$question->exam_id);
        $this->structureAndScoringService->recalculatePoints((int)$question->exam_id);

        if ($originalMondaiId && $originalMondaiId !== (int)($mondaiId ?? 0)) {
            $this->structureAndScoringService->rebalanceCustomMondaiQuestionPoints((int)$question->exam_id, $originalMondaiId);
        }

        if ($mondaiId) {
            $this->structureAndScoringService->rebalanceCustomMondaiQuestionPoints((int)$question->exam_id, (int)$mondaiId, $hasNestedChildren ? null : $questionId);
        }

        return true;
    }

    public function saveAnswers(int $questionId, array $answers): void
    {
        foreach ($answers as $i => $a) {
            DB::table('table_center_exam_answer')->insert([
                'question_id' => $questionId,
                'content' => $a['content'],
                'match_content' => $a['match_content'] ?? null,
                'is_correct' => $a['is_correct'] ?? 0,
                'sort_order' => $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function syncChildren(int $parentId, int $examId, array $childrenData, float $fallbackPoints, ?string $sectionCode = null): void
    {
        if (!$this->schemaAndSectionService->hasQuestionParentColumn()) {
            return;
        }

        $existingChildrenIds = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->where('parent_id', $parentId)
            ->pluck('id');

        if ($existingChildrenIds->isNotEmpty()) {
            DB::table('table_center_exam_answer')->whereIn('question_id', $existingChildrenIds)->delete();
            DB::table('table_center_exam_question')
                ->where('exam_id', $examId)
                ->where('parent_id', $parentId)
                ->delete();
        }

        $parent = DB::table('table_center_exam_question')->find($parentId);
        $mondaiId = $parent ? $parent->mondai_id : null;

        foreach (array_values($childrenData) as $index => $child) {
            $points = $this->resolveNestedChildPointValue($child, $fallbackPoints);
            $insertData = [
                'exam_id' => $examId,
                'mondai_id' => $mondaiId,
                'type' => $child['type'] ?? 'single',
                'content' => (string)($child['content'] ?? ''),
                'explanation' => $child['explanation'] ?? null,
                'points' => $points,
                'options_json' => $this->buildNestedChildOptionsJson($child),
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $insertData = $this->schemaAndSectionService->withQuestionSectionCode($insertData, $sectionCode);
            $insertData = $this->schemaAndSectionService->withQuestionParentId($insertData, $parentId);

            $childId = DB::table('table_center_exam_question')->insertGetId($insertData);

            if (!empty($child['answers'])) {
                $this->saveAnswers($childId, $child['answers']);
            }
        }
    }

    /**
     * @param int $questionId
     *
     * @return bool
     */
    public function deleteQuestion(int $questionId): bool
    {
        $question = DB::table('table_center_exam_question')->where('id', $questionId)->first();

        if (!$question) {
            return false;
        }

        $questionIds = collect([$questionId]);

        if ($this->schemaAndSectionService->hasQuestionParentColumn()) {
            $childIds = DB::table('table_center_exam_question')
                ->where('parent_id', $questionId)
                ->pluck('id');

            $questionIds = $questionIds->merge($childIds)->unique()->values();
        }

        DB::table('table_center_exam_answer')->whereIn('question_id', $questionIds)->delete();

        $deleted = DB::table('table_center_exam_question')
            ->whereIn('id', $questionIds)
            ->delete() > 0;

        if ($deleted) {
            $this->structureAndScoringService->rebalanceExamQuestionSections((int)$question->exam_id);
            $this->structureAndScoringService->recalculatePoints((int)$question->exam_id);

            if (!empty($question->mondai_id)) {
                $this->structureAndScoringService->rebalanceCustomMondaiQuestionPoints((int)$question->exam_id, (int)$question->mondai_id);
            }
        }

        return $deleted;
    }

    /**
     * @param int $examId
     *
     * @return void
     */
    public function shuffleQuestions(int $examId): void
    {
        if ($this->schemaAndSectionService->hasQuestionParentColumn()) {
            if ($this->schemaAndSectionService->hasQuestionSectionColumn() && DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
                $sections = $this->schemaAndSectionService->getSections($examId);

                if ($sections->isNotEmpty()) {
                    $sortOrder = 1;

                    foreach ($sections as $section) {
                        $topLevelQuestions = DB::table('table_center_exam_question')
                            ->where('exam_id', $examId)
                            ->where('section_code', $section->section_code)
                            ->whereNull('parent_id')
                            ->orderBy('sort_order')
                            ->get()
                            ->shuffle();

                        $sortOrder = $this->applyShuffledQuestionBlocks($topLevelQuestions, $sortOrder);
                    }

                    $unassignedTopLevels = DB::table('table_center_exam_question')
                        ->where('exam_id', $examId)
                        ->whereNull('section_code')
                        ->whereNull('parent_id')
                        ->orderBy('sort_order')
                        ->get()
                        ->shuffle();

                    $this->applyShuffledQuestionBlocks($unassignedTopLevels, $sortOrder);
                    ExamRepository::forgetExamCache($examId);

                    return;
                }
            }

            $sortOrder = 1;
            $topLevelQuestions = DB::table('table_center_exam_question')
                ->where('exam_id', $examId)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->get()
                ->shuffle();

            $this->applyShuffledQuestionBlocks($topLevelQuestions, $sortOrder);
            ExamRepository::forgetExamCache($examId);

            return;
        }

        if ($this->schemaAndSectionService->hasQuestionSectionColumn() && DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            $sections = $this->schemaAndSectionService->getSections($examId);

            if ($sections->isNotEmpty()) {
                $sortOrder = 1;

                foreach ($sections as $section) {
                    $questions = DB::table('table_center_exam_question')
                        ->where('exam_id', $examId)
                        ->where('section_code', $section->section_code)
                        ->get()
                        ->shuffle();

                    foreach ($questions as $question) {
                        DB::table('table_center_exam_question')
                            ->where('id', $question->id)
                            ->update(['sort_order' => $sortOrder++]);
                    }
                }

                $unassigned = DB::table('table_center_exam_question')
                    ->where('exam_id', $examId)
                    ->whereNull('section_code')
                    ->get()
                    ->shuffle();

                foreach ($unassigned as $question) {
                    DB::table('table_center_exam_question')
                        ->where('id', $question->id)
                        ->update(['sort_order' => $sortOrder++]);
                }

                ExamRepository::forgetExamCache($examId);

                return;
            }
        }

        $questions = DB::table('table_center_exam_question')->where('exam_id', $examId)->get()->shuffle();

        foreach ($questions as $i => $q) {
            DB::table('table_center_exam_question')->where('id', $q->id)->update(['sort_order' => $i + 1]);
        }

        ExamRepository::forgetExamCache($examId);
    }

    /**
     * Get the Mondai list for an exam.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getExamMondais(int $examId): Collection
    {
        if (!$this->schemaAndSectionService->hasTableWithCache('table_center_exam_mondai')) {
            return collect();
        }

        return DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Map request question type to storage type.
     *
     * @param string $loai
     *
     * @return string
     */
    private function mapRequestQuestionType(string $loai): string
    {
        $typeMap = [
            'CHON_MOT' => 'single',
            'DUNG_SAI' => 'single',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_NGAN' => 'short_answer',
            'DICH_CAU' => 'short_answer',
            'VIET_LAI_CAU' => 'short_answer',
            'TL_DAI' => 'long_answer',
            'DICH_DOAN' => 'long_answer',
        ];

        return $typeMap[$loai] ?? $loai;
    }

    /**
     * Build a question payload from request input.
     *
     * @param Request $request
     * @param string|null $sectionCode
     * @param int|null $parentId
     *
     * @return array
     */
    private function buildQuestionPayloadFromRequest(Request $request, ?string $sectionCode, ?int $parentId, $existingQuestion = null): array
    {
        $loai = (string)$request->input('loai', 'CHON_MOT');

        return [
            'parent_id' => $parentId,
            'section_code' => $sectionCode,
            'mondai_id' => $request->filled('mondai_id') ? (int)$request->input('mondai_id') : null,
            'content' => (string)($request->input('content') ?? $request->input('noi_dung') ?? ''),
            'content_translations_json' => json_encode($this->jftExamService->requestTranslations($request, $existingQuestion->content_translations_json ?? null), JSON_UNESCAPED_UNICODE),
            'type' => $this->mapRequestQuestionType($loai),
            'explanation' => $request->input('explanation'),
            'points' => $request->input('points', 1),
            'options_json' => $this->prepareQuestionOptionsJson($request, $existingQuestion),
            'children' => $this->prepareQuestionChildrenFromRequest($request),
            'answers' => $this->prepareQuestionAnswersFromRequest($request, $loai),
        ];
    }

    /**
     * Build answers from request input.
     *
     * @param Request $request
     * @param string $loai
     *
     * @return array
     */
    private function prepareQuestionAnswersFromRequest(Request $request, string $loai): array
    {
        $answers = [];

        if ('NOI' === $loai) {
            foreach ($request->input('pairs', []) as $pair) {
                if (!empty($pair['left'])) {
                    $answers[] = [
                        'content' => $pair['left'],
                        'match_content' => $pair['right'] ?? '',
                        'is_correct' => 1,
                    ];
                }
            }

            return $answers;
        }

        if (!in_array($loai, ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH', 'HOTSPOT', 'VUNG_NONG'], true)) {
            return $answers;
        }

        foreach ($request->input('options', []) as $index => $option) {
            $text = trim((string)($option['text'] ?? ''));
            $image = trim((string)($option['image'] ?? ''));

            if ('' !== $text || ('CHON_HINH_ANH' === $loai && '' !== $image)) {
                $answers[] = [
                    'content' => '' !== $text ? $text : 'Ảnh ' . chr(65 + $index),
                    'is_correct' => !empty($option['is_correct']) ? 1 : 0,
                ];
            }
        }

        return $answers;
    }

    /**
     * Build nested children from request input.
     *
     * @param Request $request
     *
     * @return array
     */
    private function prepareQuestionChildrenFromRequest(Request $request): array
    {
        $children = [];
        $questionType = (string)$request->input('loai');

        if (!in_array($questionType, ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)) {
            return $children;
        }

        $childField = 'DOC_DOAN_TRAC_NGHIEM' === $questionType ? 'passage_children' : 'audio_children';

        if (!$request->has($childField)) {
            return $children;
        }

        $typeMap = [
            'CHON_MOT' => 'single',
            'CHON_NHIEU' => 'multiple',
        ];

        foreach ($request->input($childField, []) as $child) {
            $childAnswers = [];

            foreach (($child['options'] ?? []) as $option) {
                $childAnswers[] = [
                    'content' => $option['text'] ?? '',
                    'is_correct' => !empty($option['is_correct']) ? 1 : 0,
                ];
            }

            $childType = $child['loai'] ?? 'CHON_MOT';
            $children[] = [
                'content' => $child['noi_dung'] ?? '',
                'type' => $typeMap[$childType] ?? $childType,
                'explanation' => $child['giai_thich'] ?? null,
                'points' => $this->schemaAndSectionService->normalizeQuestionPointValue($child['points'] ?? null),
                'points_locked' => $this->schemaAndSectionService->normalizeBooleanValue($child['points_locked'] ?? false),
                'answers' => $childAnswers,
            ];
        }

        return $children;
    }

    /**
     * Build complex options json from request input.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function prepareQuestionOptionsJson(Request $request, $existingQuestion = null): ?string
    {
        $loai = $request->input('loai');
        $json = $request->input('complex_options_json');

        if ('VUNG_NONG' === $loai) {
            $data = $json ? json_decode($json, true) : [];

            if (!is_array($data)) {
                $data = [];
            }

            if ($request->hasFile('hotspot_image')) {
                $path = $request->file('hotspot_image')->store('quiz/hotspots', 'r2');
                $data['image'] = config('filesystems.disks.r2.url') . '/' . $path;
            }

            $data['coords_text'] = $request->input('hotspot_coords');

            return json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        if ('AUDIO_TRAC_NGHIEM' === $loai || 'AUDIO_CHON_TRANH' === $loai) {
            $data = $json ? json_decode($json, true) : [];

            if (!is_array($data)) {
                $data = [];
            }

            $decodedExisting = [];

            if ($existingQuestion && !empty($existingQuestion->options_json)) {
                $decodedExisting = json_decode($existingQuestion->options_json, true) ?: [];
            }

            $source = $request->input('audio_source', 'upload');
            $url = $request->input('audio_url');
            $image = trim((string)$request->input('audio_image_existing'));

            if ('upload' === $source) {
                if ($request->hasFile('audio_file')) {
                    $path = $request->file('audio_file')->store('quiz/audio', 'r2');
                    $url = config('filesystems.disks.r2.url') . '/' . $path;
                } else {
                    $url = $data['audio'] ?? $decodedExisting['audio'] ?? '';
                }
            } elseif ('library' === $source) {
                $lecture = DB::table('table_center_baigiang')
                    ->where('id', $request->input('audio_baigiang_id'))
                    ->first();

                $url = $lecture ? ($lecture->url ?? $lecture->file_path ?? $url) : $url;

                if (empty($url)) {
                    $url = $data['audio'] ?? $decodedExisting['audio'] ?? '';
                }
            } else {
                if (empty($url)) {
                    $url = $data['audio'] ?? $decodedExisting['audio'] ?? '';
                }
            }

            if ($request->hasFile('audio_image')) {
                $imagePath = $request->file('audio_image')->store('quiz/audio-images', 'r2');
                $image = config('filesystems.disks.r2.url') . '/' . $imagePath;
            } elseif (!$image && !empty($data['image'])) {
                $image = $data['image'];
            } elseif (!$image && !empty($decodedExisting['image'])) {
                $image = $decodedExisting['image'];
            }

            $data['audio'] = $url;
            $data['audio_source'] = $source;
            $data['baigiang_id'] = $request->input('audio_baigiang_id');

            if ($image) {
                $data['image'] = $image;
            } else {
                unset($data['image']);
            }

            if ('AUDIO_CHON_TRANH' === $loai) {
                $options = $this->normalizeSubmittedOptions($request->input('options', []), true);
                $uploadedImages = $request->file('option_images', []);

                foreach ($options as $index => $option) {
                    $existingImage = trim((string)($option['image'] ?? ''));

                    if (is_array($uploadedImages) && isset($uploadedImages[$index]) && $uploadedImages[$index]) {
                        $imagePath = $uploadedImages[$index]->store('quiz/audio-picture-options', 'r2');
                        $existingImage = config('filesystems.disks.r2.url') . '/' . $imagePath;
                    }

                    $options[$index]['image'] = $existingImage;
                }

                $data['options'] = array_values($options);
            }

            return json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        if ('CHON_HINH_ANH' === $loai) {
            $data = $json ? json_decode($json, true) : [];

            if (!is_array($data)) {
                $data = [];
            }

            $decodedExisting = [];

            if ($existingQuestion && !empty($existingQuestion->options_json)) {
                $decodedExisting = json_decode($existingQuestion->options_json, true) ?: [];
            }

            $options = $this->normalizeSubmittedOptions($request->input('options', []), true);
            $uploadedImages = $request->file('option_images', []);
            $existingOptions = !empty($decodedExisting) && array_is_list($decodedExisting)
                ? $decodedExisting
                : [];

            foreach ($options as $index => $option) {
                $existingImage = trim((string)($option['image'] ?? ''));

                if (!$existingImage && isset($existingOptions[$index]['image'])) {
                    $existingImage = $existingOptions[$index]['image'];
                }

                if (is_array($uploadedImages) && isset($uploadedImages[$index]) && $uploadedImages[$index]) {
                    $imagePath = $uploadedImages[$index]->store('quiz/picture-choice-options', 'r2');
                    $existingImage = config('filesystems.disks.r2.url') . '/' . $imagePath;
                }

                $options[$index]['image'] = $existingImage;
            }

            return json_encode(array_values($options), JSON_UNESCAPED_UNICODE);
        }

        if (in_array($loai, ['TAI_FILE', 'GHI_AM'], true)) {
            $decodedExisting = [];

            if ($existingQuestion && !empty($existingQuestion->options_json)) {
                $decodedExisting = json_decode($existingQuestion->options_json, true) ?: [];
            }

            $data['allowed_extensions'] = $request->input('allowed_extensions');
            $data['max_duration'] = $request->input('max_duration');

            if ('GHI_AM' === $loai) {
                $sampleSource = $request->input('sample_audio_source', 'upload');
                $sampleUrl = $request->input('sample_audio_url');

                if ('upload' === $sampleSource) {
                    if ($request->hasFile('sample_audio_file')) {
                        $path = $request->file('sample_audio_file')->store('quiz/sample-audio', 'r2');
                        $sampleUrl = config('filesystems.disks.r2.url') . '/' . $path;
                    } else {
                        $sampleUrl = $data['sample_audio'] ?? $decodedExisting['sample_audio'] ?? '';
                    }
                } elseif ('library' === $sampleSource) {
                    $lecture = DB::table('table_center_baigiang')
                        ->where('id', $request->input('sample_audio_baigiang_id'))
                        ->first();

                    $sampleUrl = $lecture ? ($lecture->url ?? $lecture->file_path ?? $sampleUrl) : $sampleUrl;

                    if (empty($sampleUrl)) {
                        $sampleUrl = $data['sample_audio'] ?? $decodedExisting['sample_audio'] ?? '';
                    }
                } else {
                    if (empty($sampleUrl)) {
                        $sampleUrl = $data['sample_audio'] ?? $decodedExisting['sample_audio'] ?? '';
                    }
                }

                $data['sample_audio_source'] = $sampleSource;
                $data['sample_baigiang_id'] = $request->input('sample_audio_baigiang_id');

                if (!empty($sampleUrl)) {
                    $data['sample_audio'] = $sampleUrl;
                }
            }

            return json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        return $json;
    }

    /**
     * @param array|null $sectionAllocation
     * @param string $questionType
     * @param string|null $resolvedSectionCode
     *
     * @return string|null
     */
    private function reserveValidatedSectionCapacity(?array &$sectionAllocation, string $questionType, ?string $resolvedSectionCode): ?string
    {
        if (null === $sectionAllocation) {
            return $resolvedSectionCode;
        }

        if (!$resolvedSectionCode) {
            return null;
        }

        return $this->structureAndScoringService->assignSectionCode($sectionAllocation, $questionType, $resolvedSectionCode, true);
    }

    /**
     * @param array $child
     *
     * @return string|null
     */
    private function buildNestedChildOptionsJson(array $child): ?string
    {
        $options = $this->schemaAndSectionService->decodeOptionsJson($child['options_json'] ?? null);

        if (!empty($options) && array_is_list($options)) {
            $options = ['options' => $options];
        }

        if (!is_array($options)) {
            $options = [];
        }

        $options['points_locked'] = $this->schemaAndSectionService->normalizeBooleanValue($child['points_locked'] ?? false);

        return json_encode($options, JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param int $mondaiId
     * @param array $children
     *
     * @return void
     */
    private function syncMondaiScoringModeForNestedChildren(int $mondaiId, array $children): void
    {
        if ($mondaiId <= 0 || !DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return;
        }

        $hasLockedChildPoints = collect($children)->contains(
            fn ($child) => is_array($child) && $this->schemaAndSectionService->isNestedChildPointLocked($child)
        );

        if (!$hasLockedChildPoints) {
            return;
        }

        DB::table('table_center_exam_mondai')
            ->where('id', $mondaiId)
            ->update([
                'scoring_mode' => 'custom',
                'updated_at' => now(),
            ]);
    }

    /**
     * @param array $child
     * @param float $fallbackPoints
     *
     * @return float
     */
    private function resolveNestedChildPointValue(array $child, float $fallbackPoints): float
    {
        $childPoints = $this->schemaAndSectionService->normalizeQuestionPointValue($child['points'] ?? null);

        return null !== $childPoints ? $childPoints : round(max(0, $fallbackPoints), 4);
    }

    /**
     * @param Collection $topLevelQuestions
     * @param int $sortOrder
     *
     * @return int
     */
    private function applyShuffledQuestionBlocks(Collection $topLevelQuestions, int $sortOrder): int
    {
        foreach ($topLevelQuestions as $question) {
            DB::table('table_center_exam_question')
                ->where('id', $question->id)
                ->update(['sort_order' => $sortOrder++]);

            $children = DB::table('table_center_exam_question')
                ->where('parent_id', $question->id)
                ->orderBy('sort_order')
                ->get();

            foreach ($children as $child) {
                DB::table('table_center_exam_question')
                    ->where('id', $child->id)
                    ->update(['sort_order' => $sortOrder++]);
            }
        }

        return $sortOrder;
    }

    /**
     * @param array $rawOptions
     * @param bool $allowImageOnly
     *
     * @return array
     */
    private function normalizeSubmittedOptions($rawOptions, bool $allowImageOnly = false): array
    {
        if (!is_array($rawOptions)) {
            return [];
        }

        return collect($rawOptions)->map(function ($option, $idx) use ($allowImageOnly) {
            if (!is_array($option)) {
                return null;
            }

            $text = trim((string)($option['text'] ?? ''));
            $image = trim((string)($option['image'] ?? ''));

            if ('' === $text && (!$allowImageOnly || '' === $image)) {
                return null;
            }

            $label = chr(65 + $idx);
            $normalized = [
                'label' => $label,
                'text' => '' === $text ? 'Ảnh ' . $label : $text,
                'is_correct' => !empty($option['is_correct']),
            ];

            if ($allowImageOnly) {
                $normalized['image'] = $image;
            }

            return $normalized;
        })->filter()->values()->all();
    }
}

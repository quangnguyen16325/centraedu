<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Repository\Center\ExamRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use stdClass;

class CenterExamBankImportAndRandomService
{
    public const MANUAL_GRADING_TYPES = KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES;
    public const MANUAL_BANK_TYPES = ['TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'TAI_FILE', 'GHI_AM', 'VIDEO', 'essay', 'short_answer', 'long_answer'];

    public function __construct(
        private readonly CenterExamSchemaAndSectionService $schemaAndSectionService,
        private readonly CenterExamStructureAndScoringService $structureAndScoringService,
        private readonly CenterExamQuestionAuthoringService $questionAuthoringService,
        private readonly CenterExamEditorInventoryService $editorInventoryService,
        private readonly CenterExamSectionRulesService $sectionRulesService,
        private readonly ExamRepository $examRepository
    ) {
    }

    /**
     * Get active exam categories.
     *
     * @return Collection
     */
    public function getCategories(): Collection
    {
        $roundRoot = DB::table('table_center_category')
            ->where('loai', 'de_thi')
            ->where(function ($query) {
                $query->where('slug', 'dot-thi')
                    ->orWhere('ten', 'Đợt thi');
            })
            ->orderBy('id')
            ->first();

        if (!$roundRoot) {
            $roundRootId = DB::table('table_center_category')->insertGetId([
                'parent_id' => null,
                'ten' => 'Đợt thi',
                'slug' => 'dot-thi',
                'icon' => null,
                'mo_ta' => 'Danh mục gốc cho các đợt thi JLPT.',
                'loai' => 'de_thi',
                'thu_tu' => 0,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $roundRoot = (object)['id' => $roundRootId];
        }

        DB::table('table_center_category')
            ->where('loai', 'de_thi')
            ->whereNull('parent_id')
            ->where('id', '<>', (int)$roundRoot->id)
            ->orderBy('id')
            ->get(['id', 'ten'])
            ->each(function (object $category) use ($roundRoot): void {
                if (!preg_match('/(?:đợt|dot|round|mùa|mua|season)\s*([0-9]+)/iu', (string)($category->ten ?? ''))) {
                    return;
                }

                DB::table('table_center_category')
                    ->where('id', $category->id)
                    ->update([
                        'parent_id' => (int)$roundRoot->id,
                        'updated_at' => now(),
                    ]);
            });

        return DB::table('table_center_category')
            ->select(
                'table_center_category.*',
                DB::raw('(SELECT COUNT(*) FROM table_center_exam WHERE table_center_exam.category_id = table_center_category.id) AS exam_count')
            )
            ->where('loai', 'de_thi')
            ->where('is_active', 1)
            ->where('parent_id', (int)$roundRoot->id)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get()
            ->values();
    }

    /**
     * Get question bank categories with difficulty stats.
     *
     * @param int|null $categoryId
     *
     * @return Collection
     */
    public function getBankCategoriesWithStats(?int $categoryId = null): Collection
    {
        $query = DB::table('table_center_category AS c')
            ->leftJoin('table_center_question_bank AS q', function ($join) {
                $join->on('q.category_id', '=', 'c.id')
                    ->whereNull('q.parent_id');
            })
            ->select(
                'c.id',
                'c.ten',
                DB::raw('COUNT(q.id) AS total'),
                DB::raw("SUM(CASE WHEN q.do_kho = 'de' THEN 1 ELSE 0 END) AS easy"),
                DB::raw("SUM(CASE WHEN q.do_kho = 'trung_binh' THEN 1 ELSE 0 END) AS medium"),
                DB::raw("SUM(CASE WHEN q.do_kho = 'kho' THEN 1 ELSE 0 END) AS hard")
            )
            ->where('c.is_active', 1)
            ->groupBy('c.id', 'c.ten')
            ->orderBy('c.ten');

        if ($categoryId) {
            $query->where('c.id', $categoryId);
        }

        return $query->get();
    }

    /**
     * Get importable bank questions for one category.
     *
     * @param int $categoryId
     *
     * @return Collection
     */
    public function getBankQuestionsByCategoryForImport(int $categoryId): Collection
    {
        return DB::table('table_center_question_bank AS qb')
            ->leftJoin('table_center_monhoc AS m', 'qb.monhoc_id', '=', 'm.id')
            ->leftJoin('table_center_category AS c', 'qb.category_id', '=', 'c.id')
            ->select(
                'qb.id',
                'qb.noi_dung',
                'qb.loai',
                'qb.do_kho',
                'qb.tag',
                'qb.chuong',
                'm.ten_monhoc',
                'c.ten AS category_name'
            )
            ->where('qb.category_id', $categoryId)
            ->whereNull('qb.parent_id')
            ->whereNotIn('qb.loai', self::MANUAL_BANK_TYPES)
            ->orderByRaw("CASE qb.do_kho WHEN 'de' THEN 1 WHEN 'trung_binh' THEN 2 WHEN 'kho' THEN 3 ELSE 4 END")
            ->orderByDesc('qb.id')
            ->get()
            ->map(function ($question) {
                $typeCode = strtoupper(trim((string)($question->loai ?? '')));
                $difficultyCode = trim((string)($question->do_kho ?? ''));

                return [
                    'id' => (int)($question->id ?? 0),
                    'source' => 'bank',
                    'preview_text' => $this->buildQuestionBankImportPreviewText((string)($question->noi_dung ?? '')),
                    'loai' => $typeCode,
                    'loai_label' => $this->formatQuestionTypeNames([$typeCode]),
                    'do_kho' => $difficultyCode,
                    'do_kho_label' => $this->formatDifficultyLabel($difficultyCode),
                    'tag' => trim((string)($question->tag ?? '')) ?: null,
                    'chuong' => trim((string)($question->chuong ?? '')) ?: null,
                    'ten_monhoc' => trim((string)($question->ten_monhoc ?? '')) ?: null,
                    'category_name' => trim((string)($question->category_name ?? '')) ?: null,
                ];
            })
            ->values();
    }

    /**
     * Import selected questions from another exam.
     *
     * @param int $examId
     * @param array $examQuestionIds
     * @param string|null $targetSectionCode
     *
     * @return int
     */
    public function importQuestionsFromExam(int $examId, array $examQuestionIds, ?string $targetSectionCode = null, ?int $targetMondaiId = null): int
    {
        $this->assertMondaiImportCapacity($examId, $targetMondaiId, count($examQuestionIds), 'exam_q_ids');
        $exam = $this->schemaAndSectionService->getById($examId);

        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === ($exam->framework_code ?? null)) {
            foreach ($this->examRepository->getSourceQuestionPrompts($examQuestionIds) as $source) {
                $this->schemaAndSectionService->resolveJftPrompt($exam, $targetSectionCode ?: $source->section_code, [
                    'content' => $source->content,
                    'content_translations_json' => $source->content_translations_json,
                    'source_id' => $source->id,
                ]);
            }
        }

        $added = 0;

        foreach ($examQuestionIds as $examQuestionId) {
            $question = DB::table('table_center_exam_question')->find($examQuestionId);

            if (!$question) {
                continue;
            }

            $answers = DB::table('table_center_exam_answer')
                ->where('question_id', $examQuestionId)
                ->orderBy('sort_order')
                ->get()
                ->map(fn ($answer) => [
                    'content' => $answer->content,
                    'match_content' => $answer->match_content,
                    'is_correct' => $answer->is_correct,
                ])
                ->all();
            $children = DB::table('table_center_exam_question')
                ->where('parent_id', $examQuestionId)
                ->orderBy('sort_order')
                ->get()
                ->map(function ($child) {
                    $childAnswers = DB::table('table_center_exam_answer')
                        ->where('question_id', $child->id)
                        ->orderBy('sort_order')
                        ->get()
                        ->map(fn ($answer) => [
                            'content' => $answer->content,
                            'match_content' => $answer->match_content,
                            'is_correct' => $answer->is_correct,
                        ])
                        ->all();

                    return [
                        'content' => $child->content,
                        'type' => $child->type,
                        'explanation' => $child->explanation,
                        'points' => $child->points,
                        'options_json' => $child->options_json,
                        'answers' => $childAnswers,
                    ];
                })
                ->all();
            $sectionCode = $targetSectionCode ?: (isset($question->section_code) ? (string)$question->section_code : null);

            if (
                $this->questionAuthoringService->addQuestion($examId, [
                    'section_code' => $sectionCode,
                    'mondai_id' => $targetMondaiId,
                    'type' => $question->type,
                    'content' => $question->content,
                    'content_translations_json' => $question->content_translations_json ?? null,
                    'explanation' => $question->explanation,
                    'points' => $question->points,
                    'options_json' => $question->options_json,
                    'answers' => $answers,
                    'children' => $children,
                ])
            ) {
                $added++;
            }
        }

        $this->structureAndScoringService->recalculatePoints($examId);

        return $added;
    }

    /**
     * @param int $examId
     * @param array $qbIds
     *
     * @return int
     */
    public function importQuestions(int $examId, array $qbIds, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        $this->assertMondaiImportCapacity($examId, $targetMondaiId, count($qbIds), 'qb_ids');

        $maxOrder = DB::table('table_center_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;
        $questions = DB::table('table_center_question_bank')->whereIn('id', $qbIds)->get();
        $exam = $this->schemaAndSectionService->getById($examId);

        foreach ($questions as $question) {
            $this->schemaAndSectionService->resolveJftPrompt($exam, $preferredSectionCode, [
                'content' => $question->noi_dung,
                'content_translations_json' => $question->content_translations_json ?? null,
                'source_id' => $question->id,
            ]);
        }
        $added = 0;
        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext($examId);

        foreach ($questions as $q) {
            $resolvedSectionCode = null;

            if ($this->copyFromBank($examId, $q, ++$maxOrder, $sectionAllocation, null, $resolvedSectionCode, $preferredSectionCode, $targetMondaiId)) {
                $added++;
            } else {
                $maxOrder--;
            }
        }

        $this->structureAndScoringService->recalculatePoints($examId);

        return $added;
    }

    /**
     * Import questions from a group and prepare feedback.
     *
     * @param int $examId
     * @param int $groupId
     * @param int $requestedCount
     * @param string|null $preferredSectionCode
     * @param int|null $targetMondaiId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function handleGroupImport(int $examId, int $groupId, int $requestedCount, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): array
    {
        $sectionMessage = $this->structureAndScoringService->getTargetSectionSelectionError($examId, $preferredSectionCode);

        if (null !== $sectionMessage) {
            return ['flash_key' => 'flash_error', 'message' => $sectionMessage, 'with_input' => true];
        }

        if ($groupId <= 0) {
            return ['flash_key' => 'group_import_error', 'message' => 'Chưa chọn nhóm câu hỏi.', 'with_input' => true];
        }

        if ($requestedCount <= 0) {
            return ['flash_key' => 'group_import_error', 'message' => 'Vui lòng nhập số câu muốn lấy lớn hơn 0.', 'with_input' => true];
        }

        $count = $this->importGroup($examId, $groupId, $preferredSectionCode, $targetMondaiId, $requestedCount);

        if ($count <= 0) {
            return ['flash_key' => 'group_import_error', 'message' => "Đã lấy 0/{$requestedCount} câu từ nhóm. Nguồn thiếu {$requestedCount} câu phù hợp với cấu hình phần thi.", 'with_input' => true];
        }

        if ($count < $requestedCount) {
            $shortage = $requestedCount - $count;

            return ['flash_key' => 'group_import_message', 'message' => "Đã lấy {$count}/{$requestedCount} câu từ nhóm. Nguồn còn thiếu {$shortage} câu phù hợp.", 'with_input' => false];
        }

        return ['flash_key' => 'group_import_message', 'message' => "Đã lấy {$count} câu từ nhóm thành công.", 'with_input' => false];
    }

    /**
     * Import a random subset of a question group.
     *
     * @param int $examId
     * @param int $groupId
     * @param string|null $preferredSectionCode
     * @param int|null $targetMondaiId
     * @param int $requestedCount
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function importGroup(int $examId, int $groupId, ?string $preferredSectionCode = null, ?int $targetMondaiId = null, int $requestedCount = 0): int
    {
        $exam = $this->schemaAndSectionService->getById($examId);
        $group = DB::table('table_center_question_group')->where('id', $groupId)->first();

        if (!$group || $requestedCount <= 0) {
            return 0;
        }

        $availableItems = DB::table('table_center_question_group_item')
            ->where('group_id', $groupId)
            ->get();
        $difficultyQuota = $this->getGroupImportDifficultyQuota($exam, $preferredSectionCode, $requestedCount);
        $items = collect();

        if ([] === $difficultyQuota) {
            $items = $availableItems->shuffle()->take($requestedCount)->values();
        } else {
            foreach ($difficultyQuota as $level => $count) {
                if ($count > 0) {
                    $items = $items->merge($availableItems->where('do_kho', $level)->shuffle()->take($count));
                }
            }

            $items = $items->shuffle()->values();
        }

        if ($items->isEmpty()) {
            return 0;
        }

        if (($exam->question_generation_mode ?? 'fixed') === 'random_per_student' && $preferredSectionCode) {
            $ruleOverrides = ['requested_total' => $items->count()];

            if ([] !== $difficultyQuota) {
                $ruleOverrides['difficulty_quota'] = $items->countBy('do_kho')->all();
            }
            $this->configureRandomSectionGroupSource($examId, $preferredSectionCode, $groupId, $ruleOverrides, $targetMondaiId);

            return $items->count();
        }

        $maxOrder = DB::table('table_center_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;
        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext($examId);
        $items = $this->loadGroupItemsForImport($items);

        $this->assertMondaiImportCapacity($examId, $targetMondaiId, $items->count(), 'group_id');

        $added = $this->importQuestionGroupWithHeader($examId, $group, $items, $maxOrder, $sectionAllocation, $preferredSectionCode, $targetMondaiId);

        $this->structureAndScoringService->recalculatePoints($examId);

        return $added;
    }

    /**
     * @param int $examId
     * @param array $refs
     *
     * @return int
     */
    public function importGroupItems(int $examId, array $refs, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        $this->assertMondaiImportCapacity($examId, $targetMondaiId, count($refs), 'qb_ids');

        $maxOrder = DB::table('table_center_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;
        $added = 0;
        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext($examId);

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

        $groupedRefs = [];

        foreach ($refs as $ref) {
            $parsedRef = $this->parseGroupItemRef((string)$ref);

            if (!$parsedRef) {
                continue;
            }

            $groupId = (int)($parsedRef['group_id'] ?? 0);

            if ($groupId <= 0) {
                continue;
            }

            $groupedRefs[$groupId][] = $parsedRef['group_id'] . ':' . $parsedRef['item_id'];
        }

        if (empty($groupedRefs)) {
            return 0;
        }

        $groups = DB::table('table_center_question_group')
            ->whereIn('id', array_keys($groupedRefs))
            ->get()
            ->keyBy('id');

        foreach ($groupedRefs as $groupId => $groupRefs) {
            $group = $groups->get($groupId);

            if (!$group) {
                continue;
            }

            $groupItems = collect($groupRefs)
                ->map(fn ($lookup) => $items->get($lookup))
                ->filter()
                ->values();

            $added += $this->importQuestionGroupWithHeader($examId, $group, $groupItems, $maxOrder, $sectionAllocation, $preferredSectionCode, $targetMondaiId);
        }

        $this->structureAndScoringService->recalculatePoints($examId);

        return $added;
    }

    /**
     * Process import by category requests and handle business logic validations.
     *
     * @param int $examId
     * @param int $categoryId
     * @param array $params
     * @param string|null $targetSectionCode
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function processImportByCategory(int $examId, int $categoryId, array $params, ?string $targetSectionCode, ?int $targetMondaiId = null): int
    {
        $mode = $params['mode'] ?? 'manual';
        $inventory = $this->getObjectiveCategoryInventory($categoryId);
        $exam = $this->schemaAndSectionService->getById($examId);
        $isRandomPerStudent = ($exam->question_generation_mode ?? 'fixed') === 'random_per_student';

        if ('auto' === $mode) {
            $totalCount = max(1, (int)($params['count'] ?? 10));
            $this->assertMondaiImportCapacity($examId, $targetMondaiId, $totalCount, 'count');

            if ($totalCount > $inventory['total']) {
                throw ValidationException::withMessages([
                    'count' => "Danh mục này hiện chỉ có {$inventory['total']} câu trắc nghiệm, chưa đủ để lấy {$totalCount} câu.",
                ]);
            }

            if ($isRandomPerStudent && $targetSectionCode) {
                $this->configureRandomSectionCategorySource($examId, $targetSectionCode, $categoryId, [
                    'difficulty_ratio' => $this->structureAndScoringService->buildExamDifficultyRatio($exam),
                    'requested_total' => $totalCount,
                ], $targetMondaiId);

                return $totalCount;
            }

            return $this->importByCategory($examId, $categoryId, 0, 0, 0, $totalCount, 'auto', $targetSectionCode, $targetMondaiId);
        }

        $easyCount = max(0, (int)($params['count_easy'] ?? 0));
        $mediumCount = max(0, (int)($params['count_medium'] ?? 0));
        $hardCount = max(0, (int)($params['count_hard'] ?? 0));
        $manualTotalCount = max(0, (int)($params['manual_total_count'] ?? 0));
        $distributedCount = $easyCount + $mediumCount + $hardCount;

        if ($manualTotalCount <= 0) {
            throw ValidationException::withMessages([
                'manual_total_count' => 'Vui lòng nhập tổng số câu cần lấy lớn hơn 0.',
            ]);
        }

        if ($distributedCount !== $manualTotalCount) {
            throw ValidationException::withMessages([
                'manual_total_count' => 'Tổng số câu dễ, trung bình và khó phải bằng tổng số câu muốn lấy.',
            ]);
        }

        $this->assertMondaiImportCapacity($examId, $targetMondaiId, $distributedCount, 'count_easy');

        if ($distributedCount <= 0) {
            throw ValidationException::withMessages([
                'count_easy' => 'Vui lòng nhập ít nhất 1 câu cần lấy.',
            ]);
        }

        $shortages = [];

        if ($easyCount > $inventory['easy']) {
            $shortages[] = "Dễ {$easyCount}/{$inventory['easy']}";
        }

        if ($mediumCount > $inventory['medium']) {
            $shortages[] = "Trung bình {$mediumCount}/{$inventory['medium']}";
        }

        if ($hardCount > $inventory['hard']) {
            $shortages[] = "Khó {$hardCount}/{$inventory['hard']}";
        }

        if (!empty($shortages)) {
            throw ValidationException::withMessages([
                'count_easy' => 'Số câu yêu cầu đang vượt quá tồn kho: ' . implode(' · ', $shortages) . '.',
            ]);
        }

        if ($isRandomPerStudent && $targetSectionCode) {
            $difficultyQuota = [
                'de' => $easyCount,
                'trung_binh' => $mediumCount,
                'kho' => $hardCount,
            ];

            $this->configureRandomSectionCategorySource($examId, $targetSectionCode, $categoryId, [
                'difficulty_quota' => $difficultyQuota,
                'difficulty_ratio' => $this->buildDifficultyRatioFromQuota($difficultyQuota),
                'requested_total' => $easyCount + $mediumCount + $hardCount,
            ], $targetMondaiId);

            return $easyCount + $mediumCount + $hardCount;
        }

        return $this->importByCategory($examId, $categoryId, $easyCount, $mediumCount, $hardCount, 0, 'manual', $targetSectionCode, $targetMondaiId);
    }

    /**
     * Import câu hỏi từ ngân hàng theo danh mục và số lượng từng mức độ khó.
     *
     * @param int $examId
     * @param int $categoryId
     * @param int $easyCount
     * @param int $mediumCount
     * @param int $hardCount
     * @param int $totalCount Dùng cho chế độ auto
     * @param string $mode 'auto' | 'manual'
     *
     * @return int
     */
    public function importByCategory(
        int $examId,
        int $categoryId,
        int $easyCount = 0,
        int $mediumCount = 0,
        int $hardCount = 0,
        int $totalCount = 0,
        string $mode = 'manual',
        ?string $preferredSectionCode = null,
        ?int $targetMondaiId = null
    ): int {
        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext($examId);

        if ('auto' === $mode && $totalCount > 0) {
            $exam = DB::table('table_center_exam')->find($examId);
            $pctEasy = (int)($exam->pct_easy ?? 0);
            $pctMedium = (int)($exam->pct_medium ?? 0);
            $pctHard = (int)($exam->pct_hard ?? 0);

            $easyCount = (int)round($totalCount * $pctEasy / 100);
            $mediumCount = (int)round($totalCount * $pctMedium / 100);
            $hardCount = (int)round($totalCount * $pctHard / 100);

            // Không có cấu hình %: lấy ngẫu nhiên không phân mức
            if (0 === $pctEasy + $pctMedium + $pctHard) {
                $questions = DB::table('table_center_question_bank')
                    ->where('category_id', $categoryId)
                    ->whereNull('parent_id')
                    ->whereNotIn('loai', self::MANUAL_BANK_TYPES)
                    ->inRandomOrder()
                    ->limit($totalCount)
                    ->get();

                $added = 0;
                $maxOrder = DB::table('table_center_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;

                foreach ($questions as $q) {
                    $resolvedSectionCode = null;

                    if ($this->copyFromBank($examId, $q, ++$maxOrder, $sectionAllocation, null, $resolvedSectionCode, $preferredSectionCode, $targetMondaiId)) {
                        $added++;
                    } else {
                        $maxOrder--;
                    }
                }

                $this->structureAndScoringService->recalculatePoints($examId);

                return $added;
            }
        }

        $added = 0;
        $maxOrder = DB::table('table_center_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;

        foreach (['de' => $easyCount, 'trung_binh' => $mediumCount, 'kho' => $hardCount] as $doKho => $count) {
            if ($count <= 0) {
                continue;
            }

            $questions = DB::table('table_center_question_bank')
                ->where('category_id', $categoryId)
                ->where('do_kho', $doKho)
                ->whereNull('parent_id')
                ->whereNotIn('loai', self::MANUAL_BANK_TYPES)
                ->inRandomOrder()
                ->limit($count)
                ->get();

            foreach ($questions as $q) {
                $resolvedSectionCode = null;

                if ($this->copyFromBank($examId, $q, ++$maxOrder, $sectionAllocation, null, $resolvedSectionCode, $preferredSectionCode, $targetMondaiId)) {
                    $added++;
                } else {
                    $maxOrder--;
                }
            }
        }

        $this->structureAndScoringService->recalculatePoints($examId);

        return $added;
    }

    /**
     * @param int $examId
     * @param int $count
     * @param int|null $monhocId
     * @param string|null $doKho
     * @param int|null $categoryId
     * @param string|null $chuong
     *
     * @return int
     */
    public function generateRandomExam(int $examId, int $count, ?int $monhocId = null, ?string $doKho = null, ?int $categoryId = null, ?string $chuong = null, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        $this->assertMondaiImportCapacity($examId, $targetMondaiId, $count, 'count');

        $query = DB::table('table_center_question_bank')->whereNull('parent_id');

        if ($monhocId) {
            $query->where('monhoc_id', $monhocId);
        }

        if ($doKho) {
            $query->where('do_kho', $doKho);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($chuong) {
            $query->where('chuong', $chuong);
        }

        $questions = $query->inRandomOrder()->limit($count)->get();
        $added = 0;
        $maxOrder = DB::table('table_center_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;
        $sectionAllocation = $this->structureAndScoringService->buildSectionAllocationContext($examId);

        foreach ($questions as $q) {
            $resolvedSectionCode = null;

            if ($this->copyFromBank($examId, $q, ++$maxOrder, $sectionAllocation, null, $resolvedSectionCode, $preferredSectionCode, $targetMondaiId)) {
                $added++;
            } else {
                $maxOrder--;
            }
        }

        $this->structureAndScoringService->recalculatePoints($examId);

        return $added;
    }

    /**
     * @return array
     */
    public function getQuestionBankStats(): array
    {
        return [
            'total' => DB::table('table_center_question_bank')->whereNull('parent_id')->count(),
            'by_difficulty' => DB::table('table_center_question_bank')
                ->whereNull('parent_id')
                ->select('do_kho', DB::raw('COUNT(*) as cnt'))
                ->groupBy('do_kho')
                ->get()
                ->toArray(),
            'by_subject' => DB::table('table_center_question_bank AS qb')
                ->leftJoin('table_center_monhoc AS m', 'qb.monhoc_id', '=', 'm.id')
                ->whereNull('qb.parent_id')
                ->select('qb.monhoc_id', 'm.ten_monhoc', DB::raw('COUNT(*) as cnt'))
                ->groupBy('qb.monhoc_id', 'm.ten_monhoc')
                ->get()
                ->toArray(),
            'by_category' => DB::table('table_center_question_bank AS qb')
                ->leftJoin('table_center_category AS c', 'qb.category_id', '=', 'c.id')
                ->whereNull('qb.parent_id')
                ->select('qb.category_id', 'c.ten', DB::raw('COUNT(*) as cnt'))
                ->groupBy('qb.category_id', 'c.ten')
                ->get()
                ->toArray(),
        ];
    }

    /**
     * Save category-based random source rules for one exam section.
     *
     * @param int $examId
     * @param string $sectionCode
     * @param int $categoryId
     * @param array $ruleOverrides
     * @param int|null $targetMondaiId
     *
     * @return void
     */
    public function configureRandomSectionCategorySource(int $examId, string $sectionCode, int $categoryId, array $ruleOverrides = [], ?int $targetMondaiId = null): void
    {
        $section = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->where('section_code', $sectionCode)
            ->first();

        if (!$section) {
            throw ValidationException::withMessages([
                'target_section_code' => 'Không tìm thấy section cần cấu hình nguồn rút ngẫu nhiên.',
            ]);
        }

        $mondaiPayload = $this->resolveRandomSourceMondaiPayload($examId, (int)$section->id, $targetMondaiId);
        $selectionRules = json_decode($section->selection_rules_json ?? '{}', true) ?: [];
        $selectionRules = $this->upsertRandomSectionSelectionSource(
            $selectionRules,
            array_merge([
                'type' => 'category',
                'category_id' => $categoryId,
            ], $mondaiPayload),
            $ruleOverrides,
            (int)($mondaiPayload['mondai_question_count'] ?? $section->question_count ?? 1)
        );

        DB::table('table_center_exam_section')
            ->where('id', $section->id)
            ->update([
                'selection_rules_json' => json_encode($selectionRules, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);

        $this->schemaAndSectionService->clearSectionsCache($examId);
    }

    /**
     * Save group-based random source rules for one exam section.
     *
     * @param int $examId
     * @param string $sectionCode
     * @param int $groupId
     * @param array $ruleOverrides
     * @param int|null $targetMondaiId
     *
     * @return void
     */
    public function configureRandomSectionGroupSource(int $examId, string $sectionCode, int $groupId, array $ruleOverrides = [], ?int $targetMondaiId = null): void
    {
        $section = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->where('section_code', $sectionCode)
            ->first();

        if (!$section) {
            throw ValidationException::withMessages([
                'target_section_code' => 'Không tìm thấy section cần cấu hình nguồn rút ngẫu nhiên.',
            ]);
        }

        $group = DB::table('table_center_question_group')
            ->where('id', $groupId)
            ->first();

        if (!$group) {
            throw ValidationException::withMessages([
                'group_id' => 'Không tìm thấy nhóm câu cần cấu hình nguồn rút ngẫu nhiên.',
            ]);
        }

        $defaultRequestedTotal = (int)DB::table('table_center_question_group_item')
            ->where('group_id', $groupId)
            ->count();

        $mondaiPayload = $this->resolveRandomSourceMondaiPayload($examId, (int)$section->id, $targetMondaiId);
        $selectionRules = json_decode($section->selection_rules_json ?? '{}', true) ?: [];
        $selectionRules = $this->upsertRandomSectionSelectionSource(
            $selectionRules,
            array_merge([
                'type' => 'group',
                'group_id' => $groupId,
                'group_name' => trim(strip_tags((string)($group->tieu_de ?: $group->ten_nhom))),
            ], $mondaiPayload),
            $ruleOverrides,
            (int)($mondaiPayload['mondai_question_count'] ?? max(1, $defaultRequestedTotal))
        );

        DB::table('table_center_exam_section')
            ->where('id', $section->id)
            ->update([
                'selection_rules_json' => json_encode($selectionRules, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);

        $this->schemaAndSectionService->clearSectionsCache($examId);
    }

    private function buildAnswersPayloadFromImportedSource(object $question, string $mappedType): array
    {
        if (in_array($mappedType, ['single', 'multiple', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH', 'HOTSPOT', 'VUNG_NONG'], true)) {
            $answers = [];
            $options = ['dap_an_a', 'dap_an_b', 'dap_an_c', 'dap_an_d'];
            $correctLabels = collect(preg_split('/[\s,;|]+/', strtoupper((string)($question->dap_an_dung ?? ''))))
                ->filter()
                ->values()
                ->all();
            $hasClassicOptions = false;

            foreach ($options as $i => $field) {
                if (empty($question->{$field})) {
                    continue;
                }

                $hasClassicOptions = true;
                $answers[] = [
                    'content' => $question->{$field},
                    'is_correct' => in_array(chr(65 + $i), $correctLabels, true) ? 1 : 0,
                ];
            }

            if ($hasClassicOptions) {
                return $answers;
            }

            foreach ($this->schemaAndSectionService->decodeOptionsJson($question->options_json ?? null) as $option) {
                $text = $option['text'] ?? $option['content'] ?? '';

                if ('' === $text && 'CHON_HINH_ANH' !== $mappedType) {
                    continue;
                }

                $label = strtoupper((string)($option['label'] ?? ''));
                $answers[] = [
                    'content' => '' !== $text ? $text : ('Ảnh ' . ($label ?: '')),
                    'is_correct' => !empty($option['is_correct']) || ('' !== $label && in_array($label, $correctLabels, true)) ? 1 : 0,
                ];
            }

            return $answers;
        }

        if ('matching' === $mappedType) {
            $pairs = null;

            if (!empty($question->pairs_json)) {
                $pairs = json_decode((string)$question->pairs_json, true);
            } elseif (!empty($question->dap_an_json)) {
                $pairs = json_decode((string)$question->dap_an_json, true);
            }

            if (!is_array($pairs)) {
                return [];
            }

            return collect($pairs)
                ->map(function ($pair) {
                    $left = $pair['left'] ?? $pair['text'] ?? $pair['content'] ?? '';
                    $right = $pair['right'] ?? $pair['match_key'] ?? $pair['match_content'] ?? $pair['match'] ?? '';

                    if ('' === $left) {
                        return null;
                    }

                    return [
                        'content' => $left,
                        'match_content' => $right,
                        'is_correct' => 1,
                    ];
                })
                ->filter()
                ->values()
                ->all();
        }

        return [];
    }

    private function buildQuestionPayloadFromImportedSource(object $question): ?array
    {
        $mappedType = $this->normalizeQuestionTypeForStorage((string)($question->loai ?? $question->type ?? 'single'));
        $content = trim((string)($question->noi_dung ?? $question->content ?? ''));
        $answers = $this->buildAnswersPayloadFromImportedSource($question, $mappedType);
        $optionsJson = $question->options_json ?? null;

        if ('' === $content && empty($answers) && empty($optionsJson)) {
            return null;
        }

        return [
            'content' => $content,
            'type' => $mappedType,
            'explanation' => $question->giai_thich ?? $question->explanation ?? null,
            'points' => $this->schemaAndSectionService->normalizeQuestionPointValue($question->points ?? null),
            'points_locked' => $this->schemaAndSectionService->isNestedChildPointLocked($question),
            'options_json' => $optionsJson,
            'answers' => $answers,
        ];
    }

    private function extractEmbeddedAudioChildren($question): array
    {
        if (is_array($question->children ?? null)) {
            return $question->children;
        }

        $options = $this->schemaAndSectionService->decodeOptionsJson($question->options_json ?? null);

        return is_array($options['children'] ?? null) ? $options['children'] : [];
    }

    private function normalizeEmbeddedAudioChild(array $child): object
    {
        $question = new stdClass();
        $question->loai = strtoupper((string)($child['loai'] ?? $child['type'] ?? 'CHON_MOT'));
        $question->noi_dung = $child['noi_dung'] ?? $child['content'] ?? '';
        $question->giai_thich = $child['giai_thich'] ?? null;
        $question->points = $this->schemaAndSectionService->normalizeQuestionPointValue($child['points'] ?? null);
        $question->options_json = $child['options_json'] ?? null;
        $question->pairs_json = null;
        $question->dap_an_dung = null;
        $question->dap_an_a = null;
        $question->dap_an_b = null;
        $question->dap_an_c = null;
        $question->dap_an_d = null;

        $options = collect($child['options'] ?? $child['answers'] ?? [])
            ->map(function ($option, $index) use (&$question) {
                $label = strtoupper((string)($option['label'] ?? chr(65 + $index)));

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

        foreach (array_slice($options, 0, 4) as $index => $option) {
            $field = 'dap_an_' . strtolower(chr(65 + $index));
            $question->{$field} = $option['text'];
        }

        $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);

        return $question;
    }

    private function buildNestedChildrenPayloadFromImportedSource(object $question): array
    {
        if (!$this->schemaAndSectionService->hasQuestionParentColumn() || 'AUDIO_TRAC_NGHIEM' !== strtoupper(trim((string)($question->loai ?? $question->type ?? '')))) {
            return [];
        }

        $embeddedChildren = $this->extractEmbeddedAudioChildren($question);

        if (!empty($embeddedChildren)) {
            return collect($embeddedChildren)
                ->map(fn ($child) => $this->buildQuestionPayloadFromImportedSource($this->normalizeEmbeddedAudioChild($child)))
                ->filter()
                ->values()
                ->all();
        }

        $bankQuestionId = (int)($question->bank_question_id ?? $question->id ?? 0);

        if ($bankQuestionId <= 0) {
            return [];
        }

        return DB::table('table_center_question_bank')
            ->where('parent_id', $bankQuestionId)
            ->orderBy('id')
            ->get()
            ->map(fn ($child) => $this->buildQuestionPayloadFromImportedSource($child))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param int $examId
     * @param object $q
     * @param int $order
     *
     * @return bool
     */
    private function copyFromBank(int $examId, $q, int $order, ?array &$sectionAllocation = null, ?int $parentId = null, ?string &$resolvedSectionCode = null, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): bool
    {
        $exam = DB::table('table_center_exam')->find($examId);
        $mappedType = $this->normalizeQuestionTypeForStorage((string)($q->loai ?? 'single'));
        $isManual = in_array($mappedType, self::MANUAL_GRADING_TYPES);
        $children = $this->schemaAndSectionService->normalizeChildrenPayload($this->buildNestedChildrenPayloadFromImportedSource($q));
        $hasNestedChildren = $this->schemaAndSectionService->questionUsesNestedChildren($mappedType, $children);
        $placementValidation = $this->structureAndScoringService->validateQuestionPlacementWithContext(
            $sectionAllocation,
            (string)$mappedType,
            $preferredSectionCode
        );

        if (!($placementValidation['ok'] ?? false)) {
            return false;
        }

        $assignedSectionCode = $this->structureAndScoringService->assignSectionCode(
            $sectionAllocation,
            (string)$mappedType,
            $preferredSectionCode,
            !empty($preferredSectionCode)
        );
        $resolvedSectionCode = $assignedSectionCode;

        if (null !== $sectionAllocation && !$assignedSectionCode) {
            return false;
        }

        if ($hasNestedChildren && !$this->structureAndScoringService->reserveNestedQuestionChildrenInSection($sectionAllocation, $assignedSectionCode, (string)$mappedType, $children)) {
            return false;
        }

        $mondaiId = $targetMondaiId;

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

        if (null === $sectionAllocation) {
            if (
                !$this->schemaAndSectionService->fitsLegacyQuestionLimit(
                    $examId,
                    $exam,
                    (string)$mappedType,
                    null,
                    $hasNestedChildren ? count($children) : 1
                )
            ) {
                return false;
            }

            if ($isManual) {
                $points = $exam->essay_count > 0 ? (float)$exam->essay_score / $exam->essay_count : 0;
            } else {
                $points = $exam->mc_count > 0 ? (float)$exam->multiple_choice_score / $exam->mc_count : 0;
            }
        } else {
            $points = $this->schemaAndSectionService->resolveQuestionPoints($exam, $sectionAllocation, $assignedSectionCode, (string)$mappedType);
        }

        if ($mondaiId) {
            $mondai = DB::table('table_center_exam_mondai')->find($mondaiId);

            if ($mondai) {
                if (isset($mondai->scoring_mode) && 'custom' === $mondai->scoring_mode) {
                    $points = isset($q->points) && (float)$q->points > 0 ? (float)$q->points : (float)$mondai->points_per_question;
                } else {
                    $points = (float)$mondai->points_per_question;
                }
            }
        }

        $requiredMondaiUnits = $hasNestedChildren ? count($children) : ($this->schemaAndSectionService->isDisplayOnlyQuestionType((string)$mappedType) ? 0 : 1);

        if ($mondaiId && !$this->structureAndScoringService->mondaiHasRemainingCapacity($examId, (int)$mondaiId, $requiredMondaiUnits)) {
            return false;
        }

        $childPoints = $this->schemaAndSectionService->resolveNestedChildPoints($exam, $sectionAllocation, $assignedSectionCode, $children, $points);

        $prompt = $this->schemaAndSectionService->resolveJftPrompt($exam, $assignedSectionCode, [
            'content' => $q->noi_dung,
            'content_translations_json' => $q->content_translations_json ?? null,
            'source_id' => $q->id ?? '',
        ]);

        $insertData = [
            'exam_id' => $examId,
            'mondai_id' => $mondaiId,
            'type' => $mappedType,
            'content' => $prompt['content'],
            'content_translations_json' => $prompt['content_translations_json'] ?? null,
            'explanation' => $q->giai_thich ?? null,
            'points' => $hasNestedChildren ? 0 : $points,
            'options_json' => $q->options_json ?? null,
            'sort_order' => $order,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $insertData = $this->schemaAndSectionService->withQuestionSectionCode($insertData, $assignedSectionCode);
        $insertData = $this->schemaAndSectionService->withQuestionParentId($insertData, $parentId);
        $insertData = $this->withQuestionGroupFile(
            $insertData,
            '' !== trim((string)($q->file_dinh_kem ?? '')) ? trim((string)($q->file_dinh_kem ?? '')) : null
        );

        if (DB::getSchemaBuilder()->hasColumn('table_center_exam_question', 'group_media_files')) {
            $insertData['group_media_files'] = json_encode($q->media_files ?? [], JSON_UNESCAPED_UNICODE);
        }

        $qId = DB::table('table_center_exam_question')->insertGetId($insertData);

        $answers = $this->buildAnswersPayloadFromImportedSource($q, $mappedType);

        if (!empty($answers)) {
            $this->questionAuthoringService->saveAnswers($qId, $answers);
        }

        if ($hasNestedChildren) {
            $this->questionAuthoringService->syncChildren($qId, $examId, $children, $childPoints, $assignedSectionCode);
        }

        return true;
    }

    /**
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
            $question->file_dinh_kem = trim((string)($item->file_dinh_kem ?? '')) ?: null;
            $question->media_files = json_decode((string)($item->media_files ?? '[]'), true) ?: [];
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
                $options = $this->schemaAndSectionService->decodeOptionsJson($question->options_json);

                if ($item->file_dinh_kem && empty($options['image'])) {
                    $options['image'] = $item->file_dinh_kem;
                }

                $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            }

            if ('AUDIO_TRAC_NGHIEM' === $question->loai) {
                $options = $this->schemaAndSectionService->decodeOptionsJson($question->options_json);

                if ($item->file_dinh_kem && empty($options['audio'])) {
                    $options['audio'] = $item->file_dinh_kem;
                }

                $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            }

            return $question;
        })->values();
    }

    /**
     * @param array $legacyAnswers
     * @param mixed $optionsJson
     * @param string|null $dapAnDung
     *
     * @return array
     */
    private function buildChoiceOptions(array $legacyAnswers, mixed $optionsJson, ?string &$dapAnDung): array
    {
        $options = $this->schemaAndSectionService->decodeOptionsJson($optionsJson);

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
     * Get objective question inventory by category.
     *
     * @param int $categoryId
     *
     * @return array<string, int>
     */
    private function getObjectiveCategoryInventory(int $categoryId): array
    {
        $inventory = DB::table('table_center_question_bank AS qb')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw("SUM(CASE WHEN qb.do_kho = 'de' THEN 1 ELSE 0 END) AS easy")
            ->selectRaw("SUM(CASE WHEN qb.do_kho = 'trung_binh' THEN 1 ELSE 0 END) AS medium")
            ->selectRaw("SUM(CASE WHEN qb.do_kho = 'kho' THEN 1 ELSE 0 END) AS hard")
            ->where('qb.category_id', $categoryId)
            ->whereNull('qb.parent_id')
            ->whereNotIn('qb.loai', self::MANUAL_BANK_TYPES)
            ->first();

        return [
            'total' => (int)($inventory->total ?? 0),
            'easy' => (int)($inventory->easy ?? 0),
            'medium' => (int)($inventory->medium ?? 0),
            'hard' => (int)($inventory->hard ?? 0),
        ];
    }

    /**
     * Build difficulty ratio from a quota definition.
     *
     * @param array $difficultyQuota
     *
     * @return array
     */
    private function buildDifficultyRatioFromQuota(array $difficultyQuota): array
    {
        return [
            'de' => max(0, (int)($difficultyQuota['de'] ?? 0)),
            'trung_binh' => max(0, (int)($difficultyQuota['trung_binh'] ?? 0)),
            'kho' => max(0, (int)($difficultyQuota['kho'] ?? 0)),
        ];
    }

    /**
     * @param array $payload
     * @param string|null $groupFile
     *
     * @return array
     */
    private function withQuestionGroupFile(array $payload, ?string $groupFile): array
    {
        if (!DB::getSchemaBuilder()->hasColumn('table_center_exam_question', 'group_file')) {
            return $payload;
        }

        $payload['group_file'] = $groupFile;

        return $payload;
    }

    /**
     * Ensure selected Mondai still has enough slots for import.
     *
     * @param int $examId
     * @param int|null $targetMondaiId
     * @param int $requestedCount
     * @param string $field
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function assertMondaiImportCapacity(int $examId, ?int $targetMondaiId, int $requestedCount, string $field = 'count'): void
    {
        if (!$targetMondaiId || $requestedCount <= 0) {
            return;
        }

        $capacity = $this->structureAndScoringService->getMondaiImportCapacity($examId, $targetMondaiId);

        if (null === $capacity) {
            throw ValidationException::withMessages([
                $field => 'Mondai đang chọn không còn hợp lệ. Vui lòng tải lại trang và chọn lại Mondai.',
            ]);
        }

        if ($requestedCount <= $capacity['remaining_count']) {
            return;
        }

        throw ValidationException::withMessages([
            $field => "Mondai \"{$capacity['mondai_name']}\" chỉ còn {$capacity['remaining_count']}/{$capacity['question_count']} câu trống. Bạn đang yêu cầu {$requestedCount} câu.",
        ]);
    }

    /**
     * @param string $questionType
     *
     * @return string
     */
    private function normalizeQuestionTypeForStorage(string $questionType): string
    {
        return match ($this->schemaAndSectionService->normalizeQuestionTypeKey($questionType)) {
            'SINGLE', 'DUNG_SAI' => 'single',
            'MULTIPLE' => 'multiple',
            'MATCHING' => 'matching',
            'SHORT_ANSWER' => 'short_answer',
            'LONG_ANSWER' => 'long_answer',
            'GROUP_HEADER' => 'group_header',
            default => '' !== trim($questionType) ? trim($questionType) : 'single',
        };
    }

    /**
     * @param int $examId
     * @param object $group
     * @param Collection $items
     * @param int $maxOrder
     * @param array|null $sectionAllocation
     * @param string|null $preferredSectionCode
     * @param int|null $targetMondaiId
     *
     * @return int
     */
    private function importQuestionGroupWithHeader(int $examId, object $group, Collection $items, int &$maxOrder, ?array &$sectionAllocation = null, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        if ($items->isEmpty()) {
            return 0;
        }

        $exam = $this->schemaAndSectionService->getById($examId);

        foreach ($items as $question) {
            $this->schemaAndSectionService->resolveJftPrompt($exam, $preferredSectionCode, [
                'content' => $question->noi_dung,
                'content_translations_json' => $question->content_translations_json ?? null,
                'source_id' => $question->id,
            ]);
        }

        $headerId = $this->insertGroupHeaderQuestion($examId, $group, ++$maxOrder, $targetMondaiId);
        $added = 0;
        $resolvedHeaderSectionCode = null;

        foreach ($items as $q) {
            $childSectionCode = null;

            if ($this->copyFromBank($examId, $q, ++$maxOrder, $sectionAllocation, $headerId, $childSectionCode, $preferredSectionCode, $targetMondaiId)) {
                $added++;

                if (!$resolvedHeaderSectionCode && $childSectionCode) {
                    $resolvedHeaderSectionCode = $childSectionCode;
                }
            } else {
                $maxOrder--;
            }
        }

        if (0 === $added) {
            if ($headerId) {
                DB::table('table_center_exam_question')->where('id', $headerId)->delete();
                $maxOrder--;
            }

            return 0;
        }

        if ($headerId) {
            $headerUpdate = [
                'updated_at' => now(),
            ];

            if ($this->schemaAndSectionService->hasQuestionSectionColumn()) {
                $headerUpdate['section_code'] = $resolvedHeaderSectionCode;
            }

            if (!$targetMondaiId && DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
                $mondaiIds = DB::table('table_center_exam_question')
                    ->where('parent_id', $headerId)
                    ->whereNotNull('mondai_id')
                    ->distinct()
                    ->pluck('mondai_id');

                if (1 === $mondaiIds->count()) {
                    $headerUpdate['mondai_id'] = (int)$mondaiIds->first();
                }
            }

            DB::table('table_center_exam_question')
                ->where('id', $headerId)
                ->update($headerUpdate);
        }

        return $added;
    }

    /**
     * @param int $examId
     * @param object $group
     * @param int $order
     * @param int|null $targetMondaiId
     *
     * @return int|null
     */
    private function insertGroupHeaderQuestion(int $examId, object $group, int $order, ?int $targetMondaiId = null): ?int
    {
        $title = trim((string)($group->tieu_de ?? ''));
        $fallback = trim((string)($group->ten_nhom ?? ''));
        $content = $title;

        $insertData = [
            'exam_id' => $examId,
            'type' => 'group_header',
            'content' => $content,
            'explanation' => $group->mo_ta ?? null,
            'points' => 0,
            'options_json' => json_encode([
                'source' => 'question_group',
                'group_id' => (int)($group->id ?? 0),
                'group_name' => $fallback,
                'file_url' => trim((string)($group->file_dinh_kem ?? '')) ?: null,
            ], JSON_UNESCAPED_UNICODE),
            'sort_order' => $order,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            if ($targetMondaiId) {
                $insertData['mondai_id'] = $targetMondaiId;
            }
        }

        $insertData = $this->schemaAndSectionService->withQuestionSectionCode($insertData, null);
        $insertData = $this->schemaAndSectionService->withQuestionParentId($insertData, null);

        $id = DB::table('table_center_exam_question')->insertGetId($insertData);
        $this->structureAndScoringService->recalculatePoints($examId);

        return $id;
    }

    /**
     * Resolve Mondai metadata for a random source.
     *
     * @param int $examId
     * @param int $sectionId
     * @param int|null $targetMondaiId
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function resolveRandomSourceMondaiPayload(int $examId, int $sectionId, ?int $targetMondaiId): array
    {
        if (!$targetMondaiId) {
            return [];
        }

        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return [];
        }

        $mondai = DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->where('section_id', $sectionId)
            ->where('id', $targetMondaiId)
            ->first();

        if (!$mondai) {
            throw ValidationException::withMessages([
                'target_mondai_id' => 'Mondai đang chọn không thuộc section cần cấu hình nguồn rút ngẫu nhiên.',
            ]);
        }

        return [
            'mondai_id' => (int)$mondai->id,
            'mondai_code' => $mondai->mondai_code,
            'mondai_name' => $mondai->mondai_name,
            'mondai_instructions' => $mondai->instructions,
            'mondai_question_count' => max(0, (int)($mondai->question_count ?? 0)),
            'mondai_points_per_question' => (float)($mondai->points_per_question ?? 0),
        ];
    }

    /**
     * Normalize and upsert one random source inside selection rules.
     *
     * @param array $selectionRules
     * @param array $sourcePayload
     * @param array $ruleOverrides
     * @param int $defaultRequestedTotal
     *
     * @return array
     */
    private function upsertRandomSectionSelectionSource(
        array $selectionRules,
        array $sourcePayload,
        array $ruleOverrides,
        int $defaultRequestedTotal
    ): array {
        $difficultyQuota = $ruleOverrides['difficulty_quota'] ?? null;
        $difficultyRatio = $ruleOverrides['difficulty_ratio'] ?? null;
        $sourceType = $sourcePayload['type'] ?? 'category';
        $requestedTotal = max(0, (int)($ruleOverrides['requested_total'] ?? ($sourcePayload['count'] ?? 0)));

        if ($requestedTotal <= 0) {
            $requestedTotal = max(1, $defaultRequestedTotal);
        }

        $source = [
            'type' => 'category',

            'category_id' => 0,

            'group_id' => 0,

            'group_name' => null,

            'count' => $requestedTotal,

            'requested_total' => $requestedTotal,

            'mondai_id' => max(0, (int)($sourcePayload['mondai_id'] ?? 0)),

            'mondai_code' => trim((string)($sourcePayload['mondai_code'] ?? '')) ?: null,

            'mondai_name' => trim((string)($sourcePayload['mondai_name'] ?? '')) ?: null,

            'mondai_instructions' => trim((string)($sourcePayload['mondai_instructions'] ?? '')) ?: null,

            'mondai_question_count' => max(0, (int)($sourcePayload['mondai_question_count'] ?? 0)),

            'mondai_points_per_question' => isset($sourcePayload['mondai_points_per_question'])
                ? (float)$sourcePayload['mondai_points_per_question']
                : null,
        ];

        if ('group' === $sourceType) {
            $source['type'] = 'group';
            $source['group_id'] = max(0, (int)($sourcePayload['group_id'] ?? 0));
            $source['group_name'] = trim((string)($sourcePayload['group_name'] ?? '')) ?: null;
        } else {
            $source['type'] = 'category';
            $source['category_id'] = max(0, (int)($sourcePayload['category_id'] ?? 0));
        }

        if (is_array($difficultyQuota) && array_sum(array_map('intval', $difficultyQuota)) > 0) {
            $source['difficulty_quota'] = [
                'de' => max(0, (int)($difficultyQuota['de'] ?? 0)),

                'trung_binh' => max(0, (int)($difficultyQuota['trung_binh'] ?? 0)),

                'kho' => max(0, (int)($difficultyQuota['kho'] ?? 0)),
            ];
        }

        $sources = collect($selectionRules['sources'] ?? [])

            ->filter(fn ($item) => is_array($item))

            ->values();

        if ((int)($source['mondai_id'] ?? 0) > 0) {
            $sources = $sources
                ->reject(fn (array $item) => 0 === (int)($item['mondai_id'] ?? 0) && $this->isSameRandomSelectionSource($item, $source))
                ->values();
        }

        $existingIndex = $sources->search(function (array $item) use ($source) {
            $type = $item['type'] ?? 'category';

            if ($type !== $source['type']) {
                return false;
            }

            if ((int)($item['mondai_id'] ?? 0) !== (int)($source['mondai_id'] ?? 0)) {
                return false;
            }

            if ('group' === $type) {
                return (int)($item['group_id'] ?? 0) === (int)($source['group_id'] ?? 0);
            }

            return (int)($item['category_id'] ?? 0) === (int)($source['category_id'] ?? 0);
        });

        if (false === $existingIndex) {
            $sources->push($source);
        } else {
            $sources->put((int)$existingIndex, array_merge($sources->get((int)$existingIndex), $source));
        }

        $normalizedSources = $sources->map(function (array $item) {
            $requestedTotal = max(0, (int)($item['requested_total'] ?? ($item['count'] ?? 0)));
            $item['type'] = ($item['type'] ?? 'category') === 'group' ? 'group' : 'category';
            $item['category_id'] = max(0, (int)($item['category_id'] ?? 0));
            $item['group_id'] = max(0, (int)($item['group_id'] ?? 0));
            $item['group_name'] = trim((string)($item['group_name'] ?? '')) ?: null;
            $item['count'] = $requestedTotal;
            $item['requested_total'] = $requestedTotal;
            $item['mondai_id'] = max(0, (int)($item['mondai_id'] ?? 0));
            $item['mondai_code'] = trim((string)($item['mondai_code'] ?? '')) ?: null;
            $item['mondai_name'] = trim((string)($item['mondai_name'] ?? '')) ?: null;
            $item['mondai_instructions'] = trim((string)($item['mondai_instructions'] ?? '')) ?: null;
            $item['mondai_question_count'] = max(0, (int)($item['mondai_question_count'] ?? 0));
            $item['mondai_points_per_question'] = isset($item['mondai_points_per_question'])
                ? (float)$item['mondai_points_per_question']
                : null;

            return $item;
        })->filter(function (array $item) {
            if (($item['type'] ?? 'category') === 'group') {
                return (int)($item['group_id'] ?? 0) > 0;
            }

            return (int)($item['category_id'] ?? 0) > 0;
        })->values()->all();

        $selectionRules['sources'] = $normalizedSources;
        $selectionRules['source_category_ids'] = collect($normalizedSources)

            ->filter(fn ($item) => ($item['type'] ?? 'category') === 'category')

            ->map(fn ($item) => (int)($item['category_id'] ?? 0))

            ->filter(fn ($id) => $id > 0)

            ->unique()

            ->values()

            ->all();

        $selectionRules['source_group_ids'] = collect($normalizedSources)

            ->filter(fn ($item) => ($item['type'] ?? 'category') === 'group')

            ->map(fn ($item) => (int)($item['group_id'] ?? 0))

            ->filter(fn ($id) => $id > 0)

            ->unique()

            ->values()

            ->all();

        $selectionRules['shuffle_questions'] = (bool)($ruleOverrides['shuffle_questions'] ?? ($selectionRules['shuffle_questions'] ?? true));
        $selectionRules['requested_total'] = collect($normalizedSources)

            ->sum(fn ($item) => max(0, (int)($item['requested_total'] ?? ($item['count'] ?? 0))));

        if (is_array($difficultyQuota) && array_sum(array_map('intval', $difficultyQuota)) > 0) {
            $selectionRules['difficulty_quota'] = [
                'de' => max(0, (int)($difficultyQuota['de'] ?? 0)),

                'trung_binh' => max(0, (int)($difficultyQuota['trung_binh'] ?? 0)),

                'kho' => max(0, (int)($difficultyQuota['kho'] ?? 0)),
            ];
        } elseif (array_key_exists('difficulty_quota', $ruleOverrides)) {
            unset($selectionRules['difficulty_quota']);
        }

        if (is_array($difficultyRatio) && array_sum(array_map('intval', $difficultyRatio)) > 0) {
            $selectionRules['difficulty_ratio'] = [
                'de' => max(0, (int)($difficultyRatio['de'] ?? 0)),

                'trung_binh' => max(0, (int)($difficultyRatio['trung_binh'] ?? 0)),

                'kho' => max(0, (int)($difficultyRatio['kho'] ?? 0)),
            ];
        } elseif (array_key_exists('difficulty_ratio', $ruleOverrides)) {
            unset($selectionRules['difficulty_ratio']);
        }

        return $selectionRules;
    }

    /**
     * Check whether two random source payloads point to the same source.
     *
     * @param array $left
     * @param array $right
     *
     * @return bool
     */
    private function isSameRandomSelectionSource(array $left, array $right): bool
    {
        return $this->sectionRulesService->isSameRandomSelectionSource($left, $right);
    }

    /**
     * Format question type names for display.
     *
     * @param array $types
     *
     * @return string
     */
    private function formatQuestionTypeNames(array $types): string
    {
        return $this->editorInventoryService->formatQuestionTypeNames($types);
    }

    /**
     * Format difficulty label for display.
     *
     * @param string|null $difficulty
     *
     * @return string
     */
    private function formatDifficultyLabel(?string $difficulty): string
    {
        return $this->editorInventoryService->formatDifficultyLabel($difficulty);
    }

    /**
     * Build concise preview text for a question bank import row.
     *
     * @param string|null $content
     *
     * @return string
     */
    private function buildQuestionBankImportPreviewText(?string $content): string
    {
        return $this->editorInventoryService->buildQuestionBankImportPreviewText($content);
    }

    /**
     * Calculate group import counts from the saved difficulty configuration.
     *
     * @param object $exam
     * @param string|null $sectionCode
     * @param int $requestedCount
     *
     * @return array
     */
    private function getGroupImportDifficultyQuota(object $exam, ?string $sectionCode, int $requestedCount): array
    {
        $weights = $this->structureAndScoringService->buildExamDifficultyRatio($exam);

        if ($sectionCode) {
            $section = DB::table('table_center_exam_section')
                ->where('exam_id', $exam->id)
                ->where('section_code', $sectionCode)
                ->first(['selection_rules_json']);
            $rules = json_decode((string)($section->selection_rules_json ?? '{}'), true) ?: [];

            foreach (['difficulty_quota', 'difficulty_ratio'] as $key) {
                $configured = $rules[$key] ?? [];

                if (is_array($configured) && array_sum(array_map('intval', $configured)) > 0) {
                    $weights = $configured;
                    break;
                }
            }
        }

        $weights = [
            'de' => max(0, (int)($weights['de'] ?? 0)),
            'trung_binh' => max(0, (int)($weights['trung_binh'] ?? 0)),
            'kho' => max(0, (int)($weights['kho'] ?? 0)),
        ];
        $totalWeight = array_sum($weights);

        if ($totalWeight <= 0) {
            return [];
        }

        $quota = [];
        $fractions = [];

        foreach ($weights as $level => $weight) {
            $exact = $requestedCount * $weight / $totalWeight;
            $quota[$level] = (int)floor($exact);
            $fractions[$level] = $exact - $quota[$level];
        }

        arsort($fractions);
        $remaining = $requestedCount - array_sum($quota);

        foreach (array_keys($fractions) as $level) {
            if ($remaining-- <= 0) {
                break;
            }

            $quota[$level]++;
        }

        return $quota;
    }
}

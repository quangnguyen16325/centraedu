<?php

namespace App\Services\Center;

use App\Repository\Center\ExamRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CenterExamEditorInventoryService
{
    private const MANUAL_BANK_TYPES = ['TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'TAI_FILE', 'GHI_AM', 'VIDEO', 'essay', 'short_answer', 'long_answer'];

    public function __construct(
        private readonly ExamRepository $examRepository,
        private readonly ?JftExamService $jftExamService = null
    ) {
    }

    /**
     * Build initial section payload for the editor.
     *
     * @param Collection $sections
     *
     * @return array
     */
    public function buildInitialEditSections(Collection $sections): array
    {
        $mondais = [];
        $legacyPoints = [];

        if ($sections->isNotEmpty()) {
            $mondais = $this->examRepository->getMondaisByExamId($sections->first()->exam_id);
            $legacyPoints = $this->jftExamService?->initialQuestionPoints((int)$sections->first()->exam_id) ?? [];
        }

        return $sections->map(function ($section) use ($mondais, $legacyPoints) {
            $sectionMondais = isset($mondais[$section->id]) ? $mondais[$section->id]->map(function ($mondai) use ($legacyPoints) {
                return [
                    'id' => $mondai->id,
                    'mondai_code' => $mondai->mondai_code,
                    'mondai_name' => $mondai->mondai_name,
                    'scoring_mode' => $mondai->scoring_mode,
                    'question_points' => json_decode($mondai->question_points_json ?? 'null', true) ?? ($legacyPoints[$mondai->id] ?? null),
                    'question_count' => (int)$mondai->question_count,
                    'points_per_question' => (float)$mondai->points_per_question,
                    'total_score' => (float)$mondai->total_score,
                    'instructions' => $mondai->instructions,
                ];
            })->values()->all() : [];

            return [
                'id' => $section->id,
                'section_code' => $section->section_code,
                'section_name' => $section->section_name,
                'skill_code' => $section->skill_code,
                'question_bucket' => $section->question_bucket,
                'question_count' => (int)$section->question_count,
                'pass_question_count' => (int)($section->pass_question_count ?? 0),
                'section_score' => (float)$section->section_score,
                'correct_points' => (isset($section->correct_points) && (float)$section->correct_points > 0) ? (float)$section->correct_points : null,
                'wrong_points' => isset($section->wrong_points) ? (float)$section->wrong_points : 0.0,
                'duration_minutes' => $section->duration_minutes,
                'prompt_language_code' => $section->prompt_language_code ?? null,
                'language_code' => $section->language_code,
                'question_types' => json_decode($section->question_types_json ?? '[]', true) ?: [],
                'instructions' => $section->instructions,
                'selection_rules' => $this->normalizeSelectionRulesForEditor($section->selection_rules_json ?? null),
                'mondais' => $sectionMondais,
            ];
        })->values()->all();
    }

    /**
     * Get recent bank questions for manual import.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentBankQuestions(int $limit = 200): Collection
    {
        return DB::table('table_center_question_bank')
            ->whereNull('parent_id')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get question groups for the import tab.
     *
     * @return Collection
     */
    public function getQuestionGroupsForImport(): Collection
    {
        return DB::table('table_center_question_group AS g')
            ->select(
                'g.*',
                DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) AS so_cau')
            )
            ->orderByDesc('g.created_at')
            ->get();
    }

    /**
     * Normalize section selection rules for the editor.
     *
     * @param string|null $selectionRulesJson
     *
     * @return array
     */
    public function normalizeSelectionRulesForEditor(?string $selectionRulesJson): array
    {
        $selectionRules = json_decode($selectionRulesJson ?? '[]', true) ?: [];

        if (!is_array($selectionRules)) {
            $selectionRules = [];
        }

        $sources = collect($selectionRules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source))
            ->values()
            ->map(function ($source) use ($selectionRules) {
                $requestedTotal = max(0, (int)($source['requested_total'] ?? ($source['count'] ?? ($selectionRules['requested_total'] ?? 0))));
                $mondaiPointsPerQuestion = $source['mondai_points_per_question'] ?? null;

                $source['type'] = ($source['type'] ?? 'category') === 'group' ? 'group' : 'category';
                $source['category_id'] = (int)($source['category_id'] ?? 0);
                $source['group_id'] = (int)($source['group_id'] ?? 0);
                $source['group_name'] = trim((string)($source['group_name'] ?? '')) ?: null;
                $source['mondai_id'] = max(0, (int)($source['mondai_id'] ?? 0));
                $source['mondai_code'] = trim((string)($source['mondai_code'] ?? '')) ?: null;
                $source['mondai_name'] = trim((string)($source['mondai_name'] ?? '')) ?: null;
                $source['mondai_instructions'] = trim((string)($source['mondai_instructions'] ?? '')) ?: null;
                $source['mondai_question_count'] = max(0, (int)($source['mondai_question_count'] ?? 0));
                $source['mondai_points_per_question'] = null !== $mondaiPointsPerQuestion && '' !== $mondaiPointsPerQuestion
                    ? (float)$mondaiPointsPerQuestion
                    : null;
                $source['count'] = $requestedTotal;
                $source['requested_total'] = $requestedTotal;

                return $source;
            })
            ->filter(function ($source) {
                if (($source['type'] ?? 'category') === 'group') {
                    return ($source['group_id'] ?? 0) > 0;
                }

                return ($source['category_id'] ?? 0) > 0;
            })
            ->values()
            ->all();

        if (empty($sources)) {
            $sourceCategoryIds = collect($selectionRules['source_category_ids'] ?? [])
                ->map(fn ($categoryId) => (int)$categoryId)
                ->filter(fn ($categoryId) => $categoryId > 0)
                ->values();

            if ($sourceCategoryIds->isNotEmpty()) {
                $requestedTotal = max(0, (int)($selectionRules['requested_total'] ?? 0));

                $sources = $sourceCategoryIds->map(function ($categoryId, $index) use ($requestedTotal, $selectionRules) {
                    return [
                        'type' => 'category',
                        'category_id' => $categoryId,
                        'mondai_id' => 0,
                        'mondai_code' => null,
                        'mondai_name' => null,
                        'mondai_instructions' => null,
                        'mondai_question_count' => 0,
                        'mondai_points_per_question' => null,
                        'count' => 0 === $index ? $requestedTotal : 0,
                        'requested_total' => 0 === $index ? $requestedTotal : 0,
                        'difficulty_quota' => 0 === $index ? ($selectionRules['difficulty_quota'] ?? null) : null,
                    ];
                })->values()->all();
            }

            $sourceGroupIds = collect($selectionRules['source_group_ids'] ?? [])
                ->map(fn ($groupId) => (int)$groupId)
                ->filter(fn ($groupId) => $groupId > 0)
                ->values();

            if ($sourceGroupIds->isNotEmpty()) {
                $requestedTotal = max(0, (int)($selectionRules['requested_total'] ?? 0));

                $sources = array_merge($sources, $sourceGroupIds->map(function ($groupId, $index) use ($requestedTotal, $selectionRules) {
                    return [
                        'type' => 'group',
                        'group_id' => $groupId,
                        'group_name' => null,
                        'mondai_id' => 0,
                        'mondai_code' => null,
                        'mondai_name' => null,
                        'mondai_instructions' => null,
                        'mondai_question_count' => 0,
                        'mondai_points_per_question' => null,
                        'count' => 0 === $index ? $requestedTotal : 0,
                        'requested_total' => 0 === $index ? $requestedTotal : 0,
                        'difficulty_quota' => 0 === $index ? ($selectionRules['difficulty_quota'] ?? null) : null,
                    ];
                })->values()->all());
            }
        }

        $selectionRules['sources'] = $sources;

        return $selectionRules;
    }

    /**
     * Build question bank category inventory for the editor.
     *
     * @param Collection $questionBankCategories
     * @param Collection $categoryQuestionInventory
     *
     * @return array
     */
    public function buildEditBankCategories(Collection $questionBankCategories, Collection $categoryQuestionInventory): array
    {
        $categoryQuestionInventoryByType = $this->getQuestionBankInventoryByType();

        return $questionBankCategories->map(function ($category) use ($categoryQuestionInventory, $categoryQuestionInventoryByType) {
            $stats = $categoryQuestionInventory->get($category->id);
            $countsByType = $categoryQuestionInventoryByType[$category->id] ?? [];
            $typedTotals = $this->sumInventoryCounts($countsByType);

            return [
                'id' => (int)$category->id,
                'ten' => $category->ten,
                'total' => $typedTotals['total'] > 0 ? $typedTotals['total'] : (int)($stats->total ?? 0),
                'easy' => $typedTotals['easy'] > 0 ? $typedTotals['easy'] : (int)($stats->easy ?? 0),
                'medium' => $typedTotals['medium'] > 0 ? $typedTotals['medium'] : (int)($stats->medium ?? 0),
                'hard' => $typedTotals['hard'] > 0 ? $typedTotals['hard'] : (int)($stats->hard ?? 0),
                'counts_by_type' => $countsByType,
            ];
        })->values()->all();
    }

    /**
     * Build question group inventory for the editor.
     *
     * @return array
     */
    public function buildEditQuestionGroups(): array
    {
        $questionGroupInventoryByType = $this->getQuestionGroupInventoryByType();

        return DB::table('table_center_question_group AS g')
            ->select(
                'g.id',
                'g.ten_nhom',
                'g.tieu_de',
                DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) AS total'),
                DB::raw("(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id AND do_kho = 'de') AS easy"),
                DB::raw("(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id AND do_kho = 'trung_binh') AS medium"),
                DB::raw("(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id AND do_kho = 'kho') AS hard")
            )
            ->orderByDesc('g.created_at')
            ->get()
            ->map(function ($group) use ($questionGroupInventoryByType) {
                $countsByType = $questionGroupInventoryByType[$group->id] ?? [];
                $typedTotals = $this->sumInventoryCounts($countsByType);

                return [
                    'id' => (int)$group->id,
                    'ten' => trim(strip_tags((string)($group->tieu_de ?: $group->ten_nhom))),
                    'total' => $typedTotals['total'] > 0 ? $typedTotals['total'] : (int)($group->total ?? 0),
                    'easy' => $typedTotals['easy'] > 0 ? $typedTotals['easy'] : (int)($group->easy ?? 0),
                    'medium' => $typedTotals['medium'] > 0 ? $typedTotals['medium'] : (int)($group->medium ?? 0),
                    'hard' => $typedTotals['hard'] > 0 ? $typedTotals['hard'] : (int)($group->hard ?? 0),
                    'counts_by_type' => $countsByType,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Build section source summaries for the detail screen.
     *
     * @param array $initialEditSections
     * @param array $editBankCategories
     * @param array $editQuestionGroups
     *
     * @return Collection
     */
    public function buildRandomSectionSummaries(array $initialEditSections, array $editBankCategories, array $editQuestionGroups): Collection
    {
        $bankCategoryNameMap = collect($editBankCategories)->pluck('ten', 'id')->all();
        $questionGroupNameMap = collect($editQuestionGroups)->pluck('ten', 'id')->all();

        return collect($initialEditSections)
            ->map(function ($section) use ($bankCategoryNameMap, $questionGroupNameMap) {
                $rules = is_array($section['selection_rules'] ?? null) ? $section['selection_rules'] : [];
                $sources = collect($rules['sources'] ?? [])
                    ->map(function ($source) use ($bankCategoryNameMap, $questionGroupNameMap) {
                        $type = ($source['type'] ?? 'category') === 'group' ? 'group' : 'category';
                        $categoryId = (int)($source['category_id'] ?? 0);
                        $groupId = (int)($source['group_id'] ?? 0);

                        return [
                            'type' => $type,
                            'category_id' => $categoryId,
                            'category_name' => $bankCategoryNameMap[$categoryId] ?? ('Danh mục #' . $categoryId),
                            'group_id' => $groupId,
                            'group_name' => $source['group_name'] ?? ($questionGroupNameMap[$groupId] ?? ('Nhóm #' . $groupId)),
                            'count' => max(0, (int)($source['count'] ?? 0)),
                        ];
                    })
                    ->filter(fn ($source) => (($source['type'] ?? 'category') === 'group' ? $source['group_id'] > 0 : $source['category_id'] > 0))
                    ->values()
                    ->all();

                return [
                    'section_code' => $section['section_code'] ?? '',
                    'section_name' => $section['section_name'] ?? '',
                    'question_bucket' => $section['question_bucket'] ?? 'objective',
                    'question_count' => (int)($section['question_count'] ?? 0),
                    'question_types_text' => $this->formatQuestionTypeNames($section['question_types'] ?? []),
                    'sources' => $sources,
                    'source_total' => collect($sources)->sum('count'),
                ];
            })
            ->filter(fn ($section) => !empty($section['section_code']))
            ->values();
    }

    /**
     * Build concise preview text for a question bank import row.
     *
     * @param string|null $content
     *
     * @return string
     */
    public function buildQuestionBankImportPreviewText(?string $content): string
    {
        $plainText = html_entity_decode((string)$content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainText = str_replace("\xc2\xa0", ' ', $plainText);
        $plainText = trim(strip_tags($plainText));
        $plainText = preg_replace('/\s+/u', ' ', $plainText) ?? $plainText;

        if ('' === $plainText) {
            return 'Câu hỏi này không có phần văn bản xem nhanh.';
        }

        return Str::limit($plainText, 220);
    }

    /**
     * Format question type names.
     *
     * @param array $types
     *
     * @return string
     */
    public function formatQuestionTypeNames(array $types): string
    {
        $questionTypeDisplayNames = [
            'CHON_MOT' => '1 đáp án đúng',
            'CHON_NHIEU' => 'Nhiều đáp án đúng',
            'DUNG_SAI' => 'Đúng / Sai',
            'NOI' => 'Câu hỏi nối',
            'DIEN_KHYET' => 'Điền chỗ trống',
            'KEO_THA' => 'Kéo thả',
            'KEO_THA_CHU' => 'Sắp xếp câu / từ',
            'CHON_TU_DROP' => 'Chọn từ dropdown',
            'VUNG_NONG' => 'Hotspot',
            'CHON_HINH_ANH' => 'Chọn hình ảnh',
            'AUDIO_CHON_TRANH' => 'Nghe audio chọn tranh',
            'AUDIO_TRAC_NGHIEM' => 'Nghe audio chọn câu trắc nghiệm',
            'DOC_DOAN_TRAC_NGHIEM' => 'Đọc đoạn văn + trắc nghiệm',
            'TL_NGAN' => 'Tự luận ngắn',
            'TL_DAI' => 'Tự luận dài',
            'DICH_CAU' => 'Dịch câu',
            'DICH_DOAN' => 'Dịch đoạn',
            'VIET_LAI_CAU' => 'Viết lại câu',
            'TAI_FILE' => 'Tải file',
            'GHI_AM' => 'Ghi âm',
        ];

        return collect($types)
            ->map(function ($type) use ($questionTypeDisplayNames) {
                $code = strtoupper(trim((string)$type));

                return $questionTypeDisplayNames[$code] ?? $code;
            })
            ->filter()
            ->implode(', ');
    }

    /**
     * Format difficulty label for display.
     *
     * @param string|null $difficulty
     *
     * @return string
     */
    public function formatDifficultyLabel(?string $difficulty): string
    {
        $normalized = trim((string)$difficulty);

        return [
            'de' => 'Dễ',
            'trung_binh' => 'Trung bình',
            'kho' => 'Khó',
        ][$normalized] ?? $normalized;
    }

    /**
     * Get question bank inventory grouped by type.
     *
     * @return array
     */
    private function getQuestionBankInventoryByType(): array
    {
        return DB::table('table_center_question_bank AS qb')
            ->select(
                'qb.category_id',
                'qb.loai',
                DB::raw('COUNT(*) AS total'),
                DB::raw("SUM(CASE WHEN qb.do_kho = 'de' THEN 1 ELSE 0 END) AS easy"),
                DB::raw("SUM(CASE WHEN qb.do_kho = 'trung_binh' THEN 1 ELSE 0 END) AS medium"),
                DB::raw("SUM(CASE WHEN qb.do_kho = 'kho' THEN 1 ELSE 0 END) AS hard")
            )
            ->whereNotNull('qb.category_id')
            ->whereNull('qb.parent_id')
            ->groupBy('qb.category_id', 'qb.loai')
            ->get()
            ->groupBy('category_id')
            ->map(fn (Collection $rows) => $this->mapInventoryRowsByType($rows, 'loai'))
            ->all();
    }

    /**
     * Get question group inventory grouped by type.
     *
     * @return array
     */
    private function getQuestionGroupInventoryByType(): array
    {
        return DB::table('table_center_question_group_item AS gi')
            ->select(
                'gi.group_id',
                'gi.loai_cau_hoi',
                DB::raw('COUNT(*) AS total'),
                DB::raw("SUM(CASE WHEN gi.do_kho = 'de' THEN 1 ELSE 0 END) AS easy"),
                DB::raw("SUM(CASE WHEN gi.do_kho = 'trung_binh' THEN 1 ELSE 0 END) AS medium"),
                DB::raw("SUM(CASE WHEN gi.do_kho = 'kho' THEN 1 ELSE 0 END) AS hard")
            )
            ->groupBy('gi.group_id', 'gi.loai_cau_hoi')
            ->get()
            ->groupBy('group_id')
            ->map(fn (Collection $rows) => $this->mapInventoryRowsByType($rows, 'loai_cau_hoi'))
            ->all();
    }

    /**
     * Map inventory rows by type.
     *
     * @param Collection $rows
     * @param string $typeField
     *
     * @return array
     */
    private function mapInventoryRowsByType(Collection $rows, string $typeField): array
    {
        return $rows->mapWithKeys(function ($row) use ($typeField) {
            $type = strtoupper(trim((string)($row->{$typeField} ?? '')));

            return [
                $type => [
                    'total' => (int)($row->total ?? 0),
                    'easy' => (int)($row->easy ?? 0),
                    'medium' => (int)($row->medium ?? 0),
                    'hard' => (int)($row->hard ?? 0),
                ],
            ];
        })->all();
    }

    /**
     * Sum inventory counts.
     *
     * @param array $countsByType
     *
     * @return array
     */
    private function sumInventoryCounts(array $countsByType): array
    {
        return [
            'total' => (int)collect($countsByType)->sum('total'),
            'easy' => (int)collect($countsByType)->sum('easy'),
            'medium' => (int)collect($countsByType)->sum('medium'),
            'hard' => (int)collect($countsByType)->sum('hard'),
        ];
    }
}

<?php

namespace App\Handler\Center\DanhMuc;

use App\Constants\CenterExamPublicationConstants;
use App\Repository\Center\CenterExamPublicationRepository;
use App\Validators\Request\CenterExamPublicationValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DanhMucHandler
{
    public function __construct(
        private readonly CenterExamPublicationRepository $publicationRepository,
        private readonly CenterExamPublicationValidator $publicationValidator
    ) {
    }

    private string $table = 'table_center_category';

    /**
     * Get category index data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        $this->ensureExamRoundRootCategory();

        $typeLabels = $this->getTypeLabels();
        $typeIcons = $this->getTypeIcons();
        $allCategories = DB::table($this->table)->orderBy('id', 'desc')->get();
        $parentCategories = $this->attachDisplayTypeMeta($this->attachTreeMeta($allCategories));

        $publicationSiteFilter = $this->publicationValidator->siteFilter($request);
        $query = $this->publicationRepository->filterCategories(DB::table($this->table), $publicationSiteFilter);

        $search = $request->input('search', $request->input('q'));
        
        if (!empty($search)) {
            $query->where('ten', 'LIKE', '%' . $search . '%');
        }

        if ($request->filled('loai')) {
            $selectedType = (string) $request->input('loai');
            $typeCategoryIds = $parentCategories
                ->filter(fn ($category) => ($category->display_loai ?? $category->loai) === $selectedType)
                ->pluck('id')
                ->all();

            $query->whereIn('id', $typeCategoryIds);
        }

        if (in_array((string) $request->input('is_active'), ['0', '1'], true)) {
            $query->where('is_active', (int) $request->input('is_active'));
        }

        if ($request->filled('category_id')) {
            $childrenByParent = $allCategories->groupBy(fn ($category) => (int) $category->parent_id);
            $categoryIds = [];
            $pendingIds = [(int) $request->input('category_id')];

            while ($pendingIds) {
                $categoryId = array_shift($pendingIds);

                if (isset($categoryIds[$categoryId])) {
                    continue;
                }

                $categoryIds[$categoryId] = true;

                foreach ($childrenByParent->get($categoryId, collect()) as $child) {
                    $pendingIds[] = (int) $child->id;
                }
            }

            $query->whereIn('id', array_keys($categoryIds));
        }

        if ($request->filled('from')) {
            $query->where('created_at', '>=', $request->from . ' 00:00:00');
        }

        if ($request->filled('to')) {
            $query->where('created_at', '<=', $request->to . ' 23:59:59');
        }

        match ($request->get('sort', 'newest')) {
            'oldest' => $query->orderBy('id', 'asc'),
            'name' => $query->orderBy('ten', 'asc'),
            default => $query->orderBy('id', 'desc'),
        };

        $query->orderBy('thu_tu')->orderBy('ten');

        $categories = $this->attachDisplayTypeMeta($this->attachTreeMeta($query->get()));
        $displayTypesById = $parentCategories->keyBy('id');

        foreach ($categories as $category) {
            $category->display_loai = $displayTypesById->get($category->id)?->display_loai
                ?? $category->display_loai;
        }

        $categories = $this->attachRelatedCounts($categories);
        $sitesByCategory = $this->publicationRepository->sitesByCategory($categories->pluck('id')->all());

        foreach ($categories as $category) {
            $category->is_publication_round = 'dot_thi' === $category->display_loai && !$this->isExamRoundRoot($category);
            $category->publication_sites = $sitesByCategory[$category->id] ?? [];
            $category->publication_badges = array_intersect_key(CenterExamPublicationConstants::SITES, array_flip($category->publication_sites));
        }

        $grouped = $this->buildGroupedTrees($categories, array_keys($typeLabels));
        $parentOptions = $this->buildGroupedTrees($parentCategories, array_keys($typeLabels))
            ->flatten(1)
            ->filter(fn ($category) => empty($category->is_virtual))
            ->values();

        $totalExams = DB::table('table_center_exam')->whereNotNull('category_id')->count();

        $stats = [
            'total_categories' => $categories->count(),
            'active_categories' => $categories->where('is_active', 1)->count(),
            'total_related_items' => $categories->sum('related_count'),
            'total_exams' => $totalExams,
            'by_type' => $categories->groupBy('loai')->keys()->toArray(),
        ];

        $statCards = [
            ['icon' => 'fa-folder-open', 'count' => $stats['total_categories'], 'label' => 'Tổng danh mục', 'type' => 'primary'],
            ['icon' => 'fa-check-circle', 'count' => $stats['active_categories'], 'label' => 'Công khai', 'type' => 'success'],
            ['icon' => 'fa-file-text-o', 'count' => $totalExams, 'label' => 'Đề thi thuộc danh mục', 'type' => 'info'],
            ['icon' => 'fa-cubes', 'count' => $stats['total_related_items'], 'label' => 'Tổng mục liên kết', 'type' => 'purple'],
        ];

        $typeSelectOptions = [];
        
        foreach ($typeLabels as $key => $label) {
            if ('cau_hoi' === $key) {
                continue;
            }
            $typeSelectOptions[] = [
                'value' => (string) $key,
                'label' => $label,
                'title' => $label,
            ];
        }

        $typeSelectOptions[] = [
            'value' => 'cauhoi',
            'label' => 'Câu hỏi',
            'title' => 'Câu hỏi',
        ];

        $filterTypeOptions = [];
        
        foreach ($typeLabels as $key => $label) {
            $filterTypeOptions[] = [
                'value' => (string) $key,
                'label' => $label,
                'title' => $label,
            ];
        }

        $sortOptions = [
            ['value' => 'newest', 'label' => 'Mới nhất trước'],
            ['value' => 'oldest', 'label' => 'Cũ nhất trước'],
            ['value' => 'name', 'label' => 'A → Z'],
        ];

        $activeSelectOptions = [
            ['value' => '1', 'label' => 'Công khai'],
            ['value' => '0', 'label' => 'Cá nhân'],
        ];

        $filterCategoryOptions = [];
        $parentSelectOptions = [];
        $selectableTypes = array_column($typeSelectOptions, 'value');
        
        foreach ($parentOptions as $parentOption) {
            $groupLabel = $typeLabels[$parentOption->display_loai ?? $parentOption->loai] ?? $parentOption->loai;
            $parentLabel = (string) $parentOption->tree_label;
            $optionLabel = $parentLabel === $groupLabel ? $parentLabel : $groupLabel . ' / ' . $parentLabel;

            $filterCategoryOptions[] = [
                'value' => (string) $parentOption->id,
                'label' => (string) $parentOption->ten,
                'title' => (string) $parentOption->lineage,
                'keywords' => $parentOption->lineage . ' ' . $groupLabel,
                'attributes' => [
                    'data-type' => (string) ($parentOption->display_loai ?? $parentOption->loai),
                    'data-keywords' => $parentOption->lineage . ' ' . $groupLabel,
                ],
            ];

            $parentType = ($parentOption->display_loai ?? null) === 'dot_thi'
                ? 'dot_thi'
                : (string) $parentOption->loai;

            if (!in_array($parentType, $selectableTypes, true)) {
                continue;
            }

            $parentSelectOptions[] = [
                'value' => (string) $parentOption->id,
                'label' => $optionLabel,
                'title' => $parentLabel,
                'keywords' => $parentLabel . ' ' . $groupLabel,
                'attributes' => [
                    'data-type' => $parentType,
                    'data-keywords' => $parentLabel . ' ' . $groupLabel,
                ],
            ];
        }

        $defaultType = old('loai', (string) $request->input('loai', 'chuong_trinh'));
        
        if ('cau_hoi' === $defaultType) {
            $defaultType = 'cauhoi';
        } elseif ('de_thi' === $defaultType) {
            $defaultType = 'dot_thi';
        }

        $publicationSiteOptions = CenterExamPublicationConstants::SITES;
        $publicationSiteFilterOptions = [];

        foreach ($publicationSiteOptions as $value => $label) {
            $publicationSiteFilterOptions[] = ['value' => $value, 'label' => $label];
        }

        return compact(
            'publicationSiteOptions',
            'publicationSiteFilterOptions',
            'publicationSiteFilter',
            'categories',
            'grouped',
            'parentOptions',
            'stats',
            'statCards',
            'typeLabels',
            'typeIcons',
            'typeSelectOptions',
            'filterTypeOptions',
            'filterCategoryOptions',
            'sortOptions',
            'activeSelectOptions',
            'parentSelectOptions',
            'defaultType'
        );
    }

    /**
     * Store a category.
     *
     * @param array $data
     *
     * @throws Exception
     *
     * @return int
     */
    public function store(array $data): int
    {
        $publicationData = ['publication_sites' => $data['publication_sites'] ?? []];
        unset($data['publication_sites']);
        $inputType = (string)($data['loai'] ?? 'general');
        $loai = 'dot_thi' === $inputType ? 'de_thi' : $inputType;
        $parent = $this->resolveParentCategory(
            isset($data['parent_id']) ? (int)$data['parent_id'] : null,
            $inputType
        );
        $slug = $this->makeSlugUnique((string)$data['ten'], $loai);

        if ('de_thi' === $loai && !$parent && 'dot-thi' !== $slug) {
            $roundRoot = DB::table($this->table)
                ->where('loai', 'de_thi')
                ->where(function ($query) {
                    $query->where('slug', 'dot-thi')
                        ->orWhere('ten', 'Đợt thi');
                })
                ->orderBy('id')
                ->first();

            if (!$roundRoot) {
                $rootId = DB::table($this->table)->insertGetId([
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

                $roundRoot = (object)['id' => $rootId];
            }

            $parent = $roundRoot;
        }

        $data['slug'] = $slug;
        $data['loai'] = $loai;
        $data['parent_id'] = $parent?->id;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $sites = 'de_thi' === $loai && $parent ? $this->publicationValidator->validate($publicationData) : [];

        return $this->publicationRepository->saveCategory(null, $data, $sites);
    }

    /**
     * Update a category.
     *
     * @param int $id
     * @param array $data
     *
     * @throws Exception
     *
     * @return void
     */
    public function update(int $id, array $data): void
    {
        $publicationData = array_key_exists('publication_sites', $data) ? ['publication_sites' => $data['publication_sites']] : null;
        unset($data['publication_sites']);
        $category = DB::table($this->table)->where('id', $id)->first();

        if (!$category) {
            throw new Exception('Không tìm thấy danh mục.');
        }

        $inputType = (string)($data['loai'] ?? $category->loai);
        $loai = 'dot_thi' === $inputType ? 'de_thi' : $inputType;
        $parent = $this->resolveParentCategory(
            isset($data['parent_id']) ? (int)$data['parent_id'] : null,
            $inputType
        );

        $ancestor = $parent;
        $visited = [];

        while ($ancestor) {
            if ((int) $ancestor->id === $id) {
                throw new Exception('Danh mục cha không thể là chính danh mục này hoặc danh mục con của nó.');
            }

            if (isset($visited[$ancestor->id])) {
                throw new Exception('Cấu trúc danh mục cha không hợp lệ.');
            }

            $visited[$ancestor->id] = true;
            $ancestor = $ancestor->parent_id
                ? DB::table($this->table)->where('id', $ancestor->parent_id)->first()
                : null;
        }

        $slug = $this->makeSlugUnique((string)($category->slug ?: $data['ten']), $loai, $id);

        $data['slug'] = $slug;
        $data['loai'] = $loai;
        $data['parent_id'] = $parent?->id;
        $data['updated_at'] = now();

        $sites = null === $publicationData ? null : ('de_thi' === $loai && $parent ? $this->publicationValidator->validate($publicationData) : []);
        $this->publicationRepository->saveCategory($id, $data, $sites);
    }

    /**
     * Delete a category.
     *
     * @param int $id
     *
     * @throws Exception
     *
     * @return void
     */
    public function destroy(int $id): void
    {
        $category = DB::table($this->table)->where('id', $id)->first();

        if (!$category) {
            throw new Exception('Không tìm thấy danh mục.');
        }

        if (DB::table($this->table)->where('parent_id', $id)->exists()) {
            throw new Exception('Không thể xóa danh mục đang có danh mục con.');
        }

        $relatedCount = $this->getRelatedCountForCategory($id, (string)$category->loai);
        $examCount = DB::table('table_center_exam')->where('category_id', $id)->count();

        if ($relatedCount > 0 || $examCount > 0) {
            $countMsg = $examCount > 0 ? "còn {$examCount} đề thi." : 'đang được sử dụng.';

            throw new Exception('Không thể xóa danh mục ' . $countMsg);
        }

        DB::table($this->table)->where('id', $id)->delete();
    }

    /**
     * Toggle category status.
     *
     * @param int $id
     *
     * @throws Exception
     *
     * @return void
     */
    public function toggleStatus(int $id): void
    {
        $category = DB::table($this->table)->where('id', $id)->first();

        if (!$category) {
            throw new Exception('Không tìm thấy danh mục.');
        }

        DB::table($this->table)
            ->where('id', $id)
            ->update([
                'is_active' => $category->is_active ? 0 : 1,
                'updated_at' => now(),
            ]);
    }

    /**
     * Generate a unique slug for a category.
     *
     * @param string $slugInput
     * @param string $loai
     * @param int|null $ignoreId
     *
     * @return string
     */
    private function makeSlugUnique(string $slugInput, string $loai, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($slugInput);

        if (empty($baseSlug)) {
            $baseSlug = 'danh-muc';
        }

        $uniqueSlug = $baseSlug;
        $counter = 1;

        while (
            DB::table($this->table)
                ->where('slug', $uniqueSlug)
                ->where('loai', $loai)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $uniqueSlug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $uniqueSlug;
    }

    /**
     * Get category type labels.
     *
     * @return array
     */
    private function getTypeLabels(): array
    {
        return [
            'chuong_trinh' => 'Chương trình',
            'mon_hoc' => 'Môn học',
            'khoa_hoc' => 'Khóa học',
            'dot_thi' => 'Đợt thi',
            'de_thi' => 'Đề thi',
            'cau_hoi' => 'Câu hỏi',
            'video' => 'Video',
            'tai_lieu' => 'Tài liệu',
            'scorm' => 'Scorm',
            'xapi' => 'xAPI',
            'program_line' => 'Loại chương trình',
            'general' => 'Chung',
        ];
    }

    /**
     * Get category type icons.
     *
     * @return array
     */
    private function getTypeIcons(): array
    {
        return [
            'chuong_trinh' => '🏗️',
            'mon_hoc' => '📚',
            'khoa_hoc' => '🎓',
            'dot_thi' => '🗂️',
            'de_thi' => '📝',
            'cau_hoi' => '❓',
            'video' => '🎥',
            'tai_lieu' => '📄',
            'scorm' => '🧩',
            'xapi' => '⚡',
            'program_line' => '🏷️',
            'general' => '⚙️',
        ];
    }

    /**
     * Attach related counts to categories.
     *
     * @param Collection $categories
     *
     * @return Collection
     */
    private function attachRelatedCounts(Collection $categories): Collection
    {
        $countMaps = $this->buildRelatedCountMaps();
        $typeMeta = $this->getTypeCountMeta();
        $typeLabels = $this->getTypeLabels();
        $examCounts = $this->getGroupedCounts('table_center_exam');

        foreach ($categories as $category) {
            $meta = $typeMeta[$category->loai] ?? [
                'label' => 'mục',
                'supports_count' => true,
            ];

            $category->exam_count = $examCounts[$category->id] ?? 0;
            $category->related_count = $countMaps[$category->loai][$category->id] ?? 0;
            $category->related_count_label = $meta['label'];
            $category->supports_related_count = $meta['supports_count'];
            $category->can_delete = (!$category->supports_related_count || 0 === $category->related_count) && 0 === $category->exam_count;
            $category->created_at_formatted = !empty($category->created_at) ? date('d/m/Y H:i', strtotime($category->created_at)) : '—';
            $displayType = $category->display_loai ?? $category->loai;
            $typeText = $typeLabels[$displayType] ?? ($typeLabels[$category->loai] ?? ucfirst($category->loai));
            $category->type_full_label = 'Danh mục ' . $typeText;
        }

        return $categories;
    }

    /**
     * Attach tree metadata to categories.
     *
     * @param Collection $categories
     *
     * @return Collection
     */
    private function attachTreeMeta(Collection $categories): Collection
    {
        $categoriesById = $categories->keyBy('id');

        foreach ($categories as $category) {
            $ancestors = $this->getAncestors((int)$category->id, $categoriesById);
            $parent = !empty($category->parent_id) ? $categoriesById->get($category->parent_id) : null;

            $category->depth = count($ancestors);
            $category->parent_name = $parent->ten ?? null;
            $category->tree_label = str_repeat('— ', $category->depth) . $category->ten;
            $category->lineage = collect($ancestors)
                ->pluck('ten')
                ->push($category->ten)
                ->implode(' / ');
        }

        return $categories;
    }

    /**
     * Attach display grouping metadata.
     *
     * @param Collection $categories
     *
     * @return Collection
     */
    private function attachDisplayTypeMeta(Collection $categories): Collection
    {
        $questionCategoryTypes = $this->getQuestionCategoryTypes();
        $questionTypeLabels = $this->getQuestionCategoryTypeLabels();
        $categoriesById = $categories->keyBy('id');

        foreach ($categories as $category) {
            $category->source_loai = $category->loai;
            $category->source_loai_label = $questionTypeLabels[$category->loai] ?? null;
            $category->display_loai = $this->isExamRoundCategory($category, $categoriesById)
                ? 'dot_thi'
                : (
                    in_array($category->loai, $questionCategoryTypes, true)
                        ? 'cau_hoi'
                        : $category->loai
                );
        }

        return $categories->map(function (object $category) use ($categoriesById, $questionCategoryTypes) {
            if (($category->display_loai ?? $category->loai) === 'dot_thi') {
                if ($this->isExamRoundRoot($category)) {
                    $category->parent_name = null;
                    $category->tree_label = $category->ten;
                    $category->lineage = $category->ten;
                }

                return $category;
            }

            if (($category->display_loai ?? $category->loai) !== 'cau_hoi') {
                return $category;
            }

            $category->depth = (int)($category->depth ?? 0) + 1;

            if (empty($category->parent_id)) {
                $category->parent_name = 'Câu hỏi';
                $category->tree_label = '— ' . $category->ten;
                $category->lineage = 'Câu hỏi / ' . $category->ten;

                return $category;
            }

            $parent = $categoriesById->get($category->parent_id);

            if ($parent && in_array((string)($parent->loai ?? ''), $questionCategoryTypes, true)) {
                $category->tree_label = '— ' . ($category->tree_label ?? $category->ten);
                $category->lineage = 'Câu hỏi / ' . ($category->lineage ?? $category->ten);

                return $category;
            }

            $category->parent_name = 'Câu hỏi';
            $category->tree_label = '— ' . $category->ten;
            $category->lineage = 'Câu hỏi / ' . $category->ten;

            return $category;
        });
    }

    /**
     * Build grouped category trees.
     *
     * @param Collection $categories
     * @param array $types
     *
     * @return Collection
     */
    private function buildGroupedTrees(Collection $categories, array $types): Collection
    {
        return collect($types)->mapWithKeys(function (string $type) use ($categories) {
            $items = $categories
                ->filter(fn ($category) => ($category->display_loai ?? $category->loai) === $type)
                ->values();

            if ('cau_hoi' === $type) {
                return [
                    $type => $this->buildQuestionCategoryTree($items),
                ];
            }

            if ('dot_thi' === $type) {
                $items = $items->sortBy(function (object $category): array {
                    $name = (string)($category->ten ?? '');
                    $slug = (string)($category->slug ?? '');
                    $isRoundRoot = 'dot-thi' === $slug || 'Đợt thi' === $name;
                    preg_match('/(?:đợt|dot|round|mùa|mua|season)\s*([0-9]+)/iu', $name, $matches);
                    $roundNumber = max(0, (int)($matches[1] ?? 0));

                    return [
                        $isRoundRoot ? 0 : 1,
                        $roundNumber > 0 ? 0 : 1,
                        $roundNumber > 0 ? $roundNumber : 9999,
                        (int)($category->thu_tu ?? 0),
                        $name,
                    ];
                })->values();
            }

            return [
                $type => $this->flattenCategoryTree($items),
            ];
        });
    }

    /**
     * Build the virtual root tree for question categories.
     *
     * @param Collection $categories
     *
     * @return Collection
     */
    private function buildQuestionCategoryTree(Collection $categories): Collection
    {
        if ($categories->isEmpty()) {
            return collect();
        }

        $items = $this->flattenCategoryTree($categories)->values();
        $root = (object)[
            'id' => 'virtual-question-root',
            'parent_id' => null,
            'loai' => 'cau_hoi',
            'display_loai' => 'cau_hoi',
            'source_loai' => 'cau_hoi',
            'source_loai_label' => null,
            'ten' => 'Câu hỏi',
            'slug' => 'cau-hoi',
            'icon' => '❓',
            'mo_ta' => 'Nhóm danh mục nguồn dùng cho đề thi và ngân hàng câu hỏi.',
            'is_active' => 1,
            'created_at' => null,
            'updated_at' => null,
            'depth' => 0,
            'parent_name' => null,
            'tree_label' => 'Câu hỏi',
            'lineage' => 'Câu hỏi',
            'related_count' => $items->sum(fn ($category) => (int)($category->related_count ?? 0)),
            'related_count_label' => 'câu hỏi',
            'supports_related_count' => true,
            'can_delete' => false,
            'is_virtual' => true,
        ];

        return collect([$root])->merge($items);
    }

    /**
     * Flatten a category tree.
     *
     * @param Collection $categories
     *
     * @return Collection
     */
    private function flattenCategoryTree(Collection $categories): Collection
    {
        $byParent = $categories->groupBy(function (object $category) {
            return (string)($category->parent_id ?: 0);
        });
        $ordered = collect();
        $visited = [];

        $walk = function (string $parentKey) use (&$walk, $byParent, $ordered, &$visited): void {
            foreach ($byParent->get($parentKey, collect()) as $category) {
                if (isset($visited[$category->id])) {
                    continue;
                }

                $visited[$category->id] = true;
                $ordered->push($category);
                $walk((string)$category->id);
            }
        };

        $walk('0');

        foreach ($categories as $category) {
            if (isset($visited[$category->id])) {
                continue;
            }

            $visited[$category->id] = true;
            $ordered->push($category);
            $walk((string)$category->id);
        }

        return $ordered;
    }

    /**
     * Resolve parent category.
     *
     * @param int|null $parentId
     * @param string $type
     *
     * @throws Exception
     *
     * @return object|null
     */
    private function resolveParentCategory(?int $parentId, string $type): ?object
    {
        if ('dot_thi' === $type) {
            $type = 'de_thi';
        }

        if (empty($parentId)) {
            return null;
        }

        $parent = DB::table($this->table)->where('id', $parentId)->first();

        if (!$parent) {
            throw new Exception('Danh mục cha không tồn tại.');
        }

        if (($parent->loai ?? null) !== $type) {
            throw new Exception('Danh mục cha phải cùng loại với danh mục con.');
        }

        return $parent;
    }

    /**
     * Ensure the exam round root category exists and collect round nodes under it.
     *
     * @return void
     */
    private function ensureExamRoundRootCategory(): void
    {
        $roundRoot = DB::table($this->table)
            ->where('loai', 'de_thi')
            ->where(function ($query) {
                $query->where('slug', 'dot-thi')
                    ->orWhere('ten', 'Đợt thi');
            })
            ->orderBy('id')
            ->first();

        if (!$roundRoot) {
            $rootId = DB::table($this->table)->insertGetId([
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

            $roundRoot = (object)['id' => $rootId];
        }

        DB::table($this->table)
            ->where('loai', 'de_thi')
            ->whereNull('parent_id')
            ->where('id', '<>', (int)$roundRoot->id)
            ->orderBy('id')
            ->get(['id', 'ten'])
            ->each(function (object $category) use ($roundRoot): void {
                if (!preg_match('/(?:đợt|dot|round|mùa|mua|season)\s*([0-9]+)/iu', (string)($category->ten ?? ''))) {
                    return;
                }

                DB::table($this->table)
                    ->where('id', $category->id)
                    ->update([
                        'parent_id' => (int)$roundRoot->id,
                        'updated_at' => now(),
                    ]);
            });
    }

    /**
     * Get category ancestors.
     *
     * @param int $categoryId
     * @param Collection $categoriesById
     *
     * @return array
     */
    private function getAncestors(int $categoryId, Collection $categoriesById): array
    {
        $ancestors = [];
        $seen = [];
        $current = $categoriesById->get($categoryId);

        while ($current && !empty($current->parent_id)) {
            if (isset($seen[$current->parent_id])) {
                break;
            }

            $seen[$current->parent_id] = true;
            $parent = $categoriesById->get($current->parent_id);

            if (!$parent) {
                break;
            }

            array_unshift($ancestors, $parent);
            $current = $parent;
        }

        return $ancestors;
    }

    /**
     * Build related count maps.
     *
     * @return array<string, array<int, int>>
     */
    private function buildRelatedCountMaps(): array
    {
        $questionCounts = $this->getGroupedCounts('table_center_question_bank');
        $examCounts = $this->getGroupedCounts('table_center_exam');

        return [
            'chuong_trinh' => $this->getGroupedCounts('table_center_program'),
            'mon_hoc' => $this->getGroupedCounts('table_center_monhoc'),
            'khoa_hoc' => $this->getGroupedCounts('table_center_khoa_hoc'),
            'dot_thi' => $examCounts,
            'de_thi' => $examCounts,
            'cau_hoi' => $questionCounts,
            'dethi' => $questionCounts,
            'monhoc' => $questionCounts,
            'tailieu' => $questionCounts,
            'baigiang' => $questionCounts,
            'cauhoi' => $questionCounts,
            'video' => $this->getGroupedCounts('table_center_baigiang', ['loai' => 'video']),
            'tai_lieu' => $this->getGroupedCounts('table_center_tailieu'),
            'scorm' => $this->getGroupedCounts('table_center_baigiang', ['loai' => 'scorm']),
            'xapi' => $this->getGroupedCounts('table_center_baigiang', ['loai' => 'xapi']),
            'general' => $questionCounts,
        ];
    }

    /**
     * Get type count metadata.
     *
     * @return array<string, array{label:string,supports_count:bool}>
     */
    private function getTypeCountMeta(): array
    {
        return [
            'chuong_trinh' => [
                'label' => 'chương trình',
                'supports_count' => true,
            ],
            'mon_hoc' => [
                'label' => 'môn học',
                'supports_count' => true,
            ],
            'khoa_hoc' => [
                'label' => 'khóa học',
                'supports_count' => true,
            ],
            'dot_thi' => [
                'label' => 'đề thi',
                'supports_count' => true,
            ],
            'de_thi' => [
                'label' => 'đề thi',
                'supports_count' => true,
            ],
            'cau_hoi' => [
                'label' => 'câu hỏi',
                'supports_count' => true,
            ],
            'dethi' => [
                'label' => 'câu hỏi',
                'supports_count' => true,
            ],
            'monhoc' => [
                'label' => 'câu hỏi',
                'supports_count' => true,
            ],
            'tailieu' => [
                'label' => 'câu hỏi',
                'supports_count' => true,
            ],
            'baigiang' => [
                'label' => 'câu hỏi',
                'supports_count' => true,
            ],
            'cauhoi' => [
                'label' => 'câu hỏi',
                'supports_count' => true,
            ],
            'video' => [
                'label' => 'video',
                'supports_count' => true,
            ],
            'tai_lieu' => [
                'label' => 'tài liệu',
                'supports_count' => true,
            ],
            'scorm' => [
                'label' => 'scorm',
                'supports_count' => true,
            ],
            'xapi' => [
                'label' => 'xAPI',
                'supports_count' => true,
            ],
            'program_line' => [
                'label' => 'chương trình',
                'supports_count' => false,
            ],
            'general' => [
                'label' => 'sử dụng',
                'supports_count' => true,
            ],
        ];
    }

    /**
     * Get question category type aliases.
     *
     * @return array<int, string>
     */
    private function getQuestionCategoryTypes(): array
    {
        return ['dethi', 'monhoc', 'tailieu', 'baigiang', 'cauhoi'];
    }

    /**
     * Get display labels for legacy question category types.
     *
     * @return array<string, string>
     */
    private function getQuestionCategoryTypeLabels(): array
    {
        return [
            'dethi' => 'Đề thi',
            'monhoc' => 'Môn học',
            'tailieu' => 'Tài liệu',
            'baigiang' => 'Bài giảng',
            'cauhoi' => 'Câu hỏi',
        ];
    }

    /**
     * Check whether a category belongs to the exam round tree.
     *
     * @param object $category
     * @param Collection $categoriesById
     *
     * @return bool
     */
    private function isExamRoundCategory(object $category, Collection $categoriesById): bool
    {
        if ('de_thi' !== (string)($category->loai ?? '')) {
            return false;
        }

        if ($this->isExamRoundRoot($category)) {
            return true;
        }

        $current = $category;
        $seen = [];

        while (!empty($current->parent_id)) {
            $parentId = (int)$current->parent_id;

            if (isset($seen[$parentId])) {
                break;
            }

            $seen[$parentId] = true;
            $parent = $categoriesById->get($parentId);

            if (!$parent) {
                break;
            }

            if ($this->isExamRoundRoot($parent)) {
                return true;
            }

            $current = $parent;
        }

        return false;
    }

    /**
     * Check whether a category is the exam round root.
     *
     * @param object $category
     *
     * @return bool
     */
    private function isExamRoundRoot(object $category): bool
    {
        return 'de_thi' === (string)($category->loai ?? '')
            && ('dot-thi' === (string)($category->slug ?? '') || 'Đợt thi' === (string)($category->ten ?? ''));
    }

    /**
     * Get grouped counts for a related table.
     *
     * @param string $table
     * @param array<string, mixed> $where
     *
     * @return array<int, int>
     */
    private function getGroupedCounts(string $table, array $where = []): array
    {
        if (!$this->supportsCategoryCount($table)) {
            return [];
        }

        try {
            $query = DB::table($table)
                ->select('category_id', DB::raw('COUNT(*) as cnt'))
                ->whereNotNull('category_id');

            foreach ($where as $column => $value) {
                $query->where($column, $value);
            }

            if (Schema::hasColumn($table, 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            return $query
                ->groupBy('category_id')
                ->pluck('cnt', 'category_id')
                ->map(fn ($count) => (int)$count)
                ->toArray();
        } catch (Exception $exception) {
            return [];
        }
    }

    /**
     * Get related count for one category.
     *
     * @param int $categoryId
     * @param string $type
     *
     * @return int
     */
    private function getRelatedCountForCategory(int $categoryId, string $type): int
    {
        $countMaps = $this->buildRelatedCountMaps();

        return (int)($countMaps[$type][$categoryId] ?? 0);
    }

    /**
     * Check whether a table supports category count.
     *
     * @param string $table
     *
     * @return bool
     */
    private function supportsCategoryCount(string $table): bool
    {
        try {
            return Schema::hasTable($table) && Schema::hasColumn($table, 'category_id');
        } catch (Exception $exception) {
            return false;
        }
    }
}

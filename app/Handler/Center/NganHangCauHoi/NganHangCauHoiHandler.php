<?php

namespace App\Handler\Center\NganHangCauHoi;

use App\Constants\CenterQuestionBankConstants;
use App\Imports\QuestionGroupImport;
use App\Repository\Center\QuestionBankRepository;
use App\Services\Center\AdminQuestionBankImportService;
use App\Services\Center\GroupQuestionMediaService;
use App\Services\Center\JftExamService;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Services\Center\AdminQuestionGroupService;

class NganHangCauHoiHandler
{
    private const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
    private const CHOICE_TYPES = ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'];
    private const NESTED_CHILD_TYPES = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
    private const SIMPLE_EDIT_TYPES = [
        'CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'NOI',
        'TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU',
    ];
    private const AUDIO_UPLOAD_EXTENSIONS = ['mp3', 'mp4'];
    private const IMAGE_UPLOAD_EXTENSIONS = ['jpg', 'jpeg', 'png'];
    private const AUDIO_UPLOAD_MIME_PREFIXES = ['audio/'];
    private const IMAGE_UPLOAD_MIME_TYPES = ['image/jpeg', 'image/png'];

    /**
     * Create a new handler instance.
     *
     * @param QuestionBankRepository $questionBankRepository
     * @param QuestionGroupImport $questionGroupImport
     * @param GroupQuestionMediaService $groupQuestionMediaService
     *
     * @return void
     */
    public function __construct(
        private readonly QuestionBankRepository $questionBankRepository,
        private readonly QuestionGroupImport $questionGroupImport,
        private readonly GroupQuestionMediaService $groupQuestionMediaService,
        private readonly JftExamService $jftExamService,
        private readonly AdminQuestionBankImportService $adminImportService,
        private readonly AdminQuestionGroupService $questionGroupService
    ) {
    }

    /**
     * Get index view data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getIndexViewData(array $filters): array
    {
        $normalizedFilters = $this->normalizeIndexFilters($filters);
        $categories = $this->getQuestionCategories();
        $subjects = $this->questionBankRepository->getSubjectOptions();
        $questions = $this->questionBankRepository->getPaginatedQuestions($normalizedFilters);
        $this->enrichQuestionListRows($questions);
        $popularTags = $this->getPopularTags();
        $byDifficulty = $this->questionBankRepository->countRootQuestionsByDifficulty();

        return array_merge(
            [
                'questions' => $questions,
                'subjects' => $subjects,
                'categories' => $categories,
                'popularTags' => $popularTags,
                'tagFilterOptions' => $this->buildTagFilterOptions(
                    $popularTags,
                    $normalizedFilters['tag'] ?? null
                ),
                'total' => $this->questionBankRepository->countRootQuestions(),
                'filteredTotal' => $questions->total(),
                'subjectCount' => $subjects->count(),
                'categoryCount' => $categories->count(),
                'difficultyGroupCount' => $byDifficulty->count(),
                'byDifficulty' => $byDifficulty,
                'audioLectures' => $this->questionBankRepository->getAudioLectureOptions(),
                'filters' => $normalizedFilters,
                'activeFilters' => $this->buildActiveFilters($normalizedFilters, $subjects, $categories),
                'hasActiveFilters' => $this->hasActiveFilters($normalizedFilters),
                'isEmptyList' => 0 === $questions->total(),
                'paginationMeta' => sprintf(
                    CenterQuestionBankConstants::LABEL_PAGINATION_META,
                    $questions->firstItem() ?? 0,
                    $questions->lastItem() ?? 0,
                    $questions->total()
                ),
                'isQuestionBankPage' => true,
                'allowPassageMultipleChoice' => true,
                'useRichQuestionEditor' => true,
                'supportsNestedChildPoints' => false,
                'questionBankForm' => $this->buildQuestionBankFormConfig(),
                'quickCategoryRoute' => route(CenterQuestionBankConstants::ROUTE_CATEGORY_QUICK_CREATE),
            ],
            $this->buildListViewConfig($normalizedFilters)
        );
    }

    /**
     * Toggle or set status of a question bank item.
     *
     * @param int $id
     * @param string|null $targetStatus
     *
     * @return array
     */
    public function toggleQuestionStatus(int $id, ?string $targetStatus = null): array
    {
        $question = $this->questionBankRepository->findQuestionById($id);

        if (!$question) {
            return [
                'success' => false,
                'message' => CenterQuestionBankConstants::MESSAGE_QUESTION_NOT_FOUND,
            ];
        }

        $currentStatus = (string)($question->trang_thai ?? CenterQuestionBankConstants::STATUS_ACTIVE);

        $newStatus = $targetStatus ?: (CenterQuestionBankConstants::STATUS_ACTIVE === $currentStatus
            ? CenterQuestionBankConstants::STATUS_ARCHIVED
            : CenterQuestionBankConstants::STATUS_ACTIVE);

        if (CenterQuestionBankConstants::STATUS_DEACTIVE === $newStatus) {
            $newStatus = CenterQuestionBankConstants::STATUS_ARCHIVED;
        }

        if (!in_array($newStatus, CenterQuestionBankConstants::STATUSES, true)) {
            return ['success' => false, 'message' => CenterQuestionBankConstants::MESSAGE_INVALID_STATUS];
        }

        if (CenterQuestionBankConstants::STATUS_ACTIVE === $newStatus) {
            return ['success' => false, 'message' => 'Mở câu hỏi để kiểm tra nội dung trước khi công khai.'];
        }

        $updated = $this->questionBankRepository->updateQuestionStatus($id, $newStatus);

        return [
            'success' => $updated,
            'id' => $id,
            'trang_thai' => $newStatus,
            'is_active' => CenterQuestionBankConstants::STATUS_ACTIVE === $newStatus,
            'message' => 'Đã cập nhật trạng thái sang ' . CenterQuestionBankConstants::STATUS_LABELS[$newStatus],
        ];
    }

    /**
     * Import question groups from a spreadsheet.
     *
     * @param Request $request
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function importGroup(Request $request): array
    {
        return $this->questionGroupService->importGroup($request);
    }

    /**
     * Download the standard question group import template.
     *
     * @return BinaryFileResponse
     */
    public function downloadGroupImportTemplate(): BinaryFileResponse
    {
        return $this->questionGroupService->downloadGroupImportTemplate();
    }

    /**
     * Normalize index filters for repository query.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeIndexFilters(array $filters): array
    {
        $access = $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS] ?? null;

        return [
            'monhoc_id' => isset($filters['monhoc_id']) ? (int)$filters['monhoc_id'] : null,
            'category_id' => isset($filters['category_id']) ? (int)$filters['category_id'] : null,
            'loai' => isset($filters['loai']) && '' !== $filters['loai'] ? (string)$filters['loai'] : null,
            'do_kho' => isset($filters['do_kho']) && '' !== $filters['do_kho'] ? (string)$filters['do_kho'] : null,
            'chuong' => isset($filters['chuong']) ? trim((string)$filters['chuong']) : null,
            'tag' => isset($filters['tag']) ? trim((string)$filters['tag']) : null,
            'q' => isset($filters['q']) ? trim((string)$filters['q']) : null,
            CenterQuestionBankConstants::FILTER_PARAM_ACCESS => (null === $access || '' === $access)
                ? null
                : (int)$access,
            'trang_thai' => $filters['trang_thai'] ?? null,
            CenterQuestionBankConstants::FILTER_PARAM_SORT => $filters[CenterQuestionBankConstants::FILTER_PARAM_SORT]
                ?? CenterQuestionBankConstants::DEFAULT_SORT,
        ];
    }

    /**
     * Build list page labels and filter options for Blade.
     *
     * @param array $filters
     *
     * @return array
     */
    private function buildListViewConfig(array $filters): array
    {
        $currentAccess = $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS];

        return [
            'pageTitle' => CenterQuestionBankConstants::PAGE_TITLE,
            'pageSubtitle' => CenterQuestionBankConstants::PAGE_SUBTITLE,
            'importFromFileLabel' => CenterQuestionBankConstants::LABEL_IMPORT_FROM_FILE,
            'addQuestionLabel' => CenterQuestionBankConstants::LABEL_ADD_QUESTION,
            'addQuestionNowLabel' => CenterQuestionBankConstants::LABEL_ADD_QUESTION_NOW,
            'searchLabel' => CenterQuestionBankConstants::LABEL_SEARCH,
            'searchPlaceholder' => CenterQuestionBankConstants::LABEL_SEARCH_PLACEHOLDER,
            'questionTypeLabel' => CenterQuestionBankConstants::LABEL_QUESTION_TYPE,
            'questionTypeEmptyLabel' => CenterQuestionBankConstants::LABEL_QUESTION_TYPE_EMPTY,
            'accessFilterLabel' => CenterQuestionBankConstants::LABEL_ACCESS_FILTER,
            'sortLabel' => CenterQuestionBankConstants::LABEL_SORT,
            'advancedFilterLabel' => CenterQuestionBankConstants::LABEL_ADVANCED_FILTER,
            'applyFilterLabel' => CenterQuestionBankConstants::LABEL_APPLY_FILTER,
            'clearFilterLabel' => CenterQuestionBankConstants::LABEL_CLEAR_FILTER,
            'totalRecordsPrefix' => CenterQuestionBankConstants::LABEL_TOTAL_RECORDS_PREFIX,
            'totalRecordsSuffix' => CenterQuestionBankConstants::LABEL_TOTAL_RECORDS_SUFFIX,
            'statTotalQuestionsLabel' => CenterQuestionBankConstants::LABEL_STAT_TOTAL_QUESTIONS,
            'subjectLabel' => CenterQuestionBankConstants::LABEL_SUBJECT,
            'statCategoriesLabel' => CenterQuestionBankConstants::LABEL_STAT_CATEGORIES,
            'statDifficultyGroupsLabel' => CenterQuestionBankConstants::LABEL_STAT_DIFFICULTY_GROUPS,
            'classifyLabel' => CenterQuestionBankConstants::LABEL_CLASSIFY,
            'refineFilterLabel' => CenterQuestionBankConstants::LABEL_FILTER_GROUP_REFINE,
            'categoryLabel' => CenterQuestionBankConstants::LABEL_CATEGORY,
            'difficultyFilterLabel' => CenterQuestionBankConstants::LABEL_FILTER_DIFFICULTY,
            'tagFilterLabel' => CenterQuestionBankConstants::LABEL_FILTER_TAG,
            'chapterPlaceholder' => CenterQuestionBankConstants::LABEL_FILTER_CHAPTER_PLACEHOLDER,
            'columnContentLabel' => CenterQuestionBankConstants::LABEL_COLUMN_CONTENT,
            'columnTimeLabel' => CenterQuestionBankConstants::LABEL_COLUMN_TIME,
            'columnTagsLabel' => CenterQuestionBankConstants::LABEL_COLUMN_TAGS,
            'hasExplanationLabel' => CenterQuestionBankConstants::LABEL_HAS_EXPLANATION,
            'unassignedLabel' => CenterQuestionBankConstants::LABEL_UNASSIGNED,
            'previewLabel' => CenterQuestionBankConstants::LABEL_PREVIEW,
            'editLabel' => CenterQuestionBankConstants::LABEL_EDIT,
            'deleteLabel' => CenterQuestionBankConstants::LABEL_DELETE,
            'confirmDeleteLabel' => CenterQuestionBankConstants::LABEL_CONFIRM_DELETE,
            'importFailedLabel' => CenterQuestionBankConstants::LABEL_IMPORT_FAILED,
            'importModalTitle' => CenterQuestionBankConstants::LABEL_IMPORT_MODAL_TITLE,
            'importFileLabel' => CenterQuestionBankConstants::LABEL_IMPORT_FILE,
            'importDefaultSubjectLabel' => CenterQuestionBankConstants::LABEL_IMPORT_DEFAULT_SUBJECT,
            'importDefaultCategoryLabel' => CenterQuestionBankConstants::LABEL_IMPORT_DEFAULT_CATEGORY,
            'importDefaultTagLabel' => CenterQuestionBankConstants::LABEL_IMPORT_DEFAULT_TAG,
            'importNoneLabel' => CenterQuestionBankConstants::LABEL_IMPORT_NONE,
            'importQuickCategoryPlaceholder' => CenterQuestionBankConstants::LABEL_IMPORT_QUICK_CATEGORY_PLACEHOLDER,
            'importQuickCreateLabel' => CenterQuestionBankConstants::LABEL_IMPORT_QUICK_CREATE,
            'importTagPlaceholder' => CenterQuestionBankConstants::LABEL_IMPORT_TAG_PLACEHOLDER,
            'importSubmitLabel' => CenterQuestionBankConstants::LABEL_IMPORT_SUBMIT,
            'downloadTemplatePath' => route(CenterQuestionBankConstants::ROUTE_DOWNLOAD_TEMPLATE),
            'downloadTemplateLabel' => CenterQuestionBankConstants::LABEL_DOWNLOAD_TEMPLATE,
            'downloadTemplateHint' => CenterQuestionBankConstants::LABEL_DOWNLOAD_TEMPLATE_HINT,
            'cancelLabel' => CenterQuestionBankConstants::LABEL_CANCEL,
            'categoryFallbackPrefix' => CenterQuestionBankConstants::LABEL_ACTIVE_FILTER_CATEGORY_FALLBACK,
            'emptyStateIcon' => CenterQuestionBankConstants::EMPTY_STATE_ICON,
            'emptyStateTitle' => CenterQuestionBankConstants::EMPTY_STATE_TITLE,
            'questionTypeOptions' => $this->buildSelectOptions(
                array_keys(CenterQuestionBankConstants::QUESTION_TYPE_LABELS),
                CenterQuestionBankConstants::QUESTION_TYPE_LABELS
            ),
            'difficultyOptions' => $this->buildSelectOptions(
                array_keys(CenterQuestionBankConstants::DIFFICULTY_LABELS),
                CenterQuestionBankConstants::DIFFICULTY_LABELS
            ),
            'sortOptions' => CenterQuestionBankConstants::SORT_OPTIONS,
            'accessFilterOptions' => $this->buildAccessFilterOptions($filters),
            'currentSort' => $filters[CenterQuestionBankConstants::FILTER_PARAM_SORT]
                ?? CenterQuestionBankConstants::DEFAULT_SORT,
            'currentAccessFilter' => $currentAccess,
            'accessFilterParam' => CenterQuestionBankConstants::FILTER_PARAM_ACCESS,
            'sortFilterParam' => CenterQuestionBankConstants::FILTER_PARAM_SORT,
            'indexPath' => CenterQuestionBankConstants::INDEX_PATH,
            'importPath' => CenterQuestionBankConstants::IMPORT_PATH,
            'destroyPathPrefix' => CenterQuestionBankConstants::UPDATE_PATH_PREFIX,
            'destroyPathSuffix' => CenterQuestionBankConstants::DESTROY_PATH_SUFFIX,
            'accessPublic' => CenterQuestionBankConstants::ACCESS_PUBLIC,
            'accessPrivate' => CenterQuestionBankConstants::ACCESS_PRIVATE,
            'accessIcons' => CenterQuestionBankConstants::ACCESS_ICONS,
            'accessShortLabels' => CenterQuestionBankConstants::ACCESS_SHORT_LABELS,
        ];
    }

    /**
     * Enrich paginated question rows with display fields for Blade.
     *
     * @param LengthAwarePaginator $questions
     *
     * @return void
     */
    private function enrichQuestionListRows(LengthAwarePaginator $questions): void
    {
        $questionIds = $questions->getCollection()->pluck('id')->filter()->all();
        $attemptStatsMap = $this->questionBankRepository->getQuestionAttemptStatsMap($questionIds);
        $examUsageMap = $this->questionBankRepository->getExamUsageCountMap($questionIds);

        $questions->getCollection()->transform(function ($question) use ($attemptStatsMap, $examUsageMap) {
            $qId = (int)($question->id ?? 0);
            $question->loai_label = CenterQuestionBankConstants::QUESTION_TYPE_LABELS[$question->loai ?? '']
                ?? ($question->loai ?? '');
            $question->do_kho_label = !empty($question->do_kho)
                ? (CenterQuestionBankConstants::DIFFICULTY_LABELS[$question->do_kho] ?? $question->do_kho)
                : null;
            $question->ten_cat_display = !empty($question->ten_cat)
                ? Str::limit((string)$question->ten_cat, 24)
                : null;
            $question->creator_display = !empty($question->created_by)
                ? (string)$question->created_by
                : 'Giáo viên';
            $question->trang_thai = (string)($question->trang_thai ?? CenterQuestionBankConstants::STATUS_ACTIVE);
            $question->is_active = CenterQuestionBankConstants::STATUS_ACTIVE === $question->trang_thai;

            if (!empty($question->created_at)) {
                $createdAt = Carbon::parse($question->created_at);
                $question->created_at_date = $createdAt->format('d/m/Y');
                $question->created_at_time = $createdAt->format('H:i');
            } else {
                $question->created_at_date = null;
                $question->created_at_time = null;
            }

            $stats = $attemptStatsMap[$qId] ?? ['correct' => 0, 'total' => 0];
            $question->so_luot_dung = (int)($stats['correct'] ?? 0);
            $question->so_luot_lam = (int)($stats['total'] ?? 0);
            $question->so_de_su_dung = (int)($examUsageMap[$qId] ?? 0);
            $question->content_display = $this->buildQuestionContentDisplay($question);

            return $question;
        });
    }

    /**
     * Build tag filter options including the active tag when missing from popular tags.
     *
     * @param Collection $popularTags
     * @param string|null $activeTag
     *
     * @return array
     */
    private function buildTagFilterOptions(Collection $popularTags, ?string $activeTag): array
    {
        $options = $popularTags
            ->map(static fn ($popularTag) => [
                'value' => (string)($popularTag['tag'] ?? ''),
                'label' => (string)($popularTag['tag'] ?? ''),
                'count' => (int)($popularTag['count'] ?? 0),
            ])
            ->filter(static fn ($option) => '' !== $option['value'])
            ->values()
            ->all();

        if (null === $activeTag || '' === $activeTag) {
            return $options;
        }

        $exists = collect($options)->contains(
            static fn ($option) => (string)$option['value'] === (string)$activeTag
        );

        if (!$exists) {
            $options[] = [
                'value' => $activeTag,
                'label' => $activeTag,
                'count' => null,
            ];
        }

        return $options;
    }

    /**
     * Build select options from values and labels.
     *
     * @param array $values
     * @param array $labels
     *
     * @return array
     */
    private function buildSelectOptions(array $values, array $labels): array
    {
        $options = [];

        foreach ($values as $value) {
            $options[] = [
                'value' => $value,
                'label' => $labels[$value] ?? $value,
            ];
        }

        return $options;
    }

    /**
     * Build access quick-filter options with URLs.
     *
     * @param array $filters
     *
     * @return array
     */
    private function buildAccessFilterOptions(array $filters): array
    {
        $options = [];

        foreach (CenterQuestionBankConstants::ACCESS_VALUES as $accessValue) {
            $query = $filters;
            $isActive = $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS] === $accessValue;

            if ($isActive) {
                $query[CenterQuestionBankConstants::FILTER_PARAM_ACCESS] = null;
            } else {
                $query[CenterQuestionBankConstants::FILTER_PARAM_ACCESS] = $accessValue;
            }

            $options[] = [
                'value' => $accessValue,
                'label' => CenterQuestionBankConstants::ACCESS_SHORT_LABELS[$accessValue],
                'icon' => CenterQuestionBankConstants::ACCESS_ICONS[$accessValue],
                'is_active' => $isActive,
                'url' => CenterQuestionBankConstants::INDEX_PATH . '?' . http_build_query(
                    array_filter($query, static fn ($value) => null !== $value && '' !== $value)
                ),
            ];
        }

        return $options;
    }

    /**
     * Build active filter pills for toolbar.
     *
     * @param array $filters
     * @param Collection $subjects
     * @param Collection $categories
     *
     * @return array
     */
    private function buildActiveFilters(array $filters, Collection $subjects, Collection $categories): array
    {
        $activeFilters = [];

        if (!empty($filters['monhoc_id'])) {
            $found = $subjects->firstWhere('id', $filters['monhoc_id']);
            $activeFilters[] = [
                'icon' => 'fa-book',
                'text' => $found
                    ? Str::limit((string)$found->ten_monhoc, 16)
                    : CenterQuestionBankConstants::LABEL_ACTIVE_FILTER_SUBJECT_FALLBACK . $filters['monhoc_id'],
            ];
        }

        if (!empty($filters['category_id'])) {
            $found = $categories->firstWhere('id', $filters['category_id']);
            $activeFilters[] = [
                'icon' => 'fa-folder',
                'text' => $found
                    ? Str::limit((string)$found->ten, 16)
                    : CenterQuestionBankConstants::LABEL_ACTIVE_FILTER_CATEGORY_FALLBACK . $filters['category_id'],
            ];
        }

        if (!empty($filters['loai'])) {
            $activeFilters[] = [
                'icon' => 'fa-shapes',
                'text' => CenterQuestionBankConstants::QUESTION_TYPE_LABELS[$filters['loai']]
                    ?? $filters['loai'],
            ];
        }

        if (!empty($filters['do_kho'])) {
            $activeFilters[] = [
                'icon' => 'fa-signal',
                'text' => CenterQuestionBankConstants::DIFFICULTY_LABELS[$filters['do_kho']]
                    ?? $filters['do_kho'],
            ];
        }

        if (!empty($filters['tag'])) {
            $activeFilters[] = ['icon' => 'fa-tag', 'text' => $filters['tag']];
        }

        if (!empty($filters['chuong'])) {
            $activeFilters[] = [
                'icon' => 'fa-bookmark',
                'text' => CenterQuestionBankConstants::LABEL_ACTIVE_FILTER_CHAPTER_PREFIX . $filters['chuong'],
            ];
        }

        if (!empty($filters['q'])) {
            $activeFilters[] = [
                'icon' => 'fa-search',
                'text' => '"' . Str::limit($filters['q'], 20) . '"',
            ];
        }

        if (null !== $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS]) {
            $access = $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS];
            $activeFilters[] = [
                'icon' => 'fa-lock',
                'text' => CenterQuestionBankConstants::ACCESS_SHORT_LABELS[$access]
                    ?? (string)$access,
            ];
        }

        if (!empty($filters['trang_thai'])) {
            $activeFilters[] = [
                'icon' => 'fa-circle',
                'text' => CenterQuestionBankConstants::STATUS_LABELS[$filters['trang_thai']],
            ];
        }

        return $activeFilters;
    }

    /**
     * Check whether any list filter is active.
     *
     * @param array $filters
     *
     * @return bool
     */
    private function hasActiveFilters(array $filters): bool
    {
        foreach (['monhoc_id', 'category_id', 'loai', 'do_kho', 'chuong', 'tag', 'q'] as $key) {
            if (!empty($filters[$key])) {
                return true;
            }
        }

        return null !== $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS]
            || !empty($filters['trang_thai']);
    }

    /**
     * Search questions.
     *
     * @param string $keyword
     *
     * @return Collection
     */
    public function searchQuestions(string $keyword): Collection
    {
        return $this->questionBankRepository->searchRootQuestions($keyword);
    }

    /**
     * Search homework questions.
     *
     * @param array $filters
     * @param bool $paginated
     *
     * @return array
     */
    public function searchHomeworkQuestions(array $filters, bool $paginated = true): array
    {
        $keyword = trim((string)($filters['q'] ?? ''));
        $monHocId = (int)($filters['mon_hoc_id'] ?? 0);
        $categoryId = (int)($filters['category_id'] ?? 0);
        $tag = trim((string)($filters['tag'] ?? ''));
        $type = (string)($filters['type'] ?? CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_ALL);
        $page = (int)($filters['page'] ?? 1);
        $perPage = CenterQuestionBankConstants::HOMEWORK_PICKER_PER_PAGE;
        $items = collect();
        $pagination = [];
        $buildPage = static function (Collection $records, string $itemType) use ($page, $perPage): array {
            $hasMore = $records->count() > $perPage;
            $pageItems = $records->take($perPage)->map(function ($item) use ($itemType) {
                $item->source = CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_GROUP === $itemType
                    ? CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_GROUP
                    : 'bank';

                if (CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_GROUP === $itemType) {
                    $item->children = [];
                }

                return $item;
            })->values();

            return [
                'items' => $pageItems,
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'loaded' => $pageItems->count(),
                    'has_more' => $hasMore,
                ],
            ];
        };

        if (in_array($type, [
            CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_ALL,
            CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_GROUP,
        ], true)) {
            $groupPage = $buildPage(
                $this->questionBankRepository->searchQuestionGroupsForHomework(
                    $keyword,
                    $monHocId,
                    $page,
                    $perPage
                ),
                CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_GROUP
            );
            $items = $items->concat($groupPage['items']);
            $pagination[CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_GROUP] = $groupPage['pagination'];
        }

        if (in_array($type, [
            CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_ALL,
            CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_SINGLE,
        ], true)) {
            $singlePage = $buildPage(
                $this->questionBankRepository->searchBankQuestionsForHomework(
                    $keyword,
                    $monHocId,
                    $categoryId,
                    $tag,
                    $page,
                    $perPage
                ),
                CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_SINGLE
            );
            $items = $items->concat($singlePage['items']);
            $pagination[CenterQuestionBankConstants::HOMEWORK_PICKER_TYPE_SINGLE] = $singlePage['pagination'];
        }

        $result = [
            'items' => $items->values(),
            'pagination' => $pagination,
        ];

        return $paginated ? $result : $result['items']->all();
    }

    /**
     * Get homework question picker filter options.
     *
     * @return array
     */
    public function getHomeworkPickerFilterOptions(): array
    {
        return [
            'categories' => $this->questionBankRepository->getCategoryOptions()
                ->map(fn ($category) => [
                    'id' => (int)$category->id,
                    'name' => (string)$category->ten,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * Get question by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getQuestionById(int $id): ?object
    {
        return $this->questionBankRepository->findQuestionById($id);
    }

    /**
     * Get data for editing a single question.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getQuestionEditViewData(int $id): ?array
    {
        $question = $this->getQuestionById($id);

        if (!$question) {
            return null;
        }

        return [
            'question' => $question,
            'subjects' => $this->getSubjectOptions(),
            'categories' => $this->questionBankRepository->getCategoryOptions(false)
                ->filter(fn ($category) => in_array($category->loai, CenterQuestionBankConstants::CATEGORY_TYPES, true))
                ->values(),
            'typeLabels' => CenterQuestionBankConstants::QUESTION_TYPE_LABELS,
            'useFullEditor' => !in_array((string)$question->loai, self::SIMPLE_EDIT_TYPES, true),
        ];
    }

    /**
     * Get subject options for questions.
     *
     * @return Collection
     */
    public function getSubjects(): Collection
    {
        return $this->getSubjectOptions();
    }

    /**
     * Get category options for questions.
     *
     * @param bool $tree
     *
     * @return Collection
     */
    public function getCategories(bool $tree = false): Collection
    {
        return $this->questionBankRepository->getCategoryOptions($tree);
    }

    /**
     * Get question details by source.
     *
     * @param mixed $id
     * @param string|null $source
     *
     * @return array|null
     */
    public function getQuestionDetails($id, ?string $source = null): ?array
    {
        $source = strtolower(trim((string)$source));

        if ('quiz' === $source) {
            return $this->getQuizQuestionDetails((int)$id);
        }

        if ('exam' === $source) {
            return $this->getExamQuestionDetails((int)$id);
        }

        if ('group' === $source) {
            return $this->getGroupDetails((int)$id);
        }

        if ('group_item' === $source) {
            return $this->getGroupItemDetails((string)$id);
        }

        return $this->getBankQuestionDetails((int)$id);
    }

    /**
     * Get question group index view data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getGroupIndexViewData(Request $request): array
    {
        return $this->questionGroupService->getGroupIndexViewData($request);
    }

    /**
     * Get question group create view data.
     *
     * @return array
     */
    public function getGroupCreateViewData(): array
    {
        return $this->questionGroupService->getGroupCreateViewData();
    }

    /**
     * Get question group show view data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getGroupShowViewData(int $id): ?array
    {
        return $this->questionGroupService->getGroupShowViewData($id);
    }

    /**
     * Get question group edit view data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getGroupEditViewData(int $id): ?array
    {
        return $this->questionGroupService->getGroupEditViewData($id);
    }

    /**
     * Prepare selected bank questions for the group editor.
     *
     * @param array $ids
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function previewBankQuestionsForGroup(array $ids): array
    {
        return $this->questionGroupService->previewBankQuestionsForGroup($ids);
    }

    /**
     * Search standalone bank questions for a question group.
     *
     * @param string $keyword
     * @param array $subjectIds
     *
     * @return Collection
     */
    public function searchBankQuestionsForGroup(string $keyword, array $subjectIds = []): Collection
    {
        return $this->questionGroupService->searchBankQuestionsForGroup($keyword, $subjectIds);
    }

    /**
     * Search question groups available as copy sources.
     *
     * @param string $keyword
     * @param int|null $exceptId
     *
     * @return Collection
     */
    public function searchGroupsForGroup(string $keyword, ?int $exceptId = null): Collection
    {
        return $this->questionGroupService->searchGroupsForGroup($keyword, $exceptId);
    }

    /**
     * List questions in a source group for the picker.
     *
     * @param int $groupId
     *
     * @throws InvalidArgumentException
     *
     * @return Collection
     */
    public function getGroupPickerItems(int $groupId): Collection
    {
        return $this->questionGroupService->getGroupPickerItems($groupId);
    }

    /**
     * Prepare selected group questions as independent copies.
     *
     * @param int $groupId
     * @param array $ids
     * @param int|null $targetGroupId
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function previewGroupItemsForGroup(int $groupId, array $ids, ?int $targetGroupId = null): array
    {
        return $this->questionGroupService->previewGroupItemsForGroup($groupId, $ids, $targetGroupId);
    }

    /**
     * Get bank question details.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function getBankQuestionDetails(int $id): ?array
    {
        $question = $this->questionBankRepository->findQuestionById($id);

        if (!$question) {
            return null;
        }

        $question = $this->normalizeQuestion($question);

        $children = $this->questionBankRepository
            ->getChildQuestionsByParentId($id)
            ->map(fn ($item) => $this->normalizeQuestion($item))
            ->values();

        if ($children->isEmpty() && $this->usesNestedChildQuestions((string)($question->loai ?? ''))) {
            $children = collect($this->extractEmbeddedNestedChildren($question))
                ->map(fn ($child) => $this->normalizeEmbeddedNestedChild($child))
                ->values();
        }

        return [
            'question' => $question,
            'children' => $children,
        ];
    }

    /**
     * Get quiz question details.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function getQuizQuestionDetails(int $id): ?array
    {
        $question = DB::table('table_center_quiz_question')->where('id', $id)->first();

        if (!$question) {
            return null;
        }

        $children = DB::table('table_center_quiz_question')
            ->where('parent_id', $id)
            ->orderBy('sort_order')
            ->get();

        $allIds = collect([$id])->merge($children->pluck('id'))->values()->all();
        $answersByQuestion = DB::table('table_center_quiz_answer')
            ->whereIn('question_id', $allIds)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('question_id');

        $normalizedQuestion = $this->normalizeInteractiveQuestion($question, $answersByQuestion->get($id, collect())->all());
        $normalizedChildren = $children
            ->map(fn ($child) => $this->normalizeInteractiveQuestion($child, $answersByQuestion->get($child->id, collect())->all()))
            ->values();

        $normalizedQuestion->children = $normalizedChildren;

        return [
            'question' => $normalizedQuestion,
            'children' => $normalizedChildren,
        ];
    }

    /**
     * Get exam question details.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function getExamQuestionDetails(int $id): ?array
    {
        $question = DB::table('table_center_exam_question')->where('id', $id)->first();

        if (!$question) {
            return null;
        }

        $answers = DB::table('table_center_exam_answer')
            ->where('question_id', $id)
            ->orderBy('sort_order')
            ->get()
            ->all();

        $normalizedQuestion = $this->normalizeInteractiveQuestion($question, $answers);

        return [
            'question' => $normalizedQuestion,
            'children' => [],
        ];
    }

    /**
     * Get group details.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function getGroupDetails(int $id): ?array
    {
        $group = DB::table('table_center_question_group')->where('id', $id)->first();

        if (!$group) {
            return null;
        }

        $children = DB::table('table_center_question_group_item')
            ->where('group_id', $id)
            ->orderBy('thu_tu')
            ->get()
            ->map(fn ($item) => $this->normalizeGroupItem($item))
            ->values();

        $question = (object)[
            'id' => $group->id,
            'source' => 'group',
            'loai' => 'CUM_CAU_HOI',
            'noi_dung' => $group->tieu_de ?: $group->ten_nhom,
            'giai_thich' => $group->mo_ta,
            'children' => $children,
        ];

        return [
            'question' => $question,
            'children' => $children,
        ];
    }

    /**
     * Get group item details.
     *
     * @param string $rawId
     *
     * @return array|null
     */
    private function getGroupItemDetails(string $rawId): ?array
    {
        $parsed = $this->parseGroupItemIdentifier($rawId);

        if (!$parsed) {
            return null;
        }

        $item = DB::table('table_center_question_group_item')
            ->where('group_id', $parsed['group_id'])
            ->where('id', $parsed['item_id'])
            ->first();

        if (!$item) {
            return null;
        }

        return [
            'question' => $this->normalizeGroupItem($item),
            'children' => [],
        ];
    }

    /**
     * Normalize a question type value.
     *
     * @param mixed $type
     *
     * @return string
     */
    private function normalizeQuestionType(mixed $type): string
    {
        $normalized = strtoupper((string)$type);
        $typeMap = [
            'TN1' => 'CHON_MOT',
            'TN2' => 'CHON_NHIEU',
            'TRAC_NGHIEM' => 'CHON_MOT',
            'DUNG_SAI' => 'DUNG_SAI',
            'DIEN_KHUYET' => 'DIEN_KHYET',
            'TU_LUAN' => 'TL_DAI',
            'SINGLE' => 'CHON_MOT',
            'MULTIPLE' => 'CHON_NHIEU',
            'MATCHING' => 'NOI',
            'MATCHING_2' => 'NOI',
            'SHORT_ANSWER' => 'TL_NGAN',
            'LONG_ANSWER' => 'TL_DAI',
        ];

        return $typeMap[$normalized] ?? ($normalized ?: 'TL_DAI');
    }

    /**
     * Normalize question.
     *
     * @param $question
     *
     * @return mixed
     */
    private function normalizeQuestion($question): mixed
    {
        if (!$question) {
            return $question;
        }

        $legacyType = trim((string)($question->loai_cau_hoi ?? ''));

        if (empty($question->loai) && !empty($legacyType)) {
            $question->loai = $this->normalizeQuestionType($legacyType);
        }

        if (empty($question->loai) && !empty($question->type)) {
            $question->loai = $this->normalizeQuestionType($question->type);
        }

        if (!empty($question->loai)) {
            $question->loai = $this->normalizeQuestionType($question->loai);
        }

        if (empty($question->noi_dung) && isset($question->content)) {
            $question->noi_dung = $question->content;
        }

        if (!isset($question->giai_thich) && isset($question->explanation)) {
            $question->giai_thich = $question->explanation;
        }

        $isPublic = isset($question->is_public) ? (int)$question->is_public : 1;
        $question->is_public = $isPublic;
        $question->access_scope = $question->access_scope ?? (1 === $isPublic ? 'public' : 'private');

        $mediaFile = $question->media_file ?? $question->file_dinh_kem ?? null;
        $question->media_file = $mediaFile;
        $question->file_dinh_kem = $mediaFile;

        $mediaUrl = $mediaFile ?: '';

        if ($mediaUrl && !str_starts_with($mediaUrl, 'http') && !str_starts_with($mediaUrl, '/storage/')) {
            $mediaUrl = '/storage/' . ltrim($mediaUrl, '/');
        }
        $question->media_url = $mediaUrl;

        return $question;
    }

    /**
     * Get available question categories.
     *
     * @return Collection
     */
    private function getQuestionCategories(): Collection
    {
        return $this->questionBankRepository->getCategoryOptions(true);
    }

    /**
     * Get center subject options.
     *
     * @return Collection
     */
    private function getSubjectOptions(): Collection
    {
        return $this->questionBankRepository->getSubjectOptions();
    }

    /**
     * Normalize and validate the selected question category.
     *
     * @param mixed $categoryId
     *
     * @return int|null
     */
    private function normalizeQuestionCategoryId(mixed $categoryId): ?int
    {
        if (empty($categoryId)) {
            return null;
        }

        $normalizedId = (int)$categoryId;
        $category = $this->questionBankRepository->findAllowedCategoryById($normalizedId);

        if (!$category) {
            throw new InvalidArgumentException('Danh mục câu hỏi không hợp lệ.');
        }

        return $normalizedId;
    }

    /**
     * Get allowed question category types.
     *
     * @return array<int, string>
     */
    private function getQuestionCategoryTypes(): array
    {
        return CenterQuestionBankConstants::CATEGORY_TYPES;
    }

    /**
     * Build question bank form labels and option values for Blade.
     *
     * @return array
     */
    private function buildQuestionBankFormConfig(): array
    {
        return CenterQuestionBankConstants::formConfig();
    }

    /**
     * Handle uploaded media file for question.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function handleMediaFileUpload(Request $request): ?string
    {
        $file = $request->file('question_attachment_file')
            ?: $request->file('question_bank_extra_file')
            ?: $request->file('media_file')
            ?: $request->file('file_dinh_kem');

        if (!$file || !$file->isValid()) {
            return null;
        }

        $this->validateUploadedMediaFile(
            $file,
            'File đính kèm câu hỏi',
            ['mp3', 'mp4', 'jpg', 'jpeg', 'png'],
            ['audio/', 'video/', 'image/']
        );

        $path = $file->store('center_question_media', 'public');

        return '/storage/' . ltrim($path, '/');
    }

    /**
     * Resolve status, access and description meta fields.
     *
     * @param array $meta
     * @param object|null $existingQuestion
     *
     * @return array
     */
    private function resolveQuestionMetaFields(array $meta, ?object $existingQuestion = null): array
    {
        $defaultStatus = $existingQuestion?->trang_thai
            ?? CenterQuestionBankConstants::STATUS_DRAFT;

        if (CenterQuestionBankConstants::STATUS_DEACTIVE === $defaultStatus) {
            $defaultStatus = CenterQuestionBankConstants::STATUS_ARCHIVED;
        }
        $defaultDescription = $existingQuestion?->mo_ta ?? null;

        $rawAccess = $meta['access_scope'] ?? $meta['is_public'] ?? null;
        $status = $meta['trang_thai'] ?? (null !== $rawAccess
            ? (in_array((string)$rawAccess, ['public', '1'], true)
                ? CenterQuestionBankConstants::STATUS_ACTIVE
                : CenterQuestionBankConstants::STATUS_DRAFT)
            : $defaultStatus);
        $isPublic = CenterQuestionBankConstants::STATUS_ACTIVE === $status;

        $description = array_key_exists('mo_ta', $meta)
            ? (null !== $meta['mo_ta'] ? trim((string)$meta['mo_ta']) : null)
            : $defaultDescription;

        if ('' === $description) {
            $description = null;
        }

        return [
            'trang_thai' => in_array($status, CenterQuestionBankConstants::STATUSES, true)
                ? $status
                : CenterQuestionBankConstants::STATUS_DRAFT,
            'is_public' => $isPublic ? CenterQuestionBankConstants::ACCESS_PUBLIC : CenterQuestionBankConstants::ACCESS_PRIVATE,
            'access_scope' => $isPublic ? 'public' : 'private',
            'mo_ta' => $description,
        ];
    }

    /**
     * Normalize interactive question.
     *
     * @param object $question
     * @param array $answers
     *
     * @return object
     */
    private function normalizeInteractiveQuestion(object $question, array $answers = []): object
    {
        $question = $this->normalizeQuestion($question);

        if (!property_exists($question, 'options_json')) {
            $question->options_json = null;
        }

        if (!property_exists($question, 'pairs_json')) {
            $question->pairs_json = null;
        }

        if (!property_exists($question, 'dap_an_dung')) {
            $question->dap_an_dung = null;
        }

        $question->options = [];
        $question->pairs = [];

        if (in_array($question->loai, self::CHOICE_TYPES, true)) {
            $question->options = collect($answers)->map(function ($answer, $idx) use ($question) {
                $label = chr(65 + $idx);
                $text = $answer->content ?? '';
                $isCorrect = 1 === (int)($answer->is_correct ?? 0);
                $field = 'dap_an_' . strtolower($label);
                $question->{$field} = $text;

                return [
                    'label' => $label,
                    'text' => $text,
                    'is_correct' => $isCorrect,
                ];
            })->values()->all();

            $question->dap_an_dung = collect($question->options)
                ->filter(fn ($option) => !empty($option['is_correct']))
                ->pluck('label')
                ->implode(',');

            if (!$question->options_json && !empty($question->options)) {
                $question->options_json = json_encode($question->options, JSON_UNESCAPED_UNICODE);
            }
        } elseif ('NOI' === $question->loai) {
            $question->pairs = collect($answers)->map(function ($answer) {
                return [
                    'left' => $answer->content ?? '',
                    'right' => $answer->match_content ?? '',
                ];
            })->values()->all();

            if (!$question->pairs_json && !empty($question->pairs)) {
                $question->pairs_json = json_encode($question->pairs, JSON_UNESCAPED_UNICODE);
            }
        } elseif (in_array($question->loai, ['TL_DAI', 'TL_NGAN'], true) && !empty($answers)) {
            $question->dap_an_dung = $answers[0]->content ?? null;
        }

        return $question;
    }

    /**
     * Normalize group item.
     *
     * @param object $item
     *
     * @return object
     */
    private function normalizeGroupItem(object $item): object
    {
        $question = (object)[
            'id' => 'g_' . $item->group_id . '_' . $item->id,
            'group_id' => (int)$item->group_id,
            'item_id' => (int)$item->id,
            'source' => 'group_item',
            'ref_id' => $item->group_id . ':' . $item->id,
            'loai' => strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI')),
            'noi_dung' => $item->noi_dung,
            'giai_thich' => null,
            'options_json' => null,
            'pairs_json' => null,
            'dap_an_dung' => null,
            'children' => [],
        ];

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

        if (in_array($question->loai, self::CHOICE_TYPES, true)) {
            $options = [];

            foreach (array_values($answers) as $idx => $answer) {
                $label = chr(65 + $idx);
                $options[] = [
                    'label' => $label,
                    'text' => $answer['text'] ?? '',
                    'is_correct' => !empty($answer['is_correct']),
                ];
                $question->{'dap_an_' . strtolower($label)} = $answer['text'] ?? '';
            }

            if (!$question->options_json) {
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

            if (!$question->pairs_json) {
                $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
            }
        } elseif (!$question->dap_an_dung && !empty($answers)) {
            $question->dap_an_dung = collect($answers)
                ->filter(fn ($answer) => !empty($answer['is_correct']))
                ->pluck('text')
                ->filter()
                ->implode("\n");
        }

        if ('VUNG_NONG' === $question->loai) {
            $options = $this->decodeJsonArray($question->options_json);

            if ($item->file_dinh_kem && empty($options['image'])) {
                $options['image'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        }

        if ($this->usesNestedChildQuestions((string)$question->loai)) {
            $options = $this->decodeJsonArray($question->options_json);

            if ($item->file_dinh_kem && empty($options['audio'])) {
                $options['audio'] = $item->file_dinh_kem;
            }

            $question->children = $options['children'] ?? [];
            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        }

        return $question;
    }

    /**
     * Decode json array.
     *
     * @param $value
     *
     * @return array
     */
    private function decodeJsonArray($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (!is_string($value) || '' === trim($value)) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Parse group item identifier.
     *
     * @param string $rawId
     *
     * @return int[]|null
     */
    private function parseGroupItemIdentifier(string $rawId): ?array
    {
        if (preg_match('/^g_(\d+)_(\d+)$/', $rawId, $matches)) {
            return [
                'group_id' => (int)$matches[1],
                'item_id' => (int)$matches[2],
            ];
        }

        if (preg_match('/^(\d+):(\d+)$/', $rawId, $matches)) {
            return [
                'group_id' => (int)$matches[1],
                'item_id' => (int)$matches[2],
            ];
        }

        return null;
    }

    /**
     * Create a question bank item.
     *
     * @param Request $r
     * @param array $meta
     *
     * @return int
     */
    public function create(Request $r, array $meta = []): int
    {
        $this->validateQuestionMediaUploads($r);
        $metaFields = $this->resolveQuestionMetaFields($meta);
        $isPublic = CenterQuestionBankConstants::STATUS_ACTIVE === $metaFields['trang_thai'];

        if (!$isPublic && '' === $this->normalizeEditorPlainText($r->input('noi_dung'))) {
            throw new InvalidArgumentException('Vui lòng nhập nội dung câu hỏi trước khi lưu.');
        }

        $payload = $this->buildQuestionPayload($r, null, !$isPublic);
        $categoryId = $this->normalizeQuestionCategoryId($r->category_id);

        if ($isPublic) {
            $this->validatePayload($r, $payload);
        }

        $mediaFilePath = $this->handleMediaFileUpload($r);

        $questionId = $this->questionBankRepository->insertQuestion([
            'noi_dung' => $r->noi_dung ?? '',
            'content_translations_json' => json_encode($this->jftExamService->requestTranslations($r), JSON_UNESCAPED_UNICODE),
            'loai' => $payload['loai'],
            'do_kho' => $payload['do_kho'],
            'dap_an_a' => $payload['dap_an_a'],
            'dap_an_b' => $payload['dap_an_b'],
            'dap_an_c' => $payload['dap_an_c'],
            'dap_an_d' => $payload['dap_an_d'],
            'dap_an_dung' => $payload['dap_an_dung'],
            'giai_thich' => $r->giai_thich,
            'monhoc_id' => $r->monhoc_id ?: null,
            'category_id' => $categoryId,
            'chuong' => $r->chuong,
            'tag' => $r->tag,
            'pairs_json' => $payload['pairs_json'],
            'options_json' => $payload['options_json'],
            'parent_id' => $r->parent_id ?: null,
            'trang_thai' => $metaFields['trang_thai'],
            'is_public' => $metaFields['is_public'],
            'access_scope' => $metaFields['access_scope'],
            'media_file' => $mediaFilePath,
            'file_dinh_kem' => $mediaFilePath,
            'mo_ta' => $metaFields['mo_ta'],
            'created_by' => session('emailtrungtam'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->syncNestedChildren($questionId, $r, $payload['loai']);

        return $questionId;
    }

    /**
     * Update a question bank item.
     *
     * @param Request $r
     * @param mixed $id
     * @param array $meta
     *
     * @return void
     */
    public function update(Request $r, $id, array $meta = []): void
    {
        $this->validateQuestionMediaUploads($r);
        $existingQuestion = $this->questionBankRepository->findQuestionById((int)$id);

        if (!$existingQuestion) {
            throw new InvalidArgumentException('Không tìm thấy câu hỏi cần cập nhật.');
        }

        $metaFields = $this->resolveQuestionMetaFields($meta, $existingQuestion);
        $isPublic = CenterQuestionBankConstants::STATUS_ACTIVE === $metaFields['trang_thai'];

        if (!$isPublic && '' === $this->normalizeEditorPlainText($r->input('noi_dung'))) {
            throw new InvalidArgumentException('Vui lòng nhập nội dung câu hỏi trước khi lưu.');
        }

        $payload = $this->buildQuestionPayload($r, $existingQuestion, !$isPublic);
        $categoryId = $this->normalizeQuestionCategoryId($r->category_id);

        if ($isPublic) {
            $this->validatePayload($r, $payload);
        }

        $uploadedMedia = $this->handleMediaFileUpload($r);
        $mediaFilePath = $uploadedMedia ?: ($existingQuestion->media_file ?? $existingQuestion->file_dinh_kem ?? null);

        $this->questionBankRepository->updateQuestion((int)$id, [
            'noi_dung' => $r->noi_dung ?? '',
            'content_translations_json' => json_encode($this->jftExamService->requestTranslations($r, $existingQuestion->content_translations_json ?? null), JSON_UNESCAPED_UNICODE),
            'loai' => $payload['loai'],
            'do_kho' => $payload['do_kho'],
            'dap_an_a' => $payload['dap_an_a'],
            'dap_an_b' => $payload['dap_an_b'],
            'dap_an_c' => $payload['dap_an_c'],
            'dap_an_d' => $payload['dap_an_d'],
            'dap_an_dung' => $payload['dap_an_dung'],
            'giai_thich' => $r->giai_thich,
            'monhoc_id' => $r->monhoc_id ?: null,
            'category_id' => $categoryId,
            'chuong' => $r->input('chuong', $existingQuestion->chuong ?? null),
            'tag' => $r->tag,
            'pairs_json' => $payload['pairs_json'],
            'options_json' => $payload['options_json'],
            'parent_id' => $r->parent_id ?: null,
            'trang_thai' => $metaFields['trang_thai'],
            'is_public' => $metaFields['is_public'],
            'access_scope' => $metaFields['access_scope'],
            'media_file' => $mediaFilePath,
            'file_dinh_kem' => $mediaFilePath,
            'mo_ta' => $metaFields['mo_ta'],
            'updated_at' => now(),
        ]);

        if ($r->exists('audio_children') || $r->exists('passage_children')
            || !in_array($payload['loai'], self::NESTED_CHILD_TYPES, true)) {
            $this->syncNestedChildren((int)$id, $r, $payload['loai'], (string)($existingQuestion->loai ?? ''));
        }
    }

    /**
     * Delete a question bank item.
     *
     * @param mixed $id
     *
     * @return void
     */
    public function delete($id): void
    {
        $this->questionBankRepository->deleteWithChildren((int)$id);
    }

    /**
     * Read uploaded spreadsheets for review.
     *
     * @param Request $request
     *
     * @return array
     */
    public function previewImport(Request $request): array
    {
        return $this->adminImportService->previewImport($request);
    }

    /**
     * Recheck edited import questions without saving them.
     *
     * @param Request $request
     *
     * @return array
     */
    public function reviewImportQuestions(Request $request): array
    {
        return $this->adminImportService->reviewImportQuestions($request);
    }

    /**
     * Save reviewed spreadsheet questions.
     *
     * @param Request $request
     *
     * @return array
     */
    public function import(Request $request): array
    {
        return $this->adminImportService->import($request);
    }

    /**
     * Get popular tags for filter dropdown.
     *
     * @return Collection
     */
    private function getPopularTags(): Collection
    {
        $allTags = $this->questionBankRepository->getRawTags();

        $tagCounts = [];

        foreach ($allTags as $tagValue) {
            $val = (string)$tagValue;

            if ('' === $val) {
                continue;
            }
            $parts = preg_split('/[,;|]|\r\n|\r|\n/', $val, -1, PREG_SPLIT_NO_EMPTY);

            if (!$parts) {
                $parts = [$val];
            }

            foreach ($parts as $part) {
                $t = trim($part);

                if ('' === $t) {
                    continue;
                }

                $lower = Str::lower($t);
                $tagCounts[$lower] = ($tagCounts[$lower] ?? 0) + 1;
            }
        }

        $result = collect($tagCounts)
            ->map(fn ($count, $lower) => [
                'tag' => Str::ucfirst($lower),
                'count' => $count,
            ])
            ->groupBy('tag')
            ->map(fn ($group) => [
                'tag' => $group->first()['tag'],
                'count' => (int)$group->sum('count'),
            ])
            ->sortByDesc('count')
            ->take(100)
            ->values();

        return $result;
    }

    /**
     * Build question payload.
     *
     * @param Request $r
     * @param object|null $existing
     * @param bool $allowIncomplete
     *
     * @return array
     */
    private function buildQuestionPayload($r, $existing = null, bool $allowIncomplete = false): array
    {
        $loai = $r->loai ?? 'CHON_MOT';
        $options = $this->normalizeSubmittedOptions(
            $r->input('options', []),
            'AUDIO_CHON_TRANH' === $loai,
            $allowIncomplete
        );
        $pairs = $this->normalizeSubmittedPairs($r->input('pairs', []));
        $complexOptionsJson = $this->buildComplexOptionsJson($r, $loai, $existing);
        $answerColumns = ['dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_d' => null];

        foreach (array_slice($options, 0, 4) as $idx => $option) {
            $answerColumns['dap_an_' . strtolower(self::LETTERS[$idx])] = $option['text'];
        }

        $correctLetters = collect($options)->filter(fn ($option) => !empty($option['is_correct']))->pluck('label')->all();

        return array_merge($answerColumns, [
            'loai' => $loai,
            'do_kho' => $r->input('do_kho') ?: CenterQuestionBankConstants::DIFFICULTY_TRUNG_BINH,
            'dap_an_dung' => empty($correctLetters) ? (trim((string)$r->input('dap_an_dung')) ?: null) : implode(',', $correctLetters),
            'options_json' => $complexOptionsJson ?? (empty($options) ? null : json_encode(array_values($options), JSON_UNESCAPED_UNICODE)),
            'pairs_json' => empty($pairs) ? null : json_encode(array_values($pairs), JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * Build complex options json.
     *
     * @param Request $r
     * @param string $loai
     * @param object|null $existing
     *
     * @return string|null
     */
    private function buildComplexOptionsJson($r, string $loai, $existing = null): ?string
    {
        $rawJson = $r->input('complex_options_json');
        $data = [];

        if (!empty($rawJson)) {
            $decoded = json_decode($rawJson, true);

            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $decodedExisting = [];

        if ($existing && !empty($existing->options_json)) {
            $decodedExisting = json_decode($existing->options_json, true) ?: [];
        }

        if ('AUDIO_TRAC_NGHIEM' === $loai || 'AUDIO_CHON_TRANH' === $loai) {
            $source = $r->input('audio_source', 'upload');
            $url = trim((string)$r->input('audio_url'));
            $image = trim((string)$r->input('audio_image_existing'));

            if ('upload' === $source && $r->hasFile('audio_file')) {
                $path = $r->file('audio_file')->store('question-bank/audio', 'r2');
                $url = config('filesystems.disks.r2.url') . '/' . $path;
            } elseif ('library' === $source && $r->input('audio_baigiang_id')) {
                $lecture = DB::table(CenterQuestionBankConstants::LECTURE_TABLE)
                    ->where('id', $r->input('audio_baigiang_id'))
                    ->first(CenterQuestionBankConstants::AUDIO_LECTURE_OPTION_COLUMNS);
                $url = $lecture->url ?? $lecture->file_path ?? $url;
            }

            if (!$url && !empty($decodedExisting['audio'])) {
                $url = $decodedExisting['audio'];
            }

            if ($r->hasFile('audio_image')) {
                $imagePath = $r->file('audio_image')->store('question-bank/audio-images', 'r2');
                $image = config('filesystems.disks.r2.url') . '/' . $imagePath;
            } elseif (!$image && !empty($data['image'])) {
                $image = $data['image'];
            } elseif (!$image && !empty($decodedExisting['image'])) {
                $image = $decodedExisting['image'];
            }

            if ($url) {
                $data['audio'] = $url;
            } else {
                unset($data['audio']);
            }

            if ('AUDIO_TRAC_NGHIEM' === $loai && $image) {
                $data['image'] = $image;
            } elseif ('AUDIO_TRAC_NGHIEM' === $loai) {
                unset($data['image']);
            }

            $data['audio_source'] = $source;
            $data['baigiang_id'] = $r->input('audio_baigiang_id');

            if ('AUDIO_CHON_TRANH' === $loai) {
                $options = $this->normalizeSubmittedOptions($r->input('options', []), true);
                $uploadedImages = $r->file('option_images', []);
                $existingOptions = !empty($decodedExisting['options']) && is_array($decodedExisting['options'])
                    ? $decodedExisting['options']
                    : [];

                foreach ($options as $index => $option) {
                    $existingImage = trim((string)($option['image'] ?? ''));

                    if (!$existingImage && isset($existingOptions[$index]['image'])) {
                        $existingImage = $existingOptions[$index]['image'];
                    }

                    if (is_array($uploadedImages) && isset($uploadedImages[$index]) && $uploadedImages[$index]) {
                        $imagePath = $uploadedImages[$index]->store('question-bank/audio-picture-options', 'r2');
                        $existingImage = config('filesystems.disks.r2.url') . '/' . $imagePath;
                    }

                    $options[$index]['image'] = $existingImage;
                }

                $data['options'] = array_values($options);
            }

            return json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        if ('CHON_HINH_ANH' === $loai) {
            $options = $this->normalizeSubmittedOptions($r->input('options', []), true);
            $uploadedImages = $r->file('option_images', []);
            $existingOptions = !empty($decodedExisting) && array_is_list($decodedExisting)
                ? $decodedExisting
                : [];

            foreach ($options as $index => $option) {
                $existingImage = trim((string)($option['image'] ?? ''));

                if (!$existingImage && isset($existingOptions[$index]['image'])) {
                    $existingImage = $existingOptions[$index]['image'];
                }

                if (is_array($uploadedImages) && isset($uploadedImages[$index]) && $uploadedImages[$index]) {
                    $imagePath = $uploadedImages[$index]->store('question-bank/picture-choice-options', 'r2');
                    $existingImage = config('filesystems.disks.r2.url') . '/' . $imagePath;
                }

                $options[$index]['image'] = $existingImage;
            }

            return json_encode(array_values($options), JSON_UNESCAPED_UNICODE);
        }

        if ('GHI_AM' === $loai) {
            $source = $r->input('sample_audio_source', 'upload');
            $url = trim((string)$r->input('sample_audio_url'));

            if ('upload' === $source && $r->hasFile('sample_audio_file')) {
                $path = $r->file('sample_audio_file')->store('question-bank/sample-audio', 'r2');
                $url = config('filesystems.disks.r2.url') . '/' . $path;
            } elseif ('library' === $source && $r->input('sample_audio_baigiang_id')) {
                $lecture = DB::table(CenterQuestionBankConstants::LECTURE_TABLE)
                    ->where('id', $r->input('sample_audio_baigiang_id'))
                    ->first(CenterQuestionBankConstants::AUDIO_LECTURE_OPTION_COLUMNS);
                $url = $lecture->url ?? $lecture->file_path ?? $url;
            }

            if (!$url) {
                $url = $data['sample_audio'] ?? $decodedExisting['sample_audio'] ?? '';
            }

            $data['allowed_extensions'] = $r->input('allowed_extensions');
            $data['max_duration'] = $r->input('max_duration');
            $data['sample_audio_source'] = $source;
            $data['sample_baigiang_id'] = $r->input('sample_audio_baigiang_id');

            if ($url) {
                $data['sample_audio'] = $this->normalizeDropboxAudioUrl((string)$url);
            } else {
                unset($data['sample_audio']);
            }

            return json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        if ('DOC_DOAN_TRAC_NGHIEM' === $loai) {
            return !empty($data) ? json_encode($data, JSON_UNESCAPED_UNICODE) : null;
        }

        return !empty($data) ? json_encode($data, JSON_UNESCAPED_UNICODE) : null;
    }

    /**
     * Convert a Dropbox share link to a direct audio URL.
     *
     * @param string $url
     *
     * @return string
     */
    private function normalizeDropboxAudioUrl(string $url): string
    {
        $parts = parse_url($url);

        if (!is_array($parts) || !in_array(strtolower($parts['host'] ?? ''), ['dropbox.com', 'www.dropbox.com'], true)) {
            return $url;
        }

        parse_str($parts['query'] ?? '', $query);
        unset($query['dl']);
        $query['raw'] = '1';

        return ($parts['scheme'] ?? 'https') . '://' . $parts['host'] . ($parts['path'] ?? '') . '?' . http_build_query($query);
    }

    /**
     * Validate payload.
     *
     * @param mixed $request
     * @param array $payload
     *
     * @return void
     */
    private function validatePayload($request, array $payload): void
    {
        $questionContent = $this->normalizeEditorPlainText($request->input('noi_dung'));

        if ('' === $questionContent && !in_array($payload['loai'], ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true)) {
            throw new InvalidArgumentException('Vui lòng nhập nội dung câu hỏi.');
        }

        $validator = Validator::make($request->all(), [
            'do_kho' => 'required|in:de,trung_binh,kho',
            'monhoc_id' => 'nullable|integer|exists:table_center_monhoc,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException($validator->errors()->first());
        }

        $errors = [];

        if (in_array($payload['loai'], self::CHOICE_TYPES, true)) {
            $options = $this->normalizeSubmittedOptions(
                $request->input('options', []),
                in_array($payload['loai'], ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true)
            );

            if (count($options) < 2) {
                $errors[] = 'Câu hỏi trắc nghiệm cần tối thiểu 2 phương án trả lời.';
            }

            if (collect($options)->where('is_correct', true)->isEmpty()
                && '' === trim((string)($payload['dap_an_dung'] ?? ''))) {
                $errors[] = 'Câu hỏi trắc nghiệm cần có ít nhất 1 đáp án đúng.';
            }
        }

        if ('AUDIO_CHON_TRANH' === $payload['loai']) {
            $audioOptions = $this->decodeJsonArray($payload['options_json']);
            $options = is_array($audioOptions['options'] ?? null) ? $audioOptions['options'] : [];

            if (empty(trim((string)($audioOptions['audio'] ?? '')))) {
                $errors[] = 'Câu hỏi nghe audio chọn tranh cần có file nghe hoặc link audio hợp lệ.';
            }

            if (1 !== collect($options)->where('is_correct', true)->count()) {
                $errors[] = 'Câu hỏi nghe audio chọn tranh chỉ được chọn đúng 1 bức tranh.';
            }

            $missingImage = collect($options)->contains(function ($option) {
                return empty(trim((string)($option['image'] ?? '')));
            });

            if ($missingImage) {
                $errors[] = 'Mỗi phương án của câu nghe audio chọn tranh cần có ảnh.';
            }
        }

        if ('CHON_HINH_ANH' === $payload['loai']) {
            $pictureOptions = $this->decodeJsonArray($payload['options_json']);

            if (1 !== collect($pictureOptions)->where('is_correct', true)->count()) {
                $errors[] = 'Câu hỏi chọn hình ảnh chỉ được chọn đúng 1 hình.';
            }

            $missingImage = collect($pictureOptions)->contains(function ($option) {
                return empty(trim((string)($option['image'] ?? '')));
            });

            if ($missingImage) {
                $errors[] = 'Mỗi phương án của câu chọn hình ảnh cần có ảnh.';
            }
        }

        if ('NOI' === $payload['loai'] && empty($this->normalizeSubmittedPairs($request->input('pairs', [])))) {
            $errors[] = 'Câu hỏi nối cần ít nhất 1 cặp ghép hợp lệ.';
        }

        if ('AUDIO_TRAC_NGHIEM' === $payload['loai']) {
            $audioOptions = $this->decodeJsonArray($payload['options_json']);
            $children = $this->normalizeNestedChildren(
                $request->input('audio_children', []),
                'audio_children'
            );

            if (empty(trim((string)($audioOptions['audio'] ?? '')))) {
                $errors[] = 'Câu hỏi audio cần có file nghe hoặc link audio hợp lệ.';
            }

            $errors = array_merge($errors, $this->validateNestedChildren($children, 'audio'));
        }

        if ('DOC_DOAN_TRAC_NGHIEM' === $payload['loai']) {
            $children = $this->normalizeNestedChildren(
                $request->input('passage_children', []),
                'passage_children'
            );

            $errors = array_merge($errors, $this->validateNestedChildren($children, 'passage'));
        }

        if (!empty($errors)) {
            throw new InvalidArgumentException(implode("\n", array_unique($errors)));
        }
    }

    /**
     * Validate uploaded media files for objective audio/image question types.
     *
     * @param Request $request
     *
     * @return void
     */
    private function validateQuestionMediaUploads(Request $request): void
    {
        $questionType = strtoupper(trim((string)$request->input('loai', 'CHON_MOT')));

        if (!in_array($questionType, ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true)) {
            return;
        }

        if (in_array($questionType, ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH'], true)
            && 'upload' === $request->input('audio_source', 'upload')
            && $request->hasFile('audio_file')) {
            $this->validateUploadedMediaFile(
                $request->file('audio_file'),
                'File audio',
                self::AUDIO_UPLOAD_EXTENSIONS,
                self::AUDIO_UPLOAD_MIME_PREFIXES
            );
        }

        if ('AUDIO_TRAC_NGHIEM' === $questionType && $request->hasFile('audio_image')) {
            $this->validateUploadedMediaFile(
                $request->file('audio_image'),
                'Ảnh minh hoạ',
                self::IMAGE_UPLOAD_EXTENSIONS,
                self::IMAGE_UPLOAD_MIME_TYPES
            );
        }

        if (!in_array($questionType, ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true)) {
            return;
        }

        foreach ((array)$request->file('option_images', []) as $index => $file) {
            $this->validateUploadedMediaFile(
                $file,
                'Ảnh phương án #' . ((int)$index + 1),
                self::IMAGE_UPLOAD_EXTENSIONS,
                self::IMAGE_UPLOAD_MIME_TYPES
            );
        }
    }

    /**
     * Validate uploaded media file by extension and size.
     *
     * @param UploadedFile|null $file
     * @param string $label
     * @param array $allowedExtensions
     * @param array $allowedMimeChecks
     *
     * @return void
     */
    private function validateUploadedMediaFile(
        ?UploadedFile $file,
        string $label,
        array $allowedExtensions,
        array $allowedMimeChecks = []
    ): void {
        if (!$file) {
            return;
        }

        if (!$file->isValid()) {
            throw new InvalidArgumentException($label . ' không hợp lệ.');
        }

        $extension = strtolower((string)$file->getClientOriginalExtension());

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new InvalidArgumentException(
                $label . ' chỉ hỗ trợ định dạng: ' . implode(', ', $allowedExtensions) . '.'
            );
        }

        if (!empty($allowedMimeChecks)) {
            $mimeType = strtolower((string)$file->getMimeType());
            $isMimeAllowed = collect($allowedMimeChecks)->contains(function (string $check) use ($mimeType) {
                $normalizedCheck = strtolower(trim($check));

                if ('' === $normalizedCheck) {
                    return false;
                }

                if (str_ends_with($normalizedCheck, '/')) {
                    return str_starts_with($mimeType, $normalizedCheck);
                }

                return $mimeType === $normalizedCheck;
            });

            if (!$isMimeAllowed) {
                throw new InvalidArgumentException($label . ' không đúng loại media cho phép.');
            }
        }

        if ((int)$file->getSize() >= CenterQuestionBankConstants::MEDIA_UPLOAD_MAX_BYTES) {
            throw new InvalidArgumentException($label . ' phải nhỏ hơn 8MB.');
        }
    }

    /**
     * Sync nested children.
     *
     * @param int $questionId
     * @param mixed $request
     * @param string $currentType
     * @param string|null $previousType
     *
     * @return void
     */
    private function syncNestedChildren(int $questionId, $request, string $currentType, ?string $previousType = null): void
    {
        $previousType = strtoupper(trim((string)($previousType ?? '')));
        $currentType = strtoupper(trim($currentType));

        if ($this->usesNestedChildQuestions($previousType) || $this->usesNestedChildQuestions($currentType)) {
            DB::table('table_center_question_bank')->where('parent_id', $questionId)->delete();
        }

        if (!$this->usesNestedChildQuestions($currentType)) {
            return;
        }

        $children = 'AUDIO_TRAC_NGHIEM' === $currentType
            ? $this->normalizeNestedChildren($request->input('audio_children', []), 'audio_children')
            : $this->normalizeNestedChildren($request->input('passage_children', []), 'passage_children');

        foreach ($children as $child) {
            DB::table('table_center_question_bank')->insert([
                'parent_id' => $questionId,
                'noi_dung' => $child['noi_dung'],
                'loai' => $child['loai'],
                'do_kho' => $request->input('do_kho') ?: CenterQuestionBankConstants::DIFFICULTY_TRUNG_BINH,
                'dap_an_a' => $child['dap_an_a'],
                'dap_an_b' => $child['dap_an_b'],
                'dap_an_c' => $child['dap_an_c'],
                'dap_an_d' => $child['dap_an_d'],
                'dap_an_dung' => $child['dap_an_dung'],
                'giai_thich' => $child['giai_thich'],
                'monhoc_id' => $request->input('monhoc_id') ?: null,
                'category_id' => $request->input('category_id') ?: null,
                'chuong' => $request->input('chuong'),
                'tag' => $request->input('tag'),
                'pairs_json' => null,
                'options_json' => $child['options_json'],
                'created_by' => session('emailtrungtam'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Normalize nested children.
     *
     * @param mixed $rawChildren
     * @param string $fieldPrefix
     *
     * @return array
     */
    private function normalizeNestedChildren($rawChildren, string $fieldPrefix): array
    {
        if (!is_array($rawChildren)) {
            return [];
        }

        return collect($rawChildren)
            ->map(function ($child, $index) use ($fieldPrefix) {
                if (!is_array($child)) {
                    return null;
                }

                $childType = strtoupper(trim((string)($child['loai'] ?? 'CHON_MOT')));
                $options = $this->normalizeSubmittedOptions($child['options'] ?? [], false, true);

                if ('DUNG_SAI' === $childType && empty($options)) {
                    $options = [
                        ['label' => 'A', 'text' => 'Đúng', 'is_correct' => true],
                        ['label' => 'B', 'text' => 'Sai', 'is_correct' => false],
                    ];
                }

                $answerColumns = ['dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_d' => null];

                foreach (array_slice($options, 0, 4) as $optionIndex => $option) {
                    $answerColumns['dap_an_' . strtolower(self::LETTERS[$optionIndex])] = $option['text'];
                }

                $correctLetters = collect($options)
                    ->filter(fn ($option) => !empty($option['is_correct']))
                    ->pluck('label')
                    ->values()
                    ->all();

                return array_merge($answerColumns, [
                    'field_prefix' => $fieldPrefix,
                    'row_index' => $index,
                    'noi_dung' => $this->normalizeEditorPlainText($child['noi_dung'] ?? ''),
                    'loai' => $childType,
                    'giai_thich' => trim((string)($child['giai_thich'] ?? '')) ?: null,
                    'dap_an_dung' => !empty($correctLetters) ? implode(',', $correctLetters) : null,
                    'options_json' => !empty($options) ? json_encode(array_values($options), JSON_UNESCAPED_UNICODE) : null,
                    'option_count' => count($options),
                    'correct_count' => count($correctLetters),
                ]);
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Validate nested children.
     *
     * @param array $children
     * @param string $mode
     *
     * @return array
     */
    private function validateNestedChildren(array $children, string $mode): array
    {
        $errors = [];
        $modeLabel = 'audio' === $mode ? 'audio' : 'đọc đoạn văn';

        if (empty($children)) {
            return ["Câu hỏi {$modeLabel} cần có ít nhất 1 câu hỏi con hợp lệ."];
        }

        foreach ($children as $child) {
            $rowNumber = (int)($child['row_index'] ?? 0) + 1;

            if (!in_array($child['loai'], self::CHOICE_TYPES, true)) {
                $errors[] = "Câu hỏi con #{$rowNumber} chỉ hỗ trợ các dạng trắc nghiệm thông thường.";
            }

            if ((int)($child['option_count'] ?? 0) < 2) {
                $errors[] = "Câu hỏi con #{$rowNumber} cần tối thiểu 2 phương án trả lời.";
            }

            if ((int)($child['correct_count'] ?? 0) < 1) {
                $errors[] = "Câu hỏi con #{$rowNumber} cần có ít nhất 1 đáp án đúng.";
            }
        }

        return $errors;
    }

    /**
     * Uses nested child questions.
     *
     * @param string $questionType
     *
     * @return bool
     */
    private function usesNestedChildQuestions(string $questionType): bool
    {
        return in_array(strtoupper(trim($questionType)), self::NESTED_CHILD_TYPES, true);
    }

    /**
     * Normalize editor plain text.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function normalizeEditorPlainText($value): string
    {
        $text = html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xc2\xa0", ' ', $text);

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    /**
     * Extract embedded nested children.
     *
     * @param object $question
     *
     * @return array
     */
    private function extractEmbeddedNestedChildren(object $question): array
    {
        if (is_array($question->children ?? null)) {
            return $question->children;
        }

        $options = $this->decodeJsonArray($question->options_json ?? null);

        return is_array($options['children'] ?? null) ? $options['children'] : [];
    }

    /**
     * Normalize embedded nested child.
     *
     * @param array $child
     *
     * @return object
     */
    private function normalizeEmbeddedNestedChild(array $child): object
    {
        $question = (object)[
            'noi_dung' => $child['noi_dung'] ?? $child['content'] ?? '',
            'loai' => strtoupper((string)($child['loai'] ?? $child['type'] ?? 'CHON_MOT')),
            'giai_thich' => $child['giai_thich'] ?? $child['explanation'] ?? null,
            'dap_an_dung' => null,
            'options_json' => null,
            'pairs_json' => null,
        ];

        $options = collect($child['options'] ?? $child['answers'] ?? [])
            ->map(function ($option, $index) use (&$question) {
                $label = strtoupper((string)($option['label'] ?? self::LETTERS[$index] ?? ($index + 1)));

                if (!empty($option['is_correct'])) {
                    $question->dap_an_dung = trim(($question->dap_an_dung ? $question->dap_an_dung . ',' : '') . $label, ',');
                }

                return [
                    'label' => $label,
                    'text' => $option['text'] ?? $option['content'] ?? '',
                    'is_correct' => !empty($option['is_correct']),
                ];
            })
            ->filter(fn ($option) => '' !== trim((string)($option['text'] ?? '')))
            ->values()
            ->all();

        foreach (array_slice($options, 0, 4) as $index => $option) {
            $field = 'dap_an_' . strtolower(self::LETTERS[$index]);
            $question->{$field} = $option['text'];
        }

        $question->options_json = !empty($options) ? json_encode($options, JSON_UNESCAPED_UNICODE) : null;

        return $question;
    }

    /**
     * Normalize submitted options.
     *
     * @param array $rawOptions
     * @param bool $allowImageOnly
     * @param bool $allowEmptyText
     *
     * @return array
     */
    private function normalizeSubmittedOptions($rawOptions, bool $allowImageOnly = false, bool $allowEmptyText = false): array
    {
        if (!is_array($rawOptions)) {
            return [];
        }

        return collect($rawOptions)->map(function ($option, $idx) use ($allowImageOnly, $allowEmptyText) {
            if (!is_array($option)) {
                return null;
            }

            $text = trim((string)($option['text'] ?? ''));
            $image = trim((string)($option['image'] ?? ''));

            if ('' === $text && !$allowEmptyText && (!$allowImageOnly || '' === $image)) {
                return null;
            }

            $normalized = [
                'label' => self::LETTERS[$idx] ?? (string)($idx + 1),
                'text' => '' === $text && !$allowEmptyText ? 'Lựa chọn ' . (self::LETTERS[$idx] ?? (string)($idx + 1)) : $text,
                'is_correct' => !empty($option['is_correct']),
            ];

            if ($allowImageOnly) {
                $normalized['image'] = $image;
            }

            return $normalized;
        })->filter()->values()->all();
    }

    /**
     * @param Request $request
     *
     * @return int
     */
    public function createGroup(Request $request): int
    {
        return $this->questionGroupService->createGroup($request);
    }

    public function updateGroup(int $id, Request $request): bool
    {
        return $this->questionGroupService->updateGroup($id, $request);
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function deleteGroup(int $id): bool
    {
        return $this->questionGroupService->deleteGroup($id);
    }

    /**
     * Shuffle group items.
     *
     * @param int $id
     *
     * @return void
     */
    public function shuffleGroupItems(int $id): void
    {
        $this->questionGroupService->shuffleGroupItems($id);
    }

    /**
     * Normalize submitted pairs.
     *
     * @param array $rawPairs
     *
     * @return array
     */
    private function normalizeSubmittedPairs($rawPairs): array
    {
        if (!is_array($rawPairs)) {
            return [];
        }

        return collect($rawPairs)->map(function ($pair) {
            if (!is_array($pair)) {
                return null;
            }

            $left = trim((string)($pair['left'] ?? ''));
            $right = trim((string)($pair['right'] ?? ''));

            if ('' === $left && '' === $right) {
                return null;
            }

            return ['left' => $left, 'right' => $right];
        })->filter()->values()->all();
    }

    /**
     * Build clean content display string/HTML for list view when noi_dung is empty or media-only.
     *
     * @param object $question
     *
     * @return string
     */
    private function buildQuestionContentDisplay(object $question): string
    {
        $questionType = (string)($question->loai ?? '');

        if (in_array($questionType, ['AUDIO_CHON_TRANH', 'AUDIO_TRAC_NGHIEM'], true)) {
            return 'Audio';
        }

        if (in_array($questionType, ['CHON_HINH_ANH', 'VUNG_NONG'], true)) {
            return 'Hình ảnh';
        }

        $rawContent = (string)($question->noi_dung ?? '');
        $stripped = trim(strip_tags(html_entity_decode($rawContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $stripped = preg_replace('/\s+/', ' ', $stripped);

        if ('' !== $stripped) {
            return $rawContent;
        }

        $optionsJson = json_decode((string)($question->options_json ?? ''), true);

        if (is_array($optionsJson)) {
            $audioUrl = $optionsJson['audio'] ?? $optionsJson['url'] ?? $optionsJson['audio_url'] ?? null;
            $imageUrl = $optionsJson['image'] ?? $optionsJson['file_path'] ?? $optionsJson['image_url'] ?? null;

            if (!$imageUrl) {
                $optionsList = $optionsJson['options'] ?? (isset($optionsJson[0]) ? $optionsJson : []);

                if (is_array($optionsList)) {
                    foreach ($optionsList as $opt) {
                        if (is_array($opt) && !empty($opt['image'])) {
                            $imageUrl = $opt['image'];
                            break;
                        }
                    }
                }
            }

            if ($audioUrl) {
                return 'Audio';
            }

            if ($imageUrl) {
                return 'Hình ảnh';
            }
        }

        $pairsJson = json_decode((string)($question->pairs_json ?? ''), true);

        if (is_array($pairsJson) && !empty($pairsJson)) {
            return '<span style="color:#059669;font-weight:600;font-size:12px"><i class="fa fa-link"></i> Câu hỏi nối cặp (' . count($pairsJson) . ' cặp)</span>';
        }

        if (!empty($question->mo_ta) && '' !== trim(strip_tags((string)$question->mo_ta))) {
            return '<span style="color:#475569;font-weight:600;font-size:12px">' . htmlspecialchars(trim((string)$question->mo_ta)) . '</span>';
        }

        if (in_array((string)($question->loai ?? ''), ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM', 'CUM_CAU_HOI'], true)) {
            return '<span style="color:#6366f1;font-weight:600;font-size:12px"><i class="fa fa-folder-open-o"></i> Cụm câu hỏi / Đoạn văn</span>';
        }

        return '<span style="color:#94a3b8;font-style:italic;font-size:12px">[Câu hỏi Đa phương tiện / Hình ảnh / Audio]</span>';
    }
}

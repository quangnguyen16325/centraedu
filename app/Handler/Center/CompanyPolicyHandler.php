<?php

namespace App\Handler\Center;

use App\Constants\CenterTeacherDashboardConstants;
use App\Constants\CommonConstants;
use App\Constants\CompanyPolicyConstants;
use App\Constants\EmailTemplateConstants;
use App\Repository\Center\CompanyPolicyRepository;
use App\Validators\Request\CenterCompanyPolicyValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use stdClass;

class CompanyPolicyHandler
{
    public function __construct(
        private readonly CompanyPolicyRepository $repository,
        private readonly CenterCompanyPolicyValidator $validator
    ) {
    }

    /**
     * Build full index page payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexPageData(Request $request): array
    {
        $filters = $this->validator->validateFilters($request);

        return array_merge(
            $this->getListData($filters),
            $this->getViewConfig(),
            ['filters' => $filters]
        );
    }

    /**
     * Build create form page payload.
     *
     * @return array
     */
    public function getCreatePageData(): array
    {
        return array_merge($this->getFormViewConfig(), [
            'pageTitle' => CompanyPolicyConstants::CREATE_PAGE_TITLE,
            'pageSubtitle' => CompanyPolicyConstants::CREATE_PAGE_SUBTITLE,
            'submitButtonLabel' => CompanyPolicyConstants::SUBMIT_CREATE_LABEL,
            'formActionRoute' => CompanyPolicyConstants::ROUTE_STORE,
            'formActionParams' => [],
            'formIconClass' => CompanyPolicyConstants::ICON_CREATE,
            'policy' => $this->emptyPolicyFormValues(),
        ]);
    }

    /**
     * Resolve edit page view or not-found redirect.
     *
     * @param int $id
     *
     * @return Factory|View|Application|RedirectResponse
     */
    public function processEdit(int $id): Factory|View|Application|RedirectResponse
    {
        $data = $this->buildEditPageData($id);

        if ($data === null) {
            return redirect()
                ->route(CompanyPolicyConstants::ROUTE_INDEX)
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    CompanyPolicyConstants::MESSAGE_NOT_FOUND
                );
        }

        return view(CompanyPolicyConstants::VIEW_FORM, $data);
    }

    /**
     * Validate and store a new company policy.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function processStore(Request $request): RedirectResponse
    {
        $validated = $this->validator->validateSave($request);

        try {
            $this->createPolicy($validated);
        } catch (Exception $e) {
            return redirect()
                ->route(CompanyPolicyConstants::ROUTE_CREATE)
                ->withInput()
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    CompanyPolicyConstants::MESSAGE_CREATE_FAILED
                );
        }

        return redirect()
            ->route(CompanyPolicyConstants::ROUTE_INDEX)
            ->with(
                CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS,
                CompanyPolicyConstants::MESSAGE_CREATED
            );
    }

    /**
     * Validate and update an existing company policy.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function processUpdate(Request $request, int $id): RedirectResponse
    {
        $existing = $this->repository->findById($id);

        if (!$existing) {
            return redirect()
                ->route(CompanyPolicyConstants::ROUTE_INDEX)
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    CompanyPolicyConstants::MESSAGE_NOT_FOUND
                );
        }

        $validated = $this->validator->validateSave($request);

        try {
            $this->updatePolicy($id, $validated);
        } catch (Exception $e) {
            return redirect()
                ->route(CompanyPolicyConstants::ROUTE_EDIT, ['id' => $id])
                ->withInput()
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    CompanyPolicyConstants::MESSAGE_UPDATE_FAILED
                );
        }

        return redirect()
            ->route(CompanyPolicyConstants::ROUTE_INDEX)
            ->with(
                CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS,
                CompanyPolicyConstants::MESSAGE_UPDATED
            );
    }

    /**
     * Delete an existing company policy.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function processDestroy(int $id): RedirectResponse
    {
        $existing = $this->repository->findById($id);

        if (!$existing) {
            return redirect()
                ->route(CompanyPolicyConstants::ROUTE_INDEX)
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    CompanyPolicyConstants::MESSAGE_NOT_FOUND
                );
        }

        try {
            $this->repository->deletePolicy($id);
        } catch (Exception $e) {
            return redirect()
                ->route(CompanyPolicyConstants::ROUTE_INDEX)
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    CompanyPolicyConstants::MESSAGE_DELETE_FAILED
                );
        }

        return redirect()
            ->route(CompanyPolicyConstants::ROUTE_INDEX)
            ->with(
                CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS,
                CompanyPolicyConstants::MESSAGE_DELETED
            );
    }

    /**
     * Get company policy list data for view.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getListData(array $filters): array
    {
        try {
            $rows = $this->repository->getPolicies($filters);
            $firstItem = $rows->firstItem() ?? 0;
            $rows->setCollection(
                $rows->getCollection()->values()->map(
                    function (stdClass $row, int $index) use ($firstItem) {
                        $enriched = $this->enrichPolicyRow($row);
                        $enriched->stt = $firstItem + $index;

                        return $enriched;
                    }
                )
            );
            $statusCounts = $this->normalizeStatusCounts($this->repository->countByStatus());
            $loadError = false;
        } catch (Exception $e) {
            $rows = $this->emptyPaginator();
            $statusCounts = $this->normalizeStatusCounts([]);
            $loadError = true;
        }

        return [
            'rows' => $rows,
            'statusCounts' => $statusCounts,
            'totalCount' => $this->sumStatusCounts($statusCounts),
            'loadError' => $loadError,
            'isEmptyList' => !$loadError && $rows->total() === 0,
        ];
    }

    /**
     * Get view configuration for company policy list.
     *
     * @return array
     */
    public function getViewConfig(): array
    {
        return [
            'pageTitle' => CompanyPolicyConstants::PAGE_TITLE,
            'pageSubtitle' => CompanyPolicyConstants::PAGE_SUBTITLE,
            'createPageTitle' => CompanyPolicyConstants::CREATE_PAGE_TITLE,
            'editPageTitle' => CompanyPolicyConstants::EDIT_PAGE_TITLE,
            'emptyMessage' => CompanyPolicyConstants::EMPTY_MESSAGE,
            'errorMessage' => CompanyPolicyConstants::ERROR_MESSAGE,
            'searchPlaceholder' => CompanyPolicyConstants::SEARCH_PLACEHOLDER,
            'filterAllStatus' => CompanyPolicyConstants::FILTER_ALL_STATUS,
            'filterAllType' => CompanyPolicyConstants::FILTER_ALL_TYPE,
            'filterLabel' => CompanyPolicyConstants::FILTER_LABEL,
            'loadingLabel' => CompanyPolicyConstants::LOADING_LABEL,
            'totalLabel' => CompanyPolicyConstants::TOTAL_LABEL,
            'createButtonLabel' => CompanyPolicyConstants::CREATE_BUTTON_LABEL,
            'submitCreateLabel' => CompanyPolicyConstants::SUBMIT_CREATE_LABEL,
            'submitUpdateLabel' => CompanyPolicyConstants::SUBMIT_UPDATE_LABEL,
            'cancelButtonLabel' => CompanyPolicyConstants::CANCEL_BUTTON_LABEL,
            'editButtonLabel' => CompanyPolicyConstants::EDIT_BUTTON_LABEL,
            'savingLabel' => CompanyPolicyConstants::SAVING_LABEL,
            'titleMaxLength' => CompanyPolicyConstants::TITLE_MAX_LENGTH,
            'columnStt' => CompanyPolicyConstants::COLUMN_STT,
            'columnTitle' => CompanyPolicyConstants::COLUMN_TITLE,
            'columnContent' => CompanyPolicyConstants::COLUMN_CONTENT,
            'columnType' => CompanyPolicyConstants::COLUMN_TYPE,
            'columnStatus' => CompanyPolicyConstants::COLUMN_STATUS,
            'columnCreatedAt' => CompanyPolicyConstants::COLUMN_CREATED_AT,
            'columnUpdatedAt' => CompanyPolicyConstants::COLUMN_UPDATED_AT,
            'columnActions' => CompanyPolicyConstants::COLUMN_ACTIONS,
            'statusLabels' => CompanyPolicyConstants::STATUS_LABELS,
            'statuses' => CompanyPolicyConstants::STATUSES,
            'statusActive' => CompanyPolicyConstants::STATUS_ACTIVE,
            'statusInactive' => CompanyPolicyConstants::STATUS_INACTIVE,
            'typeLabels' => CompanyPolicyConstants::TYPE_LABELS,
            'types' => CompanyPolicyConstants::TYPES,
            'typeSelectOptions' => $this->buildSelectOptions(
                CompanyPolicyConstants::TYPES,
                CompanyPolicyConstants::TYPE_LABELS
            ),
            'statusSelectOptions' => $this->buildSelectOptions(
                CompanyPolicyConstants::STATUSES,
                CompanyPolicyConstants::STATUS_LABELS
            ),
            'indexRoute' => CompanyPolicyConstants::ROUTE_INDEX,
            'createRoute' => CompanyPolicyConstants::ROUTE_CREATE,
            'storeRoute' => CompanyPolicyConstants::ROUTE_STORE,
            'editRoute' => CompanyPolicyConstants::ROUTE_EDIT,
            'updateRoute' => CompanyPolicyConstants::ROUTE_UPDATE,
            'destroyRoute' => CompanyPolicyConstants::ROUTE_DESTROY,
            'deleteButtonLabel' => CompanyPolicyConstants::DELETE_BUTTON_LABEL,
            'viewButtonLabel' => CompanyPolicyConstants::VIEW_BUTTON_LABEL,
            'confirmDeleteTitle' => CompanyPolicyConstants::CONFIRM_DELETE_TITLE,
            'confirmDeleteMessage' => CompanyPolicyConstants::CONFIRM_DELETE_MESSAGE,
            'flashKeyError' => CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
            'flashKeySuccess' => CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS,
        ];
    }

    /**
     * Build public policy page data by policy type.
     *
     * @param string $type
     *
     * @return array|null
     */
    public function getPublicPageData(string $type): ?array
    {
        $policy = $this->repository->findActiveByType($type);

        if (!$policy) {
            return null;
        }

        return [
            'policy' => $policy,
            'contentHtml' => $this->toDisplayHtml((string)$policy->content),
            'typeLabel' => CompanyPolicyConstants::TYPE_LABELS[$type] ?? $policy->title,
            'updatedAtLabel' => $this->formatDateTime($policy->updated_at ?? $policy->created_at),
        ];
    }

    /**
     * Create a new company policy.
     *
     * @param array $validated
     *
     * @throws Exception
     *
     * @return int
     */
    private function createPolicy(array $validated): int
    {
        $now = Carbon::now();
        $payload = $this->buildSavePayload($validated);
        $payload['created_by'] = $this->resolveCreatedBy();
        $payload['created_at'] = $now;
        $payload['updated_at'] = $now;

        return $this->repository->insertPolicy($payload);
    }

    /**
     * Build edit form page payload.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function buildEditPageData(int $id): ?array
    {
        $policy = $this->repository->findById($id);

        if (!$policy) {
            return null;
        }

        return array_merge($this->getFormViewConfig(), [
            'pageTitle' => CompanyPolicyConstants::EDIT_PAGE_TITLE,
            'pageSubtitle' => CompanyPolicyConstants::EDIT_PAGE_SUBTITLE,
            'submitButtonLabel' => CompanyPolicyConstants::SUBMIT_UPDATE_LABEL,
            'formActionRoute' => CompanyPolicyConstants::ROUTE_UPDATE,
            'formActionParams' => ['id' => $id],
            'formIconClass' => CompanyPolicyConstants::ICON_EDIT,
            'policy' => $this->mapPolicyToFormValues($policy),
        ]);
    }

    /**
     * Update an existing company policy.
     *
     * @param int $id
     * @param array $validated
     *
     * @throws Exception
     *
     * @return void
     */
    private function updatePolicy(int $id, array $validated): void
    {
        $payload = $this->buildSavePayload($validated);
        $payload['updated_at'] = Carbon::now();

        $this->repository->updatePolicy($id, $payload);
    }

    /**
     * Build shared save payload from validated input.
     *
     * @param array $validated
     *
     * @return array
     */
    private function buildSavePayload(array $validated): array
    {
        return [
            'title' => trim((string) $validated['title']),
            'content' => (string) $validated['content'],
            'type' => (string) $validated['type'],
            'status' => (string) $validated['status'],
        ];
    }

    /**
     * Build shared form view configuration.
     *
     * @return array
     */
    private function getFormViewConfig(): array
    {
        return [
            'cancelButtonLabel' => CompanyPolicyConstants::CANCEL_BUTTON_LABEL,
            'requiredMark' => CompanyPolicyConstants::REQUIRED_MARK,
            'savingLabel' => CompanyPolicyConstants::SAVING_LABEL,
            'fieldTitleLabel' => CompanyPolicyConstants::COLUMN_TITLE,
            'fieldContentLabel' => CompanyPolicyConstants::COLUMN_CONTENT,
            'fieldTypeLabel' => CompanyPolicyConstants::COLUMN_TYPE,
            'fieldStatusLabel' => CompanyPolicyConstants::COLUMN_STATUS,
            'typeOptions' => $this->buildSelectOptions(
                CompanyPolicyConstants::TYPES,
                CompanyPolicyConstants::TYPE_LABELS
            ),
            'statusOptions' => $this->buildSelectOptions(
                CompanyPolicyConstants::STATUSES,
                CompanyPolicyConstants::STATUS_LABELS
            ),
            'titleMaxLength' => CompanyPolicyConstants::TITLE_MAX_LENGTH,
            'indexRoute' => CompanyPolicyConstants::ROUTE_INDEX,
            'flashKeyError' => CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
        ];
    }

    /**
     * Build empty form values for create page.
     *
     * @return array
     */
    private function emptyPolicyFormValues(): array
    {
        return [
            'id' => null,
            'title' => '',
            'content' => '',
            'type' => CompanyPolicyConstants::TYPE_OTHER,
            'status' => CompanyPolicyConstants::STATUS_ACTIVE,
        ];
    }

    /**
     * Map policy row to form values.
     *
     * @param stdClass $policy
     *
     * @return array
     */
    private function mapPolicyToFormValues(stdClass $policy): array
    {
        return [
            'id' => (int) $policy->id,
            'title' => (string) ($policy->title ?? ''),
            'content' => (string) ($policy->content ?? ''),
            'type' => (string) ($policy->type ?? CompanyPolicyConstants::TYPE_OTHER),
            'status' => (string) ($policy->status ?? CompanyPolicyConstants::STATUS_ACTIVE),
        ];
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
     * Resolve current actor for created_by.
     *
     * @return string
     */
    private function resolveCreatedBy(): string
    {
        return (string) (
            session('emailtrungtam')
            ?: session('emailadmin')
            ?: session('admin_email')
            ?: EmailTemplateConstants::CREATED_BY_FALLBACK
        );
    }

    /**
     * Enrich policy row with display-ready fields.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function enrichPolicyRow(stdClass $row): stdClass
    {
        $status = (string) ($row->status ?? CompanyPolicyConstants::STATUS_INACTIVE);
        $type = (string) ($row->type ?? CompanyPolicyConstants::TYPE_OTHER);

        $row->status_label = CompanyPolicyConstants::STATUS_LABELS[$status]
            ?? CompanyPolicyConstants::STATUS_LABELS[CompanyPolicyConstants::STATUS_INACTIVE];
        $row->status_badge_class = CompanyPolicyConstants::STATUS_BADGE_CLASSES[$status]
            ?? CompanyPolicyConstants::STATUS_BADGE_CLASSES[CompanyPolicyConstants::STATUS_INACTIVE];
        $row->type_label = CompanyPolicyConstants::TYPE_LABELS[$type]
            ?? CompanyPolicyConstants::TYPE_LABELS[CompanyPolicyConstants::TYPE_OTHER];
        $row->title_display = $row->title
            ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $row->created_at_display = $this->formatDateTime($row->created_at ?? null);
        $row->updated_at_display = $this->formatDateTime($row->updated_at ?? null);

        return $row;
    }

    /**
     * Format datetime for list display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatDateTime(mixed $value): string
    {
        if ($value === null || $value === '') {
            return CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        }

        return Carbon::parse($value)->format(
            CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT
        );
    }

    /**
     * Convert stored policy content to displayable HTML.
     *
     * @param string $content
     *
     * @return string
     */
    private function toDisplayHtml(string $content): string
    {
        if ($content === strip_tags($content)) {
            return nl2br(e($content));
        }

        return $content;
    }

    /**
     * Normalize status counts for all known statuses.
     *
     * @param array $counts
     *
     * @return array
     */
    private function normalizeStatusCounts(array $counts): array
    {
        $normalized = [];

        foreach (CompanyPolicyConstants::STATUSES as $status) {
            $normalized[$status] = (int) ($counts[$status] ?? 0);
        }

        return $normalized;
    }

    /**
     * Sum status counts.
     *
     * @param array $statusCounts
     *
     * @return int
     */
    private function sumStatusCounts(array $statusCounts): int
    {
        return (int) array_sum($statusCounts);
    }

    /**
     * Build empty paginator for error/empty fallback.
     *
     * @return LengthAwarePaginator
     */
    private function emptyPaginator(): LengthAwarePaginator
    {
        return new Paginator(
            [],
            0,
            CommonConstants::DEFAULT_PAGINATION_LIMIT,
            1,
            ['path' => CompanyPolicyConstants::INDEX_PATH]
        );
    }
}

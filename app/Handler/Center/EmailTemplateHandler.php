<?php

namespace App\Handler\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Constants\CommonConstants;
use App\Constants\EmailTemplateConstants;
use App\Repository\Center\EmailTemplateRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\EmailTemplateService;
use App\Traits\JsonApiTrait;
use App\Validators\Center\EmailTemplateValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Str;
use stdClass;
use Throwable;

class EmailTemplateHandler
{
    use JsonApiTrait;

    /**
     * @param EmailTemplateRepository $repository
     * @param EmailTemplateValidator $validator
     * @param EmailTemplateService $service
     * @param CenterAutoNotificationService $autoNotificationService
     */
    public function __construct(
        private readonly EmailTemplateRepository $repository,
        private readonly EmailTemplateValidator $validator,
        private readonly EmailTemplateService $service,
        private readonly CenterAutoNotificationService $autoNotificationService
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
     * Get email template list data for view.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getListData(array $filters): array
    {
        $status = $filters['status'] ?? null;
        $search = $filters['search'] ?? null;
        $category = $filters['category'] ?? null;

        try {
            $rows = $this->repository->getTemplates($status, $search, $category);
            $rows->setCollection(
                $rows->getCollection()->map(
                    fn (stdClass $row) => $this->enrichTemplateRow($row)
                )
            );
            $statusCounts = $this->normalizeStatusCounts($this->repository->countByStatus());
            $loadError = false;
        } catch (Exception $e) {
            report($e);
            $rows = $this->emptyPaginator();
            $statusCounts = $this->normalizeStatusCounts([]);
            $loadError = true;
        }

        return [
            'rows' => $rows,
            'statusCounts' => $statusCounts,
            'totalCount' => $this->sumStatusCounts($statusCounts),
            'loadError' => $loadError,
        ];
    }

    /**
     * Get view configuration for email template list.
     *
     * @return array
     */
    public function getViewConfig(): array
    {
        return [
            'pageTitle' => EmailTemplateConstants::PAGE_TITLE,
            'pageSubtitle' => EmailTemplateConstants::PAGE_SUBTITLE,
            'emptyMessage' => EmailTemplateConstants::EMPTY_MESSAGE,
            'errorMessage' => EmailTemplateConstants::ERROR_MESSAGE,
            'searchPlaceholder' => EmailTemplateConstants::SEARCH_PLACEHOLDER,
            'filterAllStatus' => EmailTemplateConstants::FILTER_ALL_STATUS,
            'filterLabel' => EmailTemplateConstants::FILTER_LABEL,
            'loadingLabel' => EmailTemplateConstants::LOADING_LABEL,
            'totalLabel' => EmailTemplateConstants::TOTAL_LABEL,
            'createButtonLabel' => EmailTemplateConstants::CREATE_BUTTON_LABEL,
            'columnStt' => EmailTemplateConstants::COLUMN_STT,
            'columnLanguage' => EmailTemplateConstants::COLUMN_LANGUAGE,
            'columnName' => EmailTemplateConstants::COLUMN_NAME,
            'columnSubject' => EmailTemplateConstants::COLUMN_SUBJECT,
            'columnStatus' => EmailTemplateConstants::COLUMN_STATUS,
            'columnCreatedAt' => EmailTemplateConstants::COLUMN_CREATED_AT,
            'columnUpdatedAt' => EmailTemplateConstants::COLUMN_UPDATED_AT,
            'columnAction' => EmailTemplateConstants::COLUMN_ACTION,
            'statusLabels' => EmailTemplateConstants::STATUS_LABELS,
            'statuses' => EmailTemplateConstants::STATUSES,
            'statusOptions' => $this->buildSelectOptions(
                EmailTemplateConstants::STATUSES,
                EmailTemplateConstants::STATUS_LABELS
            ),
            'statusActive' => EmailTemplateConstants::STATUS_ACTIVE,
            'statusInactive' => EmailTemplateConstants::STATUS_INACTIVE,
            'categoryOptions' => $this->buildSelectOptions(
                EmailTemplateConstants::CATEGORIES,
                EmailTemplateConstants::CATEGORY_LABELS
            ),
            'filterAllCategory' => EmailTemplateConstants::FILTER_ALL_CATEGORY,
            'indexRoute' => EmailTemplateConstants::ROUTE_INDEX,
            'createRoute' => EmailTemplateConstants::ROUTE_CREATE,
            'showRoute' => EmailTemplateConstants::ROUTE_SHOW,
            'editRoute' => EmailTemplateConstants::ROUTE_EDIT,
            'destroyRoute' => EmailTemplateConstants::ROUTE_DESTROY,
            'sendRoute' => EmailTemplateConstants::ROUTE_SEND,
        ];
    }

    /**
     * Get view data for create email template form.
     *
     * @return array
     */
    public function getCreateViewData(): array
    {
        return [
            'pageTitle' => EmailTemplateConstants::CREATE_PAGE_TITLE,
            'pageSubtitle' => EmailTemplateConstants::CREATE_PAGE_SUBTITLE,
            'submitButtonLabel' => EmailTemplateConstants::SUBMIT_BUTTON_LABEL,
            'cancelButtonLabel' => EmailTemplateConstants::CANCEL_BUTTON_LABEL,
            'requiredMark' => EmailTemplateConstants::REQUIRED_MARK,
            'fieldLanguageLabel' => EmailTemplateConstants::COLUMN_LANGUAGE,
            'fieldNameLabel' => EmailTemplateConstants::COLUMN_NAME,
            'fieldSubjectLabel' => EmailTemplateConstants::FIELD_SUBJECT_LABEL,
            'fieldBodyLabel' => EmailTemplateConstants::FIELD_BODY_LABEL,
            'fieldStatusLabel' => EmailTemplateConstants::COLUMN_STATUS,
            'fieldCategoryLabel' => EmailTemplateConstants::FIELD_CATEGORY_LABEL,
            'categoryOptions' => $this->buildSelectOptions(
                EmailTemplateConstants::CATEGORIES,
                EmailTemplateConstants::CATEGORY_LABELS
            ),
            'defaultCategory' => EmailTemplateConstants::CATEGORY_CAMPAIGN,
            'systemCategory' => EmailTemplateConstants::CATEGORY_SYSTEM,
            'systemVariables' => CenterNotificationSettingConstants::allowedVariables(),
            'languageOptions' => $this->buildSelectOptions(
                EmailTemplateConstants::LANGUAGES,
                EmailTemplateConstants::LANGUAGE_LABELS
            ),
            'statusOptions' => $this->buildSelectOptions(
                EmailTemplateConstants::STATUSES,
                EmailTemplateConstants::STATUS_LABELS
            ),
            'defaultLanguage' => EmailTemplateConstants::LANGUAGE_VI,
            'defaultStatus' => EmailTemplateConstants::STATUS_ACTIVE,
            'formRoute' => EmailTemplateConstants::ROUTE_STORE,
            'uploadImageRoute' => EmailTemplateConstants::ROUTE_UPLOAD_IMAGE,
            'indexRoute' => EmailTemplateConstants::ROUTE_INDEX,
            'flashKeyError' => CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
            'nameMaxLength' => EmailTemplateConstants::NAME_MAX_LENGTH,
            'subjectMaxLength' => EmailTemplateConstants::SUBJECT_MAX_LENGTH,
            'template' => null,
        ];
    }

    /**
     * Get view data for edit email template form.
     *
     * @param int $id
     *
     * @return array
     */
    public function getEditViewData(int $id): array
    {
        $template = $this->repository->findById($id);
        abort_if(!$template, 404);

        return array_merge($this->getCreateViewData(), [
            'pageTitle' => EmailTemplateConstants::EDIT_PAGE_TITLE,
            'pageSubtitle' => EmailTemplateConstants::EDIT_PAGE_SUBTITLE,
            'submitButtonLabel' => EmailTemplateConstants::UPDATE_BUTTON_LABEL,
            'formRoute' => EmailTemplateConstants::ROUTE_UPDATE,
            'template' => $template,
        ]);
    }

    /**
     * Get view data for email template details.
     *
     * @param int $id
     *
     * @return array
     */
    public function getShowViewData(int $id): array
    {
        $template = $this->repository->findById($id);
        abort_if(!$template, 404);
        $template->body = $this->service->normalizeEmbeddedLinks((string)$template->body);

        return [
            'template' => $this->enrichTemplateRow($template),
            'pageTitle' => EmailTemplateConstants::PAGE_TITLE,
            'indexRoute' => EmailTemplateConstants::ROUTE_INDEX,
            'editRoute' => EmailTemplateConstants::ROUTE_EDIT,
        ];
    }

    /**
     * Persist validated template and return redirect response.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function processStore(Request $request): RedirectResponse
    {
        $validated = $this->validator->validateCreate($request);

        try {
            $this->createTemplate($validated);
        } catch (Exception $e) {
            return redirect()
                ->route(EmailTemplateConstants::ROUTE_CREATE)
                ->withInput()
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    EmailTemplateConstants::MESSAGE_CREATE_FAILED
                );
        }

        return redirect()
            ->route(EmailTemplateConstants::ROUTE_INDEX)
            ->with(
                CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS,
                EmailTemplateConstants::MESSAGE_CREATED
            )
            ->with(
                EmailTemplateConstants::FLASH_LEVEL_KEY,
                CenterNotificationConstants::TYPE_SUCCESS
            );
    }

    /**
     * Update validated template and return redirect response.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function processUpdate(int $id, Request $request): RedirectResponse
    {
        $template = $this->repository->findById($id);
        abort_if(!$template, 404);
        $validated = $this->validator->validateCreate($request);

        try {
            $this->repository->updateTemplate($id, [
                'language' => (string)$validated['language'],
                'category' => (string)$validated['category'],
                'name' => trim((string)$validated['name']),
                'subject' => trim((string)$validated['subject']),
                'body' => (string)$validated['body'],
                'status' => $validated['status'] ?? EmailTemplateConstants::STATUS_ACTIVE,
                'updated_at' => Carbon::now(),
            ]);
        } catch (Exception $e) {
            report($e);

            return redirect()
                ->route(EmailTemplateConstants::ROUTE_EDIT, ['id' => $id])
                ->withInput()
                ->with(
                    CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
                    EmailTemplateConstants::MESSAGE_UPDATE_FAILED
                );
        }

        return redirect()
            ->route(EmailTemplateConstants::ROUTE_INDEX)
            ->with(
                CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS,
                EmailTemplateConstants::MESSAGE_UPDATED
            )
            ->with(
                EmailTemplateConstants::FLASH_LEVEL_KEY,
                CenterNotificationConstants::TYPE_SUCCESS
            );
    }

    /**
     * Delete template and return redirect response.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function processDestroy(int $id): RedirectResponse
    {
        $template = $this->repository->findById($id);
        abort_if(!$template, 404);

        try {
            $deleted = $this->repository->deleteTemplate($id);
        } catch (Exception $e) {
            report($e);
            $deleted = false;
        }

        $flashKey = $deleted
            ? CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS
            : CenterTeacherDashboardConstants::FLASH_KEY_ERROR;
        $message = $deleted
            ? EmailTemplateConstants::MESSAGE_DELETED
            : EmailTemplateConstants::MESSAGE_DELETE_FAILED;

        return redirect()
            ->route(EmailTemplateConstants::ROUTE_INDEX)
            ->with($flashKey, $message);
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadImage(Request $request): JsonResponse
    {
        $image = $this->validator->validateImageUpload($request);

        try {
            $url = $this->service->uploadImage($image);
        } catch (Throwable $e) {
            report($e);
            $this->throwJsonBadRequest('Không thể tải hình ảnh lên.');
        }

        return $this->jsonSuccess('Tải hình ảnh lên thành công.', ['url' => $url]);
    }

    /**
     * @param int $id
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function sendTemplate(int $id, Request $request): JsonResponse
    {
        $validated = $this->validator->validateSend($request);
        $template = $this->repository->findById($id);

        if (!$template) {
            $this->throwJsonNotFound('Không tìm thấy mẫu Email.');
        }

        $content = EmailTemplateConstants::CATEGORY_SYSTEM === ($template->category ?? null)
            ? $this->autoNotificationService->renderSample($template)
            : ['subject' => (string)$template->subject, 'body' => (string)$template->body];

        try {
            $this->service->send(
                $validated['email'],
                $content['subject'],
                $content['body']
            );
        } catch (Throwable $e) {
            report($e);
            $this->throwJsonBadRequest('Không thể gửi Email. Vui lòng kiểm tra cấu hình mail.');
        }

        return $this->jsonSuccess('Đã gửi Email thành công.');
    }

    /**
     * Create a new email template.
     *
     * @param array $validated
     *
     * @throws Exception
     *
     * @return int
     */
    public function createTemplate(array $validated): int
    {
        $language = (string)$validated['language'];
        $category = (string)($validated['category'] ?? EmailTemplateConstants::CATEGORY_CAMPAIGN);
        $name = trim((string)$validated['name']);
        $subject = trim((string)$validated['subject']);
        $body = (string)$validated['body'];
        $status = $validated['status'] ?? EmailTemplateConstants::STATUS_ACTIVE;
        $now = Carbon::now();

        return $this->repository->insertTemplate([
            'code' => $this->buildUniqueCode($language, $name),
            'language' => $language,
            'category' => $category,
            'name' => $name,
            'subject' => $subject,
            'body' => $body,
            'status' => $status,
            'created_by' => $this->resolveCreatedBy(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * Enrich template row with display-ready fields.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function enrichTemplateRow(stdClass $row): stdClass
    {
        $status = (string)($row->status ?? EmailTemplateConstants::STATUS_INACTIVE);
        $language = (string)($row->language ?? EmailTemplateConstants::LANGUAGE_VI);

        $row->status_label = EmailTemplateConstants::STATUS_LABELS[$status]
            ?? EmailTemplateConstants::STATUS_LABELS[EmailTemplateConstants::STATUS_INACTIVE];
        $row->status_badge_class = EmailTemplateConstants::STATUS_BADGE_CLASSES[$status]
            ?? EmailTemplateConstants::STATUS_BADGE_CLASSES[EmailTemplateConstants::STATUS_INACTIVE];
        $category = (string)($row->category ?? EmailTemplateConstants::CATEGORY_CAMPAIGN);

        $row->language_label = EmailTemplateConstants::LANGUAGE_LABELS[$language]
            ?? $language;
        $row->category_label = EmailTemplateConstants::CATEGORY_LABELS[$category]
            ?? EmailTemplateConstants::CATEGORY_LABELS[EmailTemplateConstants::CATEGORY_CAMPAIGN];
        $row->category_badge_class = EmailTemplateConstants::CATEGORY_BADGE_CLASSES[$category]
            ?? EmailTemplateConstants::CATEGORY_BADGE_CLASSES[EmailTemplateConstants::CATEGORY_CAMPAIGN];
        $row->created_at_display = $this->formatDateTime($row->created_at ?? null);
        $row->updated_at_display = $this->formatDateTime($row->updated_at ?? null);
        $row->name_display = $row->name ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $row->subject_display = $row->subject ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;

        return $row;
    }

    /**
     * Build select options from value list and label map.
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
     * Build a unique template code from language and name.
     *
     * @param string $language
     * @param string $name
     *
     * @return string
     */
    private function buildUniqueCode(string $language, string $name): string
    {
        $slug = Str::slug($name);

        if ('' === $slug) {
            $slug = EmailTemplateConstants::CODE_FALLBACK_SLUG;
        }

        $base = mb_substr(
            $language . '_' . $slug,
            0,
            EmailTemplateConstants::CODE_MAX_LENGTH
        );
        $code = $base;
        $suffix = 1;

        while ($this->repository->codeExists($code)) {
            $suffixText = '_' . $suffix;
            $code = mb_substr(
                $base,
                0,
                EmailTemplateConstants::CODE_MAX_LENGTH - mb_strlen($suffixText)
            ) . $suffixText;
            $suffix++;
        }

        return $code;
    }

    /**
     * Resolve current actor for created_by.
     *
     * @return string
     */
    private function resolveCreatedBy(): string
    {
        return (string)(
            session('emailtrungtam')
            ?: session('emailadmin')
            ?: session('admin_email')
            ?: EmailTemplateConstants::CREATED_BY_FALLBACK
        );
    }

    /**
     * Format datetime for list display.
     *
     * @param string|null $value
     *
     * @return string
     */
    private function formatDateTime(?string $value): string
    {
        if (!$value) {
            return CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        }

        return Carbon::parse($value)->format(CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT);
    }

    /**
     * Normalize status counts for all known statuses.
     *
     * @param array $rows
     *
     * @return array
     */
    private function normalizeStatusCounts(array $rows): array
    {
        $counts = [];

        foreach (EmailTemplateConstants::STATUSES as $status) {
            $counts[$status] = (int)($rows[$status] ?? 0);
        }

        return $counts;
    }

    /**
     * Sum status counts for total display.
     *
     * @param array $statusCounts
     *
     * @return int
     */
    private function sumStatusCounts(array $statusCounts): int
    {
        return array_sum($statusCounts);
    }

    /**
     * Build empty paginator when list load fails.
     *
     * @return LengthAwarePaginator
     */
    private function emptyPaginator(): LengthAwarePaginator
    {
        return new Paginator([], 0, CommonConstants::DEFAULT_PAGINATION_LIMIT);
    }
}

<?php

namespace App\Handler\Center\Notification;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationTemplateConstants;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\NotificationTemplateRepository;
use App\Service\NotificationService;
use App\Validators\Request\NotificationValidator;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use stdClass;
use Throwable;

class NotificationHandler
{
    public function __construct(
        private readonly NotificationRepository $notificationRepository,
        private readonly NotificationValidator $notificationValidator,
        private readonly NotificationService $notificationService,
        private readonly EmailTemplateRepository $emailTemplateRepository,
        private readonly NotificationTemplateRepository $notificationTemplateRepository
    ) {
    }

    /**
     * Build data required by the admin notification page from a request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexViewDataFromRequest(Request $request): array
    {
        return array_merge($this->getIndexViewData([
            'search' => $request->input('search'),
            'target' => $request->input('target'),
            'loai' => $request->input('loai'),
        ]), $this->buildTemplateManagerViewData($request));
    }

    /**
     * Send a notification from an admin request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return string
     */
    public function sendFromRequest(Request $request): string
    {
        $sender = (string)$request->session()->get('emailtrungtam');
        $sendData = $this->buildSendPayload($request, $sender);
        $notificationData = $sendData['notification'];

        if ($this->hasRecentDuplicate($notificationData['title'], $sender)) {
            return 'Thông báo đã được gửi (tránh trùng lặp)';
        }

        $notificationId = $this->send($notificationData);
        $deliveryData = $sendData['delivery'];
        $deliveryResult = $this->deliver(
            $notificationId,
            $deliveryData['hinh_thuc'],
            $deliveryData['target'],
            $deliveryData['params'],
            $deliveryData['title'],
            $deliveryData['content']
        );
        $recipientData = $sendData['recipient'];
        $summary = $this->getRecipientSummary(
            $recipientData['target'],
            $recipientData['class_id'],
            $recipientData['gv_id'],
            $recipientData['masv']
        );

        return $this->buildSendMessage($summary, $deliveryResult);
    }

    /**
     * Build data required by the parent management page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getParentIndexViewData(Request $request): array
    {
        return [
            'parents' => $this->getParents($request->input('search')),
            'students' => $this->getStudentOptions(),
            'relationOptions' => CenterNotificationConstants::PARENT_RELATION_OPTIONS,
        ];
    }

    /**
     * Store a parent record from a request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return string
     */
    public function storeParentFromRequest(Request $request): string
    {
        $validated = $this->notificationValidator->validateParentStoreRequest($request);

        $this->storeParent([
            'masv' => $validated['masv'],
            'ho_ten' => $validated['ho_ten'],
            'moi_quan_he' => $validated['moi_quan_he'] ?? 'cha_me',
            'email' => $validated['email'] ?? null,
            'dien_thoai' => $validated['dien_thoai'] ?? null,
            'zalo_uid' => $validated['zalo_uid'] ?? null,
        ]);

        return $validated['ho_ten'];
    }

    /**
     * Update a parent record from a request.
     *
     * @param int $parentId
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function updateParentFromRequest(int $parentId, Request $request): void
    {
        $validated = $this->notificationValidator->validateParentUpdateRequest($request);
        $data = array_filter([
            'ho_ten' => $validated['ho_ten'] ?? null,
            'moi_quan_he' => $validated['moi_quan_he'] ?? null,
            'email' => $validated['email'] ?? null,
            'dien_thoai' => $validated['dien_thoai'] ?? null,
            'zalo_uid' => $validated['zalo_uid'] ?? null,
        ], static fn ($value): bool => null !== $value);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $this->updateParent($parentId, $data);
    }

    /**
     * Import parent records from a request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function importParentsFromRequest(Request $request): int
    {
        return $this->importParents($this->parseParentCsv(
            $this->notificationValidator->validateParentImportRequest($request)
        ));
    }

    /**
     * Build normalized data for an admin notification send request.
     *
     * @param Request $request
     * @param string $sender
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function buildSendPayload(Request $request, string $sender): array
    {
        $validated = $this->notificationValidator->validateSendRequest($request);
        $target = $validated['target'];
        $classId = in_array($target, [
            CenterNotificationConstants::TARGET_CLASS,
            CenterNotificationConstants::TARGET_PARENT_OF_CLASS,
        ], true) ? ($validated['center_lhp_id'] ?? null) : null;
        $studentId = in_array($target, [
            CenterNotificationConstants::TARGET_STUDENT,
            CenterNotificationConstants::TARGET_PARENT_OF_STUDENT,
        ], true) ? ($validated['masv'] ?? null) : null;
        $teacherId = CenterNotificationConstants::TARGET_TEACHER_SINGLE === $target
            ? ($validated['gv_id'] ?? null)
            : null;
        $emailTemplate = null;

        if (str_contains($validated['hinh_thuc'], CenterNotificationConstants::CHANNEL_EMAIL)) {
            $emailTemplate = $this->emailTemplateRepository->findActiveById(
                (int)$validated['email_template_id']
            );

            if (!$emailTemplate) {
                throw ValidationException::withMessages([
                    'email_template_id' => 'Mẫu Email không tồn tại hoặc đã ngừng sử dụng.',
                ]);
            }
        }

        $this->validateTargetParameters($target, $classId, $teacherId, $studentId);

        return [
            'notification' => [
                'title' => $validated['title'],
                'content' => $validated['content'] ?? null,
                'loai' => $validated['loai'] ?? CenterNotificationConstants::TYPE_INFO,
                'hinh_thuc' => $validated['hinh_thuc'],
                'email_template_id' => $emailTemplate->id ?? null,
                'show_as_popup' => !empty($validated['show_as_popup']),
                'popup_starts_at' => !empty($validated['show_as_popup'])
                    ? ($validated['popup_starts_at'] ?? now())
                    : null,
                'popup_ends_at' => !empty($validated['show_as_popup'])
                    ? ($validated['popup_ends_at'] ?? null)
                    : null,
                'target' => $target,
                'center_lhp_id' => $classId,
                'masv' => $studentId,
                'gv_id' => $teacherId,
                'sent_by' => $sender,
            ],
            'delivery' => [
                'hinh_thuc' => $validated['hinh_thuc'],
                'target' => $target,
                'params' => [
                    'class_id' => $classId,
                    'gv_id' => $teacherId,
                    'masv' => $studentId,
                    'staff_email' => $sender,
                    'email_subject' => $emailTemplate->subject ?? null,
                    'email_body' => $emailTemplate->body ?? null,
                ],
                'title' => $validated['title'],
                'content' => $validated['content'] ?? '',
            ],
            'recipient' => [
                'target' => $target,
                'class_id' => $classId,
                'gv_id' => $teacherId,
                'masv' => $studentId,
            ],
        ];
    }

    /**
     * Check whether a recent duplicate notification exists.
     *
     * @param string $title
     * @param string $sender
     *
     * @return bool
     */
    public function hasRecentDuplicate(string $title, string $sender): bool
    {
        return $this->notificationRepository->hasRecentDuplicate($title, $sender);
    }

    /**
     * Deliver a notification through selected channels.
     *
     * @param int $notificationId
     * @param string $channels
     * @param string $target
     * @param array $params
     * @param string $title
     * @param string $content
     *
     * @return array
     */
    public function deliver(
        int $notificationId,
        string $channels,
        string $target,
        array $params,
        string $title,
        string $content
    ): array {
        return $this->notificationService->deliver(
            $notificationId,
            $channels,
            $target,
            $params,
            $title,
            $content
        );
    }

    /**
     * Build data required by the admin notification page.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getIndexViewData(array $filters): array
    {
        return array_merge([
            'notifications' => $this->getPaginated($filters, 20),
            'stats' => $this->getStats(),
            'filters' => $filters,
            'templates' => $this->getNotificationTemplates(),
            'templateMap' => $this->getNotificationTemplateMap(),
            'targetSelectOptions' => CenterNotificationConstants::TARGET_SELECT_OPTIONS,
            'targetModalOptions' => CenterNotificationConstants::TARGET_MODAL_OPTIONS,
            'typeSelectOptions' => CenterNotificationConstants::TYPE_SELECT_OPTIONS,
            'typeLabels' => CenterNotificationConstants::TYPE_LABELS,
        ], $this->buildEmailTemplateComposerData());
    }

    /**
     * Get student options for parent management.
     *
     * @return Collection
     */
    public function getStudentOptions(): Collection
    {
        return $this->notificationRepository->getStudentOptions();
    }

    /**
     * Get a validated recipient summary request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getRecipientSummaryForRequest(Request $request): array
    {
        $validated = $this->notificationValidator->validateRecipientCountRequest($request);
        $target = $validated['target'];
        $classId = $validated['center_lhp_id'] ?? null;
        $studentId = $validated['masv'] ?? null;
        $teacherId = $validated['gv_id'] ?? null;

        $this->validateTargetParameters($target, $classId, $teacherId, $studentId);

        return $this->getRecipientSummary($target, $classId, $teacherId, $studentId);
    }

    /**
     * Search selectable notification recipients.
     *
     * @param Request $request
     *
     * @throws AuthorizationException|ValidationException
     *
     * @return array
     */
    public function searchRecipientOptionsForRequest(Request $request): array
    {
        if (!$request->session()->has('emailtrungtam')) {
            throw new AuthorizationException();
        }

        $validated = $this->notificationValidator->validateRecipientSearchRequest($request);
        $search = trim((string)($validated['search'] ?? ''));

        if (mb_strlen($search) < CenterNotificationConstants::RECIPIENT_SEARCH_MIN_LENGTH) {
            return [];
        }

        return match ($validated['type']) {
            CenterNotificationConstants::RECIPIENT_SEARCH_TYPE_CLASS => $this->formatClassOptions($search),
            CenterNotificationConstants::RECIPIENT_SEARCH_TYPE_STUDENT => $this->formatStudentOptions($search),
            CenterNotificationConstants::RECIPIENT_SEARCH_TYPE_TEACHER => $this->formatTeacherOptions($search),
        };
    }

    /**
     * Paginated list for admin panel.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $notifications = $this->notificationRepository->getPaginated($filters, $perPage);

        $notifications->getCollection()->transform(static function (object $notification): object {
            $channels = array_map('trim', explode(',', $notification->hinh_thuc ?? CenterNotificationConstants::CHANNEL_WEB));
            $notification->has_web_channel = in_array(CenterNotificationConstants::CHANNEL_WEB, $channels, true);
            $notification->has_email_channel = in_array(CenterNotificationConstants::CHANNEL_EMAIL, $channels, true);
            $notification->has_app_channel = in_array(CenterNotificationConstants::CHANNEL_APP, $channels, true);
            $notification->created_at_human = Carbon::parse($notification->created_at)->diffForHumans();

            return $notification;
        });

        return $notifications;
    }

    /**
     * Dashboard stats for notification page header.
     *
     * @return array
     */
    public function getStats(): array
    {
        return $this->notificationRepository->getStats();
    }

    /**
     * Get notification templates keyed by id for client-side autofill.
     *
     * @return array
     */
    public function getNotificationTemplateMap(): array
    {
        $map = [
            CenterNotificationTemplateConstants::EMPTY_TEMPLATE['id'] => CenterNotificationTemplateConstants::EMPTY_TEMPLATE,
        ];

        foreach ($this->getNotificationTemplates() as $template) {
            $map[$template['id']] = $template;
        }

        return $map;
    }

    /**
     * Get saved notification templates for the template list and send form.
     *
     * @return array
     */
    public function getNotificationTemplates(): array
    {
        try {
            $rows = $this->notificationTemplateRepository->getAll();
        } catch (Throwable $e) {
            report($e);

            return [];
        }

        return $rows->map(static fn (stdClass $row): array => [
            'id' => (string)$row->id,
            'name' => (string)$row->name,
            'title' => (string)$row->title,
            'content' => (string)$row->content,
            'loai' => (string)$row->loai,
            'default_target' => $row->default_target ?: null,
        ])->values()->all();
    }

    /**
     * Get notifications visible to a student.
     *
     * @param string $masv
     * @param array $enrolledClassIds
     *
     * @return Collection
     */
    public function getForStudent(string $masv, array $enrolledClassIds): Collection
    {
        return $this->notificationRepository->getForStudent($masv, $enrolledClassIds);
    }

    /**
     * Get notifications visible to a teacher.
     *
     * @param int $gvId
     *
     * @return Collection
     */
    public function getForTeacher(int $gvId): Collection
    {
        return $this->notificationRepository->getForTeacher($gvId);
    }

    /**
     * Get notifications visible to staff.
     *
     * @return Collection
     */
    public function getForStaff(): Collection
    {
        return $this->notificationRepository->getForStaff();
    }

    /**
     * Get the active popup notification for a center portal viewer.
     *
     * @param string $viewerType
     * @param string|null $viewerId
     *
     * @return object|null
     */
    public function getActivePopupForViewer(string $viewerType, ?string $viewerId): ?object
    {
        return $this->notificationRepository->getActivePopupForViewer($viewerType, $viewerId);
    }

    /**
     * Insert a new notification.
     *
     * @param array $data
     *
     * @return int
     */
    public function send(array $data): int
    {
        $data['created_at'] = $data['created_at'] ?? now();
        $data['updated_at'] = $data['updated_at'] ?? now();

        return $this->notificationRepository->create($data);
    }

    /**
     * Delete a notification and its read records.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy(int $id): void
    {
        $this->notificationRepository->delete($id);
    }

    /**
     * Mark a notification as read.
     *
     * @param int $notifId
     * @param string $readerType
     * @param string $readerId
     *
     * @return void
     */
    public function markRead(int $notifId, string $readerType, string $readerId): void
    {
        $this->notificationRepository->markRead($notifId, $readerType, $readerId);
    }

    /**
     * Get recipient count and breakdown for a given target.
     *
     * @param string $target
     * @param int|null $classId
     * @param int|null $gvId
     * @param string|null $masv
     * @param string|null $staffEmail
     *
     * @return array
     */
    public function getRecipientSummary(
        string $target,
        ?int $classId = null,
        ?int $gvId = null,
        ?string $masv = null,
        ?string $staffEmail = null
    ): array {
        return match ($target) {
            CenterNotificationConstants::TARGET_ALL => $this->getAllRecipientSummary(),
            CenterNotificationConstants::TARGET_ALL_STUDENTS => $this->getAllStudentsRecipientSummary(),
            CenterNotificationConstants::TARGET_CLASS => $this->getClassRecipientSummary($classId),
            CenterNotificationConstants::TARGET_STUDENT => $this->getStudentRecipientSummary($masv),
            CenterNotificationConstants::TARGET_ALL_TEACHERS => $this->getAllTeachersRecipientSummary(),
            CenterNotificationConstants::TARGET_TEACHER_SINGLE => $this->getTeacherRecipientSummary($gvId),
            CenterNotificationConstants::TARGET_STAFF => [
                'count' => 1,
                'emails' => 1,
                'labels' => ['Phòng đào tạo'],
            ],
            CenterNotificationConstants::TARGET_ALL_PARENTS => $this->getAllParentsRecipientSummary(),
            CenterNotificationConstants::TARGET_PARENT_OF_CLASS => $this->getClassParentsRecipientSummary($classId),
            CenterNotificationConstants::TARGET_PARENT_OF_STUDENT => $this->getStudentParentsRecipientSummary($masv),
            default => ['count' => 0, 'emails' => 0, 'labels' => []],
        };
    }

    /**
     * Resolve all email addresses for a given target.
     *
     * @param string $target
     * @param int|null $classId
     * @param int|null $gvId
     * @param string|null $masv
     * @param string|null $staffEmail
     *
     * @return string[]
     */
    public function resolveEmails(
        string $target,
        ?int $classId = null,
        ?int $gvId = null,
        ?string $masv = null,
        ?string $staffEmail = null
    ): array {
        return $this->notificationRepository->resolveNotificationEmails(
            $target,
            $classId,
            $gvId,
            $masv,
            $staffEmail
        );
    }

    /**
     * Get parent records for management.
     *
     * @param string|null $search
     *
     * @return Collection
     */
    public function getParents(?string $search = null): Collection
    {
        return $this->notificationRepository->getParents($search);
    }

    /**
     * Store a parent record.
     *
     * @param array $data
     *
     * @return int
     */
    public function storeParent(array $data): int
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();

        return $this->notificationRepository->storeParent($data);
    }

    /**
     * Update a parent record.
     *
     * @param int $id
     * @param array $data
     *
     * @return void
     */
    public function updateParent(int $id, array $data): void
    {
        $data['updated_at'] = now();
        $this->notificationRepository->updateParent($id, $data);
    }

    /**
     * Delete a parent record.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyParent(int $id): void
    {
        $this->notificationRepository->deleteParent($id);
    }

    /**
     * Bulk import parents from parsed CSV rows.
     *
     * @param array $rows
     *
     * @return int
     */
    public function importParents(array $rows): int
    {
        $parents = [];

        foreach ($rows as $row) {
            if (empty($row['masv']) || empty($row['ho_ten'])) {
                continue;
            }

            $parents[] = [
                'masv' => $row['masv'],
                'ho_ten' => $row['ho_ten'],
                'moi_quan_he' => $row['moi_quan_he'] ?? 'cha_me',
                'email' => $row['email'] ?? null,
                'dien_thoai' => $row['dien_thoai'] ?? null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $this->notificationRepository->insertParents($parents);
    }

    /**
     * Build active email-template options for notification composing.
     *
     * @return array
     */
    private function buildEmailTemplateComposerData(): array
    {
        $templates = $this->emailTemplateRepository->getActiveForNotificationComposer();
        $options = [];
        $map = [];

        foreach ($templates as $template) {
            $options[] = [
                'value' => (string)$template->id,
                'label' => $template->name,
            ];
            $plainBody = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", (string)$template->body);
            $plainBody = preg_replace('/<\/(p|div|h[1-6]|li)>/i', "\n", (string)$plainBody);
            $plainBody = html_entity_decode(strip_tags((string)$plainBody), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $map[(string)$template->id] = [
                'subject' => $template->subject,
                'content' => trim((string)preg_replace('/\n{3,}/', "\n\n", $plainBody)),
            ];
        }

        return [
            'emailTemplateOptions' => $options,
            'emailTemplateMap' => $map,
        ];
    }

    /**
     * Build the recipient summary for all notification recipients.
     *
     * @return array
     */
    private function getAllRecipientSummary(): array
    {
        $metrics = $this->notificationRepository->getAllRecipientMetrics();

        return [
            'count' => $metrics['student_count'] + $metrics['teacher_count'] + $metrics['parent_count'] + 1,
            'emails' => $metrics['student_email_count'] + $metrics['teacher_email_count'] + $metrics['parent_email_count'] + 1,
            'labels' => [
                "{$metrics['student_count']} học viên",
                "{$metrics['teacher_count']} giáo viên",
                '1 phòng đào tạo',
                "{$metrics['parent_count']} phụ huynh",
            ],
        ];
    }

    /**
     * Build the recipient summary for all students.
     *
     * @return array
     */
    private function getAllStudentsRecipientSummary(): array
    {
        $metrics = $this->notificationRepository->getAllStudentRecipientMetrics();

        return [
            'count' => $metrics['count'],
            'emails' => $metrics['email_count'],
            'labels' => ["{$metrics['count']} học viên"],
        ];
    }

    /**
     * Build the recipient summary for a class.
     *
     * @param int|null $classId
     *
     * @return array
     */
    private function getClassRecipientSummary(?int $classId): array
    {
        if (null === $classId) {
            return ['count' => 0, 'emails' => 0, 'labels' => []];
        }

        $metrics = $this->notificationRepository->getClassRecipientMetrics($classId);

        return [
            'count' => $metrics['count'],
            'emails' => $metrics['email_count'],
            'labels' => [$metrics['count'] . ' HV lớp ' . ($metrics['class_name'] ?? $classId)],
        ];
    }

    /**
     * Build the recipient summary for a student.
     *
     * @param string|null $studentId
     *
     * @return array
     */
    private function getStudentRecipientSummary(?string $studentId): array
    {
        if (null === $studentId) {
            return ['count' => 0, 'emails' => 0, 'labels' => []];
        }

        $metrics = $this->notificationRepository->getStudentRecipientMetrics($studentId);

        return [
            'count' => 1,
            'emails' => $metrics['email_count'],
            'labels' => ["Cá nhân: {$studentId}"],
        ];
    }

    /**
     * Build the recipient summary for all teachers.
     *
     * @return array
     */
    private function getAllTeachersRecipientSummary(): array
    {
        $metrics = $this->notificationRepository->getTeacherRecipientMetrics();

        return [
            'count' => $metrics['count'],
            'emails' => $metrics['email_count'],
            'labels' => ["{$metrics['count']} giáo viên"],
        ];
    }

    /**
     * Build the recipient summary for a teacher.
     *
     * @param int|null $teacherId
     *
     * @return array
     */
    private function getTeacherRecipientSummary(?int $teacherId): array
    {
        if (null === $teacherId) {
            return ['count' => 0, 'emails' => 0, 'labels' => []];
        }

        $teacher = $this->notificationRepository->getTeacherRecipient($teacherId);
        $name = $teacher ? trim($teacher->hodem . ' ' . $teacher->ten) : (string)$teacherId;

        return [
            'count' => 1,
            'emails' => $teacher && !empty($teacher->email) ? 1 : 0,
            'labels' => ['GV: ' . $name],
        ];
    }

    /**
     * Build the recipient summary for all parents.
     *
     * @return array
     */
    private function getAllParentsRecipientSummary(): array
    {
        $metrics = $this->notificationRepository->getParentRecipientMetrics();

        return [
            'count' => $metrics['count'],
            'emails' => $metrics['email_count'],
            'labels' => ["{$metrics['count']} phụ huynh"],
        ];
    }

    /**
     * Build the recipient summary for parents of a class.
     *
     * @param int|null $classId
     *
     * @return array
     */
    private function getClassParentsRecipientSummary(?int $classId): array
    {
        if (null === $classId) {
            return ['count' => 0, 'emails' => 0, 'labels' => []];
        }

        $metrics = $this->notificationRepository->getClassParentRecipientMetrics($classId);

        return [
            'count' => $metrics['count'],
            'emails' => $metrics['email_count'],
            'labels' => ["{$metrics['count']} PH của lớp"],
        ];
    }

    /**
     * Build the recipient summary for parents of a student.
     *
     * @param string|null $studentId
     *
     * @return array
     */
    private function getStudentParentsRecipientSummary(?string $studentId): array
    {
        if (null === $studentId) {
            return ['count' => 0, 'emails' => 0, 'labels' => []];
        }

        $metrics = $this->notificationRepository->getStudentParentRecipientMetrics($studentId);

        return [
            'count' => $metrics['count'],
            'emails' => $metrics['email_count'],
            'labels' => ["{$metrics['count']} PH của {$studentId}"],
        ];
    }

    /**
     * Build the notification send confirmation message.
     *
     * @param array $summary
     * @param array $deliveryResult
     *
     * @return string
     */
    private function buildSendMessage(array $summary, array $deliveryResult): string
    {
        $message = "Đã gửi thông báo cho {$summary['count']} người";

        if ($deliveryResult['email_count'] > 0) {
            $message .= " · 📧 {$deliveryResult['email_count']} email queued";
        }

        if (($deliveryResult['app_push_count'] ?? 0) > 0) {
            $message .= " · 📱 {$deliveryResult['app_push_count']} App push";
        }

        return $message;
    }

    /**
     * Parse parent rows from a CSV upload.
     *
     * @param UploadedFile $file
     *
     * @return array
     */
    private function parseParentCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $rows = [];

        fgetcsv($handle);

        while (($line = fgetcsv($handle)) !== false) {
            if (count($line) < 2) {
                continue;
            }

            $rows[] = [
                'masv' => trim($line[0] ?? ''),
                'ho_ten' => trim($line[1] ?? ''),
                'moi_quan_he' => trim($line[2] ?? 'cha_me'),
                'email' => trim($line[3] ?? ''),
                'dien_thoai' => trim($line[4] ?? ''),
            ];
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Validate parameters required by a notification target.
     *
     * @param string $target
     * @param int|null $classId
     * @param int|null $teacherId
     * @param string|null $studentId
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateTargetParameters(
        string $target,
        ?int $classId,
        ?int $teacherId,
        ?string $studentId
    ): void {
        $missingField = match ($target) {
            CenterNotificationConstants::TARGET_CLASS,
            CenterNotificationConstants::TARGET_PARENT_OF_CLASS => $classId ? null : 'center_lhp_id',
            CenterNotificationConstants::TARGET_STUDENT,
            CenterNotificationConstants::TARGET_PARENT_OF_STUDENT => $studentId ? null : 'masv',
            CenterNotificationConstants::TARGET_TEACHER_SINGLE => $teacherId ? null : 'gv_id',
            default => null,
        };

        if ($missingField) {
            throw ValidationException::withMessages([
                $missingField => 'Vui lòng chọn đúng đối tượng nhận thông báo.',
            ]);
        }
    }

    /**
     * Format class search results for the recipient picker.
     *
     * @param string $search
     *
     * @return array
     */
    private function formatClassOptions(string $search): array
    {
        return $this->notificationRepository
            ->searchClasses($search, CenterNotificationConstants::RECIPIENT_SEARCH_LIMIT)
            ->map(static function (object $class): array {
                return [
                    'value' => (string)$class->id,
                    'label' => trim(($class->ma_lop ? $class->ma_lop . ' - ' : '') . $class->ten_lop),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Format student search results for the recipient picker.
     *
     * @param string $search
     *
     * @return array
     */
    private function formatStudentOptions(string $search): array
    {
        return $this->notificationRepository
            ->searchStudents($search, CenterNotificationConstants::RECIPIENT_SEARCH_LIMIT)
            ->map(static function (object $student): array {
                $name = trim(($student->hodem ?? '') . ' ' . ($student->ten ?? ''));
                $label = $student->masv . ' - ' . $name;

                if (!empty($student->email)) {
                    $label .= ' (' . $student->email . ')';
                }

                return [
                    'value' => $student->masv,
                    'label' => $label,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Format teacher search results for the recipient picker.
     *
     * @param string $search
     *
     * @return array
     */
    private function formatTeacherOptions(string $search): array
    {
        return $this->notificationRepository
            ->searchTeachers($search, CenterNotificationConstants::RECIPIENT_SEARCH_LIMIT)
            ->map(static function (object $teacher): array {
                $name = trim(($teacher->chucdanh ?? '') . ' ' . ($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));
                $label = $name;

                if (!empty($teacher->email)) {
                    $label .= ' (' . $teacher->email . ')';
                }

                return [
                    'value' => (string)$teacher->id,
                    'label' => $label,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Build template manager state for the notification page.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildTemplateManagerViewData(Request $request): array
    {
        $session = $request->hasSession() ? $request->session() : null;

        return [
            'templateErrorBag' => CenterNotificationTemplateConstants::ERROR_BAG,
            'templateOpenList' => (bool)$session?->get(CenterNotificationTemplateConstants::FLASH_OPEN_LIST),
            'templateHighlightId' => (string)$session?->get(CenterNotificationTemplateConstants::FLASH_HIGHLIGHT_ID),
            'templateNameMaxLength' => CenterNotificationTemplateConstants::NAME_MAX_LENGTH,
            'templateTitleMaxLength' => CenterNotificationTemplateConstants::TITLE_MAX_LENGTH,
            'templateContentMaxLength' => CenterNotificationTemplateConstants::CONTENT_MAX_LENGTH,
        ];
    }
}

<?php

namespace App\Handler\Api;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\SupportRequestConstants;
use App\Repository\Center\HocVienDonNghiRepository;
use App\Repository\Center\SupportRequestRepository;
use App\Services\Center\CenterLeaveEvidenceService;
use App\Services\Center\CenterStudentLeaveSessionCancellationService;
use App\Services\Center\SupportCategoryService;
use App\Validators\Request\Api\StudentRequestValidator;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class StudentRequestApiHandler
{
    public function __construct(
        private readonly HocVienDonNghiRepository $leaveRepository,
        private readonly SupportRequestRepository $supportRepository,
        private readonly StudentRequestValidator $validator,
        private readonly CenterLeaveEvidenceService $leaveEvidence,
        private readonly SupportCategoryService $categoryService,
        private readonly CenterStudentLeaveSessionCancellationService $sessionCancellationService
    ) {
    }

    /**
     * Get leave request form options.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getLeaveOptions(Request $request): array
    {
        $studentCode = $this->studentCode($request);

        if (!$studentCode) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $classes = $this->leaveRepository->getStudentActiveClasses($studentCode)
            ->map(fn (object $class): array => [
                'id' => (int)$class->id,
                'code' => $class->ma_lop,
                'name' => $class->ten_lop,
                'max_leave_sessions' => (int)($class->so_buoi_hv_nghi_toi_da ?? 0),
            ])
            ->values()
            ->all();

        return $this->success([
            'classes' => $classes,
            'statuses' => $this->mapOptions(CenterDonNghiConstants::STATUS_FILTER_OPTIONS),
            'evidence' => [
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf'],
                'max_size_kb' => 5120,
            ],
            'minimum_notice_minutes' => 30,
        ]);
    }

    /**
     * Get student leave requests.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getLeaveRequests(Request $request): array
    {
        $studentCode = $this->studentCode($request);

        if (!$studentCode) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $filters = $this->validator->validateLeaveFilters($request);
        $leaves = $this->leaveRepository->getStudentLeaves($studentCode, [
            'center_lhp_id' => $filters['class_id'] ?? null,
            'trang_thai' => $filters['status'] ?? null,
            'tu_ngay' => $filters['from_date'] ?? null,
            'den_ngay' => $filters['to_date'] ?? null,
            'search' => $filters['search'] ?? null,
        ]);

        $items = array_map(
            fn (object $leave): array => $this->formatLeave($leave),
            $leaves->items()
        );

        return $this->success([
            'items' => $items,
            'pagination' => $this->pagination($leaves),
        ]);
    }

    /**
     * Get sessions available for a leave request.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return array
     */
    public function getLeaveSessions(Request $request, int $classId): array
    {
        $studentCode = $this->studentCode($request);

        if (!$studentCode) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        if (!$this->studentBelongsToClass($studentCode, $classId)) {
            return $this->error('Lớp học không tồn tại hoặc bạn chưa được đăng ký.', 404);
        }

        $sessions = $this->leaveRepository->getClassSessions($classId);
        $existingSessions = $this->leaveRepository->getExistingLeaveSessions($classId, $studentCode);
        $teacherLeaves = $this->leaveRepository->getTeacherLeaveSessions($classId);
        $quota = $this->leaveRepository->getClassLeaveQuotaInfo($classId, $studentCode);

        $items = $sessions->map(function (object $session) use ($existingSessions, $teacherLeaves): array {
            $date = Carbon::parse($session->ngay)->toDateString();
            $startsAt = Carbon::parse($date . ' ' . $session->gio_bat_dau);
            $type = !empty($session->is_online) ? CenterClassSessionConstants::MODE_ONLINE : CenterClassSessionConstants::MODE_OFFLINE;
            $teacherOff = $teacherLeaves->contains(static function (object $leave) use ($session, $date, $type): bool {
                if ($leave->session_id) {
                    return $leave->session_type === $type && (int)$leave->session_id === (int)$session->id;
                }

                return Carbon::parse($leave->ngay_nghi)->toDateString() === $date;
            });
            $alreadyRequested = $existingSessions->contains(static function (object $leave) use ($session, $type, $date): bool {
                if ($leave->online_session_id) {
                    return CenterClassSessionConstants::MODE_ONLINE === $type
                        && (int)$leave->online_session_id === (int)$session->id;
                }

                if ($leave->lich_day_id) {
                    return CenterClassSessionConstants::MODE_OFFLINE === $type
                        && (int)$leave->lich_day_id === (int)$session->id;
                }

                return Carbon::parse($leave->ngay_nghi)->toDateString() === $date;
            });
            $deadline = $startsAt->copy()->subMinutes(CenterDonNghiConstants::STUDENT_MIN_ADVANCE_MINUTES);

            return [
                'id' => (int)$session->id,
                'type' => !empty($session->is_online)
                    ? CenterClassSessionConstants::MODE_ONLINE
                    : CenterClassSessionConstants::MODE_OFFLINE,
                'date' => $date,
                'start_time' => substr((string)$session->gio_bat_dau, 0, 5),
                'end_time' => substr((string)$session->gio_ket_thuc, 0, 5),
                'starts_at' => $startsAt->toIso8601String(),
                'request_deadline' => $deadline->toIso8601String(),
                'can_request' => !$deadline->isPast() && !$alreadyRequested && !$teacherOff,
                'already_requested' => $alreadyRequested,
                'teacher_leave_approved' => $teacherOff,
            ];
        })->values()->all();

        return $this->success([
            'sessions' => $items,
            'quota' => [
                'maximum' => (int)$quota['max_allowed'],
                'used' => (int)$quota['used_count'],
                'has_limit' => (bool)$quota['has_quota'],
            ],
        ]);
    }

    /**
     * Store a student leave request.
     *
     * @param Request $request
     *
     * @throws Exception
     *
     * @return array
     */
    public function storeLeaveRequest(Request $request): array
    {
        $studentCode = $this->studentCode($request);

        if (!$studentCode) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $validated = $this->validator->validateLeaveCreate($request);
        $classId = (int)$validated['class_id'];
        $sessionId = (int)$validated['session_id'];
        $sessionType = $validated['session_type'];
        $idempotencyKey = $validated['idempotency_key'];
        $existingRequest = $this->leaveRepository->findLeaveByIdempotencyKey($studentCode, $idempotencyKey);

        if ($existingRequest) {
            return $this->success([
                'id' => (int)$existingRequest->id,
            ], 'Đơn xin nghỉ đã được ghi nhận trước đó.');
        }

        if (!$this->studentBelongsToClass($studentCode, $classId)) {
            return $this->error('Lớp học không tồn tại hoặc bạn chưa được đăng ký.', 404);
        }

        $session = $this->leaveRepository->findClassSession($classId, $sessionId, $sessionType);

        if (!$session) {
            return $this->error('Buổi học không tồn tại hoặc không thuộc lớp đã chọn.', 422);
        }

        $sessionDate = Carbon::parse($session->ngay)->toDateString();
        $deadline = Carbon::parse($sessionDate . ' ' . $session->gio_bat_dau)->subMinutes(CenterDonNghiConstants::STUDENT_MIN_ADVANCE_MINUTES);

        if ($deadline->isPast()) {
            return $this->error('Đơn xin nghỉ phải được gửi trước giờ học ít nhất 2 tiếng.', 422);
        }

        if ($this->leaveRepository->hasExistingLeaveForSession($classId, $studentCode, $sessionId, $sessionType)) {
            return $this->error('Buổi học này đã có đơn xin nghỉ, không thể gửi lại.', 409);
        }

        $teacherOff = $this->leaveRepository->getTeacherLeaveSessions($classId)
            ->contains(static function (object $leave) use ($session, $sessionDate, $sessionType): bool {
                if ($leave->session_id) {
                    return $leave->session_type === $sessionType && (int)$leave->session_id === (int)$session->id;
                }

                return Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDate;
            });

        if ($teacherOff) {
            return $this->error('Buổi học này đã được ghi nhận giảng viên nghỉ.', 409);
        }

        try {
            $evidencePath = $this->leaveEvidence->store($request->file('evidence'));
        } catch (Throwable $exception) {
            report($exception);

            return $this->error('Không thể lưu tệp minh chứng. Vui lòng thử lại sau.', 503);
        }

        try {
            $createdRequest = $this->leaveRepository->createLeaveRequest([
                'idempotency_key' => $idempotencyKey,
                'masv' => $studentCode,
                'center_lhp_id' => $classId,
                'lich_day_id' => CenterClassSessionConstants::MODE_OFFLINE === $sessionType ? $sessionId : null,
                'online_session_id' => CenterClassSessionConstants::MODE_ONLINE === $sessionType ? $sessionId : null,
                'ngay_nghi' => $sessionDate,
                'ly_do' => trim($validated['reason']),
                'file_minh_chung' => $evidencePath,
                'trang_thai' => CenterDonNghiConstants::STATUS_PENDING,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            $this->leaveEvidence->delete($evidencePath);

            throw $exception;
        }

        if (!$createdRequest['created']) {
            $this->leaveEvidence->delete($evidencePath);

            if ($createdRequest['idempotent']) {
                return $this->success([
                    'id' => $createdRequest['id'],
                ], 'Đơn xin nghỉ đã được ghi nhận trước đó.');
            }

            return $this->error('Buổi học này đã có đơn xin nghỉ, không thể gửi lại.', 409);
        }

        if ($createdRequest['auto_approved']) {
            $this->sessionCancellationService->cancelOneOnOneOnlineSession((int)$createdRequest['id']);
        }

        return $this->success(['id' => $createdRequest['id']], 'Gửi đơn xin nghỉ phép thành công.', 201);
    }

    /**
     * Cancel a pending student leave request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array
     */
    public function cancelLeaveRequest(Request $request, int $id): array
    {
        $studentCode = $this->studentCode($request);

        if (!$studentCode) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $result = $this->leaveRepository->cancelPendingLeave($id, $studentCode);

        if (CenterDonNghiConstants::CANCEL_RESULT_NOT_FOUND === $result['status']) {
            return $this->error('Đơn xin nghỉ không tồn tại.', 404);
        }

        if (CenterDonNghiConstants::CANCEL_RESULT_NOT_PENDING === $result['status']) {
            return $this->error('Chỉ có thể hủy đơn xin nghỉ đang chờ phê duyệt.', 409);
        }

        $this->leaveEvidence->delete($result['file_path'] ?? null);

        return $this->success(null, 'Hủy đơn xin nghỉ phép thành công.');
    }

    /**
     * Get support request form options.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getSupportOptions(Request $request): array
    {
        if (!$this->studentCode($request)) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        return $this->success([
            'categories' => $this->mapOptions($this->categoryService->enabledCategories()),
            'statuses' => $this->mapOptions(SupportRequestConstants::STATUS_LABELS),
            'attachment' => [
                'allowed_extensions' => SupportRequestConstants::ALLOWED_EXTENSIONS,
                'max_size_kb' => SupportRequestConstants::MAX_FILE_SIZE_KB,
                'maximum_files' => 1,
            ],
        ]);
    }

    /**
     * Get student support requests.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getSupportRequests(Request $request): array
    {
        $identifiers = $this->studentIdentifiers($request);

        if (empty($identifiers)) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $filters = $this->validator->validateSupportFilters($request);
        $tickets = $this->supportRepository->getStudentRequests(
            $identifiers,
            $filters['category'] ?? null,
            $filters['status'] ?? null,
            $filters['search'] ?? null
        );
        $items = array_map(
            fn (object $ticket): array => $this->formatSupportRequest($ticket),
            $tickets->items()
        );

        return $this->success([
            'items' => $items,
            'pagination' => $this->pagination($tickets),
        ]);
    }

    /**
     * Get a student support request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array
     */
    public function getSupportRequest(Request $request, int $id): array
    {
        $identifiers = $this->studentIdentifiers($request);

        if (empty($identifiers)) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $ticket = $this->supportRepository->findStudentRequest($id, $identifiers);

        if (!$ticket) {
            return $this->error('Yêu cầu hỗ trợ không tồn tại.', 404);
        }

        return $this->success($this->formatSupportRequest($ticket));
    }

    /**
     * Store a student support request.
     *
     * @param Request $request
     *
     * @throws QueryException
     *
     * @return array
     */
    public function storeSupportRequest(Request $request): array
    {
        $studentCode = $this->studentCode($request);

        if (!$studentCode) {
            return $this->error('Tài khoản hiện tại không phải học viên.', 403);
        }

        $validated = $this->validator->validateSupportCreate($request);
        $identifiers = $this->studentIdentifiers($request);
        $idempotencyKey = $validated['idempotency_key'];
        $existingRequest = $this->supportRepository->findStudentRequestByIdempotencyKey($identifiers, $idempotencyKey);

        if ($existingRequest) {
            return $this->success([
                'id' => (int)$existingRequest->id,
                'ticket_code' => $existingRequest->ticket_code,
            ], 'Yêu cầu hỗ trợ đã được ghi nhận trước đó.');
        }

        $this->categoryService->assertEnabled($validated['category'] ?? null);

        try {
            $attachments = $this->storeSupportAttachment($request->file('attachment'));
        } catch (Exception) {
            return $this->error('Không thể lưu ảnh đính kèm. Vui lòng thử lại.', 500);
        }

        $now = now();

        try {
            $createdRequest = $this->supportRepository->insertWithTicketCode([
                'idempotency_key' => $idempotencyKey,
                'title' => trim($validated['title']),
                'category' => $validated['category'] ?? SupportRequestConstants::CATEGORY_OTHER,
                'priority' => SupportRequestConstants::PRIORITY_MEDIUM,
                'description' => trim($validated['description']),
                'attachments_json' => empty($attachments) ? null : json_encode($attachments, JSON_UNESCAPED_UNICODE),
                'status' => SupportRequestConstants::STATUS_PENDING,
                'created_by' => $studentCode,
                'created_by_name' => $this->studentName($request),
                'created_by_role' => SupportRequestConstants::ROLE_STUDENT,
                'requester_name' => $this->studentName($request),
                'requester_email' => $request->user()?->email,
                'requester_phone' => $request->user()?->phone ?? null,
                'source_channel' => 'other',
                'created_at' => $now,
                'updated_at' => $now,
            ], $now->format('Ymd'));
        } catch (QueryException $exception) {
            $existingRequest = $this->supportRepository->findStudentRequestByIdempotencyKey($identifiers, $idempotencyKey);
            $this->deleteSupportAttachments($attachments);

            if (!$existingRequest) {
                throw $exception;
            }

            return $this->success([
                'id' => (int)$existingRequest->id,
                'ticket_code' => $existingRequest->ticket_code,
            ], 'Yêu cầu hỗ trợ đã được ghi nhận trước đó.');
        }

        return $this->success([
            'id' => $createdRequest['id'],
            'ticket_code' => $createdRequest['ticket_code'],
        ], 'Yêu cầu hỗ trợ đã được gửi đến bộ phận đào tạo.', 201);
    }

    /**
     * Build a successful handler result.
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     *
     * @return array
     */
    private function success(mixed $data, string $message = 'OK', int $code = 200): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'code' => $code,
        ];
    }

    /**
     * Build a failed handler result.
     *
     * @param string $message
     * @param int $code
     * @param mixed $errors
     *
     * @return array
     */
    private function error(string $message, int $code, mixed $errors = null): array
    {
        return [
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'code' => $code,
        ];
    }

    /**
     * Get the authenticated student code.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function studentCode(Request $request): ?string
    {
        $studentCode = $request->user()?->masv;

        return $studentCode ? (string)$studentCode : null;
    }

    /**
     * Get identifiers used by support requests from web and mobile.
     *
     * @param Request $request
     *
     * @return array
     */
    private function studentIdentifiers(Request $request): array
    {
        $user = $request->user();

        if (!$user?->masv) {
            return [];
        }

        return array_values(array_unique(array_filter([
            (string)$user->masv,
            $user->email ? (string)$user->email : null,
        ])));
    }

    /**
     * Get the authenticated student name.
     *
     * @param Request $request
     *
     * @return string
     */
    private function studentName(Request $request): string
    {
        $user = $request->user();
        $name = trim((string)($user?->full_name ?? ''));

        if ('' !== $name) {
            return $name;
        }

        return trim((string)($user?->hodem ?? '') . ' ' . (string)($user?->ten ?? '')) ?: 'Học viên';
    }

    /**
     * Check whether a student belongs to a class.
     *
     * @param string $studentCode
     * @param int $classId
     *
     * @return bool
     */
    private function studentBelongsToClass(string $studentCode, int $classId): bool
    {
        return $this->leaveRepository->getStudentActiveClasses($studentCode)
            ->contains(fn (object $class): bool => (int)$class->id === $classId);
    }

    /**
     * Format a leave request for mobile.
     *
     * @param object $leave
     *
     * @return array
     */
    private function formatLeave(object $leave): array
    {
        $status = (string)$leave->trang_thai;
        $evidencePath = $leave->file_minh_chung ?: null;

        return [
            'id' => (int)$leave->id,
            'class' => [
                'id' => (int)$leave->center_lhp_id,
                'code' => $leave->ma_lop,
                'name' => $leave->ten_lop,
            ],
            'session' => [
                'id' => (int)($leave->online_session_id ?: $leave->lich_day_id),
                'type' => $leave->online_session_id
                    ? CenterClassSessionConstants::MODE_ONLINE
                    : CenterClassSessionConstants::MODE_OFFLINE,
                'date' => Carbon::parse($leave->ngay_nghi)->toDateString(),
            ],
            'reason' => $leave->ly_do,
            'evidence' => $evidencePath ? [
                'name' => basename($evidencePath),
                'url' => $this->leaveEvidence->url($evidencePath),
            ] : null,
            'status' => [
                'code' => $status,
                'label' => CenterDonNghiConstants::STATUS_LABELS[$status] ?? $status,
            ],
            'review_note' => $leave->ghi_chu_duyet,
            'reviewed_at' => $leave->ngay_duyet ? Carbon::parse($leave->ngay_duyet)->toIso8601String() : null,
            'can_cancel' => CenterDonNghiConstants::STATUS_PENDING === $status,
            'quota' => [
                'maximum' => (int)($leave->leave_quota ?? 0),
                'used' => (int)($leave->leave_used ?? 0),
            ],
            'created_at' => Carbon::parse($leave->created_at)->toIso8601String(),
        ];
    }

    /**
     * Format a support request for mobile.
     *
     * @param object $ticket
     *
     * @return array
     */
    private function formatSupportRequest(object $ticket): array
    {
        $attachments = json_decode((string)($ticket->attachments_json ?? ''), true);

        if (!is_array($attachments)) {
            $attachments = [];
        }

        $attachments = array_map(function (array $attachment): array {
            if (empty($attachment['url']) && !empty($attachment['path'])) {
                $attachment['url'] = $this->publicFileUrl($attachment['path']);
            }

            return $attachment;
        }, $attachments);

        return [
            'id' => (int)$ticket->id,
            'ticket_code' => $ticket->ticket_code,
            'title' => $ticket->title,
            'category' => [
                'code' => $ticket->category,
                'label' => SupportRequestConstants::CATEGORIES[$ticket->category] ?? $ticket->category,
            ],
            'priority' => [
                'code' => $ticket->priority,
                'label' => SupportRequestConstants::PRIORITY_LABELS[$ticket->priority] ?? $ticket->priority,
            ],
            'description' => $ticket->description,
            'requester_name' => $ticket->requester_name,
            'requester_email' => $ticket->requester_email,
            'requester_phone' => $ticket->requester_phone,
            'source_channel' => $ticket->source_channel,
            'attachments' => $attachments,
            'status' => [
                'code' => $ticket->status,
                'label' => SupportRequestConstants::STATUS_LABELS[$ticket->status] ?? $ticket->status,
            ],
            'response_note' => $ticket->response_note,
            'resolved_by' => $ticket->resolved_by,
            'resolved_at' => $ticket->resolved_at ? Carbon::parse($ticket->resolved_at)->toIso8601String() : null,
            'created_at' => Carbon::parse($ticket->created_at)->toIso8601String(),
            'updated_at' => Carbon::parse($ticket->updated_at)->toIso8601String(),
        ];
    }

    /**
     * Store a support request attachment.
     *
     * @param UploadedFile|null $file
     *
     * @return array
     */
    private function storeSupportAttachment(?UploadedFile $file): array
    {
        if (!$file) {
            return [];
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = now()->format('YmdHis') . '_' . Str::random(12) . '.' . $extension;
        $path = 'support_attachments/' . $filename;
        $r2Url = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        if (!filter_var($r2Url, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('R2 public URL is not configured for support attachments.');
        }

        if (!Storage::disk('r2')->put($path, $file->getContent(), 'public')) {
            throw new RuntimeException('Failed to store support attachment on R2.');
        }

        return [[
            'original_name' => $file->getClientOriginalName(),
            'file_name' => $filename,
            'path' => $path,
            'disk' => 'r2',
            'url' => $r2Url . '/' . $path,
            'size' => $file->getSize(),
            'extension' => $extension,
        ]];
    }

    /**
     * Delete support attachments after an idempotency conflict.
     *
     * @param array $attachments
     *
     * @return void
     */
    private function deleteSupportAttachments(array $attachments): void
    {
        foreach ($attachments as $attachment) {
            $path = $attachment['path'] ?? null;

            if (!$path) {
                continue;
            }

            if (str_starts_with($path, 'storage/')) {
                Storage::disk('public')->delete(substr($path, 8));

                continue;
            }

            Storage::disk('r2')->delete($path);
        }
    }

    /**
     * Build an absolute public file URL.
     *
     * @param string $path
     *
     * @return string
     */
    private function publicFileUrl(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    /**
     * Convert an associative option map for API responses.
     *
     * @param array $options
     *
     * @return array
     */
    private function mapOptions(array $options): array
    {
        return collect($options)
            ->map(fn (string $label, string $code): array => [
                'code' => $code,
                'label' => $label,
            ])
            ->values()
            ->all();
    }

    /**
     * Format paginator metadata.
     *
     * @param object $paginator
     *
     * @return array
     */
    private function pagination(object $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }
}

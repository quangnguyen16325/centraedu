<?php

namespace App\Services\Center;

use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Repository\Center\GvCenterDashboardRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Validators\Request\CenterTeacherDashboardValidator;
use App\Validators\Request\CenterTeacherLeaveRequestValidator;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;
use stdClass;

class GvCenterLeaveManagementService
{
    public function __construct(
        private readonly CenterClassSessionSyncService $classSessionSyncService,
        private readonly GvCenterDashboardRepository $dashboardRepository,
        private readonly CenterStudentLeaveSessionCancellationService $sessionCancellationService,
        private readonly CenterTeacherDashboardValidator $teacherDashboardValidator,
        private readonly TeacherLeaveRepository $teacherLeaveRepository,
        private readonly CenterTeacherLeaveRequestValidator $teacherLeaveRequestValidator
    ) {
    }

    /**
     * Get approved student leave view data for teacher classes.
     *
     * @param array $classIds
     * @param int|null $selectedClassId
     *
     * @return array
     */
    public function getStudentLeaveViewData(array $classIds, ?int $selectedClassId = null): array
    {
        $classIds = array_map('intval', $classIds);

        if (null !== $selectedClassId && !in_array($selectedClassId, $classIds, true)) {
            $selectedClassId = null;
        }

        $leaveRequests = $this->dashboardRepository
            ->getApprovedStudentLeaveRequestsForClasses($classIds, $selectedClassId)
            ->map(fn (stdClass $row) => $this->mapStudentLeaveListRow($row));
        $classOptions = $this->dashboardRepository
            ->getStudentLeaveClassOptions($classIds)
            ->map(static fn (stdClass $class): array => [
                'value' => (string)$class->id,
                'label' => $class->ten_lop . (!empty($class->ma_lop) ? ' (' . $class->ma_lop . ')' : ''),
            ])
            ->prepend(['value' => '', 'label' => 'Tất cả lớp'])
            ->values();

        return [
            'leaveRequests' => $leaveRequests,
            'classOptions' => $classOptions,
            'selectedClassId' => $selectedClassId,
            'emptyStudentLeaveMessage' => CenterTeacherDashboardConstants::EMPTY_STUDENT_LEAVE,
            'studentLeavePanelTitle' => CenterTeacherDashboardConstants::PANEL_TITLE_STUDENT_LEAVE,
            'dashboardUrl' => route(CenterTeacherDashboardConstants::ROUTE_DASHBOARD),
        ];
    }

    /**
     * Approve a student leave request for teacher classes.
     *
     * @param int $leaveId
     * @param array $classIds
     * @param string $processedBy
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function approveStudentLeave(int $leaveId, array $classIds, string $processedBy, Request $request): array
    {
        $this->teacherDashboardValidator->validateStudentLeaveReview($request);

        return $this->reviewStudentLeave(
            $leaveId,
            $classIds,
            $processedBy,
            CenterDonNghiConstants::STATUS_APPROVED,
            $request->input('ghi_chu_duyet')
        );
    }

    /**
     * Reject a student leave request for teacher classes.
     *
     * @param int $leaveId
     * @param array $classIds
     * @param string $processedBy
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function rejectStudentLeave(int $leaveId, array $classIds, string $processedBy, Request $request): array
    {
        $this->teacherDashboardValidator->validateStudentLeaveReview($request);

        return $this->reviewStudentLeave(
            $leaveId,
            $classIds,
            $processedBy,
            CenterDonNghiConstants::STATUS_REJECTED,
            $request->input('ghi_chu_duyet')
        );
    }

    /**
     * Handle approve student leave end-to-end for controller.
     *
     * @param Request $request
     * @param array $context
     * @param int $leaveId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function handleApproveStudentLeave(Request $request, array $context, int $leaveId): array
    {
        return $this->buildStudentLeaveFlashResult(
            $this->approveStudentLeave(
                $leaveId,
                $context['class_ids'] ?? [],
                $this->resolveProcessedByEmail(),
                $request
            )
        );
    }

    /**
     * Handle reject student leave end-to-end for controller.
     *
     * @param Request $request
     * @param array $context
     * @param int $leaveId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function handleRejectStudentLeave(Request $request, array $context, int $leaveId): array
    {
        return $this->buildStudentLeaveFlashResult(
            $this->rejectStudentLeave(
                $leaveId,
                $context['class_ids'] ?? [],
                $this->resolveProcessedByEmail(),
                $request
            )
        );
    }

    /**
     * Get leave view data.
     *
     * @param object|null $gv
     * @param bool $isAdmin
     *
     * @return array
     */
    public function getLeaveViewData(object|null $gv, bool $isAdmin): array
    {
        $teacherId = $gv ? (int)$gv->id : null;
        $leaves = $this->teacherLeaveRepository->getLeaveRequests(false, $teacherId);
        $groupedLeaves = collect();
        $groups = [];

        foreach ($leaves as $row) {
            $createdKey = Carbon::parse($row->created_at)->format('Y-m-d H:i:s');
            $groupKey = $row->gv_id . '_' . $row->ngay_nghi . '_' . $createdKey . '_' . $row->ly_do;

            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = [
                    'main' => $row,
                    'class_names' => [$row->ten_lop],
                    'total_periods' => (int)($row->so_tiet_nghi ?? 2),
                ];
            } else {
                if (in_array($row->trang_thai, CenterTeacherLeaveConstants::APPROVED_STATUSES, true) || (!in_array($groups[$groupKey]['main']->trang_thai, CenterTeacherLeaveConstants::APPROVED_STATUSES, true) && CenterTeacherLeaveConstants::STATUS_REJECTED === $row->trang_thai)) {
                    $groups[$groupKey]['main'] = $row;
                }

                if (!in_array($row->ten_lop, $groups[$groupKey]['class_names'], true)) {
                    $groups[$groupKey]['class_names'][] = $row->ten_lop;
                }

                if ($row->session_id) {
                    $groups[$groupKey]['total_periods'] += (int)($row->so_tiet_nghi ?? 1);
                } elseif (empty($row->so_tiet_nghi)) {
                    $groups[$groupKey]['total_periods'] += 2;
                }
            }
        }

        foreach ($groups as $grp) {
            $mainRow = $grp['main'];
            $mainRow->ten_lop = implode("\n", array_unique($grp['class_names']));
            $mainRow->so_tiet_nghi = $grp['total_periods'];
            $groupedLeaves->push($this->enrichTeacherLeaveRow($mainRow));
        }

        $leaves = $groupedLeaves;
        $classes = $gv
            ? $this->teacherLeaveRepository->getTeacherClasses((int)$gv->id)
            : collect();
        $allGvs = collect();
        $stats = [
            'total' => $leaves->count(),
            'pending' => $leaves->where('trang_thai', CenterTeacherLeaveConstants::STATUS_PENDING)->count(),
            'approved' => $leaves->whereIn('trang_thai', CenterTeacherLeaveConstants::APPROVED_STATUSES)->count(),
            'rejected' => $leaves->where('trang_thai', CenterTeacherLeaveConstants::STATUS_REJECTED)->count(),
        ];

        return [
            'leaves' => $leaves,
            'gv' => $gv,
            'classes' => $classes,
            'isAdmin' => false,
            'allGvs' => $allGvs,
            'stats' => $stats,
        ];
    }

    /**
     * Resolve teacher id for leave.
     *
     * @param int|null $gvId
     * @param string|null $email
     *
     * @return int|null
     */
    public function resolveTeacherIdForLeave(int|null $gvId, string|null $email): ?int
    {
        if ($gvId) {
            return $gvId;
        }

        if (!$email) {
            return null;
        }

        $gv = $this->teacherLeaveRepository->findTeacherByEmail($email);

        return $gv ? (int)$gv->id : null;
    }

    /**
     * Create leave requests for selected class sessions.
     *
     * @param array $data
     *
     * @return int
     */
    public function createLeaveRequest(array $data): int
    {
        $fromDate = (string)($data['from_date'] ?? '');
        $toDate = (string)($data['to_date'] ?? '');
        $gvId = (int)($data['gv_id'] ?? 0);
        $isAdmin = (bool)($data['is_admin'] ?? false);

        if ($gvId <= 0 || !$fromDate || !$toDate) {
            return 0;
        }

        $selectedPairs = collect($data['selected_pairs'] ?? [])
            ->filter(fn ($pair) => is_string($pair) && preg_match('/^(online|offline)\|[1-9][0-9]*$/', $pair))
            ->values();

        if ($selectedPairs->isEmpty()) {
            return 0;
        }

        $rangeData = $this->getLeaveRangeData($gvId, $fromDate, $toDate, $isAdmin);
        $sessions = $rangeData['sessions'];

        $selectedMap = $selectedPairs
            ->mapWithKeys(fn ($pair) => [$pair => true])
            ->all();

        $now = now();
        $rows = $sessions
            ->map(function ($session) use ($selectedMap, $data, $isAdmin, $now) {
                $pair = $session->session_type . '|' . $session->session_id;

                if (!isset($selectedMap[$pair]) || $session->already_requested || $session->cannot_request) {
                    return null;
                }

                if (!$this->isValidLeaveDate($session->ngay_hoc ?? null, $isAdmin, $session->gio_bat_dau ?? null)) {
                    return null;
                }

                return [
                    'gv_id' => (int)$data['gv_id'],
                    'center_lhp_id' => (int)$session->center_lhp_id,
                    'ngay_nghi' => (string)$session->ngay_hoc,
                    'session_type' => (string)$session->session_type,
                    'session_id' => (int)$session->session_id,
                    'so_tiet_nghi' => (int)$session->so_tiet,
                    'ly_do' => (string)($data['ly_do'] ?? ''),
                    'trang_thai' => CenterTeacherLeaveConstants::STATUS_PENDING,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })
            ->filter()
            ->values()
            ->all();

        if (empty($rows)) {
            return 0;
        }

        $this->teacherLeaveRepository->insertLeaveRequests($rows);

        return count($rows);
    }

    /**
     * Update leave status.
     *
     * @param int $id
     * @param string $status
     *
     * @return bool
     */
    public function updateLeaveStatus(int $id, string $status): bool
    {
        return $this->teacherLeaveRepository->updateLeaveStatus($id, $status);
    }

    /**
     * Get leave sessions and monthly quota summary for date range.
     *
     * @param int $teacherId
     * @param string $fromDate
     * @param string $toDate
     *
     * @return array
     */
    public function getLeaveRangeData(int $teacherId, string $fromDate, string $toDate, bool $isAdmin = false): array
    {
        $this->syncTeacherLeaveSessions($teacherId);

        $existingLeaveRequests = DB::table('table_center_gv_baonghi')
            ->where('gv_id', $teacherId)
            ->where('huy', false)
            ->where('trang_thai', '!=', CenterTeacherLeaveConstants::STATUS_REJECTED)
            ->select('center_lhp_id', 'ngay_nghi', 'session_type', 'session_id')
            ->get()
            ->map(fn ($row) => $row->session_id
                ? $row->session_type . '|' . $row->session_id
                : $row->center_lhp_id . '|' . Carbon::parse($row->ngay_nghi)->toDateString())
            ->toArray();

        $currentTime = now();
        $sessions = $this->teacherLeaveRepository->getTeacherRangeSessions($teacherId, $fromDate, $toDate)
            ->filter(fn ($session) => null !== $this->parseValidLeaveDate($session->ngay_hoc ?? null))
            ->map(function ($session) use ($existingLeaveRequests, $isAdmin, $currentTime) {
                $sessionDateString = Carbon::parse($session->ngay_hoc)->toDateString();
                $key = $session->session_type . '|' . $session->session_id;
                $legacyKey = $session->center_lhp_id . '|' . $sessionDateString;
                $session->already_requested = in_array($key, $existingLeaveRequests, true)
                    || in_array($legacyKey, $existingLeaveRequests, true);
                $sessionStart = Carbon::parse($sessionDateString . ' ' . ($session->gio_bat_dau ?? '00:00:00'));
                $sessionEnd = Carbon::parse($sessionDateString . ' ' . ($session->gio_ket_thuc ?? '00:00:00'));

                if (!$isAdmin && $currentTime->greaterThanOrEqualTo($sessionEnd)) {
                    return null;
                }

                $minutesDiff = max(50, $sessionStart->diffInMinutes($sessionEnd));
                $session->so_tiet = max(1, (int)round($minutesDiff / 50));

                $session->cannot_request = !$this->isValidLeaveDate($session->ngay_hoc ?? null, $isAdmin, $session->gio_bat_dau ?? null);
                $session->leave_time_status = null;

                if (!$isAdmin && $session->cannot_request) {
                    if ($currentTime->greaterThanOrEqualTo($sessionStart)) {
                        $session->leave_time_status = 'ongoing';
                    } elseif ($currentTime->greaterThanOrEqualTo($sessionStart->copy()->subMinutes(30))) {
                        $session->leave_time_status = 'starting_soon';
                    } else {
                        $session->leave_time_status = 'past_deadline';
                    }
                }

                return $session;
            })
            ->filter()
            ->values();

        $monthBase = Carbon::parse($fromDate);
        $monthStart = $monthBase->copy()->startOfMonth()->toDateString();
        $monthEnd = $monthBase->copy()->endOfMonth()->toDateString();
        $usage = $this->teacherLeaveRepository->getMonthlyLeaveUsage($teacherId, $monthStart, $monthEnd);
        $monthlyQuota = CenterTeacherLeaveConstants::DEFAULT_MONTHLY_QUOTA;
        $remainingQuota = max(0, $monthlyQuota - (int)$usage['used']);
        $maxSelectableDays = min($remainingQuota, CenterTeacherLeaveConstants::RANGE_PREVIEW_LIMIT_DAYS);

        return [
            'monthly_quota' => $monthlyQuota,
            'approved_used' => (int)$usage['approved'],
            'pending_used' => (int)$usage['pending'],
            'used_quota' => (int)$usage['used'],
            'remaining_quota' => $remainingQuota,
            'max_selectable_days' => $maxSelectableDays,
            'sessions' => $sessions,
        ];
    }

    /**
     * Build teacher leave range response payload.
     *
     * @param array $context
     * @param array $payload
     *
     * @return array
     */
    public function buildLeaveRangeResponse(array $context, array $payload): array
    {
        $fromDate = (string)($payload['from_date'] ?? '');
        $toDate = (string)($payload['to_date'] ?? '');

        if (substr($fromDate, 0, 7) !== substr($toDate, 0, 7)) {
            return [
                'ok' => false,
                'status' => 422,
                'error' => CenterTeacherLeaveConstants::MSG_SAME_MONTH,
            ];
        }

        $gvId = $context['is_admin']
            ? (int)($payload['gv_id'] ?? 0)
            : (int)($context['gv']->id ?? 0);

        if ($gvId <= 0) {
            return [
                'ok' => false,
                'status' => 422,
                'error' => 'Không xác định được giảng viên.',
            ];
        }

        return [
            'ok' => true,
            'data' => $this->getLeaveRangeData($gvId, $fromDate, $toDate, (bool)($context['is_admin'] ?? false)),
        ];
    }

    /**
     * Handle leave range session request end-to-end.
     *
     * @param Request $request
     * @param array $context
     *
     * @return array
     */
    public function handleLeaveRangeSessionsRequest(Request $request, array $context): array
    {
        try {
            $validated = $this->teacherLeaveRequestValidator
                ->validateLeaveRange($request, (bool)($context['is_admin'] ?? false));
        } catch (ValidationException $exception) {
            return [
                'ok' => false,
                'status' => 422,
                'error' => $exception->validator->errors()->first(),
            ];
        }

        return $this->buildLeaveRangeResponse($context, $validated);
    }

    /**
     * Submit teacher leave requests from validated payload.
     *
     * @param array $context
     * @param array $payload
     * @param string|null $teacherEmail
     *
     * @return array
     */
    public function submitLeaveRequest(array $context, array $payload, string|null $teacherEmail): array
    {
        $fromDate = (string)($payload['from_date'] ?? '');
        $toDate = (string)($payload['to_date'] ?? '');

        if (substr($fromDate, 0, 7) !== substr($toDate, 0, 7)) {
            return [
                'ok' => false,
                'message' => CenterTeacherLeaveConstants::MSG_SAME_MONTH,
            ];
        }

        $gvId = $this->resolveTeacherIdForLeave(
            $context['is_admin'] ? (int)($payload['gv_id'] ?? 0) : null,
            $teacherEmail
        );

        if (!$gvId) {
            return [
                'ok' => false,
                'message' => 'Không xác định được giảng viên',
            ];
        }

        $createdCount = $this->createLeaveRequest([
            'gv_id' => $gvId,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'selected_pairs' => $payload['selected_pairs'] ?? [],
            'so_tiet_nghi' => $payload['so_tiet_nghi'] ?? null,
            'ly_do' => $payload['ly_do'] ?? '',
            'is_admin' => (bool)($context['is_admin'] ?? false),
        ]);

        if ($createdCount <= 0) {
            return [
                'ok' => false,
                'message' => 'Không có lớp/ngày hợp lệ hoặc đã hết phép nghỉ trong tháng.',
            ];
        }

        return [
            'ok' => true,
            'message' => 'Đã gửi ' . $createdCount . ' yêu cầu báo nghỉ',
        ];
    }

    /**
     * Handle cancel leave request with ownership and pending-status checks.
     *
     * @param int $id
     * @param array $context
     *
     * @return array
     */
    public function handleCancelLeaveRequest(int $id, array $context): array
    {
        $leave = $this->teacherLeaveRepository->findLeaveById($id);

        if (!$leave || !empty($leave->huy)) {
            return [
                'ok' => false,
                'message' => CenterTeacherLeaveConstants::FLASH_CANCEL_NOT_FOUND,
            ];
        }

        if (CenterTeacherLeaveConstants::STATUS_PENDING !== (string)$leave->trang_thai) {
            return [
                'ok' => false,
                'message' => CenterTeacherLeaveConstants::FLASH_CANCEL_NOT_ALLOWED,
            ];
        }

        if (empty($context['is_admin'])) {
            $teacherId = (int)($context['gv']->id ?? 0);

            if ($teacherId <= 0 || $teacherId !== (int)$leave->gv_id) {
                return [
                    'ok' => false,
                    'message' => CenterTeacherLeaveConstants::FLASH_CANCEL_NOT_FOUND,
                ];
            }
        }

        if (!$this->teacherLeaveRepository->cancelLeaveRequest($id, empty($context['is_admin']) ? $teacherId : null)) {
            return [
                'ok' => false,
                'message' => CenterTeacherLeaveConstants::FLASH_CANCEL_NOT_ALLOWED,
            ];
        }

        return [
            'ok' => true,
            'message' => CenterTeacherLeaveConstants::FLASH_CANCELLED,
        ];
    }

    /**
     * Handle leave create request end-to-end.
     *
     * @param Request $request
     * @param array $context
     * @param string|null $teacherEmail
     *
     * @return array
     */
    public function handleCreateLeaveRequest(Request $request, array $context, string|null $teacherEmail): array
    {
        try {
            $validated = $this->teacherLeaveRequestValidator
                ->validateCreate($request, (bool)($context['is_admin'] ?? false));
        } catch (ValidationException $exception) {
            return [
                'ok' => false,
                'status' => 422,
                'validation_errors' => $exception->validator,
            ];
        }

        return $this->submitLeaveRequest($context, $validated, $teacherEmail);
    }

    /**
     * Synchronize future sessions for the teacher's assigned classes before leave lookup.
     *
     * @param int $teacherId
     *
     * @return void
     */
    private function syncTeacherLeaveSessions(int $teacherId): void
    {
        foreach ($this->teacherLeaveRepository->getTeacherClassIds($teacherId) as $classId) {
            try {
                $this->classSessionSyncService->synchronizeFuture($classId);
            } catch (Throwable) {
                continue;
            }
        }
    }

    /**
     * Build flash payload for student leave review result.
     *
     * @param array $result
     *
     * @return array
     */
    private function buildStudentLeaveFlashResult(array $result): array
    {
        return [
            'flash_key' => !empty($result['success'])
                ? CenterTeacherDashboardConstants::FLASH_KEY_SUCCESS
                : CenterTeacherDashboardConstants::FLASH_KEY_ERROR,
            'message' => $result['message'] ?? '',
        ];
    }

    /**
     * Resolve actor email for leave review actions.
     *
     * @return string
     */
    private function resolveProcessedByEmail(): string
    {
        return (string)(session('emailgv') ?: session('emailtrungtam') ?: '');
    }

    /**
     * Review student leave within teacher class scope.
     *
     * @param int $leaveId
     * @param array $classIds
     * @param string $processedBy
     * @param string $status
     * @param string|null $note
     *
     * @return array
     */
    private function reviewStudentLeave(
        int $leaveId,
        array $classIds,
        string $processedBy,
        string $status,
        ?string $note
    ): array {
        $leave = $this->dashboardRepository->findPendingStudentLeaveForClasses($leaveId, $classIds);

        if (!$leave) {
            return [
                'success' => false,
                'message' => CenterTeacherDashboardConstants::FLASH_STUDENT_LEAVE_NOT_FOUND,
            ];
        }

        $this->dashboardRepository->updateStudentLeaveStatus($leaveId, [
            'trang_thai' => $status,
            'duyet_boi' => $processedBy,
            'ngay_duyet' => now(),
            'ghi_chu_duyet' => $note,
            'updated_at' => now(),
        ]);

        if (CenterDonNghiConstants::STATUS_APPROVED === $status) {
            $this->sessionCancellationService->cancelOneOnOneOnlineSession($leaveId, $processedBy);
        }

        return [
            'success' => true,
            'message' => CenterDonNghiConstants::STATUS_APPROVED === $status
                ? CenterDonNghiConstants::FLASH_APPROVED
                : CenterDonNghiConstants::FLASH_REJECTED,
        ];
    }

    /**
     * Map student leave row for list display.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function mapStudentLeaveListRow(stdClass $row): stdClass
    {
        $row->student_label = $this->resolvePersonLabel($row->student_name ?? null, $row->masv ?? null);
        $row->class_label = $row->ten_lop ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_CLASS;
        $row->leave_date_label = $this->formatDate($row->ngay_nghi ?? null);
        $row->leave_time_label = !empty($row->gio_bat_dau)
            ? substr((string)$row->gio_bat_dau, 0, 5) . ' - ' . substr((string)$row->gio_ket_thuc, 0, 5)
            : '';
        $row->created_at_label = $this->formatDateTime($row->created_at ?? null);
        $row->approved_at_label = $this->formatDateTime($row->ngay_duyet ?? null);
        $row->approved_by_label = trim((string)($row->duyet_boi ?? ''))
            ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $row->status_label = CenterDonNghiConstants::STATUS_LABELS[$row->trang_thai]
            ?? CenterDonNghiConstants::STATUS_LABELS[CenterDonNghiConstants::STATUS_PENDING];

        return $row;
    }

    /**
     * Format date for dashboard display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatDate(mixed $value): string
    {
        if (!$value) {
            return CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        }

        return Carbon::parse($value)->format(CenterTeacherDashboardConstants::DATE_DISPLAY_FORMAT);
    }

    /**
     * Enrich teacher leave row for list display.
     *
     * @param object $row
     *
     * @return object
     */
    private function enrichTeacherLeaveRow(object $row): object
    {
        $row->ngay_nghi_display = $this->formatLeaveDateDisplay($row->ngay_nghi ?? null);
        $row->created_at_display = $this->formatLeaveDatetimeDisplay($row->created_at ?? null);
        $row->can_cancel = empty($row->huy) && CenterTeacherLeaveConstants::STATUS_PENDING === (string)($row->trang_thai ?? '');

        return $row;
    }

    /**
     * Check whether a leave date is valid for display and insert.
     *
     * @param mixed $value
     * @param bool $isAdmin
     * @param string|null $startTime
     *
     * @return bool
     */
    private function isValidLeaveDate($value, bool $isAdmin = false, string|null $startTime = null): bool
    {
        $parsed = $this->parseValidLeaveDate($value);

        if (!$parsed) {
            return false;
        }

        if ($isAdmin) {
            return true;
        }

        $sessionStart = Carbon::parse($parsed->toDateString() . ' ' . ($startTime ?: '00:00:00'));

        return now()->lessThanOrEqualTo($sessionStart->subHours(CenterTeacherLeaveConstants::HOURS_BEFORE_TEACHER_LEAVE));
    }

    /**
     * Format a leave date for list display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatLeaveDateDisplay($value): string
    {
        $parsed = $this->parseValidLeaveDate($value);

        return $parsed
            ? $parsed->format(CenterTeacherLeaveConstants::DATE_DISPLAY_FORMAT)
            : CenterTeacherLeaveConstants::EMPTY_DISPLAY;
    }

    /**
     * Format a leave datetime for list display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatLeaveDatetimeDisplay($value): string
    {
        $parsed = $this->parseValidLeaveDate($value);

        return $parsed
            ? $parsed->format(CenterTeacherLeaveConstants::DATETIME_DISPLAY_FORMAT)
            : CenterTeacherLeaveConstants::EMPTY_DISPLAY;
    }

    /**
     * Parse a leave date when the year is valid.
     *
     * @param mixed $value
     *
     * @return Carbon|null
     */
    private function parseValidLeaveDate($value): ?Carbon
    {
        $raw = trim((string)$value);

        if ('' === $raw || str_starts_with($raw, '0000')) {
            return null;
        }

        try {
            $parsed = Carbon::parse($raw);
        } catch (Throwable) {
            return null;
        }

        if ($parsed->year < CenterTeacherLeaveConstants::MIN_VALID_YEAR) {
            return null;
        }

        return $parsed;
    }

    /**
     * Format datetime for dashboard display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatDateTime(mixed $value): string
    {
        if (!$value) {
            return CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        }

        return Carbon::parse($value)->format(CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT);
    }

    /**
     * Resolve display name for a student.
     *
     * @param string|null $name
     * @param string|null $masv
     *
     * @return string
     */
    private function resolvePersonLabel(?string $name, ?string $masv): string
    {
        $trimmed = trim((string)$name);

        if ('' !== $trimmed) {
            return $trimmed;
        }

        if ($masv) {
            return (string)$masv;
        }

        return CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_STUDENT;
    }
}

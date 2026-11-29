<?php

namespace App\Handler\Center\HocVien;

use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterNotificationConstants;
use App\Repository\Center\HocVienDonNghiRepository;
use App\Services\Center\CenterLeaveEvidenceService;
use App\Services\Center\CenterStudentLeaveRequestEmailService;
use App\Services\Center\CenterStudentLeaveSessionCancellationService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class HocVienDonNghiHandler
{
    public function __construct(
        private readonly HocVienDonNghiRepository $repository,
        private readonly CenterLeaveEvidenceService $leaveEvidence,
        private readonly CenterStudentLeaveRequestEmailService $leaveRequestEmailService,
        private readonly CenterStudentLeaveSessionCancellationService $sessionCancellationService
    ) {
    }

    /**
     * Get student leave requests and active classes list.
     *
     * @param string $masv
     * @param string $hvBase
     *
     * @return array
     */
    public function getLeaveData(string $masv, string $hvBase, array $filters = []): array
    {
        $classes = $this->repository->getStudentActiveClasses($masv);
        $rawLeaves = $this->repository->getStudentLeaves($masv, $filters);

        $leaves = $rawLeaves->through(function ($row) {
            $row->ngay_nghi_display = Carbon::parse($row->ngay_nghi)->format('d/m/Y');
            $row->ngay_gui_display = Carbon::parse($row->created_at)->format('d/m/Y H:i');

            $used = (int)($row->leave_used ?? 0);
            $quota = null !== $row->leave_quota ? (int)$row->leave_quota : null;

            if (null === $quota || $quota <= 0) {
                $row->so_buoi_co_phep = $used;
                $row->so_buoi_khong_phep = 0;
            } else {
                $row->so_buoi_co_phep = min($used, $quota);
                $row->so_buoi_khong_phep = max(0, $used - $quota);
            }

            $statusInfo = match ($row->trang_thai) {
                CenterDonNghiConstants::STATUS_APPROVED => [
                    'label' => 'Đã duyệt',
                    'badge' => 'bl-badge-approved',
                    'icon' => 'fa-check',
                ],
                CenterDonNghiConstants::STATUS_REJECTED => [
                    'label' => 'Từ chối',
                    'badge' => 'bl-badge-rejected',
                    'icon' => 'fa-times',
                ],
                default => [
                    'label' => 'Chờ duyệt',
                    'badge' => 'bl-badge-pending',
                    'icon' => 'fa-clock-o',
                ],
            };

            $row->trang_thai_label = $statusInfo['label'];
            $row->trang_thai_badge = $statusInfo['badge'];
            $row->trang_thai_icon = $statusInfo['icon'];
            $row->can_cancel = (CenterDonNghiConstants::STATUS_PENDING === $row->trang_thai);

            $row->evidence_url = $this->leaveEvidence->url($row->file_minh_chung);
            $row->evidence_label = $row->file_minh_chung ? basename($row->file_minh_chung) : null;

            return $row;
        });

        return [
            'leaves' => $leaves,
            'classes' => $classes,
            'hvBase' => $hvBase,
            'masv' => $masv,
        ];
    }

    /**
     * Cancel pending student leave request.
     *
     * @param int $id
     * @param string $masv
     *
     * @return array
     */
    public function cancelLeaveRequest(int $id, string $masv): array
    {
        $leave = $this->repository->findLeaveByIdAndStudent($id, $masv);

        if (!$leave) {
            return [
                'ok' => false,
                'message' => 'Đơn xin nghỉ không tồn tại hoặc bạn không có quyền thao tác.',
            ];
        }

        if (CenterDonNghiConstants::STATUS_PENDING !== (string)$leave->trang_thai) {
            return [
                'ok' => false,
                'message' => 'Chỉ có thể hủy đơn xin nghỉ đang ở trạng thái Chờ duyệt.',
            ];
        }

        $this->repository->deleteLeaveRequest($id);
        $this->leaveEvidence->delete($leave->file_minh_chung);

        return [
            'ok' => true,
            'message' => 'Hủy đơn xin nghỉ phép thành công!',
        ];
    }

    /**
     * Process and validate student leave request submission.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return array
     */
    public function submitLeaveRequest(string $masv, Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'center_lhp_id' => 'required|integer',
            'lich_day_id' => 'required|string',
            'ly_do' => 'required|string|max:1000',
            'file_minh_chung' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
        ], [
            'center_lhp_id.required' => 'Vui lòng chọn lớp học.',
            'lich_day_id.required' => 'Vui lòng chọn buổi học muốn xin nghỉ.',
            'ly_do.required' => 'Vui lòng nhập lý do xin nghỉ.',
            'file_minh_chung.mimes' => 'Tệp đính kèm phải là ảnh (jpg, png, gif) hoặc file PDF.',
            'file_minh_chung.max' => 'Dung lượng tệp đính kèm không được vượt quá 5MB.',
        ]);

        if ($validator->fails()) {
            return [
                'ok' => false,
                'errors' => $validator->errors(),
                'message' => $validator->errors()->first(),
            ];
        }

        $activeClasses = $this->repository->getStudentActiveClasses($masv);
        $classIds = $activeClasses->pluck('id')->toArray();

        if (!in_array((int)$request->input('center_lhp_id'), $classIds, true)) {
            return [
                'ok' => false,
                'message' => 'Lớp học đã chọn không hợp lệ hoặc bạn không tham gia lớp này.',
            ];
        }

        $sessionValue = explode('|', (string)$request->input('lich_day_id'), 2);
        $sessionType = $sessionValue[0] ?? '';
        $sessionId = isset($sessionValue[1]) && ctype_digit($sessionValue[1]) ? (int)$sessionValue[1] : 0;
        $isOnline = CenterClassSessionConstants::MODE_ONLINE === $sessionType;

        if ($sessionId <= 0 || !in_array($sessionType, [
            CenterClassSessionConstants::MODE_ONLINE,
            CenterClassSessionConstants::MODE_OFFLINE,
        ], true)) {
            return [
                'ok' => false,
                'message' => 'Buổi học đã chọn không hợp lệ hoặc không thuộc lớp học này.',
            ];
        }

        $session = $this->repository->findClassSession(
            (int)$request->input('center_lhp_id'),
            $sessionId,
            $sessionType
        );

        if (!$session) {
            return [
                'ok' => false,
                'message' => 'Buổi học đã chọn không hợp lệ hoặc không thuộc lớp học này.',
            ];
        }

        $sessionDate = Carbon::parse($session->ngay)->toDateString();

        $teacherOff = $this->repository->getTeacherLeaveSessions((int)$request->input('center_lhp_id'))
            ->contains(static function (object $leave) use ($session, $sessionDate, $sessionType): bool {
                if ($leave->session_id) {
                    return $leave->session_type === $sessionType
                        && (int)$leave->session_id === (int)$session->id;
                }

                return Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDate;
            });

        if ($teacherOff) {
            return [
                'ok' => false,
                'message' => 'Buổi học này đã có đơn báo nghỉ của giảng viên, không thể xin nghỉ.',
            ];
        }

        if ($this->repository->hasExistingLeaveForSession(
            (int)$request->input('center_lhp_id'),
            $masv,
            $sessionId,
            $sessionType
        )) {
            return [
                'ok' => false,
                'message' => 'Buổi học này đã có đơn xin nghỉ, không thể gửi lại.',
            ];
        }

        $deadline = Carbon::parse($session->ngay . ' ' . $session->gio_bat_dau)->subMinutes(CenterDonNghiConstants::STUDENT_MIN_ADVANCE_MINUTES);

        if ($deadline->isPast()) {
            return [
                'ok' => false,
                'message' => 'Không thể xin nghỉ học (đơn xin nghỉ phải gửi trước giờ học tối thiểu 2 tiếng).',
            ];
        }

        try {
            $fileMinhChung = $this->leaveEvidence->store($request->file('file_minh_chung'));
        } catch (Throwable $exception) {
            report($exception);

            return [
                'ok' => false,
                'message' => 'Không thể lưu tệp minh chứng. Vui lòng thử lại sau.',
            ];
        }

        $data = [
            'masv' => $masv,
            'center_lhp_id' => (int)$request->input('center_lhp_id'),
            'lich_day_id' => $isOnline ? null : $sessionId,
            'online_session_id' => $isOnline ? $sessionId : null,
            'ngay_nghi' => $session->ngay,
            'ly_do' => $request->input('ly_do'),
            'file_minh_chung' => $fileMinhChung,
            'trang_thai' => CenterDonNghiConstants::STATUS_PENDING,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        try {
            $created = $this->repository->createLeaveRequest($data);
        } catch (Throwable $exception) {
            $this->leaveEvidence->delete($fileMinhChung);

            throw $exception;
        }

        if (!$created['created']) {
            $this->leaveEvidence->delete($fileMinhChung);

            return [
                'ok' => false,
                'message' => 'Buổi học này đã có đơn xin nghỉ, không thể gửi lại.',
            ];
        }

        $isAutoApproved = (bool)$created['auto_approved'];
        $this->notifyTeacherAndAcademicAffairs(
            (int)$request->input('center_lhp_id'),
            $masv,
            $sessionId,
            $sessionType,
            Carbon::parse($session->ngay),
            (string)$request->input('ly_do'),
            (string)$session->gio_bat_dau,
            (string)$session->gio_ket_thuc,
            $isAutoApproved
        );

        if ($isAutoApproved) {
            $this->sessionCancellationService->cancelOneOnOneOnlineSession((int)$created['id']);
        }

        return [
            'ok' => true,
            'message' => $isAutoApproved
                ? 'Đơn xin nghỉ đã được duyệt tự động theo quy định của lớp. Giáo viên và Phòng Đào tạo đã được thông báo.'
                : 'Gửi đơn xin nghỉ thành công. Đơn đang chờ Phòng Đào tạo phê duyệt vì đã vượt số buổi nghỉ tối đa của lớp.',
        ];
    }

    /**
     * Get class sessions formatted for leave request select option.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return array
     */
    public function getClassSessionsForLeave(int $classId, string $masv): array
    {
        $rawSessions = $this->repository->getClassSessions($classId);
        $quotaInfo = $this->repository->getClassLeaveQuotaInfo($classId, $masv);
        $sessions = [];

        $existingLeaveSessions = $this->repository->getExistingLeaveSessions($classId, $masv);
        $existingSessionKeys = [];
        $legacyLeaveDates = [];
        foreach ($existingLeaveSessions as $leave) {
            if ($leave->online_session_id) {
                $existingSessionKeys[] = CenterClassSessionConstants::MODE_ONLINE . ':' . $leave->online_session_id;
            } elseif ($leave->lich_day_id) {
                $existingSessionKeys[] = CenterClassSessionConstants::MODE_OFFLINE . ':' . $leave->lich_day_id;
            } else {
                $legacyLeaveDates[] = Carbon::parse($leave->ngay_nghi)->toDateString();
            }
        }

        $teacherLeaveSessions = $this->repository->getTeacherLeaveSessions($classId);

        $requestedMask = [];

        foreach ($rawSessions as $index => $session) {
            $dateStr = Carbon::parse($session->ngay)->toDateString();
            $sessionKey = $session->session_type . ':' . $session->id;
            $requestedMask[$index] = in_array($sessionKey, $existingSessionKeys, true)
                || in_array($dateStr, $legacyLeaveDates, true);
        }

        $totalSessions = count($rawSessions);

        foreach ($rawSessions as $index => $session) {
            $sessionDateTime = Carbon::parse($session->ngay . ' ' . $session->gio_bat_dau);
            $deadline = $sessionDateTime->copy()->subMinutes(CenterDonNghiConstants::STUDENT_MIN_ADVANCE_MINUTES);
            $isPast = $deadline->isPast();

            $dateDisplay = Carbon::parse($session->ngay)->format('d/m/Y');
            $dayOfWeek = Carbon::parse($session->ngay)->dayOfWeek;
            $dayName = match ($dayOfWeek) {
                0 => 'Chủ Nhật',
                1 => 'Thứ Hai',
                2 => 'Thứ Ba',
                3 => 'Thứ Tư',
                4 => 'Thứ Năm',
                5 => 'Thứ Sáu',
                6 => 'Thứ Bảy',
                default => ''
            };

            $timeDisplay = substr($session->gio_bat_dau, 0, 5) . ' - ' . substr($session->gio_ket_thuc, 0, 5);

            $sessionDateString = Carbon::parse($session->ngay)->toDateString();
            $sessionKey = $session->session_type . ':' . $session->id;
            $isTeacherOff = $teacherLeaveSessions->contains(static function (object $leave) use ($session, $sessionDateString): bool {
                if ($leave->session_id) {
                    return $leave->session_type === $session->session_type
                        && (int)$leave->session_id === (int)$session->id;
                }

                return Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDateString;
            });
            $alreadyRequested = in_array($sessionKey, $existingSessionKeys, true)
                || in_array($sessionDateString, $legacyLeaveDates, true)
                || $isTeacherOff;

            $isConsecutiveThree = false;

            if (!$alreadyRequested) {
                $tempMask = $requestedMask;
                $tempMask[$index] = true;

                if (
                    ($index >= 2 && ($tempMask[$index - 2] ?? false) && ($tempMask[$index - 1] ?? false)) ||
                    ($index >= 1 && $index + 1 < $totalSessions && ($tempMask[$index - 1] ?? false) && ($tempMask[$index + 1] ?? false)) ||
                    ($index + 2 < $totalSessions && ($tempMask[$index + 1] ?? false) && ($tempMask[$index + 2] ?? false))
                ) {
                    $isConsecutiveThree = true;
                }
            }

            $labelSuffix = '';

            if ($isTeacherOff) {
                $labelSuffix = ' (Giảng viên báo nghỉ - không thể chọn)';
            } elseif (in_array($sessionKey, $existingSessionKeys, true) || in_array($sessionDateString, $legacyLeaveDates, true)) {
                $labelSuffix = ' [Đã có đơn xin nghỉ]';
            }

            $sessions[] = [
                'id' => $session->id,
                'session_type' => $session->session_type,
                'ngay' => $session->ngay,
                'label' => "{$dateDisplay} ({$dayName}, {$timeDisplay})" . ($isPast ? ' [Quá hạn báo nghỉ]' : '') . $labelSuffix,
                'is_past' => $isPast,
                'already_requested' => $alreadyRequested,
                'is_teacher_off' => $isTeacherOff,
                'is_consecutive_three' => $isConsecutiveThree,
                'sort_group' => $isPast ? 2 : ($alreadyRequested ? 1 : 0),
                'sort_at' => $sessionDateTime->format('Y-m-d H:i:s'),
            ];
        }

        usort($sessions, static function (array $first, array $second): int {
            if ($first['sort_group'] !== $second['sort_group']) {
                return $first['sort_group'] <=> $second['sort_group'];
            }

            return $first['sort_at'] <=> $second['sort_at'];
        });

        $sessions = array_map(static function (array $session): array {
            unset($session['sort_group'], $session['sort_at']);

            return $session;
        }, $sessions);

        return [
            'sessions' => $sessions,
            'quota_info' => $quotaInfo,
        ];
    }

    /**
     * Notify the student, class teacher, and academic affairs about a leave request.
     *
     * @param int $classId
     * @param string $masv
     * @param int $sessionId
     * @param string $sessionType
     * @param Carbon $leaveDate
     * @param string $reason
     * @param string $startTime
     * @param string $endTime
     * @param bool $autoApproved
     *
     * @return void
     */
    private function notifyTeacherAndAcademicAffairs(
        int $classId,
        string $masv,
        int $sessionId,
        string $sessionType,
        Carbon $leaveDate,
        string $reason,
        string $startTime,
        string $endTime,
        bool $autoApproved
    ): void {
        try {
            $context = $this->repository->getLeaveNotificationContext($classId, $masv);

            if (!$context) {
                return;
            }

            $leaveDateLabel = $leaveDate->format('d/m/Y');
            $classLabel = trim(($context->ten_lop ?? 'Lớp học') . (!empty($context->ma_lop) ? ' (' . $context->ma_lop . ')' : ''));
            $studentLabel = 'Học viên ' . $masv;
            $timeLabel = substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5);
            $title = $autoApproved ? 'Đơn xin nghỉ học của học viên đã được duyệt' : 'Đơn xin nghỉ học đang chờ duyệt';
            $content = $autoApproved
                ? 'Đơn xin nghỉ của ' . $studentLabel . ' ngày ' . $leaveDateLabel . ' (' . $timeLabel . ') tại ' . $classLabel . ' đã được duyệt tự động theo định mức nghỉ của lớp.'
                : $studentLabel . ' gửi đơn xin nghỉ ngày ' . $leaveDateLabel . ' (' . $timeLabel . ') tại ' . $classLabel . '. Đơn đang chờ Phòng Đào tạo phê duyệt.';

            if ($autoApproved) {
                $this->leaveRequestEmailService->queueApprovedEmails(
                    $classId,
                    $masv,
                    $sessionId,
                    $sessionType,
                    $leaveDate->toDateString(),
                    $reason,
                    true
                );
            }

            DB::table('table_center_notification')->insert([
                'title' => $title,
                'content' => $content,
                'loai' => CenterNotificationConstants::TYPE_INFO,
                'hinh_thuc' => CenterNotificationConstants::CHANNEL_WEB,
                'target' => CenterNotificationConstants::TARGET_STAFF,
                'center_lhp_id' => $classId,
                'sent_by' => CenterNotificationConstants::SYSTEM_SENDER,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($autoApproved) {
                DB::table('table_center_notification')->insert([
                    'title' => 'Đơn xin nghỉ học đã được duyệt tự động',
                    'content' => 'Đơn xin nghỉ ngày ' . $leaveDateLabel . ' của bạn đã được duyệt tự động do còn số buổi nghỉ cho phép.',
                    'loai' => CenterNotificationConstants::TYPE_SUCCESS,
                    'hinh_thuc' => CenterNotificationConstants::CHANNEL_WEB,
                    'target' => CenterNotificationConstants::TARGET_STUDENT,
                    'masv' => $masv,
                    'center_lhp_id' => $classId,
                    'sent_by' => CenterNotificationConstants::SYSTEM_SENDER,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}

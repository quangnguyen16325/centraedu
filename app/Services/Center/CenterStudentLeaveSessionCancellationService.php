<?php

namespace App\Services\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Repository\Center\HocVienDonNghiRepository;
use App\Repository\Center\NotificationRepository;
use Carbon\Carbon;
use stdClass;
use Throwable;

class CenterStudentLeaveSessionCancellationService
{
    public function __construct(
        private readonly HocVienDonNghiRepository $leaveRepository,
        private readonly NotificationRepository $notificationRepository,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Cancel the online session of an approved one-on-one class leave and notify student, teachers and staff.
     *
     * @param int $leaveId
     * @param string $sentBy
     *
     * @return bool
     */
    public function cancelOneOnOneOnlineSession(int $leaveId, string $sentBy = CenterNotificationConstants::SYSTEM_SENDER): bool
    {
        try {
            $session = $this->leaveRepository->cancelOneOnOneOnlineSessionForLeave($leaveId);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        if (!$session) {
            return false;
        }

        $this->notifyCancellation($session, $sentBy);

        return true;
    }

    /**
     * Send cancellation notifications for a one-on-one online session.
     *
     * @param stdClass $session
     * @param string $sentBy
     *
     * @return void
     */
    private function notifyCancellation(stdClass $session, string $sentBy): void
    {
        $classId = (int)$session->center_lhp_id;
        $masv = (string)$session->masv;
        $tenLop = (string)($session->ten_lop ?? 'Lớp học');
        $classLabel = trim($tenLop . (!empty($session->ma_lop) ? ' (' . $session->ma_lop . ')' : ''));
        $sessionLabel = Carbon::parse($session->ngay_hoc)->format('d/m/Y')
            . ' (' . substr((string)$session->gio_bat_dau, 0, 5) . ' - ' . substr((string)$session->gio_ket_thuc, 0, 5) . ')';
        $title = 'Hủy buổi học trực tuyến lớp 1:1';
        $variables = ['ten_lop' => $tenLop];

        try {
            $this->autoNotificationService->notifyStudent(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, $masv, [
                'title' => $title,
                'content' => 'Buổi học trực tuyến ngày ' . $sessionLabel . ' lớp ' . $classLabel . ' đã được hủy do đơn xin nghỉ của bạn đã được duyệt.',
                'loai' => CenterNotificationConstants::TYPE_WARNING,
                'center_lhp_id' => $classId,
                'sent_by' => $sentBy,
            ], $variables);
        } catch (Throwable $exception) {
            report($exception);
        }

        $content = 'Buổi học trực tuyến ngày ' . $sessionLabel . ' lớp ' . $classLabel
            . ' đã được hủy do học viên ' . $masv . ' xin nghỉ và đơn đã được duyệt.';

        try {
            $this->autoNotificationService->notifyClassTeachers(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, $classId, [
                'title' => $title,
                'content' => $content,
                'loai' => CenterNotificationConstants::TYPE_WARNING,
                'sent_by' => $sentBy,
            ], $variables);
        } catch (Throwable $exception) {
            report($exception);
        }

        try {
            $this->notificationRepository->create([
                'title' => $title,
                'content' => $content,
                'loai' => CenterNotificationConstants::TYPE_WARNING,
                'hinh_thuc' => CenterNotificationConstants::CHANNEL_WEB,
                'target' => CenterNotificationConstants::TARGET_STAFF,
                'center_lhp_id' => $classId,
                'sent_by' => $sentBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}

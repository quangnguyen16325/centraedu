<?php

namespace App\Services\Center;

use App\Constants\CenterTimetableConstants;
use App\Mail\CenterStudentLeaveRequestMail;
use App\Repository\Center\HocVienDonNghiRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CenterStudentLeaveRequestEmailService
{
    public function __construct(
        private readonly HocVienDonNghiRepository $repository
    ) {
    }

    /**
     * Queue approval emails for the student and class teacher.
     *
     * @param int $classId
     * @param string $masv
     * @param int $sessionId
     * @param string $sessionType
     * @param string $leaveDate
     * @param string $reason
     * @param bool $autoApproved
     *
     * @return void
     */
    public function queueApprovedEmails(
        int $classId,
        string $masv,
        int $sessionId,
        string $sessionType,
        string $leaveDate,
        string $reason,
        bool $autoApproved
    ): void {
        try {
            $context = $this->repository->getLeaveNotificationContext($classId, $masv, $sessionId, $sessionType);

            if (!$context) {
                return;
            }

            $classLabel = trim(($context->ten_lop ?? 'Lớp học') . (!empty($context->ma_lop) ? ' (' . $context->ma_lop . ')' : ''));
            $studentName = trim((string)($context->student_name ?? '')) ?: 'Chưa cập nhật';
            $studentLabel = $masv . ' - ' . $studentName;
            $timeLabel = !empty($context->session_start_time) && !empty($context->session_end_time)
                ? substr((string)$context->session_start_time, 0, 5) . ' - ' . substr((string)$context->session_end_time, 0, 5)
                : 'Chưa xác định';
            $leaveDate = Carbon::parse($leaveDate);
            $leaveDateLabel = CenterTimetableConstants::DAY_LABELS[$leaveDate->dayOfWeekIso - 1]
                . ', ' . $leaveDate->format('d/m/Y');

            foreach ([
                ['email' => $context->student_email, 'role' => 'student'],
                ['email' => $context->teacher_email, 'role' => 'teacher'],
            ] as $recipient) {
                if (empty($recipient['email'])) {
                    continue;
                }

                $mail = new CenterStudentLeaveRequestMail(
                    $recipient['role'],
                    $studentLabel,
                    $classLabel,
                    $leaveDateLabel,
                    $timeLabel,
                    $reason,
                    $autoApproved
                );
                $mail->onConnection('sync');
                $mail->onQueue('center-leave-mail');

                try {
                    Mail::to((string)$recipient['email'])->queue($mail);
                } catch (Throwable $exception) {
                    report($exception);
                }
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}

<?php

namespace App\Services\Center;

use App\Constants\CenterTimetableConstants;
use App\Mail\CenterTeacherLeaveApprovedMail;
use App\Repository\Center\AdminTeacherLeaveRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CenterTeacherLeaveApprovedEmailService
{
    public function __construct(
        private readonly AdminTeacherLeaveRepository $repository
    ) {
    }

    /**
     * Queue approval emails for the teacher and affected students.
     *
     * @param int $id
     *
     * @return void
     */
    public function queueApprovedEmails(int $id): void
    {
        try {
            $context = $this->repository->getApprovalEmailContext($id);

            if (!$context) {
                return;
            }

            foreach ($context->sessions as $session) {
                $classLabel = trim(($session->ten_lop ?? 'Lớp học') . (!empty($session->ma_lop) ? ' (' . $session->ma_lop . ')' : ''));
                $leaveDate = Carbon::parse($session->ngay_nghi);
                $dateLabel = CenterTimetableConstants::DAY_LABELS[$leaveDate->dayOfWeekIso - 1]
                    . ', ' . $leaveDate->format('d/m/Y');
                $scheduledTime = $this->repository->getSessionTime((string)$session->session_type, (int)$session->session_id);
                $timeLabel = $scheduledTime
                    ? substr((string)$scheduledTime->gio_bat_dau, 0, 5) . ' - ' . substr((string)$scheduledTime->gio_ket_thuc, 0, 5)
                    : 'Chưa xác định';

                $recipients = [];
                if (!empty($context->teacher_email)) {
                    $recipients[(string)$context->teacher_email] = 'teacher';
                }
                foreach ($this->repository->getActiveStudentEmailsForClass((int)$session->center_lhp_id) as $email) {
                    $recipients[(string)$email] = 'student';
                }

                foreach ($recipients as $email => $role) {
                    $mail = new CenterTeacherLeaveApprovedMail(
                        $role,
                        trim((string)($context->teacher_code ?? '')),
                        trim((string)$context->teacher_name) ?: 'Giảng viên',
                        $classLabel,
                        $dateLabel,
                        $timeLabel,
                        (string)($context->ly_do ?? '')
                    );
                    $mail->onConnection('sync');
                    $mail->onQueue('center-leave-mail');

                    try {
                        Mail::to($email)->queue($mail);
                    } catch (Throwable $exception) {
                        report($exception);
                    }
                }
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}

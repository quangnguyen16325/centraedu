<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CenterTeacherLeaveApprovedMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public int $tries = 3;
    public array $backoff = [60, 180, 600];

    public function __construct(
        public readonly string $recipientRole,
        public readonly string $teacherCode,
        public readonly string $teacherName,
        public readonly string $classLabel,
        public readonly string $leaveDateLabel,
        public readonly string $timeLabel,
        public readonly string $reason
    ) {
    }

    /**
     * Build the approved teacher leave email.
     *
     * @return self
     */
    public function build(): self
    {
        $subject = 'student' === $this->recipientRole
            ? '[Kotora] Thông báo giảng viên nghỉ dạy'
            : '[Kotora] Đơn báo nghỉ dạy đã được phê duyệt';

        return $this->from(config('mail.from.address'), 'Kotora')
            ->replyTo('support@kotora.edu.vn', 'Kotora')
            ->subject($subject)
            ->view('emails.center_teacher_leave_approved');
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CenterStudentLeaveRequestMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public int $tries = 3;
    public array $backoff = [60, 180, 600];

    public function __construct(
        public readonly string $recipientRole,
        public readonly string $studentLabel,
        public readonly string $classLabel,
        public readonly string $leaveDateLabel,
        public readonly string $timeLabel,
        public readonly string $reason,
        public readonly bool $autoApproved
    ) {
    }

    /**
     * Build the leave request email.
     *
     * @return self
     */
    public function build(): self
    {
        $subject = 'student' === $this->recipientRole
            ? '[Kotora] Đơn nghỉ học đã được phê duyệt'
            : '[Kotora] Thông báo học viên nghỉ học';

        return $this->from(config('mail.from.address'), 'Kotora')
            ->replyTo('support@kotora.edu.vn', 'Kotora')
            ->subject($subject)
            ->view('emails.center_student_leave_request');
    }
}

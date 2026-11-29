<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CenterStudentAccountMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $studentLabel,
        public readonly string $username,
        public readonly string $loginUrl,
        public readonly string $appIosUrl = '',
        public readonly string $appAndroidUrl = ''
    ) {
    }

    /**
     * Build the student account email.
     *
     * @return self
     */
    public function build(): self
    {
        return $this->from(config('mail.from.address'), 'Kotora')
            ->replyTo('support@kotora.edu.vn', 'Kotora')
            ->subject('[Kotora] Thông tin tài khoản học tập')
            ->view('emails.center_student_account');
    }
}

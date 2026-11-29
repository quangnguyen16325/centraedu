<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpPasswordResetMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public string $otp;
    public string $userName;
    public string $appName;

    /**
     * Create a new message instance.
     *
     * @param string $otp
     * @param string $userName
     * @param string $appName
     */
    public function __construct(string $otp, string $userName = '', string $appName = '')
    {
        $this->otp = $otp;
        $this->userName = $userName ?: 'Bạn';
        $this->appName = $appName ?: 'Kotora';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): self
    {
        return $this->from(config('mail.from.address'), 'Kotora')
            ->subject('Mã OTP đặt lại mật khẩu - ' . $this->appName)
            ->view('emails.otp_password_reset');
    }
}

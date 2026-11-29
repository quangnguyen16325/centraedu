<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InviteActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $activationUrl;
    public string $studentName;
    public string $schoolName;

    /**
     * @param string $activationUrl  Full URL to activate account
     * @param string $studentName    Student display name (hodem + ten)
     * @param string $schoolName     School name from settings
     */
    public function __construct(string $activationUrl, string $studentName, string $schoolName = '')
    {
        $this->activationUrl = $activationUrl;
        $this->studentName = $studentName;
        $this->schoolName = $schoolName ?: 'Hệ thống Đào tạo';
    }

    public function build(): self
    {
        return $this->subject('Kích hoạt tài khoản - ' . $this->schoolName)
                    ->view('emails.invite_activation');
    }
}

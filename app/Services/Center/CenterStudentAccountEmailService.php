<?php

namespace App\Services\Center;

use App\Constants\CenterNotificationSettingConstants;
use App\Mail\CenterStudentAccountMail;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CenterStudentAccountEmailService
{
    public function __construct(
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Send the welcome email for a self-registered account.
     *
     * @param string $email
     * @param string $fullName
     *
     * @return void
     */
    public function sendRegistrationWelcome(string $email, string $fullName): void
    {
        $email = trim($email);

        if ('' === $email) {
            return;
        }

        $setting = $this->autoNotificationService->getSetting(
            CenterNotificationSettingConstants::EVENT_ACCOUNT,
            CenterNotificationSettingConstants::RECIPIENT_STUDENT
        );

        if (!$setting['email'] || !$this->isKotoraHost()) {
            return;
        }

        try {
            Mail::to($email)->send(new CenterStudentAccountMail(
                trim($fullName) ?: $email,
                $email,
                $this->loginUrl(),
                (string)config('services.kotora_app.ios_url', ''),
                (string)config('services.kotora_app.android_url', '')
            ));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Check whether the current request runs on a Kotora domain.
     *
     * @return bool
     */
    private function isKotoraHost(): bool
    {
        $host = strtolower(request()->getHost());

        return 'kotora.edu.vn' === $host || str_ends_with($host, '.kotora.edu.vn');
    }

    /**
     * Build the student web login URL.
     *
     * @return string
     */
    private function loginUrl(): string
    {
        return rtrim((string)config('app.url'), '/') . (config('app.is_center') ? '/dang-nhap' : '/center/dang-nhap');
    }
}

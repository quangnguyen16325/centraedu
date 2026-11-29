<?php

namespace App\Services\Api;

use App\Constants\MobilePasswordResetConstants as Reset;
use App\Mail\OtpPasswordResetMail;
use App\Repository\Api\AuthApiRepository;
use App\Repository\Api\MobilePasswordResetRepository;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Timebox;
use Throwable;
use RuntimeException;

class MobilePasswordResetService
{
    /**
     * Create the mobile recovery service.
     *
     * @param MobilePasswordResetRepository $repository
     * @param AuthApiRepository $authRepository
     * @param Timebox $timebox
     *
     * @return void
     */
    public function __construct(
        private readonly MobilePasswordResetRepository $repository,
        private readonly AuthApiRepository $authRepository,
        private readonly Timebox $timebox
    ) {
    }

    /**
     * Send a recovery code synchronously with a uniform minimum response time.
     *
     * @param string $email
     * @param string $ip
     *
     * @return array
     */
    public function request(string $email, string $ip): array
    {
        $email = $this->normalizeEmail($email);
        $this->enforce([
            $this->key('send-minute', $email) => [1, 60],
            $this->key('send-hour', $email) => [5, 3600],
            $this->key('send-ip', $ip) => [20, 3600],
        ]);
        $id = (string)Str::uuid();
        $emailKey = $this->key('email', $email);

        return $this->timebox->call(
            fn (): array => $this->deliver($email, $emailKey, $id),
            Reset::MIN_RESPONSE_MICROSECONDS
        );
    }

    /**
     * Verify or consume an OTP using a shared attempt budget.
     *
     * @param string $email
     * @param string $otp
     * @param string $ip
     * @param string|null $password
     *
     * @return array
     */
    public function verify(string $email, string $otp, string $ip, ?string $password = null): array
    {
        $email = $this->normalizeEmail($email);
        $this->enforce([
            $this->key('check-ip-minute', $ip) => [30, 60],
            $this->key('check-ip-hour', $ip) => [200, 3600],
        ]);

        try {
            $hash = null === $password ? null : Hash::make($password);
            $valid = $this->repository->verify($email, $this->key('email', $email), $otp, $hash);
        } catch (Throwable) {
            $this->unavailable();
        }

        return $valid
            ? ['success' => true, 'message' => null === $password ? 'Mã OTP hợp lệ' : 'Đặt lại mật khẩu thành công']
            : ['success' => false, 'message' => Reset::INVALID_MESSAGE, 'code' => 422];
    }

    /**
     * Issue and send the current code without holding database locks over SMTP.
     *
     * @param string $email
     * @param string $emailKey
     * @param string $id
     *
     * @return array
     */
    private function deliver(string $email, string $emailKey, string $id): array
    {
        $stage = 'request_reservation';

        try {
            $this->repository->begin($emailKey, $id);
            $stage = 'account_lookup';
            $user = $this->authRepository->findUserForPasswordReset($email);

            if (!$user) {
                $this->repository->discard($emailKey, $id);

                return ['success' => true, 'message' => Reset::ACCEPTED_MESSAGE];
            }

            $stage = 'otp_issue';
            $otp = (string)random_int(100000, 999999);

            if ($this->repository->issue($emailKey, $id, Hash::make($otp))) {
                $stage = 'mail_transport';
                $this->sendMail($email, $otp, $user->name);
            }
        } catch (Throwable $exception) {
            Log::error('Mobile password reset delivery failed.', [
                'request_id' => $id,
                'stage' => $stage,
                'exception_type' => get_class($exception),
                'error_code' => (int)$exception->getCode(),
            ]);

            try {
                $this->repository->discard($emailKey, $id);
            } catch (Throwable) {
                Log::warning('Mobile password reset invalidation failed.', ['request_id' => $id]);
            }
        } finally {
            try {
                $this->repository->cleanup();
            } catch (Throwable) {
                Log::warning('Mobile password reset state cleanup failed.');
            }
        }

        return ['success' => true, 'message' => Reset::ACCEPTED_MESSAGE];
    }

    /**
     * Use an isolated synchronous mailer with a bounded SMTP socket timeout.
     *
     * @param string $email
     * @param string $otp
     * @param string $name
     *
     * @return void
     */
    private function sendMail(string $email, string $otp, string $name): void
    {
        $driver = config('mail.driver') ?? config('mail.default');
        $settings = config('mail.driver') ? config('mail') : config('mail.mailers.' . $driver, []);
        $settings['name'] = 'mobile-password-reset';
        $settings['transport'] = $settings['transport'] ?? $driver;
        $settings['timeout'] = Reset::SMTP_TIMEOUT_SECONDS;
        $sent = Mail::build($settings)->to($email)->send(new OtpPasswordResetMail($otp, $name, 'Kotora'));

        if (null === $sent) {
            throw new RuntimeException('Mobile password reset mail was not accepted by the mailer.');
        }
    }

    /**
     * Enforce atomic database limits without exposing account existence.
     *
     * @param array $limits
     *
     * @return void
     */
    private function enforce(array $limits): void
    {
        try {
            $retry = $this->repository->reserve($limits);
        } catch (Throwable) {
            $this->unavailable();
        }

        if ($retry > 0) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Bạn đã thử quá nhiều lần. Vui lòng chờ rồi thử lại.',
            ], 429, ['Retry-After' => (string)$retry]));
        }
    }

    /**
     * Build a private shared key independent of domain.
     *
     * @param string $scope
     * @param string $value
     *
     * @return string
     */
    private function key(string $scope, string $value): string
    {
        return hash_hmac('sha256', $scope . ':' . $value, (string)config('app.key'));
    }

    /**
     * Normalize recovery email identity consistently.
     *
     * @param string $email
     *
     * @return string
     */
    private function normalizeEmail(string $email): string
    {
        return Str::lower(trim($email));
    }

    /**
     * Return a safe infrastructure failure without reporting request secrets.
     *
     * @return never
     */
    private function unavailable(): never
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Chưa thể xử lý yêu cầu lúc này. Vui lòng thử lại sau.',
        ], 503));
    }
}

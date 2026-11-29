<?php

namespace App\Repository\Api;

use App\Constants\MobilePasswordResetConstants as Reset;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MobilePasswordResetRepository
{
    private const DUMMY_BCRYPT_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    /**
     * Create the mobile recovery repository.
     *
     * @param AuthApiRepository $authRepository
     *
     * @return void
     */
    public function __construct(
        private readonly AuthApiRepository $authRepository
    ) {
    }

    /**
     * Reserve all rate limits atomically across domains and processes.
     *
     * @param array $limits
     *
     * @return int
     */
    public function reserve(array $limits): int
    {
        ksort($limits);

        return DB::transaction(function () use ($limits): int {
            $now = time();
            $rows = [];
            $retry = 0;

            foreach ($limits as $key => [$maximum, $seconds]) {
                DB::table(Reset::LIMITS)->upsert(
                    [['key' => $key, 'hits' => 0, 'expires_at' => $now + $seconds]],
                    ['key'],
                    ['key']
                );
                $row = DB::table(Reset::LIMITS)->where('key', $key)->lockForUpdate()->first(['hits', 'expires_at']);
                $hits = $row->expires_at <= $now ? 0 : (int)$row->hits;
                $expiry = $row->expires_at <= $now ? $now + $seconds : (int)$row->expires_at;
                $rows[$key] = ['hits' => $hits + 1, 'expires_at' => $expiry];

                if ($hits >= $maximum) {
                    $retry = max($retry, $expiry - $now);
                }
            }

            if (0 === $retry) {
                foreach ($rows as $key => $values) {
                    DB::table(Reset::LIMITS)->where('key', $key)->update($values);
                }
            }

            return $retry;
        }, 3);
    }

    /**
     * Invalidate the previous code and reserve the current recovery request.
     *
     * @param string $emailKey
     * @param string $requestId
     *
     * @return void
     */
    public function begin(string $emailKey, string $requestId): void
    {
        DB::table(Reset::CHALLENGES)->upsert([
            ['email_key' => $emailKey, 'request_id' => $requestId, 'token' => null, 'failures' => 0, 'created_at' => now()],
        ], ['email_key'], ['request_id', 'token', 'failures', 'created_at']);
    }

    /**
     * Attach a hash only to the latest unexpired request.
     *
     * @param string $emailKey
     * @param string $requestId
     * @param string $hash
     *
     * @return bool
     */
    public function issue(string $emailKey, string $requestId, string $hash): bool
    {
        return DB::table(Reset::CHALLENGES)->where('email_key', $emailKey)->where('request_id', $requestId)
            ->whereNull('token')->where('created_at', '>', now()->subSeconds(Reset::LIFETIME_SECONDS))
            ->update(['token' => $hash]) > 0;
    }

    /**
     * Forget an ineligible request without generating an OTP.
     *
     * @param string $emailKey
     * @param string $requestId
     *
     * @return void
     */
    public function discard(string $emailKey, string $requestId): void
    {
        DB::table(Reset::CHALLENGES)->where('email_key', $emailKey)->where('request_id', $requestId)->delete();
    }

    /**
     * Verify a code and optionally consume it with the password update.
     *
     * @param string $email
     * @param string $emailKey
     * @param string $otp
     * @param string|null $passwordHash
     *
     * @return bool
     */
    public function verify(string $email, string $emailKey, string $otp, ?string $passwordHash): bool
    {
        return DB::transaction(function () use ($email, $emailKey, $otp, $passwordHash): bool {
            $query = DB::table(Reset::CHALLENGES)->where('email_key', $emailKey);
            $record = (clone $query)->lockForUpdate()->first(['token', 'failures', 'created_at']);

            if (!$record || null === $record->token) {
                Hash::check($otp, self::DUMMY_BCRYPT_HASH);

                return false;
            }

            if (Carbon::parse($record->created_at)->addSeconds(Reset::LIFETIME_SECONDS)->isPast() || $record->failures >= Reset::MAX_FAILURES) {
                Hash::check($otp, self::DUMMY_BCRYPT_HASH);
                $query->delete();

                return false;
            }

            if (!Hash::check($otp, $record->token)) {
                $failures = $record->failures + 1;

                if ($failures >= Reset::MAX_FAILURES) {
                    $query->delete();
                } else {
                    $query->update(['failures' => $failures]);
                }

                return false;
            }

            if (null !== $passwordHash) {
                if (!$this->authRepository->findUserForPasswordReset($email)) {
                    $query->delete();

                    return false;
                }

                $this->authRepository->updateUserPassword($email, $passwordHash);
                $query->delete();
            }

            return true;
        }, 3);
    }

    /**
     * Remove expired security state in bounded batches.
     *
     * @return void
     */
    public function cleanup(): void
    {
        DB::table(Reset::LIMITS)->where('expires_at', '<', time())->limit(100)->delete();
        DB::table(Reset::CHALLENGES)->where('created_at', '<', now()->subSeconds(Reset::LIFETIME_SECONDS))->limit(100)->delete();
    }
}

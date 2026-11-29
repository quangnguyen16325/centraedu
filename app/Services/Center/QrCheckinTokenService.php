<?php

namespace App\Services\Center;

use Illuminate\Support\Facades\Cache;

class QrCheckinTokenService
{
    /**
     * Generate a short-lived HMAC-signed QR check-in token bound to a specific class.
     *
     * @param int $classId
     * @param int $ttlSeconds
     *
     * @return string
     */
    public static function generate(int $classId, int $ttlSeconds = 300): string
    {
        $expiresAt = time() + max(30, $ttlSeconds);
        $payload = 'v1.' . $classId . '.' . $expiresAt;
        $sig = hash_hmac('sha256', $payload, (string)config('app.key'));

        return $payload . '.' . $sig;
    }

    /**
     * Verify a QR check-in token against active class cache or HMAC signature and expiration.
     *
     * @param int $classId
     * @param string $token
     *
     * @return bool
     */
    public static function verify(int $classId, string $token): bool
    {
        $trimmed = trim($token);

        if ($classId <= 0 || '' === $trimmed) {
            return false;
        }

        $cached = Cache::get('qr_checkin_token:' . $classId);

        if (is_string($cached) && '' !== $cached && hash_equals($cached, $trimmed)) {
            return true;
        }

        $parts = explode('.', $trimmed);

        if (4 !== count($parts) || 'v1' !== $parts[0]) {
            return false;
        }

        if (!ctype_digit($parts[1]) || !ctype_digit($parts[2])) {
            return false;
        }

        $tokenClassId = (int)$parts[1];
        $expiresAt = (int)$parts[2];

        if ($tokenClassId !== $classId || $expiresAt < time()) {
            return false;
        }

        $appKey = (string)config('app.key');

        if ('' === $appKey) {
            return false;
        }

        $payload = $parts[0] . '.' . $parts[1] . '.' . $parts[2];
        $expectedSig = hash_hmac('sha256', $payload, $appKey);

        return hash_equals($expectedSig, $parts[3]);
    }
}

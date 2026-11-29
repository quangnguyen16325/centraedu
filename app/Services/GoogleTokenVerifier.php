<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleTokenVerifier
{
    /**
     * Verify Google ID token and return claims.
     *
     * @param string $idToken
     *
     * @throws Exception
     *
     * @return array
     */
    public function verify(string $idToken): array
    {
        $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken,
        ]);

        if ($response->failed()) {
            Log::error('[GoogleSSO] Token verification request failed: ' . $response->body());
            throw new Exception('Token xác thực Google không hợp lệ hoặc đã hết hạn.');
        }

        $payload = $response->json();

        if (empty($payload['sub']) || empty($payload['email'])) {
            throw new Exception('Token không chứa thông tin người dùng hợp lệ.');
        }

        $aud = $payload['aud'] ?? '';
        $allowedClientIds = [
            config('services.google.client_id'),
            env('GOOGLE_ANDROID_CLIENT_ID'),
            env('GOOGLE_IOS_CLIENT_ID'),
        ];

        $allowedClientIds = array_filter($allowedClientIds);

        if (!empty($allowedClientIds) && !in_array($aud, $allowedClientIds, true)) {
            Log::error("[GoogleSSO] Audience mismatch: {$aud}. Allowed: " . implode(', ', $allowedClientIds));
            throw new Exception('Token không thuộc ứng dụng này.');
        }

        $emailVerified = filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (!$emailVerified) {
            throw new Exception('Email tài khoản Google chưa được xác thực.');
        }

        return [
            'google_id' => $payload['sub'],
            'email' => $payload['email'],
            'name' => $payload['name'] ?? '',
            'avatar' => $payload['picture'] ?? null,
            'email_verified' => true,
        ];
    }
}

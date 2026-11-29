<?php

namespace App\Services;

use Exception;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AppleTokenVerifier
{
    private const ISSUER = 'https://appleid.apple.com';
    private const CACHE_KEY = 'apple_sso_jwks_v1';

    /**
     * Verify Apple identityToken JWT against Apple JWKS and return verified claims.
     *
     * @param string $identityToken
     * @param string|null $expectedUserIdentifier
     *
     * @throws Exception
     *
     * @return array
     */
    public function verify(string $identityToken, ?string $expectedUserIdentifier = null): array
    {
        $token = trim($identityToken);

        if ('' === $token) {
            throw new Exception('Token xác thực Apple không được để trống.');
        }

        $header = $this->decodeJwtHeader($token);

        if ('RS256' !== ($header['alg'] ?? null) || empty($header['kid'])) {
            throw new Exception('Token xác thực Apple không hợp lệ.');
        }

        $allowedClientIds = $this->getAllowedClientIds();

        if (empty($allowedClientIds)) {
            Log::error('[AppleSSO] Missing Apple client IDs configuration.');
            throw new Exception('Hệ thống chưa cấu hình xác thực Apple Sign In.');
        }

        $payload = $this->decodeWithJwks($token, (string)$header['kid']);

        $issuer = (string)($payload->iss ?? '');

        if (self::ISSUER !== $issuer) {
            Log::warning('[AppleSSO] Invalid token issuer.', ['iss' => $issuer]);
            throw new Exception('Token xác thực Apple không hợp lệ.');
        }

        $audience = (string)($payload->aud ?? '');

        if (!in_array($audience, $allowedClientIds, true)) {
            Log::warning('[AppleSSO] Audience mismatch.', ['aud' => $audience]);
            throw new Exception('Token Apple không thuộc ứng dụng này.');
        }

        $subject = trim((string)($payload->sub ?? ''));

        if ('' === $subject) {
            throw new Exception('Token Apple không chứa định danh người dùng.');
        }

        if (null !== $expectedUserIdentifier && '' !== trim($expectedUserIdentifier)) {
            if (!hash_equals(trim($expectedUserIdentifier), $subject)) {
                Log::warning('[AppleSSO] Subject mismatch with user_identifier.');
                throw new Exception('Thông tin người dùng Apple không khớp với token.');
            }
        }

        $email = isset($payload->email) ? trim((string)$payload->email) : '';
        $emailVerified = filter_var($payload->email_verified ?? false, FILTER_VALIDATE_BOOLEAN);

        if ('' !== $email && !$emailVerified) {
            throw new Exception('Email tài khoản Apple chưa được xác thực.');
        }

        return [
            'apple_id' => $subject,
            'email' => $email,
            'email_verified' => $emailVerified,
        ];
    }

    /**
     * Decode JWT header segment to inspect algorithm and key ID.
     *
     * @param string $token
     *
     * @throws Exception
     *
     * @return array
     */
    private function decodeJwtHeader(string $token): array
    {
        $parts = explode('.', $token);

        if (3 !== count($parts)) {
            throw new Exception('Định dạng token Apple không hợp lệ.');
        }

        $decoded = JWT::urlsafeB64Decode($parts[0]);
        $header = json_decode($decoded, true);

        if (!is_array($header)) {
            throw new Exception('Header token Apple không hợp lệ.');
        }

        return $header;
    }

    /**
     * Verify token signature and temporal claims using cached Apple JWKS.
     *
     * @param string $token
     * @param string $kid
     *
     * @throws Exception
     *
     * @return object
     */
    private function decodeWithJwks(string $token, string $kid): object
    {
        $jwks = $this->fetchJwks(false);

        if (!$this->jwksContainsKid($jwks, $kid)) {
            // Refresh once in case Apple rotated signing keys.
            $jwks = $this->fetchJwks(true);
        }

        if (!$this->jwksContainsKid($jwks, $kid)) {
            throw new Exception('Không tìm thấy khóa xác thực phù hợp từ Apple.');
        }

        try {
            $keys = JWK::parseKeySet($jwks, 'RS256');

            return JWT::decode($token, $keys);
        } catch (Throwable $e) {
            Log::warning('[AppleSSO] JWT decode failed.', ['error' => $e->getMessage()]);
            throw new Exception('Token xác thực Apple không hợp lệ hoặc đã hết hạn.');
        }
    }

    /**
     * Fetch Apple JWKS with cache support.
     *
     * @param bool $forceRefresh
     *
     * @throws Exception
     *
     * @return array
     */
    private function fetchJwks(bool $forceRefresh): array
    {
        $ttl = max(60, (int)config('services.apple.jwks_cache_ttl', 3600));

        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY);
        }

        return Cache::remember(self::CACHE_KEY, $ttl, function (): array {
            $jwksUrl = (string)config('services.apple.jwks_url', 'https://appleid.apple.com/auth/keys');
            $response = Http::timeout(10)->get($jwksUrl);

            if ($response->failed()) {
                Log::error('[AppleSSO] Failed to fetch Apple JWKS.', ['status' => $response->status()]);
                throw new Exception('Không thể tải khóa xác thực từ Apple.');
            }

            $data = $response->json();

            if (!is_array($data) || empty($data['keys']) || !is_array($data['keys'])) {
                throw new Exception('Dữ liệu khóa xác thực từ Apple không hợp lệ.');
            }

            return $data;
        });
    }

    /**
     * Check whether JWKS payload contains a key matching the given kid.
     *
     * @param array $jwks
     * @param string $kid
     *
     * @return bool
     */
    private function jwksContainsKid(array $jwks, string $kid): bool
    {
        foreach ($jwks['keys'] ?? [] as $key) {
            if (is_array($key) && isset($key['kid']) && hash_equals((string)$key['kid'], $kid)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve configured Apple audience client IDs.
     *
     * @return array
     */
    private function getAllowedClientIds(): array
    {
        $configured = config('services.apple.client_ids', []);

        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }

        if (!is_array($configured)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn ($id): string => trim((string)$id),
            $configured
        )));
    }
}

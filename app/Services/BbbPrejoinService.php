<?php

namespace App\Services;

use App\Constants\BbbConstants;
use App\Constants\CenterMeetingAccessConstants;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class BbbPrejoinService
{
    /**
     * Resolve guest settings from the class configuration for every session.
     *
     * @param object $session
     *
     * @return array
     */
    public function publicSettings(object $session): array
    {
        $config = json_decode((string)($session->cau_hinh_truc_tuyen ?? ''), true);
        $policy = $config[BbbConstants::CONFIG_GUEST_POLICY] ?? BbbConstants::GUEST_POLICY_ACCEPT;

        return [
            'enabled' => !empty($config[BbbConstants::CONFIG_PUBLIC_ENABLED]),
            'guest_policy' => in_array($policy, BbbConstants::GUEST_POLICIES, true) ? $policy : BbbConstants::GUEST_POLICY_ACCEPT,
            'guest_limit' => max(1, min(BbbConstants::MAX_GUEST_LIMIT, (int)($config[BbbConstants::CONFIG_GUEST_LIMIT] ?? BbbConstants::DEFAULT_GUEST_LIMIT))),
        ];
    }

    /**
     * Sign a stable session link without persisting separate session settings.
     *
     * @param object $session
     *
     * @throws HttpException
     *
     * @return string
     */
    public function publicToken(object $session): string
    {
        $key = (string)config('app.key', '');

        if ('' === $key) {
            throw new HttpException(Response::HTTP_SERVICE_UNAVAILABLE, 'BigBlueButton chưa được cấu hình.');
        }

        return hash_hmac('sha256', BbbConstants::PUBLIC_LINK_CONTEXT . (int)$session->id . ':' . (int)$session->center_lhp_id, $key);
    }

    /**
     * Issue a short-lived opaque prejoin URL for a participant.
     *
     * @param object $session
     * @param array $participant
     *
     * @throws HttpException
     *
     * @return string
     */
    public function issue(object $session, array $participant): string
    {
        $role = trim((string)($participant['role'] ?? ''));
        $participantId = Str::limit(trim((string)($participant['id'] ?? '')), 191, '');
        $participantName = Str::limit(trim((string)($participant['name'] ?? '')), 191, '');

        if (!in_array($role, [...CenterMeetingAccessConstants::ROLES, BbbConstants::PUBLIC_GUEST_ROLE], true)
            || '' === $participantId
            || '' === $participantName) {
            throw new HttpException(
                Response::HTTP_FORBIDDEN,
                'Không thể xác định người tham gia lớp học.'
            );
        }

        $token = bin2hex(random_bytes(BbbConstants::PREJOIN_TOKEN_BYTES));
        $tokenHash = $this->hashToken($token);
        $expiresAt = now()->addMinutes(BbbConstants::PREJOIN_TTL_MINUTES);

        Cache::put($this->tokenCacheKey($tokenHash), [
            'token_hash' => $tokenHash,
            'session_id' => (int)$session->id,
            'class_id' => (int)$session->center_lhp_id,
            'participant_role' => $role,
            'public_token_hash' => BbbConstants::PUBLIC_GUEST_ROLE === $role
                ? hash('sha256', (string)($session->bbb_public_token ?? ''))
                : null,
            'participant_id' => $participantId,
            'participant_name' => $participantName,
            'participant_email' => $this->nullableString($participant['email'] ?? null),
            'return_url' => $this->buildReturnUrl($role),
            'status' => BbbConstants::PREJOIN_STATUS_ISSUED,
            'bbb_create_time' => null,
            'join_started_at' => null,
            'expires_at' => $expiresAt->getTimestamp(),
        ], $expiresAt->copy()->addHours(BbbConstants::PREJOIN_RETENTION_HOURS));

        return $this->prejoinBaseUrl() . '/prejoin/' . $token;
    }

    /**
     * Build the participant portal URL used after leaving BBB.
     *
     * @param string $role
     *
     * @throws HttpException
     *
     * @return string
     */
    public function buildReturnUrl(string $role): string
    {
        $path = match ($role) {
            BbbConstants::PUBLIC_GUEST_ROLE => '/',
            CenterMeetingAccessConstants::ROLE_ADMIN => '/admincp/center/online/lich',
            CenterMeetingAccessConstants::ROLE_TEACHER => '/gv/center',
            CenterMeetingAccessConstants::ROLE_STUDENT => config('app.is_center')
                ? '/hoc-vien/hoc-tap'
                : '/sv/center/hoc-tap',
            default => null,
        };

        if (null === $path) {
            throw new HttpException(
                Response::HTTP_FORBIDDEN,
                'Không thể xác định cổng trở về sau buổi học.'
            );
        }

        return rtrim(request()->getSchemeAndHttpHost(), '/') . $path;
    }

    /**
     * Resolve and validate a prejoin token.
     *
     * @param string $token
     *
     * @throws HttpException
     *
     * @return object
     */
    public function resolve(string $token): object
    {
        if (!preg_match('/\A[a-f0-9]{48}\z/', $token)) {
            throw new HttpException(
                Response::HTTP_NOT_FOUND,
                'Liên kết kiểm tra thiết bị không hợp lệ.'
            );
        }

        $record = Cache::get($this->tokenCacheKey($this->hashToken($token)));

        if (!is_array($record)) {
            throw new HttpException(
                Response::HTTP_NOT_FOUND,
                'Liên kết kiểm tra thiết bị không tồn tại.'
            );
        }

        if ((int)$record['expires_at'] <= now()->getTimestamp()) {
            throw new HttpException(
                Response::HTTP_GONE,
                'Liên kết kiểm tra thiết bị đã hết hạn. Vui lòng quay lại LMS và bấm Vào lớp lần nữa.'
            );
        }

        return (object)$record;
    }

    /**
     * Atomically claim a token before an external BBB create request.
     *
     * @param object $record
     *
     * @return bool
     */
    public function claimJoin(object $record): bool
    {
        $claimKey = $this->claimCacheKey((string)$record->token_hash);
        $claimed = Cache::add(
            $claimKey,
            true,
            now()->addSeconds(BbbConstants::PREJOIN_CLAIM_TIMEOUT_SECONDS)
        );

        if (!$claimed) {
            return false;
        }

        $record->status = BbbConstants::PREJOIN_STATUS_JOINING;
        $record->join_started_at = now()->getTimestamp();
        $this->storeRecord($record);

        return true;
    }

    /**
     * Complete a token join claim with the non-secret BBB create time.
     *
     * @param object $record
     * @param string $createTime
     *
     * @return void
     */
    public function completeJoin(object $record, string $createTime): void
    {
        $record->status = BbbConstants::PREJOIN_STATUS_JOINED;
        $record->bbb_create_time = $createTime;
        $this->storeRecord($record);
        Cache::forget($this->claimCacheKey((string)$record->token_hash));
    }

    /**
     * Release a failed token join claim.
     *
     * @param object $record
     *
     * @return void
     */
    public function releaseJoin(object $record): void
    {
        $record->status = BbbConstants::PREJOIN_STATUS_ISSUED;
        $record->join_started_at = null;
        $this->storeRecord($record);
        Cache::forget($this->claimCacheKey((string)$record->token_hash));
    }

    /**
     * Check whether a record already completed its join claim.
     *
     * @param object $record
     *
     * @return bool
     */
    public function isJoined(object $record): bool
    {
        return BbbConstants::PREJOIN_STATUS_JOINED === $record->status
            && '' !== trim((string)$record->bbb_create_time);
    }

    /**
     * Check whether a record currently has an active join claim.
     *
     * @param object $record
     *
     * @return bool
     */
    public function isJoining(object $record): bool
    {
        return BbbConstants::PREJOIN_STATUS_JOINING === $record->status
            && !empty($record->join_started_at)
            && (int)$record->join_started_at > now()
                ->subSeconds(BbbConstants::PREJOIN_CLAIM_TIMEOUT_SECONDS)
                ->getTimestamp();
    }

    /**
     * Validate that a generated join URL belongs to the configured BBB API.
     *
     * @param string $joinUrl
     *
     * @return bool
     */
    public function isAllowedJoinUrl(string $joinUrl): bool
    {
        $endpoint = parse_url((string)config('bbb.url', ''));
        $target = parse_url($joinUrl);

        if (!is_array($endpoint) || !is_array($target)) {
            return false;
        }

        $endpointPort = $endpoint['port'] ?? null;
        $targetPort = $target['port'] ?? null;
        $endpointPath = rtrim((string)($endpoint['path'] ?? ''), '/');
        $targetPath = (string)($target['path'] ?? '');

        return 'https' === strtolower((string)($target['scheme'] ?? ''))
            && strtolower((string)($endpoint['scheme'] ?? '')) === strtolower((string)$target['scheme'])
            && strtolower((string)($endpoint['host'] ?? '')) === strtolower((string)($target['host'] ?? ''))
            && $endpointPort === $targetPort
            && $endpointPath . '/' . BbbConstants::API_JOIN === $targetPath;
    }

    /**
     * Resolve and validate the configured public prejoin base URL.
     *
     * @throws HttpException
     *
     * @return string
     */
    private function prejoinBaseUrl(): string
    {
        if ('local' === config('app.env')) {
            return request()->getSchemeAndHttpHost();
        }

        $baseUrl = trim((string)config('bbb.prejoin_base_url', ''));
        $parts = parse_url('' !== $baseUrl ? $baseUrl : trim((string)config('bbb.url', '')));

        if (!is_array($parts)
            || 'https' !== strtolower((string)($parts['scheme'] ?? ''))
            || '' === trim((string)($parts['host'] ?? ''))
            || isset($parts['query'])
            || isset($parts['fragment'])) {
            throw new HttpException(
                Response::HTTP_SERVICE_UNAVAILABLE,
                'Trang kiểm tra thiết bị BBB chưa được cấu hình.'
            );
        }

        $port = isset($parts['port']) ? ':' . (int)$parts['port'] : '';

        return 'https://' . strtolower((string)$parts['host']) . $port;
    }

    /**
     * Store an updated token record until after its expiry window.
     *
     * @param object $record
     *
     * @return void
     */
    private function storeRecord(object $record): void
    {
        Cache::put(
            $this->tokenCacheKey((string)$record->token_hash),
            (array)$record,
            now()->addHours(BbbConstants::PREJOIN_RETENTION_HOURS)
        );
    }

    /**
     * Build the cache key for a token record.
     *
     * @param string $tokenHash
     *
     * @return string
     */
    private function tokenCacheKey(string $tokenHash): string
    {
        return BbbConstants::PREJOIN_TOKEN_CACHE_PREFIX . $tokenHash;
    }

    /**
     * Build the cache key for an active join claim.
     *
     * @param string $tokenHash
     *
     * @return string
     */
    private function claimCacheKey(string $tokenHash): string
    {
        return BbbConstants::PREJOIN_CLAIM_CACHE_PREFIX . $tokenHash;
    }

    /**
     * Hash an opaque token for storage and lookup.
     *
     * @param string $token
     *
     * @return string
     */
    private function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Normalize an optional string value.
     *
     * @param mixed $value
     *
     * @return string|null
     */
    private function nullableString(mixed $value): ?string
    {
        $normalized = trim((string)$value);

        return '' === $normalized ? null : Str::limit($normalized, 191, '');
    }
}

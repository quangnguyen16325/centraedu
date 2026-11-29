<?php

namespace App\Services;

use App\Constants\JitsiClassroomConstants;
use Illuminate\Support\Facades\Log;

class JitsiService
{
    private string $domain;
    private string $xmppDomain;
    private string $appId;
    private string $secret;
    private string $issuer;
    private string $audience;
    private int $ttl;

    public function __construct()
    {
        $this->domain = config('jitsi.domain', '');
        $this->xmppDomain = config('jitsi.xmpp_domain', 'meet.jitsi');
        $this->appId = config('jitsi.jwt_app_id', 'vku_classroom');
        $this->secret = config('jitsi.jwt_secret', '');
        $this->issuer = config('jitsi.jwt_issuer', 'vku_backend');
        $this->audience = config('jitsi.jwt_audience', 'jitsi');
        $this->ttl = config('jitsi.jwt_ttl', 7200);
    }

    /**
     * Check if Jitsi is configured.
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        return !empty($this->domain) && !empty($this->secret);
    }

    /**
     * Generate a JWT token for Jitsi Prosody authentication.
     *
     * @param string $roomName
     * @param string $identity
     * @param string $displayName
     * @param bool $isModerator
     * @param string $avatarUrl
     * @param array $permissions
     *
     * @return string
     */
    public function generateJwt(
        string $roomName,
        string $identity,
        string $displayName = '',
        bool $isModerator = false,
        string $avatarUrl = '',
        array $permissions = []
    ): string {
        $now = time();

        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256',
            'kid' => $this->appId,
        ];

        $payload = [
            'iss' => $this->issuer,
            'aud' => $this->audience,
            'sub' => $this->xmppDomain,
            'room' => $roomName,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $this->ttl,
            'context' => [
                'user' => [
                    'id' => $identity,
                    'name' => $displayName ?: $identity,
                    'email' => $identity,
                    'avatar' => $avatarUrl,
                    'moderator' => $isModerator,
                ],
                'features' => [
                    'livestreaming' => $permissions['can_livestream'] ?? $isModerator,
                    'recording' => false,
                    'screen-sharing' => $permissions['can_share_screen'] ?? true,
                ],
            ],
            'moderator' => $isModerator,
        ];

        return $this->encodeJwt($header, $payload);
    }

    /**
     * Build the full Jitsi room URL with JWT token.
     *
     * @param string $roomName
     * @param string $jwt
     *
     * @return string
     */
    public function buildRoomUrl(string $roomName, string $jwt, string $roomSubject = ''): string
    {
        $baseUrl = 'https://' . rtrim($this->domain, '/');

        // Toolbar buttons - include full teaching feature set
        $toolbarButtons = [
            'microphone', 'camera', 'desktop', 'chat', 'raisehand',
            'reactions', 'participants-pane', 'tileview', 'hangup',
            'whiteboard', 'breakout-rooms', 'poll', 'filmstrip',
            'select-background', 'livestreaming', 'settings', 'mute-everyone',
        ];

        $configParams = [
            'config.prejoinConfig.enabled' => 'false',
            'config.startWithAudioMuted' => 'true',
            'config.startWithVideoMuted' => 'true',
            'config.disableModeratorIndicator' => 'false',
            'config.lobbyEnabled' => 'true',
            // Enable teaching features
            'config.whiteboard.enabled' => 'true',
            'config.disablePolls' => 'false',
            'config.hideAddRoomButton' => 'false',
            'config.liveStreaming.enabled' => 'true',
            // Hide Jitsi branding
            'interfaceConfig.SHOW_JITSI_WATERMARK' => 'false',
            'interfaceConfig.SHOW_BRAND_WATERMARK' => 'false',
            'interfaceConfig.SHOW_POWERED_BY' => 'false',
            'interfaceConfig.PROVIDER_NAME' => 'VKU%20Center',
            // Toolbar with teaching buttons
            'config.toolbarButtons' => json_encode($toolbarButtons),
        ];

        if ($roomSubject) {
            $configParams['config.subject'] = $roomSubject;
        }

        $url = $baseUrl . '/' . urlencode($roomName) . '?jwt=' . $jwt;
        $url .= '#' . http_build_query($configParams, '', '&');

        return $url;
    }

    /**
     * Build a secure, deterministic room slug using HMAC.
     *
     * @param int $classId
     * @param int|null $sessionId
     *
     * @return string
     */
    public function buildRoomName(int $classId, ?int $sessionId = null): string
    {
        $raw = $classId . '-' . ($sessionId ?? 0);
        $hash = hash_hmac('sha256', $raw, $this->secret ?: 'fallback');

        return 'room-' . substr($hash, 0, 16);
    }

    /**
     * Generate a complete join URL for a user.
     *
     * @param int $classId
     * @param int|null $sessionId
     * @param string $identity
     * @param string $displayName
     * @param bool $isModerator
     * @param string $classTitle
     * @param array $permissions
     *
     * @return array
     */
    public function getJoinInfo(
        int $classId,
        ?int $sessionId,
        string $identity,
        string $displayName = '',
        bool $isModerator = false,
        string $classTitle = '',
        array $permissions = []
    ): array {
        if (!$this->isConfigured()) {
            Log::warning('Jitsi: Not configured, domain or secret is empty');

            return [
                'url' => null,
                'jwt' => null,
                'room_name' => null,
                'error' => 'Jitsi chưa được cấu hình',
            ];
        }

        $roomName = $this->buildRoomName($classId, $sessionId);
        $jwt = $this->generateJwt($roomName, $identity, $displayName, $isModerator, '', $permissions);
        $url = $this->buildRoomUrl($roomName, $jwt, $classTitle);

        return [
            'url' => $url,
            'jwt' => $jwt,
            'room_name' => $roomName,
            'domain' => $this->domain,
            'permissions' => $permissions,
            'error' => null,
        ];
    }

    /**
     * Get the Jitsi domain for client-side SDK usage.
     *
     * @return string
     */
    public function getDomain(): string
    {
        return $this->domain;
    }

    /**
     * Resolve permissions from DB JSON value with defaults.
     *
     * @param string|null $dbJson
     * @param bool $isTeacher
     *
     * @return array
     */
    public static function resolvePermissions(?string $dbJson, bool $isTeacher): array
    {
        $defaults = $isTeacher
            ? JitsiClassroomConstants::TEACHER_PERMISSION_DEFAULTS
            : JitsiClassroomConstants::STUDENT_PERMISSION_DEFAULTS;
        $stored = $dbJson ? (json_decode($dbJson, true) ?? []) : [];

        return array_merge($defaults, $stored);
    }

    /**
     * Encode JWT using native PHP (no external dependency).
     *
     * @param array $header
     * @param array $payload
     *
     * @return string
     */
    private function encodeJwt(array $header, array $payload): string
    {
        $segments = [];
        $segments[] = $this->base64UrlEncode(json_encode($header));
        $segments[] = $this->base64UrlEncode(json_encode($payload));

        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, $this->secret, true);
        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    /**
     * Base64 URL-safe encoding (RFC 7515).
     *
     * @param string $data
     *
     * @return string
     */
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

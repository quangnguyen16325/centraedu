<?php

namespace App\Services\Center;

use Agence104\LiveKit\WebhookReceiver;
use App\Repository\Center\WebRtcSessionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class WebRtcWebhookService
{
    public function __construct(
        private readonly WebRtcSessionRepository $repository
    ) {
    }

    /**
     * Verify and decode a LiveKit webhook payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function verifyAndDecode(Request $request): array
    {
        $body = $request->getContent();
        $authHeader = (string)$request->header('Authorization', '');

        try {
            $receiver = new WebhookReceiver(
                config('livekit.api_key', ''),
                config('livekit.api_secret', '')
            );
            $event = $receiver->receive($body, $authHeader);

            return json_decode($event->serializeToJsonString(), true) ?? [];
        } catch (Throwable $e) {
            Log::info('[WebRTC] WebhookReceiver unavailable, fallback to JWT verify: ' . $e->getMessage());
        }

        $this->verifyJwtWebhook($body, $authHeader);

        $payload = json_decode($body, true);

        if (!is_array($payload)) {
            throw new RuntimeException('Invalid webhook payload');
        }

        return $payload;
    }

    /**
     * Process room_finished webhook idempotently.
     *
     * @param array $payload
     *
     * @return object|null
     */
    public function processRoomFinished(array $payload): ?object
    {
        $eventId = (string)($payload['id'] ?? $payload['event_id'] ?? '');

        if ('' === $eventId) {
            $eventId = hash('sha256', json_encode($payload));
        }

        if ($this->repository->isWebhookProcessed($eventId)) {
            return null;
        }

        $room = $payload['room'] ?? [];
        $roomName = (string)($room['name'] ?? '');

        if ('' === $roomName) {
            return null;
        }

        $session = $this->repository->findSessionByRoomName($roomName);
        $sessionId = $session ? (int)$session->id : null;
        $endedSession = null;

        if ($sessionId && $this->repository->markSessionEndedAtomically($sessionId, $roomName)) {
            $endedSession = $this->repository->findSessionContext($sessionId);
        }

        $this->repository->markWebhookProcessed($eventId, 'room_finished', $roomName, $sessionId);

        return $endedSession;
    }

    /**
     * Verify LiveKit webhook JWT signature.
     *
     * @param string $body
     * @param string $authHeader
     *
     * @return void
     */
    private function verifyJwtWebhook(string $body, string $authHeader): void
    {
        $secret = config('livekit.webhook_secret') ?: config('livekit.api_secret', '');

        if ('' === $secret) {
            throw new RuntimeException('LiveKit webhook secret is not configured');
        }

        if ('' === $authHeader) {
            throw new RuntimeException('Missing LiveKit webhook authorization');
        }

        $token = str_starts_with($authHeader, 'Bearer ')
            ? substr($authHeader, 7)
            : $authHeader;
        $parts = explode('.', $token);

        if (3 !== count($parts)) {
            throw new RuntimeException('Invalid LiveKit webhook token');
        }

        [$headerB64, $payloadB64, $signatureB64] = $parts;
        $expected = $this->base64UrlEncode(hash_hmac(
            'sha256',
            $headerB64 . '.' . $payloadB64,
            $secret,
            true
        ));

        if (!hash_equals($expected, $this->base64UrlEncode(base64_decode(strtr($signatureB64, '-_', '+/'))))) {
            throw new RuntimeException('Invalid LiveKit webhook signature');
        }

        $claims = json_decode(base64_decode(strtr($payloadB64, '-_', '+/')), true);

        if (!is_array($claims)) {
            throw new RuntimeException('Invalid LiveKit webhook claims');
        }

        $bodyHash = hash('sha256', $body);
        $bodyHashBase64 = base64_encode(hash('sha256', $body, true));

        if (!empty($claims['sha256'])
            && !hash_equals($claims['sha256'], $bodyHash)
            && !hash_equals($claims['sha256'], $bodyHashBase64)) {
            throw new RuntimeException('LiveKit webhook body hash mismatch');
        }

        if (!empty($claims['exp']) && time() > (int)$claims['exp']) {
            throw new RuntimeException('LiveKit webhook token expired');
        }
    }

    /**
     * Encode bytes using base64url.
     *
     * @param string $value
     *
     * @return string
     */
    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}

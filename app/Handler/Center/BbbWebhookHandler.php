<?php

namespace App\Handler\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterClassSessionConstants;
use App\Repository\Center\BbbWebhookRepository;
use App\Repository\Center\CenterOnlineSessionLifecycleRepository;
use App\Services\Center\OnlineAttendanceService;
use App\Validators\Request\Api\BbbWebhookValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;
use UnexpectedValueException;
use App\Services\Center\BbbRecordingService;
use Illuminate\Support\Facades\Log;

class BbbWebhookHandler
{
    public function __construct(
        private readonly BbbWebhookValidator $validator,
        private readonly BbbWebhookRepository $repository,
        private readonly CenterOnlineSessionLifecycleRepository $lifecycleRepository,
        private readonly OnlineAttendanceService $attendanceService,
        private readonly BbbRecordingService $recordingService
    ) {
    }

    /**
     * Authenticate and process a BBB webhook request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function handle(Request $request): array
    {
        $secret = (string)config('bbb.webhook_secret', '');

        if ('' === $secret) {
            return $this->error(503, 'BigBlueButton webhook is not configured.');
        }

        $token = (string)($request->bearerToken() ?? '');

        if ('' === $token || !hash_equals($secret, $token)) {
            return $this->error(403, 'Invalid webhook authorization.');
        }

        $payload = $this->validator->validate($request);

        if (!$this->hasValidDomain($payload['domain'])) {
            return $this->error(403, 'Invalid BigBlueButton webhook domain.');
        }

        $result = [
            'processed' => 0,
            'duplicates' => 0,
            'ignored' => 0,
        ];

        foreach ($payload['events'] as $event) {
            try {
                $outcome = $this->processEvent($payload['domain'], $payload['timestamp'], $event);
                $result[$outcome]++;
            } catch (Throwable) {
                return $this->error(500, 'BigBlueButton webhook could not be processed.');
            }
        }

        return [
            'status' => 200,
            'body' => ['status' => 'success'] + $result,
        ];
    }

    /**
     * Process one idempotent BBB event.
     *
     * @param string $domain
     * @param mixed $requestTimestamp
     * @param array $event
     *
     * @return string
     */
    private function processEvent(string $domain, mixed $requestTimestamp, array $event): string
    {
        $data = $event['data'];
        $attributes = $data['attributes'];
        $eventType = $data['id'];
        $externalMeetingId = trim((string)$attributes['meeting']['external-meeting-id']);
        $occurredAt = $this->eventTime($data['event']['ts'] ?? $requestTimestamp);
        $session = $this->repository->findSession($externalMeetingId);

        if (!$session) {
            return 'ignored';
        }

        $eventKey = hash('sha256', implode('|', [
            strtolower($domain),
            (string)$requestTimestamp,
            json_encode($event, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]));
        $receipt = [
            'event_key' => $eventKey,
            'event_type' => $eventType,
            'domain' => strtolower($domain),
            'external_meeting_id' => $externalMeetingId,
            'online_session_id' => $session->id,
            'occurred_at' => $occurredAt,
        ];
        $claimed = $this->repository->claimEvent(
            $receipt,
            now()->subMinutes(BbbConstants::WEBHOOK_CLAIM_TIMEOUT_MINUTES)
        );

        if (!$claimed) {
            return 'duplicates';
        }

        try {
            $processed = $this->applyEvent($session, $eventType, $attributes, $occurredAt);
            $this->repository->markProcessed($eventKey);

            return $processed ? 'processed' : 'ignored';
        } catch (Throwable $exception) {
            $this->repository->markFailed($eventKey, $exception);

            throw $exception;
        }
    }

    /**
     * Apply one validated BBB event to its LMS session.
     *
     * @param object $session
     * @param string $eventType
     * @param array $attributes
     * @param Carbon $occurredAt
     *
     * @return bool
     */
    private function applyEvent(object $session, string $eventType, array $attributes, Carbon $occurredAt): bool
    {
        if (BbbConstants::WEBHOOK_EVENT_MEETING_CREATED === $eventType) {
            return false;
        }

        if (BbbConstants::WEBHOOK_EVENT_MEETING_ENDED === $eventType) {
            $completed = $this->completeStartedSession($session, $occurredAt);

            try {
                $this->recordingService->markMeetingEnded($session, $occurredAt);
            } catch (Throwable $exception) {
                Log::warning('BBB pending recording could not be created.', [
                    'session_id' => (int)$session->id,
                    'error' => $exception->getMessage(),
                ]);
            }

            return $completed;
        }

        if (preg_match(BbbConstants::WEBHOOK_RAP_EVENT_PATTERN, $eventType)) {
            return $this->applyRecordingEvent($session, $eventType, $attributes, $occurredAt);
        }

        $user = $attributes['user'] ?? null;

        if (!is_array($user)) {
            throw new UnexpectedValueException('BBB participant data is missing.');
        }

        $participant = $this->participant($user, $occurredAt);

        if (str_starts_with((string)$participant['participant_id'], BbbConstants::PUBLIC_GUEST_ID_PREFIX)) {
            return true;
        }

        if (BbbConstants::WEBHOOK_EVENT_USER_JOINED === $eventType) {
            if ($this->isClosed($session)) {
                return false;
            }

            $this->attendanceService->recordJoin($session, $participant);

            return true;
        }

        $this->attendanceService->recordLeave($session, $participant);

        return true;
    }

    /**
     * Apply a BBB recording (rap-*) event.
     *
     * @param object $session
     * @param string $eventType
     * @param array $attributes
     * @param Carbon $occurredAt
     *
     * @return bool
     */
    private function applyRecordingEvent(object $session, string $eventType, array $attributes, Carbon $occurredAt): bool
    {
        Log::info('BBB recording webhook received.', [
            'event' => $eventType,
            'session_id' => (int)$session->id,
            'record_id' => $attributes['record-id'] ?? null,
            'workflow' => $attributes['workflow'] ?? null,
        ]);

        if (BbbConstants::WEBHOOK_EVENT_RAP_PUBLISH_ENDED !== $eventType) {
            return false;
        }

        return $this->recordingService->markPublished($session, $attributes, $occurredAt);
    }

    /**
     * Complete a session that was confirmed as started.
     *
     * @param object $session
     * @param Carbon $occurredAt
     *
     * @return bool
     */
    private function completeStartedSession(object $session, Carbon $occurredAt): bool
    {
        if (empty($session->actual_start_at) || $this->isClosed($session)) {
            return false;
        }

        $ended = $this->lifecycleRepository->markStartedSessionEndedAtomically(
            (int)$session->id,
            $occurredAt
        );

        if (!$ended) {
            return false;
        }

        $updatedSession = $this->lifecycleRepository->findSession((int)$session->id);

        if ($updatedSession) {
            $this->attendanceService->finalizeSession($updatedSession);
        }

        return true;
    }

    /**
     * Normalize BBB participant fields for online attendance.
     *
     * @param array $user
     * @param Carbon $occurredAt
     *
     * @return array
     */
    private function participant(array $user, Carbon $occurredAt): array
    {
        $externalId = trim((string)($user['external-user-id'] ?? ''));
        $internalId = trim((string)($user['internal-user-id'] ?? ''));

        if ('' === $externalId && '' === $internalId) {
            throw new UnexpectedValueException('BBB participant identity is missing.');
        }

        return [
            'participant_id' => '' !== $externalId ? $externalId : $internalId,
            'user_id' => '' !== $externalId ? $externalId : $internalId,
            'user_name' => $user['name'] ?? null,
            'date_time' => $occurredAt->toIso8601String(),
        ];
    }

    /**
     * Resolve a BBB event timestamp in seconds or milliseconds.
     *
     * @param mixed $value
     *
     * @return Carbon
     */
    private function eventTime(mixed $value): Carbon
    {
        if (is_numeric($value)) {
            $timestamp = (float)$value;

            if ($timestamp > 9999999999) {
                $timestamp /= 1000;
            }

            return Carbon::createFromTimestampUTC((int)floor($timestamp))
                ->setTimezone((string)config('app.timezone'));
        }

        try {
            return Carbon::parse((string)$value);
        } catch (Throwable $exception) {
            throw new RuntimeException('Invalid BBB webhook timestamp.', 0, $exception);
        }
    }

    /**
     * Check the webhook domain against the configured BBB hosts.
     *
     * @param string $domain
     *
     * @return bool
     */
    private function hasValidDomain(string $domain): bool
    {
        $expected = trim((string)config('bbb.webhook_domain', ''));

        if ('' === $expected) {
            $expected = (string)parse_url((string)config('bbb.url', ''), PHP_URL_HOST);
        }

        $allowed = array_filter([strtolower($expected), ...(array)config('bbb.server_hosts', [])]);

        return in_array(strtolower(trim($domain)), $allowed, true);
    }

    /**
     * Check whether a session can no longer receive join events.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isClosed(object $session): bool
    {
        return in_array(
            $session->trang_thai ?? null,
            CenterClassSessionConstants::CLOSED_SESSION_STATUSES,
            true
        );
    }

    /**
     * Build an error response.
     *
     * @param int $status
     * @param string $message
     *
     * @return array
     */
    private function error(int $status, string $message): array
    {
        return [
            'status' => $status,
            'body' => ['error' => $message],
        ];
    }
}

<?php

namespace App\Handler\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\ZoomMeetingConstants;
use App\Constants\ZoomRecordingModeConstants;
use App\Jobs\PollZoomYouTubeVodJob;
use App\Jobs\StartZoomYouTubeLivestreamJob;
use App\Repository\Center\ZoomWebhookRepository;
use App\Services\Center\OnlineAttendanceService;
use App\Services\Center\ZoomYouTubeLivestreamService;
use App\Services\ZoomService;
use App\Validators\Request\Api\ZoomWebhookValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ZoomWebhookHandler
{
    public function __construct(
        private readonly ZoomWebhookValidator $validator,
        private readonly ZoomService $zoomService,
        private readonly ZoomWebhookRepository $repository,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly ZoomYouTubeLivestreamService $livestreamService
    ) {
    }

    /**
     * Handle an incoming Zoom webhook payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function handle(Request $request): array
    {
        $secret = $this->zoomService->verifyWebhookSignature(
            (string)$request->header(ZoomMeetingConstants::WEBHOOK_TIMESTAMP_HEADER),
            $request->getContent(),
            (string)$request->header(ZoomMeetingConstants::WEBHOOK_SIGNATURE_HEADER)
        );

        if (!$secret) {
            Log::warning('Zoom webhook signature verification failed.');

            return [
                'status' => 401,
                'body' => ['error' => 'Invalid signature'],
            ];
        }

        $payload = $this->validator->validate($request);
        $event = $payload['event'];

        if (ZoomMeetingConstants::WEBHOOK_EVENT_URL_VALIDATION === $event) {
            return [
                'status' => 200,
                'body' => $this->zoomService->buildWebhookValidationResponse(
                    $payload['payload']['plainToken'],
                    $secret
                ),
            ];
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_RECORDING_COMPLETED === $event) {
            return [
                'status' => 200,
                'body' => $this->zoomService->synchronizeCloudRecording($payload),
            ];
        }

        $session = $this->findEventSession($payload);

        if (!$session) {
            return [
                'status' => 200,
                'body' => ['status' => 'ignored'],
            ];
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_MEETING_STARTED === $event) {
            $this->repository->markStarted(
                (int)$session->id,
                $this->payloadTime($payload, 'start_time')
            );

            if ($this->canStartYouTube($session)) {
                StartZoomYouTubeLivestreamJob::dispatch((int)$session->id)->afterCommit();
            }
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_PARTICIPANT_JOINED === $event) {
            $this->onlineAttendanceService->recordJoin(
                $session,
                $payload['payload']['object']['participant'] ?? []
            );
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_PARTICIPANT_LEFT === $event) {
            $this->onlineAttendanceService->recordLeave(
                $session,
                $payload['payload']['object']['participant'] ?? []
            );
        }

        if (ZoomMeetingConstants::WEBHOOK_EVENT_MEETING_ENDED === $event) {
            $startedAt = $session->actual_start_at ?? $this->payloadTime($payload, 'start_time');
            $endedAt = $this->payloadTime($payload, 'end_time') ?? now();
            $session->actual_start_at = $startedAt;
            $session->actual_end_at = $endedAt;
            $this->onlineAttendanceService->finalizeSession($session);
            $livestreamId = $this->sessionUsesYouTube($session)
                ? $this->livestreamService->markProcessingForSession((int)$session->id)
                : null;

            if ($livestreamId) {
                PollZoomYouTubeVodJob::dispatch($livestreamId)->afterCommit();
            }
        }

        return [
            'status' => 200,
            'body' => ['status' => 'success'],
        ];
    }

    /**
     * Check whether a session can start automatic YouTube livestreaming.
     *
     * @param object $session
     *
     * @return bool
     */
    private function canStartYouTube(object $session): bool
    {
        return config('services.youtube.auto_livestream_enabled', false)
            && $this->sessionUsesYouTube($session);
    }

    /**
     * Check whether a session is assigned to YouTube storage.
     *
     * @param object $session
     *
     * @return bool
     */
    private function sessionUsesYouTube(object $session): bool
    {
        return ZoomRecordingModeConstants::usesYouTube($session->recording_mode ?? null);
    }

    /**
     * Find a session while allowing ended events to finalize recordings after scheduled closure.
     *
     * @param array $payload
     *
     * @return object|null
     */
    private function findEventSession(array $payload): ?object
    {
        $object = $payload['payload']['object'];
        $meetingId = (string)$object['id'];
        $uuid = !empty($object['uuid']) ? (string)$object['uuid'] : null;
        $accountId = !empty($payload['payload']['account_id']) ? (string)$payload['payload']['account_id'] : null;

        $session = ZoomMeetingConstants::WEBHOOK_EVENT_MEETING_ENDED === $payload['event']
            ? $this->repository->findRecordingSession($meetingId, $uuid, $accountId)
            : $this->repository->findActiveSession($meetingId, $uuid, $accountId);

        return $session && !in_array($session->trang_thai, [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ], true) ? $session : null;
    }

    /**
     * Get a timestamp from a Zoom event payload.
     *
     * @param array $payload
     * @param string $preferredKey
     *
     * @return Carbon|null
     */
    private function payloadTime(array $payload, string $preferredKey): ?Carbon
    {
        $object = $payload['payload']['object'];
        $value = $object[$preferredKey] ?? $object['date_time'] ?? null;

        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse((string)$value);
        } catch (Throwable) {
            return null;
        }
    }
}

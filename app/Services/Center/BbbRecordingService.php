<?php

namespace App\Services\Center;

use App\Constants\BbbRecordingConstants;
use App\Constants\CenterClassroomRecordingConstants;
use App\Exceptions\BbbRecordingSessionNotFoundException;
use App\Repository\Center\BbbRecordingRepository;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use RuntimeException;

class BbbRecordingService
{
    public function __construct(
        private readonly BbbRecordingRepository $repository
    ) {
    }

    /**
     * Verify a BBB recording callback signature.
     *
     * @param string $payload
     * @param string $signature
     *
     * @return bool
     */
    public function hasValidSignature(string $payload, string $signature): bool
    {
        $secret = (string)config('bbb.recording_callback_secret', '');
        $signature = strtolower(trim($signature));

        if ('' === $secret || !preg_match(BbbRecordingConstants::SIGNATURE_PATTERN, $signature)) {
            return false;
        }

        $expected = hash_hmac(
            BbbRecordingConstants::SIGNATURE_ALGORITHM,
            $payload,
            $secret
        );

        return hash_equals($expected, $signature);
    }

    /**
     * Store a completed BBB recording callback.
     *
     * @param array<string, mixed> $payload
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array{id: int, duplicate: bool}
     */
    public function storeCallback(array $payload): array
    {
        $meetingId = (string)$payload[BbbRecordingConstants::FIELD_MEETING_ID];
        $session = $this->repository->findSessionByMeetingId($meetingId);

        if (!$session) {
            throw new BbbRecordingSessionNotFoundException(
                'BigBlueButton session was not found.'
            );
        }

        $status = (string)$payload[BbbRecordingConstants::FIELD_STATUS];
        $format = strtolower((string)$payload[BbbRecordingConstants::FIELD_FORMAT]);
        $playbackUrl = $payload[BbbRecordingConstants::FIELD_PLAYBACK_URL] ?? null;

        if (CenterClassroomRecordingConstants::FORMAT_PRESENTATION !== $format) {
            throw new InvalidArgumentException('Unsupported BigBlueButton recording format.');
        }

        if (null !== $playbackUrl && '' !== (string)$playbackUrl) {
            $this->assertPlaybackUrl((string)$playbackUrl);
        }

        return $this->repository->saveCallback($session, [
            'bbb_event_id' => (string)$payload[BbbRecordingConstants::FIELD_EVENT_ID],
            'bbb_meeting_id' => $meetingId,
            'bbb_recording_id' => (string)$payload[BbbRecordingConstants::FIELD_RECORDING_ID],
            'file_id' => $payload[BbbRecordingConstants::FIELD_FILE_ID] ?? null,
            'drive_url' => $payload[BbbRecordingConstants::FIELD_FILE_URL] ?? null,
            'playback_url' => $playbackUrl,
            'size_bytes' => (int)$payload[BbbRecordingConstants::FIELD_SIZE_BYTES],
            'duration_seconds' => (int)$payload[BbbRecordingConstants::FIELD_DURATION_SECONDS],
            'format' => $format,
            'status' => BbbRecordingConstants::STATUS_READY === $status
                ? CenterClassroomRecordingConstants::STATUS_DONE
                : CenterClassroomRecordingConstants::STATUS_FAILED,
            'error_message' => $this->sanitizeErrorMessage(
                $payload[BbbRecordingConstants::FIELD_ERROR_MESSAGE] ?? null
            ),
        ]);
    }

    /**
     * Show a processing recording as soon as a meeting that had participants ends.
     *
     * @param object $session
     * @param CarbonInterface $endedAt
     *
     * @return bool
     */
    public function markMeetingEnded(object $session, CarbonInterface $endedAt): bool
    {
        $startedAt = $this->repository->getFirstJoinedAt(
            (int)$session->id,
            $endedAt->copy()->subHours(BbbRecordingConstants::PENDING_EXPIRE_HOURS * 2)
        );

        if (null === $startedAt) {
            return false;
        }

        return $this->repository->createPendingRecording($session, $startedAt, $endedAt);
    }

    /**
     * Record that BBB published a recording and the Drive upload is next.
     *
     * @param object $session
     * @param array $attributes
     * @param CarbonInterface $publishedAt
     *
     * @return bool
     */
    public function markPublished(object $session, array $attributes, CarbonInterface $publishedAt): bool
    {
        $recordingId = trim((string)($attributes['record-id'] ?? ''));
        $workflow = strtolower((string)($attributes['workflow'] ?? CenterClassroomRecordingConstants::FORMAT_PRESENTATION));

        if ('' === $recordingId
            || CenterClassroomRecordingConstants::FORMAT_PRESENTATION !== $workflow
            || false === ($attributes['success'] ?? true)) {
            return false;
        }

        return $this->repository->markUploading((int)$session->id, $recordingId, $publishedAt);
    }

    /**
     * Pick processing recordings that waited longer than the meeting length plus a grace period.
     *
     * @param Collection $recordings
     * @param CarbonInterface $now
     *
     * @return Collection
     */
    public function filterStuckRecordings(Collection $recordings, CarbonInterface $now): Collection
    {
        return $recordings->filter(static function (object $recording) use ($now): bool {
            if (empty($recording->ended_at)) {
                return false;
            }

            $endedAt = Carbon::parse($recording->ended_at);
            $meetingMinutes = empty($recording->started_at)
                ? 0
                : (int)Carbon::parse($recording->started_at)->diffInMinutes($endedAt);
            $deadline = $endedAt->copy()->addMinutes(
                max(30, $meetingMinutes) + BbbRecordingConstants::STUCK_GRACE_MINUTES
            );

            return $now->gt($deadline);
        })->values();
    }

    /**
     * Sanitize a callback error message.
     *
     * @param mixed $message
     *
     * @return string|null
     */
    private function sanitizeErrorMessage(mixed $message): ?string
    {
        if (null === $message) {
            return null;
        }

        $message = preg_replace('/[\x00-\x1F\x7F]+/', ' ', strip_tags((string)$message));
        $message = trim((string)$message);

        return '' !== $message ? $message : null;
    }

    /**
     * Ensure a playback URL belongs to the configured BBB origin or a BBB server host.
     *
     * @param string $playbackUrl
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return void
     */
    private function assertPlaybackUrl(string $playbackUrl): void
    {
        $bbbParts = parse_url((string)config('bbb.url', ''));

        if (
            false === $bbbParts
            || 'https' !== strtolower((string)($bbbParts['scheme'] ?? ''))
            || empty($bbbParts['host'])
        ) {
            throw new RuntimeException('BigBlueButton URL is not configured correctly.');
        }

        $playbackParts = parse_url($playbackUrl);

        if (
            false === $playbackParts
            || 'https' !== strtolower((string)($playbackParts['scheme'] ?? ''))
            || !$this->isAllowedPlaybackOrigin($playbackParts, $bbbParts)
            || isset($playbackParts['user'])
            || isset($playbackParts['pass'])
        ) {
            throw new InvalidArgumentException('Invalid BigBlueButton playback URL.');
        }
    }

    /**
     * Check whether a playback URL origin matches the BBB API origin or a configured BBB server host.
     *
     * @param array<string, mixed> $playbackParts
     * @param array<string, mixed> $bbbParts
     *
     * @return bool
     */
    private function isAllowedPlaybackOrigin(array $playbackParts, array $bbbParts): bool
    {
        $host = strtolower((string)($playbackParts['host'] ?? ''));
        $port = $this->resolvePort($playbackParts);

        if ($host === strtolower((string)$bbbParts['host'])) {
            return $port === $this->resolvePort($bbbParts);
        }

        return 443 === $port && in_array($host, (array)config('bbb.server_hosts', []), true);
    }

    /**
     * Resolve an HTTPS URL port.
     *
     * @param array<string, mixed> $parts
     *
     * @return int
     */
    private function resolvePort(array $parts): int
    {
        return isset($parts['port']) ? (int)$parts['port'] : 443;
    }
}

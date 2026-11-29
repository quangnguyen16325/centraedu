<?php

namespace App\Services\Center;

use App\Constants\ZoomMeetingConstants;
use App\Constants\ZoomYouTubeLivestreamConstants;
use App\Repository\Center\ZoomAccountRepository;
use App\Repository\Center\ZoomYouTubeLivestreamRepository;
use App\Services\YouTubeService;
use App\Services\ZoomService;
use App\Validators\Request\ZoomYouTubeLivestreamValidator;
use Carbon\Carbon;
use DateInterval;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ZoomYouTubeLivestreamService
{
    public function __construct(
        private readonly ZoomYouTubeLivestreamRepository $repository,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly ZoomService $zoomService,
        private readonly YouTubeService $youTubeService,
        private readonly ZoomYouTubeLivestreamValidator $validator
    ) {
    }

    /**
     * Validate and prepare an optional manual livestream configuration.
     *
     * @param int $classId
     * @param Request $request
     *
     * @throws RuntimeException
     *
     * @return array|null
     */
    public function prepareManualConfiguration(int $classId, Request $request): ?array
    {
        $data = $this->validator->validate($request);

        if (empty($data['youtube_session_id'])) {
            return null;
        }

        $session = $this->repository->findZoomSessionForClass($classId, (int)$data['youtube_session_id']);

        if (!$session || empty($session->zoom_account_id)) {
            throw new RuntimeException('Buổi học Zoom chưa sẵn sàng để cấu hình livestream.');
        }

        $videoId = $this->extractYouTubeVideoId((string)($data['youtube_page_url'] ?? ''));

        if (!$videoId || !$this->isRtmpUrl((string)($data['youtube_rtmp_url'] ?? '')) || empty($data['youtube_stream_key'])) {
            throw new RuntimeException('Vui lòng nhập RTMP(S) URL, stream key và YouTube watch URL hợp lệ.');
        }

        if ($this->repository->isVideoAssignedToAnotherSession($videoId, (int)$session->id)) {
            throw new RuntimeException('YouTube broadcast này đã được gán cho một buổi học khác.');
        }

        $existing = $this->repository->findBySessionId((int)$session->id);

        if ($existing && in_array($existing->status, [
            ZoomYouTubeLivestreamConstants::STATUS_STARTING,
            ZoomYouTubeLivestreamConstants::STATUS_LIVE,
            ZoomYouTubeLivestreamConstants::STATUS_PROCESSING,
        ], true)) {
            throw new RuntimeException('Không thể thay đổi livestream khi buổi học đang chạy hoặc đang đồng bộ VOD.');
        }

        return [
            'session_id' => (int)$session->id,
            'video_id' => $videoId,
            'page_url' => ZoomYouTubeLivestreamConstants::YOUTUBE_WATCH_URL . $videoId,
            'rtmp_url' => (string)$data['youtube_rtmp_url'],
            'encrypted_key' => Crypt::encryptString((string)$data['youtube_stream_key']),
        ];
    }

    /**
     * Persist a prepared manual livestream configuration.
     *
     * @param array|null $configuration
     *
     * @return void
     */
    public function saveManualConfiguration(?array $configuration): void
    {
        if (!$configuration) {
            return;
        }

        $this->repository->saveConfiguration(
            $configuration['session_id'],
            $configuration['video_id'],
            $configuration['page_url'],
            $configuration['rtmp_url'],
            $configuration['encrypted_key']
        );
    }

    /**
     * Prepare a YouTube broadcast and stream for a scheduled Zoom session.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function prepareAutomaticallyForSession(int $sessionId): bool
    {
        if (!config('services.youtube.auto_livestream_enabled', false)) {
            return true;
        }

        $session = $this->repository->findSessionForAutomaticPreparation($sessionId);

        if (!$session) {
            return true;
        }

        $existing = $this->repository->findBySessionId($sessionId);

        if ($this->isPrepared($existing)) {
            return true;
        }

        if (!$this->repository->claimAutomaticPreparation($sessionId)) {
            return $this->isPrepared($this->repository->findBySessionId($sessionId));
        }

        try {
            $livestream = $this->repository->findBySessionId($sessionId);
            $title = $this->automaticTitle($session);
            $description = 'Livestream buổi học được tạo tự động bởi hệ thống Edura.';

            if (empty($livestream->youtube_video_id)) {
                $broadcast = $this->youTubeService->createLiveBroadcast(
                    $title,
                    $description,
                    $this->scheduledStartTime($session),
                    $this->scheduledEndTime($session),
                    $this->privacyStatus()
                );
                $broadcastId = $broadcast['id'] ?? null;

                if (!$broadcastId) {
                    throw new RuntimeException('youtube_broadcast_creation_failed');
                }

                $this->repository->saveAutomaticBroadcast(
                    $sessionId,
                    $broadcastId,
                    ZoomYouTubeLivestreamConstants::YOUTUBE_WATCH_URL . $broadcastId
                );
                $livestream = $this->repository->findBySessionId($sessionId);
            }

            if (empty($livestream->youtube_stream_id)) {
                $stream = $this->youTubeService->createLiveStream($title, $description);
                $streamId = $stream['id'] ?? null;

                if (!$streamId) {
                    throw new RuntimeException('youtube_stream_creation_failed');
                }

                $this->saveAutomaticStream($sessionId, $streamId, $stream);
                $livestream = $this->repository->findBySessionId($sessionId);
            } elseif (empty($livestream->youtube_rtmp_url)
                || empty($livestream->youtube_stream_key_encrypted)) {
                $stream = $this->youTubeService->getLiveStream($livestream->youtube_stream_id);

                if (!$stream) {
                    throw new RuntimeException('youtube_stream_recovery_failed');
                }

                $this->saveAutomaticStream($sessionId, $livestream->youtube_stream_id, $stream);
                $livestream = $this->repository->findBySessionId($sessionId);
            }

            if (!$this->youTubeService->bindLiveBroadcast(
                $livestream->youtube_video_id,
                $livestream->youtube_stream_id
            )) {
                throw new RuntimeException('youtube_broadcast_binding_failed');
            }

            if (!$this->repository->markAutomaticPrepared($sessionId)) {
                throw new RuntimeException('youtube_livestream_persistence_failed');
            }

            return true;
        } catch (Throwable $exception) {
            $livestream = $this->repository->findBySessionId($sessionId);

            if ($livestream) {
                $errorCode = $exception instanceof RuntimeException
                    ? $exception->getMessage()
                    : 'youtube_livestream_preparation_failed';
                $this->repository->markFailed((int)$livestream->id, $errorCode);
            }

            return false;
        }
    }

    /**
     * Calculate when automatic YouTube preparation should run.
     *
     * @param int $sessionId
     *
     * @return int
     */
    public function automaticPreparationDelaySeconds(int $sessionId): int
    {
        if (!config('services.youtube.auto_livestream_enabled', false)) {
            return 0;
        }

        $session = $this->repository->findSessionForAutomaticPreparation($sessionId);

        if (!$session) {
            return 0;
        }

        $leadMinutes = max(0, (int)config('services.youtube.livestream_prepare_minutes', 120));
        $prepareAt = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau)
            ->subMinutes($leadMinutes);

        return max(0, now()->diffInSeconds($prepareAt, false));
    }

    /**
     * Start a configured Zoom YouTube livestream.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function startForSession(int $sessionId): bool
    {
        if (!config('services.youtube.auto_livestream_enabled', false)) {
            return true;
        }

        if (!$this->prepareAutomaticallyForSession($sessionId)) {
            return false;
        }

        $livestream = $this->repository->findBySessionId($sessionId);

        if (!$livestream || !in_array($livestream->status, [
            ZoomYouTubeLivestreamConstants::STATUS_PENDING,
            ZoomYouTubeLivestreamConstants::STATUS_STARTING,
        ], true)
            || !$livestream->zoom_meeting_id || !$livestream->zoom_account_id) {
            return true;
        }

        if (!$this->repository->claimStart((int)$livestream->id)) {
            return false;
        }

        try {
            $account = $this->zoomAccountRepository->findActive((int)$livestream->zoom_account_id);

            if (!$account) {
                $this->repository->markFailed((int)$livestream->id, 'zoom_account_unavailable');

                return true;
            }

            $streamKey = Crypt::decryptString($livestream->youtube_stream_key_encrypted);
            $configured = $this->zoomService->configureLivestream(
                $account,
                (string)$livestream->zoom_meeting_id,
                $livestream->youtube_rtmp_url,
                $streamKey,
                $livestream->youtube_page_url
            );
            $started = $configured && $this->zoomService->updateLivestreamStatus(
                $account,
                (string)$livestream->zoom_meeting_id,
                ZoomMeetingConstants::LIVESTREAM_ACTION_START
            );

            if (!$started) {
                $this->repository->releaseStartClaim((int)$livestream->id);

                return false;
            }

            $this->repository->markLive((int)$livestream->id);

            return true;
        } catch (DecryptException) {
            $this->repository->markFailed((int)$livestream->id, 'stream_key_unavailable');

            return true;
        } catch (Throwable) {
            $this->repository->releaseStartClaim((int)$livestream->id);

            return false;
        }
    }

    /**
     * Record a final start failure after bounded retries.
     *
     * @param int $sessionId
     *
     * @return void
     */
    public function failStartForSession(int $sessionId): void
    {
        $livestream = $this->repository->findBySessionId($sessionId);

        if ($livestream && in_array($livestream->status, [
            ZoomYouTubeLivestreamConstants::STATUS_PENDING,
            ZoomYouTubeLivestreamConstants::STATUS_STARTING,
        ], true)) {
            $this->repository->markFailed((int)$livestream->id, 'zoom_livestream_unavailable');
        }
    }

    /**
     * Mark an ended session ready for VOD synchronization.
     *
     * @param int $sessionId
     *
     * @return int|null
     */
    public function markProcessingForSession(int $sessionId): ?int
    {
        return $this->repository->markProcessingBySession($sessionId);
    }

    /**
     * Stop a running Zoom livestream without blocking session completion.
     *
     * @param int $sessionId
     *
     * @return void
     */
    public function stopForSession(int $sessionId): void
    {
        $livestream = $this->repository->findBySessionId($sessionId);

        if (!$livestream || ZoomYouTubeLivestreamConstants::STATUS_LIVE !== $livestream->status
            || !$livestream->zoom_meeting_id || !$livestream->zoom_account_id) {
            return;
        }

        $account = $this->zoomAccountRepository->findActive((int)$livestream->zoom_account_id);

        if ($account) {
            $this->zoomService->updateLivestreamStatus(
                $account,
                (string)$livestream->zoom_meeting_id,
                ZoomMeetingConstants::LIVESTREAM_ACTION_STOP
            );
        }
    }

    /**
     * Synchronize a completed YouTube VOD.
     *
     * @param int $livestreamId
     * @param int $delaySeconds
     *
     * @return bool
     */
    public function synchronizeVod(int $livestreamId, int $delaySeconds = 0): bool
    {
        $livestream = $this->repository->findById($livestreamId);

        if (!$livestream || ZoomYouTubeLivestreamConstants::STATUS_PROCESSING !== $livestream->status) {
            return true;
        }

        if ((int)$livestream->poll_attempts >= ZoomYouTubeLivestreamConstants::MAX_POLL_ATTEMPTS) {
            $this->repository->markFailed($livestreamId, 'youtube_vod_timeout');

            return true;
        }

        $video = $this->youTubeService->getVideoStatus($livestream->youtube_video_id);
        $processingStatus = $video['processingDetails']['processingStatus'] ?? null;

        if ('succeeded' === $processingStatus) {
            $duration = $this->durationMinutes($video['contentDetails']['duration'] ?? null);
            $this->repository->markDone($livestreamId, $duration);

            return true;
        }

        if ('failed' === $processingStatus || 'terminated' === $processingStatus) {
            $this->repository->markFailed($livestreamId, 'youtube_vod_failed');

            return true;
        }

        $this->repository->recordPollAttempt($livestreamId, $delaySeconds);

        return false;
    }

    /**
     * Convert an ISO 8601 duration to minutes.
     *
     * @param string|null $duration
     *
     * @return int
     */
    private function durationMinutes(?string $duration): int
    {
        if (!$duration) {
            return 0;
        }

        try {
            $interval = new DateInterval($duration);

            return (int)ceil(($interval->h * 60 + $interval->i + $interval->s / 60));
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Extract a YouTube video identifier from a watch URL.
     *
     * @param string $pageUrl
     *
     * @return string|null
     */
    private function extractYouTubeVideoId(string $pageUrl): ?string
    {
        $parts = parse_url($pageUrl);
        $host = strtolower((string)($parts['host'] ?? ''));

        if (!in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true)) {
            return null;
        }

        $videoId = 'youtu.be' === $host ? trim((string)($parts['path'] ?? ''), '/') : null;

        if (!$videoId) {
            parse_str((string)($parts['query'] ?? ''), $query);
            $videoId = $query['v'] ?? null;
        }

        return is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) ? $videoId : null;
    }

    /**
     * Check that a configured ingest URL uses RTMP(S).
     *
     * @param string $url
     *
     * @return bool
     */
    private function isRtmpUrl(string $url): bool
    {
        return in_array(strtolower((string)parse_url($url, PHP_URL_SCHEME)), ['rtmp', 'rtmps'], true);
    }

    /**
     * Check whether a stored livestream is ready for Zoom.
     *
     * @param object|null $livestream
     *
     * @return bool
     */
    private function isPrepared(?object $livestream): bool
    {
        return $livestream
            && in_array($livestream->status, [
                ZoomYouTubeLivestreamConstants::STATUS_PENDING,
                ZoomYouTubeLivestreamConstants::STATUS_STARTING,
                ZoomYouTubeLivestreamConstants::STATUS_LIVE,
                ZoomYouTubeLivestreamConstants::STATUS_PROCESSING,
                ZoomYouTubeLivestreamConstants::STATUS_DONE,
            ], true)
            && !empty($livestream->youtube_video_id)
            && !empty($livestream->youtube_page_url)
            && !empty($livestream->youtube_rtmp_url)
            && !empty($livestream->youtube_stream_key_encrypted);
    }

    /**
     * Build a concise title for YouTube resources.
     *
     * @param object $session
     *
     * @return string
     */
    private function automaticTitle(object $session): string
    {
        $class = trim((string)($session->ma_lop ?? ''));
        $name = trim((string)($session->ten_lop ?? 'Lớp học trực tuyến'));
        $date = Carbon::parse($session->ngay_hoc)->format('d/m/Y');
        $title = trim(($class ? "[{$class}] " : '') . "{$name} - {$date}");

        return Str::limit($title, 100, '');
    }

    /**
     * Resolve the scheduled YouTube start time.
     *
     * @param object $session
     *
     * @return string
     */
    private function scheduledStartTime(object $session): string
    {
        $scheduled = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau);
        $minimum = now()->addMinute();

        return ($scheduled->greaterThan($minimum) ? $scheduled : $minimum)->utc()->toIso8601String();
    }

    /**
     * Resolve the scheduled YouTube end time.
     *
     * @param object $session
     *
     * @return string
     */
    private function scheduledEndTime(object $session): string
    {
        $scheduledStart = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau);
        $scheduledEnd = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_ket_thuc);
        $duration = max(1, $scheduledStart->diffInMinutes($scheduledEnd));
        $minimumStart = now()->addMinute();
        $effectiveStart = $scheduledStart->greaterThan($minimumStart) ? $scheduledStart : $minimumStart;

        return $effectiveStart->copy()->addMinutes($duration)->utc()->toIso8601String();
    }

    /**
     * Resolve the configured YouTube privacy status.
     *
     * @return string
     */
    private function privacyStatus(): string
    {
        $privacy = (string)config(
            'services.youtube.livestream_privacy',
            ZoomYouTubeLivestreamConstants::DEFAULT_PRIVACY_STATUS
        );

        return in_array($privacy, ZoomYouTubeLivestreamConstants::ALLOWED_PRIVACY_STATUSES, true)
            ? $privacy
            : ZoomYouTubeLivestreamConstants::DEFAULT_PRIVACY_STATUS;
    }

    /**
     * Encrypt and persist YouTube ingestion credentials.
     *
     * @param int $sessionId
     * @param string $streamId
     * @param array $stream
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function saveAutomaticStream(int $sessionId, string $streamId, array $stream): void
    {
        $ingestion = $stream['cdn']['ingestionInfo'] ?? [];
        $rtmpUrl = $ingestion['rtmpsIngestionAddress']
            ?? $ingestion['ingestionAddress']
            ?? null;
        $streamKey = $ingestion['streamName'] ?? null;

        if (!$rtmpUrl || !$streamKey || !$this->isRtmpUrl($rtmpUrl)) {
            throw new RuntimeException('youtube_ingestion_credentials_unavailable');
        }

        $this->repository->saveAutomaticStream(
            $sessionId,
            $streamId,
            $rtmpUrl,
            Crypt::encryptString($streamKey)
        );
    }
}

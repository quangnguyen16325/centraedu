<?php

namespace App\Handler\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterOnlineSessionLifecycleRepository;
use App\Repository\Center\ZoomAccountRepository;
use App\Services\BbbService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\Center\ZoomYouTubeLivestreamService;
use App\Services\ZoomService;
use App\Jobs\PollZoomYouTubeVodJob;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use InvalidArgumentException;
use RuntimeException;
use App\Services\Center\BbbRecordingService;
use Illuminate\Support\Facades\Log;
use Throwable;

class CenterOnlineSessionLifecycleHandler
{
    public function __construct(
        private readonly CenterOnlineSessionLifecycleRepository $repository,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly BbbService $bbbService,
        private readonly ZoomService $zoomService,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly BbbRecordingService $bbbRecordingService,
        private readonly ?ZoomYouTubeLivestreamService $livestreamService = null
    ) {
    }

    /**
     * Finish a session as an administrator.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function finishForAdmin(int $sessionId): array
    {
        try {
            $session = $this->findSession($sessionId);
            $this->finish($session);

            return $this->successResult();
        } catch (RuntimeException $exception) {
            return $this->errorResult($exception->getMessage());
        }
    }

    /**
     * Finish a session as its assigned teacher.
     *
     * @param string|null $email
     * @param int $sessionId
     *
     * @return array
     */
    public function finishForTeacher(?string $email, int $sessionId): array
    {
        try {
            if (!$email) {
                throw new AuthorizationException('Bạn không có quyền kết thúc buổi học này.');
            }

            $session = $this->findSession($sessionId);

            if (!$this->repository->teacherCanManage($session, $email)) {
                throw new AuthorizationException('Bạn không có quyền kết thúc buổi học này.');
            }

            $this->finish($session);

            return $this->successResult();
        } catch (AuthorizationException|RuntimeException $exception) {
            return $this->errorResult($exception->getMessage());
        }
    }

    /**
     * Finish due BBB sessions in bounded batches.
     *
     * @param bool $dryRun
     * @param int $limit
     *
     * @return array
     */
    public function finishDueBbbSessions(
        bool $dryRun = false,
        int $limit = CenterClassSessionConstants::AUTO_END_BATCH_SIZE
    ): array {
        $limit = max(1, min($limit, CenterClassSessionConstants::AUTO_END_MAX_BATCH_SIZE));
        $now = now();
        $cutoff = $now->copy()->subMinutes(CenterClassSessionConstants::AUTO_END_GRACE_MINUTES);
        $staleBefore = $now->copy()
            ->subMinutes(CenterClassSessionConstants::AUTO_END_CLAIM_TIMEOUT_MINUTES);
        $sessions = $this->repository->getDueBbbSessions($cutoff, $staleBefore, $limit);
        $result = [
            'scanned' => $sessions->count(),
            'claimed' => 0,
            'ended' => 0,
            'not_running' => 0,
            'failed' => 0,
            'skipped' => 0,
            'dry_run' => $dryRun,
        ];

        if ($dryRun) {
            return $result;
        }

        foreach ($sessions as $session) {
            $sessionId = (int)$session->id;
            $claimed = $this->repository->claimForAutoEnd(
                $sessionId,
                $now,
                $staleBefore,
                $cutoff
            );

            if (!$claimed) {
                $result['skipped']++;

                continue;
            }

            $result['claimed']++;

            try {
                $outcome = $this->finishClaimedBbbSession($sessionId, $cutoff);

                if (!$outcome['ended']) {
                    $result['skipped']++;

                    continue;
                }

                $result['ended']++;

                if (!$outcome['was_running']) {
                    $result['not_running']++;
                }
            } catch (RuntimeException) {
                $retryAt = $now->copy()->addMinutes(
                    $this->retryDelayMinutes((int)($session->auto_end_attempts ?? 0))
                );
                $this->repository->recordAutoEndFailure($sessionId, $retryAt);
                $result['failed']++;
            }
        }

        return $result;
    }

    /**
     * Complete a BBB session after a verified server callback.
     *
     * @param int $sessionId
     * @param string|null $signature
     *
     * @return array
     */
    public function completeFromBbbCallback(int $sessionId, ?string $signature): array
    {
        if (!$this->bbbService->hasValidMeetingEndedCallbackSignature($sessionId, $signature)) {
            return [
                'status' => 401,
                'body' => ['error' => 'Invalid signature'],
            ];
        }

        $session = $this->repository->findSession($sessionId);

        if (!$session || MeetingPlatformConstants::BBB !== $this->resolvePlatform($session)) {
            return [
                'status' => 200,
                'body' => ['status' => 'ignored'],
            ];
        }

        $ended = $this->completeSession($session, now());

        try {
            $this->bbbRecordingService->markMeetingEnded($session, now());
        } catch (Throwable $exception) {
            Log::warning('BBB pending recording could not be created.', [
                'session_id' => (int)$session->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return [
            'status' => 200,
            'body' => ['status' => $ended ? 'success' : 'ignored'],
        ];
    }

    /**
     * Find a lifecycle session.
     *
     * @param int $sessionId
     *
     * @throws RuntimeException
     *
     * @return object
     */
    private function findSession(int $sessionId): object
    {
        $session = $this->repository->findSession($sessionId);

        if (!$session) {
            throw new RuntimeException('Không tìm thấy buổi học.');
        }

        return $session;
    }

    /**
     * Finish a resolved session.
     *
     * @param object $session
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function finish(object $session): void
    {
        if ($this->isClosed($session)) {
            return;
        }

        $platform = $this->resolvePlatform($session);

        if (MeetingPlatformConstants::BBB === $platform) {
            $this->endBbbMeeting((int)$session->id);
        }

        if (MeetingPlatformConstants::ZOOM === $platform) {
            $this->livestreamService?->stopForSession((int)$session->id);
            $this->endZoomMeeting($session);
        }

        $this->completeSession($session);

        if (MeetingPlatformConstants::ZOOM === $platform) {
            $livestreamId = $this->livestreamService?->markProcessingForSession((int)$session->id);

            if ($livestreamId) {
                PollZoomYouTubeVodJob::dispatch($livestreamId)->afterCommit();
            }
        }
    }

    /**
     * Finish one claimed BBB session.
     *
     * @param int $sessionId
     * @param CarbonInterface $cutoff
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function finishClaimedBbbSession(
        int $sessionId,
        CarbonInterface $cutoff
    ): array {
        $session = $this->findSession($sessionId);

        if (!$this->isDueBbbSession($session, $cutoff)) {
            $this->repository->releaseAutoEndClaim($sessionId);

            return [
                'ended' => false,
                'was_running' => false,
            ];
        }

        $wasRunning = $this->endBbbMeetingIfRunning($sessionId);
        $ended = $this->completeSession($session);

        if (!$ended) {
            $this->repository->releaseAutoEndClaim($sessionId);
        }

        return [
            'ended' => $ended,
            'was_running' => $wasRunning,
        ];
    }

    /**
     * Complete a session and finalize its attendance.
     *
     * @param object $session
     * @param CarbonInterface|null $providerEndedAt
     *
     * @return bool
     */
    private function completeSession(object $session, ?CarbonInterface $providerEndedAt = null): bool
    {
        $endedNow = null === $providerEndedAt
            ? $this->repository->markEndedAtomically((int)$session->id)
            : $this->repository->markStartedSessionEndedAtomically((int)$session->id, $providerEndedAt);

        if (!$endedNow) {
            return false;
        }

        $updatedSession = $this->repository->findSession((int)$session->id);

        if ($updatedSession) {
            $this->onlineAttendanceService->finalizeSession($updatedSession);
        }

        return true;
    }

    /**
     * End a BigBlueButton meeting.
     *
     * @param int $sessionId
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function endBbbMeeting(int $sessionId): void
    {
        if (!$this->bbbService->isConfigured()) {
            throw new RuntimeException('BigBlueButton chưa được cấu hình.');
        }

        try {
            $this->bbbService->endMeeting(BbbConstants::MEETING_ID_PREFIX . $sessionId);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            throw new RuntimeException(
                'Không thể kết thúc phòng BigBlueButton. Vui lòng thử lại.',
                0,
                $exception
            );
        }
    }

    /**
     * End a BBB meeting only when it is currently running.
     *
     * @param int $sessionId
     *
     * @throws RuntimeException
     *
     * @return bool
     */
    private function endBbbMeetingIfRunning(int $sessionId): bool
    {
        if (!$this->bbbService->isConfigured()) {
            throw new RuntimeException('BigBlueButton chưa được cấu hình.');
        }

        try {
            $meetingId = BbbConstants::MEETING_ID_PREFIX . $sessionId;
            $isRunning = $this->bbbService->isMeetingRunning($meetingId);

            if ($isRunning) {
                $this->bbbService->endMeeting($meetingId);
            }

            return $isRunning;
        } catch (InvalidArgumentException|RuntimeException $exception) {
            throw new RuntimeException(
                'Không thể tự động kết thúc phòng BigBlueButton.',
                0,
                $exception
            );
        }
    }

    /**
     * End the Zoom meeting owned by the session account.
     *
     * @param object $session
     *
     * @return void
     */
    private function endZoomMeeting(object $session): void
    {
        if (empty($session->zoom_meeting_id) || empty($session->zoom_account_id)) {
            return;
        }

        $account = $this->zoomAccountRepository->findActive((int)$session->zoom_account_id);

        if ($account) {
            $this->zoomService->endMeeting($account, (string)$session->zoom_meeting_id);
        }
    }

    /**
     * Resolve the session platform.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolvePlatform(object $session): string
    {
        $platform = trim((string)($session->meeting_platform ?? ''));

        return '' !== $platform
            ? $platform
            : trim((string)($session->room_type ?? MeetingPlatformConstants::EXTERNAL));
    }

    /**
     * Check whether a session is closed.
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
     * Check whether a claimed session is still due and belongs to BBB.
     *
     * @param object $session
     * @param CarbonInterface $cutoff
     *
     * @return bool
     */
    private function isDueBbbSession(object $session, CarbonInterface $cutoff): bool
    {
        if ($this->isClosed($session)
            || MeetingPlatformConstants::BBB !== $this->resolvePlatform($session)
            || empty($session->ngay_hoc)
            || empty($session->gio_ket_thuc)
            || empty($session->actual_start_at)) {
            return false;
        }

        $endAt = Carbon::parse(
            (string)$session->ngay_hoc . ' ' . (string)$session->gio_ket_thuc
        );

        return $endAt->lte($cutoff);
    }

    /**
     * Resolve the next bounded automatic ending retry delay.
     *
     * @param int $attempts
     *
     * @return int
     */
    private function retryDelayMinutes(int $attempts): int
    {
        $delays = CenterClassSessionConstants::AUTO_END_RETRY_DELAYS_MINUTES;
        $index = min(max(0, $attempts), count($delays) - 1);

        return $delays[$index];
    }

    /**
     * Build a successful lifecycle result.
     *
     * @return array
     */
    private function successResult(): array
    {
        return [
            'flash_key' => 'flash_message',
            'message' => 'Đã kết thúc buổi học và đóng link phòng học.',
        ];
    }

    /**
     * Build a failed lifecycle result.
     *
     * @param string $message
     *
     * @return array
     */
    private function errorResult(string $message): array
    {
        return [
            'flash_key' => 'flash_error',
            'message' => $message,
        ];
    }
}

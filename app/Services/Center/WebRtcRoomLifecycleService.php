<?php

namespace App\Services\Center;

use App\Constants\WebRtcRoomConstants;
use App\Repository\Center\WebRtcSessionRepository;
use App\Services\LiveKitService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WebRtcRoomLifecycleService
{
    public function __construct(
        private readonly WebRtcSessionRepository $repository,
        private readonly LiveKitService $liveKitService,
        private readonly OnlineAttendanceService $onlineAttendanceService
    ) {
    }

    /**
     * End a WebRTC room for all participants.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return array
     */
    public function endRoomForAll(int $sessionId, array $actor): array
    {
        $session = $this->repository->findSessionContext($sessionId);

        if (!$session) {
            throw new RuntimeException('Buổi học không tồn tại');
        }

        $platform = trim((string)($session->meeting_platform ?? ''));
        $platform = '' !== $platform ? $platform : trim((string)($session->room_type ?? ''));

        if (!in_array($platform, WebRtcRoomConstants::WEBRTC_ROOM_TYPES, true)) {
            throw new RuntimeException('Buổi học không sử dụng WebRTC.');
        }

        $this->assertCanEndRoom($session, $actor);

        $roomName = $this->resolveRoomName($session);
        $alreadyEnded = $this->isSessionClosed($session);
        $endedNow = false;

        if (!$alreadyEnded) {
            $endedNow = $this->repository->markSessionEndedAtomically($sessionId);
        }

        $liveKitResult = $this->liveKitService->deleteRoom($roomName);

        if (!$liveKitResult['ok']) {
            Log::warning('[WebRTC] LiveKit deleteRoom failed', [
                'session_id' => $sessionId,
                'room_name' => $roomName,
                'error' => $liveKitResult['error'] ?? null,
            ]);
        }

        if ($endedNow) {
            $updatedSession = $this->repository->findSessionContext($sessionId);

            if ($updatedSession) {
                $this->onlineAttendanceService->finalizeSession($updatedSession);
            }
        }

        return [
            'ok' => true,
            'session_id' => $sessionId,
            'room_name' => $roomName,
            'room_status' => WebRtcRoomConstants::ROOM_STATUS_ENDED,
            'ended_now' => $endedNow,
            'already_ended' => $alreadyEnded || !$endedNow,
            'message' => 'Buổi học đã kết thúc',
        ];
    }

    /**
     * Ensure actor can end the room.
     *
     * @param object $session
     * @param array $actor
     *
     * @return void
     */
    private function assertCanEndRoom(object $session, array $actor): void
    {
        $role = (string)($actor['role'] ?? '');

        if (WebRtcRoomConstants::ROLE_ADMIN === $role) {
            return;
        }

        if (WebRtcRoomConstants::ROLE_TEACHER === $role) {
            $email = strtolower(trim((string)($actor['key'] ?? '')));

            if ($this->repository->teacherCanAccess($session, $email)) {
                return;
            }
        }

        throw new AuthorizationException('Bạn không có quyền kết thúc buổi học này.');
    }

    /**
     * Resolve the LiveKit room name for a session.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolveRoomName(object $session): string
    {
        if (!empty($session->room_name)) {
            return (string)$session->room_name;
        }

        return 'session-' . (int)$session->id;
    }

    /**
     * Check whether a session is closed.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isSessionClosed(object $session): bool
    {
        return in_array($session->trang_thai ?? null, WebRtcRoomConstants::CLOSED_SESSION_STATUSES, true);
    }
}

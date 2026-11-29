<?php

namespace App\Services\Center;

use App\Constants\WebRtcRoomConstants;
use App\Repository\Center\WebRtcSessionRepository;
use App\Services\LiveKitService;
use App\Services\MeetingAccessService;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use RuntimeException;

class WebRtcAccessTokenService
{
    public function __construct(
        private readonly WebRtcSessionRepository $repository,
        private readonly LiveKitService $liveKitService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterClassroomModerationService $moderationService
    ) {
    }

    /**
     * Issue a LiveKit access token for a session participant.
     *
     * @param int $sessionId
     * @param array $actor
     * @param string $scope
     *
     * @return array
     */
    public function issueToken(int $sessionId, array $actor, string $scope = WebRtcRoomConstants::TOKEN_SCOPE_PARTICIPANT): array
    {
        if (!$this->liveKitService->isConfigured()) {
            throw new RuntimeException('LiveKit chưa được cấu hình');
        }

        $session = $this->repository->findSessionContext($sessionId);

        if (!$session) {
            throw new RuntimeException('Buổi học không tồn tại');
        }

        if (!$this->isWebRtcSession($session)) {
            throw new RuntimeException('Buổi học này không dùng WebRTC');
        }

        if (WebRtcRoomConstants::TOKEN_SCOPE_RECORDER === $scope) {
            $this->assertCanIssueRecorder($actor);

            return $this->issueRecorderToken($session);
        }

        $this->assertSessionAllowsToken($session, $actor);
        $participant = $this->resolveParticipant($session, $actor);
        $mediaAccess = $this->moderationService->getMediaAccess($sessionId, [
            'role' => $participant['role'],
            'key' => $participant['identity'],
        ]);
        $roomName = $this->resolveRoomName($session);
        $ttl = $this->resolveTokenTtl($session, $participant['role']);
        $token = $this->liveKitService->generateParticipantToken(
            $roomName,
            $participant['identity'],
            $participant['display_name'],
            $participant['can_publish'],
            $participant['can_publish_data'],
            $participant['metadata'],
            $ttl,
            $mediaAccess['allowed_sources']
        );

        return [
            'token' => $token,
            'ws_url' => $this->liveKitService->getWsUrl(),
            'room_name' => $roomName,
            'identity' => $participant['identity'],
            'role' => $participant['role'],
            'media_access' => $mediaAccess,
            'ttl' => $ttl,
            'room_status' => $this->resolveRoomStatus($session),
            'session' => $this->serializeSession($session),
        ];
    }

    /**
     * Ensure actor can request a recorder token.
     *
     * @param array $actor
     *
     * @return void
     */
    private function assertCanIssueRecorder(array $actor): void
    {
        if (!in_array($actor['role'] ?? '', WebRtcRoomConstants::MANAGER_ROLES, true)) {
            throw new AuthorizationException('Bạn không có quyền cấp token ghi hình.');
        }
    }

    /**
     * Issue a short-lived recorder token.
     *
     * @param object $session
     *
     * @return array
     */
    private function issueRecorderToken(object $session): array
    {
        if ($this->isSessionClosed($session)) {
            throw new RuntimeException('Buổi học đã kết thúc');
        }

        $roomName = $this->resolveRoomName($session);
        $metadata = json_encode([
            'role' => WebRtcRoomConstants::TOKEN_SCOPE_RECORDER,
            'isTeacher' => false,
        ]);
        $token = $this->liveKitService->generateParticipantToken(
            $roomName,
            WebRtcRoomConstants::RECORDER_IDENTITY,
            WebRtcRoomConstants::RECORDER_DISPLAY_NAME,
            false,
            false,
            $metadata,
            WebRtcRoomConstants::RECORDER_TOKEN_TTL_SECONDS
        );

        return [
            'token' => $token,
            'ws_url' => $this->liveKitService->getWsUrl(),
            'room_name' => $roomName,
            'identity' => WebRtcRoomConstants::RECORDER_IDENTITY,
            'role' => WebRtcRoomConstants::TOKEN_SCOPE_RECORDER,
            'ttl' => WebRtcRoomConstants::RECORDER_TOKEN_TTL_SECONDS,
            'room_status' => $this->resolveRoomStatus($session),
            'session' => $this->serializeSession($session),
        ];
    }

    /**
     * Resolve participant identity and permissions from actor.
     *
     * @param object $session
     * @param array $actor
     *
     * @return array
     */
    private function resolveParticipant(object $session, array $actor): array
    {
        $role = (string)($actor['role'] ?? '');

        if (WebRtcRoomConstants::ROLE_ADMIN === $role) {
            $email = strtolower(trim((string)($actor['key'] ?? '')));

            return [
                'identity' => $email,
                'display_name' => (string)($actor['name'] ?? $email),
                'role' => WebRtcRoomConstants::ROLE_ADMIN,
                'can_publish' => true,
                'can_publish_data' => true,
                'metadata' => json_encode([
                    'role' => WebRtcRoomConstants::ROLE_ADMIN,
                    'isTeacher' => true,
                    'canModerate' => true,
                ]),
            ];
        }

        if (WebRtcRoomConstants::ROLE_TEACHER === $role) {
            $email = strtolower(trim((string)($actor['key'] ?? '')));

            if (!$this->repository->teacherCanAccess($session, $email)) {
                throw new AuthorizationException('Bạn không có quyền truy cập buổi học này.');
            }

            return [
                'identity' => $email,
                'display_name' => (string)($actor['name'] ?? $email),
                'role' => WebRtcRoomConstants::ROLE_TEACHER,
                'can_publish' => true,
                'can_publish_data' => true,
                'metadata' => json_encode([
                    'role' => WebRtcRoomConstants::ROLE_TEACHER,
                    'isTeacher' => true,
                    'canModerate' => true,
                ]),
            ];
        }

        if (WebRtcRoomConstants::ROLE_STUDENT === $role) {
            $masv = strtoupper(trim((string)($actor['key'] ?? '')));

            if (!$this->repository->studentCanAccess((int)$session->center_lhp_id, $masv)) {
                throw new AuthorizationException('Bạn không có quyền truy cập buổi học này.');
            }

            $canPublishData = (bool)($session->enable_chat ?? true);

            return [
                'identity' => $masv,
                'display_name' => (string)($actor['name'] ?? $masv),
                'role' => WebRtcRoomConstants::ROLE_STUDENT,
                'can_publish' => true,
                'can_publish_data' => $canPublishData,
                'metadata' => json_encode([
                    'role' => WebRtcRoomConstants::ROLE_STUDENT,
                    'isTeacher' => false,
                    'canModerate' => false,
                ]),
            ];
        }

        throw new AuthorizationException('Phiên đăng nhập không hợp lệ.');
    }

    /**
     * Ensure the session is eligible for token issuance.
     *
     * @param object $session
     * @param array $actor
     *
     * @return void
     */
    private function assertSessionAllowsToken(object $session, array $actor): void
    {
        if ($this->isSessionClosed($session)) {
            throw new RuntimeException('Buổi học đã kết thúc');
        }

        $accessRole = in_array($actor['role'] ?? '', WebRtcRoomConstants::MANAGER_ROLES, true)
            ? WebRtcRoomConstants::ROLE_TEACHER
            : WebRtcRoomConstants::ROLE_STUDENT;
        $access = $this->meetingAccessService->getAccessStatus($session, $accessRole);

        if (!$access['accessible']) {
            throw new RuntimeException($access['message'] ?? 'Buổi học chưa mở hoặc đã kết thúc');
        }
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
     * Resolve token TTL based on remaining session time.
     *
     * @param object $session
     * @param string $role
     *
     * @return int
     */
    private function resolveTokenTtl(object $session, string $role): int
    {
        $dateField = $session->ngay_hoc ?? now()->toDateString();
        $endTime = !empty($session->gio_ket_thuc)
            ? Carbon::parse($dateField . ' ' . $session->gio_ket_thuc)
            : Carbon::parse($dateField)->endOfDay();

        $secondsRemaining = max(
            WebRtcRoomConstants::TOKEN_TTL_NO_REMAINING_SECONDS,
            now()->diffInSeconds($endTime, false)
        );

        if (WebRtcRoomConstants::TOKEN_TTL_NO_REMAINING_SECONDS === $secondsRemaining) {
            return WebRtcRoomConstants::MIN_TOKEN_TTL_SECONDS;
        }

        $ttl = min(
            $secondsRemaining + WebRtcRoomConstants::TOKEN_TTL_GRACE_SECONDS,
            WebRtcRoomConstants::MAX_TOKEN_TTL_SECONDS
        );

        return max(WebRtcRoomConstants::MIN_TOKEN_TTL_SECONDS, (int)$ttl);
    }

    /**
     * Check whether a session uses WebRTC.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isWebRtcSession(object $session): bool
    {
        $platform = $session->meeting_platform ?? $session->room_type ?? '';

        return in_array($platform, WebRtcRoomConstants::WEBRTC_ROOM_TYPES, true);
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

    /**
     * Resolve room status for clients.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolveRoomStatus(object $session): string
    {
        return $this->isSessionClosed($session)
            ? WebRtcRoomConstants::ROOM_STATUS_ENDED
            : WebRtcRoomConstants::ROOM_STATUS_ACTIVE;
    }

    /**
     * Serialize session fields for API responses.
     *
     * @param object $session
     *
     * @return array
     */
    private function serializeSession(object $session): array
    {
        return [
            'id' => (int)$session->id,
            'class_name' => $session->ten_lop ?? null,
            'date' => $session->ngay_hoc ?? null,
            'start_time' => $session->gio_bat_dau ?? null,
            'end_time' => $session->gio_ket_thuc ?? null,
            'status' => $session->trang_thai ?? null,
        ];
    }
}

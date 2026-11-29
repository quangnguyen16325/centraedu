<?php

namespace App\Handler\Center;

use App\Constants\MeetingPlatformConstants;
use App\Constants\WebRtcRoomConstants;
use App\Repository\Center\WebRtcSessionRepository;
use App\Services\Center\WebRtcAccessTokenService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\Center\WebRtcRoomLifecycleService;
use App\Services\Center\WebRtcWebhookService;
use App\Services\JitsiService;
use App\Validators\Request\WebRtcRoomValidator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WebRtcRoomHandler
{
    public function __construct(
        private readonly WebRtcAccessTokenService $tokenService,
        private readonly WebRtcRoomLifecycleService $lifecycleService,
        private readonly WebRtcWebhookService $webhookService,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly WebRtcSessionRepository $repository,
        private readonly JitsiService $jitsiService,
        private readonly WebRtcRoomValidator $validator
    ) {
    }

    /**
     * Issue a LiveKit token for the current session actor.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function issueToken(int $sessionId, Request $request): array
    {
        $validated = $this->validator->validateTokenRequest($request);
        $scope = $validated['scope'] ?? WebRtcRoomConstants::TOKEN_SCOPE_PARTICIPANT;

        return $this->tokenService->issueToken($sessionId, $this->resolveActor($request), $scope);
    }

    /**
     * End the WebRTC room for all participants.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function endForAll(int $sessionId, Request $request): array
    {
        return $this->lifecycleService->endRoomForAll($sessionId, $this->resolveActor($request));
    }

    /**
     * Issue a token for an API-authenticated user.
     *
     * @param int $sessionId
     * @param object $user
     * @param bool $isTeacher
     *
     * @return array
     */
    public function issueApiToken(int $sessionId, object $user, bool $isTeacher): array
    {
        $actor = [
            'role' => $isTeacher ? WebRtcRoomConstants::ROLE_TEACHER : WebRtcRoomConstants::ROLE_STUDENT,
            'key' => $isTeacher ? (string)$user->email : (string)($user->masv ?? $user->email),
            'name' => trim(($user->hodem ?? '') . ' ' . ($user->ten ?? $user->email)),
        ];

        return $this->tokenService->issueToken($sessionId, $actor);
    }

    /**
     * Build API join/token payload for a live session.
     *
     * @param int $sessionId
     * @param object $user
     * @param bool $isTeacher
     *
     * @return array
     */
    public function generateApiAccess(int $sessionId, object $user, bool $isTeacher): array
    {
        $session = $this->repository->findSessionContext($sessionId);

        if (!$session) {
            throw new RuntimeException('Buổi học không tồn tại');
        }

        $roomType = $session->room_type ?? $session->meeting_platform ?? '';

        if (MeetingPlatformConstants::JITSI === $roomType && $this->jitsiService->isConfigured()) {
            return $this->buildJitsiApiAccess($session, $user, $isTeacher);
        }

        if (!in_array($roomType, WebRtcRoomConstants::WEBRTC_ROOM_TYPES, true)) {
            throw new RuntimeException('Buổi học này không dùng WebRTC');
        }

        $tokenData = $this->issueApiToken($sessionId, $user, $isTeacher);

        return [
            'platform' => MeetingPlatformConstants::WEBRTC,
            'token' => $tokenData['token'],
            'ws_url' => $tokenData['ws_url'],
            'room_name' => $tokenData['room_name'],
            'identity' => $tokenData['identity'],
            'is_teacher' => in_array($tokenData['role'], WebRtcRoomConstants::MANAGER_ROLES, true),
            'ttl' => $tokenData['ttl'],
            'room_status' => $tokenData['room_status'],
            'session' => $tokenData['session'],
            'config' => [
                'enable_chat' => (bool)($session->enable_chat ?? true),
                'enable_screen_share' => (bool)($session->enable_screen_share ?? false),
                'enable_whiteboard' => (bool)($session->enable_whiteboard ?? false),
                'max_participants' => (int)($session->max_participants ?? 50),
            ],
        ];
    }

    /**
     * Verify and decode a LiveKit webhook request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function verifyWebhook(Request $request): array
    {
        return $this->webhookService->verifyAndDecode($request);
    }

    /**
     * Process room_finished webhook payload.
     *
     * @param array $payload
     *
     * @return bool
     */
    public function processRoomFinishedWebhook(array $payload): bool
    {
        $session = $this->webhookService->processRoomFinished($payload);

        if (!$session) {
            return false;
        }

        $this->onlineAttendanceService->finalizeSession($session);

        return true;
    }

    /**
     * Build Jitsi join payload for API clients.
     *
     * @param object $session
     * @param object $user
     * @param bool $isTeacher
     *
     * @return array
     */
    private function buildJitsiApiAccess(object $session, object $user, bool $isTeacher): array
    {
        $displayName = trim(($user->hodem ?? '') . ' ' . ($user->ten ?? $user->email));
        $joinInfo = $this->jitsiService->getJoinInfo(
            (int)($session->center_lhp_id ?? 0),
            (int)$session->id,
            $user->email,
            $displayName,
            $isTeacher
        );

        return [
            'platform' => MeetingPlatformConstants::JITSI,
            'jitsi_domain' => $this->jitsiService->getDomain(),
            'jitsi_jwt' => $joinInfo['jwt'],
            'jitsi_room' => $joinInfo['room_name'],
            'meeting_url' => $joinInfo['url'],
            'is_teacher' => $isTeacher,
            'session' => [
                'id' => $session->id,
                'class_name' => $session->ten_lop,
                'date' => $session->ngay_hoc,
                'start_time' => $session->gio_bat_dau,
                'end_time' => $session->gio_ket_thuc,
            ],
        ];
    }

    /**
     * Resolve the current web actor from session data.
     *
     * @param Request $request
     *
     * @return array
     */
    private function resolveActor(Request $request): array
    {
        if ($email = session('emailtrungtam') ?? session('emailadmin')) {
            return [
                'role' => WebRtcRoomConstants::ROLE_ADMIN,
                'key' => (string)$email,
                'name' => (string)(session('ten') ?? session('ho_ten') ?? $email),
            ];
        }

        if ($masv = session('masv')) {
            $name = DB::table('table_sinhvien')
                ->where('masv', $masv)
                ->selectRaw("TRIM(CONCAT(COALESCE(hodem,''), ' ', COALESCE(ten,''))) AS full_name")
                ->value('full_name');

            return [
                'role' => WebRtcRoomConstants::ROLE_STUDENT,
                'key' => (string)$masv,
                'name' => $name ?: (string)$masv,
            ];
        }

        if ($email = session('emailgv') ?? session('email')) {
            $gv = DB::table('table_giangvien')->where('email', $email)->first();

            return [
                'role' => WebRtcRoomConstants::ROLE_TEACHER,
                'key' => (string)$email,
                'name' => $gv
                    ? trim(($gv->chucdanh ?? '') . ' ' . ($gv->hodem ?? '') . ' ' . ($gv->ten ?? ''))
                    : (string)$email,
            ];
        }

        throw new AuthorizationException('Phiên đăng nhập không hợp lệ.');
    }
}

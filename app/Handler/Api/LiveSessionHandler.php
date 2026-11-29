<?php

namespace App\Handler\Api;

use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\WebRtcRoomConstants;
use App\Handler\BaseHandler;
use App\Handler\Center\WebRtcRoomHandler;
use App\Repository\Center\LiveSessionRepository;
use App\Repository\Center\ZoomAccountRepository;
use App\Services\BbbPrejoinService;
use App\Services\BbbService;
use App\Services\Center\CenterZoomRegistrantService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\JitsiService;
use App\Services\MeetingAccessService;
use App\Services\ZoomService;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LiveSessionHandler extends BaseHandler
{
    public function __construct(
        private readonly MeetingAccessService $meetingService,
        private readonly JitsiService $jitsiService,
        private readonly WebRtcRoomHandler $webRtcRoomHandler,
        private readonly BbbService $bbbService,
        private readonly ZoomService $zoomService,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly CenterZoomRegistrantService $zoomRegistrantService,
        private readonly BbbPrejoinService $prejoinService,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly LiveSessionRepository $repository
    ) {
    }

    /**
     * Get session detail and join info.
     *
     * @param object $user
     * @param int $sessionId
     *
     * @throws Exception
     *
     * @return array
     */
    public function getJoinSessionData(object $user, int $sessionId): array
    {
        $session = $this->repository->getSessionWithConfigById($sessionId);

        if (!$session) {
            throw new Exception('Buổi học không tồn tại', Response::HTTP_NOT_FOUND);
        }

        $role = $this->resolveParticipantRole($user);
        $this->ensureParticipantBelongsToClass($user, $session, $role);
        $isTeacher = CenterMeetingAccessConstants::ROLE_TEACHER === $role;
        $accessStatus = $this->meetingService->getAccessStatus($session, $role);
        $platform = $this->resolvePlatform($session);

        if (
            MeetingPlatformConstants::ZOOM === $platform
            && empty($session->meeting_url)
            && empty($session->link_meeting)
            && !empty($accessStatus['accessible'])
        ) {
            $session = $this->generateZoomLinkOnDemand($session);
        }

        $meetingUrl = !empty($accessStatus['accessible'])
            && MeetingPlatformConstants::BBB !== $platform
            ? $this->meetingService->getMeetingUrl($session, $session, $isTeacher, $role)
            : null;

        $meetingData = $this->buildBaseMeetingData($session, $platform, $meetingUrl);

        if (
            MeetingPlatformConstants::ZOOM === $platform
            && !empty($accessStatus['accessible'])
        ) {
            $meetingData = $this->resolveZoomParticipantMeeting($session, $user, $isTeacher, $meetingData);
        }

        if (empty($accessStatus['accessible'])) {
            return $this->buildJoinResponse($session, $meetingData, $accessStatus);
        }

        if (MeetingPlatformConstants::JITSI === $platform && $this->jitsiService->isConfigured()) {
            $meetingData = $this->resolveJitsiMeeting($session, $user, $isTeacher, $meetingData);
        }

        if (MeetingPlatformConstants::BBB === $platform) {
            if (!$this->bbbService->isConfigured()) {
                throw new Exception(
                    MeetingPlatformConstants::LABEL_BBB . ' chưa được cấu hình.',
                    Response::HTTP_SERVICE_UNAVAILABLE
                );
            }

            $meetingData = $this->resolveBbbPrejoin($session, $user, $role, $meetingData);
        }

        return $this->buildJoinResponse($session, $meetingData, $accessStatus);
    }

    /**
     * Record an authenticated participant joining a session.
     *
     * @param object $user
     * @param int $sessionId
     *
     * @return void
     */
    public function recordJoined(object $user, int $sessionId): void
    {
        $this->recordPresence($user, $sessionId, true);
    }

    /**
     * Record an authenticated participant leaving a session.
     *
     * @param object $user
     * @param int $sessionId
     *
     * @return void
     */
    public function recordLeft(object $user, int $sessionId): void
    {
        $this->recordPresence($user, $sessionId, false);
    }

    /**
     * Get recordings for a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getRecordings(int $classId): array
    {
        $recordings = $this->repository->getRecordingsByClassId($classId);

        return $recordings->map(fn ($r) => [
            'id' => $r->id,
            'date' => $r->ngay_hoc,
            'start_time' => $r->gio_bat_dau,
            'end_time' => $r->gio_ket_thuc,
            'recording_url' => $r->recording_url,
            'content' => $r->noi_dung_giang,
            'note' => $r->ghi_chu,
        ])->values()->toArray();
    }

    /**
     * Get a single session's recording.
     *
     * @param int $sessionId
     *
     * @throws Exception
     *
     * @return array
     */
    public function getRecordingBySession(int $sessionId): array
    {
        $recording = $this->repository->getRecordingBySessionId($sessionId);

        if (!$recording) {
            throw new Exception('Bản ghi không tồn tại', Response::HTTP_NOT_FOUND);
        }

        return [
            'id' => $recording->id,
            'class_id' => $recording->center_lhp_id,
            'date' => $recording->ngay_hoc,
            'start_time' => $recording->gio_bat_dau,
            'end_time' => $recording->gio_ket_thuc,
            'recording_url' => $recording->recording_url,
            'content' => $recording->noi_dung_giang,
            'note' => $recording->ghi_chu,
        ];
    }

    /**
     * Get today sessions for user.
     *
     * @param object $user
     *
     * @return array
     */
    public function getTodaySessions(object $user): array
    {
        $isTeacher = $user->currentAccessToken()->can('role:teacher');
        $today = now()->format('Y-m-d');

        if ($isTeacher) {
            $classIds = $this->repository->getTeacherClassIds($user->email);
        } else {
            $classIds = $this->repository->getStudentClassIds($user->masv);
        }

        if (empty($classIds)) {
            return [];
        }

        $sessions = $this->repository->getTodaySessionsByClassIds($classIds, $today);

        return $sessions->map(function ($s) use ($isTeacher) {
            $access = $this->meetingService->getAccessStatus($s, $isTeacher ? 'teacher' : 'student');

            if (
                MeetingPlatformConstants::ZOOM === $this->resolvePlatform($s)
                && empty($s->meeting_url)
                && empty($s->link_meeting)
                && !empty($access['accessible'])
            ) {
                $s = $this->generateZoomLinkOnDemand($s);
            }

            $meetingUrl = $this->meetingService->getMeetingUrl($s, $s, $isTeacher);

            return [
                'id' => $s->id,
                'class_name' => $s->ten_lop,
                'start_time' => $s->gio_bat_dau,
                'end_time' => $s->gio_ket_thuc,
                'platform' => $s->meeting_platform ?? $s->room_type ?? 'external',
                'meeting_url' => $meetingUrl,
                'access' => $access,
            ];
        })->values()->toArray();
    }

    /**
     * Generate token for session.
     *
     * @param object $user
     * @param int $sessionId
     *
     * @return array
     */
    public function generateToken(object $user, int $sessionId): array
    {
        $isTeacher = $user->currentAccessToken()->can('role:teacher');

        return $this->webRtcRoomHandler->generateApiAccess($sessionId, $user, $isTeacher);
    }

    /**
     * Get classroom config by session ID.
     *
     * @param object $user
     * @param int $sessionId
     *
     * @throws Exception
     *
     * @return array
     */
    public function getClassroomConfig(object $user, int $sessionId): array
    {
        $session = $this->repository->getSessionWithConfigById($sessionId);

        if (!$session) {
            throw new Exception('Buổi học không tồn tại', Response::HTTP_NOT_FOUND);
        }

        $isTeacher = $user->currentAccessToken()->can('role:teacher');
        $platform = $session->room_type ?? $session->meeting_platform ?? 'external';
        $accessStatus = $this->meetingService->getAccessStatus($session, $isTeacher ? 'teacher' : 'student');
        $isLiveKit = in_array($platform, WebRtcRoomConstants::WEBRTC_ROOM_TYPES, true);

        return [
            'session' => [
                'id' => $session->id,
                'class_name' => $session->ten_lop,
                'date' => $session->ngay_hoc,
                'start_time' => $session->gio_bat_dau,
                'end_time' => $session->gio_ket_thuc,
            ],
            'platform' => $platform,
            'is_teacher' => $isTeacher,
            'access' => $accessStatus,
            'requires_camera' => $isLiveKit,
            'requires_microphone' => $isLiveKit,
            'requires_speaker' => true,
            'meeting_url' => $this->meetingService->getMeetingUrl($session, $session, $isTeacher),
            'config' => [
                'enable_chat' => (bool)($session->enable_chat ?? true),
                'enable_screen_share' => (bool)($session->enable_screen_share ?? false),
                'enable_whiteboard' => (bool)($session->enable_whiteboard ?? false),
                'max_participants' => (int)($session->max_participants ?? 50),
            ],
        ];
    }

    /**
     * Upload session recording.
     *
     * @param object $user
     * @param int $sessionId
     * @param string $recordingUrl
     *
     * @throws AuthorizationException
     * @throws Exception
     *
     * @return void
     */
    public function uploadRecording(object $user, int $sessionId, string $recordingUrl): void
    {
        if (!$user->currentAccessToken()->can('role:teacher')) {
            throw new AuthorizationException('Chỉ giảng viên mới được upload recording');
        }

        $session = $this->repository->getSessionById($sessionId);

        if (!$session) {
            throw new Exception('Buổi học không tồn tại', Response::HTTP_NOT_FOUND);
        }

        $this->repository->updateRecordingUrl($sessionId, $recordingUrl);
    }

    /**
     * Record one authenticated participant presence transition.
     *
     * @param object $user
     * @param int $sessionId
     * @param bool $joined
     *
     * @throws AuthorizationException|Exception
     *
     * @return void
     */
    private function recordPresence(object $user, int $sessionId, bool $joined): void
    {
        $session = $this->repository->getSessionWithConfigById($sessionId);

        if (!$session) {
            throw new Exception('Buổi học không tồn tại', Response::HTTP_NOT_FOUND);
        }

        $isTeacher = $user->currentAccessToken()->can('role:teacher');
        $role = $isTeacher ? 'teacher' : 'student';

        if ($joined && !$this->meetingService->isAccessible($session, $role)) {
            throw new AuthorizationException('Buổi học chưa mở hoặc đã kết thúc.');
        }

        $email = strtolower(trim((string)($user->email ?? '')));
        $studentCode = trim((string)($user->masv ?? ''));
        $isAssigned = $isTeacher
            ? $this->repository->isTeacherAssignedToClass((int)$session->center_lhp_id, $email)
            : $this->repository->isStudentEnrolledInClass((int)$session->center_lhp_id, $studentCode);

        if (!$isAssigned) {
            throw new AuthorizationException('Bạn không thuộc lớp học này.');
        }

        if (MeetingPlatformConstants::BBB === $this->resolvePlatform($session)) {
            return;
        }

        $participant = [
            'participant_id' => $isTeacher ? $email : $studentCode,
            'email' => '' !== $email ? $email : null,
            'user_name' => trim((string)($user->hodem ?? '') . ' ' . (string)($user->ten ?? '')),
        ];

        if ($joined) {
            $this->onlineAttendanceService->recordJoin($session, $participant);

            return;
        }

        $this->onlineAttendanceService->recordLeave($session, $participant);
    }

    /**
     * Build base meeting data array.
     *
     * @param object $session
     * @param string $platform
     * @param string|null $meetingUrl
     *
     * @return array
     */
    private function buildBaseMeetingData(object $session, string $platform, ?string $meetingUrl): array
    {
        return [
            'platform' => $platform,
            'join_mode' => MeetingPlatformConstants::BBB === $platform
                ? CenterMeetingAccessConstants::JOIN_MODE_EXTERNAL_URL
                : null,
            'meeting_url' => $meetingUrl,
            'room_name' => $session->room_name,
            'enable_chat' => (bool)($session->enable_chat ?? true),
            'enable_screen_share' => (bool)($session->enable_screen_share ?? false),
            'enable_whiteboard' => (bool)($session->enable_whiteboard ?? false),
        ];
    }

    /**
     * Resolve Jitsi meeting data.
     *
     * @param object $session
     * @param object $user
     * @param bool $isTeacher
     * @param array $meetingData
     *
     * @return array
     */
    private function resolveJitsiMeeting(object $session, object $user, bool $isTeacher, array $meetingData): array
    {
        $classId = $session->center_lhp_id ?? 0;
        $displayName = trim(($user->hodem ?? '') . ' ' . ($user->ten ?? $user->email));

        $permsJson = $isTeacher ? ($session->jitsi_teacher_perms ?? null) : ($session->jitsi_student_perms ?? null);
        $resolvedPerms = JitsiService::resolvePermissions($permsJson, $isTeacher);

        $joinInfo = $this->jitsiService->getJoinInfo(
            $classId,
            $session->id,
            $user->email,
            $displayName,
            $isTeacher,
            $session->ten_lop ?? '',
            $resolvedPerms
        );

        $meetingData['jitsi_domain'] = $this->jitsiService->getDomain();
        $meetingData['jitsi_jwt'] = $joinInfo['jwt'];
        $meetingData['jitsi_room'] = $joinInfo['room_name'];
        $meetingData['meeting_url'] = $joinInfo['url'];
        $meetingData['permissions'] = $joinInfo['permissions'];

        return $meetingData;
    }

    /**
     * Resolve a BBB prejoin URL without creating or joining a meeting.
     *
     * @param object $session
     * @param object $user
     * @param string $role
     * @param array $meetingData
     *
     * @return array
     */
    private function resolveBbbPrejoin(
        object $session,
        object $user,
        string $role,
        array $meetingData
    ): array {
        $email = trim((string)($user->email ?? ''));
        $displayName = trim(
            (string)($user->hodem ?? '') . ' '
            . (string)($user->ten ?? '')
        );
        $participantId = CenterMeetingAccessConstants::ROLE_TEACHER === $role
            ? $email
            : trim((string)($user->masv ?? ''));

        if ('' === $displayName) {
            $displayName = '' !== $email ? $email : $participantId;
        }

        $prejoinUrl = $this->prejoinService->issue($session, [
            'role' => $role,
            'id' => $participantId,
            'name' => $displayName,
            'email' => $email,
        ]);
        $meetingData['prejoin_url'] = $prejoinUrl;
        $meetingData['meeting_url'] = $prejoinUrl;

        return $meetingData;
    }

    /**
     * Resolve the authenticated mobile participant role.
     *
     * @param object $user
     *
     * @throws Exception
     *
     * @return string
     */
    private function resolveParticipantRole(object $user): string
    {
        $token = $user->currentAccessToken();

        if ($token?->can('role:teacher')) {
            return CenterMeetingAccessConstants::ROLE_TEACHER;
        }

        if ($token?->can('role:student')) {
            return CenterMeetingAccessConstants::ROLE_STUDENT;
        }

        throw new Exception('Bạn không có quyền vào buổi học này.', Response::HTTP_FORBIDDEN);
    }

    /**
     * Ensure the participant is assigned to the session class.
     *
     * @param object $user
     * @param object $session
     * @param string $role
     *
     * @throws Exception
     *
     * @return void
     */
    private function ensureParticipantBelongsToClass(object $user, object $session, string $role): void
    {
        $classId = (int)$session->center_lhp_id;
        $isAssigned = CenterMeetingAccessConstants::ROLE_TEACHER === $role
            ? $this->repository->isTeacherAssignedToClass($classId, (string)($user->email ?? ''))
            : $this->repository->isStudentEnrolledInClass($classId, (string)($user->masv ?? ''));

        if (!$isAssigned) {
            throw new Exception('Bạn không thuộc lớp học này.', Response::HTTP_FORBIDDEN);
        }
    }

    /**
     * Generate a missing Zoom link while an app user is joining the session.
     *
     * @param object $session
     *
     * @return object
     */
    private function generateZoomLinkOnDemand(object $session): object
    {
        $sessionId = (int)$session->id;

        try {
            $this->zoomService->generateLinkForSession($session);
        } catch (Throwable $e) {
            Log::error('Zoom: API on-demand session link generation failed', [
                'session_id' => $sessionId,
                'message' => $e->getMessage(),
            ]);
        }

        return $this->repository->getSessionWithConfigById($sessionId) ?? $session;
    }

    /**
     * Resolve a Zoom URL that can be opened directly by the mobile app.
     *
     * @param object $session
     * @param object $user
     * @param bool $isTeacher
     * @param array $meetingData
     *
     * @return array
     */
    private function resolveZoomParticipantMeeting(
        object $session,
        object $user,
        bool $isTeacher,
        array $meetingData
    ): array {
        if (empty($session->zoom_meeting_id)) {
            $meetingData['meeting_url'] = $session->link_meeting ?? $session->meeting_url ?? null;

            return $meetingData;
        }

        if (!$isTeacher) {
            $joinInfo = $this->zoomRegistrantService->resolveStudentJoinUrl(
                $session,
                (string)($user->masv ?? '')
            );

            $meetingData['meeting_url'] = ($joinInfo['ok'] ?? false)
                ? ($joinInfo['url'] ?? null)
                : null;
            $meetingData['meeting_error'] = $joinInfo['error'] ?? null;

            return $meetingData;
        }

        $account = empty($session->zoom_account_id)
            ? null
            : $this->zoomAccountRepository->findActive((int)$session->zoom_account_id);

        if (!empty($session->zoom_account_id) && !$account) {
            $meetingData['meeting_url'] = null;
            $meetingData['meeting_error'] = 'Tài khoản Zoom của buổi học không còn hoạt động.';

            return $meetingData;
        }

        $meetingData['meeting_url'] = $this->zoomService->getStartUrl(
            (string)$session->zoom_meeting_id,
            $account
        );
        $meetingData['meeting_error'] = empty($meetingData['meeting_url'])
            ? 'Không lấy được link vào lớp Zoom.'
            : null;

        return $meetingData;
    }

    /**
     * Build the mobile join response contract.
     *
     * @param object $session
     * @param array $meetingData
     * @param array $accessStatus
     *
     * @return array
     */
    private function buildJoinResponse(object $session, array $meetingData, array $accessStatus): array
    {
        $response = [
            'session' => [
                'id' => $session->id,
                'class_id' => (int)$session->center_lhp_id,
                'class_name' => $session->ten_lop,
                'date' => $session->ngay_hoc,
                'start_time' => $session->gio_bat_dau,
                'end_time' => $session->gio_ket_thuc,
                'note' => $session->ghi_chu,
                'content' => $session->noi_dung_giang,
                'status' => $session->trang_thai,
            ],
            'meeting' => $meetingData,
            'access' => $accessStatus,
        ];

        if (!empty($meetingData['prejoin_url'])) {
            $response['prejoin_url'] = $meetingData['prejoin_url'];
            $response['join_url'] = $meetingData['prejoin_url'];
        }

        return $response;
    }

    /**
     * Resolve the effective meeting platform.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolvePlatform(object $session): string
    {
        $platform = trim((string)($session->meeting_platform ?? ''));

        if ('' !== $platform) {
            return $platform;
        }

        $roomType = trim((string)($session->room_type ?? ''));

        return '' !== $roomType ? $roomType : MeetingPlatformConstants::EXTERNAL;
    }
}

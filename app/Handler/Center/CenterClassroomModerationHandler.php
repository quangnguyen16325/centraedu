<?php

namespace App\Handler\Center;

use App\Constants\CenterClassroomModerationConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Services\Center\CenterClassroomModerationService;
use App\Services\LiveKitService;
use App\Validators\Request\CenterClassroomModerationValidator;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use RuntimeException;

class CenterClassroomModerationHandler
{
    /**
     * Initialize classroom moderation dependencies.
     *
     * @param CenterClassroomModerationService $service
     * @param CenterClassroomModerationValidator $validator
     * @param LiveKitService $liveKitService
     *
     * @return void
     */
    public function __construct(
        private readonly CenterClassroomModerationService $service,
        private readonly CenterClassroomModerationValidator $validator,
        private readonly LiveKitService $liveKitService
    ) {
    }

    /**
     * Get classroom moderation bootstrap state.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function getState(int $sessionId, Request $request): array
    {
        return $this->service->getState($sessionId, $this->actor($request));
    }

    /**
     * Get actor media access for LiveKit token generation.
     *
     * @param int $sessionId
     * @param string $role
     * @param string $identity
     *
     * @return array
     */
    public function getMediaAccess(int $sessionId, string $role, string $identity): array
    {
        return $this->service->getMediaAccess($sessionId, [
            'role' => $role,
            'key' => $identity,
        ]);
    }

    /**
     * Build an Admin LiveKit connection.
     *
     * @param int $sessionId
     * @param string $roomName
     * @param string $identity
     * @param string $name
     * @param string|null $providedToken
     *
     * @return array
     */
    public function createAdminParticipantConnection(
        int $sessionId,
        string $roomName,
        string $identity,
        string $name,
        ?string $providedToken = null
    ): array {
        return $this->createParticipantConnection(
            $sessionId,
            $roomName,
            $identity,
            $name,
            CenterClassroomWorkspaceConstants::ROLE_ADMIN,
            true,
            $providedToken
        );
    }

    /**
     * Build a teacher or recorder LiveKit connection.
     *
     * @param int $sessionId
     * @param string $roomName
     * @param string $identity
     * @param string $name
     * @param string|null $providedToken
     * @param string|null $providedToken
     * @param bool $recordingMode
     *
     * @return array
     */
    public function createTeacherParticipantConnection(
        int $sessionId,
        string $roomName,
        string $identity,
        string $name,
        ?string $providedToken,
        bool $recordingMode
    ): array {
        if (!$this->liveKitService->isConfigured()) {
            return $this->emptyParticipantConnection(true, !$recordingMode);
        }

        if ($providedToken) {
            return array_merge($this->emptyParticipantConnection(true, !$recordingMode), [
                'token' => $providedToken,
                'ws_url' => $this->liveKitService->getWsUrl(),
                'configured' => true,
            ]);
        }

        return $this->createParticipantConnection(
            $sessionId,
            $roomName,
            $identity,
            $name,
            CenterClassroomWorkspaceConstants::ROLE_TEACHER,
            !$recordingMode
        );
    }

    /**
     * Build a student LiveKit connection.
     *
     * @param int $sessionId
     * @param string $roomName
     * @param string $identity
     * @param string $name
     *
     * @return array
     */
    public function createStudentParticipantConnection(
        int $sessionId,
        string $roomName,
        string $identity,
        string $name,
        ?string $providedToken = null
    ): array {
        return $this->createParticipantConnection(
            $sessionId,
            $roomName,
            $identity,
            $name,
            CenterClassroomWorkspaceConstants::ROLE_STUDENT,
            false,
            $providedToken
        );
    }

    /**
     * Build recording state for the classroom view.
     *
     * @param object|null $recording
     * @param bool $enabled
     * @param bool $autoRecord
     *
     * @return array
     */
    public function getRecordingViewState(
        ?object $recording,
        bool $enabled,
        bool $autoRecord = false
    ): array {
        $state = [
            'is_recording_before_join' => false,
            'recording_started_at' => null,
            'auto_record' => $autoRecord,
        ];

        if (!$enabled || !$recording || 'recording' !== $recording->status) {
            return $state;
        }

        $state['is_recording_before_join'] = true;
        $state['recording_started_at'] = Carbon::parse($recording->started_at)->getTimestampMs();

        return $state;
    }

    /**
     * Get shared moderation values for the classroom client.
     *
     * @return array
     */
    public function getClientConfig(): array
    {
        return [
            'topic' => CenterClassroomModerationConstants::TOPIC,
            'schema_version' => CenterClassroomModerationConstants::SCHEMA_VERSION,
            'media' => [
                'microphone' => CenterClassroomModerationConstants::MEDIA_MICROPHONE,
                'camera' => CenterClassroomModerationConstants::MEDIA_CAMERA,
                'screen_share' => CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE,
                'screen_share_audio' => CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE_AUDIO,
            ],
            'permissions' => [
                'annotation' => CenterClassroomModerationConstants::PERMISSION_ANNOTATION,
            ],
            'events' => [
                'command' => CenterClassroomModerationConstants::EVENT_COMMAND,
                'state_updated' => CenterClassroomModerationConstants::EVENT_STATE_UPDATED,
                'screen_share_updated' => CenterClassroomModerationConstants::EVENT_SCREEN_SHARE_UPDATED,
                'lower_all_hands' => CenterClassroomModerationConstants::EVENT_LOWER_ALL_HANDS,
            ],
            'actions' => [
                'stop' => CenterClassroomModerationConstants::ACTION_STOP,
                'restrict' => CenterClassroomModerationConstants::ACTION_RESTRICT,
                'kick' => CenterClassroomModerationConstants::ACTION_KICK,
            ],
            'roles' => [
                'admin' => CenterClassroomWorkspaceConstants::ROLE_ADMIN,
                'teacher' => CenterClassroomWorkspaceConstants::ROLE_TEACHER,
                'student' => CenterClassroomWorkspaceConstants::ROLE_STUDENT,
            ],
        ];
    }

    /**
     * Stop a participant media source.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function stopMedia(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateStop($request);
        $actor = $this->actor($request);
        $session = $this->service->authorizeModeration($sessionId, $data['identity'], $actor);
        $trackSids = $data['track_sids'] ?? [];
        $this->sendEvent($session, [
            'type' => CenterClassroomModerationConstants::EVENT_COMMAND,
            'action' => CenterClassroomModerationConstants::ACTION_STOP,
            'source' => $data['source'],
            'target_identity' => $data['identity'],
        ], [$data['identity']]);
        $liveKitResult = empty($trackSids)
            ? ['ok' => true, 'error' => null]
            : $this->liveKitService->muteParticipantTracks(
                $this->roomName($session),
                $data['identity'],
                $trackSids
            );

        if (CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE === $data['source']) {
            $state = $this->service->getMediaAccess(
                $sessionId,
                ['role' => CenterClassroomWorkspaceConstants::ROLE_STUDENT, 'key' => $data['identity']]
            );
            $this->liveKitService->updateParticipantPublishSources(
                $this->roomName($session),
                $data['identity'],
                $state['allowed_sources']
            );
            $this->service->forceReleaseScreenShare($sessionId, $data['identity'], $actor);
        }

        return [
            'ok' => $liveKitResult['ok'],
            'error' => $liveKitResult['error'],
        ];
    }

    /**
     * Update a participant media restriction.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function updateRestriction(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateRestriction($request);
        $actor = $this->actor($request);
        $result = $this->service->updateRestriction(
            $sessionId,
            $data['identity'],
            $data['source'],
            (bool)$data['blocked'],
            $actor
        );

        if ((bool)$result['state'][CenterClassroomModerationConstants::RESTRICTION_STATE_KEYS[$data['source']]]) {
            $this->sendEvent($result['session'], [
                'type' => CenterClassroomModerationConstants::EVENT_COMMAND,
                'action' => CenterClassroomModerationConstants::ACTION_RESTRICT,
                'source' => $data['source'],
                'target_identity' => $data['identity'],
            ], [$data['identity']]);
        }

        $liveKitResult = ['ok' => true, 'error' => null];

        if (
            !in_array(
                $data['source'],
                CenterClassroomModerationConstants::NON_MEDIA_RESTRICTION_SOURCES,
                true
            )
        ) {
            $roomName = $this->roomName($result['session']);
            $liveKitResult = $this->liveKitService->updateParticipantPublishSources(
                $roomName,
                $data['identity'],
                $result['allowed_sources']
            );
            $currentAccess = $this->service->getMediaAccess($sessionId, [
                'role' => CenterClassroomWorkspaceConstants::ROLE_STUDENT,
                'key' => $data['identity'],
            ]);

            if ((int)$currentAccess['state']['revision'] !== (int)$result['state']['revision']) {
                $liveKitResult = $this->liveKitService->updateParticipantPublishSources(
                    $roomName,
                    $data['identity'],
                    $currentAccess['allowed_sources']
                );
                $result['state'] = $currentAccess['state'];
            }
        }

        if (
            CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE === $data['source']
            && (bool)$result['state']['screen_share_blocked']
            && $liveKitResult['ok']
        ) {
            $this->service->forceReleaseScreenShare($sessionId, $data['identity'], $actor);
        }

        $this->sendEvent($result['session'], [
            'type' => CenterClassroomModerationConstants::EVENT_STATE_UPDATED,
            'target_identity' => $data['identity'],
            'state' => $result['state'],
        ]);

        return [
            'ok' => true,
            'state' => $result['state'],
            'livekit_synced' => $liveKitResult['ok'],
            'livekit_error' => $liveKitResult['error'],
        ];
    }

    /**
     * Remove a participant from the current room connection.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function kickParticipant(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateKick($request);
        $actor = $this->actor($request);
        $session = $this->service->authorizeModeration($sessionId, $data['identity'], $actor);
        $this->sendEvent($session, [
            'type' => CenterClassroomModerationConstants::EVENT_COMMAND,
            'action' => CenterClassroomModerationConstants::ACTION_KICK,
            'target_identity' => $data['identity'],
        ], [$data['identity']]);
        $result = $this->liveKitService->removeRoomParticipant(
            $this->roomName($session),
            $data['identity']
        );

        if ($result['ok']) {
            $this->service->forceReleaseScreenShare($sessionId, $data['identity'], $actor);
        }

        return $result;
    }

    /**
     * Acquire exclusive screen-share ownership.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function acquireScreenShare(int $sessionId, Request $request): array
    {
        $actor = $this->actor($request);
        $result = $this->service->acquireScreenShare($sessionId, $actor);

        if (!$result['acquired']) {
            return [
                'ok' => false,
                'reason' => CenterClassroomModerationConstants::REASON_SCREEN_SHARE_BUSY,
                'screen_share' => $result['screen_share'],
            ];
        }

        $liveKitResult = $this->liveKitService->updateParticipantPublishSources(
            $this->roomName($result['session']),
            $actor['key'],
            $result['allowed_sources']
        );

        if (!$liveKitResult['ok']) {
            $this->service->releaseScreenShare($sessionId, $result['lease_token'], $actor);

            throw new RuntimeException('Không thể cấp quyền chia sẻ màn hình.');
        }

        $currentAccess = $this->service->getMediaAccess($sessionId, $actor);

        if (!$this->service->canShareScreen($actor, $currentAccess['state'])) {
            $this->liveKitService->updateParticipantPublishSources(
                $this->roomName($result['session']),
                $actor['key'],
                $currentAccess['allowed_sources']
            );
            $this->service->releaseScreenShare($sessionId, $result['lease_token'], $actor);

            throw new AuthorizationException('Bạn đang bị giới hạn quyền chia sẻ màn hình.');
        }

        $this->sendEvent($result['session'], [
            'type' => CenterClassroomModerationConstants::EVENT_SCREEN_SHARE_UPDATED,
            'screen_share' => $result['screen_share'],
        ]);

        return [
            'ok' => true,
            'lease_token' => $result['lease_token'],
            'screen_share' => $result['screen_share'],
        ];
    }

    /**
     * Renew exclusive screen-share ownership.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function renewScreenShare(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateLease($request);
        $result = $this->service->renewScreenShare(
            $sessionId,
            $data['lease_token'],
            $this->actor($request)
        );

        return ['ok' => $result['renewed'], 'screen_share' => $result['screen_share']];
    }

    /**
     * Release exclusive screen-share ownership.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function releaseScreenShare(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateLease($request);
        $actor = $this->actor($request);
        $mediaAccess = $this->service->getMediaAccess($sessionId, $actor);
        $state = $this->service->getState($sessionId, $actor);
        $roomName = $this->roomName($this->service->getSessionContext($sessionId, $actor));
        $liveKitResult = $this->liveKitService->updateParticipantPublishSources(
            $roomName,
            $actor['key'],
            $mediaAccess['allowed_sources']
        );

        if (!$liveKitResult['ok']) {
            return ['ok' => false, 'screen_share' => $state['screen_share']];
        }

        $result = $this->service->releaseScreenShare($sessionId, $data['lease_token'], $actor);
        $this->sendEventByRoom($roomName, $sessionId, [
            'type' => CenterClassroomModerationConstants::EVENT_SCREEN_SHARE_UPDATED,
            'screen_share' => $result['screen_share'],
        ]);

        return ['ok' => $result['released'], 'screen_share' => $result['screen_share']];
    }

    /**
     * Release screen sharing after a LiveKit participant leaves.
     *
     * @param string|null $roomName
     * @param string|null $identity
     *
     * @return void
     */
    public function releaseScreenShareAfterLeave(?string $roomName, ?string $identity): void
    {
        if (!$roomName || !$identity) {
            return;
        }

        $this->service->releaseScreenShareAfterLeave($roomName, $identity);
    }

    /**
     * Resolve the authenticated actor from a server-controlled route role.
     *
     * @param Request $request
     *
     * @return array
     */
    private function actor(Request $request): array
    {
        $role = (string)$request->route('moderation_role');
        $key = match ($role) {
            CenterClassroomWorkspaceConstants::ROLE_ADMIN => session('emailtrungtam')
                ?? session('emailadmin')
                ?? session('email'),
            CenterClassroomWorkspaceConstants::ROLE_TEACHER => session('emailgv')
                ?? session('email'),
            CenterClassroomWorkspaceConstants::ROLE_STUDENT => session('masv'),
            default => null,
        };

        if (!$key) {
            throw new AuthorizationException('Phiên đăng nhập không hợp lệ.');
        }

        return ['role' => $role, 'key' => (string)$key];
    }

    /**
     * Require a configured LiveKit room name.
     *
     * @param object $session
     *
     * @return string
     */
    private function roomName(object $session): string
    {
        $roomName = trim((string)($session->room_name ?? ''));

        if ('' === $roomName) {
            throw new RuntimeException('Phòng LiveKit chưa được cấu hình.');
        }

        return $roomName;
    }

    /**
     * Send a server-authenticated moderation event.
     *
     * @param object $session
     * @param array $payload
     * @param array $identities
     *
     * @return void
     */
    private function sendEvent(object $session, array $payload, array $identities = []): void
    {
        $this->sendEventByRoom($this->roomName($session), (int)$session->id, $payload, $identities);
    }

    /**
     * Send a moderation event using a known room name.
     *
     * @param string $roomName
     * @param int $sessionId
     * @param array $payload
     * @param array $identities
     *
     * @return void
     */
    private function sendEventByRoom(
        string $roomName,
        int $sessionId,
        array $payload,
        array $identities = []
    ): void {
        $this->liveKitService->sendRoomData($roomName, array_merge($payload, [
            'schema_version' => CenterClassroomModerationConstants::SCHEMA_VERSION,
            'session_id' => $sessionId,
        ]), $identities, CenterClassroomModerationConstants::TOPIC);
    }

    /**
     * Build a restricted LiveKit connection for a classroom participant.
     *
     * @param int $sessionId
     * @param string $roomName
     * @param string $identity
     * @param string $name
     * @param string $role
     * @param bool $canModerate
     * @param string|null $providedToken
     *
     * @return array
     */
    private function createParticipantConnection(
        int $sessionId,
        string $roomName,
        string $identity,
        string $name,
        string $role,
        bool $canModerate,
        ?string $providedToken = null
    ): array {
        if (!$this->liveKitService->isConfigured()) {
            return $this->emptyParticipantConnection(
                CenterClassroomWorkspaceConstants::ROLE_STUDENT !== $role,
                $canModerate
            );
        }

        $mediaAccess = $this->getMediaAccess($sessionId, $role, $identity);
        $isTeacher = CenterClassroomWorkspaceConstants::ROLE_STUDENT !== $role;
        $token = $providedToken ?: $this->liveKitService->generateToken(
            $roomName,
            $identity,
            $name,
            true,
            json_encode([
                'isTeacher' => $isTeacher,
                'canModerate' => $canModerate,
                'role' => $role,
            ]),
            publishSources: $mediaAccess['allowed_sources']
        );

        return [
            'token' => $token,
            'ws_url' => $this->liveKitService->getWsUrl(),
            'media_access' => $mediaAccess,
            'client_config' => $this->getClientConfig(),
            'is_teacher' => $isTeacher,
            'can_moderate' => $canModerate,
            'configured' => true,
        ];
    }

    /**
     * Build an empty participant connection.
     *
     * @param bool $isTeacher
     * @param bool $canModerate
     *
     * @return array
     */
    private function emptyParticipantConnection(bool $isTeacher, bool $canModerate): array
    {
        return [
            'token' => '',
            'ws_url' => '',
            'media_access' => null,
            'client_config' => $this->getClientConfig(),
            'is_teacher' => $isTeacher,
            'can_moderate' => $canModerate,
            'configured' => false,
        ];
    }
}

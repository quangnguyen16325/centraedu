<?php

namespace App\Services\Center;

use App\Constants\CenterClassroomModerationConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassroomModerationRepository;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;

class CenterClassroomModerationService
{
    /**
     * Initialize classroom moderation dependencies.
     *
     * @param CenterClassroomModerationRepository $repository
     * @param CenterClassroomWorkspaceRepository $workspaceRepository
     *
     * @return void
     */
    public function __construct(
        private readonly CenterClassroomModerationRepository $repository,
        private readonly CenterClassroomWorkspaceRepository $workspaceRepository
    ) {
    }

    /**
     * Get moderation state visible to an actor.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return array
     */
    public function getState(int $sessionId, array $actor): array
    {
        $session = $this->authorizeSession($sessionId, $actor);
        $canModerate = $this->canModerate($actor);
        $selfState = $canModerate
            ? $this->repository->getParticipantState($sessionId, $actor['key'])
            : $this->repository->getOrCreateParticipantState($sessionId, $actor['key']);
        $sessionStates = $this->repository->getSessionParticipantStates($sessionId);
        $states = $canModerate
            ? $sessionStates
            : collect([$selfState]);

        return [
            'session_id' => $sessionId,
            'identity' => $actor['key'],
            'role' => $actor['role'],
            'can_moderate' => $canModerate,
            'participants' => $states
                ->mapWithKeys(fn (object $state): array => [
                    $state->participant_identity => $this->serializeParticipantState($state),
                ])
                ->all(),
            'annotation_permissions' => $sessionStates
                ->mapWithKeys(fn (object $state): array => [
                    $state->participant_identity => !(bool)$state->annotation_blocked,
                ])
                ->all(),
            'self' => $this->serializeParticipantState(
                $selfState,
                $actor['key']
            ),
            'screen_share' => $this->serializeScreenShareState(
                $this->repository->getScreenShareState($this->roomName($session))
            ),
            'screen_share_heartbeat_seconds' => CenterClassroomModerationConstants::SCREEN_SHARE_HEARTBEAT_SECONDS,
        ];
    }

    /**
     * Get an authorized WebRTC session context.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return object
     */
    public function getSessionContext(int $sessionId, array $actor): object
    {
        return $this->authorizeSession($sessionId, $actor);
    }

    /**
     * Get persisted media access for token generation.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return array
     */
    public function getMediaAccess(int $sessionId, array $actor): array
    {
        $this->authorizeSession($sessionId, $actor);

        if ($this->canModerate($actor)) {
            return [
                'allowed_sources' => [
                    CenterClassroomModerationConstants::MEDIA_MICROPHONE,
                    CenterClassroomModerationConstants::MEDIA_CAMERA,
                ],
                'state' => $this->serializeParticipantState(null, $actor['key']),
            ];
        }

        $state = $this->repository->getOrCreateParticipantState($sessionId, $actor['key']);

        return [
            'allowed_sources' => $this->allowedSources($state),
            'state' => $this->serializeParticipantState($state, $actor['key']),
        ];
    }

    /**
     * Check whether an actor may currently share a screen.
     *
     * @param array $actor
     * @param array $state
     *
     * @return bool
     */
    public function canShareScreen(array $actor, array $state): bool
    {
        return $this->canModerate($actor) || !(bool)$state['screen_share_blocked'];
    }

    /**
     * Require moderation access and return the session context.
     *
     * @param int $sessionId
     * @param string $targetIdentity
     * @param array $actor
     *
     * @return object
     */
    public function authorizeModeration(int $sessionId, string $targetIdentity, array $actor): object
    {
        $session = $this->authorizeSession($sessionId, $actor);

        if (!$this->canModerate($actor)) {
            throw new AuthorizationException('Bạn không có quyền quản lý người tham gia.');
        }

        if (!$this->workspaceRepository->studentCanAccess($session->center_lhp_id, $targetIdentity)) {
            throw new AuthorizationException('Chỉ có thể quản lý học viên thuộc lớp này.');
        }

        return $session;
    }

    /**
     * Persist one participant media restriction.
     *
     * @param int $sessionId
     * @param string $targetIdentity
     * @param string $source
     * @param bool $blocked
     * @param array $actor
     *
     * @return array
     */
    public function updateRestriction(
        int $sessionId,
        string $targetIdentity,
        string $source,
        bool $blocked,
        array $actor
    ): array {
        $session = $this->authorizeModeration($sessionId, $targetIdentity, $actor);
        $column = CenterClassroomModerationConstants::RESTRICTION_COLUMNS[$source];
        $state = $this->repository->updateParticipantRestriction(
            $sessionId,
            $targetIdentity,
            $column,
            $blocked,
            $actor['key']
        );

        return [
            'session' => $session,
            'state' => $this->serializeParticipantState($state),
            'allowed_sources' => $this->allowedSources($state),
        ];
    }

    /**
     * Acquire screen-share ownership for an actor.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return array
     */
    public function acquireScreenShare(int $sessionId, array $actor): array
    {
        $session = $this->authorizeSession($sessionId, $actor);
        $state = $this->canModerate($actor)
            ? $this->repository->getParticipantState($sessionId, $actor['key'])
            : $this->repository->getOrCreateParticipantState($sessionId, $actor['key']);

        if (!$this->canModerate($actor) && (bool)($state->screen_share_blocked ?? false)) {
            throw new AuthorizationException('Bạn đang bị giới hạn quyền chia sẻ màn hình.');
        }

        $result = $this->repository->acquireScreenShare(
            $sessionId,
            $this->roomName($session),
            $actor['key'],
            Str::random(64),
            now()->addSeconds(CenterClassroomModerationConstants::SCREEN_SHARE_LEASE_SECONDS)
        );

        return [
            'session' => $session,
            'acquired' => $result['acquired'],
            'lease_token' => $result['acquired'] ? $result['state']->lease_token : null,
            'screen_share' => $this->serializeScreenShareState($result['state']),
            'allowed_sources' => $result['acquired']
                ? $this->allowedSources($state, true)
                : $this->allowedSources($state),
        ];
    }

    /**
     * Renew an actor's screen-share lease.
     *
     * @param int $sessionId
     * @param string $leaseToken
     * @param array $actor
     *
     * @return array
     */
    public function renewScreenShare(int $sessionId, string $leaseToken, array $actor): array
    {
        $session = $this->authorizeSession($sessionId, $actor);
        $state = $this->repository->renewScreenShare(
            $this->roomName($session),
            $actor['key'],
            $leaseToken,
            now()->addSeconds(CenterClassroomModerationConstants::SCREEN_SHARE_LEASE_SECONDS)
        );

        return [
            'session' => $session,
            'renewed' => null !== $state,
            'screen_share' => $this->serializeScreenShareState($state),
        ];
    }

    /**
     * Release an actor's screen-share lease.
     *
     * @param int $sessionId
     * @param string $leaseToken
     * @param array $actor
     *
     * @return array
     */
    public function releaseScreenShare(int $sessionId, string $leaseToken, array $actor): array
    {
        $session = $this->authorizeSession($sessionId, $actor);
        $state = $this->repository->releaseScreenShare(
            $this->roomName($session),
            $actor['key'],
            $leaseToken
        );

        return [
            'session' => $session,
            'released' => null !== $state,
            'screen_share' => $this->serializeScreenShareState($state),
            'allowed_sources' => $this->allowedSources(
                $this->repository->getParticipantState($sessionId, $actor['key'])
            ),
        ];
    }

    /**
     * Force release one participant's screen-share lease.
     *
     * @param int $sessionId
     * @param string $targetIdentity
     * @param array $actor
     *
     * @return array
     */
    public function forceReleaseScreenShare(int $sessionId, string $targetIdentity, array $actor): array
    {
        $session = $this->authorizeModeration($sessionId, $targetIdentity, $actor);
        $state = $this->repository->forceReleaseScreenShare(
            $this->roomName($session),
            $targetIdentity
        );

        return [
            'session' => $session,
            'released' => null !== $state,
            'screen_share' => $this->serializeScreenShareState($state),
        ];
    }

    /**
     * Release screen sharing after a participant leaves a LiveKit room.
     *
     * @param string $roomName
     * @param string $identity
     *
     * @return void
     */
    public function releaseScreenShareAfterLeave(string $roomName, string $identity): void
    {
        $this->repository->releaseScreenShareByRoom($roomName, $identity);
    }

    /**
     * Authorize an actor for a WebRTC session.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return object
     */
    private function authorizeSession(int $sessionId, array $actor): object
    {
        $session = $this->workspaceRepository->findSessionContext($sessionId);

        if (!$session) {
            throw new AuthorizationException('Buổi học không tồn tại.');
        }

        $platform = $session->room_type ?: $session->meeting_platform;

        if (MeetingPlatformConstants::WEBRTC !== $platform) {
            throw new AuthorizationException('Chức năng này chỉ hỗ trợ phòng WebRTC.');
        }

        if (CenterClassroomWorkspaceConstants::ROLE_ADMIN === $actor['role']) {
            return $session;
        }

        if (
            CenterClassroomWorkspaceConstants::ROLE_TEACHER === $actor['role']
            && $this->workspaceRepository->teacherCanAccess($session, $actor['key'])
        ) {
            return $session;
        }

        if (
            CenterClassroomWorkspaceConstants::ROLE_STUDENT === $actor['role']
            && $this->workspaceRepository->studentCanAccess($session->center_lhp_id, $actor['key'])
        ) {
            return $session;
        }

        throw new AuthorizationException('Bạn không có quyền truy cập buổi học này.');
    }

    /**
     * Check whether an actor can moderate a session.
     *
     * @param array $actor
     *
     * @return bool
     */
    private function canModerate(array $actor): bool
    {
        return in_array($actor['role'], [
            CenterClassroomWorkspaceConstants::ROLE_ADMIN,
            CenterClassroomWorkspaceConstants::ROLE_TEACHER,
        ], true);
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
            throw new AuthorizationException('Phòng LiveKit chưa được cấu hình.');
        }

        return $roomName;
    }

    /**
     * Get allowed LiveKit publish sources.
     *
     * @param object|null $state
     * @param bool $includeScreenShare
     *
     * @return array
     */
    private function allowedSources(?object $state, bool $includeScreenShare = false): array
    {
        $sources = [];

        if (!(bool)($state->microphone_blocked ?? false)) {
            $sources[] = CenterClassroomModerationConstants::MEDIA_MICROPHONE;
        }

        if (!(bool)($state->camera_blocked ?? false)) {
            $sources[] = CenterClassroomModerationConstants::MEDIA_CAMERA;
        }

        if ($includeScreenShare && !(bool)($state->screen_share_blocked ?? false)) {
            $sources[] = CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE;
        }

        return $sources;
    }

    /**
     * Serialize participant moderation state.
     *
     * @param object|null $state
     * @param string|null $identity
     *
     * @return array
     */
    private function serializeParticipantState(?object $state, ?string $identity = null): array
    {
        return [
            'identity' => $state->participant_identity ?? $identity,
            'microphone_blocked' => (bool)($state->microphone_blocked ?? false),
            'camera_blocked' => (bool)($state->camera_blocked ?? false),
            'screen_share_blocked' => (bool)($state->screen_share_blocked ?? false),
            'annotation_blocked' => (bool)($state->annotation_blocked ?? true),
            'revision' => (int)($state->revision ?? 0),
        ];
    }

    /**
     * Serialize active screen-share state.
     *
     * @param object|null $state
     *
     * @return array
     */
    private function serializeScreenShareState(?object $state): array
    {
        $active = $state
            && $state->owner_identity
            && $state->lease_expires_at
            && now()->lt(Carbon::parse($state->lease_expires_at));

        return [
            'owner_identity' => $active ? $state->owner_identity : null,
            'revision' => (int)($state->revision ?? 0),
            'expires_at' => $active ? $state->lease_expires_at : null,
        ];
    }
}

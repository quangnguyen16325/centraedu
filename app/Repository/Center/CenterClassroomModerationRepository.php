<?php

namespace App\Repository\Center;

use App\Constants\CenterClassroomModerationConstants;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterClassroomModerationRepository
{
    /**
     * Get or create the default moderation state for one participant.
     *
     * @param int $sessionId
     * @param string $identity
     *
     * @return object
     */
    public function getOrCreateParticipantState(int $sessionId, string $identity): object
    {
        DB::table('table_center_classroom_participant_moderations')->insertOrIgnore([
            'online_session_id' => $sessionId,
            'participant_identity' => $identity,
            'screen_share_blocked' => CenterClassroomModerationConstants::DEFAULT_STUDENT_SCREEN_SHARE_BLOCKED,
            'annotation_blocked' => CenterClassroomModerationConstants::DEFAULT_STUDENT_ANNOTATION_BLOCKED,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('table_center_classroom_participant_moderations')
            ->where('online_session_id', $sessionId)
            ->where('participant_identity', $identity)
            ->first();
    }

    /**
     * Get one participant moderation state.
     *
     * @param int $sessionId
     * @param string $identity
     *
     * @return object|null
     */
    public function getParticipantState(int $sessionId, string $identity): ?object
    {
        return DB::table('table_center_classroom_participant_moderations')
            ->where('online_session_id', $sessionId)
            ->where('participant_identity', $identity)
            ->first();
    }

    /**
     * Get all moderation states for a session.
     *
     * @param int $sessionId
     *
     * @return Collection
     */
    public function getSessionParticipantStates(int $sessionId): Collection
    {
        return DB::table('table_center_classroom_participant_moderations')
            ->where('online_session_id', $sessionId)
            ->get();
    }

    /**
     * Atomically update one participant restriction.
     *
     * @param int $sessionId
     * @param string $identity
     * @param string $column
     * @param bool $blocked
     * @param string $updatedBy
     *
     * @return object
     */
    public function updateParticipantRestriction(
        int $sessionId,
        string $identity,
        string $column,
        bool $blocked,
        string $updatedBy
    ): object {
        return DB::transaction(function () use ($sessionId, $identity, $column, $blocked, $updatedBy) {
            DB::table('table_center_classroom_participant_moderations')->insertOrIgnore([
                'online_session_id' => $sessionId,
                'participant_identity' => $identity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $state = DB::table('table_center_classroom_participant_moderations')
                ->where('online_session_id', $sessionId)
                ->where('participant_identity', $identity)
                ->lockForUpdate()
                ->first();

            DB::table('table_center_classroom_participant_moderations')
                ->where('id', $state->id)
                ->update([
                    $column => $blocked,
                    'revision' => (int)$state->revision + 1,
                    'updated_by' => $updatedBy,
                    'updated_at' => now(),
                ]);

            return DB::table('table_center_classroom_participant_moderations')
                ->where('id', $state->id)
                ->first();
        });
    }

    /**
     * Get the screen-share state for a LiveKit room.
     *
     * @param string $roomName
     *
     * @return object|null
     */
    public function getScreenShareState(string $roomName): ?object
    {
        return DB::table('table_center_classroom_screen_share_states')
            ->where('room_name', $roomName)
            ->first();
    }

    /**
     * Atomically acquire or renew screen-share ownership.
     *
     * @param int $sessionId
     * @param string $roomName
     * @param string $identity
     * @param string $leaseToken
     * @param CarbonInterface $expiresAt
     *
     * @return array
     */
    public function acquireScreenShare(
        int $sessionId,
        string $roomName,
        string $identity,
        string $leaseToken,
        CarbonInterface $expiresAt
    ): array {
        return DB::transaction(function () use ($sessionId, $roomName, $identity, $leaseToken, $expiresAt) {
            DB::table('table_center_classroom_screen_share_states')->insertOrIgnore([
                'online_session_id' => $sessionId,
                'room_name' => $roomName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $state = DB::table('table_center_classroom_screen_share_states')
                ->where('room_name', $roomName)
                ->lockForUpdate()
                ->first();
            $leaseIsActive = $state->owner_identity
                && $state->lease_expires_at
                && now()->lt(Carbon::parse($state->lease_expires_at));

            if ($leaseIsActive && $state->owner_identity !== $identity) {
                return ['acquired' => false, 'state' => $state];
            }

            $token = $leaseIsActive && $state->owner_identity === $identity
                ? (string)$state->lease_token
                : $leaseToken;

            DB::table('table_center_classroom_screen_share_states')
                ->where('id', $state->id)
                ->update([
                    'online_session_id' => $sessionId,
                    'owner_identity' => $identity,
                    'lease_token' => $token,
                    'lease_expires_at' => $expiresAt,
                    'revision' => (int)$state->revision + 1,
                    'updated_at' => now(),
                ]);

            return [
                'acquired' => true,
                'state' => DB::table('table_center_classroom_screen_share_states')
                    ->where('id', $state->id)
                    ->first(),
            ];
        });
    }

    /**
     * Renew an owned screen-share lease.
     *
     * @param string $roomName
     * @param string $identity
     * @param string $leaseToken
     * @param CarbonInterface $expiresAt
     *
     * @return object|null
     */
    public function renewScreenShare(
        string $roomName,
        string $identity,
        string $leaseToken,
        CarbonInterface $expiresAt
    ): ?object {
        return DB::transaction(function () use ($roomName, $identity, $leaseToken, $expiresAt) {
            $state = DB::table('table_center_classroom_screen_share_states')
                ->where('room_name', $roomName)
                ->lockForUpdate()
                ->first();

            if (
                !$state
                || $state->owner_identity !== $identity
                || !hash_equals((string)$state->lease_token, $leaseToken)
            ) {
                return null;
            }

            DB::table('table_center_classroom_screen_share_states')
                ->where('id', $state->id)
                ->update([
                    'lease_expires_at' => $expiresAt,
                    'updated_at' => now(),
                ]);

            return DB::table('table_center_classroom_screen_share_states')
                ->where('id', $state->id)
                ->first();
        });
    }

    /**
     * Release an owned screen-share lease.
     *
     * @param string $roomName
     * @param string $identity
     * @param string $leaseToken
     *
     * @return object|null
     */
    public function releaseScreenShare(string $roomName, string $identity, string $leaseToken): ?object
    {
        return $this->clearScreenShare($roomName, $identity, $leaseToken);
    }

    /**
     * Force release screen sharing for one participant.
     *
     * @param string $roomName
     * @param string $identity
     *
     * @return object|null
     */
    public function forceReleaseScreenShare(string $roomName, string $identity): ?object
    {
        return $this->clearScreenShare($roomName, $identity);
    }

    /**
     * Release screen-share leases after a participant leaves a LiveKit room.
     *
     * @param string $roomName
     * @param string $identity
     *
     * @return int
     */
    public function releaseScreenShareByRoom(string $roomName, string $identity): int
    {
        return DB::table('table_center_classroom_screen_share_states')
            ->where('room_name', $roomName)
            ->where('owner_identity', $identity)
            ->update([
                'owner_identity' => null,
                'lease_token' => null,
                'lease_expires_at' => null,
                'revision' => DB::raw('revision + 1'),
                'updated_at' => now(),
            ]);
    }

    /**
     * Clear a screen-share state with optional token verification.
     *
     * @param string $roomName
     * @param string $identity
     * @param string|null $leaseToken
     *
     * @return object|null
     */
    private function clearScreenShare(
        string $roomName,
        string $identity,
        ?string $leaseToken = null
    ): ?object {
        return DB::transaction(function () use ($roomName, $identity, $leaseToken) {
            $state = DB::table('table_center_classroom_screen_share_states')
                ->where('room_name', $roomName)
                ->lockForUpdate()
                ->first();

            if (!$state || $state->owner_identity !== $identity) {
                return null;
            }

            if (null !== $leaseToken && !hash_equals((string)$state->lease_token, $leaseToken)) {
                return null;
            }

            DB::table('table_center_classroom_screen_share_states')
                ->where('id', $state->id)
                ->update([
                    'owner_identity' => null,
                    'lease_token' => null,
                    'lease_expires_at' => null,
                    'revision' => (int)$state->revision + 1,
                    'updated_at' => now(),
                ]);

            return DB::table('table_center_classroom_screen_share_states')
                ->where('id', $state->id)
                ->first();
        });
    }
}

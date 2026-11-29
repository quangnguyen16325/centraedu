<?php

namespace App\Repository\Center;

use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\ZoomMeetingConstants;
use App\Constants\ZoomRecordingModeConstants;
use App\Constants\ZoomYouTubeLivestreamConstants;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ZoomYouTubeLivestreamRepository
{
    /**
     * Find a Zoom session that can receive an automatic YouTube livestream.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSessionForAutomaticPreparation(int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->where('session.id', $sessionId)
            ->whereNotNull('session.zoom_meeting_id')
            ->whereRaw('COALESCE(session.meeting_platform, config.room_type) = ?', [MeetingPlatformConstants::ZOOM])
            ->where(function ($query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            })
            ->where(function ($query): void {
                $query->whereNull('session.recording_mode')
                    ->orWhereIn('session.recording_mode', [
                        ZoomRecordingModeConstants::YOUTUBE,
                        ZoomRecordingModeConstants::BOTH,
                    ]);
            })
            ->first([
                'session.id',
                'session.center_lhp_id',
                'session.zoom_meeting_id',
                'session.zoom_account_id',
                'session.recording_mode',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'class.ma_lop',
                'class.ten_lop',
            ]);
    }

    /**
     * Find a Zoom session belonging to a class.
     *
     * @param int $classId
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findZoomSessionForClass(int $classId, int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->where('session.id', $sessionId)
            ->where('session.center_lhp_id', $classId)
            ->whereNotNull('session.zoom_meeting_id')
            ->select(['session.id', 'session.center_lhp_id', 'session.zoom_meeting_id', 'session.zoom_account_id'])
            ->first();
    }

    /**
     * Check whether a YouTube video is already assigned to another session.
     *
     * @param string $videoId
     * @param int $sessionId
     *
     * @return bool
     */
    public function isVideoAssignedToAnotherSession(string $videoId, int $sessionId): bool
    {
        return DB::table('table_center_zoom_youtube_livestreams')
            ->where('youtube_video_id', $videoId)
            ->where('online_session_id', '!=', $sessionId)
            ->exists();
    }

    /**
     * Find a livestream by online session identifier.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findBySessionId(int $sessionId): ?object
    {
        return DB::table('table_center_zoom_youtube_livestreams AS livestream')
            ->join('table_center_online_session AS session', 'session.id', '=', 'livestream.online_session_id')
            ->select([
                'livestream.id', 'livestream.online_session_id', 'livestream.youtube_video_id',
                'livestream.youtube_stream_id',
                'livestream.youtube_page_url', 'livestream.youtube_rtmp_url',
                'livestream.youtube_stream_key_encrypted', 'livestream.configuration_source',
                'livestream.status', 'livestream.recording_id',
                'livestream.poll_attempts', 'livestream.next_poll_at', 'livestream.started_at',
                'livestream.ended_at', 'livestream.completed_at', 'livestream.last_error_code',
                'session.center_lhp_id', 'session.zoom_meeting_id', 'session.zoom_account_id',
            ])->where('livestream.online_session_id', $sessionId)->first();
    }

    /**
     * Find a livestream by identifier.
     *
     * @param int $livestreamId
     *
     * @return object|null
     */
    public function findById(int $livestreamId): ?object
    {
        return DB::table('table_center_zoom_youtube_livestreams AS livestream')
            ->join('table_center_online_session AS session', 'session.id', '=', 'livestream.online_session_id')
            ->select([
                'livestream.id', 'livestream.online_session_id', 'livestream.youtube_video_id',
                'livestream.youtube_stream_id',
                'livestream.youtube_page_url', 'livestream.youtube_rtmp_url',
                'livestream.youtube_stream_key_encrypted', 'livestream.configuration_source',
                'livestream.status', 'livestream.recording_id',
                'livestream.poll_attempts', 'livestream.next_poll_at', 'livestream.started_at',
                'livestream.ended_at', 'livestream.completed_at', 'livestream.last_error_code',
                'session.center_lhp_id', 'session.zoom_meeting_id', 'session.zoom_account_id',
            ])->where('livestream.id', $livestreamId)->first();
    }

    /**
     * Create or replace pending livestream configuration.
     *
     * @param int $sessionId
     * @param string $videoId
     * @param string $pageUrl
     * @param string $rtmpUrl
     * @param string $encryptedKey
     *
     * @return void
     */
    public function saveConfiguration(
        int $sessionId,
        string $videoId,
        string $pageUrl,
        string $rtmpUrl,
        string $encryptedKey
    ): void {
        DB::table('table_center_zoom_youtube_livestreams')->updateOrInsert(
            ['online_session_id' => $sessionId],
            [
                'youtube_video_id' => $videoId,
                'youtube_page_url' => $pageUrl,
                'youtube_rtmp_url' => $rtmpUrl,
                'youtube_stream_key_encrypted' => $encryptedKey,
                'configuration_source' => ZoomYouTubeLivestreamConstants::CONFIGURATION_SOURCE_MANUAL,
                'status' => ZoomYouTubeLivestreamConstants::STATUS_PENDING,
                'recording_id' => null,
                'poll_attempts' => 0,
                'next_poll_at' => null,
                'last_error_code' => null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Claim automatic preparation for a session.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function claimAutomaticPreparation(int $sessionId): bool
    {
        return DB::transaction(function () use ($sessionId): bool {
            $livestream = DB::table('table_center_zoom_youtube_livestreams')
                ->where('online_session_id', $sessionId)
                ->lockForUpdate()
                ->first();

            if (!$livestream) {
                DB::table('table_center_zoom_youtube_livestreams')->insert([
                    'online_session_id' => $sessionId,
                    'configuration_source' => ZoomYouTubeLivestreamConstants::CONFIGURATION_SOURCE_AUTOMATIC,
                    'status' => ZoomYouTubeLivestreamConstants::STATUS_PREPARING,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return true;
            }

            if (ZoomYouTubeLivestreamConstants::CONFIGURATION_SOURCE_AUTOMATIC
                !== $livestream->configuration_source) {
                return false;
            }

            $claimable = ZoomYouTubeLivestreamConstants::STATUS_FAILED === $livestream->status
                || (ZoomYouTubeLivestreamConstants::STATUS_PREPARING === $livestream->status
                    && Carbon::parse($livestream->updated_at)->lte(now()->subSeconds(
                        ZoomYouTubeLivestreamConstants::PREPARATION_CLAIM_TIMEOUT_SECONDS
                    )));

            if (!$claimable) {
                return false;
            }

            DB::table('table_center_zoom_youtube_livestreams')
                ->where('id', $livestream->id)
                ->update([
                    'status' => ZoomYouTubeLivestreamConstants::STATUS_PREPARING,
                    'last_error_code' => null,
                    'updated_at' => now(),
                ]);

            return true;
        });
    }

    /**
     * Store a newly created YouTube broadcast.
     *
     * @param int $sessionId
     * @param string $broadcastId
     * @param string $pageUrl
     *
     * @return void
     */
    public function saveAutomaticBroadcast(int $sessionId, string $broadcastId, string $pageUrl): void
    {
        DB::table('table_center_zoom_youtube_livestreams')
            ->where('online_session_id', $sessionId)
            ->where('configuration_source', ZoomYouTubeLivestreamConstants::CONFIGURATION_SOURCE_AUTOMATIC)
            ->update([
                'youtube_video_id' => $broadcastId,
                'youtube_page_url' => $pageUrl,
                'updated_at' => now(),
            ]);
    }

    /**
     * Store a newly created YouTube ingestion stream.
     *
     * @param int $sessionId
     * @param string $streamId
     * @param string $rtmpUrl
     * @param string $encryptedKey
     *
     * @return void
     */
    public function saveAutomaticStream(
        int $sessionId,
        string $streamId,
        string $rtmpUrl,
        string $encryptedKey
    ): void {
        DB::table('table_center_zoom_youtube_livestreams')
            ->where('online_session_id', $sessionId)
            ->where('configuration_source', ZoomYouTubeLivestreamConstants::CONFIGURATION_SOURCE_AUTOMATIC)
            ->update([
                'youtube_stream_id' => $streamId,
                'youtube_rtmp_url' => $rtmpUrl,
                'youtube_stream_key_encrypted' => $encryptedKey,
                'updated_at' => now(),
            ]);
    }

    /**
     * Mark automatic YouTube resources ready for Zoom.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function markAutomaticPrepared(int $sessionId): bool
    {
        return 1 === DB::table('table_center_zoom_youtube_livestreams')
            ->where('online_session_id', $sessionId)
            ->where('configuration_source', ZoomYouTubeLivestreamConstants::CONFIGURATION_SOURCE_AUTOMATIC)
            ->whereNotNull('youtube_video_id')
            ->whereNotNull('youtube_stream_id')
            ->whereNotNull('youtube_page_url')
            ->whereNotNull('youtube_rtmp_url')
            ->whereNotNull('youtube_stream_key_encrypted')
            ->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_PENDING,
                'last_error_code' => null,
                'updated_at' => now(),
            ]);
    }

    /**
     * Mark a livestream as live and create its recording row.
     *
     * @param int $livestreamId
     *
     * @return bool
     */
    public function markLive(int $livestreamId): bool
    {
        return DB::transaction(function () use ($livestreamId): bool {
            $livestream = DB::table('table_center_zoom_youtube_livestreams')
                ->where('id', $livestreamId)->lockForUpdate()->first();

            if (!$livestream || ZoomYouTubeLivestreamConstants::STATUS_LIVE === $livestream->status) {
                return false;
            }

            $session = DB::table('table_center_online_session AS session')
                ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
                ->where('session.id', $livestream->online_session_id)
                ->select([
                    'session.id',
                    'session.center_lhp_id',
                    'session.zoom_meeting_id',
                    'class.ten_lop AS room_name',
                ])
                ->first();

            if (!$session) {
                return false;
            }

            DB::table('table_center_classroom_recordings')->insertOrIgnore([
                'center_lhp_id' => $session->center_lhp_id,
                'session_id' => $session->id,
                'room_name' => $session->room_name,
                'source' => CenterClassroomRecordingConstants::SOURCE_YOUTUBE_VOD,
                'external_recording_id' => $livestream->youtube_video_id,
                'external_meeting_id' => $session->zoom_meeting_id,
                'file_url' => $livestream->youtube_page_url,
                'file_size_mb' => 0,
                'duration_minutes' => 0,
                'format' => CenterClassroomRecordingConstants::FORMAT_MP4,
                'storage_provider' => CenterClassroomRecordingConstants::STORAGE_PROVIDER_YOUTUBE,
                'status' => CenterClassroomRecordingConstants::STATUS_LIVE,
                'started_at' => now(),
                'created_at' => now(),
            ]);
            $recording = DB::table('table_center_classroom_recordings')
                ->where('source', CenterClassroomRecordingConstants::SOURCE_YOUTUBE_VOD)
                ->where('external_recording_id', $livestream->youtube_video_id)->first();
            DB::table('table_center_zoom_youtube_livestreams')->where('id', $livestreamId)->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_LIVE,
                'recording_id' => $recording?->id,
                'started_at' => now(),
                'updated_at' => now(),
            ]);

            return true;
        });
    }

    /**
     * Claim a pending livestream start operation.
     *
     * @param int $livestreamId
     *
     * @return bool
     */
    public function claimStart(int $livestreamId): bool
    {
        return 1 === DB::table('table_center_zoom_youtube_livestreams')
            ->where('id', $livestreamId)
            ->where(function ($query): void {
                $query->where('status', ZoomYouTubeLivestreamConstants::STATUS_PENDING)
                    ->orWhere(function ($staleQuery): void {
                        $staleQuery
                            ->where('status', ZoomYouTubeLivestreamConstants::STATUS_STARTING)
                            ->where(
                                'updated_at',
                                '<=',
                                now()->subSeconds(
                                    ZoomYouTubeLivestreamConstants::START_CLAIM_TIMEOUT_SECONDS
                                )
                            );
                    });
            })
            ->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_STARTING,
                'updated_at' => now(),
            ]);
    }

    /**
     * Release a failed livestream start claim.
     *
     * @param int $livestreamId
     *
     * @return void
     */
    public function releaseStartClaim(int $livestreamId): void
    {
        DB::table('table_center_zoom_youtube_livestreams')
            ->where('id', $livestreamId)
            ->where('status', ZoomYouTubeLivestreamConstants::STATUS_STARTING)
            ->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_PENDING,
                'updated_at' => now(),
            ]);
    }

    /**
     * Mark a livestream ready for VOD synchronization.
     *
     * @param int $sessionId
     *
     * @return int|null
     */
    public function markProcessingBySession(int $sessionId): ?int
    {
        return DB::transaction(function () use ($sessionId): ?int {
            $livestream = DB::table('table_center_zoom_youtube_livestreams')
                ->where('online_session_id', $sessionId)->lockForUpdate()->first();

            if (!$livestream || !in_array($livestream->status, [ZoomYouTubeLivestreamConstants::STATUS_PENDING, ZoomYouTubeLivestreamConstants::STATUS_LIVE], true)) {
                return null;
            }
            DB::table('table_center_zoom_youtube_livestreams')->where('id', $livestream->id)->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_PROCESSING,
                'ended_at' => now(), 'next_poll_at' => now(), 'updated_at' => now(),
            ]);

            if ($livestream->recording_id) {
                DB::table('table_center_classroom_recordings')->where('id', $livestream->recording_id)->update([
                    'status' => CenterClassroomRecordingConstants::STATUS_PROCESSING,
                    'ended_at' => now(),
                ]);
            }

            return (int)$livestream->id;
        });
    }

    /**
     * Mark a livestream VOD as completed.
     *
     * @param int $livestreamId
     * @param int $durationMinutes
     *
     * @return void
     */
    public function markDone(int $livestreamId, int $durationMinutes): void
    {
        DB::transaction(function () use ($livestreamId, $durationMinutes): void {
            $livestream = DB::table('table_center_zoom_youtube_livestreams')->where('id', $livestreamId)->lockForUpdate()->first();

            if (!$livestream || ZoomYouTubeLivestreamConstants::STATUS_DONE === $livestream->status) {
                return;
            }
            DB::table('table_center_zoom_youtube_livestreams')->where('id', $livestreamId)->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_DONE,
                'completed_at' => now(), 'next_poll_at' => null, 'updated_at' => now(),
            ]);

            if ($livestream->recording_id) {
                DB::table('table_center_classroom_recordings')->where('id', $livestream->recording_id)->update([
                    'status' => CenterClassroomRecordingConstants::STATUS_DONE,
                    'duration_minutes' => $durationMinutes,
                    'ended_at' => now(),
                ]);
            }
        });
    }

    /**
     * Record a safe livestream failure.
     *
     * @param int $livestreamId
     * @param string $errorCode
     *
     * @return void
     */
    public function markFailed(int $livestreamId, string $errorCode): void
    {
        DB::transaction(function () use ($livestreamId, $errorCode): void {
            $livestream = DB::table('table_center_zoom_youtube_livestreams')
                ->where('id', $livestreamId)
                ->lockForUpdate()
                ->first();

            if (!$livestream) {
                return;
            }

            DB::table('table_center_zoom_youtube_livestreams')->where('id', $livestreamId)->update([
                'status' => ZoomYouTubeLivestreamConstants::STATUS_FAILED,
                'last_error_code' => $errorCode,
                'next_poll_at' => null,
                'updated_at' => now(),
            ]);

            if ($livestream->recording_id) {
                DB::table('table_center_classroom_recordings')
                    ->where('id', $livestream->recording_id)
                    ->update([
                        'status' => CenterClassroomRecordingConstants::STATUS_FAILED,
                        'ended_at' => $livestream->ended_at ?? now(),
                    ]);
            }
        });
    }

    /**
     * Record a pending VOD polling attempt.
     *
     * @param int $livestreamId
     * @param int $delaySeconds
     *
     * @return void
     */
    public function recordPollAttempt(int $livestreamId, int $delaySeconds): void
    {
        DB::table('table_center_zoom_youtube_livestreams')
            ->where('id', $livestreamId)
            ->where('status', ZoomYouTubeLivestreamConstants::STATUS_PROCESSING)
            ->update([
                'poll_attempts' => DB::raw('poll_attempts + 1'),
                'next_poll_at' => now()->addSeconds($delaySeconds),
                'updated_at' => now(),
            ]);
    }
}

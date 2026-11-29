<?php

namespace App\Repository\Center;

use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\ZoomMeetingConstants;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use stdClass;

class ZoomWebhookRepository
{
    /**
     * Find a session for an active Zoom lifecycle event.
     *
     * @param string $meetingId
     * @param string|null $meetingUuid
     * @param string|null $accountId
     *
     * @return stdClass|null
     */
    public function findActiveSession(string $meetingId, ?string $meetingUuid, ?string $accountId): ?object
    {
        return $this->findSessionWithFallback($meetingId, $meetingUuid, $accountId, true);
    }

    /**
     * Find a session for a completed recording callback.
     *
     * @param string $meetingId
     * @param string|null $meetingUuid
     * @param string|null $accountId
     *
     * @return stdClass|null
     */
    public function findRecordingSession(string $meetingId, ?string $meetingUuid, ?string $accountId): ?object
    {
        return $this->findSessionWithFallback($meetingId, $meetingUuid, $accountId, false);
    }

    /**
     * Mark a Zoom session as started.
     *
     * @param int $sessionId
     * @param mixed $startedAt
     *
     * @return void
     */
    public function markStarted(int $sessionId, mixed $startedAt): void
    {
        DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'actual_start_at' => $startedAt ?? now(),
                'trang_thai' => ZoomMeetingConstants::SESSION_STATUS_RUNNING,
                'updated_at' => now(),
            ]);
    }

    /**
     * Mark a Zoom session as ended while retaining provider identities.
     *
     * @param int $sessionId
     * @param mixed $startedAt
     * @param CarbonInterface $endedAt
     *
     * @return bool
     */
    public function markEnded(int $sessionId, mixed $startedAt, CarbonInterface $endedAt): bool
    {
        $cutoff = now()->min($endedAt->copy()->setTimezone((string)config('app.timezone')));
        $updates = [
            'trang_thai' => ZoomMeetingConstants::SESSION_STATUS_COMPLETED,
            'meeting_url' => null,
            'actual_end_at' => $cutoff,
            'updated_at' => now(),
        ];

        if (null !== $startedAt) {
            $updates['actual_start_at'] = $startedAt;
        }

        $query = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            });
        $this->applyScheduledEndFilter($query, $cutoff);

        return $query->update($updates) > 0;
    }

    /**
     * Get a bounded batch of Zoom sessions past their scheduled end.
     *
     * @param CarbonInterface $cutoff
     * @param int $limit
     *
     * @return Collection
     */
    public function getDueSessions(CarbonInterface $cutoff, int $limit): Collection
    {
        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'class.id')
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->where('session.meeting_platform', MeetingPlatformConstants::ZOOM)
                    ->orWhere(function (Builder $query): void {
                        $query->where(function (Builder $query): void {
                            $query->whereNull('session.meeting_platform')->orWhere('session.meeting_platform', '');
                        })->where('config.room_type', MeetingPlatformConstants::ZOOM);
                    });
            })
            ->where(function (Builder $query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            });
        $this->applyScheduledEndFilter($query, $cutoff, 'session.');

        return $query->orderBy('session.ngay_hoc')->orderBy('session.gio_ket_thuc')->orderBy('session.id')
            ->limit($limit)
            ->get([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_ket_thuc',
                'session.actual_start_at',
                'class.cau_hinh_truc_tuyen',
            ]);
    }

    /**
     * Store Zoom cloud recording files atomically.
     *
     * @param stdClass $session
     * @param array $recordings
     *
     * @return array
     */
    public function saveRecordings(stdClass $session, array $recordings): array
    {
        if ([] === $recordings) {
            return ['ids' => [], 'duplicate' => false];
        }

        return DB::transaction(function () use ($session, $recordings) {
            $recordingIds = array_column($recordings, 'external_recording_id');
            $existing = DB::table('table_center_classroom_recordings')
                ->where('source', CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD)
                ->whereIn('external_recording_id', $recordingIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('external_recording_id');
            $now = now();
            $inserts = [];
            $insertedRecordingIds = [];

            foreach ($recordings as $recording) {
                if (!$existing->has($recording['external_recording_id'])) {
                    $insertedRecordingIds[] = $recording['external_recording_id'];
                    $inserts[] = array_merge($recording, [
                        'center_lhp_id' => (int)$session->center_lhp_id,
                        'session_id' => (int)$session->id,
                        'created_at' => $now,
                    ]);
                }
            }

            if ([] !== $inserts) {
                DB::table('table_center_classroom_recordings')->insertOrIgnore($inserts);
                $existing = DB::table('table_center_classroom_recordings')
                    ->where('source', CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD)
                    ->whereIn('external_recording_id', $recordingIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('external_recording_id');
            }

            $ids = [];
            $changed = false;
            $playbackUrl = null;

            foreach ($recordings as $recording) {
                $stored = $existing->get($recording['external_recording_id']);

                if (!$stored || (int)$stored->session_id !== (int)$session->id) {
                    continue;
                }

                $ids[] = (int)$stored->id;

                if (in_array($recording['external_recording_id'], $insertedRecordingIds, true)) {
                    $changed = true;

                    if (CenterClassroomRecordingConstants::STATUS_DONE === $recording['status']
                        && !empty($recording['file_url'])) {
                        $playbackUrl ??= $recording['file_url'];
                    }

                    continue;
                }

                if (CenterClassroomRecordingConstants::STATUS_DONE === $stored->status
                    && in_array($recording['status'], [
                        CenterClassroomRecordingConstants::STATUS_DONE,
                        CenterClassroomRecordingConstants::STATUS_PROCESSING,
                    ], true)) {
                    continue;
                }

                DB::table('table_center_classroom_recordings')
                    ->where('id', $stored->id)
                    ->update($recording);
                $changed = true;

                if (CenterClassroomRecordingConstants::STATUS_DONE === $recording['status']
                    && !empty($recording['file_url'])) {
                    $playbackUrl ??= $recording['file_url'];
                }
            }

            if (null !== $playbackUrl) {
                DB::table('table_center_online_session')
                    ->where('id', $session->id)
                    ->where(function (Builder $query): void {
                        $query->whereNull('recording_url')->orWhere('recording_url', '');
                    })
                    ->update([
                        'recording_url' => $playbackUrl,
                        'updated_at' => $now,
                    ]);
            }

            return [
                'ids' => $ids,
                'duplicate' => !$changed,
            ];
        });
    }

    /**
     * Find a Zoom session by provider identity.
     *
     * @param string $meetingId
     * @param string|null $meetingUuid
     * @param string|null $accountId
     * @param bool $activeOnly
     *
     * @return stdClass|null
     */
    private function findSession(
        string $meetingId,
        ?string $meetingUuid,
        ?string $accountId,
        bool $activeOnly,
        bool $matchUuid
    ): ?object {
        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->leftJoin('table_center_zoom_accounts AS account', 'session.zoom_account_id', '=', 'account.id')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $platformQuery): void {
                $platformQuery->where('session.meeting_platform', MeetingPlatformConstants::ZOOM)
                    ->orWhere(function (Builder $fallbackQuery): void {
                        $fallbackQuery
                            ->where(function (Builder $emptyPlatformQuery): void {
                                $emptyPlatformQuery->whereNull('session.meeting_platform')
                                    ->orWhere('session.meeting_platform', '');
                            })
                            ->where('config.room_type', MeetingPlatformConstants::ZOOM);
                    });
            });

        if ($matchUuid) {
            $query->where('session.zoom_meeting_uuid', $meetingUuid);
        } else {
            $query->where('session.zoom_meeting_id', $meetingId);
        }

        if ($accountId) {
            $query->where(function (Builder $accountQuery) use ($accountId): void {
                $accountQuery->where('account.account_id', $accountId)
                    ->orWhereNull('session.zoom_account_id');
            });
        }

        if ($activeOnly) {
            $query->where(function (Builder $statusQuery): void {
                $statusQuery->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            });
        }

        $sessions = $query->select([
            'session.id',
            'session.center_lhp_id',
            'session.ngay_hoc',
            'session.gio_bat_dau',
            'session.gio_ket_thuc',
            'session.trang_thai',
            'session.actual_start_at',
            'session.actual_end_at',
            'session.zoom_account_id',
            'session.recording_mode',
            'session.zoom_meeting_id',
            'session.zoom_meeting_uuid',
            'class.ten_lop',
        ])->limit(2)->get();

        return 1 === $sessions->count() ? $sessions->first() : null;
    }

    /**
     * Restrict completion to the scheduled end in the application timezone.
     *
     * @param Builder $query
     * @param CarbonInterface $cutoff
     * @param string $prefix
     *
     * @return void
     */
    private function applyScheduledEndFilter(Builder $query, CarbonInterface $cutoff, string $prefix = ''): void
    {
        $query->whereNotNull($prefix . 'gio_ket_thuc')
            ->where(function (Builder $query) use ($cutoff, $prefix): void {
                $query->where($prefix . 'ngay_hoc', '<', $cutoff->toDateString())
                    ->orWhere(function (Builder $query) use ($cutoff, $prefix): void {
                        $query->where($prefix . 'ngay_hoc', $cutoff->toDateString())
                            ->where($prefix . 'gio_ket_thuc', '<=', $cutoff->format('H:i:s'));
                    });
            });
    }

    /**
     * Find by UUID first and fall back to the numeric meeting identifier.
     *
     * @param string $meetingId
     * @param string|null $meetingUuid
     * @param string|null $accountId
     * @param bool $activeOnly
     *
     * @return stdClass|null
     */
    private function findSessionWithFallback(
        string $meetingId,
        ?string $meetingUuid,
        ?string $accountId,
        bool $activeOnly
    ): ?object {
        if ($meetingUuid) {
            $session = $this->findSession($meetingId, $meetingUuid, $accountId, $activeOnly, true);

            if ($session) {
                return $session;
            }
        }

        return $this->findSession($meetingId, $meetingUuid, $accountId, $activeOnly, false);
    }
}

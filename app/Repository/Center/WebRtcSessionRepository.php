<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\WebRtcRoomConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class WebRtcSessionRepository
{
    /**
     * Find a session with class and classroom configuration.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSessionContext(int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->where('session.id', $sessionId)
            ->whereNull('class.deleted_at')
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_platform',
                'session.actual_start_at',
                'session.actual_end_at',
                'class.ten_lop',
                'class.id_gv',
                'class.id_gv2',
                'class.created_by',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                'class.cau_hinh_truc_tuyen',
                'config.room_name',
                'config.room_type',
                'config.enable_chat',
                'config.enable_screen_share',
                'config.enable_whiteboard',
                'config.max_participants',
            ])
            ->first();
    }

    /**
     * Find a session by LiveKit room name.
     *
     * @param string $roomName
     *
     * @return object|null
     */
    public function findSessionByRoomName(string $roomName): ?object
    {
        $query = DB::table('table_center_online_session');
        $this->applyWebRtcSessionScope($query);
        $this->applyRoomNameFilter($query, $roomName);
        $sessions = $query->where('table_center_online_session.ngay_hoc', '<=', now()->toDateString())
            ->limit(2)->get(['table_center_online_session.id']);

        return 1 === $sessions->count() ? $sessions->first() : null;
    }

    /**
     * Mark a session as ended atomically.
     *
     * @param int $sessionId
     * @param string|null $roomName
     *
     * @return bool
     */
    public function markSessionEndedAtomically(int $sessionId, ?string $roomName = null): bool
    {
        $query = DB::table('table_center_online_session')->where('id', $sessionId);
        $this->applyWebRtcSessionScope($query);

        if (null !== $roomName) {
            $this->applyRoomNameFilter($query, $roomName);
        }

        return $query->update([
            'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            'actual_start_at' => DB::raw('LEAST(COALESCE(actual_start_at, NOW()), NOW())'),
            'actual_end_at' => now(),
            'updated_at' => now(),
        ]) > 0;
    }

    /**
     * Check whether a teacher belongs to a class.
     *
     * @param object $session
     * @param string $email
     *
     * @return bool
     */
    public function teacherCanAccess(object $session, string $email): bool
    {
        if (!$this->participantCanAccessClass((int)($session->center_lhp_id ?? 0))) {
            return false;
        }

        $email = strtolower(trim($email));
        $teacherIds = array_filter([
            (int)($session->id_gv ?? 0),
            (int)($session->id_gv2 ?? 0),
            ...$this->decodeTeacherIds($session->gv_chinh_json ?? null),
            ...$this->decodeTeacherIds($session->gv_phu_json ?? null),
        ]);

        if (!empty($teacherIds) && DB::table('table_giangvien')
            ->whereIn('id', array_unique($teacherIds))
            ->whereRaw('LOWER(email) = ?', [$email])
            ->exists()) {
            return true;
        }

        return '' !== $email
            && strtolower(trim((string)($session->created_by ?? ''))) === $email;
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return bool
     */
    public function studentCanAccess(int $classId, string $masv): bool
    {
        $masv = strtoupper(trim($masv));

        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.center_lhp_id', $classId)
            ->where(function ($query) use ($masv) {
                $query->where('enrollment.masv', $masv)
                    ->orWhere('enrollment.masv', strtolower($masv));
            })
            ->where(function ($query) {
                $query->where('enrollment.trang_thai', 0)
                    ->orWhere('enrollment.trang_thai', 'active');
            })
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Check whether a webhook event was already processed.
     *
     * @param string $eventId
     *
     * @return bool
     */
    public function isWebhookProcessed(string $eventId): bool
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_livekit_webhook_events')) {
            return false;
        }

        return DB::table('table_center_livekit_webhook_events')
            ->where('event_id', $eventId)
            ->exists();
    }

    /**
     * Store a processed webhook event.
     *
     * @param string $eventId
     * @param string $eventType
     * @param string|null $roomName
     * @param int|null $sessionId
     *
     * @return void
     */
    public function markWebhookProcessed(
        string $eventId,
        string $eventType,
        ?string $roomName = null,
        ?int $sessionId = null
    ): void {
        if (!DB::getSchemaBuilder()->hasTable('table_center_livekit_webhook_events')) {
            return;
        }

        DB::table('table_center_livekit_webhook_events')->insertOrIgnore([
            'event_id' => $eventId,
            'event_type' => $eventType,
            'room_name' => $roomName,
            'session_id' => $sessionId,
            'processed_at' => now(),
        ]);
    }

    /**
     * Check whether a class is visible to assigned participants.
     *
     * @param int $classId
     *
     * @return bool
     */
    private function participantCanAccessClass(int $classId): bool
    {
        return $classId > 0 && DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Restrict lifecycle writes and callbacks to open WebRTC sessions.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyWebRtcSessionScope(Builder $query): void
    {
        $query->whereNull('table_center_online_session.deleted_at')
            ->whereExists(function (Builder $query): void {
                $query->selectRaw('1')->from('table_center_lophocphan AS class')
                    ->whereColumn('class.id', 'table_center_online_session.center_lhp_id')
                    ->whereNull('class.deleted_at');
            })
            ->where(function (Builder $query): void {
                $query->whereNull('table_center_online_session.trang_thai')
                    ->orWhereNotIn('table_center_online_session.trang_thai', WebRtcRoomConstants::CLOSED_SESSION_STATUSES);
            })
            ->where(function (Builder $query): void {
                $query->whereIn('table_center_online_session.meeting_platform', WebRtcRoomConstants::WEBRTC_ROOM_TYPES)
                    ->orWhere(function (Builder $query): void {
                        $query->where(function (Builder $query): void {
                            $query->whereNull('table_center_online_session.meeting_platform')
                                ->orWhere('table_center_online_session.meeting_platform', '');
                        })->whereExists(function (Builder $query): void {
                            $query->selectRaw('1')->from('table_center_classroom_config AS config')
                                ->whereColumn('config.center_lhp_id', 'table_center_online_session.center_lhp_id')
                                ->whereIn('config.room_type', WebRtcRoomConstants::WEBRTC_ROOM_TYPES);
                        });
                    });
            });
    }

    /**
     * Match configured room names or the existing session-specific fallback.
     *
     * @param Builder $query
     * @param string $roomName
     *
     * @return void
     */
    private function applyRoomNameFilter(Builder $query, string $roomName): void
    {
        $query->where(function (Builder $query) use ($roomName): void {
            $query->whereExists(function (Builder $query) use ($roomName): void {
                $query->selectRaw('1')->from('table_center_classroom_config AS config')
                    ->whereColumn('config.center_lhp_id', 'table_center_online_session.center_lhp_id')
                    ->where('config.room_name', $roomName);
            });

            if (preg_match('/^session-([1-9][0-9]*)$/D', $roomName, $matches)) {
                $query->orWhere(function (Builder $query) use ($matches): void {
                    $query->where('table_center_online_session.id', (int)$matches[1])
                        ->whereNotExists(function (Builder $query): void {
                            $query->selectRaw('1')->from('table_center_classroom_config AS config')
                                ->whereColumn('config.center_lhp_id', 'table_center_online_session.center_lhp_id')
                                ->whereNotNull('config.room_name')
                                ->where('config.room_name', '!=', '');
                        });
                });
            }
        });
    }

    /**
     * Decode teacher id list from JSON.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function decodeTeacherIds(mixed $value): array
    {
        if (is_array($value)) {
            return array_map('intval', $value);
        }

        if (!is_string($value) || '' === $value) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }
}

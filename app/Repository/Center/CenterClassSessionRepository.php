<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\MeetingPlatformConstants;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterClassSessionRepository
{
    /**
     * Run session synchronization in a database transaction.
     *
     * @param Closure $callback
     *
     * @return mixed
     */
    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Lock and return a class.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findClassForUpdate(int $classId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first([
                'id',
                'ten_lop',
                'loai_hinh_hoc',
                'ngay_bat_dau',
                'ngay_ket_thuc',
                'cau_hinh_truc_tiep',
                'cau_hinh_truc_tuyen',
                'lich_hoc',
                'id_gv',
                'gv_chinh_json',
                'phong',
                'created_by',
                'trang_thai',
            ]);
    }

    /**
     * Get classroom configuration.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findClassroomConfig(int $classId): ?object
    {
        return DB::table('table_center_classroom_config')
            ->where('center_lhp_id', $classId)
            ->first(['room_type', 'zoom_link']);
    }

    /**
     * Lock and return class sessions.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getOnlineSessionsForUpdate(int $classId): Collection
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->orderBy('ngay_hoc')
            ->orderBy('gio_bat_dau')
            ->lockForUpdate()
            ->get([
                'id',
                'center_lhp_id',
                'ngay_hoc',
                'gio_bat_dau',
                'gio_ket_thuc',
                'meeting_url',
                'meeting_platform',
                'trang_thai',
                'schedule_source',
                'actual_start_at',
                'ghi_chu',
            ]);
    }

    /**
     * Insert class sessions in batches.
     *
     * @param array $sessions
     *
     * @return void
     */
    public function insertOnlineSessions(array $sessions): void
    {
        foreach (array_chunk($sessions, 100) as $chunk) {
            DB::table('table_center_online_session')->insert($chunk);
        }
    }

    /**
     * Update class sessions in batches.
     *
     * @param array $sessions
     *
     * @return void
     */
    public function updateOnlineSessions(array $sessions): void
    {
        foreach (array_chunk($sessions, 100) as $chunk) {
            DB::table('table_center_online_session')->upsert(
                $chunk,
                ['id'],
                [
                    'gio_bat_dau',
                    'gio_ket_thuc',
                    'meeting_url',
                    'meeting_platform',
                    'trang_thai',
                    'schedule_source',
                    'updated_at',
                ]
            );
        }
    }

    /**
     * Delete future automatic online sessions replaced by a revised schedule.
     *
     * @param array $sessionIds
     *
     * @return void
     */
    public function deleteOnlineSessions(array $sessionIds): void
    {
        DB::table('table_center_online_session')
            ->whereIn('id', $sessionIds)
            ->delete();
    }

    /**
     * Lock and return offline class sessions.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getOfflineSessionsForUpdate(int $classId): Collection
    {
        return DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query): void {
                $query->whereNull('link_meeting')
                    ->orWhere('link_meeting', '');
            })
            ->orderBy('ngay')
            ->orderBy('gio_bat_dau')
            ->lockForUpdate()
            ->get([
                'id',
                'center_lhp_id',
                'ngay',
                'gio_bat_dau',
                'gio_ket_thuc',
                'email_gv',
                'phong_hoc',
                'link_meeting',
                'trang_thai',
                'schedule_source',
                'is_bu',
            ])
            ->each(function (object $session): void {
                $session->ngay_hoc = $session->ngay;
            });
    }

    /**
     * Get the primary teacher email for offline schedules.
     *
     * @param int|null $teacherId
     *
     * @return string
     */
    public function findTeacherEmail(?int $teacherId): string
    {
        if (!$teacherId) {
            return '';
        }

        return (string)(DB::table('table_giangvien')
            ->where('id', $teacherId)
            ->value('email') ?? '');
    }

    /**
     * Insert offline class sessions in batches.
     *
     * @param array $sessions
     *
     * @return void
     */
    public function insertOfflineSessions(array $sessions): void
    {
        foreach (array_chunk($sessions, 100) as $chunk) {
            DB::table('table_center_lich_day')->insert($chunk);
        }
    }

    /**
     * Update offline class sessions in batches.
     *
     * @param array $sessions
     *
     * @return void
     */
    public function updateOfflineSessions(array $sessions): void
    {
        foreach (array_chunk($sessions, 100) as $chunk) {
            DB::table('table_center_lich_day')->upsert(
                $chunk,
                ['id'],
                [
                    'email_gv',
                    'gio_bat_dau',
                    'gio_ket_thuc',
                    'phong_hoc',
                    'link_meeting',
                    'trang_thai',
                    'schedule_source',
                    'updated_at',
                ]
            );
        }
    }

    /**
     * Delete future automatic offline sessions replaced by a revised schedule.
     *
     * @param array $sessionIds
     *
     * @return void
     */
    public function deleteOfflineSessions(array $sessionIds): void
    {
        DB::table('table_center_lich_day')
            ->whereIn('id', $sessionIds)
            ->delete();
    }

    /**
     * Get holiday dates for a class within a date range.
     *
     * @param int $classId
     * @param string $fromDate
     * @param string $toDate
     *
     * @return array
     */
    public function getHolidayDatesForClass(int $classId, string $fromDate, string $toDate): array
    {
        $holidays = DB::table('table_center_holiday')
            ->where(function (Builder $query) use ($classId): void {
                $query->whereNull('center_lhp_id')
                    ->orWhere('center_lhp_id', $classId);
            })
            ->where('ngay_ket_thuc', '>=', $fromDate)
            ->where('ngay_bat_dau', '<=', $toDate)
            ->get(['ngay_bat_dau', 'ngay_ket_thuc']);

        $dates = [];

        foreach ($holidays as $holiday) {
            $start = max($fromDate, (string)$holiday->ngay_bat_dau);
            $end = min($toDate, (string)$holiday->ngay_ket_thuc);
            $current = Carbon::parse($start);
            $endDate = Carbon::parse($end);

            while ($current->lte($endDate)) {
                $dates[$current->format('Y-m-d')] = true;
                $current->addDay();
            }
        }

        return $dates;
    }

    /**
     * Get online sessions for class list expansion.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getOnlineSessionsForClass(int $classId): Collection
    {
        return DB::table('table_center_online_session AS session')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'session.center_lhp_id'
            )
            ->where('session.center_lhp_id', $classId)
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.meeting_url',
                'session.meeting_platform',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.actual_start_at',
                'config.room_type'
            )
            ->selectRaw(
                'EXISTS (SELECT 1 FROM table_center_online_attendance_log AS attendance '
                . 'WHERE attendance.online_session_id = session.id) AS has_participation'
            )
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->get();
    }

    /**
     * Get offline sessions for class list expansion.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getOfflineSessionsForClass(int $classId): Collection
    {
        return DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->select(
                'id',
                'ngay',
                'gio_bat_dau',
                'gio_ket_thuc',
                'phong_hoc',
                'trang_thai'
            )
            ->orderBy('ngay')
            ->orderBy('gio_bat_dau')
            ->get();
    }

    /**
     * Get session rows for a class setup result.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getSetupResultSessions(int $classId): Collection
    {
        $onlineSessions = DB::table('table_center_online_session AS session')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'session.center_lhp_id'
            )
            ->where('session.center_lhp_id', $classId)
            ->select(
                'session.id AS session_id',
                'session.ngay_hoc AS session_date',
                'session.gio_bat_dau AS start_time',
                'session.gio_ket_thuc AS end_time',
                'session.meeting_platform',
                'session.trang_thai AS session_status',
                'config.room_type'
            )
            ->get()
            ->each(function (object $session): void {
                $session->session_type = CenterLearningModeConstants::ONLINE_MODE;
                $session->platform = $session->meeting_platform
                    ?: ($session->room_type ?: MeetingPlatformConstants::EXTERNAL);
                $session->room = null;
            });

        $offlineSessions = DB::table('table_center_lich_day AS session')
            ->where('session.center_lhp_id', $classId)
            ->select(
                'session.id AS session_id',
                'session.ngay AS session_date',
                'session.gio_bat_dau AS start_time',
                'session.gio_ket_thuc AS end_time',
                'session.phong_hoc AS room',
                'session.trang_thai AS session_status'
            )
            ->get()
            ->each(function (object $session): void {
                $session->session_type = CenterLearningModeConstants::OFFLINE_MODE;
                $session->platform = MeetingPlatformConstants::EXTERNAL;
            });

        return $onlineSessions
            ->concat($offlineSessions)
            ->sortBy([
                ['session_date', 'asc'],
                ['start_time', 'asc'],
            ])
            ->values();
    }

    /**
     * Get online and offline sessions for class details.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getCombinedSessionsForClass(int $classId): Collection
    {
        $onlineSessions = DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->whereNull('deleted_at')
            ->get([
                'id',
                'meeting_url',
                'meeting_platform',
                'ngay_hoc',
                'gio_bat_dau',
                'gio_ket_thuc',
                'noi_dung_giang',
                'ghi_chu',
                'trang_thai',
                'schedule_source',
                'actual_start_at',
            ])
            ->each(function (object $session): void {
                $session->learning_mode = CenterLearningModeConstants::ONLINE_MODE;
                $session->room = null;
                $session->is_bu = CenterClassScheduleConstants::SOURCE_MANUAL === ($session->schedule_source ?? null)
                    || str_contains((string)($session->ghi_chu ?? ''), '[is_bu]');
                $matches = [];

                if (!empty($session->ghi_chu) && preg_match('/\[gv:([^\]]+)\]/', (string)$session->ghi_chu, $matches)) {
                    $session->email_gv = $matches[1];
                } else {
                    $session->email_gv = null;
                }

                $session->ghi_chu = !empty($session->ghi_chu)
                    ? trim(preg_replace('/\[(is_bu|gv:[^\]]+)\]/', '', (string)$session->ghi_chu))
                    : '';
            });
        $offlineSessions = DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->get([
                'id',
                'email_gv',
                'ngay AS ngay_hoc',
                'gio_bat_dau',
                'gio_ket_thuc',
                'phong_hoc AS room',
                'link_meeting',
                'noi_dung AS noi_dung_giang',
                'trang_thai',
                'schedule_source',
                'is_bu',
            ])
            ->each(function (object $session): void {
                $session->is_bu = (bool)($session->is_bu ?? false);
                $isOnlineMeet = !empty($session->link_meeting)
                    || in_array(strtolower((string)($session->room ?? '')), ['zoom', 'bigbluebutton', 'bbb', 'online'], true);
                $session->learning_mode = CenterLearningModeConstants::OFFLINE_MODE;
                $session->meeting_url = $session->link_meeting ?? null;
                $session->meeting_platform = $isOnlineMeet
                    ? ($session->room ?: MeetingPlatformConstants::EXTERNAL)
                    : MeetingPlatformConstants::EXTERNAL;
                $session->actual_start_at = null;
            });

        $now = now();
        $nowDate = $now->format('Y-m-d');
        $nowTime = $now->format('H:i:s');

        return $onlineSessions
            ->concat($offlineSessions)
            ->sortBy([
                fn (object $s): int => (
                    $s->ngay_hoc === $nowDate
                    && ($s->gio_bat_dau ?? '00:00:00') <= $nowTime
                    && ($s->gio_ket_thuc ?? '23:59:59') >= $nowTime
                    && !in_array($s->trang_thai, [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ], true)
                ) ? 0 : 1,
                ['ngay_hoc', 'desc'],
                ['gio_bat_dau', 'desc'],
            ])
            ->values();
    }

    /**
     * Cancel online sessions that have not ended.
     *
     * @param int $classId
     * @param Carbon $timestamp
     *
     * @return int
     */
    public function cancelPendingOnlineSessions(int $classId, Carbon $timestamp): int
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                        CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                        CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->where(function (Builder $query) use ($timestamp): void {
                $query->where('ngay_hoc', '>', $timestamp->toDateString())
                    ->orWhere(function (Builder $sameDayQuery) use ($timestamp): void {
                        $sameDayQuery->where('ngay_hoc', $timestamp->toDateString())
                            ->where('gio_ket_thuc', '>=', $timestamp->format('H:i:s'));
                    });
            })
            ->update([
                'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                'meeting_url' => null,
                'updated_at' => $timestamp,
            ]);
    }

    /**
     * Cancel offline sessions that have not ended.
     *
     * @param int $classId
     * @param Carbon $timestamp
     *
     * @return int
     */
    public function cancelPendingOfflineSessions(int $classId, Carbon $timestamp): int
    {
        return DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
            })
            ->where(function (Builder $query) use ($timestamp): void {
                $query->where('ngay', '>', $timestamp->toDateString())
                    ->orWhere(function (Builder $sameDayQuery) use ($timestamp): void {
                        $sameDayQuery->where('ngay', $timestamp->toDateString())
                            ->where('gio_ket_thuc', '>=', $timestamp->format('H:i:s'));
                    });
            })
            ->update([
                'trang_thai' => CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                'link_meeting' => null,
                'updated_at' => $timestamp,
            ]);
    }

    /**
     * Find and lock a manual session.
     *
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findManualSessionForUpdate(
        int $classId,
        string $learningMode,
        int $sessionId
    ): ?object {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;
        $table = $online ? 'table_center_online_session' : 'table_center_lich_day';
        $dateColumn = $online ? 'ngay_hoc' : 'ngay';

        $columns = [
            'id',
            $dateColumn . ' AS session_date',
            'gio_bat_dau AS start_time',
            'gio_ket_thuc AS end_time',
            'trang_thai',
            'schedule_source',
        ];

        if ($online) {
            $columns[] = 'actual_start_at';
            $columns[] = 'ghi_chu';
        } else {
            $columns[] = 'is_bu';
        }

        $session = DB::table($table)
            ->where('id', $sessionId)
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query) use ($online): void {
                $query->where('schedule_source', CenterClassScheduleConstants::SOURCE_MANUAL);

                if (!$online) {
                    $query->orWhere('is_bu', true);
                }
            })
            ->lockForUpdate()
            ->first($columns);

        if ($session && $online) {
            $session->is_bu = CenterClassScheduleConstants::SOURCE_MANUAL === ($session->schedule_source ?? null)
                || str_contains((string)($session->ghi_chu ?? ''), '[is_bu]');
        }

        return $session;
    }

    /**
     * Find and lock a class session.
     *
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSessionForUpdate(
        int $classId,
        string $learningMode,
        int $sessionId
    ): ?object {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;
        $table = $online ? 'table_center_online_session' : 'table_center_lich_day';
        $dateColumn = $online ? 'ngay_hoc' : 'ngay';
        $columns = [
            'id',
            $dateColumn . ' AS session_date',
            'gio_bat_dau AS start_time',
            'gio_ket_thuc AS end_time',
            'trang_thai',
            'schedule_source',
        ];

        if ($online) {
            $columns[] = 'actual_start_at';
            $columns[] = 'meeting_url';
            $columns[] = 'meeting_platform';
            $columns[] = 'ghi_chu';
        } else {
            $columns[] = 'is_bu';
        }

        return DB::table($table)
            ->where('id', $sessionId)
            ->where('center_lhp_id', $classId)
            ->lockForUpdate()
            ->first($columns);
    }

    /**
     * Find and lock a class session for cancellation.
     *
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSessionForCancellationForUpdate(
        int $classId,
        string $learningMode,
        int $sessionId
    ): ?object {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;
        $table = $online ? 'table_center_online_session' : 'table_center_lich_day';
        $dateColumn = $online ? 'ngay_hoc' : 'ngay';
        $columns = [
            'id',
            $dateColumn . ' AS session_date',
            'gio_bat_dau AS start_time',
            'gio_ket_thuc AS end_time',
            'trang_thai',
            'schedule_source',
        ];

        if ($online) {
            $columns[] = 'actual_start_at';
        }

        return DB::table($table)
            ->where('id', $sessionId)
            ->where('center_lhp_id', $classId)
            ->lockForUpdate()
            ->first($columns);
    }

    /**
     * Check whether a class session slot exists.
     *
     * @param int $classId
     * @param string $learningMode
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeSessionId
     *
     * @return bool
     */
    public function sessionSlotExists(
        int $classId,
        string $learningMode,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeSessionId = null
    ): bool {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;
        $query = DB::table($online ? 'table_center_online_session' : 'table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where($online ? 'ngay_hoc' : 'ngay', $date)
            ->where('gio_bat_dau', $startTime)
            ->where('gio_ket_thuc', $endTime)
            ->where(function (Builder $statusQuery) use ($online): void {
                $statusQuery->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', $online ? [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ] : [CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED]);
            });

        if (null !== $excludeSessionId) {
            $query->where('id', '!=', $excludeSessionId);
        }

        return $query->exists();
    }

    /**
     * Check if a time slot overlaps with another active session of the class.
     *
     * @param int $classId
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param string|null $learningMode
     * @param int|null $excludeSessionId
     *
     * @return object|null
     */
    public function findConflictingSession(
        int $classId,
        string $date,
        string $startTime,
        string $endTime,
        ?string $learningMode = null,
        ?int $excludeSessionId = null
    ): ?object {
        $start = 5 === strlen($startTime) ? $startTime . ':00' : $startTime;
        $end = 5 === strlen($endTime) ? $endTime . ':00' : $endTime;

        $offlineQuery = DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where('ngay', $date)
            ->where('gio_bat_dau', '<', $end)
            ->where('gio_ket_thuc', '>', $start)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhere('trang_thai', '!=', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED);
            });

        if ($excludeSessionId && CenterLearningModeConstants::OFFLINE_MODE === $learningMode) {
            $offlineQuery->where('id', '!=', $excludeSessionId);
        }

        $offlineConflict = $offlineQuery->first(['id', 'ngay', 'gio_bat_dau', 'gio_ket_thuc']);

        if ($offlineConflict) {
            return $offlineConflict;
        }

        $onlineQuery = DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->where('ngay_hoc', $date)
            ->whereNull('deleted_at')
            ->where('gio_bat_dau', '<', $end)
            ->where('gio_ket_thuc', '>', $start)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            });

        if ($excludeSessionId && CenterLearningModeConstants::ONLINE_MODE === $learningMode) {
            $onlineQuery->where('id', '!=', $excludeSessionId);
        }

        return $onlineQuery->first(['id', 'ngay_hoc AS ngay', 'gio_bat_dau', 'gio_ket_thuc']);
    }

    /**
     * Find conflicting session or class schedule for a teacher.
     *
     * @param string $teacherEmail
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeSessionId
     * @param string|null $excludeMode
     *
     * @return object|null
     */
    public function findTeacherConflict(
        string $teacherEmail,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeSessionId = null,
        ?string $excludeMode = null
    ): ?object {
        if (empty($teacherEmail) || empty($date) || empty($startTime) || empty($endTime)) {
            return null;
        }

        $teacher = DB::table('table_giangvien')
            ->where('email', $teacherEmail)
            ->first(['id', 'chucdanh', 'hodem', 'ten', 'email']);

        $teacherId = $teacher ? (int)$teacher->id : null;
        $teacherName = $teacher
            ? trim(($teacher->chucdanh ? $teacher->chucdanh . ' ' : '') . ($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''))
            : $teacherEmail;
        $start = 5 === strlen($startTime) ? $startTime . ':00' : $startTime;
        $end = 5 === strlen($endTime) ? $endTime . ':00' : $endTime;

        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->where('session.ngay', $date)
            ->whereNotIn('session.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ])
            ->where('session.gio_bat_dau', '<', $end)
            ->where('session.gio_ket_thuc', '>', $start)
            ->where(function (Builder $query) use ($teacherEmail, $teacherId): void {
                $query->where('session.email_gv', $teacherEmail);

                if ($teacherId) {
                    $query->orWhere(function (Builder $sub) use ($teacherId): void {
                        $sub->where(function (Builder $tq) use ($teacherId): void {
                            $tq->where('class.id_gv', $teacherId)
                                ->orWhere('class.id_gv2', $teacherId)
                                ->orWhereJsonContains('class.gv_chinh_json', (int)$teacherId)
                                ->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                                ->orWhereJsonContains('class.gv_phu_json', (int)$teacherId)
                                ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId);
                        })->where(function (Builder $eq): void {
                            $eq->whereNull('session.email_gv')
                                ->orWhere('session.email_gv', '');
                        });
                    });
                }
            });

        if ($excludeSessionId && CenterLearningModeConstants::OFFLINE_MODE === $excludeMode) {
            $offlineQuery->where('session.id', '!=', $excludeSessionId);
        }

        $conflict = $offlineQuery->first([
            'class.ten_lop AS class_name',
            'session.gio_bat_dau AS start',
            'session.gio_ket_thuc AS end',
        ]);

        if ($conflict) {
            return (object)[
                'class_name' => $conflict->class_name,
                'start' => substr((string)$conflict->start, 0, 5),
                'end' => substr((string)$conflict->end, 0, 5),
                'teacher_name' => $teacherName,
            ];
        }

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->whereNull('session.deleted_at')
            ->where('session.ngay_hoc', $date)
            ->whereNotIn('session.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            ])
            ->where('session.gio_bat_dau', '<', $end)
            ->where('session.gio_ket_thuc', '>', $start)
            ->where(function (Builder $query) use ($teacherEmail, $teacherId): void {
                $query->where('session.ghi_chu', 'LIKE', '%[gv:' . $teacherEmail . ']%');

                if ($teacherId) {
                    $query->orWhere(function (Builder $sub) use ($teacherId): void {
                        $sub->where(function (Builder $tq) use ($teacherId): void {
                            $tq->where('class.id_gv', $teacherId)
                                ->orWhere('class.id_gv2', $teacherId)
                                ->orWhereJsonContains('class.gv_chinh_json', (int)$teacherId)
                                ->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                                ->orWhereJsonContains('class.gv_phu_json', (int)$teacherId)
                                ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId);
                        })->where(function (Builder $gq): void {
                            $gq->whereNull('session.ghi_chu')
                                ->orWhere('session.ghi_chu', 'NOT LIKE', '%[gv:%');
                        });
                    });
                }
            });

        if ($excludeSessionId && CenterLearningModeConstants::ONLINE_MODE === $excludeMode) {
            $onlineQuery->where('session.id', '!=', $excludeSessionId);
        }

        $conflict = $onlineQuery->first([
            'class.ten_lop AS class_name',
            'session.gio_bat_dau AS start',
            'session.gio_ket_thuc AS end',
        ]);

        if ($conflict) {
            return (object)[
                'class_name' => $conflict->class_name,
                'start' => substr((string)$conflict->start, 0, 5),
                'end' => substr((string)$conflict->end, 0, 5),
                'teacher_name' => $teacherName,
            ];
        }

        if ($teacherId) {
            $dayOfWeek = Carbon::parse($date)->dayOfWeek;
            $weekdayCodes = [
                0 => ['CN', 'cn', 'Chủ nhật', 'Sunday', '0'],
                1 => ['T2', 't2', 'Thứ 2', 'Monday', '2', '1'],
                2 => ['T3', 't3', 'Thứ 3', 'Tuesday', '3', '2'],
                3 => ['T4', 't4', 'Thứ 4', 'Wednesday', '4', '3'],
                4 => ['T5', 't5', 'Thứ 5', 'Thursday', '5', '4'],
                5 => ['T6', 't6', 'Thứ 6', 'Friday', '6', '5'],
                6 => ['T7', 't7', 'Thứ 7', 'Saturday', '7', '6'],
            ][$dayOfWeek] ?? [];

            $classes = DB::table('table_center_lophocphan AS class')
                ->whereNull('class.deleted_at')
                ->whereNotIn('class.trang_thai', CenterClassLifecycleConstants::STATUSES_WITHOUT_FUTURE_SESSIONS)
                ->where('class.ngay_bat_dau', '<=', $date)
                ->where('class.ngay_ket_thuc', '>=', $date)
                ->where(function (Builder $query) use ($teacherId): void {
                    $query->where('class.id_gv', $teacherId)
                        ->orWhere('class.id_gv2', $teacherId)
                        ->orWhereJsonContains('class.gv_chinh_json', (int)$teacherId)
                        ->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                        ->orWhereJsonContains('class.gv_phu_json', (int)$teacherId)
                        ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId);
                })
                ->get(['class.id', 'class.ten_lop', 'class.lich_hoc']);

            foreach ($classes as $classItem) {
                if (empty($classItem->lich_hoc)) {
                    continue;
                }

                $slots = json_decode((string)$classItem->lich_hoc, true);

                if (!is_array($slots)) {
                    continue;
                }

                foreach ($slots as $slot) {
                    $slotThu = (string)($slot['thu'] ?? $slot['day'] ?? '');

                    if (in_array($slotThu, $weekdayCodes, true)) {
                        $slotStart = substr((string)($slot['gio_bat_dau'] ?? $slot['start'] ?? ''), 0, 5);
                        $slotEnd = substr((string)($slot['gio_ket_thuc'] ?? $slot['end'] ?? ''), 0, 5);

                        if (!empty($slotStart) && !empty($slotEnd) && $startTime < $slotEnd && $endTime > $slotStart) {
                            return (object)[
                                'class_name' => $classItem->ten_lop,
                                'start' => $slotStart,
                                'end' => $slotEnd,
                                'teacher_name' => $teacherName,
                            ];
                        }
                    }
                }
            }
        }

        return null;
    }

    /**
     * Count active class sessions by learning mode.
     *
     * @param int $classId
     * @param string $learningMode
     *
     * @return int
     */
    public function countActiveSessions(int $classId, string $learningMode): int
    {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;

        return DB::table($online ? 'table_center_online_session' : 'table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $statusQuery) use ($online): void {
                $statusQuery->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', $online ? [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ] : [CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED]);
            })
            ->count();
    }

    /**
     * Insert a manual class session.
     *
     * @param int $classId
     * @param array $data
     * @param string $platform
     * @param string $createdBy
     *
     * @return int
     */
    public function insertManualSession(
        int $classId,
        array $data,
        string $platform,
        string $createdBy
    ): int {
        $timestamp = Carbon::now();
        $isBu = !empty($data['is_bu']);

        if (CenterLearningModeConstants::ONLINE_MODE === $data['learning_mode']) {
            $ghiChu = $isBu ? '[is_bu]' : '';

            if (!empty($data['email_gv'])) {
                $ghiChu .= '[gv:' . $data['email_gv'] . ']';
            }

            return (int)DB::table('table_center_online_session')->insertGetId([
                'center_lhp_id' => $classId,
                'meeting_platform' => $data['meeting_platform'] ?? $platform,
                'meeting_url' => $data['meeting_url'] ?? null,
                'noi_dung_giang' => $data['noi_dung'] ?? null,
                'ghi_chu' => !empty($ghiChu) ? $ghiChu : null,
                'ngay_hoc' => $data['session_date'],
                'gio_bat_dau' => $data['start_time'],
                'gio_ket_thuc' => $data['end_time'],
                'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_PENDING,
                'schedule_source' => CenterClassScheduleConstants::SOURCE_MANUAL,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }

        return (int)DB::table('table_center_lich_day')->insertGetId([
            'center_lhp_id' => $classId,
            'email_gv' => (string)($data['email_gv'] ?? ''),
            'ngay' => $data['session_date'],
            'gio_bat_dau' => $data['start_time'],
            'gio_ket_thuc' => $data['end_time'],
            'phong_hoc' => $data['room'] ?? null,
            'link_meeting' => $data['meeting_url'] ?? null,
            'noi_dung' => $data['noi_dung'] ?? null,
            'trang_thai' => CenterClassSessionConstants::OFFLINE_SESSION_STATUS_SCHEDULED,
            'schedule_source' => CenterClassScheduleConstants::SOURCE_MANUAL,
            'is_bu' => $isBu,
            'created_by' => $createdBy,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    /**
     * Preserve an automatic online slot before it is moved.
     *
     * @param int $classId
     * @param object $session
     *
     * @return void
     */
    public function preserveAutomaticOnlineScheduleSlot(int $classId, object $session): void
    {
        $timestamp = Carbon::now();

        DB::table('table_center_online_session')->insert([
            'center_lhp_id' => $classId,
            'meeting_platform' => $session->meeting_platform,
            'meeting_url' => $session->meeting_url,
            'ghi_chu' => '[cancelled_schedule_slot]',
            'ngay_hoc' => $session->session_date,
            'gio_bat_dau' => $session->start_time,
            'gio_ket_thuc' => $session->end_time,
            'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            'schedule_source' => CenterClassScheduleConstants::SOURCE_AUTOMATIC,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    /**
     * Update a class session.
     *
     * @param string $learningMode
     * @param int $sessionId
     * @param array $data
     * @param bool $convertToManual
     *
     * @return void
     */
    public function updateSession(
        string $learningMode,
        int $sessionId,
        array $data,
        bool $convertToManual = false
    ): void {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;
        $values = [
            $online ? 'ngay_hoc' : 'ngay' => $data['session_date'],
            'gio_bat_dau' => $data['start_time'],
            'gio_ket_thuc' => $data['end_time'],
            'updated_at' => Carbon::now(),
        ];

        if (array_key_exists('noi_dung', $data)) {
            $values[$online ? 'noi_dung_giang' : 'noi_dung'] = $data['noi_dung'];
        }

        if ($online) {
            if ($convertToManual) {
                $values['schedule_source'] = CenterClassScheduleConstants::SOURCE_MANUAL;
            }

            if (array_key_exists('meeting_url', $data)) {
                $values['meeting_url'] = !empty($data['meeting_url']) ? $data['meeting_url'] : null;
            }

            if (!empty($data['meeting_platform'])) {
                $values['meeting_platform'] = $data['meeting_platform'];
            }

            $currentGhiChu = (string)DB::table('table_center_online_session')->where('id', $sessionId)->value('ghi_chu');
            $isBuTag = (array_key_exists('is_bu', $data) ? !empty($data['is_bu']) : str_contains($currentGhiChu, '[is_bu]')) ? '[is_bu]' : '';
            $teacherTag = '';

            if (!empty($data['email_gv'])) {
                $teacherTag = '[gv:' . $data['email_gv'] . ']';
            }

            $cleanGhiChu = trim(preg_replace('/\[(is_bu|gv:[^\]]+)\]/', '', $currentGhiChu));
            $finalGhiChu = trim($cleanGhiChu . ' ' . $isBuTag . $teacherTag);
            $values['ghi_chu'] = !empty($finalGhiChu) ? $finalGhiChu : null;
        } else {
            if (array_key_exists('is_bu', $data)) {
                $values['is_bu'] = (bool)$data['is_bu'];
            }

            if (!empty($data['email_gv'])) {
                $values['email_gv'] = $data['email_gv'];
            }

            if (array_key_exists('room', $data)) {
                $values['phong_hoc'] = !empty($data['room']) ? $data['room'] : null;
            }

            if (array_key_exists('meeting_url', $data)) {
                $values['link_meeting'] = !empty($data['meeting_url']) ? $data['meeting_url'] : null;
            }
        }

        DB::table($online ? 'table_center_online_session' : 'table_center_lich_day')
            ->where('id', $sessionId)
            ->update($values);
    }

    /**
     * Cancel a class session.
     *
     * @param string $learningMode
     * @param int $sessionId
     * @param Carbon $timestamp
     *
     * @return void
     */
    public function cancelSession(
        string $learningMode,
        int $sessionId,
        Carbon $timestamp,
        bool $preserveScheduleSlot = false
    ): void
    {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;
        $table = $online ? 'table_center_online_session' : 'table_center_lich_day';
        $values = [
            'trang_thai' => $online
                ? CenterClassSessionConstants::SESSION_STATUS_CANCELLED
                : CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            'updated_at' => $timestamp,
        ];

        if ($online && $preserveScheduleSlot) {
            $values['ghi_chu'] = DB::raw("CONCAT(COALESCE(ghi_chu, ''), '[cancelled_schedule_slot]')");
        }

        DB::table($table)
            ->where('id', $sessionId)
            ->update($values);
    }

    /**
     * Delete a manual class session.
     *
     * @param string $learningMode
     * @param int $sessionId
     *
     * @return void
     */
    public function deleteManualSession(string $learningMode, int $sessionId): void
    {
        $online = CenterLearningModeConstants::ONLINE_MODE === $learningMode;

        DB::table($online ? 'table_center_online_session' : 'table_center_lich_day')
            ->where('id', $sessionId)
            ->delete();
    }
}

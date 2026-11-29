<?php

namespace App\Repository\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassLifecycleConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LiveSessionRepository
{
    /**
     * Check whether a guest can use an existing seat or take a new one.
     *
     * @param int $sessionId
     * @param string $guestId
     * @param int $limit
     *
     * @return bool
     */
    public function canAdmitBbbGuest(int $sessionId, string $guestId, int $limit): bool
    {
        $admissions = DB::table('table_center_bbb_guest_admissions')->where('session_id', $sessionId);

        return $admissions->count() < $limit || $admissions->where('guest_id', $guestId)->exists();
    }

    /**
     * Admit a guest without exceeding the session quota on concurrent requests.
     *
     * @param int $sessionId
     * @param string $guestId
     * @param int $limit
     *
     * @return bool
     */
    public function admitBbbGuest(int $sessionId, string $guestId, int $limit): bool
    {
        return DB::transaction(function () use ($sessionId, $guestId, $limit): bool {
            $session = DB::table('table_center_online_session')
                ->where('id', $sessionId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first(['id']);

            if (!$session) {
                return false;
            }

            $admissions = DB::table('table_center_bbb_guest_admissions')->where('session_id', $sessionId);

            if ((clone $admissions)->where('guest_id', $guestId)->exists()) {
                return true;
            }

            if ($admissions->count() >= $limit) {
                return false;
            }

            return $admissions->insert(['session_id' => $sessionId, 'guest_id' => $guestId]);
        }, 3);
    }

    /**
     * Track a guest-created room for scheduled cleanup without student attendance.
     *
     * @param int $sessionId
     *
     * @return void
     */
    public function markBbbPublicRoomCreated(int $sessionId): void
    {
        DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->whereNull('deleted_at')
            ->whereNull('actual_start_at')
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->update(['actual_start_at' => now(), 'updated_at' => now()]);
    }

    /**
     * Get the display and access fields required by BBB prejoin.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getBbbPrejoinSessionById(int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->where('session.id', $sessionId)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.trang_thai')
                    ->orWhere('class.trang_thai', '!=', CenterClassLifecycleConstants::STATUS_CANCELLED);
            })
            ->first([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_platform',
                'session.actual_start_at',
                'session.meeting_url AS link_meeting',
                'class.ten_lop',
                'class.cau_hinh_truc_tuyen',
                'config.room_type',
                DB::raw(
                    "TRIM(CONCAT(COALESCE(teacher.chucdanh, ''), ' ', "
                    . "COALESCE(teacher.hodem, ''), ' ', COALESCE(teacher.ten, ''))) AS teacher_name"
                ),
            ]);
    }

    /**
     * Get session with classroom config by session ID.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getSessionWithConfigById(int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS s')
            ->leftJoin('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'c.id', '=', 'cfg.center_lhp_id')
            ->where('s.id', $sessionId)
            ->whereNull('s.deleted_at')
            ->whereNull('c.deleted_at')
            ->where(function ($query): void {
                $query->whereNull('c.trang_thai')
                    ->orWhere('c.trang_thai', '!=', CenterClassLifecycleConstants::STATUS_CANCELLED);
            })
            ->select(
                's.*',
                'c.ten_lop',
                'c.id_gv',
                'c.cau_hinh_truc_tuyen',
                'cfg.room_type',
                'cfg.room_name',
                'cfg.enable_chat',
                'cfg.enable_screen_share',
                'cfg.enable_whiteboard',
                'cfg.jitsi_teacher_perms',
                'cfg.jitsi_student_perms',
                'cfg.max_participants'
            )
            ->first();
    }

    /**
     * Get recordings by class ID.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getRecordingsByClassId(int $classId): Collection
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->whereNotNull('recording_url')
            ->where('recording_url', '!=', '')
            ->orderBy('ngay_hoc', 'desc')
            ->select('id', 'ngay_hoc', 'gio_bat_dau', 'gio_ket_thuc', 'recording_url', 'noi_dung_giang', 'ghi_chu')
            ->get();
    }

    /**
     * Get a single session's recording by session ID.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getRecordingBySessionId(int $sessionId): ?object
    {
        return DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->whereNotNull('recording_url')
            ->where('recording_url', '!=', '')
            ->select('id', 'center_lhp_id', 'ngay_hoc', 'gio_bat_dau', 'gio_ket_thuc', 'recording_url', 'noi_dung_giang', 'ghi_chu')
            ->first();
    }

    /**
     * Get teacher class IDs.
     *
     * @param string $email
     *
     * @return array
     */
    public function getTeacherClassIds(string $email): array
    {
        $gv = DB::table('table_giangvien')->where('email', $email)->first();

        if (!$gv) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->where(function ($q) use ($gv) {
                $q->where('id_gv', $gv->id)->orWhere('id_gv2', $gv->id);
            })
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('id')->toArray();
    }

    /**
     * Get student class IDs.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentClassIds(string $masv): array
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('enrollment.center_lhp_id')
            ->toArray();
    }

    /**
     * Check whether a teacher is assigned to a class.
     *
     * @param int $classId
     * @param string $email
     *
     * @return bool
     */
    public function isTeacherAssignedToClass(int $classId, string $email): bool
    {
        return DB::table('table_center_lophocphan AS class')
            ->join('table_giangvien AS teacher', function ($join): void {
                $join->on(function ($assignment): void {
                    $assignment->whereColumn('class.id_gv', 'teacher.id')
                        ->orWhereColumn('class.id_gv2', 'teacher.id')
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(class.gv_chinh_json), class.gv_chinh_json, '[]'), CAST(teacher.id AS CHAR))")
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(class.gv_chinh_json), class.gv_chinh_json, '[]'), JSON_QUOTE(CAST(teacher.id AS CHAR)))")
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(class.gv_phu_json), class.gv_phu_json, '[]'), CAST(teacher.id AS CHAR))")
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(class.gv_phu_json), class.gv_phu_json, '[]'), JSON_QUOTE(CAST(teacher.id AS CHAR)))");
                });
            })
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->whereRaw('LOWER(teacher.email) = ?', [strtolower(trim($email))])
            ->exists();
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param int $classId
     * @param string $studentCode
     *
     * @return bool
     */
    public function isStudentEnrolledInClass(int $classId, string $studentCode): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.masv', $studentCode)
            ->where('enrollment.trang_thai', 0)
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
     * Get today sessions by class IDs.
     *
     * @param array $classIds
     * @param string $today
     *
     * @return Collection
     */
    public function getTodaySessionsByClassIds(array $classIds, string $today): Collection
    {
        $closedStatuses = CenterClassSessionConstants::CLOSED_SESSION_STATUSES;

        return DB::table('table_center_online_session AS s')
            ->leftJoin('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'c.id', '=', 'cfg.center_lhp_id')
            ->whereIn('s.center_lhp_id', $classIds)
            ->where('s.ngay_hoc', $today)
            ->whereNull('s.deleted_at')
            ->whereNull('c.deleted_at')
            ->where(function ($q) {
                $q->whereNull('c.trang_thai')
                    ->orWhere('c.trang_thai', '!=', CenterClassLifecycleConstants::STATUS_CANCELLED);
            })
            ->where(function ($q) use ($closedStatuses) {
                $q->whereNull('s.trang_thai')->orWhereNotIn('s.trang_thai', $closedStatuses);
            })
            ->select('s.*', 'c.ten_lop', 'c.cau_hinh_truc_tuyen', 'cfg.room_type')
            ->orderByRaw(
                'CASE WHEN s.gio_bat_dau <= ? AND (s.gio_ket_thuc IS NULL OR s.gio_ket_thuc >= ?) THEN 0 ELSE 1 END',
                [now()->format('H:i:s'), now()->format('H:i:s')]
            )
            ->orderBy('s.gio_bat_dau')
            ->get();
    }

    /**
     * Get basic session by ID.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getSessionById(int $sessionId): ?object
    {
        return DB::table('table_center_online_session')->where('id', $sessionId)->first();
    }

    /**
     * Update session recording URL.
     *
     * @param int $sessionId
     * @param string $recordingUrl
     *
     * @return void
     */
    public function updateRecordingUrl(int $sessionId, string $recordingUrl): void
    {
        DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'recording_url' => $recordingUrl,
                'updated_at' => now(),
            ]);
    }
}

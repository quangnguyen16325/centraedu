<?php

namespace App\Repository\Api;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GiangVienApiRepository
{
    /**
     * Update the avatar of an active authenticated mobile profile.
     *
     * @param int $profileId
     * @param string $url
     *
     * @return bool
     */
    public function updateMobileAvatar(int $profileId, string $url): bool
    {
        return DB::table('table_giangvien')->where('id', $profileId)->whereNull('deleted_at')
            ->update(['avatar_url' => $url]) > 0;
    }

    /**
     * Get participant-visible class identifiers assigned to a teacher.
     *
     * @param int $teacherId
     *
     * @return array
     */
    public function getVisibleTeacherClassIds(int $teacherId): array
    {
        return DB::table('table_center_lophocphan')
            ->where(fn (Builder $query) => $query->where('id_gv', $teacherId)->orWhere('id_gv2', $teacherId))
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('id')
            ->map(static fn ($id): int => (int)$id)
            ->all();
    }

    /**
     * Get basic student list for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassStudentsList(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->where('sl.center_lhp_id', $classId)
            ->where('sl.trang_thai', 0)
            ->select('sv.masv', 'sv.hodem', 'sv.ten', 'sv.email', 'sv.avatar_url')
            ->orderBy('sv.ten')
            ->get();
    }

    /**
     * Get online sessions for classes within date range.
     *
     * @param array $classIds
     * @param string $from
     * @param string $to
     *
     * @return Collection
     */
    public function getOnlineSessionsByClassIds(array $classIds, string $from, string $to): Collection
    {
        $cancelledStatuses = [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ];

        return DB::table('table_center_online_session AS os')
            ->join('table_center_lophocphan AS c', 'os.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'c.id', '=', 'cfg.center_lhp_id')
            ->whereIn('os.center_lhp_id', $classIds)
            ->whereBetween('os.ngay_hoc', [$from, $to])
            ->whereNull('os.deleted_at')
            ->whereNull('c.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->where(function (Builder $query) use ($cancelledStatuses): void {
                $query->whereNull('os.trang_thai')
                    ->orWhereNotIn(DB::raw('LOWER(TRIM(os.trang_thai))'), $cancelledStatuses);
            })
            ->where(function (Builder $query): void {
                $query->whereNull('c.trang_thai')
                    ->orWhere('c.trang_thai', '!=', CenterClassLifecycleConstants::STATUS_CANCELLED);
            })
            ->select('os.*', 'c.ten_lop', 'cfg.room_type')
            ->orderBy('os.ngay_hoc')
            ->orderBy('os.gio_bat_dau')
            ->get();
    }

    /**
     * Count total active students across multiple classes.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countTotalStudentsInClasses(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 0)
            ->distinct('masv')
            ->count('masv');
    }

    /**
     * Count total past sessions across multiple classes.
     *
     * @param array $classIds
     * @param string $date
     *
     * @return int
     */
    public function countPastSessionsInClasses(array $classIds, string $date): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->where('ngay_hoc', '<', $date)
            ->count();
    }

    /**
     * Update teacher record by id.
     *
     * @param int $teacherId
     * @param array $data
     *
     * @return int
     */
    public function updateTeacher(int $teacherId, array $data): int
    {
        return DB::table('table_giangvien')
            ->where('id', $teacherId)
            ->update($data);
    }

    /**
     * Get teacher record by id.
     *
     * @param int $teacherId
     *
     * @return object|null
     */
    public function getTeacherById(int $teacherId): ?object
    {
        return DB::table('table_giangvien')
            ->where('id', $teacherId)
            ->first();
    }

    /**
     * Get detailed student list for a class with final score.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassStudentsWithScore(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->where('sl.center_lhp_id', $classId)
            ->where('sl.trang_thai', 0)
            ->select('sv.masv', 'sv.hodem', 'sv.ten', 'sv.email', 'sv.dienthoai', 'sv.avatar_url', 'sl.diem_cuoi_ky', 'sl.ngay_dang_ky')
            ->orderBy('sv.ten')
            ->get();
    }

    /**
     * Get attendance summary keyed by masv for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getAttendanceSummaryByClassId(int $classId): Collection
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->selectRaw("masv, SUM(trang_thai='present') as present, SUM(trang_thai='absent') as absent, SUM(trang_thai='late') as late, COUNT(*) as total")
            ->groupBy('masv')
            ->get()
            ->keyBy('masv');
    }

    /**
     * Get teacher notifications.
     *
     * @param int $teacherId
     * @param int $limit
     *
     * @return Collection
     */
    public function getTeacherNotifications(int $teacherId, int $limit = 50): Collection
    {
        return DB::table('table_center_notification')
            ->where(function ($q) use ($teacherId) {
                $q->where('gv_id', $teacherId)
                    ->orWhere('target', 'all_teachers')
                    ->orWhere('target', 'all');
            })
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Count active students in class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function countClassStudents(int $classId): int
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 0)
            ->count();
    }

    /**
     * Count online sessions in class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function countClassSessions(int $classId): int
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->count();
    }

    /**
     * Count homeworks in class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function countClassHomeworks(int $classId): int
    {
        return DB::table('table_center_bai_tap')
            ->where('center_lhp_id', $classId)
            ->count();
    }

    /**
     * Get average final score for class.
     *
     * @param int $classId
     *
     * @return float
     */
    public function avgClassFinalScore(int $classId): float
    {
        return (float)DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 0)
            ->whereNotNull('diem_cuoi_ky')
            ->avg('diem_cuoi_ky');
    }

    /**
     * Count total attendance records in class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function countClassAttendanceTotal(int $classId): int
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->count();
    }

    /**
     * Count present attendance records in class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function countClassAttendancePresent(int $classId): int
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 'present')
            ->count();
    }

    /**
     * Insert notification record.
     *
     * @param array $data
     *
     * @return bool
     */
    public function insertNotification(array $data): bool
    {
        return DB::table('table_center_notification')->insert($data);
    }

    /**
     * Update or insert attendance record.
     *
     * @param int $classId
     * @param string $masv
     * @param string $date
     * @param string $status
     * @param string|null $note
     *
     * @return bool
     */
    public function updateOrInsertAttendance(int $classId, string $masv, string $date, string $status, ?string $note): bool
    {
        return DB::table('table_center_diemdanh')->updateOrInsert(
            [
                'masv' => $masv,
                'center_lhp_id' => $classId,
                'ngay' => $date,
            ],
            [
                'trang_thai' => $status,
                'ghi_chu' => $note,
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Update student final score in class.
     *
     * @param int $classId
     * @param string $masv
     * @param mixed $score
     * @param string|null $note
     *
     * @return bool
     */
    public function updateStudentFinalScore(int $classId, string $masv, mixed $score, ?string $note): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->update([
                'diem_cuoi_ky' => $score,
                'ghi_chu' => $note,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Get teaching history classes for teacher.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getTeachingHistoryClasses(int $teacherId): Collection
    {
        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->where(fn ($q) => $q->where('c.id_gv', $teacherId)->orWhere('c.id_gv2', $teacherId))
            ->whereNull('c.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select('c.id', 'c.ten_lop', 'kh.ten AS ten_khoa_hoc', 'c.ngay_bat_dau', 'c.ngay_ket_thuc', 'c.trang_thai')
            ->orderBy('c.ngay_bat_dau', 'desc')
            ->get();
    }

    /**
     * Get student counts keyed by class id.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getStudentCountsByClassIds(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 0)
            ->selectRaw('center_lhp_id, COUNT(*) as cnt')
            ->groupBy('center_lhp_id')
            ->pluck('cnt', 'center_lhp_id');
    }

    /**
     * Get class discussions.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassDiscussions(int $classId): Collection
    {
        return DB::table('table_center_discussions')
            ->where('center_lhp_id', $classId)
            ->whereNull('deleted_at')
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get discussion record by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getDiscussionById(int $id): ?object
    {
        return DB::table('table_center_discussions')->where('id', $id)->first();
    }

    /**
     * Update discussion pinned state.
     *
     * @param int $id
     * @param bool $isPinned
     *
     * @return bool
     */
    public function updateDiscussionPin(int $id, bool $isPinned): bool
    {
        return DB::table('table_center_discussions')
            ->where('id', $id)
            ->update(['is_pinned' => $isPinned, 'updated_at' => now()]) > 0;
    }

    /**
     * Get discussion reply by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getReplyById(int $id): ?object
    {
        return DB::table('table_center_discussion_replies')->where('id', $id)->first();
    }

    /**
     * Update reply answer state.
     *
     * @param int $id
     * @param bool $isAnswer
     *
     * @return bool
     */
    public function updateReplyAnswer(int $id, bool $isAnswer): bool
    {
        return DB::table('table_center_discussion_replies')
            ->where('id', $id)
            ->update(['is_answer' => $isAnswer, 'updated_at' => now()]) > 0;
    }

    /**
     * Insert discussion reply and return id.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertDiscussionReply(array $data): int
    {
        return DB::table('table_center_discussion_replies')->insertGetId($data);
    }

    /**
     * Increment reply count on discussion.
     *
     * @param int $discussionId
     *
     * @return int
     */
    public function incrementDiscussionReplyCount(int $discussionId): int
    {
        return DB::table('table_center_discussions')
            ->where('id', $discussionId)
            ->increment('reply_count');
    }
}

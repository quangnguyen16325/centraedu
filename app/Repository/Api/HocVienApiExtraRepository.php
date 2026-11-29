<?php

namespace App\Repository\Api;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HocVienApiExtraRepository
{
    /**
     * Mark one notification read for a student.
     *
     * @param int $notificationId
     * @param string $masv
     *
     * @return int
     */
    public function markNotificationRead(int $notificationId, string $masv): int
    {
        return DB::table('table_center_notification')
            ->where('id', $notificationId)
            ->where('masv', $masv)
            ->update(['is_read' => 1]);
    }

    /**
     * Find a student's wishlist entry for a course.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return object|null
     */
    public function findWishlistItem(string $masv, int $khoaHocId): ?object
    {
        return DB::table('table_center_wishlist')
            ->where('masv', $masv)
            ->where('khoa_hoc_id', $khoaHocId)
            ->first();
    }

    /**
     * Delete a wishlist entry by identifier.
     *
     * @param int $wishlistId
     *
     * @return void
     */
    public function deleteWishlistItem(int $wishlistId): void
    {
        DB::table('table_center_wishlist')->where('id', $wishlistId)->delete();
    }

    /**
     * Insert a wishlist entry.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return void
     */
    public function insertWishlistItem(string $masv, int $khoaHocId): void
    {
        DB::table('table_center_wishlist')->insert([
            'masv' => $masv,
            'khoa_hoc_id' => $khoaHocId,
            'created_at' => now(),
        ]);
    }

    /**
     * Get wishlisted courses for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getWishlistCourses(string $masv): Collection
    {
        return DB::table('table_center_wishlist AS w')
            ->join('table_center_khoa_hoc AS kh', 'w.khoa_hoc_id', '=', 'kh.id')
            ->where('w.masv', $masv)
            ->whereNull('kh.deleted_at')
            ->select('kh.id', 'kh.ten', 'kh.thumbnail', 'kh.hoc_phi', 'kh.rating', 'kh.mo_ta_ngan')
            ->orderBy('w.created_at', 'desc')
            ->get();
    }

    /**
     * Update student profile fields.
     *
     * @param string $masv
     * @param array $update
     *
     * @return void
     */
    public function updateStudentRecord(string $masv, array $update): void
    {
        DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->update($update);
    }

    /**
     * Get active class enrollments for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getActiveEnrollments(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS c', 'sl.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', 0)
            ->select('c.id AS class_id', 'c.ten_lop', 'kh.ten AS ten_khoa_hoc', 'sl.diem_cuoi_ky')
            ->get();
    }

    /**
     * Count lessons across a list of classes.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countLessonsByClasses(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return DB::table('table_center_lesson_contents')
            ->whereIn('center_lhp_id', $classIds)
            ->count();
    }

    /**
     * Count completed lessons for a student across a list of classes.
     *
     * @param string $masv
     * @param array $classIds
     *
     * @return int
     */
    public function countCompletedLessons(string $masv, array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', 'lesson')
            ->where('completed', 1)
            ->whereIn('content_id', function ($query) use ($classIds) {
                $query->select('id')
                    ->from('table_center_lesson_contents')
                    ->whereIn('center_lhp_id', $classIds);
            })
            ->count();
    }

    /**
     * Count homework assignments across a list of classes.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countHomeworkByClasses(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return DB::table('table_center_bai_tap')
            ->whereIn('center_lhp_id', $classIds)
            ->count();
    }

    /**
     * Count homework submissions by student.
     *
     * @param string $masv
     *
     * @return int
     */
    public function countSubmittedHomework(string $masv): int
    {
        return DB::table('table_center_bai_tap_nop')
            ->where('masv', $masv)
            ->count();
    }

    /**
     * Count quiz attempts by student.
     *
     * @param string $masv
     *
     * @return int
     */
    public function countQuizAttempts(string $masv): int
    {
        return DB::table('table_center_quiz_attempt')
            ->where('masv', $masv)
            ->count();
    }

    /**
     * Get attendance aggregate counts for a student across classes.
     *
     * @param string $masv
     * @param array $classIds
     *
     * @return object|null
     */
    public function getAttendanceAggregate(string $masv, array $classIds): ?object
    {
        if (empty($classIds)) {
            return null;
        }

        return DB::table('table_center_diemdanh')
            ->where('masv', $masv)
            ->whereIn('center_lhp_id', $classIds)
            ->selectRaw("COUNT(*) as total, SUM(trang_thai='present') as present")
            ->first();
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return bool
     */
    public function isActivelyEnrolledInClass(int $classId, string $masv): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->exists();
    }

    /**
     * Get top graded students in a class for the leaderboard.
     *
     * @param int $classId
     * @param int $limit
     *
     * @return Collection
     */
    public function getClassGradeLeaderboard(int $classId, int $limit = 20): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->where('sl.center_lhp_id', $classId)
            ->where('sl.trang_thai', 0)
            ->whereNotNull('sl.diem_cuoi_ky')
            ->select('sv.masv', 'sv.hodem', 'sv.ten', 'sv.avatar_url', 'sl.diem_cuoi_ky')
            ->orderBy('sl.diem_cuoi_ky', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get attendance history records for a student in a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return Collection
     */
    public function getAttendanceHistory(string $masv, int $classId): Collection
    {
        return DB::table('table_center_diemdanh')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->orderBy('ngay', 'desc')
            ->get();
    }

    /**
     * Get final grade records across all classes for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getFinalGrades(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS c', 'sl.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->where('sl.masv', $masv)
            ->select('c.id', 'c.ten_lop', 'kh.ten AS ten_khoa_hoc', 'sl.diem_cuoi_ky', 'sl.trang_thai', 'sl.ghi_chu')
            ->orderBy('sl.id', 'desc')
            ->get();
    }

    /**
     * Upsert session feedback submitted by a student.
     *
     * @param string $masv
     * @param int $classId
     * @param string $sessionDate
     * @param int $rating
     * @param array $tags
     * @param string|null $comment
     *
     * @return void
     */
    public function upsertSessionFeedback(
        string $masv,
        int $classId,
        string $sessionDate,
        int $rating,
        array $tags,
        ?string $comment
    ): void {
        DB::table('table_center_session_feedback')->updateOrInsert(
            ['masv' => $masv, 'center_lhp_id' => $classId, 'session_date' => $sessionDate],
            [
                'rating' => $rating,
                'tags' => json_encode($tags, JSON_UNESCAPED_UNICODE),
                'comment' => $comment,
                'created_at' => now(),
            ]
        );
    }
}

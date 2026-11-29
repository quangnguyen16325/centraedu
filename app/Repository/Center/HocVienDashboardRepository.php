<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HocVienDashboardRepository
{
    /**
     * @param array<int, int> $enrolledIds
     * @param string $masv
     *
     * @return int
     */
    public function getPendingQuizzesCount(array $enrolledIds, string $masv): int
    {
        if (empty($enrolledIds)) {
            return 0;
        }

        return DB::table('table_center_quiz')
            ->whereIn('center_lhp_id', $enrolledIds)
            ->where('status', 'published')
            ->whereNotIn('id', function ($q) use ($masv) {
                $q->select('quiz_id')->from('table_center_quiz_attempt')->where('masv', $masv);
            })->count();
    }

    /**
     * @param string $masv
     *
     * @return int
     */
    public function getTotalCertificatesCount(string $masv): int
    {
        return DB::table('table_center_certificate')->where('masv', $masv)->count();
    }

    /**
     * @param string $masv
     *
     * @return int
     */
    public function getCompletedLessonsCount(string $masv): int
    {
        return DB::table('table_center_progress')
            ->where('masv', $masv)->where('content_type', 'lesson')->where('completed', 1)->count();
    }

    /**
     * @return int
     */
    public function getTotalActiveLessonsCount(): int
    {
        return DB::table('table_center_baigiang')->where('is_active', 1)->count();
    }

    /**
     * @param string $masv
     *
     * @return array<int, int>
     */
    public function getCompletedLessonIds(string $masv): array
    {
        return DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', 'lesson')
            ->where('completed', 1)
            ->pluck('content_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();
    }

    /**
     * @param string $masv
     * @param array<int, int> $enrolledIds
     *
     * @return Collection
     */
    public function getStudentEnrollments(string $masv, array $enrolledIds): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS c', 'sl.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', function ($join): void {
                $join->on('p.id', '=', DB::raw('COALESCE(c.program_id, kh.program_id)'));
            })
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', 0)
            ->whereIn('sl.center_lhp_id', $enrolledIds)
            ->whereNull('c.deleted_at')
            ->select('sl.*', DB::raw('COALESCE(c.program_id, kh.program_id) AS program_id'), 'c.khoa_hoc_id', 'c.ten_lop', 'c.trang_thai AS class_status', 'kh.ten AS ten_khoa_hoc', 'p.so_buoi_hoc AS program_session_count')
            ->orderByRaw('COALESCE(sl.ngay_dang_ky, DATE(sl.created_at)) ASC')
            ->orderBy('sl.id')
            ->get();
    }

    /**
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassLessonContents(int $classId): Collection
    {
        return DB::table('table_center_lesson_contents AS lc')
            ->leftJoin('table_center_baigiang AS bg', 'lc.baigiang_id', '=', 'bg.id')
            ->where('lc.center_lhp_id', $classId)
            ->where('lc.is_active', 1)
            ->orderBy('lc.sort_order')
            ->orderBy('lc.id')
            ->select(
                'lc.id AS lesson_content_id',
                'lc.baigiang_id',
                'lc.title AS tieu_de',
                'lc.content_type',
                'bg.id AS bg_id',
                'bg.ten',
                'bg.loai',
                'bg.duration_seconds'
            )
            ->get();
    }

    /**
     * @param int $programId
     *
     * @return array<int, int>
     */
    public function getProgramMonhocIds(int $programId): array
    {
        return DB::table('table_center_program_hocphan')
            ->where('program_id', $programId)
            ->pluck('id_hocphan')
            ->toArray();
    }

    /**
     * @param array<int, int> $monhocIds
     *
     * @return Collection
     */
    public function getBaigiangByMonhocIds(array $monhocIds): Collection
    {
        if (empty($monhocIds)) {
            return collect();
        }

        return DB::table('table_center_baigiang')
            ->whereIn('monhoc_id', $monhocIds)
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();
    }

    /**
     * @param array<int, int> $classIds
     *
     * @return array<int, int>
     */
    public function getClassBaigiangLessonIds(array $classIds): array
    {
        $classIds = array_values(array_unique(array_filter(array_map('intval', $classIds))));

        if (empty($classIds)) {
            return [];
        }

        return DB::table('table_center_baigiang')
            ->whereIn('center_lhp_id', $classIds)
            ->where('is_active', 1)
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->all();
    }

    /**
     * @param string $masv
     * @param int $khoaHocId
     * @param array<int, string> $activeStatuses
     *
     * @return array<int, int>
     */
    public function getCourseStudentClassIds(string $masv, int $khoaHocId, array $activeStatuses): array
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS c', 'sl.center_lhp_id', '=', 'c.id')
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', 0)
            ->where('c.khoa_hoc_id', $khoaHocId)
            ->whereNull('c.deleted_at')
            ->whereIn('c.trang_thai', $activeStatuses)
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('sl.center_lhp_id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * @param string $masv
     *
     * @return array<int, string>
     */
    public function getStreakDates(string $masv): array
    {
        return DB::table('table_center_progress')
            ->where('masv', $masv)->where('completed', 1)
            ->selectRaw('DATE(updated_at) as d')->distinct()
            ->orderBy('d', 'desc')->limit(60)->pluck('d')->toArray();
    }

    /**
     * @param array<int, int> $enrolledIds
     * @param array<int, string> $activeStatuses
     *
     * @return array<int, int>
     */
    public function getEnrolledCourseIds(array $enrolledIds, array $activeStatuses): array
    {
        if (empty($enrolledIds)) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('id', $enrolledIds)
            ->whereNotNull('khoa_hoc_id')
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', $activeStatuses)
            ->pluck('khoa_hoc_id')
            ->unique()
            ->toArray();
    }

    /**
     * @param array<int, int> $visibleCourseIds
     *
     * @return Collection
     */
    public function getVisibleCourses(array $visibleCourseIds): Collection
    {
        if (empty($visibleCourseIds)) {
            return collect();
        }

        return DB::table('table_center_khoa_hoc AS kh')
            ->whereIn('kh.id', $visibleCourseIds)
            ->whereNull('kh.deleted_at')
            ->select('kh.*')
            ->orderBy('kh.id', 'desc')
            ->get();
    }

    /**
     * @param array<int, int> $enrolledIds
     * @param array<int, int> $courseIds
     * @param array<int, string> $activeStatuses
     *
     * @return Collection
     */
    public function getClassesByCourseIds(array $enrolledIds, array $courseIds, array $activeStatuses): Collection
    {
        if (empty($enrolledIds) || empty($courseIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS c')
            ->whereIn('c.id', $enrolledIds)
            ->whereIn('c.khoa_hoc_id', $courseIds)
            ->whereNull('c.deleted_at')
            ->whereIn('c.trang_thai', $activeStatuses)
            ->select('c.*')
            ->get()
            ->groupBy('khoa_hoc_id');
    }

    /**
     * @param array<int, int> $enrolledIds
     *
     * @return Collection
     */
    public function getOrphanClasses(array $enrolledIds): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->whereIn('c.id', $enrolledIds)
            ->whereNull('c.deleted_at')
            ->whereNull('c.khoa_hoc_id')
            ->select(
                'c.*',
                'p.ten AS ten_chuong_trinh',
                'hp.tenhocphan',
                DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"
            ))
            ->orderBy('c.id', 'desc')
            ->get();
    }

    /**
     * @param string $masv
     * @param array<int, int> $lessonIds
     *
     * @return array<int, string|null>
     */
    public function getLastAccessedByContentId(string $masv, array $lessonIds): array
    {
        $lessonIds = array_values(array_unique(array_filter(array_map('intval', $lessonIds))));

        if (empty($lessonIds)) {
            return [];
        }

        return DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', 'lesson')
            ->whereIn('content_id', $lessonIds)
            ->select('content_id', DB::raw('MAX(updated_at) AS last_accessed'))
            ->groupBy('content_id')
            ->pluck('last_accessed', 'content_id')
            ->mapWithKeys(fn ($value, $key) => [(int)$key => $value])
            ->all();
    }

    /**
     * @param string $masv
     * @param array<int, int> $enrolledIds
     *
     * @return Collection
     */
    public function getPendingHomework(string $masv, array $enrolledIds): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        return DB::table('table_center_baitap AS bt')
            ->leftJoin('table_center_lophocphan AS c', 'bt.center_lhp_id', '=', 'c.id')
            ->whereIn('bt.center_lhp_id', $enrolledIds)
            ->where('bt.han_nop', '>=', now())
            ->whereNotIn('bt.id', function ($q) use ($masv) {
                $q->select('baitap_id')->from('table_center_baitap_nop')->where('masv', $masv);
            })
            ->select('bt.*', 'c.ten_lop')
            ->orderBy('bt.han_nop')
            ->limit(5)->get();
    }
}

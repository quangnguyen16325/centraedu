<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterExportRepository
{
    /**
     * Get exam attempts filtered for CSV export.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return Collection
     */
    public function getExamResultsForExport(?int $classId, ?string $dateFrom, ?string $dateTo): Collection
    {
        $query = DB::table('table_center_exam_attempt AS ea')
            ->join('table_center_exam AS ex', 'ea.exam_id', '=', 'ex.id')
            ->join('table_sinhvien AS sv', DB::raw('ea.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('table_center_lophocphan AS lhp', 'ex.center_lhp_id', '=', 'lhp.id')
            ->select(
                'sv.masv',
                DB::raw("CONCAT(sv.hodem,' ',sv.ten) AS ho_ten"),
                'lhp.ten_lop',
                'ex.title AS ten_bai_thi',
                'ea.created_at AS ngay_thi',
                'ea.score AS diem',
                'ea.status',
                'ea.started_at',
                'ea.submitted_at'
            );

        if ($classId) {
            $query->where('ex.center_lhp_id', $classId);
        }

        if ($dateFrom) {
            $query->whereDate('ea.created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('ea.created_at', '<=', $dateTo);
        }

        return $query->orderBy('ea.created_at', 'desc')->orderBy('sv.masv')->get();
    }

    /**
     * Get leaderboard rows for CSV export.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return Collection
     */
    public function getLeaderboardForExport(?int $classId, ?string $dateFrom, ?string $dateTo): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS svl')
            ->join('table_sinhvien AS sv', DB::raw('svl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('table_center_lophocphan AS lhp', 'svl.center_lhp_id', '=', 'lhp.id')
            ->select(
                'sv.masv',
                DB::raw("CONCAT(sv.hodem,' ',sv.ten) AS ho_ten"),
                'lhp.ten_lop',
                DB::raw('COALESCE(svl.ngay_dang_ky, svl.created_at) AS ngay_tham_gia'),
                'svl.diem_cuoi_ky',
                DB::raw('(SELECT COUNT(*) FROM table_center_progress WHERE masv COLLATE utf8mb4_unicode_ci=sv.masv COLLATE utf8mb4_unicode_ci AND completed=1) AS progress_count'),
                DB::raw("(SELECT AVG(score) FROM table_center_quiz_attempt WHERE masv COLLATE utf8mb4_unicode_ci=sv.masv COLLATE utf8mb4_unicode_ci AND status='submitted') AS avg_quiz"),
                DB::raw('(SELECT COUNT(*) FROM table_center_homework_submission WHERE masv COLLATE utf8mb4_unicode_ci=sv.masv COLLATE utf8mb4_unicode_ci) AS hw_submitted')
            )
            ->where('svl.trang_thai', 0);

        if ($classId) {
            $query->where('svl.center_lhp_id', $classId);
        }

        if ($dateFrom) {
            $query->whereDate(DB::raw('COALESCE(svl.ngay_dang_ky, svl.created_at)'), '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate(DB::raw('COALESCE(svl.ngay_dang_ky, svl.created_at)'), '<=', $dateTo);
        }

        return $query->get();
    }

    /**
     * Get attendance statistics filtered for CSV export using bound parameters.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return Collection
     */
    public function getAttendanceForExport(?int $classId, ?string $dateFrom, ?string $dateTo): Collection
    {
        $sessionWhere = 'center_lhp_id = svl.center_lhp_id';
        $attWhere = 'masv COLLATE utf8mb4_unicode_ci = sv.masv COLLATE utf8mb4_unicode_ci AND center_lhp_id = svl.center_lhp_id';
        $dateSql = '';
        $dateBindings = [];

        if ($dateFrom) {
            $dateSql .= ' AND ngay >= ?';
            $dateBindings[] = $dateFrom;
        }

        if ($dateTo) {
            $dateSql .= ' AND ngay <= ?';
            $dateBindings[] = $dateTo;
        }

        $query = DB::table('table_center_sv_lophocphan AS svl')
            ->join('table_sinhvien AS sv', DB::raw('svl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('table_center_lophocphan AS lhp', 'svl.center_lhp_id', '=', 'lhp.id')
            ->select('sv.masv', DB::raw("CONCAT(sv.hodem,' ',sv.ten) AS ho_ten"), 'lhp.ten_lop')
            ->selectRaw(
                "GREATEST((SELECT COUNT(DISTINCT ngay) FROM table_center_diemdanh WHERE {$sessionWhere}{$dateSql}), (SELECT COUNT(*) FROM table_center_buoihoc WHERE center_lhp_id = svl.center_lhp_id)) AS total_sessions",
                $dateBindings
            )
            ->selectRaw(
                "(SELECT COUNT(*) FROM table_center_diemdanh WHERE {$attWhere}{$dateSql} AND trang_thai = 'present') AS present_count",
                $dateBindings
            )
            ->selectRaw(
                "(SELECT COUNT(*) FROM table_center_diemdanh WHERE {$attWhere}{$dateSql} AND trang_thai = 'absent') AS absent_count",
                $dateBindings
            )
            ->selectRaw(
                "(SELECT COUNT(*) FROM table_center_diemdanh WHERE {$attWhere}{$dateSql} AND trang_thai = 'late') AS late_count",
                $dateBindings
            )
            ->where('svl.trang_thai', 0);

        if ($classId) {
            $query->where('svl.center_lhp_id', $classId);
        }

        return $query->orderBy('lhp.ten_lop')->orderBy('sv.masv')->get();
    }

    /**
     * Get active center classes for export filter dropdown.
     *
     * @return Collection
     */
    public function getActiveClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->select('id', 'ten_lop')
            ->orderBy('ten_lop')
            ->get();
    }
}

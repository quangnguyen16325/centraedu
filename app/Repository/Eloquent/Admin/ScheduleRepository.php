<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\ScheduleRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScheduleRepository implements ScheduleRepositoryInterface
{
    /**
     * Get class schedules for a semester
     */
    public function getClassSchedules(int $academicYearId, int $semester): Collection
    {
        $schedules = DB::table('table_lophocphan')
            ->where('namhoc', $academicYearId)
            ->where('hocky', $semester)
            ->select('id', 'thu', 'tuan', 'tiet', 'lhp_id', 'tenlop', 'id_hocphan', 'id_gv', 'soluong')
            ->get();

        // If semester 2, also get semester 3 (summer)
        if (2 == $semester) {
            $summerSchedules = DB::table('table_lophocphan')
                ->where('namhoc', $academicYearId)
                ->where('hocky', 3)
                ->select('id', 'thu', 'tuan', 'tiet', 'lhp_id', 'tenlop', 'id_hocphan', 'id_gv', 'soluong')
                ->get();

            $schedules = $schedules->merge($summerSchedules);
        }

        return $schedules;
    }

    /**
     * Get class schedules with group info
     */
    public function getClassSchedulesWithGroups(int $academicYearId, int $semester): Collection
    {
        $schedules = DB::table('table_lophocphan')
            ->where('namhoc', $academicYearId)
            ->where('hocky', $semester)
            ->select('id', 'thu', 'tuan', 'tiet', 'lhp_id', 'tenlop', 'id_hocphan', 'id_gv', 'chianhom', 'soluong')
            ->get();

        if (2 == $semester) {
            $summerSchedules = DB::table('table_lophocphan')
                ->where('namhoc', $academicYearId)
                ->where('hocky', 3)
                ->select('id', 'thu', 'tuan', 'tiet', 'lhp_id', 'tenlop', 'id_hocphan', 'id_gv', 'chianhom', 'soluong')
                ->get();

            $schedules = $schedules->merge($summerSchedules);
        }

        return $schedules;
    }

    /**
     * Get exam schedules
     */
    public function getExamSchedules(int $academicYearId, int $semester): Collection
    {
        return collect(DB::select(
            "SELECT a.id, '' as id_gv, b.id AS hocphan_id, '' AS lhp_id, tenhocphan AS tenhocphan, '' AS tuan, d.phong_id as phong, a.ngaythi, d.xuat_thi as tiet, '' AS soluong, '' AS chucdanh, '' AS hodem, '' AS ten 
            FROM table_lichthi AS a, table_hocphan AS b, table_lichthi_hinhthuc AS c, table_lichthi_chitiet AS d 
            WHERE a.id = d.lichthi_id AND a.id_hocphan = b.id AND a.id_hinhthuc = c.id AND a.namhoc = ? AND a.hocky = ?",
            [$academicYearId, $semester]
        ));
    }

    /**
     * Get project defense schedules
     */
    public function getProjectDefenseSchedules(int $academicYearId, int $semester): Collection
    {
        return collect(DB::select(
            "SELECT a.id AS id, '' AS id_gv, '' AS hocphan_id, '' AS lhp_id, b.ten AS tenlop, a.ngaybatdau AS tuan, c.tenphong AS phong, '' AS thu, a.tiet, '' AS soluong, '' AS chucdanh, '' AS hodem, '' AS ten 
            FROM table_doan_hoidong AS a, table_doan_dot AS b, table_phong AS c, table_giangvien AS d, table_giangvien AS e 
            WHERE a.dot_id = b.id AND a.phong_id = c.id AND d.id = a.thanhvien1 AND e.id = a.thanhvien2 AND b.namhoc = ? AND b.hocky = ?",
            [$academicYearId, $semester]
        ));
    }
}

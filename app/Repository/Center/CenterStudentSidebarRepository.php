<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterStudentSidebarRepository
{
    /**
     * Get active classes for the student portal sidebar.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getActiveClassesForStudent(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', 0)
            ->whereNull('l.deleted_at')
            ->whereIn('l.trang_thai', ['active', 'dang_day'])
            ->select(
                'l.id',
                'l.ten_lop',
                'l.ma_lop',
                'l.so_luong_toi_da',
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ten_gv")
            )
            ->get();
    }

    /**
     * Get unsubmitted homework deadlines for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getUnsubmittedHomeworkDeadlines(string $masv): Collection
    {
        return DB::table('table_center_baitap_sinhvien AS bsv')
            ->join('table_center_baitap AS bt', 'bsv.baitap_id', '=', 'bt.id')
            ->where('bsv.masv', $masv)
            ->whereNull('bsv.nop_luc')
            ->select('bt.han_nop')
            ->get();
    }

    /**
     * Count unread center notifications visible to a student.
     *
     * @param string $masv
     *
     * @return int
     */
    public function countUnreadNotifications(string $masv): int
    {
        $enrolledClassIds = DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->pluck('center_lhp_id')
            ->all();

        return (int)DB::table('table_center_notification AS notification')
            ->leftJoin('table_center_notification_read AS notification_read', function ($join) use ($masv) {
                $join->on('notification_read.notification_id', '=', 'notification.id')
                    ->where('notification_read.masv', '=', $masv);
            })
            ->whereNull('notification_read.read_at')
            ->where(function ($query) use ($masv, $enrolledClassIds) {
                $query->whereIn('notification.target', ['all', 'all_students'])
                    ->orWhere(function ($classQuery) use ($enrolledClassIds) {
                        $classQuery->where('notification.target', 'class')
                            ->whereIn('notification.center_lhp_id', $enrolledClassIds);
                    })->orWhere(function ($studentQuery) use ($masv) {
                        $studentQuery->where('notification.target', 'student')
                            ->where('notification.masv', $masv);
                    });
            })
            ->count();
    }
}

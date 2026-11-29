<?php

namespace App\Repository\Center;

use App\Constants\CenterTeacherLeaveConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminTeacherLeaveRepository
{
    /**
     * Get approved leave email context.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getApprovalEmailContext(int $id): ?object
    {
        $leave = DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->where('bn.id', $id)
            ->select(
                'bn.gv_id',
                'bn.ngay_nghi',
                'bn.ly_do',
                'bn.created_at',
                'gv.email AS teacher_email',
                'gv.ma_gv AS teacher_code',
                DB::raw("TRIM(CONCAT(gv.hodem, ' ', gv.ten)) AS teacher_name")
            )
            ->first();

        if (!$leave) {
            return null;
        }

        $leave->sessions = DB::table('table_center_gv_baonghi AS bn')
            ->join('table_center_lophocphan AS c', 'bn.center_lhp_id', '=', 'c.id')
            ->where('bn.gv_id', $leave->gv_id)
            ->where('bn.ngay_nghi', $leave->ngay_nghi)
            ->where('bn.ly_do', $leave->ly_do)
            ->where('bn.created_at', $leave->created_at)
            ->where('bn.huy', false)
            ->whereIn('bn.trang_thai', CenterTeacherLeaveConstants::APPROVED_STATUSES)
            ->select(
                'bn.center_lhp_id',
                'bn.session_type',
                'bn.session_id',
                'bn.ngay_nghi',
                'c.ten_lop',
                'c.ma_lop'
            )
            ->get();

        return $leave;
    }

    /**
     * Get active student email addresses for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getActiveStudentEmailsForClass(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('student.masv COLLATE utf8mb4_unicode_ci'))
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->whereNotNull('student.email')
            ->where('student.email', '!=', '')
            ->distinct()
            ->pluck('student.email');
    }

    /**
     * Get scheduled time for a session.
     *
     * @param string $sessionType
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getSessionTime(string $sessionType, int $sessionId): ?object
    {
        if (!in_array($sessionType, ['online', 'offline'], true)) {
            return null;
        }

        $table = 'online' === $sessionType ? 'table_center_online_session' : 'table_center_lich_day';

        return DB::table($table)
            ->where('id', $sessionId)
            ->select('gio_bat_dau', 'gio_ket_thuc')
            ->first();
    }

    /**
     * Get all active teacher leave requests.
     *
     * @return Builder
     */
    public function getActiveLeavesQuery(): Builder
    {
        return DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->leftJoin('table_center_lophocphan AS c', 'bn.center_lhp_id', '=', 'c.id')
            ->select(
                'bn.id',
                'bn.gv_id',
                'bn.center_lhp_id',
                'bn.ngay_nghi',
                'bn.so_tiet_nghi',
                'bn.ly_do',
                'bn.trang_thai',
                'bn.created_at',
                DB::raw("CONCAT(gv.hodem,' ',gv.ten) AS ho_ten_gv"),
                'gv.email AS email_gv',
                'c.ten_lop AS ten_lop'
            )
            ->where('bn.huy', false)
            ->orderByDesc('bn.id');
    }

    /**
     * Get details of a single leave request.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getLeaveDetail(int $id): ?object
    {
        return DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->leftJoin('table_center_lophocphan AS c', 'bn.center_lhp_id', '=', 'c.id')
            ->select(
                'bn.id',
                'bn.gv_id',
                'bn.center_lhp_id',
                'bn.ngay_nghi',
                'bn.so_tiet_nghi',
                'bn.ly_do',
                'bn.trang_thai',
                'bn.created_at',
                'bn.duyet_boi',
                'bn.duyet_luc',
                DB::raw("CONCAT(gv.hodem,' ',gv.ten) AS ho_ten_gv"),
                'gv.email AS email_gv',
                'c.ten_lop AS ten_lop'
            )
            ->where('bn.id', $id)
            ->first();
    }
}

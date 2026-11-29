<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\BaseRepository;
use App\Repository\Contracts\Admin\LeaveRequestRepositoryInterface;
use Illuminate\Support\Facades\DB;

class LeaveRequestRepository extends BaseRepository implements LeaveRequestRepositoryInterface
{
    /**
     * Check if leave request already exists for given class and date
     */
    public function existsForClassAndDate($classId, $leaveDate)
    {
        $result = DB::select(
            'SELECT * FROM table_baonghi WHERE id_lhp = ? AND ngaybaonghi = ? AND huy = 0',
            [$classId, $leaveDate]
        );

        return count($result) > 0;
    }

    /**
     * Create a new leave request
     */
    public function createLeaveRequest($classId, $leaveDate, $reason)
    {
        DB::insert(
            'INSERT INTO table_baonghi(id_lhp, ngaybaonghi, thoidiembaonghi, lydo) VALUES(?, ?, ?, ?)',
            [$classId, $leaveDate, date('Y-m-d H:i:s'), $reason]
        );

        return DB::getPdo()->lastInsertId();
    }

    /**
     * Get class information by ID
     */
    public function getClassInfo($classId)
    {
        $result = DB::select('SELECT * FROM table_lophocphan WHERE id = ?', [$classId]);

        return !empty($result) ? $result[0] : null;
    }

    /**
     * Get teacher email for a class
     */
    public function getTeacherEmail($classId)
    {
        $result = DB::select(
            'SELECT DISTINCT(b.email) AS email, b.chucdanh, b.hodem, b.ten 
             FROM table_svlophocphan AS a, table_giangvien AS b, table_lophocphan AS c 
             WHERE a.idlop = c.id AND c.id_gv = b.id AND a.idlop = ?',
            [$classId]
        );

        return !empty($result) ? $result[0] : null;
    }

    /**
     * Get student emails for a class
     */
    public function getStudentEmails($classId)
    {
        return DB::select(
            'SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b 
             WHERE a.masv = b.masv AND a.idlop = ?',
            [$classId]
        );
    }

    /**
     * Get leave requests for a specific date
     */
    public function getLeaveRequestsByDate($date, $academicYearId, $semester)
    {
        $dateStart = $date;
        $dateEnd = date('Y-m-d', strtotime($date . ' +1 day'));

        return DB::select(
            'SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, 
                    a.tiet, b.ngaybaonghi 
             FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c 
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 
                   AND a.namhoc = ? AND a.hocky = ? 
                   AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? 
             ORDER BY b.ngaybaonghi DESC',
            [$academicYearId, $semester, $dateStart, $dateEnd]
        );
    }
}

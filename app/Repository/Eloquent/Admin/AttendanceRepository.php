<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\BaseRepository;
use App\Repository\Contracts\Admin\AttendanceRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Entity\Sinhvien;
use App\Entity\Lopsinhhoat;
use App\Entity\Giangvien;
use App\Entity\User;

class AttendanceRepository extends BaseRepository implements AttendanceRepositoryInterface
{
    /**
     * Get students by class ID
     */
    public function getStudentsByClass($classId)
    {
        return Sinhvien::query()->select(
            'table_sinhvien.id',
            'table_sinhvien.hodem',
            'table_sinhvien.ten',
            'table_sinhvien.masv',
            'table_sinhvien.ngaysinh'
        )
            ->where('lopsh_id', $classId)
            ->orderBy('ten')
            ->get()
            ->toArray();
    }

    /**
     * Get class information by ID
     */
    public function getClassInfo($classId)
    {
        return Lopsinhhoat::query()->select('tenlop')
            ->where('id', $classId)
            ->first();
    }

    /**
     * Get attendance statistics for all classes
     */
    public function getAttendanceStatistics($academicYearId, $semester, $departmentId = null)
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $semester)
            ->where('table_lophocphan.namhoc', $academicYearId)
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50);

        if (null != $departmentId) {
            $query = $query->where('table_giangvien.phongban_id', $departmentId);
        }

        return $query->orderBy('id_gv')
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_lophocphan.lhp_id',
                'chucdanh',
                'phone',
                'hodem',
                'ten',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->get()
            ->toArray();
    }

    /**
     * Get teacher by email
     */
    public function getTeacherByEmail(string $email)
    {
        return Giangvien::query()->select('id', 'hodem', 'ten', 'email')
            ->where('email', $email)
            ->first();
    }

    /**
     * Get teacher by username
     */
    public function getTeacherByUsername(string $username)
    {
        return Giangvien::query()->select('id', 'hodem', 'ten', 'email')
            ->where('username', $username)
            ->first();
    }

    /**
     * Get user level by username
     */
    public function getUserLevel(string $username)
    {
        return User::query()->select('id', 'level')->where('username', $username)->first();
    }
}

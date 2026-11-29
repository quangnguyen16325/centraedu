<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\AttendanceStatisticsRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Entity\Sinhvien;
use App\Entity\Lopsinhhoat;
use App\Entity\Giangvien;
use App\Entity\User;

class AttendanceStatisticsRepository implements AttendanceStatisticsRepositoryInterface
{
    // Excluded course IDs (hardcoded in original controller)
    private const EXCLUDED_COURSE_IDS = [33, 18, 8, 63, 50];

    /**
     * Get students by class ID
     */
    public function getStudentsByClassId(int $classId): Collection
    {
        $students = Sinhvien::query()->select(
            'table_sinhvien.id',
            'table_sinhvien.hodem',
            'table_sinhvien.ten',
            'table_sinhvien.masv',
            'table_sinhvien.ngaysinh'
        )
            ->where('lopsh_id', $classId)
            ->orderBy('ten')
            ->get();

        if (0 === $students->count()) {
            // Fallback: try seeing if this is a Lophocphan ID
            $students = Sinhvien::query()->join('table_svlophocphan', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
                ->where('table_svlophocphan.idlop', $classId)
                ->select(
                    'table_sinhvien.id',
                    'table_sinhvien.hodem',
                    'table_sinhvien.ten',
                    'table_sinhvien.masv',
                    'table_sinhvien.ngaysinh',
                    'table_svlophocphan.diem_phu'
                )
                ->orderBy('table_sinhvien.ten')
                ->get();
        }

        return $students;
    }

    /**
     * Get class by ID
     */
    public function getClassById(int $classId): ?object
    {
        $lop = Lopsinhhoat::query()->select('tenlop')
            ->where('id', $classId)
            ->first();

        if (!$lop) {
            $lop = DB::table('table_lophocphan')
                ->select('tenlop')
                ->where('id', $classId)
                ->first();
        }

        return $lop;
    }

    /**
     * Get class sections for attendance statistics
     */
    public function getClassSectionsForStatistics(int $academicYearId, int $semester, ?int $departmentId = null): Collection
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $semester)
            ->where('table_lophocphan.namhoc', $academicYearId);

        // Exclude specific course IDs
        foreach (self::EXCLUDED_COURSE_IDS as $courseId) {
            $query->where('table_lophocphan.id_hocphan', '<>', $courseId);
        }

        // Filter by department if provided
        if (null !== $departmentId) {
            $query->where('table_giangvien.phongban_id', $departmentId);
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
            ->get();
    }

    /**
     * Get teacher by email
     */
    public function getTeacherByEmail(string $email): ?object
    {
        return Giangvien::query()->select('id', 'hodem', 'ten', 'email')
            ->where('email', $email)
            ->first();
    }

    /**
     * Get teacher by username
     */
    public function getTeacherByUsername(string $username): ?object
    {
        return Giangvien::query()->select('id', 'hodem', 'ten')
            ->where('username', $username)
            ->first();
    }

    /**
     * Get user level by username
     */
    public function getUserLevel(string $username): ?object
    {
        return User::query()->select('id', 'level')->where('username', $username)->first();
    }
}

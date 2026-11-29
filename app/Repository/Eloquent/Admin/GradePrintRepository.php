<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\GradePrintRepositoryInterface;
use Illuminate\Support\Collection;
use App\Entity\SVlophocphan;
use App\Entity\Sinhvien;
use App\Entity\Namhoc;

class GradePrintRepository implements GradePrintRepositoryInterface
{
    /**
     * Get all grades for a student (all semesters, passing grades only)
     */
    public function getAllPassingGrades(string $studentId): Collection
    {
        return SVlophocphan::query()->select('*')
            ->join('table_hocphan', 'table_hocphan.id', 'hocphan_id')
            ->where('masv', $studentId)
            ->whereNotNull('diemt4')
            ->where('diemt4', '!=', 'F')
            ->where('ishocvu', 0)
            ->get();
    }

    /**
     * Get grades for a student by academic year (passing grades only)
     */
    public function getGradesByAcademicYear(string $studentId, int $academicYearId): Collection
    {
        return SVlophocphan::query()->select('*')
            ->join('table_hocphan', 'table_hocphan.id', 'hocphan_id')
            ->where('masv', $studentId)
            ->whereNotNull('diemt4')
            ->where('ishocvu', 0)
            ->where('diemt4', '!=', 'F')
            ->where('namhoc', $academicYearId)
            ->get();
    }

    /**
     * Get grades for a student by semester (passing grades only)
     */
    public function getGradesBySemester(string $studentId, int $academicYearId, int $semester): Collection
    {
        return SVlophocphan::query()->select('*')
            ->join('table_hocphan', 'table_hocphan.id', 'hocphan_id')
            ->where('masv', $studentId)
            ->where('namhoc', $academicYearId)
            ->where('ishocvu', 0)
            ->whereNotNull('diemt4')
            ->where('diemt4', '!=', 'F')
            ->where('hocky', $semester)
            ->get();
    }

    /**
     * Get student full information
     */
    public function getStudentFullInfo(string $studentId): ?object
    {
        return Sinhvien::query()->select('*')
            ->where('masv', $studentId)
            ->join('table_khoahoc', 'khoahoc_id', 'table_khoahoc.id')
            ->join('table_lopsh', 'table_lopsh.id', 'lopsh_id')
            ->join('table_nganh', 'table_nganh.id', 'nganh_id')
            ->first();
    }

    /**
     * Get academic year by ID
     */
    public function getAcademicYearById(int $id): ?object
    {
        return Namhoc::query()->find($id);
    }
}

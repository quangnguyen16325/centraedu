<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\ExamPostponementRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Entity\SVlophocphan;
use App\Entity\Sinhvien;
use App\Entity\Hoanthi;

class ExamPostponementRepository implements ExamPostponementRepositoryInterface
{
    /**
     * Get student course registrations with postponement status
     */
    public function getStudentCoursesWithPostponement(string $studentId, int $academicYearId, int $semester): Collection
    {
        return SVlophocphan::query()->select(
            'tenlop',
            'table_svlophocphan.*',
            'table_hoanthi.masv as hoanthi'
        )
            ->join('table_lophocphan', 'table_lophocphan.id', 'idlop')
            ->leftJoin('table_hoanthi', function ($join) {
                $join->on('table_hoanthi.masv', '=', 'table_svlophocphan.masv');
                $join->on('table_hoanthi.idlop', '=', 'table_svlophocphan.idlop');
            })
            ->where('table_svlophocphan.masv', $studentId)
            ->where('table_lophocphan.namhoc', $academicYearId)
            ->where('table_lophocphan.hocky', $semester)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('table_lophocphan.id')
            ->get();
    }

    /**
     * Get student information
     */
    public function getStudentInfo(string $studentId): ?object
    {
        return Sinhvien::query()->select('*')
            ->where('masv', $studentId)
            ->join('table_lopsh', 'table_lopsh.id', 'lopsh_id')
            ->first();
    }

    /**
     * Check if postponement exists
     */
    public function postponementExists(string $studentId, int $classId): ?object
    {
        return Hoanthi::query()->select('id')
            ->where('masv', $studentId)
            ->where('idlop', $classId)
            ->first();
    }

    /**
     * Create exam postponement
     */
    public function createPostponement(string $studentId, int $classId, string $reason): bool
    {
        return (bool)DB::table('table_hoanthi')->insert([
            'masv' => $studentId,
            'idlop' => $classId,
            'lydo' => $reason,
        ]);
    }

    /**
     * Delete exam postponement
     */
    public function deletePostponement(string $studentId, int $classId): bool
    {
        return DB::table('table_hoanthi')
            ->where(['masv' => $studentId, 'idlop' => $classId])
            ->delete() > 0;
    }
}

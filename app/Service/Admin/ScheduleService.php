<?php

namespace App\Service\Admin;

use App\DTO\Admin\CourseRegistration\ScheduleQueryDTO;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;

/**
 * ScheduleService
 *
 * Handles schedule display and queries
 * Extracted from DangKyTinChiController
 */
class ScheduleService
{
    /**
     * Get student schedule (TKB - Thời Khóa Biểu)
     * Replaces: getTKB()
     */
    public function getStudentSchedule(ScheduleQueryDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get academic year
        $academicYear = $this->getAcademicYear($dto->academicYearId);
        $semester = $dto->semester ?? $academicYear->hocky;

        // Get schedule data
        $schedule = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $dto->studentId)
            ->where('table_lophocphan.namhoc', $academicYear->id)
            ->where('table_lophocphan.hocky', $semester)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.id AS svid',
                'table_lophocphan.tenlop',
                'table_hocphan.sotc',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_giangvien.chucdanh',
                'tuan',
                'phong',
                'thu',
                'tiet'
            )
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        return [
            'schedule' => $schedule->toArray(),
            'academicYear' => $academicYear,
            'semester' => $semester,
        ];
    }

    /**
     * Get full schedule with all details
     * Replaces: getFullTKB()
     */
    public function getFullSchedule(ScheduleQueryDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get academic year
        $academicYear = $this->getAcademicYear($dto->academicYearId);
        $semester = $dto->semester ?? $academicYear->hocky;

        // Get full schedule with additional details
        $schedule = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $dto->studentId)
            ->where('table_lophocphan.namhoc', $academicYear->id)
            ->where('table_lophocphan.hocky', $semester)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.id AS svid',
                'table_lophocphan.id AS lop_id',
                'table_lophocphan.tenlop',
                'table_hocphan.id AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_giangvien.id AS gv_id',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_giangvien.chucdanh',
                'table_lophocphan.tuan',
                'table_lophocphan.phong',
                'table_lophocphan.thu',
                'table_lophocphan.tiet'
            )
            ->orderBy('table_svlophocphan.lanhoc')
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        // Group by day of week for better display
        $scheduleByDay = $this->groupScheduleByDay($schedule);

        return [
            'schedule' => $schedule->toArray(),
            'scheduleByDay' => $scheduleByDay,
            'academicYear' => $academicYear,
            'semester' => $semester,
        ];
    }

    /**
     * Get cross-enrollment statistics (học ghép)
     * Replaces: getThongKeHocGhep()
     */
    public function getCrossEnrollmentStatistics(int $academicYearId, int $semester): array
    {
        $academicYear = $this->getAcademicYear($academicYearId);
        /** @var \App\Entity\Namhoc $academicYear */

        // Get cross-enrollment data
        $crossEnrollment = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->where('table_lophocphan.namhoc', $academicYear->id)
            ->where('table_lophocphan.hocky', $semester)
            ->whereNotNull('table_lophocphan.lhp_id')
            ->select(
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_lophocphan.tenlop',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_lophocphan.thu',
                'table_lophocphan.tiet',
                'table_lophocphan.tuan'
            )
            ->orderBy('table_svlophocphan.masv')
            ->get();

        // Calculate statistics
        $stats = [
            'total_students' => $crossEnrollment->unique('masv')->count(),
            'total_courses' => $crossEnrollment->count(),
            'total_credits' => $crossEnrollment->sum('sotc'),
        ];

        return [
            'data' => $crossEnrollment->toArray(),
            'statistics' => $stats,
            'academicYear' => $academicYear,
            'semester' => $semester,
        ];
    }

    /**
     * Get detailed schedule for AJAX requests
     * Replaces: getAjaxDetailTKB()
     */
    public function getDetailedScheduleAjax(int $classId): array
    {
        $classDetails = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_lophocphan.id', $classId)
            ->select(
                'table_lophocphan.*',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_giangvien.chucdanh'
            )
            ->first();

        // Get students enrolled in this class
        $students = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $classId)
            ->select(
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.trangthai'
            )
            ->orderBy('table_svlophocphan.masv')
            ->get();

        return [
            'class' => $classDetails,
            'students' => $students->toArray(),
            'student_count' => $students->count(),
        ];
    }

    /**
     * Get academic year by ID or current
     */
    private function getAcademicYear(?int $id): object
    {
        if ($id) {
            return Namhoc::query()->findOrFail($id);
        }

        return Namhoc::query()->where('hienhanh', 1)->firstOrFail();
    }

    /**
     * Group schedule by day of week
     */
    private function groupScheduleByDay($schedule): array
    {
        $grouped = [];

        foreach ($schedule as $item) {
            $day = $item->thu ?? 0;

            if (!isset($grouped[$day])) {
                $grouped[$day] = [];
            }
            $grouped[$day][] = $item;
        }

        // Sort by day
        ksort($grouped);

        return $grouped;
    }
}

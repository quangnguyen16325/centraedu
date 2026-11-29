<?php

namespace App\Service\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Entity\Namhoc;

use App\Helpers\CacheHelper;
/**
 * RegistrationValidationService
 *
 * Handles validation logic for course registration
 * Extracted from DangKyTinChiController
 */
class RegistrationValidationService
{
    /**
     * Check curriculum roadmap compliance
     * Replaces: kiemtraroadmap()
     */
    public function checkRoadmapCompliance(int $classId): array
    {
        set_time_limit(0);

        // Get class details
        $class = DB::table('table_lophocphan')
            ->where('id', $classId)
            ->first();

        if (!$class) {
            throw new \Exception('Lớp học phần không tồn tại');
        }

        // Get current academic year
        $academicYear = Namhoc::where('hienhanh', 1)->first();

        // Load cached data
        $students = CacheHelper::get('config/sinhvien.json');
        $previousRegistrations = CacheHelper::get('config/svtungdangky.json');
        $curriculum = CacheHelper::get('config/khungchuongtrinh.json');

        // Get students in this class
        $classStudents = DB::table('table_svlophocphan')
            ->where('idlop', $classId)
            ->where('namhoc', $academicYear->id)
            ->where('hocky', $academicYear->hocky)
            ->get();

        // Get course details
        $courseDetails = DB::table('table_hocphan')
            ->where('id', $class->id_hocphan)
            ->first();

        // Check for prerequisite violations
        $violations = [];
        $prerequisiteCourseId = null;

        // Find prerequisite in curriculum
        foreach ($curriculum as $item) {
            if ($item->id_hocphan == $class->id_hocphan) {
                $prerequisiteCourseId = $item->hoctruoc ?? null;
                break;
            }
        }

        if ($prerequisiteCourseId) {
            foreach ($classStudents as $student) {
                $hasPrerequisite = false;

                // Check if student has taken prerequisite
                foreach ($previousRegistrations as $reg) {
                    if ($reg->masv == $student->masv && $reg->hocphan_id == $prerequisiteCourseId) {
                        $hasPrerequisite = true;
                        break;
                    }
                }

                if (!$hasPrerequisite) {
                    // Check for exemptions
                    $exemptions = DB::table('table_miengiam')
                        ->where('masv', $student->masv)
                        ->where('hocphan_id', $prerequisiteCourseId)
                        ->exists();

                    if (!$exemptions) {
                        $violations[] = [
                            'student_id' => $student->masv,
                            'prerequisite_id' => $prerequisiteCourseId,
                            'reason' => 'Chưa học học phần tiên quyết',
                        ];
                    }
                }
            }
        }

        return [
            'class' => $class,
            'course' => $courseDetails,
            'prerequisite_id' => $prerequisiteCourseId,
            'violations' => $violations,
            'violation_count' => count($violations),
        ];
    }

    /**
     * Check course substitutions
     * Replaces: kiemtrathaythe()
     */
    public function checkCourseSubstitutions(): array
    {
        set_time_limit(0);

        // Get current academic year
        $academicYear = Namhoc::where('hienhanh', 1)->first();

        // Get all substitute course IDs
        $substituteCourseIds = [];
        $substituteCourses = DB::select("SELECT id_hocphan_thaythe FROM table_khungchuongtrinh_hocphan WHERE id_hocphan_thaythe != ''");

        foreach ($substituteCourses as $course) {
            if (false !== strpos($course->id_hocphan_thaythe, '_')) {
                $parts = explode('_', $course->id_hocphan_thaythe);

                foreach ($parts as $part) {
                    if (0 != $part && !in_array($part, $substituteCourseIds)) {
                        $substituteCourseIds[] = $part;
                    }
                }
            } else {
                if (0 != $course->id_hocphan_thaythe && !in_array($course->id_hocphan_thaythe, $substituteCourseIds)) {
                    $substituteCourseIds[] = $course->id_hocphan_thaythe;
                }
            }
        }

        // Get classes for substitute courses
        if (empty($substituteCourseIds)) {
            return [
                'classes' => [],
                'substitute_count' => 0,
            ];
        }

        $substituteClasses = DB::table('table_lophocphan as a')
            ->join('table_giangvien as b', 'a.id_gv', '=', 'b.id')
            ->where('a.namhoc', $academicYear->id)
            ->where('a.hocky', $academicYear->hocky)
            ->whereIn('a.id_hocphan', $substituteCourseIds)
            ->select(
                'a.id AS lid',
                'a.*',
                'b.*',
                'a.id_hocphan AS hocphan_id',
                'a.id_gv AS gv_id',
                'b.chucdanh AS chucdanh2',
                'b.hodem AS hodem2',
                'b.ten as ten2'
            )
            ->get();

        return [
            'classes' => $substituteClasses->toArray(),
            'substitute_count' => $substituteClasses->count(),
            'substitute_course_ids' => $substituteCourseIds,
        ];
    }

    /**
     * Find students who haven't registered
     * Replaces: timsvchuadangky()
     */
    public function findStudentsNotRegistered(int $departmentId, int $majorId, int $academicYearId, int $semester): array
    {
        // Get all students in department/major
        $allStudents = DB::table('table_sinhvien')
            ->where('khoa_id', $departmentId)
            ->where('nganh_id', $majorId)
            ->where('trangthai', 1)
            ->select('masv', 'hodem', 'ten', 'lopsinhhoat')
            ->get();

        // Get students who have registered
        $registeredStudents = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->where('table_svlophocphan.namhoc', $academicYearId)
            ->where('table_svlophocphan.hocky', $semester)
            ->where('table_sinhvien.khoa_id', $departmentId)
            ->where('table_sinhvien.nganh_id', $majorId)
            ->select('table_svlophocphan.masv')
            ->distinct()
            ->pluck('masv')
            ->toArray();

        // Find students who haven't registered
        $notRegistered = [];

        foreach ($allStudents as $student) {
            if (!in_array($student->masv, $registeredStudents)) {
                $notRegistered[] = $student;
            }
        }

        return [
            'not_registered' => $notRegistered,
            'count' => count($notRegistered),
            'total_students' => $allStudents->count(),
            'registered_count' => count($registeredStudents),
        ];
    }

    /**
     * Search for student by ID or name
     * Replaces: timsinhvien()
     */
    public function searchStudent(string $query): array
    {
        $students = DB::table('table_sinhvien')
            ->where(function ($q) use ($query) {
                $q->where('masv', 'LIKE', "%{$query}%")
                  ->orWhere('hodem', 'LIKE', "%{$query}%")
                  ->orWhere('ten', 'LIKE', "%{$query}%");
            })
            ->where('trangthai', 1)
            ->select('id', 'masv', 'hodem', 'ten', 'lopsinhhoat', 'nganh_id', 'khoa_id')
            ->limit(50)
            ->get();

        return [
            'students' => $students->toArray(),
            'count' => $students->count(),
        ];
    }

    /**
     * Get registration course load by class
     * Replaces: getDKKLTheoLop()
     */
    public function getRegistrationCourseLoadByClass(int $classId): array
    {
        $class = DB::table('table_lophocphan')
            ->join('table_hocphan', 'table_lophocphan.id_hocphan', '=', 'table_hocphan.id')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where('table_lophocphan.id', $classId)
            ->select(
                'table_lophocphan.*',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_giangvien.hodem',
                'table_giangvien.ten'
            )
            ->first();

        if (!$class) {
            throw new \Exception('Lớp học phần không tồn tại');
        }

        // Get students in this class
        $students = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->where('table_svlophocphan.idlop', $classId)
            ->select(
                'table_svlophocphan.*',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.lopsinhhoat'
            )
            ->orderBy('table_svlophocphan.masv')
            ->get();

        return [
            'class' => $class,
            'students' => $students->toArray(),
            'student_count' => $students->count(),
            'total_credits' => $students->count() * ($class->sotc ?? 0),
        ];
    }
}

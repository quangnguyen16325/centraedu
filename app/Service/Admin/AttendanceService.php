<?php

namespace App\Service\Admin;

use App\Repository\Contracts\Admin\AttendanceRepositoryInterface;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
/**
 * Attendance Service - Reusable business logic for attendance management
 */
class AttendanceService
{
    private $attendanceRepository;

    public function __construct(AttendanceRepositoryInterface $attendanceRepository)
    {
        $this->attendanceRepository = $attendanceRepository;
    }

    /**
     * Get class attendance summary
     */
    public function getClassSummary(int $classId): array
    {
        if ($classId <= 0) {
            throw new \InvalidArgumentException(json_encode(['classId' => 'ID lớp không hợp lệ']));
        }

        $students = $this->attendanceRepository->getStudentsByClass($classId);
        $classInfo = $this->attendanceRepository->getClassInfo($classId);

        if (!$classInfo) {
            throw new \Exception('Không tìm thấy lớp học phần');
        }

        return [
            'success' => true,
            'data' => [
                'students' => $students,
                'class' => $classInfo,
            ],
        ];
    }

    /**
     * Get attendance statistics for all classes
     */
    public function getAttendanceStatistics(?int $departmentId = null): array
    {
        // Get current academic year info
        $namhoc = CacheHelper::get('config/namhoc.json');
        $nhHienhanh = CacheHelper::get('config/namhh.json');

        if (!$nhHienhanh) {
            throw new \Exception('Không tìm thấy năm học hiện hành');
        }

        // Get attendance statistics
        $classes = $this->attendanceRepository->getAttendanceStatistics(
            ($nhHienhanh->id ?? null),
            ($nhHienhanh->hocky ?? null),
            $departmentId
        );

        return [
            'success' => true,
            'data' => [
                'classes' => $classes,
                'academic_years' => $namhoc,
                'current_academic_year' => $nhHienhanh,
            ],
        ];
    }

    /**
     * Get attendance by department
     */
    public function getAttendanceByDepartment(int $academicYearId, int $semester, int $departmentId): array
    {
        if ($academicYearId <= 0 || $semester <= 0 || $departmentId <= 0) {
            throw new \InvalidArgumentException(json_encode([
                'params' => 'Tham số không hợp lệ',
            ]));
        }

        $classes = $this->attendanceRepository->getAttendanceStatistics(
            $academicYearId,
            $semester,
            $departmentId
        );

        return [
            'success' => true,
            'classes' => $classes,
            'count' => $classes->count(),
        ];
    }

    /**
     * Get teacher by email
     */
    public function getTeacherByEmail(string $email)
    {
        return $this->attendanceRepository->getTeacherByEmail($email);
    }

    /**
     * Get teacher by username
     */
    public function getTeacherByUsername(string $username)
    {
        return $this->attendanceRepository->getTeacherByUsername($username);
    }

    /**
     * Get user level by username
     */
    public function getUserLevel(string $username)
    {
        return $this->attendanceRepository->getUserLevel($username);
    }
}

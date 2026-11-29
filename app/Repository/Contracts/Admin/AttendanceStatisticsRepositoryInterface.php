<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface AttendanceStatisticsRepositoryInterface
{
    /**
     * Get students by class ID
     */
    public function getStudentsByClassId(int $classId): Collection;

    /**
     * Get class by ID
     */
    public function getClassById(int $classId): ?object;

    /**
     * Get class sections for attendance statistics
     */
    public function getClassSectionsForStatistics(int $academicYearId, int $semester, ?int $departmentId = null): Collection;

    /**
     * Get teacher by email
     */
    public function getTeacherByEmail(string $email): ?object;

    /**
     * Get teacher by username
     */
    public function getTeacherByUsername(string $username): ?object;
}

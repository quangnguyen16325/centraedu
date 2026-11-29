<?php

namespace App\Repository\Contracts\Admin;

interface AttendanceRepositoryInterface
{
    /**
     * Get students by class ID
     *
     * @param int $classId
     * @return array
     */
    public function getStudentsByClass($classId);

    /**
     * Get class information by ID
     *
     * @param int $classId
     * @return object|null
     */
    public function getClassInfo($classId);

    /**
     * Get attendance statistics for all classes
     *
     * @param int $academicYearId
     * @param int $semester
     * @param int|null $departmentId
     * @return array
     */
    public function getAttendanceStatistics($academicYearId, $semester, $departmentId = null);

    /**
     * Get teacher by email
     *
     * @param string $email
     * @return object|null
     */
    public function getTeacherByEmail(string $email);

    /**
     * Get teacher by username
     *
     * @param string $username
     * @return object|null
     */
    public function getTeacherByUsername(string $username);

    /**
     * Get user level by username
     *
     * @param string $username
     * @return object|null
     */
    public function getUserLevel(string $username);
}

<?php

namespace App\Repository\Contracts\Admin;

interface LeaveRequestRepositoryInterface
{
    /**
     * Check if leave request already exists for given class and date
     *
     * @param int $classId
     * @param string $leaveDate
     * @return bool
     */
    public function existsForClassAndDate($classId, $leaveDate);

    /**
     * Create a new leave request
     *
     * @param int $classId
     * @param string $leaveDate
     * @param string $reason
     * @return int Leave request ID
     */
    public function createLeaveRequest($classId, $leaveDate, $reason);

    /**
     * Get class information by ID
     *
     * @param int $classId
     * @return object|null
     */
    public function getClassInfo($classId);

    /**
     * Get teacher email for a class
     *
     * @param int $classId
     * @return object|null
     */
    public function getTeacherEmail($classId);

    /**
     * Get student emails for a class
     *
     * @param int $classId
     * @return array
     */
    public function getStudentEmails($classId);

    /**
     * Get leave requests for a specific date
     *
     * @param string $date
     * @param int $academicYearId
     * @param int $semester
     * @return array
     */
    public function getLeaveRequestsByDate($date, $academicYearId, $semester);
}

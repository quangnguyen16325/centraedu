<?php

namespace App\Handler\Admin\Attendance;

use App\Handler\BaseHandler;
use App\Service\Admin\AttendanceService;

class AttendanceHandler extends BaseHandler
{
    private $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Get class attendance summary
     */
    public function getClassSummary(int $classId): array
    {
        try {
            $result = $this->attendanceService->getClassSummary($classId);

            return $result['data'];
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            throw new \Exception(implode(', ', $errors));
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get attendance statistics for all classes
     */
    public function getAttendanceStatistics(?int $departmentId = null): array
    {
        try {
            $result = $this->attendanceService->getAttendanceStatistics($departmentId);

            return $result['data'];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get teacher by email
     */
    public function getTeacherByEmail(string $email)
    {
        return $this->attendanceService->getTeacherByEmail($email);
    }

    /**
     * Get teacher by username
     */
    public function getTeacherByUsername(string $username)
    {
        return $this->attendanceService->getTeacherByUsername($username);
    }

    /**
     * Get user level by username
     */
    public function getUserLevel(string $username)
    {
        return $this->attendanceService->getUserLevel($username);
    }
}

<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface ScheduleRepositoryInterface
{
    /**
     * Get class schedules for a semester
     */
    public function getClassSchedules(int $academicYearId, int $semester): Collection;

    /**
     * Get class schedules with group info
     */
    public function getClassSchedulesWithGroups(int $academicYearId, int $semester): Collection;

    /**
     * Get exam schedules
     */
    public function getExamSchedules(int $academicYearId, int $semester): Collection;

    /**
     * Get project defense schedules
     */
    public function getProjectDefenseSchedules(int $academicYearId, int $semester): Collection;
}

<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface CourseRepositoryInterface
{
    /**
     * Get all courses
     */
    public function getAllCourses(): Collection;

    /**
     * Get all courses with department info
     */
    public function getAllCoursesWithDepartment(): Collection;

    /**
     * Get course types (do an, gdtc, etc.)
     */
    public function getCourseTypes(): Collection;

    /**
     * Get courses by type
     */
    public function getCoursesByType(int $type): Collection;
}

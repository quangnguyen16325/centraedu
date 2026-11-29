<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface ExamPostponementRepositoryInterface
{
    /**
     * Get student course registrations with postponement status
     */
    public function getStudentCoursesWithPostponement(string $studentId, int $academicYearId, int $semester): Collection;

    /**
     * Get student information
     */
    public function getStudentInfo(string $studentId): ?object;

    /**
     * Check if postponement exists
     */
    public function postponementExists(string $studentId, int $classId): ?object;

    /**
     * Create exam postponement
     */
    public function createPostponement(string $studentId, int $classId, string $reason): bool;

    /**
     * Delete exam postponement
     */
    public function deletePostponement(string $studentId, int $classId): bool;
}

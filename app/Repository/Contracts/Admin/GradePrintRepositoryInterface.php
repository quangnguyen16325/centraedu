<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface GradePrintRepositoryInterface
{
    /**
     * Get all grades for a student (all semesters, passing grades only)
     */
    public function getAllPassingGrades(string $studentId): Collection;

    /**
     * Get grades for a student by academic year (passing grades only)
     */
    public function getGradesByAcademicYear(string $studentId, int $academicYearId): Collection;

    /**
     * Get grades for a student by semester (passing grades only)
     */
    public function getGradesBySemester(string $studentId, int $academicYearId, int $semester): Collection;

    /**
     * Get student full information
     */
    public function getStudentFullInfo(string $studentId): ?object;

    /**
     * Get academic year by ID
     */
    public function getAcademicYearById(int $id): ?object;
}

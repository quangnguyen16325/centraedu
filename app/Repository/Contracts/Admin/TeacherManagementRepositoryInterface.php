<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface TeacherManagementRepositoryInterface
{
    /**
     * Get all teachers with department info
     */
    public function getAllTeachersWithDepartment(): Collection;

    /**
     * Get all staff (teachers and administrative staff)
     */
    public function getAllStaff();

    /**
     * Get teachers by department slug
     */
    public function getTeachersByDepartmentSlug(string $slug): Collection;

    /**
     * Create a new teacher
     */
    public function createTeacher(array $data): object;

    /**
     * Update teacher information
     */
    public function updateTeacher(int $id, array $data): bool;

    /**
     * Get teacher by email
     */
    public function findByEmail(string $email): ?object;

    /**
     * Get teacher by username
     */
    public function findByUsername(string $username): ?object;

    /**
     * Get teacher by ID
     */
    public function findById(int $id): ?object;

    /**
     * Check if teacher has active classes
     */
    public function hasActiveClasses(int $id): bool;

    /**
     * Get filtered teachers
     */
    public function getFilteredTeachers(\App\DTO\Admin\Teacher\TeacherFilterDTO $filter);

    /**
     * Get teacher statistics
     */
    public function getStatistics(): array;

    /**
     * Delete teacher
     */
    public function deleteTeacher(int $id): bool;

    /**
     * Search teachers
     */
    public function search(string $query): Collection;
}

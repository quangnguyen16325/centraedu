<?php

namespace App\Repository\Contracts\Admin;

interface TeacherRoleRepositoryInterface
{
    /**
     * Create teacher role assignment
     */
    public function createRole(array $data): bool;

    /**
     * Update teacher role assignment
     */
    public function updateRole(int $teacherId, array $data): bool;

    /**
     * Get teacher role by teacher ID
     */
    public function getRoleByTeacherId(int $teacherId): ?object;
}

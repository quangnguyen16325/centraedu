<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface TeacherRepositoryInterface
{
    /**
     * Get all teachers
     */
    public function getAllTeachers(): Collection;

    /**
     * Get teachers with email
     */
    public function getTeachersWithEmail(): Collection;

    /**
     * Get teachers with full info including department
     */
    public function getTeachersFullInfo(): Collection;

    /**
     * Find teacher by email
     */
    public function findByEmail(string $email): ?object;
}

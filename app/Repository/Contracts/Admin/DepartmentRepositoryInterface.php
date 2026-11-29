<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface DepartmentRepositoryInterface
{
    /**
     * Get all departments
     */
    public function getAllDepartments(): Collection;

    /**
     * Get department by ID
     */
    public function getDepartmentById(int $id): ?object;

    /**
     * Get department by slug
     */
    public function findBySlug(string $slug): ?object;
}

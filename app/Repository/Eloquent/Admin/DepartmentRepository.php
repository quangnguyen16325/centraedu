<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\DepartmentRepositoryInterface;
use Illuminate\Support\Collection;
use App\Entity\Donvi;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    /**
     * Get all departments
     */
    public function getAllDepartments(): Collection
    {
        return Donvi::query()->select('*')->get();
    }

    /**
     * Get department by ID
     */
    public function getDepartmentById(int $id): ?object
    {
        return Donvi::query()->find($id);
    }

    /**
     * Get department by slug
     */
    public function findBySlug(string $slug): ?object
    {
        return Donvi::query()->where('slug', $slug)->first();
    }
}

<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface StudentRepositoryInterface
{
    /**
     * Get all students with basic info
     */
    public function getAllStudents(): Collection;

    /**
     * Get students with detailed information
     */
    public function getStudentsWithDetails(): Collection;

    /**
     * Get students with full information including parents
     */
    public function getStudentsFullInfo(): Collection;

    /**
     * Find student by student ID (masv)
     */
    public function findByMasv(string $masv): ?object;

    /**
     * Find student by email
     */
    public function findByEmail(string $email): ?object;
}

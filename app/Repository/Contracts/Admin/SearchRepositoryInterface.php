<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface SearchRepositoryInterface
{
    /**
     * Search students by name
     *
     * @param string $searchTerm The search term
     * @param int $limit Maximum number of results
     * @return Collection
     */
    public function searchStudents(string $searchTerm, int $limit = 50): Collection;

    /**
     * Search teachers by name
     *
     * @param string $searchTerm The search term
     * @param int $limit Maximum number of results
     * @return Collection
     */
    public function searchTeachers(string $searchTerm, int $limit = 50): Collection;
}

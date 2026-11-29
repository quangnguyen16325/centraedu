<?php

namespace App\Handler\Admin;

use App\Service\Admin\SearchService;

class SearchHandler
{
    public function __construct(
        private readonly SearchService $searchService
    ) {
    }

    /**
     * Search students by full name or student code.
     *
     * @param string $searchTerm
     *
     * @return array
     */
    public function searchStudents(string $searchTerm): array
    {
        return $this->searchService->searchStudents($searchTerm);
    }

    /**
     * Search teachers by name or email.
     *
     * @param string $searchTerm
     *
     * @return array
     */
    public function searchTeachers(string $searchTerm): array
    {
        return $this->searchService->searchTeachers($searchTerm);
    }
}

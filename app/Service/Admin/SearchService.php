<?php

namespace App\Service\Admin;

use App\Repository\Contracts\Admin\SearchRepositoryInterface;
use App\DTO\Admin\Search\SearchDTO;

/**
 * Search Service - Reusable business logic for search functionality
 */
class SearchService
{
    private $searchRepository;

    public function __construct(SearchRepositoryInterface $searchRepository)
    {
        $this->searchRepository = $searchRepository;
    }

    /**
     * Process search request
     */
    public function search(SearchDTO $dto): array
    {
        // Validate
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Search based on type
        if ('student' === $dto->type) {
            $results = $this->searchRepository->searchStudents($dto->query, $dto->limit);
        } else {
            $results = $this->searchRepository->searchTeachers($dto->query, $dto->limit);
        }

        return [
            'success' => true,
            'results' => $results,
            'count' => $results->count(),
            'type' => $dto->type,
        ];
    }

    /**
     * Search students only
     */
    public function searchStudents(string $query, int $limit = 50): array
    {
        $dto = new SearchDTO($query, 'student', $limit);

        return $this->search($dto);
    }

    /**
     * Search teachers only
     */
    public function searchTeachers(string $query, int $limit = 50): array
    {
        $dto = new SearchDTO($query, 'teacher', $limit);

        return $this->search($dto);
    }
}

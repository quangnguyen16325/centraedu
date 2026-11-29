<?php

namespace App\Handler\Api;

use App\Repository\Api\MobileDiscoveryRepository;
use App\Services\Api\MobileDiscoveryService;
use App\Validators\Request\Api\MobileDiscoveryValidator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class MobileDiscoveryHandler
{
    public function __construct(
        private readonly MobileDiscoveryService $service,
        private readonly MobileDiscoveryRepository $repository,
        private readonly MobileDiscoveryValidator $validator
    ) {
    }

    /**
     * Search discoverable courses and the student's accessible class content.
     *
     * @param Request $request
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function search(Request $request): array
    {
        $filters = $this->validator->validate($request);

        return $this->service->search($this->studentCode($request), trim((string)($filters['q'] ?? '')), isset($filters['program_id']) ? (int)$filters['program_id'] : null);
    }

    /**
     * Return only active program filters with accessible search results.
     *
     * @param Request $request
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function categories(Request $request): array
    {
        return ['items' => $this->service->categories($this->studentCode($request))];
    }

    /**
     * Return only suggestions backed by real discoverable courses.
     *
     * @return array
     */
    public function popularSearches(): array
    {
        return ['items' => $this->repository->popularSearches()];
    }

    /**
     * Require the same student identity for search and its category filters.
     *
     * @param Request $request
     *
     * @throws AuthorizationException
     *
     * @return string
     */
    private function studentCode(Request $request): string
    {
        $studentCode = trim((string)($request->user()->masv ?? ''));

        if ('' === $studentCode) {
            throw new AuthorizationException('Tài khoản hiện tại không phải học viên.');
        }

        return $studentCode;
    }
}

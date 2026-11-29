<?php

namespace App\Services\Center;

use App\Repository\Center\ClassAssignmentRequestRepository;

class ClassAssignmentRequestService
{
    public function __construct(
        private readonly ClassAssignmentRequestRepository $repository
    ) {
    }

    /**
     * Mark an assignment request after class creation.
     *
     * @param int $requestId
     * @param int $classId
     * @param string|null $handledBy
     *
     * @return void
     */
    public function markAssignedAfterClassCreated(int $requestId, int $classId, ?string $handledBy): void
    {
        if ($requestId <= 0) {
            return;
        }

        $request = $this->repository->findForAssignment($requestId);

        if ($request) {
            $this->repository->markAssigned($request, $classId, $handledBy);
        }
    }
}

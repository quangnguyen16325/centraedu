<?php

namespace App\Services\Api;

use App\Repository\Center\CenterOnlineSessionRepository;
use App\Services\Center\StudentCurriculumService;

class MobileClassSessionService
{
    public function __construct(
        private readonly StudentCurriculumService $curriculumService,
        private readonly CenterOnlineSessionRepository $sessionRepository
    ) {
    }

    /**
     * Count effective curriculum chapters and scheduled sessions in batches.
     *
     * @param array $classIds
     * @param array|null $curricula
     * @param array|null $curriculumCounts
     *
     * @return array
     */
    public function counts(array $classIds, ?array $curricula = null, ?array $curriculumCounts = null): array
    {
        $classIds = array_values(array_unique(array_map('intval', $classIds)));

        if (empty($classIds)) {
            return [];
        }

        if (null === $curriculumCounts) {
            $curricula ??= $this->curriculumService->getCurriculaByLhpIds($classIds, true);
        }

        $scheduled = $this->sessionRepository->getClassTotalSessionCounts($classIds, true);
        $result = [];

        foreach ($classIds as $id) {
            $result[$id] = [
                'curriculum_session_count' => $curriculumCounts[$id] ?? $this->curriculumService->countCurriculumSessions(collect($curricula[$id] ?? [])),
                'scheduled_session_count' => (int)($scheduled[$id] ?? 0),
            ];
        }

        return $result;
    }
}

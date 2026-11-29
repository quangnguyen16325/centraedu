<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Repository\Center\CenterExamPublicationRepository;

class CenterExamPublicationService
{
    public function __construct(
        private readonly CenterExamPublicationRepository $repository,
        private readonly CenterExamSiteService $siteService
    ) {
    }

    /**
     * Check whether this host may open a new public mock-test attempt.
     *
     * @param object $exam
     *
     * @return bool
     */
    public function canOpen(object $exam): bool
    {
        if (BaoCaoConstants::EXAM_KIND_MOCK_TEST !== ($exam->exam_kind ?? null)) {
            return true;
        }

        $site = $this->siteService->resolveRequestSiteCode();

        return null !== $site && $this->repository->isPublishedOn((int)($exam->category_id ?? 0), $site);
    }
}

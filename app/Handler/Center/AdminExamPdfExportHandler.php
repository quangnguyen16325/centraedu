<?php

namespace App\Handler\Center;

use App\Constants\CenterLeadConstants;
use App\Services\Center\AdminExamResultService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;

class AdminExamPdfExportHandler
{
    public function __construct(
        private readonly AdminExamResultService $service
    ) {
    }

    /**
     * Export a center student's attempt as PDF.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return Response|RedirectResponse
     */
    public function exportPdf(int $attemptId, ?Request $request = null): Response|RedirectResponse
    {
        return $this->service->exportPdf($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT, $request);
    }
}

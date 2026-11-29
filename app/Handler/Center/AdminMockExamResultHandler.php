<?php

namespace App\Handler\Center;

use App\Constants\CenterLeadConstants;
use App\Services\Center\AdminExamResultService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;

class AdminMockExamResultHandler
{
    public function __construct(
        private readonly AdminExamResultService $service
    ) {
    }

    /**
     * Build result list data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        return $this->service->getIndexData($request, CenterLeadConstants::PARTICIPANT_TYPE_GUEST);
    }

    /**
     * Send one result email.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return array
     */
    public function sendResultEmail(int $attemptId, ?Request $request = null): array
    {
        return $this->service->sendResultEmail($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_GUEST, $request);
    }

    /**
     * Delete one result attempt.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return string
     */
    public function deleteAttempt(int $attemptId, ?Request $request = null): string
    {
        return $this->service->deleteAttempt($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_GUEST, $request);
    }

    /**
     * Build detailed result data.
     *
     * @param int $attemptId
     * @param Request $request
     *
     * @return array
     */
    public function showDetail(int $attemptId, Request $request): array
    {
        return $this->service->showDetail($attemptId, $request, CenterLeadConstants::PARTICIPANT_TYPE_GUEST);
    }

    /**
     * Export one result as PDF.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return Response|RedirectResponse
     */
    public function exportPdf(int $attemptId, ?Request $request = null): Response|RedirectResponse
    {
        return $this->service->exportPdf($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_GUEST, $request);
    }

    /**
     * Build the filtered result list URL.
     *
     * @param Request $request
     *
     * @return string
     */
    public function getIndexUrl(Request $request): string
    {
        return $this->service->getIndexUrl($request, CenterLeadConstants::PARTICIPANT_TYPE_GUEST);
    }
}

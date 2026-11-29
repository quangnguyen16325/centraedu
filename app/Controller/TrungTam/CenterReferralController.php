<?php

namespace App\Controller\TrungTam;

use App\Controller\Controller;
use App\Handler\TrungTam\CenterReferralHandler;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterReferralController extends Controller
{
    /**
     * Create student source controller.
     *
     * @param CenterReferralHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly CenterReferralHandler $handler
    ) {
    }

    /**
     * Display leads with captured UTM parameters.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        return $this->handler->indexResponse($request);
    }

    /**
     * Export leads with captured UTM parameters.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function export(Request $request): StreamedResponse
    {
        return $this->handler->exportResponse($request);
    }

    /**
     * Export the mock-exam source report as Excel.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function exportReport(Request $request): StreamedResponse
    {
        return $this->handler->exportReportResponse($request);
    }

    /**
     * Preview or import pasted marketing links.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function importLinks(Request $request): JsonResponse
    {
        return $this->handler->importLinksResponse($request);
    }

    /**
     * Update or delete a registered marketing link.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function mutateLink(Request $request): JsonResponse
    {
        return $this->handler->mutateLinkResponse($request);
    }
}

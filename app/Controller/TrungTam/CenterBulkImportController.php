<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\TrungTam\CenterBulkImportHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CenterBulkImportController extends AbstractAdminController
{
    /**
     * Create center bulk import controller.
     *
     * @param CenterBulkImportHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly CenterBulkImportHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display import dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        return $this->handler->index();
    }

    /**
     * Import exam results from CSV.
     *
     * @param Request $request
     *
     * @return JsonResponse|RedirectResponse
     */
    public function importResults(Request $request): JsonResponse|RedirectResponse
    {
        return $this->handler->importResults($request);
    }

    /**
     * Download template CSV file.
     *
     * @param string $type
     *
     * @return Response
     */
    public function downloadTemplate(string $type): Response
    {
        return $this->handler->downloadTemplate($type);
    }
}

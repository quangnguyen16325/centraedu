<?php

namespace App\Controller\Center\Admin;

use App\Constants\EntranceTestResultConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\EntranceTestResultHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EntranceTestResultController extends AbstractAdminController
{
    /**
     * Initialize the entrance test result controller.
     *
     * @param EntranceTestResultHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly EntranceTestResultHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display entrance test results.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return Factory|View|Application
     */
    public function index(Request $request): Factory|View|Application
    {
        return view(
            EntranceTestResultConstants::VIEW_INDEX,
            $this->handler->getIndexData($request)
        );
    }

    /**
     * Export all filtered entrance test results.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return BinaryFileResponse
     */
    public function exportAll(Request $request): BinaryFileResponse
    {
        return $this->handler->exportAll($request);
    }

    /**
     * Export unique new entrance test contacts.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return BinaryFileResponse
     */
    public function exportNewContacts(Request $request): BinaryFileResponse
    {
        return $this->handler->exportNewContacts($request);
    }

    /**
     * Display one entrance test attempt with question feedback.
     *
     * @param int $attemptId
     *
     * @throws NotFoundHttpException
     *
     * @return Factory|View|Application
     */
    public function show(int $attemptId): Factory|View|Application
    {
        return view('trungtam.entrance.partials.placement_result_review', $this->handler->getDetailData($attemptId));
    }
}

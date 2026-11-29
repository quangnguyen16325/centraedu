<?php

namespace App\Controller\Center;

use App\Constants\EmailTemplateConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\EmailTemplateHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailTemplateController extends AbstractAdminController
{
    /**
     * @param EmailTemplateHandler $handler
     */
    public function __construct(
        private readonly EmailTemplateHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display email template list.
     *
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function index(Request $request): Factory|View|Application
    {
        return view(
            EmailTemplateConstants::VIEW_INDEX,
            $this->handler->getIndexPageData($request)
        );
    }

    /**
     * Display create email template form.
     *
     * @return Factory|View|Application
     */
    public function create(): Factory|View|Application
    {
        return view(
            EmailTemplateConstants::VIEW_CREATE,
            $this->handler->getCreateViewData()
        );
    }

    /**
     * Store a new email template.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        return $this->handler->processStore($request);
    }

    /**
     * Display email template details.
     *
     * @param int $id
     *
     * @return Factory|View|Application
     */
    public function show(int $id): Factory|View|Application
    {
        return view(
            EmailTemplateConstants::VIEW_SHOW,
            $this->handler->getShowViewData($id)
        );
    }

    /**
     * Display edit email template form.
     *
     * @param int $id
     *
     * @return Factory|View|Application
     */
    public function edit(int $id): Factory|View|Application
    {
        return view(
            EmailTemplateConstants::VIEW_CREATE,
            $this->handler->getEditViewData($id)
        );
    }

    /**
     * Update an email template.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(int $id, Request $request): RedirectResponse
    {
        return $this->handler->processUpdate($id, $request);
    }

    /**
     * Delete an email template.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        return $this->handler->processDestroy($id);
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadImage(Request $request): JsonResponse
    {
        return $this->handler->uploadImage($request);
    }

    /**
     * @param int $id
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function send(int $id, Request $request): JsonResponse
    {
        return $this->handler->sendTemplate($id, $request);
    }
}

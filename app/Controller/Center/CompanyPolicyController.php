<?php

namespace App\Controller\Center;

use App\Constants\CompanyPolicyConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\CompanyPolicyHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompanyPolicyController extends AbstractAdminController
{
    public function __construct(
        private readonly CompanyPolicyHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display company policy list.
     *
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function index(Request $request): Factory|View|Application
    {
        return view(
            CompanyPolicyConstants::VIEW_INDEX,
            $this->handler->getIndexPageData($request)
        );
    }

    /**
     * Display create company policy form.
     *
     * @return Factory|View|Application
     */
    public function create(): Factory|View|Application
    {
        return view(
            CompanyPolicyConstants::VIEW_FORM,
            $this->handler->getCreatePageData()
        );
    }

    /**
     * Store a new company policy.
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
     * Display edit company policy form.
     *
     * @param int $id
     *
     * @return Factory|View|Application|RedirectResponse
     */
    public function edit(int $id): Factory|View|Application|RedirectResponse
    {
        return $this->handler->processEdit($id);
    }

    /**
     * Update an existing company policy.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        return $this->handler->processUpdate($request, $id);
    }

    /**
     * Delete an existing company policy.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        return $this->handler->processDestroy($id);
    }
}

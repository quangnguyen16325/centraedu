<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\DashboardHandler;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends AbstractAdminController
{
    public function __construct(
        private readonly DashboardHandler $dashboardHandler
    ) {
        parent::__construct();
    }

    /**
     * Render admin dashboard view.
     *
     * @param Request $req
     *
     * @return View
     */
    public function home(Request $req): View
    {
        $dashboardData = $this->dashboardHandler->getDashboardData();

        return view('admincp.dashboard.ad_dashboard', compact('dashboardData'));
    }
}

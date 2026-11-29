<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvProgressHandler;
use Illuminate\Contracts\View\View;

class SvProgressController extends AbstractSVController
{
    public function __construct(
        private readonly SvProgressHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Show student learning progress dashboard across enrolled classes.
     *
     * @return View
     */
    public function index(): View
    {
        $masv = session()->get('masv');
        $data = $this->handler->getDashboardData(
            $masv ? (string)$masv : null,
            session()->get('namhoc'),
            session()->get('hocky')
        );

        return view('sv.progress.index', $data);
    }
}

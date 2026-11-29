<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\DMLopHocHandler;
use Illuminate\Contracts\View\View;

class DM_LopHoc_Controller extends AbstractCTSVController
{
    public function __construct(
        private readonly DMLopHocHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Return all homeroom classes.
     *
     * @return mixed
     */
    public function getData(): mixed
    {
        return $this->handler->getAllClasses();
    }

    /**
     * Display class management index view.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.index');
    }
}

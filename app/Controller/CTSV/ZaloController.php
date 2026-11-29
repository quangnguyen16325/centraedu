<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\ZaloHandler;

class ZaloController extends AbstractCTSVController
{
    protected $handler;

    public function __construct(ZaloHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getzalotemp2()
    {
    }

    public function getzalotemp1()
    {
        $output = $this->handler->generateZaloTemp1Html();

        return response($output)
            ->header('Content-Type', 'application/xls')
            ->header('Content-Disposition', 'attachment; filename=template_zalo_1.xls');
    }
}

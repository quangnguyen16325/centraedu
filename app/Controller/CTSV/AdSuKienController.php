<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\AdSuKienHandler;

class AdSuKienController extends AbstractCTSVController
{
    protected $handler;

    public function __construct(AdSuKienHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function suKienIndex()
    {
        return view('Admin.SuKien.DanhSachSuKien');
    }

    public function taoSuKienView()
    {
        $khoa = $this->handler->getSuKienCreateData();

        return view('Admin.SuKien.TaoSuKien')->with([
            'khoa' => $khoa,
        ]);
    }
}

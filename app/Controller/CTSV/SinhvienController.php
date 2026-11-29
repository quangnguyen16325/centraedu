<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\SinhvienHandler;

class SinhvienController extends AbstractCTSVController
{
    private $handler;

    public function __construct(SinhvienHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getSinhVien()
    {
        //TAT CA SINH VIEN
        $ds = $this->handler->getAllStudentsWithContact();

        return view('ctsv.sinhvien.danh_sach_all', compact('ds'));
    }
}

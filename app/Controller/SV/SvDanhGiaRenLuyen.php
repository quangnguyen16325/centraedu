<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use App\Handler\SV\SvDanhGiaRenLuyenHandler;

class SvDanhGiaRenLuyen extends AbstractSVController
{
    protected $handler;

    public function __construct(SvDanhGiaRenLuyenHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function taoPhieuView()
    {
        return view('Sv/RenLuyen/TaoPhieu');
    }

    /*
        API
    */

    public function getDanhSach(Request $request, $masv)
    {
        return $this->handler->getAssessmentList($masv);
    }
}

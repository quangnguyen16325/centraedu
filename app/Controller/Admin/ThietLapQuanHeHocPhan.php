<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\ThietLapQuanHeHocPhanHandler;

class ThietLapQuanHeHocPhan extends AbstractAdminController
{
    private $handler;

    public function __construct(ThietLapQuanHeHocPhanHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getThietLapMoiQuanHe($idKhung, $idHocphan)
    {
        $data = $this->handler->getDataForThietLap($idKhung, $idHocphan);

        return view('admincp.decuong.quanlychuongtrinhdaotao.thietlapquanhehocphan')
            ->with($data);
    }
}

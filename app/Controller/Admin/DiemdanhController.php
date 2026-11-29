<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\DiemdanhHandler;

class DiemdanhController extends AbstractAdminController
{
    private $handler;

    public function __construct(DiemdanhHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getTonghop($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getTongHopData($id, session()->get('email'));

        return view('admincp.diem.diem.ad_tonghop', $data);
    }

    public function getThongKe()
    {
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $data = $this->handler->getThongKeData($khoa);
        $data['ttGv'] = null;

        return view('admincp.diemdanh.thongketiendo', $data);
    }
}

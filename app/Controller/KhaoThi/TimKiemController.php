<?php

namespace App\Controller\KhaoThi;

use App\Controller\Base\AbstractKhaoThiController;

class TimKiemController extends AbstractKhaoThiController
{
    public function timsinhvien()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        return view('khaothi.timkiem.timsinhvien');
    }
}

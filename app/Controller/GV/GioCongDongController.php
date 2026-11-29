<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;

class GioCongDongController extends AbstractGVController
{
    public function get()
    {
        //CHECK DANG NHAP
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        return view('gv.giocongdong.get');
    }
}

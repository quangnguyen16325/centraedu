<?php

namespace App\Controller\KhaoThi;

//use App\Controller\Redirect;
use App\Controller\Base\AbstractKhaoThiController;
use App\Handler\KhaoThi\KhungChuongTrinhHandler;

class KhungChuongTrinhController extends AbstractKhaoThiController
{
    private $handler;

    public function __construct(KhungChuongTrinhHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function chuongtrinhdaotao_layout()
    {
        $allKhoa = $this->handler->getAllKhoa();

        return view('khaothi.khungchuongtrinh.chuongtrinhdaotao')->with('all_khoa', $allKhoa);
    }

    public function nganh_chuongtrinhdaotao($idKhoa)
    {
        $khoa = $this->handler->getKhoaById($idKhoa);

        $nameKhoa = '';

        if ($khoa) {
            $nameKhoa = $khoa->tenKhoa;
        }

        $allNganh = $this->handler->getNganhByKhoa($idKhoa);

        return view('khaothi.khungchuongtrinh.nganh_chuongtrinhdaotao')
                ->with('name_khoa', $nameKhoa)
                ->with('all_nganh', $allNganh);
    }
}

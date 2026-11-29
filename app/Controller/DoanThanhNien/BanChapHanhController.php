<?php

namespace App\Controller\DoanThanhNien;

use Illuminate\Support\Facades\Session;
use App\Controller\Base\AbstractDoanThanhNienController;
use App\Handler\DoanThanhNien\BanChapHanhHandler;

class BanChapHanhController extends AbstractDoanThanhNienController
{
    private $handler;

    public function __construct(BanChapHanhHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function danhsach($id)
    {
        if (null == session()->get('emailctsv')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getGiangVienByEmail($email);
        $lopsh = $this->handler->getLopSinhHoatById($id);
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) { $nhHienhanh['hocky'] = session()->get('hocky'); }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) { $nhHienhanh['id'] = session()->get('namhoc'); }
        }

        $dssvlsh = $this->handler->getDsSvBanChapHanh($id);

        return view('doanthanhnien.banchaphanh.danhsach', compact('lopsh', 'dssvlsh', 'ttGv', 'id'));
    }

    public function capnhatBanChapHanh($id, $idbithu)
    {
        $dto = new \App\DTO\DoanThanhNien\YouthUnionCommitteeDTO((int)$id, (int)$idbithu);
        $this->handler->updateBithu($dto);

        Session::flash('flash_message', 'Chi Đoàn đã được cập nhật ban chấp hành lớp');

        return redirect()->to('/chunhiem/bancansu');
    }
}

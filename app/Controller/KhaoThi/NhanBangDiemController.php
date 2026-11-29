<?php

namespace App\Controller\KhaoThi;

use App\Controller\Base\AbstractKhaoThiController;
use Illuminate\Http\Request;
use App\Handler\KhaoThi\NhanBangDiemHandler;

class NhanBangDiemController extends AbstractKhaoThiController
{
    private $handler;

    public function __construct(NhanBangDiemHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function viewall(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        if ('ptthanh@vku.udn.vn' == $email) {
            exit();
        }

        $namhoc = $this->handler->getActiveAcademicYears();
        $nhHienhanh = $this->handler->getCurrentAcademicYear($req->namhoc, $req->hocky);

        //THU
        $thu = $req->thu;
        $sapxep = $req->sapxep;

        $dsLophp = $this->handler->getLopHpList($nhHienhanh, $thu, $sapxep);

        $classIds = $dsLophp->pluck('id')->toArray();
        $weightsMap = $this->handler->getWeightsMap($classIds);
        $exclusions = $this->handler->getExclusionLists();
        $currentWeek = $this->handler->getCurrentWeek();

        return view('khaothi.nhanbangdiem.ad_dslophocphan', compact('dsLophp', 'nhHienhanh', 'namhoc', 'weightsMap', 'exclusions', 'currentWeek'));
    }

    public function view($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $namhh = $this->handler->getCurrentAcademicYear();
        $nhanbangdiem = $this->handler->getNhanBangDiemDetail($id, $namhh);

        return view('khaothi.nhanbangdiem.view', compact('nhanbangdiem'));
    }

    public function edit($id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');

        $gv = $this->handler->getGiangVienEdit($id);
        $dsDv = $this->handler->getDanhSachDonVi();

        return view('canbo.thongtin.edit_canbo', compact('id', 'gv', 'dsDv'));
    }

    public function postedit(Request $Request, $id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');
        $data = [
            'hodem' => $Request->hodem,
            'ten' => $Request->ten,
            'username' => $Request->username,
            'phone' => $Request->phone,
            'chucdanh' => $Request->chucdanh,
            'email' => $Request->email,
            'donvi' => $Request->donvi,
        ];
        $this->handler->updateGiangVien($id, $data);

        return redirect()->route('canbo.viewcanbo', $id)->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công cán bộ thành công!']);
    }

    public function bangDiemgiuaky(Request $req, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');

        $lophp = $this->handler->getLopHpSummary($id);
        $sotc = $this->handler->getSoTc($lophp['id_hocphan']);

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $nhHienhanh = $this->handler->getNhHienHanhForDiem($id);

        $dssvlhp = $this->handler->getDsSvLopHocPhan($id, $nhHienhanh);
        $trongso = $this->handler->getTrongSo($id);

        return view('gv.lophocphan.bangdiemgiuaky', compact('dssvlhp', 'lophp', 'currentDate2', 'nhHienhanh', 'sotc', 'trongso', 'req'));
    }
}

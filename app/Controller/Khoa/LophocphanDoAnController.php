<?php

namespace App\Controller\Khoa;

use App\Controller\Base\AbstractKhoaController;
use App\Handler\Khoa\LophocphanDoAnHandler;
use App\Handler\Khoa\LophocphanHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LophocphanDoAnController extends AbstractKhoaController
{
    protected LophocphanHandler $handler;
    protected LophocphanDoAnHandler $doanHandler;

    public function __construct(LophocphanHandler $handler, LophocphanDoAnHandler $doanHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->doanHandler = $doanHandler;
    }

    public function getDSLopHPDoAn($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (isset($nhHienhanh)) { $nhHienhanh->id = (isset($_GET['namhoc']) && '' != $_GET['namhoc']) ? $_GET['namhoc'] : ($nhHienhanh->id ?? null); }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = (isset($_GET['hocky']) && '' != $_GET['hocky']) ? $_GET['hocky'] : ($nhHienhanh->hocky ?? null); }

        $dssvlhp = $this->handler->getDsSvLopDoAn($id);
        $dsLophp = $this->handler->getDsLopHPDoAn($nhHienhanh, $id, true, false, true);

        return view('admincp.doan.ad_dslophocphan_doan', [
            'dssvlhp' => $dssvlhp,
            'dsLophp' => $dsLophp,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    public function getDSLopHPDoAnRaw($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (isset($nhHienhanh)) { $nhHienhanh->id = (isset($_GET['namhoc']) && '' != $_GET['namhoc']) ? $_GET['namhoc'] : ($nhHienhanh->id ?? null); }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = (isset($_GET['hocky']) && '' != $_GET['hocky']) ? $_GET['hocky'] : ($nhHienhanh->hocky ?? null); }

        $dssvlhp = $this->handler->getDsSvLopDoAn($id);
        $dsLophp = $this->handler->getDsLopHPDoAn($nhHienhanh, $id, false, false, false);

        return view('admincp.doan.ad_dslophocphan_doan_raw', [
            'dssvlhp' => $dssvlhp,
            'dsLophp' => $dsLophp,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    public function getDoAnChiTiet()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dsDoanchitiet = $this->handler->getDsDoAnChiTiet($nhHienhanh);

        return view('admincp.doan.ad_dslophocphan_doan', [
            'dsLophp' => $dsDoanchitiet,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
        ]);
    }

    // THEM CHI TIET RECORD
    public function ThemSVLHPDoAnChiTiet(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $this->handler->bulkInsertDoAnByLop((int)$id);

            return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getAddLHPDoAn()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.doan.ad_add_lophocphandoan');
    }

    public function postAddLHPDoAn(Request $request)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $tenlop = $request->tenlop;
            $idHocphan = (int)$request->id_hocphan;
            $idGv = (int)$request->id_gv;
            $tuan = $request->tuan ? $request->tuan : '';
            $tuan = str_replace(' ', '', $tuan);
            $phong = $request->phong;
            $thu = $request->thu;
            $tiet = $request->tiet;
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $id = $this->doanHandler->createLhpDoAn(
                $tenlop,
                $idHocphan,
                $idGv,
                ($nhHienhanh->id ?? null),
                ($nhHienhanh->hocky ?? null),
                $tuan,
                $phong,
                $thu,
                $tiet
            );

            return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getEditLHPDoAn($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $hpdoan = $this->doanHandler->getLhpDoAnForEdit((int)$id);

        return view('admincp.doan.ad_edit_lophocphandoan', ['hpdoan' => $hpdoan]);
    }

    public function postEditLHPDoAn(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $tenlop = $request->tenlop;
            $idHocphan = (int)$request->id_hocphan;
            $idGv = (int)$request->id_gv;
            $tuan = $request->tuan;
            $phong = $request->phong;
            $thu = $request->thu;
            $tiet = $request->tiet;
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $this->doanHandler->updateLhpDoAn(
                (int)$id,
                $tenlop,
                $idHocphan,
                $idGv,
                ($nhHienhanh->id ?? null),
                ($nhHienhanh->hocky ?? null),
                $tuan,
                $phong,
                $thu,
                $tiet
            );

            return redirect()->to('/admincp/danh-sach-do-an/');
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getThemSVLHPDoAn($id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $dssvlhp = $this->doanHandler->getStudentsInLhpDoAn((int)$id);
            $lophp = $this->doanHandler->getLhpById((int)$id);
            $hocphanId = $this->doanHandler->getHocphanIdByLhp((int)$id);

            return view('admincp.doan.them_svlophpdoan', [
                'dssvlhp' => $dssvlhp,
                'hocphanId' => $hocphanId,
                'lophp' => $lophp,
                'id' => $id,
            ]);
        }
    }

    public function postThemSVLHPDoAn(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $nhHienhanh = $this->handler->getNamHocHienHanh();
            $namhoc = trim(($nhHienhanh->id ?? null));
            $hocky = trim(($nhHienhanh->hocky ?? null));
            $listsv = $request->listsv;
            $lanhoc = (int)$request->lanhoc;
            $hocphanId = (int)$request->hocphan_id;

            $result = $this->doanHandler->addStudentsToLhpDoAn(
                (int)$id,
                $listsv,
                $lanhoc,
                $hocphanId,
                $namhoc,
                $hocky
            );

            Session::flash(
                'flash_message',
                'Lớp đồ án đã được cập nhật: <br/>Thêm ' . $result['added'] . ' dữ liệu lớp học phần.<br/>Thêm ' . $result['doan_added'] . ' dữ liệu học phần đồ án<br/>'
            );

            return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function duyetdecuong(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->doanHandler->updateDecuongStatus((int)$id, 1);

        return redirect()->back();
    }

    public function khongduyetdecuong(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->doanHandler->updateDecuongStatus((int)$id, 0);

        return redirect()->back();
    }

    public function xoalop(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->doanHandler->updateDecuongStatus((int)$id, 0);

        return redirect()->back();
    }

    // KHONG DUOC BAO VE
    public function getDAKhongBaoVe($id = null)
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (isset($nhHienhanh)) { $nhHienhanh->id = (isset($_GET['namhoc']) && '' != $_GET['namhoc']) ? $_GET['namhoc'] : ($nhHienhanh->id ?? null); }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = (isset($_GET['hocky']) && '' != $_GET['hocky']) ? $_GET['hocky'] : ($nhHienhanh->hocky ?? null); }

        $dssvlhp = $this->doanHandler->getStudentsKhongBaoVe($id ? (int)$id : null);
        $dsLophp = $this->doanHandler->getLhpKhongBaoVe(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $id ? (int)$id : null);

        return view('admincp.doan.ad_dskhongbaove_doan', [
            'dssvlhp' => $dssvlhp,
            'dsLophp' => $dsLophp,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    // KHONG DUOC BAO VE (Home)
    public function getDAKhongBaoVeHome($id = null)
    {
        set_time_limit(0);

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $dssvlhp = $this->doanHandler->getStudentsKhongBaoVe($id ? (int)$id : null);
        $dsLophp = $this->doanHandler->getLhpKhongBaoVe(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $id ? (int)$id : null);

        return view('admincp.doan.ad_dskhongbaove_doan_home', [
            'dssvlhp' => $dssvlhp,
            'dsLophp' => $dsLophp,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    public function getDSDotBaoVe()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $namhoc = $this->handler->getNamHocList();

        return view('admincp.doan.hoidong.ad_dsdotbaove', [
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
        ]);
    }

    public function getDSHoiDong($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $namhoc = $this->handler->getNamHocList();
        $danhsachchitiet = $this->doanHandler->getCouncilDetailWithAlias((int)$id);

        return view('admincp.doan.hoidong.ad_dshoidong', [
            'id' => $id,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $danhsachchitiet,
        ]);
    }

    public function getInDSHoiDong($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $namhoc = $this->handler->getNamHocList();
        $danhsachchitiet = $this->doanHandler->getCouncilDetail((int)$id);
        $dssinhvien = $this->doanHandler->getStudentsByCouncil((int)$id);

        return view('admincp.doan.hoidong.ad_indshoidong', [
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $danhsachchitiet,
            'dssinhvien' => $dssinhvien,
            'id' => $id,
        ]);
    }

    public function getInDSHoiDong2($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $namhoc = $this->handler->getNamHocList();
        $danhsachchitiet = $this->doanHandler->getCouncilDetail((int)$id);
        $dssinhvien = $this->doanHandler->getStudentsByCouncil((int)$id);

        if (0 == count($dssinhvien)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indshoidong2', [
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $danhsachchitiet,
            'dssinhvien' => $dssinhvien,
            'id' => $id,
        ]);
    }

    public function getInDSHoiDong3($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $namhoc = $this->handler->getNamHocList();
        $danhsachchitiet = $this->doanHandler->getCouncilDetail((int)$id);
        $dssinhvien = $this->doanHandler->getStudentsByCouncil((int)$id);

        if (0 == count($dssinhvien)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indshoidong3', [
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $danhsachchitiet,
            'dssinhvien' => $dssinhvien,
            'id' => $id,
        ]);
    }

    public function getInDSHoiDong4($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $namhoc = $this->handler->getNamHocList();
        $danhsachchitiet = $this->doanHandler->getCouncilDetail((int)$id);
        $dssinhvien = $this->doanHandler->getStudentsByCouncil((int)$id);

        if (0 == count($dssinhvien)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indiemhoidong', [
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $danhsachchitiet,
            'dssinhvien' => $dssinhvien,
            'id' => $id,
        ]);
    }

    public function nhapdiemhoidong($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamHocList();
        $currentDate = date('Y-m-d');
        $maxVangnghi = 3;
        $arrVangnghi = [];

        $data = $this->doanHandler->getNhapDiemData((int)$id);
        $danhsachchitiet = $data['danhsachchitiet'];
        $dssvlhp = $data['dssvlhp'];
        $dotnhapdiem = $data['dotnhapdiem'];
        $tsLhp = $data['tsLhp'];
        $trongso = $data['trongso'];

        $tenhoidong = isset($danhsachchitiet[0]) ? $danhsachchitiet[0]->ten : '';

        return view('admincp.doan.hoidong.sv_diem_hoidong', [
            'id' => $id,
            'tenhoidong' => $tenhoidong,
            'dssvlhp' => $dssvlhp,
            'trongso' => $trongso,
            'dotnhapdiem' => $dotnhapdiem,
            'currentDate' => $currentDate,
            'tsLhp' => $tsLhp,
            'max_vangnghi' => $maxVangnghi,
            'arr_vangnghi' => $arrVangnghi,
        ]);
    }

    public function getInDSHoiDongHome($id = null)
    {
        $namhoc = $this->handler->getNamHocList();
        $info = $this->doanHandler->getCouncilInfoHome((int)$id);
        $danhsachchitiet = $this->doanHandler->getCouncilDetail((int)$id);
        $dssinhvien = $this->doanHandler->getStudentsByCouncil((int)$id);

        if (!$dssinhvien) {
            exit();
        }

        return view('admincp.doan.hoidong.ad_indshoidong_home', [
            'info' => $info,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $danhsachchitiet,
            'dssinhvien' => $dssinhvien,
            'id' => $id,
        ]);
    }

    public function postThemSVVaoHoiDong(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $nhHienhanh = $this->handler->getNamHocHienHanh();
            $namhoc = trim(($nhHienhanh->id ?? null));
            $hocky = trim(($nhHienhanh->hocky ?? null));
            $listsv = $request->listsv;
            $hoidongId = (int)$request->hoidong_id;

            $this->doanHandler->addStudentsToHoidong($hoidongId, $listsv, $namhoc, $hocky);

            return redirect()->to('/admincp/hoi-dong/in-danh-sach-hoi-dong/' . $hoidongId);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getDSLopHPThucTap(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->id = 3; }
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        if (isset($req->namhoc) && '' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if (isset($req->hocky) && '' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }

        $dsLophp = $this->doanHandler->getLhpThucTap(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('admincp.doan.ad_dslophocphan_thuctap', [
            'dsLophp' => $dsLophp,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
        ]);
    }

    public function getAddHoiDong()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.doan.hoidong.ad_add_hoidong');
    }

    public function postAddHoiDong(Request $request)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == $emailadmin) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $dotId = (int)$request->dot_id;
            $tenhoidong = $request->tenhoidong;
            $phongId = (int)$request->phong_id;
            $thanhvien1 = (int)$request->thanhvien1;
            $thanhvien2 = (int)$request->thanhvien2;
            $thanhvien3 = (int)$request->thanhvien3;

            $id = $this->doanHandler->createHoidong($dotId, $tenhoidong, $phongId, $thanhvien1, $thanhvien2, $thanhvien3);

            return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }
}

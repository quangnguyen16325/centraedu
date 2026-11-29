<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\KhaoSatHandler;
use App\Handler\SV\MainHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KhaoSatController extends AbstractSVController
{
    protected MainHandler $mainHandler;
    protected KhaoSatHandler $khaoSatHandler;

    public function __construct(MainHandler $mainHandler, KhaoSatHandler $khaoSatHandler)
    {
        parent::__construct();
        $this->mainHandler = $mainHandler;
        $this->khaoSatHandler = $khaoSatHandler;
    }

    public function dangkyKhaoSat()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();
        $namhoc = $this->khaoSatHandler->getNamHocList();

        $dsLophp = $this->khaoSatHandler->getHocPhanListFiltered();
        $dsLophpLeft = $this->khaoSatHandler->getHocPhanByMasv($ttSv['masv']);
        $khaoSatChitiet = $this->khaoSatHandler->getKhaoSatChitiet($ttSv['masv']);
        $nganh = $this->khaoSatHandler->getNganh($ttSv['masv']);

        $dsLophp = $this->khaoSatHandler->processHocPhanList($dsLophp, $dsLophpLeft, $khaoSatChitiet);

        $khaosat = $this->khaoSatHandler->getAllKhaoSat();

        return view('sv.khaosat.khaosat', compact('ttSv', 'dsLophp', 'khaosat', 'nhHienhanh', 'namhoc', 'nganh'));
    }

    public function dangkyKhaoSatMoLop()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        $khaosat = $this->khaoSatHandler->getActiveKhaoSatId();

        if (null == $khaosat || !isset($khaosat->id)) {
            $khao_sat_chitiet = collect();
            return view('sv.khaosat.khaosat_molop', compact('ttSv', 'khaosat', 'khao_sat_chitiet'));
        }

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dot = $khaosat->id;
        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();
        $namhoc = $this->khaoSatHandler->getNamHocList();

        $dsLophp = $this->khaoSatHandler->getAllHocPhan();
        $dsLophpLeft = $this->khaoSatHandler->getHocPhanByMasv($ttSv['masv']);
        $khaoSatChitiet = $this->khaoSatHandler->getKhaoSatChitietWithDot($ttSv['masv'], $dot);
        $nganh = $this->khaoSatHandler->getNganh($ttSv['masv']);

        $dsLophp = $this->khaoSatHandler->processHocPhanList($dsLophp, $dsLophpLeft, $khaoSatChitiet);

        $khaosat = $this->khaoSatHandler->getActiveKhaoSatList();

        return view('sv.khaosat.khaosat_molop', compact('ttSv', 'dsLophp', 'khaosat', 'nhHienhanh', 'namhoc', 'nganh'));
    }

    public function addKhaoSat(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $khaosat = $this->khaoSatHandler->getActiveKhaoSatId();
        $dot = $khaosat->id;

        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $hpId = $request->id;
        $dotId = $request->dot_id;
        $nv = $request->nv;

        $khaosatList = $this->khaoSatHandler->getActiveKhaoSatList();

        if (time() >= strtotime($khaosatList[0]->ngaybatdau) && time() <= strtotime($khaosatList[0]->ngayketthuc)) {
            // within valid time
        } else {
            exit('!');
        }

        if (!$this->khaoSatHandler->checkKhaoSatExists($ttSv['masv'], $hpId, $dot)) {
            $this->khaoSatHandler->addKhaoSatRegister($dotId, $hpId, $ttSv['masv'], $nv);
        }

        return redirect()->back();
    }

    public function removeKhaoSat(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $khaosatList = $this->khaoSatHandler->getActiveKhaoSatList();

        if (time() >= strtotime($khaosatList[0]->ngaybatdau) && time() <= strtotime($khaosatList[0]->ngayketthuc)) {
            // within valid time
        } else {
            exit('!');
        }

        $dotId = $request->dot_id;
        $hpId = $request->id;
        $this->khaoSatHandler->removeKhaoSatRegister($hpId, $ttSv['masv'], $dotId);

        return redirect()->back();
    }

    public function getListKhaoSat($id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();
        $namhoc = $this->khaoSatHandler->getNamHocList();
        $item = $this->khaoSatHandler->getDoanItem($id);

        return view('sv.doan.doan_chitiet', compact('ttSv', 'item', 'nhHienhanh', 'namhoc'));
    }

    public function dangkyKhaoSatChuyenNganh()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();
        $namhoc = $this->khaoSatHandler->getNamHocList();

        return view('sv.khaosat.khaosatchuyennganh', compact('email', 'ttSv', 'nhHienhanh', 'namhoc'));
    }

    public function dangkyChuyenNganh(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();

        $dot = $this->khaoSatHandler->getDangKyDot(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        if (null == $dot) {
            exit();
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $id = $req->id;
        $masv = $ttSv['masv'];

        if (false !== strpos($email, '21it')) {
            if (8 != $id || 9 != $id || 10 != $id) {
                if (1 == $id) {
                } else {
                    session()->put('saved', "<span style='color:red'>Bạn đã chọn không đúng chuyên ngành với ngành đăng ký ban đầu. Vui lòng chọn lại !</span>");

                    return redirect()->back();
                }
            }
        } elseif (false !== strpos($email, '21ce')) {
            if (8 != $id) {
                if (12 == $id) {
                } else {
                    session()->put('saved', "<span style='color:red'>Bạn đã chọn không đúng chuyên ngành với ngành đăng ký ban đầu. Vui lòng chọn lại !</span>");

                    return redirect()->back();
                }
            }
        } elseif (false !== strpos($email, '21ba')) {
            if (9 != $id && 10 != $id) {
                if (13 == $id) {
                } else {
                    session()->put('saved', "<span style='color:red'>Bạn đã chọn không đúng chuyên ngành với ngành đăng ký ban đầu. Vui lòng chọn lại !</span>");

                    return redirect()->back();
                }
            }
        }

        $tennganh = $this->khaoSatHandler->getChuyenNganh($id);
        $tennganh = count($tennganh) > 0 ? $tennganh[0]->tenChuyenNganh . ' ' : '';
        $daco = $this->khaoSatHandler->getDaCoChuyenNganh($masv);

        if (0 == count($daco)) {
            $this->khaoSatHandler->insertChuyenNganh($id, $masv);
            session()->put('saved', 'Bạn đã đăng ký chuyên ngành ' . $tennganh . ' thành công !');
        } else {
            $this->khaoSatHandler->updateChuyenNganh($id, $masv);
            session()->put('saved', 'Bạn đã cập nhật đăng ký chuyên ngành ' . $tennganh . ' thành công !');
        }

        return redirect()->back();
    }

    public function getKetQua()
    {
        return view('home.khaosat.ketqua_chuyennganh');
    }

    public function getKhaiBaoYTe()
    {
        return view('home.khaosat.ketqua_khaibaoyte');
    }

    public function dangkyKhaoSatHocPhan(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == $req->id) {
            exit();
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttSv = $this->mainHandler->getStudentByEmail($email);

            if (null == $ttSv['masv']) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $diem = $this->khaoSatHandler->getDiemByMasv($ttSv['masv']);
            $hocvu = $this->mainHandler->getHocVu($ttSv['masv']);
            $nhHienhanh = $this->mainHandler->getNamHocHienHanh();

            return view('sv.khaosat.khaosat_hocphan', compact('ttSv', 'diem', 'hocvu', 'nhHienhanh'));
        }
    }

    public function capNhatKhaoSatHocPhan(Request $req)
    {
        $hocphanId = $req->hocphan_id;
        $value = $req->value;

        if ('' == $hocphanId || '' == $value) {
            exit();
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttSv = $this->mainHandler->getStudentByEmail($email);

            if (null == $ttSv['masv']) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $masv = $ttSv['masv'];

            if ($this->khaoSatHandler->getKhaoSatHocPhanCount($masv, $hocphanId) > 0) {
                $this->khaoSatHandler->updateKhaoSatHocPhan($masv, $hocphanId, $value);
            } else {
                $this->khaoSatHandler->insertKhaoSatHocPhan($masv, $hocphanId, $value);
            }
        }
    }

    public function capNhatGhiChuKhaoSatHocPhan(Request $req)
    {
        $hocphanId = $req->hocphan_id;
        $ghichu = strip_tags($req->ghichu);
        $email = session()->get('email');

        if (null != $email) {
            $ttSv = $this->mainHandler->getStudentByEmail($email);

            if (null == $ttSv['masv']) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $masv = $ttSv['masv'];

            if ($this->khaoSatHandler->getKhaoSatHocPhanCount($masv, $hocphanId) > 0) {
                $this->khaoSatHandler->updateKhaoSatHocPhanGhiChu($masv, $hocphanId, $ghichu);
            } else {
                $this->khaoSatHandler->insertKhaoSatHocPhanGhiChu($masv, $hocphanId, $ghichu);
            }
        }
    }

    public function getCauhoikhaosat($id)
    {
        if (null == $id) {
            exit();
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttSv = $this->mainHandler->getStudentByEmail($email);
            $cauhoi = $this->khaoSatHandler->getCauhoiKhaosat();
            $lhp = $this->khaoSatHandler->getLophocphanBasicById($id);

            if (null != $lhp) {
                $mahocphan = $this->khaoSatHandler->getHocPhanById($lhp->id_hocphan);
                $gv = $this->khaoSatHandler->getGiangVienById($lhp->id_gv);

                return view('sv.danhgiakhaosat.cauhoikhaosat.add_cauhoikhaosat', compact('ttSv', 'cauhoi', 'lhp', 'mahocphan', 'gv', 'id'));
            }
        }
    }

    public function postCauhoikhaosat(Request $Request, $id)
    {
        $email = session()->get('email');

        if (null != $email) {
            $ttSv = $this->mainHandler->getStudentByEmail($email);
            $this->khaoSatHandler->saveCauHoiKhaoSat(array_merge($Request->all(), [
                'traloi' => $Request->input('traloi'),
                'idlop' => $Request->input('idlop'),
                'tuluan' => $Request->input('tuluan'),
            ]), $ttSv['masv']);

            return redirect()->route('sv.getIndex');
        }
    }

    public function tongHopKhaoSatHocPhan()
    {
        // This method currently has no view return, intentionally left as stub
    }

    public function getKhaosatvieclam()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();
        $namhoc = $this->khaoSatHandler->getNamHocList();

        $ttSv = (object) $ttSv;

        return view('sv.khaosat.khaosat_vieclam', compact('email', 'ttSv', 'nhHienhanh', 'namhoc'));
    }

    public function postKhaosatvieclam(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];

        $this->khaoSatHandler->saveKhaoSatViecLam($ttSv['masv'], $req->all());
        $statusMessage = (0 == count($this->khaoSatHandler->getDaCoVieclam($ttSv['masv'])))
            ? 'Bạn đã hoàn thành việc khảo sát việc làm !'
            : 'Bạn đã cập nhật việc khảo sát việc làm !';

        session()->put('saved', $statusMessage . ' Những thông tin được cung cấp trong phiếu thống kê thông tin này chỉ được sử dụng cho mục đích xây dựng cẩm nang kỹ năng xin việc cho sinh viên của Nhà trường');

        return view('sv.khaosat.khaosat_vieclam', compact('email', 'ttSv'));
    }
}

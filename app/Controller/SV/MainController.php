<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\SV\MainHandler;

class MainController extends AbstractSVController
{
    protected $handler;

    public function __construct(MainHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getIndex()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return view('sv.login');
        }

        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $namhoc = $this->handler->getNamHocHienHanh();
        $namhh = $this->handler->getNamHocHienHanh();
        if (!is_object($namhh)) {
            $namhh = (object)['id' => null, 'nambatdau' => null, 'namketthuc' => null, 'hocky' => null];
        }

        $gdtcIds = $this->handler->getHocPhanLoai(2);
        $doanIds = $this->handler->getHocPhanLoai(1);

        $diem = $this->handler->getDiem($ttSv['masv'], $gdtcIds);
        $diemdoan = $this->handler->getDiemDoan($ttSv['masv'], $doanIds);

        $diem = $diem->merge($diemdoan);
        $n = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }

            if (!in_array($d->namhoc . '_' . $d->hocky, $n)) {
                $n[] = $d->namhoc . '_' . $d->hocky;
            }
        }

        $diemkhac = $this->handler->getDiemKhac($ttSv['masv']);
        $hocvu = $this->handler->getHocVu($ttSv['masv']);

        return view('sv.diem.sv_diem', compact('namhoc', 'n', 'ttSv', 'diem', 'hocvu', 'diemkhac', 'namhh'));
    }

    public function getHocPhanConLai()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return view('sv.login');
        }

        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];
        $namhoc = $this->handler->getNamHocHienHanh();
        $namhh = $this->handler->getNamHocHienHanh();

        $gdtcIds = $this->handler->getHocPhanLoai(2);
        $doanIds = $this->handler->getHocPhanLoai(1);

        $diem = $this->handler->getDiem($masv, $gdtcIds);
        $diemdoan = $this->handler->getDiemDoan($masv, $doanIds);

        $diem = $diem->merge($diemdoan);
        $n = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }

            if (!in_array($d->namhoc . '_' . $d->hocky, $n)) {
                $n[] = $d->namhoc . '_' . $d->hocky;
            }
        }

        $diemkhac = $this->handler->getDiemKhac($masv);
        $hocvu = $this->handler->getHocVu($masv);

        $khoahocId = $ttSv['khoahoc_id'] ?? null;
        $nganhId = $ttSv['nganh_id'] ?? null;
        $dotDangky = $this->handler->getDotDangKy();

        $dot = null;
        $nhom = null;
        $nhomchung = null;
        $nhomtuchon = null;
        $nhomtoantruong = null;

        if (count($dotDangky) > 0) {
            $dot = $this->handler->getDotNganh($khoahocId, $nganhId, $dotDangky[0]->id);

            if (count($dot) > 0) {
                $cacheHp = $this->handler->getHocPhanCache();

                if ('' != $dot[0]->array_combo) {
                    $nhom = explode(',', $dot[0]->array_combo);
                }

                $nhomChungArray = $dot[0]->array_monchung ? explode(',', $dot[0]->array_monchung) : [];
                $nhomTuchonArray = $dot[0]->array_tuchon ? explode(',', $dot[0]->array_tuchon) : [];
                $nhomToantruongA = $dot[0]->array_toantruong ? explode(',', $dot[0]->array_toantruong) : [];

                $nhomchung = [];
                $nhomtuchon = [];
                $nhomtoantruong = [];

                foreach ($cacheHp as $h) {
                    if (in_array($h->id, $nhomChungArray)) {
                        $nhomchung[] = (object)[
                            'id' => $h->id,
                            'mahocphan' => $h->mahocphan,
                            'tenhocphan' => $h->tenhocphan,
                            'soTC' => $h->soTC,
                        ];
                    }

                    if (in_array($h->id, $nhomTuchonArray)) {
                        $nhomtuchon[] = (object)[
                            'id' => $h->id,
                            'mahocphan' => $h->mahocphan,
                            'tenhocphan' => $h->tenhocphan,
                            'soTC' => $h->soTC,
                        ];
                    }

                    if (in_array($h->id, $nhomToantruongA)) {
                        $nhomtoantruong[] = (object)[
                            'id' => $h->id,
                            'mahocphan' => $h->mahocphan,
                            'tenhocphan' => $h->tenhocphan,
                            'soTC' => $h->soTC,
                        ];
                    }
                }
            } else {
                $dot = null;
            }
        }

        $khoahoc_id = $khoahocId;
        $nganh_id = $nganhId;

        return view('sv.kehoach.hocphanconlai', compact('namhoc', 'n', 'ttSv', 'diem', 'hocvu', 'diemkhac', 'namhh', 'dot', 'khoahoc_id', 'nganh_id', 'nhom', 'nhomchung', 'nhomtuchon', 'nhomtoantruong'));
    }

    public function getTienDo()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return view('sv.login');
        }

        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];
        $namhoc = $this->handler->getNamHocHienHanh();
        $namhh = $this->handler->getNamHocHienHanh();

        $gdtcIds = $this->handler->getHocPhanLoai(2);
        $doanIds = $this->handler->getHocPhanLoai(1);

        $diem = $this->handler->getDiem($masv, $gdtcIds);
        $diemdoan = $this->handler->getDiemDoan($masv, $doanIds);

        $diem = $diem->merge($diemdoan);
        $n = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }

            if (!in_array($d->namhoc . '_' . $d->hocky, $n)) {
                $n[] = $d->namhoc . '_' . $d->hocky;
            }
        }

        $diemkhac = $this->handler->getDiemKhac($masv);
        $hocvu = $this->handler->getHocVu($masv);

        $khoahocId = $ttSv['khoahoc_id'] ?? null;
        $nganhId = $ttSv['nganh_id'] ?? null;
        $dotDangky = $this->handler->getDotDangKy();

        $dot = null;
        $nhom = null;
        $nhomchung = null;
        $nhomtuchon = null;
        $nhomtoantruong = null;

        if (count($dotDangky) > 0) {
            $dot = $this->handler->getDotNganh($khoahocId, $nganhId, $dotDangky[0]->id);

            if (count($dot) > 0) {
                $cacheHp = $this->handler->getHocPhanCache();

                if ('' != $dot[0]->array_combo) {
                    $nhom = explode(',', $dot[0]->array_combo);
                }

                $nhomChungArray = $dot[0]->array_monchung ? explode(',', $dot[0]->array_monchung) : [];
                $nhomTuchonArray = $dot[0]->array_tuchon ? explode(',', $dot[0]->array_tuchon) : [];
                $nhomToantruongA = $dot[0]->array_toantruong ? explode(',', $dot[0]->array_toantruong) : [];

                $nhomchung = [];
                $nhomtuchon = [];
                $nhomtoantruong = [];

                foreach ($cacheHp as $h) {
                    if (in_array($h->id, $nhomChungArray)) {
                        $nhomchung[] = (object)[
                            'id' => $h->id,
                            'mahocphan' => $h->mahocphan,
                            'tenhocphan' => $h->tenhocphan,
                            'soTC' => $h->soTC,
                        ];
                    }

                    if (in_array($h->id, $nhomTuchonArray)) {
                        $nhomtuchon[] = (object)[
                            'id' => $h->id,
                            'mahocphan' => $h->mahocphan,
                            'tenhocphan' => $h->tenhocphan,
                            'soTC' => $h->soTC,
                        ];
                    }

                    if (in_array($h->id, $nhomToantruongA)) {
                        $nhomtoantruong[] = (object)[
                            'id' => $h->id,
                            'mahocphan' => $h->mahocphan,
                            'tenhocphan' => $h->tenhocphan,
                            'soTC' => $h->soTC,
                        ];
                    }
                }
            } else {
                $dot = null;
            }
        }

        $khoahoc_id = $khoahocId;
        $nganh_id = $nganhId;

        return view('sv.kehoach.tiendo', compact('namhoc', 'n', 'ttSv', 'diem', 'hocvu', 'diemkhac', 'namhh', 'dot', 'khoahoc_id', 'nganh_id', 'nhom', 'nhomchung', 'nhomtuchon', 'nhomtoantruong'));
    }

    public function chonnhom(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (!is_numeric($req->id)) {
            exit();
        }

        $masv = session()->get('masv');
        $nhHienHanh = $this->handler->getNhHienHanhDangKy();

        $lophocphan = $this->handler->getLopHocPhanCache(($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null));
        $tkb = $this->handler->getStudentRegistrations($masv, ($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null));

        foreach ($tkb as $t) {
            foreach ($lophocphan as $lhp) {
                if ($lhp->id == $t->idlop) {
                    $t->thu = $lhp->thu;
                    $t->tuan = $lhp->tuan;
                    $t->tiet = $lhp->tiet;
                    $t->id_hocphan = $lhp->id_hocphan;
                    continue;
                }
            }
        }

        $cacheLhp = $this->handler->getLopHocPhanChiaNhom(($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null));
        $cacheGiangVien = $this->handler->getGiangVienConfigs();

        $select = [];

        foreach ($cacheLhp as $lhp) {
            if ($lhp->chianhom == $req->id) {
                $select2 = (object)[
                    'lhp_id' => $lhp->lhp_id,
                    'id' => $lhp->id,
                    'soluong' => $lhp->soluong,
                    'id_hocphan' => $lhp->id_hocphan,
                    'tiet' => $lhp->tiet,
                    'thu' => $lhp->thu,
                    'tuan' => $lhp->tuan,
                    'tenlop' => $lhp->tenlop,
                    'id_gv' => $lhp->id_gv,
                ];
                $select[] = $select2;
            }
        }

        foreach ($select as $ddk) {
            foreach ($cacheGiangVien as $_gv) {
                if ($_gv->id == $ddk->id_gv) {
                    $ddk->hodem = $_gv->hodem;
                    $ddk->ten = $_gv->ten;
                    $ddk->chucdanh = $_gv->chucdanh;
                    continue;
                }
            }
        }

        $hpchung = $this->handler->getHpChungByNhom($req->id, ($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null));

        return view('sv.kehoach.chonnhom', compact('select', 'nhHienHanh', 'hpchung', 'tkb'));
    }

    public function xemChiTietLHP(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (!is_numeric($req->id)) {
            exit();
        }

        $masv = session()->get('masv');
        $nhHienHanh = $this->handler->getNhHienHanhDangKy();
        $cacheGiangVien = $this->handler->getGiangVienConfigs();

        $lophocphan = $this->handler->getLopHocPhanCache(($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null));
        $tkb = $this->handler->getStudentRegistrations($masv, ($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null));

        foreach ($tkb as $t) {
            foreach ($lophocphan as $lhp) {
                if ($lhp->id == $t->idlop) {
                    $t->thu = $lhp->thu;
                    $t->tuan = $lhp->tuan;
                    $t->tiet = $lhp->tiet;
                    continue;
                }
            }
        }

        $bonus = '';

        if ('0' == session()->get('dangkychung_combo')) {
            $bonus = "AND (chianhom is null OR chianhom = '') ";
        }
        $caithien = $req->caithien;

        if (1 == $caithien) {
            $bonus = '';
        }

        $select = $this->handler->getLhpByHocPhanId((int)$req->id, ($nhHienHanh->id ?? null), ($nhHienHanh->hocky ?? null), $bonus);

        foreach ($select as $ddk) {
            foreach ($cacheGiangVien as $_gv) {
                if ($_gv->id == $ddk->id_gv) {
                    $ddk->hodem = $_gv->hodem ?: '';
                    $ddk->ten = $_gv->ten ?: '';
                    $ddk->chucdanh = $_gv->chucdanh ?: '';
                    continue;
                }
            }
        }

        $nhHienhanh = $nhHienHanh;

        return view('sv.kehoach.xemChiTiet', compact('select', 'nhHienhanh', 'tkb', 'caithien'));
    }

    public function getInfo()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        return view('sv.hocvu.tt_sinhvien', compact('ttSv'));
    }

    public function getLienhe()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $ttGv = $this->handler->getGiangVienList();

        return view('sv.info.sv_lienhe', compact('ttSv', 'ttGv'));
    }

    public function getLienheSV()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $db = $this->handler->getLopShMembersWithPhone($ttSv['lopsh_id'] ?? 0);

        return view('sv.info.danhsachlop', compact('db', 'ttSv'));
    }

    public function getPhieudk()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $tt_sv_basic = $this->handler->getStudentByEmail($email);

        if (null == $tt_sv_basic['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $tt_sv_basic['masv'];
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $ttSv = $this->handler->getStudentProfileByMasv($masv);
        $khoiluong = $this->handler->getRegistrationStats($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $tkb = $this->handler->getRegistrationDetails($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('sv.lophocphan.sv_phieukhoiluonghoctap', compact('ttSv', 'khoiluong', 'tkb', 'nhHienhanh'));
    }
}

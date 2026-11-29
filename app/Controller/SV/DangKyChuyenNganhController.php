<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Handler\SV\MainHandler;
use App\Handler\SV\DangKyChuyenNganhHandler;

class DangKyChuyenNganhController extends AbstractSVController
{
    protected MainHandler $handler;
    protected DangKyChuyenNganhHandler $chuyenNganhHandler;

    public function __construct(MainHandler $handler, DangKyChuyenNganhHandler $chuyenNganhHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->chuyenNganhHandler = $chuyenNganhHandler;
    }

    // ─── Xác nhận chuyên ngành ────────────────────────────────────────────────

    public function postxacnhandangkychuyennganh(Request $request)
    {
        exit('Đã hết hạn đăng ký');

        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv['masv'];

        $nv1 = $request->nv1;
        $nv2 = $request->nv2;
        $nv3 = $request->nv3;
        $nv4 = $request->nv4;
        $nv5 = $request->nv5;
        $nv6 = $request->nv6;

        $this->chuyenNganhHandler->insertXacNhanChuyenNganh($masv, $nv1, $nv2, $nv3, $nv4, $nv5, $nv6);

        $error = "<span style='color: #FFF'>Bạn đã xác nhận chuyên ngành thành công. Vui lòng xác nhận việc đăng ký và in phiếu đăng ký chuyên ngành nộp về VP Khoa Khoa học máy tính hoặc Khoa Kinh tế số & Thương mại điện tử<br/>";
        Session::flash('flash_message', $error);

        return redirect()->route('sv.xacnhandangkychuyennganh');
    }

    public function xacnhandangkychuyennganh()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];

        if (false !== strpos($masv, '21IT')) {
        } elseif (false !== strpos($masv, '21BA')) {
        } else {
            return redirect()->route('sv.getTKB');
        }

        return view('sv.dangkychuyennganh.xacnhan', compact('ttSv'));
    }

    public function xacnhandangkychuyennganhGCP()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];

        if (false !== strpos($masv, '20IT')) {
        } elseif (false !== strpos($masv, '20BA')) {
        } else {
            return redirect()->route('sv.getTKB');
        }

        return view('sv.dangkychuyennganh.xacnhanGCP', compact('ttSv'));
    }

    // ─── Đăng ký chuyên ngành ─────────────────────────────────────────────────

    public function getdangkyChuyenNganh()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dacodk = $this->chuyenNganhHandler->getDangKyByMasvAndDot($ttSv['masv'], 3);

        if (count($dacodk) > 0) {
            return redirect()->route('sv.xacnhandangkychuyennganh');
        }

        $masv = $ttSv->masv;

        if (false !== strpos($masv, '21IT')) {
        } elseif (false !== strpos($masv, '21BA')) {
        } else {
            return redirect()->route('sv.getTKB');
        }

        return view('sv.dangkychuyennganh.dangky', compact('ttSv'));
    }

    public function postdangkyChuyenNganh(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv['masv'];

        $gv = $this->chuyenNganhHandler->getGVCNByMasv($masv);

        $emailKhoa = '';
        $tenKhoa = '';
        $emailGVCN = '';
        $tenGVCN = '';
        $lopsh = '';

        if (count($gv) > 0) {
            $emailGVCN = $gv[0]->email;
            $tenGVCN = $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
            $lopsh = $gv[0]->tenlop;
        }

        if (false !== strpos($masv, '21IT')) {
            $tenKhoa = 'Khoa Khoa học máy tính';
            $emailKhoa = 'cs@vku.udn.vn';
        } elseif (false !== strpos($masv, '21BA')) {
            $tenKhoa = 'Khoa Kinh tế số & Thương mại điện tử';
            $emailKhoa = 'de@vku.udn.vn';
        }

        $email = $ttSv['email'];
        $hoten = $ttSv['hodem'] . ' ' . $ttSv['ten'];
        $masv = $ttSv['masv'];

        $nv1 = $request->nv1;
        $nv2 = $request->nv2;
        $nv3 = $request->nv3;
        $nv4 = $request->nv4;
        $nv5 = $request->nv5;

        $this->chuyenNganhHandler->insertDangKyChuyenNganh(3, $masv, $nv1, $nv2, $nv3, $nv4, $nv5);

        $nganh = $this->chuyenNganhHandler->getDanhSachChuyenNganh();
        $dacodk = $this->chuyenNganhHandler->getDangKyByMasvAndDot($masv, 3);

        $ccontent = '';

        if (count($dacodk) > 0) {
            $maps = [
                'Nguyện vọng 1' => $dacodk[0]->nv1 ?? '',
                '- Nguyện vọng 2' => $dacodk[0]->nv2 ?? '',
                '- Nguyện vọng 3' => $dacodk[0]->nv3 ?? '',
                '- Nguyện vọng 4' => $dacodk[0]->nv4 ?? '',
                '- Nguyện vọng 5' => $dacodk[0]->nv5 ?? '',
            ];

            foreach ($maps as $label => $value) {
                if ('' != $value) {
                    foreach ($nganh as $n) {
                        if ($n->id == $value) {
                            $ccontent .= $label . ': <b>' . $n->tenChuyenNganh . '</b><br/>';
                            break;
                        }
                    }
                }
            }
        }

        $this->chuyenNganhHandler->sendMailDangKyChuyenNganh([
            'emailFrom' => $email,
            'tenFrom' => $hoten,
            'masv' => $masv,
            'lopsh' => $lopsh,
            'emailGVCN' => $emailGVCN,
            'tenGVCN' => $tenGVCN,
            'ccontent' => $ccontent,
            'type' => 'chuyennganh',
        ]);

        $error = "<span style='color: #FFF'>Bạn đã đăng ký chuyên ngành thành công.</span>";
        Session::flash('flash_message', $error);

        return redirect()->route('sv.xacnhandangkychuyennganh');
    }

    // ─── In điểm ─────────────────────────────────────────────────────────────

    public function inDiem(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv['masv'];

        $req->maSV = $masv;
        $req->namhoc = 5;
        $req->hocky = 1;

        if ('true' === $req->ck) {
            $diem = $this->chuyenNganhHandler->getDiemSinhVien($masv, $req->namhoc, $req->hocky, 'all');
            $tk = '';
        } elseif ('true' === $req->cn) {
            $diem = $this->chuyenNganhHandler->getDiemSinhVien($masv, $req->namhoc, $req->hocky, 'namhoc');
            $namhoc = $this->chuyenNganhHandler->getNamHocById($req->namhoc);
            $tk = 'Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;
        } else {
            $diem = $this->chuyenNganhHandler->getDiemSinhVien($masv, $req->namhoc, $req->hocky, 'hocky');
            $namhoc = $this->chuyenNganhHandler->getNamHocById($req->namhoc);
            $tk = 'Học kỳ ' . $req->hocky . ' Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;
        }

        $sinhvien = $this->chuyenNganhHandler->getSinhVienWithProfile($masv);

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return view('sv.dangkychuyennganh.phieu', compact('ttSv', 'diem', 'sinhvien', 'now', 'tk'));
    }

    public function inDiemGCP(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv['masv'];

        $req->maSV = $masv;
        $req->namhoc = 4;
        $req->hocky = 1;

        if ('true' === $req->ck) {
            $diem = $this->chuyenNganhHandler->getDiemSinhVien($masv, $req->namhoc, $req->hocky, 'all');
            $tk = '';
        } elseif ('true' === $req->cn) {
            $diem = $this->chuyenNganhHandler->getDiemSinhVien($masv, $req->namhoc, $req->hocky, 'namhoc');
            $namhoc = $this->chuyenNganhHandler->getNamHocById($req->namhoc);
            $tk = 'Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;
        } else {
            $diem = $this->chuyenNganhHandler->getDiemSinhVien($masv, $req->namhoc, $req->hocky, 'hocky');
            $namhoc = $this->chuyenNganhHandler->getNamHocById($req->namhoc);
            $tk = 'Học kỳ ' . $req->hocky . ' Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;
        }

        $sinhvien = $this->chuyenNganhHandler->getSinhVienWithProfile($masv);

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return view('sv.dangkychuyennganh.phieuGCP', compact('ttSv', 'diem', 'sinhvien', 'now', 'tk'));
    }

    // ─── Đăng ký nhóm lớp học phần ───────────────────────────────────────────

    public function dangKyNhomThemLopHP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }
        $masv = $ttSv['masv'];

        $chuoi = $request->chuoi;
        $temp = explode('|', $chuoi);

        foreach ($temp as $t) {
            if ('' == $t) {
                continue;
            }
            $t2 = explode('_', $t);
            $hocphanId = $t2[0];
            $idlop = $t2[1];
            $max = $t2[2];
            $this->_dangKyHP($hocphanId, $idlop, $max, $masv, $nhHienhanh);
        }

        return redirect()->back();
    }

    public function dangKyNhomLopHP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }
        $masv = $ttSv['masv'];

        $this->chuyenNganhHandler->xoaDangKyTruTrongTam($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $chuoi = $request->chuoi;
        $temp = explode('|', $chuoi);

        foreach ($temp as $t) {
            if ('' == $t) {
                continue;
            }
            $t2 = explode('_', $t);
            $hocphanId = $t2[0];
            $idlop = $t2[1];
            $max = $t2[2];
            $this->_dangKyHP($hocphanId, $idlop, $max, $masv, $nhHienhanh);
        }

        return redirect()->back();
    }

    /**
     * Thực hiện đăng ký một học phần (ủy thác cho handler).
     */
    private function _dangKyHP($hocphanId, $idlop, $max, $masv, $nhHienhanh, $caithien = null)
    {
        $result = $this->chuyenNganhHandler->registerHocPhan(
            (int)$hocphanId,
            (int)$idlop,
            (int)$max,
            $masv,
            $nhHienhanh,
            null !== $caithien ? (int)$caithien : null
        );

        if ('hocvu_error' === $result['status'] || 'full' === $result['status']) {
            Session::flash('flash_message', $result['message']);

            return redirect()->route('sv.dangkyTinChi');
        }

        if ('duplicate' === $result['status']) {
            Session::flash('flash_message', $result['message']);

            return redirect()->route('sv.dangkyTinChi');
        }

        if ('conflict' === $result['status']) {
            Session::flash('flash_message', $result['message']);
        }

        if ('1' == $caithien) {
            return redirect()->route('sv.dangkyKhaoSatHocGhep');
        }

        return redirect()->back();
    }

    public function xoaDangKyTungLopHP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (!is_numeric($request->id)) {
            exit();
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $this->chuyenNganhHandler->deleteDangKyHocPhan((int)$request->id, $masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $error = "<span style='color: yellow'><b></b>Bạn đã thao tác xóa lớp học phần thành công</span><br/>";
        Session::flash('flash_message', $error);

        if ('1' == $request->caithien) {
            return redirect()->route('sv.dangkyKhaoSatHocGhep');
        }

        return redirect()->route('sv.dangkyTinChi');
    }

    // ─── Chọn nhóm ───────────────────────────────────────────────────────────

    public function chonnhom(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (!is_numeric($req->id)) {
            exit();
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        if (isset($nhHienhanh)) { $nhHienhanh->hocky = 2; }

        $tkb = $this->chuyenNganhHandler->getTKBSinhVien($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $select = $this->chuyenNganhHandler->getLopHPByChiaNhom((int)$req->id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $hpchung = $this->chuyenNganhHandler->getLopHPChung((int)$req->id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('sv.dangkytinchi.chonnhom', compact('ttSv', 'select', 'nhHienhanh', 'hpchung', 'tkb'));
    }

    // ─── Khảo sát mở lớp ────────────────────────────────────────────────────

    public function dangkyKhaoSatMoLop()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];
        $namhoc = $this->handler->getNamHocHienHanh();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dsLophp = $this->chuyenNganhHandler->getDanhSachHocPhan();
        $dsLophpLeft = $this->chuyenNganhHandler->getDiemSVByMasv($masv);
        $khaoSatChitiet = $this->chuyenNganhHandler->getKhaoSatChiTietMoLop($masv);
        $nganh = $this->chuyenNganhHandler->getNganhByMasv($masv);

        $i = 0;

        foreach ($dsLophp as $d) {
            foreach ($dsLophpLeft as $diem) {
                if ($diem->mahocphan == $d->mahocphan) {
                    $dsLophp[$i]->trangthai = ('' != $diem->diemchu) ? $diem->diemchu : '';
                    $dsLophp[$i]->hocky = $diem->hocky;
                    $dsLophp[$i]->namhoc = $diem->namhoc;
                }
            }

            foreach ($khaoSatChitiet as $k) {
                if ($d->id == $k->hp_id) {
                    $dsLophp[$i]->dangky = '1';
                }
            }
            $i++;
        }

        $khaosat = $this->chuyenNganhHandler->getKhaoSatById(2);

        return view('sv.khaosat.khaosat_molop', compact('ttSv', 'dsLophp', 'khaosat', 'nhHienhanh', 'namhoc', 'nganh'));
    }

    public function addKhaoSat(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;
        $hpId = $request->id;
        $dotId = $request->dot_id;

        $cochua = $this->chuyenNganhHandler->checkKhaoSatExists($masv, (int)$hpId);

        if (0 == count($cochua)) {
            $this->chuyenNganhHandler->insertKhaoSatChiTiet((int)$dotId, (int)$hpId, $masv);
        }

        return redirect()->back();
    }

    public function removeKhaoSat(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;
        $dotId = $request->dot_id;
        $hpId = $request->id;

        $this->chuyenNganhHandler->deleteKhaoSatChiTiet((int)$hpId, $masv, (int)$dotId);

        return redirect()->back();
    }

    public function getListKhaoSat($id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $namhoc = $this->handler->getNamHocHienHanh();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $item = $this->chuyenNganhHandler->getDoanChiTiet((int)$id);

        return view('sv.doan.doan_chitiet', compact('ttSv', 'item', 'nhHienhanh', 'namhoc'));
    }

    // ─── Đăng ký học ghép ────────────────────────────────────────────────────

    public function dangkyKhaoSatHocGhep()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        set_time_limit(0);
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv['masv'];
        $namhoc = $this->handler->getNamHocHienHanh();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dsLophp = $this->chuyenNganhHandler->getDanhSachHocPhan();
        $dsLophpLeft = $this->chuyenNganhHandler->getDiemSVByMasv($masv);
        $khaoSatChitiet = $this->chuyenNganhHandler->getKhaoSatHocGhepDetails($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $nganh = $this->chuyenNganhHandler->getNganhByMasv($masv);

        $i = 0;

        foreach ($dsLophp as $d) {
            foreach ($dsLophpLeft as $diem) {
                if ($diem->mahocphan == $d->mahocphan) {
                    $dsLophp[$i]->trangthai = ('' != $diem->diemchu) ? $diem->diemchu : '';
                    $dsLophp[$i]->hocky = $diem->hocky;
                    $dsLophp[$i]->namhoc = $diem->namhoc;
                }
            }
            $i++;
        }

        $khaosat = $this->chuyenNganhHandler->getActiveKhaoSat();

        return view(
            'sv.dangkytinchi.dangky_hocghep',
            compact('khaoSatChitiet', 'ttSv', 'dsLophp', 'khaosat', 'nhHienhanh', 'namhoc', 'nganh')
        );
    }

    // ─── Thống kê (admin) ─────────────────────────────────────────────────────

    public function thongkedangkychuyennganh(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->chuyenNganhHandler->getGiangVienByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            $user = Auth::user()->username;
            $level = $this->chuyenNganhHandler->getUserLevel($user);
            $ttGv = $this->chuyenNganhHandler->getGiangVienByUsername($user);
        }

        $thongkeData = $this->chuyenNganhHandler->getThongKeChuyenNganhData();

        return view('admincp.chuyennganh.get_thongke_chuyennganh', compact('ttGv', 'thongkeData'));
    }

    public function thongkedangkychuyennganhGCP(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->chuyenNganhHandler->getGiangVienByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            $user = Auth::user()->username;
            $level = $this->chuyenNganhHandler->getUserLevel($user);
            $ttGv = $this->chuyenNganhHandler->getGiangVienByUsername($user);
        }

        $thongkeDataGCP = $this->chuyenNganhHandler->getThongKeChuyenNganhGCPData();

        return view('admincp.chuyennganh.get_thongke_chuyennganh_gcp', compact('ttGv', 'thongkeDataGCP'));
    }

    public function homethongkedangkychuyennganh(Request $req)
    {
        $this->_definePathConstants();
        $thongkeData = $this->chuyenNganhHandler->getThongKeChuyenNganhData();

        return view('home.thongke.get_thongke_chuyennganh', compact('thongkeData'));
    }

    public function homethongkedangkychuyennganhGCP(Request $req)
    {
        $this->_definePathConstants();
        $thongkeDataGCP = $this->chuyenNganhHandler->getThongKeChuyenNganhGCPData();

        return view('home.thongke.get_thongke_chuyennganhGCP', compact('thongkeDataGCP'));
    }

    public function xuatdangkychuyennganh(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->chuyenNganhHandler->getGiangVienByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            $user = Auth::user()->username;
            $level = $this->chuyenNganhHandler->getUserLevel($user);
            $ttGv = $this->chuyenNganhHandler->getGiangVienByUsername($user);
        }

        $nganh = $this->chuyenNganhHandler->getDanhSachChuyenNganhDangKy();
    }

    // ─── Đăng ký chuyên ngành GCP ────────────────────────────────────────────

    public function getdangkyChuyenNganhGCP()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        exit('Đã hết thời hạn đăng ký chương trình này');

        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dacodk = $this->chuyenNganhHandler->getDangKyByMasvAndDot($ttSv['masv'], 2);

        if (count($dacodk) > 0) {
            return redirect()->route('sv.xacnhandangkychuyennganhGCP');
        }

        $masv = $ttSv['masv'];

        if (false !== strpos($masv, '20IT')) {
        } elseif (false !== strpos($masv, '20BA')) {
        } else {
            return redirect()->route('sv.getTKB');
        }

        return view('sv.dangkychuyennganh.dangkyGCP', compact('ttSv'));
    }

    public function postdangkyChuyenNganhGCP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv['masv'];

        $gv = $this->chuyenNganhHandler->getGVCNByMasv($masv);

        $emailKhoa = '';
        $tenKhoa = '';
        $emailGVCN = '';
        $tenGVCN = '';
        $lopsh = '';

        if (count($gv) > 0) {
            $emailGVCN = $gv[0]->email;
            $tenGVCN = $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
            $lopsh = $gv[0]->tenlop;
        }

        if (false !== strpos($masv, '20IT')) {
            $tenKhoa = 'Khoa Khoa học máy tính';
            $emailKhoa = 'cs@vku.udn.vn';
        } elseif (false !== strpos($masv, '20BA')) {
            $tenKhoa = 'Khoa Kinh tế số & Thương mại điện tử';
            $emailKhoa = 'de@vku.udn.vn';
        }

        $email = $ttSv['email'];
        $hoten = $ttSv['hodem'] . ' ' . $ttSv['ten'];
        $masv = $ttSv['masv'];
        $nv1 = $request->nv1;

        $this->chuyenNganhHandler->insertDangKyChuyenNganhGCP($masv, $nv1);

        $nganh = $this->chuyenNganhHandler->getDanhSachChuyenNganh();
        $dacodk = $this->chuyenNganhHandler->getDangKyByMasvAndDot($masv, 2);

        $ccontent = '';

        if (count($dacodk) > 0 && '' != ($dacodk[0]->nv1 ?? '')) {
            foreach ($nganh as $n) {
                if ($n->id == $dacodk[0]->nv1) {
                    $ccontent .= 'Đăng ký chương trình đào tạo: <b>' . $n->tenChuyenNganh . '</b><br/>';
                    break;
                }
            }
        }

        $this->chuyenNganhHandler->sendMailDangKyChuyenNganh([
            'emailFrom' => $emailKhoa,
            'tenFrom' => $tenKhoa,
            'masv' => $masv,
            'lopsh' => $lopsh,
            'emailGVCN' => $emailGVCN,
            'tenGVCN' => $tenGVCN,
            'ccontent' => $ccontent,
            'type' => 'gcp',
            'emailSV' => $email,
            'hotenSV' => $hoten,
        ]);

        $error = "<span style='color: #FFF'>Bạn đã đăng ký chương trình đào tạo kỹ sư toàn cầu thành công.</span>";
        Session::flash('flash_message', $error);

        return redirect()->route('sv.xacnhandangkychuyennganhGCP');
    }

    /**
     * Định nghĩa các hằng số đường dẫn tĩnh cho view thống kê.
     */
    private function _definePathConstants(): void
    {
        $baseUrl = config('app.url');

        if (!defined('DATA_URL')) {
            define('DATA_URL', $baseUrl);
        }

        if (!defined('BASE_URL')) {
            define('BASE_URL', $baseUrl);
        }

        if (!defined('BASE_ADMIN_URL')) {
            define('BASE_ADMIN_URL', $baseUrl . 'admincp/');
        }

        if (!defined('ROOT_PATH')) {
            $_SERVER['DOCUMENT_ROOT'] = substr($_SERVER['SCRIPT_FILENAME'], 0, (stripos($_SERVER['SCRIPT_FILENAME'], $_SERVER['SCRIPT_NAME']) + 1));
            define('ROOT_PATH', $_SERVER['DOCUMENT_ROOT'] . '/');
        }

        if (!defined('ADMIN_PATH')) {
            define('ADMIN_PATH', ROOT_PATH . 'admincp/');
        }

        if (!defined('LOG_PATH')) {
            define('LOG_PATH', ROOT_PATH . 'logs/');
        }

        if (!defined('IMG_URL')) {
            define('IMG_URL', BASE_URL . 'images/');
        }

        if (!defined('IMG_ADMIN_URL')) {
            define('IMG_ADMIN_URL', BASE_ADMIN_URL . 'js/');
        }

        if (!defined('JS_URL')) {
            define('JS_URL', BASE_URL . 'js/');
        }

        if (!defined('JS_ADMIN_URL')) {
            define('JS_ADMIN_URL', BASE_ADMIN_URL . 'js/');
        }

        if (!defined('CSS_URL')) {
            define('CSS_URL', BASE_URL . 'css/');
        }

        if (!defined('CSS_ADMIN_URL')) {
            define('CSS_ADMIN_URL', BASE_ADMIN_URL . 'css/');
        }

        if (!defined('MODELS_PATH')) {
            define('MODELS_PATH', ADMIN_PATH . 'models/');
        }

        if (!defined('VIEWS_PATH')) {
            define('VIEWS_PATH', ROOT_PATH . 'views/');
        }

        if (!defined('VIEWS_ADMIN_PATH')) {
            define('VIEWS_ADMIN_PATH', ADMIN_PATH . 'views/');
        }

        if (!defined('VIEWS_COMMON_ADMIN_PATH')) {
            define('VIEWS_COMMON_ADMIN_PATH', VIEWS_ADMIN_PATH . 'common/');
        }

        if (!defined('VIEWS_COMMON_PATH')) {
            define('VIEWS_COMMON_PATH', VIEWS_PATH . 'common/');
        }
    }
}

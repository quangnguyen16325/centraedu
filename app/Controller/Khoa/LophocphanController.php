<?php

namespace App\Controller\Khoa;

use App\Controller\Base\AbstractKhoaController;
use App\Handler\Khoa\LophocphanHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Entity\Namhoc;
use App\Helpers\Helper;

class LophocphanController extends AbstractKhoaController
{
    public function __construct(
        private readonly LophocphanHandler $handler
    ) {
        parent::__construct();
        set_time_limit(180);
    }

    public function getDSLopHPDiemdanh()
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $today = date('D');

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sun' == $today) {
            $today = 'Chủ nhật';
        }

        $dsLophp = $this->handler->getDsLopHpDiemDanh(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $today);
        $isdiemdanh = $this->handler->getDiemDanhLopByDate($currentDate);
        $isdaydu = $this->handler->getDiemDanhDayDuByDate($currentDate);

        return view('admincp.diemdanh.ad_dslopdiemdanh', ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc, 'isdiemdanh' => $isdiemdanh, 'isdaydu' => $isdaydu, 'today' => $today]);
    }

    public function getDSVang()
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dsvang = $this->handler->getDsVangFull(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('admincp.diemdanh.ad_dsvang_full', ['dsvang' => $dsvang, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc]);
    }

    public function getDSVangHomNay()
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $dsvang = $this->handler->getDsVangHomNay($currentDate);

        return view('admincp.diemdanh.ad_dsvang', ['dsvang' => $dsvang, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc]);
    }

    public function getDiemdanh($id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $lop = $this->handler->getLopShById($id);
        $dsSv = $this->handler->getDsSvDiemDanhByLopSh($id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('admincp.diem.diemdanh.ad_diemdanh', ['dsSv' => $dsSv, 'lop' => $lop]);
    }

    public function getDiemdanhSV($masv)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $chitietVang = $this->handler->getChiTietVangSV($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $infoSv = $this->handler->getInfoSinhVien($masv);

        return view('admincp.diem.diemdanh.ad_chitietvang', ['chitietVang' => $chitietVang, 'infoSv' => $infoSv]);
    }

    public function getDSLop()
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $dslopsh = $this->handler->getDsLopSh();

        return view('admincp.diem.ad_danhsachlop', ['dslopsh' => $dslopsh]);
    }

    public function getDSLopHP(Request $req)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $email = session()->get('email');

        if ('ptthanh@vku.udn.vn' == $email) {
            exit();
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (isset($req->namhoc) && '' != $req->namhoc) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['id'] = $req->namhoc;
            }
        }

        if (isset($req->hocky) && '' != $req->hocky) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['hocky'] = $req->hocky;
            }
        }

        $thu = $req->thu;
        $sapxep = $req->sapxep;

        $dsLophp = $this->handler->getDsLopHP(($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null), $thu, $sapxep);

        return view('admincp.lophocphan.ad_dslophocphan', ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc]);
    }

    public function getDSLopTiengAnh(Request $req)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dsLophp = $this->handler->getDsLopTiengAnh();

        return view('admincp.lopkhac.ad_dslophocphantienganh', ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc]);
    }

    public function chodiemDSLopTiengAnh(Request $req, $id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $this->handler->chodiemDsLopTiengAnh($id);

        Session::flash('flash_message', 'Đã cập nhật điểm A cho sinh viên miễn');

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dsLophp = $this->handler->getDsLopTiengAnh();

        return view('admincp.lopkhac.ad_dslophocphantienganh', ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc]);
    }

    public function getDSlopGDPG(Request $req)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dsLophp = $this->handler->getDsLopGDQP();

        return view('admincp.lopkhac.ad_dslophocphanGDGP', ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh, 'namhoc' => $namhoc]);
    }

    public function getTrongso($id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if ('admin' == $emailadmin) {
            $ttGv = $this->handler->getGiangVienByEmail($email);
            $lophp = $this->handler->getLopHPById($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangVienByEmail($email);
            } else {
                /** @var \App\Entity\User $authUser */
                $authUser = \Illuminate\Support\Facades\Auth::user();
                $user = $authUser->username;
                $ttGv = $this->handler->getGiangVienByUsername($user);
            }
            $lophp = $this->handler->getLopHPById($id);
        }

        $tsLhp = $this->handler->getTrongsoByLopHP($id);

        return view('admincp.lophocphan.set_trongso', ['ttGv' => $ttGv, 'tsLhp' => $tsLhp, 'lophp' => $lophp]);
    }

    public function postTrongso(Request $request, $id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $emailadmin = session()->get('emailadmin');
        $email = session()->get('email');

        if ('admin' == $emailadmin) {
            $ttGv = $this->handler->getGiangVienByEmail($email);
            $lophp = $this->handler->getLopHPById($id);

            $chuyencan = $request->chuyen_can;
            $baitap = $request->bai_tap;
            $giuaky = $request->giua_ky;
            $cuoiky = $request->cuoi_ky;
            $doan = $request->do_an;

            if (((float)$chuyencan + (float)$baitap + (float)$giuaky + (float)$cuoiky + (float)$doan) == 1) {
                $this->handler->upsertTrongso($id, 1, $chuyencan);
                $this->handler->upsertTrongso($id, 2, $baitap);
                $this->handler->upsertTrongso($id, 3, $giuaky);
                $this->handler->upsertTrongso($id, 4, $cuoiky);
                $this->handler->upsertTrongso($id, 5, $doan);
            } else {
                return redirect()->route('gv.getTrongso', $id)->with(['flash_level' => 'unsuccess', 'flash_message' => 'Thay đổi không thành công!']);
            }

            $tsLhp = $this->handler->getTrongsoByLopHP($id);

            return view('admincp.lophocphan.set_trongso', ['ttGv' => $ttGv, 'tsLhp' => $tsLhp, 'lophp' => $lophp]);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getThemSVLHP($id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $emailadmin = session()->get('emailadmin');

        if ('admin' == $emailadmin) {
            $dssvlhp = $this->handler->getDsSvTrongLopHP($id);
            $lophp = $this->handler->getLopHPById($id);
            $hocphanId = $this->handler->getHocPhanIdOfLopHP($id);
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $giangvienTen = $this->handler->getTeacherFullNameById($lophp->id_gv);
            $danhsachchitiet_id = $this->handler->getTheoryClassIdByName(
                (string)$lophp->tenlop,
                $nhHienhanh['hocky'] ?? null,
                $nhHienhanh['id'] ?? null
            );

            return view('admincp.lophocphan.them_svlophp', [
                'dssvlhp' => $dssvlhp,
                'hocphanId' => $hocphanId,
                'lophp' => $lophp,
                'nhHienhanh' => $nhHienhanh,
                'giangvienTen' => $giangvienTen,
                'danhsachchitiet_id' => $danhsachchitiet_id,
            ]);
        }
    }

    public function postThemSVLHP(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $namhoc = trim(($nhHienhanh['id'] ?? null));
            $hocky = trim(($nhHienhanh['hocky'] ?? null));

            $listsv = $request->listsv;
            $lanhoc = $request->lanhoc;
            $hocphanId = $request->hocphan_id;

            $masv = explode(PHP_EOL, $listsv);

            $error = '';

            foreach ($masv as $s) {
                if ('' == $s) {
                    continue;
                }
                $s = strtoupper($s);

                $dacosv = $this->handler->checkSinhVienTonTai($s);

                if (0 == count($dacosv)) {
                    $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                } else {
                    $dacosv = $this->handler->checkHocVuKetQua($s);

                    if (count($dacosv) > 0) {
                        $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $dacosv[0]->status . '</span><br/>';
                    } else {
                        $daco = $this->handler->checkSvDaTrongLopHP($id, $s);

                        if (0 == count($daco)) {
                            $smonhocnay = $this->handler->getTKBLopHP($id);
                            $cacmonhoc = $this->handler->getCacMonHocSvTrongKy($s, $hocky, $namhoc);

                            $error2 = '';

                            foreach ($cacmonhoc as $cac) {
                                if ($cac->thu == $smonhocnay[0]->thu) {
                                    $cac->tuan = str_replace(', ', ',', $cac->tuan);
                                    $cac->tuan = Helper::convert_tuan($cac->tuan);
                                    $tuan2 = $smonhocnay[0]->tuan;
                                    $cac->tuan = $cac->tuan ? $cac->tuan : $tuan2;

                                    $smonhocnay[0]->tuan = str_replace(', ', ',', $smonhocnay[0]->tuan);
                                    $congatquangkhong = explode(',', $smonhocnay[0]->tuan);
                                    $tuan2 = $smonhocnay[0]->tuan;

                                    if (count($congatquangkhong) <= 1) {
                                        for ($i = 0; $i < count($congatquangkhong); $i++) {
                                            $tchange = '';
                                            $bb = explode('->', trim($congatquangkhong[$i]));

                                            if (count($bb) > 1) {
                                                for ($ii = $bb[0]; $ii <= $bb[1]; $ii++) {
                                                    $tchange .= $ii . ',';
                                                }
                                            }
                                            $tchange = substr($tchange, 0, -1);
                                            $smonhocnay[0]->tuan = str_replace($congatquangkhong[$i], $tchange, $smonhocnay[0]->tuan);
                                        }
                                    }
                                    $smonhocnay[0]->tuan = $smonhocnay[0]->tuan ? $smonhocnay[0]->tuan : $tuan2;

                                    // Kiểm tra trùng tiết
                                    $tietConflicts = [
                                        '1->2' => ['1->2', '1->3', '1->4', '2->3', '2->4'],
                                        '1->3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
                                        '1->4' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
                                        '2->3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
                                        '2->4' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
                                        '3->4' => ['1->3', '1->4', '2->3', '2->4', '3->4'],
                                        '6->7' => ['6->7', '6->8', '6->9', '7->8', '7->9'],
                                        '6->8' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
                                        '6->9' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
                                        '7->8' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
                                        '7->9' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
                                        '8->9' => ['6->8', '6->9', '7->8', '7->9', '8->9'],
                                    ];

                                    $cacTietCac = $cac->tiet;
                                    $tietMonNay = $smonhocnay[0]->tiet;

                                    if (isset($tietConflicts[$cacTietCac]) && in_array($tietMonNay, $tietConflicts[$cacTietCac])) {
                                        $tuanhople = true;
                                        $chiatuan = explode(',', $cac->tuan);

                                        if (count($chiatuan) > 1) {
                                            foreach ($chiatuan as $c) {
                                                if (false === strpos(',' . $smonhocnay[0]->tuan . ',', ',' . $c . ',')) {
                                                    $tuanhople = false;
                                                }
                                            }
                                        } else {
                                            if (false === strpos(',' . $smonhocnay[0]->tuan . ',', ',' . $cac->tuan . ',')) {
                                                $tuanhople = false;
                                            }
                                        }

                                        if ($tuanhople) {
                                            $error2 .= "<span style='color: red'><b>Trùng TKB </b>Thứ " . $cac->thu . ' ' . $cac->tiet . ' của lớp ' . $cac->tenlop . '</span><br/>';
                                        }
                                    }
                                }
                            }

                            if ('' != $error2) {
                                $error .= $error2;
                            } else {
                                if (1 == $lanhoc) {
                                    $kiemtrahocphan = $this->handler->kiemTraHocPhanSV($s, $id);

                                    if (count($kiemtrahocphan) > 0) {
                                        $lthanh = $this->handler->kiemTraLopThucHanh($id);

                                        if (count($lthanh) > 0) {
                                            $lanhoc = 1;
                                        } else {
                                            if ($kiemtrahocphan[0]->namhoc == $namhoc) {
                                                if ($kiemtrahocphan[0]->hocky == $hocky) {
                                                    $lanhoc = 1;
                                                }
                                            } else {
                                                $lanhoc = 2;
                                            }
                                        }
                                    } else {
                                        $lanhoc = 1;
                                    }
                                }

                                $trangthai = 1;
                                $kiemtradaxacnhanchua = $this->handler->kiemTraTrangThaiDK($s, $namhoc, $hocky);

                                if (count($kiemtradaxacnhanchua) > 0) {
                                    if ($kiemtradaxacnhanchua[0]->count > 0) {
                                        $trangthai = 1;
                                    } else {
                                        $trangthai = 2;
                                    }
                                }

                                $hienthilanhoc = 1 == $lanhoc ? '' : ' ( học lại) ';
                                $diem = ',,,,';
                                $this->handler->themSvVaoLopHP($id, $hocphanId, $s, $namhoc, $hocky, $lanhoc, $diem, $trangthai);
                                $error .= "<span style='color: #FFF'><b>Thêm thành công mã SV " . $s . ' ' . $hienthilanhoc . '</span><br/>';
                            }
                        } else {
                            $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã có trong lớp học phần này rồi</span><br/>';
                        }
                    }
                }
            }

            if ($error) {
                Session::flash('flash_message', $error);
            }

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function postXoaSVLHP(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $namhoc = trim(($nhHienhanh['id'] ?? null));
            $hocky = trim(($nhHienhanh['hocky'] ?? null));

            $this->handler->xoaSvKhoiLopHP($id, $hocky, $namhoc);

            Session::flash('flash_message', 'Đã xóa thành công ra khỏi lớp học phần');

            return redirect()->back();
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function XoaAllSVLHP($id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $namhoc = trim(($nhHienhanh['id'] ?? null));
            $hocky = trim(($nhHienhanh['hocky'] ?? null));

            $this->handler->xoaAllSvKhoiLopHP($id, $hocky, $namhoc);

            Session::flash('flash_message', 'Đã xóa thành công ra khỏi lớp học phần');

            return redirect()->back();
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getDSEmail($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $ttGv = $this->handler->getGiangVienByEmail($email);
            $lophp = $this->handler->getLopHPById($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangVienByEmail($email);
            } else {
                /** @var \App\Entity\User $authUser */
                $authUser = \Illuminate\Support\Facades\Auth::user();
                $user = $authUser->username;
                $ttGv = $this->handler->getGiangVienByUsername($user);
            }

            $lophp = $this->handler->getLopHPById($id, ['trangthai']);
            $namhh = $this->handler->getNamHocHienHanh();

            if ($lophp->namhoc != $namhh->id || $lophp->hocky != $namhh->hocky) {
                if ('admin' != $emailadmin) {
                    if (1 == $lophp->trangthai) {
                        exit('Liên hệ với Tổ Đào tạo để thực hiện thao tác trong quá khứ');
                    }
                }
            }

            if ($lophp->id_gv != $ttGv->id) {
                return;
            }
        }

        $dssvlhp = $this->handler->getDsSvXacNhanTrongLopHP($id);

        foreach ($dssvlhp as $a) {
            echo $a->email . '<br/>';
        }
    }

    public function getDSEmailPublic($id)
    {
        $dssvlhp = $this->handler->getDsSvXacNhanTrongLopHP($id);

        foreach ($dssvlhp as $a) {
            echo $a->email . '<br/>';
        }
    }

    public function getDSMaSV($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $ttGv = $this->handler->getGiangVienByEmail($email);
            $lophp = $this->handler->getLopHPById($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangVienByEmail($email);
            } else {
                /** @var \App\Entity\User $authUser */
                $authUser = \Illuminate\Support\Facades\Auth::user();
                $user = $authUser->username;
                $ttGv = $this->handler->getGiangVienByUsername($user);
            }

            $lophp = $this->handler->getLopHPById($id);
            $namhh = $this->handler->getNamHocHienHanh();

            if ($lophp->namhoc != $namhh->id || $lophp->hocky != $namhh->hocky) {
                if ('admin' != $emailadmin) {
                    if (1 == $lophp->trangthai) {
                        exit('Liên hệ với Tổ Đào tạo để thực hiện thao tác trong quá khứ');
                    }
                }
            }

            if ($lophp->id_gv != $ttGv->id) {
                return;
            }
        }

        $dssvlhp = $this->handler->getDsSvXacNhanTrongLopHP($id);

        foreach ($dssvlhp as $a) {
            echo $a->masv . '<br/>';
        }
    }

    public function getChuyenSVLHP($id = null)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $sv = [];
            $lophp = [];

            if (null != $id) {
                $sv = $this->handler->getSvLopHPForChuyen($id);

                $nhHienhanh = $this->handler->getNamHocHienHanh();

                $namhoc = $sv[0]->namhoc ? $sv[0]->namhoc : trim(($nhHienhanh['id'] ?? null));
                $hocky = $sv[0]->hocky ? $sv[0]->hocky : trim(($nhHienhanh['hocky'] ?? null));

                $lophp = $this->handler->getDsLopHPCungHocPhan($namhoc, $hocky, $sv[0]->hocphan_id);
            }

            return view('admincp.lophocphan.chuyen_svlophp', ['sv' => $sv, 'lophp' => $lophp]);
        }
    }

    public function postChuyenSVLHP(Request $request, $id)
    {
        $idLop = $request->id_lop;

        if (null != $idLop) {
            $temp = explode('_', $idLop);

            $idlop = $temp[0];
            $hocphanId = $temp[1];
            $this->handler->chuyenSvLopHP($idlop, $hocphanId, $id);

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $idlop);
        }

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $namhoc = trim(($nhHienhanh['id'] ?? null));
            $hocky = trim(($nhHienhanh['hocky'] ?? null));

            $listsv = $request->listsv;
            $lanhoc = $request->lanhoc;
            $hocphanId = $request->hocphan_id;

            $masv = explode(PHP_EOL, $listsv);

            foreach ($masv as $s) {
                if ('' == $s) {
                    continue;
                }
                $daco = $this->handler->checkSvDaTrongLopHP($id, $s);

                if (0 == count($daco)) {
                    $this->handler->themNhanhSvVaoLopHP($id, $hocphanId, $s, $namhoc, $hocky, $lanhoc);
                }
            }

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getAddLHP()
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        return view('admincp.lophocphan.ad_add_lophocphan_new');
    }

    public function postAddLHP(Request $request)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $tenlop = $request->tenlop;
            $idHocphan = $request->id_hocphan;
            $idGv = $request->id_gv;

            $lhpId = $request->lhp_id ? $request->lhp_id : null;
            $lhpId = 0 == $lhpId ? null : $lhpId;
            $tuan = $request->tuan ? $request->tuan : '';
            $phong = $request->phong;
            $thu = $request->thu;
            $tiet = $request->tiet;
            $nhHienhanh = $this->handler->getNamHocHienHanh();

            $id = $this->handler->themLopHP($tenlop, $idHocphan, $lhpId, $idGv, ($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null), $tuan, $phong, $thu, $tiet);

            return redirect()->to('/admincp/trong-so/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getEditLHP($id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $hpdoan = $this->handler->getLopHPDetailForEdit($id);

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        // hpdoan object might have different structure in Khoa handler. Let's make sure $hpdoan->namhoc is available or fallback
        $namhoc = $hpdoan->namhoc ?? ($nhHienhanh->id ?? null);
        $hocky = $hpdoan->hocky ?? ($nhHienhanh->hocky ?? null);

        $dropdowns = $this->handler->getEditLhpDropdownData($namhoc, $hocky);

        return view('admincp.lophocphan.ad_edit_lophocphan_new', [
            'id' => $id,
            'hpdoan' => $hpdoan,
            'dshp' => $dropdowns['dshp'],
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
            'loplythuyets' => $dropdowns['loplythuyets'],
        ]);
    }

    public function postEditLHP(Request $request, $id)
    {
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        if ('admin' == $emailadmin) {
            $tenlop = $request->tenlop;
            $idHocphan = $request->id_hocphan;
            $lhpId = $request->lhp_id ? $request->lhp_id : null;
            $lhpId = '(Thực hành)' == $lhpId ? null : $lhpId;

            $idGv = $request->id_gv;
            $idGv2 = $request->id_gv2;

            $tuan = str_replace('"', '', $request->tuan);
            $tuan = str_replace(' ', '', $tuan);
            $phong = $request->phong;
            $thu = $request->thu;
            $tiet = $request->tiet;

            $this->handler->capNhatLopHP($id, $tenlop, $idHocphan, $lhpId, $idGv, $idGv2, $tuan, $phong, $thu, $tiet);

            return redirect()->to('admincp/danh-sach-lopHP');
        } else {
            return redirect()->to('/admincp/');
        }
    }
}

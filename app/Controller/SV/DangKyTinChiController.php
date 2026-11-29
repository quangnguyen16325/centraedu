<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Handler\SV\DangKyTinChiHandler;
use App\DTO\SV\CourseRegistrationDTO;
use App\DTO\SV\BatchRegistrationDTO;
use App\Helpers\CacheHelper;

class DangKyTinChiController extends AbstractSVController
{
    protected $dangKyTinChiHandler;

    public function __construct(DangKyTinChiHandler $dangKyTinChiHandler)
    {
        parent::__construct();
        $this->dangKyTinChiHandler = $dangKyTinChiHandler;
    }

    public function dangkyTinChi(Request $req)
    {
        //PHAN LUONG
        $option = CacheHelper::get('config/option.json');

        if (count($option) > 3 && '1' == $option[4]->value1) {
            return $this->phanluong();
            exit();
        }

        $start = microtime(true);

        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $masv = null;
        $nganhId = null;
        $khoahocId = null;
        $ttSv = (array)['masv' => null, 'hodem' => null, 'ten' => null];
        $svs = CacheHelper::get('config/sinhvien.json');

        foreach ($svs as $sv) {
            if ($sv->email == $email) {
                $masv = $sv->masv;
                $nganhId = $sv->nganh_id;
                $khoahocId = $sv->khoahoc_id;
                $ttSv['masv'] = $masv;
                $ttSv['hodem'] = $sv->hodem;
                $ttSv['ten'] = $sv->ten;
                session()->put('masv', $sv->masv);
                break;
            }
        }

        //SV DA NGHI HOC
        $masvHc = CacheHelper::get('config/xulyhocvu.json');

        foreach ($masvHc as $m) {
            if (strtoupper($req->masv) == $m[0]) {
                $error = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $req->masv . ' đã bị xử lý học vụ.</span><br/>';
                exit($error);
            }
        }

        $nhomtuchon = null;
        $nhomgdtc = null;
        $nhomchung = null;
        $nhomTuchon = null;
        $nhomGdtc = null;

        //CACHE
        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        if (isset($nhHienhanh)) {
            $nhHienhanh->id = 6;
        }

        if (isset($nhHienhanh)) {
            $nhHienhanh->hocky = 1;
        }

        $cacheDots = json_decode(CacheHelper::getRaw('config/dot_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));
        $cacheHp = CacheHelper::get('config/hp.json');

        $cacheLhp = json_decode(CacheHelper::getRaw('config/lophocphan_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));

        $cacheGiangvien = CacheHelper::get('config/giangvien.json');
        $cacheDongiahocphi = CacheHelper::get('config/dongia_hocphi.json');

        $dot = (object)['khoahoc_id' => null, 'nganh_id' => null, 'ngayketthuc' => null, 'ngaybatdau' => null, 'chohoc_caithien' => null, 'batbuoc_combo' => null, 'dangkychung_combo' => null, 'thoigianbatdau' => null, 'thoigianketthuc' => null, 'thoigiantoantruongbatdau' => null, 'thoigiantoantruongketthuc' => null, 'thoigianhieuchinhbatdau' => null, 'thoigianhieuchinhketthuc' => null, 'array_combo' => null, 'array_monchung' => null, 'array_tuchon' => null, 'array_toantruong' => null];

        foreach ($cacheDots as $t) {
            if ($t->nganh_id == $nganhId && $t->khoahoc_id == $khoahocId) {
                $dot->khoahoc_id = $t->khoahoc_id;
                $dot->nganh_id = $t->nganh_id;
                $dot->ngayketthuc = $t->ngayketthuc;
                $dot->ngaybatdau = $t->ngaybatdau;
                $dot->chohoc_caithien = $t->chohoc_caithien;
                $dot->batbuoc_combo = $t->batbuoc_combo;
                $dot->dangkychung_combo = $t->dangkychung_combo;
                $dot->thoigianbatdau = $t->thoigianbatdau;
                $dot->thoigianketthuc = $t->thoigianketthuc;
                $dot->thoigiantoantruongbatdau = $t->thoigiantoantruongbatdau;
                $dot->thoigiantoantruongketthuc = $t->thoigiantoantruongketthuc;
                $dot->thoigianhieuchinhbatdau = $t->thoigianhieuchinhbatdau;
                $dot->thoigianhieuchinhketthuc = $t->thoigianhieuchinhketthuc;

                session()->put('time_kt', strtotime($dot->thoigianketthuc));
                session()->put('time_bd', strtotime($dot->thoigianbatdau));
                session()->put('time_toantruong_kt', strtotime($dot->thoigiantoantruongketthuc));
                session()->put('time_toantruong_bd', strtotime($dot->thoigiantoantruongbatdau));
                session()->put('time_hieuchinh_kt', strtotime($dot->thoigianhieuchinhketthuc));
                session()->put('time_hieuchinh_bd', strtotime($dot->thoigianhieuchinhbatdau));
                session()->save();

                $dot->array_combo = $t->array_combo;
                $dot->array_monchung = $t->array_monchung;
                $dot->array_tuchon = $t->array_tuchon;
                $dot->array_toantruong = $t->array_toantruong;
                break;
            }
        }

        //DA VAO
        if (count([$dot]) > 0) {
            $timeKt = strtotime($dot->thoigianketthuc);
            $timeBd = strtotime($dot->thoigianbatdau);
            $timeToantruongKt = strtotime($dot->thoigiantoantruongketthuc);
            $timeToantruongBd = strtotime($dot->thoigiantoantruongbatdau);
            $timeHieuchinhKt = strtotime($dot->thoigianhieuchinhketthuc);
            $timeHieuchinhBd = strtotime($dot->thoigianhieuchinhbatdau);

            session()->put('batbuoc_combo', $dot->batbuoc_combo);
            session()->put('chohoc_caithien', $dot->chohoc_caithien);
            session()->put('dangkychung_combo', $dot->dangkychung_combo);
            session()->put('array_combo', $dot->array_combo);
            session()->put('array_monchung', $dot->array_monchung);
            session()->put('array_tuchon', $dot->array_tuchon);
            session()->put('array_toantruong', $dot->array_toantruong);

            if (
                (time() >= $timeBd && time() <= $timeKt)
                || (time() >= $timeToantruongBd && time() <= $timeToantruongKt)
                || (time() >= $timeHieuchinhBd && time() <= $timeHieuchinhKt)
                || '' != session()->get('emailadmin')
            ) {
                $nhom = null;

                if ('' != $dot->array_combo) {
                    $nhom = explode(',', $dot->array_combo);
                }
                $nhomChung = $dot->array_monchung;
                $nhomTuchon = $dot->array_tuchon;
                $nhomToantruong = $dot->array_toantruong;

                //GET CAC HOC PHAN CHUNG HOC RIENG LE
                if ('' != $nhomChung) {
                    $nhomChungArray = explode(',', $nhomChung);
                    $nhomchung = [];

                    foreach ($nhomChungArray as $n) {
                        foreach ($cacheHp as $h) {
                            if ($h->id == $n) {
                                $nhomtemp = (object)['id' => null, 'mahocphan' => null, 'tenhocphan' => null, 'soTC' => null];
                                $nhomtemp->id = $h->id;
                                $nhomtemp->mahocphan = $h->mahocphan;
                                $nhomtemp->tenhocphan = $h->tenhocphan;
                                $nhomtemp->soTC = $h->soTC;
                                $nhomchung[] = $nhomtemp;
                                break;
                            }
                        }
                    }
                }

                $nhomtuchon = [];

                //GET CAC HOC PHAN TU CHON
                if ('' != $nhomTuchon) {
                    $nhomTuchonArray = explode(',', $nhomTuchon);

                    foreach ($nhomTuchonArray as $n) {
                        foreach ($cacheHp as $h) {
                            if ($h->id == $n) {
                                $nhomtemp = (object)['id' => null, 'mahocphan' => null, 'tenhocphan' => null, 'soTC' => null];
                                $nhomtemp->id = $h->id;
                                $nhomtemp->mahocphan = $h->mahocphan;
                                $nhomtemp->tenhocphan = $h->tenhocphan;
                                $nhomtemp->soTC = $h->soTC;
                                $nhomtuchon[] = $nhomtemp;
                                break;
                            }
                        }
                    }
                }

                //GET CAC HOC PHAN TOAN TRUONG TU CHON
                $nhomtoantruong = [];

                if ('' != $nhomToantruong) {
                    $nhomToantruongA = explode(',', $nhomToantruong);

                    foreach ($nhomToantruongA as $n) {
                        foreach ($cacheHp as $h) {
                            if ($h->id == $n) {
                                $nhomtemp = (object)['id' => null, 'mahocphan' => null, 'tenhocphan' => null, 'soTC' => null];
                                $nhomtemp->id = $h->id;
                                $nhomtemp->mahocphan = $h->mahocphan;
                                $nhomtemp->tenhocphan = $h->tenhocphan;
                                $nhomtemp->soTC = $h->soTC;
                                $nhomtoantruong[] = $nhomtemp;
                                break;
                            }
                        }
                    }

                    $nhomtoantruong = $this->dangKyTinChiHandler->getCoursesByIds($nhomToantruong);
                }

                //GET LOP HOC PHAN DA DANG KY
                $dadangky = $this->dangKyTinChiHandler->getRegistrationHistory($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

                foreach ($dadangky as $ddk) {
                    //DUYET QUA LOP HOC PHAN
                    foreach ($cacheLhp as $_lhp) {
                        if ($_lhp->id == $ddk->idlop) {
                            $ddk->id_gv = $_lhp->id_gv;
                            $ddk->tiet = $_lhp->tiet;
                            $ddk->tuan = $_lhp->tuan;
                            $ddk->thu = $_lhp->thu;
                            $ddk->tenlop = $_lhp->tenlop;
                            $ddk->lhp_id = $_lhp->lhp_id;
                            $ddk->aid = $_lhp->id;

                            if (null == $ddk->bid) {
                                $ddk->bid = $_lhp->id_hocphan;
                            }
                            break;
                        }
                    }

                    //DUYET QUA HOC PHAN
                    foreach ($cacheHp as $_hp) {
                        if ($_hp->id == $ddk->bid) {
                            $ddk->soTC = $_hp->soTC;
                            $ddk->mahocphan = $_hp->mahocphan;
                            break;
                        }
                    }

                    if (isset($ddk->id_gv)) {
                        //DUYET QUA GIANG VIEN
                        foreach ($cacheGiangvien as $_gv) {
                            if ($_gv->id == $ddk->id_gv) {
                                $ddk->hodem = $_gv->hodem;
                                $ddk->ten = $_gv->ten;
                                $ddk->chucdanh = $_gv->chucdanh;
                                break;
                            }
                        }
                    }
                }

                $tongtc = 0;
                $iii = 0;

                foreach ($dadangky as $dk) {
                    /*
                    if ($dk->lhp_id == "17" || $dk->lhp_id == "32" || $dk->lhp_id == "48" || $dk->lhp_id =="66" || $dk->lhp_id == "87" || $dk->lhp_id == "98" || $dk->lhp_id == "116" || $dk->lhp_id == "5"  || $dk->lhp_id == "29" ||
                        $dk->lhp_id == "40" || $dk->lhp_id == "57" || $dk->lhp_id == "72" || $dk->lhp_id == "84" || $dk->lhp_id == "102" || $dk->lhp_id == "53" || $dk->lhp_id== "118" || $dk->lhp_id== "170" || $dk->lhp_id== "171") {
                        unset($dadangky[$iii]);
                        $iii++;
                        continue;
                    }
                    */
                    $iii++;

                    if (isset($dk->lhp_id)) {
                        if ('' != $dk->lhp_id) {
                            continue;
                        }
                    } else {
                        if (isset($dk->soTC)) {
                            $tongtc += $dk->soTC;
                        }
                    }
                }

                //KIEM TRA TRUNG TKB THI THONG BAO
                foreach ($dadangky as $dk) {
                }

                $tien = null;

                foreach ($cacheDongiahocphi as $dongia) {
                    if ($dongia->namhoc == ($nhHienhanh->id ?? null) && $dongia->hocky == ($nhHienhanh->hocky ?? null) && $dongia->nganh_id == $nganhId) {
                        $tien = ' (' . number_format($dongia->dongia_hocmoi * $tongtc) . 'đ)';
                        break;
                    }
                }

                return view('sv.dangkytinchi.dangky', compact('ttSv', 'masv', 'dot', 'nhHienhanh', 'nhom', 'nhomchung', 'nhomtuchon', 'nhomtoantruong', 'dadangky', 'tongtc', 'tien'));
            } elseif (time() < $timeBd) {
                //CHUA DEN THOI GIAN THEO NHOM
                Session::flash('flash_message', 'Chưa đến thời gian đăng ký khối lượng học tập <b>THEO NHÓM</b>. <br/>Hệ thống đăng ký khối lượng tương ứng với ngành học, khóa học của bạn sẽ mở vào ngày <b>' . $dot->thoigianbatdau . '</b>');

                return redirect()->route('sv.getTKB');
            } elseif (time() < $timeToantruongBd) {
                //CHUA DEN THOI GIAN TOAN TRUONG
                Session::flash('flash_message', 'Đã hết thời gian đăng ký theo nhóm.<br/>Chưa đến thời gian đăng ký <b>TOÀN TRƯỜNG</b>. <br/>Hệ thống đăng ký khối lượng tương ứng với ngành học, khóa học của bạn sẽ mở vào ngày <b>' . $dot->thoigiantoantruongbatdau . '</b>');

                return redirect()->route('sv.getTKB');
            } elseif (time() < $timeHieuchinhBd) {
                //CHUA DEN THOI GIAN HIEU CHINH DANG KY
                Session::flash('flash_message', 'Đã hết thời gian đăng ký Toàn trường.<br/>Chưa đến thời gian <b>HIỆU CHỈNH ĐĂNG KÝ</b>. <br/>Hệ thống điều chỉnh đăng ký  tương ứng với ngành học, khóa học của bạn sẽ mở vào ngày <b>' . $dot->thoigianhieuchinhbatdau . '</b>');

                return redirect()->route('sv.getTKB');
            } else {
                $content = 'Đã hết thời hạn đăng ký khối lượng học tập</b>.';
                Session::flash('flash_message', $content);

                return redirect()->route('sv.getTKB');
            }
        } else {
            return redirect()->route('sv.getTKB');
        }
    }

    public function xemChiTietLHP(Request $req)
    {
        $start = microtime(true);

        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (!is_numeric($req->id)) {
            exit();
        }
        $email = session()->get('email');

        //MASV
        //$ttSv = Sinhvien::select('id','hodem','ten', 'masv')->where('email',$email)->first();
        //$masv = $ttSv->masv;
        $masv = session()->get('masv');

        //CACHE
        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');
        $cacheGiangvien = CacheHelper::get('config/giangvien.json');

        //LAY TKB DANG CO
        $lophocphan = json_decode(CacheHelper::getRaw('config/lophocphan_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));
        $tkb = $this->dangKyTinChiHandler->getRegistrationHistory($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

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

        //LAY CAC LOP HP DANG CO (DIEU KIEN LA MON DO KHONG PHAI LA MON THEO NHOM chianhom = 0)

        $select = $this->dangKyTinChiHandler->getLhpByCourseAndSemester((int)$req->id, (int)($nhHienhanh->id ?? null), (int)($nhHienhanh->hocky ?? null), $bonus);

        foreach ($select as $ddk) {
            //DUYET QUA GIANG VIEN
            foreach ($cacheGiangvien as $_gv) {
                if ($_gv->id == $ddk->id_gv) {
                    $ddk->hodem = $_gv->hodem ? $_gv->hodem : '';
                    $ddk->ten = $_gv->ten ? $_gv->ten : '';
                    $ddk->chucdanh = $_gv->chucdanh ? $_gv->chucdanh : '';
                    continue;
                }
            }
        }
        //  ORDER BY a.tenlop ASC, a.lhp_id ASC
        //$time_elapsed_secs = microtime(true) - $start;
        //echo($time_elapsed_secs);

        return view('sv.dangkytinchi.xemChiTiet', compact('select', 'nhHienhanh', 'tkb', 'caithien'));
    }

    public function dangKyTungLopHP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $masv = session()->get('masv');

        $dto = CourseRegistrationDTO::fromRequest($request);
        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        //CHECK XEM CO PHAI KHONG
        $lophocphan = json_decode(CacheHelper::getRaw('config/lophocphan_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));

        $bypass = false;

        foreach ($lophocphan as $lhp) {
            if ($lhp->id_hocphan == $dto->hocphan_id) {
                $bypass = true;
                break;
            }
        }

        if (!$bypass) {
            exit('!');
        }

        $soluong = $this->dangKyTinChiHandler->getLhpSoluong((int)$dto->idlop);

        $dto->max = $soluong ?? $dto->max; // override max if we found it in DB

        return $this->dk($dto, $nhHienhanh);
    }

    public function dangKyNhomThemLopHP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $masv = session()->get('masv');
        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        //THAM SO LAY VE
        $chuoi = $request->chuoi;
        //die($chuoi);
        $temp = explode('|', $chuoi);

        foreach ($temp as $t) {
            if ('' == $t) {
                continue;
            }
            $t2 = explode('_', $t);
            $dto = new CourseRegistrationDTO($t2[0], $t2[1], $t2[2], $masv, null);
            $this->dk($dto, $nhHienhanh);
        }

        return redirect()->back();
    }

    public function dangKyNhomLopHP(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $masv = session()->get('masv');
        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        //XOA HET CAC LOP HIEN CO
        $this->dangKyTinChiHandler->deleteAllRegistrationsExceptPE($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $dto = BatchRegistrationDTO::fromRequest($request);

        foreach ($dto->items as $item) {
            $courseDto = new CourseRegistrationDTO($item->hocphan_id, $item->idlop, $item->max, $dto->masv, null);
            $this->dk($courseDto, $nhHienhanh);
        }

        return redirect()->back();
    }

    public function dk(CourseRegistrationDTO $dto, $nhHienhanh)
    {
        if (null == $dto->masv) {
            return redirect()->to('/sv/');
            exit();
        }
        $timeBd = session()->get('time_bd');
        $timeKt = session()->get('time_kt');
        $timeToantruongBd = session()->get('time_toantruong_bd');
        $timeToantruongKt = session()->get('time_toantruong_kt');
        $timeHieuchinhBd = session()->get('time_hieuchinh_bd');
        $timeHieuchinhKt = session()->get('time_hieuchinh_kt');

        //KIEM TRA XEM THU MON NAY CO DUNG THOI DIEM DANG KY HAY KHONG
        if (
            (time() >= $timeBd && time() <= $timeKt)
            || (time() >= $timeToantruongBd && time() <= $timeToantruongKt)
            || (time() >= $timeHieuchinhBd && time() <= $timeHieuchinhKt)
            || '' != session()->get('emailadmin')
        ) {
            //KIEM TRA XEM THU MON NAY CO TRONG TOAN TRUONG KHONG
            if (time() >= $timeToantruongBd && time() <= $timeToantruongKt) {
                $arrayToantruong = session()->get('array_toantruong');

                if ('' != $arrayToantruong) {
                    $hp = explode(',', $arrayToantruong);

                    if (null != $hp) {
                        if (!in_array($dto->hocphan_id, $hp)) {
                            exit('Vui lòng đăng nhập lại!!');
                        }
                    }
                }
            }

            //KIEM TRA XEM THU MON NAY CO DUNG DOT HAY KHONG
        } else {
            //die("!");
        }

        //SO LUONG DA HET HAY CHUA
        $lophocphan = json_decode(CacheHelper::getRaw('config/lophocphan_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));

        $allowRetake = ('1' == session()->get('chohoc_caithien'));

        $result = $this->dangKyTinChiHandler->confirmRegistration($dto, $nhHienhanh, $lophocphan, $allowRetake);

        if ('error' == $result['status']) {
            Session::flash('flash_message', "<span style='color: red'><b>Lỗi: </b>" . $result['message'] . '</span><br/>');

            return redirect()->route('sv.dangkyTinChi');
            exit();
        }

        if ('1' == $dto->caithien) {
            return redirect()->route('sv.dangkyKhaoSatHocGhep');
            exit();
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

        //MASV
        $masv = session()->get('masv');

        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        $this->dangKyTinChiHandler->deleteRegistrationByHocphanId($request->id, $masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        //$error = "<span style='color: yellow'><b></b>Bạn đã thao tác xóa lớp học phần thành công</span><br/>";

        //Session::flash('flash_message', $error);

        if ('1' == $request->caithien) {
            return redirect()->route('sv.dangkyKhaoSatHocGhep');
            exit();
        }

        return redirect()->route('sv.dangkyTinChi');
        exit();
    }

    public function chonnhom(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (!is_numeric($req->id)) {
            exit();
        }
        $email = session()->get('email');

        $masv = session()->get('masv');

        $timeHieuchinhBd = session()->get('time_hieuchinh_bd');
        $timeHieuchinhKt = session()->get('time_hieuchinh_kt');

        //KIEM TRA CO PHAI DOT DIEU CHINH HAY KHONG
        if ((time() >= $timeHieuchinhBd && time() <= $timeHieuchinhKt) || '' != session()->get('emailadmin')) {
            session()->put('batbuoc_combo', '0');
        }

        $nhHienhanh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        $lophocphan = json_decode(CacheHelper::getRaw('config/lophocphan_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));

        $tkb = $this->dangKyTinChiHandler->getRegistrationByMasvAndHocphanId(null, $masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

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

        $cacheLhp = json_decode(CacheHelper::getRaw('config/lophocphan_chianhom_' . ($nhHienhanh->id ?? null) . '_' . ($nhHienhanh->hocky ?? null) . '.json'));
        $cacheGiangvien = CacheHelper::get('config/giangvien.json');

        $select = [];

        foreach ($cacheLhp as $lhp) {
            if ($lhp->chianhom == $req->id) {
                $select2 = (object)['lhp_id' => null, 'id' => null, 'soluong' => null, 'id_hocphan' => null, 'tiet' => null, 'thu' => null, 'tuan' => null, 'tenlop' => null, 'soTC' => null, 'hodem' => null, 'ten' => null, 'chucdanh' => null, 'id_gv' => null, 'nam' => null];
                $select2->chianhom = $lhp->chianhom;
                $select2->id = $lhp->id;
                $select2->lhp_id = $lhp->lhp_id;
                $select2->id = $lhp->id;
                $select2->soluong = $lhp->soluong;
                $select2->id_hocphan = $lhp->id_hocphan;
                $select2->tiet = $lhp->tiet;
                $select2->thu = $lhp->thu;
                $select2->tuan = $lhp->tuan;
                $select2->tenlop = $lhp->tenlop;
                $select2->id_gv = $lhp->id_gv;
                $select[] = $select2;
                continue;
            }
        }

        foreach ($select as $ddk) {
            //DUYET QUA GIANG VIEN
            foreach ($cacheGiangvien as $_gv) {
                if ($_gv->id == $ddk->id_gv) {
                    $ddk->hodem = $_gv->hodem;
                    $ddk->ten = $_gv->ten;
                    $ddk->chucdanh = $_gv->chucdanh;
                    continue;
                }
            }
        }

        return view('sv.dangkytinchi.chonnhom', compact('select', 'nhHienhanh', 'tkb'));
    }

    public function dangkyTinChiThem()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;

        $namhoc = $this->dangKyTinChiHandler->getAvailableNamHoc();
        $nhHienhanh = $this->dangKyTinChiHandler->getCurrentRegistrationDot();

        ///LAY HET DANH SACH LOP HOC PHAN MO TRONG KY NAY
        ////KHOA 17 array
        ////KHOA 18 array
        ////KHOA 19 array
        ////KHOA 20 array

        /////DANH SACH LOP HOC PHAN CO THOI KHOA BIEU PHU HOP
        /////@@ CHUA HOC QUA 3 TUAN

        $dsLophp = $this->dangKyTinChiHandler->getAllOpenCourses([33, 18, 8, 63, 50]);

        $dsLophpLeft = $this->dangKyTinChiHandler->getStudentCoursesWithGrades($ttSv->masv);

        $khaoSatChitiet = $this->dangKyTinChiHandler->getStudentSurveyDetails($ttSv->masv);

        $nganh = $this->dangKyTinChiHandler->getStudentMajor($ttSv->masv);

        $i = 0;

        foreach ($dsLophp as $d) {
            foreach ($dsLophpLeft as $diem) {
                if ($diem->mahocphan == $d->mahocphan) {
                    if ('' != $diem->diemchu) {
                        $dsLophp[$i]->trangthai = $diem->diemchu;
                    } else {
                        $dsLophp[$i]->trangthai = '';
                    }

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

        //DOT DANG KY
        //DOT DANG KY
        $dot = $this->dangKyTinChiHandler->getRegistrationRound(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), 1);

        return view('sv.dangkytinchi.dangkythem', compact('ttSv', 'dsLophp', 'dot', 'nhHienhanh', 'namhoc', 'nganh'));
    }

    public function dangkyKhaoSatMoLop()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;

        $namhoc = $this->dangKyTinChiHandler->getAvailableNamHoc();
        $nhHienhanh = $this->dangKyTinChiHandler->getCurrentRegistrationDot();

        $dsLophp = $this->dangKyTinChiHandler->getAllOpenCourses([]);

        $dsLophpLeft = $this->dangKyTinChiHandler->getPendingSurveyCourses($ttSv->masv);

        $khaoSatChitiet = $this->dangKyTinChiHandler->getStudentDetailedSurvey($ttSv->masv);
        $nganh = $this->dangKyTinChiHandler->getStudentMajor($ttSv->masv);

        $i = 0;

        foreach ($dsLophp as $d) {
            foreach ($dsLophpLeft as $diem) {
                if ($diem->mahocphan == $d->mahocphan) {
                    if ('' != $diem->diemchu) {
                        $dsLophp[$i]->trangthai = $diem->diemchu;
                    } else {
                        $dsLophp[$i]->trangthai = '';
                    }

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

        $khaosat = $this->dangKyTinChiHandler->getSurveyRounds();

        return view('sv.khaosat.khaosat_molop', compact('ttSv', 'dsLophp', 'khaosat', 'nhHienhanh', 'namhoc', 'nganh'));
    }

    public function addKhaoSat(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;

        $hpId = $request->id;

        $dotId = $request->dot_id;

        //KIEM TRA DA CO CHUA
        $cochua = $this->dangKyTinChiHandler->checkSurveyExists($masv, $hpId);

        if (0 == count($cochua)) {
            //echo date("Y-m-d h:m:s");

            //THEM KHAO SAT
            $this->dangKyTinChiHandler->addSurveyDetail($dotId, $hpId, $masv);
        }

        return redirect()->back();
    }

    public function removeKhaoSat(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;
        $dotId = $request->dot_id;
        $hpId = $request->id;
        //THEM KHAO SAT
        $this->dangKyTinChiHandler->removeSurveyDetail($hpId, $masv, $dotId);

        return redirect()->back();
    }

    public function getListKhaoSat($id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;

        $namhoc = $this->dangKyTinChiHandler->getAvailableNamHoc();
        $nhHienhanh = $this->dangKyTinChiHandler->getCurrentRegistrationDot();

        $item = $this->dangKyTinChiHandler->getSurveyDetailList($id);

        return view('sv.doan.doan_chitiet', compact('ttSv', 'item', 'nhHienhanh', 'namhoc'));
    }

    public function dangkyKhaoSatHocGhep()
    {
        //if (!session()->get('emailadmin')) die();
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;

        session()->put('masv', $masv);

        $namhoc = $this->dangKyTinChiHandler->getAvailableNamHoc();
        $nhHienhanh = $this->dangKyTinChiHandler->getCurrentRegistrationDot();

        if (isset($nhHienhanh)) {
            $nhHienhanh->id = 6;
        }

        if (isset($nhHienhanh)) {
            $nhHienhanh->hocky = 1;
        }

        $dsLophp = $this->dangKyTinChiHandler->getAllOpenCourses([]);

        $dsLophpLeft = $this->dangKyTinChiHandler->getStudentCoursesWithGrades($ttSv->masv);

        $khaoSatChitiet = $this->dangKyTinChiHandler->getRefittedSurveyDetails($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $nganh = $this->dangKyTinChiHandler->getStudentMajor($ttSv->masv);

        $i = 0;

        foreach ($dsLophp as $d) {
            foreach ($dsLophpLeft as $diem) {
                if ($diem->mahocphan == $d->mahocphan) {
                    if ('' != $diem->diemchu) {
                        $dsLophp[$i]->trangthai = $diem->diemchu;
                    } else {
                        $dsLophp[$i]->trangthai = '';
                    }

                    $dsLophp[$i]->hocky = $diem->hocky;
                    $dsLophp[$i]->namhoc = $diem->namhoc;
                }
            }

            $i++;
        }

        $dot = $this->dangKyTinChiHandler->getRegistrationRound(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), 1, 1);

        return view('sv.dangkytinchi.dangky_hocghep', compact('ttSv', 'dsLophp', 'nhHienhanh', 'namhoc', 'nganh', 'dot'));
    }

    public function phanluong()
    {
        //if (!session()->get('emailadmin')) die();
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        //MASV
        $ttSv = $this->dangKyTinChiHandler->getStudentByEmail($email);

        return view('sv.dangkytinchi.phanluong', compact('ttSv'));
    }
}

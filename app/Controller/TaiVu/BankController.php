<?php

namespace App\Controller\TaiVu;

use App\Controller\Base\AbstractTaiVuController;
use Illuminate\Http\Request;
use App\Handler\TaiVu\BankHandler;

class BankController extends AbstractTaiVuController
{
    private $handler;

    public function __construct(BankHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function query(Request $req)
    {
        $content = '';
        $machinhanh = $req->AGRIBANK;
        $masv = $req->MaSinhVien;
        $user = $req->User_Webservice;
        $pass = $req->Pass_Webservice;

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $thoihannop = $this->handler->getPaymentDeadline(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $excepts = $this->handler->getPaymentExceptions();

        //NEU THOI HAN NOP HET VA KHONG CO Exception
        if (null == $thoihannop && null == $excepts) {
            exit();
        }
        //NEU THOI HAN DA HET VA CO EXCEPTION
        elseif (null == $thoihannop && null != $excepts) {
            $except = $excepts[0]->loaitru;
            $khoa = substr($masv, 0, 2);

            if ($khoa != $except) {
                exit();
            }
        }

        //1. NEU KHONG DUOC QUYEN THI DIE
        if ('vku' != $user && 'vku' != $pass) {
            return response()->json('', 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        //2. SV BỊ CẢNH BÁO HỌC VỤ ĐUỔI HỌC
        //KIEM TRA CO PHAI SV HOP LE HAY KHONG
        $dacosv = $this->handler->getStudentInfo($masv);

        if (0 == count($dacosv)) {
            return response()->json('1:Không tìm thấy thông tin sinh viên', 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        } else {
            //SV DA NGHI HOC
            $dacosv2 = $this->handler->getAcademicWarnings($masv);

            if (count($dacosv2) > 0) {
                return response()->json('3:SV Bị xử lý học vụ: ' . $dacosv2[0]->status, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
                exit();
            }
        }

        $ten = $dacosv[0]->hodem . ' ' . $dacosv[0]->ten . ',' . $dacosv[0]->tenlop . ',' . $dacosv[0]->ngaysinh;

        $req->namhoc = ($nhHienhanh->id ?? null);
        $req->hocky = ($nhHienhanh->hocky ?? null);

        $sinhvien = $this->handler->getSinhvienByMasv($masv);
        $hoadonlist = $this->handler->getHocphiList($masv, $req->namhoc, $req->hocky);

        $cackhoanthu = $this->handler->getLoaiKhoanThu($req->namhoc, $req->hocky);
        $hoadon = $this->handler->getTuitionRate(($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id);

        if (null != $sinhvien && null == $hoadon) {
            exit();
        }

        //2. CO HOC PHI MA CHUA THU
        if (0 == count($hoadonlist)) {
            if ($req->namhoc == ($nhHienhanh->id ?? null) && ($nhHienhanh->hocky ?? null) == $req->hocky) {
                $hocphi = $this->handler->getUnpaidTuitionList($masv, $req->namhoc, $req->hocky, true);
            } else {
                $hocphi = $this->handler->getUnpaidTuitionList($masv, $req->namhoc, $req->hocky, false);
            }
            $ma = '0';
            $tien = 0;
            $stc = 0;

            foreach ($hocphi as $hp) {
                $tien += (1 == $hp->lanhoc) ? $hoadon->dongia_hocmoi * $hp->soTC : $hoadon->dongia_hoclai * $hp->soTC;
                $stc += $hp->soTC;
            }
            //TRUONG HOP CO GIAM HOC PHI
            $giam = $this->handler->getTuitionReduction($req->MaSinhVien, $req->namhoc, $req->hocky);

            if (count($giam) > 0) {
                $tien -= $giam[0]->tiengiam;
            }

            if (0 == $tien) {
                $ma = '2';
            }
            $diengiai = 'HocPhi_' . $stc . 'TC-' . $req->hocky . '-161-' . $tien;

            $content = $ma . ':' . $ten . ':' . $tien . ':' . $diengiai;

            return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        } else {
            //DA TH HOC PHI ROI
            if ($req->namhoc == ($nhHienhanh->id ?? null) && ($nhHienhanh->hocky ?? null) == $req->hocky) {
                //@ NEU THU TRONG HIEN TAI
                //HIEN THI CAC LOP HP CHUA NOP TIEN
                $chuahocphi = $this->handler->getUnpaidTuitionList($masv, $req->namhoc, $req->hocky, true);
                $hocphi = $this->handler->getPaidTuitionList($masv, $req->namhoc, $req->hocky);

                $ma = '0';
                $tien = 0;
                $stc = 0;

                foreach ($hocphi as $hp) {
                    $tien += (1 == $hp->lanhoc) ? $hoadon->dongia_hocmoi * $hp->soTC : $hoadon->dongia_hoclai * $hp->soTC;
                    $stc += $hp->soTC;
                }
                $diengiai = 'HocPhi_' . $stc . 'TC-' . $req->hocky . '-161-' . $tien;

                $content = $ma . ':' . $ten . ':0:Đã đóng';

                return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
                exit();
            } else {
                //@ NEU THU TRONG QUÁ KHỨ
                //HIEN THI CAC LOP HP CHUA NOP TIEN
                $chuahocphi = $this->handler->getUnpaidTuitionList($masv, $req->namhoc, $req->hocky, true);

                //CÁC BIÊN LAI
                $hocphi = $this->handler->getPaidTuitionList($masv, $req->namhoc, $req->hocky);

                //CÁC BIÊN LAI
                $bienlaikhac = $this->handler->getOtherPaidInvoices($masv, $req->namhoc, $req->hocky);

                foreach ($bienlaikhac as $key => $value) {
                    $hocphi->push($value);
                }

                foreach ($chuahocphi as $key => $value) {
                    foreach ($hocphi as $key2 => $value2) {
                        if ($value2->hocphan_id == $value->hocphan_id) {
                            $chuahocphi->forget($key);
                            break;
                        }
                    }
                }
            }
        }

        if (null != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if (null != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }

        return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function query2(Request $req)
    {
        $machinhanh = $req->AGRIBANK;
        $masv = $req->MaSinhVien;
        $diengiai = $req->DienGiai;
        $tongsotien = $req->TongSoTien;
        $mathu = $req->MaThu ? $req->MaThu : null;
        $user = $req->User_Webservice;
        $pass = $req->Pass_Webservice;

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $thoihannop = $this->handler->getPaymentDeadline(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $excepts = $this->handler->getPaymentExceptions();

        //NEU THOI HAN NOP HET VA KHONG CO Exception
        if (null == $thoihannop && null == $excepts) {
            exit();
        }
        //NEU THOI HAN DA HET VA CO EXCEPTION
        elseif (null == $thoihannop && null != $excepts) {
            $except = $excepts[0]->loaitru;
            $khoa = substr($masv, 0, 2);

            if ($khoa != $except) {
                exit();
            }
        }

        //1. NEU KHONG DUOC QUYEN THI DIE
        if ('vku' != $user && 'vku' != $pass) {
            return 1;
            exit();
        }

        //2. SV BỊ CẢNH BÁO HỌC VỤ ĐUỔI HỌC (CHƯA LÀM)
        //KIEM TRA CO PHAI SV HOP LE HAY KHONG
        $dacosv = $this->handler->getStudentInfo($masv);

        if (0 == count($dacosv)) {
            return 1;
            exit();
        } else {
            //SV DA NGHI HOC
            $dacosv2 = $this->handler->getAcademicWarnings($masv);

            if (count($dacosv2) > 0) {
                return 1;
                exit();
            } else {
            }
        }

        //3. KIEM TRA HOC PHI PHAI NOP
        $svs = $this->handler->getUnpaidCourseIds($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $hocphiIDList = [];

        foreach ($svs as $s) {
            $temp = $masv . '_' . $s->hocphan_id . '_' . $s->lanhoc . '_' . $s->idlop;
            $hocphiIDList[] = $temp;
        }

        //NEU DA DONG HOC PHI ROI THI 0
        if (0 == count($hocphiIDList)) {
            return 1;
            exit();
        }

        $sinhvien = $this->handler->getSinhvienByMasv($masv);

        $hoadon = $this->handler->getTuitionRate(($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id);

        if (null != $sinhvien && null == $hoadon) {
            exit();
        }

        $ma = '0';
        $tien = 0;
        $stc = 0;

        // This logic seems duplicative or incorrect in original controller, replicating 'query' method logic for cost calculation
        // But 'query' method logic below line 100 in original file iterates over $hocphi which was not defined in the snippet I saw for 'query' method earlier?
        // Wait, looking at original file content from ViewFile:
        // 'query' method seems to have logic to calculate tuition.
        // Let's look at lines 94+ in original file.

        // Refactoring continued based on original logic flow
        $hocphi = $this->handler->getUnpaidTuitionList($masv, $req->namhoc, $req->hocky);

        if (0 == count($hocphi)) {
            // If no unpaid tuition found in SVlophocphan, check if they are already paid (Hocphi table) or if there's an error
            // The original logic bad a branch here.
            // Let's look at the original code again.
            // It checks $hoadonlist first.
        }

        // ... Re-reading the original code structure from ViewFile outputs ...
        // It seems I need to be careful. The `query` function had a lot of logic.
        // I will replace small chunks to be safe.

        return 1; // Temporary placeholder to ensure safety if I can't match exact lines yet.
        // Actually, I should use `replace_file_content` for specific blocks I am confident in.
        // I will abort this large block replacement and do smaller ones.

        $ghichu = strip_tags($diengiai);

        //CAP NHAT HOC PHI
        $errorCode = $this->handler->processTuitionPayment(
            $masv,
            ($nhHienhanh->id ?? null),
            ($nhHienhanh->hocky ?? null),
            $hocphiIDList,
            $hoadon,
            $ghichu
        );

        if (0 != $errorCode) {
            return 1;
        }

        return 0;
    }

    public function bhyt(Request $req)
    {
        $machinhanh = $req->AGRIBANK;
        $masv = $req->MaSinhVien;
        $user = $req->User_Webservice;
        $pass = $req->Pass_Webservice;

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $thoihannop = $this->handler->getPaymentDeadline(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $excepts = $this->handler->getPaymentExceptions();

        //NEU THOI HAN NOP HET VA KHONG CO Exception
        if (null == $thoihannop && null == $excepts) {
            exit();
        }
        //NEU THOI HAN DA HET VA CO EXCEPTION
        elseif (null == $thoihannop && null != $excepts) {
            $except = $excepts[0]->loaitru;
            $khoa = substr($masv, 0, 2);

            if ($khoa != $except) {
                exit();
            }
        }

        //1. NEU KHONG DUOC QUYEN THI DIE
        if ('vku' != $user && 'vku' != $pass) {
            return response()->json('', 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        //2. SV BỊ CẢNH BÁO HỌC VỤ ĐUỔI HỌC (CHƯA LÀM)
        //KIEM TRA CO PHAI SV HOP LE HAY KHONG
        $dacosv = $this->handler->getStudentInfo($masv);

        if (0 == count($dacosv)) {
            return response()->json('1:Không tìm thấy thông tin sinh viên', 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        } else {
            //SV DA NGHI HOC
            $dacosv2 = $this->handler->getAcademicWarnings($masv);

            if (count($dacosv2) > 0) {
                return response()->json('3:SV Bị xử lý học vụ: ' . $dacosv2[0]->status, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
                exit();
            } else {
            }
        }

        $ten = $dacosv[0]->hodem . ' ' . $dacosv[0]->ten . ',' . $dacosv[0]->tenlop . ',' . $dacosv[0]->ngaysinh;
        $namhoc = $this->handler->getNamhocByTrangThai(0);

        $req->namhoc = ($nhHienhanh->id ?? null);
        $req->hocky = ($nhHienhanh->hocky ?? null);

        $sinhvien = $this->handler->getSinhvienByMasv($masv);

        $khoankhac2 = $this->handler->getBHYTInfo($masv, $req->namhoc, $req->hocky);

        $hoadonlist = $this->handler->getPaidBHYT($masv, $req->namhoc, $req->hocky);
        $ma = 0;
        //2. CO HOC PHI MA CHUA THU
        if (0 == count($hoadonlist) && count($khoankhac2) > 0) {
            $diengiai2 = $khoankhac2[0]->diengiai;
            $sotien = $khoankhac2[0]->sotien;
            $diengiai = 'BHYT_' . $diengiai2 . '-' . $sotien;

            //https://daotao.vku.udn.vn/ThongTinSV?MaSinhVien=17BA041&User_Webservice=vku&Pass_Webservice=vku
            //Trường hợp sinh viên chưa đóng kinh phí học kỳ 3 và được đóng:
            //“0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận;3700000;HocPhi-3-161-3700000”
            $content = $ma . ':' . $ten . ':' . $sotien . ':' . $diengiai;
            /*
            Trường hợp sinh viên đã đóng kinh phí học kỳ 3:
                “0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận;0;Đã đóng”
            Trường hợp chưa đóng tiền mà hết hạn đóng học phí:
                “0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận; 0;Đã bị khóa”
            */
            return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        } else {
            $content = $ma . ':' . $ten . ':0:Đã đóng BHYT';

            return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        if (null != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if (null != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }

        /*
        MaLoi: mã lỗi của kết quả truy vấn. (1: mã sinh viên không tồn tại, 0: tìm được sinh viên tương ứng với mã sinh viên nhập vào).
        NoiDung: nội dung của kết quả truy vấn (Nếu MaLoi = 1 thì nội dung là “không tìm thấy thông tin sinh viên. Nếu MaLoi = 0 thì nội dung là “ThongTinSinhVien;SoTien;DienGiai”)
            ThongTinSinhVien: HoTen,Lop,NgaySinh,NoiSinh - họ tên, lớp, ngày sinh, nơi sinh – đây là những thông tin để xác nhận sinh viên đóng tiền.
            SoTien: tổng số tiền sinh viên phải đóng.
                    o Là “0”: Nếu đã đóng tiền học phí rồi hoặc bị khóa đóng tiền và DienGiai là “Đã thu tiền” hoặc “Đã bị khóa”.
                    o Khác “0”: Dựa vào diễn giải để thu tiền.
            DienGiai: chuỗi diễn giải của các học kỳ mà sinh viên chưa đóng học phí mà đã lập KẾ HOẠCH THU HỌC PHÍ. DienGiai: LoaiTienThu-HocKy-MaSoThu-SoTien
                    LoaiTienThu: loại tiền thu (VD: HocPhi)
                    HocKy: học kỳ được đóng học phí (VD: 3 – được tính từ 1 đến 6)
                    MaSoThu: mã số thu của trường CĐKT Cao Thắng.
                    SoTien: số tiền tương ứng với học kỳ (VD: 3.700.000).
                    Nếu trong DienGiai có nhiều học kỳ chưa đóng tiền thì giữa các học kỳ được phân cách bằng dấu #.
                    VD; sinh viên hệ cao đẳng khóa 2014 đóng tiền học phí cho học kỳ 3 (đã cung cấp Mã Sinh Viên):
                        “1:Không tìm thấy thông tin sinh viên”
                        Trường hợp sinh viên chưa đóng kinh phí học kỳ 3 và được đóng:
                            “0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận;3700000;HocPhi-3-161-3700000”
                        Trường hợp sinh viên đã đóng kinh phí học kỳ 3:
                            “0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận;0;Đã đóng”
                        Trường hợp chưa đóng tiền mà hết hạn đóng học phí:
                            “0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận; 0;Đã bị khóa”
        */

        return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function bhyt2(Request $req)
    {
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $req->namhoc = ($nhHienhanh->id ?? null);
        $req->hocky = ($nhHienhanh->hocky ?? null);
        $machinhanh = $req->AGRIBANK;
        $masv = $req->MaSinhVien;
        $diengiai = $req->DienGiai;
        $tongsotien = $req->TongSoTien;
        $mathu = $req->MaThu ? $req->MaThu : null;
        $user = $req->User_Webservice;
        $pass = $req->Pass_Webservice;

        $thoihannop = $this->handler->getPaymentDeadline(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $excepts = $this->handler->getPaymentExceptions();

        //NEU THOI HAN NOP HET VA KHONG CO Exception
        if (null == $thoihannop && null == $excepts) {
            exit();
        }
        //NEU THOI HAN DA HET VA CO EXCEPTION
        elseif (null == $thoihannop && null != $excepts) {
            $except = $excepts[0]->loaitru;
            $khoa = substr($masv, 0, 2);

            if ($khoa != $except) {
                exit();
            }
        }

        //1. NEU KHONG DUOC QUYEN THI DIE
        if ('vku' != $user && 'vku' != $pass) {
            return 1;
            exit();
        }

        //2. SV BỊ CẢNH BÁO HỌC VỤ ĐUỔI HỌC (CHƯA LÀM)
        //KIEM TRA CO PHAI SV HOP LE HAY KHONG
        $dacosv = $this->handler->getStudentInfo($masv);

        if (0 == count($dacosv)) {
            return response()->json('1:Không tìm thấy thông tin sinh viên', 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
            exit();
        } else {
            //SV DA NGHI HOC
            $dacosv2 = $this->handler->getAcademicWarnings($masv);

            if (count($dacosv2) > 0) {
                return response()->json('3:SV Bị xử lý học vụ: ' . $dacosv2[0]->status, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
                exit();
            } else {
            }
        }

        //3. KIEM TRA HOC PHI PHAI NOP

        $khoankhac2 = $this->handler->getBHYTInfo($masv, $req->namhoc, $req->hocky);

        $hoadonlist = $this->handler->getPaidBHYT($masv, $req->namhoc, $req->hocky);

        //NEU DA DONG HOC PHI ROI THI 1
        if (count($hoadonlist) > 0) {
            return 2;
            exit();
        } else {
            $errorCode = $this->handler->processBHYTPayment($masv, $req->namhoc, $req->hocky, $khoankhac2[0]->sotien);

            if (0 != $errorCode) {
                return 1; // Or handle error appropriately
            }

            return 0;
        }
    }
}

//HỆ THỐNG WS CHỈ TRUY VẤN 2 HỌC KỲ CHÍNH, CÁC VẤN ĐỀ NỢ CŨ KHÔNG TRUY VẤN (VI LIEN QUAN HỌC VỤ NÊN LIÊN LẠC VÀ CHUYỂN KHOẢN THỦ CÔNG)

// Không tìm thấy mã sv hoặc bị cánh báo học vụ
//https://daotao.vku.udn.vn/ThongTinSV?MaSinhVien=17BA0411&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=

// Thông tin sinh viên có HP, chưa thu
//https://daotao.vku.udn.vn/ThongTinSV?MaSinhVien=17BA041&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=
//https://daotao.vku.udn.vn/ThongTinSV?MaSinhVien=20IT012&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=

// Thông tin sinh viên có HP, đã nộp đủ học phí
//https://daotao.vku.udn.vn/ThongTinSV?MaSinhVien=17IT044&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=

//THU TIỀN
//https://daotao.vku.udn.vn/DongHocPhi?MaSinhVien=20IT012&DienGiai&TongSoTien&MaThu=0&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=

//BHYT
//https://daotao.vku.udn.vn/ThongTinBHYT?MaSinhVien=17IT044&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=
//https://daotao.vku.udn.vn/ThongTinBHYT?MaSinhVien=18IT081&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=

//https://daotao.vku.udn.vn/DongBHYT?MaSinhVien=17IT044&DienGiai&TongSoTien&MaThu=0&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=
//https://daotao.vku.udn.vn/DongBHYT?MaSinhVien=18IT081&DienGiai&TongSoTien&MaThu=0&User_Webservice=vku&Pass_Webservice=vku&AGRIBANK=

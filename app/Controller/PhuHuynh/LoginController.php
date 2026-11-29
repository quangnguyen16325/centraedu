<?php

namespace App\Controller\PhuHuynh;

use App\Entity\Hocphi;
use App\Entity\Sinhvien;
use Illuminate\Http\Request;
use App\Controller\Base\AbstractPhuHuynhController;
use App\Handler\PhuHuynh\LoginHandler;
use App\DTO\PhuHuynh\ParentAuthDTO;
use App\Helpers\CacheHelper;

class LoginController extends AbstractPhuHuynhController
{
    protected LoginHandler $handler;

    public function __construct(LoginHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getLogin()
    {
        return view('phuhuynh.login');
    }

    public function postLogin(Request $req)
    {
        $masv = $req->masv;
        $cmnd = $req->cmnd;
        $capchar = $req->capchar;

        if ('' == $capchar || $capchar != session()->get('code')) {
            session()->put('message', 'Quý phụ huynh vui lòng nhập đúng mã bảo mật capchar');

            return redirect()->to('/phuhuynh/');
        } elseif ('' != $masv && '' != $cmnd) {
            $dto = ParentAuthDTO::fromRequest($req);
            $select = $this->handler->xacThucPhuHuynh($dto);

            if (null != $select) {
                session()->put('masv', $masv);
                session()->put('cmnd', $cmnd);
                session()->put('message', null);

                return redirect()->to('/phuhuynh/' . $masv . '/' . $cmnd);
            }
        } else {
            session()->put('message', 'Quý phụ huynh vui lòng điền đầy đủ thông tin đăng nhập');

            return redirect()->to('/phuhuynh/');
        }
    }

    public function getView($masv, $cmnd)
    {
        session()->put('masv', $masv);
        session()->put('cmnd', $cmnd);

        $ttSv = $this->handler->getSinhVien($masv);

        if (null == $ttSv) {
            exit('SV không tồn tại');
        }

        $dto = new ParentAuthDTO($masv, $cmnd);
        $select = $this->handler->xacThucPhuHuynh($dto);

        if (null == $select) {
            exit();
        }

        $namhoc = $this->handler->getNamhocList();
        $namhh = $this->handler->getNhHienHanh();

        $gdtcIds = $this->handler->getHocPhanLoai(2);
        $doanIds = $this->handler->getHocPhanLoai(1);

        $diem = $this->handler->getDiem($masv, $gdtcIds);
        $diemdoan = $this->handler->getDiemDoan($masv, $doanIds);

        $diem = $diem->merge($diemdoan);
        $nnn = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }

            if (!in_array($d->namhoc . '_' . $d->hocky, $nnn)) {
                $nnn[] = $d->namhoc . '_' . $d->hocky;
            }
        }

        $diemkhac = $this->handler->getDiemKhac($masv);
        $hocvu = $this->handler->getHocVu($masv);

        return view('phuhuynh.diem', [
            'namhoc' => $namhoc,
            'nnn' => $nnn,
            'ttSv' => $ttSv,
            'diem' => $diem,
            'hocvu' => $hocvu,
            'diemkhac' => $diemkhac,
            'namhh' => $namhh,
        ]);
    }

    public function convert_number_to_words($number)
    {
        $hyphen = ' ';
        $conjunction = '  ';
        $separator = ' ';
        $negative = 'âm ';
        $decimal = ' phẩy ';
        $dictionary = [
            0 => 'không',
            1 => 'một',
            2 => 'hai',
            3 => 'ba',
            4 => 'bốn',
            5 => 'năm',
            6 => 'sáu',
            7 => 'bảy',
            8 => 'tám',
            9 => 'chín',
            10 => 'mười',
            11 => 'mười một',
            12 => 'mười hai',
            13 => 'mười ba',
            14 => 'mười bốn',
            15 => 'mười năm',
            16 => 'mười sáu',
            17 => 'mười bảy',
            18 => 'mười tám',
            19 => 'mười chín',
            20 => 'hai mươi',
            30 => 'ba mươi',
            40 => 'bốn mươi',
            50 => 'năm mươi',
            60 => 'sáu mươi',
            70 => 'bảy mươi',
            80 => 'tám mươi',
            90 => 'chín mươi',
            100 => 'trăm',
            1000 => 'nghìn',
            1000000 => 'triệu',
            1000000000 => 'tỷ',
            1000000000000 => 'nghìn tỷ',
            1000000000000000 => 'ngàn triệu triệu',
            1000000000000000000 => 'tỷ tỷ',
        ];

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int)$number < 0) || (int)$number < 0 - PHP_INT_MAX) {
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );

            return false;
        }

        if ($number < 0) {
            return $negative . $this->convert_number_to_words(abs($number));
        }

        $string = $fraction = null;

        if (false !== strpos($number, '.')) {
            [$number, $fraction] = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];

                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $le = ($remainder < 10) ? ' lẻ ' : '';
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];

                if ($remainder) {
                    $string .= $conjunction . $le . $this->convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int)($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->convert_number_to_words($numBaseUnits) . ' ' . $dictionary[(int)$baseUnit];

                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->convert_number_to_words($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = [];

            foreach (str_split((string)$fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }

    public function hpsapnop($masv, $cmnd)
    {
        session()->put('masv', $masv);
        session()->put('cmnd', $cmnd);

        $nhHienhanh = $this->handler->getNhHienHanh();

        if (null === $nhHienhanh) {
            abort(404, 'Chưa cấu hình năm học hiện hành. Vui lòng liên hệ quản trị viên.');
        }

        $ttSv = Sinhvien::query()
            ->select('id', 'masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')
            ->where('masv', $masv)
            ->first();

        if (null === $ttSv) {
            abort(404, 'Sinh viên không tồn tại.');
        }

        $xacnhanSl = $this->handler->countSvLhpByTrangthai($masv, ($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null), 0);
        $xacnhanS2 = $this->handler->countSvLhpByTrangthai($masv, ($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null), 1);

        $doan = CacheHelper::get('config/string_doan.json');
        $doanValue2 = explode(',', $doan->values);

        $lopsh = CacheHelper::get('config/string_lopsh.json');
        $lopshValue2 = [$lopsh];

        $xacnhanS3 = $this->handler->countSvLhpChuaXacNhan($masv, ($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null), $doanValue2, $lopshValue2);

        $xacnhan = false;

        if ($xacnhanS2 > 0) {
            $xacnhan = true;
        } elseif ($xacnhanS3 > 0) {
            $xacnhan = 'HP';
        }

        $hoadonlist = Hocphi::query()
            ->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'namhoc', 'hocky')
            ->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', ($nhHienhanh['id'] ?? null))
            ->where('table_hocphi.hocky', ($nhHienhanh['hocky'] ?? null))
            ->distinct()
            ->get();

        $khoiluong = $this->handler->getKhoiLuongHocKy($masv, ($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null));
        $tkb = $this->handler->getTkbDangKy($masv, ($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null));

        return view('phuhuynh.sv_sapnop', [
            'ttSv' => $ttSv,
            'xacnhan_sl' => $xacnhanSl,
            'khoiluong' => $khoiluong,
            'tkb' => $tkb,
            'nhHienhanh' => $nhHienhanh,
            'xacnhan' => $xacnhan,
            'hoadonlist' => $hoadonlist,
        ]);
    }

    public function danop($masv, $cmnd)
    {
        session()->put('masv', $masv);
        session()->put('cmnd', $cmnd);

        $nhHienhanh = $this->handler->getNhHienHanh();

        $ttSv = Sinhvien::query()
            ->select('id', 'masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')
            ->where('masv', $masv)
            ->first();

        $hoadonlist = Hocphi::query()
            ->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id', 'namhoc', 'hocky', 'masv')
            ->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->distinct()
            ->get();

        $khoiluong = $this->handler->getKhoiLuongTatCa($masv);

        return view('phuhuynh.sv_danop', [
            'ttSv' => $ttSv,
            'khoiluong' => $khoiluong,
            'nhHienhanh' => $nhHienhanh,
            'hoadonlist' => $hoadonlist,
        ]);
    }
}

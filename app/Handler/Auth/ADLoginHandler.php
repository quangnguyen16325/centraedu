<?php

namespace App\Handler\Auth;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
class ADLoginHandler extends BaseHandler
{
    public function getDsLophpToday($nhHienhanh, $today): \Illuminate\Support\Collection
    {
        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.thu', $today)
            ->orderBy('tiet')
            ->select('table_lophocphan.id', 'phone', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'id_gv')->get();

        if (2 == ($nhHienhanh->hocky ?? null)) {
            $dsLophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.hocky', 3)
                ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_lophocphan.thu', $today)
                ->orderBy('tiet')
                ->select('table_lophocphan.id', 'phone', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'id_gv')->get();

            $dsLophp = $dsLophp->merge($dsLophp2);
        }

        return $dsLophp;
    }

    public function getDsHocBuToday($nhHienhanh, $currentDate, $today, $tuanhientai, $tuanhientai2): array
    {
        $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.phone, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu, a.id_gv FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ?  ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $currentDate]);

        $dsLophpHocBu = [];

        if (1 == ($nhHienhanh->hocky ?? null) && $tuanhientai >= 23) {
            $dsLophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.hocky', 2)
                ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_lophocphan.thu', $today)
                ->where('table_lophocphan.id_hocphan', '<>', 33)
                ->where('table_lophocphan.id_hocphan', '<>', 18)
                ->where('table_lophocphan.id_hocphan', '<>', 8)
                ->where('table_lophocphan.id_hocphan', '<>', 63)
                ->where('table_lophocphan.id_hocphan', '<>', 50)
                ->orderBy('tiet')
                ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')
                ->get();

            $dsLophpHocBu = $dsLophp2;
        }

        $arrayId = [];
        $result = [];

        foreach ($baobu2 as $b) {
            $b->id_gv = 0;
            $b->thu = $today;
            $b->tuan = $tuanhientai2;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $arrayId)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;
                $arrayId[] = $b->bid;
                $result[] = $b;
            }
        }

        return ['hocbu' => $result, 'lophp2' => $dsLophpHocBu];
    }

    public function getHoiDongToday($nhHienhanh, $currentDate, $today, $tuanhientai, $tuanhientai2): array
    {
        $doan = DB::select("SELECT DISTINCT(c.tenphong) AS phong, a.ten, b.ten AS bten, a.id, '" . $tuanhientai . "' AS tuan, '' as phone, a.tiet FROM table_doan_hoidong AS a, table_doan_dot AS b,  table_phong AS c WHERE  a.dot_id = b.id AND a.phong_id = c.id AND  b.namhoc = " . ($nhHienhanh->id ?? null) . ' AND b.hocky = ' . ($nhHienhanh->hocky ?? null) . ' AND DATE(a.ngaybatdau) = ? ', [$currentDate]);

        $result = [];

        foreach ($doan as $b) {
            $b->chucdanh = '';
            $b->hodem = '';
            $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <b>BẢO VỆ</b> " . $b->bten;
            $b->thu = $today;
            $b->tuan = $tuanhientai2;
            $b->phong = $b->phong;
            $b->phone = '';
            $b->tiet = str_replace('-', '->', $b->tiet);
            $result[] = $b;
        }

        return $result;
    }

    public function getDiemDanhStatus($currentDate): \Illuminate\Support\Collection
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();
    }

    public function getFullAttendanceStatus($currentDate): \Illuminate\Support\Collection
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->where('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();
    }

    public function findSinhVienByMasvOrEmail(string $masv): array
    {
        return DB::select('SELECT * FROM table_sinhvien WHERE masv=? OR email LIKE ? ', [$masv, $masv]);
    }

    public function checkXuLyHocVu(string $masv): bool
    {
        $masvHc = CacheHelper::get('config/xulyhocvu.json');

        if ($masvHc) {
            foreach ($masvHc as $m) {
                if (strtoupper($masv) == $m[1]) {
                    return true;
                }
            }
        }

        return false;
    }

    public function getNganhThongTin(string $masv): array
    {
        return DB::select('SELECT khoahoc_id, nganh_id FROM table_sinhvien WHERE masv = ?', [$masv]);
    }

    public function getDangKyServer($khoahocId, $nganhId): array
    {
        return DB::select('SELECT server FROM table_dangkytinchi_dot_nganh WHERE dot_id = (SELECT id FROM table_dangkytinchi_dot WHERE loaidangky = 0 ORDER BY id DESC LIMIT 0,1) AND khoahoc_id = ? AND nganh_id =  ?', [$khoahocId, $nganhId]);
    }

    public function findSinhVienChiTietByMasvOrEmail(string $masv): array
    {
        return DB::select('SELECT a.*, b.* FROM table_sinhvien AS a, table_sinhvien_chitiet AS b WHERE  a.masv = b.masv AND (a.masv=? OR a.email LIKE ?) ', [$masv, $masv]);
    }
}

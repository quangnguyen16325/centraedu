<?php

namespace App\Handler\Auth;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;

class LoginHandler extends BaseHandler
{
    public function getDsLophpTodayKhongTinhNgoaiNgu($nhHienhanh, $today): \Illuminate\Support\Collection
    {
        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.thu', $today)
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50)
            ->orderBy('tiet')
            ->select('table_lophocphan.id_elearning', 'table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'id_gv')
            ->get();

        return $dsLophp;
    }

    public function getDsLophpTodayKhongTinhNgoaiNgu2($nhHienhanh, $today): \Illuminate\Support\Collection
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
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
    }

    public function getDsHocBu($nhHienhanh, $currentDate, $today, $tuanhientai, $tuanhientai2): array
    {
        $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, a.id_gv, d.tenphong, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ?  ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $currentDate]);

        $lophp2Extra = [];

        if (2 == ($nhHienhanh->hocky ?? null) && $tuanhientai < 25) {
            $dsLophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.hocky', 1)
                ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_lophocphan.thu', $today)
                ->where('table_lophocphan.id_hocphan', '<>', 33)
                ->where('table_lophocphan.id_hocphan', '<>', 18)
                ->where('table_lophocphan.id_hocphan', '<>', 8)
                ->where('table_lophocphan.id_hocphan', '<>', 63)
                ->where('table_lophocphan.id_hocphan', '<>', 50)
                ->orderBy('tiet')
                ->select('table_lophocphan.id_elearning', 'table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'id_gv')
                ->get();

            $lophp2Extra = clone clone $dsLophp2; // prevent issues, actually just return it
            $lophp2Extra = $dsLophp2;

            $baobu3 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ?  ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), 1, $currentDate]);

            $baobu2 = array_merge($baobu2, $baobu3);
        }

        $lophp3Extra = [];

        if (2 == ($nhHienhanh->hocky ?? null)) {
            $dsLophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.hocky', 3)
                ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_lophocphan.thu', $today)
                ->where('table_lophocphan.id_hocphan', '<>', 33)
                ->where('table_lophocphan.id_hocphan', '<>', 18)
                ->where('table_lophocphan.id_hocphan', '<>', 8)
                ->where('table_lophocphan.id_hocphan', '<>', 63)
                ->where('table_lophocphan.id_hocphan', '<>', 50)
                ->orderBy('tiet')
                ->select('table_lophocphan.id_elearning', 'table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'id_gv')
                ->get();

            $lophp3Extra = $dsLophp2;
        }

        $arrayId = [];
        $result = [];

        foreach ($baobu2 as $b) {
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

        return [
            'hocbu' => $result,
            'lophp_term1' => $lophp2Extra,
            'lophp_term3' => $lophp3Extra,
        ];
    }

    public function getHoiDong($currentDate, $tuanhientai, $today, $tuanhientai2): array
    {
        //HOI DONG
        $doan = DB::select("SELECT DISTINCT(c.tenphong) AS phong, a.ten, a.id, b.ten AS bten, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien1 , CONCAT(e.chucdanh, ' ' ,e.hodem, ' ', e.ten) AS tenthanhvien2, a.ngaybatdau, a.giovaosang, '" . $tuanhientai . "' AS tuan, a.tiet FROM table_doan_hoidong AS a, table_doan_dot AS b,  table_phong AS c, table_giangvien AS d, table_giangvien AS e WHERE  a.dot_id = b.id AND a.phong_id = c.id AND d.id = a.thanhvien1  AND  e.id = a.thanhvien2 AND  DATE(a.ngaybatdau) = ? ", [$currentDate]);

        // Original code has this block commented out:
        /*
        foreach ($doan as $b){
            $b->id_gv = 0;
            $b->chucdanh = "";
            $b->hodem = "";
            $b->tenlop = "<img src='".env('CDN_URL')."/images/new.gif' /> <b>BẢO VỆ</b> ".$b->bten;
            $b->thu = $today;
            $b->tuan = $tuanhientai2;
            $b->phong = $b->phong;
            $dsLophp[] = $b;
        }*/
        return $doan;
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
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();
    }

    /**
     * Tinh toan trc danh sach hoc bu, nghi, f0/f1/covid de pass vao gv.login
     */
    public function getLoginPreloadedData(string $datenow, $nhHienhanh): array
    {
        // COVID Info (Removed)
        $covidsMap = [];
        $gvcovidsMap = [];

        $nh = $nhHienhanh->id ?? 0;
        $hk = $nhHienhanh->hocky ?? 0;

        // Bao nghi / bao bu
        $baonghi = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ?  ORDER BY b.ngaybaonghi DESC', [$nh, $hk, $datenow]);

        $baobu = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet as btiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [$nh, $hk, $datenow]);

        $baonghi2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ?  ORDER BY b.ngaybaonghi DESC', [$nh, 1, $datenow]);

        $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet as btiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [$nh, 1, $datenow]);

        // Lich thi
        $dsthi = DB::select('SELECT a.*, b.soTC, b.tenhocphan, c.tenhinhthuc FROM table_lichthi AS a, table_hocphan AS b, table_lichthi_hinhthuc AS c WHERE a.id_hocphan = b.id AND a.id_hinhthuc = c.id AND date(a.ngaythi) = ?', [$datenow]);

        $dsThiMap = [];
        $dsPhongThiMap = [];
        foreach ($dsthi as $item) {
            $dsThiMap[$item->id] = 0;

            // Map phong thi:
            $dsPhong = DB::select('SELECT a.suat AS suatthi, a.id AS aid, a.*, b.*, c.* FROM table_lichthi_chitiet AS a, table_lichthi AS b, table_phong AS c WHERE a.lichthi_id = b.id AND a.phong_id = c.id AND b.id = ?', [$item->id]);
            $dsPhongThiMap[$item->id] = $dsPhong;
        }

        return [
            'covidsMap' => $covidsMap,
            'gvcovidsMap' => $gvcovidsMap,
            'baonghi' => $baonghi,
            'baobu' => $baobu,
            'baonghi2' => $baonghi2,
            'baobu2' => $baobu2,
            'dsthi' => $dsthi,
            'dsThiMap' => $dsThiMap,
            'dsPhongThiMap' => $dsPhongThiMap,
        ];
    }
}

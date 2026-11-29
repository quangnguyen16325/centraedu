<?php

namespace App\Handler\TaiVu;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

use App\Helpers\CacheHelper;
class ThietLapHandler
{
    public function getThietLap()
    {
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('id', 'desc')
            ->orderBy('hocky', 'desc')
            ->get()
            ->toArray();

        $thoihannop = DB::select('SELECT date(ngaybatdau) AS ngaybatdau, date(ngayketthuc) AS ngayketthuc FROM table_options_hocphi WHERE namhoc = ? AND hocky = ? AND trangthai = 1', [$currentYear->id ?? 0, $currentYear->hocky ?? 0]);

        // History: all payment periods from past semesters
        $lichsu = DB::select('
            SELECT o.namhoc, o.hocky, date(o.ngaybatdau) AS ngaybatdau, date(o.ngayketthuc) AS ngayketthuc,
                   n.nambatdau, n.namketthuc
            FROM table_options_hocphi o
            LEFT JOIN table_namhoc_hocky n ON o.namhoc = n.id
            WHERE o.trangthai = 1
            GROUP BY o.namhoc, o.hocky, o.ngaybatdau, o.ngayketthuc, n.nambatdau, n.namketthuc
            ORDER BY n.nambatdau DESC, o.hocky DESC
        ');

        return [
            'nhHienhanh' => $currentYear,
            'namhoc' => $academicYears,
            'thoihannop' => $thoihannop,
            'lichsu' => $lichsu,
        ];
    }

    public function updateThietLap($startDate, $endDate)
    {
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        DB::update(
            'UPDATE table_options_hocphi SET ngaybatdau = ?, ngayketthuc = ? WHERE hocky=? AND namhoc = ? AND trangthai = 1',
            [$startDate, $endDate, $currentYear->hocky, $currentYear->id]
        );

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('id', 'desc')
            ->orderBy('hocky', 'desc')
            ->get()
            ->toArray();

        $thoihannop = DB::select('SELECT date(ngaybatdau) AS ngaybatdau, date(ngayketthuc) AS ngayketthuc FROM table_options_hocphi WHERE namhoc = ? AND hocky = ? AND trangthai = 1', [$currentYear->id, $currentYear->hocky]);

        return [
            'nhHienhanh' => $currentYear,
            'namhoc' => $academicYears,
            'thoihannop' => $thoihannop,
        ];
    }

    public function getDonGia($req)
    {
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        $chitiet = DB::select('SELECT a.*, b.* FROM table_hocphi_dongia AS a, table_nganh AS b WHERE a.nganh_id = b.id AND a.namhoc = ? AND a.hocky = ? AND a.id_khoahoc = ? AND a.id_htdaotao = ? ', [$currentYear->id, $currentYear->hocky, $req->id_khoahoc, $req->id_htdaotao]);

        return [
            'nhHienhanh' => $currentYear,
            'req' => $req,
            'chitiet' => $chitiet,
        ];
    }

    public function getDonGiaHinhThuc()
    {
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        $pdf = DB::select('SELECT * FROM table_hocphi_dongia_pdf WHERe namhoc = ?', [$currentYear->id]);

        $chitiet = DB::select('SELECT a.linhvuc AS alinhvuc, a.ghichu AS aghichu, a.id AS aid, a.*, b.*, c.*, d.*, e.tennganh  
            FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_khungchuongtrinh_htdaotao AS c, 
                 table_khoahoc AS d, table_nganh AS e 
            WHERE a.linhvuc = b.id AND a.id_htdaotao = c.id AND a.id_khoahoc = d.id AND a.nganh_id = e.id AND a.namhoc = ? 
            ORDER BY a.linhvuc, d.khoahoc, a.hocky, e.tennganh', [$currentYear->id]);

        $trainingTypes = DB::select('SELECT * FROM table_khungchuongtrinh_htdaotao');

        return compact('currentYear', 'pdf', 'chitiet', 'trainingTypes');
    }

    public function getDonGiaKhoaHoc($req)
    {
        $ten_db = DB::select('SELECT * FROM table_khungchuongtrinh_htdaotao WHERE id = ?', [$req->id_htdaotao]);
        $tenHinhThuc = count($ten_db) > 0 ? $ten_db[0]->tenHinhThuc : '';

        $chitiet = DB::select('SELECT * FROM table_khoahoc where id_htdaotao = ?', [$req->id_htdaotao]);
        $stats_map = [];

        foreach ($chitiet as $ct) {
            $stats = DB::select('SELECT COUNT(*) as total, SUM(CASE WHEN hocky = 1 THEN 1 ELSE 0 END) as hk1, SUM(CASE WHEN hocky = 2 THEN 1 ELSE 0 END) as hk2 FROM table_hocphi_dongia WHERE id_khoahoc = ?', [$ct->id]);
            $stats_map[$ct->id] = count($stats) > 0 ? $stats[0] : (object)['total' => 0, 'hk1' => 0, 'hk2' => 0];
        }

        return compact('req', 'tenHinhThuc', 'chitiet', 'stats_map');
    }

    public function getDonGiaDS($courseId, $fieldId)
    {
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        // Get field info
        $field = DB::table('table_hocphi_dongia_linhvuc')->where('id', $fieldId)->first();
        $fieldName = $field ? $field->ten_linhvuc : 'Lĩnh vực không xác định';

        // Get students with major and cohort info
        $classList = DB::table('table_sinhvien')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->join('table_khoahoc', 'table_sinhvien.khoahoc_id', '=', 'table_khoahoc.id')
            ->where('table_nganh.linhvuc', $fieldId)
            ->where('table_sinhvien.khoahoc_id', $courseId)
            ->select(
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_nganh.tennganh',
                'table_khoahoc.khoahoc',
                'table_sinhvien.nganh_id',
                'table_sinhvien.khoahoc_id'
            )
            ->get();

        $invoice = null;

        if (!$classList->isEmpty()) {
            $majorId = $classList[0]->nganh_id;
            $courseId = $classList[0]->khoahoc_id;
            $invoice = DB::table('table_hocphi_dongia')
                ->where('namhoc', $currentYear->id)
                ->where('nganh_id', $majorId)
                ->where('id_khoahoc', $courseId)
                ->first();
        }

        return [
            'lop' => $classList,
            'hoadon' => $invoice,
            'nhHienhanh' => $currentYear,
            'field_name' => $fieldName,
        ];
    }

    public function updateDonGia($id, $price)
    {
        DB::update('UPDATE table_hocphi_dongia SET dongia_hocmoi = ?  WHERE id = ?', [$price, $id]);

        return '1';
    }

    public function updateGiam($cache)
    {
        set_time_limit(0);

        //GET TOAN BO SINH VIEN TU DANH SACH DANG KY KHOI LUONG
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get()
            ->toArray();
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        if ('' != $cache) {
            DB::update('DELETE FROM table_hocphi_giam WHERE hocky=?  AND namhoc = ?', [$currentYear->hocky, $currentYear->id]);
        }

        $ds1 = CacheHelper::get(
            'khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_lan1.json'
        );
        $ds2 = CacheHelper::get(
            'khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_lan2.json'
        );
        $dstc = CacheHelper::get(
            'khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_gdtc.json'
        );
        $tadb = CacheHelper::get(
            'khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_tadb.json'
        );

        $filename = storage_path(
            '/app/public/khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_lan1.json'
        );

        if (file_exists($filename)) {
            $time = date('F d Y H:i:s.', filemtime($filename));
            Session::flash(
                'flash_message',
                'Cache mới nhất về đăng ký khối lượng là <b>' . $time . '</b>.<br/>' .
                    'Bạn có muốn tải lại cache (phòng trường hợp bổ sung khối lượng cập nhật mới không? ' .
                    '<a href="?cache=true">Click tại đây</a>'
            );
        }

        $dssv = [];
        $dsma = [];

        $processList = function ($list) use (&$dssv, &$dsma) {
            if (!$list) {
                return;
            }

            foreach ($list as $ds) {
                if (!in_array($ds->masv, $dsma)) {
                    $dsma[] = trim($ds->masv);
                    $new = [];
                    $new[] = trim($ds->masv);
                    $new[] = $ds->ten;
                    $new[] = $ds->lopsinhhoat;
                    $new[] = $ds->tennganh;
                    $new[] = $ds->id;
                    $dssv[] = $new;
                }
            }
        };

        $processList($ds1);
        $processList($ds2);
        $processList($dstc);
        $processList($tadb);

        // Load dongia from JSON and calculate tiengiam for each SV
        $dongiass = CacheHelper::get('config/dongia_hocphi.json');
        $giamData = [];

        foreach ($dssv as $item) {
            $masv = $item[0];
            $nganhId = $item[4];
            $dongia = 0;

            foreach ($dongiass as $d) {
                if ($d->nganh_id == $nganhId) {
                    $dongia = $d->dongia_hocmoi;
                }
            }

            // Calculate total TC for this SV
            $total = 0;
            $datasets = [$ds1, $ds2, $dstc, $tadb];

            foreach ($datasets as $dataset) {
                if ($dataset) {
                    foreach ($dataset as $v) {
                        if (trim($v->masv) == trim($masv)) {
                            $total += $v->sotc;
                        }
                    }
                }
            }

            $tiennop = $dongia * $total;
            $tiengiam = $tiennop * 0.05;
            $giamData[$masv] = $tiengiam;

            // Check and insert into table_hocphi_giam if not exists
            $check = DB::select(
                'SELECT id FROM table_hocphi_giam WHERE namhoc = ? AND hocky = ? AND masv = ?',
                [$currentYear->id, $currentYear->hocky, $masv]
            );

            if (empty($check)) {
                DB::insert(
                    'INSERT INTO table_hocphi_giam(masv, hocky, namhoc, tiengiam, ghichu) VALUES(?, ?, ?, ?, ?)',
                    [$masv, $currentYear->hocky, $currentYear->id, $tiengiam, 'hỗ trợ 5% Covid19']
                );
            }
        }

        return [
            'dssv' => $dssv,
            'ds1' => $ds1,
            'ds2' => $ds2,
            'dstc' => $dstc,
            'tadb' => $tadb,
            'nhHienhanh' => $currentYear,
            'namhoc' => $academicYears,
            'giamData' => $giamData,
        ];
    }

    public function updateGiam2()
    {
        set_time_limit(0);

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get()
            ->toArray();
        $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        $ds1 = CacheHelper::get(
            'khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_lan1_2.json'
        );
        $dstc = CacheHelper::get(
            'khoiluong/tong_hk' . $currentYear->hocky . '_' . $currentYear->id . '_gdtc_2.json'
        );

        $dssv = [];
        $dsma = [];

        $processList = function ($list) use (&$dssv, &$dsma) {
            if (!$list) {
                return;
            }

            foreach ($list as $ds) {
                if (!in_array($ds->masv, $dsma)) {
                    $dsma[] = trim($ds->masv);
                    $new = [];
                    $new[] = trim($ds->masv);
                    $new[] = $ds->ten;
                    $new[] = $ds->lopsinhhoat;
                    $new[] = $ds->tennganh;
                    $new[] = $ds->id;
                    $dssv[] = $new;
                }
            }
        };

        $processList($ds1);
        $processList($dstc);

        $ds2 = [];

        // Load dongia from JSON and calculate tiengiam for each SV
        $dongiass = CacheHelper::get('config/dongia_hocphi.json');
        $giamData = [];

        foreach ($dssv as $item) {
            $masv = $item[0];
            $nganhId = $item[4];
            $dongia = 0;

            foreach ($dongiass as $d) {
                if ($d->nganh_id == $nganhId) {
                    $dongia = $d->dongia_hocmoi;
                }
            }

            // Calculate total TC for this SV (only ds1 and dstc for variant 2)
            $total = 0;
            $datasets = [$ds1, $dstc];

            foreach ($datasets as $dataset) {
                if ($dataset) {
                    foreach ($dataset as $v) {
                        if (trim($v->masv) == trim($masv)) {
                            $total += $v->sotc;
                        }
                    }
                }
            }

            $tiennop = $dongia * $total;
            $tiengiam = $tiennop * 0.05;
            $giamData[$masv] = $tiengiam;

            // Check and insert into table_hocphi_giam if not exists
            $check = DB::select(
                'SELECT id FROM table_hocphi_giam WHERE namhoc = ? AND hocky = ? AND masv = ?',
                [$currentYear->id, $currentYear->hocky, $masv]
            );

            if (empty($check)) {
                DB::insert(
                    'INSERT INTO table_hocphi_giam(masv, hocky, namhoc, tiengiam, ghichu) VALUES(?, ?, ?, ?, ?)',
                    [$masv, $currentYear->hocky, $currentYear->id, $tiengiam, 'hỗ trợ 5% Covid19']
                );
            }
        }

        return [
            'dssv' => $dssv,
            'ds1' => $ds1,
            'ds2' => $ds2,
            'dstc' => $dstc,
            'nhHienhanh' => $currentYear,
            'namhoc' => $academicYears,
            'giamData' => $giamData,
        ];
    }
}

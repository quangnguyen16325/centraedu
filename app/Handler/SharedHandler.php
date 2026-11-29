<?php

namespace App\Handler;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
class SharedHandler extends BaseHandler
{
    /**
     * Get auxiliary data for the shared/noidunggiangday_content view
     * in order to avoid inline DB::selects
     */
    public function getNoiDungGiangDayPreloadedData($lophp, $nhHienhanh, $danhsachchitiet, $lichtrinh, $use_cached_nguoiday = true)
    {
        $idLop = $lophp[0]->id ?? null;
        $idHocPhan = $lophp[0]->id_hocphan ?? null;
        $nhId = $nhHienhanh['id'] ?? 0;
        $hk = $nhHienhanh['hocky'] ?? 0;

        // 1. Trọng số list
        $trongso = [];

        if ($idLop) {
            $trongso = DB::table('table_trongso_lhp')
                ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
                ->where('table_trongso_lhp.id_lhp', $idLop)
                ->orderBy('table_trongso.trongso')
                ->select('table_trongso_lhp.trongso', 'tentrongso')
                ->get();
        }

        // 2. Báo nghỉ main class
        $baonghi_main = [];

        if ($idLop) {
            $baonghi_main = DB::select('SELECT id FROM table_baonghi WHERE id_lhp = ?', [$idLop]);
        }

        // 3. Người dạy nhập nội dung / điểm danh main class
        $nguoidaynhapnoidung_main = [];
        $nguoidaydiemdanh_main = [];

        if ($idLop) {
            $nguoidaynhapnoidung_main = DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id = ? GROUP BY DATE(ngaytao)', [$idLop]);
            $nguoidaydiemdanh_main = DB::select('SELECT * FROM table_diemdanh WHERE idlop = ? GROUP BY DATE(ngaynghi)', [$idLop]);
        }

        // 4. Map svvang for main class loops
        $svvangMapMain = [];

        if ($idLop) {
            foreach ($danhsachchitiet as $item) {
                // Map based on date:
                $date = date_create($item->ngaytao);
                $ngaytao = date_format($date, 'Y-m-d');
                $svvang = DB::select('SELECT DISTINCT a.masv, b.ten, b.hodem, b.masv FROM table_diemdanh AS a, table_sinhvien AS b WHERE a.masv = b.masv AND idlop=? AND DATE(ngaynghi) = ? AND a.trangthai = 0', [$idLop, $ngaytao]);
                $svvangMapMain[$ngaytao] = $svvang;
            }
        }

        // 5. Nguoi day list
        $nguoiday = [];

        if ($idHocPhan) {
            if ($use_cached_nguoiday) {
                $lichtrinhs = null;

                if (CacheHelper::exists('config/lichtrinh_' . $nhId . '_' . $hk . '.json')) {
                    $lichtrinhs = CacheHelper::get('config/lichtrinh_' . $nhId . '_' . $hk . '.json');

                    if ($lichtrinhs) {
                        foreach ($lichtrinhs as $l) {
                            if (isset($l->id_hocphan) && $l->id_hocphan == $idHocPhan) {
                                $nguoiday[] = $l;
                            }
                        }
                    }
                }
            } else {
                $nguoiday = DB::select('SELECT a.*,b.*, b.id AS id_lophocphan FROM table_giangvien AS a, table_lophocphan AS b WHERE a.id = b.id_gv AND b.id_hocphan = ? AND namhoc = ? AND hocky = ? ORDER BY b.tenlop, lhp_id ', [$idHocPhan, $nhId, $hk]);
            }
        }

        // 6. Loop attributes for GV nguoiday
        $baonghiMap = [];
        $nguoiday_noidungMap = [];
        $nguoidaynhapnoidung_gvMap = [];
        $nguoidaydiemdanh_gvMap = [];

        foreach ($nguoiday as $nd) {
            $lhp_id_gv = $nd->id_lophocphan ?? $nd->lhp_id ?? null;

            if ($lhp_id_gv) {
                $baonghiMap[$lhp_id_gv] = DB::select('SELECT * FROM table_baonghi WHERE id_lhp = ?', [$lhp_id_gv]);

                $noidungDB = DB::select('SELECT id, noidung, ngaytao, lhp_id FROM table_lophocphan_noidung WHERE lhp_id = ? GROUP BY DATE(ngaytao)', [$lhp_id_gv]);
                $nguoiday_noidungMap[$lhp_id_gv] = $noidungDB;
                $nguoidaynhapnoidung_gvMap[$lhp_id_gv] = $noidungDB;

                $nguoidaydiemdanh_gvMap[$lhp_id_gv] = DB::select('SELECT id FROM table_diemdanh WHERE idlop = ? GROUP BY DATE(ngaynghi)', [$lhp_id_gv]);
            }
        }

        // 7. Map svvang for modal
        $svvangMapModal = [];

        foreach ($nguoiday_noidungMap as $lhp_id_gv => $noidungItems) {
            foreach ($noidungItems as $n) {
                $date = date_create($n->ngaytao);
                $ngaytao = date_format($date, 'Y-m-d');
                $key = $n->lhp_id . '_' . $ngaytao;

                $svvang = DB::select('SELECT DISTINCT b.masv, b.ten, b.hodem, b.masv FROM table_diemdanh AS a, table_sinhvien AS b WHERE a.masv = b.masv AND idlop=? AND DATE(ngaynghi) = ? AND a.trangthai = 0', [$n->lhp_id, $ngaytao]);
                $svvangMapModal[$key] = $svvang;
            }
        }

        return [
            'trongso' => $trongso,
            'baonghi_main' => $baonghi_main,
            'nguoidaynhapnoidung_main' => $nguoidaynhapnoidung_main,
            'nguoidaydiemdanh_main' => $nguoidaydiemdanh_main,
            'svvangMapMain' => $svvangMapMain,
            'nguoiday' => $nguoiday,
            'baonghiMap' => $baonghiMap,
            'nguoiday_noidungMap' => $nguoiday_noidungMap,
            'nguoidaynhapnoidung_gvMap' => $nguoidaynhapnoidung_gvMap,
            'nguoidaydiemdanh_gvMap' => $nguoidaydiemdanh_gvMap,
            'svvangMapModal' => $svvangMapModal,
        ];
    }
}

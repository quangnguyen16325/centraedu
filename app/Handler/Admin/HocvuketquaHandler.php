<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use App\DTO\Admin\Academic\AcademicStatsQueryDTO;
use Illuminate\Support\Facades\DB;

/**
 * HocvuketquaHandler - Handles academic result statistics operations
 */
class HocvuketquaHandler extends BaseHandler
{
    /**
     * Common select expressions for student statistics with hocvu_ketqua
     */
    private function hocvuStatsSelectAll(): array
    {
        return [
            DB::raw('count(table_sinhvien.masv) as soluong'),
            DB::raw('sum(table_sinhvien.gioitinh) as nu'),
            DB::raw('sum(IF(hvkq.type=2 OR hvkq.type=5 ,1,0)) as buocthoihoc'),
            DB::raw('sum(IF(hvkq.type=4 OR hvkq.type=6 ,1,0)) as thoihoc'),
            DB::raw('sum(IF(hvkq.type=3,1,0)) as tamdung'),
            DB::raw('sum(IF(table_sinhvien.type=8,1,0)) as totnghiep'),
        ];
    }

    /**
     * Get quy mo (scale) statistics - grouped by class, cohort, major
     */
    public function getQuyMoData(): array
    {
        $statsAll = $this->hocvuStatsSelectAll();

        $slsv = DB::table('table_lopsh')
            ->join('table_sinhvien', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->select(array_merge(
                ['table_lopsh.id', 'table_lopsh.tenlop', 'table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa'],
                $statsAll
            ))
            ->groupBy('table_lopsh.id')
            ->orderBy('table_khoahoc.tenkhoa', 'DESC')
            ->orderBy('table_lopsh.tenlop')
            ->get();

        $sltk = DB::table('table_khoahoc')
            ->join('table_sinhvien', 'table_sinhvien.khoahoc_id', '=', 'table_khoahoc.id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->select(array_merge(
                ['table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa', 'table_khoahoc.ghichu'],
                $statsAll
            ))
            ->groupBy('table_khoahoc.id_khoa')
            ->orderBy('table_khoahoc.tenkhoa', 'DESC')
            ->get();

        $slngkh = DB::table('table_khoahoc')
            ->join('table_sinhvien', 'table_sinhvien.khoahoc_id', '=', 'table_khoahoc.id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->select(array_merge(
                ['table_nganh.id as nganh_id', 'table_nganh.tennganh', 'table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa', 'table_khoahoc.ghichu'],
                $statsAll
            ))
            ->groupBy('table_khoahoc.id')
            ->groupBy('table_nganh.id')
            ->orderBy('table_nganh.id')
            ->get();

        $slng = DB::table('table_lopsh')
            ->join('table_sinhvien', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->select(array_merge(
                ['table_nganh.id as nganh_id', 'table_nganh.tennganh', 'table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa'],
                $statsAll,
                [DB::raw('IF(table_nganh.id_chuyennganh!=0,id_chuyennganh,table_nganh.id) AS nganhid')]
            ))
            ->groupBy('nganhid')
            ->get();

        $slngcn = DB::table('table_lopsh')
            ->join('table_sinhvien', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->select(array_merge(
                ['table_nganh.id as nganh_id', 'table_nganh.tennganh', 'table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa', 'table_nganh.id_chuyennganh'],
                $statsAll
            ))
            ->groupBy('table_nganh.id')
            ->orderBy('table_nganh.id')
            ->get();

        return compact('slsv', 'sltk', 'slngkh', 'slngcn', 'slng');
    }

    /**
     * Get academic result list for a semester
     */
    public function getKetQua(AcademicStatsQueryDTO $dto)
    {
        return DB::table('table_hocvu_ketqua')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu_ketqua.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_hocvu_ketqua.namhoc', $dto->namhocId)
            ->where('table_hocvu_ketqua.hocky', $dto->hocky)
            ->select('table_hocvu_ketqua.*', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    /**
     * Get quy mo statistics for current academic year only (active classes)
     */
    public function getQuyMoNamHocData(): array
    {
        $statsActive = [
            DB::raw('count(table_sinhvien.masv) as soluong'),
            DB::raw('sum(table_sinhvien.gioitinh) as nu'),
            DB::raw('sum(IF(hvkq.type=2,1,0)) as buocthoihoc'),
            DB::raw('sum(IF(hvkq.type=3,1,0)) as thoihoc'),
            DB::raw('sum(IF(hvkq.type=4,1,0)) as tamdung'),
            DB::raw('sum(IF(hvkq.type=8,1,0)) as totnghiep'),
        ];

        $slsv = DB::table('table_lopsh')
            ->join('table_sinhvien', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->where('table_lopsh.trangthai', 0)
            ->select(array_merge(
                ['table_lopsh.id', 'table_lopsh.tenlop', 'table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa'],
                $statsActive
            ))
            ->groupBy('table_lopsh.id')
            ->orderBy('table_khoahoc.tenkhoa', 'DESC')
            ->orderBy('table_lopsh.tenlop')
            ->get();

        $sltk = DB::table('table_lopsh')
            ->join('table_sinhvien', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->leftjoin('table_hocvu_ketqua as hvkq', 'hvkq.masv', '=', 'table_sinhvien.masv')
            ->where('table_lopsh.trangthai', 0)
            ->select(array_merge(
                ['table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa'],
                $statsActive
            ))
            ->groupBy('table_khoahoc.id_khoa')
            ->orderBy('table_khoahoc.tenkhoa', 'DESC')
            ->get();

        return compact('slsv', 'sltk');
    }

    /**
     * Get detailed statistics by cohort and major with cross-semester breakdown
     */
    public function getThongKeSoLieu(AcademicStatsQueryDTO $dto): array
    {
        $khoasv = $dto->khoasv;
        $namhocStart = $dto->namhocId;

        $tenkhoa = explode(',', $khoasv);
        $nh1 = $namhocStart;
        $nh2 = $nh1 + 1;
        $nh3 = $nh1 + 2;
        $nh4 = $nh1 + 3;

        $namhocId = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('id', $namhocStart)
            ->first();

        $thongtin = DB::table('table_khoahoc')
            ->join('table_sinhvien', 'table_sinhvien.khoahoc_id', '=', 'table_khoahoc.id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->where('nganh_id', '!=', 0)
            ->whereIn('table_khoahoc.tenkhoa', $tenkhoa)
            ->select('table_nganh.id as nganh_id', 'table_nganh.tennganh', 'table_khoahoc.id_khoa', 'table_khoahoc.tenkhoa', 'table_khoahoc.ghichu')
            ->groupBy('table_khoahoc.id_khoa')
            ->groupBy('nganh_id')
            ->orderBy('table_khoahoc.id_khoa')
            ->orderBy('nganh_id')
            ->get();

        $nhIds = implode(',', array_map('intval', [$nh1, $nh2, $nh3, $nh4]));

        // Quote each khoasv value to prevent SQL injection and syntax errors
        $khoasvValues = array_map(function ($v) {
            return "'" . addslashes(trim($v)) . "'";
        }, explode(',', $khoasv));
        $khoasvIn = implode(',', $khoasvValues);
        $buocthoihoc = DB::select("
            select a.nganh_id,a.tennganh,a.id_khoa,a.tenkhoa,a.namhoc,a.hocky,
            sum(IF(a.namhoc=nh.id AND a.hocky=nh.hocky,buocthoihoc,0)) bth
            , nh.id, nh.hocky from (SELECT
                table_nganh.id AS nganh_id,
                table_nganh.tennganh,
                table_khoahoc.id_khoa,
                table_khoahoc.tenkhoa,
                table_khoahoc.ghichu,
                hvkq.namhoc, hvkq.hocky,
                sum(IF(hvkq.type = 2 OR hvkq.type = 5,1,0)) AS buocthoihoc
            FROM
                table_khoahoc
            INNER JOIN table_sinhvien ON table_sinhvien.khoahoc_id = table_khoahoc.id
            INNER JOIN table_nganh ON table_nganh.id = table_sinhvien.nganh_id
            INNER JOIN table_hocvu_ketqua AS hvkq ON hvkq.masv = table_sinhvien.masv
            WHERE
                hvkq.namhoc IS NOT NULL 
            AND nganh_id != 0
            AND table_khoahoc.tenkhoa IN ({$khoasvIn})
            AND hvkq.namhoc IN ({$nhIds})
            GROUP BY
                table_khoahoc.id_khoa,
                nganh_id,
                hvkq.namhoc,
                hvkq.hocky
            ORDER BY
                nganh_id ,
                table_khoahoc.id_khoa ,
                hvkq.namhoc ,
                hvkq.hocky ) a
            cross join (select * from table_namhoc_hocky 
            where id IN ({$nhIds}) and hocky IN (1,2)) as nh
            GROUP BY
                a.id_khoa,
                a.nganh_id,
                nh.id,
                nh.hocky");

        $xinthoihoc = DB::select("
            select a.nganh_id,a.tennganh,a.id_khoa,a.tenkhoa,a.namhoc,a.hocky,
            sum(IF(a.namhoc=nh.id AND a.hocky=nh.hocky,xinthoihoc,0)) xth
            , nh.id, nh.hocky from (SELECT
                table_nganh.id AS nganh_id,
                table_nganh.tennganh,
                table_khoahoc.id_khoa,
                table_khoahoc.tenkhoa,
                table_khoahoc.ghichu,
                hvkq.namhoc, hvkq.hocky,
                sum(IF(hvkq.type = 4 OR hvkq.type = 6,1,0)) AS xinthoihoc
            FROM
                table_khoahoc
            INNER JOIN table_sinhvien ON table_sinhvien.khoahoc_id = table_khoahoc.id
            INNER JOIN table_nganh ON table_nganh.id = table_sinhvien.nganh_id
            INNER JOIN table_hocvu_ketqua AS hvkq ON hvkq.masv = table_sinhvien.masv
            WHERE
                hvkq.namhoc IS NOT NULL 
            AND nganh_id != 0
            AND table_khoahoc.tenkhoa IN ({$khoasvIn})
            AND hvkq.namhoc IN ({$nhIds})
            GROUP BY
                table_khoahoc.id_khoa,
                nganh_id,
                hvkq.namhoc,
                hvkq.hocky
            ORDER BY
                nganh_id ,
                table_khoahoc.id_khoa ,
                hvkq.namhoc ,
                hvkq.hocky ) a
            cross join (select * from table_namhoc_hocky 
            where id IN ({$nhIds}) and hocky IN (1,2)) as nh
            GROUP BY
                a.id_khoa,
                a.nganh_id,
                nh.id,
                nh.hocky");

        $tamdung = DB::select("
            select a.nganh_id,a.tennganh,a.id_khoa,a.tenkhoa,a.namhoc,a.hocky,
            sum(IF(a.namhoc=nh.id AND a.hocky=nh.hocky,tamdung,0)) td
            , nh.id, nh.hocky from (SELECT
                table_nganh.id AS nganh_id,
                table_nganh.tennganh,
                table_khoahoc.id_khoa,
                table_khoahoc.tenkhoa,
                table_khoahoc.ghichu,
                hvkq.namhoc, hvkq.hocky,
                sum(IF(hvkq.type = 3,1,0)) AS tamdung
            FROM
                table_khoahoc
            INNER JOIN table_sinhvien ON table_sinhvien.khoahoc_id = table_khoahoc.id
            INNER JOIN table_nganh ON table_nganh.id = table_sinhvien.nganh_id
            INNER JOIN table_hocvu_ketqua AS hvkq ON hvkq.masv = table_sinhvien.masv
            WHERE
                hvkq.namhoc IS NOT NULL 
            AND nganh_id != 0
            AND table_khoahoc.tenkhoa IN ({$khoasvIn})
            AND hvkq.namhoc IN ({$nhIds})
            GROUP BY
                table_khoahoc.id_khoa,
                nganh_id,
                hvkq.namhoc,
                hvkq.hocky
            ORDER BY
                nganh_id ,
                table_khoahoc.id_khoa ,
                hvkq.namhoc ,
                hvkq.hocky ) a
            cross join (select * from table_namhoc_hocky 
            where id IN ({$nhIds}) and hocky IN (1,2)) as nh
            GROUP BY
                a.id_khoa,
                a.nganh_id,
                nh.id,
                nh.hocky");

        $namhoc_id = $namhocId;

        return compact('buocthoihoc', 'xinthoihoc', 'tamdung', 'namhoc_id', 'nh1', 'nh2', 'nh3', 'nh4', 'thongtin');
    }

    /**
     * Get namhoc list and current namhoc for selector
     */
    public function getNamhocData(): array
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        return [
            'namhoc' => $namhoc,
            'nhHienhanh' => $nhHienhanh ? $nhHienhanh->toArray() : [],
        ];
    }
}

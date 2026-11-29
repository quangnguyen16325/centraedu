<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Sinhvien;
use App\Entity\Lopsinhhoat;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\DTO\Admin\Graduation\CertificateUpdateDTO;
use App\DTO\Admin\Graduation\GraduationQueryDTO;

/**
 * TotnghiepHandler - Handles graduation-related operations
 */
class TotnghiepHandler extends BaseHandler
{
    /**
     * Get graduation candidate list
     */
    public function getDanhSach(GraduationQueryDTO $dto)
    {
        $id = $dto->id ?? 1; // Keeping 1 as default for now if none provided to maintain behavior
        return DB::table('table_svlophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->whereNotIn('table_sinhvien.type', [2, 4, 5, 6])
            ->where(function ($q) {
                $q->where('diemchu', '!=', 'F')
                    ->WhereNotNull('diemchu');
            })
            ->select(
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky'
            )
            ->orderBy('table_sinhvien.masv')
            ->get();
    }

    /**
     * Get class list for graduation
     */
    public function getDSLopTotnghiep(GraduationQueryDTO $dto)
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')
            ->get();
    }

    /**
     * Get certificates for a class
     */
    public function getChungChi(GraduationQueryDTO $dto): array
    {
        $id = $dto->id;
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop')->where('id', $id)->first();

        $dsSv = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.type', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'thechat', 'quocphong', 'ngoaingu', 'tinhoc')
            ->where('lopsh_id', $id)
            ->whereNotIn('type', [2, 4, 5, 6, 3])
            ->orderBy('masv')
            ->get()
            ->toArray();

        return compact('dsSv', 'lopsh');
    }

    /**
     * Get certificates for a class (variant 2 - different excluded types)
     */
    public function getChungChi2(GraduationQueryDTO $dto): array
    {
        $id = $dto->id;
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop')->where('id', $id)->first();

        $dsSv = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'thechat', 'quocphong', 'ngoaingu', 'tinhoc')
            ->where('lopsh_id', $id)
            ->whereNotIn('type', [2, 4, 5, 6])
            ->orderBy('masv')
            ->get()
            ->toArray();

        return compact('dsSv', 'lopsh');
    }

    /**
     * Save certificate info for a student
     */
    public function saveChungChi(CertificateUpdateDTO $dto): void
    {
        $fieldMap = [
            1 => 'thechat',
            2 => 'quocphong',
            3 => 'ngoaingu',
            4 => 'tinhoc',
        ];

        if (isset($fieldMap[$dto->loai])) {
            DB::table('table_sinhvien')
                ->where('masv', $dto->masv)
                ->update([$fieldMap[$dto->loai] => $dto->thongtin]);
        }
    }

    /**
     * Check credit summary for a class (graduation credit check)
     */
    public function getCheckTC(GraduationQueryDTO $dto): array
    {
        $id = $dto->id;
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')->where('id', $id)->first();

        $ds = DB::select('select a.masv,a.hodem,a.ten,count(hpid) as sl,a.type,
            SUM(IF(khoikienthuc=5 and tuchon=0,sotc,0)) bbcs,
            SUM(IF(khoikienthuc=5 and (tuchon=2 or tuchon=1),sotc,0)) tchoncs,
            SUM(IF(khoikienthuc=1,sotc,0)) batbuoc,
            SUM(IF(khoikienthuc=6 and tuchon=0,sotc,0)) bbcn,
            SUM(IF(khoikienthuc=6 and (tuchon=2 or tuchon=1),sotc,0)) tchoncn,
            SUM(IF(khoikienthuc=3,sotc,0)) datn,
            SUM(IF(lanhoc=2,sotc,0)) tchoclai,
            ROUND(sum(t4*sotc)/sum(sotc),2) as diem4,
            ROUND(sum(t10*sotc)/sum(sotc),2) as diem10,
            sum(sotc) as sotctl,tc_batbuoc,tc_tuchoncosonganh,tc_tuchonchuyennganh,a.lopsh_id,tc_datn
            from (select dk.masv,sv.hodem,sv.ten,sv.lopsh_id,hp.id as hpid,sotc,khungct.khoikienthuc,tuchon,tenhocphan,lanhoc,
            Max(diemt10) as t10,MAX(diemt4) as t4,MIN(diemchu) as chu,sv.type,
            khung.batbuoc as tc_batbuoc,khung.tuchoncosonganh as tc_tuchoncosonganh,khung.tuchonchuyennganh as tc_tuchonchuyennganh,
            khung.datn as tc_datn
            from table_svlophocphan dk
            join table_hocphan hp on hp.id = dk.hocphan_id
            join table_sinhvien sv on sv.masv=dk.masv
            join table_khungchuongtrinh khung on khung.id_nganh = sv.nganh_id and khung.id_khoahoc = sv.khoahoc_id
            join table_khungchuongtrinh_hocphan khungct on khungct.id_khung = khung.id and dk.hocphan_id = khungct.id_hocphan
            where ishocvu=0
            and (dk.namhoc !=6 or dk.hocky !=1)
            and sv.type NOT IN (2,3,4,5,6) 
            and diemchu IN ("A","B","C","D") and sv.lopsh_id = ?
            GROUP BY masv,hp.id
            ORDER BY masv,tenhocphan,diemchu) a
            GROUP BY a.masv', [$id]);

        return compact('lopsh', 'ds');
    }

    /**
     * Update graduation table for a class
     */
    public function updateDS(GraduationQueryDTO $dto): void
    {
        $lopsh = $dto->lopsh;
        $ds = DB::select('select a.masv,a.hodem,a.ten,count(hpid) as sl,
            SUM(IF(khoikienthuc=5 and tuchon=0,sotc,0)) bbcs,
            SUM(IF(khoikienthuc=5 and tuchon=1,sotc,0)) tchoncs,
            SUM(IF(khoikienthuc=1,sotc,0)) batbuoc,
            SUM(IF(khoikienthuc=6 and tuchon=0,sotc,0)) bbcn,
            SUM(IF(khoikienthuc=6 and tuchon=1,sotc,0)) tchoncn,
            SUM(IF(khoikienthuc=3,sotc,0)) datn,
            SUM(IF(lanhoc=2,sotc,0)) tchoclai,
            ROUND(sum(t4*sotc)/sum(sotc),2) as diem4,
            ROUND(sum(t10*sotc)/sum(sotc),2) as diem10,
            sum(sotc) as sotctl,tc_batbuoc,tc_tuchoncosonganh,tc_tuchonchuyennganh,a.lopsh_id,tc_datn,khungchuongtrinhid
            from (select dk.masv,sv.hodem,sv.ten,sv.lopsh_id,hp.id as hpid,sotc,khungct.khoikienthuc,tuchon,tenhocphan,lanhoc,
            Max(diemt10) as t10,MAX(diemt4) as t4,MIN(diemchu) as chu,
            khung.batbuoc as tc_batbuoc,khung.tuchoncosonganh as tc_tuchoncosonganh,khung.tuchonchuyennganh as tc_tuchonchuyennganh,
            khung.datn as tc_datn,khung.id as khungchuongtrinhid
            from table_svlophocphan dk
            join table_hocphan hp on hp.id = dk.hocphan_id
            join table_sinhvien sv on sv.masv=dk.masv
            join table_khungchuongtrinh khung on khung.id_nganh = sv.nganh_id and khung.id_khoahoc = sv.khoahoc_id
            join table_khungchuongtrinh_hocphan khungct on khungct.id_khung = khung.id and dk.hocphan_id = khungct.id_hocphan
            where ishocvu=0
            and sv.type NOT IN (2,3,4,5,6) 
            and diemchu IN ("A","B","C","D") and sv.lopsh_id = ?
            GROUP BY masv,hp.id
            ORDER BY masv,tenhocphan,diemchu) a
            GROUP BY a.masv', [$lopsh]);

        foreach ($ds as $item) {
            DB::table('table_totnghiep')->insert([
                'masv' => $item->masv,
                'lopsh_id' => $item->lopsh_id,
                'sl' => $item->sl,
                'batbuoc' => $item->batbuoc,
                'bbcs' => $item->bbcs,
                'tccs' => $item->tchoncs,
                'bbcn' => $item->bbcn,
                'tccn' => $item->tchoncn,
                'datn' => $item->datn,
                'diem4' => $item->diem4,
                'diem10' => $item->diem10,
                'sotctl' => $item->sotctl,
                'khung_id' => $item->khungchuongtrinhid,
                'tchoclai' => $item->tchoclai,
            ]);
        }
    }

    /**
     * Get detailed credit check for a student
     */
    public function getCheckTCChiTiet(GraduationQueryDTO $dto): array
    {
        $masv = $dto->masv;
        $sv = Sinhvien::query()->select('*')->where('masv', $masv)->first();

        $chuongtrinh = DB::table('table_khungchuongtrinh')
            ->join('table_sinhvien', function ($join) {
                $join->on('table_khungchuongtrinh.id_nganh', '=', 'table_sinhvien.nganh_id');
                $join->on('table_khungchuongtrinh.id_khoahoc', '=', 'table_sinhvien.khoahoc_id');
            })
            ->where('masv', $masv)
            ->select('table_khungchuongtrinh.id')
            ->first();

        if (!$chuongtrinh) {
            return compact('sv');
        }

        $idkhung = $chuongtrinh->id;

        $ds = DB::select('select khung.khoikienthuc,khung.tuchon,a.*, khung.id_hocphan,hp.tenhocphan,hp.sotc from (
            select
                table_sinhvien.masv,
                table_sinhvien.hodem,
                table_sinhvien.ten,
                table_khungchuongtrinh.id as id_khung,
                table_hocphan.id as hp_id,
                table_hocphan.tenhocphan,
                Max( diemt10 ) AS t10,
                MAX( diemt4 ) AS t4,
                MIN( diemchu ) AS chu,
                table_khungchuongtrinh.batbuoc AS tc_batbuoc,
                table_khungchuongtrinh.tuchoncosonganh AS tc_tuchoncosonganh,
                table_khungchuongtrinh.tuchonchuyennganh AS tc_tuchonchuyennganh,
                table_svlophocphan.idlop
                from
                table_khungchuongtrinh
                INNER JOIN `table_sinhvien` ON `table_khungchuongtrinh`.`id_nganh` = `table_sinhvien`.`nganh_id` 
                                                AND `table_khungchuongtrinh`.`id_khoahoc` = `table_sinhvien`.`khoahoc_id`
                INNER JOIN `table_svlophocphan` ON `table_svlophocphan`.`masv` = `table_sinhvien`.`masv`
                INNER JOIN `table_hocphan` ON `table_hocphan`.`id` = `table_svlophocphan`.`hocphan_id` 
            WHERE
                `table_sinhvien`.`masv` = ? and table_svlophocphan.ishocvu=0
            GROUP BY `table_svlophocphan`.`hocphan_id`
            ORDER BY table_svlophocphan.namhoc,table_svlophocphan.hocky) a
            right join table_khungchuongtrinh_hocphan khung on khung.id_khung = a.id_khung and khung.id_hocphan = a.hp_id
            join table_hocphan hp on hp.id = khung.id_hocphan 
            where khung.id_khung = ?
            ORDER BY khoikienthuc,tuchon,hp.tenhocphan', [$masv, $idkhung]);

        return compact('sv', 'ds');
    }

    /**
     * Get transcript data for a student
     */
    public function getBangDiemSV(GraduationQueryDTO $dto): array
    {
        $masv = $dto->masv;
        $sinhvien = Sinhvien::query()->select('*')
            ->where('table_sinhvien.masv', $masv)
            ->join('table_khoahoc', 'khoahoc_id', 'table_khoahoc.id')
            ->join('table_lopsh', 'table_lopsh.id', 'lopsh_id')
            ->join('table_nganh', 'table_nganh.id', 'nganh_id')
            ->join('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', 'table_sinhvien.masv')
            ->first();

        $soluong = DB::select('select count(*) as total from (select
            *
        FROM
            table_svlophocphan
        WHERE
            table_svlophocphan.masv = ? 
            AND table_svlophocphan.ishocvu = 0 
        GROUP BY
            hocphan_id) as a', [$masv]);

        $sl = $soluong[0]->total ?? 0;

        $ds = DB::select('
                select
                    table_sinhvien.masv,
                    table_sinhvien.hodem,
                    table_sinhvien.ten,
                    table_khungchuongtrinh.id as id_khung,
                    table_hocphan.id as hp_id,
                    table_hocphan.tenhocphan,
                    Max( diemt10 ) AS diemt10,
                    MAX( diemt4 ) AS diemt4,
                    MIN( diemchu ) AS diemchu,
                    table_hocphan.soTC,
                    table_svlophocphan.idlop,
                    table_lophocphan.noidung_bangdiem,
                    table_hocphan.ghichu
                    from
                    table_khungchuongtrinh
                    INNER JOIN `table_sinhvien` ON `table_khungchuongtrinh`.`id_nganh` = `table_sinhvien`.`nganh_id` 
                                                    AND `table_khungchuongtrinh`.`id_khoahoc` = `table_sinhvien`.`khoahoc_id`
                    INNER JOIN `table_svlophocphan` ON `table_svlophocphan`.`masv` = `table_sinhvien`.`masv`
                    INNER JOIN `table_hocphan` ON `table_hocphan`.`id` = `table_svlophocphan`.`hocphan_id` 
                    INNER JOIN `table_lophocphan` ON `table_lophocphan`.`id` = `table_svlophocphan`.`idlop` 
                WHERE
                    `table_sinhvien`.`masv` = ? and table_svlophocphan.ishocvu=0 and table_svlophocphan.diemchu IN ("A","B","C","D")
                GROUP BY `table_svlophocphan`.`hocphan_id`
                ORDER BY table_svlophocphan.namhoc,table_svlophocphan.hocky', [$masv]);

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return compact('sinhvien', 'ds', 'sl', 'now');
    }
}

<?php

namespace App\Repository\DanhGiaChiTiet;

use App\Entity\DanhGiaChiTiet;
use App\Repository\BaseRepository;
use Illuminate\Support\Facades\DB;

class DanhGiaChiTiet_Repository extends BaseRepository implements DanhGiaChiTiet_RepositoryInterface
{
    public function getModel()
    {
        return DanhGiaChiTiet::class;
    }

    public function getDanhGiaSV($HocKy_Id, $MaSV)
    {
        return $this->model->where('HocKy_Id', $HocKy_Id)->where('MaSV', $MaSV)->first();
    }

    public function updateDanhGiaChiTiet($HocKy_Id, $MaSV, $update)
    {
        $update['HocKy_Id'] = $HocKy_Id;
        $update['MaSV'] = $MaSV;
        $diemDG = $this->model->where('HocKy_Id', $HocKy_Id)->where('MaSV', $MaSV)->first();

        if (!empty($diemDG)) {
            if ($diemDG->GiangVienDuyet) {
                abort(403);
            }
        }

        return $this->model->updateOrCreate(['HocKy_Id' => $HocKy_Id, 'MaSV' => $MaSV], $update);
    }

    public function getDiemSV($HocKy_Id, $MaSV)
    {
        return $this->model->where('HocKy_Id', $HocKy_Id)
            ->where('MaSV', $MaSV)->first();
    }

    public function find($id, $with = [])
    {
        $result = $this->model->with($with)->find($id);

        return $result;
    }

    public function thongKeTheoDot($LopHoc_Id, $HocKy_Id, $GV_Duyet)
    {
        $sqlGVDuyet = $GV_Duyet ? ' table_drl_danhgiachitiet.GiangVienDuyet IS TRUE AND ' : '  ';
        $hocKy = $HocKy_Id ? "table_drl_danhgiachitiet.HocKy_Id = {$HocKy_Id} AND" : ' ';
        $result = DB::select("
                    SELECT
                        cast(sum(xuatsac) as UNSIGNED) as xuatsac,
                        cast(sum(tot) as UNSIGNED) AS tot,
                        cast(sum(kha) as UNSIGNED) AS kha,
                        cast(sum(trungbinh) as UNSIGNED) AS trungbinh,
                        cast(sum(yeu) as UNSIGNED) AS yeu,
                        cast(sum(kem) as UNSIGNED) AS kem,
                        cast((sum(xuatsac) + sum(tot) + sum(kha) + sum(trungbinh) + sum(yeu) + sum(kem)) as UNSIGNED) AS total,
                        HocKy_Id
                    FROM (
                        SELECT
                            sum(if(table_drl_danhgiachitiet.TongSoDiem >= 90, 1, 0)) as xuatsac,
                            sum(if(table_drl_danhgiachitiet.TongSoDiem < 90 AND table_drl_danhgiachitiet.TongSoDiem >=80, 1, 0)) as tot,
                            sum(if(table_drl_danhgiachitiet.TongSoDiem < 80 AND table_drl_danhgiachitiet.TongSoDiem >=65, 1, 0)) as kha,
                            sum(if(table_drl_danhgiachitiet.TongSoDiem < 65 AND table_drl_danhgiachitiet.TongSoDiem >=50, 1, 0)) as trungbinh,
                            sum(if(table_drl_danhgiachitiet.TongSoDiem < 50 AND table_drl_danhgiachitiet.TongSoDiem >=35, 1, 0)) as yeu,
                            sum(if(table_drl_danhgiachitiet.TongSoDiem < 35, 1, 0)) as kem,
                            table_drl_danhgiachitiet.MaSV,
                            table_drl_danhgiachitiet.HocKy_Id
                        FROM table_drl_danhgiachitiet
                        JOIN table_sinhvien ON
                            table_sinhvien.lopsh_id = {$LopHoc_Id} AND
                            {$hocKy}
                            {$sqlGVDuyet}
                            table_sinhvien.masv = table_drl_danhgiachitiet.MaSV
                        GROUP BY table_drl_danhgiachitiet.HocKy_Id, table_drl_danhgiachitiet.MaSV
                    ) as thongke
                    GROUP BY thongke.HocKy_Id;
                   ");

        return collect($result);
    }
}

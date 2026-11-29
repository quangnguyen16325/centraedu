<?php

namespace App\Handler\KhaoThi;

use Illuminate\Support\Facades\DB;

class KhungChuongTrinhHandler
{
    public function getAllKhoa()
    {
        return DB::table('table_khoa')->get();
    }

    public function getKhoaById($idKhoa)
    {
        return DB::table('table_khoa')->where('id', $idKhoa)->first();
    }

    public function getNganhByKhoa($idKhoa)
    {
        return DB::table('table_khungchuongtrinh')
            ->join('table_khungchuongtrinh_htdaotao', 'table_khungchuongtrinh_htdaotao.id', 'table_khungchuongtrinh.id_htdaotao')
            ->join('table_khungchuongtrinh_trinhdo', 'table_khungchuongtrinh_trinhdo.id', 'table_khungchuongtrinh.id_trinhdo')
            ->select('*', 'table_khungchuongtrinh.id AS kid')
            ->where('id_khoa', $idKhoa)
            ->get();
    }
}

<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;

class ThietLapQuanHeHocPhanHandler extends BaseHandler
{
    public function getDataForThietLap(int $idKhung, int $idHocPhan): array
    {
        $hocphanthietlap = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_hocphan', $idHocPhan)
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->first();

        $allHocphanCungctdaotao = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->where('table_khungchuongtrinh_hocphan.id_hocphan', '!=', $idHocPhan)
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->get();

        $allHocphan = DB::table('table_hocphan')->where('soTC', '<>', '0')->get();

        return [
            'hocphanthietlap' => $hocphanthietlap,
            'all_hocphan' => $allHocphan,
            'all_hocphan_cungctdaotao' => $allHocphanCungctdaotao,
        ];
    }
}

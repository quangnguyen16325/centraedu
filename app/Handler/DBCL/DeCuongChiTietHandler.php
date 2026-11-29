<?php

namespace App\Handler\DBCL;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\decuongchitiet;
use App\Entity\chuandauramonhoc;
use App\DTO\DBCL\SyllabusDetailDTO;

class DeCuongChiTietHandler extends BaseHandler
{
    public function getThemDeCuongData()
    {
        $allCdrChung = DB::table('table_chuandaura_chung')->limit(3)->get();
        $allNganh = DB::table('table_nganh')->get();

        return [
            'all_cdr_chung' => $allCdrChung,
            'all_nganh' => $allNganh,
        ];
    }

    public function getEditDeCuongData($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)->first();

        $allNganh = DB::table('table_nganh')->get();

        $idGvdc1 = explode('_', $allDecuong->gv_daycung);
        $listGvdc = [];

        foreach ($idGvdc1 as $value) {
            $gv = DB::table('table_giangvien')->where('id', $value)->first();
            $child = [];
            $child['id_gv'] = $gv->id;
            $child['ten_gv'] = $gv->hodem . ' ' . $gv->ten;
            $listGvdc[] = $child;
        }

        $allCdrNganh = DB::table('table_chuandaura_chung')->where('id_nganh', $allDecuong->id_nganh)->get();
        $allChuandaura = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->distinct()->get();
        $allCdrChung = DB::table('table_chuandaura_chung')->get();

        return [
            'all_cdr_chung' => $allCdrChung,
            'all_decuong' => $allDecuong,
            'list_gvdc' => $listGvdc,
            'all_chuandaura' => $allChuandaura,
            'all_nganh' => $allNganh,
            'all_cdr_nganh' => $allCdrNganh,
        ];
    }

    public function getDanhSachDeCuong()
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->get();

        return $allDecuong;
    }

    public function createDeCuong(SyllabusDetailDTO $dto, $listCdr)
    {
        $deCuong = new decuongchitiet();
        $params = $dto->toArray();

        foreach ($params as $key => $value) {
            $deCuong->{$key} = $value;
        }

        $deCuong->save();

        $idDeCuong = $deCuong->id_decuong;

        foreach ($listCdr as $valueCdrMonhoc) {
            $chuandauraMonhoc = new chuandauramonhoc();
            $chuandauraMonhoc->id_cdr_chung = $valueCdrMonhoc[0];
            $chuandauraMonhoc->noi_dung = $valueCdrMonhoc[1];
            $chuandauraMonhoc->id_decuong = $idDeCuong;
            $chuandauraMonhoc->save();
        }

        return $idDeCuong;
    }

    public function updateDeCuong($idDecuong, SyllabusDetailDTO $dto, $listCdr)
    {
        $deCuong = decuongchitiet::query()->find($idDecuong);
        $params = $dto->toArray();

        foreach ($params as $key => $value) {
            $deCuong->{$key} = $value;
        }

        $deCuong->save();

        // Note: Replicating original logic which might have a bug. It uses find($idDecuong) rather than where.
        $delecdr = chuandauramonhoc::query()->find($idDecuong);

        if ($delecdr) {
            $delecdr->delete();
        }

        foreach ($listCdr as $valueCdrMonhoc) {
            $chuandauraMonhoc = new chuandauramonhoc();
            $chuandauraMonhoc->id_cdr_chung = $valueCdrMonhoc[0];
            $chuandauraMonhoc->noi_dung = $valueCdrMonhoc[1];
            $chuandauraMonhoc->id_decuong = $idDecuong;
            $chuandauraMonhoc->save();
        }
    }

    public function deleteDeCuong($idDecuong)
    {
        $deleteDc = decuongchitiet::query()->find($idDecuong);

        if ($deleteDc) {
            $deleteDc->delete();
        }

        $deleCdr = chuandauramonhoc::query()->find($idDecuong);

        if ($deleCdr) {
            $deleCdr->delete();
        }
    }

    public function getXemDeCuongData($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_decuongchitiet.khoaphutrach', 'table_khoa.id')
            ->join('table_nganh', 'table_decuongchitiet.id_nganh', 'table_nganh.id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)->first();

        $idGvdc1 = explode('_', $allDecuong->gv_daycung);
        $listGvdc = [];

        foreach ($idGvdc1 as $value) {
            $gv = DB::table('table_giangvien')->where('id', $value)->first();

            if ($gv) {
                $listGvdc[] = $gv->hodem . ' ' . $gv->ten;
            }
        }

        $allCdr = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->get();

        return [
            'all_decuong' => $allDecuong,
            'list_gvdc' => $listGvdc,
            'all_cdr' => $allCdr,
        ];
    }

    public function getDanhGiaHocPhanData($idDecuong)
    {
        $allCdr = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->get();
        $allTpdg = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();
        $allTpdgChild = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', '!=', 0)->get();

        return [
            'all_cdr' => $allCdr,
            'all_tpdg' => $allTpdg,
            'all_tpdg_child' => $allTpdgChild,
        ];
    }
}

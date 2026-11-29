<?php

namespace App\Handler\Admin;

use App\Entity\Giangvien;
use App\Entity\Khoahoc;
use App\Entity\Lopsinhhoat;
use App\Entity\Namhoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\DTO\Admin\ClassManagement\ClassCreationDTO;

class LopsinhhoatHandler
{
    public function getClassList()
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->join('table_namhoc_hocky', 'table_namhoc_hocky.id', '=', 'table_lopsh.namhoc')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->select('table_lopsh.id as lshid', 'table_giangvien.id', 'hodem', 'ten', 'chucdanh', 'tenlop', 'table_lopsh.email', 'khoahoc', 'nambatdau', 'namketthuc')
            ->distinct()
            ->where('table_lopsh.trangthai', 0)
            ->orderBy('table_lopsh.id', 'DESC')
            ->get()->toArray();
    }

    public function getAddClassData()
    {
        $dsGv = Giangvien::query()->select('*')->get()->toArray();
        $dsNamhoc = Namhoc::query()->select('*')->get()->toArray();
        $dsKhoahoc = Khoahoc::query()->select('*')->get()->toArray();

        $ds_khoahoc = $dsKhoahoc;
        $ds_namhoc = $dsNamhoc;

        return compact('dsGv', 'ds_namhoc', 'ds_khoahoc');
    }

    public function createClass(ClassCreationDTO $dto)
    {
        /** @var \App\Entity\Lopsinhhoat $lsh */
        $lsh = new Lopsinhhoat();
        $lsh->tenlop = $dto->tenlop;
        $lsh->gv_id = $dto->giangvien;
        $lsh->email = $dto->email;
        $lsh->khoahoc_id = $dto->khoahoc;
        $lsh->namhoc = $dto->namhoc;
        $lsh->save();
    }

    public function getEditClassData($id)
    {
        $lsh = DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->join('table_namhoc_hocky', 'table_namhoc_hocky.id', '=', 'table_lopsh.namhoc')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_lopsh.khoahoc_id')
            ->select('table_lopsh.id', 'table_giangvien.id', 'hodem', 'ten', 'chucdanh', 'tenlop', 'table_lopsh.email', 'khoahoc', 'nambatdau', 'namketthuc', 'gv_id', 'khoahoc_id', 'namhoc')
            ->where('table_lopsh.id', $id)->first();

        $dsGv = Giangvien::query()->select('*')->get()->toArray();
        $dsNamhoc = Namhoc::query()->select('*')->get()->toArray();
        $dsKhoahoc = Khoahoc::query()->select('*')->get()->toArray();

        $ds_khoahoc = $dsKhoahoc;
        $ds_namhoc = $dsNamhoc;

        return compact('id', 'lsh', 'dsGv', 'ds_namhoc', 'ds_khoahoc');
    }

    public function updateClass(ClassCreationDTO $dto, $id)
    {
        /** @var \App\Entity\Lopsinhhoat $lsh */
        $lsh = Lopsinhhoat::query()->findOrFail($id);
        $lsh->tenlop = $dto->tenlop;
        $lsh->gv_id = $dto->giangvien;
        $lsh->email = $dto->email;
        $lsh->khoahoc_id = $dto->khoahoc;
        $lsh->namhoc = $dto->namhoc;
        $lsh->save();
    }
}

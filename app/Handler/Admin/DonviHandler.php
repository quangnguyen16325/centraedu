<?php

namespace App\Handler\Admin;

use App\Entity\Donvi;
use App\Entity\Giangvien;
use App\DTO\Admin\Organization\DepartmentDTO;

class DonviHandler
{
    public function getAllDonVi()
    {
        return Donvi::query()->select('id', 'tendonvi', 'email', 'sdt', 'trangthai', 'is_tg')
            ->where('trangthai', 0)
            ->orderBy('is_tg')
            ->orderBy('tendonvi')
            ->get()
            ->toArray();
    }

    public function createDonVi(DepartmentDTO $dto)
    {
        $dv = new Donvi();
        $dv->tendonvi = $dto->tendonvi;
        $dv->sdt = $dto->sdt;
        $dv->email = $dto->email;
        $dv->is_tg = $dto->is_tg ? 1 : 0;
        $dv->save();

        return $dv;
    }

    public function getDonViById($id)
    {
        return Donvi::query()->findOrFail($id)->toArray();
    }

    public function updateDonVi($id, DepartmentDTO $dto)
    {
        $dv = Donvi::query()->findOrFail($id);
        $dv->tendonvi = $dto->tendonvi;
        $dv->sdt = $dto->sdt;
        $dv->email = $dto->email;
        $dv->is_tg = $dto->is_tg ? 1 : 0;
        $dv->save();

        return $dv;
    }

    public function deleteDonVi($id)
    {
        $dv = Donvi::query()->findOrFail($id);
        $dv->trangthai = 1;
        $dv->save();

        return $dv;
    }

    public function getStatistics($id)
    {
        return Giangvien::query()->where('donvi_id', $id)->get();
    }
}

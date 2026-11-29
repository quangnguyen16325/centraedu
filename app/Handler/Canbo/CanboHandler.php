<?php

namespace App\Handler\Canbo;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\Giangvien;
use App\Entity\Donvi;
use App\Service\GiangvienService;
use App\DTO\Canbo\StaffUpdateDTO;

class CanboHandler extends BaseHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    public function getGiangvienForAdmin($id)
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('table_giangvien.id', $id)
            ->select('table_giangvien.id', 'hodem', 'table_giangvien.scv', 'table_giangvien.scholar', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi', 'donvi_id')
            ->first();
    }

    public function getGiangvienByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    public function getGiangvienByUsername(string $username)
    {
        return $this->giangvienService->findByUsername($username);
    }

    public function getGiangvienDetailed($id)
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('table_giangvien.id', $id)
            ->select('table_giangvien.id', 'table_giangvien.scv', 'table_giangvien.scholar', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi', 'donvi_id')
            ->first();
    }

    public function getDanhSachDonvi(): array
    {
        return Donvi::query()->select('*')->get()->toArray();
    }

    public function findGiangvien($id)
    {
        return Giangvien::query()->find($id);
    }

    public function updateGiangvien($id, StaffUpdateDTO $dto): bool
    {
        /** @var \App\Entity\Giangvien $gv */
        $gv = Giangvien::query()->find($id);

        if (!$gv) {
            return false;
        }

        $gv->hodem = $dto->hodem;
        $gv->ten = $dto->ten;
        $gv->username = $dto->username;
        $gv->phone = $dto->phone;
        $gv->chucdanh = $dto->chucdanh;
        $gv->scv = $dto->scv;
        $gv->scholar = $dto->scholar;
        $gv->donvi_id = $dto->donvi;

        return $gv->save();
    }

    public function getDanhSachLienHe(): array
    {
        return Giangvien::query()->select('hodem', 'ten', 'phone', 'chucdanh', 'email', 'username', 'scv', 'scholar')
            ->orderByRaw("FIELD(chucdanh , 'ThS', 'TS', 'PGS.TS') DESC")
            ->where('email', '<>', '')
            ->where('phone', '<>', '')
            ->get()->toArray();
    }
}

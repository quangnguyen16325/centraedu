<?php

namespace App\Handler;

use App\Entity\Sinhvien;
use App\DTO\ThiGiuaKy\MidTermSearchDTO;

class ThiGiuaKyHandler
{
    /**
     * @param MidTermSearchDTO $dto
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchStudentsByNameAndGender(MidTermSearchDTO $dto)
    {
        return Sinhvien::query()->where('ten', 'LIKE', $dto->searchKey)
            ->where('gioitinh', $dto->gender)
            ->get();
    }
}

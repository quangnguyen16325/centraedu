<?php

namespace App\Service;

use App\Entity\Namhoc;

class NamhocService
{
    /**
     * Lấy năm học / học kỳ hiện hành (hienhanh = 1)
     */
    public function getCurrentTerm(): ?Namhoc
    {
        return Namhoc::query()->where('hienhanh', 1)->first();
    }

    /**
     * Tìm năm học theo ID
     */
    public function findById(int $id): ?Namhoc
    {
        return Namhoc::query()->find($id);
    }
}

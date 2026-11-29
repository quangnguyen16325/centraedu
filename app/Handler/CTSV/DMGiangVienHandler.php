<?php

namespace App\Handler\CTSV;

use App\Repository\GV\GV_Repository;

class DMGiangVienHandler
{
    public function __construct(
        private readonly GV_Repository $gvRepository
    ) {
    }

    /**
     * Get all teachers with their associated user accounts.
     *
     * @return mixed
     */
    public function getAllTeachersWithUser(): mixed
    {
        return $this->gvRepository->getAll('user');
    }
}

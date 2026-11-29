<?php

namespace App\Handler\CTSV;

use App\Repository\DM_LopHoc\DM_LopHoc_Repository;

class DMLopHocHandler
{
    public function __construct(
        private readonly DM_LopHoc_Repository $lopHocRepository
    ) {
    }

    /**
     * Get all homeroom classes.
     *
     * @return mixed
     */
    public function getAllClasses(): mixed
    {
        return $this->lopHocRepository->getAll();
    }
}

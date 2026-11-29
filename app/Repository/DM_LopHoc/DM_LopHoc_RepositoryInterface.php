<?php

namespace App\Repository\DM_LopHoc;

use App\Repository\RepositoryInterface;

interface DM_LopHoc_RepositoryInterface extends RepositoryInterface
{
    public function getLopHocOfGV($idGV);
}

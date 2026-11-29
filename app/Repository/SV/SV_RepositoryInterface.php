<?php

namespace App\Repository\SV;

use App\Repository\RepositoryInterface;

interface SV_RepositoryInterface extends RepositoryInterface
{
    public function findSVByIdOrMaSv($id, $with);
}

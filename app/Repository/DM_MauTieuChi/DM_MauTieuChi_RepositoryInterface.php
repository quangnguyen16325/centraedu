<?php

namespace App\Repository\DM_MauTieuChi;

use App\Repository\RepositoryInterface;

interface DM_MauTieuChi_RepositoryInterface extends RepositoryInterface
{
    public function getTieuChiChiTietOfMau($idMau);
}

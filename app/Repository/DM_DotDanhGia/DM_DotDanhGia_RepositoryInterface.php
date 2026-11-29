<?php

namespace App\Repository\DM_DotDanhGia;

use App\Repository\RepositoryInterface;

interface DM_DotDanhGia_RepositoryInterface extends RepositoryInterface
{
    public function getDSDanhGiaByLopAndHocKy($idLop, $idHocKy);

    public function updateHienHanh($id);

    public function getHienHanh();
}

<?php

namespace App\Repository\DanhGiaChiTiet;

use App\Repository\RepositoryInterface;

interface DanhGiaChiTiet_RepositoryInterface extends RepositoryInterface
{
    public function getDanhGiaSV($HocKy_Id, $MaSV);

    public function updateDanhGiaChiTiet($HocKy_Id, $MaSV, $update);

    public function getDiemSV($HocKy_Id, $MaSV);

    public function thongKeTheoDot($LopHoc_Id, $HocKy_Id, $GV_Duyet);
}

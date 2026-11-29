<?php

namespace App\Service;

use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;

class ExcelService
{
    private $danhGiaChiTietRepository;
    private $dotDanhGiaRepository;

    public function __construct(
        DanhGiaChiTiet_Repository $danhGiaChiTietRepository,
        DM_DotDanhGia_Repository $dotdanhGiaRepository
    ) {
        $this->danhGiaChiTietRepository = $danhGiaChiTietRepository;
        $this->dotDanhGiaRepository = $dotdanhGiaRepository;
    }

    public function baoCaoExcelTheoLop($lop, $dotDanhGia, $gvDuyet)
    {
        $thongke = $this->danhGiaChiTietRepository->thongKeTheoDot($lop->id, $dotDanhGia->id, $gvDuyet)->first();
        $sinhViens = $this->dotDanhGiaRepository->getDSDanhGiaByLopAndHocKy($lop->id, $dotDanhGia->id);
        //$sinhViens = collect($sinhViens);
        $danhGias = [];

        foreach ($sinhViens as $index => $sv) {
            $daDanhGia = !empty($sv->danhGia['GiangVienDuyet']) && $sv->danhGia['GiangVienDuyet'] ? true : false;
            //return $daDanhGia;
            if ($gvDuyet && !$daDanhGia) {
                continue;
            }
            $newSv = [
                'index' => $index + 1,
                'hodem' => $sv->hodem,
                'ten' => $sv->ten,
                'masv' => $sv->masv,
                'diem' => $sv->danhGia['TongSoDiem'],
                //$this->diemToXepLoai($sv->danhGia["TongSoDiem"] ? $sv->danhGia["TongSoDiem"] : -1),
                'ghichu' => $sv->danhGia['GhiChu'] ? $sv->danhGia['GhiChu'] : '',
            ];
            array_push($danhGias, $newSv);
        }

        return $danhGias;
    }

    public static function diemToXepLoai($diem)
    {
        if ($diem >= 90) {
            return 'Xuất sắc';
        }

        if ($diem >= 80) {
            return 'Tốt';
        }

        if ($diem >= 65) {
            return 'Khá';
        }

        if ($diem >= 50) {
            return 'Trung bình';
        }

        if ($diem >= 35) {
            return 'Yếu';
        }

        if ($diem >= 0) {
            return 'Kém';
        }

        return '';
    }
}

<?php

namespace App\Handler\CTSV;

use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_LopHoc\DM_LopHoc_Repository;
use App\Service\ExcelService;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

class CTSVCommonHandler
{
    public function __construct(
        private readonly DM_DotDanhGia_Repository $dotDanhGiaRepository,
        private readonly DM_LopHoc_Repository $lopHocRepository,
        private readonly DanhGiaChiTiet_Repository $danhGiaChiTietRepository,
        private readonly ExcelService $excelService
    ) {
    }

    /**
     * Get class evaluation statistics for an evaluation period.
     *
     * @param mixed $lop
     * @param mixed $dotDanhGiaFlag
     * @param bool $gvDuyet
     *
     * @return mixed
     */
    public function getThongKeTheoLop(mixed $lop, mixed $dotDanhGiaFlag, bool $gvDuyet): mixed
    {
        $hocKyId = $dotDanhGiaFlag ? $this->dotDanhGiaRepository->getHienHanh()->id : 1;

        return $this->danhGiaChiTietRepository->thongKeTheoDot($lop, $hocKyId, $gvDuyet)->first();
    }

    /**
     * Build class Excel conduct report payload.
     *
     * @param mixed $lopHocId
     * @param mixed $dotDanhGiaFlag
     * @param bool $gvDuyet
     *
     * @return mixed
     */
    public function getBaoCaoExcelTheoLop(mixed $lopHocId, mixed $dotDanhGiaFlag, bool $gvDuyet): mixed
    {
        $dotDanhGiaId = $dotDanhGiaFlag ? $this->dotDanhGiaRepository->getHienHanh()->id : 1;
        $lop = $this->lopHocRepository->find($lopHocId, ['GV']);

        if (empty($lop)) {
            abort(404, 'Không tìm thấy lớp học');
        }

        $dotDanhGia = $this->dotDanhGiaRepository->find($dotDanhGiaId);

        if (empty($dotDanhGia)) {
            abort(404, 'Không tìm thấy đợt đánh giá');
        }

        return $this->excelService->baoCaoExcelTheoLop($lop, $dotDanhGia, $gvDuyet);
    }

    /**
     * Get all roles.
     *
     * @return Collection
     */
    public function getAllRoles(): Collection
    {
        /* @phpstan-ignore-next-line */
        return Role::all();
    }
}

<?php

namespace App\Handler\CTSV;

use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;
use App\Service\DanhGiaService;
use App\Service\DTAPIService;
use App\Service\TieuChiService;

class DiemRenLuyenHandler
{
    public function __construct(
        private readonly DM_MauTieuChi_Repository $mauTieuChiRepository,
        private readonly DM_DotDanhGia_Repository $dotDanhGiaRepository,
        private readonly DanhGiaService $danhGiaService,
        private readonly DTAPIService $daotaoAPI,
        private readonly TieuChiService $tieuChiService,
        private readonly DanhGiaChiTiet_Repository $danhGiaChiTietRepository
    ) {
    }

    /**
     * Get conduct score list for a class in the active evaluation period.
     *
     * @param mixed $lop
     *
     * @return array
     */
    public function getDanhSachDiemRenLuyenLop(mixed $lop): array
    {
        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia) || empty($dotDanhGia->hocKy)) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        return $this->dotDanhGiaRepository->getDSDanhGiaByLopAndHocKy($lop, $dotDanhGia->id);
    }

    /**
     * Get detailed conduct evaluation data for one student record.
     *
     * @param mixed $id
     *
     * @return array
     */
    public function getDanhGiaSinhVien(mixed $id): array
    {
        $diem = $this->danhGiaChiTietRepository->find($id, ['dotDanhGia', 'sinhVien']);

        if (empty($diem)) {
            abort(404, 'Không tìm thấy bản ghi đánh giá của sinh viên');
        }

        $tieuChiCT = $this->mauTieuChiRepository->getTieuChiChiTietOfMau($diem->dotDanhGia->MauTieuChi_Id);
        $diemHocTap = $this->daotaoAPI->getDiemSV(
            $diem->dotDanhGia->idDaoTao,
            $diem->dotDanhGia->TenHocKy,
            $diem->sinhVien->MaSV
        );
        $newTieuChi = $this->danhGiaService->mergeTieuChiAndDanhGia(
            $tieuChiCT,
            $diem,
            $this->tieuChiService->diemHocTap($diemHocTap)
        );

        return [
            'hocKy' => $diem->dotDanhGia,
            'tieuChi' => $newTieuChi,
            'sinhVien' => $diem->sinhVien,
            'danhGia' => $diem,
        ];
    }
}

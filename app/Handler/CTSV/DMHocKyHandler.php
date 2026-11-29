<?php

namespace App\Handler\CTSV;

use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;

class DMHocKyHandler
{
    public function __construct(
        private readonly DM_DotDanhGia_Repository $dotDanhGiaRepository,
        private readonly DM_MauTieuChi_Repository $mauTieuChiRepository
    ) {
    }

    /**
     * Get all evaluation periods with templates and semesters.
     *
     * @return mixed
     */
    public function getAllDotDanhGia(): mixed
    {
        $hocKys = $this->dotDanhGiaRepository->getAll(['mauTieuChi', 'hocKy'], 'HocKy_Id desc');

        return json_decode($hocKys);
    }

    /**
     * Toggle lock status of an evaluation period.
     *
     * @param mixed $id
     *
     * @return void
     */
    public function toggleKhoa(mixed $id): void
    {
        $dotDanhGia = $this->dotDanhGiaRepository->find($id);

        if (empty($dotDanhGia)) {
            abort(404, 'Không tồn tại');
        }

        $this->dotDanhGiaRepository->update($id, [
            'Khoa' => $dotDanhGia->Khoa ? 0 : 1,
        ]);
    }

    /**
     * Get academic semester list.
     *
     * @return mixed
     */
    public function getHocKyList(): mixed
    {
        return $this->dotDanhGiaRepository->getHocKyList();
    }

    /**
     * Create a new evaluation period.
     *
     * @param array $attributes
     *
     * @return mixed
     */
    public function createDotDanhGia(array $attributes): mixed
    {
        $dotDanhGia = $this->dotDanhGiaRepository->create($attributes);

        return json_decode($dotDanhGia);
    }

    /**
     * Sync semesters when supported by repository.
     *
     * @return void
     */
    public function syncHocKy(): void
    {
        if (method_exists($this->dotDanhGiaRepository, 'syncHocKy')) {
            $this->dotDanhGiaRepository->syncHocKy();
        }
    }

    /**
     * Update template assignment on an evaluation period.
     *
     * @param mixed $id
     * @param mixed $requestedMauTieuChiId
     *
     * @return mixed
     */
    public function updateDotDanhGia(mixed $id, mixed $requestedMauTieuChiId): mixed
    {
        $hocKy = $this->dotDanhGiaRepository->find($id);

        if (empty($hocKy)) {
            abort(404, 'Không tìm thấy học kỹ');
        }

        $mauTieuChiId = $requestedMauTieuChiId ? $hocKy->MauTieuChi_Id : 1;
        $mauTieuChi = $this->mauTieuChiRepository->find($mauTieuChiId);

        if (empty($mauTieuChi)) {
            abort(404, 'Không tìm thấy mẫu tiêu chí');
        }

        if (!$mauTieuChi->PhatHanh) {
            abort(403, 'Mẫu tiêu chí chưa được phát hành');
        }

        return $this->dotDanhGiaRepository->update($id, [
            'MauTieuChi_Id' => $mauTieuChiId,
        ]);
    }

    /**
     * Mark an evaluation period as active.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function updateHienHanh(mixed $id): mixed
    {
        $hocKy = $this->dotDanhGiaRepository->find($id);

        if (empty($hocKy)) {
            abort(404, 'Không tìm thấy học kỹ');
        }

        return $this->dotDanhGiaRepository->updateHienHanh($id);
    }
}

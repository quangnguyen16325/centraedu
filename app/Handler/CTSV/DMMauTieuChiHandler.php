<?php

namespace App\Handler\CTSV;

use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;
use App\Service\TieuChiService;
use Illuminate\Support\Str;
use Throwable;

class DMMauTieuChiHandler
{
    public function __construct(
        private readonly TieuChiService $tieuChiService,
        private readonly DM_MauTieuChi_Repository $mauTieuChiRepository
    ) {
    }

    /**
     * Get all criteria templates ordered by latest creation date.
     *
     * @return mixed
     */
    public function getAllTemplates(): mixed
    {
        $mauTieuChi = $this->mauTieuChiRepository->getAll([], 'created_at DESC');

        return json_decode($mauTieuChi);
    }

    /**
     * Create a new criteria template.
     *
     * @param string $tenMauTieuChi
     * @param mixed $tongSoDiem
     *
     * @return mixed
     */
    public function createTemplate(string $tenMauTieuChi, mixed $tongSoDiem): mixed
    {
        $mauTieuChi = $this->mauTieuChiRepository->create([
            'TenMauTieuChi' => $tenMauTieuChi,
            'TenKhongDau' => Str::slug($tenMauTieuChi, ' '),
            'TongSoDiem' => $tongSoDiem,
            'PhatHanh' => false,
        ]);

        return json_decode($mauTieuChi);
    }

    /**
     * Find one criteria template or abort with 404.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function getTemplateById(mixed $id): mixed
    {
        try {
            $mauTieuChi = $this->mauTieuChiRepository->findOrFail($id);
        } catch (Throwable $th) {
            abort(404, 'Không tìm thấy mẫu tiêu chí');
        }

        return json_decode($mauTieuChi);
    }

    /**
     * Update a criteria template respecting publish lock rules.
     *
     * @param mixed $id
     * @param string $tenMauTieuChi
     * @param mixed $tongSoDiemInput
     * @param mixed $phatHanhInput
     *
     * @return mixed
     */
    public function updateTemplate(
        mixed $id,
        string $tenMauTieuChi,
        mixed $tongSoDiemInput,
        mixed $phatHanhInput
    ): mixed {
        try {
            $mauTieuChi = $this->mauTieuChiRepository->findOrFail($id);
        } catch (Throwable $th) {
            abort(404, 'Không tìm thấy mẫu tiêu chí');
        }

        $phatHanh = empty($phatHanhInput) ? false : $phatHanhInput;
        $tongSoDiem = $tongSoDiemInput;

        if (
            true == $mauTieuChi->PhatHanh
            && ($phatHanh != $mauTieuChi->PhatHanh
                || $tongSoDiemInput != $mauTieuChi->TongSoDiem)
        ) {
            abort(403, 'Mẫu danh mục đã được phát hành, không thể chỉnh sửa');
        }

        if ($mauTieuChi->PhatHanh) {
            $tongSoDiem = $mauTieuChi->TongSoDiem;
        }

        $this->mauTieuChiRepository->update($id, [
            'TenMauTieuChi' => $tenMauTieuChi,
            'TenKhongDau' => Str::slug($tenMauTieuChi),
            'TongSoDiem' => $tongSoDiem,
            'PhatHanh' => $phatHanh,
        ]);

        $mauTieuChi->save();

        return json_decode($mauTieuChi);
    }

    /**
     * Delete a criteria template and return status tuple.
     *
     * @param mixed $id
     *
     * @return array
     */
    public function deleteTemplate(mixed $id): array
    {
        return $this->mauTieuChiRepository->delete($id);
    }

    /**
     * Update detailed criteria tree for an unpublished template.
     *
     * @param mixed $idMauTieuChi
     * @param mixed $tree
     * @param mixed $diemHocTap
     *
     * @return mixed
     */
    public function updateChiTiet(mixed $idMauTieuChi, mixed $tree, mixed $diemHocTap): mixed
    {
        try {
            $mauTieuChi = $this->mauTieuChiRepository->findOrFail($idMauTieuChi);
        } catch (Throwable $th) {
            abort(404, 'Không tìm thấy mẫu tiêu chí');
        }

        if ($mauTieuChi->PhatHanh) {
            abort(403, 'Mẫu tiêu chí đang được sử dụng, không được sửa');
        }

        return $this->tieuChiService->updateTree($tree, $mauTieuChi->id, $diemHocTap);
    }

    /**
     * Get detailed criteria nodes for a template.
     *
     * @param mixed $idMauTieuChi
     *
     * @return mixed
     */
    public function getTieuChiChiTiet(mixed $idMauTieuChi): mixed
    {
        try {
            $this->mauTieuChiRepository->findOrFail($idMauTieuChi);
        } catch (Throwable $th) {
            abort(404, 'Không tìm thấy mẫu tiêu chí');
        }

        return $this->mauTieuChiRepository->getTieuChiChiTietOfMau($idMauTieuChi);
    }
}

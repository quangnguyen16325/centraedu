<?php

namespace App\Service;

use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;

class DanhGiaService
{
    private $danhGiaChiTiet_Repository;

    public function __construct(
        DanhGiaChiTiet_Repository $danhGiaChiTietRepository
    ) {
        $this->danhGiaChiTiet_Repository = $danhGiaChiTietRepository;
    }

    public function saveNhanXet($id, $text, $rule)
    {
        if (empty($rule)) {
            return;
        }

        return $this->danhGiaChiTiet_Repository->update($id, [$rule => $text]);
    }

    public function saveDuyet($id, $rule)
    {
        if (empty($rule)) {
            return;
        }

        return $this->danhGiaChiTiet_Repository->update($id, [$rule => true]);
    }

    public function saveBoDuyet($id, $rule)
    {
        if (empty($rule)) {
            return;
        }

        return $this->danhGiaChiTiet_Repository->update($id, [$rule => false]);
    }

    /**
     * @param array $input
     * @param array<object{id: int, parent_id: int|null, SoDiem: float, isDiemHocTap: bool}> $tieuChi
     * @param float $diemHocTap
     * @return array
     */
    public function validateDanhGia($input, $tieuChi, $diemHocTap = 0)
    {
        $key = array_keys((array)$input);
        $total = 0;
        $errors = [];

        foreach ($input as $k => $val) {
            $check = true;

            foreach ($tieuChi as $t) {
                if (empty($t->parent_id)) {
                    continue;
                }
                $diemIn = !empty($input[$k]) ? $input[$k] : 0;

                if (0 != $t->SoDiem && $t->id == $k && $diemIn > $t->SoDiem) {
                    $check = false;
                    break;
                }
            }

            if (!$check) {
                array_push($errors, $k);
            }
        }

        /** @var \Illuminate\Support\Collection<int, object{id: int, parent_id: int|null, SoDiem: float, isDiemHocTap: bool}> $tieuChiFilter */
        $tieuChiFilter = collect($tieuChi)->reject(function ($t, $key) {
            return empty($t->parent_id) || 0 == $t->SoDiem;
        });
        $tieuChiIds = $tieuChiFilter->map(function ($item, $key) {
            return $item->id;
        })->all();
        $newInput = [];

        foreach ($tieuChiIds as $id) {
            $newInput[$id] = $input[$id];
        }

        if (0 == count($errors)) {
            $total = $tieuChiFilter->reduce(function ($prev, $t) use ($newInput, $diemHocTap) {
                if ($t->isDiemHocTap) {
                    return $diemHocTap + $prev;
                }

                return $prev + (empty($newInput[$t->id]) ? 0 : $newInput[$t->id]);
            }, 0);
        }
        $idDiemHocTap = collect($tieuChi)->where('isDiemHocTap', true)->first()->id;
        $newInput[$idDiemHocTap] = $diemHocTap;

        return [0 == count($errors), $errors, $total, $newInput];
    }

    public function mergeTieuChiAndDanhGia($tieuChi, $danhGia, $diemHocTap = 0)
    {
        if (empty($danhGia)) {
            $danhGia = (object)[
                'SinhVienDanhGia' => '',
                'CanBoLopDanhGia' => '',
            ];
        }
        $danhGia->SinhVienDanhGia = (json_decode($danhGia->SinhVienDanhGia, true) ?: []);
        $danhGia->CanBoLopDanhGia = (json_decode($danhGia->CanBoLopDanhGia, true) ?: []);

        for ($i = 0; $i < count($tieuChi); $i++) {
            $this->deepTree($tieuChi[$i], $danhGia, $diemHocTap);
        }

        return $tieuChi;
    }

    private function deepTree($tieuChi, $danhGia, $diemHocTap = 0)
    {
        $id = $tieuChi->id;
        $tieuChi->SoDiemSV = empty($danhGia->SinhVienDanhGia[$id]) ? 0 : $danhGia->SinhVienDanhGia[$id];
        $tieuChi->SoDiemCBL = empty($danhGia->CanBoLopDanhGia[$id]) ? 0 : $danhGia->CanBoLopDanhGia[$id];

        if (1 == $tieuChi->isDiemHocTap) {
            $tieuChi->SoDiemSV = $diemHocTap;
            $tieuChi->SoDiemCBL = $diemHocTap;
        }

        if (!empty($tieuChi->children)) {
            for ($i = 0; $i < count($tieuChi->children); $i++) {
                $this->deepTree($tieuChi->children[$i], $danhGia, $diemHocTap);
            }
        }

        return;
    }
}

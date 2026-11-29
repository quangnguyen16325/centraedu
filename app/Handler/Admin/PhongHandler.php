<?php

namespace App\Handler\Admin;

use App\Entity\Phong;
use App\Entity\PhongLoai;
use Illuminate\Support\Facades\DB;

class PhongHandler
{
    /**
     * Get all rooms with their type
     */
    public function getAll(): array
    {
        $phongs = Phong::query()
            ->leftJoin('table_phong_loai', 'table_phong.loai', '=', 'table_phong_loai.id')
            ->select('table_phong.*', 'table_phong_loai.mota as loai_mota', 'table_phong_loai.is_phong_lab')
            ->orderBy('table_phong.tenphong')
            ->get();

        $loaiPhongs = PhongLoai::query()->orderBy('id')->get();

        return compact('phongs', 'loaiPhongs');
    }

    /**
     * Get room by ID
     */
    public function getById(int $id): ?Phong
    {
        return Phong::query()->find($id);
    }

    /**
     * Store a new room
     */
    public function store(array $data): Phong
    {
        // Sync loaiphong text from loai ID
        if (isset($data['loai']) && $data['loai']) {
            $loai = PhongLoai::find($data['loai']);
            $data['loaiphong'] = $loai ? $loai->mota : '';
        }

        return Phong::create($data);
    }

    /**
     * Update a room
     */
    public function update(int $id, array $data): bool
    {
        $phong = Phong::findOrFail($id);

        // Sync loaiphong text from loai ID
        if (isset($data['loai']) && $data['loai']) {
            $loai = PhongLoai::find($data['loai']);
            $data['loaiphong'] = $loai ? $loai->mota : '';
        }

        return $phong->update($data);
    }

    /**
     * Delete a room
     */
    public function destroy(int $id): bool
    {
        return Phong::destroy($id) > 0;
    }

    /**
     * Get all room types
     */
    public function getLoaiPhongList()
    {
        return PhongLoai::query()->orderBy('id')->get();
    }

    /**
     * Store a new room type
     */
    public function storeLoaiPhong(array $data): PhongLoai
    {
        return PhongLoai::create($data);
    }
}

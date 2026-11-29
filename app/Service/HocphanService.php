<?php

namespace App\Service;

use App\Entity\Hocphan;

class HocphanService
{
    /**
     * Tìm học phần theo ID
     */
    public function findById(int $id): ?Hocphan
    {
        return Hocphan::query()->find($id);
    }

    /**
     * Tìm học phần theo ID với các field tùy chọn
     */
    public function findByIdFields(int $id, array $fields): ?Hocphan
    {
        return Hocphan::query()->select($fields)->where('id', $id)->first();
    }

    /**
     * Đếm học phần theo mã học phần
     */
    public function countByMahocphan(string $mahocphan): int
    {
        return Hocphan::query()->select('*')->where('mahocphan', strtolower($mahocphan))->count();
    }

    /**
     * Lấy số tín chỉ của học phần
     */
    public function getSoTC(int $id): ?int
    {
        $hp = Hocphan::query()->select('sotc')->where('id', $id)->first();

        return $hp ? (int)$hp->sotc : null;
    }

    /**
     * Lấy danh sách tất cả học phần
     */
    public function getAll(array $fields = ['id', 'tenhocphan', 'sotc']): array
    {
        return Hocphan::query()->select($fields)->get()->toArray();
    }
}

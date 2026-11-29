<?php

namespace App\Service;

use App\Entity\Lophocphan;

class LophocphanService
{
    /** @var array<string> Default fields cho lookup cơ bản */
    private const DEFAULT_FIELDS = ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'trangthai'];

    /**
     * Tìm lớp học phần theo ID
     */
    public function findById(int $id, array $fields = self::DEFAULT_FIELDS): ?Lophocphan
    {
        return Lophocphan::query()->select($fields)->where('id', $id)->first();
    }

    /**
     * Tìm lớp học phần theo id học phần, năm học, học kỳ
     */
    public function findByHocphan(int $hocphanId, int $namhoc, int $hocky, array $fields = self::DEFAULT_FIELDS): ?Lophocphan
    {
        return Lophocphan::query()->select($fields)
            ->where('id_hocphan', $hocphanId)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->first();
    }
}

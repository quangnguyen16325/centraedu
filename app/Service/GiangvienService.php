<?php

namespace App\Service;

use App\Entity\Giangvien;

class GiangvienService
{
    /** @var array<string> Default fields cho lookup cơ bản */
    private const DEFAULT_FIELDS = ['id', 'hodem', 'ten'];

    /**
     * Tìm giảng viên theo email
     */
    public function findByEmail(?string $email, array $fields = self::DEFAULT_FIELDS): ?Giangvien
    {
        if ($email === null) {
            return null;
        }

        return Giangvien::query()->select($fields)->where('email', $email)->first();
    }

    /**
     * Tìm giảng viên theo username
     */
    public function findByUsername(string $username, array $fields = self::DEFAULT_FIELDS): ?Giangvien
    {
        return Giangvien::query()->select($fields)->where('username', $username)->first();
    }

    /**
     * Tìm giảng viên theo ID
     */
    public function findById(int $id, array $fields = self::DEFAULT_FIELDS): ?Giangvien
    {
        return Giangvien::query()->select($fields)->where('id', $id)->first();
    }
}

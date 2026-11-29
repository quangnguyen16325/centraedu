<?php

namespace App\Service;

use App\Entity\Sinhvien;

class SinhvienService
{
    /** @var array<string> Default fields cho lookup cơ bản */
    private const DEFAULT_FIELDS = ['id', 'hodem', 'ten', 'masv'];

    /**
     * Tìm sinh viên theo email
     */
    public function findByEmail(?string $email, array $fields = self::DEFAULT_FIELDS): ?Sinhvien
    {
        if ($email === null) {
            return null;
        }

        return Sinhvien::query()->select($fields)->where('email', $email)->first();
    }

    /**
     * Tìm sinh viên theo mã SV
     */
    public function findByMasv(string $masv, array $fields = self::DEFAULT_FIELDS): ?Sinhvien
    {
        return Sinhvien::query()->select($fields)->where('masv', $masv)->first();
    }

    /**
     * Tìm sinh viên theo ID
     */
    public function findById(int $id, array $fields = self::DEFAULT_FIELDS): ?Sinhvien
    {
        return Sinhvien::query()->select($fields)->where('id', $id)->first();
    }
}

<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Entity\Sinhvien;
use App\Entity\SinhvienTamTru;

class HosoHandler
{
    /**
     * Create temporary residence record
     *
     * @param array $data
     * @return int
     */
    public function createTamTru($data)
    {
        return SinhvienTamTru::query()->insertGetId($data);
    }

    /**
     * Update student profile
     *
     * @param string $email
     * @param array $data
     * @return int
     */
    public function updateStudentProfile($email, $data)
    {
        // Assuming table_sinhvien doesn't have these fields directly if they are in values1 of controller?
        // Controller suahosoStore splits values:
        // values2 (diachi, thoigian, email) -> createTamTru (table_sinhvien_tamtru)
        // values1 (dienthoaigiadinh, avatar, ma_bhyt, dienthoai, facebook, tamtru_id) -> updateStudentProfile

        // Wait, updateStudentProfile in original handler updates 'table_sinhvien'.
        // But the fields in values1 (dienthoaigiadinh, ma_bhyt, facebook) usually belong to 'table_sinhvien_chitiet'.
        // Let's check the original handler again.
        // Original: DB::table('table_sinhvien')->where('email', $email)->update($data);

        // If 'table_sinhvien' really has these columns, then we use Sinhvien entity.
        // If they actully belong to 'table_sinhvien_chitiet', the original code might be WRONG or 'table_sinhvien' is denormalized.
        // Given existing code works, 'table_sinhvien' likely has these cols OR the user intends to move them?
        // But wait, getStudentProfileByEmail joins 'table_sinhvien_chitiet'.

        // Let's stick to exactly what the original handler did: update 'table_sinhvien'.
        return Sinhvien::query()->where('email', $email)->update($data);
    }

    /**
     * Get student profile with details
     *
     * @param string $email
     * @return object|null
     */
    public function getStudentProfileByEmail($email)
    {
        // Original:
        // return DB::table('table_sinhvien')
        //    ->where('table_sinhvien.email', $email)
        //    ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
        //    ->first();

        return Sinhvien::query()->where('table_sinhvien.email', $email)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->first();
    }

    /**
     * Get temporary residence by ID
     *
     * @param int $tamtruId
     * @return object|null
     */
    public function getTamTruById($tamtruId)
    {
        return SinhvienTamTru::query()->find($tamtruId);
    }
}

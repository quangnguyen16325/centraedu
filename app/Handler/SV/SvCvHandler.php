<?php

namespace App\Handler\SV;

use App\Entity\Sinhvien;
use App\Entity\SinhvienCV;

class SvCvHandler
{
    /**
     * Get student with details for CV
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentWithDetails($masv)
    {
        return Sinhvien::query()->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->where('table_sinhvien.masv', $masv)
            ->first();
    }

    /**
     * Get student with major for CV viewer
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentWithMajor($masv)
    {
        return Sinhvien::query()->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->where('table_sinhvien.masv', $masv)
            ->select('table_sinhvien.*', 'table_sinhvien_chitiet.*', 'table_nganh.tennganh')
            ->first();
    }

    /**
     * Insert student CV
     *
     * @param array $data
     * @return bool
     */
    public function insertCV($data)
    {
        return SinhvienCV::query()->insert($data);
    }

    /**
     * Get student CV
     *
     * @param string $masv
     * @return object|null
     */
    public function getCV($masv)
    {
        return SinhvienCV::query()->where('masv', $masv)->first();
    }
}

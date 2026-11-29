<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;

class CvHandler
{
    /**
     * Get CV data with student and major info
     *
     * @param string $masv
     * @return object|null
     */
    public function getCvWithStudentInfo($masv)
    {
        return DB::table('table_sinhvien_cv')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_sinhvien_cv.masv')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->where('table_sinhvien.masv', $masv)
            ->first();
    }
}

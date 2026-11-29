<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Service\SinhvienService;

class SvLyLichHandler
{
    private SinhvienService $sinhvienService;

    public function __construct(SinhvienService $sinhvienService)
    {
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Get basic student info
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentInfo($masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }

    /**
     * Get student details
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentDetails($masv)
    {
        $details = DB::table('table_sinhvien_chitiet')->where('masv', $masv)->first();
        if (null !== $details) {
            /** @var \stdClass $details */
            // Transform data as expected by the view
            if (!empty($details->thanhphangiadinh)) {
                $details->thanhphangiadinh = explode('|', $details->thanhphangiadinh);
            } else {
                $details->thanhphangiadinh = [];
            }

            switch ($details->doanthe) {
                case 0:
                    $details->doanthe_text = 'Không';
                    break;
                case 1:
                    $details->doanthe_text = 'Đoàn viên';
                    break;
                case 2:
                    $details->doanthe_text = 'Đảng viên';
                    break;
                default:
                    $details->doanthe_text = 'Không';
            }
        }
        return $details;
    }

    /**
     * Get student temporary residence with location details
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentTemporaryResidence($masv)
    {
        return DB::table('table_sinhvien_tamtru')
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->where('table_sinhvien_tamtru.hienhanh', '=', 1)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->first([
                'table_sinhvien_tamtru.id',
                'table_sinhvien_tamtru.masv',
                'table_sinhvien_tamtru.hocky',
                'table_sinhvien_tamtru.namhoc',
                'table_sinhvien_tamtru.sonha',
                'table_sinhvien_tamtru.thonto',
                'table_static_provinces.name as tinhthanh',
                'table_static_districts.name as quanhuyen',
                'table_static_wards.name as xaphuong',
                'table_sinhvien_tamtru.thoigianbatdau',
                'table_sinhvien_tamtru.tenchuho',
                'table_sinhvien_tamtru.sdtchuho',
                'table_sinhvien_tamtru.hienhanh',
                'table_sinhvien_tamtru.created_at',
            ]);
    }

    /**
     * Get basic student info by email
     *
     * @param string $email
     * @return object|null
     */
    public function getStudentBasicByEmail($email)
    {
        return $this->sinhvienService->findByEmail($email);
    }
}

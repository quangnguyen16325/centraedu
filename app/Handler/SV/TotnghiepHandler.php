<?php

namespace App\Handler\SV;

use App\Entity\Sinhvien;
use App\Service\SinhvienService;
use App\DTO\Admin\Graduation\GraduationQueryDTO;

class TotnghiepHandler
{
    private SinhvienService $sinhvienService;

    public function __construct(SinhvienService $sinhvienService)
    {
        $this->sinhvienService = $sinhvienService;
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

    /**
     * Get student certificates data.
     *
     * @param GraduationQueryDTO $dto
     *
     * @return array
     */
    public function getStudentCertificates(GraduationQueryDTO $dto)
    {
        $masv = $dto->masv;
        return Sinhvien::query()->select(
            'table_sinhvien.id',
            'table_sinhvien.hodem',
            'table_sinhvien.ten',
            'table_sinhvien.masv',
            'table_sinhvien.ngaysinh',
            'thechat',
            'quocphong',
            'ngoaingu',
            'tinhoc'
        )
            ->where('masv', $masv)
            ->whereNotIn('type', [2, 4, 5, 6])
            ->orderBy('masv')
            ->get()
            ->toArray();
    }
}

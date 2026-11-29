<?php

namespace App\Handler\SV;

use App\Entity\Sinhvien;
use App\Entity\NamhocHocky;
use App\Entity\SinhvienTamTru;
use App\Entity\Province;
use App\Entity\District;
use App\Entity\Ward;
use App\Service\SinhvienService;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;

class SvTamTruHandler
{
    private SinhvienService $sinhvienService;

    public function __construct(SinhvienService $sinhvienService)
    {
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Standardize academic year and semester retrieval with optional DTO overrides.
     *
     * @param AcademicContextDTO|null $dto
     * @return array ['id' => int, 'hocky' => int]
     */
    public function applySessionOverrides(?AcademicContextDTO $dto = null): array
    {
        $nhHienhanh = NamHocHelper::getPreferredNamHoc();
        $namhocId = $nhHienhanh->id ?? 1;
        $hocky = $nhHienhanh->hocky ?? 1;

        if ($dto) {
            if ($dto->academicYearId) {
                $namhocId = (int)$dto->academicYearId;
            }
            if ($dto->semester) {
                $hocky = (int)$dto->semester;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky];
    }

    /**
     * Get student with details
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
     * Get student by email
     *
     * @param string $email
     * @return \App\Entity\Sinhvien|null
     */
    public function getStudentByEmail($email)
    {
        return $this->sinhvienService->findByEmail($email);
    }

    /**
     * Get current semester
     *
     * @return NamhocHocky|null
     */
    public function getCurrentSemester()
    {
        return NamhocHocky::query()->where('hienhanh', '=', 1)->first();
    }

    /**
     * Get current temporary residence declaration
     *
     * @param string $masv
     * @param int $namhocId
     * @param int $hocky
     * @return SinhvienTamTru|null
     */
    public function getCurrentDeclaration($masv, $namhocId = null, $hocky = null)
    {
        if (null === $namhocId || null === $hocky) {
            $term = $this->applySessionOverrides();
            $namhocId = $term['id'];
            $hocky = $term['hocky'];
        }

        return SinhvienTamTru::query()->where(['masv' => $masv, 'namhoc' => $namhocId, 'hocky' => $hocky])
            ->first();
    }

    /**
     * Get temporary residence history with location details
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTemporaryResidenceHistory($masv)
    {
        return SinhvienTamTru::query()->join('table_namhoc_hocky', function ($join) {
            $join->on('table_sinhvien_tamtru.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_sinhvien_tamtru.hocky', '=', 'table_namhoc_hocky.hocky');
        })
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->select([
                'table_sinhvien_tamtru.id',
                'table_sinhvien_tamtru.hienhanh',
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
                'table_sinhvien_tamtru.trangthai',
                'table_sinhvien_tamtru.created_at',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
            ])
            ->get();
    }

    /**
     * Get temporary residence by ID and student
     *
     * @param string $masv
     * @param int $tamtruId
     * @return SinhvienTamTru|null
     */
    public function getTemporaryResidenceById($masv, $tamtruId)
    {
        return SinhvienTamTru::query()->where('masv', '=', $masv)
            ->where('id', '=', $tamtruId)
            ->first();
    }

    /**
     * Get latest temporary residence
     *
     * @param string $masv
     * @return SinhvienTamTru|null
     */
    public function getLatestTemporaryResidence($masv)
    {
        return SinhvienTamTru::query()->where('masv', '=', $masv)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Get all provinces
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getProvinces()
    {
        return Province::query()->orderBy('name')->get();
    }

    /**
     * Check and get temporary residence for deletion
     *
     * @param int $id
     * @param string $masv
     * @return SinhvienTamTru|null
     */
    public function getTemporaryResidenceForDeletion($id, $masv)
    {
        return SinhvienTamTru::query()->where('id', $id)->where('masv', $masv)->first();
    }

    /**
     * Delete temporary residence
     *
     * @param int $id
     * @return int
     */
    public function deleteTemporaryResidence($id)
    {
        return SinhvienTamTru::query()->where('id', $id)->delete();
    }

    /**
     * Disable all current temporary residences for student
     *
     * @param string $masv
     * @return int
     */
    public function disableCurrentResidences($masv)
    {
        return SinhvienTamTru::query()->where('masv', $masv)
            ->update(['hienhanh' => 0]);
    }

    /**
     * Insert new temporary residence
     *
     * @param array $data
     * @return bool
     */
    public function insertTemporaryResidence($data)
    {
        return SinhvienTamTru::query()->insert($data);
    }

    /**
     * Get districts by province
     *
     * @param int $provinceId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getDistrictsByProvince($provinceId)
    {
        return District::query()->where('province_id', $provinceId)->get();
    }

    /**
     * Get wards by district
     *
     * @param int $districtId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getWardsByDistrict($districtId)
    {
        return Ward::query()->where('district_id', $districtId)->get();
    }

    /**
     * Get current active residence
     *
     * @param string $masv
     * @return SinhvienTamTru|null
     */
    public function getCurrentActiveResidence($masv)
    {
        return SinhvienTamTru::query()->where('masv', $masv)->where('trangthai', 1)->first();
    }
}

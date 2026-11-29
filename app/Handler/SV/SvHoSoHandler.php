<?php

namespace App\Handler\SV;

use App\Entity\Sinhvien;
use App\Entity\SinhvienChiTiet;
use App\Entity\SinhvienTamTru;
use App\Entity\LogSinhvien;
use App\Entity\SinhvienKhenThuong;
use App\Entity\SinhvienKyLuat;
use App\Entity\DanhGiaRenLuyen;
use App\Service\NamhocService;
use App\Service\SinhvienService;
use Carbon\Carbon;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;

class SvHoSoHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Standardize academic year and semester retrieval.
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
     * Update student details
     *
     * @param string $masv
     * @param array $data
     * @return int
     */
    public function updateStudentDetails($masv, $data)
    {
        return SinhvienChiTiet::query()->where('masv', $masv)->update($data);
    }

    /**
     * Log student activity
     *
     * @param string $masv
     * @param int $logTypeId
     * @return bool
     */
    public function logStudentActivity($masv, $logTypeId)
    {
        return LogSinhvien::query()->insert([
            'masv' => $masv,
            'id_log_loai' => $logTypeId,
            'created_at' => Carbon::now(),
        ]);
    }

    /**
     * Get student with class and major info
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentWithClassAndMajor($masv)
    {
        return Sinhvien::query()->from('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->where('table_sinhvien.masv', '=', $masv)
            ->first();
    }

    /**
     * Get current semester
     *
     * @return object|null
     */
    public function getCurrentSemester()
    {
        return $this->namhocService->getCurrentTerm();
    }

    /**
     * Get student details
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentDetails($masv)
    {
        $details = SinhvienChiTiet::query()->where('masv', $masv)->first();
        if ($details) {
            /** @var \App\Entity\SinhvienChiTiet $details */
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
     * Get student temporary residences
     *
     * @param string $masv
     * @return \Illuminate\Support\Collection
     */
    public function getStudentTemporaryResidences($masv)
    {
        return SinhvienTamTru::query()->where('masv', '=', $masv)->get();
    }

    /**
     * Get student awards
     *
     * @param string $masv
     * @return \Illuminate\Support\Collection
     */
    public function getStudentAwards($masv)
    {
        return SinhvienKhenThuong::query()->join('table_namhoc_hocky', function ($join) {
            $join->on('table_sinhvien_khenthuong.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_sinhvien_khenthuong.hocky', '=', 'table_namhoc_hocky.hocky');
        })
            ->where('table_sinhvien_khenthuong.masv', $masv)
            ->where('table_sinhvien_khenthuong.trangthai', 1)
            ->get();
    }

    /**
     * Get student disciplines
     *
     * @param string $masv
     * @return \Illuminate\Support\Collection
     */
    public function getStudentDisciplines($masv)
    {
        return SinhvienKyLuat::query()->join('table_namhoc_hocky', function ($join) {
            $join->on('table_sinhvien_kyluat.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_sinhvien_kyluat.hocky', '=', 'table_namhoc_hocky.hocky');
        })
            ->where('table_sinhvien_kyluat.trangthai', 1)
            ->where('table_sinhvien_kyluat.masv', $masv)
            ->get();
    }

    /**
     * Get student temporary residence with location details
     *
     * @param string $masv
     * @return \Illuminate\Support\Collection
     */
    public function getStudentTemporaryResidenceWithLocation($masv)
    {
        return SinhvienTamTru::query()->join('table_namhoc_hocky', function ($join) {
            $join->on('table_sinhvien_tamtru.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_sinhvien_tamtru.hocky', '=', 'table_namhoc_hocky.hocky');
        })
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->where('table_sinhvien_tamtru.trangthai', '=', 1)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->get([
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
                'table_sinhvien_tamtru.trangthai',
                'table_sinhvien_tamtru.created_at',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
            ]);
    }

    /**
     * Get student activity logs
     *
     * @param string $masv
     * @return \Illuminate\Support\Collection
     */
    public function getStudentLogs($masv)
    {
        return LogSinhvien::query()->join('table_log_loai', 'table_log_sinhvien.id_log_loai', '=', 'table_log_loai.id')
            ->where('masv', $masv)
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    /**
     * Get student conduct ratings
     *
     * @param string $masv
     * @return \Illuminate\Support\Collection
     */
    public function getStudentConductRatings($masv)
    {
        return DanhGiaRenLuyen::query()->join('table_namhoc_hocky', function ($join) {
            $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
        })
            ->where('table_danhgiarenluyen.masv', $masv)
            ->get();
    }

    public function getStudentByEmail($email)
    {
        return $this->sinhvienService->findByEmail($email);
    }

    public function getStudentByMasv($masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }
}

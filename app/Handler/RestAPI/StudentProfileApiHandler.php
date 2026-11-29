<?php

namespace App\Handler\RestAPI;

use App\Entity\Hocvu;
use App\Entity\Sinhvien;
use App\Entity\Giangvien;
use App\Entity\Lopsinhhoat;
use App\Entity\SVlophocphan;
use App\Service\NamhocService;
use App\Service\SinhvienService;

class StudentProfileApiHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Get count of unpaid courses for a student in current semester
     *
     * @param string $masv
     * @param int $namhocId
     * @param int $hocky
     * @return int
     */
    public function getUnpaidCourseCount($masv, $namhocId, $hocky)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('trangthai', 0)
            ->count();
    }

    /**
     * Get count of paid courses for a student in current semester
     *
     * @param string $masv
     * @param int $namhocId
     * @param int $hocky
     * @return int
     */
    public function getPaidCourseCount($masv, $namhocId, $hocky)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('trangthai', 1)
            ->count();
    }

    /**
     * Get tuition payment status for a student
     *
     * @param string $masv
     * @param int $namhocId
     * @param int $hocky
     * @return array
     */
    public function getTuitionStatus($masv, $namhocId, $hocky)
    {
        $unpaidCount = $this->getUnpaidCourseCount($masv, $namhocId, $hocky);
        $paidCount = $this->getPaidCourseCount($masv, $namhocId, $hocky);

        if ($unpaidCount > 0) {
            return ['status' => 'Chưa đóng', 'class' => 'label-danger'];
        } elseif ($paidCount > 0) {
            return ['status' => 'Đã đóng', 'class' => 'label-success'];
        } else {
            return ['status' => 'Chưa đăng ký', 'class' => 'label-warning'];
        }
    }

    public function getLatestAcademicRecord($masv)
    {
        return Hocvu::query()->where('masv', $masv)
            ->orderBy('namhoc', 'desc')
            ->orderBy('hocky', 'desc')
            ->first();
    }

    public function getCurrentSemester()
    {
        return $this->namhocService->getCurrentTerm();
    }

    public function getStudentWithClassAndAdvisor($masv)
    {
        // Determine relationship: Sinhvien -> Lopsinhhoat -> Giangvien
        $sv = Sinhvien::query()->where('masv', $masv)->first();

        if (!$sv) {
            return null;
        }

        $lop = Lopsinhhoat::query()->find($sv->lopsh_id);
        $gv = ($lop instanceof Lopsinhhoat) ? Giangvien::query()->find($lop->gv_id) : null;

        return [
            'sv' => $sv,
            'lop' => $lop,
            'gv' => $gv,
        ];
    }
}

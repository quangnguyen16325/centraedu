<?php

namespace App\Handler\SV;

use App\Entity\Hocphi;
use App\Entity\Sinhvien;
use App\Entity\NamhocHocky;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;
use Illuminate\Support\Facades\DB;

class HocphiHandler
{
    public function getStudentByEmail($email)
    {
        return Sinhvien::query()->select('id', 'hodem', 'ten', 'masv', 'nganh_id', 'khoahoc_id')->where('email', $email)->first();
    }

    public function getStudentByMasv($masv)
    {
        return Sinhvien::query()->select('id', 'masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')->where('masv', $masv)->first();
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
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
     * Get current semester
     *
     * @return NamhocHocky|null
     * @deprecated Use applySessionOverrides instead
     */
    public function getCurrentSemester()
    {
        return NamhocHocky::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
    }

    public function getPaymentHistory($masv)
    {
        return Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id', 'namhoc', 'hocky', 'masv')
            ->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->distinct()
            ->get();
    }

    public function getStudentCredits($masv)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();
    }

    public function countUnconfirmedCourses($masv, $namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('trangthai', 0)
            ->count();
    }

    public function countConfirmedCourses($masv, $namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('trangthai', 1)
            ->count();
    }

    public function countSpecificUnconfirmedCourses($masv, $namhoc, $hocky, $excludedIds1, $excludedIds2)
    {
        return DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('trangthai', 0)
            ->whereNotIn('hocphan_id', $excludedIds1)
            ->whereNotIn('hocphan_id', $excludedIds2)
            ->count();
    }

    public function getPaymentList($masv, $namhoc, $hocky)
    {
        return Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'namhoc', 'hocky')
            ->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $namhoc)
            ->where('table_hocphi.hocky', $hocky)
            ->distinct()
            ->get();
    }

    public function getSemesterCredits($masv, $namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_svlophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();
    }

    public function getSchedule($masv, $namhoc, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_svlophocphan.lanhoc', 'table_svlophocphan.id AS svid', 'table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh', 'tuan', 'phong', 'thu', 'tiet')
            ->orderBy('table_svlophocphan.lanhoc')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    public function getScheduleWithDetails($masv, $namhoc, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_svlophocphan.lanhoc', 'table_svlophocphan.id AS svid', 'table_lophocphan.*', 'table_hocphan.sotc', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh', 'tuan', 'phong', 'thu', 'tiet')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    public function getPaymentReceipts($masv, $namhoc, $hocky)
    {
        return Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'hocky_thuhocphi', 'namhoc_thuhocphi')->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $namhoc)
            ->where('table_hocphi.hocky', $hocky)
            ->distinct()
            ->get();
    }

    public function updateCourseStatus($id, $status)
    {
        return DB::update('update table_svlophocphan SET trangthai = ? WHERE id=?', [$status, $id]);
    }

    public function getStudentCourseEntries($masv, $namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_svlophocphan.*')
            ->get();
    }

    public function getTuitionFeeDetails($masv, $namhoc, $hocky, $sobienlai = null)
    {
        $query = Hocphi::query()->select('*', 'table_hocphi.id as hpid')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'lophocphan_id', 'table_lophocphan.id')
            ->where('table_hocphi.masv', $masv)
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_hocphi.namhoc', $namhoc);

        if ($sobienlai) {
            $query->where('table_hocphi.sobienlai', $sobienlai);
        }

        return $query->get();
    }

    public function getStudentInfoForReceipt($masv)
    {
        return Sinhvien::query()->select('masv', 'hodem', 'ten', 'tenlop', 'tennganh')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->where('masv', $masv)
            ->first();
    }

    public function getReceiptNumber($hocky, $namhoc, $kyhieu)
    {
        return DB::select('SELECT * FROM table_hocphi_loaikhoanthu WHERE hocky=? AND namhoc=? AND kihieu LIKE ?', [$hocky, $namhoc, $kyhieu]);
    }

    public function getInsuranceReceipt($hocky, $namhoc, $masv)
    {
        return DB::select("SELECT *, 'BHYT' as tenkhoanthu, 'C45-BB' as mauso,'BHYT' as kihieu FROM table_hocphi_bhyt WHERE hocky=? AND namhoc=? AND masv LIKE ?", [$hocky, $namhoc, $masv]);
    }

    public function getSemesterByIdAndHocky($id, $hocky)
    {
        return NamhocHocky::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hocky', $hocky)->where('id', $id)->first();
    }

    public function getDiscount($hocky, $namhoc, $masv)
    {
        return DB::select('SELECT tiengiam FROM table_hocphi_giam WHERE hocky =? AND namhoc = ? AND masv LIKE ?', [$hocky, $namhoc, $masv]);
    }
}

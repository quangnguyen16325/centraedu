<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\Sinhvien;
use App\Entity\Namhoc;
use App\Entity\Hocvu;
use App\Entity\Hocphi;

class StudentAcademicHandler extends BaseHandler
{
    public function getStudentInfo($masv)
    {
        return Sinhvien::query()->select('id', 'hodem', 'ten', 'masv', 'khoahoc_id', 'nganh_id', 'lopsh_id')
            ->where('masv', $masv)
            ->first();
    }

    public function getCurrentAcademicYear()
    {
        $nh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')
            ->where('hienhanh', 1)
            ->first();

        return $nh ?? null;
    }

    public function getCourseTypeValues($type)
    {
        $result = DB::table('table_hocphan_loai')->select('values')->where('type', $type)->first();

        return $result ? explode(',', $result->values) : [];
    }

    public function getStudentGrades($masv, $excludeIds = [], $includeIds = [], $isDoAn = false)
    {
        $query = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0);

        if ($isDoAn) {
            $query->whereNotNull('table_lophocphan.lhp_id')
                ->whereIn('table_lophocphan.id_hocphan', $includeIds);
        } else {
            $query->whereNull('table_lophocphan.lhp_id')
                ->whereNotIn('table_lophocphan.id_hocphan', $excludeIds);
        }

        return $query->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();
    }

    public function getSpecialGrades($masv)
    {
        return DB::table('table_svlophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.ID')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.hocky', 0)
            ->where('table_svlophocphan.namhoc', 0)
            ->orderBy('table_svlophocphan.namhoc')
            ->orderBy('table_svlophocphan.hocky')
            ->select(
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_svlophocphan.diem_phu',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky',
                'table_svlophocphan.masv'
            )
            ->get();
    }

    public function getStudentHocVu($masv)
    {
        return Hocvu::query()->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')
            ->where('masv', $masv)
            ->orderBy('namhoc')
            ->orderBy('hocky')
            ->get();
    }

    public function getStudentTuitionHistory($masv)
    {
        return Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id', 'namhoc', 'hocky', 'masv')
            ->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->distinct()
            ->get();
    }

    public function getCreditsSummary($masv)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();
    }

    public function getCertificates($masv)
    {
        return DB::table('table_chungchi')
            ->where('masv', $masv)
            ->orderBy('ngaycap', 'desc')
            ->get();
    }

    public function getProcessedStudentGrades($masv)
    {
        // Get excluded course types
        $doan = $this->getCourseTypeValues('1');
        $gdtc = $this->getCourseTypeValues('2');

        $diem = $this->getStudentGrades($masv, $gdtc, [], false);
        $diemdoan = $this->getStudentGrades($masv, [], $doan, true);

        $diem = $diem->merge($diemdoan);

        $namHockyList = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }

            if (!in_array($d->namhoc . '_' . $d->hocky, $namHockyList)) {
                $namHockyList[] = $d->namhoc . '_' . $d->hocky;
            }
        }

        return [
            'diem' => $diem,
            'nam_hocky_list' => $namHockyList,
        ];
    }

    public function getStudentProgressStats($hocvu)
    {
        return [
            'totalCreditsCompleted' => $hocvu->max('soTCTL') ?? 0,
            'totalSemestersCompleted' => $hocvu->count(),
            'latestGPA' => $hocvu->last()->diemTB4 ?? 0,
            'latestRank' => $hocvu->last()->xeploai ?? 'Chưa xếp loại',
        ];
    }
}

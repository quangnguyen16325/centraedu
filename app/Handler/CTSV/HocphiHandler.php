<?php

namespace App\Handler\CTSV;


use App\Helpers\CacheHelper;
use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\DTO\CTSV\CTSVHocphiFilterDTO;

class HocphiHandler extends BaseHandler
{
    /**
     * Get class schedule by date and semester
     */
    public function getScheduleByDate(int $namhocId, int $hocky, string $dayOfWeek, array $excludedHocPhanIds = [])
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.thu', $dayOfWeek)
            ->whereNotIn('table_lophocphan.id_hocphan', $excludedHocPhanIds)
            ->orderBy('tiet')
            ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')
            ->get();
    }

    /**
     * Get makeup classes (bao bu)
     */
    public function getMakeupClasses(int $namhocId, int $hocky, string $date)
    {
        return DB::select(
            'SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.phone, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu, a.id_gv 
            FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d 
            WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ? 
            ORDER BY ngaybaobu DESC',
            [$namhocId, $hocky, $date]
        );
    }

    /**
     * Get list of classes for a student in a specific semester
     */
    public function getStudentClasses(string $masv, int $namhocId, int $hocky)
    {
        return DB::select(
            'SELECT a.*, b.tenlop FROM table_svlophocphan AS a, table_lophocphan AS b 
            WHERE a.idlop = b.id AND a.masv = ? AND a.namhoc = ? AND a.hocky = ?',
            [$masv, $namhocId, $hocky]
        );
    }

    /**
     * Delete attendance record
     */
    public function deleteAttendance(int $id)
    {
        return DB::delete('DELETE FROM table_diemdanh WHERE id = ?', [$id]);
    }

    /**
     * Get current academic year (hienhanh=1)
     */
    public function getCurrentAcademicYear()
    {
        $nh = Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')
            ->where('hienhanh', 1)
            ->first();

        return $nh ?? null;
    }

    /**
     * Get array of excluded HocPhan IDs (Combine DoAn, GDTC, and hardcoded values)
     */
    public function getExcludedHocPhanIds()
    {
        $excluded = [166, 167]; // Hardcoded in original controller

        // DoAn
        $doanContent = CacheHelper::getRaw('config/string_doan.json');

        if ($doanContent) {
            $doan = json_decode($doanContent);

            if (isset($doan->values)) {
                $excluded = array_merge($excluded, explode(',', $doan->values));
            }
        }

        // GDTC
        $gdtcContent = CacheHelper::getRaw('config/string_gdtc.json');

        if ($gdtcContent) {
            $gdtc = json_decode($gdtcContent);

            if (is_string($gdtc)) { // Assuming it's a comma-separated string based on original logic 'explode(',', $gdtc)'
                $excluded = array_merge($excluded, explode(',', $gdtc));
            } elseif (is_object($gdtc) && isset($gdtc->values)) {
                $excluded = array_merge($excluded, explode(',', $gdtc->values));
            }
        }

        return $excluded;
    }

    /**
     * Get list of students with tuition exemption
     */
    public function getTuitionExemptions(int $namhocId, int $hocky)
    {
        $path = 'config/miengiam_' . $namhocId . '_' . $hocky . '.json';

        if (CacheHelper::exists($path)) {
            $content = CacheHelper::getRaw($path);
            $data = json_decode($content);
            $result = [];

            foreach ($data as $item) {
                if (isset($item->masv)) {
                    $result[] = $item->masv;
                }
            }

            return $result;
        }

        return [];
    }

    /**
     * Get list of students with tuition extension
     */
    public function getTuitionExtensions(int $namhocId, int $hocky)
    {
        $path = 'config/giahan_' . $namhocId . '_' . $hocky . '.json';

        if (CacheHelper::exists($path)) {
            $content = CacheHelper::getRaw($path);
            $data = json_decode($content);
            $result = [];

            foreach ($data as $item) {
                if (isset($item->masv)) {
                    $result[] = $item->masv;
                }
            }

            return $result;
        }

        return [];
    }

    /**
     * Get class schedule and tuition exemption data for the view
     */
    public function getScheduleAndTuitionData(CTSVHocphiFilterDTO $dto)
    {
        $excluded = $this->getExcludedHocPhanIds();
        $nhHienhanh = $this->getCurrentAcademicYear();

        $currentDate = '';
        $now = getdate();

        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $today = date('D');

        if ($dto->today) {
            $current = $dto->today;
            $currents = explode('-', $current);

            if (count($currents) > 2) {
                $today = date('D', strtotime($current));
                $currentDate = $currents[2] . '/' . $currents[1] . '/' . $currents[0];
            }
        }

        $dayMap = [
            'Mon' => 'Hai',
            'Tue' => 'Ba',
            'Wed' => 'Tư',
            'Thu' => 'Năm',
            'Fri' => 'Sáu',
            'Sat' => 'Bảy',
            'Sun' => 'Chủ nhật',
        ];

        if (isset($dayMap[$today])) {
            $today = $dayMap[$today];
        }

        $dsLophp = $this->getScheduleByDate(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $today, $excluded);

        if (2 == ($nhHienhanh->hocky ?? null)) {
            $dsLophp2 = $this->getScheduleByDate(($nhHienhanh->id ?? null), 3, $today, []);
            $dsLophp = $dsLophp->merge($dsLophp2);
        }

        // BU (Makeup Classes)
        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            $dto->tuan ? (int)$dto->tuan : null
        );
        $tuanhientai2 = $tuanhientai;

        $baobu2 = $this->getMakeupClasses(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $currentDate);

        // Check for overlap between semesters
        if (1 == ($nhHienhanh->hocky ?? null) && $tuanhientai >= 23) {
            $dsLophp2 = $this->getScheduleByDate(($nhHienhanh->id ?? null), 2, $today, [33, 18, 8, 63, 50]);

            if (null != $dsLophp) {
                $dsLophp = $dsLophp->merge($dsLophp2);
            }
        }

        $arrayId = [];

        foreach ($baobu2 as $b) {
            $b->id_gv = 0;
            $b->thu = $today;
            $b->tuan = $tuanhientai2;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $arrayId)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;

                $arrayId[] = $b->bid;

                $dsLophp[] = $b;
            }
        }

        $namhoc = clone $nhHienhanh; // Clone to avoid modifying original hienhanh object if used elsewhere

        if (session()->get('hocky')) {
            $namhoc->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $namhoc->id = session()->get('namhoc');
        }

        $miengiam = $this->getTuitionExemptions($namhoc->id, $namhoc->hocky);
        $giahan = $this->getTuitionExtensions($namhoc->id, $namhoc->hocky);

        // Pre-compute attendance data for each class (moved from diemdanh.blade.php)
        $diemdanhData = $this->getDiemdanhData($dsLophp, $nhHienhanh, $miengiam, $giahan);

        return [
            'dsLophp' => $dsLophp,
            'miengiam' => $miengiam,
            'giahan' => $giahan,
            'nhHienhanh' => $nhHienhanh,
            'diemdanhData' => $diemdanhData,
        ];
    }

    /**
     * Get unpaid students for a class, excluding exempted and extended students.
     * Moved from diemdanh.blade.php lines 48
     */
    public function getUnpaidStudents(int $idlop, array $exemptedMasvs, array $extendedMasvs): array
    {
        $query = DB::table('table_svlophocphan')
            ->select('masv')
            ->whereIn('trangthai', [1, 2])
            ->where('idlop', $idlop);

        if (!empty($exemptedMasvs)) {
            $query->whereNotIn('masv', $exemptedMasvs);
        }

        if (!empty($extendedMasvs)) {
            $query->whereNotIn('masv', $extendedMasvs);
        }

        return $query->get()->toArray();
    }

    /**
     * Get attendance records for students in a class.
     * Returns array of masv that have attendance records.
     * Moved from diemdanh.blade.php line 64
     */
    public function getAttendanceMap(int $idlop, array $masvList): array
    {
        if (empty($masvList)) {
            return [];
        }

        $records = DB::table('table_diemdanh')
            ->select('masv')
            ->where('idlop', $idlop)
            ->whereIn('masv', $masvList)
            ->distinct()
            ->get();

        $map = [];

        foreach ($records as $record) {
            $map[$record->masv] = true;
        }

        return $map;
    }

    /**
     * Pre-compute attendance data for each class.
     * Returns array keyed by class ID with unpaid students and their attendance status.
     */
    public function getDiemdanhData($dsLophp, $nhHienhanh, array $miengiam, array $giahan): array
    {
        $diemdanhData = [];

        // Get exempted and extended students from DB (miengiam/giahan from handler may use JSON cache)
        $ds_mien = DB::select(
            'SELECT masv FROM table_hocphi_miengiam WHERE namhoc = ? AND hocky = ?',
            [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null)]
        );
        $exemptedMasvs = array_map(function ($item) {
            return $item->masv;
        }, $ds_mien);

        $ds_giahan = DB::select(
            'SELECT masv FROM table_hocphi_giahan WHERE namhoc = ? AND hocky = ?',
            [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null)]
        );
        $extendedMasvs = array_map(function ($item) {
            return $item->masv;
        }, $ds_giahan);

        foreach ($dsLophp as $lop) {
            $unpaidStudents = $this->getUnpaidStudents($lop->id, $exemptedMasvs, $extendedMasvs);
            $masvList = array_map(function ($item) {
                return $item->masv;
            }, $unpaidStudents);
            $attendanceMap = $this->getAttendanceMap($lop->id, $masvList);

            $diemdanhData[$lop->id] = [
                'unpaidStudents' => $unpaidStudents,
                'attendanceMap' => $attendanceMap,
            ];
        }

        return $diemdanhData;
    }
}

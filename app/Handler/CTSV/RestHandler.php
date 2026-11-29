<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Hocvu;
use App\Entity\Sinhvien;
use App\Entity\Hocphi;
use App\Entity\SVlophocphan;
use App\Entity\Giangvien;
use App\Entity\Lopsinhhoat;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Helper;
use Carbon\Carbon;

use App\Helpers\CacheHelper;
class RestHandler extends BaseHandler
{
    /**
     * Get grade based on type (TB4, TB10, etc.)
     */
    public function getGrade($namhoc, $hocky, $masv, $type = 'diemTB4')
    {
        $diem = '';

        if (null != $namhoc && null != $hocky && null != $masv) {
            $hocvu = Hocvu::query()->select('masv', $type)->where('masv', $masv)->where('namhoc', $namhoc)->where('hocky', $hocky)->get();

            if (0 == count($hocvu)) {
                $diem = '0';
            } else {
                $diem = $hocvu[0]->$type;
            }
        }

        return $diem;
    }

    /**
     * Get daily schedule
     */
    public function getDailySchedule($masv, $date = null)
    {
        $namhoc = Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')->where('hienhanh', 1)->first();

        // If date provided, calculate current week, otherwise use current date logic from controller (which was complex and partly hardcoded)
        // For now, replicating controller logic but cleaner

        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $startYearDate = $currentTerm->batdaunamhoc;

        $startDate = strtotime($startYearDate);
        $timeDiff = time() - $startDate;
        $currentWeek = (int)ceil(($timeDiff / (60 * 60 * 24)) / 7);
        $currentWeek = isset($_GET['tuan']) ? $_GET['tuan'] : $currentWeek;
        $currentWeek = (int)$currentWeek;
        $currentWeek2 = $currentWeek;

        $date2 = gmdate('Y-m-d', $startDate + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $date7 = gmdate('Y-m-d', $startDate + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        // Main Schedule
        $lophocphan = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc['id'])
            ->where('table_lophocphan.hocky', $namhoc['hocky'])
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.tenlop', 'table_lophocphan.lhp_id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_lophocphan.hocky', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv', 'table_lophocphan.id_gv')
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        // 1. Mark canceled classes (NGHI)
        $canceledClasses = DB::select('SELECT DISTINCT(a.tenlop), a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi, a.hocky FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0 AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? ORDER BY b.ngaybaonghi DESC', [$namhoc->id, $namhoc->hocky, $date2, $date7]);

        foreach ($canceledClasses as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $l->tenlop = 'NGHỈ HỌC ' . $l->tenlop;
                }
            }
        }

        // 2. Add makeup classes (BU)
        $makeupClasses = DB::select('SELECT DISTINCT(a.tenlop), a.id_hocphan, b.id AS bid, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaobu, a.hocky, b.tiet, DATE(b.ngaybaobu) AS ngay, c.id AS id_gv FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? ORDER BY ngaybaobu DESC', [$namhoc->id, $namhoc->hocky, $date2, $date7]);

        $arrayId = [];

        foreach ($makeupClasses as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $b->tiet = str_replace(['-', '->>'], '->', $b->tiet);
                    $b->lhp_id = '';
                    $b->masv = $l->masv;
                    $b->trangthai = $l->trangthai;
                    $b->tuan = (string)$currentWeek2;
                    $b->phong = $b->tenphong;
                    $b->hocky = $b->hocky;

                    $weekday = date('l', strtotime($b->ngay));
                    $dayMap = [
                        'monday' => 'Hai',
                        'tuesday' => 'Ba',
                        'wednesday' => 'Tư',
                        'thursday' => 'Năm',
                        'friday' => 'Sáu',
                        'saturday' => 'Bảy',
                        'sunday' => 'CN',
                    ];
                    $b->thu = $dayMap[strtolower($weekday)] ?? 'CN';

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = 'HỌC BÙ -' . $b->tenlop;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        // Filter for specific day
        $weekday = date('l');
        $dayMap = [
            'monday' => 'Hai',
            'tuesday' => 'Ba',
            'wednesday' => 'Tư',
            'thursday' => 'Năm',
            'friday' => 'Sáu',
            'saturday' => 'Bảy',
            'sunday' => 'CN',
        ];
        $todayStr = $dayMap[strtolower($weekday)] ?? 'CN';

        $lophocphan2 = [];

        foreach ($lophocphan as $item) {
            if ($item->thu != $todayStr) {
                continue;
            }

            $item->tuan2 = Helper::convert_tuan($item->tuan);
            $tuans = $item->tuan2;

            if (false !== strpos(',' . $tuans . ',', ',' . $currentWeek . ',')) {
                $lophocphan2[] = $item;
            }
        }

        return $lophocphan2;
    }

    /**
     * Get Current Academic Year logic considering user settings
     */
    public function getCurrentAcademicYearForUser($email)
    {
        $namhoc = Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')->where('hienhanh', 1)->first();

        //CHECK HOC KY NAM HOC HIEN HANH
        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh  WHERE email = ? ', [$email]);

        if (count($select) > 0) {
            session()->put('namhoc', $select[0]->namhoc);
            session()->put('hocky', $select[0]->hocky);
            $namhoc->id = $select[0]->namhoc;
            $namhoc->hocky = $select[0]->hocky;
        } else {
            $namhoc->hocky = 1;
        }

        return $namhoc;
    }

    /**
     * Get weekly schedule (TKB Tuan)
     */
    public function getWeeklySchedule($masv, $namhocId, $hocky, $currentWeek)
    {
        $doan = CacheHelper::get('config/string_doan.json');
        $doanValues = explode(',', $doan->values);

        // Fetch Main Schedule
        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->whereNotIn('table_lophocphan.id_hocphan', $doanValues)
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();

        // Fetch Project Classes
        $projectClasses = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->whereIn('table_lophocphan.id_hocphan', $doanValues)
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();

        // Semester Overlap Handling
        if (1 == $hocky && $currentWeek >= 21) {
            $classList2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
                ->whereNotIn('table_lophocphan.id_hocphan', $doanValues)
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.hocky', 2)
                ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
                ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
                ->get();
            $classList = $classList->merge($classList2);

            $projectClasses2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
                ->whereIn('table_lophocphan.id_hocphan', $doanValues)
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.hocky', 2)
                ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
                ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
                ->get();
            $projectClasses = $projectClasses->merge($projectClasses2);
        }

        if (2 == $hocky) {
            $classList2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
                ->whereNotIn('table_lophocphan.id_hocphan', $doanValues)
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.hocky', 1)
                ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
                ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
                ->get();
            $classList = $classList->merge($classList2);

            $projectClasses2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
                ->whereIn('table_lophocphan.id_hocphan', $doanValues)
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.hocky', 1)
                ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
                ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
                ->get();
            $projectClasses = $projectClasses->merge($projectClasses2);
        }

        // Calculate schedule dates
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $startYearDate = $currentTerm->batdaunamhoc;
        $ngaybatdau2 = strtotime($startYearDate);

        $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        // Fetch Canceled Classes (NGHI)
        $canceledClasses = DB::select('SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? ORDER BY b.ngaybaonghi DESC', [$namhocId, $hocky, $ngaythu2, $ngaythu7]);

        if (2 == $hocky) {
            $canceledClasses2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? ORDER BY b.ngaybaonghi DESC', [$namhocId, 1, $ngaythu2, $ngaythu7]);
            $canceledClasses = array_merge($canceledClasses, $canceledClasses2);
        }

        foreach ($canceledClasses as $b) {
            foreach ($classList as $l) {
                if ($b->id == $l->id) {
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> NGHỈ HỌC <br/>" . $l->tenlop;
                }
            }
        }

        // Fetch Makeup Classes (BU)
        $makeupClasses = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet AS atiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) <= ? ORDER BY ngaybaobu DESC', [$namhocId, $ngaythu2, $ngaythu7]);

        if (2 == $hocky) {
            $makeupClasses2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet AS atiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? ORDER BY ngaybaobu DESC', [$namhocId, 3, $ngaythu2, $ngaythu7]);
            $makeupClasses = array_merge($makeupClasses2, $makeupClasses);
        }

        $arrayId = [];
        $currentWeekStr = (string)$currentWeek;

        foreach ($makeupClasses as $b) {
            foreach ($classList as $l) {
                if ($b->id == $l->id) {
                    $dayofweek = date('w', strtotime($b->ngaybaobu));
                    $thu = '';

                    switch ($dayofweek) {
                        case 0:
                            $thu = 'CN';
                            break;
                        case 1:
                            $thu = 'Hai';
                            break;
                        case 2:
                            $thu = 'Ba';
                            break;
                        case 3:
                            $thu = 'Tư';
                            break;
                        case 4:
                            $thu = 'Năm';
                            break;
                        case 5:
                            $thu = 'Sáu';
                            break;
                        case 6:
                            $thu = 'Bảy';
                            break;
                    }
                    $b->thu = $thu;
                    $b->tuan = $currentWeekStr;
                    $b->phong = $b->tenphong;

                    $b->tiet = str_replace('-', '->', $b->tiet);
                    $b->tiet = str_replace('->>', '->', $b->tiet);

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                        $classList[] = $b;
                    }
                }
            }
        }

        // Final Filter
        $iii = 0;
        $tietdaco = [];

        // Converting collection to array for easier unset
        $classListArray = $classList->toArray();
        $finalClassList = [];

        foreach ($classListArray as $l) {
            // Need to convert object to array/stdClass to modify if it was Eloquent, but DB::table returns stdClass

            $l->tuan2 = Helper::convert_tuan($l->tuan);

            // Logic from controller: '1==$currentWeek' check seems specific/suspicious but replicating
            if (1 == $currentWeek) {
                continue;
            }

            if (false !== strpos(',' . $l->tuan2 . ',', ',' . $currentWeek . ',')) {
                if (false !== strpos($l->tenlop, 'NGHỈ HỌC')) {
                    continue;
                }

                // Overlap check logic
                $key = $l->tiet . ' ' . $l->thu;

                if (!in_array($key, $tietdaco)) {
                    // Adding this item to result
                    $finalClassList[] = $l;

                    // Minimal overlap markin (simplified)
                    $tietdaco[] = $key;
                }
            }
        }

        return $finalClassList;
    }

    /**
     * Get Tuition info
     */
    public function getTuition($masv, $namhocRequest = null, $hockyRequest = null)
    {
        $dacosv = DB::select("Select a.masv,a.hodem,a.ten,b.tenlop,a.ngaysinh 
                               from table_sinhvien AS a, table_lopsh  AS b 
                               WHERE b.id = a.lopsh_id AND a.masv = '" . $masv . "'");

        if (0 == count($dacosv)) {
            return '1:Không tìm thấy thông tin sinh viên';
        } else {
            //SV DA NGHI HOC
            $dacosv2 = DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?  AND type != 7', [$masv]);

            if (count($dacosv2) > 0) {
                return '3:SV Bị xử lý học vụ: ' . $dacosv2[0]->status;
            }
        }

        $ten = $dacosv[0]->hodem . ' ' . $dacosv[0]->ten . ',' . $dacosv[0]->tenlop . ',' . $dacosv[0]->ngaysinh;

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $reqNamhoc = $namhocRequest ?? ($nhHienhanh->id ?? null);
        $reqHocky = $hockyRequest ?? ($nhHienhanh->hocky ?? null);

        $sinhvien = Sinhvien::query()->select('masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')->where('masv', $masv)->first();

        $hoadonlist = Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id')->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $reqNamhoc)
            ->where('table_hocphi.hocky', $reqHocky)
            ->distinct('sobienlai')->get();

        $hoadon = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id]);

        if (null == $hoadon) {
            return null; // Or handle error
        }
        $hoadon = $hoadon[0];

        //2. CO HOC PHI MA CHUA THU
        if (0 == count($hoadonlist)) {
            $hocphi = SVlophocphan::query()->select('*', 'table_svlophocphan.id AS svlhpid')
                ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                ->join('table_sinhvien', 'table_sinhvien.masv', 'table_svlophocphan.masv')
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_svlophocphan.namhoc', $reqNamhoc)
                ->where('table_svlophocphan.hocky', $reqHocky);

            if ($reqNamhoc == ($nhHienhanh->id ?? null) && ($nhHienhanh->hocky ?? null) == $reqHocky) {
                $hocphi->where('table_svlophocphan.trangthai', 1);
            }

            $hocphi = $hocphi->whereNull('table_lophocphan.lhp_id')
                ->where('table_sinhvien.is_tn', 0)
                ->orderBy('table_lophocphan.tenlop')
                ->get();

            $ma = '0';
            $tien = 0;
            $stc = 0;

            foreach ($hocphi as $hp) {
                // Ensure properties exist on $hp when joined.
                // SVlophocphan join includes table_lophocphan, table_hocphan, table_sinhvien.
                // Assuming fields are available.
                $tien += (1 == $hp->lanhoc) ? $hoadon->dongia_hocmoi * $hp->soTC : $hoadon->dongia_hoclai * $hp->soTC;
                $stc += $hp->soTC;
            }

            //TRUONG HOP CO GIAM HOC PHI
            $giam = DB::select('SELECT * FROM table_hocphi_giam WHERE hocky = ? AND namhoc = ? AND masv LIKE ?', [$reqHocky, $reqNamhoc, $masv]);

            if (count($giam) > 0) {
                $tien -= $giam[0]->tiengiam;
            }

            if (0 == $tien) {
                $ma = '2';
            }
            $diengiai = 'HocPhi_' . $stc . 'TC-' . $reqHocky . '-161-' . $tien;

            return $ma . ':' . $ten . ':' . $tien . ':' . $diengiai;
        } else {
            //DA TH HOC PHI ROI
            if ($reqNamhoc == ($nhHienhanh->id ?? null) && ($nhHienhanh->hocky ?? null) == $reqHocky) {
                return '0:' . $ten . ':0:Đã đóng';
            } else {
                return '0:' . $ten . ':0:Đã đóng';
            }
        }
    }

    public function getListDSSVLSH($id)
    {
        $query = DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $id)
            // Note: Left join for first query, Inner join (implicit) for second query in original controller logic.
            // But looking closely at controller:
            // First query: leftJoin sinhvien_chitiet
            // Second query (if id==0?): join nganh... wait, original code says if (0 == $id) overwrite $dssvlsh?
            // Controller:
            // $dssvlsh = ... get();
            // if (0 == $id) { $dssvlsh = ... get(); }
            // If id is 0, it gets ALL students? "where lopsh_id = 0"? That seems unlikely to return many results unless students have lopsh_id=0.
            // Or maybe it meant if $id is provided?
            // "where('table_sinhvien.lopsh_id', $id)" is in both queries.
            // Difference: First query uses leftJoin sinhvien_chitiet. Second query does NOT use sinhvien_chitiet but selects dienthoai from table_sinhvien?
            // Actually table_sinhvien has email, hodem, ten... does it have dienthoai?
            // In second query: select ..., table_sinhvien.dienthoai, ...
            // In first query: select ..., table_sinhvien_chitiet.dienthoai, ...
            // This implies logic: Get from detail if available, else get from main table?
            // But the code overwrites $dssvlsh completely if id == 0.
            // Let's implement efficiently.

            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select('table_sinhvien.id', 'table_nganh.tennganh', 'table_sinhvien.ghichu', 'table_sinhvien_chitiet.dienthoai', 'table_sinhvien_chitiet.dienthoaigiadinh', 'table_sinhvien.masv', 'table_sinhvien.email', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh');

        $dssvlsh = $query->get();

        // Warning: The id==0 block in controller effectively queries where lopsh_id=0.
        // If the intention was "If id is 0, query all?", then `where lopsh_id = 0` restricts it.
        // I will stick to exact logic of Controller.
        if (0 == $id) {
            $dssvlsh = DB::table('table_sinhvien')
                ->where('table_sinhvien.lopsh_id', $id)
                ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
                ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
                ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
                ->select('table_sinhvien.id', 'table_nganh.tennganh', 'table_sinhvien.ghichu', 'table_sinhvien.dienthoai', 'table_sinhvien.dienthoaigiadinh', 'table_sinhvien.masv', 'table_sinhvien.email', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh')
                ->get();
        }

        $sv = CacheHelper::get('config/xulyhocvu.json');

        foreach ($dssvlsh as $item) {
            $item->trangthai = '0';

            foreach ($sv as $s) {
                if ($s[1] == $item->masv) {
                    $item->trangthai = 'Đã bị Xử lý học vụ';
                    break;
                }
            }
        }

        return $dssvlsh;
    }

    public function getFullSV()
    {
        $ds = CacheHelper::get('config/sinhvien_full.json');
        $dsChitiet = CacheHelper::get('config/sinhvien_chitiet.json');

        if (!$ds) {
            return []; // Safety check
        }

        $sv = CacheHelper::get('config/xulyhocvu.json');

        foreach ($ds as $item) {
            $item->trangthai = '0';

            if ($sv) {
                foreach ($sv as $s) {
                    if ($s[1] == $item->masv) {
                        $item->trangthai = $s[1];
                        break;
                    }
                }
            }

            if ($dsChitiet) {
                foreach ($dsChitiet as $s) {
                    if ($s->masv == $item->masv) {
                        $item->dienthoai = $s->dienthoai;
                        $item->dienthoaigiadinh = $s->dienthoaigiadinh;
                        $item->noisinh = $s->noisinh;
                        break;
                    }
                }
            }
        }
    }

    public function getStudentDetail($email)
    {
        $item = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh', 'table_khoahoc.khoahoc', 'table_nganh.tenNganh', 'table_lopsh.tenlop', 'table_khoa.tenKhoa')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoa', 'table_khoa.id', '=', 'table_nganh.khoa_it')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_sinhvien.email', $email)->first();

        if (!$item) {
            return null;
        }

        $sv = CacheHelper::get('config/xulyhocvu.json');
        $item->trangthai = '0';

        if ($sv) {
            foreach ($sv as $s) {
                if ($s[1] == $item->masv) {
                    $item->trangthai = $s[1];
                    break;
                }
            }
        }

        return $item;
    }

    public function getStudentDetailByMasv($masv)
    {
        $item = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh', 'table_khoahoc.khoahoc', 'table_nganh.tenNganh', 'table_lopsh.tenlop', 'table_khoa.tenKhoa', 'table_sinhvien_chitiet.dienthoai', 'table_sinhvien_chitiet.dienthoaigiadinh', 'table_sinhvien_chitiet.noisinh', 'table_sinhvien_chitiet.cmnd', 'table_sinhvien_chitiet.noicap', 'table_sinhvien_chitiet.ngaycap', 'table_sinhvien_chitiet.dia_chi_lien_lac', 'table_sinhvien.email')
            ->selectRaw("CONCAT(?, '/uploads/sinhvien/', table_sinhvien.masv, '.jpg') AS anhthe", [config('app.url')])
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoa', 'table_khoa.id', '=', 'table_nganh.khoa_it')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_sinhvien.masv', $masv)->first();

        if (!$item) {
            return null;
        }

        $dsChitiet = CacheHelper::get('config/sinhvien_chitiet.json');

        $sv = CacheHelper::get('config/xulyhocvu.json');
        $item->trangthai = '0';
        $item->uutien = '';

        if ($sv) {
            foreach ($sv as $s) {
                if ($s[1] == $item->masv) {
                    $item->trangthai = $s[1];
                    break;
                }
            }
        }

        $uutien = DB::select('SELECT DISTINCT(masv), description FROM table_hocphi_miengiam');

        foreach ($uutien as $u) {
            if ($u->masv == $item->masv) {
                $item->uutien = $u->description;
                break;
            }
        }

        if ($dsChitiet) {
            foreach ($dsChitiet as $s) {
                if ($s->masv == $item->masv) {
                    $item->dienthoai = $s->dienthoai;
                    $item->dienthoaigiadinh = $s->dienthoaigiadinh;
                    $item->noisinh = $s->noisinh;
                    break;
                }
            }
        }

        return $item;
    }

    public function getHocTap($masv)
    {
        $diem2 = SVlophocphan::query()->select('diem', 'diemt4', 'diemt10', 'diemchu', 'lanhoc')->where('masv', $masv)->get()->toArray();

        //LẤY ID THỂ DỤC
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $doan = explode(',', $doan->values);

        $gdtc = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();
        $gdtc = explode(',', $gdtc->values);

        $diem = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNull('table_lophocphan.lhp_id')
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtc)
            //->whereNotIn('table_lophocphan.id_hocphan', $doan)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan  AS hocphan_id',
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

        $diemdoan = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNotNull('table_lophocphan.lhp_id')
            ->whereIn('table_lophocphan.id_hocphan', $doan)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan  AS hocphan_id',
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

        $diem = $diem->merge($diemdoan);

        return $diem;
    }

    public function getProjectList($masv, $namhoc = null, $hocky = null, $viewAll = false)
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $namhocId = $namhoc ?? ($nhHienhanh->id ?? null);
        $hockyId = $hocky ?? ($nhHienhanh->hocky ?? null);

        $dsLophp = DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_svlophocphan.maSV', $masv);

        if (!$viewAll) {
            $dsLophp->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.hocky', $hockyId);
        }

        $dsLophp = $dsLophp->select('table_doan.*', 'table_doan.ghichu AS dghichu', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.*')->get();

        return $dsLophp;
    }

    public function getProjects($masv, $namhoc = null, $hocky = null)
    {
        // Alias for getProjectList if needed, or just use getProjectList
        return $this->getProjectList($masv, $namhoc, $hocky);
    }

    public function getScheduleContent($id)
    {
        $lophp = DB::select('SELECT * FROM table_lophocphan WHERE id=?', [$id]);

        if (!$lophp) {
            return null;
        }

        $idLhp = $lophp[0]->id;
        $idHocphan = $lophp[0]->id_hocphan;

        $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_lhp = ?', [$idLhp]);

        if (empty($lichtrinh)) {
            $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan = ?', [$idHocphan]);
        }

        return $lichtrinh;
    }

    public function getScheduleDetailsWithAttendance($id)
    {
        $danhsachchitiet = DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id=?', [$id]);

        foreach ($danhsachchitiet as $ct) {
            $vang = '';
            $date = date_create($ct->ngaytao);
            $ngaytao = date_format($date, 'Y-m-d');

            $svvang = DB::select('SELECT DISTINCT a.masv, b.ten, b.hodem, b.masv FROM table_diemdanh AS a, table_sinhvien AS b WHERE a.masv = b.masv AND idlop=? AND DATE(ngaynghi) = ? AND a.trangthai = 0', [$id, $ngaytao]);

            if (count($svvang) > 0) {
                foreach ($svvang as $v) {
                    $vang .= "\r\n- " . $v->hodem . ' ' . $v->ten . ' - Mã SV: ' . $v->masv;
                }
            }
            $ct->vang = $vang;
        }

        return $danhsachchitiet;
    }

    public function checkLogin($email)
    {
        if ('nthaopy20@gmail.com' == $email) {
            return '2';
        }
        //KIEM TRA CO PHAI GIANG VIEN KHONG
        $gv = DB::select('SELECT * FROM table_giangvien WHERE email = ?', [$email]);

        if (empty($gv)) {
            $sv = DB::select('SELECT * FROM table_sinhvien WHERE email = ?', [$email]);

            if (empty($sv)) {
                return '0';
            } else {
                return '1';
            }
        } else {
            return '2';
        }
    }

    public function getTKB($masv, $tuan = null)
    {
        $namhoc = Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')->where('hienhanh', 1)->first();

        $lophocphan = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc['id'])
            ->where('table_lophocphan.hocky', $namhoc['hocky'])
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.tenlop', 'table_lophocphan.lhp_id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_lophocphan.hocky', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv', 'table_lophocphan.id_gv')
            //->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->orderBy('table_lophocphan.tenlop')
            ->get();
        //NGHI
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $startYearDate = $currentTerm->batdaunamhoc;

        $startDate = strtotime($startYearDate);
        $timeDiff = time() - $startDate;
        $currentWeek = (int)ceil(($timeDiff / (60 * 60 * 24)) / 7);

        $currentWeek = $tuan ? $tuan : $currentWeek;
        $currentWeek = (int)$currentWeek;
        $currentWeek2 = $currentWeek;

        $date2 = gmdate('Y-m-d', $startDate + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $date7 = gmdate('Y-m-d', $startDate + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $canceledClasses = DB::select('SELECT DISTINCT(a.tenlop), a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi, a.hocky FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0 AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? ORDER BY b.ngaybaonghi DESC', [$namhoc->id, $namhoc->hocky, $date2, $date7]);

        foreach ($canceledClasses as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $l->tenlop = 'NGHỈ HỌC ' . $l->tenlop;
                }
            }
        }

        $makeupClasses = DB::select('SELECT DISTINCT(a.tenlop), a.id_hocphan, b.id AS bid, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaobu, a.hocky, b.tiet, DATE(b.ngaybaobu) AS ngay, c.id AS id_gv FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? ORDER BY ngaybaobu DESC', [$namhoc->id, $namhoc->hocky, $date2, $date7]);
        $arrayId = [];

        foreach ($makeupClasses as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    //THEM VAO
                    $b->tiet = str_replace('-', '->', $b->tiet);
                    $b->tiet = str_replace('->>', '->', $b->tiet);

                    $b->lhp_id = '';
                    $b->masv = $l->masv;
                    $b->trangthai = $l->trangthai;

                    $b->tuan = (string)$currentWeek2;
                    $b->phong = $b->tenphong;
                    $b->hocky = $b->hocky;

                    $weekday = date('l', strtotime($b->ngay));
                    $weekday = strtolower($weekday);

                    switch ($weekday) {
                        case 'monday':
                            $weekday = 'Hai';
                            break;
                        case 'tuesday':
                            $weekday = 'Ba';
                            break;
                        case 'wednesday':
                            $weekday = 'Tư';
                            break;
                        case 'thursday':
                            $weekday = 'Năm';
                            break;
                        case 'friday':
                            $weekday = 'Sáu';
                            break;
                        case 'saturday':
                            $weekday = 'Bảy';
                            break;
                        default:
                            $weekday = 'CN';
                            break;
                    }

                    $b->thu = $weekday;

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = 'HỌC BÙ -' . $b->tenlop;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        return $lophocphan;
    }

    public function getPaidTuitionDetails($masv)
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $ttSv = Sinhvien::query()->select('id', 'masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')->where('masv', $masv)->first();

        $hoadonlist = Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id', 'namhoc', 'hocky', 'masv')->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->distinct()->get();

        $hocphi = DB::select('select a.*, b.* FROM table_hocphi AS a, table_hocphan AS b where a.hocphan_id =b.id AND a.masv = ?', [$masv]);

        foreach ($hoadonlist as $key => $item) {
            $hoadon = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [($nhHienhanh->id ?? null), $ttSv->nganh_id, $ttSv->khoahoc_id]);

            if (null == $hoadon) {
                continue;
            }
            $hoadon = $hoadon[0];

            if ($item->sobienlai) {
                $tongtien = 0;

                if ('' != $item->khoanthu_id) {
                    $khoankhac = DB::select(
                        'SELECT a.*, b.tenkhoanthu, b.mauso, b.kihieu FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND b.hocky = ? AND b.namhoc = ? AND a.masv LIKE ? AND a.khoanthu_id = ?',
                        [$item->hocky, $item->namhoc, $item->masv, $item->khoanthu_id]
                    );

                    if (count($khoankhac) > 0) {
                        $tongtien += $khoankhac[0]->sotien;
                    } else {
                        $khoankhac = DB::select(
                            'SELECT a.*, b.tenkhoanthu, b.mauso, b.kihieu FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND a.masv LIKE ? AND a.sobienlai = ?',
                            [$item->masv, $item->sobienlai]
                        );
                        $tongtien += $khoankhac[0]->sotien;
                    }
                }

                foreach ($hocphi as $h) {
                    if ($h->sobienlai == $item->sobienlai) {
                        $tongtien += (1 == $h->lanhoc) ? $hoadon->dongia_hocmoi * $h->soTC : $hoadon->dongia_hoclai * $h->soTC;
                    }
                }
            }
            $item->sotien = $tongtien;
        }

        return $hoadonlist;
    }

    public function getAcademicSummary($masv)
    {
        $hocvu = Hocvu::query()->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')->where('masv', $masv)
            ->orderBy('namhoc')->orderBy('hocky')->get()->toArray();

        return $hocvu;
    }

    public function getNews($type)
    {
        /*
        // Original commented out code regarding domain check
        $domain = $_SERVER['HTTP_HOST'];
        if ($domain == "172.16.27.184"){
            header("Location: /dbcl");
            die();
        }
        */

        try {
            $resultsNoibat = CacheHelper::get('home/noibat.json');
            $resultsTintucchung = $resultsNoibat;
            $resultsTintucctsv = CacheHelper::get('home/tintucctsv.json');
            $resultsTintuckhaothi = CacheHelper::get('home/tintuckhaothi.json');
            $resultsTintuckhtc = CacheHelper::get('home/tintuckhtc.json');
            $namhoc = CacheHelper::get('home/namhoc.json');

            $baonghi = DB::select('SELECT DISTINCT(a.tenlop), c.chucdanh, c.hodem, c.ten, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? ORDER BY b.ngaybaonghi DESC', [$namhoc[0]->id, $namhoc[0]->hocky]);

            $baobu = DB::select('SELECT DISTINCT(a.tenlop), b.tiet, c.chucdanh, c.hodem, c.ten, b.ngaybaobu, d.tenphong FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? ORDER BY ngaybaobu DESC', [$namhoc[0]->id, $namhoc[0]->hocky]);

            if ('noibat' == $type) {
                return $resultsNoibat;
            }

            if ('ctsv' == $type) {
                return $resultsTintucctsv;
            }

            if ('khaothi' == $type) {
                return $resultsTintuckhaothi;
            }

            if ('khtc' == $type) {
                return $resultsTintuckhtc;
            }

            if ('baonghi' == $type) {
                return $baonghi;
            }

            if ('baobu' == $type) {
                return $baobu;
            }

            return $resultsNoibat;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getNewsDetail($id)
    {
        // $results_noibat = CacheHelper::get('home/noibat.json'); // Unused in original?

        $sql = 'SELECT *, Title_l0 AS Title, DateUpdated AS UpdatedDate, ViewedCount AS Count, Content_l0 AS Content  FROM table_cms WHERE CmsID = ?';

        $cms = DB::select($sql, [$id]);

        if (0 == count($cms)) {
            return null;
        }

        $item = $cms[0];

        if ($item) {
            $count = DB::select('SELECT ViewedCount AS Count FROM table_cms WHERE CmsID = ?', [$id]);
            $dem = $count[0]->Count + 1;
            DB::update("UPDATE table_cms SET ViewedCount = $dem WHERE CmsID = $id");
        }

        return $item;
    }

    public function getStudentContactList($masv)
    {
        $ttSv = Sinhvien::query()->select('id', 'hodem', 'ten', 'masv', 'lopsh_id')->where('masv', $masv)->first();

        if (!$ttSv) {
            return [];
        }

        $db = DB::select('SELECT a.email as aemail, a.*, b.* FROM table_sinhvien AS a, table_lopsh AS b WHERE b.id = a.lopsh_id AND  a.lopsh_id=' . $ttSv->lopsh_id);

        $chitiet = CacheHelper::get('config/sinhvien_chitiet.json');

        // This logic seems inefficient (nested loop), but mimicking original behavior for now.
        if ($chitiet) {
            foreach ($db as $l) {
                foreach ($chitiet as $c) {
                    if ($l->masv == $c->masv) {
                        $l->dienthoai = $c->dienthoai;
                    }
                }
            }
        }

        return $db;
    }

    public function getTeacherContactList()
    {
        $ttGv = Giangvien::query()->select('hodem', 'ten', 'phone', 'chucdanh', 'email', 'username', 'scv', 'scholar')->orderByRaw("FIELD(chucdanh , 'ThS', 'TS', 'PGS.TS') DESC")
            ->where('email', '<>', '')
            ->where('phone', '<>', '')
            ->get()->toArray();

        return $ttGv;
    }

    public function checkMaSVByZaloID($zaloId)
    {
        $zalo = DB::select('SELECT masv FROM table_zalo_connect WHERE zalo_id_sinhvien = ?', [$zaloId]);

        if (null == $zalo || 0 == count($zalo)) {
            return null;
        }

        return $zalo[0]->masv;
    }

    public function checkStudentByPhone($phone)
    {
        $phone2 = DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->where('table_sinhvien_chitiet.dienthoai', $phone)
            ->first();

        if (null == $phone2) {
            $phone2 = DB::table('table_sinhvien')
                ->where('table_sinhvien.dienthoai', $phone)
                ->first();
        }

        $siso = $phone2 ? true : false;

        if ($siso) {
            $connect = DB::table('table_zalo_connect')->where('table_zalo_connect.masv', $phone2->masv)->first();

            if (null != $connect) {
                $siso = [];
                $siso[] = $phone2->masv;
                $siso[] = $connect->zalo_id_sinhvien;
            } else {
                $siso = $phone2->masv;
            }
        }

        return $siso;
    }

    public function registerZaloConnection($masv, $userId)
    {
        $insert = DB::table('table_zalo_connect')->insert([
            'masv' => $masv,
            'zalo_id_sinhvien' => $userId,
            'created_at' => Carbon::now(),
        ]);

        return $insert;
    }

    public function getNamHocHocKy()
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'hienhanh')->where('trangthai', 0)->get()->toArray();

        return $namhoc;
    }

    public function getNamHocList()
    {
        $nhHienhanh = DB::select('SELECT * FROM table_namhoc_hocky');

        return $nhHienhanh;
    }

    public function getClassList()
    {
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop')->get()->toArray();

        return $lopsh;
    }

    public function getTeacherInfo($id)
    {
        $info = DB::select('SELECT b.chucdanh, b.hodem, b.ten, b.email FROM table_lopsh AS a, table_giangvien AS b WHERE a.gv_id = b.id AND a.id = ' . $id);

        if (count($info) > 0) {
            return $info[0];
        }

        return null;
    }
}

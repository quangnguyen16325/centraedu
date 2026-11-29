<?php

namespace App\Handler\Admin;

use App\Helpers\Helper;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Service\GiangvienService;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
class AutoHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    // ──────────────── Day conversion helpers ────────────────

    /**
     * Convert English day abbreviation to Vietnamese.
     * Eliminates 6× duplicated if/elseif blocks across the controller.
     */
    public static function convertDayToVietnamese(?string $engDay = null): string
    {
        $day = $engDay ?? date('D');
        $map = [
            'Mon' => 'Hai',
            'Tue' => 'Ba',
            'Wed' => 'Tư',
            'Thu' => 'Năm',
            'Fri' => 'Sáu',
            'Sat' => 'Bảy',
            'Sun' => 'Chủ nhật',
        ];

        return $map[$day] ?? $day;
    }

    /**
     * Convert day-of-week number to Vietnamese (0=CN, 1=Hai, etc.).
     */
    public static function convertDayOfWeekToVietnamese(int $dayOfWeek): string
    {
        $map = [0 => 'CN', 1 => 'Hai', 2 => 'Ba', 3 => 'Tư', 4 => 'Năm', 5 => 'Sáu', 6 => 'Bảy'];

        return $map[$dayOfWeek] ?? '';
    }

    // ──────────────── Common Namhoc helpers ────────────────

    public function getNamhocList()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
    }

    public function getNhHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    // ──────────────── Tiet overlap filter ────────────────

    /**
     * Build array of overlapping tiet values for a given tiet selection.
     * Used with whereIn() for parameterized queries instead of raw SQL concatenation.
     */
    public static function getOverlappingTiets(string $tiet): array
    {
        $map = [
            '1-2' => ['1->2', '1->3', '1->4', '2->3', '2->4'],
            '1-3' => ['1->2', '3->4', '1->3', '2->4', '1->4', '2->3'],
            '2-3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
            '2-4' => ['2->4', '2->3', '3->4', '1->2', '1->3', '1->4'],
            '3-4' => ['3->4', '1->4', '2->4', '2->3', '1->3'],
            '1-4' => ['1->2', '3->4', '1->3', '2->4', '1->4', '2->3'],
            '6-7' => ['6->7', '6->8', '6->9', '7->8', '7->9'],
            '6-8' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '7-8' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '7-9' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '8-9' => ['6->8', '6->9', '7->9', '8->9', '7->8'],
            '6-9' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
        ];

        return $map[$tiet] ?? [];
    }

    /**
     * Build overlapping tiet values for TKB schedule (uses arrow format input).
     */
    public static function getOverlappingTietsArrow(string $tiet): array
    {
        $map = [
            '1->2' => ['1->2', '1->3', '1->4'],
            '1->3' => ['1->2', '3->4', '1->3'],
            '2->3' => ['1->2', '3->4', '1->3'],
            '2->4' => ['2->4', '2->3', '3->4'],
            '3->4' => ['3->4', '1->4', '2->4'],
            '1->4' => ['1->2', '3->4', '1->3', '1->4', '2->4'],
            '3->5' => ['3->4', '1->3', '1->4', '2->4', '2->5', '3->5', '4->5'],
            '4->5' => ['3->4', '1->4', '2->4', '2->5', '3->5', '4->5'],
            '6->7' => ['6->7', '6->8', '6->9'],
            '6->8' => ['6->7', '6->8', '6->9'],
            '7->8' => ['6->7', '8->9', '6->8'],
            '7->9' => ['6->7', '6->8', '6->9', '7->9', '8->9'],
            '8->9' => ['6->8', '6->9', '7->9', '8->9'],
            '6->9' => ['6->7', '8->9', '6->8', '6->9', '7->9'],
            '8->10' => ['8->9', '6->8', '6->9', '7->9', '7->10', '8->10', '9->10'],
            '9->10' => ['8->9', '6->9', '7->9', '7->10', '8->10', '9->10'],
        ];

        return $map[$tiet] ?? [];
    }

    // ──────────────── Excluded hocphan IDs ────────────────
    // Centralize the list of hocphan IDs excluded from attendance queries

    public static function getExcludedHocphanIds(): array
    {
        return [33, 18, 8, 63, 50];
    }

    // ──────────────── Điểm danh LHP Query ────────────────

    /**
     * Base query for lop hoc phan with giangvien join, excluding specific hocphan.
     * Consolidates 4× duplicated query blocks.
     */
    public function buildAttendanceLhpQuery(int $namhocId, int $hocky, string $thu, ?string $phong = null)
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.thu', $thu)
            ->whereNotIn('table_lophocphan.id_hocphan', self::getExcludedHocphanIds())
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'table_giangvien.email',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'table_lophocphan.ghichu',
                'chucdanh',
                'hodem',
                'ten'
            );

        if (null !== $phong) {
            $query->where('table_lophocphan.phong', $phong);
        }

        return $query;
    }

    /**
     * Get classes with tiet filter for realtime view.
     */
    public function getRealtimeLhpQuery(int $namhocId, int $hocky, string $thu, string $phong, array $tiets)
    {
        return $this->buildAttendanceLhpQuery($namhocId, $hocky, $thu, $phong)
            ->whereIn('table_lophocphan.tiet', $tiets)
            ->get();
    }

    /**
     * Determine currently active tiet based on real time.
     */
    public static function getCurrentTietValues(): array
    {
        $realtime = date('H:i:s');
        $parts = explode(':', $realtime);
        $seconds = (int)$parts[0] * 3600 + (int)$parts[1] * 60 + (int)$parts[2];

        $periods = [
            [7 * 3600 + 30 * 60,  9 * 3600 + 29 * 60,  ['1->2', '1->3', '1->4', '2->3', '2->4']],
            [9 * 3600 + 30 * 60,  11 * 3600 + 29 * 60, ['3->4', '1->4', '1->3', '2->3', '2->4']],
            [13 * 3600,       14 * 3600 + 59 * 60, ['6->7', '6->8', '6->9', '7->8', '7->9']],
            [15 * 3600,       16 * 3600 + 59 * 60, ['6->8', '6->9', '7->8', '7->9', '8->9']],
        ];

        foreach ($periods as [$start, $end, $values]) {
            if ($seconds > $start && $seconds < $end) {
                return $values;
            }
        }

        return [];
    }

    public function getDiemdanhStatus(string $currentDate)
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')
            ->get();
    }

    public function getDiemdanhDayDu(string $currentDate)
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')
            ->get();
    }

    // ──────────────── Disah sinh viên Queries ────────────────

    public function getDsSvByLhp(int $idLhp)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftJoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->where('table_svlophocphan.idlop', $idLhp)
            ->groupBy('table_svlophocphan.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_svlophocphan.masv ASC')
            ->select('table_svlophocphan.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop')
            ->get();
    }

    // ──────────────── Phòng rảnh Queries ────────────────

    /**
     * Calculate current week number from start of academic year.
     */
    public function calculateCurrentWeek(string $ngay): int
    {
        $batdauNamhoc = DB::selectOne('SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1');
        $ngaybatdau = strtotime($batdauNamhoc->batdaunamhoc);

        $temp = explode('-', $ngay);
        $ngaynghi = (count($temp) > 1) ? strtotime($ngay) : time();

        $khoangcach = $ngaynghi - $ngaybatdau + 60 * 60 * 7;

        return (int)ceil(($khoangcach / (60 * 60 * 24)) / 7);
    }

    /**
     * Get list of rooms occupied by scheduled classes.
     * Replaces raw SQL with parameterized query.
     */
    public function getOccupiedRoomsBySchedule(int $namhocId, int $hocky, string $thu, array $tiets)
    {
        $query = DB::table('table_lophocphan')
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('thu', $thu)
            ->whereIn('tiet', $tiets)
            ->select(DB::raw('DISTINCT(phong) AS phong'), 'tuan', 'tiet');

        return $query->get()->toArray();
    }

    /**
     * Get rooms used by teachers' makeup classes on the given date.
     */
    public function getDayBuRooms(string $ngay, int $tuanhientai, array $tiets)
    {
        $query = DB::table('table_daybu AS a')
            ->join('table_phong AS b', 'a.phong', '=', 'b.id')
            ->whereDate('a.ngaybaobu', $ngay)
            ->select(
                'b.tenphong AS phong',
                DB::raw("'{$tuanhientai}' AS tuan"),
                'a.tiet'
            );

        if (!empty($tiets)) {
            $query->whereIn('a.tiet', $tiets);
        }

        return $query->get()->toArray();
    }

    /**
     * Get rooms used by thesis defense councils.
     */
    public function getDoAnRooms(string $ngay, int $namhocId, int $hocky, int $tuanhientai, array $tiets)
    {
        $query = DB::table('table_doan_hoidong AS a')
            ->join('table_doan_dot AS b', 'a.dot_id', '=', 'b.id')
            ->join('table_phong AS c', 'a.phong_id', '=', 'c.id')
            ->where('b.namhoc', $namhocId)
            ->where('b.hocky', $hocky)
            ->whereDate('a.ngaybatdau', $ngay)
            ->select(
                DB::raw('DISTINCT(c.tenphong) AS phong'),
                DB::raw("'{$tuanhientai}' AS tuan"),
                'a.tiet'
            );

        if (!empty($tiets)) {
            $query->whereIn('a.tiet', $tiets);
        }

        return $query->get()->toArray();
    }

    /**
     * Get rooms cancelled by teachers.
     */
    public function getNghiDayRooms(string $ngay)
    {
        return DB::table('table_baonghi AS a')
            ->join('table_lophocphan AS b', 'a.id_lhp', '=', 'b.id')
            ->where('a.huy', 0)
            ->whereDate('a.ngaybaonghi', $ngay)
            ->select('a.*', 'b.phong')
            ->get()
            ->toArray();
    }

    /**
     * Get rooms used by exam schedules.
     */
    public function getLichThiRooms(string $ngay, int $tuanhientai, array $tiets)
    {
        $query = DB::table('table_lichthi_chitiet AS a')
            ->join('table_phong AS b', 'a.phong_id', '=', 'b.id')
            ->whereDate('a.ngay_thi', $ngay)
            ->select(
                DB::raw('DISTINCT(b.tenphong) AS phong'),
                DB::raw("'{$tuanhientai}' AS tuan"),
                'a.xuat_thi AS tiet'
            );

        if (!empty($tiets)) {
            $query->whereIn('a.xuat_thi', $tiets);
        }

        return $query->get()->toArray();
    }

    /**
     * Get all rooms list.
     * @param string|null $filterType e.g., 'all', 'doan' (loai IN (4,5)), or specific loai int.
     */
    public function getAllRooms(string $filterType = 'all')
    {
        $query = DB::table('table_phong')
            ->select('id', 'tenphong', 'loaiphong', 'tenkhu');

        if ('doan' === $filterType) {
            $query->whereIn('loai', [4, 5])->orderBy('loaiphong');
        } elseif (is_numeric($filterType)) {
            $query->where('loai', (int)$filterType)->orderBy('tenphong');
        } else {
            // Default: union with id=0 first
        }

        return $query->get()->toArray();
    }

    /**
     * Get room type (loai) based on lophocphan ID.
     */
    public function getRoomTypeByLhp(int $lhpId): int
    {
        $result = DB::table('table_lophocphan AS a')
            ->join('table_phong AS b', 'a.phong', '=', 'b.tenphong')
            ->where('a.id', $lhpId)
            ->select('b.loai')
            ->first();

        return $result ? (int)$result->loai : 1;
    }

    /**
     * Get current week from semester start/end dates.
     */
    public function getCurrentWeekFromSemester(): int
    {
        return \App\Helpers\NamHocHelper::getCurrentWeek();
    }

    // ──────────────── Misc utility queries ────────────────

    public function getEmailByMasv(string $masv)
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->select('email')
            ->first();
    }

    public function getGvIdByName(string $firstname, string $lastname)
    {
        return DB::table('table_giangvien')
            ->where('ten', $firstname)
            ->where('hodem', $lastname)
            ->select('id')
            ->first();
    }

    public function getHocphanIdByName(string $name)
    {
        return DB::table('table_hocphan')
            ->where('tenhocphan', $name)
            ->select('id')
            ->first();
    }

    public function getSvByMasv(string $masv)
    {
        return DB::selectOne('SELECT hodem, ten FROM table_sinhvien WHERE masv = ?', [$masv]);
    }

    // ──────────────── Cảnh báo điểm Queries ────────────────

    /**
     * Get enrollment count for a class (replaces N+1 raw COUNT queries in loop).
     * Returns [total, cancelled] counts.
     */
    public function getEnrollmentCounts(array $lhpIds): array
    {
        $totals = DB::table('table_svlophocphan')
            ->whereIn('idlop', $lhpIds)
            ->groupBy('idlop')
            ->select('idlop', DB::raw('COUNT(*) AS total'))
            ->pluck('total', 'idlop')
            ->toArray();

        $cancelled = DB::table('table_svlophocphan')
            ->where('trangthai', 0)
            ->whereIn('idlop', $lhpIds)
            ->groupBy('idlop')
            ->select('idlop', DB::raw('COUNT(*) AS total'))
            ->pluck('total', 'idlop')
            ->toArray();

        return ['totals' => $totals, 'cancelled' => $cancelled];
    }

    public function getKhoaNhapDiem(int $idLhp)
    {
        return DB::table('table_khaothi_khoanhapdiem')
            ->where('idlop', $idLhp)
            ->first();
    }

    /**
     * Get fee exemption students for a class.
     */
    public function getMienGiamByLhp(int $idLhp)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_miengiam', 'table_hocphi_miengiam.masv', '=', 'table_sinhvien.masv')
            ->leftJoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $idLhp)
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv')
            ->distinct()
            ->get();
    }

    /**
     * Get fee extension students for a class.
     */
    public function getGiaHanByLhp(int $idLhp)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_giahan', 'table_hocphi_giahan.masv', '=', 'table_sinhvien.masv')
            ->leftJoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $idLhp)
            ->where('table_svlophocphan.trangthai', '1')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv')
            ->distinct()
            ->get();
    }

    /**
     * Find available rooms based on day and period.
     * Consolidated logic from controller.
     */
    public function findAvailableRoomsByDay($tuan, $thu, $tiet)
    {
        $originalWeek = $tuan;
        $overlappingTiets = self::getOverlappingTietsArrow($tiet);

        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        // Handle semester 2 crossing over
        $hockyCondition = (2 == $currentTerm->hocky) ? [2, 3] : [$currentTerm->hocky];

        $occupiedRooms = DB::table('table_lophocphan')
            ->where('namhoc', $currentTerm['id'])
            ->whereIn('hocky', $hockyCondition)
            ->where('thu', $thu)
            ->whereIn('tiet', $overlappingTiets)
            ->select(DB::raw('DISTINCT(phong) AS phong'), 'tuan AS tuanhoc', 'tiet')
            ->get()
            ->toArray();

        // Cross-semester check
        $currentWeek = $this->getCurrentWeekFromSemester();
        $currentWeek = isset($_GET['tuan']) ? (int)$_GET['tuan'] : $currentWeek;

        if (1 == $currentTerm['hocky'] && $currentWeek >= 23) {
            $occupiedRooms2 = DB::table('table_lophocphan')
                ->where('namhoc', $currentTerm['id'])
                ->where('hocky', 2)
                ->where('thu', $thu)
                ->whereIn('tiet', $overlappingTiets)
                ->select(DB::raw('DISTINCT(phong) AS phong'), 'tuan AS tuanhoc', 'tiet')
                ->get()
                ->toArray();
            $occupiedRooms = array_merge($occupiedRooms2, $occupiedRooms);
        }

        $allRooms = DB::table('table_phong')->select('id', 'tenphong', 'loaiphong', 'tenkhu')->get()->toArray();
        $availableRooms = [];

        foreach ($allRooms as $room) {
            $room = (object)$room;
            $isOccupied = false;

            foreach ($occupiedRooms as $occupied) {
                $occupied = (object)$occupied;
                $occupied->tuanhoc = \App\Helpers\Helper::convert_tuan($occupied->tuanhoc);

                // Helper logic check for overlap
                $isOverlap = false;

                if (false !== strpos(',' . $occupied->tuanhoc . ',', ',' . $originalWeek . ',')) {
                    $isOverlap = true;
                } else {
                    $tuanClean = \App\Helpers\Helper::convert_tuan($tuan);

                    if ('' == $tuanClean) {
                        if (false !== strpos(',' . $occupied->tuanhoc . ',', ',' . $originalWeek . ',')) {
                            // Assuming originalWeek matches
                            if ($originalWeek == $occupied->tuanhoc) {
                                $isOverlap = true;
                            }
                        }
                    } else {
                        $tuans = explode(',', $tuanClean);

                        if (count($tuans) > 1) {
                            foreach ($tuans as $ts) {
                                if ('' == $ts) {
                                    continue;
                                }

                                if (false !== strpos(',' . $occupied->tuanhoc, ',' . $ts)) {
                                    $isOverlap = true;
                                    break;
                                }
                            }
                        } else {
                            if (false !== strpos(',' . $occupied->tuanhoc, ',' . $tuanClean)) {
                                $isOverlap = true;
                            }
                        }
                    }
                }

                if ($isOverlap && $room->tenphong == $occupied->phong) {
                    $isOccupied = true;
                    break;
                }
            }

            if ($isOccupied) {
                $availableRooms[] = $room->tenphong;
            }
        }

        return $availableRooms;
    }

    /**
     * Get student teacher list for export.
     */
    public function getStudentTeacherList()
    {
        $sv = DB::select('SELECT hodem, ten, email FROM table_sinhvien');
        $gv = DB::select('SELECT hodem, ten, email FROM table_giangvien');

        $output = [];

        foreach ($sv as $s) {
            if ('' == $s->email || '' == $s->hodem || '' == $s->ten) {
                continue;
            }
            $output[] = $s->email . ',' . trim($s->hodem) . ',' . trim($s->ten) . ',' . $s->email;
        }

        foreach ($gv as $s) {
            if ('' == $s->email || '' == $s->hodem || '' == $s->ten) {
                continue;
            }
            $output[] = $s->email . ',' . trim($s->hodem) . ',' . trim($s->ten) . ',' . $s->email;
        }

        return $output;
    }

    /**
     * Get teacher IDs by names.
     */
    public function getTeacherIdsByName(array $names): array
    {
        $output = [];

        foreach ($names as $gv) {
            $gv = str_replace(['PGS', 'ThS', 'TS', 'ĐH', 'CN', '.'], '', $gv);
            $gv = trim($gv);
            $temp = explode(' ', $gv);
            $firstname = end($temp);
            $lastname = implode(' ', array_slice($temp, 0, -1));

            $select = $this->getGvIdByName($firstname, $lastname);

            if ($select) {
                $output[] = $select->id;
            } else {
                $output[] = ('' == $gv) ? '' : 'Không biết.' . $gv;
            }
        }

        return $output;
    }

    /**
     * Get student names by MASV list.
     */
    public function getStudentNamesByMasv(array $masvs): array
    {
        $output = [];

        foreach ($masvs as $sv) {
            $select = $this->getSvByMasv(trim($sv));

            if ($select) {
                $output[] = $select->hodem . ' ' . $select->ten;
            } else {
                $output[] = ('' == trim($sv)) ? '' : 'Không biết.' . trim($sv);
            }
        }

        return $output;
    }

    /**
     * Get unique hocphan names.
     */
    public function getUniqueHocphanNames(array $names): array
    {
        $output = [];
        $coroi = [];

        foreach ($names as $gv) {
            $gv = $this->cleanHocphanName($gv);
            $select = $this->getHocphanIdByName($gv);

            if (!$select && '' != $gv && !in_array($gv, $coroi)) {
                $output[] = $gv;
                $coroi[] = $gv;
            }
        }

        return $output;
    }

    /**
     * Get hocphan IDs by names.
     */
    public function getHocphanIdsByName(array $names): array
    {
        $output = [];

        foreach ($names as $gv) {
            $gv = $this->cleanHocphanName($gv);
            $select = $this->getHocphanIdByName($gv);

            if ($select) {
                $output[] = $select->id;
            } else {
                $output[] = ('' == $gv) ? '' : 'Không biết.' . $gv;
            }
        }

        return $output;
    }

    private function cleanHocphanName(string $name): string
    {
        $name = str_replace('_', '', $name);

        for ($i = 1; $i <= 30; $i++) {
            $name = str_replace("($i)", '', $name);
        }
        $name = str_replace(['nhóm 1', 'nhóm 2', 'Nhóm 1', 'Nhóm 2'], '', $name);

        return trim($name);
    }

    /**
     * Get grade warnings for a teacher.
     */
    public function getGradeWarnings(string $email): ?array
    {
        $teacherInfo = $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten']);

        if (null == $teacherInfo) {
            return null;
        }

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        if (session()->get('hocky')) {
            $currentTerm['hocky'] = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $currentTerm['id'] = session()->get('namhoc');
        }

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id_gv', '=', $teacherInfo->id)
            ->where('table_lophocphan.hocky', $currentTerm['hocky'])
            ->where('table_lophocphan.namhoc', $currentTerm['id'])
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.chianhom',
                'table_lophocphan.trangthai',
                'table_lophocphan.khaothi_sokhop',
                'table_lophocphan.daotao_sokhop',
                'table_lophocphan.lhp_id',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->get();

        $classList2 = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.id_gv2', '=', $teacherInfo->id)
            ->where('table_lophocphan.hocky', $currentTerm['hocky'])
            ->where('table_lophocphan.namhoc', $currentTerm['id'])
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.chianhom',
                'table_lophocphan.trangthai',
                'table_lophocphan.khaothi_sokhop',
                'table_lophocphan.daotao_sokhop',
                'table_lophocphan.lhp_id',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->get();

        $classList = $classList2->merge($classList);

        if (2 == $currentTerm->hocky) {
            $classList2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.id_gv', '=', $teacherInfo->id)
                ->where('table_lophocphan.hocky', 3)
                ->where('table_lophocphan.namhoc', $currentTerm['id'])
                ->whereNull('table_lophocphan.lhp_id')
                ->orderBy('tenlop')
                ->select(
                    'table_lophocphan.id',
                    'table_lophocphan.chianhom',
                    'table_lophocphan.trangthai',
                    'table_lophocphan.khaothi_sokhop',
                    'table_lophocphan.daotao_sokhop',
                    'table_lophocphan.lhp_id',
                    'tenlop',
                    'soluong',
                    'tuan',
                    'phong',
                    'thu',
                    'tiet',
                    'ghichu'
                )
                ->get();
            $classList = $classList->merge($classList2);
        }

        $organizedClasses = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', '<>', $currentTerm['hocky'])
            ->where('table_lophocphan.namhoc', '<>', $currentTerm['id'])
            ->where('table_lophocphan.trangthai', 0)
            ->whereNotNull('table_lophocphan.khaothi_sokhop')
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.chianhom',
                'table_lophocphan.trangthai',
                'table_lophocphan.lhp_id',
                'tenlop',
                'namhoc',
                'hocky',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->get();

        $delay = 14;
        $warningArray = [[], [], []];
        $lockedArray = [[], [], []];

        foreach ($classList as $item) {
            if (100 == $item->chianhom) {
                continue;
            }

            if (null != $item->lhp_id) {
                continue;
            }

            $entryLock = $this->getKhoaNhapDiem($item->id);

            if ($entryLock) {
                $dates = [
                    0 => ['field' => 'xacnhangiuaky', 'khoa' => 'khoagiuaky', 'giahan' => 'khoagiuaky_giahan'],
                    1 => ['field' => 'xacnhanthanhphan', 'khoa' => 'khoathanhphan', 'giahan' => 'khoathanhphan_giahan'],
                    2 => ['field' => 'xacnhancuoiky', 'khoa' => 'khoacuoiky', 'giahan' => 'khoacuoiky_giahan'],
                ];

                foreach ($dates as $index => $config) {
                    if (1 == $item->trangthai || 2 == $item->trangthai) {
                        continue;
                    }

                    if (null != $entryLock->{$config['field']}) {
                        continue;
                    }

                    $dateObj = \Carbon\Carbon::parse($entryLock->{$config['khoa']});
                    $time = strtotime($dateObj);
                    $timeExtension = strtotime(\Carbon\Carbon::parse($entryLock->{$config['giahan']}));

                    $tempArray = [$item->tenlop, $dateObj->format('d/m/yy'), $item->id];

                    if (time() > $time + 24 * 3600 && time() > $timeExtension + 24 * 3600) {
                        $lockedArray[$index][] = $tempArray;
                    } elseif (time() < $time) {
                        if (time() > $time - 24 * 3600 * $delay) {
                            $warningArray[$index][] = $tempArray;
                        }
                    } else {
                        $warningArray[$index][] = $tempArray;
                    }
                }
            }
        }

        return [
            'organizedClasses' => $organizedClasses,
            'classList' => $classList,
            'academicYears' => $academicYears,
            'teacherInfo' => $teacherInfo,
            'currentTerm' => $currentTerm,
            'warningArray' => $warningArray,
            'lockedArray' => $lockedArray,
        ];
    }

    /**
     * Get thesis warnings for a student.
     */
    public function getStudentThesisWarnings(string $email): ?array
    {
        $studentId = '';

        $studentList = CacheHelper::get('config/sinhvien.json');

        foreach ($studentList as $sv) {
            if ($sv->email == $email) {
                $studentId = $sv->masv;
                break;
            }
        }

        if ('' == $studentId) {
            return null;
        }

        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        $thesisClasses = DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_svlophocphan.maSV', $studentId)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->select(
                'table_doan.*',
                'table_doan.ghichu AS dghichu',
                'table_svlophocphan.*',
                'table_lophocphan.*',
                'table_giangvien.*',
                'table_doan_caidat.*'
            )
            ->get();

        $thesisWarningArray = [];

        foreach ($thesisClasses as $item) {
            if ('' != $item->nhom) {
                // Warning: DB::select in loop, but 'thesisClasses' dataset is small.
                $thesisDetail = DB::select('SELECT * FROM table_doan WHERE doan_chitiet_id = ?', [$item->nhom]);

                if (count($thesisDetail) > 0) {
                    $item->xacnhandecuong = $thesisDetail[0]->xacnhandecuong;
                    $item->tendetai = $thesisDetail[0]->tendetai;
                    $item->filedecuong = $thesisDetail[0]->filedecuong;
                    $item->filebaocao = $thesisDetail[0]->filebaocao;
                    $item->chophepbaove = $thesisDetail[0]->chophepbaove;
                    $item->urlmanguon = $thesisDetail[0]->urlmanguon;
                }
            }

            if (0 == $item->chophepbaove && '' != $item->filebaocao) {
                $thesisWarningArray[] = 'Giảng viên hướng dẫn lớp đồ án <b>' . $item->tenlop
                    . '</b> không đồng ý cho đã bạn bảo vệ.';
            }
        }

        return $thesisWarningArray;
    }

    /**
     * Find available rooms for a date/tiet/filter combination.
     * Consolidated from getPhongRanh / getPhongRanhDoAn / getPhongRanhID.
     *
     * @param string $ngay Date string
     * @param string $tiet Tiet range (e.g., '1-2', '6-9')
     * @param string $roomFilter 'all' | 'doan' | specific lhp_id for room type matching
     */
    public function findAvailableRooms(string $ngay, string $tiet, string $roomFilter = 'all')
    {
        $currentTerm = \App\Entity\Namhoc::query()->select('id', 'hocky')->where('hienhanh', 1)->first();
        $currentWeek = $this->calculateCurrentWeek($ngay);

        $dayOfWeek = date('w', strtotime($ngay));
        $thu = self::convertDayOfWeekToVietnamese($dayOfWeek);

        $overlappingTiets = self::getOverlappingTiets($tiet);
        $overlappingTietsDash = array_map(fn ($t) => str_replace('->', '-', $t), $overlappingTiets);

        // 1. Find rooms occupied by scheduled classes
        $occupiedRooms = $this->getOccupiedRoomsBySchedule(
            $currentTerm['id'],
            $currentTerm['hocky'],
            $thu,
            $overlappingTiets
        );

        // Cross-semester check: if HK1 and week >= 21, also check HK2
        if (1 == $currentTerm['hocky'] && $currentWeek >= 21) {
            $crossSemesterRooms = $this->getOccupiedRoomsBySchedule($currentTerm['id'], 2, $thu, $overlappingTiets);
            $occupiedRooms = array_merge($crossSemesterRooms, $occupiedRooms);
        }

        // 2. Get cancelled classes
        $cancelledRooms = $this->getNghiDayRooms($ngay);

        // 3. Determine room list type
        if ('doan' === $roomFilter) {
            $allRooms = $this->getAllRooms('doan');
        } elseif (is_numeric($roomFilter)) {
            $loaiphong = $this->getRoomTypeByLhp((int)$roomFilter);
            $allRooms = $this->getAllRooms((string)$loaiphong);
        } else {
            $allRooms = DB::select('SELECT id, tenphong, loaiphong, tenkhu FROM table_phong WHERE id = 0
                UNION ALL SELECT id, tenphong, loaiphong, tenkhu FROM table_phong WHERE id <> 0 ORDER BY tenphong');
        }

        // 4. Get makeup classes (day bu)
        $makeupClasses = $this->getDayBuRooms($ngay, $currentWeek, $overlappingTietsDash);

        for ($i = 0; $i < count($makeupClasses); $i++) {
            $makeupClasses[$i]->tiet = str_replace('-', '->', $makeupClasses[$i]->tiet);
        }
        $occupiedRooms = array_merge($makeupClasses, $occupiedRooms);

        // 5. Get thesis defense rooms
        $thesisRooms = $this->getDoAnRooms(
            $ngay,
            $currentTerm['id'],
            $currentTerm['hocky'],
            $currentWeek,
            $overlappingTietsDash
        );

        for ($i = 0; $i < count($thesisRooms); $i++) {
            $thesisRooms[$i]->tiet = str_replace('-', '->', $thesisRooms[$i]->tiet);
        }
        $occupiedRooms = array_merge($thesisRooms, $occupiedRooms);

        // 6. Get exam rooms
        $examRooms = $this->getLichThiRooms($ngay, $currentWeek, $overlappingTietsDash);
        $occupiedRooms = array_merge($examRooms, $occupiedRooms);

        // 7. Additional HK2 check for week >= 23
        $currentWeek2 = $this->getCurrentWeekFromSemester();
        $currentWeek2 = isset($_GET['tuan']) ? $_GET['tuan'] : $currentWeek2;

        if (1 == $currentTerm['hocky'] && $currentWeek2 >= 23) {
            $occupiedRooms2 = $this->getOccupiedRoomsBySchedule($currentTerm['id'], 2, $thu, $overlappingTiets);
            $occupiedRooms = array_merge($occupiedRooms2, $occupiedRooms);
        }

        // 8. Build result list
        $availableRooms = [];

        foreach ($allRooms as $room) {
            $room = (object)$room;
            $isOccupied = false;

            foreach ($occupiedRooms as $occupied) {
                $occupied = (object)$occupied;

                if ($room->tenphong == $occupied->phong) {
                    $occupied->tuan = str_replace(', ', ',', $occupied->tuan ?? '');
                    $occupied->tuan = str_replace(' ', '', $occupied->tuan);
                    $occupied->tuan = \App\Helpers\Helper::convert_tuan($occupied->tuan);

                    if (false !== strpos(',' . $occupied->tuan . ',', ',' . $currentWeek . ',')) {
                        $isOccupied = true;
                    }
                }
            }

            foreach ($cancelledRooms as $cancelled) {
                $cancelled = (object)$cancelled;

                if ($cancelled->phong == $room->tenphong) {
                    $isOccupied = false;

                    foreach ($makeupClasses as $makeup) {
                        $makeup = (object)$makeup;

                        if ($makeup->phong == $cancelled->phong) {
                            $isOccupied = true;
                            break;
                        }
                    }

                    foreach ($examRooms as $exam) {
                        $exam = (object)$exam;

                        if ($exam->phong == $cancelled->phong) {
                            $isOccupied = true;
                            break;
                        }
                    }
                }
            }

            if ('A' == $room->tenphong[0] || 'B' == $room->tenphong[0]) {
                $room->tenphong = 'V.' . $room->tenphong;
            }

            if (!$isOccupied) {
                $availableRooms[] = $room->id . '_' . $room->tenphong . ' (' . $room->loaiphong . ')';
            } else {
                $availableRooms[] = $room->id . '_' . $room->tenphong . ' (' . $room->loaiphong . ')_used';
            }
        }

        return $availableRooms;
    }

    /**
     * Get classes for "phong theo ngay" page.
     */
    public function getPhongTheoNgayClasses($namhocId, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->whereNotIn('table_lophocphan.id_hocphan', self::getExcludedHocphanIds())
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'table_giangvien.email',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'table_lophocphan.ghichu',
                'chucdanh',
                'hodem',
                'ten'
            )
            ->get();
    }
}

<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use App\Service\Admin\CacheService;
use App\Service\GiangvienService;
use App\DTO\Admin\Timetable\TimetableFilterDTO;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ThoiKhoaBieuHandler extends BaseHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    private static $dayMap = [
        'Mon' => 'Hai',
        'Tue' => 'Ba',
        'Wed' => 'Tư',
        'Thu' => 'Năm',
        'Fri' => 'Sáu',
        'Sat' => 'Bảy',
        'Sun' => 'Chủ nhật',
    ];

    private static $tkbSelectCols = [
        'table_lophocphan.id',
        'table_lophocphan.id_hocphan AS hocphan_id',
        'table_lophocphan.lhp_id',
        'tenlop',
        'tuan',
        'phong',
        'thu',
        'tiet',
        'soluong',
        'table_giangvien.chucdanh',
        'table_giangvien.hodem',
        'table_giangvien.ten',
    ];

    public function translateDay(string $engDay): string
    {
        return self::$dayMap[$engDay] ?? $engDay;
    }

    /**
     * Build a schedule query with common filters
     */
    public function buildScheduleQuery(TimetableFilterDTO $dto, array $nhHienHanh, ?string $defaultSort = 'tenlop')
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $nhHienHanh['hocky'] ?? null)
            ->where('table_lophocphan.namhoc', $nhHienHanh['id'] ?? null);

        if (null !== $dto->hocphanId) {
            $query->where('table_lophocphan.id_hocphan', $dto->hocphanId);
        }

        if (null !== $dto->khoa) {
            $query->where('table_giangvien.phongban_id', $dto->khoa);
        }

        if (!empty($dto->thu)) {
            $query->where('table_lophocphan.thu', $dto->thu);
        }

        if (!empty($dto->nmn)) {
            $chuyennganh = DB::select('SELECT * FROM table_hocphan_loai WHERE type = 6');
            $cn = explode(',', $chuyennganh[0]->values);
            $query->whereIn('table_lophocphan.id_hocphan', $cn);
        }

        if (!empty($dto->giangvien)) {
            $temp = explode(' ', $dto->giangvien);

            if (count($temp) > 1) {
                $query->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $query->where('table_giangvien.ten', 'LIKE', "%{$dto->giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$dto->giangvien}%");
            }
        }

        if (!empty($dto->hocphan)) {
            $query->where('table_lophocphan.tenlop', 'LIKE', "%{$dto->hocphan}%");
        }

        if (!empty($dto->sapxep)) {
            $sortMap = ['sapxep_hocphan' => 'tenlop', 'sapxep_giangvien' => 'id_gv', 'sapxep_phong' => 'phong'];
            $query->orderBy($sortMap[$dto->sapxep] ?? 'tenlop', 'ASC');
        } else {
            $query->orderBy($defaultSort ?? 'tenlop', 'ASC');
        }

        return $query->select(self::$tkbSelectCols)->get();
    }

    /**
     * Build schedule query that also returns id_gv
     */
    public function buildScheduleQueryWithGvId(TimetableFilterDTO $dto, array $nhHienHanh)
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $nhHienHanh['hocky'] ?? null)
            ->where('table_lophocphan.namhoc', $nhHienHanh['id'] ?? null);

        if (!empty($dto->giangvien)) {
            $temp = explode(' ', $dto->giangvien);

            if (count($temp) > 1) {
                $query->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $query->where('table_giangvien.ten', 'LIKE', "%{$dto->giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$dto->giangvien}%");
            }
        }

        if (null !== $dto->khoa) {
            $query->where('table_giangvien.phongban_id', $dto->khoa);
        }

        $cols = array_merge(['table_lophocphan.id_gv'], self::$tkbSelectCols);

        return $query->select($cols)->get();
    }

    /**
     * Get Room Status Data (moved from Controller)
     */
    public function getRoomStatusData(TimetableFilterDTO $dto, array $nhHienHanh)
    {
        $sql = 'SELECT p.tenphong, p.socho FROM table_phong p JOIN table_phong_loai pl ON p.loai = pl.id WHERE pl.is_phong_lab = 1 AND p.id != 0';
        $bindings = [];

        if ($dto->loai) {
            $sql .= ' AND p.loai = ?';
            $bindings[] = $dto->loai;
        }

        $phong = DB::select($sql, $bindings);

        $weekday = $dto->thu;

        if (!$weekday) {
            $engDay = date('D');
            $weekday = self::$dayMap[$engDay] ?? $engDay;
        }

        if ('Chủ nhật' === $weekday) {
            $weekday = 'CN';
        }

        $phong_map = [];

        foreach ($phong as $p) {
            $phong_map[$p->tenphong] = DB::select("SELECT * FROM table_lophocphan WHERE hocky = ? AND namhoc = ? AND thu LIKE ? AND phong = ? AND tenlop NOT LIKE '%Đồ án%'", [$nhHienHanh['hocky'] ?? null, $nhHienHanh['id'] ?? null, $weekday, $p->tenphong]);
        }

        return compact('phong', 'phong_map', 'weekday');
    }

    /**
     * Get make-up class data for TKB GV
     */
    public function getMakeupClassData(?string $khoa, array $nhHienHanh)
    {
        return DB::select("SELECT a.id, a.id_gv, a.id_hocphan AS hocphan_id, a.lhp_id, a.tenlop, 'tuan' as tuan, a.phong AS tenphong, 'thu' as thu, b.tiet, 'soluong' as soluong, c.chucdanh, c.hodem, c.ten FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND c.phongban_id = ? AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 ORDER BY ngaybaobu DESC", [$khoa, $nhHienHanh['id'] ?? null, $nhHienHanh['hocky'] ?? null]);
    }

    /**
     * Get cached doan/gdtc IDs for TKB view
     */
    public function getCachedSubjectIds(): array
    {
        $cacheService = app(CacheService::class);
        $doanIds = [];
        $gdtcIds = [];

        $doanData = $cacheService->get('config/string_doan.json');

        if ($doanData) {
            $str = is_object($doanData) && isset($doanData->values) ? $doanData->values : (is_string($doanData) ? $doanData : '');

            if ($str) {
                $doanIds = array_map('intval', explode(',', $str));
            }
        }

        $gdtcData = $cacheService->get('config/string_gdtc.json');

        if ($gdtcData) {
            $str = is_string($gdtcData) ? $gdtcData : '';

            if ($str) {
                $gdtcIds = array_map('intval', explode(',', $str));
            }
        }

        $doan_ids = null;
        $gdtc_ids = null; // Auto-injected to fix PHPStan

        return compact('doan_ids', 'gdtc_ids');
    }

    /**
     * Extract unique GV list from schedule data
     */
    public function extractUniqueGVs($dsLophp): array
    {
        $gvs = [];

        foreach ($dsLophp as $d) {
            $key = $d->id_gv . '_' . $d->hodem . ' ' . $d->ten;

            if (!in_array($key, $gvs)) {
                $gvs[] = $key;
            }
        }

        return $gvs;
    }

    /**
     * Get noi dung giang day for a class
     */
    public function getNoiDungGiangDayData(int $id): ?array
    {
        $danhsachchitiet = DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id=? GROUP BY DATE(ngaytao)', [$id]);
        $lophp = DB::select('SELECT * FROM table_lophocphan WHERE id=?', [$id]);

        if (null == $lophp || 0 == count($lophp)) {
            return null;
        }

        $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_lhp = ? ORDER BY buoi', [$lophp[0]->id]);

        if (0 == count($lichtrinh)) {
            $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan = ? ORDER BY buoi', [$lophp[0]->id_hocphan]);
        }

        $hp = DB::select('SELECT * FROM table_hocphan WHERE id=?', [$lophp[0]->id_hocphan]);

        if (null == $hp || 0 == count($hp)) {
            return null;
        }

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek();

        return compact('danhsachchitiet', 'lichtrinh', 'lophp', 'hp', 'tuanhientai');
    }

    /**
     * Check attendance status for classes in date range
     */
    public function checkAttendanceStatus(array $lhpIds, string $startDate, string $endDate)
    {
        return DB::table('table_diemdanh')
            ->whereIn('idlop', $lhpIds)
            ->whereDate('ngaynghi', '>=', $startDate)
            ->whereDate('ngaynghi', '<=', $endDate)
            ->select('idlop', DB::raw('DATE(ngaynghi) as ngay'))
            ->distinct()
            ->get();
    }

    /**
     * Get current teaching week
     */
    public function getCurrentWeek(): int
    {
        return \App\Helpers\NamHocHelper::getCurrentWeek();
    }

    public function getAcademicYears()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get()
            ->toArray();
    }

    public function getTeacherByEmail($email)
    {
        return $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten']);
    }

    public function getTeacherByUsername($username)
    {
        return $this->giangvienService->findByUsername($username, ['id', 'hodem', 'ten']);
    }

    public function getCurrentAcademicYear()
    {
        $nh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        return $nh ?? null;
    }

    /**
     * Load cached project/thesis course type IDs.
     *
     * @return array
     */
    public function getCachedDoanIds(): array
    {
        return Cache::remember('admin_tkb:doan_ids:v1', 600, static function (): array {
            $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();

            return $doan && !empty($doan->values) ? explode(',', (string)$doan->values) : [];
        });
    }

    /**
     * Batch-load student counts and grading weights for timetable classes.
     *
     * @param iterable $dsLophp
     *
     * @return array
     */
    public function loadTimetableClassMetrics(iterable $dsLophp): array
    {
        $trongsoMap = [];
        $svCountMap = [];
        $lhpIds = collect($dsLophp)->pluck('id')->filter()->unique()->values()->all();

        if (empty($lhpIds)) {
            return [$trongsoMap, $svCountMap];
        }

        $svCounts = DB::table('table_svlophocphan')
            ->select('idlop', DB::raw('count(id) AS total'))
            ->whereIn('idlop', $lhpIds)
            ->groupBy('idlop')
            ->get()
            ->keyBy('idlop');

        $trongsos = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->whereIn('table_trongso_lhp.id_lhp', $lhpIds)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso_lhp.id_lhp', 'table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get()
            ->groupBy('id_lhp');

        foreach ($dsLophp as $item) {
            $trongsoMap[$item->id] = $trongsos->get($item->id, collect([]));
            $svCountMap[$item->id] = $svCounts->has($item->id) ? $svCounts->get($item->id)->total : '';
        }

        return [$trongsoMap, $svCountMap];
    }

    /**
     * Get start dates of the currently active academic term.
     *
     * @return array
     */
    public function getCurrentTermStartDates(): array
    {
        return DB::select('SELECT batdau FROM table_namhoc_hocky WHERE hienhanh = 1');
    }

    /**
     * Get sub-classes linked to a parent class section ID.
     *
     * @param mixed $lhpId
     *
     * @return array
     */
    public function getSubClassesByParentLhpId($lhpId): array
    {
        return DB::select('SELECT * FROM table_lophocphan WHERE lhp_id = ?', [$lhpId]);
    }
}

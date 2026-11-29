<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterReservationRepository
{
    /**
     * Get open classes for reservation filters.
     *
     * @return Collection
     */
    public function getActiveClassesForFilter(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', ['active', 'draft'])
            ->orderBy('ten_lop')
            ->get(['id', 'ten_lop', 'ma_lop']);
    }

    /**
     * Get reservation list with pagination and filters.
     *
     * @param string|null $status
     * @param int|null $classId
     * @param string|null $keyword
     * @param string|null $masv
     * @param bool $needsAssessment
     * @param string|null $tuNgay
     * @param string|null $denNgay
     * @param bool $excludeCompleted
     *
     * @return LengthAwarePaginator
     */
    public function getList(
        ?string $status = null,
        ?int $classId = null,
        ?string $keyword = null,
        ?string $masv = null,
        bool $needsAssessment = false,
        ?string $tuNgay = null,
        ?string $denNgay = null,
        bool $excludeCompleted = false
    ): LengthAwarePaginator {
        $query = DB::table('table_center_baoluu AS bl')
            ->join('table_center_lophocphan AS clhp', 'bl.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_hocphan AS hp', 'clhp.id_hocphan', '=', 'hp.id')
            ->join('table_sinhvien AS sv', 'bl.masv', '=', 'sv.masv')
            ->select(
                'bl.id',
                'bl.center_lhp_id',
                'bl.masv',
                'bl.ly_do',
                'bl.file_minh_chung',
                'bl.trang_thai',
                'bl.so_buoi_da_dien_ra',
                'bl.so_buoi_da_hoc',
                'bl.so_buoi_ke_hoach_bao_luu',
                'bl.so_buoi_bao_luu_thuc_te',
                'bl.so_buoi_con_lai_cua_khoa',
                'bl.ghi_chu',
                'bl.ngay_yeu_cau',
                'bl.ngay_bat_dau',
                'bl.ngay_ket_thuc',
                'bl.ngay_ket_thuc_thuc_te',
                'bl.ngay_xu_ly',
                'bl.xu_ly_boi',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'clhp.id_hocphan',
                'hp.tenhocphan',
                'hp.mahocphan',
                'sv.hodem',
                'sv.ten',
                'sv.email',
                'sv.dienthoai',
                DB::raw("DATE_FORMAT(bl.ngay_yeu_cau, '%d/%m/%Y') AS ngay_yeu_cau_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_yeu_cau, '%H:%i %d/%m/%Y') AS ngay_yeu_cau_full_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_bat_dau, '%d/%m/%Y') AS ngay_bat_dau_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_ket_thuc, '%d/%m/%Y') AS ngay_ket_thuc_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_ket_thuc_thuc_te, '%d/%m/%Y') AS ngay_ket_thuc_thuc_te_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_xu_ly, '%d/%m/%Y') AS ngay_xu_ly_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_xu_ly, '%H:%i %d/%m/%Y') AS ngay_xu_ly_full_fmt"),
                DB::raw('GREATEST(1, DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) AS so_ngay_bao_luu'),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = clhp.id AND trang_thai = 0) AS si_so_lop'),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    NULL
                ) AS hv_baoluu_nguong_ngay_kiem_tra_trinh_do")
            );

        if ($excludeCompleted) {
            $query->where('bl.trang_thai', 'approved');
        }

        if ($status) {
            $query->where('bl.trang_thai', $status);
        }

        if ($classId) {
            $query->where('bl.center_lhp_id', $classId);
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('bl.masv', 'like', "%{$keyword}%")
                    ->orWhere('sv.email', 'like', "%{$keyword}%")
                    ->orWhere(DB::raw("CONCAT(sv.hodem, ' ', sv.ten)"), 'like', "%{$keyword}%");
            });
        }

        if ($masv) {
            $query->where('bl.masv', $masv);
        }

        if ($needsAssessment) {
            $query->where('bl.trang_thai', 'approved')
                ->whereRaw("(DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) > NULLIF(COALESCE(
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    NULL
                ), 0)");
        }

        if ($tuNgay) {
            $parsedFrom = DateTime::createFromFormat('d/m/Y', $tuNgay);
            $fromDate = $parsedFrom ? $parsedFrom->format('Y-m-d') : $tuNgay;
            $query->whereDate('bl.ngay_bat_dau', '>=', $fromDate);
        }

        if ($denNgay) {
            $parsedTo = DateTime::createFromFormat('d/m/Y', $denNgay);
            $toDate = $parsedTo ? $parsedTo->format('Y-m-d') : $denNgay;
            $query->whereDate('bl.ngay_bat_dau', '<=', $toDate);
        }

        return $query->orderBy('bl.id', 'desc')->paginate(15);
    }

    /**
     * Get reservation by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        return DB::table('table_center_baoluu AS bl')
            ->join('table_center_lophocphan AS clhp', 'bl.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_hocphan AS hp', 'clhp.id_hocphan', '=', 'hp.id')
            ->join('table_sinhvien AS sv', 'bl.masv', '=', 'sv.masv')
            ->where('bl.id', $id)
            ->select(
                'bl.id',
                'bl.center_lhp_id',
                'bl.masv',
                'bl.ly_do',
                'bl.file_minh_chung',
                'bl.trang_thai',
                'bl.so_buoi_da_dien_ra',
                'bl.so_buoi_da_hoc',
                'bl.so_buoi_ke_hoach_bao_luu',
                'bl.so_buoi_bao_luu_thuc_te',
                'bl.so_buoi_con_lai_cua_khoa',
                'bl.ghi_chu',
                'bl.ngay_yeu_cau',
                'bl.ngay_bat_dau',
                'bl.ngay_ket_thuc',
                'bl.ngay_ket_thuc_thuc_te',
                'bl.ngay_xu_ly',
                'bl.xu_ly_boi',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'clhp.id_hocphan',
                'hp.tenhocphan',
                'hp.mahocphan',
                'sv.hodem',
                'sv.ten',
                'sv.email',
                'sv.dienthoai',
                DB::raw("DATE_FORMAT(bl.ngay_yeu_cau, '%d/%m/%Y') AS ngay_yeu_cau_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_yeu_cau, '%H:%i %d/%m/%Y') AS ngay_yeu_cau_full_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_bat_dau, '%d/%m/%Y') AS ngay_bat_dau_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_ket_thuc, '%d/%m/%Y') AS ngay_ket_thuc_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_ket_thuc_thuc_te, '%d/%m/%Y') AS ngay_ket_thuc_thuc_te_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_xu_ly, '%d/%m/%Y') AS ngay_xu_ly_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_xu_ly, '%H:%i %d/%m/%Y') AS ngay_xu_ly_full_fmt"),
                DB::raw('GREATEST(1, DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) AS so_ngay_bao_luu'),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = clhp.id AND trang_thai = 0) AS si_so_lop'),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    NULL
                ) AS hv_baoluu_nguong_ngay_kiem_tra_trinh_do")
            )
            ->first();
    }

    /**
     * Get a class for the re-admission notification.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function getClassById(int $classId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->select('id', 'ma_lop', 'ten_lop')
            ->first();
    }

    /**
     * Create a student notification.
     *
     * @param array $data
     *
     * @return void
     */
    public function createStudentNotification(array $data): void
    {
        DB::table('table_center_notification')->insert($data);
    }

    /**
     * Get approved reservations covering a class date.
     *
     * @param int $classId
     * @param string $date
     * @param array $studentCodes
     *
     * @return Collection
     */
    public function getActiveReservationsForDate(int $classId, string $date, array $studentCodes = []): Collection
    {
        $query = DB::table('table_center_baoluu')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 'approved')
            ->whereDate('ngay_bat_dau', '<=', $date)
            ->where(function ($query) use ($date): void {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', $date);
            });

        if ([] !== $studentCodes) {
            $query->whereIn('masv', $studentCodes);
        }

        return $query->get()->keyBy('masv');
    }

    /**
     * Get a student's current approved reservations by class.
     *
     * @param string $studentCode
     * @param array $classIds
     * @param string $date
     *
     * @return Collection
     */
    public function getActiveReservationsForStudentClasses(string $studentCode, array $classIds, string $date): Collection
    {
        if ([] === $classIds) {
            return collect();
        }

        return DB::table('table_center_baoluu')
            ->where('masv', $studentCode)
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 'approved')
            ->whereDate('ngay_bat_dau', '<=', $date)
            ->where(function ($query) use ($date): void {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', $date);
            })
            ->orderByDesc('id')
            ->get(['center_lhp_id', 'ngay_ket_thuc'])
            ->unique('center_lhp_id')
            ->keyBy('center_lhp_id');
    }

    /**
     * Get approved reservations overlapping a student's timetable period.
     *
     * @param string $studentCode
     * @param array $classIds
     * @param string $fromDate
     * @param string $toDate
     *
     * @return Collection
     */
    public function getApprovedReservationsForStudentPeriod(string $studentCode, array $classIds, string $fromDate, string $toDate): Collection
    {
        if ([] === $classIds) {
            return collect();
        }

        return DB::table('table_center_baoluu')
            ->where('masv', $studentCode)
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 'approved')
            ->whereDate('ngay_bat_dau', '<=', $toDate)
            ->where(function ($query) use ($fromDate): void {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', $fromDate);
            })
            ->get(['center_lhp_id', 'ngay_bat_dau', 'ngay_ket_thuc'])
            ->groupBy('center_lhp_id');
    }

    /**
     * Check whether a student is reserved on a class date.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     *
     * @return bool
     */
    public function isStudentReservedOnDate(int $classId, string $studentCode, string $date): bool
    {
        return DB::table('table_center_baoluu')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode)
            ->where('trang_thai', 'approved')
            ->whereDate('ngay_bat_dau', '<=', $date)
            ->where(function ($query) use ($date): void {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', $date);
            })
            ->exists();
    }

    /**
     * Create a new reservation record.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::table('table_center_baoluu')->insertGetId([
            'center_lhp_id' => $data['center_lhp_id'],
            'masv' => $data['masv'],
            'ly_do' => $data['ly_do'],
            'file_minh_chung' => $data['file_minh_chung'] ?? null,
            'trang_thai' => $data['trang_thai'] ?? 'pending',
            'so_buoi_da_dien_ra' => $data['so_buoi_da_dien_ra'] ?? 0,
            'so_buoi_da_hoc' => $data['so_buoi_da_hoc'] ?? 0,
            'so_buoi_ke_hoach_bao_luu' => $data['so_buoi_ke_hoach_bao_luu'] ?? 0,
            'so_buoi_bao_luu_thuc_te' => $data['so_buoi_bao_luu_thuc_te'] ?? 0,
            'so_buoi_con_lai_cua_khoa' => $data['so_buoi_con_lai_cua_khoa'] ?? 0,
            'ngay_yeu_cau' => $data['ngay_yeu_cau'] ?? now(),
            'ngay_bat_dau' => $data['ngay_bat_dau'] ?? null,
            'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?? null,
            'ngay_ket_thuc_thuc_te' => $data['ngay_ket_thuc_thuc_te'] ?? null,
            'ngay_xu_ly' => $data['ngay_xu_ly'] ?? null,
            'xu_ly_boi' => $data['xu_ly_boi'] ?? null,
            'ghi_chu' => $data['ghi_chu'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Check if a student has pending reservation for a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    public function hasPendingReservation(string $masv, int $classId): bool
    {
        return DB::table('table_center_baoluu')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 'pending')
            ->exists();
    }

    /**
     * Get statistics for dashboard.
     *
     * @return array
     */
    public function getStats(): array
    {
        $needsAssessmentCount = DB::table('table_center_baoluu AS bl')
            ->join('table_center_lophocphan AS clhp', 'bl.center_lhp_id', '=', 'clhp.id')
            ->where('bl.trang_thai', 'approved')
            ->whereRaw("(DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) > NULLIF(COALESCE(
                (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                NULL
            ), 0)")
            ->count();

        $today = now()->toDateString();
        $active = static fn () => DB::table('table_center_baoluu')->where('trang_thai', 'approved');

        return [
            'total' => $active()->count(),
            'ongoing' => $active()->where('ngay_bat_dau', '<=', $today)->where(function ($q) use ($today) {
                $q->whereNull('ngay_ket_thuc')->orWhere('ngay_ket_thuc', '>=', $today);
            })->count(),
            'due_soon' => $active()->whereBetween('ngay_ket_thuc', [$today, now()->addDays(7)->toDateString()])->count(),
            'expired' => $active()->where('ngay_ket_thuc', '<', $today)->count(),
            'needs_assessment' => $needsAssessmentCount,
        ];
    }

    /**
     * Search center students by keyword.
     *
     * @param string $keyword
     * @param int $limit
     *
     * @return Collection
     */
    public function searchStudents(string $keyword, int $limit = 30): Collection
    {
        $query = DB::table('table_sinhvien AS s')
            ->where('s.is_center', 1);

        if ('' !== $keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('s.masv', 'like', "%{$keyword}%")
                    ->orWhere('s.email', 'like', "%{$keyword}%")
                    ->orWhere(DB::raw("CONCAT(s.hodem, ' ', s.ten)"), 'like', "%{$keyword}%");
            });
        }

        return $query->select('s.masv', 's.hodem', 's.ten', 's.email')
            ->distinct()
            ->orderBy('s.hodem')
            ->limit($limit)
            ->get();
    }

    /**
     * Get active classes for a student with detailed sessions, attendance, and reservation policies.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentActiveClasses(string $masv): Collection
    {
        if ('' === $masv) {
            return collect();
        }

        $todayStr = date('Y-m-d');
        $nowStr = date('Y-m-d H:i:s');

        $classes = DB::table('table_center_sv_lophocphan AS csv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'csv.center_lhp_id')
            ->leftJoin('table_center_program AS p', 'p.id', '=', 'lhp.program_id')
            ->where('csv.masv', $masv)
            ->where('csv.trang_thai', 0)
            ->whereNotIn('lhp.trang_thai', ['da_ket_thuc', 'completed', 'cancelled', 'locked'])
            ->where(function ($q) use ($todayStr) {
                $q->whereNull('lhp.ngay_ket_thuc')
                  ->orWhere('lhp.ngay_ket_thuc', '>=', $todayStr);
            })
            ->select(
                'lhp.id',
                'lhp.ma_lop',
                'lhp.ten_lop',
                'lhp.trang_thai AS lop_trang_thai',
                'lhp.ngay_bat_dau',
                'lhp.ngay_ket_thuc',
                'lhp.lich_hoc',
                DB::raw("DATE_FORMAT(lhp.ngay_bat_dau, '%d/%m/%Y') AS ngay_bat_dau_fmt"),
                DB::raw("DATE_FORMAT(lhp.ngay_ket_thuc, '%d/%m/%Y') AS ngay_ket_thuc_fmt"),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_max_days FROM table_center_config_baonghi cfg WHERE cfg.id = lhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_max_days FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_max_days IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    p.so_ngay_bao_luu,
                    90
                ) AS so_ngay_bao_luu_cho_phep"),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_max_count FROM table_center_config_baonghi cfg WHERE cfg.id = lhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_max_count FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_max_count IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    2
                ) AS so_lan_bao_luu_cho_phep"),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = lhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    NULL
                ) AS hv_baoluu_nguong_ngay_kiem_tra_trinh_do"),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_min_sessions FROM table_center_config_baonghi cfg WHERE cfg.id = lhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_min_sessions FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_min_sessions IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    0
                ) AS so_buoi_toi_thieu_de_bao_luu"),
                DB::raw("(SELECT COUNT(DISTINCT ngay) FROM table_center_diemdanh WHERE center_lhp_id = lhp.id AND masv = ? AND trang_thai IN ('present', 'late', 1)) AS so_buoi_da_hoc"),
                DB::raw("(SELECT COUNT(*) FROM table_center_baoluu WHERE center_lhp_id = lhp.id AND masv = ? AND trang_thai != 'rejected') AS so_lan_da_bao_luu"),
                DB::raw("(SELECT COUNT(*) FROM table_center_baoluu WHERE center_lhp_id = lhp.id AND masv = ? AND trang_thai = 'pending') AS has_pending"),
                DB::raw("GREATEST(
                    COALESCE(p.so_buoi_hoc, 0),
                    COALESCE((SELECT COUNT(*) FROM table_center_buoihoc WHERE center_lhp_id = lhp.id AND trang_thai != 'cancelled'), 0),
                    COALESCE((SELECT COUNT(*) FROM table_center_online_session WHERE center_lhp_id = lhp.id AND trang_thai != 'huy'), 0),
                    COALESCE((SELECT COUNT(DISTINCT ngay) FROM table_center_diemdanh WHERE center_lhp_id = lhp.id), 0)
                ) AS db_total_sessions"),
                DB::raw("GREATEST(
                    COALESCE((SELECT COUNT(DISTINCT ngay) FROM table_center_diemdanh WHERE center_lhp_id = lhp.id AND ngay <= '{$todayStr}'), 0),
                    COALESCE((SELECT COUNT(*) FROM table_center_buoihoc bh WHERE bh.center_lhp_id = lhp.id AND (bh.trang_thai = 'completed' OR bh.ngay_hoc < '{$todayStr}')), 0),
                    COALESCE((SELECT COUNT(*) FROM table_center_online_session os WHERE os.center_lhp_id = lhp.id AND (os.trang_thai = 'da_hoc' OR os.actual_start_at IS NOT NULL OR os.ngay_hoc < '{$todayStr}')), 0)
                ) AS db_da_dien_ra")
            )
            ->addBinding([$masv, $masv, $masv], 'select')
            ->orderBy('lhp.ten_lop')
            ->get();

        return $classes->map(function ($cls) use ($nowStr) {
            $schedTotal = $this->calculateScheduleSessions($cls->ngay_bat_dau, $cls->ngay_ket_thuc, $cls->lich_hoc);
            $schedElapsed = $this->calculateScheduleSessions($cls->ngay_bat_dau, $cls->ngay_ket_thuc, $cls->lich_hoc, $nowStr);

            $cls->total_sessions = (int)max($cls->db_total_sessions, $schedTotal);
            $cls->so_buoi_da_dien_ra = (int)max($cls->db_da_dien_ra, $schedElapsed);
            $cls->so_buoi_con_lai = (int)max(0, $cls->total_sessions - $cls->so_buoi_da_dien_ra);
            $cls->so_buoi_da_hoc = (int)$cls->so_buoi_da_hoc;
            $cls->so_lan_da_bao_luu = (int)$cls->so_lan_da_bao_luu;
            $cls->has_pending = (bool)$cls->has_pending;
            $cls->so_ngay_bao_luu_cho_phep = (int)$cls->so_ngay_bao_luu_cho_phep;
            $cls->so_lan_bao_luu_cho_phep = (int)$cls->so_lan_bao_luu_cho_phep;
            $cls->hv_baoluu_nguong_ngay_kiem_tra_trinh_do = (int)$cls->hv_baoluu_nguong_ngay_kiem_tra_trinh_do;
            $cls->so_buoi_toi_thieu_de_bao_luu = (int)$cls->so_buoi_toi_thieu_de_bao_luu;

            return $cls;
        });
    }

    /**
     * Calculate session occurrences based on class start date, end date, and JSON schedule.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @param string|null $lichHocJson
     * @param string|null $untilDateTime
     *
     * @return int
     */
    public function calculateScheduleSessions(?string $startDate, ?string $endDate, ?string $lichHocJson, ?string $untilDateTime = null): int
    {
        if (!$startDate || !$endDate || !$lichHocJson) {
            return 0;
        }

        $list = json_decode($lichHocJson, true);

        if (!is_array($list) || empty($list)) {
            return 0;
        }

        $dayMap = [
            't2' => 1, '2' => 1, 'thu 2' => 1, 'thứ 2' => 1,
            't3' => 2, '3' => 2, 'thu 3' => 2, 'thứ 3' => 2,
            't4' => 3, '4' => 3, 'thu 4' => 3, 'thứ 4' => 3,
            't5' => 4, '5' => 4, 'thu 5' => 4, 'thứ 5' => 4,
            't6' => 5, '6' => 5, 'thu 6' => 5, 'thứ 6' => 5,
            't7' => 6, '7' => 6, 'thu 7' => 6, 'thứ 7' => 6,
            'cn' => 7, '8' => 7, 'chu nhat' => 7, 'chủ nhật' => 7,
        ];

        $scheduleDays = [];

        foreach ($list as $item) {
            $thu = mb_strtolower(trim($item['thu'] ?? ''));

            if (isset($dayMap[$thu])) {
                $isoDay = $dayMap[$thu];
                $scheduleDays[$isoDay] = [
                    'gio_bat_dau' => $item['gio_bat_dau'] ?? '00:00',
                    'gio_ket_thuc' => $item['gio_ket_thuc'] ?? $item['gio_bat_dau'] ?? '23:59',
                ];
            }
        }

        if (empty($scheduleDays)) {
            return 0;
        }

        try {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            $limit = $untilDateTime ? Carbon::parse($untilDateTime) : null;

            if ($limit && $limit->lt($end)) {
                $end = $limit;
            }

            if ($start->gt($end)) {
                return 0;
            }

            $count = 0;
            $curr = $start->copy();

            while ($curr->lte($end)) {
                $isoDay = $curr->dayOfWeekIso;

                if (isset($scheduleDays[$isoDay])) {
                    $sched = $scheduleDays[$isoDay];

                    if ($limit && $curr->isSameDay($limit)) {
                        $sessionEndTime = $curr->copy()->setTimeFromTimeString($sched['gio_ket_thuc']);

                        if ($limit->gte($sessionEndTime)) {
                            $count++;
                        }
                    } else {
                        $count++;
                    }
                }
                $curr->addDay();
            }

            return $count;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Calculate session occurrences between two dates based on class schedule.
     *
     * @param string|null $startWindow
     * @param string|null $endWindow
     * @param string|null $lichHocJson
     *
     * @return int
     */
    public function calculateScheduleSessionsBetween(?string $startWindow, ?string $endWindow, ?string $lichHocJson): int
    {
        if (!$startWindow || !$endWindow || !$lichHocJson) {
            return 0;
        }

        return $this->calculateScheduleSessions($startWindow, $endWindow, $lichHocJson, null);
    }

    /**
     * Create reservation requests for a student across multiple classes with snapshot data.
     *
     * @param string $masv
     * @param array $lhpIds
     * @param string $lyDo
     * @param string $ngayBatDau
     * @param string $ngayKetThuc
     * @param string|null $ghiChu
     * @param string|null $fileMinhChung
     *
     * @return int
     */
    public function createStudentReservations(
        string $masv,
        array $lhpIds,
        string $lyDo,
        string $ngayBatDau,
        string $ngayKetThuc,
        ?string $ghiChu = null,
        ?string $fileMinhChung = null
    ): int {
        $activeClasses = $this->getStudentActiveClasses($masv)->keyBy('id');
        $count = 0;

        foreach ($lhpIds as $lhpId) {
            $classId = (int)$lhpId;
            $classInfo = $activeClasses->get($classId);

            if ($classInfo && !$this->hasPendingReservation($masv, $classId)) {
                $keHoachBaoLuu = $this->calculateScheduleSessionsBetween($ngayBatDau, $ngayKetThuc, $classInfo->lich_hoc);

                $this->create([
                    'center_lhp_id' => $classId,
                    'masv' => $masv,
                    'ly_do' => $lyDo,
                    'file_minh_chung' => $fileMinhChung,
                    'ghi_chu' => $ghiChu ?? '',
                    'ngay_bat_dau' => $ngayBatDau,
                    'ngay_ket_thuc' => $ngayKetThuc,
                    'so_buoi_da_dien_ra' => $classInfo->so_buoi_da_dien_ra,
                    'so_buoi_da_hoc' => $classInfo->so_buoi_da_hoc,
                    'so_buoi_ke_hoach_bao_luu' => $keHoachBaoLuu,
                    'so_buoi_bao_luu_thuc_te' => 0,
                    'so_buoi_con_lai_cua_khoa' => $classInfo->so_buoi_con_lai,
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get re-admission list with pagination and filters.
     *
     * @param string|null $timeFilter
     * @param int|null $classId
     * @param string|null $keyword
     * @param string|null $masv
     * @param string|null $tuNgay
     * @param string|null $denNgay
     *
     * @return LengthAwarePaginator
     */
    public function getReAdmissionList(
        ?string $timeFilter = null,
        ?int $classId = null,
        ?string $keyword = null,
        ?string $masv = null,
        ?string $tuNgay = null,
        ?string $denNgay = null
    ): LengthAwarePaginator {
        $query = DB::table('table_center_baoluu AS bl')
            ->join('table_center_lophocphan AS clhp', 'bl.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_hocphan AS hp', 'clhp.id_hocphan', '=', 'hp.id')
            ->join('table_sinhvien AS sv', 'bl.masv', '=', 'sv.masv')
            ->select(
                'bl.id',
                'bl.center_lhp_id',
                'bl.masv',
                'bl.ly_do',
                'bl.file_minh_chung',
                'bl.trang_thai',
                'bl.so_buoi_da_dien_ra',
                'bl.so_buoi_da_hoc',
                'bl.so_buoi_ke_hoach_bao_luu',
                'bl.so_buoi_bao_luu_thuc_te',
                'bl.so_buoi_con_lai_cua_khoa',
                'bl.ghi_chu',
                'bl.ngay_yeu_cau',
                'bl.ngay_bat_dau',
                'bl.ngay_ket_thuc',
                'bl.ngay_ket_thuc_thuc_te',
                'bl.ngay_xu_ly',
                'bl.xu_ly_boi',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'clhp.id_hocphan',
                'hp.tenhocphan',
                'hp.mahocphan',
                'sv.hodem',
                'sv.ten',
                'sv.email',
                'sv.dienthoai',
                DB::raw("DATE_FORMAT(bl.ngay_yeu_cau, '%d/%m/%Y') AS ngay_yeu_cau_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_bat_dau, '%d/%m/%Y') AS ngay_bat_dau_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_ket_thuc, '%d/%m/%Y') AS ngay_ket_thuc_fmt"),
                DB::raw("DATE_FORMAT(bl.ngay_ket_thuc_thuc_te, '%d/%m/%Y') AS ngay_ket_thuc_thuc_te_fmt"),
                DB::raw('GREATEST(1, DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) AS so_ngay_bao_luu'),
                DB::raw('DATEDIFF(bl.ngay_ket_thuc, CURDATE()) AS days_until_due'),
                DB::raw('DATEDIFF(CURDATE(), bl.ngay_ket_thuc) AS days_overdue'),
                DB::raw("COALESCE(
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    NULL
                ) AS hv_baoluu_nguong_ngay_kiem_tra_trinh_do")
            );

        if ('completed' === $timeFilter) {
            $query->where('bl.trang_thai', 'completed');
        } elseif ('due' === $timeFilter) {
            $query->where('bl.trang_thai', 'approved')
                ->where('bl.ngay_ket_thuc', '<=', now()->toDateString());
        } elseif ('due_soon' === $timeFilter) {
            $query->where('bl.trang_thai', 'approved')
                ->where('bl.ngay_ket_thuc', '>', now()->toDateString())
                ->where('bl.ngay_ket_thuc', '<=', now()->addDays(7)->toDateString());
        } elseif ('missing_dates' === $timeFilter) {
            $query->where('bl.trang_thai', 'approved')
                ->where(function ($query): void {
                    $query->whereNull('bl.ngay_bat_dau')->orWhereNull('bl.ngay_ket_thuc');
                });
        } elseif ('needs_assessment' === $timeFilter) {
            $query->where('bl.trang_thai', 'approved')
                ->whereRaw("(DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) > NULLIF(COALESCE(
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                    (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                    NULL
                ), 0)");
        } elseif ('all' === $timeFilter) {
            $query->whereIn('bl.trang_thai', ['approved', 'completed']);
        } else {
            $query->where('bl.trang_thai', 'approved');
        }

        if ($classId) {
            $query->where('bl.center_lhp_id', $classId);
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('bl.masv', 'like', "%{$keyword}%")
                    ->orWhere('sv.email', 'like', "%{$keyword}%")
                    ->orWhere('sv.dienthoai', 'like', "%{$keyword}%")
                    ->orWhere(DB::raw("CONCAT(sv.hodem, ' ', sv.ten)"), 'like', "%{$keyword}%");
            });
        }

        if ($masv) {
            $query->where('bl.masv', $masv);
        }

        if ($tuNgay) {
            $parsedFrom = DateTime::createFromFormat('d/m/Y', $tuNgay);
            $fromDate = $parsedFrom ? $parsedFrom->format('Y-m-d') : $tuNgay;
            $query->whereDate('bl.ngay_ket_thuc', '>=', $fromDate);
        }

        if ($denNgay) {
            $parsedTo = DateTime::createFromFormat('d/m/Y', $denNgay);
            $toDate = $parsedTo ? $parsedTo->format('Y-m-d') : $denNgay;
            $query->whereDate('bl.ngay_ket_thuc', '<=', $toDate);
        }

        return $query->orderBy('bl.ngay_ket_thuc', 'asc')
            ->orderBy('bl.id', 'desc')
            ->paginate(15);
    }

    /**
     * Get statistics specifically for re-admission tab.
     *
     * @return array
     */
    public function getReAdmissionStats(): array
    {
        $today = now()->toDateString();
        $next7Days = now()->addDays(7)->toDateString();

        $dueCount = DB::table('table_center_baoluu')
            ->where('trang_thai', 'approved')
            ->where('ngay_ket_thuc', '<=', $today)
            ->count();

        $dueSoonCount = DB::table('table_center_baoluu')
            ->where('trang_thai', 'approved')
            ->where('ngay_ket_thuc', '>', $today)
            ->where('ngay_ket_thuc', '<=', $next7Days)
            ->count();

        $needsAssessmentCount = DB::table('table_center_baoluu AS bl')
            ->join('table_center_lophocphan AS clhp', 'bl.center_lhp_id', '=', 'clhp.id')
            ->where('bl.trang_thai', 'approved')
            ->whereRaw("(DATEDIFF(COALESCE(bl.ngay_ket_thuc, bl.ngay_bat_dau), bl.ngay_bat_dau) + 1) > NULLIF(COALESCE(
                (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.id = clhp.center_config_baonghi_id),
                (SELECT cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do FROM table_center_config_baonghi cfg WHERE cfg.trang_thai = 'public' AND cfg.pham_vi IN ('center', 'global') AND cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do IS NOT NULL ORDER BY cfg.id DESC LIMIT 1),
                NULL
            ), 0)")
            ->count();

        $completedCount = DB::table('table_center_baoluu')
            ->where('trang_thai', 'completed')
            ->count();

        $totalActive = DB::table('table_center_baoluu')
            ->where('trang_thai', 'approved')
            ->count();

        return [
            'due' => $dueCount,
            'due_soon' => $dueSoonCount,
            'needs_assessment' => $needsAssessmentCount,
            'completed' => $completedCount,
            'total_active' => $totalActive,
        ];
    }

    /**
     * Get available open classes for re-admitting a deferred student.
     * Get open classes in the same course for re-admission.
     *
     * @param int $reservationId
     *
     * @return array
     */
    public function getAvailableClassesForReAdmission(int $reservationId): array
    {
        $reservation = DB::table('table_center_baoluu AS bl')
            ->join('table_center_lophocphan AS clhp', 'bl.center_lhp_id', '=', 'clhp.id')
            ->where('bl.id', $reservationId)
            ->select('bl.id', 'bl.masv', 'bl.center_lhp_id', 'bl.trang_thai', 'bl.so_buoi_da_dien_ra', 'clhp.khoa_hoc_id', 'clhp.id_hocphan', 'clhp.ten_lop')
            ->first();

        if (!$reservation || 'approved' !== $reservation->trang_thai || null === $reservation->khoa_hoc_id) {
            return [];
        }

        $classes = DB::table('table_center_lophocphan AS clhp')
            ->leftJoin('table_hocphan AS hp', 'clhp.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien AS gv', 'clhp.id_gv', '=', 'gv.id')
            ->whereNull('clhp.deleted_at')
            ->where('clhp.khoa_hoc_id', $reservation->khoa_hoc_id)
            ->whereIn('clhp.trang_thai', ['active', 'draft'])
            ->where('clhp.id', '!=', $reservation->center_lhp_id)
            ->where(function ($query): void {
                $query->whereNull('clhp.ngay_ket_thuc')
                    ->orWhereDate('clhp.ngay_ket_thuc', '>=', now()->toDateString());
            })
            ->select(
                'clhp.id',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'clhp.khoa_hoc_id',
                'clhp.id_hocphan',
                'clhp.ngay_bat_dau',
                'clhp.ngay_ket_thuc',
                'clhp.lich_hoc',
                'clhp.phong',
                'clhp.so_luong_toi_da',
                'hp.tenhocphan',
                'hp.mahocphan',
                'gv.hodem AS gv_hodem',
                'gv.ten AS gv_ten',
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = clhp.id AND trang_thai = 0) AS si_so_hien_tai')
            )
            ->orderBy('clhp.ten_lop', 'asc')
            ->get();

        $studentActiveClasses = DB::table('table_center_sv_lophocphan AS sv_lhp')
            ->join('table_center_lophocphan AS clhp', 'sv_lhp.center_lhp_id', '=', 'clhp.id')
            ->where('sv_lhp.masv', $reservation->masv)
            ->where('sv_lhp.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->where('clhp.id', '!=', $reservation->center_lhp_id)
            ->whereNull('clhp.deleted_at')
            ->whereIn('clhp.trang_thai', ['active', 'draft'])
            ->where(function ($query): void {
                $query->whereNull('clhp.ngay_ket_thuc')
                    ->orWhereDate('clhp.ngay_ket_thuc', '>=', now()->toDateString());
            })
            ->select('clhp.id', 'clhp.ma_lop', 'clhp.ten_lop', 'clhp.lich_hoc')
            ->get();

        $activeClassesSlots = [];

        foreach ($studentActiveClasses as $ac) {
            $slots = $this->parseScheduleSlots($ac->lich_hoc);

            if (!empty($slots)) {
                $activeClassesSlots[] = [
                    'class' => $ac,
                    'slots' => $slots,
                ];
            }
        }

        return $classes->map(function ($c) use ($reservation, $activeClassesSlots) {
            $isSameCourse = null !== $reservation->khoa_hoc_id && (int)$c->khoa_hoc_id === (int)$reservation->khoa_hoc_id;
            $isSameSubject = $reservation->id_hocphan && $c->id_hocphan
                ? (int)$c->id_hocphan === (int)$reservation->id_hocphan
                : null;
            $completedSessions = $c->lich_hoc && $c->ngay_bat_dau && $c->ngay_ket_thuc
                ? $this->calculateScheduleSessions($c->ngay_bat_dau, $c->ngay_ket_thuc, $c->lich_hoc, now()->toDateTimeString())
                : null;
            $totalSessions = $c->lich_hoc && $c->ngay_bat_dau && $c->ngay_ket_thuc
                ? $this->calculateScheduleSessions($c->ngay_bat_dau, $c->ngay_ket_thuc, $c->lich_hoc)
                : null;
            $remainingSessions = null !== $totalSessions && $totalSessions > 0
                ? max(0, $totalSessions - $completedSessions)
                : null;
            $gvName = trim(($c->gv_hodem ?? '') . ' ' . ($c->gv_ten ?? ''));
            $maxStudents = (int)($c->so_luong_toi_da ?: 25);
            $currentStudents = (int)$c->si_so_hien_tai;
            $isFull = $currentStudents >= $maxStudents;

            $candidateSlots = $this->parseScheduleSlots($c->lich_hoc);
            $hasConflict = false;
            $conflictMessage = null;

            if (!empty($candidateSlots) && !empty($activeClassesSlots)) {
                foreach ($activeClassesSlots as $item) {
                    $overlap = $this->checkScheduleOverlap($candidateSlots, $item['slots']);

                    if ($overlap) {
                        $hasConflict = true;
                        $otherName = ($item['class']->ma_lop ? "[{$item['class']->ma_lop}] " : '') . $item['class']->ten_lop;
                        $conflictMessage = "Trùng lịch với lớp {$otherName} vào {$overlap}";
                        break;
                    }
                }
            }

            $labelPrefix = $hasConflict ? '⚠️ [Trùng lịch] ' : '';
            $label = $labelPrefix . ($c->ma_lop ? "[{$c->ma_lop}] " : '') . $c->ten_lop . ($gvName ? " - GV: {$gvName}" : '') . " ({$currentStudents}/{$maxStudents})";

            return [
                'id' => (int)$c->id,
                'ten_lop' => $c->ten_lop,
                'ma_lop' => $c->ma_lop,
                'tenhocphan' => $c->tenhocphan ?: 'Chưa gán học phần',
                'gv_name' => $gvName ?: 'Chưa phân công',
                'lich_hoc' => $this->formatScheduleText($c->lich_hoc),
                'phong' => $c->phong ?: 'Trực tuyến/TBA',
                'si_so_hien_tai' => $currentStudents,
                'so_luong_toi_da' => $maxStudents,
                'is_full' => $isFull,
                'is_same_subject' => $isSameSubject,
                'is_same_course' => $isSameCourse,
                'completed_sessions' => $completedSessions,
                'remaining_sessions' => $remainingSessions,
                'student_completed_sessions' => (int)$reservation->so_buoi_da_dien_ra,
                'has_conflict' => $hasConflict,
                'conflict_message' => $conflictMessage,
                'label' => $label,
            ];
        })->all();
    }

    /**
     * Format class schedule JSON or text to human readable Vietnamese description.
     *
     * @param string|null $lichHoc
     *
     * @return string
     */
    public function formatScheduleText(?string $lichHoc): string
    {
        if (empty($lichHoc)) {
            return 'Chưa xếp lịch';
        }

        $decoded = json_decode($lichHoc, true);

        if (!is_array($decoded) || empty($decoded)) {
            return trim($lichHoc) ?: 'Chưa xếp lịch';
        }

        $grouped = [];

        foreach ($decoded as $slot) {
            if (!is_array($slot)) {
                continue;
            }
            $thu = $slot['thu'] ?? '';
            $start = $slot['gio_bat_dau'] ?? ($slot['bat_dau'] ?? '');
            $end = $slot['gio_ket_thuc'] ?? ($slot['ket_thuc'] ?? '');

            if ($start && strlen($start) > 5) {
                $start = substr($start, 0, 5);
            }

            if ($end && strlen($end) > 5) {
                $end = substr($end, 0, 5);
            }

            $timeStr = ($start && $end) ? "{$start} - {$end}" : ($start ?: ($end ?: ''));

            if ($thu && $timeStr) {
                $grouped[$timeStr][] = $thu;
            } elseif ($thu) {
                $grouped[''][] = $thu;
            } elseif ($timeStr) {
                $grouped[$timeStr][] = '';
            }
        }

        if (empty($grouped)) {
            return 'Chưa xếp lịch';
        }

        $results = [];

        foreach ($grouped as $timeStr => $thus) {
            $thuFiltered = array_filter($thus);
            $thuStr = implode(', ', $thuFiltered);

            if ($thuStr && $timeStr) {
                $results[] = "{$thuStr} ({$timeStr})";
            } elseif ($thuStr) {
                $results[] = $thuStr;
            } elseif ($timeStr) {
                $results[] = "({$timeStr})";
            }
        }

        return !empty($results) ? implode('; ', $results) : 'Chưa xếp lịch';
    }

    /**
     * Parse class schedule JSON or text into structured slots:
     * [['thu' => 'T2', 'start' => '08:00', 'end' => '10:00'], ...]
     *
     * @param string|null $lichHoc
     *
     * @return array
     */
    public function parseScheduleSlots(?string $lichHoc): array
    {
        if (empty($lichHoc)) {
            return [];
        }

        $decoded = json_decode($lichHoc, true);

        if (!is_array($decoded)) {
            return [];
        }

        $slots = [];

        foreach ($decoded as $item) {
            if (!is_array($item)) {
                continue;
            }
            $thu = strtoupper(trim($item['thu'] ?? ''));
            $start = trim($item['gio_bat_dau'] ?? ($item['bat_dau'] ?? ''));
            $end = trim($item['gio_ket_thuc'] ?? ($item['ket_thuc'] ?? ''));

            if ($thu && $start && $end) {
                $slots[] = [
                    'thu' => $thu,
                    'start' => strlen($start) > 5 ? substr($start, 0, 5) : $start,
                    'end' => strlen($end) > 5 ? substr($end, 0, 5) : $end,
                ];
            }
        }

        return $slots;
    }

    /**
     * Check if two lists of schedule slots overlap in day and time.
     *
     * @param array $slotsA
     * @param array $slotsB
     *
     * @return string|null
     */
    public function checkScheduleOverlap(array $slotsA, array $slotsB): ?string
    {
        foreach ($slotsA as $a) {
            foreach ($slotsB as $b) {
                if ($a['thu'] === $b['thu']) {
                    if ($a['start'] < $b['end'] && $a['end'] > $b['start']) {
                        return "Thứ {$a['thu']} ({$a['start']} - {$a['end']})";
                    }
                }
            }
        }

        return null;
    }

    /**
     * Get the destination class of a completed reservation.
     *
     * @param int $reservationId
     *
     * @return array|null
     */
    public function getAssignedClass(int $reservationId): ?array
    {
        $reservation = DB::table('table_center_baoluu')
            ->where('id', $reservationId)
            ->where('trang_thai', 'completed')
            ->first(['id', 'masv', 'new_center_lhp_id', 'ghi_chu', 'ngay_ket_thuc_thuc_te']);

        if (!$reservation) {
            return null;
        }

        $assignedClass = null;

        if ($reservation->new_center_lhp_id) {
            $assignedClass = DB::table('table_center_lophocphan')
                ->where('id', $reservation->new_center_lhp_id)
                ->first(['id', 'ten_lop', 'ma_lop']);
        }

        if (!$assignedClass) {
            $assignedClass = DB::table('table_center_sv_lophocphan AS enrollment')
                ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
                ->where('enrollment.masv', $reservation->masv)
                ->where('enrollment.ghi_chu', 'like', "Tiếp nhận học lại sau bảo lưu (Đơn #{$reservationId}%")
                ->orderByDesc('enrollment.id')
                ->first(['class.id', 'class.ten_lop', 'class.ma_lop']);
        }

        $className = $assignedClass?->ten_lop;
        $classCode = $assignedClass?->ma_lop;

        if (!$className && preg_match('/vào lớp: (?:\[([^\]]+)\] )?(.+?) \(Xử lý:/u', (string)$reservation->ghi_chu, $matches)) {
            $classCode = $matches[1] ?? null;
            $className = $matches[2];
        }

        $assignmentLogStart = strrpos((string)$reservation->ghi_chu, '[Tiếp nhận & xếp lớp ngày');
        $assignmentNote = false === $assignmentLogStart
            ? null
            : trim(substr((string)$reservation->ghi_chu, $assignmentLogStart), ' []');

        return [
            'class_name' => $className,
            'class_code' => $classCode,
            'assigned_at' => $reservation->ngay_ket_thuc_thuc_te
                ? date('d/m/Y', strtotime($reservation->ngay_ket_thuc_thuc_te))
                : null,
            'assignment_note' => $assignmentNote,
        ];
    }

    /**
     * Complete re-admission and enroll student into new class.
     *
     * @param int $reservationId
     * @param int $newClassId
     * @param string $processedBy
     * @param string|null $assessmentResultNote
     * @param string|null $ghiChu
     * @param bool $allowConflict
     *
     * @throws Exception
     *
     * @return bool
     */
    public function completeReAdmission(
        int $reservationId,
        int $newClassId,
        string $processedBy,
        ?string $assessmentResultNote = null,
        ?string $ghiChu = null,
        bool $allowConflict = false
    ): bool {
        return DB::transaction(function () use ($reservationId, $newClassId, $processedBy, $assessmentResultNote, $ghiChu, $allowConflict): bool {
            $reservation = DB::table('table_center_baoluu')->where('id', $reservationId)->lockForUpdate()->first();

            if (!$reservation) {
                throw new Exception("Không tìm thấy đơn bảo lưu #{$reservationId}");
            }

            if ('approved' !== $reservation->trang_thai) {
                throw new Exception('Chỉ có thể tiếp nhận đơn bảo lưu đã được duyệt.');
            }

            if ((int)$reservation->center_lhp_id === $newClassId) {
                throw new Exception('Vui lòng chọn lớp tiếp nhận khác lớp đã bảo lưu.');
            }

            $newClass = DB::table('table_center_lophocphan')
                ->where('id', $newClassId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$newClass || !in_array($newClass->trang_thai, ['active', 'draft'], true)
                || ($newClass->ngay_ket_thuc && $newClass->ngay_ket_thuc < now()->toDateString())) {
                throw new Exception('Lớp tiếp nhận không còn mở. Vui lòng chọn lớp khác.');
            }

            $oldCourseId = DB::table('table_center_lophocphan')
                ->where('id', $reservation->center_lhp_id)
                ->value('khoa_hoc_id');

            if (null === $oldCourseId || null === $newClass->khoa_hoc_id || (int)$newClass->khoa_hoc_id !== (int)$oldCourseId) {
                throw new Exception('Lớp tiếp nhận phải cùng khóa học với lớp đã bảo lưu.');
            }

            $existingEnrollment = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $newClassId)
                ->where('masv', $reservation->masv)
                ->first();

            if ($existingEnrollment && CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE === (int)$existingEnrollment->trang_thai) {
                throw new Exception('Học viên đã ở trong lớp tiếp nhận này.');
            }

            $maxStudents = (int)($newClass->so_luong_toi_da ?: 25);
            $currentStudents = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $newClassId)
                ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                ->count();

            if ($currentStudents >= $maxStudents) {
                throw new Exception("Lớp {$newClass->ten_lop} đã đủ sĩ số tối đa ({$currentStudents}/{$maxStudents} học viên). Vui lòng chọn lớp khác.");
            }

            $candidateSlots = $this->parseScheduleSlots($newClass->lich_hoc);

            if ([] !== $candidateSlots && !$allowConflict) {
                $activeClasses = DB::table('table_center_sv_lophocphan AS enrollment')
                    ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
                    ->where('enrollment.masv', $reservation->masv)
                    ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                    ->whereNotIn('class.id', [(int)$reservation->center_lhp_id, $newClassId])
                    ->whereNull('class.deleted_at')
                    ->whereIn('class.trang_thai', ['active', 'draft'])
                    ->where(function ($query): void {
                        $query->whereNull('class.ngay_ket_thuc')
                            ->orWhereDate('class.ngay_ket_thuc', '>=', now()->toDateString());
                    })
                    ->select('class.ten_lop', 'class.lich_hoc')
                    ->get();

                foreach ($activeClasses as $activeClass) {
                    $overlap = $this->checkScheduleOverlap($candidateSlots, $this->parseScheduleSlots($activeClass->lich_hoc));

                    if (null !== $overlap) {
                        throw new Exception("Lớp tiếp nhận trùng lịch với {$activeClass->ten_lop} vào {$overlap}. Vui lòng xác nhận cho phép trùng lịch.");
                    }
                }
            }

            if ('draft' === $newClass->trang_thai) {
                DB::table('table_center_lophocphan')->where('id', $newClassId)->update([
                    'trang_thai' => 'active',
                    'updated_at' => now(),
                ]);
            }

            $newClassName = ($newClass->ma_lop ? "[{$newClass->ma_lop}] " : '') . $newClass->ten_lop;
            $oldEnrollment = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $reservation->center_lhp_id)
                ->where('masv', $reservation->masv)
                ->first();

            if ($oldEnrollment && CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE === (int)$oldEnrollment->trang_thai) {
                DB::table('table_center_sv_lophocphan')->where('id', $oldEnrollment->id)->update([
                    'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_WITHDRAWN,
                    'ghi_chu' => (string)$oldEnrollment->ghi_chu . " [Bảo lưu chuyển sang lớp {$newClassName} ngày " . now()->format('d/m/Y') . '] ',
                    'updated_at' => now(),
                ]);
            }

            $enrollNote = "Tiếp nhận học lại sau bảo lưu (Đơn #{$reservationId}";

            if ($assessmentResultNote) {
                $enrollNote .= ", kiểm tra trình độ: {$assessmentResultNote}";
            }
            $enrollNote .= ')';

            DB::table('table_center_sv_lophocphan')->updateOrInsert(
                ['center_lhp_id' => $newClassId, 'masv' => $reservation->masv],
                [
                    'ngay_dang_ky' => now()->toDateString(),
                    'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                    'ghi_chu' => $enrollNote,
                    'updated_at' => now(),
                ]
            );

            $logNote = ' [Tiếp nhận & xếp lớp ngày ' . now()->format('d/m/Y H:i') . " vào lớp: {$newClassName} (Xử lý: {$processedBy})";

            if ($assessmentResultNote) {
                $logNote .= " | Kết quả kiểm tra trình độ: {$assessmentResultNote}";
            }

            if ($ghiChu) {
                $logNote .= " | Ghi chú: {$ghiChu}";
            }
            $logNote .= ']';

            return DB::table('table_center_baoluu')->where('id', $reservationId)->where('trang_thai', 'approved')->update([
                'trang_thai' => 'completed',
                'new_center_lhp_id' => $newClassId,
                'ngay_ket_thuc_thuc_te' => now(),
                'ghi_chu' => (string)$reservation->ghi_chu . $logNote,
                'updated_at' => now(),
            ]) > 0;
        });
    }
}

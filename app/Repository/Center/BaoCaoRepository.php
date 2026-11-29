<?php

namespace App\Repository\Center;

use App\Common\Constant;
use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterTeacherConstants;
use App\Constants\CenterUserRoleConstants;
use App\Constants\MeetingPlatformConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BaoCaoRepository
{
    private static array $schemaTableCache = [];
    private static array $schemaColumnCache = [];

    public function __construct(
        private readonly BaoCaoTeacherAttendanceRepository $teacherAttendanceRepository,
        private readonly BaoCaoAnalyticsRepository $analyticsRepository,
        private readonly BaoCaoClassAndStudentHistoryRepository $classAndStudentHistoryRepository
    ) {
    }

    /**
     * Get students available in the learning-history report.
     */
    public function getStudentsForHistory(?string $search = null, ?string $mentorEmail = null, int $limit = 500): Collection
    {
        return $this->classAndStudentHistoryRepository->getStudentsForHistory($search, $mentorEmail, $limit);
    }

    /**
     * Get classes joined by a student for the learning-history report.
     *
     * @param string|null $masv
     * @param string|null $mentorEmail
     *
     * @return Collection
     */
    public function getStudentClassesForHistory(?string $masv = null, ?string $mentorEmail = null): Collection
    {
        return $this->classAndStudentHistoryRepository->getStudentClassesForHistory($masv, $mentorEmail);
    }

    /**
     * Search students available to the current operator in the learning-history report.
     *
     * @param string|null $search
     * @param string|null $mentorEmail
     *
     * @return Collection
     */
    public function searchStudentsForHistory(?string $search, ?string $mentorEmail): Collection
    {
        return $this->classAndStudentHistoryRepository->searchStudentsForHistory($search, $mentorEmail);
    }

    /**
     * Find a student by student code for the learning-history report.
     *
     * @param string $masv
     * @param string|null $mentorEmail
     *
     * @return object|null
     */
    public function findStudentForHistory(string $masv, ?string $mentorEmail = null): ?object
    {
        return $this->classAndStudentHistoryRepository->findStudentForHistory($masv, $mentorEmail);
    }

    /**
     * Find an enrolled class belonging to a student.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return object|null
     */
    public function findStudentHistoryClass(string $masv, int $classId): ?object
    {
        return $this->classAndStudentHistoryRepository->findStudentHistoryClass($masv, $classId);
    }

    /**
     * Find an active class available in the learning-history report.
     *
     * @param int|null $classId
     * @param string|null $mentorEmail
     *
     * @return object|null
     */
    public function findHistoryClass(int $classId, ?string $mentorEmail = null): ?object
    {
        return $this->classAndStudentHistoryRepository->findHistoryClass($classId, $mentorEmail);
    }

    /**
     * Get lesson type options available in a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getStudentHistoryLessonTypes(?int $classId = null): Collection
    {
        return $this->classAndStudentHistoryRepository->getStudentHistoryLessonTypes($classId);
    }

    /**
     * Get learning-history class groups with an independent child paginator.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getStudentHistoryClassGroups(array $filters): LengthAwarePaginator
    {
        return $this->classAndStudentHistoryRepository->getStudentHistoryClassGroups($filters);
    }

    /**
     * Get paginated learning-history rows for one class.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getStudentHistoryRowsForClass(array $filters): LengthAwarePaginator
    {
        return $this->classAndStudentHistoryRepository->getStudentHistoryRowsForClass($filters);
    }

    /**
     * Stream unified learning-history rows without loading all records into memory.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function getStudentHistoryRowsCursor(array $filters): LazyCollection
    {
        return $this->classAndStudentHistoryRepository->getStudentHistoryRowsCursor($filters);
    }

    /**
     * Get aggregate statistics for the filtered learning-history rows.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getStudentHistoryStats(array $filters): object
    {
        return $this->classAndStudentHistoryRepository->getStudentHistoryStats($filters);
    }

    /**
     * Get class history online sessions query.
     *
     * @param array $filters
     * @param bool $paginate
     * @param int $perPage
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getClassHistorySessions(
        array $filters,
        bool $paginate = true,
        int $perPage = BaoCaoConstants::CLASS_HISTORY_PER_PAGE
    ): LengthAwarePaginator|Collection {
        return $this->classAndStudentHistoryRepository->getClassHistorySessions($filters, $paginate, $perPage);
    }

    /**
     * Get students grouped by class ids for class history.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getClassHistoryStudentsByClassIds(array $classIds): Collection
    {
        return $this->classAndStudentHistoryRepository->getClassHistoryStudentsByClassIds($classIds);
    }

    /**
     * Fetch attendance logs for a set of session IDs.
     *
     * @param array $sessionIds
     *
     * @return Collection
     */
    public function getClassHistoryAttendanceLogsForSessions(array $sessionIds): Collection
    {
        return $this->classAndStudentHistoryRepository->getClassHistoryAttendanceLogsForSessions($sessionIds);
    }

    /**
     * Fetch completed recordings for a set of session IDs.
     *
     * @param array $sessionIds
     *
     * @return Collection
     */
    public function getClassHistoryRecordingsForSessions(array $sessionIds): Collection
    {
        return $this->classAndStudentHistoryRepository->getClassHistoryRecordingsForSessions($sessionIds);
    }

    /**
     * Fetch manual attendance and late arrivals.
     *
     * @param array $sessionIds
     * @param array $classIds
     * @param array $dates
     *
     * @return array
     */
    public function getClassHistoryManualAttendance(array $sessionIds, array $classIds, array $dates): array
    {
        return $this->classAndStudentHistoryRepository->getClassHistoryManualAttendance($sessionIds, $classIds, $dates);
    }

    /**
     * Count non-cancelled online sessions by class and date.
     *
     * @param array $classIds
     * @param array $dates
     *
     * @return Collection
     */
    public function getClassHistorySessionCountsByClassAndDates(array $classIds, array $dates): Collection
    {
        return $this->classAndStudentHistoryRepository->getClassHistorySessionCountsByClassAndDates($classIds, $dates);
    }

    /**
     * Build class history attendance summary by session and student.
     *
     * @param array $sessionIds
     *
     * @return array
     */
    public function getClassHistoryAttendanceSummary(array $sessionIds): array
    {
        return $this->classAndStudentHistoryRepository->getClassHistoryAttendanceSummary($sessionIds);
    }

    /**
     * Get session status report rows with pagination.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getSessionStatusRows(array $filters, int $perPage): LengthAwarePaginator
    {
        $externalPlatform = MeetingPlatformConstants::EXTERNAL;

        return $this->buildSessionStatusQuery($filters)
            ->select(
                's.id',
                'l.ten_lop',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.trang_thai',
                's.meeting_url',
                's.noi_dung_giang',
                DB::raw("COALESCE(s.meeting_platform, cfg.room_type, '{$externalPlatform}') AS meeting_platform")
            )
            ->orderByDesc('s.ngay_hoc')
            ->orderByDesc('s.gio_bat_dau')
            ->orderByDesc('s.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get overall session status summary statistics.
     *
     * @return array
     */
    public function getSessionStatusStats(): array
    {
        $stats = $this->buildSessionStatusQuery([])
            ->selectRaw('
                COUNT(DISTINCT s.id) AS total,
                COUNT(DISTINCT CASE WHEN s.trang_thai IN (?, ?, ?) THEN s.id END) AS completed,
                COUNT(DISTINCT CASE WHEN s.trang_thai = ? THEN s.id END) AS live,
                COUNT(DISTINCT CASE WHEN s.trang_thai = ? THEN s.id END) AS pending,
                COUNT(DISTINCT CASE WHEN s.trang_thai IN (?, ?, ?) THEN s.id END) AS cancelled
            ', [
                ...BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES,
                CenterClassSessionConstants::SESSION_STATUS_LIVE,
                CenterClassSessionConstants::SESSION_STATUS_PENDING,
                ...BaoCaoConstants::SESSION_STATUS_CANCELLED_ALIASES,
            ])
            ->first();

        return [
            'total' => (int)($stats->total ?? 0),
            'completed' => (int)($stats->completed ?? 0),
            'live' => (int)($stats->live ?? 0),
            'pending' => (int)($stats->pending ?? 0),
            'cancelled' => (int)($stats->cancelled ?? 0),
        ];
    }

    /**
     * Get teacher-history rows with optional pagination.
     *
     * @param array $filters
     * @param bool $paginate
     * @param int $perPage
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getTeacherHistoryRows(array $filters, bool $paginate = true, int $perPage = BaoCaoConstants::TEACHER_HISTORY_PER_PAGE): LengthAwarePaginator|Collection
    {
        $query = $this->buildTeacherHistoryRowsQuery($filters);

        if ($paginate) {
            return $query->orderByDesc('s.ngay_hoc')
                ->orderByDesc('s.gio_bat_dau')
                ->orderByDesc('s.id')
                ->paginate($perPage)
                ->withQueryString();
        }

        return $query->orderByDesc('s.ngay_hoc')
            ->orderByDesc('s.gio_bat_dau')
            ->orderByDesc('s.id')
            ->get();
    }

    /**
     * Stream teacher-history rows for export without loading all records into memory.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function getTeacherHistoryRowsCursor(array $filters): LazyCollection
    {
        $query = $this->buildTeacherHistoryRowsQuery($filters);

        return $query->orderByDesc('s.ngay_hoc')
            ->orderByDesc('s.gio_bat_dau')
            ->orderByDesc('s.id')
            ->cursor();
    }

    /**
     * Get teacher-history summary counters.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getTeacherHistoryStats(array $filters): object
    {
        $platformExpr = "COALESCE(s.meeting_platform, cfg.room_type, '" . MeetingPlatformConstants::EXTERNAL . "')";
        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'l.id', '=', 'cfg.center_lhp_id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id');

        $this->applyTeacherHistoryFilters($query, $filters, $platformExpr);

        $completedAliases = BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES;
        $placeholders = implode(',', array_fill(0, count($completedAliases), '?'));

        $sql = "
            COUNT(*) AS total,
            SUM(CASE WHEN s.trang_thai IN ($placeholders) THEN 1 ELSE 0 END) AS da_hoc,
            SUM(CASE WHEN s.trang_thai = ? THEN 1 ELSE 0 END) AS dang_hoc
        ";

        $bindings = array_merge($completedAliases, [CenterClassSessionConstants::SESSION_STATUS_LIVE]);

        return $query->selectRaw($sql, $bindings)->first() ?: (object)[
            'total' => 0,
            'da_hoc' => 0,
            'dang_hoc' => 0,
        ];
    }

    /**
     * Get paginated student progress rows for the progress report.
     *
     * @param array|int|null $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getStudentProgressPaginator($filters = [], int $perPage = BaoCaoConstants::STUDENT_PROGRESS_PER_PAGE): LengthAwarePaginator
    {
        if (!is_array($filters)) {
            $lhpId = $filters;
            $search = func_num_args() > 1 ? func_get_arg(1) : null;
            $perPage = func_num_args() > 2 ? func_get_arg(2) : BaoCaoConstants::STUDENT_PROGRESS_PER_PAGE;
            $filters = [
                'lhp_id' => $lhpId,
                'search' => $search,
            ];
        }

        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'l.id', '=', 'sl.center_lhp_id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', 'l.program_id', '=', 'p.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->select(
                'sl.masv',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))) AS ho_ten"),
                'sv.email',
                DB::raw('COALESCE(p.ten, p.ma) AS ten_chuong_trinh'),
                'l.ten_lop',
                DB::raw('COALESCE(kh.ten, kh.ma_khoa_hoc) AS ten_khoa_hoc'),
                'l.ngay_bat_dau',
                'l.ngay_ket_thuc',
                'sl.trang_thai AS trang_thai_sv',
                'sl.center_lhp_id',
                'l.khoa_hoc_id'
            );

        $this->applyStudentProgressFilters($query, $filters);
        $this->applyMentorStudentScope($query, 'sl.masv');

        $paginator = $query->orderBy('sl.masv')
            ->orderBy('sl.center_lhp_id')
            ->paginate($perPage);

        $this->batchAttachProgressToPaginator($paginator);

        return $paginator;
    }

    /**
     * Batch fetch progress items_done and attach to paginator items.
     *
     * @param LengthAwarePaginator $paginator
     *
     * @return void
     */
    public function batchAttachProgressToPaginator(LengthAwarePaginator $paginator): void
    {
        $items = $paginator->getCollection();

        if ($items->isEmpty()) {
            return;
        }

        $masvs = $items->pluck('masv')->unique()->filter()->values()->toArray();

        if (empty($masvs)) {
            foreach ($items as $item) {
                $item->items_done = 0;
            }

            return;
        }

        $progressRows = DB::table('table_center_progress AS pr')
            ->leftJoin('table_center_baigiang AS bg', 'pr.content_id', '=', 'bg.id')
            ->leftJoin('table_center_program_hocphan AS ph', 'bg.monhoc_id', '=', 'ph.id_hocphan')
            ->leftJoin('table_center_lophocphan AS lhp_prog', 'ph.program_id', '=', 'lhp_prog.program_id')
            ->whereIn('pr.masv', $masvs)
            ->where('pr.completed', 1)
            ->select(
                'pr.masv',
                DB::raw('COALESCE(pr.center_lhp_id, lhp_prog.id) AS lhp_id'),
                DB::raw('COUNT(DISTINCT pr.content_id) AS items_done')
            )
            ->groupBy('pr.masv', DB::raw('COALESCE(pr.center_lhp_id, lhp_prog.id)'))
            ->get();

        $progressMap = [];

        foreach ($progressRows as $row) {
            $key = trim($row->masv) . '_' . (int)$row->lhp_id;
            $progressMap[$key] = (int)$row->items_done;
        }

        foreach ($items as $item) {
            $key = trim($item->masv) . '_' . (int)$item->center_lhp_id;
            $item->items_done = $progressMap[$key] ?? 0;
        }
    }

    /**
     * Get student progress rows for the progress report.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return Collection
     */
    public function getStudentProgressRows(?int $lhpId, ?string $search): Collection
    {
        return collect($this->getStudentProgressPaginator($lhpId, $search, 1000)->items());
    }

    /**
     * Get raw student results enrollment rows.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return Collection
     */
    public function getStudentResultsRows(?int $lhpId, ?string $search): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', 'l.program_id', '=', 'p.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->select(
                'sl.masv',
                DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS ho_ten"),
                'sl.center_lhp_id',
                'l.program_id',
                'kh.ten AS ten_khoa_hoc',
                'p.ten AS ten_chuong_trinh_hoc',
                'sl.diem_cuoi_ky',
                'sl.trang_thai'
            );

        $this->applyStudentEnrollmentFilters($query, $lhpId, $search);
        $this->applyMentorStudentScope($query, 'sl.masv');

        return $query->orderBy('sl.masv')->get();
    }

    /**
     * Get active lesson totals grouped by class id.
     *
     * @param array $lhpIds
     *
     * @return array<int, int>
     */
    public function getLessonTotalsByClassIds(array $lhpIds): array
    {
        if (empty($lhpIds)) {
            return [];
        }

        return DB::table('table_center_lophocphan AS lhp')
            ->join('table_center_program_hocphan AS ph', 'lhp.program_id', '=', 'ph.program_id')
            ->join('table_center_baigiang AS b', 'ph.id_hocphan', '=', 'b.monhoc_id')
            ->whereIn('lhp.id', $lhpIds)
            ->where('b.is_active', 1)
            ->select('lhp.id AS lhp_id')
            ->selectRaw('COUNT(DISTINCT b.id) AS total_count')
            ->groupBy('lhp.id')
            ->pluck('total_count', 'lhp_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();
    }

    /**
     * Get survey query for list.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public function getSurveysQuery(array $filters = []): Builder
    {
        return $this->analyticsRepository->getSurveysQuery($filters);
    }

    /**
     * Get survey statistics summary.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSurveyStats(array $filters = []): array
    {
        return $this->analyticsRepository->getSurveyStats($filters);
    }

    /**
     * Get enrollment trend rows for dashboard chart.
     *
     * @param string|null $from
     * @param string|null $to
     * @param string $periodFormat
     *
     * @return Collection
     */
    public function getDashboardEnrollmentTrend(?string $from, ?string $to, string $periodFormat): Collection
    {
        $query = DB::table('table_center_sv_lophocphan')
            ->whereNotNull('created_at');

        $this->applyDateRange($query, $from, $to);

        return $query
            ->select(
                DB::raw("DATE_FORMAT(created_at, '$periodFormat') AS period_key"),
                DB::raw('MIN(DATE(created_at)) AS period_start'),
                DB::raw('COUNT(*) AS cnt')
            )
            ->groupBy('period_key')
            ->orderBy('period_start')
            ->get();
    }

    /**
     * Count teachers with sessions in the selected period.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return int
     */
    public function countDashboardTeachers(?string $from, ?string $to): int
    {
        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->whereNotNull('l.id_gv');

        if ($from) {
            $query->where('s.ngay_hoc', '>=', $from);
        }

        if ($to) {
            $query->where('s.ngay_hoc', '<=', $to);
        }

        return (int)$query->distinct('l.id_gv')->count('l.id_gv');
    }

    /**
     * Get top classes by enrollment count for dashboard chart.
     *
     * @param string|null $from
     * @param string|null $to
     * @param int $limit
     *
     * @return Collection
     */
    public function getDashboardClassEnrollment(?string $from, ?string $to, int $limit = 10): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id');

        $this->applyDateRange($query, $from, $to, 'sl.created_at');

        return $query
            ->select('l.ten_lop', DB::raw('COUNT(DISTINCT sl.masv) AS so_hv'))
            ->groupBy('l.ten_lop')
            ->orderByDesc('so_hv')
            ->limit($limit)
            ->get();
    }

    /**
     * Get active center teachers without assigned class overlapping the period.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return LazyCollection
     */
    public function getActiveTeachersWithoutClassInRange(?string $from, ?string $to): LazyCollection
    {
        $query = DB::table('table_giangvien AS teacher')
            ->select('teacher.ma_gv', 'teacher.email', 'teacher.hodem', 'teacher.ten')
            ->where('teacher.is_center', 1)
            ->where('teacher.is_activated', 1);

        $this->applyTeacherWithoutClassConstraint($query, $from, $to);

        return $query->cursor();
    }

    /**
     * Count active center teachers without assigned class in date range.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return int
     */
    public function countActiveTeachersWithoutClassInRange(?string $from, ?string $to): int
    {
        $query = DB::table('table_giangvien AS teacher')
            ->where('teacher.is_center', 1)
            ->where('teacher.is_activated', 1);

        $this->applyTeacherWithoutClassConstraint($query, $from, $to);

        return (int)$query->count('teacher.id');
    }

    /**
     * Get students waiting for class assignment or sitting in a class without teacher.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return Collection
     */
    public function getStudentsWithoutAssignedTeacherInRange(?string $from, ?string $to): Collection
    {
        return $this->getStudentsInClassWithoutTeacher($from, $to)
            ->concat($this->getCenterStudentsWithoutClass($to))
            ->concat($this->getOpenAssignmentRequestStudents($to))
            ->unique('masv')
            ->values();
    }

    /**
     * Count students without assigned teacher in date range.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return int
     */
    public function countStudentsWithoutAssignedTeacherInRange(?string $from, ?string $to): int
    {
        return $this->getStudentsWithoutAssignedTeacherInRange($from, $to)->count();
    }

    /**
     * Get paginated or flat participant rows for class history.
     *
     * @param array $filters
     * @param bool $paginate
     * @param int $perPage
     * @param int|null $totalOverride
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getClassHistoryFlatRows(
        array $filters,
        bool $paginate = true,
        int $perPage = BaoCaoConstants::CLASS_HISTORY_PER_PAGE,
        ?int $totalOverride = null
    ): LengthAwarePaginator|Collection {
        return $this->classAndStudentHistoryRepository->getClassHistoryFlatRows($filters, $paginate, $perPage, $totalOverride);
    }

    /**
     * Get class history flat rows lazy collection.
     *
     * @param array $filters
     * @param int $batchSize
     *
     * @return LazyCollection
     */
    public function getClassHistoryFlatRowsLazy(
        array $filters,
        int $batchSize = BaoCaoConstants::CLASS_HISTORY_EXPORT_BATCH_SIZE
    ): LazyCollection {
        return $this->classAndStudentHistoryRepository->getClassHistoryFlatRowsLazy($filters, $batchSize);
    }

    /**
     * Fetch raw attendance logs for a specific set of session IDs and student IDs.
     *
     * @param array $sessionIds
     * @param array $studentIds
     *
     * @return Collection
     */
    public function getClassHistoryAttendanceLogsForStudents(array $sessionIds, array $studentIds): Collection
    {
        return $this->classAndStudentHistoryRepository->getClassHistoryAttendanceLogsForStudents($sessionIds, $studentIds);
    }

    /**
     * Get class history aggregate summary stats.
     *
     * @param array $filters
     *
     * @return array{total: int, students: int, teachers: int, participated: int}
     */
    public function getClassHistorySummary(array $filters): array
    {
        return $this->classAndStudentHistoryRepository->getClassHistorySummary($filters);
    }

    /**
     * Paginate teacher-attendance rows.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateTeacherAttendance(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->teacherAttendanceRepository->paginateTeacherAttendance($filters, $perPage);
    }

    /**
     * Aggregate teacher-attendance summary across the filtered dataset.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getTeacherAttendanceSummary(array $filters): array
    {
        return $this->teacherAttendanceRepository->getTeacherAttendanceSummary($filters);
    }

    /**
     * Stream teacher-attendance rows in chunks for CSV export.
     *
     * @param array $filters
     * @param int $batchSize
     * @param callable $callback
     *
     * @return void
     */
    public function chunkTeacherAttendanceForExport(array $filters, int $batchSize, callable $callback): void
    {
        $this->teacherAttendanceRepository->chunkTeacherAttendanceForExport($filters, $batchSize, $callback);
    }

    /**
     * Get sessions for a teacher and class.
     *
     * @param int $teacherId
     * @param int $classId
     * @param string|null $from
     * @param string|null $to
     *
     * @return Collection
     */
    public function getSessionsForTeacherClass(int $teacherId, int $classId, ?string $from = null, ?string $to = null): Collection
    {
        return $this->teacherAttendanceRepository->getSessionsForTeacherClass($teacherId, $classId, $from, $to);
    }

    /**
     * Update session attendance adjustment.
     *
     * @param int $sessionId
     * @param int $teacherId
     * @param int $classId
     * @param float $soBuoiDieuChinh
     * @param string|null $lyDo
     * @param int|null $userId
     *
     * @return bool
     */
    public function updateSessionAttendanceAdjustment(
        int $sessionId,
        int $teacherId,
        int $classId,
        float $soBuoiDieuChinh,
        ?string $lyDo,
        ?int $userId
    ): bool {
        return $this->teacherAttendanceRepository->updateSessionAttendanceAdjustment(
            $sessionId,
            $teacherId,
            $classId,
            $soBuoiDieuChinh,
            $lyDo,
            $userId
        );
    }

    /**
     * Get global teacher salary rates.
     *
     * @return array
     */
    public function getGlobalSalaryRates(): array
    {
        return $this->teacherAttendanceRepository->getGlobalSalaryRates();
    }

    /**
     * Update global teacher salary rates.
     *
     * @param float $jlptRate
     * @param float $kaiwaRate
     * @param bool $syncAllTeachers
     *
     * @return void
     */
    public function updateGlobalSalaryRates(float $jlptRate, float $kaiwaRate, bool $syncAllTeachers = false): void
    {
        $this->teacherAttendanceRepository->updateGlobalSalaryRates($jlptRate, $kaiwaRate, $syncAllTeachers);
    }

    /**
     * Apply optional date range to a query.
     *
     * @param Builder $query
     * @param string|null $from
     * @param string|null $to
     * @param string $column
     *
     * @return void
     */
    private function applyDateRange(Builder $query, ?string $from, ?string $to, string $column = 'created_at'): void
    {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }

        if ($to) {
            $query->whereDate($column, '<=', $to);
        }
    }

    /**
     * Get center teacher counts grouped by activity status.
     *
     * @return array
     */
    public function getDashboardTeacherStatusCounts(): array
    {
        $row = DB::table('table_giangvien')
            ->where('is_center', 1)
            ->selectRaw('
                SUM(CASE WHEN is_activated = 1 THEN 1 ELSE 0 END) AS active_count,
                SUM(CASE WHEN is_activated = 0 AND activation_token IS NOT NULL AND activation_token <> \'\' THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN is_activated = 0 AND (activation_token IS NULL OR activation_token = \'\') THEN 1 ELSE 0 END) AS inactive_count
            ')
            ->first();

        return [
            CenterTeacherConstants::STATUS_ACTIVE => (int)($row->active_count ?? 0),
            CenterTeacherConstants::STATUS_PENDING => (int)($row->pending_count ?? 0),
            CenterTeacherConstants::STATUS_INACTIVE => (int)($row->inactive_count ?? 0),
        ];
    }

    /**
     * Get dashboard mock-exam overview metrics and JLPT level counts.
     *
     * @param string|null $from
     * @param string|null $to
     * @param string $siteCode
     *
     * @return array
     */
    public function getDashboardMockExamOverviewMetrics(?string $from, ?string $to, string $siteCode = ''): array
    {
        return $this->analyticsRepository->getDashboardMockExamOverviewMetrics($from, $to, $siteCode);
    }

    /**
     * Get dashboard homework overview metrics.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function getDashboardHomeworkOverviewMetrics(?string $from, ?string $to): array
    {
        return $this->analyticsRepository->getDashboardHomeworkOverviewMetrics($from, $to);
    }

    /**
     * Get class options for reports.
     *
     * @return Collection
     */
    public function getClasses(): Collection
    {
        $query = DB::table('table_center_lophocphan AS report_class')
            ->whereNull('report_class.deleted_at')
            ->select('report_class.id', 'report_class.ten_lop');

        if (CenterUserRoleConstants::ROLE_COVAN === session('center_user_role')) {
            $mentorEmail = (string)session('email', '');
            $query->whereExists(function (Builder $assignedClass) use ($mentorEmail): void {
                $assignedClass->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS assigned_enrollment')
                    ->join('table_center_mentor_assignment AS assigned_mentor', 'assigned_mentor.masv', '=', 'assigned_enrollment.masv')
                    ->whereColumn('assigned_enrollment.center_lhp_id', 'report_class.id')
                    ->where('assigned_mentor.mentor_email', $mentorEmail)
                    ->where('assigned_mentor.trang_thai', 'active');
            });
        }

        return $query->orderBy('report_class.ten_lop')->get();
    }

    /**
     * Build base query for student status report.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildStudentStatusBaseQuery(array $filters): Builder
    {
        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_config_baonghi AS cfg', 'l.center_config_baonghi_id', '=', 'cfg.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoinSub($this->buildLateStatsSubQuery(), 'late_stats', function (JoinClause $join) {
                $this->joinByClassAndMasv($join, 'late_stats');
            })
            ->leftJoinSub($this->buildLeaveStatsSubQuery(), 'leave_stats', function (JoinClause $join) {
                $this->joinByClassAndMasv($join, 'leave_stats');
            })
            ->leftJoinSub($this->buildExamStatsSubQuery(), 'exam_stats', function (JoinClause $join) {
                $this->joinByClassAndMasv($join, 'exam_stats');
            })
            ->leftJoinSub($this->buildProgressStatsSubQuery(), 'progress_stats', function (JoinClause $join) {
                $this->joinByClassAndMasv($join, 'progress_stats');
            })
            ->leftJoinSub($this->buildAttendanceStatsSubQuery(), 'attendance_stats', function (JoinClause $join) {
                $this->joinByClassAndMasv($join, 'attendance_stats');
            });

        $this->applyStudentStatusFilters($query, $filters);
        $this->applyMentorStudentScope($query, 'sl.masv');

        return $query;
    }

    /**
     * Get student-status report rows.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getStudentStatusRows(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->buildStudentStatusBaseQuery($filters);

        $query->select(
            'sl.masv',
            'sl.trang_thai',
            'l.ten_lop',
            'l.ngay_bat_dau',
            'l.ngay_ket_thuc',
            'kh.ten AS ten_khoa_hoc',
            DB::raw('COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) AS leave_quota'),
            DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS ho_ten"),
            DB::raw('COALESCE(late_stats.late_count, 0) AS late_count'),
            DB::raw('COALESCE(leave_stats.approved_leave_count, 0) AS approved_leave_count'),
            DB::raw('exam_stats.avg_exam_score AS avg_exam_score'),
            DB::raw('COALESCE(progress_stats.max_progress_pct, 0) AS progress_pct'),
            DB::raw('COALESCE(attendance_stats.joined_sessions, 0) AS joined_sessions')
        );

        return $query
            ->orderByDesc('sl.created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Stream student-status report rows for export.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function getStudentStatusRowsCursor(array $filters): LazyCollection
    {
        $query = $this->buildStudentStatusBaseQuery($filters);

        $query->select(
            'sl.masv',
            'sl.trang_thai',
            'l.ten_lop',
            'l.ngay_bat_dau',
            'l.ngay_ket_thuc',
            'kh.ten AS ten_khoa_hoc',
            DB::raw('COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) AS leave_quota'),
            DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS ho_ten"),
            DB::raw('COALESCE(late_stats.late_count, 0) AS late_count'),
            DB::raw('COALESCE(leave_stats.approved_leave_count, 0) AS approved_leave_count'),
            DB::raw('exam_stats.avg_exam_score AS avg_exam_score'),
            DB::raw('COALESCE(progress_stats.max_progress_pct, 0) AS progress_pct'),
            DB::raw('COALESCE(attendance_stats.joined_sessions, 0) AS joined_sessions')
        );

        return $query->orderByDesc('sl.created_at')->cursor();
    }

    /**
     * Get overall stats for student status report.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getStudentStatusOverview(array $filters): array
    {
        $query = $this->buildStudentStatusBaseQuery($filters);

        $activeStatus = CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE;
        $passThreshold = Constant::STUDENT_STATUS_PASS_SCORE_THRESHOLD;

        $isActive = "(sl.trang_thai = {$activeStatus} AND (COALESCE(progress_stats.max_progress_pct, 0) > 0 OR COALESCE(attendance_stats.joined_sessions, 0) > 0 OR exam_stats.avg_exam_score IS NOT NULL))";
        $isPass = "(exam_stats.avg_exam_score >= {$passThreshold})";
        $isPending = "(exam_stats.avg_exam_score IS NULL OR exam_stats.avg_exam_score < {$passThreshold})";

        $stats = $query->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN {$isActive} AND {$isPass} THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN {$isActive} AND {$isPending} THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN NOT {$isActive} THEN 1 ELSE 0 END) as not_started
        ")->first();

        return [
            'total' => (int)($stats->total ?? 0),
            'completed' => (int)($stats->completed ?? 0),
            'in_progress' => (int)($stats->in_progress ?? 0),
            'not_started' => (int)($stats->not_started ?? 0),
        ];
    }

    /**
     * Build late-attendance aggregate subquery.
     *
     * @return Builder
     */
    private function buildLateStatsSubQuery(): Builder
    {
        return DB::table('table_center_vao_muon AS vm')
            ->where('vm.doi_tuong', Constant::STUDENT_STATUS_LATE_TARGET_STUDENT)
            ->select(
                'vm.center_lhp_id',
                'vm.email_or_masv AS masv',
                DB::raw('COUNT(*) AS late_count')
            )
            ->groupBy('vm.center_lhp_id', 'vm.email_or_masv');
    }

    /**
     * Build approved-leave aggregate subquery.
     *
     * @return Builder
     */
    private function buildLeaveStatsSubQuery(): Builder
    {
        return DB::table('table_center_don_nghi AS dn')
            ->whereIn('dn.trang_thai', Constant::STUDENT_STATUS_APPROVED_LEAVE_STATUSES)
            ->select(
                'dn.center_lhp_id',
                'dn.masv',
                DB::raw('COUNT(*) AS approved_leave_count')
            )
            ->groupBy('dn.center_lhp_id', 'dn.masv');
    }

    /**
     * Build exam average-score aggregate subquery.
     *
     * @return Builder
     */
    private function buildExamStatsSubQuery(): Builder
    {
        $bestPerExam = DB::table('table_center_exam_attempt AS ea')
            ->join('table_center_exam AS e', 'ea.exam_id', '=', 'e.id')
            ->whereIn('ea.status', Constant::STUDENT_STATUS_EXAM_SUBMITTED_STATUSES)
            ->whereNotNull('ea.masv')
            ->whereNotNull('e.center_lhp_id')
            ->select(
                'e.center_lhp_id',
                'ea.masv',
                'ea.exam_id',
                DB::raw('MAX(ea.score) AS best_score')
            )
            ->groupBy('e.center_lhp_id', 'ea.masv', 'ea.exam_id');

        return DB::query()->fromSub($bestPerExam, 'best')
            ->select(
                'best.center_lhp_id',
                'best.masv',
                DB::raw('AVG(best.best_score) AS avg_exam_score')
            )
            ->groupBy('best.center_lhp_id', 'best.masv');
    }

    /**
     * Build learning-progress aggregate subquery.
     *
     * @return Builder
     */
    private function buildProgressStatsSubQuery(): Builder
    {
        return DB::table('table_center_progress AS pr')
            ->select(
                'pr.center_lhp_id',
                'pr.masv',
                DB::raw('MAX(COALESCE(pr.progress_pct, 0)) AS max_progress_pct'),
                DB::raw('MAX(CASE WHEN pr.completed = 1 THEN 100 ELSE 0 END) AS completed_progress_pct')
            )
            ->groupBy('pr.center_lhp_id', 'pr.masv');
    }

    /**
     * Build joined-session aggregate subquery.
     *
     * @return Builder
     */
    private function buildAttendanceStatsSubQuery(): Builder
    {
        return DB::table('table_center_diemdanh AS dd')
            ->whereIn('dd.trang_thai', ['present', 'late'])
            ->select(
                'dd.center_lhp_id',
                'dd.masv',
                DB::raw('COUNT(*) AS joined_sessions')
            )
            ->groupBy('dd.center_lhp_id', 'dd.masv');
    }

    /**
     * Join subquery alias by class id and student code.
     *
     * @param JoinClause $join
     * @param string $alias
     *
     * @return void
     */
    private function joinByClassAndMasv(JoinClause $join, string $alias): void
    {
        $join->on('sl.center_lhp_id', '=', $alias . '.center_lhp_id')
            ->on(
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw($alias . '.masv COLLATE utf8mb4_unicode_ci')
            );
    }

    /**
     * Apply student-status report filters to the query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    /**
     * Limit student reports to active assignments of the logged-in mentor.
     */
    private function applyMentorStudentScope(Builder $query, string $masvColumn): void
    {
        if (CenterUserRoleConstants::ROLE_COVAN !== session('center_user_role')) {
            return;
        }

        $mentorEmail = (string)session('email', '');
        $query->whereExists(function (Builder $assignment) use ($mentorEmail, $masvColumn): void {
            $assignment->selectRaw('1')
                ->from('table_center_mentor_assignment AS mentor_scope')
                ->whereColumn('mentor_scope.masv', $masvColumn)
                ->where('mentor_scope.mentor_email', $mentorEmail)
                ->where('mentor_scope.trang_thai', 'active');
        });
    }

    private function applyStudentStatusFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['lhp_id'])) {
            $query->where('sl.center_lhp_id', (int)$filters['lhp_id']);
        }

        if (isset($filters['trang_thai']) && '' !== $filters['trang_thai'] && null !== $filters['trang_thai']) {
            $accessStatus = (int)$filters['trang_thai'];
            $engagedCondition = '(COALESCE(progress_stats.max_progress_pct, 0) > 0 OR COALESCE(progress_stats.completed_progress_pct, 0) > 0 OR COALESCE(attendance_stats.joined_sessions, 0) > 0)';

            if (Constant::STUDENT_STATUS_ACCESS_ACTIVE === $accessStatus) {
                $query->where(
                    'sl.trang_thai',
                    CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
                );
                $query->whereRaw($engagedCondition);
            } else {
                $query->where(function (Builder $builder) use ($engagedCondition) {
                    $builder->where(
                        'sl.trang_thai',
                        '!=',
                        CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
                    )->orWhereRaw('NOT ' . $engagedCondition);
                });
            }
        }

        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('sl.masv', 'LIKE', '%' . $search . '%')
                    ->orWhere('sv.ten', 'LIKE', '%' . $search . '%')
                    ->orWhere('sv.hodem', 'LIKE', '%' . $search . '%')
                    ->orWhereRaw(
                        "CONCAT_WS(' ', sv.hodem, sv.ten) LIKE ?",
                        ['%' . $search . '%']
                    )
                    ->orWhere('l.ten_lop', 'LIKE', '%' . $search . '%');
            });
        }

        if (!empty($filters['from'])) {
            $query->where('sl.created_at', '>=', $filters['from'] . ' 00:00:00');
        }

        if (!empty($filters['to'])) {
            $query->where('sl.created_at', '<', Carbon::parse($filters['to'])->addDay()->startOfDay());
        }

        $resultFilter = $filters['ket_qua'] ?? null;

        if (Constant::STUDENT_STATUS_RESULT_PASS === $resultFilter) {
            $query->whereNotNull('exam_stats.avg_exam_score')
                ->where('exam_stats.avg_exam_score', '>=', Constant::STUDENT_STATUS_PASS_SCORE_THRESHOLD);
        } elseif (Constant::STUDENT_STATUS_RESULT_FAIL === $resultFilter) {
            $query->whereNotNull('exam_stats.avg_exam_score')
                ->where('exam_stats.avg_exam_score', '<', Constant::STUDENT_STATUS_PASS_SCORE_THRESHOLD);
        } elseif (Constant::STUDENT_STATUS_RESULT_PENDING === $resultFilter) {
            $query->whereNull('exam_stats.avg_exam_score');
        }
    }

    /**
     * Get teachers for report filters.
     *
     * @return Collection
     */
    public function getTeachers(): Collection
    {
        return DB::table('table_giangvien')
            ->select('id', 'hodem', 'ten', 'email', 'ma_gv')
            ->orderBy('ten')
            ->orderBy('hodem')
            ->get();
    }

    /**
     * Get teachers that have online class sessions for class-hours report.
     *
     * @return LazyCollection
     */
    public function getTeachersWithClassHoursSessions(): LazyCollection
    {
        return DB::table('table_giangvien AS gv')
            ->select('gv.id', 'gv.hodem', 'gv.ten', 'gv.email')
            ->whereExists(function (Builder $exists) {
                $exists->select(DB::raw(1))
                    ->from('table_center_online_session AS s')
                    ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
                    ->whereNull('l.deleted_at')
                    ->where(function (Builder $teacherMatch) {
                        $teacherMatch->whereColumn('l.id_gv', 'gv.id')
                            ->orWhereColumn('l.id_gv2', 'gv.id')
                            ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_ARRAY(gv.id))")
                            ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_ARRAY(CAST(gv.id AS CHAR)))")
                            ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_ARRAY(gv.id))")
                            ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_ARRAY(CAST(gv.id AS CHAR)))");
                    });
            })
            ->orderBy('gv.ten')
            ->orderBy('gv.hodem')
            ->cursor();
    }

    /**
     * Find teacher by id for class-hours report.
     *
     * @param int $teacherId
     *
     * @return object|null
     */
    public function findTeacherById(int $teacherId): ?object
    {
        return DB::table('table_giangvien')
            ->where('id', $teacherId)
            ->select('id', 'hodem', 'ten', 'email')
            ->first();
    }

    /**
     * Get teacher class hours rows.
     *
     * @param array $filters
     * @param bool $paginate
     * @param int $perPage
     *
     * @return LengthAwarePaginator|LazyCollection
     */
    public function getTeacherClassHoursRows(
        array $filters,
        bool $paginate = true,
        int $perPage = BaoCaoConstants::TEACHER_CLASS_HOURS_PER_PAGE
    ): LengthAwarePaginator|LazyCollection {
        $query = $this->buildTeacherClassHoursQuery($filters);
        $direction = ($filters['sort'] ?? BaoCaoConstants::TEACHER_CLASS_HOURS_DEFAULT_SORT)
            === BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_ASC
            ? BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_ASC
            : BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_DESC;

        $query->orderBy('s.ngay_hoc', $direction)
            ->orderBy('s.gio_bat_dau', $direction);

        if ($paginate) {
            return $query->paginate($perPage)->withQueryString();
        }

        return $query->cursor();
    }

    /**
     * Get teacher class-hours summary counters.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getTeacherClassHoursStats(array $filters): object
    {
        $query = $this->buildTeacherClassHoursQuery($filters, false);

        return $query->selectRaw('
            COUNT(*) AS total,
            SUM(CASE WHEN s.trang_thai = ? THEN 1 ELSE 0 END) AS completed_count,
            SUM(CASE WHEN s.trang_thai = ? THEN 1 ELSE 0 END) AS live_count,
            SUM(CASE WHEN s.trang_thai = ? THEN 1 ELSE 0 END) AS pending_count
        ', [
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_LIVE,
            CenterClassSessionConstants::SESSION_STATUS_PENDING,
        ])->first() ?: (object)[
            'total' => 0,
            'completed_count' => 0,
            'live_count' => 0,
            'pending_count' => 0,
        ];
    }

    /**
     * Get teacher workload report rows.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getTeacherWorkloadRows(
        array $filters,
        int $perPage = BaoCaoConstants::TEACHER_WORKLOAD_PER_PAGE
    ): LengthAwarePaginator {
        return $this->buildTeacherWorkloadQuery($filters)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Stream teacher workload rows for export.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function getTeacherWorkloadRowsCursor(array $filters): LazyCollection
    {
        return $this->buildTeacherWorkloadQuery($filters)->cursor();
    }

    /**
     * Get global aggregated statistics for teacher workload report.
     *
     * @return array
     */
    public function getTeacherWorkloadStats(): array
    {
        $stats = DB::query()
            ->fromSub($this->buildTeacherWorkloadQuery([]), 'workload')
            ->selectRaw('
                COUNT(*) AS total_teachers,
                SUM(tong_lop) AS total_classes,
                SUM(tong_giay) AS total_seconds
            ')
            ->first();

        $totalSeconds = max(0, (int)($stats->total_seconds ?? 0));
        $formattedDuration = number_format($totalSeconds / 3600, 1, ',', '.') . ' giờ';

        return [
            'total_teachers' => (int)($stats->total_teachers ?? 0),
            'total_classes' => (int)($stats->total_classes ?? 0),
            'total_duration' => $formattedDuration,
        ];
    }

    /**
     * Build base query for teacher class-hours report.
     *
     * @param array $filters
     * @param bool $withSelect
     *
     * @return Builder
     */
    private function buildTeacherClassHoursQuery(array $filters, bool $withSelect = true): Builder
    {
        $gvId = (int)($filters['gv_id'] ?? 0);

        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_program AS p', 'l.program_id', '=', 'p.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->whereNull('l.deleted_at');

        if ($gvId) {
            $query->leftJoin('table_giangvien AS gv', 'gv.id', '=', DB::raw($gvId))
                ->where(function (Builder $teacherMatch) use ($gvId) {
                    $teacherMatch->where('l.id_gv', $gvId)
                        ->orWhere('l.id_gv2', $gvId)
                        ->orWhereRaw(
                            "JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_ARRAY(?))",
                            [$gvId]
                        )
                        ->orWhereRaw(
                            "JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_ARRAY(?))",
                            [(string)$gvId]
                        )
                        ->orWhereRaw(
                            "JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_ARRAY(?))",
                            [$gvId]
                        )
                        ->orWhereRaw(
                            "JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_ARRAY(?))",
                            [(string)$gvId]
                        );
                });
        } else {
            $query->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id');
        }

        if ($withSelect) {
            $query->select(
                's.id',
                's.center_lhp_id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.actual_start_at',
                's.actual_end_at',
                's.trang_thai',
                'l.ten_lop',
                DB::raw('COALESCE(kh.ten, p.ten) AS ten_khoa_hoc'),
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ho_ten_gv")
            );
        }

        if (!empty($filters['from'])) {
            $query->where('s.ngay_hoc', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->where('s.ngay_hoc', '<=', $filters['to']);
        }

        return $query;
    }

    /**
     * Apply class and search filters on student enrollment queries.
     *
     * @param Builder $query
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return void
     */
    private function applyStudentEnrollmentFilters(Builder $query, ?int $lhpId, ?string $search): void
    {
        if ($lhpId) {
            $query->where('sl.center_lhp_id', $lhpId);
        }

        if ($search) {
            $query->where(function ($builder) use ($search) {
                $builder->where('sl.masv', 'LIKE', "%{$search}%")
                    ->orWhere('sv.ten', 'LIKE', "%{$search}%");
            });
        }
    }

    /**
     * Apply student progress report filters.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyStudentProgressFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['lhp_id'])) {
            $query->where('sl.center_lhp_id', (int)$filters['lhp_id']);
        }

        if (!empty($filters['khoa_hoc_id'])) {
            $query->where('l.khoa_hoc_id', (int)$filters['khoa_hoc_id']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($builder) use ($search) {
                $builder->where('sl.masv', 'LIKE', "%{$search}%")
                    ->orWhere('sv.ten', 'LIKE', "%{$search}%")
                    ->orWhere('sv.hodem', 'LIKE', "%{$search}%")
                    ->orWhere('sv.email', 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')))"), 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['from'])) {
            $query->where(function ($builder) use ($filters) {
                $builder->whereDate('l.ngay_bat_dau', '>=', $filters['from'])
                    ->orWhereDate('sl.created_at', '>=', $filters['from']);
            });
        }

        if (!empty($filters['to'])) {
            $query->where(function ($builder) use ($filters) {
                $builder->whereDate('l.ngay_ket_thuc', '<=', $filters['to'])
                    ->orWhereDate('sl.created_at', '<=', $filters['to']);
            });
        }

        if (!empty($filters['trang_thai'])) {
            $status = $filters['trang_thai'];

            if ('active' === $status) {
                $query->where('sl.trang_thai', 1);
            } elseif ('completed' === $status) {
                $query->where('sl.trang_thai', 2);
            } elseif ('pending' === $status) {
                $query->where('sl.trang_thai', 0);
            }
        }
    }

    /**
     * Get course select options for report filters.
     *
     * @return array
     */
    public function getCourseSelectOptions(): array
    {
        if (!Schema::hasTable('table_center_khoa_hoc')) {
            return [];
        }

        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->select('id', 'ten AS name')
            ->get()
            ->map(fn ($row) => [
                'value' => (string)$row->id,
                'label' => (string)($row->name ?: ('Khóa học #' . $row->id)),
                'title' => (string)($row->name ?: ('Khóa học #' . $row->id)),
                'attributes' => [],
            ])
            ->toArray();
    }

    /**
     * Apply teacher-history filters.
     *
     * @param Builder $query
     * @param array $filters
     * @param string $platformExpr
     *
     * @return void
     */
    private function applyTeacherHistoryFilters(Builder $query, array $filters, string $platformExpr): void
    {
        if (!empty($filters['from'])) {
            $query->where('s.ngay_hoc', '>=', $filters['from']);
        }

        $query->where(
            's.ngay_hoc',
            '<=',
            !empty($filters['to']) ? $filters['to'] : Carbon::today()->toDateString()
        );

        $historyStatuses = [
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_LIVE,
            CenterClassSessionConstants::SESSION_STATUS_PENDING,
            'da_hoan_thanh_thuc_te',
            'khong_dien_ra',
        ];

        if (!empty($filters['trang_thai']) && in_array($filters['trang_thai'], $historyStatuses, true)) {
            $status = $filters['trang_thai'];

            if ('da_hoan_thanh_thuc_te' === $status) {
                $query->whereIn('s.trang_thai', BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES)
                    ->whereNotNull('s.actual_start_at')
                    ->where('s.actual_start_at', '<>', '');
            } elseif ('khong_dien_ra' === $status) {
                $query->whereIn('s.trang_thai', BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES)
                    ->where(function ($q) {
                        $q->whereNull('s.actual_start_at')
                            ->orWhere('s.actual_start_at', '=', '');
                    });
            } elseif (CenterClassSessionConstants::SESSION_STATUS_COMPLETED === $status) {
                $query->whereIn('s.trang_thai', BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES);
            } else {
                $query->where('s.trang_thai', $status);
            }
        } else {
            $allStatuses = array_merge(
                BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES,
                [
                    CenterClassSessionConstants::SESSION_STATUS_LIVE,
                    CenterClassSessionConstants::SESSION_STATUS_PENDING,
                ]
            );
            $query->whereIn('s.trang_thai', $allStatuses);
        }

        if (!empty($filters['gv_id'])) {
            $query->where('gv.id', (int)$filters['gv_id']);
        }

        if (!empty($filters['lhp_id'])) {
            $query->where('l.id', (int)$filters['lhp_id']);
        }

        if (!empty($filters['platform'])) {
            $query->whereRaw($platformExpr . ' = ?', [$filters['platform']]);
        }

        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $query->where(function (Builder $builder) use ($search, $platformExpr) {
                $builder->where('gv.email', 'LIKE', '%' . $search . '%')
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,''))"), 'LIKE', '%' . $search . '%')
                    ->orWhere('gv.ten', 'LIKE', '%' . $search . '%')
                    ->orWhere('gv.hodem', 'LIKE', '%' . $search . '%')
                    ->orWhere('gv.ma_gv', 'LIKE', '%' . $search . '%')
                    ->orWhere('gv.username', 'LIKE', '%' . $search . '%')
                    ->orWhere('l.ten_lop', 'LIKE', '%' . $search . '%')
                    ->orWhere('s.noi_dung_giang', 'LIKE', '%' . $search . '%')
                    ->orWhereRaw($platformExpr . ' LIKE ?', ['%' . $search . '%']);
            });
        }
    }

    /**
     * Build teacher-history rows with normalized teacher attendance timestamps.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildTeacherHistoryRowsQuery(array $filters): Builder
    {
        $platformExpr = "COALESCE(s.meeting_platform, cfg.room_type, '" . MeetingPlatformConstants::EXTERNAL . "')";
        $actualStartExpr = 's.actual_start_at';
        $actualEndExpr = 's.actual_end_at';
        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'l.id', '=', 'cfg.center_lhp_id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->leftJoin('table_center_program AS p', 'p.id', '=', 'l.program_id');

        if (Schema::hasTable('table_center_online_attendance_log')) {
            $attendanceQuery = DB::table('table_center_online_attendance_log')
                ->whereNotNull('participant_email')
                ->where('participant_email', '!=', '')
                ->whereNotNull('joined_at')
                ->select(
                    'online_session_id',
                    DB::raw('LOWER(participant_email) AS participant_email'),
                    DB::raw('MIN(joined_at) AS first_joined_at'),
                    DB::raw('MAX(left_at) AS last_left_at')
                )
                ->groupBy('online_session_id', DB::raw('LOWER(participant_email)'));

            if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
                $attendanceQuery->whereNull('deleted_at');
            }

            $query->leftJoinSub($attendanceQuery, 'teacher_attendance', function (JoinClause $join) {
                $join->on('teacher_attendance.online_session_id', '=', 's.id')
                    ->whereRaw('teacher_attendance.participant_email = LOWER(gv.email)');
            });
            $actualStartExpr = 'COALESCE(teacher_attendance.first_joined_at, s.actual_start_at)';
            $actualEndExpr = 'COALESCE(teacher_attendance.last_left_at, s.actual_end_at)';
        }

        $query->select(
            's.id',
            's.ngay_hoc',
            's.gio_bat_dau',
            's.gio_ket_thuc',
            DB::raw($actualStartExpr . ' AS actual_start_at'),
            DB::raw($actualEndExpr . ' AS actual_end_at'),
            's.trang_thai',
            's.noi_dung_giang',
            's.ghi_chu',
            'l.ten_lop',
            'p.ten AS ten_khoahoc',
            DB::raw($platformExpr . ' AS platform'),
            DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ho_ten_gv"),
            'gv.email AS email_gv',
            'gv.ma_gv AS ma_gv'
        );

        $this->applyTeacherHistoryFilters($query, $filters, $platformExpr);

        return $query;
    }

    /**
     * Build query for teacher workload report.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildTeacherWorkloadQuery(array $filters): Builder
    {
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? BaoCaoConstants::TEACHER_WORKLOAD_DEFAULT_SORT;

        $assignments = DB::table('table_center_lophocphan AS l')
            ->join('table_giangvien AS gv', function (JoinClause $join) {
                $join->on('l.id_gv', '=', 'gv.id')
                    ->orOn('l.id_gv2', '=', 'gv.id')
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_ARRAY(gv.id))")
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_ARRAY(CAST(gv.id AS CHAR)))")
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_ARRAY(gv.id))")
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_ARRAY(CAST(gv.id AS CHAR)))");
            })
            ->whereNull('l.deleted_at')
            ->select('gv.id AS teacher_id', 'l.id AS class_id')
            ->distinct();

        $query = DB::table('table_center_online_session AS s')
            ->joinSub($assignments, 'assign', 's.center_lhp_id', '=', 'assign.class_id')
            ->join('table_giangvien AS gv', 'assign.teacher_id', '=', 'gv.id')
            ->where('s.trang_thai', CenterClassSessionConstants::SESSION_STATUS_COMPLETED)
            ->select(
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ho_ten_gv"),
                'gv.email AS email_gv',
                'gv.ma_gv',
                'gv.username',
                DB::raw('COUNT(DISTINCT assign.class_id) AS tong_lop'),
                DB::raw('COUNT(DISTINCT s.id) AS so_buoi'),
                DB::raw('COUNT(DISTINCT s.id) AS hoan_thanh'),
                DB::raw('SUM(TIMESTAMPDIFF(SECOND, s.gio_bat_dau, s.gio_ket_thuc)) AS tong_giay')
            )->groupBy('gv.id', 'gv.hodem', 'gv.ten', 'gv.email', 'gv.ma_gv', 'gv.username');

        if ($from) {
            $query->where('s.ngay_hoc', '>=', $from);
        }

        if ($to) {
            $query->where('s.ngay_hoc', '<=', $to);
        }

        if ($search) {
            $query->where(function (Builder $w) use ($search) {
                $w->where(DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,''))"), 'LIKE', "%{$search}%")
                    ->orWhere('gv.ten', 'LIKE', "%{$search}%")
                    ->orWhere('gv.hodem', 'LIKE', "%{$search}%")
                    ->orWhere('gv.ma_gv', 'LIKE', "%{$search}%")
                    ->orWhere('gv.username', 'LIKE', "%{$search}%")
                    ->orWhere('gv.email', 'LIKE', "%{$search}%");
            });
        }

        if (BaoCaoConstants::TEACHER_WORKLOAD_SORT_HOURS_ASC === $sort) {
            $query->orderBy('tong_giay', 'asc')->orderByDesc('tong_lop')->orderBy('gv.id');
        } elseif (BaoCaoConstants::TEACHER_WORKLOAD_SORT_HOURS_DESC === $sort) {
            $query->orderBy('tong_giay', 'desc')->orderByDesc('tong_lop')->orderBy('gv.id');
        } elseif (BaoCaoConstants::TEACHER_WORKLOAD_SORT_CLASSES_ASC === $sort) {
            $query->orderBy('tong_lop', 'asc')->orderByDesc('tong_giay')->orderBy('gv.id');
        } elseif (BaoCaoConstants::TEACHER_WORKLOAD_SORT_CLASSES_DESC === $sort) {
            $query->orderBy('tong_lop', 'desc')->orderByDesc('tong_giay')->orderBy('gv.id');
        } else {
            $query->orderBy('tong_giay', 'desc')->orderByDesc('tong_lop')->orderBy('gv.id');
        }

        return $query;
    }

    /**
     * Build base query for session status report.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildSessionStatusQuery(array $filters): Builder
    {
        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'l.id', '=', 'cfg.center_lhp_id');

        if (!empty($filters['from'])) {
            $query->where('s.ngay_hoc', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->where('s.ngay_hoc', '<=', $filters['to']);
        }

        if (!empty($filters['lhp_id'])) {
            $query->where('s.center_lhp_id', (int)$filters['lhp_id']);
        }

        if (!empty($filters['trang_thai'])) {
            $status = $filters['trang_thai'];

            if (CenterClassSessionConstants::SESSION_STATUS_COMPLETED === $status) {
                $query->whereIn('s.trang_thai', BaoCaoConstants::SESSION_STATUS_COMPLETED_ALIASES);
            } elseif (CenterClassSessionConstants::SESSION_STATUS_CANCELLED === $status) {
                $query->whereIn('s.trang_thai', BaoCaoConstants::SESSION_STATUS_CANCELLED_ALIASES);
            } else {
                $query->where('s.trang_thai', $status);
            }
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $subQuery) use ($search) {
                $subQuery->where('l.ma_lop', 'LIKE', "%{$search}%")
                    ->orWhere('l.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('s.noi_dung_giang', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Get center students who are not enrolled in any class by the period end.
     *
     * @param string|null $to
     *
     * @return Collection
     */
    private function getCenterStudentsWithoutClass(?string $to): Collection
    {
        $query = DB::table('table_sinhvien AS sv')
            ->leftJoin('table_center_leads AS lead', 'lead.converted_to_masv', '=', 'sv.masv')
            ->where('sv.is_center', 1)
            ->whereNotExists(function (Builder $query) {
                $query->select(DB::raw(1))
                    ->from('table_center_sv_lophocphan AS enrollment')
                    ->join('table_center_lophocphan AS class', 'enrollment.center_lhp_id', '=', 'class.id')
                    ->whereColumn('enrollment.masv', 'sv.masv')
                    ->whereNull('class.deleted_at');
            })
            ->select(
                'sv.masv',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))) AS student_name"),
                DB::raw('NULL AS course_name'),
                DB::raw('NULL AS class_name'),
                DB::raw('COALESCE(lead.converted_at, sv.created_at) AS waiting_since'),
                DB::raw("'" . BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_REASON_WAITING . "' AS reason_key")
            );

        if ($to) {
            $query->where(function (Builder $builder) use ($to) {
                $builder->whereDate('lead.converted_at', '<=', $to)
                    ->orWhere(function (Builder $withoutLead) use ($to) {
                        $withoutLead->whereNull('lead.id')
                            ->where(function (Builder $studentDate) use ($to) {
                                $studentDate->whereNull('sv.created_at')
                                    ->orWhereDate('sv.created_at', '<=', $to);
                            });
                    });
            });
        }

        return $query->get();
    }

    /**
     * Get students with open class assignment requests by the period end.
     *
     * @param string|null $to
     *
     * @return Collection
     */
    private function getOpenAssignmentRequestStudents(?string $to): Collection
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return collect();
        }

        $query = DB::table('table_center_class_assignment_requests AS request')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'request.khoa_hoc_id')
            ->whereIn('request.trang_thai', CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES)
            ->select(
                'request.masv',
                'request.student_name',
                DB::raw('COALESCE(course.ten, request.course_name) AS course_name'),
                DB::raw('NULL AS class_name'),
                'request.created_at AS waiting_since',
                DB::raw("'" . BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_REASON_WAITING . "' AS reason_key")
            );

        if ($to) {
            $query->whereDate('request.created_at', '<=', $to);
        }

        return $query->get();
    }

    /**
     * Get students enrolled in classes that have no assigned teacher in the period.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return Collection
     */
    private function getStudentsInClassWithoutTeacher(?string $from, ?string $to): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'enrollment.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_sinhvien AS sv', 'sv.masv', '=', 'enrollment.masv')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->whereIn('class.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->where(function (Builder $teacherAssign) {
                $teacherAssign->whereNull('class.id_gv')
                    ->orWhere('class.id_gv', 0);
            })
            ->where(function (Builder $assistantAssign) {
                $assistantAssign->whereNull('class.id_gv2')
                    ->orWhere('class.id_gv2', 0);
            })
            ->where(function (Builder $builder) {
                $builder->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                    ->orWhere('enrollment.trang_thai', CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE);
            })
            ->select(
                'enrollment.masv',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))) AS student_name"),
                'course.ten AS course_name',
                'class.ten_lop AS class_name',
                'enrollment.created_at AS waiting_since',
                DB::raw("'" . BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_REASON_NO_TEACHER . "' AS reason_key")
            );

        $this->applyClassPeriodOverlap($query, $from, $to);

        return $query->get();
    }

    /**
     * Limit classes to those overlapping the selected period.
     *
     * @param Builder $query
     * @param string|null $from
     * @param string|null $to
     *
     * @return void
     */
    private function applyClassPeriodOverlap(Builder $query, ?string $from, ?string $to): void
    {
        $query->whereNull('class.deleted_at');

        if ($from) {
            $query->where(function (Builder $builder) use ($from) {
                $builder->whereNull('class.ngay_ket_thuc')
                    ->orWhereDate('class.ngay_ket_thuc', '>=', $from);
            });
        }

        if ($to) {
            $query->where(function (Builder $builder) use ($to) {
                $builder->whereNull('class.ngay_bat_dau')
                    ->orWhereDate('class.ngay_bat_dau', '<=', $to);
            });
        }
    }

    /**
     * Limit teachers to those without an assigned class overlapping the period.
     *
     * @param Builder $query
     * @param string|null $from
     * @param string|null $to
     *
     * @return void
     */
    private function applyTeacherWithoutClassConstraint(Builder $query, ?string $from, ?string $to): void
    {
        $query->whereNotExists(function (Builder $subQuery) use ($from, $to) {
            $subQuery->select(DB::raw(1))
                ->from('table_center_lophocphan AS class')
                ->where(function (Builder $teacherJoin) {
                    $teacherJoin->whereColumn('class.id_gv', 'teacher.id')
                        ->orWhereColumn('class.id_gv2', 'teacher.id');
                });

            $this->applyClassPeriodOverlap($subQuery, $from, $to);
        });
    }

    /**
     * Build base query for enrollment report teachers.
     *
     * @param string|null $search
     * @param int|null $gvId
     *
     * @return Builder
     */
    public function buildEnrollmentTeacherQuery(?string $search = null, ?int $gvId = null): Builder
    {
        $query = DB::table('table_giangvien')
            ->select('id', 'ma_gv', 'username', 'hodem', 'ten', 'email')
            ->orderBy('ma_gv')
            ->orderBy('ten')
            ->orderBy('id');

        if ($search) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('ma_gv', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%")
                    ->orWhere('hodem', 'LIKE', "%{$search}%")
                    ->orWhere('ten', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(COALESCE(hodem,''),' ',COALESCE(ten,''))"), 'LIKE', "%{$search}%");
            });
        }

        if ($gvId) {
            $query->where('id', $gvId);
        }

        return $query;
    }

    /**
     * Get paginated teachers for enrollment report.
     *
     * @param string|null $search
     * @param int|null $gvId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getEnrollmentReportTeachers(?string $search = null, ?int $gvId = null, int $perPage = BaoCaoConstants::ENROLLMENT_REPORT_PER_PAGE): LengthAwarePaginator
    {
        return $this->buildEnrollmentTeacherQuery($search, $gvId)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get summary metrics for enrollment report across all filtered teachers.
     *
     * @param string $weekStart
     * @param string $weekEnd
     * @param string|null $search
     * @param int|null $gvId
     *
     * @return array
     */
    public function getEnrollmentReportSummary(string $weekStart, string $weekEnd, ?string $search = null, ?int $gvId = null): array
    {
        $teacherQuery = $this->buildEnrollmentTeacherQuery($search, $gvId);
        $totalTeachers = $teacherQuery->count();

        $requestsQuery = DB::table('table_center_gv_baonghi AS bn')
            ->where('bn.huy', false)
            ->whereBetween('bn.ngay_nghi', [$weekStart, $weekEnd]);

        if ($search || $gvId) {
            $requestsQuery->whereIn('bn.gv_id', function (Builder $sub) use ($search, $gvId): void {
                $sub->select('id')->from('table_giangvien');

                if ($gvId) {
                    $sub->where('id', $gvId);
                }

                if ($search) {
                    $sub->where(function (Builder $q) use ($search): void {
                        $q->where('ma_gv', 'LIKE', "%{$search}%")
                            ->orWhere('username', 'LIKE', "%{$search}%")
                            ->orWhere('hodem', 'LIKE', "%{$search}%")
                            ->orWhere('ten', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw("CONCAT(COALESCE(hodem,''),' ',COALESCE(ten,''))"), 'LIKE', "%{$search}%");
                    });
                }
            });
        }

        $requests = $requestsQuery->get(['bn.id', 'bn.trang_thai']);

        return [
            'total_teachers' => $totalTeachers,
            'total_requests' => $requests->count(),
            'pending_requests' => $requests->where('trang_thai', BaoCaoConstants::ENROLLMENT_STATUS_PENDING)->count(),
            'approved_requests' => $requests->where('trang_thai', BaoCaoConstants::ENROLLMENT_STATUS_APPROVED)->count(),
            'rejected_requests' => $requests->where('trang_thai', BaoCaoConstants::ENROLLMENT_STATUS_REJECTED)->count(),
        ];
    }

    /**
     * Get requests for a given set of teacher IDs in a week range.
     *
     * @param array $teacherIds
     * @param string $weekStart
     * @param string $weekEnd
     *
     * @return Collection
     */
    public function getEnrollmentRequestsForTeachers(array $teacherIds, string $weekStart, string $weekEnd): Collection
    {
        if (empty($teacherIds)) {
            return collect();
        }

        return DB::table('table_center_gv_baonghi AS bn')
            ->leftJoin('table_center_lophocphan AS lhp', 'bn.center_lhp_id', '=', 'lhp.id')
            ->select(
                'bn.id',
                'bn.gv_id',
                'bn.center_lhp_id',
                'bn.ngay_nghi',
                'bn.so_tiet_nghi',
                'bn.ly_do',
                'bn.trang_thai',
                'lhp.ten_lop'
            )
            ->where('bn.huy', false)
            ->whereIn('bn.gv_id', $teacherIds)
            ->whereBetween('bn.ngay_nghi', [$weekStart, $weekEnd])
            ->orderBy('bn.ngay_nghi')
            ->orderBy('bn.id')
            ->get();
    }

    /**
     * Get all teachers for select options.
     *
     * @return Collection
     */
    public function getTeachersForEnrollmentDropdown(): Collection
    {
        return DB::table('table_giangvien')
            ->select('id', 'ma_gv', 'username', 'hodem', 'ten', 'email')
            ->orderBy('ten')
            ->orderBy('ma_gv')
            ->get();
    }

    /**
     * Get aggregated user accounts statistics with server-side pagination.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getUserAccountsStats(array $filters): array
    {
        return $this->analyticsRepository->getUserAccountsStats($filters);
    }

    /**
     * Get AI alerts report data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getAiAlertsData(array $filters): array
    {
        return $this->analyticsRepository->getAiAlertsData($filters);
    }

    /**
     * Update AI alert status.
     *
     * @param int $id
     * @param string $action
     *
     * @return bool
     */
    public function updateAiAlertStatus(int $id, string $action): bool
    {
        return $this->analyticsRepository->updateAiAlertStatus($id, $action);
    }
}

<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterCompanyConstants;
use App\Constants\CenterVaoMuonConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\SessionEvaluationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use stdClass;

class AdminVanHanhRepository
{
    public function __construct(
        private readonly AdminVanHanhEvaluationRepository $evaluationRepository,
        private readonly AdminVanHanhLeaveAndMakeupRepository $leaveAndMakeupRepository
    ) {
    }

    /**
     * Get a filtered, paginated company list.
     */
    public function getCompaniesPaginated(array $filters): LengthAwarePaginator
    {
        $query = DB::table('table_center_doanh_nghiep')
            ->select([
                'id', 'ten', 'ma_dn', 'dia_chi', 'nguoi_lien_he', 'email',
                'sdt', 'mo_ta', 'linh_vuc',
            ]);

        if (!empty($filters['search'])) {
            $keyword = '%' . trim((string)$filters['search']) . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('ten', 'LIKE', $keyword)
                    ->orWhere('ma_dn', 'LIKE', $keyword)
                    ->orWhere('nguoi_lien_he', 'LIKE', $keyword)
                    ->orWhere('email', 'LIKE', $keyword)
                    ->orWhere('sdt', 'LIKE', $keyword);
            });
        }

        if (!empty($filters['linh_vuc'])) {
            $query->where('linh_vuc', $filters['linh_vuc']);
        }

        $paginator = $query
            ->orderBy('ten')
            ->orderBy('id')
            ->paginate((int)($filters['per_page'] ?? CenterCompanyConstants::DEFAULT_PER_PAGE));

        return $paginator->appends(array_filter([
            'search' => $filters['search'] ?? null,
            'linh_vuc' => $filters['linh_vuc'] ?? null,
        ], static fn (mixed $value): bool => null !== $value && '' !== $value));
    }

    public function getCompanySectors(): Collection
    {
        return DB::table('table_center_doanh_nghiep')
            ->whereNotNull('linh_vuc')
            ->where('linh_vuc', '<>', '')
            ->distinct()
            ->orderBy('linh_vuc')
            ->pluck('linh_vuc');
    }

    public function countCompanies(): int
    {
        return DB::table('table_center_doanh_nghiep')->count();
    }

    public function companyExists(int $id): bool
    {
        return DB::table('table_center_doanh_nghiep')->where('id', $id)->exists();
    }

    public function createCompany(array $data): int
    {
        return DB::table('table_center_doanh_nghiep')->insertGetId($data);
    }

    public function updateCompany(int $id, array $data): bool
    {
        return DB::table('table_center_doanh_nghiep')->where('id', $id)->update($data) > 0;
    }

    public function deleteCompany(int $id): bool
    {
        return DB::table('table_center_doanh_nghiep')->where('id', $id)->delete() > 0;
    }

    /**
     * Get teaching schedules with their generated online session.
     *
     * @return Collection<int, stdClass>
     */
    public function getTeachingSchedules(): Collection
    {
        $externalPlatform = MeetingPlatformConstants::EXTERNAL;
        $latestSessionIds = DB::table('table_center_online_session')
            ->select(
                'center_lhp_id',
                'ngay_hoc',
                'gio_bat_dau',
                'gio_ket_thuc',
                DB::raw('MAX(id) AS online_session_id')
            )
            ->groupBy('center_lhp_id', 'ngay_hoc', 'gio_bat_dau', 'gio_ket_thuc');

        $onlineSessions = DB::table('table_center_online_session AS session')
            ->joinSub($latestSessionIds, 'latest_session', function ($join) {
                $join->on('latest_session.online_session_id', '=', 'session.id');
            })
            ->select(
                'latest_session.center_lhp_id',
                'latest_session.ngay_hoc',
                'latest_session.gio_bat_dau',
                'latest_session.gio_ket_thuc',
                'latest_session.online_session_id',
                'session.meeting_platform'
            );

        return DB::table('table_center_lich_day AS ld')
            ->join('table_center_lophocphan AS l', 'ld.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'l.id', '=', 'cfg.center_lhp_id')
            ->leftJoinSub($onlineSessions, 'online_session', function ($join) {
                $join->on('online_session.center_lhp_id', '=', 'ld.center_lhp_id')
                    ->on('online_session.ngay_hoc', '=', 'ld.ngay')
                    ->on('online_session.gio_bat_dau', '=', 'ld.gio_bat_dau')
                    ->on('online_session.gio_ket_thuc', '=', 'ld.gio_ket_thuc');
            })
            ->select(
                'ld.id',
                'ld.center_lhp_id',
                'ld.email_gv',
                'ld.ngay',
                'ld.gio_bat_dau',
                'ld.gio_ket_thuc',
                'ld.link_meeting',
                'ld.noi_dung',
                'l.ten_lop',
                'online_session.online_session_id',
                'online_session.meeting_platform',
                DB::raw("COALESCE(online_session.meeting_platform, cfg.room_type, '{$externalPlatform}') AS room_type")
            )
            ->orderByDesc('ld.ngay')
            ->orderBy('ld.gio_bat_dau')
            ->get();
    }

    /**
     * Get classes available for teaching schedules.
     *
     * @return Collection<int, stdClass>
     */
    public function getTeachingScheduleClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get holiday list query with optional filters.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public function getHolidaysQuery(array $filters): Builder
    {
        $query = DB::table('table_center_holiday AS h')
            ->leftJoin('table_center_lophocphan AS l', 'h.center_lhp_id', '=', 'l.id')
            ->select('h.id', 'h.ten', 'h.ngay_bat_dau', 'h.ngay_ket_thuc', 'h.ghi_chu', 'h.center_lhp_id', 'l.ten_lop');

        if (!empty($filters['center_lhp_id'])) {
            $query->where('h.center_lhp_id', $filters['center_lhp_id']);
        }

        if (!empty($filters['tu_ngay'])) {
            $query->where('h.ngay_ket_thuc', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $query->where('h.ngay_bat_dau', '<=', $filters['den_ngay']);
        }

        if (!empty($filters['keyword'])) {
            $query->where('h.ten', 'like', '%' . $filters['keyword'] . '%');
        }

        return $query->orderByDesc('h.ngay_bat_dau');
    }

    /**
     * Get classes for holiday settings.
     *
     * @return Collection
     */
    public function getHolidayClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Insert a new holiday.
     *
     * @param array $data
     *
     * @return bool
     */
    public function createHoliday(array $data): bool
    {
        return DB::table('table_center_holiday')->insert($data);
    }

    /**
     * Delete a holiday by id.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteHoliday(int $id): int
    {
        return DB::table('table_center_holiday')->where('id', $id)->delete();
    }

    /**
     * Get paginated student leave requests with quota aggregates.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getDonNghiRequests(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->leaveAndMakeupRepository->getDonNghiRequests($filters, $perPage);
    }

    /**
     * Get leave request counts grouped by status.
     *
     * @return array
     */
    public function getDonNghiStatusCounts(string|null $role = null): array
    {
        return $this->leaveAndMakeupRepository->getDonNghiStatusCounts($role);
    }

    /**
     * Get the latest leave requests of students and teachers.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentDonNghi(int $limit): Collection
    {
        return $this->leaveAndMakeupRepository->getRecentDonNghi($limit);
    }

    /**
     * Get the latest make-up class sessions from offline and online schedules.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentDayBu(int $limit): Collection
    {
        return $this->leaveAndMakeupRepository->getRecentDayBu($limit);
    }

    /**
     * Find a make-up session by source for cancellation.
     *
     * @param string $source
     * @param int $id
     *
     * @return object|null
     */
    public function findDayBuForCancel(string $source, int $id): ?object
    {
        return $this->leaveAndMakeupRepository->findDayBuForCancel($source, $id);
    }

    /**
     * Insert a make-up session into the online schedule.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertOnlineDayBu(array $data): int
    {
        return $this->leaveAndMakeupRepository->insertOnlineDayBu($data);
    }

    /**
     * Cancel a make-up session by source.
     *
     * @param string $source
     * @param int $id
     *
     * @return int
     */
    public function cancelDayBu(string $source, int $id): int
    {
        return $this->leaveAndMakeupRepository->cancelDayBu($source, $id);
    }

    /**
     * Get active classes for leave request filter.
     *
     * @return Collection
     */
    public function getDonNghiClasses(): Collection
    {
        return $this->leaveAndMakeupRepository->getDonNghiClasses();
    }

    /**
     * Get active student list for leave request creation dropdown.
     *
     * @return Collection
     */
    public function getDonNghiStudents(): Collection
    {
        return $this->leaveAndMakeupRepository->getDonNghiStudents();
    }

    /**
     * Get active teacher list for leave request creation dropdown.
     *
     * @return Collection
     */
    public function getDonNghiTeachers(): Collection
    {
        return $this->leaveAndMakeupRepository->getDonNghiTeachers();
    }

    /**
     * Get mapping of student identifiers to class IDs.
     *
     * @return array
     */
    public function getStudentClassMap(): array
    {
        return $this->leaveAndMakeupRepository->getStudentClassMap();
    }

    /**
     * Get mapping of teacher identifiers to class IDs.
     *
     * @return array
     */
    public function getTeacherClassMap(): array
    {
        return $this->leaveAndMakeupRepository->getTeacherClassMap();
    }

    /**
     * Get active classes for a student by student code (masv) and optional date.
     *
     * @param string $masv
     * @param string|null $date
     *
     * @return Collection
     */
    public function getDonNghiStudentClasses(string $masv, ?string $date = null): Collection
    {
        return $this->leaveAndMakeupRepository->getDonNghiStudentClasses($masv, $date);
    }

    /**
     * Get active classes for a teacher by teacher ID (id_gv) and optional date.
     *
     * @param int $teacherId
     * @param string|null $date
     *
     * @return Collection
     */
    public function getDonNghiTeacherClasses(int $teacherId, ?string $date = null): Collection
    {
        return $this->leaveAndMakeupRepository->getDonNghiTeacherClasses($teacherId, $date);
    }

    /**
     * Create a new student leave request.
     *
     * @param array $data
     *
     * @return int
     */
    public function createStudentLeave(array $data): int
    {
        return $this->leaveAndMakeupRepository->createStudentLeave($data);
    }

    /**
     * Create a new teacher leave request.
     *
     * @param array $data
     *
     * @return int
     */
    public function createTeacherLeave(array $data): int
    {
        return $this->leaveAndMakeupRepository->createTeacherLeave($data);
    }

    /**
     * Update leave request review status.
     *
     * @param int $id
     * @param array $payload
     *
     * @return int
     */
    public function updateDonNghiStatus(int $id, array $payload): int
    {
        return $this->leaveAndMakeupRepository->updateDonNghiStatus($id, $payload);
    }

    /**
     * Get class and teacher details for a leave approval notification.
     *
     * @param int $classId
     * @param string|null $masv
     *
     * @return object|null
     */
    public function getLeaveApprovalNotificationContext(int $classId, ?string $masv = null): ?object
    {
        return $this->leaveAndMakeupRepository->getLeaveApprovalNotificationContext($classId, $masv);
    }

    /**
     * Get programs with average score and review count from class evaluations.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getProgramsWithRatingStats(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        $query = DB::table('table_center_program AS p')
            ->leftJoin('table_center_lophocphan AS l', 'l.program_id', '=', 'p.id')
            ->leftJoin('table_center_danh_gia AS dg', function ($join): void {
                $join->on('dg.center_lhp_id', '=', 'l.id')
                    ->where('dg.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT);
                $this->applyPublishedEvaluationFilter($join, 'dg');
            })
            ->whereNull('p.deleted_at')
            ->select(
                'p.id',
                'p.ten',
                'p.ma',
                DB::raw('ROUND(AVG(dg.diem_so), 1) AS avg_diem'),
                DB::raw('COUNT(dg.id) AS so_dg'),
                DB::raw('COUNT(DISTINCT CASE WHEN dg.id IS NOT NULL THEN l.id END) AS class_count'),
                DB::raw('MAX(dg.created_at) AS latest_evaluation_at')
            )
            ->groupBy('p.id', 'p.ten', 'p.ma')
            ->orderBy('p.ten');

        if (!empty($filters['keyword'])) {
            $keyword = trim((string)$filters['keyword']);
            $query->where('p.ten', 'like', '%' . $keyword . '%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get overall stats for program evaluations based on filters.
     *
     * @param array $filters
     *
     * @return array{avg_score: float|null, total_reviews: int}
     */
    public function getDgChuongTrinhStats(array $filters = []): array
    {
        $query = DB::table('table_center_danh_gia AS dg')
            ->join('table_center_lophocphan AS l', 'dg.center_lhp_id', '=', 'l.id')
            ->join('table_center_program AS p', 'l.program_id', '=', 'p.id')
            ->where('dg.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereNull('p.deleted_at');
        $this->applyPublishedEvaluationFilter($query, 'dg');

        if (!empty($filters['keyword'])) {
            $query->where('p.ten', 'like', '%' . trim((string)$filters['keyword']) . '%');
        }

        if (!empty($filters['program_id'])) {
            $query->where('p.id', (int)$filters['program_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('dg.created_at', '>=', $filters['date_from'] . ' 00:00:00');
        }

        if (!empty($filters['date_to'])) {
            $query->where('dg.created_at', '<=', $filters['date_to'] . ' 23:59:59');
        }

        $avgRating = $query->avg('dg.diem_so');
        $totalReviews = $query->count('dg.id');

        return [
            'avg_score' => null !== $avgRating ? (float)$avgRating : null,
            'total_reviews' => $totalReviews,
        ];
    }

    /**
     * Get overall average rating from class evaluations linked to programs.
     *
     * @return float|null
     */
    public function getDgChuongTrinhAvgScore(): ?float
    {
        $query = DB::table('table_center_danh_gia AS dg')
            ->where('dg.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->join('table_center_lophocphan AS l', 'dg.center_lhp_id', '=', 'l.id')
            ->whereNotNull('l.program_id');
        $this->applyPublishedEvaluationFilter($query, 'dg');
        $avgRating = $query->avg('dg.diem_so');

        return null !== $avgRating ? (float)$avgRating : null;
    }

    /**
     * Get all active training programs for filter dropdowns.
     *
     * @return Collection
     */
    public function getAllProgramsForSelect(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->select(['id', 'ten'])
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get paginated teaching regulations with filters.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getQuyDinhGvList(array $filters): LengthAwarePaginator
    {
        $query = DB::table('table_center_quy_dinh_gv')
            ->select($this->quyDinhGvSelectColumns());

        if (!empty($filters['loai'])) {
            $query->where('loai', $filters['loai']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('tieu_de', 'like', '%' . $search . '%')
                    ->orWhere('noi_dung', 'like', '%' . $search . '%');
            });
        }

        $sort = $filters['sort'] ?? 'newest';

        if ('oldest' === $sort) {
            $query->orderBy('created_at');
        } elseif ('name' === $sort) {
            $query->orderBy('tieu_de');
        } else {
            $query->orderByDesc('created_at');
        }

        return $query->paginate(15)->withQueryString();
    }

    /**
     * Insert a new teaching regulation record.
     *
     * @param array $data
     *
     * @return bool
     */
    public function createQuyDinhGv(array $data): bool
    {
        return DB::table('table_center_quy_dinh_gv')->insert($this->filterQuyDinhGvPayload($data));
    }

    /**
     * Update an existing teaching regulation.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updateQuyDinhGv(int $id, array $data): int
    {
        return DB::table('table_center_quy_dinh_gv')
            ->where('id', $id)
            ->update($this->filterQuyDinhGvPayload($data));
    }

    /**
     * Delete a teaching regulation by ID.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteQuyDinhGv(int $id): int
    {
        return DB::table('table_center_quy_dinh_gv')->where('id', $id)->delete();
    }

    /**
     * Get paginated student online class entry rows.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getStudentOnlineEntryRows(array $filters, bool $paginate = true): LengthAwarePaginator|Collection
    {
        $query = $this->buildStudentOnlineEntryQuery($filters);
        $this->applyStudentOnlineEntrySort($query, $filters);

        if ($paginate) {
            return $query->paginate(CenterVaoMuonConstants::PER_PAGE)->withQueryString();
        }

        return $query->get();
    }

    /**
     * Get student online entry status counters.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getStudentOnlineEntryStats(array $filters): object
    {
        return $this->getOnlineEntryStats(
            $this->buildStudentOnlineEntryQuery($filters, false),
            $this->buildEntryStatusExpression()
        );
    }

    /**
     * Get teacher online entry rows.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getTeacherOnlineEntryRows(array $filters, bool $paginate = true): LengthAwarePaginator|Collection
    {
        $query = $this->buildTeacherOnlineEntryQuery($filters);
        $this->applyTeacherOnlineEntrySort($query, $filters);

        if ($paginate) {
            return $query->paginate(CenterVaoMuonConstants::PER_PAGE)->withQueryString();
        }

        return $query->get();
    }

    /**
     * Get combined or target-filtered online entry rows.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getVaoMuonOnlineEntryRows(array $filters, bool $paginate = true): LengthAwarePaginator|Collection
    {
        $target = $filters[CenterVaoMuonConstants::FILTER_PARAM_TARGET] ?? '';

        if (CenterVaoMuonConstants::TARGET_STUDENT === $target) {
            $query = $this->buildStudentOnlineEntryQuery($filters);
            $this->applyStudentOnlineEntrySort($query, $filters);
        } elseif (CenterVaoMuonConstants::TARGET_TEACHER === $target) {
            $query = $this->buildTeacherOnlineEntryQuery($filters);
            $this->applyTeacherOnlineEntrySort($query, $filters);
        } else {
            $studentQ = $this->buildStudentOnlineEntryQuery($filters);
            $teacherQ = $this->buildTeacherOnlineEntryQuery($filters);

            $combined = $studentQ->unionAll($teacherQ);
            $query = DB::query()->fromSub($combined, 'combined_entries');

            $sort = $filters['sort'] ?? CenterVaoMuonConstants::DEFAULT_SORT;
            $dir = $this->resolveSortDirection($filters);

            match ($sort) {
                CenterVaoMuonConstants::SORT_STUDENT_NAME,
                CenterVaoMuonConstants::SORT_TEACHER_NAME => $query->orderBy('person_name', $dir),
                CenterVaoMuonConstants::SORT_CLASS_NAME => $query->orderBy('ten_lop', $dir),
                CenterVaoMuonConstants::SORT_ACTUAL_JOIN => $query->orderBy('actual_joined_at', $dir),
                CenterVaoMuonConstants::SORT_STATUS => $query->orderBy('entry_status', $dir),
                default => $query
                    ->orderBy('ngay_hoc', $dir)
                    ->orderBy('gio_bat_dau', $dir)
                    ->orderByRaw('COALESCE(vm_created_at, actual_joined_at, TIMESTAMP(ngay_hoc, gio_bat_dau)) ' . $dir)
                    ->orderByRaw('vm_id ' . $dir),
            };
        }

        if ($paginate) {
            return $query->paginate(CenterVaoMuonConstants::PER_PAGE)->withQueryString();
        }

        return $query->get();
    }

    /**
     * Aggregate the filtered online-entry rows for dashboard counters.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getVaoMuonOnlineEntrySummary(array $filters): object
    {
        $target = $filters[CenterVaoMuonConstants::FILTER_PARAM_TARGET] ?? '';

        if (CenterVaoMuonConstants::TARGET_STUDENT === $target) {
            $query = $this->buildStudentOnlineEntryQuery($filters);
        } elseif (CenterVaoMuonConstants::TARGET_TEACHER === $target) {
            $query = $this->buildTeacherOnlineEntryQuery($filters);
        } else {
            $query = $this->buildStudentOnlineEntryQuery($filters)
                ->unionAll($this->buildTeacherOnlineEntryQuery($filters));
        }

        return DB::query()->fromSub($query, 'entry_rows')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN vm_id IS NOT NULL THEN 1 ELSE 0 END) AS manual_count')
            ->selectRaw('SUM(CASE WHEN vm_id IS NULL THEN 1 ELSE 0 END) AS automatic_count')
            ->selectRaw('COUNT(DISTINCT class_id) AS class_count')
            ->first() ?: (object)[
                'total' => 0,
                'manual_count' => 0,
                'automatic_count' => 0,
                'class_count' => 0,
            ];
    }

    /**
     * Get teacher online entry status counters.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getTeacherOnlineEntryStats(array $filters): object
    {
        return $this->getOnlineEntryStats(
            $this->buildTeacherOnlineEntryQuery($filters, false),
            $this->buildEntryStatusExpression($this->buildTeacherActualJoinExpression())
        );
    }

    /**
     * Get classes for vao-muon filters and manual form.
     *
     * @return Collection
     */
    public function getVaoMuonClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $query->whereNull('trang_thai')
                    ->orWhere('trang_thai', '!=', 'locked');
            })
            ->select('id', 'ten_lop', 'ma_lop', 'lich_hoc')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get online sessions for a class and date.
     *
     * @param int $classId
     * @param string $date
     *
     * @return Collection
     */
    public function getVaoMuonSessions(int $classId, string $date): Collection
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->where('session.center_lhp_id', $classId)
            ->whereDate('session.ngay_hoc', $date)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->whereNotNull('session.gio_bat_dau')
            ->whereNotIn('session.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ])
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.meeting_platform',
            ])
            ->orderBy('session.gio_bat_dau')
            ->orderBy('session.id')
            ->get();
    }

    /**
     * Find an exact online session for a manual late entry.
     *
     * @param int $sessionId
     * @param int $classId
     * @param string $date
     *
     * @return stdClass|null
     */
    public function findVaoMuonSession(int $sessionId, int $classId, string $date): ?stdClass
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->where('session.id', $sessionId)
            ->where('session.center_lhp_id', $classId)
            ->whereDate('session.ngay_hoc', $date)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->whereNotNull('session.gio_bat_dau')
            ->whereNotIn('session.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ])
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.meeting_platform',
            ])
            ->first();
    }

    /**
     * Check whether a student is actively assigned to a class.
     *
     * @param int $classId
     * @param string $identifier
     *
     * @return bool
     */
    public function isVaoMuonStudentAssigned(int $classId, string $identifier): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('class.deleted_at')
            ->whereNull('student.deleted_at')
            ->where(function (Builder $query) use ($identifier): void {
                $query->where('student.masv', $identifier)
                    ->orWhereRaw('LOWER(student.email) = ?', [mb_strtolower($identifier)]);
            })
            ->exists();
    }

    /**
     * Check whether a teacher is assigned to a class.
     *
     * @param int $classId
     * @param string $identifier
     *
     * @return bool
     */
    public function isVaoMuonTeacherAssigned(int $classId, string $identifier): bool
    {
        $teacher = DB::table('table_giangvien')
            ->whereNull('deleted_at')
            ->where(function (Builder $query) use ($identifier): void {
                $query->where('ma_gv', $identifier)
                    ->orWhere('username', $identifier)
                    ->orWhereRaw('LOWER(email) = ?', [mb_strtolower($identifier)]);
            })
            ->select('id')
            ->first();

        if (!$teacher) {
            return false;
        }

        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query) use ($teacher): void {
                $query->where('id_gv', $teacher->id)
                    ->orWhere('id_gv2', $teacher->id)
                    ->orWhereJsonContains('gv_chinh_json', (int)$teacher->id)
                    ->orWhereJsonContains('gv_chinh_json', (string)$teacher->id)
                    ->orWhereJsonContains('gv_phu_json', (int)$teacher->id)
                    ->orWhereJsonContains('gv_phu_json', (string)$teacher->id);
            })
            ->exists();
    }

    /**
     * Check whether another exact-session late entry already exists.
     *
     * @param int $sessionId
     * @param string $target
     * @param string $identifier
     * @param int|null $excludeId
     *
     * @return bool
     */
    public function vaoMuonRecordExists(
        int $sessionId,
        string $target,
        string $identifier,
        ?int $excludeId = null
    ): bool {
        $query = DB::table('table_center_vao_muon')
            ->where('online_session_id', $sessionId)
            ->where('doi_tuong', $target)
            ->where('email_or_masv', $identifier);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Insert a manual late-entry record.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertVaoMuonRecord(array $data): int
    {
        if (!empty($data['online_session_id'])) {
            DB::table('table_center_vao_muon')->upsert(
                [$data],
                ['online_session_id', 'doi_tuong', 'email_or_masv'],
                ['center_lhp_id', 'ngay', 'gio_vao', 'gio_bat_dau', 'muon_phut', 'ly_do', 'reported_by', 'updated_at']
            );

            return (int)DB::table('table_center_vao_muon')
                ->where('online_session_id', $data['online_session_id'])
                ->where('doi_tuong', $data['doi_tuong'])
                ->where('email_or_masv', $data['email_or_masv'])
                ->value('id');
        }

        return DB::table('table_center_vao_muon')->insertGetId($data);
    }

    /**
     * Update a manual late-entry record.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updateVaoMuonRecord(int $id, array $data): int
    {
        return DB::table('table_center_vao_muon')->where('id', $id)->update($data);
    }

    /**
     * Delete a manual late-entry record.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteVaoMuonRecord(int $id): int
    {
        return DB::table('table_center_vao_muon')->where('id', $id)->delete();
    }

    /**
     * Get classes that have student evaluations.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getStudentEvaluationClassPage(array $filters): LengthAwarePaginator
    {
        return $this->evaluationRepository->getStudentEvaluationClassPage($filters);
    }

    /**
     * Get student evaluation overview statistics.
     *
     * @return object
     */
    public function getStudentEvaluationStatistics(): object
    {
        return $this->evaluationRepository->getStudentEvaluationStatistics();
    }

    /**
     * Find one class with student evaluations.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findStudentEvaluationClass(int $classId): ?object
    {
        return $this->evaluationRepository->findStudentEvaluationClass($classId);
    }

    /**
     * Fetch bounded feedback pages for all displayed lessons in two queries.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $requestedPages
     *
     * @return array
     */
    public function getStudentEvaluationSessionPages(int $classId, Collection $sessions, array $requestedPages): array
    {
        return $this->evaluationRepository->getStudentEvaluationSessionPages($classId, $sessions, $requestedPages);
    }

    /**
     * Get student evaluations that no longer reference a class session.
     *
     * @param int $classId
     * @param int $page
     *
     * @return array
     */
    public function getUnlinkedStudentEvaluations(int $classId, int $page = 1): array
    {
        return $this->evaluationRepository->getUnlinkedStudentEvaluations($classId, $page);
    }

    /**
     * Get student identities by code or email.
     *
     * @param Collection $identifiers
     *
     * @return Collection
     */
    public function getStudentsByEvaluationIdentifiers(Collection $identifiers): Collection
    {
        return $this->evaluationRepository->getStudentsByEvaluationIdentifiers($identifiers);
    }

    /**
     * Get classes assigned to teachers with evaluation statistics.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getTeacherEvaluationClassPage(array $filters): LengthAwarePaginator
    {
        return $this->evaluationRepository->getTeacherEvaluationClassPage($filters);
    }

    /**
     * Get teacher evaluation overview statistics.
     *
     * @return object
     */
    public function getTeacherEvaluationStatistics(): object
    {
        return $this->evaluationRepository->getTeacherEvaluationStatistics();
    }

    /**
     * Find one class assigned to at least one teacher.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findTeacherEvaluationClass(int $classId): ?object
    {
        return $this->evaluationRepository->findTeacherEvaluationClass($classId);
    }

    /**
     * Fetch bounded teacher feedback pages for displayed sessions.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $requestedPages
     *
     * @return array
     */
    public function getTeacherEvaluationSessionPages(int $classId, Collection $sessions, array $requestedPages): array
    {
        return $this->evaluationRepository->getTeacherEvaluationSessionPages($classId, $sessions, $requestedPages);
    }

    /**
     * Get teacher evaluations no longer linked to a session.
     *
     * @param int $classId
     * @param int $page
     *
     * @return array
     */
    public function getUnlinkedTeacherEvaluations(int $classId, int $page = 1): array
    {
        return $this->evaluationRepository->getUnlinkedTeacherEvaluations($classId, $page);
    }

    /**
     * Get paginated list of classes with evaluations.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getClassEvaluationPage(array $filters): LengthAwarePaginator
    {
        return $this->evaluationRepository->getClassEvaluationPage($filters);
    }

    /**
     * Get class evaluation overview statistics.
     *
     * @param string $doiTuong
     *
     * @return object
     */
    public function getClassEvaluationStatistics(string $doiTuong = 'all'): object
    {
        return $this->evaluationRepository->getClassEvaluationStatistics($doiTuong);
    }

    /**
     * Find one class with aggregated evaluation statistics.
     *
     * @param int $classId
     * @param string $doiTuong
     *
     * @return object|null
     */
    public function findClassEvaluation(int $classId, string $doiTuong = 'all'): ?object
    {
        return $this->evaluationRepository->findClassEvaluation($classId, $doiTuong);
    }

    /**
     * Get paginated evaluations by class session.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $requestedPages
     * @param string $doiTuong
     *
     * @return array
     */
    public function getClassEvaluationSessionPages(int $classId, Collection $sessions, array $requestedPages, string $doiTuong = 'all'): array
    {
        return $this->evaluationRepository->getClassEvaluationSessionPages($classId, $sessions, $requestedPages, $doiTuong);
    }

    /**
     * Get evaluations that no longer reference a class session.
     *
     * @param int $classId
     * @param int $page
     * @param string $doiTuong
     *
     * @return array
     */
    public function getUnlinkedClassEvaluations(int $classId, int $page = 1, string $doiTuong = 'all'): array
    {
        return $this->evaluationRepository->getUnlinkedClassEvaluations($classId, $page, $doiTuong);
    }

    /**
     * Get teacher identities by email, code, or username.
     *
     * @param Collection $identifiers
     *
     * @return Collection
     */
    public function getTeachersByEvaluationIdentifiers(Collection $identifiers): Collection
    {
        return $this->evaluationRepository->getTeachersByEvaluationIdentifiers($identifiers);
    }

    /**
     * Get evaluations index data including paginated reviews, classes, and statistics.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getEvaluationsIndexData(array $filters): array
    {
        return $this->evaluationRepository->getEvaluationsIndexData($filters);
    }

    /**
     * Get legacy certificate templates ordered by default then newest.
     *
     * @return Collection
     */
    public function getCertificateTemplatesOrdered(): Collection
    {
        return DB::table('table_center_cert_template')
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Insert a legacy certificate template record.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertCertificateTemplate(array $data): void
    {
        DB::table('table_center_cert_template')->insert($data);
    }

    /**
     * Mark one certificate template as default.
     *
     * @param int $id
     *
     * @return void
     */
    public function setDefaultCertificateTemplate(int $id): void
    {
        DB::table('table_center_cert_template')->update(['is_default' => false]);
        DB::table('table_center_cert_template')->where('id', $id)->update(['is_default' => true]);
    }

    /**
     * Delete a legacy certificate template record.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteCertificateTemplate(int $id): void
    {
        DB::table('table_center_cert_template')->where('id', $id)->delete();
    }

    /**
     * Insert a teaching schedule row.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertTeachingSchedule(array $data): void
    {
        DB::table('table_center_lich_day')->insert($data);
    }

    /**
     * Delete a teaching schedule row by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteTeachingSchedule(int $id): void
    {
        DB::table('table_center_lich_day')->where('id', $id)->delete();
    }

    /**
     * Build filtered query for student device check records.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public function buildDeviceCheckQuery(array $filters): Builder
    {
        $query = DB::table('table_center_thiet_bi AS tb')
            ->leftJoin('table_center_lophocphan AS l', 'tb.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_sinhvien AS sv', 'tb.masv', '=', 'sv.masv')
            ->select(
                'tb.*',
                'l.ten_lop',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) AS hoten")
            );

        if (!empty($filters['lhp_id'])) {
            $query->where('tb.center_lhp_id', $filters['lhp_id']);
        }

        if (!empty($filters['chat_luong_mang'])) {
            $query->where('tb.chat_luong_mang', $filters['chat_luong_mang']);
        }

        if (array_key_exists('co_camera', $filters) && null !== $filters['co_camera']) {
            $query->where('tb.co_camera', (bool)$filters['co_camera']);
        }

        if (array_key_exists('co_mic', $filters) && null !== $filters['co_mic']) {
            $query->where('tb.co_mic', (bool)$filters['co_mic']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('tb.created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('tb.created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(function ($subQ) use ($keyword): void {
                $subQ->where('tb.masv', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('sv.hodem', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('sv.ten', 'LIKE', '%' . $keyword . '%')
                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))"), 'LIKE', '%' . $keyword . '%')
                    ->orWhere('tb.loai_thiet_bi', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('tb.he_dieu_hanh', 'LIKE', '%' . $keyword . '%');
            });
        }

        return $query;
    }

    /**
     * Get center classes for device check filter dropdown.
     *
     * @return Collection
     */
    public function getDeviceFilterClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Delete a device check record by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteDeviceCheck(int $id): void
    {
        DB::table('table_center_thiet_bi')->where('id', $id)->delete();
    }

    /**
     * Filter published evaluations when the moderation column exists.
     *
     * @param Builder|JoinClause $query
     * @param string $alias
     *
     * @return void
     */
    private function applyPublishedEvaluationFilter(Builder|JoinClause $query, string $alias): void
    {
        if (Schema::hasColumn('table_center_danh_gia', 'moderation_status')) {
            $query->where($alias . '.moderation_status', SessionEvaluationConstants::PUBLISHED);
        }
    }

    /**
     * Build base query for student online entry list.
     *
     * @param array $filters
     * @param bool $withSelect
     *
     * @return Builder
     */
    private function buildStudentOnlineEntryQuery(array $filters, bool $withSelect = true): Builder
    {
        $attendanceByMasv = $this->buildFirstJoinByMasvSubQuery();
        $attendanceByEmail = $this->buildFirstJoinByEmailSubQuery();
        $actualExpr = $this->buildActualJoinExpression();
        $statusExpr = $this->buildEntryStatusExpression($actualExpr);

        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->join('table_center_sv_lophocphan AS sl', function ($join) {
                $join->on('sl.center_lhp_id', '=', 'l.id')
                    ->where('sl.trang_thai', '=', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            })
            ->join('table_sinhvien AS sv', function ($join) {
                $join->on(DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('table_center_vao_muon AS vm', function ($join) {
                $join->on('vm.center_lhp_id', '=', 'l.id')
                    ->where('vm.doi_tuong', '=', CenterVaoMuonConstants::TARGET_STUDENT)
                    ->whereColumn('vm.online_session_id', 's.id')
                    ->where(function (Builder $identityQuery): void {
                        $identityQuery->whereRaw('LOWER(vm.email_or_masv) = LOWER(sv.email)')
                            ->orWhereColumn('vm.email_or_masv', 'sv.masv');
                    });
            })
            ->leftJoinSub($attendanceByMasv, 'att', function ($join) {
                $join->on('att.online_session_id', '=', 's.id')
                    ->on(DB::raw('att.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoinSub($attendanceByEmail, 'att_email', function ($join) {
                $join->on('att_email.online_session_id', '=', 's.id')
                    ->whereRaw('att_email.participant_email = LOWER(sv.email)');
            })
            ->whereNotNull('sv.masv')
            ->whereNull('sv.deleted_at')
            ->whereNotIn('s.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ]);

        if ($withSelect) {
            $query->select(
                's.id AS session_id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.trang_thai AS session_status',
                's.meeting_platform',
                'l.id AS class_id',
                'l.ma_lop',
                'l.ten_lop',
                DB::raw("'hv' AS target_role"),
                'sv.masv AS person_code',
                'sv.email AS person_email',
                'sv.email AS student_email',
                'sv.hodem',
                'sv.ten',
                DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS person_name"),
                'att.first_joined_at',
                'att_email.first_joined_at AS email_first_joined_at',
                'vm.id AS vm_id',
                'vm.online_session_id AS vm_online_session_id',
                'vm.reported_by AS vm_reported_by',
                'vm.created_at AS vm_created_at',
                'vm.gio_vao AS vao_muon_gio_vao',
                'vm.ngay AS vao_muon_ngay',
                'vm.muon_phut AS vao_muon_minutes',
                'vm.ly_do AS vao_muon_ly_do',
                DB::raw($actualExpr . ' AS actual_joined_at'),
                DB::raw($statusExpr . ' AS entry_status')
            );
        }

        $this->applyOnlineEntryCommonFilters($query, $filters);

        if (!empty($filters['q'])) {
            $keyword = '%' . $filters['q'] . '%';
            $query->where(function (Builder $sub) use ($keyword) {
                $sub->where('sv.masv', 'like', $keyword)
                    ->orWhere('sv.email', 'like', $keyword)
                    ->orWhere('sv.hodem', 'like', $keyword)
                    ->orWhere('sv.ten', 'like', $keyword)
                    ->orWhere('l.ten_lop', 'like', $keyword)
                    ->orWhere('l.ma_lop', 'like', $keyword)
                    ->orWhereRaw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) LIKE ?", [$keyword]);
            });
        }

        if (!empty($filters['status'])) {
            $query->whereRaw($statusExpr . ' = ?', [$filters['status']]);
        }

        return $query;
    }

    /**
     * Build base query for teacher online entry list.
     *
     * @param array $filters
     * @param bool $withSelect
     *
     * @return Builder
     */
    private function buildTeacherOnlineEntryQuery(array $filters, bool $withSelect = true): Builder
    {
        $attendanceSub = $this->buildTeacherFirstJoinSubQuery();
        $actualExpr = $this->buildTeacherActualJoinExpression();
        $statusExpr = $this->buildEntryStatusExpression($actualExpr);

        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', function ($join) {
                $join->on(function (Builder $assignmentQuery): void {
                    $assignmentQuery->whereColumn('l.id_gv', 'gv.id')
                        ->orWhereColumn('l.id_gv2', 'gv.id')
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), CAST(gv.id AS CHAR))")
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_chinh_json), l.gv_chinh_json, '[]'), JSON_QUOTE(CAST(gv.id AS CHAR)))")
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), CAST(gv.id AS CHAR))")
                        ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(l.gv_phu_json), l.gv_phu_json, '[]'), JSON_QUOTE(CAST(gv.id AS CHAR)))");
                });
            })
            ->leftJoin('table_center_vao_muon AS vm', function ($join) {
                $join->on('vm.center_lhp_id', '=', 'l.id')
                    ->where('vm.doi_tuong', '=', CenterVaoMuonConstants::TARGET_TEACHER)
                    ->whereColumn('vm.online_session_id', 's.id')
                    ->where(function (Builder $identityQuery): void {
                        $identityQuery->whereRaw('LOWER(vm.email_or_masv) = LOWER(gv.email)')
                            ->orWhereColumn('vm.email_or_masv', 'gv.ma_gv')
                            ->orWhereColumn('vm.email_or_masv', 'gv.username');
                    });
            })
            ->leftJoinSub($attendanceSub, 'att', function ($join) {
                $join->on('att.online_session_id', '=', 's.id')
                    ->whereRaw('att.participant_email = LOWER(gv.email)');
            })
            ->whereNotNull('gv.id')
            ->whereNotIn('s.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ]);

        if (Schema::hasColumn('table_center_lophocphan', 'deleted_at')) {
            $query->whereNull('l.deleted_at');
        }

        if ($withSelect) {
            $query->select(
                's.id AS session_id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.trang_thai AS session_status',
                's.meeting_platform',
                'l.id AS class_id',
                'l.ma_lop',
                'l.ten_lop',
                DB::raw("'gv' AS target_role"),
                'gv.ma_gv AS person_code',
                'gv.email AS person_email',
                'gv.email AS teacher_email',
                'gv.hodem',
                'gv.ten',
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS person_name"),
                'att.first_joined_at',
                DB::raw('NULL AS email_first_joined_at'),
                'vm.id AS vm_id',
                'vm.online_session_id AS vm_online_session_id',
                'vm.reported_by AS vm_reported_by',
                'vm.created_at AS vm_created_at',
                'vm.gio_vao AS vao_muon_gio_vao',
                'vm.ngay AS vao_muon_ngay',
                'vm.muon_phut AS vao_muon_minutes',
                'vm.ly_do AS vao_muon_ly_do',
                DB::raw($actualExpr . ' AS actual_joined_at'),
                DB::raw($statusExpr . ' AS entry_status')
            );
        }

        $this->applyOnlineEntryCommonFilters($query, $filters);

        if (!empty($filters['q'])) {
            $keyword = '%' . $filters['q'] . '%';
            $query->where(function (Builder $sub) use ($keyword) {
                $sub->where('gv.email', 'like', $keyword)
                    ->orWhere('gv.ma_gv', 'like', $keyword)
                    ->orWhere('gv.hodem', 'like', $keyword)
                    ->orWhere('gv.ten', 'like', $keyword)
                    ->orWhere('l.ten_lop', 'like', $keyword)
                    ->orWhere('l.ma_lop', 'like', $keyword)
                    ->orWhereRaw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) LIKE ?", [$keyword]);
            });
        }

        if (!empty($filters['status'])) {
            $query->whereRaw($statusExpr . ' = ?', [$filters['status']]);
        }

        return $query;
    }

    /**
     * Build first-join subquery from student attendance logs by student code.
     *
     * @return Builder
     */
    private function buildFirstJoinByMasvSubQuery(): Builder
    {
        $query = DB::table('table_center_online_attendance_log')
            ->whereNotNull('masv')
            ->where('masv', '!=', '')
            ->select(
                'online_session_id',
                'masv',
                DB::raw('MIN(joined_at) AS first_joined_at')
            )
            ->groupBy('online_session_id', 'masv');

        $this->applyAttendanceJoinConstraints($query);

        return $query;
    }

    /**
     * Build first-join subquery from attendance logs by participant email.
     *
     * @return Builder
     */
    private function buildFirstJoinByEmailSubQuery(): Builder
    {
        $query = DB::table('table_center_online_attendance_log')
            ->whereNotNull('participant_email')
            ->where('participant_email', '!=', '')
            ->select(
                'online_session_id',
                DB::raw('LOWER(participant_email) AS participant_email'),
                DB::raw('MIN(joined_at) AS first_joined_at')
            )
            ->groupBy('online_session_id', DB::raw('LOWER(participant_email)'));

        $this->applyAttendanceJoinConstraints($query);

        return $query;
    }

    /**
     * Build first-join subquery from teacher attendance logs.
     *
     * @return Builder
     */
    private function buildTeacherFirstJoinSubQuery(): Builder
    {
        return $this->buildFirstJoinByEmailSubQuery();
    }

    /**
     * Keep only valid join timestamps on attendance logs.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyAttendanceJoinConstraints(Builder $query): void
    {
        $query->whereNotNull('joined_at')
            ->where('joined_at', '>=', '1900-01-01 00:00:00');

        if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }
    }

    /**
     * Build SQL expression for student actual join datetime.
     *
     * @return string
     */
    private function buildActualJoinExpression(): string
    {
        return 'COALESCE(
            att.first_joined_at,
            att_email.first_joined_at,
            ' . $this->buildManualJoinExpression() . '
        )';
    }

    /**
     * Build SQL expression for teacher actual join datetime.
     *
     * @return string
     */
    private function buildTeacherActualJoinExpression(): string
    {
        return 'COALESCE(
            att.first_joined_at,
            ' . $this->buildManualJoinExpression() . '
        )';
    }

    /**
     * Build SQL expression for manual late-entry join datetime.
     *
     * @return string
     */
    private function buildManualJoinExpression(): string
    {
        return 'CASE
            WHEN vm.gio_vao IS NOT NULL AND vm.ngay IS NOT NULL AND vm.ngay >= \'1900-01-01\'
                THEN TIMESTAMP(DATE(vm.ngay), vm.gio_vao)
            ELSE NULL
        END';
    }

    /**
     * Build SQL expression indicating that a session has valid attendance data.
     *
     * @return string
     */
    private function buildAttendanceCoverageExpression(): string
    {
        $notDeleted = Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')
            ? ' AND attendance_coverage.deleted_at IS NULL'
            : '';

        return "EXISTS (
            SELECT 1
            FROM table_center_online_attendance_log AS attendance_coverage
            WHERE attendance_coverage.online_session_id = s.id
                AND attendance_coverage.joined_at IS NOT NULL
                AND attendance_coverage.joined_at >= '1900-01-01 00:00:00'
                {$notDeleted}
        )";
    }

    /**
     * Build SQL expression for entry status.
     *
     * @param string|null $actualExpression
     *
     * @return string
     */
    private function buildEntryStatusExpression(?string $actualExpression = null): string
    {
        $grace = (int)config(
            'center.late_entry_grace_minutes',
            CenterVaoMuonConstants::DEFAULT_LATE_GRACE_MINUTES
        );
        $scheduled = 'TIMESTAMP(s.ngay_hoc, s.gio_bat_dau)';
        $actual = $actualExpression ?? $this->buildActualJoinExpression();
        $onTime = CenterVaoMuonConstants::STATUS_ON_TIME;
        $late = CenterVaoMuonConstants::STATUS_LATE;
        $absent = CenterVaoMuonConstants::STATUS_ABSENT;
        $notStarted = CenterVaoMuonConstants::STATUS_NOT_STARTED;
        $noData = CenterVaoMuonConstants::STATUS_NO_DATA;
        $completedStatuses = "'" . implode("','", CenterClassSessionConstants::COMPLETED_SESSION_STATUSES) . "'";
        $isFinalized = "(s.actual_end_at IS NOT NULL OR s.trang_thai IN ({$completedStatuses}))";
        $isClassEnded = "(l.trang_thai IN ('locked', 'da_khoa', 'khoa', 'da_ket_thuc', 'completed', 'da_hoan_thanh', 'closed', 'da_dong') OR (l.ngay_ket_thuc IS NOT NULL AND l.ngay_ket_thuc < CURRENT_DATE()))";
        $isSessionEnded = "({$isFinalized} OR {$isClassEnded} OR (s.gio_ket_thuc IS NOT NULL AND TIMESTAMP(s.ngay_hoc, s.gio_ket_thuc) <= NOW()) OR (s.gio_ket_thuc IS NULL AND s.ngay_hoc < CURRENT_DATE()) OR (s.gio_ket_thuc IS NULL AND TIMESTAMP(s.ngay_hoc, s.gio_bat_dau) <= DATE_SUB(NOW(), INTERVAL 2 HOUR)))";

        return "CASE
            WHEN vm.id IS NOT NULL THEN '{$late}'
            WHEN {$actual} IS NULL AND {$isSessionEnded} THEN '{$absent}'
            WHEN {$actual} IS NULL AND {$scheduled} > NOW() THEN '{$notStarted}'
            WHEN {$actual} IS NULL THEN '{$noData}'
            WHEN {$actual} <= DATE_ADD({$scheduled}, INTERVAL {$grace} MINUTE) THEN '{$onTime}'
            ELSE '{$late}'
        END";
    }

    /**
     * Aggregate online entry status counters.
     *
     * @param Builder $query
     * @param string $statusExpr
     *
     * @return object
     */
    private function getOnlineEntryStats(Builder $query, string $statusExpr): object
    {
        return $query->selectRaw("
            COUNT(*) AS total,
            SUM(CASE WHEN {$statusExpr} = ? THEN 1 ELSE 0 END) AS on_time_count,
            SUM(CASE WHEN {$statusExpr} = ? THEN 1 ELSE 0 END) AS late_count,
            SUM(CASE WHEN {$statusExpr} = ? THEN 1 ELSE 0 END) AS not_started_count
        ", [
            CenterVaoMuonConstants::STATUS_ON_TIME,
            CenterVaoMuonConstants::STATUS_LATE,
            CenterVaoMuonConstants::STATUS_NOT_STARTED,
        ])->first() ?: (object)[
            'total' => 0,
            'on_time_count' => 0,
            'late_count' => 0,
            'not_started_count' => 0,
        ];
    }

    /**
     * Apply shared date/class filters for online entry queries.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyOnlineEntryCommonFilters(Builder $query, array $filters): void
    {
        $query->whereNull('s.deleted_at')
            ->whereNull('l.deleted_at');

        if (!empty($filters['tu_ngay'])) {
            $query->where('s.ngay_hoc', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $query->where('s.ngay_hoc', '<=', $filters['den_ngay']);
        }

        if (!empty($filters['center_lhp_id'])) {
            $query->where('l.id', (int)$filters['center_lhp_id']);
        }
    }

    /**
     * Apply sort for student online entry query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyStudentOnlineEntrySort(Builder $query, array $filters): void
    {
        $sort = $filters['sort'] ?? CenterVaoMuonConstants::DEFAULT_SORT;
        $dir = $this->resolveSortDirection($filters);

        match ($sort) {
            CenterVaoMuonConstants::SORT_STUDENT_NAME => $query
                ->orderBy('sv.ten', $dir)
                ->orderBy('sv.hodem', $dir),
            CenterVaoMuonConstants::SORT_CLASS_NAME => $query->orderBy('l.ten_lop', $dir),
            CenterVaoMuonConstants::SORT_ACTUAL_JOIN => $query->orderByRaw(
                $this->buildActualJoinExpression() . ' ' . $dir
            ),
            CenterVaoMuonConstants::SORT_STATUS => $query->orderByRaw(
                $this->buildEntryStatusExpression() . ' ' . $dir
            ),
            default => $query
                ->orderBy('s.ngay_hoc', $dir)
                ->orderBy('s.gio_bat_dau', $dir)
                ->orderByRaw('COALESCE(vm.created_at, ' . $this->buildActualJoinExpression() . ', TIMESTAMP(s.ngay_hoc, s.gio_bat_dau)) ' . $dir)
                ->orderByRaw('vm.id ' . $dir),
        };
    }

    /**
     * Apply sort for teacher online entry query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyTeacherOnlineEntrySort(Builder $query, array $filters): void
    {
        $sort = $filters['sort'] ?? CenterVaoMuonConstants::DEFAULT_SORT;
        $dir = $this->resolveSortDirection($filters);
        $actualExpr = $this->buildTeacherActualJoinExpression();
        $statusExpr = $this->buildEntryStatusExpression($actualExpr);

        match ($sort) {
            CenterVaoMuonConstants::SORT_TEACHER_NAME,
            CenterVaoMuonConstants::SORT_STUDENT_NAME => $query
                ->orderBy('gv.ten', $dir)
                ->orderBy('gv.hodem', $dir),
            CenterVaoMuonConstants::SORT_CLASS_NAME => $query->orderBy('l.ten_lop', $dir),
            CenterVaoMuonConstants::SORT_ACTUAL_JOIN => $query->orderByRaw($actualExpr . ' ' . $dir),
            CenterVaoMuonConstants::SORT_STATUS => $query->orderByRaw($statusExpr . ' ' . $dir),
            default => $query
                ->orderBy('s.ngay_hoc', $dir)
                ->orderBy('s.gio_bat_dau', $dir)
                ->orderByRaw('COALESCE(vm.created_at, ' . $actualExpr . ', TIMESTAMP(s.ngay_hoc, s.gio_bat_dau)) ' . $dir)
                ->orderByRaw('vm.id ' . $dir),
        };
    }

    /**
     * Get paginated make-up class sessions list from offline and online schedules.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getDayBuList(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->leaveAndMakeupRepository->getDayBuList($filters, $perPage);
    }

    /**
     * Get statistics for make-up sessions.
     *
     * @return array
     */
    public function getDayBuStats(): array
    {
        return $this->leaveAndMakeupRepository->getDayBuStats();
    }

    /**
     * Get active classes list.
     *
     * @return Collection
     */
    public function getActiveClassesList(): Collection
    {
        return $this->leaveAndMakeupRepository->getActiveClassesList();
    }

    /**
     * Get classes that can still receive a make-up session.
     *
     * @return Collection
     */
    public function getDayBuCreatableClasses(): Collection
    {
        return $this->leaveAndMakeupRepository->getDayBuCreatableClasses();
    }

    /**
     * Get active teachers list.
     *
     * @return Collection
     */
    public function getActiveTeachersList(): Collection
    {
        return $this->leaveAndMakeupRepository->getActiveTeachersList();
    }

    /**
     * Get teachers assigned to a class, main teacher first.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassTeachers(int $classId): Collection
    {
        return $this->leaveAndMakeupRepository->getClassTeachers($classId);
    }

    /**
     * Get approved leaves for teacher/class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getApprovedLeavesForClass(int $classId): Collection
    {
        return $this->leaveAndMakeupRepository->getApprovedLeavesForClass($classId);
    }

    /**
     * Check if a teacher has a schedule conflict on a given date and time range.
     * Checks both offline (table_center_lich_day) and online (table_center_online_session) sessions.
     *
     * @param string $teacherEmail
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $ignoreId
     *
     * @return object|null
     */
    public function checkTeacherConflict(string $teacherEmail, string $date, string $startTime, string $endTime, ?int $ignoreId = null): ?object
    {
        return $this->leaveAndMakeupRepository->checkTeacherConflict($teacherEmail, $date, $startTime, $endTime, $ignoreId);
    }

    /**
     * Check if a class has a schedule conflict on a given date and time range.
     * Checks both offline (table_center_lich_day) and online (table_center_online_session) sessions.
     *
     * @param int $classId
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $ignoreId
     *
     * @return object|null
     */
    public function checkClassConflict(int $classId, string $date, string $startTime, string $endTime, ?int $ignoreId = null): ?object
    {
        return $this->leaveAndMakeupRepository->checkClassConflict($classId, $date, $startTime, $endTime, $ignoreId);
    }

    /**
     * Insert new make-up session record.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertDayBu(array $data): int
    {
        return $this->leaveAndMakeupRepository->insertDayBu($data);
    }

    /**
     * Delete make-up session record by ID.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteDayBu(int $id): int
    {
        return $this->leaveAndMakeupRepository->deleteDayBu($id);
    }

    /**
     * Resolve sort direction from filters.
     *
     * @param array $filters
     *
     * @return string
     */
    private function resolveSortDirection(array $filters): string
    {
        return ($filters['dir'] ?? CenterVaoMuonConstants::DEFAULT_SORT_DIR) === CenterVaoMuonConstants::SORT_ASC
            ? CenterVaoMuonConstants::SORT_ASC
            : CenterVaoMuonConstants::SORT_DESC;
    }

    /**
     * List columns for teaching regulations.
     *
     * @return array
     */
    private function quyDinhGvSelectColumns(): array
    {
        $columns = [
            'id',
            'tieu_de',
            'noi_dung',
            'loai',
            'is_active',
            'created_by',
            'created_at',
            'updated_at',
        ];

        if ($this->quyDinhGvHasFileColumns()) {
            $columns[] = 'file_path';
            $columns[] = 'file_name';
        }

        return $columns;
    }

    /**
     * Drop file fields when the local table does not have them.
     *
     * @param array $data
     *
     * @return array
     */
    private function filterQuyDinhGvPayload(array $data): array
    {
        if ($this->quyDinhGvHasFileColumns()) {
            return $data;
        }

        unset($data['file_path'], $data['file_name']);

        return $data;
    }

    /**
     * Check whether regulation file columns exist.
     *
     * @return bool
     */
    private function quyDinhGvHasFileColumns(): bool
    {
        return Schema::hasColumn('table_center_quy_dinh_gv', 'file_path')
            && Schema::hasColumn('table_center_quy_dinh_gv', 'file_name');
    }

    /**
     * Get paginated Center Permissions based on filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedPermissions(array $filters, int $perPage = 15)
    {
        $query = DB::table('table_center_admin_permission AS permission');
        $keyword = trim((string)($filters['keyword'] ?? ''));
        $role = trim((string)($filters['vai_tro'] ?? ''));
        $status = $filters['trang_thai'] ?? null;

        if ('' !== $keyword) {
            $keywordPattern = '%' . $keyword . '%';
            $query->where(function ($keywordQuery) use ($keywordPattern) {
                $keywordQuery
                    ->where('permission.email', 'like', $keywordPattern)
                    ->orWhere('permission.ho_ten', 'like', $keywordPattern);
            });
        }

        if ('' !== $role) {
            $legacyRoles = [
                'trungtam_admin' => ['trungtam_admin', 'admin'],
                'trungtam_ctv' => ['trungtam_ctv', 'manager'],
                'trungtam_covan' => ['trungtam_covan', 'viewer'],
            ];

            $query->whereIn('permission.vai_tro', $legacyRoles[$role] ?? [$role]);
        }

        if (null !== $status && '' !== (string)$status) {
            $query->where('permission.trang_thai', (int)$status);
        }

        return $query
            ->orderByDesc('permission.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Store a new Center Permission.
     *
     * @param array $data
     *
     * @return bool
     */
    public function storePermission(array $data)
    {
        return DB::table('table_center_admin_permission')->insert($data);
    }

    /**
     * Find a Center Permission by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findPermissionById(int $id)
    {
        return DB::table('table_center_admin_permission')->where('id', $id)->first();
    }

    /**
     * Check if a Permission email exists.
     *
     * @param string $email
     * @param int|null $ignoreId
     *
     * @return bool
     */
    public function checkPermissionEmailExists(string $email, ?int $ignoreId = null)
    {
        $q = DB::table('table_center_admin_permission')->where('email', $email);

        if ($ignoreId) {
            $q->where('id', '!=', $ignoreId);
        }

        return $q->exists();
    }

    /**
     * Update a Center Permission by ID.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updatePermission(int $id, array $data)
    {
        return DB::table('table_center_admin_permission')->where('id', $id)->update($data);
    }

    /**
     * Delete a Center Permission by ID.
     *
     * @param int $id
     *
     * @return int
     */
    public function deletePermission(int $id)
    {
        return DB::table('table_center_admin_permission')->where('id', $id)->delete();
    }
}

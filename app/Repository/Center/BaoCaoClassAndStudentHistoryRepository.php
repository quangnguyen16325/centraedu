<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassAssignmentConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\LazyCollection;

class BaoCaoClassAndStudentHistoryRepository
{
    private static array $schemaTableCache = [];
    private static array $schemaColumnCache = [];

    /**
     * Get students available in the learning-history report.
     */
    public function getStudentsForHistory(?string $search = null, ?string $mentorEmail = null, int $limit = 500): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->where('sl.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select(
                'sl.masv',
                DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS ho_ten")
            )
            ->distinct();

        if (null !== $mentorEmail) {
            $query->whereExists(function (Builder $assignment) use ($mentorEmail): void {
                $assignment->selectRaw('1')
                    ->from('table_center_mentor_assignment AS history_mentor')
                    ->whereColumn('history_mentor.masv', 'sl.masv')
                    ->where('history_mentor.mentor_email', $mentorEmail)
                    ->where('history_mentor.trang_thai', 'active');
            });
        }

        if ($search) {
            $query->where(function (Builder $where) use ($search): void {
                $where->where('sl.masv', 'LIKE', "%{$search}%")
                    ->orWhere(
                        DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))"),
                        'LIKE',
                        "%{$search}%"
                    );
            });
        }

        return $query->orderBy('sl.masv')->limit($limit)->get();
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
        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->where('sl.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('l.deleted_at')
            ->select('l.id', 'l.ten_lop')
            ->distinct();

        if ($masv) {
            $query->where('sl.masv', $masv);
        }

        if ($mentorEmail) {
            $query->whereExists(function (Builder $assignment) use ($mentorEmail): void {
                $assignment->selectRaw('1')
                    ->from('table_center_mentor_assignment AS history_mentor')
                    ->whereColumn('history_mentor.masv', 'sl.masv')
                    ->where('history_mentor.mentor_email', $mentorEmail)
                    ->where('history_mentor.trang_thai', 'active');
            });
        }

        return $query->orderBy('l.ten_lop')->get();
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
        return $this->getStudentsForHistory(
            $search,
            $mentorEmail,
            BaoCaoConstants::STUDENT_HISTORY_SELECT_LIMIT
        );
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
        $query = DB::table('table_sinhvien AS sv')
            ->where('sv.masv', $masv)
            ->select(
                'sv.masv',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem,''), ' ', COALESCE(sv.ten,''))) AS ho_ten")
            );

        if (null !== $mentorEmail) {
            $query->whereExists(function (Builder $assignment) use ($mentorEmail): void {
                $assignment->selectRaw('1')
                    ->from('table_center_mentor_assignment AS history_mentor')
                    ->whereColumn('history_mentor.masv', 'sv.masv')
                    ->where('history_mentor.mentor_email', $mentorEmail)
                    ->where('history_mentor.trang_thai', 'active');
            });
        }

        return $query->first();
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
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->where('l.id', $classId)
            ->whereNull('l.deleted_at')
            ->select('l.id', 'l.ten_lop', 'l.lich_hoc')
            ->first();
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
        $query = DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->whereExists(function (Builder $enrollment): void {
                $enrollment->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS history_enrollment')
                    ->whereColumn('history_enrollment.center_lhp_id', 'class.id')
                    ->where('history_enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            })
            ->select(
                'class.id',
                'class.ten_lop',
                'class.lich_hoc',
                'teacher.ma_gv AS teacher_code',
                DB::raw("TRIM(CONCAT(COALESCE(teacher.hodem, ''), ' ', COALESCE(teacher.ten, ''))) AS teacher_name")
            );

        if ($mentorEmail) {
            $query->whereExists(function (Builder $enrollment) use ($mentorEmail): void {
                $enrollment->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS scoped_enrollment')
                    ->join('table_center_mentor_assignment AS history_mentor', 'history_mentor.masv', '=', 'scoped_enrollment.masv')
                    ->whereColumn('scoped_enrollment.center_lhp_id', 'class.id')
                    ->where('scoped_enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                    ->where('history_mentor.mentor_email', $mentorEmail)
                    ->where('history_mentor.trang_thai', 'active');
            });
        }

        return $query->first();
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
        $query = DB::table('table_center_lesson_contents')
            ->where('is_active', 1)
            ->whereNotNull('content_type')
            ->distinct()
            ->orderBy('content_type');

        if ($classId) {
            $query->where('center_lhp_id', $classId);
        }

        return $query->pluck('content_type')
            ->push(BaoCaoConstants::STUDENT_HISTORY_LESSON_TYPE_ONLINE)
            ->unique()
            ->values();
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
        $studentCounts = $this->buildStudentHistoryClassStudentCounts($filters);
        $classQuery = DB::query()
            ->fromSub($this->buildStudentHistoryRowsQuery($filters), 'history_class_rows')
            ->leftJoinSub(
                $studentCounts,
                'history_class_student_counts',
                'history_class_student_counts.class_id',
                '=',
                'history_class_rows.class_id'
            )
            ->select(
                'history_class_rows.class_id',
                'history_class_rows.class_code',
                'history_class_rows.class_name'
            )
            ->selectRaw('MAX(sort_at) AS latest_activity_at')
            ->selectRaw('MAX(teacher_code) AS teacher_code')
            ->selectRaw('MAX(teacher_name) AS teacher_name')
            ->selectRaw('COALESCE(MAX(history_class_student_counts.student_count), 0) AS student_count')
            ->selectRaw('COUNT(*) AS history_count')
            ->selectRaw('COALESCE(ROUND(AVG(progress_pct)), 0) AS avg_progress')
            ->groupBy(
                'history_class_rows.class_id',
                'history_class_rows.class_code',
                'history_class_rows.class_name'
            )
            ->orderByDesc('latest_activity_at')
            ->orderByDesc('class_id');

        return $classQuery
            ->paginate(BaoCaoConstants::STUDENT_HISTORY_CLASSES_PER_PAGE)
            ->withQueryString();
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
        return $this->buildStudentHistoryRowsQuery($filters)
            ->orderByDesc('sort_at')
            ->orderByDesc('row_id')
            ->paginate(BaoCaoConstants::STUDENT_HISTORY_CHILD_ROWS_PER_PAGE)
            ->withQueryString();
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
        return $this->buildStudentHistoryRowsQuery($filters)
            ->orderByDesc('sort_at')
            ->orderByDesc('row_id')
            ->cursor();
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
        $query = $this->buildStudentHistoryRowsQuery($filters);
        $query->select([]);

        return $query
            ->selectRaw(
                'COUNT(*) AS total,
                SUM(CASE WHEN progress_pct >= 100 THEN 1 ELSE 0 END) AS completed,
                COALESCE(ROUND(AVG(progress_pct)), 0) AS avg_progress,
                COALESCE(SUM(CASE WHEN unit = ? THEN participation_value ELSE 0 END), 0) AS participation_sessions,
                COALESCE(SUM(participation_hours), 0) AS participation_hours',
                ['Buổi']
            )
            ->first() ?: (object)[];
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
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $search = $filters['search'] ?? null;
        $classSearch = $filters['class_search'] ?? null;
        $lhpId = isset($filters['lhp_id']) ? (int)$filters['lhp_id'] : null;
        $status = $filters['trang_thai'] ?? null;
        $sort = $filters['sort'] ?? 'recent';

        $retentionDate = Carbon::now()
            ->subDays(BaoCaoConstants::CLASS_HISTORY_RETENTION_DAYS)
            ->toDateString();

        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->select([
                's.id',
                's.center_lhp_id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.trang_thai',
                's.meeting_url',
                's.recording_url',
                's.actual_start_at',
                's.actual_end_at',
                's.so_sv_co_mat',
                's.so_sv_vang',
                'l.ten_lop AS class_name',
                'l.ten_lop',
                'l.ma_lop AS class_code',
                'l.ma_lop',
                'l.so_luong_toi_da',
                'l.trang_thai AS class_status',
                'l.ngay_ket_thuc AS class_end_date',
                'l.cau_hinh_truc_tuyen',
                'l.cau_hinh_truc_tiep',
                'l.id_gv',
                'gv.id AS gv_id',
                'gv.ma_gv AS gv_code',
                'gv.email AS gv_email',
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS gv_name"),
            ]);

        if ($this->hasColumn('table_center_online_session', 'deleted_at')) {
            $query->where(function (Builder $builder) use ($retentionDate) {
                $builder->whereNull('s.deleted_at')
                    ->orWhere('s.deleted_at', '>=', $retentionDate);
            });
        }

        if ($this->hasColumn('table_center_lophocphan', 'deleted_at')) {
            $query->whereNull('l.deleted_at');
        }

        $query->where(function (Builder $builder) {
            $builder->whereNotIn('s.trang_thai', ['huy', 'cancelled', 'da_huy'])
                ->orWhereNotNull('s.actual_start_at');
        });

        if ($from) {
            $query->where('s.ngay_hoc', '>=', $from);
        }

        if ($to) {
            $query->where('s.ngay_hoc', '<=', $to);
        } elseif (!$from) {
            $query->where('s.ngay_hoc', '<=', Carbon::now()->toDateString());
        }

        if ($lhpId) {
            $query->where('s.center_lhp_id', $lhpId);
        }

        if ($classSearch) {
            $query->where(function (Builder $builder) use ($classSearch) {
                $builder->where('l.ten_lop', $classSearch)
                    ->orWhere('l.ma_lop', $classSearch);
            });
        }

        if ($search) {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('l.ten_lop', $search)
                    ->orWhere('l.ma_lop', $search)
                    ->orWhere('gv.email', $search)
                    ->orWhere('gv.ma_gv', $search)
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,''))"), $search)
                    ->orWhereExists(function ($sub) use ($search) {
                        $sub->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan AS sl')
                            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
                            ->whereColumn('sl.center_lhp_id', 'l.id')
                            ->where(function ($svBuilder) use ($search) {
                                $svBuilder->where('sv.masv', $search)
                                    ->orWhere('sv.email', $search)
                                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))"), $search);
                            });
                    });
            });
        }

        if ($status) {
            $query->where('s.trang_thai', $status);
        }

        if ('oldest' === $sort) {
            $query->orderBy('s.ngay_hoc', 'ASC')
                ->orderBy('s.gio_bat_dau', 'ASC')
                ->orderBy('s.id', 'ASC');
        } else {
            $query->orderBy('s.ngay_hoc', 'DESC')
                ->orderBy('s.gio_bat_dau', 'DESC')
                ->orderBy('s.id', 'DESC');
        }

        if ($paginate) {
            return $query->paginate($perPage)->withQueryString();
        }

        return $query->get();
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
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS sl')
            ->join(
                'table_sinhvien AS sv',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->whereIn('sl.center_lhp_id', $classIds)
            ->where('sl.trang_thai', 0)
            ->select('sl.center_lhp_id', 'sv.ten', 'sv.hodem', 'sl.masv', 'sv.email')
            ->orderBy('sv.ten')
            ->get();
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
        if (empty($sessionIds) || !$this->hasTable('table_center_online_attendance_log')) {
            return collect();
        }

        $query = DB::table('table_center_online_attendance_log')
            ->whereIn('online_session_id', $sessionIds);

        if ($this->hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->orderBy('joined_at')->get();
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
        if (empty($sessionIds) || !$this->hasTable('table_center_classroom_recordings')) {
            return collect();
        }

        return DB::table('table_center_classroom_recordings')
            ->whereIn('session_id', $sessionIds)
            ->where('status', 'completed')
            ->get();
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
        $diemdanh = collect();
        $vaoMuon = collect();

        if (!empty($classIds) && !empty($dates)) {
            if ($this->hasTable('table_center_diemdanh')) {
                $diemDanhQuery = DB::table('table_center_diemdanh')
                    ->whereIn('center_lhp_id', $classIds)
                    ->whereIn('ngay', $dates);

                if ($this->hasColumn('table_center_diemdanh', 'session_id') && !empty($sessionIds)) {
                    $diemDanhQuery->where(function (Builder $query) use ($sessionIds): void {
                        $query->whereIn('session_id', $sessionIds)
                            ->orWhereNull('session_id');
                    });
                }

                $diemdanh = $diemDanhQuery->get();
            }

            if ($this->hasTable('table_center_vao_muon')) {
                $vaoMuonQuery = DB::table('table_center_vao_muon')
                    ->whereIn('center_lhp_id', $classIds)
                    ->whereIn('ngay', $dates);

                if ($this->hasColumn('table_center_vao_muon', 'online_session_id') && !empty($sessionIds)) {
                    $vaoMuonQuery->where(function (Builder $query) use ($sessionIds): void {
                        $query->whereIn('online_session_id', $sessionIds)
                            ->orWhereNull('online_session_id');
                    });
                }

                $vaoMuon = $vaoMuonQuery->get();
            }
        }

        return [
            'diemdanh' => $diemdanh,
            'vao_muon' => $vaoMuon,
        ];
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
        if (empty($classIds) || empty($dates)) {
            return collect();
        }

        $query = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereIn('ngay_hoc', $dates)
            ->whereNotIn('trang_thai', ['huy', 'cancelled', 'da_huy']);

        if (Schema::hasColumn('table_center_online_session', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query
            ->selectRaw('center_lhp_id, ngay_hoc, COUNT(*) AS session_count')
            ->groupBy('center_lhp_id', 'ngay_hoc')
            ->get();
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
        if (empty($sessionIds) || !Schema::hasTable('table_center_online_attendance_log')) {
            return [];
        }

        $summary = [];
        $logsQuery = DB::table('table_center_online_attendance_log')
            ->whereIn('online_session_id', $sessionIds)
            ->whereNotNull('masv')
            ->orderBy('joined_at');

        if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $retentionDate = Carbon::now()
                ->subDays(BaoCaoConstants::CLASS_HISTORY_RETENTION_DAYS)
                ->toDateString();
            $logsQuery->where(function (Builder $builder) use ($retentionDate) {
                $builder->whereNull('deleted_at')
                    ->orWhere('deleted_at', '>=', $retentionDate);
            });
        }

        $logs = $logsQuery->get();

        foreach ($logs as $log) {
            $key = $log->online_session_id . '|' . $log->masv;
            $joinedAt = $log->joined_at ? Carbon::parse($log->joined_at) : null;
            $leftAt = $log->left_at ? Carbon::parse($log->left_at) : null;
            $durationSeconds = (int)($log->duration_seconds ?? 0);

            if ($joinedAt && !$leftAt) {
                $durationSeconds += max(0, $joinedAt->diffInSeconds(now()));
            }

            if (!isset($summary[$key])) {
                $summary[$key] = [
                    'joined_at' => $joinedAt,
                    'left_at' => $leftAt,
                    'duration_seconds' => $durationSeconds,
                ];

                continue;
            }

            if ($joinedAt && (!$summary[$key]['joined_at'] || $joinedAt->lt($summary[$key]['joined_at']))) {
                $summary[$key]['joined_at'] = $joinedAt;
            }

            if ($leftAt && (!$summary[$key]['left_at'] || $leftAt->gt($summary[$key]['left_at']))) {
                $summary[$key]['left_at'] = $leftAt;
            }

            $summary[$key]['duration_seconds'] += $durationSeconds;
        }

        return $summary;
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
        $participantType = $filters['participant_type'] ?? BaoCaoConstants::CLASS_HISTORY_DEFAULT_PARTICIPANT_TYPE;

        if ($paginate && (null === $participantType || '' === $participantType || 'all' === $participantType)) {
            return $this->paginateMixedClassHistory($filters, $perPage, $totalOverride);
        }

        $query = $this->buildClassHistoryFlatQuery($filters);

        if ($paginate) {
            return $query->paginate($perPage)->withQueryString();
        }

        return $query->get();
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
        return $this->buildClassHistoryFlatQuery($filters)->lazy($batchSize);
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
        if (empty($sessionIds) || empty($studentIds) || !Schema::hasTable('table_center_online_attendance_log')) {
            return collect();
        }

        $logsQuery = DB::table('table_center_online_attendance_log')
            ->whereIn('online_session_id', $sessionIds)
            ->whereIn('masv', $studentIds)
            ->orderBy('joined_at');

        if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $retentionDate = Carbon::now()
                ->subDays(BaoCaoConstants::CLASS_HISTORY_RETENTION_DAYS)
                ->toDateString();
            $logsQuery->where(function (Builder $builder) use ($retentionDate) {
                $builder->whereNull('deleted_at')
                    ->orWhere('deleted_at', '>=', $retentionDate);
            });
        }

        return $logsQuery->get();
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
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $search = $filters['search'] ?? null;
        $classSearch = $filters['class_search'] ?? null;
        $lhpId = isset($filters['lhp_id']) ? (int)$filters['lhp_id'] : null;
        $status = $filters['trang_thai'] ?? null;
        $participantType = $filters['participant_type'] ?? BaoCaoConstants::CLASS_HISTORY_DEFAULT_PARTICIPANT_TYPE;

        $retentionDate = Carbon::now()
            ->subDays(BaoCaoConstants::CLASS_HISTORY_RETENTION_DAYS)
            ->toDateString();
        $sessionHasDeletedAt = $this->hasColumn('table_center_online_session', 'deleted_at');
        $classHasDeletedAt = $this->hasColumn('table_center_lophocphan', 'deleted_at');
        $attendanceLogExists = $this->hasTable('table_center_online_attendance_log');
        $attendanceLogHasDeletedAt = $attendanceLogExists && $this->hasColumn('table_center_online_attendance_log', 'deleted_at');

        $sessionQuery = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id');

        if ($sessionHasDeletedAt) {
            $sessionQuery->where(function (Builder $builder) use ($retentionDate) {
                $builder->whereNull('s.deleted_at')
                    ->orWhere('s.deleted_at', '>=', $retentionDate);
            });
        }

        if ($classHasDeletedAt) {
            $sessionQuery->whereNull('l.deleted_at');
        }

        $sessionQuery->where(function (Builder $builder) {
            $builder->whereNotIn('s.trang_thai', ['huy', 'cancelled', 'da_huy'])
                ->orWhereNotNull('s.actual_start_at');
        });

        if ($from) {
            $sessionQuery->where('s.ngay_hoc', '>=', $from);
        }

        if ($to) {
            $sessionQuery->where('s.ngay_hoc', '<=', $to);
        } elseif (!$from) {
            $sessionQuery->where('s.ngay_hoc', '<=', Carbon::now()->toDateString());
        }

        if ($lhpId) {
            $sessionQuery->where('s.center_lhp_id', $lhpId);
        }

        if ($classSearch) {
            $sessionQuery->where(function (Builder $builder) use ($classSearch) {
                $builder->where('l.ten_lop', $classSearch)
                    ->orWhere('l.ma_lop', $classSearch);
            });
        }

        if ($status) {
            $sessionQuery->where('s.trang_thai', $status);
        }

        if ($search) {
            $sessionQuery->where(function (Builder $builder) use ($search) {
                $builder->where('l.ten_lop', $search)
                    ->orWhere('l.ma_lop', $search)
                    ->orWhere('gv.email', $search)
                    ->orWhere('gv.ma_gv', $search)
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,''))"), $search)
                    ->orWhereExists(function ($sub) use ($search) {
                        $sub->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan AS sl')
                            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
                            ->whereColumn('sl.center_lhp_id', 'l.id')
                            ->where(function ($svBuilder) use ($search) {
                                $svBuilder->where('sv.masv', $search)
                                    ->orWhere('sv.email', $search)
                                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))"), $search);
                            });
                    });
            });
        }

        $sessionRows = (clone $sessionQuery)->get([
            's.id',
            's.center_lhp_id',
            'l.id_gv',
            's.actual_start_at',
            'gv.id AS gv_id',
            'gv.email AS gv_email',
            'gv.ma_gv AS gv_code',
        ]);

        $totalSessions = $sessionRows->count();
        $classIds = $sessionRows->pluck('center_lhp_id')->unique()->all();
        $sessionIds = $sessionRows->pluck('id')->all();

        $studentCount = 0;
        $studentParticipatedCount = 0;

        $teacherCount = 0;
        $teacherParticipatedCount = 0;

        $includeStudent = null === $participantType
            || '' === $participantType
            || 'all' === $participantType
            || BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT === $participantType;

        $includeTeacher = null === $participantType
            || '' === $participantType
            || 'all' === $participantType
            || BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER === $participantType;

        if ($includeStudent) {
            $studentCount = empty($classIds) ? 0 : DB::table('table_center_sv_lophocphan')
                ->whereIn('center_lhp_id', $classIds)
                ->distinct('masv')
                ->count('masv');

            if ($attendanceLogExists && !empty($sessionIds)) {
                $studentParticipatedQuery = DB::table('table_center_online_attendance_log')
                    ->whereIn('online_session_id', $sessionIds)
                    ->whereNotNull('masv')
                    ->where('masv', '!=', '');

                if ($attendanceLogHasDeletedAt) {
                    $studentParticipatedQuery->where(function ($builder) use ($retentionDate): void {
                        $builder->whereNull('deleted_at')
                            ->orWhere('deleted_at', '>=', $retentionDate);
                    });
                }

                $studentParticipatedCount = $studentParticipatedQuery->distinct('masv')->count('masv');
            }
        }

        if ($includeTeacher) {
            $teacherCount = $sessionRows->pluck('gv_id')->filter()->unique()->count();
            $startedTeacherIds = $sessionRows->filter(fn ($s) => !empty($s->actual_start_at) && !empty($s->gv_id))->pluck('gv_id')->unique();
            $loggedTeacherIds = collect();

            if ($attendanceLogExists && !empty($sessionIds)) {
                $teacherEmails = $sessionRows->pluck('gv_email')->filter()->unique()->all();
                $teacherCodes = $sessionRows->pluck('gv_code')->filter()->unique()->all();

                if (!empty($teacherEmails) || !empty($teacherCodes)) {
                    $teacherLogsQuery = DB::table('table_center_online_attendance_log')
                        ->whereIn('online_session_id', $sessionIds)
                        ->where(function ($q) use ($teacherEmails, $teacherCodes): void {
                            if (!empty($teacherEmails)) {
                                $q->whereIn('participant_email', $teacherEmails);
                            }

                            if (!empty($teacherCodes)) {
                                $method = !empty($teacherEmails) ? 'orWhereIn' : 'whereIn';
                                $q->{$method}('participant_id', $teacherCodes);
                            }
                        });

                    if ($attendanceLogHasDeletedAt) {
                        $teacherLogsQuery->where(function ($builder) use ($retentionDate): void {
                            $builder->whereNull('deleted_at')
                                ->orWhere('deleted_at', '>=', $retentionDate);
                        });
                    }

                    $logs = $teacherLogsQuery->get(['participant_email', 'participant_id']);
                    $emailToGvId = $sessionRows->whereNotNull('gv_email')->pluck('gv_id', 'gv_email');
                    $codeToGvId = $sessionRows->whereNotNull('gv_code')->pluck('gv_id', 'gv_code');

                    foreach ($logs as $log) {
                        if (!empty($log->participant_email) && isset($emailToGvId[$log->participant_email])) {
                            $loggedTeacherIds->push($emailToGvId[$log->participant_email]);
                        }

                        if (!empty($log->participant_id) && isset($codeToGvId[$log->participant_id])) {
                            $loggedTeacherIds->push($codeToGvId[$log->participant_id]);
                        }
                    }
                }
            }

            $teacherParticipatedCount = $startedTeacherIds->merge($loggedTeacherIds)->unique()->count();
        }

        return [
            'total' => $totalSessions,
            'students' => $studentCount,
            'teachers' => $teacherCount,
            'participated' => $studentParticipatedCount + $teacherParticipatedCount,
        ];
    }

    /**
     * Build student totals for each class independently from report filters.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildStudentHistoryClassStudentCounts(array $filters): Builder
    {
        $mentorEmail = $filters['mentor_email'] ?? null;
        $query = DB::table('table_center_sv_lophocphan AS student_count_enrollment')
            ->where(
                'student_count_enrollment.trang_thai',
                CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
            )
            ->selectRaw('student_count_enrollment.center_lhp_id AS class_id')
            ->selectRaw('COUNT(DISTINCT student_count_enrollment.masv) AS student_count')
            ->groupBy('student_count_enrollment.center_lhp_id');

        if ($mentorEmail) {
            $query->whereExists(function (Builder $assignment) use ($mentorEmail): void {
                $assignment->selectRaw('1')
                    ->from('table_center_mentor_assignment AS student_count_mentor')
                    ->whereColumn('student_count_mentor.masv', 'student_count_enrollment.masv')
                    ->where('student_count_mentor.mentor_email', $mentorEmail)
                    ->where('student_count_mentor.trang_thai', 'active');
            });
        }

        return $query;
    }

    /**
     * Build the shared unified learning-history query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildStudentHistoryRowsQuery(array $filters): Builder
    {
        $classId = isset($filters['lhp_id']) ? (int)$filters['lhp_id'] : null;
        $teacherId = isset($filters['gv_id']) ? (int)$filters['gv_id'] : null;
        $classIds = array_values(array_filter(array_map(
            static fn ($filteredClassId): int => (int)$filteredClassId,
            $filters['class_ids'] ?? []
        )));
        $studentCode = trim((string)($filters['masv'] ?? ''));
        $mentorEmail = $filters['mentor_email'] ?? null;
        $enrollments = DB::table('table_center_sv_lophocphan AS enrollment')
            ->join(
                'table_sinhvien AS student',
                DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('student.masv COLLATE utf8mb4_unicode_ci')
            )
            ->join('table_center_lophocphan AS class', 'enrollment.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('class.deleted_at')
            ->selectRaw("enrollment.masv AS student_code, TRIM(CONCAT(COALESCE(student.hodem, ''), ' ', COALESCE(student.ten, ''))) AS student_name, class.id AS class_id, class.ma_lop AS class_code, class.ten_lop AS class_name, teacher.ma_gv AS teacher_code, TRIM(CONCAT(COALESCE(teacher.hodem, ''), ' ', COALESCE(teacher.ten, ''))) AS teacher_name");

        if ('' !== $studentCode) {
            $enrollments->where('enrollment.masv', $studentCode);
        }

        if ($classId) {
            $enrollments->where('class.id', $classId);
        }

        if ($teacherId) {
            $enrollments->where('class.id_gv', $teacherId);
        }

        if (!empty($classIds)) {
            $enrollments->whereIn('class.id', $classIds);
        }

        if ($mentorEmail) {
            $enrollments->whereExists(function (Builder $assignment) use ($mentorEmail): void {
                $assignment->selectRaw('1')
                    ->from('table_center_mentor_assignment AS history_mentor')
                    ->whereColumn('history_mentor.masv', 'enrollment.masv')
                    ->where('history_mentor.mentor_email', $mentorEmail)
                    ->where('history_mentor.trang_thai', 'active');
            });
        }

        $progressQuery = DB::table('table_center_progress AS pr')
            ->whereIn('pr.content_type', ['lesson', 'baigiang'])
            ->selectRaw('pr.masv, pr.content_type, pr.content_id, MAX(COALESCE(pr.progress_pct, 0)) AS progress_pct, MAX(COALESCE(pr.completed, 0)) AS completed, MIN(pr.created_at) AS started_at, MAX(pr.updated_at) AS finished_at')
            ->groupBy('pr.masv', 'pr.content_type', 'pr.content_id');

        if (!empty($filters['from'])) {
            $progressQuery->whereRaw(
                'COALESCE(pr.updated_at, pr.created_at) >= ?',
                [$filters['from'] . ' 00:00:00']
            );
        }

        if (!empty($filters['to'])) {
            $progressQuery->whereRaw(
                'COALESCE(pr.updated_at, pr.created_at) <= ?',
                [$filters['to'] . ' 23:59:59']
            );
        }

        if (Schema::hasColumn('table_center_progress', 'center_lhp_id')) {
            $progressQuery->addSelect('pr.center_lhp_id')
                ->groupBy('pr.center_lhp_id');
        }

        $lessonQuery = DB::table('table_center_lesson_contents AS lc')
            ->joinSub($enrollments, 'enrollment_scope', 'enrollment_scope.class_id', '=', 'lc.center_lhp_id')
            ->leftJoinSub($progressQuery, 'pr', function (JoinClause $join): void {
                $join->on(
                    DB::raw('pr.masv COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('enrollment_scope.student_code COLLATE utf8mb4_unicode_ci')
                )
                    ->where(function (Builder $condition): void {
                        $condition->where(function (Builder $lesson): void {
                            $lesson->where('pr.content_type', 'lesson')
                            ->whereColumn('pr.content_id', 'lc.id');
                        })->orWhere(function (Builder $lecture): void {
                            $lecture->where('pr.content_type', 'baigiang')
                            ->whereColumn('pr.content_id', 'lc.baigiang_id');
                        });
                    });

                if (Schema::hasColumn('table_center_progress', 'center_lhp_id')) {
                    $join->on('pr.center_lhp_id', '=', 'enrollment_scope.class_id');
                }
            })
            ->where('lc.is_active', 1)
            ->selectRaw("CONCAT('lesson-', enrollment_scope.student_code, '-', lc.id) AS row_id")
            ->selectRaw('enrollment_scope.student_code, enrollment_scope.student_name, enrollment_scope.class_id, enrollment_scope.class_code, enrollment_scope.class_name, enrollment_scope.teacher_code, enrollment_scope.teacher_name')
            ->selectRaw('pr.started_at AS start_at')
            ->selectRaw('CASE WHEN COALESCE(pr.completed, 0) = 1 THEN pr.finished_at ELSE NULL END AS end_at')
            ->selectRaw("COALESCE(NULLIF(lc.title, ''), 'Bài học') AS lesson_name")
            ->selectRaw("COALESCE(NULLIF(lc.content_type, ''), 'lesson') AS lesson_type")
            ->selectRaw("'Theo lịch lớp' AS schedule")
            ->selectRaw("'Giờ' AS unit")
            ->selectRaw('LEAST(100, GREATEST(0, COALESCE(pr.progress_pct, CASE WHEN COALESCE(pr.completed, 0) = 1 THEN 100 ELSE 0 END))) AS progress_pct')
            ->selectRaw('ROUND((COALESCE(lc.duration_seconds, 0) / 3600) * LEAST(100, GREATEST(0, COALESCE(pr.progress_pct, CASE WHEN COALESCE(pr.completed, 0) = 1 THEN 100 ELSE 0 END))) / 100, 2) AS participation_value')
            ->selectRaw('ROUND((COALESCE(lc.duration_seconds, 0) / 3600) * LEAST(100, GREATEST(0, COALESCE(pr.progress_pct, CASE WHEN COALESCE(pr.completed, 0) = 1 THEN 100 ELSE 0 END))) / 100, 2) AS participation_hours')
            ->selectRaw('COALESCE(pr.finished_at, pr.started_at, lc.created_at) AS sort_at');

        if (!empty($filters['from'])) {
            $lessonQuery->whereRaw(
                'COALESCE(pr.finished_at, pr.started_at, lc.created_at) >= ?',
                [$filters['from'] . ' 00:00:00']
            );
        }

        if (!empty($filters['to'])) {
            $lessonQuery->whereRaw(
                'COALESCE(pr.finished_at, pr.started_at, lc.created_at) <= ?',
                [$filters['to'] . ' 23:59:59']
            );
        }

        $sessionQuery = $this->buildStudentHistorySessionQuery(clone $enrollments, $filters);
        $query = DB::query()->fromSub($lessonQuery->unionAll($sessionQuery), 'student_history');

        if (!empty($filters['from'])) {
            $query->where('sort_at', '>=', $filters['from'] . ' 00:00:00');
        }

        if (!empty($filters['to'])) {
            $query->where('sort_at', '<=', $filters['to'] . ' 23:59:59');
        }

        if (!empty($filters['lesson_type'])) {
            $query->whereRaw('LOWER(lesson_type) = ?', [mb_strtolower((string)$filters['lesson_type'])]);
        }

        return $query->select('student_history.*');
    }

    /**
     * Build online-session rows using actual attendance logs when available.
     *
     * @param Builder $enrollments
     * @param array $filters
     *
     * @return Builder
     */
    private function buildStudentHistorySessionQuery(Builder $enrollments, array $filters): Builder
    {
        $query = DB::table('table_center_online_session AS s')
            ->joinSub($enrollments, 'enrollment_scope', 'enrollment_scope.class_id', '=', 's.center_lhp_id');

        if (!empty($filters['from'])) {
            $query->where('s.ngay_hoc', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->where('s.ngay_hoc', '<=', $filters['to']);
        }

        if (Schema::hasTable('table_center_online_attendance_log')) {
            $sessionEndExpression = Schema::hasColumn('table_center_online_session', 'actual_end_at')
                ? "COALESCE(attendance_session.actual_end_at, CONCAT(attendance_session.ngay_hoc, ' ', attendance_session.gio_ket_thuc))"
                : "CONCAT(attendance_session.ngay_hoc, ' ', attendance_session.gio_ket_thuc)";
            $deletedLogCondition = Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')
                ? ' AND previous_log.deleted_at IS NULL'
                : '';
            $durationExpression = "SUM(CASE
                WHEN log.joined_at IS NOT NULL AND {$sessionEndExpression} IS NOT NULL THEN
                    GREATEST(0, TIMESTAMPDIFF(SECOND,
                        GREATEST(log.joined_at, COALESCE((
                            SELECT MAX(previous_log.left_at)
                            FROM table_center_online_attendance_log AS previous_log
                            WHERE previous_log.online_session_id = log.online_session_id
                                AND previous_log.masv = log.masv
                                AND previous_log.left_at IS NOT NULL{$deletedLogCondition}
                                AND (
                                    previous_log.joined_at < log.joined_at
                                    OR (previous_log.joined_at = log.joined_at AND previous_log.id < log.id)
                                )
                        ), log.joined_at)),
                        LEAST(COALESCE(log.left_at, {$sessionEndExpression}), {$sessionEndExpression})
                    ))
                ELSE 0
            END)";
            $attendanceQuery = DB::table('table_center_online_attendance_log AS log')
                ->join('table_center_online_session AS attendance_session', 'attendance_session.id', '=', 'log.online_session_id')
                ->selectRaw("log.online_session_id, log.masv, COUNT(log.id) AS reconnect_count, COALESCE({$durationExpression}, 0) AS duration_seconds, MIN(log.joined_at) AS joined_at, LEAST(MAX(log.left_at), MAX({$sessionEndExpression})) AS left_at")
                ->groupBy('log.online_session_id', 'log.masv');

            if (!empty($filters['from'])) {
                $attendanceQuery->where('attendance_session.ngay_hoc', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $attendanceQuery->where('attendance_session.ngay_hoc', '<=', $filters['to']);
            }

            if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
                $attendanceQuery->whereNull('log.deleted_at');
            }

            $query->leftJoinSub($attendanceQuery, 'attendance', function (JoinClause $join): void {
                $join->on('attendance.online_session_id', '=', 's.id')
                    ->on(
                        DB::raw('attendance.masv COLLATE utf8mb4_unicode_ci'),
                        '=',
                        DB::raw('enrollment_scope.student_code COLLATE utf8mb4_unicode_ci')
                    );
            });

            return $query->selectRaw("CONCAT('session-', enrollment_scope.student_code, '-', s.id) AS row_id")
                ->selectRaw('enrollment_scope.student_code, enrollment_scope.student_name, enrollment_scope.class_id, enrollment_scope.class_code, enrollment_scope.class_name, enrollment_scope.teacher_code, enrollment_scope.teacher_name')
                ->selectRaw('COALESCE(attendance.joined_at, CONCAT(s.ngay_hoc, \' \', s.gio_bat_dau)) AS start_at')
                ->selectRaw('attendance.left_at AS end_at')
                ->selectRaw("COALESCE(NULLIF(s.noi_dung_giang, ''), CONCAT('Buổi học #', s.id)) AS lesson_name")
                ->selectRaw("'Online' AS lesson_type")
                ->selectRaw("CONCAT(DATE_FORMAT(s.ngay_hoc, '%d/%m/%Y'), ' ', LEFT(COALESCE(s.gio_bat_dau, ''), 5), ' - ', LEFT(COALESCE(s.gio_ket_thuc, ''), 5)) AS schedule")
                ->selectRaw("'Buổi' AS unit")
                ->selectRaw('CASE WHEN COALESCE(attendance.reconnect_count, 0) > 0 THEN 100 ELSE 0 END AS progress_pct')
                ->selectRaw('CASE WHEN COALESCE(attendance.reconnect_count, 0) > 0 THEN 1 ELSE 0 END AS participation_value')
                ->selectRaw('ROUND(COALESCE(attendance.duration_seconds, 0) / 3600, 2) AS participation_hours')
                ->selectRaw("CONCAT(s.ngay_hoc, ' ', COALESCE(s.gio_bat_dau, '00:00:00')) AS sort_at");
        }

        return $query->selectRaw("CONCAT('session-', enrollment_scope.student_code, '-', s.id) AS row_id")
            ->selectRaw('enrollment_scope.student_code, enrollment_scope.student_name, enrollment_scope.class_id, enrollment_scope.class_code, enrollment_scope.class_name, enrollment_scope.teacher_code, enrollment_scope.teacher_name')
            ->selectRaw("CONCAT(s.ngay_hoc, ' ', s.gio_bat_dau) AS start_at")
            ->selectRaw('NULL AS end_at')
            ->selectRaw("COALESCE(NULLIF(s.noi_dung_giang, ''), CONCAT('Buổi học #', s.id)) AS lesson_name")
            ->selectRaw("'Online' AS lesson_type")
            ->selectRaw("CONCAT(DATE_FORMAT(s.ngay_hoc, '%d/%m/%Y'), ' ', LEFT(COALESCE(s.gio_bat_dau, ''), 5), ' - ', LEFT(COALESCE(s.gio_ket_thuc, ''), 5)) AS schedule")
            ->selectRaw("'Buổi' AS unit")
            ->selectRaw('0 AS progress_pct')
            ->selectRaw('0 AS participation_value')
            ->selectRaw('0 AS participation_hours')
            ->selectRaw("CONCAT(s.ngay_hoc, ' ', COALESCE(s.gio_bat_dau, '00:00:00')) AS sort_at");
    }

    /**
     * Paginate mixed student + teacher records using bounded top-K union queries.
     *
     * @param array $filters
     * @param int $perPage
     * @param int|null $totalOverride
     *
     * @return LengthAwarePaginator
     */
    private function paginateMixedClassHistory(array $filters, int $perPage, ?int $totalOverride = null): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        $offset = ($page - 1) * $perPage;
        $requiredRows = $offset + $perPage;

        $studentFilters = $filters;
        $studentFilters['participant_type'] = BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT;
        $studentQuery = $this->buildClassHistoryFlatQuery($studentFilters)->limit($requiredRows);

        $teacherFilters = $filters;
        $teacherFilters['participant_type'] = BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER;
        $teacherQuery = $this->buildClassHistoryFlatQuery($teacherFilters)->limit($requiredRows);

        $records = $studentQuery->get()
            ->merge($teacherQuery->get())
            ->sort(function ($a, $b) {
                $dateCompare = strcmp((string)$b->ngay_hoc, (string)$a->ngay_hoc);

                if (0 !== $dateCompare) {
                    return $dateCompare;
                }

                $timeCompare = strcmp((string)$b->gio_bat_dau, (string)$a->gio_bat_dau);

                if (0 !== $timeCompare) {
                    return $timeCompare;
                }

                $sessionCompare = (int)$b->session_id <=> (int)$a->session_id;

                if (0 !== $sessionCompare) {
                    return $sessionCompare;
                }

                return strcmp((string)$a->participant_id, (string)$b->participant_id);
            })
            ->slice($offset, $perPage)
            ->values();

        $total = $totalOverride;

        if (null === $total) {
            $studentFiltersCount = $filters;
            $studentFiltersCount['participant_type'] = BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT;
            $studentCount = $this->buildClassHistoryBaseQuery($studentFiltersCount)->count();

            $teacherFiltersCount = $filters;
            $teacherFiltersCount['participant_type'] = BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER;
            $teacherCount = $this->buildClassHistoryBaseQuery($teacherFiltersCount)->count();

            $total = $studentCount + $teacherCount;
        }

        return new LengthAwarePaginator(
            $records,
            $total,
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => request()->query(),
            ]
        );
    }

    /**
     * Build the base flat query builder for Class History report without sorting.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildClassHistoryBaseQuery(array $filters): Builder
    {
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $search = $filters['search'] ?? null;
        $lhpId = isset($filters['lhp_id']) ? (int)$filters['lhp_id'] : null;
        $status = $filters['trang_thai'] ?? null;
        $participantType = $filters['participant_type'] ?? BaoCaoConstants::CLASS_HISTORY_DEFAULT_PARTICIPANT_TYPE;

        $retentionDate = Carbon::now()
            ->subDays(BaoCaoConstants::CLASS_HISTORY_RETENTION_DAYS)
            ->toDateString();

        $studentQuery = null;
        $teacherQuery = null;

        if (
            null === $participantType
            || '' === $participantType
            || 'all' === $participantType
            || BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT === $participantType
        ) {
            $studentEnrollments = DB::table('table_center_sv_lophocphan')
                ->select('center_lhp_id', 'masv')
                ->distinct();

            $studentQuery = DB::table('table_center_online_session AS s')
                ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
                ->joinSub($studentEnrollments, 'sl', 's.center_lhp_id', '=', 'sl.center_lhp_id')
                ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
                ->select([
                    's.id AS session_id',
                    's.ngay_hoc',
                    's.gio_bat_dau',
                    's.gio_ket_thuc',
                    's.trang_thai',
                    's.center_lhp_id',
                    'l.ma_lop',
                    'l.ten_lop',
                    'sv.masv AS participant_id',
                    'sv.email AS participant_email',
                    'sv.hodem AS participant_hodem',
                    'sv.ten AS participant_ten',
                    DB::raw("'" . BaoCaoConstants::CLASS_HISTORY_ROLE_STUDENT . "' AS role"),
                    DB::raw('NULL AS joined_at'),
                    DB::raw('NULL AS left_at'),
                    DB::raw('NULL AS duration_seconds'),
                ]);

            if (Schema::hasColumn('table_center_online_session', 'deleted_at')) {
                $studentQuery->where(function (Builder $builder) use ($retentionDate) {
                    $builder->whereNull('s.deleted_at')
                        ->orWhere('s.deleted_at', '>=', $retentionDate);
                });
            }

            if ($from) {
                $studentQuery->where('s.ngay_hoc', '>=', $from);
            }

            if ($to) {
                $studentQuery->where('s.ngay_hoc', '<=', $to);
            }

            if ($lhpId) {
                $studentQuery->where('s.center_lhp_id', $lhpId);
            }

            if ($status) {
                $studentQuery->where('s.trang_thai', $status);
            }

            if ($search) {
                $studentQuery->where(function (Builder $builder) use ($search) {
                    $builder->where('l.ten_lop', 'LIKE', "%{$search}%")
                        ->orWhere('l.ma_lop', 'LIKE', "%{$search}%")
                        ->orWhere('sv.masv', 'LIKE', "%{$search}%")
                        ->orWhere('sv.email', 'LIKE', "%{$search}%")
                        ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))"), 'LIKE', "%{$search}%");
                });
            }
        }

        if (
            null === $participantType
            || '' === $participantType
            || 'all' === $participantType
            || BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER === $participantType
        ) {
            $teacherQuery = DB::table('table_center_online_session AS s')
                ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
                ->join('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
                ->select([
                    's.id AS session_id',
                    's.ngay_hoc',
                    's.gio_bat_dau',
                    's.gio_ket_thuc',
                    's.trang_thai',
                    's.center_lhp_id',
                    'l.ma_lop',
                    'l.ten_lop',
                    'gv.id AS participant_id',
                    'gv.email AS participant_email',
                    'gv.hodem AS participant_hodem',
                    'gv.ten AS participant_ten',
                    DB::raw("'" . BaoCaoConstants::CLASS_HISTORY_ROLE_TEACHER . "' AS role"),
                    's.actual_start_at AS joined_at',
                    's.actual_end_at AS left_at',
                    DB::raw('NULL AS duration_seconds'),
                ]);

            if (Schema::hasColumn('table_center_online_session', 'deleted_at')) {
                $teacherQuery->where(function (Builder $builder) use ($retentionDate) {
                    $builder->whereNull('s.deleted_at')
                        ->orWhere('s.deleted_at', '>=', $retentionDate);
                });
            }

            if ($from) {
                $teacherQuery->where('s.ngay_hoc', '>=', $from);
            }

            if ($to) {
                $teacherQuery->where('s.ngay_hoc', '<=', $to);
            }

            if ($lhpId) {
                $teacherQuery->where('s.center_lhp_id', $lhpId);
            }

            if ($status) {
                $teacherQuery->where('s.trang_thai', $status);
            }

            if ($search) {
                $teacherQuery->where(function (Builder $builder) use ($search) {
                    $builder->where('l.ten_lop', 'LIKE', "%{$search}%")
                        ->orWhere('l.ma_lop', 'LIKE', "%{$search}%")
                        ->orWhere('gv.ma_gv', 'LIKE', "%{$search}%")
                        ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,''))"), 'LIKE', "%{$search}%")
                        ->orWhere('gv.email', 'LIKE', "%{$search}%");
                });
            }
        }

        if (BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT === $participantType) {
            $baseQuery = $studentQuery;
        } elseif (BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER === $participantType) {
            $baseQuery = $teacherQuery;
        } else {
            $unionQuery = $studentQuery->unionAll($teacherQuery);
            $baseQuery = DB::table(DB::raw("({$unionQuery->toSql()}) AS u"))
                ->mergeBindings($unionQuery);
        }

        return $baseQuery;
    }

    /**
     * Build the shared flat query builder for Class History report with sorting.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildClassHistoryFlatQuery(array $filters): Builder
    {
        return $this->buildClassHistoryBaseQuery($filters)
            ->orderByDesc('ngay_hoc')
            ->orderByDesc('gio_bat_dau')
            ->orderByDesc('session_id')
            ->orderBy('participant_id');
    }

    /**
     * Check if a database table exists (cached).
     *
     * @param string $table
     *
     * @return bool
     */
    private function hasTable(string $table): bool
    {
        return self::$schemaTableCache[$table] ??= Schema::hasTable($table);
    }

    /**
     * Check if a database column exists (cached).
     *
     * @param string $table
     * @param string $column
     *
     * @return bool
     */
    private function hasColumn(string $table, string $column): bool
    {
        $key = "{$table}.{$column}";

        return self::$schemaColumnCache[$key] ??= Schema::hasColumn($table, $column);
    }
}

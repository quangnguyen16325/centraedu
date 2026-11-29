<?php

namespace App\Repository\Center;

use App\Constants\CenterAttendanceConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\CenterVaoMuonConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BaoCaoTeacherAttendanceRepository
{
    private static array $schemaTableCache = [];
    private static array $schemaColumnCache = [];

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
        return $this->applyTeacherAttendanceOrder($this->buildTeacherAttendanceQuery($filters))
            ->paginate($perPage)
            ->withQueryString();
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
        $row = DB::query()
            ->fromSub($this->buildTeacherAttendanceQuery($filters), 'teacher_attendance_rows')
            ->selectRaw('COUNT(*) AS total_classes')
            ->selectRaw('COALESCE(SUM(so_buoi_hoan_thanh), 0) AS total_completed')
            ->selectRaw('COALESCE(SUM(so_buoi_that_bai), 0) AS total_failed')
            ->selectRaw('COALESCE(SUM(scheduled_seconds), 0) AS scheduled_seconds')
            ->selectRaw('COALESCE(SUM(actual_seconds), 0) AS actual_seconds')
            ->first();

        return [
            'total_classes' => (int)($row->total_classes ?? 0),
            'total_completed' => round((float)($row->total_completed ?? 0), 2),
            'total_failed' => (int)($row->total_failed ?? 0),
            'scheduled_seconds' => (int)($row->scheduled_seconds ?? 0),
            'actual_seconds' => (int)($row->actual_seconds ?? 0),
        ];
    }

    /**
     * Chunk filtered teacher-attendance rows for export.
     *
     * @param array $filters
     * @param int $batchSize
     * @param callable $callback
     *
     * @return void
     */
    public function chunkTeacherAttendanceForExport(array $filters, int $batchSize, callable $callback): void
    {
        $this->applyTeacherAttendanceOrder($this->buildTeacherAttendanceQuery($filters))
            ->chunk($batchSize, $callback);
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
        $hasSoBuoi = Schema::hasColumn('table_center_online_session', 'so_buoi_tinh_cong');
        $hasGhiChu = Schema::hasColumn('table_center_online_session', 'ghi_chu_cham_cong');
        $hasDieuChinhBoi = Schema::hasColumn('table_center_online_session', 'dieu_chinh_boi');
        $hasDieuChinhAt = Schema::hasColumn('table_center_online_session', 'dieu_chinh_at');

        $query = DB::table('table_center_online_session AS s')
            ->where('s.center_lhp_id', $classId);

        if (Schema::hasColumn('table_center_online_session', 'deleted_at')) {
            $query->whereNull('s.deleted_at');
        }

        if (!empty($from)) {
            $query->where('s.ngay_hoc', '>=', $from);
        }

        if (!empty($to)) {
            $query->where('s.ngay_hoc', '<=', $to);
        }

        $selects = [
            's.id',
            's.center_lhp_id',
            's.ngay_hoc',
            's.gio_bat_dau',
            's.gio_ket_thuc',
            's.trang_thai',
            $hasSoBuoi ? DB::raw('COALESCE(s.so_buoi_tinh_cong, 1.00) AS so_buoi_tinh_cong') : DB::raw('1.00 AS so_buoi_tinh_cong'),
            $hasGhiChu ? 's.ghi_chu_cham_cong' : DB::raw('NULL AS ghi_chu_cham_cong'),
            $hasDieuChinhBoi ? 's.dieu_chinh_boi' : DB::raw('NULL AS dieu_chinh_boi'),
            $hasDieuChinhAt ? 's.dieu_chinh_at' : DB::raw('NULL AS dieu_chinh_at'),
        ];

        return $query->select($selects)
            ->orderBy('s.ngay_hoc', 'asc')
            ->orderBy('s.gio_bat_dau', 'asc')
            ->get();
    }

    /**
     * Update attendance adjustment for a session.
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
        $session = DB::table('table_center_online_session')->where('id', $sessionId)->first();

        if (!$session) {
            return false;
        }

        $soBuoiGoc = 1.00;

        if (Schema::hasColumn('table_center_online_session', 'so_buoi_tinh_cong') && isset($session->so_buoi_tinh_cong)) {
            $soBuoiGoc = (float)$session->so_buoi_tinh_cong;
        }

        $updates = [];

        if (Schema::hasColumn('table_center_online_session', 'so_buoi_tinh_cong')) {
            $updates['so_buoi_tinh_cong'] = $soBuoiDieuChinh;
        }

        if (Schema::hasColumn('table_center_online_session', 'ghi_chu_cham_cong')) {
            $updates['ghi_chu_cham_cong'] = $lyDo;
        }

        if (Schema::hasColumn('table_center_online_session', 'dieu_chinh_boi')) {
            $updates['dieu_chinh_boi'] = $userId;
        }

        if (Schema::hasColumn('table_center_online_session', 'dieu_chinh_at')) {
            $updates['dieu_chinh_at'] = now();
        }

        if (!empty($updates)) {
            DB::table('table_center_online_session')->where('id', $sessionId)->update($updates);
        }

        if (Schema::hasTable('table_center_teacher_attendance_adjustment')) {
            DB::table('table_center_teacher_attendance_adjustment')->insert([
                'gv_id' => $teacherId,
                'center_lhp_id' => $classId,
                'session_id' => $sessionId,
                'ngay_hoc' => $session->ngay_hoc ?? null,
                'so_buoi_goc' => $soBuoiGoc,
                'so_buoi_dieu_chinh' => $soBuoiDieuChinh,
                'ly_do' => $lyDo,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return true;
    }

    /**
     * Get global salary rates for JLPT and Kaiwa.
     *
     * @return array
     */
    public function getGlobalSalaryRates(): array
    {
        $jlptRate = 150000.0;
        $kaiwaRate = 180000.0;

        if (Schema::hasTable('table_settings')) {
            $jlptRow = DB::table('table_settings')->where('key', 'center.salary_rate_jlpt')->value('value');

            if (null !== $jlptRow && is_numeric($jlptRow)) {
                $jlptRate = (float)$jlptRow;
            }
            $kaiwaRow = DB::table('table_settings')->where('key', 'center.salary_rate_kaiwa')->value('value');

            if (null !== $kaiwaRow && is_numeric($kaiwaRow)) {
                $kaiwaRate = (float)$kaiwaRow;
            }
        }

        return [
            'salary_rate_jlpt' => $jlptRate,
            'salary_rate_kaiwa' => $kaiwaRate,
        ];
    }

    /**
     * Update global salary rates and optionally sync all teachers.
     *
     * @param float $jlptRate
     * @param float $kaiwaRate
     * @param bool $syncAllTeachers
     *
     * @return void
     */
    public function updateGlobalSalaryRates(float $jlptRate, float $kaiwaRate, bool $syncAllTeachers = false): void
    {
        if (Schema::hasTable('table_settings')) {
            DB::table('table_settings')->updateOrInsert(
                ['key' => 'center.salary_rate_jlpt'],
                [
                    'value' => (string)$jlptRate,
                    'label' => 'Đơn giá dạy lớp JLPT (VNĐ/giờ)',
                    'group' => 'center_salary',
                    'updated_at' => now(),
                ]
            );
            DB::table('table_settings')->updateOrInsert(
                ['key' => 'center.salary_rate_kaiwa'],
                [
                    'value' => (string)$kaiwaRate,
                    'label' => 'Đơn giá dạy lớp Kaiwa (VNĐ/giờ)',
                    'group' => 'center_salary',
                    'updated_at' => now(),
                ]
            );
        }

        if ($syncAllTeachers && Schema::hasTable('table_giangvien')) {
            $updateData = [];

            if (Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
                $updateData['don_gia_jlpt'] = $jlptRate;
            }

            if (Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
                $updateData['don_gia_kaiwa'] = $kaiwaRate;
            }

            if (!empty($updateData)) {
                DB::table('table_giangvien')->update($updateData);
            }
        }
    }

    /**
     * Build grouped teacher-attendance report query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildTeacherAttendanceQuery(array $filters): Builder
    {
        $assignments = $this->buildTeacherAttendanceAssignmentsQuery();
        $attendanceLogs = $this->buildTeacherAttendanceLogsQuery();
        $attendanceCoverage = $this->buildTeacherAttendanceCoverageQuery();
        $manualEntries = $this->buildTeacherAttendanceManualEntriesQuery();
        $studentPresence = $this->buildTeacherAttendanceStudentPresenceQuery();
        $studentLeave = $this->buildTeacherAttendanceStudentLeaveQuery($filters);
        $teacherLeave = $this->buildTeacherAttendanceTeacherLeaveQuery($filters);
        $completedStatuses = $this->quoteSqlValues(CenterClassSessionConstants::COMPLETED_SESSION_STATUSES);
        $closedStatuses = $this->quoteSqlValues(CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
        $completedMultiplier = Schema::hasColumn('table_center_online_session', 'so_buoi_tinh_cong')
            ? 'COALESCE(s.so_buoi_tinh_cong, 1.00)'
            : '1';
        $scheduledSeconds = $this->teacherAttendanceScheduledSecondsExpression();
        $legacyAttendance = '(attendance_coverage.session_id IS NULL AND s.actual_start_at IS NOT NULL)';
        $teacherJoined = "(teacher_attendance.first_joined_at IS NOT NULL OR manual_entry.record_id IS NOT NULL OR {$legacyAttendance})";
        $actualSeconds = "CASE
            WHEN teacher_attendance.first_joined_at IS NOT NULL THEN COALESCE(teacher_attendance.actual_seconds, 0)
            WHEN {$legacyAttendance} AND s.actual_end_at IS NOT NULL
                THEN GREATEST(TIMESTAMPDIFF(SECOND, s.actual_start_at, s.actual_end_at), 0)
            ELSE 0
        END";
        $teacherQualified = "(manual_entry.record_id IS NOT NULL OR s.dieu_chinh_boi IS NOT NULL OR ({$teacherJoined} AND ({$actualSeconds} = 0 OR (LOWER(l.ten_lop) LIKE '%kaiwa%' AND {$actualSeconds} >= 1680) OR ((l.so_luong_toi_da = 1 OR l.ten_lop LIKE '%1:1%' OR l.ten_lop LIKE '%1-1%') AND (({$scheduledSeconds} <= 3600 AND {$actualSeconds} >= 3360) OR ({$scheduledSeconds} > 3600 AND {$scheduledSeconds} <= 5400 AND {$actualSeconds} >= 5280) OR ({$actualSeconds} >= GREATEST({$scheduledSeconds} - 240, 0)))) OR (({$scheduledSeconds} >= 7200 AND {$actualSeconds} >= 7080) OR ({$actualSeconds} >= GREATEST({$scheduledSeconds} - 120, 0))))))";
        $teacherOnly = "CASE
            WHEN s.trang_thai IN ({$completedStatuses})
                AND {$teacherJoined}
                AND COALESCE(student_presence.has_present_student, 0) = 0
            THEN 1 ELSE 0
        END";
        $teacherAbsent = "CASE
            WHEN s.trang_thai IN ({$closedStatuses}) AND NOT {$teacherJoined}
            THEN 1 ELSE 0
        END";

        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->joinSub($assignments, 'assignment', 'assignment.class_id', '=', 'l.id')
            ->join('table_giangvien AS gv', 'gv.id', '=', 'assignment.teacher_id')
            ->leftJoinSub($attendanceLogs, 'teacher_attendance', function (JoinClause $join): void {
                $join->on('teacher_attendance.session_id', '=', 's.id')
                    ->whereColumn('teacher_attendance.participant_email', 'gv.email');
            })
            ->leftJoinSub($attendanceCoverage, 'attendance_coverage', 'attendance_coverage.session_id', '=', 's.id')
            ->leftJoinSub($manualEntries, 'manual_entry', function (JoinClause $join): void {
                $join->on('manual_entry.session_id', '=', 's.id')
                    ->where(function (JoinClause $identity): void {
                        $identity->whereColumn('manual_entry.identifier', 'gv.email')
                            ->orWhereColumn('manual_entry.identifier', 'gv.ma_gv')
                            ->orWhereColumn('manual_entry.identifier', 'gv.username');
                    });
            })
            ->leftJoinSub($studentPresence, 'student_presence', function (JoinClause $join): void {
                $join->on('student_presence.class_id', '=', 's.center_lhp_id')
                    ->on('student_presence.attendance_date', '=', 's.ngay_hoc');
            })
            ->leftJoinSub($studentLeave, 'student_leave', 'student_leave.class_id', '=', 'l.id')
            ->leftJoinSub($teacherLeave, 'teacher_leave', function (JoinClause $join): void {
                $join->on('teacher_leave.class_id', '=', 'l.id')
                    ->on('teacher_leave.teacher_id', '=', 'gv.id');
            })
            ->whereNull('l.deleted_at')
            ->select(
                'gv.id AS gv_id',
                'gv.ma_gv',
                'gv.username',
                'gv.email AS email_gv',
                'l.id AS center_lhp_id',
                'l.ma_lop',
                'l.ten_lop',
                DB::raw("TRIM(CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))) AS ho_ten_gv"),
                DB::raw('COUNT(DISTINCT s.id) AS tong_buoi'),
                DB::raw("COALESCE(SUM({$scheduledSeconds}), 0) AS scheduled_seconds"),
                DB::raw("COALESCE(SUM({$actualSeconds}), 0) AS actual_seconds"),
                DB::raw("SUM(CASE WHEN s.trang_thai IN ({$completedStatuses}) AND {$teacherQualified} THEN {$completedMultiplier} ELSE 0 END) AS so_buoi_hoan_thanh"),
                DB::raw("SUM({$teacherOnly}) AS gv_vao_hv_khong_vao"),
                DB::raw("SUM({$teacherAbsent}) AS gv_khong_vao"),
                DB::raw("SUM({$teacherOnly}) + SUM({$teacherAbsent}) AS so_buoi_that_bai"),
                DB::raw('MAX(COALESCE(student_leave.valid_leave_count, 0)) AS hv_nghi_dung'),
                DB::raw('MAX(COALESCE(student_leave.invalid_leave_count, 0)) AS hv_nghi_sai'),
                DB::raw('MAX(COALESCE(teacher_leave.valid_leave_count, 0)) AS gv_nghi_dung'),
                DB::raw('MAX(COALESCE(teacher_leave.invalid_leave_count, 0)) AS gv_nghi_sai'),
                DB::raw('SUM(CASE WHEN teacher_attendance.first_joined_at IS NOT NULL THEN 1 ELSE 0 END) AS log_duration_sessions'),
                DB::raw("SUM(CASE WHEN {$legacyAttendance} AND s.actual_end_at IS NOT NULL THEN 1 ELSE 0 END) AS legacy_duration_sessions")
            )
            ->groupBy(
                'gv.id',
                'gv.ma_gv',
                'gv.username',
                'gv.email',
                'gv.hodem',
                'gv.ten',
                'l.id',
                'l.ma_lop',
                'l.ten_lop'
            );

        if (Schema::hasColumn('table_center_online_session', 'deleted_at')) {
            $query->whereNull('s.deleted_at');
        }

        $this->applyTeacherAttendanceFilters($query, $filters);

        return $query;
    }

    /**
     * Build valid teacher-to-class assignments.
     *
     * @return Builder
     */
    private function buildTeacherAttendanceAssignmentsQuery(): Builder
    {
        return DB::table('table_center_lophocphan AS assigned_class')
            ->join('table_giangvien AS assigned_teacher', function (JoinClause $join): void {
                $join->on('assigned_class.id_gv', '=', 'assigned_teacher.id')
                    ->orOn('assigned_class.id_gv2', '=', 'assigned_teacher.id')
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(assigned_class.gv_chinh_json), assigned_class.gv_chinh_json, '[]'), JSON_ARRAY(assigned_teacher.id))")
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(assigned_class.gv_chinh_json), assigned_class.gv_chinh_json, '[]'), JSON_ARRAY(CAST(assigned_teacher.id AS CHAR)))")
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(assigned_class.gv_phu_json), assigned_class.gv_phu_json, '[]'), JSON_ARRAY(assigned_teacher.id))")
                    ->orWhereRaw("JSON_CONTAINS(IF(JSON_VALID(assigned_class.gv_phu_json), assigned_class.gv_phu_json, '[]'), JSON_ARRAY(CAST(assigned_teacher.id AS CHAR)))");
            })
            ->whereNull('assigned_class.deleted_at')
            ->select('assigned_class.id AS class_id', 'assigned_teacher.id AS teacher_id')
            ->distinct();
    }

    /**
     * Build aggregated teacher attendance logs.
     *
     * @return Builder
     */
    private function buildTeacherAttendanceLogsQuery(): Builder
    {
        $query = DB::table('table_center_online_attendance_log AS attendance_log')
            ->whereNotNull('attendance_log.participant_email')
            ->where('attendance_log.participant_email', '<>', '')
            ->whereNotNull('attendance_log.joined_at')
            ->select(
                'attendance_log.online_session_id AS session_id',
                DB::raw('LOWER(attendance_log.participant_email) AS participant_email'),
                DB::raw('MIN(attendance_log.joined_at) AS first_joined_at'),
                DB::raw('MAX(attendance_log.left_at) AS last_left_at'),
                DB::raw('SUM(CASE
                    WHEN attendance_log.duration_seconds > 0 THEN attendance_log.duration_seconds
                    WHEN attendance_log.left_at IS NOT NULL
                        THEN GREATEST(TIMESTAMPDIFF(SECOND, attendance_log.joined_at, attendance_log.left_at), 0)
                    ELSE 0
                END) AS actual_seconds')
            )
            ->groupBy(
                'attendance_log.online_session_id',
                DB::raw('LOWER(attendance_log.participant_email)')
            );

        if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $query->whereNull('attendance_log.deleted_at');
        }

        return $query;
    }

    /**
     * Build attendance coverage by online session.
     *
     * @return Builder
     */
    private function buildTeacherAttendanceCoverageQuery(): Builder
    {
        $query = DB::table('table_center_online_attendance_log AS coverage_log')
            ->join('table_giangvien AS coverage_teacher', function (JoinClause $join): void {
                $join->whereRaw('LOWER(coverage_teacher.email) = LOWER(coverage_log.participant_email)');
            })
            ->whereNotNull('coverage_log.joined_at')
            ->select('coverage_log.online_session_id AS session_id')
            ->groupBy('coverage_log.online_session_id');

        if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $query->whereNull('coverage_log.deleted_at');
        }

        return $query;
    }

    /**
     * Build manually recorded teacher entries.
     *
     * @return Builder
     */
    private function buildTeacherAttendanceManualEntriesQuery(): Builder
    {
        return DB::table('table_center_vao_muon AS manual_entry_log')
            ->where('manual_entry_log.doi_tuong', CenterVaoMuonConstants::TARGET_TEACHER)
            ->whereNotNull('manual_entry_log.email_or_masv')
            ->whereRaw('COALESCE(manual_entry_log.online_session_id, manual_entry_log.lich_day_id) IS NOT NULL')
            ->select(
                DB::raw('COALESCE(manual_entry_log.online_session_id, manual_entry_log.lich_day_id) AS session_id'),
                DB::raw('LOWER(manual_entry_log.email_or_masv) AS identifier'),
                DB::raw('MAX(manual_entry_log.id) AS record_id')
            )
            ->groupBy(
                DB::raw('COALESCE(manual_entry_log.online_session_id, manual_entry_log.lich_day_id)'),
                DB::raw('LOWER(manual_entry_log.email_or_masv)')
            );
    }

    /**
     * Build student presence by class and date.
     *
     * @return Builder
     */
    private function buildTeacherAttendanceStudentPresenceQuery(): Builder
    {
        return DB::table('table_center_diemdanh AS student_attendance')
            ->select(
                'student_attendance.center_lhp_id AS class_id',
                'student_attendance.ngay AS attendance_date',
                DB::raw('MAX(CASE WHEN student_attendance.trang_thai IN (\''
                    . CenterAttendanceConstants::STATUS_PRESENT . "','"
                    . CenterAttendanceConstants::STATUS_LATE . "') THEN 1 ELSE 0 END) AS has_present_student")
            )
            ->groupBy('student_attendance.center_lhp_id', 'student_attendance.ngay');
    }

    /**
     * Build student leave totals by class.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildTeacherAttendanceStudentLeaveQuery(array $filters): Builder
    {
        $approvedStatuses = $this->quoteSqlValues([
            CenterDonNghiConstants::STATUS_APPROVED,
            CenterDonNghiConstants::STATUS_APPROVED_LEGACY,
        ]);
        $rejectedStatus = $this->quoteSqlValues([CenterDonNghiConstants::STATUS_REJECTED]);
        $query = DB::table('table_center_don_nghi AS student_leave')
            ->select(
                'student_leave.center_lhp_id AS class_id',
                DB::raw("SUM(CASE WHEN student_leave.trang_thai IN ({$approvedStatuses}) THEN 1 ELSE 0 END) AS valid_leave_count"),
                DB::raw("SUM(CASE WHEN student_leave.trang_thai IN ({$rejectedStatus}) THEN 1 ELSE 0 END) AS invalid_leave_count")
            )
            ->groupBy('student_leave.center_lhp_id');

        $this->applyTeacherAttendanceDateRange($query, $filters, 'student_leave.ngay_nghi');

        return $query;
    }

    /**
     * Build teacher leave totals by teacher and class.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildTeacherAttendanceTeacherLeaveQuery(array $filters): Builder
    {
        $approvedStatus = $this->quoteSqlValues([CenterTeacherLeaveConstants::STATUS_APPROVED]);
        $rejectedStatus = $this->quoteSqlValues([CenterTeacherLeaveConstants::STATUS_REJECTED]);
        $query = DB::table('table_center_gv_baonghi AS teacher_leave')
            ->where('teacher_leave.huy', false)
            ->select(
                'teacher_leave.gv_id AS teacher_id',
                'teacher_leave.center_lhp_id AS class_id',
                DB::raw("SUM(CASE WHEN teacher_leave.trang_thai IN ({$approvedStatus}) THEN 1 ELSE 0 END) AS valid_leave_count"),
                DB::raw("SUM(CASE WHEN teacher_leave.trang_thai IN ({$rejectedStatus}) THEN 1 ELSE 0 END) AS invalid_leave_count")
            )
            ->groupBy('teacher_leave.gv_id', 'teacher_leave.center_lhp_id');

        $this->applyTeacherAttendanceDateRange($query, $filters, 'teacher_leave.ngay_nghi');

        return $query;
    }

    /**
     * Apply teacher-attendance filters.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyTeacherAttendanceFilters(Builder $query, array $filters): void
    {
        $this->applyTeacherAttendanceDateRange($query, $filters, 's.ngay_hoc');

        if (!empty($filters['gv_id'])) {
            $query->where('gv.id', (int)$filters['gv_id']);
        }

        if (!empty($filters['lhp_id'])) {
            $query->where('l.id', (int)$filters['lhp_id']);
        }

        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $keyword = '%' . $search . '%';
            $query->where(function (Builder $where) use ($keyword): void {
                $where->where('gv.ma_gv', 'LIKE', $keyword)
                    ->orWhere('gv.username', 'LIKE', $keyword)
                    ->orWhere('gv.email', 'LIKE', $keyword)
                    ->orWhere('gv.hodem', 'LIKE', $keyword)
                    ->orWhere('gv.ten', 'LIKE', $keyword)
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))"), 'LIKE', $keyword)
                    ->orWhere('l.ma_lop', 'LIKE', $keyword)
                    ->orWhere('l.ten_lop', 'LIKE', $keyword);
            });
        }
    }

    /**
     * Apply the optional report date range.
     *
     * @param Builder $query
     * @param array $filters
     * @param string $column
     *
     * @return void
     */
    private function applyTeacherAttendanceDateRange(Builder $query, array $filters, string $column): void
    {
        if (!empty($filters['from'])) {
            $query->where($column, '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->where($column, '<=', $filters['to']);
        }
    }

    /**
     * Apply stable teacher-attendance ordering.
     *
     * @param Builder $query
     *
     * @return Builder
     */
    private function applyTeacherAttendanceOrder(Builder $query): Builder
    {
        return $query->orderBy('gv.ten')
            ->orderBy('gv.hodem')
            ->orderBy('gv.id')
            ->orderBy('l.ten_lop')
            ->orderBy('l.id');
    }

    /**
     * Build scheduled duration expression in seconds.
     *
     * @return string
     */
    private function teacherAttendanceScheduledSecondsExpression(): string
    {
        return 'GREATEST(TIMESTAMPDIFF(
            SECOND,
            TIMESTAMP(s.ngay_hoc, s.gio_bat_dau),
            TIMESTAMP(
                CASE WHEN s.gio_ket_thuc < s.gio_bat_dau
                    THEN DATE_ADD(s.ngay_hoc, INTERVAL 1 DAY)
                    ELSE s.ngay_hoc
                END,
                s.gio_ket_thuc
            )
        ), 0)';
    }

    /**
     * Quote fixed SQL values.
     *
     * @param array $values
     *
     * @return string
     */
    private function quoteSqlValues(array $values): string
    {
        return implode(',', array_map(
            fn (string $value): string => "'" . str_replace("'", "''", $value) . "'",
            $values
        ));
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

<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterTeacherProgramConstants;
use App\Constants\SessionEvaluationConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GvCenterDashboardRepository
{
    /**
     * Count teacher classes.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countClasses(array $classIds): int
    {
        return count($classIds);
    }

    /**
     * Count sessions in current week.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countWeekSessions(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        $weekRange = [
            Carbon::now()->startOfWeek()->toDateString(),
            Carbon::now()->endOfWeek()->toDateString(),
        ];
        $onlineCount = (int)DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereBetween('ngay_hoc', $weekRange)
            ->count();
        $offlineCount = (int)DB::table('table_center_lich_day')
            ->whereIn('center_lhp_id', $classIds)
            ->whereBetween('ngay', $weekRange)
            ->count();

        return $onlineCount + $offlineCount;
    }

    /**
     * Count pending grading submissions.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countPendingGrading(array $classIds): int
    {
        $homeworkIds = $this->resolveHomeworkIdsForClasses($classIds);

        if (empty($homeworkIds) || empty($classIds)) {
            return 0;
        }

        return (int)$this->pendingGradingQuery($homeworkIds, $classIds)->count();
    }

    /**
     * Count active students of teacher classes.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countStudents(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return (int)DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 0)
            ->distinct('masv')
            ->count('masv');
    }

    /**
     * Get teacher classes for dashboard.
     *
     * @param array $classIds
     * @param int $limit
     *
     * @return Collection
     */
    public function getDashboardClasses(array $classIds, int $limit = 5): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->whereIn('c.id', $classIds)
            ->whereNull('c.deleted_at')
            ->select(
                'c.id',
                'c.ten_lop',
                'c.trang_thai',
                'hp.mahocphan',
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS student_count')
            )
            ->orderByDesc('c.id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get today's sessions.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getTodaySessions(array $classIds): Collection
    {
        $today = Carbon::today()->toDateString();

        return $this->getDashboardSessionsBetween($classIds, $today, $today);
    }

    /**
     * Get upcoming sessions in day window.
     *
     * @param array $classIds
     * @param int $days
     *
     * @return Collection
     */
    public function getUpcomingSessions(array $classIds, int $days): Collection
    {
        return $this->getDashboardSessionsBetween(
            $classIds,
            Carbon::tomorrow()->toDateString(),
            Carbon::today()->addDays($days)->toDateString()
        );
    }

    /**
     * Get total taught hours in current month (completed sessions, schedule duration).
     *
     * @param array $classIds
     *
     * @return int
     */
    public function getCurrentMonthTeachingMinutes(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        $monthRange = [
            Carbon::now()->startOfMonth()->toDateString(),
            Carbon::now()->endOfMonth()->toDateString(),
        ];
        $onlineMinutes = DB::table('table_center_online_session AS s')
            ->whereIn('s.center_lhp_id', $classIds)
            ->whereBetween('s.ngay_hoc', $monthRange)
            ->where('s.trang_thai', CenterClassSessionConstants::SESSION_STATUS_COMPLETED)
            ->whereNotNull('s.gio_bat_dau')
            ->whereNotNull('s.gio_ket_thuc')
            ->selectRaw('SUM(
                ABS(TIMESTAMPDIFF(
                    MINUTE,
                    CONCAT(s.ngay_hoc, " ", s.gio_bat_dau),
                    CONCAT(s.ngay_hoc, " ", s.gio_ket_thuc)
                ))
            ) AS total_minutes')
            ->first();
        $offlineMinutes = DB::table('table_center_lich_day AS s')
            ->whereIn('s.center_lhp_id', $classIds)
            ->whereBetween('s.ngay', $monthRange)
            ->where('s.trang_thai', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED)
            ->whereNotNull('s.gio_bat_dau')
            ->whereNotNull('s.gio_ket_thuc')
            ->selectRaw('SUM(
                ABS(TIMESTAMPDIFF(
                    MINUTE,
                    CONCAT(s.ngay, " ", s.gio_bat_dau),
                    CONCAT(s.ngay, " ", s.gio_ket_thuc)
                ))
            ) AS total_minutes')
            ->first();

        return (int)($onlineMinutes->total_minutes ?? 0)
            + (int)($offlineMinutes->total_minutes ?? 0);
    }

    /**
     * Get taught sessions in a date range for teaching-hours report.
     *
     * @param array $classIds
     * @param string $from
     * @param string $to
     *
     * @return Collection
     */
    public function getTaughtSessionsForHoursReport(array $classIds, string $from, string $to): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $hasSoBuoi = Schema::hasColumn('table_center_online_session', 'so_buoi_tinh_cong');
        $hasGhiChu = Schema::hasColumn('table_center_online_session', 'ghi_chu_cham_cong');

        $hasProg = Schema::hasTable('table_center_program');
        $hasCfg = Schema::hasTable('table_center_program_completion_configs');
        $progCol = Schema::hasColumn('table_center_lophocphan', 'program_id') ? 'c.program_id' : 'c.id_chuong_trinh';

        $onlineQuery = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id');

        if ($hasProg) {
            $onlineQuery->leftJoin('table_center_program AS p', $progCol, '=', 'p.id');

            if ($hasCfg) {
                $onlineQuery->leftJoin('table_center_program_completion_configs AS cfg', 'p.completion_config_id', '=', 'cfg.id');
            }
        }

        $onlineSessions = $onlineQuery
            ->whereIn('s.center_lhp_id', $classIds)
            ->where('s.trang_thai', CenterClassSessionConstants::SESSION_STATUS_COMPLETED)
            ->whereBetween('s.ngay_hoc', [$from, $to])
            ->whereNotNull('s.gio_bat_dau')
            ->whereNotNull('s.gio_ket_thuc')
            ->select(
                's.id',
                's.center_lhp_id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.actual_start_at',
                's.actual_end_at',
                's.dieu_chinh_boi',
                'c.ten_lop',
                'c.phong',
                'c.so_luong_toi_da',
                $hasProg ? 'p.ten AS program_name' : DB::raw('NULL AS program_name'),
                $hasProg ? 'p.program_line' : DB::raw('NULL AS program_line'),
                ($hasProg && $hasCfg) ? 'cfg.name AS completion_config_name' : DB::raw('NULL AS completion_config_name'),
                $hasSoBuoi ? DB::raw('COALESCE(s.so_buoi_tinh_cong, 1.00) AS so_buoi_tinh_cong') : DB::raw('1.00 AS so_buoi_tinh_cong'),
                $hasGhiChu ? 's.ghi_chu_cham_cong' : DB::raw('NULL AS ghi_chu_cham_cong'),
                DB::raw('ABS(TIMESTAMPDIFF(
                    MINUTE,
                    CONCAT(s.ngay_hoc, " ", s.gio_bat_dau),
                    CONCAT(s.ngay_hoc, " ", s.gio_ket_thuc)
                )) AS duration_minutes')
            )
            ->orderBy('s.ngay_hoc')
            ->get();

        $offlineQuery = DB::table('table_center_lich_day AS s')
            ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id');

        if ($hasProg) {
            $offlineQuery->leftJoin('table_center_program AS p', $progCol, '=', 'p.id');
            
            if ($hasCfg) {
                $offlineQuery->leftJoin('table_center_program_completion_configs AS cfg', 'p.completion_config_id', '=', 'cfg.id');
            }
        }

        $offlineSessions = $offlineQuery
            ->whereIn('s.center_lhp_id', $classIds)
            ->where('s.trang_thai', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED)
            ->whereBetween('s.ngay', [$from, $to])
            ->whereNotNull('s.gio_bat_dau')
            ->whereNotNull('s.gio_ket_thuc')
            ->select(
                's.id',
                's.center_lhp_id',
                's.ngay AS ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                DB::raw('NULL AS actual_start_at'),
                DB::raw('NULL AS actual_end_at'),
                DB::raw('NULL AS dieu_chinh_boi'),
                'c.ten_lop',
                's.phong_hoc AS phong',
                'c.so_luong_toi_da',
                $hasProg ? 'p.ten AS program_name' : DB::raw('NULL AS program_name'),
                $hasProg ? 'p.program_line' : DB::raw('NULL AS program_line'),
                ($hasProg && $hasCfg) ? 'cfg.name AS completion_config_name' : DB::raw('NULL AS completion_config_name'),
                DB::raw('1.00 AS so_buoi_tinh_cong'),
                DB::raw('NULL AS ghi_chu_cham_cong'),
                DB::raw('ABS(TIMESTAMPDIFF(
                    MINUTE,
                    CONCAT(s.ngay, " ", s.gio_bat_dau),
                    CONCAT(s.ngay, " ", s.gio_ket_thuc)
                )) AS duration_minutes')
            )
            ->get();


        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->values();
    }

    /**
     * Get ungraded homework submissions.
     *
     * @param array $classIds
     * @param int $limit
     * @param string|null $onDate
     *
     * @return Collection
     */
    public function getUngradedHomeworkSubmissions(array $classIds, int $limit, ?string $onDate = null): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $query = $this->baseHomeworkSubmissionQuery($classIds)
            ->whereNull('n.diem');

        if (null !== $onDate) {
            $query->whereDate('n.ngay_nop', '<=', $onDate);
        }

        return $query
            ->orderByDesc('n.ngay_nop')
            ->limit($limit)
            ->get();
    }

    /**
     * Get graded homework submissions missing teacher comment.
     *
     * @param array $classIds
     * @param int $limit
     * @param string|null $onDate
     *
     * @return Collection
     */
    public function getPendingCommentHomeworkSubmissions(array $classIds, int $limit, ?string $onDate = null): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $query = $this->baseHomeworkSubmissionQuery($classIds)
            ->whereNotNull('n.diem')
            ->where(function ($builder) {
                $builder->whereNull('n.nhan_xet')
                    ->orWhereRaw("TRIM(n.nhan_xet) = ''");
            })
            ->addSelect(
                'n.ngay_cham'
            );

        if (null !== $onDate) {
            $query->whereDate(DB::raw('COALESCE(n.ngay_cham, n.updated_at, n.ngay_nop)'), $onDate);
        }

        return $query
            ->orderByDesc(DB::raw('COALESCE(n.ngay_cham, n.updated_at, n.ngay_nop)'))
            ->limit($limit)
            ->get();
    }

    /**
     * Get pending student leave requests for teacher classes on a date.
     *
     * @param array $classIds
     * @param string $onDate
     * @param int $limit
     *
     * @return Collection
     */
    public function getPendingStudentLeaveRequests(array $classIds, string $onDate, int $limit): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_don_nghi AS dn')
            ->leftJoin('table_center_lophocphan AS c', 'dn.center_lhp_id', '=', 'c.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('dn.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->whereIn('dn.center_lhp_id', $classIds)
            ->where('dn.trang_thai', CenterDonNghiConstants::STATUS_PENDING)
            ->where(function ($builder) use ($onDate) {
                $builder->whereDate('dn.ngay_nghi', $onDate)
                    ->orWhereDate('dn.created_at', $onDate);
            })
            ->select(
                'dn.id AS leave_id',
                'dn.masv',
                'dn.ngay_nghi',
                'dn.ly_do',
                'dn.created_at',
                'dn.center_lhp_id AS class_id',
                'c.ten_lop',
                DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')) AS student_name")
            )
            ->orderByDesc('dn.created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get approved student leave requests for teacher classes.
     *
     * @param array $classIds
     * @param int|null $classId
     * @param int $limit
     *
     * @return Collection
     */
    public function getApprovedStudentLeaveRequestsForClasses(
        array $classIds,
        ?int $classId = null,
        int $limit = 100
    ): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $query = DB::table('table_center_don_nghi AS dn')
            ->leftJoin('table_center_lophocphan AS c', 'dn.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_online_session AS online', 'dn.online_session_id', '=', 'online.id')
            ->leftJoin('table_center_lich_day AS offline', 'dn.lich_day_id', '=', 'offline.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('dn.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->whereIn('dn.center_lhp_id', $classIds)
            ->whereIn('dn.trang_thai', CenterDonNghiConstants::APPROVED_STATUSES);

        if (null !== $classId && in_array($classId, $classIds, true)) {
            $query->where('dn.center_lhp_id', $classId);
        }

        return $query
            ->select(
                'dn.id AS leave_id',
                'dn.masv',
                'dn.ngay_nghi',
                'dn.ly_do',
                'dn.created_at',
                'dn.trang_thai',
                'dn.ngay_duyet',
                'dn.duyet_boi',
                'dn.center_lhp_id AS class_id',
                'c.ten_lop',
                'c.ma_lop',
                DB::raw('COALESCE(online.gio_bat_dau, offline.gio_bat_dau) AS gio_bat_dau'),
                DB::raw('COALESCE(online.gio_ket_thuc, offline.gio_ket_thuc) AS gio_ket_thuc'),
                DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')) AS student_name")
            )
            ->orderByDesc('dn.created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get teacher class options for the approved student leave filter.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getStudentLeaveClassOptions(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->orderBy('ten_lop')
            ->get(['id', 'ten_lop', 'ma_lop']);
    }

    /**
     * Find a pending student leave by id within teacher classes.
     *
     * @param int $leaveId
     * @param array $classIds
     *
     * @return object|null
     */
    public function findPendingStudentLeaveForClasses(int $leaveId, array $classIds): ?object
    {
        if (empty($classIds)) {
            return null;
        }

        return DB::table('table_center_don_nghi')
            ->where('id', $leaveId)
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', CenterDonNghiConstants::STATUS_PENDING)
            ->first();
    }

    /**
     * Update student leave status.
     *
     * @param int $leaveId
     * @param array $payload
     *
     * @return int
     */
    public function updateStudentLeaveStatus(int $leaveId, array $payload): int
    {
        return DB::table('table_center_don_nghi')
            ->where('id', $leaveId)
            ->update($payload);
    }

    /**
     * Get exam attempts waiting for score update.
     *
     * @param array $classIds
     * @param int $limit
     * @param string|null $onDate
     *
     * @return Collection
     */
    public function getPendingExamScoreUpdates(array $classIds, int $limit, ?string $onDate = null): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $query = DB::table('table_center_exam_attempt AS a')
            ->join('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->leftJoin('table_center_lophocphan AS c', 'e.center_lhp_id', '=', 'c.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('a.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->whereIn('e.center_lhp_id', $classIds)
            ->where('a.status', BaoCaoConstants::EXAM_ATTEMPT_STATUS_SUBMITTED)
            ->where('e.essay_count', '>', 0)
            ->select(
                'a.id AS attempt_id',
                'a.exam_id',
                'a.masv',
                'a.submitted_at',
                'e.title AS exam_title',
                'e.center_lhp_id AS class_id',
                'c.ten_lop',
                DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')) AS student_name")
            );

        if (null !== $onDate) {
            $query->whereDate(DB::raw('COALESCE(a.submitted_at, a.updated_at)'), $onDate);
        }

        return $query
            ->orderByDesc(DB::raw('COALESCE(a.submitted_at, a.updated_at)'))
            ->limit($limit)
            ->get();
    }

    /**
     * Resolve homework ids visible to teacher classes (class, program, curriculum).
     *
     * @param array $classIds
     *
     * @return array
     */
    public function resolveHomeworkIdsForClasses(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $classes = DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->whereIn('c.id', $classIds)
            ->whereNull('c.deleted_at')
            ->select(
                'c.id',
                'c.program_id',
                'c.programs_json',
                DB::raw('COALESCE(c.program_id, kh.program_id) AS resolved_program_id')
            )
            ->get();

        if ($classes->isEmpty()) {
            return [];
        }

        $classProgramIds = $this->buildClassProgramIds($classes);
        $programIds = collect($classProgramIds)->flatten()->filter()->unique()->values()->all();
        $curriculumHomeworkIds = collect($this->getCurriculumHomeworkIdsByClass($classProgramIds))
            ->flatten()
            ->filter()
            ->unique()
            ->values()
            ->all();

        $directHomeworkIds = DB::table('table_center_bai_tap')
            ->whereIn('center_lhp_id', $classIds)
            ->pluck('id')
            ->map(static fn ($id): int => (int)$id)
            ->all();

        $programHomeworkIds = !empty($programIds)
            ? DB::table('table_center_bai_tap')
                ->whereIn('program_id', $programIds)
                ->whereNull('center_lhp_id')
                ->pluck('id')
                ->map(static fn ($id): int => (int)$id)
                ->all()
            : [];

        return array_values(array_unique(array_merge(
            $directHomeworkIds,
            $programHomeworkIds,
            $curriculumHomeworkIds
        )));
    }

    /**
     * Get teacher classes linked to programs.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getTeacherProgramClasses(int $teacherId): Collection
    {
        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_monhoc AS mh', 'c.id_hocphan', '=', 'mh.id')
            ->where(function ($query) use ($teacherId) {
                $query->where('c.id_gv', $teacherId)->orWhere('c.id_gv2', $teacherId);
            })
            ->whereNull('c.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->whereNotNull('c.program_id')
            ->select(
                'c.id',
                'c.program_id',
                'c.ten_lop',
                'c.trang_thai',
                'c.loai_hinh_hoc',
                'c.id_hocphan',
                'mh.ten_monhoc',
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = c.id AND trang_thai = ' . (int)CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE . ') AS sv_count')
            )
            ->orderByDesc('c.id')
            ->get();
    }

    /**
     * Get the teaching plan of a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getTeacherProgramSubjects(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'm.id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->get([
                'm.id',
                'm.ten_monhoc',
                'm.mo_ta',
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'),
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
            ]);
    }

    /**
     * Get lecture records referenced by a teaching program.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getTeacherProgramLectures(array $ids): Collection
    {
        return $ids ? DB::table('table_center_baigiang')->whereIn('id', $ids)->get()->keyBy('id') : collect();
    }

    /**
     * Get document records referenced by a teaching program.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getTeacherProgramDocuments(array $ids): Collection
    {
        return $ids ? DB::table('table_center_tailieu')->whereIn('id', $ids)->get()->keyBy('id') : collect();
    }

    /**
     * Get document records attached as program subject materials.
     *
     * @param array $fileNames
     *
     * @return Collection
     */
    public function getTeacherProgramMaterialFiles(array $fileNames): Collection
    {
        if (!$fileNames) {
            return collect();
        }

        $baseNames = array_map('basename', $fileNames);
        $paths = array_merge($fileNames, array_map(fn (string $name) => 'center_monhoc/' . ltrim($name, '/'), $fileNames));

        return DB::table('table_center_tailieu')
            ->whereIn('file_name', array_unique(array_merge($fileNames, $baseNames)))
            ->orWhereIn('file_path', array_unique($paths))
            ->get();
    }

    /**
     * Get exam records referenced by a teaching program.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getTeacherProgramExams(array $ids): Collection
    {
        return $ids ? DB::table('table_center_exam')->whereIn('id', $ids)->get()->keyBy('id') : collect();
    }

    /**
     * Get legacy exam records referenced by a teaching program.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getTeacherProgramLegacyExams(array $ids): Collection
    {
        return $ids ? DB::table('table_center_de_thi')->whereIn('id', $ids)->get()->keyBy('id') : collect();
    }

    /**
     * Check whether an assigned teacher may view a program.
     *
     * @param string $email
     * @param int $programId
     *
     * @return bool
     */
    public function teacherHasProgram(string $email, int $programId): bool
    {
        return DB::table('table_center_lophocphan AS c')
            ->join('table_giangvien AS gv', function ($join): void {
                $join->on('gv.id', '=', 'c.id_gv')->orOn('gv.id', '=', 'c.id_gv2');
            })
            ->join('table_center_program AS p', 'p.id', '=', 'c.program_id')
            ->where('gv.email', $email)
            ->where('c.program_id', $programId)
            ->whereNull('c.deleted_at')
            ->whereNull('p.deleted_at')
            ->exists();
    }

    /**
     * Check whether an exam is linked directly to a program.
     *
     * @param int $programId
     * @param int $examId
     *
     * @return bool
     */
    public function programHasStandaloneExam(int $programId, int $examId): bool
    {
        return DB::table('table_center_program_exam')
            ->where('program_id', $programId)
            ->where('exam_id', $examId)
            ->exists();
    }

    /**
     * Get exams attached directly to a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getTeacherProgramStandaloneExams(int $programId): Collection
    {
        return DB::table('table_center_program_exam AS pe')
            ->join('table_center_exam AS exam', 'exam.id', '=', 'pe.exam_id')
            ->where('pe.program_id', $programId)
            ->where('exam.status', 'published')
            ->orderBy('pe.thu_tu')
            ->get(['exam.id', 'exam.title', 'exam.description', 'exam.duration_minutes', 'exam.max_attempts', 'exam.pass_score', 'exam.mc_count', 'exam.essay_count']);
    }

    /**
     * Get teacher programs with version and category for card list.
     *
     * @param array $programIds
     * @param array $filters
     *
     * @return Collection
     */
    public function getTeacherProgramsForCards(array $programIds, array $filters): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        $query = DB::table('table_center_program AS p')
            ->leftJoin('table_center_program_revisions AS revision', function ($join) {
                $join->on('revision.id', '=', 'p.current_revision_id')
                    ->on('revision.program_id', '=', 'p.id');
            })
            ->leftJoin('table_center_category AS cat', 'cat.id', '=', 'p.category_id')
            ->whereIn('p.id', $programIds)
            ->whereNull('p.deleted_at')
            ->select(
                'p.id',
                'p.ma',
                'p.ten',
                'p.tac_gia',
                'p.mota',
                'p.muc_tieu',
                'p.thumbnail',
                'p.category_id',
                'p.trang_thai',
                'p.created_at',
                'p.updated_at',
                'revision.revision_number AS current_revision_number',
                'cat.ten AS category_name'
            );

        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('p.ten', 'like', '%' . $search . '%')
                    ->orWhere('p.ma', 'like', '%' . $search . '%');
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('p.category_id', (int)$filters['category_id']);
        }

        $sort = $filters['sort'] ?? CenterTeacherProgramConstants::DEFAULT_SORT;
        match ($sort) {
            CenterTeacherProgramConstants::SORT_OLDEST => $query->orderBy('p.id'),
            CenterTeacherProgramConstants::SORT_NAME_ASC => $query->orderBy('p.ten'),
            CenterTeacherProgramConstants::SORT_NAME_DESC => $query->orderByDesc('p.ten'),
            default => $query->orderByDesc('p.id'),
        };

        return $query->get();
    }

    /**
     * Get program categories for teacher program filters.
     *
     * @return Collection
     */
    public function getTeacherProgramCategories(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', CenterTeacherProgramConstants::CATEGORY_TYPES)
            ->where('is_active', 1)
            ->orderBy('ten')
            ->get(['id', 'ten', 'loai']);
    }

    /**
     * Get rating stats keyed by program id.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramRatingStatsByIds(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program AS p')
            ->leftJoin('table_center_lophocphan AS l', function ($join) {
                $join->on('l.program_id', '=', 'p.id')
                    ->whereNull('l.deleted_at');
            })
            ->leftJoin('table_center_danh_gia AS dg', function ($join): void {
                $join->on('dg.center_lhp_id', '=', 'l.id')
                    ->where('dg.moderation_status', SessionEvaluationConstants::PUBLISHED)
                    ->where('dg.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT);
            })
            ->whereIn('p.id', $programIds)
            ->whereNull('p.deleted_at')
            ->groupBy('p.id')
            ->select(
                'p.id',
                DB::raw('ROUND(AVG(dg.diem_so), 1) AS rating_score'),
                DB::raw('COUNT(dg.id) AS rating_count')
            )
            ->get()
            ->keyBy('id');
    }

    /**
     * Count lectures related to classes or subjects.
     *
     * @param array $classIds
     * @param array $subjectIds
     *
     * @return int
     */
    public function countLecturesForClassesAndSubjects(array $classIds, array $subjectIds): int
    {
        if (empty($classIds) && empty($subjectIds)) {
            return 0;
        }

        return (int)DB::table('table_center_baigiang')
            ->where(function ($query) use ($classIds, $subjectIds) {
                if (!empty($classIds)) {
                    $query->whereIn('center_lhp_id', $classIds);
                }

                if (!empty($subjectIds)) {
                    if (!empty($classIds)) {
                        $query->orWhereIn('monhoc_id', $subjectIds);
                    } else {
                        $query->whereIn('monhoc_id', $subjectIds);
                    }
                }
            })
            ->count();
    }

    /**
     * Count documents related to programs or subjects.
     *
     * @param array $programIds
     * @param array $subjectIds
     *
     * @return int
     */
    public function countDocumentsForProgramsAndSubjects(array $programIds, array $subjectIds): int
    {
        if (empty($programIds) && empty($subjectIds)) {
            return 0;
        }

        return (int)DB::table('table_center_tailieu')
            ->where(function ($query) use ($programIds, $subjectIds) {
                if (!empty($programIds)) {
                    $query->whereIn('program_id', $programIds);
                }

                if (!empty($subjectIds)) {
                    if (!empty($programIds)) {
                        $query->orWhereIn('monhoc_id', $subjectIds);
                    } else {
                        $query->whereIn('monhoc_id', $subjectIds);
                    }
                }
            })
            ->count();
    }

    /**
     * Sum session duration minutes keyed by program id.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function getProgramDurationMinutesByClassIds(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $onlineMinutes = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS c', 'c.id', '=', 's.center_lhp_id')
            ->whereIn('c.id', $classIds)
            ->whereNull('c.deleted_at')
            ->whereNotNull('c.program_id')
            ->whereNotNull('s.gio_bat_dau')
            ->whereNotNull('s.gio_ket_thuc')
            ->groupBy('c.program_id')
            ->select(
                'c.program_id',
                DB::raw('SUM(TIMESTAMPDIFF(MINUTE, s.gio_bat_dau, s.gio_ket_thuc)) AS total_minutes')
            )
            ->pluck('total_minutes', 'program_id')
            ->map(fn ($minutes) => max(0, (int)$minutes))
            ->all();
        $offlineMinutes = DB::table('table_center_lich_day AS s')
            ->join('table_center_lophocphan AS c', 'c.id', '=', 's.center_lhp_id')
            ->whereIn('c.id', $classIds)
            ->whereNull('c.deleted_at')
            ->whereNotNull('c.program_id')
            ->whereNotNull('s.gio_bat_dau')
            ->whereNotNull('s.gio_ket_thuc')
            ->groupBy('c.program_id')
            ->select(
                'c.program_id',
                DB::raw('SUM(TIMESTAMPDIFF(MINUTE, s.gio_bat_dau, s.gio_ket_thuc)) AS total_minutes')
            )
            ->pluck('total_minutes', 'program_id')
            ->map(fn ($minutes) => max(0, (int)$minutes))
            ->all();

        foreach ($offlineMinutes as $programId => $minutes) {
            $onlineMinutes[$programId] = ($onlineMinutes[$programId] ?? 0) + $minutes;
        }

        return $onlineMinutes;
    }

    /**
     * Count lectures keyed by program id for teacher classes.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function getLessonCountsByClassIds(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        return DB::table('table_center_baigiang AS b')
            ->join('table_center_lophocphan AS c', 'c.id', '=', 'b.center_lhp_id')
            ->whereIn('c.id', $classIds)
            ->whereNull('c.deleted_at')
            ->whereNotNull('c.program_id')
            ->groupBy('c.program_id')
            ->select(
                'c.program_id',
                DB::raw('COUNT(b.id) AS total')
            )
            ->pluck('total', 'program_id')
            ->map(fn ($total) => (int)$total)
            ->all();
    }

    /**
     * Get online and offline sessions for a dashboard date range.
     *
     * @param array $classIds
     * @param string $from
     * @param string $to
     *
     * @return Collection
     */
    private function getDashboardSessionsBetween(array $classIds, string $from, string $to): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $onlineSessions = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'class.id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereBetween('session.ngay_hoc', [$from, $to])
            ->whereNull('session.deleted_at')
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung_giang',
                'session.trang_thai',
                'session.meeting_platform',
                'class.ten_lop',
                'class.cau_hinh_truc_tuyen',
                'config.room_type',
                DB::raw("'truc_tuyen' AS learning_mode"),
            ])
            ->get();
        $offlineSessions = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereBetween('session.ngay', [$from, $to])
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung AS noi_dung_giang',
                'session.trang_thai',
                'class.ten_lop',
                'class.phong',
                DB::raw("'truc_tiep' AS learning_mode"),
            ])
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->values();
    }

    /**
     * Build shared homework submission query for teacher classes.
     *
     * @param array $classIds
     *
     * @return Builder
     */
    private function baseHomeworkSubmissionQuery(array $classIds): Builder
    {
        $homeworkIds = $this->resolveHomeworkIdsForClasses($classIds);

        $query = DB::table('table_center_bai_tap_nop AS n')
            ->join('table_center_bai_tap AS bt', 'n.bai_tap_id', '=', 'bt.id');

        if (Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
            $query->leftJoin('table_center_lophocphan AS c', function ($join) {
                $join->whereRaw('c.id = COALESCE(n.center_lhp_id, bt.center_lhp_id)');
            });
        } else {
            $query->leftJoin('table_center_lophocphan AS c', 'bt.center_lhp_id', '=', 'c.id');
        }

        $query->leftJoin(
            'table_sinhvien AS sv',
            DB::raw('n.masv COLLATE utf8mb4_unicode_ci'),
            '=',
            DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
        )
            ->select(
                'n.id AS submission_id',
                'n.masv',
                'n.ngay_nop',
                'bt.id AS homework_id',
                'bt.ten AS homework_name',
                'c.id AS class_id',
                'c.ten_lop',
                DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')) AS student_name")
            );

        if (empty($homeworkIds) || empty($classIds)) {
            return $query->whereRaw('1 = 0');
        }

        return $this->applyTeacherClassSubmissionScope($query, $classIds)
            ->whereIn('bt.id', $homeworkIds);
    }

    /**
     * Build pending grading query scoped to teacher classes.
     *
     * @param array $homeworkIds
     * @param array $classIds
     *
     * @return Builder
     */
    private function pendingGradingQuery(array $homeworkIds, array $classIds): Builder
    {
        $query = DB::table('table_center_bai_tap_nop AS n')
            ->join('table_center_bai_tap AS bt', 'n.bai_tap_id', '=', 'bt.id')
            ->whereIn('n.bai_tap_id', $homeworkIds)
            ->whereNull('n.diem');

        return $this->applyTeacherClassSubmissionScope($query, $classIds);
    }

    /**
     * Limit submissions to teacher class scope.
     *
     * @param Builder $query
     * @param array $classIds
     *
     * @return Builder
     */
    private function applyTeacherClassSubmissionScope(Builder $query, array $classIds): Builder
    {
        return $query->where(function (Builder $scope) use ($classIds) {
            if (Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
                $scope->whereIn('n.center_lhp_id', $classIds)
                    ->orWhere(function (Builder $fallback) use ($classIds) {
                        $fallback->whereNull('n.center_lhp_id')
                            ->where(function (Builder $inner) use ($classIds) {
                                $inner->whereIn('bt.center_lhp_id', $classIds)
                                    ->orWhereExists(function ($exists) use ($classIds) {
                                        $exists->select(DB::raw(1))
                                            ->from('table_center_sv_lophocphan AS sl')
                                            ->whereColumn('sl.masv', 'n.masv')
                                            ->whereIn('sl.center_lhp_id', $classIds)
                                            ->where('sl.trang_thai', 0);
                                    });
                            });
                    });

                return;
            }

            $scope->whereIn('bt.center_lhp_id', $classIds)
                ->orWhereExists(function ($exists) use ($classIds) {
                    $exists->select(DB::raw(1))
                        ->from('table_center_sv_lophocphan AS sl')
                        ->whereColumn('sl.masv', 'n.masv')
                        ->whereIn('sl.center_lhp_id', $classIds)
                        ->where('sl.trang_thai', 0);
                });
        });
    }

    /**
     * Build program ids keyed by class id.
     *
     * @param Collection $classes
     *
     * @return array
     */
    private function buildClassProgramIds(Collection $classes): array
    {
        $result = [];

        foreach ($classes as $class) {
            $programIds = collect(json_decode((string)($class->programs_json ?? '[]'), true) ?: [])
                ->pluck('id')
                ->filter()
                ->map(static fn ($id): int => (int)$id)
                ->values()
                ->all();

            if (empty($programIds) && !empty($class->resolved_program_id)) {
                $programIds = [(int)$class->resolved_program_id];
            }

            $result[(int)$class->id] = array_values(array_unique(array_map('intval', $programIds)));
        }

        return $result;
    }

    /**
     * Get curriculum-linked homework ids keyed by class id.
     *
     * @param array $classProgramIds
     *
     * @return array
     */
    private function getCurriculumHomeworkIdsByClass(array $classProgramIds): array
    {
        $allProgramIds = collect($classProgramIds)->flatten()->filter()->unique()->values()->all();

        if (empty($allProgramIds)) {
            return [];
        }

        $sessionRows = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $allProgramIds)
            ->select('ph.program_id', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
            ->get();

        $homeworkIdsByProgram = [];

        foreach ($sessionRows as $row) {
            $sessions = json_decode((string)($row->sessions_json ?? '[]'), true);

            if (!is_array($sessions)) {
                continue;
            }

            foreach ($sessions as $session) {
                $items = $session['comps'] ?? $session['items'] ?? null;

                if (!is_array($items)) {
                    continue;
                }

                foreach ($items as $item) {
                    $type = strtolower((string)($item['type'] ?? ''));

                    if (!in_array($type, ['hw', 'homework', 'bai_tap', 'bai-tap'], true)) {
                        continue;
                    }

                    $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                    if ($sourceId > 0) {
                        $homeworkIdsByProgram[(int)$row->program_id][] = $sourceId;
                    }
                }
            }
        }

        foreach ($homeworkIdsByProgram as $programId => $homeworkIds) {
            $homeworkIdsByProgram[$programId] = array_values(array_unique(array_map('intval', $homeworkIds)));
        }

        $homeworkIdsByClass = [];

        foreach ($classProgramIds as $classId => $programIds) {
            $homeworkIdsByClass[$classId] = [];

            foreach ($programIds as $programId) {
                $homeworkIdsByClass[$classId] = array_merge(
                    $homeworkIdsByClass[$classId],
                    $homeworkIdsByProgram[$programId] ?? []
                );
            }

            $homeworkIdsByClass[$classId] = array_values(array_unique(array_map('intval', $homeworkIdsByClass[$classId])));
        }

        return $homeworkIdsByClass;
    }
}

<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassTypeConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomeworkResultsRepository
{
    /**
     * Keep only classes belonging to the Kaiwa program line.
     *
     * @param Collection $classes
     *
     * @return Collection
     */
    public function filterKaiwaClasses(Collection $classes): Collection
    {
        $classIds = $classes->pluck('id')->map(fn ($id): int => (int)$id)->all();

        if (empty($classIds)) {
            return collect();
        }

        $classRows = DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->get(['id', 'ten_lop', 'program_id', 'programs_json', 'khoa_hoc_id'])
            ->keyBy('id');
        $courseIds = $classRows->pluck('khoa_hoc_id')->filter()->map(fn ($id): int => (int)$id)->unique()->values()->all();
        $courses = empty($courseIds)
            ? collect()
            : DB::table('table_center_khoa_hoc')->whereIn('id', $courseIds)->get(['id', 'program_id'])->keyBy('id');
        $coursePrograms = empty($courseIds)
            ? collect()
            : DB::table('table_center_khoa_hoc_program')
                ->whereIn('khoa_hoc_id', $courseIds)
                ->orderBy('thu_tu')
                ->get(['khoa_hoc_id', 'program_id'])
                ->groupBy('khoa_hoc_id');
        $programIdsByClass = [];

        foreach ($classRows as $classRow) {
            $programIds = $this->extractProgramIds($classRow->programs_json ?? null);
            $programIds = array_merge($programIds, $this->extractProgramIds($classRow->program_id ?? null));
            $courseId = (int)($classRow->khoa_hoc_id ?? 0);

            if ($courseId > 0) {
                $programIds = array_merge(
                    $programIds,
                    $this->extractProgramIds($courses->get($courseId)->program_id ?? null),
                    ($coursePrograms->get($courseId) ?? collect())->pluck('program_id')->map(fn ($id): int => (int)$id)->all()
                );
            }

            $programIdsByClass[(int)$classRow->id] = array_values(array_unique($programIds));
        }

        $allProgramIds = array_values(array_unique(array_merge(...array_values($programIdsByClass ?: [[]]))));
        $programs = empty($allProgramIds)
            ? collect()
            : DB::table('table_center_program')
                ->whereIn('id', $allProgramIds)
                ->get(['id', 'ten', 'tags', 'program_line'])
                ->keyBy('id');

        return $classes->filter(function (object $class) use ($classRows, $programIdsByClass, $programs): bool {
            $classId = (int)$class->id;

            foreach ($programIdsByClass[$classId] ?? [] as $programId) {
                $program = $programs->get($programId);

                if ($program && CenterClassTypeConstants::PROGRAM_LINE_KAIWA === CenterClassTypeConstants::resolveFromProgram($program)) {
                    return true;
                }
            }

            $className = (string)($classRows->get($classId)->ten_lop ?? $class->ten_lop ?? '');

            return str_contains(mb_strtolower($className), CenterClassTypeConstants::PROGRAM_LINE_KAIWA);
        })->values();
    }

    /**
     * Get published homework directly attached to the requested classes.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getDirectAssignments(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap')
            ->whereIn('center_lhp_id', $classIds)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')->orWhere('trang_thai', '<>', BaoCaoConstants::HOMEWORK_REPORT_DRAFT_STATUS);
            })
            ->get(['center_lhp_id', 'id']);
    }

    /**
     * Get published curriculum homework identifiers.
     *
     * @param array $homeworkIds
     *
     * @return array
     */
    public function getPublishedHomeworkIds(array $homeworkIds): array
    {
        if (empty($homeworkIds)) {
            return [];
        }

        return DB::table('table_center_bai_tap')
            ->whereIn('id', $homeworkIds)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')->orWhere('trang_thai', '<>', BaoCaoConstants::HOMEWORK_REPORT_DRAFT_STATUS);
            })
            ->pluck('id')
            ->map(fn ($id): int => (int)$id)
            ->all();
    }

    /**
     * Get database-aggregated homework results and a server-side page.
     *
     * @param array $filters
     * @param array $assignments
     * @param array $classIds
     *
     * @return array
     */
    public function getSummary(array $filters, array $assignments, array $classIds): array
    {
        $page = (int)($filters['page'] ?? 1);
        $pageLength = (int)($filters['page_length'] ?? 10);

        if (empty($assignments)) {
            return $this->emptySummary($filters);
        }

        $base = $this->buildSummaryQuery($filters, $assignments, $classIds);
        $statsRow = DB::query()->fromSub(clone $base, 'report')
            ->selectRaw('COUNT(*) AS total_rows')
            ->selectRaw('COALESCE(SUM(report.so_bai_phai_lam), 0) AS total_required')
            ->selectRaw('COALESCE(SUM(report.so_bai_da_lam), 0) AS total_submitted')
            ->selectRaw('COALESCE(ROUND(AVG(report.ti_le_hoan_thanh), 1), 0) AS avg_completion')
            ->first();

        $sortDirection = ($filters['sort_order'] ?? BaoCaoConstants::HOMEWORK_REPORT_SORT_LATEST)
            === BaoCaoConstants::HOMEWORK_REPORT_SORT_OLDEST ? 'asc' : 'desc';
        $rows = DB::query()->fromSub($base, 'report')
            ->select($this->summaryRowColumns())
            ->orderByRaw('report.last_submitted_at IS NULL')
            ->orderBy('report.last_submitted_at', $sortDirection)
            ->orderBy('report.enrolled_at', $sortDirection)
            ->orderBy('report.center_lhp_id')
            ->orderBy('report.masv')
            ->offset(($page - 1) * $pageLength)
            ->limit($pageLength)
            ->get();

        return [
            'rows' => new LengthAwarePaginator($rows, (int)$statsRow->total_rows, $pageLength, $page),
            'stats' => [
                'total_rows' => (int)$statsRow->total_rows,
                'total_required' => (int)$statsRow->total_required,
                'total_submitted' => (int)$statsRow->total_submitted,
                'avg_completion' => (float)$statsRow->avg_completion,
            ],
        ];
    }

    /**
     * Get all filtered homework summary rows for export.
     *
     * @param array $filters
     * @param array $assignments
     * @param array $classIds
     *
     * @return Collection
     */
    public function getExportRows(array $filters, array $assignments, array $classIds): Collection
    {
        if (empty($assignments) || empty($classIds)) {
            return collect();
        }

        $sortDirection = ($filters['sort_order'] ?? BaoCaoConstants::HOMEWORK_REPORT_SORT_LATEST)
            === BaoCaoConstants::HOMEWORK_REPORT_SORT_OLDEST ? 'asc' : 'desc';

        return DB::query()->fromSub($this->buildSummaryQuery($filters, $assignments, $classIds), 'report')
            ->select($this->summaryRowColumns())
            ->orderByRaw('report.last_submitted_at IS NULL')
            ->orderBy('report.last_submitted_at', $sortDirection)
            ->orderBy('report.enrolled_at', $sortDirection)
            ->orderBy('report.center_lhp_id')
            ->orderBy('report.masv')
            ->get();
    }

    /**
     * Build an empty result when no assignments exist or loading fails.
     *
     * @param array $filters
     *
     * @return array
     */
    public function emptySummary(array $filters): array
    {
        return [
            'rows' => new LengthAwarePaginator([], 0, (int)($filters['page_length'] ?? 10), (int)($filters['page'] ?? 1)),
            'stats' => $this->emptyStats(),
        ];
    }

    /**
     * Find an active student enrollment for the report detail.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return object|null
     */
    public function getStudentContext(string $masv, int $classId): ?object
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->leftJoin('table_sinhvien AS student', DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('student.masv COLLATE utf8mb4_unicode_ci'))
            ->where('enrollment.masv', $masv)
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->select('enrollment.masv', 'enrollment.center_lhp_id', 'class.ten_lop', 'student.email')
            ->selectRaw("TRIM(CONCAT(COALESCE(student.hodem, ''), ' ', COALESCE(student.ten, ''))) AS ho_ten")
            ->first();
    }

    /**
     * Load homework detail only for the selected student and class.
     *
     * @param string $masv
     * @param int $classId
     * @param array $assignments
     *
     * @return Collection
     */
    public function getDetailRows(string $masv, int $classId, array $assignments): Collection
    {
        if (empty($assignments)) {
            return collect();
        }

        $homeworkIds = array_values(array_unique(array_column($assignments, 'homework_id')));
        $latest = $this->buildLatestSubmissionQuery([$classId], $homeworkIds, $assignments, $masv);

        return DB::query()->fromSub($this->buildAssignmentQuery($assignments), 'assignment')
            ->join('table_center_bai_tap AS homework', 'homework.id', '=', 'assignment.homework_id')
            ->leftJoinSub($latest, 'latest', function ($join): void {
                $join->on('latest.bai_tap_id', '=', 'assignment.homework_id')
                    ->on('latest.center_lhp_id', '=', 'assignment.center_lhp_id');
            })
            ->leftJoin('table_center_bai_tap_nop AS submission', 'submission.id', '=', 'latest.id')
            ->where('assignment.center_lhp_id', $classId)
            ->select(
                'homework.id', 'homework.ten', 'homework.han_nop', 'homework.total_score',
                'submission.id AS submission_id', 'submission.ngay_nop', 'submission.ngay_cham',
                'submission.nhan_xet', 'submission.grading_status', 'submission.max_score'
            )
            ->selectRaw('COALESCE(submission.final_score, submission.peer_final_score, submission.diem) AS diem')
            ->orderBy('homework.han_nop')
            ->orderBy('homework.id')
            ->get();
    }

    /**
     * Build one grouped student-class query for rows and statistics.
     *
     * @param array $filters
     * @param array $assignments
     * @param array $classIds
     *
     * @return Builder
     */
    private function buildSummaryQuery(array $filters, array $assignments, array $classIds): Builder
    {
        $enrollments = DB::table('table_center_sv_lophocphan')
            ->where('trang_thai', 0)
            ->whereIn('center_lhp_id', $classIds)
            ->select('masv', 'center_lhp_id')
            ->selectRaw('MAX(created_at) AS enrolled_at')
            ->groupBy('masv', 'center_lhp_id');
        $homeworkIds = array_values(array_unique(array_column($assignments, 'homework_id')));
        $latest = $this->buildLatestSubmissionQuery($classIds, $homeworkIds, $assignments);
        $score = 'COALESCE(submission.final_score, submission.peer_final_score, submission.diem)';
        $maximum = 'COALESCE(NULLIF(submission.max_score, 0), NULLIF(homework.total_score, 0), 10)';

        $query = DB::query()->fromSub($enrollments, 'enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->joinSub($this->buildAssignmentQuery($assignments), 'assignment', 'assignment.center_lhp_id', '=', 'enrollment.center_lhp_id')
            ->join('table_center_bai_tap AS homework', 'homework.id', '=', 'assignment.homework_id')
            ->leftJoin('table_sinhvien AS student', DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('student.masv COLLATE utf8mb4_unicode_ci'))
            ->leftJoinSub($latest, 'latest', function ($join): void {
                $join->on('latest.masv', '=', 'enrollment.masv')
                    ->on('latest.center_lhp_id', '=', 'enrollment.center_lhp_id')
                    ->on('latest.bai_tap_id', '=', 'assignment.homework_id');
            })
            ->leftJoin('table_center_bai_tap_nop AS submission', 'submission.id', '=', 'latest.id')
            ->whereNull('class.deleted_at')
            ->select('enrollment.masv', 'enrollment.center_lhp_id', 'enrollment.enrolled_at')
            ->selectRaw("MAX(TRIM(CONCAT(COALESCE(student.hodem, ''), ' ', COALESCE(student.ten, '')))) AS ho_ten")
            ->selectRaw('MAX(student.email) AS email, MAX(class.ten_lop) AS ten_lop, MAX(class.ma_lop) AS ma_lop')
            ->selectRaw('COUNT(assignment.homework_id) AS so_bai_phai_lam')
            ->selectRaw('COUNT(submission.id) AS so_bai_da_lam')
            ->selectRaw("COUNT(CASE WHEN {$score} IS NOT NULL THEN 1 END) AS so_bai_da_cham")
            ->selectRaw('ROUND(COUNT(submission.id) * 100.0 / NULLIF(COUNT(assignment.homework_id), 0), 1) AS ti_le_hoan_thanh')
            ->selectRaw("ROUND(AVG(CASE WHEN {$score} IS NOT NULL THEN {$score} * 100.0 / {$maximum} END), 1) AS diem_trung_binh_percent")
            ->selectRaw('MAX(submission.ngay_nop) AS last_submitted_at')
            ->groupBy('enrollment.masv', 'enrollment.center_lhp_id', 'enrollment.enrolled_at');

        if (!empty($filters['lhp_id'])) {
            $query->where('enrollment.center_lhp_id', (int)$filters['lhp_id']);
        }

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $query->where(function (Builder $where) use ($search): void {
                $where->where('enrollment.masv', 'LIKE', $search)
                    ->orWhere('student.email', 'LIKE', $search)
                    ->orWhereRaw("CONCAT(COALESCE(student.hodem, ''), ' ', COALESCE(student.ten, '')) LIKE ?", [$search]);
            });
        }

        return $query;
    }

    /**
     * Build a distinct class-homework assignment relation.
     *
     * @param array $assignments
     *
     * @return Builder
     */
    private function buildAssignmentQuery(array $assignments): Builder
    {
        $pairs = array_map(fn (array $assignment): array => [
            'center_lhp_id' => (int)$assignment['center_lhp_id'],
            'homework_id' => (int)$assignment['homework_id'],
        ], $assignments);

        return DB::query()->fromRaw(
            "JSON_TABLE(?, '$[*]' COLUMNS (center_lhp_id BIGINT PATH '$.center_lhp_id', homework_id BIGINT PATH '$.homework_id')) AS homework_assignments",
            [json_encode($pairs, JSON_THROW_ON_ERROR)]
        )->select('center_lhp_id', 'homework_id');
    }

    /**
     * Select the latest non-draft attempt for each class, student and homework.
     *
     * @param array $classIds
     * @param array $homeworkIds
     * @param array $assignments
     * @param string|null $masv
     *
     * @return Builder
     */
    private function buildLatestSubmissionQuery(array $classIds, array $homeworkIds, array $assignments, ?string $masv = null): Builder
    {
        // A legacy submission without a class can be attributed only if its assignment has one active class context.
        $legacyContext = DB::table('table_center_sv_lophocphan AS active_enrollment')
            ->joinSub($this->buildAssignmentQuery($assignments), 'assigned_homework', 'assigned_homework.center_lhp_id', '=', 'active_enrollment.center_lhp_id')
            ->where('active_enrollment.trang_thai', 0)
            ->select('active_enrollment.masv', 'assigned_homework.homework_id')
            ->selectRaw('MIN(active_enrollment.center_lhp_id) AS center_lhp_id')
            ->groupBy('active_enrollment.masv', 'assigned_homework.homework_id')
            ->havingRaw('COUNT(DISTINCT active_enrollment.center_lhp_id) = 1');

        $query = DB::table('table_center_bai_tap_nop AS attempt')
            ->leftJoinSub($legacyContext, 'legacy_context', function ($join): void {
                $join->on('legacy_context.masv', '=', 'attempt.masv')
                    ->on('legacy_context.homework_id', '=', 'attempt.bai_tap_id');
            })
            ->whereIn('attempt.bai_tap_id', $homeworkIds)
            ->whereIn(DB::raw('COALESCE(attempt.center_lhp_id, legacy_context.center_lhp_id)'), $classIds)
            ->where(function (Builder $where): void {
                $where->whereNull('attempt.submit_status')->orWhere('attempt.submit_status', '<>', BaoCaoConstants::HOMEWORK_REPORT_DRAFT_STATUS);
            })
            ->select('attempt.masv', 'attempt.bai_tap_id')
            ->selectRaw('COALESCE(attempt.center_lhp_id, legacy_context.center_lhp_id) AS center_lhp_id')
            ->selectRaw('MAX(attempt.id) AS id')
            ->groupBy('attempt.masv', 'attempt.bai_tap_id', DB::raw('COALESCE(attempt.center_lhp_id, legacy_context.center_lhp_id)'));

        if (null !== $masv) {
            $query->where('attempt.masv', $masv);
        }

        return $query;
    }

    /**
     * Return zeroed report statistics.
     *
     * @return array
     */
    private function emptyStats(): array
    {
        return ['total_rows' => 0, 'total_required' => 0, 'total_submitted' => 0, 'avg_completion' => 0];
    }

    /**
     * Extract program identifiers from scalar or JSON values.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function extractProgramIds(mixed $value): array
    {
        if (is_numeric($value)) {
            return [(int)$value];
        }

        $decoded = json_decode((string)$value, true);

        if (!is_array($decoded)) {
            return [];
        }

        $ids = [];

        foreach ($decoded as $item) {
            $id = is_array($item) ? ($item['id'] ?? null) : $item;

            if (is_numeric($id)) {
                $ids[] = (int)$id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Get selected columns shared by paginated and exported rows.
     *
     * @return array
     */
    private function summaryRowColumns(): array
    {
        return [
            'report.masv', 'report.center_lhp_id', 'report.enrolled_at',
            'report.ho_ten', 'report.email', 'report.ten_lop', 'report.ma_lop',
            'report.so_bai_phai_lam', 'report.so_bai_da_lam', 'report.so_bai_da_cham',
            'report.ti_le_hoan_thanh', 'report.diem_trung_binh_percent', 'report.last_submitted_at',
        ];
    }
}

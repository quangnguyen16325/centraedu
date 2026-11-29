<?php

namespace App\Repository\Center;

use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\EntranceTestResultConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class EntranceTestResultRepository
{
    /**
     * Find an entrance test attempt with its test configuration.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    public function findAttemptById(int $attemptId): ?object
    {
        return DB::table('table_center_kiemtra_dauvao_attempt AS attempt')
            ->leftJoin('table_center_kiemtra_dauvao AS test', 'attempt.test_id', '=', 'test.id')
            ->where('attempt.id', $attemptId)
            ->select([
                'attempt.*',
                'test.title AS test_title',
                'test.token AS test_token',
                'test.pass_score AS test_pass_score',
            ])
            ->first();
    }

    /**
     * Paginate entrance test attempts.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $hasEnhanced = $this->hasEnhancedAttemptColumns();
        $dateColumn = $hasEnhanced ? 'attempt.submitted_at' : 'attempt.finished_at';

        return $this->buildResultQuery($filters)
            ->orderByDesc(DB::raw("COALESCE({$dateColumn}, attempt.created_at)"))
            ->orderByDesc('attempt.id')
            ->paginate(CenterExamResultConstants::LIST_PER_PAGE)
            ->withQueryString();
    }

    /**
     * Get aggregate statistics for the filtered result set.
     *
     * @param array $filters
     *
     * @return object
     */
    public function getStats(array $filters): object
    {
        $hasEnhanced = $this->hasEnhancedAttemptColumns();

        if ($hasEnhanced) {
            $hasStudentCol = Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student');
            $studentRaw = $hasStudentCol ? 'SUM(CASE WHEN attempt.is_student = 1 THEN 1 ELSE 0 END)' : '0';
            $guestRaw = $hasStudentCol ? 'SUM(CASE WHEN attempt.is_student = 0 OR attempt.is_student IS NULL THEN 1 ELSE 0 END)' : 'COUNT(*)';

            return $this->buildBaseQuery($filters)
                ->selectRaw('COUNT(*) AS total_attempts')
                ->selectRaw("COUNT(DISTINCT COALESCE(NULLIF(attempt.email, ''), attempt.masv, attempt.id)) AS total_candidates")
                ->selectRaw("{$studentRaw} AS total_students")
                ->selectRaw("{$guestRaw} AS total_guests")
                ->selectRaw('SUM(CASE WHEN attempt.is_passed = 1 THEN 1 ELSE 0 END) AS total_passed')
                ->selectRaw('SUM(CASE WHEN attempt.is_passed = 0 THEN 1 ELSE 0 END) AS total_failed')
                ->first();
        }

        return $this->buildBaseQuery($filters)
            ->selectRaw('COUNT(*) AS total_attempts')
            ->selectRaw('COUNT(DISTINCT COALESCE(attempt.masv, attempt.id)) AS total_candidates')
            ->selectRaw('0 AS total_students')
            ->selectRaw('COUNT(*) AS total_guests')
            ->selectRaw('SUM(CASE WHEN attempt.score >= 50 THEN 1 ELSE 0 END) AS total_passed')
            ->selectRaw('SUM(CASE WHEN attempt.score < 50 THEN 1 ELSE 0 END) AS total_failed')
            ->first();
    }

    /**
     * Get placement test dropdown options.
     *
     * @return Collection
     */
    public function getTestOptions(): Collection
    {
        try {
            if (!Schema::hasTable('table_center_kiemtra_dauvao')) {
                return collect();
            }

            return DB::table('table_center_kiemtra_dauvao')
                ->select('id', 'title')
                ->orderBy('title')
                ->get();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Get linked exam options.
     *
     * @return Collection
     */
    public function getExamOptions(): Collection
    {
        try {
            if (!Schema::hasTable(CenterExamResultConstants::EXAM_TABLE)) {
                return collect();
            }

            return DB::table(CenterExamResultConstants::EXAM_TABLE)
                ->where('exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST)
                ->select('id', 'title')
                ->orderBy('title')
                ->get();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Build the export query.
     *
     * @param array $filters
     * @param string $exportType
     *
     * @return Builder
     */
    public function getExportQuery(array $filters, string $exportType): Builder
    {
        if (EntranceTestResultConstants::EXPORT_NEW_CONTACTS === $exportType) {
            return $this->buildNewContactExportQuery($filters);
        }

        $hasEnhanced = $this->hasEnhancedAttemptColumns();
        $dateColumn = $hasEnhanced ? 'attempt.submitted_at' : 'attempt.finished_at';

        return $this->buildResultQuery($filters)
            ->orderByDesc(DB::raw("COALESCE({$dateColumn}, attempt.created_at)"))
            ->orderByDesc('attempt.id');
    }

    /**
     * Check whether an exam belongs to the entrance test source.
     *
     * @param int $examId
     *
     * @return bool
     */
    public function isEntranceTest(int $examId): bool
    {
        try {
            if (!Schema::hasTable(CenterExamResultConstants::EXAM_TABLE)) {
                return false;
            }

            return DB::table(CenterExamResultConstants::EXAM_TABLE)
                ->where('id', $examId)
                ->where('exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST)
                ->exists();
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Build the result query with display fields.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildResultQuery(array $filters): Builder
    {
        $hasEnhanced = $this->hasEnhancedAttemptColumns();
        $hasSinhVien = false;
        $hasStudentColumn = false;

        try {
            $hasSinhVien = Schema::hasTable('table_sinhvien');
            $hasStudentColumn = Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student');
        } catch (Throwable) {
            $hasSinhVien = false;
            $hasStudentColumn = false;
        }

        if ($hasEnhanced) {
            $isStudentSql = 'CASE WHEN ' . ($hasStudentColumn ? 'attempt.is_student = 1 OR ' : '')
                . "(attempt.masv IS NOT NULL AND attempt.masv != '' AND attempt.masv NOT LIKE 'HV_%')"
                . ($hasSinhVien ? " OR EXISTS (SELECT 1 FROM table_sinhvien sv WHERE sv.email = attempt.email AND sv.email != '')" : '')
                . ' THEN 1 ELSE 0 END';

            return $this->buildBaseQuery($filters)->select([
                'attempt.id AS attempt_id',
                'attempt.test_id',
                'attempt.exam_id',
                'attempt.exam_attempt_id',
                'attempt.masv',
                DB::raw("COALESCE(NULLIF(attempt.ho_ten, ''), attempt.masv, 'Thí sinh') AS candidate_name"),
                DB::raw("COALESCE(attempt.email, '') AS candidate_email"),
                DB::raw("COALESCE(attempt.phone, '') AS candidate_phone"),
                DB::raw("{$isStudentSql} AS is_student"),
                'attempt.score',
                'exam.total_score AS exam_total_score',
                DB::raw('COALESCE(attempt.max_score, exam.total_score, 100) AS max_score'),
                'attempt.correct_count',
                'attempt.total_questions',
                'attempt.is_passed',
                'attempt.status',
                'attempt.started_at',
                DB::raw('COALESCE(attempt.submitted_at, attempt.finished_at, attempt.created_at) AS submitted_at'),
                'attempt.created_at',
                DB::raw("COALESCE(NULLIF(test.title, ''), exam.title, 'Bài kiểm tra đầu vào') AS test_title"),
                DB::raw("COALESCE(NULLIF(exam.title, ''), test.title, 'Đề thi') AS exam_title"),
            ]);
        }

        $fallbackStudentSql = $hasSinhVien
            ? "CASE WHEN student.id IS NOT NULL OR (attempt.masv IS NOT NULL AND attempt.masv != '' AND attempt.masv NOT LIKE 'HV_%') THEN 1 ELSE 0 END"
            : '0';

        return $this->buildBaseQuery($filters)->select([
            'attempt.id AS attempt_id',
            'attempt.test_id',
            DB::raw('NULL AS exam_id'),
            DB::raw('NULL AS exam_attempt_id'),
            'attempt.masv',
            DB::raw("COALESCE(student.ten, attempt.masv, 'Thí sinh') AS candidate_name"),
            DB::raw("COALESCE(student.email, '') AS candidate_email"),
            DB::raw("COALESCE(student.dienthoai, '') AS candidate_phone"),
            DB::raw("{$fallbackStudentSql} AS is_student"),
            'attempt.score',
            DB::raw('100 AS max_score'),
            DB::raw('0 AS correct_count'),
            DB::raw('0 AS total_questions'),
            DB::raw('CASE WHEN attempt.score >= 50 THEN 1 ELSE 0 END AS is_passed'),
            DB::raw("'completed' AS status"),
            'attempt.started_at',
            DB::raw('COALESCE(attempt.finished_at, attempt.created_at) AS submitted_at'),
            'attempt.created_at',
            DB::raw("COALESCE(NULLIF(test.title, ''), 'Bài kiểm tra đầu vào') AS test_title"),
            DB::raw("COALESCE(NULLIF(test.title, ''), 'Đề thi') AS exam_title"),
        ]);
    }

    /**
     * Build the filtered base query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildBaseQuery(array $filters): Builder
    {
        $hasEnhanced = $this->hasEnhancedAttemptColumns();

        $query = DB::table('table_center_kiemtra_dauvao_attempt AS attempt')
            ->leftJoin('table_center_kiemtra_dauvao AS test', 'attempt.test_id', '=', 'test.id');

        if ($hasEnhanced) {
            $query->leftJoin('table_center_exam AS exam', DB::raw('COALESCE(test.exam_id, attempt.exam_id)'), '=', 'exam.id')
                ->where(function (Builder $q): void {
                    $q->whereNull('attempt.status')
                        ->orWhere('attempt.status', '!=', 'in_progress');
                });
        } else {
            $query->leftJoin(
                'table_sinhvien AS student',
                DB::raw('attempt.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('student.masv COLLATE utf8mb4_unicode_ci')
            );
        }

        if (!empty($filters['search'])) {
            $keyword = '%' . trim((string)$filters['search']) . '%';
            $query->where(function (Builder $searchQuery) use ($keyword, $hasEnhanced): void {
                if ($hasEnhanced) {
                    $searchQuery
                        ->where('attempt.ho_ten', 'LIKE', $keyword)
                        ->orWhere('attempt.email', 'LIKE', $keyword)
                        ->orWhere('attempt.phone', 'LIKE', $keyword)
                        ->orWhere('attempt.masv', 'LIKE', $keyword)
                        ->orWhere('test.title', 'LIKE', $keyword)
                        ->orWhere('exam.title', 'LIKE', $keyword);
                } else {
                    $searchQuery
                        ->where('attempt.masv', 'LIKE', $keyword)
                        ->orWhere('student.ten', 'LIKE', $keyword)
                        ->orWhere('test.title', 'LIKE', $keyword);
                }
            });
        }

        if (!empty($filters['test_id'])) {
            $query->where('attempt.test_id', (int)$filters['test_id']);
        }

        if ($hasEnhanced && !empty($filters['exam_id'])) {
            $query->where('attempt.exam_id', (int)$filters['exam_id']);
        }

        if (!empty($filters['status'])) {
            if (in_array($filters['status'], ['student', 'guest'], true)) {
                $hasStudentCol = $hasEnhanced
                    && Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                    && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student');

                if ($hasStudentCol) {
                    if ('student' === $filters['status']) {
                        $query->where('attempt.is_student', 1);
                    } else {
                        $query->where(static function ($q): void {
                            $q->where('attempt.is_student', 0)->orWhereNull('attempt.is_student');
                        });
                    }
                }
            } elseif (in_array($filters['status'], ['passed', 'failed'], true)) {
                if ($hasEnhanced) {
                    $query->where('attempt.is_passed', 'passed' === $filters['status'] ? 1 : 0);
                } else {
                    $query->where('attempt.score', 'passed' === $filters['status'] ? '>=' : '<', 50);
                }
            }
        }

        $dateColumn = $hasEnhanced ? 'attempt.submitted_at' : 'attempt.finished_at';

        if (!empty($filters['date_from'])) {
            $query->whereDate(DB::raw("COALESCE({$dateColumn}, attempt.created_at)"), '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate(DB::raw("COALESCE({$dateColumn}, attempt.created_at)"), '<=', $filters['date_to']);
        }

        return $query;
    }

    /**
     * Build the deduplicated new-contact export query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildNewContactExportQuery(array $filters): Builder
    {
        $hasEnhanced = $this->hasEnhancedAttemptColumns();
        $dateColumn = $hasEnhanced ? 'attempt.submitted_at' : 'attempt.finished_at';

        $query = $this->buildResultQuery($filters);

        if ($hasEnhanced) {
            $query->whereNotNull('attempt.email')
                ->where('attempt.email', '!=', '');
        }

        return $query
            ->orderByDesc(DB::raw("COALESCE({$dateColumn}, attempt.created_at)"))
            ->orderByDesc('attempt.id');
    }

    /**
     * Check if enhanced attempt columns exist in the database table.
     *
     * @return bool
     */
    private function hasEnhancedAttemptColumns(): bool
    {
        static $hasColumns = null;

        if (null !== $hasColumns) {
            return $hasColumns;
        }

        try {
            $hasColumns = Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_passed');
        } catch (Throwable) {
            $hasColumns = false;
        }

        return (bool)$hasColumns;
    }
}

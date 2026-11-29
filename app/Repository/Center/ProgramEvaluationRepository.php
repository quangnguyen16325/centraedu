<?php

namespace App\Repository\Center;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\SessionEvaluationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProgramEvaluationRepository
{
    /**
     * Find one training program.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function findProgram(int $programId): ?object
    {
        return DB::table('table_center_program')
            ->where('id', $programId)
            ->whereNull('deleted_at')
            ->first(['id', 'ten', 'ma']);
    }

    /**
     * Find one course.
     *
     * @param int $courseId
     *
     * @return object|null
     */
    public function findCourse(int $courseId): ?object
    {
        return DB::table('table_center_khoa_hoc')
            ->where('id', $courseId)
            ->first(['id', 'ten', 'ma_khoa_hoc']);
    }

    /**
     * Get published student evaluations for a program.
     *
     * @param int $programId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getProgramEvaluations(int $programId, int $perPage): LengthAwarePaginator
    {
        return $this->studentEvaluationQuery()
            ->where('class.program_id', $programId)
            ->orderByDesc('evaluation.created_at')
            ->orderByDesc('evaluation.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get published student evaluations for a course.
     *
     * @param int $courseId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getCourseEvaluations(int $courseId, int $perPage): LengthAwarePaginator
    {
        return $this->studentEvaluationQuery()
            ->where('class.khoa_hoc_id', $courseId)
            ->orderByDesc('evaluation.created_at')
            ->orderByDesc('evaluation.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get courses with aggregated student evaluation stats.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getCoursesWithRatingStats(array $filters, int $perPage): LengthAwarePaginator
    {
        $scoreSql = $this->normalizedEvaluationScoreSql('dg.diem_so');
        $query = DB::table('table_center_khoa_hoc AS course')
            ->leftJoin('table_center_lophocphan AS class', function ($join): void {
                $join->on('class.khoa_hoc_id', '=', 'course.id')
                    ->whereNull('class.deleted_at');
            })
            ->leftJoin('table_center_danh_gia AS dg', function ($join): void {
                $join->on('dg.center_lhp_id', '=', 'class.id')
                    ->where('dg.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT);
                $this->applyPublishedEvaluationFilter($join, 'dg');
            })
            ->select(
                'course.id',
                'course.ten',
                'course.ma_khoa_hoc',
                DB::raw('ROUND(AVG(' . $scoreSql . '), 1) AS avg_diem'),
                DB::raw('COUNT(dg.id) AS so_dg'),
                DB::raw('COUNT(DISTINCT CASE WHEN dg.id IS NOT NULL THEN class.id END) AS class_count'),
                DB::raw('MAX(dg.created_at) AS latest_evaluation_at')
            )
            ->groupBy('course.id', 'course.ten', 'course.ma_khoa_hoc')
            ->orderBy('course.ten');

        if (!empty($filters['keyword'])) {
            $keyword = trim((string)$filters['keyword']);
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('course.ten', 'like', '%' . $keyword . '%')
                    ->orWhere('course.ma_khoa_hoc', 'like', '%' . $keyword . '%');
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get summary stats for one program.
     *
     * @param int $programId
     *
     * @return object
     */
    public function getProgramEvaluationSummary(int $programId): object
    {
        return $this->evaluationSummaryQuery()
            ->where('class.program_id', $programId)
            ->first();
    }

    /**
     * Get summary stats for one course.
     *
     * @param int $courseId
     *
     * @return object
     */
    public function getCourseEvaluationSummary(int $courseId): object
    {
        return $this->evaluationSummaryQuery()
            ->where('class.khoa_hoc_id', $courseId)
            ->first();
    }

    /**
     * Get overall course evaluation stats for the index cards.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getCourseRatingStats(array $filters = []): array
    {
        $query = DB::table('table_center_danh_gia AS dg')
            ->join('table_center_lophocphan AS class', 'dg.center_lhp_id', '=', 'class.id')
            ->join('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->where('dg.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereNull('class.deleted_at');
        $this->applyPublishedEvaluationFilter($query, 'dg');

        if (!empty($filters['keyword'])) {
            $keyword = trim((string)$filters['keyword']);
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('course.ten', 'like', '%' . $keyword . '%')
                    ->orWhere('course.ma_khoa_hoc', 'like', '%' . $keyword . '%');
            });
        }

        $avgRating = (clone $query)->avg(DB::raw($this->normalizedEvaluationScoreSql('dg.diem_so')));
        $totalReviews = (clone $query)->count('dg.id');

        return [
            'avg_score' => null !== $avgRating ? (float)$avgRating : null,
            'total_reviews' => $totalReviews,
        ];
    }

    /**
     * Build student lookup query by masv or email identifiers.
     *
     * @param Collection $identifiers
     *
     * @return Builder
     */
    public function studentsByEvaluationIdentifiersQuery(Collection $identifiers): Builder
    {
        $identifiers = $identifiers
            ->filter()
            ->map(fn ($identifier): string => trim((string)$identifier))
            ->unique()
            ->values();

        $query = DB::table('table_sinhvien')->select(['masv', 'email', 'hodem', 'ten']);

        if ($identifiers->isEmpty()) {
            return $query->whereRaw('0 = 1');
        }

        return $query->where(function (Builder $builder) use ($identifiers): void {
            $builder->whereIn('masv', $identifiers->all())
                ->orWhereIn('email', $identifiers->all());
        });
    }

    /**
     * Build a summary query for one catalog entity.
     *
     * @return Builder
     */
    private function evaluationSummaryQuery(): Builder
    {
        $scoreSql = $this->normalizedEvaluationScoreSql('evaluation.diem_so');

        $query = DB::table('table_center_danh_gia AS evaluation')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'evaluation.center_lhp_id')
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereNull('class.deleted_at');
        $this->applyPublishedEvaluationFilter($query, 'evaluation');

        return $query
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw('ROUND(AVG(' . $scoreSql . '), 1) AS average_score')
            ->selectRaw('COUNT(DISTINCT evaluation.center_lhp_id) AS class_count')
            ->selectRaw('COUNT(DISTINCT class.khoa_hoc_id) AS course_count')
            ->selectRaw('COUNT(DISTINCT class.program_id) AS program_count');
    }

    /**
     * Build the shared student evaluation select query.
     *
     * @return Builder
     */
    private function studentEvaluationQuery(): Builder
    {
        $query = DB::table('table_center_danh_gia AS evaluation')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'evaluation.center_lhp_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_program AS program', 'program.id', '=', 'class.program_id')
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereNull('class.deleted_at');
        $this->applyPublishedEvaluationFilter($query, 'evaluation');

        return $query
            ->select(
                'evaluation.id',
                'evaluation.email_or_masv',
                'evaluation.diem_so',
                'evaluation.nhan_xet',
                'evaluation.gop_y',
                'evaluation.created_at',
                'evaluation.center_lhp_id',
                'class.ten_lop',
                'class.ma_lop',
                'course.id AS course_id',
                'course.ten AS course_name',
                'program.id AS program_id',
                'program.ten AS program_name'
            );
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
     * Build SQL that normalizes legacy ratings to five stars.
     *
     * @param string $column
     *
     * @return string
     */
    private function normalizedEvaluationScoreSql(string $column): string
    {
        $legacyMax = CenterClassEvaluationConstants::LEGACY_SCORE_MAX;
        $scoreMax = CenterClassEvaluationConstants::SCORE_MAX;
        $scoreMin = CenterClassEvaluationConstants::SCORE_MIN;

        return "CASE WHEN {$column} > {$legacyMax} THEN {$scoreMax} "
            . "WHEN {$column} > {$scoreMax} THEN {$column} / 2.0 "
            . "WHEN {$column} < {$scoreMin} THEN {$scoreMin} ELSE {$column} END";
    }
}

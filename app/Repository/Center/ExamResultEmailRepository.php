<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExamResultEmailRepository
{
    /**
     * Get exam attempts for the admin result list.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getAdminResultAttempts(array $filters = []): LengthAwarePaginator
    {
        $query = $this->adminResultQuery($filters);
        $this->applyAdminResultSort($query, $filters);

        if (array_key_exists('resolved_status_ids', $filters)) {
            $query->whereIntegerInRaw('ea.id', $filters['resolved_status_ids']);
        }

        return $query->paginate(CenterExamResultConstants::LIST_PER_PAGE)->withQueryString();
    }

    /**
     * Count attempts per student and exam.
     *
     * @param array $studentIds
     * @param array $examIds
     *
     * @return array
     */
    public function countStudentExamAttempts(array $studentIds, array $examIds): array
    {
        if (empty($studentIds) || empty($examIds)) {
            return [];
        }

        return DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
            ->whereIn('masv', $studentIds)
            ->whereIn('exam_id', $examIds)
            ->groupBy('masv', 'exam_id')
            ->select('masv', 'exam_id', DB::raw('COUNT(*) AS total'))
            ->get()
            ->mapWithKeys(fn (object $row): array => [$row->masv . '|' . $row->exam_id => (int)$row->total])
            ->all();
    }

    /**
     * Stream scoped candidates before applying evaluated result filters.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function streamAdminResultAttempts(array $filters): LazyCollection
    {
        return $this->adminResultQuery($filters)->lazyById(100, 'ea.id', 'id');
    }

    /**
     * Get class options for exam result filter.
     *
     * @param string $participantType
     *
     * @return Collection
     */
    public function getClassFilterOptions(string $participantType = CenterLeadConstants::PARTICIPANT_TYPE_STUDENT): Collection
    {
        $classIds = DB::table(CenterExamResultConstants::EXAM_TABLE . ' AS e')
            ->join(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea', 'ea.exam_id', '=', 'e.id')
            ->whereNotNull('e.center_lhp_id')
            ->select('e.center_lhp_id');
        $this->applyParticipantScope($classIds, $participantType);
        $globalClassIds = DB::table(CenterExamResultConstants::EXAM_TABLE . ' AS e')
            ->join(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea', 'ea.exam_id', '=', 'e.id')
            ->join(CenterExamResultConstants::ENROLLMENT_TABLE . ' AS enrollment', function ($join): void {
                $join->on(
                    DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('ea.masv COLLATE utf8mb4_unicode_ci')
                );
            })
            ->whereNull('e.center_lhp_id')
            ->where('enrollment.trang_thai', 0)
            ->select('enrollment.center_lhp_id');
        $this->applyParticipantScope($globalClassIds, $participantType);
        $classIds->union($globalClassIds);

        return DB::table(CenterExamResultConstants::CLASS_TABLE . ' AS class')
            ->whereNull('class.deleted_at')
            ->whereIn('class.id', $classIds)
            ->distinct()
            ->orderBy('class.ten_lop')
            ->get(CenterExamResultConstants::CLASS_OPTION_COLUMNS);
    }

    /**
     * Check whether one attempt belongs to a result scope.
     *
     * @param int $attemptId
     * @param string $participantType
     *
     * @return bool
     */
    public function existsInParticipantScope(int $attemptId, string $participantType): bool
    {
        return $this->participantScopeQuery($participantType)->where('ea.id', $attemptId)->exists();
    }

    /**
     * Build a participant-scoped attempt identifier query.
     *
     * @param string $participantType
     *
     * @return Builder
     */
    public function participantScopeQuery(string $participantType): Builder
    {
        $query = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea')->select('ea.id');
        $this->applyParticipantScope($query, $participantType);

        return $query;
    }

    /**
     * Get one attempt with exam and participant data.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    public function getAttemptForEmail(int $attemptId): ?object
    {
        return DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea')
            ->leftJoin(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'ea.exam_id', '=', 'e.id')
            ->leftJoin(
                CenterExamResultConstants::STUDENT_TABLE . ' AS sv',
                DB::raw('ea.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoin(CenterExamResultConstants::LEAD_TABLE . ' AS lead', 'ea.lead_id', '=', 'lead.id')
            ->where('ea.id', $attemptId)
            ->select(
                'ea.id',
                'ea.exam_id',
                'ea.masv',
                'ea.score',
                'ea.status',
                'ea.grading_status',
                DB::raw($this->participantTypeExpression() . ' AS participant_type'),
                'ea.lead_id',
                'ea.submitted_at',
                'ea.started_at',
                'ea.created_at',
                'ea.result_email_sent',
                'ea.result_email_sent_at',
                'e.title',
                'e.exam_kind',
                'e.framework_code',
                'e.level_code',
                'e.pass_score',
                'e.total_score',
                'sv.hodem',
                'sv.ten AS ten_sv',
                'sv.email AS student_email',
                'lead.ho_ten AS lead_ho_ten',
                'lead.email AS lead_email'
            )
            ->first();
    }

    /**
     * Mark result email as sent.
     *
     * @param int $attemptId
     * @param CarbonInterface $sentAt
     *
     * @return void
     */
    public function markResultEmailSent(int $attemptId, CarbonInterface $sentAt): void
    {
        DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
            ->where('id', $attemptId)
            ->update([
                'result_email_sent' => true,
                'result_email_sent_at' => $sentAt,
                'updated_at' => now(),
            ]);
    }

    /**
     * Delete an exam attempt and its related question details.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function deleteAttempt(int $attemptId): void
    {
        DB::transaction(function () use ($attemptId) {
            DB::table('table_center_exam_attempt_question')->where('attempt_id', $attemptId)->delete();

            if (Schema::hasTable('table_center_exam_attempt_detail')) {
                DB::table('table_center_exam_attempt_detail')->where('attempt_id', $attemptId)->delete();
            }

            DB::table(CenterExamResultConstants::ATTEMPT_TABLE)->where('id', $attemptId)->delete();
        });
    }

    /**
     * Reserve one pending attempt for result email sending.
     *
     * @param int $attemptId
     * @param CarbonInterface $sentAt
     *
     * @return bool
     */
    public function reserveResultEmailSend(int $attemptId, CarbonInterface $sentAt): bool
    {
        return DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
                ->where('id', $attemptId)
                ->where(function ($query) {
                    $query->whereNull('result_email_sent')
                        ->orWhere('result_email_sent', false);
                })
                ->update([
                    'result_email_sent' => true,
                    'result_email_sent_at' => $sentAt,
                    'updated_at' => now(),
                ]) > 0;
    }

    /**
     * Clear result email tracking after a failed send.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function clearResultEmailSent(int $attemptId): void
    {
        DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
            ->where('id', $attemptId)
            ->update([
                'result_email_sent' => false,
                'result_email_sent_at' => null,
                'updated_at' => now(),
            ]);
    }

    /**
     * Restrict attempts using their original participant identity.
     *
     * @param Builder $query
     * @param string $participantType
     *
     * @return void
     */
    private function applyParticipantScope(Builder $query, string $participantType): void
    {
        $query->whereRaw($this->participantTypeExpression() . ' = ?', [$participantType]);
    }

    /**
     * Resolve legacy attempts without changing historical participant types.
     *
     * @return string
     */
    private function participantTypeExpression(): string
    {
        return "CASE WHEN (ea.participant_type = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST
            . "' OR (ea.participant_type IS NULL AND ea.lead_id IS NOT NULL)) THEN '"
            . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' ELSE '"
            . CenterLeadConstants::PARTICIPANT_TYPE_STUDENT . "' END";
    }

    /**
     * Apply filters to the admin result query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyAdminResultFilters(Builder $query, array $filters): void
    {
        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $query->where(function ($builder) use ($search) {
                $like = '%' . $search . '%';

                $builder->where('ea.masv', 'like', $like)
                    ->orWhere('e.title', 'like', $like)
                    ->orWhere('sv.email', 'like', $like)
                    ->orWhere('lead.email', 'like', $like)
                    ->orWhere('lead.ho_ten', 'like', $like)
                    ->orWhere('sv.hodem', 'like', $like)
                    ->orWhere('sv.ten', 'like', $like)
                    ->orWhereRaw(
                        "TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) LIKE ?",
                        [$like]
                    );
            });
        }

        if (!empty($filters['round_id'])) {
            $query->where('e.category_id', (int)$filters['round_id']);
        }

        if (($filters['exam_kind'] ?? '') !== '') {
            $query->where('e.exam_kind', $filters['exam_kind']);
        }

        if (!empty($filters['exclude_exam_kinds'])) {
            $excludedKinds = (array)$filters['exclude_exam_kinds'];
            $query->where(function ($builder) use ($excludedKinds) {
                $builder->whereNull('e.exam_kind')
                    ->orWhereNotIn('e.exam_kind', $excludedKinds);
            });
        }

        if (($filters[CenterExamResultConstants::FILTER_PARAM_CLASS] ?? null) !== null
            && '' !== $filters[CenterExamResultConstants::FILTER_PARAM_CLASS]
        ) {
            $classId = (int)$filters[CenterExamResultConstants::FILTER_PARAM_CLASS];

            $query->where(function ($builder) use ($classId) {
                $builder->where('e.center_lhp_id', $classId)
                    ->orWhere(function ($globalExamQuery) use ($classId) {
                        $globalExamQuery->whereNull('e.center_lhp_id')
                            ->whereExists(function ($enrollmentQuery) use ($classId) {
                                $enrollmentQuery->selectRaw('1')
                                    ->from(CenterExamResultConstants::ENROLLMENT_TABLE . ' AS enrollment')
                                    ->where('enrollment.center_lhp_id', $classId)
                                    ->where('enrollment.trang_thai', 0)
                                    ->whereRaw(
                                        'enrollment.masv COLLATE utf8mb4_unicode_ci = ea.masv COLLATE utf8mb4_unicode_ci'
                                    );
                            });
                    });
            });
        }

        $emailStatus = $filters['email_status'] ?? '';

        if (CenterExamResultConstants::EMAIL_STATUS_SENT === $emailStatus) {
            $query->where('ea.result_email_sent', true)
                ->whereNotNull('ea.result_email_sent_at');
        } elseif (CenterExamResultConstants::EMAIL_STATUS_PENDING === $emailStatus) {
            $query->where(function ($builder) {
                $builder->whereNull('ea.result_email_sent')
                    ->orWhere('ea.result_email_sent', false)
                    ->orWhereNull('ea.result_email_sent_at');
            });
        }

        $levelCode = strtoupper(trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_LEVEL_CODE] ?? '')));

        if ('' !== $levelCode) {
            $query->whereRaw('UPPER(e.level_code) = ?', [$levelCode]);
        }

        $siteCode = trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_SITE_CODE] ?? ''));

        if ('' !== $siteCode) {
            $query->where(function ($builder) use ($siteCode) {
                $builder->where('ea.site_code', $siteCode);

                if (config('center_brand.default_site') === $siteCode) {
                    $builder->orWhereNull('ea.site_code');
                }
            });
        }

        $from = trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_FROM] ?? ''));
        $to = trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_TO] ?? ''));
        $dateColumn = $this->resolveAttemptDateColumn($filters);

        if ('' !== $from) {
            $query->where($dateColumn, '>=', $from . ' 00:00:00');
        }

        if ('' !== $to) {
            $query->where($dateColumn, '<=', $to . ' 23:59:59');
        }
    }

    /**
     * Build the scoped result query with explicit grading context.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function adminResultQuery(array $filters): Builder
    {
        $query = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea')
            ->leftJoin(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'ea.exam_id', '=', 'e.id')
            ->leftJoin(
                CenterExamResultConstants::STUDENT_TABLE . ' AS sv',
                DB::raw('ea.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoin(CenterExamResultConstants::LEAD_TABLE . ' AS lead', 'ea.lead_id', '=', 'lead.id')
            ->leftJoin(
                CenterExamResultConstants::CLASS_TABLE . ' AS class',
                'e.center_lhp_id',
                '=',
                'class.id'
            )
            ->leftJoin(CenterExamResultConstants::COURSE_TABLE . ' AS course', 'class.khoa_hoc_id', '=', 'course.id')
            ->leftJoin(CenterExamResultConstants::PROGRAM_TABLE . ' AS program', 'class.program_id', '=', 'program.id')
            ->select(CenterExamResultConstants::ATTEMPT_LIST_COLUMNS);

        $this->applyParticipantScope($query, $filters['participant_type'] ?? CenterLeadConstants::PARTICIPANT_TYPE_STUDENT);
        $this->applyAdminResultFilters($query, $filters);

        return $query;
    }

    /**
     * Apply sort for admin result list.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyAdminResultSort(Builder $query, array $filters): void
    {
        $sort = $filters[CenterExamResultConstants::FILTER_PARAM_SORT]
            ?? CenterExamResultConstants::DEFAULT_SORT;
        $dateColumn = $this->resolveAttemptDateColumn($filters);

        if (in_array($sort, [CenterExamResultConstants::SORT_SCORE_DESC, CenterExamResultConstants::SORT_SCORE_ASC], true)) {
            $direction = CenterExamResultConstants::SORT_SCORE_ASC === $sort ? 'ASC' : 'DESC';
            $submittedStatuses = BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES;
            $placeholders = implode(',', array_fill(0, count($submittedStatuses), '?'));
            $query->orderByRaw(
                "CASE WHEN ea.status IN ({$placeholders}) THEN 0 ELSE 1 END",
                $submittedStatuses
            )->orderByRaw(
                'ROUND(CASE WHEN ea.mc_score_earned IS NOT NULL OR ea.essay_score_earned IS NOT NULL '
                . 'THEN GREATEST(0, COALESCE(ea.mc_score_earned, 0) + COALESCE(ea.essay_score_earned, 0)) '
                . 'WHEN COALESCE(e.total_score, 0) <= 0 THEN GREATEST(0, COALESCE(ea.score, 0)) '
                . 'ELSE LEAST(e.total_score, GREATEST(0, COALESCE(ea.score, 0)) / 100.0 * e.total_score) END, 2) ' . $direction
            );
        }

        if (CenterExamResultConstants::SORT_OLDEST === $sort) {
            $query->orderBy($dateColumn)->orderBy('ea.id');

            return;
        }

        $query->orderByDesc($dateColumn)->orderByDesc('ea.id');
    }

    /**
     * Resolve the timestamp column used by result filters and sorting.
     *
     * @param array $filters
     *
     * @return string
     */
    private function resolveAttemptDateColumn(array $filters): string
    {
        if (
            ($filters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS] ?? null)
            === CenterExamResultConstants::RESULT_STATUS_NEED_GRADING
        ) {
            return 'ea.submitted_at';
        }

        return 'ea.created_at';
    }
}

<?php

namespace App\Repository\Center;

use Carbon\Carbon;
use App\Constants\CenterXpLeaderboardConstants;
use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassAssignmentConstants;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterLeaderboardRepository
{
    /**
     * Get active classes available to a student leaderboard.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentLeaderboardClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_program AS class_program', 'class_program.id', '=', 'class.program_id')
            ->leftJoin('table_center_program AS course_program', 'course_program.id', '=', 'course.program_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereIn('class.trang_thai', [
                CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
                CenterClassAssignmentConstants::CLASS_STATUS_IN_PROGRESS,
            ])
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->where(function (Builder $query): void {
                $query->whereNull('class.so_luong_toi_da')
                    ->orWhere('class.so_luong_toi_da', '!=', 1);
            })
            ->where('class.ten_lop', 'not like', '%1:1%')
            ->where('class.ten_lop', 'not like', '%1-1%')
            ->where('class.ten_lop', 'not like', '%1 - 1%')
            ->where('class.ten_lop', 'not like', '%1 kèm 1%')
            ->where(function (Builder $query): void {
                $query->whereNull('class_program.ten')
                    ->orWhere(function (Builder $sub): void {
                        $sub->where('class_program.ten', 'not like', '%1:1%')
                            ->where('class_program.ten', 'not like', '%1-1%')
                            ->where('class_program.ten', 'not like', '%1 - 1%')
                            ->where('class_program.ten', 'not like', '%1 kèm 1%');
                    });
            })
            ->where(function (Builder $query): void {
                $query->whereNull('course_program.ten')
                    ->orWhere(function (Builder $sub): void {
                        $sub->where('course_program.ten', 'not like', '%1:1%')
                            ->where('course_program.ten', 'not like', '%1-1%')
                            ->where('course_program.ten', 'not like', '%1 - 1%')
                            ->where('course_program.ten', 'not like', '%1 kèm 1%');
                    });
            })
            ->select(
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                DB::raw('COALESCE(class.program_id, course.program_id) AS program_id'),
                DB::raw('COALESCE(class_program.ten, course_program.ten) AS program_name')
            )
            ->orderByDesc('class.ngay_bat_dau')
            ->orderByDesc('class.id')
            ->get();
    }

    /**
     * Read active group classes using structured capacity instead of names.
     *
     * @param string $studentCode
     *
     * @return Collection
     */
    public function getMobileStudentGroupClasses(string $studentCode): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $studentCode)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereIn('class.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->whereNull('class.deleted_at')
            ->where(fn (Builder $query) => $query->whereNull('class.participant_visibility')
                ->orWhere('class.participant_visibility', CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC))
            ->where('class.so_luong_toi_da', '>', CenterClassTypeConstants::ONE_ON_ONE_MAX_STUDENTS)
            ->orderByDesc('class.ngay_bat_dau')->orderByDesc('class.id')
            ->distinct()->get(['class.id', 'class.ten_lop']);
    }

    /**
     * Get students included in the shared XP ranking.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param array|null $classIds
     *
     * @return Collection
     */
    public function getRankingStudents(string $scope, ?int $scopeId, ?array $classIds = null): Collection
    {
        return $classIds ? $this->getStudentsByClassIds($classIds) : $this->getStudents($scope, $scopeId);
    }

    /**
     * Load ranking sources once for all students in scope.
     *
     * @param array $studentCodes
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     * @param array|null $classIds
     *
     * @return array
     */
    public function getRankingActivity(array $studentCodes, string $scope, ?int $scopeId, string $period, ?array $classIds = null): array
    {
        if (null === $classIds && null !== $scopeId && in_array($scope, ['program', 'course'], true)) {
            $classIds = $this->getClassIdsByColumn('program' === $scope ? 'program_id' : 'khoa_hoc_id', $scopeId);
        }

        $events = collect();

        if (Schema::hasTable('table_center_xp_events')) {
            $query = DB::table('table_center_xp_events')->whereIn('masv', $studentCodes);
            $this->applyPeriod($query, 'earned_at', $period);
            $classIds
                ? $this->applyClassIdsScope($query, 'center_lhp_id', $classIds)
                : $this->applyClassScope($query, 'center_lhp_id', $scope, $scopeId);
            $events = $query->selectRaw('masv, source_type, SUM(points) AS points')
                ->groupBy('masv', 'source_type')->get()->groupBy('masv');
        }

        return [
            'events' => $events,
            'exam' => $this->getAttemptRows($studentCodes, CenterXpLeaderboardConstants::SOURCE_EXAM, $scope, $scopeId, $period, $classIds),
            'quiz' => $this->getAttemptRows($studentCodes, CenterXpLeaderboardConstants::SOURCE_QUIZ, $scope, $scopeId, $period, $classIds),
            'homework' => $this->getHomeworkRows($studentCodes, $period, $scope, $scopeId, $classIds),
            'progress' => $this->getProgressCounts($studentCodes, $period, $scope, $scopeId, $classIds),
            'attendance' => $this->getAttendanceCounts($studentCodes, $period, $scope, $scopeId, $classIds),
        ];
    }

    /**
     * Resolve the shared lower date boundary used by ranking queries.
     *
     * @param string $period
     *
     * @return Carbon|null
     */
    public function getPeriodStart(string $period): ?Carbon
    {
        return match ($period) {
            CenterXpLeaderboardConstants::PERIOD_DAY => Carbon::now()->startOfDay(),
            CenterXpLeaderboardConstants::PERIOD_WEEK => Carbon::now()->startOfWeek(),
            CenterXpLeaderboardConstants::PERIOD_MONTH => Carbon::now()->startOfMonth(),
            default => null,
        };
    }

    /**
     * Load submitted exam or quiz scores in one query.
     *
     * @param array $studentCodes
     * @param string $source
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     * @param array|null $classIds
     *
     * @return Collection
     */
    private function getAttemptRows(array $studentCodes, string $source, string $scope, ?int $scopeId, string $period, ?array $classIds): Collection
    {
        $table = 'table_center_' . $source;
        $query = DB::table($table . '_attempt AS attempt')
            ->whereIn('attempt.masv', $studentCodes)
            ->whereIn('attempt.status', CenterXpLeaderboardConstants::SOURCE_EXAM === $source ? ['submitted', 'graded'] : ['submitted']);
        $this->applyPeriod($query, 'attempt.submitted_at', $period);
        $classIds
            ? $this->applyAttemptClassIdsScope($query, $table, $source . '_id', $classIds)
            : $this->applyAttemptScope($query, $table, $source . '_id', $scope, $scopeId);
        $total = Schema::hasColumn($table, 'total_score') ? 'content.total_score' : 'attempt.total_questions';

        return $query->selectRaw('attempt.masv, attempt.score, ' . $total . ' AS total_score')->get()->groupBy('masv');
    }

    /**
     * Count progress per student without loading individual progress records.
     *
     * @param array $studentCodes
     * @param string $period
     * @param string $scope
     * @param int|null $scopeId
     * @param array|null $classIds
     *
     * @return Collection
     */
    private function getProgressCounts(array $studentCodes, string $period, string $scope, ?int $scopeId, ?array $classIds): Collection
    {
        if (!Schema::hasTable('table_center_progress')) {
            return collect();
        }

        $query = DB::table('table_center_progress')->whereIn('masv', $studentCodes);
        $this->applyPeriod($query, 'updated_at', $period);
        $classIds
            ? $this->applyClassIdsScope($query, 'center_lhp_id', $classIds)
            : $this->applyClassScope($query, 'center_lhp_id', $scope, $scopeId);

        return $query->selectRaw('masv, COUNT(*) AS total, SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) AS completed')
            ->groupBy('masv')->get()->keyBy('masv');
    }

    /**
     * Count present attendance per student.
     *
     * @param array $studentCodes
     * @param string $period
     * @param string $scope
     * @param int|null $scopeId
     * @param array|null $classIds
     *
     * @return Collection
     */
    private function getAttendanceCounts(array $studentCodes, string $period, string $scope, ?int $scopeId, ?array $classIds): Collection
    {
        if (!Schema::hasTable('table_center_diemdanh')) {
            return collect();
        }

        $query = DB::table('table_center_diemdanh')->whereIn('masv', $studentCodes)
            ->whereIn('trang_thai', ['present', '1', 1]);
        $this->applyPeriod($query, Schema::hasColumn('table_center_diemdanh', 'ngay') ? 'ngay' : 'created_at', $period);
        $classIds
            ? $this->applyClassIdsScope($query, 'center_lhp_id', $classIds)
            : $this->applyClassScope($query, 'center_lhp_id', $scope, $scopeId);

        return $query->selectRaw('masv, COUNT(*) AS attendance_count')->groupBy('masv')->get()->keyBy('masv');
    }

    /**
     * Load homework scores for all ranking students.
     *
     * @param array $studentCodes
     * @param string $period
     * @param string $scope
     * @param int|null $scopeId
     *
     * @return Collection
     */
    private function getHomeworkRows(array $studentCodes, string $period, string $scope, ?int $scopeId, ?array $classIds = null): Collection
    {
        $table = Schema::hasTable('table_center_bai_tap_nop') ? 'table_center_bai_tap_nop' : 'table_center_baitap_nop';

        if (!Schema::hasTable($table)) {
            return collect();
        }

        $scoreColumn = Schema::hasColumn($table, 'final_score') ? 'final_score' : 'diem';
        $maxColumn = Schema::hasColumn($table, 'max_score') ? 'max_score' : null;
        $homeworkIdColumn = Schema::hasColumn($table, 'bai_tap_id') ? 'bai_tap_id' : 'baitap_id';
        $homeworkTable = Schema::hasTable('table_center_bai_tap') ? 'table_center_bai_tap' : 'table_center_baitap';
        $dateColumn = Schema::hasColumn($table, 'ngay_nop') ? 'ngay_nop' : 'created_at';
        $joinedHomework = false;
        $query = DB::table($table . ' AS sub')
            ->whereIn('sub.masv', $studentCodes);
        $this->applyPeriod($query, 'sub.' . $dateColumn, $period);

        if (Schema::hasTable($homeworkTable) && ($classIds || 'class' === $scope || 'program' === $scope || 'course' === $scope)) {
            $query->join($homeworkTable . ' AS hw', 'hw.id', '=', 'sub.' . $homeworkIdColumn);
            $joinedHomework = true;
            $classIds
                ? $this->applyClassIdsScope($query, 'hw.center_lhp_id', $classIds)
                : $this->applyClassScope($query, 'hw.center_lhp_id', $scope, $scopeId);
        } elseif (Schema::hasColumn($table, 'center_lhp_id')) {
            $classIds
                ? $this->applyClassIdsScope($query, 'sub.center_lhp_id', $classIds)
                : $this->applyClassScope($query, 'sub.center_lhp_id', $scope, $scopeId);
        }

        $homeworkMaxExpressions = [];

        if ($maxColumn) {
            $homeworkMaxExpressions[] = 'NULLIF(sub.' . $maxColumn . ', 0)';
        }

        if ($joinedHomework && Schema::hasColumn($homeworkTable, 'total_score')) {
            $homeworkMaxExpressions[] = 'NULLIF(hw.total_score, 0)';
        }

        $totalScoreExpression = empty($homeworkMaxExpressions)
            ? '10'
            : 'COALESCE(' . implode(', ', $homeworkMaxExpressions) . ', 10)';

        return $query->selectRaw('sub.masv, sub.' . $scoreColumn . ' AS score, ' . $totalScoreExpression . ' AS total_score')->get()->groupBy('masv');
    }

    /**
     * Get students by leaderboard scope.
     *
     * @param string $scope
     * @param int|null $scopeId
     *
     * @return Collection
     */
    private function getStudents(string $scope, ?int $scopeId): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_sinhvien AS s', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('s.masv COLLATE utf8mb4_unicode_ci'))
            ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select('s.masv', 's.hodem', 's.ten', 's.email', 's.avatar_url')
            ->groupBy('s.masv', 's.hodem', 's.ten', 's.email', 's.avatar_url');

        if ('class' === $scope && $scopeId) {
            $query->where('sv.center_lhp_id', $scopeId);
        } elseif ('program' === $scope && $scopeId) {
            $query->whereIn('sv.center_lhp_id', $this->getClassIdsByColumn('program_id', $scopeId));
        } elseif ('course' === $scope && $scopeId) {
            $query->join('table_center_lophocphan AS lhp_c', 'sv.center_lhp_id', '=', 'lhp_c.id')
                ->where('lhp_c.khoa_hoc_id', $scopeId);
        }

        return $query->get();
    }

    /**
     * Get students by class ids.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    private function getStudentsByClassIds(array $classIds): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_sinhvien AS s', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('s.masv COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('table_center_lophocphan AS lhp', 'sv.center_lhp_id', '=', 'lhp.id')
            ->whereIn('sv.center_lhp_id', $classIds)
            ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select(
                's.masv',
                's.hodem',
                's.ten',
                's.email',
                's.avatar_url',
                DB::raw('GROUP_CONCAT(DISTINCT lhp.ten_lop ORDER BY lhp.ten_lop SEPARATOR ", ") AS ten_lop')
            )
            ->groupBy('s.masv', 's.hodem', 's.ten', 's.email', 's.avatar_url')
            ->get();
    }

    /**
     * Apply period filter.
     *
     * @param mixed $query
     * @param string $column
     * @param string $period
     *
     * @return void
     */
    private function applyPeriod($query, string $column, string $period): void
    {
        $start = $this->getPeriodStart($period);

        if (null !== $start) {
            $query->where($column, '>=', $start);
        }
    }

    /**
     * Apply attempt scope.
     *
     * @param mixed $query
     * @param string $contentTable
     * @param string $foreignKey
     * @param string $scope
     * @param int|null $scopeId
     *
     * @return void
     */
    private function applyAttemptScope($query, string $contentTable, string $foreignKey, string $scope, ?int $scopeId): void
    {
        $query->join($contentTable . ' AS content', 'content.id', '=', 'attempt.' . $foreignKey);

        if ($scopeId && in_array($scope, ['class', 'program', 'course'], true)) {
            $this->applyClassScope($query, 'content.center_lhp_id', $scope, $scopeId);
        }
    }

    /**
     * Apply attempt scope by fixed class ids.
     *
     * @param mixed $query
     * @param string $contentTable
     * @param string $foreignKey
     * @param array $classIds
     *
     * @return void
     */
    private function applyAttemptClassIdsScope($query, string $contentTable, string $foreignKey, array $classIds): void
    {
        $query->join($contentTable . ' AS content', 'content.id', '=', 'attempt.' . $foreignKey);
        $this->applyClassIdsScope($query, 'content.center_lhp_id', $classIds);
    }

    /**
     * Apply class/program/course scope.
     *
     * @param mixed $query
     * @param string $classColumn
     * @param string $scope
     * @param int|null $scopeId
     *
     * @return void
     */
    private function applyClassScope($query, string $classColumn, string $scope, ?int $scopeId): void
    {
        if (!$scopeId) {
            return;
        }

        if ('class' === $scope) {
            $query->where($classColumn, $scopeId);
        } elseif ('program' === $scope) {
            $query->whereIn($classColumn, $this->getClassIdsByColumn('program_id', $scopeId));
        } elseif ('course' === $scope) {
            $query->whereIn($classColumn, $this->getClassIdsByColumn('khoa_hoc_id', $scopeId));
        }
    }

    /**
     * Apply fixed class ids.
     *
     * @param mixed $query
     * @param string $classColumn
     * @param array $classIds
     *
     * @return void
     */
    private function applyClassIdsScope($query, string $classColumn, array $classIds): void
    {
        $query->whereIn($classColumn, $classIds);
    }

    /**
     * Get class ids by lophocphan column.
     *
     * @param string $column
     * @param int $value
     *
     * @return array
     */
    private function getClassIdsByColumn(string $column, int $value): array
    {
        $query = DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->where(function ($q): void {
                $q->whereNull('class.participant_visibility')
                    ->orWhere('class.participant_visibility', 'public');
            })
            ->where(function ($q): void {
                $q->whereNull('class.so_luong_toi_da')
                    ->orWhere('class.so_luong_toi_da', '!=', 1);
            })
            ->where('class.ten_lop', 'not like', '%1:1%')
            ->where('class.ten_lop', 'not like', '%1-1%')
            ->where('class.ten_lop', 'not like', '%1 - 1%')
            ->where('class.ten_lop', 'not like', '%1 kèm 1%');

        if ('program_id' === $column) {
            $query->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
                ->whereRaw('COALESCE(class.program_id, course.program_id) = ?', [$value]);
        } else {
            $query->where('class.' . $column, $value);
        }

        return $query->pluck('class.id')
            ->map(fn ($id) => (int)$id)
            ->all();
    }
}

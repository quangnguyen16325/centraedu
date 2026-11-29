<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterProgramConstants;
use App\Constants\CenterQuizConstants;
use App\Constants\JlptExamLeaderboardConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JlptExamLeaderboardRepository
{
    /**
     * Get class row used by the exam leaderboard.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findClass(int $classId): ?object
    {
        if (!Schema::hasTable(CenterExamResultConstants::CLASS_TABLE)) {
            return null;
        }

        return DB::table(CenterExamResultConstants::CLASS_TABLE)
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->first([
                'id',
                'ten_lop',
                'ma_lop',
                'program_id',
                'programs_json',
                'khoa_hoc_id',
                'id_gv',
                'id_gv2',
            ]);
    }

    /**
     * Get programs by ids.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramsByIds(array $programIds): Collection
    {
        if ([] === $programIds || !Schema::hasTable(CenterProgramConstants::TABLE)) {
            return collect();
        }

        return DB::table(CenterProgramConstants::TABLE)
            ->whereIn('id', $programIds)
            ->whereNull('deleted_at')
            ->get(['id', 'ten', 'tags', 'program_line']);
    }

    /**
     * Get active enrolled students.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getActiveStudents(int $classId): Collection
    {
        if (
            !Schema::hasTable(CenterClassAssignmentConstants::ENROLLMENT_TABLE)
            || !Schema::hasTable(CenterExamResultConstants::STUDENT_TABLE)
        ) {
            return collect();
        }

        return DB::table(CenterClassAssignmentConstants::ENROLLMENT_TABLE . ' AS enrollment')
            ->join(
                CenterExamResultConstants::STUDENT_TABLE . ' AS student',
                'enrollment.masv',
                '=',
                'student.masv'
            )
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->orderBy('student.ten')
            ->get([
                'student.masv',
                'student.hodem',
                'student.ten',
            ]);
    }

    /**
     * Check whether a student is actively enrolled.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return bool
     */
    public function isStudentEnrolled(int $classId, string $masv): bool
    {
        if (!Schema::hasTable(CenterClassAssignmentConstants::ENROLLMENT_TABLE)) {
            return false;
        }

        return DB::table(CenterClassAssignmentConstants::ENROLLMENT_TABLE)
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->exists();
    }

    /**
     * Get teacher id by email.
     *
     * @param string $email
     *
     * @return int|null
     */
    public function findTeacherIdByEmail(string $email): ?int
    {
        if ('' === $email || !Schema::hasTable(JlptExamLeaderboardConstants::TEACHER_TABLE)) {
            return null;
        }

        $teacherId = DB::table(JlptExamLeaderboardConstants::TEACHER_TABLE)
            ->where('email', $email)
            ->value('id');

        return null === $teacherId ? null : (int)$teacherId;
    }

    /**
     * Get submitted quiz attempt rows.
     *
     * @param int $classId
     * @param array $masvList
     *
     * @return Collection
     */
    public function getQuizAttemptRows(int $classId, array $masvList): Collection
    {
        if (
            [] === $masvList
            || !Schema::hasTable(CenterQuizConstants::TABLE)
            || !Schema::hasTable(CenterQuizConstants::ATTEMPT_TABLE)
        ) {
            return collect();
        }

        $totalExpression = Schema::hasColumn(CenterQuizConstants::TABLE, 'total_score')
            ? 'quiz.total_score'
            : 'attempt.total_questions';

        return DB::table(CenterQuizConstants::ATTEMPT_TABLE . ' AS attempt')
            ->join(CenterQuizConstants::TABLE . ' AS quiz', 'quiz.id', '=', 'attempt.quiz_id')
            ->where('quiz.center_lhp_id', $classId)
            ->where('attempt.status', CenterExamResultConstants::ATTEMPT_STATUS_SUBMITTED)
            ->whereIn('attempt.masv', $masvList)
            ->get([
                'attempt.masv',
                'attempt.quiz_id AS content_id',
                'attempt.score',
                DB::raw($totalExpression . ' AS total_score'),
            ]);
    }

    /**
     * Get submitted exam attempt rows for class and program exams.
     *
     * @param int $classId
     * @param array $programIds
     * @param array $masvList
     *
     * @return Collection
     */
    public function getExamAttemptRows(int $classId, array $programIds, array $masvList): Collection
    {
        if (
            [] === $masvList
            || !Schema::hasTable(CenterExamResultConstants::EXAM_TABLE)
            || !Schema::hasTable(CenterExamResultConstants::ATTEMPT_TABLE)
        ) {
            return collect();
        }

        $hasExamKind = Schema::hasColumn(CenterExamResultConstants::EXAM_TABLE, 'exam_kind');
        $examKindSelect = $hasExamKind
            ? DB::raw('exam.exam_kind AS exam_kind')
            : DB::raw("'" . CenterExamResultConstants::EXAM_KIND_TEST . "' AS exam_kind");
        $totalExpression = Schema::hasColumn(CenterExamResultConstants::EXAM_TABLE, 'total_score')
            ? 'exam.total_score'
            : 'attempt.total_questions';

        $query = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS attempt')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS exam', 'exam.id', '=', 'attempt.exam_id')
            ->whereIn('attempt.status', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES)
            ->whereIn('attempt.masv', $masvList);

        if ($hasExamKind) {
            $query->whereIn('exam.exam_kind', CenterExamResultConstants::EXAM_KINDS);
        }

        $query->where(function ($scope) use ($classId, $programIds): void {
            $scope->where('exam.center_lhp_id', $classId);

            if (
                [] !== $programIds
                && Schema::hasTable(CenterProgramConstants::PROGRAM_EXAM_TABLE)
            ) {
                $scope->orWhereIn('exam.id', function ($subQuery) use ($programIds): void {
                    $subQuery->from(CenterProgramConstants::PROGRAM_EXAM_TABLE)
                        ->select('exam_id')
                        ->whereIn('program_id', $programIds);
                });
            }
        });

        return $query->get([
            'attempt.masv',
            'attempt.exam_id AS content_id',
            'attempt.score',
            DB::raw($totalExpression . ' AS total_score'),
            $examKindSelect,
        ]);
    }
}

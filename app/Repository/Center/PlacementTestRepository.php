<?php

namespace App\Repository\Center;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class PlacementTestRepository
{
    /**
     * Find an entrance test by token.
     *
     * @param string $token
     *
     * @return object|null
     */
    public function findByToken(string $token): ?object
    {
        if (!Schema::hasTable('table_center_kiemtra_dauvao')) {
            return null;
        }

        return DB::table('table_center_kiemtra_dauvao AS kt')
            ->leftJoin('table_center_exam AS exam', 'kt.exam_id', '=', 'exam.id')
            ->where(function (Builder $query) use ($token): void {
                $query->where('kt.token', $token)
                    ->orWhere('kt.slug', $token);
            })
            ->select([
                'kt.id',
                'kt.title',
                'kt.description',
                'kt.image',
                'kt.token',
                'kt.slug',
                'kt.status',
                'kt.is_public',
                'kt.duration_minutes',
                'kt.pass_score',
                'kt.start_at',
                'kt.end_at',
                'kt.exam_id',
                'exam.id AS linked_exam_id',
                'exam.title AS exam_title',
                'exam.duration_minutes AS exam_duration_minutes',
                'exam.pass_score AS exam_pass_score',
                'exam.total_score AS exam_total_score',
                'exam.max_attempts AS exam_max_attempts',
                'exam.publish_grade AS exam_publish_grade',
                'exam.status AS exam_status',
            ])
            ->first();
    }

    /**
     * Find an entrance test by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        if (!Schema::hasTable('table_center_kiemtra_dauvao')) {
            return null;
        }

        return DB::table('table_center_kiemtra_dauvao AS kt')
            ->leftJoin('table_center_exam AS exam', 'kt.exam_id', '=', 'exam.id')
            ->where('kt.id', $id)
            ->select([
                'kt.id',
                'kt.title',
                'kt.description',
                'kt.image',
                'kt.token',
                'kt.slug',
                'kt.status',
                'kt.is_public',
                'kt.duration_minutes',
                'kt.pass_score',
                'kt.start_at',
                'kt.end_at',
                'kt.exam_id',
                'exam.id AS linked_exam_id',
                'exam.title AS exam_title',
                'exam.duration_minutes AS exam_duration_minutes',
                'exam.pass_score AS exam_pass_score',
                'exam.total_score AS exam_total_score',
                'exam.max_attempts AS exam_max_attempts',
                'exam.publish_grade AS exam_publish_grade',
                'exam.status AS exam_status',
            ])
            ->first();
    }

    /**
     * Find a center student by email or student ID.
     *
     * @param string $login
     *
     * @return object|null
     */
    public function findCenterStudentByLogin(string $login): ?object
    {
        if (!Schema::hasTable('table_sinhvien')) {
            return null;
        }

        $query = DB::table('table_sinhvien')
            ->where('is_center', 1);

        if (Schema::hasColumn('table_sinhvien', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query
            ->where(function (Builder $builder) use ($login): void {
                $builder->where('email', $login)
                    ->orWhere('masv', strtoupper($login));
            })
            ->first();
    }

    /**
     * Count completed attempts for a candidate on an entrance test.
     *
     * @param int $testId
     * @param string|null $email
     * @param string|null $masv
     *
     * @return int
     */
    public function countCandidateSubmittedAttempts(int $testId, ?string $email, ?string $masv): int
    {
        if (!Schema::hasTable('table_center_kiemtra_dauvao_attempt')) {
            return 0;
        }

        $query = DB::table('table_center_kiemtra_dauvao_attempt')
            ->where('test_id', $testId)
            ->whereIn('status', ['submitted', 'completed', 'passed', 'failed']);

        $query->where(function (Builder $subQuery) use ($email, $masv): void {
            $hasCondition = false;

            if (!empty($email)) {
                $subQuery->where('email', $email);
                $hasCondition = true;
            }

            if (!empty($masv)) {
                if ($hasCondition) {
                    $subQuery->orWhere('masv', $masv);
                } else {
                    $subQuery->where('masv', $masv);
                }
            }
        });

        return $query->count();
    }

    /**
     * Find in-progress attempt by candidate or guest token.
     *
     * @param int $testId
     * @param string|null $guestAccessToken
     * @param string|null $email
     * @param string|null $masv
     *
     * @return object|null
     */
    public function findInProgressAttempt(int $testId, ?string $guestAccessToken, ?string $email = null, ?string $masv = null): ?object
    {
        if (!Schema::hasTable('table_center_kiemtra_dauvao_attempt')) {
            return null;
        }

        $query = DB::table('table_center_kiemtra_dauvao_attempt')
            ->where('test_id', $testId)
            ->where('status', 'in_progress');

        if (!empty($guestAccessToken)) {
            $query->where('guest_access_token', $guestAccessToken);

            return $query->first();
        }

        $query->where(function (Builder $subQuery) use ($email, $masv): void {
            if (!empty($email)) {
                $subQuery->where('email', $email);
            }

            if (!empty($masv)) {
                $subQuery->orWhere('masv', $masv);
            }
        });

        return $query->orderByDesc('id')->first();
    }

    /**
     * Find a placement test attempt by ID.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    public function findAttemptById(int $attemptId): ?object
    {
        if (!Schema::hasTable('table_center_kiemtra_dauvao_attempt')) {
            return null;
        }

        return DB::table('table_center_kiemtra_dauvao_attempt AS a')
            ->leftJoin('table_center_kiemtra_dauvao AS t', 'a.test_id', '=', 't.id')
            ->leftJoin('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->where('a.id', $attemptId)
            ->select([
                'a.*',
                't.title AS test_title',
                't.pass_score AS test_pass_score',
                't.duration_minutes AS test_duration_minutes',
                'e.title AS exam_title',
                'e.total_score AS exam_total_score',
            ])
            ->first();
    }

    /**
     * Create an entrance test attempt record.
     *
     * @param array $data
     *
     * @return int
     */
    public function createAttempt(array $data): int
    {
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();

        if (empty($data['masv'])) {
            $data['masv'] = 'HV_' . strtoupper(Str::random(8));
        }

        $hasStudentColumn = false;

        try {
            $hasStudentColumn = Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student');
        } catch (Throwable) {
            $hasStudentColumn = false;
        }

        if (!$hasStudentColumn) {
            unset($data['is_student']);
        }

        try {
            return (int)DB::table('table_center_kiemtra_dauvao_attempt')->insertGetId($data);
        } catch (Throwable $e) {
            if (isset($data['is_student']) && str_contains($e->getMessage(), 'is_student')) {
                unset($data['is_student']);

                return (int)DB::table('table_center_kiemtra_dauvao_attempt')->insertGetId($data);
            }

            throw $e;
        }
    }

    /**
     * Update an entrance test attempt record.
     *
     * @param int $attemptId
     * @param array $data
     *
     * @return bool
     */
    public function updateAttempt(int $attemptId, array $data): bool
    {
        $data['updated_at'] = Carbon::now();

        $hasStudentColumn = false;

        try {
            $hasStudentColumn = Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student');
        } catch (Throwable) {
            $hasStudentColumn = false;
        }

        if (!$hasStudentColumn) {
            unset($data['is_student']);
        }

        try {
            return DB::table('table_center_kiemtra_dauvao_attempt')
                ->where('id', $attemptId)
                ->update($data) > 0;
        } catch (Throwable $e) {
            if (isset($data['is_student']) && str_contains($e->getMessage(), 'is_student')) {
                unset($data['is_student']);

                return DB::table('table_center_kiemtra_dauvao_attempt')
                    ->where('id', $attemptId)
                    ->update($data) > 0;
            }

            throw $e;
        }
    }
}

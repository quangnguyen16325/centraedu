<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SvVodQuizRepository
{
    /**
     * Find latest submitted attempt for a student and quiz.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return object|null
     */
    public function findLatestSubmittedAttempt(int $quizId, string $masv): ?object
    {
        return DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $masv)
            ->where('status', 'submitted')
            ->orderByDesc('submitted_at')
            ->first();
    }

    /**
     * Find an in-progress attempt for a student and quiz.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return object|null
     */
    public function findInProgressAttempt(int $quizId, string $masv): ?object
    {
        return DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();
    }

    /**
     * Find an in-progress attempt by identifier and student code.
     *
     * @param int $attemptId
     * @param string $masv
     *
     * @return object|null
     */
    public function findInProgressAttemptById(int $attemptId, string $masv): ?object
    {
        return DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();
    }

    /**
     * Find an attempt by identifier.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    public function findAttemptById(int $attemptId): ?object
    {
        return DB::table('table_center_quiz_attempt')->find($attemptId);
    }

    /**
     * Find an attempt by identifier and student code.
     *
     * @param int $attemptId
     * @param string $masv
     *
     * @return object|null
     */
    public function findAttemptForStudent(int $attemptId, string $masv): ?object
    {
        return DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Find a quiz record by identifier.
     *
     * @param int $quizId
     *
     * @return object|null
     */
    public function findQuizById(int $quizId): ?object
    {
        return DB::table('table_center_quiz')->find($quizId);
    }

    /**
     * Find a VOD lesson record by identifier.
     *
     * @param int $lessonId
     *
     * @return object|null
     */
    public function findLessonById(int $lessonId): ?object
    {
        return DB::table('table_center_baigiang')->find($lessonId);
    }

    /**
     * Mark AI grading status as pending for an attempt.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function markAttemptAiPending(int $attemptId): void
    {
        DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->update(['ai_grading_status' => 'pending', 'updated_at' => now()]);
    }

    /**
     * Get published VOD quizzes attached to a lesson with student stats.
     *
     * @param int $baigiangId
     * @param string $masv
     *
     * @return Collection
     */
    public function getPublishedQuizzesForLesson(int $baigiangId, string $masv): Collection
    {
        return DB::table('table_center_quiz AS q')
            ->where('q.baigiang_id', $baigiangId)
            ->where('q.status', 'published')
            ->select(
                'q.id',
                'q.title',
                'q.quiz_type',
                'q.grade_method',
                'q.max_attempts',
                'q.pass_score',
                'q.duration_minutes'
            )
            ->selectRaw('(SELECT COUNT(*) FROM table_center_quiz_question WHERE quiz_id = q.id) AS so_cau')
            ->selectRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND masv = ? AND status = 'submitted') AS da_lam", [$masv])
            ->selectRaw("(SELECT MAX(score) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND masv = ? AND status = 'submitted') AS best_score", [$masv])
            ->get();
    }

    /**
     * Mark a VOD lesson as completed for a student.
     *
     * @param int $baigiangId
     * @param string $masv
     *
     * @return void
     */
    public function markLessonCompleted(int $baigiangId, string $masv): void
    {
        DB::table('table_center_progress')->updateOrInsert(
            ['masv' => $masv, 'baigiang_id' => $baigiangId],
            ['completed' => true, 'completed_at' => now(), 'updated_at' => now()]
        );
    }
}

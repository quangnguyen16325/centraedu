<?php

namespace App\Repository\Api;

use App\Constants\HocVienAssessmentConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class HocVienQuizAttemptApiRepository
{
    /**
     * Get attempt counts and active start times for quizzes.
     *
     * @param array $quizIds
     * @param string $studentCode
     *
     * @return Collection
     */
    public function getAttemptSummaries(array $quizIds, string $studentCode): Collection
    {
        if (empty($quizIds)) {
            return collect();
        }

        return DB::table('table_center_quiz_attempt')
            ->whereIn('quiz_id', $quizIds)
            ->where('masv', $studentCode)
            ->groupBy('quiz_id')
            ->get([
                'quiz_id',
                DB::raw('COUNT(*) AS attempt_count'),
                DB::raw("MAX(CASE WHEN status = 'in_progress' THEN started_at END) AS active_started_at"),
            ])
            ->keyBy(fn (object $summary): int => (int)$summary->quiz_id);
    }

    /**
     * Count all quiz attempts for a student.
     *
     * @param int $quizId
     * @param string $studentCode
     *
     * @return int
     */
    public function countAttempts(int $quizId, string $studentCode): int
    {
        return DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $studentCode)
            ->count();
    }

    /**
     * Create a quiz attempt.
     *
     * @param int $quizId
     * @param string $studentCode
     *
     * @return int
     */
    public function createAttempt(int $quizId, string $studentCode): int
    {
        return DB::table('table_center_quiz_attempt')->insertGetId([
            'quiz_id' => $quizId,
            'masv' => $studentCode,
            'answers' => json_encode([]),
            'score' => 0,
            'correct_count' => 0,
            'total_questions' => 0,
            'status' => HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Find an attempt owned by a student.
     *
     * @param int $attemptId
     * @param string $studentCode
     *
     * @return stdClass|null
     */
    public function findOwnedAttempt(int $attemptId, string $studentCode): ?stdClass
    {
        return DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->where('masv', $studentCode)
            ->first([
                'id',
                'quiz_id',
                'answers',
                'score',
                'correct_count',
                'total_questions',
                'status',
                'grading_status',
                'started_at',
                'submitted_at',
                'updated_at',
            ]);
    }

    /**
     * Find the latest in-progress quiz attempt.
     *
     * @param int $quizId
     * @param string $studentCode
     *
     * @return stdClass|null
     */
    public function findInProgressAttempt(int $quizId, string $studentCode): ?stdClass
    {
        return DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $studentCode)
            ->where('status', HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS)
            ->orderByDesc('id')
            ->first([
                'id',
                'quiz_id',
                'answers',
                'score',
                'correct_count',
                'total_questions',
                'status',
                'grading_status',
                'started_at',
                'submitted_at',
                'updated_at',
            ]);
    }

    /**
     * Get quiz attempts owned by a student.
     *
     * @param int $quizId
     * @param string $studentCode
     *
     * @return array
     */
    public function getOwnedAttempts(int $quizId, string $studentCode): array
    {
        return DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $studentCode)
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get([
                'id',
                'quiz_id',
                'score',
                'correct_count',
                'total_questions',
                'status',
                'grading_status',
                'started_at',
                'submitted_at',
                'created_at',
            ])
            ->all();
    }

    /**
     * Find an upload question in an owned active attempt.
     *
     * @param int $attemptId
     * @param string $studentCode
     * @param int $questionId
     *
     * @return stdClass|null
     */
    public function findOwnedUploadQuestion(int $attemptId, string $studentCode, int $questionId): ?stdClass
    {
        return DB::table('table_center_quiz_attempt AS attempt')
            ->join('table_center_quiz_question AS question', 'question.quiz_id', '=', 'attempt.quiz_id')
            ->where('attempt.id', $attemptId)
            ->where('attempt.masv', $studentCode)
            ->where('attempt.status', HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS)
            ->where('question.id', $questionId)
            ->first([
                'question.id',
                'question.quiz_id',
                'question.type',
            ]);
    }

    /**
     * Save quiz answers while an attempt is active.
     *
     * @param int $attemptId
     * @param string $studentCode
     * @param array $answers
     *
     * @return bool
     */
    public function saveAnswers(int $attemptId, string $studentCode, array $answers): bool
    {
        $query = DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->where('masv', $studentCode)
            ->where('status', HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS);
        $updated = $query->update([
            'answers' => json_encode($answers, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);

        return $updated > 0 || $query->exists();
    }
}

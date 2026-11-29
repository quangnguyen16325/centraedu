<?php

namespace App\Handler\Center\Quiz;

use App\Jobs\GradeEssayJob;
use App\Repository\Center\SvVodQuizRepository;
use App\Services\Center\AiGradingService;
use Illuminate\Support\Collection;

class SvVodQuizHandler
{
    public function __construct(
        private readonly QuizHandler $quizHandler,
        private readonly SvVodQuizRepository $repository
    ) {
    }

    /**
     * Resolve take-quiz view data or redirect instructions for a student.
     *
     * @param int $quizId
     * @param string $masv
     * @param string $hvBase
     * @param bool $isInline
     *
     * @return array
     */
    public function prepareQuizSession(int $quizId, string $masv, string $hvBase, bool $isInline): array
    {
        $quiz = $this->quizHandler->getById($quizId);

        if (!$quiz || 'published' !== $quiz->status) {
            return ['status' => 'unavailable', 'error' => 'Bai kiem tra nay chua san sang.'];
        }

        $attemptCount = $this->quizHandler->getAttemptCount($quizId, $masv);

        if ($quiz->max_attempts > 0 && $attemptCount >= $quiz->max_attempts) {
            $last = $this->repository->findLatestSubmittedAttempt($quizId, $masv);

            if ($last) {
                return [
                    'status' => 'redirect_result',
                    'redirect' => $hvBase . '/vod-quiz/ket-qua/' . $last->id,
                    'error' => 'Ban da het luot lam bai nay. Xem ket qua cuoi cung.',
                ];
            }
        }

        $attempt = $this->repository->findInProgressAttempt($quizId, $masv);

        if (!$attempt) {
            $attemptId = $this->quizHandler->startAttempt($quizId, $masv);
            $attempt = $this->repository->findAttemptById($attemptId);
        }

        $questions = $this->quizHandler->getQuestions($quizId);
        $baigiang = $quiz->baigiang_id
            ? $this->repository->findLessonById((int)$quiz->baigiang_id)
            : null;

        return [
            'status' => 'ready',
            'data' => [
                'quiz' => $quiz,
                'attempt' => $attempt,
                'questions' => $questions,
                'hvBase' => $hvBase,
                'baigiang' => $baigiang,
                'isInline' => $isInline,
            ],
        ];
    }

    /**
     * Submit an in-progress VOD quiz attempt, run AI grading, and record lesson completion.
     *
     * @param int $attemptId
     * @param string $masv
     * @param array $submittedAnswers
     * @param string $hvBase
     *
     * @return array
     */
    public function submitAttempt(int $attemptId, string $masv, array $submittedAnswers, string $hvBase): array
    {
        $attempt = $this->repository->findInProgressAttemptById($attemptId, $masv);

        if (!$attempt) {
            return ['ok' => false, 'error' => 'Luot lam khong hop le'];
        }

        $result = $this->quizHandler->submitAttempt($attemptId, $submittedAnswers);
        $quiz = $this->repository->findQuizById((int)$attempt->quiz_id);
        $score = $result->score;
        $aiGradingStatus = null;
        $aiAvailable = AiGradingService::isAvailable();

        if ($quiz && 'ai' === $quiz->grade_method) {
            if ($aiAvailable) {
                GradeEssayJob::dispatch($attemptId);
                $fresh = $this->repository->findAttemptById($attemptId);
                $score = $fresh->score ?? $score;
                $aiGradingStatus = $fresh->ai_grading_status ?? 'done';
            } else {
                $this->repository->markAttemptAiPending($attemptId);
                $aiGradingStatus = 'pending';
            }
        }

        $passed = ($quiz && $quiz->pass_score > 0)
            ? ($score >= $quiz->pass_score)
            : true;

        if ($passed && $quiz?->baigiang_id) {
            $this->repository->markLessonCompleted((int)$quiz->baigiang_id, $masv);
        }

        return [
            'ok' => true,
            'passed' => $passed,
            'score' => $score,
            'correct' => $result->correct,
            'total' => $result->total,
            'ai_grading' => $aiGradingStatus,
            'ai_available' => $aiAvailable,
            'redirect' => $hvBase . '/vod-quiz/ket-qua/' . $attemptId,
        ];
    }

    /**
     * Build quiz result view data for a student attempt.
     *
     * @param int $attemptId
     * @param string $masv
     * @param string $hvBase
     *
     * @return array|null
     */
    public function getResultViewData(int $attemptId, string $masv, string $hvBase): ?array
    {
        $attempt = $this->repository->findAttemptForStudent($attemptId, $masv);

        if (!$attempt) {
            return null;
        }

        $quiz = $this->quizHandler->getById((int)$attempt->quiz_id);
        $questions = $this->quizHandler->getQuestions((int)$attempt->quiz_id);
        $submitted = $attempt->answers ? json_decode($attempt->answers, true) : [];
        $baigiang = $quiz?->baigiang_id
            ? $this->repository->findLessonById((int)$quiz->baigiang_id)
            : null;
        $passed = ($quiz && $quiz->pass_score > 0)
            ? ($attempt->score >= $quiz->pass_score)
            : ($attempt->score > 0);
        $totalAttempts = $this->quizHandler->getAttemptCount((int)$attempt->quiz_id, $masv);
        $canRetry = $quiz && ($quiz->max_attempts <= 0 || $totalAttempts < $quiz->max_attempts);
        $aiGrades = $attempt->ai_grades ? json_decode($attempt->ai_grades, true) : [];
        $aiStatus = $attempt->ai_grading_status ?? null;

        return [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'questions' => $questions,
            'submitted' => $submitted,
            'baigiang' => $baigiang,
            'passed' => $passed,
            'hvBase' => $hvBase,
            'canRetry' => $canRetry,
            'totalAttempts' => $totalAttempts,
            'aiGrades' => $aiGrades,
            'aiStatus' => $aiStatus,
        ];
    }

    /**
     * Get published VOD quizzes attached to a lesson for a student.
     *
     * @param int $baigiangId
     * @param string $masv
     *
     * @return Collection
     */
    public function getQuizzesForLesson(int $baigiangId, string $masv): Collection
    {
        return $this->repository->getPublishedQuizzesForLesson($baigiangId, $masv);
    }
}

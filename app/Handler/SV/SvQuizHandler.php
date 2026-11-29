<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;

class SvQuizHandler
{
    /**
     * Start or resume a published quiz attempt for a student.
     *
     * @param int $quizId
     * @param string|null $masv
     *
     * @return array
     */
    public function startOrResumeQuiz(int $quizId, ?string $masv): array
    {
        $quiz = DB::table('table_quiz')->where('id', $quizId)->where('status', 'published')->first();

        if (!$quiz) {
            return ['error' => 'Quiz không tồn tại hoặc chưa mở'];
        }

        $attemptCount = DB::table('table_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $masv)
            ->where('status', 'submitted')
            ->count();

        if ($attemptCount >= $quiz->max_attempts) {
            return ['error' => 'Bạn đã hết lượt làm quiz này'];
        }

        $attempt = DB::table('table_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            $attemptId = DB::table('table_quiz_attempt')->insertGetId([
                'quiz_id' => $quizId,
                'masv' => $masv,
                'status' => 'in_progress',
                'started_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $attempt = DB::table('table_quiz_attempt')->where('id', $attemptId)->first();
        }

        $questions = DB::table('table_quiz_question')
            ->where('quiz_id', $quizId)
            ->orderBy('sort_order')
            ->get();

        $answers = DB::table('table_quiz_answer')
            ->whereIn('question_id', $questions->pluck('id')->toArray())
            ->get()
            ->groupBy('question_id');

        $savedAnswers = $attempt->answers ? json_decode($attempt->answers, true) : [];
        $lesson = DB::table('table_hocphan_noidung')->where('id', $quiz->hocphan_noidung_id)->first();

        return [
            'error' => null,
            'data' => compact('quiz', 'attempt', 'questions', 'answers', 'savedAnswers', 'lesson'),
        ];
    }

    /**
     * Grade and submit an in-progress quiz attempt.
     *
     * @param int $attemptId
     * @param string|null $masv
     * @param array $submittedAnswers
     *
     * @return bool
     */
    public function submitQuizAttempt(int $attemptId, ?string $masv, array $submittedAnswers): bool
    {
        $attempt = DB::table('table_quiz_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return false;
        }

        $quiz = DB::table('table_quiz')->where('id', $attempt->quiz_id)->first();
        $questions = DB::table('table_quiz_question')->where('quiz_id', $quiz->id)->get();

        $correctCount = 0;
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questions as $question) {
            $totalPoints += $question->points;

            if (in_array($question->type, ['multiple_choice', 'true_false'], true)) {
                $selectedId = $submittedAnswers[$question->id] ?? null;

                if ($selectedId) {
                    $answer = DB::table('table_quiz_answer')
                        ->where('id', $selectedId)
                        ->where('question_id', $question->id)
                        ->first();

                    if ($answer && $answer->is_correct) {
                        $correctCount++;
                        $earnedPoints += $question->points;
                    }
                }
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 10, 1) : 0;

        DB::table('table_quiz_attempt')->where('id', $attemptId)->update([
            'answers' => json_encode($submittedAnswers),
            'score' => $score,
            'correct_count' => $correctCount,
            'total_questions' => $questions->count(),
            'status' => 'submitted',
            'submitted_at' => now(),
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * Load submitted quiz attempt results for a student.
     *
     * @param int $attemptId
     * @param string|null $masv
     *
     * @return array|null
     */
    public function getAttemptResult(int $attemptId, ?string $masv): ?array
    {
        $attempt = DB::table('table_quiz_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->first();

        if (!$attempt) {
            return null;
        }

        $quiz = DB::table('table_quiz')->where('id', $attempt->quiz_id)->first();
        $questions = DB::table('table_quiz_question')->where('quiz_id', $quiz->id)->orderBy('sort_order')->get();

        $allAnswers = DB::table('table_quiz_answer')
            ->whereIn('question_id', $questions->pluck('id')->toArray())
            ->get()
            ->groupBy('question_id');

        $submittedAnswers = $attempt->answers ? json_decode($attempt->answers, true) : [];
        $lesson = DB::table('table_hocphan_noidung')->where('id', $quiz->hocphan_noidung_id)->first();

        return compact('quiz', 'attempt', 'questions', 'allAnswers', 'submittedAnswers', 'lesson');
    }
}

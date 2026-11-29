<?php

namespace App\Handler\SV;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SvExamHandler
{
    /**
     * List published exams and existing attempts for a student's enrolled classes.
     *
     * @param string|null $masv
     *
     * @return array
     */
    public function getStudentExamsData(?string $masv): array
    {
        $lhpIds = DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->pluck('idlop')
            ->toArray();

        $exams = DB::table('table_exam as e')
            ->leftJoin('table_lophocphan as lhp', 'e.lophocphan_id', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->whereIn('e.lophocphan_id', $lhpIds)
            ->where('e.status', 'published')
            ->select('e.*', 'lhp.tenlop', 'hp.tenhocphan')
            ->orderBy('e.end_time', 'asc')
            ->get();

        $attempts = DB::table('table_exam_attempt')
            ->where('masv', $masv)
            ->get()
            ->keyBy('exam_id');

        return compact('exams', 'attempts', 'masv');
    }

    /**
     * Validate session enrollment, time-gating, and attempt limits, returning exam taking context.
     *
     * @param int $sessionId
     * @param string|null $masv
     *
     * @return array
     */
    public function startOrResumeSession(int $sessionId, ?string $masv): array
    {
        $session = DB::table('table_exam_session as s')
            ->join('table_exam as e', 's.exam_id', '=', 'e.id')
            ->join('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->where('s.id', $sessionId)
            ->select(
                's.*',
                'e.id as exam_id',
                'e.title as exam_title',
                'e.description as exam_description',
                'e.duration_minutes',
                'e.pass_score',
                'lhp.tenlop',
                'hp.tenhocphan'
            )
            ->first();

        if (!$session) {
            return ['error' => 'Đợt thi không tồn tại.'];
        }

        $enrolled = DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('idlop', $session->lophocphan_id)
            ->exists();

        if (!$enrolled) {
            return ['error' => 'Bạn không đăng ký lớp này.'];
        }

        if ('closed' === $session->status) {
            return ['error' => 'Đợt thi đã đóng.'];
        }

        if (now()->lt($session->start_time)) {
            return [
                'error' => 'Đợt thi chưa đến giờ mở. Bắt đầu lúc: ' .
                    Carbon::parse($session->start_time)->format('d/m/Y H:i'),
            ];
        }

        if (now()->gt($session->end_time)) {
            return ['error' => 'Đợt thi đã hết thời gian.'];
        }

        $attemptCount = DB::table('table_exam_attempt')
            ->where('exam_id', $session->exam_id)
            ->where('masv', $masv)
            ->where('status', '!=', 'in_progress')
            ->count();

        if ($attemptCount >= $session->max_attempts) {
            return ['error' => 'Bạn đã hết lượt thi.'];
        }

        $attempt = $this->findOrCreateAttempt((int)$session->exam_id, $masv);
        $qa = $this->loadExamQuestionsAndAnswers((int)$session->exam_id);
        $savedAnswers = json_decode($attempt->answers ?? '{}', true) ?: [];

        $exam = (object)[
            'id' => $session->exam_id,
            'title' => $session->exam_title,
            'description' => $session->exam_description,
            'duration_minutes' => $session->duration_minutes,
            'pass_score' => $session->pass_score,
            'tenlop' => $session->tenlop,
            'tenhocphan' => $session->tenhocphan,
            'start_time' => $session->start_time,
            'end_time' => $session->end_time,
        ];

        return [
            'error' => null,
            'data' => [
                'exam' => $exam,
                'attempt' => $attempt,
                'questions' => $qa['questions'],
                'answers' => $qa['answers'],
                'savedAnswers' => $savedAnswers,
            ],
        ];
    }

    /**
     * Validate exam availability and attempt limits, returning exam taking context.
     *
     * @param int $examId
     * @param string|null $masv
     *
     * @return array
     */
    public function startOrResumeExam(int $examId, ?string $masv): array
    {
        $exam = DB::table('table_exam as e')
            ->leftJoin('table_lophocphan as lhp', 'e.lophocphan_id', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->select('e.*', 'lhp.tenlop', 'hp.tenhocphan')
            ->where('e.id', $examId)
            ->where('e.status', 'published')
            ->first();

        if (!$exam) {
            return ['error' => 'Bài thi không tồn tại hoặc chưa mở.'];
        }

        if ($exam->start_time && now()->lt($exam->start_time)) {
            return ['error' => 'Bài thi chưa đến giờ mở.'];
        }

        if ($exam->end_time && now()->gt($exam->end_time)) {
            return ['error' => 'Bài thi đã hết thời gian.'];
        }

        $attemptCount = DB::table('table_exam_attempt')
            ->where('exam_id', $examId)
            ->where('masv', $masv)
            ->where('status', '!=', 'in_progress')
            ->count();

        if ($attemptCount >= $exam->max_attempts) {
            return ['error' => 'Bạn đã hết lượt thi.'];
        }

        $attempt = $this->findOrCreateAttempt($examId, $masv);
        $qa = $this->loadExamQuestionsAndAnswers($examId);
        $savedAnswers = json_decode($attempt->answers ?? '{}', true) ?: [];

        return [
            'error' => null,
            'data' => [
                'exam' => $exam,
                'attempt' => $attempt,
                'questions' => $qa['questions'],
                'answers' => $qa['answers'],
                'savedAnswers' => $savedAnswers,
            ],
        ];
    }

    /**
     * Handle auto-save or full submission and auto-grading for an exam attempt.
     *
     * @param int $attemptId
     * @param string|null $masv
     * @param bool $saveOnly
     * @param mixed $questionId
     * @param mixed $answer
     *
     * @return string
     */
    public function saveOrSubmitAttempt(int $attemptId, ?string $masv, bool $saveOnly, $questionId, $answer): string
    {
        $attempt = DB::table('table_exam_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return 'not_found';
        }

        if ($saveOnly) {
            $savedAnswers = json_decode($attempt->answers ?? '{}', true) ?: [];
            $savedAnswers[(string)$questionId] = $answer;

            DB::table('table_exam_attempt')
                ->where('id', $attemptId)
                ->update([
                    'answers' => json_encode($savedAnswers),
                    'updated_at' => now(),
                ]);

            return 'saved';
        }

        $attempt = DB::table('table_exam_attempt')->where('id', $attemptId)->first();
        $submittedAnswers = json_decode($attempt->answers ?? '{}', true) ?: [];

        $questions = DB::table('table_exam_question')
            ->where('exam_id', $attempt->exam_id)
            ->get();

        $correctCount = 0;
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questions as $question) {
            $totalPoints += $question->points;

            if (in_array($question->type, ['multiple_choice', 'true_false'], true)) {
                $selectedAnswerId = $submittedAnswers[(string)$question->id] ?? null;

                if ($selectedAnswerId) {
                    $correctAnswer = DB::table('table_exam_answer')
                        ->where('question_id', $question->id)
                        ->where('is_correct', 1)
                        ->first();

                    if ($correctAnswer && $correctAnswer->id == $selectedAnswerId) {
                        $correctCount++;
                        $earnedPoints += $question->points;
                    }
                }
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 10, 2) : 0;

        DB::table('table_exam_attempt')
            ->where('id', $attemptId)
            ->update([
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $questions->count(),
                'submitted_at' => now(),
                'status' => 'graded',
                'updated_at' => now(),
            ]);

        return 'submitted';
    }

    /**
     * Load exam attempt results for a student.
     *
     * @param int $attemptId
     * @param string|null $masv
     *
     * @return array|null
     */
    public function getAttemptResultData(int $attemptId, ?string $masv): ?array
    {
        $attempt = DB::table('table_exam_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->first();

        if (!$attempt) {
            return null;
        }

        $exam = DB::table('table_exam as e')
            ->leftJoin('table_lophocphan as lhp', 'e.lophocphan_id', '=', 'lhp.id')
            ->leftJoin('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->select('e.*', 'lhp.tenlop', 'hp.tenhocphan')
            ->where('e.id', $attempt->exam_id)
            ->first();

        $qa = $this->loadExamQuestionsAndAnswers((int)$attempt->exam_id);
        $submittedAnswers = json_decode($attempt->answers ?? '{}', true) ?: [];

        return [
            'exam' => $exam,
            'attempt' => $attempt,
            'questions' => $qa['questions'],
            'allAnswers' => $qa['answers'],
            'submittedAnswers' => $submittedAnswers,
        ];
    }

    /**
     * Find an existing in-progress attempt or create a new one.
     *
     * @param int $examId
     * @param string|null $masv
     *
     * @return object
     */
    private function findOrCreateAttempt(int $examId, ?string $masv): object
    {
        $attempt = DB::table('table_exam_attempt')
            ->where('exam_id', $examId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();

        if ($attempt) {
            return $attempt;
        }

        $attemptId = DB::table('table_exam_attempt')->insertGetId([
            'exam_id' => $examId,
            'masv' => $masv,
            'answers' => json_encode([]),
            'started_at' => now(),
            'status' => 'in_progress',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('table_exam_attempt')->where('id', $attemptId)->first();
    }

    /**
     * Load questions and grouped answers for an exam.
     *
     * @param int $examId
     *
     * @return array
     */
    private function loadExamQuestionsAndAnswers(int $examId): array
    {
        $questions = DB::table('table_exam_question')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        $questionIds = $questions->pluck('id')->toArray();
        $answers = DB::table('table_exam_answer')
            ->whereIn('question_id', $questionIds)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('question_id');

        return compact('questions', 'answers');
    }
}

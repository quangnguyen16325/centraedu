<?php

namespace App\Handler\SV;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SvExamFinalHandler
{
    /**
     * Load published final exam sessions and student attempts for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getAvailableSessionsData(string $masv): array
    {
        $lhpIds = DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->pluck('idlop')
            ->toArray();

        $sessions = collect();

        if (!empty($lhpIds)) {
            $sessions = DB::table('table_exam_final_session as s')
                ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
                ->leftJoin('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
                ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
                ->where(function ($q) use ($lhpIds) {
                    $q->whereIn('s.lophocphan_id', $lhpIds)
                        ->orWhereNull('s.lophocphan_id');
                })
                ->where('e.status', 'published')
                ->select(
                    's.*',
                    'e.title as exam_title',
                    'e.duration_minutes',
                    'e.pass_score',
                    'e.total_score',
                    'e.shuffle_questions',
                    'e.shuffle_options',
                    'lhp.tenlop',
                    'hp.tenhocphan',
                    'hp.mahocphan'
                )
                ->orderBy('s.start_time', 'desc')
                ->get();
        }

        $openSessions = DB::table('table_exam_final_session as s')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->whereNull('s.lophocphan_id')
            ->where('e.status', 'published')
            ->select(
                's.*',
                'e.title as exam_title',
                'e.duration_minutes',
                'e.pass_score',
                'e.total_score',
                'e.shuffle_questions',
                'e.shuffle_options',
                'hp.tenhocphan',
                'hp.mahocphan'
            )
            ->addSelect(DB::raw("'' as tenlop"))
            ->orderBy('s.start_time', 'desc')
            ->get();

        $allSessionIds = $sessions->pluck('id')->toArray();

        foreach ($openSessions as $openSession) {
            if (!in_array($openSession->id, $allSessionIds)) {
                $sessions->push($openSession);
            }
        }

        $sessionIds = $sessions->pluck('id')->toArray();
        $attempts = collect();

        if (!empty($sessionIds)) {
            $attempts = DB::table('table_exam_final_attempt')
                ->where('masv', $masv)
                ->whereIn('session_id', $sessionIds)
                ->orderBy('start_time', 'desc')
                ->get()
                ->groupBy('session_id');
        }

        return compact('sessions', 'attempts', 'masv');
    }

    /**
     * Validate session window and start or resume a student's final exam attempt.
     *
     * @param int $sessionId
     * @param string $masv
     * @param string|null $ipAddress
     *
     * @return array
     */
    public function startOrResumeAttempt(int $sessionId, string $masv, ?string $ipAddress): array
    {
        $session = DB::table('table_exam_final_session as s')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->where('s.id', $sessionId)
            ->select(
                's.id as session_id',
                's.exam_final_id',
                's.lophocphan_id',
                's.start_time',
                's.end_time',
                's.max_attempts',
                's.status',
                's.duration_override',
                's.location',
                'e.id as exam_id',
                'e.title',
                'e.duration_minutes',
                'e.total_score',
                'e.pass_score',
                'e.shuffle_questions',
                'e.shuffle_options',
                'hp.tenhocphan',
                'hp.mahocphan'
            )
            ->first();

        if (!$session) {
            return ['status' => 'not_found'];
        }

        $now = Carbon::now();
        $start = Carbon::parse($session->start_time);
        $end = Carbon::parse($session->end_time);

        if ($now->lt($start)) {
            return [
                'status' => 'error',
                'message' => 'Chưa đến giờ thi. Bắt đầu lúc: ' . $start->format('d/m/Y H:i'),
            ];
        }

        if ('closed' === $session->status || $now->gt($end)) {
            return [
                'status' => 'error',
                'message' => 'Suất thi đã kết thúc.',
            ];
        }

        $existingAttempts = DB::table('table_exam_final_attempt')
            ->where('session_id', $sessionId)
            ->where('masv', $masv)
            ->orderBy('start_time', 'desc')
            ->get();

        $completedCount = $existingAttempts->whereIn('status', ['submitted', 'graded'])->count();

        if ($completedCount >= $session->max_attempts) {
            return [
                'status' => 'error',
                'message' => 'Bạn đã hết lượt thi (' . $session->max_attempts . ' lượt).',
            ];
        }

        $currentAttempt = $existingAttempts->where('status', 'in_progress')->first();

        if (!$currentAttempt) {
            $attemptId = DB::table('table_exam_final_attempt')->insertGetId([
                'session_id' => $sessionId,
                'masv' => $masv,
                'start_time' => $now,
                'status' => 'in_progress',
                'answers' => json_encode([]),
                'ip_address' => $ipAddress,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $currentAttempt = DB::table('table_exam_final_attempt')->where('id', $attemptId)->first();
        }

        $duration = $session->duration_override ?? $session->duration_minutes;
        $questions = DB::table('table_exam_final_question as eq')
            ->join('table_question_bank as qb', 'eq.question_bank_id', '=', 'qb.id')
            ->where('eq.exam_final_id', $session->exam_id)
            ->select(
                'eq.id as eq_id',
                'eq.score',
                'eq.sort_order',
                'qb.id as question_id',
                'qb.question_text',
                'qb.question_type',
                'qb.options',
                'qb.explanation'
            )
            ->orderBy('eq.sort_order')
            ->get();

        if ($session->shuffle_questions) {
            $questions = $questions->shuffle();
        }

        $savedAnswers = json_decode($currentAttempt->answers ?? '{}', true) ?: [];
        $savedAnswers = array_filter($savedAnswers, fn ($k) => !str_starts_with((string)$k, '__'), ARRAY_FILTER_USE_KEY);

        $attemptStart = Carbon::parse($currentAttempt->start_time);
        $deadline = min(
            $attemptStart->copy()->addMinutes($duration)->timestamp,
            $end->timestamp
        );
        $remainingSeconds = max(0, $deadline - $now->timestamp);

        return [
            'status' => 'ok',
            'data' => compact('session', 'currentAttempt', 'questions', 'savedAnswers', 'remainingSeconds', 'duration'),
        ];
    }

    /**
     * Auto-save a single answer on an in-progress final exam attempt.
     *
     * @param int $attemptId
     * @param string|null $masv
     * @param mixed $questionId
     * @param mixed $answer
     *
     * @return array|null
     */
    public function saveAttemptAnswer(int $attemptId, ?string $masv, $questionId, $answer): ?array
    {
        $attempt = DB::table('table_exam_final_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return null;
        }

        $answers = json_decode($attempt->answers ?? '{}', true) ?: [];
        $answers[$questionId] = $answer;

        DB::table('table_exam_final_attempt')->where('id', $attemptId)->update([
            'answers' => json_encode($answers),
            'updated_at' => now(),
        ]);

        return ['ok' => true, 'saved' => count($answers)];
    }

    /**
     * Submit and auto-grade objective questions for a final exam attempt.
     *
     * @param int $attemptId
     * @param string $masv
     * @param int $tabSwitches
     *
     * @return string
     */
    public function submitAttempt(int $attemptId, string $masv, int $tabSwitches): string
    {
        $attempt = DB::table('table_exam_final_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->first();

        if (!$attempt) {
            return 'not_found';
        }

        if (in_array($attempt->status, ['submitted', 'graded'], true)) {
            return 'already_submitted';
        }

        $session = DB::table('table_exam_final_session as s')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->where('s.id', $attempt->session_id)
            ->select('s.id as session_id', 'e.id as exam_id', 'e.pass_score', 'e.total_score')
            ->first();

        $questions = DB::table('table_exam_final_question as eq')
            ->join('table_question_bank as qb', 'eq.question_bank_id', '=', 'qb.id')
            ->where('eq.exam_final_id', $session->exam_id)
            ->select(
                'eq.id as eq_id',
                'eq.score',
                'qb.id as question_id',
                'qb.question_type',
                'qb.options',
                'qb.correct_answer'
            )
            ->get();

        $answers = json_decode($attempt->answers ?? '{}', true) ?: [];
        $totalScore = 0;
        $hasEssay = false;

        foreach ($questions as $question) {
            $qAnswer = $answers[$question->question_id] ?? null;

            if ('essay' === $question->question_type) {
                $hasEssay = true;
                continue;
            }

            if ('true_false' === $question->question_type) {
                $correct = strtolower(trim($question->correct_answer ?? ''));
                $given = strtolower(trim((string)($qAnswer ?? '')));

                if ($given === $correct) {
                    $totalScore += $question->score;
                }
            } else {
                $opts = json_decode($question->options, true) ?: [];
                $correctIdx = null;

                foreach ($opts as $index => $opt) {
                    if ($opt['is_correct'] ?? false) {
                        $correctIdx = (string)$index;
                        break;
                    }
                }

                if (null !== $qAnswer && (string)$qAnswer === $correctIdx) {
                    $totalScore += $question->score;
                }
            }
        }

        DB::table('table_exam_final_attempt')->where('id', $attemptId)->update([
            'end_time' => now(),
            'score' => round($totalScore, 2),
            'status' => $hasEssay ? 'submitted' : 'graded',
            'tab_switches' => $tabSwitches,
            'updated_at' => now(),
        ]);

        return 'submitted';
    }

    /**
     * Load final exam attempt results for a student.
     *
     * @param int $attemptId
     * @param string $masv
     *
     * @return array|null
     */
    public function getAttemptResultData(int $attemptId, string $masv): ?array
    {
        $attempt = DB::table('table_exam_final_attempt')
            ->where('id', $attemptId)
            ->where('masv', $masv)
            ->first();

        if (!$attempt) {
            return null;
        }

        $session = DB::table('table_exam_final_session as s')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->where('s.id', $attempt->session_id)
            ->select(
                's.*',
                'e.*',
                's.id as session_id',
                'e.id as exam_id',
                'hp.tenhocphan',
                'hp.mahocphan'
            )
            ->first();

        $questions = DB::table('table_exam_final_question as eq')
            ->join('table_question_bank as qb', 'eq.question_bank_id', '=', 'qb.id')
            ->where('eq.exam_final_id', $session->exam_id)
            ->select(
                'eq.id as eq_id',
                'eq.score',
                'eq.sort_order',
                'qb.id as question_id',
                'qb.question_text',
                'qb.question_type',
                'qb.options',
                'qb.correct_answer',
                'qb.explanation'
            )
            ->orderBy('eq.sort_order')
            ->get();

        $answers = json_decode($attempt->answers ?? '{}', true) ?: [];

        return compact('attempt', 'session', 'questions', 'answers');
    }
}

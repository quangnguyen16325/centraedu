<?php

namespace App\Services\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * AiGradingService
 *
 * Grades essay / long-answer quiz questions using Gemini API.
 * Falls back gracefully if no API key is configured.
 *
 * Usage:
 *   AiGradingService::gradeAttempt($attemptId);
 *   // or
 *   $result = (new AiGradingService())->gradeQuestion($question, $answer, $maxScore);
 */
class AiGradingService
{
    /** Gemini model to use */
    private const MODEL = 'gemini-2.0-flash';

    /** Types that this service can grade */
    public const GRADABLE_TYPES = ['long_answer', 'short_answer', 'essay'];

    private string $apiKey;
    private string $apiBase;

    public function __construct()
    {
        $this->apiKey  = config('services.gemini.key', env('GEMINI_API_KEY', ''));
        $this->apiBase = 'https://generativelanguage.googleapis.com/v1beta/models/' . self::MODEL . ':generateContent';
    }

    /** ------------------------------------------------------------------ */

    /**
     * Grade all essay questions in a submitted attempt.
     * Updates table_center_quiz_attempt with ai_grade JSON and recalculated score.
     *
     * @return object { score, ai_grades: [], error?: string }
     */
    public static function gradeAttempt(int $attemptId): object
    {
        return (new static())->processAttempt($attemptId);
    }

    /**
     * Check if AI grading is available (API key configured).
     */
    public static function isAvailable(): bool
    {
        $key = config('services.gemini.key', env('GEMINI_API_KEY', ''));
        return !empty($key);
    }

    /** ------------------------------------------------------------------ */

    public function processAttempt(int $attemptId): object
    {
        $attempt = DB::table('table_center_quiz_attempt')->find($attemptId);
        if (!$attempt) {
            return (object)['score' => 0, 'ai_grades' => [], 'error' => 'Attempt not found'];
        }

        $quiz      = DB::table('table_center_quiz')->find($attempt->quiz_id);
        $questions = DB::table('table_center_quiz_question')
            ->where('quiz_id', $attempt->quiz_id)
            ->get();

        $submitted  = $attempt->answers ? json_decode($attempt->answers, true) : [];
        $aiGrades   = $attempt->ai_grades ? json_decode($attempt->ai_grades, true) : [];
        $totalScore = 0;
        $maxPossible = 0;

        $changed = false;

        foreach ($questions as $q) {
            $pointPerQ = $this->getPointPerQuestion($quiz, $q, count($questions));
            $maxPossible += $pointPerQ;

            if (!in_array($q->type, self::GRADABLE_TYPES)) {
                // Already auto-graded (MC) — carry existing score
                $answers = DB::table('table_center_quiz_answer')
                    ->where('question_id', $q->id)->get();

                $correctIds = $answers->where('is_correct', 1)->pluck('id')->toArray();
                $userAns    = $submitted[$q->id] ?? null;
                $userIds    = is_array($userAns) ? $userAns : ($userAns ? [$userAns] : []);
                sort($correctIds); sort($userIds);
                $isCorrect  = ($userIds === $correctIds) && !empty($correctIds);
                $totalScore += $isCorrect ? $pointPerQ : 0;
                continue;
            }

            // Essay/short answer — grade via AI if not already done
            if (isset($aiGrades[$q->id])) {
                $totalScore += $aiGrades[$q->id]['score'] ?? 0;
                continue;
            }

            $userAnswer = $submitted[$q->id] ?? null;
            if (empty($userAnswer)) {
                $aiGrades[$q->id] = ['score' => 0, 'feedback' => 'Chua tra loi', 'by' => 'ai'];
                $changed = true;
                continue;
            }

            // Call Gemini
            $gradeResult = $this->gradeQuestion($q->content, (string)$userAnswer, $pointPerQ, $q->explanation ?? null);
            $aiGrades[$q->id] = [
                'score'    => round($gradeResult->score, 2),
                'feedback' => $gradeResult->feedback,
                'by'       => 'ai',
                'model'    => self::MODEL,
                'graded_at' => now()->toIso8601String(),
            ];
            $totalScore += $gradeResult->score;
            $changed = true;
        }

        // Re-normalize to 10-point scale
        $finalScore = $maxPossible > 0
            ? round(($totalScore / $maxPossible) * 10, 1)
            : 0;

        if ($changed) {
            DB::table('table_center_quiz_attempt')->where('id', $attemptId)->update([
                'score'         => $finalScore,
                'ai_grades'     => json_encode($aiGrades),
                'ai_graded_at'  => now(),
                'updated_at'    => now(),
                // Mark as submitted if still in_progress
                'status'        => 'submitted',
                'submitted_at'  => $attempt->submitted_at ?? now(),
            ]);
        }

        return (object)[
            'score'     => $finalScore,
            'ai_grades' => $aiGrades,
        ];
    }

    /**
     * Grade a single essay question with Gemini.
     *
     * @return object { score: float, feedback: string }
     */
    public function gradeQuestion(string $question, string $answer, float $maxScore, ?string $rubric = null): object
    {
        if (!$this->apiKey) {
            Log::warning('[AiGrading] No API key configured — skipping AI grade');
            return (object)['score' => 0, 'feedback' => 'AI cham diem chua duoc cau hinh. Admin se cham thu cong.'];
        }

        $rubricHint = $rubric ? "\nGoi y dap an / rubric: {$rubric}" : '';

        $prompt = <<<PROMPT
Ban la giao vien cham bai. Hay cham diem cau tra loi sau theo thang {$maxScore} diem.

Cau hoi: {$question}{$rubricHint}

Cau tra loi cua hoc vien:
{$answer}

Yeu cau:
- Cham diem tu 0 den {$maxScore} (co the la so thap phan, vi du 2.5)
- Nhan xet ngan gon bang tieng Viet (toi da 2 cau)
- Chi tra ve JSON theo dung dinh dang sau, KHONG them gi khac:
{"score": <so_diem>, "feedback": "<nhan_xet>"}
PROMPT;

        try {
            $response = Http::withoutVerifying()
                ->timeout(20)
                ->post("{$this->apiBase}?key={$this->apiKey}", [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]]
                    ],
                    'generationConfig' => [
                        'temperature'     => 0.2,
                        'maxOutputTokens' => 256,
                    ],
                ]);

            if (!$response->successful()) {
                Log::error('[AiGrading] API error', ['status' => $response->status(), 'body' => $response->body()]);
                return (object)['score' => 0, 'feedback' => 'Loi AI (HTTP ' . $response->status() . '). Admin se cham thu cong.'];
            }

            $text = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
            // Extract JSON from response
            preg_match('/\{.*\}/s', $text, $matches);
            if (empty($matches)) {
                Log::warning('[AiGrading] Could not parse response', ['text' => $text]);
                return (object)['score' => 0, 'feedback' => 'AI khong tra ve ket qua hop le.'];
            }

            $parsed = json_decode($matches[0], true);
            $score  = min((float)($parsed['score'] ?? 0), $maxScore);
            $feedback = $parsed['feedback'] ?? 'AI da cham diem.';

            return (object)['score' => $score, 'feedback' => $feedback];

        } catch (\Throwable $e) {
            Log::error('[AiGrading] Exception: ' . $e->getMessage());
            return (object)['score' => 0, 'feedback' => 'Loi ket noi AI. Admin se cham thu cong.'];
        }
    }

    /**
     * Estimate point per question (equal distribution or from schema).
     */
    private function getPointPerQuestion(object $quiz, object $question, int $total): float
    {
        if (property_exists($question, 'points') && $question->points > 0) {
            return (float)$question->points;
        }
        // Fallback: equal split of total_score
        $totalScore = $quiz->total_score ?? 10;
        return $total > 0 ? ($totalScore / $total) : 0;
    }
}

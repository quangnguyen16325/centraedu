<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Repository\Center\ExamRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterExamAttemptExecutionService
{
    public const MANUAL_GRADING_TYPES = KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES;

    public function __construct(
        private readonly CenterExamSchemaAndSectionService $schemaAndSectionService,
        private readonly CenterExamQuestionAuthoringService $questionAuthoringService,
        private readonly CenterExamAttemptStateService $attemptStateService,
        private readonly CenterExamJlptResultService $jlptResultService,
        private readonly CenterExamStudentAccessService $studentAccessService,
        private readonly ExamRepository $examRepository,
        private readonly CenterExamOutcomeService $outcomeService,
        private readonly CenterStudentEventNotificationService $studentEventNotificationService,
        private readonly JftExamService $jftExamService,
        private readonly CenterLeadSyncService $leadSyncService
    ) {
    }

    /**
     * @param int $examId
     * @param string $masv
     *
     * @return int
     */
    public function getAttemptCount(int $examId, string $masv): int
    {
        return DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)->where('masv', $masv)->count();
    }

    /**
     * @param int $examId
     * @param string $masv
     *
     * @return int
     */
    public function getSubmittedAttemptCount(int $examId, string $masv): int
    {
        return DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->where('masv', $masv)
            ->whereIn('status', ['submitted', 'graded'])
            ->count();
    }

    /**
     * Check if an attempt is still within the valid time limit.
     *
     * @param object $attempt
     *
     * @return bool
     */
    public function isAttemptWithinTimeLimit(object $attempt): bool
    {
        $exam = $this->schemaAndSectionService->getById($attempt->exam_id);

        if (!$exam) {
            return false;
        }

        $now = now();

        if ($exam->end_time && $now->gt(Carbon::parse($exam->end_time)->addSeconds(120))) {
            return false;
        }

        $duration = (int)($exam->duration_minutes ?? 0);

        if ($duration > 0) {
            $deadline = Carbon::parse($attempt->started_at)->addMinutes($duration)->addSeconds(120);

            if ($now->gt($deadline)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param int $examId
     * @param string $masv
     *
     * @return object|null
     */
    public function getInProgressAttempt(int $examId, string $masv): ?object
    {
        return DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->orderByDesc('updated_at')
            ->first();
    }

    /**
     * Build a teacher's unsaved program exam preview.
     *
     * @param int $examId
     * @param int $programId
     *
     * @return array
     */
    public function getTeacherProgramPreviewData(int $examId, int $programId, ?callable $previewQuestionsResolver = null): array
    {
        $exam = $this->schemaAndSectionService->getById($examId);
        abort_unless($exam, 404);
        $questions = ($previewQuestionsResolver ? $previewQuestionsResolver($examId) : $this->questionAuthoringService->getQuestions($examId));

        return [
            'exam' => $exam,
            'questions' => $questions,
            'trialQuestionToken' => encrypt(json_encode([
                'exam_id' => $examId,
                'questions' => $questions->values()->all(),
            ], JSON_THROW_ON_ERROR)),
            'sortSections' => $this->schemaAndSectionService->getSections($examId),
            'mondais' => $this->questionAuthoringService->getExamMondais($examId),
            'attempt' => (object)[
                'id' => 0,
                'started_at' => now()->toDateTimeString(),
            ],
            'attemptId' => 0,
            'hvBase' => '/admincp/center',
            'previewMode' => true,
            'previewBackUrl' => route('center.gv.program.detail', ['id' => $programId]),
        ];
    }

    /**
     * Evaluate a teacher's program exam trial without saving an attempt.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return array
     */
    public function getTeacherProgramTrialResultData(Request $request, int $examId, ?callable $previewQuestionsResolver = null): array
    {
        $input = $request->validate([
            'answers' => 'nullable|array',
            'trial_question_token' => 'required|string',
        ]);
        $programId = $request->integer('program_id');
        $answers = $input['answers'] ?? [];
        $exam = $this->schemaAndSectionService->getById($examId);
        abort_unless($exam, 404);

        try {
            $snapshot = json_decode(decrypt($input['trial_question_token']));
        } catch (DecryptException $exception) {
            abort(422);
        }
        abort_unless(is_object($snapshot) && (int)($snapshot->exam_id ?? 0) === $examId && is_array($snapshot->questions ?? null), 422);
        $questions = collect($snapshot->questions)->filter(fn ($question) => is_object($question) && isset($question->id))->values();
        $result = (object)$this->evaluateAttemptResult(
            $examId,
            $answers,
            null,
            $exam,
            null,
            $this->schemaAndSectionService->filterScorableAttemptQuestions($questions)
        );
        $attempt = (object)[
            'id' => 0,
            'exam_id' => $examId,
            'status' => 'submitted',
            'participant_type' => 'teacher',
            'submitted_at' => now()->toDateTimeString(),
            'score' => $result->score_percent ?? 0,
            'manual_grades' => '[]',
        ];

        return [
            'exam' => $exam,
            'result' => $result,
            'attempt' => $attempt,
            'attemptId' => 0,
            'hvBase' => '/gv/center',
            'backUrl' => route('center.gv.program.learn', ['id' => $programId]),
            'canShowImmediateResult' => $this->studentAccessService->canShowImmediateResult($exam, $attempt),
            'canShowExplanation' => $this->studentAccessService->canShowExplanationsAfterSubmit($exam),
            'questions' => $questions,
            'submittedAnswers' => $answers,
            'resultPresentation' => $this->jlptResultService->buildResultPresentationData($exam, $result, $questions, $answers),
        ];
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function getAttemptById(int $id): ?object
    {
        return DB::table('table_center_exam_attempt')->where('id', $id)->first();
    }

    /**
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentAttemptById(int $id, string $masv): ?object
    {
        return DB::table('table_center_exam_attempt')
            ->where('id', $id)
            ->where('masv', $masv)
            ->first();
    }

    /**
     * @param int $examId
     *
     * @return array
     */
    public function getAttempts(int $examId): array
    {
        return DB::table('table_center_exam_attempt AS a')
            ->leftJoin('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->leftJoin('table_center_leads AS l', 'a.lead_id', '=', 'l.id')
            ->where('a.exam_id', $examId)
            ->select(
                'a.*',
                'sv.hodem',
                'sv.ten',
                DB::raw('l.ho_ten AS lead_name'),
                'l.email AS lead_email',
                'l.phone AS lead_phone'
            )
            ->orderBy('a.submitted_at', 'desc')
            ->get()->toArray();
    }

    /**
     * @param int $id
     * @param string $guestAccessToken
     *
     * @return object|null
     */
    public function getGuestAttemptById(int $id, string $guestAccessToken): ?object
    {
        return DB::table('table_center_exam_attempt')
            ->where('id', $id)
            ->where('participant_type', 'guest')
            ->where('guest_access_token', $guestAccessToken)
            ->first();
    }

    /**
     * @param int $attemptId
     * @param array $submittedAnswers
     *
     * @return object|null
     */
    public function submitAttempt(int $attemptId, array $submittedAnswers, ?callable $questionsForAttemptResolver = null): object
    {
        $attempt = DB::table('table_center_exam_attempt')->where('id', $attemptId)->first();

        if (!$attempt) {
            abort(404);
        }

        $exam = $this->schemaAndSectionService->getById((int)$attempt->exam_id);
        $submittedAnswers = $this->jftExamService?->submissionAnswers($exam, $attempt, $submittedAnswers) ?? $submittedAnswers;
        $questions = $this->schemaAndSectionService->filterScorableAttemptQuestions(
            ($questionsForAttemptResolver ? $questionsForAttemptResolver : fn (int $eId, int $aId) => $this->questionAuthoringService->getQuestions($eId))((int)$attempt->exam_id, $attemptId)
        );
        $evaluation = $this->evaluateAttemptResult(
            (int)$attempt->exam_id,
            $submittedAnswers,
            $attemptId,
            $exam,
            null,
            $questions
        );

        $this->persistSubmittedAttemptEvaluation($attemptId, $submittedAnswers, $evaluation);

        return (object)$evaluation;
    }

    /**
     * Submit one attempt and score only the selected question ids.
     *
     * @param int $attemptId
     * @param array $submittedAnswers
     * @param array<int> $questionIds
     *
     * @return object
     */
    public function submitAttemptByQuestionIds(int $attemptId, array $submittedAnswers, array $questionIds, ?callable $questionsForAttemptResolver = null): object
    {
        $attempt = DB::table('table_center_exam_attempt')->where('id', $attemptId)->first();

        if (!$attempt) {
            abort(404);
        }

        $allowedQuestionIds = collect($questionIds)
            ->map(fn ($questionId) => (int)$questionId)
            ->filter(fn ($questionId) => $questionId > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($allowedQuestionIds)) {
            return $this->submitAttempt($attemptId, $submittedAnswers);
        }

        $questions = $this->schemaAndSectionService->filterScorableAttemptQuestions(
            ($questionsForAttemptResolver ? $questionsForAttemptResolver : fn (int $eId, int $aId) => $this->questionAuthoringService->getQuestions($eId))((int)$attempt->exam_id, $attemptId)
                ->filter(fn ($question) => in_array((int)$question->id, $allowedQuestionIds, true))
        );

        $exam = $this->schemaAndSectionService->getById((int)$attempt->exam_id);
        $submittedAnswers = $this->jftExamService?->submissionAnswers($exam, $attempt, $submittedAnswers) ?? $submittedAnswers;
        $evaluation = $this->evaluateAttemptResult(
            (int)$attempt->exam_id,
            $submittedAnswers,
            $attemptId,
            $exam,
            null,
            $questions
        );

        $this->persistSubmittedAttemptEvaluation($attemptId, $submittedAnswers, $evaluation);

        return (object)$evaluation;
    }

    /**
     * @param int $examId
     * @param array $submittedAnswers
     *
     * @return array
     */
    public function gradeObjective(int $examId, array $submittedAnswers, ?int $attemptId = null, ?callable $questionsForAttemptResolver = null): array
    {
        $questions = $this->schemaAndSectionService->filterScorableAttemptQuestions(
            $attemptId ? ($questionsForAttemptResolver ? $questionsForAttemptResolver : fn (int $eId, int $aId) => $this->questionAuthoringService->getQuestions($eId))($examId, $attemptId) : $this->questionAuthoringService->getQuestions($examId)
        );

        $correct = 0;
        $totalQuestions = $questions->count();
        $objectiveQuestions = 0;
        $totalPoints = 0.0;
        $earnedPoints = 0.0;

        foreach ($questions as $question) {
            if (in_array((string)($question->type ?? ''), self::MANUAL_GRADING_TYPES, true)) {
                continue;
            }

            $objectiveQuestions++;
            $totalPoints += (float)($question->points ?? 0);
            $selected = $submittedAnswers[$question->id] ?? null;

            if (null === $selected) {
                continue;
            }

            if ($this->outcomeService->isQuestionAnswerCorrect($question, $selected)) {
                $correct++;
                $earnedPoints += (float)($question->points ?? 0);
            }
        }

        return [
            'correct_count' => $correct,
            'total_questions' => $totalQuestions,
            'objective_questions' => $objectiveQuestions,
            'earned_points' => round($earnedPoints, 4),
            'total_points' => round($totalPoints, 4),
        ];
    }

    /**
     * Evaluate one attempt against total-score and sectional pass thresholds.
     *
     * @param int $examId
     * @param array $submittedAnswers
     * @param int|null $attemptId
     * @param object|null $exam
     * @param array|null $manualGrades
     * @param Collection|null $questions
     *
     * @return array
     */
    public function evaluateAttemptResult(
        int $examId,
        array $submittedAnswers,
        ?int $attemptId = null,
        ?object $exam = null,
        ?array $manualGrades = null,
        ?Collection $questions = null,
        ?callable $questionsForAttemptResolver = null
    ): array {
        return $this->outcomeService->evaluate(
            $exam ?: $this->schemaAndSectionService->getById($examId),
            $questions ?: $this->schemaAndSectionService->filterScorableAttemptQuestions(
                $attemptId ? ($questionsForAttemptResolver ? $questionsForAttemptResolver : fn (int $eId, int $aId) => $this->questionAuthoringService->getQuestions($eId))($examId, $attemptId) : $this->questionAuthoringService->getQuestions($examId)
            ),
            $this->schemaAndSectionService->getSections($examId),
            $submittedAnswers,
            $manualGrades
        );
    }

    /**
     * @param int $attemptId
     * @return array|null
     */
    public function getAttemptReview(int $attemptId, ?callable $questionsForAttemptResolver = null): ?array
    {
        $attempt = $this->getAttemptById($attemptId);

        if (!$attempt) {
            return null;
        }

        $submittedAnswers = $this->attemptStateService->extractAttemptAnswers($attempt);
        $questions = $this->filterAttemptReviewQuestions(
            $attempt,
            ($questionsForAttemptResolver ? $questionsForAttemptResolver : fn (int $eId, int $aId) => $this->questionAuthoringService->getQuestions($eId))((int)$attempt->exam_id, $attemptId),
            $submittedAnswers
        );

        return [
            'attempt' => $attempt,
            'questions' => $questions,
            'submitted' => $submittedAnswers,
        ];
    }

    /**
     * Persist one submitted attempt using the evaluated result payload.
     *
     * @param int $attemptId
     * @param array $submittedAnswers
     * @param array $evaluation
     *
     * @return void
     */
    private function persistSubmittedAttemptEvaluation(int $attemptId, array $submittedAnswers, array $evaluation): void
    {
        $updates = [
            'answers' => json_encode($submittedAnswers),
            'score' => (float)($evaluation['score_percent'] ?? 0),
            'correct_count' => (int)($evaluation['correct_count'] ?? 0),
            'total_questions' => (int)($evaluation['total_questions'] ?? 0),
            'status' => 'submitted',
            'submitted_at' => now(),
            'updated_at' => now(),
        ];

        if (DB::getSchemaBuilder()->hasColumn('table_center_exam_attempt', 'mc_score_earned')) {
            $updates['mc_score_earned'] = (float)($evaluation['objective_earned_points'] ?? 0);
        }

        if (DB::getSchemaBuilder()->hasColumn('table_center_exam_attempt', 'essay_score_earned')) {
            $updates['essay_score_earned'] = (float)($evaluation['essay_earned_points'] ?? 0);
        }

        if (DB::getSchemaBuilder()->hasColumn('table_center_exam_attempt', 'grading_status')) {
            $updates['grading_status'] = !empty($evaluation['is_pending_manual_grading'])
                ? 'pending_essay'
                : 'fully_graded';
        }

        $previousStatus = DB::table('table_center_exam_attempt')->where('id', $attemptId)->value('status');

        DB::table('table_center_exam_attempt')
            ->where('id', $attemptId)
            ->update($updates);

        $this->leadSyncService->syncMockTestAttemptSubmission($attemptId);
        $this->studentEventNotificationService?->notifyExamCompleted($attemptId, null === $previousStatus ? null : (string)$previousStatus);
    }

    /**
     * Filter review questions for one attempt.
     *
     * @param object $attempt
     * @param Collection $questions
     * @param array $submittedAnswers
     *
     * @return Collection
     */
    private function filterAttemptReviewQuestions(object $attempt, Collection $questions, array $submittedAnswers): Collection
    {
        $reviewQuestionIds = $this->extractAttemptReviewQuestionIds($attempt);

        if (empty($reviewQuestionIds)) {
            $reviewQuestionIds = $this->inferAttemptReviewQuestionIds($attempt, $questions, $submittedAnswers);
        }

        if (empty($reviewQuestionIds)) {
            return $questions->values();
        }

        return $questions
            ->filter(fn ($question) => in_array((int)($question->id ?? 0), $reviewQuestionIds, true))
            ->values();
    }

    /**
     * Extract stored review question ids from attempt answers metadata.
     *
     * @param object $attempt
     *
     * @return array<int>
     */
    private function extractAttemptReviewQuestionIds(object $attempt): array
    {
        $meta = $this->attemptStateService->extractAttemptReviewMeta($attempt);

        return $meta['selected_question_ids'] ?? [];
    }

    /**
     * Infer review question ids for legacy part-based attempts.
     *
     * @param object $attempt
     * @param Collection $questions
     * @param array $submittedAnswers
     *
     * @return array<int>
     */
    private function inferAttemptReviewQuestionIds(object $attempt, Collection $questions, array $submittedAnswers): array
    {
        $scorableQuestions = $this->schemaAndSectionService->filterScorableAttemptQuestions($questions);
        $scorableIds = $scorableQuestions
            ->pluck('id')
            ->map(fn ($questionId) => (int)$questionId)
            ->all();

        $answeredQuestionIds = collect(array_keys($submittedAnswers))
            ->map(fn ($questionId) => is_numeric($questionId) ? (int)$questionId : 0)
            ->filter(fn ($questionId) => $questionId > 0 && in_array($questionId, $scorableIds, true))
            ->unique()
            ->values()
            ->all();

        if (empty($answeredQuestionIds)) {
            return [];
        }

        $questionsById = $scorableQuestions->keyBy(fn ($question) => (int)($question->id ?? 0));
        $requiredSectionCodes = collect($answeredQuestionIds)
            ->map(function ($questionId) use ($questionsById) {
                $question = $questionsById->get($questionId);

                return trim((string)($question->section_code ?? ''));
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($requiredSectionCodes)) {
            return $answeredQuestionIds;
        }

        $sectionQuestionIds = $questions
            ->filter(function ($question) use ($requiredSectionCodes) {
                $sectionCode = trim((string)($question->section_code ?? ''));

                return '' !== $sectionCode && in_array($sectionCode, $requiredSectionCodes, true);
            })
            ->pluck('id')
            ->map(fn ($questionId) => (int)$questionId)
            ->unique()
            ->values()
            ->all();

        $targetTotal = max(0, (int)($attempt->total_questions ?? 0));

        if ($targetTotal <= 0) {
            return $sectionQuestionIds;
        }

        $sectionCounts = $scorableQuestions
            ->groupBy(fn ($question) => trim((string)($question->section_code ?? '')))
            ->map(fn ($items, $sectionCode) => '' === $sectionCode ? 0 : $items->count())
            ->filter(fn ($count, $sectionCode) => '' !== (string)$sectionCode && $count > 0)
            ->all();

        $requiredTotal = collect($requiredSectionCodes)
            ->sum(fn ($sectionCode) => (int)($sectionCounts[$sectionCode] ?? 0));

        if ($requiredTotal === $targetTotal) {
            return $sectionQuestionIds;
        }

        $remainingSectionCounts = collect($sectionCounts)
            ->except($requiredSectionCodes)
            ->all();
        $remainingTarget = $targetTotal - $requiredTotal;
        $extraSectionCodes = $this->jlptResultService->resolveSectionCombination(array_keys($remainingSectionCounts), $remainingSectionCounts, $remainingTarget);

        if (empty($extraSectionCodes)) {
            return $sectionQuestionIds;
        }

        $selectedSectionCodes = array_values(array_unique(array_merge($requiredSectionCodes, $extraSectionCodes)));

        return $questions
            ->filter(function ($question) use ($selectedSectionCodes) {
                $sectionCode = trim((string)($question->section_code ?? ''));

                return '' !== $sectionCode && in_array($sectionCode, $selectedSectionCodes, true);
            })
            ->pluck('id')
            ->map(fn ($questionId) => (int)$questionId)
            ->unique()
            ->values()
            ->all();
    }
}

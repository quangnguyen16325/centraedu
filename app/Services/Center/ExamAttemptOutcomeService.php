<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use App\Repository\Center\CenterReferralRepository;
use Illuminate\Support\Collection;

class ExamAttemptOutcomeService
{
    public function __construct(
        private readonly CenterReferralRepository $repository,
        private readonly CenterExamOutcomeService $outcomeService
    ) {
    }

    /**
     * Evaluate stored attempts with batched immutable question context.
     *
     * @param Collection $attempts
     *
     * @return array
     */
    public function evaluate(Collection $attempts): array
    {
        $submitted = $attempts->filter(static fn (object $attempt): bool => in_array(
            (string)$attempt->status, BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES, true
        ));
        $context = $submitted->isNotEmpty() ? $this->repository->reportQuestionContext($submitted) : null;
        $submittedIds = $submitted->keyBy('id');
        $results = [];

        foreach ($attempts as $attempt) {
            $status = CenterExamResultConstants::RESULT_STATUS_ABSENT;
            $evaluation = [];

            if ($submittedIds->has($attempt->id)) {
                $status = CenterExamResultConstants::RESULT_STATUS_NEED_GRADING;
                $questions = $this->outcomeService->scorableQuestions(
                    $context['snapshots']->get($attempt->id, $context['questions']->get($attempt->exam_id, collect()))
                );
                $answers = json_decode((string)($attempt->answers ?? ''), true);
                $manualGrades = json_decode((string)($attempt->manual_grades ?? ''), true);

                if (($attempt->grading_status ?? null) !== CenterExamResultConstants::GRADING_STATUS_PENDING_ESSAY
                    && null !== ($attempt->score ?? null)
                ) {
                    if ($questions->isNotEmpty() && is_array($answers)) {
                        $evaluation = $this->outcomeService->evaluate(
                            $attempt, $questions, $context['sections']->get($attempt->exam_id, collect()),
                            $answers, is_array($manualGrades) ? $manualGrades : []
                        );
                    } elseif ('jlpt_like' !== ($attempt->framework_code ?? null)
                        && (float)($attempt->total_score ?? 0) > 0
                        && (null !== ($attempt->pass_points ?? null) || null !== ($attempt->pass_score ?? null))
                    ) {
                        $maxScore = (float)$attempt->total_score;
                        $earned = null !== ($attempt->mc_score_earned ?? null) || null !== ($attempt->essay_score_earned ?? null)
                            ? (float)($attempt->mc_score_earned ?? 0) + (float)($attempt->essay_score_earned ?? 0)
                            : (float)$attempt->score * $maxScore / 100;
                        $passPoints = null !== ($attempt->pass_points ?? null)
                            ? (float)$attempt->pass_points : (float)$attempt->pass_score * $maxScore / 100;
                        $evaluation = ['is_passed' => $earned + 0.0001 >= $passPoints];
                    }

                    if (isset($evaluation['is_passed'])) {
                        $status = $evaluation['is_passed']
                            ? CenterExamResultConstants::RESULT_STATUS_PASSED
                            : CenterExamResultConstants::RESULT_STATUS_FAILED;
                    }
                }
            } elseif (($attempt->grading_status ?? null) === CenterExamResultConstants::GRADING_STATUS_PENDING_ESSAY) {
                $status = CenterExamResultConstants::RESULT_STATUS_NEED_GRADING;
            }

            $results[(int)$attempt->id] = ['status' => $status, 'evaluation' => $evaluation];
        }

        return $results;
    }
}

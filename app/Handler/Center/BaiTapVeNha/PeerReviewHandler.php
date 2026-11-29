<?php

namespace App\Handler\Center\BaiTapVeNha;

use App\Repository\Center\BaiTapVeNhaRepository;
use App\Services\Center\AiGradingService;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PeerReviewHandler
{
    public const MIN_REVIEWS = 2;

    /**
     * Create a new handler instance.
     *
     * @param AiGradingService $aiGradingService
     * @param BaiTapVeNhaRepository $repository
     *
     * @return void
     */
    public function __construct(
        private readonly AiGradingService $aiGradingService,
        private readonly BaiTapVeNhaRepository $repository
    ) {
    }

    /**
     * Assign peer reviewers for a homework.
     *
     * @param int $baiTapId
     * @param int $numReviewers
     *
     * @return int
     */
    public function assignReviewers(int $baiTapId, int $numReviewers = self::MIN_REVIEWS): int
    {
        $submissions = DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $baiTapId)
            ->get(['id', 'masv']);

        if ($submissions->count() < 2) {
            return 0;
        }

        $total = $submissions->count();
        $created = 0;

        foreach ($submissions as $index => $submission) {
            $reviewers = collect();
            $offset = 1;

            while ($reviewers->count() < $numReviewers && $offset <= $total) {
                $reviewer = $submissions->get(($index + $offset) % $total);

                if ($reviewer && $reviewer->masv !== $submission->masv) {
                    $reviewers->push($reviewer);
                }

                $offset++;
            }

            foreach ($reviewers as $reviewer) {
                $exists = DB::table('table_center_peer_assignment')
                    ->where('submission_id', $submission->id)
                    ->where('reviewer_masv', $reviewer->masv)
                    ->exists();

                if (!$exists) {
                    DB::table('table_center_peer_assignment')->insert([
                        'submission_id' => $submission->id,
                        'reviewee_masv' => $submission->masv,
                        'reviewer_masv' => $reviewer->masv,
                        'bai_tap_id' => $baiTapId,
                        'status' => 'pending',
                        'due_at' => now()->addDays(3),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $created++;
                }
            }

            DB::table('table_center_bai_tap_nop')
                ->where('id', $submission->id)
                ->update([
                    'peer_review_status' => 'assigned',
                    'updated_at' => now(),
                ]);
        }

        return $created;
    }

    /**
     * Get peer review dashboard homework list.
     *
     * @return LengthAwarePaginator
     */
    public function getDashboardBaiTaps(): LengthAwarePaginator
    {
        $homeworks = $this->repository->getPeerReviewDashboard();

        $homeworks->getCollection()->transform(function (object $homework): object {
            $homework->due_date = $homework->han_nop
                ? Carbon::parse($homework->han_nop)->format('d/m/Y')
                : '—';
            $homework->is_overdue = $homework->han_nop
                ? Carbon::parse($homework->han_nop)->isPast()
                : false;

            return $homework;
        });

        return $homeworks;
    }

    /**
     * Get assigned reviews for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getAssignedReviews(string $masv): Collection
    {
        return DB::table('table_center_peer_assignment AS pa')
            ->join('table_center_bai_tap_nop AS nop', 'pa.submission_id', '=', 'nop.id')
            ->join('table_center_bai_tap AS bt', 'nop.bai_tap_id', '=', 'bt.id')
            ->leftJoin('table_center_peer_review AS pr', function ($join) use ($masv) {
                $join->on('pr.submission_id', '=', 'pa.submission_id')
                    ->where('pr.reviewer_masv', $masv)
                    ->where('pr.status', 'submitted');
            })
            ->where('pa.reviewer_masv', $masv)
            ->where('pa.status', 'pending')
            ->select(
                'pa.id AS assignment_id',
                'pa.submission_id',
                'pa.reviewee_masv',
                'pa.due_at',
                'bt.id AS bai_tap_id',
                'bt.ten AS title',
                'bt.rubric',
                'nop.noi_dung_bai_lam',
                'nop.file_dinh_kem',
                DB::raw('IF(pr.id IS NOT NULL, 1, 0) AS da_review')
            )
            ->get();
    }

    /**
     * Get peer-reviewed submissions for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getMySubmissionsWithPeerStatus(string $masv): Collection
    {
        return DB::table('table_center_bai_tap_nop AS nop')
            ->join('table_center_bai_tap AS bt', 'nop.bai_tap_id', '=', 'bt.id')
            ->where('nop.masv', $masv)
            ->where('bt.grade_method', 'peer')
            ->select(
                'nop.*',
                'bt.ten AS title',
                'bt.rubric',
                DB::raw("(SELECT COUNT(*) FROM table_center_peer_review WHERE submission_id = nop.id AND status = 'submitted') AS review_count"),
                DB::raw('(SELECT COUNT(*) FROM table_center_peer_assignment WHERE submission_id = nop.id) AS total_assigned')
            )
            ->get();
    }

    /**
     * Submit a peer review.
     *
     * @param int $assignmentId
     * @param string $reviewerMasv
     * @param array $rubricScores
     * @param string $comment
     *
     * @return bool
     */
    public function submitReview(int $assignmentId, string $reviewerMasv, array $rubricScores, string $comment = ''): bool
    {
        $assignment = DB::table('table_center_peer_assignment')
            ->where('id', $assignmentId)
            ->where('reviewer_masv', $reviewerMasv)
            ->first();

        if (!$assignment) {
            return false;
        }

        $baiTap = $assignment->bai_tap_id
            ? DB::table('table_center_bai_tap')->find($assignment->bai_tap_id)
            : null;
        $rubric = $baiTap && $baiTap->rubric ? json_decode($baiTap->rubric, true) : [];
        $maxScore = 10;
        $total = $this->calcRubricScore($rubricScores, $rubric, $maxScore);

        $reviewId = DB::table('table_center_peer_review')->insertGetId([
            'submission_id' => $assignment->submission_id,
            'reviewer_masv' => $reviewerMasv,
            'reviewee_masv' => $assignment->reviewee_masv,
            'rubric_scores' => json_encode($rubricScores, JSON_UNESCAPED_UNICODE),
            'total_score' => $total,
            'max_score' => $maxScore,
            'comment' => $comment,
            'status' => 'submitted',
            'submitted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('table_center_peer_assignment')
            ->where('id', $assignmentId)
            ->update([
                'status' => 'done',
                'updated_at' => now(),
            ]);

        $this->tryAggregateScore($assignment->submission_id);

        return (bool)$reviewId;
    }

    /**
     * Aggregate peer review score when ready.
     *
     * @param int $submissionId
     *
     * @return void
     */
    public function tryAggregateScore(int $submissionId): void
    {
        $reviews = DB::table('table_center_peer_review')
            ->where('submission_id', $submissionId)
            ->where('status', 'submitted')
            ->get();
        $assignment = DB::table('table_center_peer_assignment')
            ->where('submission_id', $submissionId)
            ->first();
        $dueExpired = $assignment && $assignment->due_at && now()->isAfter($assignment->due_at);

        if ($reviews->count() >= self::MIN_REVIEWS || ($dueExpired && $reviews->count() >= 1)) {
            $avgScore = round($reviews->avg('total_score'), 1);
            $feedback = $reviews->map(function ($review) {
                return "• {$review->reviewer_masv}: " . number_format($review->total_score, 1) . '/10'
                    . ($review->comment ? " - {$review->comment}" : '');
            })->join("\n");

            DB::table('table_center_bai_tap_nop')
                ->where('id', $submissionId)
                ->update([
                    'diem' => $avgScore,
                    'peer_final_score' => $avgScore,
                    'peer_feedback' => $feedback,
                    'peer_review_status' => 'done',
                    'updated_at' => now(),
                ]);

            return;
        }

        if (!$dueExpired || 0 !== $reviews->count()) {
            return;
        }

        $submission = DB::table('table_center_bai_tap_nop')->find($submissionId);

        if (!$submission || !AiGradingService::isAvailable()) {
            return;
        }

        $baiTap = DB::table('table_center_bai_tap')->find($submission->bai_tap_id);

        if (!$baiTap) {
            return;
        }

        $result = $this->aiGradingService->gradeQuestion(
            $baiTap->ten ?? $baiTap->title ?? '',
            $submission->noi_dung_bai_lam ?? '',
            10,
            $baiTap->rubric ?? ''
        );

        DB::table('table_center_bai_tap_nop')
            ->where('id', $submissionId)
            ->update([
                'diem' => $result->score,
                'peer_final_score' => $result->score,
                'peer_feedback' => '[AI Fallback] ' . $result->feedback,
                'peer_review_status' => 'done',
                'updated_at' => now(),
            ]);
    }

    /**
     * Get received reviews for a submission.
     *
     * @param int $submissionId
     *
     * @return Collection
     */
    public function getReceivedReviews(int $submissionId): Collection
    {
        return DB::table('table_center_peer_review')
            ->where('submission_id', $submissionId)
            ->where('status', 'submitted')
            ->orderBy('submitted_at')
            ->get();
    }

    /**
     * Load peer review form context for an assigned student reviewer.
     *
     * @param int $assignmentId
     * @param string|null $masv
     *
     * @return array|null
     */
    public function getReviewFormContext(int $assignmentId, ?string $masv): ?array
    {
        $assignment = DB::table('table_center_peer_assignment')
            ->where('id', $assignmentId)
            ->where('reviewer_masv', $masv)
            ->first();

        if (!$assignment) {
            return null;
        }

        $existing = DB::table('table_center_peer_review')
            ->where('submission_id', $assignment->submission_id)
            ->where('reviewer_masv', $masv)
            ->where('status', 'submitted')
            ->first();

        if ($existing) {
            return ['already_submitted' => true];
        }

        $submission = DB::table('table_center_bai_tap_nop')
            ->where('id', $assignment->submission_id)
            ->first();

        $baiTap = $assignment->bai_tap_id
            ? DB::table('table_center_bai_tap')->find($assignment->bai_tap_id)
            : null;

        $rubric = ($baiTap && $baiTap->rubric) ? json_decode($baiTap->rubric, true) : [];

        return [
            'already_submitted' => false,
            'assignment' => $assignment,
            'submission' => $submission,
            'baiTap' => $baiTap,
            'rubric' => $rubric,
        ];
    }

    /**
     * Load received peer review result context for a student submission.
     *
     * @param int $submissionId
     * @param string|null $masv
     *
     * @return array|null
     */
    public function getStudentSubmissionResultContext(int $submissionId, ?string $masv): ?array
    {
        $submission = DB::table('table_center_bai_tap_nop')
            ->where('id', $submissionId)
            ->where('masv', $masv)
            ->first();

        if (!$submission) {
            return null;
        }

        $baiTap = DB::table('table_center_bai_tap')->find($submission->bai_tap_id);
        $reviews = $this->getReceivedReviews($submissionId);
        $rubric = ($baiTap && $baiTap->rubric) ? json_decode($baiTap->rubric, true) : [];

        return [
            'submission' => $submission,
            'baiTap' => $baiTap,
            'reviews' => $reviews,
            'rubric' => $rubric,
        ];
    }

    /**
     * Calculate rubric score.
     *
     * @param array $scores
     * @param array $rubric
     * @param float $maxTotal
     *
     * @return float
     */
    private function calcRubricScore(array $scores, array $rubric, float $maxTotal): float
    {
        if (empty($rubric)) {
            return !empty($scores) ? min(array_sum($scores) / count($scores), $maxTotal) : 0;
        }

        $totalWeight = array_sum(array_column($rubric, 'max'));
        $earned = 0;

        foreach ($rubric as $criterion) {
            $id = $criterion['id'] ?? $criterion['label'] ?? null;
            $max = $criterion['max'] ?? 1;
            $earned += min($scores[$id] ?? 0, $max);
        }

        return $totalWeight > 0
            ? round(($earned / $totalWeight) * $maxTotal, 1)
            : 0;
    }
}

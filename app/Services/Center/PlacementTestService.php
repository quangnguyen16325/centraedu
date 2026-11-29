<?php

namespace App\Services\Center;

use App\Constants\PlacementTestConstants;
use App\Repository\Center\PlacementTestRepository;
use Carbon\CarbonImmutable;

class PlacementTestService
{
    public const STATUS_AVAILABLE = 'available';

    public const STATUS_PRIVATE = 'private';

    public const STATUS_NOT_STARTED = 'not_started';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_INVALID_EXAM = 'invalid_exam';

    public const DEFAULT_IMAGE = PlacementTestConstants::DEFAULT_IMAGE;

    public function __construct(
        private readonly PlacementTestRepository $repository
    ) {
    }

    /**
     * Check if a placement test is currently accessible to candidates.
     *
     * @param object $test
     *
     * @return array
     */
    public function checkTestAvailability(object $test): array
    {
        $status = strtolower((string)($test->status ?? ''));
        $isPublic = !in_array($status, ['private', 'draft'], true) && (!isset($test->is_public) || (bool)$test->is_public);

        if (!$isPublic) {
            return [
                'status' => self::STATUS_PRIVATE,
                'can_take' => false,
                'title' => 'Bài kiểm tra đang ở chế độ riêng tư',
                'message' => 'Bài kiểm tra này hiện đang đóng hoặc ở chế độ riêng tư. Vui lòng liên hệ Phòng Đào Tạo để được hỗ trợ.',
            ];
        }

        $now = CarbonImmutable::now();
        $startAt = !empty($test->start_at) ? CarbonImmutable::parse($test->start_at) : null;
        $endAt = !empty($test->end_at) ? CarbonImmutable::parse($test->end_at) : null;

        if ($startAt && $now->lt($startAt)) {
            return [
                'status' => self::STATUS_NOT_STARTED,
                'can_take' => false,
                'title' => 'Chưa đến thời gian mở đề',
                'message' => 'Bài kiểm tra chưa đến thời gian mở. Thời gian mở dự kiến: ' . $startAt->format('H:i d/m/Y') . '.',
                'open_time' => $startAt->format('H:i d/m/Y'),
            ];
        }

        if ($endAt && $now->gt($endAt)) {
            return [
                'status' => self::STATUS_EXPIRED,
                'can_take' => false,
                'title' => 'Đã kết thúc thời gian mở đề',
                'message' => 'Bài kiểm tra đã kết thúc thời gian mở đề lúc ' . $endAt->format('H:i d/m/Y') . '.',
                'close_time' => $endAt->format('H:i d/m/Y'),
            ];
        }

        if (empty($test->exam_id) || empty($test->linked_exam_id)) {
            return [
                'status' => self::STATUS_INVALID_EXAM,
                'can_take' => false,
                'title' => 'Đề thi đang chuẩn bị',
                'message' => 'Bài kiểm tra chưa được liên kết đề thi khả dụng. Vui lòng thử lại sau.',
            ];
        }

        return [
            'status' => self::STATUS_AVAILABLE,
            'can_take' => true,
            'title' => 'Sẵn sàng làm bài',
            'message' => 'Bài kiểm tra đang mở.',
        ];
    }

    /**
     * Check whether a candidate is allowed to start or retake an entrance test.
     *
     * @param object $test
     * @param string|null $email
     * @param string|null $masv
     *
     * @return array
     */
    public function canCandidateTakeTest(object $test, ?string $email, ?string $masv): array
    {
        $maxAttempts = (int)($test->exam_max_attempts ?? 1);

        if ($maxAttempts <= 0) {
            $maxAttempts = 1;
        }

        $submittedCount = $this->repository->countCandidateSubmittedAttempts((int)$test->id, $email, $masv);

        if ($submittedCount >= $maxAttempts) {
            return [
                'allowed' => false,
                'message' => 'Bạn đã hoàn thành bài kiểm tra này (tối đa ' . $maxAttempts . ' lượt làm bài).',
                'submitted_count' => $submittedCount,
                'max_attempts' => $maxAttempts,
            ];
        }

        return [
            'allowed' => true,
            'message' => 'Hợp lệ',
            'submitted_count' => $submittedCount,
            'max_attempts' => $maxAttempts,
        ];
    }

    /**
     * Determine pass/fail outcome and percentage.
     *
     * @param float $score
     * @param float $maxScore
     * @param float $passScore
     * @param int $correctCount
     * @param int $totalQuestions
     *
     * @return array
     */
    public function evaluateOutcome(
        float $score,
        float $maxScore,
        float $passScore,
        int $correctCount,
        int $totalQuestions
    ): array {
        $effectivePassScore = $passScore > 0 ? $passScore : 50.0;
        $isPassed = $score >= $effectivePassScore;

        $accuracyPercentage = $totalQuestions > 0
            ? round(($correctCount / $totalQuestions) * 100, 1)
            : ($maxScore > 0 ? round(($score / $maxScore) * 100, 1) : 0.0);

        return [
            'is_passed' => $isPassed,
            'status' => $isPassed ? 'passed' : 'failed',
            'status_label' => $isPassed ? 'Đạt' : 'Chưa đạt',
            'accuracy_percentage' => $accuracyPercentage,
            'score' => $score,
            'max_score' => $maxScore,
            'pass_score' => $effectivePassScore,
        ];
    }

    /**
     * Resolve image URL with default fallback.
     *
     * @param string|null $imageUrl
     *
     * @return string
     */
    public function resolveImageUrl(?string $imageUrl): string
    {
        $trimmed = trim((string)$imageUrl);

        return '' !== $trimmed ? $trimmed : self::DEFAULT_IMAGE;
    }
}

<?php

namespace App\Handler\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Constants\CenterLeadConstants;
use App\Services\Center\ExamResultEmailService;
use App\Validators\Request\AdminVanHanhValidator;
use App\Services\Center\PendingMockExamAttemptService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminPendingMockExamAttemptHandler
{
    public function __construct(
        private readonly PendingMockExamAttemptService $service,
        private readonly KiemTraCuoiHocPhanHandler $examHandler,
        private readonly ExamResultEmailService $emailService,
        private readonly AdminVanHanhValidator $validator
    ) {
    }

    /**
     * Build pending mock attempt page data.
     *
     * @param Request|null $request
     *
     * @return array
     */
    public function getIndexData(?Request $request = null): array
    {
        $scope = $request ? $this->validator->validatePendingExamScope($request) : [];
        $participantType = $scope['participant_type'] ?? null;
        $allAttempts = $this->service->getExpiredAttempts($participantType);
        $total = $allAttempts->count();
        $withAnswers = $allAttempts->where('answer_count', '>', 0)->count();
        $withEmail = $allAttempts
            ->filter(fn ($attempt) => '' !== trim((string)($attempt->participant_email ?? '')))
            ->count();

        $perPage = 20;
        $page = max(1, (int)($request ? $request->input('page', 1) : LengthAwarePaginator::resolveCurrentPage()));
        $offset = ($page - 1) * $perPage;
        $itemsForCurrentPage = $allAttempts->slice($offset, $perPage)->values();

        $attempts = new LengthAwarePaginator(
            $itemsForCurrentPage,
            $total,
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request ? $request->query() : request()->query(),
            ]
        );

        return [
            'attempts' => $attempts,
            'participantType' => $participantType,
            'scopeLabel' => match ($participantType) {
                CenterLeadConstants::PARTICIPANT_TYPE_GUEST => 'Khách vãng lai',
                CenterLeadConstants::PARTICIPANT_TYPE_STUDENT => 'Học viên trung tâm',
                default => 'Tất cả người thi',
            },
            'stats' => [
                'total' => $total,
                'with_answers' => $withAnswers,
                'with_email' => $withEmail,
            ],
        ];
    }

    /**
     * Grade expired pending mock attempts.
     *
     * @param string $action
     * @param array $selectedAttemptIds
     * @param bool $sendEmail
     * @param Request|null $request
     *
     * @return array
     */
    public function grade(string $action, array $selectedAttemptIds = [], bool $sendEmail = false, ?Request $request = null): array
    {
        $scope = $request ? $this->validator->validatePendingExamScope($request) : [];
        $expiredAttempts = $this->service->getExpiredAttempts($scope['participant_type'] ?? null);
        $allowedAttemptIds = $expiredAttempts->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->all();
        $targetAttemptIds = 'all' === $action
            ? $allowedAttemptIds
            : collect($selectedAttemptIds)
                ->map(fn ($id) => (int)$id)
                ->filter(fn (int $id) => in_array($id, $allowedAttemptIds, true))
                ->values()
                ->all();

        if (empty($targetAttemptIds)) {
            return [
                'graded_count' => 0,
                'email_sent_count' => 0,
                'email_failed_count' => 0,
                'message' => 'Không có bài thi hợp lệ để chấm.',
            ];
        }

        $gradedCount = 0;
        $emailSentCount = 0;
        $emailFailedCount = 0;

        foreach ($targetAttemptIds as $attemptId) {
            $attempt = $this->examHandler->getAttemptById($attemptId);

            if (!$attempt || 'in_progress' !== (string)($attempt->status ?? '')) {
                continue;
            }

            $answers = $this->examHandler->extractAttemptAnswers($attempt);
            $this->examHandler->submitAttempt($attemptId, $answers);
            $gradedCount++;

            if (!$sendEmail) {
                continue;
            }

            $emailResult = $this->emailService->sendResultEmailForAttempt($attemptId);

            if ($emailResult['ok'] ?? false) {
                $emailSentCount++;
            } else {
                $emailFailedCount++;
            }
        }

        return [
            'graded_count' => $gradedCount,
            'email_sent_count' => $emailSentCount,
            'email_failed_count' => $emailFailedCount,
            'message' => $this->buildGradeMessage($gradedCount, $emailSentCount, $emailFailedCount),
        ];
    }

    /**
     * Build grading result message.
     *
     * @param int $gradedCount
     * @param int $emailSentCount
     * @param int $emailFailedCount
     *
     * @return string
     */
    private function buildGradeMessage(int $gradedCount, int $emailSentCount, int $emailFailedCount): string
    {
        $message = "Đã chấm {$gradedCount} bài thi chưa submit.";

        if ($emailSentCount > 0 || $emailFailedCount > 0) {
            $message .= " Đã gửi {$emailSentCount} email";

            if ($emailFailedCount > 0) {
                $message .= ", {$emailFailedCount} email chưa gửi được";
            }

            $message .= '.';
        }

        return $message;
    }
}

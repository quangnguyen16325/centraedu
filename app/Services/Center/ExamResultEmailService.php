<?php

namespace App\Services\Center;

use App\Jobs\SendExamResultEmailJob;
use App\Mail\JlptMockTestResultMail;
use App\Repository\Center\ExamResultEmailRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ExamResultEmailService
{
    public function __construct(
        private readonly ExamResultEmailRepository $repository,
        private readonly ExamResultPresentationService $presentation
    ) {
    }

    /**
     * Queue result email and update tracking fields.
     *
     * @param int $attemptId
     *
     * @return array
     */
    public function sendResultEmailForAttempt(int $attemptId): array
    {
        try {
            $attempt = $this->repository->getAttemptForEmail($attemptId);
            $eligibilityError = $this->resolveEligibilityError($attempt);

            if (null !== $eligibilityError) {
                return $this->errorResult($eligibilityError);
            }

            $mail = $this->buildResultMail($attemptId, $attempt);

            if (!$this->repository->reserveResultEmailSend($attemptId, now())) {
                return $this->errorResult('Email kết quả đã được gửi trước đó.');
            }

            try {
                Mail::to($this->resolveRecipientEmail($attempt))->queue($mail);
            } catch (Throwable $e) {
                $this->repository->clearResultEmailSent($attemptId);

                throw $e;
            }

            return [
                'ok' => true,
                'flash_key' => 'flash_message',
                'message' => 'Đã gửi email kết quả và cập nhật trạng thái.',
            ];
        } catch (Throwable $e) {
            Log::error('Send result email failed: ' . $e->getMessage());

            return $this->errorResult('Không thể gửi email kết quả. Vui lòng kiểm tra cấu hình mail.');
        }
    }

    /**
     * Reserve result email and dispatch it to the background queue.
     *
     * @param int $attemptId
     *
     * @return array
     */
    public function queueResultEmailForAttempt(int $attemptId): array
    {
        try {
            $attempt = $this->repository->getAttemptForEmail($attemptId);
            $eligibilityError = $this->resolveEligibilityError($attempt);

            if (null !== $eligibilityError) {
                return $this->errorResult($eligibilityError);
            }

            if (!$this->repository->reserveResultEmailSend($attemptId, now())) {
                return $this->errorResult('Email kết quả đã được gửi trước đó.');
            }

            try {
                SendExamResultEmailJob::dispatch($attemptId);
            } catch (Throwable $e) {
                $this->repository->clearResultEmailSent($attemptId);

                throw $e;
            }

            return [
                'ok' => true,
                'flash_key' => 'flash_message',
                'message' => 'Đã đưa email kết quả vào hàng đợi gửi.',
            ];
        } catch (Throwable $e) {
            Log::error('Queue result email failed: ' . $e->getMessage(), ['attempt_id' => $attemptId]);

            return $this->errorResult('Không thể đưa email kết quả vào hàng đợi gửi.');
        }
    }

    /**
     * Build the result PDF and send the reserved email.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function deliverResultEmail(int $attemptId): void
    {
        $attempt = $this->repository->getAttemptForEmail($attemptId);

        if (!$attempt) {
            return;
        }

        $email = $this->resolveRecipientEmail($attempt);

        if ('' === $email) {
            $this->releaseResultEmailReservation($attemptId);

            return;
        }

        Mail::to($email)->send($this->buildResultMail($attemptId, $attempt));
        $this->repository->markResultEmailSent($attemptId, now());
    }

    /**
     * Release the reservation so the email can be sent again.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function releaseResultEmailReservation(int $attemptId): void
    {
        $this->repository->clearResultEmailSent($attemptId);
    }

    /**
     * Resolve why an attempt cannot receive the result email.
     *
     * @param object|null $attempt
     *
     * @return string|null
     */
    private function resolveEligibilityError(?object $attempt): ?string
    {
        if (!$attempt) {
            return 'Không tìm thấy lượt thi.';
        }

        if ((bool)($attempt->result_email_sent ?? false)) {
            return 'Email kết quả đã được gửi trước đó.';
        }

        if (!in_array((string)($attempt->status ?? ''), ['submitted', 'graded'], true)) {
            return 'Chỉ gửi email cho lượt thi đã nộp bài hoặc đã chấm.';
        }

        if (!$this->isMockTestResultEmailSupported($attempt)) {
            return 'Bài thi này chưa hỗ trợ mẫu email kết quả thi thử.';
        }

        if ('' === $this->resolveRecipientEmail($attempt)) {
            return 'Học viên chưa có email nhận kết quả.';
        }

        return null;
    }

    /**
     * Build the result mailable with its PDF data.
     *
     * @param int $attemptId
     * @param object $attempt
     *
     * @return JlptMockTestResultMail
     */
    private function buildResultMail(int $attemptId, object $attempt): JlptMockTestResultMail
    {
        $emailPayload = $this->presentation->buildDocument($attemptId);

        return new JlptMockTestResultMail(
            $this->resolveRecipientName($attempt),
            $emailPayload['level'] ?: $this->resolveJlptLevel($attempt),
            $emailPayload['total_score_display'],
            $emailPayload['section_scores'],
            Carbon::parse($attempt->submitted_at ?? now())->format('d/m/Y'),
            $emailPayload['questionReviewItems'],
            [
                'name' => $emailPayload['brandName'],
                'website' => $emailPayload['brandWebsite'],
                'logo_path' => $emailPayload['brandLogoPath'],
            ],
            [
                'family' => $emailPayload['examFamily'],
                'label' => $emailPayload['examLabel'],
                'band' => $emailPayload['resultBand'],
            ]
        );
    }

    /**
     * Check supported result email template.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function isMockTestResultEmailSupported(object $attempt): bool
    {
        $title = mb_strtolower((string)($attempt->title ?? ''));

        return 'mock_test' === (string)($attempt->exam_kind ?? '')
            || 'jlpt_like' === (string)($attempt->framework_code ?? '')
            || str_contains($title, 'jlpt');
    }

    /**
     * Resolve recipient email.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveRecipientEmail(object $attempt): string
    {
        $email = 'guest' === (string)($attempt->participant_type ?? '')
            ? ($attempt->lead_email ?? '')
            : ($attempt->student_email ?? '');

        return trim((string)$email);
    }

    /**
     * Resolve recipient display name.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveRecipientName(object $attempt): string
    {
        if ('guest' === (string)($attempt->participant_type ?? '')) {
            return trim((string)($attempt->lead_ho_ten ?? '')) ?: 'ban';
        }

        return trim((string)(($attempt->hodem ?? '') . ' ' . ($attempt->ten_sv ?? ''))) ?: 'ban';
    }

    /**
     * Resolve JLPT level label.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveJlptLevel(object $attempt): string
    {
        $sources = [
            $attempt->level_code ?? '',
            $attempt->title ?? '',
        ];

        foreach ($sources as $source) {
            $value = trim((string)$source);

            if ('' === $value) {
                continue;
            }

            if (preg_match('/N[^1-5]*([1-5])/i', $value, $matches)) {
                return 'N' . $matches[1];
            }
        }

        return 'JLPT';
    }

    /**
     * Build a failed send result.
     *
     * @param string $message
     *
     * @return array
     */
    private function errorResult(string $message): array
    {
        return [
            'ok' => false,
            'flash_key' => 'flash_error',
            'message' => $message,
        ];
    }
}

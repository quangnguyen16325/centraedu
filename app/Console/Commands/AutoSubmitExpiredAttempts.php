<?php

namespace App\Console\Commands;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Services\Center\ExamResultEmailService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AutoSubmitExpiredAttempts extends Command
{
    private const GRACE_SECONDS = 180;

    private const RESULT_EMAIL_WINDOW_HOURS = 24;

    protected $signature = 'app:auto-submit-expired-attempts {--dry-run : Show expired attempts without submitting} {--limit=100 : Maximum attempts to scan per run}';

    protected $description = 'Auto-submit expired center exam attempts and queue result emails';

    public function __construct(
        private readonly KiemTraCuoiHocPhanHandler $examHandler,
        private readonly ExamResultEmailService $emailService
    ) {
        parent::__construct();
    }

    /**
     * Auto-submit expired in-progress attempts.
     *
     * @return int
     */
    public function handle(): int
    {
        $dryRun = (bool)$this->option('dry-run');
        $limit = max(1, (int)$this->option('limit'));
        $submittedCount = 0;
        $emailQueuedCount = 0;
        $emailSkippedCount = 0;
        $emailStaleCount = 0;
        $failedCount = 0;

        foreach ($this->getCandidateAttempts($limit) as $candidate) {
            if (!$this->isExpired($candidate)) {
                continue;
            }

            if ($dryRun) {
                $this->line("Expired attempt #{$candidate->id} for exam #{$candidate->exam_id}");

                continue;
            }

            try {
                $submitted = $this->submitExpiredAttempt((int)$candidate->id);

                if (!$submitted) {
                    continue;
                }

                $submittedCount++;

                if (!$this->isWithinResultEmailWindow($candidate)) {
                    $emailStaleCount++;
                    Log::info('Auto-submit skipped stale result email.', [
                        'attempt_id' => (int)$candidate->id,
                        'deadline' => $this->resolveDeadline($candidate)?->toDateTimeString(),
                    ]);

                    continue;
                }

                $emailResult = $this->emailService->queueResultEmailForAttempt((int)$candidate->id);

                if ($emailResult['ok'] ?? false) {
                    $emailQueuedCount++;
                } else {
                    $emailSkippedCount++;
                    Log::info('Auto-submit result email was not sent.', [
                        'attempt_id' => (int)$candidate->id,
                        'message' => $emailResult['message'] ?? null,
                    ]);
                }
            } catch (Throwable $e) {
                $failedCount++;
                Log::error('Auto-submit expired attempt failed: ' . $e->getMessage(), [
                    'attempt_id' => (int)$candidate->id,
                    'exception' => $e,
                ]);
            }
        }

        $this->info("Auto-submit done. Submitted: {$submittedCount}, emails queued: {$emailQueuedCount}, emails skipped: {$emailSkippedCount}, stale emails skipped: {$emailStaleCount}, failed: {$failedCount}.");

        return self::SUCCESS;
    }

    /**
     * Get in-progress attempts that can be checked for expiry.
     *
     * @param int $limit
     *
     * @return Collection
     */
    private function getCandidateAttempts(int $limit): Collection
    {
        return DB::table('table_center_exam_attempt AS attempt')
            ->join('table_center_exam AS exam', 'attempt.exam_id', '=', 'exam.id')
            ->where('attempt.status', 'in_progress')
            ->whereNotNull('attempt.started_at')
            ->where('exam.duration_minutes', '>', 0)
            ->select(
                'attempt.*',
                'exam.duration_minutes',
                'exam.end_time AS exam_end_time'
            )
            ->orderBy('attempt.started_at')
            ->orderBy('attempt.id')
            ->limit($limit)
            ->get();
    }

    /**
     * Submit one expired attempt if it is still in progress.
     *
     * @param int $attemptId
     *
     * @return bool
     */
    private function submitExpiredAttempt(int $attemptId): bool
    {
        return DB::transaction(function () use ($attemptId) {
            $attempt = DB::table('table_center_exam_attempt AS attempt')
                ->join('table_center_exam AS exam', 'attempt.exam_id', '=', 'exam.id')
                ->where('attempt.id', $attemptId)
                ->select(
                    'attempt.*',
                    'exam.duration_minutes',
                    'exam.end_time AS exam_end_time'
                )
                ->lockForUpdate()
                ->first();

            if (!$attempt || 'in_progress' !== (string)($attempt->status ?? '') || !$this->isExpired($attempt)) {
                return false;
            }

            $answers = $this->examHandler->extractAttemptAnswers($attempt);
            $reviewMeta = $this->examHandler->extractAttemptReviewMeta($attempt);
            $selectedQuestionIds = $reviewMeta['selected_question_ids'] ?? [];

            if (!empty($selectedQuestionIds)) {
                $this->examHandler->submitAttemptByQuestionIds($attemptId, $answers, $selectedQuestionIds);
            } else {
                $this->examHandler->submitAttempt($attemptId, $answers);
            }

            return true;
        }, 3);
    }

    /**
     * Check whether the attempt has passed its deadline.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function isExpired(object $attempt): bool
    {
        if ($this->hasFinishedSectionState($attempt)) {
            return true;
        }

        $deadline = $this->resolveDeadline($attempt);

        return null !== $deadline && now()->gt($deadline);
    }

    /**
     * Check whether the attempt deadline is recent enough to send the result email.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function isWithinResultEmailWindow(object $attempt): bool
    {
        $deadline = $this->resolveDeadline($attempt);

        return null !== $deadline && $deadline->gte(now()->subHours(self::RESULT_EMAIL_WINDOW_HOURS));
    }

    /**
     * Resolve the attempt deadline including grace time.
     *
     * @param object $attempt
     *
     * @return Carbon|null
     */
    private function resolveDeadline(object $attempt): ?Carbon
    {
        if (empty($attempt->started_at)) {
            return null;
        }

        $durationMinutes = max(0, (int)($attempt->duration_minutes ?? 0));

        if ($durationMinutes <= 0) {
            return null;
        }

        $deadline = Carbon::parse((string)$attempt->started_at)
            ->addMinutes($durationMinutes)
            ->addSeconds(self::GRACE_SECONDS);

        if (!empty($attempt->exam_end_time)) {
            $examEnd = Carbon::parse((string)$attempt->exam_end_time)
                ->addSeconds(self::GRACE_SECONDS);

            if ($examEnd->lt($deadline)) {
                $deadline = $examEnd;
            }
        }

        return $deadline;
    }

    /**
     * Check whether the attempt section state has finished.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function hasFinishedSectionState(object $attempt): bool
    {
        $state = json_decode((string)($attempt->section_state_json ?? ''), true);

        return is_array($state) && true === (bool)($state['is_finished'] ?? false);
    }
}

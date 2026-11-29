<?php

namespace App\Jobs;

use App\Services\Center\ExamResultEmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendExamResultEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;
    public array $backoff = [60, 180, 600];

    /**
     * Create a new job instance.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function __construct(
        private readonly int $attemptId
    ) {
        $this->onConnection(config('queue.exam_mail_connection'));
        $this->onQueue('exam-mail');
        $this->afterCommit();
    }

    /**
     * Execute the job.
     *
     * @param ExamResultEmailService $emailService
     *
     * @return void
     */
    public function handle(ExamResultEmailService $emailService): void
    {
        $emailService->deliverResultEmail($this->attemptId);
    }

    /**
     * Release the email reservation after all retries failed.
     *
     * @param Throwable $exception
     *
     * @return void
     */
    public function failed(Throwable $exception): void
    {
        app(ExamResultEmailService::class)->releaseResultEmailReservation($this->attemptId);

        Log::error('Send exam result email job failed: ' . $exception->getMessage(), [
            'attempt_id' => $this->attemptId,
        ]);
    }
}

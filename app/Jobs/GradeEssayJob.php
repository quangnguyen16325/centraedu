<?php

namespace App\Jobs;

use App\Services\Center\AiGradingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * GradeEssayJob
 *
 * Dispatched when a quiz attempt with grade_method='ai' is submitted.
 * With QUEUE_CONNECTION=sync it runs immediately in the same request.
 * With QUEUE_CONNECTION=database/redis it runs async in the background.
 */
class GradeEssayJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(public readonly int $attemptId) {}

    public function handle(): void
    {
        Log::info("[GradeEssayJob] Grading attempt #{$this->attemptId}");

        // Mark as grading in progress
        DB::table('table_center_quiz_attempt')
            ->where('id', $this->attemptId)
            ->update(['ai_grading_status' => 'processing', 'updated_at' => now()]);

        try {
            $result = AiGradingService::gradeAttempt($this->attemptId);

            DB::table('table_center_quiz_attempt')
                ->where('id', $this->attemptId)
                ->update([
                    'ai_grading_status' => 'done',
                    'score'             => $result->score,
                    'updated_at'        => now(),
                ]);

            Log::info("[GradeEssayJob] Done — attempt #{$this->attemptId} score={$result->score}");

        } catch (\Throwable $e) {
            Log::error("[GradeEssayJob] Failed: " . $e->getMessage());

            DB::table('table_center_quiz_attempt')
                ->where('id', $this->attemptId)
                ->update(['ai_grading_status' => 'failed', 'updated_at' => now()]);

            throw $e; // Will trigger retry
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("[GradeEssayJob] All retries failed for attempt #{$this->attemptId}: " . $exception->getMessage());

        DB::table('table_center_quiz_attempt')
            ->where('id', $this->attemptId)
            ->update(['ai_grading_status' => 'failed', 'updated_at' => now()]);
    }
}

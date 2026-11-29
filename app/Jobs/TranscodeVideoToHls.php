<?php

namespace App\Jobs;

use App\Service\Center\HlsTranscodingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class TranscodeVideoToHls implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 2;

    public int $timeout = 3600;

    public int $backoff = 120;

    /**
     * @param int $baigiangId
     */
    public function __construct(
        protected int $baigiangId
    ) {
    }

    /**
     * Get the baigiang ID associated with this job.
     *
     * @return int
     */
    public function getBaigiangId(): int
    {
        return $this->baigiangId;
    }

    /**
     * Execute the job.
     *
     * @param HlsTranscodingService $hlsService
     *
     * @return void
     */
    public function handle(HlsTranscodingService $hlsService): void
    {
        $lesson = DB::table('table_center_baigiang')
            ->where('id', $this->baigiangId)
            ->first();

        if (!$lesson) {
            Log::warning("TranscodeVideoToHls: Baigiang #{$this->baigiangId} not found.");

            return;
        }

        if ('completed' === ($lesson->hls_status ?? null)) {
            Log::info("TranscodeVideoToHls: Baigiang #{$this->baigiangId} already transcoded.");

            return;
        }

        $storageType = $lesson->storage_type ?? 'public';

        if ('r2_protected' !== $storageType) {
            Log::info("TranscodeVideoToHls: Baigiang #{$this->baigiangId} is {$storageType}, skipping.");

            return;
        }

        $r2Key = $lesson->r2_key ?? $lesson->file_path;

        if (!$r2Key || !Storage::disk('r2')->exists($r2Key)) {
            Log::error("TranscodeVideoToHls: R2 key not found for baigiang #{$this->baigiangId}.");
            $this->markFailed('R2 source file not found.');

            return;
        }

        DB::table('table_center_baigiang')
            ->where('id', $this->baigiangId)
            ->update([
                'hls_status' => 'processing',
                'hls_started_at' => now(),
                'hls_error' => null,
            ]);

        $tempPath = null;

        try {
            $tempPath = $this->downloadFromR2($r2Key);
            $result = $hlsService->transcode($this->baigiangId, $tempPath);

            DB::table('table_center_baigiang')
                ->where('id', $this->baigiangId)
                ->update([
                    'hls_status' => 'completed',
                    'hls_master_path' => $result['master_path'],
                    'hls_key_id' => $result['key_id'],
                    'hls_error' => null,
                    'hls_completed_at' => now(),
                ]);

            Log::info("TranscodeVideoToHls: Baigiang #{$this->baigiangId} transcoded successfully.");
        } catch (\Throwable $e) {
            Log::error("TranscodeVideoToHls: Failed for baigiang #{$this->baigiangId}.", [
                'error' => $e->getMessage(),
            ]);

            $this->markFailed($e->getMessage());

            if ('sync' !== config('queue.default')) {
                throw $e;
            }
        } finally {
            if ($tempPath && file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * Handle a job failure.
     *
     * @param \Throwable $exception
     *
     * @return void
     */
    public function failed(\Throwable $exception): void
    {
        $this->markFailed($exception->getMessage());

        Log::error("TranscodeVideoToHls: Job permanently failed for baigiang #{$this->baigiangId}.", [
            'error' => $exception->getMessage(),
        ]);
    }

    /**
     * @param string $r2Key
     *
     * @throws RuntimeException
     *
     * @return string
     */
    private function downloadFromR2(string $r2Key): string
    {
        $ext = pathinfo($r2Key, PATHINFO_EXTENSION) ?: 'mp4';
        $tempDir = storage_path('app/temp');

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempPath = "{$tempDir}/hls_source_{$this->baigiangId}_" . time() . ".{$ext}";

        $stream = Storage::disk('r2')->readStream($r2Key);

        if (!$stream) {
            throw new RuntimeException("Cannot read R2 stream for key: {$r2Key}");
        }

        $fileStream = fopen($tempPath, 'w');
        stream_copy_to_stream($stream, $fileStream);
        fclose($fileStream);
        fclose($stream);

        Log::info("TranscodeVideoToHls: Downloaded source to {$tempPath}", [
            'size_mb' => round(filesize($tempPath) / 1048576, 2),
        ]);

        return $tempPath;
    }

    /**
     * @param string $errorMessage
     *
     * @return void
     */
    private function markFailed(string $errorMessage): void
    {
        DB::table('table_center_baigiang')
            ->where('id', $this->baigiangId)
            ->update([
                'hls_status' => 'failed',
                'hls_error' => mb_substr($errorMessage, 0, 2000),
            ]);
    }
}

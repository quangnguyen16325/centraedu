<?php

namespace App\Jobs;

use App\Services\CloudStorageService;
use App\Services\TlsCertificateResolver;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class SyncRecordingToDrive implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying.
     */
    public int $backoff = 60;

    /**
     * Create a new job instance.
     *
     * @param int         $recordingId  ID in table_center_classroom_recordings
     * @param string|null $sourceUrl    LiveKit egress download URL (server-side recording)
     * @param string|null $localPath    Local file path (browser-upload recording)
     */
    public function __construct(
        protected int $recordingId,
        protected ?string $sourceUrl = null,
        protected ?string $localPath = null
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(CloudStorageService $storageService): void
    {
        $recording = DB::table('table_center_classroom_recordings')
            ->where('id', $this->recordingId)
            ->first();

        if (!$recording) {
            Log::warning("SyncRecordingToDrive: Recording #{$this->recordingId} not found.");
            return;
        }

        // Skip if already synced to Drive
        if (!empty($recording->drive_url)) {
            Log::info("SyncRecordingToDrive: Recording #{$this->recordingId} already has drive_url.");
            return;
        }

        $lhp = DB::table('table_center_lophocphan')
            ->where('id', $recording->center_lhp_id)
            ->first();

        $subfolderName = 'Lớp ' . ($lhp->ma_lop ?? $lhp->ten_lop ?? $recording->center_lhp_id);

        // Determine the file to upload
        $tempPath = null;
        $cleanupTemp = false;

        if ($this->localPath && file_exists($this->localPath)) {
            $tempPath = $this->localPath;
        } elseif ($this->sourceUrl) {
            $tempPath = $this->downloadToTemp($this->sourceUrl, $recording);
            $cleanupTemp = true;
        } elseif ($recording->file_url && file_exists(storage_path('app/' . $recording->file_url))) {
            $tempPath = storage_path('app/' . $recording->file_url);
        }

        if (!$tempPath || !file_exists($tempPath)) {
            Log::error("SyncRecordingToDrive: No file available for recording #{$this->recordingId}.");
            return;
        }

        try {
            Log::info("SyncRecordingToDrive: Uploading recording #{$this->recordingId} to Drive...", [
                'subfolder' => $subfolderName,
                'size_mb'   => round(filesize($tempPath) / 1048576, 2),
            ]);

            $ext = pathinfo($tempPath, PATHINFO_EXTENSION) ?: ($recording->format ?? 'webm');
            $filename = 'rec_' . $recording->center_lhp_id
                . '_' . ($recording->session_id ?? 'nosession')
                . '_' . date('Ymd_His', strtotime($recording->started_at ?? 'now'))
                . '.' . $ext;

            $storageService->setProvider('google_drive');
            $result = $storageService->upload($tempPath, $filename, [
                'subfolder_name' => $subfolderName,
            ]);

            if ($result['ok'] ?? false) {
                DB::table('table_center_classroom_recordings')
                    ->where('id', $this->recordingId)
                    ->update([
                        'drive_url'        => $result['url'],
                        'file_id'          => $result['file_id'] ?? null,
                        'storage_provider' => 'both',
                        'status'           => 'completed',
                    ]);

                // Also update session recording_url for student playback
                if ($recording->session_id) {
                    DB::table('table_center_online_session')
                        ->where('id', $recording->session_id)
                        ->whereNull('recording_url')
                        ->update([
                            'recording_url' => $result['url'],
                        ]);
                }

                Log::info("SyncRecordingToDrive: Success! Recording #{$this->recordingId} → {$result['url']}");
            } else {
                throw new Exception('Drive upload failed: ' . ($result['error'] ?? 'Unknown'));
            }
        } finally {
            if ($cleanupTemp && $tempPath && file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * Download a remote file (e.g., LiveKit egress output) to a temporary path.
     */
    private function downloadToTemp(string $url, object $recording): ?string
    {
        $ext = $recording->format ?? 'mp4';
        $tempDir = storage_path('app/temp');

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempPath = $tempDir . '/egress_' . $this->recordingId . '_' . time() . '.' . $ext;

        try {
            Log::info("SyncRecordingToDrive: Downloading egress file...", ['url' => $url]);

            // Handle R2 download
            if (str_contains($url, 'r2.cloudflarestorage.com')) {
                $path = parse_url($url, PHP_URL_PATH);
                $bucket = config('filesystems.disks.r2.bucket') ?: env('CLOUDFLARE_R2_BUCKET', 'education-vku');
                $key = ltrim($path, '/');

                // Remove bucket name from key if it's included in the path
                if (str_starts_with($key, $bucket . '/')) {
                    $key = substr($key, strlen($bucket) + 1);
                }

                $publicBaseUrl = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');
                if ($publicBaseUrl) {
                    $finalUrl = rtrim($publicBaseUrl, '/') . '/' . $key;
                    Log::info("SyncRecordingToDrive: Streaming from public R2 URL: {$finalUrl}");
                    
                    $response = Http::timeout(600)
                        ->withOptions(['sink' => $tempPath, 'verify' => TlsCertificateResolver::verifyOption()])
                        ->get($finalUrl);

                    if ($response->successful()) {
                        return $tempPath;
                    }
                    Log::warning("SyncRecordingToDrive: Public R2 URL failed ({$response->status()}), falling back to disk.");
                }

                Log::info("SyncRecordingToDrive: Streaming from R2 disk for key: {$key}");
                try {
                    if (Storage::disk('r2')->exists($key)) {
                        $stream = Storage::disk('r2')->readStream($key);
                        $fileStream = fopen($tempPath, 'w');
                        stream_copy_to_stream($stream, $fileStream);
                        fclose($fileStream);
                        return $tempPath;
                    }
                } catch (Exception $e) {
                    Log::warning("SyncRecordingToDrive: R2 disk error — {$e->getMessage()}");
                }
            }

            $response = Http::timeout(600)
                ->withOptions(['sink' => $tempPath, 'verify' => TlsCertificateResolver::verifyOption()])
                ->get($url);

            if (!$response->successful()) {
                throw new Exception("HTTP {$response->status()} downloading egress file.");
            }

            return $tempPath;
        } catch (Exception $e) {
            Log::error("SyncRecordingToDrive: Download failed — {$e->getMessage()}");

            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            throw $e;
        }
    }
}

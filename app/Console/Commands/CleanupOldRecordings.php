<?php

namespace App\Console\Commands;

use App\Services\CloudStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanupOldRecordings extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'recordings:cleanup
        {--months=6 : Number of months after which recordings are considered old}
        {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     */
    protected $description = 'Delete recordings older than N months from Google Drive and database';

    /**
     * Execute the console command.
     */
    public function handle(CloudStorageService $storageService): int
    {
        $months = (int) $this->option('months');
        $isDryRun = $this->option('dry-run');
        $cutoffDate = now()->subMonths($months)->toDateString();

        $this->info("🗑️  Cleaning up recordings older than {$cutoffDate} ({$months} months)...");

        if ($isDryRun) {
            $this->warn('   [DRY-RUN MODE] — no files will actually be deleted.');
        }

        // 1. Clean from classroom_recordings table
        $oldRecordings = DB::table('table_center_classroom_recordings')
            ->where('created_at', '<', $cutoffDate)
            ->get();

        $this->info("Found {$oldRecordings->count()} old recordings in classroom_recordings.");

        $deletedCount = 0;
        $failedCount = 0;

        foreach ($oldRecordings as $rec) {
            $label = "ID:{$rec->id} | LHP:{$rec->center_lhp_id} | {$rec->created_at}";
            $this->line("  → {$label}");

            if ($isDryRun) {
                $this->info("    [DRY-RUN] Would delete: {$label}");
                continue;
            }

            // Delete from Drive if file_id is present
            if (!empty($rec->file_id)) {
                $deleted = $storageService->delete($rec->file_id, 'google_drive');
                if (!$deleted) {
                    $this->warn("    ⚠ Could not delete from Drive (file_id: {$rec->file_id})");
                }
            }

            // Delete local file if exists
            if (!empty($rec->file_url)) {
                $localPath = storage_path('app/' . $rec->file_url);
                if (file_exists($localPath)) {
                    unlink($localPath);
                }
            }

            // Remove DB record
            DB::table('table_center_classroom_recordings')->where('id', $rec->id)->delete();
            $deletedCount++;
        }

        // 2. Also clean recording_url from old sessions
        $oldSessions = DB::table('table_center_online_session')
            ->where('ngay_hoc', '<', $cutoffDate)
            ->whereNotNull('recording_url')
            ->where('recording_url', '!=', '')
            ->get();

        $sessionsCleaned = 0;

        foreach ($oldSessions as $session) {
            $this->line("  → Session ID:{$session->id} | {$session->ngay_hoc}");

            if ($isDryRun) {
                $this->info("    [DRY-RUN] Would clear recording_url");
                continue;
            }

            // Try to extract Drive file ID and delete
            if (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $session->recording_url, $matches)) {
                $storageService->delete($matches[1], 'google_drive');
            }

            DB::table('table_center_online_session')
                ->where('id', $session->id)
                ->update([
                    'recording_url' => null,
                    'ghi_chu' => trim(($session->ghi_chu ?? '') . " [Recording cleaned after {$months}mo]"),
                    'updated_at' => now(),
                ]);

            $sessionsCleaned++;
        }

        $this->newLine();
        $this->info("✅ Done! Recordings deleted: {$deletedCount}, Failed: {$failedCount}, Sessions cleaned: {$sessionsCleaned}");

        if ($isDryRun) {
            $this->warn("   (Dry run — nothing was actually deleted)");
        }

        Log::info("recordings:cleanup completed", [
            'deleted' => $deletedCount,
            'sessions_cleaned' => $sessionsCleaned,
            'cutoff' => $cutoffDate,
            'dry_run' => $isDryRun,
        ]);

        return 0;
    }
}

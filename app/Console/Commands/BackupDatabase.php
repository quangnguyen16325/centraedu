<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dump the default database, compress it with xz -9 (gzip -9 fallback) and upload it to R2';

    /**
     * Execute the console command.
     *
     * @param DatabaseBackupService $service
     *
     * @return int
     */
    public function handle(DatabaseBackupService $service): int
    {
        try {
            $path = $service->backup();
            $size = round(filesize($path) / 1048576, 2);
            $this->info("Backup created: {$path} ({$size} MB)");

            $remotePath = $service->uploadToR2($path);
            $this->info("Uploaded to R2: {$remotePath} (local file removed)");

            $deleted = $service->cleanup();
            $this->info("Old backups removed: {$deleted}");
        } catch (Throwable $exception) {
            Log::error('Database backup failed: ' . $exception->getMessage());
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use App\Services\Center\CurriculumArchiveUploadService;
use Illuminate\Console\Command;

class CleanupCurriculumArchiveImports extends Command
{
    protected $signature = 'center:cleanup-curriculum-imports';

    protected $description = 'Remove abandoned curriculum ZIP uploads';

    /**
     * Remove expired curriculum archive uploads.
     *
     * @param CurriculumArchiveUploadService $service
     *
     * @return int
     */
    public function handle(CurriculumArchiveUploadService $service): int
    {
        $service->pruneExpired();

        return self::SUCCESS;
    }
}

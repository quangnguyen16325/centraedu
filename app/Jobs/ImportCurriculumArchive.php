<?php

namespace App\Jobs;

use App\Services\Center\CurriculumArchiveUploadService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ImportCurriculumArchive implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;
    public int $timeout = 1800;

    /**
     * Create a curriculum archive import job.
     *
     * @param string $importId
     */
    public function __construct(
        private readonly string $importId
    ) {
    }

    /**
     * Extract the uploaded archive.
     *
     * @param CurriculumArchiveUploadService $service
     *
     * @return void
     */
    public function handle(CurriculumArchiveUploadService $service): void
    {
        $service->process($this->importId);
    }

    /**
     * Report a queue interruption to the upload screen.
     *
     * @param Throwable $exception
     *
     * @return void
     */
    public function failed(Throwable $exception): void
    {
        app(CurriculumArchiveUploadService::class)->markInterrupted($this->importId);
    }
}

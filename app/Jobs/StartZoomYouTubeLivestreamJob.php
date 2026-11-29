<?php

namespace App\Jobs;

use App\Services\Center\ZoomYouTubeLivestreamService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;

class StartZoomYouTubeLivestreamJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 120, 300];

    public function __construct(private readonly int $sessionId)
    {
        $this->onConnection(config('services.youtube.queue_connection', 'database'));
    }

    /**
     * Execute the job.
     *
     * @param ZoomYouTubeLivestreamService $service
     *
     * @return void
     */
    public function handle(ZoomYouTubeLivestreamService $service): void
    {
        if ($service->startForSession($this->sessionId)) {
            return;
        }

        if ($this->attempts() >= $this->tries) {
            $service->failStartForSession($this->sessionId);

            return;
        }

        throw new RuntimeException('Zoom livestream start will be retried.');
    }
}

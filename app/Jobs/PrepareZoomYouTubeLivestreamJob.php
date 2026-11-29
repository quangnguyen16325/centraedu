<?php

namespace App\Jobs;

use App\Services\Center\ZoomYouTubeLivestreamService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;

class PrepareZoomYouTubeLivestreamJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 4;
    public array $backoff = [30, 120, 300, 900];

    public function __construct(private readonly int $sessionId)
    {
        $this->onConnection(config('services.youtube.queue_connection', 'database'));
    }

    /**
     * Prepare an automatic YouTube livestream.
     *
     * @param ZoomYouTubeLivestreamService $service
     *
     * @return void
     */
    public function handle(ZoomYouTubeLivestreamService $service): void
    {
        $delaySeconds = $service->automaticPreparationDelaySeconds($this->sessionId);

        if (0 < $delaySeconds) {
            self::dispatch($this->sessionId)->delay(now()->addSeconds($delaySeconds));

            return;
        }

        if (!$service->prepareAutomaticallyForSession($this->sessionId)) {
            throw new RuntimeException('YouTube livestream preparation will be retried.');
        }
    }
}

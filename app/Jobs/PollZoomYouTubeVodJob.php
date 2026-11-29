<?php

namespace App\Jobs;

use App\Constants\ZoomYouTubeLivestreamConstants;
use App\Services\Center\ZoomYouTubeLivestreamService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PollZoomYouTubeVodJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 15;

    public function __construct(private readonly int $livestreamId, private readonly int $attempt = 0)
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
        $delays = ZoomYouTubeLivestreamConstants::POLL_DELAYS_SECONDS;
        $delay = $delays[min($this->attempt, count($delays) - 1)];

        if ($service->synchronizeVod($this->livestreamId, $delay)) {
            return;
        }

        self::dispatch($this->livestreamId, $this->attempt + 1)
            ->delay(now()->addSeconds($delay));
    }
}

<?php

namespace App\Jobs;

use App\Services\ZoomService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;

class SyncClassZoomInvitees implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;
    public int $timeout = 600;
    public int $backoff = 60;

    /**
     * Queue class invitee synchronization outside the save request.
     *
     * @param int $classId
     *
     * @return void
     */
    public function __construct(private readonly int $classId)
    {
        $this->onConnection('zoom_background');
        $this->onQueue('zoom-background');
        $this->afterCommit();
    }

    /**
     * Synchronize the latest class roster with existing meetings.
     *
     * @param ZoomService $zoomService
     *
     * @return void
     */
    public function handle(ZoomService $zoomService): void
    {
        $result = $zoomService->syncClassMeetingInvitees($this->classId);

        if ($result['failed'] > 0) {
            throw new RuntimeException('Some Zoom invitee updates failed.');
        }
    }
}

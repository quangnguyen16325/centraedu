<?php

namespace App\Console\Commands;

use App\Constants\HocVienLearningContentConstants;
use App\Services\Center\VideoDurationService;
use Illuminate\Console\Command;

class RepairVideoDurations extends Command
{
    protected $signature = 'center:repair-video-durations {--ids= : Comma-separated source lecture IDs} {--apply : Save verified durations}';

    protected $description = 'Audit missing video durations and optionally backfill source lectures';

    /**
     * Audit missing metadata and report each source lecture outcome.
     *
     * @param VideoDurationService $service
     *
     * @return int
     */
    public function handle(VideoDurationService $service): int
    {
        $rawIds = trim((string)$this->option('ids'));

        if ('' !== $rawIds && !preg_match('/^[1-9][0-9]*(?:,[1-9][0-9]*)*$/', $rawIds)) {
            $this->error('Invalid source IDs. Use positive integers separated by commas.');

            return self::INVALID;
        }

        $ids = '' === $rawIds ? [] : array_values(array_unique(array_map('intval', explode(',', $rawIds))));
        $afterId = 0;
        $failed = 0;
        $this->line('lecture_id,seconds,status');

        do {
            $page = $service->repairPage($afterId, $ids, (bool)$this->option('apply'));

            foreach ($page['rows'] as $row) {
                $this->line(implode(',', [$row['lecture_id'], $row['seconds'], $row['status']]));
                $failed += in_array($row['status'], ['updated', 'ready'], true) ? 0 : 1;
            }

            $afterId = $page['last_id'];
        } while (HocVienLearningContentConstants::VIDEO_METADATA_BATCH_SIZE === count($page['rows']));

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}

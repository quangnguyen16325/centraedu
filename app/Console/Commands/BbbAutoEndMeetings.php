<?php

namespace App\Console\Commands;

use App\Constants\CenterClassSessionConstants;
use App\Handler\Center\CenterOnlineSessionLifecycleHandler;
use Illuminate\Console\Command;

class BbbAutoEndMeetings extends Command
{
    protected $signature = 'bbb:auto-end-meetings
        {--dry-run : Show due BBB sessions without ending them}
        {--limit= : Maximum sessions to process per run}';

    protected $description = 'Automatically end due BigBlueButton meetings';

    public function __construct(
        private readonly CenterOnlineSessionLifecycleHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * End due BigBlueButton meetings.
     *
     * @return int
     */
    public function handle(): int
    {
        $requestedLimit = $this->option('limit');
        $limit = max(
            1,
            min(
                null === $requestedLimit
                    ? CenterClassSessionConstants::AUTO_END_BATCH_SIZE
                    : (int)$requestedLimit,
                CenterClassSessionConstants::AUTO_END_MAX_BATCH_SIZE
            )
        );
        $result = $this->handler->finishDueBbbSessions(
            (bool)$this->option('dry-run'),
            $limit
        );

        $this->info(sprintf(
            'BBB auto-end: scanned=%d, claimed=%d, ended=%d, not_running=%d, failed=%d, skipped=%d, dry_run=%s',
            $result['scanned'],
            $result['claimed'],
            $result['ended'],
            $result['not_running'],
            $result['failed'],
            $result['skipped'],
            $result['dry_run'] ? 'true' : 'false'
        ));

        return $result['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}

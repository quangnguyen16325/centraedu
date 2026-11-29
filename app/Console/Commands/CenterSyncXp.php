<?php

namespace App\Console\Commands;

use App\Services\Center\CenterXpService;
use Illuminate\Console\Command;

class CenterSyncXp extends Command
{
    protected $signature = 'center:xp-sync {--from=} {--to=} {--source=all} {--recent-hours=}';

    protected $description = 'Sync center XP events from Video, Live, Test, and Homework activity';

    public function __construct(
        private readonly CenterXpService $xpService
    ) {
        parent::__construct();
    }

    /**
     * Sync center XP events.
     *
     * @return int
     */
    public function handle(): int
    {
        $from = $this->option('from') ? (string)$this->option('from') : null;
        $recentHours = (int)$this->option('recent-hours');

        if (null === $from && $recentHours > 0) {
            $from = now()->subHours($recentHours)->toDateString();
        }

        $result = $this->xpService->sync(
            (string)$this->option('source'),
            $from,
            $this->option('to') ? (string)$this->option('to') : null
        );

        $this->info(
            'Synced XP events: video=' . $result['video']
            . ', live=' . $result['live']
            . ', test=' . $result['test']
            . ', homework=' . $result['homework']
            . ', students=' . $result['students']
        );

        return self::SUCCESS;
    }
}

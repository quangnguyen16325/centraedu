<?php

namespace App\Console\Commands;

use App\Services\Center\CenterXpService;
use Illuminate\Console\Command;

class CenterCloseLeaderboard extends Command
{
    protected $signature = 'center:leaderboard-close {period=week} {--date=}';

    protected $description = 'Close center leaderboard period and award configured rewards';

    public function __construct(
        private readonly CenterXpService $xpService
    ) {
        parent::__construct();
    }

    /**
     * Close one leaderboard period.
     *
     * @return int
     */
    public function handle(): int
    {
        $period = (string)$this->argument('period');

        if (!in_array($period, ['week', 'month'], true)) {
            $this->error('Period must be week or month.');

            return self::FAILURE;
        }

        $result = $this->xpService->closeLeaderboard(
            $period,
            $this->option('date') ? (string)$this->option('date') : null
        );

        $this->info('Closed ' . $result['period'] . ' leaderboard #' . ($result['closing_id'] ?? 'n/a') . ' with ' . $result['awarded'] . ' rewards.');

        return self::SUCCESS;
    }
}

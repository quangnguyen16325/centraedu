<?php

namespace App\Console\Commands;

use App\Services\Center\CenterLeaderboardService;
use Illuminate\Console\Command;

class CenterRefreshLeaderboardCache extends Command
{
    protected $signature = 'center:leaderboard-refresh';

    protected $description = 'Refresh center leaderboard cache';

    public function __construct(
        private readonly CenterLeaderboardService $leaderboardService
    ) {
        parent::__construct();
    }

    /**
     * Refresh common leaderboard caches.
     *
     * @return int
     */
    public function handle(): int
    {
        $count = $this->leaderboardService->warmCommonCaches();
        $this->info("Refreshed {$count} leaderboard caches.");

        return self::SUCCESS;
    }
}

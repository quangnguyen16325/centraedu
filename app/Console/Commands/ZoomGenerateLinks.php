<?php

namespace App\Console\Commands;

use App\Handler\Center\Online\ZoomGenerateLinksHandler;
use Illuminate\Console\Command;

class ZoomGenerateLinks extends Command
{
    protected $signature = 'zoom:generate-links {--dry-run : Show what would be done without calling API}';
    protected $description = 'Auto-generate Zoom meeting links for upcoming sessions (run every minute)';

    public function __construct(
        private readonly ZoomGenerateLinksHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Generate missing Zoom links for sessions in the early access window.
     *
     * @return int
     */
    public function handle(): int
    {
        $result = $this->handler->handle((bool)$this->option('dry-run'));

        if ($result['sessions']->isEmpty()) {
            $this->info("No sessions need Zoom links right now ({$result['date']} {$result['currentTime']})");

            return 0;
        }

        $this->info("Found {$result['sessions']->count()} sessions needing Zoom links");

        foreach ($result['results'] as $item) {
            $session = $item['session'];
            $this->line("  → {$session->ten_lop} | {$session->ngay_hoc} {$session->gio_bat_dau}-{$session->gio_ket_thuc}");

            if ($item['success']) {
                $this->info('    ' . $item['message']);
            } else {
                $this->error('    ' . $item['message']);
            }
        }

        $this->info("\nResult: {$result['created']} created, {$result['failed']} failed, {$result['autoMarked']} auto-marked da_hoc");

        return 0;
    }
}

<?php

namespace App\Console\Commands;

use App\Handler\Center\BbbOpsHandler;
use Illuminate\Console\Command;

class BbbOpsCheck extends Command
{
    protected $signature = 'bbb:ops-check';

    protected $description = 'Check BBB and Scalelite health and email admins about incidents and recoveries';

    public function __construct(
        private readonly BbbOpsHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Run the BBB health checks.
     *
     * @return int
     */
    public function handle(): int
    {
        $result = $this->handler->runChecks();

        $this->info(sprintf(
            'BBB ops check: checks=%d, failed=%d, alerts=%d, recoveries=%d, mailed=%s',
            $result['checks'],
            $result['failed'],
            $result['alerts'],
            $result['recoveries'],
            $result['mailed'] ? 'true' : 'false'
        ));

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use App\Handler\DatabaseHealthHandler;
use Illuminate\Console\Command;

class DatabaseHealthCheck extends Command
{
    protected $signature = 'db:health-check';

    protected $description = 'Check the database connection and email admins when it is down';

    public function __construct(
        private readonly DatabaseHealthHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Run the database health check.
     *
     * @return int
     */
    public function handle(): int
    {
        $result = $this->handler->check();

        $this->info(sprintf(
            'DB health: ok=%s, failures=%d, event=%s, mailed=%s',
            $result['ok'] ? 'true' : 'false',
            $result['failures'],
            $result['event'] ?? 'none',
            $result['mailed'] ? 'true' : 'false'
        ));

        return $result['ok'] ? self::SUCCESS : self::FAILURE;
    }
}

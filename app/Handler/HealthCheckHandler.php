<?php

namespace App\Handler;

use App\Services\HealthCheckService;

class HealthCheckHandler
{
    public function __construct(
        private readonly HealthCheckService $service
    ) {
    }

    /**
     * Check application health.
     *
     * @return array
     */
    public function check(): array
    {
        return $this->service->check();
    }
}

<?php

namespace App\Handler;

use App\Services\DatabaseHealthService;

class DatabaseHealthHandler
{
    public function __construct(
        private readonly DatabaseHealthService $service
    ) {
    }

    /**
     * Check the database connection and email admins about outages and recoveries.
     *
     * @return array{ok: bool, failures: int, event: string|null, mailed: bool}
     */
    public function check(): array
    {
        $now = now();
        $previous = $this->service->loadState();
        $error = $this->service->ping();
        $next = $this->service->nextState($previous, $error, $now);
        $mailed = null !== $next['event']
            && $this->service->sendMail($next['event'], $previous, $next['state'], $now);

        $this->service->saveState($next['state']);

        return [
            'ok' => null === $error,
            'failures' => (int)$next['state']['failures'],
            'event' => $next['event'],
            'mailed' => $mailed,
        ];
    }
}

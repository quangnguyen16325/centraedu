<?php

namespace App\Services;

class HealthCheckService
{
    /**
     * Check application availability.
     *
     * @return array
     */
    public function check(): array
    {
        return [
            'payload' => [
                'status' => 'ok',
                'timestamp' => now('UTC')->format('Y-m-d\TH:i:s\Z'),
            ],
            'http_status' => 200,
        ];
    }
}

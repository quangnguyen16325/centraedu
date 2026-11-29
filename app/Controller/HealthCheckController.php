<?php

namespace App\Controller;

use App\Handler\HealthCheckHandler;
use Illuminate\Http\JsonResponse;

class HealthCheckController extends Controller
{
    public function __construct(
        private readonly HealthCheckHandler $handler
    ) {
    }

    /**
     * Return application health status.
     *
     * @return JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $result = $this->handler->check();

        return response()->json($result['payload'], $result['http_status']);
    }
}

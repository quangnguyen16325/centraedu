<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\ZoomWebhookHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ZoomWebhookController extends Controller
{
    public function __construct(
        private readonly ZoomWebhookHandler $handler
    ) {
    }

    /**
     * Handle incoming Zoom Server-to-Server Webhooks.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
        $result = $this->handler->handle($request);

        return response()->json($result['body'], $result['status']);
    }
}

<?php

namespace App\Controller\Api;

use App\Controller\Controller;
use App\Handler\Center\BbbWebhookHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BbbWebhookController extends Controller
{
    public function __construct(
        private readonly BbbWebhookHandler $handler
    ) {
    }

    /**
     * Receive BBB lifecycle and participant events.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
        $result = $this->handler->handle($request);

        return response()->json($result['body'], $result['status']);
    }
}

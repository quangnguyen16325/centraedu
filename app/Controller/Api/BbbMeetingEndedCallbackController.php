<?php

namespace App\Controller\Api;

use App\Controller\Controller;
use App\Handler\Center\CenterOnlineSessionLifecycleHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BbbMeetingEndedCallbackController extends Controller
{
    public function __construct(
        private readonly CenterOnlineSessionLifecycleHandler $handler
    ) {
    }

    /**
     * Receive a BigBlueButton meeting completion callback.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function handle(Request $request, int $sessionId): JsonResponse
    {
        $result = $this->handler->completeFromBbbCallback(
            $sessionId,
            $request->query('signature')
        );

        return response()->json($result['body'], $result['status']);
    }
}

<?php

namespace App\Controller\Api;

use App\Controller\Controller;
use App\Handler\Center\BbbRecordingCallbackHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BbbRecordingCallbackController extends Controller
{
    public function __construct(
        private readonly BbbRecordingCallbackHandler $handler
    ) {
    }

    /**
     * Receive a BBB recording completion callback.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function completed(Request $request): JsonResponse
    {
        $result = $this->handler->handle($request);

        return response()->json($result['body'], $result['status']);
    }
}

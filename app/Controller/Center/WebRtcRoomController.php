<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\WebRtcRoomHandler;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class WebRtcRoomController extends Controller
{
    public function __construct(
        private readonly WebRtcRoomHandler $handler
    ) {
    }

    /**
     * Issue a LiveKit token for a session.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function issueToken(int $sessionId, Request $request): JsonResponse
    {
        try {
            return response()->json([
                'ok' => true,
                ...$this->handler->issueToken($sessionId, $request),
            ]);
        } catch (AuthorizationException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], Response::HTTP_FORBIDDEN);
        } catch (RuntimeException $e) {
            $status = str_contains($e->getMessage(), 'không tồn tại')
                ? Response::HTTP_NOT_FOUND
                : Response::HTTP_BAD_REQUEST;

            return response()->json(['ok' => false, 'error' => $e->getMessage()], $status);
        }
    }

    /**
     * End the WebRTC room for all participants.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function endForAll(int $sessionId, Request $request): JsonResponse
    {
        try {
            return response()->json($this->handler->endForAll($sessionId, $request));
        } catch (AuthorizationException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], Response::HTTP_FORBIDDEN);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}

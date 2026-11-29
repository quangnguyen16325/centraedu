<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterClassroomModerationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClassroomModerationController extends Controller
{
    /**
     * Initialize the classroom moderation controller.
     *
     * @param CenterClassroomModerationHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly CenterClassroomModerationHandler $handler
    ) {
    }

    /**
     * Return classroom moderation state.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function show(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->getState($sessionId, $request));
    }

    /**
     * Stop a participant media source.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function stop(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->stopMedia($sessionId, $request));
    }

    /**
     * Update a participant media restriction.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function restriction(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->updateRestriction($sessionId, $request));
    }

    /**
     * Remove a participant from the room.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function kick(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->kickParticipant($sessionId, $request));
    }

    /**
     * Acquire screen-share ownership.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function acquireScreenShare(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->acquireScreenShare($sessionId, $request));
    }

    /**
     * Renew screen-share ownership.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function renewScreenShare(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->renewScreenShare($sessionId, $request));
    }

    /**
     * Release screen-share ownership.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function releaseScreenShare(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->releaseScreenShare($sessionId, $request));
    }
}

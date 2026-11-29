<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\CenterXpLeaderboardHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CenterXpLeaderboardController extends ApiController
{
    public function __construct(
        private readonly CenterXpLeaderboardHandler $handler
    ) {
    }

    /**
     * Return the LMS-compatible student XP leaderboard.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->handle($request));
    }
}

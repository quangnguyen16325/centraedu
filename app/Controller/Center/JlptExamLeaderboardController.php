<?php

namespace App\Controller\Center;

use App\Handler\Center\JlptExamLeaderboardHandler;
use App\Validators\Request\JlptExamLeaderboardValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JlptExamLeaderboardController
{
    public function __construct(
        private readonly JlptExamLeaderboardValidator $validator,
        private readonly JlptExamLeaderboardHandler $handler
    ) {
    }

    /**
     * Return JLPT class exam ranking JSON.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function json(Request $request, int $id): JsonResponse
    {
        $validated = $this->validator->validate($request, $id);
        $result = $this->handler->getLeaderboard($request, (int)$validated['id']);

        return response()->json($result['payload'], $result['status']);
    }
}

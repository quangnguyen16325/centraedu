<?php

namespace App\Controller\Center;

use App\Handler\Center\JlptCertificateLeaderboardHandler;
use App\Validators\Request\JlptExamLeaderboardValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JlptCertificateLeaderboardController
{
    public function __construct(
        private readonly JlptExamLeaderboardValidator $validator,
        private readonly JlptCertificateLeaderboardHandler $handler
    ) {
    }

    /**
     * Return JLPT class certificate ranking JSON.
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

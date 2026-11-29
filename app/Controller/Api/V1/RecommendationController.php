<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\RecommendationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendationController extends ApiController
{
    public function __construct(
        private readonly RecommendationHandler $handler
    ) {
    }

    /**
     * Get personalized course recommendations for a student.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function recommendations(Request $request): JsonResponse
    {
        $masv = $request->user()->masv ?? null;

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getRecommendationsForStudent($masv));
    }

    /**
     * Get course reviews with rating breakdown.
     *
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function courseReviews(int $classId): JsonResponse
    {
        return $this->success($this->handler->getCourseReviews($classId));
    }
}

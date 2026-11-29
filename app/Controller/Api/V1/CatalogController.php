<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\CatalogApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends ApiController
{
    public function __construct(
        private readonly CatalogApiHandler $handler
    ) {
    }

    /**
     * Browse public courses.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function courses(Request $request): JsonResponse
    {
        return $this->success($this->handler->getCourses($request));
    }

    /**
     * Get public course detail.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function courseDetail(int $id): JsonResponse
    {
        $data = $this->handler->getCourseDetail($id);

        if (!$data) {
            return $this->error('Khóa học không tồn tại', 404);
        }

        return $this->success($data);
    }
}

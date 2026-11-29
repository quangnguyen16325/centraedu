<?php

namespace App\Controller\Admin\Cache;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Cache\ScheduleCacheHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleCacheController extends AbstractAdminController
{
    private $handler;

    public function __construct(ScheduleCacheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Cache class schedules
     */
    public function cacheClassSchedules(Request $request): JsonResponse
    {
        $academicYearId = $request->input('namhoc', 5);
        $semester = $request->input('hocky', 2);

        return $this->handler->cacheClassSchedules($academicYearId, $semester);
    }

    /**
     * Cache exam schedules
     */
    public function cacheExamSchedules(Request $request): JsonResponse
    {
        $academicYearId = $request->input('namhoc', 5);
        $semester = $request->input('hocky', 2);

        return $this->handler->cacheExamSchedules($academicYearId, $semester);
    }
}

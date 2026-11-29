<?php

namespace App\Handler\Admin\Cache;

use App\Handler\BaseHandler;
use App\Service\Admin\CacheService;
use App\Repository\Eloquent\Admin\ScheduleRepository;
use Illuminate\Http\JsonResponse;

class ScheduleCacheHandler extends BaseHandler
{
    private $cacheService;
    private $scheduleRepository;

    public function __construct(
        CacheService $cacheService,
        ScheduleRepository $scheduleRepository
    ) {
        $this->cacheService = $cacheService;
        $this->scheduleRepository = $scheduleRepository;
    }

    /**
     * Cache class schedules
     */
    public function cacheClassSchedules(int $academicYearId, int $semester): JsonResponse
    {
        try {
            $schedules = $this->scheduleRepository->getClassSchedules($academicYearId, $semester);
            $this->cacheService->store("config/lophocphan_{$academicYearId}_{$semester}.json", $schedules);

            // Also cache with group info
            $schedulesWithGroups = $this->scheduleRepository->getClassSchedulesWithGroups($academicYearId, $semester);
            $this->cacheService->store("config/lophocphan_chianhom_{$academicYearId}_{$semester}.json", $schedulesWithGroups);

            return $this->success(null, 'Cached class schedules successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache exam and project defense schedules
     */
    public function cacheExamSchedules(int $academicYearId, int $semester): JsonResponse
    {
        try {
            $examSchedules = $this->scheduleRepository->getExamSchedules($academicYearId, $semester);
            $this->cacheService->store("config/dsthi_{$academicYearId}_{$semester}.json", $examSchedules);

            $projectSchedules = $this->scheduleRepository->getProjectDefenseSchedules($academicYearId, $semester);
            $this->cacheService->store("config/doan_{$academicYearId}_{$semester}.json", $projectSchedules);

            return $this->success(null, 'Cached exam schedules successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }
}

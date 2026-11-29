<?php

namespace App\Handler\Admin\Cache;

use App\Handler\BaseHandler;
use App\Service\Admin\CacheService;
use App\Repository\Eloquent\Admin\ConfigRepository;
use Illuminate\Http\JsonResponse;

class ConfigCacheHandler extends BaseHandler
{
    private $cacheService;
    private $configRepository;

    public function __construct(
        CacheService $cacheService,
        ConfigRepository $configRepository
    ) {
        $this->cacheService = $cacheService;
        $this->configRepository = $configRepository;
    }

    /**
     * Cache all system options
     */
    public function cacheOptions(): JsonResponse
    {
        try {
            $options = $this->configRepository->getAllOptions();
            $this->cacheService->store('config/option.json', $options);

            $rooms = $this->configRepository->getAllRooms();
            $this->cacheService->store('config/table_phong.json', $rooms);

            return $this->success(null, 'Cached options successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache current semester information
     */
    public function cacheCurrentSemester(): JsonResponse
    {
        try {
            $semester = $this->configRepository->getCurrentSemester();
            $this->cacheService->store('config/namhh.json', $semester);

            return $this->success(null, 'Cached current semester successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache all academic years
     */
    public function cacheAllAcademicYears(): JsonResponse
    {
        try {
            $academicYears = $this->configRepository->getAllAcademicYears();
            $this->cacheService->store('config/namhoc.json', $academicYears);

            return $this->success(null, 'Cached academic years successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache registration semester
     */
    public function cacheRegistrationSemester(): JsonResponse
    {
        try {
            $regSemester = $this->configRepository->getCurrentRegistrationSemester();
            $this->cacheService->store('config/nh_hienhanh_dangky.json', $regSemester);

            return $this->success(null, 'Cached registration semester successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }
}

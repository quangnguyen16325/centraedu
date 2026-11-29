<?php

namespace App\Controller\Admin\Cache;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Cache\ConfigCacheHandler;
use Illuminate\Http\JsonResponse;

class ConfigCacheController extends AbstractAdminController
{
    private $handler;

    public function __construct(ConfigCacheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Cache all system options
     */
    public function cacheOptions(): JsonResponse
    {
        return $this->handler->cacheOptions();
    }

    /**
     * Cache current semester
     */
    public function cacheCurrentSemester(): JsonResponse
    {
        return $this->handler->cacheCurrentSemester();
    }

    /**
     * Cache all academic years
     */
    public function cacheAllAcademicYears(): JsonResponse
    {
        return $this->handler->cacheAllAcademicYears();
    }

    /**
     * Cache registration semester
     */
    public function cacheRegistrationSemester(): JsonResponse
    {
        return $this->handler->cacheRegistrationSemester();
    }
}

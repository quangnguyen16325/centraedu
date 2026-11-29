<?php

namespace App\Controller\Admin\Cache;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Cache\CourseCacheHandler;
use Illuminate\Http\JsonResponse;

class CourseCacheController extends AbstractAdminController
{
    private $handler;

    public function __construct(CourseCacheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Cache all courses
     */
    public function cacheCourses(): JsonResponse
    {
        return $this->handler->cacheCourses();
    }

    /**
     * Cache curriculum framework
     */
    public function cacheCurriculumFramework(): JsonResponse
    {
        return $this->handler->cacheCurriculumFramework();
    }

    /**
     * Cache course type strings
     */
    public function cacheCourseTypeStrings(): JsonResponse
    {
        return $this->handler->cacheCourseTypeStrings();
    }
}

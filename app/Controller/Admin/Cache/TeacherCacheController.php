<?php

namespace App\Controller\Admin\Cache;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Cache\TeacherCacheHandler;
use Illuminate\Http\JsonResponse;

class TeacherCacheController extends AbstractAdminController
{
    private $handler;

    public function __construct(TeacherCacheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Cache all teachers
     */
    public function cacheTeachers(): JsonResponse
    {
        return $this->handler->cacheTeachers();
    }

    /**
     * Cache teachers with full info
     */
    public function cacheTeachersFullInfo(): JsonResponse
    {
        return $this->handler->cacheTeachersFullInfo();
    }
}

<?php

namespace App\Controller\Admin\Cache;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Cache\StudentCacheHandler;
use Illuminate\Http\JsonResponse;

class StudentCacheController extends AbstractAdminController
{
    private $handler;

    public function __construct(StudentCacheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Cache all students
     */
    public function cacheStudents(): JsonResponse
    {
        return $this->handler->cacheStudents();
    }

    /**
     * Cache students with full information
     */
    public function cacheStudentsFullInfo(): JsonResponse
    {
        return $this->handler->cacheStudentsFullInfo();
    }
}

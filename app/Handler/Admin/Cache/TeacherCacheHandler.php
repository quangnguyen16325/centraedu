<?php

namespace App\Handler\Admin\Cache;

use App\Handler\BaseHandler;
use App\Service\Admin\CacheService;
use App\Repository\Eloquent\Admin\TeacherRepository;
use Illuminate\Http\JsonResponse;

class TeacherCacheHandler extends BaseHandler
{
    private $cacheService;
    private $teacherRepository;

    public function __construct(
        CacheService $cacheService,
        TeacherRepository $teacherRepository
    ) {
        $this->cacheService = $cacheService;
        $this->teacherRepository = $teacherRepository;
    }

    /**
     * Cache all teachers
     */
    public function cacheTeachers(): JsonResponse
    {
        try {
            $teachers = $this->teacherRepository->getAllTeachers();
            $this->cacheService->store('config/giangvien.json', $teachers);

            return $this->success(null, 'Cached teachers successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache teachers with full info
     */
    public function cacheTeachersFullInfo(): JsonResponse
    {
        try {
            $teachers = $this->teacherRepository->getTeachersFullInfo();
            $this->cacheService->store('config/giangvien2.json', $teachers);

            // Also cache email list
            $teachersEmail = $this->teacherRepository->getTeachersWithEmail();
            $emailOnly = $teachersEmail->map(function ($t) {
                return ['id' => $t->id, 'email' => $t->email];
            });
            $this->cacheService->store('config/giangvien3.json', $emailOnly);

            return $this->success(null, 'Cached full teacher info successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }
}

<?php

namespace App\Handler\Admin\Cache;

use App\Handler\BaseHandler;
use App\Service\Admin\CacheService;
use App\Repository\Eloquent\Admin\StudentRepository;
use Illuminate\Http\JsonResponse;

class StudentCacheHandler extends BaseHandler
{
    private $cacheService;
    private $studentRepository;

    public function __construct(
        CacheService $cacheService,
        StudentRepository $studentRepository
    ) {
        $this->cacheService = $cacheService;
        $this->studentRepository = $studentRepository;
    }

    /**
     * Cache all students basic info
     */
    public function cacheStudents(): JsonResponse
    {
        try {
            $students = $this->studentRepository->getAllStudents();
            $this->cacheService->store('config/sinhvien.json', $students);

            // Also cache with additional fields
            $studentsDetailed = $this->studentRepository->getStudentsWithDetails();
            $this->cacheService->store('config/sinhvien3.json', $studentsDetailed);

            return $this->success(null, 'Cached students successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache students with full details
     */
    public function cacheStudentsFullInfo(): JsonResponse
    {
        try {
            $students = $this->studentRepository->getStudentsFullInfo();
            $this->cacheService->store('config/sinhvien_full2.json', $students);

            return $this->success(null, 'Cached full student info successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }
}

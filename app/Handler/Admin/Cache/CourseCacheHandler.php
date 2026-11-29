<?php

namespace App\Handler\Admin\Cache;

use App\Handler\BaseHandler;
use App\Service\Admin\CacheService;
use App\Repository\Eloquent\Admin\CourseRepository;
use Illuminate\Http\JsonResponse;

class CourseCacheHandler extends BaseHandler
{
    private $cacheService;
    private $courseRepository;

    public function __construct(
        CacheService $cacheService,
        CourseRepository $courseRepository
    ) {
        $this->cacheService = $cacheService;
        $this->courseRepository = $courseRepository;
    }

    /**
     * Cache all courses
     */
    public function cacheCourses(): JsonResponse
    {
        try {
            $courses = $this->courseRepository->getAllCourses();
            $this->cacheService->store('config/hp.json', $courses);

            $coursesWithDept = $this->courseRepository->getAllCoursesWithDepartment();
            $this->cacheService->store('config/hp_full.json', $coursesWithDept);

            return $this->success(null, 'Cached courses successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache curriculum framework
     */
    public function cacheCurriculumFramework(): JsonResponse
    {
        try {
            $framework = $this->courseRepository->getCurriculumFramework();
            $this->cacheService->store('config/khungchuongtrinh.json', $framework);

            return $this->success(null, 'Cached curriculum framework successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Cache course type strings (for filtering)
     */
    public function cacheCourseTypeStrings(): JsonResponse
    {
        try {
            // Get different course types
            $gdtc = $this->courseRepository->getCoursesByType(2); // Physical education
            $lopsh = $this->courseRepository->getCoursesByType(3); // Class activities
            $doan = $this->courseRepository->getCoursesByType(1); // Projects
            $muonphong = $this->courseRepository->getCoursesByType(4); // Room booking
            $tadb = $this->courseRepository->getCoursesByType(5); // Reserve

            // Build ID strings
            $stringGdtc = $gdtc->pluck('id')->implode(',');
            $stringLopsh = $lopsh->pluck('id')->implode(',');
            $stringDoan = $doan->pluck('id')->implode(',');
            $stringMuonphong = $muonphong->pluck('id')->implode(',');
            $stringTadb = $tadb->pluck('id')->implode(',');

            // Cache each type
            $this->cacheService->store('config/string_gdtc.json', $stringGdtc);
            $this->cacheService->store('config/string_lopsh.json', $stringLopsh);
            $this->cacheService->store('config/string_doan.json', $stringDoan);
            $this->cacheService->store('config/string_muonphong.json', $stringMuonphong);
            $this->cacheService->store('config/string_tadb.json', $stringTadb);

            return $this->success(null, 'Cached course type strings successfully');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }
}

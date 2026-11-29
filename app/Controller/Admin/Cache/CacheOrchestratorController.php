<?php

namespace App\Controller\Admin\Cache;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Cache\ConfigCacheHandler;
use App\Handler\Admin\Cache\StudentCacheHandler;
use App\Handler\Admin\Cache\CourseCacheHandler;
use App\Handler\Admin\Cache\TeacherCacheHandler;
use App\Handler\Admin\Cache\ScheduleCacheHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Main cache orchestrator controller
 * Replaces the old 1397-line CacheController
 */
class CacheOrchestratorController extends AbstractAdminController
{
    private $configHandler;
    private $studentHandler;
    private $courseHandler;
    private $teacherHandler;
    private $scheduleHandler;

    public function __construct(
        ConfigCacheHandler $configHandler,
        StudentCacheHandler $studentHandler,
        CourseCacheHandler $courseHandler,
        TeacherCacheHandler $teacherHandler,
        ScheduleCacheHandler $scheduleHandler
    ) {
        parent::__construct();
        $this->configHandler = $configHandler;
        $this->studentHandler = $studentHandler;
        $this->courseHandler = $courseHandler;
        $this->teacherHandler = $teacherHandler;
        $this->scheduleHandler = $scheduleHandler;
    }

    /**
     * Show cache management dashboard
     */
    public function index()
    {
        return view('admincp.cache.cache');
    }

    /**
     * Cache all system data (equivalent to old cacheSiSo method)
     */
    public function cacheAll(Request $request): JsonResponse
    {
        $academicYearId = $request->input('namhoc', 5);
        $semester = $request->input('hocky', 2);

        try {
            // Cache configuration data
            $this->configHandler->cacheOptions();
            $this->configHandler->cacheCurrentSemester();
            $this->configHandler->cacheAllAcademicYears();
            $this->configHandler->cacheRegistrationSemester();

            // Cache student data
            $this->studentHandler->cacheStudents();
            $this->studentHandler->cacheStudentsFullInfo();

            // Cache course data
            $this->courseHandler->cacheCourses();
            $this->courseHandler->cacheCurriculumFramework();
            $this->courseHandler->cacheCourseTypeStrings();

            // Cache teacher data
            $this->teacherHandler->cacheTeachers();
            $this->teacherHandler->cacheTeachersFullInfo();

            // Cache schedule data
            $this->scheduleHandler->cacheClassSchedules($academicYearId, $semester);
            $this->scheduleHandler->cacheExamSchedules($academicYearId, $semester);

            return response()->json([
                'success' => true,
                'message' => 'All cache data updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error caching data: ' . $e->getMessage(),
            ], 500);
        }
    }
}

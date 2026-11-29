<?php

namespace Tests\Feature\Admin\Cache;

use Tests\TestCase;
use App\Handler\Admin\Cache\ConfigCacheHandler;
use App\Handler\Admin\Cache\StudentCacheHandler;
use App\Handler\Admin\Cache\CourseCacheHandler;
use App\Handler\Admin\Cache\TeacherCacheHandler;
use App\Handler\Admin\Cache\ScheduleCacheHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class CacheOrchestratorControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $configHandler;
    protected $studentHandler;
    protected $courseHandler;
    protected $teacherHandler;
    protected $scheduleHandler;

    protected function setUp(): void
    {
        parent::setUp();

        $this->configHandler = Mockery::mock(ConfigCacheHandler::class);
        $this->studentHandler = Mockery::mock(StudentCacheHandler::class);
        $this->courseHandler = Mockery::mock(CourseCacheHandler::class);
        $this->teacherHandler = Mockery::mock(TeacherCacheHandler::class);
        $this->scheduleHandler = Mockery::mock(ScheduleCacheHandler::class);

        $this->app->instance(ConfigCacheHandler::class, $this->configHandler);
        $this->app->instance(StudentCacheHandler::class, $this->studentHandler);
        $this->app->instance(CourseCacheHandler::class, $this->courseHandler);
        $this->app->instance(TeacherCacheHandler::class, $this->teacherHandler);
        $this->app->instance(ScheduleCacheHandler::class, $this->scheduleHandler);
    }

    public function testIndexReturnsView()
    {
        $controller = $this->app->make(\App\Controller\Admin\Cache\CacheOrchestratorController::class);
        $response = $controller->index();

        $this->assertEquals('admincp.cache.cache', $response->name());
    }

    public function testCacheAllOrchestratesAllHandlers()
    {
        $this->configHandler->shouldReceive('cacheOptions')->once();
        $this->configHandler->shouldReceive('cacheCurrentSemester')->once();
        $this->configHandler->shouldReceive('cacheAllAcademicYears')->once();
        $this->configHandler->shouldReceive('cacheRegistrationSemester')->once();

        $this->studentHandler->shouldReceive('cacheStudents')->once();
        $this->studentHandler->shouldReceive('cacheStudentsFullInfo')->once();

        $this->courseHandler->shouldReceive('cacheCourses')->once();
        $this->courseHandler->shouldReceive('cacheCurriculumFramework')->once();
        $this->courseHandler->shouldReceive('cacheCourseTypeStrings')->once();

        $this->teacherHandler->shouldReceive('cacheTeachers')->once();
        $this->teacherHandler->shouldReceive('cacheTeachersFullInfo')->once();

        $this->scheduleHandler->shouldReceive('cacheClassSchedules')->with(5, 2)->once();
        $this->scheduleHandler->shouldReceive('cacheExamSchedules')->with(5, 2)->once();

        $request = new Request(['namhoc' => 5, 'hocky' => 2]);
        $controller = $this->app->make(\App\Controller\Admin\Cache\CacheOrchestratorController::class);
        $response = $controller->cacheAll($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($response->getData()->success);
    }

    public function testCacheAllReturnsErrorOnException()
    {
        $this->configHandler->shouldReceive('cacheOptions')->andThrow(new \Exception('Test Error'));

        $request = new Request();
        $controller = $this->app->make(\App\Controller\Admin\Cache\CacheOrchestratorController::class);
        $response = $controller->cacheAll($request);

        $this->assertEquals(500, $response->getStatusCode());
        $this->assertFalse($response->getData()->success);
        $this->assertStringContainsString('Test Error', $response->getData()->message);
    }
}

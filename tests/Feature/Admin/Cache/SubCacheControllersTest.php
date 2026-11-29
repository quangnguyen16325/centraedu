<?php

namespace Tests\Feature\Admin\Cache;

use Tests\TestCase;
use App\Handler\Admin\Cache\ConfigCacheHandler;
use App\Handler\Admin\Cache\CourseCacheHandler;
use App\Handler\Admin\Cache\ScheduleCacheHandler;
use App\Handler\Admin\Cache\StudentCacheHandler;
use App\Handler\Admin\Cache\TeacherCacheHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class SubCacheControllersTest extends TestCase
{
    use WithoutMiddleware;

    public function testConfigCacheControllerDelegatesToHandler()
    {
        $handler = Mockery::mock(ConfigCacheHandler::class);
        $this->app->instance(ConfigCacheHandler::class, $handler);

        $handler->shouldReceive('cacheOptions')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheCurrentSemester')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheAllAcademicYears')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheRegistrationSemester')->once()->andReturn(response()->json(['ok' => true]));

        $controller = $this->app->make(\App\Controller\Admin\Cache\ConfigCacheController::class);

        $this->assertEquals(200, $controller->cacheOptions()->getStatusCode());
        $this->assertEquals(200, $controller->cacheCurrentSemester()->getStatusCode());
        $this->assertEquals(200, $controller->cacheAllAcademicYears()->getStatusCode());
        $this->assertEquals(200, $controller->cacheRegistrationSemester()->getStatusCode());
    }

    public function testCourseCacheControllerDelegatesToHandler()
    {
        $handler = Mockery::mock(CourseCacheHandler::class);
        $this->app->instance(CourseCacheHandler::class, $handler);

        $handler->shouldReceive('cacheCourses')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheCurriculumFramework')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheCourseTypeStrings')->once()->andReturn(response()->json(['ok' => true]));

        $controller = $this->app->make(\App\Controller\Admin\Cache\CourseCacheController::class);

        $this->assertEquals(200, $controller->cacheCourses()->getStatusCode());
        $this->assertEquals(200, $controller->cacheCurriculumFramework()->getStatusCode());
        $this->assertEquals(200, $controller->cacheCourseTypeStrings()->getStatusCode());
    }

    public function testScheduleCacheControllerDelegatesWithParams()
    {
        $handler = Mockery::mock(ScheduleCacheHandler::class);
        $this->app->instance(ScheduleCacheHandler::class, $handler);

        $handler->shouldReceive('cacheClassSchedules')->with(10, 1)->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheExamSchedules')->with(10, 1)->once()->andReturn(response()->json(['ok' => true]));

        $request = new Request(['namhoc' => 10, 'hocky' => 1]);
        $controller = $this->app->make(\App\Controller\Admin\Cache\ScheduleCacheController::class);

        $this->assertEquals(200, $controller->cacheClassSchedules($request)->getStatusCode());
        $this->assertEquals(200, $controller->cacheExamSchedules($request)->getStatusCode());
    }

    public function testStudentCacheControllerDelegatesToHandler()
    {
        $handler = Mockery::mock(StudentCacheHandler::class);
        $this->app->instance(StudentCacheHandler::class, $handler);

        $handler->shouldReceive('cacheStudents')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheStudentsFullInfo')->once()->andReturn(response()->json(['ok' => true]));

        $controller = $this->app->make(\App\Controller\Admin\Cache\StudentCacheController::class);

        $this->assertEquals(200, $controller->cacheStudents()->getStatusCode());
        $this->assertEquals(200, $controller->cacheStudentsFullInfo()->getStatusCode());
    }

    public function testTeacherCacheControllerDelegatesToHandler()
    {
        $handler = Mockery::mock(TeacherCacheHandler::class);
        $this->app->instance(TeacherCacheHandler::class, $handler);

        $handler->shouldReceive('cacheTeachers')->once()->andReturn(response()->json(['ok' => true]));
        $handler->shouldReceive('cacheTeachersFullInfo')->once()->andReturn(response()->json(['ok' => true]));

        $controller = $this->app->make(\App\Controller\Admin\Cache\TeacherCacheController::class);

        $this->assertEquals(200, $controller->cacheTeachers()->getStatusCode());
        $this->assertEquals(200, $controller->cacheTeachersFullInfo()->getStatusCode());
    }
}

<?php

namespace Tests\Feature\Admin\Attendance;

use Tests\TestCase;
use App\Handler\Admin\Attendance\AttendanceHandler;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class AttendanceControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(AttendanceHandler::class);
        $this->app->instance(AttendanceHandler::class, $this->handler);
    }

    public function testGetClassSummaryReturnsViewWhenAuthorized()
    {
        session(['emailadmin' => 'admin@test.com', 'email' => 'gv@test.com']);

        $this->handler->shouldReceive('getTeacherByEmail')
            ->with('gv@test.com')
            ->once()
            ->andReturn((object)['id' => 1, 'ten' => 'Nguyen A']);

        $this->handler->shouldReceive('getClassSummary')
            ->with(5)
            ->once()
            ->andReturn(['students' => [], 'class' => (object)['id' => 5]]);

        $controller = $this->app->make(\App\Controller\Admin\Attendance\AttendanceController::class);
        $response = $controller->getClassSummary(5);

        $this->assertEquals('admincp.diem.diem.ad_tonghop', $response->name());
        $this->assertArrayHasKey('dsSv', $response->getData());
    }

    public function testGetClassSummaryRedirectsWhenUnauthorized()
    {
        session(['emailadmin' => null]);

        $controller = $this->app->make(\App\Controller\Admin\Attendance\AttendanceController::class);
        $response = $controller->getClassSummary(5);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp', $response->getTargetUrl());
    }

    public function testGetStatisticsReturnsViewWhenAuthorized()
    {
        session([
            'emailadmin' => 'admin@test.com',
            'email' => 'gv@test.com',
            'emailphutrach' => '',
        ]);

        $this->handler->shouldReceive('getTeacherByEmail')
            ->with('gv@test.com')
            ->once()
            ->andReturn((object)['id' => 1]);

        $this->handler->shouldReceive('getAttendanceStatistics')
            ->with(null)
            ->once()
            ->andReturn([
                'classes' => [],
                'academic_years' => [],
                'current_academic_year' => 2024,
            ]);

        $controller = $this->app->make(\App\Controller\Admin\Attendance\AttendanceController::class);
        $response = $controller->getStatistics();

        $this->assertEquals('admincp.diemdanh.thongketiendo', $response->name());
    }
}

<?php

namespace Tests\Feature\Admin\Attendance;

use Tests\TestCase;
use App\Handler\Admin\Attendance\AttendanceSummaryHandler;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class AttendanceSummaryControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(AttendanceSummaryHandler::class);
        $this->app->instance(AttendanceSummaryHandler::class, $this->handler);
    }

    public function testSummaryReturnsViewWhenAuthorized()
    {
        session(['emailadmin' => 'admin@test.com', 'email' => 'gv@test.com']);

        $this->handler->shouldReceive('getTeacherByEmail')
            ->with('gv@test.com')
            ->once()
            ->andReturn((object)['id' => 1]);

        $this->handler->shouldReceive('getSummaryByClass')
            ->with(3)
            ->once()
            ->andReturn(['students' => [], 'class' => (object)[]]);

        $controller = $this->app->make(\App\Controller\Admin\Attendance\AttendanceSummaryController::class);
        $response = $controller->summary(3);

        $this->assertEquals('admincp.diem.diem.ad_tonghop', $response->name());
    }

    public function testSummaryRedirectsWhenUnauthorized()
    {
        session(['emailadmin' => null]);

        $controller = $this->app->make(\App\Controller\Admin\Attendance\AttendanceSummaryController::class);
        $response = $controller->summary(3);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp', $response->getTargetUrl());
    }

    public function testStatisticsReturnsViewWhenAuthorized()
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

        $this->handler->shouldReceive('getStatistics')
            ->with(null)
            ->once()
            ->andReturn([
                'classes' => [],
                'academic_years' => [],
                'current_academic_year' => 2024,
            ]);

        $controller = $this->app->make(\App\Controller\Admin\Attendance\AttendanceSummaryController::class);
        $response = $controller->statistics();

        $this->assertEquals('admincp.diemdanh.thongketiendo', $response->name());
    }
}

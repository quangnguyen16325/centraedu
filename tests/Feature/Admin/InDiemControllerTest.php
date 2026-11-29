<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\InDiemHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class InDiemControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(InDiemHandler::class);
        $this->app->instance(InDiemHandler::class, $this->handler);
    }

    public function testGetInDiemReturnsView()
    {
        session(['emailadmin' => 'admin', 'email' => 'admin@test.com']);

        $nhMock = (object)['id' => 1, 'hocky' => 1];
        $this->handler->shouldReceive('getAllNamhoc')->once()->andReturn([]);
        $this->handler->shouldReceive('getCurrentNamhoc')->once()->andReturn($nhMock);

        $controller = $this->app->make(\App\Controller\Admin\InDiemController::class);
        $response = $controller->getInDiem();

        $this->assertEquals('admincp.bangdiemsv.InDiemform', $response->name());
    }

    public function testGetInDiemRedirectsWithoutSession()
    {
        $controller = $this->app->make(\App\Controller\Admin\InDiemController::class);
        $response = $controller->getInDiem();

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testPostInDiemReturnsViewForHocky()
    {
        $svMock = (object)['masv' => 'SV001', 'hodem' => 'Nguyen', 'ten' => 'An'];
        $nmMock = (object)['nambatdau' => 2023, 'namketthuc' => 2024];

        $this->handler->shouldReceive('getStudentScores')->with('SV001', 1, 2)->once()->andReturn([]);
        $this->handler->shouldReceive('findNamhocById')->with(1)->once()->andReturn($nmMock);
        $this->handler->shouldReceive('getStudentDetails')->with('SV001')->once()->andReturn($svMock);

        $request = new Request(['maSV' => 'SV001', 'namhoc' => 1, 'hocky' => 2]);
        $controller = $this->app->make(\App\Controller\Admin\InDiemController::class);
        $response = $controller->postInDiem($request);

        $this->assertEquals('admincp.bangdiemsv.phieudiem', $response->name());
    }
}

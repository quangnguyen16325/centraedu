<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\DiemdanhHandler;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DiemdanhControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(DiemdanhHandler::class);
        $this->app->instance(DiemdanhHandler::class, $this->handler);
    }

    public function testGetTonghopReturnsView()
    {
        session(['emailadmin' => 'admin', 'email' => 'admin@test.com']);
        $this->handler->shouldReceive('getTongHopData')->with(123, 'admin@test.com')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\Admin\DiemdanhController::class);
        $response = $controller->getTonghop(123);

        $this->assertEquals('admincp.diem.diem.ad_tonghop', $response->name());
    }

    public function testGetThongKeReturnsView()
    {
        session(['emailadmin' => 'admin', 'emailphutrach' => '']);
        $this->handler->shouldReceive('getThongKeData')->with(null)->once()->andReturn(['stats' => []]);

        $controller = $this->app->make(\App\Controller\Admin\DiemdanhController::class);
        $response = $controller->getThongKe();

        $this->assertEquals('admincp.diemdanh.thongketiendo', $response->name());
    }
}

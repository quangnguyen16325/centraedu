<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\HocvuketquaHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class HocvuketquaControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(HocvuketquaHandler::class);
        $this->app->instance(HocvuketquaHandler::class, $this->handler);
    }

    public function testQuymoReturnsView()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('getQuyMoData')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\Admin\HocvuketquaController::class);
        $response = $controller->quymo();

        $this->assertEquals('admincp.thongke.hocvu.thongke_quymo', $response->name());
    }

    public function testChonthoigianReturnsView()
    {
        $this->handler->shouldReceive('getNamhocData')->once()->andReturn(['namhoc' => []]);

        $controller = $this->app->make(\App\Controller\Admin\HocvuketquaController::class);
        $response = $controller->chonthoigian();

        $this->assertEquals('admincp.thongke.hocvu.chonthoigian', $response->name());
    }

    public function testThongkesolieuReturnsView()
    {
        session(['email' => 'admin@test.com']);
        $this->handler->shouldReceive('getThongKeSoLieu')->with(Mockery::type(\App\DTO\Admin\Academic\AcademicStatsQueryDTO::class))->once()->andReturn(['data' => []]);

        $request = new Request(['khoasv' => 'IT', 'namhoc' => 2024]);
        $controller = $this->app->make(\App\Controller\Admin\HocvuketquaController::class);
        $response = $controller->thongkesolieu($request);

        $this->assertEquals('admincp.thongke.hocvu.thongke_solieu_hocvu', $response->name());
    }

    public function testQuymoRedirectsWithoutSession()
    {
        $controller = $this->app->make(\App\Controller\Admin\HocvuketquaController::class);
        $response = $controller->quymo();

        $this->assertEquals(302, $response->getStatusCode());
    }
}

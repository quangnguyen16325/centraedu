<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\MauKhaoSatHandler;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class MauKhaoSatControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(MauKhaoSatHandler::class);
        $this->app->instance(MauKhaoSatHandler::class, $this->handler);
    }

    public function testDanhSachMauReturnsViewWhenAuthorized()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('getDSMau')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->danhSachMau();

        $this->assertEquals('admincp.maukhaosat.DanhSachMau', $response->name());
        $this->assertArrayHasKey('ds_mau', $response->getData());
    }

    public function testDanhSachMauRedirectsWhenUnauthorized()
    {
        session(['emailadmin' => null, 'emailctsv' => null, 'emailkhaothi' => null]);

        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->danhSachMau();

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp', $response->getTargetUrl());
    }

    public function testTaoKhaoSatReturnsViewWhenAuthorized()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('getDSLoai')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->taoKhaoSat();

        $this->assertEquals('admincp.maukhaosat.TaoKhaoSat', $response->name());
        $this->assertArrayHasKey('ds_loai', $response->getData());
    }

    public function testTaoKhaoSatPostRedirectsBackAfterCreate()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('createKhaoSat')->once();

        $request = new Request(['tenmau' => 'Khảo sát test', 'loai' => [1]]);


        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->taoKhaoSatPost($request);

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testSuaKhaoSatPostRedirectsWithSuccessMessage()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('updateKhaoSat')
            ->with(5, Mockery::any())
            ->once()
            ->andReturn(true);

        $request = new Request(['ten' => 'Updated']);

        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->suaKhaoSatPost($request, 5);

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testGetXoaKhaoSatRedirectsWithSuccessMessage()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('deleteKhaoSat')
            ->with(5)
            ->once()
            ->andReturn(true);

        $request = new Request();
        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->getXoaKhaoSat($request, 5);

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testGetbaoCaoReturnsReportView()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('generateReportData')
            ->with(5)
            ->once()
            ->andReturn(['title' => 'Báo cáo test']);

        $request = new Request(['xem' => 'list']);

        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->getbaoCao($request, 5);

        $this->assertEquals('admincp.maukhaosat.Report', $response->name());
    }

    public function testGetbaoCaoReturnsChartViewWhenXemIsChart()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('generateReportData')
            ->with(5)
            ->once()
            ->andReturn(['title' => 'Báo cáo chart']);

        $request = new Request(['xem' => 'chart']);

        $controller = $this->app->make(\App\Controller\Admin\MauKhaoSatController::class);
        $response = $controller->getbaoCao($request, 5);

        $this->assertEquals('admincp.maukhaosat.Report_chart', $response->name());
    }
}

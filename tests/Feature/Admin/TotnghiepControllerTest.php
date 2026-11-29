<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\TotnghiepHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class TotnghiepControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(TotnghiepHandler::class);
        $this->app->instance(TotnghiepHandler::class, $this->handler);
    }

    public function testGetDanhsachReturnsView()
    {
        $this->handler->shouldReceive('getDanhSach')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\TotnghiepController::class);
        $response = $controller->getDanhsach();

        $this->assertEquals('admincp.totnghiep.danhsach', $response->name());
        $this->assertArrayHasKey('danhsach', $response->getData());
    }

    public function testGetDSLoptotnghiepReturnsView()
    {
        $this->handler->shouldReceive('getDSLopTotnghiep')->once()->andReturn(collect([]));

        $controller = $this->app->make(\App\Controller\Admin\TotnghiepController::class);
        $response = $controller->getDSLoptotnghiep();

        $this->assertEquals('admincp.totnghiep.danhsachlop', $response->name());
    }

    public function testGetchungchiReturnsView()
    {
        $this->handler->shouldReceive('getChungChi')->with(123)->once()->andReturn(['student' => []]);

        $controller = $this->app->make(\App\Controller\Admin\TotnghiepController::class);
        $response = $controller->getchungchi(123);

        $this->assertEquals('admincp.totnghiep.chungchi', $response->name());
    }

    public function testAdSaveChungchiReturns1()
    {
        $this->handler->shouldReceive('saveChungChi')->with('SV001', 1, 'Dat')->once();

        $request = new Request(['masv' => 'SV001', 'loai' => 1, 'thongtin' => 'Dat']);
        $this->app->instance('request', $request);

        $controller = $this->app->make(\App\Controller\Admin\TotnghiepController::class);
        $response = $controller->ad_save_chungchi();

        $this->assertEquals(1, $response);
    }

    public function testGetCheckTCReturnsView()
    {
        $this->handler->shouldReceive('getCheckTC')->with(123)->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\Admin\TotnghiepController::class);
        $response = $controller->getCheckTC(new Request(), 123);

        $this->assertEquals('admincp.totnghiep.danhsach_svtc', $response->name());
    }
}

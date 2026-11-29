<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\XethocvuHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class XethocvuControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(XethocvuHandler::class);
        $this->app->instance(XethocvuHandler::class, $this->handler);
    }

    public function testGetlopSHReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');
        $this->handler->shouldReceive('getClassList')->once()->andReturn(['class1']);

        $controller = $this->app->make(\App\Controller\Admin\XethocvuController::class);
        $response = $controller->getlopSH();

        $this->assertEquals('admincp.xethocvu.xhv_lopsh', $response->name());
        $this->assertCount(1, $response->getData()['dslopsh']);
    }

    public function testGetKyHocReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');
        $this->handler->shouldReceive('getKyHocData')->with(1)->once()->andReturn(['data' => 'test']);

        $controller = $this->app->make(\App\Controller\Admin\XethocvuController::class);
        $response = $controller->getKyHoc(1);

        $this->assertEquals('admincp.hocvu.hocvu_ky', $response->name());
        $this->assertEquals('test', $response->getData()['data']);
    }

    public function testGetAjaxHocvuReportReturnsJson()
    {
        $this->handler->shouldReceive('getHocVuReport')->once()->andReturn(['status' => 'success']);

        $request = new Request([
            'lopsh' => 1,
            'namhoc' => 2024,
            'hocky' => 1,
        ]);

        // Controller uses request() helper directly in methods
        $this->app->instance('request', $request);

        $controller = $this->app->make(\App\Controller\Admin\XethocvuController::class);
        $response = $controller->get_ajax_hocvu_report();

        $this->assertJson($response);
        $this->assertStringContainsString('success', $response);
    }

    public function testGetdstlyeuReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');
        $this->handler->shouldReceive('getDSTLYeu')->once()->andReturn(['results' => []]);

        $request = new Request([
            'lopsh' => 1,
            'namhoc' => 2024,
            'hocky' => 1,
        ]);
        $this->app->instance('request', $request);

        $controller = $this->app->make(\App\Controller\Admin\XethocvuController::class);
        $response = $controller->getdstlyeu();

        $this->assertEquals('admincp.hocvu.tichluy_yeu', $response->name());
    }
}

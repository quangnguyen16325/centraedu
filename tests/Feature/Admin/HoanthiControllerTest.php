<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\HoanthiHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class HoanthiControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(HoanthiHandler::class);
        $this->app->instance(HoanthiHandler::class, $this->handler);
    }

    public function testGetcheckSVReturnsView()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('getCheckSVData')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\Admin\HoanthiController::class);
        $response = $controller->getcheckSV();

        $this->assertEquals('admincp.hoanthi.checksv', $response->name());
    }

    public function testGetcheckSVRedirectsWithoutSession()
    {
        $controller = $this->app->make(\App\Controller\Admin\HoanthiController::class);
        $response = $controller->getcheckSV();

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testAdSaveHoanthiReturns1()
    {
        $this->handler->shouldReceive('saveHoanThi')
            ->with('SV001', 101, 'Ly do', 1)
            ->once();

        $this->app->instance('request', new Request([
            'masv' => 'SV001',
            'lop' => 101,
            'thongtin' => 'Ly do',
            'type' => 1,
        ]));

        $controller = $this->app->make(\App\Controller\Admin\HoanthiController::class);
        $result = $controller->ad_save_hoanthi();

        $this->assertEquals(1, $result);
    }
}

<?php

namespace Tests\Feature\Admin\Grade;

use Tests\TestCase;
use App\Handler\Admin\Grade\GradePrintHandler;
use App\DTO\Admin\Grade\PrintGradeDTO;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class GradePrintControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(GradePrintHandler::class);
        $this->app->instance(GradePrintHandler::class, $this->handler);
    }

    public function testIndexReturnsViewWhenAdmin()
    {
        session(['emailadmin' => 'admin@test.com', 'namhoc' => null, 'hocky' => null]);

        $this->handler->shouldReceive('getFormData')
            ->with(null, null)
            ->once()
            ->andReturn(['namhoc' => 2024, 'hocky' => 1]);

        $controller = $this->app->make(\App\Controller\Admin\Grade\GradePrintController::class);
        $response = $controller->index();

        $this->assertEquals('admincp.bangdiemsv.InDiemform', $response->name());
    }

    public function testIndexRedirectsWhenUnauthorized()
    {
        session(['emailadmin' => null, 'emailctsv' => null]);

        $controller = $this->app->make(\App\Controller\Admin\Grade\GradePrintController::class);
        $response = $controller->index();

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testPrintReturnsViewWithDto()
    {
        $this->handler->shouldReceive('processGradePrint')
            ->with(Mockery::type(PrintGradeDTO::class))
            ->once()
            ->andReturn(['sinhvien' => (object)[], 'diem' => []]);

        $request = new Request(['maSV' => '20222222', 'namhoc' => 2024, 'hocky' => 1, 'ck' => 'true', 'cn' => 'false']);

        $controller = $this->app->make(\App\Controller\Admin\Grade\GradePrintController::class);
        $response = $controller->print($request);

        $this->assertEquals('admincp.bangdiemsv.phieudiem', $response->name());
    }
}

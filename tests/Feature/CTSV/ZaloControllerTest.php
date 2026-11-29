<?php

namespace Tests\Feature\CTSV;

use Tests\TestCase;
use App\Handler\CTSV\ZaloHandler;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class ZaloControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(ZaloHandler::class);
        $this->app->instance(ZaloHandler::class, $this->handler);
    }

    public function testGetzalotemp1ReturnsExcelResponse()
    {
        $this->handler->shouldReceive('generateZaloTemp1Html')->once()->andReturn('<table>...</table>');

        $controller = $this->app->make(\App\Controller\CTSV\ZaloController::class);
        $response = $controller->getzalotemp1();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/xls', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=template_zalo_1.xls', $response->headers->get('Content-Disposition'));
        $this->assertEquals('<table>...</table>', $response->getContent());
    }
}

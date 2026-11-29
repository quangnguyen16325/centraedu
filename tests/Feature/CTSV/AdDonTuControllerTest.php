<?php

namespace Tests\Feature\CTSV;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class AdDonTuControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function testThemDonIndexReturnsView()
    {
        \Illuminate\Support\Facades\View::shouldReceive('make')->atLeast()->once()->withAnyArgs()->andReturn(\Mockery::mock(\Illuminate\Contracts\View\View::class));

        $controller = $this->app->make(\App\Controller\CTSV\AdDonTuController::class);
        $response = $controller->themDonIndex();

        $this->assertNotNull($response);
    }

    public function testAjaxTruongReturnsJson()
    {
        $controller = $this->app->make(\App\Controller\CTSV\AdDonTuController::class);
        $response = $controller->ajaxTruong();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([], $response->getData());
    }
}

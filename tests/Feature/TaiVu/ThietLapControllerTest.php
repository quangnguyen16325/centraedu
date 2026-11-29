<?php

namespace Tests\Feature\TaiVu;

use Tests\TestCase;
use App\Handler\TaiVu\ThietLapHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class ThietLapControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(ThietLapHandler::class);
        $this->app->instance(ThietLapHandler::class, $this->handler);
    }

    public function testXemdongiaReturnsView()
    {
        session(['emailtv' => 'tv@test.com']);
        $this->handler->shouldReceive('getDonGia')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\TaiVu\ThietLapController::class);
        $response = $controller->xemdongia(new Request());

        $this->assertEquals('tv.thietlap.dongia', $response->name());
    }

    public function testXemdongiaRedirectsWithoutSession()
    {
        $controller = $this->app->make(\App\Controller\TaiVu\ThietLapController::class);
        $response = $controller->xemdongia(new Request());

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testGetThietLapReturnsView()
    {
        session(['emailtv' => 'tv@test.com']);
        $this->handler->shouldReceive('getThietLap')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\TaiVu\ThietLapController::class);
        $response = $controller->getThietLap(new Request());

        $this->assertEquals('tv.thietlap.thoigiannop', $response->name());
    }

    public function testPostThietLapReturnsView()
    {
        session(['emailtv' => 'tv@test.com']);
        $this->handler->shouldReceive('updateThietLap')->with('2024-01-01', '2024-06-30')->once()->andReturn(['data' => []]);

        $request = new Request(['ngaybatdau' => '2024-01-01', 'ngayketthuc' => '2024-06-30']);
        $controller = $this->app->make(\App\Controller\TaiVu\ThietLapController::class);
        $response = $controller->postThietLap($request);

        $this->assertEquals('tv.thietlap.thoigiannop', $response->name());
    }
}

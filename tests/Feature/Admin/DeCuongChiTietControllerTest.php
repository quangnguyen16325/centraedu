<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\DeCuongChiTietHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DeCuongChiTietControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(DeCuongChiTietHandler::class);
        $this->app->instance(DeCuongChiTietHandler::class, $this->handler);
    }

    public function testThemdecuongReturnsView()
    {
        $this->handler->shouldReceive('getCdrChung')->once()->andReturn([]);
        $this->handler->shouldReceive('getAllNganh')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\DeCuongChiTietController::class);
        $response = $controller->themdecuong();

        $this->assertEquals('admincp.decuong.them_decuong', $response->name());
    }

    public function testDanhsachdecuongReturnsView()
    {
        $this->handler->shouldReceive('getDanhSachDecuong')->once()->andReturn(collect([]));
        $this->handler->shouldReceive('attachStatusFlags')->once()->andReturn(collect([]));

        $controller = $this->app->make(\App\Controller\Admin\DeCuongChiTietController::class);
        $response = $controller->danhsachdecuong(0);

        $this->assertEquals('admincp.decuong.danhsach_decuong', $response->name());
    }

    public function testAjtenhocphanReturnsHtmlOnAjax()
    {
        $mockResult = [(object)['id' => 1, 'tenhocphan' => 'Software Testing']];
        $this->handler->shouldReceive('searchHocPhan')->with('Software')->once()->andReturn($mockResult);

        // Simulate AJAX request
        $this->app->instance('request', Request::create('/admin/ajtenhocphan', 'GET', ['query' => 'Software'], [], [], ['HTTP_X-Requested-With' => 'XMLHttpRequest']));

        $controller = $this->app->make(\App\Controller\Admin\DeCuongChiTietController::class);
        $response = $controller->ajtenhocphan();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('Software Testing', $response->getContent());
    }
}

<?php

namespace Tests\Feature\Admin\Leave;

use Tests\TestCase;
use App\Handler\Admin\Leave\LeaveRequestHandler;
use App\DTO\Admin\Leave\CreateLeaveRequestDTO;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class LeaveRequestControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(LeaveRequestHandler::class);
        $this->app->instance(LeaveRequestHandler::class, $this->handler);
    }

    public function testStoreRedirectsWhenUnauthorized()
    {
        session(['emailthanhtra' => null]);

        $request = new Request();
        $controller = $this->app->make(\App\Controller\Admin\Leave\LeaveRequestController::class);
        $response = $controller->store($request, 1);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp', $response->getTargetUrl());
    }

    public function testStoreCreatesLeaveAndRedirects()
    {
        session(['emailthanhtra' => 'thanhtra@test.com']);

        $this->handler->shouldReceive('createLeaveRequest')
            ->with(Mockery::type(CreateLeaveRequestDTO::class))
            ->once()
            ->andReturn(['message' => 'Đăng ký thành công!', 'redirect' => '/admincp/thanhtra']);

        $request = new Request([
            'ngaynghi' => '2024-03-01',
            'lydo' => 'Công tác',
            'email' => null,
            'tenhocphan' => 'KTLT',
            'today' => '2024-02-28',
        ]);

        $controller = $this->app->make(\App\Controller\Admin\Leave\LeaveRequestController::class);
        $response = $controller->store($request, 10);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp/thanhtra', $response->getTargetUrl());
    }
}

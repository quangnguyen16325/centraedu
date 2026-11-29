<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\UserPermissionHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class UserPermissionControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(UserPermissionHandler::class);
        $this->app->instance(UserPermissionHandler::class, $this->handler);
    }

    public function testIndexReturnsView()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('getAll')->once()->andReturn(collect([]));

        $controller = $this->app->make(\App\Controller\Admin\UserPermissionController::class);
        $response = $controller->index();

        $this->assertEquals('admincp.nguoidung.index', $response->name());
    }

    public function testIndexRedirectsWithoutSession()
    {
        $controller = $this->app->make(\App\Controller\Admin\UserPermissionController::class);
        $response = $controller->index();

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testCreateReturnsView()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('getGiangVienList')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\UserPermissionController::class);
        $response = $controller->create();

        $this->assertEquals('admincp.nguoidung.form', $response->name());
    }

    public function testStoreCallsHandler()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('create')->once()->andReturn(redirect('/'));

        $request = new Request(['email' => 'test@test.com', 'login_role' => 'admin']);
        $controller = $this->app->make(\App\Controller\Admin\UserPermissionController::class);
        $response = $controller->store($request);

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testDestroyCallsHandler()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('delete')->with(1)->once()->andReturn(redirect('/'));

        $controller = $this->app->make(\App\Controller\Admin\UserPermissionController::class);
        $response = $controller->destroy(1);

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testNhapVaiRedirectsWhenForbidden()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('findById')->with(1)->once()->andReturn(null);

        $controller = $this->app->make(\App\Controller\Admin\UserPermissionController::class);
        $response = $controller->nhapVai(1);

        $this->assertEquals(302, $response->getStatusCode());
    }
}

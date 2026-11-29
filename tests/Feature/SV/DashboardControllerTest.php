<?php

namespace Tests\Feature\SV;

use Tests\TestCase;
use App\Handler\SV\DashboardHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DashboardControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function testGetDelegatesToHandler()
    {
        $mockHandler = Mockery::mock(DashboardHandler::class);
        $mockHandler->shouldReceive('getDashboard')->once()->andReturn(response('dashboard content'));

        $this->app->instance(DashboardHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DashboardController::class);
        $request = Request::create('/sv', 'GET');

        $response = $controller->get($request);

        $this->assertEquals('dashboard content', $response->getContent());
    }

    public function testGetFullTKBRedirectsIfNotAuthenticated()
    {
        Auth::shouldReceive('check')->once()->andReturn(false);

        // Empty session
        session()->forget('email');

        $controller = $this->app->make(\App\Controller\SV\DashboardController::class);
        $response = $controller->getFullTKB();

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/sv'), $response->getTargetUrl());
    }

    public function testGetFullTKBCallsHandlerWhenAuthenticated()
    {
        Auth::shouldReceive('check')->once()->andReturn(true);
        session()->put('email', 'student@vku.udn.vn');

        $mockHandler = Mockery::mock(DashboardHandler::class);
        $mockHandler->shouldReceive('getTKBFull')->once()->andReturn(response('tkb content'));

        $this->app->instance(DashboardHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DashboardController::class);
        $response = $controller->getFullTKB();

        $this->assertEquals('tkb content', $response->getContent());
    }

    public function testGetLichThiDelegatesToHandler()
    {
        session()->put('email', 'student@vku.udn.vn');

        // request('id') will pull from the request context, so we bind a request
        $request = Request::create('/test?id=123', 'GET');
        $this->app->instance('request', $request);

        $mockHandler = Mockery::mock(DashboardHandler::class);
        $mockHandler->shouldReceive('getLichThiDetails')
            ->with('student@vku.udn.vn', '123')
            ->once()
            ->andReturn(response('exam details'));

        $this->app->instance(DashboardHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DashboardController::class);
        $response = $controller->getLichThi();

        $this->assertEquals('exam details', $response->getContent());
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Handler\Admin\DonviHandler;
use Illuminate\Http\Request;
use Mockery;

class DonviControllerTest extends TestCase
{
    /**
     * Test dsdonvi returns the view with a list of don vi
     */
    public function testDsdonviReturnsViewWithData()
    {
        $mockData = ['dv1', 'dv2'];

        $mockHandler = Mockery::mock(DonviHandler::class);
        $mockHandler->shouldReceive('getAllDonVi')
            ->once()
            ->andReturn($mockData);

        $this->app->instance(DonviHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\DonviController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->dsdonvi();

        $this->assertEquals('admincp.donvi.list_donvi', $view->name());
        $this->assertEquals($mockData, $view->getData()['dsDv']);
    }

    /**
     * Test themdonvi returns add view
     */
    public function testThemdonviReturnsAddView()
    {
        $mockHandler = Mockery::mock(DonviHandler::class);
        $this->app->instance(DonviHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\DonviController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->themdonvi();

        $this->assertEquals('admincp.donvi.add_donvi', $view->name());
    }

    /**
     * Test postthemdonvi creates don vi and redirects
     */
    public function testPostthemdonviCreatesAndRedirects()
    {
        $requestData = ['name' => 'New Don Vi'];
        $request = Request::create('/test', 'POST', $requestData);

        $mockHandler = Mockery::mock(DonviHandler::class);
        $mockHandler->shouldReceive('createDonVi')
            ->with($requestData)
            ->once();

        $this->app->instance(DonviHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\DonviController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        // We can't easily assert redirect route without full HTTP request lifecycle in this direct controller call approach,
        // but we can assert it returns a RedirectResponse
        $response = $controller->postthemdonvi($request);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        // Ensure session flash data was set
        $this->assertEquals('success', session('flash_level'));
    }
}

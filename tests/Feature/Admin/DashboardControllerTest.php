<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\DashboardHandler;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class DashboardControllerTest extends TestCase
{
    use WithoutMiddleware;

    /**
     * Test home method returns the view with dashboard data.
     *
     * @return void
     */
    public function testHomeReturnsView()
    {
        // Define mock dashboard data
        $mockData = [
            'covids_array' => [],
            'covids_array1' => [],
            'covids_array2' => [],
            'covids_array3' => [],
            'gvcovids_array' => [],
            'total_bt' => 0,
            'total_hockh' => 0,
            'total_onlinesv' => 0,
            'total_onlinegv' => 0,
            'total_bt2' => 0,
            'total_hockh2' => 0,
            'total_onlinesv2' => 0,
            'total_onlinegv2' => 0,
            'vung4' => 0,
            'vung3' => 0,
            'vung2' => 0,
            'lantiem1' => 0,
            'lantiem2' => 0,
            'lantiem3' => 0,
        ];

        // Create a mock for DashboardHandler
        $mockHandler = tap(Mockery::mock(DashboardHandler::class), function ($mock) use ($mockData) {
            $mock->shouldReceive('getDashboardData')
                ->once()
                ->andReturn($mockData);
        });

        // Bind the mock to the application container
        $this->app->instance(DashboardHandler::class, $mockHandler);

        // Make a GET request to the admin dashboard route
        // Assuming the route is protected by session auth, we provide session data
        $this->withoutExceptionHandling();
        $response = $this->withSession([
            'emailadmin' => 'admin@vku.udn.vn',
            'email' => 'admin@vku.udn.vn',
        ])->get('/admincp/dashboard');

        // Assert the response status is 200 OK
        $response->assertStatus(200);

        // Assert the correct view is returned
        $response->assertViewIs('admincp.dashboard.ad_dashboard');

        // Assert the view has the mocked data
        $response->assertViewHas('dashboardData', $mockData);
    }
}

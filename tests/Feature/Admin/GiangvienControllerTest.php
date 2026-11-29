<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\GiangvienHandler;
use Illuminate\Http\Request;
use Mockery;

class GiangvienControllerTest extends TestCase
{
    /**
     * Test getchucnang returns the correct view for admin.
     *
     * @return void
     */
    public function testGetchucnangReturnsViewForAdmin()
    {
        // Mock handler (not used in this specific method, but needed for constructor)
        $mockHandler = Mockery::mock(GiangvienHandler::class);
        $this->app->instance(GiangvienHandler::class, $mockHandler);

        $response = $this->withSession([
            'emailadmin' => 'admin@vku.udn.vn',
        ])->get('/admincp/chucnangnhiemvu'); // Assuming route URI

        // Note: Without knowing the exact routes, we are testing controller methods directly or guessing a route.
        // It's better to test the controller action directly if routes are ambiguous, but feature tests usually use HTTP.
        // Let's assume the route exists and is configured.
        // For standard Feature test with session:

        // If route is unknown, we can test the controller logic by calling it directly via app()->make
        $controller = $this->app->make(\App\Controller\Admin\GiangvienController::class);

        // We set session for direct call
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->getchucnang();

        $this->assertEquals('admincp.chucnang.list_chucnang', $view->name());
    }

    /**
     * Test getchucnang redirects if not admin.
     *
     * @return void
     */
    public function testGetchucnangRedirectsIfNotAdmin()
    {
        $mockHandler = Mockery::mock(GiangvienHandler::class);
        $this->app->instance(GiangvienHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\GiangvienController::class);

        // Ensure session is cleared
        session()->forget('emailadmin');

        $response = $controller->getchucnang();

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/admincp'), $response->getTargetUrl());
    }

    /**
     * Test getchucnangphong returns the view with mock data
     */
    public function testGetchucnangphongReturnsViewWithData()
    {
        $mockData = ['teachers' => ['teacher1', 'teacher2']];
        $slug = 'cntt';

        $mockHandler = Mockery::mock(GiangvienHandler::class);
        $mockHandler->shouldReceive('getChucNangPhong')
            ->with($slug)
            ->once()
            ->andReturn($mockData);

        $this->app->instance(GiangvienHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\GiangvienController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->getchucnangphong($slug);

        $this->assertEquals('admincp.chucnang.list_chucnang_phong', $view->name());
        $this->assertEquals($mockData['teachers'], $view->getData()['sql']);
        $this->assertEquals($slug, $view->getData()['slug']);
    }

    /**
     * Test postchucnangnhiemvu calls handler and redirects
     */
    public function testPostchucnangnhiemvuCreatesAndRedirects()
    {
        $requestData = [
            'id_gv' => 1,
            'chucnangquanly' => 'mock_ql',
            'chucnanggiangday' => 'mock_gd',
            'chucnangnghiencuukhoahoc' => 'mock_nckh',
            'chucnangphucvucongdong' => 'mock_pvcd',
            'slug' => 'cntt',
        ];

        $request = Request::create('/test', 'POST', $requestData);

        $mockHandler = Mockery::mock(GiangvienHandler::class);
        $mockHandler->shouldReceive('createChucNang')
            ->with([
                'id_gv' => 1,
                'chucnangquanly' => 'mock_ql',
                'chucnanggiangday' => 'mock_gd',
                'chucnangnghiencuukhoahoc' => 'mock_nckh',
                'chucnangphucvucongdong' => 'mock_pvcd',
            ])
            ->once();

        $this->app->instance(GiangvienHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\GiangvienController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $response = $controller->postchucnangnhiemvu($request);

        $this->assertTrue($response->isRedirect());
        // Can't easily assert exactly where without route binding, but can check it's a redirect
    }
}

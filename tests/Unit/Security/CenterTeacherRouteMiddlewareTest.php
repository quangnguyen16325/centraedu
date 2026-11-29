<?php

namespace Tests\Unit\Security;

use App\Http\Middleware\RequireCenterTeacherSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class CenterTeacherRouteMiddlewareTest extends TestCase
{
    /**
     * Ensure unauthenticated requests to /gv/center routes are rejected by route middleware.
     *
     * @return void
     */
    public function testUnauthenticatedRequestsAreBlocked(): void
    {
        $middleware = new RequireCenterTeacherSession();

        $webRequest = Request::create('/gv/center/lop-hoc', 'GET');
        $webResponse = $middleware->handle($webRequest, fn () => new Response('ok', 200));
        $this->assertSame(302, $webResponse->getStatusCode());

        $jsonRequest = Request::create('/gv/center/api/leave-range-sessions', 'GET', [], [], [], [
            'HTTP_ACCEPT' => 'application/json',
        ]);
        $jsonResponse = $middleware->handle($jsonRequest, fn () => new Response('ok', 200));
        $this->assertSame(401, $jsonResponse->getStatusCode());
    }

    /**
     * Ensure authenticated teachers and admin staff pass the route middleware.
     *
     * @return void
     */
    public function testAuthenticatedTeacherOrStaffSessionPasses(): void
    {
        $middleware = new RequireCenterTeacherSession();
        session()->put('emailgv', 'teacher@example.com');

        $request = Request::create('/gv/center/lop-hoc', 'GET');
        $response = $middleware->handle($request, fn () => new Response('ok', 200));
        $this->assertSame(200, $response->getStatusCode());
    }

    /**
     * Ensure gv/center routes attach center.gv.auth middleware while keeping logout public.
     *
     * @return void
     */
    public function testCenterGvRoutesHaveAuthMiddlewareAttached(): void
    {
        $dashboardRoute = Route::getRoutes()->getByName('center.gv.dashboard');
        $logoutRoute = Route::getRoutes()->getByName('center.gv.logout');

        $this->assertNotNull($dashboardRoute);
        $this->assertNotNull($logoutRoute);
        $this->assertContains('center.gv.auth', $dashboardRoute->gatherMiddleware());
        $this->assertNotContains('center.gv.auth', $logoutRoute->gatherMiddleware());
    }

    /**
     * Ensure removed legacy risky files stay absent from repository.
     *
     * @return void
     */
    public function testRemovedRiskyLegacyFilesDoNotExist(): void
    {
        $this->assertFileDoesNotExist(base_path('download-drl.csv'));
        $this->assertFileDoesNotExist(public_path('images/images.php'));
        $this->assertFileDoesNotExist(base_path('tools/php-cs-fixer-v3.phar'));
    }
}

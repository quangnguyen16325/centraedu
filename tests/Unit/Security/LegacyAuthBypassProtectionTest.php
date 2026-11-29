<?php

namespace Tests\Unit\Security;

use App\Controller\Auth\ADLoginController;
use App\Controller\Auth\SVLoginController;
use App\Handler\Auth\ADLoginHandler;
use App\Handler\Auth\SVLoginHandler;
use App\Http\Middleware\RequireAdminSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mockery;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class LegacyAuthBypassProtectionTest extends TestCase
{
    public function testRemovedImpersonationRoutesAreNotRegistered(): void
    {
        $this->assertFalse(Route::has('sv.doiemail'));
        $this->assertFalse(Route::has('ad.doi2'));
    }

    public function testRemainingAdminImpersonationRoutesRequireAdminSessionMiddleware(): void
    {
        $doiRoute = Route::getRoutes()->getByName('ad.doi');
        $this->assertNotNull($doiRoute);
        $this->assertContains('admin.session:emailadmin', $doiRoute->gatherMiddleware());

        foreach (['ad.nhapvai', 'ad.nhapvaidangky', 'ad.nhapvaidangky2', 'ad.phuhuynh'] as $routeName) {
            $route = Route::getRoutes()->getByName($routeName);
            $this->assertNotNull($route, "Route {$routeName} should exist");
            $this->assertContains('admin.session:emailadmin,emailctsv,emailkhaothi', $route->gatherMiddleware());
        }
    }

    public function testRequireAdminSessionMiddlewareRedirectsGuestsAndAllowsAuthorizedRoles(): void
    {
        $middleware = new RequireAdminSession();

        session()->flush();
        $guestRequest = Request::create('/admincp/doi?email=victim', 'GET');
        $guestResponse = $middleware->handle($guestRequest, static fn () => response('ok'), 'emailadmin');
        $this->assertSame(302, $guestResponse->getStatusCode());
        $this->assertStringEndsWith('/admincp', (string)$guestResponse->headers->get('Location'));

        session()->put('emailctsv', 'ctsv@vku.udn.vn');
        $ctsvToDoiResponse = $middleware->handle($guestRequest, static fn () => response('ok'), 'emailadmin');
        $this->assertSame(302, $ctsvToDoiResponse->getStatusCode());

        $ctsvToNhapvaiResponse = $middleware->handle($guestRequest, static fn () => response('ok'), 'emailadmin', 'emailctsv', 'emailkhaothi');
        $this->assertSame(200, $ctsvToNhapvaiResponse->getStatusCode());
    }

    public function testDisabledEndpointsAbortWith403EvenWhenCalledDirectly(): void
    {
        $adHandler = Mockery::mock(ADLoginHandler::class);
        $adController = new ADLoginController($adHandler);

        try {
            $adController->doiemail2(Request::create('/admincp/doi2?email=victim', 'GET'));
            $this->fail('Expected HttpException 403 for doiemail2');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        $svHandler = Mockery::mock(SVLoginHandler::class);
        $svController = new SVLoginController($svHandler);

        try {
            $svController->doiemail(Request::create('/sv/doi?email=victim', 'GET'));
            $this->fail('Expected HttpException 403 for sv doiemail');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }

    public function testNhapvaiBlocksUnauthenticatedAndEscapesXssForAuthorizedStaff(): void
    {
        $adHandler = Mockery::mock(ADLoginHandler::class);
        $adController = new ADLoginController($adHandler);

        session()->flush();
        $guestResp = $adController->nhapvai(Request::create('/admincp/nhapvai?masv=20IT001', 'GET'));
        $this->assertSame(302, $guestResp->getStatusCode());
        $this->assertStringEndsWith('/admincp', (string)$guestResp->headers->get('Location'));

        session()->put('emailadmin', 'admin@vku.udn.vn');
        $xssPayload = '<script>alert(1)</script>';
        $adHandler->shouldReceive('findSinhVienByMasvOrEmail')
            ->once()
            ->with($xssPayload)
            ->andReturn([(object)['email' => 'sv@vku.udn.vn']]);
        $adHandler->shouldReceive('checkXuLyHocVu')
            ->once()
            ->with($xssPayload)
            ->andReturn(true);

        $response = $adController->nhapvai(Request::create('/admincp/nhapvai?masv=' . urlencode($xssPayload), 'GET'));
        $this->assertSame(403, $response->getStatusCode());
        $this->assertStringNotContainsString('<script>', (string)$response->getContent());
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', (string)$response->getContent());
    }

    public function testPhuhuynhBlocksUnauthenticatedAccess(): void
    {
        $adHandler = Mockery::mock(ADLoginHandler::class);
        $adHandler->shouldNotReceive('findSinhVienChiTietByMasvOrEmail');
        $adController = new ADLoginController($adHandler);

        session()->flush();
        $response = $adController->phuhuynh(Request::create('/admincp/phuhuynh?masv=20IT001', 'GET'));
        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringEndsWith('/admincp', (string)$response->headers->get('Location'));
    }

    public function testPostLoginAdDoesNotHardcode123456Password(): void
    {
        $adHandler = Mockery::mock(ADLoginHandler::class);
        $adController = new ADLoginController($adHandler);

        Auth::shouldReceive('attempt')->never();
        $missingPasswordReq = Request::create('/admincp', 'POST', ['username' => 'admin']);
        $response = $adController->postLoginAD($missingPasswordReq);
        $this->assertSame(302, $response->getStatusCode());

        Auth::shouldReceive('attempt')
            ->once()
            ->with([
                'username' => 'admin',
                'password' => 'real-secret-password',
                'level' => 3,
            ])
            ->andReturn(false);

        $realPasswordReq = Request::create('/admincp', 'POST', [
            'username' => 'admin',
            'password' => 'real-secret-password',
        ]);
        $adController->postLoginAD($realPasswordReq);
    }

    public function testPostLoginsvDoesNotHardcode123456Password(): void
    {
        $svHandler = Mockery::mock(SVLoginHandler::class);
        $svController = new SVLoginController($svHandler);

        Auth::shouldReceive('attempt')->never();
        $missingPasswordReq = Request::create('/sv', 'POST', ['username' => '20IT001']);
        $response = $svController->postLoginsv($missingPasswordReq);
        $this->assertSame(302, $response->getStatusCode());

        Auth::shouldReceive('attempt')
            ->once()
            ->with([
                'username' => '20IT001',
                'password' => 'student-secret-password',
                'level' => 2,
            ])
            ->andReturn(false);

        $realPasswordReq = Request::create('/sv', 'POST', [
            'username' => '20IT001',
            'password' => 'student-secret-password',
        ]);
        $svController->postLoginsv($realPasswordReq);
    }
}

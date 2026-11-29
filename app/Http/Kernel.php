<?php

namespace App\Http;

use App\Http\Middleware\BlockOnCenter;
use App\Http\Middleware\Cors;
use App\Http\Middleware\EnforceHomeworkWebviewScope;
use App\Http\Middleware\RequireAdminSession;
use App\Http\Middleware\RequireCenterTeacherSession;
use App\Http\Middleware\TrackCenterReferral;
use App\Http\Middleware\TrustHosts;
use App\Http\Middleware\TrustProxies;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        TrustProxies::class,
        TrustHosts::class,
        Cors::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            Middleware\DetectCenterDomain::class,
            Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            TrackCenterReferral::class,
            Middleware\RestrictCenterInternalStaffScope::class,
            EnforceHomeworkWebviewScope::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'throttle:60,1',
            'bindings',
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => Middleware\RedirectIfAuthenticated::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'cors' => Cors::class,
        'block.on.center' => BlockOnCenter::class,
        'center.domain.only' => Middleware\CenterDomainOnly::class,
        'center.student.activation' => Middleware\EnsureCenterStudentActivation::class,
        'center.auth' => Middleware\CenterUserAuthorizationMiddleware::class,
        'admin.session' => RequireAdminSession::class,
        'center.gv.auth' => RequireCenterTeacherSession::class,
    ];
}

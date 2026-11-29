<?php

namespace App\Providers;

use App\Handler\Center\BbbPrejoinHandler;
use App\Constants\HocVienAssessmentConstants;
use App\Entity\AppUser;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Controller';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot(): void
    {
        $prejoinThrottleResponse = static fn (Request $request, array $headers) => app(BbbPrejoinHandler::class)->rateLimited($request, $headers);

        RateLimiter::for('api-auth', static function (Request $request): array {
            $email = strtolower(trim((string)$request->input('email', '')));
            $ip = (string)$request->ip();

            $limits = [
                Limit::perMinute(10)->by('api-auth-ip:' . $ip),
            ];

            if ('' !== $email) {
                $limits[] = Limit::perMinute(5)->by('api-auth-acct:' . hash('sha256', $email) . '|' . $ip);
            }

            return $limits;
        });

        RateLimiter::for('bbb-prejoin-view', function (Request $request) use ($prejoinThrottleResponse): array {
            $tokenHash = hash('sha256', (string)$request->route('token'));

            return [
                Limit::perMinute(600)->by('bbb-prejoin-view-ip:' . $request->ip())->response($prejoinThrottleResponse),
                Limit::perMinute(60)->by('bbb-prejoin-view-token:' . $tokenHash)->response($prejoinThrottleResponse),
            ];
        });
        RateLimiter::for('bbb-prejoin-join', function (Request $request) use ($prejoinThrottleResponse): array {
            $tokenHash = hash('sha256', (string)$request->route('token'));

            return [
                Limit::perMinute(300)->by('bbb-prejoin-join-ip:' . $request->ip())->response($prejoinThrottleResponse),
                Limit::perMinute(10)->by('bbb-prejoin-join-token:' . $tokenHash)->response($prejoinThrottleResponse),
            ];
        });

        RateLimiter::for('bbb-public-view', static fn (Request $request) => Limit::perMinute(120)
            ->by('bbb-public-view:' . $request->ip())->response($prejoinThrottleResponse));

        RateLimiter::for('bbb-public-join', function (Request $request) use ($prejoinThrottleResponse): array {
            $tokenHash = hash('sha256', (string)$request->route('token'));

            return [
                Limit::perMinute(300)->by('bbb-public-ip:' . $request->ip())->response($prejoinThrottleResponse),
                Limit::perMinute(10)->by('bbb-public-browser:' . $tokenHash . ':' . $request->session()->getId())->response($prejoinThrottleResponse),
            ];
        });

        RateLimiter::for(HocVienAssessmentConstants::HOMEWORK_PREVIEW_RATE_LIMITER, static function (Request $request): Limit {
            $user = $request->user();
            $studentCode = $user instanceof AppUser ? (string)$user->masv : '';

            if ('' === $studentCode && $request->hasSession() && $request->session()->get('is_center_sv')) {
                $studentCode = (string)$request->session()->get('masv', '');
            }

            $key = '' !== $studentCode ? 'student:' . hash('sha256', $studentCode) : 'ip:' . $request->ip();

            return Limit::perMinute(HocVienAssessmentConstants::HOMEWORK_PREVIEW_REQUESTS_PER_MINUTE)->by('homework-preview:' . $key);
        });

        RateLimiter::for(HocVienAssessmentConstants::HOMEWORK_PDF_RATE_LIMITER, static function (Request $request): Limit {
            $studentCode = (string)$request->session()->get('masv', '');

            return Limit::perMinute(HocVienAssessmentConstants::HOMEWORK_PDF_REQUESTS_PER_MINUTE)
                ->by('homework-pdf:' . hash('sha256', $studentCode ?: (string)$request->ip()));
        });

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }
}

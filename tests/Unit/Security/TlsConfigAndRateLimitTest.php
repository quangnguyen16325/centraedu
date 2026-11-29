<?php

namespace Tests\Unit\Security;

use App\Services\TlsCertificateResolver;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TlsConfigAndRateLimitTest extends TestCase
{
    public function testNoTlsVerifyFalseRemainsInHardenedFiles(): void
    {
        $files = [
            'app/Controller/SocialAccountController.php',
            'app/Factories/LiveKitSdkFactory.php',
            'app/Handler/Admin/Center/GoogleDriveHandler.php',
            'app/Jobs/SyncRecordingToDrive.php',
            'app/Services/CloudStorageService.php',
        ];

        foreach ($files as $relative) {
            $code = (string)file_get_contents(base_path($relative));
            $this->assertStringNotContainsString("'verify' => false", $code, "TLS verify => false must be removed from {$relative}");
        }

        $option = TlsCertificateResolver::verifyOption();
        $this->assertNotFalse($option);
    }

    public function testSanctumSessionAndDebugHideConfigsAreHardened(): void
    {
        $this->assertNotNull(config('sanctum.expiration'));
        $this->assertGreaterThan(0, (int)config('sanctum.expiration'));

        $this->assertSame('lax', config('session.same_site'));
        $this->assertLessThanOrEqual(480, (int)config('session.lifetime'));
        $this->assertNotSame('.ig-sol.com', config('session.domain'));

        $debugHide = config('app.debug_hide._ENV', []);
        $this->assertIsArray($debugHide);
        $this->assertContains('CLOUDFLARE_R2_SECRET_ACCESS_KEY', $debugHide);
        $this->assertContains('PAYOS_API_KEY', $debugHide);
        $this->assertContains('BBB_SECRET', $debugHide);
        $this->assertContains('LIVEKIT_API_SECRET', $debugHide);
        $this->assertContains('GOOGLE_CLIENT_SECRET', $debugHide);
    }

    public function testApiAuthRoutesUseStrictRateLimiter(): void
    {
        $this->assertNotNull(RateLimiter::limiter('api-auth'));

        $authUris = [
            'api/v1/auth/login',
            'api/v1/auth/social',
            'api/v1/auth/forgot-password',
            'api/v1/auth/verify-otp',
            'api/v1/auth/reset-password',
        ];

        foreach ($authUris as $uri) {
            $matched = collect(Route::getRoutes()->getRoutes())
                ->first(static fn ($route): bool => $uri === $route->uri() && in_array('POST', $route->methods(), true));

            $this->assertNotNull($matched, "Route POST {$uri} must exist");
            $this->assertContains('throttle:api-auth', $matched->gatherMiddleware());
        }
    }
}

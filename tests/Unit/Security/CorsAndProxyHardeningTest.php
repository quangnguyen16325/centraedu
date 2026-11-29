<?php

namespace Tests\Unit\Security;

use App\Http\Middleware\Cors;
use App\Http\Middleware\TrustHosts;
use App\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use ReflectionMethod;
use Tests\TestCase;

class CorsAndProxyHardeningTest extends TestCase
{
    public function testCorsRejectsDisallowedOriginWithoutReflectingOrAllowingCredentials(): void
    {
        config()->set('cors.allowed_origins', ['https://daotao.vku.udn.vn', 'https://edura.edu.vn']);
        config()->set('cors.allowed_origin_patterns', []);

        $middleware = new Cors();

        $evilRequest = Request::create('https://daotao.vku.udn.vn/api/v1/auth/me', 'GET');
        $evilRequest->headers->set('Origin', 'https://evil.com');

        $response = $middleware->handle($evilRequest, static fn () => response()->json(['ok' => true]));

        $this->assertNull($response->headers->get('Access-Control-Allow-Origin'));
        $this->assertNull($response->headers->get('Access-Control-Allow-Credentials'));
        $this->assertStringContainsString('Origin', (string)$response->headers->get('Vary'));

        $evilPreflight = Request::create('https://daotao.vku.udn.vn/api/v1/auth/me', 'OPTIONS');
        $evilPreflight->headers->set('Origin', 'https://evil.com');

        $preflightResp = $middleware->handle($evilPreflight, static fn () => response('never'));
        $this->assertSame(403, $preflightResp->getStatusCode());
        $this->assertNull($preflightResp->headers->get('Access-Control-Allow-Origin'));
    }

    public function testCorsAllowsConfiguredOriginWithCredentialsAndVaryOrigin(): void
    {
        config()->set('cors.allowed_origins', ['https://daotao.vku.udn.vn', 'https://edura.edu.vn']);

        $middleware = new Cors();

        $goodRequest = Request::create('https://daotao.vku.udn.vn/api/v1/auth/me', 'GET');
        $goodRequest->headers->set('Origin', 'https://edura.edu.vn');

        $response = $middleware->handle($goodRequest, static fn () => response()->json(['ok' => true]));

        $this->assertSame('https://edura.edu.vn', $response->headers->get('Access-Control-Allow-Origin'));
        $this->assertSame('true', $response->headers->get('Access-Control-Allow-Credentials'));
        $this->assertStringContainsString('Origin', (string)$response->headers->get('Vary'));

        $goodPreflight = Request::create('https://daotao.vku.udn.vn/api/v1/auth/me', 'OPTIONS');
        $goodPreflight->headers->set('Origin', 'https://edura.edu.vn');

        $preflightResp = $middleware->handle($goodPreflight, static fn () => response('never'));
        $this->assertSame(204, $preflightResp->getStatusCode());
        $this->assertSame('https://edura.edu.vn', $preflightResp->headers->get('Access-Control-Allow-Origin'));
    }

    public function testTrustProxiesDoesNotDefaultToWildcard(): void
    {
        config()->set('app.trusted_proxies', '');

        $middleware = new TrustProxies();
        $method = new ReflectionMethod($middleware, 'proxies');
        $method->setAccessible(true);

        $proxies = $method->invoke($middleware);

        $this->assertIsArray($proxies);
        $this->assertNotContains('*', $proxies);
        $this->assertContains('127.0.0.1', $proxies);
        $this->assertContains('100.64.0.0/10', $proxies);
        $this->assertContains('173.245.48.0/20', $proxies);

        $mappedRequest = Request::create('http://kotora.edu.vn/mobile/homework/webview/bootstrap', 'GET', [], [], [], [
            'REMOTE_ADDR' => '::ffff:127.0.0.1',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'evil.example.com',
        ]);

        $middleware->handle($mappedRequest, static fn () => response('ok'));

        $this->assertTrue($mappedRequest->isSecure());
        $this->assertSame('kotora.edu.vn', $mappedRequest->getHost());

        $modRemoteIpRequest = Request::create('http://kotora.edu.vn/mobile/homework/webview/bootstrap', 'GET', [], [], [], [
            'REMOTE_ADDR' => '203.0.113.55',
            'HTTP_CF_RAY' => 'a5fa2b65ba88858b-HKG',
            'HTTP_CF_VISITOR' => '{"scheme":"https"}',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '198.51.100.9',
            'HTTP_X_FORWARDED_HOST' => 'evil.example.com',
        ]);

        $middleware->handle($modRemoteIpRequest, static fn () => response('ok'));

        $this->assertTrue($modRemoteIpRequest->isSecure());
        $this->assertSame('203.0.113.55', $modRemoteIpRequest->ip());
        $this->assertSame('kotora.edu.vn', $modRemoteIpRequest->getHost());
    }

    public function testTrustHostsProvidesExpectedDomainPatterns(): void
    {
        $middleware = new TrustHosts($this->app);
        $hosts = $middleware->hosts();

        $this->assertContains('^(.+\.)?vku\.udn\.vn$', $hosts);
        $this->assertContains('^(.+\.)?edura\.edu\.vn$', $hosts);
        $this->assertContains('^(.+\.)?kotora\.edu\.vn$', $hosts);
        $this->assertContains('^(.+\.)?ig-sol\.com$', $hosts);
    }
}

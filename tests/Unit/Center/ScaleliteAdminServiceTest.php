<?php

namespace Tests\Unit\Center;

use App\Services\Center\ScaleliteAdminService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class ScaleliteAdminServiceTest extends TestCase
{
    private const SECRET = 'test-loadbalancer-secret';

    /**
     * Configure the Scalelite admin API for each test.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'bbb.secret' => self::SECRET,
            'bbb.scalelite_admin_url' => 'https://lb.example.test/scalelite/api/',
        ]);
    }

    /**
     * Sign requests with the action, query string and load balancer secret.
     *
     * @return void
     */
    public function testBuildSignedUrl(): void
    {
        $service = new ScaleliteAdminService();

        $this->assertSame(
            'https://lb.example.test/scalelite/api/getServers?checksum=' . hash('sha256', 'getServers' . self::SECRET),
            $service->buildSignedUrl('getServers')
        );
        $this->assertSame(
            'https://lb.example.test/scalelite/api/getServerInfo?id=abc-1&checksum='
            . hash('sha256', 'getServerInfoid=abc-1' . self::SECRET),
            $service->buildSignedUrl('getServerInfo', ['id' => 'abc-1'])
        );
    }

    /**
     * Never return BBB secrets from the server list.
     *
     * @return void
     */
    public function testGetServersDropsSecrets(): void
    {
        Http::fake([
            'lb.example.test/*' => Http::response([[
                'id' => 'abc-1',
                'url' => 'https://online.kotora.edu.vn/bigbluebutton/api/',
                'secret' => 'bbb-secret',
                'tag' => 'bbb1',
                'state' => 'enabled',
                'load' => '3.0',
                'online' => 'online',
            ]]),
        ]);

        $servers = (new ScaleliteAdminService())->getServers();

        $this->assertCount(1, $servers);
        $this->assertArrayNotHasKey('secret', $servers[0]);
        $this->assertSame('online.kotora.edu.vn', $servers[0]['host']);
    }

    /**
     * Treat the Scalelite "no servers" response as an empty list.
     *
     * @return void
     */
    public function testGetServersWithoutServers(): void
    {
        Http::fake(['lb.example.test/*' => Http::response(['error' => 'No servers are configured'], 404)]);

        $this->assertSame([], (new ScaleliteAdminService())->getServers());
    }

    /**
     * Report HTTP errors such as a Cloudflare block.
     *
     * @return void
     */
    public function testGetServersFailsOnForbidden(): void
    {
        Http::fake(['lb.example.test/*' => Http::response('<html>blocked</html>', 403)]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('HTTP 403');

        (new ScaleliteAdminService())->getServers();
    }

    /**
     * Send the state change as JSON with the server id in the signed query string.
     *
     * @return void
     */
    public function testUpdateServerState(): void
    {
        Http::fake([
            'lb.example.test/*' => Http::response([
                'id' => 'abc-1',
                'url' => 'https://online2.kotora.edu.vn/bigbluebutton/api/',
                'secret' => 'bbb-secret',
                'state' => 'cordoned',
                'online' => 'online',
            ]),
        ]);

        $server = (new ScaleliteAdminService())->updateServerState('abc-1', 'cordon');

        $this->assertSame('cordoned', $server['state']);
        $this->assertArrayNotHasKey('secret', $server);

        Http::assertSent(function (Request $request): bool {
            return 'POST' === $request->method()
                && str_starts_with($request->url(), 'https://lb.example.test/scalelite/api/updateServer?id=abc-1&checksum=')
                && str_ends_with($request->url(), hash('sha256', 'updateServerid=abc-1' . self::SECRET))
                && $request->isJson()
                && ['server' => ['state' => 'cordon']] === $request->data();
        });
    }

    /**
     * Reject unknown state actions before calling Scalelite.
     *
     * @return void
     */
    public function testUpdateServerStateRejectsUnknownAction(): void
    {
        Http::fake();

        $this->expectException(InvalidArgumentException::class);

        try {
            (new ScaleliteAdminService())->updateServerState('abc-1', 'panic');
        } finally {
            Http::assertNothingSent();
        }
    }

    /**
     * Stay unconfigured without an admin URL.
     *
     * @return void
     */
    public function testIsConfigured(): void
    {
        $this->assertTrue((new ScaleliteAdminService())->isConfigured());

        config(['bbb.scalelite_admin_url' => '']);

        $this->assertFalse((new ScaleliteAdminService())->isConfigured());
    }
}

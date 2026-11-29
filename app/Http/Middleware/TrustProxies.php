<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

class TrustProxies extends Middleware
{
    /**
     * Default trusted reverse proxies: loopback, RFC1918/CGNAT/ULA LAN, and official Cloudflare IP ranges.
     *
     * @var array<int, string>
     */
    private const DEFAULT_TRUSTED_PROXIES = [
        '127.0.0.1',
        '::1',
        '10.0.0.0/8',
        '100.64.0.0/10',
        '172.16.0.0/12',
        '192.168.0.0/16',
        'fc00::/7',
        'fe80::/10',
        // Cloudflare IPv4 ranges (https://www.cloudflare.com/ips-v4)
        '173.245.48.0/20',
        '103.21.244.0/22',
        '103.22.200.0/22',
        '103.31.4.0/22',
        '141.101.64.0/18',
        '108.162.192.0/18',
        '190.93.240.0/20',
        '188.114.96.0/20',
        '197.234.240.0/22',
        '198.41.128.0/17',
        '162.158.0.0/15',
        '104.16.0.0/13',
        '104.24.0.0/14',
        '172.64.0.0/13',
        '131.0.72.0/22',
        // Cloudflare IPv6 ranges (https://www.cloudflare.com/ips-v6)
        '2400:cb00::/32',
        '2606:4700::/32',
        '2803:f800::/32',
        '2405:b500::/32',
        '2405:8100::/32',
        '2a06:98c0::/29',
        '2c0f:f248::/32',
    ];

    /**
     * The headers that should be used to detect proxies (X-Forwarded-Host intentionally excluded).
     *
     * @var int
     */
    protected $headers = Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;

    /**
     * Specify the IP addresses to trust explicitly, including IPv4-mapped IPv6 addresses.
     *
     * @param Request $request
     * @param array $trustedIps
     *
     * @return void
     */
    protected function setTrustedProxyIpAddressesToSpecificIps(Request $request, array $trustedIps)
    {
        $remoteAddr = (string)$request->server->get('REMOTE_ADDR', '');

        if (str_starts_with(strtolower($remoteAddr), '::ffff:')) {
            $mappedIpv4 = substr($remoteAddr, 7);

            if (false !== filter_var($mappedIpv4, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && IpUtils::checkIp($mappedIpv4, $trustedIps)) {
                $trustedIps[] = $remoteAddr;
            }
        }

        parent::setTrustedProxyIpAddressesToSpecificIps($request, $trustedIps);

        if ('' !== $remoteAddr && !$request->isFromTrustedProxy() && $this->hasCloudflareHttpsIndicators($request)) {
            // Apache mod_remoteip rewrites REMOTE_ADDR to the client IP before PHP runs,
            // so trust only scheme/port headers (never X-Forwarded-For or X-Forwarded-Host).
            $request->setTrustedProxies(
                [$remoteAddr],
                Request::HEADER_X_FORWARDED_PROTO | Request::HEADER_X_FORWARDED_PORT
            );
        }
    }

    /**
     * Detect Cloudflare TLS termination headers when mod_remoteip has rewritten REMOTE_ADDR.
     *
     * @param Request $request
     *
     * @return bool
     */
    private function hasCloudflareHttpsIndicators(Request $request): bool
    {
        if ('' === trim((string)$request->headers->get('CF-Ray', ''))) {
            return false;
        }

        if ('https' !== strtolower(trim((string)$request->headers->get('X-Forwarded-Proto', '')))) {
            return false;
        }

        $cfVisitor = json_decode((string)$request->headers->get('CF-Visitor', ''), true);

        return is_array($cfVisitor) && 'https' === strtolower((string)($cfVisitor['scheme'] ?? ''));
    }

    /**
     * Resolve trusted reverse-proxy IPs/CIDRs from configuration instead of wildcard.
     *
     * @return array|string|null
     */
    protected function proxies(): array|string|null
    {
        $configured = config('app.trusted_proxies');

        if (is_array($configured)) {
            $ips = array_values(array_filter(array_map(
                static fn ($ip): string => trim((string)$ip),
                $configured
            )));

            return !empty($ips) ? $ips : self::DEFAULT_TRUSTED_PROXIES;
        }

        if (is_string($configured)) {
            $trimmed = trim($configured);

            if ('' === $trimmed) {
                return self::DEFAULT_TRUSTED_PROXIES;
            }

            if ('*' === $trimmed || '**' === $trimmed) {
                return $trimmed;
            }

            $ips = array_values(array_filter(array_map('trim', explode(',', $trimmed))));

            return !empty($ips) ? $ips : self::DEFAULT_TRUSTED_PROXIES;
        }

        return self::DEFAULT_TRUSTED_PROXIES;
    }
}

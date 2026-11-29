<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * Middleware to detect if the current request is from a center domain.
 *
 * Reads domain→type mapping from table_options (cached 60 min).
 * Sets config('app.is_center') and shares $is_center_domain to all views.
 *
 * Domain config in table_options:
 *   function = 'site_domain'
 *   value1   = 'center.ig-sol.com'   (the domain)
 *   value2   = 'center'              (the site type)
 */
class DetectCenterDomain
{
    private const PUBLIC_SUFFIXES = [
        'edu.vn',
    ];

    /**
     * @param $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try {
            $domainMap = Cache::remember('site_domain_map', 3600, function () {
                return DB::table('table_options')
                    ->where('function', 'site_domain')
                    ->pluck('value2', 'value1')
                    ->toArray();
            });
        } catch (Exception $e) {
            $domainMap = [];
            Cache::forget('site_domain_map');
        }

        $host = $request->getHost();
        $siteType = $domainMap[$host] ?? 'default';
        $hostBrands = config('center_brand.hosts', []);
        $hostBrand = $hostBrands[strtolower($host)] ?? [];

        $isExam = ('exam' === $siteType);
        $isCenter = ('center' === $siteType || $isExam);

        config([
            'app.is_center' => $isCenter,
            'app.is_exam' => $isExam,
            'app.site_type' => $siteType,
        ]);

        // Share to all Blade views
        $centerBase = $isCenter ? '' : '/center';
        $hvBase = $isCenter ? '/hoc-vien' : '/sv/center';
        view()->share('is_center_domain', $isCenter);
        view()->share('is_exam_domain', $isExam);
        view()->share('site_type', $siteType);
        view()->share('centerBase', $centerBase);
        view()->share('hvBase', $hvBase);
        view()->share('center_login_brand', $hostBrand['login'] ?? []);

        $this->configureSessionCookieDomain($host, $siteType, $domainMap);

        return $next($request);
    }

    /**
     * Configure a browser-accepted session cookie domain.
     *
     * @param string $host
     * @param string $siteType
     * @param array $domainMap
     *
     * @return void
     */
    private function configureSessionCookieDomain(string $host, string $siteType, array $domainMap): void
    {
        $host = trim(strtolower($host), '.');

        if ('' === $host || filter_var($host, FILTER_VALIDATE_IP)) {
            return;
        }

        $parts = explode('.', $host);

        if (count($parts) < 3) {
            return;
        }

        $wildcardDomain = '.' . implode('.', array_slice($parts, 1));
        $parentDomain = ltrim($wildcardDomain, '.');

        // An exam subdomain must not leak its session cookie to a parent site served by this app.
        $isExamUnderServedSite = 'exam' === $siteType && array_key_exists($parentDomain, $domainMap);

        if ($isExamUnderServedSite || in_array($parentDomain, self::PUBLIC_SUFFIXES, true)) {
            config(['session.domain' => null]);

            return;
        }

        config(['session.domain' => $wildcardDomain]);
    }
}

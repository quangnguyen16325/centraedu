<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class TrustHosts extends Middleware
{
    /**
     * Return host patterns trusted by the application.
     *
     * @return array
     */
    public function hosts(): array
    {
        $hosts = [
            $this->allSubdomainsOfApplicationUrl(),
            '^(.+\.)?vku\.udn\.vn$',
            '^(.+\.)?vku-udn\.edu\.vn$',
            '^(.+\.)?edura\.edu\.vn$',
            '^(.+\.)?kotora\.edu\.vn$',
            '^(.+\.)?ig-sol\.com$',
            '^localhost$',
            '^127\.0\.0\.1$',
        ];

        $configured = config('app.trusted_hosts', []);

        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }

        if (is_array($configured)) {
            foreach ($configured as $pattern) {
                $trimmed = trim((string)$pattern);

                if ('' !== $trimmed) {
                    $hosts[] = $trimmed;
                }
            }
        }

        foreach ($this->resolveRegisteredSiteDomains() as $domain) {
            $hosts[] = '^' . preg_quote($domain, '/') . '$';
        }

        if ($this->app->environment(['local', 'testing'])) {
            $hosts[] = '^(.+\.)?test$';
        }

        return array_values(array_unique(array_filter($hosts)));
    }

    /**
     * Include any domains registered in table_options (function = site_domain) so multi-tenant hosts stay valid.
     *
     * @return array
     */
    private function resolveRegisteredSiteDomains(): array
    {
        try {
            $domainMap = Cache::remember('site_domain_map', 3600, static function (): array {
                return DB::table('table_options')
                    ->where('function', 'site_domain')
                    ->pluck('value2', 'value1')
                    ->toArray();
            });

            return array_values(array_filter(array_map(
                static fn ($host): string => strtolower(trim((string)$host)),
                array_keys(is_array($domainMap) ? $domainMap : [])
            )));
        } catch (Throwable) {
            return [];
        }
    }
}

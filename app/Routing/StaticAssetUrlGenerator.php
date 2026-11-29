<?php

namespace App\Routing;

use Illuminate\Routing\UrlGenerator;

class StaticAssetUrlGenerator extends UrlGenerator
{
    /**
     * Public static prefixes mirrored to the Cloudflare R2 static bucket.
     * Dynamic upload prefixes such as storage/ and uploads/ intentionally stay on origin.
     *
     * @var array<int, string>
     */
    public const CDN_PREFIXES = [
        'css/',
        'js/',
        'images/',
        'fonts/',
        'assets/',
        'audio/',
        'vendor/bootstrap/',
        'vendor/jquery/',
        'vendor/hls.js/',
        'vendor/Chart.js/',
    ];

    /**
     * Generate a URL to an application asset, offloading pure static assets to Cloudflare R2 when configured.
     *
     * @param string $path
     * @param bool|null $secure
     *
     * @return string
     */
    public function asset($path, $secure = null)
    {
        if ($this->isValidUrl($path)) {
            return $path;
        }

        $staticBase = rtrim((string)config('app.static_asset_url', ''), '/');

        if ('' === $staticBase) {
            return parent::asset($path, $secure);
        }

        $clean = ltrim(preg_replace('#^(?:\./|public/)#', '', ltrim((string)$path, '/')) ?? '', '/');

        if ('' === $clean || !$this->matchesCdnPrefix($clean)) {
            return parent::asset($path, $secure);
        }

        return $staticBase . '/' . $clean;
    }

    /**
     * Determine whether a normalized relative path belongs to the static R2 mirror.
     *
     * @param string $cleanPath
     *
     * @return bool
     */
    private function matchesCdnPrefix(string $cleanPath): bool
    {
        $pathWithoutQuery = explode('?', $cleanPath, 2)[0];

        if (preg_match('/\.(?:php|map|psd|bak)$/i', $pathWithoutQuery)) {
            return false;
        }

        foreach (self::CDN_PREFIXES as $prefix) {
            if (str_starts_with($pathWithoutQuery, $prefix)) {
                return true;
            }
        }

        return false;
    }
}

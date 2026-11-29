<?php

namespace App\Services\Api;

use Carbon\CarbonImmutable;
use GuzzleHttp\Psr7\Utils;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Throwable;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CloudworksHlsService
{
    public const HOST = 'storage.cluster.cloudworks.asia';
    public const KEY_HOST = 'key.v2.vod.ows.vn';
    public const DURATION_CACHE_PREFIX = 'mobile-hls-duration:v1:';
    private const MAX_MANIFEST_BYTES = 1048576;

    /**
     * Return an authorized Cloudworks VOD manifest with native-compatible child URLs.
     *
     * @param string $root
     * @param mixed $requested
     * @param int $classId
     * @param string $contentKey
     * @param int $expires
     *
     * @return Response
     */
    public function playlist(string $root, mixed $requested, int $classId, string $contentKey, int $expires): Response
    {
        $source = null === $requested ? $root : $requested;
        abort_unless(is_string($source) && strlen($source) <= 4096, 422, 'hls_invalid_playlist');
        $this->assertSource($root, $source);
        $manifest = $this->fetch($source);
        $sequence = 0;
        $output = [];

        foreach (preg_split('/\r?\n/', $manifest) as $line) {
            $line = trim($line);

            if (preg_match('/^#EXT-X-MEDIA-SEQUENCE:(\d+)$/', $line, $match)) {
                $sequence = (int)$match[1];
            }

            if (str_starts_with($line, '#')) {
                $isKey = str_starts_with($line, '#EXT-X-KEY:') || str_starts_with($line, '#EXT-X-SESSION-KEY:');
                $line = preg_replace_callback('/URI="([^"\r\n]+)"/', function (array $match) use ($root, $source, $classId, $contentKey, $expires, $isKey): string {
                    $uri = $this->resolve($source, $match[1]);
                    $this->assertSource($root, $uri, $isKey);

                    return 'URI="' . $this->clientUrl($uri, $classId, $contentKey, $expires) . '"';
                }, $line);
            } elseif ('' !== $line) {
                $uri = $this->resolve($source, $line);

                if ('log.v2.vod.ows.vn' === parse_url($uri, PHP_URL_HOST)) {
                    $quality = pathinfo((string)parse_url($source, PHP_URL_PATH), PATHINFO_FILENAME);
                    $uri = $this->resolve($source, $quality . '_' . str_pad((string)$sequence, 3, '0', STR_PAD_LEFT) . '.ts');
                }

                $this->assertSource($root, $uri);
                $isPlaylist = 'm3u8' === strtolower(pathinfo((string)parse_url($uri, PHP_URL_PATH), PATHINFO_EXTENSION));
                $line = $this->clientUrl($uri, $classId, $contentKey, $expires);

                if (!$isPlaylist) {
                    $sequence++;
                }
            }

            $output[] = $line;
        }

        return response(implode("\n", $output), 200, [
            'Content-Type' => 'application/vnd.apple.mpegurl',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    /**
     * Verify VOD duration once per source without scanning media segments.
     *
     * @param string $root
     *
     * @return int
     */
    public function duration(string $root): int
    {
        $key = self::DURATION_CACHE_PREFIX . hash('sha256', $root);
        $cached = Cache::get($key);

        if (is_int($cached) && $cached > 0) {
            return $cached;
        }

        $this->assertSource($root, $root);
        $manifest = $this->fetch($root);

        if (str_contains($manifest, '#EXT-X-STREAM-INF:')) {
            abort_unless(preg_match('/#EXT-X-STREAM-INF:[^\r\n]*\r?\n([^#\r\n]+)/', $manifest, $match), 422, 'hls_invalid_manifest');
            $child = $this->resolve($root, trim($match[1]));
            $this->assertSource($root, $child);
            $manifest = $this->fetch($child);
        }

        abort_unless(str_contains($manifest, '#EXT-X-ENDLIST'), 422, 'hls_vod_required');
        preg_match_all('/#EXTINF:([0-9.]+)/', $manifest, $matches);
        $duration = (int)floor(array_sum(array_map('floatval', $matches[1])));
        abort_unless($duration > 0, 422, 'hls_invalid_duration');
        Cache::put($key, $duration, now()->addDay());

        return $duration;
    }

    /**
     * Fetch a bounded public manifest without forwarding LMS credentials or following redirects.
     *
     * @param string $source
     *
     * @return string
     */
    private function fetch(string $source): string
    {
        $key = 'mobile-hls-manifest:v1:' . hash('sha256', $source);
        $cached = Cache::get($key);

        if (is_string($cached)) {
            return $cached;
        }

        try {
            $response = Http::connectTimeout(2)->timeout(5)
                ->withOptions(['allow_redirects' => false, 'stream' => true])->get($source);
        } catch (Throwable) {
            abort(503, 'hls_upstream_unavailable');
        }

        if (in_array($response->status(), [401, 403], true)) {
            abort(502, 'hls_upstream_access_denied');
        }

        abort_if(404 === $response->status(), 404, 'hls_missing_source');
        abort_unless($response->successful(), 502, 'hls_upstream_error');
        $body = $response->toPsrResponse()->getBody();
        $content = '';

        try {
            while (!$body->eof()) {
                $content .= $body->read(8192);
                abort_if(strlen($content) > self::MAX_MANIFEST_BYTES, 422, 'hls_manifest_too_large');
            }
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (Throwable) {
            abort(503, 'hls_upstream_unavailable');
        } finally {
            $body->close();
        }

        abort_unless(str_starts_with(ltrim($content, "\xEF\xBB\xBF \r\n"), '#EXTM3U'), 422, 'hls_invalid_manifest');
        abort_unless(str_contains($content, '#EXT-X-STREAM-INF:') || str_contains($content, '#EXT-X-ENDLIST'), 422, 'hls_vod_required');
        $content = ltrim($content, "\xEF\xBB\xBF \r\n");
        Cache::put($key, $content, now()->addSeconds(60));

        return $content;
    }

    /**
     * Restrict every URI to the original HTTPS Cloudworks asset directory.
     *
     * @param string $root
     * @param string $source
     * @param bool $key
     *
     * @return void
     */
    private function assertSource(string $root, string $source, bool $key = false): void
    {
        try {
            $uri = Utils::uriFor($source);
            $rootUri = Utils::uriFor($root);
        } catch (InvalidArgumentException) {
            abort(422, 'hls_unsupported_source');
        }
        $directory = rtrim(dirname($rootUri->getPath()), '/') . '/';
        $path = rawurldecode($uri->getPath());
        $publicKey = $key && self::KEY_HOST === strtolower($uri->getHost()) && (bool)preg_match('~^/key/[A-Za-z0-9_-]+$~D', $path);
        abort_unless('https' === $uri->getScheme() && (self::HOST === strtolower($uri->getHost()) || $publicKey)
            && self::HOST === strtolower($rootUri->getHost()) && null === $uri->getPort()
            && '' === $uri->getUserInfo() && '' === $uri->getFragment()
            && ($publicKey || str_starts_with($path, $directory)) && !str_contains($path, '\\')
            && !in_array('..', explode('/', $path), true), 422, 'hls_unsupported_source');
    }

    /**
     * Resolve relative HLS URIs without leaking the LMS bearer token upstream.
     *
     * @param string $base
     * @param string $relative
     *
     * @return string
     */
    private function resolve(string $base, string $relative): string
    {
        try {
            return (string)UriResolver::resolve(Utils::uriFor($base), Utils::uriFor($relative));
        } catch (InvalidArgumentException) {
            abort(422, 'hls_unsupported_source');
        }
    }

    /**
     * Keep playlists on the authenticated LMS endpoint and media on Cloudworks.
     *
     * @param string $uri
     * @param int $classId
     * @param string $contentKey
     * @param int $expires
     *
     * @return string
     */
    private function clientUrl(string $uri, int $classId, string $contentKey, int $expires): string
    {
        if ('m3u8' !== strtolower(pathinfo((string)parse_url($uri, PHP_URL_PATH), PATHINFO_EXTENSION))) {
            return $uri;
        }

        return URL::temporarySignedRoute('api.v1.hv.content.file', CarbonImmutable::createFromTimestamp($expires), [
            'classId' => $classId, 'contentKey' => $contentKey, 'playlist' => $uri,
        ]);
    }
}

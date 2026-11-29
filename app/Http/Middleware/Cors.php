<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Cors
{
    /**
     * Apply strict allowlist-based CORS headers onto the HTTP response.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $this->normalizeOrigin($request->headers->get('Origin'));
        $isAllowedOrigin = null !== $origin && $this->isOriginAllowed($origin, $request);

        if ($request->isMethod('OPTIONS')) {
            if (null !== $origin && !$isAllowedOrigin) {
                return response('', 403, ['Vary' => 'Origin']);
            }

            $preflight = response('', 204);

            return $this->applyCorsHeaders($preflight, $origin, $isAllowedOrigin);
        }

        $response = $next($request);

        if (!$response instanceof Response) {
            $response = response($response);
        }

        return $this->applyCorsHeaders($response, $origin, $isAllowedOrigin);
    }

    /**
     * Attach CORS headers only when the request Origin matches the allowlist.
     *
     * @param Response $response
     * @param string|null $origin
     * @param bool $isAllowedOrigin
     *
     * @return Response
     */
    private function applyCorsHeaders(Response $response, ?string $origin, bool $isAllowedOrigin): Response
    {
        if (null === $origin) {
            return $response;
        }

        $this->appendVaryOrigin($response);

        if (!$isAllowedOrigin) {
            return $response;
        }

        $response->headers->set('Access-Control-Allow-Origin', $origin);

        if ((bool)config('cors.supports_credentials', true)) {
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
        }

        $response->headers->set(
            'Access-Control-Allow-Headers',
            implode(', ', (array)config('cors.allowed_headers', ['Content-Type', 'Authorization', 'X-CSRF-TOKEN', 'X-Requested-With']))
        );
        $response->headers->set(
            'Access-Control-Allow-Methods',
            implode(', ', (array)config('cors.allowed_methods', ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS', 'HEAD']))
        );
        $response->headers->set(
            'Access-Control-Expose-Headers',
            implode(', ', (array)config('cors.exposed_headers', ['Content-Length', 'Content-Range', 'Accept-Ranges']))
        );

        $maxAge = (int)config('cors.max_age', 600);

        if ($maxAge > 0) {
            $response->headers->set('Access-Control-Max-Age', (string)$maxAge);
        }

        return $response;
    }

    /**
     * Determine whether an Origin header is permitted by allowlist or same-origin match.
     *
     * @param string $origin
     * @param Request $request
     *
     * @return bool
     */
    private function isOriginAllowed(string $origin, Request $request): bool
    {
        $sameOrigin = $this->normalizeOrigin($request->getSchemeAndHttpHost());

        if (null !== $sameOrigin && hash_equals($sameOrigin, $origin)) {
            return true;
        }

        $allowedOrigins = array_map(
            fn ($item): ?string => $this->normalizeOrigin(is_string($item) ? $item : null),
            (array)config('cors.allowed_origins', [])
        );

        foreach ($allowedOrigins as $allowed) {
            if (null !== $allowed && hash_equals($allowed, $origin)) {
                return true;
            }
        }

        foreach ((array)config('cors.allowed_origin_patterns', []) as $pattern) {
            if (is_string($pattern) && '' !== $pattern && 1 === @preg_match($pattern, $origin)) {
                return true;
            }
        }

        if (app()->environment(['local', 'testing'])) {
            return 1 === preg_match('#^https?://(localhost|127\.0\.0\.1)(:[0-9]{1,5})?$#i', $origin);
        }

        return false;
    }

    /**
     * Normalize an HTTP Origin string.
     *
     * @param string|null $origin
     *
     * @return string|null
     */
    private function normalizeOrigin(?string $origin): ?string
    {
        if (null === $origin) {
            return null;
        }

        $trimmed = rtrim(trim($origin), '/');

        if ('' === $trimmed || 'null' === strtolower($trimmed)) {
            return null;
        }

        $parts = parse_url($trimmed);

        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $scheme = strtolower($parts['scheme']);

        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower($parts['host']);
        $port = isset($parts['port']) ? ':' . (int)$parts['port'] : '';

        return $scheme . '://' . $host . $port;
    }

    /**
     * Ensure Vary header includes Origin without clobbering existing values.
     *
     * @param Response $response
     *
     * @return void
     */
    private function appendVaryOrigin(Response $response): void
    {
        $existing = (string)$response->headers->get('Vary', '');
        $values = array_filter(array_map('trim', explode(',', $existing)));

        if (!in_array('Origin', $values, true)) {
            $values[] = 'Origin';
            $response->headers->set('Vary', implode(', ', $values));
        }
    }
}

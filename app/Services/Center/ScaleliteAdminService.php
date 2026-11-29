<?php

namespace App\Services\Center;

use App\Constants\BbbOpsConstants;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ScaleliteAdminService
{
    /**
     * Check whether the Scalelite admin API is configured.
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        return '' !== $this->baseUrl() && '' !== (string)config('bbb.secret', '');
    }

    /**
     * List the BBB servers registered in Scalelite without their secrets.
     *
     * @throws RuntimeException
     *
     * @return list<array<string, mixed>>
     */
    public function getServers(): array
    {
        $response = $this->send('get', BbbOpsConstants::SCALELITE_GET_SERVERS);

        if (404 === $response->status()) {
            return [];
        }

        $servers = $this->decode($response);

        return array_values(array_map(
            fn (array $server): array => $this->sanitizeServer($server),
            array_filter($servers, 'is_array')
        ));
    }

    /**
     * Get one BBB server registered in Scalelite without its secret.
     *
     * @param string $serverId
     *
     * @throws RuntimeException
     *
     * @return array<string, mixed>
     */
    public function getServer(string $serverId): array
    {
        $response = $this->send('get', BbbOpsConstants::SCALELITE_GET_SERVER_INFO, ['id' => $serverId]);

        return $this->sanitizeServer($this->decode($response));
    }

    /**
     * Change the Scalelite state of a BBB server.
     *
     * @param string $serverId
     * @param string $action
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array<string, mixed>
     */
    public function updateServerState(string $serverId, string $action): array
    {
        if (!in_array($action, BbbOpsConstants::ACTIONS, true)) {
            throw new InvalidArgumentException('Invalid Scalelite server action.');
        }

        $response = $this->send(
            'post',
            BbbOpsConstants::SCALELITE_UPDATE_SERVER,
            ['id' => $serverId],
            ['server' => ['state' => $action]]
        );

        return $this->sanitizeServer($this->decode($response));
    }

    /**
     * Build a checksum-signed Scalelite admin API URL.
     *
     * @param string $action
     * @param array $query
     *
     * @throws RuntimeException
     *
     * @return string
     */
    public function buildSignedUrl(string $action, array $query = []): string
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Scalelite admin API is not configured.');
        }

        $queryString = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $checksum = hash('sha256', $action . $queryString . (string)config('bbb.secret', ''));
        $separator = '' === $queryString ? '' : $queryString . '&';

        return $this->baseUrl() . '/' . $action . '?' . $separator . 'checksum=' . $checksum;
    }

    /**
     * Send a signed request to the Scalelite admin API.
     *
     * @param string $method
     * @param string $action
     * @param array $query
     * @param array|null $body
     *
     * @throws RuntimeException
     *
     * @return Response
     */
    private function send(string $method, string $action, array $query = [], ?array $body = null): Response
    {
        $url = $this->buildSignedUrl($action, $query);

        try {
            $request = $this->client();

            return 'post' === $method
                ? $request->asJson()->post($url, $body ?? [])
                : $request->get($url);
        } catch (Throwable) {
            throw new RuntimeException('Scalelite admin API request failed.');
        }
    }

    /**
     * Build the HTTP client with the BBB timeouts.
     *
     * @return PendingRequest
     */
    private function client(): PendingRequest
    {
        return Http::accept('application/json')
            ->connectTimeout(max(1, (int)config('bbb.connect_timeout', 5)))
            ->timeout(max(1, (int)config('bbb.timeout', 15)))
            ->withOptions(['verify' => (bool)config('bbb.ssl_verify', true)]);
    }

    /**
     * Decode a Scalelite JSON response.
     *
     * @param Response $response
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function decode(Response $response): array
    {
        $data = $response->json();

        if (!$response->successful() || !is_array($data)) {
            $error = is_array($data) ? (string)($data['error'] ?? '') : '';

            throw new RuntimeException(
                'Scalelite admin API returned HTTP ' . $response->status()
                . ('' !== $error ? ': ' . mb_substr(strip_tags($error), 0, 200) : '.')
            );
        }

        return $data;
    }

    /**
     * Drop the BBB secret and add the server host.
     *
     * @param array $server
     *
     * @return array<string, mixed>
     */
    private function sanitizeServer(array $server): array
    {
        unset($server['secret']);

        $server['host'] = (string)(parse_url((string)($server['url'] ?? ''), PHP_URL_HOST) ?: ($server['url'] ?? ''));

        return $server;
    }

    /**
     * Resolve the configured Scalelite admin API base URL.
     *
     * @return string
     */
    private function baseUrl(): string
    {
        return rtrim(trim((string)config('bbb.scalelite_admin_url', '')), '/');
    }
}

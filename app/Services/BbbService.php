<?php

namespace App\Services;

use App\Constants\BbbConstants;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use SimpleXMLElement;
use Throwable;

class BbbService
{
    /**
     * Check whether BigBlueButton signing is configured.
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        $endpoint = trim((string)config('bbb.url', ''));
        $secret = (string)config('bbb.secret', '');
        $algorithm = strtolower(trim((string)config(
            'bbb.checksum_algorithm',
            BbbConstants::DEFAULT_CHECKSUM_ALGORITHM
        )));

        return (bool)config('bbb.enabled', false)
            && '' !== $secret
            && $this->isValidEndpoint($endpoint)
            && in_array($algorithm, BbbConstants::SUPPORTED_CHECKSUM_ALGORITHMS, true);
    }

    /**
     * Build an authenticated callback URL for a completed BBB meeting.
     *
     * @param int $sessionId
     *
     * @return string
     */
    public function buildMeetingEndedCallbackUrl(int $sessionId): string
    {
        return $this->buildApplicationRouteUrl('api.internal.bbb.meetings.ended', [
            'sessionId' => $sessionId,
            'signature' => $this->meetingEndedCallbackSignature($sessionId),
        ]);
    }

    /**
     * Build the LMS return URL used after leaving a BBB meeting.
     *
     * @return string
     */
    public function buildMeetingFinishedUrl(): string
    {
        return $this->buildApplicationRouteUrl('center.meeting.finished');
    }

    /**
     * Verify a completed BBB meeting callback signature.
     *
     * @param int $sessionId
     * @param string|null $signature
     *
     * @return bool
     */
    public function hasValidMeetingEndedCallbackSignature(int $sessionId, ?string $signature): bool
    {
        return is_string($signature)
            && hash_equals($this->meetingEndedCallbackSignature($sessionId), $signature);
    }

    /**
     * Build a checksum-signed BigBlueButton API URL.
     *
     * @param string $apiCall
     * @param array<array-key, mixed> $parameters
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return string
     */
    public function buildSignedUrl(string $apiCall, array $parameters = []): string
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('BigBlueButton signing is not configured.');
        }

        if (!preg_match('/\A[A-Za-z][A-Za-z0-9]*\z/', $apiCall)) {
            throw new InvalidArgumentException('Invalid BigBlueButton API call.');
        }

        $parameters = $this->normalizeParameters($parameters);
        $query = http_build_query($parameters, '', '&', PHP_QUERY_RFC1738);
        $algorithm = strtolower(trim((string)config(
            'bbb.checksum_algorithm',
            BbbConstants::DEFAULT_CHECKSUM_ALGORITHM
        )));
        $checksum = hash(
            $algorithm,
            $apiCall . $query . (string)config('bbb.secret', '')
        );
        $signedQuery = '' === $query
            ? BbbConstants::PARAM_CHECKSUM . '=' . $checksum
            : $query . '&' . BbbConstants::PARAM_CHECKSUM . '=' . $checksum;

        return rtrim((string)config('bbb.url'), '/') . '/' . $apiCall . '?' . $signedQuery;
    }

    /**
     * Create or recover an idempotent BigBlueButton meeting.
     *
     * @param string $meetingId
     * @param string $name
     * @param array $options
     * @param array $documents
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array
     */
    public function createMeeting(
        string $meetingId,
        string $name,
        array $options = [],
        array $documents = []
    ): array {
        $parameters = array_merge($options, [
            BbbConstants::PARAM_MEETING_ID => $this->normalizeMeetingId($meetingId),
            BbbConstants::PARAM_MEETING_NAME => $this->normalizeRequiredText($name, 'meeting name'),
        ]);

        if (empty($documents)) {
            return $this->callApi(BbbConstants::API_CREATE, $parameters);
        }

        return $this->callApiWithXmlPayload(
            BbbConstants::API_CREATE,
            $parameters,
            $this->buildPresentationPayload($documents)
        );
    }

    /**
     * Build a signed URL for an authenticated LMS user to join a meeting.
     *
     * @param string $meetingId
     * @param string $fullName
     * @param string $role
     * @param string $userId
     * @param array<array-key, mixed> $options
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return string
     */
    public function getJoinUrl(
        string $meetingId,
        string $fullName,
        string $role,
        string $userId,
        array $options = []
    ): string {
        $normalizedRole = strtoupper(trim($role));

        if (!in_array($normalizedRole, BbbConstants::ROLES, true)) {
            throw new InvalidArgumentException('Invalid BigBlueButton participant role.');
        }

        $parameters = array_merge($options, [
            BbbConstants::PARAM_MEETING_ID => $this->normalizeMeetingId($meetingId),
            BbbConstants::PARAM_FULL_NAME => $this->normalizeRequiredText($fullName, 'full name'),
            BbbConstants::PARAM_ROLE => $normalizedRole,
            BbbConstants::PARAM_USER_ID => $this->normalizeRequiredText($userId, 'user ID'),
        ]);

        return $this->buildSignedUrl(BbbConstants::API_JOIN, $parameters);
    }

    /**
     * Send a request to end a BigBlueButton meeting.
     *
     * @param string $meetingId
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return bool
     */
    public function endMeeting(string $meetingId): bool
    {
        $this->callApi(
            BbbConstants::API_END,
            [
                BbbConstants::PARAM_MEETING_ID => $this->normalizeMeetingId($meetingId),
            ],
            [BbbConstants::MESSAGE_KEY_NOT_FOUND]
        );

        return true;
    }

    /**
     * Check whether a BigBlueButton meeting is currently running.
     *
     * @param string $meetingId
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return bool
     */
    public function isMeetingRunning(string $meetingId): bool
    {
        $response = $this->callApi(BbbConstants::API_IS_MEETING_RUNNING, [
            BbbConstants::PARAM_MEETING_ID => $this->normalizeMeetingId($meetingId),
        ]);
        $running = strtolower((string)($response[BbbConstants::RESPONSE_RUNNING] ?? ''));

        if (!in_array($running, [BbbConstants::VALUE_TRUE, BbbConstants::VALUE_FALSE], true)) {
            throw new RuntimeException('BigBlueButton returned an invalid meeting status.');
        }

        return BbbConstants::VALUE_TRUE === $running;
    }

    /**
     * Retrieve normalized BigBlueButton recordings.
     *
     * @param string|null $meetingId
     * @param array<array-key, mixed> $filters
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array{recordings: list<array<string, mixed>>, total_elements: int}
     */
    public function getRecordings(?string $meetingId = null, array $filters = []): array
    {
        if (null !== $meetingId) {
            $filters[BbbConstants::PARAM_MEETING_ID] = $this->normalizeMeetingId($meetingId);
        }

        $response = $this->callApi(BbbConstants::API_GET_RECORDINGS, $filters);
        $recordings = $response[BbbConstants::RESPONSE_RECORDINGS][BbbConstants::RESPONSE_RECORDING] ?? [];
        $recordings = $this->normalizeList($recordings);

        return [
            BbbConstants::RESPONSE_RECORDINGS => $recordings,
            BbbConstants::RESULT_TOTAL_ELEMENTS => isset($response[BbbConstants::RESPONSE_TOTAL_ELEMENTS])
                ? (int)$response[BbbConstants::RESPONSE_TOTAL_ELEMENTS]
                : count($recordings),
        ];
    }

    /**
     * List running BigBlueButton meetings.
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return list<array<string, mixed>>
     */
    public function getMeetings(): array
    {
        $response = $this->callApi(
            BbbConstants::API_GET_MEETINGS,
            [],
            [BbbConstants::MESSAGE_KEY_NO_MEETINGS]
        );

        return $this->normalizeList(
            $response[BbbConstants::RESPONSE_MEETINGS][BbbConstants::RESPONSE_MEETING] ?? []
        );
    }

    /**
     * Retrieve current BigBlueButton meeting details.
     *
     * @param string $meetingId
     * @param int|null $timeoutSeconds
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array|null
     */
    public function getMeetingInfo(string $meetingId, ?int $timeoutSeconds = null): ?array
    {
        $response = $this->callApi(
            BbbConstants::API_GET_MEETING_INFO,
            [
                BbbConstants::PARAM_MEETING_ID => $this->normalizeMeetingId($meetingId),
            ],
            [BbbConstants::MESSAGE_KEY_NOT_FOUND],
            $timeoutSeconds
        );

        if (BbbConstants::MESSAGE_KEY_NOT_FOUND === ($response[BbbConstants::RESPONSE_MESSAGE_KEY] ?? '')) {
            return null;
        }

        return $response;
    }

    /**
     * Check whether a BigBlueButton meeting is currently active with no participants.
     *
     * @param string $meetingId
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return bool
     */
    public function isMeetingEmpty(string $meetingId): bool
    {
        $info = $this->getMeetingInfo($meetingId);

        if (null === $info) {
            return false;
        }

        return 0 === (int)($info['participantCount'] ?? 0);
    }

    /**
     * Normalize parameters before query signing.
     *
     * @param array<array-key, mixed> $parameters
     *
     * @return array<string, bool|float|int|string>
     */
    private function normalizeParameters(array $parameters): array
    {
        $normalized = [];

        foreach ($parameters as $key => $value) {
            if (!is_string($key) || '' === trim($key)) {
                throw new InvalidArgumentException('Invalid BigBlueButton parameter name.');
            }

            if (BbbConstants::PARAM_CHECKSUM === strtolower($key)) {
                throw new InvalidArgumentException('The checksum parameter is reserved.');
            }

            if (null === $value) {
                continue;
            }

            if (!is_scalar($value)) {
                throw new InvalidArgumentException('BigBlueButton parameters must be scalar values.');
            }

            $normalized[$key] = is_bool($value)
                ? ($value ? BbbConstants::VALUE_TRUE : BbbConstants::VALUE_FALSE)
                : $value;
        }

        ksort($normalized, SORT_STRING);

        return $normalized;
    }

    /**
     * Call a signed BigBlueButton API endpoint.
     *
     * @param string $apiCall
     * @param array $parameters
     * @param array $acceptedFailureKeys
     * @param int|null $timeoutSeconds
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array
     */
    private function callApi(
        string $apiCall,
        array $parameters,
        array $acceptedFailureKeys = [],
        ?int $timeoutSeconds = null
    ): array {
        $url = $this->buildSignedUrl($apiCall, $parameters);

        try {
            $response = Http::accept('application/xml')
                ->connectTimeout(max(1, $timeoutSeconds ?? (int)config('bbb.connect_timeout', 5)))
                ->timeout(max(1, $timeoutSeconds ?? (int)config('bbb.timeout', 15)))
                ->withOptions(['verify' => (bool)config('bbb.ssl_verify', true)])
                ->get($url);
        } catch (Throwable) {
            throw new RuntimeException('BigBlueButton API request failed.');
        }

        return $this->parseApiResponse($response, $acceptedFailureKeys);
    }

    /**
     * Call a signed BigBlueButton API endpoint with an XML payload.
     *
     * @param string $apiCall
     * @param array $parameters
     * @param string $payload
     * @param array $acceptedFailureKeys
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return array
     */
    private function callApiWithXmlPayload(
        string $apiCall,
        array $parameters,
        string $payload,
        array $acceptedFailureKeys = []
    ): array {
        $url = $this->buildSignedUrl($apiCall, $parameters);

        try {
            $response = Http::accept('application/xml')
                ->contentType('application/xml')
                ->connectTimeout(max(1, (int)config('bbb.connect_timeout', 5)))
                ->timeout(max(1, (int)config('bbb.timeout', 15)))
                ->withOptions(['verify' => (bool)config('bbb.ssl_verify', true)])
                ->send('POST', $url, ['body' => $payload]);
        } catch (Throwable) {
            throw new RuntimeException('BigBlueButton API request failed.');
        }

        return $this->parseApiResponse($response, $acceptedFailureKeys);
    }

    /**
     * Build an XML payload for BigBlueButton presentation documents.
     *
     * @param array $documents
     *
     * @throws InvalidArgumentException
     *
     * @return string
     */
    private function buildPresentationPayload(array $documents): string
    {
        $items = [];

        foreach ($documents as $presentationDocument) {
            $filename = trim((string)($presentationDocument['filename'] ?? ($presentationDocument['name'] ?? '')));
            $base64 = trim((string)($presentationDocument['base64'] ?? ''));
            $url = trim((string)($presentationDocument['url'] ?? ''));

            if ('' !== $base64) {
                if ('' === $filename) {
                    throw new InvalidArgumentException('Invalid BigBlueButton presentation document.');
                }

                $attributes = [
                    'name' => $filename,
                    'downloadable' => BbbConstants::VALUE_TRUE,
                    'removable' => BbbConstants::VALUE_FALSE,
                ];

                if (!empty($presentationDocument['current'])) {
                    $attributes['current'] = BbbConstants::VALUE_TRUE;
                }

                $encodedAttributes = [];

                foreach ($attributes as $key => $value) {
                    $encodedAttributes[] = $key . '="'
                        . htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '"';
                }

                $items[] = '<document ' . implode(' ', $encodedAttributes) . '>'
                    . $base64 . '</document>';

                continue;
            }

            if ('' === $url || '' === $filename || !filter_var($url, FILTER_VALIDATE_URL)) {
                throw new InvalidArgumentException('Invalid BigBlueButton presentation document.');
            }

            $attributes = [
                'url' => $url,
                'filename' => $filename,
                'downloadable' => BbbConstants::VALUE_TRUE,
                'removable' => BbbConstants::VALUE_FALSE,
            ];

            if (!empty($presentationDocument['current'])) {
                $attributes['current'] = BbbConstants::VALUE_TRUE;
            }

            $encodedAttributes = [];

            foreach ($attributes as $key => $value) {
                $encodedAttributes[] = $key . '="'
                    . htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '"';
            }

            $items[] = '<document ' . implode(' ', $encodedAttributes) . '/>';
        }

        return '<?xml version="1.0" encoding="UTF-8"?><modules><module name="presentation">'
            . implode('', $items) . '</module></modules>';
    }

    /**
     * Parse and validate a BigBlueButton XML response.
     *
     * @param Response $response
     * @param array $acceptedFailureKeys
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function parseApiResponse(Response $response, array $acceptedFailureKeys = []): array
    {
        if (!$response->successful()) {
            throw new RuntimeException('BigBlueButton API returned an HTTP error.');
        }

        $body = $response->body();

        if (false !== stripos($body, '<!DOCTYPE')
            || false !== stripos($body, '<!ENTITY')) {
            throw new RuntimeException('BigBlueButton returned an invalid XML response.');
        }

        $previousState = libxml_use_internal_errors(true);

        try {
            $xml = simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousState);
        }

        if (false === $xml) {
            throw new RuntimeException('BigBlueButton returned an invalid XML response.');
        }

        $data = $this->xmlElementToArray($xml);

        if (!is_array($data)) {
            throw new RuntimeException('BigBlueButton returned an invalid API response.');
        }

        if (BbbConstants::RETURN_CODE_SUCCESS
            !== strtoupper((string)($data[BbbConstants::RESPONSE_RETURN_CODE] ?? ''))) {
            $messageKey = preg_replace(
                '/[^A-Za-z0-9_.-]/',
                '',
                (string)($data[BbbConstants::RESPONSE_MESSAGE_KEY] ?? 'unknown')
            );

            if (in_array($messageKey, $acceptedFailureKeys, true)) {
                return $data;
            }

            $message = is_string($data['message'] ?? null)
                ? trim(mb_substr(strip_tags($data['message']), 0, 200))
                : '';

            throw new RuntimeException(
                "BigBlueButton API request failed [{$messageKey}]." . ('' !== $message ? ' ' . $message : '')
            );
        }

        return $data;
    }

    /**
     * Convert a BigBlueButton XML element into a stable array structure.
     *
     * @param SimpleXMLElement $element
     *
     * @return array<string, mixed>|string
     */
    private function xmlElementToArray(SimpleXMLElement $element): array|string
    {
        $children = $element->children();
        $attributes = [];

        foreach ($element->attributes() as $name => $value) {
            $attributes[$name] = (string)$value;
        }

        if (0 === $children->count()) {
            $value = trim((string)$element);

            return [] === $attributes
                ? $value
                : ['@attributes' => $attributes, '@value' => $value];
        }

        $result = [];

        if ([] !== $attributes) {
            $result['@attributes'] = $attributes;
        }

        foreach ($children as $name => $child) {
            $value = $this->xmlElementToArray($child);

            if (!array_key_exists($name, $result)) {
                $result[$name] = $value;

                continue;
            }

            if (!is_array($result[$name]) || !array_is_list($result[$name])) {
                $result[$name] = [$result[$name]];
            }

            $result[$name][] = $value;
        }

        return $result;
    }

    /**
     * Normalize a potentially singular XML node into a list.
     *
     * @param mixed $value
     *
     * @return list<array<string, mixed>>
     */
    private function normalizeList(mixed $value): array
    {
        if (!is_array($value) || [] === $value) {
            return [];
        }

        if (!array_is_list($value)) {
            return [$value];
        }

        return array_values(array_filter($value, 'is_array'));
    }

    /**
     * Validate and normalize a BigBlueButton meeting identifier.
     *
     * @param string $meetingId
     *
     * @return string
     */
    private function normalizeMeetingId(string $meetingId): string
    {
        $meetingId = trim($meetingId);

        if (!preg_match('/\A[A-Za-z0-9_-]+\z/', $meetingId)) {
            throw new InvalidArgumentException('Invalid BigBlueButton meeting ID.');
        }

        return $meetingId;
    }

    /**
     * Sign a completed BBB meeting callback.
     *
     * @param int $sessionId
     *
     * @return string
     */
    private function meetingEndedCallbackSignature(int $sessionId): string
    {
        return hash_hmac('sha256', (string)$sessionId, (string)config('app.key'));
    }

    /**
     * Build an LMS route URL independently from a reverse-proxy request host.
     *
     * @param string $routeName
     * @param array $parameters
     *
     * @return string
     */
    private function buildApplicationRouteUrl(string $routeName, array $parameters = []): string
    {
        $baseUrl = rtrim((string)config('app.url', ''), '/');
        $path = route($routeName, $parameters, false);

        if ('' === $baseUrl) {
            return route($routeName, $parameters, true);
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }

    /**
     * Validate and normalize required BigBlueButton text.
     *
     * @param string $value
     * @param string $field
     *
     * @return string
     */
    private function normalizeRequiredText(string $value, string $field): string
    {
        $value = trim($value);

        if ('' === $value || 1 !== preg_match('/\A[^\x00-\x1F\x7F]+\z/u', $value)) {
            throw new InvalidArgumentException("Invalid BigBlueButton {$field}.");
        }

        return $value;
    }

    /**
     * Check whether the configured endpoint is a secure BBB API URL.
     *
     * @param string $endpoint
     *
     * @return bool
     */
    private function isValidEndpoint(string $endpoint): bool
    {
        if (false === filter_var($endpoint, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($endpoint);

        if (!is_array($parts)
            || 'https' !== strtolower((string)($parts['scheme'] ?? ''))
            || empty($parts['host'])
            || isset($parts['query'])
            || isset($parts['fragment'])) {
            return false;
        }

        return '/bigbluebutton/api' === rtrim((string)($parts['path'] ?? ''), '/');
    }
}

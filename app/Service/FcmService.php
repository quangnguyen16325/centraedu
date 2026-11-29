<?php

namespace App\Service;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private string $projectId;
    private ?string $credentialsPath;

    public function __construct()
    {
        $this->projectId = config('services.fcm.project_id', '');
        $this->credentialsPath = config('services.fcm.credentials');
    }

    /**
     * Send push notification to specific users.
     *
     * @param string $userType
     * @param array $userIds
     * @param string $title
     * @param string $body
     * @param array $data
     *
     * @return array
     */
    public function sendToUsers(string $userType, array $userIds, string $title, string $body, array $data = []): array
    {
        $tokens = DB::table('table_center_device_tokens')
            ->where('user_type', $userType)
            ->whereIn('user_id', $userIds)
            ->pluck('device_token')
            ->toArray();

        if (empty($tokens)) {
            return ['sent' => 0, 'failed' => 0, 'reason' => 'no_tokens'];
        }

        return $this->sendToTokens($tokens, $title, $body, $data);
    }

    /**
     * Send push notification to a single user.
     *
     * @param string $userType
     * @param int $userId
     * @param string $title
     * @param string $body
     * @param array $data
     *
     * @return array
     */
    public function sendToUser(string $userType, int $userId, string $title, string $body, array $data = []): array
    {
        return $this->sendToUsers($userType, [$userId], $title, $body, $data);
    }

    /**
     * Send push notification to all students in a class.
     *
     * @param int $classId
     * @param string $title
     * @param string $body
     * @param array $data
     *
     * @return array
     */
    public function sendToClass(int $classId, string $title, string $body, array $data = []): array
    {
        $studentMasvs = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->pluck('masv')
            ->toArray();

        if (empty($studentMasvs)) {
            return ['sent' => 0, 'failed' => 0, 'reason' => 'no_students'];
        }

        $studentIds = DB::table('table_sinhvien')
            ->whereIn('masv', $studentMasvs)
            ->pluck('id')
            ->toArray();

        $tokens = DB::table('table_center_device_tokens')
            ->where('user_type', 'student')
            ->whereIn('user_id', $studentIds)
            ->pluck('device_token')
            ->toArray();

        if (empty($tokens)) {
            return ['sent' => 0, 'failed' => 0, 'reason' => 'no_tokens'];
        }

        return $this->sendToTokens($tokens, $title, $body, $data);
    }

    /**
     * Send to a topic (all students, all teachers, etc.).
     *
     * @param string $topic
     * @param string $title
     * @param string $body
     * @param array $data
     *
     * @return bool
     */
    public function sendToTopic(string $topic, string $title, string $body, array $data = []): bool
    {
        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            Log::error('FCM: failed to get access token');
            return false;
        }

        $payload = [
            'message' => [
                'topic' => $topic,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => $this->prepareData($data),
                'android' => $this->androidConfig(),
                'apns' => $this->apnsConfig(),
            ],
        ];

        $response = Http::withToken($accessToken)
            ->post($this->getApiUrl(), $payload);

        if (!$response->successful()) {
            Log::error('FCM topic send failed', ['topic' => $topic, 'status' => $response->status(), 'body' => $response->body()]);
            return false;
        }

        return true;
    }

    /**
     * Send to an array of device tokens.
     *
     * @param array $tokens
     * @param string $title
     * @param string $body
     * @param array $data
     *
     * @return array
     */
    public function sendToTokens(array $tokens, string $title, string $body, array $data = []): array
    {
        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            Log::error('FCM: failed to get access token');
            return ['sent' => 0, 'failed' => count($tokens), 'reason' => 'auth_failed'];
        }

        $sent = 0;
        $failed = 0;
        $staleTokens = [];

        foreach (array_chunk($tokens, 500) as $chunk) {
            foreach ($chunk as $token) {
                $payload = [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                        ],
                        'data' => $this->prepareData($data),
                        'android' => $this->androidConfig(),
                        'apns' => $this->apnsConfig(),
                    ],
                ];

                $response = Http::withToken($accessToken)
                    ->post($this->getApiUrl(), $payload);

                if ($response->successful()) {
                    $sent++;
                } else {
                    $failed++;
                    $status = $response->status();
                    $errorBody = $response->json();
                    $errorCode = $errorBody['error']['details'][0]['errorCode'] ?? '';

                    if ($status === 404 || $errorCode === 'UNREGISTERED') {
                        $staleTokens[] = $token;
                    }

                    Log::warning('FCM send failed', [
                        'token' => substr($token, 0, 20) . '...',
                        'status' => $status,
                        'error' => $errorCode,
                    ]);
                }
            }
        }

        if (!empty($staleTokens)) {
            DB::table('table_center_device_tokens')
                ->whereIn('device_token', $staleTokens)
                ->delete();

            Log::info('FCM: cleaned ' . count($staleTokens) . ' stale tokens');
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    /**
     * Get OAuth2 access token from service account.
     *
     * @return string|null
     */
    private function getAccessToken(): ?string
    {
        if (!$this->credentialsPath || !file_exists($this->credentialsPath)) {
            Log::error('FCM: service account credentials file not found', ['path' => $this->credentialsPath]);
            return null;
        }

        $credentials = json_decode(file_get_contents($this->credentialsPath), true);
        if (!$credentials) {
            Log::error('FCM: invalid credentials JSON');
            return null;
        }

        $now = time();
        $header = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode([
            'iss' => $credentials['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $signature = '';
        $key = openssl_pkey_get_private($credentials['private_key']);
        openssl_sign("$header.$payload", $signature, $key, OPENSSL_ALGO_SHA256);
        $signature = base64_encode($signature);

        $jwt = "$header.$payload.$signature";

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if (!$response->successful()) {
            Log::error('FCM: token exchange failed', ['status' => $response->status()]);
            return null;
        }

        return $response->json('access_token');
    }

    private function getApiUrl(): string
    {
        return "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";
    }

    private function prepareData(array $data): array
    {
        $prepared = [];
        foreach ($data as $key => $value) {
            $prepared[(string) $key] = (string) $value;
        }

        return $prepared;
    }

    private function androidConfig(): array
    {
        return [
            'priority' => 'high',
            'notification' => [
                'channel_id' => 'edura_default',
                'sound' => 'default',
                'default_vibrate_timings' => true,
            ],
        ];
    }

    private function apnsConfig(): array
    {
        return [
            'payload' => [
                'aps' => [
                    'sound' => 'default',
                    'badge' => 1,
                    'content-available' => 1,
                ],
            ],
        ];
    }
}

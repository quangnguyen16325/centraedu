<?php

namespace App\Handler\Admin\Center;

use Carbon\Carbon;
use App\Services\CloudStorageService;
use App\Services\TlsCertificateResolver;
use Exception;
use Google\Client;
use Google\Service\Drive;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * GoogleDriveHandler.
 *
 * Handles OAuth2 flow and token management for Google Drive integration.
 */
class GoogleDriveHandler
{
    private ?string $clientId;
    private ?string $clientSecret;
    private string $tokenPath;

    public function __construct()
    {
        $this->clientId = config('services.google_drive.client_id')
            ?: config('services.google.client_id')
            ?: env('GOOGLE_DRIVE_CLIENT_ID')
            ?: env('GOOGLE_CLIENT_ID');
        $this->clientSecret = config('services.google_drive.client_secret')
            ?: config('services.google.client_secret')
            ?: env('GOOGLE_DRIVE_CLIENT_SECRET')
            ?: env('GOOGLE_CLIENT_SECRET');
        $this->tokenPath = storage_path('app/google-drive-token.json');
    }

    /**
     * Redirect request to Google OAuth authorization URL.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $redirectUri = $this->resolveRedirectUri($request);
        $redirectTo = $this->sanitizeRedirectPath((string)$request->query('redirect', '/admincp/center/video-library'));
        $authUrl = $this->createAuthUrl($redirectUri, $redirectTo);

        return redirect($authUrl);
    }

    /**
     * Build Google Client instance.
     *
     * @param string $redirectUri
     *
     * @return Client
     */
    public function buildClient(string $redirectUri): Client
    {
        $client = new Client();
        $client->setClientId($this->clientId);
        $client->setClientSecret($this->clientSecret);
        $client->setRedirectUri($redirectUri);
        $this->configureClientHttp($client);

        return $client;
    }

    /**
     * Create Google OAuth2 authentication URL.
     *
     * @param string $redirectUri
     * @param string|null $redirectTo
     *
     * @return string
     */
    public function createAuthUrl(string $redirectUri, ?string $redirectTo = null): string
    {
        $signedState = $this->generateOAuthState($redirectUri, $redirectTo);

        session()->put('google_drive_oauth_state', $signedState);
        session()->put('google_drive_redirect_uri', $redirectUri);

        if ($redirectTo) {
            session()->put('google_drive_redirect_to', $redirectTo);
        }

        $client = $this->buildClient($redirectUri);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        $scope = config('services.google_drive.scope', 'drive');
        $client->addScope('drive.file' === $scope ? Drive::DRIVE_FILE : Drive::DRIVE);
        $client->setState($signedState);

        return $client->createAuthUrl();
    }

    /**
     * Generate signed state token for CSRF protection and stateless callback recovery.
     *
     * @param string $redirectUri
     * @param string|null $redirectTo
     *
     * @return string
     */
    public function generateOAuthState(string $redirectUri, ?string $redirectTo = null): string
    {
        $payload = [
            'nonce' => Str::random(24),
            'ts' => time(),
            'uri' => $redirectUri,
            'to' => $this->sanitizeRedirectPath($redirectTo),
            'actor' => $this->resolveAdminActor(),
        ];

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $encoded = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        $signature = hash_hmac('sha256', $encoded, (string)config('app.key'));

        return $encoded . '.' . $signature;
    }

    /**
     * Decode and verify HMAC signature of an OAuth state token.
     *
     * @param string $state
     *
     * @return array|null
     */
    public function parseOAuthState(string $state): ?array
    {
        if (!str_contains($state, '.')) {
            return null;
        }

        [$encoded, $signature] = explode('.', $state, 2);

        $expectedSig = hash_hmac('sha256', $encoded, (string)config('app.key'));

        if (!hash_equals($expectedSig, $signature)) {
            return null;
        }

        $padded = strtr($encoded, '-_', '+/');
        $padded .= str_repeat('=', (4 - strlen($padded) % 4) % 4);
        $json = base64_decode($padded, true);

        if (!$json) {
            return null;
        }

        $payload = json_decode($json, true);

        if (!is_array($payload)) {
            return null;
        }

        $maxAge = 900;

        if (!isset($payload['ts']) || (time() - (int)$payload['ts']) > $maxAge) {
            Log::warning('[GoogleDrive] OAuth state timestamp expired', [
                'ts' => $payload['ts'] ?? null,
            ]);

            return null;
        }

        return $payload;
    }

    /**
     * Check whether request state matches Google Drive authorization flow.
     *
     * @param Request $request
     *
     * @return bool
     */
    public function matchesOAuthState(Request $request): bool
    {
        $receivedState = $request->query('state');

        if (!is_string($receivedState) || '' === $receivedState) {
            return false;
        }

        $expectedState = session()->get('google_drive_oauth_state');

        if (is_string($expectedState) && '' !== $expectedState) {
            return hash_equals($expectedState, $receivedState);
        }

        $parsed = $this->parseOAuthState($receivedState);
        $currentActor = $this->resolveAdminActor();

        return null !== $parsed
            && null !== $currentActor
            && !empty($parsed['actor'])
            && hash_equals((string)$parsed['actor'], $currentActor);
    }

    /**
     * Handle Google OAuth callback.
     *
     * @param Request $request
     * @param string|null $fallbackRedirectUri
     *
     * @return RedirectResponse
     */
    public function handleCallback(Request $request, ?string $fallbackRedirectUri = null): RedirectResponse
    {
        $currentActor = $this->resolveAdminActor();

        if (null === $currentActor) {
            Log::warning('[GoogleDrive] Unauthenticated OAuth callback blocked.', [
                'ip' => $request->ip(),
            ]);

            return redirect('/admincp')
                ->with('flash_error', 'Bạn cần đăng nhập quản trị để hoàn tất kết nối Google Drive.');
        }

        Log::info('[GoogleDrive] Callback received', [
            'has_code' => $request->has('code'),
            'ip' => $request->ip(),
            'actor' => $currentActor,
        ]);

        $receivedState = (string)$request->query('state');
        $parsedState = $this->parseOAuthState($receivedState);
        $expectedSessionState = (string)session()->pull('google_drive_oauth_state');

        if ('' !== $expectedSessionState) {
            $isValidState = '' !== $receivedState && hash_equals($expectedSessionState, $receivedState);
        } else {
            $stateActor = isset($parsedState['actor']) ? (string)$parsedState['actor'] : '';
            $isValidState = null !== $parsedState
                && '' !== $stateActor
                && hash_equals($stateActor, $currentActor);
        }

        $postAuthRedirect = $this->sanitizeRedirectPath(
            $parsedState['to']
                ?? session()->pull('google_drive_redirect_to')
                ?? '/admincp/center/video-library'
        );

        if (!$isValidState) {
            Log::warning('[GoogleDrive] Invalid or expired OAuth state', [
                'has_parsed_state' => null !== $parsedState,
                'has_session_state' => '' !== $expectedSessionState,
            ]);

            return redirect($postAuthRedirect)
                ->with('flash_error', 'Phiên xác minh Google Drive không hợp lệ hoặc đã hết hạn. Vui lòng nhấn Kết nối lại.');
        }

        if ($request->has('error')) {
            $errorDesc = $request->query('error_description') ?: $request->query('error');
            Log::warning('[GoogleDrive] Google OAuth error response', ['error' => $errorDesc]);

            return redirect($postAuthRedirect)
                ->with('flash_error', 'Google từ chối xác thực: ' . $errorDesc);
        }

        $code = (string)$request->query('code');

        if ('' === $code) {
            return redirect($postAuthRedirect)
                ->with('flash_error', 'Bạn đã hủy quá trình xác thực Google Drive.');
        }

        $redirectUri = $parsedState['uri']
            ?? session()->pull('google_drive_redirect_uri')
            ?? $fallbackRedirectUri
            ?? $this->resolveRedirectUri($request);

        try {
            $tokenData = $this->exchangeCodeAndSave($code, $redirectUri);
            $accountEmail = $tokenData['account_email'] ?? $tokenData['email'] ?? null;
            $accountName = $tokenData['account_name'] ?? $tokenData['display_name'] ?? null;

            $message = 'Google Drive đã được xác minh và kết nối thành công!';

            if ($accountEmail) {
                $message .= ' Tài khoản: ' . $accountEmail;

                if ($accountName) {
                    $message .= ' (' . $accountName . ')';
                }
            }

            return redirect($postAuthRedirect)->with('flash_message', $message);
        } catch (Exception $e) {
            Log::error('[GoogleDrive] Token exchange failed: ' . $e->getMessage());

            return redirect($postAuthRedirect)
                ->with('flash_error', 'Lỗi khi kích hoạt kết nối Google Drive: ' . $e->getMessage());
        }
    }

    /**
     * Exchange authorization code for access token and save to storage.
     *
     * @param string $code
     * @param string $redirectUri
     *
     * @throws RuntimeException
     *
     * @return array
     */
    public function exchangeCodeAndSave(string $code, string $redirectUri): array
    {
        $client = $this->buildClient($redirectUri);
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            Log::error('[GoogleDrive] Token exchange error', $token);

            throw new RuntimeException($token['error_description'] ?? $token['error']);
        }

        // Preserve previous refresh token if omitted during re-authorization.
        if (empty($token['refresh_token']) && file_exists($this->tokenPath)) {
            $existing = json_decode((string)file_get_contents($this->tokenPath), true) ?: [];

            if (!empty($existing['refresh_token'])) {
                $token['refresh_token'] = $existing['refresh_token'];
            }
        }

        $token['created'] = $token['created'] ?? time();

        // Immediately probe Google Drive API to fetch project lead account info.
        try {
            $client->setAccessToken($token);
            $drive = new Drive($client);
            $about = $drive->about->get(['fields' => 'user,storageQuota']);
            $user = $about->getUser();

            if ($user) {
                $token['account_email'] = $user->getEmailAddress();
                $token['account_name'] = $user->getDisplayName();
                $token['account_photo'] = $user->getPhotoLink();
            }

            $quota = $about->getStorageQuota();

            if ($quota) {
                $token['quota_usage'] = (int)$quota->getUsage();
                $token['quota_limit'] = (int)$quota->getLimit();
            }
        } catch (Exception $e) {
            Log::warning('[GoogleDrive] Failed to fetch user info during token exchange: ' . $e->getMessage());
        }

        file_put_contents($this->tokenPath, json_encode($token, JSON_PRETTY_PRINT));

        Log::info('[GoogleDrive] Token saved successfully for account', [
            'email' => $token['account_email'] ?? 'unknown',
            'has_refresh' => !empty($token['refresh_token']),
        ]);

        return $token;
    }

    /**
     * Resolve the Google OAuth redirect URI for current environment.
     *
     * @param Request $request
     *
     * @return string
     */
    public function resolveRedirectUri(Request $request): string
    {
        $driveRedirect = (string)config('services.google_drive.redirect');

        if ('' !== $driveRedirect) {
            return $driveRedirect;
        }

        $googleRedirect = (string)config('services.google.redirect');
        $host = $request->getHost();
        $isLocal = in_array($host, ['127.0.0.1', 'localhost'], true);

        if ('' !== $googleRedirect) {
            if ($isLocal && !str_contains($googleRedirect, $host)) {
                return $request->getSchemeAndHttpHost() . '/callback/google';
            }

            return $googleRedirect;
        }

        $scheme = $request->isSecure() || 'production' === config('app.env') ? 'https' : $request->getScheme();

        return $scheme . '://' . $request->getHttpHost() . '/callback/google';
    }

    /**
     * Check whether service account authentication is selected.
     *
     * @return bool
     */
    public function hasServiceAccount(): bool
    {
        return 'none' !== CloudStorageService::getServiceAccountSource();
    }

    /**
     * Check current token or Service Account status.
     *
     * @return array
     */
    public function getTokenStatus(): array
    {
        $hasServiceAccount = $this->hasServiceAccount();
        $oauthAuthorized = file_exists($this->tokenPath);
        $authorized = $hasServiceAccount || $oauthAuthorized;
        $tokenInfo = null;
        $error = null;

        if ($hasServiceAccount) {
            try {
                $saData = CloudStorageService::getServiceAccountCredentials() ?? [];
            } catch (Exception $e) {
                $saData = [];
                $authorized = false;
                $error = 'Cấu hình Service Account chưa hợp lệ. Kiểm tra đủ 4 biến GOOGLE_SERVICE_ACCOUNT_* và cache cấu hình.';
            }

            $tokenInfo = [
                'type' => 'service_account',
                'client_email' => $saData['client_email'] ?? null,
                'project_id' => $saData['project_id'] ?? null,
                'credential_source' => CloudStorageService::getServiceAccountSource(),
                'token_file_modified' => null,
            ];
        } elseif ($oauthAuthorized) {
            $token = json_decode((string)file_get_contents($this->tokenPath), true) ?: [];
            $tokenInfo = [
                'type' => 'oauth2',
                'account_email' => $token['account_email'] ?? null,
                'account_name' => $token['account_name'] ?? null,
                'account_photo' => $token['account_photo'] ?? null,
                'has_access_token' => isset($token['access_token']),
                'has_refresh_token' => !empty($token['refresh_token']),
                'expires_in' => $token['expires_in'] ?? null,
                'created' => isset($token['created'])
                    ? date('Y-m-d H:i:s', $token['created'])
                    : null,
                'token_file_modified' => date('Y-m-d H:i:s', filemtime($this->tokenPath)),
            ];
        }

        return [
            'authorized' => $authorized,
            'error' => $error,
            'auth_mode' => $hasServiceAccount ? 'service_account' : ($oauthAuthorized ? 'oauth2' : 'none'),
            'account_email' => $tokenInfo['account_email'] ?? $tokenInfo['client_email'] ?? null,
            'account_name' => $tokenInfo['account_name'] ?? null,
            'token_info' => $tokenInfo,
            'provider_config' => config('services.classroom.storage', 'local'),
            'drive_folder_id' => config('services.google_drive.folder_id', '(not set)'),
        ];
    }

    /**
     * Test active connection to Google Drive using the selected credentials.
     *
     * @return array
     */
    public function testConnection(): array
    {
        try {
            $client = null;
            $mode = 'none';

            if ($this->hasServiceAccount()) {
                $client = new Client();
                $client->setAuthConfig(CloudStorageService::getServiceAccountCredentials());
                $client->addScope(Drive::DRIVE);
                $mode = 'service_account';
            } elseif (file_exists($this->tokenPath)) {
                $token = json_decode((string)file_get_contents($this->tokenPath), true);

                if (!empty($token['refresh_token'])) {
                    $client = $this->buildClient(config('services.google_drive.redirect') ?: 'http://localhost');
                    $client->setAccessToken($token);

                    if ($client->isAccessTokenExpired()) {
                        $newToken = $client->fetchAccessTokenWithRefreshToken($token['refresh_token']);

                        if (!isset($newToken['error'])) {
                            $newToken['refresh_token'] = $token['refresh_token'];
                            $newToken['account_email'] = $newToken['account_email'] ?? $token['account_email'] ?? null;
                            $newToken['account_name'] = $newToken['account_name'] ?? $token['account_name'] ?? null;
                            file_put_contents($this->tokenPath, json_encode($newToken, JSON_PRETTY_PRINT));
                            $client->setAccessToken($newToken);
                        }
                    }

                    $mode = 'oauth2';
                }
            }

            if (!$client) {
                return [
                    'ok' => false,
                    'mode' => $mode,
                    'error' => 'Chưa có cấu hình xác thực (cần hoàn tất xác minh OAuth hoặc đặt file Service Account JSON).',
                ];
            }

            $this->configureClientHttp($client);

            $drive = new Drive($client);
            $about = $drive->about->get(['fields' => 'user,storageQuota']);
            $user = $about->getUser();
            $quota = $about->getStorageQuota();

            $folderId = config('services.google_drive.folder_id');
            $folderAccessible = false;
            $folderName = null;
            $folderError = null;

            if ($folderId) {
                try {
                    $folder = $drive->files->get($folderId, ['fields' => 'id,name', 'supportsAllDrives' => true]);
                    $folderAccessible = true;
                    $folderName = $folder->getName();
                } catch (Exception $e) {
                    $folderAccessible = false;
                    $folderError = $e->getMessage();
                }
            }

            $storageUsedGb = null;
            $storageTotalGb = null;

            if ($quota) {
                $storageUsedGb = round(((int)$quota->getUsage()) / 1073741824, 2);
                $limit = (int)$quota->getLimit();
                $storageTotalGb = $limit > 0 ? round($limit / 1073741824, 2) : 'Không giới hạn';
            }

            return [
                'ok' => true,
                'mode' => $mode,
                'email' => $user ? $user->getEmailAddress() : null,
                'display_name' => $user ? $user->getDisplayName() : null,
                'folder_id' => $folderId,
                'folder_name' => $folderName,
                'folder_accessible' => $folderAccessible,
                'folder_error' => $folderError,
                'storage_used_gb' => $storageUsedGb,
                'storage_total_gb' => $storageTotalGb,
            ];
        } catch (Exception $e) {
            return [
                'ok' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Test connection and return detailed diagnostic payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function testConnectionDetailed(Request $request): array
    {
        $redirectUri = $this->resolveRedirectUri($request);
        $connection = $this->testConnection();
        $diagnostic = $this->getDiagnosticData($redirectUri);

        return [
            'connection' => $connection,
            'diagnostic' => $diagnostic,
        ];
    }

    /**
     * Get diagnostic data for Google Drive.
     *
     * @param string $redirectUri
     *
     * @return array
     */
    public function getDiagnosticData(string $redirectUri): array
    {
        $tokenPath = $this->getTokenPath();
        $tokenAge = null;

        if (file_exists($tokenPath)) {
            $tokenAge = now()->diffForHumans(Carbon::createFromTimestamp(filemtime($tokenPath)));
        }

        $callbackRoute = $this->getCallbackRouteDetails();
        $info = $this->getDiagnosticInfo($tokenAge);
        $info['callback_registered'] = null !== $callbackRoute;
        $info['callback_details'] = $callbackRoute;
        $info['redirect_uri'] = $redirectUri;

        return $info;
    }

    /**
     * Diagnostic information for debugging.
     *
     * @param string|null $tokenAge
     *
     * @return array
     */
    public function getDiagnosticInfo(?string $tokenAge = null): array
    {
        $hasServiceAccount = $this->hasServiceAccount();
        $saEmail = null;

        if ($hasServiceAccount) {
            try {
                $saEmail = CloudStorageService::getServiceAccountCredentials()['client_email'] ?? null;
            } catch (Exception $e) {
                $saEmail = null;
            }
        }

        return [
            'code_version' => 'v3-controller-handler',
            'timestamp' => now()->toDateTimeString(),
            'service_account_exists' => false,
            'service_account_configured' => $hasServiceAccount,
            'service_account_source' => CloudStorageService::getServiceAccountSource(),
            'service_account_email' => $saEmail,
            'service_account_path' => null,
            'token_exists' => file_exists($this->tokenPath),
            'token_age' => $tokenAge,
            'storage_writable' => is_writable(storage_path('app')),
            'php_sapi' => php_sapi_name(),
            'opcache_enabled' => function_exists('opcache_get_status')
                ? (opcache_get_status(false)['opcache_enabled'] ?? false)
                : 'extension not loaded',
        ];
    }

    /**
     * Get the path to the token file.
     *
     * @return string
     */
    public function getTokenPath(): string
    {
        return $this->tokenPath;
    }

    /**
     * Pull post authorization redirect target.
     *
     * @param string $default
     *
     * @return string
     */
    public function pullPostAuthRedirect(string $default = '/admincp/center/video-library'): string
    {
        return session()->pull('google_drive_redirect_to', $default);
    }

    /**
     * Configure HTTP client on Google Client instance.
     *
     * @param Client $client
     *
     * @return void
     */
    private function configureClientHttp(Client $client): void
    {
        $caPath = ini_get('curl.cainfo');

        if (empty($caPath)) {
            $possiblePaths = [
                'C:/xampp/php/extras/ssl/cacert.pem',
                'D:/xampp/php/extras/ssl/cacert.pem',
                'E:/xampp/php/extras/ssl/cacert.pem',
                base_path('cacert.pem'),
            ];

            foreach ($possiblePaths as $path) {
                if (file_exists($path)) {
                    $client->setHttpClient(new GuzzleClient(['verify' => $path]));

                    return;
                }
            }

            $client->setHttpClient(new GuzzleClient(['verify' => TlsCertificateResolver::verifyOption()]));
        }
    }

    /**
     * Resolve currently authenticated admin actor from session.
     *
     * @return string|null
     */
    private function resolveAdminActor(): ?string
    {
        foreach (['emailadmin', 'emailtrungtam'] as $key) {
            $value = session()->get($key);

            if (is_string($value) && '' !== trim($value)) {
                return trim($value);
            }
        }

        return null;
    }

    /**
     * Restrict post-auth redirect target to a safe relative path.
     *
     * @param string|null $path
     *
     * @return string
     */
    private function sanitizeRedirectPath(?string $path): string
    {
        $default = '/admincp/center/video-library';

        if (null === $path) {
            return $default;
        }

        $trimmed = trim($path);

        if ('' === $trimmed || !str_starts_with($trimmed, '/') || str_starts_with($trimmed, '//')) {
            return $default;
        }

        return $trimmed;
    }

    /**
     * Get callback route details.
     *
     * @return array|null
     */
    private function getCallbackRouteDetails(): ?array
    {
        foreach (Route::getRoutes()->getRoutes() as $route) {
            if ('google-drive-callback' === $route->uri()) {
                return [
                    'uri' => $route->uri(),
                    'methods' => $route->methods(),
                    'action' => $route->getActionName(),
                ];
            }
        }

        return null;
    }
}

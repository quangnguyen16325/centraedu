<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use GuzzleHttp\Client as GuzzleClient;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\ResponseInterface;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use Exception;
use RuntimeException;

class CloudStorageService
{
    protected string $provider;
    protected ?string $lastDriveAuthError = null;
    protected ?string $driveAuthMode = null;

    public function __construct()
    {
        $this->provider = config('services.classroom.storage', 'local');
    }

    /**
     * Override the storage provider at runtime.
     */
    public function setProvider(string $provider): self
    {
        $this->provider = $provider;

        return $this;
    }

    /**
     * Upload a file to the configured storage provider.
     */
    public function upload(string $localPath, string $remotePath, array $options = []): array
    {
        if ('google_drive' === $this->provider) {
            return $this->uploadToGoogleDrive($localPath, $remotePath, $options);
        }

        return $this->uploadToLocal($localPath, $remotePath, $options);
    }

    /**
     * Get a public/signed URL for a stored file.
     */
    public function getUrl(string $path, ?string $provider = null): string
    {
        $provider = $provider ?: $this->provider;

        if ('google_drive' === $provider) {
            return 'https://drive.google.com/file/d/' . $path . '/view';
        }

        return url(str_replace('storage/app/', 'storage/', $path));
    }

    /**
     * Delete a file from storage.
     */
    public function delete(string $path, ?string $provider = null): bool
    {
        $provider = $provider ?: $this->provider;

        if ('google_drive' === $provider) {
            return $this->deleteFromGoogleDrive($path);
        }

        $fullPath = base_path($path);

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    /**
     * Download a Google Drive file as a PSR-7 stream body.
     *
     * @param string $fileId
     *
     * @return StreamInterface|null
     */
    public function downloadStream(string $fileId): ?StreamInterface
    {
        return $this->downloadFileResponse($fileId)?->getBody();
    }

    /**
     * Open a streamed Drive download with optional byte-range forwarding.
     *
     * @param string $fileId
     * @param string|null $rangeHeader
     *
     * @return ResponseInterface|null
     */
    public function downloadFileResponse(string $fileId, ?string $rangeHeader = null): ?ResponseInterface
    {
        $client = $this->createAuthenticatedClient();

        if (!$client) {
            return null;
        }

        return $client->authorize()->request('GET', 'https://www.googleapis.com/drive/v3/files/' . rawurlencode($fileId), [
            'query' => ['alt' => 'media', 'supportsAllDrives' => 'true'],
            'headers' => $rangeHeader ? ['Range' => $rangeHeader] : [],
            'stream' => true,
            'timeout' => 120,
            'connect_timeout' => 10,
        ]);
    }

    /**
     * Get Google Drive file metadata.
     *
     * @param string $fileId
     *
     * @return array|null
     */
    public function getFileMeta(string $fileId): ?array
    {
        $client = $this->createAuthenticatedClient();

        if (!$client) {
            return null;
        }

        $driveService = new Drive($client);
        $file = $driveService->files->get($fileId, [
            'fields' => 'id,name,size,mimeType,capabilities(canDownload)',
            'supportsAllDrives' => true,
        ]);

        return [
            'id' => $file->getId(),
            'name' => $file->getName(),
            'size' => (int)$file->getSize(),
            'mimeType' => $file->getMimeType(),
            'canDownload' => $file->getCapabilities()?->getCanDownload(),
        ];
    }

    /**
     * Calculate storage usage.
     */
    public function getUsage(): array
    {
        if ('local' === $this->provider) {
            $dir = base_path(config('services.classroom.local_path', 'storage/app/recordings'));

            if (!is_dir($dir)) {
                return ['total_mb' => 0, 'file_count' => 0];
            }
            $totalSize = 0;
            $fileCount = 0;

            foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $file) {
                if ($file->isFile()) {
                    $totalSize += $file->getSize();
                    $fileCount++;
                }
            }

            return [
                'total_mb' => round($totalSize / 1048576, 2),
                'file_count' => $fileCount,
            ];
        }

        return ['total_mb' => 0, 'file_count' => 0];
    }

    // ─── Google Drive OAuth2 helpers ───

    /**
     * Get OAuth2 authorization URL for Google Drive.
     *
     * @return string
     */
    public static function getDriveAuthUrl(): string
    {
        $client = self::createOAuthClient();
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->addScope(Drive::DRIVE_FILE);
        $client->setRedirectUri(config('services.google.redirect') ?: route('login.social.callback', ['social' => 'google']));

        return $client->createAuthUrl();
    }

    /**
     * Exchange authorization code for tokens, save refresh token.
     */
    public static function handleDriveCallback(string $code): array
    {
        $client = self::createOAuthClient();
        $client->setRedirectUri(config('services.google.redirect') ?: route('login.social.callback', ['social' => 'google']));

        try {
            $token = $client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                return ['ok' => false, 'error' => $token['error_description'] ?? $token['error']];
            }

            // Save the token (including refresh_token) to a file
            $tokenPath = storage_path('app/google-drive-token.json');
            file_put_contents($tokenPath, json_encode($token, JSON_PRETTY_PRINT));

            return ['ok' => true, 'refresh_token' => $token['refresh_token'] ?? null];
        } catch (Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Check if Google Drive OAuth token is present.
     */
    public static function isDriveAuthorized(): bool
    {
        $tokenPath = storage_path('app/google-drive-token.json');

        return file_exists($tokenPath);
    }

    /**
     * Identify the configured service account credential source.
     *
     * @return string
     */
    public static function getServiceAccountSource(): string
    {
        return 'env';
    }

    /**
     * Load service account credentials exclusively from environment configuration.
     *
     * @throws RuntimeException
     *
     * @return array
     */
    public static function getServiceAccountCredentials(): array
    {
        $credentials = (array)config('services.google_drive.service_account_credentials', []);
        $missing = [];

        foreach (['project_id', 'client_id', 'client_email', 'private_key'] as $field) {
            if ('' === trim((string)($credentials[$field] ?? ''))) {
                $missing[] = 'GOOGLE_SERVICE_ACCOUNT_' . strtoupper($field);
            }
        }

        if ([] !== $missing) {
            throw new RuntimeException('Thiếu cấu hình env: ' . implode(', ', $missing) . '. Kiểm tra env của website và chạy php artisan config:clear.');
        }

        $credentials['type'] = 'service_account';
        $credentials['token_uri'] = 'https://oauth2.googleapis.com/token';
        $credentials['private_key'] = str_replace('\\n', "\n", (string)$credentials['private_key']);

        return $credentials;
    }

    /**
     * Get Google Drive authorization status.
     *
     * @param string $redirectTo
     *
     * @return array
     */
    public function getDriveAuthorizationStatus(string $redirectTo = '/admincp/center/video-library'): array
    {
        $source = self::getServiceAccountSource();
        $hasServiceAccount = 'none' !== $source;

        $client = $this->createAuthenticatedClient();
        $authorized = null !== $client;

        if ($client) {
            try {
                $client->authorize()->request('GET', 'https://www.googleapis.com/drive/v3/about', [
                    'query' => ['fields' => 'user'],
                    'timeout' => 10,
                    'connect_timeout' => 5,
                ]);
            } catch (Exception $e) {
                $authorized = false;
                $this->lastDriveAuthError = 'service_account' === $this->driveAuthMode
                    ? 'Không xác minh được Service Account Google Drive. Kiểm tra khóa còn hiệu lực, Drive API đã bật và kết nối mạng tới Google.'
                    : 'Không xác minh được kết nối Google Drive. Kiểm tra token OAuth và kết nối mạng tới Google.';
            }
        }

        $authMode = $this->driveAuthMode ?? ($hasServiceAccount ? 'service_account' : 'oauth2');
        $serviceAccountEmail = null;

        if ($hasServiceAccount) {
            try {
                $serviceAccountEmail = self::getServiceAccountCredentials()['client_email'] ?? null;
            } catch (RuntimeException $e) {
                $serviceAccountEmail = null;
            }
        }

        $accountEmail = null;
        $accountName = null;
        $tokenPath = storage_path('app/google-drive-token.json');

        if (!$hasServiceAccount && file_exists($tokenPath)) {
            $tokenData = json_decode((string)file_get_contents($tokenPath), true) ?: [];
            $accountEmail = $tokenData['account_email'] ?? $tokenData['email'] ?? null;
            $accountName = $tokenData['account_name'] ?? $tokenData['display_name'] ?? null;
        }

        $folderId = config('services.google_drive.folder_id');
        $host = request()->getHost();
        $isLocal = in_array($host, ['127.0.0.1', 'localhost'], true);
        $configured = (string)config('services.google.redirect');

        $redirectUri = config('services.google_drive.redirect')
            ?: ($isLocal && '' !== $configured && !str_contains($configured, $host)
                ? request()->getSchemeAndHttpHost() . '/callback/google'
                : ($configured ?: route('login.social.callback', ['social' => 'google'])));

        return [
            'authorized' => $authorized,
            'auth_mode' => $authMode,
            'account_email' => $accountEmail ?: $serviceAccountEmail,
            'account_name' => $accountName,
            'service_account_email' => $serviceAccountEmail,
            'service_account_source' => $source,
            'folder_id' => $folderId,
            'requires_auth' => !$authorized,
            'auth_url' => $this->getDriveReauthorizationUrl($redirectTo),
            'redirect_uri' => $redirectUri,
            'message' => $authorized
                ? ('service_account' === $authMode
                    ? "Google Drive đã kết nối qua Service Account ({$serviceAccountEmail})."
                    : ($accountEmail
                        ? "Google Drive đã kết nối với tài khoản: {$accountEmail}" . ($accountName ? " ({$accountName})" : '')
                        : 'Google Drive đã được kết nối thành công.'))
                : ($this->lastDriveAuthError ?: 'Google Drive chưa được ủy quyền. Vui lòng xác minh tài khoản Google của Trưởng dự án hoặc thêm Service Account JSON.'),
            'error' => $this->lastDriveAuthError,
            'error_title' => 'service_account' === $authMode
                ? 'Cần kiểm tra cấu hình Google Drive'
                : 'Google Drive cần kết nối lại',
            'error_help' => 'service_account' === $authMode
                ? 'Google Drive chỉ dùng Service Account trong env. Kiểm tra đủ 4 biến GOOGLE_SERVICE_ACCOUNT_* và quyền thư mục Shared Drive.'
                : 'Google Drive chưa được ủy quyền hoặc token đã hết hạn. Vui lòng kết nối lại.',
            'can_reauthorize' => 'service_account' !== $authMode,
        ];
    }

    /**
     * Get Google Drive authorization URL for the current screen.
     *
     * @param string $redirectTo
     *
     * @return string
     */
    public function getDriveReauthorizationUrl(string $redirectTo = '/admincp/center/video-library'): string
    {
        return url('google-drive-authorize') . '?' . http_build_query([
            'redirect' => $redirectTo,
        ]);
    }

    /**
     * Check whether an error requires Google Drive re-authorization.
     *
     * @param string $message
     *
     * @return bool
     */
    public function isDriveAuthorizationError(string $message): bool
    {
        $message = strtolower($message);

        return str_contains($message, 'google drive not authorized')
            || str_contains($message, 'invalid_grant')
            || str_contains($message, 'invalid token')
            || str_contains($message, 'unauthorized')
            || str_contains($message, 'http 401')
            || str_contains($message, 'http 403');
    }

    /**
     * Configure HTTP client with SSL certificate workarounds for local environments.
     *
     * @param Client $client
     */
    public static function configureHttpClient(Client $client): void
    {
        $caPath = ini_get('curl.cainfo');

        if (empty($caPath)) {
            $found = false;
            $possiblePaths = [
                'C:/xampp/php/extras/ssl/cacert.pem',
                'D:/xampp/php/extras/ssl/cacert.pem',
                'E:/xampp/php/extras/ssl/cacert.pem',
                base_path('cacert.pem'),
            ];

            foreach ($possiblePaths as $path) {
                if (file_exists($path)) {
                    $client->setHttpClient(new GuzzleClient(['verify' => $path]));
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $client->setHttpClient(new GuzzleClient(['verify' => TlsCertificateResolver::verifyOption()]));
            }
        }
    }

    /**
     * Create a Google Client configured for OAuth2.
     *
     * @return Client
     */
    public static function createOAuthClient(): Client
    {
        $client = new Client();
        self::configureHttpClient($client);

        // Robust credential loading: config() → env() → direct .env parse
        $clientId = config('services.google_drive.client_id')
            ?: env('GOOGLE_DRIVE_CLIENT_ID')
            ?: self::readEnvDirect('GOOGLE_DRIVE_CLIENT_ID');
        $clientSecret = config('services.google_drive.client_secret')
            ?: env('GOOGLE_DRIVE_CLIENT_SECRET')
            ?: self::readEnvDirect('GOOGLE_DRIVE_CLIENT_SECRET');

        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setAccessType('offline');
        $client->addScope(Drive::DRIVE_FILE);

        return $client;
    }

    /**
     * Directly read a value from the .env file as a last resort fallback.
     */
    protected static function readEnvDirect(string $key): ?string
    {
        // Try multiple paths to find .env
        $paths = [
            base_path('.env'),
            __DIR__ . '/../../.env',
            dirname(__DIR__, 2) . '/.env',
            'D:/xampp/htdocs/vku_dt/.env',
        ];

        foreach ($paths as $envPath) {
            $envPath = realpath($envPath) ?: $envPath;

            if (!file_exists($envPath)) {
                continue;
            }

            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                $line = trim($line);

                if (str_starts_with($line, '#')) {
                    continue;
                }

                if (str_contains($line, '=')) {
                    [$k, $v] = explode('=', $line, 2);

                    if (trim($k) === $key) {
                        return trim($v);
                    }
                }
            }
        }

        return null;
    }

    /**
     * Create a Google Client authenticated with the configured environment credentials.
     *
     * @return Client|null
     */
    protected function createAuthenticatedClient(): ?Client
    {
        $this->lastDriveAuthError = null;
        $this->driveAuthMode = 'service_account';

        try {
            $credentials = self::getServiceAccountCredentials();
            $client = new Client();
            self::configureHttpClient($client);
            $client->setAuthConfig($credentials);
            $client->addScope(Drive::DRIVE);

            return $client;
        } catch (Exception $e) {
            $this->lastDriveAuthError = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Không khởi tạo được Service Account Google Drive. Kiểm tra các biến env và định dạng private key.';

            return null;
        }
    }

    /**
     * Test active connection to Google Drive and verify folder access.
     *
     * @return array
     */
    public function testDriveConnection(): array
    {
        $client = $this->createAuthenticatedClient();

        if (!$client) {
            return [
                'ok' => false,
                'error' => $this->lastDriveAuthError ?: 'Cannot initialize Google Client',
            ];
        }

        try {
            $driveService = new Drive($client);
            $about = $driveService->about->get(['fields' => 'user,storageQuota']);
            $user = $about->getUser();

            $folderId = config('services.google_drive.folder_id', '1lcykI8utKKItoQ99nmtdiHXBGR9MzV0D');
            $folderAccessible = false;
            $folderName = null;

            if ($folderId) {
                try {
                    $folder = $driveService->files->get($folderId, ['fields' => 'id,name']);
                    $folderAccessible = true;
                    $folderName = $folder->getName();
                } catch (Exception $folderErr) {
                    $folderAccessible = false;
                }
            }

            return [
                'ok' => true,
                'user_email' => $user ? $user->getEmailAddress() : null,
                'display_name' => $user ? $user->getDisplayName() : null,
                'folder_id' => $folderId,
                'folder_name' => $folderName,
                'folder_accessible' => $folderAccessible,
            ];
        } catch (Exception $e) {
            return [
                'ok' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    // ─── Local Storage ───

    protected function uploadToLocal(string $localPath, string $remotePath, array $options = []): array
    {
        try {
            $destDir = base_path(config('services.classroom.local_path', 'storage/app/recordings'));

            if (!is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }

            $filename = basename($remotePath);
            $destPath = $destDir . DIRECTORY_SEPARATOR . $filename;

            if ($localPath !== $destPath) {
                copy($localPath, $destPath);
            }

            $relativePath = config('services.classroom.local_path', 'storage/app/recordings') . '/' . $filename;

            return [
                'ok' => true,
                'url' => $relativePath,
                'file_id' => $filename,
                'provider' => 'local',
                'error' => null,
            ];
        } catch (Exception $e) {
            return ['ok' => false, 'url' => '', 'file_id' => '', 'provider' => 'local', 'error' => $e->getMessage()];
        }
    }

    // ─── Google Drive (OAuth2) ───

    protected function uploadToGoogleDrive(string $localPath, string $remotePath, array $options = []): array
    {
        try {
            $client = $this->createAuthenticatedClient();

            if (!$client) {
                return [
                    'ok' => false,
                    'url' => '',
                    'file_id' => '',
                    'provider' => 'google_drive',
                    'requires_auth' => true,
                    'auth_url' => $this->getDriveReauthorizationUrl(),
                    'error' => 'Google Drive not authorized.',
                ];
            }

            $driveService = new Drive($client);
            $folderId = config('services.google_drive.folder_id', '1lcykI8utKKItoQ99nmtdiHXBGR9MzV0D');

            if (!empty($options['subfolder_name']) && $folderId) {
                $folderId = $this->getOrCreateDriveFolder($driveService, $options['subfolder_name'], $folderId);
            }

            $filename = basename($remotePath);
            $mimeType = $this->getMimeType($filename);
            $fileSize = filesize($localPath);

            // Use resumable upload to avoid loading the entire file into memory.
            $sessionUri = $this->initResumableUploadInternal($driveService, $filename, $mimeType, $folderId ? [$folderId] : []);

            $chunkSize = 5 * 1024 * 1024; // 5 MB per chunk
            $handle = fopen($localPath, 'rb');
            $offset = 0;
            $fileId = null;

            while ($offset < $fileSize) {
                $chunk = fread($handle, $chunkSize);
                $chunkLen = strlen($chunk);
                $result = $this->relayChunk($sessionUri, $chunk, $offset, $fileSize, $mimeType);
                $offset += $chunkLen;

                if ($result['done']) {
                    $fileId = $result['file_id'];
                    break;
                }
            }

            fclose($handle);

            if (!$fileId) {
                return ['ok' => false, 'url' => '', 'file_id' => '', 'provider' => 'google_drive', 'error' => 'Upload finished but no file ID received.'];
            }

            return [
                'ok' => true,
                'url' => 'https://drive.google.com/file/d/' . $fileId . '/view',
                'file_id' => $fileId,
                'provider' => 'google_drive',
                'error' => null,
            ];
        } catch (Exception $e) {
            Log::error('Google Drive upload failed: ' . $e->getMessage());

            return ['ok' => false, 'url' => '', 'file_id' => '', 'provider' => 'google_drive', 'error' => 'Google Drive upload failed: ' . $e->getMessage()];
        }
    }

    /**
     * Initiate a Google Drive resumable upload session and return the session URI.
     *
     * @param string $filename
     * @param int $fileSize
     * @param string $mimeType
     * @param string $subfolderName
     *
     * @throws \Exception
     *
     * @return string
     */
    public function initResumableUpload(string $filename, int $fileSize, string $mimeType, string $subfolderName = 'BaiGiang'): string
    {
        $client = $this->createAuthenticatedClient();

        if (!$client) {
            throw new Exception('Google Drive not authorized.');
        }

        $driveService = new Drive($client);
        $folderId = config('services.google_drive.folder_id', '1lcykI8utKKItoQ99nmtdiHXBGR9MzV0D');

        if ($subfolderName && $folderId) {
            $folderId = $this->getOrCreateDriveFolder($driveService, $subfolderName, $folderId);
        }

        return $this->initResumableUploadInternal($driveService, $filename, $mimeType, $folderId ? [$folderId] : []);
    }

    /**
     * Relay a raw chunk of bytes to an active Drive resumable session URI.
     *
     * @param string $sessionUri
     * @param string $chunkData
     * @param int $chunkStart
     * @param int $totalSize
     * @param string $mimeType
     *
     * @throws \Exception
     *
     * @return array
     */
    public function relayChunk(string $sessionUri, string $chunkData, int $chunkStart, int $totalSize, string $mimeType): array
    {
        $chunkLen = strlen($chunkData);
        $chunkEnd = $chunkStart + $chunkLen - 1;
        $contentRange = "bytes {$chunkStart}-{$chunkEnd}/{$totalSize}";

        $httpClient = $this->buildGuzzleClient();

        try {
            $response = $httpClient->put($sessionUri, [
                'headers' => [
                    'Content-Type' => $mimeType,
                    'Content-Length' => (string)$chunkLen,
                    'Content-Range' => $contentRange,
                ],
                'body' => $chunkData,
                'http_errors' => false,
            ]);
        } catch (Exception $e) {
            throw new Exception('Error sending chunk to Drive: ' . $e->getMessage());
        }

        $status = $response->getStatusCode();
        $body = (string)$response->getBody();

        // 200 or 201 means the upload is complete.
        if (in_array($status, [200, 201], true)) {
            $json = json_decode($body, true);
            $fileId = $json['id'] ?? null;

            if (!$fileId) {
                // Parse from Location header as fallback.
                $location = $response->getHeaderLine('Location');

                if (preg_match('/\/files\/([a-zA-Z0-9_-]+)/', $location, $m)) {
                    $fileId = $m[1];
                }
            }

            return ['done' => true, 'file_id' => $fileId, 'next_offset' => $chunkStart + $chunkLen];
        }

        // 308 Resume Incomplete — chunk accepted, more chunks needed.
        if (308 === $status) {
            $range = $response->getHeaderLine('Range');
            $nextOffset = $chunkStart + $chunkLen;

            if ($range && preg_match('/bytes=0-(\d+)/', $range, $m)) {
                $nextOffset = (int)$m[1] + 1;
            }

            return ['done' => false, 'file_id' => null, 'next_offset' => $nextOffset];
        }

        throw new Exception("Drive returned HTTP {$status}: {$body}");
    }

    /**
     * Internal helper to initiate a resumable session.
     *
     * @param Drive $driveService
     * @param string $filename
     * @param string $mimeType
     * @param array $parents
     *
     * @throws Exception
     *
     * @return string
     */
    protected function initResumableUploadInternal(Drive $driveService, string $filename, string $mimeType, array $parents): string
    {
        $client = $driveService->getClient();

        $metaJson = json_encode([
            'name' => $filename,
            'parents' => $parents,
        ]);

        $httpClient = $client->authorize();

        $response = $httpClient->request('POST', 'https://www.googleapis.com/upload/drive/v3/files?uploadType=resumable&fields=id&supportsAllDrives=true', [
            'headers' => [
                'Content-Type' => 'application/json; charset=UTF-8',
                'X-Upload-Content-Type' => $mimeType,
            ],
            'body' => $metaJson,
            'http_errors' => false,
            'timeout' => 120,
            'connect_timeout' => 10,
        ]);

        $status = $response->getStatusCode();

        if (200 !== $status) {
            throw new Exception('Could not initiate resumable session: HTTP ' . $status . ' — ' . $response->getBody());
        }

        $sessionUri = $response->getHeaderLine('Location');

        if (empty($sessionUri)) {
            throw new Exception('Drive did not return session URI.');
        }

        return $sessionUri;
    }

    /**
     * Build a Guzzle HTTP client.
     *
     * @return GuzzleClient
     */
    protected function buildGuzzleClient(): GuzzleClient
    {
        $options = ['timeout' => 120];
        $caPath = ini_get('curl.cainfo');

        if (empty($caPath)) {
            $found = false;
            $possiblePaths = [
                'C:/xampp/php/extras/ssl/cacert.pem',
                'D:/xampp/php/extras/ssl/cacert.pem',
                'E:/xampp/php/extras/ssl/cacert.pem',
                base_path('cacert.pem'),
            ];

            foreach ($possiblePaths as $path) {
                if (file_exists($path)) {
                    $options['verify'] = $path;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $options['verify'] = false;
            }
        }

        return new GuzzleClient($options);
    }

    /**
     * Get or create a subfolder in Google Drive.
     *
     * @param Drive $driveService
     * @param string $folderName
     * @param string $parentFolderId
     *
     * @return string
     */
    protected function getOrCreateDriveFolder(Drive $driveService, string $folderName, string $parentFolderId): string
    {
        try {
            $folderNameSafe = str_replace("'", "\'", $folderName);
            $query = "mimeType='application/vnd.google-apps.folder' and name='{$folderNameSafe}' and trashed=false and '{$parentFolderId}' in parents";

            $results = $driveService->files->listFiles([
                'q' => $query,
                'spaces' => 'drive',
                'fields' => 'files(id, name)',
            ]);

            if (count($results->getFiles()) > 0) {
                return $results->getFiles()[0]->getId();
            }

            // Not found, create it
            $folderMetadata = new DriveFile([
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => [$parentFolderId],
            ]);

            $folder = $driveService->files->create($folderMetadata, ['fields' => 'id']);

            return $folder->getId();
        } catch (Exception $e) {
            Log::error('Google Drive subfolder creation failed: ' . $e->getMessage());

            return $parentFolderId; // Fallback to parent
        }
    }

    protected function deleteFromGoogleDrive(string $fileId): bool
    {
        try {
            $client = $this->createAuthenticatedClient();

            if (!$client) {
                return false;
            }

            $driveService = new Drive($client);
            $driveService->files->delete($fileId);

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    protected function getMimeType(string $filename): string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return match ($ext) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}

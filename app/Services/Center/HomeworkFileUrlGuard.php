<?php

namespace App\Services\Center;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class HomeworkFileUrlGuard
{
    private const ALLOWED_AUDIO_MIME_TO_EXT = [
        'webm' => 'webm',
        'wav' => 'wav',
        'x-wav' => 'wav',
        'wave' => 'wav',
        'mpeg' => 'mp3',
        'mp3' => 'mp3',
        'ogg' => 'ogg',
        'mp4' => 'm4a',
        'm4a' => 'm4a',
        'x-m4a' => 'm4a',
        'aac' => 'm4a',
        'octet-stream' => 'wav',
    ];

    private const BLOCKED_UPLOAD_EXTENSIONS = [
        'php',
        'php3',
        'php4',
        'php5',
        'php7',
        'php8',
        'phtml',
        'phar',
        'pht',
        'phps',
        'cgi',
        'pl',
        'py',
        'sh',
        'exe',
        'bat',
        'cmd',
        'com',
        'scr',
        'js',
        'mjs',
        'html',
        'htm',
        'shtml',
        'svg',
        'htaccess',
    ];

    /**
     * Resolve a submitted file URL strictly to a trusted local/R2 disk target.
     *
     * @param string $fileUrl
     *
     * @return array|null
     */
    public function resolveTrustedStorageTarget(string $fileUrl): ?array
    {
        $trimmed = trim($fileUrl);

        if ('' === $trimmed || str_contains($trimmed, "\0")) {
            return null;
        }

        // Relative storage paths such as /storage/center/homework/...
        if (str_starts_with($trimmed, '/storage/')) {
            $relative = $this->sanitizeRelativePath(substr($trimmed, strlen('/storage/')));

            return null !== $relative ? ['disk' => 'public', 'path' => $relative] : null;
        }

        $parts = parse_url($trimmed);

        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $scheme = strtolower((string)$parts['scheme']);

        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower((string)$parts['host']);
        $rawPath = rawurldecode((string)($parts['path'] ?? ''));

        $r2Path = $this->matchR2OriginPath($scheme, $host, $rawPath);

        if (null !== $r2Path) {
            return ['disk' => 'r2', 'path' => $r2Path];
        }

        $publicPath = $this->matchLocalPublicOriginPath($scheme, $host, $rawPath);

        if (null !== $publicPath) {
            return ['disk' => 'public', 'path' => $publicPath];
        }

        return null;
    }

    /**
     * Parse and validate a base64 audio data URI against the strict extension allowlist.
     *
     * @param string $dataUri
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function parseAllowedAudioDataUri(string $dataUri): array
    {
        if (1 !== preg_match('/^data:audio\/([a-z0-9.+-]+)(?:;[^,]*)?;base64,(.+)$/is', trim($dataUri), $matches)) {
            throw ValidationException::withMessages([
                'quiz_answers' => ['Định dạng dữ liệu ghi âm không hợp lệ.'],
            ]);
        }

        $subtype = strtolower($matches[1]);

        if (!array_key_exists($subtype, self::ALLOWED_AUDIO_MIME_TO_EXT)) {
            throw ValidationException::withMessages([
                'quiz_answers' => ['Định dạng tệp âm thanh không được hỗ trợ.'],
            ]);
        }

        $binary = base64_decode($matches[2], true);

        if (false === $binary || '' === $binary) {
            throw ValidationException::withMessages([
                'quiz_answers' => ['Dữ liệu âm thanh base64 bị lỗi hoặc rỗng.'],
            ]);
        }

        return [
            'extension' => self::ALLOWED_AUDIO_MIME_TO_EXT[$subtype],
            'binary' => $binary,
        ];
    }

    /**
     * Build a safe UUID-based storage filename preserving only non-executable extensions.
     *
     * @param string $originalName
     * @param string $prefix
     *
     * @return string
     */
    public function buildSafeUploadFilename(string $originalName, string $prefix = 'hw'): string
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?? '';

        if ('' === $ext || in_array($ext, self::BLOCKED_UPLOAD_EXTENSIONS, true)) {
            return $prefix . '_' . Str::uuid()->toString() . '.bin';
        }

        return $prefix . '_' . Str::uuid()->toString() . '.' . $ext;
    }

    /**
     * Build a sanitized download filename without traversal or header-injection characters.
     *
     * @param string $path
     * @param int $homeworkId
     *
     * @return string
     */
    public function sanitizeDownloadFilename(string $path, int $homeworkId): string
    {
        $base = basename(str_replace('\\', '/', $path));
        $clean = preg_replace('/[^\p{L}\p{N}._-]/u', '_', $base) ?? '';
        $clean = ltrim($clean, '.');

        return '' !== $clean ? $clean : ('submitted-file-' . $homeworkId);
    }

    /**
     * Match URL against configured R2 public/endpoint origin and return safe object key.
     *
     * @param string $scheme
     * @param string $host
     * @param string $rawPath
     *
     * @return string|null
     */
    private function matchR2OriginPath(string $scheme, string $host, string $rawPath): ?string
    {
        $trustedR2Bases = array_filter([
            config('filesystems.disks.r2.url'),
            config('filesystems.disks.r2.endpoint'),
        ]);

        $bucket = trim((string)config('filesystems.disks.r2.bucket', ''), '/');

        foreach ($trustedR2Bases as $baseUrl) {
            $baseParts = parse_url((string)$baseUrl);

            if (!is_array($baseParts) || empty($baseParts['host'])) {
                continue;
            }

            $baseHost = strtolower((string)$baseParts['host']);
            $baseScheme = strtolower((string)($baseParts['scheme'] ?? 'https'));

            if (!hash_equals($baseHost, $host)) {
                continue;
            }

            if ('https' === $baseScheme && 'https' !== $scheme) {
                continue;
            }

            $basePath = trim((string)($baseParts['path'] ?? ''), '/');
            $candidate = ltrim($rawPath, '/');

            if ('' !== $basePath && str_starts_with($candidate, $basePath . '/')) {
                $candidate = substr($candidate, strlen($basePath) + 1);
            }

            if ('' !== $bucket && str_starts_with($candidate, $bucket . '/')) {
                $candidate = substr($candidate, strlen($bucket) + 1);
            }

            return $this->sanitizeRelativePath($candidate);
        }

        return null;
    }

    /**
     * Match URL against configured application public storage origin.
     *
     * @param string $scheme
     * @param string $host
     * @param string $rawPath
     *
     * @return string|null
     */
    private function matchLocalPublicOriginPath(string $scheme, string $host, string $rawPath): ?string
    {
        $publicUrl = (string)config('filesystems.disks.public.url', '');
        $appUrl = (string)config('app.url', '');
        $bases = array_filter([$publicUrl, $appUrl ? rtrim($appUrl, '/') . '/storage' : '']);

        foreach ($bases as $baseUrl) {
            $baseParts = parse_url($baseUrl);

            if (!is_array($baseParts) || empty($baseParts['host'])) {
                continue;
            }

            $baseHost = strtolower((string)$baseParts['host']);

            if (!hash_equals($baseHost, $host)) {
                continue;
            }

            $basePath = '/' . trim((string)($baseParts['path'] ?? ''), '/') . '/';

            if (!str_starts_with($rawPath, $basePath)) {
                continue;
            }

            return $this->sanitizeRelativePath(substr($rawPath, strlen($basePath)));
        }

        return null;
    }

    /**
     * Ensure a relative storage path has no directory traversal segments.
     *
     * @param string $path
     *
     * @return string|null
     */
    private function sanitizeRelativePath(string $path): ?string
    {
        $normalized = ltrim(str_replace('\\', '/', trim($path)), '/');

        if ('' === $normalized || str_contains($normalized, "\0")) {
            return null;
        }

        foreach (explode('/', $normalized) as $segment) {
            if ('' === $segment || '.' === $segment || '..' === $segment) {
                return null;
            }
        }

        return $normalized;
    }
}

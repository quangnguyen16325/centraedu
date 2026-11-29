<?php

namespace App\Services\Api;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ProfileAvatarService
{
    /**
     * Store a uniquely named image on R2 before publishing its profile URL.
     *
     * @param UploadedFile $file
     *
     * @throws RuntimeException
     *
     * @return array
     */
    public function store(UploadedFile $file): array
    {
        $baseUrl = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        if ('s3' !== config('filesystems.disks.r2.driver') || 'https' !== parse_url($baseUrl, PHP_URL_SCHEME)) {
            throw new RuntimeException('Avatar R2 storage is not configured.');
        }

        $key = 'avatars/profile/' . Str::uuid() . '.' . $file->extension();
        $stream = fopen($file->getRealPath(), 'rb');

        if (false === $stream) {
            throw new RuntimeException('Cannot read the uploaded image.');
        }

        try {
            $disk = Storage::disk('r2');
            $stored = $disk->put($key, $stream, [
                'ContentType' => $file->getMimeType(),
                'CacheControl' => 'public, max-age=31536000, immutable',
            ]);

            if (!$stored || !$disk->exists($key) || $disk->size($key) !== $file->getSize()) {
                throw new RuntimeException('Avatar R2 upload verification failed.');
            }
        } catch (Throwable $exception) {
            $this->discard($key);

            throw new RuntimeException('Cannot store the profile image.', 0, $exception);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        return ['key' => $key, 'url' => $baseUrl . '/' . $key];
    }

    /**
     * Remove only a newly uploaded object after a failed update.
     *
     * @param string $key
     *
     * @return void
     */
    public function discard(string $key): void
    {
        try {
            Storage::disk('r2')->delete($key);
        } catch (Throwable) {
            // Cleanup must not mask the original storage or database error.
        }
    }

    /**
     * Delete a previously uploaded profile avatar from R2 when replaced.
     *
     * @param string|null $avatarUrl
     *
     * @return void
     */
    public function deleteByUrl(?string $avatarUrl): void
    {
        $url = trim((string)($avatarUrl ?? ''));
        $baseUrl = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        if ('' === $url || '' === $baseUrl || 's3' !== config('filesystems.disks.r2.driver')) {
            return;
        }

        $prefix = $baseUrl . '/avatars/profile/';

        if (!str_starts_with($url, $prefix)) {
            return;
        }

        $key = 'avatars/profile/' . ltrim(substr($url, strlen($prefix)), '/');
        $key = (string)(parse_url($key, PHP_URL_PATH) ?: $key);

        if ('' === $key || str_contains($key, '..') || str_contains($key, '\\')) {
            return;
        }

        $this->discard($key);
    }
}

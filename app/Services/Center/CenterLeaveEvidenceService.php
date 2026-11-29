<?php

namespace App\Services\Center;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CenterLeaveEvidenceService
{
    private const DIRECTORY = 'leave_requests';

    /**
     * Store leave evidence on R2 and return its public URL.
     *
     * @param UploadedFile|null $file
     *
     * @return string|null
     */
    public function store(?UploadedFile $file): ?string
    {
        if (!$file) {
            return null;
        }

        $baseUrl = $this->r2BaseUrl();

        if (!filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('R2 public URL is not configured for leave evidence.');
        }

        $filename = now()->format('YmdHis') . '_' . Str::random(12) . '.' . $file->extension();
        $path = $file->storePubliclyAs(self::DIRECTORY, $filename, 'r2');

        if (!is_string($path) || '' === $path) {
            throw new RuntimeException('Failed to store leave evidence on R2.');
        }

        return $baseUrl . '/' . $path;
    }

    /**
     * Resolve a stored leave evidence path for display.
     *
     * @param string|null $path
     *
     * @return string|null
     */
    public function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    /**
     * Delete R2 evidence or a historical local evidence file.
     *
     * @param string|null $path
     *
     * @return void
     */
    public function delete(?string $path): void
    {
        if (!$path) {
            return;
        }

        $baseUrl = $this->r2BaseUrl();
        $r2Prefix = $baseUrl . '/' . self::DIRECTORY . '/';

        try {
            if ('' !== $baseUrl && str_starts_with($path, $r2Prefix)) {
                $filename = substr($path, strlen($r2Prefix));

                if ('' !== $filename && !str_contains($filename, '/')) {
                    Storage::disk('r2')->delete(self::DIRECTORY . '/' . $filename);
                }

                return;
            }

            $relativePath = ltrim($path, '/');

            if (preg_match('#^storage/leave_requests/[^/]+$#', $relativePath)) {
                Storage::disk('public')->delete(substr($relativePath, strlen('storage/')));
            } elseif (preg_match('#^uploads/don_nghi/[^/]+$#', $relativePath)) {
                File::delete(public_path($relativePath));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Get the configured public R2 base URL.
     *
     * @return string
     */
    private function r2BaseUrl(): string
    {
        return rtrim(trim((string)config('filesystems.disks.r2.url')), '/');
    }
}

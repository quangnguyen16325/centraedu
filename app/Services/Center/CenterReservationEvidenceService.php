<?php

namespace App\Services\Center;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

class CenterReservationEvidenceService
{
    private const DIRECTORY = 'reservation_requests';

    /**
     * Store reservation evidence on R2 and return its public URL.
     *
     * @param UploadedFile $file
     *
     * @return string
     */
    public function store(UploadedFile $file): string
    {
        $baseUrl = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        if (!filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('R2 public URL is not configured for reservation evidence.');
        }

        $filename = now()->format('YmdHis') . '_' . Str::random(12) . '.' . strtolower($file->getClientOriginalExtension());
        $path = $file->storePubliclyAs(self::DIRECTORY, $filename, 'r2');

        if (!is_string($path) || '' === $path) {
            throw new RuntimeException('Failed to store reservation evidence on R2.');
        }

        return $baseUrl . '/' . $path;
    }
}

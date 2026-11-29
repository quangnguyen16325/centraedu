<?php

namespace App\Services\Center;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class HomeworkPdfStreamService
{
    private const MAX_BYTES = 52428800;

    /**
     * Stream an authorized PDF with bounded single-range reads.
     *
     * @param string $path
     * @param string $range
     * @param bool $head
     *
     * @return StreamedResponse
     */
    public function stream(string $path, string $range, bool $head): StreamedResponse
    {
        [$diskName, $key] = $this->storageLocation($path);
        $disk = Storage::disk($diskName);

        try {
            $size = $disk->size($key);
        } catch (Throwable) {
            abort(404, 'Không tìm thấy tài liệu.');
        }

        abort_if($size < 1 || $size > self::MAX_BYTES, 422, 'PDF vượt giới hạn xem trước 50 MB hoặc không hợp lệ.');
        [$start, $end, $partial] = $this->byteRange($range, $size);
        $length = $end - $start + 1;
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
            'Content-Length' => (string)$length,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ];

        if ($partial) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        if ($head) {
            return response()->stream(static function (): void {
            }, $partial ? 206 : 200, $headers);
        }

        try {
            if ('s3' === config("filesystems.disks.{$diskName}.driver")) {
                $object = $disk->getClient()->getObject([
                    'Bucket' => config("filesystems.disks.{$diskName}.bucket"),
                    'Key' => $key,
                    'Range' => "bytes={$start}-{$end}",
                    '@http' => ['stream' => true, 'connect_timeout' => 5, 'timeout' => 30],
                ]);
                $source = $object['Body']->detach();
            } else {
                $source = $disk->readStream($key);

                if (is_resource($source) && 0 !== fseek($source, $start)) {
                    fclose($source);
                    abort(503, 'Chưa thể đọc tài liệu.');
                }
            }
        } catch (Throwable) {
            abort(503, 'Chưa thể đọc tài liệu. Vui lòng thử lại.');
        }

        abort_unless(is_resource($source), 404);

        return response()->stream(static function () use ($source, $length): void {
            try {
                $remaining = $length;

                while ($remaining > 0 && !feof($source) && !connection_aborted()) {
                    $chunk = fread($source, min(65536, $remaining));

                    if (false === $chunk || '' === $chunk) {
                        break;
                    }

                    echo $chunk;
                    $remaining -= strlen($chunk);
                }
            } finally {
                fclose($source);
            }
        }, $partial ? 206 : 200, $headers);
    }

    /**
     * Resolve configured storage only, without accepting arbitrary remote URLs.
     *
     * @param string $path
     *
     * @return array
     */
    private function storageLocation(string $path): array
    {
        $base = rtrim((string)config('filesystems.disks.r2.url'), '/');
        $host = parse_url($path, PHP_URL_HOST);

        if ('' !== $base && str_starts_with($path, $base . '/')) {
            $disk = 'r2';
            $key = rawurldecode(explode('?', substr($path, strlen($base) + 1), 2)[0]);
        } else {
            $allowedHost = parse_url((string)config('app.url'), PHP_URL_HOST);
            abort_if($host && $host !== $allowedHost, 422, 'Nguồn tài liệu không được hỗ trợ.');
            $disk = 'public';
            $key = preg_replace('#^/?storage/#', '', rawurldecode((string)(parse_url($path, PHP_URL_PATH) ?: $path)));
        }

        abort_if('' === $key || str_contains($key, '\\') || str_starts_with($key, '/') || in_array('..', explode('/', $key), true), 422);

        return [$disk, $key];
    }

    /**
     * Parse one RFC byte range and reject multipart or unsatisfiable requests.
     *
     * @param string $range
     * @param int $size
     *
     * @return array
     */
    private function byteRange(string $range, int $size): array
    {
        if ('' === $range) {
            return [0, $size - 1, false];
        }

        $headers = ['Content-Range' => "bytes */{$size}", 'Accept-Ranges' => 'bytes'];
        abort_unless(preg_match('/^bytes=(\d*)-(\d*)$/D', $range, $parts) && ('' !== $parts[1] || '' !== $parts[2]), 416, '', $headers);
        $start = '' !== $parts[1] ? (int)$parts[1] : max(0, $size - (int)$parts[2]);
        $end = '' !== $parts[1] && '' !== $parts[2] ? min($size - 1, (int)$parts[2]) : $size - 1;
        abort_if($start >= $size || $end < $start || ('' === $parts[1] && 0 === (int)$parts[2]), 416, '', $headers);

        return [$start, $end, true];
    }
}

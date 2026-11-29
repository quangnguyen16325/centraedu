<?php

namespace App\Handler\Center\BaiGiang;

use App\Handler\Center\HocVien\HocVienHocTapHandler;
use App\Jobs\TranscodeVideoToHls;
use App\Repository\Center\HocVienKhoaHocRepository;
use App\Services\CloudStorageService;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VideoStreamHandler
{
    private string $table = 'table_center_baigiang';

    public function __construct(
        private readonly CloudStorageService $cloudStorageService,
        private readonly HocVienKhoaHocRepository $khoaHocRepository,
        private readonly HocVienHocTapHandler $hocTapHandler
    ) {
    }

    /**
     * Generate a reusable stream token bound to session and lesson.
     *
     * @param int $id
     * @param string $sessionId
     *
     * @return array
     */
    public function generateStreamToken(int $id, string $sessionId): array
    {
        $lesson = $this->findLesson($id);

        if (!$lesson) {
            return ['error' => 'Not found', 'status' => 404];
        }

        $fileSize = $this->detectFileSize($lesson);

        $token = Str::uuid()->toString();
        Cache::put("video_token:{$token}", [
            'lesson_id' => $id,
            'session_id' => $sessionId,
        ], 28800);

        return [
            'token' => $token,
            'expires_in' => 28800,
            'file_size' => $fileSize,
        ];
    }

    /**
     * Validate a stream token.
     *
     * @param string|null $token
     * @param int $lessonId
     * @param string|null $sessionId
     *
     * @return bool
     */
    public function validateStreamToken(?string $token, int $lessonId, ?string $sessionId = null): bool
    {
        if (!$token) {
            return false;
        }

        $cached = Cache::get("video_token:{$token}");

        if (!$cached || (int)($cached['lesson_id'] ?? 0) !== $lessonId) {
            return false;
        }

        $lesson = $this->findLesson($lessonId);

        if (!$lesson || 1 != ($lesson->is_active ?? 1)) {
            return false;
        }

        return true;
    }

    /**
     * Generate a short-lived token for the HLS key endpoint.
     *
     * @param int $baigiangId
     * @param string $sessionId
     *
     * @return string
     */
    public function generateHlsKeyToken(int $baigiangId, string $sessionId): string
    {
        $token = Str::uuid()->toString();
        $ttl = (int)config('hls.key_ttl', 28800);

        Cache::put("hls_key_token:{$token}", [
            'baigiang_id' => $baigiangId,
            'session_id' => $sessionId,
        ], $ttl);

        return $token;
    }

    /**
     * Validate an HLS key token.
     *
     * @param string|null $token
     * @param int $baigiangId
     * @param string|null $sessionId
     *
     * @return bool
     */
    public function validateHlsKeyToken(?string $token, int $baigiangId, ?string $sessionId = null): bool
    {
        if (!$token) {
            return false;
        }

        $cached = Cache::get("hls_key_token:{$token}");

        if (!$cached || (int)($cached['baigiang_id'] ?? 0) !== $baigiangId) {
            Log::error('validateHlsKeyToken failed', [
                'token' => $token,
                'cached' => $cached,
                'expected_baigiang_id' => $baigiangId,
            ]);

            return false;
        }

        $lesson = $this->findLesson($baigiangId);

        if (!$lesson || 1 != ($lesson->is_active ?? 1)) {
            return false;
        }

        return true;
    }

    /**
     * Read the AES-128 encryption key for a baigiang.
     *
     * @param int $baigiangId
     *
     * @return string|null
     */
    public function getHlsKey(int $baigiangId): ?string
    {
        $keyRecord = DB::table('table_hls_keys')->where('baigiang_id', $baigiangId)->first();

        if (!$keyRecord || empty($keyRecord->encryption_key)) {
            return null;
        }

        try {
            $base64Key = Crypt::decryptString($keyRecord->encryption_key);
            $decodedKey = base64_decode($base64Key, true);

            if (false === $decodedKey || 16 !== strlen($decodedKey)) {
                Log::error('HLS key decoding failed: Decoded key is invalid or not exactly 16 bytes', [
                    'baigiang_id' => $baigiangId,
                ]);

                return null;
            }

            return $decodedKey;
        } catch (Exception $e) {
            Log::error('Failed to decrypt HLS key: ' . $e->getMessage(), [
                'baigiang_id' => $baigiangId,
                'exception_class' => get_class($e),
            ]);

            return null;
        }
    }

    /**
     * Build the HLS stream info response for a lesson.
     *
     * @param int $id
     * @param string $sessionId
     *
     * @return array
     */
    public function getHlsStreamInfo(int $id, string $sessionId): array
    {
        $lesson = $this->findLesson($id);

        if (!$lesson) {
            return ['error' => 'Not found', 'status' => 404];
        }

        if (!session('emailtrungtam')) {
            if (!$this->authorizeVideoAccess($lesson)) {
                return ['error' => 'Access denied', 'status' => 403];
            }
        }

        $isCenter = (bool)config('app.is_center');
        $prefix = request()->is('admincp/*') ? '/admincp/center' : ($isCenter ? '/hoc-vien' : '/sv/center');

        if (request()->is('sv/center/*')) {
            $prefix = '/sv/center';
        } elseif (request()->is('hoc-vien/*')) {
            $prefix = '/hoc-vien';
        }
        $hlsStatus = $lesson->hls_status ?? null;

        if ('completed' !== $hlsStatus) {
            $streamToken = Str::uuid()->toString();
            Cache::put("video_token:{$streamToken}", [
                'lesson_id' => $id,
                'session_id' => $sessionId,
            ], 28800);

            return [
                'hls_available' => false,
                'hls_status' => $hlsStatus,
                'hls_url' => null,
                'hls_key_token' => null,
                'variants' => [],
                'fallback_stream_url' => "{$prefix}/api/center/video-stream/{$id}?token={$streamToken}",
            ];
        }

        $hlsKeyToken = $this->generateHlsKeyToken($id, $sessionId);
        $masterUrl = "{$prefix}/api/center/hls-manifest/{$id}/master.m3u8?token={$hlsKeyToken}";

        $variants = DB::table('table_center_hls_variants')
            ->where('baigiang_id', $id)
            ->orderBy('height')
            ->get()
            ->map(function ($v) {
                return [
                    'resolution' => $v->resolution,
                    'width' => $v->width,
                    'height' => $v->height,
                    'bitrate_kbps' => $v->bitrate_kbps,
                ];
            })
            ->toArray();

        $streamToken = Str::uuid()->toString();
        Cache::put("video_token:{$streamToken}", [
            'lesson_id' => $id,
            'session_id' => $sessionId,
        ], 28800);

        return [
            'hls_available' => true,
            'hls_status' => 'completed',
            'hls_url' => $masterUrl,
            'hls_key_token' => $hlsKeyToken,
            'variants' => $variants,
            'fallback_stream_url' => "{$prefix}/api/center/video-stream/{$id}?token={$streamToken}",
        ];
    }

    /**
     * Get lesson with signed URL for admin preview.
     *
     * @param int $id
     *
     * @return array
     */
    public function getAdminPreviewData(int $id): array
    {
        $lesson = $this->findLesson($id);

        if (!$lesson) {
            return ['error' => 'Not found', 'status' => 404];
        }

        $result = [
            'id' => $lesson->id,
            'ten' => $lesson->ten,
            'storage_type' => $lesson->storage_type ?? 'public',
            'r2_key' => $lesson->r2_key ?? null,
            'hls_status' => $lesson->hls_status ?? null,
        ];

        $r2Key = $this->resolveR2Key($lesson);

        if ($r2Key) {
            try {
                $result['signed_url'] = Storage::disk('r2')->temporaryUrl(
                    $r2Key,
                    now()->addMinutes(30)
                );
            } catch (Exception $e) {
                $result['signed_url'] = null;
            }
            $result['stream_url'] = 'r2_protected' === ($lesson->storage_type ?? 'public')
                ? route('ad.center.video.stream', $id, false)
                : null;
            $result['public_url'] = null;
        } else {
            $result['signed_url'] = null;
            $result['stream_url'] = null;
            $result['public_url'] = $lesson->url ?? $lesson->file_path ?? null;
        }

        return $result;
    }

    /**
     * Get signed URL for admin-only access.
     *
     * @param int $id
     *
     * @return array
     */
    public function getSignedUrlData(int $id): array
    {
        $lesson = $this->findLesson($id);

        if (!$lesson) {
            return ['error' => 'Not found', 'status' => 404];
        }

        if (('r2_protected' !== ($lesson->storage_type ?? 'public'))) {
            $url = $lesson->url ?? $lesson->file_path ?? '';

            return ['url' => $url, 'type' => 'public'];
        }

        $r2Key = $this->resolveR2Key($lesson);

        if (!$r2Key) {
            return ['error' => 'No video source', 'status' => 404];
        }

        try {
            $url = Storage::disk('r2')->temporaryUrl($r2Key, now()->addMinutes(5));

            return [
                'url' => $url,
                'type' => 'signed',
                'expires_in' => 300,
            ];
        } catch (\Exception $e) {
            return ['error' => 'Failed to generate URL', 'status' => 500];
        }
    }

    /**
     * Dispatch re-transcoding for a baigiang.
     *
     * @param int $id
     *
     * @return array
     */
    public function retranscode(int $id): array
    {
        $lesson = $this->findLesson($id);

        if (!$lesson) {
            return ['error' => 'Not found', 'status' => 404];
        }

        if ('r2_protected' !== ($lesson->storage_type ?? 'public')) {
            return ['error' => 'Only r2_protected videos can be transcoded', 'status' => 422];
        }

        DB::table($this->table)->where('id', $id)->update([
            'hls_status' => 'pending',
            'hls_error' => null,
        ]);

        TranscodeVideoToHls::dispatch($id);

        return ['success' => true, 'message' => 'Transcoding dispatched'];
    }

    /**
     * Stream a protected video (R2 or Google Drive).
     *
     * @param object $lesson
     * @param string|null $rangeHeader
     *
     * @return StreamedResponse|Response
     */
    public function buildStreamResponse(object $lesson, ?string $rangeHeader): StreamedResponse|Response
    {
        if ('google_drive' === ($lesson->storage_type ?? 'public')) {
            return $this->streamFromGoogleDrive($lesson, $rangeHeader);
        }

        return $this->streamFromR2($lesson, $rangeHeader);
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function findLesson(int $id): ?object
    {
        return DB::table($this->table)->where('id', $id)->first();
    }

    /**
     * Authorize video access for the current user.
     *
     * @param object $lesson
     *
     * @return bool
     */
    public function authorizeVideoAccess(object $lesson): bool
    {
        if (session('emailtrungtam')) {
            return true;
        }

        if (!session('is_center_sv')) {
            return false;
        }

        $masv = (string)session('masv');

        if (!$masv) {
            return false;
        }

        if (1 != ($lesson->is_active ?? 1)) {
            return false;
        }

        if ($this->hocTapHandler->canAccessLesson($masv, (int)$lesson->id)) {
            return true;
        }

        $classes = $this->khoaHocRepository->getStudentLearningClasses($masv);
        $classIds = $classes->pluck('id')->map(fn ($id): int => (int)$id)->all();

        if (in_array((int)($lesson->center_lhp_id ?? 0), $classIds, true)) {
            return true;
        }

        if (DB::table('table_center_lesson_contents')
            ->where('baigiang_id', (int)$lesson->id)
            ->whereIn('center_lhp_id', $classIds)
            ->exists()) {
            return true;
        }

        $programIds = [];
        $subjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id): int => (int)$id)->all();

        foreach ($classes as $class) {
            if (!empty($class->program_id)) {
                $programIds[] = (int)$class->program_id;
            }

            foreach (json_decode((string)($class->programs_json ?? '[]'), true) ?: [] as $programId) {
                if (is_numeric($programId)) {
                    $programIds[] = (int)$programId;
                }
            }
        }

        $programIds = array_values(array_unique(array_filter($programIds)));

        if (in_array((int)($lesson->program_id ?? 0), $programIds, true)) {
            return true;
        }

        if (!empty($programIds)) {
            $subjectIds = array_merge(
                $subjectIds,
                DB::table('table_center_program_hocphan')
                    ->whereIn('program_id', $programIds)
                    ->pluck('id_hocphan')
                    ->map(fn ($id): int => (int)$id)
                    ->all()
            );
        }

        return in_array((int)($lesson->monhoc_id ?? 0), array_unique($subjectIds), true);
    }

    /**
     * Handle HLS manifest and segment delivery.
     *
     * @param int $id
     * @param string $labelOrMaster
     * @param string|null $playlist
     * @param string $token
     * @param string $routePrefix
     *
     * @return StreamedResponse|Response
     */
    public function handleHlsManifest(int $id, string $labelOrMaster, ?string $playlist, string $token, string $routePrefix): StreamedResponse|Response
    {
        $lesson = $this->findLesson($id);

        if (!$lesson) {
            abort(404, 'Lesson not found');
        }

        $disk = Storage::disk(config('hls.output_disk', 'r2'));
        $prefix = config('hls.output_prefix', 'hls_output');

        if ($playlist && str_ends_with(strtolower($playlist), '.ts')) {
            $segmentPath = "{$prefix}/{$id}/{$labelOrMaster}/{$playlist}";

            if (!$disk->exists($segmentPath)) {
                abort(404, 'Segment not found');
            }

            $stream = $disk->readStream($segmentPath);

            return response()->stream(function () use ($stream) {
                fpassthru($stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }
            }, 200, [
                'Content-Type' => 'video/MP2T',
                'Cache-Control' => 'public, max-age=31536000, immutable',
                'Pragma' => 'cache',
                'X-Content-Type-Options' => 'nosniff',
                'Access-Control-Allow-Origin' => '*',
            ]);
        }

        if ('master.m3u8' === $labelOrMaster) {
            $masterPath = $lesson->hls_master_path;

            if (!$masterPath || !$disk->exists($masterPath)) {
                abort(404, 'Master playlist not found');
            }

            $content = $disk->get($masterPath);
            $lines = explode("\n", $content);

            foreach ($lines as &$line) {
                $line = trim($line);

                if ($line && !str_starts_with($line, '#')) {
                    $line = "{$routePrefix}/api/center/hls-manifest/{$id}/{$line}?token={$token}";
                }
            }
            $rewrittenContent = implode("\n", $lines);
        } else {
            $label = $labelOrMaster;
            $playlistPath = "{$prefix}/{$id}/{$label}/playlist.m3u8";

            if (!$disk->exists($playlistPath)) {
                abort(404, 'Variant playlist not found');
            }

            $content = $disk->get($playlistPath);

            $content = preg_replace_callback('/URI="([^"]+)"/', function ($matches) use ($token, $id, $routePrefix) {
                return 'URI="' . $routePrefix . '/api/center/hls-key/' . $id . '?token=' . urlencode($token) . '"';
            }, $content);

            $lines = explode("\n", $content);

            foreach ($lines as &$line) {
                $line = trim($line);

                if ($line && !str_starts_with($line, '#')) {
                    $line = "{$routePrefix}/api/center/hls-manifest/{$id}/{$label}/{$line}?token={$token}";
                }
            }
            $rewrittenContent = implode("\n", $lines);
        }

        return response($rewrittenContent, 200, [
            'Content-Type' => 'application/x-mpegURL',
            'Cache-Control' => 'private, no-cache, no-transform',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    /**
     * @param object $lesson
     *
     * @return int
     */
    private function detectFileSize(object $lesson): int
    {
        $storageType = $lesson->storage_type ?? 'public';

        if ('r2_protected' === $storageType) {
            $r2Key = $this->resolveR2Key($lesson);

            if ($r2Key && Storage::disk('r2')->exists($r2Key)) {
                return (int)Storage::disk('r2')->size($r2Key);
            }
        }

        if ('google_drive' === $storageType) {
            $fileId = $lesson->file_path ?? '';

            if (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $fileId, $m)) {
                $fileId = $m[1];
            }

            if ($fileId) {
                try {
                    $this->cloudStorageService->setProvider('google_drive');
                    $meta = $this->cloudStorageService->getFileMeta($fileId);

                    return (int)($meta['size'] ?? 0);
                } catch (\Exception $e) {
                    return 0;
                }
            }
        }

        return 0;
    }

    /**
     * @param object $lesson
     * @param string|null $rangeHeader
     *
     * @return StreamedResponse|Response
     */
    private function streamFromR2(object $lesson, ?string $rangeHeader): StreamedResponse|Response
    {
        $r2Key = ('r2_protected' === ($lesson->storage_type ?? 'public'))
            ? $this->resolveR2Key($lesson)
            : null;

        if (!$r2Key || !Storage::disk('r2')->exists($r2Key)) {
            abort(404, 'Video file not found on storage');
        }

        $fileSize = Storage::disk('r2')->size($r2Key);
        $ext = strtolower(pathinfo($r2Key, PATHINFO_EXTENSION));
        $mimeType = $this->getMimeType($ext);
        $securityHeaders = $this->getSecurityHeaders($mimeType);

        if ($rangeHeader) {
            preg_match('/bytes=(\d*)-(\d*)/', $rangeHeader, $matches);
            $start = '' !== $matches[1] ? (int)$matches[1] : 0;
            $end = '' !== $matches[2] ? (int)$matches[2] : $fileSize - 1;
            $end = min($end, $fileSize - 1);
            $start = max($start, 0);
            $chunkSize = $end - $start + 1;

            $headers = array_merge($securityHeaders, [
                'Content-Range' => "bytes {$start}-{$end}/{$fileSize}",
                'Content-Length' => $chunkSize,
            ]);

            return response()->stream(function () use ($r2Key, $start, $chunkSize) {
                $stream = Storage::disk('r2')->readStream($r2Key);

                if ($start > 0) {
                    fseek($stream, $start);
                }
                $remaining = $chunkSize;
                $bufferSize = 8192;

                while (!feof($stream) && $remaining > 0) {
                    $toRead = min($bufferSize, $remaining);
                    $data = fread($stream, $toRead);

                    if (false === $data) {
                        break;
                    }
                    echo $data;
                    $remaining -= strlen($data);
                    flush();
                }
                fclose($stream);
            }, 206, $headers);
        }

        $headers = array_merge($securityHeaders, [
            'Content-Length' => $fileSize,
        ]);

        return response()->stream(function () use ($r2Key) {
            $stream = Storage::disk('r2')->readStream($r2Key);
            $bufferSize = 8192;

            while (!feof($stream)) {
                $data = fread($stream, $bufferSize);

                if (false === $data) {
                    break;
                }
                echo $data;
                flush();
            }
            fclose($stream);
        }, 200, $headers);
    }

    /**
     * @param object $lesson
     * @param string|null $rangeHeader
     *
     * @return StreamedResponse|Response
     */
    private function streamFromGoogleDrive(object $lesson, ?string $rangeHeader): StreamedResponse|Response
    {
        $fileId = $lesson->file_path ?: ($lesson->url ?: '');

        if (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $fileId, $matches)) {
            $fileId = $matches[1];
        }

        if (!$fileId) {
            abort(404, 'Google Drive file ID not found');
        }

        $this->cloudStorageService->setProvider('google_drive');

        try {
            $meta = $this->cloudStorageService->getFileMeta($fileId);
        } catch (Exception $e) {
            abort(404 === (int)$e->getCode() ? 404 : 502, 'Không đọc được thông tin video Google Drive. Kiểm tra quyền Service Account và kết nối máy chủ.');
        }

        if (!$meta) {
            abort(503, 'Không khởi tạo được kết nối Google Drive.');
        }

        if (false === ($meta['canDownload'] ?? null)) {
            abort(403, 'Shared Drive đang chặn tải dữ liệu video cho Service Account. Cần cho phép tải nội dung để LMS phát video.');
        }

        $fileSize = (int)$meta['size'];
        $range = $this->parseGoogleDriveRange($rangeHeader, $fileSize);
        $requestedRange = $range ? 'bytes=' . $range[0] . '-' . $range[1] : null;

        try {
            $upstream = $this->cloudStorageService->downloadFileResponse($fileId, $requestedRange);
        } catch (Exception $e) {
            abort(403 === (int)$e->getCode() ? 403 : 502, 'Google Drive không cho phép đọc dữ liệu video hoặc kết nối bị gián đoạn. Kiểm tra quyền tải nội dung của Service Account.');
        }

        if (!$upstream) {
            abort(503, 'Không khởi tạo được kết nối Google Drive.');
        }

        $body = $upstream->getBody();
        $status = $upstream->getStatusCode();
        $headers = $this->getSecurityHeaders($meta['mimeType'] ?: 'video/mp4');
        $length = $fileSize;

        if (206 === $status && $range) {
            $expectedRange = 'bytes ' . $range[0] . '-' . $range[1] . '/' . $fileSize;

            if ($expectedRange !== $upstream->getHeaderLine('Content-Range')) {
                $body->close();
                abort(502, 'Google Drive trả về phạm vi dữ liệu video không hợp lệ.');
            }

            $length = $range[1] - $range[0] + 1;
            $headers['Content-Range'] = $expectedRange;
        } elseif (200 !== $status) {
            $body->close();
            abort(502, 'Google Drive trả về phản hồi video không hợp lệ.');
        }

        $headers['Content-Length'] = $length;

        return response()->stream(function () use ($body, $length) {
            $remaining = $length;

            try {
                while (!$body->eof() && $remaining > 0) {
                    $data = $body->read(min(8192, $remaining));

                    if ('' === $data) {
                        break;
                    }

                    echo $data;
                    $remaining -= strlen($data);
                    flush();
                }
            } finally {
                $body->close();
            }
        }, $status, $headers);
    }

    /**
     * Normalize a single byte range for Drive without downloading preceding bytes.
     *
     * @param string|null $rangeHeader
     * @param int $fileSize
     *
     * @return array|null
     */
    private function parseGoogleDriveRange(?string $rangeHeader, int $fileSize): ?array
    {
        if (null === $rangeHeader || '' === trim($rangeHeader)) {
            return null;
        }

        if ($fileSize <= 0 || !preg_match('/^bytes=(\d*)-(\d*)$/', trim($rangeHeader), $matches)
            || ('' === $matches[1] && '' === $matches[2])) {
            abort(416, 'Invalid video byte range', ['Content-Range' => 'bytes */' . $fileSize]);
        }

        if ('' === $matches[1]) {
            $suffix = (int)$matches[2];

            if ($suffix <= 0) {
                abort(416, 'Invalid video byte range', ['Content-Range' => 'bytes */' . $fileSize]);
            }

            return [max(0, $fileSize - $suffix), $fileSize - 1];
        }

        $start = (int)$matches[1];
        $end = '' === $matches[2] ? $fileSize - 1 : min((int)$matches[2], $fileSize - 1);

        if ($start >= $fileSize || $end < $start) {
            abort(416, 'Invalid video byte range', ['Content-Range' => 'bytes */' . $fileSize]);
        }

        return [$start, $end];
    }

    /**
     * Resolve the storage key for an R2 protected video.
     *
     * @param object $lesson
     *
     * @return string|null
     */
    private function resolveR2Key(object $lesson): ?string
    {
        $candidate = $lesson->r2_key ?: ($lesson->file_path ?? null);

        if (!$candidate) {
            return null;
        }

        if (str_starts_with($candidate, 'http://') || str_starts_with($candidate, 'https://')) {
            return $this->extractR2KeyFromUrl($candidate);
        }

        return ltrim($candidate, '/');
    }

    /**
     * Extract an object key from an R2 endpoint URL.
     *
     * @param string|null $url
     *
     * @return string|null
     */
    private function extractR2KeyFromUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $path = ltrim((string)parse_url($url, PHP_URL_PATH), '/');
        $bucket = trim((string)config('filesystems.disks.r2.bucket'), '/');

        if ('' !== $bucket && str_starts_with($path, $bucket . '/')) {
            $path = substr($path, strlen($bucket) + 1);
        }

        return '' !== $path ? $path : null;
    }

    /**
     * @param string $mimeType
     *
     * @return array
     */
    private function getSecurityHeaders(string $mimeType): array
    {
        return [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-cache, no-transform',
            'Pragma' => 'no-cache',
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex, nofollow',
        ];
    }

    /**
     * @param string $ext
     *
     * @return string
     */
    private function getMimeType(string $ext): string
    {
        return match ($ext) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            'avi' => 'video/x-msvideo',
            'mkv' => 'video/x-matroska',
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            default => 'video/mp4',
        };
    }
}

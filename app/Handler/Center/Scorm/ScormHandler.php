<?php

namespace App\Handler\Center\Scorm;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScormHandler
{
    private string $table = 'table_center_scorm_attempt';

    /**
     * @param int $baigiangId
     *
     * @return array
     */
    public function getPlayerViewData(int $baigiangId): array
    {
        $this->ensureViewerIsAuthorized();

        $baigiang = $this->findScormLesson($baigiangId);

        if (!$baigiang) {
            abort(404, 'Bài giảng không tồn tại');
        }

        $this->ensureViewerCanAccessLesson($baigiang);

        $launchUrl = $this->buildLaunchUrl($baigiang);
        
        if (empty($launchUrl)) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                redirect()->back()
                    ->with('flash_message', 'Không tìm thấy đường dẫn SCORM. Vui lòng upload lại gói SCORM.')
                    ->with('flash_level', 'danger')
            );
        }

        $masv = $this->getAuthenticatedLearnerId();
        $learnerName = $this->getAuthenticatedLearnerName();
        $lastAttempt = $this->getLastAttempt($baigiangId, $masv);

        return [
            'baigiang' => $baigiang,
            'launchUrl' => $launchUrl,
            'directLaunchUrl' => $this->resolveDirectLaunchUrl($baigiang),
            'masv' => $masv,
            'learnerName' => $learnerName,
            'lastAttempt' => $lastAttempt,
            'initialCmi' => $this->decodeJsonColumn($lastAttempt?->cmi_data),
            'initialInteractions' => $this->decodeJsonColumn($lastAttempt?->interactions),
        ];
    }

    /**
     * @param int $baigiangId
     *
     * @return array
     */
    public function getAttemptPayload(int $baigiangId): array
    {
        $this->ensureViewerIsAuthorized();
        $this->ensureViewerCanAccessLesson($this->requireLesson($baigiangId));

        $attempt = $this->getLastAttempt($baigiangId, $this->getAuthenticatedLearnerId());

        return [
            'cmi' => $this->decodeJsonColumn($attempt?->cmi_data),
            'interactions' => $this->decodeJsonColumn($attempt?->interactions),
            'attempt_id' => $attempt->id ?? null,
        ];
    }

    /**
     * @param int $baigiangId
     * @param Request $request
     *
     * @return void
     */
    public function saveProgress(int $baigiangId, Request $request): void
    {
        $this->ensureViewerIsAuthorized();
        $this->ensureViewerCanAccessLesson($this->requireLesson($baigiangId));

        $payload = $this->normalizeProgressPayload($request);
        $masv = $this->getAuthenticatedLearnerId();
        $attempt = $this->getOrCreateAttempt($baigiangId, $masv);
        $cmi = $payload['cmi'];
        $interactions = $payload['interactions'];

        DB::table($this->table)->where('id', $attempt->id)->update([
            'completion_status' => $cmi['cmi.completion_status'] ?? 'unknown',
            'success_status' => $cmi['cmi.success_status'] ?? 'unknown',
            'score_raw' => ($cmi['cmi.score.raw'] ?? '') !== '' ? (float)$cmi['cmi.score.raw'] : null,
            'score_scaled' => ($cmi['cmi.score.scaled'] ?? '') !== '' ? (float)$cmi['cmi.score.scaled'] : null,
            'score_min' => ($cmi['cmi.score.min'] ?? '') !== '' ? (float)$cmi['cmi.score.min'] : null,
            'score_max' => ($cmi['cmi.score.max'] ?? '') !== '' ? (float)$cmi['cmi.score.max'] : null,
            'session_time' => $cmi['cmi.session_time'] ?? null,
            'total_time' => $cmi['cmi.total_time'] ?? null,
            'suspend_data' => $cmi['cmi.suspend_data'] ?? null,
            'location' => $cmi['cmi.location'] ?? null,
            'exit_status' => $cmi['cmi.exit'] ?? null,
            'interactions' => !empty($interactions) ? json_encode($interactions) : null,
            'cmi_data' => !empty($cmi) ? json_encode($cmi) : null,
            'last_commit_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param int $baigiangId
     * @param Request $request
     *
     * @return void
     */
    public function terminateSession(int $baigiangId, Request $request): void
    {
        $this->saveProgress($baigiangId, $request);

        $attempt = DB::table($this->table)
            ->where('baigiang_id', $baigiangId)
            ->where('masv', $this->getAuthenticatedLearnerId())
            ->whereNull('terminated_at')
            ->orderByDesc('id')
            ->first();

        if ($attempt) {
            DB::table($this->table)->where('id', $attempt->id)->update([
                'terminated_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * @param int $baigiangId
     * @param string $path
     *
     * @return StreamedResponse|Response
     */
    public function streamContent(int $baigiangId, string $path = ''): StreamedResponse|Response
    {
        $this->ensureViewerIsAuthorized();

        $baigiang = $this->requireLesson($baigiangId);
        $this->ensureViewerCanAccessLesson($baigiang);

        $packagePrefix = $this->resolvePackagePrefix($baigiang);
        abort_if(null === $packagePrefix, 404, 'Không tìm thấy gói SCORM');

        $requestedPath = '' !== $path ? $path : ($baigiang->scorm_entry_point ?? '');
        $relativePath = $this->normalizeRelativePath($requestedPath);
        abort_if('' === $relativePath, 404, 'Không tìm thấy tệp SCORM');

        $storagePath = $this->resolveStoragePath($baigiang, $packagePrefix, $relativePath);
        abort_unless(null !== $storagePath, 404, 'Không tìm thấy tệp SCORM');

        $stream = Storage::disk('r2')->readStream($storagePath);
        abort_if(false === $stream, 404, 'Không thể đọc tệp SCORM');

        $mimeType = Storage::disk('r2')->mimeType($storagePath) ?: $this->guessMimeType($storagePath);
        $contentType = $this->normalizeContentTypeHeader($mimeType);
        $headers = [
            'Content-Type' => $contentType,
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ];

        $fileSize = Storage::disk('r2')->size($storagePath);

        if (is_int($fileSize) && $fileSize >= 0) {
            $headers['Content-Length'] = (string)$fileSize;
        }

        return response()->stream(function () use ($stream) {
            fpassthru($stream);

            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, $headers);
    }

    /**
     * @param int $baigiangId
     * @param string $masv
     *
     * @return object|null
     */
    public function getLastAttempt(int $baigiangId, string $masv): ?object
    {
        return DB::table($this->table)
            ->where('baigiang_id', $baigiangId)
            ->where('masv', $masv)
            ->orderByDesc('id')
            ->first();
    }

    /**
     * @param int $baigiangId
     *
     * @return array
     */
    public function getProgressSummary(int $baigiangId): array
    {
        $attempts = DB::table($this->table)
            ->where('baigiang_id', $baigiangId)
            ->get();

        $total = $attempts->count();
        $completed = $attempts->where('completion_status', 'completed')->count();
        $passed = $attempts->where('success_status', 'passed')->count();
        $avgScore = $attempts->whereNotNull('score_raw')->avg('score_raw');

        return compact('total', 'completed', 'passed', 'avgScore');
    }

    /**
     * @param int $baigiangId
     * @param string $masv
     *
     * @return object
     */
    private function getOrCreateAttempt(int $baigiangId, string $masv): object
    {
        $attempt = DB::table($this->table)
            ->where('baigiang_id', $baigiangId)
            ->where('masv', $masv)
            ->whereNull('terminated_at')
            ->orderByDesc('id')
            ->first();

        if ($attempt) {
            return $attempt;
        }

        $lastAttempt = $this->getLastAttempt($baigiangId, $masv);
        $nextNum = ($lastAttempt->attempt_number ?? 0) + 1;
        $id = DB::table($this->table)->insertGetId([
            'baigiang_id' => $baigiangId,
            'masv' => $masv,
            'attempt_number' => $nextNum,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table($this->table)->where('id', $id)->first();
    }

    /**
     * @return void
     */
    private function ensureViewerIsAuthorized(): void
    {
        abort_unless(
            session('emailtrungtam') || session('is_center_sv'),
            401,
            'Unauthorized'
        );
    }

    /**
     * Resolve SCORM lesson or abort with 404.
     *
     * @param int $baigiangId
     *
     * @return object
     */
    private function requireLesson(int $baigiangId): object
    {
        $baigiang = $this->findScormLesson($baigiangId);
        abort_if(!$baigiang, 404, 'Bài giảng không tồn tại');

        return $baigiang;
    }

    /**
     * @return string
     */
    private function getAuthenticatedLearnerId(): string
    {
        return session('masv') ?? session('emailtrungtam') ?? '';
    }

    /**
     * @return string
     */
    private function getAuthenticatedLearnerName(): string
    {
        $studentName = trim((string)((session('hodem_sv') ?? '') . ' ' . (session('ten_sv') ?? '')));

        if (!empty(session('tensv'))) {
            return (string)session('tensv');
        }

        if ('' !== $studentName) {
            return $studentName;
        }

        return session('emailtrungtam') ?? 'Learner';
    }

    /**
     * @param int $baigiangId
     *
     * @return object|null
     */
    private function findScormLesson(int $baigiangId): ?object
    {
        return DB::table('table_center_baigiang')
            ->where('id', $baigiangId)
            ->first();
    }

    /**
     * @param object $baigiang
     *
     * @return void
     */
    private function ensureViewerCanAccessLesson(object $baigiang): void
    {
        if (session('emailtrungtam')) {
            return;
        }

        abort_unless(session('is_center_sv') && session('masv'), 401, 'Unauthorized');
        abort_if(empty($baigiang->is_active), 403, 'Bài giảng chưa sẵn sàng');

        if (empty($baigiang->program_id) && empty($baigiang->monhoc_id)) {
            return;
        }

        $hasAccess = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS lhp', 'sl.center_lhp_id', '=', 'lhp.id')
            ->where('sl.masv', session('masv'))
            ->whereNull('lhp.deleted_at')
            ->where(function ($query) use ($baigiang) {
                if (!empty($baigiang->program_id)) {
                    $query->orWhere('lhp.program_id', $baigiang->program_id);
                }

                if (!empty($baigiang->monhoc_id)) {
                    $query->orWhereExists(function ($subQuery) use ($baigiang) {
                        $subQuery->select(DB::raw(1))
                            ->from('table_center_program_hocphan AS ph')
                            ->whereColumn('ph.program_id', 'lhp.program_id')
                            ->where('ph.id_hocphan', $baigiang->monhoc_id);
                    });
                }
            })
            ->exists();

        abort_unless($hasAccess, 403, 'Bạn không có quyền truy cập bài giảng này');
    }

    /**
     * @param object $baigiang
     *
     * @return string|null
     */
    private function buildLaunchUrl(object $baigiang): ?string
    {
        $packagePrefix = $this->resolvePackagePrefix($baigiang);
        $entryPoint = $this->resolveEntryPoint($baigiang);

        if (null !== $packagePrefix && null !== $entryPoint) {
            return url('/admincp/center/scorm/content/' . $baigiang->id . '/' . $this->encodePathForUrl($entryPoint));
        }

        if (!empty($baigiang->file_path)) {
            return $baigiang->file_path;
        }

        return $baigiang->url ?: null;
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    private function normalizeProgressPayload(Request $request): array
    {
        $payload = $request->json()->all();

        if (empty($payload)) {
            $payload = $request->all();
        }

        $cmi = $payload['cmi'] ?? [];
        $interactions = $payload['interactions'] ?? [];

        if (is_string($cmi)) {
            $decoded = json_decode($cmi, true);
            $cmi = is_array($decoded) ? $decoded : [];
        }

        if (is_string($interactions)) {
            $decoded = json_decode($interactions, true);
            $interactions = is_array($decoded) ? $decoded : [];
        }

        return [
            'cmi' => is_array($cmi) ? $cmi : [],
            'interactions' => is_array($interactions) ? $interactions : [],
        ];
    }

    /**
     * @param string|null $value
     *
     * @return array
     */
    private function decodeJsonColumn(?string $value): array
    {
        if (!$value) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param object $baigiang
     *
     * @return string|null
     */
    private function resolvePackagePrefix(object $baigiang): ?string
    {
        $packageUrl = $baigiang->scorm_package_url ?? '';
        $prefix = $this->extractStoragePathFromUrl($packageUrl);

        if (null !== $prefix) {
            return $prefix;
        }

        $filePath = $baigiang->file_path ?? '';
        $relativeFilePath = $this->extractStoragePathFromUrl($filePath);

        if (null === $relativeFilePath) {
            return null;
        }

        $directory = trim(dirname($relativeFilePath), '.');

        return '' !== $directory ? str_replace('\\', '/', $directory) : null;
    }

    /**
     * @param object $baigiang
     *
     * @return string|null
     */
    private function resolveEntryPoint(object $baigiang): ?string
    {
        if (!empty($baigiang->scorm_entry_point)) {
            return $this->normalizeRelativePath($baigiang->scorm_entry_point);
        }

        $filePath = $baigiang->file_path ?? '';
        $relativeFilePath = $this->extractStoragePathFromUrl($filePath);

        if (null === $relativeFilePath) {
            return null;
        }

        return $this->normalizeRelativePath(basename($relativeFilePath));
    }

    /**
     * @param object $baigiang
     *
     * @return string|null
     */
    private function resolveDirectLaunchUrl(object $baigiang): ?string
    {
        if (!empty($baigiang->file_path) && filter_var($baigiang->file_path, FILTER_VALIDATE_URL)) {
            return $baigiang->file_path;
        }

        if (!empty($baigiang->url) && filter_var($baigiang->url, FILTER_VALIDATE_URL)) {
            return $baigiang->url;
        }

        $entryPoint = $this->resolveEntryPoint($baigiang);

        if (!empty($baigiang->scorm_package_url) && null !== $entryPoint) {
            return rtrim($baigiang->scorm_package_url, '/') . '/' . $this->encodePathForUrl($entryPoint);
        }

        return null;
    }

    /**
     * @param object $baigiang
     * @param string $packagePrefix
     * @param string $relativePath
     *
     * @return string|null
     */
    private function resolveStoragePath(object $baigiang, string $packagePrefix, string $relativePath): ?string
    {
        $disk = Storage::disk('r2');
        $candidates = [];

        $normalizedPrefix = trim(str_replace('\\', '/', $packagePrefix), '/');
        $normalizedPath = trim(str_replace('\\', '/', $relativePath), '/');

        if ('' !== $normalizedPrefix && '' !== $normalizedPath) {
            $candidates[] = $normalizedPrefix . '/' . $normalizedPath;
        }

        $segments = explode('/', $normalizedPath);
        $firstSegment = $segments[0] ?? '';
        $prefixBasename = basename($normalizedPrefix);

        if ('' !== $prefixBasename && $prefixBasename === $firstSegment) {
            $parentPrefix = trim(str_replace('\\', '/', dirname($normalizedPrefix)), './');

            if ('' !== $parentPrefix) {
                $candidates[] = $parentPrefix . '/' . $normalizedPath;
            }
        }

        $filePath = $this->extractStoragePathFromUrl($baigiang->file_path ?? '');
        $entryPoint = $this->resolveEntryPoint($baigiang);

        if (!empty($filePath) && $entryPoint === $normalizedPath) {
            $candidates[] = ltrim($filePath, '/');
        }

        foreach (array_values(array_unique($candidates)) as $candidate) {
            if ($disk->exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * @param string $url
     *
     * @return string|null
     */
    private function extractStoragePathFromUrl(string $url): ?string
    {
        if ('' === $url) {
            return null;
        }

        $r2Url = rtrim((string)config('filesystems.disks.r2.url'), '/');

        if ('' !== $r2Url && str_starts_with($url, $r2Url . '/')) {
            return ltrim(substr($url, strlen($r2Url)), '/');
        }

        $urlHost = parse_url($url, PHP_URL_HOST);
        $r2Host = parse_url($r2Url, PHP_URL_HOST);

        if (is_string($urlHost) && is_string($r2Host) && $urlHost !== $r2Host) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);

        if (!is_string($path) || '' === $path) {
            return null;
        }

        return ltrim($path, '/');
    }

    /**
     * @param string $path
     *
     * @return string
     */
    private function normalizeRelativePath(string $path): string
    {
        $path = rawurldecode(str_replace('\\', '/', trim($path)));

        if ('' === $path || '.' === $path) {
            return '';
        }

        abort_if(
            str_starts_with($path, '/') || 1 === preg_match('/^[A-Za-z]:\//', $path),
            404,
            'Đường dẫn SCORM không hợp lệ'
        );

        $segments = [];

        foreach (explode('/', $path) as $segment) {
            if ('' === $segment || '.' === $segment) {
                continue;
            }

            abort_if('..' === $segment, 404, 'Đường dẫn SCORM không hợp lệ');

            $segments[] = $segment;
        }

        return implode('/', $segments);
    }

    /**
     * @param string $path
     *
     * @return string
     */
    private function encodePathForUrl(string $path): string
    {
        $segments = array_map(static fn (string $segment): string => rawurlencode($segment), explode('/', $path));

        return implode('/', $segments);
    }

    /**
     * @param string $path
     *
     * @return string
     */
    private function guessMimeType(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'html', 'htm' => 'text/html',
            'js' => 'application/javascript',
            'css' => 'text/css',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'mp3' => 'audio/mpeg',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            default => 'application/octet-stream',
        };
    }

    /**
     * @param string $mimeType
     *
     * @return string
     */
    private function normalizeContentTypeHeader(string $mimeType): string
    {
        if (
            str_starts_with($mimeType, 'text/')
            || in_array($mimeType, ['application/javascript', 'application/json', 'application/xml', 'image/svg+xml'], true)
        ) {
            return $mimeType . '; charset=UTF-8';
        }

        return $mimeType;
    }
}

<?php

namespace App\Services\Api;

use App\Constants\HocVienLearningContentConstants;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Str;
use Throwable;

class HocVienAssetService
{
    private const URL_TTL_MINUTES = 15;

    private array $contentSources = [];

    /**
     * Build native mobile asset metadata.
     *
     * @param string $contentType
     * @param int|null $resourceId
     * @param string|null $fileName
     * @param string|null $url
     * @param int $sizeBytes
     * @param bool $canDownload
     *
     * @return array
     */
    public function buildMetadata(
        string $contentType,
        ?int $resourceId,
        ?string $fileName,
        ?string $url,
        int $sizeBytes = 0,
        bool $canDownload = true
    ): array {
        $expiresAt = CarbonImmutable::now()->addMinutes(self::URL_TTL_MINUTES);
        $renderer = $this->resolveRenderer($contentType, $fileName, $url);
        $isAssessment = in_array(strtolower($contentType), HocVienLearningContentConstants::ASSESSMENT_TYPES, true);
        $signedUrl = $isAssessment ? null : $this->temporaryUrl($url, $expiresAt, null, !$canDownload);

        return [
            'renderer' => $renderer,
            'resource_type' => $this->resolveResourceType($contentType),
            'resource_id' => $resourceId,
            'size_bytes' => max(0, $sizeBytes),
            'preview_url' => ($this->isPreviewable($renderer) || (!$canDownload && 'office' === $renderer)) ? $signedUrl : null,
            'download_url' => $canDownload ? $signedUrl : null,
            'can_download' => $canDownload && null !== $signedUrl,
            'url_expires_at' => $signedUrl && $signedUrl !== $url ? $expiresAt->toIso8601String() : null,
        ];
    }

    /**
     * Deliver a file after its class access has been verified by the handler.
     *
     * @param string $contentKey
     *
     * @return RedirectResponse|BinaryFileResponse
     */
    public function deliver(string $contentKey): RedirectResponse|BinaryFileResponse
    {
        $content = $this->contentSources[$contentKey] ?? [];
        $source = trim((string)($content['source'] ?? ''));

        abort_if('' === $source, 404, 'missing_file');
        $key = $this->resolveR2Key($source);

        if ($key && !preg_match('#^/?storage/#', $source) && (preg_match('#^https?://#i', $source) || 'public' !== ($content['storage'] ?? null))) {
            abort_unless(Storage::disk('r2')->exists($key), 404, 'missing_file');
            $url = $this->temporaryUrl($source, CarbonImmutable::now()->addMinutes(self::URL_TTL_MINUTES));
            abort_unless($url && str_starts_with($url, 'https://'), 503, 'file_unavailable');

            return redirect()->away($url, 302, ['Cache-Control' => 'private, no-store']);
        }

        if (preg_match('#^https?://#i', $source)) {
            abort_unless(str_starts_with($source, 'https://'), 422, 'https_required');

            return redirect()->away($source, 302, ['Cache-Control' => 'private, no-store']);
        }

        $relative = preg_replace('#^/?storage/#', '', $source);
        $root = realpath(storage_path('app/public'));
        $path = realpath(storage_path('app/public/' . $relative));
        abort_unless($root && $path && str_starts_with($path, $root . DIRECTORY_SEPARATOR) && is_file($path), 404, 'missing_file');

        return new BinaryFileResponse($path, 200, [
            'Cache-Control' => 'private, no-store',
            'Content-Type' => $content['mime_type'] ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ], false);
    }

    /**
     * Return the stored source after the handler has authorized its class content.
     *
     * @param string $contentKey
     *
     * @return string
     */
    public function contentSource(string $contentKey): string
    {
        return (string)($this->contentSources[$contentKey]['source'] ?? '');
    }

    /**
     * Build a temporary download URL for a material.
     *
     * @param object $material
     *
     * @return string|null
     */
    public function buildMaterialDownloadUrl(object $material): ?string
    {
        return $this->temporaryUrl(
            $material->file_path ?? $material->url ?? null,
            CarbonImmutable::now()->addMinutes(self::URL_TTL_MINUTES),
            $material->file_name ?? $material->ten ?? null
        );
    }

    /**
     * Build a normalized mobile learning-content item.
     *
     * @param int $classId
     * @param object $chapter
     * @param object $lesson
     * @param array $completedIds
     * @param string|null $studyContentKey
     *
     * @return array
     */
    public function buildContentItem(int $classId, object $chapter, object $lesson, array $completedIds = [], ?string $studyContentKey = null): array
    {
        $type = $this->normalizeContentType(
            (string)($lesson->content_type ?? $lesson->loai ?? $lesson->type ?? 'file')
        );
        $category = $this->resolveCategory($type);
        $progressId = ($lesson->counts_toward_progress ?? true) && empty($lesson->is_program_exam) && empty($chapter->is_program_exam)
            ? $this->resolveProgressId($lesson)
            : null;
        $rawContentUrl = collect([$lesson->content_url ?? null, $lesson->url ?? null, $lesson->file_path ?? null, $lesson->bg_url ?? null, $lesson->bg_file_path ?? null, $lesson->r2_key ?? null])
            ->first(fn ($value): bool => '' !== trim((string)$value));
        $contentUrl = $this->normalizeUrl($rawContentUrl);
        $fileName = $this->resolveFileName($lesson, $contentUrl);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $resourceId = $this->resolveResourceId($lesson);
        $hlsStatus = $lesson->hls_status ?? null;
        $renderer = $hlsStatus ? 'hls' : $this->resolveRenderer($type, $fileName, $rawContentUrl);

        if ('hls' === $renderer && !in_array($type, HocVienLearningContentConstants::ASSESSMENT_TYPES, true)) {
            $category = HocVienLearningContentConstants::CATEGORY_LESSON;
        }

        $isAssessment = HocVienLearningContentConstants::CATEGORY_ASSESSMENT === $category;
        $contentKey = $this->buildContentKey($classId, $chapter, $type, $resourceId, $lesson);
        $isStudy = in_array($type, ['flashcard', 'dialogue', 'vocabulary'], true);
        $studyPayload = $isStudy ? $this->studyPayload($type, $lesson) : null;
        $attachmentRenderer = $isStudy && !$hlsStatus && $rawContentUrl ? match ($extension) {
            'pdf' => 'pdf',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'image',
            'txt', 'csv', 'md' => 'text',
            'mp3', 'wav', 'ogg', 'm4a' => 'audio',
            'mp4', 'webm', 'mov' => 'video',
            default => null,
        }
        : null;
        $studyReady = null !== $studyPayload || null !== $attachmentRenderer;
        $renderer = $isStudy ? $type : $renderer;
        $mimeType = 'hls' === $renderer ? 'application/vnd.apple.mpegurl' : ($lesson->mime_type ?? HocVienLearningContentConstants::MIME_TYPES[$extension] ?? null);
        $this->contentSources[$contentKey] = [
            'source' => $rawContentUrl,
            'storage' => $lesson->storage_type ?? $lesson->bg_storage_type ?? null,
            'mime_type' => $mimeType,
        ];
        $hlsReady = 'hls' === $renderer && in_array($hlsStatus, [null, '', 'completed', 'ready'], true)
            && (bool)preg_match('~^https://' . preg_quote(CloudworksHlsService::HOST, '~') . '/[^?#]+\.m3u8(?:\?[^#]*)?$~i', (string)$rawContentUrl);
        $docxPreview = 'office' === $renderer && 'docx' === $extension;
        $supported = !in_array($renderer, ['scorm', 'xapi'], true) && ('hls' !== $renderer || $hlsReady);
        $canDownload = !$docxPreview && !$isStudy && ($lesson->can_download ?? true) && !in_array($renderer, ['video', 'youtube', 'audio', 'hls'], true);
        $previewUrl = null;
        $downloadUrl = null;
        $expiresAt = null;

        if (!$isAssessment && $rawContentUrl && $supported && (!$isStudy || null !== $attachmentRenderer)) {
            $expiresAt = CarbonImmutable::now()->addMinutes(self::URL_TTL_MINUTES);
            $fileUrl = URL::temporarySignedRoute('api.v1.hv.content.file', $expiresAt, ['classId' => $classId, 'contentKey' => $contentKey]);
            $previewUrl = $docxPreview || $this->isPreviewable($attachmentRenderer ?? $renderer) ? $fileUrl : null;
            $downloadUrl = $canDownload ? $fileUrl : null;
        }

        $fileStatus = 'not_applicable';

        if ($isStudy) {
            $fileStatus = match (true) {
                $studyReady => 'ready',
                in_array($hlsStatus, ['pending', 'processing'], true) => 'processing',
                'failed' === $hlsStatus => 'error',
                (bool)$hlsStatus, (bool)$rawContentUrl => 'unsupported',
                default => 'missing_file',
            };
        } elseif (!$isAssessment) {
            if (in_array($hlsStatus, ['pending', 'processing'], true)) {
                $fileStatus = 'processing';
            } elseif ('failed' === $hlsStatus) {
                $fileStatus = 'error';
            } elseif (!$rawContentUrl) {
                $fileStatus = 'missing_file';
            } elseif (!$supported) {
                $fileStatus = 'unsupported';
            } else {
                $fileStatus = $previewUrl || $downloadUrl ? 'ready' : 'error';
            }
        }

        $sizeBytes = max(0, (int)($lesson->file_size ?? $lesson->file_size_bytes ?? 0));
        $isCompleted = $isAssessment
            ? (bool)($lesson->is_passed_gate ?? false)
            : null !== $progressId && in_array($progressId, $completedIds, true);
        $verifiedHlsDuration = $hlsReady ? Cache::get(CloudworksHlsService::DURATION_CACHE_PREFIX . hash('sha256', (string)$rawContentUrl)) : null;
        $durationSeconds = (int)($verifiedHlsDuration ?? $lesson->duration_seconds ?? 0);

        if (0 === $durationSeconds && isset($lesson->duration_minutes)) {
            $durationSeconds = (int)$lesson->duration_minutes * 60;
        }

        $countsTowardProgress = null !== $progressId || (!empty($lesson->is_assessment_gate) && empty($lesson->is_program_exam) && empty($chapter->is_program_exam));

        return [
            'content_key' => $contentKey,
            'id' => isset($lesson->id) ? (int)$lesson->id : null,
            'source_id' => isset($lesson->source_id) ? (int)$lesson->source_id : $resourceId,
            'progress_id' => $progressId,
            'counts_toward_progress' => $countsTowardProgress,
            'required_for_unlock' => 'scorm' !== $type && (!$isStudy || $studyReady) && (bool)($lesson->required_for_unlock ?? $countsTowardProgress),
            'unlock_exclusion_reason' => match (true) {
                'scorm' === $type => 'scorm_player_unavailable',
                $isStudy && !$studyReady => $fileStatus,
                default => $lesson->unlock_exclusion_reason ?? null,
            },
            'is_program_exam' => !empty($lesson->is_program_exam) || !empty($chapter->is_program_exam),
            'file_status' => $fileStatus,
            'conversion_status' => 'office' === $renderer ? 'not_available' : null,
            'can_download' => null !== $downloadUrl,
            'authentication' => 'bearer',
            ...($docxPreview ? [
                'preview_mode' => 'webview',
                'webview_launch' => [
                    'url' => url('/api/v1/hv/classes/' . $classId . '/contents/' . $contentKey . '/webview'),
                    'method' => 'POST',
                    'authentication' => 'bearer',
                ],
            ] : []),
            ...('hls' === $renderer ? ['hls' => [
                'duration_verified' => null !== $verifiedHlsDuration,
                'manifest_authentication' => 'lms_bearer',
                'upstream_authentication' => 'none',
                'forward_authorization_to_upstream' => false,
                'media_origins' => ['https://' . CloudworksHlsService::HOST],
                'key_origins' => ['https://' . CloudworksHlsService::KEY_HOST],
                'refresh_url' => url('/api/v1/hv/classes/' . $classId . '/lessons/' . $contentKey),
                'refresh_method' => 'GET',
                'provider' => $hlsReady ? 'cloudworks_public' : null,
            ]] : []),
            'supports_range' => in_array($attachmentRenderer ?? $renderer, ['video', 'audio'], true),
            'requires_authentication' => true,
            'availability_checked' => false,
            'assessment' => $isAssessment ? ['type' => $type, 'id' => $resourceId, 'is_passed' => $isCompleted, 'attempt_count' => (int)($lesson->attempt_count ?? 0), 'max_attempts' => (int)($lesson->max_attempts ?? 0)] : null,
            'category' => $category,
            'type' => 'hls' === $renderer ? 'video' : $type,
            'content_type' => 'hls' === $renderer ? 'video' : $type,
            'renderer' => $renderer,
            ...($isStudy ? [
                'has_study_payload' => null !== $studyPayload,
                'attachment_renderer' => $attachmentRenderer,
                ...($studyContentKey === $contentKey ? ['study_payload' => $studyPayload] : []),
            ] : []),
            'resource_type' => $this->resolveResourceType($type),
            'resource_id' => $resourceId,
            'title' => $lesson->title ?? $lesson->ten ?? $lesson->bg_ten ?? 'Nội dung học',
            'subject_name' => $chapter->subject_name ?? $lesson->ten_monhoc ?? null,
            'description' => $lesson->description ?? $lesson->mo_ta ?? $lesson->content_body ?? null,
            'content_url' => $previewUrl ?? $downloadUrl,
            'file_url' => $previewUrl ?? $downloadUrl,
            'file_name' => $fileName,
            'extension' => 'hls' === $renderer ? 'm3u8' : ('' !== $extension ? $extension : null),
            'mime_type' => $mimeType,
            'file_size' => $sizeBytes,
            'size_bytes' => $sizeBytes,
            'preview_url' => $previewUrl,
            'download_url' => $downloadUrl,
            'url_expires_at' => $expiresAt?->toIso8601String(),
            'duration_minutes' => $durationSeconds > 0 ? (int)ceil($durationSeconds / 60) : null,
            'duration_seconds' => $durationSeconds,
            'playback_revision' => hash('sha256', $rawContentUrl . '|' . $durationSeconds),
            'sort_order' => (int)($lesson->sort_order ?? 0),
            'storage_type' => $lesson->storage_type ?? $lesson->bg_storage_type ?? null,
            'is_completed' => $isCompleted,
            'chapter' => [
                'key' => $this->chapterKey($classId, $chapter),
                'kind' => 'curriculum_chapter',
                'id' => isset($chapter->id) ? (int)$chapter->id : null,
                'title' => $chapter->title ?? null,
                'sort_order' => (int)($chapter->sort_order ?? 0),
            ],
            'program_id' => isset($chapter->program_id) ? (int)$chapter->program_id : null,
            'program_name' => $chapter->program_name ?? null,
            'subject_id' => isset($chapter->subject_id) ? (int)$chapter->subject_id : null,
        ];
    }

    /**
     * Build a normalized program-library material item.
     *
     * @param int $classId
     * @param object $material
     *
     * @return array
     */
    public function buildPublicMaterialItem(int $classId, object $material): array
    {
        $chapter = (object)[
            'id' => null,
            'title' => 'Tài liệu chương trình',
            'sort_order' => 0,
            'program_id' => $material->program_id ?? null,
            'program_name' => null,
            'subject_id' => $material->subject_id ?? null,
            'subject_name' => $material->ten_monhoc ?? null,
        ];
        $lesson = (object)[
            'id' => $material->id,
            'source_id' => $material->id,
            'title' => $material->ten ?? $material->file_name ?? 'Tài liệu',
            'file_name' => $material->file_name ?? null,
            'description' => $material->mo_ta ?? null,
            'content_type' => strtolower((string)($material->loai ?? 'file')),
            'content_url' => $material->file_path ?? null,
            'file_size' => (int)($material->file_size ?? 0),
            'duration_seconds' => 0,
            'counts_toward_progress' => false,
            'storage_type' => $material->storage_type ?? null,
        ];

        return array_merge($this->buildContentItem($classId, $chapter, $lesson), [
            'can_open' => true,
            'is_locked' => false,
            'lock_reason' => null,
            'can_complete_manually' => false,
            'can_uncomplete' => false,
            'completion_mode' => 'not_applicable',
        ]);
    }

    /**
     * Build a normalized item from a legacy learning-content group.
     *
     * @param int $classId
     * @param object $item
     *
     * @return array
     */
    public function buildGroupedContentItem(int $classId, object $item): array
    {
        $chapter = (object)[
            'id' => null,
            'title' => null,
            'sort_order' => 0,
            'program_id' => $item->program_id ?? null,
            'program_name' => $item->program_name ?? null,
            'subject_id' => $item->subject_id ?? null,
            'subject_name' => $item->ten_monhoc ?? $item->subject_name ?? null,
        ];

        return $this->buildContentItem($classId, $chapter, $item);
    }

    /**
     * Resolve a renderer for native clients.
     *
     * @param string $contentType
     * @param string|null $fileName
     * @param string|null $url
     *
     * @return string
     */
    public function resolveRenderer(string $contentType, ?string $fileName, ?string $url): string
    {
        $type = strtolower($contentType);
        $extension = strtolower(pathinfo((string)$fileName, PATHINFO_EXTENSION));

        if (in_array($type, ['scorm', 'xapi'], true)) {
            return $type;
        }

        if ($url && 'm3u8' === strtolower(pathinfo((string)parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION))) {
            return 'hls';
        }

        if ('center_exam' === $type) {
            return 'exam';
        }

        if ('quiz' === $type) {
            return 'quiz';
        }

        if ('homework' === $type) {
            return 'homework';
        }

        if ($url && preg_match('/(?:youtube\.com|youtu\.be)/i', $url)) {
            return 'youtube';
        }

        if (in_array($type, ['video', 'mp4', 'webm', 'mov'], true)) {
            return 'video';
        }

        if (in_array($type, ['audio', 'mp3', 'wav', 'ogg', 'm4a'], true)) {
            return 'audio';
        }

        if ('pdf' === $extension || 'pdf' === $type) {
            return 'pdf';
        }

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return 'image';
        }

        if (in_array($extension, ['txt', 'md', 'csv'], true) || 'text' === $type) {
            return 'text';
        }

        if (in_array($extension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'], true)) {
            return 'office';
        }

        if ($url && preg_match('#^https?://#i', $url) && '' === $extension) {
            return 'external';
        }

        return 'unsupported';
    }

    /**
     * Build an Office/PDF preview status response.
     *
     * @param object $asset
     *
     * @return array
     */
    public function buildPreview(object $asset): array
    {
        $fileName = (string)($asset->file_name ?: $asset->ten ?: 'tai-lieu');
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $metadata = $this->buildMetadata(
            (string)($asset->loai ?: $extension ?: 'file'),
            (int)$asset->id,
            $fileName,
            $asset->file_path ?? null,
            (int)($asset->file_size ?? 0)
        );
        $ready = 'pdf' === $extension;

        return [
            'asset_id' => (int)$asset->id,
            'conversion_status' => $ready ? 'ready' : 'not_available',
            'mime_type' => $ready ? HocVienLearningContentConstants::MIME_TYPES['pdf'] : null,
            'converted_pdf_url' => $ready ? $metadata['preview_url'] : null,
            'original_download_url' => $metadata['download_url'],
            'url_expires_at' => $metadata['url_expires_at'],
        ];
    }

    /**
     * Identify a curriculum chapter independently of its display order.
     *
     * @param int $classId
     * @param object $chapter
     *
     * @return string
     */
    public function chapterKey(int $classId, object $chapter): string
    {
        return 'chapter-' . sha1(implode('|', [$classId, $chapter->program_id ?? 0, $chapter->subject_id ?? 0, $chapter->source_key ?? $chapter->id ?? $chapter->title ?? 'library']));
    }

    /**
     * Build a stable content key for a curriculum item.
     *
     * @param int $classId
     * @param object $chapter
     * @param string $type
     * @param int|null $resourceId
     * @param object $lesson
     *
     * @return string
     */
    private function buildContentKey(
        int $classId,
        object $chapter,
        string $type,
        ?int $resourceId,
        object $lesson
    ): string {
        $identity = $resourceId
            ?? $lesson->id
            ?? $lesson->source_id
            ?? $lesson->baigiang_id
            ?? sha1(($lesson->title ?? '') . '|' . ($lesson->content_url ?? ''));
        $raw = implode('|', [
            $classId,
            $chapter->program_id ?? 0,
            $chapter->subject_id ?? 0,
            $this->chapterKey($classId, $chapter),
            $lesson->id ?? $identity,
            $type,
            $identity,
        ]);

        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    /**
     * Normalize a resource URL for API responses.
     *
     * @param mixed $url
     *
     * @return string|null
     */
    private function normalizeUrl(mixed $url): ?string
    {
        $url = trim((string)$url);

        if ('' === $url) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        if (str_starts_with($url, '/')) {
            return url($url);
        }

        if (str_starts_with($url, 'storage/')) {
            return url('/' . $url);
        }

        return url('/storage/' . $url);
    }

    /**
     * Resolve the file name of a learning content item.
     *
     * @param object $lesson
     * @param string|null $contentUrl
     *
     * @return string
     */
    private function resolveFileName(object $lesson, ?string $contentUrl): string
    {
        $storedFileName = trim((string)($lesson->file_name ?? ''));
        $rawPath = $contentUrl
            ? (string)(parse_url($contentUrl, PHP_URL_PATH) ?? '')
            : (string)(parse_url((string)($lesson->file_path ?? ''), PHP_URL_PATH) ?? ($lesson->file_path ?? ''));
        $pathExtension = strtolower(pathinfo($rawPath, PATHINFO_EXTENSION));

        if ('' !== $storedFileName) {
            if ('' === pathinfo($storedFileName, PATHINFO_EXTENSION) && '' !== $pathExtension) {
                return $storedFileName . '.' . $pathExtension;
            }

            return $storedFileName;
        }

        $fileName = basename($rawPath);

        if ('' !== $fileName && '.' !== $fileName && '/' !== $fileName) {
            return urldecode($fileName);
        }

        return (string)($lesson->title ?? $lesson->ten ?? 'tai-lieu');
    }

    /**
     * Resolve the API category for a content type.
     *
     * @param string $type
     *
     * @return string
     */
    private function resolveCategory(string $type): string
    {
        if (in_array($type, HocVienLearningContentConstants::MATERIAL_TYPES, true)) {
            return HocVienLearningContentConstants::CATEGORY_MATERIAL;
        }

        if (in_array($type, HocVienLearningContentConstants::ASSESSMENT_TYPES, true)) {
            return HocVienLearningContentConstants::CATEGORY_ASSESSMENT;
        }

        return HocVienLearningContentConstants::CATEGORY_LESSON;
    }

    /**
     * Normalize a stored content type for mobile clients.
     *
     * @param string $type
     *
     * @return string
     */
    private function normalizeContentType(string $type): string
    {
        $type = strtolower(trim($type));

        if (in_array($type, ['hw', 'bai_tap', 'bai-tap', 'center_hw'], true)) {
            return 'homework';
        }

        if (in_array($type, ['test', 'exam', 'trac_nghiem'], true)) {
            return 'quiz';
        }

        if ('bg' === $type) {
            return 'video';
        }

        return '' !== $type ? $type : 'file';
    }

    /**
     * Resolve the progress identifier of a curriculum item.
     *
     * @param object $lesson
     *
     * @return int|null
     */
    private function resolveProgressId(object $lesson): ?int
    {
        $id = $lesson->id ?? $lesson->source_id ?? $lesson->baigiang_id ?? null;

        return is_numeric($id) && (int)$id > 0 ? (int)$id : null;
    }

    /**
     * Resolve the native resource identifier of a curriculum item.
     *
     * @param object $lesson
     *
     * @return int|null
     */
    private function resolveResourceId(object $lesson): ?int
    {
        $id = $lesson->source_id ?? $lesson->id ?? $lesson->baigiang_id ?? null;

        return is_numeric($id) && (int)$id > 0 ? (int)$id : null;
    }

    private function temporaryUrl(
        ?string $url,
        CarbonImmutable $expiresAt,
        ?string $downloadName = null,
        bool $inline = false
    ): ?string {
        $url = trim((string)$url);

        if ('' === $url) {
            return null;
        }

        $key = $this->resolveR2Key($url);

        if (!$key) {
            return preg_match('#^https?://#i', $url) ? $url : url('/storage/' . ltrim($url, '/'));
        }

        try {
            $options = $inline ? ['ResponseContentDisposition' => 'inline'] : [];

            if ($downloadName) {
                $fileName = preg_replace('/[^A-Za-z0-9._ -]/', '_', Str::ascii(basename($downloadName)));
                $options['ResponseContentDisposition'] = 'attachment; filename="' . $fileName . '"';
            }

            return Storage::disk('r2')->temporaryUrl($key, $expiresAt, $options);
        } catch (Throwable) {
            return null;
        }
    }

    private function resolveR2Key(string $url): ?string
    {
        if (!preg_match('#^https?://#i', $url)) {
            return ltrim(preg_replace('#^storage/#', '', $url), '/');
        }

        $r2Url = rtrim((string)config('filesystems.disks.r2.url'), '/');

        if ('' !== $r2Url && str_starts_with($url, $r2Url . '/')) {
            return ltrim((string)parse_url(substr($url, strlen($r2Url)), PHP_URL_PATH), '/');
        }

        $urlHost = strtolower((string)parse_url($url, PHP_URL_HOST));
        $endpointHost = strtolower((string)parse_url(
            (string)config('filesystems.disks.r2.endpoint'),
            PHP_URL_HOST
        ));

        if ('' === $endpointHost || $urlHost !== $endpointHost) {
            return null;
        }

        $path = ltrim(rawurldecode((string)parse_url($url, PHP_URL_PATH)), '/');
        $bucket = trim((string)config('filesystems.disks.r2.bucket'), '/');

        if ('' !== $bucket && str_starts_with($path, $bucket . '/')) {
            $path = substr($path, strlen($bucket) + 1);
        }

        return '' !== $path ? $path : null;
    }

    private function isPreviewable(string $renderer): bool
    {
        return in_array($renderer, ['video', 'youtube', 'audio', 'hls', 'pdf', 'image', 'text', 'external'], true);
    }

    private function resolveResourceType(string $contentType): string
    {
        $contentType = strtolower($contentType);

        return in_array($contentType, HocVienLearningContentConstants::ASSESSMENT_TYPES, true) ? $contentType : 'material';
    }

    /**
     * Normalize the text fields used by the native study viewers.
     *
     * @param string $type
     * @param object $lesson
     *
     * @return array|null
     */
    private function studyPayload(string $type, object $lesson): ?array
    {
        $raw = match ($type) {
            'flashcard' => $lesson->flashcards_payload ?? null,
            'dialogue' => $lesson->dialogue_payload ?? null,
            'vocabulary' => $lesson->vocabulary_payload ?? null,
            default => null,
        };
        $data = is_string($raw) ? json_decode($raw, true) : $raw;

        if (!is_array($data)) {
            return null;
        }

        $isFlashcard = 'flashcard' === $type;
        $collection = match ($type) {
            'flashcard' => 'cards',
            'vocabulary' => 'words',
            default => 'turns',
        };
        $fields = match ($type) {
            'flashcard' => ['front', 'back'],
            'vocabulary' => ['term', 'reading', 'meaning', 'example', 'translation'],
            default => ['speaker', 'text', 'translation'],
        };
        $rows = [];

        foreach (is_array($data[$collection] ?? null) ? $data[$collection] : [] as $row) {
            if (!is_array($row)) {
                continue;
            }

            $entry = [];

            foreach ($fields as $field) {
                $entry[$field] = is_string($row[$field] ?? null) ? trim($row[$field]) : '';
            }

            if ('' !== $entry[$fields[0]] && ('vocabulary' === $type || '' !== $entry[$fields[1]])) {
                $rows[] = $entry;
            }
        }

        if ($rows) {
            return [$collection => $rows];
        }

        $text = $data['content'] ?? null;

        return !$isFlashcard && is_string($text) && '' !== trim($text) ? ['content' => trim($text)] : null;
    }
}

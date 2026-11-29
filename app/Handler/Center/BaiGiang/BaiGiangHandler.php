<?php

namespace App\Handler\Center\BaiGiang;

use App\Jobs\TranscodeVideoToHls;
use App\Constants\HocVienLearningContentConstants;
use Illuminate\Support\Facades\Cache;
use App\Services\CloudStorageService;
use App\Services\Center\VideoDurationService;
use App\Validators\Request\VideoDurationValidator;
use Aws\S3\Transfer;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;
use ZipArchive;

class BaiGiangHandler
{
    private const VIDEO_MAX_UPLOAD_BYTES = 52428800;

    public function __construct(
        private readonly CloudStorageService $cloudStorageService,
        private readonly ZipArchive $zipArchive,
        private readonly VideoDurationService $videoDurationService,
        private readonly VideoDurationValidator $videoDurationValidator
    ) {
    }

    private string $table = 'table_center_baigiang';

    /**
     * Resolve a submitted name or derive one from an uploaded filename.
     *
     * @param string|null $name
     * @param string|null $filename
     *
     * @return string
     */
    public function resolveUploadedName(?string $name, ?string $filename): string
    {
        $name = trim((string)$name);

        if ('' !== $name) {
            return $name;
        }

        return '' !== trim((string)$filename)
            ? pathinfo((string)$filename, PATHINFO_FILENAME)
            : '';
    }

    /**
     * @param array $filters
     * @param int $perPage
     *
     * @return array
     */
    public function getIndexViewData(array $filters, int $perPage = 20): array
    {
        $lectures = $this->getPaginated($filters, $perPage);
        $typeCounts = $this->getTypeCounts();
        $storageCounts = $this->getStorageCounts();
        $stats = $this->getDashboardStats();
        $subjects = $this->getSubjects();
        $allCategories = $this->getAllCategories();
        $categoryOptionsByType = $this->getCategoryOptionsByType();
        $activeType = $filters['loai'] ?? 'video';
        $categories = $categoryOptionsByType[$activeType] ?? $categoryOptionsByType['video'];

        return [
            'lectures' => $lectures,
            'typeCounts' => $typeCounts,
            'storageCounts' => $storageCounts,
            'stats' => $stats,
            'subjects' => $subjects,
            'filters' => $filters,
            'total_count' => $typeCounts['all'] ?? 0,
            'video_count' => $typeCounts['video'] ?? 0,
            'audio_count' => $typeCounts['audio'] ?? 0,
            'scorm_count' => $typeCounts['scorm'] ?? 0,
            'xapi_count' => $typeCounts['xapi'] ?? 0,
            'categories' => $categories,
            'categoryOptionsByType' => $categoryOptionsByType,
            'allCategories' => $allCategories,
        ];
    }

    /**
     * Build video library page data.
     *
     * @param array $rawInput
     *
     * @return array
     */
    public function getVideoLibraryViewData(array $rawInput): array
    {
        $filters = [
            'loai' => 'video',
            'search' => $rawInput['search'] ?? null,
            'monhoc_id' => $rawInput['monhoc_id'] ?? null,
            'is_active' => $rawInput['is_active'] ?? '',
            'sort' => $rawInput['sort'] ?? 'created_at',
            'dir' => $rawInput['dir'] ?? 'desc',
            'storage_type' => $rawInput['storage_type'] ?? null,
        ];
        $videoMaxUploadBytes = $this->getVideoMaxUploadBytes();

        return [
            'lectures' => $this->getPaginated($filters, 20),
            'storageCounts' => $this->getStorageCounts(),
            'subjects' => $this->getSubjects(),
            'filters' => $filters,
            'allCategories' => $this->getLibraryCategories('video'),
            'videoMaxUploadBytes' => $videoMaxUploadBytes,
            'videoMaxUploadMb' => (int)round($videoMaxUploadBytes / 1048576),
            'googleDriveStatus' => $this->getGoogleDriveStatus('/admincp/center/video-library'),
        ];
    }

    /**
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $q = DB::table("{$this->table} AS b")
            ->leftJoin('table_center_monhoc AS m', 'b.monhoc_id', '=', 'm.id');

        if (Schema::hasColumn($this->table, 'category_id')) {
            $q->leftJoin('table_center_category AS c', 'b.category_id', '=', 'c.id')
                ->select('b.*', 'm.ten_monhoc', 'c.ten AS ten_danhmuc');
        } else {
            $q->select('b.*', 'm.ten_monhoc');
        }

        if (!empty($filters['loai'])) {
            $q->where('b.loai', $filters['loai']);
        }

        if (!empty($filters['search'])) {
            $q->where('b.ten', 'LIKE', "%{$filters['search']}%");
        }

        if (!empty($filters['monhoc_id'])) {
            $q->where('b.monhoc_id', $filters['monhoc_id']);
        }

        if (!empty($filters['program_id'])) {
            $q->where('b.program_id', $filters['program_id']);
        }

        if (isset($filters['is_active']) && '' !== $filters['is_active']) {
            $q->where('b.is_active', $filters['is_active']);
        }

        if (!empty($filters['storage_type'])) {
            $q->where('b.storage_type', $filters['storage_type']);
        }

        if (!empty($filters['category_id'])) {
            $q->where('b.category_id', $filters['category_id']);
        }

        $sort = $filters['sort'] ?? 'created_at';
        $dir = $filters['dir'] ?? 'desc';
        $allowed = ['ten', 'created_at', 'view_count', 'duration_seconds', 'sort_order'];

        if (!in_array($sort, $allowed, true)) {
            $sort = 'created_at';
        }

        $lectures = $q->orderBy("b.{$sort}", $dir)->paginate($perPage);
        $lectures->getCollection()->transform(function ($lecture) {
            $lecture->thumbnail = $this->resolveThumbnailUrl($lecture->thumbnail ?? null);

            return $lecture;
        });

        return $lectures;
    }

    /**
     * @return array
     */
    public function getTypeCounts(): array
    {
        $counts = DB::table($this->table)
            ->select('loai', DB::raw('COUNT(*) as cnt'))
            ->groupBy('loai')
            ->pluck('cnt', 'loai')
            ->toArray();
        $counts['all'] = array_sum($counts);

        return $counts;
    }

    /**
     * @return array
     */
    public function getStorageCounts(): array
    {
        return DB::table($this->table)
            ->where('loai', 'video')
            ->select('storage_type', DB::raw('COUNT(*) as cnt'))
            ->groupBy('storage_type')->pluck('cnt', 'storage_type')->toArray();
    }

    /**
     * @return array
     */
    public function getDashboardStats(): array
    {
        $total = DB::table($this->table)->count();
        $totalViews = DB::table($this->table)->sum('view_count');
        $totalDuration = DB::table($this->table)->sum('duration_seconds');
        $activeCount = DB::table($this->table)->where('is_active', 1)->count();
        $recentCount = DB::table($this->table)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();
        $byProgram = collect();
        $topViewed = DB::table($this->table)
            ->select('id', 'ten', 'loai', 'view_count', 'duration_seconds')
            ->orderByDesc('view_count')->limit(5)->get();
        $byType = DB::table($this->table)
            ->select('loai', DB::raw('COUNT(*) as cnt'), DB::raw('SUM(duration_seconds) as total_sec'))
            ->groupBy('loai')->get();

        return compact('total', 'totalViews', 'totalDuration', 'activeCount', 'recentCount', 'byProgram', 'topViewed', 'byType');
    }

    /**
     * @return Collection
     */
    public function getSubjects(): Collection
    {
        return DB::table('table_center_monhoc')->orderBy('ten_monhoc')->get();
    }

    /**
     * @return Collection
     */
    public function getPrograms(): Collection
    {
        return DB::table('table_center_program')->whereNull('deleted_at')->orderBy('ten')->get();
    }

    /**
     * @return int
     */
    public function getVideoMaxUploadBytes(): int
    {
        return self::VIDEO_MAX_UPLOAD_BYTES;
    }

    /**
     * @return Collection
     */
    public function getAllCategories(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', ['general', 'video', 'scorm', 'xapi', 'baigiang'])
            ->where('is_active', 1)
            ->orderBy('thu_tu')
            ->orderBy('ten')
            ->get();
    }

    /**
     * @return array
     */
    public function getCategoryOptionsByType(): array
    {
        $allCategories = $this->getAllCategories();

        return [
            'video' => $allCategories->whereIn('loai', ['video', 'general', 'baigiang'])->values(),
            'audio' => $allCategories->whereIn('loai', ['general', 'baigiang'])->values(),
            'scorm' => $allCategories->whereIn('loai', ['scorm', 'general', 'baigiang'])->values(),
            'xapi' => $allCategories->whereIn('loai', ['xapi', 'general', 'baigiang'])->values(),
        ];
    }

    /**
     * @param string $type
     *
     * @return Collection
     */
    public function getLibraryCategories(string $type): Collection
    {
        $allCategories = $this->getAllCategories();

        return match ($type) {
            'video' => $allCategories->whereIn('loai', ['video', 'general'])->values(),
            'audio' => $allCategories->whereIn('loai', ['general', 'baigiang'])->values(),
            'scorm' => $allCategories->whereIn('loai', ['scorm', 'general', 'baigiang'])->values(),
            'xapi' => $allCategories->whereIn('loai', ['xapi', 'general', 'baigiang'])->values(),
            default => collect(),
        };
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function find(int $id): ?object
    {
        return DB::table($this->table)->where('id', $id)->first();
    }

    /**
     * Store a lecture with validated playback metadata.
     *
     * @param array $data
     *
     * @return int
     */
    public function store(array $data): int
    {
        $data = $this->videoDurationService->prepareForSave($data);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        if ('video' === ($data['loai'] ?? '') && 'r2_protected' === ($data['storage_type'] ?? '')) {
            $data['hls_status'] = 'pending';
        }

        $id = DB::table($this->table)->insertGetId($data);

        if ('pending' === ($data['hls_status'] ?? null)) {
            TranscodeVideoToHls::dispatch($id);
        }

        return $id;
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = now();

        return DB::table($this->table)->where('id', $id)->update($data) > 0;
    }

    /**
     * Prepare validated lecture metadata for storage.
     *
     * @param Request $request
     * @param string|null $createdBy
     *
     * @return array
     */
    public function prepareStoreData(Request $request, string|null $createdBy = null): array
    {
        $this->videoDurationValidator->validateMetadata($request);

        if (
            'scorm' === $request->input('loai')
            && !$request->hasFile('file')
            && !$request->filled('url')
            && !$request->filled('alt_url')
        ) {
            throw ValidationException::withMessages(['file' => 'Vui lòng chọn file SCORM .zip hoặc nhập URL SCORM.']);
        }

        if (
            'xapi' === $request->input('loai')
            && !$request->hasFile('file')
            && !$request->filled('url')
            && !$request->filled('alt_url')
        ) {
            throw ValidationException::withMessages(['file' => 'Vui lòng chọn file xAPI .zip hoặc nhập URL endpoint.']);
        }

        if (null !== $request->file('file') && !$request->file('file')->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'File tải lên bị lỗi hoặc vượt quá giới hạn hệ thống (' . ini_get('upload_max_filesize') . '). Vui lòng chọn file nhỏ hơn.',
            ]);
        }

        if ($request->hasFile('file') && 'video' === $request->input('loai')) {
            $allowed = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
            $ext = strtolower($request->file('file')->getClientOriginalExtension());

            if (!in_array($ext, $allowed)) {
                throw ValidationException::withMessages([
                    'file' => 'Bài giảng dạng Video chỉ chấp nhận file: .mp4, .mov, .avi, .mkv, .webm. Bạn đã gửi file: .' . $ext,
                ]);
            }
        }

        if ($request->hasFile('file') && 'audio' === $request->input('loai')) {
            $allowed = ['mp3', 'wav', 'm4a', 'aac'];
            $ext = strtolower($request->file('file')->getClientOriginalExtension());

            if (!in_array($ext, $allowed)) {
                throw ValidationException::withMessages([
                    'file' => 'Bài giảng dạng âm thanh chỉ chấp nhận file: .mp3, .wav, .m4a, .aac. Bạn đã gửi file: .' . $ext,
                ]);
            }
        }

        if ($request->hasFile('file') && in_array($request->input('loai'), ['scorm', 'xapi'])) {
            $ext = strtolower($request->file('file')->getClientOriginalExtension());

            if ('zip' !== $ext) {
                throw ValidationException::withMessages([
                    'file' => 'Bài giảng SCORM/xAPI chỉ chấp nhận file .zip (gói SCORM chuẩn). Bạn đã gửi file: .' . $ext,
                ]);
            }
        }

        $data = [
            'ten' => $request->ten,
            'mo_ta' => $request->mo_ta,
            'loai' => $request->input('loai', 'video'),
            'url' => $request->input('url') ?: $request->input('alt_url'),
            'duration_seconds' => (int)($request->duration_seconds ?? 0),
            'monhoc_id' => $request->monhoc_id ?: null,
            'is_active' => $request->input('is_active', 1),
            'created_by' => $createdBy ?: session('emailtrungtam'),
            'storage_type' => $request->input('storage_type') ?: 'r2_protected',
            'tags' => $request->input('tags'),
        ];

        if (Schema::hasColumn('table_center_baigiang', 'category_id')) {
            $data['category_id'] = $request->category_id ?: null;
        }

        if (null !== $request->file('thumbnail')) {
            $data['thumbnail'] = $this->storeThumbnail($request);
        }

        return $data;
    }

    /**
     * Update lecture metadata and invalidate changed video sources.
     *
     * @param int $id
     * @param Request $request
     *
     * @return void
     */
    public function processUpdate(int $id, Request $request): void
    {
        $this->videoDurationValidator->validateMetadata($request);
        $lecture = $this->find($id);

        if (!$lecture) {
            throw new HttpResponseException(
                redirect('/admincp/center/bai-giang')
                    ->with('flash_message', 'Bài giảng không tồn tại')
                    ->with('flash_level', 'danger')
            );
        }

        if (null !== $request->file('file') && !$request->file('file')->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'File tải lên bị lỗi hoặc vượt quá giới hạn hệ thống (' . ini_get('upload_max_filesize') . '). Vui lòng chọn file nhỏ hơn.',
            ]);
        }

        if ($request->hasFile('file') && 'video' === $request->input('loai')) {
            $allowed = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
            $ext = strtolower($request->file('file')->getClientOriginalExtension());

            if (!in_array($ext, $allowed)) {
                throw ValidationException::withMessages([
                    'file' => 'Bài giảng dạng Video chỉ chấp nhận file: .mp4, .mov, .avi, .mkv, .webm. Bạn đã gửi file: .' . $ext,
                ]);
            }
        }

        if ($request->hasFile('file') && in_array($request->input('loai'), ['scorm', 'xapi'], true)) {
            $ext = strtolower($request->file('file')->getClientOriginalExtension());

            if ('zip' !== $ext) {
                throw ValidationException::withMessages([
                    'file' => 'Bài giảng SCORM/xAPI chỉ chấp nhận file .zip (gói SCORM chuẩn). Bạn đã gửi file: .' . $ext,
                ]);
            }
        }

        $data = [
            'ten' => $request->ten,
            'mo_ta' => $request->mo_ta,
            'loai' => $request->input('loai', 'video'),
            'url' => $request->has('url') || $request->has('alt_url')
                ? ($request->input('url') ?: $request->input('alt_url'))
                : $lecture->url,
            'duration_seconds' => (int)$request->input('duration_seconds', $lecture->duration_seconds ?? 0),
            'monhoc_id' => $request->monhoc_id ?: null,
            'is_active' => $request->input('is_active', 1),
            'storage_type' => $request->input('storage_type', 'r2_protected'),
        ];

        if ($request->has('tags')) {
            $data['tags'] = $request->input('tags');
        }

        if (Schema::hasColumn('table_center_baigiang', 'category_id')) {
            $data['category_id'] = $request->category_id ?: null;
        }

        if (null !== $request->file('thumbnail')) {
            $data['thumbnail'] = $this->storeThumbnail($request);
        }

        if (!in_array($data['loai'], ['scorm', 'xapi'], true)) {
            $this->clearScormMetadata($data);
        }

        if ($request->hasFile('file') && 'video' === $data['loai']) {
            $data['duration_seconds'] = 0;
            $data['url'] = null;
        }

        try {
            $this->fileUpload($request, $data);
        } catch (\RuntimeException $e) {
            throw ValidationException::withMessages([
                'file' => $e->getMessage(),
            ]);
        }

        if (
            !in_array($data['loai'], ['scorm', 'xapi'], true)
            && in_array($lecture->loai ?? '', ['scorm', 'xapi'], true)
        ) {
            $this->clearScormMetadata($data);
        }

        $data = $this->videoDurationService->prepareForSave(
            $data,
            $lecture,
            $request->input('duration_source_url'),
            $request->hasFile('file')
        );
        $this->update($id, $data);
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        return DB::table("{$this->table} AS b")
            ->leftJoin('table_center_monhoc AS m', 'b.monhoc_id', '=', 'm.id')
            ->select('b.*', 'm.ten_monhoc')
            ->where('b.id', $id)
            ->first();
    }

    /**
     * Repair one bounded page of source video durations from the admin library.
     *
     * @param Request $request
     *
     * @return array
     */
    public function repairVideoDurations(Request $request): array
    {
        $data = $this->videoDurationValidator->validateRepair($request);
        $lock = Cache::lock(HocVienLearningContentConstants::VIDEO_METADATA_REPAIR_LOCK, HocVienLearningContentConstants::VIDEO_METADATA_REPAIR_LOCK_SECONDS);

        if (!$lock->get()) {
            throw new HttpResponseException(response()->json(['message' => 'Đang có người bổ sung thời lượng. Vui lòng thử lại sau.'], 429));
        }

        try {
            $page = $this->videoDurationService->repairPage((int)$data['after_id'], [], true);

            return $page + ['has_more' => HocVienLearningContentConstants::VIDEO_METADATA_BATCH_SIZE === count($page['rows'])];
        } finally {
            $lock->release();
        }
    }

    /**
     * Save a duration detected from a playable video source.
     *
     * @param int $id
     * @param Request $request
     *
     * @return void
     */
    public function saveDetectedDuration(int $id, Request $request): void
    {
        $this->videoDurationService->saveDetectedDuration($id, $this->videoDurationValidator->validate($request));
    }

    /**
     * @param int $id
     *
     * @return array
     */
    public function getUsageInfo(int $id): array
    {
        $usages = [];

        $lessons = DB::table('table_center_lesson_contents AS lc')
            ->join('table_center_lophocphan AS lhp', 'lc.center_lhp_id', '=', 'lhp.id')
            ->where('lc.baigiang_id', $id)
            ->select('lc.id', 'lc.title', 'lhp.ten_lop', 'lhp.id AS lhp_id')
            ->get();

        foreach ($lessons as $l) {
            $usages[] = [
                'type' => 'lesson',
                'label' => "Bài học: {$l->title}",
                'detail' => "Lớp: {$l->ten_lop}",
                'link' => "/admincp/center/lop-hoc/{$l->lhp_id}",
            ];
        }

        if (Schema::hasColumn('table_center_quiz', 'baigiang_id')) {
            $quizzes = DB::table('table_center_quiz')
                ->where('baigiang_id', $id)
                ->select('id', 'title')
                ->get();

            foreach ($quizzes as $q) {
                $usages[] = [
                    'type' => 'quiz',
                    'label' => "Quiz: {$q->title}",
                    'detail' => '',
                    'link' => "/admincp/center/quiz/{$q->id}",
                ];
            }
        }

        if (Schema::hasColumn('table_center_bai_tap', 'baigiang_id')) {
            $tasks = DB::table('table_center_bai_tap')
                ->where('baigiang_id', $id)
                ->select('id', 'ten')
                ->get();

            foreach ($tasks as $t) {
                $usages[] = [
                    'type' => 'homework',
                    'label' => "Bài tập: {$t->ten}",
                    'detail' => '',
                    'link' => "/admincp/center/bai-tap/{$t->id}/sua",
                ];
            }
        }

        return [
            'can_delete' => 0 === count($usages),
            'usage_count' => count($usages),
            'usages' => $usages,
        ];
    }

    /**
     * @param int $id
     *
     * @return void
     */
    public function destroy(int $id): void
    {
        DB::table('table_center_baigiang_versions')->where('baigiang_id', $id)->delete();
        DB::table($this->table)->where('id', $id)->delete();
    }

    /**
     * @param int $baigangId
     *
     * @return Collection
     */
    public function getVersions(int $baigangId): Collection
    {
        return DB::table('table_center_baigiang_versions')
            ->where('baigiang_id', $baigangId)
            ->orderByDesc('version_number')
            ->get();
    }

    /**
     * Store a lecture version and update its source metadata.
     *
     * @param int $baigangId
     * @param array $data
     *
     * @return int
     */
    public function createVersion(int $baigangId, array $data): int
    {
        $maxVersion = DB::table('table_center_baigiang_versions')
            ->where('baigiang_id', $baigangId)
            ->max('version_number') ?? 0;

        DB::table('table_center_baigiang_versions')
            ->where('baigiang_id', $baigangId)
            ->update(['is_current' => false]);

        $versionId = DB::table('table_center_baigiang_versions')->insertGetId([
            'baigiang_id' => $baigangId,
            'version_number' => $maxVersion + 1,
            'file_path' => $data['file_path'] ?? null,
            'r2_key' => $data['r2_key'] ?? null,
            'url' => $data['url'] ?? null,
            'storage_type' => $data['storage_type'] ?? 'r2_protected',
            'file_name' => $data['file_name'] ?? null,
            'file_size_bytes' => $data['file_size_bytes'] ?? 0,
            'duration_seconds' => $data['duration_seconds'] ?? 0,
            'uploaded_by' => $data['uploaded_by'] ?? session('emailtrungtam'),
            'change_note' => $data['change_note'] ?? null,
            'is_current' => true,
            'created_at' => now(),
        ]);

        $updateData = [
            'file_path' => $data['file_path'] ?? null,
            'r2_key' => $data['r2_key'] ?? null,
            'url' => $data['url'] ?? null,
            'storage_type' => $data['storage_type'] ?? 'r2_protected',
            'duration_seconds' => $data['duration_seconds'] ?? 0,
            'updated_at' => now(),
        ];

        if ((int)$updateData['duration_seconds'] <= 0) {
            $updateData['is_active'] = 0;
        }

        if ('r2_protected' === ($data['storage_type'] ?? '')) {
            $updateData['hls_status'] = 'pending';
            $updateData['hls_master_path'] = null;
            $updateData['hls_error'] = null;
        }

        DB::table($this->table)->where('id', $baigangId)->update($updateData);

        if ('r2_protected' === ($data['storage_type'] ?? '')) {
            TranscodeVideoToHls::dispatch($baigangId);
        }

        return $versionId;
    }

    /**
     * Restore source metadata from a lecture version.
     *
     * @param int $baigangId
     * @param int $versionId
     *
     * @return void
     */
    public function setCurrentVersion(int $baigangId, int $versionId): void
    {
        DB::table('table_center_baigiang_versions')
            ->where('baigiang_id', $baigangId)
            ->update(['is_current' => false]);

        DB::table('table_center_baigiang_versions')
            ->where('id', $versionId)
            ->where('baigiang_id', $baigangId)
            ->update(['is_current' => true]);

        $ver = DB::table('table_center_baigiang_versions')->where('id', $versionId)->first();

        if ($ver) {
            $data = [
                'file_path' => $ver->file_path,
                'r2_key' => $ver->r2_key,
                'url' => $ver->url,
                'storage_type' => $ver->storage_type,
                'duration_seconds' => $ver->duration_seconds,
                'updated_at' => now(),
            ];

            if ((int)$ver->duration_seconds <= 0) {
                $data['is_active'] = 0;
            }

            DB::table($this->table)->where('id', $baigangId)->update($data);
        }
    }

    /**
     * Create a video version with freshly detected source metadata.
     *
     * @param int $id
     * @param Request $request
     *
     * @return int
     */
    public function createVersionWithUpload(int $id, Request $request): int
    {
        $this->videoDurationValidator->validateMetadata($request);
        $baigiang = $this->findById($id);

        if (!$baigiang) {
            throw new HttpResponseException(
                response()->json(['error' => 'Video not found'], 404)
            );
        }

        $data = [
            'loai' => 'video',
            'storage_type' => $request->input('storage_type', $baigiang->storage_type ?? 'r2_protected'),
            'url' => $request->input('url'),
            'duration_seconds' => $request->hasFile('file') ? 0 : (int)$request->input('duration_seconds', 0),
        ];

        $this->fileUpload($request, $data);
        $data = $this->videoDurationService->prepareForSave($data);

        $versionData = [
            'file_path' => $data['file_path'] ?? $baigiang->file_path,
            'r2_key' => $data['r2_key'] ?? $baigiang->r2_key ?? null,
            'url' => $request->hasFile('file')
                ? ($data['url'] ?? null)
                : ($data['url'] ?? $request->input('url') ?? $baigiang->url),
            'storage_type' => $data['storage_type'] ?? $baigiang->storage_type,
            'file_name' => $data['file_name'] ?? null,
            'file_size_bytes' => $request->hasFile('file') ? $request->file('file')->getSize() : 0,
            'duration_seconds' => (int)$data['duration_seconds'],
            'uploaded_by' => session('emailtrungtam'),
            'change_note' => $request->input('change_note', ''),
        ];

        return $this->createVersion($id, $versionData);
    }

    /**
     * Toggle lecture availability after checking its video duration.
     *
     * @param int $id
     *
     * @return void
     */
    public function toggleActive(int $id): void
    {
        $row = DB::table($this->table)->where('id', $id)->first();

        if ($row) {
            if (!$row->is_active && 'video' === $row->loai && (int)$row->duration_seconds <= 0) {
                throw ValidationException::withMessages([
                    'duration_seconds' => 'Video chưa có thời lượng. Vui lòng cập nhật thời lượng trước khi kích hoạt.',
                ]);
            }

            DB::table($this->table)->where('id', $id)->update([
                'is_active' => $row->is_active ? 0 : 1,
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Initiate a Google Drive resumable upload session.
     *
     * @param string $filename
     * @param int $fileSize
     * @param string $mimeType
     * @param string $subfolderName
     *
     * @throws RuntimeException
     *
     * @return string
     */
    public function initDriveResumableUpload(string $filename, int $fileSize, string $mimeType, string $subfolderName = 'BaiGiang'): string
    {
        try {
            return $this->cloudStorageService->initResumableUpload($filename, $fileSize, $mimeType, $subfolderName);
        } catch (Throwable $e) {
            throw new RuntimeException($e->getMessage());
        }
    }

    /**
     * Get Google Drive authorization status.
     *
     * @param string $redirectTo
     *
     * @return array
     */
    public function getGoogleDriveStatus(string $redirectTo = '/admincp/center/video-library'): array
    {
        return $this->cloudStorageService->getDriveAuthorizationStatus($redirectTo);
    }

    /**
     * Build Google Drive auth error payload.
     *
     * @param Throwable $throwable
     * @param string $redirectTo
     *
     * @return array|null
     */
    public function getGoogleDriveAuthErrorPayload(Throwable $throwable, string $redirectTo = '/admincp/center/video-library'): ?array
    {
        if (!$this->cloudStorageService->isDriveAuthorizationError($throwable->getMessage())) {
            return null;
        }

        $status = $this->cloudStorageService->getDriveAuthorizationStatus($redirectTo);

        return [
            'success' => false,
            'requires_auth' => !$status['authorized'] && $status['can_reauthorize'],
            'auth_url' => $status['can_reauthorize'] ? $status['auth_url'] : null,
            'message' => $status['authorized']
                ? 'Google Drive từ chối thao tác. Kiểm tra quyền truy cập thư mục, Drive API và hạn mức tài khoản.'
                : $status['message'],
        ];
    }

    /**
     * Relay a raw chunk to an active Drive resumable session.
     *
     * @param string $sessionUri
     * @param string $chunkData
     * @param int $chunkStart
     * @param int $totalSize
     * @param string $mimeType
     *
     * @throws RuntimeException
     *
     * @return array
     */
    public function relayDriveChunk(string $sessionUri, string $chunkData, int $chunkStart, int $totalSize, string $mimeType): array
    {
        try {
            return $this->cloudStorageService->relayChunk($sessionUri, $chunkData, $chunkStart, $totalSize, $mimeType);
        } catch (Throwable $e) {
            throw new RuntimeException($e->getMessage());
        }
    }

    /**
     * Save a newly uploaded Drive file as a baigiang record and return its ID.
     *
     * @param string $fileId
     * @param array $meta
     * @param Request|null $request
     *
     * @return int
     */
    public function saveDriveUpload(string $fileId, array $meta, ?Request $request = null): int
    {
        $data = [
            'ten' => $meta['ten'] ?? 'Video mới',
            'mo_ta' => $meta['mo_ta'] ?? null,
            'loai' => 'video',
            'url' => 'https://drive.google.com/file/d/' . $fileId . '/preview',
            'file_path' => $fileId,
            'storage_type' => 'google_drive',
            'duration_seconds' => (int)($meta['duration_seconds'] ?? 0),
            'monhoc_id' => $meta['monhoc_id'] ?? null,
            'is_active' => $meta['is_active'] ?? 1,
            'created_by' => $meta['created_by'] ?? session('emailtrungtam'),
            'tags' => $meta['tags'] ?? null,
        ];

        if (Schema::hasColumn($this->table, 'category_id')) {
            $data['category_id'] = $meta['category_id'] ?? null;
        }

        if (!empty($meta['thumbnail'])) {
            $data['thumbnail'] = $meta['thumbnail'];
        }

        if ($request?->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->storeThumbnail($request);
        }

        return $this->store($data);
    }

    /**
     * Read multipart or legacy raw Drive chunk data.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return string
     */
    public function getDriveChunkContent(Request $request): string
    {
        $request->validate([
            'chunk' => 'nullable|file|max:5120',
            'thumbnail' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        return $request->hasFile('chunk')
            ? (string)file_get_contents($request->file('chunk')->getRealPath())
            : $request->getContent();
    }

    /**
     * @param array $data
     *
     * @return void
     */
    public function clearScormMetadata(array &$data): void
    {
        $data['scorm_version'] = null;
        $data['scorm_entry_point'] = null;
        $data['scorm_package_url'] = null;
        $data['scorm_manifest_data'] = null;
    }

    /**
     * @param Request $request
     * @param array $data
     *
     * @throws RuntimeException
     *
     * @return void
     */
    public function fileUpload(Request $request, array &$data): void
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());
            $data['file_name'] = $file->getClientOriginalName();

            if (('scorm' === $data['loai'] || 'xapi' === $data['loai']) && 'zip' === $extension) {
                $this->handleScormPackageUpload($file->getRealPath(), $data);

                return;
            }

            $storageType = ($data['storage_type'] ?? null) ?: ($request->input('storage_type') ?: 'r2_protected');

            if ('video' === $data['loai'] && !in_array($storageType, ['r2_protected', 'google_drive', 'public'], true)) {
                throw ValidationException::withMessages([
                    'storage_type' => 'Phương thức lưu trữ video không hợp lệ. Vui lòng chọn lại phương thức upload.',
                ]);
            }

            if ('video' === $data['loai'] && empty($data['duration_seconds'])) {
                $detected = $this->detectDuration($file->getRealPath());

                if ($detected > 0) {
                    $data['duration_seconds'] = (int)round($detected);
                }
            }

            if ('video' === $data['loai'] && 'r2_protected' === $storageType) {
                $path = $file->store('protected_video', 'r2');
                $data['r2_key'] = $path;
                $data['file_path'] = $path;
                $data['storage_type'] = 'r2_protected';

                return;
            }

            if ('google_drive' === $storageType) {
                $this->cloudStorageService->setProvider('google_drive');
                $remotePath = 'baigiang/' . time() . '_' . $file->getClientOriginalName();

                try {
                    $result = $this->cloudStorageService->upload($file->getRealPath(), $remotePath, [
                        'subfolder_name' => 'BaiGiang',
                    ]);
                } catch (Throwable $e) {
                    Log::error('Google Drive upload exception: ' . $e->getMessage());
                    $result = ['ok' => false, 'error' => $e->getMessage(), 'provider' => 'google_drive'];
                }

                if (!empty($result['ok']) && 'google_drive' === $result['provider']) {
                    $data['file_path'] = $result['file_id'];
                    $data['url'] = 'https://drive.google.com/file/d/' . $result['file_id'] . '/preview';
                    $data['storage_type'] = 'google_drive';

                    return;
                }

                $errorMsg = $result['error'] ?? 'Upload thất bại (không rõ lý do)';
                Log::error('Google Drive upload failed: ' . $errorMsg);

                throw new RuntimeException($errorMsg);
            }

            $path = $file->store('center_baigiang', 'r2');
            $data['file_path'] = Storage::disk('r2')->url($path);
            $data['storage_type'] = 'public';
        }
    }

    /**
     * @param string $extractedDir
     *
     * @return array
     */
    public function parseScormManifest(string $extractedDir): array
    {
        $result = [
            'launch_file' => '',
            'scorm_version' => 'unknown',
            'manifest_data' => null,
        ];

        $subdirs = glob($extractedDir . '/*', GLOB_ONLYDIR);

        if (1 === count($subdirs) && !file_exists($extractedDir . '/imsmanifest.xml') && !file_exists($extractedDir . '/tincan.xml')) {
            $subFolder = $subdirs[0];
            $subResult = $this->parseScormManifest($subFolder);

            if (!empty($subResult['launch_file'])) {
                $subResult['launch_file'] = basename($subFolder) . '/' . $subResult['launch_file'];

                return $subResult;
            }
        }

        $manifestPath = $extractedDir . '/imsmanifest.xml';
        $tincanPath = $extractedDir . '/tincan.xml';

        if (file_exists($tincanPath)) {
            $result['scorm_version'] = 'xAPI';
            $xml = @simplexml_load_file($tincanPath);

            if (false !== $xml) {
                if (isset($xml->activities->activity->launch)) {
                    $result['launch_file'] = (string)$xml->activities->activity->launch;
                }

                if (isset($xml->activities->activity->name)) {
                    $result['manifest_data'] = [
                        'title' => (string)$xml->activities->activity->name,
                    ];
                }
            }

            if (empty($result['launch_file'])) {
                if (file_exists($extractedDir . '/story.html')) {
                    $result['launch_file'] = 'story.html';
                } elseif (file_exists($extractedDir . '/index_lms.html')) {
                    $result['launch_file'] = 'index_lms.html';
                } elseif (file_exists($extractedDir . '/index.html')) {
                    $result['launch_file'] = 'index.html';
                }
            }

            return $result;
        }

        if (!file_exists($manifestPath)) {
            if (file_exists($extractedDir . '/story.html')) {
                $result['launch_file'] = 'story.html';
            } elseif (file_exists($extractedDir . '/index_lms.html')) {
                $result['launch_file'] = 'index_lms.html';
            } elseif (file_exists($extractedDir . '/index.html')) {
                $result['launch_file'] = 'index.html';
            }

            return $result;
        }

        $xml = @simplexml_load_file($manifestPath);

        if (false === $xml) {
            return $result;
        }

        $namespaces = $xml->getNamespaces(true);
        $defaultNs = $namespaces[''] ?? null;
        $launchFile = '';

        if ($defaultNs) {
            $xml->registerXPathNamespace('imscp', $defaultNs);
            $resources = $xml->xpath('//imscp:resource');

            if (!empty($resources)) {
                $launchFile = (string)$resources[0]['href'];
            }

            $titleNodes = $xml->xpath('//imscp:organization/imscp:title');

            if (!empty($titleNodes)) {
                $result['manifest_data'] = [
                    'title' => (string)$titleNodes[0],
                ];
            }
        } elseif (isset($xml->resources->resource)) {
            $launchFile = (string)$xml->resources->resource['href'];

            if (isset($xml->organizations->organization->title)) {
                $result['manifest_data'] = [
                    'title' => (string)$xml->organizations->organization->title,
                ];
            }
        }

        $adlcpNs = $namespaces['adlcp'] ?? '';

        if (str_contains($adlcpNs, 'v1p3') || str_contains($adlcpNs, 'adlcp_v1p3')) {
            $result['scorm_version'] = '2004';
        } elseif (str_contains($adlcpNs, 'v1p2') || str_contains($adlcpNs, 'rootv1p2')) {
            $result['scorm_version'] = '1.2';
        } elseif ($defaultNs && str_contains($defaultNs, 'imscp')) {
            $result['scorm_version'] = '2004';
        }

        $result['launch_file'] = $launchFile;

        if (!$result['launch_file']) {
            if (file_exists($extractedDir . '/story.html')) {
                $result['launch_file'] = 'story.html';
            } elseif (file_exists($extractedDir . '/index_lms.html')) {
                $result['launch_file'] = 'index_lms.html';
            } elseif (file_exists($extractedDir . '/index.html')) {
                $result['launch_file'] = 'index.html';
            } elseif (file_exists($extractedDir . '/res/index.html')) {
                $result['launch_file'] = 'res/index.html';
            }
        }

        return $result;
    }

    /**
     * @param string $filePath
     *
     * @return float
     */
    public function detectDuration(string $filePath): float
    {
        $ffprobe = 'ffprobe';
        $cmd = sprintf(
            '%s -v quiet -show_entries format=duration -of csv=p=0 %s 2>&1',
            escapeshellcmd($ffprobe),
            escapeshellarg($filePath)
        );

        $output = trim(shell_exec($cmd) ?? '');
        $seconds = (float)$output;

        return $seconds > 0 ? $seconds : 0;
    }

    /**
     * Store a validated thumbnail without persisting an expiring URL.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function storeThumbnail(Request $request): string
    {
        $request->validate(['thumbnail' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120']);
        $path = $request->file('thumbnail')->store('center_thumbnails', 'r2');

        if (!$path) {
            throw ValidationException::withMessages(['thumbnail' => 'Không lưu được ảnh đại diện. Vui lòng thử lại.']);
        }

        return Storage::disk('r2')->url($path);
    }

    /**
     * Resolve current and legacy thumbnail references for private R2 buckets.
     *
     * @param string|null $thumbnail
     *
     * @return string|null
     */
    private function resolveThumbnailUrl(?string $thumbnail): ?string
    {
        $path = (string)parse_url((string)$thumbnail, PHP_URL_PATH);

        if (!preg_match('~(?:^|/)center_thumbnails/([a-zA-Z0-9._-]+)$~', $path, $matches)) {
            return $thumbnail;
        }

        $key = 'center_thumbnails/' . $matches[1];

        return 's3' === config('filesystems.disks.r2.driver')
            ? Storage::disk('r2')->temporaryUrl($key, now()->addHour())
            : Storage::disk('r2')->url($key);
    }

    /**
     * @param string $zipPath
     * @param array $data
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function handleScormPackageUpload(string $zipPath, array &$data): void
    {
        $tmpDir = sys_get_temp_dir() . '/scorm_' . time() . '_' . uniqid();
        $zip = $this->zipArchive;
        $zipOpened = false;

        File::makeDirectory($tmpDir, 0755, true, true);

        try {
            if (true !== $zip->open($zipPath)) {
                throw new RuntimeException('Không thể mở gói SCORM/xAPI đã tải lên.');
            }

            $zipOpened = true;

            $this->validateZipEntries($zip);

            if (!$zip->extractTo($tmpDir)) {
                throw new RuntimeException('Không thể giải nén gói SCORM/xAPI.');
            }

            $parsed = $this->parseScormManifest($tmpDir);
            $launchFile = $this->normalizeRelativePath($parsed['launch_file'] ?? '');

            if ('' === $launchFile) {
                throw new RuntimeException('Gói SCORM/xAPI không có entry point hợp lệ. Vui lòng kiểm tra lại file ZIP.');
            }

            $r2Prefix = 'scorm_packages/' . time() . '_' . uniqid();
            $this->uploadDirToR2($tmpDir, $r2Prefix);

            $data['scorm_version'] = $parsed['scorm_version'] ?? 'unknown';
            $data['scorm_entry_point'] = $launchFile;
            $data['scorm_manifest_data'] = !empty($parsed['manifest_data'])
                ? json_encode($parsed['manifest_data'])
                : null;
            $data['scorm_package_url'] = Storage::disk('r2')->url($r2Prefix);
            $data['file_path'] = Storage::disk('r2')->url($r2Prefix . '/' . $launchFile);
            $data['url'] = $data['file_path'];
            $data['storage_type'] = 'public';
        } finally {
            if ($zipOpened) {
                $zip->close();
            }

            File::deleteDirectory($tmpDir);
        }
    }

    /**
     * @param string $localDir
     * @param string $r2Prefix
     *
     * @return void
     */
    private function uploadDirToR2(string $localDir, string $r2Prefix): void
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('r2');
        $client = $disk->getClient();
        $bucket = config('filesystems.disks.r2.bucket');
        $destPath = 's3://' . $bucket . '/' . $r2Prefix;
        $manager = new Transfer($client, $localDir, $destPath, [
            'concurrency' => 20,
        ]);

        $manager->transfer();
    }

    /**
     * @param ZipArchive $zip
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function validateZipEntries(ZipArchive $zip): void
    {
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $entryName = $zip->getNameIndex($index);

            if (false === $entryName) {
                throw new RuntimeException('Gói SCORM/xAPI chứa entry không hợp lệ.');
            }

            $normalizedPath = $this->normalizeRelativePath($entryName);

            if ('' === $normalizedPath) {
                continue;
            }

            if ($this->isSymlinkEntry($zip, $index)) {
                throw new RuntimeException('Gói SCORM/xAPI chứa symbolic link không được hỗ trợ.');
            }
        }
    }

    /**
     * @param string $path
     *
     * @throws RuntimeException
     *
     * @return string
     */
    private function normalizeRelativePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = trim($path);

        if ('' === $path || '.' === $path) {
            return '';
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $path)) {
            throw new RuntimeException('Gói SCORM/xAPI chứa đường dẫn không hợp lệ.');
        }

        if (str_starts_with($path, '/') || preg_match('/^[A-Za-z]:\//', $path)) {
            throw new RuntimeException('Gói SCORM/xAPI chứa đường dẫn tuyệt đối không hợp lệ.');
        }

        $segments = [];

        foreach (explode('/', $path) as $segment) {
            if ('' === $segment || '.' === $segment) {
                continue;
            }

            if ('..' === $segment) {
                throw new RuntimeException('Gói SCORM/xAPI chứa đường dẫn vượt ra ngoài thư mục cho phép.');
            }

            $segments[] = $segment;
        }

        return implode('/', $segments);
    }

    /**
     * @param ZipArchive $zip
     * @param int $index
     *
     * @return bool
     */
    private function isSymlinkEntry(ZipArchive $zip, int $index): bool
    {
        $opsys = null;
        $attributes = null;

        if (!$zip->getExternalAttributesIndex($index, $opsys, $attributes)) {
            return false;
        }

        if (ZipArchive::OPSYS_UNIX !== $opsys) {
            return false;
        }

        $fileType = ($attributes >> 16) & 0xF000;

        return 0xA000 === $fileType;
    }
}

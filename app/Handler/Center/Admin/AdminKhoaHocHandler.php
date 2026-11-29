<?php

namespace App\Handler\Center\Admin;

use App\Repository\Center\Admin\AdminKhoaHocRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;

class AdminKhoaHocHandler
{
    public function __construct(
        private readonly AdminKhoaHocRepository $repository
    ) {
    }

    /**
     * Get data for course list view with filtering and status updates.
     *
     * @param array $filters
     *
     * @return array
     */
    public function indexData(array $filters): array
    {
        $this->repository->updateStatuses();

        $programId = $filters['program_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $status = $filters['trang_thai'] ?? null;
        $search = $filters['search'] ?? null;
        $search = null !== $search ? Str::squish((string)$search) : null;
        $search = '' !== $search ? $search : null;
        $filters['search'] = $search;

        $courses = $this->repository->getCourses($filters);
        $programs = $this->repository->getPrograms();
        $categories = $this->repository->getCategories();
        $programMap = $programs->pluck('ten', 'id')->toArray();

        foreach ($courses->items() as $c) {
            $ids = [];

            if (!empty($c->program_id)) {
                $parsed = json_decode($c->program_id, true);

                if (JSON_ERROR_NONE === json_last_error()) {
                    $items = is_array($parsed) ? $parsed : [$c->program_id];
                } else {
                    $items = [$c->program_id];
                }

                foreach ($items as $item) {
                    $ids[] = is_array($item) ? ($item['id'] ?? null) : $item;
                }

                $ids = array_filter($ids);
            }
            $names = [];

            foreach ($ids as $pid) {
                if (isset($programMap[$pid])) {
                    $names[] = $programMap[$pid];
                }
            }

            $c->program_names = $names;
        }

        return [
            'courses' => $courses,
            'overviewStats' => $this->repository->getOverviewStats(),
            'programs' => $programs,
            'categories' => $categories,
            'search' => $search,
            'activeFilters' => $this->buildActiveFilters($programId, $categoryId, $status, $search),
        ];
    }

    /**
     * Check if a course code exists.
     *
     * @param string $ma
     *
     * @return bool
     */
    public function checkMaKhoa(string $ma): bool
    {
        return $this->repository->existsMaKhoaHoc($ma);
    }

    /**
     * Store a new course.
     *
     * @param array $data
     * @param UploadedFile|null $thumbnailFile
     * @param UploadedFile|null $videoIntroFile
     * @param string $createdBy
     *
     * @return string
     */
    public function storeCourse(
        array $data,
        ?UploadedFile $thumbnailFile,
        ?UploadedFile $videoIntroFile,
        string $createdBy
    ): string {
        $thumbnail = null;

        if ($thumbnailFile) {
            $thumbnail = $this->uploadMediaFile($thumbnailFile, 'center_courses/thumbnails');
        } elseif (!empty($data['thumbnail_url'])) {
            $thumbnail = $data['thumbnail_url'];
        } else {
            $thumbnail = $this->getProgramFallbackThumbnail($data);
        }

        $videoIntro = null;

        if ($videoIntroFile) {
            $videoIntro = $this->uploadMediaFile($videoIntroFile, 'center_courses/videos');
        } elseif (!empty($data['video_intro_url'])) {
            $videoIntro = $data['video_intro_url'];
        } elseif (!empty($data['video_intro'])) {
            $videoIntro = $data['video_intro'];
        }

        $newStatus = 'sap_mo';

        if (!empty($data['ngay_bat_dau']) && !empty($data['ngay_ket_thuc'])) {
            $start = Carbon::parse($data['ngay_bat_dau']);
            $end = Carbon::parse($data['ngay_ket_thuc']);
            $now = Carbon::today();

            if ($now->gte($start) && $now->lte($end)) {
                $newStatus = 'dang_dien_ra';
            } elseif ($now->gt($end)) {
                $newStatus = 'da_ket_thuc';
            }
        }

        $programData = [];

        if (!empty($data['program_id']) && is_array($data['program_id'])) {
            foreach ($data['program_id'] as $pid) {
                $programData[] = [
                    'id' => $pid,
                    'start_date' => $data['program_start'][$pid] ?? null,
                    'end_date' => $data['program_end'][$pid] ?? null,
                ];
            }
        }

        $programIdJson = !empty($programData) ? json_encode($programData) : null;
        $maKhoaHoc = !empty($data['ma_khoa_hoc']) ? $data['ma_khoa_hoc'] : $this->generateUniqueMaKhoaHoc();

        $this->repository->insertCourse([
            'ma_khoa_hoc' => $maKhoaHoc,
            'ten' => $data['ten'],
            'mo_ta' => $data['mo_ta'] ?? null,
            'mo_ta_ngan' => $data['mo_ta_ngan'] ?? null,
            'thumbnail' => $thumbnail,
            'thumbnail_url' => $thumbnail,
            'video_intro' => $videoIntro,
            'video_intro_url' => $videoIntro,
            'category_id' => $data['category_id'] ?: null,
            'program_id' => $programIdJson,
            'hoc_phi' => $data['hoc_phi'] ?? 0,
            'trang_thai' => $newStatus,
            'ngay_bat_dau' => $data['ngay_bat_dau'] ?: null,
            'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?: null,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (string)$data['ten'];
    }

    /**
     * Get form data for course creation or editing.
     *
     * @return array
     */
    public function getFormData(): array
    {
        return $this->repository->getFormData();
    }

    /**
     * Get data for course detail view.
     *
     * @param int|string $id
     *
     * @return array|null
     */
    public function getShowData(int|string $id): ?array
    {
        return $this->repository->getShowData($id);
    }

    /**
     * Get course by ID.
     *
     * @param int|string $id
     *
     * @return object|null
     */
    public function getCourse(int|string $id): ?object
    {
        $course = $this->repository->findCourseById($id);

        if (!$course) {
            return null;
        }

        $currentThumbnail = $course->thumbnail ?? $course->thumbnail_url ?? null;
        $programThumbnail = $this->repository->getFirstProgramThumbnail(
            $this->extractProgramIds($course->program_id ?? null)
        );

        if (empty($currentThumbnail)) {
            $course->thumbnail_source = 'none';
        } elseif (!empty($programThumbnail) && trim((string)$currentThumbnail) === trim($programThumbnail)) {
            $course->thumbnail_source = 'program';
        } else {
            $course->thumbnail_source = 'course';
        }

        return $course;
    }

    /**
     * Update a course.
     *
     * @param int|string $id
     * @param array $data
     * @param UploadedFile|null $thumbnailFile
     * @param UploadedFile|null $videoIntroFile
     *
     * @return void
     */
    public function updateCourse(
        int|string $id,
        array $data,
        ?UploadedFile $thumbnailFile,
        ?UploadedFile $videoIntroFile = null
    ): void {
        $newStatus = 'sap_mo';

        if (!empty($data['ngay_bat_dau']) && !empty($data['ngay_ket_thuc'])) {
            $start = Carbon::parse($data['ngay_bat_dau']);
            $end = Carbon::parse($data['ngay_ket_thuc']);
            $now = Carbon::today();

            if ($now->gte($start) && $now->lte($end)) {
                $newStatus = 'dang_dien_ra';
            } elseif ($now->gt($end)) {
                $newStatus = 'da_ket_thuc';
            }
        }

        $programData = [];

        if (!empty($data['program_id']) && is_array($data['program_id'])) {
            foreach ($data['program_id'] as $pid) {
                $programData[] = [
                    'id' => $pid,
                    'start_date' => $data['program_start'][$pid] ?? null,
                    'end_date' => $data['program_end'][$pid] ?? null,
                ];
            }
        }

        $programIdJson = !empty($programData) ? json_encode($programData) : null;

        $updateData = [
            'ten' => $data['ten'],
            'mo_ta' => $data['mo_ta'] ?? null,
            'mo_ta_ngan' => $data['mo_ta_ngan'] ?? null,
            'category_id' => $data['category_id'] ?: null,
            'program_id' => $programIdJson,
            'hoc_phi' => $data['hoc_phi'] ?? 0,
            'trang_thai' => $newStatus,
            'ngay_bat_dau' => $data['ngay_bat_dau'] ?: null,
            'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?: null,
            'updated_at' => now(),
        ];

        if ($thumbnailFile) {
            $thumbPath = $this->uploadMediaFile($thumbnailFile, 'center_courses/thumbnails');
            $updateData['thumbnail'] = $thumbPath;
            $updateData['thumbnail_url'] = $thumbPath;
        } elseif (array_key_exists('thumbnail_url', $data)) {
            $updateData['thumbnail'] = $data['thumbnail_url'];
            $updateData['thumbnail_url'] = $data['thumbnail_url'];
        } else {
            $course = $this->repository->findCourseById($id);

            if ($course && empty($course->thumbnail) && empty($course->thumbnail_url)) {
                $fallbackThumbnail = $this->getProgramFallbackThumbnail($data);
                $updateData['thumbnail'] = $fallbackThumbnail;
                $updateData['thumbnail_url'] = $fallbackThumbnail;
            }
        }

        if ($videoIntroFile) {
            $videoPath = $this->uploadMediaFile($videoIntroFile, 'center_courses/videos');
            $updateData['video_intro'] = $videoPath;
            $updateData['video_intro_url'] = $videoPath;
        } elseif (array_key_exists('video_intro_url', $data)) {
            $updateData['video_intro'] = $data['video_intro_url'];
            $updateData['video_intro_url'] = $data['video_intro_url'];
        } elseif (array_key_exists('video_intro', $data)) {
            $updateData['video_intro'] = $data['video_intro'];
            $updateData['video_intro_url'] = $data['video_intro'];
        }

        $this->repository->updateCourse($id, $updateData);
    }

    /**
     * Delete a course.
     *
     * @param int|string $id
     *
     * @return void
     */
    public function destroyCourse(int|string $id): void
    {
        $this->repository->deleteCourse($id);
    }

    /**
     * Generate a unique course code via repository.
     *
     * @return string
     */
    public function generateUniqueMaKhoaHoc(): string
    {
        return $this->repository->generateUniqueMaKhoaHoc();
    }

    /**
     * Build active course filter badges.
     *
     * @param string|null $programId
     * @param string|null $categoryId
     * @param string|null $status
     * @param string|null $search
     *
     * @return array
     */
    private function buildActiveFilters(
        ?string $programId,
        ?string $categoryId,
        ?string $status,
        ?string $search
    ): array {
        $activeFilters = [];

        if (!empty($programId)) {
            $activeFilters[] = ['icon' => 'fa-book', 'text' => 'Chương trình'];
        }

        if (!empty($categoryId)) {
            $activeFilters[] = ['icon' => 'fa-tag', 'text' => 'Danh mục'];
        }

        if (!empty($status)) {
            $activeFilters[] = ['icon' => 'fa-info-circle', 'text' => 'Trạng thái'];
        }

        if (!empty($search)) {
            $activeFilters[] = [
                'icon' => 'fa-search',
                'text' => '"' . Str::limit($search, 15) . '"',
            ];
        }

        return $activeFilters;
    }

    /**
     * Resolve the first selected program thumbnail.
     *
     * @param array $data
     *
     * @return string|null
     */
    private function getProgramFallbackThumbnail(array $data): ?string
    {
        return $this->repository->getFirstProgramThumbnail(
            $this->extractProgramIds($data['program_id'] ?? null)
        );
    }

    /**
     * Extract linked program identifiers from scalar, array, or JSON values.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function extractProgramIds(mixed $value): array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (JSON_ERROR_NONE === json_last_error()) {
                $value = $decoded;
            }
        }

        $items = is_array($value) ? $value : [$value];

        return collect($items)
            ->map(static fn ($item) => is_array($item) ? ($item['id'] ?? null) : $item)
            ->filter(static fn ($programId): bool => is_numeric($programId) && (int)$programId > 0)
            ->values()
            ->all();
    }

    /**
     * Upload file to Cloudflare R2 if configured, otherwise fallback to local public storage.
     *
     * @param UploadedFile $file
     * @param string $folder
     *
     * @return string
     */
    private function uploadMediaFile(UploadedFile $file, string $folder): string
    {
        $r2Url = env('CLOUDFLARE_R2_URL') ?: config('filesystems.disks.r2.url');

        if (!empty($r2Url) && config('filesystems.disks.r2.key')) {
            try {
                $path = $file->store($folder, 'r2');

                if ($path) {
                    return rtrim($r2Url, '/') . '/' . ltrim($path, '/');
                }
            } catch (Throwable $e) {
            }
        }

        $path = $file->store($folder, 'public');

        return '/storage/' . $path;
    }
}

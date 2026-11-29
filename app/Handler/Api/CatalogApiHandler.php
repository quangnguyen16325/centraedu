<?php

namespace App\Handler\Api;

use App\Repository\Api\CatalogApiRepository;
use App\Repository\Api\MobileDiscoveryRepository;
use App\Services\Api\MobileClassSessionService;
use Illuminate\Http\Request;

class CatalogApiHandler
{
    public function __construct(
        private readonly CatalogApiRepository $repository,
        private readonly MobileDiscoveryRepository $discoveryRepository,
        private readonly MobileClassSessionService $mobileSessionService
    ) {
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function getCourses(Request $request): array
    {
        $courses = $this->repository->getPublicCourses($request);

        return [
            'items' => collect($courses->items())->map(function ($kh) {
                $thumbnailUrl = $this->resolveMediaUrl($kh->resolved_thumbnail ?? $kh->thumbnail ?? null);

                return [
                    'id' => $kh->id,
                    'name' => $kh->ten,
                    'short_desc' => $kh->mo_ta_ngan,
                    'thumbnail' => $thumbnailUrl,
                    'thumbnail_url' => $thumbnailUrl,
                    'level' => $kh->level,
                    'price' => (float)($kh->hoc_phi ?? 0),
                    'is_free' => !$kh->hoc_phi || 0 == $kh->hoc_phi,
                    'total_lessons' => $kh->so_bai_hoc,
                    'duration_hours' => $kh->thoi_luong_gio,
                    'instructor' => $kh->instructor_name,
                    'instructor_avatar' => $this->resolveMediaUrl($kh->instructor_avatar),
                    'rating' => (float)($kh->rating ?? 0),
                    'review_count' => (int)$kh->review_count,
                    'enrolled_count' => (int)($kh->enrolled_count ?? 0),
                ];
            })->values(),
            'pagination' => [
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
                'per_page' => $courses->perPage(),
                'total' => $courses->total(),
            ],
        ];
    }

    /**
     * Return public course details with per-class session counts.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getCourseDetail(int $id): ?array
    {
        $kh = $this->repository->getPublicCourseDetail($id);

        if (!$kh) {
            return null;
        }

        $classes = $this->discoveryRepository->courseClasses($id);
        $counts = $this->mobileSessionService->counts($classes->pluck('id')->all());
        $programs = $this->repository->getProgramsByCourseId($id);
        $reviews = $this->repository->getApprovedReviewsByCourseId($id);

        $avgRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;
        $thumbnailUrl = $this->resolveCourseThumbnail($kh, $programs);
        $videoIntroUrl = $this->resolveCourseVideoIntro($kh, $programs);

        return [
            'course' => [
                'id' => $kh->id,
                'name' => $kh->ten,
                'description' => $kh->mo_ta,
                'short_desc' => $kh->mo_ta_ngan,
                'thumbnail' => $thumbnailUrl,
                'thumbnail_url' => $thumbnailUrl,
                'video_intro' => $videoIntroUrl,
                'video_intro_url' => $videoIntroUrl,
                'video_url' => $videoIntroUrl,
                'preview_video' => $videoIntroUrl,
                'level' => $kh->level,
                'language' => $kh->language,
                'price' => (float)($kh->hoc_phi ?? 0),
                'is_free' => !$kh->hoc_phi || 0 == $kh->hoc_phi,
                'total_lessons' => $kh->so_bai_hoc,
                'curriculum_session_count' => array_sum(array_column($counts, 'curriculum_session_count')),
                'scheduled_session_count' => array_sum(array_column($counts, 'scheduled_session_count')),
                'session_count_scope' => 'public_classes',
                'duration_hours' => $kh->thoi_luong_gio,
                'what_learn' => $kh->what_learn,
                'requirements' => $kh->requirements,
                'target_audience' => $kh->target_audience,
                'instructor' => $kh->instructor_name,
                'instructor_avatar' => $this->resolveMediaUrl($kh->instructor_avatar),
                'instructor_bio' => $kh->instructor_bio,
                'rating' => $avgRating,
                'review_count' => $reviews->count(),
                'enrolled_count' => (int)($kh->enrolled_count ?? 0),
            ],
            'classes' => $classes->map(fn (object $class): array => [
                'id' => (int)$class->id,
                'name' => $class->name,
                'curriculum_session_count' => $counts[$class->id]['curriculum_session_count'],
                'scheduled_session_count' => $counts[$class->id]['scheduled_session_count'],
            ])->values(),
            'programs' => $programs->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->ten,
                'thumbnail' => $this->resolveMediaUrl($p->thumbnail ?? null),
                'video_intro_url' => $this->resolveMediaUrl($p->video_intro_url ?? null),
            ])->values(),
            'reviews' => $reviews->take(10)->map(fn ($r) => [
                'reviewer' => $r->reviewer_name ?? 'Học viên',
                'rating' => $r->rating,
                'comment' => $r->comment,
                'date' => $r->created_at,
            ])->values(),
        ];
    }

    private function resolveCourseThumbnail(object $kh, mixed $programs = null): ?string
    {
        $thumb = $kh->resolved_thumbnail ?? $kh->thumbnail ?? null;

        if (empty($thumb) && $programs) {
            foreach ($programs as $p) {
                if (!empty($p->thumbnail)) {
                    $thumb = $p->thumbnail;
                    break;
                }
            }
        }

        return $this->resolveMediaUrl($thumb);
    }

    private function resolveCourseVideoIntro(object $kh, mixed $programs = null): ?string
    {
        $video = $kh->resolved_video_intro ?? $kh->video_intro_url ?? $kh->video_intro ?? null;

        if (empty($video) && $programs) {
            foreach ($programs as $p) {
                if (!empty($p->video_intro_url)) {
                    $video = $p->video_intro_url;
                    break;
                }
            }
        }

        return $this->resolveMediaUrl($video);
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $target = trim($path);

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return $target;
        }

        $normalized = ltrim($target, '/');
        $r2Url = env('CLOUDFLARE_R2_URL') ?: config('filesystems.disks.r2.url');

        if (!empty($r2Url)) {
            if (str_starts_with($normalized, 'storage/')) {
                $normalized = substr($normalized, 8);
            }

            return rtrim($r2Url, '/') . '/' . ltrim($normalized, '/');
        }

        if (str_starts_with($normalized, 'center_classes/') || str_starts_with($normalized, 'center_programs/') || str_starts_with($normalized, 'uploads/') || str_starts_with($normalized, 'avatars/')) {
            return url('storage/' . $normalized);
        }

        return url($normalized);
    }
}

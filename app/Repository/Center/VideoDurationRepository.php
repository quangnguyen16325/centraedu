<?php

namespace App\Repository\Center;

use App\Constants\HocVienLearningContentConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VideoDurationRepository
{
    /**
     * Read active class-owned video references for setup validation.
     *
     * @param int $classId
     *
     * @return array
     */
    public function classLessonComponents(int $classId): array
    {
        return DB::table('table_center_lesson_contents')
            ->where('center_lhp_id', $classId)
            ->where('is_active', 1)
            ->whereIn('content_type', ['video', 'bg'])
            ->get(['content_type AS type', 'baigiang_id AS sourceId', 'title AS name', 'duration_seconds'])
            ->map(fn (object $lesson): array => (array)$lesson)->all();
    }

    /**
     * Read the configured playback policy for an existing class.
     *
     * @param int $classId
     *
     * @return string
     */
    public function completionMode(int $classId): string
    {
        $config = DB::table('table_center_lophocphan')->where('id', $classId)->value('cau_hinh_video');
        $decoded = json_decode($config ?? '', true) ?: [];

        return (string)($decoded['video_completion_mode'] ?? 'strict');
    }

    /**
     * Load source metadata for curriculum validation in one query.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function videosByIds(array $ids): Collection
    {
        return DB::table('table_center_baigiang')->whereIn('id', $ids)
            ->get(['id', 'ten', 'loai', 'url', 'file_path', 'duration_seconds'])->keyBy('id');
    }

    /**
     * Read one bounded page of source videos without duration.
     *
     * @param int $afterId
     * @param array $ids
     *
     * @return Collection
     */
    public function missingVideos(int $afterId, array $ids = []): Collection
    {
        return DB::table('table_center_baigiang')
            ->where('loai', 'video')
            ->where('id', '>', $afterId)
            ->where(fn ($query) => $query->whereNull('duration_seconds')->orWhere('duration_seconds', '<=', 0))
            ->when($ids, fn ($query) => $query->whereIn('id', $ids))
            ->orderBy('id')
            ->limit(HocVienLearningContentConstants::VIDEO_METADATA_BATCH_SIZE)
            ->get(['id', 'ten', 'url', 'duration_seconds']);
    }

    /**
     * Persist metadata only while the source and missing duration still match.
     *
     * @param object $video
     * @param int $seconds
     *
     * @return bool
     */
    public function fillMissingDuration(object $video, int $seconds): bool
    {
        return DB::table('table_center_baigiang')
            ->where('id', $video->id)
            ->where('url', $video->url)
            ->where('loai', 'video')
            ->where(fn ($query) => $query->whereNull('duration_seconds')->orWhere('duration_seconds', '<=', 0))
            ->update(['duration_seconds' => $seconds, 'updated_at' => now()]) > 0;
    }

    /**
     * Save browser metadata only for the matching current source.
     *
     * @param int $id
     * @param string $sourceUrl
     * @param int $seconds
     *
     * @return bool
     */
    public function saveDetectedDuration(int $id, string $sourceUrl, int $seconds): bool
    {
        return DB::table('table_center_baigiang')->where('id', $id)->where('loai', 'video')
            ->whereRaw("COALESCE(NULLIF(url, ''), file_path) = ?", [$sourceUrl])
            ->update(['duration_seconds' => $seconds, 'updated_at' => now()]) > 0;
    }
}

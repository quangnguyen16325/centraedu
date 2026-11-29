<?php

namespace App\Services\Center;

use App\Repository\Center\VideoDurationRepository;
use App\Repository\Center\CenterClassRepository;
use App\Services\YouTubeService;
use DateInterval;
use DateTimeImmutable;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Throwable;

class VideoDurationService
{
    public function __construct(
        private readonly VideoDurationRepository $repository,
        private readonly YouTubeService $youtubeService,
        private readonly CenterClassRepository $classRepository
    ) {
    }

    /**
     * Resolve and optionally save one bounded page of missing source durations.
     *
     * @param int $afterId
     * @param array $ids
     * @param bool $apply
     *
     * @return array
     */
    public function repairPage(int $afterId, array $ids, bool $apply): array
    {
        $videos = $this->repository->missingVideos($afterId, $ids);
        $videoIds = $videos->map(fn (object $video): ?string => $this->youtubeId((string)$video->url))
            ->filter()->unique()->values()->all();
        $metadata = empty($videoIds) ? [] : $this->youtubeService->getVideoDurations($videoIds);
        $rows = [];

        foreach ($videos as $video) {
            $youtubeId = $this->youtubeId((string)$video->url);
            $seconds = $this->parseDuration($metadata[$youtubeId]['duration'] ?? null);

            if (!$youtubeId) {
                $status = 'manual_review_non_youtube_source';
            } elseif ($seconds <= 0) {
                $status = $metadata[$youtubeId]['error'] ?? 'duration_unavailable';
            } elseif (!$apply) {
                $status = 'ready';
            } else {
                $status = $this->repository->fillMissingDuration($video, $seconds) ? 'updated' : 'source_changed_or_already_updated';
            }

            $rows[] = [
                'lecture_id' => (int)$video->id,
                'title' => (string)$video->ten,
                'seconds' => $seconds,
                'status' => $status,
            ];
        }

        return ['rows' => $rows, 'last_id' => (int)($videos->last()->id ?? $afterId)];
    }

    /**
     * Keep unresolved videos as drafts and invalidate metadata after source changes.
     *
     * @param array $data
     * @param object|null $previous
     * @param string|null $verifiedUrl
     * @param bool $uploadedFile
     *
     * @return array
     */
    public function prepareForSave(array $data, ?object $previous = null, ?string $verifiedUrl = null, bool $uploadedFile = false): array
    {
        if ('video' !== ($data['loai'] ?? '')) {
            return $data;
        }

        $url = trim((string)($data['url'] ?? ''));
        $sourceChanged = null !== $previous && $url !== trim((string)($previous->url ?? ''));

        if ($sourceChanged && !$uploadedFile && ('' === $url || $verifiedUrl !== $url)) {
            $data['duration_seconds'] = 0;
        }

        if ((int)($data['duration_seconds'] ?? 0) <= 0) {
            $videoId = $this->youtubeId($url);

            if ($videoId) {
                $metadata = $this->youtubeService->getVideoDurations([$videoId]);
                $data['duration_seconds'] = $this->parseDuration($metadata[$videoId]['duration'] ?? null);
            }
        }

        if ((int)($data['duration_seconds'] ?? 0) <= 0 && '' === $url) {
            $data['is_active'] = 0;
        }

        return $data;
    }

    /**
     * Store detected metadata without accepting a stale source.
     *
     * @param int $id
     * @param array $data
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function saveDetectedDuration(int $id, array $data): void
    {
        if (!$this->repository->saveDetectedDuration($id, $data['source_url'], (int)$data['duration_seconds'])) {
            throw ValidationException::withMessages([
                'source_url' => 'Nguồn video đã thay đổi. Vui lòng tải lại trang và đọc lại thời lượng.',
            ]);
        }
    }

    /**
     * Validate proposed class components before saving a curriculum.
     *
     * @param int $classId
     * @param array $components
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateClassComponents(int $classId, array $components): void
    {
        if ('strict' !== $this->repository->completionMode($classId)) {
            return;
        }

        $this->validateComponents($components);
    }

    /**
     * Validate source videos including drafts hidden from the learner curriculum.
     *
     * @param array $programIds
     * @param int|null $classId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateConfiguration(array $programIds, ?int $classId): void
    {
        $programIds = array_values(array_unique(array_map('intval', $programIds)));
        sort($programIds);
        $snapshot = $classId ? $this->classRepository->getClassCurriculumSnapshot($classId) : null;
        $currentIds = array_map('intval', $snapshot['program_ids'] ?? []);
        sort($currentIds);

        if (null !== $snapshot && $currentIds === $programIds) {
            $sessions = collect($snapshot['subjects'] ?? [])->flatMap(fn (array $subject): array => $subject['sessions'] ?? []);
        } else {
            $sessions = $this->classRepository->getProgramSessionDefinitions($programIds)
                ->flatMap(fn (object $subject): array => json_decode($subject->sessions_json ?? '[]', true) ?: []);
        }

        $components = $sessions->flatMap(fn (array $session): array => $session['comps'] ?? $session['items'] ?? [])->all();

        if ($classId) {
            $components = array_merge($components, $this->repository->classLessonComponents($classId));
        }

        $this->validateComponents($components, 'vd_video_completion_mode');
    }

    /**
     * Validate authoritative durations for curriculum components.
     *
     * @param array $components
     * @param string $field
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateComponents(array $components, string $field = 'subjects'): void
    {
        $components = collect($components)->filter(fn (mixed $value): bool => is_array($value))->map(function (array $component): array {
            $component['sourceId'] = $component['sourceId'] ?? $component['source_id'] ?? null;

            return $component;
        })->all();
        $lectures = $this->repository->videosByIds(collect($components)->pluck('sourceId')->filter()->unique()->all());
        $lessons = collect();

        foreach ($components as $component) {
            $lecture = $lectures->get($component['sourceId'] ?? null);
            $type = $lecture->loai ?? ($component['type'] ?? '');

            if (!in_array($type, ['video', 'bg'], true)) {
                continue;
            }

            $changed = !empty($component['class_edit'])
                && !in_array($component['cloudUrl'] ?? '', [$lecture->url ?? '', $lecture->file_path ?? ''], true);
            $durationSeconds = empty($component['sourceId'])
                ? (int)($component['duration_seconds'] ?? 0)
                : (int)($lecture->duration_seconds ?? 0);
            $lessons->push((object)[
                'id' => $component['sourceId'] ?? 0,
                'baigiang_id' => $lecture->id ?? null,
                'title' => $lecture->ten ?? ($component['name'] ?? 'Video'),
                'content_type' => 'video',
                'duration_seconds' => $changed ? 0 : $durationSeconds,
            ]);
        }

        $this->validateStrictCurriculum(collect([(object)['lessons' => $lessons]]), $field);
    }

    /**
     * Reject strict playback curricula whose videos have no usable duration.
     *
     * @param Collection $curriculum
     * @param string $field
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateStrictCurriculum(Collection $curriculum, string $field = 'vd_video_completion_mode'): void
    {
        $missing = $curriculum->flatMap(fn (object $chapter): Collection => collect($chapter->lessons ?? []))
            ->filter(fn (object $lesson): bool => 'video' === ($lesson->content_type ?? '') && (int)($lesson->duration_seconds ?? 0) <= 0)
            ->map(fn (object $lesson): string => '#' . ($lesson->baigiang_id ?? $lesson->id ?? 0) . ' ' . $lesson->title)
            ->unique()->values();

        if ($missing->isNotEmpty()) {
            throw ValidationException::withMessages([
                $field => 'Chưa thể bắt buộc xem video. Các bài chưa có thời lượng: ' . $missing->take(10)->implode(', ')
                    . ($missing->count() > 10 ? ' (và ' . ($missing->count() - 10) . ' bài khác)' : '')
                    . '. Vui lòng cập nhật thời lượng trong thư viện video trước.',
            ]);
        }
    }

    /**
     * Extract an identifier from a supported YouTube URL.
     *
     * @param string $url
     *
     * @return string|null
     */
    public function youtubeId(string $url): ?string
    {
        $parts = parse_url(trim($url));
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if ('youtu.be' === $host || 'www.youtu.be' === $host) {
            $id = trim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = $query['v'] ?? '';

            if (preg_match('~^/(?:embed|shorts|live)/([a-zA-Z0-9_-]{11})(?:/|$)~', $path, $matches)) {
                $id = $matches[1];
            }
        } else {
            return null;
        }

        return is_string($id) && preg_match('/^[a-zA-Z0-9_-]{11}$/', $id) ? $id : null;
    }

    /**
     * Convert finite provider metadata into seconds.
     *
     * @param string|null $duration
     *
     * @return int
     */
    private function parseDuration(?string $duration): int
    {
        if (!$duration) {
            return 0;
        }

        try {
            $start = new DateTimeImmutable('@0');

            return max(0, $start->add(new DateInterval($duration))->getTimestamp());
        } catch (Throwable) {
            return 0;
        }
    }
}

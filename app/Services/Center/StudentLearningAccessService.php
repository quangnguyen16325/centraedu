<?php

namespace App\Services\Center;

use Illuminate\Support\Collection;
use App\Constants\HocVienLearningContentConstants;

class StudentLearningAccessService
{
    /**
     * Separate unavailable content from completion and chapter prerequisites.
     *
     * @param object $lesson
     *
     * @return array
     */
    public function progressPolicy(object $lesson): array
    {
        $type = strtolower((string)($lesson->content_type ?? ''));
        $sources = [$lesson->content_url ?? null, $lesson->url ?? null, $lesson->file_path ?? null, $lesson->bg_url ?? null, $lesson->bg_file_path ?? null, $lesson->r2_key ?? null];
        $missingAudio = 'audio' === $type && empty(array_filter($sources, fn (mixed $source): bool => '' !== trim((string)$source)));
        $countable = empty($lesson->is_program_exam) && !$missingAudio;

        return [
            'counts_toward_progress' => $countable,
            'required_for_unlock' => $countable,
            'unlock_exclusion_reason' => $missingAudio ? 'missing_file' : null,
            'missing_required_source' => empty($lesson->is_program_exam) && $missingAudio,
        ];
    }

    /**
     * Resolve the class learning and playback rules used by web and mobile.
     *
     * @param object $class
     *
     * @return array
     */
    public function rules(object $class): array
    {
        $config = json_decode($class->cau_hinh_video ?? '', true) ?: [];
        $strict = 'strict' === strtolower(trim((string)($config['video_completion_mode'] ?? 'strict')));

        return [
            'learning_flow' => !empty($config['completion_rules_enabled']) && 'sequential' === strtolower(trim((string)($config['learning_flow'] ?? ''))) ? 'sequential' : 'free_flow',
            'video_completion_mode' => $strict ? 'strict' : 'manual',
            'can_seek' => !$strict,
            'playback_rates' => $strict ? [1] : null,
            'checkpoint_interval_seconds' => 15,
            'completion_watch_ratio' => HocVienLearningContentConstants::PLAYBACK_COMPLETION_RATIO,
        ];
    }

    /**
     * Apply chapter-level sequential access and completion rules to mobile items.
     *
     * @param Collection $items
     * @param array $rules
     *
     * @return Collection
     */
    public function apply(Collection $items, array $rules): Collection
    {
        $previousCompleted = true;
        $result = collect();

        foreach ($items->groupBy('chapter.key') as $group) {
            $locked = 'sequential' === $rules['learning_flow'] && !$previousCompleted;

            foreach ($group as $item) {
                $assessment = 'assessment' === $item['category'];
                $strictVideo = in_array($item['renderer'], ['video', 'youtube', 'hls'], true) && 'strict' === $rules['video_completion_mode'];
                $itemLocked = $locked && !$item['is_program_exam'];
                $unsupported = in_array($item['renderer'], ['scorm', 'xapi'], true);
                $item['can_open'] = !$itemLocked && ('hls' !== $item['renderer'] || 'ready' === $item['file_status']);
                $item['is_locked'] = $itemLocked;
                $item['lock_reason'] = $itemLocked ? 'previous_chapter_incomplete' : null;
                $item['completion_mode'] = $unsupported ? 'not_supported' : ($assessment ? 'assessment' : ($strictVideo ? 'playback' : 'manual'));
                $item['can_complete_manually'] = !$itemLocked && !$unsupported && 'ready' === $item['file_status'] && $item['counts_toward_progress'] && !$assessment && !$strictVideo;
                $item['can_uncomplete'] = $item['can_complete_manually'];
                $item['unlock_condition'] = 'sequential' === $rules['learning_flow'] && !$item['is_program_exam'] ? 'previous_chapters_completed' : null;
                $item['required_for_unlock'] = $item['required_for_unlock'] ?? ($item['counts_toward_progress'] && 'scorm' !== $item['renderer']);
                $item['playback_rules'] = in_array($item['renderer'], ['video', 'youtube', 'audio', 'hls'], true) ? $rules : null;

                if ($itemLocked || ('hls' === $item['renderer'] && 'ready' !== $item['file_status'])) {
                    $item['can_download'] = false;
                    unset($item['study_payload']);

                    foreach (['preview_url', 'download_url', 'content_url', 'file_url', 'url_expires_at'] as $field) {
                        $item[$field] = null;
                    }
                }

                $result->push($item);
            }

            $previousCompleted = $previousCompleted && $group->filter(fn (array $item): bool => $item['required_for_unlock'] ?? ($item['counts_toward_progress'] && 'scorm' !== $item['renderer']))
                ->every(fn (array $item): bool => $item['is_completed']);
        }

        return $result;
    }
}

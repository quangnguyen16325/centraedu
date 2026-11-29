<?php

namespace App\Services\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassSessionRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CenterClassProgramScheduleService
{
    /**
     * Create the read-only program schedule projection.
     *
     * @param CenterClassRepository $classRepository
     * @param CenterClassSessionRepository $sessionRepository
     *
     * @return void
     */
    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassSessionRepository $sessionRepository
    ) {
    }

    /**
     * Project class sessions onto curriculum dates without persisting an override.
     *
     * @param int $classId
     * @param Collection|null $sessions
     * @param array $previewParams
     *
     * @return array
     */
    public function getDisplay(int $classId, ?Collection $sessions = null, array $previewParams = []): array
    {
        $curriculum = $this->classRepository->getClassCurriculumSnapshot($classId) ?? [];
        $programIds = $curriculum['program_ids'] ?? [];
        $programs = $this->classRepository->getCurriculumPrograms($programIds);
        $assignments = collect($curriculum['subjects'] ?? [])->sortBy('sort_order')->values();
        $subjects = $this->classRepository->getCurriculumSubjects($assignments->pluck('subject_id')->all());
        $sessions ??= $this->sessionRepository->getCombinedSessionsForClass($classId);
        $groups = [];

        foreach ($programIds as $programId) {
            foreach ($assignments->where('program_id', $programId) as $assignment) {
                $subjectId = (int)$assignment['subject_id'];

                if (!$subjects->has($subjectId)) {
                    continue;
                }

                $curriculumSessions = $assignment['sessions'] ?? [];

                if (!is_array($curriculumSessions) || !$curriculumSessions) {
                    $curriculumSessions = [['title' => 'Bài học 1', 'comps' => []]];
                }

                foreach ($curriculumSessions as $index => $session) {
                    $groups[] = [
                        'key' => $programId . ':' . $subjectId . ':' . $index,
                        'program_name' => $programs->get($programId)->ten ?? '',
                        'subject_name' => $subjects->get($subjectId)->ten_monhoc ?? '',
                        'title' => trim((string)($session['title'] ?? '')) ?: 'Bài học ' . ($index + 1),
                        'contents' => collect($session['comps'] ?? $session['items'] ?? [])
                            ->filter(fn ($item): bool => is_array($item))
                            ->map(fn (array $item, int $itemIndex): array => [
                                'source_index' => $itemIndex,
                            ] + $this->presentContent($item))
                            ->values()
                            ->all(),
                    ];
                }
            }
        }

        $class = $this->classRepository->findClassProgramContext($classId);
        $onlineConfig = json_decode((string)($class->cau_hinh_truc_tuyen ?? ''), true) ?: [];

        $classStartDate = $previewParams['ngay_bat_dau'] ?? $class->ngay_bat_dau ?? null;
        $classEndDate = $previewParams['ngay_ket_thuc'] ?? $class->ngay_ket_thuc ?? null;
        $scheduleDays = $previewParams['tt_lich_thu'] ?? $this->resolveConfiguredScheduleDays($onlineConfig, $class->lich_hoc ?? null);

        $display = $this->project(
            $groups,
            $sessions,
            $classStartDate,
            $classEndDate,
            $onlineConfig['effective_date'] ?? null,
            $scheduleDays
        );
        $display['program_session_count'] = $this->classRepository->getProgramSessionDefinitions($programIds)
            ->sum(function (object $definition): int {
                $sessions = json_decode((string)$definition->sessions_json, true);

                return is_array($sessions) ? count($sessions) : 0;
            });

        return $display;
    }

    /**
     * Associate each curriculum content with a date from the class start and schedule.
     *
     * @param array $groups
     * @param Collection $sessions
     * @param string|null $classStartDate
     * @param string|null $classEndDate
     * @param string|null $onlineEffectiveDate
     * @param array $scheduleDays
     *
     * @return array
     */
    public function project(
        array $groups,
        Collection $sessions,
        ?string $classStartDate = null,
        ?string $classEndDate = null,
        ?string $onlineEffectiveDate = null,
        array $scheduleDays = []
    ): array {
        $onlineEffectiveDate = $onlineEffectiveDate
            ? Carbon::parse($onlineEffectiveDate)->format('Y-m-d')
            : null;
        $cancelledStatuses = [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ];
        $scheduledSessions = $sessions->filter(fn (object $session): bool => !in_array(
            $session->trang_thai,
            $cancelledStatuses,
            true
        ));
        $onlineSessions = $scheduledSessions->filter(fn (object $session): bool => CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
            && (!$onlineEffectiveDate || Carbon::parse($session->ngay_hoc)->format('Y-m-d') >= $onlineEffectiveDate));
        $online = $onlineSessions->sortBy([
            ['ngay_hoc', 'asc'],
            ['gio_bat_dau', 'asc'],
            ['id', 'asc'],
        ])->values()->map(fn (object $session): array => [
            'id' => (int)$session->id,
            'is_manual' => CenterClassScheduleConstants::SOURCE_MANUAL === ($session->schedule_source ?? null),
            'is_extra' => !empty($session->is_bu) || str_contains((string)($session->ghi_chu ?? ''), '[is_bu]'),
            'can_edit' => empty($session->actual_start_at)
                && !in_array($session->trang_thai, CenterClassSessionConstants::IMMUTABLE_SESSION_STATUSES, true)
                && Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau)->gt(Carbon::now()),
            'can_delete' => empty($session->actual_start_at)
                && !in_array($session->trang_thai, CenterClassSessionConstants::IMMUTABLE_SESSION_STATUSES, true)
                && Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau)->gt(Carbon::now()),
            'status_note' => $this->sessionStatusNote($session),
            'date' => Carbon::parse($session->ngay_hoc)->format('Y-m-d'),
            'date_label' => Carbon::parse($session->ngay_hoc)->format('d/m/Y'),
            'short_date_label' => Carbon::parse($session->ngay_hoc)->format('d/m'),
            'start_time' => substr((string)$session->gio_bat_dau, 0, 5),
            'end_time' => substr((string)$session->gio_ket_thuc, 0, 5),
            'meeting_url' => (string)($session->meeting_url ?? ''),
            'meeting_platform' => (string)($session->meeting_platform ?? ''),
            'email_gv' => (string)($session->email_gv ?? ''),
            'noi_dung' => (string)($session->noi_dung_giang ?? ''),
            'display_name' => $this->onlineSessionName((string)($session->noi_dung_giang ?? '')),
            'time_label' => substr((string)$session->gio_bat_dau, 0, 5) . '–'
                . substr((string)$session->gio_ket_thuc, 0, 5),
            'label' => Carbon::parse($session->ngay_hoc)->format('d/m/Y') . ' · '
                . substr((string)$session->gio_bat_dau, 0, 5) . '–'
                . substr((string)$session->gio_ket_thuc, 0, 5),
        ]);

        $groupCount = count($groups);
        $calculatedDates = $this->calculateScheduleDates($classStartDate, $classEndDate, $scheduleDays, $groupCount);

        $assignedOnlineIds = [];
        $byKey = [];
        $byKeySessions = [];

        foreach ($groups as $index => &$group) {
            $lessonNumber = $index + 1;
            $title = trim((string)($group['title'] ?? '')) ?: 'Bài học ' . $lessonNumber;
            $cleanTitle = preg_replace('/^(?:Buổi|Bài)\s*\d+[\s:–-]*/ui', '', $title);
            $cleanTitle = trim($cleanTitle) ?: $title;

            $group['lesson_number'] = $lessonNumber;
            $group['display_title'] = "Buổi {$lessonNumber} – Bài {$lessonNumber}: {$cleanTitle}";

            $matchedOnline = $online->get($index);
            $onlineDate = $matchedOnline['date'] ?? $calculatedDates[$index] ?? null;

            if ($matchedOnline) {
                $assignedOnlineIds[$matchedOnline['id']] = true;
            }

            $prepDate = null;

            if ($onlineDate) {
                if (0 === $index) {
                    $prepDate = Carbon::parse($onlineDate)->subDay()->format('Y-m-d');
                } else {
                    $prevOnlineDate = $groups[$index - 1]['online_date'] ?? null;

                    if ($prevOnlineDate) {
                        $candidate = Carbon::parse($prevOnlineDate)->addDay()->format('Y-m-d');
                        $prepDate = $candidate < $onlineDate ? $candidate : Carbon::parse($onlineDate)->subDay()->format('Y-m-d');
                    } else {
                        $prepDate = Carbon::parse($onlineDate)->subDay()->format('Y-m-d');
                    }
                }
            }

            $hwDate = $onlineDate;

            $group['online_date'] = $onlineDate;
            $group['online_date_label'] = $onlineDate ? Carbon::parse($onlineDate)->format('d/m') : null;
            $group['prep_date'] = $prepDate;
            $group['prep_date_label'] = $prepDate ? Carbon::parse($prepDate)->format('d/m') : null;
            $group['hw_date'] = $hwDate;
            $group['hw_date_label'] = $hwDate ? Carbon::parse($hwDate)->format('d/m') : null;

            $group['schedule_date'] = $onlineDate;
            $group['schedule_date_label'] = $onlineDate ? Carbon::parse($onlineDate)->format('d/m/Y') : null;

            $prepItems = [];
            $hwItems = [];

            foreach ($group['contents'] as $content) {
                $type = strtolower((string)($content['type'] ?? ''));

                if (in_array($type, ['hw', 'homework', 'exam', 'center_exam', 'homework_template'], true)) {
                    $hwItems[] = $content;
                } elseif (!in_array($type, ['live', 'live_class'], true)) {
                    $prepItems[] = $content;
                }
            }

            $group['prep_items'] = $prepItems;
            $group['hw_items'] = $hwItems;

            $group['online_session'] = $matchedOnline;
            $group['online_sessions'] = $matchedOnline ? [$matchedOnline] : [];
            $byKey[$group['key']] = $matchedOnline;
            $byKeySessions[$group['key']] = $group['online_sessions'];
        }

        unset($group);

        $extraSessions = $online->reject(fn (array $session): bool => isset($assignedOnlineIds[$session['id']]))->values()->all();

        return [
            'groups' => $groups,
            'by_key' => $byKey,
            'by_key_sessions' => $byKeySessions,
            'extra_sessions' => $extraSessions,
            'online_count' => $online->count(),
            'class_session_count' => count($groups),
        ];
    }

    /**
     * Match content icons and colors to the curriculum editor.
     *
     * @param array $item
     *
     * @return array
     */
    private function presentContent(array $item): array
    {
        $type = strtolower((string)($item['type'] ?? $item['content_type'] ?? 'doc'));
        [$icon, $color] = match ($type) {
            'video' => ['fa-video-camera', '#2563eb'],
            'audio' => ['fa-volume-up', '#db2777'],
            'pdf' => ['fa-file-pdf-o', '#ef4444'],
            'ppt', 'slide_ppt' => ['fa-file-powerpoint-o', '#d97706'],
            'youtube' => ['fa-youtube-play', '#dc2626'],
            'drive' => ['fa-google', '#2563eb'],
            'flashcard' => ['fa-clone', '#059669'],
            'dialogue' => ['fa-comments', '#d97706'],
            'vocabulary' => ['fa-font', '#7c3aed'],
            'scorm' => ['fa-cube', '#059669'],
            'xapi' => ['fa-link', '#d97706'],
            'homework_template' => ['fa-bars', '#475569'],
            'speaking_prompt' => ['fa-microphone', '#059669'],
            'ai_prompt' => ['fa-magic', '#2563eb'],
            'center_exam', 'exam' => ['fa-pencil-square-o', '#dc2626'],
            'hw' => ['fa-book', '#7c3aed'],
            default => ['fa-file-text-o', '#4338ca'],
        };

        return [
            'name' => (string)($item['name'] ?? $item['title'] ?? $item['ten'] ?? 'Nội dung học'),
            'type' => $type,
            'fingerprint' => hash('sha256', json_encode($item)),
            'icon' => $icon,
            'color' => $color,
        ];
    }

    /**
     * Resolve recurring weekdays from the online configuration or legacy schedule.
     *
     * @param array $onlineConfig
     * @param string|null $legacySchedule
     *
     * @return array
     */
    private function resolveConfiguredScheduleDays(array $onlineConfig, ?string $legacySchedule): array
    {
        $days = (array)($onlineConfig['lich_thu'] ?? []);

        if (empty($days) && $legacySchedule) {
            $legacy = json_decode($legacySchedule, true);
            $days = is_array($legacy) ? array_column($legacy, 'thu') : [];
        }

        return array_values(array_intersect(['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'], $days));
    }

    /**
     * Calculate lesson dates from the configured recurring weekdays.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @param array $scheduleDays
     * @param int $count
     *
     * @return array
     */
    private function calculateScheduleDates(?string $startDate, ?string $endDate, array $scheduleDays, int $count): array
    {
        if (!$startDate || empty($scheduleDays) || $count < 1) {
            return [];
        }

        $weekdayMap = ['T2' => 1, 'T3' => 2, 'T4' => 3, 'T5' => 4, 'T6' => 5, 'T7' => 6, 'CN' => 7];
        $allowedDays = array_values(array_filter(array_map(fn (string $day): ?int => $weekdayMap[$day] ?? null, $scheduleDays)));

        if (empty($allowedDays)) {
            return [];
        }
        $date = Carbon::parse($startDate)->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->startOfDay() : $date->copy()->addYear();
        $dates = [];

        while ($date->lte($end) && count($dates) < $count) {
            if (in_array($date->dayOfWeekIso, $allowedDays, true)) {
                $dates[] = $date->format('Y-m-d');
            }

            $date->addDay();
        }

        return $dates;
    }

    /**
     * Get the display name of an online session.
     *
     * @param string $name
     *
     * @return string
     */
    private function onlineSessionName(string $name): string
    {
        $name = trim($name);

        if (empty($name) || preg_match('/^Buổi học trực tuyến(?: cho .*)?$/u', $name)) {
            return 'Buổi học trực tuyến';
        }

        return $name;
    }

    /**
     * Resolve the time status note for a session.
     *
     * @param object $session
     *
     * @return string|null
     */
    private function sessionStatusNote(object $session): ?string
    {
        $now = Carbon::now();
        $start = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau);
        $endTime = $session->gio_ket_thuc ?: $session->gio_bat_dau;
        $end = Carbon::parse($session->ngay_hoc . ' ' . $endTime);

        if ($end->lte($now)) {
            return 'Đã qua giờ học';
        }

        return $start->lte($now) ? 'Đang diễn ra' : null;
    }
}

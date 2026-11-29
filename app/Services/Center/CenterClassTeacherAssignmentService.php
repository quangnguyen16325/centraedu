<?php

namespace App\Services\Center;

use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\CenterClassTeacherAssignmentRepository;
use App\Support\CenterClassScheduleCycle;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CenterClassTeacherAssignmentService
{
    public function __construct(
        private readonly CenterClassTeacherAssignmentRepository $repository
    ) {
    }

    /**
     * Validate teacher assignments against class schedules.
     *
     * @param array $data
     * @param int|null $excludeClassId
     * @param bool $allowScheduleConflicts
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validate(
        array $data,
        ?int $excludeClassId = null,
        bool $allowScheduleConflicts = false
    ): void {
        $teacherIds = $this->getTeacherIds($data);
        $proposedSlots = $this->buildSlots($data);

        if (empty($teacherIds)) {
            return;
        }

        $this->repository->transaction(function () use (
            $teacherIds,
            $proposedSlots,
            $excludeClassId,
            $allowScheduleConflicts
        ): void {
            $lockedTeachers = $this->repository->lockTeachers($teacherIds);

            if ($lockedTeachers->count() !== count($teacherIds)) {
                throw ValidationException::withMessages([
                    'gv_chinh_select' => 'Một hoặc nhiều giáo viên không còn tồn tại.',
                ]);
            }

            if ($allowScheduleConflicts || empty($proposedSlots)) {
                return;
            }

            $this->assertNoConflicts($teacherIds, $proposedSlots, $excludeClassId);
        });
    }

    /**
     * Get existing schedules for selected teachers.
     *
     * @param array $teacherIds
     * @param string $startDate
     * @param string $endDate
     * @param int|null $excludeClassId
     * @param array $proposedClassData
     *
     * @return array
     */
    public function getAvailability(
        array $teacherIds,
        string $startDate,
        string $endDate,
        ?int $excludeClassId = null,
        array $proposedClassData = []
    ): array {
        $teacherIds = $this->normalizeIds($teacherIds);
        $proposedSlots = $this->buildSlots($proposedClassData, $startDate, $endDate);
        $teachers = $this->repository->getTeachers($teacherIds);
        $classes = $this->repository->getClassesWithSchedules(
            $teacherIds,
            $startDate,
            $endDate,
            $excludeClassId
        );
        $sessions = $this->repository->getSessionsWithSchedules(
            $teacherIds,
            $startDate,
            $endDate,
            $excludeClassId
        );
        $availability = [];

        foreach ($sessions as $session) {
            $matchedTeacherIds = array_values(array_intersect(
                $teacherIds,
                $this->getTeacherIds((array)$session)
            ));
            $start = $this->time($session->start ?? null);
            $end = $this->time($session->end ?? null);

            if (empty($matchedTeacherIds) || null === $start || null === $end) {
                continue;
            }

            foreach ($matchedTeacherIds as $teacherId) {
                $availability[$teacherId][] = [
                    'class_id' => (int)$session->class_id,
                    'class_name' => (string)$session->class_name,
                    'date' => (string)$session->date,
                    'start' => $start,
                    'end' => $end,
                    'learning_mode' => (string)$session->learning_mode,
                    'is_conflict' => $this->hasConflict(
                        (string)$session->date,
                        $start,
                        $end,
                        $proposedSlots
                    ),
                ];
            }
        }

        foreach ($classes as $class) {
            $classTeacherIds = $this->getTeacherIds((array)$class);
            $matchedTeacherIds = array_values(array_intersect($teacherIds, $classTeacherIds));

            if (empty($matchedTeacherIds)) {
                continue;
            }

            $slots = $this->buildSlots((array)$class, $startDate, $endDate);

            foreach ($slots as $slot) {
                foreach ($matchedTeacherIds as $teacherId) {
                    $availability[$teacherId][] = [
                        'class_id' => (int)$class->id,
                        'class_name' => (string)$class->ten_lop,
                        'date' => $slot['date'],
                        'start' => $slot['start'],
                        'end' => $slot['end'],
                        'learning_mode' => $slot['learning_mode'],
                        'is_conflict' => $this->hasConflict(
                            $slot['date'],
                            $slot['start'],
                            $slot['end'],
                            $proposedSlots
                        ),
                    ];
                }
            }
        }

        foreach ($availability as &$slots) {
            $slots = collect($slots)
                ->unique(fn (array $slot): string => implode('|', [
                    $slot['class_id'],
                    $slot['date'],
                    $slot['start'],
                    $slot['end'],
                    $slot['learning_mode'],
                ]))
                ->values()
                ->all();
            usort($slots, fn (array $left, array $right): int => [
                $left['date'],
                $left['start'],
            ] <=> [
                $right['date'],
                $right['start'],
            ]);
        }

        return [
            'teachers' => $teachers->map(fn (object $teacher): array => [
                'id' => (int)$teacher->id,
                'name' => trim(
                    (string)$teacher->chucdanh . ' '
                    . (string)$teacher->hodem . ' '
                    . (string)$teacher->ten
                ),
                'email' => (string)$teacher->email,
                'schedules' => $availability[$teacher->id] ?? [],
            ])->values()->all(),
        ];
    }

    /**
     * Assert that no selected teacher has an overlapping schedule.
     *
     * @param array $teacherIds
     * @param array $proposedSlots
     * @param int|null $excludeClassId
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function assertNoConflicts(array $teacherIds, array $proposedSlots, ?int $excludeClassId): void
    {
        $now = Carbon::now();
        $proposedSlots = array_values(array_filter(
            $proposedSlots,
            fn (array $slot): bool => Carbon::parse($slot['date'] . ' ' . $slot['end'])->gt($now)
        ));

        if (empty($proposedSlots)) {
            return;
        }

        $dates = array_column($proposedSlots, 'date');
        $teacherNames = $this->repository->getTeachers($teacherIds);
        $classes = $this->repository->getClassesWithSchedules(
            $teacherIds,
            min($dates),
            max($dates),
            $excludeClassId
        );
        $sessions = $this->repository->getSessionsWithSchedules(
            $teacherIds,
            min($dates),
            max($dates),
            $excludeClassId
        );

        foreach ($classes as $class) {
            $existingTeacherIds = array_intersect($teacherIds, $this->getTeacherIds((array)$class));

            if (empty($existingTeacherIds)) {
                continue;
            }

            foreach ($this->buildSlots((array)$class, min($dates), max($dates)) as $existingSlot) {
                if (Carbon::parse($existingSlot['date'] . ' ' . $existingSlot['end'])->lte($now)) {
                    continue;
                }

                foreach ($proposedSlots as $proposedSlot) {
                    if ($existingSlot['date'] !== $proposedSlot['date']
                        || !$this->isOverlap($existingSlot, $proposedSlot)
                    ) {
                        continue;
                    }

                    $teacherName = $teacherNames
                        ->only(array_values($existingTeacherIds))
                        ->map(
                            fn (object $teacher): string => trim(
                                (string)$teacher->hodem . ' ' . (string)$teacher->ten
                            )
                        )
                        ->implode(', ');

                    $this->throwScheduleConflict(
                        $teacherName,
                        (string)$class->ten_lop,
                        $existingSlot['date'],
                        $existingSlot['start'],
                        $existingSlot['end']
                    );
                }
            }
        }

        $this->assertPersistedSessionConflicts($teacherIds, $proposedSlots, $sessions, $teacherNames);
    }

    /**
     * Assert that persisted sessions do not overlap with proposed slots.
     *
     * @param array $teacherIds
     * @param array $proposedSlots
     * @param Collection $sessions
     * @param Collection $teacherNames
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function assertPersistedSessionConflicts(
        array $teacherIds,
        array $proposedSlots,
        Collection $sessions,
        Collection $teacherNames
    ): void {
        foreach ($sessions as $session) {
            $existingTeacherIds = array_intersect($teacherIds, $this->getTeacherIds((array)$session));
            $existingStart = $this->time($session->start ?? null);
            $existingEnd = $this->time($session->end ?? null);

            if (empty($existingTeacherIds) || null === $existingStart || null === $existingEnd) {
                continue;
            }

            if (Carbon::parse($session->date . ' ' . $existingEnd)->lte(Carbon::now())) {
                continue;
            }

            foreach ($proposedSlots as $proposedSlot) {
                if ((string)$session->date !== $proposedSlot['date']) {
                    continue;
                }

                $existingSlot = [
                    'start' => $existingStart,
                    'end' => $existingEnd,
                ];

                if (!$this->isOverlap($existingSlot, $proposedSlot)) {
                    continue;
                }

                $teacherName = $teacherNames
                    ->only(array_values($existingTeacherIds))
                    ->map(
                        fn (object $teacher): string => trim(
                            (string)$teacher->hodem . ' ' . (string)$teacher->ten
                        )
                    )
                    ->implode(', ');

                $this->throwScheduleConflict(
                    $teacherName,
                    (string)$session->class_name,
                    (string)$session->date,
                    $existingStart,
                    $existingEnd
                );
            }
        }
    }

    /**
     * Throw a teacher schedule conflict validation error.
     *
     * @param string $teacherName
     * @param string $className
     * @param string $date
     * @param string $start
     * @param string $end
     *
     * @throws ValidationException
     *
     * @return never
     */
    private function throwScheduleConflict(
        string $teacherName,
        string $className,
        string $date,
        string $start,
        string $end
    ): never {
        throw ValidationException::withMessages([
            'schedule_conflict' => sprintf(
                'Giáo viên %s đã có lịch tại lớp %s ngày %s, %s-%s.',
                $teacherName ?: 'đã chọn',
                $className,
                Carbon::parse($date)->format('d/m/Y'),
                $start,
                $end
            ),
        ]);
    }

    /**
     * Build concrete schedule slots from class data.
     *
     * @param array $data
     * @param string|null $rangeStart
     * @param string|null $rangeEnd
     *
     * @return array
     */
    private function buildSlots(
        array $data,
        ?string $rangeStart = null,
        ?string $rangeEnd = null
    ): array {
        $startDate = $data['ngay_bat_dau'] ?? null;
        $endDate = $data['ngay_ket_thuc'] ?? null;

        if (!$startDate || !$endDate) {
            return [];
        }

        $modes = $this->normalizeModes($data['loai_hinh_hoc'] ?? []);
        $configs = [];

        $onlineConfig = $this->decode($data['cau_hinh_truc_tuyen'] ?? null);
        $offlineConfig = $this->decode($data['cau_hinh_truc_tiep'] ?? null);

        if (in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true)
            || (empty($modes) && !empty($onlineConfig))
        ) {
            $configs[] = [
                'mode' => CenterLearningModeConstants::ONLINE_MODE,
                'config' => $onlineConfig,
            ];
        }

        if (in_array(CenterLearningModeConstants::OFFLINE_MODE, $modes, true)
            || (empty($modes) && !empty($offlineConfig))
        ) {
            $configs[] = [
                'mode' => CenterLearningModeConstants::OFFLINE_MODE,
                'config' => $offlineConfig,
            ];
        }

        if (empty($configs) && !empty($data['lich_hoc'])) {
            $configs[] = [
                'mode' => CenterLearningModeConstants::ONLINE_MODE,
                'config' => ['lich_thu_gio' => $this->decode($data['lich_hoc'])],
            ];
        }

        $slots = [];
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $rangeStartDate = null !== $rangeStart ? Carbon::parse($rangeStart) : null;
        $rangeEndDate = null !== $rangeEnd ? Carbon::parse($rangeEnd) : $end->copy();

        if ($end->lt($rangeEndDate)) {
            $rangeEndDate = $end->copy();
        }

        if ($rangeEndDate->lt($start)) {
            return [];
        }

        foreach ($configs as $item) {
            $config = $item['config'];
            $maxSessions = (int)($config['max_sessions'] ?? 0);

            if (CenterClassScheduleConstants::LAYOUT_CYCLE === ($config['schedule_layout'] ?? null)) {
                $slots = array_merge($slots, CenterClassScheduleCycle::expand(
                    $config,
                    $start->format('Y-m-d'),
                    $end->format('Y-m-d'),
                    null !== $rangeStartDate ? $rangeStartDate->format('Y-m-d') : null,
                    $rangeEndDate->format('Y-m-d'),
                    $item['mode'],
                ));

                continue;
            }

            if (CenterLearningModeConstants::ONLINE_MODE === $item['mode']
                && CenterClassScheduleConstants::LAYOUT_DETAILED === ($config['schedule_layout'] ?? null)) {
                $created = 0;

                foreach ($config['detailed_sessions'] ?? [] as $detailedSession) {
                    if (!is_array($detailedSession) || empty($detailedSession['date'])) {
                        continue;
                    }

                    $date = Carbon::parse($detailedSession['date'])->startOfDay();

                    if ($date->lt($start)
                        || $date->gt($rangeEndDate)
                        || (null !== $rangeStartDate && $date->lt($rangeStartDate))) {
                        continue;
                    }

                    $slots[] = [
                        'date' => $date->format('Y-m-d'),
                        'start' => $this->time($detailedSession['bat_dau'] ?? null),
                        'end' => $this->time($detailedSession['ket_thuc'] ?? null),
                        'learning_mode' => $item['mode'],
                    ];
                    $created++;

                    if ($maxSessions > 0 && $created >= $maxSessions) {
                        break;
                    }
                }

                continue;
            }

            $schedule = $config['lich_thu_gio'] ?? [];
            $schedule = is_array($schedule) ? $schedule : [];
            $effectiveDate = !empty($config['effective_date'])
                ? Carbon::parse($config['effective_date'])
                : $start->copy();
            $current = $start->copy()->max($effectiveDate);
            $recurrenceWeeks = max(1, (int)($config['recurrence_weeks'] ?? 1));
            $created = 0;

            while ($current->lte($rangeEndDate)) {
                $weekOffset = $effectiveDate->diffInWeeks($current);

                if (0 !== $weekOffset % $recurrenceWeeks) {
                    $current->addDay();

                    continue;
                }

                foreach ($schedule as $itemSchedule) {
                    if ($this->weekday($itemSchedule['thu'] ?? null) !== $current->dayOfWeekIso) {
                        continue;
                    }

                    if (null === $rangeStartDate || $current->gte($rangeStartDate)) {
                        $slots[] = [
                            'date' => $current->format('Y-m-d'),
                            'start' => $this->time($itemSchedule['bat_dau'] ?? null),
                            'end' => $this->time($itemSchedule['ket_thuc'] ?? null),
                            'learning_mode' => $item['mode'],
                        ];
                    }
                    $created++;

                    if ($maxSessions > 0 && $created >= $maxSessions) {
                        break 2;
                    }
                }

                $current->addDay();
            }
        }

        return array_values(array_filter($slots, fn (array $slot): bool => null !== $slot['start'] && null !== $slot['end']));
    }

    /**
     * Extract assigned teacher identifiers.
     *
     * @param array $data
     *
     * @return array
     */
    private function getTeacherIds(array $data): array
    {
        $ids = [
            $data['id_gv'] ?? null,
            $data['id_gv2'] ?? null,
        ];

        foreach (['gv_chinh_json', 'gv_phu_json', 'gv_chinh_select', 'gv_phu_select'] as $field) {
            $value = $data[$field] ?? null;
            $decoded = is_string($value) ? json_decode($value, true) : $value;

            if (is_array($decoded)) {
                $ids = array_merge($ids, $decoded);
            }
        }

        return $this->normalizeIds($ids);
    }

    /**
     * Normalize teacher identifiers.
     *
     * @param array $ids
     *
     * @return array
     */
    private function normalizeIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        sort($ids);

        return $ids;
    }

    /**
     * Decode a JSON value into an array.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function decode(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string)$value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Normalize learning modes.
     *
     * @param mixed $modes
     *
     * @return array
     */
    private function normalizeModes(mixed $modes): array
    {
        $modes = is_array($modes) ? $modes : $this->decode($modes);

        return array_values(array_filter($modes, 'is_string'));
    }

    /**
     * Resolve a weekday value to ISO weekday number.
     *
     * @param mixed $weekday
     *
     * @return int|null
     */
    private function weekday(mixed $weekday): ?int
    {
        return CenterLearningModeConstants::WEEKDAY_ISO_MAP[(string)$weekday] ?? null;
    }

    /**
     * Normalize a time value.
     *
     * @param mixed $time
     *
     * @return string|null
     */
    private function time(mixed $time): ?string
    {
        if (empty($time)) {
            return null;
        }

        return substr((string)$time, 0, 5);
    }

    /**
     * Check whether two schedule slots overlap.
     *
     * @param array $first
     * @param array $second
     *
     * @return bool
     */
    private function isOverlap(array $first, array $second): bool
    {
        return $first['start'] < $second['end'] && $first['end'] > $second['start'];
    }

    /**
     * Check whether a persisted schedule overlaps a proposed class schedule.
     *
     * @param string $date
     * @param string $start
     * @param string $end
     * @param array $proposedSlots
     *
     * @return bool
     */
    private function hasConflict(string $date, string $start, string $end, array $proposedSlots): bool
    {
        foreach ($proposedSlots as $proposedSlot) {
            if ($date === $proposedSlot['date']
                && $this->isOverlap(['start' => $start, 'end' => $end], $proposedSlot)
            ) {
                return true;
            }
        }

        return false;
    }
}

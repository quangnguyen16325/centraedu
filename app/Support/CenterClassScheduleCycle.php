<?php

namespace App\Support;

use App\Constants\CenterClassScheduleConstants;
use Carbon\Carbon;

class CenterClassScheduleCycle
{
    /**
     * Expand a multi-week cycle into concrete class sessions.
     *
     * @param array $config
     * @param string $classStartDate
     * @param string $classEndDate
     * @param string|null $rangeStartDate
     * @param string|null $rangeEndDate
     * @param string|null $learningMode
     *
     * @return array
     */
    public static function expand(
        array $config,
        string $classStartDate,
        string $classEndDate,
        ?string $rangeStartDate = null,
        ?string $rangeEndDate = null,
        ?string $learningMode = null
    ): array {
        $classStart = Carbon::parse($classStartDate)->startOfDay();
        $classEnd = Carbon::parse($classEndDate)->startOfDay();
        $effectiveDate = Carbon::parse($config['effective_date'] ?? $classStartDate)->startOfDay();
        $cycleStart = $effectiveDate->copy()->startOfWeek();
        $cycleWeeks = (int)($config['recurrence_weeks'] ?? 1);

        if (!in_array($cycleWeeks, CenterClassScheduleConstants::ALLOWED_RECURRENCES, true)) {
            $cycleWeeks = 1;
        }
        $rangeStart = null !== $rangeStartDate ? Carbon::parse($rangeStartDate)->startOfDay() : null;
        $rangeEnd = null !== $rangeEndDate ? Carbon::parse($rangeEndDate)->startOfDay() : $classEnd->copy();
        $rangeEnd = $rangeEnd->min($classEnd);
        $slotsBySourceDate = self::groupSlotsBySourceDate($config['detailed_sessions'] ?? []);
        $maximum = max(0, (int)($config['max_sessions'] ?? 0));
        $current = $classStart->copy()->max($effectiveDate);
        $sessions = [];
        $created = 0;

        while ($current->lte($rangeEnd)) {
            $cycleWeek = $cycleStart->diffInWeeks($current->copy()->startOfWeek()) % $cycleWeeks;
            $sourceDate = $cycleStart->copy()
                ->addWeeks($cycleWeek)
                ->addDays($current->dayOfWeekIso - 1)
                ->format('Y-m-d');

            foreach ($slotsBySourceDate[$sourceDate] ?? [] as $slot) {
                $created++;

                if (null === $rangeStart || $current->gte($rangeStart)) {
                    $session = [
                        'date' => $current->format('Y-m-d'),
                        'start' => $slot['start'],
                        'end' => $slot['end'],
                    ];

                    if (null !== $learningMode) {
                        $session['learning_mode'] = $learningMode;
                    }

                    $sessions[] = $session;
                }

                if ($maximum > 0 && $created >= $maximum) {
                    return $sessions;
                }
            }

            $current->addDay();
        }

        return $sessions;
    }

    /**
     * Group valid source slots by date.
     *
     * @param mixed $sessions
     *
     * @return array
     */
    private static function groupSlotsBySourceDate(mixed $sessions): array
    {
        if (!is_array($sessions)) {
            return [];
        }

        $grouped = [];

        foreach ($sessions as $session) {
            if (!is_array($session) || empty($session['date'])) {
                continue;
            }

            $start = self::normalizeTime($session['bat_dau'] ?? null);
            $end = self::normalizeTime($session['ket_thuc'] ?? null);

            if (null === $start || null === $end || $start >= $end) {
                continue;
            }

            $grouped[(string)$session['date']][] = [
                'start' => $start,
                'end' => $end,
            ];
        }

        return $grouped;
    }

    /**
     * Normalize a time value to HH:MM.
     *
     * @param mixed $time
     *
     * @return string|null
     */
    private static function normalizeTime(mixed $time): ?string
    {
        if (empty($time)) {
            return null;
        }

        return substr((string)$time, 0, 5);
    }
}

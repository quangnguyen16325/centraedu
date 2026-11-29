<?php

namespace App\Services\Center;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Throwable;

class OnlineSessionEvaluationService
{
    /**
     * Evaluate a participant's attendance and learning result.
     *
     * @param bool $hasJoined
     * @param Carbon|null $joinedAt
     * @param Carbon|null $leftAt
     * @param int $durationSeconds
     * @param int $requiredMinutes
     * @param int $scheduledMinutes
     * @param Carbon|null $sessionStart
     * @param Carbon|null $sessionEnd
     * @param bool $sessionEnded
     * @param bool $sessionInProgress
     * @param int|null $allowedLateMinutes
     *
     * @return array
     */
    public function evaluateParticipant(
        bool $hasJoined,
        ?Carbon $joinedAt,
        ?Carbon $leftAt,
        int $durationSeconds,
        int $requiredMinutes,
        int $scheduledMinutes,
        ?Carbon $sessionStart,
        ?Carbon $sessionEnd,
        bool $sessionEnded,
        bool $sessionInProgress = false,
        ?int $allowedLateMinutes = null
    ): array {
        if (!$hasJoined) {
            return [
                'attendance_status' => $sessionEnded ? 'Không vào lớp' : ($sessionInProgress ? 'Chưa vào lớp' : 'Chưa diễn ra'),
                'learning_result' => $sessionEnded ? 'Không hoàn thành' : '—',
            ];
        }

        $lateDeadline = ($sessionStart && null !== $allowedLateMinutes && $allowedLateMinutes > 0)
            ? $sessionStart->copy()->addMinutes($allowedLateMinutes)
            : $sessionStart;
        $isOnTime = !$lateDeadline || !$joinedAt || $joinedAt->lte($lateDeadline);

        if (!$sessionEnded) {
            return [
                'attendance_status' => $isOnTime ? 'Đúng giờ' : 'Vào muộn',
                'learning_result' => '—',
            ];
        }

        $thresholdSeconds = $this->effectiveRequiredMinutes($requiredMinutes, $scheduledMinutes) * 60;
        $isCompleted = $durationSeconds >= $thresholdSeconds;

        return [
            'attendance_status' => $isOnTime ? 'Đúng giờ' : 'Vào muộn',
            'learning_result' => $isCompleted ? 'Hoàn thành' : 'Không hoàn thành',
        ];
    }

    /**
     * Count the seconds a participant was in the room while the teacher was also there.
     *
     * @param Collection $participantLogs
     * @param Collection $teacherLogs
     * @param Carbon|null $openLogEnd
     *
     * @return int|null
     */
    public function overlapWithTeacherSeconds(Collection $participantLogs, Collection $teacherLogs, ?Carbon $openLogEnd): ?int
    {
        $participantIntervals = $this->logIntervals($participantLogs, $openLogEnd);
        $teacherIntervals = $this->logIntervals($teacherLogs, $openLogEnd);

        if (empty($participantIntervals) || empty($teacherIntervals)) {
            return null;
        }

        $seconds = 0;

        foreach ($participantIntervals as [$participantStart, $participantEnd]) {
            foreach ($teacherIntervals as [$teacherStart, $teacherEnd]) {
                $seconds += max(0, min($participantEnd, $teacherEnd) - max($participantStart, $teacherStart));
            }
        }

        return $seconds;
    }

    /**
     * Resolve the minimum minutes a participant must attend, capped by the session length.
     *
     * @param int $requiredMinutes
     * @param int $scheduledMinutes
     *
     * @return int
     */
    public function effectiveRequiredMinutes(int $requiredMinutes, int $scheduledMinutes): int
    {
        $effectiveRequiredMinutes = $requiredMinutes > 0 ? $requiredMinutes : 30;

        if ($scheduledMinutes > 0 && $scheduledMinutes < $effectiveRequiredMinutes) {
            $effectiveRequiredMinutes = $scheduledMinutes;
        }

        return $effectiveRequiredMinutes;
    }

    /**
     * Evaluate the overall result of an online session.
     *
     * @param bool $isCancelled
     * @param bool $isInProgress
     * @param bool $isEnded
     * @param string $teacherLearningResult
     * @param int $studentCount
     * @param int $completedStudentCount
     *
     * @return string
     */
    public function evaluateSession(
        bool $isCancelled,
        bool $isInProgress,
        bool $isEnded,
        string $teacherLearningResult,
        int $studentCount,
        int $completedStudentCount
    ): string {
        if ($isCancelled) {
            return 'Đã hủy';
        }

        if ($isInProgress) {
            return 'Đang diễn ra';
        }

        if (!$isEnded) {
            return 'Chưa diễn ra';
        }

        $teacherCompleted = 'Hoàn thành' === $teacherLearningResult;
        $studentsCompleted = 0 === $studentCount || $completedStudentCount > 0;

        return $teacherCompleted && $studentsCompleted ? 'Thành công' : 'Không thành công';
    }

    /**
     * Turn join/leave logs into merged [start, end] timestamp intervals.
     *
     * @param Collection $logs
     * @param Carbon|null $openLogEnd
     *
     * @return array
     */
    private function logIntervals(Collection $logs, ?Carbon $openLogEnd): array
    {
        $intervals = [];

        foreach ($logs as $log) {
            if (empty($log->joined_at)) {
                continue;
            }

            try {
                $start = Carbon::parse($log->joined_at)->getTimestamp();

                if (!empty($log->left_at)) {
                    $end = Carbon::parse($log->left_at)->getTimestamp();
                } elseif (!empty($log->duration_seconds) && (int)$log->duration_seconds > 0) {
                    $end = $start + (int)$log->duration_seconds;
                } elseif ($openLogEnd) {
                    $end = $openLogEnd->getTimestamp();
                } else {
                    continue;
                }
            } catch (Throwable) {
                continue;
            }

            if ($end > $start) {
                $intervals[] = [$start, $end];
            }
        }

        usort($intervals, fn (array $left, array $right): int => $left[0] <=> $right[0]);
        $merged = [];

        foreach ($intervals as $interval) {
            $lastIndex = count($merged) - 1;

            if ($lastIndex >= 0 && $interval[0] <= $merged[$lastIndex][1]) {
                $merged[$lastIndex][1] = max($merged[$lastIndex][1], $interval[1]);

                continue;
            }

            $merged[] = $interval;
        }

        return $merged;
    }
}

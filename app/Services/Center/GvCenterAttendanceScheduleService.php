<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\CenterAttendanceRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GvCenterAttendanceScheduleService
{
    public function __construct(
        private readonly CenterAttendanceRepository $attendanceRepository
    ) {
    }

    /**
     * Build online attendance schedule options and structured sessions for a class.
     *
     * @param int $classId
     * @param string|null $targetDate
     *
     * @return array
     */
    public function buildAttendanceScheduleOptions(int $classId, ?string $targetDate = null): array
    {
        $now = now();
        $todayDate = $now->toDateString();
        $sessionSlots = $this->attendanceRepository->getOnlineSessionSlots($classId);

        if ($sessionSlots->isEmpty()) {
            return [
                'options' => [],
                'defaultDate' => null,
                'prioritySessions' => [],
                'activeSessions' => [],
                'expiredSessions' => [],
                'totalSessions' => 0,
            ];
        }

        $dateCounts = $sessionSlots->groupBy('ngay_hoc')->map->count();
        $dateIndices = [];
        $weekdayMap = [
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
            7 => 'Chủ Nhật',
        ];

        $activeSessions = [];
        $expiredSessions = [];
        $lessonNumber = 0;

        foreach ($sessionSlots as $session) {
            $lessonNumber++;
            $date = (string)$session->ngay_hoc;
            $sessionId = (int)$session->id;
            $dateIndices[$date] = ($dateIndices[$date] ?? 0) + 1;
            $sessionIndexOnDate = $dateIndices[$date];
            $totalOnDate = $dateCounts[$date] ?? 1;

            $carbonDate = Carbon::parse($date);
            $formattedDate = $carbonDate->format('d/m/Y');
            $weekdayLabel = $weekdayMap[$carbonDate->dayOfWeekIso] ?? '';

            $startTimeStr = $date . ' ' . ($session->gio_bat_dau ?: '00:00:00');
            $endTimeStr = $date . ' ' . ($session->gio_ket_thuc ?: ($session->gio_bat_dau ? Carbon::parse($session->gio_bat_dau)->addMinutes(90)->format('H:i:s') : '23:59:59'));
            $startTime = Carbon::parse($startTimeStr);
            $endTime = Carbon::parse($endTimeStr);
            $deadline = $startTime->copy()->addHours(24);

            $isExpired = $now->gt($deadline);
            $isToday = ($date === $todayDate);
            $isLive = $now->between($startTime, $endTime);
            $isEndedOpen = ($now->gt($endTime) && !$isExpired);
            $isUpcoming = $now->lt($startTime);

            $timeText = $this->formatAttendanceSessionTime($session);

            if ($isLive) {
                $statusKey = 'live';
                $statusLabel = 'Đang diễn ra';
                $badgeClass = 'dd-status-badge--live';
            } elseif ($isToday && $isUpcoming) {
                $statusKey = 'today_upcoming';
                $statusLabel = 'Hôm nay (' . $startTime->format('H:i') . ')';
                $badgeClass = 'dd-status-badge--today';
            } elseif ($isEndedOpen) {
                $statusKey = 'ended_open';
                $statusLabel = 'Còn hạn điểm danh (đến ' . $deadline->format('H:i d/m') . ')';
                $badgeClass = 'dd-status-badge--open';
            } elseif ($isUpcoming) {
                $statusKey = 'upcoming';
                $statusLabel = 'Sắp diễn ra';
                $badgeClass = 'dd-status-badge--upcoming';
            } else {
                $statusKey = 'expired';
                $statusLabel = 'Đã hết hạn';
                $badgeClass = 'dd-status-badge--expired';
            }

            $label = $formattedDate;

            if ('' !== $timeText) {
                $label .= ' · ' . $timeText;
            }

            if ($totalOnDate > 1) {
                $label .= ' (Buổi ' . $sessionIndexOnDate . (!empty($session->noi_dung_giang) ? ': ' . Str::limit((string)$session->noi_dung_giang, 20) : '') . ')';
            } elseif (!empty($session->noi_dung_giang)) {
                $label .= ' (' . Str::limit((string)$session->noi_dung_giang, 20) . ')';
            }

            if ($isExpired) {
                $label .= ' [Hết hạn]';
            }

            $optionValue = $date . '|' . $sessionId;

            $sessionItem = [
                'id' => $sessionId,
                'lesson_number' => $lessonNumber,
                'date' => $date,
                'formatted_date' => $formattedDate,
                'weekday' => $weekdayLabel,
                'time_label' => $timeText,
                'title' => (string)($session->noi_dung_giang ?: ''),
                'title_short' => !empty($session->noi_dung_giang) ? Str::limit((string)$session->noi_dung_giang, 38) : '',
                'session_index' => $sessionIndexOnDate,
                'total_on_date' => $totalOnDate,
                'value' => $optionValue,
                'is_today' => $isToday,
                'is_live' => $isLive,
                'is_upcoming' => $isUpcoming,
                'is_ended_open' => $isEndedOpen,
                'is_expired' => $isExpired,
                'start_time' => $startTime->format('Y-m-d H:i:s'),
                'start_time_label' => $startTime->format('H:i d/m/Y'),
                'deadline_label' => $deadline->format('H:i d/m/Y'),
                'deadline_short' => $deadline->format('H:i d/m'),
                'status_key' => $statusKey,
                'status_label' => $statusLabel,
                'badge_class' => $badgeClass,
                'select_label' => $label,
                'keywords' => implode(' ', array_filter([$date, $formattedDate, $weekdayLabel, $timeText, (string)$session->noi_dung_giang, $isExpired ? 'hết hạn' : 'còn hạn sắp diễn ra'])),
            ];

            if ($isExpired) {
                $expiredSessions[] = $sessionItem;
            } else {
                $activeSessions[] = $sessionItem;
            }
        }

        usort($activeSessions, static fn (array $a, array $b): int => $a['start_time'] <=> $b['start_time']);
        usort($expiredSessions, static fn (array $a, array $b): int => $b['start_time'] <=> $a['start_time']);

        $options = [];

        foreach ($activeSessions as $item) {
            $options[] = [
                'id' => $item['id'],
                'value' => $item['value'],
                'lesson_number' => $item['lesson_number'],
                'label' => $item['select_label'],
                'title' => $item['select_label'],
                'keywords' => $item['keywords'],
            ];
        }

        foreach ($expiredSessions as $item) {
            $options[] = [
                'id' => $item['id'],
                'value' => $item['value'],
                'lesson_number' => $item['lesson_number'],
                'label' => $item['select_label'],
                'title' => $item['select_label'],
                'keywords' => $item['keywords'],
            ];
        }

        $defaultDate = null;

        if (!empty($targetDate)) {
            foreach ($options as $opt) {
                if ($opt['value'] === $targetDate || str_starts_with($opt['value'], $targetDate . '|')) {
                    $defaultDate = $opt['value'];

                    break;
                }
            }
        }

        if (null === $defaultDate) {
            if (!empty($activeSessions)) {
                $liveSession = collect($activeSessions)->firstWhere('is_live', true);
                $todaySession = collect($activeSessions)->firstWhere('is_today', true);
                $endedOpenSession = collect($activeSessions)->firstWhere('is_ended_open', true);

                if ($liveSession) {
                    $defaultDate = $liveSession['value'];
                } elseif ($todaySession) {
                    $defaultDate = $todaySession['value'];
                } elseif ($endedOpenSession) {
                    $defaultDate = $endedOpenSession['value'];
                } else {
                    $defaultDate = $activeSessions[0]['value'];
                }
            } elseif (!empty($expiredSessions)) {
                $defaultDate = $expiredSessions[0]['value'];
            }
        }

        $prioritySessions = [];

        foreach ($activeSessions as $session) {
            if ($session['is_live'] || $session['is_ended_open'] || $session['is_today']) {
                $prioritySessions[] = $session;
            }
        }

        foreach ($activeSessions as $session) {
            if (count($prioritySessions) >= 4) {
                break;
            }

            if (!$session['is_live'] && !$session['is_ended_open'] && !$session['is_today']) {
                $prioritySessions[] = $session;
            }
        }

        if (empty($prioritySessions) && !empty($expiredSessions)) {
            $prioritySessions = array_slice($expiredSessions, 0, 2);
        }

        if (!empty($defaultDate)) {
            $hasDefaultInPriority = false;

            foreach ($prioritySessions as $ps) {
                if ($ps['value'] === $defaultDate) {
                    $hasDefaultInPriority = true;

                    break;
                }
            }

            if (!$hasDefaultInPriority) {
                $targetItem = null;

                foreach ($activeSessions as $session) {
                    if ($session['value'] === $defaultDate) {
                        $targetItem = $session;

                        break;
                    }
                }

                if (!$targetItem) {
                    foreach ($expiredSessions as $session) {
                        if ($session['value'] === $defaultDate) {
                            $targetItem = $session;

                            break;
                        }
                    }
                }

                if ($targetItem) {
                    array_unshift($prioritySessions, $targetItem);

                    if (count($prioritySessions) > 4) {
                        array_pop($prioritySessions);
                    }
                }
            }
        }

        return [
            'options' => $options,
            'defaultDate' => $defaultDate,
            'prioritySessions' => $prioritySessions,
            'activeSessions' => $activeSessions,
            'expiredSessions' => $expiredSessions,
            'totalSessions' => count($sessionSlots),
        ];
    }

    /**
     * Resolve attendance online session record.
     *
     * @param int $lhpId
     * @param string $date
     * @param int|null $sessionId
     *
     * @return object|null
     */
    public function resolveAttendanceSession(int $lhpId, string $date, ?int $sessionId = null): ?object
    {
        if ($sessionId) {
            return DB::table('table_center_online_session')
                ->where('id', $sessionId)
                ->where('center_lhp_id', $lhpId)
                ->where('ngay_hoc', $date)
                ->whereNull('deleted_at')
                ->first();
        }

        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $lhpId)
            ->where('ngay_hoc', $date)
            ->whereNull('deleted_at')
            ->orderBy('gio_bat_dau')
            ->first();
    }

    /**
     * Calculate 24-hour attendance deadline information.
     *
     * @param object|null $session
     * @param string $date
     *
     * @return array
     */
    public function calculateAttendanceDeadlineInfo(?object $session, string $date): array
    {
        if (!$session) {
            $startTime = Carbon::parse($date . ' 00:00:00');
            $deadline = $startTime->copy()->addHours(24);

            return [
                'is_expired' => now()->gt($deadline),
                'start_time' => $startTime->format('H:i \n\g\à\y d/m/Y'),
                'deadline' => $deadline->format('H:i \n\g\à\y d/m/Y'),
            ];
        }

        $startTimeStr = (string)$session->ngay_hoc . ' ' . (string)($session->gio_bat_dau ?: '00:00:00');
        $startTime = Carbon::parse($startTimeStr);
        $deadline = $startTime->copy()->addHours(24);

        return [
            'is_expired' => now()->gt($deadline),
            'start_time' => $startTime->format('H:i \n\g\à\y d/m/Y'),
            'deadline' => $deadline->format('H:i \n\g\à\y d/m/Y'),
        ];
    }

    /**
     * Check if roll-call has passed the 24-hour limit or class is locked.
     *
     * @param int $classId
     * @param string $date
     * @param int|null $sessionId
     *
     * @return bool
     */
    public function isAttendanceExpired(int $classId, string $date, ?int $sessionId = null): bool
    {
        $class = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->first(['trang_thai']);

        if ($class && in_array((string)$class->trang_thai, [CenterClassLifecycleConstants::STATUS_LOCKED, 'completed'], true)) {
            return true;
        }

        $session = $this->resolveAttendanceSession($classId, $date, $sessionId);
        $deadlineInfo = $this->calculateAttendanceDeadlineInfo($session, $date);

        return $deadlineInfo['is_expired'];
    }

    /**
     * Resolve attendance metadata and badges for a class.
     *
     * @param object $class
     * @param array $schedule
     *
     * @return array
     */
    public function resolveClassAttendanceMeta(object $class, array $schedule): array
    {
        $modes = [];

        if (!empty($class->loai_hinh_hoc)) {
            $decoded = is_array($class->loai_hinh_hoc)
                ? $class->loai_hinh_hoc
                : json_decode((string)$class->loai_hinh_hoc, true);

            if (is_array($decoded)) {
                $modes = $decoded;
            } elseif (is_string($decoded)) {
                $modes = [$decoded];
            }
        }

        $hasOnlineConfig = in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true)
            || !empty($class->cau_hinh_truc_tuyen)
            || ($schedule['totalSessions'] > 0);
        $hasOfflineConfig = in_array(CenterLearningModeConstants::OFFLINE_MODE, $modes, true)
            || !empty($class->cau_hinh_truc_tiep)
            || !empty($class->phong);

        if ($hasOnlineConfig && $hasOfflineConfig) {
            $modeKey = 'hybrid';
            $modeLabel = 'Trực tiếp & Trực tuyến';
            $modeBadgeClass = 'dd-badge--hybrid';
            $modeIcon = 'fa fa-exchange';
        } elseif ($hasOnlineConfig) {
            $modeKey = 'online';
            $modeLabel = 'Trực tuyến';
            $modeBadgeClass = 'dd-badge--online';
            $modeIcon = 'fa fa-video-camera';
        } elseif ($hasOfflineConfig) {
            $modeKey = 'offline';
            $modeLabel = 'Trực tiếp';
            $modeBadgeClass = 'dd-badge--offline';
            $modeIcon = 'fa fa-map-marker';
        } else {
            $isOnline = $schedule['totalSessions'] > 0;
            $modeKey = $isOnline ? 'online' : 'offline';
            $modeLabel = $isOnline ? 'Trực tuyến' : 'Trực tiếp';
            $modeBadgeClass = $isOnline ? 'dd-badge--online' : 'dd-badge--offline';
            $modeIcon = $isOnline ? 'fa fa-video-camera' : 'fa fa-map-marker';
        }

        $now = now();
        $isLocked = in_array((string)($class->trang_thai ?? ''), [CenterClassLifecycleConstants::STATUS_LOCKED, 'completed'], true);
        $isDateEnded = !empty($class->ngay_ket_thuc) && Carbon::parse($class->ngay_ket_thuc)->endOfDay()->lt($now);
        $isAllSessionsExpired = ($schedule['totalSessions'] > 0 && empty($schedule['activeSessions']));
        $isEnded = $isLocked || $isDateEnded || $isAllSessionsExpired;
        $hasNoSessions = (0 === $schedule['totalSessions']);

        if ($isEnded) {
            $statusKey = 'ended';
            $statusLabel = 'Đã kết thúc';
            $statusBadgeClass = 'dd-badge--ended';
            $statusIcon = 'fa fa-lock';
            $filterKey = 'ended';
        } elseif ($hasNoSessions) {
            $statusKey = 'no_sessions';
            $statusLabel = 'Chưa có buổi học';
            $statusBadgeClass = 'dd-badge--no-sessions';
            $statusIcon = 'fa fa-exclamation-triangle';
            $filterKey = 'no_sessions';
        } else {
            $hasLive = collect($schedule['activeSessions'])->contains('is_live', true);
            $hasEndedOpen = collect($schedule['activeSessions'])->contains('is_ended_open', true);

            if ($hasLive) {
                $statusKey = 'live';
                $statusLabel = 'Đang diễn ra';
                $statusBadgeClass = 'dd-badge--live';
                $statusIcon = 'fa fa-circle';
            } elseif ($hasEndedOpen) {
                $statusKey = 'open';
                $statusLabel = 'Mở điểm danh';
                $statusBadgeClass = 'dd-badge--open';
                $statusIcon = 'fa fa-clock-o';
            } else {
                $statusKey = 'active';
                $statusLabel = 'Đang học';
                $statusBadgeClass = 'dd-badge--active';
                $statusIcon = 'fa fa-check-circle-o';
            }

            $filterKey = 'active';
        }

        return [
            'mode_key' => $modeKey,
            'mode_label' => $modeLabel,
            'mode_badge_class' => $modeBadgeClass,
            'mode_icon' => $modeIcon,
            'status_key' => $statusKey,
            'status_label' => $statusLabel,
            'status_badge_class' => $statusBadgeClass,
            'status_icon' => $statusIcon,
            'filter_key' => $filterKey,
            'is_ended' => $isEnded,
            'has_no_sessions' => $hasNoSessions,
            'can_take_attendance' => !$isEnded && !$hasNoSessions && !empty($schedule['activeSessions']),
        ];
    }

    /**
     * Format one online attendance session time range.
     *
     * @param object $session
     *
     * @return string
     */
    private function formatAttendanceSessionTime(object $session): string
    {
        $start = $session->gio_bat_dau ? substr((string)$session->gio_bat_dau, 0, 5) : '';
        $end = $session->gio_ket_thuc ? substr((string)$session->gio_ket_thuc, 0, 5) : '';

        if ('' === $start) {
            return '';
        }

        return '' === $end ? $start : $start . ' - ' . $end;
    }
}

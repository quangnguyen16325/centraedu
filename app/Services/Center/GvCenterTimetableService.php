<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\CenterTimetableConstants;
use App\Constants\LiveSessionConstants;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Services\MeetingAccessService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;
use stdClass;

class GvCenterTimetableService
{
    public function __construct(
        private readonly CenterClassLifecycleService $classLifecycleService,
        private readonly CenterSessionLeaveMarkerService $leaveMarkerService,
        private readonly LiveSessionCardService $liveSessionCardService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository
    ) {
    }

    /**
     * Get timetable view data.
     *
     * @param object|null $gv
     *
     * @return array<string, mixed>
     */
    public function getTimetableViewData(object|null $gv): array
    {
        $this->classLifecycleService->synchronizeStatuses();

        $classes = $gv
            ? $this->onlineSessionRepository->getTeacherTimetableClasses((int)$gv->id)
            : collect();

        $classIds = $classes->pluck('id')->map(static fn ($id) => (int)$id)->all();

        $nextSessions = $this->onlineSessionRepository->getNextTimetableSessions($classIds);
        $completedSessionCounts = $this->onlineSessionRepository->getClassCompletedSessionCounts($classIds);
        $totalSessionCounts = $this->onlineSessionRepository->getClassTotalSessionCounts($classIds);

        $todayDate = Carbon::today()->toDateString();
        $currentTime = Carbon::now()->format('H:i:s');
        $todaySessions = $this->onlineSessionRepository->getScheduleSessions($classIds, $todayDate, $todayDate);
        $todaySessionsByClass = $todaySessions->groupBy('center_lhp_id');

        $onlineFlags = [];

        foreach ($classes as $class) {
            $classId = (int)$class->id;
            $isOnline = false;

            if (!empty($class->loai_hinh_hoc)) {
                $modes = is_array($class->loai_hinh_hoc)
                    ? $class->loai_hinh_hoc
                    : json_decode((string)$class->loai_hinh_hoc, true);

                if (is_array($modes) && in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true)) {
                    $isOnline = true;
                } elseif (CenterLearningModeConstants::ONLINE_MODE === (string)$class->loai_hinh_hoc) {
                    $isOnline = true;
                }
            }

            if (!$isOnline && !empty($class->cau_hinh_truc_tuyen)) {
                $isOnline = true;
            }

            $nextSession = $nextSessions->get($classId);

            if (!$isOnline && $nextSession && CenterLearningModeConstants::ONLINE_MODE === (string)$nextSession->learning_mode) {
                $isOnline = true;
            }

            $onlineFlags[$classId] = $isOnline;
        }

        $workloadStats = $this->buildTimetableWorkloadStats(
            $classes,
            $onlineFlags,
            $completedSessionCounts,
            $totalSessionCounts,
            $todaySessions
        );

        $mappedClasses = $classes->map(
            function (stdClass $class) use (
                $nextSessions,
                $completedSessionCounts,
                $totalSessionCounts,
                $onlineFlags,
                $todayDate,
                $currentTime,
                $todaySessionsByClass
            ): array {
                $classId = (int)$class->id;

                $progress = $this->resolveSessionProgress(
                    $class,
                    (int)($totalSessionCounts[$classId] ?? 0),
                    (int)($completedSessionCounts[$classId] ?? 0)
                );
                $planned = $progress['planned'];
                $completed = $progress['completed'];
                $extraCompleted = $progress['extra_completed'];
                $sessionCountSource = $progress['source'];
                $sessionExplanation = $progress['explanation'];

                $startDate = $class->ngay_bat_dau ? (string)$class->ngay_bat_dau : null;
                $endDate = $class->ngay_ket_thuc ? (string)$class->ngay_ket_thuc : null;

                $isInPeriod = false;
                $coursePeriodStatus = 'unspecified';
                $coursePeriodLabel = 'Chưa thiết lập ngày';

                if ($startDate && $endDate) {
                    if ($todayDate < $startDate) {
                        $coursePeriodStatus = 'upcoming';
                        $coursePeriodLabel = 'Chưa khai giảng (bắt đầu ' . Carbon::parse($startDate)->format('d/m/Y') . ')';
                    } elseif ($todayDate > $endDate) {
                        $coursePeriodStatus = 'ended';
                        $coursePeriodLabel = 'Đã kết thúc';
                    } else {
                        $isInPeriod = true;
                        $coursePeriodStatus = 'in_period';
                        $coursePeriodLabel = 'Đang diễn ra';
                    }
                } elseif ($startDate) {
                    if ($todayDate < $startDate) {
                        $coursePeriodStatus = 'upcoming';
                        $coursePeriodLabel = 'Chưa khai giảng (bắt đầu ' . Carbon::parse($startDate)->format('d/m/Y') . ')';
                    } else {
                        $isInPeriod = true;
                        $coursePeriodStatus = 'in_period';
                        $coursePeriodLabel = 'Đang diễn ra';
                    }
                } elseif ($endDate) {
                    if ($todayDate > $endDate) {
                        $coursePeriodStatus = 'ended';
                        $coursePeriodLabel = 'Đã kết thúc';
                    } else {
                        $isInPeriod = true;
                        $coursePeriodStatus = 'in_period';
                        $coursePeriodLabel = 'Đang diễn ra';
                    }
                }

                $sessionsToday = $todaySessionsByClass->get($classId, collect());
                $hasSessionToday = $sessionsToday->isNotEmpty();
                $todayStatus = 'no_session';
                $todayStatusLabel = 'Hôm nay không có lịch dạy';
                $todaySessionDetails = null;

                if ($hasSessionToday) {
                    $liveSession = $sessionsToday->first(static function ($s) use ($currentTime): bool {
                        $start = substr((string)$s->gio_bat_dau, 0, 8);
                        $end = substr((string)$s->gio_ket_thuc, 0, 8);

                        return $currentTime >= $start && $currentTime <= $end;
                    });

                    $upcomingTodaySession = $sessionsToday->first(static function ($s) use ($currentTime): bool {
                        $start = substr((string)$s->gio_bat_dau, 0, 8);

                        return $currentTime < $start;
                    });

                    if ($liveSession) {
                        $todayStatus = 'live';
                        $todayStatusLabel = 'Đang diễn ra tiết học hôm nay';
                        $targetSession = $liveSession;
                    } elseif ($upcomingTodaySession) {
                        $todayStatus = 'upcoming_today';
                        $todayStatusLabel = 'Hôm nay có tiết học';
                        $targetSession = $upcomingTodaySession;
                    } else {
                        $todayStatus = 'past_today';
                        $todayStatusLabel = 'Đã kết thúc tiết học hôm nay';
                        $targetSession = $sessionsToday->last();
                    }

                    $modeLabel = (CenterLearningModeConstants::ONLINE_MODE === (string)$targetSession->learning_mode)
                        ? 'Trực tuyến'
                        : 'Trực tiếp';
                    $timeRange = substr((string)$targetSession->gio_bat_dau, 0, 5) . ' - ' . substr((string)$targetSession->gio_ket_thuc, 0, 5);

                    $todaySessionDetails = [
                        'id' => (int)$targetSession->id,
                        'time_label' => $timeRange,
                        'learning_mode_label' => $modeLabel,
                        'is_online' => CenterLearningModeConstants::ONLINE_MODE === (string)$targetSession->learning_mode,
                        'room' => (string)($targetSession->phong ?? ''),
                        'session_count_today' => $sessionsToday->count(),
                        'join_card' => 'past_today' !== $todayStatus
                            && CenterLearningModeConstants::ONLINE_MODE === (string)$targetSession->learning_mode
                                ? $this->liveSessionCardService->buildCard($targetSession)
                                : null,
                    ];
                }

                $isOnline = $onlineFlags[$classId] ?? false;
                $nextSession = 'ended' === $coursePeriodStatus
                    ? null
                    : $nextSessions->get($classId);

                if (!$isOnline && 'ended' !== $coursePeriodStatus) {
                    $nextSession = $this->buildNextFixedScheduleSession(
                        $class,
                        $todayDate,
                        $currentTime
                    );
                }

                return $this->mapTeacherTimetableClass(
                    $class,
                    $nextSession,
                    $completed,
                    $planned,
                    $isOnline,
                    $extraCompleted,
                    $sessionCountSource,
                    $sessionExplanation,
                    $isInPeriod,
                    $coursePeriodStatus,
                    $coursePeriodLabel,
                    $hasSessionToday,
                    $todayStatus,
                    $todayStatusLabel,
                    $todaySessionDetails
                );
            }
        )->sortBy(static function (array $class): array {
            $todayPriority = match ($class['today_status']) {
                'live' => 0,
                'upcoming_today' => 1,
                'past_today' => 2,
                default => 3,
            };
            $nextDate = $class['next_session']['sort_datetime'] ?? null;

            return [$todayPriority, null === $nextDate ? 1 : 0, $nextDate ?? '9999-12-31 23:59:59', $class['name']];
        })->values();

        $weekdayFilters = [
            [
                'key' => 'all',
                'label' => 'Tất cả các lớp',
                'count' => $mappedClasses->count(),
            ],
            [
                'key' => 'today',
                'label' => 'Hôm nay có lịch',
                'count' => $mappedClasses->where('has_session_today', true)->count(),
            ],
            [
                'key' => 'in_period',
                'label' => 'Trong thời gian học',
                'count' => $mappedClasses->where('is_in_period', true)->count(),
            ],
        ];

        foreach (CenterLearningModeConstants::WEEKDAY_ISO_MAP as $dayKey => $isoIndex) {
            $classCountOnDay = $mappedClasses->filter(
                static fn (array $c): bool => in_array($dayKey, $c['schedule_days'] ?? [], true)
            )->count();

            $weekdayFilters[] = [
                'key' => $dayKey,
                'label' => CenterLearningModeConstants::WEEKDAY_LABELS[$dayKey] ?? $dayKey,
                'count' => $classCountOnDay,
            ];
        }

        return [
            'classes' => $mappedClasses,
            'workloadStats' => $workloadStats,
            'weekdayFilters' => $weekdayFilters,
            'liveJoinCard' => collect($mappedClasses)
                ->pluck('today_session.join_card')
                ->filter(static fn (?array $card): bool => null !== $card
                    && LiveSessionConstants::STATUS_LIVE === $card['status'])
                ->first(),
        ];
    }

    /**
     * Get weekly teaching timetable data.
     *
     * @param object|null $gv
     * @param array $filters
     *
     * @return array
     */
    public function getWeeklyTimetableData(
        object|null $gv,
        array $filters
    ): array {
        $this->classLifecycleService->synchronizeStatuses();

        $weekStart = $this->resolveDate($filters['week'] ?? null)
            ->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);
        $defaultSelectedDate = now()->between($weekStart, $weekEnd)
            ? now()
            : $weekStart;
        $selectedDate = $this->resolveDate($filters['date'] ?? null, $defaultSelectedDate)
            ->toDateString();
        $previousDate = Carbon::parse($selectedDate)->subDay();
        $nextDate = Carbon::parse($selectedDate)->addDay();
        $viewMode = in_array($filters['mode'] ?? null, ['week', 'day'], true)
            ? $filters['mode']
            : 'week';
        $calendar = $this->getTeacherCalendarPayload($gv, $filters, $weekStart, $weekEnd);
        $leaveNotices = $calendar['sessions']
            ->filter(static fn (array $session): bool => 'leave' === $session['status']
                && ('week' === $viewMode || $selectedDate === $session['date']))
            ->map(static fn (array $session): array => [
                'class_name' => $session['class_name'],
                'date_label' => $session['date_label'],
                'start_time' => $session['start_time'],
                'end_time' => $session['end_time'],
            ])
            ->values()
            ->all();

        return [
            'weekStartLabel' => $weekStart->format('d/m/Y'),
            'weekEndLabel' => $weekEnd->format('d/m/Y'),
            'weekValue' => $weekStart->toDateString(),
            'prevWeek' => $weekStart->copy()->subWeek()->toDateString(),
            'nextWeek' => $weekStart->copy()->addWeek()->toDateString(),
            'currentWeek' => now()->startOfWeek(Carbon::MONDAY)->toDateString(),
            'viewMode' => $viewMode,
            'selectedDate' => $selectedDate,
            'selectedDateLabel' => $this->formatTeacherDateLabel($selectedDate),
            'dayNames' => CenterTimetableConstants::DAY_LABELS,
            'weekHeaders' => $this->buildWeekHeaders($weekStart),
            'timeSlots' => $this->buildTimeSlots($calendar['sessions']),
            'weekRows' => $this->buildWeekRows($weekStart, $calendar['sessions']),
            'leaveNotices' => $leaveNotices,
            'daySessions' => $calendar['sessions']
                ->where('date', $selectedDate)
                ->values()
                ->all(),
            'classOptions' => $calendar['class_options'],
            'search' => $calendar['search'],
            'selectedClassId' => $calendar['class_id'],
            'prevWeekUrl' => $this->buildWeeklyUrl(
                $weekStart->copy()->subWeek()->toDateString(),
                $viewMode,
                $selectedDate,
                $calendar
            ),
            'nextWeekUrl' => $this->buildWeeklyUrl(
                $weekStart->copy()->addWeek()->toDateString(),
                $viewMode,
                $selectedDate,
                $calendar
            ),
            'currentWeekUrl' => $this->buildWeeklyUrl(
                now()->startOfWeek(Carbon::MONDAY)->toDateString(),
                $viewMode,
                $selectedDate,
                $calendar
            ),
            'weekViewUrl' => $this->buildWeeklyUrl($weekStart->toDateString(), 'week', $selectedDate, $calendar),
            'dayViewUrl' => $this->buildWeeklyUrl($weekStart->toDateString(), 'day', $selectedDate, $calendar),
            'previousDayUrl' => $this->buildWeeklyUrl(
                $previousDate->copy()->startOfWeek(Carbon::MONDAY)->toDateString(),
                'day',
                $previousDate->toDateString(),
                $calendar
            ),
            'nextDayUrl' => $this->buildWeeklyUrl(
                $nextDate->copy()->startOfWeek(Carbon::MONDAY)->toDateString(),
                'day',
                $nextDate->toDateString(),
                $calendar
            ),
            'monthlyUrl' => route('center.gv.tkb_thang', [
                'month' => Carbon::parse($selectedDate)->format('Y-m'),
                'search' => $calendar['search'],
                'class_id' => $calendar['class_id'],
            ]),
        ];
    }

    /**
     * Get monthly teaching timetable data.
     *
     * @param object|null $gv
     * @param array $filters
     *
     * @return array
     */
    public function getMonthlyTimetableData(object|null $gv, array $filters): array
    {
        $this->classLifecycleService->synchronizeStatuses();

        $monthDate = $this->resolveMonth($filters['month'] ?? null);
        $monthStart = $monthDate->copy()->startOfMonth();
        $monthEnd = $monthDate->copy()->endOfMonth();
        $calendar = $this->getTeacherCalendarPayload($gv, $filters, $monthStart, $monthEnd);
        $days = $this->buildMonthDays($monthStart, $monthEnd, $calendar['sessions']);

        return [
            'monthLabel' => $monthDate->format('m/Y'),
            'monthValue' => $monthDate->format('Y-m'),
            'prevMonth' => $monthDate->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $monthDate->copy()->addMonth()->format('Y-m'),
            'currentMonth' => now()->format('Y-m'),
            'dayNames' => CenterTimetableConstants::DAY_LABELS,
            'days' => $days,
            'classOptions' => $calendar['class_options'],
            'search' => $calendar['search'],
            'selectedClassId' => $calendar['class_id'],
            'hasSessions' => $calendar['sessions']->isNotEmpty(),
            'previousMonthUrl' => $this->buildMonthlyUrl($monthDate->copy()->subMonth(), $calendar),
            'nextMonthUrl' => $this->buildMonthlyUrl($monthDate->copy()->addMonth(), $calendar),
            'currentMonthUrl' => $this->buildMonthlyUrl(now(), $calendar),
            'monthViewUrl' => $this->buildMonthlyUrl($monthDate, $calendar),
            'weeklyUrl' => route('center.gv.tkb_tuan', [
                'week' => $monthStart->copy()->startOfWeek(Carbon::MONDAY)->toDateString(),
                'search' => $calendar['search'],
                'class_id' => $calendar['class_id'],
            ]),
        ];
    }

    /**
     * Render the monthly teaching timetable.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderMonthlyTimetable(Request $request, array|false $context): View|RedirectResponse
    {
        if (!$context) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.tkb_thang',
            $this->getMonthlyTimetableData($context['gv'], $request->query->all())
        );
    }

    /**
     * Prepare teacher calendar data for a date range.
     *
     * @param object|null $gv
     * @param array $filters
     * @param Carbon $from
     * @param Carbon $to
     *
     * @return array
     */
    private function getTeacherCalendarPayload(
        object|null $gv,
        array $filters,
        Carbon $from,
        Carbon $to
    ): array {
        if (!$gv) {
            return [
                'sessions' => collect(),
                'class_options' => [],
                'search' => '',
                'class_id' => null,
            ];
        }

        $classOptions = $this->onlineSessionRepository->getTeacherCalendarClasses((int)$gv->id);
        $classIds = $classOptions->pluck('id')->map(static fn ($id) => (int)$id)->all();
        $requestedClassId = filter_var($filters['class_id'] ?? null, FILTER_VALIDATE_INT);
        $classId = $requestedClassId && in_array((int)$requestedClassId, $classIds, true)
            ? (int)$requestedClassId
            : null;
        $search = is_string($filters['search'] ?? null)
            ? trim(substr($filters['search'], 0, 100))
            : '';
        $sessions = $this->onlineSessionRepository->getTeacherCalendarSessions(
            (int)$gv->id,
            $from->toDateString(),
            $to->toDateString(),
            '' !== $search ? $search : null,
            $classId
        );
        $sessionClassIds = $sessions->pluck('center_lhp_id')
            ->map(static fn ($id): int => (int)$id)
            ->unique()
            ->values()
            ->all();
        $studentsByClass = $this->onlineSessionRepository->getActiveStudentsByClassIds($sessionClassIds);
        $colorMap = $this->buildTeacherCalendarColorMap($classIds);
        $this->leaveMarkerService->markClassLeaves($sessions);
        $sessionRows = $sessions
            ->map(fn (stdClass $session) => $this->mapTeacherCalendarSession($session, $studentsByClass, $colorMap))
            ->values();

        return [
            'sessions' => $sessionRows,
            'class_options' => $classOptions->map(static fn (stdClass $class): array => [
                'value' => (string)$class->id,
                'label' => trim((string)$class->ten_lop . (!empty($class->ma_lop) ? ' - ' . $class->ma_lop : '')),
            ])->values()->all(),
            'search' => $search,
            'class_id' => $classId,
        ];
    }

    /**
     * Map a timetable class for display.
     *
     * @param stdClass $class
     * @param stdClass|null $nextSession
     * @param int $completedSessions
     * @param int $totalSessions
     * @param bool $isOnline
     * @param int $extraCompletedSessions
     * @param string $sessionCountSource
     * @param string $sessionExplanation
     * @param bool $isInPeriod
     * @param string $coursePeriodStatus
     * @param string $coursePeriodLabel
     * @param bool $hasSessionToday
     * @param string $todayStatus
     * @param string $todayStatusLabel
     * @param array|null $todaySessionDetails
     *
     * @return array
     */
    private function mapTeacherTimetableClass(
        stdClass $class,
        ?stdClass $nextSession,
        int $completedSessions = 0,
        int $totalSessions = 0,
        bool $isOnline = false,
        int $extraCompletedSessions = 0,
        string $sessionCountSource = 'program',
        string $sessionExplanation = '',
        bool $isInPeriod = false,
        string $coursePeriodStatus = 'unspecified',
        string $coursePeriodLabel = '',
        bool $hasSessionToday = false,
        string $todayStatus = 'no_session',
        string $todayStatusLabel = '',
        array|null $todaySessionDetails = null
    ): array {
        $scheduleLabels = $this->resolveTeacherScheduleLabels($class->lich_hoc ?? null);
        $scheduleDays = $this->resolveTeacherScheduleDays($class->lich_hoc ?? null);

        $progressPercent = $totalSessions > 0
            ? min(100, (int)round(($completedSessions / $totalSessions) * 100))
            : 0;

        return [
            'id' => (int)$class->id,
            'name' => (string)$class->ten_lop,
            'code' => (string)($class->ma_lop ?? ''),
            'course_name' => (string)($class->course_name ?? ''),
            'room' => (string)($class->phong ?? ''),
            'is_online' => $isOnline,
            'learning_mode_label' => $isOnline ? 'Trực tuyến' : 'Trực tiếp',
            'visible_schedule_labels' => array_slice($scheduleLabels, 0, 3),
            'remaining_schedule_labels' => array_slice($scheduleLabels, 3),
            'schedule_days' => $scheduleDays,
            'date_range' => $this->formatTeacherClassDateRange(
                $class->ngay_bat_dau ?? null,
                $class->ngay_ket_thuc ?? null
            ),
            'status' => (string)($class->trang_thai ?? ''),
            'status_label' => CenterClassLifecycleConstants::STATUS_LABELS[$class->trang_thai]
                ?? 'Chưa xác định',
            'planned_session_count' => $totalSessions,
            'completed_sessions' => $completedSessions,
            'total_sessions' => $totalSessions,
            'extra_completed_sessions' => $extraCompletedSessions,
            'progress_percent' => $progressPercent,
            'session_count_source' => $sessionCountSource,
            'session_explanation' => $sessionExplanation,
            'is_in_period' => $isInPeriod,
            'course_period_status' => $coursePeriodStatus,
            'course_period_label' => $coursePeriodLabel,
            'has_session_today' => $hasSessionToday,
            'today_status' => $todayStatus,
            'today_status_label' => $todayStatusLabel,
            'today_session' => $todaySessionDetails,
            'next_session' => $nextSession ? [
                'id' => (int)$nextSession->id,
                'sort_datetime' => (string)$nextSession->ngay_hoc . ' ' . substr((string)$nextSession->gio_bat_dau, 0, 8),
                'date_label' => Carbon::parse($nextSession->ngay_hoc)->format('d/m/Y'),
                'time_label' => substr((string)$nextSession->gio_bat_dau, 0, 5)
                    . '-' . substr((string)$nextSession->gio_ket_thuc, 0, 5),
                'learning_mode_label' => (CenterLearningModeConstants::ONLINE_MODE === (string)$nextSession->learning_mode)
                    ? 'Trực tuyến'
                    : 'Trực tiếp',
                'room' => (string)($nextSession->phong ?? ''),
            ] : null,
            'detail_url' => route('center.gv.lophoc.detail', ['id' => (int)$class->id]),
        ];
    }

    /**
     * Build the next scheduled session from a class weekly schedule.
     *
     * @param stdClass $class
     * @param string $todayDate
     * @param string $currentTime
     *
     * @return stdClass|null
     */
    private function buildNextFixedScheduleSession(
        stdClass $class,
        string $todayDate,
        string $currentTime
    ): ?stdClass {
        $schedule = is_string($class->lich_hoc ?? null)
            ? json_decode($class->lich_hoc, true)
            : ($class->lich_hoc ?? null);

        if (!is_array($schedule) || [] === $schedule) {
            return null;
        }

        $startDate = !empty($class->ngay_bat_dau) && (string)$class->ngay_bat_dau > $todayDate
            ? Carbon::parse($class->ngay_bat_dau)->startOfDay()
            : Carbon::parse($todayDate)->startOfDay();
        $endDate = !empty($class->ngay_ket_thuc)
            ? Carbon::parse($class->ngay_ket_thuc)->startOfDay()
            : null;
        $candidates = [];

        foreach ($schedule as $slot) {
            if (!is_array($slot)) {
                continue;
            }

            $dayKey = $this->normalizeScheduleWeekday((string)($slot['thu'] ?? ''));
            $weekday = CenterLearningModeConstants::WEEKDAY_ISO_MAP[$dayKey] ?? null;

            if (null === $weekday) {
                continue;
            }

            $daysUntilSession = ($weekday - $startDate->dayOfWeekIso + 7) % 7;
            $date = $startDate->copy()->addDays($daysUntilSession);
            $startTime = substr((string)($slot['gio_bat_dau'] ?? '00:00:00'), 0, 8);

            if ($date->toDateString() === $todayDate && $startTime < $currentTime) {
                $date->addWeek();
            }

            if ($endDate && $date->gt($endDate)) {
                continue;
            }

            $candidates[] = (object)[
                'id' => 0,
                'center_lhp_id' => (int)$class->id,
                'ngay_hoc' => $date->toDateString(),
                'gio_bat_dau' => $startTime,
                'gio_ket_thuc' => substr((string)($slot['gio_ket_thuc'] ?? ''), 0, 8),
                'learning_mode' => CenterLearningModeConstants::OFFLINE_MODE,
                'phong' => (string)($class->phong ?? ''),
            ];
        }

        if ([] === $candidates) {
            return null;
        }

        usort($candidates, static function (stdClass $left, stdClass $right): int {
            return [$left->ngay_hoc, $left->gio_bat_dau] <=> [$right->ngay_hoc, $right->gio_bat_dau];
        });

        return $candidates[0];
    }

    /**
     * Resolve unique weekday keys from class schedule.
     *
     * @param string|null $scheduleJson
     *
     * @return array<int, string>
     */
    private function resolveTeacherScheduleDays(?string $scheduleJson): array
    {
        $schedule = $scheduleJson ? json_decode($scheduleJson, true) : null;

        if (!is_array($schedule)) {
            return [];
        }

        return collect($schedule)
            ->filter(fn (mixed $slot): bool => is_array($slot))
            ->map(fn (array $slot): string => $this->normalizeScheduleWeekday((string)($slot['thu'] ?? '')))
            ->filter(fn (string $day): bool => isset(CenterLearningModeConstants::WEEKDAY_ISO_MAP[$day]))
            ->unique()
            ->sortBy(fn (string $day): int => CenterLearningModeConstants::WEEKDAY_ISO_MAP[$day] ?? 99)
            ->values()
            ->all();
    }

    /**
     * Normalize schedule weekday string into standard T2..CN code.
     *
     * @param string $day
     *
     * @return string
     */
    private function normalizeScheduleWeekday(string $day): string
    {
        return match (strtoupper(trim($day))) {
            '2', 'THỨ 2', 'THU 2', 'T2' => 'T2',
            '3', 'THỨ 3', 'THU 3', 'T3' => 'T3',
            '4', 'THỨ 4', 'THU 4', 'T4' => 'T4',
            '5', 'THỨ 5', 'THU 5', 'T5' => 'T5',
            '6', 'THỨ 6', 'THU 6', 'T6' => 'T6',
            '7', 'THỨ 7', 'THU 7', 'T7' => 'T7',
            '8', 'CN', 'CHỦ NHẬT', 'CHU NHAT' => 'CN',
            default => strtoupper(trim($day)),
        };
    }

    /**
     * Parse time string HH:MM into minutes from midnight.
     *
     * @param string $time
     *
     * @return int
     */
    private function parseTimeToMinutes(string $time): int
    {
        if ('' === $time) {
            return 0;
        }

        $parts = explode(':', $time);

        return (int)($parts[0] ?? 0) * 60 + (int)($parts[1] ?? 0);
    }

    /**
     * Build summary workload statistics for assigned classes.
     *
     * @param Collection $classes
     * @param array $onlineFlags
     * @param array $completedSessionCounts
     * @param array $totalSessionCounts
     * @param Collection|null $todaySessions
     *
     * @return array
     */
    private function buildTimetableWorkloadStats(
        Collection $classes,
        array $onlineFlags,
        array $completedSessionCounts = [],
        array $totalSessionCounts = [],
        Collection|null $todaySessions = null
    ): array {
        $todayDate = Carbon::today()->toDateString();
        $todaySessionsByClass = $todaySessions ? $todaySessions->groupBy('center_lhp_id') : collect();

        $totalClasses = $classes->count();
        $onlineCount = 0;
        $offlineCount = 0;
        $totalCompleted = 0;
        $totalPlanned = 0;
        $totalExtraCompleted = 0;
        $classesUsingCreatedCount = 0;
        $inPeriodClassesCount = 0;
        $todayClassesCount = 0;

        foreach ($classes as $class) {
            $classId = (int)$class->id;

            if ($onlineFlags[$classId] ?? false) {
                $onlineCount++;
            } else {
                $offlineCount++;
            }

            $startDate = $class->ngay_bat_dau ? (string)$class->ngay_bat_dau : null;
            $endDate = $class->ngay_ket_thuc ? (string)$class->ngay_ket_thuc : null;
            $isInPeriod = false;

            if ($startDate && $endDate) {
                $isInPeriod = ($startDate <= $todayDate && $todayDate <= $endDate);
            } elseif ($startDate) {
                $isInPeriod = ($startDate <= $todayDate);
            } elseif ($endDate) {
                $isInPeriod = ($todayDate <= $endDate);
            }

            if ($isInPeriod) {
                $inPeriodClassesCount++;
            }

            if ($todaySessionsByClass->has($classId) && $todaySessionsByClass->get($classId)->isNotEmpty()) {
                $todayClassesCount++;
            }

            $progress = $this->resolveSessionProgress(
                $class,
                (int)($totalSessionCounts[$classId] ?? 0),
                (int)($completedSessionCounts[$classId] ?? 0)
            );
            $planned = $progress['planned'];
            $completed = $progress['completed'];
            $extraCompleted = $progress['extra_completed'];

            if ('created' === $progress['source']) {
                $classesUsingCreatedCount++;
            }

            $totalCompleted += $completed;
            $totalPlanned += $planned;
            $totalExtraCompleted += $extraCompleted;
        }

        $overallProgress = $totalPlanned > 0
            ? min(100, (int)round(($totalCompleted / $totalPlanned) * 100))
            : 0;

        $weeklySessions = 0;
        $totalWeeklyMinutes = 0;
        $activeDays = [];

        foreach ($classes as $class) {
            if (CenterClassLifecycleConstants::STATUS_LOCKED === $class->trang_thai || CenterClassLifecycleConstants::STATUS_CANCELLED === $class->trang_thai) {
                continue;
            }

            if (!empty($class->ngay_ket_thuc) && (string)$class->ngay_ket_thuc < $todayDate) {
                continue;
            }

            if (!empty($class->ngay_bat_dau) && (string)$class->ngay_bat_dau > $todayDate) {
                continue;
            }

            $schedules = is_string($class->lich_hoc)
                ? json_decode($class->lich_hoc, true)
                : (is_array($class->lich_hoc) ? $class->lich_hoc : []);

            if (!is_array($schedules)) {
                continue;
            }

            $dayIntervals = [];

            foreach ($schedules as $slot) {
                if (!is_array($slot)) {
                    continue;
                }

                $dayKey = $this->normalizeScheduleWeekday((string)($slot['thu'] ?? ''));

                if (!isset(CenterLearningModeConstants::WEEKDAY_ISO_MAP[$dayKey])) {
                    continue;
                }

                $startTime = substr((string)($slot['gio_bat_dau'] ?? ''), 0, 5);
                $endTime = substr((string)($slot['gio_ket_thuc'] ?? ''), 0, 5);

                $startMin = $this->parseTimeToMinutes($startTime);
                $endMin = $this->parseTimeToMinutes($endTime);

                if ($endMin <= $startMin) {
                    $endMin = $startMin + 90;
                }

                $dayIntervals[$dayKey][] = [$startMin, $endMin];
                $activeDays[$dayKey] = true;
            }

            foreach ($dayIntervals as $intervals) {
                usort($intervals, static fn (array $a, array $b): int => $a[0] <=> $b[0]);
                $merged = [];

                foreach ($intervals as $interval) {
                    if ([] === $merged) {
                        $merged[] = $interval;
                    } else {
                        $lastIdx = count($merged) - 1;

                        if ($interval[0] <= $merged[$lastIdx][1]) {
                            $merged[$lastIdx][1] = max($merged[$lastIdx][1], $interval[1]);
                        } else {
                            $merged[] = $interval;
                        }
                    }
                }

                $weeklySessions += count($merged);

                foreach ($merged as $interval) {
                    $totalWeeklyMinutes += ($interval[1] - $interval[0]);
                }
            }
        }

        $activeDayKeys = array_keys($activeDays);
        usort(
            $activeDayKeys,
            static fn (string $a, string $b): int => (CenterLearningModeConstants::WEEKDAY_ISO_MAP[$a] ?? 99) <=> (CenterLearningModeConstants::WEEKDAY_ISO_MAP[$b] ?? 99)
        );

        return [
            'total_classes' => $totalClasses,
            'in_period_classes_count' => $inPeriodClassesCount,
            'today_classes_count' => $todayClassesCount,
            'today_sessions_count' => $todaySessions ? $todaySessions->count() : 0,
            'online_count' => $onlineCount,
            'offline_count' => $offlineCount,
            'classes_using_created_count' => $classesUsingCreatedCount,
            'weekly_sessions' => $weeklySessions,
            'weekly_hours' => round($totalWeeklyMinutes / 60, 1),
            'active_days_count' => count($activeDayKeys),
            'active_days_label' => !empty($activeDayKeys) ? implode(', ', $activeDayKeys) : 'Chưa xếp lịch',
            'total_completed_sessions' => $totalCompleted,
            'total_planned_sessions' => $totalPlanned,
            'total_extra_completed_sessions' => $totalExtraCompleted,
            'overall_progress_percent' => $overallProgress,
        ];
    }

    /**
     * Resolve stored weekly schedule labels grouped by time slot.
     *
     * @param string|null $scheduleJson
     *
     * @return array
     */
    private function resolveTeacherScheduleLabels(?string $scheduleJson): array
    {
        $schedule = $scheduleJson ? json_decode($scheduleJson, true) : null;

        if (!is_array($schedule)) {
            return [];
        }

        $weekdayOrder = CenterLearningModeConstants::WEEKDAY_ISO_MAP;
        $groups = [];

        foreach ($schedule as $slot) {
            if (!is_array($slot)) {
                continue;
            }

            $rawDay = trim((string)($slot['thu'] ?? ''));
            $day = $this->normalizeScheduleWeekday($rawDay);

            if (!isset($weekdayOrder[$day])) {
                continue;
            }

            $shift = trim((string)($slot['ca'] ?? ''));
            $start = substr((string)($slot['gio_bat_dau'] ?? ''), 0, 5);
            $end = substr((string)($slot['gio_ket_thuc'] ?? ''), 0, 5);

            if ('' !== $start && '' !== $end) {
                $timeLabel = $start . ' - ' . $end;
            } elseif ('' !== $start) {
                $timeLabel = $start;
            } elseif ('' !== $shift) {
                $timeLabel = $shift;
            } else {
                $timeLabel = '';
            }

            $groupKey = $timeLabel;

            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = [
                    'time_label' => $timeLabel,
                    'start_time' => $start,
                    'days' => [],
                ];
            }

            if (!in_array($day, $groups[$groupKey]['days'], true)) {
                $groups[$groupKey]['days'][] = $day;
            }
        }

        $result = [];

        foreach ($groups as $group) {
            usort($group['days'], static fn (string $a, string $b): int => ($weekdayOrder[$a] ?? 99) <=> ($weekdayOrder[$b] ?? 99));
            $earliestDayOrder = $weekdayOrder[$group['days'][0]] ?? 99;
            $daysStr = implode(', ', $group['days']);
            $label = '' !== $group['time_label'] ? $daysStr . ' (' . $group['time_label'] . ')' : $daysStr;

            $result[] = [
                'label' => $label,
                'day_order' => $earliestDayOrder,
                'time' => $group['start_time'],
            ];
        }

        usort(
            $result,
            static fn (array $a, array $b): int => [$a['day_order'], $a['time']] <=> [$b['day_order'], $b['time']]
        );

        return array_column($result, 'label');
    }

    /**
     * Format a class date range.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     *
     * @return string
     */
    private function formatTeacherClassDateRange(?string $startDate, ?string $endDate): string
    {
        if (!$startDate && !$endDate) {
            return '';
        }

        $start = $startDate ? Carbon::parse($startDate)->format('d/m/Y') : '?';
        $end = $endDate ? Carbon::parse($endDate)->format('d/m/Y') : '?';

        return $start . ' - ' . $end;
    }

    /**
     * Map a teacher calendar session for display.
     *
     * @param stdClass $session
     * @param Collection $studentsByClass
     * @param array $colorMap
     *
     * @return array
     */
    private function mapTeacherCalendarSession(
        stdClass $session,
        Collection $studentsByClass,
        array $colorMap
    ): array {
        $isOnline = CenterLearningModeConstants::ONLINE_MODE === (string)$session->learning_mode;
        $meetingView = $isOnline
            ? $this->meetingAccessService->getSessionViewData(
                $session,
                CenterMeetingAccessConstants::ROLE_TEACHER,
                null,
                false,
                'gv.center.classroom.join'
            )
            : $this->buildOfflineCalendarAccess($session);
        $students = $studentsByClass->get((int)$session->center_lhp_id, collect());
        $studentLabels = $students->map(static function (stdClass $student): string {
            $name = trim(($student->hodem ?? '') . ' ' . ($student->ten ?? ''));

            return trim((string)$student->masv . ' - ' . $name, ' -');
        })->values();
        $status = (string)($meetingView['access']['status'] ?? 'upcoming');
        $statusLabel = CenterTimetableConstants::SESSION_STATUS_LABELS[$status]
            ?? CenterTimetableConstants::SESSION_STATUS_LABELS['upcoming'];

        try {
            $sessDate = Carbon::parse($session->ngay_hoc)->toDateString();
            $isLeaveApproved = DB::table('table_center_gv_baonghi')
                ->where('center_lhp_id', (int)$session->center_lhp_id)
                ->where('ngay_nghi', $sessDate)
                ->where('huy', false)
                ->whereIn('trang_thai', ['da_duyet', 'dong_y', 'approved'])
                ->where(function (Builder $query) use ($session): void {
                    $query->whereNull('session_id')
                        ->orWhere(function (Builder $sessionQuery) use ($session): void {
                            $sessionQuery->where('session_id', (int)$session->id)
                                ->where('session_type', CenterLearningModeConstants::ONLINE_MODE === ($session->learning_mode ?? null) ? 'online' : 'offline');
                        });
                })
                ->exists();

            if ($isLeaveApproved || ($session->trang_thai ?? '') === 'teacher_off' || ($session->trang_thai ?? '') === 'off') {
                $status = 'leave';
                $statusLabel = '🚫 Đã báo nghỉ';
            }
        } catch (Throwable $e) {
        }

        return [
            'id' => (int)$session->id,
            'class_id' => (int)$session->center_lhp_id,
            'class_name' => (string)$session->ten_lop,
            'class_code' => (string)($session->ma_lop ?? ''),
            'class_url' => route('center.gv.lophoc.detail', ['id' => (int)$session->center_lhp_id]),
            'date' => Carbon::parse($session->ngay_hoc)->toDateString(),
            'date_label' => Carbon::parse($session->ngay_hoc)->format('d/m/Y'),
            'start_time' => substr((string)$session->gio_bat_dau, 0, 5),
            'end_time' => substr((string)$session->gio_ket_thuc, 0, 5),
            'slot_key' => (int)substr((string)$session->gio_bat_dau, 0, 2),
            'subject_name' => (string)($session->tenhocphan ?? ''),
            'room' => (string)($session->phong ?? ''),
            'learning_mode' => (string)$session->learning_mode,
            'learning_mode_label' => $isOnline ? 'Trực tuyến' : 'Trực tiếp',
            'student_count' => $studentLabels->count(),
            'student_summary' => $this->buildStudentSummary($studentLabels),
            'meeting_view' => $meetingView,
            'status' => $status,
            'status_label' => $statusLabel,
            'is_bu' => !empty($session->is_bu),
            'student_leave_label' => $session->student_leave_label ?? null,
            'student_leave_title' => $session->student_leave_title ?? null,
            'color_class' => 'leave' === $status ? 'teacher-session-leave' : ($colorMap[(int)$session->center_lhp_id] ?? ''),
        ];
    }

    /**
     * Build a short student list for a calendar card.
     *
     * @param Collection $studentLabels
     *
     * @return string
     */
    private function buildStudentSummary(Collection $studentLabels): string
    {
        if ($studentLabels->isEmpty()) {
            return 'Chưa có học viên';
        }

        $visibleLabels = $studentLabels->take(3)->implode(', ');
        $remaining = $studentLabels->count() - 3;

        return $remaining > 0
            ? $visibleLabels . ' +' . $remaining
            : $visibleLabels;
    }

    /**
     * Build calendar colors by class identifier.
     *
     * @param array $classIds
     *
     * @return array
     */
    private function buildTeacherCalendarColorMap(array $classIds): array
    {
        $colorMap = [];

        foreach (array_values(array_unique($classIds)) as $index => $classId) {
            $colorMap[(int)$classId] = CenterTimetableConstants::CALENDAR_COLOR_CLASSES[
                $index % count(CenterTimetableConstants::CALENDAR_COLOR_CLASSES)
            ];
        }

        return $colorMap;
    }

    /**
     * Build monthly calendar days with their sessions.
     *
     * @param Carbon $monthStart
     * @param Carbon $monthEnd
     * @param Collection $sessions
     *
     * @return array
     */
    private function buildMonthDays(Carbon $monthStart, Carbon $monthEnd, Collection $sessions): array
    {
        $sessionsByDate = $sessions->groupBy('date');
        $cursor = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $lastDate = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);
        $days = [];

        while ($cursor->lte($lastDate)) {
            $date = $cursor->toDateString();
            $sessionList = $sessionsByDate->get($date, collect())->values()->all();
            $sessionCount = count($sessionList);
            $days[] = [
                'date' => $date,
                'day' => $cursor->day,
                'is_current_month' => $cursor->month === $monthStart->month,
                'is_today' => $cursor->isToday(),
                'label' => $cursor->format('d/m/Y'),
                'session_count' => $sessionCount,
                'visible_sessions' => array_slice($sessionList, 0, 2),
                'has_more_sessions' => $sessionCount > 2,
                'sessions' => $sessionList,
            ];
            $cursor->addDay();
        }

        return $days;
    }

    /**
     * Build weekly calendar headers.
     *
     * @param Carbon $weekStart
     *
     * @return array
     */
    private function buildWeekHeaders(Carbon $weekStart): array
    {
        $headers = [];

        foreach (CenterTimetableConstants::DAY_LABELS as $index => $dayName) {
            $date = $weekStart->copy()->addDays($index);
            $headers[] = [
                'name' => $dayName,
                'date' => $date->format('d/m'),
                'value' => $date->toDateString(),
                'is_today' => $date->isToday(),
            ];
        }

        return $headers;
    }

    /**
     * Build weekly rows from dynamic session hours.
     *
     * @param Carbon $weekStart
     * @param Collection $sessions
     *
     * @return array
     */
    private function buildWeekRows(Carbon $weekStart, Collection $sessions): array
    {
        $rows = [];

        foreach ($this->buildTimeSlots($sessions) as $slot) {
            $hour = (int)substr($slot, 0, 2);
            $days = [];

            for ($dayIndex = 0; $dayIndex < 7; $dayIndex++) {
                $date = $weekStart->copy()->addDays($dayIndex)->toDateString();
                $days[] = $sessions
                    ->where('date', $date)
                    ->where('slot_key', $hour)
                    ->values()
                    ->all();
            }

            $rows[] = [
                'label' => $slot,
                'days' => $days,
            ];
        }

        return $rows;
    }

    /**
     * Build hourly slots covering the actual session range.
     *
     * @param Collection $sessions
     *
     * @return array
     */
    private function buildTimeSlots(Collection $sessions): array
    {
        if ($sessions->isEmpty()) {
            return [];
        }

        $firstHour = 23;
        $lastHour = 0;

        foreach ($sessions as $session) {
            try {
                $start = Carbon::createFromFormat('H:i', $session['start_time']);
                $end = Carbon::createFromFormat('H:i', $session['end_time']);
            } catch (Throwable) {
                continue;
            }

            $firstHour = min($firstHour, $start->hour);
            $endHour = $end->hour + ($end->minute > 0 ? 1 : 0);
            $lastHour = max($lastHour, max($endHour, $start->hour + 1));
        }

        if (23 === $firstHour) {
            return [];
        }

        $slots = [];

        for ($hour = $firstHour; $hour < $lastHour; $hour++) {
            $slots[] = sprintf('%02d:00-%02d:00', $hour, $hour + 1);
        }

        return $slots;
    }

    /**
     * Resolve a user-provided date or use a fallback.
     *
     * @param mixed $value
     * @param Carbon|null $fallback
     *
     * @return Carbon
     */
    private function resolveDate(mixed $value, ?Carbon $fallback = null): Carbon
    {
        if (is_string($value) && '' !== trim($value)) {
            try {
                return Carbon::parse($value);
            } catch (Throwable) {
                return ($fallback ?? Carbon::now())->copy();
            }
        }

        return ($fallback ?? Carbon::now())->copy();
    }

    /**
     * Resolve a month filter to its first day.
     *
     * @param mixed $value
     *
     * @return Carbon
     */
    private function resolveMonth(mixed $value): Carbon
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', $value)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $value . '-01');
            } catch (Throwable) {
                return Carbon::now()->startOfMonth();
            }
        }

        return Carbon::now()->startOfMonth();
    }

    /**
     * Format a teacher calendar date label.
     *
     * @param string $date
     *
     * @return string
     */
    private function formatTeacherDateLabel(string $date): string
    {
        $carbonDate = Carbon::parse($date);

        return (CenterTimetableConstants::DAY_LABELS[$carbonDate->dayOfWeekIso - 1] ?? '')
            . ', ' . $carbonDate->format('d/m/Y');
    }

    /**
     * Build a weekly timetable URL with active filters.
     *
     * @param string $week
     * @param string $mode
     * @param string $date
     * @param array $calendar
     *
     * @return string
     */
    private function buildWeeklyUrl(string $week, string $mode, string $date, array $calendar): string
    {
        return route('center.gv.tkb_tuan', array_filter([
            'week' => $week,
            'mode' => $mode,
            'date' => $date,
            'search' => $calendar['search'] ?? null,
            'class_id' => $calendar['class_id'] ?? null,
        ], static fn ($value): bool => null !== $value && '' !== $value));
    }

    /**
     * Build a monthly timetable URL with active filters.
     *
     * @param Carbon $month
     * @param array $calendar
     *
     * @return string
     */
    private function buildMonthlyUrl(Carbon $month, array $calendar): string
    {
        return route('center.gv.tkb_thang', array_filter([
            'month' => $month->format('Y-m'),
            'search' => $calendar['search'] ?? null,
            'class_id' => $calendar['class_id'] ?? null,
        ], static fn ($value): bool => null !== $value && '' !== $value));
    }

    /**
     * Build a non-interactive access payload for an offline session.
     *
     * @param stdClass $session
     *
     * @return array
     */
    private function buildOfflineCalendarAccess(stdClass $session): array
    {
        return [
            'join_url' => null,
            'is_closed' => $this->meetingAccessService->isClosed($session),
            'access' => [
                'accessible' => false,
                'status' => 'upcoming',
                'message' => '',
            ],
        ];
    }

    /**
     * Resolve planned, completed and extra sessions of a class the same way on every teacher page.
     *
     * @param object $class
     * @param int $createdCount
     * @param int $attendedCount
     *
     * @return array{planned: int, completed: int, extra_completed: int, source: string, explanation: string}
     */
    private function resolveSessionProgress(object $class, int $createdCount, int $attendedCount): array
    {
        $configuredCount = (int)($class->program_session_count ?? 0)
            ?: (int)($class->course_session_count ?? 0)
            ?: (int)($class->subject_session_count ?? 0);

        if ($configuredCount > 0) {
            $planned = $configuredCount;
            $source = 'program';
            $explanation = 'Kế hoạch chương trình (' . $planned . ' buổi)';
        } elseif ($createdCount > 0) {
            $planned = $createdCount;
            $source = 'created';
            $explanation = 'Tính theo ' . $planned . ' buổi đã tạo (do chương trình chưa cấu hình số buổi)';
        } elseif ($attendedCount > 0) {
            $planned = $attendedCount;
            $source = 'created';
            $explanation = 'Tính theo ' . $planned . ' buổi đã điểm danh (do chương trình chưa cấu hình số buổi)';
        } else {
            $planned = 0;
            $source = 'none';
            $explanation = 'Chưa cấu hình số buổi chương trình và chưa tạo buổi học';
        }

        return [
            'planned' => $planned,
            'completed' => $planned > 0 ? min($attendedCount, $planned) : 0,
            'extra_completed' => $planned > 0 ? max(0, $attendedCount - $planned) : 0,
            'source' => $source,
            'explanation' => $explanation,
        ];
    }
}

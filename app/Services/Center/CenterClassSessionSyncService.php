<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassSessionRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Throwable;

class CenterClassSessionSyncService
{
    public function __construct(
        private readonly CenterClassSessionRepository $sessionRepository
    ) {
    }

    /**
     * Generate all configured sessions for a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function generate(int $classId): array
    {
        return $this->synchronize($classId, false);
    }

    /**
     * Synchronize future sessions while preserving class history.
     *
     * @param int $classId
     *
     * @return array
     */
    public function synchronizeFuture(int $classId): array
    {
        return $this->synchronize($classId, true);
    }

    /**
     * Synchronize configured sessions.
     *
     * @param int $classId
     * @param bool $preserveHistory
     *
     * @return array
     */
    private function synchronize(int $classId, bool $preserveHistory): array
    {
        return $this->sessionRepository->transaction(function () use ($classId, $preserveHistory): array {
            $class = $this->sessionRepository->findClassForUpdate($classId);

            if (!$class) {
                return $this->emptyResult();
            }

            $config = $this->sessionRepository->findClassroomConfig($classId);
            $platform = $config->room_type ?? MeetingPlatformConstants::EXTERNAL;
            $fixedMeetingUrl = MeetingPlatformConstants::ZOOM === $platform && !empty($config->zoom_link)
                ? $config->zoom_link
                : null;
            $scheduleContext = $this->buildScheduleContext($class);

            if (null === $scheduleContext) {
                return [
                    'created' => 0,
                    'platform' => $platform,
                    'fixed_meeting_url' => $fixedMeetingUrl,
                ];
            }

            $now = Carbon::now();
            $onlineSessions = $this->sessionRepository->getOnlineSessionsForUpdate($classId);
            $offlineSessions = $this->sessionRepository->getOfflineSessionsForUpdate($classId);
            $manualSessionKeys = [
                CenterLearningModeConstants::ONLINE_MODE => $this->getManualSessionKeys($onlineSessions),
                CenterLearningModeConstants::OFFLINE_MODE => $this->getManualSessionKeys($offlineSessions),
            ];
            $expectedSessions = $this->buildExpectedSessions(
                $class,
                $platform,
                $fixedMeetingUrl,
                $manualSessionKeys,
                $scheduleContext
            );

            $onlineCreated = $this->reconcileSessions(
                $classId,
                $onlineSessions,
                $expectedSessions[CenterLearningModeConstants::ONLINE_MODE],
                $platform,
                $fixedMeetingUrl,
                $now,
                $preserveHistory,
                CenterLearningModeConstants::ONLINE_MODE,
                $scheduleContext['configs'][CenterLearningModeConstants::ONLINE_MODE]['effective_date']
            );
            $offlineCreated = $this->reconcileSessions(
                $classId,
                $offlineSessions,
                $expectedSessions[CenterLearningModeConstants::OFFLINE_MODE],
                $platform,
                $fixedMeetingUrl,
                $now,
                $preserveHistory,
                CenterLearningModeConstants::OFFLINE_MODE,
                $scheduleContext['configs'][CenterLearningModeConstants::OFFLINE_MODE]['effective_date']
            );

            return [
                'created' => $onlineCreated + $offlineCreated,
                'platform' => $platform,
                'fixed_meeting_url' => $fixedMeetingUrl,
            ];
        });
    }

    /**
     * Reconcile stored sessions against the expected schedule.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $expectedSessions
     * @param string $platform
     * @param string|null $fixedMeetingUrl
     * @param Carbon $now
     * @param bool $preserveHistory
     * @param string $learningMode
     * @param string $effectiveDate
     *
     * @return int
     */
    private function reconcileSessions(
        int $classId,
        Collection $sessions,
        array $expectedSessions,
        string $platform,
        ?string $fixedMeetingUrl,
        Carbon $now,
        bool $preserveHistory,
        string $learningMode,
        string $effectiveDate
    ): int {
        $sessionsByKey = $sessions->groupBy(function (object $session): string {
            return $this->buildSessionKey(
                (string)$session->ngay_hoc,
                (string)$session->gio_bat_dau,
                (string)$session->gio_ket_thuc
            );
        });
        $matchedSessionIds = [];
        $insertRows = [];
        $updateRows = [];
        $cancelSessionIds = [];
        $timestamp = $now->copy();

        foreach ($expectedSessions as $sessionKey => $expectedSession) {
            $storedSessions = $sessionsByKey->get($sessionKey, collect());
            $storedSession = $this->selectStoredSession($storedSessions, $learningMode);

            if ($storedSession) {
                $matchedSessionIds[(int)$storedSession->id] = true;
                $canUpdate = $this->cancelledStatus($learningMode) !== $storedSession->trang_thai
                    && $this->isMutableFutureSession($storedSession, $now);

                if ($this->isAutomaticSession($storedSession)
                    && ($canUpdate
                        || $this->isRestorableSystemCancellation($storedSession, $now, $learningMode))) {
                    $dateColumn = CenterLearningModeConstants::OFFLINE_MODE === $learningMode
                        ? 'ngay'
                        : 'ngay_hoc';
                    $updateRows[] = array_merge(
                        [
                            'id' => (int)$storedSession->id,
                            'center_lhp_id' => $classId,
                            $dateColumn => $expectedSession['ngay_hoc'],
                        ],
                        $this->buildSessionUpdate(
                            $storedSession,
                            $expectedSession,
                            $platform,
                            $fixedMeetingUrl,
                            $timestamp,
                            $learningMode
                        )
                    );
                }

                continue;
            }

            if ($preserveHistory && $this->hasExpectedSessionEnded($expectedSession, $now)) {
                continue;
            }

            $insertRows[] = $this->buildSessionInsert($classId, $expectedSession, $timestamp, $learningMode);
        }

        $cancelledStatus = $this->cancelledStatus($learningMode);

        foreach ($sessions as $session) {
            $sessionDate = CenterLearningModeConstants::OFFLINE_MODE === $learningMode
                ? (string)($session->ngay ?? '')
                : (string)($session->ngay_hoc ?? '');

            if (isset($matchedSessionIds[(int)$session->id])
                || !$this->isAutomaticSession($session)
                || !$this->isMutableFutureSession($session, $now)
                || ('' !== $sessionDate && $sessionDate < $effectiveDate)
                || $cancelledStatus === $session->trang_thai) {
                continue;
            }

            $cancelSessionIds[] = (int)$session->id;
        }

        $this->persistSessionChanges($updateRows, $cancelSessionIds, $insertRows, $timestamp, $learningMode);

        return count($insertRows);
    }

    /**
     * Build expected sessions for every configured schedule slot.
     *
     * @param object $class
     * @param string $platform
     * @param string|null $fixedMeetingUrl
     * @param array $manualSessionKeys
     * @param array $scheduleContext
     *
     * @return array
     */
    private function buildExpectedSessions(
        object $class,
        string $platform,
        ?string $fixedMeetingUrl,
        array $manualSessionKeys,
        array $scheduleContext
    ): array {
        $expected = $this->emptyExpectedSessions();

        if (in_array(
            $class->trang_thai,
            CenterClassLifecycleConstants::STATUSES_WITHOUT_FUTURE_SESSIONS,
            true
        )) {
            return $expected;
        }

        $configs = $scheduleContext['configs'];
        $schedules = $scheduleContext['schedules'];
        $current = Carbon::parse($class->ngay_bat_dau)->startOfDay();
        $end = Carbon::parse($class->ngay_ket_thuc)->startOfDay();

        $offlineConfig = json_decode($class->cau_hinh_truc_tiep ?? '', true) ?: [];
        $teacherEmail = empty($schedules[CenterLearningModeConstants::OFFLINE_MODE])
            ? ''
            : $this->sessionRepository->findTeacherEmail(isset($class->id_gv) ? (int)$class->id_gv : null);

        $holidayDates = $this->sessionRepository->getHolidayDatesForClass(
            (int)$class->id,
            $current->format('Y-m-d'),
            $end->format('Y-m-d')
        );
        $createdByMode = [
            CenterLearningModeConstants::OFFLINE_MODE => count($manualSessionKeys[CenterLearningModeConstants::OFFLINE_MODE]),
            CenterLearningModeConstants::ONLINE_MODE => count($manualSessionKeys[CenterLearningModeConstants::ONLINE_MODE]),
        ];

        while ($current->lte($end)) {
            $date = $current->format('Y-m-d');

            if (isset($holidayDates[$date])) {
                $current->addDay();
                continue;
            }

            $weekday = $current->dayOfWeekIso;

            foreach ($schedules as $learningMode => $schedule) {
                $scheduleConfig = $configs[$learningMode];

                if ($date < $scheduleConfig['effective_date']) {
                    continue;
                }

                $isDetailedSchedule = CenterClassScheduleConstants::LAYOUT_DETAILED
                    === $scheduleConfig['schedule_layout'];
                $isCycleSchedule = CenterClassScheduleConstants::LAYOUT_CYCLE
                    === $scheduleConfig['schedule_layout'];

                if (!$isDetailedSchedule
                    && !$isCycleSchedule
                    && !$this->isRecurrenceWeek($current, $scheduleConfig)) {
                    continue;
                }

                if ($isDetailedSchedule) {
                    $dateSlots = $schedule[$date] ?? [];
                } elseif ($isCycleSchedule) {
                    $sourceDate = $this->getCycleSourceDate($current, $scheduleConfig);
                    $dateSlots = $schedule[$sourceDate] ?? [];
                } else {
                    $dateSlots = $schedule[$weekday] ?? [];
                }

                foreach ($dateSlots as $slot) {
                    $maxSessions = (int)($scheduleConfig['max_sessions'] ?? 0);

                    if ($maxSessions > 0 && $createdByMode[$learningMode] >= $maxSessions) {
                        continue;
                    }

                    $date = $current->format('Y-m-d');
                    $sessionKey = $this->buildSessionKey(
                        $date,
                        $slot['gio_bat_dau'],
                        $slot['gio_ket_thuc']
                    );

                    $expected[$learningMode][$sessionKey] = $this->buildExpectedSession(
                        $class,
                        $offlineConfig,
                        $teacherEmail,
                        $date,
                        $slot,
                        $platform,
                        $fixedMeetingUrl,
                        $learningMode
                    );

                    if (!isset($manualSessionKeys[$learningMode][$sessionKey])) {
                        $createdByMode[$learningMode]++;
                    }
                }
            }

            $current->addDay();
        }

        return $expected;
    }

    /**
     * Build and validate the scheduling context.
     *
     * @param object $class
     *
     * @return array|null
     */
    private function buildScheduleContext(object $class): ?array
    {
        if (in_array(
            $class->trang_thai,
            CenterClassLifecycleConstants::STATUSES_WITHOUT_FUTURE_SESSIONS,
            true
        )) {
            return [
                'configs' => $this->buildScheduleConfigs($class),
                'schedules' => $this->emptyExpectedSessions(),
            ];
        }

        if (empty($class->ngay_bat_dau) || empty($class->ngay_ket_thuc)) {
            return null;
        }

        $startDate = Carbon::parse($class->ngay_bat_dau)->startOfDay();
        $endDate = Carbon::parse($class->ngay_ket_thuc)->startOfDay();

        if ($startDate->gt($endDate)) {
            return null;
        }

        $configs = $this->buildScheduleConfigs($class);
        $schedules = $this->buildWeeklySchedules($class, $configs);
        $learningModes = $this->decodeLearningModes($class->loai_hinh_hoc ?? null, $configs);
        $automaticModes = array_filter(
            $learningModes,
            fn (string $learningMode): bool => CenterClassScheduleConstants::MODE_AUTOMATIC
                === $configs[$learningMode]['schedule_mode']
        );

        if (!empty($automaticModes)
            && empty(array_filter(
                $automaticModes,
                fn (string $learningMode): bool => !empty($schedules[$learningMode])
            ))) {
            return null;
        }

        return [
            'configs' => $configs,
            'schedules' => $schedules,
        ];
    }

    /**
     * Build normalized scheduling configuration by learning mode.
     *
     * @param object $class
     *
     * @return array
     */
    private function buildScheduleConfigs(object $class): array
    {
        return [
            CenterLearningModeConstants::OFFLINE_MODE => $this->normalizeScheduleConfig(
                json_decode($class->cau_hinh_truc_tiep ?? '', true) ?: [],
                $class->ngay_bat_dau ?? null
            ),
            CenterLearningModeConstants::ONLINE_MODE => $this->normalizeScheduleConfig(
                json_decode($class->cau_hinh_truc_tuyen ?? '', true) ?: [],
                $class->ngay_bat_dau ?? null
            ),
        ];
    }

    /**
     * Build weekly schedules by learning mode.
     *
     * @param object $class
     * @param array $configs
     *
     * @return array
     */
    private function buildWeeklySchedules(object $class, array $configs): array
    {
        $modes = $this->decodeLearningModes($class->loai_hinh_hoc ?? null, $configs);
        $schedules = $this->emptyExpectedSessions();

        foreach ($configs as $learningMode => $config) {
            if (!in_array($learningMode, $modes, true)
                || CenterClassScheduleConstants::MODE_MANUAL === $config['schedule_mode']) {
                continue;
            }

            if (in_array($config['schedule_layout'], [
                CenterClassScheduleConstants::LAYOUT_DETAILED,
                CenterClassScheduleConstants::LAYOUT_CYCLE,
            ], true)) {
                $schedules[$learningMode] = $this->normalizeDetailedSchedule($config['detailed_sessions'] ?? []);
                continue;
            }

            if (isset($config['lich_thu_gio']) && is_array($config['lich_thu_gio'])) {
                $schedules[$learningMode] = $this->normalizeScheduleSlots($config['lich_thu_gio']);
            }
        }

        if (empty($schedules[CenterLearningModeConstants::OFFLINE_MODE])
            && empty($schedules[CenterLearningModeConstants::ONLINE_MODE])
            && 1 === count($modes)) {
            $decodedSchedule = json_decode($class->lich_hoc ?? '', true);
            $schedules[$modes[0]] = CenterClassScheduleConstants::MODE_AUTOMATIC
                === $configs[$modes[0]]['schedule_mode'] && is_array($decodedSchedule)
                ? $this->normalizeScheduleSlots($decodedSchedule)
                : [];
        }

        return $schedules;
    }

    /**
     * Normalize one learning mode schedule configuration.
     *
     * @param array $config
     * @param string|null $classStartDate
     *
     * @return array
     */
    private function normalizeScheduleConfig(array $config, ?string $classStartDate): array
    {
        $mode = in_array(
            $config['schedule_mode'] ?? null,
            CenterClassScheduleConstants::ALLOWED_MODES,
            true
        ) ? $config['schedule_mode'] : CenterClassScheduleConstants::MODE_AUTOMATIC;
        $recurrence = (int)($config['recurrence_weeks'] ?? 1);

        if (!in_array($recurrence, CenterClassScheduleConstants::ALLOWED_RECURRENCES, true)) {
            $recurrence = 1;
        }

        $config['schedule_mode'] = $mode;
        $config['effective_date'] = $config['effective_date'] ?? $classStartDate;
        $config['recurrence_weeks'] = $recurrence;
        $config['max_sessions'] = max(0, (int)($config['max_sessions'] ?? 0));
        $config['schedule_layout'] = in_array(
            $config['schedule_layout'] ?? null,
            CenterClassScheduleConstants::ALLOWED_LAYOUTS,
            true
        ) ? $config['schedule_layout'] : CenterClassScheduleConstants::LAYOUT_RECURRING;

        return $config;
    }

    /**
     * Check whether a date belongs to the configured recurrence week.
     *
     * @param Carbon $date
     * @param array $config
     *
     * @return bool
     */
    private function isRecurrenceWeek(Carbon $date, array $config): bool
    {
        if (CenterClassScheduleConstants::MODE_MANUAL === $config['schedule_mode']) {
            return false;
        }

        $effectiveDate = Carbon::parse($config['effective_date'])->startOfDay();

        if ($date->lt($effectiveDate)) {
            return false;
        }

        $effectiveWeek = $effectiveDate->copy()->startOfWeek();
        $currentWeek = $date->copy()->startOfWeek();
        $weeks = $effectiveWeek->diffInWeeks($currentWeek);

        return 0 === $weeks % (int)$config['recurrence_weeks'];
    }

    /**
     * Resolve the matching source date inside a repeating multi-week cycle.
     *
     * @param Carbon $date
     * @param array $config
     *
     * @return string
     */
    private function getCycleSourceDate(Carbon $date, array $config): string
    {
        $effectiveWeek = Carbon::parse($config['effective_date'])->startOfWeek();
        $currentWeek = $date->copy()->startOfWeek();
        $cycleWeek = $effectiveWeek->diffInWeeks($currentWeek) % (int)$config['recurrence_weeks'];

        return $effectiveWeek
            ->copy()
            ->addWeeks($cycleWeek)
            ->addDays($date->dayOfWeekIso - 1)
            ->format('Y-m-d');
    }

    /**
     * Normalize and group schedule slots by weekday.
     *
     * @param array $slots
     *
     * @return array
     */
    private function normalizeScheduleSlots(array $slots): array
    {
        $schedule = [];

        foreach ($slots as $slot) {
            $weekday = CenterLearningModeConstants::WEEKDAY_ISO_MAP[$slot['thu'] ?? ''] ?? null;
            $startTime = $this->normalizeTime($slot['gio_bat_dau'] ?? $slot['bat_dau'] ?? null);
            $endTime = $this->normalizeTime($slot['gio_ket_thuc'] ?? $slot['ket_thuc'] ?? null);

            if (!$weekday || !$startTime || !$endTime || $startTime >= $endTime) {
                continue;
            }

            $slotKey = $startTime . '|' . $endTime;
            $schedule[$weekday][$slotKey] = [
                'gio_bat_dau' => $startTime,
                'gio_ket_thuc' => $endTime,
            ];
        }

        ksort($schedule);

        foreach ($schedule as &$weekdaySlots) {
            ksort($weekdaySlots);
            $weekdaySlots = array_values($weekdaySlots);
        }

        unset($weekdaySlots);

        return $schedule;
    }

    /**
     * Normalize and group detailed sessions by date.
     *
     * @param array $sessions
     *
     * @return array
     */
    private function normalizeDetailedSchedule(array $sessions): array
    {
        $schedule = [];

        foreach ($sessions as $session) {
            if (!is_array($session)) {
                continue;
            }

            $date = $this->normalizeDate($session['date'] ?? null);
            $startTime = $this->normalizeTime($session['bat_dau'] ?? null);
            $endTime = $this->normalizeTime($session['ket_thuc'] ?? null);

            if (!$date || !$startTime || !$endTime || $startTime >= $endTime) {
                continue;
            }

            $slotKey = $startTime . '|' . $endTime;
            $schedule[$date][$slotKey] = [
                'gio_bat_dau' => $startTime,
                'gio_ket_thuc' => $endTime,
            ];
        }

        ksort($schedule);

        foreach ($schedule as &$dateSlots) {
            ksort($dateSlots);
            $dateSlots = array_values($dateSlots);
        }

        unset($dateSlots);

        return $schedule;
    }

    /**
     * Decode enabled scheduled learning modes.
     *
     * @param mixed $value
     * @param array $configs
     *
     * @return array
     */
    private function decodeLearningModes(mixed $value, array $configs): array
    {
        $decoded = is_array($value) ? $value : json_decode((string)$value, true);
        $modes = is_array($decoded)
            ? array_values(array_intersect([
                CenterLearningModeConstants::OFFLINE_MODE,
                CenterLearningModeConstants::ONLINE_MODE,
            ], $decoded))
            : [];

        if (!empty($modes)) {
            return $modes;
        }

        foreach ($configs as $learningMode => $config) {
            if ((!empty($config['lich_thu_gio']) && is_array($config['lich_thu_gio']))
                || (!empty($config['detailed_sessions']) && is_array($config['detailed_sessions']))) {
                $modes[] = $learningMode;
            }
        }

        return $modes;
    }

    /**
     * Build an expected session for its learning mode.
     *
     * @param object $class
     * @param array $offlineConfig
     * @param string $teacherEmail
     * @param string $date
     * @param array $slot
     * @param string $platform
     * @param string|null $fixedMeetingUrl
     * @param string $learningMode
     *
     * @return array
     */
    private function buildExpectedSession(
        object $class,
        array $offlineConfig,
        string $teacherEmail,
        string $date,
        array $slot,
        string $platform,
        ?string $fixedMeetingUrl,
        string $learningMode
    ): array {
        $session = [
            'ngay_hoc' => $date,
            'gio_bat_dau' => $slot['gio_bat_dau'],
            'gio_ket_thuc' => $slot['gio_ket_thuc'],
        ];

        if (CenterLearningModeConstants::OFFLINE_MODE === $learningMode) {
            return array_merge($session, [
                'email_gv' => $teacherEmail,
                'phong_hoc' => $offlineConfig['phong_hoc'] ?? $class->phong ?? null,
                'created_by' => $class->created_by ?? 'system',
                'trang_thai' => CenterClassSessionConstants::OFFLINE_SESSION_STATUS_SCHEDULED,
                'schedule_source' => CenterClassScheduleConstants::SOURCE_AUTOMATIC,
            ]);
        }

        return array_merge($session, [
            'meeting_url' => $fixedMeetingUrl,
            'meeting_platform' => $platform,
            'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_PENDING,
            'schedule_source' => CenterClassScheduleConstants::SOURCE_AUTOMATIC,
        ]);
    }

    /**
     * Build a session insert row for its persistence table.
     *
     * @param int $classId
     * @param array $session
     * @param Carbon $timestamp
     * @param string $learningMode
     *
     * @return array
     */
    private function buildSessionInsert(
        int $classId,
        array $session,
        Carbon $timestamp,
        string $learningMode
    ): array {
        $data = array_merge($session, [
            'center_lhp_id' => $classId,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        if (CenterLearningModeConstants::ONLINE_MODE === $learningMode) {
            return $data;
        }

        $data['ngay'] = $data['ngay_hoc'];
        unset($data['ngay_hoc']);

        return $data;
    }

    /**
     * Persist batched session changes for one learning mode.
     *
     * @param array $updateRows
     * @param array $cancelSessionIds
     * @param array $insertRows
     * @param Carbon $timestamp
     * @param string $learningMode
     *
     * @return void
     */
    private function persistSessionChanges(
        array $updateRows,
        array $cancelSessionIds,
        array $insertRows,
        Carbon $timestamp,
        string $learningMode
    ): void {
        if (CenterLearningModeConstants::OFFLINE_MODE === $learningMode) {
            if (!empty($updateRows)) {
                $this->sessionRepository->updateOfflineSessions($updateRows);
            }

            if (!empty($cancelSessionIds)) {
                $this->sessionRepository->deleteOfflineSessions($cancelSessionIds);
            }

            if (!empty($insertRows)) {
                $this->sessionRepository->insertOfflineSessions($insertRows);
            }

            return;
        }

        if (!empty($updateRows)) {
            $this->sessionRepository->updateOnlineSessions($updateRows);
        }

        if (!empty($cancelSessionIds)) {
            $this->sessionRepository->deleteOnlineSessions($cancelSessionIds);
        }

        if (!empty($insertRows)) {
            $this->sessionRepository->insertOnlineSessions($insertRows);
        }
    }

    /**
     * Get empty expected session groups.
     *
     * @return array
     */
    private function emptyExpectedSessions(): array
    {
        return [
            CenterLearningModeConstants::OFFLINE_MODE => [],
            CenterLearningModeConstants::ONLINE_MODE => [],
        ];
    }

    /**
     * Select the canonical stored session for a schedule slot.
     *
     * @param Collection $sessions
     * @param string $learningMode
     *
     * @return object|null
     */
    private function selectStoredSession(Collection $sessions, string $learningMode): ?object
    {
        $cancelledStatus = $this->cancelledStatus($learningMode);

        return $sessions
            ->sortBy(function (object $session) use ($cancelledStatus): string {
                $cancelledPriority = $cancelledStatus === $session->trang_thai
                    ? '1'
                    : '0';

                return $cancelledPriority . '|' . str_pad((string)$session->id, 20, '0', STR_PAD_LEFT);
            })
            ->first();
    }

    /**
     * Build a stable key for a dated schedule slot.
     *
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     *
     * @return string
     */
    private function buildSessionKey(string $date, string $startTime, string $endTime): string
    {
        return $date . '|' . ($this->normalizeTime($startTime) ?? $startTime)
            . '|' . ($this->normalizeTime($endTime) ?? $endTime);
    }

    /**
     * Normalize a schedule date.
     *
     * @param mixed $date
     *
     * @return string|null
     */
    private function normalizeDate(mixed $date): ?string
    {
        if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return null;
        }

        try {
            $normalized = Carbon::createFromFormat('!Y-m-d', $date);
        } catch (Throwable) {
            return null;
        }

        return $normalized && $normalized->format('Y-m-d') === $date ? $date : null;
    }

    /**
     * Normalize a schedule time for comparison and persistence.
     *
     * @param string|null $time
     *
     * @return string|null
     */
    private function normalizeTime(?string $time): ?string
    {
        $time = trim((string)$time);

        if (!preg_match('/^(\d{2}):(\d{2})(?::(\d{2}))?$/', $time, $matches)) {
            return null;
        }

        $hour = (int)$matches[1];
        $minute = (int)$matches[2];
        $second = isset($matches[3]) ? (int)$matches[3] : 0;

        if ($hour > 23 || $minute > 59 || $second > 59) {
            return null;
        }

        return sprintf('%02d:%02d:%02d', $hour, $minute, $second);
    }

    /**
     * Build update data for a matching session.
     *
     * @param object $storedSession
     * @param array $expectedSession
     * @param string $platform
     * @param string|null $fixedMeetingUrl
     * @param Carbon $timestamp
     * @param string $learningMode
     *
     * @return array
     */
    private function buildSessionUpdate(
        object $storedSession,
        array $expectedSession,
        string $platform,
        ?string $fixedMeetingUrl,
        Carbon $timestamp,
        string $learningMode
    ): array {
        if (CenterLearningModeConstants::OFFLINE_MODE === $learningMode) {
            return [
                'email_gv' => $expectedSession['email_gv'],
                'gio_bat_dau' => $expectedSession['gio_bat_dau'],
                'gio_ket_thuc' => $expectedSession['gio_ket_thuc'],
                'phong_hoc' => $expectedSession['phong_hoc'],
                'link_meeting' => null,
                'trang_thai' => CenterClassSessionConstants::OFFLINE_SESSION_STATUS_SCHEDULED,
                'schedule_source' => CenterClassScheduleConstants::SOURCE_AUTOMATIC,
                'updated_at' => $timestamp,
            ];
        }

        $data = [
            'gio_bat_dau' => $expectedSession['gio_bat_dau'],
            'gio_ket_thuc' => $expectedSession['gio_ket_thuc'],
            'meeting_platform' => $platform,
            'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_PENDING,
            'schedule_source' => CenterClassScheduleConstants::SOURCE_AUTOMATIC,
            'updated_at' => $timestamp,
        ];

        if (in_array($platform, CenterClassSessionConstants::PLATFORMS_WITH_DYNAMIC_URL, true)) {
            $data['meeting_url'] = null;
        } elseif (MeetingPlatformConstants::ZOOM === $platform && $fixedMeetingUrl) {
            $data['meeting_url'] = $fixedMeetingUrl;
        } else {
            $data['meeting_url'] = $storedSession->meeting_url;
        }

        return $data;
    }

    /**
     * Check whether a stored session can be synchronized.
     *
     * @param object $session
     * @param Carbon $now
     *
     * @return bool
     */
    private function isMutableFutureSession(object $session, Carbon $now): bool
    {
        if (!empty($session->actual_start_at ?? null)
            || in_array($session->trang_thai, CenterClassSessionConstants::IMMUTABLE_SESSION_STATUSES, true)) {
            return false;
        }

        $startTime = $this->normalizeTime($session->gio_bat_dau ?? null);

        if (!$startTime) {
            return false;
        }

        return Carbon::parse($session->ngay_hoc . ' ' . $startTime)->gt($now);
    }

    /**
     * Check whether an online session cancelled by synchronization can be restored.
     *
     * @param object $session
     * @param Carbon $now
     * @param string $learningMode
     *
     * @return bool
     */
    private function isRestorableSystemCancellation(object $session, Carbon $now, string $learningMode): bool
    {
        if (CenterLearningModeConstants::ONLINE_MODE !== $learningMode
            || $this->cancelledStatus($learningMode) !== $session->trang_thai
            || !empty($session->actual_start_at ?? null)
            || str_contains((string)($session->ghi_chu ?? ''), '[cancelled_schedule_slot]')) {
            return false;
        }

        $startTime = $this->normalizeTime($session->gio_bat_dau ?? null);

        if (!$startTime) {
            return false;
        }

        return Carbon::parse($session->ngay_hoc . ' ' . $startTime)->gt($now);
    }

    /**
     * Check whether a session is managed by automatic synchronization.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isAutomaticSession(object $session): bool
    {
        return CenterClassScheduleConstants::SOURCE_AUTOMATIC
            === ($session->schedule_source ?? CenterClassScheduleConstants::SOURCE_AUTOMATIC);
    }

    /**
     * Get active manual session keys.
     *
     * @param Collection $sessions
     *
     * @return array
     */
    private function getManualSessionKeys(Collection $sessions): array
    {
        $keys = [];

        foreach ($sessions as $session) {
            if ($this->isAutomaticSession($session)
                || $this->isExtraSession($session)
                || in_array($session->trang_thai, [
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                ], true)) {
                continue;
            }

            $keys[$this->buildSessionKey(
                (string)$session->ngay_hoc,
                (string)$session->gio_bat_dau,
                (string)$session->gio_ket_thuc
            )] = true;
        }

        return $keys;
    }

    /**
     * Check whether a manual session is an extra or make-up session.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isExtraSession(object $session): bool
    {
        return !empty($session->is_bu)
            || str_contains((string)($session->ghi_chu ?? ''), '[is_bu]');
    }

    /**
     * Check whether an expected session has already ended, so a session still in progress is created.
     *
     * @param array $session
     * @param Carbon $now
     *
     * @return bool
     */
    private function hasExpectedSessionEnded(array $session, Carbon $now): bool
    {
        $endTime = $session['gio_ket_thuc'] ?? null;

        if (empty($endTime)) {
            return !Carbon::parse($session['ngay_hoc'] . ' ' . $session['gio_bat_dau'])->gt($now);
        }

        return !Carbon::parse($session['ngay_hoc'] . ' ' . $endTime)->gt($now);
    }

    /**
     * Get the cancelled status for a learning mode.
     *
     * @param string $learningMode
     *
     * @return string
     */
    private function cancelledStatus(string $learningMode): string
    {
        return CenterLearningModeConstants::OFFLINE_MODE === $learningMode
            ? CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED
            : CenterClassSessionConstants::SESSION_STATUS_CANCELLED;
    }

    /**
     * Build an empty synchronization result.
     *
     * @return array
     */
    private function emptyResult(): array
    {
        return [
            'created' => 0,
            'platform' => MeetingPlatformConstants::EXTERNAL,
            'fixed_meeting_url' => null,
        ];
    }
}

<?php

namespace App\Services\Center;

use App\Constants\CenterClassStudentAssignmentConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassEnrollmentRepository;
use App\Repository\Center\CenterClassRepository;
use App\Support\CenterClassScheduleCycle;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use stdClass;

class CenterClassStudentAssignmentService
{
    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassEnrollmentRepository $enrollmentRepository
    ) {
    }

    /**
     * Normalize student identifiers.
     *
     * @param array $studentIds
     *
     * @return array
     */
    public function normalizeStudentIds(array $studentIds): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn (mixed $studentId): string => trim((string)$studentId),
            $studentIds
        ))));
    }

    /**
     * Validate that students exist and fit the configured capacity.
     *
     * @param array $studentIds
     * @param int $maximumStudents
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateRoster(array $studentIds, int $maximumStudents): array
    {
        $studentIds = $this->normalizeStudentIds($studentIds);
        $existingIds = $this->enrollmentRepository->filterExistingStudentIds($studentIds);
        $missingIds = array_values(array_diff($studentIds, $existingIds));

        if (!empty($missingIds)) {
            throw ValidationException::withMessages([
                'masv_select' => 'Học viên không tồn tại: ' . implode(', ', $missingIds),
            ]);
        }

        if ($maximumStudents > 0 && count($studentIds) > $maximumStudents) {
            throw ValidationException::withMessages([
                'masv_select' => 'Số học viên được chọn vượt quá mức tối đa đã cấu hình.',
            ]);
        }

        return $studentIds;
    }

    /**
     * Create a stable roster version.
     *
     * @param array $studentIds
     *
     * @return string
     */
    public function createRosterVersion(array $studentIds): string
    {
        $studentIds = $this->normalizeStudentIds($studentIds);
        sort($studentIds);

        return hash(
            CenterClassStudentAssignmentConstants::ROSTER_VERSION_ALGORITHM,
            implode("\n", $studentIds)
        );
    }

    /**
     * Validate schedule conflicts for an existing class.
     *
     * @param int $classId
     * @param array $studentIds
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateExistingClassSchedule(int $classId, array $studentIds): void
    {
        $studentIds = $this->normalizeStudentIds($studentIds);

        if (empty($studentIds)) {
            return;
        }

        $class = $this->enrollmentRepository->getClassSchedule($classId);

        if (!$class || !in_array(
            $class->room_type,
            [MeetingPlatformConstants::ZOOM, MeetingPlatformConstants::BBB],
            true
        )) {
            return;
        }

        $proposedSessions = $this->resolveClassSessions($classId, (array)$class);

        if (empty($proposedSessions)) {
            return;
        }

        $this->assertNoScheduleConflicts($classId, $studentIds, $proposedSessions);
    }

    /**
     * Validate students against proposed class sessions.
     *
     * @param int|null $classId
     * @param array $studentIds
     * @param array $proposedSessions
     * @param bool $allowScheduleConflicts
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateProposedSchedule(
        ?int $classId,
        array $studentIds,
        array $proposedSessions,
        bool $allowScheduleConflicts = false
    ): void {
        $studentIds = $this->normalizeStudentIds($studentIds);

        if ($allowScheduleConflicts || empty($studentIds) || empty($proposedSessions)) {
            return;
        }

        $this->assertNoScheduleConflicts($classId ?? 0, $studentIds, $proposedSessions);
    }

    /**
     * Add students to a class atomically.
     *
     * @param int $classId
     * @param array $studentIds
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function addStudents(int $classId, array $studentIds): int
    {
        $studentIds = $this->validateRoster($studentIds, 0);

        return $this->classRepository->transaction(function () use ($classId, $studentIds): int {
            $class = $this->lockClass($classId);
            $currentIds = $this->enrollmentRepository->getStudentIds($classId);
            $studentIdsToAdd = array_values(array_diff($studentIds, $currentIds));
            $maximumStudents = (int)$class->so_luong_toi_da;

            if ($maximumStudents > 0
                && count($currentIds) + count($studentIdsToAdd) > $maximumStudents
            ) {
                throw ValidationException::withMessages([
                    'masv_select' => 'Số học viên của lớp sẽ vượt quá sĩ số tối đa.',
                ]);
            }

            return $this->enrollmentRepository->upsertMany($classId, $studentIdsToAdd);
        });
    }

    /**
     * Remove a student from a class atomically.
     *
     * @param int $classId
     * @param string $studentId
     *
     * @throws ValidationException
     *
     * @return bool
     */
    public function removeStudent(int $classId, string $studentId): bool
    {
        return $this->classRepository->transaction(function () use ($classId, $studentId): bool {
            $this->lockClass($classId);

            return $this->enrollmentRepository->remove($classId, $studentId);
        });
    }

    /**
     * Synchronize a locked class roster.
     *
     * @param int $classId
     * @param array $desiredStudentIds
     * @param string $expectedVersion
     * @param int $maximumStudents
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function synchronizeLockedRoster(
        int $classId,
        array $desiredStudentIds,
        string $expectedVersion,
        int $maximumStudents
    ): void {
        $currentIds = $this->enrollmentRepository->getStudentIds($classId);

        if (!hash_equals($this->createRosterVersion($currentIds), $expectedVersion)) {
            throw ValidationException::withMessages([
                'masv_select' => 'Danh sách học viên vừa được thay đổi. Vui lòng tải lại trang.',
            ]);
        }

        if ($maximumStudents > 0 && count($currentIds) > $maximumStudents) {
            throw ValidationException::withMessages([
                'so_luong_toi_da' => 'Sĩ số tối đa không được thấp hơn số học viên hiện tại.',
            ]);
        }

        if ($maximumStudents > 0 && count($desiredStudentIds) > $maximumStudents) {
            throw ValidationException::withMessages([
                'masv_select' => 'Số học viên được chọn vượt quá mức tối đa đã cấu hình.',
            ]);
        }

        $studentIdsToAdd = array_values(array_diff($desiredStudentIds, $currentIds));
        $studentIdsToRemove = array_values(array_diff($currentIds, $desiredStudentIds));
        $this->enrollmentRepository->removeMany($classId, $studentIdsToRemove);
        $this->enrollmentRepository->upsertMany($classId, $studentIdsToAdd);
    }

    /**
     * Lock a class for enrollment changes.
     *
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return stdClass
     */
    private function lockClass(int $classId): stdClass
    {
        $class = $this->classRepository->findEnrollmentSettingsForUpdate($classId);

        if (!$class) {
            throw ValidationException::withMessages([
                'masv_select' => 'Lớp học không tồn tại hoặc đã bị xóa.',
            ]);
        }

        return $class;
    }

    /**
     * Resolve existing or configured class sessions.
     *
     * @param int $classId
     * @param array $class
     *
     * @return array
     */
    private function resolveClassSessions(int $classId, array $class): array
    {
        $sessions = $this->enrollmentRepository->getClassSessionSlots($classId)
            ->map(fn (object $session): array => [
                'date' => $session->ngay_hoc,
                'start' => $this->normalizeTime($session->gio_bat_dau),
                'end' => $this->normalizeTime($session->gio_ket_thuc),
            ])
            ->filter(fn (array $session): bool => $session['date'] && $session['start'] && $session['end'])
            ->values()
            ->all();

        return empty($sessions) ? $this->buildConfiguredSessions($class) : $sessions;
    }

    /**
     * Build session slots from class configuration.
     *
     * @param array $class
     *
     * @return array
     */
    private function buildConfiguredSessions(array $class): array
    {
        if (empty($class['ngay_bat_dau']) || empty($class['ngay_ket_thuc'])) {
            return [];
        }

        $onlineConfig = json_decode($class['cau_hinh_truc_tuyen'] ?? '', true) ?: [];

        if (CenterClassScheduleConstants::LAYOUT_CYCLE === ($onlineConfig['schedule_layout'] ?? null)) {
            return CenterClassScheduleCycle::expand(
                $onlineConfig,
                $class['ngay_bat_dau'],
                $class['ngay_ket_thuc']
            );
        }

        if (CenterClassScheduleConstants::LAYOUT_DETAILED === ($onlineConfig['schedule_layout'] ?? null)) {
            return collect($onlineConfig['detailed_sessions'] ?? [])
                ->filter(fn (mixed $session): bool => is_array($session)
                    && !empty($session['date'])
                    && $session['date'] >= $class['ngay_bat_dau']
                    && $session['date'] <= $class['ngay_ket_thuc'])
                ->map(fn (array $session): array => [
                    'date' => $session['date'],
                    'start' => $this->normalizeTime($session['bat_dau'] ?? null),
                    'end' => $this->normalizeTime($session['ket_thuc'] ?? null),
                ])
                ->filter(fn (array $session): bool => null !== $session['start'] && null !== $session['end'])
                ->values()
                ->all();
        }

        $schedule = $onlineConfig['lich_thu_gio'] ?? [];

        if (empty($schedule)) {
            $schedule = json_decode($class['lich_hoc'] ?? '', true) ?: [];
        }

        $scheduleByDay = [];

        foreach ($schedule as $slot) {
            $weekday = CenterLearningModeConstants::WEEKDAY_ISO_MAP[$slot['thu'] ?? null] ?? null;

            if (!$weekday) {
                continue;
            }

            $scheduleByDay[$weekday][] = [
                'start' => $this->normalizeTime($slot['bat_dau'] ?? $slot['gio_bat_dau'] ?? '08:00'),
                'end' => $this->normalizeTime($slot['ket_thuc'] ?? $slot['gio_ket_thuc'] ?? '10:00'),
            ];
        }

        $sessions = [];
        $current = Carbon::parse($class['ngay_bat_dau']);
        $end = Carbon::parse($class['ngay_ket_thuc']);

        while ($current->lte($end)) {
            foreach ($scheduleByDay[$current->dayOfWeekIso] ?? [] as $slot) {
                $sessions[] = [
                    'date' => $current->toDateString(),
                    'start' => $slot['start'],
                    'end' => $slot['end'],
                ];
            }

            $current->addDay();
        }

        return $sessions;
    }

    /**
     * Assert that students have no conflicting sessions.
     *
     * @param int $classId
     * @param array $studentIds
     * @param array $proposedSessions
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function assertNoScheduleConflicts(
        int $classId,
        array $studentIds,
        array $proposedSessions
    ): void {
        $dateSlots = [];
        $now = Carbon::now();

        foreach ($proposedSessions as $session) {
            if (Carbon::parse($session['date'] . ' ' . $session['end'])->lte($now)) {
                continue;
            }

            $dateSlots[$session['date']][] = $session;
        }

        if (empty($dateSlots)) {
            return;
        }

        $existingSessions = $this->enrollmentRepository->getStudentSessionsOnDates(
            $studentIds,
            array_keys($dateSlots),
            $classId
        );

        foreach ($existingSessions as $existingSession) {
            if (Carbon::parse($existingSession->ngay_hoc . ' ' . $existingSession->gio_ket_thuc)->lte($now)) {
                continue;
            }

            foreach ($dateSlots[$existingSession->ngay_hoc] ?? [] as $slot) {
                if ($this->timesOverlap(
                    $slot['start'],
                    $slot['end'],
                    $this->normalizeTime($existingSession->gio_bat_dau),
                    $this->normalizeTime($existingSession->gio_ket_thuc)
                )) {
                    throw ValidationException::withMessages([
                        'schedule_conflict' => sprintf(
                            'Học viên %s đã có lịch tại lớp %s ngày %s, %s-%s.',
                            $this->studentLabel($existingSession),
                            $existingSession->ten_lop,
                            Carbon::parse($existingSession->ngay_hoc)->format('d/m/Y'),
                            $this->normalizeTime($existingSession->gio_bat_dau),
                            $this->normalizeTime($existingSession->gio_ket_thuc)
                        ),
                    ]);
                }
            }
        }
    }

    /**
     * Build a readable student label.
     *
     * @param object $student
     *
     * @return string
     */
    private function studentLabel(object $student): string
    {
        $name = trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? ''));

        return $student->masv . ('' !== $name ? ' - ' . $name : '');
    }

    /**
     * Check whether two time ranges overlap.
     *
     * @param string|null $startA
     * @param string|null $endA
     * @param string|null $startB
     * @param string|null $endB
     *
     * @return bool
     */
    private function timesOverlap(
        ?string $startA,
        ?string $endA,
        ?string $startB,
        ?string $endB
    ): bool {
        if (!$startA || !$endA || !$startB || !$endB) {
            return false;
        }

        return $startA < $endB && $endA > $startB;
    }

    /**
     * Normalize a time value.
     *
     * @param string|null $time
     *
     * @return string|null
     */
    private function normalizeTime(?string $time): ?string
    {
        return $time ? substr($time, 0, 5) : null;
    }
}

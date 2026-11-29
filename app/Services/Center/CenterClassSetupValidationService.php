<?php

namespace App\Services\Center;

use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassSessionRepository;
use DateTimeImmutable;
use Illuminate\Validation\ValidationException;

class CenterClassSetupValidationService
{
    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassSessionRepository $sessionRepository
    ) {
    }

    /**
     * Validate class setup business rules.
     *
     * @param array $data
     * @param int|null $classId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validate(array $data, ?int $classId = null): void
    {
        $errors = [];

        $this->validateUniqueClassCode($errors, (string)($data['ma_lop'] ?? ''), $classId);
        $this->validateProgramSelections($errors, $data, $classId);
        $this->validateCompanySelection($errors, $data, $classId);
        $this->validateDateRange($errors, $data);
        $this->validateSelectedSchedules($errors, $data, $classId);
        $this->validateParticipantLimits($errors, $data);
        $this->validateScheduleCapacity($errors, $data, $classId);

        if (empty($errors)) {
            return;
        }

        throw ValidationException::withMessages($errors);
    }

    /**
     * Validate active class code uniqueness.
     *
     * @param array $errors
     * @param string $classCode
     * @param int|null $classId
     *
     * @return void
     */
    private function validateUniqueClassCode(array &$errors, string $classCode, ?int $classId): void
    {
        if ('' === $classCode || !$this->classRepository->classCodeExists($classCode, $classId)) {
            return;
        }

        $this->addError($errors, 'ma_lop', 'Mã lớp này đã tồn tại trong hệ thống.');
    }

    /**
     * Validate selected programs against the selected course.
     *
     * @param array $errors
     * @param array $data
     * @param int|null $classId
     *
     * @return void
     */
    private function validateProgramSelections(array &$errors, array $data, ?int $classId = null): void
    {
        $courseId = (int)($data['khoa_hoc_id'] ?? 0);
        $selectedPrograms = $this->normalizeIntegerIdentifiers($data['selected_programs'] ?? []);

        if (0 === $courseId || empty($selectedPrograms)) {
            return;
        }

        $courseProgramIds = $this->classRepository->getCourseProgramIds($courseId);

        if (null !== $classId) {
            $curriculum = $this->classRepository->getClassCurriculumSnapshot($classId);

            if (!empty($curriculum['program_ids'])) {
                $courseProgramIds = array_unique(array_merge($courseProgramIds, $curriculum['program_ids']));
            }
        }

        if (!empty(array_diff($selectedPrograms, $courseProgramIds))) {
            $this->addError(
                $errors,
                'selected_programs',
                'Chương trình học đã chọn không thuộc khóa học.'
            );
        }

        $positions = is_array($data['program_thu_tu'] ?? null) ? $data['program_thu_tu'] : [];
        $selectedPositions = [];

        foreach ($selectedPrograms as $programId) {
            $position = (int)($positions[$programId] ?? 0);

            if ($position < 1) {
                $this->addError(
                    $errors,
                    'program_thu_tu',
                    'Vui lòng nhập thứ tự cho mọi chương trình đã chọn.'
                );

                return;
            }

            $selectedPositions[] = $position;
        }

        if (count($selectedPositions) !== count(array_unique($selectedPositions))) {
            $this->addError(
                $errors,
                'program_thu_tu',
                'Thứ tự chương trình học không được trùng nhau.'
            );
        }
    }

    /**
     * Validate the selected company.
     *
     * @param array $errors
     * @param array $data
     * @param int|null $classId
     *
     * @return void
     */
    private function validateCompanySelection(array &$errors, array $data, ?int $classId): void
    {
        $companyId = (int)($data['doanh_nghiep_id'] ?? 0);

        if (0 === $companyId) {
            return;
        }

        $currentCompanyId = null;

        if (null !== $classId) {
            $currentCompanyId = $this->classRepository->getClassCompanyId($classId);
        }

        if (!$this->classRepository->companyCanBeSelected($companyId, $currentCompanyId)) {
            $this->addError(
                $errors,
                'doanh_nghiep_id',
                'Công ty đã chọn không còn hoạt động hoặc không tồn tại.'
            );
        }
    }

    /**
     * Validate date and weekly schedules for selected learning modes.
     *
     * @param array $errors
     * @param array $data
     * @param int|null $classId
     *
     * @return void
     */
    private function validateSelectedSchedules(array &$errors, array $data, ?int $classId = null): void
    {
        $modes = is_array($data['loai_hinh_hoc'] ?? null)
            ? array_filter($data['loai_hinh_hoc'], 'is_string')
            : [];
        $selectedScheduleInputs = array_filter(
            CenterLearningModeConstants::SCHEDULE_INPUTS,
            fn (string $mode): bool => in_array($mode, $modes, true),
            ARRAY_FILTER_USE_KEY
        );

        if (empty($selectedScheduleInputs)) {
            return;
        }

        $startDate = $this->parseDate($data['ngay_bat_dau'] ?? null);
        $endDate = $this->parseDate($data['ngay_ket_thuc'] ?? null);

        if (empty($data['ngay_bat_dau'])) {
            $this->addError(
                $errors,
                'ngay_bat_dau',
                'Vui lòng nhập ngày bắt đầu cho lớp có lịch học.'
            );
        }

        if (empty($data['ngay_ket_thuc'])) {
            $this->addError(
                $errors,
                'ngay_ket_thuc',
                'Vui lòng nhập ngày kết thúc cho lớp có lịch học.'
            );
        }

        foreach ($selectedScheduleInputs as $input) {
            $prefix = str_starts_with($input['days'], 'of_') ? 'of' : 'tt';

            if (in_array($data[$prefix . '_schedule_layout'] ?? CenterClassScheduleConstants::LAYOUT_RECURRING, [
                CenterClassScheduleConstants::LAYOUT_DETAILED,
                CenterClassScheduleConstants::LAYOUT_CYCLE,
            ], true)
                && in_array($input['days'], ['of_lich_thu', 'tt_lich_thu'], true)
                && CenterClassScheduleConstants::MODE_MANUAL
                !== ($data[$input['schedule_mode']] ?? CenterClassScheduleConstants::MODE_AUTOMATIC)) {
                $this->validateDetailedSchedule($errors, $data, $startDate, $endDate, $prefix, $classId);
                continue;
            }

            $this->validateScheduleSettings($errors, $data, $input, $startDate, $endDate, $classId);
            $this->validateModeSchedule($errors, $data, $input, $startDate, $endDate, $classId);
        }
    }

    /**
     * Validate the class date range.
     *
     * @param array $errors
     * @param array $data
     *
     * @return void
     */
    private function validateDateRange(array &$errors, array $data): void
    {
        $startDate = $this->parseDate($data['ngay_bat_dau'] ?? null);
        $endDate = $this->parseDate($data['ngay_ket_thuc'] ?? null);

        if (null !== $startDate && null !== $endDate && $endDate < $startDate) {
            $this->addError(
                $errors,
                'ngay_ket_thuc',
                'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.'
            );
        }

        $this->validateCourseDateBounds($errors, $data);
    }

    /**
     * Validate class dates against selected course date boundaries.
     *
     * @param array $errors
     * @param array $data
     *
     * @return void
     */
    private function validateCourseDateBounds(array &$errors, array $data): void
    {
        $courseId = (int)($data['khoa_hoc_id'] ?? 0);

        if ($courseId <= 0) {
            return;
        }

        $course = $this->classRepository->getCourseDates($courseId);

        if (!$course) {
            return;
        }

        $classStartDate = $this->parseDate($data['ngay_bat_dau'] ?? null);
        $classEndDate = $this->parseDate($data['ngay_ket_thuc'] ?? null);

        $courseStartDate = $this->parseDate($course->ngay_bat_dau ?? null);
        $courseEndDate = $this->parseDate($course->ngay_ket_thuc ?? null);

        if (null !== $courseStartDate && null !== $classStartDate && $classStartDate < $courseStartDate) {
            $formattedCourseStart = $courseStartDate->format('d/m/Y');
            $this->addError(
                $errors,
                'ngay_bat_dau',
                "Ngày bắt đầu lớp học không được trước ngày bắt đầu của khóa học ({$formattedCourseStart})."
            );
        }

        if (null !== $courseEndDate && null !== $classEndDate && $classEndDate > $courseEndDate) {
            $formattedCourseEnd = $courseEndDate->format('d/m/Y');
            $this->addError(
                $errors,
                'ngay_ket_thuc',
                "Ngày kết thúc lớp học không được sau ngày kết thúc của khóa học ({$formattedCourseEnd})."
            );
        }
    }

    /**
     * Validate one learning mode schedule.
     *
     * @param array $errors
     * @param array $data
     * @param array $input
     * @param DateTimeImmutable|null $startDate
     * @param DateTimeImmutable|null $endDate
     * @param int|null $classId
     *
     * @return void
     */
    private function validateModeSchedule(
        array &$errors,
        array $data,
        array $input,
        ?DateTimeImmutable $startDate,
        ?DateTimeImmutable $endDate,
        ?int $classId = null
    ): void {
        $modeField = $input['schedule_mode'];

        if (CenterClassScheduleConstants::MODE_MANUAL === ($data[$modeField] ?? null)) {
            return;
        }

        $daysField = $input['days'];
        $timesField = $input['times'];
        $label = $input['label'];
        $days = array_values(array_unique(array_filter(
            (array)($data[$daysField] ?? []),
            fn (mixed $day): bool => is_string($day)
                && isset(CenterLearningModeConstants::WEEKDAY_ISO_MAP[$day])
        )));
        $timeMap = is_array($data[$timesField] ?? null) ? $data[$timesField] : [];
        $extraSlots = is_array($data[$input['extra_slots']] ?? null)
            ? $data[$input['extra_slots']]
            : [];
        $learningMode = str_starts_with($input['days'], 'of_')
            ? CenterLearningModeConstants::OFFLINE_MODE
            : CenterLearningModeConstants::ONLINE_MODE;

        if (empty($days) && empty($extraSlots)) {
            if (null !== $classId && $this->sessionRepository->countActiveSessions($classId, $learningMode) > 0) {
                return;
            }

            $this->addError(
                $errors,
                $daysField,
                "Vui lòng chọn ít nhất một lịch học {$label} trong tuần."
            );

            return;
        }

        foreach ($days as $day) {
            $timeSlot = is_array($timeMap[$day] ?? null) ? $timeMap[$day] : [];
            $startTime = $timeSlot['bat_dau'] ?? null;
            $endTime = $timeSlot['ket_thuc'] ?? null;

            if (!$this->isValidTime($startTime) || !$this->isValidTime($endTime)) {
                $this->addError(
                    $errors,
                    $daysField,
                    "Vui lòng nhập đầy đủ giờ học {$label} cho các ngày đã chọn."
                );
                continue;
            }

            if ($endTime <= $startTime) {
                $this->addError(
                    $errors,
                    $daysField,
                    "Giờ kết thúc lịch {$label} phải sau giờ bắt đầu."
                );
            }
        }

        $slotKeys = [];

        foreach ($days as $day) {
            $timeSlot = is_array($timeMap[$day] ?? null) ? $timeMap[$day] : [];
            $startTime = $timeSlot['bat_dau'] ?? null;
            $endTime = $timeSlot['ket_thuc'] ?? null;

            if ($this->isValidTime($startTime) && $this->isValidTime($endTime)) {
                $slotKeys[$day . '|' . $startTime . '|' . $endTime] = true;
            }
        }

        foreach ($extraSlots as $slot) {
            $day = $slot['thu'] ?? null;
            $startTime = $slot['bat_dau'] ?? null;
            $endTime = $slot['ket_thuc'] ?? null;

            if (!isset(CenterLearningModeConstants::WEEKDAY_ISO_MAP[$day])
                || !$this->isValidTime($startTime)
                || !$this->isValidTime($endTime)
                || $endTime <= $startTime) {
                $this->addError(
                    $errors,
                    $input['extra_slots'],
                    "Khung giờ bổ sung {$label} không hợp lệ."
                );
                continue;
            }

            $key = $day . '|' . $startTime . '|' . $endTime;

            if (isset($slotKeys[$key])) {
                $this->addError(
                    $errors,
                    $input['extra_slots'],
                    "Khung giờ {$label} không được trùng nhau."
                );
            }

            $slotKeys[$key] = true;
            $days[] = $day;
        }

        $days = array_values(array_unique($days));

        if (
            null !== $startDate
            && null !== $endDate
            && $startDate <= $endDate
            && !$this->hasScheduleOccurrence($days, $startDate, $endDate)
        ) {
            $this->addError(
                $errors,
                $daysField,
                "Lịch học {$label} đã chọn không có ngày nào trong khoảng thời gian của lớp."
            );
        }
    }

    /**
     * Validate schedule generation settings for a learning mode.
     *
     * @param array $errors
     * @param array $data
     * @param array $input
     * @param DateTimeImmutable|null $startDate
     * @param DateTimeImmutable|null $endDate
     * @param int|null $classId
     *
     * @return void
     */
    private function validateScheduleSettings(
        array &$errors,
        array $data,
        array $input,
        ?DateTimeImmutable $startDate,
        ?DateTimeImmutable $endDate,
        ?int $classId = null
    ): void {
        $mode = $data[$input['schedule_mode']] ?? CenterClassScheduleConstants::MODE_AUTOMATIC;

        if (!in_array($mode, CenterClassScheduleConstants::ALLOWED_MODES, true)) {
            return;
        }

        $effectiveDate = $this->parseDate($data[$input['effective_date']] ?? null);

        if (CenterClassScheduleConstants::MODE_AUTOMATIC === $mode && null === $effectiveDate) {
            if (null !== $classId) {
                return;
            }

            $this->addError(
                $errors,
                $input['effective_date'],
                "Vui lòng chọn ngày áp dụng lịch {$input['label']}."
            );

            return;
        }

        if (null === $effectiveDate || null === $startDate || null === $endDate) {
            return;
        }

        if (null !== $classId && $effectiveDate < $startDate) {
            return;
        }

        if ($effectiveDate < $startDate || $effectiveDate > $endDate) {
            $this->addError(
                $errors,
                $input['effective_date'],
                "Ngày áp dụng lịch {$input['label']} phải nằm trong thời gian của lớp."
            );
        }
    }

    /**
     * Validate configured participant limits.
     *
     * @param array $errors
     * @param array $data
     *
     * @return void
     */
    private function validateParticipantLimits(array &$errors, array $data): void
    {
        $primaryTeachers = $this->normalizeIntegerIdentifiers($data['gv_chinh_select'] ?? []);
        $secondaryTeachers = $this->normalizeIntegerIdentifiers($data['gv_phu_select'] ?? []);
        $minimumTeachers = (int)($data['so_gv_toi_thieu'] ?? 0);
        $maximumTeachers = (int)($data['so_gv_toi_da'] ?? 0);
        $teacherCount = count(array_unique(array_merge($primaryTeachers, $secondaryTeachers)));

        if (!empty(array_intersect($primaryTeachers, $secondaryTeachers))) {
            $this->addError(
                $errors,
                'gv_phu_select',
                'Một giáo viên không thể đồng thời là giáo viên chính và giáo viên phụ.'
            );
        }

        if ($teacherCount > 0 && $minimumTeachers > 0 && $teacherCount < $minimumTeachers) {
            $this->addError(
                $errors,
                'gv_chinh_select',
                'Số giáo viên được chọn chưa đạt mức tối thiểu đã cấu hình.'
            );
        }

        if ($maximumTeachers > 0 && $teacherCount > $maximumTeachers) {
            $this->addError(
                $errors,
                'gv_chinh_select',
                'Số giáo viên được chọn vượt quá mức tối đa đã cấu hình.'
            );
        }

        $selectedStudents = is_array($data['masv_select'] ?? null) ? $data['masv_select'] : [];
        $studentCount = count(array_unique(array_filter($selectedStudents)));
        $maximumStudents = (int)($data['so_luong_toi_da'] ?? 0);
        $minimumStudents = (int)($data['so_sv_toi_thieu'] ?? 0);

        if ($maximumStudents > 0 && $maximumStudents < $minimumStudents) {
            $this->addError(
                $errors,
                'so_luong_toi_da',
                'Số học viên tối đa phải bằng hoặc lớn hơn số học viên tối thiểu.'
            );
        }

        if ($maximumStudents > 0 && $studentCount > $maximumStudents) {
            $this->addError(
                $errors,
                'masv_select',
                'Số học viên được chọn vượt quá mức tối đa đã cấu hình.'
            );
        }

        if ($maximumTeachers > 0 && $maximumTeachers < $minimumTeachers) {
            $this->addError(
                $errors,
                'so_gv_toi_da',
                'Số giáo viên tối đa phải bằng hoặc lớn hơn số giáo viên tối thiểu.'
            );
        }
    }

    /**
     * Validate configured session limits against existing sessions.
     *
     * @param array $errors
     * @param array $data
     * @param int|null $classId
     *
     * @return void
     */
    private function validateScheduleCapacity(array &$errors, array $data, ?int $classId): void
    {
        if (null === $classId) {
            return;
        }

        foreach (CenterLearningModeConstants::SCHEDULE_INPUTS as $learningMode => $input) {
            $maximum = (int)($data[$input['max_sessions']] ?? 0);

            if (0 === $maximum) {
                continue;
            }

            $existingCount = $this->sessionRepository->countActiveSessions($classId, $learningMode);

            if ($maximum < $existingCount) {
                $this->addError(
                    $errors,
                    $input['max_sessions'],
                    "Số buổi tối đa không được nhỏ hơn {$existingCount} buổi hiện có."
                );
            }
        }
    }

    /**
     * Validate exact-date sessions.
     *
     * @param array $errors
     * @param array $data
     * @param DateTimeImmutable|null $startDate
     * @param DateTimeImmutable|null $endDate
     * @param string $prefix
     * @param int|null $classId
     *
     * @return void
     */
    private function validateDetailedSchedule(
        array &$errors,
        array $data,
        ?DateTimeImmutable $startDate,
        ?DateTimeImmutable $endDate,
        string $prefix,
        ?int $classId = null
    ): void {
        $field = $prefix . '_detailed_sessions';
        $modeLabel = 'of' === $prefix ? 'trực tiếp' : 'trực tuyến';
        $sessions = is_array($data[$field] ?? null)
            ? $data[$field]
            : [];
        $learningMode = 'tt' === $prefix
            ? CenterLearningModeConstants::ONLINE_MODE
            : CenterLearningModeConstants::OFFLINE_MODE;
        $isCycleSchedule = CenterClassScheduleConstants::LAYOUT_CYCLE
            === ($data[$prefix . '_schedule_layout'] ?? null);
        $cycleStart = null;
        $cycleEnd = null;

        if ($isCycleSchedule) {
            $effectiveDate = $this->parseDate($data[$prefix . '_effective_date'] ?? null) ?? $startDate;
            $recurrenceWeeks = (int)($data[$prefix . '_recurrence_weeks'] ?? 1);

            if (null !== $effectiveDate
                && in_array($recurrenceWeeks, CenterClassScheduleConstants::ALLOWED_RECURRENCES, true)) {
                $cycleStart = $effectiveDate->modify('monday this week');
                $cycleEnd = $cycleStart->modify('+' . (($recurrenceWeeks * 7) - 1) . ' days');
            }
        }

        if (empty($sessions)) {
            if (null !== $classId && $this->sessionRepository->countActiveSessions($classId, $learningMode) > 0) {
                return;
            }

            $this->addError(
                $errors,
                $field,
                'Vui lòng thêm ít nhất một buổi học vào lịch chi tiết.'
            );

            return;
        }

        $sessionsByDate = [];

        foreach ($sessions as $session) {
            if (!is_array($session)) {
                continue;
            }

            $date = $this->parseDate($session['date'] ?? null);
            $startTime = $session['bat_dau'] ?? null;
            $endTime = $session['ket_thuc'] ?? null;

            if (null === $date || !$this->isValidTime($startTime) || !$this->isValidTime($endTime)) {
                continue;
            }

            if (!$isCycleSchedule
                && null !== $startDate
                && null !== $endDate
                && ($date < $startDate || $date > $endDate)) {
                $this->addError(
                    $errors,
                    $field,
                    'Ngày học trong lịch chi tiết phải nằm trong thời gian của lớp.'
                );
            }

            if (null !== $cycleStart && null !== $cycleEnd && ($date < $cycleStart || $date > $cycleEnd)) {
                $this->addError(
                    $errors,
                    $field,
                    'Ngày học phải nằm trong chu kỳ tuần đầu đang cấu hình.'
                );
            }

            if ($endTime <= $startTime) {
                $this->addError(
                    $errors,
                    $field,
                    "Giờ kết thúc của mỗi buổi {$modeLabel} phải sau giờ bắt đầu."
                );
                continue;
            }

            $dateKey = $date->format('Y-m-d');
            $sessionsByDate[$dateKey][] = [
                'start' => $startTime,
                'end' => $endTime,
            ];
        }

        foreach ($sessionsByDate as $dateSessions) {
            usort($dateSessions, fn (array $first, array $second): int => $first['start'] <=> $second['start']);

            for ($index = 1, $count = count($dateSessions); $index < $count; $index++) {
                if ($dateSessions[$index]['start'] < $dateSessions[$index - 1]['end']) {
                    $this->addError(
                        $errors,
                        $field,
                        "Các khung giờ {$modeLabel} trong cùng một ngày không được trùng nhau."
                    );
                    break 2;
                }
            }
        }

        $maximum = (int)($data[$prefix . '_max_sessions'] ?? 0);

        if ($maximum > 0 && count($sessions) > $maximum) {
            $this->addError(
                $errors,
                $prefix . '_max_sessions',
                "Lịch chi tiết đang có nhiều hơn {$maximum} buổi tối đa."
            );
        }
    }

    /**
     * Check whether selected weekdays occur in the class date range.
     *
     * @param array $days
     * @param DateTimeImmutable $startDate
     * @param DateTimeImmutable $endDate
     *
     * @return bool
     */
    private function hasScheduleOccurrence(
        array $days,
        DateTimeImmutable $startDate,
        DateTimeImmutable $endDate
    ): bool {
        $startWeekday = (int)$startDate->format('N');

        foreach ($days as $day) {
            $targetWeekday = CenterLearningModeConstants::WEEKDAY_ISO_MAP[$day] ?? null;

            if (null === $targetWeekday) {
                continue;
            }

            $daysUntilOccurrence = ($targetWeekday - $startWeekday + 7) % 7;
            $occurrence = $startDate->modify("+{$daysUntilOccurrence} days");

            if ($occurrence <= $endDate) {
                return true;
            }
        }

        return false;
    }

    /**
     * Parse a strict date input.
     *
     * @param mixed $value
     *
     * @return DateTimeImmutable|null
     */
    private function parseDate(mixed $value): ?DateTimeImmutable
    {
        if (!is_string($value) || '' === trim($value)) {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            false === $date
            || (
                false !== $errors
                && (0 < $errors['warning_count'] || 0 < $errors['error_count'])
            )
        ) {
            return null;
        }

        return $date;
    }

    /**
     * Check a strict time input.
     *
     * @param mixed $value
     *
     * @return bool
     */
    private function isValidTime(mixed $value): bool
    {
        if (!is_string($value) || '' === trim($value)) {
            return false;
        }

        $time = DateTimeImmutable::createFromFormat('!H:i', $value);
        $errors = DateTimeImmutable::getLastErrors();

        return false !== $time
            && (
                false === $errors
                || (0 === $errors['warning_count'] && 0 === $errors['error_count'])
            );
    }

    /**
     * Normalize integer identifiers.
     *
     * @param mixed $identifiers
     *
     * @return array
     */
    private function normalizeIntegerIdentifiers(mixed $identifiers): array
    {
        return array_values(array_unique(array_map(
            'intval',
            is_array($identifiers) ? $identifiers : []
        )));
    }

    /**
     * Add one validation error.
     *
     * @param array $errors
     * @param string $field
     * @param string $message
     *
     * @return void
     */
    private function addError(array &$errors, string $field, string $message): void
    {
        $errors[$field][] = $message;
    }
}

<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterAttendanceConstants;
use App\Repository\Center\CenterAttendanceRepository;
use App\Repository\Center\CenterReservationRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class CenterAttendanceHandler
{
    public function __construct(
        private readonly CenterAttendanceRepository $attendanceRepository,
        private readonly CenterReservationRepository $reservationRepository
    ) {
    }

    /**
     * Get paginated attendance records for a class on a specific date.
     *
     * @param int $classId
     * @param string $date
     *
     * @return LengthAwarePaginator
     */
    public function paginateByDate(int $classId, string $date): LengthAwarePaginator
    {
        $paginator = $this->attendanceRepository->paginateByDate(
            $classId,
            $date,
            CenterAttendanceConstants::ROLL_CALL_PER_PAGE
        );

        if ($paginator->isNotEmpty()) {
            $masvs = $paginator->pluck('masv')->all();
            $reservations = $this->reservationRepository->getActiveReservationsForDate($classId, $date, $masvs);

            foreach ($paginator->items() as $record) {
                $res = $reservations->get($record->masv);
                $record->is_reserved = (bool)$res;

                if ($res) {
                    $record->reservation_period = date('d/m/Y', strtotime($res->ngay_bat_dau)) . ' - ' . date('d/m/Y', strtotime($res->ngay_ket_thuc));
                }
            }
        }

        return $paginator;
    }

    /**
     * Get display-ready attendance overview data.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getAttendanceOverviewData(int $classId): array
    {
        $dates = $this->attendanceRepository->paginateAttendanceDates(
            $classId,
            CenterAttendanceConstants::OVERVIEW_PER_PAGE
        );
        $dateValues = $dates->getCollection()->pluck('ngay')->all();
        $enrollmentCount = $this->attendanceRepository->getActiveEnrollmentCount($classId);
        $onlineSchedule = $this->buildOnlineScheduleOptions($classId);
        $statusCounts = [];

        foreach ($this->attendanceRepository->getDateStatusCounts($classId, $dateValues) as $count) {
            $statusCounts[$count->ngay][$count->trang_thai] = (int)$count->total;
        }

        $dates->setCollection(
            $dates->getCollection()->map(function ($date) use ($enrollmentCount, $statusCounts) {
                $counts = $statusCounts[$date->ngay] ?? [];
                $date->display_date = Carbon::parse($date->ngay)->isoFormat('dddd, DD/MM/YYYY');
                $date->student_count = $enrollmentCount;
                $date->present_count = (int)($counts[CenterAttendanceConstants::STATUS_PRESENT] ?? 0)
                    + (int)($counts[CenterAttendanceConstants::STATUS_LATE] ?? 0);
                $date->absent_count = (int)($counts[CenterAttendanceConstants::STATUS_ABSENT] ?? 0);
                $date->excused_count = (int)($counts[CenterAttendanceConstants::STATUS_EXCUSED] ?? 0);
                $date->unmarked_count = max(
                    0,
                    $enrollmentCount - $date->present_count - $date->absent_count - $date->excused_count
                );

                return $date;
            })
        );

        return [
            'dates' => $dates,
            'todayDate' => now()->toDateString(),
            'todayAttendanceAvailable' => $this->isAttendanceDateAvailable($classId, now()->toDateString()),
            'attendanceScheduleOptions' => $onlineSchedule['options'],
            'defaultAttendanceDate' => $onlineSchedule['defaultDate'],
        ];
    }

    /**
     * Get display-ready roll-call data for a scheduled class date.
     *
     * @param int $classId
     * @param string|null $date
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getRollCallData(int $classId, ?string $date): array
    {
        $attendanceDate = $date ?: now()->toDateString();

        try {
            $this->ensureAttendanceDateAvailable($classId, $attendanceDate);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('ad.center.attendance.index', $classId));
        }

        $records = $this->paginateByDate($classId, $attendanceDate);
        $attendanceStats = $this->getStatusCounts($classId, $attendanceDate);

        return [
            'records' => $records,
            'date' => $attendanceDate,
            'attendanceStatCards' => $this->buildRollCallStatCards($attendanceStats),
            'rollCallDescription' => $this->buildRollCallDescription($attendanceDate, $records->total()),
            'attendanceStatusActions' => $this->getRollCallStatusActions(),
        ];
    }

    /**
     * Ensure a class date can be used for attendance.
     *
     * @param int $classId
     * @param string $date
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function ensureAttendanceDateAvailable(int $classId, string $date): void
    {
        if ($this->isAttendanceDateAvailable($classId, $date)) {
            return;
        }

        throw ValidationException::withMessages([
            'ngay' => 'Ngày ' . Carbon::parse($date)->format('d/m/Y')
                . ' không có buổi học trong lịch của lớp. Vui lòng chọn ngày có lịch học.',
        ]);
    }

    /**
     * Get attendance totals by status for a class date.
     *
     * @param int $classId
     * @param string $date
     *
     * @return array
     */
    public function getStatusCounts(int $classId, string $date): array
    {
        $counts = $this->attendanceRepository->getStatusCounts($classId, $date);

        return [
            CenterAttendanceConstants::STATUS_PRESENT => (int)($counts[CenterAttendanceConstants::STATUS_PRESENT] ?? 0),
            CenterAttendanceConstants::STATUS_ABSENT => (int)($counts[CenterAttendanceConstants::STATUS_ABSENT] ?? 0),
            CenterAttendanceConstants::STATUS_LATE => (int)($counts[CenterAttendanceConstants::STATUS_LATE] ?? 0),
            CenterAttendanceConstants::STATUS_EXCUSED => (int)($counts[CenterAttendanceConstants::STATUS_EXCUSED] ?? 0),
        ];
    }

    /**
     * Build shared statistic cards for the roll-call page.
     *
     * @param array $counts
     *
     * @return array
     */
    public function buildRollCallStatCards(array $counts): array
    {
        return [
            [
                'count' => $counts[CenterAttendanceConstants::STATUS_PRESENT] ?? 0,
                'label' => 'Có mặt',
                'icon' => 'fa-check',
                'type' => 'success',
            ],
            [
                'count' => $counts[CenterAttendanceConstants::STATUS_ABSENT] ?? 0,
                'label' => 'Vắng',
                'icon' => 'fa-times',
                'type' => 'danger',
            ],
            [
                'count' => $counts[CenterAttendanceConstants::STATUS_LATE] ?? 0,
                'label' => 'Trễ',
                'icon' => 'fa-clock-o',
                'type' => 'warning',
            ],
            [
                'count' => $counts[CenterAttendanceConstants::STATUS_EXCUSED] ?? 0,
                'label' => 'Có phép',
                'icon' => 'fa-envelope',
                'type' => 'info',
            ],
        ];
    }

    /**
     * Build the roll-call header description.
     *
     * @param string $date
     * @param int $studentCount
     *
     * @return string
     */
    public function buildRollCallDescription(string $date, int $studentCount): string
    {
        return Carbon::parse($date)->format('d/m/Y') . ' · ' . $studentCount . ' học viên';
    }

    /**
     * Get display-ready roll-call status actions.
     *
     * @return array
     */
    public function getRollCallStatusActions(): array
    {
        return [
            ['value' => CenterAttendanceConstants::STATUS_PRESENT, 'label' => 'Có mặt', 'icon' => 'fa-check'],
            ['value' => CenterAttendanceConstants::STATUS_ABSENT, 'label' => 'Vắng', 'icon' => 'fa-times'],
            ['value' => CenterAttendanceConstants::STATUS_LATE, 'label' => 'Trễ', 'icon' => 'fa-clock-o'],
            ['value' => CenterAttendanceConstants::STATUS_EXCUSED, 'label' => 'Phép', 'icon' => 'fa-envelope'],
        ];
    }

    /**
     * Get full attendance summary for a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getAttendanceSummary(int $classId): array
    {
        $students = $this->attendanceRepository->paginateSummaryStudents(
            $classId,
            CenterAttendanceConstants::SUMMARY_PER_PAGE
        );
        $studentCodes = $students->getCollection()->pluck('masv')->all();
        $records = $this->attendanceRepository->getSummaryRecords($classId, $studentCodes);
        $lookup = [];

        foreach ($records as $record) {
            $lookup[$record->masv][$record->ngay] = $record->trang_thai;
        }

        $dates = $this->attendanceRepository->getSummaryDates($classId)->toArray();

        $students->getCollection()->transform(function ($student) use ($dates, $lookup) {
            $student->attendance_cells = [];
            $student->absence_count = 0;
            $student->attended_count = 0;

            foreach ($dates as $date) {
                $status = $lookup[$student->masv][$date] ?? null;
                $student->attendance_cells[] = $this->buildAttendanceCell($status);
                $student->absence_count += CenterAttendanceConstants::STATUS_ABSENT === $status ? 1 : 0;
                $student->attended_count += in_array($status, [
                    CenterAttendanceConstants::STATUS_PRESENT,
                    CenterAttendanceConstants::STATUS_LATE,
                ], true) ? 1 : 0;
            }

            $student->attendance_rate = [] === $dates
                ? 0
                : (int)round($student->attended_count / count($dates) * 100);

            return $student;
        });

        return [
            'students' => $students,
            'dates' => array_map(static fn (string $date): array => [
                'label' => Carbon::parse($date)->format('d/m'),
                'value' => $date,
            ], $dates),
            'summaryDescription' => $students->total() . ' học viên · ' . count($dates) . ' buổi điểm danh',
        ];
    }

    /**
     * Update single student attendance status.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     * @param string $status
     * @param string|null $note
     *
     * @throws ValidationException
     *
     * @return bool
     */
    public function updateStatus(int $classId, string $studentCode, string $date, string $status, ?string $note = null): bool
    {
        $this->ensureAttendanceDateAvailable($classId, $date);

        return $this->persistAttendanceStatus($classId, $studentCode, $date, $status, $note);
    }

    /**
     * Batch update attendance from AJAX form.
     *
     * @param int $classId
     * @param string $date
     * @param array $statuses
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function batchUpdate(int $classId, string $date, array $statuses): int
    {
        $count = 0;
        $this->ensureAttendanceDateAvailable($classId, $date);

        foreach ($statuses as $studentCode => $status) {
            if ($this->persistAttendanceStatus($classId, $studentCode, $date, $status)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get absence count per student.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getAbsenceSummary(int $classId): array
    {
        return $this->attendanceRepository->getAbsenceCounts($classId)->toArray();
    }

    /**
     * Get lesson contents for a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getLessonContents(int $classId): array
    {
        return $this->attendanceRepository->getLessonContents($classId)->toArray();
    }

    /**
     * Create lesson content.
     *
     * @param array $data
     *
     * @return int
     */
    public function createLessonContent(array $data): int
    {
        return $this->attendanceRepository->createLessonContent([
            'center_lhp_id' => $data['center_lhp_id'],
            'hocphan_noidung_id' => $data['hocphan_noidung_id'] ?? null,
            'noidung' => $data['noidung'] ?? null,
            'ngay_day' => $data['ngay_day'] ?? null,
            'ghi_chu' => $data['ghi_chu'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update lesson content.
     *
     * @param int $contentId
     * @param array $data
     *
     * @return bool
     */
    public function updateLessonContent(int $contentId, array $data): bool
    {
        $updateData = [];

        foreach (['hocphan_noidung_id', 'noidung', 'ngay_day', 'ghi_chu'] as $field) {
            if (array_key_exists($field, $data)) {
                $updateData[$field] = $data[$field];
            }
        }

        $updateData['updated_at'] = now();

        return $this->attendanceRepository->updateLessonContent($contentId, $updateData) > 0;
    }

    /**
     * Delete lesson content.
     *
     * @param int $contentId
     *
     * @return bool
     */
    public function deleteLessonContent(int $contentId): bool
    {
        return $this->attendanceRepository->deleteLessonContent($contentId) > 0;
    }

    /**
     * Get syllabus content for a course.
     *
     * @param int $courseId
     *
     * @return array
     */
    public function getSyllabusContent(int $courseId): array
    {
        return $this->attendanceRepository->getSyllabusContent($courseId)->toArray();
    }

    /**
     * Build display-ready data for one attendance status.
     *
     * @param string|null $status
     *
     * @return array
     */
    private function buildAttendanceCell(?string $status): array
    {
        $viewData = CenterAttendanceConstants::STATUS_VIEW_DATA[$status] ?? null;

        if (null === $viewData) {
            return [
                'is_empty' => true,
                'class' => '',
                'symbol' => '—',
                'title' => '',
            ];
        }

        return array_merge(['is_empty' => false], $viewData);
    }

    /**
     * Check whether a class date has a scheduled session.
     *
     * @param int $classId
     * @param string $date
     *
     * @return bool
     */
    private function isAttendanceDateAvailable(int $classId, string $date): bool
    {
        return $this->attendanceRepository->scheduledSessionExists($classId, $date);
    }

    /**
     * Persist one attendance status after the class date is validated.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     * @param string $status
     * @param string|null $note
     *
     * @return bool
     */
    private function persistAttendanceStatus(
        int $classId,
        string $studentCode,
        string $date,
        string $status,
        ?string $note = null
    ): bool {
        if (!$this->attendanceRepository->isStudentEnrolled($classId, $studentCode)) {
            return false;
        }

        if (!$this->attendanceRepository->attendanceExists($classId, $studentCode, $date)) {
            return $this->attendanceRepository->createAttendance([
                'center_lhp_id' => $classId,
                'masv' => $studentCode,
                'ngay' => $date,
                'trang_thai' => $status,
                'ghi_chu' => $note,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $this->attendanceRepository->updateAttendance($classId, $studentCode, $date, [
            'trang_thai' => $status,
            'ghi_chu' => $note,
            'updated_at' => now(),
        ]) >= 0;
    }

    /**
     * Build searchable online schedule options and the date nearest today.
     *
     * @param int $classId
     *
     * @return array
     */
    private function buildOnlineScheduleOptions(int $classId): array
    {
        $today = now()->startOfDay();
        $options = [];
        $defaultDate = null;
        $nearestDistance = null;

        foreach ($this->attendanceRepository->getOnlineSessionSlots($classId)->groupBy('ngay_hoc') as $date => $sessions) {
            $timeLabels = $sessions
                ->map(fn (object $session): string => $this->formatSessionTime($session))
                ->filter()
                ->unique()
                ->values()
                ->all();
            $formattedDate = Carbon::parse($date)->format('d/m/Y');
            $timeText = implode(', ', $timeLabels);
            $label = $formattedDate . ('' !== $timeText ? ' · ' . $timeText : '');
            $distance = abs($today->diffInDays(Carbon::parse($date), false));

            $options[] = [
                'value' => $date,
                'label' => $label,
                'title' => $label,
                'keywords' => implode(' ', [$date, $formattedDate, $timeText]),
            ];

            if (null === $nearestDistance || $distance < $nearestDistance) {
                $defaultDate = $date;
                $nearestDistance = $distance;
            }
        }

        return [
            'options' => $options,
            'defaultDate' => $defaultDate,
        ];
    }

    /**
     * Format one online session time range.
     *
     * @param object $session
     *
     * @return string
     */
    private function formatSessionTime(object $session): string
    {
        $start = $session->gio_bat_dau ? substr((string)$session->gio_bat_dau, 0, 5) : '';
        $end = $session->gio_ket_thuc ? substr((string)$session->gio_ket_thuc, 0, 5) : '';

        if ('' === $start) {
            return '';
        }

        return '' === $end ? $start : $start . ' - ' . $end;
    }
}

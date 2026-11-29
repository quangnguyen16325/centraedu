<?php

namespace App\Handler\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassSessionRepository;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Services\Center\CenterClassLifecycleService;
use App\Services\MeetingAccessService;
use App\Validators\Request\CenterLopHocPhanValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;
use stdClass;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CenterClassManagementHandler
{
    private const SESSION_LIST_CHUNK_SIZE = 15;

    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassSessionRepository $sessionRepository,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly CenterClassLifecycleService $lifecycleService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterLopHocPhanValidator $validator
    ) {
    }

    /**
     * Build the class management index view response.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexViewData(Request $request): array
    {
        $this->lifecycleService->synchronizeStatuses();

        $filters = $this->normalizeFilters($request);
        $classes = $this->classRepository->paginateForManagement(
            $filters,
            CenterClassLifecycleConstants::LIST_PER_PAGE
        );
        $this->prepareClassRows($classes->getCollection());
        $this->attachRecordingCounts($classes->getCollection());

        $data = [
            'classes' => $classes,
            'programSelectOptions' => $this->buildSelectOptions($this->classRepository->getProgramOptions()),
            'courseSelectOptions' => $this->buildCourseSelectOptions($this->classRepository->getCourseOptions()),
            'teacherSelectOptions' => $this->buildTeacherSelectOptions($this->classRepository->getTeacherOptions()),
            'statsData' => $this->classRepository->getManagementStats($filters),
            'activeFilters' => $this->buildActiveFilters($filters),
            'statusSelectOptions' => $this->buildLabelSelectOptions(CenterClassLifecycleConstants::STATUS_LABELS),
            'classTypeSelectOptions' => [
                ['value' => CenterClassTypeConstants::ONE_ON_ONE, 'label' => 'Lớp 1:1'],
                ['value' => CenterClassTypeConstants::GROUP, 'label' => 'Lớp đông'],
            ],
            'sortSelectOptions' => [
                ['value' => '', 'label' => 'Mới nhất'],
                ['value' => 'oldest', 'label' => 'Cũ nhất'],
                ['value' => 'name_asc', 'label' => 'Tên lớp (A - Z)'],
                ['value' => 'start_desc', 'label' => 'Ngày bắt đầu mới nhất'],
                ['value' => 'start_asc', 'label' => 'Ngày bắt đầu cũ nhất'],
            ],
            'search' => $filters['search'],
            'sort' => $filters['sort'],
            'status' => $filters['status'],
            'programId' => $filters['program_id'],
            'khoaHocId' => $filters['khoa_hoc_id'],
            'giangVienId' => $filters['giang_vien_id'],
            'loai' => $filters['loai'],
        ];

        return [
            'view' => $request->ajax()
                ? 'trungtam.lophocphan._table'
                : 'trungtam.lophocphan.index',
            'data' => $data,
        ];
    }

    /**
     * Build lazy-loaded session view data.
     *
     * @param int $classId
     * @param Request $request
     *
     * @throws NotFoundHttpException
     *
     * @return array
     */
    public function getSessionViewData(int $classId, Request $request): array
    {
        $class = $this->classRepository->findActiveById($classId);

        if (!$class) {
            throw new NotFoundHttpException('Không tìm thấy lớp học.');
        }

        $onlineSessions = $this->sessionRepository->getOnlineSessionsForClass($classId)
            ->map(function (stdClass $session) use ($class): array {
                $session->cau_hinh_truc_tuyen = $class->cau_hinh_truc_tuyen;

                return $this->mapOnlineSession($session);
            });
        $offlineSessions = $this->sessionRepository->getOfflineSessionsForClass($classId)
            ->map(fn (stdClass $session): array => $this->mapOfflineSession($session));
        $sessions = $onlineSessions
            ->concat($offlineSessions)
            ->sortBy('sort_key')
            ->values();

        $totalSessions = $sessions->count();
        $offset = max(0, (int)$request->integer('offset', 0));
        $offset = min($offset, $totalSessions);
        $visibleSessions = $sessions
            ->slice($offset, self::SESSION_LIST_CHUNK_SIZE)
            ->values();
        $nextOffset = $offset + $visibleSessions->count();

        return [
            'class' => $class,
            'sessions' => $visibleSessions,
            'totalSessions' => $totalSessions,
            'displayedSessions' => min($nextOffset, $totalSessions),
            'nextOffset' => $nextOffset,
            'hasMoreSessions' => $nextOffset < $totalSessions,
        ];
    }

    /**
     * Cancel a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function cancel(int $classId): array
    {
        try {
            $this->lifecycleService->cancel($classId);

            return [
                'flash_key' => 'flash_message',
                'message' => 'Đã hủy lớp học.',
            ];
        } catch (RuntimeException $exception) {
            return [
                'flash_key' => 'error',
                'message' => $exception->getMessage(),
            ];
        }
    }

    /**
     * Soft delete a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function delete(int $classId): array
    {
        try {
            $this->lifecycleService->delete($classId);

            return [
                'flash_key' => 'flash_message',
                'message' => 'Đã xóa lớp học.',
            ];
        } catch (RuntimeException $exception) {
            return [
                'flash_key' => 'error',
                'message' => $exception->getMessage(),
            ];
        }
    }

    /**
     * Update participant visibility from the management list.
     *
     * @param int $classId
     * @param Request $request
     *
     * @return array
     */
    public function updateParticipantVisibility(int $classId, Request $request): array
    {
        $data = $this->validator->validateParticipantVisibility($request);
        $class = $this->classRepository->findActiveById($classId);

        if (!$class) {
            throw new NotFoundHttpException('Không tìm thấy lớp học.');
        }

        $visibility = $data['participant_visibility'];

        if (
            ($class->participant_visibility ?? CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC)
            !== $visibility
        ) {
            $this->classRepository->updateParticipantVisibility($classId, $visibility);
        }

        $isPublic = CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC === $visibility;

        return [
            'ok' => true,
            'participant_visibility' => $visibility,
            'label' => $isPublic ? 'Public' : 'Private',
            'icon' => $isPublic ? 'fa-globe' : 'fa-lock',
            'message' => $isPublic
                ? 'Đã hiển thị lớp với học viên và giảng viên.'
                : 'Đã ẩn lớp khỏi học viên và giảng viên.',
        ];
    }

    /**
     * Normalize class list filters.
     *
     * @param Request $request
     *
     * @return array
     */
    private function normalizeFilters(Request $request): array
    {
        $status = trim((string)$request->input('trang_thai'));
        $classType = trim((string)$request->input('loai'));
        $sort = trim((string)$request->input('sort'));
        $allowedSorts = ['', 'oldest', 'name_asc', 'start_desc', 'start_asc'];

        return [
            'search' => trim((string)$request->input('search')) ?: null,
            'sort' => in_array($sort, $allowedSorts, true) ? $sort : '',
            'status' => in_array($status, CenterClassLifecycleConstants::ALLOWED_STATUSES, true)
                ? $status
                : null,
            'program_id' => $this->normalizePositiveInteger($request->input('program_id')),
            'khoa_hoc_id' => $this->normalizePositiveInteger($request->input('khoa_hoc_id')),
            'giang_vien_id' => $this->normalizePositiveInteger($request->input('giang_vien_id')),
            'loai' => in_array($classType, [
                CenterClassTypeConstants::ONE_ON_ONE,
                CenterClassTypeConstants::GROUP,
            ], true) ? $classType : null,
        ];
    }

    /**
     * Prepare class rows for display.
     *
     * @param Collection $classes
     *
     * @return void
     */
    private function prepareClassRows(Collection $classes): void
    {
        $teacherIds = $classes
            ->flatMap(fn (stdClass $class): array => array_merge(
                $this->decodeTeacherIds($class->gv_chinh_json ?? null, $class->id_gv ?? null),
                $this->decodeTeacherIds($class->gv_phu_json ?? null, $class->id_gv2 ?? null)
            ))
            ->unique()
            ->values()
            ->all();
        $teachers = $this->classRepository->getTeachersByIds($teacherIds);
        $classIds = $classes
            ->pluck('id')
            ->map(static fn ($id): int => (int)$id)
            ->all();
        $studentsByClass = $this->classRepository
            ->getStudentsByClassIds($classIds)
            ->groupBy('center_lhp_id');

        $classes->each(function (stdClass $class) use ($teachers, $studentsByClass): void {
            $primaryIds = $this->decodeTeacherIds($class->gv_chinh_json ?? null, $class->id_gv ?? null);
            $secondaryIds = $this->decodeTeacherIds($class->gv_phu_json ?? null, $class->id_gv2 ?? null);
            $class->primary_teachers = $this->resolveTeacherNames($primaryIds, $teachers);
            $class->secondary_teachers = $this->resolveTeacherNames($secondaryIds, $teachers);

            $classStudents = $studentsByClass->get($class->id, collect());
            $studentLabels = $classStudents
                ->map(fn (stdClass $student): ?string => $this->formatStudentLabel($student))
                ->filter()
                ->values()
                ->all();

            $secondStudent = $classStudents->values()->get(1);
            $secondStudentCode = $secondStudent ? trim((string)$secondStudent->masv) : '';

            $class->students_label = implode(', ', $studentLabels);
            $class->student_labels = $studentLabels;
            $class->single_student_label = 1 === (int)$class->student_count ? ($studentLabels[0] ?? null) : null;
            $class->first_student_label = $studentLabels[0] ?? null;
            $class->second_student_code = $secondStudentCode;
            $class->remaining_students_label = count($studentLabels) > 1
                ? implode(', ', array_slice($studentLabels, 1))
                : '';
            $class->status_class = in_array(
                $class->trang_thai,
                CenterClassLifecycleConstants::ALLOWED_STATUSES,
                true
            )
                ? $class->trang_thai
                : CenterClassLifecycleConstants::STATUS_DRAFT;
            $class->status_label = CenterClassLifecycleConstants::STATUS_LABELS[$class->status_class];
            $visibility = $class->participant_visibility
                ?? CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC;
            $class->visibility_label = CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC === $visibility
                ? 'Public'
                : 'Private';
            $class->visibility_icon = CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC === $visibility
                ? 'fa-globe'
                : 'fa-lock';
            $class->start_date_label = $this->formatDate($class->ngay_bat_dau);
            $class->end_date_label = $this->formatDate($class->ngay_ket_thuc);
            $class->can_cancel = !in_array($class->trang_thai, [
                CenterClassLifecycleConstants::STATUS_CANCELLED,
                CenterClassLifecycleConstants::STATUS_LOCKED,
            ], true);
            $class->progress_percent = $class->online_total_sessions > 0
                ? min(100, (int)round($class->online_taught_sessions / $class->online_total_sessions * 100))
                : 0;
        });
    }

    /**
     * Attach completed recording counts to the current class page.
     *
     * @param Collection $classes
     *
     * @return void
     */
    private function attachRecordingCounts(Collection $classes): void
    {
        $counts = $this->classroomRecordingRepository->getCompletedCountByClasses(
            $classes->pluck('id')->map(static fn ($id): int => (int)$id)->all()
        );

        $classes->each(function (stdClass $class) use ($counts): void {
            $class->completed_recording_count = (int)$counts->get((int)$class->id, 0);
            $class->recordings_url = route('ad.center.recordings.index', [
                'class' => (int)$class->id,
            ]);
        });
    }

    /**
     * Build standard select options from named records.
     *
     * @param Collection $options
     *
     * @return array
     */
    private function buildSelectOptions(Collection $options): array
    {
        return $options->map(static fn (object $option): array => [
            'value' => (string)$option->id,
            'label' => $option->ten,
            'title' => $option->ten,
        ])->all();
    }

    /**
     * Build course select options.
     *
     * @param Collection $courses
     *
     * @return array
     */
    private function buildCourseSelectOptions(Collection $courses): array
    {
        return $courses->map(static fn (object $course): array => [
            'value' => (string)$course->id,
            'label' => $course->ten,
            'title' => $course->ten,
            'attributes' => ['data-program' => (string)$course->program_id],
        ])->all();
    }

    /**
     * Build teacher select options.
     *
     * @param Collection $teachers
     *
     * @return array
     */
    private function buildTeacherSelectOptions(Collection $teachers): array
    {
        return $teachers->map(static function (object $teacher): array {
            $code = trim((string)($teacher->ma_gv ?? ''));
            $name = trim(($teacher->chucdanh ? $teacher->chucdanh . ' ' : '') . $teacher->hodem . ' ' . $teacher->ten);
            $email = trim((string)($teacher->email ?? ''));
            $label = '' !== $code ? trim($code . ' ' . $name) : $name;

            return [
                'value' => (string)$teacher->id,
                'label' => trim(preg_replace('/\s+/', ' ', $label)),
                'keywords' => implode(' ', array_filter([$code, $name, $email])),
            ];
        })->all();
    }

    /**
     * Build select options from a value-label map.
     *
     * @param array $labels
     *
     * @return array
     */
    private function buildLabelSelectOptions(array $labels): array
    {
        $options = [];

        foreach ($labels as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Format a student label for class management.
     *
     * @param stdClass|null $student
     *
     * @return string|null
     */
    private function formatStudentLabel(?stdClass $student): ?string
    {
        if (!$student) {
            return null;
        }

        $fullName = trim(implode(' ', array_filter([
            $student->hodem,
            $student->ten,
        ])));

        return '' !== $fullName
            ? $student->masv . ' ' . $fullName
            : $student->masv;
    }

    /**
     * Build active filter badges.
     *
     * @param array $filters
     *
     * @return array
     */
    private function buildActiveFilters(array $filters): array
    {
        $activeFilters = [];

        if ($filters['program_id']) {
            $activeFilters[] = ['icon' => 'fa-book', 'text' => 'Chương trình'];
        }

        if ($filters['khoa_hoc_id']) {
            $activeFilters[] = ['icon' => 'fa-graduation-cap', 'text' => 'Khóa học'];
        }

        if ($filters['giang_vien_id']) {
            $activeFilters[] = ['icon' => 'fa-user', 'text' => 'Giảng viên'];
        }

        if ($filters['status']) {
            $activeFilters[] = ['icon' => 'fa-info-circle', 'text' => 'Trạng thái'];
        }

        if ($filters['loai']) {
            $activeFilters[] = [
                'icon' => 'fa-users',
                'text' => CenterClassTypeConstants::ONE_ON_ONE === $filters['loai']
                    ? 'Lớp 1:1'
                    : 'Lớp đông',
            ];
        }

        if ($filters['search']) {
            $activeFilters[] = [
                'icon' => 'fa-search',
                'text' => '"' . Str::limit($filters['search'], 15) . '"',
            ];
        }

        return $activeFilters;
    }

    /**
     * Map an online session for display.
     *
     * @param stdClass $session
     *
     * @return array
     */
    private function mapOnlineSession(stdClass $session): array
    {
        $status = $this->resolveSessionViewStatus(
            (string)$session->trang_thai,
            (string)$session->ngay_hoc,
            $session->gio_bat_dau,
            $session->gio_ket_thuc,
            [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            ],
            [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
            ]
        );
        $platform = $session->meeting_platform
            ?: ($session->room_type ?: MeetingPlatformConstants::EXTERNAL);
        $platformInfo = MeetingAccessService::getPlatformInfo($platform);
        $access = $this->meetingAccessService->getAccessStatus(
            $session,
            CenterMeetingAccessConstants::ROLE_TEACHER
        );
        $joinUrl = $access['accessible']
            ? $this->meetingAccessService->getMeetingUrl(
                $session,
                (object)['room_type' => $session->room_type],
                true,
                CenterMeetingAccessConstants::ROLE_TEACHER
            )
            : null;

        $row = $this->buildSessionRow(
            $session,
            (string)$session->ngay_hoc,
            'Trực tuyến',
            $platformInfo['label'],
            $status,
            $joinUrl
        );

        if ($joinUrl && CenterClassSessionConstants::VIEW_STATUS_UPCOMING === $status) {
            $row['status_label'] = $access['message'];
        }

        if (CenterClassSessionConstants::VIEW_STATUS_ENDED === $status
            && !in_array($session->trang_thai, CenterClassSessionConstants::COMPLETED_SESSION_STATUSES, true)) {
            $row['completion_note'] = !empty($session->has_participation) || !empty($session->actual_start_at)
                ? 'Chưa ghi nhận hoàn tất'
                : 'Không ghi nhận tham gia';
        }

        return $row;
    }

    /**
     * Map an offline session for display.
     *
     * @param stdClass $session
     *
     * @return array
     */
    private function mapOfflineSession(stdClass $session): array
    {
        $status = $this->resolveSessionViewStatus(
            (string)$session->trang_thai,
            (string)$session->ngay,
            $session->gio_bat_dau,
            $session->gio_ket_thuc,
            [CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED],
            [CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED]
        );

        return $this->buildSessionRow(
            $session,
            (string)$session->ngay,
            'Trực tiếp',
            $session->phong_hoc ?: 'Tại lớp',
            $status,
            null
        );
    }

    /**
     * Build a normalized session row.
     *
     * @param stdClass $session
     * @param string $date
     * @param string $modeLabel
     * @param string $platformLabel
     * @param string $status
     * @param string|null $joinUrl
     *
     * @return array
     */
    private function buildSessionRow(
        stdClass $session,
        string $date,
        string $modeLabel,
        string $platformLabel,
        string $status,
        ?string $joinUrl
    ): array {
        return [
            'id' => (int)$session->id,
            'date' => Carbon::parse($date)->format('d/m/Y'),
            'start_time' => $this->formatTime($session->gio_bat_dau),
            'end_time' => $this->formatTime($session->gio_ket_thuc),
            'mode_label' => $modeLabel,
            'platform_label' => $platformLabel,
            'status' => $status,
            'status_label' => CenterClassSessionConstants::VIEW_STATUS_LABELS[$status],
            'completion_note' => null,
            'join_url' => $joinUrl,
            'sort_key' => $date . ' ' . ($session->gio_bat_dau ?: '00:00:00'),
        ];
    }

    /**
     * Resolve a session display status.
     *
     * @param string $storedStatus
     * @param string $date
     * @param string|null $startTime
     * @param string|null $endTime
     * @param array $cancelledStatuses
     * @param array $completedStatuses
     *
     * @return string
     */
    private function resolveSessionViewStatus(
        string $storedStatus,
        string $date,
        ?string $startTime,
        ?string $endTime,
        array $cancelledStatuses,
        array $completedStatuses
    ): string {
        if (in_array($storedStatus, $cancelledStatuses, true)) {
            return CenterClassSessionConstants::VIEW_STATUS_CANCELLED;
        }

        if (in_array($storedStatus, $completedStatuses, true)) {
            return CenterClassSessionConstants::VIEW_STATUS_ENDED;
        }

        $start = Carbon::parse($date . ' ' . ($startTime ?: '00:00:00'));
        $end = Carbon::parse($date . ' ' . ($endTime ?: '23:59:59'));
        $now = Carbon::now();

        if ($now->lt($start)) {
            return CenterClassSessionConstants::VIEW_STATUS_UPCOMING;
        }

        if ($now->between($start, $end)) {
            return CenterClassSessionConstants::VIEW_STATUS_LIVE;
        }

        return CenterClassSessionConstants::VIEW_STATUS_ENDED;
    }

    /**
     * Decode stored teacher identifiers.
     *
     * @param string|null $json
     * @param int|null $fallbackId
     *
     * @return array
     */
    private function decodeTeacherIds(?string $json, ?int $fallbackId): array
    {
        $decoded = $json ? json_decode($json, true) : null;
        $teacherIds = is_array($decoded) ? $decoded : ($fallbackId ? [$fallbackId] : []);

        return array_values(array_unique(array_filter(
            array_map('intval', $teacherIds),
            fn (int $teacherId): bool => $teacherId > 0
        )));
    }

    /**
     * Resolve teacher display names.
     *
     * @param array $teacherIds
     * @param Collection $teachers
     *
     * @return array
     */
    private function resolveTeacherNames(array $teacherIds, Collection $teachers): array
    {
        return collect($teacherIds)
            ->map(function (int $teacherId) use ($teachers): ?string {
                $teacher = $teachers->get($teacherId);

                if (!$teacher) {
                    return null;
                }

                $code = trim((string)($teacher->ma_gv ?? ''));
                $name = trim(implode(' ', array_filter([
                    $teacher->chucdanh,
                    $teacher->hodem,
                    $teacher->ten,
                ])));

                if ('' !== $code) {
                    return trim(preg_replace('/\s+/', ' ', $code . ' ' . $name));
                }

                return $name;
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Normalize a positive integer.
     *
     * @param mixed $value
     *
     * @return int|null
     */
    private function normalizePositiveInteger(mixed $value): ?int
    {
        $integer = filter_var($value, FILTER_VALIDATE_INT);

        return false !== $integer && $integer > 0 ? $integer : null;
    }

    /**
     * Format a session time.
     *
     * @param string|null $time
     *
     * @return string
     */
    private function formatTime(?string $time): string
    {
        return $time ? substr($time, 0, 5) : '';
    }

    /**
     * Format a class date.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatDate(?string $date): string
    {
        return $date ? Carbon::parse($date)->format('d/m/Y') : 'Chưa có ngày';
    }
}

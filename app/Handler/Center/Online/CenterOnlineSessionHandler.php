<?php

namespace App\Handler\Center\Online;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Constants\CenterUserRoleConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Services\MeetingAccessService;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\OnlineSessionPresenceService;
use App\Services\ZoomService;
use App\Traits\JsonApiTrait;
use App\Validators\Request\CenterOnlineSessionValidator;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Throwable;

class CenterOnlineSessionHandler
{
    use JsonApiTrait;

    /**
     * Create the online session handler.
     *
     * @param ZoomService $zoomService
     * @param MeetingAccessService $meetingAccessService
     * @param CenterOnlineSessionRepository $onlineSessionRepository
     * @param CenterClassroomWorkspaceRepository $classroomWorkspaceRepository
     * @param CenterOnlineSessionValidator $onlineSessionValidator
     * @param OnlineSessionPresenceService $presenceService
     *
     * @return void
     */
    public function __construct(
        private readonly ZoomService $zoomService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly CenterClassroomWorkspaceRepository $classroomWorkspaceRepository,
        private readonly CenterOnlineSessionValidator $onlineSessionValidator,
        private readonly OnlineSessionPresenceService $presenceService,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Get all schedules with class and room configuration info.
     *
     * @return Collection
     */
    public function getAllSchedules(): Collection
    {
        return $this->getScheduleBaseQuery()
            ->orderBy('s.ngay_hoc', 'desc')
            ->orderBy('s.gio_bat_dau', 'asc')
            ->get()
            ->map(fn ($schedule) => $this->withPlatformLabel($this->withResolvedStatus($schedule)));
    }

    /**
     * Normalize calendar list filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getCalendarListFilters(Request $request): array
    {
        $perPage = (int)$request->input('per_page', 10);

        if (!in_array($perPage, [10, 20, 50], true)) {
            $perPage = 10;
        }

        $status = (string)$request->input('status', 'all');

        if (!in_array($status, ['all', 'scheduled', 'live', 'completed', 'cancelled'], true)) {
            $status = 'all';
        }

        $hinhThuc = (string)$request->input('hinh_thuc', 'all');

        if (!in_array($hinhThuc, ['all', 'online', 'offline'], true)) {
            $hinhThuc = 'all';
        }

        return [
            'q' => trim((string)$request->input('q', '')),
            'status' => $status,
            'hinh_thuc' => $hinhThuc,
            'class_id' => $request->filled('class_id') ? (int)$request->input('class_id') : null,
            'from' => $request->filled('from') ? (string)$request->input('from') : null,
            'to' => $request->filled('to') ? (string)$request->input('to') : null,
            'per_page' => $perPage,
        ];
    }

    /**
     * Build class select options array for filter dropdowns.
     *
     * @param Collection $classes
     *
     * @return array
     */
    public function getClassSelectOptions(Collection $classes): array
    {
        $options = [];

        foreach ($classes as $cl) {
            $options[] = [
                'value' => (string)$cl->id,
                'label' => (string)$cl->ten_lop,
                'title' => (string)$cl->ten_lop,
            ];
        }

        return $options;
    }

    /**
     * Get paginated schedules for calendar list view.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedSchedules(array $filters): LengthAwarePaginator
    {
        $hinhThuc = $filters['hinh_thuc'] ?? 'all';

        $onlineSchedules = in_array($hinhThuc, ['all', 'online'], true)
            ? $this->getFilteredOnlineSchedules($filters)
            : collect();

        $offlineSchedules = in_array($hinhThuc, ['all', 'offline'], true)
            ? $this->getFilteredOfflineSchedules($filters)
            : collect();

        $status = $filters['status'] ?? 'all';

        $schedules = $onlineSchedules
            ->merge($offlineSchedules)
            ->when('all' !== $status, function (Collection $col) use ($status) {
                return $col->filter(fn ($s) => ($s->computed_status ?? $s->trang_thai) === $status);
            })
            ->sort(function ($first, $second) use ($status) {
                if ('scheduled' === $status) {
                    $dateCompare = strcmp((string)$first->ngay, (string)$second->ngay);

                    if (0 !== $dateCompare) {
                        return $dateCompare;
                    }

                    return strcmp((string)$first->gio_bat_dau, (string)$second->gio_bat_dau);
                }

                $dateCompare = strcmp((string)$second->ngay, (string)$first->ngay);

                if (0 !== $dateCompare) {
                    return $dateCompare;
                }

                return strcmp((string)$first->gio_bat_dau, (string)$second->gio_bat_dau);
            })
            ->values();

        return $this->paginateScheduleCollection($schedules, (int)($filters['per_page'] ?? 10));
    }

    /**
     * Create a new teaching session.
     *
     * @param array $data
     *
     * @return int
     */
    public function createSession(array $data): int
    {
        $sessionId = DB::table('table_center_lich_day')->insertGetId([
            'center_lhp_id' => $data['center_lhp_id'],
            'email_gv' => $data['email_gv'],
            'ngay' => $data['ngay'],
            'gio_bat_dau' => $data['gio_bat_dau'],
            'gio_ket_thuc' => $data['gio_ket_thuc'],
            'link_meeting' => $data['link_meeting'] ?? null,
            'noi_dung' => $data['noi_dung'] ?? null,
            'created_by' => session()->get('email') ?? 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->notifyOnlineSessionCreated($data);

        return $sessionId;
    }

    /**
     * Delete a teaching session by ID.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteSession(int $id): bool
    {
        return DB::table('table_center_online_session')->where('id', $id)->delete() > 0;
    }

    /**
     * Generate a Zoom link for one online session.
     *
     * @param int $id
     *
     * @return array
     */
    public function generateZoomLinkForSession(int $id): array
    {
        $session = $this->onlineSessionRepository->findSessionForZoomLink($id);

        if (!$session) {
            return ['flash_key' => 'flash_error', 'message' => 'Không tìm thấy buổi học. Vui lòng tải lại trang.'];
        }

        $this->onlineSessionRepository->markSessionAsZoom($id);
        $result = $this->zoomService->generateLinkForSessionWithResult($session);

        return [
            'flash_key' => $result['success'] ? 'flash_message' : 'flash_error',
            'message' => $result['message'],
        ];
    }

    /**
     * Get a registration-free shared link for one public Zoom session.
     *
     * @param int $id
     *
     * @return array
     */
    public function getPublicZoomLink(int $id): array
    {
        abort_unless(
            (session('emailadmin') || CenterUserRoleConstants::ROLE_ADMIN === session('center_user_role'))
                && !session('is_trial_report_viewer'),
            HttpResponse::HTTP_FORBIDDEN
        );

        return $this->zoomService->ensurePublicAccessForSession($id);
    }

    /**
     * Create a Zoom meeting for the AJAX modal workflow.
     *
     * @param string $topic
     * @param string|null $startTime
     * @param int $duration
     *
     * @return array
     */
    public function createZoomMeetingAjax(string $topic, ?string $startTime, int $duration = 60): array
    {
        return $this->zoomService->createMeeting($topic, $startTime, $duration);
    }

    /**
     * Get all active classes list.
     *
     * @return Collection
     */
    public function getActiveClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', ['active', 'draft'])
            ->orderBy('ten_lop')
            ->select('id', 'ten_lop', 'ma_lop')
            ->get();
    }

    /**
     * Get calendar events for a date range.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function getCalendarEvents(?string $from = null, ?string $to = null, string $mode = 'all', ?int $classId = null): array
    {
        $onlineSessions = collect();

        if (in_array($mode, ['all', 'online'], true)) {
            $onlineQuery = $this->getScheduleBaseQuery();

            if ($from) {
                $onlineQuery->where('s.ngay_hoc', '>=', $from);
            }

            if ($to) {
                $onlineQuery->where('s.ngay_hoc', '<=', $to);
            }

            if ($classId) {
                $onlineQuery->where('s.center_lhp_id', $classId);
            }

            $onlineSessions = $onlineQuery
                ->orderBy('s.ngay_hoc')
                ->orderBy('s.gio_bat_dau')
                ->get();
        }

        $offlineSessions = collect();

        if (in_array($mode, ['all', 'offline'], true)) {
            $offlineQuery = $this->getOfflineScheduleBaseQuery();

            if ($from) {
                $offlineQuery->where('ld.ngay', '>=', $from);
            }

            if ($to) {
                $offlineQuery->where('ld.ngay', '<=', $to);
            }

            if ($classId) {
                $offlineQuery->where('ld.center_lhp_id', $classId);
            }

            $offlineSessions = $offlineQuery
                ->orderBy('ld.ngay')
                ->orderBy('ld.gio_bat_dau')
                ->get();
        }

        $events = [];

        foreach ($onlineSessions as $session) {
            $events[] = $this->buildOnlineCalendarEvent($session);
        }

        foreach ($offlineSessions as $session) {
            $events[] = $this->buildOfflineCalendarEvent($session);
        }

        usort($events, function (array $first, array $second): int {
            $dateCompare = strcmp($first['extendedProps']['date'], $second['extendedProps']['date']);

            if (0 !== $dateCompare) {
                return $dateCompare;
            }

            return strcmp(
                (string)($first['extendedProps']['start_time'] ?? ''),
                (string)($second['extendedProps']['start_time'] ?? '')
            );
        });

        return $events;
    }

    /**
     * Get weekly schedule for a specific range.
     *
     * @param string $from
     * @param string $to
     *
     * @return Collection
     */
    public function getWeeklySchedule(string $from, string $to): Collection
    {
        return $this->getScheduleBaseQuery()
            ->whereBetween('s.ngay_hoc', [$from, $to])
            ->orderBy('s.ngay_hoc')
            ->orderBy('s.gio_bat_dau')
            ->get()
            ->map(fn ($schedule) => $this->withPlatformLabel($this->withResolvedStatus($schedule)));
    }

    /**
     * Build weekly schedule view data.
     *
     * @param Request $request
     * @param bool $isAdmin
     *
     * @return array
     */
    public function getWeeklyScheduleViewData(Request $request, bool $isAdmin): array
    {
        $from = (string)$request->input('from', now()->toDateString());
        $to = (string)$request->input('to', now()->toDateString());
        $fromDate = Carbon::parse($from);
        $toDate = Carbon::parse($to);
        $today = now();
        $sessions = $this->getWeeklySchedule($from, $to)
            ->map(fn (object $session): object => $this->withScheduleViewFields($session, $isAdmin));

        return [
            'classes' => $this->getActiveClasses(),
            'isAdmin' => $isAdmin,
            'scheduleNavigation' => [
                'previous_from' => $fromDate->copy()->subWeek()->toDateString(),
                'previous_to' => $toDate->copy()->subWeek()->toDateString(),
                'next_from' => $fromDate->copy()->addWeek()->toDateString(),
                'next_to' => $toDate->copy()->addWeek()->toDateString(),
                'today' => $today->toDateString(),
                'week_start' => $today->copy()->startOfWeek()->toDateString(),
                'week_end' => $today->copy()->endOfWeek()->toDateString(),
                'period_label' => $fromDate->format('d/m') . ' — ' . $toDate->format('d/m/Y'),
                'is_today_active' => $from === $today->toDateString() && $to === $today->toDateString(),
                'is_week_active' => $from === $today->copy()->startOfWeek()->toDateString()
                    && $to === $today->copy()->endOfWeek()->toDateString(),
            ],
            'scheduleGroups' => $sessions
                ->groupBy('ngay')
                ->map(fn (Collection $daySessions, string $date): array => [
                    'date' => $date,
                    'date_label' => Carbon::parse($date)->isoFormat('dddd, DD/MM/YYYY'),
                    'is_today' => $date === $today->toDateString(),
                    'sessions' => $daySessions,
                ]),
        ];
    }

    /**
     * Build the class-first online schedule view data.
     *
     * @param Request $request
     * @param bool $isAdmin
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getClassScheduleViewData(Request $request, bool $isAdmin): array
    {
        $filters = $this->normalizeListFilters(
            $this->onlineSessionValidator->validateListFilters($request)
        );
        $classes = $this->onlineSessionRepository->getOnlineClassPage($filters, $filters['per_page']);
        $classIds = $classes->getCollection()
            ->pluck('id')
            ->map(static fn ($id): int => (int)$id)
            ->all();
        $sessions = $this->onlineSessionRepository
            ->getOnlineClassSessions(
                $classIds,
                $filters['from'],
                $filters['to'],
                $filters['status']
            )
            ->groupBy('center_lhp_id');
        $studentSummaries = $this->onlineSessionRepository->getOnlineClassStudentSummaries($classIds);
        $teacherProfiles = $this->onlineSessionRepository->getOnlineClassTeacherProfiles(
            $this->collectClassTeacherIds($classes->getCollection())
        );

        $classes->setCollection($classes->getCollection()->map(function (object $class) use (
            $sessions,
            $studentSummaries,
            $teacherProfiles,
            $isAdmin,
            $filters
        ): array {
            $classSessions = $sessions->get($class->id, collect());

            return $this->buildOnlineClassRow(
                $class,
                $classSessions,
                $studentSummaries[(int)$class->id] ?? ['count' => 0, 'students' => []],
                $teacherProfiles,
                $isAdmin,
                $filters
            );
        }));

        $data = [
            'classes' => $classes,
            'filters' => $filters,
            'isAdmin' => $isAdmin,
        ];

        if ($request->boolean('ajax')) {
            return $data;
        }

        return array_merge($data, [
            'statistics' => $this->onlineSessionRepository->getOnlineScheduleStatistics(),
            'classSelectOptions' => $this->onlineSessionRepository
                ->getOnlineClassOptions()
                ->map(function (object $option): array {
                    $label = trim($option->ten_lop . ($option->ma_lop ? ' - ' . $option->ma_lop : ''));

                    return [
                        'value' => (string)$option->id,
                        'label' => Str::limit($label, 42),
                        'title' => $label,
                    ];
                })
                ->all(),
            'statusSelectOptions' => $this->buildSelectOptions(array_diff_key(
                CenterClassSessionConstants::LIST_FILTER_LABELS,
                [CenterClassSessionConstants::LIST_FILTER_ALL => true]
            )),
            'filterStatusSelected' => CenterClassSessionConstants::LIST_FILTER_ALL === $filters['status']
                ? ''
                : $filters['status'],
            'sortSelectOptions' => $this->buildSelectOptions(CenterClassSessionConstants::LIST_SORT_LABELS),
            'maxRangeDays' => CenterClassSessionConstants::LIST_MAX_RANGE_DAYS,
        ]);
    }

    /**
     * Read online room presence for authorized administrators.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function presence(int $sessionId): array
    {
        abort_unless(session('emailtrungtam') || session('emailadmin'), 403);

        return $this->presenceService->snapshot($sessionId);
    }

    /**
     * Build the student list for one online class.
     *
     * @param int $classId
     *
     * @throws HttpResponseException
     *
     * @return array
     */
    public function getClassStudentsViewData(int $classId): array
    {
        $class = $this->onlineSessionRepository->findOnlineClass($classId);

        if (!$class) {
            $this->throwJsonNotFound('Không tìm thấy lớp học trực tuyến.');
        }

        return [
            'className' => (string)$class->ten_lop,
            'classCode' => (string)($class->ma_lop ?? ''),
            'students' => $this->onlineSessionRepository
                ->getOnlineClassStudents($classId)
                ->map(static fn (object $student): array => [
                    'code' => (string)$student->masv,
                    'presence_key' => strtolower(trim((string)$student->masv)),
                    'name' => trim((string)$student->hodem . ' ' . (string)$student->ten),
                    'email' => (string)($student->email ?? ''),
                ]),
        ];
    }

    /**
     * Build lazy-loaded sessions for one class.
     *
     * @param int $classId
     * @param Request $request
     * @param bool $isAdmin
     *
     * @throws HttpResponseException|ValidationException
     *
     * @return array
     */
    public function getClassSessionsViewData(int $classId, Request $request, bool $isAdmin): array
    {
        $filters = $this->normalizeListFilters(
            $this->onlineSessionValidator->validateListFilters($request)
        );
        $class = $this->onlineSessionRepository->findOnlineClass($classId);

        if (!$class) {
            $this->throwJsonNotFound('Không tìm thấy lớp học trực tuyến.');
        }

        $sessions = $this->onlineSessionRepository
            ->getOnlineClassSessions(
                [$classId],
                $filters['from'],
                $filters['to'],
                $filters['status']
            )
            ->map(
                fn (object $session): object => (object)$this->mapOnlineSessionForView($session, $isAdmin)
            );
        $materialCounts = $isAdmin
            ? $this->classroomWorkspaceRepository->getMaterialCountsBySessionIds(
                $sessions
                    ->filter(fn (object $session): bool => $session->can_manage_materials)
                    ->pluck('id')
                    ->all()
            )
            : collect();
        $sessions->each(function (object $session) use ($materialCounts): void {
            $session->material_count = (int)$materialCounts->get($session->id, 0);
        });

        return [
            'class' => $class,
            'sessions' => $sessions,
            'isAdmin' => $isAdmin,
            'hasMaterialSession' => $sessions->contains(
                fn (object $session): bool => $session->can_manage_materials
            ),
        ];
    }

    /**
     * Build select options from a value-label map.
     *
     * @param array $labels
     *
     * @return array
     */
    private function buildSelectOptions(array $labels): array
    {
        $options = [];

        foreach ($labels as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Build one class row for the online schedule.
     *
     * @param object $class
     * @param Collection $classSessions
     * @param array $studentSummary
     * @param Collection $teacherProfiles
     * @param bool $isAdmin
     * @param array $filters
     *
     * @return array
     */
    private function buildOnlineClassRow(
        object $class,
        Collection $classSessions,
        array $studentSummary,
        Collection $teacherProfiles,
        bool $isAdmin,
        array $filters
    ): array {
        $mappedSessions = $classSessions
            ->map(fn (object $session): array => $this->mapOnlineSessionForView($session, $isAdmin))
            ->values();
        $teacherIds = array_values(array_unique(array_merge(
            $this->decodeTeacherIds((string)($class->gv_chinh_json ?? '')),
            $this->decodeTeacherIds((string)($class->gv_phu_json ?? '')),
            array_filter([(int)($class->id_gv ?? 0), (int)($class->id_gv2 ?? 0)])
        )));
        $teachers = collect($teacherIds)
            ->map(fn (int $teacherId): ?string => $this->formatTeacherName($teacherProfiles->get($teacherId)))
            ->filter()
            ->values()
            ->all();
        $status = $this->resolveClassListStatus($mappedSessions);
        $sessionQuery = http_build_query([
            'from' => $filters['from'],
            'to' => $filters['to'],
            'status' => $filters['status'],
        ]);

        return [
            'id' => (int)$class->id,
            'name' => (string)$class->ten_lop,
            'code' => (string)($class->ma_lop ?? ''),
            'date_range' => $this->formatDateRange($class->ngay_bat_dau ?? null, $class->ngay_ket_thuc ?? null),
            'status' => $status,
            'status_label' => CenterClassSessionConstants::VIEW_STATUS_LABELS[$status],
            'student_count' => (int)($studentSummary['count'] ?? 0),
            'students' => collect($studentSummary['students'] ?? [])->map(static fn (array $student): array => $student + ['presence_key' => strtolower((string)$student['masv'])])->all(),
            'teachers' => $teachers,
            'teacher_people' => collect($teacherIds)->map(function (int $teacherId) use ($teacherProfiles): array {
                $profile = $teacherProfiles->get($teacherId);

                return [
                    'code' => trim((string)($profile->ma_gv ?? '')),
                    'name' => $this->formatTeacherName($profile),
                    'key' => strtolower(trim((string)($profile->email ?? ''))),
                ];
            })->filter(static fn (array $teacher): bool => '' !== $teacher['name'])->values()->all(),
            'session_count' => $mappedSessions->count(),
            'next_session' => $mappedSessions->first(
                fn (array $session): bool => in_array($session['status'], [
                    CenterClassSessionConstants::VIEW_STATUS_LIVE,
                    CenterClassSessionConstants::VIEW_STATUS_UPCOMING,
                ], true)
            ),
            'sessions_url' => route(
                'ad.center.online.class_sessions',
                ['classId' => (int)$class->id]
            ) . '?' . $sessionQuery,
            'students_url' => route(
                'ad.center.online.class_students',
                ['classId' => (int)$class->id]
            ),
            'learning_mode' => 'Trực tuyến',
            'room' => (string)($class->phong ?? 'Trực tuyến'),
            'capacity' => (int)($class->so_luong_toi_da ?? 0),
            'detail_url' => route('ad.center.lhp.show', ['id' => (int)$class->id]),
        ];
    }

    /**
     * Normalize online class list filters for repository queries.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeListFilters(array $filters): array
    {
        $today = now()->toDateString();
        $from = $filters['from'] ?? $today;

        return [
            'q' => trim((string)($filters['q'] ?? '')),
            'class_id' => isset($filters['class_id']) ? (int)$filters['class_id'] : null,
            'from' => $from,
            'to' => $filters['to'] ?? $from,
            'status' => $filters['status'] ?? CenterClassSessionConstants::LIST_FILTER_ALL,
            'sort' => $filters['sort'] ?? CenterClassSessionConstants::LIST_SORT_NEWEST,
            'per_page' => (int)($filters['per_page'] ?? 10),
        ];
    }

    /**
     * Collect teacher identifiers from class assignments.
     *
     * @param Collection $classes
     *
     * @return array
     */
    private function collectClassTeacherIds(Collection $classes): array
    {
        $teacherIds = [];

        foreach ($classes as $class) {
            $teacherIds = array_merge(
                $teacherIds,
                $this->decodeTeacherIds((string)($class->gv_chinh_json ?? '')),
                $this->decodeTeacherIds((string)($class->gv_phu_json ?? '')),
                array_filter([(int)($class->id_gv ?? 0), (int)($class->id_gv2 ?? 0)])
            );
        }

        return array_values(array_unique(array_filter($teacherIds)));
    }

    /**
     * Decode teacher identifiers from a class JSON field.
     *
     * @param string $json
     *
     * @return array
     */
    private function decodeTeacherIds(string $json): array
    {
        if ('' === trim($json)) {
            return [];
        }

        $decoded = json_decode($json, true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn ($id): int => (int)$id,
            $decoded
        )));
    }

    /**
     * Format a teacher name for a class row.
     *
     * @param object|null $teacher
     *
     * @return string
     */
    private function formatTeacherName(?object $teacher): string
    {
        if (!$teacher) {
            return '';
        }

        $name = trim((string)($teacher->hodem ?? '') . ' ' . (string)($teacher->ten ?? ''));

        return '' !== $name ? $name : (string)($teacher->email ?? '');
    }

    /**
     * Map an online session to the schedule response shape.
     *
     * @param object $session
     * @param bool $isAdmin
     *
     * @return array
     */
    private function mapOnlineSessionForView(object $session, bool $isAdmin): array
    {
        $session = $this->withPlatformLabel($this->withResolvedStatus($session));
        $session = $this->withScheduleViewFields($session, $isAdmin);
        $date = (string)$session->ngay;
        $status = match ($session->computed_status) {
            'live' => CenterClassSessionConstants::VIEW_STATUS_LIVE,
            'completed' => CenterClassSessionConstants::VIEW_STATUS_ENDED,
            'cancelled' => CenterClassSessionConstants::VIEW_STATUS_CANCELLED,
            default => CenterClassSessionConstants::VIEW_STATUS_UPCOMING,
        };

        if ($session->is_closed && CenterClassSessionConstants::VIEW_STATUS_LIVE === $status) {
            $status = CenterClassSessionConstants::VIEW_STATUS_ENDED;
        }

        return [
            'id' => (int)$session->id,
            'class_id' => (int)$session->center_lhp_id,
            'class_name' => (string)($session->ten_lop ?? ''),
            'class_code' => (string)($session->ma_lop ?? ''),
            'date' => $this->formatDate($date),
            'date_iso' => $date,
            'presence_url' => route('ad.center.online.presence', ['sessionId' => (int)$session->id]),
            'start_time' => substr((string)($session->gio_bat_dau ?? ''), 0, 5),
            'end_time' => substr((string)($session->gio_ket_thuc ?? ''), 0, 5),
            'platform' => (string)$session->platform,
            'is_bu' => (bool)($session->is_bu ?? false),
            'can_manage_materials' => in_array(
                $session->platform,
                MeetingPlatformConstants::SESSION_MATERIAL_PLATFORMS,
                true
            ),
            'platform_info' => $session->platform_info,
            'status' => $status,
            'status_label' => CenterClassSessionConstants::VIEW_STATUS_LABELS[$status],
            'access' => $session->access,
            'join_url' => $session->join_url,
            'is_internal_join' => (bool)$session->is_internal_join,
            'meeting_link_display' => $session->meeting_link_display,
            'is_closed' => (bool)$session->is_closed,
            'can_create_zoom' => (bool)$session->can_create_zoom,
            'room' => (string)($session->phong_hoc ?? 'Trực tuyến'),
            'config_url' => route('ad.center.classroom.config', ['lhpId' => $session->center_lhp_id]),
            'zoom_url' => route('ad.center.online.zoom', ['id' => $session->id]),
            'attendance_url' => route(
                'ad.center.attendance.rollcall',
                ['lhpId' => $session->center_lhp_id]
            ) . '?ngay=' . urlencode($date),
            'finish_url' => route('ad.center.online.finish', ['id' => $session->id]),
            'delete_url' => route('ad.center.online.destroy', ['id' => $session->id]),
            'delete_message' => sprintf(
                'Bạn chắc chắn muốn xóa buổi học %s-%s ngày %s của lớp %s chứ?',
                substr((string)($session->gio_bat_dau ?? ''), 0, 5),
                substr((string)($session->gio_ket_thuc ?? ''), 0, 5),
                $this->formatDate($date),
                (string)($session->ten_lop ?? '')
            ),
        ];
    }

    /**
     * Resolve a class status from its visible sessions.
     *
     * @param Collection $sessions
     *
     * @return string
     */
    private function resolveClassListStatus(Collection $sessions): string
    {
        if ($sessions->contains(fn (array $session): bool => CenterClassSessionConstants::VIEW_STATUS_LIVE === $session['status'])) {
            return CenterClassSessionConstants::VIEW_STATUS_LIVE;
        }

        if ($sessions->contains(fn (array $session): bool => CenterClassSessionConstants::VIEW_STATUS_UPCOMING === $session['status'])) {
            return CenterClassSessionConstants::VIEW_STATUS_UPCOMING;
        }

        if ($sessions->isNotEmpty() && $sessions->every(
            fn (array $session): bool => CenterClassSessionConstants::VIEW_STATUS_CANCELLED === $session['status']
        )) {
            return CenterClassSessionConstants::VIEW_STATUS_CANCELLED;
        }

        return CenterClassSessionConstants::VIEW_STATUS_ENDED;
    }

    /**
     * Format a date for the schedule interface.
     *
     * @param string $date
     *
     * @return string
     */
    private function formatDate(string $date): string
    {
        return Carbon::parse($date)->format('d/m/Y');
    }

    /**
     * Format a class date range.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return string
     */
    private function formatDateRange(?string $from, ?string $to): string
    {
        if (!$from && !$to) {
            return 'Chưa cập nhật thời gian';
        }

        if (!$from) {
            return 'Đến ' . $this->formatDate((string)$to);
        }

        if (!$to) {
            return 'Từ ' . $this->formatDate((string)$from);
        }

        return $this->formatDate($from) . ' — ' . $this->formatDate($to);
    }

    /**
     * Get filtered online schedules for list view.
     *
     * @param array $filters
     *
     * @return Collection
     */
    private function getFilteredOnlineSchedules(array $filters): Collection
    {
        $query = $this->getScheduleBaseQuery();

        $this->applyScheduleSearchFilter($query, $filters['q'] ?? '');
        $this->applyScheduleClassFilter($query, $filters['class_id'] ?? null);
        $this->applyScheduleClassNameFilter($query, $filters['class_name'] ?? '');
        $this->applyScheduleStatusFilter($query, $filters['status'] ?? 'all');

        if (!empty($filters['from'])) {
            $query->where('s.ngay_hoc', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->where('s.ngay_hoc', '<=', $filters['to']);
        }

        return $query->get()
            ->map(fn ($schedule) => $this->withOnlineListFields($schedule));
    }

    /**
     * Get filtered offline schedules for list view.
     *
     * @param array $filters
     *
     * @return Collection
     */
    private function getFilteredOfflineSchedules(array $filters): Collection
    {
        $query = $this->getOfflineScheduleBaseQuery();

        $this->applyOfflineScheduleSearchFilter($query, $filters['q'] ?? '');
        $this->applyOfflineScheduleClassFilter($query, $filters['class_id'] ?? null);
        $this->applyOfflineScheduleClassNameFilter($query, $filters['class_name'] ?? '');
        $this->applyOfflineScheduleStatusFilter($query, $filters['status'] ?? 'all');

        if (!empty($filters['from'])) {
            $query->where('ld.ngay', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->where('ld.ngay', '<=', $filters['to']);
        }

        return $query->get()
            ->map(fn ($schedule) => $this->withOfflineListFields($schedule));
    }

    /**
     * Paginate merged schedule collection.
     *
     * @param Collection $schedules
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    private function paginateScheduleCollection(Collection $schedules, int $perPage): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $schedules->forPage($page, $perPage)->values(),
            $schedules->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

    /**
     * Build offline teaching schedule query from lich_day.
     *
     * @return Builder
     */
    private function getOfflineScheduleBaseQuery(): Builder
    {
        return DB::table('table_center_lich_day AS ld')
            ->join('table_center_lophocphan AS l', 'ld.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->leftJoin(
                'table_giangvien AS schedule_gv',
                DB::raw('ld.email_gv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('schedule_gv.email COLLATE utf8mb4_unicode_ci')
            )
            ->whereNull('l.deleted_at')
            ->where(function (Builder $query) {
                $query->whereNull('ld.link_meeting')
                    ->orWhere('ld.link_meeting', '');
            })
            ->select(
                'ld.*',
                'ld.ngay AS ngay',
                'ld.ngay AS ngay_hoc',
                'l.ten_lop',
                'l.ma_lop',
                DB::raw("COALESCE(NULLIF(ld.phong_hoc, ''), NULLIF(l.phong, ''), 'Phòng học') AS phong_hoc"),
                DB::raw("COALESCE(NULLIF(schedule_gv.email, ''), NULLIF(gv.email, ''), NULLIF(ld.email_gv, ''), '') AS email_gv"),
                DB::raw("COALESCE(NULLIF(schedule_gv.ma_gv, ''), NULLIF(gv.ma_gv, ''), '') AS ma_gv"),
                DB::raw("TRIM(CONCAT(COALESCE(NULLIF(schedule_gv.hodem, ''), NULLIF(gv.hodem, ''), ''), ' ', COALESCE(NULLIF(schedule_gv.ten, ''), NULLIF(gv.ten, ''), ''))) AS ten_gv"),
                DB::raw("'offline' AS learning_mode"),
                DB::raw("'offline' AS room_type"),
                DB::raw("'Trực tiếp' AS room_type_label"),
                DB::raw("'Trực tiếp' AS mode_label")
            );
    }

    /**
     * Attach list view fields for online schedules.
     *
     * @param object $schedule
     *
     * @return object
     */
    private function withOnlineListFields(object $schedule): object
    {
        $schedule = $this->withPlatformLabel($this->withResolvedStatus($schedule));
        $schedule->learning_mode = 'online';
        $schedule->mode_label = 'Trực tuyến';
        $schedule->teacher_display_name = $this->formatTeacherDisplayName(
            (string)($schedule->ma_gv ?? ''),
            (string)($schedule->ten_gv ?? '')
        );

        return $schedule;
    }

    /**
     * Attach list view fields for offline schedules.
     *
     * @param object $schedule
     *
     * @return object
     */
    private function withOfflineListFields(object $schedule): object
    {
        $schedule = $this->withResolvedStatus($schedule);
        $schedule->learning_mode = 'offline';
        $schedule->room_type = 'offline';
        $schedule->room_type_label = 'Trực tiếp';
        $schedule->mode_label = 'Trực tiếp';
        $schedule->link_meeting = null;
        $schedule->meeting_platform = 'offline';
        $schedule->teacher_display_name = $this->formatTeacherDisplayName(
            (string)($schedule->ma_gv ?? ''),
            (string)($schedule->ten_gv ?? '')
        );

        return $schedule;
    }

    /**
     * Attach presentation data to one weekly schedule session.
     *
     * @param object $session
     * @param bool $isAdmin
     *
     * @return object
     */
    private function withScheduleViewFields(object $session, bool $isAdmin): object
    {
        $role = $isAdmin ? CenterMeetingAccessConstants::ROLE_ADMIN : CenterMeetingAccessConstants::ROLE_STUDENT;
        $access = $this->meetingAccessService->getAccessStatus($session, $role);
        $platform = $session->room_type ?? MeetingPlatformConstants::EXTERNAL;
        $isClosed = 'closed' === $access['status'];
        $joinUrl = null;

        if (!$isClosed && $access['accessible']) {
            $joinUrl = $this->meetingAccessService->getMeetingUrl($session, null, $isAdmin, $role);

            if ($isAdmin && !$joinUrl && !empty($session->link_meeting)) {
                $joinUrl = route('center.meet', ['sessionId' => $session->id], false);
            }
        }

        $session->access = $access;
        $session->platform = $platform;
        $session->platform_info = MeetingAccessService::getPlatformInfo($platform);
        $session->is_closed = $isClosed;
        $session->join_url = $joinUrl;
        $session->is_internal_join = in_array($platform, [MeetingPlatformConstants::WEBRTC, MeetingPlatformConstants::JITSI], true);
        $session->can_create_zoom = $isAdmin
            && !$isClosed
            && MeetingPlatformConstants::ZOOM === $platform
            && empty($session->link_meeting)
            && empty($session->meeting_url);
        $session->meeting_link_display = !empty($session->link_meeting)
            ? Str::limit($session->link_meeting, 60)
            : null;
        $session->delete_confirmation_date = Carbon::parse($session->ngay)->format('d/m/Y');

        return $session;
    }

    /**
     * Map one online session to a FullCalendar event payload.
     *
     * @param object $session
     * @return array
     */
    private function buildOnlineCalendarEvent(object $session): array
    {
        $session = $this->withPlatformLabel($this->withResolvedStatus($session));
        $meetingUrl = $this->resolveCalendarMeetingUrl($session);

        return [
            'id' => 'online_' . $session->id,
            'title' => ($session->ma_lop ? $session->ma_lop . ': ' : '') . $session->ten_lop,
            'start' => $session->ngay . 'T' . ($session->gio_bat_dau ?: '00:00:00'),
            'end' => $session->ngay . 'T' . ($session->gio_ket_thuc ?: '23:59:59'),
            'learning_mode' => 'online',
            'type' => 'online',
            'color' => '#6366f1',
            'extendedProps' => [
                'learning_mode' => 'online',
                'lhp_id' => $session->center_lhp_id,
                'session_id' => $session->id,
                'date' => $session->ngay,
                'start_time' => $session->gio_bat_dau,
                'end_time' => $session->gio_ket_thuc,
                'class_name' => $session->ten_lop,
                'class_code' => $session->ma_lop,
                'room' => 'Trực tuyến',
                'teacher' => $this->formatTeacherDisplayName(
                    (string)($session->ma_gv ?? ''),
                    (string)($session->ten_gv ?? '')
                ),
                'url' => $meetingUrl,
                'room_type' => $session->room_type,
                'room_type_label' => $session->room_type_label,
                'mode_label' => 'Trực tuyến',
                'status' => $session->computed_status,
            ],
        ];
    }

    /**
     * Resolve the classroom URL displayed in an online calendar event.
     *
     * @param object $session
     *
     * @return string|null
     */
    private function resolveCalendarMeetingUrl(object $session): ?string
    {
        if (in_array($session->computed_status, ['completed', 'cancelled'], true)) {
            return null;
        }

        if (in_array($session->meeting_platform, [
            MeetingPlatformConstants::JITSI,
            MeetingPlatformConstants::WEBRTC,
        ], true)) {
            return route('ad.center.classroom.join', ['sessionId' => $session->id], false);
        }

        if (MeetingPlatformConstants::BBB === $session->meeting_platform) {
            return route('center.meet', ['sessionId' => $session->id], false);
        }

        if (empty($session->link_meeting)) {
            return null;
        }

        return route('center.meet', ['sessionId' => $session->id], false);
    }

    /**
     * Map one offline session to a FullCalendar event payload.
     *
     * @param object $session
     * @return array
     */
    private function buildOfflineCalendarEvent(object $session): array
    {
        $session = $this->withResolvedStatus($session);

        return [
            'id' => 'offline_' . $session->id,
            'title' => ($session->ma_lop ? $session->ma_lop . ': ' : '') . $session->ten_lop,
            'start' => $session->ngay . 'T' . ($session->gio_bat_dau ?: '00:00:00'),
            'end' => $session->ngay . 'T' . ($session->gio_ket_thuc ?: '23:59:59'),
            'learning_mode' => 'offline',
            'type' => 'offline',
            'color' => '#10b981',
            'extendedProps' => [
                'learning_mode' => 'offline',
                'lhp_id' => $session->center_lhp_id,
                'session_id' => $session->id,
                'date' => $session->ngay,
                'start_time' => $session->gio_bat_dau,
                'end_time' => $session->gio_ket_thuc,
                'class_name' => $session->ten_lop,
                'class_code' => $session->ma_lop,
                'room' => $session->phong_hoc ?? '',
                'teacher' => $this->formatTeacherDisplayName(
                    (string)($session->ma_gv ?? ''),
                    (string)($session->ten_gv ?? '')
                ),
                'url' => null,
                'room_type' => 'offline',
                'room_type_label' => 'Trực tiếp',
                'mode_label' => 'Trực tiếp',
                'status' => $session->computed_status,
            ],
        ];
    }

    /**
     * Build base schedule query.
     *
     * @return Builder
     */
    private function getScheduleBaseQuery(): Builder
    {
        return DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'l.id', '=', 'cfg.center_lhp_id')
            ->whereNull('l.deleted_at')
            ->select(
                's.*',
                's.ngay_hoc AS ngay',
                's.meeting_url AS link_meeting',
                'l.ten_lop',
                'l.ma_lop',
                'l.cau_hinh_truc_tuyen',
                'l.phong AS phong_hoc',
                DB::raw("COALESCE(gv.email, '') AS email_gv"),
                DB::raw("COALESCE(gv.ma_gv, '') AS ma_gv"),
                DB::raw("TRIM(CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))) AS ten_gv"),
                DB::raw("COALESCE(cfg.room_type, s.meeting_platform, 'external') AS room_type")
            );
    }

    /**
     * Format a teacher name using the standard teacher code and full name.
     *
     * @param string $teacherCode
     * @param string $teacherName
     *
     * @return string
     */
    private function formatTeacherDisplayName(string $teacherCode, string $teacherName): string
    {
        $teacherCode = trim($teacherCode);
        $teacherName = trim($teacherName);

        if ('' !== $teacherCode && '' !== $teacherName) {
            return $teacherCode . ' - ' . $teacherName;
        }

        return $teacherName ?: 'Chưa phân công';
    }

    /**
     * Apply text search to schedule query.
     *
     * @param Builder $query
     * @param string $keyword
     *
     * @return void
     */
    private function applyScheduleSearchFilter(Builder $query, string $keyword): void
    {
        if ('' === $keyword) {
            return;
        }

        $query->where(function (Builder $query) use ($keyword) {
            $like = '%' . $keyword . '%';

            $query->where('l.ten_lop', 'like', $like)
                ->orWhere('l.ma_lop', 'like', $like)
                ->orWhere('gv.email', 'like', $like)
                ->orWhere('s.ghi_chu', 'like', $like);
        });
    }

    /**
     * Apply class filter to schedule query.
     *
     * @param Builder $query
     * @param int|null $classId
     *
     * @return void
     */
    private function applyScheduleClassFilter(Builder $query, ?int $classId): void
    {
        if (!$classId) {
            return;
        }

        $query->where('s.center_lhp_id', $classId);
    }

    /**
     * Apply class name filter to schedule query.
     *
     * @param Builder $query
     * @param string $className
     *
     * @return void
     */
    private function applyScheduleClassNameFilter(Builder $query, string $className): void
    {
        if ('' === $className) {
            return;
        }

        $query->where('l.ten_lop', $className);
    }

    /**
     * Apply status filter to schedule query.
     *
     * @param Builder $query
     * @param string $status
     *
     * @return void
     */
    private function applyScheduleStatusFilter(Builder $query, string $status): void
    {
        if ('all' === $status) {
            return;
        }

        $now = Carbon::now()->toDateTimeString();
        $cancelled = ['cancelled', 'huy', 'da_huy'];
        $live = ['live', 'dang_hoc', 'dang_dien_ra'];
        $completed = ['completed', 'da_hoc', 'da_ket_thuc'];
        $scheduled = ['scheduled', 'chua_hoc', 'sap_dien_ra', 'da_len_lich'];

        if ('cancelled' === $status) {
            $query->whereIn('s.trang_thai', $cancelled);

            return;
        }

        $query->where(function (Builder $query) use ($cancelled) {
            $query->whereNull('s.trang_thai')
                ->orWhereNotIn('s.trang_thai', $cancelled);
        });

        if ('live' === $status) {
            $query->where(function (Builder $query) use ($completed) {
                $query->whereNull('s.trang_thai')
                    ->orWhereNotIn('s.trang_thai', $completed);
            });
            $query->where(function (Builder $query) use ($live, $now) {
                $query->whereIn('s.trang_thai', $live)
                    ->orWhere(function (Builder $query) use ($now) {
                        $query->whereRaw("TIMESTAMP(s.ngay_hoc, COALESCE(s.gio_bat_dau, '00:00:00')) <= ?", [$now])
                            ->whereRaw("TIMESTAMP(s.ngay_hoc, COALESCE(s.gio_ket_thuc, '23:59:59')) >= ?", [$now]);
                    });
            });

            return;
        }

        if ('completed' === $status) {
            $query->where(function (Builder $query) use ($completed, $now) {
                $query->whereIn('s.trang_thai', $completed)
                    ->orWhereRaw("TIMESTAMP(s.ngay_hoc, COALESCE(s.gio_ket_thuc, '23:59:59')) < ?", [$now]);
            });

            return;
        }

        $query->where(function (Builder $query) use ($completed, $live) {
            $query->whereNull('s.trang_thai')
                ->orWhereNotIn('s.trang_thai', array_merge($completed, $live));
        });
        $query->where(function (Builder $query) use ($scheduled) {
            $query->whereIn('s.trang_thai', $scheduled)
                ->orWhereNull('s.trang_thai');
        });
        $query->whereRaw("TIMESTAMP(s.ngay_hoc, COALESCE(s.gio_bat_dau, '00:00:00')) > ?", [$now]);
    }

    /**
     * Apply text search to offline schedule query.
     *
     * @param Builder $query
     * @param string $keyword
     *
     * @return void
     */
    private function applyOfflineScheduleSearchFilter(Builder $query, string $keyword): void
    {
        if ('' === $keyword) {
            return;
        }

        $query->where(function (Builder $query) use ($keyword) {
            $like = '%' . $keyword . '%';

            $query->where('l.ten_lop', 'like', $like)
                ->orWhere('l.ma_lop', 'like', $like)
                ->orWhere('gv.email', 'like', $like)
                ->orWhere('ld.email_gv', 'like', $like)
                ->orWhere('ld.noi_dung', 'like', $like)
                ->orWhere('ld.phong_hoc', 'like', $like);
        });
    }

    /**
     * Apply class filter to offline schedule query.
     *
     * @param Builder $query
     * @param int|null $classId
     *
     * @return void
     */
    private function applyOfflineScheduleClassFilter(Builder $query, ?int $classId): void
    {
        if (!$classId) {
            return;
        }

        $query->where('ld.center_lhp_id', $classId);
    }

    /**
     * Apply class name filter to offline schedule query.
     *
     * @param Builder $query
     * @param string $className
     *
     * @return void
     */
    private function applyOfflineScheduleClassNameFilter(Builder $query, string $className): void
    {
        if ('' === $className) {
            return;
        }

        $query->where('l.ten_lop', $className);
    }

    /**
     * Apply status filter to offline schedule query.
     *
     * @param Builder $query
     * @param string $status
     *
     * @return void
     */
    private function applyOfflineScheduleStatusFilter(Builder $query, string $status): void
    {
        if ('all' === $status) {
            return;
        }

        $now = Carbon::now()->toDateTimeString();
        $cancelled = ['cancelled', 'huy', 'da_huy'];
        $live = ['live', 'dang_hoc', 'dang_dien_ra'];
        $completed = ['completed', 'da_hoc', 'da_ket_thuc'];
        $scheduled = ['scheduled', 'chua_hoc', 'sap_dien_ra', 'da_len_lich'];

        if ('cancelled' === $status) {
            $query->whereIn('ld.trang_thai', $cancelled);

            return;
        }

        $query->where(function (Builder $query) use ($cancelled) {
            $query->whereNull('ld.trang_thai')
                ->orWhereNotIn('ld.trang_thai', $cancelled);
        });

        if ('live' === $status) {
            $query->where(function (Builder $query) use ($completed) {
                $query->whereNull('ld.trang_thai')
                    ->orWhereNotIn('ld.trang_thai', $completed);
            });
            $query->where(function (Builder $query) use ($live, $now) {
                $query->whereIn('ld.trang_thai', $live)
                    ->orWhere(function (Builder $query) use ($now) {
                        $query->whereRaw("TIMESTAMP(ld.ngay, COALESCE(ld.gio_bat_dau, '00:00:00')) <= ?", [$now])
                            ->whereRaw("TIMESTAMP(ld.ngay, COALESCE(ld.gio_ket_thuc, '23:59:59')) >= ?", [$now]);
                    });
            });

            return;
        }

        if ('completed' === $status) {
            $query->where(function (Builder $query) use ($completed, $now) {
                $query->whereIn('ld.trang_thai', $completed)
                    ->orWhereRaw("TIMESTAMP(ld.ngay, COALESCE(ld.gio_ket_thuc, '23:59:59')) < ?", [$now]);
            });

            return;
        }

        $query->where(function (Builder $query) use ($completed, $live) {
            $query->whereNull('ld.trang_thai')
                ->orWhereNotIn('ld.trang_thai', array_merge($completed, $live));
        });
        $query->where(function (Builder $query) use ($scheduled) {
            $query->whereIn('ld.trang_thai', $scheduled)
                ->orWhereNull('ld.trang_thai');
        });
        $query->whereRaw("TIMESTAMP(ld.ngay, COALESCE(ld.gio_bat_dau, '00:00:00')) > ?", [$now]);
    }

    /**
     * Attach resolved status fields to schedule.
     *
     * @param object $schedule
     *
     * @return object
     */
    private function withResolvedStatus(object $schedule): object
    {
        $status = $this->resolveScheduleStatus($schedule);

        $schedule->computed_status = $status;
        $schedule->accent_class = match ($status) {
            'live' => 'live',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            default => 'scheduled',
        };
        $schedule->status_label = match ($status) {
            'live' => 'Đang diễn ra',
            'completed' => 'Đã kết thúc',
            'cancelled' => 'Hủy',
            default => 'Sắp diễn ra',
        };

        return $schedule;
    }

    /**
     * Resolve schedule status from stored value and current time.
     *
     * @param object $schedule
     *
     * @return string
     */
    private function resolveScheduleStatus(object $schedule): string
    {
        $storedStatus = $schedule->trang_thai ?? null;

        if (in_array($storedStatus, ['cancelled', 'huy', 'da_huy'], true)) {
            return 'cancelled';
        }

        if (in_array($storedStatus, ['live', 'dang_hoc', 'dang_dien_ra'], true)) {
            return 'live';
        }

        if (in_array($storedStatus, ['completed', 'da_hoc', 'da_ket_thuc'], true)) {
            return 'completed';
        }

        $start = Carbon::parse($schedule->ngay . ' ' . ($schedule->gio_bat_dau ?: '00:00:00'));
        $end = Carbon::parse($schedule->ngay . ' ' . ($schedule->gio_ket_thuc ?: '23:59:59'));
        $now = Carbon::now();

        if ($now->gte($start) && $now->lte($end)) {
            return 'live';
        }

        if ($now->gt($end)) {
            return 'completed';
        }

        return 'scheduled';
    }

    /**
     * Attach platform label to schedule.
     *
     * @param object $schedule
     *
     * @return object
     */
    private function withPlatformLabel(object $schedule): object
    {
        $platform = trim((string)($schedule->meeting_platform ?? ''));

        if ('' === $platform) {
            $platform = trim((string)($schedule->room_type ?? ''));
        }

        if ('' === $platform) {
            $platform = 'external';
        }

        $platformInfo = MeetingAccessService::getPlatformInfo($platform);

        $schedule->meeting_platform = $platform;
        $schedule->room_type = $platform;
        $schedule->room_type_label = $platformInfo['label'];
        $schedule->platform_info = $platformInfo;
        $schedule->uses_dynamic_meeting_link = MeetingPlatformConstants::BBB === $platform;

        return $schedule;
    }

    /**
     * Notify class students and the assigned teacher about a new online session.
     *
     * @param array $data
     *
     * @return void
     */
    private function notifyOnlineSessionCreated(array $data): void
    {
        $student = CenterNotificationSettingConstants::RECIPIENT_STUDENT;
        $teacher = CenterNotificationSettingConstants::RECIPIENT_TEACHER;
        $event = CenterNotificationSettingConstants::EVENT_ONLINE_CLASS;

        if (!$this->autoNotificationService->isEventEnabled($event, $student)
            && !$this->autoNotificationService->isEventEnabled($event, $teacher)) {
            return;
        }

        try {
            $classId = (int)$data['center_lhp_id'];
            $class = $this->autoNotificationService->getClassInfo($classId);
            $className = (string)($class->ten_lop ?? ('#' . $classId));
            $date = Carbon::parse($data['ngay'])->format(CenterNotificationSettingConstants::DATE_FORMAT);
            $start = substr((string)$data['gio_bat_dau'], 0, 5);
            $end = substr((string)$data['gio_ket_thuc'], 0, 5);
            $link = trim((string)($data['link_meeting'] ?? ''));
            $variables = [
                'ten_lop' => $className,
                'ma_lop' => (string)($class->ma_lop ?? ''),
                'ngay_hoc' => $date,
                'gio_bat_dau' => $start,
                'gio_ket_thuc' => $end,
                'link_hoc' => '' !== $link ? $link : CenterNotificationSettingConstants::LINK_FALLBACK,
            ];

            $this->autoNotificationService->notifyClassStudents($event, $classId, [
                'title' => sprintf(CenterNotificationSettingConstants::ONLINE_CLASS_STUDENT_TITLE, $className),
                'content' => sprintf(CenterNotificationSettingConstants::ONLINE_CLASS_STUDENT_CONTENT, $className, $date, $start, $end),
            ], $variables);
            $this->autoNotificationService->notifyTeacherByEmail($event, (string)$data['email_gv'], [
                'title' => sprintf(CenterNotificationSettingConstants::ONLINE_CLASS_TEACHER_TITLE, $className),
                'content' => sprintf(CenterNotificationSettingConstants::ONLINE_CLASS_TEACHER_CONTENT, $className, $date, $start, $end),
                'center_lhp_id' => $classId,
            ], $variables);
        } catch (Throwable $e) {
            report($e);
        }
    }
}

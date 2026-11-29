<?php

namespace App\Handler\Center\GiangVien;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\CenterStudentTagConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Constants\CenterNotificationConstants;
use App\Constants\CenterTimetableConstants;
use App\Constants\CenterTeachingRegulationConstants;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Repository\Center\ChuongTrinhRepository;
use App\Repository\Center\GvCenterDashboardRepository;
use App\Repository\Center\GvCenterRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterAttendanceRepository;
use App\Repository\Center\CenterReservationRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Services\BbbService;
use App\Services\Center\CenterClassLifecycleService;
use App\Services\Center\CenterClassSessionSyncService;
use App\Services\Center\CenterLeaderboardService;
use App\Services\Center\CenterQuestionBankImportService;
use App\Services\Center\GroupQuestionMediaService;
use App\Services\Center\CenterSessionLeaveMarkerService;
use App\Services\Center\CenterStudentLeaveSessionCancellationService;
use App\Services\Center\CenterStudentTagService;
use App\Services\Center\ClassroomRecordingAccessService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\Center\JlptCertificateLeaderboardService;
use App\Services\Center\JlptExamLeaderboardService;
use App\Services\Center\SessionTeachingHourService;
use App\Services\Center\LiveSessionCardService;
use App\Services\Center\OnlineSessionEvaluationService;
use App\Services\Center\ProgramContactService;
use App\Services\Center\ProgramFaqService;
use App\Services\Center\ProgramLearningRulesService;
use App\Services\Center\ProgramOverviewService;
use App\Services\Center\ProgramVersionService;
use App\Services\Center\CenterPdfPreviewService;
use App\Services\Center\CenterOfficePreviewService;
use App\Services\Center\CenterQuestionPayloadNormalizerService;
use App\Services\Center\CenterTeacherOnlineSessionFormatterService;
use App\Services\Center\GvCenterAttendanceScheduleService;
use App\Services\Center\GvCenterLeaveManagementService;
use App\Services\Center\GvCenterOnlineClassService;
use App\Services\Center\GvCenterQuestionBankService;
use App\Services\Center\GvCenterTimetableService;
use App\Services\MeetingAccessService;
use App\Validators\Request\CenterTeacherLeaveRequestValidator;
use App\Validators\Request\CenterTeacherDashboardValidator;
use App\Validators\Request\CenterTeacherProgramValidator;
use App\Validators\Request\GvCenterValidator;
use App\Validators\Request\NotificationValidator;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use InvalidArgumentException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use stdClass;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;
use App\Services\Center\GvCenterAttendanceAndHistoryService;
use App\Services\Center\GvCenterTeachingProgramService;

class GvCenterHandler
{
    public function __construct(
        private readonly CenterLeaderboardService $leaderboardService,
        private readonly CenterClassLifecycleService $classLifecycleService,
        private readonly CenterStudentTagService $studentTagService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly GvCenterDashboardRepository $dashboardRepository,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly CenterAttendanceRepository $attendanceRepository,
        private readonly CenterClassSessionSyncService $classSessionSyncService,
        private readonly TeacherLeaveRepository $teacherLeaveRepository,
        private readonly CenterTeacherLeaveRequestValidator $teacherLeaveRequestValidator,
        private readonly CenterTeacherDashboardValidator $teacherDashboardValidator,
        private readonly CenterTeacherProgramValidator $teacherProgramValidator,
        private readonly NotificationValidator $notificationValidator,
        private readonly NotificationRepository $notificationRepository,
        private readonly GvCenterRepository $repository,
        private readonly GvCenterValidator $gvCenterValidator,
        private readonly JlptExamLeaderboardService $examLeaderboardService,
        private readonly JlptCertificateLeaderboardService $certificateLeaderboardService,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly ClassroomRecordingAccessService $classroomRecordingAccessService,
        private readonly CenterQuestionBankImportService $questionBankImportService,
        private readonly CenterReservationRepository $reservationRepository,
        private readonly GroupQuestionMediaService $groupQuestionMediaService,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly BbbService $bbbService,
        private readonly SessionTeachingHourService $teachingHourService,
        private readonly OnlineSessionEvaluationService $onlineSessionEvaluationService,
        private readonly LiveSessionCardService $liveSessionCardService,
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly ProgramOverviewService $programOverviewService,
        private readonly ProgramLearningRulesService $programLearningRulesService,
        private readonly ProgramFaqService $programFaqService,
        private readonly ProgramContactService $programContactService,
        private readonly ProgramVersionService $programVersionService,
        private readonly CenterPdfPreviewService $pdfPreviewService,
        private readonly CenterOfficePreviewService $officePreviewService,
        private readonly CenterStudentLeaveSessionCancellationService $sessionCancellationService,
        private readonly CenterSessionLeaveMarkerService $leaveMarkerService,
        private readonly CenterQuestionPayloadNormalizerService $questionPayloadNormalizerService,
        private readonly CenterTeacherOnlineSessionFormatterService $teacherOnlineSessionFormatterService,
        private readonly GvCenterQuestionBankService $gvQuestionBankService,
        private readonly GvCenterAttendanceScheduleService $attendanceScheduleService,
        private readonly GvCenterOnlineClassService $onlineClassService,
        private readonly GvCenterTimetableService $timetableService,
        private readonly GvCenterLeaveManagementService $leaveManagementService,
        private readonly GvCenterAttendanceAndHistoryService $attendanceAndHistoryService,
        private readonly GvCenterTeachingProgramService $teachingProgramService
    ) {
    }

    /**
     * Get guard context.
     *
     * @return array|false
     */
    public function getGuardContext(): array|false
    {
        if (!session('is_center_gv') && !session('emailtrungtam')) {
            return false;
        }

        $gv = DB::table('table_giangvien')->where('email', session('emailgv'))->first();
        $isAdmin = false;

        return [
            'gv' => $gv,
            'is_admin' => $isAdmin,
            'class_ids' => $gv ? $this->getClassIds($gv) : [],
        ];
    }

    /**
     * Get class ids.
     *
     * @param object|null $gv
     *
     * @return array
     */
    public function getClassIds(object|null $gv): array
    {
        if (!$gv) {
            return [];
        }

        return $this->teacherLeaveRepository->getTeacherClassIds((int)$gv->id);
    }

    /**
     * Get shared teacher portal sidebar view data.
     *
     * @param int|null $teacherId
     * @param string $teacherEmail
     * @param string $teacherName
     * @param bool $isTimetable
     *
     * @return array
     */
    public function getSidebarViewData(
        ?int $teacherId,
        string $teacherEmail,
        string $teacherName,
        bool $isTimetable
    ): array {
        $classes = $teacherId
            ? $this->repository->getActiveClassesForSidebar($teacherId)
            : collect();
        $classIds = $classes->pluck('id')->map(static fn (mixed $id): int => (int)$id)->all();

        return [
            'gvEmail' => $teacherEmail,
            'gvDisplayName' => $teacherName,
            'gvClassCount' => $classes->count(),
            'gvClass11Count' => $classes->where('so_luong_toi_da', 1)->count(),
            'gvClassGrpCount' => $classes->where('so_luong_toi_da', '>', 1)->count(),
            'gvBtChamCount' => $this->dashboardRepository->countPendingGrading($classIds),
            'isTkb' => $isTimetable,
        ];
    }

    /**
     * Get dashboard view data.
     *
     * @param array $classIds
     * @param object|null $teacher
     *
     * @return array
     */
    public function getDashboardViewData(array $classIds, ?object $teacher = null): array
    {
        $this->classLifecycleService->synchronizeStatuses();

        $totalClasses = $this->dashboardRepository->countClasses($classIds);
        $weekSessions = $this->dashboardRepository->countWeekSessions($classIds);
        $pendingGrading = $this->dashboardRepository->countPendingGrading($classIds);
        $totalStudents = $this->dashboardRepository->countStudents($classIds);
        $myClasses = $this->prepareDashboardClasses(
            $this->dashboardRepository->getDashboardClasses($classIds, 5)
        );
        $todaySessions = $this->dashboardRepository->getTodaySessions($classIds);
        $upcomingSessions = $this->dashboardRepository->getUpcomingSessions($classIds, CenterTeacherDashboardConstants::UPCOMING_DAYS);
        $this->leaveMarkerService->markClassLeaves($upcomingSessions);

        try {
            $gvId = $teacher->id ?? null;

            if ($gvId && count($classIds) > 0) {
                foreach ($todaySessions->concat($upcomingSessions) as $sess) {
                    $lhpId = $sess->center_lhp_id ?? null;
                    $sessDate = $sess->ngay_hoc ?? null;

                    if ($lhpId && $sessDate) {
                        $leaveDays = DB::table('table_center_gv_baonghi')
                            ->where('gv_id', $gvId)
                            ->where('center_lhp_id', $lhpId)
                            ->where('ngay_nghi', $sessDate)
                            ->where('huy', false)
                            ->whereIn('trang_thai', ['da_duyet', 'dong_y', 'approved'])
                            ->where(function (Builder $query) use ($sess): void {
                                $query->whereNull('session_id')
                                    ->orWhere(function (Builder $sessionQuery) use ($sess): void {
                                        $sessionQuery->where('session_id', (int)$sess->id)
                                            ->where('session_type', CenterLearningModeConstants::ONLINE_MODE === ($sess->learning_mode ?? null) ? 'online' : 'offline');
                                    });
                            })
                            ->exists();

                        if ($leaveDays) {
                            $sess->is_leave = true;
                        }
                    }
                }
            }
        } catch (Throwable $e) {
        }
        $monthlyTeachingMinutes = $this->dashboardRepository->getCurrentMonthTeachingMinutes($classIds);
        $monthlyTeachingHours = round($monthlyTeachingMinutes / 60, CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
        $ungradedHomeworks = $this->dashboardRepository->getUngradedHomeworkSubmissions(
            $classIds,
            CenterTeacherDashboardConstants::UNGRADED_HOMEWORK_LIMIT
        );
        $todayTasks = $this->buildTodayTasks($classIds);
        $dashboardNotifications = $this->buildDashboardNotifications($teacher);
        $attentionStudents = $this->studentTagService->getDashboardAttentionStudents($classIds);
        $teacherDisplayName = trim((string)($teacher->ten_hien_thi ?? ''));

        if ('' === $teacherDisplayName) {
            $teacherDisplayName = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));
        }

        if ('' === $teacherDisplayName) {
            $teacherDisplayName = trim((string)session('tengv', '')) ?: 'Giảng viên';
        }

        return compact(
            'teacherDisplayName',
            'totalClasses',
            'weekSessions',
            'pendingGrading',
            'totalStudents',
            'myClasses',
            'todaySessions',
            'upcomingSessions',
            'monthlyTeachingHours',
            'ungradedHomeworks',
            'todayTasks',
            'dashboardNotifications',
            'attentionStudents'
        ) + [
            'todayJoinCards' => $this->liveSessionCardService->buildTodayCards($todaySessions),
            'nextSessionLabel' => $this->formatNextSessionLabel($upcomingSessions->first()),
            'teacherDashboardEmptyTodaySessions' => CenterTeacherDashboardConstants::EMPTY_TODAY_SESSIONS,
            'teacherDashboardEmptyUpcomingSessions' => CenterTeacherDashboardConstants::EMPTY_UPCOMING_SESSIONS,
            'teacherDashboardEmptyUngradedHomework' => CenterTeacherDashboardConstants::EMPTY_UNGRADED_HOMEWORK,
            'teacherDashboardEmptyTodayTasks' => CenterTeacherDashboardConstants::EMPTY_TODAY_TASKS,
            'teacherDashboardTodayTasksTitle' => CenterTeacherDashboardConstants::PANEL_TITLE_TODAY_TASKS,
            'teacherDashboardMonthlyHoursLabel' => CenterTeacherDashboardConstants::MONTHLY_TEACHING_HOURS_LABEL,
            'teacherDashboardMonthlyHoursHint' => CenterTeacherDashboardConstants::MONTHLY_TEACHING_HOURS_HINT,
            'teacherDashboardTeachingHoursUrl' => route(CenterTeacherDashboardConstants::ROUTE_TEACHING_HOURS),
            'teacherDashboardNotificationsTitle' => CenterNotificationConstants::PANEL_TITLE_NOTIFICATIONS,
            'teacherDashboardEmptyNotifications' => CenterNotificationConstants::EMPTY_NOTIFICATIONS,
            'teacherDashboardNotificationsViewAllLabel' => CenterNotificationConstants::VIEW_ALL_LABEL,
            'teacherDashboardNotificationsUrl' => route(CenterNotificationConstants::ROUTE_NOTIFICATION_LIST),
            'teacherDashboardNotificationUnreadLabel' => CenterNotificationConstants::UNREAD_LABEL,
            'teacherDashboardAttentionTitle' => CenterStudentTagConstants::PANEL_TITLE,
            'teacherDashboardEmptyAttention' => CenterStudentTagConstants::EMPTY_ATTENTION_LIST,
        ];
    }

    /**
     * Get teaching hours statistics view data.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getTeachingHoursViewData(array $ctx, array $filters = []): array
    {
        $teacher = $ctx['gv'] ?? null;
        $classIds = $ctx['class_ids'] ?? [];
        $defaultFrom = Carbon::now()->startOfMonth()->toDateString();
        $defaultTo = Carbon::now()->endOfMonth()->toDateString();
        $defaultRate = (float)CenterTeacherDashboardConstants::DEFAULT_TEACHING_HOUR_RATE;

        $from = !empty($filters['from']) ? (string)$filters['from'] : $defaultFrom;
        $to = !empty($filters['to']) ? (string)$filters['to'] : $defaultTo;

        $globalJlptRate = 150000.0;
        $globalKaiwaRate = 180000.0;

        if (Schema::hasTable('table_settings')) {
            $jlptVal = DB::table('table_settings')->where('key', 'center.salary_rate_jlpt')->value('value');

            if (null !== $jlptVal && is_numeric($jlptVal)) {
                $globalJlptRate = (float)$jlptVal;
            }
            $kaiwaVal = DB::table('table_settings')->where('key', 'center.salary_rate_kaiwa')->value('value');

            if (null !== $kaiwaVal && is_numeric($kaiwaVal)) {
                $globalKaiwaRate = (float)$kaiwaVal;
            }
        }

        $rateJlpt = ($teacher && isset($teacher->don_gia_jlpt) && (float)$teacher->don_gia_jlpt > 0)
            ? (float)$teacher->don_gia_jlpt
            : $globalJlptRate;

        $rateKaiwa = ($teacher && isset($teacher->don_gia_kaiwa) && (float)$teacher->don_gia_kaiwa > 0)
            ? (float)$teacher->don_gia_kaiwa
            : $globalKaiwaRate;

        $rateOther = ($teacher && isset($teacher->don_gia_gio) && (float)$teacher->don_gia_gio > 0)
            ? (float)$teacher->don_gia_gio
            : $defaultRate;

        $rate = $rateJlpt;

        $teacherName = $teacher
            ? trim(((string)($teacher->hodem ?? '')) . ' ' . ((string)($teacher->ten ?? '')))
            : 'Giảng viên';

        $hasCustomFilters = array_key_exists('from', $filters)
            || array_key_exists('to', $filters);

        $filterError = null;
        $fromDate = null;
        $toDate = null;

        try {
            $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
            $toDate = Carbon::createFromFormat('Y-m-d', $to)->startOfDay();

            if ($fromDate->format('Y-m-d') !== $from || $toDate->format('Y-m-d') !== $to) {
                $filterError = CenterTeacherDashboardConstants::FILTER_DATE_RANGE_INVALID;
            } elseif ($fromDate->gte($toDate)) {
                $filterError = CenterTeacherDashboardConstants::FILTER_DATE_RANGE_INVALID;
            }
        } catch (Throwable) {
            $filterError = CenterTeacherDashboardConstants::FILTER_DATE_RANGE_INVALID;
        }

        $sessions = collect();
        $totalSessions = 0;
        $totalHours = 0.0;
        $totalPay = 0.0;
        $totalHoursJlpt = 0.0;
        $totalPayJlpt = 0.0;
        $totalHoursKaiwa = 0.0;
        $totalPayKaiwa = 0.0;
        $totalHoursOther = 0.0;
        $totalPayOther = 0.0;
        $monthlyData = collect();

        if (null === $filterError) {
            $sessions = $this->dashboardRepository
                ->getTaughtSessionsForHoursReport($classIds, $from, $to)
                ->map(function (stdClass $session) use ($rateJlpt, $rateKaiwa, $rateOther) {
                    $classType = $this->teachingHourService->detectClassType($session);
                    $session->class_type = $classType;
                    $session->class_type_label = match ($classType) {
                        'jlpt' => 'JLPT',
                        'kaiwa' => 'Kaiwa',
                        default => 'Khác',
                    };
                    $sessionRate = match ($classType) {
                        'jlpt' => $rateJlpt,
                        'kaiwa' => $rateKaiwa,
                        default => $rateOther,
                    };
                    $session->rate = $sessionRate;

                    $soBuoi = isset($session->so_buoi_tinh_cong) && (float)$session->so_buoi_tinh_cong > 0
                        ? (float)$session->so_buoi_tinh_cong
                        : 1.0;
                    $session->so_buoi_tinh_cong = $soBuoi;

                    $isQualified = $this->teachingHourService->isQualifiedSession($session);
                    $session->is_qualified = $isQualified;

                    $hours = $isQualified ? $this->teachingHourService->getCompletedHours($session) : 0.0;
                    $session->hours = $hours;
                    $session->pay = round($hours * $sessionRate);

                    return $session;
                });

            $totalSessionsCount = round((float)$sessions->sum('so_buoi_tinh_cong'), 2);
            $totalSessions = (float)$totalSessionsCount == (int)$totalSessionsCount ? (int)$totalSessionsCount : $totalSessionsCount;
            $totalHours = round((float)$sessions->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
            $totalPay = round((float)$sessions->sum('pay'));

            $totalHoursJlpt = round((float)$sessions->where('class_type', 'jlpt')->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
            $totalPayJlpt = round((float)$sessions->where('class_type', 'jlpt')->sum('pay'));

            $totalHoursKaiwa = round((float)$sessions->where('class_type', 'kaiwa')->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
            $totalPayKaiwa = round((float)$sessions->where('class_type', 'kaiwa')->sum('pay'));

            $totalHoursOther = round((float)$sessions->where('class_type', 'other')->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
            $totalPayOther = round((float)$sessions->where('class_type', 'other')->sum('pay'));

            $monthlyData = $sessions
                ->groupBy(fn (stdClass $session) => Carbon::parse($session->ngay_hoc)->format('Y-m'))
                ->map(function (Collection $group, string $month) {
                    $hours = round((float)$group->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
                    $monthSessionsCount = round((float)$group->sum('so_buoi_tinh_cong'), 2);

                    $mHoursJlpt = round((float)$group->where('class_type', 'jlpt')->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
                    $mPayJlpt = round((float)$group->where('class_type', 'jlpt')->sum('pay'));
                    $mHoursKaiwa = round((float)$group->where('class_type', 'kaiwa')->sum('hours'), CenterTeacherDashboardConstants::MONTHLY_HOUR_DECIMALS);
                    $mPayKaiwa = round((float)$group->where('class_type', 'kaiwa')->sum('pay'));

                    return (object)[
                        'month' => $month,
                        'month_label' => 'Tháng ' . Carbon::createFromFormat('Y-m', $month)->format('m/Y'),
                        'sessions' => $group->values(),
                        'count' => (float)$monthSessionsCount == (int)$monthSessionsCount ? (int)$monthSessionsCount : $monthSessionsCount,
                        'hours' => $hours,
                        'pay' => round((float)$group->sum('pay')),
                        'hours_jlpt' => $mHoursJlpt,
                        'pay_jlpt' => $mPayJlpt,
                        'hours_kaiwa' => $mHoursKaiwa,
                        'pay_kaiwa' => $mPayKaiwa,
                    ];
                })
                ->sortKeys()
                ->values();
        }

        return [
            'gvName' => '' !== $teacherName ? $teacherName : 'Giảng viên',
            'from' => $from,
            'to' => $to,
            'rate' => $rate,
            'rateJlpt' => $rateJlpt,
            'rateKaiwa' => $rateKaiwa,
            'rateOther' => $rateOther,
            'totalSessions' => $totalSessions,
            'totalHours' => $totalHours,
            'totalPay' => $totalPay,
            'totalHoursJlpt' => $totalHoursJlpt,
            'totalPayJlpt' => $totalPayJlpt,
            'totalHoursKaiwa' => $totalHoursKaiwa,
            'totalPayKaiwa' => $totalPayKaiwa,
            'totalHoursOther' => $totalHoursOther,
            'totalPayOther' => $totalPayOther,
            'monthlyData' => $monthlyData,
            'hoursMetricNote' => CenterTeacherDashboardConstants::MONTHLY_TEACHING_HOURS_HINT,
            'filterError' => $filterError,
            'showFilterReset' => $hasCustomFilters,
            'filterApplyLabel' => CenterTeacherDashboardConstants::FILTER_APPLY_LABEL,
            'filterResetLabel' => CenterTeacherDashboardConstants::FILTER_RESET_LABEL,
            'filterResetUrl' => route(CenterTeacherDashboardConstants::ROUTE_TEACHING_HOURS),
        ];
    }

    /**
     * Get notification list view data for teacher.
     *
     * @param array $ctx
     *
     * @return array|null
     */
    public function getNotificationListViewData(array $ctx, ?int $limit = null): ?array
    {
        $teacher = $ctx['gv'] ?? null;

        if (!$teacher) {
            return null;
        }

        $notifications = $this->notificationRepository
            ->getForTeacher((int)$teacher->id, $limit)
            ->map(fn (stdClass $row) => $this->mapNotificationListItem($row));

        return [
            'notifications' => $notifications,
            'unreadCount' => $this->notificationRepository->countUnreadForTeacher((int)$teacher->id),
            'notificationPageTitle' => CenterNotificationConstants::PAGE_TITLE_NOTIFICATIONS,
            'notificationPanelTitle' => CenterNotificationConstants::PANEL_TITLE_NOTIFICATIONS,
            'notificationUnreadLabel' => CenterNotificationConstants::UNREAD_LABEL,
            'notificationReadLabel' => CenterNotificationConstants::READ_LABEL,
            'notificationTotalLabel' => CenterNotificationConstants::TOTAL_LABEL,
            'notificationEmptyMessage' => CenterNotificationConstants::EMPTY_NOTIFICATIONS,
            'notificationReadRouteName' => CenterNotificationConstants::ROUTE_NOTIFICATION_READ,
        ];
    }

    /**
     * Mark all teacher notifications as read.
     *
     * @param array $ctx
     *
     * @return void
     */
    public function markAllTeacherNotificationsRead(array $ctx): void
    {
        $teacher = $ctx['gv'] ?? null;

        if (!$teacher) {
            return;
        }

        $this->notificationRepository
            ->getForTeacher((int)$teacher->id)
            ->each(fn (stdClass $notification) => $this->notificationRepository->markRead(
                (int)$notification->id,
                CenterNotificationConstants::READER_TYPE_TEACHER,
                (string)$teacher->id
            ));
    }

    /**
     * Mark a teacher notification as read.
     *
     * @param int $notificationId
     * @param object $teacher
     *
     * @return array{ok: bool}
     */
    public function markTeacherNotificationRead(int $notificationId, object $teacher): array
    {
        $this->notificationRepository->markRead(
            $notificationId,
            CenterNotificationConstants::READER_TYPE_TEACHER,
            (string)$teacher->id
        );

        return ['ok' => true];
    }

    /**
     * Handle mark-read for teacher notification from controller.
     *
     * @param mixed $notificationId
     * @param array $context
     *
     * @throws ValidationException
     *
     * @return array{ok: bool, status: int}
     */
    public function handleMarkTeacherNotificationRead(mixed $notificationId, array $context): array
    {
        $validatedId = $this->notificationValidator->validateNotificationId($notificationId);
        $teacher = $context['gv'] ?? null;

        if (!$teacher) {
            $teacher = $this->findTeacherByEmail(session('emailgv'));
        }

        if (!$teacher) {
            return ['ok' => false, 'status' => 401];
        }

        $canRead = $this->notificationRepository
            ->getForTeacher((int)$teacher->id)
            ->contains(fn (stdClass $notification): bool => (int)$notification->id === $validatedId);

        if (!$canRead) {
            return ['ok' => false, 'status' => 404];
        }

        $this->markTeacherNotificationRead($validatedId, $teacher);

        return ['ok' => true, 'status' => 200];
    }

    /**
     * Get student leave requests view data.
     *
     * @param array $classIds
     * @param int|null $selectedClassId
     *
     * @return array
     */
    public function getStudentLeaveViewData(array $classIds, ?int $selectedClassId = null): array
    {
        return $this->leaveManagementService->getStudentLeaveViewData($classIds, $selectedClassId);
    }

    /**
     * Approve a student leave request.
     *
     * @param int $leaveId
     * @param array $classIds
     * @param string $processedBy
     * @param Request $request
     *
     * @return array
     */
    public function approveStudentLeave(int $leaveId, array $classIds, string $processedBy, Request $request): array
    {
        return $this->leaveManagementService->approveStudentLeave($leaveId, $classIds, $processedBy, $request);
    }

    /**
     * Reject a student leave request.
     *
     * @param int $leaveId
     * @param array $classIds
     * @param string $processedBy
     * @param Request $request
     *
     * @return array
     */
    public function rejectStudentLeave(int $leaveId, array $classIds, string $processedBy, Request $request): array
    {
        return $this->leaveManagementService->rejectStudentLeave($leaveId, $classIds, $processedBy, $request);
    }

    /**
     * Handle approve student leave request workflow.
     *
     * @param Request $request
     * @param array $context
     * @param int $leaveId
     *
     * @return array
     */
    public function handleApproveStudentLeave(Request $request, array $context, int $leaveId): array
    {
        return $this->leaveManagementService->handleApproveStudentLeave($request, $context, $leaveId);
    }

    /**
     * Handle reject student leave request workflow.
     *
     * @param Request $request
     * @param array $context
     * @param int $leaveId
     *
     * @return array
     */
    public function handleRejectStudentLeave(Request $request, array $context, int $leaveId): array
    {
        return $this->leaveManagementService->handleRejectStudentLeave($request, $context, $leaveId);
    }

    /**
     * Get classes view data.
     *
     * @param object|null $gv
     *
     * @return array
     */
    public function getClassesViewData(object|null $gv): array
    {
        $classes = $gv
            ? DB::table('table_center_lophocphan AS c')
                ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
                ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
                ->where(fn ($query) => $query->where('c.id_gv', $gv->id)->orWhere('c.id_gv2', $gv->id))
                ->whereNull('c.deleted_at')
                ->whereIn('c.id', $this->teacherLeaveRepository->getTeacherClassIds((int)$gv->id))
                ->select('c.*', 'p.ten AS ten_chuong_trinh', 'hp.tenhocphan', 'hp.mahocphan', DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS sv_count'))
                ->orderByDesc('c.id')
                ->get()
            : collect();

        return compact('classes');
    }

    /**
     * Get class sessions.
     *
     * @param int $classId
     *
     * @return Collection<int, stdClass>
     */
    public function getClassSessions(int $classId): Collection
    {
        return $this->onlineSessionRepository
            ->getClassSessionsForView($classId)
            ->map(function (stdClass $session) {
                $session->meeting_view = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
                    ? $this->meetingAccessService->getSessionViewData(
                        $session,
                        CenterMeetingAccessConstants::ROLE_TEACHER,
                        null,
                        false,
                        'gv.center.classroom.join'
                    )
                    : $this->buildOfflineCalendarAccess($session);

                return $session;
            });
    }

    /**
     * Render teacher online class index view.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderOnlineClassIndex(Request $request): View|RedirectResponse
    {
        return $this->onlineClassService->renderOnlineClassIndex($request);
    }

    /**
     * Render teacher online class detail view.
     *
     * @param int $classId
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderOnlineClassDetail(int $classId, Request $request): View|RedirectResponse
    {
        return $this->onlineClassService->renderOnlineClassDetail($classId, $request);
    }

    /**
     * Render teacher online class schedule view.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderOnlineClassScheduleIndex(Request $request): View|RedirectResponse
    {
        return $this->onlineClassService->renderOnlineClassScheduleIndex($request);
    }

    /**
     * Handle teacher joining an online session with selected material.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function handleJoinOnlineClassWithMaterial(int $sessionId, Request $request): RedirectResponse
    {
        return $this->onlineClassService->handleJoinOnlineClassWithMaterial($sessionId, $request);
    }

    /**
     * Handle teacher selecting session material via AJAX.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function handleSelectSessionMaterial(int $sessionId, Request $request): JsonResponse
    {
        return $this->onlineClassService->handleSelectSessionMaterial($sessionId, $request);
    }

    /**
     * Get ranking view data.
     *
     * @param object|null $gv
     * @param string|null $lhpFilter
     * @param string $period
     *
     * @return array
     */
    public function getRankingViewData(object|null $gv, string|null $lhpFilter, string $period = 'all'): array
    {
        $classes = $gv
            ? DB::table('table_center_lophocphan')
                ->where(fn ($query) => $query->where('id_gv', $gv->id)->orWhere('id_gv2', $gv->id))
                ->whereNull('deleted_at')
                ->whereIn('id', $this->teacherLeaveRepository->getTeacherClassIds((int)$gv->id))
                ->select('id', 'ten_lop', 'ma_lop')
                ->get()
            : collect();
        $classIds = $classes->pluck('id')->map(fn ($id) => (int)$id)->all();
        $selectedClassId = $lhpFilter ? (int)$lhpFilter : null;

        if ($selectedClassId && in_array($selectedClassId, $classIds, true)) {
            $payload = $this->leaderboardService->getLeaderboard('class', $selectedClassId, $period, 50);
        } else {
            $selectedClassId = null;
            $payload = $this->leaderboardService->getLeaderboardForClasses($classIds, $period, 50);
        }

        $rankings = collect($payload['top']);
        $updatedAt = $payload['updated_at'];

        return compact('classes', 'rankings', 'selectedClassId', 'period', 'updatedAt');
    }

    /**
     * Get timetable view data for a teacher.
     *
     * @param object|null $gv
     *
     * @return array
     */
    public function getTimetableViewData(object|null $gv): array
    {
        return $this->timetableService->getTimetableViewData($gv);
    }

    /**
     * Get weekly timetable data for a teacher.
     *
     * @param object|null $gv
     * @param array $filters
     *
     * @return array
     */
    public function getWeeklyTimetableData(object|null $gv, array $filters): array
    {
        return $this->timetableService->getWeeklyTimetableData($gv, $filters);
    }

    /**
     * Get monthly timetable data for a teacher.
     *
     * @param object|null $gv
     * @param array $filters
     *
     * @return array
     */
    public function getMonthlyTimetableData(object|null $gv, array $filters): array
    {
        return $this->timetableService->getMonthlyTimetableData($gv, $filters);
    }

    /**
     * Render monthly timetable view for teacher.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderMonthlyTimetable(Request $request): View|RedirectResponse
    {
        return $this->timetableService->renderMonthlyTimetable($request, $this->getGuardContext());
    }

    /**
     * Get program view data.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return array
     */
    public function getProgramViewData(object|null $gv, Request $request): array
    {
        return $this->teachingProgramService->getProgramViewData($gv, $request);
    }

    /**
     * Get an assigned program's detail data for a teacher.
     *
     * @param object|null $gv
     * @param int $programId
     *
     * @return array
     */
    public function getTeachingProgramDetailData(object|null $gv, int $programId): array
    {
        return $this->teachingProgramService->getTeachingProgramDetailData($gv, $programId);
    }

    /**
     * Stream a program PDF in the teacher learning view.
     *
     * @param int $documentId
     *
     * @return StreamedResponse
     */
    public function previewTeachingProgramDocument(int $documentId): StreamedResponse
    {
        return $this->teachingProgramService->previewTeachingProgramDocument($documentId);
    }

    /**
     * Preview an Office document in the teacher learning view.
     *
     * @param int $documentId
     *
     * @return Response|StreamedResponse
     */
    public function previewTeachingProgramOfficeDocument(int $documentId): Response|StreamedResponse
    {
        return $this->teachingProgramService->previewTeachingProgramOfficeDocument($documentId);
    }

    /**
     * Get teaching history view data for a teacher.
     *
     * @param object|null $gv
     * @param array|null $requestFilters
     *
     * @return array
     */
    public function getHistoryViewData(object|null $gv, ?array $requestFilters = null): array
    {
        return $this->attendanceAndHistoryService->getHistoryViewData($gv, $requestFilters);
    }

    /**
     * Export teaching history to Excel CSV format.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return mixed
     */
    public function exportHistoryExcel(object|null $gv, Request $request): mixed
    {
        return $this->attendanceAndHistoryService->exportHistoryExcel($gv, $request);
    }

    /**
     * Get a student evaluation for an assigned class session.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return array
     */
    public function getStudentEvaluation(object|null $gv, Request $request): array
    {
        return $this->attendanceAndHistoryService->getStudentEvaluation($gv, $request);
    }

    /**
     * Save a student evaluation for an assigned class session.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return array
     */
    public function saveStudentEvaluation(object|null $gv, Request $request): array
    {
        return $this->attendanceAndHistoryService->saveStudentEvaluation($gv, $request);
    }

    /**
     * Stream or redirect to a class session recording.
     *
     * @param object|null $gv
     * @param int $sessionId
     *
     * @return mixed
     */
    public function streamRecording(object|null $gv, int $sessionId): mixed
    {
        return $this->attendanceAndHistoryService->streamRecording($gv, $sessionId);
    }

    /**
     * Get attendance view data.
     *
     * @param object|null $gv
     *
     * @return array
     */
    public function getAttendanceViewData(object|null $gv): array
    {
        return $this->attendanceAndHistoryService->getAttendanceViewData($gv);
    }

    /**
     * Get attendance data.
     *
     * @param int $lhpId
     * @param string $ngay
     * @param int|null $sessionId
     *
     * @return array
     */
    public function getAttendanceData(int $lhpId, string $ngay, ?int $sessionId = null): array
    {
        return $this->attendanceAndHistoryService->getAttendanceData($lhpId, $ngay, $sessionId);
    }

    /**
     * Ensure the teacher is assigned to the attendance class.
     *
     * @param object|null $gv
     * @param int $classId
     *
     * @return void
     */
    public function authorizeAttendanceAccess(object|null $gv, int $classId): void
    {
        $this->attendanceAndHistoryService->authorizeAttendanceAccess($gv, $classId);
    }

    /**
     * Download attendance list.
     *
     * @param int $lhpId
     * @param string $ngay
     * @param bool $isAdmin
     * @param array $classIds
     * @param int|null $sessionId
     *
     * @return BinaryFileResponse
     */
    public function downloadAttendance(int $lhpId, string $ngay, bool $isAdmin, array $classIds, ?int $sessionId = null): BinaryFileResponse
    {
        return $this->attendanceAndHistoryService->downloadAttendance($lhpId, $ngay, $isAdmin, $classIds, $sessionId);
    }

    /**
     * Save attendance.
     *
     * @param array $data
     *
     * @return array
     */
    public function saveAttendance(array $data): array
    {
        return $this->attendanceAndHistoryService->saveAttendance($data);
    }

    /**
     * Save attendance note.
     *
     * @param array $data
     *
     * @return array
     */
    public function saveAttendanceNote(array $data): array
    {
        return $this->attendanceAndHistoryService->saveAttendanceNote($data);
    }

    /**
     * Save teaching content.
     *
     * @param array $data
     *
     * @return array
     */
    public function saveTeachingContent(array $data): array
    {
        return $this->attendanceAndHistoryService->saveTeachingContent($data);
    }

    /**
     * Save zoom link.
     *
     * @param array $data
     *
     * @return void
     */
    public function saveZoomLink(array $data): void
    {
        $this->attendanceAndHistoryService->saveZoomLink($data);
    }

    /**
     * Get session dates.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getSessionDates(int $lhpId): Collection
    {
        return $this->attendanceAndHistoryService->getSessionDates($lhpId);
    }

    /**
     * Get profile view data.
     *
     * @param object|null $gv
     * @param array $classIds
     *
     * @return array
     */
    public function getProfileViewData(object|null $gv, array $classIds): array
    {
        $classCount = count($classIds);
        $statistics = $this->repository->getTeachingProfileStatistics($classIds);
        $studentCount = $statistics['student_count'];
        $sessionCount = $statistics['session_count'];
        $homeworkCount = $statistics['homework_count'];

        return compact('gv', 'classCount', 'studentCount', 'sessionCount', 'homeworkCount');
    }

    /**
     * Update teacher profile.
     *
     * @param string $email
     * @param array $data
     *
     * @return string|null
     */
    public function updateTeacherProfile(string $email, array $data): ?string
    {
        $payload = [];

        if (array_key_exists('phone', $data)) {
            $payload['phone'] = null !== $data['phone'] ? trim((string)$data['phone']) : null;
        }

        if (array_key_exists('chucdanh', $data)) {
            $payload['chucdanh'] = null !== $data['chucdanh'] ? trim((string)$data['chucdanh']) : null;
        }

        if (array_key_exists('gioitinh', $data)) {
            $payload['gioitinh'] = '' !== (string)$data['gioitinh'] && null !== $data['gioitinh']
                ? (int)$data['gioitinh']
                : null;
        }

        $this->repository->updateTeacherProfileByEmail($email, $payload);

        return null;
    }

    /**
     * Get teacher leave view data.
     *
     * @param object|null $gv
     * @param bool $isAdmin
     *
     * @return array
     */
    public function getLeaveViewData(object|null $gv, bool $isAdmin): array
    {
        return $this->leaveManagementService->getLeaveViewData($gv, $isAdmin);
    }

    /**
     * Resolve teacher ID for leave actions.
     *
     * @param int|null $gvId
     * @param string|null $email
     *
     * @return int|null
     */
    public function resolveTeacherIdForLeave(int|null $gvId, string|null $email): ?int
    {
        return $this->leaveManagementService->resolveTeacherIdForLeave($gvId, $email);
    }

    /**
     * Create a teacher leave request.
     *
     * @param array $data
     *
     * @return int
     */
    public function createLeaveRequest(array $data): int
    {
        return $this->leaveManagementService->createLeaveRequest($data);
    }

    /**
     * Update teacher leave request status.
     *
     * @param int $id
     * @param string $status
     *
     * @return bool
     */
    public function updateLeaveStatus(int $id, string $status): bool
    {
        return $this->leaveManagementService->updateLeaveStatus($id, $status);
    }

    /**
     * Get sessions in teacher leave date range.
     *
     * @param int $teacherId
     * @param string $fromDate
     * @param string $toDate
     * @param bool $isAdmin
     *
     * @return array
     */
    public function getLeaveRangeData(int $teacherId, string $fromDate, string $toDate, bool $isAdmin = false): array
    {
        return $this->leaveManagementService->getLeaveRangeData($teacherId, $fromDate, $toDate, $isAdmin);
    }

    /**
     * Build leave range response payload.
     *
     * @param array $context
     * @param array $payload
     *
     * @return array
     */
    public function buildLeaveRangeResponse(array $context, array $payload): array
    {
        return $this->leaveManagementService->buildLeaveRangeResponse($context, $payload);
    }

    /**
     * Handle leave range sessions request.
     *
     * @param Request $request
     * @param array $context
     *
     * @return array
     */
    public function handleLeaveRangeSessionsRequest(Request $request, array $context): array
    {
        return $this->leaveManagementService->handleLeaveRangeSessionsRequest($request, $context);
    }

    /**
     * Submit a teacher leave request.
     *
     * @param array $context
     * @param array $payload
     * @param string|null $teacherEmail
     *
     * @return array
     */
    public function submitLeaveRequest(array $context, array $payload, string|null $teacherEmail): array
    {
        return $this->leaveManagementService->submitLeaveRequest($context, $payload, $teacherEmail);
    }

    /**
     * Handle cancelling a teacher leave request.
     *
     * @param int $id
     * @param array $context
     *
     * @return array
     */
    public function handleCancelLeaveRequest(int $id, array $context): array
    {
        return $this->leaveManagementService->handleCancelLeaveRequest($id, $context);
    }

    /**
     * Handle creating a teacher leave request.
     *
     * @param Request $request
     * @param array $context
     * @param string|null $teacherEmail
     *
     * @return array
     */
    public function handleCreateLeaveRequest(Request $request, array $context, string|null $teacherEmail): array
    {
        return $this->leaveManagementService->handleCreateLeaveRequest($request, $context, $teacherEmail);
    }

    /**
     * Find teacher by email.
     *
     * @param string|null $email
     *
     * @return object|null
     */
    public function findTeacherByEmail(string|null $email): object|null
    {
        if (!$email) {
            return null;
        }

        return $this->teacherLeaveRepository->findTeacherByEmail($email);
    }

    /**
     * Get teaching regulation view data for teacher portal.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getQuyDinhViewData(Request $request): array
    {
        $rules = $this->repository->getActiveQuyDinhGvList($request->all());

        $rules->getCollection()->transform(function (object $rule): object {
            $rule->created_at_formatted = !empty($rule->created_at)
                ? Carbon::parse($rule->created_at)->format('d/m/Y H:i')
                : '';
            $rule->type_label = CenterTeachingRegulationConstants::TYPE_LABELS[$rule->loai ?? ''] ?? ($rule->loai ?? 'Chung');

            return $rule;
        });

        return [
            'rules' => $rules,
            'ruleTypeLabels' => CenterTeachingRegulationConstants::TYPE_LABELS,
            'currentLoai' => (string)$request->input('loai', ''),
            'currentSearch' => (string)$request->input('search', ''),
            'currentSort' => (string)$request->input('sort', 'sequence'),
        ];
    }

    /**
     * Get question bank view data for teacher portal.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getQuestionBankViewData(array $ctx, array $filters = []): array
    {
        return $this->gvQuestionBankService->getQuestionBankViewData($ctx, $filters);
    }

    /**
     * Get question bank item detail.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array|null
     */
    public function getQuestionBankDetail(array $ctx, int $id): ?array
    {
        return $this->gvQuestionBankService->getQuestionBankDetail($ctx, $id);
    }

    /**
     * Store a new question bank item.
     *
     * @param array $ctx
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function storeQuestionBankItem(array $ctx, array $data, ?UploadedFile $mediaFile = null): array
    {
        return $this->gvQuestionBankService->storeQuestionBankItem($ctx, $data, $mediaFile);
    }

    /**
     * Update an existing question bank item.
     *
     * @param array $ctx
     * @param int $id
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function updateQuestionBankItem(array $ctx, int $id, array $data, ?UploadedFile $mediaFile = null): array
    {
        return $this->gvQuestionBankService->updateQuestionBankItem($ctx, $id, $data, $mediaFile);
    }

    /**
     * Delete a question bank item.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array
     */
    public function deleteQuestionBankItem(array $ctx, int $id): array
    {
        return $this->gvQuestionBankService->deleteQuestionBankItem($ctx, $id);
    }

    /**
     * Get question group detail.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array|null
     */
    public function getQuestionGroupDetail(array $ctx, int $id): ?array
    {
        return $this->gvQuestionBankService->getQuestionGroupDetail($ctx, $id);
    }

    /**
     * Store a new question group.
     *
     * @param array $ctx
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function storeQuestionGroup(array $ctx, array $data, ?UploadedFile $mediaFile = null): array
    {
        return $this->gvQuestionBankService->storeQuestionGroup($ctx, $data, $mediaFile);
    }

    /**
     * Update an existing question group.
     *
     * @param array $ctx
     * @param int $id
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function updateQuestionGroup(array $ctx, int $id, array $data, ?UploadedFile $mediaFile = null): array
    {
        return $this->gvQuestionBankService->updateQuestionGroup($ctx, $id, $data, $mediaFile);
    }

    /**
     * Delete a question group.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array
     */
    public function deleteQuestionGroup(array $ctx, int $id): array
    {
        return $this->gvQuestionBankService->deleteQuestionGroup($ctx, $id);
    }

    /**
     * Quick-create a question bank category.
     *
     * @param array $ctx
     * @param array $data
     *
     * @return array
     */
    public function danhMucThemNhanh(array $ctx, array $data): array
    {
        return $this->gvQuestionBankService->danhMucThemNhanh($ctx, $data);
    }

    /**
     * Get view data for creating a question group.
     *
     * @param array $ctx
     *
     * @return array|null
     */
    public function getGroupCreateViewData(array $ctx): ?array
    {
        return $this->gvQuestionBankService->getGroupCreateViewData($ctx);
    }

    /**
     * Get view data for editing a question group.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array|null
     */
    public function getGroupEditViewData(array $ctx, int $id): ?array
    {
        return $this->gvQuestionBankService->getGroupEditViewData($ctx, $id);
    }

    /**
     * Search standalone bank questions for group picker.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function searchBankQuestionsForGroup(array $ctx, Request $request): array
    {
        return $this->gvQuestionBankService->searchBankQuestionsForGroup($ctx, $request);
    }

    /**
     * Preview standalone bank questions for group picker.
     *
     * @param array $ctx
     * @param array $ids
     *
     * @return array
     */
    public function previewBankQuestionsForGroup(array $ctx, array $ids): array
    {
        return $this->gvQuestionBankService->previewBankQuestionsForGroup($ctx, $ids);
    }

    /**
     * Search source question groups for group picker.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function searchSourceGroupsForGroup(array $ctx, Request $request): array
    {
        return $this->gvQuestionBankService->searchSourceGroupsForGroup($ctx, $request);
    }

    /**
     * Get items of a source question group.
     *
     * @param array $ctx
     * @param int $groupId
     *
     * @return array
     */
    public function sourceGroupItemsForGroup(array $ctx, int $groupId): array
    {
        return $this->gvQuestionBankService->sourceGroupItemsForGroup($ctx, $groupId);
    }

    /**
     * Preview items of a source question group.
     *
     * @param array $ctx
     * @param int $groupId
     * @param array $ids
     *
     * @return array
     */
    public function previewGroupItemsForGroup(array $ctx, int $groupId, array $ids): array
    {
        return $this->gvQuestionBankService->previewGroupItemsForGroup($ctx, $groupId, $ids);
    }

    /**
     * Preview single questions from uploaded files.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function previewImportQuestions(array $ctx, Request $request): array
    {
        if (empty($ctx['is_admin'])) {
            throw new InvalidArgumentException('Giáo viên chỉ có quyền xem, không có quyền import câu hỏi.');
        }

        return $this->questionBankImportService->previewImportQuestions($request);
    }

    /**
     * Review edited import questions.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function reviewImportQuestions(array $ctx, Request $request): array
    {
        if (empty($ctx['is_admin'])) {
            throw new InvalidArgumentException('Giáo viên chỉ có quyền xem, không có quyền import câu hỏi.');
        }

        return $this->questionBankImportService->reviewImportQuestions($request);
    }

    /**
     * Import single questions from spreadsheet.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function importQuestions(array $ctx, Request $request): array
    {
        if (empty($ctx['is_admin'])) {
            throw new InvalidArgumentException('Giáo viên chỉ có quyền xem, không có quyền import câu hỏi.');
        }

        $gv = $ctx['gv'] ?? null;
        $createdBy = $gv->email ?? (session('emailgv') ?? ($gv->username ?? 'gv'));

        return $this->questionBankImportService->importQuestions($request, $createdBy);
    }

    /**
     * Download the question group import template.
     *
     * @return BinaryFileResponse
     */
    public function downloadGroupImportTemplate(): BinaryFileResponse
    {
        return $this->questionBankImportService->downloadGroupImportTemplate();
    }

    /**
     * Import question groups from spreadsheet.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function importQuestionGroup(array $ctx, Request $request): array
    {
        if (empty($ctx['is_admin'])) {
            throw new InvalidArgumentException('Giáo viên chỉ có quyền xem, không có quyền import nhóm câu hỏi.');
        }

        $gv = $ctx['gv'] ?? null;
        $createdBy = $gv->email ?? (session('emailgv') ?? ($gv->username ?? 'gv'));

        return $this->questionBankImportService->importQuestionGroup($request, $createdBy);
    }

    /**
     * Calculate duration between start and end time in minutes.
     *
     * @param string $start
     * @param string $end
     *
     * @return int
     */
    private function calculateSlotMinutes(string $start, string $end): int
    {
        if ('' === $start || '' === $end) {
            return 90;
        }

        $startParts = explode(':', $start);
        $endParts = explode(':', $end);

        if (count($startParts) < 2 || count($endParts) < 2) {
            return 90;
        }

        $startMin = (int)$startParts[0] * 60 + (int)$startParts[1];
        $endMin = (int)$endParts[0] * 60 + (int)$endParts[1];

        return ($endMin > $startMin) ? ($endMin - $startMin) : 90;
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
     * Resolve a calendar status for online and offline sessions.
     *
     * @param stdClass $session
     * @param array $meetingView
     *
     * @return string
     */
    private function resolveTeacherCalendarStatus(stdClass $session, array $meetingView): string
    {
        $rawStatus = (string)($session->trang_thai ?? '');

        if (in_array($rawStatus, [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ], true)) {
            return 'cancelled';
        }

        if (in_array($rawStatus, [
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
            CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED,
        ], true)) {
            return 'closed';
        }

        if (CenterLearningModeConstants::ONLINE_MODE === (string)$session->learning_mode) {
            return (string)($meetingView['access']['status'] ?? 'upcoming');
        }

        $now = now();
        $startsAt = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau);
        $endsAt = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_ket_thuc);

        if ($now->lt($startsAt)) {
            return 'upcoming';
        }

        return $now->lte($endsAt) ? 'live' : 'closed';
    }

    /**
     * Prepare class statuses for dashboard display.
     *
     * @param Collection $classes
     *
     * @return Collection
     */
    private function prepareDashboardClasses(Collection $classes): Collection
    {
        return $classes->each(function (stdClass $class): void {
            $status = (string)($class->trang_thai ?? CenterClassLifecycleConstants::STATUS_DRAFT);
            $class->status_label = CenterClassLifecycleConstants::STATUS_LABELS[$status]
                ?? CenterClassLifecycleConstants::STATUS_LABELS[CenterClassLifecycleConstants::STATUS_DRAFT];
            $class->status_class = in_array(
                $status,
                CenterClassLifecycleConstants::ALLOWED_STATUSES,
                true
            )
                ? $status
                : CenterClassLifecycleConstants::STATUS_DRAFT;
        });
    }

    /**
     * Build dashboard notifications.
     *
     * @param object|null $teacher
     *
     * @return Collection
     */
    private function buildDashboardNotifications(?object $teacher): Collection
    {
        if (!$teacher) {
            return collect();
        }

        return $this->notificationRepository
            ->getForTeacher(
                (int)$teacher->id,
                CenterNotificationConstants::DASHBOARD_NOTIFICATION_LIMIT
            )
            ->map(fn (stdClass $row) => $this->mapNotificationListItem($row))
            ->values();
    }

    /**
     * Map notification row for teacher list/dashboard display.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function mapNotificationListItem(stdClass $row): stdClass
    {
        $type = (string)($row->loai ?? CenterNotificationConstants::TYPE_INFO);
        $content = trim((string)($row->content ?? ''));
        $isUnread = empty($row->read_at);
        $category = $this->resolveNotificationCategory($row);
        $destinationUrl = $this->resolveNotificationDestination($category, $row);

        return (object)[
            'id' => (int)$row->id,
            'title' => (string)($row->title ?? ''),
            'content' => $content,
            'content_preview' => '' === $content
                ? ''
                : Str::limit($content, CenterNotificationConstants::CONTENT_PREVIEW_LENGTH),
            'content_html' => '' === $content ? '' : nl2br(e($content)),
            'type' => $type,
            'type_label' => CenterNotificationConstants::TYPE_LABELS[$type]
                ?? CenterNotificationConstants::TYPE_LABELS[CenterNotificationConstants::TYPE_INFO],
            'type_icon' => CenterNotificationConstants::TYPE_ICONS[$type]
                ?? CenterNotificationConstants::TYPE_ICONS[CenterNotificationConstants::TYPE_INFO],
            'badge_color' => CenterNotificationConstants::TYPE_BADGE_COLORS[$type]
                ?? CenterNotificationConstants::TYPE_BADGE_COLORS[CenterNotificationConstants::TYPE_INFO],
            'category' => $category,
            'category_label' => CenterNotificationConstants::CATEGORY_LABELS[$category],
            'category_icon' => CenterNotificationConstants::CATEGORY_ICONS[$category],
            'is_unread' => $isUnread,
            'card_class' => $isUnread
                ? CenterNotificationConstants::CARD_CLASS_UNREAD
                : CenterNotificationConstants::CARD_CLASS_READ,
            'read_status_label' => $isUnread
                ? CenterNotificationConstants::UNREAD_LABEL
                : CenterNotificationConstants::READ_LABEL,
            'sender_label' => $this->resolveNotificationSender($row),
            'delivery_method_label' => $this->formatDeliveryMethods($row),
            'created_at_label' => !empty($row->created_at)
                ? Carbon::parse($row->created_at)->format(CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT)
                : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER,
            'created_at_human' => !empty($row->created_at)
                ? Carbon::parse($row->created_at)->diffForHumans()
                : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER,
            'url' => $destinationUrl,
            'read_url' => route(CenterNotificationConstants::ROUTE_NOTIFICATION_READ, ['id' => (int)$row->id]),
        ];
    }

    /**
     * Resolve the business category without changing the legacy notification schema.
     */
    private function resolveNotificationCategory(stdClass $row): string
    {
        $searchable = Str::lower(trim((string)($row->title ?? '') . ' ' . (string)($row->content ?? '')));

        if (Str::contains($searchable, ['lịch họp', 'buổi họp', 'họp giảng viên'])) {
            return CenterNotificationConstants::CATEGORY_MEETING;
        }

        if (Str::contains($searchable, ['cập nhật giáo trình', 'cập nhật chương trình', 'tài liệu giảng dạy'])) {
            return CenterNotificationConstants::CATEGORY_CURRICULUM_UPDATE;
        }

        return CenterNotificationConstants::CATEGORY_GENERAL;
    }

    /**
     * Resolve the most relevant existing teacher page for a notification.
     */
    private function resolveNotificationDestination(string $category, stdClass $row): string
    {
        if (CenterNotificationConstants::CATEGORY_MEETING === $category) {
            if (!empty($row->center_lhp_id)) {
                return route('center.gv.lophoc.detail', ['id' => (int)$row->center_lhp_id]);
            }

            return route(CenterNotificationConstants::ROUTE_MEETING_DESTINATION);
        }

        if (CenterNotificationConstants::CATEGORY_CURRICULUM_UPDATE === $category) {
            if (!empty($row->center_lhp_id)) {
                return route('center.gv.lophoc.detail', ['id' => (int)$row->center_lhp_id]);
            }

            return route(CenterNotificationConstants::ROUTE_CURRICULUM_DESTINATION);
        }

        return route(CenterNotificationConstants::ROUTE_NOTIFICATION_LIST);
    }

    /**
     * Resolve the sender label for a notification.
     *
     * @param stdClass $row
     *
     * @return string
     */
    private function resolveNotificationSender(stdClass $row): string
    {
        $sender = trim((string)($row->sent_by ?? ''));

        return '' === $sender || CenterNotificationConstants::SYSTEM_SENDER === $sender
            ? CenterNotificationConstants::SENDER_FALLBACK
            : $sender;
    }

    /**
     * Format notification channels for display.
     *
     * @param stdClass $row
     *
     * @return string
     */
    private function formatDeliveryMethods(stdClass $row): string
    {
        $channels = array_filter(array_map('trim', explode(',', (string)($row->hinh_thuc ?? ''))));
        $labels = array_map(
            fn (string $channel): string => CenterNotificationConstants::DELIVERY_METHOD_LABELS[$channel] ?? $channel,
            $channels
        );

        return empty($labels)
            ? CenterNotificationConstants::DELIVERY_METHOD_LABELS[CenterNotificationConstants::CHANNEL_WEB]
            : implode(', ', array_unique($labels));
    }

    /**
     * Build today's actionable task feed for teacher dashboard.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    private function buildTodayTasks(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $today = Carbon::today()->toDateString();
        $limit = CenterTeacherDashboardConstants::TODAY_TASK_LIMIT;

        $gradeTasks = $this->mapGradeHomeworkTasks(
            $this->dashboardRepository->getUngradedHomeworkSubmissions($classIds, $limit)
        );
        $scoreTasks = $this->mapUpdateScoreTasks(
            $this->dashboardRepository->getPendingExamScoreUpdates($classIds, $limit)
        );

        $priorityTasks = $gradeTasks
            ->merge($scoreTasks)
            ->sortByDesc(fn (stdClass $task) => $task->sort_at)
            ->values();

        $remaining = max(0, $limit - $priorityTasks->count());
        $commentTasks = $remaining > 0
            ? $this->mapCommentHomeworkTasks(
                $this->dashboardRepository->getPendingCommentHomeworkSubmissions($classIds, $remaining, $today)
            )
            : collect();

        return $priorityTasks
            ->merge($commentTasks)
            ->sortByDesc(fn (stdClass $task) => $task->sort_at)
            ->values()
            ->take($limit);
    }

    /**
     * Map ungraded homework rows to dashboard tasks.
     *
     * @param Collection $rows
     *
     * @return Collection
     */
    private function mapGradeHomeworkTasks(Collection $rows): Collection
    {
        return $rows->map(function (stdClass $row) {
            $studentName = $this->resolvePersonLabel($row->student_name ?? null, $row->masv ?? null);
            $className = $row->ten_lop ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_CLASS;
            $homeworkName = $row->homework_name ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_HOMEWORK;

            return $this->makeTodayTask(
                CenterTeacherDashboardConstants::TASK_TYPE_GRADE_HOMEWORK,
                $homeworkName,
                sprintf(
                    CenterTeacherDashboardConstants::TASK_META_GRADE,
                    $className,
                    $studentName,
                    $this->formatDateTime($row->ngay_nop ?? null)
                ),
                route(CenterTeacherDashboardConstants::ROUTE_HOMEWORK_GRADING, [
                    'submitId' => (int)$row->submission_id,
                ]),
                $row->ngay_nop ?? null
            );
        });
    }

    /**
     * Map homework rows missing comments to dashboard tasks.
     *
     * @param Collection $rows
     *
     * @return Collection
     */
    private function mapCommentHomeworkTasks(Collection $rows): Collection
    {
        return $rows->map(function (stdClass $row) {
            $studentName = $this->resolvePersonLabel($row->student_name ?? null, $row->masv ?? null);
            $className = $row->ten_lop ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_CLASS;
            $homeworkName = $row->homework_name ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_HOMEWORK;

            return $this->makeTodayTask(
                CenterTeacherDashboardConstants::TASK_TYPE_COMMENT,
                sprintf(CenterTeacherDashboardConstants::TASK_TITLE_COMMENT, $homeworkName),
                sprintf(
                    CenterTeacherDashboardConstants::TASK_META_SIMPLE,
                    $className,
                    $studentName
                ),
                route(CenterTeacherDashboardConstants::ROUTE_HOMEWORK_GRADING, [
                    'submitId' => (int)$row->submission_id,
                ]),
                $row->ngay_cham ?? $row->ngay_nop ?? null
            );
        });
    }

    /**
     * Map pending exam score rows to dashboard tasks.
     *
     * @param Collection $rows
     *
     * @return Collection
     */
    private function mapUpdateScoreTasks(Collection $rows): Collection
    {
        return $rows->map(function (stdClass $row) {
            $studentName = $this->resolvePersonLabel($row->student_name ?? null, $row->masv ?? null);
            $className = $row->ten_lop ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_CLASS;
            $examTitle = $row->exam_title ?: CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_EXAM;

            return $this->makeTodayTask(
                CenterTeacherDashboardConstants::TASK_TYPE_UPDATE_SCORE,
                sprintf(CenterTeacherDashboardConstants::TASK_TITLE_SCORE, $examTitle),
                sprintf(
                    CenterTeacherDashboardConstants::TASK_META_SIMPLE,
                    $className,
                    $studentName
                ),
                route(CenterTeacherDashboardConstants::ROUTE_EXAM_ATTEMPT, [
                    'examId' => (int)$row->exam_id,
                    'attemptId' => (int)$row->attempt_id,
                ]),
                $row->submitted_at ?? null
            );
        });
    }

    /**
     * Create a normalized today-task object for the dashboard view.
     *
     * @param string $type
     * @param string $title
     * @param string $meta
     * @param string $url
     * @param mixed $sortAt
     *
     * @return stdClass
     */
    private function makeTodayTask(string $type, string $title, string $meta, string $url, mixed $sortAt): stdClass
    {
        return (object)[
            'type' => $type,
            'type_label' => CenterTeacherDashboardConstants::TASK_TYPE_LABELS[$type] ?? $type,
            'type_icon' => CenterTeacherDashboardConstants::TASK_TYPE_ICONS[$type]
                ?? CenterTeacherDashboardConstants::TASK_ICON_FALLBACK,
            'badge_color' => CenterTeacherDashboardConstants::TASK_TYPE_BADGE_COLORS[$type]
                ?? CenterTeacherDashboardConstants::TASK_BADGE_COLOR_FALLBACK,
            'title' => $title,
            'meta' => $meta,
            'url' => $url,
            'sort_at' => $sortAt ? Carbon::parse($sortAt)->timestamp : 0,
        ];
    }

    /**
     * Resolve display name for a student.
     *
     * @param string|null $name
     * @param string|null $masv
     *
     * @return string
     */
    private function resolvePersonLabel(?string $name, ?string $masv): string
    {
        $trimmed = trim((string)$name);

        if ('' !== $trimmed) {
            return $trimmed;
        }

        if ($masv) {
            return (string)$masv;
        }

        return CenterTeacherDashboardConstants::FALLBACK_UNKNOWN_STUDENT;
    }

    /**
     * Format datetime for dashboard display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatDateTime(mixed $value): string
    {
        if (!$value) {
            return CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        }

        return Carbon::parse($value)->format(CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT);
    }

    /**
     * Build online class session cards.
     *
     * @param Collection $sessions
     *
     * @return Collection
     */
    private function buildOnlineClassSessionCards(Collection $sessions): Collection
    {
        return $this->onlineClassService->buildOnlineClassSessionCards($sessions);
    }

    /**
     * Resolve an online class session status label.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolveOnlineClassSessionStatusLabel(object $session): string
    {
        return CenterClassSessionConstants::VIEW_STATUS_LABELS[$this->resolveOnlineClassSessionViewStatus($session)];
    }

    /**
     * Resolve an online class session display status.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolveOnlineClassSessionViewStatus(object $session): string
    {
        if (in_array($session->trang_thai, [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ], true)) {
            return CenterClassSessionConstants::VIEW_STATUS_CANCELLED;
        }

        $now = now();
        $start = Carbon::parse((string)$session->ngay_hoc . ' ' . (string)($session->gio_bat_dau ?: '00:00:00'));
        $end = Carbon::parse((string)$session->ngay_hoc . ' ' . (string)($session->gio_ket_thuc ?: '23:59:59'));
        $isToday = Carbon::parse((string)$session->ngay_hoc)->isToday();

        if ($isToday && !$now->gt($end) && ($now->between($start, $end) || in_array($session->trang_thai, ['dang_hoc', 'in_progress', 'live'], true))) {
            return CenterClassSessionConstants::VIEW_STATUS_LIVE;
        }

        if (in_array($session->trang_thai, [
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
            CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
        ], true)) {
            return CenterClassSessionConstants::VIEW_STATUS_ENDED;
        }

        if ($now->between($start, $end)) {
            return CenterClassSessionConstants::VIEW_STATUS_LIVE;
        }

        return $now->gt($end)
            ? CenterClassSessionConstants::VIEW_STATUS_ENDED
            : CenterClassSessionConstants::VIEW_STATUS_UPCOMING;
    }

    /**
     * Detect whether a session belongs to JLPT, Kaiwa, or other program.
     *
     * @param stdClass $session
     *
     * @return string
     */
    private function detectClassType(stdClass $session): string
    {
        $cfgName = strtolower(trim((string)($session->completion_config_name ?? '')));

        if (str_contains($cfgName, 'kaiwa')) {
            return 'kaiwa';
        }

        if (str_contains($cfgName, 'jlpt')) {
            return 'jlpt';
        }

        $pLine = strtolower(trim((string)($session->program_line ?? '')));

        if (str_contains($pLine, 'kaiwa')) {
            return 'kaiwa';
        }

        if (str_contains($pLine, 'jlpt')) {
            return 'jlpt';
        }

        $pName = strtolower(trim((string)($session->program_name ?? '')));

        if (str_contains($pName, 'kaiwa')) {
            return 'kaiwa';
        }

        if (str_contains($pName, 'jlpt') || preg_match('/\bn[1-5]\b/i', $pName)) {
            return 'jlpt';
        }

        $cName = strtolower(trim((string)($session->ten_lop ?? '')));

        if (str_contains($cName, 'kaiwa')) {
            return 'kaiwa';
        }

        if (str_contains($cName, 'jlpt') || preg_match('/\bn[1-5]\b/i', $cName)) {
            return 'jlpt';
        }

        return 'other';
    }

    /**
     * Format the next upcoming session for the dashboard empty state.
     *
     * @param object|null $session
     *
     * @return string|null
     */
    private function formatNextSessionLabel(?object $session): ?string
    {
        if (!$session) {
            return null;
        }

        $date = Carbon::parse((string)$session->ngay_hoc);
        $weekday = CenterTimetableConstants::DAY_LABELS[$date->dayOfWeekIso - 1] ?? '';

        return trim($weekday . ' ' . $date->format('d/m') . ' ' . substr((string)$session->gio_bat_dau, 0, 5))
            . ' – ' . (string)$session->ten_lop;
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

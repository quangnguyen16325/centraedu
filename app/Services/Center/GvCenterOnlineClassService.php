<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\CenterTimetableConstants;
use App\Constants\GvCenterConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterReservationRepository;
use App\Repository\Center\GvCenterRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Services\MeetingAccessService;
use App\Validators\Request\GvCenterValidator;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class GvCenterOnlineClassService
{
    public function __construct(
        private readonly JlptCertificateLeaderboardService $certificateLeaderboardService,
        private readonly JlptExamLeaderboardService $examLeaderboardService,
        private readonly GvCenterValidator $gvCenterValidator,
        private readonly CenterSessionLeaveMarkerService $leaveMarkerService,
        private readonly LiveSessionCardService $liveSessionCardService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly GvCenterRepository $repository,
        private readonly CenterReservationRepository $reservationRepository,
        private readonly TeacherLeaveRepository $teacherLeaveRepository
    ) {
    }

    /**
     * Render the assigned online class list.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderOnlineClassIndex(Request $request): View|RedirectResponse
    {
        if ('online' === $request->query('tab')) {
            return $this->renderOnlineClassScheduleIndex($request);
        }

        $teacher = $this->resolveOnlineClassTeacher();

        if (!$teacher) {
            return redirect('/admincp');
        }

        $filters = $this->resolveOnlineClassFilters($request);
        $classes = $this->repository->paginateAssignedClasses((int)$teacher->id, $filters);
        $classCards = $this->buildOnlineClassCards($classes);

        return view('trungtam.giangvien.lop_hoc', [
            'classes' => $classCards,
            'pagination' => $this->buildOnlineClassPagination($classCards),
            'filters' => $filters,
            'statusLabels' => CenterClassLifecycleConstants::STATUS_LABELS,
            'statusAllValue' => GvCenterConstants::FILTER_STATUS_ALL,
            'sortNextSessionValue' => GvCenterConstants::SORT_NEXT_SESSION,
            'sortClassNameValue' => GvCenterConstants::SORT_CLASS_NAME,
        ]);
    }

    /**
     * Render an assigned online class detail.
     *
     * @param int $classId
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderOnlineClassDetail(int $classId, Request $request): View|RedirectResponse
    {
        $teacher = $this->resolveOnlineClassTeacher();

        if (!$teacher) {
            return redirect('/admincp');
        }

        $filters = $this->resolveOnlineClassFilters($request);
        $class = $this->repository->findAssignedClass((int)$teacher->id, $classId);

        if (!$class) {
            return redirect()->route('center.gv.lophoc')
                ->with('flash_message', 'Bạn không có quyền truy cập lớp học này.');
        }

        $students = $this->repository->getStudentsByClassIds([$classId])->get($classId, collect());
        $sessions = $this->repository->getClassSessions(
            $classId,
            $filters['date_from'] ?? null,
            $filters['date_to'] ?? null
        );
        $approvedLeaveKeys = $this->teacherLeaveRepository->getApprovedSessionKeysForClass($classId);
        $sessions->each(function (object $session) use ($class, $classId, $approvedLeaveKeys): void {
            $session->center_lhp_id ??= $classId;
            $session->cau_hinh_truc_tuyen = $class->cau_hinh_truc_tuyen ?? null;
            $session->ten_lop = $class->ten_lop ?? '';
            $sessionType = CenterLearningModeConstants::ONLINE_MODE === (string)$session->learning_mode
                ? CenterClassSessionConstants::MODE_ONLINE
                : CenterClassSessionConstants::MODE_OFFLINE;
            $session->teacher_leave_approved = $approvedLeaveKeys->has($sessionType . ':' . (int)$session->id);
        });
        $this->leaveMarkerService->markClassLeaves($sessions);
        $sessionCards = $this->buildOnlineClassSessionCards($sessions);
        $todayJoinCard = collect($this->liveSessionCardService->buildTodayCards($sessions))
            ->first(static fn (array $card): bool => !$card['is_final']);

        return view('trungtam.giangvien.lop_hoc_detail', [
            'class' => $this->buildOnlineClassDetail($class, $students, $sessions),
            'sessions' => $sessionCards,
            'todayJoinCard' => $todayJoinCard,
            'students' => $this->buildOnlineClassStudentRows($students, $classId),
            'filters' => $filters,
            'workspaceBaseTemplate' => '/gv/center/classroom/{sessionId}/workspace',
            'examLeaderboardCopy' => $this->examLeaderboardService->getViewCopy(),
            'certificateLeaderboardCopy' => $this->certificateLeaderboardService->getViewCopy(),
        ]);
    }

    /**
     * Render the assigned online class schedule index.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function renderOnlineClassScheduleIndex(Request $request): View|RedirectResponse
    {
        $teacher = $this->resolveOnlineClassTeacher();

        if (!$teacher) {
            return redirect('/admincp');
        }

        $today = Carbon::today()->format('Y-m-d');
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');

        $rawDate = trim((string)$request->query('date', ''));
        $rawStatus = (string)$request->query('status', 'all');

        $selectedDate = null;
        $activeDatePreset = 'all';
        $normalizedDateFrom = null;
        $normalizedDateTo = null;

        if ($request->has('date')) {
            if ('today' === $rawDate) {
                $selectedDate = $today;
                $activeDatePreset = 'today';
            } elseif ('tomorrow' === $rawDate) {
                $selectedDate = $tomorrow;
                $activeDatePreset = 'tomorrow';
            } elseif ('all' === $rawDate || '' === $rawDate) {
                $selectedDate = null;
                $activeDatePreset = 'all';
            } else {
                try {
                    $format = str_contains($rawDate, '/') ? 'd/m/Y' : 'Y-m-d';
                    $parsed = Carbon::createFromFormat($format, $rawDate)->format('Y-m-d');
                    $selectedDate = $parsed;

                    if ($parsed === $today) {
                        $activeDatePreset = 'today';
                    } elseif ($parsed === $tomorrow) {
                        $activeDatePreset = 'tomorrow';
                    } else {
                        $activeDatePreset = 'custom';
                    }
                } catch (Throwable) {
                    $selectedDate = null;
                    $activeDatePreset = 'all';
                }
            }
        } elseif ($request->has('date_from') || $request->has('date_to')) {
            $rawFrom = trim((string)$request->query('date_from', ''));
            $rawTo = trim((string)$request->query('date_to', ''));

            if ($rawFrom) {
                try {
                    $formatFrom = str_contains($rawFrom, '/') ? 'd/m/Y' : 'Y-m-d';
                    $normalizedDateFrom = Carbon::createFromFormat($formatFrom, $rawFrom)->format('Y-m-d');
                } catch (Throwable) {
                }
            }

            if ($rawTo) {
                try {
                    $formatTo = str_contains($rawTo, '/') ? 'd/m/Y' : 'Y-m-d';
                    $normalizedDateTo = Carbon::createFromFormat($formatTo, $rawTo)->format('Y-m-d');
                } catch (Throwable) {
                }
            }

            $activeDatePreset = 'custom';
        } elseif ('today' === $rawStatus) {
            $selectedDate = $today;
            $activeDatePreset = 'today';
        } else {
            $selectedDate = $today;
            $activeDatePreset = 'today';
        }

        $filters = [
            'search' => trim((string)$request->query('search', '')),
            'student' => trim((string)$request->query('student', '')),
            'date' => $selectedDate ?: '',
            'status' => $rawStatus,
        ];

        $repoFilters = array_merge($filters, [
            'date' => $selectedDate,
            'date_from' => $normalizedDateFrom,
            'date_to' => $normalizedDateTo,
        ]);

        $rawSessions = $this->repository->getOnlineSessionsForTeacherSchedule((int)$teacher->id, $repoFilters);
        $classIds = $rawSessions->pluck('class_id')->unique()->filter()->values()->all();
        $studentsByClass = $this->repository->getStudentsByClassIds($classIds);
        $leavesBySession = $this->repository->getStudentLeavesForOnlineSessions($rawSessions);
        $teacherLeaveKeys = collect($classIds)->flatMap(
            fn (int $classId): Collection => $this->teacherLeaveRepository->getApprovedSessionKeysForClass($classId)
        );

        $sessions = $rawSessions->map(function ($s) use ($studentsByClass, $leavesBySession, $teacherLeaveKeys, $teacher) {
            $card = $this->buildOnlineSessionScheduleCard($s, $studentsByClass->get($s->class_id, collect()), $teacher);
            $card = array_merge($card, $this->buildOnlineSessionLeaveTag($leavesBySession->get((int)$s->id, collect()), $card['student_count']));

            $card['is_leave_cancelled'] = $card['is_cancelled']
                && ($teacherLeaveKeys->has(CenterClassSessionConstants::MODE_ONLINE . ':' . (int)$s->id) || $card['leave_count'] > 0);

            if ($card['is_leave_cancelled']) {
                $card['status_label'] = 'Đã báo nghỉ';
                $card['leave_count'] = 0;
            }

            return $card;
        });

        $statusOptions = [
            ['value' => 'all', 'label' => 'Tất cả trạng thái'],
            ['value' => 'live', 'label' => 'Đang diễn ra'],
            ['value' => 'upcoming', 'label' => 'Sắp diễn ra'],
            ['value' => 'ended', 'label' => 'Đã kết thúc'],
            ['value' => 'cancelled', 'label' => 'Đã hủy'],
        ];

        if ('today' === $rawStatus) {
            $statusOptions[] = ['value' => 'today', 'label' => 'Lớp có lịch hôm nay'];
        }

        return view('trungtam.giangvien.lop_hoc_online', [
            'sessions' => $sessions,
            'filters' => $filters,
            'statusOptions' => $statusOptions,
            'totalCount' => $sessions->count(),
            'today' => $today,
            'todayIso' => $today,
            'todayDisplay' => Carbon::parse($today)->format('d/m/Y'),
            'tomorrowIso' => $tomorrow,
            'tomorrowDisplay' => Carbon::parse($tomorrow)->format('d/m/Y'),
            'activeDatePreset' => $activeDatePreset,
            'selectedDate' => $selectedDate,
        ]);
    }

    /**
     * Join an online class session with selected presentation material.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function handleJoinOnlineClassWithMaterial(int $sessionId, Request $request): RedirectResponse
    {
        $teacher = $this->resolveOnlineClassTeacher();

        if (!$teacher) {
            return redirect('/admincp');
        }

        $session = $this->onlineSessionRepository->findWithClass($sessionId);

        if (!$session) {
            return back()->with('flash_error', 'Không tìm thấy buổi học.');
        }

        if (!$this->repository->isTeacherAssignedToSession((int)$teacher->id, $sessionId)) {
            return back()->with('flash_error', 'Bạn không có quyền tham gia buổi học này.');
        }

        $access = $this->meetingAccessService->getAccessStatus($session, CenterMeetingAccessConstants::ROLE_TEACHER);

        if (!$access['accessible']) {
            return back()->with('flash_error', $access['message']);
        }

        $platformKey = $this->resolvePlatformKey($session);
        $hasLink = !empty($session->meeting_url) || in_array($platformKey, [MeetingPlatformConstants::BBB, MeetingPlatformConstants::WEBRTC, MeetingPlatformConstants::JITSI, MeetingPlatformConstants::ZOOM], true);

        if (!$hasLink) {
            return back()->with('flash_error', 'Buổi học chưa có đường dẫn hoặc phòng học trực tuyến.');
        }

        $materialId = (int)$request->input('material_id', 0);

        if ($materialId > 0) {
            $this->repository->setSessionPresentationMaterial(
                $sessionId,
                $materialId,
                (string)$teacher->email
            );
        }

        if (MeetingPlatformConstants::ZOOM === $platformKey) {
            return redirect()->route('center.meet', ['sessionId' => $sessionId]);
        }

        if (!empty($session->meeting_url)) {
            return redirect()->away($session->meeting_url);
        }

        if (in_array($platformKey, [MeetingPlatformConstants::WEBRTC, MeetingPlatformConstants::JITSI], true)) {
            return redirect()->route('gv.center.classroom.join', ['sessionId' => $sessionId]);
        }

        return redirect()->route('center.meet', ['sessionId' => $sessionId]);
    }

    /**
     * Set selected presentation material for an online session via AJAX.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function handleSelectSessionMaterial(int $sessionId, Request $request): JsonResponse
    {
        $teacher = $this->resolveOnlineClassTeacher();

        if (!$teacher) {
            return response()->json(['ok' => false, 'message' => 'Chưa đăng nhập'], 401);
        }

        if (!$this->repository->isTeacherAssignedToSession((int)$teacher->id, $sessionId)) {
            return response()->json(['ok' => false, 'message' => 'Bạn không có quyền chỉnh sửa buổi học này.'], 403);
        }

        $materialId = (int)$request->input('material_id');

        if ($materialId > 0) {
            $ok = $this->repository->setSessionPresentationMaterial(
                $sessionId,
                $materialId,
                (string)$teacher->email
            );

            return response()->json([
                'ok' => $ok,
                'message' => $ok ? 'Đã lưu tài liệu trình chiếu cho buổi học.' : 'Không thể lưu tài liệu.',
            ]);
        }

        $ok = $this->repository->clearSessionPresentationMaterial($sessionId);

        return response()->json([
            'ok' => $ok,
            'message' => 'Đã bỏ chọn tài liệu trình chiếu.',
        ]);
    }

    /**
     * Build online class session display data.
     *
     * @param Collection $sessions
     *
     * @return Collection
     */
    public function buildOnlineClassSessionCards(Collection $sessions): Collection
    {
        $cards = $sessions->values()->map(function (object $session, int $index): array {
            $isOnline = CenterLearningModeConstants::ONLINE_MODE === (string)$session->learning_mode;
            $isTeacherLeave = (bool)($session->teacher_leave_approved ?? false);
            $statusView = $isTeacherLeave
                ? CenterClassSessionConstants::VIEW_STATUS_CANCELLED
                : $this->resolveOnlineClassSessionViewStatus($session);
            $meetingView = $isOnline && CenterClassSessionConstants::VIEW_STATUS_CANCELLED !== $statusView
                ? $this->meetingAccessService->getSessionViewData(
                    $session,
                    CenterMeetingAccessConstants::ROLE_TEACHER,
                    null,
                    false,
                    'gv.center.classroom.join'
                )
                : null;
            $platform = $isOnline
                ? (string)($meetingView['platform'] ?? $this->resolvePlatformKey($session))
                : '';
            $platformInfo = $isOnline
                ? ($meetingView['platform_info'] ?? MeetingAccessService::getPlatformInfo($platform))
                : null;
            $date = Carbon::parse((string)$session->ngay_hoc);
            $joinUrl = $isTeacherLeave ? null : ($meetingView['join_url'] ?? null);

            if (
                !$isTeacherLeave
                && !$joinUrl
                && MeetingPlatformConstants::ZOOM === $platform
                && ($meetingView['access']['accessible'] ?? false)
            ) {
                $joinUrl = route('center.meet', ['sessionId' => (int)$session->id], false);
            }

            return [
                'id' => (int)$session->id,
                'number' => $index + 1,
                'date_value' => $date->toDateString(),
                'date' => $date->format('d/m/Y'),
                'weekday' => CenterTimetableConstants::DAY_LABELS[$date->dayOfWeekIso - 1] ?? '',
                'time' => $this->formatOnlineClassTimeRange($session->gio_bat_dau, $session->gio_ket_thuc),
                'title' => (string)($session->noi_dung_giang ?? 'Buổi học'),
                'room' => (string)($session->room ?? ''),
                'status' => (string)($session->trang_thai ?? CenterClassSessionConstants::SESSION_STATUS_PENDING),
                'status_label' => $isTeacherLeave
                    ? 'Đã báo nghỉ'
                    : CenterClassSessionConstants::VIEW_STATUS_LABELS[$statusView],
                'status_view' => $statusView,
                'status_badge' => $isTeacherLeave ? 'leave' : $statusView,
                'student_leave_label' => $session->student_leave_label ?? null,
                'student_leave_title' => $session->student_leave_title ?? null,
                'is_online' => $isOnline,
                'platform_label' => $isOnline ? (string)$platformInfo['label'] : 'Trực tiếp',
                'platform_icon' => $isOnline ? (string)$platformInfo['icon'] : 'fa-map-marker',
                'join_url' => $joinUrl,
                'join_message' => in_array($statusView, [
                    CenterClassSessionConstants::VIEW_STATUS_ENDED,
                    CenterClassSessionConstants::VIEW_STATUS_CANCELLED,
                ], true)
                    ? ''
                    : (string)($meetingView['access']['message'] ?? ''),
                'can_manage_materials' => $isOnline && in_array(
                    $platform,
                    MeetingPlatformConstants::SUPPORTED_ONLINE_PLATFORMS,
                    true
                ),
            ];
        });

        return $cards->sort(function (array $a, array $b): int {
            $priority = [
                CenterClassSessionConstants::VIEW_STATUS_LIVE => 0,
                CenterClassSessionConstants::VIEW_STATUS_UPCOMING => 1,
                CenterClassSessionConstants::VIEW_STATUS_CANCELLED => 2,
                CenterClassSessionConstants::VIEW_STATUS_ENDED => 3,
            ];

            $priorityA = $priority[$a['status_view']] ?? 4;
            $priorityB = $priority[$b['status_view']] ?? 4;

            if ($priorityA !== $priorityB) {
                return $priorityA <=> $priorityB;
            }

            return ($a['date_value'] . ' ' . $a['time']) <=> ($b['date_value'] . ' ' . $b['time']);
        })->values();
    }

    /**
     * Build online class cards for the list.
     *
     * @param LengthAwarePaginator $classes
     *
     * @return LengthAwarePaginator
     */
    private function buildOnlineClassCards(LengthAwarePaginator $classes): LengthAwarePaginator
    {
        $items = $classes->getCollection();
        $classIds = $items->pluck('id')->map(static fn ($id): int => (int)$id)->all();
        $onlineConfigs = $this->repository->getClassOnlineConfigs($classIds);
        $studentsByClass = $this->repository->getStudentsByClassIds($classIds);
        $sessionsByClass = $this->repository->getCurrentAndUpcomingSessions($classIds);

        $now = Carbon::now();
        $nowDate = $now->toDateString();
        $nowTime = $now->format('H:i:s');
        $upcomingOnlineSessions = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'session.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->where(function (Builder $query) use ($nowDate, $nowTime): void {
                $query->whereDate('session.ngay_hoc', '>', $nowDate)
                    ->orWhere(function (Builder $todayQuery) use ($nowDate, $nowTime): void {
                        $todayQuery->whereDate('session.ngay_hoc', $nowDate)
                            ->where(function (Builder $timeQuery) use ($nowTime): void {
                                $timeQuery->where('session.gio_ket_thuc', '>=', $nowTime)
                                    ->orWhereIn('session.trang_thai', ['dang_hoc', 'in_progress', 'live']);
                            });
                    });
            })
            ->where(function (Builder $query) use ($nowDate): void {
                $query->where(function (Builder $todayQuery) use ($nowDate): void {
                    $todayQuery->whereDate('session.ngay_hoc', $nowDate)
                        ->whereNotIn('session.trang_thai', ['huy', 'cancelled', 'da_huy']);
                })->orWhere(function (Builder $futureQuery): void {
                    $futureQuery->whereNull('session.trang_thai')
                        ->orWhereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
                });
            })
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_platform',
                'session.meeting_url',
                'config.room_type'
            )
            ->orderBy('session.ngay_hoc', 'asc')
            ->orderBy('session.gio_bat_dau', 'asc')
            ->get()
            ->groupBy('center_lhp_id')
            ->map(static fn (Collection $sessions): object => $sessions->first());

        $latestPastOnlineSessions = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'session.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_platform',
                'session.meeting_url',
                'config.room_type'
            )
            ->orderBy('session.ngay_hoc', 'desc')
            ->orderBy('session.gio_bat_dau', 'desc')
            ->get()
            ->groupBy('center_lhp_id')
            ->map(static fn (Collection $sessions): object => $sessions->first());

        $classesWithOnlineRecords = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNull('deleted_at')
            ->pluck('center_lhp_id')
            ->unique()
            ->flip()
            ->all();

        return $classes->setCollection($items->map(function (object $class) use (
            $onlineConfigs,
            $studentsByClass,
            $sessionsByClass,
            $upcomingOnlineSessions,
            $latestPastOnlineSessions,
            $classesWithOnlineRecords
        ): array {
            $students = $studentsByClass->get((int)$class->id, collect());
            $nextSession = $sessionsByClass->get((int)$class->id);
            $status = (string)($class->trang_thai ?? CenterClassLifecycleConstants::STATUS_DRAFT);

            $isOnline = false;

            if (!empty($class->loai_hinh_hoc)) {
                $modes = is_array($class->loai_hinh_hoc)
                    ? $class->loai_hinh_hoc
                    : json_decode((string)$class->loai_hinh_hoc, true);

                if (is_array($modes) && in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true)) {
                    $isOnline = true;
                }
            }

            if (!$isOnline && isset($classesWithOnlineRecords[(int)$class->id])) {
                $isOnline = true;
            }

            if (!$isOnline && $nextSession && CenterLearningModeConstants::ONLINE_MODE === (string)$nextSession->learning_mode) {
                $isOnline = true;
            }

            $onlineSessionData = null;

            if ($isOnline) {
                $targetSession = $upcomingOnlineSessions->get((int)$class->id)
                    ?? $latestPastOnlineSessions->get((int)$class->id);

                if ($targetSession) {
                    $targetSession->cau_hinh_truc_tuyen = $onlineConfigs->get((int)$class->id);
                    $startTime = $targetSession->gio_bat_dau ? substr($targetSession->gio_bat_dau, 0, 8) : '00:00:00';
                    $endTime = $targetSession->gio_ket_thuc ? substr($targetSession->gio_ket_thuc, 0, 8) : '23:59:59';
                    $startDt = Carbon::parse($targetSession->ngay_hoc . ' ' . $startTime);
                    $earlyMinutes = $this->meetingAccessService->resolveBufferBefore($targetSession, CenterMeetingAccessConstants::ROLE_TEACHER);
                    $openDt = $startDt->copy()->subMinutes($earlyMinutes);

                    $isToday = Carbon::parse($targetSession->ngay_hoc)->isToday();

                    $access = $this->meetingAccessService->getAccessStatus($targetSession, CenterMeetingAccessConstants::ROLE_TEACHER);
                    $isCancelled = in_array($targetSession->trang_thai, [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ], true);
                    $isLive = 'live' === $access['status'];
                    $isEnded = !$isCancelled && 'closed' === $access['status'];
                    $canJoin = $access['accessible'];
                    $isNotOpenYet = 'upcoming' === $access['status'];

                    $openMessage = $isToday
                        ? "Phòng học sẽ mở lúc {$openDt->format('H:i')} hôm nay (trước giờ học {$earlyMinutes} phút)."
                        : "Phòng học sẽ mở lúc {$openDt->format('H:i')} ngày {$openDt->format('d/m/Y')} (trước giờ học {$earlyMinutes} phút).";

                    $platformKey = $this->resolvePlatformKey($targetSession);
                    $hasLink = !empty($targetSession->meeting_url) || in_array($platformKey, [
                        MeetingPlatformConstants::BBB,
                        MeetingPlatformConstants::WEBRTC,
                        MeetingPlatformConstants::JITSI,
                        MeetingPlatformConstants::ZOOM,
                    ], true);

                    $onlineSessionData = [
                        'id' => (int)$targetSession->id,
                        'ngay_hoc' => $targetSession->ngay_hoc,
                        'gio_bat_dau' => $startTime,
                        'gio_ket_thuc' => $endTime,
                        'is_today' => $isToday,
                        'is_live' => $isLive,
                        'can_join' => $canJoin,
                        'is_not_open_yet' => $isNotOpenYet,
                        'open_message' => $openMessage,
                        'is_ended' => $isEnded,
                        'is_cancelled' => $isCancelled,
                        'has_link' => $hasLink,
                        'join_url' => route('center.gv.lophoc_online.join', ['sessionId' => (int)$targetSession->id]),
                    ];
                }
            }

            return [
                'id' => (int)$class->id,
                'name' => (string)$class->ten_lop,
                'code' => (string)($class->ma_lop ?? ''),
                'program_name' => (string)($class->program_name ?? ''),
                'course_name' => (string)($class->course_name ?? ''),
                'subject_name' => (string)($class->subject_name ?? ''),
                'status' => $status,
                'status_label' => CenterClassLifecycleConstants::STATUS_LABELS[$status]
                    ?? CenterClassLifecycleConstants::STATUS_LABELS[CenterClassLifecycleConstants::STATUS_DRAFT],
                'is_today' => !empty($onlineSessionData['is_today']) || ($nextSession && Carbon::parse($nextSession->ngay_hoc)->isToday()),
                'show_upcoming' => !in_array($status, [
                    CenterClassLifecycleConstants::STATUS_LOCKED,
                    CenterClassLifecycleConstants::STATUS_CANCELLED,
                    'completed',
                    'da_ket_thuc',
                    'da_hoan_thanh',
                ], true),
                'date_range' => $this->formatOnlineClassDateRange($class->ngay_bat_dau, $class->ngay_ket_thuc),
                'student_count' => $students->count(),
                'students' => $students->values()->map(static function (object $student): array {
                    return [
                        'code' => (string)$student->masv,
                        'name' => trim((string)$student->hodem . ' ' . (string)$student->ten),
                    ];
                })->all(),
                'student_summary' => $this->buildOnlineClassStudentSummary($students),
                'teacher_summary' => $this->buildOnlineClassTeacherSummary($class),
                'session_summary' => $nextSession ? $this->buildOnlineClassSessionSummary($nextSession) : null,
                'is_online' => $isOnline,
                'online_session' => $onlineSessionData,
            ];
        }));
    }

    /**
     * Build online class pagination display data.
     *
     * @param LengthAwarePaginator $classes
     *
     * @return array
     */
    private function buildOnlineClassPagination(LengthAwarePaginator $classes): array
    {
        $currentPage = (int)$classes->currentPage();
        $lastPage = (int)$classes->lastPage();
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $currentPage + 2);
        $pages = [];

        for ($page = $startPage; $page <= $endPage; $page++) {
            $pages[] = [
                'number' => $page,
                'url' => $classes->url($page),
                'is_current' => $page === $currentPage,
            ];
        }

        return [
            'summary' => sprintf(
                'Hiển thị %d-%d / %d lớp học',
                (int)$classes->firstItem(),
                (int)$classes->lastItem(),
                (int)$classes->total()
            ),
            'pages' => $pages,
            'first_url' => $classes->url(1),
            'previous_url' => $classes->previousPageUrl(),
            'next_url' => $classes->nextPageUrl(),
            'last_url' => $classes->url($lastPage),
            'on_first_page' => $classes->onFirstPage(),
            'on_last_page' => !$classes->hasMorePages(),
            'show_first_ellipsis' => $startPage > 1,
            'show_last_ellipsis' => $endPage < $lastPage,
        ];
    }

    /**
     * Build the online class detail view model.
     *
     * @param object $class
     * @param Collection $students
     * @param Collection $sessions
     *
     * @return array
     */
    private function buildOnlineClassDetail(object $class, Collection $students, Collection $sessions): array
    {
        $classId = (int)$class->id;
        $progress = $this->resolveSessionProgress(
            $class,
            (int)($this->onlineSessionRepository->getClassTotalSessionCounts([$classId])[$classId] ?? 0),
            (int)($this->onlineSessionRepository->getClassCompletedSessionCounts([$classId])[$classId] ?? 0)
        );
        $sessionCount = $progress['planned'];
        $completedSessions = $progress['completed'];

        $status = (string)($class->trang_thai ?? CenterClassLifecycleConstants::STATUS_DRAFT);

        return [
            'id' => (int)$class->id,
            'name' => (string)$class->ten_lop,
            'code' => (string)($class->ma_lop ?? ''),
            'program_name' => (string)($class->program_name ?? ''),
            'course_name' => (string)($class->course_name ?? ''),
            'subject_name' => (string)($class->subject_name ?? ''),
            'status_label' => CenterClassLifecycleConstants::STATUS_LABELS[$status]
                ?? CenterClassLifecycleConstants::STATUS_LABELS[CenterClassLifecycleConstants::STATUS_DRAFT],
            'date_range' => $this->formatOnlineClassDateRange($class->ngay_bat_dau, $class->ngay_ket_thuc),
            'teacher_summary' => $this->buildOnlineClassTeacherSummary($class),
            'student_count' => $students->count(),
            'session_count' => $sessionCount,
            'completed_session_count' => $completedSessions,
            'progress' => $sessionCount > 0
                ? min(100, (int)round($completedSessions / $sessionCount * 100))
                : 0,
        ];
    }

    /**
     * Build online class student rows.
     *
     * @param Collection $students
     * @param int $classId
     *
     * @return Collection
     */
    private function buildOnlineClassStudentRows(Collection $students, int $classId = 0): Collection
    {
        $today = date('Y-m-d');
        $activeReservations = collect();

        if ($classId > 0) {
            $activeReservations = $this->reservationRepository->getActiveReservationsForDate($classId, $today);
        }

        return $students->values()->map(static function (object $student) use ($activeReservations): array {
            $res = $activeReservations->get($student->masv);

            return [
                'code' => (string)$student->masv,
                'name' => trim((string)$student->hodem . ' ' . (string)$student->ten),
                'email' => (string)($student->email ?? ''),
                'is_reserved' => (bool)$res,
                'reservation_period' => $res
                    ? date('d/m/Y', strtotime($res->ngay_bat_dau)) . ' - ' . date('d/m/Y', strtotime($res->ngay_ket_thuc))
                    : null,
            ];
        });
    }

    /**
     * Build an online class student summary.
     *
     * @param Collection $students
     *
     * @return string
     */
    private function buildOnlineClassStudentSummary(Collection $students): string
    {
        if ($students->isEmpty()) {
            return 'Chưa có học viên';
        }

        $firstStudent = $students->first();
        $name = trim((string)$firstStudent->hodem . ' ' . (string)$firstStudent->ten);
        $remaining = $students->count() - 1;

        return $remaining > 0 ? $name . ' và ' . $remaining . ' học viên khác' : $name;
    }

    /**
     * Build an online class teacher summary.
     *
     * @param object $class
     *
     * @return string
     */
    private function buildOnlineClassTeacherSummary(object $class): string
    {
        $names = array_filter([
            trim((string)($class->primary_teacher_name ?? '')),
            trim((string)($class->secondary_teacher_name ?? '')),
        ]);

        return !empty($names) ? implode(', ', array_unique($names)) : 'Chưa phân công';
    }

    /**
     * Build an online class current or next session summary.
     *
     * @param object $session
     *
     * @return array
     */
    private function buildOnlineClassSessionSummary(object $session): array
    {
        $isOnline = CenterLearningModeConstants::ONLINE_MODE === (string)$session->learning_mode;
        $meetingView = $isOnline
            ? $this->meetingAccessService->getSessionViewData(
                $session,
                CenterMeetingAccessConstants::ROLE_TEACHER,
                null,
                false,
                'gv.center.classroom.join'
            )
            : null;
        $isLive = CenterClassSessionConstants::VIEW_STATUS_LIVE
            === $this->resolveOnlineClassSessionViewStatus($session);
        $modeLabel = $isOnline ? 'trực tuyến' : 'trực tiếp';
        $joinUrl = $meetingView['join_url'] ?? null;

        if (
            !$joinUrl
            && MeetingPlatformConstants::ZOOM === ($meetingView['platform'] ?? null)
            && ($meetingView['access']['accessible'] ?? false)
        ) {
            $joinUrl = route('center.meet', ['sessionId' => (int)$session->id], false);
        }

        $isToday = Carbon::parse((string)$session->ngay_hoc)->isToday();

        if ($isLive) {
            $headerLabel = $isOnline ? 'Buổi trực tuyến đang diễn ra' : 'Buổi học đang diễn ra';
        } elseif ($isToday) {
            $headerLabel = $isOnline ? 'Buổi trực tuyến hôm nay' : 'Buổi học hôm nay';
        } else {
            $headerLabel = $isOnline ? 'Buổi trực tuyến tiếp theo' : 'Buổi học tiếp theo';
        }

        $title = $isOnline ? ('Live class - #' . $session->id) : ($session->noi_dung_giang ?: 'Buổi ' . $modeLabel . ' tiếp theo');
        $timeRange = $this->formatOnlineClassTimeRange($session->gio_bat_dau, $session->gio_ket_thuc);
        $dateFormatted = Carbon::parse((string)$session->ngay_hoc)->format('d/m/Y');

        return [
            'id' => (int)$session->id,
            'is_live' => $isLive,
            'is_today' => $isToday,
            'header_label' => $headerLabel,
            'title' => $title,
            'label' => $headerLabel,
            'date_time' => $isOnline ? "{$timeRange} ({$dateFormatted})" : "{$dateFormatted} · {$timeRange}",
            'platform_label' => $isOnline ? (string)($meetingView['platform_info']['label'] ?? 'Online') : 'Trực tiếp',
            'mode_icon' => $isOnline ? 'fa-video-camera' : 'fa-map-marker',
            'room' => (string)($session->room ?? ''),
            'join_url' => $joinUrl,
            'access_message' => (string)($meetingView['access']['message'] ?? ''),
        ];
    }

    /**
     * Format an online class date range.
     *
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return string
     */
    private function formatOnlineClassDateRange(?string $dateFrom, ?string $dateTo): string
    {
        if (!$dateFrom && !$dateTo) {
            return 'Chưa cấu hình thời gian';
        }

        $from = $dateFrom ? Carbon::parse($dateFrom)->format('d/m/Y') : '...';
        $to = $dateTo ? Carbon::parse($dateTo)->format('d/m/Y') : '...';

        return $from . ' - ' . $to;
    }

    /**
     * Format an online class session time range.
     *
     * @param string|null $start
     * @param string|null $end
     *
     * @return string
     */
    private function formatOnlineClassTimeRange(?string $start, ?string $end): string
    {
        if (!$start) {
            return 'Chưa xác định giờ học';
        }

        return substr($start, 0, 5) . ($end ? ' - ' . substr($end, 0, 5) : '');
    }

    /**
     * Resolve the authenticated teacher for online classes.
     *
     * @return object|null
     */
    private function resolveOnlineClassTeacher(): ?object
    {
        if (!session('is_center_gv') && !session('emailtrungtam')) {
            return null;
        }

        $email = (string)(session('emailgv') ?? '');

        return '' === $email ? null : $this->repository->findTeacherByEmail($email);
    }

    /**
     * Resolve and validate online class filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function resolveOnlineClassFilters(Request $request): array
    {
        $filters = array_replace([
            'status' => GvCenterConstants::FILTER_STATUS_ALL,
            'sort' => GvCenterConstants::SORT_NEXT_SESSION,
        ], $this->gvCenterValidator->validateOnlineClassFilters($request));

        foreach (['date_from', 'date_to'] as $key) {
            $value = $filters[$key] ?? null;

            if (!$value) {
                continue;
            }

            $format = str_contains((string)$value, '/') ? 'm/d/Y' : 'Y-m-d';
            $filters[$key] = Carbon::createFromFormat($format, (string)$value)->format('Y-m-d');
        }

        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        if ($dateFrom && $dateTo && Carbon::parse($dateFrom)->gt(Carbon::parse($dateTo))) {
            throw ValidationException::withMessages([
                'date_to' => 'Ngày kết thúc không được trước ngày bắt đầu.',
            ]);
        }

        return $filters;
    }

    /**
     * Build the student leave tag data for an online session card.
     *
     * @param Collection $leaves
     * @param int $studentCount
     *
     * @return array
     */
    private function buildOnlineSessionLeaveTag(Collection $leaves, int $studentCount): array
    {
        $leaveCount = $leaves->count();

        if (0 === $leaveCount) {
            return [
                'leave_count' => 0,
                'leave_label' => null,
                'leave_title' => null,
            ];
        }

        $names = $leaves->map(function (object $leave): string {
            $status = in_array($leave->trang_thai, CenterDonNghiConstants::APPROVED_STATUSES, true) ? 'đã duyệt' : 'chờ duyệt';

            return trim($leave->masv . ' ' . trim(($leave->hodem ?? '') . ' ' . ($leave->ten ?? ''))) . ' (' . $status . ')';
        })->all();

        return [
            'leave_count' => $leaveCount,
            'leave_label' => $studentCount > 1 ? "{$leaveCount}/{$studentCount} HV đã báo nghỉ" : 'Đã báo nghỉ',
            'leave_title' => 'Học viên báo nghỉ: ' . implode(', ', $names),
        ];
    }

    /**
     * Build an online session schedule card array.
     *
     * @param object $s
     * @param Collection $students
     * @param object $teacher
     *
     * @return array
     */
    private function buildOnlineSessionScheduleCard(object $s, Collection $students, object $teacher): array
    {
        $now = Carbon::now();
        $dateFormatted = Carbon::parse($s->ngay_hoc)->format('d/m/Y');
        $startTime = $s->gio_bat_dau ? substr($s->gio_bat_dau, 0, 8) : '00:00:00';
        $endTime = $s->gio_ket_thuc ? substr($s->gio_ket_thuc, 0, 8) : '23:59:59';

        $startDt = Carbon::parse($s->ngay_hoc . ' ' . $startTime);
        $earlyMinutes = $this->meetingAccessService->resolveBufferBefore($s, CenterMeetingAccessConstants::ROLE_TEACHER);
        $openDt = $startDt->copy()->subMinutes($earlyMinutes);

        $isToday = Carbon::parse($s->ngay_hoc)->isToday();

        $access = $this->meetingAccessService->getAccessStatus($s, CenterMeetingAccessConstants::ROLE_TEACHER);
        $isCancelled = in_array($s->trang_thai, [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ], true);
        $isLive = 'live' === $access['status'];
        $isEnded = !$isCancelled && 'closed' === $access['status'];
        $canJoin = $access['accessible'];
        $isNotOpenYet = 'upcoming' === $access['status'];
        $isPending = !$isLive && !$isCancelled && !$isEnded;

        if ($isCancelled) {
            $statusLabel = 'Đã hủy';
            $statusBadgeClass = 'badge-cancelled';
        } elseif ($isLive) {
            $statusLabel = 'Đang diễn ra';
            $statusBadgeClass = 'badge-live';
        } elseif ($isEnded) {
            $statusLabel = $isToday ? 'Hôm nay · Đã kết thúc' : 'Đã kết thúc';
            $statusBadgeClass = 'badge-ended';
        } elseif ($isToday) {
            $statusLabel = 'Hôm nay · Chưa mở';
            $statusBadgeClass = 'badge-pending';
        } else {
            $statusLabel = 'Sắp diễn ra';
            $statusBadgeClass = 'badge-pending';
        }

        $openMessage = $isToday
            ? "Phòng học sẽ mở lúc {$openDt->format('H:i')} hôm nay (trước giờ học {$earlyMinutes} phút). Bạn có thể chuẩn bị và chọn trước tài liệu trình chiếu."
            : "Phòng học sẽ mở lúc {$openDt->format('H:i')} ngày {$openDt->format('d/m/Y')} (trước giờ học {$earlyMinutes} phút). Bạn có thể chuẩn bị và chọn trước tài liệu trình chiếu.";

        $countdownSeconds = $isPending ? max(0, $now->diffInSeconds($startDt, false)) : 0;
        $materials = $this->repository->getCurriculumMaterialsForSession($s);
        $selectedMaterialId = $materials->firstWhere('is_selected', true)?->id;

        $materialOptions = $materials->map(function ($mat): array {
            return [
                'value' => (string)$mat->id,
                'label' => (string)($mat->ten ?: $mat->file_name),
            ];
        })->values()->all();

        $platformKey = $this->resolvePlatformKey($s);
        $platformInfo = MeetingAccessService::getPlatformInfo($platformKey);

        $studentNames = $students->map(function ($st) {
            return trim($st->masv . ' ' . $st->hodem . ' ' . $st->ten);
        })->values()->all();

        return [
            'id' => (int)$s->id,
            'class_id' => (int)$s->class_id,
            'class_name' => $s->ten_lop,
            'class_code' => $s->ma_lop,
            'program_name' => $s->program_name ?: ($s->course_name ?: '—'),
            'date_range' => $this->formatOnlineClassDateRange($s->class_ngay_bat_dau, $s->class_ngay_ket_thuc),
            'teacher_name' => $s->primary_teacher_name ?: ($teacher->hodem . ' ' . $teacher->ten),
            'teacher_code' => $s->primary_teacher_code ?: ($teacher->ma_gv ?? ''),
            'students' => $studentNames,
            'student_count' => count($studentNames),
            'first_student' => $studentNames[0] ?? null,
            'ngay_hoc' => $s->ngay_hoc,
            'date_formatted' => $dateFormatted,
            'gio_bat_dau' => $startTime,
            'gio_ket_thuc' => $endTime,
            'gio_bat_dau_formatted' => substr($startTime, 0, 5),
            'gio_ket_thuc_formatted' => substr($endTime, 0, 5),
            'time_range_formatted' => substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5),
            'start_datetime_iso' => $startDt->toIso8601String(),
            'status_label' => $statusLabel,
            'status_badge' => $statusBadgeClass,
            'is_today' => $isToday,
            'is_live' => $isLive,
            'can_join' => $canJoin,
            'is_not_open_yet' => $isNotOpenYet,
            'open_message' => $openMessage,
            'open_time' => $openDt->format('H:i'),
            'is_pending' => $isPending,
            'is_ended' => $isEnded,
            'is_cancelled' => $isCancelled,
            'countdown_seconds' => $countdownSeconds,
            'meeting_platform' => $platformKey,
            'platform_key' => $platformKey,
            'platform_label' => $platformInfo['label'],
            'platform_icon' => $platformInfo['icon'],
            'platform_color' => $platformInfo['color'],
            'platform_bg' => $platformInfo['bg'],
            'join_url' => MeetingPlatformConstants::ZOOM === $platformKey
                ? route('center.meet', ['sessionId' => (int)$s->id])
                : (!empty($s->meeting_url)
                ? (string)$s->meeting_url
                : (in_array($platformKey, [MeetingPlatformConstants::WEBRTC, MeetingPlatformConstants::JITSI], true)
                    ? route('gv.center.classroom.join', ['sessionId' => (int)$s->id])
                    : route('center.meet', ['sessionId' => (int)$s->id]))),
            'has_link' => !empty($s->meeting_url) || in_array($platformKey, [MeetingPlatformConstants::BBB, MeetingPlatformConstants::WEBRTC, MeetingPlatformConstants::JITSI, MeetingPlatformConstants::ZOOM], true),
            'materials' => $materials,
            'material_options' => $materialOptions,
            'selected_material_id' => $selectedMaterialId ? (string)$selectedMaterialId : '',
            'total_sessions_in_filter' => (int)($s->total_sessions_in_filter ?? 1),
            'next_session' => (!empty($s->next_session_date) && !empty($s->next_session_time)) ? [
                'id' => (int)$s->next_session_id,
                'date' => (string)$s->next_session_date,
                'time' => (string)$s->next_session_time,
            ] : null,
        ];
    }

    /**
     * Resolve online platform key for session.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolvePlatformKey(object $session): string
    {
        $platform = trim((string)($session->meeting_platform ?? ''));

        if ('' !== $platform) {
            return $platform;
        }

        $roomType = trim((string)($session->room_type ?? ''));

        if ('' !== $roomType) {
            return $roomType;
        }

        $url = trim((string)($session->meeting_url ?? ''));

        if ('' !== $url) {
            if (str_contains($url, 'zoom.')) {
                return MeetingPlatformConstants::ZOOM;
            }

            if (str_contains($url, 'meet.google.')) {
                return MeetingPlatformConstants::GOOGLE_MEET;
            }

            if (str_contains($url, 'bigbluebutton') || str_contains($url, '/bbb')) {
                return MeetingPlatformConstants::BBB;
            }

            if (str_contains($url, 'jit.si')) {
                return MeetingPlatformConstants::JITSI;
            }

            return MeetingPlatformConstants::EXTERNAL;
        }

        return MeetingPlatformConstants::ZOOM;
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

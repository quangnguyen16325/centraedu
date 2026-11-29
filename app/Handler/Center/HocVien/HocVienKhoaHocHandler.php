<?php

namespace App\Handler\Center\HocVien;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterReservationRepository;
use App\Repository\Center\HocVienKhoaHocRepository;
use App\Services\Center\CenterCertificateService;
use App\Services\Center\CenterOfficePreviewService;
use App\Services\Center\CenterPdfPreviewService;
use App\Services\Center\CenterSessionLeaveMarkerService;
use App\Services\Center\CourseClassAssignmentService;
use App\Services\Center\CourseEnrollmentSyncService;
use App\Services\Center\CourseReviewService;
use App\Services\Center\ProgramFaqService;
use App\Services\Center\StudentCurriculumService;
use App\Services\Center\StudentLearningAccessService;
use App\Services\MeetingAccessService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Services\Center\CenterClassStatusHelper;
use Carbon\Carbon;
use stdClass;
use Throwable;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HocVienKhoaHocHandler
{
    public function __construct(
        private readonly CourseEnrollmentSyncService $courseEnrollmentSyncService,
        private readonly CourseClassAssignmentService $classAssignmentService,
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly CenterCertificateService $certificateService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly CenterReservationRepository $reservationRepository,
        private readonly CenterClassRepository $centerClassRepository,
        private readonly HocVienKhoaHocRepository $khoaHocRepository,
        private readonly CenterClassStatusHelper $statusHelper,
        private readonly ProgramFaqService $programFaqService,
        private readonly CourseReviewService $courseReviewService,
        private readonly CenterPdfPreviewService $pdfPreviewService,
        private readonly CenterOfficePreviewService $officePreviewService,
        private readonly StudentLearningAccessService $learningAccessService,
        private readonly CenterSessionLeaveMarkerService $leaveMarkerService
    ) {
    }

    /**
     * @param string $masv
     * @param string $hvBase
     *
     * @return array
     */
    public function getDanhSachKhoaHoc(string $masv, string $hvBase): array
    {
        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);
        $activeStatuses = $this->courseEnrollmentSyncService->getActiveClassStatuses();
        $enrolledClassIds = $this->khoaHocRepository->getStudentActiveEnrolledClassIds($masv, $activeStatuses);
        $enrolledCourseIds = $this->khoaHocRepository->getEnrolledCourseIds($enrolledClassIds, $activeStatuses);
        $ownedCourseIds = $this->courseEnrollmentSyncService->getOwnedCourseIds($masv)->all();
        $visibleCourseIds = collect($enrolledCourseIds)->merge($ownedCourseIds)->unique()->values()->toArray();
        $courses = $this->khoaHocRepository->getVisibleCoursesWithProgramNamesAndRating($visibleCourseIds);
        $allCourseIds = $courses->pluck('id')->filter()->toArray();
        $programsByKhoaHoc = $this->khoaHocRepository->getProgramsByCourseIds($allCourseIds);

        $courses->transform(function ($kh) use ($masv, $enrolledClassIds, $programsByKhoaHoc, $activeStatuses) {
            $kh->programs = $programsByKhoaHoc->get($kh->id, collect());
            $kh->enrolled_classes = $this->centerClassRepository->getStudentCourseClasses($enrolledClassIds, (int)$kh->id);
            $kh->has_pending_assignment = $this->classAssignmentService->hasPendingAssignmentRequest($masv, (int)$kh->id);

            $kh->enrolled_classes->transform(function ($c) use ($masv) {
                $curriculum = $this->studentCurriculumService->getCurriculum((int)$c->id);
                $summary = $this->studentCurriculumService->getProgressSummary(
                    $this->studentCurriculumService->flattenLessons($curriculum),
                    $masv,
                    (int)$c->id
                );

                $c->progress = $summary['percent'];
                $c->done_lessons = $summary['done'];
                $c->lesson_count = $summary['total'];
                $c->remaining_sessions = max(0, ($c->total_sessions ?? 0) - ($c->past_sessions ?? 0));

                return $c;
            });

            $totalLessons = $kh->enrolled_classes->sum('lesson_count');
            $doneLessons = $kh->enrolled_classes->sum('done_lessons');
            $kh->progress = $totalLessons > 0 ? round($doneLessons / $totalLessons * 100) : 0;
            $kh->total_lessons = $totalLessons;
            $kh->done_lessons = $doneLessons;
            $kh->my_class_count = $kh->enrolled_classes->count();
            $kh->total_classes = $this->khoaHocRepository->countActiveClassesForCourse(
                (int)$kh->id,
                $activeStatuses
            );
            $kh->total_sessions = $kh->enrolled_classes->sum('total_sessions');

            return $kh;
        });

        $courses = $courses->values();

        $orphanClasses = $this->khoaHocRepository->getOrphanClasses($enrolledClassIds);
        $orphanClasses = $orphanClasses->filter(function ($c) use ($activeStatuses) {
            return empty($c->trang_thai) || in_array($c->trang_thai, $activeStatuses, true);
        })->values();

        $classData = $this->getDanhSachLopHoc($masv);

        return array_merge(
            compact('courses', 'orphanClasses', 'hvBase'),
            $classData
        );
    }

    /**
     * Build catalog data for student course registration page.
     *
     * @param string $masv
     * @param string $hvBase
     *
     * @return array
     */
    public function getCatalogData(string $masv, string $hvBase): array
    {
        $enrolledLhpIds = $this->khoaHocRepository->getStudentEnrolledClassIds($masv);
        $courses = $this->khoaHocRepository->getCatalogCoursesQuery()->get();
        $classesByCourseId = $this->khoaHocRepository->getCatalogClassesQuery()
            ->get()
            ->groupBy(static fn (object $class): int => (int)$class->khoa_hoc_id);
        $orphanClasses = $this->khoaHocRepository->getCatalogOrphanClassesQuery()->get();

        foreach ($courses as $course) {
            $course->classes = $classesByCourseId->get((int)$course->id, collect());
            $course->total_classes = $course->classes->count();
            $course->total_sv = (int)$course->classes->sum('so_hv');

            foreach ($course->classes as $classItem) {
                $classItem->is_enrolled = in_array((int)$classItem->id, $enrolledLhpIds, true);
            }
        }

        foreach ($orphanClasses as $classItem) {
            $classItem->is_enrolled = in_array((int)$classItem->id, $enrolledLhpIds, true);
        }

        return compact('courses', 'orphanClasses', 'enrolledLhpIds', 'hvBase');
    }

    /**
     * Register the student into a class from the catalog page.
     *
     * @param string $masv
     * @param int|string $classId
     * @param string $hvBase
     *
     * @return array
     */
    public function registerClass(string $masv, int|string $classId, string $hvBase): array
    {
        $redirectUrl = $hvBase . '/tat-ca-khoa-hoc';

        return DB::transaction(function () use ($masv, $classId, $redirectUrl) {
            $class = $this->khoaHocRepository->getClassForEnrollmentLock((int)$classId);

            if (!$class) {
                return [
                    'redirect' => $redirectUrl,
                    'flash_key' => 'flash_error',
                    'flash_value' => 'Lớp không tồn tại',
                ];
            }

            $activeStatuses = $this->classAssignmentService->getActiveClassStatuses();

            if (!in_array($class->trang_thai, $activeStatuses, true)) {
                return [
                    'redirect' => $redirectUrl,
                    'flash_key' => 'flash_error',
                    'flash_value' => 'Lớp học hiện không mở đăng ký',
                ];
            }

            if ('private' === ($class->visibility ?? 'public')) {
                return [
                    'redirect' => $redirectUrl,
                    'flash_key' => 'flash_error',
                    'flash_value' => 'Lớp học không công khai',
                ];
            }

            if ($this->khoaHocRepository->isStudentEnrolledInClass($masv, (int)$classId)) {
                return [
                    'redirect' => $redirectUrl,
                    'flash_key' => 'flash_message',
                    'flash_value' => 'Bạn đã đăng ký lớp này rồi',
                ];
            }

            if (!$this->classAssignmentService->classHasCapacity($class)) {
                return [
                    'redirect' => $redirectUrl,
                    'flash_key' => 'flash_error',
                    'flash_value' => 'Lớp học đã đủ sĩ số',
                ];
            }

            $canEnroll = false;
            $courseId = (int)($class->khoa_hoc_id ?? 0);

            if ($courseId > 0) {
                $course = $this->khoaHocRepository->getCourseById($courseId);
                $isFree = $course && (((int)($course->hoc_phi ?? 0) <= 0) || (($course->access_type ?? '') === 'free'));

                if ($isFree || $this->khoaHocRepository->hasActiveCourseAccess($masv, $courseId)) {
                    $canEnroll = true;
                }
            } else {
                if ((int)($class->hoc_phi ?? 0) <= 0) {
                    $canEnroll = true;
                }
            }

            if (!$canEnroll) {
                return [
                    'redirect' => $redirectUrl,
                    'flash_key' => 'flash_error',
                    'flash_value' => 'Khóa học yêu cầu mua hoặc chưa được cấp quyền truy cập',
                ];
            }

            $this->khoaHocRepository->enrollStudentInClass($masv, (int)$classId);

            return [
                'redirect' => $redirectUrl,
                'flash_key' => 'flash_message',
                'flash_value' => 'Đã đăng ký lớp ' . ($class->ten_lop ?? $class->ma_lop ?? $classId),
            ];
        });
    }

    /**
     * @param int $id
     * @param string $masv
     * @param string $hvBase
     *
     * @return array|null
     */
    public function getChiTietKhoaHoc(int $id, string $masv, string $hvBase): ?array
    {
        $course = $this->khoaHocRepository->getCourseById($id);

        if (!$course) {
            return null;
        }

        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);
        $hasPendingAssignment = $this->classAssignmentService->hasPendingAssignmentRequest($masv, $id);
        $programs = $this->khoaHocRepository->getCoursePrograms($id);

        $enrolledClassIds = $this->khoaHocRepository->getStudentActiveEnrolledClassIds(
            $masv,
            $this->courseEnrollmentSyncService->getActiveClassStatuses()
        );
        $classes = $this->centerClassRepository->getCourseClassesWithStats(
            (int)$id,
            $this->courseEnrollmentSyncService->getActiveClassStatuses()
        );

        $classes->transform(function ($c) use ($masv, $enrolledClassIds) {
            $c->is_enrolled = in_array($c->id, $enrolledClassIds);

            $curriculum = $this->studentCurriculumService->getCurriculum((int)$c->id);
            $c->curriculum_session_count = $this->studentCurriculumService->countCurriculumSessions($curriculum);
            $summary = $this->studentCurriculumService->getProgressSummary(
                $this->studentCurriculumService->flattenLessons($curriculum),
                $masv,
                (int)$c->id
            );

            $c->progress = $c->is_enrolled ? $summary['percent'] : 0;
            $c->lesson_count = $summary['total'];

            return $c;
        });

        $classesByProgram = $classes->groupBy('ten_chuong_trinh');
        $course->total_classes = $classes->count();
        $course->my_classes = $classes->where('is_enrolled', true)->count();
        $course->total_lessons = $classes->sum('lesson_count');
        $course->total_sessions = $classes->sum('session_count');
        $course->total_students = $this->khoaHocRepository->countCourseStudents(
            $id,
            $this->courseEnrollmentSyncService->getActiveClassStatuses()
        );

        $reviews = $this->khoaHocRepository->getCourseReviews($id);
        $avgRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;
        $ratingCounts = [];

        for ($i = 1; $i <= 5; $i++) {
            $ratingCounts[$i] = $reviews->where('rating', $i)->count();
        }
        $linkedLeadId = $this->khoaHocRepository->getLinkedLeadId($masv);
        $canReview = $this->courseReviewService->canStudentReviewCourse($masv, $id);
        $myReview = $canReview
            ? $this->khoaHocRepository->getMyReview($id, $masv, $linkedLeadId)
            : null;
        $isWishlisted = $this->khoaHocRepository->isCourseWishlisted($id, $masv, $linkedLeadId);

        return compact('course', 'programs', 'classes', 'classesByProgram', 'reviews', 'avgRating', 'ratingCounts', 'myReview', 'canReview', 'isWishlisted', 'hasPendingAssignment', 'hvBase');
    }

    /**
     * @param string $masv
     *
     * @return array<string, mixed>
     */
    public function getDanhSachLopHoc(string $masv): array
    {
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $enrolledIds = $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);
        $classes = $this->centerClassRepository->getStudentEnrolledClassDetails(
            $enrolledIds,
            $this->courseEnrollmentSyncService->getStudentClassStatuses()
        );

        $classIds = $classes->pluck('id')->map(static fn ($id) => (int)$id)->all();
        $activeReservations = $this->reservationRepository->getActiveReservationsForStudentClasses(
            $masv,
            $classIds,
            Carbon::today()->toDateString()
        );
        $upcomingSessions = $this->onlineSessionRepository->getNextUpcomingSessionForClasses($classIds);
        $nextSessions = $upcomingSessions->groupBy('center_lhp_id')->map(static fn ($group) => $group->first());

        $classes->transform(function ($c) use ($masv, $nextSessions, $activeReservations) {
            $c->active_reservation = $activeReservations->get($c->id);
            $curriculum = $this->studentCurriculumService->getCurriculum((int)$c->id);
            $c->curriculum_session_count = $this->studentCurriculumService->countCurriculumSessions($curriculum);
            $summary = $this->studentCurriculumService->getProgressSummary(
                $this->studentCurriculumService->flattenLessons($curriculum),
                $masv,
                (int)$c->id
            );

            $c->progress = $summary['percent'];
            $c->lesson_count = $summary['total'];
            $ns = $nextSessions->get($c->id);
            $c->next_session = null;

            if ($ns) {
                $nextDateTime = Carbon::parse($ns->ngay_hoc . ' ' . ($ns->gio_bat_dau ?? '00:00:00'));
                $now = Carbon::now();
                $isLive = false;
                $today = $now->toDateString();
                $nowTime = $now->format('H:i:s');

                if ($ns->ngay_hoc === $today
                    && ($ns->gio_bat_dau ?? '00:00:00') <= $nowTime
                    && ($ns->gio_ket_thuc ?? '23:59:59') >= $nowTime
                ) {
                    $isLive = true;
                }

                if ($isLive) {
                    $countdown = CenterClassSessionConstants::VIEW_STATUS_LABELS[CenterClassSessionConstants::VIEW_STATUS_LIVE];
                } else {
                    $diffMinutesTotal = (int)$now->diffInMinutes($nextDateTime, false);

                    if ($diffMinutesTotal < 0) {
                        $countdown = CenterClassSessionConstants::VIEW_STATUS_LABELS[CenterClassSessionConstants::VIEW_STATUS_UPCOMING];
                    } else {
                        $days = floor($diffMinutesTotal / 1440);
                        $hours = floor(($diffMinutesTotal % 1440) / 60);
                        $minutes = $diffMinutesTotal % 60;

                        $parts = [];

                        if ($days > 0) {
                            $parts[] = "{$days} ngày";

                            if ($hours > 0) {
                                $parts[] = "{$hours}h";
                            }
                        } else {
                            if ($hours > 0) {
                                $parts[] = "{$hours} giờ";
                            }

                            if ($minutes > 0 || empty($parts)) {
                                $parts[] = "{$minutes} phút";
                            }
                        }

                        $countdown = 'Còn ' . implode(' ', $parts);
                    }
                }

                $c->next_session = [
                    'id' => $ns->id,
                    'ngay_hoc' => Carbon::parse($ns->ngay_hoc)->format('d/m/Y'),
                    'gio_bat_dau' => $ns->gio_bat_dau ? substr($ns->gio_bat_dau, 0, 5) : '',
                    'gio_ket_thuc' => $ns->gio_ket_thuc ? substr($ns->gio_ket_thuc, 0, 5) : '',
                    'countdown' => $countdown,
                    'is_live' => $isLive,
                    'learning_mode_label' => CenterLearningModeConstants::ONLINE_MODE === $ns->learning_mode
                        ? 'Trực tuyến'
                        : 'Trực tiếp',
                ];
            }

            $c->resolved_status = $this->statusHelper->resolveClassStatus($c);

            if (!empty($c->resolved_status['is_ended'])) {
                $c->next_session = null;
            }

            $c->is_online = false;

            if (!empty($c->loai_hinh_hoc)) {
                $types = json_decode($c->loai_hinh_hoc, true);

                if (is_array($types) && in_array('truc_tuyen', $types, true)) {
                    $c->is_online = true;
                }
            }

            return $c;
        });

        $classes = $classes->reject(function ($c) {
            $st = $c->resolved_status['status'] ?? $c->trang_thai;

            return in_array($st, ['cancelled', 'da_huy', 'locked', 'da_khoa'], true)
                || in_array($c->trang_thai, ['cancelled', 'da_huy', 'locked', 'da_khoa'], true);
        })->values();

        $todaySessions = $this->onlineSessionRepository
            ->getTodaySessionsByClass($classes->pluck('id')->map(static fn ($id) => (int)$id)->all());

        $classes->each(function (stdClass $class) use ($todaySessions) {
            $class->meeting_view = null;
            $class->live_session = null;

            if (!empty($class->resolved_status['is_ended'])) {
                return;
            }

            if (!empty($class->next_session['is_live'])
                && CenterLearningModeConstants::ONLINE_MODE === ($class->next_session['learning_mode'] ?? null)) {
                $liveSession = $todaySessions->get($class->id, collect())
                    ->firstWhere('id', $class->next_session['id']);

                if ($liveSession) {
                    $meetingView = $this->meetingAccessService->getSessionViewData(
                        $liveSession,
                        CenterMeetingAccessConstants::ROLE_STUDENT,
                        null,
                        false,
                        'sv.center.classroom.join'
                    );

                    if (!empty($meetingView['join_url'])) {
                        $class->live_session = [
                            'id' => (int)$liveSession->id,
                            'join_url' => $meetingView['join_url'],
                            'platform_label' => $meetingView['platform_info']['label'],
                        ];
                    }
                }
            }

            foreach ($todaySessions->get($class->id, collect()) as $session) {
                $meetingView = $this->meetingAccessService->getSessionViewData(
                    $session,
                    CenterMeetingAccessConstants::ROLE_STUDENT,
                    null,
                    false,
                    'sv.center.classroom.join'
                );

                if ($meetingView['has_meeting_link']) {
                    $class->meeting_view = $meetingView;

                    break;
                }
            }
        });

        $grouped = $classes->groupBy(fn ($c) => $c->khoa_hoc_id_val ?? 0);
        $groupStatuses = [];
        $activeCount = 0;
        $endedCount = 0;

        foreach ($grouped as $khoaHocId => $groupClasses) {
            $first = $groupClasses->first();

            $courseData = [
                'id' => $first->khoa_hoc_id_val ?? 0,
                'ten' => $first->ten_khoa_hoc ?? '',
                'trang_thai' => $first->kh_trang_thai ?? '',
                'ngay_bat_dau' => $first->kh_ngay_bat_dau ?? null,
                'ngay_ket_thuc' => $first->kh_ngay_ket_thuc ?? null,
            ];

            $groupStatuses[$khoaHocId] = $this->statusHelper->resolveCourseStatus($courseData, $groupClasses);
        }

        foreach ($classes as $c) {
            if (!empty($c->resolved_status['is_in_progress'])) {
                $activeCount++;
            } else {
                $endedCount++;
            }
        }

        return compact('classes', 'grouped', 'groupStatuses', 'activeCount', 'endedCount', 'hvBase');
    }

    /**
     * Get monthly timetable data.
     *
     * @param string $studentId
     * @param string $hvBase
     * @param string|null $month
     *
     * @return array<string, mixed>
     */
    public function getMonthlyTimetableData(string $studentId, string $hvBase, ?string $month = null): array
    {
        try {
            $monthDate = is_string($month) && preg_match('/^\d{4}-\d{2}$/', $month)
                ? Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfMonth()
                : now()->startOfMonth();
        } catch (Throwable) {
            $monthDate = now()->startOfMonth();
        }

        $monthStart = $monthDate->copy()->startOfMonth();
        $monthEnd = $monthDate->copy()->endOfMonth();
        $classIds = $this->onlineSessionRepository->getStudentClassIds($studentId);
        $timetableStart = $monthStart->copy()->startOfWeek(Carbon::SUNDAY)->toDateString();
        $timetableEnd = $monthEnd->copy()->endOfWeek(Carbon::SATURDAY)->toDateString();
        $reservationsByClass = $this->reservationRepository->getApprovedReservationsForStudentPeriod(
            $studentId,
            $classIds,
            $timetableStart,
            $timetableEnd
        );
        $sessions = $this->onlineSessionRepository->getSessionsForClasses(
            $classIds,
            $timetableStart,
            $timetableEnd
        );
        $teacherLeaveSessions = empty($classIds)
            ? collect()
            : DB::table('table_center_gv_baonghi')
                ->whereIn('center_lhp_id', $classIds)
                ->where('huy', false)
                ->whereIn('trang_thai', [
                    CenterTeacherLeaveConstants::STATUS_PENDING,
                    ...CenterTeacherLeaveConstants::APPROVED_STATUSES,
                ])
                ->whereDate('ngay_nghi', '>=', $timetableStart)
                ->whereDate('ngay_nghi', '<=', $timetableEnd)
                ->get(['center_lhp_id', 'ngay_nghi', 'session_type', 'session_id', 'ly_do']);

        $sessions = $sessions->map(function (stdClass $session) use ($reservationsByClass, $teacherLeaveSessions) {
            $sessionDate = Carbon::parse($session->ngay_hoc)->toDateString();
            $sessionType = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
                ? CenterClassSessionConstants::MODE_ONLINE
                : CenterClassSessionConstants::MODE_OFFLINE;
            $teacherLeave = $teacherLeaveSessions->first(static function (object $leave) use ($session, $sessionDate, $sessionType): bool {
                if ((int)$leave->center_lhp_id !== (int)$session->center_lhp_id) {
                    return false;
                }

                if ($leave->session_id) {
                    return $leave->session_type === $sessionType
                        && (int)$leave->session_id === (int)$session->id;
                }

                return Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDate;
            });
            $session->is_teacher_leave = null !== $teacherLeave;
            $session->teacher_leave_reason = $teacherLeave->ly_do ?? null;
            $session->display_note = trim(str_replace('[cancelled_schedule_slot]', '', (string)($session->ghi_chu ?? '')));
            $session->is_reserved = $reservationsByClass
                ->get($session->center_lhp_id, collect())
                ->contains(static fn ($reservation) => $reservation->ngay_bat_dau <= $sessionDate
                    && (null === $reservation->ngay_ket_thuc || $reservation->ngay_ket_thuc >= $sessionDate));
            $session->meeting_view = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
                ? $this->meetingAccessService->getSessionViewData(
                    $session,
                    CenterMeetingAccessConstants::ROLE_STUDENT,
                    null,
                    false,
                    'sv.center.classroom.join'
                )
                : $this->buildOfflineTimetableSessionView();
            $session->view_status = $this->resolveStudentTimetableStatus($session);

            return $session;
        });
        $this->leaveMarkerService->markOwnLeaves($sessions, $studentId);
        $sessionsJson = $sessions->map(static function (stdClass $session) {
            return [
                'id' => $session->id,
                'date' => $session->ngay_hoc,
                'gio_bat_dau' => $session->gio_bat_dau ?? '',
                'gio_ket_thuc' => $session->gio_ket_thuc ?? '',
                'ten_lop' => $session->ten_lop ?? '',
                'trang_thai' => $session->view_status,
                'is_reserved' => $session->is_reserved,
                'ghi_chu' => $session->display_note,
                'phong_hoc' => $session->phong_hoc ?? '',
                'meeting_url' => $session->is_reserved || $session->is_teacher_leave ? null : $session->meeting_view['join_url'],
                'meeting_platform' => $session->meeting_view['platform'],
                'platform_label' => $session->meeting_view['platform_info']['label'],
                'is_teacher_leave' => $session->is_teacher_leave,
                'teacher_leave_reason' => $session->teacher_leave_reason,
                'is_student_leave' => $session->is_student_leave,
                'student_leave_label' => $session->student_leave_label,
            ];
        })->values();

        return [
            'sessions' => $sessions,
            'sessionsJson' => $sessionsJson,
            'todaySessions' => $monthDate->isSameMonth(now())
                ? $sessions->where('ngay_hoc', now()->toDateString())->where('is_reserved', false)
                : collect(),
            'hvBase' => $hvBase,
            'monthValue' => $monthDate->format('Y-m'),
            'previousMonthUrl' => $hvBase . '/tkb-thang?month=' . $monthDate->copy()->subMonth()->format('Y-m'),
            'nextMonthUrl' => $hvBase . '/tkb-thang?month=' . $monthDate->copy()->addMonth()->format('Y-m'),
        ];
    }

    /**
     * @param int $id
     * @param string $masv
     * @param string $hvBase
     *
     * @return array
     */
    public function getVaoHocData(int $id, string $masv, string $hvBase): array
    {
        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);
        $enrolled = $this->khoaHocRepository->isStudentActiveInClass(
            $masv,
            $id,
            $this->courseEnrollmentSyncService->getActiveClassStatuses()
        );

        if (!$enrolled) {
            return ['redirect' => $hvBase . '/lop-hoc/' . $id, 'with_key' => 'flash_message', 'with_value' => 'Bạn chưa được đăng ký lớp học này.'];
        }

        $lhp = $this->khoaHocRepository->getClassDetailWithTeacher($id);

        if (!$lhp) {
            abort(404);
        }

        $curriculum = $this->studentCurriculumService->getCurriculum($id);

        $summary = $this->studentCurriculumService->getProgressSummary(
            $this->studentCurriculumService->flattenLessons($curriculum),
            $masv,
            $id
        );
        $lessons = $summary['lessons'];

        foreach ($curriculum as $ch) {
            if (!empty($ch->lessons)) {
                $ch->lessons = $ch->lessons->map(function ($lesson) use ($lessons) {
                    return $lessons->firstWhere('gate_key', $lesson->gate_key ?? null) ?? $lesson;
                });
            }
        }

        $progressIds = $summary['progressIds'];
        $allMaterials = collect();
        $programIds = $this->studentCurriculumService->getClassProgramIds($lhp);

        if (!empty($programIds)) {
            $allMaterials = $allMaterials->concat(
                $this->centerClassRepository->getPublicMaterialsForPrograms($programIds)
            );
        }

        if ($lhp->program_id) {
            $allMaterials = $allMaterials->concat(
                $this->khoaHocRepository->getProgramTailieu((int)$lhp->program_id)
            );
        }

        $subjectMaterials = $this->studentCurriculumService->getClassSubjectMaterials($id);
        $allMaterials = $allMaterials->concat($subjectMaterials);

        $sessionMaterials = DB::table('table_center_online_session_materials AS osm')
            ->join('table_center_online_session AS os', 'osm.online_session_id', '=', 'os.id')
            ->leftJoin('table_center_tailieu AS tl', 'osm.source_id', '=', 'tl.id')
            ->where('os.center_lhp_id', $id)
            ->select([
                'tl.id',
                DB::raw("COALESCE(osm.display_name, tl.ten, 'Tài liệu') AS ten"),
                DB::raw("COALESCE(tl.loai, osm.material_type, 'file') AS loai"),
                'tl.file_path',
                'tl.file_name',
                'tl.mo_ta',
            ])
            ->get();
        $allMaterials = $allMaterials->concat($sessionMaterials);

        $taiLieu = $allMaterials->unique(function ($item) {
            return (string)($item->file_path ?? $item->url ?? $item->id ?? '');
        })->values();
        $lessons->transform(function ($lesson) {
            $lesson->content_url = $this->normalizeLearningContentUrl($lesson->content_url ?? null);

            return $lesson;
        });

        foreach ($curriculum as $ch) {
            foreach ($ch->lessons ?? collect() as $lesson) {
                $lesson->content_url = $this->normalizeLearningContentUrl($lesson->content_url ?? null);
            }
        }

        $scheduledSessions = $this->onlineSessionRepository->getClassSessionsForView($id)
            ->reject(static function (stdClass $session): bool {
                return in_array(strtolower(trim((string)($session->trang_thai ?? ''))), [
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                ], true);
            })
            ->sortBy(fn (stdClass $session): string => ($session->ngay_hoc ?? '') . ' ' . ($session->gio_bat_dau ?? ''))
            ->values();
        $liveClassesByChapter = collect();
        $sessionIndex = 0;

        foreach ($curriculum as $chapterIndex => $chapter) {
            if (!empty($chapter->is_program_exam)) {
                continue;
            }

            $session = $scheduledSessions->get($sessionIndex++);

            if ($session && CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode) {
                $session->meeting_view = $this->meetingAccessService->getSessionViewData(
                    $session,
                    CenterMeetingAccessConstants::ROLE_STUDENT,
                    null,
                    false,
                    'sv.center.classroom.join'
                );
                $liveClassesByChapter->put($chapterIndex, $session);
            }
        }

        $certificateStatus = $this->certificateService->issueForClassIfEligible($masv, $id);

        return compact('lhp', 'lessons', 'curriculum', 'progressIds', 'taiLieu', 'liveClassesByChapter', 'hvBase', 'certificateStatus', 'summary');
    }

    /**
     * Build FAQ groups available to a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getSupportFaqData(string $masv): array
    {
        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        $programs = $this->khoaHocRepository->getStudentLearningClasses($masv)
            ->filter(static fn (object $class): bool => !empty($class->program_id))
            ->mapWithKeys(static fn (object $class): array => [
                (int)$class->program_id => $class->program_name ?: 'Chương trình học',
            ]);
        $faqs = $this->khoaHocRepository->getFaqsForPrograms($programs->keys()->all());
        $generalFaqs = $faqs->whereNull('program_id')->values();
        $programFaqs = $faqs->whereNotNull('program_id')->groupBy('program_id');
        $faqGroups = collect();

        if ($generalFaqs->isNotEmpty()) {
            $faqGroups->push([
                'key' => 'general',
                'title' => 'Hỗ trợ chung',
                'description' => 'Các câu hỏi thường gặp khi sử dụng hệ thống học tập.',
                'items' => $this->programFaqService->buildFaqDetailData($generalFaqs)['faqItems'],
            ]);
        }

        foreach ($programs as $programId => $programName) {
            $items = $programFaqs->get($programId, collect());

            if ($items->isEmpty()) {
                continue;
            }

            $faqGroups->push([
                'key' => 'program-' . $programId,
                'title' => $programName,
                'description' => 'Câu hỏi dành cho chương trình bạn đang theo học.',
                'items' => $this->programFaqService->buildFaqDetailData($items)['faqItems'],
            ]);
        }

        return [
            'faqGroups' => $faqGroups->all(),
            'faqCount' => $faqs->count(),
        ];
    }

    /**
     * Stream a vocabulary PDF assigned to a student's class.
     *
     * @param int $classId
     * @param int $materialId
     * @param string $masv
     *
     * @return StreamedResponse
     */
    public function previewVocabularyPdf(int $classId, int $materialId, string $masv): StreamedResponse
    {
        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        $this->ensureStudentCanPreviewMaterial($classId, $materialId, $masv);

        $lessons = $this->studentCurriculumService->flattenLessons(
            $this->studentCurriculumService->getCurriculum($classId)
        );
        $assigned = $lessons->contains(function ($lesson) use ($materialId): bool {
            return 'vocabulary' === ($lesson->content_type ?? '')
                && (int)($lesson->source_id ?? 0) === $materialId;
        });

        if (!$assigned) {
            abort(404);
        }

        return $this->pdfPreviewService->preview($materialId);
    }

    /**
     * Stream a material PDF assigned to a student's class.
     *
     * @param int $classId
     * @param int $materialId
     * @param string $masv
     *
     * @return StreamedResponse
     */
    public function previewMaterialPdf(int $classId, int $materialId, string $masv): StreamedResponse
    {
        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        $this->ensureStudentCanPreviewMaterial($classId, $materialId, $masv);

        return $this->pdfPreviewService->preview($materialId);
    }

    /**
     * Render an Office document for in-app reading for a student.
     *
     * @param int $classId
     * @param int $materialId
     * @param string $masv
     *
     * @return Response|StreamedResponse
     */
    public function previewMaterialOffice(int $classId, int $materialId, string $masv): Response|StreamedResponse
    {
        $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        $this->ensureStudentCanPreviewMaterial($classId, $materialId, $masv);

        return $this->officePreviewService->preview($materialId, true);
    }

    /**
     * @param string $masv
     * @param array $data
     *
     * @return array
     */
    public function updateProgress(string $masv, array $data): array
    {
        $itemType = (string)($data['item_type'] ?? 'lesson');
        $itemId = (int)($data['item_id'] ?? 0);
        $completed = (int)($data['completed'] ?? 1);
        $classId = (int)($data['center_lhp_id'] ?? $data['class_id'] ?? 0);
        $manual = !empty($data['manual']);

        if ($itemId <= 0) {
            return ['success' => false, 'message' => 'Nội dung học không hợp lệ.'];
        }

        if ($classId > 0 && 'lesson' === $itemType) {
            $validation = $this->validateProgressRules($masv, $classId, $itemId, $manual);

            if (!$validation['success']) {
                return $validation;
            }
        } elseif ($classId > 0 && !$this->isStudentEnrolledInClass($masv, $classId)) {
            return ['success' => false, 'message' => 'Bạn chưa được đăng ký lớp học này.'];
        }

        if ($classId > 0 && 'lesson' === $itemType) {
            $this->studentCurriculumService->setLessonCompletion($masv, $classId, $itemId, (bool)$completed);
        } else {
            $exists = $this->khoaHocRepository->getProgressRecord($masv, $itemType, $itemId, $classId > 0 ? $classId : null);

            if ($exists) {
                $this->khoaHocRepository->updateProgressRecord((int)$exists->id, ['completed' => $completed, 'updated_at' => now()]);
            } else {
                $this->khoaHocRepository->insertProgressRecord([
                    'masv' => $masv,
                    'center_lhp_id' => $classId > 0 ? $classId : null,
                    'content_type' => $itemType,
                    'content_id' => $itemId,
                    'completed' => $completed,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $result = ['success' => true];

        if ($classId > 0 && 1 === $completed) {
            $result['certificate'] = $this->certificateService->issueForClassIfEligible($masv, $classId);
        }

        return $result;
    }

    /**
     * @param string $masv
     * @param string $hvBase
     * @param Request $request
     *
     * @return array
     */
    public function getDanhSachBaiHoc(string $masv, string $hvBase, Request $request): array
    {
        $enrolledIds = $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);
        $enrolledClasses = $this->khoaHocRepository->getEnrolledClassesSummary($enrolledIds);
        $search = $request->get('search', '');
        $classFilter = $request->get('class_id', '');
        $statusFilter = $request->get('status', '');
        $sortBy = $request->get('sort', 'newest');
        $lessons = $this->khoaHocRepository->searchLessonContents($enrolledIds, (string)$search, (int)$classFilter, (string)$sortBy);
        $lessonIds = $lessons->pluck('id')->toArray();
        $progressIds = $this->khoaHocRepository->getCompletedLessonIdsByContentIds($masv, $lessonIds);

        if ('done' === $statusFilter) {
            $lessons = $lessons->filter(fn ($l) => in_array($l->id, $progressIds))->values();
        } elseif ('pending' === $statusFilter) {
            $lessons = $lessons->filter(fn ($l) => !in_array($l->id, $progressIds))->values();
        }

        return compact('lessons', 'enrolledClasses', 'progressIds', 'search', 'classFilter', 'statusFilter', 'sortBy', 'hvBase');
    }

    /**
     * Delete course review for a student.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return bool
     */
    public function deleteCourseReview(string $masv, int $khoaHocId): bool
    {
        return $this->khoaHocRepository->deleteCourseReview($masv, $khoaHocId);
    }

    /**
     * Get online classrooms and sessions list data for a student.
     *
     * @param string $studentId
     * @param string $hvBase
     * @param Request $request
     *
     * @return array
     */
    public function getDanhSachPhongHocOnline(string $studentId, string $hvBase, Request $request): array
    {
        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        $classIds = $this->onlineSessionRepository->getStudentClassIds($studentId);

        if (empty($classIds)) {
            return [
                'sessions' => collect(),
                'totalCount' => 0,
                'liveCount' => 0,
                'todayCount' => 0,
                'upcomingCount' => 0,
                'classOptions' => [
                    ['value' => '', 'label' => 'Tất cả lớp học'],
                ],
                'statusOptions' => [
                    ['value' => 'all', 'label' => 'Tất cả trạng thái'],
                    ['value' => 'live', 'label' => 'Đang diễn ra'],
                    ['value' => 'upcoming', 'label' => 'Sắp diễn ra'],
                    ['value' => 'ended', 'label' => 'Đã kết thúc'],
            ['value' => 'cancelled', 'label' => 'Đã hủy / báo nghỉ'],
                    ['value' => 'cancelled', 'label' => 'Đã hủy / báo nghỉ'],
                ],
                'filters' => [
                    'search' => '',
                    'class_id' => '',
                    'status' => 'all',
                    'date' => '',
                ],
                'activeDatePreset' => 'all',
                'todayIso' => $today,
                'todayDisplay' => Carbon::parse($today)->format('d/m/Y'),
                'tomorrowIso' => $tomorrow,
                'tomorrowDisplay' => Carbon::parse($tomorrow)->format('d/m/Y'),
                'hvBase' => $hvBase,
            ];
        }

        $reservationsByClass = $this->reservationRepository->getApprovedReservationsForStudentPeriod(
            $studentId,
            $classIds,
            '2000-01-01',
            '2099-12-31'
        );

        $rawSessions = $this->onlineSessionRepository->getStudentOnlineSessions($classIds);
        $teacherLeaves = $this->onlineSessionRepository->getActiveTeacherLeavesForClasses($classIds);
        $studentLeaves = $this->onlineSessionRepository->getActiveStudentLeavesForClasses($studentId, $classIds);

        $now = now();
        $processedSessions = $rawSessions->map(function (stdClass $session) use ($reservationsByClass, $teacherLeaves, $studentLeaves, $now, $today, $tomorrow): array {
            $sessionDate = Carbon::parse($session->ngay_hoc)->toDateString();
            $hasTeacherLeave = $this->matchesOnlineSessionLeave($teacherLeaves, $session, $sessionDate, 'teacher');
            $hasStudentLeave = $this->matchesOnlineSessionLeave($studentLeaves, $session, $sessionDate, 'student');
            $isCancelled = in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ], true) || $hasTeacherLeave;
            $isReserved = $reservationsByClass
                ->get($session->center_lhp_id, collect())
                ->contains(static fn ($reservation) => $reservation->ngay_bat_dau <= $sessionDate
                    && (null === $reservation->ngay_ket_thuc || $reservation->ngay_ket_thuc >= $sessionDate));

            $meetingView = $this->meetingAccessService->getSessionViewData(
                $session,
                CenterMeetingAccessConstants::ROLE_STUDENT,
                null,
                false,
                'sv.center.classroom.join'
            );

            $start = Carbon::parse($session->ngay_hoc . ' ' . ($session->gio_bat_dau ?: '00:00:00'));
            $end = Carbon::parse($session->ngay_hoc . ' ' . ($session->gio_ket_thuc ?: '23:59:59'));

            $isToday = $sessionDate === $today;
            $isTomorrow = $sessionDate === $tomorrow;
            $isClosed = $meetingView['is_closed'] || ($session->trang_thai && in_array($session->trang_thai, CenterClassSessionConstants::CLOSED_SESSION_STATUSES, true));

            $isLive = !$isReserved && !$isClosed && !$isCancelled && ('live' === ($meetingView['access']['status'] ?? '') || $now->between($start, $end));
            $isOpen = !$isReserved && !$isClosed && !$isCancelled && !empty($meetingView['access']['accessible']);
            $canJoin = $isOpen && !empty($meetingView['join_url']);
            $isUpcoming = !$isClosed && !$isCancelled && $now->lt($start);
            $isEnded = !$isCancelled && ($isClosed || $now->gt($end));
            $cancelReason = null;

            if ($isCancelled) {
                $cancelReason = $hasTeacherLeave
                    ? 'Giảng viên đã báo nghỉ buổi học này.'
                    : ($hasStudentLeave ? 'Buổi học đã được hủy do bạn đã báo nghỉ.' : 'Buổi học này đã bị hủy.');
            }

            if ($isCancelled) {
                $statusBadge = 'cancelled';
                $statusLabel = $hasTeacherLeave ? 'Giảng viên báo nghỉ' : ($hasStudentLeave ? 'Đã báo nghỉ' : 'Đã hủy');
                $sortPriority = 3;
            } elseif ($isReserved) {
                $statusBadge = 'reserved';
                $statusLabel = 'Đang bảo lưu';
                $sortPriority = 4;
            } elseif ($isLive) {
                $statusBadge = 'live';
                $statusLabel = 'Đang diễn ra';
                $sortPriority = 1;
            } elseif ($isOpen) {
                $statusBadge = 'open';
                $statusLabel = 'Phòng đã mở';
                $sortPriority = 1;
            } elseif ($isUpcoming) {
                $statusBadge = 'upcoming';
                $statusLabel = 'Sắp diễn ra';
                $sortPriority = 2;
            } else {
                $statusBadge = 'ended';
                $statusLabel = 'Đã kết thúc';
                $sortPriority = 3;
            }

            $openMessage = $meetingView['access']['message'] ?? '';

            if (!$canJoin && $isUpcoming && empty($openMessage)) {
                $minutesUntil = (int)$now->diffInMinutes($start, false);

                if ($minutesUntil > 0 && $minutesUntil <= 120) {
                    $openMessage = 'Mở sau ' . $minutesUntil . ' phút';
                } else {
                    $openMessage = 'Phòng học sẽ mở trước giờ học 15 phút';
                }
            }

            $dateFormatted = Carbon::parse($session->ngay_hoc)->locale('vi')->isoFormat('dddd, DD/MM/YYYY');
            $startTimeFormatted = $session->gio_bat_dau ? substr($session->gio_bat_dau, 0, 5) : '--:--';
            $endTimeFormatted = $session->gio_ket_thuc ? substr($session->gio_ket_thuc, 0, 5) : '--:--';
            $timeRange = $startTimeFormatted . ' - ' . $endTimeFormatted;

            return [
                'id' => (int)$session->id,
                'class_id' => (int)$session->center_lhp_id,
                'class_name' => $session->ten_lop ?? '',
                'class_code' => $session->ma_lop ?? '',
                'subject_name' => $session->tenhocphan ?? $session->ten_chuong_trinh ?? '',
                'teacher_name' => trim((string)($session->ten_gv ?? '')),
                'teacher_code' => $session->ma_gv ?? '',
                'teacher_avatar' => $session->avatar_gv ?? '',
                'teacher_email' => $session->email_gv ?? '',
                'date' => $sessionDate,
                'date_formatted' => $dateFormatted,
                'time_range' => $timeRange,
                'start_time' => $startTimeFormatted,
                'end_time' => $endTimeFormatted,
                'is_today' => $isToday,
                'is_tomorrow' => $isTomorrow,
                'is_live' => $isLive,
                'is_open' => $isOpen,
                'can_join' => $canJoin,
                'is_upcoming' => $isUpcoming,
                'is_ended' => $isEnded,
                'is_cancelled' => $isCancelled,
                'cancel_reason' => $cancelReason,
                'has_student_leave' => $hasStudentLeave,
                'is_reserved' => $isReserved,
                'status_badge' => $statusBadge,
                'status_label' => $statusLabel,
                'sort_priority' => $sortPriority,
                'open_message' => $openMessage,
                'platform' => $meetingView['platform'],
                'platform_info' => $meetingView['platform_info'],
                'join_url' => $canJoin ? ($meetingView['join_url'] ?: route('center.meet', ['sessionId' => $session->id], false)) : null,
                'notes' => trim(str_replace('[cancelled_schedule_slot]', '', (string)($session->ghi_chu ?? ''))),
                'start_datetime' => $start,
            ];
        });

        $liveCount = $processedSessions->where('is_live', true)->count();
        $todayCount = $processedSessions->where('is_today', true)->count();
        $upcomingCount = $processedSessions->where('is_upcoming', true)->count();

        $statusOptions = [
            ['value' => 'all', 'label' => 'Tất cả trạng thái'],
            ['value' => 'live', 'label' => 'Đang diễn ra'],
            ['value' => 'upcoming', 'label' => 'Sắp diễn ra'],
            ['value' => 'ended', 'label' => 'Đã kết thúc'],
            ['value' => 'cancelled', 'label' => 'Đã hủy / báo nghỉ'],
        ];

        $classOptions = [
            ['value' => '', 'label' => 'Tất cả lớp học'],
        ];
        $enrolledClasses = DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->whereNull('deleted_at')
            ->orderBy('ten_lop')
            ->get(['id', 'ten_lop', 'ma_lop']);

        foreach ($enrolledClasses as $cls) {
            $classOptions[] = [
                'value' => (string)$cls->id,
                'label' => $cls->ten_lop . ($cls->ma_lop ? ' (' . $cls->ma_lop . ')' : ''),
            ];
        }

        $rawSearch = trim((string)$request->query('search', ''));
        $rawClass = trim((string)$request->query('class_id', ''));
        $rawStatus = trim((string)$request->query('status', 'all'));
        $rawDate = trim((string)$request->query('date', ''));

        $activeDatePreset = 'all';
        $selectedDate = null;
        $dateFilterUpcoming = false;

        if ($request->has('date')) {
            if ('today' === $rawDate) {
                $selectedDate = $today;
                $activeDatePreset = 'today';
            } elseif ('tomorrow' === $rawDate) {
                $selectedDate = $tomorrow;
                $activeDatePreset = 'tomorrow';
            } elseif ('upcoming' === $rawDate) {
                $dateFilterUpcoming = true;
                $activeDatePreset = 'upcoming';
            } elseif ('all' === $rawDate || '' === $rawDate) {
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
                    $activeDatePreset = 'all';
                }
            }
        } elseif ($todayCount > 0) {
            $selectedDate = $today;
            $activeDatePreset = 'today';
        } else {
            $dateFilterUpcoming = true;
            $activeDatePreset = 'upcoming';
        }

        $filtered = $processedSessions;

        if ('' !== $rawSearch) {
            $keyword = mb_strtolower($rawSearch);
            $filtered = $filtered->filter(function (array $s) use ($keyword): bool {
                return str_contains(mb_strtolower($s['class_name']), $keyword)
                    || str_contains(mb_strtolower($s['class_code']), $keyword)
                    || str_contains(mb_strtolower($s['teacher_name']), $keyword)
                    || str_contains(mb_strtolower($s['subject_name']), $keyword);
            });
        }

        if ('' !== $rawClass) {
            $filtered = $filtered->where('class_id', (int)$rawClass);
        }

        if ('all' !== $rawStatus && '' !== $rawStatus) {
            if ('live' === $rawStatus) {
                $filtered = $filtered->where('is_live', true);
            } elseif ('upcoming' === $rawStatus) {
                $filtered = $filtered->where('is_upcoming', true);
            } elseif ('ended' === $rawStatus) {
                $filtered = $filtered->where('is_ended', true);
            } elseif ('cancelled' === $rawStatus) {
                $filtered = $filtered->where('is_cancelled', true);
            }
        }

        if ($dateFilterUpcoming) {
            $filtered = $filtered->filter(fn (array $s) => $s['date'] >= $today && !$s['is_ended']);
        } elseif (null !== $selectedDate) {
            $filtered = $filtered->where('date', $selectedDate);
        }

        $sorted = $filtered->sort(function (array $a, array $b): int {
            if ($a['sort_priority'] !== $b['sort_priority']) {
                return $a['sort_priority'] <=> $b['sort_priority'];
            }

            if (3 === $a['sort_priority']) {
                return $b['start_datetime'] <=> $a['start_datetime'];
            }

            return $a['start_datetime'] <=> $b['start_datetime'];
        })->values();

        return [
            'sessions' => $sorted,
            'totalCount' => $sorted->count(),
            'liveCount' => $liveCount,
            'todayCount' => $todayCount,
            'upcomingCount' => $upcomingCount,
            'classOptions' => $classOptions,
            'statusOptions' => $statusOptions,
            'filters' => [
                'search' => $rawSearch,
                'class_id' => $rawClass,
                'status' => $rawStatus,
                'date' => $selectedDate ?: ($request->has('date') && 'all' !== $rawDate ? $rawDate : ''),
            ],
            'activeDatePreset' => $activeDatePreset,
            'todayIso' => $today,
            'todayDisplay' => Carbon::parse($today)->format('d/m/Y'),
            'tomorrowIso' => $tomorrow,
            'tomorrowDisplay' => Carbon::parse($tomorrow)->format('d/m/Y'),
            'hvBase' => $hvBase,
        ];
    }

    /**
     * Build monthly timetable display data for an offline session.
     *
     * @return array
     */
    private function buildOfflineTimetableSessionView(): array
    {
        return [
            'join_url' => null,
            'platform' => 'offline',
            'platform_info' => [
                'label' => 'Trực tiếp',
            ],
        ];
    }

    /**
     * Resolve a normalized student timetable status.
     *
     * @param stdClass $session
     *
     * @return string
     */
    private function resolveStudentTimetableStatus(stdClass $session): string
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
            return 'completed';
        }

        $start = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau);
        $end = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_ket_thuc);

        if (now()->between($start, $end)) {
            return 'live';
        }

        return now()->gt($end) ? 'completed' : 'scheduled';
    }

    /**
     * Ensure a student can preview a material assigned to the requested class.
     *
     * @param int $classId
     * @param int $materialId
     * @param string $masv
     *
     * @return void
     */
    private function ensureStudentCanPreviewMaterial(int $classId, int $materialId, string $masv): void
    {
        if (!$this->khoaHocRepository->isStudentActiveInClass(
            $masv,
            $classId,
            $this->courseEnrollmentSyncService->getActiveClassStatuses()
        )) {
            abort(404);
        }

        $lhp = $this->khoaHocRepository->getClassDetailWithTeacher($classId);

        if (!$lhp) {
            abort(404);
        }

        $programIds = $this->studentCurriculumService->getClassProgramIds($lhp);
        $materialIds = collect();

        if ($programIds) {
            $materialIds = $materialIds->concat(
                $this->centerClassRepository->getPublicMaterialsForPrograms($programIds)->pluck('id')
            );
        }

        if ($lhp->program_id) {
            $materialIds = $materialIds->concat(
                $this->khoaHocRepository->getProgramTailieu((int)$lhp->program_id)->pluck('id')
            );
        }

        $materialIds = $materialIds
            ->concat($this->studentCurriculumService->getClassSubjectMaterials($classId)->pluck('id'))
            ->concat(
                DB::table('table_center_online_session_materials AS osm')
                    ->join('table_center_online_session AS os', 'osm.online_session_id', '=', 'os.id')
                    ->where('os.center_lhp_id', $classId)
                    ->where(static function ($query): void {
                        $query->where('osm.source_type', CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT)
                            ->orWhereNull('osm.source_type');
                    })
                    ->pluck('osm.source_id')
            )
            ->concat(
                $this->studentCurriculumService
                    ->flattenLessons($this->studentCurriculumService->getCurriculum($classId))
                    ->filter(static function (object $lesson): bool {
                        if (!empty($lesson->is_locked) || (property_exists($lesson, 'can_open') && !$lesson->can_open)) {
                            return false;
                        }

                        return in_array(strtolower((string)($lesson->content_type ?? '')), [
                            'document', 'doc', 'pdf', 'file', 'vocabulary',
                        ], true);
                    })
                    ->pluck('source_id')
            )
            ->filter()
            ->map(fn ($id): int => (int)$id)
            ->unique();

        if (!$materialIds->contains($materialId)) {
            abort(404);
        }
    }

    /**
     * Normalize learning URLs from legacy and third-party video providers.
     *
     * @param string|null $url
     *
     * @return string|null
     */
    private function normalizeLearningContentUrl(?string $url): ?string
    {
        $url = trim((string)$url);

        if ('' === $url) {
            return null;
        }

        if ('https://sample-videos.com/video123/mp4/720/big_buck_bunny_720p_10mb.mp4' === $url) {
            return 'https://media.w3.org/2010/05/bunny/trailer.mp4';
        }

        if (preg_match('/youtube\.com\/watch\?.*v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return $url;
    }

    /**
     * @param string $masv
     * @param int $classId
     * @param int $itemId
     * @param bool $manual
     *
     * @return array
     */
    private function validateProgressRules(string $masv, int $classId, int $itemId, bool $manual): array
    {
        $lhp = $this->khoaHocRepository->getClassById($classId);

        if (!$lhp) {
            return ['success' => false, 'message' => 'Lớp học không tồn tại.'];
        }

        $enrolled = $this->khoaHocRepository->isStudentEnrolledInClass($masv, $classId);

        if (!$enrolled) {
            return ['success' => false, 'message' => 'Bạn chưa được đăng ký lớp học này.'];
        }

        $rules = $this->learningAccessService->rules($lhp);
        $learningFlow = $rules['learning_flow'];
        $videoCompletionMode = $rules['video_completion_mode'];
        $curriculum = $this->studentCurriculumService->getCurriculum($classId);
        $summary = $this->studentCurriculumService->getProgressSummary(
            $this->studentCurriculumService->flattenLessons($curriculum),
            $masv,
            $classId
        );
        $lessonGroups = $this->buildRuleLessonGroups($curriculum, $summary['lessons']);
        $lessons = $lessonGroups->flatten(1)->values();
        $targetIndex = $lessons->search(fn ($lesson) => $this->getLessonProgressId($lesson) === $itemId);

        if (false === $targetIndex) {
            return ['success' => false, 'message' => 'Nội dung không thuộc lớp học này.'];
        }

        $targetLesson = $lessons->get($targetIndex);
        $type = strtolower((string)($targetLesson->content_type ?? ''));

        if (!empty($targetLesson->missing_required_source)) {
            return ['success' => false, 'message' => 'Nội dung chưa sẵn sàng để ghi nhận hoàn thành. Bạn có thể học bài tiếp theo.'];
        }

        if ($manual && !empty($targetLesson->is_assessment_gate)) {
            return ['success' => false, 'message' => 'Bài tập và bài thi cần được hoàn thành bằng cách nộp bài.'];
        }

        if ($manual && 'strict' === $videoCompletionMode && $this->isVideoLessonType($type)) {
            return ['success' => false, 'message' => 'Video đang ở Strict Mode, không thể đánh dấu hoàn thành thủ công.'];
        }

        if ('sequential' === $learningFlow) {
            $targetGroupIndex = $lessonGroups->search(function ($group) use ($itemId) {
                return $group->contains(fn ($lesson) => $this->getLessonProgressId($lesson) === $itemId);
            });

            if ($targetGroupIndex > 0) {
                for ($groupIndex = 0; $groupIndex < $targetGroupIndex; $groupIndex++) {
                    $previousGroupCompleted = $lessonGroups
                        ->get($groupIndex, collect())
                        ->every(fn ($lesson) => $this->isLessonCompletedForRules($lesson, $summary['progressIds']));

                    if (!$previousGroupCompleted) {
                        return ['success' => false, 'message' => 'Bạn cần hoàn thành buổi trước để mở buổi này.'];
                    }
                }
            }
        }

        return ['success' => true];
    }

    /**
     * @param Collection $curriculum
     * @param Collection $normalizedLessons
     *
     * @return Collection
     */
    private function buildRuleLessonGroups(Collection $curriculum, Collection $normalizedLessons): Collection
    {
        $groups = collect();

        foreach ($curriculum as $chapter) {
            if (!empty($chapter->is_program_exam)) {
                continue;
            }

            $lessons = collect($chapter->lessons ?? collect())
                ->map(function ($lesson) use ($normalizedLessons) {
                    return $normalizedLessons->firstWhere('gate_key', $lesson->gate_key ?? null) ?? $lesson;
                })
                ->reject(fn ($lesson) => !empty($lesson->is_program_exam))
                ->values();

            if ($lessons->isNotEmpty()) {
                $groups->push($lessons);
            }
        }

        return $groups;
    }

    /**
     * Get progress ID for a lesson item.
     *
     * @param object $lesson
     *
     * @return int|null
     */
    private function getLessonProgressId(object $lesson): ?int
    {
        $progressId = $lesson->id ?? $lesson->source_id ?? $lesson->baigiang_id ?? null;

        return $progressId ? (int)$progressId : null;
    }

    /**
     * Check whether a student is enrolled in a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    private function isStudentEnrolledInClass(string $masv, int $classId): bool
    {
        return $this->khoaHocRepository->isStudentEnrolledInClass($masv, $classId);
    }

    /**
     * Check whether a lesson is complete for sequential unlock.
     *
     * @param object|null $lesson
     * @param array $progressIds
     *
     * @return bool
     */
    private function isLessonCompletedForRules(?object $lesson, array $progressIds): bool
    {
        if (!$lesson) {
            return false;
        }

        if (false === ($lesson->required_for_unlock ?? true)) {
            return true;
        }

        if (!empty($lesson->is_assessment_gate)) {
            return !empty($lesson->is_passed_gate);
        }

        $progressId = $this->getLessonProgressId($lesson);

        return $progressId && in_array($progressId, $progressIds, true);
    }

    /**
     * @param string $type
     *
     * @return bool
     */
    private function isVideoLessonType(string $type): bool
    {
        return str_contains($type, 'video') || 'bg' === $type;
    }

    /**
     * Check whether a leave list covers an online session.
     *
     * @param Collection $leaves
     * @param stdClass $session
     * @param string $sessionDate
     * @param string $leaveType
     *
     * @return bool
     */
    private function matchesOnlineSessionLeave(Collection $leaves, stdClass $session, string $sessionDate, string $leaveType): bool
    {
        return $leaves->contains(static function (object $leave) use ($session, $sessionDate, $leaveType): bool {
            if ((int)$leave->center_lhp_id !== (int)$session->center_lhp_id) {
                return false;
            }

            $sessionId = 'teacher' === $leaveType
                ? ((CenterClassSessionConstants::MODE_ONLINE === ($leave->session_type ?? null)) ? (int)$leave->session_id : null)
                : (!empty($leave->online_session_id) ? (int)$leave->online_session_id : null);
            $hasOtherSession = 'teacher' === $leaveType
                ? !empty($leave->session_id) && CenterClassSessionConstants::MODE_ONLINE !== ($leave->session_type ?? null)
                : !empty($leave->lich_day_id);

            if (null !== $sessionId && $sessionId > 0) {
                return $sessionId === (int)$session->id;
            }

            if ($hasOtherSession) {
                return false;
            }

            return Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDate;
        });
    }
}

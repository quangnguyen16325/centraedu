<?php

namespace App\Handler\Center\HocVien;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Repository\Center\AdminCertificateRepository;
use App\Repository\Center\CenterCertificateRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterReservationRepository;
use App\Services\Center\CenterCertificateImageService;
use App\Services\Center\CenterCertificatePrintService;
use App\Services\Center\CenterSessionLeaveMarkerService;
use App\Services\Center\ClassroomRecordingAccessService;
use App\Services\Center\CourseReviewService;
use App\Services\MeetingAccessService;
use App\Validators\Request\ClassroomRecordingListValidator;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use stdClass;
use Exception;
use Throwable;
use Illuminate\Support\Facades\Storage;
use App\Repository\Center\CenterStudentRepository;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class HocVienUtilHandler
{
    /**
     * Create a student utility handler instance.
     *
     * @param CenterCertificateImageService $certificateImageService
     * @param CenterCertificatePrintService $certificatePrintService
     * @param MeetingAccessService $meetingAccessService
     * @param CenterOnlineSessionRepository $onlineSessionRepository
     * @param CenterReservationRepository $reservationRepository
     * @param AdminCertificateRepository $certificateRepository
     * @param CenterCertificateRepository $centerCertificateRepository
     * @param ClassroomRecordingRepository $classroomRecordingRepository
     * @param ClassroomRecordingAccessService $classroomRecordingAccessService
     * @param ClassroomRecordingListValidator $classroomRecordingListValidator
     * @param CenterStudentRepository $studentRepository
     * @param CourseReviewService $courseReviewService
     *
     * @return void
     */
    public function __construct(
        private readonly CenterCertificateImageService $certificateImageService,
        private readonly CenterCertificatePrintService $certificatePrintService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly CenterReservationRepository $reservationRepository,
        private readonly AdminCertificateRepository $certificateRepository,
        private readonly CenterCertificateRepository $centerCertificateRepository,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly ClassroomRecordingAccessService $classroomRecordingAccessService,
        private readonly ClassroomRecordingListValidator $classroomRecordingListValidator,
        private readonly CenterStudentRepository $studentRepository,
        private readonly CourseReviewService $courseReviewService,
        private readonly CenterSessionLeaveMarkerService $leaveMarkerService
    ) {
    }

    /**
     * Get weekly timetable data for a student.
     *
     * @param string $studentId
     * @param array<string, mixed> $filters
     *
     * @return array<string, mixed>
     */
    public function getWeeklyTimetableData(string $studentId, array $filters): array
    {
        $week = is_string($filters['week'] ?? null) ? $filters['week'] : null;
        $weekStart = $week
            ? Carbon::parse($week)->startOfWeek(Carbon::MONDAY)
            : now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);
        $classIds = $this->onlineSessionRepository->getStudentClassIds($studentId);
        $reservationsByClass = $this->reservationRepository->getApprovedReservationsForStudentPeriod(
            $studentId,
            $classIds,
            $weekStart->toDateString(),
            $weekEnd->toDateString()
        );
        $sessions = $this->onlineSessionRepository
            ->getScheduleSessions($classIds, $weekStart->toDateString(), $weekEnd->toDateString())
            ->map(function (stdClass $session) use ($reservationsByClass) {
                $sessionDate = Carbon::parse($session->ngay_hoc)->toDateString();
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
                    : $this->buildOfflineStudentSessionView();

                return $session;
            });
        $this->leaveMarkerService->markOwnLeaves($sessions, $studentId);

        $classList = is_array($classIds) ? $classIds : (method_exists($classIds, 'toArray') ? $classIds->toArray() : (array)$classIds);

        $teacherLeaves = empty($classList) ? collect() : DB::table('table_center_gv_baonghi AS bn')
            ->join('table_center_lophocphan AS l', 'bn.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->leftJoin('table_center_online_session AS online_session', function ($join): void {
                $join->on('online_session.id', '=', 'bn.session_id')
                    ->where('bn.session_type', 'online');
            })
            ->leftJoin('table_center_lich_day AS offline_session', function ($join): void {
                $join->on('offline_session.id', '=', 'bn.session_id')
                    ->where('bn.session_type', 'offline');
            })
            ->whereIn('bn.center_lhp_id', $classList)
            ->where('bn.huy', false)
            ->whereIn('bn.trang_thai', ['da_duyet', 'dong_y', 'approved'])
            ->whereBetween('bn.ngay_nghi', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->select(
                'bn.id',
                'bn.center_lhp_id',
                'bn.ngay_nghi',
                'bn.session_type',
                'bn.session_id',
                'bn.so_tiet_nghi',
                'bn.ly_do',
                DB::raw('COALESCE(online_session.gio_bat_dau, offline_session.gio_bat_dau) AS gio_bat_dau'),
                DB::raw('COALESCE(online_session.gio_ket_thuc, offline_session.gio_ket_thuc) AS gio_ket_thuc'),
                'l.ten_lop',
                'l.ma_lop',
                DB::raw("TRIM(CONCAT(IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv")
            )
            ->get();

        $dayBuSessions = empty($classList) ? collect() : DB::table('table_center_lich_day AS ld')
            ->join('table_center_lophocphan AS l', 'ld.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'ld.email_gv', '=', 'gv.email')
            ->whereIn('ld.center_lhp_id', $classList)
            ->where('ld.is_bu', true)
            ->whereBetween('ld.ngay', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->select(
                'ld.id',
                'ld.center_lhp_id',
                'ld.ngay',
                'ld.gio_bat_dau',
                'ld.gio_ket_thuc',
                'ld.phong_hoc',
                'ld.noi_dung',
                'l.ten_lop',
                'l.ma_lop',
                DB::raw("TRIM(CONCAT(IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv")
            )
            ->get();

        return [
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'prevWeek' => $weekStart->copy()->subWeek()->toDateString(),
            'nextWeek' => $weekStart->copy()->addWeek()->toDateString(),
            'sessions' => $sessions,
            'teacherLeaves' => $teacherLeaves,
            'dayBuSessions' => $dayBuSessions,
            'dayNames' => ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'],
            'hvBaseStr' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
        ];
    }

    /**
     * Get attendance data for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getDiemDanhData(string $masv): array
    {
        $myClasses = $this->studentRepository->getVisibleAttendanceClasses($masv);
        $classIds = $myClasses->pluck('id')->map(fn ($id) => (int)$id)->all();

        if (empty($classIds)) {
            return ['classData' => collect()];
        }

        $datesByClass = $this->studentRepository->getElapsedAttendanceDates($classIds, Carbon::now())
            ->groupBy('center_lhp_id');
        $attendanceByClass = $this->studentRepository->getLatestAttendanceRecords($masv, $classIds)
            ->groupBy('center_lhp_id')
            ->map(fn ($records) => $records->keyBy(
                fn ($record) => $record->session_id ? 'session:' . $record->session_id : 'date:' . $record->ngay
            ));
        $contentsByClass = $this->studentRepository->getLatestAttendanceLessonContents($classIds)
            ->groupBy('center_lhp_id')
            ->map(fn ($contents) => $contents->keyBy('ngay'));
        $leaveRequestsByClass = $this->studentRepository->getApprovedAttendanceLeaveRequests($masv, $classIds)
            ->groupBy('center_lhp_id')
            ->map(fn ($requests) => $requests->keyBy(function ($request): string {
                if ($request->online_session_id) {
                    return 'online:' . $request->online_session_id;
                }

                if ($request->lich_day_id) {
                    return 'offline:' . $request->lich_day_id;
                }

                return 'date:' . $request->ngay_nghi;
            }));

        $classData = $myClasses->map(function ($lop) use (
            $attendanceByClass,
            $contentsByClass,
            $datesByClass,
            $leaveRequestsByClass
        ) {
            $attendances = $attendanceByClass->get($lop->id, collect());
            $contents = $contentsByClass->get($lop->id, collect());
            $leaveRequests = $leaveRequestsByClass->get($lop->id, collect());
            $classSessions = $datesByClass->get($lop->id, collect())
                ->when(
                    !empty($lop->ngay_dang_ky),
                    fn ($sessions) => $sessions->filter(
                        fn ($session) => $session->ngay >= substr((string)$lop->ngay_dang_ky, 0, 10)
                    )
                )
                ->values();
            $sessionsPerDate = $classSessions->countBy(fn ($session) => $session->ngay);
            $sessions = $classSessions->map(function ($classSession) use (
                $attendances,
                $contents,
                $leaveRequests,
                $sessionsPerDate
            ) {
                $date = $classSession->ngay;
                $attendanceKey = $classSession->session_id
                    ? 'session:' . $classSession->session_id
                    : 'date:' . $date;
                $attendance = $attendances->get($attendanceKey);
                if (!$attendance && 1 === (int)$sessionsPerDate->get($date, 0)) {
                    $attendance = $attendances->get('date:' . $date);
                }
                $content = $contents->get($date);
                $leaveKey = CenterClassSessionConstants::MODE_ONLINE === $classSession->session_type
                    ? 'online:' . $classSession->session_id
                    : (CenterClassSessionConstants::MODE_OFFLINE === $classSession->session_type
                        ? 'offline:' . $classSession->session_id
                        : null);
                $leaveRequest = $leaveKey ? $leaveRequests->get($leaveKey) : null;
                if (!$leaveRequest && null === $classSession->session_type && $classSession->session_id) {
                    $leaveRequest = $leaveRequests->get('online:' . $classSession->session_id)
                        ?? $leaveRequests->get('offline:' . $classSession->session_id);
                }
                if (!$leaveRequest && 1 === (int)$sessionsPerDate->get($date, 0)) {
                    $leaveRequest = $leaveRequests->get('date:' . $date);
                }
                $status = $attendance ? $attendance->trang_thai : null;
                $studentNote = $attendance ? ($attendance->ghi_chu ?? null) : null;

                if (!$status && $leaveRequest) {
                    $status = 'excused';
                    $studentNote = $leaveRequest->ly_do
                        ? 'Xin nghỉ: ' . $leaveRequest->ly_do
                        : 'Có đơn xin nghỉ đã duyệt';
                }

                return $this->buildAttendanceSessionView((object)[
                    'ngay' => $date,
                    'session_id' => $classSession->session_id,
                    'session_type' => $classSession->session_type,
                    'gio_bat_dau' => $classSession->gio_bat_dau,
                    'gio_ket_thuc' => $classSession->gio_ket_thuc,
                    'trang_thai' => $status,
                    'ghi_chu_hv' => $studentNote,
                    'noi_dung' => $content ? ($content->noidung ?? null) : null,
                    'ghi_chu_lop' => $content ? ($content->ghi_chu ?? null) : null,
                ]);
            });

            $presentCount = $sessions->where('trang_thai', 'present')->count();
            $absentCount = $sessions->where('trang_thai', 'absent')->count();
            $lateCount = $sessions->where('trang_thai', 'late')->count();
            $ratedSessionCount = $presentCount + $absentCount + $lateCount;

            $attendanceRate = $ratedSessionCount > 0
                ? (int)round(($presentCount + $lateCount) / $ratedSessionCount * 100)
                : null;

            return (object)[
                'lop' => $lop,
                'sessions' => $sessions,
                'tong' => $sessions->count(),
                'so_co_mat' => $presentCount,
                'so_vang' => $absentCount,
                'so_tre' => $lateCount,
                'so_phep' => $sessions->where('trang_thai', 'excused')->count(),
                'so_chua_ghi_nhan' => $sessions->whereNull('trang_thai')->count(),
                'so_tham_gia' => $presentCount + $lateCount,
                'ty_le_tham_gia' => $attendanceRate,
                'ty_le_hien_thi' => null === $attendanceRate ? '—' : $attendanceRate . '%',
                'ty_le_mau' => $this->getAttendanceRateColor($attendanceRate),
                'ty_le_class' => $this->getAttendanceRateClass($attendanceRate),
                'la_lop_mot_mot' => 1 === (int)$lop->so_luong_toi_da,
                'ten_giang_vien_hien_thi' => preg_replace('/^Đại học\s*/ui', '', trim((string)$lop->ten_gv)),
            ];
        });

        return compact('classData');
    }

    /**
     * Get certificate data for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getChungChiData(string $masv): array
    {
        $certs = $this->centerCertificateRepository->getStudentCertificates($masv);

        return compact('certs');
    }

    /**
     * Get certificate for printing.
     *
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getCertificateForPrint(int $id, string $masv): ?object
    {
        return $this->centerCertificateRepository->getStudentCertificateForPrint($id, $masv);
    }

    /**
     * Get certificate print data for a student.
     *
     * @param int $id
     * @param string $masv
     * @param bool $isDownloadPng
     *
     * @return array
     */
    public function getCertificatePrintData(int $id, string $masv, bool $isDownloadPng = false): array
    {
        $cert = $this->getCertificateForPrint($id, $masv);

        if (!$cert) {
            return [
                'cert' => null,
            ];
        }

        $template = $this->certificateRepository->resolveCertificateTemplate(
            isset($cert->cert_template_id) ? (int)$cert->cert_template_id : null,
            isset($cert->program_id) ? (int)$cert->program_id : null
        );

        return $this->certificatePrintService->buildPrintViewData($cert, $template, $isDownloadPng);
    }

    /**
     * Download a certificate image.
     *
     * @param int $id
     * @param string $masv
     *
     * @return Response|null
     */
    public function downloadCertificateImage(int $id, string $masv): ?Response
    {
        $cert = $this->getCertificateForPrint($id, $masv);

        if (!$cert) {
            return null;
        }

        return $this->certificateImageService->downloadPng($cert);
    }

    /**
     * Get notification data for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getThongBaoData(string $masv): array
    {
        $enrolledIds = DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->pluck('center_lhp_id')
            ->toArray();
        $notifications = DB::table('table_center_notification AS n')
            ->leftJoin('table_center_notification_read AS r', fn ($j) => $j->on('r.notification_id', '=', 'n.id')->where('r.masv', '=', $masv))
            ->where(function ($q) use ($masv, $enrolledIds) {
                $q->whereIn('n.target', ['all', 'all_students'])
                    ->orWhere(fn ($q2) => $q2->where('n.target', 'class')->whereIn('n.center_lhp_id', $enrolledIds))
                    ->orWhere(fn ($q2) => $q2->where('n.target', 'student')->where('n.masv', $masv));
            })
            ->select('n.*', 'r.read_at')
            ->orderBy('n.created_at', 'desc')
            ->get();
        $unreadCount = $notifications->whereNull('read_at')->count();

        return compact('notifications', 'unreadCount');
    }

    /**
     * Mark one notification as read.
     *
     * @param string $masv
     * @param int $id
     *
     * @return bool
     */
    public function markNotificationRead(string $masv, int $id): bool
    {
        $enrolledClassIds = DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->pluck('center_lhp_id')
            ->all();
        $isVisible = DB::table('table_center_notification')
            ->where('id', $id)
            ->where(function ($query) use ($masv, $enrolledClassIds) {
                $query->whereIn('target', ['all', 'all_students'])
                    ->orWhere(function ($classQuery) use ($enrolledClassIds) {
                        $classQuery->where('target', 'class')
                            ->whereIn('center_lhp_id', $enrolledClassIds);
                    })->orWhere(function ($studentQuery) use ($masv) {
                        $studentQuery->where('target', 'student')
                            ->where('masv', $masv);
                    });
            })
            ->exists();

        if (!$isVisible) {
            return false;
        }

        DB::table('table_center_notification_read')->updateOrInsert(
            ['notification_id' => $id, 'masv' => $masv],
            ['read_at' => now()]
        );

        return true;
    }

    /**
     * Get profile data for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getHoSoData(string $masv): array
    {
        $sv = $this->studentRepository->findStudentByMasv($masv);
        $enrolledCourses = $this->studentRepository->getEnrolledCoursesForProfile($masv);
        $registeredCourses = $this->studentRepository->getRegisteredCoursesForProfile($masv);
        $courseIds = $registeredCourses->pluck('course_id')->map(static fn ($id): int => (int)$id)->all();
        $coursePrograms = $this->studentRepository->getProgramsForProfileCourses($courseIds);
        $pendingCourseIds = $this->studentRepository->getPendingAssignmentCourseIds($masv);
        $programsByCourse = $coursePrograms->groupBy('course_id');
        $classesByCourse = $enrolledCourses->whereNotNull('course_id')->groupBy('course_id');
        $registeredCourses->each(function ($course) use ($programsByCourse, $classesByCourse, $pendingCourseIds): void {
            $courseId = (int)$course->course_id;
            $classes = $classesByCourse->get($courseId, collect());
            $classStatuses = $classes->pluck('class_status')->filter()->map(static fn ($status): string => (string)$status);
            $completedStatuses = [
                CenterClassAssignmentConstants::CLASS_STATUS_COMPLETED,
                CenterClassAssignmentConstants::CLASS_STATUS_COMPLETED_LEGACY,
                'da_hoan_thanh',
            ];
            $learningStatuses = [
                CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
                CenterClassAssignmentConstants::CLASS_STATUS_IN_PROGRESS,
                CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE_LEGACY,
            ];
            $course->programs = $programsByCourse->get($courseId, collect());
            $course->classes = $classes->values();

            if (0 === (int)$course->is_active) {
                $course->status_key = 'disabled';
                $course->status_label = 'Quyền đã vô hiệu hóa';

                return;
            }

            if ($classStatuses->contains(static fn ($status): bool => in_array($status, $learningStatuses, true))) {
                $course->status_key = 'learning';
                $course->status_label = 'Đang học';

                return;
            }

            if ($classStatuses->isNotEmpty() && $classStatuses->every(static fn ($status): bool => in_array($status, $completedStatuses, true))) {
                $course->status_key = 'completed';
                $course->status_label = 'Hoàn thành';

                return;
            }

            if ($classes->isNotEmpty()) {
                $course->status_key = 'assigned';
                $course->status_label = 'Đã xếp lớp';

                return;
            }

            if (in_array($courseId, $pendingCourseIds, true)) {
                $course->status_key = 'pending';
                $course->status_label = 'Chờ xếp lớp';

                return;
            }

            $course->status_key = 'registered';
            $course->status_label = 'Đã đăng ký';
        });
        $learningPrograms = $coursePrograms
            ->concat($enrolledCourses->filter(static fn ($course): bool => !empty($course->program_id))->map(static function ($course): object {
                return (object)[
                    'id' => $course->program_id,
                    'code' => $course->program_code,
                    'name' => $course->program_name,
                ];
            }))
            ->filter(static fn ($program): bool => !empty($program->id) && !empty($program->name))
            ->unique('id')
            ->values();
        $counts = $this->studentRepository->getProfileActivityCounts($masv);
        $completedLessons = $counts['completedLessons'];
        $quizAttempts = $counts['quizAttempts'];
        $certCount = $this->centerCertificateRepository->countStudentCertificates($masv);
        $registeredCourseCount = $registeredCourses->count();

        return compact('sv', 'registeredCourses', 'learningPrograms', 'registeredCourseCount', 'completedLessons', 'quizAttempts', 'certCount');
    }

    /**
     * Update student profile data immediately.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return void
     */
    public function updateHoSo(string $masv, Request $request): void
    {
        $sv = $this->studentRepository->findStudentByMasv($masv);

        if (!$sv) {
            return;
        }

        $changes = [];

        if ($request->filled('hodem')) {
            $changes['hodem'] = trim($request->hodem);
        }

        if ($request->filled('ten')) {
            $changes['ten'] = trim($request->ten);
        }

        if ($request->filled('ten_hien_thi')) {
            $changes['ten_hien_thi'] = trim($request->ten_hien_thi);
        }

        if ($request->filled('email')) {
            $changes['email'] = trim($request->email);
        }
        $phone = $request->sdt_zalo_line ?? $request->phone ?? null;

        if ($request->has('sdt_zalo_line') || $request->has('phone')) {
            $normalizedPhone = !empty($phone) ? trim($phone) : null;
            $changes['dienthoai'] = $normalizedPhone;
            $changes['sdt_zalo_line'] = $normalizedPhone;
        }

        if ($request->filled('password') && strlen($request->password) >= 6 && $request->password === $request->password_confirmation) {
            $changes['password'] = Hash::make($request->password);
        }

        if ($request->has('ngaysinh')) {
            $changes['ngaysinh'] = $request->filled('ngaysinh') ? $request->ngaysinh : null;
        }

        if ($request->has('diachi')) {
            $changes['diachi'] = $request->filled('diachi') ? trim($request->diachi) : null;
        }

        if ($request->has('gioitinh') && null !== $request->gioitinh && '' !== $request->gioitinh) {
            $changes['gioitinh'] = in_array($request->gioitinh, [1, '1', 'Nam'], true) ? 1 : 0;
        }

        if ($request->filled('quoc_gia')) {
            $changes['quoc_gia'] = trim($request->quoc_gia);
        }

        if ($request->has('link_facebook')) {
            $changes['link_facebook'] = !empty($request->link_facebook) ? trim($request->link_facebook) : null;
        }

        if ($request->has('link_qr_ket_ban')) {
            $changes['link_qr_ket_ban'] = !empty($request->link_qr_ket_ban) ? trim($request->link_qr_ket_ban) : null;
        }

        if ($request->filled('avatar_base64')) {
            $avatarPath = $this->saveAvatarFromBase64($masv, $request->avatar_base64);

            if ($avatarPath) {
                $this->studentRepository->updateStudentAvatar($masv, $avatarPath);
            }
        }

        if (!empty($changes)) {
            $this->studentRepository->updateSelfProfile($masv, $changes);
        }
    }

    /**
     * Save base64 cropped avatar image to disk.
     *
     * @param string $masv
     * @param string $base64
     * @return string|null
     */
    private function saveAvatarFromBase64(string $masv, string $base64): ?string
    {
        if (empty($base64) || !str_contains($base64, 'base64,')) {
            return null;
        }

        try {
            $imgData = substr($base64, strpos($base64, ',') + 1);
            $decoded = base64_decode($imgData);

            if (false === $decoded) {
                return null;
            }

            $fileName = 'sv_avatar_' . preg_replace('/[^a-zA-Z0-9]/', '', $masv) . '_' . time() . '.png';
            $path = 'center/students/avatars/' . $fileName;
            Storage::disk('r2')->put($path, $decoded);

            return Storage::disk('r2')->url($path);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get recording page data for a class.
     *
     * @param string $masv
     * @param int $lhpId
     * @param Request $request
     *
     * @return array|null
     */
    public function getRecordingsData(string $masv, int $lhpId, Request $request): ?array
    {
        if (!$this->classroomRecordingRepository->isStudentEnrolled($masv, $lhpId)) {
            return null;
        }

        $classInfo = $this->classroomRecordingRepository->findClass($lhpId);

        if (!$classInfo) {
            return null;
        }

        $validatedFilters = $this->classroomRecordingListValidator->validate($request);
        $filters = $this->normalizeStudentClassRecordingFilters($validatedFilters);
        $overviewFilters = $this->normalizeStudentRecordingFilters($validatedFilters);
        $recordings = $this->classroomRecordingRepository
        ->paginateCompletedForStudentClass(
            $masv,
            $lhpId,
            $filters,
            CenterClassroomRecordingConstants::STUDENT_CLASS_RECORDING_LIST_PER_PAGE
        );
        $recordings->getCollection()->each(
            fn (stdClass $recording) => $this->prepareStudentRecordingViewData($recording)
        );

        return [
        'classInfo' => $classInfo,
        'recordings' => $recordings,
        'filters' => $filters,
        'platformOptions' => $this->getStudentRecordingPlatformOptions(),
        'sourceOptions' => $this->buildRecordingSelectOptions(CenterClassroomRecordingConstants::SOURCE_LABELS),
        'statCards' => [['label' => 'Bản ghi hoàn tất', 'count' => $recordings->total(), 'icon' => 'fa-film', 'type' => 'success']],
        'hvBase' => $this->studentRecordingBasePath(),
        'recordingOverviewUrl' => $this->buildStudentRecordingUrl(
            $this->studentRecordingBasePath() . '/recordings',
            $overviewFilters
        ),
        ];
    }

    /**
     * Get the student's classes with completed recordings.
     *
     * @param string $studentId
     * @param Request $request
     *
     * @return array
     */
    public function getRecordingOverviewData(string $studentId, Request $request): array
    {
        $filters = $this->normalizeStudentRecordingFilters(
            $this->classroomRecordingListValidator->validate($request)
        );
        $basePath = $this->studentRecordingBasePath();
        $classes = $this->classroomRecordingRepository
        ->paginateStudentRecordingClasses(
            $studentId,
            $filters,
            CenterClassroomRecordingConstants::STUDENT_LIST_PER_PAGE
        );
        $classes->getCollection()->each(function (stdClass $class) use ($basePath, $filters): void {
            $class->recordings_url = $this->buildStudentRecordingUrl(
                $basePath . '/recordings/' . (int)$class->center_lhp_id,
                $filters
            );
            $class->display_latest_recorded_at = $this->formatRecordingDate(
                $class->latest_recorded_at ?? null
            );
        });

        return [
        'classes' => $classes,
        'classOptions' => $this->buildRecordingSelectOptions(
            $this->classroomRecordingRepository->getStudentRecordingClassOptions($studentId)->all()
        ),
        'filters' => $filters,
        'platformOptions' => $this->getStudentRecordingPlatformOptions(),
        'sourceOptions' => $this->buildRecordingSelectOptions(CenterClassroomRecordingConstants::SOURCE_LABELS),
        'statCards' => [['label' => 'Lớp có bản ghi', 'count' => $classes->total(), 'icon' => 'fa-graduation-cap', 'type' => 'primary']],
        'hvBase' => $basePath,
        ];
    }

    /**
     * Stream or redirect an authorized student recording.
     *
     * @param bool $authenticated
     * @param string $studentId
     * @param int $recordingId
     *
     * @return SymfonyResponse
     */
    public function streamRecording(
        bool $authenticated,
        string $studentId,
        int $recordingId
    ): SymfonyResponse {
        if (!$authenticated) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return $this->classroomRecordingAccessService->openForStudent(
            $studentId,
            $recordingId
        );
    }

    /**
     * Stream or redirect an authorized student Zoom recording.
     *
     * @param bool $authenticated
     * @param string $studentId
     * @param int $sessionId
     *
     * @return SymfonyResponse
     */
    public function streamZoomRecording(
        bool $authenticated,
        string $studentId,
        int $sessionId
    ): SymfonyResponse {
        if (!$authenticated) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return $this->classroomRecordingAccessService->openZoomForStudent(
            $studentId,
            $sessionId
        );
    }

    /**
     * Get mentor data for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getMentorData(string $masv): array
    {
        $assignments = $this->studentRepository->getVisibleMentorAssignments($masv);
        $assignmentIds = $assignments->pluck('id')->map(fn ($id) => (int)$id)->all();

        if (empty($assignmentIds)) {
            return compact('assignments');
        }

        try {
            $rankedNotesSubquery = DB::table('table_center_mentor_notes')
                ->select(
                    'id',
                    'assignment_id',
                    'noi_dung',
                    'loai',
                    'created_by',
                    'created_at',
                    DB::raw('ROW_NUMBER() OVER (PARTITION BY assignment_id ORDER BY created_at DESC, id DESC) as note_rank')
                )
                ->whereIn('assignment_id', $assignmentIds)
                ->whereIn('loai', ['feedback', 'goal']);

            $allNotes = DB::query()
                ->fromSub($rankedNotesSubquery, 'ranked_notes')
                ->where('note_rank', '<=', 5)
                ->orderByDesc('created_at')
                ->get()
                ->groupBy('assignment_id');
        } catch (Throwable) {
            $allNotes = DB::table('table_center_mentor_notes as n')
                ->whereIn('n.assignment_id', $assignmentIds)
                ->whereIn('n.loai', ['feedback', 'goal'])
                ->whereRaw('(SELECT COUNT(*) FROM table_center_mentor_notes as n2 WHERE n2.assignment_id = n.assignment_id AND n2.loai IN (\'feedback\', \'goal\') AND (n2.created_at > n.created_at OR (n2.created_at = n.created_at AND n2.id >= n.id))) <= 5')
                ->orderByDesc('n.created_at')
                ->get()
                ->groupBy('assignment_id');
        }

        $unreadCounts = DB::table('table_center_mentor_messages')
            ->whereIn('assignment_id', $assignmentIds)
            ->where('sender_type', 'mentor')
            ->where('is_read', false)
            ->select('assignment_id', DB::raw('COUNT(*) as total'))
            ->groupBy('assignment_id')
            ->pluck('total', 'assignment_id');

        foreach ($assignments as $assignment) {
            $assignment->notes = ($allNotes->get($assignment->id) ?? collect())->values();
            $assignment->unread_count = (int)($unreadCounts[$assignment->id] ?? 0);
        }

        return compact('assignments');
    }

    /**
     * Send a mentor message for a student.
     *
     * @param string $masv
     * @param int $assignmentId
     * @param string $content
     *
     * @return bool
     */
    public function sendMentorMessage(string $masv, int $assignmentId, string $content): bool
    {
        $assignment = DB::table('table_center_mentor_assignment')
        ->where('id', $assignmentId)
        ->where('masv', $masv)
        ->first();

        if (!$assignment) {
            return false;
        }

        DB::table('table_center_mentor_messages')->insert([
        'assignment_id' => $assignmentId,
        'sender_type' => 'student',
        'sender_id' => $masv,
        'noi_dung' => $content,
        'is_read' => false,
        'created_at' => now(),
        ]);

        return true;
    }

    /**
     * Get wishlist data for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getYeuThichData(string $masv): array
    {
        $linkedLeadId = DB::table('table_center_leads')->where('converted_to_masv', $masv)->value('id');
        $wishlistIds = DB::table('table_center_wishlist')
        ->where(fn ($q) => $q->where('masv', $masv)->when($linkedLeadId, fn ($q) => $q->orWhere('lead_id', $linkedLeadId)))
        ->pluck('khoa_hoc_id')
        ->unique()
        ->toArray();
        $courses = !empty($wishlistIds) ? DB::table('table_center_khoa_hoc AS kh')
        ->leftJoin('table_center_khoa_hoc_program AS kp', 'kp.khoa_hoc_id', '=', 'kh.id')
        ->leftJoin('table_center_program AS p', 'kp.program_id', '=', 'p.id')
        ->whereIn('kh.id', $wishlistIds)
        ->whereNull('kh.deleted_at')
        ->select(
            'kh.*',
            'p.ten AS program_name',
            DB::raw('(SELECT ROUND(AVG(rating),1) FROM table_center_reviews WHERE khoa_hoc_id=kh.id AND is_approved=1) AS avg_rating'),
            DB::raw('(SELECT COUNT(*) FROM table_center_reviews WHERE khoa_hoc_id=kh.id AND is_approved=1) AS review_count')
        )
        ->groupBy('kh.id')
        ->orderBy('kh.id', 'desc')
        ->get() : collect();

        return compact('courses');
    }

    /**
     * Toggle one wishlist course.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return array
     */
    public function toggleWishlist(string $masv, int $khoaHocId): array
    {
        $exists = DB::table('table_center_wishlist')
        ->where('masv', $masv)
        ->where('khoa_hoc_id', $khoaHocId)
        ->first();

        if ($exists) {
            DB::table('table_center_wishlist')->where('id', $exists->id)->delete();

            return ['ok' => true, 'action' => 'removed'];
        }

        DB::table('table_center_wishlist')->insert([
        'masv' => $masv,
        'khoa_hoc_id' => $khoaHocId,
        'created_at' => now(),
        'updated_at' => now(),
        ]);

        return ['ok' => true, 'action' => 'added'];
    }

    /**
     * Submit or update a student review.
     *
     * @param string $masv
     * @param int $khoaHocId
     * @param int $rating
     * @param string $comment
     *
     * @throws AuthorizationException
     *
     * @return void
     */
    public function submitReview(string $masv, int $khoaHocId, int $rating, string $comment): void
    {
        $this->courseReviewService->submitStudentReview(
            $masv,
            $khoaHocId,
            $rating,
            $comment
        );
    }

    /**
     * Prepare student recording display data.
     *
     * @param stdClass $recording
     *
     * @return void
     */
    private function prepareStudentRecordingViewData(stdClass $recording): void
    {
        $recording->display_recorded_at = $this->formatRecordingDate(
            $recording->recorded_at ?? null
        );
        $recording->display_session = $this->formatRecordingSession($recording);
        $recording->platform_label = MeetingPlatformConstants::LABELS[
        $recording->platform ?? ''
        ] ?? MeetingPlatformConstants::LABEL_DEFAULT;
        $recording->can_seek = CenterClassroomRecordingConstants::RECORD_TYPE_CLASSROOM
            === ($recording->record_type ?? null)
            && !empty($recording->file_url)
            && in_array($recording->format ?? null, [
                CenterClassroomRecordingConstants::FORMAT_MP4,
                CenterClassroomRecordingConstants::FORMAT_WEBM,
            ], true)
            && !in_array($recording->source ?? null, [
                CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD,
                CenterClassroomRecordingConstants::SOURCE_YOUTUBE_VOD,
            ], true);
        $basePath = $this->studentRecordingBasePath();
        $recording->playback_url = CenterClassroomRecordingConstants::RECORD_TYPE_ZOOM
        === ($recording->record_type ?? null)
        ? $basePath . '/recordings/stream/zoom/' . (int)$recording->record_id
        : $basePath . '/recordings/stream/' . (int)$recording->record_id;
    }

    /**
     * Build display data for an offline student session.
     *
     * @return array
     */
    private function buildOfflineStudentSessionView(): array
    {
        return [
        'join_url' => null,
        'platform_info' => [
            'icon' => 'fa-map-marker',
            'label' => 'Trực tiếp',
        ],
        'access' => [
            'accessible' => false,
            'message' => '',
        ],
        ];
    }

    /**
     * Get the student recording base path.
     *
     * @return string
     */
    private function studentRecordingBasePath(): string
    {
        return config('app.is_center') ? '/hoc-vien' : '/sv/center';
    }

    /**
     * Normalize filters allowed on the student recording overview.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeStudentRecordingFilters(array $filters): array
    {
        $platform = $filters['platform'] ?? null;

        return [
        'class' => !empty($filters['class']) ? (int)$filters['class'] : null,
        'platform' => in_array(
            $platform,
            CenterClassroomRecordingConstants::STUDENT_RECORDING_PLATFORMS,
            true
        ) ? $platform : null,
        'date_from' => $filters['date_from'] ?? null,
        'date_to' => $filters['date_to'] ?? null,
        'keyword' => trim((string)($filters['keyword'] ?? '')) ?: null,
        'status' => CenterClassroomRecordingConstants::STATUS_DONE,
        ];
    }

    /**
     * Normalize filters allowed on a student class recording list.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeStudentClassRecordingFilters(array $filters): array
    {
        return [
        'date_from' => $filters['date_from'] ?? null,
        'date_to' => $filters['date_to'] ?? null,
        'status' => CenterClassroomRecordingConstants::STATUS_DONE,
        ];
    }

    /**
     * Get platform labels available to student recording filters.
     *
     * @return array
     */
    private function getStudentRecordingPlatformOptions(): array
    {
        return $this->buildRecordingSelectOptions(array_intersect_key(
            MeetingPlatformConstants::LABELS,
            array_flip(CenterClassroomRecordingConstants::STUDENT_RECORDING_PLATFORMS)
        ));
    }

    /**
     * Prepare recording filter options for the shared select.
     *
     * @param array $labels
     *
     * @return array
     */
    private function buildRecordingSelectOptions(array $labels): array
    {
        $options = [];

        foreach ($labels as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Build a student recording URL with applicable filters.
     *
     * @param string $baseUrl
     * @param array $filters
     *
     * @return string
     */
    private function buildStudentRecordingUrl(string $baseUrl, array $filters): string
    {
        unset($filters['status']);
        $query = array_filter(
            $filters,
            static fn (mixed $value): bool => null !== $value && '' !== $value
        );

        return empty($query) ? $baseUrl : $baseUrl . '?' . http_build_query($query);
    }

    /**
     * Format a recording date.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatRecordingDate(?string $date): string
    {
        if (!$date) {
            return '—';
        }

        try {
            return Carbon::parse($date)->format('d/m/Y H:i');
        } catch (Throwable) {
            return '—';
        }
    }

    /**
     * Format a recording session.
     *
     * @param stdClass $recording
     *
     * @return string
     */
    private function formatRecordingSession(stdClass $recording): string
    {
        if (empty($recording->session_date)) {
            return !empty($recording->session_id) ? '#' . $recording->session_id : '—';
        }

        try {
            $date = Carbon::parse($recording->session_date)->format('d/m/Y');
        } catch (Throwable) {
            return !empty($recording->session_id) ? '#' . $recording->session_id : '—';
        }

        $start = $recording->session_start ? substr((string)$recording->session_start, 0, 5) : null;
        $end = $recording->session_end ? substr((string)$recording->session_end, 0, 5) : null;
        $time = $start && $end ? " {$start}–{$end}" : '';

        return "{$date}{$time}";
    }

    /**
     * Prepare one attendance session for display.
     *
     * @param stdClass $session
     *
     * @return stdClass
     */
    private function buildAttendanceSessionView(stdClass $session): stdClass
    {
        $viewByStatus = [
            'present' => ['status-present', 'fa-check-circle', 'Có mặt'],
            'absent' => ['status-absent', 'fa-times-circle', 'Vắng mặt'],
            'late' => ['status-late', 'fa-exclamation-triangle', 'Đi trễ'],
            'excused' => ['status-excused', 'fa-envelope-open', 'Vắng có phép'],
        ];
        [$session->status_badge_class, $session->status_icon, $session->status_label] = $viewByStatus[$session->trang_thai]
            ?? ['status-unknown', 'fa-minus-circle', 'Chưa ghi nhận'];
        $session->ngay_hien_thi = Carbon::parse($session->ngay)->format('d/m/Y');

        if (!empty($session->gio_bat_dau) && !empty($session->gio_ket_thuc)) {
            $session->ngay_hien_thi .= ' · ' . substr((string)$session->gio_bat_dau, 0, 5)
                . '–' . substr((string)$session->gio_ket_thuc, 0, 5);
        }

        return $session;
    }

    /**
     * Get attendance rate text color.
     *
     * @param int|null $attendanceRate
     *
     * @return string
     */
    private function getAttendanceRateColor(?int $attendanceRate): string
    {
        if (null === $attendanceRate) {
            return '#64748b';
        }

        if ($attendanceRate >= 80) {
            return '#10b981';
        }

        return $attendanceRate >= 60 ? '#f59e0b' : '#ef4444';
    }

    /**
     * Get attendance rate progress class.
     *
     * @param int|null $attendanceRate
     *
     * @return string
     */
    private function getAttendanceRateClass(?int $attendanceRate): string
    {
        if (null !== $attendanceRate && $attendanceRate >= 80) {
            return 'att-good';
        }

        if (null !== $attendanceRate && $attendanceRate >= 60) {
            return 'att-warn';
        }

        return 'att-bad';
    }
}

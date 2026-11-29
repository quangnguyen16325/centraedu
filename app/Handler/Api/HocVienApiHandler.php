<?php

namespace App\Handler\Api;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\HocVienLearningContentConstants;
use App\Handler\Center\HocVien\HocVienDashboardHandler;
use App\Handler\Center\HocVien\HocVienKhoaHocHandler;
use App\Handler\Center\LopHoc\SinhVienLopHocHandler;
use App\Repository\Center\CenterCertificateRepository;
use App\Repository\Api\HocVienApiExtraRepository;
use App\Repository\Api\HocVienLearningContentApiRepository;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterStudentRepository;
use App\Services\Api\HocVienAssetService;
use App\Services\Api\MobileClassSessionService;
use App\Services\Center\CenterClassroomWorkspaceService;
use App\Services\Center\CenterClassStatusHelper;
use App\Services\Center\CourseEnrollmentSyncService;
use App\Services\Center\CourseReviewService;
use App\Services\Center\QrCheckinTokenService;
use App\Services\Center\StudentCurriculumService;
use App\Services\Center\StudentLearningAccessService;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HocVienApiHandler
{
    public function __construct(
        private readonly HocVienDashboardHandler $dashboardHandler,
        private readonly HocVienKhoaHocHandler $khoaHocHandler,
        private readonly SinhVienLopHocHandler $sinhVienLopHocHandler,
        private readonly CenterCertificateRepository $certificateRepository,
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassroomWorkspaceRepository $classroomWorkspaceRepository,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly CenterStudentRepository $studentRepository,
        private readonly HocVienAssetService $assetService,
        private readonly CenterClassroomWorkspaceService $classroomWorkspaceService,
        private readonly CenterClassStatusHelper $classStatusHelper,
        private readonly CourseEnrollmentSyncService $courseEnrollmentSyncService,
        private readonly CourseReviewService $courseReviewService,
        private readonly StudentCurriculumService $curriculumService,
        private readonly StudentLearningAccessService $learningAccessService,
        private readonly HocVienLearningContentApiRepository $learningContentRepository,
        private readonly MobileClassSessionService $mobileSessionService,
        private readonly ?HocVienApiExtraRepository $extraRepository = null
    ) {
    }

    /**
     * Mark one notification as read for a student.
     *
     * @param string $masv
     * @param int $notificationId
     *
     * @return bool
     */
    public function markNotificationRead(string $masv, int $notificationId): bool
    {
        return $this->resolveExtraRepository()->markNotificationRead($notificationId, $masv) > 0;
    }

    /**
     * Toggle a course in the student's wishlist.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return array
     */
    public function toggleWishlist(string $masv, int $khoaHocId): array
    {
        $repository = $this->resolveExtraRepository();
        $exists = $repository->findWishlistItem($masv, $khoaHocId);

        if ($exists) {
            $repository->deleteWishlistItem((int)$exists->id);

            return ['wishlisted' => false, 'message' => 'Đã bỏ yêu thích'];
        }

        $repository->insertWishlistItem($masv, $khoaHocId);

        return ['wishlisted' => true, 'message' => 'Đã thêm yêu thích'];
    }

    /**
     * Get the student's wishlisted courses.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getWishlist(string $masv): array
    {
        $items = $this->resolveExtraRepository()->getWishlistCourses($masv);

        return [
            'items' => $items->map(fn ($kh) => [
                'id' => $kh->id,
                'name' => $kh->ten,
                'thumbnail' => $kh->thumbnail,
                'price' => (float)($kh->hoc_phi ?? 0),
                'rating' => (float)($kh->rating ?? 0),
                'short_desc' => $kh->mo_ta_ngan,
            ])->values(),
        ];
    }

    /**
     * Update student profile attributes.
     *
     * @param string $masv
     * @param array $input
     * @param bool $hasGender
     *
     * @return void
     */
    public function updateProfile(string $masv, array $input, bool $hasGender = false): void
    {
        $update = array_filter([
            'dienthoai' => $input['phone'] ?? null,
            'ngaysinh' => $input['ngaysinh'] ?? null,
            'diachi' => $input['diachi'] ?? null,
        ], fn ($value) => null !== $value);

        if ($hasGender) {
            $genderStr = $input['gioitinh'] ?? null;
            $genderVal = null;

            if ('nam' === $genderStr) {
                $genderVal = 0;
            } elseif ('nu' === $genderStr) {
                $genderVal = 1;
            } elseif ('khac' === $genderStr) {
                $genderVal = 2;
            }

            $update['gioitinh'] = $genderVal;
        }

        if (!empty($input['name'])) {
            $parts = explode(' ', (string)$input['name']);
            $update['ten'] = array_pop($parts);
            $update['hodem'] = implode(' ', $parts);
        }

        if (!empty($update)) {
            $this->resolveExtraRepository()->updateStudentRecord($masv, $update);
        }
    }

    /**
     * Verify current password and update the student's password hash.
     *
     * @param object $user
     * @param string $currentPassword
     * @param string $newPassword
     *
     * @return bool
     */
    public function changePassword(object $user, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, (string)$user->password)) {
            return false;
        }

        $this->resolveExtraRepository()->updateStudentRecord((string)$user->masv, [
            'password' => Hash::make($newPassword),
        ]);

        return true;
    }

    /**
     * Build the student's overall learning progress overview.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getLearningProgress(string $masv): array
    {
        $repository = $this->resolveExtraRepository();
        $enrollments = $repository->getActiveEnrollments($masv);
        $classIds = $enrollments->pluck('class_id')->toArray();

        $totalLessons = $repository->countLessonsByClasses($classIds);
        $completedLessons = $repository->countCompletedLessons($masv, $classIds);
        $totalHomework = $repository->countHomeworkByClasses($classIds);
        $submittedHomework = $repository->countSubmittedHomework($masv);
        $quizAttempts = $repository->countQuizAttempts($masv);
        $avgGrade = $enrollments->whereNotNull('diem_cuoi_ky')->avg('diem_cuoi_ky');
        $attendanceData = $repository->getAttendanceAggregate($masv, $classIds);

        $attendanceRate = 0;

        if ($attendanceData && $attendanceData->total > 0) {
            $attendanceRate = round(($attendanceData->present / $attendanceData->total) * 100, 1);
        }

        return [
            'overview' => [
                'total_classes' => $enrollments->count(),
                'total_lessons' => $totalLessons,
                'completed_lessons' => $completedLessons,
                'lesson_progress' => $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 1) : 0,
                'total_homework' => $totalHomework,
                'submitted_homework' => $submittedHomework,
                'quiz_attempts' => $quizAttempts,
                'avg_grade' => $avgGrade ? round($avgGrade, 1) : null,
                'attendance_rate' => $attendanceRate,
            ],
            'classes' => $enrollments->map(fn ($enrollment) => [
                'class_id' => $enrollment->class_id,
                'class_name' => $enrollment->ten_lop,
                'course_name' => $enrollment->ten_khoa_hoc,
                'grade' => $enrollment->diem_cuoi_ky,
            ])->values(),
        ];
    }

    /**
     * Get the grade leaderboard for a class if the student is enrolled.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return array|null
     */
    public function getClassLeaderboard(string $masv, int $classId): ?array
    {
        $repository = $this->resolveExtraRepository();

        if (!$repository->isActivelyEnrolledInClass($classId, $masv)) {
            return null;
        }

        $students = $repository->getClassGradeLeaderboard($classId, 20);
        $myRank = null;
        $myGrade = null;

        foreach ($students as $index => $student) {
            if ($student->masv === $masv) {
                $myRank = $index + 1;
                $myGrade = $student->diem_cuoi_ky;

                break;
            }
        }

        return [
            'my_rank' => $myRank,
            'my_grade' => $myGrade,
            'leaderboard' => $students->map(fn ($student, $index) => [
                'rank' => $index + 1,
                'masv' => $student->masv,
                'name' => trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')),
                'avatar' => $student->avatar_url,
                'grade' => (float)$student->diem_cuoi_ky,
                'is_me' => $student->masv === $masv,
            ])->values(),
        ];
    }

    /**
     * Get attendance history and status breakdown for a student in a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return array
     */
    public function getAttendanceHistory(string $masv, int $classId): array
    {
        $records = $this->resolveExtraRepository()->getAttendanceHistory($masv, $classId);

        return [
            'summary' => [
                'present' => $records->where('trang_thai', 'present')->count(),
                'absent' => $records->where('trang_thai', 'absent')->count(),
                'late' => $records->where('trang_thai', 'late')->count(),
                'excused' => $records->where('trang_thai', 'excused')->count(),
                'total' => $records->count(),
            ],
            'records' => $records->map(fn ($record) => [
                'date' => $record->ngay,
                'status' => $record->trang_thai,
                'note' => $record->ghi_chu,
            ])->values(),
        ];
    }

    /**
     * Get final grades across all enrolled classes for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getFinalGrades(string $masv): array
    {
        $grades = $this->resolveExtraRepository()->getFinalGrades($masv);

        return [
            'grades' => $grades->map(fn ($grade) => [
                'class_id' => $grade->id,
                'class_name' => $grade->ten_lop,
                'course_name' => $grade->ten_khoa_hoc,
                'final_grade' => $grade->diem_cuoi_ky,
                'status' => 0 === (int)$grade->trang_thai ? 'active' : 'completed',
                'note' => $grade->ghi_chu,
            ])->values(),
        ];
    }

    /**
     * Submit or update daily session feedback for a class.
     *
     * @param string $masv
     * @param int $classId
     * @param int $rating
     * @param array $tags
     * @param string|null $comment
     *
     * @return void
     */
    public function submitSessionFeedback(
        string $masv,
        int $classId,
        int $rating,
        array $tags,
        ?string $comment
    ): void {
        $this->resolveExtraRepository()->upsertSessionFeedback(
            $masv,
            $classId,
            now()->toDateString(),
            $rating,
            $tags,
            $comment
        );
    }

    /**
     * Verify enrollment and QR token, then record attendance for today.
     *
     * @param string $masv
     * @param int $classId
     * @param string $qrToken
     *
     * @return array
     */
    public function qrCheckin(string $masv, int $classId, string $qrToken): array
    {
        $isEnrolled = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->exists();

        if (!$isEnrolled) {
            return ['ok' => false, 'status' => 403, 'message' => 'Bạn không thuộc lớp học này'];
        }

        if (!QrCheckinTokenService::verify($classId, $qrToken)) {
            return ['ok' => false, 'status' => 422, 'message' => 'Mã QR điểm danh không hợp lệ hoặc đã hết hạn'];
        }

        $today = now()->toDateString();
        $existing = DB::table('table_center_diemdanh')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where('ngay', $today)
            ->first();

        if ($existing) {
            return ['ok' => false, 'status' => 422, 'message' => 'Bạn đã điểm danh hôm nay rồi'];
        }

        DB::table('table_center_diemdanh')->insert([
            'masv' => $masv,
            'center_lhp_id' => $classId,
            'ngay' => $today,
            'trang_thai' => 'present',
            'ghi_chu' => 'QR check-in verified',
            'created_at' => now(),
        ]);

        return ['ok' => true, 'status' => 200, 'message' => 'Điểm danh thành công'];
    }

    /**
     * @param string $masv
     *
     * @return array
     */
    public function getDashboard(string $masv): array
    {
        $data = $this->dashboardHandler->getDashboardData($masv, '');
        $sv = $this->studentRepository->findStudentByMasv($masv);
        $studentName = $sv ? trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')) : 'Học viên';

        $lessonsTotal = $data['totalLessonsAll'] ?? 0;
        $lessonsCompleted = $data['completedLessons'] ?? 0;
        $pendingHwCount = isset($data['pendingHomework']) ? $data['pendingHomework']->count() : 0;

        $enrolledClasses = $data['currentCourses']->map(fn ($c) => [
            'id' => $c->id,
            'class_id' => $c->center_lhp_id ?? $c->class_id ?? (property_exists($c, 'khoa_hoc_id') && null !== $c->khoa_hoc_id ? null : $c->id),
            'course_id' => $c->khoa_hoc_id ?? (isset($c->khoa_hoc_id_val) ? $c->khoa_hoc_id_val : (isset($c->center_lhp_id) || isset($c->class_id) ? $c->id : null)),
            'name' => $c->ten_khoa_hoc ?? $c->ten_lop ?? $c->ten ?? 'Khóa học',
            'course_name' => $c->ten_khoa_hoc ?? null,
            'program_name' => $c->ten_chuong_trinh ?? null,
            'teacher' => $c->ten_gv ?? null,
            'progress' => (float)$c->progress,
            'total_lessons' => $c->total_lessons ?? 0,
            'done_lessons' => $c->done_lessons ?? 0,
            'thumbnail' => $this->resolveMediaUrl($c->thumbnail ?? $c->kh_thumbnail ?? null),
            'thumbnail_url' => $this->resolveMediaUrl($c->thumbnail ?? $c->kh_thumbnail ?? null),
        ])->values();

        $continueLearning = null;

        if (!empty($data['continueLesson'])) {
            $cl = $data['continueLesson'];
            $targetClassId = (int)($cl->class_id ?? $cl->center_lhp_id ?? $cl->lhp_id ?? 0);
            $targetCourseId = isset($cl->khoa_hoc_id) ? (int)$cl->khoa_hoc_id : (isset($cl->course_id) ? (int)$cl->course_id : null);
            $targetClassName = $cl->class_name ?? $cl->course_title ?? $cl->ten_lop ?? '';

            $isEnrolled = $enrolledClasses->contains(function ($c) use ($targetClassId, $targetCourseId, $targetClassName) {
                if ($targetClassId > 0 && ((isset($c['class_id']) && (int)$c['class_id'] === $targetClassId) || (int)$c['id'] === $targetClassId)) {
                    return true;
                }

                if (null !== $targetCourseId && $targetCourseId > 0 && isset($c['course_id']) && (int)$c['course_id'] === $targetCourseId) {
                    return true;
                }

                if (!empty($targetClassName) && !empty($c['name']) && $c['name'] === $targetClassName) {
                    return true;
                }

                return false;
            });

            if ($isEnrolled) {
                $continueLearning = [
                    'class_id' => $targetClassId,
                    'course_id' => $targetCourseId,
                    'class_name' => $targetClassName,
                    'lesson_title' => $cl->ten ?? $cl->title ?? $cl->lesson_title ?? '',
                    'progress' => isset($cl->progress_percent) ? (float)($cl->progress_percent / 100) : (isset($cl->progress) ? (float)$cl->progress : 0.0),
                ];
            }
        }

        return [
            'student_name' => $studentName,
            'streak' => [
                'current_streak' => $data['streakDays'] ?? 0,
                'checked_in_today' => false,
                'total_xp' => ($data['streakDays'] ?? 0) * 10,
            ],
            'progress' => [
                'lessons_completed' => $lessonsCompleted,
                'lessons_total' => $lessonsTotal,
                'assignments_completed' => 0,
                'assignments_total' => $pendingHwCount,
                'avg_score' => 0.0,
                'attendance_percent' => 100.0,
            ],
            'enrolled_classes' => $enrolledClasses,
            'continue_learning' => $continueLearning,

            'stats' => [
                'total_courses' => $data['totalCourses'],
                'upcoming_sessions' => $data['upcomingSessions'],
                'pending_quizzes' => $data['pendingQuizzes'],
                'total_certs' => $data['totalCerts'],
                'completed_lessons' => $data['completedLessons'],
                'streak_days' => $data['streakDays'],
            ],
            'upcoming_sessions' => $data['upcomingDetails']->map(fn ($s) => array_merge([
                'id' => $s->id,
                'class_name' => $s->ten_lop,
                'date' => $s->ngay_hoc,
                'start_time' => $s->gio_bat_dau ?? null,
                'end_time' => $s->gio_ket_thuc ?? null,
                'room_type' => $s->room_type ?? 'link',
                'meeting_url' => ($s->meeting_url ?? null) ? route('center.meet', ['sessionId' => $s->id], false) : null,
            ], $this->sinhVienLopHocHandler->getMobileSessionAccess($s)))->values(),
            'continue_lesson' => $data['continueLesson'] ? [
                'id' => $data['continueLesson']->id,
                'title' => $data['continueLesson']->ten ?? $data['continueLesson']->title ?? null,
            ] : null,
            'current_courses' => $enrolledClasses,
            'pending_homework' => $data['pendingHomework']->map(fn ($h) => [
                'id' => $h->id,
                'title' => $h->tieu_de ?? $h->ten ?? null,
                'class_name' => $h->ten_lop,
                'deadline' => $h->han_nop,
            ])->values(),
        ];
    }

    /**
     * @param string $masv
     *
     * @return array
     */
    public function getKhoaHocList(string $masv): array
    {
        $data = $this->khoaHocHandler->getDanhSachKhoaHoc($masv, '');

        $courses = $data['courses']->map(function ($kh) {
            $firstClass = $kh->enrolled_classes->first();
            $thumbnailUrl = $this->resolveCourseThumbnail($kh, $kh->programs ?? null);

            return [
                'id' => $kh->id,
                'name' => $kh->ten,
                'thumbnail' => $thumbnailUrl,
                'thumbnail_url' => $thumbnailUrl,
                'description' => $kh->mo_ta ?? null,
                'progress' => $kh->progress,
                'total_lessons' => $kh->total_lessons,
                'done_lessons' => $kh->done_lessons,
                'class_count' => $kh->my_class_count,
                'learning_status' => $kh->my_class_count > 0 ? CenterClassAssignmentConstants::LEARNING_STATUS_ACTIVE : CenterClassAssignmentConstants::LEARNING_STATUS_NO_ACTIVE_CLASS,
                'has_pending_assignment' => (bool)$kh->has_pending_assignment,
                'avg_rating' => (float)($kh->avg_rating ?? 0),
                'hoc_phi' => $kh->hoc_phi ?? 0,
                'ten_lop' => $firstClass->ten_lop ?? null,
                'giang_vien' => $firstClass->ten_gv ?? null,
                'ngay_khai_giang' => $firstClass->ngay_bat_dau ?? null,
                'ngay_ket_thuc' => $firstClass->ngay_ket_thuc ?? null,
                'thoi_gian_toi_buoi_hoc' => $firstClass->next_session_time ?? null,
            ];
        })->values();

        $orphanCourses = $data['orphanClasses']->map(function ($c) {
            $thumbnailUrl = $this->resolveMediaUrl($c->thumbnail ?? null);

            return [
                'id' => $c->id,
                'name' => $c->ten_chuong_trinh ?? $c->ten_lop,
                'thumbnail' => $thumbnailUrl,
                'thumbnail_url' => $thumbnailUrl,
                'description' => null,
                'progress' => $c->progress ?? 0,
                'total_lessons' => $c->lesson_count ?? 0,
                'done_lessons' => $c->done_lessons ?? 0,
                'class_count' => 1,
                'learning_status' => CenterClassAssignmentConstants::LEARNING_STATUS_ACTIVE,
                'has_pending_assignment' => false,
                'avg_rating' => 0,
                'hoc_phi' => 0,
                'ten_lop' => $c->ten_lop ?? null,
                'giang_vien' => $c->ten_gv ?? null,
                'ngay_khai_giang' => $c->ngay_bat_dau ?? null,
                'ngay_ket_thuc' => $c->ngay_ket_thuc ?? null,
                'thoi_gian_toi_buoi_hoc' => $c->next_session_time ?? null,
            ];
        })->values();

        return ['courses' => $courses->concat($orphanCourses)];
    }

    /**
     * Return course details and per-class curriculum and schedule counts.
     *
     * @param int $id
     * @param string $masv
     *
     * @return array|null
     */
    public function getKhoaHocDetail(int $id, string $masv): ?array
    {
        $data = $this->khoaHocHandler->getChiTietKhoaHoc($id, $masv, '');

        if (!$data) {
            return null;
        }

        $visibleClasses = $data['classes']->filter(fn ($class): bool => (bool)($class->is_enrolled ?? false));
        $sessionCounts = $this->mobileSessionService->counts($visibleClasses->pluck('id')->all(), null, $visibleClasses->pluck('curriculum_session_count', 'id')->all());
        $course = $data['course'];
        $thumbnailUrl = $this->resolveCourseThumbnail($course, $data['programs'] ?? null);
        $videoIntroUrl = $this->resolveCourseVideoIntro($course, $data['programs'] ?? null);
        $canReview = (bool)($data['canReview'] ?? false);

        return [
            'course' => [
                'id' => $course->id,
                'name' => $course->ten,
                'thumbnail' => $thumbnailUrl,
                'thumbnail_url' => $thumbnailUrl,
                'video_intro' => $videoIntroUrl,
                'video_intro_url' => $videoIntroUrl,
                'video_url' => $videoIntroUrl,
                'preview_video' => $videoIntroUrl,
                'description' => $course->mo_ta ?? null,
                'short_desc' => $course->mo_ta_ngan ?? null,
                'hoc_phi' => $course->hoc_phi ?? 0,
                'total_classes' => $course->total_classes,
                'my_classes' => $course->my_classes,
                'class_count' => $course->my_classes,
                'learning_status' => $course->my_classes > 0 ? CenterClassAssignmentConstants::LEARNING_STATUS_ACTIVE : CenterClassAssignmentConstants::LEARNING_STATUS_NO_ACTIVE_CLASS,
                'has_pending_assignment' => (bool)($data['hasPendingAssignment'] ?? false),
                'total_lessons' => $course->total_lessons,
                'total_sessions' => $course->total_sessions,
                'curriculum_session_count' => array_sum(array_column($sessionCounts, 'curriculum_session_count')),
                'scheduled_session_count' => array_sum(array_column($sessionCounts, 'scheduled_session_count')),
                'session_count_scope' => 'enrolled_classes',
                'total_students' => $course->total_students,
            ],
            'programs' => $data['programs']->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->ten,
                'thumbnail' => $this->resolveMediaUrl($p->thumbnail ?? null),
                'video_intro_url' => $this->resolveMediaUrl($p->video_intro_url ?? null),
            ])->values(),
            'classes' => $data['classes']
                ->filter(fn ($c) => (bool)($c->is_enrolled ?? false))
                ->map(fn ($c) => [
                    'id' => $c->id,
                    'name' => $c->ten_lop ?? null,
                    'program' => $c->ten_chuong_trinh ?? null,
                    'teacher' => $c->ten_gv ?? null,
                    'teacher_email' => $c->teacher_email ?? null,
                    'lesson_count' => $c->lesson_count,
                    'session_count' => $c->session_count,
                    'curriculum_session_count' => $sessionCounts[$c->id]['curriculum_session_count'],
                    'scheduled_session_count' => $sessionCounts[$c->id]['scheduled_session_count'],
                    'student_count' => $c->sv_count,
                    'progress' => $c->progress,
                    'is_enrolled' => (bool)($c->is_enrolled ?? false),
                    'ngay_khai_giang' => $c->ngay_bat_dau ?? null,
                    'ngay_ket_thuc' => $c->ngay_ket_thuc ?? null,
                    'thoi_gian_toi_buoi_hoc' => $c->next_session_time ?? null,
                    'is_live' => (bool)($c->is_live_now ?? false),
                    'thumbnail' => $this->resolveMediaUrl($c->thumbnail ?? null),
                    'thumbnail_url' => $this->resolveMediaUrl($c->thumbnail ?? null),
                ])->values(),
            'reviews' => [
                'avg_rating' => $data['avgRating'],
                'rating_counts' => $data['ratingCounts'],
                'items' => $data['reviews']->take(10)->map(fn ($r) => [
                    'id' => $r->id,
                    'reviewer' => $r->reviewer_name ?? null,
                    'rating' => $r->rating,
                    'comment' => $r->comment ?? $r->noi_dung ?? null,
                    'date' => $r->created_at,
                ])->values(),
            ],
            'my_review' => $data['myReview'] ? [
                'id' => $data['myReview']->id,
                'rating' => $data['myReview']->rating,
                'comment' => $data['myReview']->comment ?? $data['myReview']->noi_dung ?? null,
            ] : null,
            'can_review' => $canReview,
            'is_wishlisted' => $data['isWishlisted'],
        ];
    }

    /**
     * Submit a course review for an eligible student.
     *
     * @param string $studentCode
     * @param int $courseId
     * @param int $rating
     * @param string|null $comment
     *
     * @throws AuthorizationException
     *
     * @return void
     */
    public function submitCourseReview(
        string $studentCode,
        int $courseId,
        int $rating,
        ?string $comment
    ): void {
        $this->courseReviewService->submitStudentReview(
            $studentCode,
            $courseId,
            $rating,
            $comment
        );
    }

    /**
     * Return accessible classes with separate curriculum and schedule counts.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getLopHocList(string $masv): array
    {
        $data = $this->khoaHocHandler->getDanhSachLopHoc($masv);

        $sessionCounts = $this->mobileSessionService->counts($data['classes']->pluck('id')->all(), null, $data['classes']->pluck('curriculum_session_count', 'id')->all());
        $classes = $data['classes']->map(fn ($c) => [
            'id' => $c->id,
            'course_id' => $c->khoa_hoc_id_val ?? $c->khoa_hoc_id ?? null,
            'name' => $c->ten_lop,
            'course_name' => $c->ten_khoa_hoc ?? null,
            'program' => $c->ten_chuong_trinh ?? null,
            'teacher' => $c->ten_gv ?? null,
            'lesson_count' => $c->lesson_count,
            'session_count' => $c->session_count,
            'curriculum_session_count' => $sessionCounts[$c->id]['curriculum_session_count'],
            'scheduled_session_count' => $sessionCounts[$c->id]['scheduled_session_count'],
            'student_count' => $c->sv_count,
            'progress' => $c->progress,
        ])->values();

        return ['classes' => $classes];
    }

    /**
     * Get class detail overview for student.
     *
     * @param int $classId
     * @param string $studentCode
     *
     * @return array|null
     */
    public function getClassDetail(int $classId, string $studentCode): ?array
    {
        $enrolledClassIds = $this->courseEnrollmentSyncService->syncStudentCourseAccess($studentCode);

        if (!in_array($classId, $enrolledClassIds, true)) {
            return null;
        }

        $lhp = $this->classRepository->getClassDetail($classId);

        if (!$lhp) {
            return null;
        }

        $programs = $this->sinhVienLopHocHandler->getProgramsForClass($lhp);
        $sessions = $this->getVisibleClassSessions($classId, $lhp);
        $curriculum = $this->curriculumService->getCurriculum($classId);
        $progress = $this->curriculumService->getProgressSummary(
            $this->curriculumService->flattenLessons($curriculum),
            $studentCode,
            $classId
        );
        $sessionCounts = $this->mobileSessionService->counts([$classId], [$classId => $curriculum])[$classId];
        $sessionMaterials = $this->classroomWorkspaceRepository->getMaterialsForClass($classId);
        $materialsBySession = $sessionMaterials->groupBy('online_session_id');

        $sessionItems = $sessions->map(function ($session) use ($lhp, $materialsBySession) {
            $sessionMats = $materialsBySession->get((int)$session->id, collect());
            $joinMetadata = $this->sinhVienLopHocHandler->getMobileSessionAccess($session);

            return array_merge([
                'id' => $session->id,
                'kind' => 'scheduled_session',
                'session_key' => 'session-' . $session->id,
                'date' => $session->ngay_hoc ?? $session->ngay ?? null,
                'start_time' => $session->gio_bat_dau ?? null,
                'end_time' => $session->gio_ket_thuc ?? null,
                'note' => $session->ghi_chu ?? null,
                'status' => $session->trang_thai ?? null,
                'meeting_url' => $session->meeting_url ?? $session->google_meet_link ?? null,
                'room_type' => $lhp->room_type ?? 'other',
                'is_live' => $this->checkIsLive($session),
                'materials' => $this->mapSessionMaterials($sessionMats),
            ], $joinMetadata);
        })->values();

        $totalLessons = (int)($progress['total'] ?? 0);
        $completedLessons = (int)($progress['done'] ?? 0);
        $progressPercent = (int)($progress['percent'] ?? 0);

        return [
            'class' => [
                'id' => $lhp->id,
                'course_id' => isset($lhp->khoa_hoc_id) ? (int)$lhp->khoa_hoc_id : null,
                'name' => $lhp->ten_lop,
                'description' => $lhp->mo_ta ?? $lhp->course_description ?? null,
                'thumbnail_url' => $this->resolveCourseThumbnail($lhp, $programs),
                'start_date' => $lhp->ngay_bat_dau ?? null,
                'end_date' => $lhp->ngay_ket_thuc ?? null,
                'status' => $lhp->trang_thai ?? null,
                'lesson_count' => $totalLessons,
                'session_count' => $sessionItems->count(),
                'curriculum_session_count' => $sessionCounts['curriculum_session_count'],
                'scheduled_session_count' => $sessionCounts['scheduled_session_count'],
                'progress_percent' => $progressPercent,
                'teacher_id' => isset($lhp->id_gv) ? (int)$lhp->id_gv : null,
                'teacher' => $lhp->ten_gv ?? null,
                'teacher_email' => $lhp->teacher_email ?? null,
                'teacher_avatar_url' => $this->resolveMediaUrl($lhp->teacher_avatar_url ?? null),
                'program' => $programs->pluck('ten')->filter()->implode(', ') ?: null,
                'programs' => $programs->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->ten,
                    'session_count' => $p->session_count ?? 0,
                ])->values(),
            ],
            'sessions' => $sessionItems,
            'total_lessons' => $totalLessons,
            'total_sessions' => $sessionItems->count(),
            'curriculum_session_count' => $sessionCounts['curriculum_session_count'],
            'scheduled_session_count' => $sessionCounts['scheduled_session_count'],
            'completed_lessons' => $completedLessons,
            'progress_percent' => $progressPercent,
        ];
    }

    /**
     * Download an authorized session material for a mobile student.
     *
     * @param Request $request
     * @param int $sessionId
     * @param int $materialId
     *
     * @return StreamedResponse|RedirectResponse|JsonResponse
     */
    public function downloadSessionMaterial(
        Request $request,
        int $sessionId,
        int $materialId
    ): StreamedResponse|RedirectResponse|JsonResponse {
        $studentCode = $request->user()?->masv;

        if (!$studentCode) {
            return response()->json([
                'success' => false,
                'message' => 'Endpoint này chỉ dành cho học viên.',
            ], 403);
        }

        try {
            $download = $this->classroomWorkspaceService->downloadMaterial(
                $sessionId,
                $materialId,
                [
                    'role' => CenterClassroomWorkspaceConstants::ROLE_STUDENT,
                    'key' => $studentCode,
                ]
            );
        } catch (AuthorizationException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 403);
        }

        if ($download instanceof StreamedResponse) {
            return $download;
        }

        if (!empty($download['redirect'])) {
            return redirect()->away($download['redirect']);
        }

        return response()->json([
            'success' => false,
            'message' => $download['message'] ?? 'Không thể tải tài liệu.',
        ], 404);
    }

    /**
     * Write completion for callers using the legacy unscoped endpoint.
     *
     * @param string $studentCode
     * @param int $lessonId
     *
     * @return void
     */
    public function markLegacyLessonCompleted(string $studentCode, int $lessonId): void
    {
        $this->learningContentRepository->markLegacyLessonCompleted($studentCode, $lessonId);
    }

    /**
     * Return a native-ready class learning payload.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return array|null
     */
    public function getVaoHoc(int $classId, string $masv): ?array
    {
        if (!$this->learningContentRepository->isStudentEnrolled($masv, $classId)) {
            return null;
        }

        $data = $this->khoaHocHandler->getVaoHocData($classId, $masv, '');

        if (isset($data['redirect'])) {
            return null;
        }

        $sessionCounts = $this->mobileSessionService->counts([$classId], [$classId => $data['curriculum']])[$classId];
        $lhp = $data['lhp'];
        $progressIds = $data['progressIds'];

        $sessions = $this->sinhVienLopHocHandler->getSessions($classId);
        $programs = $this->sinhVienLopHocHandler->getProgramsForClass($lhp);
        $publicMaterials = $this->sinhVienLopHocHandler->getTaiLieuForPrograms($programs->pluck('id')->all());
        $classSubjectMaterials = $this->curriculumService->getClassSubjectMaterials($classId);
        $sessionMaterials = $this->classroomWorkspaceRepository->getMaterialsForClass($classId);
        $materialsBySession = $sessionMaterials->groupBy('online_session_id');
        $curriculum = collect($data['curriculum'])->map(fn ($chapter) => [
            'id' => $chapter->id,
            'title' => $chapter->title,
            'chapter_key' => $this->assetService->chapterKey($classId, $chapter),
            'kind' => 'curriculum_chapter',
            'sort_order' => (int)($chapter->sort_order ?? 0),
            'lessons' => collect($chapter->lessons)
                ->map(fn ($lesson) => $this->mapCurriculumItem($classId, $chapter, $lesson, $progressIds))
                ->values(),
        ])->values();
        $learningRules = $this->learningAccessService->rules($lhp);
        $curriculumItems = $this->learningAccessService->apply($curriculum->flatMap(fn (array $chapter) => collect($chapter['lessons']))->values(), $learningRules);
        $itemsByKey = $curriculumItems->keyBy('content_key');
        $curriculum = $curriculum->map(function (array $chapter) use ($itemsByKey): array {
            $chapter['lessons'] = collect($chapter['lessons'])->map(fn (array $item): array => $itemsByKey->get($item['content_key'], $item))->values();
            $chapter['is_locked'] = (bool)($chapter['lessons']->first()['is_locked'] ?? false);

            return $chapter;
        });
        $additionalMaterialItems = $classSubjectMaterials
            ->concat($publicMaterials)
            ->map(
                fn ($material) => $this->assetService->buildPublicMaterialItem($classId, $material)
            );
        $lectureItems = $this->uniqueLearningContentItems(
            $curriculumItems->where('category', HocVienLearningContentConstants::CATEGORY_LESSON)
        );
        $materialItems = $this->uniqueLearningContentItems(
            $curriculumItems
                ->where('category', HocVienLearningContentConstants::CATEGORY_MATERIAL)
                ->merge($additionalMaterialItems)
        );
        $testItems = $this->uniqueLearningContentItems($curriculumItems
            ->where('category', HocVienLearningContentConstants::CATEGORY_ASSESSMENT)
            ->reject(fn (array $item) => 'homework' === $item['renderer']));
        $homeworkItems = $this->uniqueLearningContentItems(
            $curriculumItems->where('renderer', 'homework')
        );
        $totalLessons = $data['summary']['total'];
        $completedLessons = $data['summary']['done'];
        $progressPercent = $data['summary']['percent'];
        $sessionItems = $sessions->map(function ($session) use ($lhp, $materialsBySession) {
            $sessionMats = $materialsBySession->get((int)$session->id, collect());
            $joinMetadata = $this->sinhVienLopHocHandler->getMobileSessionAccess($session);

            return array_merge([
                'id' => $session->id,
                'kind' => 'scheduled_session',
                'session_key' => 'session-' . $session->id,
                'date' => $session->ngay_hoc,
                'start_time' => $session->gio_bat_dau ?? null,
                'end_time' => $session->gio_ket_thuc ?? null,
                'note' => $session->ghi_chu ?? null,
                'status' => $session->trang_thai ?? null,
                'meeting_url' => $session->meeting_url ?? $session->google_meet_link ?? null,
                'room_type' => $lhp->room_type ?? 'other',
                'is_live' => $this->checkIsLive($session),
                'materials' => $this->mapSessionMaterials($sessionMats),
            ], $joinMetadata);
        })->values();
        $totalSessions = $sessionItems->count();

        return [
            'class' => [
                'id' => $lhp->id,
                'course_id' => isset($lhp->khoa_hoc_id) ? (int)$lhp->khoa_hoc_id : null,
                'name' => $lhp->ten_lop,
                'description' => $lhp->mo_ta ?? $lhp->course_description ?? null,
                'thumbnail_url' => $this->resolveCourseThumbnail($lhp, $programs),
                'start_date' => $lhp->ngay_bat_dau ?? null,
                'end_date' => $lhp->ngay_ket_thuc ?? null,
                'status' => $lhp->trang_thai ?? null,
                'lesson_count' => $totalLessons,
                'session_count' => $totalSessions,
                'curriculum_session_count' => $sessionCounts['curriculum_session_count'],
                'scheduled_session_count' => $sessionCounts['scheduled_session_count'],
                'progress_percent' => $progressPercent,
                'teacher_id' => isset($lhp->id_gv) ? (int)$lhp->id_gv : null,
                'program' => $lhp->ten_chuong_trinh ?? null,
                'teacher' => $lhp->ten_gv ?? null,
                'teacher_avatar_url' => $this->resolveMediaUrl($lhp->teacher_avatar_url ?? null),
                'programs' => $programs->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->ten,
                    'session_count' => $p->session_count ?? 0,
                ])->values(),
            ],
            'learning_rules' => $learningRules,
            'content_progress' => ['total' => $totalLessons, 'completed' => $completedLessons, 'percent' => $progressPercent],
            'curriculum' => $curriculum,
            'tai_lieu' => $materialItems,
            'sessions' => $sessionItems,
            'learning_content' => [
                'lectures' => $lectureItems,
                'materials' => $materialItems,
                'tests' => $testItems,
                'homework' => $homeworkItems,
            ],
            'total_lessons' => $totalLessons,
            'total_sessions' => $totalSessions,
            'curriculum_session_count' => $sessionCounts['curriculum_session_count'],
            'scheduled_session_count' => $sessionCounts['scheduled_session_count'],
            'completed_lessons' => $completedLessons,
        ];
    }

    /**
     * @param string $masv
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function getLichHoc(string $masv, ?string $from = null, ?string $to = null): array
    {
        $enrolledIds = $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        if (empty($enrolledIds)) {
            return ['sessions' => []];
        }

        $from = $from ?? now()->startOfMonth()->format('Y-m-d');
        $to = $to ?? now()->endOfMonth()->format('Y-m-d');

        $sessions = $this->onlineSessionRepository->getMobileStudentScheduleSessions(
            $enrolledIds,
            $from,
            $to
        );

        return [
            'sessions' => $sessions->map(fn ($s) => array_merge([
                'id' => $s->id,
                'class_id' => isset($s->center_lhp_id) ? (int)$s->center_lhp_id : null,
                'class_name' => $s->ten_lop,
                'date' => $s->ngay_hoc,
                'start_time' => $s->gio_bat_dau ?? null,
                'end_time' => $s->gio_ket_thuc ?? null,
                'room_type' => $s->room_type ?? 'link',
                'room_name' => $s->phong_hoc ?? null,
                'teacher' => !empty($s->teacher_name) ? $s->teacher_name : null,
                'note' => $s->ghi_chu ?? null,
                'meeting_url' => ($s->meeting_url ?? null) ? route('center.meet', ['sessionId' => $s->id], false) : null,
                'status' => $s->trang_thai ?? null,
            ], $this->sinhVienLopHocHandler->getMobileSessionAccess($s)))->values(),
        ];
    }

    /**
     * @param string $masv
     * @param int $page
     *
     * @return array
     */
    public function getNotifications(string $masv, int $page = 1): array
    {
        $perPage = 20;

        $notifications = DB::table('table_center_notification')
            ->where('masv', $masv)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'items' => collect($notifications->items())->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title ?? $n->tieu_de ?? null,
                'body' => $n->body ?? $n->noi_dung ?? null,
                'type' => $n->type ?? 'general',
                'ref_id' => $n->ref_id ?? null,
                'is_read' => (bool)($n->is_read ?? false),
                'created_at' => $n->created_at,
            ])->values(),
            'pagination' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $perPage,
                'total' => $notifications->total(),
            ],
        ];
    }

    /**
     * Get student profile.
     *
     * @param string $masv
     *
     * @return array|null
     */
    public function getProfile(string $masv): ?array
    {
        $sv = $this->studentRepository->findStudentByMasv($masv);

        if (!$sv) {
            return null;
        }

        $enrolledClasses = count($this->courseEnrollmentSyncService->syncStudentCourseAccess($masv));

        return [
            'masv' => $sv->masv,
            'name' => trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')),
            'email' => $sv->email,
            'phone' => $sv->dienthoai,
            'avatar' => $sv->avatar_url,
            'ngaysinh' => $sv->ngaysinh,
            'gioitinh' => $sv->gioitinh,
            'diachi' => $sv->diachi,
            'total_certs' => $this->certificateRepository->countStudentCertificates($masv),
            'enrolled_classes' => $enrolledClasses,
        ];
    }

    /**
     * Get student certificates.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getCertificates(string $masv): array
    {
        $certificates = $this->certificateRepository->getStudentCertificates($masv)
            ->map(fn ($certificate) => [
                'id' => $certificate->id,
                'title' => $certificate->title,
                'type' => $certificate->loai,
                'certificate_no' => $certificate->certificate_no,
                'program' => $certificate->ten_chuong_trinh,
                'issue_date' => $certificate->issue_date,
                'note' => $certificate->ghi_chu,
            ])
            ->values();

        return [
            'certificates' => $certificates,
        ];
    }

    /**
     * Delete course review for student.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return bool
     */
    public function deleteCourseReview(string $masv, int $khoaHocId): bool
    {
        return $this->khoaHocHandler->deleteCourseReview($masv, $khoaHocId);
    }

    /**
     * Get visible sessions for a student class response.
     *
     * @param int $classId
     * @param object $class
     *
     * @return Collection
     */
    private function getVisibleClassSessions(int $classId, object $class): Collection
    {
        $sessions = $this->onlineSessionRepository
            ->getClassSessionsForView($classId)
            ->reject(static function (object $session): bool {
                $status = strtolower(trim((string)($session->trang_thai ?? '')));

                return in_array($status, [
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                ], true);
            })
            ->values();

        if (!empty($class->ngay_ket_thuc)) {
            $statusInfo = $this->classStatusHelper->resolveClassStatus($class);

            if (!empty($statusInfo['is_ended'])) {
                $sessions = $sessions->filter(static function (object $session) use ($class): bool {
                    $sessionDate = $session->ngay_hoc ?? $session->ngay ?? '';

                    return $sessionDate <= $class->ngay_ket_thuc;
                });
            }
        }

        return $sessions->sortBy('ngay_hoc')->values();
    }

    /**
     * Map session materials to bearer-authenticated mobile download URLs.
     *
     * @param Collection $materials
     *
     * @return Collection
     */
    private function mapSessionMaterials(Collection $materials): Collection
    {
        return $materials->map(static fn (object $material): array => [
            'id' => $material->id,
            'title' => $material->display_name ?? $material->file_name ?? 'Tài liệu',
            'file_name' => $material->file_name ?? null,
            'type' => $material->material_type ?? 'file',
            'mime_type' => HocVienLearningContentConstants::MIME_TYPES[strtolower(pathinfo((string)($material->file_name ?? ''), PATHINFO_EXTENSION))] ?? null,
            'size_bytes' => isset($material->file_size) ? (int)$material->file_size : null,
            'requires_authentication' => true,
            'authentication' => 'bearer',
            'url_expires_at' => null,
            'file_status' => empty($material->file_path) ? 'missing_file' : 'ready',
            'can_download' => !empty($material->file_path),
            'preview_url' => null,
            'download_url' => !empty($material->file_path) ? route('api.v1.hv.session-material.download', [
                'sessionId' => (int)$material->online_session_id,
                'materialId' => (int)$material->id,
            ], false) : null,
        ])->values();
    }

    /**
     * Determine whether a class session is currently live.
     *
     * @param object $session
     *
     * @return bool
     */
    private function checkIsLive(object $session): bool
    {
        $sessionDate = $session->ngay_hoc ?? null;
        $sessionEnd = $session->gio_ket_thuc ?? null;

        if (!$sessionDate) {
            return false;
        }

        try {
            $now = now();
            $endDt = Carbon::parse($sessionDate . ' ' . ($sessionEnd ?: '23:59'));
            $startDt = Carbon::parse($sessionDate . ' ' . ($session->gio_bat_dau ?? '00:00'));

            return $now->gte($startDt) && $now->lte($endDt);
        } catch (Exception) {
            return false;
        }
    }

    /**
     * Map a curriculum lesson to the mobile content contract.
     *
     * @param int $classId
     * @param object $chapter
     * @param object $lesson
     * @param array $progressIds
     *
     * @return array
     */
    private function mapCurriculumItem(int $classId, object $chapter, object $lesson, array $progressIds): array
    {
        return $this->assetService->buildContentItem($classId, $chapter, $lesson, $progressIds);
    }

    /**
     * Keep one learning-content item for each native resource.
     *
     * @param Collection $items
     *
     * @return Collection
     */
    private function uniqueLearningContentItems(Collection $items): Collection
    {
        return $items
            ->unique(static function (array $item): string {
                $resourceType = trim((string)($item['resource_type'] ?? ''));
                $resourceId = $item['resource_id'] ?? null;

                if ('' !== $resourceType && null !== $resourceId && '' !== (string)$resourceId) {
                    return $resourceType . ':' . $resourceId;
                }

                return 'content:' . (string)($item['content_key'] ?? '');
            })
            ->values();
    }

    private function resolveCourseThumbnail(object $kh, mixed $programs = null): ?string
    {
        $thumb = $kh->resolved_thumbnail
            ?? $kh->thumbnail
            ?? $kh->thumbnail_url
            ?? null;

        if (empty($thumb) && $programs) {
            foreach ($programs as $p) {
                if (!empty($p->thumbnail)) {
                    $thumb = $p->thumbnail;
                    break;
                }
            }
        }

        return $this->resolveMediaUrl($thumb);
    }

    private function resolveCourseVideoIntro(object $kh, mixed $programs = null): ?string
    {
        $video = $kh->resolved_video_intro ?? $kh->video_intro_url ?? $kh->video_intro ?? null;

        if (empty($video) && $programs) {
            foreach ($programs as $p) {
                if (!empty($p->video_intro_url)) {
                    $video = $p->video_intro_url;
                    break;
                }
            }
        }

        return $this->resolveMediaUrl($video);
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $target = trim($path);

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return $target;
        }

        $normalized = ltrim($target, '/');
        $r2Url = env('CLOUDFLARE_R2_URL') ?: config('filesystems.disks.r2.url');

        if (!empty($r2Url)) {
            if (str_starts_with($normalized, 'storage/')) {
                $normalized = substr($normalized, 8);
            }

            return rtrim($r2Url, '/') . '/' . ltrim($normalized, '/');
        }

        if (str_starts_with($normalized, 'center_classes/') || str_starts_with($normalized, 'center_programs/') || str_starts_with($normalized, 'uploads/') || str_starts_with($normalized, 'avatars/')) {
            return url('storage/' . $normalized);
        }

        return url($normalized);
    }

    /**
     * Resolve extra API repository lazily for backward-compatible partial mocking.
     *
     * @return HocVienApiExtraRepository
     */
    private function resolveExtraRepository(): HocVienApiExtraRepository
    {
        return isset($this->extraRepository) ? $this->extraRepository : new HocVienApiExtraRepository();
    }
}

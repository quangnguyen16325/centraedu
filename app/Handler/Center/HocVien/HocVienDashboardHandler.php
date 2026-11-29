<?php

namespace App\Handler\Center\HocVien;

use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Repository\Center\HocVienDashboardRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Services\Center\CenterSessionLeaveMarkerService;
use App\Services\Center\CourseEnrollmentSyncService;
use App\Services\Center\LiveSessionCardService;
use App\Services\Center\StudentCurriculumService;
use App\Services\MeetingAccessService;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class HocVienDashboardHandler
{
    public function __construct(
        private readonly CourseEnrollmentSyncService $courseEnrollmentSyncService,
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly HocVienDashboardRepository $dashboardRepository,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly LiveSessionCardService $liveSessionCardService,
        private readonly CenterSessionLeaveMarkerService $leaveMarkerService
    ) {
    }

    /**
     * Build the student dashboard data.
     *
     * @param string $masv
     * @param string $hvBase
     *
     * @return array
     */
    public function getDashboardData(string $masv, string $hvBase): array
    {
        $enrolledIds = $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        $enrollments = $this->dashboardRepository->getStudentEnrollments($masv, $enrolledIds);
        $upcomingSessions = $this->getRemainingProgramSessions($enrollments);

        $upcomingDetails = $this->onlineSessionRepository->getUpcomingSessionDetailsForClasses($enrolledIds, 5);
        $this->leaveMarkerService->markOwnLeaves($upcomingDetails, $masv);

        foreach ($upcomingDetails as $s) {
            $date = Carbon::parse($s->ngay_hoc);
            $s->date_day = $date->format('d');
            $s->date_month = $date->locale('vi')->isoFormat('MMM');
            $s->is_today = $date->isToday();
            $s->join_url = null;
            $s->access_message = $s->access_message ?? null;

            if (!$s->is_teacher_leave && CenterLearningModeConstants::ONLINE_MODE === $s->learning_mode) {
                $meetingView = $this->meetingAccessService->getSessionViewData(
                    $s,
                    CenterMeetingAccessConstants::ROLE_STUDENT,
                    null,
                    false,
                    'sv.center.classroom.join'
                );
                $s->join_url = $meetingView['join_url'];
                $s->access_message = $meetingView['access']['message'];
            }

            $s->meeting_url = $s->join_url;
        }

        $pendingQuizzes = $this->dashboardRepository->getPendingQuizzesCount($enrolledIds, $masv);
        $totalCerts = $this->dashboardRepository->getTotalCertificatesCount($masv);
        $completedLessons = $this->dashboardRepository->getCompletedLessonsCount($masv);
        $totalLessonsAll = $this->dashboardRepository->getTotalActiveLessonsCount();
        $continueLesson = $this->getContinueLearningLesson($masv, $enrolledIds, $hvBase);
        $streakDays = $this->calculateStreak($masv);
        $currentCourses = $this->getCurrentCoursesWithProgress($masv, $enrolledIds);
        $totalCourses = $currentCourses->count();
        $pendingHomework = $this->getPendingHomework($masv, $enrolledIds);

        return compact(
            'totalCourses', 'upcomingSessions', 'upcomingDetails',
            'pendingQuizzes', 'totalCerts', 'completedLessons', 'totalLessonsAll',
            'continueLesson', 'streakDays', 'currentCourses', 'pendingHomework', 'hvBase'
        ) + [
            'todayJoinCards' => $this->liveSessionCardService->buildTodayCards(
                $upcomingDetails,
                null,
                CenterMeetingAccessConstants::ROLE_STUDENT
            ),
        ];
    }

    /**
     * @param string $masv
     * @param array $enrolledIds
     * @param string $hvBase
     *
     * @return object|null
     */
    private function getContinueLearningLesson(string $masv, array $enrolledIds, string $hvBase): ?object
    {
        if (empty($enrolledIds)) {
            return null;
        }

        $completedIds = $this->dashboardRepository->getCompletedLessonIds($masv);
        $enrollments = $this->dashboardRepository->getStudentEnrollments($masv, $enrolledIds);

        foreach ($enrollments as $enrollment) {
            $lesson = $this->getFirstIncompleteClassLesson($enrollment, $completedIds, $hvBase);

            if ($lesson) {
                return $this->attachContinueLearningProgress($lesson, $masv, $enrollment);
            }
        }

        return null;
    }

    /**
     * Calculate remaining sessions from configured program total minus completed attendance sessions.
     *
     * @param Collection $enrollments
     *
     * @return int
     */
    private function getRemainingProgramSessions(Collection $enrollments): int
    {
        $uniqueEnrollments = $enrollments->unique('center_lhp_id');
        $classIds = $uniqueEnrollments->pluck('center_lhp_id')->map(fn ($id): int => (int)$id)->all();
        $completedByClass = $this->onlineSessionRepository->getCompletedOnlineSessionCounts($classIds);
        $totalScheduledByClass = $this->onlineSessionRepository->getClassTotalSessionCounts($classIds);

        return $uniqueEnrollments->sum(function ($enrollment) use ($completedByClass, $totalScheduledByClass): int {
            $classStatus = (string)($enrollment->class_status ?? '');

            if (in_array($classStatus, ['locked', 'cancelled', 'da_ket_thuc', 'completed'], true)) {
                return 0;
            }

            $classId = (int)$enrollment->center_lhp_id;
            $programSessionCount = max(0, (int)($enrollment->program_session_count ?? 0));
            $totalSessions = $programSessionCount > 0 ? $programSessionCount : ($totalScheduledByClass[$classId] ?? 0);

            return max(0, $totalSessions - ($completedByClass[$classId] ?? 0));
        });
    }

    /**
     * @param object $enrollment
     * @param array $completedIds
     * @param string $hvBase
     *
     * @return object|null
     */
    private function getFirstIncompleteClassLesson(object $enrollment, array $completedIds, string $hvBase): ?object
    {
        $lessons = $this->dashboardRepository->getClassLessonContents((int)$enrollment->center_lhp_id);

        foreach ($lessons as $lesson) {
            $progressIds = array_filter([(int)$lesson->lesson_content_id, (int)$lesson->baigiang_id]);

            if (empty(array_intersect($progressIds, $completedIds))) {
                return $this->formatContinueLesson(
                    $lesson,
                    (int)$enrollment->center_lhp_id,
                    $hvBase,
                    $enrollment->ten_khoa_hoc ?: $enrollment->ten_lop,
                    $enrollment->khoa_hoc_id ? (int)$enrollment->khoa_hoc_id : null
                );
            }
        }

        if ($lessons->isNotEmpty()) {
            return null;
        }

        return $this->getFirstIncompleteProgramLesson($enrollment, $completedIds, $hvBase);
    }

    /**
     * @param object $enrollment
     * @param array $completedIds
     * @param string $hvBase
     *
     * @return object|null
     */
    private function getFirstIncompleteProgramLesson(object $enrollment, array $completedIds, string $hvBase): ?object
    {
        if (!$enrollment->program_id) {
            return null;
        }

        $monhocIds = $this->dashboardRepository->getProgramMonhocIds((int)$enrollment->program_id);

        if (empty($monhocIds)) {
            return null;
        }

        $lessons = $this->dashboardRepository->getBaigiangByMonhocIds($monhocIds);

        foreach ($lessons as $lesson) {
            if (!in_array((int)$lesson->id, $completedIds, true)) {
                $lesson->class_id = (int)$enrollment->center_lhp_id;
                $lesson->khoa_hoc_id = $enrollment->khoa_hoc_id ? (int)$enrollment->khoa_hoc_id : null;
                $lesson->course_title = $enrollment->ten_khoa_hoc ?: $enrollment->ten_lop;
                $lesson->class_name = $enrollment->ten_khoa_hoc ?: $enrollment->ten_lop;
                $lesson->continue_url = $enrollment->center_lhp_id
                    ? $hvBase . '/lop-hoc/' . $enrollment->center_lhp_id . '/hoc'
                    : ($enrollment->khoa_hoc_id ? $hvBase . '/khoa-hoc/' . $enrollment->khoa_hoc_id : '#');

                return $lesson;
            }
        }

        return null;
    }

    /**
     * @param object $lesson
     * @param int $classId
     * @param string $hvBase
     * @param string $courseTitle
     * @param int|null $courseId
     *
     * @return object
     */
    private function formatContinueLesson(object $lesson, int $classId, string $hvBase, string $courseTitle, ?int $courseId): object
    {
        $lesson->id = $lesson->baigiang_id ?: $lesson->lesson_content_id;
        $lesson->class_id = $classId;
        $lesson->class_name = $courseTitle;
        $lesson->khoa_hoc_id = $courseId;
        $lesson->ten = $lesson->ten ?: $lesson->tieu_de;
        $lesson->loai = $lesson->loai ?: ($lesson->content_type ?: 'lesson');
        $lesson->course_title = $courseTitle;
        $lesson->continue_url = $classId ? $hvBase . '/lop-hoc/' . $classId . '/hoc' : ($courseId ? $hvBase . '/khoa-hoc/' . $courseId : '#');

        return $lesson;
    }

    /**
     * Attach course/class progress to the continue learning item.
     *
     * @param object $lesson
     * @param string $masv
     * @param object $enrollment
     *
     * @return object
     */
    private function attachContinueLearningProgress(object $lesson, string $masv, object $enrollment): object
    {
        $classIds = [(int)$enrollment->center_lhp_id];

        if (!empty($enrollment->khoa_hoc_id)) {
            $classIds = $this->dashboardRepository->getCourseStudentClassIds(
                $masv,
                (int)$enrollment->khoa_hoc_id,
                $this->courseEnrollmentSyncService->getActiveClassStatuses()
            );
        }

        $done = 0;
        $total = 0;
        $curriculaMap = $this->studentCurriculumService->getCurriculaByLhpIds($classIds);
        $summariesByClassId = $this->studentCurriculumService->getProgressSummariesByCurricula(
            $curriculaMap,
            $masv
        );

        foreach ($classIds as $classId) {
            $summary = $summariesByClassId[$classId] ?? ['done' => 0, 'total' => 0];
            $done += $summary['done'];
            $total += $summary['total'];
        }

        if (0 === $total && !empty($classIds)) {
            $classLessonIds = $this->dashboardRepository->getClassBaigiangLessonIds($classIds);

            if (!empty($classLessonIds)) {
                $total = count($classLessonIds);
                $completedIds = $this->dashboardRepository->getCompletedLessonIds($masv);
                $done = count(array_intersect($classLessonIds, $completedIds));
            }
        }

        if (0 === $total && !empty($enrollment->program_id)) {
            $monhocIds = $this->dashboardRepository->getProgramMonhocIds((int)$enrollment->program_id);

            if (!empty($monhocIds)) {
                $programLessons = $this->dashboardRepository->getBaigiangByMonhocIds($monhocIds);
                $total = count($programLessons);
                $lessonIds = $programLessons->pluck('id')->map(fn ($id) => (int)$id)->all();
                $completedIds = $this->dashboardRepository->getCompletedLessonIds($masv);
                $done = count(array_intersect($lessonIds, $completedIds));
            }
        }

        $lesson->progress_done = $done;
        $lesson->progress_total = $total;
        $lesson->progress_percent = $total > 0 ? round($done / $total * 100) : 0;
        $lesson->progress_label = !empty($enrollment->khoa_hoc_id) ? 'Tiến độ khóa học' : 'Tiến độ lớp học';

        return $lesson;
    }

    /**
     * @param string $masv
     *
     * @return int
     */
    private function calculateStreak(string $masv): int
    {
        $streakDays = 0;
        $streakDates = $this->dashboardRepository->getStreakDates($masv);

        if (!empty($streakDates)) {
            $checkDate = now()->format('Y-m-d');

            if ($streakDates[0] !== $checkDate && $streakDates[0] !== now()->subDay()->format('Y-m-d')) {
                return 0;
            }
            $d = Carbon::parse($streakDates[0]);
            $streakDays = 1;

            for ($i = 1; $i < count($streakDates); $i++) {
                if ($d->subDay()->format('Y-m-d') === $streakDates[$i]) {
                    $streakDays++;
                } else {
                    break;
                }
            }
        }

        return $streakDays;
    }

    /**
     * @param string $masv
     * @param array $enrolledIds
     *
     * @return Collection
     */
    private function getCurrentCoursesWithProgress(string $masv, array $enrolledIds): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $enrolledCourseIds = $this->dashboardRepository->getEnrolledCourseIds(
            $enrolledIds,
            $this->courseEnrollmentSyncService->getActiveClassStatuses()
        );
        $visibleCourseIds = collect($enrolledCourseIds)->unique()->values()->toArray();
        $courses = $this->dashboardRepository->getVisibleCourses($visibleCourseIds);

        $classesByCourseId = collect();

        if ($courses->isNotEmpty()) {
            $classesByCourseId = $this->dashboardRepository->getClassesByCourseIds(
                $enrolledIds,
                $courses->pluck('id')->all(),
                $this->courseEnrollmentSyncService->getActiveClassStatuses()
            );
        }

        $orphanClasses = $this->dashboardRepository->getOrphanClasses($enrolledIds);

        $allClassIds = $classesByCourseId
            ->flatten(1)
            ->pluck('id')
            ->merge($orphanClasses->pluck('id'))
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->all();
        $curriculaMap = $this->studentCurriculumService->getCurriculaByLhpIds($allClassIds);
        $summariesByClassId = $this->studentCurriculumService->getProgressSummariesByCurricula(
            $curriculaMap,
            $masv
        );
        $allLessonIds = [];

        foreach ($summariesByClassId as $summary) {
            $allLessonIds = array_merge($allLessonIds, $summary['lessonIds'] ?? []);
        }

        $lastAccessedByContentId = $this->getLastAccessedByContentId($masv, $allLessonIds);

        $courses = $courses->map(function ($course) use ($masv, $hvBase, $classesByCourseId, $summariesByClassId, $lastAccessedByContentId) {
            $classes = collect($classesByCourseId->get($course->id) ?? collect())->values();

            $classes->transform(function ($class) use ($summariesByClassId, $lastAccessedByContentId) {
                $summary = $summariesByClassId[(int)$class->id] ?? [
                    'total' => 0,
                    'done' => 0,
                    'lessonIds' => [],
                ];

                $class->lesson_count = $summary['total'];
                $class->done_lessons = $summary['done'];
                $class->last_accessed = $this->resolveLastAccessed(
                    $summary['lessonIds'] ?? [],
                    $lastAccessedByContentId
                );

                return $class;
            });

            $course->display_url = $hvBase . '/khoa-hoc/' . $course->id;
            $course->ten_khoa_hoc = $course->ten;
            $course->kh_thumbnail = $course->thumbnail ?? null;
            $course->center_lhp_id = $classes->first()?->id ? (int)$classes->first()->id : null;
            $course->class_id = $course->center_lhp_id;

            if ($classes->isEmpty()) {
                $curriculum = $this->studentCurriculumService->getCourseCurriculum((int)$course->id);
                $summary = $this->studentCurriculumService->getProgressSummary(
                    $this->studentCurriculumService->flattenLessons($curriculum),
                    $masv
                );

                $course->done_lessons = $summary['done'];
                $course->total_lessons = $summary['total'];
                $course->progress = $summary['percent'];
                $course->last_accessed = $this->resolveLastAccessed(
                    $summary['lessonIds'] ?? [],
                    $this->getLastAccessedByContentId($masv, $summary['lessonIds'] ?? [])
                );
            } else {
                $course->done_lessons = $classes->sum('done_lessons');
                $course->total_lessons = $classes->sum('lesson_count');
                $course->progress = $course->total_lessons > 0 ? round($course->done_lessons / $course->total_lessons * 100) : 0;
                $course->last_accessed = $classes->max('last_accessed');
            }

            return $course;
        });

        $orphanClasses = $orphanClasses->map(function ($class) use ($hvBase, $summariesByClassId, $lastAccessedByContentId) {
            $summary = $summariesByClassId[(int)$class->id] ?? [
                'total' => 0,
                'done' => 0,
                'percent' => 0,
                'lessonIds' => [],
            ];

            $class->display_url = $hvBase . '/lop-hoc/' . $class->id;
            $class->ten_khoa_hoc = $class->ten_lop;
            $class->kh_thumbnail = $class->thumbnail ?? null;
            $class->done_lessons = $summary['done'];
            $class->total_lessons = $summary['total'];
            $class->progress = $summary['percent'] ?? ($summary['total'] > 0 ? round($summary['done'] / $summary['total'] * 100) : 0);
            $class->last_accessed = $this->resolveLastAccessed(
                $summary['lessonIds'] ?? [],
                $lastAccessedByContentId
            );

            return $class;
        });

        return $courses->concat($orphanClasses)->values();
    }

    /**
     * Load last access timestamps keyed by content ID.
     *
     * @param string $masv
     * @param array $lessonIds
     *
     * @return array<int, string|null>
     */
    private function getLastAccessedByContentId(string $masv, array $lessonIds): array
    {
        $lessonIds = array_values(array_unique(array_filter(array_map('intval', $lessonIds))));

        if (empty($lessonIds)) {
            return [];
        }

        return $this->dashboardRepository->getLastAccessedByContentId($masv, $lessonIds);
    }

    /**
     * Resolve the latest access time for a lesson ID set.
     *
     * @param array $lessonIds
     * @param array $lastAccessedByContentId
     *
     * @return string|null
     */
    private function resolveLastAccessed(array $lessonIds, array $lastAccessedByContentId): ?string
    {
        $timestamps = [];

        foreach ($lessonIds as $lessonId) {
            $timestamp = $lastAccessedByContentId[(int)$lessonId] ?? null;

            if ($timestamp) {
                $timestamps[] = $timestamp;
            }
        }

        if (empty($timestamps)) {
            return null;
        }

        return max($timestamps);
    }

    /**
     * @param string $masv
     * @param array $enrolledIds
     *
     * @return Collection
     */
    private function getPendingHomework(string $masv, array $enrolledIds): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        return $this->dashboardRepository->getPendingHomework($masv, $enrolledIds);
    }
}

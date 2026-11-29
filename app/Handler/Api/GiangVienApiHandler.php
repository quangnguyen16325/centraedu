<?php

namespace App\Handler\Api;

use App\Entity\AppTeacher;
use App\Handler\Center\GiangVien\GvCenterHandler;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Api\GiangVienApiRepository;
use Illuminate\Support\Facades\Hash;

class GiangVienApiHandler
{
    public function __construct(
        private readonly GvCenterHandler $gvHandler,
        private readonly CenterClassRepository $centerClassRepository,
        private readonly GiangVienApiRepository $apiRepository
    ) {
    }

    /**
     * Get dashboard data for teacher.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getDashboard(AppTeacher $teacher): array
    {
        $classIds = $this->gvHandler->getClassIds($teacher);
        $data = $this->gvHandler->getDashboardViewData($classIds);

        return [
            'stats' => [
                'total_classes' => $data['totalClasses'],
                'week_sessions' => $data['weekSessions'],
                'pending_grading' => $data['pendingGrading'],
                'total_students' => $data['totalStudents'],
            ],
            'my_classes' => $data['myClasses']->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->ten_lop,
                'status' => $c->trang_thai,
                'student_count' => $c->student_count,
            ])->values(),
        ];
    }

    /**
     * Get teacher's classes list.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getClassesList(AppTeacher $teacher): array
    {
        $data = $this->gvHandler->getClassesViewData($teacher);

        return [
            'classes' => $data['classes']->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->ten_lop,
                'program' => $c->ten_chuong_trinh ?? null,
                'subject' => $c->tenhocphan ?? null,
                'code' => $c->mahocphan ?? null,
                'status' => $c->trang_thai,
                'student_count' => $c->sv_count,
            ])->values(),
        ];
    }

    /**
     * Get class detail with sessions.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     *
     * @return array|null
     */
    public function getClassDetail(AppTeacher $teacher, int $classId): ?array
    {
        $classIds = $this->gvHandler->getClassIds($teacher);

        if (!in_array($classId, $classIds)) {
            return null;
        }

        $lhp = $this->centerClassRepository->getClassDetailWithStats($classId);

        if (!$lhp) {
            return null;
        }

        $sessions = $this->gvHandler->getClassSessions($classId);

        $students = $this->apiRepository->getClassStudentsList($classId);

        return [
            'class' => [
                'id' => $lhp->id,
                'name' => $lhp->ten_lop,
                'program' => $lhp->ten_chuong_trinh ?? null,
                'subject' => $lhp->tenhocphan ?? null,
                'status' => $lhp->trang_thai,
                'student_count' => $lhp->sv_count,
                'session_count' => $lhp->session_count,
                'lesson_count' => $lhp->lesson_count,
            ],
            'sessions' => $sessions->map(fn ($s) => [
                'id' => $s->id,
                'date' => $s->ngay_hoc,
                'start_time' => $s->gio_bat_dau ?? null,
                'end_time' => $s->gio_ket_thuc ?? null,
                'meeting_url' => ($s->meeting_url ?? null) ? route('center.meet', ['sessionId' => $s->id], false) : null,
                'status' => $s->trang_thai ?? null,
            ])->values(),
            'students' => $students->map(fn ($sv) => [
                'masv' => $sv->masv,
                'name' => trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')),
                'email' => $sv->email,
                'avatar' => $sv->avatar_url,
            ])->values(),
        ];
    }

    /**
     * Get attendance data.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     * @param string $date
     *
     * @return array|null
     */
    public function getAttendance(AppTeacher $teacher, int $classId, string $date): ?array
    {
        $classIds = $this->gvHandler->getClassIds($teacher);

        if (!in_array($classId, $classIds)) {
            return null;
        }

        $data = $this->gvHandler->getAttendanceData($classId, $date);

        return [
            'students' => $data['students']->map(fn ($s) => [
                'masv' => $s->masv,
                'name' => trim(($s->hodem ?? '') . ' ' . ($s->ten ?? '')),
                'status' => $s->trang_thai,
                'note' => $s->ghichu ?? '',
            ])->values(),
            'teaching_content' => $data['content'] ?? '',
        ];
    }

    /**
     * Save attendance for a student after verifying teacher class access.
     *
     * @param AppTeacher $teacher
     * @param array $data
     *
     * @return bool
     */
    public function saveAttendance(AppTeacher $teacher, array $data): bool
    {
        $classId = (int)($data['center_lhp_id'] ?? 0);

        if ($classId <= 0 || !$this->teacherCanAccessClass($teacher, $classId)) {
            return false;
        }

        $this->gvHandler->saveAttendance($data);

        return true;
    }

    /**
     * Save teaching content after verifying teacher class access.
     *
     * @param AppTeacher $teacher
     * @param array $data
     *
     * @return bool
     */
    public function saveTeachingContent(AppTeacher $teacher, array $data): bool
    {
        $classId = (int)($data['center_lhp_id'] ?? 0);

        if ($classId <= 0 || !$this->teacherCanAccessClass($teacher, $classId)) {
            return false;
        }

        $this->gvHandler->saveTeachingContent($data);

        return true;
    }

    /**
     * Get teacher schedule.
     *
     * @param AppTeacher $teacher
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function getLichDay(AppTeacher $teacher, ?string $from, ?string $to): array
    {
        $classIds = $this->gvHandler->getClassIds($teacher);

        if (empty($classIds)) {
            return ['sessions' => []];
        }

        $from = $from ?? now()->startOfMonth()->format('Y-m-d');
        $to = $to ?? now()->endOfMonth()->format('Y-m-d');

        $sessions = $this->apiRepository->getOnlineSessionsByClassIds($classIds, $from, $to);

        return [
            'sessions' => $sessions->map(fn ($s) => [
                'id' => $s->id,
                'class_name' => $s->ten_lop,
                'date' => $s->ngay_hoc,
                'start_time' => $s->gio_bat_dau ?? null,
                'end_time' => $s->gio_ket_thuc ?? null,
                'room_type' => $s->room_type ?? 'link',
                'meeting_url' => ($s->meeting_url ?? null) ? route('center.meet', ['sessionId' => $s->id], false) : null,
                'status' => $s->trang_thai ?? null,
            ])->values(),
        ];
    }

    /**
     * Update zoom link for next session.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     * @param string $meetingUrl
     *
     * @return bool
     */
    public function updateZoomLink(AppTeacher $teacher, int $classId, string $meetingUrl): bool
    {
        $classIds = $this->gvHandler->getClassIds($teacher);

        if (!in_array($classId, $classIds)) {
            return false;
        }

        $this->gvHandler->saveZoomLink([
            'center_lhp_id' => $classId,
            'meeting_url' => $meetingUrl,
        ]);

        return true;
    }

    /**
     * Get teacher profile.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getProfile(AppTeacher $teacher): array
    {
        $classIds = $this->gvHandler->getClassIds($teacher);
        $totalStudents = $this->apiRepository->countTotalStudentsInClasses($classIds);
        $totalSessions = $this->apiRepository->countPastSessionsInClasses($classIds, now()->format('Y-m-d'));

        return [
            'id' => $teacher->id,
            'ma_gv' => $teacher->ma_gv,
            'name' => $teacher->full_name,
            'email' => $teacher->email,
            'phone' => $teacher->phone,
            'avatar' => $teacher->avatar_url,
            'chucdanh' => $teacher->chucdanh,
            'total_classes' => count($classIds),
            'total_students' => $totalStudents,
            'total_sessions_taught' => $totalSessions,
        ];
    }

    /**
     * Update teacher profile.
     *
     * @param AppTeacher $teacher
     * @param array $data
     *
     * @return void
     */
    public function updateProfile(AppTeacher $teacher, array $data): void
    {
        $update = array_filter([
            'phone' => $data['phone'] ?? null,
            'diachi' => $data['diachi'] ?? null,
        ], fn ($v) => null !== $v);

        if (!empty($update)) {
            $this->apiRepository->updateTeacher($teacher->id, $update);
        }
    }

    /**
     * Update teacher avatar.
     *
     * @param AppTeacher $teacher
     * @param string $avatarUrl
     *
     * @return void
     */
    public function updateAvatar(AppTeacher $teacher, string $avatarUrl): void
    {
        $this->apiRepository->updateTeacher($teacher->id, ['avatar_url' => $avatarUrl]);
    }

    /**
     * Change teacher password.
     *
     * @param AppTeacher $teacher
     * @param string $currentPassword
     * @param string $newPassword
     *
     * @return bool
     */
    public function changePassword(AppTeacher $teacher, string $currentPassword, string $newPassword): bool
    {
        $gv = $this->apiRepository->getTeacherById($teacher->id);

        if (!$gv || !Hash::check($currentPassword, $gv->password)) {
            return false;
        }

        $this->apiRepository->updateTeacher($teacher->id, ['password' => Hash::make($newPassword)]);

        return true;
    }

    /**
     * Get student list for a class.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     *
     * @return array|null
     */
    public function getStudentList(AppTeacher $teacher, int $classId): ?array
    {
        if (!$this->teacherCanAccessClass($teacher, $classId)) {
            return null;
        }

        $students = $this->apiRepository->getClassStudentsWithScore($classId);
        $attendanceSummary = $this->apiRepository->getAttendanceSummaryByClassId($classId);

        return [
            'students' => $students->map(function ($sv) use ($attendanceSummary) {
                $att = $attendanceSummary->get($sv->masv);

                return [
                    'masv' => $sv->masv,
                    'name' => trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')),
                    'email' => $sv->email,
                    'phone' => $sv->dienthoai,
                    'avatar' => $sv->avatar_url,
                    'final_grade' => $sv->diem_cuoi_ky,
                    'enrolled_at' => $sv->ngay_dang_ky,
                    'attendance' => $att ? [
                        'present' => (int)$att->present,
                        'absent' => (int)$att->absent,
                        'late' => (int)$att->late,
                        'total' => (int)$att->total,
                    ] : null,
                ];
            })->values(),
        ];
    }

    /**
     * Get teacher notifications.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getNotifications(AppTeacher $teacher): array
    {
        $notifications = $this->apiRepository->getTeacherNotifications($teacher->id, 50);

        return [
            'notifications' => $notifications->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'content' => $n->content,
                'type' => $n->loai,
                'is_read' => (bool)$n->is_read,
                'created_at' => $n->created_at,
            ])->values(),
        ];
    }

    /**
     * Get class statistics.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     *
     * @return array|null
     */
    public function getClassStats(AppTeacher $teacher, int $classId): ?array
    {
        if (!$this->teacherCanAccessClass($teacher, $classId)) {
            return null;
        }

        $studentCount = $this->apiRepository->countClassStudents($classId);
        $sessionCount = $this->apiRepository->countClassSessions($classId);
        $hwCount = $this->apiRepository->countClassHomeworks($classId);
        $avgGrade = $this->apiRepository->avgClassFinalScore($classId);

        $attendanceRate = 0;
        $totalAtt = $this->apiRepository->countClassAttendanceTotal($classId);

        if ($totalAtt > 0) {
            $presentAtt = $this->apiRepository->countClassAttendancePresent($classId);
            $attendanceRate = round(($presentAtt / $totalAtt) * 100, 1);
        }

        return [
            'student_count' => $studentCount,
            'session_count' => $sessionCount,
            'homework_count' => $hwCount,
            'avg_grade' => $avgGrade ? round($avgGrade, 1) : null,
            'attendance_rate' => $attendanceRate,
        ];
    }

    /**
     * Send notification to a class assigned to the teacher.
     *
     * @param AppTeacher $teacher
     * @param array $data
     *
     * @return bool
     */
    public function sendNotification(AppTeacher $teacher, array $data): bool
    {
        $classId = (int)($data['center_lhp_id'] ?? 0);

        if ($classId <= 0 || !$this->teacherCanAccessClass($teacher, $classId)) {
            return false;
        }

        $this->apiRepository->insertNotification([
            'title' => $data['title'] ?? null,
            'content' => $data['content'] ?? null,
            'loai' => 'class',
            'hinh_thuc' => 'push',
            'target' => $data['target'] ?? 'all_students',
            'center_lhp_id' => $classId,
            'masv' => $data['masv'] ?? null,
            'gv_id' => $teacher->id,
            'sent_by' => $teacher->email,
            'is_active' => 1,
            'is_read' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * Batch save attendance after verifying teacher class access.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     * @param string $date
     * @param array $records
     *
     * @return int|null
     */
    public function batchAttendance(AppTeacher $teacher, int $classId, string $date, array $records): ?int
    {
        if (!$this->teacherCanAccessClass($teacher, $classId)) {
            return null;
        }

        $count = 0;

        foreach ($records as $record) {
            $this->apiRepository->updateOrInsertAttendance(
                $classId,
                $record['masv'],
                $date,
                $record['status'],
                $record['note'] ?? null
            );
            $count++;
        }

        return $count;
    }

    /**
     * Update final score after verifying teacher class access.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     * @param string $masv
     * @param mixed $score
     * @param string|null $note
     *
     * @return string
     */
    public function updateFinalScore(AppTeacher $teacher, int $classId, string $masv, mixed $score, ?string $note): string
    {
        if (!$this->teacherCanAccessClass($teacher, $classId)) {
            return 'forbidden';
        }

        return $this->apiRepository->updateStudentFinalScore($classId, $masv, $score, $note)
            ? 'ok'
            : 'not_found';
    }

    /**
     * Get teaching history.
     *
     * @param AppTeacher $teacher
     *
     * @return array
     */
    public function getTeachingHistory(AppTeacher $teacher): array
    {
        $classes = $this->apiRepository->getTeachingHistoryClasses($teacher->id);

        $classIds = $classes->pluck('id')->toArray();
        $studentCounts = $this->apiRepository->getStudentCountsByClassIds($classIds);

        return [
            'total_classes' => $classes->count(),
            'total_students' => $studentCounts->sum(),
            'classes' => $classes->map(fn ($c) => [
                'id' => $c->id,
                'class_name' => $c->ten_lop,
                'course_name' => $c->ten_khoa_hoc,
                'start_date' => $c->ngay_bat_dau,
                'end_date' => $c->ngay_ket_thuc,
                'status' => $c->trang_thai,
                'student_count' => $studentCounts->get($c->id, 0),
            ])->values(),
        ];
    }

    /**
     * Get class discussions.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     *
     * @return array|null
     */
    public function getClassDiscussions(AppTeacher $teacher, int $classId): ?array
    {
        if (!$this->teacherCanAccessClass($teacher, $classId)) {
            return null;
        }

        return [
            'discussions' => $this->apiRepository->getClassDiscussions($classId),
        ];
    }

    /**
     * Toggle discussion pin state after verifying class ownership.
     *
     * @param AppTeacher $teacher
     * @param int $id
     *
     * @return array
     */
    public function toggleDiscussionPin(AppTeacher $teacher, int $id): array
    {
        $discussion = $this->apiRepository->getDiscussionById($id);

        if (!$discussion) {
            return ['status' => 'not_found'];
        }

        if (!$this->teacherCanAccessClass($teacher, (int)($discussion->center_lhp_id ?? 0))) {
            return ['status' => 'forbidden'];
        }

        $newState = !$discussion->is_pinned;
        $this->apiRepository->updateDiscussionPin($id, $newState);

        return ['status' => 'ok', 'is_pinned' => $newState];
    }

    /**
     * Toggle reply answer state after verifying parent discussion class ownership.
     *
     * @param AppTeacher $teacher
     * @param int $id
     *
     * @return array
     */
    public function toggleReplyAnswer(AppTeacher $teacher, int $id): array
    {
        $reply = $this->apiRepository->getReplyById($id);

        if (!$reply) {
            return ['status' => 'not_found'];
        }

        $discussion = $this->apiRepository->getDiscussionById((int)($reply->discussion_id ?? 0));

        if (!$discussion) {
            return ['status' => 'not_found'];
        }

        if (!$this->teacherCanAccessClass($teacher, (int)($discussion->center_lhp_id ?? 0))) {
            return ['status' => 'forbidden'];
        }

        $newState = !$reply->is_answer;
        $this->apiRepository->updateReplyAnswer($id, $newState);

        return ['status' => 'ok', 'is_answer' => $newState];
    }

    /**
     * Reply to a discussion after verifying class ownership.
     *
     * @param AppTeacher $teacher
     * @param int $discussionId
     * @param string $body
     *
     * @return array
     */
    public function replyDiscussion(AppTeacher $teacher, int $discussionId, string $body): array
    {
        $discussion = $this->apiRepository->getDiscussionById($discussionId);

        if (!$discussion) {
            return ['status' => 'not_found'];
        }

        if (!$this->teacherCanAccessClass($teacher, (int)($discussion->center_lhp_id ?? 0))) {
            return ['status' => 'forbidden'];
        }

        $replyId = $this->apiRepository->insertDiscussionReply([
            'discussion_id' => $discussionId,
            'author_gv_id' => $teacher->id,
            'body' => $body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->apiRepository->incrementDiscussionReplyCount($discussionId);

        return ['status' => 'ok', 'id' => $replyId];
    }

    /**
     * Check teacher can access a class.
     *
     * @param AppTeacher $teacher
     * @param int $classId
     *
     * @return bool
     */
    private function teacherCanAccessClass(AppTeacher $teacher, int $classId): bool
    {
        if ($classId <= 0) {
            return false;
        }

        $allowedIds = array_map('intval', $this->gvHandler->getClassIds($teacher));

        return in_array($classId, $allowedIds, true);
    }
}

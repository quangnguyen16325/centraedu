<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Entity\AppTeacher;
use App\Handler\Api\GiangVienApiHandler;
use App\Handler\Api\GvGradingApiHandler;
use App\Handler\Api\ProfileAvatarHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GiangVienController extends ApiController
{
    public function __construct(
        private readonly GiangVienApiHandler $handler,
        private readonly GvGradingApiHandler $gradingHandler,
        private readonly ProfileAvatarHandler $avatarHandler
    ) {
    }

    /**
     * Get teacher dashboard.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function dashboard(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->handler->getDashboard($teacher));
    }

    /**
     * Get teacher's classes.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function classesList(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->handler->getClassesList($teacher));
    }

    /**
     * Get class detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function classDetail(Request $request, int $id): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $data = $this->handler->getClassDetail($teacher, $id);

        if (!$data) {
            return $this->error('Không tìm thấy lớp hoặc không có quyền', 404);
        }

        return $this->success($data);
    }

    /**
     * Get attendance for a class on a date.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function attendance(Request $request, int $classId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $date = $request->input('date', now()->format('Y-m-d'));
        $data = $this->handler->getAttendance($teacher, $classId, $date);

        if (!$data) {
            return $this->error('Không tìm thấy lớp hoặc không có quyền', 404);
        }

        return $this->success($data);
    }

    /**
     * Save attendance for a student.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function saveAttendance(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'masv' => 'required|string',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $saved = $this->handler->saveAttendance($teacher, [
            'masv' => $request->input('masv'),
            'center_lhp_id' => $classId,
            'ngay' => $request->input('date'),
            'trang_thai' => $request->input('status'),
        ]);

        if (!$saved) {
            return $this->error('Bạn không có quyền thao tác lớp học này', 403);
        }

        return $this->success(null, 'Đã lưu điểm danh');
    }

    /**
     * Save teaching content for a date.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function saveTeachingContent(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
            'content' => 'required|string',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $saved = $this->handler->saveTeachingContent($teacher, [
            'center_lhp_id' => $classId,
            'ngay' => $request->input('date'),
            'noi_dung' => $request->input('content'),
        ]);

        if (!$saved) {
            return $this->error('Bạn không có quyền thao tác lớp học này', 403);
        }

        return $this->success(null, 'Đã lưu nội dung giảng dạy');
    }

    /**
     * Get teacher schedule.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function lichDay(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->handler->getLichDay(
            $teacher,
            $request->input('from'),
            $request->input('to')
        ));
    }

    /**
     * Reject teacher zoom link updates.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function updateZoomLink(Request $request, int $classId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->error('Giáo viên không được tự tạo hoặc cập nhật link Zoom.', 403);
    }

    /**
     * Get teacher profile.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function profile(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->handler->getProfile($teacher));
    }

    /**
     * Update teacher profile.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'nullable|string|max:20',
            'diachi' => 'nullable|string|max:500',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $this->handler->updateProfile($teacher, $request->only(['phone', 'diachi']));

        return $this->success(null, 'Cập nhật thành công');
    }

    /**
     * Upload teacher avatar.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        return $this->success($this->avatarHandler->upload($request, true), 'Cập nhật ảnh đại diện thành công');
    }

    /**
     * Change teacher password.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        if (!$this->handler->changePassword(
            $teacher,
            $request->input('current_password'),
            $request->input('new_password')
        )) {
            return $this->error('Mật khẩu hiện tại không đúng', 422);
        }

        return $this->success(null, 'Đổi mật khẩu thành công');
    }

    /**
     * Get homework list for grading.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function homeworkList(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->gradingHandler->getHomeworkList($teacher));
    }

    /**
     * Get submissions for a homework.
     *
     * @param Request $request
     * @param int $hwId
     *
     * @return JsonResponse
     */
    public function homeworkSubmissions(Request $request, int $hwId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $classId = $request->input('class_id') ? (int)$request->input('class_id') : null;
        $data = $this->gradingHandler->getSubmissions($hwId, $teacher, $classId);

        if (!$data) {
            return $this->error('Bài tập không tồn tại hoặc không có quyền', 404);
        }

        return $this->success($data);
    }

    /**
     * Grade a submission.
     *
     * @param Request $request
     * @param int $submitId
     *
     * @return JsonResponse
     */
    public function gradeSubmission(Request $request, int $submitId): JsonResponse
    {
        $request->validate([
            'score' => 'required|numeric|min:0',
            'feedback' => 'nullable|string|max:2000',
            'publish' => 'nullable|boolean',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $result = $this->gradingHandler->gradeSubmission(
            $teacher,
            $submitId,
            (float)$request->input('score'),
            $request->input('feedback'),
            $request->boolean('publish')
        );

        if ('forbidden' === $result) {
            return $this->error('Bạn không có quyền chấm bài nộp này', 403);
        }

        if ('ok' !== $result) {
            return $this->error('Không tìm thấy bài nộp', 404);
        }

        return $this->success(null, 'Đã chấm điểm');
    }

    /**
     * Get quiz list for marking.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function quizMarkingList(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->gradingHandler->getQuizMarkingList($teacher));
    }

    /**
     * Get quiz attempts for marking.
     *
     * @param Request $request
     * @param int $quizId
     *
     * @return JsonResponse
     */
    public function quizAttempts(Request $request, int $quizId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->gradingHandler->getQuizAttempts($quizId, $teacher));
    }

    /**
     * Get student list for a class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function studentList(Request $request, int $classId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $data = $this->handler->getStudentList($teacher, $classId);

        if (!$data) {
            return $this->error('Không tìm thấy lớp hoặc không có quyền', 404);
        }

        return $this->success($data);
    }

    /**
     * Get teacher notifications.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function notifications(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->handler->getNotifications($teacher));
    }

    /**
     * Get class statistics (attendance, grades, homework overview).
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function classStats(Request $request, int $classId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $stats = $this->handler->getClassStats($teacher, $classId);

        if (!$stats) {
            return $this->error('Không tìm thấy lớp hoặc không có quyền', 404);
        }

        return $this->success($stats);
    }

    /**
     * Send notification to a class.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function sendNotification(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:2000',
            'center_lhp_id' => 'required|integer',
            'target' => 'nullable|in:all_students,specific',
            'masv' => 'nullable|string',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $sent = $this->handler->sendNotification($teacher, $request->all());

        if (!$sent) {
            return $this->error('Bạn không có quyền gửi thông báo cho lớp học này', 403);
        }

        return $this->success(null, 'Đã gửi thông báo');
    }

    /**
     * Batch save attendance for a class on a date.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function batchAttendance(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
            'records' => 'required|array|min:1',
            'records.*.masv' => 'required|string',
            'records.*.status' => 'required|in:present,absent,late,excused',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $count = $this->handler->batchAttendance(
            $teacher,
            $classId,
            $request->input('date'),
            $request->input('records')
        );

        if (null === $count) {
            return $this->error('Bạn không có quyền điểm danh lớp học này', 403);
        }

        return $this->success(['saved' => $count], "Đã lưu điểm danh {$count} sinh viên");
    }

    /**
     * Update final score for a student in a class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function updateFinalScore(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'masv' => 'required|string',
            'score' => 'required|numeric|min:0|max:10',
            'note' => 'nullable|string|max:500',
        ]);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        $result = $this->handler->updateFinalScore(
            $teacher,
            $classId,
            $request->input('masv'),
            $request->input('score'),
            $request->input('note')
        );

        if ('forbidden' === $result) {
            return $this->error('Bạn không có quyền cập nhật điểm cho lớp học này', 403);
        }

        if ('ok' !== $result) {
            return $this->error('Không tìm thấy sinh viên trong lớp', 404);
        }

        return $this->success(null, 'Đã cập nhật điểm');
    }

    /**
     * Get teaching history/schedule summary.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function teachingHistory(Request $request): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Không có quyền giảng viên', 403);
        }

        return $this->success($this->handler->getTeachingHistory($teacher));
    }

    /**
     * Get discussions for a class (GV view with moderation tools).
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function classDiscussions(Request $request, int $classId): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Unauthorized', 403);
        }

        $data = $this->handler->getClassDiscussions($teacher, $classId);

        if (!$data) {
            return $this->error('Không tìm thấy lớp hoặc không có quyền', 404);
        }

        return $this->success($data);
    }

    /**
     * Pin or unpin a discussion.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function pinDiscussion(Request $request, int $id): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Unauthorized', 403);
        }

        $result = $this->handler->toggleDiscussionPin($teacher, $id);

        if ('forbidden' === $result['status']) {
            return $this->error('Bạn không có quyền thao tác thảo luận này', 403);
        }

        if ('ok' !== $result['status']) {
            return $this->error('Không tìm thấy', 404);
        }

        $newState = (bool)$result['is_pinned'];

        return $this->success(
            ['is_pinned' => $newState],
            $newState ? 'Đã ghim' : 'Đã bỏ ghim'
        );
    }

    /**
     * Mark or unmark a reply as the answer.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function markAnswer(Request $request, int $id): JsonResponse
    {
        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Unauthorized', 403);
        }

        $result = $this->handler->toggleReplyAnswer($teacher, $id);

        if ('forbidden' === $result['status']) {
            return $this->error('Bạn không có quyền thao tác thảo luận này', 403);
        }

        if ('ok' !== $result['status']) {
            return $this->error('Không tìm thấy', 404);
        }

        $newState = (bool)$result['is_answer'];

        return $this->success(
            ['is_answer' => $newState],
            $newState ? 'Đã đánh dấu câu trả lời' : 'Đã bỏ đánh dấu'
        );
    }

    /**
     * GV reply to a discussion.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function replyDiscussion(Request $request, int $id): JsonResponse
    {
        $request->validate(['body' => 'required|string|max:5000']);

        $teacher = $this->getTeacher($request);

        if (!$teacher) {
            return $this->error('Unauthorized', 403);
        }

        $result = $this->handler->replyDiscussion($teacher, $id, $request->input('body'));

        if ('forbidden' === $result['status']) {
            return $this->error('Bạn không có quyền trả lời thảo luận này', 403);
        }

        if ('ok' !== $result['status']) {
            return $this->error('Không tìm thấy thảo luận', 404);
        }

        return $this->success(['id' => $result['id']], 'Đã trả lời');
    }

    /**
     * Get AppTeacher from authenticated user.
     *
     * @param Request $request
     *
     * @return AppTeacher|null
     */
    private function getTeacher(Request $request): ?AppTeacher
    {
        $user = $request->user();

        if (!$user->currentAccessToken()->can('role:teacher')) {
            return null;
        }

        if ($user instanceof AppTeacher) {
            return $user;
        }

        /** @var AppTeacher|null $teacher */
        $teacher = AppTeacher::where('email', $user->email)->first();

        return $teacher;
    }
}

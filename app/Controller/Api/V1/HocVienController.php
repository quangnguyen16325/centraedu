<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\HocVienApiHandler;
use App\Handler\Api\MobileDiscoveryHandler;
use App\Handler\Api\ProfileAvatarHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HocVienController extends ApiController
{
    public function __construct(
        private readonly HocVienApiHandler $handler,
        private readonly MobileDiscoveryHandler $discoveryHandler,
        private readonly ProfileAvatarHandler $avatarHandler
    ) {
    }

    /**
     * Get student dashboard.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function dashboard(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getDashboard($masv));
    }

    /**
     * Get enrolled courses.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function khoaHocList(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getKhoaHocList($masv));
    }

    /**
     * Get course detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function khoaHocDetail(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $data = $this->handler->getKhoaHocDetail($id, $masv);

        if (!$data) {
            return $this->error('Khóa học không tồn tại', 404);
        }

        return $this->success($data);
    }

    /**
     * Get enrolled classes.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function lopHocList(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getLopHocList($masv));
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
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $data = $this->handler->getClassDetail($id, $masv);

        if (!$data) {
            return $this->error('Lớp học không tồn tại hoặc bạn chưa được đăng ký', 404);
        }

        return $this->success($data);
    }

    /**
     * Download a session material.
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
        return $this->handler->downloadSessionMaterial($request, $sessionId, $materialId);
    }

    /**
     * Get class curriculum.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function vaoHoc(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $data = $this->handler->getVaoHoc($id, $masv);

        if (!$data) {
            return $this->error('Bạn chưa được đăng ký lớp học này', 403);
        }

        return $this->success($data);
    }

    /**
     * Mark lesson as completed.
     *
     * @param Request $request
     * @param int $lessonId
     *
     * @return JsonResponse
     */
    public function markLessonComplete(Request $request, int $lessonId): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $this->handler->markLegacyLessonCompleted($masv, $lessonId);

        return $this->success(null, 'Đã đánh dấu hoàn thành');
    }

    /**
     * Get schedule.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function lichHoc(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getLichHoc(
            $masv,
            $request->input('from'),
            $request->input('to')
        ));
    }

    /**
     * Get notifications.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function notifications(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getNotifications(
            $masv,
            (int)$request->input('page', 1)
        ));
    }

    /**
     * Mark notification as read.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function markNotificationRead(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        if (!$this->handler->markNotificationRead($masv, $id)) {
            return $this->error('Không tìm thấy thông báo hoặc không có quyền', 404);
        }

        return $this->success(null, 'Đã đánh dấu đã đọc');
    }

    /**
     * Get student profile.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function profile(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $profile = $this->handler->getProfile($masv);

        if (!$profile) {
            return $this->error('Không tìm thấy hồ sơ', 404);
        }

        return $this->success($profile);
    }

    /**
     * Get student certificates.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function certificates(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getCertificates($masv));
    }

    /**
     * Submit or update a course review.
     *
     * @param Request $request
     * @param int $khoaHocId
     *
     * @return JsonResponse
     */
    public function submitReview(Request $request, int $khoaHocId): JsonResponse
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $this->handler->submitCourseReview(
            $masv,
            $khoaHocId,
            (int)$request->input('rating'),
            $request->input('comment')
        );

        return $this->success(null, 'Đã gửi đánh giá');
    }

    /**
     * Delete review for a course.
     *
     * @param Request $request
     * @param int $khoaHocId
     *
     * @return JsonResponse
     */
    public function deleteReview(Request $request, int $khoaHocId): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $deleted = $this->handler->deleteCourseReview($masv, $khoaHocId);

        if (!$deleted) {
            return $this->error('Không tìm thấy đánh giá để xóa', 404);
        }

        return $this->success(null, 'Đã xóa đánh giá thành công');
    }

    /**
     * Toggle wishlist for a course.
     *
     * @param Request $request
     * @param int $khoaHocId
     *
     * @return JsonResponse
     */
    public function toggleWishlist(Request $request, int $khoaHocId): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $result = $this->handler->toggleWishlist($masv, $khoaHocId);

        return $this->success(['wishlisted' => $result['wishlisted']], $result['message']);
    }

    /**
     * Get wishlist.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function wishlist(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getWishlist($masv));
    }

    /**
     * Update student profile.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'ngaysinh' => 'nullable|date',
            'gioitinh' => 'nullable|in:nam,nu,khac',
            'diachi' => 'nullable|string|max:500',
        ]);

        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $this->handler->updateProfile(
            $masv,
            $request->only(['name', 'phone', 'ngaysinh', 'gioitinh', 'diachi']),
            $request->has('gioitinh')
        );

        return $this->success(null, 'Cập nhật thành công');
    }

    /**
     * Change password.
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

        $changed = $this->handler->changePassword(
            $request->user(),
            (string)$request->input('current_password'),
            (string)$request->input('new_password')
        );

        if (!$changed) {
            return $this->error('Mật khẩu hiện tại không đúng', 422);
        }

        return $this->success(null, 'Đổi mật khẩu thành công');
    }

    /**
     * Search across courses, classes, homework.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        return $this->success($this->discoveryHandler->search($request));
    }

    /**
     * Get program filters available in the student's search scope.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function categories(Request $request): JsonResponse
    {
        return $this->success($this->discoveryHandler->categories($request));
    }

    /**
     * Get popular search keywords.
     *
     * @return JsonResponse
     */
    public function popularSearches(): JsonResponse
    {
        return $this->success($this->discoveryHandler->popularSearches());
    }

    /**
     * Upload avatar image.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        return $this->success($this->avatarHandler->upload($request), 'Cập nhật ảnh đại diện thành công');
    }

    /**
     * Get learning progress overview.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function learningProgress(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getLearningProgress($masv));
    }

    /**
     * Get class leaderboard.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function leaderboard(Request $request, int $classId): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $data = $this->handler->getClassLeaderboard($masv, $classId);

        if (null === $data) {
            return $this->error('Bạn không thuộc lớp học này', 403);
        }

        return $this->success($data);
    }

    /**
     * Get attendance history for student.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function attendanceHistory(Request $request, int $classId): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getAttendanceHistory($masv, $classId));
    }

    /**
     * Get final grades for all enrolled classes.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function finalGrades(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getFinalGrades($masv));
    }

    /**
     * Check-in via QR code.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function qrCheckin(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $qrToken = (string)$request->input('qr_token', '');
        $result = $this->handler->qrCheckin($masv, $classId, $qrToken);

        if (!$result['ok']) {
            return $this->error($result['message'], $result['status']);
        }

        return $this->success(null, $result['message']);
    }

    /**
     * Submit session feedback.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function submitFeedback(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'tags' => 'nullable|array',
            'comment' => 'nullable|string|max:1000',
        ]);

        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $this->handler->submitSessionFeedback(
            $masv,
            $classId,
            (int)$request->input('rating'),
            (array)$request->input('tags', []),
            $request->input('comment')
        );

        return $this->success(null, 'Cảm ơn bạn đã đánh giá!');
    }

    /**
     * Extract masv from authenticated user.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function getMasv(Request $request): ?string
    {
        return $request->user()->masv ?? null;
    }
}

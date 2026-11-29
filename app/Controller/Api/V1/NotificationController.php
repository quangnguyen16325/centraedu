<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\NotificationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends ApiController
{
    public function __construct(
        private readonly NotificationHandler $handler
    ) {
    }

    /**
     * Get user notifications.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';

        $data = $this->handler->getUserNotifications($role, $user->id);

        return $this->success($data);
    }

    /**
     * Mark a notification as read.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function markRead(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';

        $this->handler->markRead($id, $role, $user->id);

        return $this->success(null, 'Đã đọc');
    }

    /**
     * Mark all notifications as read.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';

        $count = $this->handler->markAllRead($role, $user->id);

        return $this->success(['marked' => $count], 'Đã đọc tất cả');
    }

    /**
     * Get unread count.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';

        return $this->success([
            'unread_count' => $this->handler->getUnreadCount($role, $user->id),
        ]);
    }

    /**
     * Send test push notification to current user.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function testPush(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';
        $result = $this->handler->sendTestPush($role, $user->id);

        return $this->success($result, 'Test push đã gửi');
    }

    /**
     * Admin or assigned teacher broadcast push notification.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function broadcast(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'body' => 'required|string|max:500',
            'target' => 'required|in:all_students,all_teachers,class',
            'class_id' => 'nullable|integer|required_if:target,class',
        ]);

        $user = $request->user();
        $token = $user?->currentAccessToken();
        $isAdmin = ($token && $token->can('role:admin')) || !empty(session('emailadmin'));
        $isTeacher = $token && $token->can('role:teacher');

        if (!$isAdmin && !$isTeacher) {
            return $this->error('Chỉ quản trị viên hoặc giảng viên mới có thể gửi thông báo', 403);
        }

        $title = (string)$request->input('title');
        $body = (string)$request->input('body');
        $target = (string)$request->input('target');

        if ('class' === $target) {
            $classId = (int)$request->input('class_id');

            if (!$isAdmin && !$this->handler->teacherOwnsClass($classId, (int)$user->id)) {
                return $this->error('Bạn không có quyền gửi thông báo cho lớp học này', 403);
            }

            $result = $this->handler->sendClassAnnouncement(
                $classId,
                $user->id,
                $title,
                $body
            );
        } else {
            if (!$isAdmin) {
                return $this->error('Chỉ quản trị viên mới có quyền gửi thông báo toàn hệ thống', 403);
            }

            $topic = 'all_teachers' === $target ? 'teachers' : 'students';
            $result = $this->handler->broadcastToTopic($topic, $title, $body);
        }

        return $this->success($result, 'Đã gửi thông báo');
    }

    /**
     * Push stats (admin only).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();
        $token = $user?->currentAccessToken();
        $isAdmin = ($token && $token->can('role:admin')) || !empty(session('emailadmin'));

        if (!$isAdmin) {
            return $this->error('Chỉ quản trị viên mới có quyền xem thống kê thông báo', 403);
        }

        return $this->success($this->handler->getPushStats());
    }
}

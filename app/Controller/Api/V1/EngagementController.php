<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\EngagementApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EngagementController extends ApiController
{
    public function __construct(
        private readonly EngagementApiHandler $handler
    ) {
    }

    /**
     * Get current streak and history.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function streak(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getStreak($masv));
    }

    /**
     * Daily check-in.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkin(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $result = $this->handler->checkin($masv);

        return $this->success($result['data'], $result['message']);
    }

    /**
     * Get achievements list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function achievements(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getAchievements($masv));
    }

    /**
     * Get notes list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function notesList(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success([
            'notes' => $this->handler->getNotes($masv, $request->input('lesson_id'), $request->input('class_id')),
        ]);
    }

    /**
     * Create a note.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function createNote(Request $request): JsonResponse
    {
        $request->validate([
            'content' => 'required|string|max:2000',
            'lesson_id' => 'nullable|integer',
            'class_id' => 'nullable|integer',
            'timestamp_sec' => 'nullable|integer|min:0',
        ]);

        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $id = $this->handler->createNote($masv, $request->only(['content', 'lesson_id', 'class_id', 'timestamp_sec']));

        return $this->success(['id' => $id], 'Đã lưu ghi chú');
    }

    /**
     * Update a note.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function updateNote(Request $request, int $id): JsonResponse
    {
        $request->validate(['content' => 'required|string|max:2000']);

        $masv = (string)$this->getMasv($request);
        $updated = $this->handler->updateNote($id, $masv, (string)$request->input('content'));

        return $updated
            ? $this->success(null, 'Đã cập nhật')
            : $this->error('Không tìm thấy ghi chú', 404);
    }

    /**
     * Delete a note.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function deleteNote(Request $request, int $id): JsonResponse
    {
        $this->handler->deleteNote($id, (string)$this->getMasv($request));

        return $this->success(null, 'Đã xóa ghi chú');
    }

    /**
     * Get bookmarks list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function bookmarksList(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success(['bookmarks' => $this->handler->getBookmarks($masv)]);
    }

    /**
     * Toggle bookmark a lesson.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function toggleBookmark(Request $request): JsonResponse
    {
        $request->validate([
            'lesson_id' => 'required|integer',
            'class_id' => 'nullable|integer',
        ]);

        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $result = $this->handler->toggleBookmark($masv, (int)$request->input('lesson_id'), $request->input('class_id'));

        return $this->success(['bookmarked' => $result['bookmarked']], $result['message']);
    }

    /**
     * Get discussion threads for a class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function discussions(Request $request, int $classId): JsonResponse
    {
        return $this->success([
            'discussions' => $this->handler->getDiscussions($classId, $request->input('lesson_id')),
        ]);
    }

    /**
     * Create a discussion thread.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function createDiscussion(Request $request, int $classId): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:5000',
            'lesson_id' => 'nullable|integer',
        ]);

        $id = $this->handler->createDiscussion($classId, $this->getMasv($request), $request->only(['title', 'body', 'lesson_id']));

        return $this->success(['id' => $id], 'Đã tạo câu hỏi');
    }

    /**
     * Get replies for a discussion.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function replies(int $id): JsonResponse
    {
        $data = $this->handler->getDiscussionWithReplies($id);

        if (null === $data) {
            return $this->error('Không tìm thấy bài thảo luận', 404);
        }

        return $this->success($data);
    }

    /**
     * Post a reply to a discussion.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function reply(Request $request, int $id): JsonResponse
    {
        $request->validate(['body' => 'required|string|max:5000']);

        $replyId = $this->handler->createReply($id, $this->getMasv($request), (string)$request->input('body'));

        return $this->success(['id' => $replyId], 'Đã trả lời');
    }

    /**
     * Vote on a discussion or reply.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function vote(Request $request): JsonResponse
    {
        $request->validate([
            'type' => 'required|in:discussion,reply',
            'id' => 'required|integer',
            'value' => 'required|in:-1,1',
        ]);

        $result = $this->handler->vote(
            (string)$this->getMasv($request),
            (string)$request->input('type'),
            (int)$request->input('id'),
            (int)$request->input('value')
        );

        return $this->success(['voted' => $result['voted']], $result['message']);
    }

    /**
     * Get XP leaderboard.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function leaderboard(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $period = (string)$request->input('period', 'all');

        return $this->success($this->handler->getLeaderboard($masv, $period));
    }

    /**
     * Get masv from request.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function getMasv(Request $request): ?string
    {
        $user = $request->user();

        return $user->masv ?? null;
    }
}

<?php

namespace App\Handler\Api;

use App\Service\FcmService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotificationHandler
{
    public function __construct(
        private readonly FcmService $fcm
    ) {
    }

    /**
     * Send push and store in-app notification for discussion reply.
     *
     * @param int $discussionId
     * @param string $replierName
     * @param string $replyBody
     *
     * @return void
     */
    public function onDiscussionReply(int $discussionId, string $replierName, string $replyBody): void
    {
        $discussion = DB::table('table_center_discussions')->find($discussionId);
        if (!$discussion) {
            return;
        }

        $title = 'Câu trả lời mới';
        $body = "{$replierName} đã trả lời: \"{$discussion->title}\"";

        if ($discussion->author_masv) {
            $student = DB::table('table_sinhvien')
                ->where('masv', $discussion->author_masv)
                ->first();

            if ($student) {
                $this->storeNotification('student', $student->id, 'discussion_reply', $title, $body, [
                    'discussion_id' => $discussionId,
                    'class_id' => $discussion->center_lhp_id,
                ]);

                $this->fcm->sendToUser('student', $student->id, $title, $body, [
                    'type' => 'discussion_reply',
                    'discussion_id' => (string) $discussionId,
                    'screen' => '/hv/discussion/' . $discussion->center_lhp_id,
                ]);
            }
        }

        $this->logPush('discussion_reply', $title, $body, 'user', $discussion->author_masv ? [$discussion->author_masv] : []);
    }

    /**
     * Send push when teacher pins a discussion.
     *
     * @param int $discussionId
     *
     * @return void
     */
    public function onDiscussionPinned(int $discussionId): void
    {
        $discussion = DB::table('table_center_discussions')->find($discussionId);
        if (!$discussion) {
            return;
        }

        $title = '📌 Bài viết đã được ghim';
        $body = "\"{$discussion->title}\" đã được GV ghim trong lớp.";

        $this->fcm->sendToClass((int) $discussion->center_lhp_id, $title, $body, [
            'type' => 'discussion_pinned',
            'discussion_id' => (string) $discussionId,
            'screen' => '/hv/discussion/' . $discussion->center_lhp_id,
        ]);

        $this->storeClassNotifications((int) $discussion->center_lhp_id, 'discussion_pinned', $title, $body, [
            'discussion_id' => $discussionId,
        ]);
    }

    /**
     * Send push when a reply is marked as best answer.
     *
     * @param int $replyId
     *
     * @return void
     */
    public function onAnswerMarked(int $replyId): void
    {
        $reply = DB::table('table_center_discussion_replies')->find($replyId);
        if (!$reply || !$reply->author_masv) {
            return;
        }

        $discussion = DB::table('table_center_discussions')->find($reply->discussion_id);
        if (!$discussion) {
            return;
        }

        $title = '✅ Câu trả lời tốt nhất!';
        $body = "Câu trả lời của bạn trong \"{$discussion->title}\" đã được chọn là câu trả lời tốt nhất.";

        $student = DB::table('table_sinhvien')
            ->where('masv', $reply->author_masv)
            ->first();

        if ($student) {
            $this->storeNotification('student', $student->id, 'answer_marked', $title, $body, [
                'discussion_id' => $reply->discussion_id,
            ]);

            $this->fcm->sendToUser('student', $student->id, $title, $body, [
                'type' => 'answer_marked',
                'discussion_id' => (string) $reply->discussion_id,
                'screen' => '/hv/discussion/' . $discussion->center_lhp_id,
            ]);
        }
    }

    /**
     * Send push when student earns a new achievement.
     *
     * @param string $masv
     * @param string $achievementName
     * @param string $icon
     * @param int $xpReward
     *
     * @return void
     */
    public function onAchievementEarned(string $masv, string $achievementName, string $icon, int $xpReward): void
    {
        $student = DB::table('table_sinhvien')->where('masv', $masv)->first();
        if (!$student) {
            return;
        }

        $title = "$icon Huy hiệu mới!";
        $body = "Bạn đã đạt được \"{$achievementName}\" (+{$xpReward} XP)";

        $this->storeNotification('student', $student->id, 'achievement', $title, $body, [
            'xp_reward' => $xpReward,
        ]);

        $this->fcm->sendToUser('student', $student->id, $title, $body, [
            'type' => 'achievement',
            'screen' => '/hv/achievements',
        ]);
    }

    /**
     * Send push for streak milestone.
     *
     * @param string $masv
     * @param int $streakDays
     *
     * @return void
     */
    public function onStreakMilestone(string $masv, int $streakDays): void
    {
        $student = DB::table('table_sinhvien')->where('masv', $masv)->first();
        if (!$student) {
            return;
        }

        $title = "🔥 Streak $streakDays ngày!";
        $body = "Tuyệt vời! Bạn đã học liên tiếp $streakDays ngày. Hãy tiếp tục!";

        $this->storeNotification('student', $student->id, 'streak', $title, $body, [
            'streak_days' => $streakDays,
        ]);

        $this->fcm->sendToUser('student', $student->id, $title, $body, [
            'type' => 'streak',
            'screen' => '/hv/streaks',
        ]);
    }

    /**
     * Send push for class announcement from teacher.
     *
     * @param int $classId
     * @param int $teacherId
     * @param string $title
     * @param string $body
     *
     * @return array
     */
    public function sendClassAnnouncement(int $classId, int $teacherId, string $title, string $body): array
    {
        $result = $this->fcm->sendToClass($classId, $title, $body, [
            'type' => 'announcement',
            'class_id' => (string) $classId,
            'screen' => '/hv/notifications',
        ]);

        $this->storeClassNotifications($classId, 'announcement', $title, $body, [
            'class_id' => $classId,
        ]);

        $this->logPush('announcement', $title, $body, 'class', [$classId], 'teacher', $teacherId, $result);

        return $result;
    }

    /**
     * Send push when new homework is assigned.
     *
     * @param int $classId
     * @param string $homeworkTitle
     * @param string $deadline
     *
     * @return void
     */
    public function onHomeworkAssigned(int $classId, string $homeworkTitle, string $deadline): void
    {
        $title = '📝 Bài tập mới';
        $body = "{$homeworkTitle} — Hạn nộp: {$deadline}";

        $this->fcm->sendToClass($classId, $title, $body, [
            'type' => 'homework',
            'class_id' => (string) $classId,
            'screen' => '/hv/assignments',
        ]);

        $this->storeClassNotifications($classId, 'homework', $title, $body, [
            'class_id' => $classId,
        ]);
    }

    /**
     * Send push when quiz is published.
     *
     * @param int $classId
     * @param string $quizTitle
     * @param int $durationMinutes
     *
     * @return void
     */
    public function onQuizPublished(int $classId, string $quizTitle, int $durationMinutes): void
    {
        $title = '📋 Quiz mới';
        $body = "{$quizTitle} ({$durationMinutes} phút)";

        $this->fcm->sendToClass($classId, $title, $body, [
            'type' => 'quiz',
            'class_id' => (string) $classId,
            'screen' => '/hv/assignments',
        ]);

        $this->storeClassNotifications($classId, 'quiz', $title, $body, [
            'class_id' => $classId,
        ]);
    }

    /**
     * Send streak reminder to all students who haven't checked in today.
     *
     * @return int
     */
    public function sendStreakReminders(): int
    {
        $checkedToday = DB::table('table_center_streaks')
            ->where('check_date', now()->toDateString())
            ->pluck('masv')
            ->toArray();

        $activeStudents = DB::table('table_center_device_tokens')
            ->where('user_type', 'student')
            ->pluck('user_id')
            ->unique()
            ->toArray();

        $studentsWithMasv = DB::table('table_sinhvien')
            ->whereIn('id', $activeStudents)
            ->whereNotIn('masv', $checkedToday)
            ->pluck('id')
            ->toArray();

        if (empty($studentsWithMasv)) {
            return 0;
        }

        $title = '🔥 Đừng mất streak!';
        $body = 'Hãy check-in hôm nay để giữ chuỗi streak của bạn!';

        $result = $this->fcm->sendToUsers('student', $studentsWithMasv, $title, $body, [
            'type' => 'streak_reminder',
            'screen' => '/hv/streaks',
        ]);

        $this->logPush('streak_reminder', $title, $body, 'batch', $studentsWithMasv, null, null, $result);

        return $result['sent'] ?? 0;
    }

    /**
     * Store in-app notification for a user.
     *
     * @param string $userType
     * @param int $userId
     * @param string $type
     * @param string $title
     * @param string $body
     * @param array $data
     *
     * @return void
     */
    public function storeNotification(string $userType, int $userId, string $type, string $title, string $body, array $data = []): void
    {
        DB::table('table_center_notifications')->insert([
            'user_type' => $userType,
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => json_encode($data),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get notifications for a user.
     *
     * @param string $userType
     * @param int $userId
     * @param int $limit
     *
     * @return array
     */
    public function getUserNotifications(string $userType, int $userId, int $limit = 50): array
    {
        $notifications = DB::table('table_center_notifications')
            ->where('user_type', $userType)
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        $unread = DB::table('table_center_notifications')
            ->where('user_type', $userType)
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        return [
            'notifications' => $notifications,
            'unread_count' => $unread,
        ];
    }

    /**
     * Mark notification as read.
     *
     * @param int $notificationId
     * @param string $userType
     * @param int $userId
     *
     * @return bool
     */
    public function markRead(int $notificationId, string $userType, int $userId): bool
    {
        return DB::table('table_center_notifications')
            ->where('id', $notificationId)
            ->where('user_type', $userType)
            ->where('user_id', $userId)
            ->update(['read_at' => now()]) > 0;
    }

    /**
     * Mark all notifications as read for a user.
     *
     * @param string $userType
     * @param int $userId
     *
     * @return int
     */
    public function markAllRead(string $userType, int $userId): int
    {
        return DB::table('table_center_notifications')
            ->where('user_type', $userType)
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Count unread push notifications for a user.
     *
     * @param string $userType
     * @param int $userId
     *
     * @return int
     */
    public function getUnreadCount(string $userType, int $userId): int
    {
        return DB::table('table_center_notifications')
            ->where('user_type', $userType)
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Send a test push notification to the current user.
     *
     * @param string $userType
     * @param int $userId
     *
     * @return array
     */
    public function sendTestPush(string $userType, int $userId): array
    {
        return $this->fcm->sendToUser(
            $userType,
            $userId,
            '🔔 Test Notification',
            'Push notification đang hoạt động!',
            ['type' => 'test', 'screen' => '/hv']
        );
    }

    /**
     * Check whether a teacher is assigned to a class.
     *
     * @param int $classId
     * @param int $teacherId
     *
     * @return bool
     */
    public function teacherOwnsClass(int $classId, int $teacherId): bool
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->where(static function ($q) use ($teacherId): void {
                $q->where('id_gv', $teacherId)->orWhere('id_gv2', $teacherId);
            })
            ->exists();
    }

    /**
     * Broadcast a push notification to an FCM topic.
     *
     * @param string $topic
     * @param string $title
     * @param string $body
     *
     * @return array
     */
    public function broadcastToTopic(string $topic, string $title, string $body): array
    {
        $sent = $this->fcm->sendToTopic($topic, $title, $body, [
            'type' => 'broadcast',
            'screen' => '/hv/notifications',
        ]);

        return ['sent' => $sent ? 1 : 0];
    }

    /**
     * Get aggregate device token and push log stats.
     *
     * @return array
     */
    public function getPushStats(): array
    {
        $totalTokens = DB::table('table_center_device_tokens')->count();
        $androidTokens = DB::table('table_center_device_tokens')->where('platform', 'android')->count();
        $iosTokens = DB::table('table_center_device_tokens')->where('platform', 'ios')->count();

        $recentPushes = DB::table('table_center_push_logs')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        $todaySent = DB::table('table_center_push_logs')
            ->whereDate('created_at', today())
            ->sum('sent_count');

        return [
            'total_devices' => $totalTokens,
            'android' => $androidTokens,
            'ios' => $iosTokens,
            'today_sent' => $todaySent,
            'recent_pushes' => $recentPushes,
        ];
    }

    private function storeClassNotifications(int $classId, string $type, string $title, string $body, array $data = []): void
    {
        $masvs = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->pluck('masv')
            ->toArray();

        $studentIds = DB::table('table_sinhvien')
            ->whereIn('masv', $masvs)
            ->pluck('id')
            ->toArray();

        $rows = [];
        $now = now();
        foreach ($studentIds as $sid) {
            $rows[] = [
                'user_type' => 'student',
                'user_id' => $sid,
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'data' => json_encode($data),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($rows)) {
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('table_center_notifications')->insert($chunk);
            }
        }
    }

    private function logPush(string $type, string $title, string $body, string $targetType, array $targetIds, ?string $senderType = null, ?int $senderId = null, ?array $result = null): void
    {
        try {
            DB::table('table_center_push_logs')->insert([
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'target_type' => $targetType,
                'target_ids' => json_encode($targetIds),
                'sent_count' => $result['sent'] ?? 0,
                'failed_count' => $result['failed'] ?? 0,
                'status' => 'sent',
                'sender_type' => $senderType,
                'sender_id' => $senderId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('FCM log failed', ['error' => $e->getMessage()]);
        }
    }
}

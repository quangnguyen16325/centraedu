<?php

namespace App\Handler\Api;

use App\Repository\Api\EngagementApiRepository;
use Illuminate\Support\Collection;

class EngagementApiHandler
{
    public function __construct(
        private readonly EngagementApiRepository $repository
    ) {
    }

    /**
     * Get current streak overview and recent history for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStreak(string $masv): array
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $todayRecord = $this->repository->findStreakByDate($masv, $today);
        $lastRecord = $this->repository->findLatestStreak($masv);

        $currentStreak = 0;

        if ($lastRecord && ($lastRecord->check_date === $today || $lastRecord->check_date === $yesterday)) {
            $currentStreak = $lastRecord->streak_count;
        }

        return [
            'checked_in_today' => null !== $todayRecord,
            'current_streak' => $currentStreak,
            'total_xp' => $this->repository->getTotalStreakXp($masv),
            'history' => $this->repository->getStreakHistory($masv),
        ];
    }

    /**
     * Perform daily check-in and grant eligible streak achievements.
     *
     * @param string $masv
     *
     * @return array
     */
    public function checkin(string $masv): array
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $existing = $this->repository->findStreakByDate($masv, $today);

        if ($existing) {
            return [
                'data' => [
                    'streak_count' => $existing->streak_count,
                    'xp_earned' => $existing->xp_earned,
                    'already_checked_in' => true,
                ],
                'message' => 'Bạn đã check-in hôm nay rồi',
            ];
        }

        $yesterdayRecord = $this->repository->findStreakByDate($masv, $yesterday);
        $newStreak = $yesterdayRecord ? $yesterdayRecord->streak_count + 1 : 1;
        $xp = min(10 + ($newStreak - 1) * 5, 100);

        $this->repository->insertStreak([
            'masv' => $masv,
            'check_date' => $today,
            'streak_count' => $newStreak,
            'xp_earned' => $xp,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newAchievements = $this->checkStreakAchievements($masv, $newStreak);

        return [
            'data' => [
                'streak_count' => $newStreak,
                'xp_earned' => $xp,
                'new_achievements' => $newAchievements,
            ],
            'message' => "Check-in thành công! Streak: {$newStreak} ngày",
        ];
    }

    /**
     * Get all achievements and student earning status.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getAchievements(string $masv): array
    {
        $all = $this->repository->getActiveAchievements();
        $earned = $this->repository->getEarnedAchievementsByStudent($masv);
        $totalXp = $this->repository->getTotalStreakXp($masv);

        return [
            'total_xp' => $totalXp,
            'earned_count' => $earned->count(),
            'total_count' => $all->count(),
            'achievements' => $all->map(fn ($achievement) => [
                'id' => $achievement->id,
                'code' => $achievement->code,
                'name' => $achievement->name,
                'description' => $achievement->description,
                'icon' => $achievement->icon,
                'category' => $achievement->category,
                'xp_reward' => $achievement->xp_reward,
                'earned' => $earned->has($achievement->id),
                'earned_at' => $earned->get($achievement->id),
            ])->values(),
        ];
    }

    /**
     * Get notes list for a student.
     *
     * @param string $masv
     * @param mixed $lessonId
     * @param mixed $classId
     *
     * @return Collection
     */
    public function getNotes(string $masv, mixed $lessonId = null, mixed $classId = null): Collection
    {
        return $this->repository->getNotes($masv, $lessonId, $classId);
    }

    /**
     * Create a note for a student.
     *
     * @param string $masv
     * @param array $input
     *
     * @return int
     */
    public function createNote(string $masv, array $input): int
    {
        return $this->repository->createNote([
            'masv' => $masv,
            'lesson_id' => $input['lesson_id'] ?? null,
            'center_lhp_id' => $input['class_id'] ?? null,
            'timestamp_sec' => $input['timestamp_sec'] ?? null,
            'content' => $input['content'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update a student note.
     *
     * @param int $id
     * @param string $masv
     * @param string $content
     *
     * @return bool
     */
    public function updateNote(int $id, string $masv, string $content): bool
    {
        return $this->repository->updateNote($id, $masv, $content) > 0;
    }

    /**
     * Soft-delete a student note.
     *
     * @param int $id
     * @param string $masv
     *
     * @return void
     */
    public function deleteNote(int $id, string $masv): void
    {
        $this->repository->softDeleteNote($id, $masv);
    }

    /**
     * Get bookmarked lessons for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getBookmarks(string $masv): Collection
    {
        return $this->repository->getBookmarks($masv);
    }

    /**
     * Toggle lesson bookmark state for a student.
     *
     * @param string $masv
     * @param int $lessonId
     * @param mixed $classId
     *
     * @return array
     */
    public function toggleBookmark(string $masv, int $lessonId, mixed $classId = null): array
    {
        $existing = $this->repository->findBookmark($masv, $lessonId);

        if ($existing) {
            $this->repository->deleteBookmark((int)$existing->id);

            return ['bookmarked' => false, 'message' => 'Đã bỏ bookmark'];
        }

        $this->repository->insertBookmark([
            'masv' => $masv,
            'lesson_id' => $lessonId,
            'center_lhp_id' => $classId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['bookmarked' => true, 'message' => 'Đã bookmark'];
    }

    /**
     * Get class discussions optionally filtered by lesson.
     *
     * @param int $classId
     * @param mixed $lessonId
     *
     * @return Collection
     */
    public function getDiscussions(int $classId, mixed $lessonId = null): Collection
    {
        return $this->repository->getDiscussions($classId, $lessonId);
    }

    /**
     * Create a new discussion thread.
     *
     * @param int $classId
     * @param string|null $masv
     * @param array $input
     *
     * @return int
     */
    public function createDiscussion(int $classId, ?string $masv, array $input): int
    {
        return $this->repository->createDiscussion([
            'center_lhp_id' => $classId,
            'lesson_id' => $input['lesson_id'] ?? null,
            'author_masv' => $masv,
            'title' => $input['title'],
            'body' => $input['body'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get a discussion thread with all active replies.
     *
     * @param int $discussionId
     *
     * @return array|null
     */
    public function getDiscussionWithReplies(int $discussionId): ?array
    {
        $discussion = $this->repository->findDiscussionById($discussionId);

        if (!$discussion) {
            return null;
        }

        return [
            'discussion' => $discussion,
            'replies' => $this->repository->getDiscussionReplies($discussionId),
        ];
    }

    /**
     * Create a reply to a discussion thread.
     *
     * @param int $discussionId
     * @param string|null $masv
     * @param string $body
     *
     * @return int
     */
    public function createReply(int $discussionId, ?string $masv, string $body): int
    {
        return $this->repository->createDiscussionReply($discussionId, [
            'discussion_id' => $discussionId,
            'author_masv' => $masv,
            'body' => $body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Toggle or cast a vote on a discussion or reply.
     *
     * @param string $masv
     * @param string $type
     * @param int $targetId
     * @param int $value
     *
     * @return array
     */
    public function vote(string $masv, string $type, int $targetId, int $value): array
    {
        $table = 'discussion' === $type
            ? 'table_center_discussions'
            : 'table_center_discussion_replies';

        $existing = $this->repository->findVote($table, $targetId, $masv);

        if ($existing) {
            if ((int)$existing->value === $value) {
                $this->repository->removeVote((int)$existing->id, $table, $targetId, $value);

                return ['voted' => 0, 'message' => 'Đã bỏ vote'];
            }

            $this->repository->flipVote((int)$existing->id, $table, $targetId, $value);

            return ['voted' => $value, 'message' => 'Đã đổi vote'];
        }

        $this->repository->insertVote($table, $targetId, $masv, $value);

        return ['voted' => $value, 'message' => $value > 0 ? 'Đã upvote' : 'Đã downvote'];
    }

    /**
     * Build the XP leaderboard payload for a student and time period.
     *
     * @param string $masv
     * @param string $period
     *
     * @return array
     */
    public function getLeaderboard(string $masv, string $period = 'all'): array
    {
        $allStudents = $this->repository->getAllStudentsXpRanking($period);
        $myRank = null;
        $myXp = 0;

        foreach ($allStudents as $index => $student) {
            if ($student->masv === $masv) {
                $myRank = $index + 1;
                $myXp = (int)$student->xp;

                break;
            }
        }

        $topStudents = $this->repository->getTopStudentsXpLeaderboard($period, 10);

        $leaderboard = $topStudents->map(fn ($student, $index) => [
            'rank' => $index + 1,
            'masv' => $student->masv,
            'name' => trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')),
            'avatar' => $student->avatar_url,
            'xp' => (int)$student->xp,
            'is_me' => $student->masv === $masv,
        ])->values();

        return [
            'my_rank' => $myRank,
            'my_xp' => $myXp,
            'leaderboard' => $leaderboard,
        ];
    }

    /**
     * Check and award milestone streak achievements for a student.
     *
     * @param string $masv
     * @param int $streak
     *
     * @return array
     */
    private function checkStreakAchievements(string $masv, int $streak): array
    {
        $milestones = [3 => 'streak_3', 7 => 'streak_7', 30 => 'streak_30'];
        $newAchievements = [];

        foreach ($milestones as $days => $code) {
            if ($streak < $days) {
                continue;
            }

            $achievement = $this->repository->findAchievementByCode($code);

            if (!$achievement) {
                continue;
            }

            if ($this->repository->hasEarnedAchievement($masv, (int)$achievement->id)) {
                continue;
            }

            $this->repository->insertUserAchievement([
                'masv' => $masv,
                'achievement_id' => $achievement->id,
                'earned_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $newAchievements[] = [
                'code' => $code,
                'name' => $achievement->name,
                'icon' => $achievement->icon,
                'xp_reward' => $achievement->xp_reward,
            ];
        }

        return $newAchievements;
    }
}

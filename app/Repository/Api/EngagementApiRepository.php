<?php

namespace App\Repository\Api;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EngagementApiRepository
{
    /**
     * Find a student's streak record for a given date.
     *
     * @param string $masv
     * @param string $date
     *
     * @return object|null
     */
    public function findStreakByDate(string $masv, string $date): ?object
    {
        return DB::table('table_center_streaks')
            ->where('masv', $masv)
            ->where('check_date', $date)
            ->first();
    }

    /**
     * Find a student's most recent streak record.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findLatestStreak(string $masv): ?object
    {
        return DB::table('table_center_streaks')
            ->where('masv', $masv)
            ->orderBy('check_date', 'desc')
            ->first();
    }

    /**
     * Sum total streak XP earned by a student.
     *
     * @param string $masv
     *
     * @return int
     */
    public function getTotalStreakXp(string $masv): int
    {
        return (int)DB::table('table_center_streaks')
            ->where('masv', $masv)
            ->sum('xp_earned');
    }

    /**
     * Get recent streak history for a student.
     *
     * @param string $masv
     * @param int $limit
     *
     * @return Collection
     */
    public function getStreakHistory(string $masv, int $limit = 30): Collection
    {
        return DB::table('table_center_streaks')
            ->where('masv', $masv)
            ->orderBy('check_date', 'desc')
            ->limit($limit)
            ->get(['check_date', 'streak_count', 'xp_earned']);
    }

    /**
     * Insert a daily streak check-in record.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertStreak(array $data): void
    {
        DB::table('table_center_streaks')->insert($data);
    }

    /**
     * Get all active achievements ordered by category.
     *
     * @return Collection
     */
    public function getActiveAchievements(): Collection
    {
        return DB::table('table_center_achievements')
            ->where('is_active', 1)
            ->orderBy('category')
            ->get();
    }

    /**
     * Get earned achievement timestamps keyed by achievement ID.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getEarnedAchievementsByStudent(string $masv): Collection
    {
        return DB::table('table_center_user_achievements')
            ->where('masv', $masv)
            ->pluck('earned_at', 'achievement_id');
    }

    /**
     * Find an achievement definition by code.
     *
     * @param string $code
     *
     * @return object|null
     */
    public function findAchievementByCode(string $code): ?object
    {
        return DB::table('table_center_achievements')
            ->where('code', $code)
            ->first();
    }

    /**
     * Check whether a student has earned an achievement.
     *
     * @param string $masv
     * @param int $achievementId
     *
     * @return bool
     */
    public function hasEarnedAchievement(string $masv, int $achievementId): bool
    {
        return DB::table('table_center_user_achievements')
            ->where('masv', $masv)
            ->where('achievement_id', $achievementId)
            ->exists();
    }

    /**
     * Record a newly earned student achievement.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertUserAchievement(array $data): void
    {
        DB::table('table_center_user_achievements')->insert($data);
    }

    /**
     * Get notes for a student filtered optionally by lesson or class.
     *
     * @param string $masv
     * @param mixed $lessonId
     * @param mixed $classId
     * @param int $limit
     *
     * @return Collection
     */
    public function getNotes(string $masv, mixed $lessonId = null, mixed $classId = null, int $limit = 100): Collection
    {
        $query = DB::table('table_center_notes')
            ->where('masv', $masv)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc');

        if ($lessonId) {
            $query->where('lesson_id', $lessonId);
        }

        if ($classId) {
            $query->where('center_lhp_id', $classId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Create a note record and return its ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function createNote(array $data): int
    {
        return DB::table('table_center_notes')->insertGetId($data);
    }

    /**
     * Update a student's note content.
     *
     * @param int $id
     * @param string $masv
     * @param string $content
     *
     * @return int
     */
    public function updateNote(int $id, string $masv, string $content): int
    {
        return DB::table('table_center_notes')
            ->where('id', $id)
            ->where('masv', $masv)
            ->whereNull('deleted_at')
            ->update([
                'content' => $content,
                'updated_at' => now(),
            ]);
    }

    /**
     * Soft-delete a student's note.
     *
     * @param int $id
     * @param string $masv
     *
     * @return void
     */
    public function softDeleteNote(int $id, string $masv): void
    {
        DB::table('table_center_notes')
            ->where('id', $id)
            ->where('masv', $masv)
            ->update(['deleted_at' => now()]);
    }

    /**
     * Get lesson bookmarks for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getBookmarks(string $masv): Collection
    {
        return DB::table('table_center_bookmarks AS b')
            ->leftJoin('table_center_lesson_contents AS l', 'b.lesson_id', '=', 'l.id')
            ->where('b.masv', $masv)
            ->select('b.id', 'b.lesson_id', 'b.center_lhp_id', 'l.tieu_de AS lesson_title', 'b.created_at')
            ->orderBy('b.created_at', 'desc')
            ->get();
    }

    /**
     * Find a student bookmark for a lesson.
     *
     * @param string $masv
     * @param int $lessonId
     *
     * @return object|null
     */
    public function findBookmark(string $masv, int $lessonId): ?object
    {
        return DB::table('table_center_bookmarks')
            ->where('masv', $masv)
            ->where('lesson_id', $lessonId)
            ->first();
    }

    /**
     * Delete a bookmark by identifier.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteBookmark(int $id): void
    {
        DB::table('table_center_bookmarks')->where('id', $id)->delete();
    }

    /**
     * Insert a lesson bookmark.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertBookmark(array $data): void
    {
        DB::table('table_center_bookmarks')->insert($data);
    }

    /**
     * Get discussion threads for a class and optional lesson.
     *
     * @param int $classId
     * @param mixed $lessonId
     * @param int $limit
     *
     * @return Collection
     */
    public function getDiscussions(int $classId, mixed $lessonId = null, int $limit = 50): Collection
    {
        $query = DB::table('table_center_discussions')
            ->where('center_lhp_id', $classId)
            ->whereNull('deleted_at');

        if ($lessonId) {
            $query->where('lesson_id', $lessonId);
        }

        return $query->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Create a discussion thread and return its ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function createDiscussion(array $data): int
    {
        return DB::table('table_center_discussions')->insertGetId($data);
    }

    /**
     * Find an active discussion thread by identifier.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findDiscussionById(int $id): ?object
    {
        return DB::table('table_center_discussions')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * Get active replies for a discussion thread.
     *
     * @param int $discussionId
     *
     * @return Collection
     */
    public function getDiscussionReplies(int $discussionId): Collection
    {
        return DB::table('table_center_discussion_replies')
            ->where('discussion_id', $discussionId)
            ->whereNull('deleted_at')
            ->orderBy('is_answer', 'desc')
            ->orderBy('votes', 'desc')
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Create a discussion reply and increment parent reply count.
     *
     * @param int $discussionId
     * @param array $data
     *
     * @return int
     */
    public function createDiscussionReply(int $discussionId, array $data): int
    {
        $replyId = DB::table('table_center_discussion_replies')->insertGetId($data);

        DB::table('table_center_discussions')
            ->where('id', $discussionId)
            ->increment('reply_count');

        return $replyId;
    }

    /**
     * Find an existing vote on a voteable target by student.
     *
     * @param string $table
     * @param int $targetId
     * @param string $masv
     *
     * @return object|null
     */
    public function findVote(string $table, int $targetId, string $masv): ?object
    {
        return DB::table('table_center_discussion_votes')
            ->where('voteable_type', $table)
            ->where('voteable_id', $targetId)
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Delete a vote record and adjust target vote count.
     *
     * @param int $voteId
     * @param string $table
     * @param int $targetId
     * @param int $value
     *
     * @return void
     */
    public function removeVote(int $voteId, string $table, int $targetId, int $value): void
    {
        DB::table('table_center_discussion_votes')->where('id', $voteId)->delete();
        DB::table($table)->where('id', $targetId)->decrement('votes', $value);
    }

    /**
     * Flip a vote value and adjust target vote count.
     *
     * @param int $voteId
     * @param string $table
     * @param int $targetId
     * @param int $value
     *
     * @return void
     */
    public function flipVote(int $voteId, string $table, int $targetId, int $value): void
    {
        DB::table('table_center_discussion_votes')
            ->where('id', $voteId)
            ->update(['value' => $value, 'updated_at' => now()]);
        DB::table($table)->where('id', $targetId)->increment('votes', $value * 2);
    }

    /**
     * Insert a new vote and adjust target vote count.
     *
     * @param string $table
     * @param int $targetId
     * @param string $masv
     * @param int $value
     *
     * @return void
     */
    public function insertVote(string $table, int $targetId, string $masv, int $value): void
    {
        DB::table('table_center_discussion_votes')->insert([
            'voteable_type' => $table,
            'voteable_id' => $targetId,
            'masv' => $masv,
            'value' => $value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table($table)->where('id', $targetId)->increment('votes', $value);
    }

    /**
     * Get ranked student XP rows for a leaderboard period.
     *
     * @param string $period
     *
     * @return Collection
     */
    public function getAllStudentsXpRanking(string $period): Collection
    {
        return DB::table('table_sinhvien AS sv')
            ->leftJoin('table_center_streaks AS s', function ($join) use ($period) {
                $join->on(DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('s.masv COLLATE utf8mb4_unicode_ci'));

                if ('week' === $period) {
                    $join->where('s.check_date', '>=', now()->startOfWeek()->toDateString());
                } elseif ('month' === $period) {
                    $join->where('s.check_date', '>=', now()->startOfMonth()->toDateString());
                }
            })
            ->select('sv.masv', DB::raw('COALESCE(SUM(s.xp_earned), 0) as xp'))
            ->groupBy('sv.masv')
            ->orderByDesc('xp')
            ->orderBy('sv.masv')
            ->get();
    }

    /**
     * Get top students with profile details for a leaderboard period.
     *
     * @param string $period
     * @param int $limit
     *
     * @return Collection
     */
    public function getTopStudentsXpLeaderboard(string $period, int $limit = 10): Collection
    {
        return DB::table('table_sinhvien AS sv')
            ->leftJoin('table_center_streaks AS s', function ($join) use ($period) {
                $join->on(DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('s.masv COLLATE utf8mb4_unicode_ci'));

                if ('week' === $period) {
                    $join->where('s.check_date', '>=', now()->startOfWeek()->toDateString());
                } elseif ('month' === $period) {
                    $join->where('s.check_date', '>=', now()->startOfMonth()->toDateString());
                }
            })
            ->select(
                'sv.masv',
                'sv.hodem',
                'sv.ten',
                'sv.avatar_url',
                DB::raw('COALESCE(SUM(s.xp_earned), 0) as xp')
            )
            ->groupBy('sv.masv', 'sv.hodem', 'sv.ten', 'sv.avatar_url')
            ->orderByDesc('xp')
            ->orderBy('sv.masv')
            ->limit($limit)
            ->get();
    }
}

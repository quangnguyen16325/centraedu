<?php

namespace App\Services\Center;

use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CenterXpService
{
    private const VIDEO_SOURCE = 'video';
    private const LIVE_SOURCE = 'live';
    private const QUIZ_SOURCE = 'quiz';
    private const EXAM_SOURCE = 'exam';
    private const HOMEWORK_SOURCE = 'homework';
    private const REWARD_SOURCE = 'reward';

    /**
     * Sync XP events from learning activity tables.
     *
     * @param string $source
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function sync(string $source = 'all', ?string $from = null, ?string $to = null): array
    {
        $range = $this->buildDateRange($from, $to);
        $sources = $this->normalizeSources($source);
        $result = [
            'video' => 0,
            'live' => 0,
            'test' => 0,
            'homework' => 0,
            'students' => 0,
        ];
        $affectedMasv = [];

        if (in_array('video', $sources, true)) {
            $syncResult = $this->syncVideoEvents($range['from'], $range['to']);
            $result['video'] = $syncResult['count'];
            $affectedMasv = array_merge($affectedMasv, $syncResult['masv']);
        }

        if (in_array('live', $sources, true)) {
            $syncResult = $this->syncLiveEvents($range['from'], $range['to']);
            $result['live'] = $syncResult['count'];
            $affectedMasv = array_merge($affectedMasv, $syncResult['masv']);
        }

        if (in_array('test', $sources, true)) {
            $syncResult = $this->syncTestEvents($range['from'], $range['to']);
            $result['test'] = $syncResult['count'];
            $affectedMasv = array_merge($affectedMasv, $syncResult['masv']);
        }

        if (in_array('homework', $sources, true)) {
            $syncResult = $this->syncHomeworkEvents($range['from'], $range['to']);
            $result['homework'] = $syncResult['count'];
            $affectedMasv = array_merge($affectedMasv, $syncResult['masv']);
        }

        $affectedMasv = array_values(array_unique(array_filter($affectedMasv)));

        foreach ($affectedMasv as $masv) {
            $this->refreshStudentTotals($masv);
        }

        $result['students'] = count($affectedMasv);

        return $result;
    }

    /**
     * Close one leaderboard period and award configured rewards.
     *
     * @param string $periodType
     * @param string|null $date
     *
     * @return array
     */
    public function closeLeaderboard(string $periodType = 'week', ?string $date = null): array
    {
        $period = $this->resolveClosingPeriod($periodType, $date);
        $this->sync('all', $period['start']->toDateString(), $period['end']->toDateString());

        $closingId = DB::table('table_center_leaderboard_closings')->updateOrInsert(
            [
                'period_type' => $periodType,
                'period_start' => $period['start']->toDateString(),
                'period_end' => $period['end']->toDateString(),
            ],
            [
                'status' => 'closed',
                'closed_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
        $closing = DB::table('table_center_leaderboard_closings')
            ->where('period_type', $periodType)
            ->where('period_start', $period['start']->toDateString())
            ->where('period_end', $period['end']->toDateString())
            ->first();

        if (!$closing) {
            return ['closing_id' => null, 'awarded' => 0, 'period' => $periodType, 'updated' => $closingId];
        }

        if (DB::table('table_center_leaderboard_rewards')->where('closing_id', (int)$closing->id)->exists()) {
            return [
                'closing_id' => (int)$closing->id,
                'awarded' => 0,
                'period' => $periodType,
                'period_start' => $period['start']->toDateString(),
                'period_end' => $period['end']->toDateString(),
            ];
        }

        $topStudents = $this->getTopStudentsForPeriod($period['start'], $period['end'], 3);
        $awarded = 0;

        foreach ($topStudents as $student) {
            $this->awardRank((int)$closing->id, $periodType, $student);
            $awarded++;
        }

        return [
            'closing_id' => (int)$closing->id,
            'awarded' => $awarded,
            'period' => $periodType,
            'period_start' => $period['start']->toDateString(),
            'period_end' => $period['end']->toDateString(),
        ];
    }

    /**
     * Get top students for an exact closing period.
     *
     * @param Carbon $start
     * @param Carbon $end
     * @param int $limit
     *
     * @return array
     */
    private function getTopStudentsForPeriod(Carbon $start, Carbon $end, int $limit): array
    {
        $rows = DB::table('table_center_xp_events')
            ->whereBetween('earned_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->selectRaw('masv, SUM(points) AS total_points')
            ->groupBy('masv')
            ->orderByDesc('total_points')
            ->orderBy('masv')
            ->limit($limit)
            ->get();

        return $rows->map(fn ($row, $index) => [
            'rank' => $index + 1,
            'masv' => $row->masv,
            'total_points' => (int)$row->total_points,
        ])->all();
    }

    /**
     * Sync completed video progress events.
     *
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    private function syncVideoEvents(?Carbon $from, ?Carbon $to): array
    {
        if (!Schema::hasTable('table_center_progress')) {
            return ['count' => 0, 'masv' => []];
        }

        $query = DB::table('table_center_progress')
            ->where('completed', 1)
            ->whereNotNull('masv')
            ->whereIn('content_type', ['lesson', 'video', 'bg']);
        $this->applyRange($query, 'updated_at', $from, $to);

        return $this->syncRows($query->get(), self::VIDEO_SOURCE, 15, 'updated_at');
    }

    /**
     * Sync live attendance events.
     *
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    private function syncLiveEvents(?Carbon $from, ?Carbon $to): array
    {
        if (!Schema::hasTable('table_center_diemdanh')) {
            return ['count' => 0, 'masv' => []];
        }

        $query = DB::table('table_center_diemdanh')
            ->whereIn('trang_thai', ['present', '1', 1])
            ->whereNotNull('masv');
        $this->applyRange($query, Schema::hasColumn('table_center_diemdanh', 'ngay') ? 'ngay' : 'updated_at', $from, $to);

        return $this->syncRows($query->get(), self::LIVE_SOURCE, 10, Schema::hasColumn('table_center_diemdanh', 'ngay') ? 'ngay' : 'updated_at');
    }

    /**
     * Sync quiz and exam attempt events.
     *
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    private function syncTestEvents(?Carbon $from, ?Carbon $to): array
    {
        $quiz = $this->syncQuizEvents($from, $to);
        $exam = $this->syncExamEvents($from, $to);

        return [
            'count' => $quiz['count'] + $exam['count'],
            'masv' => array_merge($quiz['masv'], $exam['masv']),
        ];
    }

    /**
     * Sync quiz attempt events.
     *
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    private function syncQuizEvents(?Carbon $from, ?Carbon $to): array
    {
        if (!Schema::hasTable('table_center_quiz_attempt')) {
            return ['count' => 0, 'masv' => []];
        }

        $query = DB::table('table_center_quiz_attempt AS attempt')
            ->leftJoin('table_center_quiz AS content', 'content.id', '=', 'attempt.quiz_id')
            ->where('attempt.status', 'submitted')
            ->whereNotNull('attempt.masv')
            ->select('attempt.*', 'content.center_lhp_id', 'content.total_score');
        $this->applyRange($query, 'attempt.submitted_at', $from, $to);
        $rows = $query->get();
        $count = 0;
        $masv = [];

        foreach ($rows as $row) {
            $points = $this->calculateAttemptPoints($row, 2, 10, self::QUIZ_SOURCE);
            $count += $this->writeXpEvent($row, self::QUIZ_SOURCE, $points, 'submitted_at');
            $masv[] = (string)$row->masv;
        }

        return ['count' => $count, 'masv' => $masv];
    }

    /**
     * Sync exam attempt events.
     *
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    private function syncExamEvents(?Carbon $from, ?Carbon $to): array
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return ['count' => 0, 'masv' => []];
        }

        $query = DB::table('table_center_exam_attempt AS attempt')
            ->leftJoin('table_center_exam AS content', 'content.id', '=', 'attempt.exam_id')
            ->whereIn('attempt.status', ['submitted', 'graded'])
            ->whereNotNull('attempt.masv')
            ->select('attempt.*', 'content.center_lhp_id', 'content.total_score');
        $this->applyRange($query, 'attempt.submitted_at', $from, $to);
        $rows = $query->get();
        $count = 0;
        $masv = [];

        foreach ($rows as $row) {
            $points = $this->calculateAttemptPoints($row, 4, 20, self::EXAM_SOURCE);
            $count += $this->writeXpEvent($row, self::EXAM_SOURCE, $points, 'submitted_at');
            $masv[] = (string)$row->masv;
        }

        return ['count' => $count, 'masv' => $masv];
    }

    /**
     * Sync homework submission events.
     *
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    private function syncHomeworkEvents(?Carbon $from, ?Carbon $to): array
    {
        if (!Schema::hasTable('table_center_bai_tap_nop') || !Schema::hasTable('table_center_bai_tap')) {
            return ['count' => 0, 'masv' => []];
        }

        $query = DB::table('table_center_bai_tap_nop AS attempt')
            ->leftJoin('table_center_bai_tap AS content', 'content.id', '=', 'attempt.bai_tap_id')
            ->whereNotNull('attempt.masv')
            ->whereNotNull('attempt.ngay_nop')
            ->whereIn('attempt.submit_status', ['submitted', 'pending_manual', 'auto_graded', 'fully_graded', 'published'])
            ->select([
                'attempt.id',
                'attempt.bai_tap_id AS content_id',
                'attempt.masv',
                'attempt.ngay_nop',
                'attempt.created_at',
                'attempt.updated_at',
                DB::raw('COALESCE(attempt.center_lhp_id, content.center_lhp_id) AS center_lhp_id'),
                DB::raw('COALESCE(attempt.final_score, attempt.peer_final_score, attempt.diem, attempt.auto_score, attempt.manual_score, 0) AS score'),
                DB::raw('COALESCE(NULLIF(attempt.max_score, 0), NULLIF(content.total_score, 0), 10) AS total_score'),
                DB::raw('attempt.submit_status AS status'),
            ]);
        $this->applyRange($query, 'attempt.ngay_nop', $from, $to);
        $rows = $query->get();
        $count = 0;
        $masv = [];

        foreach ($rows as $row) {
            $points = $this->calculateAttemptPoints($row, 2, 10, self::HOMEWORK_SOURCE);
            $count += $this->writeXpEvent($row, self::HOMEWORK_SOURCE, $points, 'ngay_nop');
            $masv[] = (string)$row->masv;
        }

        return ['count' => $count, 'masv' => $masv];
    }

    /**
     * Sync rows with fixed XP points.
     *
     * @param Collection $rows
     * @param string $sourceType
     * @param int $points
     * @param string $dateColumn
     *
     * @return array
     */
    private function syncRows(Collection $rows, string $sourceType, int $points, string $dateColumn): array
    {
        $count = 0;
        $masv = [];

        foreach ($rows as $row) {
            $count += $this->writeXpEvent($row, $sourceType, $points, $dateColumn);
            $masv[] = (string)$row->masv;
        }

        return ['count' => $count, 'masv' => $masv];
    }

    /**
     * Write one XP event idempotently.
     *
     * @param object $row
     * @param string $sourceType
     * @param int $points
     * @param string $dateColumn
     *
     * @return int
     */
    private function writeXpEvent(object $row, string $sourceType, int $points, string $dateColumn): int
    {
        if (!Schema::hasTable('table_center_xp_events') || empty($row->id) || empty($row->masv)) {
            return 0;
        }

        $earnedAt = $this->resolveEarnedAt($row, $dateColumn);
        $payload = [
            'masv' => (string)$row->masv,
            'center_lhp_id' => $row->center_lhp_id ? (int)$row->center_lhp_id : null,
            'source_type' => $sourceType,
            'source_id' => (int)$row->id,
            'points' => max(0, $points),
            'earned_at' => $earnedAt,
            'meta_json' => json_encode($this->buildEventMeta($row, $sourceType), JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $exists = DB::table('table_center_xp_events')
            ->where('source_type', $sourceType)
            ->where('source_id', (int)$row->id)
            ->where('masv', (string)$row->masv)
            ->exists();

        try {
            DB::table('table_center_xp_events')->updateOrInsert(
                [
                    'source_type' => $sourceType,
                    'source_id' => (int)$row->id,
                    'masv' => (string)$row->masv,
                ],
                $payload
            );
        } catch (UniqueConstraintViolationException) {
            DB::table('table_center_xp_events')
                ->where('source_type', $sourceType)
                ->where('source_id', (int)$row->id)
                ->where('masv', (string)$row->masv)
                ->update($payload);

            return 0;
        }

        return $exists ? 0 : 1;
    }

    /**
     * Refresh one student XP totals.
     *
     * @param string $masv
     *
     * @return void
     */
    private function refreshStudentTotals(string $masv): void
    {
        if (!Schema::hasTable('table_center_xp_totals') || !Schema::hasTable('table_center_xp_events')) {
            return;
        }

        $events = DB::table('table_center_xp_events')
            ->where('masv', $masv)
            ->selectRaw('source_type, SUM(points) AS points')
            ->groupBy('source_type')
            ->pluck('points', 'source_type');
        $videoXp = (int)($events[self::VIDEO_SOURCE] ?? 0);
        $liveXp = (int)($events[self::LIVE_SOURCE] ?? 0);
        $testXp = (int)($events[self::QUIZ_SOURCE] ?? 0)
            + (int)($events[self::EXAM_SOURCE] ?? 0)
            + (int)($events[self::HOMEWORK_SOURCE] ?? 0);
        $rewardXp = (int)($events[self::REWARD_SOURCE] ?? 0);

        DB::table('table_center_xp_totals')->updateOrInsert(
            ['masv' => $masv],
            [
                'video_xp' => $videoXp,
                'live_xp' => $liveXp,
                'test_xp' => $testXp,
                'reward_xp' => $rewardXp,
                'total_xp' => $videoXp + $liveXp + $testXp + $rewardXp,
                'last_synced_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Award one student rank.
     *
     * @param int $closingId
     * @param string $periodType
     * @param array $student
     *
     * @return void
     */
    private function awardRank(int $closingId, string $periodType, array $student): void
    {
        $rank = (int)$student['rank'];
        $config = DB::table('table_center_reward_configs')
            ->where('period_type', $periodType)
            ->where('rank', $rank)
            ->where('is_active', 1)
            ->first();
        $achievement = $this->awardAchievement(
            (string)$student['masv'],
            $config->achievement_code ?? $this->defaultAchievementCodeForPeriod($periodType)
        );
        $coupon = $this->awardCoupon($closingId, $rank, (string)$student['masv'], $config->coupon_template_code ?? null);
        $status = $coupon ? 'badge_and_voucher' : 'badge_only';

        DB::table('table_center_leaderboard_rewards')->updateOrInsert(
            ['closing_id' => $closingId, 'masv' => (string)$student['masv']],
            [
                'rank' => $rank,
                'xp_total' => (int)$student['total_points'],
                'achievement_code' => $achievement['code'],
                'achievement_id' => $achievement['id'],
                'coupon_code' => $coupon['code'] ?? null,
                'coupon_id' => $coupon['id'] ?? null,
                'reward_status' => $status,
                'awarded_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Award one achievement if configured.
     *
     * @param string $masv
     * @param string|null $achievementCode
     *
     * @return array
     */
    private function awardAchievement(string $masv, ?string $achievementCode): array
    {
        if (!$achievementCode || !Schema::hasTable('table_center_achievements') || !Schema::hasTable('table_center_user_achievements')) {
            return ['id' => null, 'code' => $achievementCode];
        }

        $achievement = DB::table('table_center_achievements')
            ->where('code', $achievementCode)
            ->where('is_active', 1)
            ->first();

        if (!$achievement) {
            return ['id' => null, 'code' => $achievementCode];
        }

        $userAchievement = DB::table('table_center_user_achievements')
            ->where('masv', $masv)
            ->where('achievement_id', $achievement->id)
            ->first();

        if ($userAchievement) {
            $payload = [
                'earned_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('table_center_user_achievements', 'earned_count')) {
                $payload['earned_count'] = ((int)($userAchievement->earned_count ?? 1)) + 1;
            }

            DB::table('table_center_user_achievements')
                ->where('id', $userAchievement->id)
                ->update($payload);
        } else {
            $payload = [
                'earned_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('table_center_user_achievements', 'earned_count')) {
                $payload['earned_count'] = 1;
            }

            DB::table('table_center_user_achievements')->insert([
                'masv' => $masv,
                'achievement_id' => $achievement->id,
            ] + $payload);
        }

        return ['id' => (int)$achievement->id, 'code' => (string)$achievement->code];
    }

    /**
     * Get default achievement code for closing period.
     *
     * @param string $periodType
     *
     * @return string
     */
    private function defaultAchievementCodeForPeriod(string $periodType): string
    {
        return 'month' === $periodType ? 'top3_leaderboard_month' : 'top3_leaderboard_week';
    }

    /**
     * Award a personal coupon from a template.
     *
     * @param int $closingId
     * @param int $rank
     * @param string $masv
     * @param string|null $templateCode
     *
     * @return array|null
     */
    private function awardCoupon(int $closingId, int $rank, string $masv, ?string $templateCode): ?array
    {
        if (!$templateCode || !Schema::hasTable('table_center_coupons')) {
            return null;
        }

        $template = DB::table('table_center_coupons')
            ->where('code', strtoupper(trim($templateCode)))
            ->where('is_active', 1)
            ->first();

        if (!$template || !$this->isRewardCouponTemplateAvailable($template)) {
            return null;
        }

        $code = $this->generateRewardCouponCode($closingId, $rank, $masv);
        $existing = DB::table('table_center_coupons')->where('code', $code)->first();

        if ($existing) {
            return ['id' => (int)$existing->id, 'code' => (string)$existing->code, 'updated' => false];
        }

        $payload = [
            'code' => $code,
            'type' => $template->type,
            'value' => $template->value,
            'min_order' => $template->min_order,
            'max_discount' => $template->max_discount,
            'max_uses' => 1,
            'used_count' => 0,
            'starts_at' => now(),
            'expires_at' => now()->addDays(30),
            'is_active' => 1,
            'description' => 'Leaderboard reward from ' . $template->code,
            'apply_scope' => $template->apply_scope ?? 'all',
            'created_by' => 'system:leaderboard',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('table_center_coupons', 'coupon_purpose')) {
            $payload['coupon_purpose'] = 'personal_reward';
        }

        if (Schema::hasColumn('table_center_coupons', 'assigned_masv')) {
            $payload['assigned_masv'] = $masv;
        }

        $couponId = DB::table('table_center_coupons')->insertGetId($payload);
        DB::table('table_center_coupons')->where('id', $template->id)->increment('used_count');
        $coupon = DB::table('table_center_coupons')->where('code', $code)->first();

        return $coupon ? ['id' => (int)$coupon->id, 'code' => (string)$coupon->code, 'updated' => (bool)$couponId] : null;
    }

    /**
     * Check reward coupon template availability.
     *
     * @param object $template
     *
     * @return bool
     */
    private function isRewardCouponTemplateAvailable(object $template): bool
    {
        $now = now();

        if ($template->starts_at && $now->lt($template->starts_at)) {
            return false;
        }

        if ($template->expires_at && $now->gt($template->expires_at)) {
            return false;
        }

        return !((int)$template->max_uses > 0 && (int)$template->used_count >= (int)$template->max_uses);
    }

    /**
     * Generate a private reward coupon code.
     *
     * @param int $closingId
     * @param int $rank
     * @param string $masv
     *
     * @return string
     */
    private function generateRewardCouponCode(int $closingId, int $rank, string $masv): string
    {
        $seed = $closingId . '|' . $rank . '|' . $masv . '|' . config('app.key');
        $token = strtoupper(substr(hash('sha256', $seed), 0, 12));

        return 'EDURA-' . $token;
    }

    /**
     * Calculate XP for one attempt row.
     *
     * @param object $row
     * @param int $weight
     * @param int $bonus
     * @param string $sourceType
     *
     * @return int
     */
    private function calculateAttemptPoints(object $row, int $weight, int $bonus, string $sourceType): int
    {
        $maxScore = (float)($row->total_score ?? $row->total_questions ?? 0);
        $score = (float)($row->score ?? 0);
        $percent = $this->resolveAttemptPercent($score, $maxScore, $sourceType);

        return (int)round(($percent * $weight) + $bonus);
    }

    /**
     * Resolve attempt percent from raw score or stored percent.
     *
     * @param float $score
     * @param float $maxScore
     * @param string $sourceType
     *
     * @return float
     */
    private function resolveAttemptPercent(float $score, float $maxScore, string $sourceType): float
    {
        if ($score <= 0) {
            return 0;
        }

        if (self::EXAM_SOURCE === $sourceType) {
            return min(100, $score);
        }

        if ($maxScore > 0 && $score <= $maxScore) {
            return min(100, ($score / $maxScore) * 100);
        }

        return min(100, $score);
    }

    /**
     * Build event meta payload.
     *
     * @param object $row
     * @param string $sourceType
     *
     * @return array
     */
    private function buildEventMeta(object $row, string $sourceType): array
    {
        return [
            'source_type' => $sourceType,
            'content_id' => $row->content_id ?? null,
            'score' => $row->score ?? null,
            'total_score' => $row->total_score ?? null,
            'status' => $row->status ?? null,
        ];
    }

    /**
     * Resolve earned at value.
     *
     * @param object $row
     * @param string $dateColumn
     *
     * @return string
     */
    private function resolveEarnedAt(object $row, string $dateColumn): string
    {
        $property = str_contains($dateColumn, '.') ? substr($dateColumn, strrpos($dateColumn, '.') + 1) : $dateColumn;
        $value = $row->{$property} ?? $row->updated_at ?? $row->created_at ?? now();

        return Carbon::parse((string)$value)->toDateTimeString();
    }

    /**
     * Resolve closing period dates.
     *
     * @param string $periodType
     * @param string|null $date
     *
     * @return array
     */
    private function resolveClosingPeriod(string $periodType, ?string $date): array
    {
        $base = $date ? Carbon::parse($date) : now();

        if ('month' === $periodType) {
            $target = $date ? $base : $base->copy()->subMonth();

            return [
                'start' => $target->copy()->startOfMonth(),
                'end' => $target->copy()->endOfMonth(),
            ];
        }

        $target = $date ? $base : $base->copy()->subWeek();

        return [
            'start' => $target->copy()->startOfWeek(),
            'end' => $target->copy()->endOfWeek(),
        ];
    }

    /**
     * Build nullable date range.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    private function buildDateRange(?string $from, ?string $to): array
    {
        return [
            'from' => $from ? Carbon::parse($from)->startOfDay() : null,
            'to' => $to ? Carbon::parse($to)->endOfDay() : null,
        ];
    }

    /**
     * Normalize source option.
     *
     * @param string $source
     *
     * @return array
     */
    private function normalizeSources(string $source): array
    {
        if ('all' === $source) {
            return ['video', 'live', 'test', 'homework'];
        }

        return in_array($source, ['video', 'live', 'test', 'homework'], true)
            ? [$source]
            : ['video', 'live', 'test', 'homework'];
    }

    /**
     * Apply optional date range to a query.
     *
     * @param mixed $query
     * @param string $column
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return void
     */
    private function applyRange($query, string $column, ?Carbon $from, ?Carbon $to): void
    {
        if ($from) {
            $query->where($column, '>=', $from);
        }

        if ($to) {
            $query->where($column, '<=', $to);
        }
    }
}

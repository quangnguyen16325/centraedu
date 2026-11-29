<?php

namespace App\Services\Center;

use Illuminate\Support\Facades\Cache;
use App\Repository\Center\CenterLeaderboardRepository;
use App\Constants\CenterXpLeaderboardConstants;

class CenterLeaderboardService
{
    private const CACHE_TTL_MINUTES = 30;
    private const CACHE_VERSION = 'v6';

    public function __construct(
        private readonly CenterLeaderboardRepository $repository
    ) {
    }

    /**
     * Get cached leaderboard payload.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     * @param int $limit
     *
     * @return array
     */
    public function getLeaderboard(string $scope, ?int $scopeId, string $period = CenterXpLeaderboardConstants::PERIOD_ALL, int $limit = CenterXpLeaderboardConstants::TOP_LIMIT): array
    {
        $cacheKey = $this->getCacheKey($scope, $scopeId, $period, $limit);

        return Cache::remember($cacheKey, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->calculateLeaderboard($scope, $scopeId, $period, $limit));
    }

    /**
     * Get cached leaderboard payload for a fixed class list.
     *
     * @param array $classIds
     * @param string $period
     * @param int $limit
     *
     * @return array
     */
    public function getLeaderboardForClasses(array $classIds, string $period = CenterXpLeaderboardConstants::PERIOD_ALL, int $limit = CenterXpLeaderboardConstants::TOP_LIMIT): array
    {
        $classIds = $this->normalizeClassIds($classIds);

        if (empty($classIds)) {
            return $this->emptyPayload();
        }

        $cacheKey = $this->getClassListCacheKey($classIds, $period, $limit);

        return Cache::remember($cacheKey, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->calculateLeaderboard('classes', null, $period, $limit, $classIds));
    }

    /**
     * Refresh leaderboard cache.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     * @param int $limit
     *
     * @return array
     */
    public function refreshLeaderboard(string $scope, ?int $scopeId, string $period = CenterXpLeaderboardConstants::PERIOD_ALL, int $limit = CenterXpLeaderboardConstants::TOP_LIMIT): array
    {
        $payload = $this->calculateLeaderboard($scope, $scopeId, $period, $limit);
        Cache::put($this->getCacheKey($scope, $scopeId, $period, $limit), $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));

        return $payload;
    }

    /**
     * Warm common leaderboard caches.
     *
     * @return int
     */
    public function warmCommonCaches(): int
    {
        $count = 0;

        foreach (['all', CenterXpLeaderboardConstants::PERIOD_MONTH, CenterXpLeaderboardConstants::PERIOD_WEEK, CenterXpLeaderboardConstants::PERIOD_DAY] as $period) {
            $this->refreshLeaderboard('all', null, $period, CenterXpLeaderboardConstants::TOP_LIMIT);
            $count++;
        }

        return $count;
    }

    /**
     * Get current student ranking.
     *
     * @param string $masv
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     *
     * @return array|null
     */
    public function getStudentRank(string $masv, string $scope, ?int $scopeId, string $period = CenterXpLeaderboardConstants::PERIOD_ALL): ?array
    {
        $payload = $this->getLeaderboard($scope, $scopeId, $period, CenterXpLeaderboardConstants::TOP_LIMIT);

        foreach ($payload['all'] as $index => $student) {
            if ((string)$student['masv'] !== $masv) {
                continue;
            }

            $above = $index > 0 ? $payload['all'][$index - 1] : null;
            $student['points_to_next'] = $above ? max(0, (int)$above['total_points'] - (int)$student['total_points'] + 1) : 0;

            return $student;
        }

        return null;
    }

    /**
     * Calculate a shared ranking from batch-loaded learning activity.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     * @param int $limit
     * @param array|null $classIds
     *
     * @return array
     */
    private function calculateLeaderboard(string $scope, ?int $scopeId, string $period, int $limit, ?array $classIds = null): array
    {
        $students = $this->repository->getRankingStudents($scope, $scopeId, $classIds);

        if ($students->isEmpty()) {
            return $this->emptyPayload();
        }

        $activity = $this->repository->getRankingActivity($students->pluck('masv')->all(), $scope, $scopeId, $period, $classIds);
        $usesLedger = $activity['events']->isNotEmpty();
        $ranking = [];

        foreach ($students as $student) {
            $masv = (string)$student->masv;
            $exams = $activity['exam']->get($masv, collect());
            $quizzes = $activity['quiz']->get($masv, collect());
            $homework = $activity['homework']->get($masv, collect());
            $examAvg = round($this->weightedAttemptPercent($exams, CenterXpLeaderboardConstants::SOURCE_EXAM), 1);
            $quizAvg = round($this->weightedAttemptPercent($quizzes, CenterXpLeaderboardConstants::SOURCE_QUIZ), 1);
            $homeworkAvg = round($this->weightedAttemptPercent($homework, CenterXpLeaderboardConstants::SOURCE_HOMEWORK), 1);
            $progress = $activity['progress']->get($masv);
            $completed = (int)($progress->completed ?? 0);
            $total = (int)($progress->total ?? 0);
            $progressPct = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;
            $attendance = (int)($activity['attendance']->get($masv)->attendance_count ?? 0);
            $points = $usesLedger
                ? $this->buildLedgerStats($activity['events']->get($masv, collect()))
                : [
                    'academic_points' => (int)round(($examAvg * 4) + ($quizAvg * 2) + ($homeworkAvg * 2) + ($exams->count() * 20) + ($quizzes->count() * 10) + ($homework->count() * 10)),
                    'diligence_points' => (int)round(($completed * 15) + ($progressPct * 3)),
                    'interaction_points' => $attendance * 10,
                    'reward_points' => 0,
                ];
            $totalPoints = array_sum($points);
            $ranking[] = array_merge($points, [
                'masv' => $masv,
                'hodem' => $student->hodem,
                'ten' => $student->ten,
                'email' => $student->email,
                'avatar_url' => $student->avatar_url ?? null,
                'ten_lop' => $student->ten_lop ?? null,
                'total_points' => $totalPoints,
                'composite' => $totalPoints,
                'exam_avg' => $examAvg,
                'exam_count' => $exams->count(),
                'quiz_avg' => $quizAvg,
                'quiz_count' => $quizzes->count(),
                'homework_avg' => $homeworkAvg,
                'homework_count' => $homework->count(),
                'hw_pct' => $homeworkAvg,
                'progress_pct' => $progressPct,
                'completed_lessons' => $completed,
                'attendance_count' => $attendance,
            ]);
        }

        usort($ranking, fn (array $first, array $second): int => $second['total_points'] <=> $first['total_points'] ?: strcmp((string)$first['masv'], (string)$second['masv']));

        foreach ($ranking as $index => &$student) {
            $student['rank'] = $index + 1;
        }
        unset($student);

        return [
            'top' => array_slice($ranking, 0, $limit),
            'all' => $ranking,
            'updated_at' => now()->format('d/m/Y H:i'),
            'calculation_mode' => $usesLedger ? CenterXpLeaderboardConstants::MODE_LEDGER : CenterXpLeaderboardConstants::MODE_LEGACY,
            'algorithm' => $this->algorithm($usesLedger),
        ];
    }

    /**
     * Sum the four XP components from ledger events.
     *
     * @param iterable $rows
     *
     * @return array
     */
    private function buildLedgerStats(iterable $rows): array
    {
        $points = ['academic_points' => 0, 'diligence_points' => 0, 'interaction_points' => 0, 'reward_points' => 0];

        foreach ($rows as $row) {
            $component = match ($row->source_type) {
                CenterXpLeaderboardConstants::SOURCE_QUIZ, CenterXpLeaderboardConstants::SOURCE_EXAM, CenterXpLeaderboardConstants::SOURCE_HOMEWORK => 'academic_points',
                CenterXpLeaderboardConstants::SOURCE_VIDEO => 'diligence_points',
                CenterXpLeaderboardConstants::SOURCE_LIVE => 'interaction_points',
                CenterXpLeaderboardConstants::SOURCE_REWARD => 'reward_points',
                default => null,
            };

            if (null !== $component) {
                $points[$component] += (int)$row->points;
            }
        }

        return $points;
    }

    /**
     * Describe the active shared scoring algorithm.
     *
     * @param bool $usesLedger
     *
     * @return array
     */
    private function algorithm(bool $usesLedger): array
    {
        return $usesLedger ? [
            'academic' => 'Centralized test XP from submitted quiz/exam/homework attempts',
            'diligence' => 'Centralized video XP from completed lessons',
            'interaction' => 'Centralized live XP from present attendance sessions',
            'reward' => 'Awarded XP from reward events',
        ] : [
            'academic' => 'Exam average x4 + quiz average x2 + homework average x2 + submission bonuses',
            'diligence' => 'Completed videos/lessons x15 + completion percentage x3',
            'interaction' => 'Present online/offline attendance sessions x10',
            'reward' => 'No separate reward XP in legacy calculation',
        ];
    }

    /**
     * Calculate total earned score over total max score by source storage format.
     *
     * @param iterable $rows
     * @param string $sourceType
     *
     * @return float
     */
    private function weightedAttemptPercent(iterable $rows, string $sourceType): float
    {
        $earnedScore = 0.0;
        $maxScore = 0.0;
        $percentTotal = 0.0;
        $percentCount = 0;

        foreach ($rows as $row) {
            $score = (float)($row->score ?? 0);
            $rowMaxScore = (float)($row->total_score ?? 0);
            $percent = $this->resolveAttemptPercent($score, $rowMaxScore, $sourceType);

            if ($rowMaxScore > 0) {
                $earnedScore += (CenterXpLeaderboardConstants::SOURCE_EXAM === $sourceType || $score > $rowMaxScore)
                    ? ($percent / 100) * $rowMaxScore
                    : $score;
                $maxScore += $rowMaxScore;
            } else {
                $percentTotal += $percent;
                $percentCount++;
            }
        }

        if ($maxScore > 0) {
            return min(100.0, ($earnedScore / $maxScore) * 100);
        }

        return $percentCount > 0 ? $percentTotal / $percentCount : 0.0;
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
            return 0.0;
        }

        if (CenterXpLeaderboardConstants::SOURCE_EXAM === $sourceType) {
            return min(100.0, $score);
        }

        if ($maxScore > 0 && $score <= $maxScore) {
            return min(100.0, ($score / $maxScore) * 100);
        }

        return min(100.0, $score);
    }

    /**
     * Get cache key.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     * @param int $limit
     *
     * @return string
     */
    private function getCacheKey(string $scope, ?int $scopeId, string $period, int $limit): string
    {
        return 'center_leaderboard:' . self::CACHE_VERSION . ':' . $scope . ':' . ($scopeId ?: 'all') . ':' . $period . ':' . ($this->repository->getPeriodStart($period)?->format('Ymd') ?? 'all') . ':' . $limit;
    }

    /**
     * Get class list cache key.
     *
     * @param array $classIds
     * @param string $period
     * @param int $limit
     *
     * @return string
     */
    private function getClassListCacheKey(array $classIds, string $period, int $limit): string
    {
        return 'center_leaderboard:' . self::CACHE_VERSION . ':classes:' . md5(implode(',', $classIds)) . ':' . $period . ':' . ($this->repository->getPeriodStart($period)?->format('Ymd') ?? 'all') . ':' . $limit;
    }

    /**
     * Normalize class ids.
     *
     * @param array $classIds
     *
     * @return array
     */
    private function normalizeClassIds(array $classIds): array
    {
        $classIds = array_values(array_unique(array_filter(array_map('intval', $classIds))));
        sort($classIds);

        return $classIds;
    }

    /**
     * Return empty leaderboard payload.
     *
     * @return array
     */
    private function emptyPayload(): array
    {
        return [
            'top' => [],
            'all' => [],
            'updated_at' => now()->format('d/m/Y H:i'),
            'calculation_mode' => CenterXpLeaderboardConstants::MODE_LEGACY,
            'algorithm' => $this->algorithm(false),
        ];
    }
}

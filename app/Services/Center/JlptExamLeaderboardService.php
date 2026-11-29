<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\JlptExamLeaderboardConstants;
use App\Repository\Center\JlptExamLeaderboardRepository;
use Illuminate\Support\Collection;

class JlptExamLeaderboardService
{
    public function __construct(
        private readonly JlptExamLeaderboardRepository $repository
    ) {
    }

    /**
     * Build exam ranking payload for a class.
     *
     * @param object $class
     *
     * @return array
     */
    public function build(object $class): array
    {
        $programIds = $this->resolveProgramIds($class);
        $programs = $this->repository->getProgramsByIds($programIds);

        if (!$this->isJlptClass($programs)) {
            return [
                'available' => false,
                'message' => JlptExamLeaderboardConstants::MESSAGE_NOT_JLPT,
                'ranking' => [],
            ];
        }

        $students = $this->repository->getActiveStudents((int)$class->id);

        if ($students->isEmpty()) {
            return $this->emptyPayload($class, false, JlptExamLeaderboardConstants::MESSAGE_NO_STUDENTS);
        }

        $masvList = $students->pluck('masv')->map(fn ($masv): string => (string)$masv)->all();
        $quizRows = $this->repository->getQuizAttemptRows((int)$class->id, $masvList);
        $examRows = $this->repository->getExamAttemptRows((int)$class->id, $programIds, $masvList);
        $ranking = $this->rankStudents($students, $quizRows, $examRows);
        $hasAttempts = collect($ranking)->contains(
            fn (array $row): bool => $row['quiz_count'] > 0 || $row['test_count'] > 0 || $row['mock_count'] > 0
        );

        return [
            'available' => true,
            'class_name' => (string)($class->ten_lop ?? ''),
            'has_students' => true,
            'has_attempts' => $hasAttempts,
            'empty_message' => $hasAttempts ? '' : JlptExamLeaderboardConstants::MESSAGE_NO_SCORES,
            'formula_note' => JlptExamLeaderboardConstants::FORMULA_NOTE,
            'ranking' => $ranking,
        ];
    }

    /**
     * Build exam leaderboard copy for class-detail views.
     *
     * @return array
     */
    public function getViewCopy(): array
    {
        return [
            'title' => JlptExamLeaderboardConstants::TITLE,
            'formula_note' => JlptExamLeaderboardConstants::FORMULA_NOTE,
            'message_loading' => JlptExamLeaderboardConstants::MESSAGE_LOADING,
            'message_load_error' => JlptExamLeaderboardConstants::MESSAGE_LOAD_ERROR,
            'columns' => [
                JlptExamLeaderboardConstants::COL_RANK,
                JlptExamLeaderboardConstants::COL_STUDENT,
                JlptExamLeaderboardConstants::COL_TEST,
                JlptExamLeaderboardConstants::COL_MOCK,
                JlptExamLeaderboardConstants::COL_POINTS,
            ],
            'you_badge' => JlptExamLeaderboardConstants::YOU_BADGE,
            'message_no_scores' => JlptExamLeaderboardConstants::MESSAGE_NO_SCORES,
            'empty_score' => BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE,
            'tab_key' => JlptExamLeaderboardConstants::TAB_KEY,
            'trophy_icon' => CenterExamResultConstants::ICON_TROPHY,
            'css_path' => JlptExamLeaderboardConstants::CSS_PATH,
            'script_path' => JlptExamLeaderboardConstants::SCRIPT_PATH,
            'top_rank_limit' => JlptExamLeaderboardConstants::TOP_RANK_LIMIT,
            'score_decimals' => JlptExamLeaderboardConstants::SCORE_DECIMALS,
            'score_suffix' => JlptExamLeaderboardConstants::SCORE_SUFFIX,
            'variant' => JlptExamLeaderboardConstants::VARIANT,
        ];
    }

    /**
     * Resolve program ids attached to a class.
     *
     * @param object $class
     *
     * @return array
     */
    public function resolveClassProgramIds(object $class): array
    {
        return $this->resolveProgramIds($class);
    }

    /**
     * Check whether a class belongs to a JLPT program.
     *
     * @param object $class
     *
     * @return bool
     */
    public function classIsJlpt(object $class): bool
    {
        return $this->isJlptClass(
            $this->repository->getProgramsByIds($this->resolveProgramIds($class))
        );
    }

    /**
     * Check whether any linked program is JLPT.
     *
     * @param Collection $programs
     *
     * @return bool
     */
    private function isJlptClass(Collection $programs): bool
    {
        foreach ($programs as $program) {
            if (CenterClassTypeConstants::PROGRAM_LINE_JLPT === CenterClassTypeConstants::resolveFromProgram($program)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Rank enrolled students by quiz and exam results.
     *
     * @param Collection $students
     * @param Collection $quizRows
     * @param Collection $examRows
     *
     * @return array
     */
    private function rankStudents(Collection $students, Collection $quizRows, Collection $examRows): array
    {
        $quizBests = $this->bestPercentsByStudent($quizRows, JlptExamLeaderboardConstants::SOURCE_TYPE_QUIZ);
        $testBests = $this->bestPercentsByStudent(
            $examRows->filter(fn (object $row): bool => !$this->isMockExam($row)),
            JlptExamLeaderboardConstants::SOURCE_TYPE_EXAM
        );
        $mockBests = $this->bestPercentsByStudent(
            $examRows->filter(fn (object $row): bool => $this->isMockExam($row)),
            JlptExamLeaderboardConstants::SOURCE_TYPE_EXAM
        );
        $ranking = [];

        foreach ($students as $student) {
            $ranking[] = $this->buildStudentRow(
                $student,
                $quizBests[(string)$student->masv] ?? [],
                $testBests[(string)$student->masv] ?? [],
                $mockBests[(string)$student->masv] ?? []
            );
        }

        return $this->assignRanks($this->sortRanking($ranking));
    }

    /**
     * Build one ranking row for a student.
     *
     * @param object $student
     * @param array $quizPercents
     * @param array $testPercents
     * @param array $mockPercents
     *
     * @return array
     */
    private function buildStudentRow(
        object $student,
        array $quizPercents,
        array $testPercents,
        array $mockPercents
    ): array {
        $examPercents = array_merge($testPercents, $mockPercents);
        $kiemTraPercents = array_merge($quizPercents, $testPercents);
        $quizAvg = $this->average($quizPercents);
        $examAvg = $this->average($examPercents);
        $quizCount = count($quizPercents);
        $examCount = count($examPercents);

        return [
            'masv' => (string)$student->masv,
            'name' => trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? '')),
            'kiem_tra_avg' => round($this->average($kiemTraPercents), JlptExamLeaderboardConstants::SCORE_DECIMALS),
            'mock_avg' => round($this->average($mockPercents), JlptExamLeaderboardConstants::SCORE_DECIMALS),
            'quiz_count' => $quizCount,
            'test_count' => count($testPercents),
            'mock_count' => count($mockPercents),
            'ranking_points' => (int)round(
                ($examAvg * JlptExamLeaderboardConstants::EXAM_WEIGHT)
                + ($quizAvg * JlptExamLeaderboardConstants::QUIZ_WEIGHT)
                + ($examCount * JlptExamLeaderboardConstants::EXAM_COUNT_BONUS)
                + ($quizCount * JlptExamLeaderboardConstants::QUIZ_COUNT_BONUS)
            ),
        ];
    }

    /**
     * Sort ranking rows by points then scores.
     *
     * @param array $ranking
     *
     * @return array
     */
    private function sortRanking(array $ranking): array
    {
        usort(
            $ranking,
            static function (array $left, array $right): int {
                return $right['ranking_points'] <=> $left['ranking_points']
                    ?: $right['mock_avg'] <=> $left['mock_avg']
                    ?: $right['kiem_tra_avg'] <=> $left['kiem_tra_avg']
                    ?: strcmp((string)$left['masv'], (string)$right['masv']);
            }
        );

        return $ranking;
    }

    /**
     * Assign sequential ranks after sorting.
     *
     * @param array $ranking
     *
     * @return array
     */
    private function assignRanks(array $ranking): array
    {
        foreach ($ranking as $index => &$row) {
            $row['rank'] = $index + 1;
        }
        unset($row);

        return $ranking;
    }

    /**
     * Keep the best percent per content item for each student.
     *
     * @param Collection $rows
     * @param string $sourceType
     *
     * @return array
     */
    private function bestPercentsByStudent(Collection $rows, string $sourceType): array
    {
        $best = [];

        foreach ($rows as $row) {
            $masv = (string)($row->masv ?? '');
            $contentId = (string)($row->content_id ?? '');

            if ('' === $masv || '' === $contentId) {
                continue;
            }

            $percent = $this->resolveAttemptPercent(
                (float)($row->score ?? 0),
                (float)($row->total_score ?? 0),
                $sourceType
            );

            if (!isset($best[$masv][$contentId]) || $percent > $best[$masv][$contentId]) {
                $best[$masv][$contentId] = $percent;
            }
        }

        return $best;
    }

    /**
     * Resolve attempt percent from stored score.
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

        if (JlptExamLeaderboardConstants::SOURCE_TYPE_EXAM === $sourceType) {
            return min(JlptExamLeaderboardConstants::MAX_PERCENT, $score);
        }

        if ($maxScore > 0 && $score <= $maxScore) {
            return min(
                JlptExamLeaderboardConstants::MAX_PERCENT,
                ($score / $maxScore) * JlptExamLeaderboardConstants::MAX_PERCENT
            );
        }

        return min(JlptExamLeaderboardConstants::MAX_PERCENT, $score);
    }

    /**
     * Average numeric values.
     *
     * @param array $values
     *
     * @return float
     */
    private function average(array $values): float
    {
        if ([] === $values) {
            return 0.0;
        }

        return array_sum($values) / count($values);
    }

    /**
     * Check whether an exam row is a mock test.
     *
     * @param object $row
     *
     * @return bool
     */
    private function isMockExam(object $row): bool
    {
        return BaoCaoConstants::EXAM_KIND_MOCK_TEST === (string)($row->exam_kind ?? '');
    }

    /**
     * Resolve program ids attached to a class.
     *
     * @param object $class
     *
     * @return array
     */
    private function resolveProgramIds(object $class): array
    {
        $programIds = [];
        $programs = json_decode((string)($class->programs_json ?? ''), true);

        if (is_array($programs)) {
            foreach ($programs as $program) {
                $programId = is_array($program) ? ($program['id'] ?? null) : $program;

                if (is_numeric($programId)) {
                    $programIds[] = (int)$programId;
                }
            }
        }

        if (!empty($class->program_id)) {
            $programIds[] = (int)$class->program_id;
        }

        return array_values(array_unique(array_filter($programIds)));
    }

    /**
     * Build an empty ranking payload.
     *
     * @param object $class
     * @param bool $hasStudents
     * @param string $emptyMessage
     *
     * @return array
     */
    private function emptyPayload(object $class, bool $hasStudents, string $emptyMessage): array
    {
        return [
            'available' => true,
            'class_name' => (string)($class->ten_lop ?? ''),
            'has_students' => $hasStudents,
            'has_attempts' => false,
            'empty_message' => $emptyMessage,
            'formula_note' => JlptExamLeaderboardConstants::FORMULA_NOTE,
            'ranking' => [],
        ];
    }
}

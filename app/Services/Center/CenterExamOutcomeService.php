<?php

namespace App\Services\Center;

use App\Common\Constant;
use App\Constants\KiemTraCuoiHocPhanConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CenterExamOutcomeService
{
    /**
     * Evaluate an attempt using preloaded questions and section rules.
     *
     * @param object $exam
     * @param Collection $questions
     * @param Collection $examSections
     * @param array $submittedAnswers
     * @param array|null $manualGrades
     *
     * @return array
     */
    public function evaluate(
        object $exam,
        Collection $questions,
        Collection $examSections,
        array $submittedAnswers,
        ?array $manualGrades = null
    ): array {
        $sectionStats = [];

        foreach ($examSections as $section) {
            $sectionCode = trim((string)($section->section_code ?? ''));

            if ('' === $sectionCode) {
                continue;
            }

            $sectionStats[$sectionCode] = [
                'section_code' => $sectionCode,
                'section_name' => (string)($section->section_name ?? $sectionCode),
                'question_bucket' => (string)($section->question_bucket ?? 'objective'),
                'configured_question_count' => (int)($section->question_count ?? 0),
                'pass_question_count' => (int)($section->pass_question_count ?? 0),
                'section_score' => (float)($section->section_score ?? 0),
                'total_questions' => 0,
                'objective_question_count' => 0,
                'objective_correct_count' => 0,
                'manual_question_count' => 0,
                'pending_manual_question_count' => 0,
                'total_points' => 0.0,
                'objective_total_points' => 0.0,
                'manual_total_points' => 0.0,
                'earned_points' => 0.0,
                'objective_earned_points' => 0.0,
                'manual_earned_points' => 0.0,
            ];
        }

        $resolvedManualGrades = is_array($manualGrades) ? $manualGrades : [];
        $correct = 0;
        $totalQuestions = 0;
        $objectiveQuestions = 0;
        $essayCount = 0;
        $earnedPoints = 0.0;
        $objectiveEarnedPoints = 0.0;
        $essayEarnedPoints = 0.0;
        $totalPoints = 0.0;
        $pendingManualQuestionCount = 0;

        foreach ($questions as $question) {
            $sectionCode = trim((string)($question->section_code ?? ''));

            if ('' === $sectionCode || !array_key_exists($sectionCode, $sectionStats)) {
                $sectionCode = '' !== $sectionCode ? $sectionCode : 'unassigned';

                if (!array_key_exists($sectionCode, $sectionStats)) {
                    $sectionStats[$sectionCode] = [
                        'section_code' => $sectionCode,
                        'section_name' => (string)($question->section_name ?? 'Khác'),
                        'question_bucket' => in_array((string)($question->type ?? ''), KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES, true) ? 'manual' : 'objective',
                        'configured_question_count' => 0,
                        'pass_question_count' => 0,
                        'section_score' => 0.0,
                        'total_questions' => 0,
                        'objective_question_count' => 0,
                        'objective_correct_count' => 0,
                        'manual_question_count' => 0,
                        'pending_manual_question_count' => 0,
                        'total_points' => 0.0,
                        'objective_total_points' => 0.0,
                        'manual_total_points' => 0.0,
                        'earned_points' => 0.0,
                        'objective_earned_points' => 0.0,
                        'manual_earned_points' => 0.0,
                    ];
                }
            }

            $points = (float)($question->points ?? 0);
            $totalQuestions++;
            $totalPoints += $points;
            $sectionStats[$sectionCode]['total_questions']++;
            $sectionStats[$sectionCode]['total_points'] += $points;

            if (in_array((string)($question->type ?? ''), KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES, true)) {
                $essayCount++;
                $sectionStats[$sectionCode]['manual_question_count']++;
                $sectionStats[$sectionCode]['manual_total_points'] += $points;

                $rawGrade = $resolvedManualGrades[$question->id] ?? $resolvedManualGrades[(string)$question->id] ?? null;

                if (is_numeric($rawGrade)) {
                    $awardedPoints = max(0.0, min((float)$rawGrade, $points));
                    $earnedPoints += $awardedPoints;
                    $essayEarnedPoints += $awardedPoints;
                    $sectionStats[$sectionCode]['earned_points'] += $awardedPoints;
                    $sectionStats[$sectionCode]['manual_earned_points'] += $awardedPoints;
                } else {
                    $pendingManualQuestionCount++;
                    $sectionStats[$sectionCode]['pending_manual_question_count']++;
                }

                continue;
            }

            $objectiveQuestions++;
            $sectionStats[$sectionCode]['objective_question_count']++;
            $sectionStats[$sectionCode]['objective_total_points'] += $points;

            $selected = $submittedAnswers[$question->id] ?? $submittedAnswers[(string)$question->id] ?? null;

            if (null === $selected) {
                continue;
            }

            if ($this->isQuestionAnswerCorrect($question, $selected)) {
                $correct++;
                $earnedPoints += $points;
                $objectiveEarnedPoints += $points;
                $sectionStats[$sectionCode]['objective_correct_count']++;
                $sectionStats[$sectionCode]['earned_points'] += $points;
                $sectionStats[$sectionCode]['objective_earned_points'] += $points;
            }
        }

        $configuredTotalScore = (float)($exam->total_score ?? 0);
        $effectiveTotalScore = $configuredTotalScore > 0 ? $configuredTotalScore : $totalPoints;
        $passPoints = $this->normalizeExamPassPoints($exam->pass_points ?? null, $exam->pass_score ?? null, $effectiveTotalScore);
        $passPercent = $this->convertPassPointsToPercent($passPoints, $effectiveTotalScore);
        $scorePercent = $effectiveTotalScore > 0
            ? round(min(100, max(0, ($earnedPoints / $effectiveTotalScore) * 100)), 2)
            : 0.0;

        $sections = collect($sectionStats)
            ->map(function (array $section) {
                $requiredCorrectCount = min(
                    max(0, (int)$section['pass_question_count']),
                    max(0, (int)$section['objective_question_count'])
                );
                $isApplicable = 'objective' === ($section['question_bucket'] ?? 'objective') && $requiredCorrectCount > 0;

                $section['required_correct_count'] = $requiredCorrectCount;
                $section['required_percent'] = $section['objective_question_count'] > 0
                    ? round(($requiredCorrectCount / $section['objective_question_count']) * 100, 2)
                    : 0.0;
                $section['passed'] = !$isApplicable || (int)$section['objective_correct_count'] >= $requiredCorrectCount;
                $section['is_applicable'] = $isApplicable;
                $section['total_points'] = round((float)$section['total_points'], 2);
                $section['objective_total_points'] = round((float)$section['objective_total_points'], 2);
                $section['manual_total_points'] = round((float)$section['manual_total_points'], 2);
                $section['earned_points'] = round((float)$section['earned_points'], 2);
                $section['objective_earned_points'] = round((float)$section['objective_earned_points'], 2);
                $section['manual_earned_points'] = round((float)$section['manual_earned_points'], 2);

                return $section;
            })
            ->values()
            ->all();
        $examSectionResults = $sections;
        $jlptMinimumSections = $this->buildJlptMinimumSectionResults($exam, $questions, $submittedAnswers);

        if (!empty($jlptMinimumSections)) {
            $sections = array_merge(
                array_values(array_filter($sections, fn (array $section) => !($section['is_applicable'] ?? false))),
                $jlptMinimumSections
            );

            $effectiveTotalScore = round(array_sum(array_map(
                fn (array $section) => (float)($section['total_points'] ?? 0),
                $jlptMinimumSections
            )), 2);
            $earnedPoints = round(array_sum(array_map(
                fn (array $section) => (float)($section['earned_points'] ?? 0),
                $jlptMinimumSections
            )), 2);
            $objectiveEarnedPoints = $earnedPoints;
            $passPoints = (float)($this->resolveJlptStandardsForExam($exam)['pass_points'] ?? $passPoints);
            $passPercent = $this->convertPassPointsToPercent($passPoints, $effectiveTotalScore);
            $scorePercent = $effectiveTotalScore > 0
                ? round(min(100, max(0, ($earnedPoints / $effectiveTotalScore) * 100)), 2)
                : 0.0;
        }

        $jftBand = null;

        if ($this->isJftExam($exam)) {
            $standards = $this->jftStandards($exam);
            $sections = $this->capJftSectionPoints($sections);
            $examSectionResults = $sections;
            $effectiveTotalScore = (float)$standards['total_score'];
            $earnedPoints = min($effectiveTotalScore, round($earnedPoints));
            $objectiveEarnedPoints = min($effectiveTotalScore, round($objectiveEarnedPoints));
            $passPoints = (float)$standards['pass_points'];
            $passPercent = $this->convertPassPointsToPercent($passPoints, $effectiveTotalScore);
            $scorePercent = round(min(100, max(0, ($earnedPoints / $effectiveTotalScore) * 100)), 2);
            $jftBand = $this->resolveJftBand($earnedPoints, $standards);
        }

        $failedSections = array_values(array_filter(
            $sections,
            fn (array $section) => ($section['is_applicable'] ?? false) && !($section['passed'] ?? true)
        ));
        $hasEssay = $essayCount > 0;
        $isPendingManualGrading = $pendingManualQuestionCount > 0;
        $isPassed = $isPendingManualGrading
            ? null
            : ($earnedPoints + 0.0001 >= $passPoints && empty($failedSections));

        return [
            'score' => $scorePercent,
            'score_percent' => $scorePercent,
            'correct' => $correct,
            'correct_count' => $correct,
            'total' => $totalQuestions,
            'total_questions' => $totalQuestions,
            'has_essay' => $hasEssay,
            'essay_count' => $essayCount,
            'mc_count' => $objectiveQuestions,
            'objective_questions' => $objectiveQuestions,
            'earned_points' => round($earnedPoints, 2),
            'objective_earned_points' => round($objectiveEarnedPoints, 2),
            'essay_earned_points' => round($essayEarnedPoints, 2),
            'total_points' => round($effectiveTotalScore, 2),
            'raw_total_points' => round($totalPoints, 2),
            'pass_points' => round($passPoints, 2),
            'pass_percent' => $passPercent,
            'is_passed' => $isPassed,
            'is_pending_manual_grading' => $isPendingManualGrading,
            'failed_sections' => $failedSections,
            'section_results' => $sections,
            'exam_section_results' => $examSectionResults,
            'jft_band' => $jftBand,
        ];
    }

    /**
     * Check whether an exam uses the JFT format.
     *
     * @param object $exam
     *
     * @return bool
     */
    public function isJftExam(object $exam): bool
    {
        return 'ja' === (string)($exam->language_code ?? '')
            && KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === (string)($exam->framework_code ?? '');
    }

    /**
     * Resolve JFT scoring standards, preferring the ones stored on the exam.
     *
     * @param object|null $exam
     *
     * @return array
     */
    public function jftStandards(?object $exam = null): array
    {
        $stored = $exam ? ($this->decodeExamConfig($exam->config_json ?? null)['jft_scoring'] ?? null) : null;

        if (is_array($stored) && !empty($stored['bands'])) {
            return $stored;
        }

        return [
            'level_code' => KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE,
            'total_score' => KiemTraCuoiHocPhanConstants::JFT_TOTAL_SCORE,
            'pass_points' => KiemTraCuoiHocPhanConstants::JFT_PASS_POINTS,
            'bands' => KiemTraCuoiHocPhanConstants::JFT_LEVEL_BANDS,
        ];
    }

    /**
     * Resolve the JFT level band for a final score.
     *
     * @param float $earnedPoints
     * @param array $standards
     *
     * @return array
     */
    public function resolveJftBand(float $earnedPoints, array $standards): array
    {
        $band = collect($standards['bands'])
            ->sortByDesc('min_points')
            ->first(fn (array $item): bool => $earnedPoints >= (float)$item['min_points']);

        return [
            'code' => $band['code'] ?? KiemTraCuoiHocPhanConstants::JFT_BELOW_PASS_BAND['code'],
            'label' => $band['label'] ?? KiemTraCuoiHocPhanConstants::JFT_BELOW_PASS_BAND['label'],
        ];
    }

    /**
     * Prepare the question set used by standard exam grading and reporting.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    public function scorableQuestions(Collection $questions): Collection
    {
        return $this->filterScorableAttemptQuestions($questions);
    }

    /**
     * Determine whether one selected answer is correct for a question.
     *
     * @param object $question
     * @param mixed $selected
     *
     * @return bool
     */
    public function isQuestionAnswerCorrect(object $question, mixed $selected): bool
    {
        if ('matching' === $question->type) {
            return $this->gradeMatching($question, $selected);
        }

        if ('short_answer' === $question->type) {
            return $this->gradeShortAnswer($question, $selected);
        }

        if (in_array($question->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'], true)) {
            return $this->gradeFillInBlanks($question, $selected);
        }

        if ('VUNG_NONG' === $question->type) {
            return $this->gradeHotspot($question, $selected);
        }

        $selectedIds = is_array($selected) ? $selected : [$selected];
        $correctIds = [];

        foreach ($question->answers as $answer) {
            if (1 === (int)$answer->is_correct) {
                $correctIds[] = $answer->id;
            }
        }

        $selectedInts = array_map('intval', $selectedIds);
        sort($selectedInts);
        sort($correctIds);

        return !empty($correctIds) && $selectedInts === $correctIds;
    }

    /**
     * Map a JLPT question to its scoring skill.
     *
     * @param string $sectionCode
     * @param string $mondaiLabel
     * @param int $mondaiSortOrder
     * @param string $levelCode
     * @param string $sectionSkillCode
     * @param string $sectionName
     *
     * @return string
     */
    public static function resolveJlptSkillKey(
        string $sectionCode,
        string $mondaiLabel,
        int $mondaiSortOrder,
        string $levelCode,
        string $sectionSkillCode = '',
        string $sectionName = ''
    ): string {
        $normalizedSection = Str::lower($sectionCode);
        $normalizedLabel = Str::lower($mondaiLabel);
        $normalizedLevel = Str::lower($levelCode);
        $normalizedSkillCode = Str::lower($sectionSkillCode);

        $normalizedSectionName = Str::lower($sectionName);
        $isCombinedGrammarReading = 'jlpt_bunpou_dokkai' === $normalizedSection
            || (str_contains($normalizedSectionName, '文法') && str_contains($normalizedSectionName, '読解'))
            || (str_contains($normalizedSectionName, 'ngữ pháp') && str_contains($normalizedSectionName, 'đọc hiểu'));

        if ('n3' === $normalizedLevel && $isCombinedGrammarReading) {
            return $mondaiSortOrder <= 3 ? 'knowledge' : 'reading';
        }

        if ('n1' === $normalizedLevel) {
            if (in_array($normalizedSkillCode, ['listening', 'choukai'], true) ||
                str_contains($normalizedSection, 'choukai') ||
                str_contains($normalizedLabel, 'nghe')) {
                return 'listening';
            }

            return $mondaiSortOrder <= 7 ? 'knowledge' : 'reading';
        }

        if ('n2' === $normalizedLevel) {
            if (in_array($normalizedSkillCode, ['listening', 'choukai'], true) ||
                str_contains($normalizedSection, 'choukai') ||
                str_contains($normalizedLabel, 'nghe')) {
                return 'listening';
            }

            return $mondaiSortOrder <= 9 ? 'knowledge' : 'reading';
        }

        if (in_array($normalizedSkillCode, ['listening', 'choukai'], true)) {
            return 'listening';
        }

        if (in_array($normalizedSkillCode, ['reading', 'dokkai'], true)) {
            return 'reading';
        }

        if (in_array($normalizedSkillCode, ['knowledge', 'vocabulary', 'grammar', 'moji_goi', 'bunpou'], true)) {
            return 'knowledge';
        }

        if (str_contains($normalizedSection, 'choukai') || str_contains($normalizedLabel, 'nghe')) {
            return 'listening';
        }

        if (str_contains($normalizedSection, 'dokkai') || str_contains($normalizedLabel, 'đọc')) {
            return 'reading';
        }

        return 'knowledge';
    }

    /**
     * Grade a complete matching response.
     *
     * @param object $q
     * @param mixed $selected
     *
     * @return bool
     */
    private function gradeMatching(object $q, mixed $selected): bool
    {
        if (!is_array($selected)) {
            return false;
        }

        foreach ($q->answers as $a) {
            if (!isset($selected[$a->id]) || (int)$selected[$a->id] !== $a->id) {
                return false;
            }
        }

        return true;
    }

    /**
     * Grade a short text answer against accepted responses.
     *
     * @param object $q
     * @param mixed $selected
     *
     * @return bool
     */
    private function gradeShortAnswer(object $q, mixed $selected): bool
    {
        $val = trim(mb_strtolower($selected));

        foreach ($q->answers as $a) {
            if (1 === (int)$a->is_correct && trim(mb_strtolower($a->content)) === $val) {
                return true;
            }
        }

        return false;
    }

    /**
     * Grade all configured blanks in one question.
     *
     * @param object $q
     * @param mixed $selected
     *
     * @return bool
     */
    private function gradeFillInBlanks(object $q, mixed $selected): bool
    {
        if (!is_array($selected)) {
            return false;
        }

        $options = json_decode($q->options_json, true);
        $blanks = $options['blanks'] ?? [];

        if (empty($blanks)) {
            $extracted = $options['extracted_answers'] ?? [];

            if (count($extracted) > 0) {
                foreach ($extracted as $idx => $correctVal) {
                    $bid = 'b_' . $idx;

                    if (trim(mb_strtolower($selected[$bid] ?? '')) !== trim(mb_strtolower($correctVal))) {
                        return false;
                    }
                }

                return true;
            } elseif (preg_match_all('/\[([^\]]+)\]/', $q->content, $matches)) {
                foreach ($matches[1] as $idx => $inner) {
                    $bid = 'b_' . $idx;
                    $submitted = trim(mb_strtolower($selected[$bid] ?? ''));
                    $correct = '';

                    if (str_contains($inner, '|')) {
                        $parts = explode('|', $inner);

                        foreach ($parts as $p) {
                            if (str_starts_with(trim($p), '*')) {
                                $correct = trim(substr(trim($p), 1));
                                break;
                            }
                        }

                        if (empty($correct)) {
                            $correct = trim($parts[0]);
                        }
                    } else {
                        $correct = trim($inner);
                    }

                    if ($submitted !== trim(mb_strtolower($correct))) {
                        return false;
                    }
                }

                return true;
            }
        } else {
            foreach ($blanks as $b) {
                if (trim(mb_strtolower($selected[$b['id']] ?? '')) !== trim(mb_strtolower($b['correct'] ?? ''))) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Grade a point response against the configured hotspot radius.
     *
     * @param object $q
     * @param mixed $selected
     *
     * @return bool
     */
    private function gradeHotspot(object $q, mixed $selected): bool
    {
        $options = json_decode($q->options_json, true);
        $coords = $options['coords'] ?? [];

        if (is_array($selected) && isset($selected['x'], $selected['y'])) {
            foreach ($coords as $c) {
                if (sqrt(pow($selected['x'] - $c['x'], 2) + pow($selected['y'] - $c['y'], 2)) <= ($c['r'] ?? 20)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Filter one question list down to the items that students actually answer.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    private function filterScorableAttemptQuestions(Collection $questions): Collection
    {
        $nestedStructuralTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
        $childrenByParent = $questions->groupBy(fn ($question) => (int)($question->parent_id ?? 0));

        return $questions
            ->filter(function ($question) use ($childrenByParent, $nestedStructuralTypes) {
                $type = strtoupper(trim((string)($question->type ?? '')));

                if ($this->isDisplayOnlyQuestionType($type)) {
                    return false;
                }

                if (!in_array($type, $nestedStructuralTypes, true)) {
                    return true;
                }

                return collect($childrenByParent[(int)($question->id ?? 0)] ?? [])->isEmpty();
            })
            ->values();
    }

    /**
     * Check whether a question only supplies structural content.
     *
     * @param string $questionType
     *
     * @return bool
     */
    private function isDisplayOnlyQuestionType(string $questionType): bool
    {
        return in_array(strtolower(trim($questionType)), KiemTraCuoiHocPhanConstants::DISPLAY_ONLY_TYPES, true);
    }

    /**
     * Resolve the Mondai number used for JLPT skill mapping.
     *
     * @param string $mondaiName
     * @param int $fallbackSortOrder
     *
     * @return int
     */
    private function extractMondaiSortOrder(string $mondaiName, int $fallbackSortOrder): int
    {
        if (preg_match('/(\d+)/', $mondaiName, $matches)) {
            return (int)$matches[1];
        }

        return max(1, $fallbackSortOrder);
    }

    /**
     * Normalize the total pass points for one exam.
     *
     * @param mixed $passPoints
     * @param mixed $passPercent
     * @param float $totalScore
     *
     * @return float
     */
    private function normalizeExamPassPoints(mixed $passPoints, mixed $passPercent, float $totalScore): float
    {
        $normalizedTotal = round(max(0, $totalScore), 2);

        if ($normalizedTotal <= 0) {
            return 0.0;
        }

        if (null !== $passPoints && '' !== $passPoints) {
            return round(min($normalizedTotal, max(0, (float)$passPoints)), 2);
        }

        $percent = max(0, min(100, (float)$passPercent));

        return round(($normalizedTotal * $percent) / 100, 2);
    }

    /**
     * Convert one pass-point threshold to percentage.
     *
     * @param float $passPoints
     * @param float $totalScore
     *
     * @return float
     */
    private function convertPassPointsToPercent(float $passPoints, float $totalScore): float
    {
        $normalizedTotal = round(max(0, $totalScore), 2);

        if ($normalizedTotal <= 0) {
            return 0.0;
        }

        return round((max(0, $passPoints) / $normalizedTotal) * 100, 2);
    }

    /**
     * Resolve JLPT pass and sectional minimum-score standards.
     *
     * @param array $data
     *
     * @return array
     */
    private function resolveJlptStandards(array $data): array
    {
        if (($data['exam_mode'] ?? null) !== 'language_exam'
            || ($data['language_code'] ?? null) !== 'ja'
            || ($data['framework_code'] ?? null) !== 'jlpt_like'
        ) {
            return [];
        }

        $levelCode = Str::lower((string)($data['level_code'] ?? ''));
        $passPoints = KiemTraCuoiHocPhanConstants::JLPT_PASS_POINTS[$levelCode] ?? null;
        $minimumSections = KiemTraCuoiHocPhanConstants::JLPT_SECTION_MIN_POINTS[$levelCode] ?? null;

        if (null === $passPoints || null === $minimumSections) {
            return [];
        }

        return [
            'level_code' => $levelCode,
            'total_score' => Constant::JLPT_TOTAL_SCORE,
            'pass_points' => $passPoints,
            'minimum_sections' => $minimumSections,
        ];
    }

    /**
     * Resolve JLPT standards from persisted exam metadata.
     *
     * @param object $exam
     *
     * @return array
     */
    private function resolveJlptStandardsForExam(object $exam): array
    {
        if (!$this->isJlptLikeExam($exam)) {
            return [];
        }

        $config = $this->decodeExamConfig($exam->config_json ?? null);
        $storedStandards = $config['jlpt_scoring'] ?? null;

        if (is_array($storedStandards) && !empty($storedStandards['minimum_sections'])) {
            return $storedStandards;
        }

        return $this->resolveJlptStandards([
            'exam_mode' => 'language_exam',
            'language_code' => 'ja',
            'framework_code' => 'jlpt_like',
            'level_code' => $exam->level_code ?? null,
        ]);
    }

    /**
     * Keep JFT section points within the configured section score.
     *
     * @param array $sections
     *
     * @return array
     */
    private function capJftSectionPoints(array $sections): array
    {
        return array_map(static function (array $section): array {
            $maximum = (float)($section['section_score'] ?? 0);

            if ($maximum > 0) {
                $section['total_points'] = $maximum;
                $section['earned_points'] = min($maximum, (float)$section['earned_points']);
                $section['objective_earned_points'] = min($maximum, (float)$section['objective_earned_points']);
            }

            return $section;
        }, $sections);
    }

    /**
     * @param object $exam
     *
     * @return bool
     */
    private function isJlptLikeExam(object $exam): bool
    {
        return 'ja' === (string)($exam->language_code ?? '')
            && 'jlpt_like' === (string)($exam->framework_code ?? '');
    }

    /**
     * Decode exam config payload.
     *
     * @param mixed $configJson
     *
     * @return array
     */
    private function decodeExamConfig(mixed $configJson): array
    {
        if (!is_string($configJson) || '' === trim($configJson)) {
            return [];
        }

        $decoded = json_decode($configJson, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Resolve JLPT sectional points with the same Mondai rounding as the exam result.
     *
     * @param object $exam
     * @param Collection $questions
     * @param array $submittedAnswers
     *
     * @return array
     */
    private function buildJlptMinimumSectionResults(object $exam, Collection $questions, array $submittedAnswers): array
    {
        $rules = $this->resolveJlptStandardsForExam($exam)['minimum_sections'] ?? [];

        if ([] === $rules) {
            return [];
        }

        $mondai = [];

        foreach ($this->filterScorableAttemptQuestions($questions) as $question) {
            if (in_array((string)$question->type, KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES, true)) {
                continue;
            }

            $section = trim((string)($question->section_code ?? ''));
            $name = trim((string)($question->mondai_name ?? ''));
            $id = (int)($question->mondai_id ?? 0);
            $key = $section . '::' . ($id > 0 ? 'id_' . $id : md5($name));
            $mondai[$key] ??= [
                'skill' => self::resolveJlptSkillKey($section, $name ?: 'Mondai',
                    $this->extractMondaiSortOrder($name, (int)($question->sort_order ?? 0)),
                    (string)($exam->level_code ?? ''), (string)($question->section_skill_code ?? ''),
                    (string)($question->section_name ?? '')),
                'earned' => 0.0,
            ];
            $selected = $submittedAnswers[$question->id] ?? null;

            if (null !== $selected && '' !== $selected && [] !== $selected && $this->isQuestionAnswerCorrect($question, $selected)) {
                $mondai[$key]['earned'] += (float)$question->points;
            }
        }

        $skills = [];

        foreach ($mondai as $row) {
            $skills[$row['skill']] = ($skills[$row['skill']] ?? 0) + round($row['earned'], 2);
        }

        $results = [];

        foreach ($rules as $rule) {
            $skill = (string)$rule['skill_key'];
            $earned = 'knowledge_reading' === $skill
                ? round(($skills['knowledge'] ?? 0), 2) + round(($skills['reading'] ?? 0), 2)
                : round(($skills[$skill] ?? 0), 2);
            $results[] = [
                'section_code' => 'jlpt_score_' . Str::slug($skill, '_'),
                'section_name' => (string)$rule['section_name'],
                'question_bucket' => 'objective',
                'configured_question_count' => 0,
                'pass_question_count' => 0,
                'required_correct_count' => 0,
                'required_points' => (float)$rule['min_points'],
                'required_percent' => (float)$rule['total_points'] > 0 ? round(((float)$rule['min_points'] / (float)$rule['total_points']) * 100, 2) : 0.0,
                'section_score' => (float)$rule['total_points'],
                'total_questions' => 0,
                'objective_question_count' => 0,
                'objective_correct_count' => 0,
                'manual_question_count' => 0,
                'pending_manual_question_count' => 0,
                'total_points' => (float)$rule['total_points'],
                'objective_total_points' => (float)$rule['total_points'],
                'manual_total_points' => 0.0,
                'earned_points' => round($earned, 2),
                'objective_earned_points' => round($earned, 2),
                'manual_earned_points' => 0.0,
                'passed' => round($earned, 2) > (float)$rule['min_points'],
                'is_applicable' => true,
                'threshold_type' => 'points',
            ];
        }

        return $results;
    }
}

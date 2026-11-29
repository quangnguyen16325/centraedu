<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Repository\Center\ExamAttemptDetailRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ExamResultPresentationService
{
    public function __construct(
        private readonly ExamAttemptDetailRepository $repository,
        private readonly CenterExamOutcomeService $outcomeService,
        private readonly CenterExamSiteService $examSiteService
    ) {
    }

    /**
     * Build one result document without historical benchmark queries.
     *
     * @param int $attemptId
     *
     * @return array
     */
    public function buildDocument(int $attemptId): array
    {
        $attempt = $this->repository->getAttempt($attemptId);
        abort_unless($attempt, 404);
        $questions = $this->repository->getQuestions((int)$attempt->exam_id, $attemptId);
        $answers = json_decode((string)$attempt->answers, true) ?: [];
        $reviewIds = array_fill_keys($answers['__review_meta']['selected_question_ids'] ?? [], true);

        foreach ($questions as $question) {
            if (isset($question->bank_question_id) && !array_key_exists($question->id, $answers)
                && array_key_exists($question->bank_question_id, $answers)) {
                $answers[$question->id] = $answers[$question->bank_question_id];
            }
        }

        unset($answers['__review_meta']);
        $reviewQuestions = empty($reviewIds) ? $questions : $questions->filter(
            static fn (object $question): bool => isset($reviewIds[$question->id])
        );
        $grades = json_decode((string)($attempt->manual_grades ?? ''), true) ?: [];
        $evaluation = $this->outcomeService->evaluate(
            $attempt, $this->outcomeService->scorableQuestions($questions),
            $this->repository->getSections((int)$attempt->exam_id), $answers, $grades
        );

        if ($questions->isEmpty()) {
            $maximum = max(0.0, (float)($attempt->total_score ?? 0));
            $evaluation['total_points'] = $maximum;
            $evaluation['earned_points'] = null !== $attempt->mc_score_earned || null !== $attempt->essay_score_earned
                ? (float)$attempt->mc_score_earned + (float)$attempt->essay_score_earned
                : (float)$attempt->score * $maximum / 100;
        }

        $rows = $this->sectionRows($evaluation);
        $scores = [];

        foreach ($rows as $row) {
            $scores[$row['name']] = $row['score'];
        }

        $brand = $this->examSiteService->resolveBrand($attempt->site_code ?? null);
        $level = $this->resolveLevel($attempt);
        $isJft = $this->outcomeService->isJftExam($attempt);

        return [
            'brandName' => $brand['name'],
            'brandWebsite' => $brand['website_url'],
            'brandLogoPath' => public_path($brand['logo']),
            'studentName' => 'guest' === (string)$attempt->participant_type
                ? (trim((string)$attempt->lead_ho_ten) ?: 'Khách')
                : (trim(($attempt->hodem ?? '') . ' ' . ($attempt->ten_sv ?? '')) ?: 'Khách'),
            'level' => $level,
            'examFamily' => $isJft ? KiemTraCuoiHocPhanConstants::JFT_SHORT_LABEL : 'JLPT',
            'examLabel' => $isJft ? KiemTraCuoiHocPhanConstants::JFT_EXAM_LABEL : 'JLPT ' . $level,
            'resultBand' => $evaluation['jft_band']['label'] ?? null,
            'total_score_display' => $this->formatPoints((float)$evaluation['earned_points']) . ' / ' . $this->formatPoints((float)$evaluation['total_points']),
            'section_scores' => $scores,
            'sectionRows' => $rows,
            'date' => Carbon::parse($attempt->submitted_at ?? $attempt->created_at)->format('d/m/Y'),
            'questionReviewItems' => $this->buildPdfReviewItems($reviewQuestions, $answers, $attempt),
        ];
    }

    /**
     * Build the shared email score contract.
     *
     * @param int $attemptId
     *
     * @return array
     */
    public function buildScorePayload(int $attemptId): array
    {
        $data = $this->buildDocument($attemptId);

        return array_intersect_key($data, array_flip(['level', 'total_score_display', 'section_scores']));
    }

    /**
     * Format the original exam sections independently from JLPT pass groups.
     *
     * @param array $evaluation
     *
     * @return array
     */
    public function sectionRows(array $evaluation): array
    {
        $rows = [];

        foreach ($evaluation['exam_section_results'] ?? [] as $section) {
            if (0 === (int)($section['total_questions'] ?? 0)) {
                continue;
            }

            $total = (float)($section['section_score'] ?? 0);
            $rows[] = [
                'name' => trim((string)($section['section_name'] ?? '')) ?: 'Phần thi',
                'score' => $this->formatPoints((float)$section['earned_points']),
                'maximum' => $this->formatPoints($total > 0 ? $total : (float)$section['total_points']),
                'correct' => (int)$section['objective_correct_count'],
                'questions' => (int)$section['total_questions'],
                'pending' => (int)$section['pending_manual_question_count'],
            ];
        }

        return $rows;
    }

    /**
     * Resolve the configured JLPT level.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveLevel(object $attempt): string
    {
        if ($this->outcomeService->isJftExam($attempt)) {
            return KiemTraCuoiHocPhanConstants::JFT_SHORT_LABEL;
        }

        foreach ([$attempt->level_code ?? '', $attempt->title ?? ''] as $value) {
            if (preg_match('/N[^1-5]*([1-5])/i', (string)$value, $matches)) {
                return 'N' . $matches[1];
            }
        }

        return 'JLPT';
    }

    /**
     * Format points without redundant decimal zeroes.
     *
     * @param float $points
     *
     * @return string
     */
    private function formatPoints(float $points): string
    {
        return rtrim(rtrim(number_format($points, 2, '.', ''), '0'), '.');
    }

    /**
     * Build one ordered question review list for PDF rendering.
     *
     * @param Collection $questions
     * @param array $submittedAnswers
     * @param object|null $attempt
     *
     * @return array
     */
    private function buildPdfReviewItems(Collection $questions, array $submittedAnswers, ?object $attempt): array
    {
        $questionById = $questions->keyBy(fn ($question) => (int)($question->id ?? 0));
        $childrenByParent = $questions->groupBy(fn ($question) => (int)($question->parent_id ?? 0));
        $nestedStructuralTypes = KiemTraCuoiHocPhanConstants::NESTED_CHILD_QUESTION_TYPES;
        $manualGrades = json_decode((string)($attempt->manual_grades ?? '[]'), true) ?: [];
        $isGraded = 'graded' === ($attempt->status ?? '') || 'fully_graded' === ($attempt->grading_status ?? '');
        $displayNumber = 0;
        $previousMondaiKey = null;
        $items = [];

        $topLevelQuestions = $questions
            ->filter(fn ($question) => empty($question->parent_id) || !$questionById->has((int)$question->parent_id))
            ->values();

        foreach ($topLevelQuestions as $question) {
            $type = strtoupper(trim((string)($question->type ?? '')));
            $children = collect($childrenByParent[(int)($question->id ?? 0)] ?? [])->values();

            if ('GROUP_HEADER' === $type) {
                $items[] = $this->buildPdfGroupHeaderItem($question);
                $previousMondaiKey = null;

                foreach ($children as $child) {
                    $displayNumber++;
                    $items[] = $this->buildPdfQuestionItem(
                        $child,
                        $displayNumber,
                        $questionById,
                        $submittedAnswers,
                        $manualGrades,
                        $isGraded,
                        $previousMondaiKey
                    );
                }

                continue;
            }

            if (in_array($type, $nestedStructuralTypes, true) && $children->isNotEmpty()) {
                foreach ($children as $child) {
                    $displayNumber++;
                    $items[] = $this->buildPdfQuestionItem(
                        $child,
                        $displayNumber,
                        $questionById,
                        $submittedAnswers,
                        $manualGrades,
                        $isGraded,
                        $previousMondaiKey
                    );
                }

                continue;
            }

            $displayNumber++;
            $items[] = $this->buildPdfQuestionItem(
                $question,
                $displayNumber,
                $questionById,
                $submittedAnswers,
                $manualGrades,
                $isGraded,
                $previousMondaiKey
            );
        }

        return $items;
    }

    /**
     * Build one PDF group header item.
     *
     * @param object $question
     *
     * @return array
     */
    private function buildPdfGroupHeaderItem(object $question): array
    {
        return [
            'kind' => 'group_header',
            'content' => (string)($question->content ?? ''),
            'explanation' => (string)($question->explanation ?? ''),
        ];
    }

    /**
     * Build one PDF question item.
     *
     * @param object $question
     * @param int $displayNumber
     * @param Collection $questionById
     * @param array $submittedAnswers
     * @param array $manualGrades
     * @param bool $isGraded
     * @param string|null $previousMondaiKey
     *
     * @return array
     */
    private function buildPdfQuestionItem(
        object $question,
        int $displayNumber,
        Collection $questionById,
        array $submittedAnswers,
        array $manualGrades,
        bool $isGraded,
        ?string &$previousMondaiKey
    ): array {
        $submitted = $submittedAnswers[$question->id] ?? null;
        $type = (string)($question->type ?? '');
        $isManual = in_array($type, KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES, true);
        $mondaiMeta = $this->resolvePdfMondaiMeta($question, $questionById);
        $parentData = $this->resolvePdfParentData($question, $questionById);
        $mondai = null;

        if (!empty($mondaiMeta['key']) && $mondaiMeta['key'] !== $previousMondaiKey) {
            $mondai = $mondaiMeta;
            $previousMondaiKey = $mondaiMeta['key'];
        }

        $detail = $this->buildPdfQuestionDetail($question, $submitted);
        $scoreEarned = $manualGrades[$question->id] ?? 0;
        $status = $detail['is_correct'] ? 'correct' : 'incorrect';
        $statusLabel = $detail['is_correct'] ? 'Chính xác' : 'Chưa đúng';

        if ($isManual) {
            $status = $isGraded ? (((float)$scoreEarned > 0) ? 'correct' : 'incorrect') : 'pending';
            $statusLabel = $isGraded
                ? ('Đã chấm: ' . (float)$scoreEarned . ' / ' . (float)($question->points ?? 0) . 'đ')
                : 'Đang chờ chấm';
        }

        return array_merge($detail, [
            'kind' => 'question',
            'number' => $displayNumber,
            'type' => $type,
            'section_name' => (string)($question->section_name ?? ''),
            'content' => (string)($question->content ?? ''),
            'points' => (float)($question->points ?? 0),
            'status' => $status,
            'status_label' => $statusLabel,
            'explanation' => (string)($question->explanation ?? ''),
            'mondai' => $mondai,
            'parent' => $parentData,
        ]);
    }

    /**
     * Build display detail for one question type.
     *
     * @param object $question
     * @param mixed $submitted
     *
     * @return array
     */
    private function buildPdfQuestionDetail(object $question, mixed $submitted): array
    {
        $type = (string)($question->type ?? '');

        if (in_array($type, KiemTraCuoiHocPhanConstants::FILL_BLANK_QUESTION_TYPES, true)) {
            $rows = $this->buildPdfFillBlankRows($question, $submitted);

            return [
                'display_mode' => 'fill_blank',
                'fill_content' => $this->buildPdfFillBlankContent($question),
                'fill_blanks' => $rows,
                'options' => [],
                'matching_rows' => [],
                'student_answer_text' => $this->joinSubmittedValues($submitted),
                'correct_answer_text' => collect($rows)->pluck('correct')->filter()->implode('; '),
                'is_correct' => !empty($rows) && collect($rows)->every(fn ($row) => (bool)$row['is_correct']),
            ];
        }

        if ('matching' === $type) {
            $rows = $this->buildPdfMatchingRows($question, $submitted);

            return [
                'display_mode' => 'matching',
                'fill_content' => '',
                'fill_blanks' => [],
                'options' => [],
                'matching_rows' => $rows,
                'student_answer_text' => collect($rows)->pluck('student')->filter()->implode('; '),
                'correct_answer_text' => collect($rows)->pluck('correct')->filter()->implode('; '),
                'is_correct' => !empty($rows) && collect($rows)->every(fn ($row) => (bool)$row['is_correct']),
            ];
        }

        if ('VUNG_NONG' === $type) {
            $isCorrect = $this->isPdfHotspotCorrect($question, $submitted);

            return [
                'display_mode' => 'text',
                'fill_content' => '',
                'fill_blanks' => [],
                'options' => [],
                'matching_rows' => [],
                'student_answer_text' => $this->formatPdfHotspotAnswer($submitted),
                'correct_answer_text' => $this->formatPdfHotspotCorrectAnswer($question),
                'is_correct' => $isCorrect,
            ];
        }

        $options = $this->buildPdfChoiceOptions($question, $submitted);

        if (!empty($options)) {
            return [
                'display_mode' => 'choice',
                'fill_content' => '',
                'fill_blanks' => [],
                'options' => $options,
                'matching_rows' => [],
                'student_answer_text' => collect($options)->where('is_selected', true)->pluck('content')->implode('; '),
                'correct_answer_text' => collect($options)->where('is_correct', true)->pluck('content')->implode('; '),
                'is_correct' => $this->arePdfChoiceAnswersCorrect($options),
            ];
        }

        return [
            'display_mode' => 'text',
            'fill_content' => '',
            'fill_blanks' => [],
            'options' => [],
            'matching_rows' => [],
            'student_answer_text' => $this->formatPdfSubmittedAnswer($submitted),
            'correct_answer_text' => $this->resolvePdfTextCorrectAnswer($question),
            'is_correct' => false,
        ];
    }

    /**
     * Resolve Mondai metadata for one PDF question.
     *
     * @param object $question
     * @param Collection $questionById
     *
     * @return array
     */
    private function resolvePdfMondaiMeta(object $question, Collection $questionById): array
    {
        $mondaiName = trim((string)($question->mondai_name ?? ''));
        $mondaiInstructions = trim((string)($question->mondai_instructions ?? ''));
        $mondaiId = (int)($question->mondai_id ?? 0);

        if (('' === $mondaiName || '' === $mondaiInstructions || $mondaiId <= 0) && !empty($question->parent_id)) {
            $parentQuestion = $questionById->get((int)$question->parent_id);

            if ($parentQuestion) {
                $mondaiName = '' !== $mondaiName ? $mondaiName : trim((string)($parentQuestion->mondai_name ?? ''));
                $mondaiInstructions = '' !== $mondaiInstructions ? $mondaiInstructions : trim((string)($parentQuestion->mondai_instructions ?? ''));
                $mondaiId = $mondaiId > 0 ? $mondaiId : (int)($parentQuestion->mondai_id ?? 0);
            }
        }

        $key = null;

        if ($mondaiId > 0) {
            $key = 'mondai_' . $mondaiId;
        } elseif ('' !== $mondaiName) {
            $key = 'name_' . md5(mb_strtolower($mondaiName));
        } elseif ('' !== $mondaiInstructions) {
            $key = 'instructions_' . md5($mondaiInstructions);
        }

        return [
            'key' => $key,
            'name' => $mondaiName,
            'instructions' => $mondaiInstructions,
        ];
    }

    /**
     * Resolve parent media and passage data for one PDF question.
     *
     * @param object $question
     * @param Collection $questionById
     *
     * @return array|null
     */
    private function resolvePdfParentData(object $question, Collection $questionById): ?array
    {
        if (empty($question->parent_id)) {
            return null;
        }

        $parentQuestion = $questionById->get((int)$question->parent_id);

        if (!$parentQuestion) {
            return null;
        }

        $options = $this->decodeQuestionOptions($parentQuestion);

        return [
            'type' => strtoupper(trim((string)($parentQuestion->type ?? ''))),
            'content' => (string)($parentQuestion->content ?? ''),
            'audio' => $this->normalizePdfMediaPath($options['audio'] ?? null),
            'image' => $this->normalizePdfMediaPath($options['image'] ?? null),
        ];
    }

    /**
     * Build choice options for PDF display.
     *
     * @param object $question
     * @param mixed $submitted
     *
     * @return array
     */
    private function buildPdfChoiceOptions(object $question, mixed $submitted): array
    {
        $selectedIds = collect(is_array($submitted) ? $submitted : [$submitted])
            ->map(fn ($answerId) => is_numeric($answerId) ? (int)$answerId : 0)
            ->filter(fn ($answerId) => $answerId > 0)
            ->values()
            ->all();

        return collect($question->answers ?? [])
            ->map(function ($answer, int $index) use ($selectedIds) {
                $answerId = (int)($answer->id ?? 0);
                $isCorrect = 1 === (int)($answer->is_correct ?? 0);
                $isSelected = in_array($answerId, $selectedIds, true);

                return [
                    'label' => chr(65 + $index),
                    'content' => (string)($answer->content ?? ''),
                    'is_selected' => $isSelected,
                    'is_correct' => $isCorrect,
                    'is_wrong_selected' => $isSelected && !$isCorrect,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Check choice correctness from display options.
     *
     * @param array $options
     *
     * @return bool
     */
    private function arePdfChoiceAnswersCorrect(array $options): bool
    {
        $selectedLabels = collect($options)->where('is_selected', true)->pluck('label')->values()->all();
        $correctLabels = collect($options)->where('is_correct', true)->pluck('label')->values()->all();
        sort($selectedLabels);
        sort($correctLabels);

        return !empty($correctLabels) && $selectedLabels === $correctLabels;
    }

    /**
     * Build fill blank rows for PDF display.
     *
     * @param object $question
     * @param mixed $submitted
     *
     * @return array
     */
    private function buildPdfFillBlankRows(object $question, mixed $submitted): array
    {
        $options = $this->decodeQuestionOptions($question);
        $content = (string)($options['content'] ?? ($question->content ?? ''));
        $extractedAnswers = is_array($options['extracted_answers'] ?? null) ? $options['extracted_answers'] : [];
        $submittedValues = is_array($submitted) ? $submitted : [];
        $rows = [];

        if (!preg_match_all('/\[([^\]]+)\]/', $content, $matches)) {
            return $rows;
        }

        foreach ($matches[1] as $index => $inner) {
            $studentAnswer = trim((string)($submittedValues['b_' . $index] ?? ''));
            $correctAnswer = $this->resolvePdfBlankCorrectAnswer((string)$inner, $extractedAnswers[$index] ?? '');

            $rows[] = [
                'index' => $index + 1,
                'student' => $studentAnswer,
                'correct' => $correctAnswer,
                'is_correct' => mb_strtolower($studentAnswer) === mb_strtolower($correctAnswer),
            ];
        }

        return $rows;
    }

    /**
     * Build fill blank content with numbered blanks.
     *
     * @param object $question
     *
     * @return string
     */
    private function buildPdfFillBlankContent(object $question): string
    {
        $options = $this->decodeQuestionOptions($question);
        $content = (string)($options['content'] ?? ($question->content ?? ''));
        $index = 0;

        return preg_replace_callback('/\[([^\]]+)\]/', function () use (&$index) {
            $index++;

            return '____(' . $index . ')____';
        }, $content) ?? $content;
    }

    /**
     * Resolve correct answer for one blank.
     *
     * @param string $inner
     * @param mixed $extractedAnswer
     *
     * @return string
     */
    private function resolvePdfBlankCorrectAnswer(string $inner, mixed $extractedAnswer): string
    {
        $correct = trim((string)$extractedAnswer);

        if ('' !== $correct) {
            return $correct;
        }

        if (str_contains($inner, '|')) {
            foreach (explode('|', $inner) as $part) {
                $part = trim($part);

                if (str_starts_with($part, '*')) {
                    return trim(substr($part, 1));
                }
            }
        }

        return trim($inner);
    }

    /**
     * Build matching rows for PDF display.
     *
     * @param object $question
     * @param mixed $submitted
     *
     * @return array
     */
    private function buildPdfMatchingRows(object $question, mixed $submitted): array
    {
        $submittedValues = is_array($submitted) ? $submitted : [];
        $answers = collect($question->answers ?? []);

        return $answers
            ->map(function ($answer) use ($submittedValues, $answers) {
                $answerId = (int)($answer->id ?? 0);
                $userMatchId = isset($submittedValues[$answerId]) ? (int)$submittedValues[$answerId] : null;
                $userMatch = $userMatchId ? $answers->firstWhere('id', $userMatchId) : null;
                $studentText = $userMatch ? (string)($userMatch->match_content ?: $userMatch->content ?? '') : '';
                $correctText = (string)($answer->match_content ?: $answer->content ?? '');

                return [
                    'left' => (string)($answer->content ?? ''),
                    'student' => $studentText,
                    'correct' => $correctText,
                    'is_correct' => $userMatchId === $answerId,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Check hotspot correctness for PDF display.
     *
     * @param object $question
     * @param mixed $submitted
     *
     * @return bool
     */
    private function isPdfHotspotCorrect(object $question, mixed $submitted): bool
    {
        $options = $this->decodeQuestionOptions($question);
        $coords = is_array($options['coords'] ?? null) ? $options['coords'] : [];

        if (!is_array($submitted) || !isset($submitted['x'], $submitted['y'])) {
            return false;
        }

        foreach ($coords as $coord) {
            if (!isset($coord['x'], $coord['y'])) {
                continue;
            }

            $radius = (float)($coord['r'] ?? 5);
            $distance = sqrt(pow((float)$submitted['x'] - (float)$coord['x'], 2) + pow((float)$submitted['y'] - (float)$coord['y'], 2));

            if ($distance <= $radius) {
                return true;
            }
        }

        return false;
    }

    /**
     * Format submitted hotspot answer.
     *
     * @param mixed $submitted
     *
     * @return string
     */
    private function formatPdfHotspotAnswer(mixed $submitted): string
    {
        if (!is_array($submitted) || !isset($submitted['x'], $submitted['y'])) {
            return 'Chưa chọn';
        }

        return 'x: ' . $submitted['x'] . ', y: ' . $submitted['y'];
    }

    /**
     * Format correct hotspot answer.
     *
     * @param object $question
     *
     * @return string
     */
    private function formatPdfHotspotCorrectAnswer(object $question): string
    {
        $options = $this->decodeQuestionOptions($question);
        $coords = is_array($options['coords'] ?? null) ? $options['coords'] : [];

        return collect($coords)
            ->map(fn ($coord) => 'x: ' . ($coord['x'] ?? '?') . ', y: ' . ($coord['y'] ?? '?') . ', r: ' . ($coord['r'] ?? 5))
            ->implode('; ');
    }

    /**
     * Resolve correct text for non-choice question.
     *
     * @param object $question
     *
     * @return string
     */
    private function resolvePdfTextCorrectAnswer(object $question): string
    {
        $correctAnswers = collect($question->answers ?? [])
            ->filter(fn ($answer) => 1 === (int)($answer->is_correct ?? 0))
            ->pluck('content')
            ->map(fn ($content) => (string)$content)
            ->filter()
            ->values();

        if ($correctAnswers->isNotEmpty()) {
            return $correctAnswers->implode('; ');
        }

        return 'Câu hỏi cần giáo viên chấm hoặc không có đáp án tự động.';
    }

    /**
     * Format submitted answer for PDF display.
     *
     * @param mixed $submitted
     *
     * @return string
     */
    private function formatPdfSubmittedAnswer(mixed $submitted): string
    {
        if (is_string($submitted)) {
            return '' !== trim($submitted) ? $submitted : 'Chưa trả lời';
        }

        if (is_array($submitted)) {
            return $this->joinSubmittedValues($submitted);
        }

        if (null === $submitted || '' === $submitted) {
            return 'Chưa trả lời';
        }

        return (string)$submitted;
    }

    /**
     * Join submitted values for PDF display.
     *
     * @param mixed $submitted
     *
     * @return string
     */
    private function joinSubmittedValues(mixed $submitted): string
    {
        if (!is_array($submitted)) {
            return $this->formatPdfSubmittedAnswer($submitted);
        }

        $text = collect($submitted)
            ->map(fn ($value, $key) => is_array($value) ? ($key . ': ' . json_encode($value, JSON_UNESCAPED_UNICODE)) : ($key . ': ' . $value))
            ->implode('; ');

        return '' !== trim($text) ? $text : 'Chưa trả lời';
    }

    /**
     * Decode question options JSON.
     *
     * @param object $question
     *
     * @return array
     */
    private function decodeQuestionOptions(object $question): array
    {
        $options = json_decode((string)($question->options_json ?? '[]'), true);

        return is_array($options) ? $options : [];
    }

    /**
     * Normalize media path for PDF display.
     *
     * @param string|null $path
     *
     * @return string|null
     */
    private function normalizePdfMediaPath(?string $path): ?string
    {
        $path = trim((string)$path);

        if ('' === $path) {
            return null;
        }

        if (str_starts_with($path, 'http') || str_starts_with($path, '/storage/')) {
            return $path;
        }

        return '/storage/' . ltrim($path, '/');
    }
}

<?php

namespace App\Services\Center;

use App\Constants\CenterExamResultConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Repository\Center\ExamAttemptDetailRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use stdClass;

class ExamAttemptDetailService
{
    /**
     * Initialize the exam attempt detail service.
     *
     * @param ExamAttemptDetailRepository $repository
     * @param ExamAttemptOutcomeService $outcomeService
     *
     * @return void
     */
    public function __construct(
        private readonly ExamAttemptDetailRepository $repository,
        private readonly ExamAttemptOutcomeService $outcomeService,
        private readonly ExamResultPresentationService $presentation
    ) {
    }

    /**
     * Build display data for one submitted exam attempt.
     *
     * @param int $attemptId
     * @param string|null $examKind
     * @param string $backRouteName
     * @param string $pageTitle
     * @param string $pageSubtitle
     *
     * @return array|null
     */
    public function build(
        int $attemptId,
        ?string $examKind,
        string $backRouteName,
        string $pageTitle,
        string $pageSubtitle
    ): ?array {
        $attempt = $this->repository->getAttempt($attemptId, $examKind);

        if (!$attempt) {
            return null;
        }

        $questions = $this->repository->getQuestions((int)$attempt->exam_id, $attemptId);
        $submittedAnswers = $this->decodeArray($attempt->answers);
        $reviewItems = $this->buildReviewItems($questions, $submittedAnswers, $attempt);
        $questionItems = array_values(array_filter(
            $reviewItems,
            static fn (array $item): bool => 'question' === ($item['kind'] ?? '')
        ));
        $startedAt = $attempt->started_at ? Carbon::parse($attempt->started_at) : null;
        $submittedAt = $attempt->submitted_at
            ? Carbon::parse($attempt->submitted_at)
            : Carbon::parse($attempt->created_at ?? now());
        $totalQuestions = count($questionItems);
        $correctCount = count(array_filter(
            $questionItems,
            static fn (array $item): bool => 'correct' === ($item['status'] ?? '')
        ));
        $pendingCount = count(array_filter(
            $questionItems,
            static fn (array $item): bool => 'pending' === ($item['status'] ?? '')
        ));
        $incorrectCount = max(0, $totalQuestions - $correctCount - $pendingCount);
        $accuracyRate = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 1) : 0;
        $configuredMaxScore = max(0.0, (float)($attempt->total_score ?? 0));
        $questionMaxScore = array_sum(array_map(
            static fn (array $item): float => (float)($item['points'] ?? 0),
            $questionItems
        ));
        $maxScore = $configuredMaxScore > 0 ? $configuredMaxScore : $questionMaxScore;
        $earnedScore = $this->resolveEarnedPoints($attempt, $maxScore);
        $passScore = $this->resolvePassPoints(
            $attempt->pass_points ?? null,
            $attempt->pass_score ?? CenterExamResultConstants::PASS_SCORE,
            $maxScore
        );
        $outcome = $this->outcomeService->evaluate(collect([$attempt]))[(int)$attempt->id];
        $passScore = $outcome['evaluation']['pass_points'] ?? $passScore;
        $resultStatus = $outcome['status'];
        $isPass = CenterExamResultConstants::RESULT_STATUS_PASSED === $resultStatus;
        $passStatusLabel = CenterExamResultConstants::RESULT_STATUS_LABELS[$resultStatus]
            ?? CenterExamResultConstants::RESULT_STATUS_LABELS[CenterExamResultConstants::RESULT_STATUS_FAILED];
        $student = $this->resolveParticipant($attempt);

        return [
            'attempt' => $attempt,
            'exam' => $this->buildExamContext($attempt),
            'studentName' => $student['name'],
            'studentEmail' => $student['email'],
            'studentPhone' => $student['phone'],
            'studentCode' => $student['code'],
            'examTitle' => trim((string)($attempt->title ?? '')) ?: 'Bài kiểm tra',
            'examDescription' => trim((string)($attempt->description ?? '')),
            'attemptDateDisplay' => $submittedAt->format('d/m/Y H:i:s'),
            'summaryCards' => $this->buildSummaryCards(
                $earnedScore,
                $maxScore,
                $passScore,
                $startedAt,
                $submittedAt,
                $accuracyRate,
                $correctCount,
                $incorrectCount,
                $pendingCount,
                $totalQuestions,
                $resultStatus,
                $passStatusLabel
            ),
            'reviewItems' => $reviewItems,
            'sectionRows' => $this->presentation->sectionRows($outcome['evaluation']),
            'totalQuestions' => $totalQuestions,
            'correctCount' => $correctCount,
            'incorrectCount' => $incorrectCount,
            'pendingCount' => $pendingCount,
            'accuracyRate' => $accuracyRate,
            'earnedScore' => $earnedScore,
            'maxScore' => $maxScore,
            'isPass' => $isPass,
            'passStatusLabel' => $passStatusLabel,
            'passStatusClass' => $this->resolveStatusClass($resultStatus),
            'passStatusIcon' => $this->resolveStatusIcon($resultStatus, $isPass),
            'backRoute' => route($backRouteName),
            'pageTitle' => $pageTitle,
            'pageSubtitle' => $pageSubtitle,
        ];
    }

    /**
     * Get the questions used by one exam attempt.
     *
     * @param int $examId
     * @param int $attemptId
     *
     * @return Collection
     */
    public function getQuestionsForDetail(int $examId, int $attemptId): Collection
    {
        return $this->repository->getQuestions($examId, $attemptId);
    }

    /**
     * Resolve earned points from the stored point breakdown when available.
     *
     * @param object $attempt
     * @param float $maxScore
     *
     * @return float
     */
    public function resolveEarnedPoints(object $attempt, float $maxScore): float
    {
        $hasPointBreakdown = null !== ($attempt->mc_score_earned ?? null)
            || null !== ($attempt->essay_score_earned ?? null);

        if ($hasPointBreakdown) {
            return round(max(
                0.0,
                (float)($attempt->mc_score_earned ?? 0) + (float)($attempt->essay_score_earned ?? 0)
            ), 2);
        }

        $storedScore = max(0.0, (float)($attempt->score ?? 0));

        if ($maxScore <= 0) {
            return round($storedScore, 2);
        }

        return round(min($maxScore, ($storedScore / 100) * $maxScore), 2);
    }

    /**
     * Build review rows from question snapshots and submitted answers.
     *
     * @param Collection $questions
     * @param array $submittedAnswers
     * @param object $attempt
     *
     * @return array
     */
    private function buildReviewItems(Collection $questions, array $submittedAnswers, object $attempt): array
    {
        $manualGrades = $this->decodeArray($attempt->manual_grades);
        $isGraded = 'graded' === (string)($attempt->status ?? '')
            || 'fully_graded' === (string)($attempt->grading_status ?? '');
        $items = [];
        $number = 0;

        foreach ($questions as $question) {
            $type = strtoupper(trim((string)($question->type ?? '')));

            if ('GROUP_HEADER' === $type) {
                $items[] = [
                    'kind' => 'group_header',
                    'content' => $this->safeHtml($question->content ?? ''),
                ];
                continue;
            }

            $number++;
            $submitted = $this->resolveSubmittedAnswer($submittedAnswers, $question);
            $options = $this->resolveOptions($question);
            $isManual = in_array((string)($question->type ?? ''), KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES, true);
            $scoreEarned = $this->resolveManualGrade($manualGrades, $question);
            $status = $this->resolveQuestionStatus($submitted, $options, $isManual, $isGraded, $scoreEarned);
            $statusData = $this->resolveQuestionStatusData($status);
            $optionRows = $this->buildOptionRows($options, $submitted);

            $items[] = [
                'kind' => 'question',
                'number' => $number,
                'type' => (string)($question->type ?? ''),
                'section_name' => (string)($question->section_name ?? ''),
                'content' => $this->safeHtml($question->content ?? ''),
                'points' => (float)($question->points ?? 0),
                'status' => $status,
                'status_label' => $statusData['label'],
                'card_class' => $statusData['card_class'],
                'badge_class' => $statusData['badge_class'],
                'badge_icon' => $statusData['icon'],
                'status_color' => $statusData['color'],
                'explanation' => $this->safeHtml($question->explanation ?? ''),
                'display_mode' => empty($optionRows) ? 'text' : 'choice',
                'options' => $optionRows,
                'student_answer_text' => $this->formatAnswer($submitted, $options),
                'correct_answer_text' => $this->formatCorrectAnswer($options),
            ];
        }

        return $items;
    }

    /**
     * Build the exam context expected by detail consumers.
     *
     * @param object $attempt
     *
     * @return object
     */
    private function buildExamContext(object $attempt): object
    {
        $exam = new stdClass();
        $exam->id = (int)($attempt->exam_id ?? 0);
        $exam->title = (string)($attempt->title ?? '');
        $exam->description = (string)($attempt->description ?? '');
        $exam->exam_kind = (string)($attempt->exam_kind ?? '');
        $exam->pass_score = (float)($attempt->pass_score ?? CenterExamResultConstants::PASS_SCORE);
        $exam->pass_points = null === ($attempt->pass_points ?? null)
            ? null
            : (float)$attempt->pass_points;
        $exam->total_score = (float)($attempt->total_score ?? 0);
        $exam->center_lhp_id = $attempt->center_lhp_id ?? null;

        return $exam;
    }

    /**
     * Resolve the configured pass threshold to points.
     *
     * @param mixed $configuredPassPoints
     * @param mixed $configuredPassPercent
     * @param float $maxScore
     *
     * @return float
     */
    private function resolvePassPoints(
        mixed $configuredPassPoints,
        mixed $configuredPassPercent,
        float $maxScore
    ): float {
        if ($maxScore <= 0) {
            return 0.0;
        }

        if (null !== $configuredPassPoints && '' !== $configuredPassPoints) {
            return round(min($maxScore, max(0, (float)$configuredPassPoints)), 2);
        }

        $passPercent = min(100, max(0, (float)$configuredPassPercent));

        return round(($maxScore * $passPercent) / 100, 2);
    }

    /**
     * Resolve status for one question.
     *
     * @param mixed $submitted
     * @param array $options
     * @param bool $isManual
     * @param bool $isGraded
     * @param float $scoreEarned
     *
     * @return string
     */
    private function resolveQuestionStatus(
        mixed $submitted,
        array $options,
        bool $isManual,
        bool $isGraded,
        float $scoreEarned
    ): string {
        if ($isManual) {
            return $isGraded ? ($scoreEarned > 0 ? 'correct' : 'incorrect') : 'pending';
        }

        if (null === $submitted || [] === $submitted || '' === $submitted) {
            return 'incorrect';
        }

        $selected = $this->normalizeValues($submitted);
        $correct = array_values(array_map(
            static fn (object $option): string => (string)($option->id ?? ''),
            array_filter($options, static fn (object $option): bool => 1 === (int)($option->is_correct ?? 0))
        ));

        sort($selected);
        sort($correct);

        return $selected === $correct ? 'correct' : 'incorrect';
    }

    /**
     * Build the selectable answer rows for rendering.
     *
     * @param array $options
     * @param mixed $submitted
     *
     * @return array
     */
    private function buildOptionRows(array $options, mixed $submitted): array
    {
        $selected = $this->normalizeValues($submitted);

        return array_values(array_map(function (object $option, int $index) use ($selected): array {
            $id = (string)($option->id ?? '');
            $isSelected = in_array($id, $selected, true);
            $isCorrect = 1 === (int)($option->is_correct ?? 0);
            $classes = trim(implode(' ', array_filter([
                $isSelected ? 'is-selected' : '',
                $isCorrect ? 'is-correct-opt' : '',
                $isSelected && !$isCorrect ? 'is-wrong-opt' : '',
            ])));

            return [
                'label' => chr(65 + $index),
                'content' => $this->safeHtml($option->content ?? ''),
                'is_selected' => $isSelected,
                'is_correct' => $isCorrect,
                'class' => $classes,
                'state_label' => $isSelected && $isCorrect
                    ? 'Đã chọn (Đúng)'
                    : ($isSelected ? 'Đã chọn (Sai)' : ($isCorrect ? 'Đáp án đúng' : '')),
            ];
        }, $options, array_keys($options)));
    }

    /**
     * Resolve answer options from snapshot or fixed question data.
     *
     * @param object $question
     *
     * @return array
     */
    private function resolveOptions(object $question): array
    {
        if ($question->answers instanceof Collection) {
            $options = $question->answers->all();
        } else {
            $options = is_array($question->answers ?? null) ? $question->answers : [];
        }

        if (empty($options) && !empty($question->options_json)) {
            $decoded = json_decode((string)$question->options_json, true);
            $options = is_array($decoded) ? array_map(static fn (mixed $item): object => (object)$item, $decoded) : [];
        }

        return array_values(array_filter($options, static fn (mixed $option): bool => is_object($option)));
    }

    /**
     * Resolve submitted value using snapshot and legacy question keys.
     *
     * @param array $answers
     * @param object $question
     *
     * @return mixed
     */
    private function resolveSubmittedAnswer(array $answers, object $question): mixed
    {
        foreach ([(int)($question->id ?? 0), (int)($question->original_question_id ?? 0), (int)($question->bank_question_id ?? 0)] as $key) {
            if ($key > 0 && array_key_exists((string)$key, $answers)) {
                return $answers[(string)$key];
            }

            if ($key > 0 && array_key_exists($key, $answers)) {
                return $answers[$key];
            }
        }

        return null;
    }

    /**
     * Resolve a manual score using snapshot and legacy question keys.
     *
     * @param array $manualGrades
     * @param object $question
     *
     * @return float
     */
    private function resolveManualGrade(array $manualGrades, object $question): float
    {
        foreach ([(int)($question->id ?? 0), (int)($question->original_question_id ?? 0), (int)($question->bank_question_id ?? 0)] as $key) {
            if ($key > 0 && array_key_exists((string)$key, $manualGrades)) {
                return (float)$manualGrades[(string)$key];
            }

            if ($key > 0 && array_key_exists($key, $manualGrades)) {
                return (float)$manualGrades[$key];
            }
        }

        return 0.0;
    }

    /**
     * Format the selected answer for display.
     *
     * @param mixed $submitted
     * @param array $options
     *
     * @return string
     */
    private function formatAnswer(mixed $submitted, array $options): string
    {
        $values = $this->normalizeValues($submitted);

        if (empty($values)) {
            return '';
        }

        $contents = [];

        foreach ($options as $option) {
            if (in_array((string)($option->id ?? ''), $values, true)) {
                $contents[] = trim(strip_tags((string)($option->content ?? '')));
            }
        }

        return !empty($contents) ? implode('; ', $contents) : implode('; ', $values);
    }

    /**
     * Format the correct answer for display.
     *
     * @param array $options
     *
     * @return string
     */
    private function formatCorrectAnswer(array $options): string
    {
        return implode('; ', array_values(array_filter(array_map(
            static fn (object $option): string => trim(strip_tags((string)($option->content ?? ''))),
            array_filter($options, static fn (object $option): bool => 1 === (int)($option->is_correct ?? 0))
        ))));
    }

    /**
     * Build summary cards for the detail header.
     *
     * @param float $earnedScore
     * @param float $maxScore
     * @param float $passScore
     * @param Carbon|null $startedAt
     * @param Carbon $submittedAt
     * @param float $accuracyRate
     * @param int $correctCount
     * @param int $incorrectCount
     * @param int $pendingCount
     * @param int $totalQuestions
     * @param string $resultStatus
     * @param string $passStatusLabel
     *
     * @return array
     */
    private function buildSummaryCards(
        float $earnedScore,
        float $maxScore,
        float $passScore,
        ?Carbon $startedAt,
        Carbon $submittedAt,
        float $accuracyRate,
        int $correctCount,
        int $incorrectCount,
        int $pendingCount,
        int $totalQuestions,
        string $resultStatus,
        string $passStatusLabel
    ): array {
        $isPass = CenterExamResultConstants::RESULT_STATUS_PASSED === $resultStatus;
        $isPending = CenterExamResultConstants::RESULT_STATUS_NEED_GRADING === $resultStatus;

        $scoreValue = $this->formatPoint($earnedScore);
        $maxScoreValue = $this->formatPoint($maxScore);
        $passValue = $this->formatPoint($passScore);

        return [
            [
                'title' => CenterExamResultConstants::CARD_TITLE_TOTAL_SCORE,
                'value' => $scoreValue . ' / ' . $maxScoreValue . ' điểm',
                'icon' => CenterExamResultConstants::ICON_TROPHY,
                'color' => '#801c1c',
                'bg' => '#fdf2f2',
                'subtext' => 'Điểm đạt yêu cầu: ' . $passValue . ' / ' . $maxScoreValue,
            ],
            [
                'title' => CenterExamResultConstants::CARD_TITLE_TOTAL_TIME,
                'value' => $this->formatDuration($startedAt, $submittedAt),
                'icon' => CenterExamResultConstants::ICON_CLOCK,
                'color' => '#0284c7',
                'bg' => '#f0f9ff',
                'subtext' => 'Bắt đầu: ' . ($startedAt ? $startedAt->format('H:i:s') : '—'),
            ],
            [
                'title' => CenterExamResultConstants::CARD_TITLE_ATTEMPT_DATE,
                'value' => $submittedAt->format('d/m/Y'),
                'icon' => CenterExamResultConstants::ICON_CALENDAR,
                'color' => '#4f46e5',
                'bg' => '#eeeffe',
                'subtext' => $submittedAt->format('H:i:s'),
            ],
            [
                'title' => CenterExamResultConstants::CARD_TITLE_ACCURACY_RATE,
                'value' => $accuracyRate . '%',
                'icon' => CenterExamResultConstants::ICON_PIE_CHART,
                'color' => '#16a34a',
                'bg' => '#f0fdf4',
                'subtext' => $correctCount . '/' . $totalQuestions . ' câu chính xác',
            ],
            [
                'title' => CenterExamResultConstants::CARD_TITLE_TOTAL_QUESTIONS,
                'value' => $totalQuestions . ' câu',
                'icon' => CenterExamResultConstants::ICON_LIST,
                'color' => '#d97706',
                'bg' => '#fffbeb',
                'subtext' => $pendingCount > 0 ? $pendingCount . ' câu chờ chấm' : $incorrectCount . ' câu chưa đúng',
            ],
            [
                'title' => CenterExamResultConstants::CARD_TITLE_STATUS,
                'value' => $passStatusLabel,
                'icon' => $this->resolveStatusIcon($resultStatus, $isPass),
                'color' => $isPending ? '#c2410c' : ($isPass ? '#15803d' : '#b91c1c'),
                'bg' => $isPending ? '#fff7ed' : ($isPass ? '#f0fdf4' : '#fef2f2'),
                'subtext' => $isPending ? 'Đang chờ giáo viên chấm' : ($isPass ? 'Chúc mừng đã hoàn thành!' : 'Cần cố gắng hơn'),
            ],
        ];
    }

    /**
     * Resolve participant display fields.
     *
     * @param object $attempt
     *
     * @return array
     */
    private function resolveParticipant(object $attempt): array
    {
        $isGuest = 'guest' === (string)($attempt->participant_type ?? '');

        return [
            'name' => $isGuest
                ? (trim((string)($attempt->lead_ho_ten ?? '')) ?: 'Khách hàng')
                : (trim((string)(($attempt->hodem ?? '') . ' ' . ($attempt->ten_sv ?? ''))) ?: ($attempt->masv ?? 'Học viên')),
            'email' => $isGuest ? trim((string)($attempt->lead_email ?? '')) : trim((string)($attempt->student_email ?? '')),
            'phone' => $isGuest ? trim((string)($attempt->lead_phone ?? '')) : trim((string)($attempt->student_phone ?? '')),
            'code' => $isGuest ? ($attempt->lead_id ? 'LEAD #' . $attempt->lead_id : 'KHÁCH') : ($attempt->masv ?? '—'),
        ];
    }

    /**
     * Resolve question badge presentation values.
     *
     * @param string $status
     *
     * @return array
     */
    private function resolveQuestionStatusData(string $status): array
    {
        return match ($status) {
            'correct' => [
                'label' => 'Chính xác',
                'card_class' => 'st-correct',
                'badge_class' => 'badge-correct',
                'icon' => 'fa-check-circle',
                'color' => '#047857',
            ],
            'pending' => [
                'label' => 'Đang chờ chấm',
                'card_class' => 'st-pending',
                'badge_class' => 'badge-pending',
                'icon' => 'fa-clock-o',
                'color' => '#b45309',
            ],
            default => [
                'label' => 'Chưa đúng',
                'card_class' => 'st-incorrect',
                'badge_class' => 'badge-incorrect',
                'icon' => 'fa-times-circle',
                'color' => '#b91c1c',
            ],
        };
    }

    /**
     * Resolve attempt status CSS class.
     *
     * @param string $status
     *
     * @return string
     */
    private function resolveStatusClass(string $status): string
    {
        return match ($status) {
            CenterExamResultConstants::RESULT_STATUS_PASSED => 'kq-status-passed',
            CenterExamResultConstants::RESULT_STATUS_NEED_GRADING => 'kq-status-need-grading',
            default => 'kq-status-failed',
        };
    }

    /**
     * Resolve attempt status icon.
     *
     * @param string $status
     * @param bool $isPass
     *
     * @return string
     */
    private function resolveStatusIcon(string $status, bool $isPass): string
    {
        return CenterExamResultConstants::RESULT_STATUS_NEED_GRADING === $status
            ? CenterExamResultConstants::ICON_CLOCK
            : ($isPass ? CenterExamResultConstants::ICON_CHECK_CIRCLE : CenterExamResultConstants::ICON_TIMES_CIRCLE);
    }

    /**
     * Normalize JSON into an array.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function decodeArray(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string)$value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Normalize a submitted answer into comparable string values.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function normalizeValues(mixed $value): array
    {
        $values = is_array($value) ? $value : (null === $value ? [] : [$value]);

        return array_values(array_unique(array_filter(
            array_map(static fn (mixed $item): string => trim((string)$item), $values),
            static fn (string $item): bool => '' !== $item
        )));
    }

    /**
     * Sanitize rich question content before Blade renders it.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function safeHtml(mixed $value): string
    {
        return render_safe_html((string)($value ?? ''));
    }

    /**
     * Format the attempt duration.
     *
     * @param Carbon|null $startedAt
     * @param Carbon $submittedAt
     *
     * @return string
     */
    private function formatDuration(?Carbon $startedAt, Carbon $submittedAt): string
    {
        if (!$startedAt) {
            return '—';
        }

        $seconds = abs($startedAt->diffInSeconds($submittedAt));
        $minutes = intdiv($seconds, 60);

        return $minutes . ' phút ' . ($seconds % 60) . ' giây';
    }

    /**
     * Format one point value without redundant trailing zeroes.
     *
     * @param float $value
     *
     * @return string
     */
    private function formatPoint(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}

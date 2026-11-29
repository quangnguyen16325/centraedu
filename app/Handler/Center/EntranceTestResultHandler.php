<?php

namespace App\Handler\Center;

use App\Constants\CenterLeadConstants;
use App\Constants\EntranceTestResultConstants;
use App\Repository\Center\EntranceTestResultRepository;
use App\Services\Center\ExamAttemptDetailService;
use App\Services\Center\EntranceTestResultService;
use App\Validators\Request\EntranceTestResultValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EntranceTestResultHandler
{
    /**
     * Initialize the entrance test result handler.
     *
     * @param EntranceTestResultRepository $repository
     * @param EntranceTestResultService $service
     * @param EntranceTestResultValidator $validator
     * @param ExamAttemptDetailService $attemptDetailService
     *
     * @return void
     */
    public function __construct(
        private readonly EntranceTestResultRepository $repository,
        private readonly EntranceTestResultService $service,
        private readonly EntranceTestResultValidator $validator,
        private readonly ExamAttemptDetailService $attemptDetailService
    ) {
    }

    /**
     * Build entrance test result list data.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        $filters = $this->normalizeFilters($this->validator->validateIndex($request));
        $this->assertValidFilters($filters);

        $results = $this->repository->paginate($filters);
        $results->setCollection(
            $this->formatRows($results->getCollection(), (int)$results->firstItem())
        );
        $stats = $this->repository->getStats($filters);
        $statItems = [
            ['icon' => 'fa-clipboard', 'count' => (int)($stats->total_attempts ?? 0), 'label' => 'Tổng bài làm', 'type' => 'primary'],
            ['icon' => 'fa-users', 'count' => (int)($stats->total_candidates ?? 0), 'label' => 'Tổng thí sinh', 'type' => 'info'],
            ['icon' => 'fa-graduation-cap', 'count' => (int)($stats->total_students ?? 0), 'label' => 'Học viên', 'type' => 'success'],
            ['icon' => 'fa-user-o', 'count' => (int)($stats->total_guests ?? 0), 'label' => 'Khách', 'type' => 'warning'],
        ];
        $testOptions = $this->repository->getTestOptions()
            ->map(fn (object $test): array => [
                'value' => (string)$test->id,
                'label' => $test->title,
            ]);
        $examOptions = $this->repository->getExamOptions()
            ->map(fn (object $exam): array => [
                'value' => (string)$exam->id,
                'label' => $exam->title,
            ]);
        $statusOptions = [
            ['value' => 'student', 'label' => 'Học viên'],
            ['value' => 'guest', 'label' => 'Khách'],
        ];
        $queryParameters = array_filter(
            $filters,
            fn (mixed $value): bool => null !== $value && '' !== $value
        );

        return [
            'results' => $results,
            'filters' => $filters,
            'testOptions' => $testOptions,
            'examOptions' => $examOptions,
            'statusOptions' => $statusOptions,
            'statItems' => $statItems,
            'stats' => [
                'total_attempts' => (int)($stats->total_attempts ?? 0),
                'total_candidates' => (int)($stats->total_candidates ?? 0),
                'total_passed' => (int)($stats->total_passed ?? 0),
                'total_failed' => (int)($stats->total_failed ?? 0),
            ],
            'hasFilters' => '' !== $filters['search']
                || null !== $filters['test_id']
                || null !== $filters['exam_id']
                || '' !== $filters['status']
                || '' !== $filters['date_from']
                || '' !== $filters['date_to'],
            'indexRoute' => route(EntranceTestResultConstants::ROUTE_INDEX),
            'exportAllRoute' => route(EntranceTestResultConstants::ROUTE_EXPORT_ALL, $queryParameters),
            'exportNewContactsRoute' => route(
                EntranceTestResultConstants::ROUTE_EXPORT_NEW_CONTACTS,
                $queryParameters
            ),
        ];
    }

    /**
     * Download all filtered entrance test results.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return BinaryFileResponse
     */
    public function exportAll(Request $request): BinaryFileResponse
    {
        $filters = $this->normalizeFilters($this->validator->validateIndex($request));
        $this->assertValidFilters($filters);

        return $this->service->download($filters, EntranceTestResultConstants::EXPORT_ALL);
    }

    /**
     * Download unique new entrance test contacts.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return BinaryFileResponse
     */
    public function exportNewContacts(Request $request): BinaryFileResponse
    {
        $filters = $this->normalizeFilters($this->validator->validateIndex($request));
        $this->assertValidFilters($filters);

        return $this->service->download($filters, EntranceTestResultConstants::EXPORT_NEW_CONTACTS);
    }

    /**
     * Build the detail view for one entrance test attempt.
     *
     * @param int $attemptId
     *
     * @throws NotFoundHttpException
     *
     * @return array
     */
    public function getDetailData(int $attemptId): array
    {
        $placementAttempt = $this->repository->findAttemptById($attemptId);

        if (!$placementAttempt || empty($placementAttempt->exam_attempt_id)) {
            throw new NotFoundHttpException();
        }

        $sourceData = $this->attemptDetailService->build(
            (int)$placementAttempt->exam_attempt_id,
            CenterLeadConstants::EXAM_KIND_MOCK_TEST,
            EntranceTestResultConstants::ROUTE_INDEX,
            EntranceTestResultConstants::DETAIL_PAGE_TITLE,
            EntranceTestResultConstants::DETAIL_PAGE_SUBTITLE
        );

        if (null === $sourceData) {
            throw new NotFoundHttpException();
        }

        $sourceAttempt = $sourceData['attempt'];
        $exam = $sourceData['exam'];
        $exam->title = trim((string)($placementAttempt->test_title ?? '')) ?: $exam->title;
        $questions = $this->attemptDetailService->getQuestionsForDetail(
            (int)$sourceAttempt->exam_id,
            (int)$sourceAttempt->id
        );
        $configuredExamScore = (float)($exam->total_score ?? 0);
        $totalPoints = $configuredExamScore > 0
            ? $configuredExamScore
            : max(1.0, (float)($placementAttempt->max_score ?? 10));
        $storedScore = (float)($placementAttempt->score ?? 0);

        if ($storedScore > $totalPoints && $totalPoints > 0) {
            $earnedPoints = round(($storedScore / 100) * $totalPoints, 2);
            $scorePercent = $storedScore;
        } else {
            $earnedPoints = $storedScore;
            $scorePercent = round(($storedScore / $totalPoints) * 100, 1);
        }
        $passScore = (float)($placementAttempt->test_pass_score ?? $exam->pass_score ?? 50);
        $passPercent = $passScore > $totalPoints
            ? $passScore
            : round(($passScore / $totalPoints) * 100, 1);
        $totalQuestions = (int)($placementAttempt->total_questions ?? 0);
        $correctCount = (int)($placementAttempt->correct_count ?? 0);
        $accuracy = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 1) : 0;

        return [
            'test' => $placementAttempt,
            'exam' => $exam,
            'attempt' => $placementAttempt,
            'result' => (object)[
                'score_percent' => $scorePercent,
                'earned_points' => $earnedPoints,
                'total_points' => $totalPoints,
                'pass_points' => round(($passPercent / 100) * $totalPoints, 2),
                'correct' => $correctCount,
                'total' => $totalQuestions,
                'accuracy' => $accuracy,
                'is_passed' => (bool)($placementAttempt->is_passed ?? false),
                'is_pending_manual_grading' => false,
            ],
            'questions' => $questions,
            'submittedAnswers' => $this->decodeAnswers($sourceAttempt->answers ?? []),
            'canShowExplanation' => true,
            'canShowImmediateResult' => true,
            'accuracy' => $accuracy,
            'durationDisplay' => $this->formatDuration(
                $placementAttempt->started_at ?? null,
                $placementAttempt->submitted_at ?? null
            ),
            'candidateName' => trim((string)($placementAttempt->ho_ten ?? '')),
            'candidateEmail' => trim((string)($placementAttempt->email ?? '')),
            'candidatePhone' => trim((string)($placementAttempt->phone ?? '')),
            'title' => 'Kết quả kiểm tra đầu vào — ' . $exam->title,
            'backUrl' => route(EntranceTestResultConstants::ROUTE_INDEX),
            'backActionLabel' => 'Danh sách kết quả',
            'layout' => 'trungtam.center_admin_master',
        ];
    }

    /**
     * Normalize result filters.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeFilters(array $filters): array
    {
        return [
            'search' => trim((string)($filters['search'] ?? '')),
            'test_id' => empty($filters['test_id']) ? null : (int)$filters['test_id'],
            'exam_id' => empty($filters['exam_id']) ? null : (int)$filters['exam_id'],
            'status' => trim((string)($filters['status'] ?? '')),
            'date_from' => trim((string)($filters['date_from'] ?? '')),
            'date_to' => trim((string)($filters['date_to'] ?? '')),
        ];
    }

    /**
     * Decode submitted answers from an exam attempt.
     *
     * @param mixed $answers
     *
     * @return array
     */
    private function decodeAnswers(mixed $answers): array
    {
        if (is_array($answers)) {
            return $answers;
        }

        $decoded = json_decode((string)$answers, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Assert entrance test filter business rules.
     *
     * @param array $filters
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function assertValidFilters(array $filters): void
    {
        if ('' !== $filters['date_from']
            && '' !== $filters['date_to']
            && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages([
                'date_to' => 'Đến ngày phải bằng hoặc sau Từ ngày.',
            ]);
        }
    }

    /**
     * Format result rows for rendering.
     *
     * @param Collection $rows
     * @param int $firstItem
     *
     * @return Collection
     */
    private function formatRows(Collection $rows, int $firstItem): Collection
    {
        return $rows->values()->map(function (object $row, int $index) use ($firstItem): object {
            $row->row_number = $firstItem + $index;
            $row->candidate_name = trim((string)($row->candidate_name ?? '')) ?: '—';
            $row->candidate_email = trim((string)($row->candidate_email ?? '')) ?: '—';
            $row->candidate_phone = trim((string)($row->candidate_phone ?? '')) ?: '—';
            $rawMasv = trim((string)($row->masv ?? ''));
            $row->candidate_masv = !empty($rawMasv) ? $rawMasv : '—';
            $row->is_student = 1 === (int)($row->is_student ?? 0);
            $row->candidate_type_label = $row->is_student ? 'Học viên' : 'Khách';
            $row->candidate_type_class = $row->is_student ? 'student' : 'guest';
            $row->test_title = trim((string)($row->test_title ?? '')) ?: 'Bài kiểm tra đầu vào';
            $row->exam_title = trim((string)($row->exam_title ?? '')) ?: '—';

            $correctCount = (int)($row->correct_count ?? 0);
            $totalQuestions = (int)($row->total_questions ?? 0);
            $accuracy = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 1) : 0;
            $row->accuracy_display = $totalQuestions > 0 ? "{$correctCount}/{$totalQuestions} ({$accuracy}%)" : '—';

            $row->is_passed_bool = true;
            $row->status_label = 'Đã hoàn thành';
            $row->status_badge_class = 'success';

            $row->duration_display = $this->formatDuration($row->started_at ?? null, $row->submitted_at ?? null);
            $row->submitted_at_display = $row->submitted_at
                ? Carbon::parse($row->submitted_at)->format('d/m/Y H:i')
                : ($row->created_at ? Carbon::parse($row->created_at)->format('d/m/Y H:i') : '—');

            $score = (float)($row->score ?? 0);
            $configuredExamScore = (float)($row->exam_total_score ?? 0);
            $maxScore = $configuredExamScore > 0 ? $configuredExamScore : (float)($row->max_score ?? 10);

            if ($score > $maxScore && $maxScore > 0) {
                $score = round(($score / 100) * $maxScore, 2);
            } elseif ($maxScore > 0 && $totalQuestions > 0 && $correctCount >= 0) {
                $expectedPercent = round(($correctCount / $totalQuestions) * 100, 1);

                if (abs($score - $expectedPercent) <= 2.0 && abs($score - (($expectedPercent / 100) * $maxScore)) > 1.0) {
                    $score = round(($score / 100) * $maxScore, 2);
                }
            }
            $row->score_display = $this->formatScore($score, $maxScore);
            $row->detail_url = route(EntranceTestResultConstants::ROUTE_DETAIL, ['attemptId' => $row->attempt_id]);

            return $row;
        });
    }

    /**
     * Format an attempt duration.
     *
     * @param mixed $startedAt
     * @param mixed $submittedAt
     *
     * @return string
     */
    private function formatDuration(mixed $startedAt, mixed $submittedAt): string
    {
        if (!$startedAt || !$submittedAt) {
            return '—';
        }

        $seconds = (int)max(0, Carbon::parse($startedAt)->diffInSeconds(Carbon::parse($submittedAt)));
        $minutes = intdiv($seconds, 60);
        $remainingSeconds = $seconds % 60;

        return $minutes > 0
            ? $minutes . ' phút ' . $remainingSeconds . ' giây'
            : $remainingSeconds . ' giây';
    }

    /**
     * Format an entrance test score on its point scale.
     *
     * @param float $score
     * @param float $maxScore
     *
     * @return string
     */
    private function formatScore(float $score, float $maxScore): string
    {
        return $this->formatPoint($score) . ' / ' . $this->formatPoint($maxScore);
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

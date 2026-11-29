<?php

namespace App\Handler\Center;

use App\Constants\CenterLeadConstants;
use App\Services\Center\AdminExamResultService;
use App\Repository\Center\AdminKqDauVaoRepository;
use App\Constants\CenterExamResultConstants;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;

class AdminExamResultHandler
{
    public function __construct(
        private readonly AdminExamResultService $service,
        private readonly AdminKqDauVaoRepository $kqDauVaoRepository
    ) {
    }

    /**
     * Build result list data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        return $this->service->getIndexData($request, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT);
    }

    /**
     * Send one result email.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return array
     */
    public function sendResultEmail(int $attemptId, ?Request $request = null): array
    {
        return $this->service->sendResultEmail($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT, $request);
    }

    /**
     * Delete one result attempt.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return string
     */
    public function deleteAttempt(int $attemptId, ?Request $request = null): string
    {
        return $this->service->deleteAttempt($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT, $request);
    }

    /**
     * Build detailed result data.
     *
     * @param int $attemptId
     * @param Request $request
     *
     * @return array
     */
    public function showDetail(int $attemptId, Request $request): array
    {
        return $this->service->showDetail($attemptId, $request, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT);
    }

    /**
     * Export one result as PDF.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return Response|RedirectResponse
     */
    public function exportPdf(int $attemptId, ?Request $request = null): Response|RedirectResponse
    {
        return $this->service->exportPdf($attemptId, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT, $request);
    }

    /**
     * Build the filtered result list URL.
     *
     * @param Request $request
     *
     * @return string
     */
    public function getIndexUrl(Request $request): string
    {
        return $this->service->getIndexUrl($request, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT);
    }

    /**
     * Build entrance exam result list data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getEntranceExamIndexData(array $filters = []): array
    {
        $q = $this->kqDauVaoRepository->getEntranceExamAttempts($filters);

        $statsQ = clone $q;
        $allRows = $statsQ->get();
        $statTotal = $allRows->count();
        $statPass = $allRows->where('score', '>=', CenterExamResultConstants::PASS_SCORE)->count();
        $statFail = $allRows->where('score', '<', CenterExamResultConstants::PASS_SCORE)->count();

        $results = $q->paginate(20)->withQueryString();
        $results->setCollection(
            $this->formatEntranceExamResults(
                $results->getCollection(),
                (int)$results->firstItem()
            )
        );
        $exams = $this->kqDauVaoRepository->getEntranceExams();
        $examCount = $this->kqDauVaoRepository->countEntranceExams();

        $normalizedFilters = [
            'q' => trim((string)($filters['q'] ?? '')),
            'exam_id' => !empty($filters['exam_id']) ? (int)$filters['exam_id'] : null,
            'result' => trim((string)($filters['result'] ?? '')),
        ];

        $hasFilters = !empty($normalizedFilters['q']) || !empty($normalizedFilters['exam_id']) || !empty($normalizedFilters['result']);
        $hasAdvancedFilters = $hasFilters;

        $activeFilters = [];

        if (!empty($normalizedFilters['exam_id'])) {
            $selectedExam = $exams->firstWhere('id', $normalizedFilters['exam_id']);
            $activeFilters[] = [
                'icon' => 'fa-file-text-o',
                'text' => 'Đề thi: ' . ($selectedExam->ten ?? ('#' . $normalizedFilters['exam_id'])),
            ];
        }

        if (!empty($normalizedFilters['result'])) {
            $activeFilters[] = [
                'icon' => 'fa-check-circle-o',
                'text' => 'Kết quả: ' . ('pass' === $normalizedFilters['result'] ? 'Đạt' : 'Chưa đạt'),
            ];
        }

        if (!empty($normalizedFilters['q'])) {
            $activeFilters[] = [
                'icon' => 'fa-search',
                'text' => 'Từ khóa: ' . $normalizedFilters['q'],
            ];
        }

        return compact(
            'results',
            'exams',
            'statTotal',
            'statPass',
            'statFail',
            'examCount',
            'hasFilters',
            'hasAdvancedFilters',
            'activeFilters',
            'filters'
        );
    }

    /**
     * Format entrance exam rows for the view.
     *
     * @param Collection $results
     * @param int $firstItem
     *
     * @return Collection
     */
    private function formatEntranceExamResults(Collection $results, int $firstItem): Collection
    {
        return $results->values()->map(function (object $result, int $index) use ($firstItem): object {
            $result->row_number = $firstItem + $index;
            $result->max_score = $result->diem_toi_da ?? 10;
            $result->is_pass = ($result->score ?? 0) >= CenterExamResultConstants::PASS_SCORE;
            $result->created_at_display = $result->created_at
                ? Carbon::parse($result->created_at)->format('d/m/Y H:i')
                : '—';

            return $result;
        });
    }
}

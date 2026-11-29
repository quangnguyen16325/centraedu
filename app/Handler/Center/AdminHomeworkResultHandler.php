<?php

namespace App\Handler\Center;

use App\Constants\CenterHomeworkConstants;
use App\Constants\CommonConstants;
use App\Handler\Center\BaiTapVeNha\GiangVienHomeWorkHandler;
use App\Repository\Center\AdminHomeworkResultRepository;
use App\Validators\Request\AdminHomeworkResultValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdminHomeworkResultHandler
{
    public function __construct(
        private readonly AdminHomeworkResultRepository $repository,
        private readonly GiangVienHomeWorkHandler $giangVienHomeWorkHandler,
        private readonly AdminHomeworkResultValidator $validator
    ) {
    }

    /**
     * Build index data for homework results listing page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        $validated = $this->validator->validateIndexFilters($request);
        $search = $validated['q'] ?? null;
        $lopHocId = isset($validated['lop_hoc_id']) ? (int)$validated['lop_hoc_id'] : null;
        $trangThai = $validated['trang_thai'] ?? null;
        $homeworkFilter = $validated['bai_tap_id'] ?? null;

        if (null !== $homeworkFilter && ctype_digit($homeworkFilter)) {
            $homeworkFilter = CenterHomeworkConstants::SOURCE_MODERN . ':' . $homeworkFilter;
        }

        $homeworkSource = null;
        $baiTapId = null;

        if (null !== $homeworkFilter) {
            [$homeworkSource, $homeworkId] = explode(':', $homeworkFilter, 2);
            $baiTapId = (int)$homeworkId;
        }

        $studentGroups = $this->formatSubmissionDates(
            $this->repository->getGroupedSubmissions($search, $lopHocId, $baiTapId, $trangThai, $homeworkSource)
        );
        $totalSubmissions = $studentGroups->sum('total_submitted');
        $totalGraded = $studentGroups->sum('total_graded');
        $normalizedSearch = null !== $search ? trim($search) : '';

        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $perPage = CommonConstants::DEFAULT_PAGINATION_LIMIT;
        $currentPageItems = $studentGroups->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedGroups = new LengthAwarePaginator(
            $currentPageItems,
            $studentGroups->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );
        $paginatedGroups->withQueryString();

        $hasClassFilter = null !== $lopHocId && $lopHocId > 0;
        $hasHomeworkFilter = null !== $homeworkFilter;
        $hasStatusFilter = !empty($trangThai);
        $hasFilter = '' !== $normalizedSearch || $hasClassFilter || $hasHomeworkFilter || $hasStatusFilter;

        return [
            'studentGroups' => $paginatedGroups,
            'stats' => [
                'total_students' => $studentGroups->count(),
                'total_submissions' => $totalSubmissions,
                'total_graded' => $totalGraded,
                'total_ungraded' => max(0, $totalSubmissions - $totalGraded),
            ],
            'filters' => [
                'q' => $normalizedSearch,
                'lop_hoc_id' => $lopHocId ? (string) $lopHocId : '',
                'bai_tap_id' => $homeworkFilter ?? '',
                'trang_thai' => $trangThai ?: '',
                'has_filter' => $hasFilter,
            ],
            'classListOptions' => $this->repository->getClassFilterOptions(),
            'homeworkListOptions' => $this->repository->getHomeworkFilterOptions(),
            'statusOptions' => [
                ['value' => 'cho_cham', 'label' => 'Chờ chấm điểm', 'title' => 'Chờ chấm điểm', 'attributes' => []],
                ['value' => 'da_cham', 'label' => 'Đã chấm điểm', 'title' => 'Đã chấm điểm', 'attributes' => []],
            ],
        ];
    }

    /**
     * Get submission detail data for the grading view.
     *
     * @param int $submissionId
     * @param string $source
     *
     * @throws HttpException
     *
     * @return array
     */
    public function getSubmissionDetail(int $submissionId, string $source): array
    {
        if (CenterHomeworkConstants::SOURCE_LEGACY === $source) {
            return $this->getLegacySubmissionDetail($submissionId);
        }

        return $this->giangVienHomeWorkHandler->getGradingDetail($submissionId);
    }

    /**
     * Get legacy submission detail with empty question collections.
     *
     * @param int $submissionId
     *
     * @throws HttpException
     *
     * @return array
     */
    public function getLegacySubmissionDetail(int $submissionId): array
    {
        $submission = $this->repository->getLegacySubmissionDetail($submissionId);

        if (!$submission) {
            abort(404);
        }

        if (null === $submission->matched_homework_id) {
            $submission->tieu_de = CenterHomeworkConstants::MISSING_HOMEWORK_LABEL;

            if (!empty($submission->bai_tap_id)) {
                $submission->tieu_de .= ' (#' . $submission->bai_tap_id . ')';
            }
        } elseif (empty($submission->tieu_de)) {
            $submission->tieu_de = 'Chưa cập nhật';
        }

        $submission->display_auto_score = 0.0;
        $submission->display_final_score = (float)($submission->diem ?? 0);
        $submission->homework_file_name = !empty($submission->homework_file_path)
            ? basename((string)$submission->homework_file_path)
            : null;

        return [
            'submission' => $submission,
            'questions' => collect(),
            'homeworkFiles' => collect(),
            'questionRows' => collect(),
            'answerRows' => collect(),
        ];
    }

    /**
     * Format submission dates for the results view.
     *
     * @param Collection $studentGroups
     *
     * @return Collection
     */
    private function formatSubmissionDates(Collection $studentGroups): Collection
    {
        return $studentGroups->map(function (array $studentGroup) {
            $studentGroup['class_groups'] = $studentGroup['class_groups']->map(function (array $classGroup) {
                $classGroup['submissions'] = $classGroup['submissions']->map(function (array $submission) {
                    $submittedAt = $submission['ngay_nop'] ?? $submission['created_at'] ?? null;
                    $score = $submission['diem'] ?? null;
                    $submission['submitted_at_display'] = $submittedAt ? Carbon::parse($submittedAt)->format('d/m/Y H:i') : '—';
                    $submission['score_class'] = null === $score
                        ? null
                        : $this->resolveScoreClass((float)$score);

                    return $submission;
                });

                return $classGroup;
            });

            return $studentGroup;
        });
    }

    /**
     * Resolve the display class for a graded submission.
     *
     * @param float $score
     *
     * @return string
     */
    private function resolveScoreClass(float $score): string
    {
        if ($score >= 7) {
            return 'high';
        }

        return $score >= 5 ? 'mid' : 'low';
    }
}

<?php

namespace App\Services\Center;

use App\Common\Constant;
use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassAssignmentConstants;
use App\Exports\KaiwaHomeworkResultsExport;
use App\Exports\StudentStatusExport;
use App\Repository\Center\BaoCaoRepository;
use App\Repository\Center\HomeworkResultsRepository;
use App\Validators\Request\BaoCaoValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\LazyCollection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use stdClass;

class BaoCaoStudentReportService
{
    public function __construct(
        private readonly HomeworkResultsRepository $homeworkResultsRepository,
        private readonly BaoCaoRepository $repository,
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly BaoCaoValidator $validator
    ) {
    }

    /**
     * Process student-status report for the view.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processStudentStatus(Request $request): array|BinaryFileResponse
    {
        $validated = $this->validator->validateStudentStatusFilters($request);
        $filters = $this->resolveStudentStatusFilters($validated);

        if (in_array($validated['export'] ?? null, [BaoCaoConstants::STUDENT_STATUS_EXPORT_TYPE, 'excel'], true)) {
            $rows = $this->repository->getStudentStatusRowsCursor($filters)
                ->map(fn (stdClass $row): stdClass => $this->enrichStudentStatusRow($row));

            return $this->exportStudentStatusExcel($rows);
        }

        $data = $this->getStudentStatus($filters);
        $viewConfig = $this->getStudentStatusViewConfig();
        $stats = $this->repository->getStudentStatusOverview([]);

        return array_merge(
            $data,
            $viewConfig,
            [
                'classes' => $this->getClasses(),
                'filters' => $filters,
                'stats' => $stats,
            ]
        );
    }

    /**
     * Export student-status report as an Excel workbook.
     *
     * @param LazyCollection $rows
     *
     * @return BinaryFileResponse
     */
    public function exportStudentStatusExcel(LazyCollection $rows): BinaryFileResponse
    {
        set_time_limit(0);
        $filename = BaoCaoConstants::STUDENT_STATUS_EXPORT_FILENAME_PREFIX . date('Y-m-d') . '.xlsx';

        return Excel::download(new StudentStatusExport($rows), $filename);
    }

    /**
     * Get student-status report rows.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getStudentStatus(array $filters): array
    {
        try {
            $rows = $this->repository->getStudentStatusRows(
                $filters,
                Constant::STUDENT_STATUS_PAGE_SIZE
            );
            $rows->setCollection(
                $rows->getCollection()->map(
                    fn (stdClass $row) => $this->enrichStudentStatusRow($row)
                )
            );
        } catch (Exception $e) {
            $rows = new LengthAwarePaginator([], 0, Constant::STUDENT_STATUS_PAGE_SIZE);
        }

        return compact('rows');
    }

    /**
     * Process student-results report for the view.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processStudentResults(Request $request): array
    {
        $filters = $this->validateAndResolveStudentResultsFilters($request);
        $result = $this->getStudentResults($filters['lhp_id'], $filters['search']);
        $viewConfig = $this->getStudentResultsViewConfig();
        $classes = $this->getClasses();
        $classSelectOptions = $this->buildClassSelectOptions();
        $sortSelectOptions = $this->buildStudentResultsSortSelectOptions();

        return array_merge(
            $result,
            $viewConfig,
            [
                'filters' => $filters,
                'classes' => $classes,
                'classSelectOptions' => $classSelectOptions,
                'sortSelectOptions' => $sortSelectOptions,
            ]
        );
    }

    /**
     * Validate and resolve student-results filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveStudentResultsFilters(Request $request): array
    {
        $validated = $this->validator->validateStudentResultsFilters($request);

        return $this->resolveStudentResultsFilters($validated);
    }

    /**
     * Resolve filters for student-results report.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveStudentResultsFilters(array $validated): array
    {
        return [
            'search' => $validated['search'] ?? null,
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
        ];
    }

    /**
     * Get view configuration for student-results report.
     *
     * @return array
     */
    public function getStudentResultsViewConfig(): array
    {
        return [
            'studentResultsTitle' => BaoCaoConstants::STUDENT_RESULTS_TITLE,
            'studentResultsSubtitle' => BaoCaoConstants::STUDENT_RESULTS_SUBTITLE,
            'studentResultsSearchPlaceholder' => BaoCaoConstants::STUDENT_RESULTS_SEARCH_PLACEHOLDER,
            'studentResultsSortPlaceholder' => BaoCaoConstants::STUDENT_RESULTS_SORT_PLACEHOLDER,
            'studentResultsSortOptions' => BaoCaoConstants::STUDENT_RESULTS_SORT_OPTIONS,
            'studentResultsExportLabel' => BaoCaoConstants::STUDENT_RESULTS_EXPORT_LABEL,
            'studentResultsExportFilename' => BaoCaoConstants::STUDENT_RESULTS_EXPORT_FILENAME,
            'studentResultsEmptyMessage' => BaoCaoConstants::STUDENT_RESULTS_EMPTY_MESSAGE,
            'studentResultsStatTotal' => BaoCaoConstants::STUDENT_RESULTS_STAT_TOTAL,
            'studentResultsStatAvgScore' => BaoCaoConstants::STUDENT_RESULTS_STAT_AVG_SCORE,
            'studentResultsStatPassed' => BaoCaoConstants::STUDENT_RESULTS_STAT_PASSED,
            'studentResultsStatFailed' => BaoCaoConstants::STUDENT_RESULTS_STAT_FAILED,
            'studentResultsStatPassRate' => BaoCaoConstants::STUDENT_RESULTS_STAT_PASS_RATE,
            'studentResultsDetailButton' => BaoCaoConstants::STUDENT_RESULTS_DETAIL_BUTTON,
            'studentResultsDetailTitlePrefix' => BaoCaoConstants::STUDENT_RESULTS_DETAIL_TITLE_PREFIX,
            'studentResultsCloseLabel' => BaoCaoConstants::STUDENT_RESULTS_CLOSE_LABEL,
            'studentResultsTableColumns' => BaoCaoConstants::STUDENT_RESULTS_TABLE_COLUMNS,
            'studentResultsDetailColumns' => BaoCaoConstants::STUDENT_RESULTS_DETAIL_COLUMNS,
            'studentResultsPageSize' => BaoCaoConstants::STUDENT_RESULTS_PAGE_SIZE,
            'studentResultsDetailPageSize' => BaoCaoConstants::STUDENT_RESULTS_DETAIL_PAGE_SIZE,
            'studentResultsEmptyValue' => BaoCaoConstants::STUDENT_RESULTS_EMPTY_VALUE,
            'studentResultsJsConstants' => [
                'pageSize' => BaoCaoConstants::STUDENT_RESULTS_PAGE_SIZE,
                'detailPageSize' => BaoCaoConstants::STUDENT_RESULTS_DETAIL_PAGE_SIZE,
                'exportFilename' => BaoCaoConstants::STUDENT_RESULTS_EXPORT_FILENAME,
                'sortProgramDesc' => BaoCaoConstants::STUDENT_RESULTS_SORT_PROGRAM_DESC,
                'sortProgramAsc' => BaoCaoConstants::STUDENT_RESULTS_SORT_PROGRAM_ASC,
                'sortScoreDesc' => BaoCaoConstants::STUDENT_RESULTS_SORT_SCORE_DESC,
                'sortScoreAsc' => BaoCaoConstants::STUDENT_RESULTS_SORT_SCORE_ASC,
            ],
        ];
    }

    /**
     * Get student results report data.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return array
     */
    public function getStudentResults(?int $lhpId, ?string $search): array
    {
        try {
            $rawRows = $this->repository->getStudentResultsRows($lhpId, $search);
            $rows = $this->buildStudentResultRows($rawRows);
            $stats = $this->buildStudentResultStats($rawRows, $rows);
        } catch (Exception $e) {
            $rows = collect();
            $stats = $this->emptyStudentResultStats();
        }

        return compact('rows', 'stats');
    }

    /**
     * Process student progress report request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processStudentProgress(Request $request): array
    {
        $filters = [
            'search' => $request->input('search'),
            'lhp_id' => $request->input('lhp_id'),
            'khoa_hoc_id' => $request->input('khoa_hoc_id'),
            'trang_thai' => $request->input('trang_thai'),
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
        $perPage = (int)($request->input('per_page', BaoCaoConstants::STUDENT_PROGRESS_PER_PAGE));

        $paginator = $this->repository->getStudentProgressPaginator($filters, $perPage);
        $this->mapStudentProgressPaginatorWithLessonTotals($paginator);

        $items = $paginator->getCollection();
        $stats = [
            'total' => $paginator->total(),
            'avg_pct' => $items->count() > 0 ? (int)round($items->avg('pct')) : 0,
            'high_count' => $items->filter(fn ($r) => $r->pct >= 70)->count(),
            'low_count' => $items->filter(fn ($r) => $r->pct < 40)->count(),
        ];

        $classes = $this->getClasses();
        $classSelectOptions = $this->buildClassSelectOptions($classes);
        $courseSelectOptions = $this->repository->getCourseSelectOptions();
        $statusSelectOptions = [
            ['value' => 'active', 'label' => 'Đang học', 'title' => 'Đang học', 'attributes' => []],
            ['value' => 'completed', 'label' => 'Đã hoàn thành', 'title' => 'Đã hoàn thành', 'attributes' => []],
            ['value' => 'pending', 'label' => 'Chưa học', 'title' => 'Chưa học', 'attributes' => []],
        ];

        $statCards = [
            [
                'type' => 'primary',
                'icon' => 'fa-users',
                'count' => $stats['total'],
                'label' => 'Tổng HV',
            ],
            [
                'type' => 'info',
                'icon' => 'fa-line-chart',
                'count' => $stats['avg_pct'] . '%',
                'label' => 'Tiến độ TB',
            ],
            [
                'type' => 'success',
                'icon' => 'fa-check-circle',
                'count' => $stats['high_count'],
                'label' => 'Tốt (≥70%)',
            ],
            [
                'type' => 'danger',
                'icon' => 'fa-exclamation-triangle',
                'count' => $stats['low_count'],
                'label' => 'Cần lưu ý (<40%)',
            ],
        ];

        $activeFilters = [];

        if (!empty($filters['search'])) {
            $activeFilters[] = ['icon' => 'fa-search', 'text' => 'Từ khóa: ' . $filters['search']];
        }

        if (!empty($filters['khoa_hoc_id'])) {
            $courseOpt = collect($courseSelectOptions)->firstWhere('value', (string)$filters['khoa_hoc_id']);

            if ($courseOpt) {
                $activeFilters[] = ['icon' => 'fa-bookmark', 'text' => $courseOpt['label']];
            }
        }

        if (!empty($filters['lhp_id'])) {
            $classOpt = collect($classSelectOptions)->firstWhere('value', (string)$filters['lhp_id']);

            if ($classOpt) {
                $activeFilters[] = ['icon' => 'fa-graduation-cap', 'text' => $classOpt['label']];
            }
        }

        if (!empty($filters['trang_thai'])) {
            $statusOpt = collect($statusSelectOptions)->firstWhere('value', (string)$filters['trang_thai']);

            if ($statusOpt) {
                $activeFilters[] = ['icon' => 'fa-check-circle', 'text' => $statusOpt['label']];
            }
        }

        if (!empty($filters['from'])) {
            $activeFilters[] = ['icon' => 'fa-calendar', 'text' => 'Từ: ' . date('d/m/Y', strtotime($filters['from']))];
        }

        if (!empty($filters['to'])) {
            $activeFilters[] = ['icon' => 'fa-calendar', 'text' => 'Đến: ' . date('d/m/Y', strtotime($filters['to']))];
        }

        $hasActiveFilters = !empty($activeFilters);

        return [
            'rows' => $paginator,
            'stats' => $stats,
            'statCards' => $statCards,
            'classes' => $classes,
            'classSelectOptions' => $classSelectOptions,
            'courseSelectOptions' => $courseSelectOptions,
            'statusSelectOptions' => $statusSelectOptions,
            'activeFilters' => $activeFilters,
            'hasActiveFilters' => $hasActiveFilters,
            'filters' => $filters,
            'pageTitle' => BaoCaoConstants::STUDENT_PROGRESS_TITLE,
            'pageSubtitle' => BaoCaoConstants::STUDENT_PROGRESS_SUBTITLE,
            'searchPlaceholder' => 'Nhập MSSV, họ tên, email',
            'emptyMessage' => BaoCaoConstants::STUDENT_PROGRESS_EMPTY_MESSAGE,
        ];
    }

    /**
     * Get student progress report data.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return array
     */
    public function getStudentProgress(?int $lhpId, ?string $search): array
    {
        try {
            $paginator = $this->repository->getStudentProgressPaginator(['lhp_id' => $lhpId, 'search' => $search]);
            $this->mapStudentProgressPaginatorWithLessonTotals($paginator);
            $items = $paginator->getCollection();
            $stats = [
                'total' => $paginator->total(),
                'avg_pct' => $items->count() > 0 ? (int)round($items->avg('pct')) : 0,
                'high_count' => $items->filter(fn ($r) => $r->pct >= 70)->count(),
                'low_count' => $items->filter(fn ($r) => $r->pct < 40)->count(),
            ];
        } catch (Exception $e) {
            $paginator = new LengthAwarePaginator(collect(), 0, BaoCaoConstants::STUDENT_PROGRESS_PER_PAGE);
            $stats = [
                'total' => 0,
                'avg_pct' => 0,
                'high_count' => 0,
                'low_count' => 0,
            ];
        }

        return [
            'rows' => $paginator,
            'stats' => $stats,
        ];
    }

    /**
     * Validate filters and load the homework results report.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processHomeworkResults(Request $request): array|BinaryFileResponse
    {
        $validated = $this->validator->validateHomeworkResultsFilters($request);
        $isExport = BaoCaoConstants::HOMEWORK_REPORT_EXPORT_TYPE === ($validated['export'] ?? null);
        $filters = [
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
            'search' => trim((string)($validated['search'] ?? '')),
            'sort_order' => $validated['sort_order'] ?? BaoCaoConstants::HOMEWORK_REPORT_SORT_LATEST,
            'page_length' => (int)($validated['page_length'] ?? 10),
            'page' => (int)($validated['page'] ?? 1),
        ];
        $loadError = null;

        try {
            $classes = $this->homeworkResultsRepository->filterKaiwaClasses($this->repository->getClasses());
        } catch (Exception $e) {
            Log::error('Homework results class loading failed', ['exception' => $e]);
            $classes = collect();
            $loadError = 'Không thể tải báo cáo bài tập Kaiwa. Vui lòng thử lại.';
        }

        $allowedClassIds = $classes->pluck('id')->map(fn ($id): int => (int)$id)->all();

        if (null !== $filters['lhp_id'] && null === $loadError) {
            abort_unless(in_array($filters['lhp_id'], $allowedClassIds, true), 404);
            $allowedClassIds = [$filters['lhp_id']];
        }

        $result = $this->homeworkResultsRepository->emptySummary($filters);

        if (null === $loadError) {
            try {
                $assignments = $this->buildHomeworkReportAssignments($allowedClassIds);

                if ($isExport) {
                    $rows = $this->homeworkResultsRepository->getExportRows($filters, $assignments, $allowedClassIds);
                    $filename = BaoCaoConstants::HOMEWORK_REPORT_EXPORT_FILENAME_PREFIX . date('Y-m-d') . '.xlsx';

                    return Excel::download(new KaiwaHomeworkResultsExport($rows), $filename);
                }

                $result = $this->homeworkResultsRepository->getSummary($filters, $assignments, $allowedClassIds);
            } catch (Exception $e) {
                Log::error('Homework results loading failed', ['exception' => $e]);
                $loadError = 'Không thể tải báo cáo bài tập Kaiwa. Vui lòng thử lại.';
            }
        }

        $result['rows']->withPath(route('ad.center.report.homeworkResults'));
        $result['rows']->getCollection()->transform(fn (object $row): object => $this->prepareHomeworkReportRow($row));
        $classOptions = $classes->map(fn ($class): array => [
            'value' => (string)$class->id,
            'label' => $class->ten_lop,
            'title' => $class->ten_lop,
            'keywords' => $class->ten_lop,
            'attributes' => [],
        ])->all();
        $sortOptions = [
            ['value' => BaoCaoConstants::HOMEWORK_REPORT_SORT_LATEST, 'label' => 'Nộp gần nhất', 'title' => 'Nộp gần nhất'],
            ['value' => BaoCaoConstants::HOMEWORK_REPORT_SORT_OLDEST, 'label' => 'Nộp cũ nhất', 'title' => 'Nộp cũ nhất'],
        ];
        $pageLengthOptions = array_map(fn (int $length): array => [
            'value' => (string)$length,
            'label' => $length . ' dòng / trang',
            'title' => $length . ' dòng / trang',
        ], BaoCaoConstants::HOMEWORK_REPORT_PAGE_LENGTHS);
        $stats = $result['stats'];
        $statCards = [
            ['label' => 'Học viên–lớp Kaiwa', 'count' => $stats['total_rows'], 'icon' => 'fa-users', 'type' => 'primary'],
            ['label' => 'Bài Kaiwa phải làm', 'count' => $stats['total_required'], 'icon' => 'fa-list-alt', 'type' => 'info'],
            ['label' => 'Bài Kaiwa đã nộp', 'count' => $stats['total_submitted'], 'icon' => 'fa-check-circle', 'type' => 'success'],
            ['label' => 'Hoàn thành TB', 'count' => number_format($stats['avg_completion'], 1) . '%', 'icon' => 'fa-pie-chart', 'type' => 'warning'],
        ];
        $paginationQuery = array_filter($filters, fn ($value): bool => null !== $value && '' !== $value);
        unset($paginationQuery['page']);

        return array_merge($result, compact('filters', 'classOptions', 'sortOptions', 'pageLengthOptions', 'statCards', 'paginationQuery', 'loadError'));
    }

    /**
     * Validate and load one student-class homework detail.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processHomeworkResultsDetail(Request $request): array
    {
        $validated = $this->validator->validateHomeworkResultsDetail($request);
        $classId = (int)$validated['lhp_id'];
        $masv = (string)$validated['masv'];
        $allowedClassIds = $this->homeworkResultsRepository
            ->filterKaiwaClasses($this->repository->getClasses())
            ->pluck('id')
            ->map(fn ($id): int => (int)$id)
            ->all();
        abort_unless(in_array($classId, $allowedClassIds, true), 404);

        $student = $this->homeworkResultsRepository->getStudentContext($masv, $classId);
        abort_unless($student, 404);

        $assignments = $this->buildHomeworkReportAssignments([$classId]);
        $details = $this->homeworkResultsRepository->getDetailRows($masv, $classId, $assignments)
            ->map(function (object $item): object {
                $deadline = $this->homeworkReportDeadline($item->han_nop);
                $submittedAt = $item->ngay_nop ? Carbon::parse($item->ngay_nop) : null;
                $score = null !== $item->diem ? (float)$item->diem : null;
                $maxScore = (float)($item->max_score ?: $item->total_score ?: 10);
                $late = $deadline && $submittedAt && $submittedAt->greaterThan($deadline);

                if (!$item->submission_id) {
                    $status = $deadline && $deadline->isPast() ? 'Quá hạn chưa nộp' : 'Chưa nộp';
                    $badge = 'danger';
                } elseif (null !== $score) {
                    $status = 'Đã chấm';
                    $badge = 'success';
                } else {
                    $status = $late ? 'Nộp trễ, chờ chấm' : 'Chờ chấm';
                    $badge = 'warning';
                }

                return (object)[
                    'ten' => $item->ten,
                    'diem' => $score,
                    'diem_toi_da' => $maxScore,
                    'status' => $status,
                    'badge' => $badge,
                    'is_late' => (bool)$late && null !== $score,
                    'han_nop' => $deadline ? $deadline->format('d/m/Y H:i') : '—',
                    'ngay_nop' => $submittedAt ? $submittedAt->format('d/m/Y H:i') : '—',
                ];
            });

        return compact('student', 'details');
    }

    /**
     * Validate and resolve student-status filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveStudentStatusFilters(Request $request): array
    {
        $validated = $this->validator->validateStudentStatusFilters($request);

        return $this->resolveStudentStatusFilters($validated);
    }

    /**
     * Resolve filters for student-status report.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveStudentStatusFilters(array $validated): array
    {
        return [
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'search' => $validated['search'] ?? null,
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
            'trang_thai' => array_key_exists('trang_thai', $validated) ? (string)$validated['trang_thai'] : null,
            'ket_qua' => $validated['ket_qua'] ?? null,
        ];
    }

    /**
     * Get view configuration for student-status report.
     *
     * @return array
     */
    public function getStudentStatusViewConfig(): array
    {
        return [
            'studentStatusTitle' => BaoCaoConstants::STUDENT_STATUS_TITLE,
            'studentStatusSubtitle' => BaoCaoConstants::STUDENT_STATUS_SUBTITLE,
            'studentStatusAdvancedFilterLabel' => BaoCaoConstants::STUDENT_STATUS_ADVANCED_FILTER_LABEL,
            'studentStatusTableColumns' => BaoCaoConstants::STUDENT_STATUS_TABLE_COLUMNS,
            'student_status_filter_all_class' => Constant::STUDENT_STATUS_FILTER_ALL_CLASS,
            'student_status_filter_all_access' => Constant::STUDENT_STATUS_FILTER_ALL_ACCESS,
            'student_status_filter_all_result' => Constant::STUDENT_STATUS_FILTER_ALL_RESULT,
            'student_status_search_placeholder' => Constant::STUDENT_STATUS_SEARCH_PLACEHOLDER,
            'student_status_empty_message' => Constant::STUDENT_STATUS_EMPTY_MESSAGE,
            'student_status_access_options' => [
                [
                    'value' => (string)Constant::STUDENT_STATUS_ACCESS_ACTIVE,
                    'label' => Constant::STUDENT_STATUS_ACCESS_FILTER_LABELS[Constant::STUDENT_STATUS_ACCESS_ACTIVE],
                ],
                [
                    'value' => (string)Constant::STUDENT_STATUS_ACCESS_INACTIVE,
                    'label' => Constant::STUDENT_STATUS_ACCESS_FILTER_LABELS[Constant::STUDENT_STATUS_ACCESS_INACTIVE],
                ],
            ],
            'student_status_result_options' => [
                [
                    'value' => Constant::STUDENT_STATUS_RESULT_PASS,
                    'label' => Constant::STUDENT_STATUS_RESULT_FILTER_LABELS[Constant::STUDENT_STATUS_RESULT_PASS],
                ],
                [
                    'value' => Constant::STUDENT_STATUS_RESULT_FAIL,
                    'label' => Constant::STUDENT_STATUS_RESULT_FILTER_LABELS[Constant::STUDENT_STATUS_RESULT_FAIL],
                ],
                [
                    'value' => Constant::STUDENT_STATUS_RESULT_PENDING,
                    'label' => Constant::STUDENT_STATUS_RESULT_FILTER_LABELS[Constant::STUDENT_STATUS_RESULT_PENDING],
                ],
            ],
        ];
    }

    /**
     * Map lesson totals and progress percentage onto paginated student rows.
     *
     * @param LengthAwarePaginator $paginator
     *
     * @return LengthAwarePaginator
     */
    private function mapStudentProgressPaginatorWithLessonTotals(LengthAwarePaginator $paginator): LengthAwarePaginator
    {
        $lhpIds = $paginator->pluck('center_lhp_id')->filter()->unique()->values()->all();
        $lessonTotals = $this->repository->getLessonTotalsByClassIds($lhpIds);

        $paginator->getCollection()->transform(function ($row) use ($lessonTotals) {
            $total = (int)($lessonTotals[$row->center_lhp_id] ?? 0);
            $row->total_items = $total;
            $row->pct = $total > 0 ? (int)round($row->items_done / $total * 100) : 0;

            $row->ngay_bat_dau_fmt = !empty($row->ngay_bat_dau) ? date('d/m/Y', strtotime($row->ngay_bat_dau)) : '-';
            $row->ngay_ket_thuc_fmt = !empty($row->ngay_ket_thuc) ? date('d/m/Y', strtotime($row->ngay_ket_thuc)) : '-';

            if ($row->pct >= 100 || (isset($row->trang_thai_sv) && 2 == $row->trang_thai_sv)) {
                $row->status_text = 'Đã hoàn thành';
                $row->status_class = 'rpt-badge-green';
            } elseif ($row->pct > 0 || (isset($row->trang_thai_sv) && 1 == $row->trang_thai_sv)) {
                $row->status_text = 'Đang học';
                $row->status_class = 'rpt-badge-blue';
            } else {
                $row->status_text = 'Chưa học';
                $row->status_class = 'rpt-badge-yellow';
            }

            return $row;
        });

        return $paginator;
    }

    /**
     * Enrich one student-status row for presentation.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function enrichStudentStatusRow(stdClass $row): stdClass
    {
        $rawEnrollmentStatus = $row->trang_thai;
        $progressPct = (float)($row->progress_pct ?? 0);
        $joinedSessions = (int)($row->joined_sessions ?? 0);
        $accessStatus = (null === $rawEnrollmentStatus || '' === $rawEnrollmentStatus)
            ? Constant::STUDENT_STATUS_ACCESS_INACTIVE
            : $this->resolveStudentAccessStatus((int)$rawEnrollmentStatus, $progressPct, $joinedSessions);
        $avgScore = $this->resolveStudentAverageExamScore($row->avg_exam_score ?? null);
        $resultStatus = $this->resolveStudentResultStatus($avgScore);

        $row->access_status = $accessStatus;
        $row->access_status_label = Constant::STUDENT_STATUS_ACCESS_LABELS[$accessStatus]
            ?? Constant::STUDENT_STATUS_ACCESS_LABELS[Constant::STUDENT_STATUS_ACCESS_INACTIVE];
        $row->access_status_badge_class = Constant::STUDENT_STATUS_ACCESS_BADGE_CLASSES[$accessStatus]
            ?? Constant::STUDENT_STATUS_ACCESS_BADGE_CLASSES[Constant::STUDENT_STATUS_ACCESS_INACTIVE];

        $row->start_date_display = $this->formatStudentStatusDate($row->ngay_bat_dau ?? null);
        $row->end_date_display = $this->formatStudentStatusDate($row->ngay_ket_thuc ?? null);
        $row->course_name_display = $row->ten_khoa_hoc ?: Constant::STUDENT_STATUS_EMPTY_DISPLAY;
        $row->avg_exam_score_display = null !== $avgScore
            ? number_format($avgScore, 1)
            : Constant::STUDENT_STATUS_EMPTY_DISPLAY;

        $row->result_status = $resultStatus;
        $row->result_status_label = Constant::STUDENT_STATUS_RESULT_LABELS[$resultStatus]
            ?? Constant::STUDENT_STATUS_RESULT_LABELS[Constant::STUDENT_STATUS_RESULT_PENDING];
        $row->result_status_badge_class = Constant::STUDENT_STATUS_RESULT_BADGE_CLASSES[$resultStatus]
            ?? Constant::STUDENT_STATUS_RESULT_BADGE_CLASSES[Constant::STUDENT_STATUS_RESULT_PENDING];

        $row->late_count = (int)($row->late_count ?? 0);
        $row->progress_pct = $progressPct;
        $row->joined_sessions = $joinedSessions;
        $approvedLeaveCount = (int)($row->approved_leave_count ?? 0);
        $leaveQuota = (int)($row->leave_quota ?? 0);
        $row->leave_over_limit_count = max(0, $approvedLeaveCount - $leaveQuota);

        return $row;
    }

    /**
     * Resolve access status from enrollment trang_thai.
     *
     * @param int $enrollmentStatus
     * @param float $progressPct
     * @param int $joinedSessions
     *
     * @return int
     */
    private function resolveStudentAccessStatus(int $enrollmentStatus, float $progressPct, int $joinedSessions): int
    {
        if (CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE !== $enrollmentStatus) {
            return Constant::STUDENT_STATUS_ACCESS_INACTIVE;
        }

        if ($progressPct <= 0 && $joinedSessions <= 0) {
            return Constant::STUDENT_STATUS_ACCESS_INACTIVE;
        }

        return Constant::STUDENT_STATUS_ACCESS_ACTIVE;
    }

    /**
     * Resolve average exam score for student-status display.
     *
     * @param mixed $avgExamScore
     *
     * @return float|null
     */
    private function resolveStudentAverageExamScore(mixed $avgExamScore): ?float
    {
        if (null === $avgExamScore || '' === $avgExamScore) {
            return null;
        }

        return (float)$avgExamScore;
    }

    /**
     * Format date for student-status report display.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatStudentStatusDate(?string $date): string
    {
        if (!$date) {
            return Constant::STUDENT_STATUS_EMPTY_DISPLAY;
        }

        return Carbon::parse($date)->format(Constant::STUDENT_STATUS_DATE_DISPLAY_FORMAT);
    }

    /**
     * Resolve student exam result status.
     *
     * @param float|null $avgScore
     *
     * @return string
     */
    private function resolveStudentResultStatus(?float $avgScore): string
    {
        if (null === $avgScore) {
            return Constant::STUDENT_STATUS_RESULT_PENDING;
        }

        return $avgScore >= Constant::STUDENT_STATUS_PASS_SCORE_THRESHOLD
            ? Constant::STUDENT_STATUS_RESULT_PASS
            : Constant::STUDENT_STATUS_RESULT_FAIL;
    }

    /**
     * Build one-row-per-student result list with program details.
     *
     * @param Collection $rawRows
     *
     * @return Collection
     */
    private function buildStudentResultRows(Collection $rawRows): Collection
    {
        $rows = collect();

        foreach ($rawRows->groupBy('masv') as $masv => $items) {
            $programDetails = $this->buildStudentResultProgramDetails($items);
            $highestScore = $items->max('diem_cuoi_ky');
            $highestScoreValue = null !== $highestScore ? (float)$highestScore : null;

            $rows->push((object)[
                'masv' => $masv,
                'ho_ten' => $items->first()->ho_ten,
                'so_chuong_trinh' => $programDetails->count(),
                'diem_cao_nhat' => $highestScoreValue,
                'diem_cao_nhat_display' => $this->formatStudentResultScore($highestScoreValue),
                'diem_cao_nhat_color' => $this->resolveStudentResultScoreColor($highestScoreValue),
                'modal_id' => 'modal-detail-' . md5((string)$masv),
                'chi_tiet' => $programDetails,
            ]);
        }

        return $rows;
    }

    /**
     * Build distinct program detail rows for one student.
     *
     * @param Collection $items
     *
     * @return Collection
     */
    private function buildStudentResultProgramDetails(Collection $items): Collection
    {
        return $items
            ->groupBy(fn (stdClass $item) => $this->resolveStudentResultProgramKey($item))
            ->map(function (Collection $programItems) {
                $first = $programItems->first();
                $score = $programItems->max('diem_cuoi_ky');
                $scoreValue = null !== $score ? (float)$score : null;

                return $this->enrichStudentResultDetail($first, $scoreValue);
            })
            ->values();
    }

    /**
     * Resolve unique key for distinct program counting.
     *
     * @param stdClass $item
     *
     * @return string
     */
    private function resolveStudentResultProgramKey(stdClass $item): string
    {
        if (null !== $item->program_id) {
            return 'program_' . $item->program_id;
        }

        return 'class_' . $item->center_lhp_id;
    }

    /**
     * Enrich one program detail row for presentation.
     *
     * @param stdClass $item
     * @param float|null $score
     *
     * @return stdClass
     */
    private function enrichStudentResultDetail(stdClass $item, ?float $score): stdClass
    {
        $resultStatus = $this->resolveStudentResultStatus($score);

        return (object)[
            'ten_khoa_hoc' => $this->resolveStudentResultName($item->ten_khoa_hoc ?? null),
            'ten_chuong_trinh_hoc' => $this->resolveStudentResultName($item->ten_chuong_trinh_hoc ?? null),
            'diem_cuoi_ky' => $score,
            'diem_cuoi_ky_display' => $this->formatStudentResultScore($score),
            'diem_cuoi_ky_color' => $this->resolveStudentResultScoreColor($score),
            'result_status' => $resultStatus,
            'result_status_label' => $this->resolveStudentResultsResultLabel($resultStatus),
            'result_status_badge_class' => $this->resolveStudentResultsResultBadgeClass($resultStatus),
            'has_score' => null !== $score,
        ];
    }

    /**
     * Build stats for student-results report.
     *
     * @param Collection $rawRows
     * @param Collection $rows
     *
     * @return array
     */
    private function buildStudentResultStats(Collection $rawRows, Collection $rows): array
    {
        $avgScore = $rawRows->avg('diem_cuoi_ky');
        $passThreshold = Constant::STUDENT_STATUS_PASS_SCORE_THRESHOLD;
        $passed = $rawRows->where('diem_cuoi_ky', '>=', $passThreshold)->count();
        $failed = $rawRows
            ->filter(fn ($row) => null !== $row->diem_cuoi_ky && $row->diem_cuoi_ky < $passThreshold)
            ->count();
        $totalEvaluated = $passed + $failed;
        $passRate = $totalEvaluated > 0 ? round(($passed / $totalEvaluated) * 100, 1) : 0;

        return [
            'total' => $rows->count(),
            'avg_score' => $avgScore
                ? number_format($avgScore, 1)
                : BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE,
            'passed' => $passed,
            'failed' => $failed,
            'pass_rate' => $passRate . '%',
        ];
    }

    /**
     * Get empty stats for student-results report.
     *
     * @return array
     */
    private function emptyStudentResultStats(): array
    {
        return [
            'total' => 0,
            'avg_score' => BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE,
            'passed' => 0,
            'failed' => 0,
            'pass_rate' => '0%',
        ];
    }

    /**
     * Build class select options array for x-center.form-select.
     *
     * @param iterable|null $classes
     *
     * @return array
     */
    private function buildClassSelectOptions(?iterable $classes = null): array
    {
        $options = [];
        $classList = $classes ?? $this->getClasses();

        foreach ($classList as $c) {
            $options[] = [
                'value' => (string)$c->id,
                'label' => (string)$c->ten_lop,
                'title' => (string)$c->ten_lop,
                'attributes' => [],
            ];
        }

        return $options;
    }

    /**
     * Build sort select options array for x-center.form-select.
     *
     * @return array
     */
    private function buildStudentResultsSortSelectOptions(): array
    {
        $options = [];

        foreach (BaoCaoConstants::STUDENT_RESULTS_SORT_OPTIONS as $opt) {
            $options[] = [
                'value' => (string)$opt['value'],
                'label' => (string)$opt['label'],
                'title' => (string)$opt['label'],
                'attributes' => [],
            ];
        }

        return $options;
    }

    /**
     * Resolve course or program name for student-results detail.
     *
     * @param mixed $name
     *
     * @return string
     */
    private function resolveStudentResultName($name): string
    {
        $normalized = trim((string)$name);

        if ('' === $normalized || '-' === $normalized || BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE === $normalized) {
            return BaoCaoConstants::STUDENT_RESULTS_EMPTY_VALUE;
        }

        return $normalized;
    }

    /**
     * Format score for student-results display.
     *
     * @param float|null $score
     *
     * @return string
     */
    private function formatStudentResultScore(?float $score): string
    {
        if (null === $score) {
            return BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        }

        return (string)$score;
    }

    /**
     * Resolve score text color for student-results display.
     *
     * @param float|null $score
     *
     * @return string
     */
    private function resolveStudentResultScoreColor(?float $score): string
    {
        if (null === $score) {
            return BaoCaoConstants::STUDENT_RESULTS_SCORE_FAIL_COLOR;
        }

        return $score >= Constant::STUDENT_STATUS_PASS_SCORE_THRESHOLD
            ? BaoCaoConstants::STUDENT_RESULTS_SCORE_PASS_COLOR
            : BaoCaoConstants::STUDENT_RESULTS_SCORE_FAIL_COLOR;
    }

    /**
     * Resolve pass/fail label for student-results report.
     *
     * @param string $resultStatus
     *
     * @return string
     */
    private function resolveStudentResultsResultLabel(string $resultStatus): string
    {
        return match ($resultStatus) {
            Constant::STUDENT_STATUS_RESULT_PASS => BaoCaoConstants::STUDENT_RESULTS_LABEL_PASS,
            Constant::STUDENT_STATUS_RESULT_FAIL => BaoCaoConstants::STUDENT_RESULTS_LABEL_FAIL,
            default => BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE,
        };
    }

    /**
     * Resolve pass/fail badge class for student-results report.
     *
     * @param string $resultStatus
     *
     * @return string
     */
    private function resolveStudentResultsResultBadgeClass(string $resultStatus): string
    {
        return match ($resultStatus) {
            Constant::STUDENT_STATUS_RESULT_PASS => BaoCaoConstants::STUDENT_RESULTS_BADGE_PASS,
            Constant::STUDENT_STATUS_RESULT_FAIL => BaoCaoConstants::STUDENT_RESULTS_BADGE_FAIL,
            default => '',
        };
    }

    /**
     * Prepare one Kaiwa homework summary row for display.
     *
     * @param object $row
     *
     * @return object
     */
    private function prepareHomeworkReportRow(object $row): object
    {
        $row->ho_ten = $row->ho_ten ?: $row->masv;
        $row->ti_le_hoan_thanh = (float)$row->ti_le_hoan_thanh;
        $row->progress_variant = $row->ti_le_hoan_thanh >= 80
            ? 'success'
            : ($row->ti_le_hoan_thanh >= 50 ? 'warning' : 'danger');
        $row->diem_trung_binh_display = null === $row->diem_trung_binh_percent
            ? '—'
            : number_format((float)$row->diem_trung_binh_percent, 1) . '%';

        return $row;
    }

    /**
     * Resolve effective, non-draft homework assignments by class.
     *
     * @param array $classIds
     *
     * @return array
     */
    private function buildHomeworkReportAssignments(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $assignments = [];

        foreach ($this->homeworkResultsRepository->getDirectAssignments($classIds) as $homework) {
            $classId = (int)$homework->center_lhp_id;
            $homeworkId = (int)$homework->id;
            $assignments[$classId . ':' . $homeworkId] = [
                'center_lhp_id' => $classId,
                'homework_id' => $homeworkId,
            ];
        }

        $curriculumIdsByClass = $this->studentCurriculumService->getHomeworkIdsByClass($classIds);
        $curriculumIds = array_values(array_unique(array_merge(...array_values($curriculumIdsByClass ?: [[]]))));
        $publishedIds = array_fill_keys($this->homeworkResultsRepository->getPublishedHomeworkIds($curriculumIds), true);

        foreach ($curriculumIdsByClass as $classId => $homeworkIds) {
            foreach ($homeworkIds as $homeworkId) {
                if (!isset($publishedIds[(int)$homeworkId])) {
                    continue;
                }

                $key = (int)$classId . ':' . (int)$homeworkId;
                $assignments[$key] = [
                    'center_lhp_id' => (int)$classId,
                    'homework_id' => (int)$homeworkId,
                ];
            }
        }

        return array_values($assignments);
    }

    /**
     * Preserve the time of a timestamp deadline and the full day of a date deadline.
     *
     * @param mixed $value
     *
     * @return Carbon|null
     */
    private function homeworkReportDeadline(mixed $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        $deadline = Carbon::parse($value);

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$value)
            ? $deadline->endOfDay()
            : $deadline;
    }

    /**
     * Get list of classes.
     *
     * @return Collection
     */
    private function getClasses(): Collection
    {
        try {
            $userRole = (string)session('center_user_role', 'all');
            $userEmail = (string)session('email', '');
            $cacheKey = "center_report_classes_{$userRole}_{$userEmail}";

            return Cache::remember($cacheKey, 60, fn () => $this->repository->getClasses());
        } catch (Exception $e) {
            return collect();
        }
    }
}

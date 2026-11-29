<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterSurveyConstants;
use App\Repository\Center\BaoCaoRepository;
use App\Validators\Request\BaoCaoValidator;
use Carbon\Carbon;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

class BaoCaoSurveyAndEnrollmentReportService
{
    public function __construct(
        private readonly BaoCaoRepository $repository,
        private readonly BaoCaoValidator $validator
    ) {
    }

    /**
     * Get survey results data.
     *
     * @return array
     */
    public function getSurveyResults(): array
    {
        try {
            $surveys = DB::table('table_center_survey')->orderByDesc('created_at')->get();
            $total = $surveys->count();
        } catch (Exception $e) {
            $surveys = collect();
            $total = 0;
        }

        return compact('surveys', 'total');
    }

    /**
     * Get weekly teacher request report data.
     *
     * @param string|null $week
     * @param string|null $search
     * @param int|null $gvId
     *
     * @return array
     */
    public function getEnrollmentReport(?string $week, ?string $search = null, ?int $gvId = null): array
    {
        $baseDate = $week ? Carbon::parse($week) : Carbon::now();
        $weekStart = $baseDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);
        $weekDays = collect(range(0, 6))->map(function (int $offset) use ($weekStart) {
            $date = $weekStart->copy()->addDays($offset);
            $labels = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'];

            return (object)[
                'date' => $date->toDateString(),
                'label' => $labels[$offset],
                'display' => $date->format('d-m-Y'),
            ];
        });

        try {
            $paginator = $this->repository->getEnrollmentReportTeachers($search, $gvId);
            $teachers = $paginator->getCollection();
        } catch (Exception $e) {
            $paginator = new LengthAwarePaginator([], 0, BaoCaoConstants::ENROLLMENT_REPORT_PER_PAGE);
            $teachers = collect();
        }

        try {
            $summary = $this->repository->getEnrollmentReportSummary($weekStart->toDateString(), $weekEnd->toDateString(), $search, $gvId);
        } catch (Exception $e) {
            $summary = [
                'total_teachers' => $paginator->total(),
                'total_requests' => 0,
                'pending_requests' => 0,
                'approved_requests' => 0,
                'rejected_requests' => 0,
            ];
        }

        try {
            $teacherIds = $teachers->pluck('id')->filter()->values()->all();
            $requests = $this->repository->getEnrollmentRequestsForTeachers($teacherIds, $weekStart->toDateString(), $weekEnd->toDateString());
        } catch (Exception $e) {
            $requests = collect();
        }

        $requestsByTeacherDate = $requests->groupBy(function ($request) {
            return $request->gv_id . '|' . Carbon::parse($request->ngay_nghi)->toDateString();
        });

        $rows = $teachers->map(function ($teacher) use ($weekDays, $requestsByTeacherDate) {
            $fullName = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));
            $code = $teacher->ma_gv ?: $teacher->username;
            $label = trim(($code ? $code . '_' : '') . ($fullName ?: $teacher->email));
            $cells = [];

            foreach ($weekDays as $day) {
                $cells[$day->date] = $requestsByTeacherDate->get($teacher->id . '|' . $day->date, collect())->values();
            }

            return (object)[
                'teacher_id' => $teacher->id,
                'teacher_name' => $fullName ?: 'Chưa có tên',
                'user_label' => $label ?: 'GV #' . $teacher->id,
                'email' => $teacher->email,
                'requests' => $cells,
                'request_count' => collect($cells)->sum(function ($items) {
                    return $items->count();
                }),
            ];
        });

        $paginator->setCollection($rows);
        $rows = $paginator;

        $prevWeek = $weekStart->copy()->subWeek()->toDateString();
        $nextWeek = $weekStart->copy()->addWeek()->toDateString();

        return compact('rows', 'weekDays', 'weekStart', 'weekEnd', 'summary', 'prevWeek', 'nextWeek');
    }

    /**
     * Export enrollment report to CSV.
     *
     * @param string|null $week
     * @param string|null $search
     * @param int|null $gvId
     *
     * @return Closure
     */
    public function exportEnrollmentReportCsv(?string $week = null, ?string $search = null, ?int $gvId = null): Closure
    {
        $baseDate = $week ? Carbon::parse($week) : Carbon::now();
        $weekStart = $baseDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);
        $weekDays = collect(range(0, 6))->map(function (int $offset) use ($weekStart) {
            $date = $weekStart->copy()->addDays($offset);
            $labels = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'];

            return (object)[
                'date' => $date->toDateString(),
                'label' => $labels[$offset],
                'display' => $date->format('d-m-Y'),
            ];
        });

        return function () use ($weekStart, $weekEnd, $weekDays, $search, $gvId) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            $headers = ['Giảng viên', 'Email'];

            foreach ($weekDays as $day) {
                $headers[] = $day->label . ' (' . $day->display . ')';
            }
            fputcsv($file, $headers);

            $statusMap = [
                BaoCaoConstants::ENROLLMENT_STATUS_PENDING => 'Chờ duyệt',
                BaoCaoConstants::ENROLLMENT_STATUS_APPROVED => 'Đã duyệt',
                BaoCaoConstants::ENROLLMENT_STATUS_REJECTED => 'Từ chối',
            ];

            $teacherQuery = $this->repository->buildEnrollmentTeacherQuery($search, $gvId);

            $teacherQuery->chunk(100, function ($teachers) use ($file, $weekDays, $weekStart, $weekEnd, $statusMap) {
                $teacherIds = $teachers->pluck('id')->filter()->values()->all();
                $requests = $this->repository->getEnrollmentRequestsForTeachers($teacherIds, $weekStart->toDateString(), $weekEnd->toDateString());

                $requestsByTeacherDate = $requests->groupBy(function ($request) {
                    return $request->gv_id . '|' . Carbon::parse($request->ngay_nghi)->toDateString();
                });

                foreach ($teachers as $teacher) {
                    $fullName = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));
                    $rowData = [
                        $fullName ?: 'Chưa có tên',
                        $teacher->email,
                    ];

                    foreach ($weekDays as $day) {
                        $dayRequests = $requestsByTeacherDate->get($teacher->id . '|' . $day->date, collect());

                        if ($dayRequests->isEmpty()) {
                            $rowData[] = '';
                            continue;
                        }

                        $cellText = [];

                        foreach ($dayRequests as $request) {
                            $status = $statusMap[$request->trang_thai] ?? ($request->trang_thai ?: 'Chưa rõ');
                            $lop = $request->ten_lop ?: 'Chưa chọn lớp';
                            $tiet = $request->so_tiet_nghi ? ' - ' . $request->so_tiet_nghi . ' tiết' : '';
                            $lyDo = $request->ly_do ? ' - Lý do: ' . $request->ly_do : '';
                            $cellText[] = "{$lop} ({$status}{$tiet}){$lyDo}";
                        }
                        $rowData[] = implode("\n", $cellText);
                    }

                    fputcsv($file, $rowData);
                }
            });

            fclose($file);
        };
    }

    /**
     * Validate survey-results report filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveSurveyResultsFilters(Request $request): array
    {
        return $this->validator->validateSurveyResultsFilters($request);
    }

    /**
     * Get survey results data with total count and pagination.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSurveyResultsData(array $filters = []): array
    {
        $normalizedFilters = [
            'q' => isset($filters['q']) ? trim((string)$filters['q']) : null,
            'search' => isset($filters['search']) ? trim((string)$filters['search']) : (isset($filters['q']) ? trim((string)$filters['q']) : null),
            'scope' => isset($filters['scope']) && in_array($filters['scope'], ['program', 'general'], true) ? $filters['scope'] : null,
            'status' => isset($filters['status']) && in_array($filters['status'], [
                CenterSurveyConstants::STATUS_ACTIVE,
                CenterSurveyConstants::STATUS_DRAFT,
                CenterSurveyConstants::STATUS_CLOSED,
            ], true) ? $filters['status'] : null,
            'date_from' => !empty($filters['date_from']) ? $filters['date_from'] : null,
            'date_to' => !empty($filters['date_to']) ? $filters['date_to'] : null,
            'per_page' => isset($filters['per_page']) && in_array((int)$filters['per_page'], CenterSurveyConstants::ALLOWED_PER_PAGES, true)
                ? (int)$filters['per_page']
                : CenterSurveyConstants::DEFAULT_PER_PAGE,
        ];

        $q = $this->repository->getSurveysQuery($normalizedFilters);

        $total = $q->count();
        $surveys = $q->paginate($normalizedFilters['per_page'])->withQueryString();
        $surveyIndexStart = $surveys->firstItem() ?? 0;

        $surveys->getCollection()->transform(function (stdClass $survey): stdClass {
            $survey->name_display = $survey->ten ?: BaoCaoConstants::SURVEY_EMPTY_DISPLAY;
            $survey->description_display = $survey->mo_ta ?: BaoCaoConstants::SURVEY_EMPTY_DISPLAY;
            $survey->program_name_display = $survey->program_name ?: BaoCaoConstants::SURVEY_EMPTY_DISPLAY;
            $survey->created_at_display = $survey->created_at
                ? Carbon::parse($survey->created_at)->format('d/m/Y H:i')
                : BaoCaoConstants::SURVEY_EMPTY_DISPLAY;
            $survey->start_date_display = $survey->ngay_bat_dau
                ? Carbon::parse($survey->ngay_bat_dau)->format('d/m/Y')
                : BaoCaoConstants::SURVEY_EMPTY_DISPLAY;
            $survey->end_date_display = $survey->ngay_ket_thuc
                ? Carbon::parse($survey->ngay_ket_thuc)->format('d/m/Y')
                : BaoCaoConstants::SURVEY_EMPTY_DISPLAY;

            $rawStatus = trim((string)($survey->trang_thai ?? ''));

            if ('' === $rawStatus || !isset(CenterSurveyConstants::STATUS_LABELS[$rawStatus])) {
                $survey->status_label = CenterSurveyConstants::STATUS_UNKNOWN_LABEL;
                $survey->status_badge_class = 'order-badge order-badge-refunded';
            } else {
                $survey->status_label = CenterSurveyConstants::STATUS_LABELS[$rawStatus];
                $survey->status_badge_class = match ($rawStatus) {
                    CenterSurveyConstants::STATUS_ACTIVE => 'order-badge order-badge-paid',
                    CenterSurveyConstants::STATUS_CLOSED => 'order-badge order-badge-cancelled',
                    default => 'order-badge order-badge-pending',
                };
            }

            $survey->so_cau = (int)($survey->so_cau ?? 0);
            $survey->so_phanhoi = (int)($survey->so_phanhoi ?? 0);

            return $survey;
        });

        $stats = $this->repository->getSurveyStats($normalizedFilters);

        $hasFilters = collect($normalizedFilters)
            ->except(['per_page'])
            ->filter(static fn ($v) => null !== $v && '' !== $v)
            ->isNotEmpty();

        $activeFilters = [];
        $searchTerm = $normalizedFilters['search'] ?? $normalizedFilters['q'];

        if (!empty($searchTerm)) {
            $activeFilters[] = ['icon' => 'fa-search', 'text' => '"' . Str::limit($searchTerm, 20) . '"'];
        }

        if (!empty($normalizedFilters['scope'])) {
            $scopeLabels = [
                'program' => 'Chương trình đào tạo',
                'general' => 'Khảo sát chung (Hệ thống)',
            ];
            $activeFilters[] = [
                'icon' => 'fa-sitemap',
                'text' => $scopeLabels[$normalizedFilters['scope']],
            ];
        }

        if (!empty($normalizedFilters['status'])) {
            $activeFilters[] = ['icon' => 'fa-tag', 'text' => CenterSurveyConstants::STATUS_LABELS[$normalizedFilters['status']] ?? $normalizedFilters['status']];
        }

        if (null !== $normalizedFilters['date_from'] || null !== $normalizedFilters['date_to']) {
            $activeFilters[] = ['icon' => 'fa-calendar', 'text' => ($normalizedFilters['date_from'] ?? '...') . ' → ' . ($normalizedFilters['date_to'] ?? '...')];
        }

        $hasAdvancedFilters = !empty($normalizedFilters['scope'])
            || !empty($normalizedFilters['status'])
            || null !== $normalizedFilters['date_from']
            || null !== $normalizedFilters['date_to'];

        return [
            'surveys' => $surveys,
            'total' => $total,
            'surveyIndexStart' => $surveyIndexStart,
            'stats' => $stats,
            'filters' => $normalizedFilters,
            'hasFilters' => $hasFilters,
            'hasAdvancedFilters' => $hasAdvancedFilters,
            'activeFilters' => $activeFilters,
            'statusLabels' => CenterSurveyConstants::STATUS_LABELS,
            'statusSelectOptions' => collect(CenterSurveyConstants::STATUS_LABELS)
                ->map(fn (string $label, string $value) => [
                    'value' => $value,
                    'label' => $label,
                    'title' => $label,
                    'attributes' => [],
                ])
                ->values()
                ->all(),
            'scopeSelectOptions' => [
                [
                    'value' => 'program',
                    'label' => 'Chương trình đào tạo',
                    'title' => 'Chương trình đào tạo',
                    'attributes' => [],
                ],
                [
                    'value' => 'general',
                    'label' => 'Khảo sát chung (Hệ thống)',
                    'title' => 'Khảo sát chung (Hệ thống)',
                    'attributes' => [],
                ],
            ],
            'surveyMaxDate' => Carbon::today()->toDateString(),
        ];
    }

    /**
     * Get CSV export data for survey results.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSurveyExportData(array $filters = []): array
    {
        $normalizedFilters = [
            'q' => isset($filters['q']) ? trim((string)$filters['q']) : null,
            'search' => isset($filters['search']) ? trim((string)$filters['search']) : (isset($filters['q']) ? trim((string)$filters['q']) : null),
            'scope' => isset($filters['scope']) && in_array($filters['scope'], ['program', 'general'], true) ? $filters['scope'] : null,
            'status' => isset($filters['status']) && in_array($filters['status'], [
                CenterSurveyConstants::STATUS_ACTIVE,
                CenterSurveyConstants::STATUS_DRAFT,
                CenterSurveyConstants::STATUS_CLOSED,
            ], true) ? $filters['status'] : null,
            'date_from' => !empty($filters['date_from']) ? $filters['date_from'] : null,
            'date_to' => !empty($filters['date_to']) ? $filters['date_to'] : null,
        ];

        $cursor = $this->repository->getSurveysQuery($normalizedFilters)->cursor();

        $headers = [
            'STT',
            'ID',
            'Tên khảo sát',
            'Mô tả',
            'Chương trình áp dụng',
            'Số câu hỏi',
            'Số lượt học viên phản hồi',
            'Trạng thái',
            'Ngày tạo',
        ];

        return [
            'filename' => 'danh_sach_khao_sat_' . date('Y-m-d_H-i') . '.csv',
            'headers' => $headers,
            'cursor' => $cursor,
        ];
    }

    /**
     * Map a single survey DB row to CSV export array.
     *
     * @param object $row
     *
     * @return array
     */
    public function mapSurveyExportRow(object $row): array
    {
        static $index = 0;
        $index++;

        $status = trim((string)($row->trang_thai ?? ''));
        $statusLabel = CenterSurveyConstants::STATUS_LABELS[$status]
            ?? CenterSurveyConstants::STATUS_UNKNOWN_LABEL;

        return [
            $index,
            $row->id ?? '',
            $row->ten ?? '',
            $row->mo_ta ?? '',
            $row->program_name ?? BaoCaoConstants::SURVEY_EMPTY_DISPLAY,
            (int)($row->so_cau ?? 0),
            (int)($row->so_phanhoi ?? 0),
            $statusLabel,
            $row->created_at ? Carbon::parse($row->created_at)->format('d/m/Y H:i:s') : '',
        ];
    }
}

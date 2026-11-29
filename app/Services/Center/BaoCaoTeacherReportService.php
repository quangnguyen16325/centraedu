<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassSessionConstants;
use App\Exports\TeacherClassHoursExport;
use App\Exports\TeacherHistoryExport;
use App\Exports\TeacherWorkloadExport;
use App\Repository\Center\BaoCaoRepository;
use App\Services\MeetingAccessService;
use App\Validators\Request\BaoCaoValidator;
use Carbon\Carbon;
use Closure;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use stdClass;

class BaoCaoTeacherReportService
{
    public function __construct(
        private readonly CenterClassHistoryFormatterService $classHistoryFormatterService,
        private readonly BaoCaoRepository $repository,
        private readonly BaoCaoValidator $validator
    ) {
    }

    /**
     * Validate and resolve teacher-history filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveTeacherHistoryFilters(Request $request): array
    {
        $validated = $this->validator->validateTeacherHistoryFilters($request);

        return $this->resolveTeacherHistoryFilters($validated);
    }

    /**
     * Resolve teacher-history filters from validated payload.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveTeacherHistoryFilters(array $validated): array
    {
        return [
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'search' => $validated['search'] ?? null,
            'trang_thai' => $validated['trang_thai'] ?? null,
            'gv_id' => isset($validated['gv_id']) ? (int)$validated['gv_id'] : null,
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
            'platform' => $validated['platform'] ?? null,
        ];
    }

    /**
     * Process teacher-history report and export decision.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processTeacherHistory(Request $request): array|BinaryFileResponse
    {
        $filters = $this->validateAndResolveTeacherHistoryFilters($request);

        if (BaoCaoConstants::TEACHER_HISTORY_EXPORT_TYPE === $request->input('export')) {
            return $this->exportTeacherHistoryExcel(
                $this->repository->getTeacherHistoryRowsCursor($filters)
            );
        }

        return array_merge(
            $this->getTeacherHistory($filters),
            [
                'teachers' => $this->getTeachers(),
                'classes' => $this->getClasses(),
                'filters' => $filters,
            ],
            $this->getTeacherHistoryViewConfig()
        );
    }

    /**
     * Export teacher history as an Excel workbook.
     *
     * @param LazyCollection $cursor
     *
     * @return BinaryFileResponse
     */
    public function exportTeacherHistoryExcel(LazyCollection $cursor): BinaryFileResponse
    {
        set_time_limit(0);
        $rows = $cursor->map(function (stdClass $row, int $index): stdClass {
            return $this->prepareTeacherHistoryRow($row, $index, null);
        });

        return Excel::download(
            new TeacherHistoryExport($rows),
            'lich_su_giang_day_gv_' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Get teacher history report data.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return array
     */
    public function getTeacherHistory(array $filters, bool $paginate = true): array
    {
        $rowsRaw = $this->repository->getTeacherHistoryRows($filters, $paginate, BaoCaoConstants::TEACHER_HISTORY_PER_PAGE);
        $stats = $this->repository->getTeacherHistoryStats([]);

        if ($paginate) {
            $mappedRows = $rowsRaw->getCollection()->map(
                function (stdClass $row, int $index) use ($rowsRaw) {
                    return $this->prepareTeacherHistoryRow($row, $index, $rowsRaw);
                }
            );
            $rowsRaw->setCollection($mappedRows);
            $rows = $rowsRaw;
        } else {
            $rows = $rowsRaw->values()->map(function (stdClass $row, int $index) {
                return $this->prepareTeacherHistoryRow($row, $index, null);
            });
        }

        return ['rows' => $rows, 'stats' => $stats];
    }

    /**
     * Get teacher-history view configuration.
     *
     * @return array
     */
    public function getTeacherHistoryViewConfig(): array
    {
        return [
            'teacher_history_status_options' => BaoCaoConstants::TEACHER_HISTORY_STATUS_OPTIONS,
            'teacher_history_platform_options' => BaoCaoConstants::TEACHER_HISTORY_PLATFORM_OPTIONS,
            'teacher_history_export_type' => BaoCaoConstants::TEACHER_HISTORY_EXPORT_TYPE,
        ];
    }

    /**
     * Prepare teacher-history row for rendering/export.
     *
     * @param stdClass $row
     * @param int $index
     * @param LengthAwarePaginator|null $paginator
     *
     * @return stdClass
     */
    public function prepareTeacherHistoryRow(stdClass $row, int $index, ?LengthAwarePaginator $paginator): stdClass
    {
        $actualAccess = $this->resolveActualAccessWindow($row);
        $standardDurationMinutes = $this->resolveDiffMinutes(
            $row->ngay_hoc && $row->gio_bat_dau ? $row->ngay_hoc . ' ' . $row->gio_bat_dau : null,
            $row->ngay_hoc && $row->gio_ket_thuc ? $row->ngay_hoc . ' ' . $row->gio_ket_thuc : null
        );

        $row->row_number = $paginator
            ? (($paginator->currentPage() - 1) * $paginator->perPage() + $index + 1)
            : ($index + 1);
        $row->teacher_name = $row->ho_ten_gv;
        $row->teacher_code = $row->ma_gv ?: BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->class_date_label = $row->ngay_hoc
            ? Carbon::parse($row->ngay_hoc)->format('d/m/Y')
            : BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->session_slot_label = trim(substr((string)($row->gio_bat_dau ?? ''), 0, 5) . ' - ' . substr((string)($row->gio_ket_thuc ?? ''), 0, 5));
        $row->session_slot_label = '-' === $row->session_slot_label ? BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE : $row->session_slot_label;
        $row->joined_time_label = $actualAccess['start']
            ? Carbon::parse($actualAccess['start'])->format('H:i:s')
            : BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->left_time_label = $actualAccess['end']
            ? Carbon::parse($actualAccess['end'])->format('H:i:s')
            : BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->actual_duration_label = $actualAccess['minutes'] . '/' . $standardDurationMinutes;
        $row->actual_duration_minutes = $actualAccess['minutes'];
        $row->standard_duration_minutes = $standardDurationMinutes;
        $row->session_code_label = '#' . $row->id;
        $row->platform_label = $this->platformLabel($row->platform ?? null);
        $row->platform_badge_class = $this->resolveTeacherHistoryPlatformBadgeClass($row->platform ?? null);
        $row->session_name = $row->noi_dung_giang ?: BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->teaching_result = $this->resolveTeacherHistoryResultLabel($row->trang_thai, $actualAccess['minutes']);
        $row->teaching_result_badge_class = $this->resolveTeacherHistoryBadgeClass($row->teaching_result);
        $row->note_label = $row->ghi_chu ?: BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->email_label = $row->email_gv ?: BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        $row->course_name = $row->ten_khoahoc ?: BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;

        return $row;
    }

    /**
     * Resolve result label for teacher-history row.
     *
     * @param string|null $status
     * @param int $actualDurationMinutes
     *
     * @return string
     */
    public function resolveTeacherHistoryResultLabel(?string $status, int $actualDurationMinutes): string
    {
        if (CenterClassSessionConstants::SESSION_STATUS_PENDING === $status) {
            return BaoCaoConstants::TEACHER_HISTORY_RESULT_NOT_STARTED;
        }

        if (CenterClassSessionConstants::SESSION_STATUS_LIVE === $status) {
            return BaoCaoConstants::TEACHER_HISTORY_RESULT_LIVE;
        }

        if (CenterClassSessionConstants::SESSION_STATUS_COMPLETED === $status) {
            return $actualDurationMinutes > 0
                ? BaoCaoConstants::TEACHER_HISTORY_RESULT_SUCCESS
                : BaoCaoConstants::TEACHER_HISTORY_RESULT_FAILED;
        }

        return BaoCaoConstants::TEACHER_HISTORY_RESULT_FAILED;
    }

    /**
     * Resolve minute difference between two datetimes.
     *
     * @param string|null $start
     * @param string|null $end
     *
     * @return int
     */
    public function resolveDiffMinutes(?string $start, ?string $end): int
    {
        if (!$start || !$end) {
            return 0;
        }

        $startAt = Carbon::parse($start);
        $endAt = Carbon::parse($end);

        if ($endAt->lt($startAt)) {
            return 0;
        }

        return (int)$startAt->diffInMinutes($endAt);
    }

    /**
     * Get teacher workload report data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getTeacherWorkload(array $filters): array
    {
        $rows = $this->repository->getTeacherWorkloadRows(
            $filters,
            BaoCaoConstants::TEACHER_WORKLOAD_PER_PAGE
        );

        $collection = $rows->getCollection();

        $collection->transform(function ($row) {
            return $this->prepareTeacherWorkloadRow($row);
        });

        $rows->setCollection($collection);

        $stats = $this->repository->getTeacherWorkloadStats();

        return ['rows' => $rows, 'stats' => $stats];
    }

    /**
     * Process teacher workload report and export decision.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processTeacherWorkload(Request $request): array|BinaryFileResponse
    {
        $validated = $this->validator->validateTeacherWorkloadFilters($request);
        $isExport = ($validated['export'] ?? null) === BaoCaoConstants::TEACHER_WORKLOAD_EXPORT_TYPE;

        if ($isExport) {
            $rows = $this->repository->getTeacherWorkloadRowsCursor($validated);

            return $this->exportTeacherWorkloadExcel($rows);
        }

        $result = $this->getTeacherWorkload($validated);

        return array_merge($result, [
            'filters' => $validated,
        ]);
    }

    /**
     * Export teacher workload as an Excel workbook.
     *
     * @param LazyCollection $rows
     *
     * @return BinaryFileResponse
     */
    public function exportTeacherWorkloadExcel(LazyCollection $rows): BinaryFileResponse
    {
        set_time_limit(0);
        $preparedRows = $rows->map(function (stdClass $row): stdClass {
            return $this->prepareTeacherWorkloadRow($row);
        });
        $filename = BaoCaoConstants::TEACHER_WORKLOAD_EXPORT_FILENAME_PREFIX . date('Y-m-d') . '.xlsx';

        return Excel::download(new TeacherWorkloadExport($preparedRows), $filename);
    }

    /**
     * Resolve teacher class-hours filters from validated payload.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveTeacherClassHoursFilters(array $validated): array
    {
        $sort = $validated['sort'] ?? BaoCaoConstants::TEACHER_CLASS_HOURS_DEFAULT_SORT;

        if (!in_array($sort, [
            BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_ASC,
            BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_DESC,
        ], true)) {
            $sort = BaoCaoConstants::TEACHER_CLASS_HOURS_DEFAULT_SORT;
        }

        return [
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'gv_id' => isset($validated['gv_id']) ? (int)$validated['gv_id'] : null,
            'sort' => $sort,
            'export' => $validated['export'] ?? null,
        ];
    }

    /**
     * Get teacher class-hours view configuration.
     *
     * @return array
     */
    public function getTeacherClassHoursViewConfig(): array
    {
        $teachers = $this->getTeachersWithClassHoursSessions();

        return [
            'teachers' => $teachers,
            'teacherClassHoursSortOptions' => BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_OPTIONS,
            'teacherClassHoursTableColumns' => BaoCaoConstants::TEACHER_CLASS_HOURS_TABLE_COLUMNS,
            'teacherClassHoursEmptyValue' => BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE,
            'teacherClassHoursSelectPlaceholder' => BaoCaoConstants::TEACHER_CLASS_HOURS_SELECT_PLACEHOLDER,
            'teacherClassHoursSelectPrompt' => BaoCaoConstants::TEACHER_CLASS_HOURS_SELECT_PROMPT,
            'teacherClassHoursSelectHint' => BaoCaoConstants::TEACHER_CLASS_HOURS_SELECT_HINT,
            'teacherClassHoursEmptyData' => BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_DATA,
            'teacherClassHoursStatTotalRecords' => BaoCaoConstants::TEACHER_CLASS_HOURS_STAT_TOTAL_RECORDS,
            'teacherClassHoursStatTotal' => BaoCaoConstants::TEACHER_CLASS_HOURS_STAT_TOTAL,
            'teacherClassHoursStatCompleted' => BaoCaoConstants::TEACHER_CLASS_HOURS_STAT_COMPLETED,
            'teacherClassHoursStatPending' => BaoCaoConstants::TEACHER_CLASS_HOURS_STAT_PENDING,
            'teacherClassHoursStatSessionUnit' => BaoCaoConstants::TEACHER_CLASS_HOURS_STAT_SESSION_UNIT,
            'teacherClassHoursExportType' => BaoCaoConstants::TEACHER_CLASS_HOURS_EXPORT_TYPE,
            'teacherClassHoursExportLabel' => BaoCaoConstants::TEACHER_CLASS_HOURS_EXPORT_LABEL,
            'teacherClassHoursDefaultSort' => BaoCaoConstants::TEACHER_CLASS_HOURS_DEFAULT_SORT,
        ];
    }

    /**
     * Process teacher class-hours report and optional export.
     *
     * @param array $validatedFilters
     *
     * @return array|BinaryFileResponse
     */
    public function processTeacherClassHours(array $validatedFilters): array|BinaryFileResponse
    {
        $filters = $this->resolveTeacherClassHoursFilters($validatedFilters);
        $isExport = BaoCaoConstants::TEACHER_CLASS_HOURS_EXPORT_TYPE === $filters['export'];
        $result = $this->getTeacherClassHours($filters, !$isExport);
        $teachers = $this->getTeachersWithClassHoursSessions();
        $viewConfig = $this->getTeacherClassHoursViewConfig();

        if ($isExport) {
            return $this->exportTeacherClassHoursExcel($result['rows'], $result['teacher']);
        }

        if (!empty($result['teacher'])) {
            $result['teacher'] = $this->withTeacherDisplayName($result['teacher']);
        }

        return array_merge(
            $result,
            $viewConfig,
            [
                'teachers' => $teachers,
                'filters' => $filters,
                'gv_id' => $filters['gv_id'],
            ]
        );
    }

    /**
     * Get teacher class hours report data.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return array
     */
    public function getTeacherClassHours(array $filters, bool $paginate = true): array
    {
        $gvId = isset($filters['gv_id']) ? (int)$filters['gv_id'] : null;

        try {
            $teacher = $gvId ? $this->repository->findTeacherById($gvId) : null;
            $rowsRaw = $this->repository->getTeacherClassHoursRows(
                $filters,
                $paginate,
                BaoCaoConstants::TEACHER_CLASS_HOURS_PER_PAGE
            );
            // Overview counters represent the complete report and must not change
            // when users filter the detail table by teacher or date range.
            $stats = $this->repository->getTeacherClassHoursStats([]);

            if ($paginate && $rowsRaw instanceof LengthAwarePaginator) {
                $rowsRaw->setCollection(
                    $rowsRaw->getCollection()->values()->map(
                        function (stdClass $row, int $index) use ($rowsRaw) {
                            return $this->prepareTeacherClassHoursRow($row, $index, $rowsRaw);
                        }
                    )
                );
                $rows = $rowsRaw;
                $total = $rowsRaw->total();
            } else {
                $index = 0;
                $rows = $rowsRaw->map(function (stdClass $row) use (&$index) {
                    return $this->prepareTeacherClassHoursRow($row, $index++, null);
                });
                $total = (int)($stats->total ?? 0);
            }
        } catch (Exception $e) {
            return [
                'rows' => collect(),
                'teacher' => null,
                'total' => 0,
                'completed_count' => 0,
                'live_count' => 0,
                'pending_count' => 0,
            ];
        }

        return [
            'rows' => $rows,
            'teacher' => $teacher,
            'total' => (int)($stats->total ?? $total),
            'completed_count' => (int)($stats->completed_count ?? 0),
            'live_count' => (int)($stats->live_count ?? 0),
            'pending_count' => (int)($stats->pending_count ?? 0),
            'rowsIsPaginated' => $paginate && $rows instanceof LengthAwarePaginator,
        ];
    }

    /**
     * Prepare teacher class-hours row for rendering/export.
     *
     * @param stdClass $row
     * @param int $index
     * @param LengthAwarePaginator|null $paginator
     *
     * @return stdClass
     */
    public function prepareTeacherClassHoursRow(
        stdClass $row,
        int $index,
        ?LengthAwarePaginator $paginator
    ): stdClass {
        $scheduledMinutes = $this->resolveDiffMinutes(
            $row->ngay_hoc && $row->gio_bat_dau ? $row->ngay_hoc . ' ' . $row->gio_bat_dau : null,
            $row->ngay_hoc && $row->gio_ket_thuc ? $row->ngay_hoc . ' ' . $row->gio_ket_thuc : null
        );
        $actualAccess = $this->resolveActualAccessWindow($row);

        $row->row_number = $paginator
            ? (($paginator->currentPage() - 1) * $paginator->perPage() + $index + 1)
            : ($index + 1);
        $row->phut_giang_day = $scheduledMinutes > 0 ? $scheduledMinutes : null;
        $row->phut_thuc_te = $actualAccess['has_access'] ? $actualAccess['minutes'] : null;
        $row->teacher_name = $row->ho_ten_gv;
        $row->course_name = $row->ten_khoa_hoc ?: BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE;
        $row->class_name = $row->ten_lop ?: BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE;
        $row->start_time_label = $row->gio_bat_dau
            ? Carbon::parse($row->ngay_hoc . ' ' . $row->gio_bat_dau)
                ->format(BaoCaoConstants::TEACHER_CLASS_HOURS_DATETIME_FORMAT)
            : BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE;
        $row->status_label = BaoCaoConstants::TEACHER_CLASS_HOURS_STATUS_LABELS[$row->trang_thai]
            ?? BaoCaoConstants::TEACHER_CLASS_HOURS_STATUS_LABELS[CenterClassSessionConstants::SESSION_STATUS_PENDING];
        $row->status_badge_class = BaoCaoConstants::TEACHER_CLASS_HOURS_STATUS_BADGE_CLASSES[$row->trang_thai]
            ?? BaoCaoConstants::TEACHER_CLASS_HOURS_STATUS_BADGE_CLASSES[CenterClassSessionConstants::SESSION_STATUS_PENDING];
        $row->finish_time_label = (
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED === $row->trang_thai
            && $row->gio_ket_thuc
        )
            ? Carbon::parse($row->ngay_hoc . ' ' . $row->gio_ket_thuc)
                ->format(BaoCaoConstants::TEACHER_CLASS_HOURS_DATETIME_FORMAT)
            : BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE;
        $row->show_finish_time = CenterClassSessionConstants::SESSION_STATUS_COMPLETED === $row->trang_thai;
        $row->teaching_duration_label = null !== $row->phut_giang_day
            ? $this->formatMinutes((int)$row->phut_giang_day)
            : BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE;
        $row->actual_access_duration_label = null !== $row->phut_thuc_te
            ? $this->formatMinutes((int)$row->phut_thuc_te)
            : BaoCaoConstants::TEACHER_CLASS_HOURS_EMPTY_VALUE;
        $row->has_actual_access = null !== $row->phut_thuc_te;

        return $row;
    }

    /**
     * Get teaching hours payroll data.
     *
     * @param string|null $from
     * @param string|null $to
     * @param string|null $search
     * @param float|null $rate
     *
     * @return array
     */
    public function getTeachingHoursPayroll(?string $from, ?string $to, ?string $search, ?float $rate = 150000): array
    {
        if (!$from) {
            $from = Carbon::now()->startOfMonth()->format('Y-m-d');
        }

        if (!$to) {
            $to = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        try {
            $q = DB::table('table_center_online_session AS s')
                ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
                ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
                ->where('s.trang_thai', 'da_hoc')
                ->select(
                    'gv.id AS gv_id',
                    DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ho_ten_gv"),
                    'gv.email AS email_gv',
                    DB::raw("DATE_FORMAT(s.ngay_hoc, '%Y-%m') AS thang"),
                    DB::raw('COUNT(*) AS so_buoi'),
                    DB::raw('SUM(TIMESTAMPDIFF(MINUTE, s.gio_bat_dau, s.gio_ket_thuc)) AS tong_phut')
                )
                ->groupBy('gv.id', 'gv.hodem', 'gv.ten', 'gv.email', DB::raw("DATE_FORMAT(s.ngay_hoc, '%Y-%m')"));

            if ($from) {
                $q->where('s.ngay_hoc', '>=', $from);
            }

            if ($to) {
                $q->where('s.ngay_hoc', '<=', $to);
            }

            if ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('gv.email', 'LIKE', "%{$search}%")->orWhere('gv.ten', 'LIKE', "%{$search}%");
                });
            }

            $rows = $q->orderBy('thang')->orderByDesc('so_buoi')->get();
            $rows->transform(function ($r) use ($rate) {
                $r->tong_gio = round(($r->tong_phut ?? 0) / 60, 1);
                $r->don_gia = $rate;
                $r->thanh_tien = round($r->tong_gio * $rate);

                return $r;
            });

            $summary = [
                'tong_buoi' => $rows->sum('so_buoi'),
                'tong_gio' => $rows->sum('tong_gio'),
                'tong_tien' => $rows->sum('thanh_tien'),
                'so_gv' => $rows->unique('gv_id')->count(),
            ];
        } catch (Exception $e) {
            $rows = collect();
            $summary = ['tong_buoi' => 0, 'tong_gio' => 0, 'tong_tien' => 0, 'so_gv' => 0];
        }

        return compact('rows', 'summary', 'rate', 'from', 'to');
    }

    /**
     * Export teacher class hours as an Excel workbook.
     *
     * @param Collection|LazyCollection $rows
     * @param object|null $teacher
     *
     * @return BinaryFileResponse
     */
    public function exportTeacherClassHoursExcel(
        Collection|LazyCollection $rows,
        ?object $teacher
    ): BinaryFileResponse {
        set_time_limit(0);
        $teacher = $teacher ? $this->withTeacherDisplayName($teacher) : null;
        $teacherNameSlug = $teacher ? Str::slug((string)$teacher->display_name) : '';
        $filename = 'thoi_luong_gv_' . date('Y-m-d') . ($teacherNameSlug ? '_' . $teacherNameSlug : '') . '.xlsx';

        return Excel::download(
            new TeacherClassHoursExport($rows),
            $filename
        );
    }

    /**
     * Export teaching hours payroll to CSV.
     *
     * @param mixed $rows
     * @param array $summary
     *
     * @return Closure
     */
    public function exportTeachingHoursPayrollCsv($rows, array $summary): Closure
    {
        return function () use ($rows, $summary) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($f, ['STT', 'Giảng viên', 'Email', 'Tháng', 'Số buổi', 'Tổng giờ', 'Đơn giá', 'Thành tiền']);

            foreach ($rows as $i => $row) {
                fputcsv($f, [$i + 1, $row->ho_ten_gv, $row->email_gv, $row->thang, $row->so_buoi, $row->tong_gio, number_format($row->don_gia), number_format($row->thanh_tien)]);
            }
            fputcsv($f, ['', '', '', 'TỔNG CỘNG', $summary['tong_buoi'], $summary['tong_gio'], '', number_format($summary['tong_tien'])]);
            fclose($f);
        };
    }

    /**
     * Resolve actual access window from session row.
     *
     * @param stdClass $row
     *
     * @return array{start: ?string, end: ?string, minutes: int, has_access: bool}
     */
    private function resolveActualAccessWindow(stdClass $row): array
    {
        $start = !empty($row->actual_start_at) ? (string)$row->actual_start_at : null;
        $end = !empty($row->actual_end_at)
            ? (string)$row->actual_end_at
            : (
                $start && ($row->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_LIVE
                    ? Carbon::now()->toDateTimeString()
                    : null
            );

        $sessionDate = !empty($row->ngay_hoc)
            ? Carbon::parse($row->ngay_hoc)->toDateString()
            : null;

        if ($sessionDate && $start && Carbon::parse($start)->toDateString() !== $sessionDate) {
            $start = null;
        }

        if ($sessionDate && $end && Carbon::parse($end)->toDateString() !== $sessionDate) {
            $end = null;
        }

        if (!$start) {
            $end = null;
        }

        if ($start && $end && Carbon::parse($end)->lt(Carbon::parse($start))) {
            $end = null;
        }

        $minutes = $this->resolveDiffMinutes($start, $end);

        return [
            'start' => $start,
            'end' => $end,
            'minutes' => $minutes,
            'has_access' => null !== $start && null !== $end,
        ];
    }

    /**
     * Format minutes as hours and minutes.
     *
     * @param int $minutes
     *
     * @return string
     */
    private function formatMinutes(int $minutes): string
    {
        return $this->classHistoryFormatterService->formatMinutes($minutes);
    }

    /**
     * Get display label for an online teaching platform.
     *
     * @param string|null $platform
     *
     * @return string
     */
    private function platformLabel(?string $platform): string
    {
        return MeetingAccessService::getPlatformInfo((string)$platform)['label'];
    }

    /**
     * Map teaching result label to a CSS badge class for the Blade view.
     *
     * @param string $resultLabel
     *
     * @return string
     */
    private function resolveTeacherHistoryBadgeClass(string $resultLabel): string
    {
        return match ($resultLabel) {
            BaoCaoConstants::TEACHER_HISTORY_RESULT_SUCCESS => 'rpt-badge-green',
            BaoCaoConstants::TEACHER_HISTORY_RESULT_LIVE => 'rpt-badge-blue',
            BaoCaoConstants::TEACHER_HISTORY_RESULT_NOT_STARTED => 'rpt-badge-yellow',
            default => 'rpt-badge-red',
        };
    }

    /**
     * Map platform to badge class.
     *
     * @param string|null $platform
     *
     * @return string
     */
    private function resolveTeacherHistoryPlatformBadgeClass(?string $platform): string
    {
        switch ($platform) {
            case 'zoom':
            case 'webrtc':
                return 'rpt-badge-blue';
            case 'google_meet':
                return 'rpt-badge-green';
            case 'jitsi':
            case 'bbb':
                return 'rpt-badge-purple';
            case 'external':
            default:
                return 'rpt-badge-gray';
        }
    }

    /**
     * Prepare teacher workload row data for display.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function prepareTeacherWorkloadRow(stdClass $row): stdClass
    {
        $row->tong_lop = (int)($row->tong_lop ?? 0);
        $row->so_buoi = (int)($row->so_buoi ?? 0);
        $row->hoan_thanh = (int)($row->hoan_thanh ?? 0);

        $totalSeconds = max(0, (int)($row->tong_giay ?? 0));
        $row->tong_giay = $totalSeconds;

        $row->tong_gio_format = number_format($totalSeconds / 3600, 1, ',', '.') . ' giờ';
        $row->tong_gio = (float)round($totalSeconds / 3600, 1);

        return $row;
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

    /**
     * Get list of teachers.
     *
     * @return Collection
     */
    private function getTeachers(): Collection
    {
        try {
            return $this->repository->getTeachers()->map(
                fn ($teacher) => $this->withTeacherDisplayName($teacher)
            );
        } catch (Exception $e) {
            return collect();
        }
    }

    /**
     * Get teachers that have online sessions for class-hours report.
     *
     * @return LazyCollection
     */
    private function getTeachersWithClassHoursSessions(): LazyCollection
    {
        try {
            return $this->repository->getTeachersWithClassHoursSessions()->map(
                fn ($teacher) => $this->withTeacherDisplayName($teacher)
            );
        } catch (Exception $e) {
            return LazyCollection::empty();
        }
    }

    /**
     * Attach display_name to teacher object.
     *
     * @param object $teacher
     *
     * @return object
     */
    private function withTeacherDisplayName(object $teacher): object
    {
        $teacher->display_name = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));

        return $teacher;
    }
}

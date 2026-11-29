<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterDeviceConstants;
use App\Constants\CenterReferralConstants;
use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use App\Repository\Center\CenterReferralRepository;
use App\Services\Center\CenterDeviceDetectionService;
use App\Services\Center\CenterExamOutcomeService;
use App\Validators\Request\CenterReferralSourceValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use App\Services\Center\CenterReferralLinkService;
use Illuminate\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterReferralHandler
{
    /**
     * Create student source handler.
     *
     * @param CenterReferralRepository $repository
     * @param CenterReferralSourceValidator $validator
     * @param CenterExamOutcomeService $outcomeService
     * @param CenterReferralLinkService $linkService
     * @param CenterDeviceDetectionService $deviceService
     *
     * @return void
     */
    public function __construct(
        private readonly CenterReferralRepository $repository,
        private readonly CenterReferralSourceValidator $validator,
        private readonly CenterExamOutcomeService $outcomeService,
        private readonly CenterReferralLinkService $linkService,
        private readonly CenterDeviceDetectionService $deviceService
    ) {
    }

    /**
     * Return the UTM lead management view.
     *
     * @param Request $request
     *
     * @return View
     */
    public function indexResponse(Request $request): View
    {
        if (CenterReferralConstants::TAB_LINKS === $request->query('tab')) {
            return $this->linksResponse($request);
        }

        if (CenterReferralConstants::TAB_REPORT === $request->query('tab')) {
            return $this->reportResponse($request);
        }

        $filters = $this->validator->validateFilters($request);
        $leads = $this->repository->paginateUtmLeads($filters, (int)$filters['per_page']);
        $leads->setCollection($leads->getCollection()->map(fn (object $lead): array => $this->presentLead($lead)));
        $leads->appends($filters);

        return view('trungtam.referral.index', [
            'leads' => $leads,
            'filters' => $filters,
            'referralStylesheets' => $this->referralStylesheets($request),
            'sourceOptions' => $this->selectOptions($this->repository->getDistinctUtmSources()),
            'campaignOptions' => $this->selectOptions($this->repository->getDistinctUtmCampaigns()),
            'attributionOptions' => $this->selectOptions(CenterReferralConstants::ATTRIBUTION_OPTIONS),
            'completionOptions' => $this->selectOptions(CenterReferralConstants::COMPLETION_OPTIONS),
            'perPageOptions' => $this->selectOptions(CenterReferralConstants::PER_PAGE_OPTIONS),
            'exportUrl' => route('ad.center.referral.export', $filters),
            'resetUrl' => route('ad.center.referral.index'),
            'listUrl' => $request->getRequestUri(),
            'reportTabUrl' => route('ad.center.referral.index', ['tab' => CenterReferralConstants::TAB_REPORT]),
        ]);
    }

    /**
     * Export filtered UTM leads as CSV.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function exportResponse(Request $request): StreamedResponse
    {
        $filters = $this->validator->validateFilters($request);
        $fileName = 'nguon-hoc-vien-utm-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($filters): void {
            $handle = fopen('php://output', 'w');

            if (false === $handle) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Đăng ký gần nhất',
                'Đăng ký lần đầu',
                'Số lần thi thử',
                'Lần đầu / Quay lại',
                'Họ tên',
                'Email',
                'Số điện thoại',
                'Link trang đích',
                'UTM Source',
                'UTM Medium',
                'Mã khóa',
                'Nguồn hệ thống',
                'Trạng thái',
                'Thiết bị',
                'Hệ điều hành',
                'Trình duyệt',
            ]);

            foreach ($this->repository->streamUtmLeads($filters) as $lead) {
                fputcsv($handle, array_map($this->sanitizeCsvCell(...), [
                    $this->formatDate($lead->last_registered_at ?? $lead->created_at),
                    $this->formatDate($lead->created_at),
                    (int)($lead->attempt_count ?? 0),
                    (int)($lead->attempt_count ?? 0) > 1 ? 'Quay lại' : ((int)($lead->attempt_count ?? 0) > 0 ? 'Lần đầu' : 'Chưa bắt đầu thi'),
                    $lead->ho_ten,
                    $lead->email,
                    $lead->phone,
                    $this->safeLandingUrl($lead->utm_landing_url ?? null),
                    $lead->utm_source,
                    $lead->utm_medium,
                    $lead->utm_campaign,
                    $lead->nguon,
                    $this->statusLabel((string)$lead->trang_thai),
                    $lead->device_type ? $this->deviceService->deviceLabel($lead->device_type) : '',
                    $lead->os_name,
                    $lead->browser_name,
                ]));
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Export the same source report as a typed Excel workbook.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function exportReportResponse(Request $request): StreamedResponse
    {
        $filters = $this->reportFilters($request);
        $report = $this->buildReport($filters);
        $book = new Spreadsheet();
        $book->getProperties()->setCreator('Edura')->setTitle('Báo cáo thi theo nguồn học viên');
        $sheet = $book->getActiveSheet();
        $sheet->setTitle('Thi theo nguồn');
        $sheet->fromArray([
            ['BÁO CÁO THI THEO NGUỒN'],
            ['Đợt thi: ' . $this->reportRoundLabel($filters) . ' · ' . CenterReferralConstants::COUNT_MODES[$filters['count_mode']] . ' · ' . CenterReferralConstants::COMPLETION_OPTIONS[$filters['completion']]],
        ]);
        $headers = [
            CenterReferralConstants::REPORT_DIMENSIONS[$filters['group_by']], 'Tham gia', 'Tỷ trọng',
            'Hoàn thành', 'Tỷ lệ hoàn thành', 'Đỗ', 'Tỷ lệ đỗ', 'Chưa đỗ', 'Tỷ lệ chưa đỗ',
            'Chờ kết quả', 'Chưa hoàn thành', 'Số lượt thi',
        ];
        $sheet->fromArray($headers, null, 'A3');
        $rows = [array_merge($report['totals'], ['label' => CenterReferralConstants::COUNT_ATTEMPTS === $filters['count_mode'] ? 'Tổng lượt thi' : 'Tổng người duy nhất'])];

        foreach ($report['rows'] as $row) {
            $rows[] = $row;

            foreach ($row['levels'] as $level) {
                $level['label'] = $row['label'] . ' / ' . $level['label'];
                $level['is_level'] = true;
                $rows[] = $level;
            }
        }

        $excelRow = 4;

        foreach ($rows as $row) {
            $sheet->setCellValueExplicit('A' . $excelRow, $row['label'], DataType::TYPE_STRING);
            $values = [
                $row['participants'], $row['share'], $row['completed'], $row['completion_rate'],
                $row['passed'], $row['pass_rate'], $row['failed'], $row['fail_rate'],
                $row['pending'], $row['incomplete'], $row['attempts'],
            ];

            foreach ($values as $index => $value) {
                $sheet->setCellValue([$index + 2, $excelRow], $value);
            }

            $range = 'A' . $excelRow . ':L' . $excelRow;
            $isLevel = $row['is_level'] ?? false;
            $sheet->getStyle($range)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($isLevel ? 'FFFAFBFD' : 'FFFCEEEF');
            $sheet->getStyle($range)->getFont()->setBold(!$isLevel);
            $sheet->getStyle('A' . $excelRow)->getAlignment()->setIndent($isLevel ? 1 : 0);
            $sheet->getRowDimension($excelRow)->setRowHeight(max($isLevel ? 40 : 48, (int)ceil(mb_strlen($row['label']) / 40) * 16));

            if ($isLevel) {
                $sheet->getRowDimension($excelRow)->setOutlineLevel(1);
            }

            $excelRow++;
        }

        foreach (['C', 'E', 'G', 'I'] as $column) {
            $sheet->getStyle($column . '4:' . $column . ($excelRow - 1))->getNumberFormat()->setFormatCode('0.0%');
        }

        $sheet->getStyle('A3:L3')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A3:L3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF801C1C');
        $sheet->getStyle('A4:L4')->getFont()->setBold(true);
        $sheet->getStyle('A4:L4')->getFill()->getStartColor()->setARGB('FFE2E8F0');
        $sheet->getColumnDimension('A')->setWidth(50);

        foreach (range('B', 'L') as $column) {
            $sheet->getColumnDimension($column)->setWidth(20);
        }

        $sheet->freezePane('B4');
        $sheet->setAutoFilter('A3:L' . ($excelRow - 1));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $lastRow = $excelRow - 1;
        $sheet->getParent()->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);
        $sheet->setShowGridlines(false);
        $sheet->setShowSummaryBelow(false);

        foreach (range(1, 2) as $rowNumber) {
            $sheet->mergeCells('A' . $rowNumber . ':L' . $rowNumber);
            $sheet->getStyle('A' . $rowNumber)->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension($rowNumber)->setRowHeight(max(27, (int)ceil(mb_strlen((string)$sheet->getCell('A' . $rowNumber)->getValue()) / 180) * 16));
        }

        $sheet->getRowDimension(1)->setRowHeight(38);
        $sheet->getStyle('A1:L1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF801C1C');
        $sheet->getStyle('A1')->getFont()->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A2:L2')->getFont()->getColor()->setARGB('FF475569');
        $sheet->getStyle('A3:L' . $lastRow)->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('B3:L' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3:L' . $lastRow)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_HAIR)->getColor()->setARGB('FFE2E8F0');
        $sheet->getRowDimension(3)->setRowHeight(36);
        $sheet->getStyle('F4:G' . $lastRow)->getFont()->getColor()->setARGB('FF15803D');
        $sheet->getStyle('H4:I' . $lastRow)->getFont()->getColor()->setARGB('FFB91C1C');
        $sheet->getStyle('J4:J' . $lastRow)->getFont()->getColor()->setARGB('FFB45309');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)->setPaperSize(PageSetup::PAPERSIZE_A3)->setFitToWidth(1)->setFitToHeight(0)->setRowsToRepeatAtTopByStartAndEnd(3, 3)->setPrintArea('A1:L' . $lastRow);
        $sheet->getHeaderFooter()->setOddFooter('&L báo cáo thi theo nguồn&RTrang &P / &N');

        $detailSheet = $book->createSheet();
        $detailSheet->setTitle('Danh sách chi tiết');
        $detailHeaders = ['Học viên', 'Email', 'SĐT', 'Bắt đầu gần nhất', 'Lần thi thử', 'Lần đầu / Quay lại', 'Hoàn thành', 'Lượt trong bộ lọc', 'Đề thi gần nhất', 'Cấp độ', 'UTM Source', 'UTM Medium', 'Mã khóa', 'Thiết bị', 'Hệ điều hành', 'Trình duyệt', 'Điểm lần đầu hoàn thành trong bộ lọc', 'Đề thi lấy điểm', 'Bắt đầu lượt thi lấy điểm'];
        $detailSheet->fromArray($detailHeaders);
        $detailRow = 2;

        foreach ($this->repository->streamReportDetails($filters) as $attempt) {
            $detail = $this->presentReportDetail($attempt);
            $values = [$detail['name'], $detail['email'], $detail['phone'], $detail['started_at_label'], $detail['attempt_number'], $detail['registration_label'], $detail['outcome_label'], $detail['selected_attempts'], $detail['exam'], $detail['level'], $detail['utm_source'], $detail['utm_medium'], $detail['utm_campaign'], $detail['device_label'], $detail['os_name'], $detail['browser_name']];
            array_push($values, $detail['first_completed_score_label'], $detail['first_completed_exam'], $detail['first_completed_started_at_label']);

            foreach ($values as $index => $value) {
                $detailSheet->setCellValueExplicit([$index + 1, $detailRow], $value, is_int($value) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);
            }

            $detailRow++;
        }

        $detailSheet->freezePane('C2');
        $detailSheet->setShowGridlines(false);
        $detailSheet->setAutoFilter('A1:S' . max(1, $detailRow - 1));
        $detailSheet->getStyle('A1:S1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $detailSheet->getStyle('A1:S1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF801C1C');
        $detailSheet->getRowDimension(1)->setRowHeight(32);
        $detailSheet->getStyle('A1:S' . max(1, $detailRow - 1))->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
        $detailSheet->getDefaultRowDimension()->setRowHeight(40);

        foreach (range('A', 'S') as $column) {
            $detailSheet->getColumnDimension($column)->setWidth(in_array($column, ['B', 'I', 'L', 'Q', 'R'], true) ? 36 : 23);
        }

        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book): void {
            try {
                (new Xlsx($book))->save('php://output');
            } finally {
                $book->disconnectWorksheets();
            }
        }, 'bao-cao-thi-theo-nguon-' . now()->format('Ymd-His') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Preview or import marketing links with duplicate-safe persistence.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function importLinksResponse(Request $request): JsonResponse
    {
        $input = $this->validator->validateLinkImport($request);
        $rows = $this->linkService->parseLinks($input['links']);
        $existing = array_flip($this->repository->existingTrackingLinkHashes(array_column($rows, 'url_hash')));
        $valid = [];

        foreach ($rows as &$row) {
            if (empty($row['error']) && isset($existing[$row['url_hash']])) {
                $row['error'] = 'Link đã có trong hệ thống.';
            }

            if (empty($row['error'])) {
                $valid[] = array_merge(array_intersect_key($row, array_flip(['url_hash', 'landing_url', 'tracking_url', 'utm_source', 'utm_medium', 'utm_campaign'])), ['created_at' => now(), 'updated_at' => now()]);
            }
        }
        unset($row);
        $inserted = 'import' === $input['mode'] ? $this->repository->insertTrackingLinks($valid) : 0;

        if ('import' === $input['mode'] && $request->hasSession()) {
            $request->session()->flash('success', 'Đã thêm ' . $inserted . ' link tracking; bỏ qua ' . (count($rows) - $inserted) . ' link trùng hoặc không hợp lệ.');
        }

        return response()->json(['rows' => $rows, 'valid' => count($valid), 'inserted' => $inserted, 'skipped' => count($rows) - $inserted]);
    }

    /**
     * Change a registered link without rewriting historical attribution.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function mutateLinkResponse(Request $request): JsonResponse
    {
        $input = $this->validator->validateLinkMutation($request);
        $data = null;

        if ('update' === $input['action']) {
            $rows = $this->linkService->parseLinks($input['links']);

            if (1 !== count($rows) || !empty($rows[0]['error'])) {
                throw ValidationException::withMessages(['links' => $rows[0]['error'] ?? 'Chỉ nhập một link tracking.']);
            }
            $data = array_intersect_key($rows[0], array_flip(['url_hash', 'landing_url', 'tracking_url', 'utm_source', 'utm_medium', 'utm_campaign']));
        }

        try {
            $changed = $this->repository->mutateTrackingLink((int)$input['id'], $data);
        } catch (QueryException $exception) {
            if ('23000' !== (string)$exception->getCode() && '23505' !== (string)$exception->getCode()) {
                throw $exception;
            }

            throw ValidationException::withMessages(['links' => 'Link đã có trong hệ thống.']);
        }
        abort_unless($changed, 404, 'Link không còn tồn tại.');

        return response()->json(['message' => null === $data ? 'Đã xóa link khỏi kho quản lý.' : 'Đã cập nhật link tracking.']);
    }

    /**
     * Render the marketing link registry using shared center components.
     *
     * @param Request $request
     *
     * @return View
     */
    private function linksResponse(Request $request): View
    {
        $filters = $this->validator->validateFilters($request);
        $links = $this->repository->paginateTrackingLinks($filters['q']);
        $links->appends(['tab' => CenterReferralConstants::TAB_LINKS, 'q' => $filters['q']]);

        return view('trungtam.referral.links', [
            'links' => $links,
            'search' => $filters['q'],
            'referralStylesheets' => $this->referralStylesheets($request),
            'importUrl' => route('ad.center.referral.links_import'),
            'mutationUrl' => route('ad.center.referral.links_mutate'),
            'listUrl' => route('ad.center.referral.index', ['tab' => CenterReferralConstants::TAB_LINKS]),
            'leadUrl' => route('ad.center.referral.index'),
            'reportUrl' => route('ad.center.referral.index', ['tab' => CenterReferralConstants::TAB_REPORT]),
            'limit' => CenterReferralConstants::LINK_IMPORT_LIMIT,
        ]);
    }

    /**
     * Render the source report with reusable center UI components.
     *
     * @param Request $request
     *
     * @return View
     */
    private function reportResponse(Request $request): View
    {
        $filters = $this->reportFilters($request);
        $detailData = $this->reportDetailData($request, $filters);

        if ('1' === $request->header('X-Referral-Details')) {
            return view('trungtam.referral.report-details', $detailData);
        }

        $report = $this->buildReport($filters);
        $page = max(1, (int)$request->query('page', 1));
        $perPage = (int)$filters['per_page'];
        $page = min($page, max(1, (int)ceil(count($report['rows']) / $perPage)));
        $rows = new LengthAwarePaginator(
            array_slice($report['rows'], ($page - 1) * $perPage, $perPage),
            count($report['rows']), $perPage, $page, ['path' => route('ad.center.referral.index')]
        );
        $query = array_merge($filters, ['tab' => CenterReferralConstants::TAB_REPORT]);
        $mediumValues = $this->repository->getDistinctUtmMediums();
        $unitLabel = CenterReferralConstants::COUNT_ATTEMPTS === $filters['count_mode'] ? 'lượt' : 'người';
        $cards = [];

        foreach (CenterReferralConstants::REPORT_METRICS as $key => $metric) {
            $cards[] = array_merge($metric, ['count' => $report['totals'][$key]]);
        }

        return view('trungtam.referral.report', array_merge($detailData, [
            'filters' => $query,
            'referralStylesheets' => $this->referralStylesheets($request),
            'detailLabel' => $report['detail_label'],
            'detailsOpen' => $request->has('detail_page') || '' !== ($filters['detail_group'] ?? '') || '' !== ($filters['detail_search'] ?? ''),
            'unitLabel' => $unitLabel,
            'countModeOptions' => $this->selectOptions(CenterReferralConstants::COUNT_MODES),
            'countModeLabel' => CenterReferralConstants::COUNT_MODES[$filters['count_mode']],
            'countModeDescription' => CenterReferralConstants::COUNT_PEOPLE === $filters['count_mode'] ? 'Mỗi người tính một lần trong phạm vi lọc.' : 'Mỗi lần bắt đầu bài thi tính một lượt, kể cả thi lại.',
            'rows' => $rows->appends($query),
            'totals' => $report['totals'],
            'progressCards' => array_slice($cards, 0, 3),
            'outcomeCards' => array_slice($cards, 3),
            'chartData' => array_map(static fn (array $row): array => array_merge(
                ['label' => $row['label']], array_intersect_key($row, CenterReferralConstants::REPORT_METRICS)
            ), $rows->items()),
            'chartMetricOptions' => $this->selectOptions(array_map(static fn (array $metric): string => $metric['label'], CenterReferralConstants::REPORT_METRICS)),
            'chartScriptUrl' => asset((in_array($request->getHost(), ['localhost', '127.0.0.1', '::1'], true) ? '' : 'public/') . 'vendor/Chart.js/dist/Chart.min.js'),
            'attributionOptions' => $this->selectOptions(CenterReferralConstants::ATTRIBUTION_OPTIONS),
            'completionOptions' => $this->selectOptions(CenterReferralConstants::COMPLETION_OPTIONS),
            'chartExportContext' => array_values(array_filter([
                'Đợt thi: ' . $this->reportRoundLabel($filters),
                'Phân loại nguồn: ' . CenterReferralConstants::ATTRIBUTION_OPTIONS[$filters['attribution']],
                $filters['utm_source'] ? 'UTM Source: ' . $filters['utm_source'] : null,
                $filters['utm_medium'] ? 'UTM Medium chứa: ' . $filters['utm_medium'] : null,
                $filters['utm_medium_exact'] ? 'Mã tracking: ' . $filters['utm_medium_exact'] : null,
                $filters['tracking_code'] ? 'Mã tracking: ' . implode(', ', $filters['tracking_code']) : null,
                $filters['utm_campaign'] ? 'UTM Campaign: ' . $filters['utm_campaign'] : null,
                'Trang ' . $page . ' · ' . $rows->count() . ' nhóm · Đơn vị: ' . $unitLabel,
            ])),
            'unidentifiedAttempts' => $report['unidentified_attempts'],
            'roundLabel' => $this->reportRoundLabel($filters),
            'roundOptions' => $this->reportRoundOptions(),
            'sourceOptions' => $this->selectOptions($this->repository->getDistinctUtmSources()),
            'trackingPicker' => $this->quickTrackingCodes($mediumValues, $query),
            'campaignOptions' => $this->selectOptions($this->repository->getDistinctUtmCampaigns()),
            'dimensionOptions' => $this->selectOptions(CenterReferralConstants::REPORT_DIMENSIONS),
            'dimensionLabel' => CenterReferralConstants::REPORT_DIMENSIONS[$filters['group_by']],
            'perPageOptions' => $this->selectOptions(CenterReferralConstants::PER_PAGE_OPTIONS),
            'exportUrl' => route('ad.center.referral.report_export', $filters),
            'resetUrl' => route('ad.center.referral.index', ['tab' => CenterReferralConstants::TAB_REPORT]),
            'leadTabUrl' => route('ad.center.referral.index'),
        ]));
    }

    /**
     * Paginate detail rows without evaluating report outcomes.
     *
     * @param Request $request
     * @param array $filters
     *
     * @return array
     */
    private function reportDetailData(Request $request, array $filters): array
    {
        $query = array_merge($filters, ['tab' => CenterReferralConstants::TAB_REPORT]);
        $page = max(1, (int)$request->query('detail_page', 1));
        $details = $this->repository->paginateReportDetails($filters, (int)$filters['per_page'], $page);
        $details->setCollection($details->getCollection()->map(fn (object $attempt): array => $this->presentReportDetail($attempt)));

        return [
            'filters' => $query,
            'details' => $details->appends($query)->fragment('referralParticipants'),
            'detailSearchFilters' => array_diff_key($query, ['detail_search' => true]),
            'detailSearchUrl' => route('ad.center.referral.index') . '#referralParticipants',
            'detailSearchResetUrl' => route('ad.center.referral.index', array_merge($query, ['detail_search' => '', 'detail_page' => 1])) . '#referralParticipants',
        ];
    }

    /**
     * Prepare one-click filters using the final segment of captured medium codes.
     *
     * @param array $mediums
     * @param array $filters
     *
     * @return array
     */
    private function quickTrackingCodes(array $mediums, array $filters): array
    {
        $codes = [];

        foreach ($mediums as $medium) {
            $parts = explode('_', (string)$medium);
            $code = trim((string)end($parts));

            if ('' !== $code) {
                $codes[mb_strtolower($code)] = $code;
            }
        }

        foreach ($filters['tracking_code'] as $selected) {
            $codes[$selected] ??= $selected;
        }
        natcasesort($codes);
        $items = [];
        $base = array_merge($filters, ['utm_medium' => '', 'utm_medium_exact' => '', 'detail_group' => '', 'detail_search' => '']);

        foreach ($codes as $key => $label) {
            $key = (string)$key;
            $active = in_array($key, $filters['tracking_code'], true);
            $selection = $active ? array_values(array_diff($filters['tracking_code'], [$key])) : array_merge($filters['tracking_code'], [$key]);
            $disabled = !$active && count($selection) > CenterReferralConstants::TRACKING_SELECTION_LIMIT;
            $items[] = [
                'label' => $label,
                'keywords' => mb_strtolower($label),
                'active' => $active,
                'disabled' => $disabled,
                'url' => $disabled ? null : route('ad.center.referral.index', array_merge($base, ['tracking_code' => $selection])) . '#referralQuickTracking',
            ];
        }

        return [
            'all' => $items,
            'quick' => array_slice($items, 0, CenterReferralConstants::TRACKING_QUICK_LIMIT),
            'selected' => array_values(array_filter($items, static fn (array $item): bool => $item['active'])),
            'reset_url' => route('ad.center.referral.index', array_merge($base, ['tracking_code' => []])) . '#referralQuickTracking',
        ];
    }

    /**
     * Resolve versioned stylesheets for both student source screens.
     *
     * @param Request $request
     *
     * @return array
     */
    private function referralStylesheets(Request $request): array
    {
        $prefix = in_array($request->getHost(), ['localhost', '127.0.0.1', '::1'], true) ? '' : 'public/';
        $urls = [];

        foreach (['center-management-responsive', 'center-action-buttons', 'center-data-table', 'center-form-select', 'center-searchable-select', 'center-form-date', 'center-referral-report'] as $name) {
            $path = 'css/' . $name . '.css';
            $file = public_path($path);
            $version = is_file($file) ? (string)filemtime($file) : '1';
            $urls[] = asset($prefix . $path) . '?v=' . $version;
        }

        return $urls;
    }

    /**
     * Validate report filters and round availability.
     *
     * @param Request $request
     *
     * @return array
     */
    private function reportFilters(Request $request): array
    {
        $filters = $this->validator->validateReportFilters($request);
        $filters['tracking_code'] = array_values(array_unique(array_map(static fn (string $code): string => mb_strtolower(trim($code)), $filters['tracking_code'])));

        if ('' !== $filters['utm_medium_exact']) {
            $filters['tracking_code'] = [];
        }

        if ($filters['date_from'] && $filters['date_to'] && $filters['date_from'] > $filters['date_to']) {
            throw ValidationException::withMessages(['date_to' => 'Đến ngày phải bằng hoặc sau Từ ngày.']);
        }

        $rounds = $this->repository->getReportRounds();

        if ($filters['round_id'] && !array_key_exists((int)$filters['round_id'], $rounds)) {
            throw ValidationException::withMessages(['round_id' => 'Đợt thi không tồn tại hoặc danh mục đã chọn không phải đợt thi.']);
        }

        return $filters;
    }

    /**
     * Aggregate unique participants across retries and report groups.
     *
     * @param array $filters
     *
     * @return array
     */
    private function buildReport(array $filters): array
    {
        $people = [];
        $groups = [];
        $unidentifiedAttempts = 0;
        $isRoundGrouping = 'round' === $filters['group_by'];
        $rounds = $this->repository->getReportRounds();

        if ($isRoundGrouping) {
            foreach ($rounds as $roundId => $label) {
                if ($filters['round_id'] && (int)$filters['round_id'] !== (int)$roundId) {
                    continue;
                }

                $groups['round:' . $roundId] = ['label' => $label, 'round_id' => (int)$roundId, 'people' => [], 'levels' => []];
            }
        }

        foreach ($this->repository->reportAttempts($filters)->chunk(CenterReferralConstants::REPORT_BATCH_SIZE) as $chunk) {
            $attempts = collect($chunk->all());
            $completed = $attempts->filter(fn (object $attempt): bool => in_array($attempt->status, BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES, true));
            $context = $completed->isNotEmpty() ? $this->repository->reportQuestionContext($completed) : null;

            foreach ($attempts as $attempt) {
                $key = $this->reportParticipantKey($attempt);

                if (null === $key) {
                    $unidentifiedAttempts++;

                    continue;
                }

                if (CenterReferralConstants::COUNT_ATTEMPTS === $filters['count_mode']) {
                    $key = 'attempt:' . $attempt->id;
                }

                $outcome = $this->reportOutcome($attempt, $context);
                $people[$key] = $this->mergeReportPerson($people[$key] ?? null, $outcome);

                $groupKey = $isRoundGrouping
                    ? 'round:' . $attempt->category_id
                    : 'source:' . (string)$attempt->{$filters['group_by']};

                $label = $isRoundGrouping
                    ? $rounds[(int)$attempt->category_id]
                    : $this->reportGroupLabel($filters['group_by'], (string)$attempt->{$filters['group_by']});
                $groups[$groupKey]['label'] = $label;
                $groups[$groupKey]['people'][$key] = $this->mergeReportPerson($groups[$groupKey]['people'][$key] ?? null, $outcome);

                $level = strtoupper(trim((string)$attempt->level_code));
                $groups[$groupKey]['levels'][$level][$key] = $this->mergeReportPerson($groups[$groupKey]['levels'][$level][$key] ?? null, $outcome);

                if ($isRoundGrouping) {
                    $groups[$groupKey]['round_id'] = (int)$attempt->category_id;
                }
            }
        }

        if ($isRoundGrouping && [] !== $groups) {
            $configuredLevels = $this->repository->getReportRoundLevels(array_column($groups, 'round_id'));

            foreach ($configuredLevels as $exam) {
                $groupKey = 'round:' . ($exam->category_id ?? 0);
                $level = strtoupper(trim((string)$exam->level_code));
                $groups[$groupKey]['levels'][$level] ??= [];
            }
        }

        $completion = $filters['completion'];
        $people = array_filter($people, static fn (array $person): bool => CenterReferralConstants::COMPLETION_ALL === $completion || $person['completed'] === (CenterReferralConstants::COMPLETION_DONE === $completion));
        $totals = $this->summarizeReportPeople($people);
        $isDeviceGrouping = in_array($filters['group_by'], CenterDeviceConstants::REPORT_COLUMNS, true);

        $rows = [];

        foreach ($groups as $groupKey => $group) {
            $group['people'] = array_intersect_key($group['people'], $people);

            foreach ($group['levels'] ?? [] as $level => $levelPeople) {
                $group['levels'][$level] = array_intersect_key($levelPeople, $people);
            }

            if (!$isRoundGrouping && [] === $group['people']) {
                continue;
            }

            $row = $this->summarizeReportPeople($group['people']);
            $row['label'] = $group['label'];
            $row['detail_url'] = route('ad.center.referral.index', array_merge($filters, ['tab' => CenterReferralConstants::TAB_REPORT, 'detail_group' => $groupKey])) . '#referralParticipants';
            $row['share'] = $totals['participants'] > 0 ? $row['participants'] / $totals['participants'] : null;
            $row['share_label'] = $this->reportPercent($row['share']);
            $row['expand_id'] = 'referral-group-' . md5($groupKey);
            $row['summary_label'] = $isRoundGrouping ? 'Tổng đợt' : ($isDeviceGrouping ? 'Tổng nhóm' : 'Tổng nguồn');
            $row['share_caption'] = $isRoundGrouping ? 'của đợt' : ($isDeviceGrouping ? 'của nhóm' : 'của nguồn');
            $row['levels'] = $this->reportLevelRows($group['levels'] ?? [], $row['participants'], $row['expand_id']);
            $row['controls'] = implode(' ', array_merge([$row['expand_id']], array_column($row['levels'], 'id')));
            $rows[] = $row;
        }

        usort($rows, static fn (array $a, array $b): int => $b['participants'] <=> $a['participants'] ?: strcmp($a['label'], $b['label']));

        $detailLabel = 'Tất cả nhóm';

        if ('' !== ($filters['detail_group'] ?? '')) {
            $selectedGroup = $groups[$filters['detail_group']] ?? ['label' => 'Nhóm không có dữ liệu', 'people' => []];
            $detailLabel = $selectedGroup['label'];
        }

        return ['totals' => $totals, 'rows' => $rows, 'unidentified_attempts' => $unidentifiedAttempts, 'detail_label' => $detailLabel];
    }

    /**
     * Prepare independently counted level rows in JLPT order.
     *
     * @param array $levels
     * @param int $participants
     * @param string $expandId
     *
     * @return array
     */
    private function reportLevelRows(array $levels, int $participants, string $expandId): array
    {
        $order = array_flip(BaoCaoConstants::JLPT_LEVEL_CODES);
        uksort($levels, static fn (string $a, string $b): int => ($order[$a] ?? PHP_INT_MAX) <=> ($order[$b] ?? PHP_INT_MAX) ?: strcmp($a, $b));
        $rows = [];

        foreach ($levels as $code => $people) {
            $row = $this->summarizeReportPeople($people);
            $row['label'] = '' !== $code ? $code : 'Chưa xác định cấp độ';
            $row['id'] = $expandId . '-level-' . count($rows);
            $row['share'] = $participants > 0 ? $row['participants'] / $participants : null;
            $row['share_label'] = $this->reportPercent($row['share']);
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Resolve an attempt result without queries or writes during aggregation.
     *
     * @param object $attempt
     * @param array|null $context
     *
     * @return array
     */
    private function reportOutcome(object $attempt, ?array $context): array
    {
        $completed = in_array($attempt->status, BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES, true);
        $result = null;

        if ($completed && CenterExamResultConstants::GRADING_STATUS_PENDING_ESSAY !== $attempt->grading_status && null !== $attempt->score) {
            $questions = $this->outcomeService->scorableQuestions(
                $context['snapshots']->get($attempt->id, $context['questions']->get($attempt->exam_id, collect()))
            );
            $answers = json_decode((string)$attempt->answers, true);
            $manualGrades = json_decode((string)$attempt->manual_grades, true);

            if ($questions->isNotEmpty() && is_array($answers)) {
                $evaluation = $this->outcomeService->evaluate(
                    $attempt, $questions, $context['sections']->get($attempt->exam_id, collect()),
                    $answers,
                    is_array($manualGrades) ? $manualGrades : []
                );
                $result = $evaluation['is_passed'];
            }
        }

        return ['completed' => $completed, 'passed' => true === $result, 'pending' => $completed && null === $result];
    }

    /**
     * Resolve stable identities across guest-to-student conversion.
     *
     * @param object $attempt
     *
     * @return string|null
     */
    private function reportParticipantKey(object $attempt): ?string
    {
        if ($attempt->participant_masv) {
            return 'student:' . $attempt->participant_masv;
        }

        if ('' !== trim((string)($attempt->email ?? ''))) {
            return 'email:' . mb_strtolower(trim($attempt->email));
        }

        if ($attempt->participant_lead_id) {
            return 'lead:' . $attempt->participant_lead_id;
        }

        return $attempt->participant_user_id ? 'user:' . $attempt->participant_user_id : null;
    }

    /**
     * Present a database-paginated participant detail.
     *
     * @param object $attempt
     *
     * @return array
     */
    private function presentReportDetail(object $attempt): array
    {
        return [
            'id' => (int)$attempt->id,
            'name' => (string)($attempt->ho_ten ?? $attempt->participant_masv ?? ''),
            'email' => (string)($attempt->email ?? ''),
            'phone' => (string)($attempt->phone ?? ''),
            'exam' => (string)$attempt->title,
            'level' => strtoupper((string)$attempt->level_code),
            'round_id' => (int)$attempt->category_id,
            'started_at' => (string)$attempt->started_at,
            'started_at_label' => $this->formatDate($attempt->started_at),
            'attempt_number' => (int)$attempt->attempt_number,
            'outcome_label' => $attempt->completed ? 'Đã hoàn thành' : 'Chưa hoàn thành',
            'registration_label' => $attempt->attempt_number > 1 ? 'Quay lại' : 'Lần đầu',
            'selected_attempts' => (int)$attempt->selected_attempts,
            'first_completed_score_label' => $this->firstCompletedScoreLabel($attempt),
            'first_completed_exam' => (string)($attempt->first_completed_exam ?? ''),
            'first_completed_started_at_label' => $attempt->first_completed_started_at ? $this->formatDate($attempt->first_completed_started_at) : '',
            'utm_source' => (string)$attempt->utm_source,
            'utm_medium' => (string)$attempt->utm_medium,
            'utm_campaign' => (string)$attempt->utm_campaign,
            'tracking_code' => mb_strtolower(trim((string)substr(strrchr('_' . $attempt->utm_medium, '_'), 1))),
            'device' => $this->deviceService->summary($attempt),
            'device_label' => '' !== (string)$attempt->device_type ? $this->deviceService->deviceLabel($attempt->device_type) : '',
            'os_name' => (string)$attempt->os_name,
            'browser_name' => (string)$attempt->browser_name,
        ];
    }

    /**
     * Format the persisted result of the first completed attempt in the report scope.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function firstCompletedScoreLabel(object $attempt): string
    {
        if (null === $attempt->first_completed_attempt_id) {
            return 'Chưa hoàn thành';
        }

        if (CenterExamResultConstants::GRADING_STATUS_PENDING_ESSAY === $attempt->first_completed_grading_status || null === $attempt->first_completed_score) {
            return 'Chờ chấm';
        }

        $maximum = (float)$attempt->first_completed_total_score;
        $earned = null !== $attempt->first_completed_mc_score || null !== $attempt->first_completed_essay_score
            ? (float)$attempt->first_completed_mc_score + (float)$attempt->first_completed_essay_score
            : (float)$attempt->first_completed_score * $maximum / 100;
        $format = static fn (float $points): string => rtrim(rtrim(number_format($points, 2, '.', ''), '0'), '.');

        return $maximum > 0 ? $format($earned) . ' / ' . $format($maximum) : $format((float)$attempt->first_completed_score) . '%';
    }

    /**
     * Resolve the display label of one report group.
     *
     * @param string $dimension
     * @param string $value
     *
     * @return string
     */
    private function reportGroupLabel(string $dimension, string $value): string
    {
        if (!in_array($dimension, CenterDeviceConstants::REPORT_COLUMNS, true)) {
            return '' !== $value ? $value : 'Không có UTM';
        }

        if ('' === $value) {
            return CenterDeviceConstants::UNKNOWN_LABEL;
        }

        return CenterDeviceConstants::DEVICE_TYPE === $dimension ? $this->deviceService->deviceLabel($value) : $value;
    }

    /**
     * Merge retry flags while preserving a single participant.
     *
     * @param array|null $person
     * @param array $outcome
     *
     * @return array
     */
    private function mergeReportPerson(?array $person, array $outcome): array
    {
        $person ??= ['attempts' => 0, 'completed' => false, 'passed' => false, 'pending' => false];
        $person['attempts']++;

        foreach (['completed', 'passed', 'pending'] as $flag) {
            $person[$flag] = $person[$flag] || $outcome[$flag];
        }

        return $person;
    }

    /**
     * Calculate mutually exclusive outcomes and explicit rate denominators.
     *
     * @param array $people
     *
     * @return array
     */
    private function summarizeReportPeople(array $people): array
    {
        $row = array_fill_keys(array_keys(CenterReferralConstants::REPORT_METRICS), 0);
        $row['attempts'] = 0;

        foreach ($people as $person) {
            $row['participants']++;
            $row['attempts'] += $person['attempts'];
            $row['completed'] += (int)$person['completed'];
            $row['incomplete'] += (int)!$person['completed'];
            $row['passed'] += (int)$person['passed'];
            $row['pending'] += (int)($person['completed'] && !$person['passed'] && $person['pending']);
            $row['failed'] += (int)($person['completed'] && !$person['passed'] && !$person['pending']);
        }

        $assessed = $row['passed'] + $row['failed'];
        $row['completion_rate'] = $row['participants'] > 0 ? $row['completed'] / $row['participants'] : null;
        $row['pass_rate'] = $assessed > 0 ? $row['passed'] / $assessed : null;
        $row['fail_rate'] = $assessed > 0 ? $row['failed'] / $assessed : null;
        $row['share'] = $row['participants'] > 0 ? 1 : null;

        foreach (['completion_rate', 'pass_rate', 'fail_rate', 'share'] as $rate) {
            $row[$rate . '_label'] = $this->reportPercent($row[$rate]);
        }

        return $row;
    }

    /**
     * Format rates without representing an undefined denominator as zero.
     *
     * @param float|null $rate
     *
     * @return string
     */
    private function reportPercent(?float $rate): string
    {
        return null === $rate ? '—' : number_format($rate * 100, 1, ',', '.') . '%';
    }

    /**
     * Prepare report round options with numeric identifiers preserved.
     *
     * @return array
     */
    private function reportRoundOptions(): array
    {
        $options = [];

        foreach ($this->repository->getReportRounds() as $id => $name) {
            $options[] = ['value' => (string)$id, 'label' => (string)$name];
        }

        return $options;
    }

    /**
     * Resolve the selected exam round label.
     *
     * @param array $filters
     *
     * @return string
     */
    private function reportRoundLabel(array $filters): string
    {
        return $filters['round_id'] ? (string)$this->repository->getReportRounds()[(int)$filters['round_id']] : 'Tất cả đợt thi thử';
    }

    /**
     * Prepare one lead for display.
     *
     * @param object $lead
     *
     * @return array
     */
    private function presentLead(object $lead): array
    {
        return [
            'id' => (int)$lead->id,
            'ho_ten' => (string)$lead->ho_ten,
            'email' => (string)$lead->email,
            'phone' => (string)($lead->phone ?? ''),
            'nguon' => (string)($lead->nguon ?? ''),
            'trang_thai' => (string)$lead->trang_thai,
            'status_label' => $this->statusLabel((string)$lead->trang_thai),
            'utm_source' => (string)($lead->utm_source ?? ''),
            'utm_medium' => (string)($lead->utm_medium ?? ''),
            'utm_campaign' => (string)($lead->utm_campaign ?? ''),
            'utm_landing_url' => $this->safeLandingUrl($lead->utm_landing_url ?? null),
            'created_at_label' => $this->formatDate($lead->created_at),
            'last_registered_at_label' => $this->formatDate($lead->last_registered_at ?? $lead->created_at),
            'show_first_registration' => (string)($lead->last_registered_at ?? $lead->created_at) !== (string)$lead->created_at,
            'attempt_count' => (int)($lead->attempt_count ?? 0),
            'registration_label' => (int)($lead->attempt_count ?? 0) > 1 ? 'Quay lại' : 'Lần đầu',
            'device' => $this->deviceService->summary($lead),
        ];
    }

    /**
     * Return a safe HTTP landing URL for display or export.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function safeLandingUrl(mixed $value): string
    {
        if (!is_string($value) || mb_strlen($value) > CenterReferralConstants::UTM_LANDING_URL_MAX_LENGTH) {
            return '';
        }

        $scheme = parse_url($value, PHP_URL_SCHEME);

        return in_array($scheme, ['http', 'https'], true) && false !== filter_var($value, FILTER_VALIDATE_URL)
            ? $value
            : '';
    }

    /**
     * Format a lead creation timestamp.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatDate(mixed $value): string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y H:i') : '';
    }

    /**
     * Get the display label for one lead status.
     *
     * @param string $status
     *
     * @return string
     */
    private function statusLabel(string $status): string
    {
        return match ($status) {
            'new' => 'Mới',
            'converted' => 'Đã chuyển đổi',
            default => '' !== $status ? $status : '—',
        };
    }

    /**
     * Prepare values for the shared select component.
     *
     * @param array $values
     *
     * @return array
     */
    private function selectOptions(array $values): array
    {
        $options = [];

        foreach ($values as $value => $label) {
            if (is_int($value)) {
                $value = $label;
            }

            $options[] = [
                'value' => (string)$value,
                'label' => (string)$label,
            ];
        }

        return $options;
    }

    /**
     * Prevent spreadsheet formulas in exported text cells.
     *
     * @param mixed $value
     *
     * @return mixed
     */
    private function sanitizeCsvCell(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^[\s\x{FEFF}]*[=+@-]/u', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

@php
    use App\Constants\BaoCaoConstants;
    use App\Constants\CenterExamResultConstants;

    $filterMode = $filters['filter_mode'] ?? BaoCaoConstants::DEFAULT_FILTER_MODE;
    $selectedPeriod = $filters['period'] ?? BaoCaoConstants::DEFAULT_PERIOD;
    $periodLabel = BaoCaoConstants::PERIOD_LABELS[$selectedPeriod] ?? BaoCaoConstants::PERIOD_LABELS[BaoCaoConstants::DEFAULT_PERIOD];
    $fromDisplay = !empty($filters['from']) ? \Carbon\Carbon::parse($filters['from'])->format('d/m/Y') : '';
    $toDisplay = !empty($filters['to']) ? \Carbon\Carbon::parse($filters['to'])->format('d/m/Y') : '';
    $yearOptions = range((int) date('Y'), (int) date('Y') - BaoCaoConstants::YEAR_OPTIONS_COUNT);
    $hwFrom = $filters['from'] ?? '';
    $hwTo = $filters['to'] ?? '';
    $hwQuery = http_build_query(array_filter(['from' => $hwFrom, 'to' => $hwTo]));
    $hwUrl = route('ad.center.report.homeworkResults') . ($hwQuery ? '?' . $hwQuery : '');
    $kqThiQuery = http_build_query(array_filter(['from' => $filters['from'] ?? '', 'to' => $filters['to'] ?? '', 'site_code' => $filters['site_code'] ?? '']));
    $kqThiUrl = route('ad.center.kqthi.index') . ($kqThiQuery ? '?' . $kqThiQuery : '');
    $reportGroups = [
        'Học tập' => [
            ['fa fa-calendar', 'LS học trực tuyến', 'ls-hoc-truc-tuyen'],
            ['fa fa-rss', 'TT buổi học', 'tt-buoi-hoc'],
            ['fa fa-line-chart', 'Tình trạng HV', 'tt-hoc-vien'],
            ['fa fa-trophy', 'KQ học tập', 'kq-hoc-tap'],
            ['fa fa-bar-chart', 'Tiến độ HV', 'tien-do-hv'],
            ['fa fa-clipboard', 'LS học tập', 'ls-hoc-tap'],
            ['fa fa-pencil-square-o', 'BC bài tập', 'kq-bai-tap'],
        ],
        'Giảng viên' => [
            ['fa fa-graduation-cap', 'LS dạy GV', 'ls-day-gv'],
            ['fa fa-clock-o', 'TG giảng dạy', 'tg-giang-day'],
            ['fa fa-book', 'TL theo lớp', 'tl-theo-lop'],
            ['fa fa-check-square-o', 'Chấm công GV', 'cham-cong-gv'],
            ['fa fa-money', 'Giờ giảng GV', 'gio-giang-gv'],
        ],
        'Vận hành' => [
            ['fa fa-file-text-o', 'KQ khảo sát', 'kq-khao-sat'],
            ['fa fa-user', 'Tài khoản', 'tai-khoan'],
            ['fa fa-area-chart', 'BC đăng ký', 'dang-ky'],
            ['fa fa-users', 'TT xếp lớp', 'tt-xep-lop'],
            ['fa fa-bolt', 'AI Insights', 'ai-insights'],
        ],
    ];

    $filterModeOptions = [
        ['value' => BaoCaoConstants::FILTER_MODE_RANGE, 'label' => 'Khoảng ngày', 'title' => 'Khoảng ngày', 'attributes' => []],
        ['value' => BaoCaoConstants::FILTER_MODE_MONTH, 'label' => 'Theo tháng', 'title' => 'Theo tháng', 'attributes' => []],
        ['value' => BaoCaoConstants::FILTER_MODE_YEAR, 'label' => 'Theo năm', 'title' => 'Theo năm', 'attributes' => []],
    ];

    $periodOptions = [
        ['value' => BaoCaoConstants::PERIOD_DAY, 'label' => 'Ngày', 'title' => 'Ngày', 'attributes' => []],
        ['value' => BaoCaoConstants::PERIOD_WEEK, 'label' => 'Tuần', 'title' => 'Tuần', 'attributes' => []],
        ['value' => BaoCaoConstants::PERIOD_MONTH, 'label' => 'Tháng', 'title' => 'Tháng', 'attributes' => []],
        ['value' => BaoCaoConstants::PERIOD_YEAR, 'label' => 'Năm', 'title' => 'Năm', 'attributes' => []],
    ];

    $yearSelectOptions = array_map(fn($y) => [
        'value' => (string)$y,
        'label' => 'Năm ' . $y,
        'title' => 'Năm ' . $y,
        'attributes' => []
    ], $yearOptions);

    $currentYear = (int) date('Y');
    $monthSelectOptions = [];
    for ($y = $currentYear; $y >= $currentYear - BaoCaoConstants::YEAR_OPTIONS_COUNT; $y--) {
        for ($m = 12; $m >= 1; $m--) {
            $val = sprintf('%04d-%02d', $y, $m);
            $label = sprintf('Tháng %02d/%04d', $m, $y);
            $monthSelectOptions[] = [
                'value' => $val,
                'label' => $label,
                'title' => $label,
                'attributes' => [],
            ];
        }
    }

    $dashboardStatCards = [
        [
            'count' => $data['students'] ?? 0,
            'label' => 'Học viên trong kỳ',
            'icon' => 'fa-graduation-cap',
            'type' => 'info',
        ],
        [
            'count' => $data['sessions'] ?? 0,
            'label' => 'Buổi học trong kỳ',
            'icon' => 'fa-calendar-check-o',
            'type' => 'success',
        ],
        [
            'count' => ($data['attendance_rate'] ?? 0) . '%',
            'label' => 'Tỷ lệ điểm danh',
            'icon' => 'fa-check-square-o',
            'type' => 'purple',
        ],
    ];
@endphp

<div class="col-md-12">
<div class="rpt-dash">
    <x-center.page-header
        title="Dashboard tổng quan"
        description="Chỉ số vận hành trung tâm theo kỳ đang chọn"
        icon="fa-bar-chart"
    />

    <x-center.stat-cards :items="$dashboardStatCards" />

    @if(!empty($filters['error']))
        <div class="rpt-dash-error"><i class="fa fa-exclamation-circle"></i> {{ $filters['error'] }}</div>
    @endif

    <x-center.filter-bar
        action="{{ route('ad.center.report.dashboard') }}"
        id="frmDashboard"
        title="Bộ lọc"
        :collapsible="true"
        search-name=""
        reset-url="{{ route('ad.center.report.dashboard') }}"
    >
        <x-slot name="fields">
            <x-center.form-select
                id="filterModeSelect"
                name="filter_mode"
                :options="$filterModeOptions"
                :selected="$filterMode"
                :show-placeholder="false"
                label="Chế độ lọc"
            />

            <div id="panelFromDate" data-filter-panel="{{ BaoCaoConstants::FILTER_MODE_RANGE }}" style="display: {{ $filterMode === BaoCaoConstants::FILTER_MODE_RANGE ? 'block' : 'none' }};">
                <label class="center-filter-label" for="fromDateInput">Từ ngày</label>
                <x-center.form-date id="fromDateInput" name="from" :value="$filters['from'] ?? ''" :disabled="$filterMode !== BaoCaoConstants::FILTER_MODE_RANGE" />
            </div>

            <div id="panelToDate" data-filter-panel="{{ BaoCaoConstants::FILTER_MODE_RANGE }}" style="display: {{ $filterMode === BaoCaoConstants::FILTER_MODE_RANGE ? 'block' : 'none' }};">
                <label class="center-filter-label" for="toDateInput">Đến ngày</label>
                <x-center.form-date id="toDateInput" name="to" :value="$filters['to'] ?? ''" :disabled="$filterMode !== BaoCaoConstants::FILTER_MODE_RANGE" />
            </div>

            <div id="panelMonth" data-filter-panel="{{ BaoCaoConstants::FILTER_MODE_MONTH }}" style="display: {{ $filterMode === BaoCaoConstants::FILTER_MODE_MONTH ? 'block' : 'none' }};">
                <x-center.form-select
                    id="monthSelect"
                    name="month"
                    :options="$monthSelectOptions"
                    :selected="$filters['month'] ?? date('Y-m')"
                    :disabled="$filterMode !== BaoCaoConstants::FILTER_MODE_MONTH"
                    :show-placeholder="false"
                    label="Chọn tháng"
                />
            </div>

            <div id="panelYear" data-filter-panel="{{ BaoCaoConstants::FILTER_MODE_YEAR }}" style="display: {{ $filterMode === BaoCaoConstants::FILTER_MODE_YEAR ? 'block' : 'none' }};">
                <x-center.form-select
                    id="yearSelect"
                    name="year"
                    :options="$yearSelectOptions"
                    :selected="(string)($filters['year'] ?? date('Y'))"
                    :disabled="$filterMode !== BaoCaoConstants::FILTER_MODE_YEAR"
                    :show-placeholder="false"
                    label="Chọn năm"
                />
            </div>

            <x-center.form-select
                id="periodSelect"
                name="period"
                :options="$periodOptions"
                :selected="$selectedPeriod"
                :show-placeholder="false"
                label="Nhóm biểu đồ"
            />
            <x-center.form-select
                id="mockExamSiteFilter"
                name="site_code"
                label="Site (thi thử)"
                placeholder="Tất cả site"
                :options="CenterExamResultConstants::SITE_FILTER_OPTIONS"
                :selected="$filters['site_code'] ?? ''"
            />
        </x-slot>
    </x-center.filter-bar>


    <div class="rpt-dash-grid">
        @if(!empty($data['revenue']['enabled']))
        <div class="rpt-dash-card">
            <div class="rpt-dash-card-head">
                <h5>{{ $data['revenue']['title'] }}</h5>
                <span class="rpt-dash-note"><i class="fa fa-info-circle"></i> {{ $data['revenue']['scope_note'] }}</span>
            </div>
            <div class="rpt-dash-metrics rpt-dash-metrics--revenue">
                <div class="rpt-dash-metric">
                    <div class="rpt-dash-metric-val">{{ $data['revenue']['total_amount_label'] }}</div>
                    <div class="rpt-dash-metric-lbl">{{ $data['revenue']['total_label'] }}</div>
                    <div class="rpt-dash-metric-hint">{{ $data['revenue']['total_orders_meta'] }}</div>
                </div>
                @foreach($data['revenue']['boxes'] as $box)
                    <div class="rpt-dash-metric">
                        <div class="rpt-dash-metric-val">{{ $box['amount_label'] }}</div>
                        <div class="rpt-dash-metric-lbl">{{ $box['label'] }}</div>
                        <div class="rpt-dash-metric-hint">{{ $box['orders_meta'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="rpt-dash-card">
            <div class="rpt-dash-card-head">
                <h5>Giảng viên</h5>
                <span class="rpt-dash-note"><i class="fa fa-info-circle"></i> Phản ánh trạng thái hiện tại, không phụ thuộc bộ lọc ngày</span>
            </div>
            <div class="rpt-dash-metrics">
                <a class="rpt-dash-metric" href="{{ route('ad.center.teacher.index') }}">
                    <div class="rpt-dash-metric-val">{{ $data['teachers'] }}</div>
                    <div class="rpt-dash-metric-lbl">{{ $data['teacher_total_label'] ?? 'Tổng GV' }}</div>
                </a>
                <a class="rpt-dash-metric" href="{{ route('ad.center.teacher.index') }}?status=1">
                    <div class="rpt-dash-metric-val">{{ $data['teacher_stats']['active'] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">{{ $data['teacher_status_labels']['active'] ?? 'Hoạt động' }}</div>
                </a>
                <a class="rpt-dash-metric" href="{{ route('ad.center.teacher.index') }}?status=0">
                    <div class="rpt-dash-metric-val">{{ $data['teacher_stats']['inactive'] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">{{ $data['teacher_status_labels']['inactive'] ?? 'Vô hiệu hóa' }}</div>
                </a>
                <a class="rpt-dash-metric" href="{{ route('ad.center.teacher.index') }}?status=0">
                    <div class="rpt-dash-metric-val">{{ $data['teacher_stats']['pending'] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">{{ $data['teacher_status_labels']['pending'] ?? 'Chờ vào hệ thống' }}</div>
                </a>
            </div>
        </div>
    </div>

    <div class="rpt-dash-grid">
        <div class="rpt-dash-card">
            <div class="rpt-dash-card-head">
                <h5>Bài tập về nhà</h5>
                <a class="rpt-dash-link" href="{{ $hwUrl }}"><i class="fa fa-list"></i> Xem danh sách</a>
            </div>
            <div class="rpt-dash-metrics">
                <a class="rpt-dash-metric" href="{{ $hwUrl }}" title="Số lần bài tập được giao trong kỳ đang lọc">
                    <div class="rpt-dash-metric-val">{{ $data['homework_overview'][BaoCaoConstants::DASHBOARD_HOMEWORK_ASSIGNED_COUNT] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">Lượt bài tập đã giao</div>
                    <div class="rpt-dash-metric-hint">Mỗi lớp giao = 1 lượt</div>
                </a>
                <a class="rpt-dash-metric" href="{{ $hwUrl }}" title="Số học viên unique đã nộp ít nhất 1 bài / tổng HV được giao trong kỳ">
                    <div class="rpt-dash-metric-val">
                        {{ $data['homework_overview'][BaoCaoConstants::DASHBOARD_HOMEWORK_DONE_STUDENTS_COUNT] ?? 0 }}
                        <span style="font-size:14px;color:#94a3b8;font-weight:600">/</span>
                        {{ $data['homework_overview'][BaoCaoConstants::DASHBOARD_HOMEWORK_ASSIGNED_STUDENTS_COUNT] ?? 0 }}
                    </div>
                    <div class="rpt-dash-metric-lbl">HV đã nộp / HV được giao</div>
                    <div class="rpt-dash-metric-hint">Mỗi học viên tính 1 lần</div>
                </a>
                <a class="rpt-dash-metric" href="{{ $hwUrl }}" title="Tổng số lần nộp bài của tất cả học viên trong kỳ">
                    <div class="rpt-dash-metric-val">{{ $data['homework_overview'][BaoCaoConstants::DASHBOARD_HOMEWORK_SUBMISSIONS_COUNT] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">Lượt nộp bài</div>
                    <div class="rpt-dash-metric-hint">Kể cả nộp lại</div>
                </a>
            </div>
        </div>

        <div class="rpt-dash-card">
            <div class="rpt-dash-card-head">
                <h5>{{ $data['program_breakdown']['total_label'] }}</h5>
                <span class="rpt-dash-note"><i class="fa fa-info-circle"></i> {{ $data['program_breakdown']['scope_note'] }}</span>
            </div>
            <div class="rpt-dash-metrics">
                <a class="rpt-dash-metric" href="{{ $data['program_breakdown']['index_url'] }}">
                    <div class="rpt-dash-metric-val">{{ $data['program_breakdown']['total'] }}</div>
                    <div class="rpt-dash-metric-lbl">{{ $data['program_breakdown']['total_label'] }}</div>
                </a>
                @foreach($data['program_breakdown']['boxes'] as $box)
                    <a class="rpt-dash-metric" href="{{ $box['url'] }}">
                        <div class="rpt-dash-metric-val">{{ $box['count'] }}</div>
                        <div class="rpt-dash-metric-lbl">{{ $box['label'] }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="rpt-dash-grid">
        <div class="rpt-dash-card">
            <div class="rpt-dash-card-head">
                <h5>Thi thử JLPT &amp; JFT</h5>
                <a class="rpt-dash-link" href="{{ $kqThiUrl }}"><i class="fa fa-list"></i> Kết quả học viên</a>
                <a class="rpt-dash-link" href="{{ route('ad.center.kqthithu.index') }}"><i class="fa fa-list"></i> Kết quả khách vãng lai</a>
            </div>
            <div class="rpt-dash-metrics" style="margin-bottom:10px">
                <a class="rpt-dash-metric" href="{{ $kqThiUrl }}" title="Số người dùng unique đã tạo lượt thi trong kỳ">
                    <div class="rpt-dash-metric-val">{{ $data['mock_exam_overview'][BaoCaoConstants::DASHBOARD_MOCK_EXAM_PARTICIPANTS_COUNT] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">Người tham gia</div>
                    <div class="rpt-dash-metric-hint">HV tham gia, kể cả chưa nộp</div>
                </a>
                <a class="rpt-dash-metric" href="{{ $kqThiUrl }}" title="Tổng số lần nộp bài thi đã nộp hoặc đã chấm">
                    <div class="rpt-dash-metric-val">{{ $data['mock_exam_overview'][BaoCaoConstants::DASHBOARD_MOCK_EXAM_SUBMISSIONS_COUNT] ?? 0 }}</div>
                    <div class="rpt-dash-metric-lbl">Lượt nộp bài thi</div>
                    <div class="rpt-dash-metric-hint">Đã nộp + đã chấm</div>
                </a>
            </div>
            <div class="rpt-dash-metrics">
                @foreach(BaoCaoConstants::MOCK_EXAM_LEVEL_CODES as $levelCode)
                    @php
                        $levelCount = $data['mock_exam_overview'][BaoCaoConstants::DASHBOARD_MOCK_EXAM_LEVEL_COUNTS][$levelCode] ?? 0;
                        $levelUrl = $kqThiUrl . ($kqThiQuery ? '&' : '?') . 'level_code=' . urlencode($levelCode);
                        $levelLabel = BaoCaoConstants::JFT_LEVEL_CODE === $levelCode ? $levelCode : 'JLPT ' . $levelCode;
                    @endphp
                    <a class="rpt-dash-metric" href="{{ $levelUrl }}" title="Xem lượt nộp bài thi {{ $levelLabel }}">
                        <div class="rpt-dash-metric-val">{{ $levelCount }}</div>
                        <div class="rpt-dash-metric-lbl">{{ $levelLabel }}</div>
                    </a>
                @endforeach
            </div>
</div>

        <div class="rpt-dash-card">
            <div class="rpt-dash-card-head">
                <h5>{{ $data['class_breakdown']['total_label'] }}</h5>
                <span class="rpt-dash-note"><i class="fa fa-info-circle"></i> {{ $data['class_breakdown']['scope_note'] }}</span>
            </div>
            <div class="rpt-dash-class-card">
                <a class="rpt-dash-class-summary" href="{{ $data['class_breakdown']['index_url'] }}" style="text-decoration:none">
                    <div class="rpt-dash-class-total-val">{{ $data['class_breakdown']['total'] }}</div>
                    <div class="rpt-dash-class-total-lbl">{{ $data['class_breakdown']['total_label'] }}</div>
                </a>
                <div class="rpt-dash-class-matrix">
                    <div class="rpt-dash-class-matrix-head">
                        <span class="col-name">Phân loại</span>
                        <span class="col-val">{{ $data['class_breakdown']['one_on_one_label'] }}</span>
                        <span class="col-val">{{ $data['class_breakdown']['group_label'] }}</span>
                        <span class="col-total">Tổng</span>
                    </div>
                    @foreach($data['class_breakdown']['lines'] as $line)
                        <div class="rpt-dash-class-matrix-row">
                            <span class="col-name"><i class="fa fa-book"></i> {{ $line['label'] }}</span>
                            <span class="col-val">{{ $line['one_on_one'] }}</span>
                            <span class="col-val">{{ $line['group'] }}</span>
                            <span class="col-total">{{ $line['total'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
</div>

<div class="rpt-chart-box">
    <div class="rpt-chart-grid">
        <div class="rpt-chart-item">
            <h5 style="margin:0 0 16px;font-weight:700;font-size:15px;color:#1e293b"><i class="fa fa-line-chart" style="color:var(--primary-color,#1E3A8A);margin-right:8px"></i> Xu hướng đăng ký ({{ $fromDisplay }} - {{ $toDisplay }}, theo {{ $periodLabel }})</h5>
            @if(!empty($data['enrollment_trend']) && count($data['enrollment_trend']) > 0)
                <div class="rpt-chart-canvas-wrap">
                    <canvas id="enrollChart"></canvas>
                </div>
            @else
                <div class="rpt-empty" style="padding:60px 20px;">
                    <i class="fa fa-line-chart"></i>
                    Chưa có dữ liệu đăng ký mới trong kỳ lọc này
                </div>
            @endif
        </div>
        <div class="rpt-chart-item">
            <h5 style="margin:0 0 16px;font-weight:700;font-size:15px;color:#1e293b"><i class="fa fa-university" style="color:var(--primary-color,#1E3A8A);margin-right:8px"></i> Top lớp theo số HV ({{ $fromDisplay }} - {{ $toDisplay }})</h5>
            @if(!empty($data['class_enrollment']) && count($data['class_enrollment']) > 0)
                <div class="rpt-chart-canvas-wrap">
                    <canvas id="classChart"></canvas>
                </div>
            @else
                <div class="rpt-empty" style="padding:60px 20px;">
                    <i class="fa fa-pie-chart"></i>
                    Chưa có dữ liệu lớp học trong kỳ lọc này
                </div>
            @endif
        </div>
    </div>
</div>

    <div class="rpt-dash-card">
        <div class="rpt-dash-card-head">
            <h5>Báo cáo chi tiết</h5>
        </div>
        @foreach($reportGroups as $groupTitle => $links)
            <div style="margin-bottom:12px">
                <div class="rpt-dash-section-title" style="margin-bottom:8px">{{ $groupTitle }}</div>
                <div class="rpt-dash-links">
                    @foreach($links as $link)
                        <a class="rpt-dash-chip" href="/admincp/center/bao-cao/{{ $link[2] }}"><i class="{{ $link[0] }} rpt-dash-chip-icon"></i> {{ $link[1] }}</a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
function syncDashboardFilterMode() {
    const modeSelect = document.getElementById('filterModeSelect') || document.querySelector('select[name="filter_mode"]');
    const activeMode = modeSelect ? modeSelect.value : 'range';

    document.querySelectorAll('[data-filter-panel]').forEach((panel) => {
        const isActive = panel.getAttribute('data-filter-panel') === activeMode;
        panel.style.display = isActive ? 'block' : 'none';

        panel.querySelectorAll('input, select').forEach((field) => {
            field.disabled = !isActive;
        });
    });
}

function renderDashboardCharts() {
    if (typeof Chart === 'undefined') {
        return;
    }

    const enrollEl = document.getElementById('enrollChart');
    if (enrollEl) {
        const existingEnrollChart = Chart.getChart(enrollEl);
        if (existingEnrollChart) {
            existingEnrollChart.destroy();
        }

        const enrollmentTrend = @json($data['enrollment_trend']);
        if (Array.isArray(enrollmentTrend) && enrollmentTrend.length > 0) {
            new Chart(enrollEl, {
                type: 'line',
                data: {
                    labels: enrollmentTrend.map((item) => item.period_label || item.period_key),
                    datasets: [{
                        label: 'Đăng ký mới',
                        data: enrollmentTrend.map((item) => item.cnt),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,.12)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#6366f1',
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { font: { size: 11 } } },
                        x: { ticks: { font: { size: 11 } } },
                    },
                },
            });
        }
    }

    const classEl = document.getElementById('classChart');
    if (classEl) {
        const existingClassChart = Chart.getChart(classEl);
        if (existingClassChart) {
            existingClassChart.destroy();
        }

        const classEnrollment = @json($data['class_enrollment']);
        if (Array.isArray(classEnrollment) && classEnrollment.length > 0) {
            const chartColors = ['#6366f1', '#8b5cf6', '#a78bfa', '#c4b5fd', '#059669', '#0ea5e9', '#f59e0b', '#dc2626', '#ec4899', '#14b8a6'];
            new Chart(classEl, {
                type: 'doughnut',
                data: {
                    labels: classEnrollment.map((item) => (item.ten_lop ? item.ten_lop.substring(0, 20) : '')),
                    datasets: [{
                        data: classEnrollment.map((item) => item.so_hv),
                        backgroundColor: chartColors,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '55%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 11 },
                                boxWidth: 14,
                                padding: 12,
                            },
                        },
                    },
                },
            });
        }
    }
}

function bindDashboardPage() {
    syncDashboardFilterMode();

    const modeSelect = document.getElementById('filterModeSelect');
    if (modeSelect) {
        modeSelect.addEventListener('change', syncDashboardFilterMode);
    }

    const dashboardRoot = document.querySelector('.col-md-12');
    const dashboardForm = document.getElementById('frmDashboard');

    if (dashboardForm && !dashboardForm.dataset.ajaxBound) {
        dashboardForm.dataset.ajaxBound = '1';
        dashboardForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const params = new URLSearchParams(new FormData(dashboardForm));
            loadDashboardAjax(`${dashboardForm.action}?${params.toString()}`);
        });
    }

    function executeInlineScripts(container) {
        container.querySelectorAll('script').forEach((script) => {
            if (!script.textContent) {
                return;
            }

            try {
                new Function(script.textContent)();
            } catch (error) {
                console.error(error);
            }
        });
    }

    function loadDashboardAjax(url) {
        if (!dashboardRoot || !window.fetch || !window.DOMParser) {
            window.location.href = url;
            return;
        }

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .then((response) => response.text())
            .then((html) => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newRoot = doc.querySelector('.col-md-12');

                if (!newRoot) {
                    window.location.href = url;
                    return;
                }

                dashboardRoot.innerHTML = newRoot.innerHTML;
                history.replaceState({}, '', url);

                if (window.CenterFormSelect && window.CenterFormSelect.initialize) {
                    window.CenterFormSelect.initialize(dashboardRoot);
                }
                if (window.CenterFormDate && window.CenterFormDate.initialize) {
                    window.CenterFormDate.initialize(dashboardRoot);
                }

                executeInlineScripts(dashboardRoot);
            })
            .catch(() => {
                window.location.href = url;
            });
    }

    window.loadDashboardAjax = loadDashboardAjax;
    renderDashboardCharts();
}

function bootDashboardPage() {
    bindDashboardPage();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootDashboardPage);
} else {
    bootDashboardPage();
}
</script>
@stop

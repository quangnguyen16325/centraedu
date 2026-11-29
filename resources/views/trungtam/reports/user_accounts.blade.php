@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Tài khoản người dùng')
@section('content')
@php
    use App\Constants\BaoCaoConstants;
@endphp
@include('trungtam.reports._layout')

<style>
    .user-accounts-page {
        font-family: Inter, system-ui, -apple-system, sans-serif;
        display: flex;
        flex-direction: column;
        gap: 0;
        width: 100%;
        box-sizing: border-box;
    }

    .user-accounts-page .center-filter-fields > .ua-filter-field {
        flex: 1 1 180px !important;
        min-width: 150px !important;
        max-width: 240px !important;
    }

    .user-accounts-chart-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        margin-bottom: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .user-accounts-chart-title {
        margin: 0 0 16px;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-accounts-chart-title i {
        color: var(--primary-color, #1E3A8A);
    }

    .user-accounts-chart-wrapper {
        position: relative;
        height: 280px;
        width: 100%;
    }

    .user-accounts-table-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        margin-bottom: 18px;
    }

    .user-accounts-table-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        gap: 12px;
        flex-wrap: wrap;
    }

    .user-accounts-table-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .user-accounts-table-meta {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
        display: block;
    }

    .user-accounts-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .user-accounts-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 650px;
    }

    .user-accounts-table thead th {
        background: #f8fafc;
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .user-accounts-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .user-accounts-table tbody tr:hover td {
        background: #f8fafc;
    }

    .user-accounts-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ua-num-total {
        font-weight: 800;
        color: #6366f1;
    }

    .ua-num-new {
        font-weight: 700;
        color: #059669;
    }

    .ua-num-deleted {
        font-weight: 700;
        color: #dc2626;
    }

    .user-accounts-breakdown {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: -10px 0 16px;
    }

    .user-accounts-breakdown-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #ffffff;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .user-accounts-breakdown-item strong {
        color: #0f172a;
        font-size: 12px;
    }

    .ua-error-banner {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 600;
        display: none !important;
        align-items: center;
        justify-content: space-between;
    }

    .ua-error-banner:not([hidden]) {
        display: flex !important;
    }

    .ua-error-banner[hidden] {
        display: none !important;
    }

    @media (max-width: 991.98px) {
        .user-accounts-chart-card,
        .user-accounts-table-panel {
            padding: 16px 18px;
            border-radius: 14px;
        }

        .user-accounts-chart-wrapper {
            height: 280px;
        }
    }

    @media (max-width: 767.98px) {
        .user-accounts-page .center-filter-fields > .ua-filter-field {
            max-width: 100% !important;
            width: 100% !important;
        }

        .user-accounts-chart-card,
        .user-accounts-table-panel {
            padding: 14px 14px;
            border-radius: 12px;
        }

        .user-accounts-chart-wrapper {
            height: 240px;
        }

        .user-accounts-table {
            font-size: 12px;
        }

        .user-accounts-table thead th,
        .user-accounts-table tbody td {
            padding: 10px 12px;
        }
    }
</style>

<div class="col-md-12 user-accounts-page" id="userAccountsReport" aria-live="polite">
    <!-- Page Header Component -->
    <x-center.page-header
        :title="$labels['title'] ?? 'Tài khoản người dùng'"
        :description="$labels['subtitle'] ?? 'Báo cáo các chỉ số người dùng theo từng thời điểm'"
        icon="fa-users"
    >
        <x-slot name="actions">
            <button type="button" id="userAccountsExportBtn" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>{{ BaoCaoConstants::USER_ACCOUNTS_EXPORT_LABEL }}</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <!-- Stat Cards Component -->
    <div id="kpi-container">
        <x-center.stat-cards :items="[
            [
                'label' => $labels['total'] ?? 'Tổng tài khoản',
                'count' => $summary['total'] ?? 0,
                'icon' => 'fa-users',
                'type' => 'primary',
            ],
            [
                'label' => $labels['active'] ?? 'Đang hoạt động',
                'count' => $summary['total_active'] ?? 0,
                'icon' => 'fa-user-circle',
                'type' => 'info',
            ],
            [
                'label' => $labels['new'] ?? 'Tài khoản mới trong kỳ lọc',
                'count' => $summary['total_new'] ?? 0,
                'icon' => 'fa-user-plus',
                'type' => 'success',
            ],
            [
                'label' => $labels['inactive'] ?? 'Chưa kích hoạt / vô hiệu',
                'count' => $summary['total_inactive'] ?? 0,
                'icon' => 'fa-user-times',
                'type' => 'warning',
            ]
        ]" />

        <div class="user-accounts-breakdown" aria-label="Phân loại tài khoản">
            <span class="user-accounts-breakdown-item"><i class="fa fa-graduation-cap"></i> Học viên <strong>{{ number_format($summary['total_students'] ?? 0) }}</strong></span>
            <span class="user-accounts-breakdown-item"><i class="fa fa-user"></i> Giảng viên <strong>{{ number_format($summary['total_teachers'] ?? 0) }}</strong></span>
        </div>
    </div>

    <!-- Filter Bar Component -->
    <x-center.filter-bar
        id="frmUserAccounts"
        :action="route('ad.center.report.userAccounts')"
        method="GET"
        title="Bộ lọc báo cáo"
        search-name=""
        :search-value="''"
        search-placeholder=""
        :reset-url="route('ad.center.report.userAccounts')"
    >
        <x-slot:fields>
            <div class="ua-filter-field">
                <label class="center-filter-label" for="filter_from">Từ ngày</label>
                <x-center.form-date id="filter_from" name="from" :value="$filters['from'] ?? ''" />
            </div>

            <div class="ua-filter-field">
                <label class="center-filter-label" for="filter_to">Đến ngày</label>
                <x-center.form-date id="filter_to" name="to" :value="$filters['to'] ?? ''" />
            </div>

            <div class="ua-filter-field">
                <x-center.form-select
                    id="filter_period"
                    name="period"
                    :options="$periodOptions"
                    :selected="$filters['period'] ?? 'month'"
                    :show-placeholder="false"
                    label="Nhóm theo"
                />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <!-- Error Banner (Hidden by default) -->
    <div class="ua-error-banner" id="userAccountsError" style="display: none !important;" hidden>
        <div>
            <i class="fa fa-exclamation-triangle mr-2"></i>
            <span class="error-message">{{ $uiMessages['error'] ?? 'Không thể tải dữ liệu thống kê tài khoản. Vui lòng thử lại.' }}</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger" id="btnRetry" style="border-radius: 8px;">
            <i class="fa fa-refresh mr-1"></i> Thử lại
        </button>
    </div>

    <!-- Chart Panel -->
    <div class="user-accounts-chart-card">
        <h5 class="user-accounts-chart-title">
            <i class="fa fa-line-chart"></i>
            <span>{{ $labels['chart_title'] ?? 'Biểu đồ quy mô tổng tài khoản' }}</span>
        </h5>
        <div class="user-accounts-chart-wrapper">
            <canvas id="userChart"></canvas>
        </div>
    </div>

    <!-- Table Panel -->
    <div class="user-accounts-table-panel" id="table-container-section">
        <div class="user-accounts-table-head">
            <div>
                <h5 class="user-accounts-table-title">{{ $labels['table_title'] ?? 'Chi tiết biến động số lượng tài khoản theo kỳ' }}</h5>
                <span class="user-accounts-table-meta">Thống kê số lượng đăng ký mới và tổng quy mô theo từng mốc thời gian</span>
            </div>
        </div>

        @if($tableData->isEmpty())
            <x-center.empty-state
                icon="fa-inbox"
                :title="$uiMessages['empty'] ?? 'Chưa có dữ liệu người dùng trong khoảng thời gian này'"
                description="Thử thay đổi điều kiện lọc hoặc khoảng thời gian để xem kết quả."
            />
        @else
            <div class="user-accounts-table-wrap">
                <table class="user-accounts-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 70px;">STT</th>
                            <th>Mốc thời gian</th>
                            <th class="text-center">Tổng tài khoản</th>
                            <th class="text-center">Tài khoản đăng ký mới</th>
                            <th class="text-center">Chưa kích hoạt / vô hiệu hiện tại</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        @foreach($tableData as $i => $row)
                            <tr>
                                <td class="text-center font-weight-bold text-muted">
                                    {{ ($tableData->currentPage() - 1) * $tableData->perPage() + $i + 1 }}
                                </td>
                                <td>
                                    <strong>
                                        @if(($filters['period'] ?? 'month') == 'month')
                                            Tháng {{ date('m/Y', strtotime($row->period_label . '-01')) }}
                                        @elseif(($filters['period'] ?? 'month') == 'day')
                                            {{ date('d/m/Y', strtotime($row->period_label)) }}
                                        @elseif(($filters['period'] ?? 'month') == 'year')
                                            Năm {{ $row->period_label }}
                                        @else
                                            Tuần {{ substr($row->period_label, -2) }} / {{ substr($row->period_label, 0, 4) }}
                                        @endif
                                    </strong>
                                </td>
                                <td class="text-center ua-num-total">
                                    {{ number_format($row->cumulative_total) }}
                                </td>
                                <td class="text-center ua-num-new">
                                    +{{ number_format($row->new_count) }}
                                </td>
                                <td class="text-center {{ $row->inactive_count > 0 ? 'ua-num-deleted' : 'text-muted' }}">
                                    {{ number_format($row->inactive_count) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if($tableData->hasPages() || $tableData->total() > 0)
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2" id="pagination-footer">
                    <div class="text-muted font-size-12" style="font-size: 12px; color: #64748b; font-weight: 600;">
                        Hiển thị {{ $tableData->firstItem() ?? 0 }} đến {{ $tableData->lastItem() ?? 0 }} của {{ $tableData->total() }} mốc thời gian
                    </div>
                    <div class="pagination-links">
                        {!! $tableData->appends($filters)->links() !!}
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script id="chart-init-data" type="application/json">
{!! json_encode($chartData ?? ['labels' => [], 'data' => []]) !!}
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let myChart = null;
    let activeRequest = null;
    let isReady = false;
    const reportContainer = document.getElementById('userAccountsReport');
    const form = document.getElementById('frmUserAccounts');
    const errorBanner = document.getElementById('userAccountsError');
    const btnRetry = document.getElementById('btnRetry');
    const exportButton = document.getElementById('userAccountsExportBtn');

    if (errorBanner) {
        errorBanner.hidden = true;
        errorBanner.style.setProperty('display', 'none', 'important');
    }

    function formatChartLabels(labels) {
        const period = form?.elements.period?.value || 'month';

        return (labels || []).map(function(label) {
            if (period === 'month') {
                const parts = label.split('-');
                return parts.length === 2 ? `${parts[1]}/${parts[0]}` : label;
            }

            if (period === 'week') {
                return label.replace('-W', ' / ');
            }

            if (period === 'day') {
                const parts = label.split('-');
                return parts.length === 3 ? `${parts[2]}/${parts[1]}` : label;
            }

            return label;
        });
    }

    function initOrUpdateChart(labels, data, newData) {
        const canvas = document.getElementById('userChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const displayLabels = formatChartLabels(labels);

        let gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(30, 58, 138, 0.22)');
        gradient.addColorStop(1, 'rgba(30, 58, 138, 0.0)');

        if (myChart) {
            myChart.data.labels = displayLabels;
            myChart.data.datasets[0].data = data || [];
            myChart.data.datasets[1].data = newData || [];
            myChart.update();
        } else {
            myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: displayLabels,
                    datasets: [{
                        type: 'line',
                        label: 'Tổng tài khoản',
                        data: data || [],
                        borderColor: '#1E3A8A',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#1E3A8A',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.3,
                        yAxisID: 'y'
                    }, {
                        type: 'bar',
                        label: 'Tài khoản mới',
                        data: newData || [],
                        backgroundColor: 'rgba(16, 185, 129, 0.24)',
                        borderColor: '#10b981',
                        borderWidth: 1,
                        borderRadius: 5,
                        maxBarThickness: 24,
                        yAxisID: 'yNew'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 14, weight: 'bold' },
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y.toLocaleString('vi-VN');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#64748b',
                                font: { size: 12 }
                            },
                            grid: {
                                color: '#f1f5f9',
                                drawBorder: false
                            }
                        },
                        yNew: {
                            beginAtZero: true,
                            position: 'right',
                            ticks: {
                                precision: 0,
                                color: '#059669',
                                font: { size: 11 }
                            },
                            grid: { display: false }
                        },
                        x: {
                            ticks: {
                                color: '#64748b',
                                font: { size: 12 }
                            },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    }

    function syncFiltersFromDocument(doc) {
        const responseForm = doc.getElementById('frmUserAccounts');

        if (!form || !responseForm) {
            return;
        }

        ['from', 'to', 'period'].forEach(function(name) {
            const currentField = form.elements[name];
            const responseField = responseForm.elements[name];

            if (!currentField || !responseField) {
                return;
            }

            currentField.value = responseField.value;
            window.CenterFormSelect?.sync(currentField);
            window.CenterFormDate?.sync(currentField);
        });
    }

    const initChartDataElement = document.getElementById('chart-init-data');
    if (initChartDataElement) {
        try {
            const initData = JSON.parse(initChartDataElement.textContent);
            initOrUpdateChart(initData.labels || [], initData.data || [], initData.new_data || []);
        } catch (e) {
            console.error('Error parsing chart data:', e);
        }
    }

    async function loadData(targetUrl, historyMode = 'push') {
        if (activeRequest) {
            activeRequest.abort();
        }
        activeRequest = new AbortController();

        if (errorBanner) {
            errorBanner.hidden = true;
            errorBanner.style.setProperty('display', 'none', 'important');
        }

        if (reportContainer) reportContainer.style.opacity = '0.55';

        try {
            const response = await fetch(targetUrl, {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: activeRequest.signal
            });

            if (!response.ok) {
                throw new Error('{{ $uiMessages["error"] ?? "Không thể tải dữ liệu thống kê tài khoản." }}');
            }

            const htmlText = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlText, "text/html");
            syncFiltersFromDocument(doc);

            const newKpis = doc.getElementById('kpi-container');
            if (newKpis) {
                document.getElementById('kpi-container').innerHTML = newKpis.innerHTML;
            }

            const newTablePanel = doc.getElementById('table-container-section');
            if (newTablePanel) {
                document.getElementById('table-container-section').innerHTML = newTablePanel.innerHTML;
            }

            const newChartScript = doc.getElementById('chart-init-data');
            if (newChartScript) {
                const newChartData = JSON.parse(newChartScript.textContent);
                initOrUpdateChart(newChartData.labels || [], newChartData.data || [], newChartData.new_data || []);
            }

            if ('push' === historyMode) window.history.pushState({}, '', targetUrl);
            if ('replace' === historyMode) window.history.replaceState({}, '', targetUrl);

            bindPaginationLinks();
        } catch (error) {
            if (error.name !== 'AbortError') {
                if (errorBanner) {
                    const msgEl = errorBanner.querySelector('.error-message');
                    if (msgEl) msgEl.textContent = error.message || '{{ $uiMessages["error"] ?? "Không thể tải dữ liệu thống kê tài khoản." }}';
                    errorBanner.hidden = false;
                    errorBanner.style.setProperty('display', 'flex', 'important');
                }
            }
        } finally {
            if (reportContainer) reportContainer.style.opacity = '1';
        }
    }

    function buildUrlFromForm() {
        const formData = new FormData(form);
        const searchParams = new URLSearchParams();
        for (const [key, value] of formData.entries()) {
            if (value) searchParams.append(key, value);
        }
        return form.action + '?' + searchParams.toString();
    }

    setTimeout(function() {
        isReady = true;
    }, 400);

    if (form) {
        form.addEventListener('change', function(e) {
            if (!isReady) return;
            if (e.target.name === 'from' || e.target.name === 'to' || e.target.name === 'period') {
                loadData(buildUrlFromForm(), 'push');
            }
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            loadData(buildUrlFromForm(), 'push');
        });
    }

    if (btnRetry) {
        btnRetry.addEventListener('click', function() {
            loadData(buildUrlFromForm(), 'replace');
        });
    }

    if (exportButton) {
        exportButton.addEventListener('click', function() {
            const url = new URL(buildUrlFromForm(), window.location.origin);
            url.searchParams.set('export', '{{ BaoCaoConstants::USER_ACCOUNTS_EXPORT_TYPE }}');
            window.location.href = url.toString();
        });
    }

    function bindPaginationLinks() {
        const container = document.getElementById('table-container-section');
        if (!container) return;

        const links = container.querySelectorAll('.pagination a');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetUrl = link.getAttribute('href');
                if (targetUrl) {
                    loadData(targetUrl, 'push');
                }
            });
        });
    }

    bindPaginationLinks();

    window.addEventListener('popstate', function() {
        loadData(window.location.href, 'none');
    });
});
</script>
@stop

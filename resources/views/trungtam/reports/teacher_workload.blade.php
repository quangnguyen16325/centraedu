@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@php
    use App\Constants\BaoCaoConstants;

    $sortOptions = collect(BaoCaoConstants::TEACHER_WORKLOAD_SORT_OPTIONS)->map(fn($o) => [
        'value' => (string)$o['value'],
        'label' => $o['label'],
        'title' => $o['label'],
        'attributes' => []
    ])->toArray();
@endphp
@include('trungtam.reports._layout')
<style>
    .teacher-workload-page * {
        box-sizing: border-box;
    }
    .teacher-workload-page .center-form-date-visible {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        color: #0f172a !important;
        line-height: 36px !important;
    }
    .teacher-workload-page .center-form-date i {
        top: 50% !important;
        transform: translateY(-50%) !important;
    }
    .teacher-workload-page .teacher-workload-results {
        transition: opacity 0.2s;
    }
    .teacher-workload-page .order-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
        margin-bottom: 14px;
    }
    .teacher-workload-page .class-history-panel-heading {
        align-items: center;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .teacher-workload-page .class-history-panel-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }
    .teacher-workload-page .order-muted {
        color: #64748b;
        font-size: 13px;
    }
    .teacher-workload-page .class-history-empty {
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        margin: 10px 0;
        padding: 64px 32px;
        text-align: center;
    }
    .teacher-workload-page .class-history-empty-icon {
        color: #94a3b8;
        display: block;
        font-size: 48px;
        margin-bottom: 16px;
        opacity: .7;
    }
    .teacher-workload-page .class-history-empty-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .teacher-workload-page .class-history-empty-message {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }
    .teacher-workload-page .teacher-workload-stats-wrapper {
        margin-bottom: 20px;
    }
    .teacher-workload-page .teacher-workload-table-wrap {
        position: relative;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        overflow-x: auto;
    }
    .teacher-workload-page .teacher-workload-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: fixed;
        font-size: 12px;
    }
    .teacher-workload-page .teacher-workload-table th,
    .teacher-workload-page .teacher-workload-table td {
        padding: 10px 12px;
        vertical-align: middle;
        line-height: 1.35;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .teacher-workload-page .teacher-workload-table tbody tr:hover td {
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.015) !important;
    }

    .teacher-workload-page .teacher-workload-col-teacher { width: 52%; }
    .teacher-workload-page .teacher-workload-col-classes { width: 16%; }
    .teacher-workload-page .teacher-workload-col-sessions { width: 16%; }
    .teacher-workload-page .teacher-workload-col-duration { width: 16%; }

    .teacher-workload-page .teacher-workload-cell-content {
        display: block;
        text-align: left;
    }

    .teacher-workload-page .teacher-workload-metric-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .teacher-workload-page .cell-center { text-align: center; }
    .teacher-workload-page .cell-bold { font-weight: 600; color: #1e293b; }
    .teacher-workload-page .cell-muted { color: #64748b; }
    .teacher-workload-page .cell-primary { color: var(--primary-color, #1E3A8A); font-weight: 600; }
    .teacher-workload-page .cell-email { color: #3b82f6; font-size: 12px; }
    .teacher-workload-page .cell-italic { font-style: italic; color: #64748b; }
    .teacher-workload-page .cell-medium { font-weight: 500; }
    .teacher-workload-page .cell-text { color: #334155; }
    .teacher-workload-page .teacher-workload-class-count { font-weight: 700; color: #059669; }
    .teacher-workload-page .teacher-workload-duration { font-weight: 700; color: var(--primary-color, #1E3A8A); }
    .teacher-workload-page .teacher-workload-identity { display: block; color: #1e293b; font-weight: 700; }
    .teacher-workload-page .teacher-workload-meta { display: block; margin-top: 3px; color: #64748b; font-size: 11px; line-height: 1.3; }
    .teacher-workload-page .teacher-workload-metric { display: block; font-size: 15px; font-weight: 800; line-height: 1.2; }
    .teacher-workload-page .teacher-workload-metric-label { display: block; margin-top: 3px; color: #64748b; font-size: 11px; font-weight: 500; }

    /* Tablet responsive (768px - 1024px): fits 100% without horizontal dragging */
    @media (max-width: 1024px) {
        .teacher-workload-page .order-panel {
            padding: 14px 10px;
        }

        .teacher-workload-page .teacher-workload-table th,
        .teacher-workload-page .teacher-workload-table td {
            padding: 8px 6px !important;
            font-size: 11.5px !important;
        }

        .teacher-workload-page .teacher-workload-col-teacher { width: 40%; }
        .teacher-workload-page .teacher-workload-col-classes { width: 20%; }
        .teacher-workload-page .teacher-workload-col-sessions { width: 20%; }
        .teacher-workload-page .teacher-workload-col-duration { width: 20%; }

        .teacher-workload-page .teacher-workload-identity {
            font-size: 12px !important;
        }

        .teacher-workload-page .teacher-workload-meta {
            font-size: 10.5px !important;
        }

        .teacher-workload-page .teacher-workload-metric {
            font-size: 13px !important;
        }

        .teacher-workload-page .teacher-workload-metric-label {
            font-size: 10px !important;
        }
    }

    /* Mobile responsive (< 768px): Table reflow - strictly vertical, no horizontal drag */
    @media (max-width: 767px) {
        .teacher-workload-page {
            padding-left: 0;
            padding-right: 0;
        }

        .teacher-workload-page .center-stat-cards.teacher-workload-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }

        .teacher-workload-page .teacher-workload-stats .center-stat-card {
            flex-direction: row !important;
            align-items: center !important;
            text-align: left !important;
            padding: 8px 10px !important;
            min-height: 0 !important;
            height: auto !important;
            gap: 8px !important;
            border-radius: 10px !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
        }

        .teacher-workload-page .teacher-workload-stats .center-stat-card:nth-child(3) {
            grid-column: span 2 !important;
        }

        .teacher-workload-page .teacher-workload-stats .center-stat-icon {
            width: 30px !important;
            height: 30px !important;
            flex: 0 0 30px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
            margin: 0 !important;
        }

        .teacher-workload-page .teacher-workload-stats .center-stat-content {
            min-width: 0 !important;
            flex: 1 !important;
        }

        .teacher-workload-page .teacher-workload-stats .center-stat-number {
            font-size: 15px !important;
            font-weight: 800 !important;
            line-height: 1.15 !important;
            margin: 0 !important;
        }

        .teacher-workload-page .teacher-workload-stats .center-stat-label {
            font-size: 9.5px !important;
            font-weight: 700 !important;
            color: #64748b !important;
            margin: 1px 0 0 !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .teacher-workload-page .teacher-workload-stats-wrapper {
            margin-bottom: 12px !important;
        }

        .teacher-workload-page .teacher-workload-table-wrap {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            overflow-x: visible !important;
        }

        .teacher-workload-page .teacher-workload-table,
        .teacher-workload-page .teacher-workload-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }

        .teacher-workload-page .teacher-workload-table thead {
            display: none !important;
        }

        .teacher-workload-page .teacher-workload-table tbody tr {
            display: block !important;
            padding: 12px 14px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background: #ffffff !important;
        }

        .teacher-workload-page .teacher-workload-table tbody tr:nth-child(even) {
            background-color: #f8fafc !important;
        }

        .teacher-workload-page .teacher-workload-table tbody tr:last-child {
            border-bottom: none !important;
        }

        .teacher-workload-page .teacher-workload-table tbody td {
            display: flex !important;
            justify-content: space-between !important;
            align-items: baseline !important;
            padding: 6px 0 !important;
            border: none !important;
            width: 100% !important;
            min-width: 0 !important;
            text-align: right !important;
            font-size: 12px !important;
        }

        .teacher-workload-page .teacher-workload-table tbody td::before {
            content: attr(data-label);
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            text-align: left;
            flex-shrink: 0;
            margin-right: 12px;
        }

        .teacher-workload-page .teacher-workload-cell-content {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            text-align: right !important;
            min-width: 0 !important;
            max-width: 70% !important;
        }

        .teacher-workload-page .teacher-workload-metric-wrapper {
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: baseline !important;
            gap: 4px !important;
        }

        .teacher-workload-page .teacher-workload-metric-wrapper .teacher-workload-metric {
            display: inline !important;
        }

        .teacher-workload-page .teacher-workload-metric-wrapper .teacher-workload-metric-label {
            display: inline !important;
            margin: 0 !important;
        }

        .teacher-workload-page .center-pagination-wrapper {
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            gap: 12px !important;
        }

        .teacher-workload-page .center-pagination {
            justify-content: center !important;
            width: 100% !important;
        }
    }
    .teacher-workload-page .teacher-workload-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .teacher-workload-page .teacher-workload-error[hidden] {
        display: none !important;
    }
    .teacher-workload-page .rpt-table-wrap.is-loading {
        opacity: .5;
        pointer-events: none;
    }
    .teacher-workload-page .teacher-workload-action-disabled {
        opacity: .6;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>
<div class="col-md-12 teacher-workload-page">
    <x-center.page-header
        title="{{ BaoCaoConstants::TEACHER_WORKLOAD_TITLE }}"
        description="{{ BaoCaoConstants::TEACHER_WORKLOAD_SUBTITLE }}"
        icon="fa-clock-o"
    >
        <x-slot name="actions">
            <button type="button" id="teacherWorkloadExportBtn" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>{{ BaoCaoConstants::TEACHER_WORKLOAD_EXPORT_LABEL }}</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <div class="teacher-workload-stats-wrapper">
        <x-center.stat-cards class="teacher-workload-stats" :items="[
            [
                'label' => 'Tổng giảng viên',
                'count' => $stats['total_teachers'] ?? 0,
                'icon' => 'graduation-cap',
                'type' => 'primary'
            ],
            [
                'label' => 'Tổng lớp dạy',
                'count' => $stats['total_classes'] ?? 0,
                'icon' => 'book',
                'type' => 'success'
            ],
            [
                'label' => 'Tổng thời lượng dạy',
                'count' => $stats['total_duration'] ?? '0,0 giờ',
                'icon' => 'clock-o',
                'type' => 'danger'
            ]
        ]" />
    </div>

    <x-center.filter-bar
        action="{{ request()->url() }}"
        id="frmWorkload"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="{{ BaoCaoConstants::TEACHER_WORKLOAD_FILTER_PLACEHOLDER }}"
        reset-url="{{ request()->url() }}"
    >
        <x-slot name="fields">
            <div>
                <label class="center-filter-label" for="fromDateInput">Từ ngày</label>
                <x-center.form-date id="fromDateInput" name="from" :value="$filters['from'] ?? ''" />
            </div>
            <div>
                <label class="center-filter-label" for="toDateInput">Đến ngày</label>
                <x-center.form-date id="toDateInput" name="to" :value="$filters['to'] ?? ''" />
            </div>

            <x-center.form-select
                id="sortSelect"
                name="sort"
                :options="$sortOptions"
                :selected="isset($filters['sort']) ? (string)$filters['sort'] : BaoCaoConstants::TEACHER_WORKLOAD_DEFAULT_SORT"
                placeholder="Sắp xếp"
                label="Sắp xếp"
            />
        </x-slot>
    </x-center.filter-bar>
<div id="teacher-workload-error" class="teacher-workload-error" hidden></div>

<div id="results-container" class="teacher-workload-results">
    <div class="order-panel">
        <div class="class-history-panel-heading">
            <div>
                <div class="class-history-panel-title">Dữ liệu tổng hợp thời lượng giảng dạy</div>
                <div class="order-muted">Hiển thị {{ number_format($rows->total()) }} kết quả tìm kiếm theo bộ lọc</div>
            </div>
        </div>

        @if($rows->isEmpty())
            <div class="rpt-empty class-history-empty">
                <i class="fa fa-folder-open-o class-history-empty-icon"></i>
                <h4 class="class-history-empty-title">Không tìm thấy dữ liệu</h4>
                <p class="class-history-empty-message">
                    Không có thời lượng giảng dạy nào khớp với các bộ lọc đang chọn. Vui lòng thay đổi kỳ lọc hoặc từ khóa tìm kiếm.
                </p>
            </div>
        @else
            <x-center.data-table
                min-width="0"
                layout="fixed"
                label="{{ BaoCaoConstants::TEACHER_WORKLOAD_TITLE }}"
                table-class="teacher-workload-table"
                wrapper-class="teacher-workload-table-wrap"
            >
                <x-slot:head>
                    <tr>
                        <th class="teacher-workload-col-teacher">Giảng viên</th>
                        <th class="teacher-workload-col-classes cell-center">Số lớp</th>
                        <th class="teacher-workload-col-sessions cell-center">Buổi hoàn thành</th>
                        <th class="teacher-workload-col-duration cell-center">Thời gian theo lịch</th>
                    </tr>
                </x-slot:head>
                @foreach($rows as $i => $r)
                    <tr>
                        <td class="teacher-workload-col-teacher" data-label="Giảng viên">
                            <div class="teacher-workload-cell-content">
                                @php
                                    $workloadTeacherCode = !empty($r->ma_gv) ? $r->ma_gv : '';
                                    $workloadTeacherHeading = trim(($workloadTeacherCode ? $workloadTeacherCode . ' ' : '') . $r->ho_ten_gv);
                                @endphp
                                <span class="teacher-workload-identity">{{ $workloadTeacherHeading }}</span>
                                <span class="teacher-workload-meta">{{ $r->email_gv ?? '—' }}</span>
                            </div>
                        </td>
                        <td class="teacher-workload-col-classes cell-center teacher-workload-class-count" data-label="Số lớp">
                            <div class="teacher-workload-metric-wrapper">
                                <span class="teacher-workload-metric">{{ $r->tong_lop }}</span>
                                <span class="teacher-workload-metric-label">lớp</span>
                            </div>
                        </td>
                        <td class="teacher-workload-col-sessions cell-center" data-label="Buổi hoàn thành">
                            <div class="teacher-workload-metric-wrapper">
                                <span class="teacher-workload-metric">{{ $r->so_buoi }}</span>
                                <span class="teacher-workload-metric-label">buổi</span>
                            </div>
                        </td>
                        <td class="teacher-workload-col-duration cell-center teacher-workload-duration" data-label="Thời gian theo lịch">
                            <div class="teacher-workload-metric-wrapper">
                                <span class="teacher-workload-metric">{{ $r->tong_gio_format }}</span>
                                <span class="teacher-workload-metric-label">theo lịch</span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </div>

    @if(method_exists($rows, 'hasPages') && $rows->hasPages())
        <div style="margin-top:20px;">
            <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="giảng viên" />
        </div>
    @endif
</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const page = document.querySelector('.teacher-workload-page');
    if (!page) {
        return;
    }

    const form = document.getElementById('frmWorkload');
    const resultsContainer = document.getElementById('results-container');
    const errorBox = page.querySelector('#teacher-workload-error');
    const filterButton = form ? form.querySelector('.center-filter-btn-submit') : null;
    const resetButton = form ? form.querySelector('.center-filter-btn-reset') : null;
    const exportButton = document.getElementById('teacherWorkloadExportBtn');

    if (!form || !resultsContainer) {
        return;
    }

    let activeController = null;
    let requestSequence = 0;

    function setLoading(isLoading) {
        if (isLoading) {
            resultsContainer.classList.add('is-loading');
            if (filterButton) {
                filterButton.disabled = true;
            }
            if (resetButton) {
                resetButton.classList.add('teacher-workload-action-disabled');
                resetButton.setAttribute('aria-disabled', 'true');
            }
            if (exportButton) {
                exportButton.classList.add('teacher-workload-action-disabled');
                exportButton.setAttribute('aria-disabled', 'true');
            }
        } else {
            resultsContainer.classList.remove('is-loading');
            if (filterButton) {
                filterButton.disabled = false;
            }
            if (resetButton) {
                resetButton.classList.remove('teacher-workload-action-disabled');
                resetButton.setAttribute('aria-disabled', 'false');
            }
            if (exportButton) {
                exportButton.classList.remove('teacher-workload-action-disabled');
                exportButton.setAttribute('aria-disabled', 'false');
            }
        }
    }

    function showError(message) {
        if (errorBox) {
            errorBox.textContent = message;
            errorBox.removeAttribute('hidden');
        }
    }

    function hideError() {
        if (errorBox) {
            errorBox.setAttribute('hidden', '');
        }
    }

    function syncFormFromUrl(url) {
        const params = new URL(url, window.location.origin).searchParams;
        const fields = ['from', 'to', 'search', 'sort'];

        fields.forEach(function(name) {
            const field = form.elements[name];
            if (!field) {
                return;
            }

            field.value = params.get(name) || '';
            if (field.tagName === 'SELECT') {
                window.CenterFormSelect?.sync(field);
            }
            if (field.hasAttribute('data-center-form-date-input')) {
                window.CenterFormDate?.sync(field);
            }
        });
    }

    function fetchResults(overrideUrl = null, updateHistory = true) {
        if (activeController) {
            activeController.abort();
        }

        activeController = new AbortController();
        const currentSeq = ++requestSequence;
        const controller = activeController;

        let url;
        if (overrideUrl) {
            url = new URL(overrideUrl);
        } else {
            url = new URL(window.location.href);
            const formData = new FormData(form);
            const searchParams = new URLSearchParams();

            for (const pair of formData) {
                if (pair[1] !== null && pair[1] !== '') {
                    searchParams.append(pair[0], pair[1]);
                }
            }
            url.search = searchParams.toString();
        }

        setLoading(true);
        hideError();

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: controller.signal
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            return response.text();
        })
        .then(html => {
            if (currentSeq !== requestSequence) {
                return;
            }

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newResultsContainer = doc.getElementById('results-container');
            const newStats = doc.querySelector('.center-stat-cards');
            const currentStats = page.querySelector('.center-stat-cards');

            if (!newResultsContainer) {
                throw new Error('Invalid response');
            }

            if (newStats && currentStats) {
                currentStats.innerHTML = newStats.innerHTML;
            }

            resultsContainer.innerHTML = newResultsContainer.innerHTML;

            if (updateHistory) {
                window.history.pushState({}, '', url);
            }
        })
        .catch(error => {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Teacher workload request failed:', error);
            if (currentSeq === requestSequence) {
                showError(@js(BaoCaoConstants::TEACHER_WORKLOAD_ERROR_MESSAGE));
            }
        })
        .finally(() => {
            if (currentSeq === requestSequence) {
                setLoading(false);
            }
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        fetchResults();
    });

    document.addEventListener('click', function(e) {
        const link = e.target.closest('.teacher-workload-page .center-pagination a, .teacher-workload-page .pagination a, .teacher-workload-page a.page-link');
        if (link) {
            e.preventDefault();
            const pageUrl = link.getAttribute('href');
            if (pageUrl) {
                syncFormFromUrl(pageUrl);
                fetchResults(pageUrl);
            }
        }
    });

    if (resetButton) {
        resetButton.addEventListener('click', function(e) {
            e.preventDefault();
            const resetUrl = this.getAttribute('href');
            syncFormFromUrl(resetUrl);
            fetchResults(resetUrl, true);
        });
    }

    if (exportButton) {
        exportButton.addEventListener('click', function(e) {
            e.preventDefault();
            exportExcel();
        });
    }

    function exportExcel() {
        const formData = new FormData(form);
        const params = new URLSearchParams();
        formData.forEach(function(value, key) {
            if (value !== null && value !== '') {
                params.append(key, value);
            }
        });
        params.set('export', '{{ BaoCaoConstants::TEACHER_WORKLOAD_EXPORT_TYPE }}');
        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    window.addEventListener('popstate', function() {
        const url = new URL(window.location.href);
        syncFormFromUrl(url);
        fetchResults(url.toString(), false);
    });
});
</script>
@stop

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@php
    use App\Constants\BaoCaoConstants;
@endphp
@include('trungtam.reports._layout')

<link rel="stylesheet" href="/css/center-data-table.css">
<script src="/js/center-data-table.js" defer></script>

<style>
    .student-status-page .center-form-date-visible {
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

    .student-status-page .center-form-date i {
        top: 50% !important;
        transform: translateY(-50%) !important;
    }

    .student-status-page .rpt-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 60px;
        min-height: 20px;
        padding: 3px 6px;
        font-size: 10.5px;
        font-weight: 600;
        border-radius: 6px;
        box-sizing: border-box;
        line-height: 1.2;
        text-align: center;
    }

    .student-status-page .center-filter-fields > .student-status-filter-search {
        flex: 1.7 1 260px !important;
        min-width: 220px !important;
        max-width: none !important;
    }

    .student-status-page .center-filter-fields > .student-status-filter-field {
        flex: 1 1 150px !important;
        min-width: 125px !important;
        max-width: none !important;
    }

    .student-status-page .center-filter-fields > .student-status-filter-access {
        flex: 1.2 1 180px !important;
        min-width: 155px !important;
    }

    .student-status-loading {
        position: relative;
        opacity: 0.6;
        pointer-events: none;
    }

    .student-status-page .student-status-stats-wrapper {
        margin-bottom: 20px;
    }

    /* Panel & Header */
    .student-status-page .student-status-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .student-status-page .student-status-panel-head {
        margin-bottom: 16px;
    }

    .student-status-page .student-status-panel-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        display: block;
    }

    .student-status-page .student-status-panel-meta {
        font-size: 13px;
        color: #64748b;
        display: block;
        margin-top: 4px;
    }

    /* Table container & layout: strictly 100% width, no horizontal dragging */
    .student-status-page .student-status-table-wrap {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
    }

    .student-status-page .student-status-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: fixed;
        font-size: 12px;
    }

    .student-status-page .student-status-table th,
    .student-status-page .student-status-table td {
        padding: 10px 8px;
        vertical-align: middle;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .student-status-page .student-status-col-index { width: 44px; text-align: center; }
    .student-status-page .student-status-col-student { width: 20%; }
    .student-status-page .student-status-col-course { width: 25%; }
    .student-status-page .student-status-col-period { width: 14%; }
    .student-status-page .student-status-col-learning { width: 22%; }
    .student-status-page .student-status-col-discipline { width: 15%; }

    .student-status-page .student-status-cell-main {
        color: #1e293b;
        font-weight: 700;
        line-height: 1.35;
        word-break: break-word;
    }

    .student-status-page .student-status-cell-sub {
        margin-top: 3px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.3;
        word-break: break-word;
    }

    .student-status-page .student-status-course-box,
    .student-status-page .student-status-period-box,
    .student-status-page .student-status-learning-box {
        display: block;
        text-align: left;
    }

    .student-status-page .student-status-course-line,
    .student-status-page .student-status-class-line {
        display: block;
    }

    .student-status-page .student-status-sublabel {
        display: none;
    }

    .student-status-page .student-status-inline-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-bottom: 4px;
    }

    .student-status-page .student-status-metrics {
        display: flex;
        flex-direction: column;
        gap: 3px;
        color: #475569;
        font-size: 11px;
        line-height: 1.3;
    }

    .student-status-page .student-status-metric-value {
        color: #0f172a;
        font-weight: 700;
    }

    .student-status-page .student-status-score {
        color: #2563eb;
        font-weight: 700;
    }

    /* Tablet responsive (768px - 1024px): fits 100% without horizontal dragging */
    @media (max-width: 1024px) {
        .student-status-page .student-status-panel {
            padding: 16px 14px;
        }

        .student-status-page .student-status-table th,
        .student-status-page .student-status-table td {
            padding: 8px 6px !important;
            font-size: 11.5px !important;
        }

        .student-status-page .student-status-col-index { width: 36px; }
        .student-status-page .student-status-col-student { width: 20%; }
        .student-status-page .student-status-col-course { width: 25%; }
        .student-status-page .student-status-col-period { width: 14%; }
        .student-status-page .student-status-col-learning { width: 23%; }
        .student-status-page .student-status-col-discipline { width: 14%; }

        .student-status-page .student-status-cell-main {
            font-size: 11.5px !important;
        }

        .student-status-page .student-status-cell-sub {
            font-size: 10.5px !important;
        }

        .student-status-page .rpt-badge {
            min-width: 0 !important;
            padding: 2px 5px !important;
            font-size: 10px !important;
        }
    }

    /* Mobile responsive (< 768px): Table reflow - strictly vertical, no horizontal drag */
    @media (max-width: 767px) {
        .student-status-page {
            padding-left: 0;
            padding-right: 0;
        }

        .student-status-page .center-stat-cards.student-status-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }

        .student-status-page .student-status-stats .center-stat-card {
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

        .student-status-page .student-status-stats .center-stat-icon {
            width: 30px !important;
            height: 30px !important;
            flex: 0 0 30px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
            margin: 0 !important;
        }

        .student-status-page .student-status-stats .center-stat-content {
            min-width: 0 !important;
            flex: 1 !important;
        }

        .student-status-page .student-status-stats .center-stat-number {
            font-size: 15px !important;
            font-weight: 800 !important;
            line-height: 1.15 !important;
            margin: 0 !important;
        }

        .student-status-page .student-status-stats .center-stat-label {
            font-size: 9.5px !important;
            font-weight: 700 !important;
            color: #64748b !important;
            margin: 1px 0 0 !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        .student-status-page .student-status-stats-wrapper {
            margin-bottom: 12px !important;
        }

        .student-status-page .center-filter-fields > .student-status-filter-search,
        .student-status-page .center-filter-fields > .student-status-filter-field,
        .student-status-page .center-filter-fields > .student-status-filter-access {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 auto !important;
        }

        .student-status-page .center-pagination-wrapper {
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            gap: 12px !important;
        }

        .student-status-page .center-pagination {
            justify-content: center !important;
            width: 100% !important;
        }

        /* Table reflow: rows stack cleanly, 0 horizontal drag */
        .student-status-page .student-status-table-wrap {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            overflow-x: visible !important;
        }

        .student-status-page .student-status-table,
        .student-status-page .student-status-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }

        .student-status-page .student-status-table thead {
            display: none !important;
        }

        .student-status-page .student-status-table tbody tr {
            display: block !important;
            padding: 12px 14px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background: #ffffff !important;
        }

        .student-status-page .student-status-table tbody tr:nth-child(even) {
            background-color: #f8fafc !important;
        }

        .student-status-page .student-status-table tbody tr:last-child {
            border-bottom: none !important;
        }

        .student-status-page .student-status-table tbody td {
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

        .student-status-page .student-status-table tbody td::before {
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

        .student-status-page .student-status-table tbody td.student-status-col-index {
            border-bottom: 1px solid #f1f5f9 !important;
            padding-bottom: 6px !important;
            margin-bottom: 4px !important;
            font-weight: 700;
            color: var(--primary-color, #1E3A8A);
        }

        /* Course and Class on mobile: 1 row on top (Khóa học), 1 row on bottom (Lớp học) */
        .student-status-page .student-status-table tbody td.student-status-col-course {
            display: block !important;
            padding: 0 !important;
        }

        .student-status-page .student-status-table tbody td.student-status-col-course::before {
            display: none !important;
        }

        .student-status-page .student-status-table tbody td .student-status-course-box {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            gap: 0 !important;
        }

        .student-status-page .student-status-table tbody td .student-status-course-line,
        .student-status-page .student-status-table tbody td .student-status-class-line {
            display: flex !important;
            justify-content: space-between !important;
            align-items: baseline !important;
            padding: 6px 0 !important;
            width: 100% !important;
            min-width: 0 !important;
            text-align: right !important;
            font-size: 12px !important;
        }

        .student-status-page .student-status-table tbody td .student-status-sublabel {
            display: inline-block !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            color: #64748b !important;
            text-transform: uppercase !important;
            letter-spacing: 0.03em !important;
            text-align: left !important;
            flex-shrink: 0 !important;
            margin-right: 12px !important;
        }

        .student-status-page .student-status-table tbody td .student-status-course-name,
        .student-status-page .student-status-table tbody td .student-status-class-name {
            text-align: right !important;
            max-width: 70% !important;
            word-break: break-word !important;
        }

        .student-status-page .student-status-table tbody td .student-status-class-name {
            margin-top: 0 !important;
            color: #475569 !important;
            font-weight: 500 !important;
        }

        .student-status-page .student-status-table tbody td.student-status-col-student .student-status-cell-main {
            text-align: right !important;
            max-width: 70% !important;
            word-break: break-word !important;
        }

        .student-status-page .student-status-table tbody td .student-status-period-box,
        .student-status-page .student-status-table tbody td .student-status-learning-box {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            text-align: right !important;
            min-width: 0 !important;
            max-width: 70% !important;
        }

        .student-status-page .student-status-table tbody td .student-status-inline-badges {
            justify-content: flex-end;
        }

        .student-status-page .student-status-table tbody td .student-status-metrics {
            align-items: flex-end;
        }
    }

    @media (max-width: 480px) {
        .student-status-page .student-status-stats .center-stat-card {
            padding: 6px 8px !important;
            gap: 6px !important;
        }

        .student-status-page .student-status-stats .center-stat-icon {
            width: 28px !important;
            height: 28px !important;
            flex: 0 0 28px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
        }

        .student-status-page .student-status-stats .center-stat-number {
            font-size: 14px !important;
        }

        .student-status-page .student-status-stats .center-stat-label {
            font-size: 9px !important;
        }
    }
</style>

<div class="col-md-12 student-status-page">
    <x-center.page-header
        title="{{ $studentStatusTitle }}"
        description="{{ $studentStatusSubtitle }}"
        icon="fa-line-chart"
    >
        <x-slot name="actions">
            <button type="button" id="studentStatusExportBtn" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>{{ BaoCaoConstants::STUDENT_STATUS_EXPORT_LABEL }}</span>
            </button>
        </x-slot>
    </x-center.page-header>

    @php
        $classSelectOptions = collect($classes)->map(fn($c) => [
            'value' => (string)$c->id,
            'label' => $c->ten_lop,
            'title' => $c->ten_lop,
            'attributes' => []
        ])->toArray();

        $accessStatusOptions = collect($student_status_access_options)->map(fn($s) => [
            'value' => (string)$s['value'],
            'label' => $s['label'],
            'title' => $s['label'],
            'attributes' => []
        ])->toArray();

        $resultStatusOptions = collect($student_status_result_options)->map(fn($r) => [
            'value' => (string)$r['value'],
            'label' => $r['label'],
            'title' => $r['label'],
            'attributes' => []
        ])->toArray();
    @endphp

    <div class="student-status-stats-wrapper">
        <x-center.stat-cards class="student-status-stats" :items="[
            [
                'label' => 'TỔNG ĐĂNG KÝ',
                'count' => $stats['total'] ?? 0,
                'icon' => 'fa-users',
                'type' => 'primary',
            ],
            [
                'label' => 'HOÀN THÀNH',
                'count' => $stats['completed'] ?? 0,
                'icon' => 'fa-check-circle',
                'type' => 'success',
            ],
            [
                'label' => 'ĐANG HỌC',
                'count' => $stats['in_progress'] ?? 0,
                'icon' => 'fa-book',
                'type' => 'info',
            ],
            [
                'label' => 'CHƯA HỌC',
                'count' => $stats['not_started'] ?? 0,
                'icon' => 'fa-clock-o',
                'type' => 'warning',
            ]
        ]" />
    </div>

    <x-center.filter-bar
        action="{{ request()->url() }}"
        id="frmHistory"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        search-name=""
        reset-url="{{ request()->url() }}"
    >
        <x-slot name="fields">
            <div class="center-filter-search-box student-status-filter-search">
                <label class="center-filter-label">Tìm kiếm</label>
                <i class="fa fa-search center-filter-search-icon"></i>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nhập từ khóa tìm kiếm (họ tên, MSSV, lớp)..." class="center-filter-search-input">
            </div>

            <x-center.form-select
                class="student-status-filter-field"
                id="lhpSelect"
                name="lhp_id"
                :options="$classSelectOptions"
                :selected="isset($filters['lhp_id']) ? (string)$filters['lhp_id'] : ''"
                placeholder="Tất cả lớp"
                label="Lớp học"
            />

            <x-center.form-select
                class="student-status-filter-field student-status-filter-access"
                id="statusSelect"
                name="trang_thai"
                :options="$accessStatusOptions"
                :selected="isset($filters['trang_thai']) ? (string)$filters['trang_thai'] : ''"
                placeholder="Tất cả trạng thái"
                label="Trạng thái truy cập"
            />

            <x-center.form-select
                class="student-status-filter-field"
                id="resultSelect"
                name="ket_qua"
                :options="$resultStatusOptions"
                :selected="isset($filters['ket_qua']) ? (string)$filters['ket_qua'] : ''"
                placeholder="Tất cả kết quả"
                label="Kết quả học tập"
            />

            <div class="student-status-filter-field">
                <label class="center-filter-label" for="fromDateInput">Từ ngày</label>
                <x-center.form-date id="fromDateInput" name="from" :value="$filters['from'] ?? ''" />
            </div>
            <div class="student-status-filter-field">
                <label class="center-filter-label" for="toDateInput">Đến ngày</label>
                <x-center.form-date id="toDateInput" name="to" :value="$filters['to'] ?? ''" />
            </div>
        </x-slot>
    </x-center.filter-bar>

    <div id="results-container" class="student-status-results-container" style="margin-top:20px;">
        <div class="center-data-table-panel student-status-panel">
            <div class="center-data-table-panel-head student-status-panel-head">
                <strong class="student-status-panel-title">Tình trạng học viên theo khóa học / lớp</strong>
                <span class="student-status-panel-meta">
                    @if($rows->isEmpty())
                        Không có dữ liệu phù hợp
                    @else
                        Hiển thị {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} / {{ $rows->total() }} học viên trong bộ lọc.
                    @endif
                </span>
            </div>

            @if($rows->isEmpty())
                <div class="rpt-empty" style="padding: 40px 0;"><i class="fa fa-inbox"></i> {{ $student_status_empty_message }}</div>
            @else
                <x-center.data-table min-width="0" layout="fixed" label="Báo cáo tình trạng học viên" table-class="student-status-table" wrapper-class="student-status-table-wrap">
                    <x-slot:head>
                        <tr>
                            <th class="student-status-col-index">STT</th>
                            <th class="student-status-col-student">Học viên</th>
                            <th class="student-status-col-course">Khóa học / Lớp</th>
                            <th class="student-status-col-period">Thời gian</th>
                            <th class="student-status-col-learning">Tình trạng học</th>
                            <th class="student-status-col-discipline">Đi học</th>
                        </tr>
                    </x-slot:head>
                    @foreach($rows as $index => $row)
                        <tr>
                            <td class="student-status-col-index" data-label="STT">{{ $rows->firstItem() + $index }}</td>
                            <td class="student-status-col-student" data-label="Học viên">
                                <div class="student-status-cell-main">
                                    {{ trim(($row->masv ? $row->masv . ' ' : '') . $row->ho_ten) }}
                                </div>
                            </td>
                            <td class="student-status-col-course" data-label="Khóa học / Lớp">
                                <div class="student-status-course-box">
                                    <div class="student-status-course-line">
                                        <span class="student-status-sublabel">Khóa học</span>
                                        <span class="student-status-cell-main student-status-course-name" title="{{ $row->course_name_display }}">{{ $row->course_name_display }}</span>
                                    </div>
                                    <div class="student-status-class-line">
                                        <span class="student-status-sublabel">Lớp học</span>
                                        <span class="student-status-cell-sub student-status-class-name" title="{{ $row->ten_lop }}">{{ $row->ten_lop }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="student-status-col-period" data-label="Thời gian">
                                <div class="student-status-period-box">
                                    <div class="student-status-cell-main">{{ $row->start_date_display }}</div>
                                    <div class="student-status-cell-sub">đến {{ $row->end_date_display }}</div>
                                </div>
                            </td>
                            <td class="student-status-col-learning" data-label="Tình trạng học">
                                <div class="student-status-learning-box">
                                    <div class="student-status-inline-badges">
                                        <span class="rpt-badge {{ $row->access_status_badge_class }}">{{ $row->access_status_label }}</span>
                                        <span class="rpt-badge {{ $row->result_status_badge_class }}">{{ $row->result_status_label }}</span>
                                    </div>
                                    <div class="student-status-cell-sub">Điểm bình quân: <span class="student-status-score">{{ $row->avg_exam_score_display }}</span></div>
                                </div>
                            </td>
                            <td class="student-status-col-discipline" data-label="Đi học">
                                <div class="student-status-metrics">
                                    <span>Vào muộn: <span class="student-status-metric-value">{{ $row->late_count }}</span></span>
                                    <span>Nghỉ quá quy định: <span class="student-status-metric-value">{{ $row->leave_over_limit_count }}</span></span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-center.data-table>
            @endif
        </div>

        @if($rows->hasPages())
            <div style="margin-top:20px;">
                <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="học viên" />
            </div>
        @endif
    </div>
</div>

<script>
    let ajaxAbortController = null;

    const form = document.getElementById('frmHistory');
    const exportButton = document.getElementById('studentStatusExportBtn');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            loadData();
        });
    }

    if (exportButton) {
        exportButton.addEventListener('click', function() {
            const url = new URL(buildUrl(), window.location.origin);
            url.searchParams.set('export', '{{ BaoCaoConstants::STUDENT_STATUS_EXPORT_TYPE }}');
            window.location.href = url.toString();
        });
    }

    // Pagination click handling using delegation
    const resultsContainer = document.querySelector('#results-container');

    if (resultsContainer) {
        resultsContainer.addEventListener('click', function(e) {
            const link = e.target.closest('.center-pagination a, .pagination a, a.page-link');

            if (link) {
                e.preventDefault();

                loadData(link.href);
            }
        });
    }

    window.addEventListener('popstate', function() {
        loadData(window.location.href, false);
    });

    function loadData(explicitUrl = null, pushState = true) {
        if (ajaxAbortController) {
            ajaxAbortController.abort();
        }

        ajaxAbortController = new AbortController();
        const signal = ajaxAbortController.signal;

        const url = explicitUrl || buildUrl();
        const tableWrap = document.querySelector('#results-container');

        if (tableWrap) {
            tableWrap.classList.add('student-status-loading');
        }

        fetch(url, {
            signal: signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newTable = doc.querySelector('#results-container');

            if (newTable && tableWrap) {
                tableWrap.innerHTML = newTable.innerHTML;
            }

            if (pushState) {
                window.history.pushState({}, '', url);
            }

            if (explicitUrl) {
                syncFiltersFromUrl(explicitUrl);
            }
        })
        .catch(error => {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('Error loading student status report:', error);

            if (typeof toastr !== 'undefined') {
                toastr.error('Đã xảy ra lỗi khi tải dữ liệu. Vui lòng thử lại.');
            } else {
                alert('Đã xảy ra lỗi khi tải dữ liệu. Vui lòng thử lại.');
            }
        })
        .finally(() => {
            if (tableWrap) {
                tableWrap.classList.remove('student-status-loading');
            }
        });
    }

    function buildUrl() {
        const formData = new FormData(form);
        const params = new URLSearchParams();

        formData.forEach(function(value, key) {
            const normalizedValue = key === 'search'
                ? normalizeSearchTerm(String(value))
                : value;

            if ('search' === key && form.elements.search) {
                form.elements.search.value = normalizedValue;
            }

            if (normalizedValue !== null && normalizedValue !== '') {
                params.append(key, normalizedValue);
            }
        });

        const query = params.toString();
        const baseUrl = form.getAttribute('action') || window.location.pathname;

        return query ? `${baseUrl}?${query}` : baseUrl;
    }

    function normalizeSearchTerm(value) {
        return value.trim().replace(/\s+/g, ' ');
    }

    function syncFiltersFromUrl(url) {
        if (!form) {
            return;
        }

        const searchParams = new URL(url, window.location.origin).searchParams;
        const fields = ['from', 'to', 'lhp_id', 'trang_thai', 'ket_qua', 'search'];

        fields.forEach(function(name) {
            const field = form.elements[name];

            if (!field) {
                return;
            }

            field.value = searchParams.get(name) || '';

            if (field.tagName === 'SELECT') {
                window.CenterFormSelect?.sync(field);
            }

            if (field.hasAttribute('data-center-form-date-input')) {
                window.CenterFormDate?.sync(field);
            }
        });
    }
</script>
@stop

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<style>
.class-history-page .center-form-date-visible {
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

.class-history-page .center-form-date i {
    top: 50% !important;
    transform: translateY(-50%) !important;
}

.class-history-page .rpt-table-wrap {
    position: relative;
    min-height: 200px;
}
.class-history-page .ch-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.75);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    backdrop-filter: blur(1px);
    transition: opacity 0.2s ease;
}
.class-history-page .ch-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid var(--primary-color, #1E3A8A);
    border-radius: 50%;
    animation: ch-spin 1s linear infinite;
}
.class-history-page .ch-error-banner {
    background: #fff1f2;
    border: 1px solid #ffe4e6;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #e11d48;
    font-size: 13px;
}

.class-history-page .ch-retry-btn {
    border-radius: 6px;
    font-weight: 600;
    margin-left: 12px;
    padding: 2px 10px;
}



.class-history-page .class-history-panel-heading {
    align-items: center;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: space-between;
    margin-bottom: 16px;
}

.class-history-page .class-history-panel-title {
    color: #0f172a;
    font-size: 16px;
    font-weight: 800;
}

.class-history-page .class-history-empty {
    background: #fff;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    margin: 10px 0;
    padding: 64px 32px;
    text-align: center;
}

.class-history-page .class-history-empty-icon {
    color: #94a3b8;
    display: block;
    font-size: 48px;
    margin-bottom: 16px;
    opacity: .7;
}

.class-history-page .class-history-empty-title {
    color: #475569;
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 8px;
}

.class-history-page .class-history-empty-message {
    color: #94a3b8;
    font-size: 13px;
    margin: 0 auto;
    max-width: 400px;
}

.class-history-page .ch-account-link {
    font-weight: 600;
}

.class-history-page .ch-empty-value {
    color: #94a3b8;
}
@keyframes ch-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.class-history-page .rpt-table td {
    white-space: normal;
    word-break: break-word;
    max-width: 260px;
    vertical-align: middle;
}
.class-history-page .rpt-table th {
    vertical-align: middle;
    font-size: 11px;
}
.class-history-page .ch-col-nowrap {
    white-space: nowrap !important;
}
.class-history-page .ch-col-classname {
    white-space: normal !important;
    word-break: break-word;
    max-width: 280px;
}
.class-history-table .ch-account-column {
    width: 24% !important;
}
.class-history-page .ch-col-learning-result {
    text-align: center;
}
.class-history-page .rpt-badge,
.class-history-table .rpt-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 80px;
    height: 26px;
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 6px !important;
    box-sizing: border-box;
    line-height: 1.2;
    text-align: center;
    white-space: nowrap;
}

.class-history-page .rpt-badge-green,
.class-history-table .rpt-badge-green { background: #d1fae5 !important; color: #065f46 !important; }

.class-history-page .rpt-badge-blue,
.class-history-table .rpt-badge-blue { background: #dbeafe !important; color: #1e40af !important; }

.class-history-page .rpt-badge-yellow,
.class-history-table .rpt-badge-yellow { background: #fef3c7 !important; color: #92400e !important; }

.class-history-page .rpt-badge-red,
.class-history-table .rpt-badge-red { background: #fee2e2 !important; color: #991b1b !important; }

.class-history-page .rpt-badge-gray,
.class-history-table .rpt-badge-gray { background: #f1f5f9 !important; color: #475569 !important; }

.class-history-page .center-filter-fields > .ch-filter-class {
    flex: 2 1 280px !important;
    min-width: 250px !important;
    max-width: 380px !important;
}

.class-history-page .center-filter-fields > .ch-filter-participant {
    flex: 1.5 1 200px !important;
    min-width: 180px !important;
    max-width: 250px !important;
}

.class-history-table .center-data-cell-main {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.35;
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: clip !important;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.class-history-table .center-data-cell-sub {
    display: block;
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
    line-height: 1.25;
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: clip !important;
    word-break: break-all;
    overflow-wrap: anywhere;
}
.class-history-page .rpt-stat:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06) !important;
    transform: translateY(-2px) !important;
}

.class-history-page .center-data-table-panel {
    min-width: 0;
    padding: 16px;
    border: 0;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}

.class-history-page .center-data-table-wrap {
    border: 0;
    border-radius: 0;
}

.class-history-page .center-data-table-scroll {
    overflow-x: auto;
}

.class-history-table {
    width: 100% !important;
    min-width: 0 !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
}

.class-history-table tr.ch-session-gap td {
    height: 12px;
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
}

.class-history-table th {
    padding: 11px 8px !important;
    white-space: nowrap !important;
    font-size: 12px !important;
}

.class-history-table thead th:first-child {
    border-top-left-radius: 10px;
}

.class-history-table thead th:last-child {
    border-top-right-radius: 10px;
}

.class-history-table tr.ch-session-row td {
    background: #fff !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 8px 8px 0 0;
    padding: 10px 12px !important;
    vertical-align: middle;
}

.class-history-table tr.ch-session-row.ch-session-alt td {
    background: #e9eef5 !important;
}

.class-history-table .ch-session-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
}

.class-history-table .ch-session-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    min-width: 0;
    flex: 1;
}

.class-history-table .ch-session-id {
    color: var(--primary-color, #1E3A8A);
    font-weight: 800;
    font-size: 13.5px;
    white-space: nowrap;
}

.class-history-table .ch-session-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 3px 8px;
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    white-space: nowrap;
}

.class-history-table .ch-session-classname {
    color: #0f172a;
    font-weight: 700;
    font-size: 13.5px;
    word-break: break-word;
}

.class-history-table .ch-session-actions {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.class-history-table tr.ch-participant-row td {
    background: #ffffff !important;
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 9px 8px !important;
    vertical-align: middle;
}

.class-history-table tr.ch-participant-row td:first-child {
    border-left: 1px solid #cbd5e1 !important;
}

.class-history-table tr.ch-participant-row td:last-child {
    border-right: 1px solid #cbd5e1 !important;
}

.class-history-table tr.ch-participant-row.ch-session-last td {
    border-bottom: 1px solid #cbd5e1 !important;
}

.class-history-table tr.ch-participant-row.ch-session-last td:first-child {
    border-bottom-left-radius: 8px;
}

.class-history-table tr.ch-participant-row.ch-session-last td:last-child {
    border-bottom-right-radius: 8px;
}

.class-history-table tr.ch-participant-row.ch-session-alt td {
    background: #f5f7fb !important;
}

.class-history-table tr.ch-participant-row:hover td {
    background: #f8fafc !important;
}

.class-history-table tr.ch-participant-row.ch-session-alt:hover td {
    background: #e9eef5 !important;
}

.class-history-table .ch-record-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    padding: 3px 9px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s;
    white-space: nowrap !important;
}

.class-history-table .ch-record-link:hover {
    background: #dbeafe;
    color: #1d4ed8;
    text-decoration: none;
}

.class-history-table .ch-user-link {
    color: #0f172a;
    font-weight: 700;
    text-decoration: none;
    transition: color 0.15s;
}

.class-history-table .ch-user-link:hover {
    color: var(--primary-color, #1E3A8A);
    text-decoration: underline;
}

.class-history-table .ch-time-cell {
    font-size: 13px;
    font-weight: 500;
    color: #334155;
    white-space: nowrap !important;
    display: inline-block;
}

.class-history-table .ch-duration-cell {
    font-weight: 700;
    color: #0f766e;
    font-size: 13px;
    white-space: nowrap !important;
    display: inline-block;
}
.class-history-page .ch-quick-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}
.class-history-page .ch-search-box {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 420px;
}
.class-history-page .ch-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 13px;
    pointer-events: none;
}
.class-history-page .ch-search-input {
    width: 100%;
    height: 38px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 0 34px 0 36px;
    font-size: 13px;
    font-weight: 500;
    color: #0f172a;
    background: #ffffff;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.class-history-page .ch-search-input:focus {
    border-color: #64748b;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15);
}
.class-history-page .ch-search-clear {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px 6px;
    font-size: 13px;
}
.class-history-page .ch-sort-box {
    display: flex;
    align-items: center;
    gap: 8px;
}
.class-history-page .ch-sort-label {
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}
.class-history-page .ch-sort-box .center-form-select {
    min-width: 140px;
    max-width: 180px;
    margin-bottom: 0 !important;
}
.class-history-page .ch-sort-box .center-form-select__button {
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    border-radius: 10px !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    background: #ffffff !important;
    color: #0f172a !important;
}
.class-history-page .order-muted {
    color: #64748b;
    font-size: 13px;
}
    .recording-field.has-error .center-form-date input,
    .recording-field.has-error input {
        border-color: #ef4444 !important;
        background-color: #fef2f2 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08) !important;
    }

    .class-history-page .center-form-select__button:focus,
    .class-history-page .center-form-select.is-open .center-form-select__button,
    .class-history-page .center-form-date input:focus,
    .class-history-page .recording-filter input:focus,
    .class-history-page .recording-filter select:focus {
        border-color: #94a3b8 !important;
        outline: 0 !important;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.12) !important;
        background-color: #f8fafc !important;
    }
    .class-history-page .center-form-select__option:hover,
    .class-history-page .center-form-select__option.is-selected {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    .class-history-table .col-role { width: 11%; }
    .class-history-table .ch-account-column { width: 25% !important; }
    .class-history-table .col-status { width: 14%; }
    .class-history-table .col-time { width: 10.5%; }
    .class-history-table .col-duration { width: 13.5%; }
    .class-history-table .col-result { width: 15.5%; }

    @media (max-width: 1024px) {
        .class-history-page .center-data-table-panel {
            padding: 12px 10px;
        }
        .class-history-page .center-data-table-wrap,
        .class-history-page .center-data-table-scroll {
            overflow-x: visible !important;
        }
        .class-history-table th {
            padding: 8px 5px !important;
            font-size: 11.5px !important;
            white-space: normal !important;
            line-height: 1.25 !important;
        }
        .class-history-table tr.ch-participant-row td {
            padding: 8px 5px !important;
            overflow: hidden;
        }
        .class-history-table .col-role { width: 13% !important; }
        .class-history-table .ch-account-column { width: 25% !important; }
        .class-history-table .col-status { width: 14% !important; }
        .class-history-table .col-time { width: 9.5% !important; }
        .class-history-table .col-duration { width: 13% !important; }
        .class-history-table .col-result { width: 16% !important; }
        .class-history-page .rpt-badge,
        .class-history-table .rpt-badge {
            min-width: 0 !important;
            max-width: 100% !important;
            height: auto !important;
            min-height: 24px;
            padding: 3px 6px !important;
            font-size: 11px !important;
            white-space: normal !important;
            line-height: 1.2 !important;
        }
        .class-history-table .center-data-cell-main {
            font-size: 12.5px;
        }
        .class-history-table .center-data-cell-sub {
            font-size: 11.5px;
        }
        .class-history-table .ch-time-cell,
        .class-history-table .ch-duration-cell {
            font-size: 11.5px;
            white-space: normal !important;
        }
    }

    @media (max-width: 767px) {
        .class-history-page .center-data-table-panel {
            padding: 10px 8px;
            border-radius: 12px;
        }
        .class-history-table,
        .class-history-table tbody {
            display: block;
            width: 100% !important;
        }
        .class-history-table thead {
            display: none;
        }
        .class-history-table tr.ch-session-gap {
            display: block;
            height: 12px;
        }
        .class-history-table tr.ch-session-gap td {
            display: none;
        }
        .class-history-table tr.ch-session-row {
            display: block;
            width: 100%;
            overflow: hidden;
        }
        .class-history-table tr.ch-session-row td {
            display: block;
            width: 100% !important;
            border: 1px solid #cbd5e1 !important;
            padding: 9px 10px !important;
        }
        .class-history-table tr.ch-participant-row {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 6px;
            width: 100%;
            padding: 10px;
            border-left: 1px solid #cbd5e1;
            border-right: 1px solid #cbd5e1;
            border-top: none;
            background: #ffffff;
            box-sizing: border-box;
            align-items: stretch;
        }
        .class-history-table tr.ch-participant-row.ch-session-alt {
            background: #f5f7fb;
        }
        .class-history-table tr.ch-participant-row.ch-session-last {
            border-bottom: 1px solid #cbd5e1;
            border-radius: 0 0 8px 8px;
        }
        .class-history-table tr.ch-participant-row td:first-child {
            border-left: 0 !important;
        }
        .class-history-table tr.ch-participant-row td:last-child {
            border-right: 0 !important;
        }
        .class-history-table tr.ch-participant-row td {
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100% !important;
            min-width: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            text-align: left !important;
            max-width: none !important;
            box-sizing: border-box;
            overflow: visible !important;
        }
        .class-history-table tr.ch-participant-row td.cell-role {
            grid-column: 1 / 3;
            grid-row: 1;
            align-items: flex-start;
        }
        .class-history-table tr.ch-participant-row td.cell-account {
            grid-column: 3 / 7;
            grid-row: 1;
        }
        .class-history-table tr.ch-participant-row td.cell-status {
            grid-column: 1 / 4;
            grid-row: 2;
        }
        .class-history-table tr.ch-participant-row td.cell-result {
            grid-column: 4 / 7;
            grid-row: 2;
        }
        .class-history-table tr.ch-participant-row td.cell-join {
            grid-column: 1 / 3;
            grid-row: 3;
        }
        .class-history-table tr.ch-participant-row td.cell-leave {
            grid-column: 3 / 5;
            grid-row: 3;
        }
        .class-history-table tr.ch-participant-row td.cell-duration {
            grid-column: 5 / 7;
            grid-row: 3;
        }
        .class-history-table tr.ch-participant-row td.cell-status,
        .class-history-table tr.ch-participant-row td.cell-result,
        .class-history-table tr.ch-participant-row td.cell-join,
        .class-history-table tr.ch-participant-row td.cell-leave,
        .class-history-table tr.ch-participant-row td.cell-duration {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px;
            padding: 5px 6px !important;
            text-align: center !important;
            align-items: center;
        }
        .class-history-table tr.ch-participant-row td .rpt-badge {
            min-width: 0 !important;
            max-width: 100% !important;
            height: auto !important;
            min-height: 22px;
            padding: 3px 8px !important;
            font-size: 11.5px !important;
            white-space: normal !important;
            word-break: break-word;
            line-height: 1.2 !important;
        }
        .class-history-table tr.ch-participant-row td[data-label]::before {
            content: attr(data-label);
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
            line-height: 1.1;
        }
        .class-history-table tr.ch-participant-row.ch-participant-empty {
            display: block;
        }
    }

</style>
<div class="col-md-12 class-history-page">
    <x-center.page-header
        title="Lịch sử học lớp trực tuyến"
        description="Danh sách học viên đăng ký và tham gia các lớp học trực tuyến"
        icon="fa-calendar"
    >
        <x-slot name="actions">
            <button type="button" id="classHistoryExportBtn" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>Xuất CSV</span>
            </button>
        </x-slot>
    </x-center.page-header>
<x-center.stat-cards :items="[
    ['count' => $summary['total'] ?? 0, 'label' => 'Tổng buổi học', 'icon' => 'video-camera', 'type' => 'danger'],
    ['count' => $summary['students'] ?? 0, 'label' => 'Học viên', 'icon' => 'user', 'type' => 'info'],
    ['count' => $summary['teachers'] ?? 0, 'label' => 'Giảng viên', 'icon' => 'users', 'type' => 'success'],
    ['count' => $summary['participated'] ?? 0, 'label' => 'Đã tham gia', 'icon' => 'check', 'type' => 'purple']
]" />

@php
    $hasActiveFilters = !empty($filters['from']) ||
                        !empty($filters['to']) ||
                        !empty($filters['lhp_id']) ||
                        !empty($filters['trang_thai']) ||
                        !empty($filters['search']) ||
                        (!empty($filters['participant_type']) && $filters['participant_type'] !== $class_history_default_participant_type);

    $classSelectOptions = collect($classes)->map(fn($c) => [
        'value' => (string)$c->id,
        'label' => $c->ten_lop,
        'title' => $c->ten_lop,
        'attributes' => []
    ])->toArray();

    $participantTypeOptions = [
        ['value' => (string)$class_history_participant_types['student'], 'label' => 'Học viên', 'title' => 'Học viên', 'attributes' => []],
        ['value' => (string)$class_history_participant_types['teacher'], 'label' => 'Giảng viên', 'title' => 'Giảng viên', 'attributes' => []],
    ];

    $sortSelectOptions = [
        ['value' => 'recent', 'label' => 'Gần nhất', 'title' => 'Gần nhất', 'attributes' => []],
        ['value' => 'oldest', 'label' => 'Cũ nhất', 'title' => 'Cũ nhất', 'attributes' => []],
    ];

    $statusSelectOptions = collect($class_history_status_options)->map(fn($s) => [
        'value' => (string)$s['value'],
        'label' => $s['label'],
        'title' => $s['label'],
        'attributes' => []
    ])->toArray();
@endphp

<x-center.filter-bar
    action="{{ request()->url() }}"
    id="frmHistory"
    title="Bộ lọc nâng cao"
    :collapsible="true"
    search-name="search"
    search-label="Tìm kiếm"
    :search-value="$filters['search'] ?? ''"
    search-placeholder="Nhập chính xác MSSV, họ tên hoặc lớp..."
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
        <x-center.form-select id="lhpSelect" name="lhp_id" :options="$classSelectOptions" :selected="isset($filters['lhp_id']) ? (string)$filters['lhp_id'] : ''" placeholder="Tất cả lớp" label="Lớp học" class="ch-filter-class" />
        <x-center.form-select id="participantTypeSelect" name="participant_type" :options="$participantTypeOptions" :selected="isset($filters['participant_type']) ? (string)$filters['participant_type'] : ''" placeholder="Tất cả đối tượng" label="Đối tượng" class="ch-filter-participant" />
        <x-center.form-select id="statusSelect" name="trang_thai" :options="$statusSelectOptions" :selected="isset($filters['trang_thai']) ? (string)$filters['trang_thai'] : ''" placeholder="Tất cả trạng thái" label="Trạng thái" />
        <input type="hidden" name="class_search" id="hiddenClassSearch" value="{{ $filters['class_search'] ?? '' }}">
        <input type="hidden" name="sort" id="hiddenSort" value="{{ $filters['sort'] ?? 'recent' }}">
    </x-slot>
</x-center.filter-bar>

<div class="ch-quick-toolbar">
    <div class="ch-search-box">
        <i class="fa fa-search ch-search-icon"></i>
        <input
            type="text"
            id="classSearchInput"
            name="class_search"
            class="ch-search-input"
            placeholder="Nhập chính xác tên hoặc mã lớp..."
            value="{{ $filters['class_search'] ?? '' }}"
            autocomplete="off"
        />
        <button type="button" class="ch-search-clear" id="classSearchClearBtn" title="Xóa tìm kiếm" style="{{ empty($filters['class_search']) ? 'display: none;' : '' }}">
            <i class="fa fa-times"></i>
        </button>
    </div>
    <div class="ch-sort-box">
        <label for="sortSelect" class="ch-sort-label">
            <i class="fa fa-sort-amount-desc"></i> Sắp xếp theo thời gian:
        </label>
        <x-center.form-select
            id="sortSelect"
            name="sort"
            :options="$sortSelectOptions"
            :selected="$filters['sort'] ?? 'recent'"
            :show-placeholder="false"
        />
    </div>
</div>

<div id="classHistoryResults">
    <div class="center-data-table-panel">
        <div class="class-history-panel-heading">
            <div>
                <div class="class-history-panel-title">Dữ liệu chi tiết lịch sử học trực tuyến</div>
                <div class="order-muted">Có {{ number_format($total) }} buổi học theo bộ lọc</div>
            </div>
        </div>

        @if($rows->isEmpty())
            <div class="rpt-empty class-history-empty">
                <i class="fa fa-folder-open-o class-history-empty-icon"></i>
                <h4 class="class-history-empty-title">Không tìm thấy dữ liệu</h4>
                <p class="class-history-empty-message">
                    Không có lịch sử học tập nào khớp với các bộ lọc đang chọn. Vui lòng thay đổi kỳ lọc hoặc từ khóa tìm kiếm.
                </p>
            </div>
        @else
            <x-center.data-table
                min-width="0"
                layout="fixed"
                label="Lịch sử học trực tuyến"
                table-class="class-history-table"
            >
                <x-slot:head>
                    <tr>
                        <th class="col-role" style="text-align: center;">Quyền</th>
                        <th class="ch-account-column">Tài khoản</th>
                        <th class="col-status" style="text-align: center;">Vào lớp</th>
                        <th class="col-time" style="text-align: center;">Giờ vào</th>
                        <th class="col-time" style="text-align: center;">Giờ ra</th>
                        <th class="col-duration" style="text-align: center;">TG tham gia</th>
                        <th class="col-result" style="text-align: center;">Kết quả học</th>
                    </tr>
                </x-slot:head>

                @foreach($rows as $session)
                    @php($alternateSession = (($rows->firstItem() - 1 + $loop->index) % 2) === 1)
                    @if(!$loop->first || $rows->currentPage() > 1)
                        <tr class="ch-session-gap" aria-hidden="true"><td colspan="7"></td></tr>
                    @endif
                    <tr class="ch-session-row {{ $alternateSession ? 'ch-session-alt' : '' }}">
                        <td colspan="7">
                            <div class="ch-session-banner">
                                <div class="ch-session-meta">
                                    <span class="ch-session-id">#{{ $session->center_lhp_id }}</span>
                                    <span class="ch-session-chip"><i class="fa fa-calendar-o"></i> {{ $session->class_date }}</span>
                                    <span class="ch-session-chip"><i class="fa fa-clock-o"></i> {{ $session->session_slot }}</span>
                                    <span class="ch-session-classname" title="{{ $session->class_name }}">{{ $session->class_name }}</span>
                                    @if(!empty($session->recording_url))
                                        <a href="{{ $session->recording_url }}" target="_blank" rel="noopener noreferrer" class="ch-record-link" title="Xem lại bản ghi buổi học">
                                            <i class="fa fa-play-circle"></i> Link record
                                        </a>
                                    @endif
                                </div>
                                <div class="ch-session-actions">
                                    @if($session->session_result === 'Thành công')
                                        <span class="rpt-badge rpt-badge-green">Thành công</span>
                                    @elseif($session->session_result === 'Đang diễn ra')
                                        <span class="rpt-badge rpt-badge-blue">Đang diễn ra</span>
                                    @elseif(!empty($session->session_result) && $session->session_result !== 'Không thành công')
                                        <span class="rpt-badge rpt-badge-gray">{{ $session->session_result }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    @forelse($session->participants as $p)
                        <tr class="ch-participant-row {{ $alternateSession ? 'ch-session-alt' : '' }} {{ $loop->last ? 'ch-session-last' : '' }}">
                            <td class="cell-role" style="text-align: center;">
                                @if($p->role === 'Giảng viên')
                                    <span class="rpt-badge rpt-badge-green">Giảng viên</span>
                                @else
                                    <span class="rpt-badge rpt-badge-blue">Học viên</span>
                                @endif
                            </td>
                            <td class="cell-account">
                                <div class="center-data-cell-main" title="{{ $p->account_name }}">
                                    @if(!empty($p->account_detail_url))
                                        <a href="{{ $p->account_detail_url }}" class="ch-user-link">{{ $p->account_name }}</a>
                                    @else
                                        {{ $p->account_name }}
                                    @endif
                                </div>
                                @if(!empty($p->email))
                                    <div class="center-data-cell-sub" title="{{ $p->email }}">
                                        {{ $p->email }}
                                    </div>
                                @endif
                            </td>
                            <td class="cell-status" data-label="Vào lớp" style="text-align: center;">
                                @if($p->attendance_status === 'Đúng giờ')
                                    <span class="rpt-badge rpt-badge-green">Đúng giờ</span>
                                @elseif($p->attendance_status === 'Vào muộn')
                                    <span class="rpt-badge rpt-badge-yellow">Vào muộn</span>
                                @elseif($p->attendance_status === 'Chưa vào lớp')
                                    <span class="rpt-badge rpt-badge-yellow">Chưa vào lớp</span>
                                @elseif($p->attendance_status === 'Không vào lớp' || $p->attendance_status === 'Không có dữ liệu tham gia')
                                    <span class="rpt-badge rpt-badge-red">Không vào lớp</span>
                                @else
                                    <span class="rpt-badge rpt-badge-gray">Chưa diễn ra</span>
                                @endif
                            </td>
                            <td class="cell-join" data-label="Giờ vào" style="text-align: center;"><span class="ch-time-cell">{{ $p->joined_at ?: '—' }}</span></td>
                            <td class="cell-leave" data-label="Giờ ra" style="text-align: center;"><span class="ch-time-cell">{{ $p->left_at ?: '—' }}</span></td>
                            <td class="cell-duration" data-label="TG tham gia" style="text-align: center;"><span class="ch-duration-cell">{{ $p->duration_label ?: '—' }}</span></td>
                            <td class="cell-result" data-label="Kết quả học" style="text-align: center;">
                                @if($p->learning_result === 'Hoàn thành')
                                    <span class="rpt-badge rpt-badge-green">Hoàn thành</span>
                                @elseif($p->learning_result === 'Không hoàn thành')
                                    <span class="rpt-badge rpt-badge-red">Không hoàn thành</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="ch-participant-row ch-participant-empty ch-session-last {{ $alternateSession ? 'ch-session-alt' : '' }}">
                            <td colspan="7" class="text-muted font-italic" style="padding: 10px 14px; font-size: 12px;">
                                Chưa có dữ liệu học viên/giáo viên tham gia buổi học này.
                            </td>
                        </tr>
                    @endforelse
                @endforeach
            </x-center.data-table>
        @endif
    </div>
    @if($rows->hasMorePages())
        <div id="classHistoryLoadMore" data-next-url="{{ $rows->nextPageUrl() }}" style="padding: 16px; text-align: center; color: #64748b;">Đang tải thêm buổi học...</div>
    @endif
</div>
</div>

<script>
function toggleAdvancedFilters() {
    const form = document.getElementById('frmHistory');
    const button = document.getElementById('recording-filter-toggle');
    const container = document.getElementById('frmHistoryContainer');
    if (!form || !button || !container) {
        return;
    }

    const isExpanded = button.getAttribute('aria-expanded') === 'true';
    button.setAttribute('aria-expanded', String(!isExpanded));
    container.setAttribute('aria-hidden', String(isExpanded));
    form.classList.toggle('is-expanded', !isExpanded);

    if (isExpanded) {
        container.style.maxHeight = '0px';
        container.style.opacity = '0';
    } else {
        container.style.maxHeight = '1000px';
        container.style.opacity = '1';
    }
}

document.addEventListener('DOMContentLoaded', function() {

    let currentAbortController = null;
    let loadMoreObserver = null;
    let loadingMore = false;
    let loadMoreGeneration = 0;
    let searchTimeout = null;

    const form = document.getElementById('frmHistory');

    const fromInput = document.getElementById('fromDateInput');
    const toInput = document.getElementById('toDateInput');
    const errorMsg = document.getElementById('dateValidationError');

    function hasIncompleteDateValue(field) {
        if (field.type !== 'date' || !field.value) {
            return false;
        }

        const match = field.value.match(/^(\d{4})-\d{2}-\d{2}$/);
        return !match || parseInt(match[1], 10) < 1000;
    }

    function isPendingDateInput(field) {
        return field.type === 'date'
            && document.activeElement === field
            && (field.value === '' || hasIncompleteDateValue(field));
    }

    function validateDates() {
        if (!fromInput || !toInput) {
            return true;
        }

        const fromVal = fromInput.value;
        const toVal = toInput.value;

        if (hasIncompleteDateValue(fromInput) || hasIncompleteDateValue(toInput)) {
            if (errorMsg) {
                errorMsg.style.display = 'none';
            }
            fromInput.closest('.recording-field')?.classList.remove('has-error');
            toInput.closest('.recording-field')?.classList.remove('has-error');
            return false;
        }

        if (fromVal && toVal) {
            const fromYear = parseInt(fromVal.split('-')[0], 10);
            const toYear = parseInt(toVal.split('-')[0], 10);
            if (fromYear < 1000 || toYear < 1000) {
                if (errorMsg) {
                    errorMsg.style.display = 'none';
                }
                fromInput.closest('.recording-field')?.classList.remove('has-error');
                toInput.closest('.recording-field')?.classList.remove('has-error');
                return true;
            }
        }

        if (fromVal && toVal && fromVal > toVal) {
            if (errorMsg) {
                errorMsg.style.display = 'block';
            }
            fromInput.closest('.recording-field')?.classList.add('has-error');
            toInput.closest('.recording-field')?.classList.add('has-error');
            return false;
        } else {
            if (errorMsg) {
                errorMsg.style.display = 'none';
            }
            fromInput.closest('.recording-field')?.classList.remove('has-error');
            toInput.closest('.recording-field')?.classList.remove('has-error');
            return true;
        }
    }



    if (form) {
        if (fromInput && toInput) {
            fromInput.addEventListener('change', function() {
                validateDates();
            });

            toInput.addEventListener('change', function() {
                validateDates();
            });

        }

        form.addEventListener('submit', function(event) {
            event.preventDefault();
            loadData();
        });
    }

    const filterToggle = document.getElementById('recording-filter-toggle');
    if (filterToggle) {
        filterToggle.addEventListener('click', toggleAdvancedFilters);
    }

    function syncFilterFormFromUrl(url) {
        if (!form) {
            return;
        }

        const params = new URL(url, window.location.origin).searchParams;
        const fields = ['from', 'to', 'lhp_id', 'search', 'participant_type', 'trang_thai', 'class_search', 'sort'];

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
            if (field.type === 'date') {
                field.removeAttribute('min');
                field.removeAttribute('max');
            }
        });

        const classSearchInput = document.getElementById('classSearchInput');
        const classSearchClearBtn = document.getElementById('classSearchClearBtn');
        if (classSearchInput) {
            const classVal = params.get('class_search') || '';
            classSearchInput.value = classVal;
            if (classSearchClearBtn) {
                classSearchClearBtn.style.display = classVal ? 'block' : 'none';
            }
        }

        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.value = params.get('sort') || 'recent';
            window.CenterFormSelect?.sync(sortSelect);
        }

        validateDates();
    }

    function getLoadingTarget() {
        const results = document.querySelector('#classHistoryResults');

        return results ? (results.querySelector('.center-data-table-panel') || results.querySelector('.order-panel') || results) : null;
    }

    function setResultsLoading(isLoading) {
        const target = getLoadingTarget();
        if (!target) {
            return;
        }

        target.style.opacity = isLoading ? '0.5' : '1';

        const oldOverlay = target.querySelector('.ch-loading-overlay');
        if (!isLoading) {
            oldOverlay?.remove();
            return;
        }

        if (window.getComputedStyle(target).position === 'static') {
            target.style.position = 'relative';
        }

        if (!oldOverlay) {
            const overlay = document.createElement('div');
            overlay.className = 'ch-loading-overlay';
            overlay.innerHTML = '<div class="ch-spinner"></div>';
            target.appendChild(overlay);
        }
    }

    function removeErrorBanner() {
        const container = document.querySelector('.class-history-page');
        const oldBanner = container ? container.querySelector('.ch-error-banner') : null;
        oldBanner?.remove();
    }

    function showLoadError(error, retryUrl) {
        const container = document.querySelector('.class-history-page');
        const results = document.querySelector('#classHistoryResults');
        if (!container) {
            return;
        }

        removeErrorBanner();

        const banner = document.createElement('div');
        banner.className = 'ch-error-banner';
        banner.setAttribute('role', 'alert');

        const message = document.createElement('span');
        message.textContent = `Không thể tải dữ liệu (${error.message}). Vui lòng thử lại.`;

        const retryButton = document.createElement('button');
        retryButton.type = 'button';
        retryButton.className = 'ch-retry-btn';
        retryButton.textContent = 'Thử lại';
        retryButton.addEventListener('click', function() {
            loadData(retryUrl, 'none');
        });

        banner.appendChild(message);
        banner.appendChild(retryButton);

        if (results) {
            container.insertBefore(banner, results);
        } else {
            container.appendChild(banner);
        }
    }

    const resetButton = form ? form.querySelector('.center-filter-btn-reset') : null;
    if (resetButton) {
        resetButton.addEventListener('click', function(e) {
            e.preventDefault();
            const resetUrl = this.getAttribute('href');
            syncFilterFormFromUrl(resetUrl);
            loadData(resetUrl, 'push');
        });
    }

    const exportButton = document.getElementById('classHistoryExportBtn');
    if (exportButton) {
        exportButton.addEventListener('click', function(event) {
            event.preventDefault();
            exportCsv();
        });
    }

    const classSearchInput = document.getElementById('classSearchInput');
    const classSearchClearBtn = document.getElementById('classSearchClearBtn');
    const sortSelect = document.getElementById('sortSelect');

    if (classSearchInput) {
        classSearchInput.addEventListener('input', function() {
            const val = this.value.trim();
            if (classSearchClearBtn) {
                classSearchClearBtn.style.display = val ? 'block' : 'none';
            }
            const hiddenClassSearch = document.getElementById('hiddenClassSearch');
            if (hiddenClassSearch) {
                hiddenClassSearch.value = val;
            }
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                loadData();
            }, 350);
        });

        classSearchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimeout);
                loadData();
            }
        });
    }

    if (classSearchClearBtn) {
        classSearchClearBtn.addEventListener('click', function() {
            if (classSearchInput) {
                classSearchInput.value = '';
                this.style.display = 'none';
                const hiddenClassSearch = document.getElementById('hiddenClassSearch');
                if (hiddenClassSearch) {
                    hiddenClassSearch.value = '';
                }
                loadData();
            }
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const hiddenSort = document.getElementById('hiddenSort');
            if (hiddenSort) {
                hiddenSort.value = this.value;
            }
            loadData();
        });
    }

    function loadData(url = null, historyAction = 'push') {
        if (!validateDates()) {
            return;
        }

        loadMoreGeneration++;
        loadMoreObserver?.disconnect();
        loadMoreObserver = null;
        loadingMore = false;

        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }

        let fetchUrl = url;

        if (!fetchUrl) {
            const formData = new FormData(form);
            const classSearchVal = document.getElementById('classSearchInput')?.value?.trim();
            const sortVal = document.getElementById('sortSelect')?.value;
            if (classSearchVal) {
                formData.set('class_search', classSearchVal);
            } else {
                formData.delete('class_search');
            }
            if (sortVal) {
                formData.set('sort', sortVal);
            }
            const params = new URLSearchParams(formData);
            fetchUrl = `${window.location.pathname}?${params.toString()}`;
        }

        if (currentAbortController) {
            currentAbortController.abort();
        }
        currentAbortController = new AbortController();
        const signal = currentAbortController.signal;

        removeErrorBanner();
        setResultsLoading(true);

        fetch(fetchUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: signal
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Response not OK');
            }
            return response.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newResults = doc.querySelector('#classHistoryResults');
            if (!newResults) {
                throw new Error('Dữ liệu phản hồi không hợp lệ.');
            }

            const currentResults = document.querySelector('#classHistoryResults');
            if (currentResults) {
                currentResults.innerHTML = newResults.innerHTML;
            }

            setResultsLoading(false);
            observeLoadMore();

            if (historyAction === 'push') {
                window.history.pushState({}, '', fetchUrl);
            } else if (historyAction === 'replace') {
                window.history.replaceState({}, '', fetchUrl);
            }
        })
        .catch(error => {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Error loading data:', error);

            setResultsLoading(false);
            showLoadError(error, fetchUrl);
        });
    }

    function observeLoadMore() {
        loadMoreObserver?.disconnect();
        const sentinel = document.getElementById('classHistoryLoadMore');
        if (!sentinel) {
            loadMoreObserver = null;
            return;
        }

        loadMoreObserver = new IntersectionObserver(function(entries) {
            if (!entries[0].isIntersecting || loadingMore) {
                return;
            }

            const nextUrl = sentinel.dataset.nextUrl;
            if (!nextUrl) {
                return;
            }

            loadingMore = true;
            const generation = loadMoreGeneration;
            fetch(nextUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Response not OK');
                    }
                    return response.text();
                })
                .then(html => {
                    if (generation !== loadMoreGeneration) {
                        return;
                    }

                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newRows = doc.querySelector('#classHistoryResults .class-history-table tbody');
                    const currentRows = document.querySelector('#classHistoryResults .class-history-table tbody');
                    if (!newRows || !currentRows) {
                        throw new Error('Dữ liệu phản hồi không hợp lệ.');
                    }

                    currentRows.append(...newRows.children);
                    const nextSentinel = doc.getElementById('classHistoryLoadMore');
                    if (nextSentinel) {
                        sentinel.dataset.nextUrl = nextSentinel.dataset.nextUrl;
                    } else {
                        sentinel.remove();
                        loadMoreObserver?.disconnect();
                    }
                })
                .catch(error => {
                    if (generation === loadMoreGeneration) {
                        sentinel.textContent = 'Không tải được dữ liệu. Nhấn để thử lại.';
                        sentinel.style.cursor = 'pointer';
                        sentinel.onclick = function() {
                            sentinel.onclick = null;
                            sentinel.textContent = 'Đang tải thêm buổi học...';
                            loadingMore = false;
                            observeLoadMore();
                        };
                        loadMoreObserver?.disconnect();
                    }
                })
                .finally(() => {
                    if (generation === loadMoreGeneration) {
                        loadingMore = false;
                        if (sentinel.isConnected && !sentinel.onclick) {
                            observeLoadMore();
                        }
                    }
                });
        }, { rootMargin: '300px' });
        loadMoreObserver.observe(sentinel);
    }

    observeLoadMore();

    function exportCsv() {
        const formData = new FormData(form);
        const classSearchVal = document.getElementById('classSearchInput')?.value?.trim();
        const sortVal = document.getElementById('sortSelect')?.value;
        if (classSearchVal) {
            formData.set('class_search', classSearchVal);
        } else {
            formData.delete('class_search');
        }
        if (sortVal) {
            formData.set('sort', sortVal);
        }
        const params = new URLSearchParams(formData);
        params.set('export', 'csv');
        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    window.addEventListener('popstate', function() {
        syncFilterFormFromUrl(window.location.href);
        loadData(window.location.href, 'none');
    });

});
</script>
@stop

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<style>
.student-results-page .sr-stat-total {
    color: var(--primary-color, #1E3A8A);
}
.order-stats {
    margin-top: 16px;
    margin-bottom: 20px;
}
.order-stat-card {
    flex: 1 1 180px;
    min-width: 180px;
    background: #ffffff;
    border-radius: 14px;
    padding: 16px 20px;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    transition: all 0.2s ease;
}
.order-stat-card:hover {
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px -2px rgba(0, 0, 0, 0.05);
}
.order-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.order-stat-card h3 {
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 2px 0;
    color: #0f172a;
    line-height: 1.2;
}
.order-stat-card p {
    font-size: 11px;
    color: #64748b;
    margin: 0;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.dv-filter {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}
.dv-filter-form {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    margin: 0 !important;
    padding: 0 !important;
}
.dv-filter-item {
    flex: 1;
    min-width: 150px;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
}
.dv-filter-item.search-item {
    flex: 1.5;
    min-width: 180px;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
}
.dv-input-group {
    position: relative;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    height: 42px !important;
    margin: 0 !important;
}
.dv-input-group i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.dv-form-control {
    width: 100%;
    height: 42px !important;
    line-height: 40px !important;
    padding: 0 14px !important;
    border-radius: 10px;
    border: 1px solid #cbd5e1 !important;
    font-size: 13px;
    color: #1e293b;
    background-color: #ffffff !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
    outline: none;
}
.dv-form-control:hover {
    border-color: #94a3b8 !important;
}
.dv-form-control:focus {
    outline: none !important;
    border-color: #94a3b8 !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
}
.dv-input-group .dv-form-control {
    padding-left: 36px !important;
}
select.dv-form-control {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%252364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 14px;
    padding-left: 36px !important;
    padding-right: 28px !important;
    cursor: pointer;
    height: 42px !important;
    line-height: 40px !important;
}
.dv-filter .center-form-select {
    width: 100% !important;
    height: 42px !important;
    margin: 0 !important;
}
.dv-filter .center-form-select__button {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    height: 42px !important;
    line-height: 1.2 !important;
    padding: 0 14px !important;
    border-radius: 10px !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 13px !important;
    color: #1e293b !important;
    background-color: #ffffff !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    transition: all 0.2s ease !important;
}
.dv-filter .center-form-select__button:hover {
    border-color: #94a3b8 !important;
}
.dv-filter .center-form-select__button span {
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    display: inline-block !important;
    max-width: calc(100% - 18px) !important;
    line-height: 1.2 !important;
}
.dv-filter .center-form-select.is-open .center-form-select__button,
.dv-filter .center-form-select__button:focus {
    border-color: #94a3b8 !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
}
.dv-filter-btn-group {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    height: 42px !important;
    margin: 0 !important;
    padding: 0 !important;
    align-self: center !important;
}
.dv-btn-filter {
    height: 42px !important;
    line-height: 1 !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #ffffff !important;
    border: none !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    cursor: pointer;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
}
.dv-btn-filter:hover {
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
    color: #ffffff !important;
}
.dv-btn-filter:focus,
.dv-btn-filter:active {
    outline: none !important;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2) !important;
    transform: none !important;
}
.dv-btn-reset:focus,
.dv-btn-reset:active {
    outline: none !important;
    transform: none !important;
}
.dv-btn-reset {
    height: 42px !important;
    line-height: 1 !important;
    padding: 0 16px !important;
    background: #f1f5f9;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    text-decoration: none !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
    cursor: pointer;
}
.dv-btn-filter i,
.dv-btn-reset i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    margin: 0 !important;
    font-size: 13px !important;
}
.dv-btn-filter span,
.dv-btn-reset span {
    display: inline-flex !important;
    align-items: center !important;
    line-height: 1 !important;
    margin: 0 !important;
}
.dv-btn-reset:hover {
    background: #e2e8f0;
    color: #334155 !important;
    text-decoration: none !important;
    border-color: #cbd5e1 !important;
}
@media (max-width: 768px) {
    .dv-filter {
        padding: 14px;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .dv-filter-form {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .dv-filter-item,
    .dv-filter-item.search-item {
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }
    .dv-filter-btn-group {
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
        display: flex !important;
        gap: 8px !important;
    }
    .dv-btn-filter,
    .dv-btn-reset {
        flex: 1 1 100% !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        padding: 0 16px !important;
    }
    .order-stat-card {
        flex: 1 1 140px !important;
        min-width: 140px !important;
    }
}
@media (max-width: 480px) {
    .order-stat-card {
        flex: 1 1 100% !important;
        min-width: 100% !important;
    }
}
.order-panel {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}
.order-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    flex-wrap: wrap;
    gap: 12px;
}
.order-panel-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.order-panel-subtitle {
    font-size: 12px;
    color: #64748b;
    font-weight: 400;
}
.order-view-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    padding: 3px;
    height: 42px;
    box-sizing: border-box;
    border-radius: 999px;
    border: 1.5px solid var(--primary-color, #1E3A8A);
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
    gap: 0;
}
.order-switch-pill {
    position: absolute;
    top: 3px;
    left: 3px;
    height: calc(100% - 6px);
    width: 0;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), width 0.3s ease;
    z-index: 1;
    pointer-events: none;
}
.order-switch-btn {
    border: none;
    background: transparent !important;
    height: 34px;
    padding: 0 18px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    line-height: 1;
    position: relative;
    z-index: 2;
    transition: color 0.25s ease;
    box-shadow: none !important;
    margin: 0;
}
.order-switch-btn i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    line-height: 1;
}
.order-switch-btn:hover {
    color: var(--primary-color, #1E3A8A);
}
.order-switch-btn.active {
    color: #ffffff !important;
}
.order-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
    color: #c2410c;
    margin-bottom: 14px;
}
.rpt-table-wrap {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    border-radius: 12px !important;
    border: 1px solid #e2e8f0 !important;
    width: 100% !important;
    background: #ffffff !important;
}
.rpt-table {
    width: 100% !important;
    border-collapse: collapse !important;
    font-size: 13px !important;
    min-width: 700px;
}
.rpt-table thead th {
    background: #f8fafc !important;
    color: #475569 !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    padding: 13px 16px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    border-top: none !important;
    white-space: nowrap !important;
}
.rpt-table tbody td {
    padding: 14px 16px !important;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
    color: #334155 !important;
    font-size: 13px !important;
}
.rpt-table tbody tr:last-child td {
    border-bottom: none !important;
}
.rpt-table tbody tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.015) !important;
}
.order-mobile-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
@media (max-width: 1024px) {
    .order-mobile-cards { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .order-mobile-cards { grid-template-columns: 1fr; }
}
.order-card-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.2s ease;
}
.order-card-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transform: translateY(-2px);
}
.order-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}
.order-card-title {
    font-weight: 700;
    font-size: 15px;
    color: #0f172a;
    margin-top: 4px;
}
.order-card-info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px 0;
    font-size: 13px;
}
.order-card-label {
    color: #64748b;
    font-weight: 500;
}
.center-pagination-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px 20px;
    margin-top: 24px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    width: 100%;
    box-sizing: border-box;
    flex-wrap: wrap;
}
.center-pagination-info {
    font-size: 13.5px;
    color: #64748b;
    font-weight: 600;
}
.center-pagination {
    display: flex;
    align-items: center;
    gap: 10px !important;
    margin: 0;
    padding: 0;
}
.center-pagination-arrow,
.center-pagination-num {
    min-width: 38px;
    height: 38px;
    padding: 0 10px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    text-decoration: none !important;
    transition: all 0.2s ease;
    cursor: pointer;
    user-select: none;
    box-sizing: border-box;
    outline: none;
}
.center-pagination-arrow:hover,
.center-pagination-num:hover {
    border-color: var(--primary-color, #1E3A8A);
    color: var(--primary-color, #1E3A8A);
    background: #fff7f7;
}
.center-pagination-num.active {
    background: var(--primary-color, #1E3A8A) !important;
    border-color: var(--primary-color, #1E3A8A) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
}
.center-pagination-arrow.disabled {
    color: #cbd5e1 !important;
    background: #f8fafc !important;
    border-color: #f1f5f9 !important;
    pointer-events: none;
    cursor: not-allowed;
}
.center-pagination-ellipsis {
    min-width: 28px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-weight: 700;
    font-size: 13px;
    user-select: none;
}
.student-results-page code,
.center-student-code {
    background-color: #f1f5f9 !important;
    color: #475569 !important;
    font-size: 12px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid #cbd5e1 !important;
    font-family: Menlo, Monaco, Consolas, "Courier New", monospace;
    display: inline-block;
    line-height: 1.4;
}
.student-results-page .sr-col-center {
    text-align: center !important;
    vertical-align: middle !important;
}
.student-results-page .sr-col-center .rpt-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
}
.student-results-page .sr-btn-view {
    width: 32px;
    height: 32px;
    padding: 0;
    margin: 0;
    border: none;
    border-radius: 8px;
    background: #eff6ff;
    color: #3b82f6;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    transition: all .15s ease;
}
.student-results-page .sr-btn-view:hover {
    background: #dbeafe;
    color: #1e40af;
    transform: translateY(-1px);
}
.sr-modal .modal-dialog {
    margin: 10vh auto;
}
.sr-modal .modal-content {
    border-radius: 14px !important;
    overflow: hidden;
    border: none !important;
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.28) !important;
}
.sr-modal .modal-header {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: none !important;
    padding: 16px 20px !important;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%) !important;
}
.sr-modal .modal-header .modal-title {
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #fff !important;
    margin: 0 !important;
    line-height: 1.4;
    flex: 1;
}
.sr-modal .modal-footer {
    border-top: 1px solid #e2e8f0 !important;
    padding: 12px 20px !important;
}
.sr-modal .sr-btn-close {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%) !important;
    color: #fff !important;
    border: none !important;
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
}
.sr-modal .sr-btn-close:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%) !important;
    color: #fff !important;
}
.sr-modal .sr-empty-name {
    color: #94a3b8;
}
.sr-modal .sr-detail-pagination {
    margin-top: 16px;
    padding: 12px 0 0;
    display: none;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.sr-modal .sr-detail-pagination.is-visible {
    display: flex;
}
.sr-modal .sr-detail-pagination-meta {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
}
.sr-modal .sr-detail-pagination-controls {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.sr-modal .sr-page-btn {
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.sr-modal .sr-page-btn:hover {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.05);
    border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    color: var(--primary-color, #1E3A8A);
}
.sr-modal .sr-page-btn.is-active {
    background: var(--primary-color, #1E3A8A);
    border-color: transparent;
    color: #fff;
}
</style>
<div class="col-md-12 student-results-page">
    <x-center.page-header
        :title="$studentResultsTitle"
        :description="$studentResultsSubtitle"
        icon="fa-graduation-cap"
    >
        <x-slot name="actions">
            <button type="button" id="btnExportExcel" class="center-page-header-btn">
                <i class="fa fa-download"></i> <span>{{ $studentResultsExportLabel }}</span>
            </button>
        </x-slot>
    </x-center.page-header>
    @php
        $statCards = [
            [
                'label' => $studentResultsStatTotal,
                'count' => $stats['total'] ?? 0,
                'type' => 'primary',
                'icon' => 'fa-users',
            ],
            [
                'label' => $studentResultsStatAvgScore,
                'count' => $stats['avg_score'] ?? '0.0',
                'type' => 'warning',
                'icon' => 'fa-star',
            ],
            [
                'label' => $studentResultsStatPassed,
                'count' => $stats['passed'] ?? 0,
                'type' => 'success',
                'icon' => 'fa-check-circle-o',
            ],
            [
                'label' => $studentResultsStatFailed,
                'count' => $stats['failed'] ?? 0,
                'type' => 'danger',
                'icon' => 'fa-times-circle-o',
            ],
            [
                'label' => $studentResultsStatPassRate,
                'count' => $stats['pass_rate'] ?? '0%',
                'type' => 'info',
                'icon' => 'fa-pie-chart',
            ],
        ];
    @endphp
    <div class="order-stats">
        <x-center.stat-cards :items="$statCards" />
    </div>

    <div class="dv-filter">
        <form method="GET" action="/admincp/center/bao-cao/kq-hoc-tap" class="dv-filter-form" id="filter-form">
            <input type="hidden" name="view_mode" id="viewModeInput" value="{{ request('view_mode', 'table') }}">
            <div class="dv-filter-item search-item">
                <div class="dv-input-group">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search" id="clientSearchInput" value="{{ $filters['search'] ?? request('search') }}" class="dv-form-control" placeholder="{{ $studentResultsSearchPlaceholder }}">
                </div>
            </div>

            <div class="dv-filter-item">
                <x-center.form-select
                    id="lhpSelect"
                    name="lhp_id"
                    :options="$classSelectOptions"
                    :selected="(string)($filters['lhp_id'] ?? request('lhp_id', ''))"
                    placeholder="Tất cả lớp học"
                />
            </div>

            <div class="dv-filter-item">
                <x-center.form-select
                    id="sortProgramCount"
                    name="sort"
                    :options="$sortSelectOptions"
                    :selected="(string)($filters['sort'] ?? request('sort', ''))"
                    placeholder="Sắp xếp"
                />
            </div>

            <div class="dv-filter-btn-group">
                <button type="submit" class="dv-btn-filter">
                    <i class="fa fa-filter"></i> <span>Lọc</span>
                </button>
                <a href="/admincp/center/bao-cao/kq-hoc-tap?view_mode={{ request('view_mode', 'table') }}" class="dv-btn-reset" id="btnReset">
                    <i class="fa fa-refresh"></i> <span>Đặt lại</span>
                </a>
            </div>
        </form>
    </div>
    <div class="order-panel" id="studentResultsPanel">
        <div class="order-panel-header">
            <div>
                <div class="order-panel-title">
                    <i class="fa fa-list-ul" style="color:var(--primary-color, #1E3A8A)"></i>
                    Danh sách kết quả học tập
                </div>
                <div class="order-panel-subtitle">Hiển thị {{ number_format(count($rows)) }} kết quả tìm kiếm theo bộ lọc</div>
            </div>

            <div class="order-view-switcher">
                <div class="order-switch-pill" id="orderSwitchPill"></div>
                <button type="button" class="order-switch-btn" id="btnSwitchCard" onclick="switchStudentResultsView('card')" title="Xem dạng Thẻ">
                    <i class="fa fa-th-large"></i> Thẻ
                </button>
                <button type="button" class="order-switch-btn" id="btnSwitchTable" onclick="switchStudentResultsView('table')" title="Xem dạng Bảng">
                    <i class="fa fa-table"></i> Bảng
                </button>
            </div>
        </div>

        @if($rows->isEmpty())
            <div class="rpt-empty">
                <i class="fa fa-inbox"></i>{{ $studentResultsEmptyMessage }}
            </div>
        @else
            <div id="studentResultsCardGrid" class="order-mobile-cards" style="display: none;">
                @foreach($rows as $index => $row)
                    <div class="order-card-item sr-card-item"
                         data-program-count="{{ (int) $row->so_chuong_trinh }}"
                         data-highest-score="{{ $row->diem_cao_nhat === null ? '' : $row->diem_cao_nhat }}"
                         data-masv="{{ e($row->masv) }}"
                         data-hoten="{{ e($row->ho_ten) }}">
                        <div class="order-card-header">
                            <div>
                                <x-center.student-code :code="$row->masv" />
                                <div class="order-card-title">{{ $row->ho_ten }}</div>
                            </div>
                            <div>
                                <button type="button"
                                        class="sr-btn-view btn-open-detail"
                                        data-modal-id="{{ $row->modal_id }}"
                                        title="{{ $studentResultsDetailButton }}">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="order-card-body">
                            <div class="order-card-info-row">
                                <span class="order-card-label">Số chương trình:</span>
                                <span class="rpt-badge" style="background:#e0f2fe;color:#0284c7;border:none;">
                                    {{ $row->so_chuong_trinh }}
                                </span>
                            </div>
                            <div class="order-card-info-row">
                                <span class="order-card-label">Điểm cao nhất:</span>
                                <strong style="color:{{ $row->diem_cao_nhat_color }}">
                                    {{ $row->diem_cao_nhat_display }}
                                </strong>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="order-table-scroll-hint" id="srTableScrollHint">
                <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <x-center.data-table
                id="studentResultsTableWrap"
                table-id="mainStudentTable"
                min-width="800"
                layout="auto"
                label="Danh sách kết quả học tập"
            >
                <x-slot:head>
                    <tr>
                        @foreach($studentResultsTableColumns as $columnIndex => $column)
                            <th @if(in_array($columnIndex, [3, 4, 5], true)) class="sr-col-center" @endif>{{ $column }}</th>
                        @endforeach
                    </tr>
                </x-slot:head>
                @foreach($rows as $index => $row)
                    <tr data-program-count="{{ (int) $row->so_chuong_trinh }}"
                        data-highest-score="{{ $row->diem_cao_nhat === null ? '' : $row->diem_cao_nhat }}"
                        data-masv="{{ e($row->masv) }}"
                        data-hoten="{{ e($row->ho_ten) }}">
                        <td class="sr-stt">{{ $index + 1 }}</td>
                        <td><x-center.student-code :code="$row->masv" /></td>
                        <td>{{ $row->ho_ten }}</td>
                        <td class="sr-col-center">
                            <span class="rpt-badge" style="background:#e0f2fe;color:#0284c7;border:none;">
                                {{ $row->so_chuong_trinh }}
                            </span>
                        </td>
                        <td class="sr-col-center">
                            <strong style="color:{{ $row->diem_cao_nhat_color }}">
                                {{ $row->diem_cao_nhat_display }}
                            </strong>
                        </td>
                        <td class="sr-col-center">
                            <button type="button"
                                    class="sr-btn-view btn-open-detail"
                                    data-modal-id="{{ $row->modal_id }}"
                                    title="{{ $studentResultsDetailButton }}">
                                <i class="fa fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </div>

    @if(!$rows->isEmpty())
        <div id="paginationContainer" class="center-pagination-wrapper" style="display: none;">
            <div class="center-pagination-info" id="paginationMeta"></div>
            <div class="center-pagination" id="paginationControls"></div>
        </div>
    @endif
</div>

@foreach($rows as $row)
    <div class="modal fade sr-modal"
         id="{{ $row->modal_id }}"
         tabindex="-1"
         role="dialog"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $studentResultsDetailTitlePrefix }} - {{ $row->ho_ten }} ({{ $row->masv }})
                    </h5>
                </div>
                <div class="modal-body">
                    <x-center.data-table min-width="600" layout="auto" label="Chi tiết chương trình học" table-class="sr-detail-table">
                        <x-slot:head>
                            <tr>
                                @foreach($studentResultsDetailColumns as $column)
                                    <th>{{ $column }}</th>
                                @endforeach
                            </tr>
                        </x-slot:head>
                        @foreach($row->chi_tiet as $detail)
                            <tr>
                                <td>
                                    @if($detail->ten_khoa_hoc === $studentResultsEmptyValue)
                                        <span class="sr-empty-name">{{ $detail->ten_khoa_hoc }}</span>
                                    @else
                                        {{ $detail->ten_khoa_hoc }}
                                    @endif
                                </td>
                                <td>
                                    @if($detail->ten_chuong_trinh_hoc === $studentResultsEmptyValue)
                                        <span class="sr-empty-name">{{ $detail->ten_chuong_trinh_hoc }}</span>
                                    @else
                                        {{ $detail->ten_chuong_trinh_hoc }}
                                    @endif
                                </td>
                                <td>
                                    <strong style="color:{{ $detail->diem_cuoi_ky_color }}">
                                        {{ $detail->diem_cuoi_ky_display }}
                                    </strong>
                                </td>
                                <td>
                                    @if($detail->has_score)
                                        <span class="rpt-badge {{ $detail->result_status_badge_class }}">
                                            {{ $detail->result_status_label }}
                                        </span>
                                    @else
                                        <span style="color:#94a3b8">{{ $studentResultsEmptyValue }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </x-center.data-table>
                    <div class="sr-detail-pagination">
                        <div class="sr-detail-pagination-meta"></div>
                        <div class="sr-detail-pagination-controls"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="sr-btn-close btn-close-modal">
                        <i class="fa fa-times"></i> {{ $studentResultsCloseLabel }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('scripts')
@parent

<script>
    $(document).ready(function () {
        const {
            pageSize,
            detailPageSize,
            exportFilename,
            sortProgramDesc,
            sortProgramAsc,
            sortScoreDesc,
            sortScoreAsc
        } = @json($studentResultsJsConstants);
        let currentPage = 1;

        function parseSortValue(raw) {
            if (raw === '' || raw === null || typeof raw === 'undefined') {
                return null;
            }

            const value = parseFloat(raw);

            return Number.isNaN(value) ? null : value;
        }

        function compareNullable(a, b, direction) {
            if (a === null && b === null) {
                return 0;
            }

            if (a === null) {
                return 1;
            }

            if (b === null) {
                return -1;
            }

            return direction === 'desc' ? b - a : a - b;
        }

        function updateSwitchPill(activeBtn) {
            const pill = document.getElementById('orderSwitchPill');
            const switcher = document.querySelector('.order-view-switcher');

            if (!pill || !switcher || !activeBtn) return;

            const switcherRect = switcher.getBoundingClientRect();
            const btnRect = activeBtn.getBoundingClientRect();

            const leftOffset = btnRect.left - switcherRect.left - 3;
            const width = btnRect.width;

            pill.style.width = width + 'px';
            pill.style.transform = 'translateX(' + leftOffset + 'px)';
        }

        function checkTableScrollHint() {
            const hintEl = document.getElementById('srTableScrollHint');
            const tableWrap = document.getElementById('studentResultsTableWrap');
            const btnTable = document.getElementById('btnSwitchTable');

            if (!hintEl || !tableWrap || !btnTable) return;

            const isTableActive = btnTable.classList.contains('active');
            const hasHorizontalScroll = tableWrap.scrollWidth > tableWrap.clientWidth + 5;

            if (isTableActive && hasHorizontalScroll) {
                hintEl.style.display = 'flex';
            } else {
                hintEl.style.display = 'none';
            }
        }

        window.switchStudentResultsView = function (mode) {
            const cardEl = document.getElementById('studentResultsCardGrid');
            const tableWrap = document.getElementById('studentResultsTableWrap');
            const btnCard = document.getElementById('btnSwitchCard');
            const btnTable = document.getElementById('btnSwitchTable');

            if (!cardEl || !tableWrap) return;

            const targetBtn = mode === 'card' ? btnCard : btnTable;

            if (mode === 'card') {
                cardEl.style.display = 'grid';
                tableWrap.style.display = 'none';

                if (btnCard) btnCard.classList.add('active');
                
                if (btnTable) btnTable.classList.remove('active');
            } else {
                cardEl.style.display = 'none';
                tableWrap.style.display = 'block';

                if (btnTable) btnTable.classList.add('active');
                
                if (btnCard) btnCard.classList.remove('active');
            }

            if (targetBtn) {
                updateSwitchPill(targetBtn);
            }

            const viewInput = document.getElementById('viewModeInput');
            
            if (viewInput) {
                viewInput.value = mode;
            }

            localStorage.setItem('sr_view_mode', mode);
            checkTableScrollHint();
        };

        function renderTable() {
            const $tbody = $('#mainStudentTable > tbody');
            const $cardGrid = $('#studentResultsCardGrid');
            const keyword = ($('#clientSearchInput').val() || '').toLowerCase().trim();
            const sortOrder = $('#sortProgramCount').val();
            const rows = $tbody.children('tr').get();
            const cards = $cardGrid.children('.order-card-item').get();

            const compareFn = function (a, b) {
                if (!sortOrder) {
                    const masvA = ($(a).data('masv') || '').toString();
                    const masvB = ($(b).data('masv') || '').toString();

                    return masvA.localeCompare(masvB, 'vi', {numeric: true});
                }

                const programA = parseSortValue($(a).attr('data-program-count'));
                const programB = parseSortValue($(b).attr('data-program-count'));
                const scoreA = parseSortValue($(a).attr('data-highest-score'));
                const scoreB = parseSortValue($(b).attr('data-highest-score'));

                if (sortOrder === sortProgramDesc) {
                    return compareNullable(programA, programB, 'desc');
                }

                if (sortOrder === sortProgramAsc) {
                    return compareNullable(programA, programB, 'asc');
                }

                if (sortOrder === sortScoreDesc) {
                    return compareNullable(scoreA, scoreB, 'desc');
                }

                if (sortOrder === sortScoreAsc) {
                    return compareNullable(scoreA, scoreB, 'asc');
                }

                return 0;
            };

            rows.sort(compareFn);
            cards.sort(compareFn);

            $.each(rows, function (_index, row) {
                $tbody.append(row);
            });
            $.each(cards, function (_index, card) {
                $cardGrid.append(card);
            });

            const filteredPairs = [];
            $.each(rows, function (i, row) {
                const card = cards[i];
                const masv = ($(row).data('masv') || '').toString().toLowerCase();
                const hoten = ($(row).data('hoten') || '').toString().toLowerCase();
                const matched = !keyword || masv.indexOf(keyword) > -1 || hoten.indexOf(keyword) > -1;

                if (matched) {
                    filteredPairs.push({row: row, card: card});
                } else {
                    $(row).hide();
                    
                    if (card) $(card).hide();
                }
            });

            const totalItems = filteredPairs.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIndex = (currentPage - 1) * pageSize;
            const endIndex = startIndex + pageSize;
            let stt = 1;

            $.each(filteredPairs, function (index, pair) {
                $(pair.row).find('.sr-stt').text(stt++);

                if (index >= startIndex && index < endIndex) {
                    $(pair.row).show();
                    
                    if (pair.card) $(pair.card).show();
                } else {
                    $(pair.row).hide();
                    
                    if (pair.card) $(pair.card).hide();
                }
            });

            renderPagination(totalItems, totalPages);
            checkTableScrollHint();
        }

        function renderPagination(totalItems, totalPages) {
            const $container = $('#paginationContainer');
            const $meta = $('#paginationMeta');
            const $controls = $('#paginationControls');

            $controls.empty();

            if (totalItems <= pageSize) {
                $container.hide();
                $meta.text('');

                return;
            }

            const startItem = totalItems === 0 ? 0 : ((currentPage - 1) * pageSize) + 1;
            const endItem = Math.min(currentPage * pageSize, totalItems);
            $meta.text('Hiển thị ' + startItem + '-' + endItem + ' / ' + totalItems + ' bản ghi');
            $container.css('display', 'flex');

            const $prevBtn = $('<button type="button" class="center-pagination-arrow">&lsaquo;</button>');
            
            if (currentPage === 1) {
                $prevBtn.addClass('disabled');
            } else {
                $prevBtn.on('click', function () {
                    currentPage--;
                    renderTable();
                });
            }
            
            $controls.append($prevBtn);

            const pagesToShow = [];
            const delta = 1;

            pagesToShow.push(1);
            
            if (currentPage - delta > 2) {
                pagesToShow.push('...');
            }
            
            for (let i = Math.max(2, currentPage - delta); i <= Math.min(totalPages - 1, currentPage + delta); i++) {
                pagesToShow.push(i);
            }
            
            if (currentPage + delta < totalPages - 1) {
                pagesToShow.push('...');
            }
            
            if (totalPages > 1) {
                pagesToShow.push(totalPages);
            }

            pagesToShow.forEach(function (p) {
                if (p === '...') {
                    $controls.append('<span class="center-pagination-ellipsis">&hellip;</span>');
                } else {
                    const $numBtn = $('<button type="button" class="center-pagination-num"></button>')
                        .text(p)
                        .toggleClass('active', p === currentPage);

                    if (p !== currentPage) {
                        $numBtn.on('click', function () {
                            currentPage = p;
                            renderTable();
                        });
                    }
                    $controls.append($numBtn);
                }
            });

            const $nextBtn = $('<button type="button" class="center-pagination-arrow">&rsaquo;</button>');
            
            if (currentPage === totalPages) {
                $nextBtn.addClass('disabled');
            } else {
                $nextBtn.on('click', function () {
                    currentPage++;
                    renderTable();
                });
            }

            $controls.append($nextBtn);
        }

        function updateResetBtnVisibility() {
            $('#btnReset').css('display', 'inline-flex');
        }



        function fetchAndUpdateStudentResults(targetUrl) {
            $('.order-stats, #studentResultsPanel').css('opacity', '0.5');

            $.ajax({
                url: targetUrl,
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function (response) {
                    const $parsed = $(response);

                    const $newStats = $parsed.find('.order-stats');
                    
                    if ($newStats.length) {
                        $('.order-stats').replaceWith($newStats);
                    }

                    const $newPanel = $parsed.find('#studentResultsPanel');
                    
                    if ($newPanel.length) {
                        $('#studentResultsPanel').replaceWith($newPanel);
                    }

                    const $newPagination = $parsed.find('#paginationContainer');
                    
                    if ($newPagination.length) {
                        $('#paginationContainer').replaceWith($newPagination);
                    }

                    const $newBadge = $parsed.find('.order-hero-badge');
                    
                    if ($newBadge.length) {
                        $('.order-hero-badge').replaceWith($newBadge);
                    }

                    history.pushState(null, '', targetUrl);

                    const currentViewMode = (new URLSearchParams(targetUrl)).get('view_mode') || localStorage.getItem('sr_view_mode') || 'table';
                    switchStudentResultsView(currentViewMode);

                    updateResetBtnVisibility();

                    currentPage = 1;
                    renderTable();
                },
                error: function () {
                    window.location.href = targetUrl;
                },
                complete: function () {
                    $('.order-stats, #studentResultsPanel').css('opacity', '1');
                    $('.dv-btn-filter, .dv-btn-reset').blur();
                    
                    if (document.activeElement && typeof document.activeElement.blur === 'function') {
                        document.activeElement.blur();
                    }
                }
            });
        }

        $('#filter-form').on('submit', function (e) {
            e.preventDefault();

            const currentViewMode = (new URLSearchParams(window.location.search)).get('view_mode') || localStorage.getItem('sr_view_mode') || 'table';
            $('#viewModeInput').val(currentViewMode);

            const searchVal = ($('#clientSearchInput').val() || '').trim();
            const lhpVal = ($('#lhpSelect').val() || '').trim();
            const sortVal = ($('#sortProgramCount').val() || '').trim();
            const isFilterInputEmpty = (searchVal === '' && lhpVal === '' && sortVal === '');

            const currentParams = new URLSearchParams(window.location.search);
            const hasActiveUrlFilter = (currentParams.get('search') || '').trim() !== '' ||
                                       (currentParams.get('lhp_id') || '').trim() !== '' ||
                                       (currentParams.get('sort') || '').trim() !== '';

            if (isFilterInputEmpty) {
                if (hasActiveUrlFilter) {
                    const cleanUrl = '/admincp/center/bao-cao/kq-hoc-tap?view_mode=' + currentViewMode;
                    fetchAndUpdateStudentResults(cleanUrl);
                }
                
                return;
            }

            const formData = $(this).serialize();
            const actionUrl = $(this).attr('action') || '/admincp/center/bao-cao/kq-hoc-tap';
            const targetUrl = actionUrl + '?' + formData;

            fetchAndUpdateStudentResults(targetUrl);
        });

        $(document).on('click', '#btnReset', function (e) {
            e.preventDefault();

            $('#clientSearchInput').val('');

            const lhpSelect = document.getElementById('lhpSelect');
            const sortSelect = document.getElementById('sortProgramCount');

            if (lhpSelect) {
                lhpSelect.value = '';
                
                if (window.CenterFormSelect) {
                    window.CenterFormSelect.sync(lhpSelect);
                }
            }

            if (sortSelect) {
                sortSelect.value = '';
                
                if (window.CenterFormSelect) {
                    window.CenterFormSelect.sync(sortSelect);
                }
            }

            const currentViewMode = (new URLSearchParams(window.location.search)).get('view_mode') || localStorage.getItem('sr_view_mode') || 'table';
            const targetUrl = '/admincp/center/bao-cao/kq-hoc-tap?view_mode=' + currentViewMode;

            fetchAndUpdateStudentResults(targetUrl);
        });

        updateResetBtnVisibility();

        const urlParams = new URLSearchParams(window.location.search);
        const urlViewMode = urlParams.get('view_mode');
        const savedViewMode = urlViewMode || localStorage.getItem('sr_view_mode') || 'table';
        switchStudentResultsView(savedViewMode);

        renderTable();

        $(window).on('resize', checkTableScrollHint);

        $('#btnExportExcel').on('click', function () {
            const table = document.getElementById('mainStudentTable');

            if (!table) {
                return;
            }

            const clone = table.cloneNode(true);

            $(clone).find('th:last-child').remove();
            $(clone).find('tr').each(function () {
                $(this).find('td:last-child').remove();
            });
            $(clone).find('tbody tr').each(function () {
                if ($(this).css('display') === 'none') {
                    $(this).remove();
                }
            });

            const html = clone.outerHTML;
            const uri = 'data:application/vnd.ms-excel;base64,';
            const template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="utf-8"></head><body><table>{table}</table></body></html>';
            const base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))); };
            const format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }); };
            const link = document.createElement('a');

            link.download = exportFilename;
            link.href = uri + base64(format(template, {table: html}));
            link.click();
        });

        function openDetailModal(modalId) {
            const modalElement = document.getElementById(modalId);

            if (!modalElement) {
                return;
            }

            modalElement.style.display = 'block';
            modalElement.dataset.detailPage = '1';
            renderDetailPagination(modalElement, 1);
            setTimeout(function () {
                modalElement.classList.add('in');
                modalElement.style.opacity = '1';
            }, 10);

            if ($('.modal-backdrop').length === 0) {
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade in custom-backdrop';
                document.body.appendChild(backdrop);
            }

            document.body.classList.add('modal-open');
        }

        function renderDetailPagination(modalElement, page) {
            const $modal = $(modalElement);
            const $rows = $modal.find('.sr-detail-table tbody tr');
            const $container = $modal.find('.sr-detail-pagination');
            const $meta = $modal.find('.sr-detail-pagination-meta');
            const $controls = $modal.find('.sr-detail-pagination-controls');
            const totalItems = $rows.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / detailPageSize));
            const current = Math.min(Math.max(1, page), totalPages);
            const startIndex = (current - 1) * detailPageSize;
            const endIndex = startIndex + detailPageSize;

            modalElement.dataset.detailPage = String(current);
            $rows.each(function (index) {
                $(this).toggle(index >= startIndex && index < endIndex);
            });
            $controls.empty();

            if (totalItems <= detailPageSize) {
                $container.removeClass('is-visible');
                $meta.text('');

                return;
            }

            const startItem = totalItems === 0 ? 0 : startIndex + 1;
            const endItem = Math.min(endIndex, totalItems);
            $meta.text('Hiển thị ' + startItem + ' đến ' + endItem + ' trong tổng số ' + totalItems + ' chương trình');
            $container.addClass('is-visible');

            const maxVisible = 5;
            let startPage = Math.max(1, current - Math.floor(maxVisible / 2));
            let endPage = Math.min(totalPages, startPage + maxVisible - 1);

            if (endPage - startPage + 1 < maxVisible) {
                startPage = Math.max(1, endPage - maxVisible + 1);
            }

            function createBtn(text, targetPage, isActive) {
                return $('<button type="button" class="sr-page-btn"></button>')
                    .html(text)
                    .toggleClass('is-active', !!isActive)
                    .on('click', function () {
                        if (targetPage === current) {
                            return;
                        }

                        renderDetailPagination(modalElement, targetPage);
                    });
            }

            if (current > 1) {
                $controls.append(createBtn('&laquo;', 1, false));
                $controls.append(createBtn('&lsaquo;', current - 1, false));
            }

            for (let i = startPage; i <= endPage; i++) {
                $controls.append(createBtn(String(i), i, i === current));
            }

            if (current < totalPages) {
                $controls.append(createBtn('&rsaquo;', current + 1, false));
                $controls.append(createBtn('&raquo;', totalPages, false));
            }
        }

        function closeDetailModal(modalElement) {
            if (modalElement) {
                modalElement.classList.remove('in');
                modalElement.style.opacity = '0';
                setTimeout(function () {
                    modalElement.style.display = 'none';
                }, 200);
            }

            $('.custom-backdrop').remove();
            document.body.classList.remove('modal-open');
        }

        $('.btn-open-detail').on('click', function () {
            openDetailModal($(this).data('modal-id'));
        });

        $('.btn-close-modal').on('click', function () {
            closeDetailModal($(this).closest('.modal')[0]);
        });

        $(document).on('click', '.custom-backdrop', function () {
            const openModal = document.querySelector('.sr-modal.in');
            closeDetailModal(openModal);
        });
    });
</script>
@endsection

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<style>
.student-progress-page {
    display: flex;
    flex-direction: column;
    gap: 16px;
    width: 100% !important;
    box-sizing: border-box;
}

.qb-toolbar {
    margin-bottom: 8px;
    background: #ffffff;
    padding: 0;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    width: 100% !important;
    box-sizing: border-box;
}
.qb-toolbar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px 14px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.2s ease;
    gap: 12px;
}
.qb-toolbar-header:hover {
    background-color: #fafbfc;
}
.qb-toolbar-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 800;
    color: #1e293b;
    letter-spacing: -0.2px;
}
.qb-toolbar-title i {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    background: var(--primary-color, #1E3A8A);
    color: #fff;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.22);
}
.qb-active-filters {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.qb-active-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.06);
    color: var(--primary-dark, #172554);
    border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.18);
}
.qb-active-pill i {
    font-size: 10px;
    opacity: 0.7;
}

.qb-toolbar-content {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
}
.qb-toolbar-content.show {
    opacity: 1;
    max-height: none !important;
    overflow: visible !important;
}

.order-filter-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}
.order-field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 6px;
}
.order-field input[type="text"],
.order-field input[type="date"] {
    width: 100%;
    height: 42px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px;
    padding: 0 14px;
    font-size: 13px;
    color: #1e293b;
    background-color: #ffffff !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    outline: none;
}
.order-field input:hover {
    border-color: #94a3b8 !important;
}
.order-field input:focus {
    border-color: #94a3b8 !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
}
.order-field .center-form-select {
    width: 100% !important;
    height: 42px !important;
}
.order-field .center-form-select__label {
    display: none !important;
}

.advanced-filter-section {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px dashed #e2e8f0;
}

.order-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px dashed #e2e8f0;
}
.order-muted {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}
.order-actions-right {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-end;
}
.order-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 42px;
    padding: 0 20px;
    border-radius: 10px;
    border: none;
    font-weight: 700;
    font-size: 13px;
    text-decoration: none !important;
    cursor: pointer;
    transition: all 0.2s ease;
    box-sizing: border-box;
    outline: none;
    line-height: 1;
    white-space: nowrap;
}
.order-btn.is-hidden {
    display: none !important;
}
.order-btn i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    font-size: 13px !important;
}
.order-btn span {
    display: inline-flex !important;
    align-items: center !important;
    line-height: 1 !important;
}
.order-btn-primary {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2) !important;
}
.order-btn-primary:hover {
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3) !important;
    color: #ffffff !important;
}
.order-btn-muted {
    background: #f1f5f9 !important;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
}
.order-btn-muted:hover {
    background: #e2e8f0 !important;
    color: #334155 !important;
    border-color: #cbd5e1 !important;
}

.order-panel {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    position: relative;
    width: 100% !important;
    box-sizing: border-box;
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

#spPaginationContainer .center-pagination-wrapper {
    margin-top: 8px !important;
}

.order-stats,
#spStatCardsContainer,
#spDataPanel,
#spPaginationContainer,
#spQbToolbar {
    transition: opacity 0.25s ease !important;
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
    min-width: 980px;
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

.sp-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 8px;
    width: 100%;
    box-sizing: border-box;
}
.sp-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-sizing: border-box;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
    transition: all 0.2s ease;
}
.sp-card:hover {
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
}
.sp-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}
.sp-card-user {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
}
.sp-card-user strong {
    display: block;
    font-size: 14.5px;
    color: #0f172a;
    font-weight: 700;
}
.sp-card-user span.email {
    display: block;
    font-size: 11.5px;
    color: #64748b;
}
.sp-card-stt {
    font-size: 11px;
    font-weight: 700;
    color: #94a3b8;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 6px;
    flex-shrink: 0;
}
.sp-card-body {
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 12.5px;
    flex: 1;
    margin: 12px 0;
}
.sp-card-info {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    color: #475569;
}
.sp-card-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    min-width: 95px;
}
.sp-card-value {
    font-size: 12.5px;
    color: #1e293b;
    text-align: right;
    word-break: break-word;
    flex: 1;
}
.sp-card-footer {
    padding-top: 12px;
    border-top: 1px dashed #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: auto;
}

.student-progress-page code,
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
.rpt-progress-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 140px;
}
.rpt-progress-cell .rpt-progress {
    flex: 1;
    height: 8px;
    background: #f1f5f9;
    border-radius: 8px;
    overflow: hidden;
}
.rpt-pct-text {
    font-size: 12px;
    font-weight: 700;
    min-width: 42px;
    text-align: right;
}
.sp-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(2px);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    z-index: 10;
}
.sp-loading-spinner {
    font-size: 24px;
    color: var(--primary-color, #1E3A8A);
}

@media (max-width: 1200px) {
    .order-filter-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .sp-cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 900px) {
    .order-filter-grid,
    .advanced-filter-section {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .qb-toolbar-header {
        padding: 14px 18px;
        flex-wrap: wrap;
        gap: 10px;
    }
}
@media (max-width: 768px) {
    .sp-cards-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 640px) {
    .order-filter-grid,
    .advanced-filter-section {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
    }
    .order-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    .order-actions-right {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .order-actions-right .order-btn {
        width: 100% !important;
    }
    .center-stat-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 10px;
    }
}
@media (max-width: 480px) {
    .center-stat-cards {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}
</style>

<div class="col-md-12 student-progress-page">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-line-chart"
    >
        <x-slot name="actions">
            <button type="button" id="btnExportExcel" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>Xuất Excel</span>
            </button>
            <button type="button" id="btnExportPdf" class="center-page-header-btn" onclick="window.print();">
                <i class="fa fa-file-pdf-o"></i> <span>Xuất PDF</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <div id="spStatCardsContainer">
        <x-center.stat-cards :items="$statCards" />
    </div>

    <div class="qb-toolbar" id="spQbToolbar">
        <div class="qb-toolbar-header" onclick="toggleFilter(this)">
            <div class="qb-toolbar-title">
                <i class="fa fa-sliders"></i> Bộ lọc nâng cao
            </div>

            @if(!empty($activeFilters))
                <div class="qb-active-filters">
                    @foreach($activeFilters as $af)
                        <span class="qb-active-pill"><i class="fa {{ $af['icon'] }}"></i> {{ $af['text'] }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="qb-toolbar-content {{ !empty($activeFilters) ? 'show' : '' }}" style="{{ !empty($activeFilters) ? 'max-height:none; opacity:1;' : 'max-height:0px; opacity:0; overflow:hidden;' }}">
            <form method="GET" action="{{ request()->url() }}" id="spFilterForm" style="padding:20px 22px">
                <div class="order-filter-grid">
                    <div class="order-field">
                        <label>Từ khóa tìm kiếm</label>
                        <input type="text"
                               name="search"
                               id="spSearchInput"
                               value="{{ $filters['search'] ?? '' }}"
                               placeholder="Mã học viên, họ tên, email..."
                               autocomplete="off">
                    </div>

                    <div class="order-field">
                        <label>Khóa học</label>
                        <x-center.form-select
                            id="courseSelect"
                            name="khoa_hoc_id"
                            :options="$courseSelectOptions"
                            :selected="(string)($filters['khoa_hoc_id'] ?? request('khoa_hoc_id', ''))"
                            placeholder="Tất cả khóa học"
                        />
                    </div>

                    <div class="order-field">
                        <label>Lớp học</label>
                        <x-center.form-select
                            id="lhpSelect"
                            name="lhp_id"
                            :options="$classSelectOptions"
                            :selected="(string)($filters['lhp_id'] ?? request('lhp_id', ''))"
                            placeholder="Tất cả lớp học"
                        />
                    </div>

                    <div class="order-field">
                        <label>Trạng thái</label>
                        <x-center.form-select
                            id="statusSelect"
                            name="trang_thai"
                            :options="$statusSelectOptions"
                            :selected="(string)($filters['trang_thai'] ?? request('trang_thai', ''))"
                            placeholder="Tất cả trạng thái"
                        />
                    </div>
                </div>

                <div class="advanced-filter-section">
                    <div class="order-field">
                        <label>Thời gian bắt đầu từ ngày</label>
                        <input type="date"
                               name="from"
                               id="spDateFrom"
                               value="{{ $filters['from'] ?? '' }}">
                    </div>

                    <div class="order-field">
                        <label>Thời gian kết thúc đến ngày</label>
                        <input type="date"
                               name="to"
                               id="spDateTo"
                               value="{{ $filters['to'] ?? '' }}">
                    </div>
                </div>

                <div class="order-actions">
                    <div class="order-muted">Dữ liệu lọc áp dụng đồng bộ cho cả danh sách hiển thị và file CSV xuất ra.</div>
                    <div class="order-actions-right">
                        <button type="submit" class="order-btn order-btn-primary">
                            <i class="fa fa-filter"></i> <span>Lọc</span>
                        </button>
                        <a href="{{ request()->url() }}"
                           class="order-btn order-btn-muted {{ !empty($hasActiveFilters) ? '' : 'is-hidden' }}"
                           id="btnReset"
                           style="{{ !empty($hasActiveFilters) ? 'display: inline-flex;' : 'display: none !important;' }}">
                            <i class="fa fa-refresh"></i> <span>Đặt lại</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="order-panel" id="spDataPanel">
        <div class="sp-loading-overlay" id="spLoadingOverlay" style="display: none;">
            <div class="sp-loading-spinner">
                <i class="fa fa-spinner fa-spin"></i>
            </div>
        </div>

        <div class="order-panel-header">
            <div class="order-panel-title">
                <i class="fa fa-list"></i> Danh sách tiến độ học viên
            </div>
            <div class="order-view-switcher">
                <div class="order-switch-pill" id="spSwitchPill"></div>
                <button type="button" class="order-switch-btn" id="btnSwitchCard" onclick="switchProgressView('card')" title="Xem dạng Thẻ">
                    <i class="fa fa-th-large"></i> Thẻ
                </button>
                <button type="button" class="order-switch-btn active" id="btnSwitchTable" onclick="switchProgressView('table')" title="Xem dạng Bảng">
                    <i class="fa fa-table"></i> Bảng
                </button>
            </div>
        </div>

        <div class="order-table-scroll-hint" id="spScrollHint">
            <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
        </div>

        @if($rows->isEmpty())
            <x-center.empty-state
                icon="fa-inbox"
                :title="$emptyMessage"
                description="Thử thay đổi từ khóa hoặc chọn tiêu chí khác để tìm kiếm."
                style="display: block; margin: 16px 0;"
            />
        @else
            <div class="sp-cards-container" id="spCardsContainer" style="display: none;">
                <div class="sp-cards-grid">
                    @foreach($rows as $index => $r)
                        <div class="sp-card">
                            <div class="sp-card-header">
                                <div class="sp-card-user">
                                    <strong>{{ $r->ho_ten }}</strong>
                                    <x-center.student-code :code="$r->masv" />
                                    <span class="email">{{ $r->email ?? '-' }}</span>
                                </div>
                                <span class="sp-card-stt">#{{ ($rows->currentPage() - 1) * $rows->perPage() + $index + 1 }}</span>
                            </div>
                            <div class="sp-card-body">
                                <div class="sp-card-info">
                                    <span class="sp-card-label"><i class="fa fa-book"></i> Chương trình:</span>
                                    <span class="sp-card-value"><strong>{{ $r->ten_chuong_trinh ?? '-' }}</strong></span>
                                </div>
                                <div class="sp-card-info">
                                    <span class="sp-card-label"><i class="fa fa-graduation-cap"></i> Lớp học:</span>
                                    <span class="sp-card-value"><strong>{{ $r->ten_lop }}</strong></span>
                                </div>
                                <div class="sp-card-info">
                                    <span class="sp-card-label"><i class="fa fa-bookmark"></i> Khóa học:</span>
                                    <span class="sp-card-value">{{ $r->ten_khoa_hoc ?? '-' }}</span>
                                </div>
                                <div class="sp-card-info">
                                    <span class="sp-card-label"><i class="fa fa-calendar"></i> Thời gian:</span>
                                    <span class="sp-card-value">{{ $r->ngay_bat_dau_fmt }} - {{ $r->ngay_ket_thuc_fmt }}</span>
                                </div>
                                <div class="sp-card-info">
                                    <span class="sp-card-label"><i class="fa fa-check-square-o"></i> Hoàn thành:</span>
                                    <span class="sp-card-value"><strong>{{ $r->items_done }}</strong> / {{ $r->total_items }} bài</span>
                                </div>
                            </div>
                            <div class="sp-card-footer">
                                <div class="rpt-progress-cell">
                                    <div class="rpt-progress">
                                        <div class="rpt-progress-bar"
                                             style="width: {{ $r->pct }}%; background: {{ $r->pct >= 70 ? '#059669' : ($r->pct >= 40 ? '#f59e0b' : '#dc2626') }};">
                                        </div>
                                    </div>
                                    <span class="rpt-pct-text"
                                          style="color: {{ $r->pct >= 70 ? '#059669' : ($r->pct >= 40 ? '#f59e0b' : '#dc2626') }};">
                                        {{ $r->pct }}%
                                    </span>
                                </div>
                                <span class="rpt-badge {{ $r->status_class ?? 'rpt-badge-blue' }}">
                                    {{ $r->status_text ?? 'Đang học' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="sp-table-container" id="spTableContainer">
                <div class="rpt-table-wrap">
                    <table class="rpt-table" id="spMainTable" data-skip-datatables="1">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Mã học viên</th>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Chương trình</th>
                                <th>Lớp học</th>
                                <th>Khóa học</th>
                                <th>Thời gian bắt đầu</th>
                                <th>Thời gian kết thúc</th>
                                <th style="text-align: center;">Tiến độ (%)</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $index => $r)
                                <tr>
                                    <td>{{ ($rows->currentPage() - 1) * $rows->perPage() + $index + 1 }}</td>
                                    <td><x-center.student-code :code="$r->masv" /></td>
                                    <td><strong>{{ $r->ho_ten }}</strong></td>
                                    <td>{{ $r->email ?? '-' }}</td>
                                    <td>{{ $r->ten_chuong_trinh ?? '-' }}</td>
                                    <td><strong>{{ $r->ten_lop }}</strong></td>
                                    <td>{{ $r->ten_khoa_hoc ?? '-' }}</td>
                                    <td>{{ $r->ngay_bat_dau_fmt }}</td>
                                    <td>{{ $r->ngay_ket_thuc_fmt }}</td>
                                    <td>
                                        <div class="rpt-progress-cell">
                                            <div class="rpt-progress">
                                                <div class="rpt-progress-bar"
                                                     style="width: {{ $r->pct }}%; background: {{ $r->pct >= 70 ? '#059669' : ($r->pct >= 40 ? '#f59e0b' : '#dc2626') }};">
                                                </div>
                                            </div>
                                            <span class="rpt-pct-text"
                                                  style="color: {{ $r->pct >= 70 ? '#059669' : ($r->pct >= 40 ? '#f59e0b' : '#dc2626') }};">
                                                {{ $r->pct }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="rpt-badge {{ $r->status_class ?? 'rpt-badge-blue' }}">
                                            {{ $r->status_text ?? 'Đang học' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <div id="spPaginationContainer">
        <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="học viên" />
    </div>
</div>
@stop

@section('scripts')
@parent
<script>
let currentProgressViewMode = 'table';

function toggleFilter(header) {
    const toolbar = header.closest('.qb-toolbar');
    const content = toolbar.querySelector('.qb-toolbar-content');

    if (!content) return;

    if (content.classList.contains('show')) {
        content.style.maxHeight = '0px';
        content.style.opacity = '0';
        content.style.overflow = 'hidden';
        content.classList.remove('show');
    } else {
        content.classList.add('show');
        content.style.maxHeight = 'none';
        content.style.opacity = '1';
        content.style.overflow = 'visible';
    }
}

function updateSwitchPill(activeBtn) {
    const pill = document.getElementById('spSwitchPill');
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
    const hintEl = $('#spScrollHint');
    const tableWrap = $('.rpt-table-wrap')[0];
    const isTableActive = $('#btnSwitchTable').hasClass('active');

    if (!hintEl.length || !tableWrap || !isTableActive) {
        hintEl.hide();

        return;
    }

    const hasHorizontalScroll = tableWrap.scrollWidth > tableWrap.clientWidth + 5;

    if (hasHorizontalScroll) {
        hintEl.css('display', 'flex');
    } else {
        hintEl.css('display', 'none');
    }
}

function switchProgressView(mode) {
    currentProgressViewMode = mode;
    const cardContainer = $('#spCardsContainer');
    const tableContainer = $('#spTableContainer');
    const btnCard = $('#btnSwitchCard');
    const btnTable = $('#btnSwitchTable');

    if (mode === 'card') {
        btnCard.addClass('active');
        btnTable.removeClass('active');
        cardContainer.show();
        tableContainer.hide();
        updateSwitchPill(document.getElementById('btnSwitchCard'));
    } else {
        btnTable.addClass('active');
        btnCard.removeClass('active');
        tableContainer.show();
        cardContainer.hide();
        updateSwitchPill(document.getElementById('btnSwitchTable'));
    }

    checkTableScrollHint();
}

$(document).ready(function() {
    const filterForm = $('#spFilterForm');
    const searchInput = $('#spSearchInput');
    const loadingOverlay = $('#spLoadingOverlay');
    let currentXhr = null;

    setTimeout(function() {
        const activeBtn = currentProgressViewMode === 'card' ? document.getElementById('btnSwitchCard') : document.getElementById('btnSwitchTable');
        updateSwitchPill(activeBtn);
        checkTableScrollHint();
    }, 50);

    $(window).on('resize', function() {
        const activeBtn = currentProgressViewMode === 'card' ? document.getElementById('btnSwitchCard') : document.getElementById('btnSwitchTable');
        updateSwitchPill(activeBtn);
        checkTableScrollHint();
    });

    function checkFormHasCriteria() {
        const searchVal = (searchInput.val() || '').trim();
        const lhpVal = ($('#lhpSelect').val() || '').trim();
        const courseVal = ($('#courseSelect').val() || '').trim();
        const statusVal = ($('#statusSelect').val() || '').trim();
        const fromVal = ($('#spDateFrom').val() || '').trim();
        const toVal = ($('#spDateTo').val() || '').trim();

        return (searchVal !== '' || lhpVal !== '' || courseVal !== '' || statusVal !== '' || fromVal !== '' || toVal !== '');
    }

    function updateResetBtnVisibility(url) {
        const currentUrl = url || window.location.href;
        let hasUrlFilter = false;
        try {
            const urlObj = new URL(currentUrl, window.location.origin);
            urlObj.searchParams.forEach((val, key) => {
                if (['search', 'lhp_id', 'khoa_hoc_id', 'trang_thai', 'from', 'to'].includes(key) && val && val.trim() !== '') {
                    hasUrlFilter = true;
                }
            });
        } catch(e) {
            hasUrlFilter = false;
        }

        if (hasUrlFilter || $('.qb-active-pill').length > 0) {
            $('#btnReset').removeClass('is-hidden').css('display', 'inline-flex');
        } else {
            $('#btnReset').addClass('is-hidden').css('display', 'none');
        }
    }

    function fetchProgressData(targetUrl) {
        if (currentXhr) {
            currentXhr.abort();
        }

        loadingOverlay.show();
        $('.order-stats, #spStatCardsContainer, #spDataPanel, #spPaginationContainer, #spQbToolbar').css('opacity', '0.5');

        const url = targetUrl || (filterForm.attr('action') + '?' + filterForm.serialize());

        currentXhr = $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(html) {
                const newPanel = $(html).find('#spDataPanel').html();
                const newStats = $(html).find('#spStatCardsContainer').html();
                const newPagination = $(html).find('#spPaginationContainer').html();
                const newToolbarHeader = $(html).find('.qb-toolbar-header').html();

                if (newPanel) {
                    $('#spDataPanel').html(newPanel);
                }

                if (newStats) {
                    $('#spStatCardsContainer').html(newStats);
                }

                if (newPagination) {
                    $('#spPaginationContainer').html(newPagination);
                }

                if (newToolbarHeader) {
                    $('.qb-toolbar-header').html(newToolbarHeader);
                }

                if (window.history && window.history.pushState) {
                    window.history.pushState({}, '', url);
                }

                switchProgressView(currentProgressViewMode);
                updateResetBtnVisibility(url);
            },
            error: function(xhr, status, error) {
                if (status !== 'abort') {
                    console.error('Lỗi khi nạp dữ liệu tiến độ:', error);
                }
            },
            complete: function() {
                loadingOverlay.hide();
                $('.order-stats, #spStatCardsContainer, #spDataPanel, #spPaginationContainer, #spQbToolbar').css('opacity', '1');
                $('.order-btn').blur();
                
                if (document.activeElement && typeof document.activeElement.blur === 'function') {
                    document.activeElement.blur();
                }

                currentXhr = null;
            }
        });
    }

    filterForm.on('submit', function(e) {
        e.preventDefault();

        const searchVal = (searchInput.val() || '').trim();
        const lhpVal = ($('#lhpSelect').val() || '').trim();
        const courseVal = ($('#courseSelect').val() || '').trim();
        const statusVal = ($('#statusSelect').val() || '').trim();
        const fromVal = ($('#spDateFrom').val() || '').trim();
        const toVal = ($('#spDateTo').val() || '').trim();

        const isFormEmpty = (searchVal === '' && lhpVal === '' && courseVal === '' && statusVal === '' && fromVal === '' && toVal === '');

        const currentParams = new URLSearchParams(window.location.search);
        const hasActiveUrlFilter = (currentParams.get('search') || '').trim() !== '' ||
            (currentParams.get('lhp_id') || '').trim() !== '' ||
            (currentParams.get('khoa_hoc_id') || '').trim() !== '' ||
            (currentParams.get('trang_thai') || '').trim() !== '' ||
            (currentParams.get('from') || '').trim() !== '' ||
            (currentParams.get('to') || '').trim() !== '';

        if (isFormEmpty) {
            if (hasActiveUrlFilter) {
                $('#btnReset').trigger('click');
            } else {
                $('.order-btn').blur();
                
                if (document.activeElement && typeof document.activeElement.blur === 'function') {
                    document.activeElement.blur();
                }
            }

            return;
        }

        fetchProgressData();
    });

    $(document).on('click', '.center-pagination a', function(e) {
        e.preventDefault();
        const targetUrl = $(this).attr('href');
        
        if (targetUrl) {
            fetchProgressData(targetUrl);
        }
    });

    $(document).on('click', '#btnReset', function(e) {
        e.preventDefault();

        searchInput.val('');
        $('#spDateFrom').val('');
        $('#spDateTo').val('');

        const lhpSelectEl = document.getElementById('lhpSelect');
        
        if (lhpSelectEl) {
            lhpSelectEl.value = '';
            
            if (window.CenterFormSelect) { window.CenterFormSelect.sync(lhpSelectEl); }
        }

        const courseSelectEl = document.getElementById('courseSelect');
        
        if (courseSelectEl) {
            courseSelectEl.value = '';

            if (window.CenterFormSelect) { window.CenterFormSelect.sync(courseSelectEl); }
        }

        const statusSelectEl = document.getElementById('statusSelect');
        
        if (statusSelectEl) {
            statusSelectEl.value = '';
            
            if (window.CenterFormSelect) { window.CenterFormSelect.sync(statusSelectEl); }
        }

        $('#btnReset').addClass('is-hidden').hide();
        $('.qb-active-filters').remove();

        const toolbarContent = document.querySelector('.qb-toolbar-content');
        
        if (toolbarContent) {
            toolbarContent.style.maxHeight = '0px';
            toolbarContent.style.opacity = '0';
            toolbarContent.style.overflow = 'hidden';
            toolbarContent.classList.remove('show');
        }

        const cleanUrl = window.location.pathname;
        fetchProgressData(cleanUrl);
    });

    $('#btnExportExcel').on('click', function() {
        const table = document.getElementById('spMainTable');
        
        if (!table) return;

        let csv = [];
        const rows = table.querySelectorAll('tr');

        for (let i = 0; i < rows.length; i++) {
            let row = [], cols = rows[i].querySelectorAll('td, th');
            
            for (let j = 0; j < cols.length; j++) {
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/"/g, '""').trim();
                row.push('"' + data + '"');
            }
            
            csv.push(row.join(','));
        }

        const csvString = '\uFEFF' + csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.setAttribute('download', 'bao_cao_tien_do_hoc_tap_' + new Date().toISOString().slice(0,10) + '.csv');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

    updateResetBtnVisibility();
});
</script>
@endsection

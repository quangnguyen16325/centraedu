@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<style>
.teacher-history-page .center-form-date-visible {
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

.teacher-history-page .center-form-date i {
    top: 50% !important;
    transform: translateY(-50%) !important;
}

.teacher-history-page .center-form-select__button:focus,
.teacher-history-page .center-form-select.is-open .center-form-select__button,
.teacher-history-page .center-form-date input:focus,
.teacher-history-page .recording-filter input:focus,
.teacher-history-page .recording-filter select:focus {
    border-color: #94a3b8 !important;
    outline: 0 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.12) !important;
    background-color: #f8fafc !important;
}
.teacher-history-page .center-form-select__option:hover,
.teacher-history-page .center-form-select__option.is-selected {
    background: #f1f5f9 !important;
    color: #0f172a !important;
}

.teacher-history-page .center-filter-fields > .teacher-history-filter-gv {
    flex: 1.5 1 240px !important;
    min-width: 200px !important;
    max-width: 300px !important;
}

    .teacher-history-scroll { max-height: 70vh; overflow-x: auto; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #cbd5e1 #f8fafc; }
    .teacher-history-scroll::-webkit-scrollbar { height: 6px; width: 6px; }
    .teacher-history-scroll::-webkit-scrollbar-track { background: #f8fafc; border-radius: 999px; }
    .teacher-history-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    .teacher-history-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

.teacher-history-page .order-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px 16px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
    margin-bottom: 14px;
}
.teacher-history-page .class-history-panel-heading {
    align-items: center;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: space-between;
    margin-bottom: 10px;
}
.teacher-history-page .class-history-panel-title {
    color: #0f172a;
    font-size: 16px;
    font-weight: 800;
}
.teacher-history-page .order-muted {
    color: #64748b;
    font-size: 13px;
}
.teacher-history-page .class-history-empty {
    background: #fff;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    margin: 10px 0;
    padding: 64px 32px;
    text-align: center;
}
.teacher-history-page .class-history-empty-icon {
    color: #94a3b8;
    display: block;
    font-size: 48px;
    margin-bottom: 16px;
    opacity: .7;
}
.teacher-history-page .class-history-empty-title {
    color: #0f172a;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 8px;
}
.teacher-history-page .class-history-empty-message {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}
.teacher-history-page .teacher-history-table-wrap {
    position: relative;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    overflow-x: auto;
}
.teacher-history-page .teacher-history-table {
    width: 100% !important;
    min-width: 0 !important;
    table-layout: fixed;
    font-size: 12px;
}
.teacher-history-page .teacher-history-table th,
.teacher-history-page .teacher-history-table td {
    padding: 9px 8px;
    vertical-align: middle;
    line-height: 1.35;
    overflow-wrap: anywhere;
    word-break: break-word;
}
.teacher-history-page .teacher-history-table tbody tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.015) !important;
}

.teacher-history-page .history-col-teacher { width: 16%; }
.teacher-history-page .history-col-class { width: 15%; }
.teacher-history-page .history-col-schedule { width: 11%; }
.teacher-history-page .history-col-session { width: 15%; }
.teacher-history-page .history-col-platform { width: 9%; }
.teacher-history-page .history-col-access { width: 10%; }
.teacher-history-page .history-col-duration { width: 11%; }
.teacher-history-page .history-col-result { width: 13%; }

.teacher-history-page .teacher-history-cell-content {
    display: block;
    text-align: left;
}

.teacher-history-loading { opacity: .55; pointer-events: none; transition: opacity .15s ease; }
.ajax-error-alert { display: none; margin-bottom: 20px; padding: 16px 20px; border-radius: 12px; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13px; }
.ajax-error-alert h5 { margin: 0 0 6px; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }

.cell-center { text-align: center; }
.cell-bold { font-weight: 600; color: #1e293b; }
.cell-muted { color: #64748b; }
.cell-primary { color: var(--primary-color, #1E3A8A); font-weight: 600; }
.cell-email { color: #3b82f6; font-size: 12px; }
.cell-italic { font-style: italic; color: #64748b; }
.cell-medium { font-weight: 500; }
.cell-text { color: #334155; }
.cell-title,
.cell-note {
    white-space: normal;
    line-height: 1.35;
}

.teacher-history-page .history-cell-main { display: block; color: #1e293b; font-weight: 700; }
.teacher-history-page .history-cell-sub { display: block; margin-top: 3px; color: #64748b; font-size: 11px; line-height: 1.3; }
.teacher-history-page .history-cell-sub + .history-cell-sub { margin-top: 2px; }
.teacher-history-page .history-cell-label { color: #94a3b8; font-weight: 600; }
.teacher-history-page .history-cell-note { margin-top: 5px; color: #64748b; font-size: 11px; font-style: italic; }
.teacher-history-page .duration-badge { background: #f1f5f9; color: #475569; padding: 4px 7px; border-radius: 6px; font-weight: 600; border: 1px solid #e2e8f0; display: inline-block; text-align: center; box-sizing: border-box; }
.teacher-history-page .rpt-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 86px;
    height: 26px;
    padding: 0 8px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 6px;
    box-sizing: border-box;
    line-height: 1;
    text-align: center;
}
.teacher-history-page .rpt-badge-gray { background: #f1f5f9; color: #475569; }

/* Tablet responsive (768px - 1024px): fits 100% without horizontal dragging */
@media (max-width: 1024px) {
    .teacher-history-page .order-panel {
        padding: 14px 10px;
    }

    .teacher-history-page .teacher-history-table th,
    .teacher-history-page .teacher-history-table td {
        padding: 7px 4px !important;
        font-size: 11px !important;
    }

    .teacher-history-page .history-col-teacher { width: 15%; }
    .teacher-history-page .history-col-class { width: 14%; }
    .teacher-history-page .history-col-schedule { width: 11%; }
    .teacher-history-page .history-col-session { width: 15%; }
    .teacher-history-page .history-col-platform { width: 9%; }
    .teacher-history-page .history-col-access { width: 11%; }
    .teacher-history-page .history-col-duration { width: 11%; }
    .teacher-history-page .history-col-result { width: 14%; }

    .teacher-history-page .history-cell-main {
        font-size: 11px !important;
    }

    .teacher-history-page .history-cell-sub {
        font-size: 10px !important;
    }

    .teacher-history-page .rpt-badge {
        min-width: 0 !important;
        padding: 2px 4px !important;
        font-size: 10px !important;
        height: auto !important;
    }

    .teacher-history-page .duration-badge {
        padding: 2px 4px !important;
        font-size: 10.5px !important;
    }
}

/* Mobile responsive (< 768px): Table reflow - strictly vertical, no horizontal drag */
@media (max-width: 767px) {
    .teacher-history-page {
        padding-left: 0;
        padding-right: 0;
    }

    .teacher-history-page .center-filter-fields > .teacher-history-filter-gv {
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 auto !important;
    }

    .teacher-history-page .center-stat-cards.teacher-history-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    .teacher-history-page .teacher-history-stats .center-stat-card {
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

    .teacher-history-page .teacher-history-stats .center-stat-icon {
        width: 30px !important;
        height: 30px !important;
        flex: 0 0 30px !important;
        font-size: 13px !important;
        border-radius: 8px !important;
        margin: 0 !important;
    }

    .teacher-history-page .teacher-history-stats .center-stat-content {
        min-width: 0 !important;
        flex: 1 !important;
    }

    .teacher-history-page .teacher-history-stats .center-stat-number {
        font-size: 15px !important;
        font-weight: 800 !important;
        line-height: 1.15 !important;
        margin: 0 !important;
    }

    .teacher-history-page .teacher-history-stats .center-stat-label {
        font-size: 9.5px !important;
        font-weight: 700 !important;
        color: #64748b !important;
        margin: 1px 0 0 !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }

    .teacher-history-page .teacher-history-stats-wrapper {
        margin-bottom: 12px !important;
    }

    .teacher-history-page .teacher-history-table-wrap {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        overflow-x: visible !important;
    }

    .teacher-history-page .teacher-history-table,
    .teacher-history-page .teacher-history-table tbody {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .teacher-history-page .teacher-history-table thead {
        display: none !important;
    }

    .teacher-history-page .teacher-history-table tbody tr {
        display: block !important;
        padding: 12px 14px !important;
        border-bottom: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
    }

    .teacher-history-page .teacher-history-table tbody tr:nth-child(even) {
        background-color: #f8fafc !important;
    }

    .teacher-history-page .teacher-history-table tbody tr:last-child {
        border-bottom: none !important;
    }

    .teacher-history-page .teacher-history-table tbody td {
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

    .teacher-history-page .teacher-history-table tbody td::before {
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

    .teacher-history-page .teacher-history-table tbody td .teacher-history-cell-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-end !important;
        text-align: right !important;
        min-width: 0 !important;
        max-width: 70% !important;
    }

    .teacher-history-page .center-pagination-wrapper {
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        gap: 12px !important;
    }

    .teacher-history-page .center-pagination {
        justify-content: center !important;
        width: 100% !important;
    }
}
</style>

@php
    $classSelectOptions = collect($classes)->map(fn($c) => [
        'value' => (string)$c->id,
        'label' => $c->ten_lop,
        'title' => $c->ten_lop,
        'attributes' => []
    ])->toArray();

    $teacherSelectOptions = collect($teachers)->map(function($t) {
        $name = trim(($t->hodem ?? '') . ' ' . ($t->ten ?? ''));
        $email = trim((string)($t->email ?? ''));
        $code = trim((string)($t->ma_gv ?? ''));
        $label = $name ?: $email;
        if ($email && $email !== $label) {
            $label .= ' (' . $email . ')';
        }
        $keywords = trim($name . ' ' . $email . ' ' . $code);

        return [
            'value' => (string)$t->id,
            'label' => $label,
            'title' => $label,
            'keywords' => $keywords,
            'attributes' => []
        ];
    })->toArray();

    $statusSelectOptions = collect($teacher_history_status_options)->map(fn($s) => [
        'value' => (string)$s['value'],
        'label' => $s['label'],
        'title' => $s['label'],
        'attributes' => []
    ])->toArray();

    $platformSelectOptions = collect($teacher_history_platform_options)->map(fn($p) => [
        'value' => (string)$p['value'],
        'label' => $p['label'],
        'title' => $p['label'],
        'attributes' => []
    ])->toArray();
@endphp

<div class="col-md-12 teacher-history-page">
    <x-center.page-header
        title="Lịch sử dạy trực tuyến của GV"
        description="Theo dõi lịch sử giảng dạy trực tuyến theo giảng viên"
        icon="fa-graduation-cap"
    >
        <x-slot name="actions">
            <button type="button" id="teacherHistoryExportBtn" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>Xuất Excel</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <div class="teacher-history-stats-wrapper">
        <x-center.stat-cards class="teacher-history-stats" :items="[
            ['count' => $stats->total ?? 0, 'label' => 'Tổng kết quả', 'icon' => 'calendar', 'type' => 'primary'],
            ['count' => $stats->da_hoc ?? 0, 'label' => 'Đã hoàn thành', 'icon' => 'check', 'type' => 'success'],
            ['count' => $stats->dang_hoc ?? 0, 'label' => 'Đang diễn ra', 'icon' => 'video-camera', 'type' => 'info']
        ]" />
    </div>

    <x-center.filter-bar
        action="{{ url()->current() }}"
        id="frmHistory"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Nhập từ khóa tìm kiếm (họ tên, mã GV, lớp)..."
        reset-url="{{ url()->current() }}"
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
            <x-center.form-select id="statusSelect" name="trang_thai" :options="$statusSelectOptions" :selected="isset($filters['trang_thai']) ? (string)$filters['trang_thai'] : ''" placeholder="Tất cả trạng thái" label="Trạng thái" />
            <x-center.form-select id="platformSelect" name="platform" :options="$platformSelectOptions" :selected="isset($filters['platform']) ? (string)$filters['platform'] : ''" placeholder="Tất cả hình thức" label="Hình thức" />
            <x-center.searchable-select class="teacher-history-filter-gv" id="gvSelect" name="gv_id" :options="$teacherSelectOptions" :selected="isset($filters['gv_id']) ? (string)$filters['gv_id'] : ''" placeholder="Tất cả giáo viên" label="Giáo viên" search-placeholder="Tìm tên hoặc email..." />
            <x-center.form-select id="lhpSelect" name="lhp_id" :options="$classSelectOptions" :selected="isset($filters['lhp_id']) ? (string)$filters['lhp_id'] : ''" placeholder="Tất cả lớp" label="Lớp học" />
        </x-slot>
    </x-center.filter-bar>

    <div id="ajaxErrorAlert" class="ajax-error-alert">
        <h5><i class="fa fa-exclamation-triangle"></i> Lỗi tải dữ liệu</h5>
        <span class="error-message-text">Có lỗi xảy ra trong quá trình tải dữ liệu lịch sử giảng dạy. Vui lòng kiểm tra lại kết nối mạng hoặc thử lại sau.</span>
    </div>

    <div id="teacherHistoryResults">
        <div class="order-panel">
            <div class="class-history-panel-heading">
                <div>
                    <div class="class-history-panel-title">Dữ liệu chi tiết lịch sử giảng dạy</div>
                    <div class="order-muted">Hiển thị {{ number_format($rows->total()) }} kết quả tìm kiếm theo bộ lọc</div>
                </div>
            </div>

            @if($rows->isEmpty())
                <div class="rpt-empty class-history-empty">
                    <i class="fa fa-folder-open-o class-history-empty-icon"></i>
                    <h4 class="class-history-empty-title">Không tìm thấy dữ liệu</h4>
                    <p class="class-history-empty-message">
                        Không có lịch sử giảng dạy nào khớp với các bộ lọc đang chọn. Vui lòng thay đổi kỳ lọc hoặc từ khóa tìm kiếm.
                    </p>
                </div>
            @else
                <x-center.data-table
                    min-width="0"
                    layout="fixed"
                    label="Lịch sử giảng dạy trực tuyến"
                    table-class="teacher-history-table"
                    wrapper-class="teacher-history-table-wrap"
                >
                    <x-slot:head>
                        <tr>
                            <th class="history-col-teacher">Giảng viên</th>
                            <th class="history-col-class">Lớp / Khóa học</th>
                            <th class="history-col-schedule">Lịch dạy</th>
                            <th class="history-col-session">Buổi học</th>
                            <th class="history-col-platform">Hình thức</th>
                            <th class="history-col-access">Vào / Ra</th>
                            <th class="history-col-duration cell-center">Thời lượng</th>
                            <th class="history-col-result">Trạng thái / Ghi chú</th>
                        </tr>
                    </x-slot:head>
                    @foreach($rows as $r)
                        <tr>
                            <td class="history-col-teacher" data-label="Giảng viên">
                                <div class="teacher-history-cell-content">
                                    @php
                                        $teacherCode = (!empty($r->teacher_code) && $r->teacher_code !== '—') ? $r->teacher_code : ((!empty($r->ma_gv) && $r->ma_gv !== '—') ? $r->ma_gv : '');
                                        $teacherHeading = trim(($teacherCode ? $teacherCode . ' ' : '') . $r->teacher_name);
                                    @endphp
                                    <span class="history-cell-main">{{ $teacherHeading }}</span>
                                    <span class="history-cell-sub">{{ $r->email_label }}</span>
                                </div>
                            </td>
                            <td class="history-col-class" data-label="Lớp / Khóa học">
                                <div class="teacher-history-cell-content">
                                    <span class="history-cell-main">{{ $r->ten_lop }}</span>
                                    <span class="history-cell-sub">{{ $r->course_name }}</span>
                                </div>
                            </td>
                            <td class="history-col-schedule" data-label="Lịch dạy">
                                <div class="teacher-history-cell-content">
                                    <span class="history-cell-main">{{ $r->class_date_label }}</span>
                                    <span class="history-cell-sub">{{ $r->session_slot_label }}</span>
                                </div>
                            </td>
                            <td class="history-col-session" data-label="Buổi học">
                                <div class="teacher-history-cell-content">
                                    <span class="history-cell-main">{{ $r->session_name }}</span>
                                    <span class="history-cell-sub">{{ $r->session_code_label }}</span>
                                </div>
                            </td>
                            <td class="history-col-platform" data-label="Hình thức">
                                <div class="teacher-history-cell-content">
                                    <span class="rpt-badge {{ $r->platform_badge_class }}">
                                        {{ $r->platform_label }}
                                    </span>
                                </div>
                            </td>
                            <td class="history-col-access" data-label="Vào / Ra">
                                <div class="teacher-history-cell-content">
                                    <span class="history-cell-sub"><span class="history-cell-label">Vào:</span> {{ $r->joined_time_label }}</span>
                                    <span class="history-cell-sub"><span class="history-cell-label">Ra:</span> {{ $r->left_time_label }}</span>
                                </div>
                            </td>
                            <td class="history-col-duration cell-center" data-label="Thời lượng">
                                <div class="teacher-history-cell-content">
                                    <span class="duration-badge">{{ $r->actual_duration_minutes }} phút</span>
                                    <span class="history-cell-sub"><span class="history-cell-label">Chuẩn:</span> {{ $r->standard_duration_minutes }} phút</span>
                                </div>
                            </td>
                            <td class="history-col-result" data-label="Trạng thái">
                                <div class="teacher-history-cell-content">
                                    <span class="rpt-badge {{ $r->teaching_result_badge_class }}">
                                        {{ $r->teaching_result }}
                                    </span>
                                    <span class="history-cell-note">{{ $r->note_label }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-center.data-table>
            @endif
        </div>

        @if(method_exists($rows, 'hasPages') && $rows->hasPages())
            <div style="margin-top:20px;">
                <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="bản ghi" />
            </div>
        @endif
    </div>
</div>

<script>
    const form = document.getElementById('frmHistory');
    const fromInput = document.getElementById('fromDateInput');
    const toInput = document.getElementById('toDateInput');
    
    let ajaxAbortController = null;
    let searchTimeout = null;

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            loadTeacherHistory();
        });
    }

    const resetButton = form ? form.querySelector('.center-filter-btn-reset') : null;
    if (resetButton) {
        resetButton.addEventListener('click', function(e) {
            e.preventDefault();
            const resetUrl = this.getAttribute('href');
            syncFilterFormFromUrl(resetUrl);
            loadTeacherHistory(null, resetUrl, 'push');
        });
    }

    const exportButton = document.getElementById('teacherHistoryExportBtn');
    if (exportButton) {
        exportButton.addEventListener('click', function(e) {
            e.preventDefault();
            exportExcel();
        });
    }

    // Pagination links click handler
    document.querySelector('#teacherHistoryResults').addEventListener('click', handleHistoryPagination);

    window.addEventListener('popstate', function() {
        loadTeacherHistory(null, window.location.href, false);
    });

    function exportExcel() {
        const formData = new FormData(form);
        const params = new URLSearchParams();
        formData.forEach(function(value, key) {
            if (value !== null && value !== '') {
                params.append(key, value);
            }
        });
        params.set('export', '{{ $teacher_history_export_type }}');
        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    function syncFilterFormFromUrl(url) {
        if (!form) {
            return;
        }

        const params = new URL(url, window.location.origin).searchParams;
        const fields = ['from', 'to', 'lhp_id', 'search', 'trang_thai', 'gv_id', 'platform'];

        fields.forEach(function(name) {
            const field = form.elements[name];
            if (!field) {
                return;
            }

            field.value = params.get(name) || '';
            if (field.tagName === 'SELECT') {
                window.CenterFormSelect?.sync(field);
                window.CenterSearchableSelect?.sync(field);
            }
            if (field.hasAttribute('data-center-form-date-input')) {
                window.CenterFormDate?.sync(field);
            }
        });
    }

    function loadTeacherHistory(formData = null, explicitUrl = null, historyAction = 'push') {
        if (ajaxAbortController) {
            ajaxAbortController.abort();
        }
        ajaxAbortController = new AbortController();
        const signal = ajaxAbortController.signal;

        const url = explicitUrl || buildHistoryUrl();
        const stats = document.querySelector('.center-stat-cards');
        const tableWrap = document.querySelector('#teacherHistoryResults');

        stats?.classList.add('teacher-history-loading');
        tableWrap?.classList.add('teacher-history-loading');

        fetch(url, {
            signal: signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(response) {
            if (!response.ok) {
                throw new Error('HTTP error! Status: ' + response.status);
            }
            return response.text();
        })
        .then(function(html) {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextStats = doc.querySelector('.center-stat-cards');
            const nextTableWrap = doc.querySelector('#teacherHistoryResults');

            if (nextStats && stats) {
                stats.innerHTML = nextStats.innerHTML;
            }
            if (nextTableWrap && tableWrap) {
                tableWrap.innerHTML = nextTableWrap.innerHTML;
            }

            if (historyAction === 'push') {
                window.history.pushState({}, '', url);
            }
        })
        .catch(function(error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Error loading history:', error);
        })
        .finally(function() {
            stats?.classList.remove('teacher-history-loading');
            tableWrap?.classList.remove('teacher-history-loading');
        });
    }

    function buildHistoryUrl() {
        const formData = new FormData(form);
        const params = new URLSearchParams();
        formData.forEach(function(value, key) {
            if (value !== null && value !== '') {
                params.append(key, value);
            }
        });

        const query = params.toString();
        const baseUrl = form.getAttribute('action') || window.location.pathname;

        return query ? `${baseUrl}?${query}` : baseUrl;
    }

    function handleHistoryPagination(e) {
        const link = e.target.closest('.center-pagination a, .pagination a, a.page-link');
        if (!link) {
            return;
        }

        e.preventDefault();
        loadTeacherHistory(null, link.href, 'push');
    }
</script>
@stop

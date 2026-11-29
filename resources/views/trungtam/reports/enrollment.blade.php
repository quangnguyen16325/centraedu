@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .enrollment-page * {
        box-sizing: border-box;
    }
    .enrollment-page .center-filter-fields > .enrollment-field-week {
        flex: 0 0 auto !important;
        min-width: 0 !important;
        max-width: none !important;
    }
    .enrollment-page .center-filter-fields > .enrollment-field-teacher {
        flex: 1 1 260px !important;
        min-width: 200px !important;
        max-width: 380px !important;
    }
    .enrollment-week-nav-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .enrollment-date-input {
        width: 140px;
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 0 8px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #0f172a !important;
        background: #ffffff !important;
        outline: none !important;
        text-align: center;
    }
    .enrollment-date-input:focus {
        border-color: var(--primary-color, #1E3A8A) !important;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12) !important;
    }
    .enrollment-nav-btn {
        width: 38px !important;
        min-width: 38px !important;
        max-width: 38px !important;
        height: 38px !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #475569 !important;
        text-decoration: none !important;
        transition: all 0.15s ease !important;
    }
    .enrollment-nav-btn:hover {
        background: #f8fafc !important;
        color: var(--primary-color, #1E3A8A) !important;
        border-color: var(--primary-color, #1E3A8A) !important;
    }
    .enrollment-page select.center-filter-select,
    .enrollment-page select#gv_id {
        width: 100% !important;
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 0 34px 0 12px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        background-size: 16px !important;
        outline: none !important;
        box-sizing: border-box !important;
        transition: all 0.2s ease !important;
    }
    .enrollment-page select.center-filter-select:focus,
    .enrollment-page select#gv_id:focus {
        border-color: var(--primary-color, #1E3A8A) !important;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12) !important;
    }
    .enrollment-page .select2-container {
        width: 100% !important;
        display: block !important;
    }
    .enrollment-page .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        display: flex !important;
        align-items: center !important;
        background: #ffffff !important;
    }
    .enrollment-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        line-height: 36px !important;
        padding-left: 12px !important;
        padding-right: 28px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
    }
    .enrollment-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        right: 8px !important;
    }
    .enrollment-page .select2-container--default .select2-selection--single .select2-selection__clear {
        height: 36px !important;
        line-height: 34px !important;
        margin-right: 20px !important;
        color: #64748b !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
    }
    .select2-dropdown {
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,.1) !important;
        font-size: 13px !important;
        z-index: 9999 !important;
    }
    .enrollment-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
        margin-bottom: 20px;
        position: relative;
    }
    .enrollment-panel-heading {
        align-items: center;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .enrollment-panel-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }
    .enrollment-muted {
        color: #64748b;
        font-size: 13px;
    }

    .enrollment-scroll-hint {
        display: none;
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
        align-items: center;
        gap: 8px;
    }

    .enrollment-table-wrap {
        position: relative;
        min-height: 200px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
    }
    .enrollment-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 1050px;
        table-layout: fixed;
    }
    .enrollment-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
        white-space: nowrap;
        border-right: 1px solid #f1f5f9;
    }
    .enrollment-table tbody td {
        padding: 12px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: top;
        color: #334155;
        border-right: 1px solid #f1f5f9;
    }
    .enrollment-table tbody tr:last-child td {
        border-bottom: none;
    }
    .enrollment-table tbody tr:hover td {
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.015) !important;
    }
    .enrollment-table th:first-child,
    .enrollment-table td:first-child {
        position: sticky;
        left: 0;
        z-index: 2;
        background: #fff;
        width: 240px;
        border-right: 2px solid #e2e8f0;
        text-align: left !important;
    }
    .enrollment-table th:first-child {
        z-index: 3;
        background: #f8fafc;
    }
    .enrollment-table tr:hover td:first-child {
        background: #fff !important;
    }

    .reg-user-cell .user-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 13.5px;
        margin-bottom: 2px;
        word-break: break-word;
    }
    .reg-user-cell .user-email {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        word-break: break-all;
    }

    .reg-request {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 8px 10px;
        margin-bottom: 6px;
        background: #f8fafc;
        color: #334155;
        line-height: 1.4;
        transition: all .15s ease;
    }
    .reg-request:last-child {
        margin-bottom: 0;
    }
    .reg-request strong {
        display: block;
        color: #0f172a;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 3px;
    }
    .reg-request .badge-tag {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        margin-right: 4px;
    }
    .reg-request.pending {
        background: #fff8e6;
        border-color: #fde68a;
    }
    .reg-request.pending .badge-tag {
        background: #fef3c7;
        color: #92400e;
    }
    .reg-request.approved {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }
    .reg-request.approved .badge-tag {
        background: #d1fae5;
        color: #065f46;
    }
    .reg-request.rejected {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .reg-request.rejected .badge-tag {
        background: #fee2e2;
        color: #991b1b;
    }
    .reg-request .req-meta {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }
    .rpt-loading-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255,255,255,0.75);
        backdrop-filter: blur(1.5px);
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: opacity .2s ease;
    }
    .rpt-loading-spinner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: var(--primary-color, #1E3A8A);
        font-size: 13px;
    }

    .class-history-empty {
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        margin: 10px 0;
        padding: 64px 32px;
        text-align: center;
    }
    .class-history-empty-icon {
        color: #94a3b8;
        display: block;
        font-size: 48px;
        margin-bottom: 16px;
        opacity: .7;
    }
    .class-history-empty-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .class-history-empty-message {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    @media (max-width: 1024px) {
        .enrollment-scroll-hint {
            display: flex;
        }
    }

    @media (max-width: 767px) {
        .enrollment-page .center-filter-fields > .enrollment-field-week,
        .enrollment-page .center-filter-fields > .enrollment-field-teacher {
            flex: 1 1 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }
        .enrollment-date-input {
            flex: 1;
            width: 100%;
        }
        .enrollment-panel {
            padding: 14px 12px !important;
            border-radius: 12px !important;
        }
        .enrollment-panel-heading {
            margin-bottom: 12px !important;
        }
        .enrollment-panel-title {
            font-size: 14px !important;
        }
        .enrollment-muted {
            font-size: 11.5px !important;
        }
        .enrollment-table-wrap {
            border-radius: 10px !important;
        }
        .enrollment-table {
            min-width: 880px !important;
        }
        .enrollment-table th:first-child,
        .enrollment-table td:first-child {
            width: 135px !important;
            min-width: 135px !important;
            max-width: 135px !important;
            padding: 8px 6px !important;
        }
        .enrollment-table th,
        .enrollment-table td {
            padding: 8px 6px !important;
            font-size: 11.5px !important;
        }
        .reg-user-cell .user-name {
            font-size: 11.5px !important;
            line-height: 1.25 !important;
        }
        .reg-user-cell .user-email {
            font-size: 9.5px !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }
        .reg-request {
            padding: 5px 6px !important;
            font-size: 11px !important;
        }
        .reg-request strong {
            font-size: 11px !important;
        }
        .reg-request .badge-tag {
            font-size: 9.5px !important;
            padding: 1px 5px !important;
        }
        .reg-request .req-meta {
            font-size: 10px !important;
        }
    }
</style>

<div id="enrollmentReportContainer" class="col-md-12 enrollment-page">
    <x-center.page-header
        title="Báo cáo đăng ký giảng viên"
        description="Hiển thị các yêu cầu báo nghỉ / đăng ký của giảng viên theo từng ngày trong tuần"
        icon="fa-calendar-check-o"
    >
        <x-slot name="actions">
            <button type="submit" form="frmEnrollment" name="export" value="csv" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>Xuất CSV</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="[
        [
            'label' => 'Giảng viên',
            'count' => number_format($summary['total_teachers'] ?? 0),
            'icon' => 'graduation-cap',
            'type' => 'primary'
        ],
        [
            'label' => 'Tổng request',
            'count' => number_format($summary['total_requests'] ?? 0),
            'icon' => 'paper-plane',
            'type' => 'info'
        ],
        [
            'label' => 'Chờ duyệt',
            'count' => number_format($summary['pending_requests'] ?? 0),
            'icon' => 'clock-o',
            'type' => 'warning'
        ],
        [
            'label' => 'Đã duyệt',
            'count' => number_format($summary['approved_requests'] ?? 0),
            'icon' => 'check-circle',
            'type' => 'success'
        ],
        [
            'label' => 'Từ chối',
            'count' => number_format($summary['rejected_requests'] ?? 0),
            'icon' => 'times-circle',
            'type' => 'danger'
        ]
    ]" />

    <x-center.filter-bar
        action="{{ request()->url() }}"
        id="frmEnrollment"
        title="Bộ lọc báo cáo đăng ký"
        :collapsible="true"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tìm mã GV, tên, email..."
        reset-url="{{ request()->url() }}"
    >
        <x-slot name="fields">
            <div class="enrollment-field-week">
                <label class="center-filter-label">Tuần chọn</label>
                <div class="enrollment-week-nav-group">
                    <a href="{{ request()->fullUrlWithQuery(['week' => $prevWeek]) }}" class="enrollment-nav-btn" title="Tuần trước">
                        <i class="fa fa-chevron-left"></i>
                    </a>
                    <input type="date" name="week" class="enrollment-date-input" value="{{ $filters['week'] ?? $weekStart->toDateString() }}" title="Chọn ngày tuần">
                    <a href="{{ request()->fullUrlWithQuery(['week' => $nextWeek]) }}" class="enrollment-nav-btn" title="Tuần sau">
                        <i class="fa fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="enrollment-field-teacher">
                <label class="center-filter-label" for="gv_id">Giảng viên</label>
                <select name="gv_id" id="gv_id" class="center-filter-select" style="width: 100%;">
                    <option value="">-- Tất cả giảng viên --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ (string)($filters['gv_id'] ?? '') === (string)$teacher->id ? 'selected' : '' }}>
                            {{ $teacher->hodem }} {{ $teacher->ten }} ({{ $teacher->email }})
                        </option>
                    @endforeach
                </select>
            </div>
        </x-slot>
    </x-center.filter-bar>

    <div id="enrollmentError" class="rpt-dash-error" style="display: none; margin-bottom: 16px;">
        <i class="fa fa-exclamation-triangle"></i> Có lỗi xảy ra khi tải dữ liệu. Vui lòng thử lại.
    </div>

    <div class="enrollment-panel">
        <div class="enrollment-panel-heading">
            <div>
                <div class="enrollment-panel-title">Lịch đăng ký / báo nghỉ theo tuần</div>
                <div class="enrollment-muted">
                    Hiển thị danh sách từ {{ \Carbon\Carbon::parse($weekStart)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($weekEnd)->format('d/m/Y') }}
                </div>
            </div>
        </div>

        <div class="enrollment-scroll-hint">
            <i class="fa fa-arrows-h"></i> Cuộn ngang để xem lịch các ngày trong tuần
        </div>

        <div id="enrollmentTableWrap" class="enrollment-table-wrap">
            <div id="enrollmentLoading" class="rpt-loading-overlay" style="display: none;">
                <div class="rpt-loading-spinner">
                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                    <span>Đang tải dữ liệu...</span>
                </div>
            </div>

            @if($rows->isEmpty())
                <div class="class-history-empty">
                    <i class="fa fa-folder-open-o class-history-empty-icon"></i>
                    <h4 class="class-history-empty-title">Không tìm thấy dữ liệu</h4>
                    <p class="class-history-empty-message">
                        Không có giảng viên hoặc yêu cầu đăng ký nào khớp với các bộ lọc đang chọn.
                    </p>
                </div>
            @else
                <table class="enrollment-table" data-skip-datatables="1">
                    <thead>
                        <tr>
                            <th>Giảng viên</th>
                            @foreach($weekDays as $day)
                                <th>{{ $day->label }}<br><span style="font-weight: 500; font-size: 10px; color: #94a3b8;">{{ $day->display }}</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td class="reg-user-cell" title="{{ $row->user_label }}">
                                    <div class="user-name">{{ $row->teacher_name }}</div>
                                    <div class="user-email">{{ $row->email }}</div>
                                </td>
                                @foreach($weekDays as $day)
                                    <td>
                                        @foreach($row->requests[$day->date] as $request)
                                            @php
                                                $statusKey = $request->trang_thai ?? 'cho_duyet';
                                                $statusMap = \App\Constants\BaoCaoConstants::ENROLLMENT_STATUS_MAP[$statusKey] ?? ['label' => $statusKey, 'class' => 'pending'];
                                            @endphp
                                            <div class="reg-request {{ $statusMap['class'] }}">
                                                <strong>{{ $request->ten_lop ?: 'Chưa chọn lớp' }}</strong>
                                                <div>
                                                    <span class="badge-tag">{{ $statusMap['label'] }}</span>
                                                    @if($request->so_tiet_nghi)
                                                        <span style="font-size: 11px; font-weight: 600;">{{ $request->so_tiet_nghi }} tiết</span>
                                                    @endif
                                                </div>
                                                @if($request->ly_do)
                                                    <div class="req-meta" title="{{ $request->ly_do }}">
                                                        Lý do: {{ \Illuminate\Support\Str::limit($request->ly_do, 35) }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @if(method_exists($rows, 'hasPages') && $rows->hasPages())
            <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="giảng viên" />
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    let enrollmentAbortController = null;

    function initEnrollmentReport() {
        const form = document.getElementById('frmEnrollment');

        if ($.fn.select2 && $('#gv_id').length) {
            $('#gv_id').select2({
                placeholder: "-- Tất cả giảng viên --",
                allowClear: true,
                width: '100%'
            }).off('change.enrollment').on('change.enrollment', function() {
                if (form && form.dataset.exporting !== '1') {
                    loadEnrollmentReport();
                }
            });
        }

        if (form) {
            form.querySelectorAll('button[name="export"]').forEach(function(button) {
                button.addEventListener('click', function() {
                    form.dataset.exporting = '1';
                });
            });

            form.addEventListener('submit', function(event) {
                if (form.dataset.exporting === '1') {
                    form.dataset.exporting = '';
                    return;
                }

                event.preventDefault();
                loadEnrollmentReport();
            });

            const dateInput = form.querySelector('input[name="week"]');
            if (dateInput) {
                dateInput.addEventListener('change', function() {
                    loadEnrollmentReport();
                });
            }

            bindEnrollmentLinks();
        }
    }

    function bindEnrollmentLinks() {
        const links = document.querySelectorAll('#enrollmentReportContainer a.enrollment-nav-btn, #enrollmentReportContainer .center-pagination a, #enrollmentReportContainer a.center-filter-btn-reset');
        links.forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                loadEnrollmentReport(link.href);
            });
        });
    }

    function loadEnrollmentReport(url) {
        const form = document.getElementById('frmEnrollment');
        let targetUrl = typeof url === 'string' ? url : null;

        if (!targetUrl && form) {
            const action = form.getAttribute('action') || window.location.pathname;
            const query = new URLSearchParams(new FormData(form)).toString();
            targetUrl = action + (query ? '?' + query : '');
        }

        if (!targetUrl) {
            return;
        }

        if (enrollmentAbortController) {
            enrollmentAbortController.abort();
        }
        enrollmentAbortController = new AbortController();

        const loadingOverlay = document.getElementById('enrollmentLoading');
        const errorAlert = document.getElementById('enrollmentError');
        if (loadingOverlay) loadingOverlay.style.display = 'flex';
        if (errorAlert) errorAlert.style.display = 'none';

        fetch(targetUrl, {
            signal: enrollmentAbortController.signal,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(response) {
            if (!response.ok) {
                throw new Error('HTTP error ' + response.status);
            }
            return response.text();
        })
        .then(function(html) {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextReport = doc.getElementById('enrollmentReportContainer');
            const currentReport = document.getElementById('enrollmentReportContainer');

            if (!nextReport || !currentReport) {
                return;
            }

            currentReport.replaceWith(nextReport);
            window.history.pushState(null, '', targetUrl);
            initEnrollmentReport();
        })
        .catch(function(error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Error loading enrollment report:', error);
            if (loadingOverlay) loadingOverlay.style.display = 'none';
            if (errorAlert) errorAlert.style.display = 'block';
        });
    }

    $(document).ready(initEnrollmentReport);
</script>
@stop

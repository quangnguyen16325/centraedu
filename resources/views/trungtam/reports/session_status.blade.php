@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<style>
    .session-status-report {
        float: none !important;
        width: 100% !important;
    }

    #fromDateInput, #toDateInput {
        display: none !important;
    }
    .session-status-report * {
        box-sizing: border-box;
    }
    .session-status-report .fa {
        font-family: 'FontAwesome' !important;
    }

    .recording-filter {
        margin-bottom: 20px;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        background: #fff;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
        overflow: hidden;
        position: relative;
        z-index: 10 !important;
        display: flex;
        flex-direction: column;
    }
    .recording-filter .recording-filter-toggle {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        width: 100%;
        height: auto;
        padding: 14px 20px !important;
        margin: 0 !important;
        border: 0 !important;
        border-radius: 15px 15px 0 0 !important;
        background: #fff;
        color: #0f172a !important;
        font-size: 14px;
        font-weight: 700 !important;
        line-height: 1.2;
        box-shadow: none;
        text-align: left;
        outline: none;
        cursor: pointer;
    }
    .recording-filter .recording-filter-toggle[aria-expanded="false"] {
        border-radius: 15px !important;
    }
    .recording-filter .recording-filter-toggle[aria-expanded="true"] {
        border-bottom: 1px solid #f1f5f9 !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .recording-filter .recording-filter-toggle:hover {
        border-color: #f1f5f9 !important;
        background: #fafbfc;
        color: #0f172a !important;
    }
    .recording-filter-toggle-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        margin-right: 10px;
        border-radius: 10px;
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
        color: var(--primary-color, #1E3A8A) !important;
        font-size: 14px;
        box-shadow: none !important;
    }
    .recording-filter-toggle-chevron {
        color: #94a3b8 !important;
        font-size: 13px !important;
        margin-left: auto !important;
        transition: transform 0.2s ease !important;
        transform: rotate(-90deg) !important;
    }
    .recording-filter .recording-filter-toggle[aria-expanded="true"] .recording-filter-toggle-chevron {
        transform: rotate(0deg) !important;
    }
    .recording-filter-body {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height .35s cubic-bezier(.4, 0, .2, 1), opacity .3s ease;
    }
    .recording-filter.is-expanded {
        overflow: visible;
    }
    .recording-filter.is-expanded .recording-filter-body {
        max-height: 1000px;
        opacity: 1;
        overflow: visible;
    }
    .recording-filter-primary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        padding: 16px 20px 0;
    }
    .recording-filter-secondary {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 14px;
        padding: 16px 20px 0;
        margin-top: 14px;
        padding-top: 14px;
        padding-bottom: 0;
        border-top: 1px dashed #e2e8f0;
    }
    .recording-field {
        display: grid;
        grid-template-rows: 14px 38px;
        gap: 6px;
        margin: 0 !important;
        min-width: 0;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }
    .recording-field > label {
        height: 14px;
        margin: 0;
        line-height: 14px;
    }
    .session-status-report .center-form-select__button,
    .session-status-control,
    .recording-field > .center-form-date input,
    .recording-field > .center-form-date .flatpickr-input,
    .recording-field > .center-form-date .form-control {
        width: 100% !important;
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #fff !important;
        color: #334155 !important;
        font: inherit !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-sizing: border-box !important;
        box-shadow: none !important;
        outline: none !important;
        transition: all .2s ease !important;
    }
    .session-status-control {
        padding: 0 14px !important;
    }
    .recording-field > .center-form-date {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
    }
    .recording-field > .center-form-date input,
    .recording-field > .center-form-date .flatpickr-input,
    .recording-field > .center-form-date .form-control {
        padding: 0 42px 0 14px !important;
        line-height: 38px !important;
    }
    select.session-status-control {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px;
        padding-right: 34px;
    }
    .session-status-control:focus {
        border-color: var(--primary-color, #1E3A8A);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .08);
        background-color: rgba(var(--primary-rgb, 30, 58, 138), .02);
    }
    .recording-filter-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        align-items: center;
        margin-top: 18px;
        padding: 12px 20px 16px;
        border-top: 1px dashed #e2e8f0;
    }
    .recording-filter-actions button,
    .recording-filter-actions a {
        align-self: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-width: 110px;
        height: 38px;
        padding: 0 20px;
        border: 0;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1 !important;
        margin: 0 !important;
        min-height: 38px !important;
        text-decoration: none;
        white-space: nowrap;
        box-sizing: border-box;
    }
    .recording-filter-actions button {
        background: var(--primary-color, #1E3A8A) !important;
        color: #fff !important;
        cursor: pointer !important;
        box-shadow: 0 3px 10px rgba(30, 58, 138, 0.15) !important;
    }
    .recording-filter-actions button:hover {
        background: var(--primary-dark, #172554) !important;
        transform: translateY(-1px) !important;
    }
    .recording-filter-actions .recording-filter-btn-reset {
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #475569 !important;
    }
    .recording-filter-actions .recording-filter-btn-reset:hover {
        background: #f8fafc !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
        transform: translateY(-1px) !important;
    }

    .recording-filter-actions button i,
    .recording-filter-actions a i {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .session-status-report .session-status-summary {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 12px;
    }
    .session-status-report .rpt-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        height: 26px;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 6px;
        box-sizing: border-box;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
    }
    .session-status-report .rpt-badge-neutral {
        background: #f1f5f9;
        color: #475569;
    }

    .session-status-report .session-status-btn-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #f1f5f9;
        color: #475569 !important;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .session-status-report .session-status-btn-link:hover {
        background: var(--primary-color, #1E3A8A);
        color: #ffffff !important;
        border-color: var(--primary-color, #1E3A8A);
        box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.15);
        transform: translateY(-1px);
    }
    .session-status-report .session-status-btn-link i {
        font-size: 11px;
        transition: transform 0.2s ease;
    }
    .session-status-report .session-status-btn-link:hover i {
        transform: translateX(1px);
    }

    @media (max-width: 767px) {
        .recording-filter-primary,
        .recording-filter-secondary {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            padding-right: 18px;
            padding-left: 18px;
        }
        .recording-filter-primary .recording-field:nth-child(3) {
            grid-column: span 2;
        }
        .recording-filter-secondary .recording-field:nth-child(1) {
            grid-column: span 2;
        }
        .recording-filter-secondary .recording-field:nth-child(2) {
            grid-column: span 2;
        }
        .recording-filter-actions {
            padding-right: 18px;
            padding-left: 18px;
        }
        .recording-filter-actions button,
        .recording-filter-actions a {
            flex: 1 !important;
            min-width: 0 !important;
            padding: 0 12px !important;
        }
    }
    @media (max-width: 600px) {

        .recording-filter-primary,
        .recording-filter-secondary {
            grid-template-columns: 1fr !important;
            gap: 12px;
            padding-right: 14px;
            padding-left: 14px;
        }
        .recording-filter-primary .recording-field:nth-child(3) {
            grid-column: span 1 !important;
        }
        .recording-filter-secondary .recording-field:nth-child(1) {
            grid-column: span 1 !important;
        }
        .recording-filter-secondary .recording-field:nth-child(2) {
            grid-column: span 1 !important;
        }
        .recording-filter-actions {
            padding-right: 14px;
            padding-left: 14px;
        }
    }

    @media (max-width: 480px) {
        .recording-filter-actions {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
        }
        .recording-filter-actions button,
        .recording-filter-actions a {
            width: 100% !important;
            flex: none !important;
            justify-content: center !important;
            text-align: center !important;
        }
    }
    .session-status-report .session-status-results.is-loading {
        opacity: 0.5;
        pointer-events: none;
    }
    .session-status-report .session-status-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 16px;
    }
    .session-status-report .rpt-btn-submit:disabled,
    .session-status-report .rpt-btn-reset.session-status-disabled {
        opacity: 0.6;
        cursor: not-allowed;
        pointer-events: none;
    }
    .session-status-report .rpt-table-wrap {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: #fff;
    }
    .session-status-report .rpt-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .session-status-report .rpt-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 16px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        white-space: nowrap;
    }
    .session-status-report .rpt-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #334155;
        white-space: nowrap;
    }
    .session-status-report .rpt-table tbody tr:hover td {
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.015);
    }
    .session-status-report .session-status-content {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap !important;
    }

    .session-status-report .order-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        margin-top: 20px;
    }
    .session-status-report .session-status-panel-heading {
        align-items: center;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .session-status-report .session-status-panel-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }
    .session-status-report .order-muted {
        color: #64748b;
        font-size: 13px;
    }
    .session-status-report .order-table-scroll-hint {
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
    @media (max-width: 1024px) {
        .session-status-report .order-table-scroll-hint {
            display: flex;
        }
    }


    .recording-field.has-error .center-form-date input,
    .recording-field.has-error .center-form-date .flatpickr-input,
    .recording-field.has-error .center-form-date .form-control,
    .recording-field.has-error .session-status-control {
        border-color: #ef4444 !important;
        background-color: #fef2f2 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08) !important;
    }

    .session-status-report .center-form-select__button:focus,
    .session-status-report .center-form-select.is-open .center-form-select__button,
    .session-status-report .center-form-date input:focus,
    .session-status-report .center-form-date .flatpickr-input:focus,
    .session-status-report .center-form-date .form-control:focus,
    .session-status-report .session-status-control:focus {
        border-color: #94a3b8 !important;
        outline: 0 !important;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.12) !important;
        background-color: #f8fafc !important;
    }
    .session-status-report .center-form-select__option:hover,
    .session-status-report .center-form-select__option.is-selected {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

</style>

<div class="session-status-report col-md-12">
    <x-center.page-header
        title="Trạng thái buổi học trực tuyến"
        description="Theo dõi tình trạng các buổi học trực tuyến"
        icon="fa-rss"
    />

    @php
        $statItems = [
            [
                'type' => 'info',
                'icon' => 'graduation-cap',
                'count' => $stats['total'],
                'label' => 'Tổng buổi',
            ],
            [
                'type' => 'success',
                'icon' => 'check-circle',
                'count' => $stats['completed'],
                'label' => 'Đã hoàn thành',
            ],
            [
                'type' => 'warning',
                'icon' => 'video-camera',
                'count' => $stats['live'],
                'label' => 'Đang diễn ra',
            ],
            [
                'type' => 'purple',
                'icon' => 'clock-o',
                'count' => $stats['pending'],
                'label' => 'Chưa học',
            ],
            [
                'type' => 'danger',
                'icon' => 'times-circle',
                'count' => $stats['cancelled'],
                'label' => 'Đã hủy',
            ]
        ];
    @endphp

    <x-center.stat-cards :items="$statItems" class="rpt-stats" />

    @php
        $hasActiveFilters = !empty($filters['from']) ||
                            !empty($filters['to']) ||
                            !empty($filters['lhp_id']) ||
                            !empty($filters['trang_thai']) ||
                            !empty($filters['search']);

        $classSelectOptions = collect($classes)->map(fn($c) => [
            'value' => (string)$c->id,
            'label' => $c->ten_lop,
            'title' => $c->ten_lop,
            'attributes' => []
        ])->toArray();

        $statusSelectOptions = collect($session_status_options)->map(fn($label, $value) => [
            'value' => (string)$value,
            'label' => $label,
            'title' => $label,
            'attributes' => []
        ])->values()->toArray();
    @endphp

    <form id="frmSessionStatus" class="recording-filter {{ $hasActiveFilters ? 'is-expanded' : '' }}" method="GET" action="{{ route('ad.center.report.sessionStatus') }}">
        <button id="recording-filter-toggle" class="recording-filter-toggle" type="button" aria-controls="frmSessionStatusContainer" aria-expanded="{{ $hasActiveFilters ? 'true' : 'false' }}">
            <span class="recording-filter-toggle-icon"><i class="fa fa-sliders"></i></span>
            <span>Bộ lọc</span>
            <i class="fa fa-chevron-down recording-filter-toggle-chevron"></i>
        </button>
        <div id="frmSessionStatusContainer" class="recording-filter-body" aria-hidden="{{ $hasActiveFilters ? 'false' : 'true' }}">
            <div class="recording-filter-primary">
                <div class="recording-field">
                    <label for="fromDateInput">Từ ngày</label>
                    <x-center.form-date id="fromDateInput" name="from" :value="$filters['from'] ?? ''" label="Từ ngày" />
                </div>
                <div class="recording-field">
                    <label for="toDateInput">Đến ngày</label>
                    <x-center.form-date id="toDateInput" name="to" :value="$filters['to'] ?? ''" label="Đến ngày" />
                </div>
                <div class="recording-field">
                    <label for="lhpSelect">Lớp học</label>
                    <x-center.form-select id="lhpSelect" name="lhp_id" :options="$classSelectOptions" :selected="isset($filters['lhp_id']) ? (string)$filters['lhp_id'] : ''" placeholder="Tất cả lớp" />
                </div>
            </div>

            <div class="recording-filter-secondary">
                <div class="recording-field">
                    <label for="classSearch">Tìm kiếm</label>
                    <input id="classSearch" type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="session-status-control" placeholder="Mã/Tên lớp, nội dung buổi học...">
                </div>
                <div class="recording-field">
                    <label for="statusSelect">Trạng thái</label>
                    <x-center.form-select id="statusSelect" name="trang_thai" :options="$statusSelectOptions" :selected="isset($filters['trang_thai']) ? (string)$filters['trang_thai'] : ''" placeholder="Tất cả trạng thái" />
                </div>
            </div>

            <div id="dateValidationError" class="recording-filter-error" style="display: none; color: #dc2626; font-size: 12px; font-weight: 600; padding: 10px 22px 0;">
                <i class="fa fa-exclamation-triangle"></i> Ngày bắt đầu không thể lớn hơn ngày kết thúc
            </div>

            <div class="recording-filter-actions">
                <button type="submit" class="rpt-btn-submit"><i class="fa fa-filter"></i> Lọc</button>
                <a href="{{ route('ad.center.report.sessionStatus') }}" class="rpt-btn-reset recording-filter-btn-reset" title="Đặt lại" {{ (empty($filters['from']) && empty($filters['to']) && empty($filters['lhp_id']) && empty($filters['search']) && empty($filters['trang_thai'])) ? 'hidden' : '' }}><i class="fa fa-refresh"></i> Đặt lại</a>
            </div>
        </div>
    </form>

    <div id="sessionStatusError" class="session-status-error" role="alert" hidden></div>

    <div id="sessionStatusResults" class="session-status-results">
        <div class="order-panel">
        <div class="session-status-panel-heading">
            <div>
                <div class="session-status-panel-title">Dữ liệu chi tiết trạng thái buổi học</div>
                <div class="order-muted">
                    Hiển thị {{ number_format($rows->total()) }} kết quả tìm kiếm theo bộ lọc
                </div>
            </div>
        </div>

        @if($rows->isEmpty())
            <div class="rpt-empty"><i class="fa fa-inbox"></i> Không có buổi học phù hợp với bộ lọc hiện tại</div>
        @else
            <div class="order-table-scroll-hint">
                <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>
            <div class="rpt-table-wrap">
                <table class="rpt-table" data-skip-datatables="true">
                    <thead>
                        <tr>
                            <th>Lớp</th>
                            <th>Ngày</th>
                            <th>Giờ</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $r)
                            <tr>
                                <td>{{ $r->ten_lop }}</td>
                                <td>{{ \Carbon\Carbon::parse($r->ngay_hoc)->format('d/m/Y') }}</td>
                                <td>{{ substr($r->gio_bat_dau ?? '', 0, 5) }}–{{ substr($r->gio_ket_thuc ?? '', 0, 5) }}</td>
                                <td class="session-status-content" title="{{ $r->noi_dung_giang ?? '' }}">{{ $r->noi_dung_giang ?? '—' }}</td>
                                <td><span class="rpt-badge {{ $r->status_badge_class }}">{{ $r->status_label }}</span></td>
                                <td>
                                    @if($r->meeting_view['has_meeting_link'])
                                        <a href="{{ $r->meeting_view['join_url'] }}" target="_blank" rel="noopener noreferrer" class="session-status-btn-link"><i class="fa fa-external-link" aria-hidden="true"></i> {{ $r->meeting_view['platform_info']['label'] }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if(method_exists($rows, 'hasPages'))
        @include('center.partials.center_pagination', [
            'paginator' => $rows,
            'itemLabel' => 'buổi học',
        ])
    @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const page = document.querySelector('.session-status-report');
    if (!page) {
        return;
    }

    const form = page.querySelector('#frmSessionStatus');
    const resultsContainer = page.querySelector('#sessionStatusResults');
    const errorBox = page.querySelector('#sessionStatusError');
    const submitBtn = form?.querySelector('.rpt-btn-submit');
    const resetBtn = form?.querySelector('.rpt-btn-reset');
    const searchInput = form?.querySelector('input[name="search"]');

    if (!form || !resultsContainer) {
        return;
    }

    let activeController = null;
    let requestSequence = 0;
    let searchTimeout = null;

    function setLoading(isLoading) {
        if (isLoading) {
            resultsContainer.classList.add('is-loading');
            resultsContainer.setAttribute('aria-busy', 'true');
            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (resetBtn) {
                resetBtn.classList.add('session-status-disabled');
                resetBtn.setAttribute('aria-disabled', 'true');
            }
        } else {
            resultsContainer.classList.remove('is-loading');
            resultsContainer.setAttribute('aria-busy', 'false');
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            if (resetBtn) {
                resetBtn.classList.remove('session-status-disabled');
                resetBtn.removeAttribute('aria-disabled');
            }
        }
    }

    function updateResetButtonVisibility() {
        if (!resetBtn) {
            return;
        }
        const hasActiveFilters = Array.from(form.querySelectorAll('input, select')).some(input => {
            return input.name !== '_token' && input.value.trim() !== '';
        });
        resetBtn.hidden = !hasActiveFilters;
    }

    function syncFormFromUrl(url) {
        const params = url.searchParams;
        const fields = ['from', 'to', 'lhp_id', 'trang_thai', 'search'];
        fields.forEach(name => {
            const input = form.querySelector(`[name="${name}"]`);
            if (input) {
                input.value = params.get(name) || '';
                if (input.tagName === 'SELECT') {
                    window.CenterFormSelect?.sync(input);
                }
                if (input.matches('[data-center-form-date-input]')) {
                    input.removeAttribute('min');
                    input.removeAttribute('max');
                    window.CenterFormDate?.sync(input);
                }
            }
        });
        validateDates();
        updateResetButtonVisibility();
    }

    function fetchResults(url = null, updateHistory = true, isPushState = true) {
        if (!validateDates()) {
            return;
        }

        setLoading(true);
        if (errorBox) {
            errorBox.hidden = true;
        }

        if (!url) {
            const urlObj = new URL(form.action || window.location.href);
            const params = new URLSearchParams();
            const formData = new FormData(form);
            for (const [key, val] of formData.entries()) {
                if (val.trim() !== '') {
                    params.set(key, val);
                }
            }
            urlObj.search = params.toString();
            url = urlObj.toString();
        }

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();
        const signal = activeController.signal;
        const currentSeq = ++requestSequence;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            signal: signal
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
            const incomingResults = doc.getElementById('sessionStatusResults');
            const incomingStats = doc.querySelector('.rpt-stats');

            if (!incomingResults || !incomingStats) {
                throw new Error('Invalid response structure');
            }

            resultsContainer.innerHTML = incomingResults.innerHTML;

            const statsContainer = page.querySelector('.rpt-stats');
            if (statsContainer) {
                statsContainer.innerHTML = incomingStats.innerHTML;
            }

            if (updateHistory) {
                if (isPushState) {
                    window.history.pushState({}, '', url);
                } else {
                    window.history.replaceState({}, '', url);
                }
            }
            updateResetButtonVisibility();
        })
        .catch(error => {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Session status fetch error:', error);
            if (currentSeq === requestSequence && errorBox) {
                errorBox.textContent = `Không thể tải dữ liệu (${error.message}). Vui lòng thử lại.`;
                errorBox.hidden = false;
            }
        })
        .finally(() => {
            if (currentSeq === requestSequence) {
                setLoading(false);
            }
        });
    }

    const filterToggle = document.getElementById('recording-filter-toggle');
    if (filterToggle) {
        filterToggle.addEventListener('click', function() {
            const container = document.getElementById('frmSessionStatusContainer');
            if (!container) {
                return;
            }

            const isExpanded = filterToggle.getAttribute('aria-expanded') === 'true';
            filterToggle.setAttribute('aria-expanded', String(!isExpanded));
            container.setAttribute('aria-hidden', String(isExpanded));
            form.classList.toggle('is-expanded', !isExpanded);

            if (isExpanded) {
                container.style.maxHeight = '0px';
                container.style.opacity = '0';
            } else {
                container.style.maxHeight = '1000px';
                container.style.opacity = '1';
            }
        });
    }

    const fromInput = document.getElementById('fromDateInput');
    const toInput = document.getElementById('toDateInput');
    const errorMsg = document.getElementById('dateValidationError');

    function isDateField(field) {
        return field?.matches('[data-center-form-date-input]');
    }

    function hasIncompleteDateValue(field) {
        if (!isDateField(field) || !field.value) {
            return false;
        }

        const match = field.value.match(/^(\d{4})-\d{2}-\d{2}$/);
        return !match || parseInt(match[1], 10) < 1000;
    }

    function isPendingDateInput(field) {
        return isDateField(field)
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

    if (fromInput && toInput) {
        fromInput.addEventListener('change', function() {
            validateDates();
        });

        toInput.addEventListener('change', function() {
            validateDates();
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        clearTimeout(searchTimeout);
        fetchResults(null, true, true);
    });

    form.addEventListener('change', function(e) {
        updateResetButtonVisibility();
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            updateResetButtonVisibility();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (resetBtn.classList.contains('session-status-disabled')) {
                return;
            }
            clearTimeout(searchTimeout);
            form.reset();
            form.querySelectorAll('input, select').forEach(input => {
                if (input.name !== '_token') {
                    input.value = '';
                    if (input.tagName === 'SELECT') {
                        window.CenterFormSelect?.sync(input);
                    }
                    if (input.matches('[data-center-form-date-input]')) {
                        input.removeAttribute('min');
                        input.removeAttribute('max');
                        window.CenterFormDate?.clear(input);
                    }
                }
            });
            validateDates();
            fetchResults(null, true, true);
        });
    }

    document.addEventListener('click', function(e) {
        const link = e.target.closest('#sessionStatusResults .center-pagination a') || e.target.closest('#sessionStatusResults .pagination a');
        if (link) {
            e.preventDefault();
            if (resultsContainer.classList.contains('is-loading')) {
                return;
            }
            clearTimeout(searchTimeout);
            fetchResults(link.href, true, true);
        }
    });

    window.addEventListener('popstate', function() {
        clearTimeout(searchTimeout);
        const url = new URL(window.location.href);
        syncFormFromUrl(url);
        fetchResults(url.toString(), false);
    });
});
</script>
@stop

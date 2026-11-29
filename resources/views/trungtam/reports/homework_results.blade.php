@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@php
    use App\Constants\BaoCaoConstants;
@endphp
<link rel="stylesheet" href="/css/center-data-table.css">
<style>
    .hw-report { font-family: Inter, system-ui, sans-serif; color: #0f172a; max-width: 100%; padding-bottom: 32px; }
    .hw-report .hw-filter-field { flex: 1 1 155px; min-width: 145px; max-width: 225px; }
    .hw-report .hw-filter-field--class { flex-basis: 210px; max-width: 290px; }
    .hw-report .center-filter-search-box { flex: 1.4 1 210px !important; }
    .hw-report .hw-request-error { align-items: center; gap: 8px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; color: #991b1b; display: flex; font-size: 13px; font-weight: 600; margin-bottom: 16px; padding: 12px 14px; }
    .hw-report .hw-request-error[hidden], .hw-report .hw-detail-overlay[hidden] { display: none; }
    .hw-report .hw-results { position: relative; min-height: 120px; }
    .hw-report .hw-results-loading { align-items: center; background: rgba(255,255,255,.82); color: var(--primary-color,#1E3A8A); display: none; font-weight: 700; inset: 0; justify-content: center; position: absolute; z-index: 5; }
    .hw-report .hw-results[aria-busy="true"] .hw-results-loading { display: flex; }
    .hw-report .hw-table { font-size: 12px; }
    .hw-report .hw-table th, .hw-report .hw-table td { overflow-wrap: anywhere; padding: 9px 8px; white-space: normal; }
    .hw-report .hw-table .hw-cell-ellipsis { overflow: hidden; text-overflow: ellipsis; }
    .hw-report .hw-class-line, .hw-report .hw-score-line { align-items: flex-start; display: flex; flex-direction: column; gap: 3px; min-width: 0; }
    .hw-report .hw-class-name { min-width: 0; overflow: hidden; text-overflow: ellipsis; }
    .hw-report .hw-class-code, .hw-report .hw-scored-count { color: #64748b; font-size: 12px; flex: 0 0 auto; }
    .hw-report .hw-count { display: inline-block; border-radius: 999px; padding: 3px 7px; font-weight: 700; }
    .hw-report .hw-count--required { background: #eff6ff; color: #1d4ed8; }
    .hw-report .hw-count--submitted { background: #ecfdf5; color: #047857; }
    .hw-report .hw-progress { align-items: center; display: flex; gap: 6px; min-width: 100px; }
    .hw-report .hw-progress-track { background: #e2e8f0; border-radius: 999px; flex: 1; height: 8px; overflow: hidden; }
    .hw-report .hw-progress-fill { background: #b91c1c; height: 100%; }
    .hw-report .hw-progress--success .hw-progress-fill { background: #10b981; }
    .hw-report .hw-progress--warning .hw-progress-fill { background: #f59e0b; }
    .hw-report .hw-progress--danger .hw-progress-fill { background: #ef4444; }
    .hw-report .hw-action { align-items: center; background: #fff; border: 1px solid #d5dce8; border-radius: 8px; color: var(--primary-color,#1E3A8A); display: inline-flex; font-size: 12px; font-weight: 700; gap: 6px; padding: 7px 10px; white-space: nowrap; }
    .hw-report .hw-action:hover { background: #fff7f7; }
    .hw-report .hw-student-name { color: #0f172a; display: block; font-weight: 700; line-height: 1.35; }
    .hw-report .hw-student-meta { color: #64748b; display: block; font-size: 11px; line-height: 1.35; margin-top: 2px; }
    .hw-report .hw-assignment-metrics { display: flex; flex-wrap: wrap; gap: 5px; }
    .hw-report .hw-kaiwa-note { align-items: flex-start; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; color: #92400e; display: flex; font-size: 12px; gap: 8px; margin: -4px 0 16px; padding: 9px 12px; }
    .hw-report .hw-empty { color: #64748b; padding: 42px 16px; text-align: center; }
    .hw-report .hw-detail-overlay { align-items: center; background: rgba(15,23,42,.48); backdrop-filter: blur(3px); display: flex; inset: 0; justify-content: center; padding: 16px; position: fixed; z-index: 10000; }
    .hw-report .hw-detail-modal { background: #fff; border-radius: 14px; box-shadow: 0 20px 60px rgba(15,23,42,.2); max-height: calc(100vh - 32px); max-width: 950px; overflow: auto; width: 100%; }
    .hw-report .hw-detail-head { align-items: flex-start; border-bottom: 1px solid #e2e8f0; display: flex; gap: 16px; justify-content: space-between; padding: 18px 20px; }
    .hw-report .hw-detail-head h3 { font-size: 16px; font-weight: 800; margin: 0; }
    .hw-report .hw-detail-head p { color: #64748b; font-size: 12px; margin: 4px 0 0; }
    .hw-report .hw-detail-close { background: #f1f5f9; border: 0; border-radius: 8px; color: #475569; flex: 0 0 32px; height: 32px; }
    .hw-report .hw-detail-body { padding: 18px 20px; }
    .hw-report .hw-detail-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 4px 8px; white-space: nowrap; }
    .hw-report .hw-detail-badge--success { background: #dcfce7; color: #166534; }
    .hw-report .hw-detail-badge--warning { background: #fef3c7; color: #92400e; }
    .hw-report .hw-detail-badge--danger { background: #fee2e2; color: #991b1b; }
    @media (max-width: 767.98px) {
        .hw-report { padding-left: 0; padding-right: 0; }
        .hw-report .hw-filter-field { flex: 0 0 auto; max-width: 100%; width: 100%; }
        .hw-report .center-filter-search-box { flex: 0 0 auto !important; }
        .hw-report .hw-detail-modal { max-height: calc(100vh - 16px); }
        .hw-report .hw-detail-overlay { padding: 8px; }
    }
</style>
<div class="col-md-12 hw-report" id="homeworkReport">
    <x-center.page-header :title="BaoCaoConstants::HOMEWORK_REPORT_TITLE" :description="BaoCaoConstants::HOMEWORK_REPORT_SUBTITLE" icon="fa-pencil-square-o">
        <x-slot name="actions">
            <button type="button" id="homeworkExportBtn" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i> <span>{{ BaoCaoConstants::HOMEWORK_REPORT_EXPORT_LABEL }}</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <div class="hw-kaiwa-note">
        <i class="fa fa-info-circle" aria-hidden="true"></i>
        <span>Báo cáo này chỉ thống kê bài tập về nhà của các lớp thuộc chương trình Kaiwa. Bài tập và bài thi thuộc chương trình khác được theo dõi tại báo cáo kết quả thi/kiểm tra.</span>
    </div>

    <div class="hw-request-error" id="homeworkReportError" role="alert" hidden>
        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
        <span>Không thể tải báo cáo bài tập Kaiwa. Vui lòng thử lại.</span>
    </div>
    <div id="homeworkReportStats" aria-live="polite">
        <x-center.stat-cards :items="$statCards" />
    </div>
    <x-center.filter-bar
        id="homeworkReportFilter"
        :action="route('ad.center.report.homeworkResults')"
        method="GET"
        title=""
        :collapsible="false"
        search-name=""
        :reset-url="route('ad.center.report.homeworkResults')"
    >
        <x-slot:fields>
            <div class="hw-filter-field hw-filter-field--class">
                <label class="center-filter-label" for="homework-class">Lớp Kaiwa</label>
                <x-center.searchable-select id="homework-class" name="lhp_id" :options="$classOptions" :selected="(string)($filters['lhp_id'] ?? '')" placeholder="Tất cả lớp Kaiwa" search-placeholder="Tìm lớp Kaiwa..." />
            </div>
            <div class="hw-filter-field">
                <label class="center-filter-label" for="homework-sort">Thời gian nộp</label>
                <x-center.form-select id="homework-sort" name="sort_order" :options="$sortOptions" :selected="$filters['sort_order']" :show-placeholder="false" />
            </div>
            <div class="hw-filter-field">
                <label class="center-filter-label" for="homework-page-length">Số dòng</label>
                <x-center.form-select id="homework-page-length" name="page_length" :options="$pageLengthOptions" :selected="(string)$filters['page_length']" :show-placeholder="false" />
            </div>
            <div class="center-filter-search-box">
                <label class="center-filter-label" for="homework-search">Tìm kiếm</label>
                <i class="fa fa-search center-filter-search-icon" aria-hidden="true"></i>
                <input class="center-filter-search-input" id="homework-search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="MSSV, họ tên hoặc email..." autocomplete="off">
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="hw-results" id="homeworkReportResults" aria-busy="false">
        <div class="hw-results-loading" role="status"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i>&nbsp; Đang tải kết quả...</div>
        @if($loadError)
            <div class="hw-request-error" role="alert"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i><span>{{ $loadError }}</span></div>
        @endif
        <section class="center-data-table-panel" aria-live="polite">
            <div class="center-data-table-panel-head">
                <strong class="center-data-table-panel-title">Kết quả bài tập về nhà Kaiwa</strong>
                <span class="center-data-table-panel-meta">Hiển thị {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} / {{ $rows->total() }} học viên–lớp Kaiwa trong bộ lọc.</span>
            </div>
            @if($rows->isEmpty())
                <div class="hw-empty"><i class="fa fa-inbox" aria-hidden="true"></i> Chưa có bài tập Kaiwa hoặc kết quả phù hợp với bộ lọc.</div>
            @else
                <div class="center-data-table-scroll-hint" role="status"><i class="fa fa-arrows-h" aria-hidden="true"></i><span>Cuộn ngang để xem toàn bộ thông tin bảng</span></div>
                <x-center.data-table min-width="900" label="Kết quả bài tập về nhà Kaiwa" table-class="hw-table">
                    <x-slot:head>
                        <tr>
                            <th style="width: 5%">STT</th><th style="width: 25%">Học viên</th><th style="width: 23%">Lớp Kaiwa</th>
                            <th style="width: 17%">Bài tập</th><th style="width: 14%">Hoàn thành</th><th style="width: 9%">Điểm TB</th><th style="width: 7%">Chi tiết</th>
                        </tr>
                    </x-slot:head>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $rows->firstItem() + $loop->index }}</td>
                            <td title="{{ $row->ho_ten }} · {{ $row->masv }} · {{ $row->email ?: '—' }}">
                                <span class="hw-student-name">{{ $row->ho_ten }}</span>
                                <span class="hw-student-meta">{{ $row->masv }}</span>
                                <span class="hw-student-meta hw-cell-ellipsis">{{ $row->email ?: '—' }}</span>
                            </td>
                            <td title="{{ $row->ten_lop }}{{ $row->ma_lop ? ' · ' . $row->ma_lop : '' }}">
                                <span class="hw-class-line">
                                    <strong class="hw-class-name">{{ $row->ten_lop }}</strong>
                                    @if($row->ma_lop)<span class="hw-class-code">{{ $row->ma_lop }}</span>@endif
                                </span>
                            </td>
                            <td>
                                <div class="hw-assignment-metrics">
                                    <span class="hw-count hw-count--required">Phải làm {{ $row->so_bai_phai_lam }}</span>
                                    <span class="hw-count hw-count--submitted">Đã nộp {{ $row->so_bai_da_lam }}</span>
                                </div>
                                <span class="hw-student-meta">Đã chấm {{ $row->so_bai_da_cham }}</span>
                            </td>
                            <td>
                                <div class="hw-progress hw-progress--{{ $row->progress_variant }}">
                                    <div class="hw-progress-track"><div class="hw-progress-fill" style="width: {{ $row->ti_le_hoan_thanh }}%"></div></div>
                                    <strong>{{ $row->ti_le_hoan_thanh }}%</strong>
                                </div>
                            </td>
                            <td><span class="hw-score-line"><strong>{{ $row->diem_trung_binh_display }}</strong></span></td>
                            <td><button type="button" class="hw-action" title="Xem chi tiết" aria-label="Xem chi tiết bài tập của {{ $row->ho_ten }}" data-homework-detail="{{ route('ad.center.report.homeworkResults.detail', ['masv' => $row->masv, 'lhp_id' => $row->center_lhp_id]) }}"><i class="fa fa-eye" aria-hidden="true"></i></button></td>
                        </tr>
                    @endforeach
                </x-center.data-table>
                <x-center.pagination :paginator="$rows" :query="$paginationQuery" item-label="học viên–lớp Kaiwa" />
            @endif
        </section>
    </div>

    <div class="hw-detail-overlay" id="homeworkDetailOverlay" role="dialog" aria-modal="true" aria-label="Chi tiết kết quả bài tập" hidden>
        <div class="hw-detail-modal">
            <div id="homeworkDetailContent"></div>
        </div>
    </div>
</div>
<script>
(() => {
    const form = document.getElementById('homeworkReportFilter');
    const stats = document.getElementById('homeworkReportStats');
    const results = document.getElementById('homeworkReportResults');
    const error = document.getElementById('homeworkReportError');
    const overlay = document.getElementById('homeworkDetailOverlay');
    const detailContent = document.getElementById('homeworkDetailContent');
    const exportButton = document.getElementById('homeworkExportBtn');
    if (!form || !stats || !results || !error || !overlay || !detailContent) return;

    let reportController = null;
    let detailController = null;
    const showError = message => {
        error.querySelector('span').textContent = message;
        error.hidden = false;
    };

    const updateScrollHints = region => {
        region.querySelectorAll('.center-data-table-scroll-hint').forEach(hint => {
            const wrap = hint.parentElement.querySelector('.center-data-table-wrap');
            hint.style.display = wrap && wrap.scrollWidth > wrap.clientWidth + 1 ? 'flex' : 'none';
        });
    };

    const loadReport = url => {
        if (reportController) reportController.abort();
        const controller = new AbortController();
        reportController = controller;
        error.hidden = true;
        results.setAttribute('aria-busy', 'true');

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(response => {
                if (!response.ok) throw new Error('report');
                return response.text();
            })
            .then(html => {
                if (reportController !== controller) return;
                const parsed = new DOMParser().parseFromString(html, 'text/html');
                const nextStats = parsed.getElementById('homeworkReportStats');
                const nextResults = parsed.getElementById('homeworkReportResults');
                if (!nextStats || !nextResults) throw new Error('response');
                stats.innerHTML = nextStats.innerHTML;
                results.innerHTML = nextResults.innerHTML;
                window.requestAnimationFrame(() => updateScrollHints(results));
                window.history.pushState({}, '', url);
            })
            .catch(exception => {
                if (exception.name !== 'AbortError' && reportController === controller) {
                    showError('Không thể tải báo cáo. Vui lòng thử lại.');
                }
            })
            .finally(() => {
                if (reportController === controller) {
                    reportController = null;
                    results.setAttribute('aria-busy', 'false');
                }
            });
    };

    const filterUrl = () => {
        const url = new URL(form.action, window.location.origin);
        const values = new FormData(form);
        values.forEach((value, key) => {
            if (value !== '') url.searchParams.set(key, value);
        });
        return url.toString();
    };

    form.addEventListener('submit', event => {
        event.preventDefault();
        loadReport(filterUrl());
    });

    exportButton?.addEventListener('click', () => {
        const url = new URL(filterUrl());
        url.searchParams.delete('page');
        url.searchParams.set('export', '{{ BaoCaoConstants::HOMEWORK_REPORT_EXPORT_TYPE }}');
        window.location.href = url.toString();
    });

    form.querySelector('.center-filter-btn-reset')?.addEventListener('click', event => {
        event.preventDefault();
        form.querySelector('[name="lhp_id"]').value = '';
        form.querySelector('[name="sort_order"]').value = 'latest';
        form.querySelector('[name="page_length"]').value = '10';
        form.querySelector('[name="search"]').value = '';
        window.CenterSearchableSelect?.sync(form.querySelector('[name="lhp_id"]'));
        form.querySelectorAll('[name="sort_order"], [name="page_length"]').forEach(select => window.CenterFormSelect?.sync(select));
        loadReport(form.action);
    });

    results.addEventListener('click', event => {
        const paginationLink = event.target.closest('.center-pagination-wrapper a[href]');
        if (paginationLink) {
            event.preventDefault();
            loadReport(paginationLink.href);
            return;
        }

        const detailButton = event.target.closest('[data-homework-detail]');
        if (!detailButton) return;
        if (detailController) detailController.abort();
        const controller = new AbortController();
        detailController = controller;
        overlay.hidden = false;
        detailContent.innerHTML = '<div class="hw-detail-body" role="status">Đang tải chi tiết...</div>';

        fetch(detailButton.dataset.homeworkDetail, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(response => {
                if (!response.ok) throw new Error('detail');
                return response.text();
            })
            .then(html => {
                if (detailController === controller) {
                    detailContent.innerHTML = html;
                    window.requestAnimationFrame(() => updateScrollHints(detailContent));
                }
            })
            .catch(exception => {
                if (exception.name !== 'AbortError' && detailController === controller) {
                    detailContent.innerHTML = '<div class="hw-detail-body" role="alert">Không thể tải chi tiết. Hãy đóng cửa sổ và thử lại.</div>';
                }
            });
    });

    const closeDetail = () => {
        if (detailController) detailController.abort();
        detailController = null;
        overlay.hidden = true;
        detailContent.innerHTML = '';
    };

    overlay.addEventListener('click', event => {
        if (event.target === overlay || event.target.closest('[data-homework-detail-close]')) closeDetail();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !overlay.hidden) closeDetail();
    });
    window.addEventListener('resize', () => {
        updateScrollHints(results);
        updateScrollHints(detailContent);
    });
    window.addEventListener('popstate', () => window.location.reload());
    updateScrollHints(results);
})();
</script>
@endsection

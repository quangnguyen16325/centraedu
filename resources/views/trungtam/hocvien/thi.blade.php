@extends("trungtam.center_sv_master")
@section("page_title", "Tổng hợp bài thi")
@section("content")
@php
    $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
    $totalExams = $exams->count();
    $attemptedExams = $exams->where('best_score', '!==', null)->count();
    $passedExams = $exams->filter(fn ($e) => !empty($e->best_attempt_passed) && (!empty($e->can_show_result) || (int) ($e->publish_grade ?? 0) === 1))->count();
    $failedOrPendingExams = max(0, $attemptedExams - $passedExams);

    $courseOptions = $grouped->keys()
        ->filter(fn ($khName) => !empty($khName))
        ->values()
        ->map(fn ($khName) => ['value' => (string) $khName, 'label' => (string) $khName])
        ->all();

    $statusOptions = [
        ['value' => 'new', 'label' => 'Chưa thi'],
        ['value' => 'pass', 'label' => 'Đã đạt'],
        ['value' => 'fail', 'label' => 'Chưa đạt'],
        ['value' => 'pending', 'label' => 'Chờ công bố'],
        ['value' => 'ended', 'label' => 'Đã quá hạn'],
    ];

    $formatNum = static function ($val): string {
        $formatted = rtrim(rtrim(number_format((float) $val, 2, '.', ''), '0'), '.');
        return $formatted === '' ? '0' : $formatted;
    };
@endphp

<style>
.ex-page {
    --ex-primary: var(--primary-color, #0D1830);
    --ex-primary-hover: var(--primary-dark, #071026);
    --ex-primary-soft: rgba(var(--primary-rgb, 13, 24, 48), 0.08);
    --ex-success: #059669;
    --ex-success-soft: #ecfdf5;
    --ex-danger: #dc2626;
    --ex-danger-soft: #fef2f2;
    --ex-warning: #d97706;
    --ex-warning-soft: #fffbeb;
    --ex-text-main: #0f172a;
    --ex-text-muted: #64748b;
    --ex-border: #e2e8f0;
    padding-bottom: 44px;
}

.ex-page .center-page-header {
    background: linear-gradient(105deg, #111827, #202a50 58%, #3730a3);
    margin-bottom: 20px;
}

.ex-page .center-page-header-copy {
    flex: 1 1 320px;
    min-width: 0;
}

.ex-page .center-page-header-copy > div:not(.center-page-header-icon) {
    flex: 1 1 auto;
    min-width: 0;
}

.ex-header-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #f8fafc;
    font-size: 12px;
    font-weight: 600;
}

.ex-header-chip.is-pass {
    background: rgba(16, 185, 129, 0.22);
    border-color: rgba(52, 211, 153, 0.4);
    color: #d1fae5;
}

/* Stat Grid */
.ex-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.ex-stat-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    border: 1px solid var(--ex-border);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.ex-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}

.ex-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.ex-stat-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.ex-stat-val {
    font-size: 22px;
    font-weight: 800;
    color: var(--ex-text-main);
    line-height: 1.2;
}

.ex-stat-label {
    font-size: 12px;
    color: var(--ex-text-muted);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-top: 2px;
}

/* Filter Toolbar */
.ex-toolbar {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--ex-border);
    padding: 16px 18px;
    margin-bottom: 22px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
}

.ex-filter-group {
    display: grid;
    grid-template-columns: minmax(220px, 1.4fr) minmax(190px, 1fr) minmax(180px, 0.9fr) auto auto;
    gap: 12px;
    align-items: center;
}

.ex-search-box {
    position: relative;
    min-width: 0;
}

.ex-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
}

.ex-search-box input {
    width: 100%;
    height: 42px;
    padding: 0 14px 0 38px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    font-weight: 500;
    background: #f8fafc;
    color: var(--ex-text-main);
    outline: none;
    transition: all 0.2s ease;
}

.ex-search-box input:hover {
    border-color: #94a3b8;
    background: #ffffff;
}

.ex-search-box input:focus {
    border-color: var(--ex-primary);
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 13, 24, 48), 0.12);
}

.ex-toolbar .center-form-select {
    width: 100%;
    margin: 0;
}

.ex-toolbar .center-form-select__button {
    height: 42px;
    border-radius: 12px;
    background: #f8fafc;
    border-color: #cbd5e1;
    font-size: 13px;
    font-weight: 600;
}

.btn-filter {
    height: 42px;
    padding: 0 18px;
    border-radius: 12px;
    border: none;
    background: var(--ex-primary);
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.18s ease;
    white-space: nowrap;
}

.btn-filter:hover {
    background: var(--ex-primary-hover);
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

.btn-reset {
    height: 42px;
    padding: 0 15px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.18s ease;
    white-space: nowrap;
}

.btn-reset:hover {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}

/* Section Head & View Toggle */
.section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.section-title {
    font-size: 17px;
    font-weight: 800;
    color: var(--ex-text-main);
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.section-title .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--ex-primary);
}

.view-toggle {
    background: #e2e8f0;
    padding: 4px;
    border-radius: 10px;
    display: inline-flex;
    gap: 4px;
}

.view-btn {
    padding: 6px 14px;
    border-radius: 8px;
    border: none;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    background: transparent;
    color: #475569;
    transition: all 0.18s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.view-btn.active {
    background: #ffffff;
    color: var(--ex-primary);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
}

/* Course Group & Card Grid */
.class-group {
    margin-bottom: 28px;
}

.group-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
    padding: 11px 16px;
    background: #ffffff;
    border: 1px solid var(--ex-border);
    border-left: 4px solid var(--ex-primary);
    border-radius: 12px;
    font-weight: 800;
    color: var(--ex-text-main);
    font-size: 15px;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.02);
}

.group-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.group-header-left i {
    color: var(--ex-primary);
}

.group-count-badge {
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    background: var(--ex-primary-soft);
    color: var(--ex-primary);
    border-radius: 999px;
    white-space: nowrap;
}

.ex-card-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.ex-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--ex-border);
    padding: 20px;
    transition: all 0.22s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}

.ex-card:hover {
    border-color: rgba(var(--primary-rgb, 13, 24, 48), 0.35);
    box-shadow: 0 12px 24px -8px rgba(var(--primary-rgb, 13, 24, 48), 0.14);
    transform: translateY(-2px);
}

.ex-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}

.ex-class-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    max-width: 65%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ex-card-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--ex-text-main);
    margin: 0 0 6px;
    line-height: 1.45;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.ex-card-sub {
    font-size: 12px;
    font-weight: 600;
    color: var(--ex-text-muted);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.ex-meta-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 10px;
    padding: 12px;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    margin-bottom: 12px;
}

.ex-meta-cell {
    font-size: 12px;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 7px;
    font-weight: 600;
}

.ex-meta-cell i {
    color: var(--ex-primary);
    width: 14px;
    text-align: center;
    flex-shrink: 0;
}

.ex-dates-row {
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 12px;
}

/* Result Summary Box inside Card */
.ex-result-box {
    margin-top: auto;
    margin-bottom: 14px;
    padding: 11px 13px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
    text-align: center;
}

.ex-result-box.is-pass {
    background: #f0fdf4;
    border-color: #bbf7d0;
}

.ex-result-box.is-fail {
    background: #fef2f2;
    border-color: #fecaca;
}

.ex-result-box.is-pending {
    background: #fffbeb;
    border-color: #fde68a;
}

.ex-res-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}

.ex-res-col + .ex-res-col {
    border-left: 1px solid rgba(148, 163, 184, 0.25);
}

.ex-res-lbl {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: #64748b;
}

.ex-res-val {
    font-size: 13px;
    font-weight: 800;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ex-card-footer {
    margin-top: auto;
    padding-top: 14px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    flex-wrap: wrap;
}

/* Status Badges */
.status-badge {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
}

.status-pass { background: #dcfce7; color: #166534; }
.status-fail { background: #fee2e2; color: #991b1b; }
.status-new { background: var(--ex-primary-soft); color: var(--ex-primary); }
.status-pending { background: #fef3c7; color: #92400e; }
.status-ended { background: #f1f5f9; color: #64748b; }

/* Action Buttons */
.btn-start {
    background: var(--ex-primary);
    color: #ffffff !important;
    border: 1px solid var(--ex-primary);
    border-radius: 10px;
    padding: 8px 15px;
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.18s ease;
    text-decoration: none !important;
    white-space: nowrap;
}

.btn-start:hover {
    background: var(--ex-primary-hover);
    border-color: var(--ex-primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

.btn-review {
    background: #ffffff;
    color: #1e293b !important;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 8px 13px;
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.18s ease;
    text-decoration: none !important;
    white-space: nowrap;
}

.btn-review:hover {
    background: var(--ex-primary-soft);
    border-color: var(--ex-primary);
    color: var(--ex-primary) !important;
}

.btn-disabled {
    background: #f1f5f9 !important;
    color: #94a3b8 !important;
    cursor: not-allowed;
    border: 1px solid #e2e8f0 !important;
    pointer-events: none;
    box-shadow: none !important;
}

/* Table View */
.table-wrap {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--ex-border);
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
}

.custom-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 860px;
}

.custom-table th {
    padding: 13px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 800;
    color: #475569;
    border-bottom: 1px solid var(--ex-border);
    background: #f8fafc;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.custom-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    color: var(--ex-text-main);
    vertical-align: middle;
}

.custom-table tbody tr:hover td {
    background: #f8fafc;
}

.custom-table tbody tr:last-child td {
    border-bottom: none;
}

/* Pagination */
.ex-pagination-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    padding: 14px 20px;
    background: #ffffff;
    border: 1px solid var(--ex-border);
    border-radius: 14px;
    margin-top: 22px;
    font-size: 13px;
    color: var(--ex-text-muted);
}

.ex-pagination-controls {
    display: flex;
    align-items: center;
    gap: 6px;
}

.ex-page-btn {
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid var(--ex-border);
    background: #ffffff;
    color: var(--ex-text-main);
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
}

.ex-page-btn:hover:not(:disabled) {
    border-color: var(--ex-primary);
    color: var(--ex-primary);
    background: var(--ex-primary-soft);
}

.ex-page-btn.active {
    background: var(--ex-primary);
    color: #ffffff;
    border-color: var(--ex-primary);
}

.ex-page-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
    background: #f8fafc;
}

@media (max-width: 1100px) {
    .ex-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ex-filter-group {
        grid-template-columns: 1fr 1fr;
    }

    .ex-search-box {
        grid-column: 1 / -1;
    }

    .ex-card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .ex-stat-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .ex-filter-group {
        grid-template-columns: 1fr;
    }

    .ex-card-grid {
        grid-template-columns: 1fr;
    }

    .ex-card-footer {
        justify-content: stretch;
    }

    .ex-card-footer .btn-review,
    .ex-card-footer .btn-start {
        flex: 1 1 auto;
    }
}
</style>

<div class="ex-page">
    <x-center.page-header
        title="Tổng hợp bài thi"
        description="Danh sách các bài thi chính thức được chỉ định cho các lớp học phần của bạn"
        icon="fa-pencil-square-o"
    >
        <x-slot:meta>
            <span class="ex-header-chip">
                <i class="fa fa-list-ul"></i> {{ $totalExams }} bài thi
            </span>
            <span class="ex-header-chip">
                <i class="fa fa-check-square-o"></i> {{ $attemptedExams }} đã làm
            </span>
            <span class="ex-header-chip is-pass">
                <i class="fa fa-trophy"></i> {{ $passedExams }} đã đạt
            </span>
        </x-slot:meta>
    </x-center.page-header>

    @if(session('error'))
        <div style="background:#fef2f2;color:#b91c1c;border-radius:12px;padding:12px 18px;margin-bottom:20px;font-size:14px;font-weight:600;border:1px solid #fecaca;display:flex;align-items:center;gap:10px">
            <i class="fa fa-exclamation-triangle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($exams->isNotEmpty())
        <div class="ex-stat-grid">
            <div class="ex-stat-card">
                <div class="ex-stat-icon" style="background:var(--ex-primary-soft);color:var(--ex-primary)"><i class="fa fa-file-text-o"></i></div>
                <div class="ex-stat-info">
                    <span class="ex-stat-val">{{ $totalExams }}</span>
                    <span class="ex-stat-label">Tổng bài thi</span>
                </div>
            </div>
            <div class="ex-stat-card">
                <div class="ex-stat-icon" style="background:rgba(var(--primary-rgb, 13, 24, 48), 0.12);color:var(--primary-light, #1A2E5A)"><i class="fa fa-pencil"></i></div>
                <div class="ex-stat-info">
                    <span class="ex-stat-val">{{ $attemptedExams }}</span>
                    <span class="ex-stat-label">Đã làm bài</span>
                </div>
            </div>
            <div class="ex-stat-card">
                <div class="ex-stat-icon" style="background:#dcfce7;color:#059669"><i class="fa fa-check-circle"></i></div>
                <div class="ex-stat-info">
                    <span class="ex-stat-val">{{ $passedExams }}</span>
                    <span class="ex-stat-label">Đã đạt yêu cầu</span>
                </div>
            </div>
            <div class="ex-stat-card">
                <div class="ex-stat-icon" style="background:#fef2f2;color:#dc2626"><i class="fa fa-exclamation-circle"></i></div>
                <div class="ex-stat-info">
                    <span class="ex-stat-val">{{ $failedOrPendingExams }}</span>
                    <span class="ex-stat-label">Chưa đạt / Chờ chấm</span>
                </div>
            </div>
        </div>

        <div class="ex-toolbar">
            <div class="ex-filter-group">
                <div class="ex-search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="exSearchInput" placeholder="Tìm tên bài thi, khóa học, lớp học...">
                </div>

                <x-center.form-select
                    id="exFilterKhoaHoc"
                    name="khoahoc"
                    placeholder="-- Tất cả khóa học --"
                    :options="$courseOptions"
                />

                <x-center.form-select
                    id="exFilterStatus"
                    name="status"
                    placeholder="-- Tất cả trạng thái --"
                    :options="$statusOptions"
                />

                <button type="button" class="btn-filter" onclick="exFilterData()">
                    <i class="fa fa-filter"></i> Lọc
                </button>
                <button type="button" class="btn-reset" onclick="exResetFilters()">
                    <i class="fa fa-refresh"></i> Đặt lại
                </button>
            </div>
        </div>
    @endif

    <div class="section-head" id="exSectionHead">
        <h3 class="section-title"><span class="dot"></span> Danh sách bài thi</h3>
        <div class="view-toggle">
            <button type="button" class="view-btn active" id="btnViewCard" onclick="exToggle('card',this)">
                <i class="fa fa-th-large"></i> Lưới
            </button>
            <button type="button" class="view-btn" id="btnViewTable" onclick="exToggle('table',this)">
                <i class="fa fa-list"></i> Bảng
            </button>
        </div>
    </div>

    @if($exams->isEmpty())
        <div style="background:#ffffff;border-radius:18px;padding:64px 24px;text-align:center;border:1px solid #e2e8f0">
            <div style="width:72px;height:72px;background:#f8fafc;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px">
                <i class="fa fa-folder-open-o" style="font-size:30px;color:#94a3b8"></i>
            </div>
            <h4 style="color:#0f172a;font-weight:800;margin:0 0 6px">Chưa có bài thi nào</h4>
            <p style="color:#64748b;font-size:14px;margin:0">Khi lớp học có bài thi được xuất bản, danh sách bài thi sẽ hiển thị tại đây.</p>
        </div>
    @else
        <div id="exFilterEmpty" style="display:none;background:#ffffff;border-radius:18px;padding:56px 20px;text-align:center;border:1px solid #e2e8f0">
            <div style="width:68px;height:68px;background:#f8fafc;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px">
                <i class="fa fa-filter" style="font-size:26px;color:#94a3b8"></i>
            </div>
            <h4 style="color:#0f172a;font-weight:800;margin:0 0 6px">Không tìm thấy bài thi phù hợp</h4>
            <p style="color:#64748b;font-size:14px;margin:0 0 16px">Vui lòng thử lại với từ khóa khác hoặc đặt lại bộ lọc.</p>
            <button type="button" class="btn-reset" onclick="exResetFilters()">
                <i class="fa fa-refresh"></i> Xóa bộ lọc
            </button>
        </div>

        <div id="exContentArea">
            @php
                $itemIndex = 0;
                $flatExamsList = [];
            @endphp

            {{-- Card View --}}
            <div id="exCard">
                @foreach($grouped as $khoaHocName => $items)
                    <div class="class-group">
                        <div class="group-header">
                            <div class="group-header-left">
                                <i class="fa fa-graduation-cap"></i>
                                <span>{{ $khoaHocName ?: 'Khóa học khác' }}</span>
                            </div>
                            <span class="group-count-badge">{{ count($items) }} bài thi</span>
                        </div>
                        <div class="ex-card-grid">
                            @foreach($items as $e)
                                @php
                                    $flatExamsList[] = $e;
                                    $now = now();
                                    $isNotStarted = $e->start_time && $now->lt($e->start_time);
                                    $isEnded = $e->end_time && $now->gt($e->end_time);
                                    $isOut = ($e->my_attempts ?? 0) >= $e->max_attempts;
                                    $hasAttempt = $e->best_score !== null;
                                    $canViewResult = !empty($e->can_show_result) || (int) ($e->publish_grade ?? 0) === 1;
                                    $reviewAttemptId = $e->best_attempt_id ?? $e->latest_attempt_id ?? null;

                                    $reqPassPoints = (float) ($e->pass_points ?? (((float) ($e->total_score ?? 10) * (float) ($e->pass_score ?? 50)) / 100));
                                    $examTotalScore = (float) ($e->total_score ?? 10);
                                    $bestEarnedPts = $e->best_earned_points !== null
                                        ? (float) $e->best_earned_points
                                        : (($examTotalScore * (float) ($e->best_score ?? 0)) / 100);
                                    $bestTotalPts = $e->best_total_points !== null ? (float) $e->best_total_points : $examTotalScore;
                                    $bestCorrectCnt = $e->best_correct_count ?? null;
                                    $bestTotalQues = $e->best_total_questions ?? ($e->so_cau ?? null);

                                    if ($hasAttempt) {
                                        if ($canViewResult) {
                                            $stKey = !empty($e->best_attempt_passed) ? 'pass' : 'fail';
                                        } else {
                                            $stKey = 'pending';
                                        }
                                    } else {
                                        $stKey = $isEnded ? 'ended' : 'new';
                                    }
                                @endphp
                                <div class="ex-item-card"
                                     data-index="{{ $itemIndex++ }}"
                                     data-exam-id="{{ $e->id }}"
                                     data-title="{{ $e->title }}"
                                     data-khoahoc="{{ $e->ten_khoa_hoc ?? '' }}"
                                     data-lop="{{ $e->ten_lop ?? '' }}"
                                     data-status="{{ $stKey }}">
                                    <div class="ex-card">
                                        <div class="ex-card-top">
                                            <span class="ex-class-pill" title="{{ $e->ten_lop }}">
                                                <i class="fa fa-users"></i> {{ $e->ten_lop ?: 'Lớp học' }}
                                            </span>
                                            @if($hasAttempt && $canViewResult)
                                                @if(!empty($e->latest_attempt_pending_manual) && empty($e->best_attempt_passed))
                                                    <span class="status-badge status-pending"><i class="fa fa-hourglass-half"></i> Chờ chấm</span>
                                                @elseif(!empty($e->best_attempt_passed))
                                                    <span class="status-badge status-pass"><i class="fa fa-check-circle"></i> Đạt yêu cầu</span>
                                                @else
                                                    <span class="status-badge status-fail"><i class="fa fa-times-circle"></i> Chưa đạt</span>
                                                @endif
                                            @elseif($hasAttempt && !$canViewResult)
                                                <span class="status-badge status-pending"><i class="fa fa-clock-o"></i> Chờ công bố</span>
                                            @elseif($isEnded)
                                                <span class="status-badge status-ended"><i class="fa fa-calendar-times-o"></i> Đã quá hạn</span>
                                            @elseif($isNotStarted)
                                                <span class="status-badge status-pending"><i class="fa fa-clock-o"></i> Chưa mở</span>
                                            @else
                                                <span class="status-badge status-new"><i class="fa fa-circle-o"></i> Chưa thi</span>
                                            @endif
                                        </div>

                                        <h4 class="ex-card-title" title="{{ $e->title }}">{{ $e->title }}</h4>
                                        <div class="ex-card-sub">
                                            <i class="fa fa-sitemap"></i>
                                            <span>{{ $e->ten_chuong_trinh ?: 'Chương trình tiêu chuẩn' }}</span>
                                        </div>

                                        <div class="ex-meta-grid">
                                            <div class="ex-meta-cell">
                                                <i class="fa fa-list-ol"></i>
                                                <span>{{ $e->so_cau ?? '?' }} câu hỏi</span>
                                            </div>
                                            <div class="ex-meta-cell">
                                                <i class="fa fa-clock-o"></i>
                                                <span>{{ $e->duration_minutes }} phút</span>
                                            </div>
                                            <div class="ex-meta-cell">
                                                <i class="fa fa-repeat"></i>
                                                <span>{{ $e->my_attempts ?? 0 }}/{{ $e->max_attempts }} lượt làm</span>
                                            </div>
                                            <div class="ex-meta-cell">
                                                <i class="fa fa-bullseye"></i>
                                                <span>Đạt ≥ {{ $formatNum($reqPassPoints) }}/{{ $formatNum($examTotalScore) }}đ</span>
                                            </div>
                                        </div>

                                        @if($e->start_time || $e->end_time)
                                            <div class="ex-dates-row">
                                                @if($e->start_time)
                                                    <span><i class="fa fa-calendar-check-o" style="color:#059669;width:14px"></i> Mở: <strong>{{ date('H:i d/m/Y', strtotime($e->start_time)) }}</strong></span>
                                                @endif
                                                @if($e->end_time)
                                                    <span><i class="fa fa-calendar-times-o" style="color:#dc2626;width:14px"></i> Đóng: <strong>{{ date('H:i d/m/Y', strtotime($e->end_time)) }}</strong></span>
                                                @endif
                                            </div>
                                        @endif

                                        @if($hasAttempt)
                                            @if($canViewResult)
                                                <div class="ex-result-box {{ !empty($e->best_attempt_passed) ? 'is-pass' : (!empty($e->latest_attempt_pending_manual) ? 'is-pending' : 'is-fail') }}">
                                                    <div class="ex-res-col">
                                                        <span class="ex-res-lbl">Số câu đúng</span>
                                                        <span class="ex-res-val">
                                                            {{ $bestCorrectCnt !== null ? ($bestCorrectCnt . '/' . ($bestTotalQues ?? '?')) : '—' }} câu
                                                        </span>
                                                    </div>
                                                    <div class="ex-res-col">
                                                        <span class="ex-res-lbl">Điểm đạt</span>
                                                        <span class="ex-res-val">
                                                            {{ $formatNum($bestEarnedPts) }}/{{ $formatNum($bestTotalPts) }}đ
                                                        </span>
                                                    </div>
                                                    <div class="ex-res-col">
                                                        <span class="ex-res-lbl">Kết quả</span>
                                                        @if(!empty($e->latest_attempt_pending_manual) && empty($e->best_attempt_passed))
                                                            <span class="ex-res-val" style="color:#b45309">Chờ chấm</span>
                                                        @elseif(!empty($e->best_attempt_passed))
                                                            <span class="ex-res-val" style="color:#059669">Đạt ({{ $formatNum($e->best_score) }}%)</span>
                                                        @else
                                                            <span class="ex-res-val" style="color:#dc2626">Chưa đạt</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <div class="ex-result-box is-pending" style="grid-template-columns:1fr">
                                                    <div class="ex-res-col">
                                                        <span class="ex-res-val" style="color:#92400e;font-size:12px">
                                                            <i class="fa fa-clock-o"></i> Đã nộp bài · Đang chờ giảng viên công bố kết quả
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif

                                        <div class="ex-card-footer">
                                            @if($hasAttempt && $canViewResult && $reviewAttemptId)
                                                <a href="{{ $hvBase }}/thi/attempt/{{ $reviewAttemptId }}/review" class="btn-review">
                                                    <i class="fa fa-eye"></i> Xem bài làm
                                                </a>
                                            @endif

                                            @if($isNotStarted)
                                                <span class="btn-start btn-disabled"><i class="fa fa-clock-o"></i> Chưa mở</span>
                                            @elseif($isEnded)
                                                <span class="btn-start btn-disabled"><i class="fa fa-calendar-times-o"></i> Đã quá hạn</span>
                                            @elseif($isOut)
                                                <span class="btn-start btn-disabled"><i class="fa fa-ban"></i> Hết lượt</span>
                                            @else
                                                <a href="{{ $hvBase }}/thi/{{ $e->id }}" class="btn-start">
                                                    <i class="fa {{ $hasAttempt ? 'fa-repeat' : 'fa-play' }}"></i>
                                                    {{ $hasAttempt ? 'Thi lại' : 'Vào thi' }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Table View --}}
            <div id="exTable" style="display:none">
                <div class="table-wrap">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width:24%">Bài thi</th>
                                <th style="width:18%">Khóa học & Lớp</th>
                                <th style="width:14%;text-align:center">Cấu trúc đề</th>
                                <th style="width:8%;text-align:center">Số lượt</th>
                                <th style="width:18%;text-align:center">Kết quả làm bài</th>
                                <th style="width:18%;text-align:right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $rowIdx = 0; @endphp
                            @foreach($flatExamsList as $e)
                                @php
                                    $now = now();
                                    $isNotStarted = $e->start_time && $now->lt($e->start_time);
                                    $isEnded = $e->end_time && $now->gt($e->end_time);
                                    $isOut = ($e->my_attempts ?? 0) >= $e->max_attempts;
                                    $hasAttempt = $e->best_score !== null;
                                    $canViewResult = !empty($e->can_show_result) || (int) ($e->publish_grade ?? 0) === 1;
                                    $reviewAttemptId = $e->best_attempt_id ?? $e->latest_attempt_id ?? null;

                                    $reqPassPoints = (float) ($e->pass_points ?? (((float) ($e->total_score ?? 10) * (float) ($e->pass_score ?? 50)) / 100));
                                    $examTotalScore = (float) ($e->total_score ?? 10);
                                    $bestEarnedPts = $e->best_earned_points !== null
                                        ? (float) $e->best_earned_points
                                        : (($examTotalScore * (float) ($e->best_score ?? 0)) / 100);
                                    $bestTotalPts = $e->best_total_points !== null ? (float) $e->best_total_points : $examTotalScore;
                                    $bestCorrectCnt = $e->best_correct_count ?? null;
                                    $bestTotalQues = $e->best_total_questions ?? ($e->so_cau ?? null);

                                    if ($hasAttempt) {
                                        if ($canViewResult) {
                                            $stKey = !empty($e->best_attempt_passed) ? 'pass' : 'fail';
                                        } else {
                                            $stKey = 'pending';
                                        }
                                    } else {
                                        $stKey = $isEnded ? 'ended' : 'new';
                                    }
                                @endphp
                                <tr class="ex-item-row"
                                    data-index="{{ $rowIdx++ }}"
                                    data-exam-id="{{ $e->id }}"
                                    data-title="{{ $e->title }}"
                                    data-khoahoc="{{ $e->ten_khoa_hoc ?? '' }}"
                                    data-lop="{{ $e->ten_lop ?? '' }}"
                                    data-status="{{ $stKey }}">
                                    <td>
                                        <div style="font-weight:800;color:#0f172a;font-size:14px;margin-bottom:4px">{{ $e->title }}</div>
                                        <div style="display:flex;flex-wrap:wrap;gap:8px;font-size:11px;color:#64748b">
                                            @if($e->start_time)
                                                <span style="color:#059669"><i class="fa fa-calendar-check-o"></i> Mở: {{ date('H:i d/m/Y', strtotime($e->start_time)) }}</span>
                                            @endif
                                            @if($e->end_time)
                                                <span style="color:#dc2626"><i class="fa fa-calendar-times-o"></i> Đóng: {{ date('H:i d/m/Y', strtotime($e->end_time)) }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size:13px;font-weight:700;color:#0f172a">{{ $e->ten_khoa_hoc ?: '—' }}</div>
                                        <div style="font-size:12px;color:#64748b;margin-top:2px">{{ $e->ten_lop ?: '—' }}</div>
                                    </td>
                                    <td style="text-align:center">
                                        <div style="font-weight:700;color:#0f172a;font-size:13px">
                                            {{ $e->so_cau ?? '?' }} câu · {{ $e->duration_minutes }} phút
                                        </div>
                                        <div style="font-size:11px;color:#64748b;margin-top:2px">
                                            Đạt ≥ {{ $formatNum($reqPassPoints) }}/{{ $formatNum($examTotalScore) }}đ
                                        </div>
                                    </td>
                                    <td style="text-align:center">
                                        <span style="font-weight:800;font-size:13px;color:#0f172a">{{ $e->my_attempts ?? 0 }}</span><span style="font-size:13px;color:#64748b">/{{ $e->max_attempts }}</span>
                                    </td>
                                    <td style="text-align:center">
                                        @if($hasAttempt && $canViewResult)
                                            <div style="display:flex;flex-direction:column;align-items:center;gap:4px">
                                                @if(!empty($e->latest_attempt_pending_manual) && empty($e->best_attempt_passed))
                                                    <span class="status-badge status-pending"><i class="fa fa-hourglass-half"></i> Chờ chấm</span>
                                                @elseif(!empty($e->best_attempt_passed))
                                                    <span class="status-badge status-pass"><i class="fa fa-check"></i> Đạt · {{ $formatNum($bestEarnedPts) }}/{{ $formatNum($bestTotalPts) }}đ</span>
                                                @else
                                                    <span class="status-badge status-fail"><i class="fa fa-times"></i> Chưa đạt · {{ $formatNum($bestEarnedPts) }}/{{ $formatNum($bestTotalPts) }}đ</span>
                                                @endif
                                                @if($bestCorrectCnt !== null)
                                                    <span style="font-size:11px;font-weight:700;color:#64748b">
                                                        Đúng {{ $bestCorrectCnt }}/{{ $bestTotalQues ?? '?' }} câu
                                                    </span>
                                                @endif
                                            </div>
                                        @elseif($hasAttempt && !$canViewResult)
                                            <span class="status-badge status-pending"><i class="fa fa-clock-o"></i> Chờ công bố</span>
                                        @elseif($isEnded)
                                            <span class="status-badge status-ended"><i class="fa fa-calendar-times-o"></i> Đã quá hạn</span>
                                        @elseif($isNotStarted)
                                            <span class="status-badge status-pending"><i class="fa fa-clock-o"></i> Chưa mở</span>
                                        @else
                                            <span class="status-badge status-new">Chưa thi</span>
                                        @endif
                                    </td>
                                    <td style="text-align:right">
                                        <div style="display:inline-flex;align-items:center;justify-content:flex-end;gap:6px;flex-wrap:wrap">
                                            @if($hasAttempt && $canViewResult && $reviewAttemptId)
                                                <a href="{{ $hvBase }}/thi/attempt/{{ $reviewAttemptId }}/review" class="btn-review" style="padding:6px 11px;font-size:12px">
                                                    <i class="fa fa-eye"></i> Xem bài
                                                </a>
                                            @endif

                                            @if($isNotStarted)
                                                <span class="btn-start btn-disabled" style="padding:6px 12px;font-size:12px"><i class="fa fa-clock-o"></i> Chưa mở</span>
                                            @elseif($isEnded)
                                                <span class="btn-start btn-disabled" style="padding:6px 12px;font-size:12px"><i class="fa fa-calendar-times-o"></i> Đã quá hạn</span>
                                            @elseif($isOut)
                                                <span class="btn-start btn-disabled" style="padding:6px 12px;font-size:12px"><i class="fa fa-ban"></i> Hết lượt</span>
                                            @else
                                                <a href="{{ $hvBase }}/thi/{{ $e->id }}" class="btn-start" style="padding:6px 13px;font-size:12px">
                                                    <i class="fa {{ $hasAttempt ? 'fa-repeat' : 'fa-play' }}"></i> {{ $hasAttempt ? 'Thi lại' : 'Vào thi' }}
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="ex-pagination-bar" id="exPaginationBar">
                <div id="exPaginationMeta"></div>
                <div class="ex-pagination-controls" id="exPaginationControls"></div>
            </div>
        </div>
    @endif
</div>

<script>
let currentPage = 1;
let currentViewMode = 'card';

function exToggle(mode, el) {
    currentViewMode = mode;
    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
    if (el) el.classList.add('active');
    const cardEl = document.getElementById('exCard');
    const tableEl = document.getElementById('exTable');
    if (cardEl) cardEl.style.display = mode === 'card' ? '' : 'none';
    if (tableEl) tableEl.style.display = mode === 'table' ? '' : 'none';
    exFilterData(false);
}

async function exFilterData(resetPage = true) {
    if (resetPage) currentPage = 1;

    const rawSearch = (document.getElementById('exSearchInput')?.value || '').trim();
    const courseVal = (document.getElementById('exFilterKhoaHoc')?.value || '').trim();
    const statusVal = document.getElementById('exFilterStatus')?.value || '';

    const btnFilter = document.querySelector('.btn-filter');
    if (btnFilter) {
        btnFilter.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lọc...';
        btnFilter.disabled = true;
    }

    try {
        const urlParams = new URLSearchParams({
            ajax: '1',
            search: rawSearch,
            khoahoc: courseVal,
            status: statusVal
        });

        const response = await fetch(window.location.pathname + '?' + urlParams.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (response.ok) {
            const data = await response.json();
            if (data.success && Array.isArray(data.exams)) {
                const returnedIds = new Set(data.exams.map(e => String(e.id)));

                const cards = Array.from(document.querySelectorAll('.ex-item-card'));
                const rows = Array.from(document.querySelectorAll('.ex-item-row'));

                let visibleIndices = [];

                cards.forEach((card, idx) => {
                    const examId = card.getAttribute('data-exam-id') || '';
                    if (returnedIds.has(String(examId))) {
                        visibleIndices.push(idx);
                    }
                });

                const totalVisible = visibleIndices.length;
                const pageSize = 9;
                const totalPages = pageSize > 0 ? Math.ceil(totalVisible / pageSize) : 1;

                if (currentPage > totalPages) currentPage = totalPages || 1;

                const startIndex = (currentPage - 1) * pageSize;
                const endIndex = Math.min(startIndex + pageSize, totalVisible);
                const currentIndices = visibleIndices.slice(startIndex, endIndex);

                cards.forEach((card, idx) => {
                    card.style.display = currentIndices.includes(idx) ? '' : 'none';
                });

                document.querySelectorAll('.class-group').forEach(group => {
                    const cardsInGroup = Array.from(group.querySelectorAll('.ex-item-card'));
                    const hasVisible = cardsInGroup.some(c => c.style.display !== 'none');
                    group.style.display = hasVisible ? '' : 'none';
                });

                rows.forEach((row, idx) => {
                    row.style.display = currentIndices.includes(idx) ? '' : 'none';
                });

                const emptyState = document.getElementById('exFilterEmpty');
                const contentArea = document.getElementById('exContentArea');
                if (totalVisible === 0) {
                    if (emptyState) emptyState.style.display = '';
                    if (contentArea) contentArea.style.display = 'none';
                } else {
                    if (emptyState) emptyState.style.display = 'none';
                    if (contentArea) contentArea.style.display = '';
                }

                renderPagination(totalVisible, totalPages, startIndex, endIndex, pageSize);
            }
        }
    } catch (err) {
        console.error('Lỗi khi lọc bài thi qua AJAX:', err);
    } finally {
        if (btnFilter) {
            btnFilter.innerHTML = '<i class="fa fa-filter"></i> Lọc';
            btnFilter.disabled = false;
        }
    }
}

function renderPagination(totalVisible, totalPages, startIndex, endIndex, pageSizeVal) {
    const metaEl = document.getElementById('exPaginationMeta');
    const controlsEl = document.getElementById('exPaginationControls');
    const pagContainer = document.getElementById('exPaginationBar');

    if (totalVisible === 0 || pageSizeVal === -1 || totalPages <= 1) {
        if (pagContainer) pagContainer.style.display = (totalVisible > 0 && pageSizeVal === -1) ? 'flex' : 'none';
        if (metaEl && totalVisible > 0) {
            metaEl.innerHTML = `Hiển thị <strong>${totalVisible}</strong> trong tổng số <strong>${totalVisible}</strong> bài thi`;
        }
        if (controlsEl) controlsEl.innerHTML = '';
        return;
    }

    if (pagContainer) pagContainer.style.display = 'flex';

    if (metaEl) {
        metaEl.innerHTML = `Hiển thị <strong>${startIndex + 1} - ${endIndex}</strong> trong tổng số <strong>${totalVisible}</strong> bài thi`;
    }

    let html = '';
    html += `<button class="ex-page-btn" ${currentPage === 1 ? 'disabled' : ''} onclick="changePage(${currentPage - 1})" title="Trang trước"><i class="fa fa-chevron-left"></i></button>`;

    for (let p = 1; p <= totalPages; p++) {
        if (totalPages > 7) {
            if (p !== 1 && p !== totalPages && Math.abs(p - currentPage) > 1) {
                if (p === 2 || p === totalPages - 1) {
                    html += `<span style="padding: 0 4px; color: #94a3b8;">...</span>`;
                }
                continue;
            }
        }
        html += `<button class="ex-page-btn ${p === currentPage ? 'active' : ''}" onclick="changePage(${p})">${p}</button>`;
    }

    html += `<button class="ex-page-btn" ${currentPage === totalPages ? 'disabled' : ''} onclick="changePage(${currentPage + 1})" title="Trang sau"><i class="fa fa-chevron-right"></i></button>`;

    if (controlsEl) controlsEl.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    exFilterData(false);
    const target = document.getElementById('exSectionHead');
    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function exResetFilters() {
    const sInput = document.getElementById('exSearchInput');
    const fKh = document.getElementById('exFilterKhoaHoc');
    const fSt = document.getElementById('exFilterStatus');

    if (sInput) sInput.value = '';
    if (fKh) {
        fKh.value = '';
        if (window.CenterFormSelect) window.CenterFormSelect.sync(fKh);
    }
    if (fSt) {
        fSt.value = '';
        if (window.CenterFormSelect) window.CenterFormSelect.sync(fSt);
    }

    exFilterData(true);
}

document.addEventListener('DOMContentLoaded', function() {
    const sInput = document.getElementById('exSearchInput');
    const fKh = document.getElementById('exFilterKhoaHoc');
    const fSt = document.getElementById('exFilterStatus');

    if (sInput) {
        sInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                exFilterData(true);
            }
        });
    }
    if (fKh) fKh.addEventListener('change', () => exFilterData(true));
    if (fSt) fSt.addEventListener('change', () => exFilterData(true));

    exFilterData(true);
});
</script>
@endsection

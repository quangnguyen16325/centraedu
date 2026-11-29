@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Kết quả bài tập về nhà')

@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    .hw-page {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #0f172a;
        max-width: 1400px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    .hw-page .center-filter-fields > .hw-filter-class,
    .hw-page .center-filter-fields > .hw-filter-homework {
        flex: 0 1 240px !important;
        max-width: 280px !important;
        min-width: 220px !important;
    }

    .hw-flash {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ecfdf5;
        color: #047857;
        padding: 14px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
        border: 1px solid #a7f3d0;
        animation: hw-slideDown .3s ease-out;
    }
    @keyframes hw-slideDown { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

    .hw-panel {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .hw-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
    }

    .hw-panel-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .hw-panel-title i {
        color: #3b82f6;
        font-size: 16px;
    }

    .hw-table-wrap {
        overflow-x: auto;
        width: 100%;
    }

    .hw-table {
        width: 100%;
        min-width: 680px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .hw-table th {
        background: #f8fafc;
        padding: 14px 20px;
        font-size: 11.5px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        border-bottom: 1.5px solid #e2e8f0;
        white-space: nowrap;
    }

    .hw-table td {
        padding: 11px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        transition: background 0.15s ease;
    }

    .hw-row {
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .hw-row:hover {
        background: #f8fafc !important;
    }

    .hw-row.is-open {
        background: #f1f5f9 !important;
    }

    .hw-student-info {
        display: flex;
        align-items: center;
        gap: 14px;
        white-space: nowrap;
    }

    .hw-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #334155;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(51, 65, 85, 0.2);
    }

    .hw-student-meta {
        display: flex;
        flex-direction: column;
        gap: 3px;
        white-space: nowrap;
    }

    .hw-student-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.3;
        white-space: nowrap;
    }

    .hw-student-code {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        width: fit-content;
        white-space: nowrap;
    }

    .hw-class-chip {
        display: inline-block;
        max-width: 220px;
        padding: 3px 9px;
        margin: 2px 4px 2px 0;
        overflow: hidden;
        border-radius: 6px;
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }

    .hw-class-more {
        display: none;
    }

    .hw-class-expanded .hw-class-more {
        display: inline-block;
    }

    .hw-class-toggle {
        border: 1px dashed #94a3b8;
        background: #fff;
        color: #2563eb;
        cursor: pointer;
    }

    .hw-class-toggle:hover {
        background: #eff6ff;
    }

    .hw-table td.hw-class-cell {
        max-width: 520px;
        white-space: normal;
    }

    .hw-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
    }

    .hw-pill.submitted {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .hw-pill.graded {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .hw-pill.waiting {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .hw-expand-btn {
        height: 32px;
        padding: 0 12px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 700;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        white-space: nowrap;
    }

    .hw-expand-btn:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    }

    .hw-expand-btn i.fa-chevron-down {
        font-size: 11px;
        transition: transform 0.25s ease;
    }

    .hw-row.is-open .hw-expand-btn {
        background: #1e293b;
        border-color: #1e293b;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }

    .hw-row.is-open .hw-expand-btn i.fa-chevron-down {
        transform: rotate(180deg);
    }

    /* Expanded Detail Section */
    .hw-detail-row {
        display: none;
    }

    .hw-detail-row.is-open {
        display: table-row;
    }

    .hw-detail-cell {
        padding: 0 20px 24px 20px !important;
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0 !important;
    }

    .hw-detail-shell {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #cbd5e1;
        padding: 20px;
        margin-top: 12px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .hw-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .hw-detail-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hw-detail-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-top: 2px;
    }

    .hw-class-card {
        background: #f8fafc;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 16px 20px;
        margin-bottom: 16px;
    }

    .hw-class-card:last-child {
        margin-bottom: 0;
    }

    .hw-class-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hw-class-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hw-class-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .hw-class-name {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .hw-class-code {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .hw-sub-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 10px;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .hw-sub-table-wrap::-webkit-scrollbar {
        display: none;
    }
    .hw-table-wrap {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .hw-table-wrap::-webkit-scrollbar {
        display: none;
    }

    .hw-table-scroll-hint {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    @media (max-width: 900px) {
        .hw-table-scroll-hint {
            display: flex;
        }
    }

    .hw-sub-table {
        width: 100%;
        min-width: 640px;
        border-collapse: collapse;
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .hw-sub-table th {
        background: #f1f5f9;
        padding: 10px 14px;
        font-size: 11px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .hw-sub-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
        color: #334155;
        vertical-align: middle;
        white-space: nowrap;
    }

    .hw-sub-table td:nth-child(1),
    .hw-sub-table td:nth-child(3) {
        white-space: normal;
    }

    .hw-sub-table tr:last-child td {
        border-bottom: none;
    }

    .hw-score-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 800;
    }

    .hw-score-badge.graded {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .hw-score-badge.pending {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
        font-size: 12px;
        font-weight: 700;
    }

    .hw-comment-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        color: #334155;
        max-width: 320px;
        line-height: 1.4;
    }

    .hw-comment-empty {
        font-size: 12.5px;
        color: #94a3b8;
        font-style: italic;
    }

    .hw-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hw-results-region {
        min-height: 140px;
        position: relative;
    }

    .hw-results-loading {
        align-items: center;
        background: rgba(255, 255, 255, 0.82);
        color: var(--primary-color, #1E3A8A);
        display: none;
        font-size: 13px;
        font-weight: 700;
        inset: 0;
        justify-content: center;
        position: absolute;
        z-index: 20;
    }

    .hw-results-region[aria-busy="true"] .hw-results-loading {
        display: flex;
    }

    .hw-request-error {
        align-items: center;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 12px;
        color: #991b1b;
        display: flex;
        font-size: 13px;
        font-weight: 600;
        gap: 8px;
        margin-bottom: 20px;
        padding: 12px 14px;
    }

    .hw-request-error[hidden] {
        display: none;
    }

    /* Confirmation Modal */
    .hw-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .hw-modal-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
    }

    .hw-modal-card {
        position: relative;
        z-index: 2;
        background: #ffffff;
        border-radius: 20px;
        max-width: 480px;
        width: 100%;
        padding: 28px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        animation: hw-modalPop 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    @keyframes hw-modalPop { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }

    .hw-modal-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #fef2f2;
        color: #ef4444;
        border: 1.5px solid #fecaca;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 16px;
    }

    .hw-modal-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .hw-modal-body {
        font-size: 14px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 24px;
    }

    .hw-modal-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .hw-btn-cancel {
        padding: 10px 20px;
        border-radius: 10px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .hw-btn-cancel:hover {
        background: #e2e8f0;
    }

    .hw-btn-confirm-delete {
        padding: 10px 22px;
        border-radius: 10px;
        background: #dc2626;
        border: none;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .hw-btn-confirm-delete:hover {
        background: #b91c1c;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .hw-page .center-filter-fields > .hw-filter-class,
        .hw-page .center-filter-fields > .hw-filter-homework {
            flex: 1 1 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            width: 100% !important;
        }

        .hw-panel-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            padding: 16px 18px;
        }

        .hw-table th,
        .hw-table td {
            padding: 12px 14px;
        }

        .hw-student-info {
            gap: 10px;
        }

        .hw-avatar {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }

        .hw-detail-cell {
            padding: 0 12px 18px 12px !important;
        }

        .hw-detail-shell {
            padding: 14px;
        }

        .hw-class-top {
            flex-direction: column;
            align-items: flex-start;
        }


        .hw-actions {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .hw-panel-title {
            font-size: 14px;
        }

        .hw-student-name {
            font-size: 14px;
        }

        .hw-detail-title {
            font-size: 14px;
        }
    }
</style>

<div class="hw-page">

    @if(session('flash_message') || session('success'))
        <div class="hw-flash">
            <i class="fa fa-circle-check" style="font-size: 16px"></i>
            <span>{{ session('flash_message') ?: session('success') }}</span>
        </div>
    @endif

    {{-- Page Header --}}
    <x-center.page-header
        :title="isset($learningScope) ? $learningScope['class_label'] : 'Kết quả bài tập về nhà'"
        :description="isset($learningScope) ? 'Bài tập về nhà' : 'Theo dõi tiến độ nộp bài, chấm điểm và xem chi tiết bài nộp của từng học viên.'"
        icon="fa-clipboard-check"
    />

    @isset($learningScope)
        @include('trungtam.kqhocvien._scope_tabs')
    @endisset

    {{-- Stat Cards --}}
    @php
        $statCards = [
            [
                'icon' => 'fa-users',
                'count' => $stats['total_students'] ?? 0,
                'label' => 'Học viên có bài nộp',
                'type' => 'info',
            ],
            [
                'icon' => 'fa-file-lines',
                'count' => $stats['total_submissions'] ?? 0,
                'label' => 'Tổng bài nộp',
                'type' => 'purple',
            ],
            [
                'icon' => 'fa-circle-check',
                'count' => $stats['total_graded'] ?? 0,
                'label' => 'Bài đã chấm điểm',
                'type' => 'success',
            ],
            [
                'icon' => 'fa-clock',
                'count' => $stats['total_ungraded'] ?? 0,
                'label' => 'Bài chưa chấm',
                'type' => 'warning',
            ],
        ];
    @endphp
    <div id="hwStats" aria-live="polite">
        <x-center.stat-cards :items="$statCards" />
    </div>

    {{-- Filter Bar --}}
    <x-center.filter-bar
        id="hwFilterForm"
        :action="isset($learningScope) ? $learningScope['tabs']['bai-tap']['url'] : url('/admincp/center/kq-bai-tap')"
        title="Bộ lọc kết quả bài tập"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="$filters['q'] ?? ''"
        search-placeholder="Nhập tên hoặc mã học viên..."
        :reset-url="isset($learningScope) ? $learningScope['tabs']['bai-tap']['url'] : url('/admincp/center/kq-bai-tap')"
    >
        <x-slot:fields>
            @unless(isset($learningScope))
            <x-center.searchable-select
                id="filter-lop"
                name="lop_hoc_id"
                label="Lớp học"
                placeholder="Tất cả lớp học"
                search-placeholder="Tìm tên hoặc mã lớp..."
                :options="$classListOptions ?? []"
                :selected="$filters['lop_hoc_id'] ?? ''"
                class="hw-filter-class"
            />
            @endunless
            <x-center.searchable-select
                id="filter-baitap"
                name="bai_tap_id"
                label="Bài tập"
                placeholder="Tất cả bài tập"
                search-placeholder="Tìm bài tập..."
                :options="$homeworkListOptions ?? []"
                :selected="$filters['bai_tap_id'] ?? ''"
                class="hw-filter-homework"
            />
            <x-center.form-select
                id="filter-status"
                name="trang_thai"
                label="Trạng thái"
                placeholder="Tất cả trạng thái"
                :options="$statusOptions ?? []"
                :selected="$filters['trang_thai'] ?? ''"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="hw-request-error" id="hwRequestError" role="alert" hidden>
        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
        <span>Không thể tải kết quả bài tập. Vui lòng thử lại.</span>
    </div>

    <div class="hw-results-region" id="hwResultsRegion" aria-busy="false">
        <div class="hw-results-loading" role="status">
            <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>&nbsp; Đang tải kết quả...
        </div>
        <div class="hw-panel" id="hwResultsContent">
            <div class="hw-panel-header">
                <div class="hw-panel-title">
                    <i class="fa fa-list-ul"></i>
                    <span>Danh sách học viên</span>
                </div>
                <span style="font-size: 13px; color: #64748b"><i class="fa fa-hand-pointer" style="color: #3b82f6"></i> Nhấp chuột vào dòng để mở chi tiết bài nộp</span>
            </div>

            <div class="hw-table-wrap">
                @if($studentGroups->isEmpty())
                <div style="text-align: center; padding: 48px 20px">
                    <i class="fa fa-inbox" style="font-size: 42px; color: #cbd5e1; margin-bottom: 12px"></i>
                    <div style="font-size: 16px; font-weight: 700; color: #334155">
                        {{ ($filters['has_filter'] ?? false) ? 'Không tìm thấy kết quả phù hợp' : 'Chưa có bài nộp nào' }}
                    </div>
                    <p style="font-size: 13px; color: #64748b; margin-top: 4px">
                        {{ ($filters['has_filter'] ?? false) ? 'Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.' : 'Dữ liệu sẽ xuất hiện khi học viên bắt đầu nộp bài.' }}
                    </p>
                </div>
            @else
                <table class="hw-table">
                    <thead>
                        <tr>
                            <th>Học viên</th>
                            <th>Lớp</th>
                            <th style="width: 170px; text-align: center">Đã nộp</th>
                            <th style="width: 170px; text-align: center">Đã chấm</th>
                            <th style="width: 180px; text-align: center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($studentGroups as $index => $student)
                        @php
                            $rowKey = 'hw-' . $index;
                        @endphp
                        <tr class="hw-row" onclick="toggleStudentRow('{{ $rowKey }}')" id="row-{{ $rowKey }}">
                            <td>
                                <div class="hw-student-name">{{ !empty($student['masv']) ? $student['masv'] . ' - ' : '' }}{{ $student['ten_hoc_vien'] }}</div>
                            </td>
                            <td class="hw-class-cell">
                                @php
                                    $studentClasses = collect($student['class_groups'] ?? [])
                                        ->map(fn ($group) => $group['ten_lop'] ?? null)
                                        ->filter()
                                        ->unique()
                                        ->values();
                                @endphp
                                @forelse($studentClasses as $className)
                                    @php
                                        $displayLabel = in_array($className, ['Chưa xác định lớp', 'Chưa xác định'], true) ? 'Bài tập chung' : $className;
                                    @endphp
                                    <span class="hw-class-chip{{ $loop->index >= 2 ? ' hw-class-more' : '' }}" title="{{ $displayLabel }}">{{ $displayLabel }}</span>
                                @empty
                                    <span style="color:#94a3b8">—</span>
                                @endforelse
                                @if($studentClasses->count() > 2)
                                    <button type="button" class="hw-class-chip hw-class-toggle" data-more="{{ $studentClasses->count() - 2 }}" onclick="toggleClassChips(this, event)" aria-expanded="false">+{{ $studentClasses->count() - 2 }}</button>
                                @endif
                            </td>
                            <td style="text-align: center">
                                <span class="hw-pill submitted"><i class="fa fa-file-lines"></i> {{ $student['total_submitted'] }} bài</span>
                            </td>
                            <td style="text-align: center">
                                <span class="hw-pill graded"><i class="fa fa-circle-check"></i> {{ $student['total_graded'] }} bài</span>
                            </td>
                            <td style="text-align: center">
                                <span class="hw-expand-btn">
                                    <i class="fa fa-eye"></i>
                                    <span>Xem chi tiết</span>
                                    <i class="fa fa-chevron-down"></i>
                                </span>
                            </td>
                        </tr>

                        <tr class="hw-detail-row" id="detail-{{ $rowKey }}">
                            <td colspan="5" class="hw-detail-cell">
                                <div class="hw-detail-shell">
                                    <div class="hw-detail-header">
                                        <div>
                                            <div class="hw-detail-title">
                                                <i class="fa fa-graduation-cap" style="color: #2563eb"></i>
                                                <span>Chi tiết bài nộp — {{ $student['ten_hoc_vien'] }}</span>
                                            </div>
                                            <div class="hw-detail-subtitle">
                                                Tổng {{ $student['total_submitted'] }} bài nộp · {{ $student['total_graded'] }} bài đã chấm điểm · {{ max(0, $student['total_submitted'] - $student['total_graded']) }} bài chưa chấm
                                            </div>
                                        </div>
                                    </div>

                                    @foreach($student['class_groups'] as $classGroup)
                                        @php
                                            $rawGroup = $classGroup['ten_lop'] ?? '';
                                            $groupName = in_array($rawGroup, ['Chưa xác định lớp', 'Chưa xác định', ''], true) ? 'Bài tập chung' : $rawGroup;
                                            $isProgramGroup = str_starts_with($groupName, 'Chương trình:');
                                            $isCourseGroup = str_starts_with($groupName, 'Khóa học:');
                                            $isSubjectGroup = str_starts_with($groupName, 'Môn:');
                                            $isCommonGroup = ('Bài tập chung' === $groupName);

                                            $classIcon = $isProgramGroup
                                                ? 'fa-book'
                                                : ($isCourseGroup
                                                    ? 'fa-bookmark'
                                                    : ($isSubjectGroup
                                                        ? 'fa-graduation-cap'
                                                        : ($isCommonGroup ? 'fa-folder-open' : 'fa-chalkboard')));

                                            $codeLabel = $classGroup['ma_lop'] ?: ($isProgramGroup
                                                ? 'Chương trình đào tạo'
                                                : ($isCourseGroup
                                                    ? 'Khóa học'
                                                    : ($isSubjectGroup
                                                        ? 'Môn học'
                                                        : ($isCommonGroup ? 'Bài tập chung' : 'Không có mã lớp'))));
                                        @endphp
                                        <div class="hw-class-card">
                                            <div class="hw-class-top">
                                                <div class="hw-class-info">
                                                    <div class="hw-class-icon"><i class="fa {{ $classIcon }}"></i></div>
                                                    <div>
                                                        <div class="hw-class-name">{{ $groupName }}</div>
                                                        <div class="hw-class-code">{{ $codeLabel }}</div>
                                                    </div>
                                                </div>
                                                <div style="display: flex; gap: 8px">
                                                    <span class="hw-pill submitted" style="font-size: 11.5px; padding: 4px 10px"><i class="fa fa-file-lines"></i> {{ $classGroup['total_submitted'] }} bài</span>
                                                    <span class="hw-pill graded" style="font-size: 11.5px; padding: 4px 10px"><i class="fa fa-circle-check"></i> {{ $classGroup['total_graded'] }} đã chấm</span>
                                                </div>
                                            </div>

                                            <div class="hw-table-scroll-hint">
                                                <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
                                            </div>
                                            <div class="hw-sub-table-wrap">
                                            <table class="hw-sub-table">
                                                <thead>
                                                    <tr>
                                                        <th>Bài tập</th>
                                                        <th style="width: 140px">Điểm</th>
                                                        <th>Nhận xét</th>
                                                        <th style="width: 170px">Ngày nộp</th>
                                                        <th style="width: 180px; text-align: center">Xử lý</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($classGroup['submissions'] as $sub)
                                                    <tr>
                                                        <td>
                                                            <div style="font-weight: 700; color: #0f172a">{{ $sub['ten_baitap'] }}</div>
                                                            <div style="font-size: 12px; color: #64748b; margin-top: 2px"><i class="fa fa-layer-group"></i> {{ $groupName }}</div>
                                                        </td>
                                                        <td>
                                                            @if($sub['diem'] !== null)
                                                                <span class="hw-score-badge graded">
                                                                    <i class="fa fa-star" style="font-size: 11px"></i>
                                                                    {{ rtrim(rtrim((string) $sub['diem'], '0'), '.') }} điểm
                                                                </span>
                                                            @else
                                                                <span class="hw-score-badge pending">
                                                                    <i class="fa fa-clock"></i> Chờ chấm
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!empty($sub['nhan_xet']))
                                                                <div class="hw-comment-box">{{ $sub['nhan_xet'] }}</div>
                                                            @else
                                                                <span class="hw-comment-empty">Chưa có nhận xét</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span style="font-size: 13px; color: #475569">
                                                                <i class="fa fa-calendar-day" style="color: #94a3b8; margin-right: 4px"></i>
                                                                {{ !empty($sub['ngay_nop']) ? \Carbon\Carbon::parse($sub['ngay_nop'])->format('d/m/Y H:i') : (!empty($sub['created_at']) ? \Carbon\Carbon::parse($sub['created_at'])->format('d/m/Y H:i') : '—') }}
                                                            </span>
                                                        </td>
                                                        <td style="text-align: center">
                                                            <div class="hw-actions" style="justify-content: center">
                                                                <a
                                                                    href="{{ route('ad.center.kqbaitap.detail', ['id' => $sub['id'], 'source' => $sub['source'], 'q' => $filters['q'] ?? '']) }}"
                                                                    class="center-act-btn center-act-btn-view"
                                                                    title="Xem bài"
                                                                    aria-label="Xem bài">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div style="padding: 16px 20px; border-top: 1px solid #f1f5f9">
                    @include('center.partials.center_pagination', ['paginator' => $studentGroups, 'itemLabel' => 'học viên'])
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function toggleClassChips(button, event) {
        event.stopPropagation();
        const cell = button.closest('.hw-class-cell');
        const expanded = cell.classList.toggle('hw-class-expanded');
        button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        button.textContent = expanded ? 'Thu gọn' : '+' + button.dataset.more;
    }

    function toggleStudentRow(key) {
        const row = document.getElementById('row-' + key);
        const detail = document.getElementById('detail-' + key);

        if (!row || !detail) return;

        const isOpen = row.classList.contains('is-open');

        if (isOpen) {
            row.classList.remove('is-open');
            detail.classList.remove('is-open');
        } else {
            row.classList.add('is-open');
            detail.classList.add('is-open');
        }
    }

    (() => {
        const form = document.getElementById('hwFilterForm');
        const stats = document.getElementById('hwStats');
        const region = document.getElementById('hwResultsRegion');
        const content = document.getElementById('hwResultsContent');
        const error = document.getElementById('hwRequestError');
        const reset = form?.querySelector('.center-filter-btn-reset');

        if (!form || !stats || !region || !content || !error) return;

        let requestController = null;

        const buildFilterUrl = () => {
            const url = new URL(form.action, window.location.origin);
            const values = new FormData(form);
            values.forEach((value, key) => {
                if ('' !== value) url.searchParams.set(key, value);
            });

            return url.toString();
        };

        const loadResults = url => {
            requestController?.abort();
            const controller = new AbortController();
            requestController = controller;
            error.hidden = true;
            region.setAttribute('aria-busy', 'true');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            })
                .then(response => {
                    if (!response.ok) throw new Error('request');

                    return response.text();
                })
                .then(html => {
                    if (requestController !== controller) return;
                    const parsed = new DOMParser().parseFromString(html, 'text/html');
                    const nextStats = parsed.getElementById('hwStats');
                    const nextContent = parsed.getElementById('hwResultsContent');

                    if (!nextStats || !nextContent) throw new Error('response');

                    stats.innerHTML = nextStats.innerHTML;
                    content.innerHTML = nextContent.innerHTML;
                    window.history.pushState({}, '', url);
                })
                .catch(exception => {
                    if ('AbortError' !== exception.name && requestController === controller) {
                        error.hidden = false;
                    }
                })
                .finally(() => {
                    if (requestController === controller) {
                        requestController = null;
                        region.setAttribute('aria-busy', 'false');
                    }
                });
        };

        form.addEventListener('submit', event => {
            event.preventDefault();
            loadResults(buildFilterUrl());
        });

        reset?.addEventListener('click', event => {
            event.preventDefault();
            form.querySelectorAll('select').forEach(select => {
                select.value = '';

                if (select.closest('[data-center-searchable-select]')) {
                    window.CenterSearchableSelect?.sync(select);
                } else {
                    window.CenterFormSelect?.sync(select);
                }
            });
            const search = form.querySelector('[name="q"]');
            if (search) search.value = '';
            loadResults(reset.href);
        });

        region.addEventListener('click', event => {
            const pageLink = event.target.closest('.center-pagination a[href]');
            if (!pageLink) return;
            event.preventDefault();
            loadResults(pageLink.href);
        });

        window.addEventListener('popstate', () => window.location.reload());
    })();
</script>
@endsection

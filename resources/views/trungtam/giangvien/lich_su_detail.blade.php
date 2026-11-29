@extends('trungtam.center_gv_master')
@section('page_title', 'Chi tiết lịch sử giảng dạy - ' . ($selectedClass->ten_lop ?? 'Lớp học'))

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher-classes.css') }}?v=20261021.8">
    <style>
        .ls-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .ls-total-records {
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
        }
        .ls-total-records strong {
            color: var(--primary-color, #0D1830);
            font-size: 15px;
        }

        .ls-session-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 12px;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .ls-session-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }
        .ls-session-card.is-open {
            border-color: var(--primary-color, #0D1830);
            box-shadow: 0 4px 18px rgba(13, 24, 48, 0.08);
        }
        .ls-session-head {
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            user-select: none;
            background: #ffffff;
            transition: background 0.15s ease;
        }
        .ls-session-head:hover {
            background: #f8fafc;
        }
        .ls-session-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            flex: 1;
        }
        .ls-expand-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: transform 0.25s ease, background-color 0.2s;
            flex-shrink: 0;
        }
        .ls-session-card.is-open .ls-expand-icon {
            transform: rotate(90deg);
            background: var(--primary-color, #0D1830);
            color: #ffffff;
        }
        .ls-session-id-badge {
            font-family: Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 3px 8px;
            border-radius: 6px;
            flex-shrink: 0;
        }
        .ls-session-date-time {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ls-session-date {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }
        .ls-session-time {
            font-size: 13px;
            color: #64748b;
            background: #f8fafc;
            padding: 2px 8px;
            border-radius: 6px;
            border: 1px solid #f1f5f9;
        }
        .ls-session-attendees {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #475569;
            background: #f1f5f9;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            font-weight: 600;
        }
        .ls-session-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .ls-session-result {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .ls-result-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .ls-result-ongoing { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .ls-result-pending { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .ls-result-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .ls-result-cancelled { background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; }

        .ls-btn-record {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 13px;
            border-radius: 8px;
            text-decoration: none !important;
            transition: all 0.15s ease;
            cursor: pointer;
            line-height: 1.2;
        }
        .ls-btn-record.has-record {
            background: #ffffff;
            color: var(--primary-color, #0D1830) !important;
            border: 1px solid var(--primary-color, #0D1830);
        }
        .ls-btn-record.has-record:hover {
            background: var(--primary-color, #0D1830);
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(13, 24, 48, 0.2);
        }
        .ls-btn-record.no-record {
            background: #f8fafc;
            color: #94a3b8 !important;
            border: 1px solid #e2e8f0;
            cursor: pointer;
        }
        .ls-btn-record.no-record:hover {
            background: #f1f5f9;
            color: #64748b !important;
            border-color: #cbd5e1;
        }

        .ls-session-body {
            display: none;
            padding: 0 20px 20px 20px;
            border-top: 1px solid #f1f5f9;
            background: #fbfcfd;
        }
        .ls-session-card.is-open .ls-session-body {
            display: block;
        }

        .ls-subtable-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            margin-top: 16px;
        }
        .ls-subtable {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
            font-size: 13px;
        }
        .ls-subtable th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            padding: 11px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            white-space: nowrap;
        }
        .ls-subtable td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
            white-space: nowrap;
        }
        .ls-subtable tr:last-child td {
            border-bottom: none;
        }
        .ls-subtable tr:hover td {
            background: #fcfdfe;
        }

        .ls-role-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 0 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            white-space: nowrap;
            width: 88px;
            height: 26px;
            box-sizing: border-box;
        }
        .ls-role-badge.role-teacher,
        .ls-role-badge.primary,
        .ls-role-badge.ls-role-gv {
            background: #e0e7ff !important;
            color: #3730a3 !important;
            border: 1px solid #c7d2fe !important;
        }
        .ls-role-badge.role-student,
        .ls-role-badge.info,
        .ls-role-badge.ls-role-hv {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border: 1px solid #e2e8f0 !important;
        }

        .ls-participant-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }
        .ls-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary-color, #0D1830);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }
        .ls-status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 125px;
            height: 26px;
            font-size: 11px;
            font-weight: 600;
            padding: 0 8px;
            border-radius: 20px;
            text-align: center;
            white-space: nowrap;
            box-sizing: border-box;
        }
        .ls-status-pill.ontime { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .ls-status-pill.late { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .ls-status-pill.absent { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .ls-status-pill.pending { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

        .ls-result-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 125px;
            height: 26px;
            font-size: 11px;
            font-weight: 600;
            padding: 0 8px;
            border-radius: 20px;
            text-align: center;
            white-space: nowrap;
            box-sizing: border-box;
        }
        .ls-result-pill.ls-result-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .ls-result-pill.ls-result-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .ls-eval-cell-content {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
        .ls-eval-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            height: 28px;
            padding: 0 10px;
            border-radius: 8px;
            white-space: nowrap;
            box-sizing: border-box;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .ls-eval-badge.done {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .ls-eval-badge.done:hover {
            background: #bbf7d0;
        }
        .ls-eval-badge.done strong {
            color: #166534;
        }
        .ls-btn-icon-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--primary-color, #0D1830);
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .ls-btn-icon-edit:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }
        .ls-btn-eval-student {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            height: 28px;
            padding: 0 11px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .ls-btn-eval-student:hover {
            background: #f8fafc;
            border-color: var(--primary-color, #0D1830);
            color: var(--primary-color, #0D1830);
        }

        /* Modal Styles */
        .ls-modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .ls-modal-backdrop.is-open {
            display: flex;
        }
        .ls-modal-card {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 640px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
            display: flex;
            flex-direction: column;
            animation: lsModalIn 0.2s ease-out;
        }
        @keyframes lsModalIn {
            from { opacity: 0; transform: translateY(12px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .ls-modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--primary-color, #0D1830);
            color: #ffffff;
            border-radius: 16px 16px 0 0;
        }
        .ls-modal-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ls-modal-close-btn {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #ffffff;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease;
        }
        .ls-modal-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .ls-modal-body {
            padding: 20px 24px;
            overflow-y: auto;
        }
        .ls-student-modal-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }
        .ls-student-modal-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color, #0D1830);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }
        .ls-eval-section {
            background: #f8fafc;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
        }
        .ls-eval-section-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ls-star-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .ls-star-row:last-child {
            border-bottom: none;
        }
        .ls-star-row-label {
            font-size: 13px;
            color: #334155;
        }
        .ls-star-rating {
            display: inline-flex;
            gap: 4px;
            font-size: 18px;
            cursor: pointer;
        }
        .ls-star-rating i {
            color: #cbd5e1;
            transition: color 0.15s ease, transform 0.15s ease;
        }
        .ls-star-rating i:hover {
            transform: scale(1.15);
        }
        .ls-star-rating i.is-selected {
            color: #f59e0b;
        }
        .ls-eval-textarea {
            width: 100%;
            min-height: 80px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
            resize: vertical;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        .ls-eval-textarea:focus {
            outline: none;
            border-color: var(--primary-color, #0D1830);
            box-shadow: 0 0 0 3px rgba(13, 24, 48, 0.1);
        }
        .ls-modal-footer {
            padding: 14px 24px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
            border-radius: 0 0 16px 16px;
        }
        .ls-modal-btn-cancel {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        .ls-modal-btn-cancel:hover {
            background: #f1f5f9;
        }
        .ls-modal-btn-save {
            background: var(--primary-color, #0D1830);
            border: none;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 6px rgba(13, 24, 48, 0.15);
        }
        .ls-modal-btn-save:hover {
            background: var(--primary-dark, #071026);
        }

        .ls-table-scroll-hint {
            display: none;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            color: var(--primary-color, #0D1830);
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
            padding: 6px 12px;
            border-radius: 8px;
            margin-top: 12px;
            margin-bottom: 2px;
        }
        .ls-toast-notification {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #1e293b;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.25s ease;
            pointer-events: none;
        }
        .ls-toast-notification.show {
            opacity: 1;
            transform: translateY(0);
        }
        .ls-toast-notification.error {
            background: #991b1b;
        }
        .ls-toast-notification.warning {
            background: #d97706;
        }
        .ls-toast-notification.info {
            background: #1d4ed8;
        }

        @media (max-width: 768px) {
            .ls-session-head {
                padding: 12px 14px;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
            .ls-session-left {
                width: 100%;
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px 10px;
            }
            .ls-session-right {
                width: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-top: 10px;
                border-top: 1px dashed #f1f5f9;
            }
            .ls-session-body {
                padding: 0 10px 14px 10px;
            }
            .ls-table-scroll-hint {
                display: flex;
            }
        }
    </style>
@endsection

@section('content')
@php
    $statCards = [
        [
            'label' => 'Sĩ số học viên',
            'count' => (int)($selectedClass->sv_count ?? 0),
            'icon' => 'fa-users',
            'type' => 'info',
        ],
        [
            'label' => 'Buổi đã hoàn thành',
            'count' => (int)($selectedClass->so_buoi_hoan_thanh ?? 0),
            'icon' => 'fa-check-circle',
            'type' => 'success',
        ],
        [
            'label' => 'Tổng buổi chương trình',
            'count' => (int)($selectedClass->so_buoi_chuong_trinh ?? 0),
            'icon' => 'fa-book',
            'type' => 'purple',
        ],
        [
            'label' => 'Tiến độ hoàn thành',
            'count' => (int)($selectedClass->progress_percent ?? 0) . '%',
            'icon' => 'fa-line-chart',
            'type' => 'warning',
        ],
    ];
@endphp

<div class="teacher-classes-page teacher-class-detail-page">
    <x-center.page-header
        title="{{ $selectedClass->ten_lop }}"
        description="Mã lớp: {{ $selectedClass->ma_lop }} • Khóa học: {{ $selectedClass->ten_khoa_hoc ?? 'Chưa gắn khóa học' }} • Trạng thái: {{ $selectedClass->status_label }}"
        icon="fa-graduation-cap"
    >
        <x-slot name="actions">
            <a href="{{ route('center.gv.history') }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left"></i> <span>Quay lại</span>
            </a>
            <a href="/gv/center/lich-su/export-excel?lop_id={{ $selectedClass->id }}&{{ http_build_query(request()->except('lop_id')) }}" class="center-page-header-btn center-page-header-btn--primary" id="btnExportExcel">
                <i class="fa fa-file-excel-o"></i> <span>Xuất Excel</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="$statCards" />

    <x-center.filter-bar
        id="lsDetailFilterForm"
        :action="route('center.gv.history.detail', ['lopId' => $selectedClass->id])"
        method="GET"
        title="Bộ lọc buổi dạy"
        :collapsible="true"
        :default-collapsed="empty(request('from')) && empty(request('to')) && empty(request('status'))"
        search-name=""
        :reset-url="route('center.gv.history.detail', ['lopId' => $selectedClass->id])"
    >
        <x-slot name="fields">
            <div style="flex: 1.2 1 200px; min-width: 180px; max-width: 320px;">
                <label class="center-filter-label" for="lsDetailFrom_visible">Từ ngày</label>
                <x-center.form-date id="lsDetailFrom" name="from" label="Từ ngày" :value="request('from', '')" />
            </div>

            <div style="flex: 1.2 1 200px; min-width: 180px; max-width: 320px;">
                <label class="center-filter-label" for="lsDetailTo_visible">Đến ngày</label>
                <x-center.form-date id="lsDetailTo" name="to" label="Đến ngày" :value="request('to', '')" />
            </div>

            <div style="flex: 1.2 1 300px; min-width: 250px; max-width: 400px;">
                <x-center.form-select
                    id="lsDetailStatusSelect"
                    name="status"
                    :options="$sessionStatusOptions"
                    :selected="request('status', '')"
                    placeholder="Tất cả trạng thái"
                    label="Trạng thái"
                />
            </div>
        </x-slot>

        <x-slot name="actions">
            <button type="submit" class="center-filter-btn-submit">
                <i class="fa fa-filter"></i> Lọc
            </button>
            <a href="{{ route('center.gv.history.detail', ['lopId' => $selectedClass->id]) }}" class="center-filter-btn-reset">
                <i class="fa fa-refresh"></i> Đặt lại
            </a>
        </x-slot>
    </x-center.filter-bar>

    <div class="ls-toolbar">
        <div class="ls-total-records">
            Tổng số: <strong>{{ count($classSessions) }}</strong> buổi học
        </div>
    </div>

    @if($classSessions->isEmpty())
        <x-center.empty-state
            icon="fa-calendar-times-o"
            title="Chưa có buổi học nào trong lớp này"
            description="Lớp học chưa có lịch buổi học hoặc không có buổi nào khớp với điều kiện lọc."
            style="display: block;"
        />
    @else
        @foreach($classSessions as $s)
            <div class="ls-session-card" id="session-card-{{ $s->id }}">
                <div class="ls-session-head" onclick="toggleSessionAccordion({{ $s->id }})">
                    <div class="ls-session-left">
                        <span class="ls-expand-icon"><i class="fa fa-chevron-right"></i></span>
                        <span class="ls-session-id-badge">#{{ $s->id }}</span>
                        <div class="ls-session-date-time">
                            <span class="ls-session-date">{{ $s->date_formatted }}</span>
                            <span class="ls-session-time">{{ $s->time_formatted ?: 'Chưa đặt ca' }}</span>
                        </div>
                        <span class="ls-session-attendees" title="Số học viên có mặt / Tổng số học viên">
                            <i class="fa fa-users"></i> {{ $s->present_count }}/{{ $s->total_students }} có mặt
                        </span>
                    </div>
                    <div class="ls-session-right">
                        <span class="ls-session-result {{ $s->session_result_badge }}">
                            {{ $s->session_result }}
                        </span>
                        @if(!empty($s->is_session_ended) && (!empty($s->has_recording) || $s->session_result === 'Hoàn thành'))
                            <a href="{{ route('center.gv.history.recording', (int)$s->id) }}" target="_blank" rel="noopener noreferrer" class="ls-btn-record has-record" onclick="event.stopPropagation();" title="Xem lại bản ghi buổi học">
                                <i class="fa fa-play-circle"></i> Xem bản ghi
                            </a>
                        @elseif($s->session_result === 'Đang diễn ra' || (empty($s->is_session_ended) && $s->session_result !== 'Chưa diễn ra' && $s->session_result !== 'Đã hủy'))
                            <button type="button" class="ls-btn-record no-record" onclick="event.stopPropagation(); showLsToast('Buổi học chưa kết thúc, chưa thể xem bản ghi.', 'info');" title="Buổi học chưa kết thúc">
                                <i class="fa fa-play-circle"></i> Xem bản ghi
                            </button>
                        @elseif($s->session_result === 'Chưa diễn ra')
                            <button type="button" class="ls-btn-record no-record" onclick="event.stopPropagation(); showLsToast('Buổi học chưa diễn ra, chưa có bản ghi video.', 'info');" title="Buổi học chưa diễn ra">
                                <i class="fa fa-play-circle"></i> Xem bản ghi
                            </button>
                        @elseif($s->session_result === 'Đã hủy')
                            <button type="button" class="ls-btn-record no-record" onclick="event.stopPropagation(); showLsToast('Buổi học đã bị hủy, không có bản ghi.', 'error');" title="Buổi học đã bị hủy">
                                <i class="fa fa-play-circle"></i> Xem bản ghi
                            </button>
                        @else
                            <button type="button" class="ls-btn-record no-record" onclick="event.stopPropagation(); showLsToast('Buổi học này chưa có bản ghi video.', 'error');" title="Chưa có bản ghi cho buổi học này">
                                <i class="fa fa-play-circle"></i> Xem bản ghi
                            </button>
                        @endif
                    </div>
                </div>

                <div class="ls-session-body">
                    <div class="ls-table-scroll-hint"><i class="fa fa-arrows-h"></i> Vuốt ngang để xem chi tiết đầy đủ các cột</div>
                    <div class="ls-subtable-wrap">
                        <table class="ls-subtable">
                            <thead>
                                <tr>
                                    <th style="min-width:100px;">Quyền</th>
                                    <th style="min-width:220px;">Người tham gia</th>
                                    <th style="min-width:140px;">Vào lớp</th>
                                    <th style="min-width:100px;">Giờ vào</th>
                                    <th style="min-width:100px;">Giờ ra</th>
                                    <th style="min-width:140px;">Thời gian tham gia</th>
                                    <th style="min-width:140px;">Kết quả học</th>
                                    <th style="min-width:180px;">Đánh giá</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($s->participants as $p)
                                    <tr>
                                        <td>
                                            @if($p['role'] === 'Giáo viên')
                                                <span class="ls-role-badge role-teacher">Giáo viên</span>
                                            @else
                                                <span class="ls-role-badge role-student">Học viên</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="ls-participant-cell">
                                                <div class="ls-avatar">{{ strtoupper(substr($p['name'] ?: 'U', 0, 1)) }}</div>
                                                <div>
                                                    <div style="font-weight:700;color:#0f172a">{{ $p['name'] }}</div>
                                                    <div style="font-size:11px;color:#94a3b8">{{ $p['masv'] }} · {{ $p['email'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($p['status'] === 'Đúng giờ')
                                                <span class="ls-status-pill ontime">Đúng giờ</span>
                                            @elseif($p['status'] === 'Vào muộn')
                                                <span class="ls-status-pill late">Vào muộn</span>
                                            @elseif($p['status'] === 'Chưa vào lớp')
                                                <span class="ls-status-pill late">Chưa vào lớp</span>
                                            @elseif($p['status'] === 'Chưa diễn ra')
                                                <span class="ls-status-pill pending">Chưa diễn ra</span>
                                            @else
                                                <span class="ls-status-pill absent">Không vào lớp</span>
                                            @endif
                                        </td>
                                        <td>{{ $p['first_join'] }}</td>
                                        <td>{{ $p['last_leave'] }}</td>
                                        <td><strong>{{ $p['duration_label'] }}</strong></td>
                                        <td>
                                            @if($p['result'] === 'Hoàn thành')
                                                <span class="ls-result-pill ls-result-success">Hoàn thành</span>
                                            @elseif($p['result'] === 'Không hoàn thành')
                                                <span class="ls-result-pill ls-result-danger">Không hoàn thành</span>
                                            @else
                                                <span style="color:#94a3b8;font-size:13px;font-weight:600;">—</span>
                                            @endif
                                        </td>
                                        <td id="eval-cell-{{ $s->id }}-{{ $p['masv'] }}">
                                            @if($p['role'] === 'Giáo viên')
                                                <span style="color:#94a3b8;font-size:12px;">—</span>
                                            @else
                                                <div class="ls-eval-cell-content">
                                                    @if(!empty($p['is_evaluated']))
                                                        <span class="ls-eval-badge done" onclick="openStudentEvalModal({{ $s->id }}, '{{ $s->date_formatted }}', '{{ $p['masv'] }}', '{{ addslashes($p['name']) }}', true)" title="Nhấn để xem hoặc cập nhật đánh giá">
                                                            Đã đánh giá@if(!empty($p['eval_score'])) (<strong>{{ $p['eval_score'] }}⭐</strong>)@endif
                                                        </span>
                                                        <button type="button" class="ls-btn-icon-edit" onclick="openStudentEvalModal({{ $s->id }}, '{{ $s->date_formatted }}', '{{ $p['masv'] }}', '{{ addslashes($p['name']) }}', true)" title="Chỉnh sửa đánh giá">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class="ls-btn-eval-student" onclick="openStudentEvalModal({{ $s->id }}, '{{ $s->date_formatted }}', '{{ $p['masv'] }}', '{{ addslashes($p['name']) }}', false)" title="Đánh giá học viên">
                                                            <i class="fa fa-pencil-square-o"></i> Đánh giá
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<div class="ls-modal-backdrop" id="evaluationModalBackdrop">
    <div class="ls-modal-card">
        <div class="ls-modal-header">
            <div>
                <h4 class="ls-modal-title">
                    <i class="fa fa-star" style="color:#f59e0b"></i>
                    <span id="modalTitleText">Đánh giá học viên</span>
                </h4>
                <div id="modalSubTitleText" style="font-size:12px;color:rgba(255,255,255,0.85);margin-top:2px;"></div>
            </div>
            <button type="button" class="ls-modal-close-btn" onclick="closeEvaluationModal()">&times;</button>
        </div>

        <div class="ls-modal-body">
            <div class="ls-student-modal-card">
                <div class="ls-student-modal-avatar" id="modalStudentAvatar">HV</div>
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:700;color:#0f172a" id="modalStudentNameDisplay">Học viên</div>
                    <div style="font-size:12px;color:#64748b" id="modalStudentIdDisplay">Mã học viên</div>
                </div>
            </div>

            <div class="ls-eval-section">
                <div class="ls-eval-section-title">
                    <i class="fa fa-heart" style="color:#ef4444"></i> 1. Đánh giá về tinh thần / thái độ học tập
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Mức độ chuẩn bị bài của học viên</span>
                    <div class="ls-star-rating" data-field="prep_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Mức độ tương tác trên lớp</span>
                    <div class="ls-star-rating" data-field="interaction_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="ls-eval-section">
                <div class="ls-eval-section-title">
                    <i class="fa fa-graduation-cap" style="color:var(--primary-color, #0D1830)"></i> 2. Kết quả học tập
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Từ vựng</span>
                    <div class="ls-star-rating" data-field="vocab_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Ngữ pháp</span>
                    <div class="ls-star-rating" data-field="grammar_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Phát âm</span>
                    <div class="ls-star-rating" data-field="pronounce_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Phản xạ</span>
                    <div class="ls-star-rating" data-field="reflex_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
                <div class="ls-star-row">
                    <span class="ls-star-row-label">Khả năng tiếp thu trên lớp</span>
                    <div class="ls-star-rating" data-field="comprehension_rating" data-current-val="5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa fa-star is-selected" data-val="{{ $i }}" onclick="setStarRating(this, {{ $i }})"></i>
                        @endfor
                    </div>
                </div>
            </div>

            <div style="margin-bottom:6px">
                <label class="center-filter-label" for="modalRemarksInput">Nhận xét chung cho học viên</label>
                <textarea id="modalRemarksInput" class="ls-eval-textarea" placeholder="Nhập nhận xét chi tiết về tình hình học tập của học viên..."></textarea>
            </div>
        </div>

        <div class="ls-modal-footer">
            <button type="button" class="ls-modal-btn-cancel" onclick="closeEvaluationModal()">Hủy</button>
            <button type="button" class="ls-modal-btn-save" onclick="saveEvaluation()">
                Lưu đánh giá
            </button>
        </div>
    </div>
</div>

<script>
function toggleSessionAccordion(sessionId) {
    var card = document.getElementById('session-card-' + sessionId);

    if (!card) {
        return;
    }
    card.classList.toggle('is-open');
}

var currentClassId = {{ isset($selectedClass) ? $selectedClass->id : 'null' }};
var currentSessionId = null;
var currentStudentMasv = null;
var currentStudentName = null;
var currentSessionDate = null;
var isCurrentlyEvaluated = false;

function openStudentEvalModal(sessionId, sessionDate, masv, studentName, isEvaluated) {
    currentSessionId = sessionId;
    currentSessionDate = sessionDate;
    currentStudentMasv = masv;
    currentStudentName = studentName;
    isCurrentlyEvaluated = !!isEvaluated;

    var modal = document.getElementById('evaluationModalBackdrop');
    var title = document.getElementById('modalTitleText');
    var saveBtn = document.querySelector('.ls-modal-btn-save');

    if (isCurrentlyEvaluated) {
        if (title) {
            title.textContent = 'Cập nhật đánh giá: ' + studentName;
        }
        if (saveBtn) {
            saveBtn.textContent = 'Cập nhật đánh giá';
        }
    } else {
        if (title) {
            title.textContent = 'Đánh giá học viên: ' + studentName;
        }
        if (saveBtn) {
            saveBtn.textContent = 'Lưu đánh giá';
        }
    }

    var subTitle = document.getElementById('modalSubTitleText');

    if (subTitle) {
        subTitle.textContent = (sessionDate ? 'Buổi học: ' + sessionDate + ' · ' : '') + 'Mã HV: ' + masv;
    }

    var nameEl = document.getElementById('modalStudentNameDisplay');

    if (nameEl) {
        nameEl.textContent = studentName;
    }

    var idEl = document.getElementById('modalStudentIdDisplay');

    if (idEl) {
        idEl.textContent = 'Mã học viên: ' + masv;
    }

    var avatarEl = document.getElementById('modalStudentAvatar');

    if (avatarEl) {
        var initial = (studentName && studentName.trim().length > 0) ? studentName.trim().charAt(0).toUpperCase() : 'U';
        avatarEl.textContent = initial;
    }

    resetEvaluationForm();
    loadStudentEvaluation(masv);

    if (modal) {
        modal.classList.add('is-open');
    }
}

function closeEvaluationModal() {
    var modal = document.getElementById('evaluationModalBackdrop');

    if (modal) {
        modal.classList.remove('is-open');
    }
}

function setStarRating(starEl, rating) {
    var parent = starEl.parentElement;

    if (!parent) {
        return;
    }
    var stars = parent.querySelectorAll('i');
    stars.forEach(function(s, idx) {
        if (idx < rating) {
            s.classList.add('is-selected');
        } else {
            s.classList.remove('is-selected');
        }
    });
    parent.setAttribute('data-current-val', rating);
}

function applyRating(field, rating) {
    var container = document.querySelector('.ls-star-rating[data-field="' + field + '"]');

    if (!container) {
        return;
    }
    var stars = container.querySelectorAll('i');
    stars.forEach(function(s, idx) {
        if (idx < rating) {
            s.classList.add('is-selected');
        } else {
            s.classList.remove('is-selected');
        }
    });
    container.setAttribute('data-current-val', rating);
}

function getRating(field) {
    var container = document.querySelector('.ls-star-rating[data-field="' + field + '"]');
    return container ? parseInt(container.getAttribute('data-current-val') || '5', 10) : 5;
}

function resetEvaluationForm() {
    ['prep_rating', 'interaction_rating', 'vocab_rating', 'grammar_rating', 'pronounce_rating', 'reflex_rating', 'comprehension_rating'].forEach(function(field) {
        applyRating(field, 5);
    });
    var remarks = document.getElementById('modalRemarksInput');

    if (remarks) {
        remarks.value = '';
    }
}

function loadStudentEvaluation(masv) {
    if (!masv || !currentSessionId || !currentClassId) {
        return;
    }

    var title = document.getElementById('modalTitleText');
    var saveBtn = document.querySelector('.ls-modal-btn-save');

    fetch('/gv/center/lich-su/danh-gia-hoc-vien?center_lhp_id=' + currentClassId + '&online_session_id=' + currentSessionId + '&masv=' + encodeURIComponent(masv))
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.ok && data.has_data) {
                isCurrentlyEvaluated = true;

                if (title) {
                    title.textContent = 'Cập nhật đánh giá: ' + currentStudentName;
                }
                if (saveBtn) {
                    saveBtn.textContent = 'Cập nhật đánh giá';
                }
                applyRating('prep_rating', data.prep_rating || 5);
                applyRating('interaction_rating', data.interaction_rating || 5);
                applyRating('vocab_rating', data.vocab_rating || 5);
                applyRating('grammar_rating', data.grammar_rating || 5);
                applyRating('pronounce_rating', data.pronounce_rating || 5);
                applyRating('reflex_rating', data.reflex_rating || 5);
                applyRating('comprehension_rating', data.comprehension_rating || 5);
                var remarks = document.getElementById('modalRemarksInput');

                if (remarks) {
                    remarks.value = data.remarks || '';
                }
            } else {
                isCurrentlyEvaluated = false;

                if (title) {
                    title.textContent = 'Đánh giá học viên: ' + currentStudentName;
                }
                if (saveBtn) {
                    saveBtn.textContent = 'Lưu đánh giá';
                }
                resetEvaluationForm();
            }
        })
        .catch(function() {
            resetEvaluationForm();
        });
}

function saveEvaluation() {
    if (!currentStudentMasv || !currentSessionId || !currentClassId) {
        showLsToast('Thiếu thông tin để lưu đánh giá.', 'error');
        return;
    }

    var payload = {
        _token: '{{ csrf_token() }}',
        center_lhp_id: currentClassId,
        online_session_id: currentSessionId,
        masv: currentStudentMasv,
        prep_rating: getRating('prep_rating'),
        interaction_rating: getRating('interaction_rating'),
        vocab_rating: getRating('vocab_rating'),
        grammar_rating: getRating('grammar_rating'),
        pronounce_rating: getRating('pronounce_rating'),
        reflex_rating: getRating('reflex_rating'),
        comprehension_rating: getRating('comprehension_rating'),
        remarks: document.getElementById('modalRemarksInput')?.value || ''
    };

    var btn = document.querySelector('.ls-modal-btn-save');

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    }

    fetch('/gv/center/lich-su/danh-gia-hoc-vien', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (btn) {
            btn.disabled = false;
            btn.textContent = 'Cập nhật đánh giá';
        }
        if (data.ok) {
            var msg = isCurrentlyEvaluated
                ? 'Đã cập nhật đánh giá học viên ' + currentStudentName + ' thành công!'
                : 'Đã lưu đánh giá học viên ' + currentStudentName + ' thành công!';
            showLsToast(msg, 'success');

            isCurrentlyEvaluated = true;
            var cell = document.getElementById('eval-cell-' + currentSessionId + '-' + currentStudentMasv);

            if (cell) {
                var scoreStr = data.diem_so ? ' (<strong>' + data.diem_so + '⭐</strong>)' : '';
                var escapedName = currentStudentName.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                var dateParam = currentSessionDate ? currentSessionDate.replace(/'/g, "\\'") : '';
                cell.innerHTML = '<div class="ls-eval-cell-content">' +
                    '<span class="ls-eval-badge done" onclick="openStudentEvalModal(' + currentSessionId + ', \'' + dateParam + '\', \'' + currentStudentMasv + '\', \'' + escapedName + '\', true)" title="Nhấn để xem hoặc cập nhật đánh giá">Đã đánh giá' + scoreStr + '</span>' +
                    '<button type="button" class="ls-btn-icon-edit" onclick="openStudentEvalModal(' + currentSessionId + ', \'' + dateParam + '\', \'' + currentStudentMasv + '\', \'' + escapedName + '\', true)" title="Chỉnh sửa đánh giá"><i class="fa fa-pencil"></i></button>' +
                    '</div>';
            }
            closeEvaluationModal();
        } else {
            showLsToast('Có lỗi xảy ra: ' + (data.error || 'Vui lòng thử lại.'), 'error');
        }
    })
    .catch(function() {
        if (btn) {
            btn.disabled = false;
            btn.textContent = isCurrentlyEvaluated ? 'Cập nhật đánh giá' : 'Lưu đánh giá';
        }
        showLsToast('Lỗi kết nối máy chủ!', 'error');
    });
}

function showLsToast(message, type) {
    var existing = document.querySelector('.ls-toast-notification');

    if (existing) {
        existing.remove();
    }
    var toast = document.createElement('div');
    var extraClass = (type === 'error' ? ' error' : (type === 'warning' ? ' warning' : (type === 'info' ? ' info' : '')));
    toast.className = 'ls-toast-notification' + extraClass;
    var icon = (type === 'error' ? 'fa-exclamation-circle' : (type === 'warning' || type === 'info' ? 'fa-info-circle' : 'fa-check-circle'));
    toast.innerHTML = '<i class="fa ' + icon + '"></i> ' + message;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.classList.add('show');
    }, 10);
    setTimeout(function() {
        toast.classList.remove('show');
        setTimeout(function() {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3500);
}
</script>
@endsection

@extends("trungtam.center_gv_master")
@section("page_title", "Điểm danh")
@section("content")
<style>
.dd-class-list{display:grid;grid-template-columns:1fr;gap:12px}
.dd-lesson-count{display:flex;align-items:center;gap:8px;margin:0;flex-shrink:0;font-size:12px;font-weight:600;color:#475569;white-space:nowrap}
.dd-lesson-count select{width:auto;min-width:84px;height:38px}
.dd-class{background:#fff;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;transition:all .15s ease;font-family:Inter,system-ui,-apple-system,sans-serif;color:#1e293b;box-shadow:0 1px 3px rgba(0,0,0,.03)}
.dd-class:hover{border-color:#cbd5e1;box-shadow:0 3px 10px rgba(0,0,0,.05)}
.dd-class--ended{background:#fafbfc;border-color:#e2e8f0;opacity:.95}
.dd-class--ended:hover{border-color:#cbd5e1}
.dd-class--no-sessions{border-left:3.5px solid #f59e0b}
.dd-class-head{padding:14px 18px;display:flex;justify-content:space-between;align-items:center;cursor:pointer;border-bottom:1px solid transparent;user-select:none;background:#fff;transition:background .15s ease}
.dd-class-head:hover{background:#f8fafc}
.dd-class-head.open{border-bottom:1px solid #f1f5f9;background:#f8fafc}
.dd-class-title{margin:0;font-weight:700;font-size:14.5px;line-height:1.35;color:#0f172a;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.dd-class-name{color:#0f172a;font-weight:750}
.dd-class-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:3px;color:#64748b;font-size:12px;line-height:1.3}
.dd-class-head-actions{display:flex;align-items:center;gap:10px}
.dd-students{padding:0 18px 18px;display:none}
.dd-students.visible{display:block}

/* Filter Bar */
.dd-filter-bar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid #e2e8f0}
.dd-filter-tabs{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.dd-filter-tab{display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border-radius:8px;background:#f8fafc;color:#475569;font-size:13px;font-weight:600;border:1px solid #cbd5e1;cursor:pointer;transition:all .15s ease;white-space:nowrap;outline:none}
.dd-filter-tab:hover{background:#f1f5f9;color:#0f172a;border-color:#94a3b8}
.dd-filter-tab.active{background:var(--primary-color,#0D1B3D) !important;color:#ffffff !important;border-color:var(--primary-color,#0D1B3D) !important;box-shadow:0 1px 3px rgba(13,27,61,.2) !important}
.dd-filter-tab.active i{color:#ffffff !important}
.dd-tab-count{background:#e2e8f0;color:#475569;font-size:11px;font-weight:700;padding:1px 6px;border-radius:999px;line-height:1.3}
.dd-filter-tab.active .dd-tab-count{background:rgba(255,255,255,.25);color:#ffffff}

/* Search Box matching center-filter-bar */
.dd-search-box{position:relative;width:280px;max-width:100%}
.dd-search-box .center-filter-search-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:13px;pointer-events:none}
.dd-search-box .center-filter-search-input{width:100% !important;height:38px !important;min-height:38px !important;border:1px solid #cbd5e1 !important;border-radius:8px !important;padding:0 12px 0 34px !important;font-size:13px !important;font-weight:500 !important;color:#0f172a !important;background:#ffffff !important;outline:none !important;box-shadow:none !important;transition:border-color .15s ease,box-shadow .15s ease !important;box-sizing:border-box !important}
.dd-search-box .center-filter-search-input:focus{border-color:#64748b !important;box-shadow:0 0 0 3px rgba(100,116,139,.15) !important}

/* Shared Center Input Styling */
.dd-content-section{margin-bottom:16px}
.dd-content-row{display:flex;align-items:center;gap:10px}
.dd-content-input.form-control,
.dd-content-input{flex:1 1 auto;height:42px !important;min-height:42px !important;border:1px solid #cbd5e1 !important;border-radius:10px !important;background:#ffffff !important;color:#0f172a !important;font-family:inherit !important;font-size:13px !important;font-weight:500 !important;padding:0 14px !important;box-shadow:none !important;outline:none !important;transition:border-color .15s ease,box-shadow .15s ease !important;box-sizing:border-box !important}
.dd-content-input.form-control:focus,
.dd-content-input:focus{border-color:#64748b !important;box-shadow:0 0 0 3px rgba(100,116,139,.15) !important}
.dd-content-input:disabled{background:#f8fafc !important;color:#94a3b8 !important;border-color:#e2e8f0 !important;cursor:not-allowed !important}
.dd-save-content-btn{height:42px;min-height:42px;flex:0 0 auto;border-radius:10px !important;padding:0 18px !important;font-size:12.5px !important}
.dd-content-hint{display:block;margin-top:6px;color:#dc2626;font-size:11.5px;line-height:1.3}
.dd-saved{font-size:11px;color:#059669;margin-left:8px;font-weight:700;display:none}

/* Table inputs matching form-control */
.dd-table{width:100%;table-layout:fixed}
.dd-table th,.dd-table td{min-width:0;overflow-wrap:anywhere;word-break:break-word}
.dd-table .center-student-code{display:inline-block;max-width:100%;box-sizing:border-box;white-space:normal;overflow-wrap:anywhere;word-break:break-all;vertical-align:middle}
.dd-note-input.form-control,
.dd-note-input{width:100% !important;height:36px !important;min-height:36px !important;padding:0 10px !important;border:1px solid #cbd5e1 !important;border-radius:8px !important;font-family:inherit !important;font-size:12.5px !important;font-weight:500 !important;color:#0f172a !important;background:#ffffff !important;box-shadow:none !important;outline:none !important;transition:border-color .15s ease,box-shadow .15s ease !important;box-sizing:border-box !important}
.dd-note-input.form-control:focus,
.dd-note-input:focus{border-color:#64748b !important;box-shadow:0 0 0 3px rgba(100,116,139,.15) !important}
.dd-note-input:disabled,
.dd-note-input[readonly]{background:#f8fafc !important;color:#64748b !important;border-color:#e2e8f0 !important;cursor:not-allowed !important}

/* Empty Card when no sessions */
.dd-no-sessions-card{padding:26px 20px;background:#f8fafc;border:1.5px dashed #cbd5e1;border-radius:12px;text-align:center;margin:14px 0 6px}
.dd-no-sessions-icon{font-size:32px;color:#d97706;margin-bottom:8px}
.dd-no-sessions-content h6{margin:0 0 6px;font-size:14px;font-weight:750;color:#1e293b}
.dd-no-sessions-content p{margin:0 0 12px;font-size:12.5px;color:#64748b;max-width:580px;margin-left:auto;margin-right:auto;line-height:1.5}
.dd-notice-ended{display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#64748b;background:#f1f5f9;padding:4px 10px;border-radius:6px;margin-bottom:12px;font-weight:600}
.dd-no-sessions-meta{display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:wrap}

/* Ended Alert Banner */
.dd-ended-alert{margin-top:14px;margin-bottom:14px !important;border-radius:10px !important}

/* Session controls */
.dd-date-bar{display:flex;align-items:flex-end;gap:12px;padding:16px 0;border-bottom:1px solid #f1f5f9;margin-bottom:14px}
.dd-date-field{flex:1 1 380px;min-width:240px}
.dd-date-field .center-ss__label{font-size:12px;font-weight:700;color:#475569}
.dd-class:has(.dd-date-field .center-ss.is-open){overflow:visible;position:relative;z-index:2}
.dd-date-field .center-ss__menu{max-height:min(320px,45vh);z-index:100060}
.dd-date-field .center-ss__options{flex:1 1 auto;min-height:0;overflow-y:auto!important;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;touch-action:pan-y;scrollbar-width:thin!important;scrollbar-color:#94a3b8 #f1f5f9}
.dd-date-field .center-ss__options::-webkit-scrollbar{display:block!important;width:8px!important;opacity:1!important}
.dd-date-field .center-ss__options::-webkit-scrollbar-track{display:block!important;background:#f1f5f9!important;border-radius:8px}
.dd-date-field .center-ss__options::-webkit-scrollbar-thumb{display:block!important;background:#94a3b8!important;border-radius:8px}
.dd-date-bar .center-form-button{height:42px;min-height:42px;padding:0 16px;border-radius:10px;font-size:12.5px;line-height:1}

.dd-deadline-alert{margin-bottom:14px !important;padding:12px 16px !important;border-radius:10px !important;font-size:13px !important;font-weight:500 !important}
.dd-deadline-alert strong{font-weight:700}
.dd-deadline-alert .center-alert-content{display:flex !important;align-items:center !important;gap:10px !important;min-width:0 !important;width:100% !important}
.dd-deadline-alert .center-alert-icon{flex:0 0 auto !important;line-height:1 !important}
.dd-deadline-alert .center-alert-body{flex:1 1 auto !important;min-width:0 !important}
.dd-att-group{display:inline-flex;align-items:center;gap:4px;background:#f1f5f9;padding:3px;border-radius:10px;border:1px solid #e2e8f0}
.dd-att-group.is-expired{opacity:.7}
.dd-btn{border:none;outline:none;background:transparent;color:#64748b;font-size:11.5px;font-weight:700;line-height:1;padding:6px 10px;border-radius:7px;cursor:pointer;transition:all .15s ease;display:inline-flex;align-items:center;gap:4px}
.dd-btn:hover:not(:disabled){background:#fff;color:#1e293b;box-shadow:0 1px 3px rgba(0,0,0,.08)}
.dd-btn:disabled{cursor:not-allowed}
.dd-btn-co.active{background:#059669 !important;color:#fff !important;box-shadow:0 2px 6px rgba(5,150,105,.3) !important}
.dd-btn-vang.active{background:#dc2626 !important;color:#fff !important;box-shadow:0 2px 6px rgba(220,38,38,.3) !important}
.dd-btn-phep.active{background:#2563eb !important;color:#fff !important;box-shadow:0 2px 6px rgba(37,99,235,.3) !important}
.dd-btn-tre.active{background:#d97706 !important;color:#fff !important;box-shadow:0 2px 6px rgba(217,119,6,.3) !important}

.dd-session-flow{margin-bottom:14px;padding:12px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px}
.dd-session-flow__header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px}
.dd-session-flow__title{font-size:12.5px;font-weight:700;color:#334155;display:flex;align-items:center;gap:6px}
.dd-badge-count{background:#e2e8f0;color:#475569;font-size:11px;font-weight:600;padding:2px 7px;border-radius:999px}
.dd-session-flow__hint{font-size:11.5px;color:#64748b;display:flex;align-items:center;gap:5px}
.dd-quick-pills{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:8px}
.dd-session-pill{background:#fff;border:1.5px solid #cbd5e1;border-radius:10px;padding:8px 12px;text-align:left;cursor:pointer;transition:all .15s ease;display:flex;justify-content:space-between;align-items:center;gap:8px;outline:none;font-family:inherit;color:#1e293b;width:100%;box-sizing:border-box}
.dd-session-pill:hover{border-color:#10b981;background:#fdfefe;box-shadow:0 2px 6px rgba(16,185,129,.12)}
.dd-session-pill.is-selected{border-color:#059669 !important;background:#ecfdf5 !important;box-shadow:0 0 0 2px rgba(5,150,105,.2) !important}
.dd-session-pill.is-today{border-left:3.5px solid #2563eb}
.dd-session-pill__main{flex:1 1 auto;min-width:0;display:flex;flex-direction:column;gap:4px}
.dd-session-pill__date-row{display:flex;align-items:baseline;gap:6px;line-height:1.25}
.dd-session-pill__weekday{font-size:11px;font-weight:600;color:#64748b}
.dd-session-pill__day{font-size:13px;font-weight:750;color:#0f172a}
.dd-session-pill__num{font-size:11px;font-weight:700;color:#047857;background:#e6f4ea;padding:1px 5px;border-radius:4px}
.dd-session-pill__meta{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.dd-session-pill__time{font-size:11.5px;font-weight:600;color:#475569;display:inline-flex;align-items:center;gap:4px}
.dd-session-pill__check{flex:0 0 auto;width:20px;height:20px;border-radius:50%;border:1.5px solid #cbd5e1;display:flex;align-items:center;justify-content:center;font-size:11px;color:transparent;transition:all .15s ease}
.dd-session-pill.is-selected .dd-session-pill__check{background:#059669;border-color:#059669;color:#fff}
.dd-status-badge{font-size:10.5px;font-weight:700;padding:2px 7px;border-radius:6px;white-space:nowrap;display:inline-flex;align-items:center;gap:4px;line-height:1.2}
.dd-status-badge--live{background:#dcfce7;color:#15803d;border:1px solid #86efac}
.dd-status-badge--open{background:#fef3c7;color:#b45309;border:1px solid #fde68a}
.dd-status-badge--today{background:#dbeafe;color:#1d4ed8;border:1px solid #bfdbfe}
.dd-status-badge--upcoming{background:#f1f5f9;color:#475569;border:1px solid #e2e8f0}
.dd-status-badge--expired{background:#f1f5f9;color:#94a3b8;border:1px solid #e2e8f0}

@media (max-width:767px){
    .dd-filter-bar{flex-direction:column;align-items:stretch}
    .dd-filter-tabs{width:100%}
    .dd-search-box{width:100%}
    .dd-class-head{align-items:stretch;display:grid;grid-template-columns:minmax(0,1fr);gap:8px;padding:12px 14px}
    .dd-class-head-actions{justify-content:flex-end}
    .dd-class-title{font-size:13.5px;line-height:1.35;overflow-wrap:anywhere}
    .dd-quick-pills{grid-template-columns:1fr}
    .dd-session-flow{padding:12px}
    .dd-date-bar{align-items:stretch;flex-direction:column}
    .dd-date-field{flex-basis:auto;min-width:0}
    .dd-date-bar .center-form-button{width:100%}
    .dd-content-row{align-items:stretch;flex-direction:column}
    .dd-save-content-btn{width:100%}
}
</style>

<x-center.page-header
    title="Điểm danh theo lớp"
    description="Chọn buổi học, nhập nội dung và cập nhật trạng thái từng học viên trong vòng 24 giờ kể từ giờ bắt đầu học."
    icon="fa-calendar"
    :badge="count($classes) . ' lớp'"
/>

@if($classes->isEmpty())
<x-center.empty-state
    icon="fa-calendar-o"
    title="Chưa có lớp nào đang hoạt động"
    description="Các lớp được phân công sẽ hiển thị tại đây để điểm danh."
    style="display:block;"
/>
@else
<div class="dd-filter-bar">
    <div class="dd-filter-tabs">
        <button type="button" class="dd-filter-tab active" data-tab="active" onclick="setFilterTab('active')">
            <i class="fa fa-play-circle-o"></i> Đang học
            <span class="dd-tab-count">{{ $filterCounts['active'] ?? 0 }}</span>
        </button>
        <button type="button" class="dd-filter-tab" data-tab="no_sessions" onclick="setFilterTab('no_sessions')">
            <i class="fa fa-exclamation-triangle"></i> Chưa có buổi
            <span class="dd-tab-count">{{ $filterCounts['no_sessions'] ?? 0 }}</span>
        </button>
        <button type="button" class="dd-filter-tab" data-tab="ended" onclick="setFilterTab('ended')">
            <i class="fa fa-lock"></i> Đã kết thúc
            <span class="dd-tab-count">{{ $filterCounts['ended'] ?? 0 }}</span>
        </button>
        <button type="button" class="dd-filter-tab" data-tab="all" onclick="setFilterTab('all')">
            <i class="fa fa-th-large"></i> Tất cả
            <span class="dd-tab-count">{{ $filterCounts['all'] ?? count($classes) }}</span>
        </button>
    </div>
    <div class="center-filter-search-box dd-search-box">
        <i class="fa fa-search center-filter-search-icon"></i>
        <input type="text" class="center-filter-search-input" id="dd-search-input" placeholder="Tìm tên lớp, mã lớp..." oninput="applyClassFilters()">
    </div>
</div>

<div id="dd-filter-empty" style="display:none;background:#fff;padding:32px 20px;border-radius:12px;border:1px dashed #cbd5e1;text-align:center;margin-bottom:16px;">
    <i class="fa fa-search" style="font-size:28px;color:#94a3b8;margin-bottom:8px;display:block;"></i>
    <div style="font-weight:700;font-size:14px;color:#334155;">Không tìm thấy lớp học phù hợp</div>
    <div style="font-size:12.5px;color:#64748b;margin-top:4px;">Thử chuyển sang tab trạng thái khác hoặc xóa từ khóa tìm kiếm.</div>
</div>

<div class="dd-class-list">
@foreach($classes as $c)
@php
    $isTargetClass = isset($targetClassId) && (int)$c->id === (int)$targetClassId;
    $selectedDate = ($isTargetClass && !empty($targetDate)) ? $targetDate : $c->attendance_default_date;
    $courseOrProgram = $c->course_name ?? ($c->program_name ?? '');
    $classCode = $c->ma_lop ?? '';
    $searchKeywords = mb_strtolower(trim($c->ten_lop . ' ' . $classCode . ' ' . $courseOrProgram . ' ' . ($c->phong ?? '')));
@endphp
<div
    class="dd-class {{ $c->is_ended ? 'dd-class--ended' : '' }} {{ $c->has_no_sessions ? 'dd-class--no-sessions' : '' }}"
    id="class-{{ $c->id }}"
    data-filter="{{ $c->attendance_filter_key }}"
    data-is-ended="{{ $c->is_ended ? '1' : '0' }}"
    data-has-no-sessions="{{ $c->has_no_sessions ? '1' : '0' }}"
    data-can-take-attendance="{{ $c->can_take_attendance ? '1' : '0' }}"
    data-mode="{{ $c->attendance_learning_mode_key }}"
    data-search="{{ $searchKeywords }}"
>
    <div class="dd-class-head {{ $isTargetClass ? 'open' : '' }}" onclick="toggleClass({{ $c->id }})">
        <div>
            <h5 class="dd-class-title">
                <i class="fa fa-graduation-cap" style="color:var(--primary-color,#0D1B3D);font-size:15px;"></i>
                <span class="dd-class-name">{{ $c->ten_lop }}</span>
                @if($c->attendance_learning_mode_key === 'online')
                    <x-center.badge tone="purple"><i class="fa fa-video-camera" style="margin-right:4px;"></i>Trực tuyến</x-center.badge>
                @elseif($c->attendance_learning_mode_key === 'offline')
                    <x-center.badge tone="blue"><i class="fa fa-map-marker" style="margin-right:4px;"></i>Trực tiếp</x-center.badge>
                @else
                    <x-center.badge tone="indigo"><i class="fa fa-exchange" style="margin-right:4px;"></i>Trực tiếp & Online</x-center.badge>
                @endif
                @if($c->attendance_status_key === 'live')
                    <x-center.badge tone="green"><i class="fa fa-circle text-success" style="font-size:7px;margin-right:4px;"></i>Đang diễn ra</x-center.badge>
                @elseif($c->attendance_status_key === 'open')
                    <x-center.badge tone="amber"><i class="fa fa-clock-o" style="margin-right:4px;"></i>Mở điểm danh</x-center.badge>
                @elseif($c->has_no_sessions)
                    <x-center.badge tone="amber"><i class="fa fa-exclamation-triangle" style="margin-right:4px;"></i>Chưa có buổi</x-center.badge>
                @elseif($c->is_ended)
                    <x-center.badge tone="neutral"><i class="fa fa-lock" style="margin-right:4px;"></i>Đã kết thúc</x-center.badge>
                @endif
            </h5>
            @if('' !== $classCode || '' !== $courseOrProgram || !empty($c->phong))
                <div class="dd-class-meta">
                    @if('' !== $classCode || '' !== $courseOrProgram)
                        <span>{{ trim(('' !== $classCode ? $classCode . ' · ' : '') . $courseOrProgram) }}</span>
                    @endif
                    @if(!empty($c->phong))
                        <span>· Phòng <b>{{ $c->phong }}</b></span>
                    @endif
                </div>
            @endif
        </div>
        <div class="dd-class-head-actions">
            <span class="center-label-badge" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;font-size:11.5px;font-weight:600;padding:3px 8px;border-radius:6px;">
                <i class="fa fa-users"></i> {{ $c->sv_count }} HV
            </span>
            <i class="fa fa-chevron-down" id="chevron-{{ $c->id }}" style="color:#94a3b8;font-size:13px;transition:transform .2s ease;{{ $isTargetClass ? 'transform: rotate(180deg);' : '' }}"></i>
        </div>
    </div>
    <div class="dd-students {{ $isTargetClass ? 'visible' : '' }}" id="students-{{ $c->id }}">
        @if($c->has_no_sessions)
            <div class="dd-no-sessions-card">
                <i class="fa {{ $c->attendance_learning_mode_key === 'offline' ? 'fa-building-o' : 'fa-calendar-times-o' }} dd-no-sessions-icon"></i>
                <div class="dd-no-sessions-content">
                    <h6>
                        @if($c->attendance_learning_mode_key === 'offline')
                            Lớp học trực tiếp tại trung tâm — Chưa cấu hình lịch buổi học trực tuyến
                        @else
                            Chưa có lịch buổi học trực tuyến để điểm danh
                        @endif
                    </h6>
                    <p>
                        @if($c->attendance_learning_mode_key === 'offline')
                            Lớp học này theo hình thức trực tiếp{{ !empty($c->phong) ? (' (Phòng ' . $c->phong . ')') : '' }}. Hiện chưa có lịch buổi học trực tuyến nào được xếp trên hệ thống. Giảng viên vui lòng liên hệ quản lý trung tâm hoặc quản lý chương trình nếu cần tạo buổi học trực tuyến để điểm danh.
                        @else
                            Hiện tại lớp chưa có buổi học trực tuyến nào được lên lịch trên hệ thống. Vui lòng kiểm tra lại cấu hình thời khóa biểu hoặc liên hệ trung tâm đào tạo để xếp lịch học cho lớp.
                        @endif
                    </p>
                    @if($c->is_ended)
                        <div class="dd-notice-ended">
                            <i class="fa fa-lock"></i> Lớp học đã hoàn thành / kết thúc thời gian học
                        </div>
                    @endif
                    <div class="dd-no-sessions-meta">
                        <span class="dd-badge dd-badge-gray"><i class="fa fa-users"></i> Sĩ số: {{ $c->sv_count }} học viên</span>
                        @if(!empty($c->phong))
                            <span class="dd-badge dd-badge-gray"><i class="fa fa-map-marker"></i> {{ $c->phong }}</span>
                        @endif
                        @if(!empty($c->ngay_bat_dau) && !empty($c->ngay_ket_thuc))
                            <span class="dd-badge dd-badge-gray"><i class="fa fa-calendar"></i> {{ date('d/m/Y', strtotime($c->ngay_bat_dau)) }} — {{ date('d/m/Y', strtotime($c->ngay_ket_thuc)) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @else
            @if($c->is_ended)
                <div class="center-alert center-alert--warning dd-ended-alert">
                    <div class="center-alert-content">
                        <i class="fa fa-lock center-alert-icon" style="font-size:18px"></i>
                        <div class="center-alert-body">
                            <strong>Lớp học đã kết thúc và khóa dữ liệu:</strong>
                            Dữ liệu điểm danh của các buổi học đã được đóng. Giảng viên có thể xem lại thông tin điểm danh các buổi trước đó hoặc xuất danh sách Excel bên dưới, nhưng không thể chỉnh sửa trạng thái điểm danh hay nội dung giảng dạy.
                        </div>
                    </div>
                </div>
            @endif

            @if(!empty($c->attendance_priority_sessions))
                <div class="dd-session-flow">
                    <div class="dd-session-flow__header">
                        <div class="dd-session-flow__title">
                            <i class="fa fa-calendar-check-o" style="color:var(--primary-color,#047857)"></i>
                            <span>Buổi học ưu tiên / gần nhất</span>
                            <span class="dd-badge-count">{{ count($c->attendance_priority_sessions) }}/{{ $c->attendance_total_sessions }} buổi</span>
                        </div>
                        @if($c->attendance_total_sessions > count($c->attendance_priority_sessions))
                            <span class="dd-session-flow__hint">
                                <i class="fa fa-info-circle"></i> Chọn các buổi khác ở danh sách bên dưới
                            </span>
                        @endif
                    </div>

                    <div class="dd-quick-pills">
                        @foreach($c->attendance_priority_sessions as $session)
                            <button
                                type="button"
                                class="dd-session-pill {{ $selectedDate === $session['value'] ? 'is-selected' : '' }} {{ $session['is_today'] ? 'is-today' : '' }}"
                                data-session-card="{{ $c->id }}"
                                data-value="{{ $session['value'] }}"
                                onclick="selectSessionCard({{ $c->id }}, '{{ $session['value'] }}')"
                            >
                                <div class="dd-session-pill__main">
                                    <div class="dd-session-pill__date-row">
                                        <span class="dd-session-pill__weekday">{{ $session['weekday'] }}</span>
                                        <strong class="dd-session-pill__day">{{ $session['formatted_date'] }}</strong>
                                        @if($session['total_on_date'] > 1)
                                            <span class="dd-session-pill__num">B{{ $session['session_index'] }}</span>
                                        @endif
                                    </div>
                                    <div class="dd-session-pill__meta">
                                        <span class="dd-session-pill__time">
                                            <i class="fa fa-clock-o"></i> {{ $session['time_label'] }}
                                        </span>
                                        <span class="dd-status-badge {{ $session['badge_class'] }}">
                                            @if($session['status_key'] === 'live')
                                                <i class="fa fa-circle" style="font-size:7px;"></i>
                                            @elseif($session['status_key'] === 'ended_open')
                                                <i class="fa fa-hourglass-half"></i>
                                            @elseif($session['status_key'] === 'today_upcoming')
                                                <i class="fa fa-clock-o"></i>
                                            @elseif($session['status_key'] === 'expired')
                                                <i class="fa fa-lock"></i>
                                            @else
                                                <i class="fa fa-calendar-o"></i>
                                            @endif
                                            {{ $session['status_label'] }}
                                        </span>
                                    </div>
                                </div>
                                <div class="dd-session-pill__check">
                                    <i class="fa fa-check"></i>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="dd-date-bar">
                <div class="dd-date-field attendance-picker-{{ $c->id }}">
                    <x-center.searchable-select
                        id="date-{{ $c->id }}"
                        name="attendance_date_{{ $c->id }}"
                        label="Hoặc chọn buổi khác từ toàn bộ danh sách ({{ $c->attendance_total_sessions }} buổi)"
                        placeholder="Chưa có buổi học online"
                        search-placeholder="Tìm theo ngày (dd/mm/yyyy), thứ hoặc nội dung..."
                        empty-text="Không tìm thấy buổi học phù hợp"
                        :options="$c->attendance_schedule_options"
                        :selected="$selectedDate"
                        :show-placeholder="empty($c->attendance_schedule_options)"
                        :required="!empty($c->attendance_schedule_options)"
                        data-scroll-selected="true"
                    />
                </div>
                <x-center.form-button
                    href="/gv/center/diem-danh-export?lhp_id={{ $c->id }}&ngay={{ $selectedDate ?? '' }}"
                    variant="primary"
                    class="dd-export-btn"
                    id="export-{{ $c->id }}"
                >
                    <i class="fa fa-file-excel-o" style="color:#10b981"></i> Xuất Excel
                </x-center.form-button>
                <span class="dd-saved" id="saved-{{ $c->id }}">✓ Đã lưu</span>
            </div>

            <div id="deadline-banner-{{ $c->id }}" class="dd-deadline-banner" style="display: none;"></div>

            <div class="dd-content-section">
                <label class="center-ss__label" for="content-{{ $c->id }}">Nội dung giảng dạy <span style="color:#ef4444;font-weight:bold;margin-left:2px;">*</span></label>
                <div class="dd-content-row">
                    <input
                        type="text"
                        class="form-control dd-content-input"
                        id="content-{{ $c->id }}"
                        placeholder="Bắt buộc nhập nội dung bài học trước khi điểm danh..."
                        {{ $c->is_ended ? 'disabled' : '' }}
                    >
                    <label class="dd-lesson-count" id="lesson-count-wrap-{{ $c->id }}" title="Số bài thực tế đã dạy trong buổi này (ví dụ học bù thì chọn 2 bài)">
                        <span>Số bài đã dạy</span>
                        <select class="form-control" id="lesson-count-{{ $c->id }}" {{ $c->is_ended ? 'disabled' : '' }}>
                            @foreach($lessonCountOptions as $lessonCount)
                                <option value="{{ $lessonCount }}">{{ $lessonCount }} bài</option>
                            @endforeach
                        </select>
                    </label>
                    <x-center.form-button
                        type="button"
                        variant="primary"
                        class="dd-save-content-btn"
                        id="save-content-btn-{{ $c->id }}"
                        onclick="saveContentAndUnlock({{ $c->id }})"
                        :disabled="$c->is_ended"
                    >
                        <i class="fa fa-save"></i> Lưu ND
                    </x-center.form-button>
                </div>
                <small id="content-hint-{{ $c->id }}" class="dd-content-hint">
                    @if($c->is_ended)
                        Lớp học đã khóa — Không thể chỉnh sửa nội dung giảng dạy
                    @else
                        Phải nhập nội dung giảng dạy trước khi điểm danh
                    @endif
                </small>
            </div>

            <div id="sv-lock-{{ $c->id }}" style="position:relative">
                <div id="sv-overlay-{{ $c->id }}" style="position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(255,255,255,.9);backdrop-filter:blur(2px);z-index:5;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:12px;min-height:100px;border:1px dashed #cbd5e1">
                    <div style="margin-bottom:8px;color:#94a3b8;font-size:24px"><i class="fa fa-lock"></i></div>
                    <div style="font-size:13px;color:#64748b;font-weight:600;text-align:center">Nhập nội dung giảng dạy ở trên rồi bấm "Lưu ND" để mở điểm danh</div>
                </div>
                <div id="sv-list-{{ $c->id }}" style="filter:blur(3px);pointer-events:none;transition:filter .2s">
                    <p style="text-align:center;color:#94a3b8;padding:24px;font-size:13px"><i class="fa fa-info-circle"></i> Danh sách sẽ hiện sau khi nhập nội dung giảng dạy</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endforeach
</div>
@endif

<script>
let _token = '{{ csrf_token() }}';
let _attendanceRequestIds = {};
let currentFilterTab = 'active';

function setFilterTab(tab) {
    currentFilterTab = tab;
    document.querySelectorAll('.dd-filter-tab').forEach(function(btn) {
        if (btn.getAttribute('data-tab') === tab) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
    applyClassFilters();
}

function applyClassFilters() {
    let searchVal = document.getElementById('dd-search-input') ? document.getElementById('dd-search-input').value.trim().toLowerCase() : '';
    let classItems = document.querySelectorAll('.dd-class');
    let visibleCount = 0;

    classItems.forEach(function(item) {
        let tabMatch = false;
        let itemFilter = item.getAttribute('data-filter');
        let itemCanAttend = item.getAttribute('data-can-take-attendance') === '1';
        let itemIsEnded = item.getAttribute('data-is-ended') === '1';
        let itemHasNoSessions = item.getAttribute('data-has-no-sessions') === '1';

        if (currentFilterTab === 'all') {
            tabMatch = true;
        } else if (currentFilterTab === 'active') {
            tabMatch = (itemFilter === 'active' || itemCanAttend);
        } else if (currentFilterTab === 'no_sessions') {
            tabMatch = itemHasNoSessions;
        } else if (currentFilterTab === 'ended') {
            tabMatch = itemIsEnded;
        }

        let searchMatch = true;
        if (searchVal) {
            let itemSearchText = item.getAttribute('data-search') || '';
            searchMatch = itemSearchText.indexOf(searchVal) !== -1;
        }

        if (tabMatch && searchMatch) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    let emptyNotice = document.getElementById('dd-filter-empty');
    if (emptyNotice) {
        emptyNotice.style.display = (visibleCount === 0) ? 'block' : 'none';
    }
}

function parseSessionOption(classId) {
    let select = document.getElementById('date-' + classId);
    let val = select ? select.value : '';
    if (!val) {
        return { date: '', sessionId: null, raw: '' };
    }
    if (val.indexOf('|') !== -1) {
        let parts = val.split('|');
        return {
            date: parts[0],
            sessionId: parts[1] ? Number(parts[1]) : null,
            raw: val
        };
    }
    return { date: val, sessionId: null, raw: val };
}

function toggleClass(id) {
    let el = document.getElementById('students-' + id);
    let card = document.getElementById('class-' + id);
    let chev = document.getElementById('chevron-' + id);
    let head = el.previousElementSibling;
    if (el.classList.contains('visible')) {
        el.classList.remove('visible');
        head.classList.remove('open');
        chev.style.transform = 'rotate(0)';
    } else {
        el.classList.add('visible');
        head.classList.add('open');
        chev.style.transform = 'rotate(180deg)';
        if (card && card.getAttribute('data-has-no-sessions') === '1') {
            return;
        }
        preloadStudents(id);
    }
}

function unlockAttendance(classId, isExpired) {
    let overlay = document.getElementById('sv-overlay-' + classId);
    let svList = document.getElementById('sv-list-' + classId);
    let hint = document.getElementById('content-hint-' + classId);
    let input = document.getElementById('content-' + classId);

    if (overlay) overlay.style.display = 'none';
    if (svList) {
        svList.style.filter = 'none';
        svList.style.pointerEvents = 'auto';
    }

    if (isExpired) {
        if (hint) {
            hint.style.color = '#dc2626';
            hint.innerHTML = '<i class="fa fa-lock"></i> Buổi học đã quá thời hạn điểm danh (giới hạn 24 giờ)';
        }
        if (input) {
            input.style.borderColor = '#cbd5e1';
        }
    } else {
        if (hint) {
            hint.style.color = '#059669';
            hint.innerHTML = '<i class="fa fa-check"></i> Nội dung đã lưu — điểm danh đã mở';
        }
        if (input) {
            input.style.borderColor = '#10b981';
        }
    }
}

function renderDeadlineBanner(classId, data) {
    let banner = document.getElementById('deadline-banner-' + classId);
    if (!banner) return;

    if (data.is_class_locked) {
        banner.className = 'center-alert center-alert--warning dd-deadline-alert';
        banner.style.display = 'flex';
        banner.innerHTML = '<div class="center-alert-content">'
            + '<i class="fa fa-lock center-alert-icon" style="font-size:18px"></i>'
            + '<div class="center-alert-body">'
            + '<strong>Lớp học đã kết thúc và khóa dữ liệu:</strong> '
            + 'Lớp học đã hoàn tất hoặc bị khóa bởi trung tâm. '
            + 'Giảng viên chỉ có thể xem lại kết quả điểm danh hoặc xuất file Excel, không thể sửa đổi thông tin.'
            + '</div>'
            + '</div>';
    } else if (data.is_expired) {
        banner.className = 'center-alert center-alert--danger dd-deadline-alert';
        banner.style.display = 'flex';
        banner.innerHTML = '<div class="center-alert-content">'
            + '<i class="fa fa-exclamation-triangle center-alert-icon" style="font-size:18px"></i>'
            + '<div class="center-alert-body">'
            + '<strong>Đã hết hạn điểm danh (giới hạn 24 giờ):</strong> '
            + 'Buổi học bắt đầu lúc <b>' + (data.start_time || '') + '</b>. '
            + 'Thời hạn điểm danh đã kết thúc vào <b>' + (data.deadline || '') + '</b>. '
            + 'Giảng viên chỉ có thể xem lại kết quả, không thể thay đổi điểm danh hay nội dung.'
            + '</div>'
            + '</div>';
    } else if (data.deadline) {
        banner.className = 'center-alert center-alert--info dd-deadline-alert';
        banner.style.display = 'flex';
        banner.innerHTML = '<div class="center-alert-content">'
            + '<i class="fa fa-clock-o center-alert-icon" style="font-size:18px"></i>'
            + '<div class="center-alert-body">'
            + '<strong>Thời hạn điểm danh:</strong> '
            + 'Buổi học bắt đầu lúc <b>' + (data.start_time || '') + '</b>. '
            + 'Hạn điểm danh là <b>' + data.deadline + '</b> (trong vòng 24 giờ kể từ giờ bắt đầu học).'
            + '</div>'
            + '</div>';
    } else {
        banner.style.display = 'none';
    }
}

function applyExpiredLock(classId, isExpired) {
    let contentInput = document.getElementById('content-' + classId);
    let saveContentBtn = document.getElementById('save-content-btn-' + classId);
    let lessonCountSelect = document.getElementById('lesson-count-' + classId);

    if (lessonCountSelect) {
        lessonCountSelect.disabled = !!isExpired;
    }

    if (isExpired) {
        if (contentInput) {
            contentInput.disabled = true;
            contentInput.style.backgroundColor = '#f8fafc';
            contentInput.style.cursor = 'not-allowed';
        }
        if (saveContentBtn) {
            saveContentBtn.disabled = true;
            saveContentBtn.style.opacity = '0.6';
            saveContentBtn.style.cursor = 'not-allowed';
        }
    } else {
        if (contentInput) {
            contentInput.disabled = false;
            contentInput.style.backgroundColor = '#fff';
            contentInput.style.cursor = 'text';
        }
        if (saveContentBtn) {
            saveContentBtn.disabled = false;
            saveContentBtn.style.opacity = '1';
            saveContentBtn.style.cursor = 'pointer';
        }
    }
}

function preloadStudents(classId) {
    let opt = parseSessionOption(classId);
    let container = document.getElementById('sv-list-' + classId);
    let banner = document.getElementById('deadline-banner-' + classId);
    let requestId = (_attendanceRequestIds[classId] || 0) + 1;
    _attendanceRequestIds[classId] = requestId;

    updateSessionCardActiveState(classId, opt.raw);
    resetAttendanceState(classId);

    if (!opt.date && !opt.sessionId) {
        container.innerHTML = '<p style="text-align:center;color:#94a3b8;padding:24px">Lớp chưa có buổi học online để điểm danh.</p>';
        if (banner) {
            banner.style.display = 'none';
            banner.innerHTML = '';
        }
        return;
    }

    if (banner) {
        banner.style.display = 'none';
        banner.innerHTML = '';
    }
    container.innerHTML = '<p style="text-align:center;color:#94a3b8;padding:24px"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu buổi học...</p>';
    updateExportLink(classId);

    let url = '/gv/center/diem-danh-data?lhp_id=' + classId + '&ngay=' + encodeURIComponent(opt.date);
    if (opt.sessionId) {
        url += '&session_id=' + opt.sessionId;
    }

    fetch(url)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (_attendanceRequestIds[classId] !== requestId) return;

            renderDeadlineBanner(classId, data);

            setLessonCount(classId, data.so_bai_day, !!opt.sessionId);

            if (data.content) {
                document.getElementById('content-' + classId).value = data.content;
                unlockAttendance(classId, data.is_expired);
            } else if (data.is_expired) {
                unlockAttendance(classId, true);
            }

            applyExpiredLock(classId, data.is_expired);

            if (!data.students || !data.students.length) {
                container.innerHTML = '<p style="text-align:center;color:#94a3b8;padding:24px">Chưa có học viên trong lớp này.</p>';
                return;
            }

            renderStudentTable(container, data.students, classId, data.is_expired);
        })
        .catch(function() {
            if (_attendanceRequestIds[classId] !== requestId) return;

            container.innerHTML = '<p style="text-align:center;color:#dc2626;padding:24px">Không thể tải dữ liệu.</p>';
        });
}

function loadStudents(classId) {
    preloadStudents(classId);
}

function updateExportLink(classId) {
    let opt = parseSessionOption(classId);
    let link = document.getElementById('export-' + classId);
    if (link) {
        let url = '/gv/center/diem-danh-export?lhp_id=' + classId + '&ngay=' + encodeURIComponent(opt.date);
        if (opt.sessionId) {
            url += '&session_id=' + opt.sessionId;
        }
        link.href = url;
    }
}

function resetAttendanceState(classId) {
    let input = document.getElementById('content-' + classId);
    let overlay = document.getElementById('sv-overlay-' + classId);
    let svList = document.getElementById('sv-list-' + classId);
    let hint = document.getElementById('content-hint-' + classId);
    let saveContentBtn = document.getElementById('save-content-btn-' + classId);

    if (input) {
        input.value = '';
        input.disabled = false;
        input.style.borderColor = '#cbd5e1';
        input.style.backgroundColor = '#fff';
        input.style.cursor = 'text';
    }
    if (saveContentBtn) {
        saveContentBtn.disabled = false;
        saveContentBtn.style.opacity = '1';
        saveContentBtn.style.cursor = 'pointer';
    }
    if (overlay) overlay.style.display = 'flex';
    if (svList) {
        svList.style.filter = 'blur(3px)';
        svList.style.pointerEvents = 'none';
    }
    if (hint) {
        hint.style.color = '#dc2626';
        hint.innerHTML = 'Phải nhập nội dung giảng dạy trước khi điểm danh';
    }
}

function renderStudentTable(container, students, classId, isExpired) {
    let html = '<div class="center-data-table-wrap" style="border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;background:#fff">'
        + '<table class="dd-table" style="width:100%;border-collapse:collapse;font-size:13px;table-layout:fixed">'
        + '<thead style="background:#f8fafc;border-bottom:1px solid #e2e8f0">'
        + '<tr>'
        + '<th style="width:48px;padding:12px 14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">#</th>'
        + '<th style="width:150px;padding:12px 14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">MSSV</th>'
        + '<th style="width:220px;padding:12px 14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Học viên</th>'
        + '<th style="width:360px;padding:12px 14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Điểm danh</th>'
        + '<th style="width:170px;padding:12px 14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Ghi chú</th>'
        + '</tr>'
        + '</thead>'
        + '<tbody>';

    students.forEach(function(s, i) {
        let st = s.trang_thai || '';
        if (st === 'absent_excused') { st = 'excused'; }

        let leaveBadge = '';
        if (s.is_reserved) {
            leaveBadge = '<span class="center-label-badge" style="display:inline-flex;align-items:center;gap:4px;margin-top:4px;background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;border-radius:6px;font-size:11px;padding:2px 8px;font-weight:600"><i class="fa fa-pause-circle"></i> Bảo lưu: ' + (s.reservation_period || '') + '</span>';
        } else if (s.leave_status === 'pending') {
            leaveBadge = '<span class="center-label-badge" style="display:inline-flex;align-items:center;gap:4px;margin-top:4px;background:#fffbeb;color:#b45309;border:1px solid #fde68a;border-radius:6px;font-size:11px;padding:2px 8px;font-weight:600"><i class="fa fa-clock-o"></i> Chờ duyệt nghỉ</span>';
        } else if (s.leave_status === 'approved') {
            leaveBadge = '<span class="center-label-badge" style="display:inline-flex;align-items:center;gap:4px;margin-top:4px;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;border-radius:6px;font-size:11px;padding:2px 8px;font-weight:600"><i class="fa fa-check-circle"></i> Đã duyệt nghỉ (Có phép)</span>';
        }

        let rowBg = (i % 2 === 1) ? 'background:#fafbfc;' : 'background:#fff;';
        if (s.is_reserved) { rowBg = 'background:#faf5ff;'; }

        html += '<tr id="row-' + s.masv + '" style="' + rowBg + 'border-bottom:1px solid #f1f5f9;transition:background .15s">';
        html += '<td style="padding:10px 14px;color:#94a3b8;font-weight:600">' + (i+1) + '</td>';
        html += '<td style="padding:10px 14px"><code class="center-student-code" style="font-family:Menlo,Monaco,Consolas,monospace;background:#f1f5f9;color:#334155;font-size:11.5px;font-weight:700;padding:3px 7px;border-radius:6px;border:1px solid #cbd5e1">' + s.masv + '</code></td>';
        html += '<td style="padding:10px 14px"><div style="font-weight:700;color:#1e293b">' + (s.hodem || '') + ' ' + (s.ten || '') + '</div>' + (leaveBadge ? '<div style="margin-top:3px">' + leaveBadge + '</div>' : '') + '</td>';

        html += '<td style="padding:10px 14px;white-space:nowrap">';
        if (s.is_reserved) {
            html += '<span class="center-label-badge" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#ede9fe;color:#6d28d9;border:1px solid #c4b5fd;border-radius:999px;font-size:11.5px;font-weight:700"><i class="fa fa-pause-circle"></i> Đang bảo lưu</span>';
        } else {
            html += '<div class="dd-att-group' + (isExpired ? ' is-expired' : '') + '">';
            let disabledAttr = isExpired ? ' disabled' : '';

            html += '<button type="button" class="dd-btn dd-btn-co ' + (st==='present'?'active':'') + '"' + disabledAttr + ' onclick="setAtt(\'' + s.masv + '\',' + classId + ',\'present\',this)"><i class="fa fa-check"></i> Có mặt</button>';
            html += '<button type="button" class="dd-btn dd-btn-vang ' + (st==='absent'?'active':'') + '"' + disabledAttr + ' onclick="setAtt(\'' + s.masv + '\',' + classId + ',\'absent\',this)"><i class="fa fa-times"></i> Vắng</button>';
            html += '<button type="button" class="dd-btn dd-btn-phep ' + ((st==='excused'||st==='absent_excused')?'active':'') + '"' + disabledAttr + ' onclick="setAtt(\'' + s.masv + '\',' + classId + ',\'excused\',this)"><i class="fa fa-envelope-open"></i> Phép</button>';
            html += '<button type="button" class="dd-btn dd-btn-tre ' + (st==='late'?'active':'') + '"' + disabledAttr + ' onclick="setAtt(\'' + s.masv + '\',' + classId + ',\'late\',this)"><i class="fa fa-clock-o"></i> Trễ</button>';
            html += '</div>';
            if (!st && !isExpired) {
                html += '<span class="dd-unmarked" style="display:block;margin-top:4px;color:#94a3b8;font-size:11px;font-style:italic">Chưa điểm danh</span>';
            }
        }
        html += '</td>';

        html += '<td style="padding:10px 14px">';
        if (s.is_reserved) {
            html += '<input type="text" class="form-control dd-note-input" readonly value="' + (s.ghichu || ('Đang bảo lưu: ' + (s.reservation_period || ''))) + '" style="background:#f8fafc;color:#64748b;border-color:#e2e8f0;cursor:not-allowed">';
        } else {
            let noteDisabled = isExpired ? ' disabled style="background:#f8fafc;cursor:not-allowed"' : '';
            html += '<input type="text" class="form-control dd-note-input" placeholder="' + (isExpired ? 'Không có ghi chú' : 'Nhập ghi chú...') + '" value="' + (s.ghichu || '') + '"' + noteDisabled + ' onblur="saveNote(\'' + s.masv + '\',' + classId + ',this)">';
        }
        html += '</td>';
        html += '</tr>';
    });

    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function showLessonOverflowWarning(classId, warning) {
    let hint = document.getElementById('content-hint-' + classId);
    if (!hint || !warning) return;

    hint.style.color = '#b45309';
    hint.textContent = '⚠ ' + warning;
}

function setLessonCount(classId, count, isOnlineSession) {
    let wrap = document.getElementById('lesson-count-wrap-' + classId);
    let select = document.getElementById('lesson-count-' + classId);
    if (!wrap || !select) return;

    wrap.style.display = isOnlineSession ? '' : 'none';
    select.value = String(Math.max(1, parseInt(count, 10) || 1));
}

function saveContentAndUnlock(classId) {
    let content = document.getElementById('content-' + classId).value.trim();
    if (!content) {
        alert('⚠️ Vui lòng nhập nội dung giảng dạy trước khi điểm danh!');
        document.getElementById('content-' + classId).focus();
        return;
    }
    let opt = parseSessionOption(classId);
    let payload = {
        center_lhp_id: classId,
        ngay: opt.date,
        noi_dung: content
    };
    if (opt.sessionId) {
        payload.session_id = opt.sessionId;
        payload.so_bai_day = parseInt(document.getElementById('lesson-count-' + classId).value, 10) || 1;
    }

    fetch('/gv/center/save-noi-dung', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': _token},
        body: JSON.stringify(payload)
    }).then(function(response) {
        return response.json().then(function(data) {
            if (!response.ok) {
                throw new Error(data.error || 'Save content failed');
            }
            unlockAttendance(classId, false);
            let container = document.getElementById('sv-list-' + classId);
            if (!container.querySelector('.dd-table')) {
                preloadStudents(classId);
            }
            let saved = document.getElementById('saved-' + classId);
            if (saved) {
                saved.style.display = 'inline';
                setTimeout(function() { saved.style.display = 'none'; }, 2000);
            }
            showLessonOverflowWarning(classId, data.warning);
        });
    }).catch(function(err) {
        alert(err.message || 'Không thể lưu nội dung giảng dạy.');
    });
}

function setAtt(masv, classId, status, btn) {
    let opt = parseSessionOption(classId);
    let row = btn.closest('td');
    let group = btn.closest('.dd-att-group');
    let previous = group ? group.querySelector('.dd-btn.active') : null;

    if (group) {
        group.querySelectorAll('.dd-btn').forEach(function(b) { b.classList.remove('active'); });
    }
    btn.classList.add('active');
    btn.disabled = true;

    let payload = {
        masv: masv,
        center_lhp_id: classId,
        ngay: opt.date,
        trang_thai: status
    };
    if (opt.sessionId) {
        payload.session_id = opt.sessionId;
    }

    fetch('/gv/center/save-diem-danh', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': _token},
        body: JSON.stringify(payload)
    }).then(function(response) {
        return response.json().then(function(data) {
            if (!response.ok) {
                throw new Error(data.error || 'Attendance save failed');
            }
            row.querySelector('.dd-unmarked')?.remove();
            let saved = document.getElementById('saved-' + classId);
            if (saved) {
                saved.style.display = 'inline';
                setTimeout(function() { saved.style.display = 'none'; }, 2000);
            }
        });
    }).catch(function(err) {
        btn.classList.remove('active');
        if (previous) {
            previous.classList.add('active');
        }
        alert(err.message || 'Không thể lưu điểm danh. Vui lòng tải lại và thử lại.');
    }).finally(function() {
        btn.disabled = false;
    });
}

function saveNote(masv, classId, el) {
    let opt = parseSessionOption(classId);
    let payload = {
        masv: masv,
        center_lhp_id: classId,
        ngay: opt.date,
        ghichu: el.value
    };
    if (opt.sessionId) {
        payload.session_id = opt.sessionId;
    }

    fetch('/gv/center/save-diem-danh-note', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': _token},
        body: JSON.stringify(payload)
    }).then(function(response) {
        return response.json().then(function(data) {
            if (!response.ok) {
                throw new Error(data.error || 'Note save failed');
            }
            let saved = document.getElementById('saved-' + classId);
            if (saved) {
                saved.style.display = 'inline';
                setTimeout(function() { saved.style.display = 'none'; }, 2000);
            }
        });
    }).catch(function(err) {
        alert(err.message || 'Vui lòng chọn trạng thái điểm danh trước khi thêm ghi chú.');
    });
}

function selectSessionCard(classId, optionValue) {
    resetAttendanceState(classId);
    let select = document.getElementById('date-' + classId);
    if (select) {
        select.value = optionValue;
        if (window.CenterSearchableSelect && typeof window.CenterSearchableSelect.sync === 'function') {
            window.CenterSearchableSelect.sync(select);
        }
    }
    updateSessionCardActiveState(classId, optionValue);
    loadStudents(classId);
}

function updateSessionCardActiveState(classId, optionValue) {
    let container = document.getElementById('students-' + classId);
    if (!container) return;

    let cards = container.querySelectorAll('[data-session-card="' + classId + '"]');
    cards.forEach(function(card) {
        if (card.getAttribute('data-value') === optionValue) {
            card.classList.add('is-selected');
        } else {
            card.classList.remove('is-selected');
        }
    });
}

document.querySelectorAll('.dd-date-field select').forEach(function(select) {
    select.addEventListener('change', function() {
        let classId = Number(select.id.replace('date-', ''));
        updateSessionCardActiveState(classId, select.value);
        loadStudents(classId);
    });
});

(function() {
    var targetId = {{ !empty($targetClassId) ? (int)$targetClassId : '0' }};
    if (!targetId) {
        var urlParams = new URLSearchParams(window.location.search);
        var rawId = urlParams.get('class_id') || urlParams.get('lhp_id');
        if (rawId) targetId = Number(rawId);
    }

    if (targetId) {
        var classEl = document.getElementById('class-' + targetId);
        if (classEl) {
            var targetFilter = classEl.getAttribute('data-filter');
            if (targetFilter === 'ended' || targetFilter === 'no_sessions') {
                currentFilterTab = targetFilter;
                document.querySelectorAll('.dd-filter-tab').forEach(function(btn) {
                    if (btn.getAttribute('data-tab') === currentFilterTab) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });
            }

            setTimeout(function() {
                classEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 150);

            if (classEl.getAttribute('data-has-no-sessions') !== '1') {
                preloadStudents(targetId);
            }
        }
    }

    applyClassFilters();
})();
</script>
@endsection

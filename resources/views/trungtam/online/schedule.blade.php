@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
<style>
.bhtt-page{--bhtt-red:#1E3A8A;--bhtt-dark:#172554;--bhtt-light:#bd3e4b;--bhtt-border:#dce4ef;--bhtt-muted:#64748b;box-sizing:border-box;color:#0f172a;width:100%;max-width:1400px;margin:0 auto;font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
.bhtt-date-field{display:flex;flex-direction:column;gap:0;min-width:0}
.bhtt-date-field>label{display:block;margin:0;color:#475569;font-size:12px;font-weight:600;line-height:1.2}
.bhtt-date-field>.center-form-date{margin:0!important}
.bhtt-page .center-form-date input:focus{border-color:#94a3b8!important;background-color:#f8fafc!important;box-shadow:0 0 0 3px rgba(148,163,184,.12)!important;outline:0!important}
.bhtt-filter-error{display:none;width:100%;margin:5px 0 0;color:#dc2626;font-size:11px;font-weight:700;line-height:1.4}.bhtt-filter-error.is-visible{display:block}.bhtt-page .bhtt-date-field.is-invalid .center-form-date-visible{border-color:#ef4444!important;background:#fff7f7!important;box-shadow:0 0 0 3px rgba(239,68,68,.08)!important}
.bhtt-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:42px;min-height:42px;margin:0;padding:0 16px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#334155;font-family:inherit;font-size:13px;font-weight:700;line-height:1;text-decoration:none;vertical-align:middle;cursor:pointer;box-sizing:border-box;appearance:none}
.bhtt-button:hover{text-decoration:none;color:var(--bhtt-red,#1E3A8A);border-color:var(--bhtt-red,#1E3A8A)}
.bhtt-button-primary{border-color:var(--bhtt-red,#1E3A8A);background:var(--bhtt-red,#1E3A8A);color:#fff}
.bhtt-button-primary:hover{background:var(--bhtt-dark,#172554);color:#fff}
.bhtt-button-primary:disabled{border-color:#a85555;background:#a85555;color:#fff;cursor:wait;opacity:.72}
.bhtt-summary{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 10px;color:var(--bhtt-muted);font-size:13px}
.bhtt-class-card{margin-bottom:12px;border:1px solid var(--bhtt-border);border-radius:14px;background:#fff;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,.035)}
.bhtt-class-card:has(.cwm-source.center-form-select.is-open){position:relative;z-index:3;overflow:visible}
.bhtt-class-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:17px 18px 14px;border-bottom:1px solid #eef2f7}
.bhtt-class-title{display:flex;align-items:flex-start;gap:11px;min-width:0}
.bhtt-class-icon{flex:0 0 38px;width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:#fff1f1;color:var(--bhtt-red);font-size:16px}
.bhtt-class-title h3{margin:0 0 4px;font-size:16px;line-height:1.35;font-weight:800;overflow-wrap:anywhere}
.bhtt-class-code{display:inline-block;margin-left:6px;padding:3px 7px;border-radius:5px;background:#f1f5f9;color:#64748b;font-size:11px;font-weight:700;vertical-align:middle}
.bhtt-class-meta{display:flex;flex-wrap:wrap;gap:5px 14px;color:#64748b;font-size:12px}
.bhtt-class-meta span{display:inline-flex;align-items:center;gap:5px}
.bhtt-status{flex:0 0 auto;padding:6px 10px;border-radius:999px;font-size:11px;font-weight:800;white-space:nowrap}
.bhtt-status-upcoming{background:#fff7d6;color:#9a6700}
.bhtt-status-live{background:#fee2e2;color:#b91c1c}
.bhtt-status-ended{background:#e2e8f0;color:#475569}
.bhtt-status-cancelled{background:#f1f5f9;color:#64748b}
.bhtt-class-body{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(280px,1fr);gap:18px;padding:15px 18px}
.bhtt-info-block{min-width:0}
.bhtt-info-label{margin-bottom:7px;color:#94a3b8;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.04em}
.bhtt-student-list,.bhtt-teacher-list{display:flex;flex-wrap:wrap;gap:6px}
.bhtt-person-chip{display:inline-flex;align-items:center;gap:5px;max-width:100%;padding:5px 8px;border:1px solid #e2e8f0;border-radius:7px;background:#f8fafc;color:#334155;font-size:12px}
.bhtt-person-chip strong{color:var(--bhtt-red)}
.bhtt-more{padding:5px 8px;color:#64748b;font-size:12px}.bhtt-more-button{border:0;border-radius:7px;background:#f1f5f9;color:var(--bhtt-red);font-weight:800;cursor:pointer}.bhtt-more-button:hover{background:#fee2e2}
.bhtt-next{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:11px 12px;border-left:3px solid #ef4444;border-radius:6px;background:#fff7f7}
.bhtt-next-empty{border-left-color:#cbd5e1;background:#f8fafc;color:#64748b}
.bhtt-next-label{margin-bottom:3px;color:#475569;font-size:12px;font-weight:700}
.bhtt-next-value{color:#334155;font-size:13px;line-height:1.45}
.bhtt-class-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:11px 18px;background:#fafbfc}
.bhtt-footer-actions{display:flex;align-items:stretch;gap:8px;flex-wrap:wrap}
.bhtt-footer-actions .bhtt-button{height:36px;min-height:36px;margin:0;align-self:stretch;box-sizing:border-box}
.bhtt-toggle{display:inline-flex;align-items:center;gap:7px;border:1px solid #cbd5e1;background:#fff}
.bhtt-toggle[aria-expanded="true"]{border-color:var(--bhtt-red);color:var(--bhtt-red)}
.bhtt-sessions-panel{padding:0 18px 16px;border-top:1px solid #eef2f7}
.bhtt-loading{padding:20px;color:#64748b;text-align:center;font-size:13px}
.bhtt-empty{padding:22px 12px;color:#64748b;text-align:center;font-size:13px}
.bhtt-alert{padding:12px 14px;margin-bottom:16px;border:1px solid #fecaca;border-radius:9px;background:#fff1f2;color:#991b1b;font-size:13px}
.bhtt-success{padding:12px 14px;margin-bottom:16px;border:1px solid #bbf7d0;border-radius:9px;background:#f0fdf4;color:#166534;font-size:13px}
.bhtt-session{display:grid;grid-template-columns:110px minmax(0,1fr) auto;gap:15px;align-items:center;padding:14px 0;border-bottom:1px solid #eef2f7}
.bhtt-session:last-child{border-bottom:0}
.bhtt-session-date{font-weight:800;color:var(--bhtt-red);font-size:13px}
.bhtt-session-time{margin-top:4px;color:#64748b;font-size:12px}
.bhtt-session-title{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;color:#1e293b;font-size:13px;font-weight:800}
.bhtt-platform{display:inline-flex;align-items:center;gap:5px;padding:4px 8px;border-radius:999px;font-size:10px;font-weight:800}
.bhtt-session-title .bhtt-platform,.bhtt-session-title .bhtt-status{display:inline-flex;align-items:center;justify-content:center;height:24px;min-height:24px;padding:0 9px;box-sizing:border-box;font-size:10px;line-height:1}
.bhtt-session-subtitle{display:flex;flex-wrap:wrap;gap:6px 14px;color:#64748b;font-size:12px}
.bhtt-session-actions{display:flex;align-items:stretch;justify-content:flex-end;gap:6px;flex-wrap:wrap}
.bhtt-session-actions>:first-child{width:142px}
.bhtt-session-actions>.bhtt-action,.bhtt-session-actions>form{height:30px;min-height:30px;margin:0;align-self:stretch;box-sizing:border-box}
.bhtt-session-actions form{display:flex;align-items:stretch;margin:0}
.bhtt-session-actions form .bhtt-action{height:100%;min-height:0}
.bhtt-session-icon-actions{display:flex;align-items:stretch;justify-content:center;gap:6px;height:30px;flex:0 0 auto}
.bhtt-session-icon-actions>.bhtt-action,.bhtt-session-icon-actions>form{width:30px;min-width:30px;flex:0 0 30px;height:30px;min-height:30px;margin:0;padding:0}
.bhtt-session-icon-actions>.bhtt-action i,.bhtt-session-icon-actions>form .bhtt-action i{flex:0 0 auto;width:1em;text-align:center}
.bhtt-session-icon-actions>form .bhtt-action{width:30px;min-width:30px;padding:0}
.bhtt-material-host{display:none}
.bhtt-material-panel{grid-column:1 / -1;padding:13px 0 0;margin-top:2px;border-top:1px solid #eef2f7}
.bhtt-material-panel .cwm{padding:0}
.bhtt-material-panel .cwm-controls{grid-template-columns:minmax(140px,auto) minmax(180px,1fr)}
.bhtt-action-material{min-height:30px;padding:0 7px;border-color:#f1b5b5;background:#fff6f6;color:var(--bhtt-red);font-size:10px}
.bhtt-action-material:hover{border-color:var(--bhtt-red);background:#fee2e2;color:var(--bhtt-dark)}
.bhtt-action-material[aria-expanded="true"]{border-color:var(--bhtt-red);background:var(--bhtt-red);color:#fff}
.bhtt-action-material [data-material-count]{font-weight:800}
.bhtt-action{display:inline-flex;align-items:center;justify-content:center;gap:5px;height:30px;min-height:30px;padding:0 9px;border:1px solid #cbd5e1;border-radius:8px;background:#f8fafc;color:#64748b;font-size:11px;font-weight:700;line-height:1;text-decoration:none;cursor:pointer;box-sizing:border-box;transition:all .15s ease}
.bhtt-action:hover{text-decoration:none;background:#f1f5f9;color:#334155;border-color:#94a3b8}
.bhtt-action-primary{border-color:var(--bhtt-red);background:var(--bhtt-red);color:#fff}
.bhtt-action-primary:hover{background:var(--bhtt-dark);color:#fff}
.bhtt-action-danger{border-color:#fecaca;background:#fef2f2;color:#ef4444}.bhtt-action-danger:hover{border-color:#fca5a5;background:#fee2e2;color:#b91c1c}
.bhtt-action-success{border-color:#a7f3d0;background:#ecfdf5;color:#10b981}.bhtt-action-success:hover{border-color:#34d399;background:#d1fae5;color:#047857}
.bhtt-action-disabled{border-color:#e2e8f0;background:#f8fafc;color:#94a3b8;cursor:default}
.bhtt-session-actions>.bhtt-action:not(.bhtt-action-primary):not(.bhtt-action-material):not(.bhtt-action-disabled),.bhtt-session-actions>form .bhtt-action{width:30px;padding:0}
.bhtt-session-actions .js-finish-session{border-color:#fed7aa;background:#fff7ed;color:#ea580c}.bhtt-session-actions .js-finish-session:hover{border-color:#fb923c;background:#ffedd5;color:#c2410c}
.bhtt-material-panel .cwm-upload{height:38px!important;border-radius:10px!important;font-size:13px!important;font-weight:700!important}
.bhtt-material-panel .cwm-source .center-form-select__button{height:38px!important;border-radius:10px!important;padding:0 14px!important;font-size:13px!important}
.bhtt-material-panel .cwm-actions .cwm-action{height:30px!important;min-height:30px!important;border-radius:8px!important;padding:0 9px!important;font-size:11px!important;font-weight:700!important;transition:all .15s ease!important}
.bhtt-material-panel .cwm-actions .cwm-action-download{border-color:#cbd5e1!important;background:#f8fafc!important;color:#64748b!important}.bhtt-material-panel .cwm-actions .cwm-action-download:hover{border-color:#94a3b8!important;background:#f1f5f9!important;color:#334155!important}
.bhtt-material-panel .cwm-actions .cwm-danger{border-color:#fecaca!important;background:#fef2f2!important;color:#ef4444!important}.bhtt-material-panel .cwm-actions .cwm-danger:hover{border-color:#fca5a5!important;background:#fee2e2!important;color:#b91c1c!important}
.bhtt-material-panel .cwm-pin{width:30px!important;height:30px!important;border-radius:8px!important;border-color:#fed7aa!important;background:#fff7ed!important;color:#ea580c!important}.bhtt-material-panel .cwm-pin:hover{border-color:#fb923c!important;background:#ffedd5!important;color:#c2410c!important}
.bhtt-delete-overlay{display:none;position:fixed;z-index:1080;inset:0;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,.5)}
.bhtt-delete-overlay.is-visible{display:flex}
.bhtt-delete-modal{width:min(100%,440px);overflow:hidden;border:1px solid #e2e8f0;border-radius:12px;background:#fff;box-shadow:0 24px 48px rgba(15,23,42,.22)}
.bhtt-delete-head{display:flex;align-items:center;gap:10px;padding:17px 20px 12px;color:#172033;font-size:16px;font-weight:700}
.bhtt-delete-head h4{margin:0;color:inherit;font:inherit}
.bhtt-modal-close{display:flex;align-items:center;justify-content:center;width:32px;height:32px;margin-left:auto;border:0;border-radius:50%;background:#f8fafc;color:#64748b;cursor:pointer}.bhtt-modal-close:hover{background:#f1f5f9;color:#334155}
.bhtt-delete-icon{display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;width:30px;height:30px;border-radius:50%;background:#fff1f2;color:#be123c}
.bhtt-success-icon{background:#ecfdf5;color:#10b981}
.bhtt-delete-body{padding:0 20px 18px;color:#64748b;font-size:13px;line-height:1.55}
.bhtt-delete-footer{display:flex;justify-content:flex-end;gap:8px;padding:12px 20px;border-top:1px solid #e2e8f0;background:#f8fafc}
.bhtt-delete-footer .bhtt-button{height:34px;min-height:34px;padding:0 13px;border-radius:6px;font-size:12px}
.bhtt-delete-footer .bhtt-action-danger{border-color:#1E3A8A;background:#1E3A8A;color:#fff}
.bhtt-delete-footer .bhtt-action-danger:hover{border-color:#172554;background:#172554;color:#fff}
.bhtt-student-modal{display:flex;flex-direction:column;width:min(100%,560px);max-height:calc(100vh - 32px)}.bhtt-student-modal>.bhtt-delete-body{min-height:0;overflow:hidden}.bhtt-student-modal-copy{display:flex;align-items:flex-start;gap:8px;padding-bottom:12px;border-bottom:1px solid #e2e8f0}.bhtt-student-modal-copy strong{flex:1;min-width:0;color:#172033;font-size:14px;line-height:1.45;overflow-wrap:anywhere}.bhtt-student-modal-copy>span{flex:0 0 auto;max-width:45%;padding:3px 7px;border-radius:6px;background:#f1f5f9;color:#64748b;font-size:11px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.bhtt-student-modal-list{max-height:min(52vh,440px);overflow:auto;padding-top:6px}.bhtt-student-modal-row{display:flex;align-items:center;gap:10px;padding:10px 2px;border-bottom:1px solid #f1f5f9}.bhtt-student-modal-row:last-child{border-bottom:0}.bhtt-student-avatar{display:flex;align-items:center;justify-content:center;width:34px;height:34px;flex:0 0 34px;border-radius:10px;background:#fef2f2;color:var(--bhtt-red)}.bhtt-student-modal-info{display:block;min-width:0}.bhtt-student-modal-info strong,.bhtt-student-modal-info span{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.bhtt-student-modal-info strong{color:#1e293b;font-size:12px}.bhtt-student-modal-info span{margin-top:3px;color:#64748b;font-size:11px}
@media (max-width:900px){
    .bhtt-class-body{grid-template-columns:1fr}
    .bhtt-class-footer{align-items:flex-start;flex-direction:column}
    .bhtt-next{align-items:flex-start;flex-wrap:wrap}
}
@media (max-width:700px){
    .bhtt-class-head,.bhtt-class-body{display:block}
    .bhtt-class-head>.bhtt-status{display:inline-flex;margin:12px 0 0 49px}
    .bhtt-info-block+.bhtt-info-block{margin-top:15px}
    .bhtt-next{align-items:center;flex-wrap:nowrap;margin-top:8px}
    .bhtt-next>div{flex:1;min-width:0}
    .bhtt-next .bhtt-status{margin:0}
    .bhtt-class-footer{align-items:flex-start;flex-direction:column}
    .bhtt-session{grid-template-columns:1fr;gap:8px}
    .bhtt-session-actions{justify-content:flex-start}
}
@media (max-width:520px){
    .bhtt-page .center-stat-cards.bhtt-schedule-stat-cards{grid-template-columns:repeat(2,minmax(0,1fr))!important}
    .bhtt-summary{align-items:flex-start;flex-direction:column}
    .bhtt-class-head,.bhtt-class-body,.bhtt-class-footer,.bhtt-sessions-panel{padding-left:13px;padding-right:13px}
    .bhtt-class-title h3{font-size:15px}
    .bhtt-class-code{display:block;width:max-content;margin:5px 0 0}
    .bhtt-class-head>.bhtt-status{margin-left:49px}
    .bhtt-session{position:relative}
    .bhtt-session-actions{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));width:100%;gap:7px}
    .bhtt-session-actions>:first-child,.bhtt-session-actions>.bhtt-action-material{width:auto;grid-column:span 6}
    .bhtt-session-actions>:first-child,.bhtt-session-actions>.bhtt-action-material{width:100%;min-width:0}
    .bhtt-session-icon-actions{position:absolute;top:14px;right:0;gap:8px}
    .bhtt-session-actions>form .bhtt-action{width:100%}
    .bhtt-material-panel{grid-column:1}
    .bhtt-material-panel .cwm-controls{grid-template-columns:1fr}
    .bhtt-delete-overlay{padding:10px}
    .bhtt-student-modal{max-height:calc(100vh - 20px);border-radius:14px}
    .bhtt-student-modal .bhtt-delete-head{padding:14px 14px 10px}
    .bhtt-student-modal>.bhtt-delete-body{padding:0 14px 12px}
    .bhtt-student-modal-copy{flex-direction:column;gap:6px;padding-bottom:10px}
    .bhtt-student-modal-copy strong{width:100%;font-size:13.5px;line-height:1.45}
    .bhtt-student-modal-copy>span{width:max-content;max-width:100%;box-sizing:border-box;white-space:normal;overflow-wrap:anywhere}
    .bhtt-student-modal-list{max-height:calc(100vh - 220px);padding-top:4px}
    .bhtt-student-modal-row{gap:9px;padding:9px 2px}
    .bhtt-student-modal .bhtt-delete-footer{padding:10px 14px}
    .bhtt-student-modal .bhtt-delete-footer .bhtt-button{width:100%}
}
</style>

<div class="bhtt-page">
    <x-center.page-header
        title="Lịch buổi học trực tuyến"
        description="Quản lý lớp học, buổi học và quyền vào phòng theo lịch trung tâm."
        icon="fa-video-camera"
    />

    <x-center.stat-cards class="bhtt-schedule-stat-cards" :items="[
        ['count' => $statistics['class_count'], 'label' => 'Lớp trực tuyến', 'icon' => 'fa-users', 'type' => 'primary'],
        ['count' => $statistics['session_count'], 'label' => 'Tổng buổi học', 'icon' => 'fa-calendar', 'type' => 'info'],
        ['count' => $statistics['live_count'], 'label' => 'Đang diễn ra', 'icon' => 'fa-circle', 'type' => 'success'],
        ['count' => $statistics['student_count'], 'label' => 'Học viên', 'icon' => 'fa-graduation-cap', 'type' => 'warning']
    ]" />

    @if(session('flash_error'))
        <div class="bhtt-alert">{{ session('flash_error') }}</div>
    @endif

    @if(session('flash_message'))
        <div class="bhtt-success">{{ session('flash_message') }}</div>
    @endif

    <x-center.filter-bar
        :action="route('ad.center.online.schedule')"
        id="bhtt-schedule-filter"
        title="Bộ lọc"
        :collapsible="true"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="$filters['q']"
        search-placeholder="Tên lớp, mã lớp, khóa học, giáo viên"
        :reset-url="route('ad.center.online.schedule')"
        :data-max-range-days="$maxRangeDays"
    >
        <x-slot name="fields">
            <x-center.form-select id="bhtt-class" name="class_id" :options="$classSelectOptions" :selected="$filters['class_id']" placeholder="Tất cả lớp học" label="Lớp học" />
            <div class="bhtt-date-field">
                <label for="bhtt-from_visible">Từ ngày</label>
                <x-center.form-date id="bhtt-from" name="from" :value="$filters['from']" label="Từ ngày" />
            </div>
            <div class="bhtt-date-field">
                <label for="bhtt-to_visible">Đến ngày</label>
                <x-center.form-date id="bhtt-to" name="to" :value="$filters['to']" label="Đến ngày" />
                <p id="bhtt-date-error" class="bhtt-filter-error" role="alert"></p>
            </div>
            <x-center.form-select id="bhtt-status" name="status" :options="$statusSelectOptions" :selected="$filterStatusSelected" placeholder="Tất cả trạng thái" label="Trạng thái" />
            <x-center.form-select id="bhtt-sort" name="sort" :options="$sortSelectOptions" :selected="$filters['sort']" placeholder="Chọn cách sắp xếp" label="Sắp xếp" />
            <input type="hidden" name="per_page" value="{{ $filters['per_page'] }}">
        </x-slot>
    </x-center.filter-bar>

    <div id="bhtt-schedule-results">
        @include('trungtam.online._schedule_results')
    </div>
</div>

<div id="bhtt-finish-overlay" class="bhtt-delete-overlay">
    <div class="bhtt-delete-modal" role="dialog" aria-modal="true" aria-labelledby="bhtt-finish-title">
        <div class="bhtt-delete-head">
            <span class="bhtt-delete-icon"><i class="fa fa-stop" aria-hidden="true"></i></span>
            <h4 id="bhtt-finish-title">Xác nhận kết thúc buổi học</h4>
            <button type="button" class="bhtt-modal-close js-finish-close" aria-label="Đóng"><i class="fa fa-times"></i></button>
        </div>
        <div class="bhtt-delete-body">Buổi học sẽ kết thúc và link phòng học sẽ đóng với tất cả mọi người.</div>
        <div class="bhtt-delete-footer">
            <button type="button" class="bhtt-button js-finish-close">Hủy</button>
            <form id="bhtt-finish-form" method="POST" action="">
                @csrf
                <button id="bhtt-finish-submit" type="submit" class="bhtt-button bhtt-button-primary">
                    <i class="fa fa-stop" aria-hidden="true"></i>
                    <span>Kết thúc buổi học</span>
                </button>
            </form>
        </div>
    </div>
</div>

<div id="bhtt-student-overlay" class="bhtt-delete-overlay">
    <div class="bhtt-delete-modal bhtt-student-modal" role="dialog" aria-modal="true" aria-labelledby="bhtt-student-title">
        <div class="bhtt-delete-head">
            <span class="bhtt-delete-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
            <h4 id="bhtt-student-title">Danh sách học viên</h4>
            <button type="button" class="bhtt-modal-close js-student-close" aria-label="Đóng"><i class="fa fa-times"></i></button>
        </div>
        <div id="bhtt-student-content" class="bhtt-delete-body"></div>
        <div class="bhtt-delete-footer">
            <button type="button" class="bhtt-button js-student-close">Đóng</button>
        </div>
    </div>
</div>

<div id="bhtt-material-success-overlay" class="bhtt-delete-overlay">
    <div class="bhtt-delete-modal" role="dialog" aria-modal="true" aria-labelledby="bhtt-material-success-title">
        <div class="bhtt-delete-head">
            <span class="bhtt-delete-icon bhtt-success-icon"><i class="fa fa-check" aria-hidden="true"></i></span>
            <h4 id="bhtt-material-success-title">Lưu tài liệu thành công</h4>
            <button type="button" class="bhtt-modal-close js-material-success-close" aria-label="Đóng"><i class="fa fa-times"></i></button>
        </div>
        <div class="bhtt-delete-body">Tài liệu đã được gắn vào buổi học.</div>
        <div class="bhtt-delete-footer">
            <button type="button" class="bhtt-button bhtt-button-primary js-material-success-close">Đóng</button>
        </div>
    </div>
</div>

<div id="bhtt-delete-overlay" class="bhtt-delete-overlay">
    <div class="bhtt-delete-modal" role="dialog" aria-modal="true" aria-labelledby="bhtt-delete-title">
        <div class="bhtt-delete-head">
            <span class="bhtt-delete-icon"><i class="fa fa-trash" aria-hidden="true"></i></span>
            <h4 id="bhtt-delete-title">Xác nhận xóa buổi học</h4>
            <button type="button" class="bhtt-modal-close js-delete-close" aria-label="Đóng"><i class="fa fa-times"></i></button>
        </div>
        <div id="bhtt-delete-message" class="bhtt-delete-body"></div>
        <div class="bhtt-delete-footer">
            <button type="button" class="bhtt-button js-delete-close">Hủy</button>
            <form id="bhtt-delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="bhtt-button bhtt-action-danger">Xóa buổi học</button>
            </form>
        </div>
    </div>
</div>

<script src="/public/js/classroom-workspace.js?v={{ filemtime(public_path('js/classroom-workspace.js')) }}"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.bhtt-page');
    const filterForm = document.getElementById('bhtt-schedule-filter');
    const dateError = document.getElementById('bhtt-date-error');
    const scheduleResults = document.getElementById('bhtt-schedule-results');
    const deleteOverlay = document.getElementById('bhtt-delete-overlay');
    const deleteMessage = document.getElementById('bhtt-delete-message');
    const deleteForm = document.getElementById('bhtt-delete-form');
    const finishOverlay = document.getElementById('bhtt-finish-overlay');
    const finishForm = document.getElementById('bhtt-finish-form');
    const finishSubmit = document.getElementById('bhtt-finish-submit');
    const studentOverlay = document.getElementById('bhtt-student-overlay');
    const studentContent = document.getElementById('bhtt-student-content');
    const materialSuccessOverlay = document.getElementById('bhtt-material-success-overlay');
    const maxRangeDays = Number(filterForm.dataset.maxRangeDays);
    let filterRequest;

    const expandFilter = () => {
        filterForm.classList.remove('is-collapsed');
        filterForm.classList.add('is-mobile-open');
    };

    const clearDateError = () => {
        dateError.textContent = '';
        dateError.classList.remove('is-visible');
        filterForm.querySelectorAll('.bhtt-date-field.is-invalid').forEach(field => field.classList.remove('is-invalid'));
    };

    const showDateError = message => {
        dateError.textContent = message;
        dateError.classList.add('is-visible');
        filterForm.querySelector('[name="from"]')?.closest('.bhtt-date-field')?.classList.add('is-invalid');
        filterForm.querySelector('[name="to"]')?.closest('.bhtt-date-field')?.classList.add('is-invalid');
        expandFilter();
    };

    const showFilterError = message => {
        clearDateError();
        dateError.textContent = message;
        dateError.classList.add('is-visible');
        expandFilter();
    };

    const validateDateRange = () => {
        clearDateError();
        const from = filterForm.querySelector('[name="from"]').value;
        const to = filterForm.querySelector('[name="to"]').value;

        if (!from || !to) {
            return true;
        }

        const days = Math.round((new Date(to + 'T00:00:00') - new Date(from + 'T00:00:00')) / 86400000);

        if (days < 0) {
            showDateError('Ngày kết thúc không thể trước ngày bắt đầu.');
            return false;
        }

        if (days > maxRangeDays) {
            showDateError('Khoảng ngày lọc không được vượt quá ' + maxRangeDays + ' ngày.');
            return false;
        }

        return true;
    };

    const loadScheduleResults = async url => {
        if (filterRequest) {
            filterRequest.abort();
        }

        const requestUrl = new URL(url, window.location.origin);
        requestUrl.searchParams.set('ajax', '1');
        filterRequest = new AbortController();
        scheduleResults.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(requestUrl, {
                signal: filterRequest.signal,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                const validationEntry = payload.errors
                    ? Object.entries(payload.errors)[0]
                    : null;
                const validationMessage = validationEntry ? validationEntry[1][0] : null;

                if (validationMessage) {
                    if (['from', 'to'].includes(validationEntry[0])) {
                        showDateError(validationMessage);
                    } else {
                        showFilterError(validationMessage);
                    }
                    return;
                }

                throw new Error(payload.message || 'Unable to load schedule');
            }

            scheduleResults.innerHTML = payload.html;
            requestUrl.searchParams.delete('ajax');
            window.history.replaceState({}, '', requestUrl);
        } catch (error) {
            if (error.name !== 'AbortError') {
                scheduleResults.innerHTML = '<div class="bhtt-alert">Không thể tải lịch buổi học. Vui lòng thử lại.</div>';
            }
        } finally {
            scheduleResults.removeAttribute('aria-busy');
        }
    };

    const loadFilterResults = () => {
        const url = new URL(filterForm.action, window.location.origin);
        const formData = new FormData(filterForm);

        formData.forEach((value, key) => {
            if (value !== '') {
                url.searchParams.set(key, value);
            }
        });

        loadScheduleResults(url);
    };

    filterForm.addEventListener('submit', event => {
        event.preventDefault();

        if (!validateDateRange()) {
            return;
        }

        loadFilterResults();
    });

    filterForm.querySelectorAll('[name="from"], [name="to"]').forEach(field => {
        field.addEventListener('change', validateDateRange);
    });

    filterForm.querySelector('.center-filter-btn-reset').addEventListener('click', event => {
        event.preventDefault();
        clearDateError();
        filterForm.querySelector('[name="q"]').value = '';
        filterForm.querySelector('[name="class_id"]').value = '';
        filterForm.querySelector('[name="status"]').value = '';
        filterForm.querySelector('[name="sort"]').value = 'newest';
        filterForm.querySelectorAll('select').forEach(select => window.CenterFormSelect?.sync(select));
        const today = new Date();
        const todayValue = [today.getFullYear(), String(today.getMonth() + 1).padStart(2, '0'), String(today.getDate()).padStart(2, '0')].join('-');
        filterForm.querySelectorAll('[name="from"], [name="to"]').forEach(field => {
            field.value = todayValue;
            window.CenterFormDate?.sync(field);
        });
        loadScheduleResults(filterForm.action);
    });

    deleteOverlay.addEventListener('click', event => {
        if (event.target === deleteOverlay || event.target.closest('.js-delete-close')) {
            deleteOverlay.classList.remove('is-visible');
        }
    });

    finishOverlay.addEventListener('click', event => {
        if (event.target === finishOverlay || event.target.closest('.js-finish-close')) {
            finishOverlay.classList.remove('is-visible');
        }
    });

    finishForm.addEventListener('submit', () => {
        finishSubmit.disabled = true;
        finishSubmit.querySelector('i').className = 'fa fa-spinner fa-spin';
        finishSubmit.querySelector('span').textContent = 'Đang kết thúc...';
    });

    studentOverlay.addEventListener('click', event => {
        if (event.target === studentOverlay || event.target.closest('.js-student-close')) {
            studentOverlay.classList.remove('is-visible');
        }
    });

    materialSuccessOverlay.addEventListener('click', event => {
        if (event.target === materialSuccessOverlay || event.target.closest('.js-material-success-close')) {
            materialSuccessOverlay.classList.remove('is-visible');
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') {
            return;
        }

        deleteOverlay.classList.remove('is-visible');
        finishOverlay.classList.remove('is-visible');
        studentOverlay.classList.remove('is-visible');
        materialSuccessOverlay.classList.remove('is-visible');
    });

    page.addEventListener('click', async (event) => {
        const paginationLink = event.target.closest('.center-pagination a');
        const toggle = event.target.closest('.js-toggle-sessions');
        const materialToggle = event.target.closest('.js-toggle-materials');
        const deleteButton = event.target.closest('.js-delete-session');
        const finishButton = event.target.closest('.js-finish-session');
        const studentButton = event.target.closest('.js-show-students');

        if (paginationLink) {
            event.preventDefault();
            loadScheduleResults(paginationLink.href);

            return;
        }

        if (deleteButton) {
            deleteForm.action = deleteButton.dataset.deleteUrl;
            deleteMessage.textContent = deleteButton.dataset.deleteMessage;
            deleteOverlay.classList.add('is-visible');

            return;
        }

        if (finishButton) {
            finishForm.action = finishButton.dataset.finishUrl;
            finishSubmit.disabled = false;
            finishSubmit.querySelector('i').className = 'fa fa-stop';
            finishSubmit.querySelector('span').textContent = 'Kết thúc buổi học';
            finishOverlay.classList.add('is-visible');

            return;
        }

        if (studentButton) {
            const classCard = studentButton.closest('.bhtt-class-card');
            const studentsUrl = studentButton.dataset.studentsUrl;
            studentContent.dataset.studentsUrl = studentsUrl;
            studentContent.dataset.studentPresenceUrl = classCard.querySelector('.bhtt-class-body [data-session-presence]')?.dataset.sessionPresence || '';
            studentContent.dataset.studentSessionLabel = [classCard.querySelector('.bhtt-next-date')?.textContent, classCard.querySelector('.bhtt-next-time')?.textContent]
                .map(value => value?.trim()).filter(Boolean).join(' · ');
            studentContent.innerHTML = '<div class="bhtt-loading"><i class="fa fa-spinner fa-spin"></i> Đang tải danh sách học viên...</div>';
            studentOverlay.classList.add('is-visible');

            try {
                const response = await fetch(studentsUrl, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to load students');
                }

                if (studentContent.dataset.studentsUrl !== studentsUrl) return;
                studentContent.innerHTML = payload.html;
                studentContent.dispatchEvent(new CustomEvent('bhtt:students-loaded', {bubbles: true}));
            } catch (error) {
                if (studentContent.dataset.studentsUrl !== studentsUrl) return;
                studentContent.innerHTML = '<div class="bhtt-alert">Không thể tải danh sách học viên. Vui lòng thử lại.</div>';
            }

            return;
        }

        if (materialToggle) {
            const sessionsPanel = materialToggle.closest('.bhtt-sessions-panel');
            const materialPanel = sessionsPanel
                ? sessionsPanel.querySelector('#' + materialToggle.dataset.materialPanelId)
                : null;
            const materialHost = sessionsPanel
                ? sessionsPanel.querySelector('#' + materialToggle.dataset.materialHostId)
                : null;
            const session = materialToggle.closest('.bhtt-session');

            if (!materialPanel || !materialHost || !session) {
                return;
            }

            const expanded = materialToggle.getAttribute('aria-expanded') === 'true';

            sessionsPanel.querySelectorAll('.js-toggle-materials[aria-expanded="true"]').forEach(button => {
                if (button === materialToggle) {
                    return;
                }

                button.setAttribute('aria-expanded', 'false');
                const openPanel = sessionsPanel.querySelector('#' + button.dataset.materialPanelId);
                const openHost = sessionsPanel.querySelector('#' + button.dataset.materialHostId);

                if (openPanel && openHost) {
                    openHost.appendChild(openPanel);
                    openPanel.hidden = true;
                }
            });

            if (expanded) {
                materialToggle.setAttribute('aria-expanded', 'false');
                materialHost.appendChild(materialPanel);
                materialPanel.hidden = true;
                return;
            }

            materialToggle.setAttribute('aria-expanded', 'true');
            session.appendChild(materialPanel);
            materialPanel.hidden = false;

            const manager = materialPanel.querySelector('[data-classroom-material-manager]')?.classroomMaterialManager;

            if (manager && manager.sessionId !== String(materialToggle.dataset.materialSessionId)) {
                manager.setSession(materialToggle.dataset.materialSessionId);
            }

            return;
        }

        if (!toggle) {
            return;
        }

        const panel = document.getElementById(toggle.dataset.panelId);

        if (!panel) {
            return;
        }

        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        toggle.querySelector('i').className = expanded ? 'fa fa-chevron-down' : 'fa fa-chevron-up';

        if (expanded) {
            panel.hidden = true;

            return;
        }

        panel.hidden = false;

        if (toggle.dataset.loaded === 'true') {
            return;
        }

        panel.innerHTML = '<div class="bhtt-loading"><i class="fa fa-spinner fa-spin"></i> Đang tải danh sách buổi học...</div>';

        try {
            const response = await fetch(toggle.dataset.sessionsUrl, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to load sessions');
            }

            const payload = await response.json();
            panel.innerHTML = payload.html || '<div class="bhtt-empty">Chưa có buổi học.</div>';
            window.initializeClassroomMaterialManagers(panel);
            toggle.dataset.loaded = 'true';
            panel.querySelector('.js-toggle-materials[data-has-materials="true"]')?.click();
        } catch (error) {
            panel.innerHTML = '<div class="bhtt-alert" style="margin:16px 0 0">Không thể tải buổi học. Vui lòng thử lại.</div>';
        }
    });

    page.addEventListener('workspace:updated', event => {
        const manager = event.target.closest('[data-classroom-material-manager]');
        const sessionId = manager?.dataset.sessionId;
        const materials = event.detail?.materials || [];

        if (!sessionId) {
            return;
        }

        const count = materials.filter(material => material.type !== 'whiteboard').length;

        let materialWasAdded = false;

        page.querySelectorAll('.js-toggle-materials').forEach(button => {
            if (button.dataset.materialSessionId !== sessionId) {
                return;
            }

            const countElement = button.querySelector('[data-material-count]');

            if (countElement) {
                materialWasAdded = count > Number(countElement.textContent.trim()) || materialWasAdded;
                countElement.textContent = count;
            }

            button.dataset.hasMaterials = count > 0 ? 'true' : 'false';
        });

        if (materialWasAdded) {
            materialSuccessOverlay.classList.add('is-visible');
            materialSuccessOverlay.querySelector('.bhtt-delete-footer .js-material-success-close')?.focus();
        }
    });
});
</script>
<link rel="stylesheet" href="{{ asset('css/online-schedule-feedback.css') }}?v={{ filemtime(public_path('css/online-schedule-feedback.css')) }}">
<script src="{{ asset('js/online-session-presence.js') }}?v={{ filemtime(public_path('js/online-session-presence.js')) }}" defer></script>
<script src="{{ asset('js/online-session-countdown.js') }}?v={{ filemtime(public_path('js/online-session-countdown.js')) }}" defer></script>
@endsection

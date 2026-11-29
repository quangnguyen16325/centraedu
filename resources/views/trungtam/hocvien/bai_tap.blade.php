@extends("trungtam.center_sv_master")
@section("page_title", "Bài tập")
@section("content")
<style>
.ctr-main{min-width:0;max-width:100%;overflow-x:clip}
.ctr-topbar{gap:10px}
.ctr-topbar h4{min-width:0;flex:1 1 auto;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ctr-topbar > div{flex-shrink:0}
header.center-page-header .center-page-header-copy > div:not(.center-page-header-icon){min-width:0 !important;flex:1 1 auto !important}
/* Main tabs */
.bt-main-tabs{display:flex;gap:0;background:#fff;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:24px;overflow:hidden;box-shadow:0 2px 5px rgba(0,0,0,.02)}
.bt-main-tab{flex:1;min-width:0;padding:16px 20px;text-align:center;font-size:15px;font-weight:600;cursor:pointer;border:none;background:none;color:#64748b;transition:all .2s;border-bottom:3px solid transparent}
.bt-main-tab.active{color:var(--primary-color,#0D1830);border-bottom-color:var(--primary-color,#0D1830);background:rgba(var(--primary-rgb,13,24,48),.08)}
.bt-main-tab:hover:not(.active){background:#f8fafc;color:#334155}
.bt-main-tab i{margin-right:6px}
#bt-filter-form .center-filter-fields > *{flex:1 1 210px !important;min-width:195px !important;max-width:290px !important}
#bt-filter-form .center-filter-search-box{flex:1.35 1 260px !important;min-width:240px !important;max-width:360px !important}
/* Urgent banner */
.bt-urgent{background:linear-gradient(135deg,#fffbeb,#fff7ed);border:1px solid #fde68a;border-radius:16px;padding:20px;margin-bottom:24px;box-shadow:0 4px 6px -1px rgba(0,0,0,.02)}
.bt-urgent-head{display:flex;align-items:center;gap:10px;margin-bottom:14px}
.bt-urgent-item{display:flex;align-items:center;justify-content:space-between;background:#fff;border-radius:12px;padding:14px 20px;border:1px solid #fef08a;gap:16px;margin-bottom:10px;box-shadow:0 1px 3px rgba(0,0,0,.02);min-width:0}
.bt-urgent-item:last-child{margin-bottom:0}
.bt-urgent-name{font-size:15px;font-weight:600;color:#1e293b;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.bt-urgent-time{font-size:13px;font-weight:700;color:#ef4444;white-space:nowrap}
.bt-urgent-btn{padding:8px 18px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;box-shadow:0 2px 4px rgba(217,119,6,.2);transition:all .2s}
.bt-urgent-btn:hover{text-decoration:none;color:#fff;transform:translateY(-1px);box-shadow:0 4px 6px rgba(217,119,6,.3)}
/* Class group (Blended) */
.bt-class-group{background:#fff;border-radius:16px;border:1px solid #e2e8f0;margin-bottom:20px;overflow:hidden;box-shadow:0 4px 6px -1px rgba(0,0,0,.03);max-width:100%}
.bt-class-head{padding:18px 24px;border-bottom:1px solid #e2e8f0;background:#f8fafc;display:flex;align-items:center;gap:16px;min-width:0}
.bt-class-head > div:last-child{min-width:0;flex:1}
.bt-class-icon{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:#fff;flex-shrink:0;box-shadow:0 4px 6px rgba(0,0,0,.05)}
.bt-class-name{font-size:17px;font-weight:700;color:#0f172a;margin-bottom:4px;overflow-wrap:anywhere}
.bt-class-gv{font-size:14px;color:#64748b;display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.bt-class-gv i{color:#94a3b8}
/* Subject group (VOD) */
.bt-subject-group{background:#fff;border-radius:16px;border:1px solid #e2e8f0;margin-bottom:20px;overflow:hidden;box-shadow:0 4px 6px -1px rgba(0,0,0,.03);max-width:100%}
.bt-subject-head{padding:18px 24px;border-bottom:1px solid #e2e8f0;background:#f0fdf4;display:flex;align-items:center;gap:16px;min-width:0}
.bt-subject-head > div:last-child{min-width:0;flex:1}
.bt-subject-icon{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:#fff;flex-shrink:0;background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 4px 6px rgba(16,185,129,.15)}
/* Assignment row */
.bt-item{display:flex;align-items:flex-start;gap:18px;padding:18px 24px;border-bottom:1px solid #f1f5f9;transition:all .2s;background:#fff;min-width:0;max-width:100%}
.bt-item:last-child{border-bottom:none}
.bt-item:hover{background:#f8fafc}
.bt-item-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;background:#f1f5f9;color:#64748b}
.bt-item-info{flex:1;min-width:0}
.bt-item-title{font-size:16px;font-weight:600;color:#0f172a;margin-bottom:8px;line-height:1.4;overflow-wrap:anywhere}
.bt-item-dates{font-size:13px;color:#64748b;display:flex;gap:16px;flex-wrap:wrap;margin-bottom:10px}
.bt-item-dates span{display:inline-flex;align-items:center;gap:4px}
/* Status badges */
.bt-status{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:24px;font-size:13px;font-weight:600}
.bt-status-pending{background:#f1f5f9;color:#475569}
.bt-status-overdue{background:#fef2f2;color:#dc2626}
.bt-status-submitted{background:rgba(var(--primary-rgb,13,24,48),.08);color:var(--primary-color,#0D1830)}
.bt-status-graded{background:#fffbeb;color:#b45309}
.bt-status-auto{background:#f0fdf4;color:#15803d}
.bt-grade{display:inline-flex;align-items:center;gap:6px;font-size:14px;font-weight:700;color:#b45309;background:#fffbeb;padding:4px 12px;border-radius:8px;border:1px solid #fef3c7}
.bt-nhanxet{font-size:14px;color:#334155;font-style:italic;margin-top:10px;background:#f8fafc;padding:10px 14px;border-radius:8px;border-left:4px solid #cbd5e1;line-height:1.5;overflow-wrap:anywhere}
.bt-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:all .2s;white-space:nowrap}
.bt-btn-submit{background:linear-gradient(135deg,var(--primary-dark,#071026),var(--primary-color,#0D1830));color:#fff;box-shadow:0 2px 6px rgba(var(--primary-rgb,13,24,48),.25)}
.bt-btn-submit:hover{transform:translateY(-2px);box-shadow:0 6px 12px rgba(var(--primary-rgb,13,24,48),.3);color:#fff;text-decoration:none}
.bt-btn-view{background:#f8fafc;color:#334155;border:1px solid #cbd5e1;box-shadow:0 1px 2px rgba(0,0,0,.03)}
.bt-btn-view:hover{background:#e2e8f0;text-decoration:none;color:#0f172a}
.bt-empty{background:#f8fafc;border-radius:16px;border:2px dashed #cbd5e1;padding:60px 20px;text-align:center;color:#64748b;margin:10px 0}
.bt-empty i{font-size:54px;display:block;margin-bottom:16px;color:#94a3b8}
.bt-empty-title{font-size:18px;font-weight:600;color:#334155;margin-bottom:6px}
.bt-empty-desc{font-size:14px;color:#64748b}
.bt-panel{display:none;animation:fadeIn .3s ease}
.bt-panel.active{display:block}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
/* Grade method badge */
.bt-grade-method{font-size:12px;padding:3px 10px;border-radius:12px;font-weight:600;display:inline-flex;align-items:center;gap:4px;border:1px solid transparent}
.gm-auto{background:#f0fdf4;color:#15803d;border-color:#bbf7d0}
.gm-gv{background:rgba(var(--primary-rgb,13,24,48),.08);color:var(--primary-color,#0D1830);border-color:rgba(var(--primary-rgb,13,24,48),.2)}
.gm-ai{background:#faf5ff;color:#7e22ce;border-color:#e9d5ff}
.gm-peer{background:#fffbeb;color:#b45309;border-color:#fde68a}
@media (max-width: 768px) {
    .ctr-topbar{padding:0 14px}
    .ctr-topbar > div > span{display:none}
    .ctr-content{padding:14px 12px}
    .bt-main-tabs{margin-bottom:16px;border-radius:12px}
    .bt-main-tab{padding:12px 10px;font-size:13.5px}
    #bt-filter-form .center-filter-fields > *,#bt-filter-form .center-filter-search-box{max-width:none !important}
    .bt-urgent{padding:14px;border-radius:14px;margin-bottom:18px}
    .bt-urgent-item{flex-wrap:wrap;padding:12px 14px;gap:10px}
    .bt-urgent-name{flex-basis:100%;white-space:normal;overflow-wrap:anywhere;line-height:1.4;font-size:14px}
    .bt-class-head,.bt-subject-head{padding:14px 16px;gap:12px}
    .bt-class-icon,.bt-subject-icon{width:40px;height:40px;border-radius:12px;font-size:16px}
    .bt-class-name{font-size:15px}
    .bt-class-gv{font-size:12.5px}
    .bt-item{flex-wrap:wrap;padding:14px 16px;gap:12px}
    .bt-item-icon{width:38px;height:38px;font-size:16px}
    .bt-item-info{flex:1 1 calc(100% - 54px)}
    .bt-item-title{font-size:15px}
    .bt-item-dates{gap:8px 14px;font-size:12.5px}
    .bt-item > div:last-child{width:100%}
    .bt-btn{width:100%;padding:10px 16px}
}
@media (max-width: 480px) {
    .bt-main-tab{font-size:12.5px;padding:10px 8px}
    .bt-main-tab i{display:block;margin:0 0 4px}
    .bt-urgent-btn{width:100%;text-align:center}
}
</style>

@php
    $totalBlended = $homework->count();
    $totalVod     = $vodHomework->count();
    $chuaNop      = $homework->filter(fn($h) => !$h->my_sub_id)->count();
    $daCham       = $homework->filter(fn($h) => !empty($h->my_result_visible))->count();
    $classFilterOptions = $homework
        ->map(fn($item) => trim((string) ($item->ten_lop ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->map(fn($value) => ['value' => $value, 'label' => $value, 'title' => $value, 'attributes' => []])
        ->values()
        ->all();
    $statusFilterOptions = [
        ['value' => 'pending', 'label' => 'Chưa làm', 'title' => 'Chưa làm', 'attributes' => []],
        ['value' => 'submitted', 'label' => 'Đã nộp', 'title' => 'Đã nộp', 'attributes' => []],
        ['value' => 'graded', 'label' => 'Đã chấm', 'title' => 'Đã chấm', 'attributes' => []],
    ];
    $typeFilterOptions = [
        ['value' => 'quiz', 'label' => 'Bài trắc nghiệm', 'title' => 'Bài trắc nghiệm', 'attributes' => []],
        ['value' => 'file', 'label' => 'Nộp bài / tệp', 'title' => 'Nộp bài / tệp', 'attributes' => []],
    ];
@endphp

<x-center.page-header
    title="Bài tập của tôi"
    description="Theo dõi và hoàn thành các bài tập tự học và bài tập giáo viên giao"
    icon="fa-tasks"
>
    <x-slot:meta>
        <span class="center-page-header-chip"><i class="fa fa-chalkboard-teacher"></i> {{ $totalBlended }} bài Tự Học</span>
        <span class="center-page-header-chip"><i class="fa fa-play-circle"></i> {{ $totalVod }} bài Giáo Viên Giao</span>
        @if($chuaNop > 0)
            <span class="center-page-header-chip center-page-header-chip--accent"><i class="fa fa-clock-o"></i> {{ $chuaNop }} chưa làm</span>
        @endif
    </x-slot:meta>
</x-center.page-header>

<x-center.filter-bar
    action=""
    id="bt-filter-form"
    title="Bộ lọc bài tập"
    :collapsible="true"
    :default-collapsed="false"
    search-name="keyword"
    search-label="Từ khóa"
    search-placeholder="Tìm tên bài tập..."
    onsubmit="event.preventDefault(); applyHomeworkFilters();"
>
    <x-slot name="fields">
        <x-center.form-select id="bt-filter-class" name="class" label="Lớp học" :options="$classFilterOptions" selected="" placeholder="Tất cả lớp" />
        <x-center.form-select id="bt-filter-status" name="status" label="Trạng thái" :options="$statusFilterOptions" selected="" placeholder="Tất cả trạng thái" />
        <x-center.form-select id="bt-filter-type" name="type" label="Loại bài" :options="$typeFilterOptions" selected="" placeholder="Tất cả loại bài" />
    </x-slot>
    <x-slot name="actions">
        <button type="submit" class="center-filter-btn-submit"><i class="fa fa-filter"></i> Lọc</button>
        <button type="button" class="center-filter-btn-reset" onclick="resetHomeworkFilters()"><i class="fa fa-refresh"></i> Đặt lại</button>
    </x-slot>
</x-center.filter-bar>

<div class="bt-main-tabs">
    <button class="bt-main-tab active" onclick="switchMainTab(0, this)" id="tab-blended">
        <i class="fa fa-chalkboard-teacher"></i>
        Bài Tự Học ({{ $totalBlended }})
    </button>
    <button class="bt-main-tab" onclick="switchMainTab(1, this)" id="tab-vod">
        <i class="fa fa-play-circle"></i>
        Giáo Viên Giao - VOD ({{ $totalVod }})
    </button>
</div>

<div class="bt-panel active" id="panel-blended">

    @if($urgentHomework->isNotEmpty())
    <div class="bt-urgent" id="btUrgentPanel">
        <div class="bt-urgent-head">
            <i class="fa fa-exclamation-triangle" style="color:#f59e0b;font-size:16px"></i>
            <span style="font-size:15px;font-weight:700;color:#92400e">Cần làm gấp ({{ $urgentHomework->count() }} bài)</span>
        </div>
        @foreach($urgentHomework as $u)
        @php $hoursLeft = $u->han_nop ? \Carbon\Carbon::now()->diffInHours(\Carbon\Carbon::parse($u->han_nop), false) : null; @endphp
        <div class="bt-urgent-item" data-bt-status="pending" data-bt-type="{{ ($u->loai_bai_tap ?? 'file') === 'quiz' ? 'quiz' : 'file' }}" data-bt-title="{{ mb_strtolower($u->tieu_de ?? $u->ten ?? '') }}" data-bt-class="{{ mb_strtolower($u->ten_lop ?? '') }}">
            <div class="bt-urgent-name"><i class="fa fa-book" style="color:#94a3b8;margin-right:5px"></i>[{{ $u->ten_lop }}] {{ $u->tieu_de ?? $u->ten }}</div>
            @if($hoursLeft !== null)
            <div class="bt-urgent-time"><i class="fa fa-clock-o"></i> @if($hoursLeft<=0) Đã quá hạn! @elseif($hoursLeft<24) Còn {{ $hoursLeft }}h @else Còn 1 ngày @endif</div>
            @endif
            <a href="{{ $hvBase }}/bai-tap/{{ $u->id }}{{ !empty($u->center_lhp_id_fk) ? '?class_id=' . $u->center_lhp_id_fk : '' }}" class="bt-urgent-btn"><i class="fa fa-pencil-square-o"></i> Làm bài</a>
        </div>
        @endforeach
    </div>
    @endif

    @if($homework->isEmpty())
    <div class="bt-empty">
        <i class="fa fa-tasks" style="color:#60a5fa"></i>
        <div class="bt-empty-title">Không có bài tập Bài Tự Học</div>
        <div class="bt-empty-desc">Khi Giáo viên tạo bài tập cho lớp, sẽ hiển thị tại đây</div>
    </div>
    @else
    @php $clColors=[['var(--primary-dark,#071026)','var(--primary-color,#0D1830)'],['#10b981','#34d399'],['#f59e0b','#fbbf24'],['#8b5cf6','#a78bfa'],['#ef4444','#f87171'],['#06b6d4','#22d3ee']];$ci=0;$today=$today??now()->toDateString(); @endphp
    @foreach($grouped as $lhpId => $classHW)
    @php $first=$classHW->first();$cc=$clColors[$ci%count($clColors)];$ci++; @endphp
    <div class="bt-class-group" data-group-id="b-{{ $lhpId }}">
        <div class="bt-class-head">
            <div class="bt-class-icon" style="background:linear-gradient(135deg,{{ $cc[0] }},{{ $cc[1] }})">{{ mb_strtoupper(mb_substr($first->ten_lop??'L',0,1)) }}</div>
            <div>
                <div class="bt-class-name">{{ $first->ten_lop }}</div>
                <div class="bt-class-gv">
                    @if(trim($first->ten_gv??''))<i class="fa fa-user"></i> {{ trim($first->ten_gv) }}&nbsp;·&nbsp;@endif
                    @if($first->ten_khoa_hoc??null)<i class="fa fa-book"></i> {{ $first->ten_khoa_hoc }}&nbsp;·&nbsp;@endif
                    <span style="background:rgba(var(--primary-rgb,13,24,48),.08);color:var(--primary-color,#0D1830);padding:3px 10px;border-radius:12px;font-size:13px;font-weight:600">{{ $classHW->count() }} bài</span>
                </div>
            </div>
        </div>
        @foreach($classHW->sortByDesc('han_nop') as $hw)
        @php
            $isGraded=!empty($hw->my_result_visible);
            $isSubmitted=$hw->my_sub_id&&!$isGraded;
            $isOverdue=!$hw->my_sub_id&&$hw->han_nop&&$hw->han_nop<$today;
            $daysLeft=$hw->han_nop?\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($hw->han_nop),false):null;
            $filterTag=$isGraded?'graded':($isSubmitted?'submitted':'pending');
            $gmLabel='Giáo viên chấm';
            $gmClass='gm-gv';
        @endphp
        <div class="bt-item" data-bt-filter-b="{{ $filterTag }}" data-bt-status="{{ $filterTag }}" data-bt-type="{{ ($hw->loai_bai_tap ?? 'file') === 'quiz' ? 'quiz' : 'file' }}" data-bt-title="{{ mb_strtolower($hw->tieu_de ?? $hw->ten ?? '') }}" data-bt-class="{{ mb_strtolower($first->ten_lop ?? '') }}" data-bt-subject="">
            <div class="bt-item-icon" style="{{ $isGraded?'background:#fef3c7;color:#d97706':($isSubmitted?'background:rgba(var(--primary-rgb,13,24,48),.08);color:var(--primary-color,#0D1830)':($isOverdue?'background:#fee2e2;color:#dc2626':'background:#f1f5f9;color:#64748b')) }}">
                <i class="fa {{ $isGraded?'fa-star':($isSubmitted?'fa-upload':($isOverdue?'fa-exclamation':'fa-file-text-o')) }}"></i>
            </div>
            <div class="bt-item-info">
                <div class="bt-item-title">{{ $hw->tieu_de??$hw->ten }}</div>
                <div class="bt-item-dates">
                    @if($hw->ngay_giao)<span><i class="fa fa-calendar-o"></i> Giao: {{ \Carbon\Carbon::parse($hw->ngay_giao)->format('d/m/Y') }}</span>@endif
                    @if($hw->han_nop)<span style="{{ $isOverdue?'color:#dc2626;font-weight:700':'' }}"><i class="fa fa-clock-o"></i> Hạn: {{ \Carbon\Carbon::parse($hw->han_nop)->format('d/m H:i') }}@if($daysLeft!==null&&$daysLeft>=0&&!$isSubmitted&&!$isGraded) <span style="color:#d97706;font-weight:600">(còn {{ $daysLeft }} ngày)</span>@endif</span>@endif
                    @if($hw->my_ngay_nop)<span style="color:#10b981"><i class="fa fa-check"></i> Nộp: {{ \Carbon\Carbon::parse($hw->my_ngay_nop)->format('d/m/Y') }}</span>@endif
                </div>
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                    @if($isGraded)<span class="bt-status bt-status-graded"><i class="fa fa-star"></i> Đã công bố</span><span class="bt-grade"><i class="fa fa-star-o"></i> {{ $hw->my_visible_score }}/{{ $hw->total_score ?? 10 }}</span>
                    @elseif($isSubmitted)<span class="bt-status bt-status-submitted"><i class="fa fa-upload"></i> {{ ($hw->my_grading_status ?? '') === 'pending_manual' ? 'Đã nộp - chờ giáo viên chấm' : (($hw->my_grading_status ?? '') === 'auto_graded' ? 'Đã nộp - chờ công bố' : 'Đã nộp - đang xử lý') }}</span>
                    @elseif($isOverdue)<span class="bt-status bt-status-overdue"><i class="fa fa-times-circle"></i> Quá hạn</span>
                    @else<span class="bt-status bt-status-pending"><i class="fa fa-clock-o"></i> Chưa nộp</span>@endif
                    @if(($hw->loai_bai_tap ?? 'file') === 'quiz')
                        <span class="bt-grade-method gm-auto"><i class="fa fa-refresh"></i> {{ $hw->my_attempt_count ?? 0 }}/{{ max(1, (int) ($hw->max_attempts ?? 1)) }} lượt</span>
                        @if(!empty($hw->my_can_retry))
                            <span class="bt-status bt-status-auto"><i class="fa fa-rotate-right"></i> Có thể làm lại</span>
                        @endif
                    @endif
                    <span class="bt-grade-method {{ $gmClass }}"><i class="fa fa-magic"></i> {{ $gmLabel }}</span>
                </div>
                @if($isGraded&&($hw->my_visible_comment??null))<div class="bt-nhanxet"><i class="fa fa-comment-o" style="color:#f59e0b;margin-right:4px"></i>"{{ $hw->my_visible_comment }}"</div>@endif
            </div>
            <div style="flex-shrink:0">
                <a href="{{ $hvBase }}/bai-tap/{{ $hw->id }}{{ !empty($hw->center_lhp_id_fk) ? '?class_id=' . $hw->center_lhp_id_fk : '' }}" class="bt-btn {{ $isGraded||$isSubmitted?'bt-btn-view':'bt-btn-submit' }}">
                    <i class="fa {{ $isGraded?'fa-eye':($isSubmitted?'fa-eye':'fa-pencil-square-o') }}"></i>
                    {{ !empty($hw->my_can_retry) ? 'Làm lại' : ($isGraded?'Xem kết quả':($isSubmitted?'Xem bài':'Làm bài')) }}
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endforeach
    <div class="bt-empty" id="btFilterEmptyBlended" hidden>
        <i class="fa fa-search"></i>
        <div class="bt-empty-title">Không tìm thấy bài tập phù hợp</div>
        <div class="bt-empty-desc">Hãy điều chỉnh điều kiện lọc hoặc đặt lại bộ lọc.</div>
    </div>
    @endif
</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{-- PANEL 2: Bai tap tu hoc - VOD (gan voi hocphan)        --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="bt-panel" id="panel-vod">

    @if($vodHomework->isEmpty())
    <div class="bt-empty">
        <i class="fa fa-play-circle" style="color:#34d399"></i>
        <div class="bt-empty-title">Chưa có bài tập Giáo Viên Giao</div>
        <div class="bt-empty-desc">Bài tập được gắn vào bài giảng VOD sẽ hiển thị tại đây</div>
    </div>
    @else
    @php $si=0;$sColors=[['#10b981','#34d399'],['#06b6d4','#22d3ee'],['#8b5cf6','#a78bfa'],['#f59e0b','#fbbf24']]; @endphp
    @foreach($vodGrouped as $monhocName => $subjectHW)
    @php $sc=$sColors[$si%count($sColors)];$si++;$today=$today??now()->toDateString(); @endphp
    <div class="bt-subject-group" data-group-id="v-{{ $si }}">
        <div class="bt-subject-head">
            <div class="bt-subject-icon" style="background:linear-gradient(135deg,{{ $sc[0] }},{{ $sc[1] }})"><i class="fa fa-book"></i></div>
            <div>
                <div class="bt-class-name">{{ $monhocName ?? 'Môn học chung' }}</div>
                <div class="bt-class-gv">
                    <span style="background:rgba(16,185,129,.1);color:#059669;padding:3px 10px;border-radius:12px;font-size:13px;font-weight:600">{{ $subjectHW->count() }} bài tập</span>
                    &nbsp;<span class="bt-grade-method gm-auto"><i class="fa fa-magic"></i> Tự động / AI chấm</span>
                </div>
            </div>
        </div>
        @foreach($subjectHW as $hw)
        @php
            $isGradedV=!empty($hw->my_result_visible);
            $isSubmittedV=$hw->my_sub_id&&!$isGradedV;
            $filterTagV=$isGradedV?'graded':($isSubmittedV?'submitted':'pending');
            $gmLabel='Giáo viên chấm';
            $gmClass='gm-gv';
        @endphp
        <div class="bt-item" data-bt-filter-v="{{ $filterTagV }}" data-bt-status="{{ $filterTagV }}" data-bt-type="{{ ($hw->loai_bai_tap ?? 'file') === 'quiz' ? 'quiz' : 'file' }}" data-bt-title="{{ mb_strtolower($hw->tieu_de ?? $hw->ten ?? '') }}" data-bt-class="" data-bt-subject="{{ mb_strtolower($monhocName ?? '') }}">
            <div class="bt-item-icon" style="{{ $isGradedV?'background:#fef3c7;color:#d97706':($isSubmittedV?'background:#d1fae5;color:#059669':'background:#f0fdf4;color:#10b981') }}">
                <i class="fa {{ $isGradedV?'fa-star':($isSubmittedV?'fa-check-circle':'fa-play-circle') }}"></i>
            </div>
            <div class="bt-item-info">
                <div class="bt-item-title">{{ $hw->tieu_de??$hw->ten }}</div>
                @if($hw->ten_baigiang??null)<div style="font-size:11px;color:#94a3b8;margin-bottom:4px"><i class="fa fa-video-camera"></i> {{ $hw->ten_baigiang }}</div>@endif
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                    @if($isGradedV)<span class="bt-status bt-status-graded"><i class="fa fa-star"></i> Đã công bố</span><span class="bt-grade">{{ $hw->my_visible_score }}/{{ $hw->total_score ?? 10 }}</span>
                    @elseif($isSubmittedV)<span class="bt-status bt-status-submitted"><i class="fa fa-upload"></i> {{ ($hw->my_grading_status ?? '') === 'pending_manual' ? 'Đã nộp - chờ giáo viên chấm' : (($hw->my_grading_status ?? '') === 'auto_graded' ? 'Đã nộp - chờ công bố' : 'Đã nộp') }}</span>
                    @else<span class="bt-status bt-status-auto"><i class="fa fa-play"></i> Chưa làm</span>@endif
                    @if(($hw->loai_bai_tap ?? 'file') === 'quiz')
                        <span class="bt-grade-method gm-auto"><i class="fa fa-refresh"></i> {{ $hw->my_attempt_count ?? 0 }}/{{ max(1, (int) ($hw->max_attempts ?? 1)) }} lượt</span>
                        @if(!empty($hw->my_can_retry))
                            <span class="bt-status bt-status-auto"><i class="fa fa-rotate-right"></i> Có thể làm lại</span>
                        @endif
                    @endif
                    <span class="bt-grade-method {{ $gmClass }}"><i class="fa fa-magic"></i> {{ $gmLabel }}</span>
                </div>
                @if($isGradedV&&($hw->my_visible_comment??null))<div class="bt-nhanxet"><i class="fa fa-comment-o" style="color:#10b981;margin-right:4px"></i>"{{ $hw->my_visible_comment }}"</div>@endif
            </div>
            <div style="flex-shrink:0">
                <a href="{{ $hvBase }}/bai-tap/{{ $hw->id }}{{ !empty($hw->center_lhp_id_fk) ? '?class_id=' . $hw->center_lhp_id_fk : '' }}" class="bt-btn {{ $isGradedV||$isSubmittedV?'bt-btn-view':'bt-btn-submit' }}">
                    <i class="fa {{ $isGradedV||$isSubmittedV?'fa-eye':'fa-play' }}"></i>
                    {{ !empty($hw->my_can_retry) ? 'Làm lại' : ($isGradedV?'Xem kết quả':($isSubmittedV?'Xem bài':'Làm bài')) }}
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endforeach
    <div class="bt-empty" id="btFilterEmptyVod" hidden>
        <i class="fa fa-search"></i>
        <div class="bt-empty-title">Không tìm thấy bài tập phù hợp</div>
        <div class="bt-empty-desc">Hãy điều chỉnh điều kiện lọc hoặc đặt lại bộ lọc.</div>
    </div>
    @endif
</div>

<script>
function switchMainTab(idx, el) {
    document.querySelectorAll('.bt-main-tab').forEach(function(t){t.classList.remove('active');});
    document.querySelectorAll('.bt-panel').forEach(function(p){p.classList.remove('active');});
    el.classList.add('active');
    document.querySelectorAll('.bt-panel')[idx].classList.add('active');
}
function applyHomeworkFilters() {
    var keyword = (document.querySelector('#bt-filter-form input[name="keyword"]')?.value || '').toLowerCase().trim();
    var className = (document.querySelector('#bt-filter-class')?.value || '').toLowerCase().trim();
    var status = document.querySelector('#bt-filter-status')?.value || '';
    var type = document.querySelector('#bt-filter-type')?.value || '';

    ['b', 'v'].forEach(function(panel) {
        var scope = panel === 'b' ? '[data-bt-filter-b]' : '[data-bt-filter-v]';
        var groupAttr = panel === 'b' ? '[data-group-id^="b-"]' : '[data-group-id^="v-"]';
        document.querySelectorAll(scope).forEach(function(item) {
            var itemStatus = item.dataset.btStatus || '';
            var matches = (!keyword || (item.dataset.btTitle || '').includes(keyword))
                && (!className || (item.dataset.btClass || '') === className)
                && (!status || itemStatus === status)
                && (!type || item.dataset.btType === type);
            item.hidden = !matches;
        });

        document.querySelectorAll(groupAttr).forEach(function(group) {
            group.hidden = !Array.from(group.querySelectorAll(scope)).some(function(item) { return !item.hidden; });
        });

        var hasVisibleItem = Array.from(document.querySelectorAll(scope)).some(function(item) { return !item.hidden; });
        var emptyState = document.getElementById(panel === 'b' ? 'btFilterEmptyBlended' : 'btFilterEmptyVod');
        if (emptyState) {
            emptyState.hidden = hasVisibleItem;
        }
    });

    var urgentPanel = document.getElementById('btUrgentPanel');
    if (urgentPanel) {
        urgentPanel.querySelectorAll('.bt-urgent-item').forEach(function(item) {
            var matches = (!keyword || (item.dataset.btTitle || '').includes(keyword))
                && (!className || (item.dataset.btClass || '') === className)
                && (!status || item.dataset.btStatus === status)
                && (!type || item.dataset.btType === type);
            item.hidden = !matches;
        });
        urgentPanel.hidden = !Array.from(urgentPanel.querySelectorAll('.bt-urgent-item')).some(function(item) { return !item.hidden; });
    }
}

function resetHomeworkFilters() {
    var form = document.getElementById('bt-filter-form');
    if (!form) return;
    form.reset();
    form.querySelectorAll('select').forEach(function(select) {
        window.CenterFormSelect?.sync(select);
    });
    applyHomeworkFilters();
}
</script>
@endsection

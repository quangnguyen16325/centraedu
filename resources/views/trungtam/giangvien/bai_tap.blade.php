@extends("trungtam.center_gv_master")
@section("page_title", "Bài tập về nhà")
@section("content")
<style>
.gv-hero{background:linear-gradient(100deg,var(--primary-dark,#071026),var(--primary-color,#0D1830) 62%,var(--primary-light,#1A2E5A));border-radius:18px;padding:24px 28px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.gv-hero::after{content:'';position:absolute;right:-30px;top:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.gv-hero h3{margin:0 0 4px;font-weight:800;font-size:20px;position:relative;z-index:1}
.gv-hero p{margin:0;opacity:.7;font-size:13px;position:relative;z-index:1}
.gv-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;margin-bottom:20px}
.gv-stat{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;text-align:center;transition:all .2s}
.gv-stat:hover{transform:translateY(-2px);box-shadow:0 6px 16px rgba(0,0,0,.06)}
.gv-stat .icon{width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:6px}
.gv-stat .num{font-size:24px;font-weight:700;line-height:1}
.gv-stat .lbl{font-size:10px;color:#64748b;margin-top:4px;text-transform:uppercase;letter-spacing:.5px}
.gv-toolbar{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:18px 20px;margin-bottom:20px;box-shadow:0 4px 14px -4px rgba(15,23,42,.08)}
.gv-toolbar-top{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.gv-search{position:relative;flex:1 1 320px}
.gv-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px}
.gv-search input{width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 44px 0 40px;font-size:13px;color:#0f172a;background:#fff;transition:border-color .2s,box-shadow .2s,background .2s}
.gv-search input:focus{outline:none;border-color:var(--primary-color,#0D1830);box-shadow:0 0 0 3px rgba(13,24,48,.12);background:#fff}
.gv-search-clear{position:absolute;right:10px;top:50%;transform:translateY(-50%);width:26px;height:26px;border:none;border-radius:999px;background:#e2e8f0;color:#475569;display:none;align-items:center;justify-content:center;cursor:pointer;transition:background .2s,color .2s}
.gv-search-clear:hover{background:#cbd5e1;color:#0f172a}
.gv-search.has-value .gv-search-clear{display:flex}
@media(max-width:1200px){.gv-toolbar-top{grid-template-columns:1fr 1fr !important}}
@media(max-width:768px){.gv-toolbar-top{grid-template-columns:1fr !important}}
.gv-filter-meta{font-size:12px;font-weight:600;color:#64748b;white-space:nowrap}
.gv-chip-row{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
.gv-filter-chip{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:999px;border:1px solid #dbe4f0;background:#fff;color:#334155;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s}
.gv-filter-chip:hover{border-color:var(--primary-color,#0D1830);color:var(--primary-color,#0D1830);background:#f0f4f8}
.gv-filter-chip.active{background:linear-gradient(135deg,var(--primary-dark,#071026),var(--primary-color,#0D1830));color:#fff;border-color:var(--primary-color,#0D1830);box-shadow:0 6px 16px -6px rgba(13,24,48,.5)}
.gv-filter-chip .chip-count{display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:24px;padding:0 8px;border-radius:999px;background:rgba(148,163,184,.18);font-size:12px}
.gv-filter-chip.active .chip-count{background:rgba(255,255,255,.2)}
.gv-filter-summary{margin-top:12px;font-size:13px;color:#64748b}
.gv-class-card{background:#fff;border-radius:18px;border:1px solid #e2e8f0;margin-bottom:18px;overflow:hidden;box-shadow:0 4px 12px -2px rgba(0,0,0,.04);transition:box-shadow .2s}
.gv-class-card:hover{box-shadow:0 8px 20px -4px rgba(0,0,0,.08)}
.gv-class-head{padding:18px 24px;display:flex;align-items:center;gap:16px;cursor:pointer;user-select:none;transition:background .15s;border-bottom:1px solid transparent}
.gv-class-head:hover{background:#f8fafc}
.gv-class-head.open{background:#f8fafc;border-bottom-color:#e2e8f0}
.gv-class-avatar{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:#fff;flex-shrink:0;box-shadow:0 4px 8px rgba(0,0,0,.1)}
.gv-class-title{font-size:17px;font-weight:700;color:#0f172a;margin-bottom:4px}
.gv-class-meta{font-size:13px;color:#64748b;display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.gv-class-meta i{color:#94a3b8;margin-right:2px}
.gv-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600}
.gv-badge-blue{background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe}
.gv-badge-green{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0}
.gv-badge-orange{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa}
.gv-badge-navy{background:#F2F4F7;color:#0D1830;border:1px solid #cbd5e1}
.gv-badge-slate{background:#F2F4F7;color:#55708F;border:1px solid #dbe4f0}
.gv-badge-purple{background:#F2F4F7;color:#0D1830;border:1px solid #cbd5e1}
.gv-badge-red{background:#fef2f2;color:#E60012;border:1px solid #fecaca}
.gv-badge-gray{background:#f8fafc;color:#64748b;border:1px solid #e2e8f0}
.gv-chevron{margin-left:auto;font-size:13px;color:#94a3b8;transition:transform .25s;flex-shrink:0}
.gv-hw-body{display:none;padding:16px 24px 20px}
.gv-hw-body.open{display:block;animation:slideDown .2s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.gv-hw-empty{text-align:center;padding:40px 20px;color:#94a3b8}
.gv-hw-empty i{font-size:40px;display:block;margin-bottom:10px;color:#cbd5e1}
.gv-hw-empty p{margin:0;font-size:14px;font-weight:500;color:#64748b}
.gv-hw-row{display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:10px;background:#fafbff;transition:all .2s}
.gv-hw-row:last-child{margin-bottom:0}
.gv-hw-row:hover{border-color:#cbd5e1;background:#f8fafc;box-shadow:0 2px 8px rgba(13,24,48,.06)}
.gv-hw-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.gv-hw-title{font-size:15px;font-weight:700;color:#0f172a;margin-bottom:5px;line-height:1.3}
.gv-hw-info{font-size:13px;color:#64748b;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.gv-hw-info i{color:#94a3b8;margin-right:3px}
.gv-hw-right{margin-left:auto;display:flex;align-items:center;gap:8px;flex-shrink:0;flex-wrap:wrap;justify-content:flex-end}
.gv-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;white-space:nowrap}
.gv-btn-primary{background:linear-gradient(135deg,var(--primary-dark,#071026),var(--primary-color,#0D1830));color:#fff;box-shadow:0 2px 6px rgba(13,24,48,.3)}
.gv-btn-primary:hover{color:#fff;text-decoration:none;transform:translateY(-2px);box-shadow:0 5px 12px rgba(13,24,48,.35)}
.gv-btn-outline{background:#fff;color:var(--primary-color,#0D1830);border:1.5px solid #cbd5e1}
.gv-btn-outline:hover{background:#f0f4f8;text-decoration:none;color:var(--primary-dark,#071026)}
.gv-btn-danger{background:linear-gradient(135deg,#E60012,#c70010);color:#fff;box-shadow:0 2px 6px rgba(230,0,18,.35)}
.gv-btn-danger:hover{color:#fff;text-decoration:none;transform:translateY(-2px);box-shadow:0 5px 12px rgba(230,0,18,.4)}
.sub-counter{display:flex;align-items:center;gap:6px;padding:5px 12px;border-radius:10px;font-size:13px;font-weight:700;border:1px solid}
.sub-counter.has-pending{background:#fff7ed;color:#c2410c;border-color:#fed7aa}
.sub-counter.all-done{background:#f0fdf4;color:#15803d;border-color:#bbf7d0}
.sub-counter.done-navy{background:#F2F4F7;color:#0D1830;border-color:#cbd5e1}
.sub-counter.none{background:#F2F4F7;color:#55708F;border-color:#e2e8f0}
.gv-progress{height:5px;background:#e2e8f0;border-radius:99px;overflow:hidden;margin-top:6px}
.gv-progress-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#10b981,#059669);transition:width .4s ease}
.gv-no-class{background:#fff;border-radius:18px;border:2px dashed #cbd5e1;padding:70px 20px;text-align:center}
.gv-no-class i{font-size:54px;color:#94a3b8;display:block;margin-bottom:16px}
.gv-no-class p{font-size:16px;font-weight:600;color:#475569;margin:0}
.gv-filter-empty{background:#fff;border:1.5px dashed #cbd5e1;border-radius:18px;padding:44px 20px;text-align:center;color:#64748b;display:none}
.gv-filter-empty i{font-size:34px;color:#94a3b8;display:block;margin-bottom:10px}
.gv-filter-empty strong{display:block;font-size:16px;color:#334155;margin-bottom:4px}
.center-pagination-wrapper{display:none;align-items:center;justify-content:space-between;gap:16px;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:12px 18px;margin:14px 0 24px;box-shadow:0 8px 24px rgba(15,23,42,.04);width:100%;box-sizing:border-box;flex-wrap:nowrap}
.center-pagination-wrapper.is-visible{display:flex}
.center-pagination-info{font-size:13.5px;color:#64748b;font-weight:500;min-width:0}
.center-pagination{display:flex;align-items:center;gap:6px;margin:0;padding:0;list-style:none;flex-wrap:nowrap;min-width:0;max-width:100%}
.center-pagination-arrow,.center-pagination-num{min-width:38px;height:38px;padding:0 12px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;color:#334155;display:inline-flex!important;align-items:center;justify-content:center;font-weight:600;font-size:13.5px;text-decoration:none!important;transition:all .15s ease;cursor:pointer;user-select:none;box-sizing:border-box;flex-shrink:0}
.center-pagination-arrow:hover:not(:disabled),.center-pagination-num:hover:not(:disabled){border-color:var(--primary-color,#0D1830);color:var(--primary-color,#0D1830);background-color:rgba(13,24,48,.08);text-decoration:none}
.center-pagination-num.active{background:linear-gradient(135deg,var(--primary-dark,#071026),var(--primary-color,#0D1830));border-color:var(--primary-dark,#071026);color:#fff!important;box-shadow:0 4px 12px rgba(13,24,48,.25)}
.center-pagination-arrow:disabled{opacity:.45;cursor:not-allowed;border-color:#e2e8f0;color:#94a3b8;background:#fff}
.center-pagination-ellipsis{width:20px;height:38px;display:inline-flex;align-items:center;justify-content:center;color:#64748b;font-weight:700;flex:0 0 20px;flex-shrink:0}
@media(max-width:640px){.center-pagination-wrapper{flex-direction:column;align-items:center;gap:12px}.center-pagination-info{text-align:center}}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.65}}
.gv-section-label{font-size:11px;font-weight:800;letter-spacing:.8px;color:#94a3b8;text-transform:uppercase;margin:24px 0 12px;padding-left:4px;display:flex;align-items:center;gap:8px}
.gv-section-label::after{content:'';flex:1;height:1px;background:#e2e8f0}

/* View switcher tabs */
.gv-view-tabs{display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap}
.gv-tab-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:12px;border:1.5px solid #e2e8f0;background:#fff;color:#475569;font-size:13.5px;font-weight:700;cursor:pointer;transition:all .2s}
.gv-tab-btn:hover{background:#f8fafc;border-color:#cbd5e1;color:#1e293b}
.gv-tab-btn.active{background:linear-gradient(135deg,var(--primary-dark,#071026),var(--primary-color,#0D1830));color:#fff;border-color:var(--primary-color,#0D1830);box-shadow:0 4px 12px rgba(13,24,48,.3)}
.gv-tab-btn.active .gv-tab-count{background:rgba(255,255,255,.2);color:#fff}
.gv-tab-count{display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:#e2e8f0;color:#475569;font-size:11px}

/* Quản lý Kết quả thi layout (Matches Customer Image 2) */
.exam-results-container{background:transparent;margin-bottom:30px;font-family:Inter,system-ui,-apple-system,sans-serif}
.exam-results-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.exam-results-title-wrap{display:flex;align-items:center;gap:10px}
.exam-results-accent-bar{display:inline-block;width:5px;height:24px;background:#ea580c;border-radius:3px;flex-shrink:0}
.exam-results-title{margin:0;font-size:21px;font-weight:800;color:#1e293b;letter-spacing:-0.3px}
.res-toolbar-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:16px 20px 12px;margin-bottom:16px;box-shadow:0 2px 8px -2px rgba(15,23,42,.06)}
.res-toolbar-row1{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.res-search-wrap{position:relative;flex:1 1 240px;min-width:200px}
.res-search-wrap i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:13px}
.res-search-wrap input{width:100%;height:38px;border:1px solid #e2e8f0;border-radius:10px;padding:0 32px 0 34px;font-size:13px;color:#1e293b;background:#f8fafc;outline:none;transition:all .2s ease}
.res-search-wrap input:focus{background:#fff;border-color:var(--primary-color,#0D1830);box-shadow:0 0 0 3px rgba(13,24,48,.12)}
.res-clear-btn{position:absolute;right:8px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#94a3b8;cursor:pointer;padding:2px 6px}
.res-status-wrap{display:flex;align-items:center;gap:8px}
.res-status-label{font-size:13px;font-weight:600;color:#64748b;white-space:nowrap}
.res-status-icons{display:inline-flex;align-items:center;gap:4px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:3px 6px}
.res-status-icon-btn{background:transparent;border:none;font-size:15px;padding:4px 6px;border-radius:6px;cursor:pointer;transition:all .15s;line-height:1}
.res-status-icon-btn:hover{background:#e2e8f0;transform:scale(1.1)}
.res-status-icon-btn.active{background:#e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.08)}
.res-sort-wrap{display:flex;align-items:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:0 10px;height:38px}
.res-sort-wrap select{border:none;background:transparent;font-size:13px;font-weight:600;color:#334155;outline:none;cursor:pointer}
.res-adv-btn{display:inline-flex;align-items:center;gap:6px;height:38px;padding:0 14px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;color:#0284c7;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s}
.res-adv-btn:hover{background:#f0f9ff;border-color:#7dd3fc}
.res-toolbar-row2{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9}
.res-filter-pill-item{display:flex;align-items:center;gap:8px;font-size:13px;color:#475569}
.res-pill-select{height:34px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:12.5px;font-weight:600;color:#1e293b;background:#fff;outline:none;cursor:pointer}
.res-count-bar{font-size:12.5px;color:#94a3b8;font-weight:500;margin-top:10px;padding-top:8px;border-top:1px solid #f1f5f9}
.res-count-bar strong{color:#1e293b;font-weight:700}
.exam-results-list{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;box-shadow:0 2px 8px -2px rgba(15,23,42,.05)}
.exam-result-row{display:grid;grid-template-columns:2.2fr 1fr 2fr 1.6fr;gap:20px;align-items:center;padding:18px 24px;border-bottom:1px solid #f1f5f9;transition:background .15s ease}
.exam-result-row:last-child{border-bottom:none}
.exam-result-row:hover{background:#fbfcfe}
.res-col-exam .res-exam-title{font-size:15px;font-weight:800;color:#0f172a;text-decoration:none;display:block;margin-bottom:5px;line-height:1.35;transition:color .15s}
.res-col-exam .res-exam-title:hover{color:var(--primary-color,#0D1830)}
.res-class-badge{font-size:12px;color:#64748b;font-weight:600;margin-bottom:4px;display:flex;align-items:center;gap:6px}
.res-class-badge i{color:#94a3b8}
.res-time{font-size:11.5px;color:#94a3b8;display:flex;align-items:center;gap:5px}
.res-col-meta{font-size:12.5px;color:#64748b;line-height:1.8}
.res-meta-line{display:flex;align-items:center;gap:6px}
.res-meta-line i{color:#94a3b8;width:14px;text-align:center}
.res-col-student .res-student-header{font-size:14px;color:#1e293b;margin-bottom:4px}
.res-col-student .res-student-header strong{color:#0f172a;font-weight:800;margin-right:4px}
.res-student-email{font-size:12px;color:#64748b;display:flex;align-items:center;gap:6px;margin-bottom:2px}
.res-student-dept{font-size:11.5px;color:#94a3b8;display:flex;align-items:center;gap:6px}
.res-col-score{display:flex;flex-direction:column;align-items:flex-end}
.res-score-row{display:flex;align-items:center;gap:8px;margin-bottom:6px}
.res-check-icon{font-size:18px}
.res-score-val{font-size:15px;font-weight:800;color:#0f172a;font-family:monospace}
.res-progress-wrap{width:140px;height:10px;background:#e2e8f0;border-radius:999px;overflow:hidden}
.res-progress-bar{height:100%;border-radius:999px;transition:width .4s ease}
.res-view-link{font-size:12px;font-weight:600;color:#0284c7;text-decoration:none;transition:color .15s}
.res-view-link:hover{color:#0369a1;text-decoration:underline}
.res-empty-box{text-align:center;padding:60px 20px;color:#94a3b8}
.res-empty-box i{font-size:40px;display:block;margin-bottom:12px;color:#cbd5e1}
.res-empty-box p{font-size:14px;font-weight:600;color:#64748b;margin:0}

@media(max-width:992px){
    .exam-result-row{grid-template-columns:1fr;gap:12px}
    .res-col-score{align-items:flex-start}
}
@media(max-width:640px){.gv-hw-right{width:100%;margin-top:10px}.gv-toolbar{padding:16px}.gv-toolbar-top{align-items:stretch}.gv-filter-meta{width:100%}.gv-filter-chip{width:100%;justify-content:space-between}}
</style>

@php
    $totalClasses    = $classes->count();
    $totalHomeworks  = $classes->sum(fn($c) => $c->homeworks->count());
    $totalPending    = $classes->sum(fn($c) => $c->homeworks->sum(fn($hw) => $hw->submission_count ?? 0));
    $totalUngraded   = $totalUngraded ?? $classes->sum(fn($c) => $c->ungraded_total ?? 0);
    $classesWithUngraded = $classes->filter(fn($c) => ($c->ungraded_total ?? 0) > 0)->count();
    $classesWithSubmissions = $classes->filter(fn($c) => $c->homeworks->sum(fn($hw) => $hw->submission_count ?? 0) > 0)->count();
    $classesWithoutHomework = $classes->filter(fn($c) => $c->homeworks->isEmpty())->count();
    $clColors = [
        ['#0D1830','#1A2E5A'], ['#55708F','#6c8ba8'], ['#0284c7','#38bdf8'],
        ['#0f766e','#14b8a6'], ['#d97706','#f59e0b'], ['#E60012','#f87171'],
        ['#1e293b','#475569'], ['#0891b2','#06b6d4'],
    ];
    $examResults = $examResults ?? collect();
    $students = $students ?? collect();
    $programOptions = ($programs ?? collect())->map(fn($p) => [
        'value' => (string)$p->id,
        'label' => $p->ten,
    ])->all();
    $classOptions = $classes->map(fn($c) => [
        'value' => (string)$c->id,
        'label' => $c->ten_lop,
        'attributes' => ['data-program-id' => (string)($c->program_id ?? '')],
    ])->all();
    $studentOptions = $students->map(fn($s) => [
        'value' => (string)$s->masv,
        'label' => $s->masv . ' - ' . trim(($s->hodem ?? '') . ' ' . ($s->ten ?? '')),
    ])->all();
    $resClassOptions = $classes->map(fn($c) => [
        'value' => (string)$c->id,
        'label' => ($c->ma_lop ?? ('LHP'.$c->id)) . ' - ' . $c->ten_lop,
    ])->all();
@endphp

<x-center.page-header
    title="Bài tập & Kết quả thi/kiểm tra"
    description="Danh sách các lớp bạn đang phụ trách, bài tập về nhà và kết quả thi/kiểm tra JLPT của học viên."
    icon="fa-tasks"
>
    <x-slot name="actions">
        <a href="{{ route('center.gv.lophoc') }}" class="center-page-header-btn">
            <i class="fa fa-users"></i><span>Lớp học của tôi</span>
        </a>
    </x-slot>
</x-center.page-header>

<div class="gv-stats">
    <div class="gv-stat">
        <div class="icon" style="background:#F2F4F7"><i class="fa fa-users" style="color:var(--primary-color,#0D1830)"></i></div>
        <div class="num" style="color:var(--primary-color,#0D1830)">{{ $totalClasses }}</div>
        <div class="lbl">Lớp học</div>
    </div>
    <div class="gv-stat">
        <div class="icon" style="background:#dbeafe"><i class="fa fa-tasks" style="color:#2563eb"></i></div>
        <div class="num" style="color:#2563eb">{{ $totalHomeworks }}</div>
        <div class="lbl">Bài tập</div>
    </div>
    <div class="gv-stat">
        <div class="icon" style="background:#fef3c7"><i class="fa fa-upload" style="color:#d97706"></i></div>
        <div class="num" style="color:#d97706">{{ $totalPending }}</div>
        <div class="lbl">Bài đã nộp</div>
    </div>
    <div class="gv-stat">
        <div class="icon" style="background:#fee2e2"><i class="fa fa-exclamation" style="color:#dc2626"></i></div>
        <div class="num" style="color:#dc2626">{{ $totalUngraded }}</div>
        <div class="lbl">Chưa chấm</div>
    </div>
</div>

<div class="gv-view-tabs">
    <button type="button" class="gv-tab-btn active" id="tabClassesBtn" onclick="switchMainView('classes')">
        <i class="fa fa-folder-open-o"></i> Danh sách lớp &amp; bài tập
    </button>
    <button type="button" class="gv-tab-btn" id="tabResultsBtn" onclick="switchMainView('results')">
        <i class="fa fa-bar-chart"></i> Quản lý Kết quả thi
        <span class="gv-tab-count" id="tabResultsBadge">{{ count($examResults) }}</span>
    </button>
</div>

<div id="viewClassesSection">
@if($totalUngraded > 0)
<div style="background:linear-gradient(135deg,#fef2f2,#fff5f5);border:1.5px solid #fca5a5;border-radius:14px;padding:16px 22px;margin-bottom:20px;display:flex;align-items:center;gap:14px">
    <div style="width:42px;height:42px;background:#ef4444;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 8px rgba(239,68,68,.3)">
        <i class="fa fa-exclamation-triangle" style="color:#fff;font-size:18px"></i>
    </div>
    <div style="flex:1">
        <div style="font-size:15px;font-weight:700;color:#991b1b;margin-bottom:3px">
            Có <strong>{{ $totalUngraded }}</strong> bài nộp chưa được chấm!
        </div>
        <div style="font-size:13px;color:#b91c1c">
            Học viên đang chờ được phản hồi. Vui lòng chấm bài sớm cho các em.
        </div>
    </div>
    <div style="font-size:28px;font-weight:800;color:#ef4444;min-width:60px;text-align:center">{{ $totalUngraded }}</div>
</div>
@endif

@if($classes->isEmpty())
    <div class="gv-no-class">
        <i class="fa fa-chalkboard-teacher"></i>
        <p>Bạn chưa được phân công lớp học nào</p>
        <span style="font-size:14px;color:#94a3b8;display:block;margin-top:6px">Vui lòng liên hệ quản trị viên để được phân công lớp.</span>
    </div>
@else
    <div class="gv-toolbar">
        <div class="gv-toolbar-top" style="display:grid;grid-template-columns:1.3fr 1fr 1fr 1fr;gap:12px;align-items:center">
            <label class="gv-search" id="gvClassSearchBox" style="margin:0">
                <i class="fa fa-search"></i>
                <input
                    type="text"
                    id="gvClassSearch"
                    placeholder="Tìm theo tên bài tập hoặc từ khóa..."
                    autocomplete="off"
                >
                <button type="button" class="gv-search-clear" id="gvClassSearchClear" aria-label="Xóa tìm kiếm">
                    <i class="fa fa-times"></i>
                </button>
            </label>

            <div>
                <x-center.form-select
                    id="gvFilterProgram"
                    name="program_id"
                    :options="$programOptions"
                    placeholder="-- Tất cả chương trình --"
                    :show-placeholder="true"
                />
            </div>

            <div>
                <x-center.form-select
                    id="gvFilterClass"
                    name="class_id"
                    :options="$classOptions"
                    placeholder="-- Tất cả lớp học --"
                    :show-placeholder="true"
                />
            </div>

            <div>
                <x-center.form-select
                    id="gvFilterStudent"
                    name="student_code"
                    :options="$studentOptions"
                    placeholder="-- Tất cả học viên --"
                    :show-placeholder="true"
                />
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;flex-wrap:wrap;gap:10px">
            <div class="gv-chip-row" id="gvFilterChips" style="margin-top:0">
                <button type="button" class="gv-filter-chip active" data-filter="all">
                    <i class="fa fa-th-large"></i> Tất cả
                    <span class="chip-count">{{ $totalClasses }}</span>
                </button>
                <button type="button" class="gv-filter-chip" data-filter="needs-grading">
                    <i class="fa fa-exclamation-circle"></i> Cần chấm ngay
                    <span class="chip-count">{{ $classesWithUngraded }}</span>
                </button>
                <button type="button" class="gv-filter-chip" data-filter="jlpt-auto">
                    <i class="fa fa-graduation-cap"></i> Kết quả JLPT
                    <span class="chip-count">{{ $classes->filter(fn($c) => $c->homeworks->contains(fn($hw) => !empty($hw->is_jlpt)))->count() }}</span>
                </button>
                <button type="button" class="gv-filter-chip" data-filter="has-submissions">
                    <i class="fa fa-inbox"></i> Có bài nộp
                    <span class="chip-count">{{ $classesWithSubmissions }}</span>
                </button>
                <button type="button" class="gv-filter-chip" data-filter="no-homework">
                    <i class="fa fa-folder-open-o"></i> Chưa có bài tập
                    <span class="chip-count">{{ $classesWithoutHomework }}</span>
                </button>
            </div>

            <div class="gv-filter-meta" id="gvFilterMeta">
                Hiển thị {{ $totalClasses }} / {{ $totalClasses }} lớp
            </div>
        </div>

        <div class="gv-filter-summary" id="gvFilterSummary">
            Lọc theo chương trình, tên lớp hoặc tên bài tập để xem và quản lý bài làm học viên.
        </div>
    </div>

    <div class="gv-filter-empty" id="gvFilterEmpty">
        <i class="fa fa-search"></i>
        <strong>Không tìm thấy lớp phù hợp</strong>
        <span>Thử đổi từ khóa hoặc chọn bộ lọc khác.</span>
    </div>

    @foreach($classes as $ci => $c)
    @php
        $cc             = $clColors[$ci % count($clColors)];
        $hwCount        = $c->homeworks->count();
        $submittedCount = $c->homeworks->sum(fn($hw) => $hw->submission_count ?? 0);
        $ungradedTotal  = $c->ungraded_total ?? 0;
        $letter         = mb_strtoupper(mb_substr($c->ten_lop ?? 'L', 0, 1));
        $hasAlert       = $ungradedTotal > 0;
        $searchTerms    = trim(mb_strtolower(($c->ten_lop ?? '') . ' ' . $c->homeworks->pluck('tieu_de')->implode(' ')));
    @endphp

    <div
        class="gv-class-card"
        data-class-card
        data-class-id="{{ $c->id }}"
        data-program-id="{{ $c->program_id ?? '' }}"
        data-student-masvs="{{ implode(',', $c->student_masvs ?? []) }}"
        data-search="{{ e($searchTerms) }}"
        data-has-ungraded="{{ $hasAlert ? '1' : '0' }}"
        data-has-jlpt="{{ $c->homeworks->contains(fn($hw) => !empty($hw->is_jlpt)) ? '1' : '0' }}"
        data-has-submissions="{{ $submittedCount > 0 ? '1' : '0' }}"
        data-has-homework="{{ $hwCount > 0 ? '1' : '0' }}"
        data-default-open="{{ $hasAlert ? '1' : '0' }}"
        style="{{ $hasAlert ? 'border-color:#fca5a5;box-shadow:0 4px 14px rgba(239,68,68,.1)' : '' }}"
    >
        <div class="gv-class-head" onclick="toggleCard('class-{{ $c->id }}')" id="head-class-{{ $c->id }}"
             style="{{ $hasAlert ? 'background:linear-gradient(135deg,#fff5f5,#fef2f2)' : '' }}">
            <div class="gv-class-avatar" style="background:linear-gradient(135deg,{{ $hasAlert ? '#ef4444,#dc2626' : $cc[0].','.$cc[1] }})">{{ $letter }}</div>
            <div style="flex:1;min-width:0">
                <div class="gv-class-title" style="{{ $hasAlert ? 'color:#991b1b' : '' }}">{{ $c->ten_lop }}</div>
                <div class="gv-class-meta">
                    <span><i class="fa fa-users"></i> {{ $c->student_count }} học viên</span>

                    @if($hwCount > 0)
                        <span class="gv-badge gv-badge-blue"><i class="fa fa-file-text-o"></i> {{ $hwCount }} bài tập</span>
                    @else
                        <span class="gv-badge gv-badge-gray"><i class="fa fa-file-text-o"></i> Chưa có bài tập</span>
                    @endif

                    @if($ungradedTotal > 0)
                        <span class="gv-badge gv-badge-red" style="animation:pulse 1.5s infinite">
                            <i class="fa fa-exclamation-circle"></i> {{ $ungradedTotal }} chưa chấm
                        </span>
                    @elseif($submittedCount > 0)
                        <span class="gv-badge gv-badge-green"><i class="fa fa-check-circle"></i> Đã chấm xong</span>
                    @endif

                </div>
            </div>

            @if($hasAlert)
                <div style="background:#ef4444;color:#fff;border-radius:20px;padding:4px 12px;font-size:12px;font-weight:700;margin-right:8px;white-space:nowrap">
                    ⚠️ {{ $ungradedTotal }} chưa chấm
                </div>
            @endif

            <i class="fa fa-chevron-down gv-chevron" id="chev-class-{{ $c->id }}" style="{{ $hasAlert ? 'color:#ef4444' : '' }}"></i>
        </div>

        <div class="gv-hw-body" id="body-class-{{ $c->id }}">

            @if($c->homeworks->isEmpty())
                <div class="gv-hw-empty">
                    <i class="fa fa-folder-open-o"></i>
                    <p>Lớp này chưa có bài tập nào</p>
                </div>
            @else

                @foreach($c->homeworks as $hw)
                    @php
                        $subCount     = $hw->submission_count ?? 0;
                        $ungradedHw   = $hw->ungraded_count ?? 0;
                        $isOverdue    = $hw->han_nop && \Carbon\Carbon::parse($hw->han_nop)->isPast();
                        $hwHasAlert   = $ungradedHw > 0;
                    @endphp

                <div class="gv-hw-row"
                     data-hw-title="{{ e(mb_strtolower($hw->tieu_de ?? $hw->ten ?? '')) }}"
                     data-hw-jlpt="{{ !empty($hw->is_jlpt) ? '1' : '0' }}"
                     style="{{ $hwHasAlert ? 'border-color:#fca5a5;background:#fff5f5' : '' }}">
                    <div class="gv-hw-icon" style="{{ $hwHasAlert ? 'background:#fef2f2;color:#E60012' : (!empty($hw->is_jlpt) ? 'background:#F2F4F7;color:#0D1830;border:1px solid #dbe4f0' : ($subCount > 0 ? 'background:#F2F4F7;color:#0D1830;border:1px solid #dbe4f0' : 'background:#F2F4F7;color:#55708F')) }}">
                        <i class="fa {{ $hwHasAlert ? 'fa-exclamation-circle' : (!empty($hw->is_jlpt) ? 'fa-graduation-cap' : ($subCount > 0 ? 'fa-inbox' : 'fa-file-text-o')) }}"></i>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="gv-hw-title" style="{{ $hwHasAlert ? 'color:#991b1b' : '' }}">{{ $hw->tieu_de ?? $hw->ten ?? 'Bài tập' }}</div>
                        <div class="gv-hw-info">
                            @if($hw->han_nop)
                                <span style="{{ $isOverdue ? 'color:#E60012;font-weight:600' : '' }}">
                                    <i class="fa fa-clock-o"></i>
                                    Hạn: {{ \Carbon\Carbon::parse($hw->han_nop)->format('d/m/Y H:i') }}
                                    @if($isOverdue)<span style="font-size:11px;background:#fef2f2;color:#E60012;padding:2px 6px;border-radius:6px;margin-left:3px">Đã quá hạn</span>@endif
                                </span>
                            @endif

                            @if(!empty($hw->is_jlpt))
                                <span class="gv-badge gv-badge-navy" style="font-size:11px"><i class="fa fa-graduation-cap" style="color:#55708F"></i> Kết quả thi &amp; KT JLPT</span>
                            @endif

                            @if($hw->is_program_level ?? false)
                                <span class="gv-badge gv-badge-slate" style="font-size:11px"><i class="fa fa-sitemap" style="color:#55708F"></i> Theo chương trình</span>
                            @endif

                        </div>
                    </div>
                    <div class="gv-hw-right">

                        @if(!empty($hw->is_jlpt))
                            @if($subCount > 0)
                                <div class="sub-counter done-navy">
                                    <i class="fa fa-check-circle" style="color:#55708F"></i> {{ $subCount }} đã có kết quả
                                </div>
                            @else
                                <div class="sub-counter none">
                                    <i class="fa fa-inbox"></i> 0 bài nộp
                                </div>
                            @endif

                            <a href="{{ route('center.gv.homework.submissions', ['id' => $hw->id, 'class_id' => $c->id]) }}" class="gv-btn gv-btn-primary">
                                <i class="fa fa-eye"></i> Xem kết quả
                            </a>
                        @else
                            @if($hwHasAlert)
                                <div class="sub-counter has-pending" style="background:#fef2f2;color:#E60012;border-color:#fca5a5">
                                    <i class="fa fa-exclamation-circle"></i> {{ $ungradedHw }} chưa chấm
                                </div>
                            @elseif($subCount > 0)
                                <div class="sub-counter all-done">
                                    <i class="fa fa-check-circle"></i> {{ $subCount }} đã chấm
                                </div>
                            @else
                                <div class="sub-counter none">
                                    <i class="fa fa-inbox"></i> 0 bài nộp
                                </div>
                            @endif

                            <a href="{{ route('center.gv.homework.submissions', ['id' => $hw->id, 'class_id' => $c->id]) }}" class="gv-btn {{ $hwHasAlert ? 'gv-btn-danger' : 'gv-btn-primary' }}">
                                <i class="fa fa-check-square-o"></i> Chấm bài
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
    @endforeach

    <div class="center-pagination-wrapper gv-pagination" id="gvPagination" aria-label="Phân trang danh sách lớp">
        <div class="center-pagination-info" id="gvPageInfo"></div>
        <ul class="center-pagination">
            <li>
                <button type="button" class="center-pagination-arrow" id="gvPagePrev" aria-label="Trang trước">
                    <i class="fa fa-angle-left"></i>
                </button>
            </li>
            <li id="gvPageNumbers" style="display:inline-flex;align-items:center;gap:6px"></li>
            <li>
                <button type="button" class="center-pagination-arrow" id="gvPageNext" aria-label="Trang sau">
                    <i class="fa fa-angle-right"></i>
                </button>
            </li>
        </ul>
    </div>
@endif
</div>

<!-- Quản lý Kết quả thi Section (Image 2 Match) -->
<div id="viewResultsSection" style="display:none">
    <div class="exam-results-container">
        <!-- Header with Orange Bar -->
        <div class="exam-results-header">
            <div class="exam-results-title-wrap">
                <span class="exam-results-accent-bar"></span>
                <h2 class="exam-results-title">Quản lý Kết quả thi</h2>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="res-toolbar-card">
            <div class="res-toolbar-row1">
                <!-- Search Box -->
                <div class="res-search-wrap">
                    <i class="fa fa-search"></i>
                    <input type="text" id="resSearchInput" placeholder="Tìm kiếm ...">
                    <button type="button" id="resSearchClear" class="res-clear-btn" style="display:none"><i class="fa fa-times"></i></button>
                </div>

                <!-- Status Filter Icons -->
                <div class="res-status-wrap">
                    <span class="res-status-label">Trạng thái:</span>
                    <div class="res-status-icons">
                        <button type="button" class="res-status-icon-btn active" data-res-status="all" title="Tất cả trạng thái">
                            <i class="fa fa-circle" style="color:#94a3b8"></i>
                        </button>
                        <button type="button" class="res-status-icon-btn" data-res-status="pending" title="Chờ chấm / Đang làm">
                            <i class="fa fa-clock-o" style="color:#eab308"></i>
                        </button>
                        <button type="button" class="res-status-icon-btn" data-res-status="passed" title="Đạt">
                            <i class="fa fa-check-circle" style="color:#22c55e"></i>
                        </button>
                        <button type="button" class="res-status-icon-btn" data-res-status="failed" title="Chưa đạt">
                            <i class="fa fa-times-circle" style="color:#ef4444"></i>
                        </button>
                        <button type="button" class="res-status-icon-btn" data-res-status="need_grade" title="Cần chấm">
                            <i class="fa fa-pencil" style="color:#55708F"></i>
                        </button>
                    </div>
                </div>

                <!-- Sort Dropdown -->
                <div class="res-sort-wrap">
                    <i class="fa fa-bars" style="color:#64748b;margin-right:6px"></i>
                    <select id="resSortSelect">
                        <option value="newest">Sắp xếp theo mới nhất</option>
                        <option value="oldest">Sắp xếp theo cũ nhất</option>
                        <option value="score_desc">Điểm từ cao đến thấp</option>
                        <option value="score_asc">Điểm từ thấp đến cao</option>
                    </select>
                </div>

                <!-- Advanced Filter Toggle -->
                <button type="button" class="res-adv-btn" id="resAdvBtn" onclick="toggleResAdvFilter()">
                    <i class="fa fa-filter" style="color:#0ea5e9"></i> Lọc nâng cao
                </button>
            </div>

            <!-- Toolbar Row 2: Secondary / Advanced filters -->
            <div class="res-toolbar-row2" id="resAdvRow">
                <div class="res-filter-pill-item" style="flex:1 1 240px">
                    <i class="fa fa-book" style="color:#64748b"></i>
                    <div style="flex:1">
                        <x-center.form-select
                            id="resClassFilter"
                            name="res_class_id"
                            :options="$resClassOptions"
                            placeholder="Lớp học: Tất cả +"
                            :show-placeholder="true"
                        />
                    </div>
                </div>

                <div class="res-filter-pill-item" style="flex:1 1 220px">
                    <i class="fa fa-graduation-cap" style="color:#64748b"></i>
                    <div style="flex:1">
                        <x-center.form-select
                            id="resProgramFilter"
                            name="res_program_id"
                            :options="$programOptions"
                            placeholder="Tất cả chương trình"
                            :show-placeholder="true"
                        />
                    </div>
                </div>

                <div class="res-filter-pill-item" style="flex:1 1 240px">
                    <i class="fa fa-user" style="color:#64748b"></i>
                    <div style="flex:1">
                        <x-center.form-select
                            id="resStudentFilter"
                            name="res_student_code"
                            :options="$studentOptions"
                            placeholder="Tất cả học viên"
                            :show-placeholder="true"
                        />
                    </div>
                </div>
            </div>

            <!-- Total count bar -->
            <div class="res-count-bar">
                Tổng số <strong id="resDisplayCount">{{ count($examResults) }}</strong> bản ghi
            </div>
        </div>

        <!-- Result List Cards -->
        <div class="exam-results-list" id="resItemsContainer">
            @forelse($examResults as $r)
                <div class="exam-result-row"
                     data-res-row
                     data-id="{{ $r->id }}"
                     data-status="{{ $r->status }}"
                     data-is-jlpt="{{ $r->is_jlpt ? '1' : '0' }}"
                     data-class-id="{{ $r->class_id }}"
                     data-program-id="{{ $r->program_id ?? '' }}"
                     data-student-code="{{ $r->student_code }}"
                     data-score="{{ (float)($r->score ?? 0) }}"
                     data-timestamp="{{ strtotime($r->submitted_at) }}"
                     data-search="{{ mb_strtolower(trim($r->exam_title . ' ' . $r->student_code . ' ' . $r->student_name . ' ' . $r->student_email . ' ' . $r->class_code . ' ' . $r->class_name)) }}"
                >
                    <!-- Col 1: Exam & Class Info -->
                    <div class="res-col res-col-exam">
                        <a href="{{ $r->detail_url }}" class="res-exam-title" title="{{ $r->exam_title }}">{{ $r->exam_title }}</a>
                        <div class="res-class-badge">
                            <i class="fa fa-id-card-o"></i> <strong>{{ $r->class_code }}</strong>
                            @if(!empty($r->class_name))
                                <span class="res-class-name">- {{ $r->class_name }}</span>
                            @endif
                        </div>
                        <div class="res-time">
                            <i class="fa fa-clock-o"></i> Thời gian thi: {{ date('Y-m-d H:i:s', strtotime($r->submitted_at)) }}
                        </div>
                    </div>

                    <!-- Col 2: Meta stats -->
                    <div class="res-col res-col-meta">
                        <div class="res-meta-line"><i class="fa fa-question-circle-o"></i> <span>{{ $r->question_count }}câu</span></div>
                        <div class="res-meta-line"><i class="fa fa-clock-o"></i> <span>{{ $r->duration }}</span></div>
                        <div class="res-meta-line"><i class="fa fa-repeat"></i> <span>Lần thi: {{ $r->attempt_no }}</span></div>
                    </div>

                    <!-- Col 3: Student info -->
                    <div class="res-col res-col-student">
                        <div class="res-student-header">
                            <strong>{{ $r->student_code }}</strong> {{ $r->student_name }}
                        </div>
                        <div class="res-student-email">
                            <i class="fa fa-envelope-o"></i> <span>{{ $r->student_email }}</span>
                        </div>
                        <div class="res-student-dept">
                            <i class="fa fa-users"></i> <span>{{ $r->student_dept }}</span>
                        </div>
                    </div>

                    <!-- Col 4: Score & Progress -->
                    <div class="res-col res-col-score">
                        <div class="res-score-row">
                            <i class="fa fa-check-square res-check-icon" style="color:{{ $r->passed ? '#10b981' : '#cbd5e1' }}"></i>
                            <span class="res-score-val">{{ $r->score_display }}</span>
                        </div>
                        <div class="res-progress-wrap">
                            <div class="res-progress-bar" style="width:{{ max(4, $r->score_percent) }}%;background:{{ $r->passed ? '#10b981' : ($r->score_percent > 0 ? '#10b981' : '#cbd5e1') }}"></div>
                        </div>
                        <div style="margin-top:6px;text-align:right">
                            <a href="{{ $r->detail_url }}" class="res-view-link">Xem chi tiết <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="res-empty-box">
                    <i class="fa fa-folder-open-o"></i>
                    <p>Chưa có dữ liệu kết quả thi nào</p>
                </div>
            @endforelse
        </div>
        <div id="resNoMatchesBox" class="res-empty-box" style="display:none">
            <i class="fa fa-search"></i>
            <p>Không tìm thấy kết quả thi phù hợp với bộ lọc</p>
        </div>
        <div class="center-pagination-wrapper" id="resPagination" aria-label="Phân trang kết quả thi">
            <div class="center-pagination-info" id="resPageInfo"></div>
            <ul class="center-pagination">
                <li>
                    <button type="button" class="center-pagination-arrow" id="resPagePrev" aria-label="Trang trước">
                        <i class="fa fa-angle-left"></i>
                    </button>
                </li>
                <li id="resPageNumbers" style="display:inline-flex;align-items:center;gap:6px"></li>
                <li>
                    <button type="button" class="center-pagination-arrow" id="resPageNext" aria-label="Trang sau">
                        <i class="fa fa-angle-right"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
window.switchMainView = function(view) {
    const classesSec = document.getElementById('viewClassesSection');
    const resultsSec = document.getElementById('viewResultsSection');
    const tabClassesBtn = document.getElementById('tabClassesBtn');
    const tabResultsBtn = document.getElementById('tabResultsBtn');

    if (view === 'results') {
        if (classesSec) classesSec.style.display = 'none';
        if (resultsSec) resultsSec.style.display = 'block';
        if (tabClassesBtn) tabClassesBtn.classList.remove('active');
        if (tabResultsBtn) tabResultsBtn.classList.add('active');
        if (typeof window.filterExamResults === 'function') {
            window.filterExamResults();
        }
    } else {
        if (classesSec) classesSec.style.display = 'block';
        if (resultsSec) resultsSec.style.display = 'none';
        if (tabClassesBtn) tabClassesBtn.classList.add('active');
        if (tabResultsBtn) tabResultsBtn.classList.remove('active');
    }
};

window.toggleResAdvFilter = function() {
    const row = document.getElementById('resAdvRow');
    if (!row) return;
    row.style.display = (row.style.display === 'none' || getComputedStyle(row).display === 'none') ? 'flex' : 'none';
};

function toggleCard(id) {
    const body  = document.getElementById('body-' + id);
    const head  = document.getElementById('head-' + id);
    const chev  = document.getElementById('chev-' + id);
    const open  = body.classList.contains('open');

    body.classList.toggle('open', !open);
    head.classList.toggle('open', !open);
    chev.style.transform = open ? 'rotate(0deg)' : 'rotate(180deg)';
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[id^="body-class-"]').forEach(function (body) {
        const hasUngraded = body.querySelector('.fa-exclamation-circle');

        if (hasUngraded) {
            const id = body.id.replace('body-', '');
            toggleCard(id);
        }
    });

    const searchInput = document.getElementById('gvClassSearch');
    const searchClear = document.getElementById('gvClassSearchClear');
    const searchBox = document.getElementById('gvClassSearchBox');
    const filterMeta = document.getElementById('gvFilterMeta');
    const filterSummary = document.getElementById('gvFilterSummary');
    const emptyState = document.getElementById('gvFilterEmpty');
    const pagination = document.getElementById('gvPagination');
    const pageNumbers = document.getElementById('gvPageNumbers');
    const pageInfo = document.getElementById('gvPageInfo');
    const pagePrev = document.getElementById('gvPagePrev');
    const pageNext = document.getElementById('gvPageNext');
    const chips = Array.from(document.querySelectorAll('.gv-filter-chip'));
    const cards = Array.from(document.querySelectorAll('[data-class-card]'));
    const totalCards = cards.length;
    const pageSize = 10;
    const filterProgram = document.getElementById('gvFilterProgram');
    const filterClass = document.getElementById('gvFilterClass');
    const filterStudent = document.getElementById('gvFilterStudent');
    let activeFilter = 'all';
    let currentPage = 1;
    let matchedCards = [];

    function normalizeKeyword(value) {
        return (value || '').toLowerCase().trim();
    }

    function matchesFilter(card, filter) {
        if (filter === 'needs-grading') {
            return card.dataset.hasUngraded === '1';
        }

        if (filter === 'jlpt-auto') {
            return card.dataset.hasJlpt === '1';
        }

        if (filter === 'has-submissions') {
            return card.dataset.hasSubmissions === '1';
        }

        if (filter === 'no-homework') {
            return card.dataset.hasHomework === '0';
        }

        return true;
    }

    function expandCard(card, shouldOpen) {
        const body = card.querySelector('.gv-hw-body');
        const head = card.querySelector('.gv-class-head');
        const chev = card.querySelector('.gv-chevron');

        if (!body || !head || !chev) {
            return;
        }

        body.classList.toggle('open', shouldOpen);
        head.classList.toggle('open', shouldOpen);
        chev.style.transform = shouldOpen ? 'rotate(180deg)' : 'rotate(0deg)';
    }

    function updateSummary(visibleCount, keyword) {
        const totalPages = Math.max(1, Math.ceil(matchedCards.length / pageSize));
        const pageLabel = matchedCards.length > pageSize
            ? ' · Trang ' + currentPage + '/' + totalPages
            : '';

        if (filterMeta) {
            filterMeta.textContent = 'Hiển thị ' + visibleCount + ' / ' + matchedCards.length + ' lớp khớp' + pageLabel
                + ' (tổng ' + totalCards + ')';
        }

        if (!filterSummary) {
            return;
        }

        if (matchedCards.length === 0) {
            filterSummary.textContent = 'Không có lớp nào khớp với điều kiện hiện tại.';
            return;
        }

        if (keyword !== '' || (filterProgram && filterProgram.value) || (filterClass && filterClass.value) || (filterStudent && filterStudent.value)) {
            filterSummary.textContent = 'Tìm thấy ' + visibleCount + ' lớp học phù hợp với bộ lọc.';
            return;
        }

        if (activeFilter === 'needs-grading') {
            filterSummary.textContent = 'Các lớp có bài nộp chưa chấm được ưu tiên hiển thị.';
            return;
        }

        if (activeFilter === 'jlpt-auto') {
            filterSummary.textContent = 'Đang hiển thị các lớp có bài thi & kiểm tra JLPT đã được tự động chấm.';
            return;
        }

        if (activeFilter === 'has-submissions') {
            filterSummary.textContent = 'Đang hiển thị các lớp đã có học viên nộp bài.';
            return;
        }

        if (activeFilter === 'no-homework') {
            filterSummary.textContent = 'Đang hiển thị các lớp chưa được giao bài tập.';
            return;
        }

        filterSummary.textContent = 'Lọc theo chương trình, tên lớp hoặc tên bài tập để xem và quản lý bài làm học viên.';
    }

    function renderPagination() {
        if (!pagination || !pageNumbers) {
            return;
        }

        const totalMatched = matchedCards.length;
        const totalPages = Math.ceil(totalMatched / pageSize);

        if (totalMatched <= pageSize) {
            pagination.classList.remove('is-visible');
            pagination.style.display = 'none';
            pageNumbers.innerHTML = '';

            return;
        }

        pagination.classList.add('is-visible');
        pagination.style.display = 'flex';
        pageNumbers.innerHTML = '';

        let startPage = 1;
        let endPage = totalPages;

        if (totalPages > 7) {
            if (currentPage <= 4) {
                startPage = 1;
                endPage = 5;
            } else if (currentPage >= totalPages - 3) {
                startPage = totalPages - 4;
                endPage = totalPages;
            } else {
                startPage = currentPage - 1;
                endPage = currentPage + 1;
            }
        }

        const createPageBtn = (p) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'center-pagination-num' + (p === currentPage ? ' active' : '');
            btn.textContent = String(p);
            btn.addEventListener('click', function () {
                currentPage = p;
                renderPage();
            });
            return btn;
        };

        const createEllipsis = () => {
            const span = document.createElement('span');
            span.className = 'center-pagination-ellipsis';
            span.textContent = '...';
            return span;
        };

        if (totalPages > 7 && startPage > 1) {
            pageNumbers.appendChild(createPageBtn(1));
            if (startPage > 2) {
                pageNumbers.appendChild(createEllipsis());
            }
        }

        for (let p = startPage; p <= endPage; p++) {
            pageNumbers.appendChild(createPageBtn(p));
        }

        if (totalPages > 7 && endPage < totalPages) {
            if (endPage < totalPages - 1) {
                pageNumbers.appendChild(createEllipsis());
            }
            pageNumbers.appendChild(createPageBtn(totalPages));
        }

        if (pagePrev) {
            pagePrev.disabled = currentPage <= 1;
        }

        if (pageNext) {
            pageNext.disabled = currentPage >= totalPages;
        }

        if (pageInfo) {
            const from = (currentPage - 1) * pageSize + 1;
            const to = Math.min(currentPage * pageSize, totalMatched);
            pageInfo.textContent = 'Hiển thị ' + from + ' - ' + to + ' trong ' + totalMatched + ' lớp học';
        }
    }

    function renderPage() {
        const keyword = normalizeKeyword(searchInput ? searchInput.value : '');
        const totalPages = Math.max(1, Math.ceil(matchedCards.length / pageSize));

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * pageSize;
        const end = start + pageSize;
        let visibleCount = 0;

        cards.forEach(function (card) {
            const matchedIndex = matchedCards.indexOf(card);
            const onPage = matchedIndex >= start && matchedIndex < end;
            const shouldShow = matchedIndex !== -1 && onPage;

            card.style.display = shouldShow ? '' : 'none';

            if (!shouldShow) {
                expandCard(card, false);

                return;
            }

            visibleCount += 1;

            if (keyword !== '' || activeFilter !== 'all' || (filterProgram && filterProgram.value) || (filterClass && filterClass.value) || (filterStudent && filterStudent.value)) {
                expandCard(card, true);

                return;
            }

            expandCard(card, card.dataset.defaultOpen === '1');
        });

        if (emptyState) {
            emptyState.style.display = matchedCards.length === 0 ? 'block' : 'none';
        }

        renderPagination();
        updateSummary(visibleCount, keyword);
    }

    function applyFilters(resetPage) {
        const keyword = normalizeKeyword(searchInput ? searchInput.value : '');
        const selectedProg = filterProgram ? filterProgram.value : '';
        const selectedCls = filterClass ? filterClass.value : '';
        const selectedSv = filterStudent ? filterStudent.value : '';

        if (searchBox) {
            searchBox.classList.toggle('has-value', keyword !== '');
        }

        matchedCards = cards.filter(function (card) {
            const cardProgId = card.dataset.programId || '';
            const cardClsId = card.dataset.classId || '';
            const studentMasvs = (card.dataset.studentMasvs || '').split(',').filter(Boolean);

            if (selectedProg !== '' && cardProgId !== selectedProg) {
                return false;
            }

            if (selectedCls !== '' && cardClsId !== selectedCls) {
                return false;
            }

            if (selectedSv !== '' && !studentMasvs.includes(selectedSv)) {
                return false;
            }

            const searchText = normalizeKeyword(card.dataset.search);
            const keywordMatch = keyword === '' || searchText.indexOf(keyword) !== -1;
            const filterMatch = matchesFilter(card, activeFilter);

            return keywordMatch && filterMatch;
        });

        // Highlight/filter individual homework rows inside cards when searching
        if (keyword !== '') {
            cards.forEach(function (card) {
                const rows = card.querySelectorAll('.gv-hw-row');
                rows.forEach(function (row) {
                    const rowTitle = row.dataset.hwTitle || '';
                    const classText = normalizeKeyword(card.querySelector('.gv-class-title')?.textContent || '');
                    if (rowTitle.indexOf(keyword) !== -1 || classText.indexOf(keyword) !== -1) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        } else {
            cards.forEach(function (card) {
                card.querySelectorAll('.gv-hw-row').forEach(function (r) { r.style.display = ''; });
            });
        }

        if (resetPage !== false) {
            currentPage = 1;
        }

        renderPage();
    }

    if (filterProgram) {
        filterProgram.addEventListener('change', function () {
            const progId = filterProgram.value;
            if (filterClass) {
                Array.from(filterClass.options).forEach(function (opt) {
                    if (!opt.value) return;
                    const optProg = opt.dataset.programId || '';
                    opt.style.display = (!progId || optProg === progId) ? '' : 'none';
                    opt.hidden = !(!progId || optProg === progId);
                });
                if (filterClass.selectedOptions[0] && filterClass.selectedOptions[0].style.display === 'none') {
                    filterClass.value = '';
                }
                if (window.CenterFormSelect) {
                    window.CenterFormSelect.sync(filterClass);
                }
            }
            applyFilters(true);
        });
    }

    if (filterClass) {
        filterClass.addEventListener('change', function () {
            applyFilters(true);
        });
    }

    if (filterStudent) {
        filterStudent.addEventListener('change', function () {
            applyFilters(true);
        });
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            activeFilter = chip.dataset.filter || 'all';

            chips.forEach(function (item) {
                item.classList.toggle('active', item === chip);
            });

            applyFilters(true);
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            applyFilters(true);
        });
    }

    if (searchClear) {
        searchClear.addEventListener('click', function () {
            if (!searchInput) {
                return;
            }

            searchInput.value = '';
            searchInput.focus();
            applyFilters(true);
        });
    }

    if (pagePrev) {
        pagePrev.addEventListener('click', function () {
            if (currentPage <= 1) {
                return;
            }

            currentPage -= 1;
            renderPage();
        });
    }

    if (pageNext) {
        pageNext.addEventListener('click', function () {
            const totalPages = Math.ceil(matchedCards.length / pageSize);

            if (currentPage >= totalPages) {
                return;
            }

            currentPage += 1;
            renderPage();
        });
    }

    // --- Quản lý Kết quả thi Filter & Sort Logic (Customer Image 2) ---
    const resSearchInput = document.getElementById('resSearchInput');
    const resSearchClear = document.getElementById('resSearchClear');
    const resStatusBtns = Array.from(document.querySelectorAll('[data-res-status]'));
    const resSortSelect = document.getElementById('resSortSelect');
    const resClassFilter = document.getElementById('resClassFilter');
    const resProgramFilter = document.getElementById('resProgramFilter');
    const resStudentFilter = document.getElementById('resStudentFilter');
    const resRows = Array.from(document.querySelectorAll('[data-res-row]'));
    const resDisplayCount = document.getElementById('resDisplayCount');
    const resNoMatchesBox = document.getElementById('resNoMatchesBox');
    const resPagination = document.getElementById('resPagination');
    const resPageInfo = document.getElementById('resPageInfo');
    const resPagePrev = document.getElementById('resPagePrev');
    const resPageNext = document.getElementById('resPageNext');
    const resPageNumbers = document.getElementById('resPageNumbers');
    const resPageSize = 15;
    let currentResPage = 1;
    let currentVisibleRows = [];

    function renderResPagination() {
        if (!resPagination || !resPageNumbers) return;
        const total = currentVisibleRows.length;
        const totalPages = Math.ceil(total / resPageSize);

        if (total <= resPageSize) {
            resPagination.classList.remove('is-visible');
            resPagination.style.display = 'none';
            resPageNumbers.innerHTML = '';
            return;
        }

        resPagination.classList.add('is-visible');
        resPagination.style.display = 'flex';
        resPageNumbers.innerHTML = '';

        let startPage = 1;
        let endPage = totalPages;

        if (totalPages > 7) {
            if (currentResPage <= 4) {
                startPage = 1;
                endPage = 5;
            } else if (currentResPage >= totalPages - 3) {
                startPage = totalPages - 4;
                endPage = totalPages;
            } else {
                startPage = currentResPage - 1;
                endPage = currentResPage + 1;
            }
        }

        const createBtn = (p) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'center-pagination-num' + (p === currentResPage ? ' active' : '');
            btn.textContent = String(p);
            btn.addEventListener('click', function () {
                currentResPage = p;
                renderResPage();
            });
            return btn;
        };

        const createDots = () => {
            const span = document.createElement('span');
            span.className = 'center-pagination-ellipsis';
            span.textContent = '...';
            return span;
        };

        if (totalPages > 7 && startPage > 1) {
            resPageNumbers.appendChild(createBtn(1));
            if (startPage > 2) resPageNumbers.appendChild(createDots());
        }

        for (let p = startPage; p <= endPage; p++) {
            resPageNumbers.appendChild(createBtn(p));
        }

        if (totalPages > 7 && endPage < totalPages) {
            if (endPage < totalPages - 1) resPageNumbers.appendChild(createDots());
            resPageNumbers.appendChild(createBtn(totalPages));
        }

        if (resPagePrev) resPagePrev.disabled = currentResPage <= 1;
        if (resPageNext) resPageNext.disabled = currentResPage >= totalPages;

        if (resPageInfo) {
            const from = (currentResPage - 1) * resPageSize + 1;
            const to = Math.min(currentResPage * resPageSize, total);
            resPageInfo.textContent = 'Hiển thị ' + from + ' - ' + to + ' trong ' + total + ' kết quả';
        }
    }

    function renderResPage() {
        const total = currentVisibleRows.length;
        const totalPages = Math.max(1, Math.ceil(total / resPageSize));
        if (currentResPage > totalPages) currentResPage = totalPages;

        const start = (currentResPage - 1) * resPageSize;
        const end = start + resPageSize;

        currentVisibleRows.forEach(function (row, index) {
            row.style.display = (index >= start && index < end) ? 'grid' : 'none';
        });

        renderResPagination();
    }

    function filterExamResults() {
        const query = (resSearchInput ? resSearchInput.value : '').toLowerCase().trim();
        const selectedClass = resClassFilter ? resClassFilter.value : '';
        const selectedProg = resProgramFilter ? resProgramFilter.value : '';
        const selectedSv = resStudentFilter ? resStudentFilter.value : '';
        const sortMode = resSortSelect ? resSortSelect.value : 'newest';

        if (resSearchClear) {
            resSearchClear.style.display = query ? 'block' : 'none';
        }

        let visibleRows = [];

        resRows.forEach(function (row) {
            const searchData = row.dataset.search || '';
            const status = row.dataset.status || '';
            const classId = row.dataset.classId || '';
            const programId = row.dataset.programId || '';
            const studentCode = row.dataset.studentCode || '';
            const score = parseFloat(row.dataset.score || 0);

            let matches = true;

            if (query && !searchData.includes(query)) {
                matches = false;
            }

            if (matches && selectedClass && classId !== selectedClass) {
                matches = false;
            }

            if (matches && selectedProg && programId !== selectedProg) {
                matches = false;
            }

            if (matches && selectedSv && studentCode !== selectedSv) {
                matches = false;
            }

            if (matches) {
                if (activeResStatus === 'pending' && status !== 'pending') matches = false;
                else if (activeResStatus === 'passed' && status !== 'passed') matches = false;
                else if (activeResStatus === 'failed' && status !== 'failed') matches = false;
                else if (activeResStatus === 'need_grade' && status !== 'pending' && score > 0) matches = false;
            }

            if (matches) {
                visibleRows.push(row);
            } else {
                row.style.display = 'none';
            }
        });

        // Sorting visible rows
        const container = document.getElementById('resItemsContainer');
        if (container && visibleRows.length > 0) {
            visibleRows.sort(function (a, b) {
                const timeA = parseInt(a.dataset.timestamp || 0, 10);
                const timeB = parseInt(b.dataset.timestamp || 0, 10);
                const scoreA = parseFloat(a.dataset.score || 0);
                const scoreB = parseFloat(b.dataset.score || 0);

                if (sortMode === 'newest') return timeB - timeA;
                if (sortMode === 'oldest') return timeA - timeB;
                if (sortMode === 'score_desc') return scoreB - scoreA;
                if (sortMode === 'score_asc') return scoreA - scoreB;
                return 0;
            });

            visibleRows.forEach(function (row) {
                container.appendChild(row);
            });
        }

        currentVisibleRows = visibleRows;
        currentResPage = 1;
        renderResPage();

        if (resDisplayCount) {
            resDisplayCount.textContent = visibleRows.length;
        }

        if (resNoMatchesBox) {
            resNoMatchesBox.style.display = (visibleRows.length === 0 && resRows.length > 0) ? 'block' : 'none';
        }
    }

    window.filterExamResults = filterExamResults;

    if (resSearchInput) {
        resSearchInput.addEventListener('input', filterExamResults);
    }
    if (resSearchClear) {
        resSearchClear.addEventListener('click', function () {
            resSearchInput.value = '';
            filterExamResults();
        });
    }
    resStatusBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activeResStatus = btn.dataset.resStatus || 'all';
            resStatusBtns.forEach(b => b.classList.toggle('active', b === btn));
            filterExamResults();
        });
    });
    if (resSortSelect) {
        resSortSelect.addEventListener('change', filterExamResults);
    }
    if (resClassFilter) {
        resClassFilter.addEventListener('change', filterExamResults);
    }
    if (resProgramFilter) {
        resProgramFilter.addEventListener('change', filterExamResults);
    }
    if (resStudentFilter) {
        resStudentFilter.addEventListener('change', filterExamResults);
    }
    if (resPagePrev) {
        resPagePrev.addEventListener('click', function () {
            if (currentResPage > 1) {
                currentResPage -= 1;
                renderResPage();
            }
        });
    }
    if (resPageNext) {
        resPageNext.addEventListener('click', function () {
            const totalPages = Math.ceil(currentVisibleRows.length / resPageSize);

            if (currentResPage < totalPages) {
                currentResPage += 1;
                renderResPage();
            }
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('tab') === 'results' || window.location.hash === '#results') {
        switchMainView('results');
    }

    applyFilters(true);
});
</script>
@endsection

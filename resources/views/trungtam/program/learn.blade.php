@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-dialogue-viewer.css') }}?v=2">
<style>
/* ═══ Coursera-style Learning Interface ═══ */
.lrn-container{display:flex;height:calc(100vh - 60px);overflow:hidden;margin:-15px 0 0;width:100%;max-width:100%}
.lrn-sidebar{width:340px;min-width:340px;background:#ffffff;border-right:1px solid #e2e8f0;display:flex;flex-direction:column;overflow:hidden;transition:width .2s ease,min-width .2s ease}
.lrn-container.is-sidebar-collapsed .lrn-sidebar{width:0;min-width:0;border-right:0}
.lrn-sidebar-header{padding:16px;border-bottom:1px solid #e2e8f0;background:#ffffff}
.lrn-header-actions{display:flex;align-items:center;gap:8px}
.lrn-header-actions .center-form-button{min-height:36px;padding:0 10px;border-radius:9px;font-size:12px}
.lrn-header-back.center-form-button--secondary{flex:0 0 auto;border:1px solid #cbd5e1;color:#111827}
#lrnContainer .lrn-sidebar-header .lrn-header-back.center-form-button--secondary{color:#111827!important}
.lrn-header-back.center-form-button--secondary:hover{background:#f8fafc;border-color:#94a3b8;color:#111827}
#lrnContainer .lrn-sidebar-header .lrn-header-back.center-form-button--secondary:hover{color:#111827!important}
.lrn-header-back .glyphicon{position:static;display:inline-block;line-height:1;transform:translateY(-1px);color:#94a3b8}
.lrn-header-edit.center-form-button--primary{flex:1;min-width:0;color:#fff!important}
.lrn-header-edit.center-form-button--primary:hover,.lrn-header-edit.center-form-button--primary:focus{color:#fff!important}
#lrnContainer .lrn-sidebar-header .lrn-header-edit.center-form-button--primary{color:#fff!important}
#lrnContainer .lrn-sidebar-header .lrn-header-edit.center-form-button--primary:hover{color:#fff!important}
.lrn-sidebar-header h3{margin:12px 0 4px;font-size:17px;font-weight:700;color:#1e293b;overflow-wrap:anywhere}
.lrn-sidebar-header small{display:block;color:#94a3b8;font-size:12px}
.lrn-sidebar-search{padding:12px 16px;border-bottom:1px solid #e2e8f0}
.lrn-search-box{position:relative}
.lrn-search-box .glyphicon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px;pointer-events:none}
.lrn-search-box input{box-sizing:border-box;display:block;width:100%;height:40px;padding:0 14px 0 38px;border:1px solid #cbd5e1;border-radius:10px;outline:none;background:#fff;color:#0f172a;font:inherit;font-size:13px;transition:border-color .2s,box-shadow .2s}
#lrnContainer .lrn-sidebar-search .lrn-search-box input:focus{border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.16)!important}
.lrn-toggle-all{width:100%;padding:9px 16px;font-size:12px;font-weight:600;color:var(--primary-color,#1E3A8A);cursor:pointer;border:0;border-bottom:1px solid #e2e8f0;background:#f8fafc;display:flex;justify-content:space-between;align-items:center;text-align:left}
.lrn-toggle-all:hover{background:#f1f5f9}
.lrn-toggle-all:focus-visible,.lrn-btab:focus-visible{outline:2px solid var(--primary-color,#1E3A8A);outline-offset:-2px}
.lrn-toggle-all .glyphicon{font-size:11px;transition:transform .2s ease}
.lrn-toggle-all.is-collapsed .glyphicon{transform:rotate(180deg)}
.lrn-tree{flex:1;overflow-y:auto;padding-bottom:20px}

/* Module accordion */
.lrn-module{border-bottom:1px solid #f1f5f9}
.lrn-module-head{padding:12px 16px;cursor:pointer;display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:#1e293b;background:#fff;transition:background .15s}
.lrn-module-head:hover{background:#f8fafc}
.lrn-module-head .arrow{font-size:10px;color:#94a3b8;transition:transform .2s;flex-shrink:0}
.lrn-module-head.open .arrow{transform:rotate(90deg)}
.lrn-module-items{display:none;background:#fafbfc}
.lrn-module-head.open+.lrn-module-items{display:block}

/* Lesson item */
.lrn-item{padding:10px 16px 10px 16px;cursor:pointer;display:flex;align-items:center;gap:10px;font-size:13px;color:#475569;border-left:3px solid transparent;transition:all .15s}
.lrn-item:hover{background:#eef2ff;border-left-color:#c7d2fe}
.lrn-item.active{background:#eef2ff;border-left-color:#6366f1;color:#6366f1;font-weight:600}
.lrn-item.completed .lrn-item-icon{color:#10b981}
.lrn-item-icon{font-size:14px;flex-shrink:0;width:18px;text-align:center}
.lrn-item-meta{font-size:11px;color:#94a3b8;margin-left:auto;flex-shrink:0;white-space:nowrap}

/* Content area */
.lrn-content{flex:1;min-width:0;display:flex;flex-direction:column;background:#fff;overflow:hidden}
.lrn-content:fullscreen{width:100%;height:100vh}
.lrn-video-area{flex:1;position:relative;background:#0f172a;min-height:0;overflow-y:auto;overflow-x:hidden;}
.lrn-video-container{position:relative;background:#000;width:100%;height:100%;}
.lrn-video-area video,.lrn-video-area iframe{width:100%;height:100%;border:none;display:block;}
.lrn-attachment-image{display:block;max-width:100%;max-height:100%;margin:auto;object-fit:contain}
.lrn-attachment-message{display:flex;align-items:center;justify-content:center;width:100%;height:100%;padding:32px;color:#cbd5e1;text-align:center;font-size:14px;line-height:1.6}
.lrn-pdf-reader{height:100%;overflow:auto;background:#334155;padding:18px;box-sizing:border-box}
.lrn-pdf-status{position:sticky;top:-18px;z-index:1;margin:-18px -18px 18px;padding:9px 16px;background:#1e293b;color:#fff;font-size:12px;text-align:center}
.lrn-pdf-page{display:block;max-width:100%;height:auto;margin:0 auto 18px;background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.24)}
.lrn-watermark {
    position: absolute;
    z-index: 2147483647;
    color: #fff;
    background: rgba(0,0,0,0.5);
    border-radius: 4px;
    font-size: 14px;
    font-weight: 700;
    pointer-events: none;
    white-space: nowrap;
    padding: 4px 10px;
    transition: all 1s ease-in-out;
    box-shadow: 0 0 10px rgba(0,0,0,0.8);
    border: 1px solid rgba(255,255,255,0.2);
}
.lrn-video-placeholder{text-align:center;color:#64748b;padding:40px}
.lrn-video-placeholder i{font-size:64px;display:block;margin-bottom:16px;color:#475569}
.lrn-video-title{padding:12px 20px;background:#1a1a2e;color:#fff;font-size:14px;font-weight:500;display:flex;align-items:center;gap:8px}
.lrn-panel-toggle{display:inline-flex;align-items:center;gap:8px;flex-shrink:0;padding:5px 9px;border:1px solid rgba(255,255,255,.35);border-radius:7px;background:transparent;color:#fff;font:inherit;cursor:pointer}
.lrn-panel-toggle:hover{background:rgba(255,255,255,.12)}
.lrn-fullscreen-toggle{display:inline-flex;align-items:center;justify-content:center;gap:7px;flex-shrink:0;padding:7px 11px;border:1px solid rgba(255,255,255,.55);border-radius:8px;background:rgba(255,255,255,.12);color:#fff;font:inherit;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap}
.lrn-fullscreen-toggle:hover,.lrn-fullscreen-toggle:focus-visible{background:rgba(255,255,255,.24);color:#fff}

/* Sidebar Tabs */
.lrn-tabs-area{display:flex;flex-direction:column;flex:1;min-height:0;background:#fff;border-top:1px solid #e2e8f0}
.lrn-bottom-tabs{display:flex;gap:4px;padding:8px;border-bottom:1px solid #e2e8f0;flex-shrink:0;background:#f8fafc}
.lrn-btab{flex:1;min-width:0;display:flex;align-items:center;justify-content:center;gap:5px;text-align:center;padding:9px 4px;font-size:11px;font-weight:700;line-height:18px;color:#64748b;cursor:pointer;border:1px solid transparent;border-radius:9px;background:transparent;transition:background .15s,color .15s,border-color .15s;white-space:nowrap}
.lrn-btab .fa{display:inline-flex;align-items:center;justify-content:center;font-size:13px;line-height:1;flex-shrink:0}
.lrn-btab.active{color:var(--primary-color,#1E3A8A);border-color:rgba(30, 58, 138,.14);background:#fff;box-shadow:0 1px 4px rgba(15,23,42,.06)}
.lrn-btab:hover{color:var(--primary-color,#1E3A8A);background:#fff}
.lrn-btab.active:hover{background:#fff}
.lrn-bpanel{display:none;flex:1;overflow-y:auto}
.lrn-bpanel.active{display:block}

/* Navigation bar */
.lrn-nav{display:flex;justify-content:flex-end;gap:10px;padding:12px 20px;background:#1a1a2e;border-top:1px solid #2d2d44}
.lrn-nav-btn{padding:8px 20px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all .15s}
.lrn-nav-prev{background:#374151;color:#fff;border:none}
.lrn-nav-prev:hover{background:#4b5563;color:#fff;text-decoration:none}
.lrn-nav-next{background:#ef4444;color:#fff;border:none}

/* Subject Level Formatting */
.lrn-subject { border-bottom:1px solid #e2e8f0; }
.lrn-subject-title { padding:14px 16px; cursor:pointer; font-weight:700; color:#1e293b; background:#f1f5f9; display:flex; justify-content:space-between; align-items:center; transition:background .15s; }
.lrn-subject-title:hover { background:#e2e8f0; }
.lrn-subject-title.active { background:#e0e7ff; color:#4f46e5; border-left:3px solid #4f46e5; padding-left:13px; }
.lrn-subject-title .subj-name { font-size:14px; }
.lrn-subject-title .toggle-icon { font-size:11px; color:#64748b; transition:transform .2s; }
.lrn-subject-title.collapsed .toggle-icon { transform:rotate(90deg); }
.lrn-subject-sessions { display:block; }
.lrn-nav-next:hover{background:#dc2626;color:#fff;text-decoration:none}
.lrn-tab-badge { display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;height:17px;min-width:17px;padding:0 4px;border-radius:6px;background:#e2e8f0;color:#475569;font-size:10px;font-weight:800;line-height:1; }
.lrn-btab.active .lrn-tab-badge { background:#fce8e8; color:var(--primary-color,#1E3A8A); }
.lrn-material-list{padding:12px;display:flex;flex-direction:column;gap:8px}
.lrn-material-group{border:1px solid #e2e8f0;border-radius:12px;background:#fff;overflow:hidden}
.lrn-material-group[open]{border-color:#cbd5e1;box-shadow:0 3px 12px rgba(15,23,42,.05)}
.lrn-material-group-title{display:flex;align-items:center;gap:10px;padding:14px;cursor:pointer;list-style:none;color:#1e293b;font-size:13px;font-weight:700}
.lrn-material-group-title::-webkit-details-marker{display:none}
.lrn-material-group-title:hover{background:#f8fafc}
.lrn-material-group-title:focus-visible{outline:2px solid var(--primary-color,#1E3A8A);outline-offset:-3px}
.lrn-material-group-title .fa-book{color:var(--primary-color,#1E3A8A)}
.lrn-material-group-name{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.lrn-material-group-count{display:inline-flex;align-items:center;justify-content:center;min-width:23px;height:23px;padding:0 6px;border-radius:7px;background:#f1f5f9;color:#64748b;font-size:11px}
.lrn-material-group-chevron{color:#94a3b8;font-size:11px;transition:transform .2s}
.lrn-material-group[open] .lrn-material-group-chevron{transform:rotate(180deg)}
.lrn-material-group-files{display:flex;flex-direction:column;gap:8px;padding:10px;border-top:1px solid #e2e8f0;background:#f8fafc}
.lrn-material-group-empty{padding:16px 8px;text-align:center;color:#94a3b8;font-size:12px}
.lrn-material-item{display:flex;align-items:center;gap:9px;padding:10px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;box-shadow:0 1px 3px rgba(15,23,42,.03);transition:border-color .15s,box-shadow .15s}
.lrn-material-item:hover{border-color:#cbd5e1;box-shadow:0 4px 12px rgba(15,23,42,.06)}
.lrn-material-item.is-active{border-color:var(--primary-color,#1E3A8A);box-shadow:0 0 0 2px rgba(30, 58, 138,.08)}
.lrn-material-icon{width:34px;height:34px;flex:0 0 34px;display:flex;align-items:center;justify-content:center;border-radius:9px;background:#f1f5f9;color:#64748b;font-size:16px}
.lrn-material-item.is-pdf{--lrn-material-color:#dc2626;--lrn-material-bg:#fef2f2}
.lrn-material-item.is-word{--lrn-material-color:#2563eb;--lrn-material-bg:#eff6ff}
.lrn-material-item.is-excel{--lrn-material-color:#059669;--lrn-material-bg:#ecfdf5}
.lrn-material-item.is-ppt{--lrn-material-color:#d97706;--lrn-material-bg:#fffbeb}
.lrn-material-item.is-archive{--lrn-material-color:#7c3aed;--lrn-material-bg:#f5f3ff}
.lrn-material-item .lrn-material-icon{color:var(--lrn-material-color,#64748b);background:var(--lrn-material-bg,#f1f5f9)}
.lrn-material-info{flex:1;min-width:0}
.lrn-material-name{font-size:12px;font-weight:700;color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.lrn-material-meta{display:flex;align-items:center;gap:6px;margin-top:4px;font-size:10px;color:#94a3b8;overflow:hidden;white-space:nowrap}
.lrn-material-type{padding:2px 5px;border-radius:4px;background:var(--lrn-material-bg,#f1f5f9);color:var(--lrn-material-color,#64748b);font-size:9px;font-weight:800;line-height:1.2}
.lrn-material-view.center-form-button{min-height:32px;padding:0 9px;border-radius:8px;font-size:11px;flex-shrink:0;gap:5px}
.lrn-material-empty{padding:40px 16px;text-align:center;color:#94a3b8;font-size:12px}
.lrn-material-empty i{display:block;margin-bottom:8px;font-size:24px}

/* ═══ Fluid Responsive ═══ */
/* Mobile sidebar toggle button */
.lrn-sidebar-toggle{
    display:none;
    position:fixed;
    bottom:80px;
    left:16px;
    z-index:200;
    width:44px;
    height:44px;
    border-radius:50%;
    background:#6366f1;
    color:#fff;
    border:none;
    font-size:18px;
    cursor:pointer;
    box-shadow:0 4px 12px rgba(99,102,241,.35);
    align-items:center;
    justify-content:center;
    transition:background .2s
}
.lrn-sidebar-toggle:hover{background:#4f46e5}
.lrn-sidebar-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.4);
    z-index:150;
    backdrop-filter:blur(2px)
}
.lrn-sidebar-overlay.show{display:block}

@media(max-width:767.98px){
    /* Use dvh with vh fallback for mobile browser chrome */
    .lrn-container{
        height:calc(100vh - 60px);
        height:calc(100dvh - 60px);
        flex-direction:column;
        overflow:visible;
        margin:-15px 0 0
    }
    /* Sidebar becomes off-canvas drawer */
    .lrn-sidebar{
        position:fixed;
        top:0;
        left:0;
        bottom:0;
        width:min(300px,85vw);
        min-width:0;
        z-index:160;
        transform:translateX(-105%);
        transition:transform .28s cubic-bezier(.4,0,.2,1);
        box-shadow:4px 0 24px rgba(0,0,0,.18)
    }
    .lrn-container.is-sidebar-collapsed .lrn-sidebar{
        width:min(300px,85vw);
        min-width:0;
        border-right:1px solid #e2e8f0
    }
    .lrn-sidebar.is-open{
        transform:translateX(0)
    }
    /* Content takes full width */
    .lrn-content{
        width:100%;
        height:calc(100vh - 60px);
        height:calc(100dvh - 60px)
    }
    .lrn-video-area{
        min-height:220px
    }
    /* Show toggle button */
    .lrn-sidebar-toggle{
        display:inline-flex
    }
    .lrn-panel-toggle{
        display:none
    }
    /* Title row wraps */
    .lrn-sidebar-header>div[style*="display:flex"]{
        flex-wrap:wrap!important;
        gap:6px!important
    }
    .lrn-sidebar-header h3{
        font-size:14px;
        overflow-wrap:anywhere;
        min-width:0
    }
    /* Nav bar wraps */
    .lrn-nav{
        flex-wrap:wrap;
        gap:8px;
        padding:10px 12px
    }
    .lrn-nav-btn{
        flex:1 1 auto;
        justify-content:center
    }
    /* Video title wraps */
    .lrn-video-title{
        padding:10px 12px;
        font-size:13px;
        overflow-wrap:anywhere
    }
}
.lrn-flashcard-shell{width:100%;height:100%;overflow-y:auto;display:flex;align-items:center;justify-content:center;padding:28px;box-sizing:border-box;background:#f8fafc}
.lrn-flashcard-study{width:min(100%,620px);text-align:center}
.lrn-flashcard-progress{margin-bottom:14px;color:#64748b;font-size:13px;font-weight:800}
.lrn-flashcard-card{width:100%;min-height:280px;padding:28px;border:1px solid #dbe4ef;border-radius:20px;background:#fff;box-shadow:0 18px 45px rgba(15,23,42,.1);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:20px;cursor:pointer;color:#0f172a}
.lrn-flashcard-card.is-back{background:#f0fdf4;border-color:#bbf7d0}
.lrn-flashcard-side{font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#64748b}
.lrn-flashcard-text{font-size:clamp(24px,4vw,40px);line-height:1.35;font-weight:800;white-space:pre-wrap;overflow-wrap:anywhere}
.lrn-flashcard-controls{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-top:18px}
.lrn-flashcard-controls button{padding:10px 16px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#334155;font-weight:700;cursor:pointer}
.lrn-flashcard-controls button:disabled{opacity:.4;cursor:default}
.lrn-flashcard-controls .lrn-flashcard-flip{background:#1E3A8A;border-color:#1E3A8A;color:#fff}
.lrn-vocabulary-preview{min-height:100%;box-sizing:border-box;padding:28px;background:#f8fafc;color:#0f172a}
.lrn-vocabulary-preview h3{margin:0 0 18px;font-size:22px;font-weight:700;overflow-wrap:anywhere}
</style>


<div class="lrn-sidebar-overlay" id="lrnOverlay" onclick="lrnCloseSidebar()"></div>
<button class="lrn-sidebar-toggle" id="lrnSidebarToggle" aria-label="Mở danh sách bài học" onclick="lrnToggleSidebar()"><i class="fa fa-list"></i></button>

<div class="lrn-container" id="lrnContainer">
    {{-- ═══ Sidebar ═══ --}}
    <div class="lrn-sidebar" id="lrnSidebar">
        <div class="lrn-sidebar-header">
            <div class="lrn-header-actions">
                <x-center.form-button variant="secondary" class="lrn-header-back" :href="'/admincp/center/chuong-trinh/' . $program->id . '/chi-tiet'"><i class="glyphicon glyphicon-arrow-left" aria-hidden="true"></i><span>Chi tiết khóa học</span></x-center.form-button>
                <x-center.form-button variant="primary" class="lrn-header-edit" :href="'/admincp/center/chuong-trinh/' . $program->id . '/sua?return_to=learn'"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i> Sửa chương trình</x-center.form-button>
            </div>
            <h3>{{ $program->ten }}</h3>
            <small><i class="fa fa-user"></i> {{ $program->created_by ?: 'Admin' }} &nbsp;&middot;&nbsp; <i class="glyphicon glyphicon-calendar" aria-hidden="true"></i> {{ $total_sessions }} buổi học</small>
        </div>
        <div class="lrn-sidebar-search">
            <div class="lrn-search-box">
                <i class="glyphicon glyphicon-search" aria-hidden="true"></i>
                <input type="text" id="lrn-search" placeholder="Tìm nội dung bài học..." aria-label="Tìm nội dung bài học" oninput="filterLessons(this.value)">
            </div>
        </div>
        {{-- Tabs: Nội dung | Giáo trình | Bình luận --}}
        <div class="lrn-tabs-area">
            <div class="lrn-bottom-tabs" role="tablist" aria-label="Nội dung chương trình">
                <button type="button" class="lrn-btab active" data-btab="noidung" role="tab" aria-selected="true" aria-controls="bp-noidung"><i class="fa fa-file-text-o" aria-hidden="true"></i><span>Nội dung</span>@if($total_items_count > 0)<span class="lrn-tab-badge">{{ $total_items_count }}</span>@endif</button>
                <button type="button" class="lrn-btab" data-btab="giaotrinh" role="tab" aria-selected="false" aria-controls="bp-giaotrinh"><i class="fa fa-book" aria-hidden="true"></i><span>Giáo trình</span>@if($attachments_count > 0)<span class="lrn-tab-badge">{{ $attachments_count }}</span>@endif</button>
                <button type="button" class="lrn-btab" data-btab="binhluan" role="tab" aria-selected="false" aria-controls="bp-binhluan"><i class="fa fa-comment-o" aria-hidden="true"></i><span>Bình luận</span></button>
            </div>
            
            <div class="lrn-bpanel active" id="bp-noidung">
                <button type="button" class="lrn-toggle-all" id="lrnToggleAll" aria-expanded="true" onclick="toggleAllModules()">
                    <span id="toggle-text">Đóng tất cả</span><i class="glyphicon glyphicon-chevron-up" aria-hidden="true"></i>
                </button>
                
                <div class="lrn-tree" id="lrn-tree">
                    @forelse($subjects as $sIdx => $subject)
                    <div class="lrn-subject" data-subject="{{ $subject['id'] }}">
                        <div class="lrn-subject-title {{ $sIdx == 0 ? 'active' : '' }}" onclick="showSubjectInfo(this)" data-info="{{ json_encode($subject) }}">
                            <span class="subj-name">{{ $subject['ten'] }}</span>
                            <i class="fa fa-chevron-down toggle-icon"></i>
                        </div> 
                        <div class="lrn-subject-sessions" @if($sIdx == 0) style="display: block;" @else style="display: none;" @endif>
                            @forelse($subject['sessions'] as $idx => $module)
                            <div class="lrn-module" data-module="{{ $idx }}">
                                <div class="lrn-module-head {{ ($sIdx == 0 && $idx == 0) ? 'open' : '' }}" onclick="this.classList.toggle('open')">
                                    <span class="arrow">▶</span>
                                    <span class="lrn-module-title">{{ $module['ten'] }}</span>
                                </div>
                                <div class="lrn-module-items">
                                    @foreach($module['items'] as $item)
                                    <div class="lrn-item {{ $item['id'] == $current_item_id ? 'active' : '' }} {{ $item['completed'] ? 'completed' : '' }}"
                                         data-id="{{ $item['id'] }}" data-type="{{ $item['type'] }}"
                                         data-source-id="{{ $item['source_id'] ?? '' }}"
                                         data-baigiang-id="{{ $item['baigiang_id'] ?? '' }}"
                                         data-storage-type="{{ $item['storage_type'] ?? '' }}"
                                         data-file-ext="{{ $item['file_ext'] ?? '' }}"
                                         data-url="{{ $item['url'] ?? '' }}" data-title="{{ $item['ten'] }}"
                                         data-flashcards="{{ $item['flashcards_payload'] ?? '' }}"
                                         data-vocabulary="{{ $item['vocabulary_payload'] ?? '' }}"
                                         data-dialogue="{{ $item['dialogue_payload'] ?? '' }}"
                                         data-desc="{{ $item['description'] ?? '' }}"
                                         data-thoi-gian="{{ $item['thoi_gian_phut'] ?? 0 }}"
                                         data-so-lan="{{ $item['so_lan_thi_toi_da'] ?? 0 }}"
                                         data-diem-toi-da="{{ $item['diem_toi_da'] ?? 0 }}"
                                         data-diem-dung="{{ $item['diem_dung'] ?? 0 }}"
                                         data-diem-sai="{{ $item['diem_sai'] ?? 0 }}"
                                         data-so-cau="{{ $item['question_count'] ?? 0 }}"
                                         onclick="selectItem(this, event)">
                                        <span class="lrn-item-icon">     
                                            @if($item['completed'])
                                            <i class="fa fa-check-circle" style="color:#10b981"></i>
                                            @elseif($item['type'] == 'video' || $item['type'] == 'bg')
                                            <i class="fa fa-play-circle" style="color:#ef4444"></i>
                                            @elseif($item['type'] == 'audio')
                                            <i class="fa fa-headphones" style="color:#8b5cf6"></i>
                                            @elseif($item['type'] == 'flashcard')
                                            <i class="fa fa-clone" style="color:#16a34a"></i>
                                            @elseif($item['type'] == 'vocabulary')
                                            <i class="fa fa-book" style="color:#9333ea"></i>
                                            @elseif($item['type'] == 'dialogue')
                                            <i class="fa fa-comments-o" style="color:#d97706"></i>
                                            @elseif($item['type'] == 'quiz' || $item['type'] == 'center_exam')
                                            <i class="fa fa-pencil-square" style="color:#f59e0b"></i>
                                            @elseif($item['type'] == 'homework')
                                            <i class="fa fa-file-text" style="color:#3b82f6"></i>
                                            @elseif($item['type'] == 'doc' || $item['type'] == 'document')
                                                @php
                                                    $ext = $item['file_ext'] ?? '';
                                                    $icon = 'fa-file-o';
                                                    $color = '#94a3b8';
                                                    if ($ext === 'pdf') { $icon = 'fa-file-pdf-o'; $color = '#ef4444'; }
                                                    elseif (in_array($ext, ['doc', 'docx'])) { $icon = 'fa-file-word-o'; $color = '#2563eb'; }
                                                    elseif (in_array($ext, ['ppt', 'pptx'])) { $icon = 'fa-file-powerpoint-o'; $color = '#f97316'; }
                                                    elseif (in_array($ext, ['xls', 'xlsx'])) { $icon = 'fa-file-excel-o'; $color = '#10b981'; }
                                                    elseif (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'])) { $icon = 'fa-file-image-o'; $color = '#ec4899'; }
                                                @endphp
                                                <i class="fa {{ $icon }}" style="color:{{ $color }}"></i>
                                            @elseif($item['type'] == 'scorm')
                                            <i class="fa fa-archive" style="color:#22c55e"></i>
                                            @elseif($item['type'] == 'xapi')
                                            <i class="fa fa-bolt" style="color:#8b5cf6"></i>
                                            @else
                                            <i class="fa fa-file-o" style="color:#94a3b8"></i>
                                            @endif
                                        </span>
                                        <span class="lrn-item-name">{{ $item['ten'] }}</span>
                                        <span class="lrn-item-meta">
                                            @if(($item['type'] == 'video' || $item['type'] == 'bg') && $item['duration'])
                                            {{ $item['duration'] }}m
                                            @elseif($item['type'] == 'quiz' || $item['type'] == 'center_exam')
                                            {{ $item['question_count'] ?? 0 }} câu hỏi
                                            @endif
                                        </span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @empty
                            <div style="padding: 10px 16px; font-size:12px; color:#94a3b8">Môn học chưa có buổi học.</div>
                            @endforelse
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center;padding:40px 20px;color:#94a3b8">
                        <i class="fa fa-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                        Chưa có nội dung bài giảng cho chương trình này
                    </div>
                    @endforelse
                    
                    @if(isset($standaloneExams) && count($standaloneExams) > 0)
                    <div class="lrn-subject" data-subject="standalone_exams">
                        <div class="lrn-subject-title" onclick="showSubjectInfo(this)" data-info='{"id":"standalone","ten":"Bài thi của chương trình","mo_ta":"Danh sách các bài thi độc lập"}'>
                            <span class="subj-name">📝 Bài thi chương trình</span>
                            <i class="fa fa-chevron-down toggle-icon"></i>
                        </div> 
                        <div class="lrn-subject-sessions" style="display: none;">
                            <div class="lrn-module" data-module="0">
                                <div class="lrn-module-head" onclick="this.classList.toggle('open')">
                                    <span class="arrow">▶</span>
                                    <span class="lrn-module-title">Bài thi đánh giá</span>
                                </div>
                                <div class="lrn-module-items">
                                    @foreach($standaloneExams as $item)
                                    <div class="lrn-item {{ $item['id'] == $current_item_id ? 'active' : '' }} {{ $item['completed'] ? 'completed' : '' }}"
                                         data-id="{{ $item['id'] }}" data-type="{{ $item['type'] }}"
                                         data-source-id="{{ $item['source_id'] ?? '' }}"
                                         data-url="{{ $item['url'] ?? '' }}" data-title="{{ $item['ten'] }}"
                                         data-desc="{{ $item['description'] ?? '' }}"
                                         data-thoi-gian="{{ $item['thoi_gian_phut'] ?? 0 }}"
                                         data-so-lan="{{ $item['so_lan_thi_toi_da'] ?? 0 }}"
                                         data-diem-toi-da="{{ $item['diem_toi_da'] ?? 0 }}"
                                         data-diem-dung="{{ $item['diem_dung'] ?? 0 }}"
                                         data-diem-sai="{{ $item['diem_sai'] ?? 0 }}"
                                         data-so-cau="{{ $item['question_count'] ?? 0 }}"
                                         onclick="selectItem(this, event)">
                                        <span class="lrn-item-icon">     
                                            @if($item['completed'])
                                            <i class="fa fa-check-circle" style="color:#10b981"></i>
                                            @else
                                            <i class="fa fa-pencil-square" style="color:#f59e0b"></i>
                                            @endif
                                        </span>
                                        <span class="lrn-item-name">{{ $item['ten'] }}</span>
                                        <span class="lrn-item-meta">{{ $item['question_count'] ?? 0 }} câu hỏi</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Panel: Giáo trình (Attachments) --}}
            <div class="lrn-bpanel" id="bp-giaotrinh">
                <div class="lrn-material-list">
                    @php
                        $materialsBySubject = collect($attachments)->groupBy('subject_id');
                    @endphp
                    @forelse($subjects as $subject)
                    @php
                        $subjectAttachments = $materialsBySubject->get($subject['id'], collect());
                    @endphp
                    <details class="lrn-material-group">
                        <summary class="lrn-material-group-title">
                            <i class="fa fa-book" aria-hidden="true"></i>
                            <span class="lrn-material-group-name" title="{{ $subject['ten'] }}">{{ $subject['ten'] }}</span>
                            <span class="lrn-material-group-count" aria-label="{{ $subjectAttachments->count() }} tài liệu">{{ $subjectAttachments->count() }}</span>
                            <i class="fa fa-chevron-down lrn-material-group-chevron" aria-hidden="true"></i>
                        </summary>
                        <div class="lrn-material-group-files">
                    @forelse($subjectAttachments as $att)
                    @php
                        $ext = $att['ext'] ?? strtolower(pathinfo($att['name'], PATHINFO_EXTENSION));
                        $fileIcon = match(true) {
                            $ext === 'pdf' => 'fa-file-pdf-o',
                            in_array($ext, ['doc','docx','odt']) => 'fa-file-word-o',
                            in_array($ext, ['xls','xlsx','ods','csv']) => 'fa-file-excel-o',
                            in_array($ext, ['ppt','pptx','odp']) => 'fa-file-powerpoint-o',
                            in_array($ext, ['zip','rar']) => 'fa-file-archive-o',
                            default => 'fa-file-o',
                        };
                        $fileTone = match(true) {
                            $ext === 'pdf' => 'pdf',
                            in_array($ext, ['doc','docx','odt']) => 'word',
                            in_array($ext, ['xls','xlsx','ods','csv']) => 'excel',
                            in_array($ext, ['ppt','pptx','odp']) => 'ppt',
                            in_array($ext, ['zip','rar']) => 'archive',
                            default => 'other',
                        };
                        $previewUrl = null;
                        $previewMode = null;
                        $absUrl = $att['url'] ?? '';
                        if ($ext === 'pdf') {
                            $previewUrl = !empty($att['tailieu_id'])
                                ? url('/admincp/center/tai-lieu/' . $att['tailieu_id'] . '/preview-pdf')
                                : $absUrl;
                            $previewMode = 'pdf';
                        } elseif (in_array($ext, ['doc','docx','xls','xlsx','ppt','pptx','odt','ods','odp'])) {
                            if (!empty($att['tailieu_id'])) {
                                $previewUrl = url('/admincp/center/tai-lieu/' . $att['tailieu_id'] . '/preview-office');
                            } elseif (!in_array(request()->getHost(), ['localhost', '127.0.0.1', '::1'])) {
                                $previewUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' . urlencode(url($absUrl));
                            }
                            $previewMode = 'office';
                        } elseif (in_array($ext, ['png','jpg','jpeg','gif','webp','svg'])) {
                            $previewUrl = $absUrl;
                            $previewMode = 'image';
                        }
                    @endphp
                    <div class="lrn-material-item is-{{ $fileTone }}">
                        <span class="lrn-material-icon" aria-hidden="true"><i class="fa {{ $fileIcon }}"></i></span>
                        <div class="lrn-material-info">
                            <div class="lrn-material-name" title="{{ $att['name'] }}">{{ $att['name'] }}</div>
                            <div class="lrn-material-meta">
                                <span class="lrn-material-type">{{ strtoupper($ext) }}</span>
                            </div>
                        </div>
                        @if($previewUrl)
                            <x-center.form-button variant="secondary" class="lrn-material-view" data-lrn-preview-doc data-preview-url="{{ $previewUrl }}" data-preview-ext="{{ $ext }}" data-preview-name="{{ $att['name'] }}" data-preview-mode="{{ $previewMode }}" aria-label="Xem trước {{ $att['name'] }}"><i class="fa fa-eye" aria-hidden="true"></i><span>Xem</span></x-center.form-button>
                        @endif
                    </div>
                    @empty
                    <div class="lrn-material-group-empty">Môn học này chưa có tài liệu giáo trình.</div>
                    @endforelse
                        </div>
                    </details>
                    @empty
                    <div class="lrn-material-empty">
                        <i class="fa fa-folder-open" aria-hidden="true"></i>
                        Chưa có tài liệu giáo trình.
                    </div>
                    @endforelse
                </div>
            </div>
            
            {{-- Panel: Bình luận (Comments) --}}
            <div class="lrn-bpanel" id="bp-binhluan">
                <div style="color:#94a3b8;text-align:center;padding:40px 16px">
                    <i class="fa fa-comments" style="font-size:32px;display:block;margin-bottom:12px;color:#cbd5e1"></i>
                    Tính năng bình luận sẽ được bổ sung sau.
                </div>
            </div>
        </div>
        
    </div>

    {{-- ═══ Content Area ═══ --}}
    <div class="lrn-content" id="lrnContent">
        <div class="lrn-video-title">
            <button type="button" class="lrn-panel-toggle" id="lrnPanelToggle" aria-controls="lrnSidebar" aria-expanded="true" onclick="toggleLessonPanel()">
                <i class="fa fa-bars" aria-hidden="true"></i><span>Thu gọn danh sách</span>
            </button>
            <span id="lrn-current-title">{{ $current_title ?? 'Chọn bài giảng để bắt đầu' }}</span>
            <button type="button" class="lrn-fullscreen-toggle" id="lrnFullscreenToggle" aria-label="Phóng to bài học" aria-pressed="false" onclick="toggleFullscreen()">
                <i class="glyphicon glyphicon-fullscreen" aria-hidden="true"></i><span>Phóng to</span>
            </button>
        </div>

        @php
            $currentYoutubeEmbedUrl = null;

            if (!empty($current_url) && \Illuminate\Support\Str::contains($current_url, ['youtube.com', 'youtube-nocookie.com', 'youtu.be'])) {
                $youtubeParts = parse_url($current_url);
                $youtubeHost = strtolower($youtubeParts['host'] ?? '');
                $youtubePath = trim($youtubeParts['path'] ?? '', '/');
                $youtubeId = null;

                if (str_contains($youtubeHost, 'youtu.be')) {
                    $youtubeId = explode('/', $youtubePath)[0] ?? null;
                } elseif (str_contains($youtubeHost, 'youtube.com') || str_contains($youtubeHost, 'youtube-nocookie.com')) {
                    if (str_starts_with($youtubePath, 'embed/')) {
                        $youtubeId = explode('/', substr($youtubePath, 6))[0] ?? null;
                    } elseif (str_starts_with($youtubePath, 'shorts/')) {
                        $youtubeId = explode('/', substr($youtubePath, 7))[0] ?? null;
                    } else {
                        parse_str($youtubeParts['query'] ?? '', $youtubeQuery);
                        $youtubeId = $youtubeQuery['v'] ?? null;
                    }
                }

                if ($youtubeId) {
                    $currentYoutubeEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $youtubeId . '?autoplay=1&rel=0';
                }
            }
        @endphp
        <div class="lrn-video-area" id="lrn-video-area">
            @if(!empty($current_url))
                @if($currentYoutubeEmbedUrl)
                <iframe src="{{ $currentYoutubeEmbedUrl }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                @else
                <video controls autoplay>
                    <source src="{{ $current_url }}" type="video/mp4">
                </video>
                @endif
            @else
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <div class="lrn-video-placeholder">
                    <i class="fa fa-play-circle-o"></i>
                    <h3 style="color:#e2e8f0;margin-bottom:8px">{{ $program->ten }}</h3>
                    <p>Chọn một bài giảng từ menu bên trái để bắt đầu học</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Navigation --}}
        <div class="lrn-nav" style="background-color: #ffffff;">
            <a href="javascript:void(0)" class="lrn-nav-btn lrn-nav-prev" id="btn-prev" onclick="navLesson(-1)">
                ← BÀI TRƯỚC
            </a>
            <a href="javascript:void(0)" class="lrn-nav-btn lrn-nav-next" id="btn-next" onclick="navLesson(1)">
                BÀI TIẾP →
            </a>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/hls.js/hls.min.js') }}?v={{ filemtime(public_path('vendor/hls.js/hls.min.js')) }}"></script>
<script src="{{ asset('js/center-dialogue-viewer.js') }}?v=2"></script>
<script src="{{ asset('js/center-vocabulary-editor.js') }}?v=1"></script>
<script>
// All items flat list for navigation
let allItems = [];
let adminVideoPreviewBase = '{{ url('/admincp/center/api/center/admin-video-url') }}';
let programHlsInstance = null;
let hlsLibraryPromise = null;
let hlsLibrarySources = [
    '{{ asset('vendor/hls.js/hls.min.js') }}',
    'https://cdn.jsdelivr.net/npm/hls.js@1.7.3/dist/hls.min.js'
];
document.querySelectorAll('.lrn-item').forEach(function(el) {
    allItems.push(el);
});

function renderProgramFlashcards(area, payloadText, url, title) {
    let payload = {};
    try { payload = JSON.parse(payloadText || '{}'); } catch (error) {}
    const cards = Array.isArray(payload.cards)
        ? payload.cards.filter(card => typeof card.front === 'string' && typeof card.back === 'string' && card.front.trim() && card.back.trim())
        : [];
    area.innerHTML = '<div class="lrn-flashcard-shell"><div class="lrn-flashcard-study"></div></div>';
    const study = area.querySelector('.lrn-flashcard-study');

    if (!cards.length) {
        const message = document.createElement('p');
        message.textContent = title;
        study.appendChild(message);
        if (url) {
            try {
                const target = new URL(url, window.location.origin);
                if (['http:', 'https:'].includes(target.protocol)) {
                    const link = document.createElement('a');
                    link.href = target.href;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.textContent = 'Mở Flashcard';
                    study.appendChild(link);
                    return;
                }
            } catch (error) {}
        }
        message.textContent = 'Bộ thẻ này chưa có nội dung.';
        return;
    }

    study.innerHTML = '<div class="lrn-flashcard-progress"></div><button type="button" class="lrn-flashcard-card" aria-label="Lật thẻ"><span class="lrn-flashcard-side"></span><span class="lrn-flashcard-text"></span><span style="color:#64748b;font-size:12px">Bấm vào thẻ để lật</span></button><div class="lrn-flashcard-controls"><button type="button" class="lrn-flashcard-prev">← Thẻ trước</button><button type="button" class="lrn-flashcard-flip">Lật thẻ</button><button type="button" class="lrn-flashcard-next">Thẻ sau →</button></div>';
    let index = 0;
    let flipped = false;
    const card = study.querySelector('.lrn-flashcard-card');
    const prev = study.querySelector('.lrn-flashcard-prev');
    const next = study.querySelector('.lrn-flashcard-next');
    const render = function() {
        study.querySelector('.lrn-flashcard-progress').textContent = 'Thẻ ' + (index + 1) + ' / ' + cards.length;
        study.querySelector('.lrn-flashcard-side').textContent = flipped ? 'Mặt sau' : 'Mặt trước';
        study.querySelector('.lrn-flashcard-text').textContent = flipped ? cards[index].back : cards[index].front;
        card.classList.toggle('is-back', flipped);
        prev.disabled = index === 0;
        next.disabled = index === cards.length - 1;
    };
    const flip = function() { flipped = !flipped; render(); };
    card.addEventListener('click', flip);
    study.querySelector('.lrn-flashcard-flip').addEventListener('click', flip);
    prev.addEventListener('click', function() { index--; flipped = false; render(); });
    next.addEventListener('click', function() { index++; flipped = false; render(); });
    render();
}

function renderProgramVocabulary(area, payloadText, url, title, sourceId, fileExt) {
    if (!window.CenterVocabularyEditor.parse(payloadText).length && !window.CenterVocabularyEditor.content(payloadText).trim() && (fileExt === 'pdf' || String(url || '').split('?')[0].toLowerCase().endsWith('.pdf'))) {
        renderProgramPdf(area, sourceId ? '/admincp/center/tai-lieu/' + encodeURIComponent(sourceId) + '/preview-pdf' : url);
        return;
    }
    area.innerHTML = '<div class="lrn-vocabulary-preview"><h3></h3><div data-vocabulary-preview></div></div>';
    area.querySelector('h3').textContent = title;
    window.CenterVocabularyEditor.preview(area.querySelector('[data-vocabulary-preview]'), payloadText, url);
}

function renderVideoPlayer(area, url, title, fallbackUrl) {
    destroyProgramHlsInstance();

    let wmInfo = "{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study Protected' }}";
    let contentHtml = '';
    let embedUrl = getVideoEmbedUrl(url);

    if (embedUrl) {
        contentHtml = '<iframe src="' + embedUrl + '" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;border:none"></iframe>';
    } else if (url.indexOf('drive.google.com') > -1 || url.indexOf('/preview') > -1) {
        contentHtml = '<iframe src="' + url + '" allow="autoplay; fullscreen" allowfullscreen style="width:100%;height:100%;border:none"></iframe>';
    } else {
        contentHtml = '<video controls autoplay playsinline preload="metadata" style="width:100%;height:100%"><source></video>';
    }

    area.innerHTML = '<div class="lrn-video-container" id="lrnVideoContainer">'
        + contentHtml
        + '<div id="lrnWatermark" class="lrn-watermark">' + wmInfo + '</div>'
        + '</div>';

    const video = area.querySelector('video');

    if (video) {
        if (isHlsVideoUrl(url)) {
            renderHlsVideo(video, url, area, title);
        } else {
            renderMp4Video(video, url, fallbackUrl, area, title);
        }
    }

    initWatermark();
}

function renderAudioPlayer(area, url, title, fallbackUrl) {
    destroyProgramHlsInstance();

    let sourceUrl = url;
    let fallbackApplied = false;
    area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#0f172a;padding:24px;box-sizing:border-box;"><div style="width:100%;max-width:720px;text-align:center;"><i class="fa fa-headphones" style="font-size:64px;color:#94a3b8;margin-bottom:20px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:20px;font-size:24px;">' + title + '</h3><audio controls autoplay preload="metadata" style="width:100%;"><source type="audio/mpeg"></audio></div></div>';

    let audio = area.querySelector('audio');
    let source = audio.querySelector('source');
    source.src = sourceUrl;
    audio.addEventListener('error', function() {
        if (fallbackUrl && !fallbackApplied) {
            fallbackApplied = true;
            source.src = fallbackUrl;
            audio.load();
            const retryPlayback = audio.play();

            if (retryPlayback) {
                retryPlayback.catch(function() {});
            }

            return;
        }

        let errorCode = audio.error ? audio.error.code : 'unknown';
        renderVideoPlaybackError(area, title, 'audio-media-error-' + errorCode);
    });
    audio.load();
    const playback = audio.play();

    if (playback) {
        playback.catch(function() {});
    }
}

function renderMp4Video(video, url, fallbackUrl, area, title) {
    const source = video.querySelector('source');
    let fallbackApplied = false;
    source.src = url;

    video.addEventListener('error', function() {
        if (fallbackUrl && !fallbackApplied && fallbackUrl !== source.src) {
            fallbackApplied = true;
            source.src = fallbackUrl;
            video.load();
            const retryPlayback = video.play();

            if (retryPlayback) {
                retryPlayback.catch(function() {});
            }

            return;
        }

        renderVideoPlaybackError(area, title);
    });

    video.load();
    const playback = video.play();

    if (playback) {
        playback.catch(function() {});
    }
}

function renderHlsVideo(video, url, area, title) {
    loadHlsLibrary().then(function() {
        if (!video.isConnected) {
            return;
        }

        if (!window.Hls || !window.Hls.isSupported()) {
            renderNativeHlsVideo(video, url, area, title);

            return;
        }

        let recoveryAttempts = 0;
        let hls = null;

        class ProgramHlsLoader extends window.Hls.DefaultConfig.loader {
            load(context, config, callbacks) {
                context.url = resolveLegacyCloudworksSegmentUrl(context, hls);
                super.load(context, config, callbacks);
            }
        }

        hls = new window.Hls({
            loader: ProgramHlsLoader,
            startLevel: 0,
            capLevelToPlayerSize: true
        });
        programHlsInstance = hls;
        hls.loadSource(url);
        hls.attachMedia(video);
        hls.on(window.Hls.Events.MANIFEST_PARSED, function() {
            const playback = video.play();

            if (playback) {
                playback.catch(function() {});
            }
        });
        hls.on(window.Hls.Events.ERROR, function(event, data) {
            if (!data.fatal) {
                return;
            }

            if (data.type === window.Hls.ErrorTypes.NETWORK_ERROR && recoveryAttempts < 1) {
                recoveryAttempts++;
                hls.startLoad();

                return;
            }

            if (data.type === window.Hls.ErrorTypes.MEDIA_ERROR && recoveryAttempts < 1) {
                recoveryAttempts++;
                hls.recoverMediaError();

                return;
            }

            hls.destroy();

            if (programHlsInstance === hls) {
                programHlsInstance = null;
            }

            let responseCode = data.response ? data.response.code : '';
            let errorDetail = data.details + (responseCode ? '-http-' + responseCode : '');
            renderVideoPlaybackError(area, title, errorDetail);
        });
    }).catch(function() {
        if (video.canPlayType('application/vnd.apple.mpegurl')) {
            renderNativeHlsVideo(video, url, area, title);

            return;
        }

        renderVideoPlaybackError(area, title, 'hls-library-load-error');
    });
}

function renderNativeHlsVideo(video, url, area, title) {
    if (!video.canPlayType('application/vnd.apple.mpegurl')) {
        renderVideoPlaybackError(area, title, 'hls-not-supported');

        return;
    }

    video.src = url;
    video.load();
    const playback = video.play();

    if (playback) {
        playback.catch(function() {});
    }

    video.addEventListener('error', function() {
        let errorCode = video.error ? video.error.code : 'unknown';
        renderVideoPlaybackError(area, title, 'native-media-error-' + errorCode);
    }, { once: true });
}

function resolveLegacyCloudworksSegmentUrl(context, hls) {
    try {
        let segmentUrl = new URL(context.url);

        if (segmentUrl.hostname !== 'log.v2.vod.ows.vn' || !context.frag || !hls) {
            return context.url;
        }

        let level = hls.levels[context.frag.level];
        let levelUrl = level ? level.url : '';

        if (Array.isArray(levelUrl)) {
            levelUrl = levelUrl[0] || '';
        }

        let playlistUrl = new URL(levelUrl);

        if (playlistUrl.hostname !== 'storage.cluster.cloudworks.asia') {
            return context.url;
        }

        let playlistName = playlistUrl.pathname.split('/').pop() || '';
        let qualityName = playlistName.replace(/\.m3u8$/i, '');

        if (!qualityName || qualityName === playlistName) {
            return context.url;
        }

        let segmentName = qualityName + '_' + String(context.frag.sn).padStart(3, '0') + '.ts';

        return new URL(segmentName, playlistUrl).toString();
    } catch (error) {
        return context.url;
    }
}

function loadHlsLibrary() {
    if (window.Hls) {
        return Promise.resolve();
    }

    if (hlsLibraryPromise) {
        return hlsLibraryPromise;
    }

    hlsLibraryPromise = new Promise(function(resolve, reject) {
        function loadSource(sourceIndex) {
            if (sourceIndex >= hlsLibrarySources.length) {
                reject(new Error('HLS library could not be loaded'));

                return;
            }

            let script = document.createElement('script');
            script.src = hlsLibrarySources[sourceIndex];
            script.onload = function() {
                if (window.Hls) {
                    resolve();

                    return;
                }

                script.remove();
                loadSource(sourceIndex + 1);
            };
            script.onerror = function() {
                script.remove();
                loadSource(sourceIndex + 1);
            };
            document.head.appendChild(script);
        }

        loadSource(0);
    });

    return hlsLibraryPromise;
}

function isHlsVideoUrl(url) {
    try {
        let parsedUrl = new URL(url, window.location.origin);

        return parsedUrl.pathname.toLowerCase().endsWith('.m3u8');
    } catch (error) {
        return false;
    }
}

function destroyProgramHlsInstance() {
    if (!programHlsInstance) {
        return;
    }

    programHlsInstance.destroy();
    programHlsInstance = null;
}

function renderVideoPlaybackError(area, title, errorDetail) {
    area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-exclamation-triangle" style="font-size:48px;color:#f59e0b;margin-bottom:16px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Video không thể phát từ nguồn hiện tại. Vui lòng thử lại hoặc kiểm tra file video.</p><small class="lrn-video-error-detail" style="display:block;color:#64748b;margin-top:8px;"></small></div></div>';

    let detailElement = area.querySelector('.lrn-video-error-detail');

    if (detailElement && errorDetail) {
        detailElement.textContent = 'Mã lỗi: ' + errorDetail;
    }
}

function getVideoEmbedUrl(url) {
    return getYoutubeEmbedUrl(url) || getVimeoEmbedUrl(url);
}

function getYoutubeEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let host = parsed.hostname.toLowerCase();
        let path = parsed.pathname.replace(/^\/+/, '');
        let videoId = '';

        if (host.includes('youtu.be')) {
            videoId = path.split('/')[0] || '';
        } else if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
            if (path.startsWith('embed/')) {
                videoId = path.split('/')[1] || '';
            } else if (path.startsWith('shorts/')) {
                videoId = path.split('/')[1] || '';
            } else {
                videoId = parsed.searchParams.get('v') || '';
            }
        }

        if (!/^[a-zA-Z0-9_-]+$/.test(videoId)) {
            return '';
        }

        return 'https://www.youtube-nocookie.com/embed/' + videoId + '?autoplay=1&rel=0';
    } catch (error) {
        return '';
    }
}

function getVimeoEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let match = parsed.pathname.match(/\/(?:video\/)?(\d+)/);

        if (!parsed.hostname.toLowerCase().includes('vimeo.com') || !match) {
            return '';
        }

        return 'https://player.vimeo.com/video/' + match[1] + '?autoplay=1';
    } catch (error) {
        return '';
    }
}

let programPdfJsLoader = null;

function loadProgramPdfJs() {
    if (!programPdfJsLoader) {
        programPdfJsLoader = import(@js(asset('js/pdf.min.js'))).then(pdfjsLib => {
            pdfjsLib.GlobalWorkerOptions.workerSrc = @js(asset('js/pdf.worker.min.js'));
            return pdfjsLib;
        });
    }

    return programPdfJsLoader;
}

async function renderProgramPdf(area, url) {
    area.innerHTML = '<div class="lrn-pdf-reader"><div class="lrn-pdf-status">Đang tải tài liệu...</div><div class="lrn-pdf-pages"></div></div>';
    let reader = area.querySelector('.lrn-pdf-reader');
    let status = reader.querySelector('.lrn-pdf-status');
    let pages = reader.querySelector('.lrn-pdf-pages');

    try {
        let pdfjsLib = await loadProgramPdfJs();
        let pdf = await pdfjsLib.getDocument(url).promise;

        for (let pageNo = 1; pageNo <= pdf.numPages; pageNo++) {
            if (!area.contains(reader)) return;
            let page = await pdf.getPage(pageNo);
            let viewport = page.getViewport({scale: 1.35});
            let canvas = document.createElement('canvas');
            canvas.className = 'lrn-pdf-page';
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            pages.appendChild(canvas);
            await page.render({canvasContext: canvas.getContext('2d'), viewport}).promise;
            status.textContent = `${pageNo}/${pdf.numPages} trang`;
        }
    } catch (error) {
        console.error('Không thể hiển thị PDF:', error);
        if (area.contains(reader)) status.textContent = 'Không thể hiển thị tài liệu PDF.';
    }
}

function renderDocumentPlayer(area, url, title, fileExt) {
    fileExt = (fileExt || '').toLowerCase();

    if (!fileExt && url) {
        let cleanUrl = url.split('?')[0];
        fileExt = cleanUrl.split('.').pop().toLowerCase();
    }

    if (!url) {
        area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-file-text-o" style="font-size:64px;color:#475569;margin-bottom:20px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Tài liệu chưa có đường dẫn hợp lệ.</p></div></div>';
        return;
    }

    if (fileExt === 'pdf') {
        renderProgramPdf(area, url);
        return;
    }

    if (['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'].includes(fileExt)) {
        area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#0f172a;padding:24px;box-sizing:border-box;"><img src="' + url + '" alt="' + title + '" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px"></div>';
        return;
    }

    let officeExts = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'];
    if (officeExts.includes(fileExt)) {
        let host = window.location.hostname;
        let isLocalFile = url.includes('localhost') || url.includes('127.0.0.1') || url.startsWith('/');

        if (isLocalFile && ['localhost', '127.0.0.1'].includes(host)) {
            area.innerHTML = `
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#0f172a">
                    <div class="lrn-video-placeholder" style="max-width:400px;text-align:center;background:rgba(255,255,255,0.05);padding:40px;border-radius:24px;border:1px solid rgba(255,255,255,0.1);backdrop-filter:blur(10px)">
                        <div style="width:80px;height:80px;background:rgba(59,130,246,0.2);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px">
                            <i class="fa fa-file-word-o" style="font-size:40px;color:#3b82f6"></i>
                        </div>
                        <h3 style="color:#fff;margin-bottom:12px;font-size:20px;font-weight:700">${title}</h3>
                        <p style="color:#94a3b8;font-size:14px;line-height:1.6;margin-bottom:24px">
                            Tệp tin này đang được lưu trữ <b>tại máy bộ (Local)</b>, trình xem file Office trực tuyến không thể truy cập để hiển thị bản xem trước.
                        </p>
                    </div>
                </div>`;
            return;
        }

        let officeUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(url);
        area.innerHTML = '<iframe src="' + officeUrl + '" style="width:100%;height:100%;border:none;background:#fff" sandbox="allow-scripts allow-same-origin allow-forms" allowfullscreen></iframe>';
        return;
    }

    area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-file-text-o" style="font-size:64px;color:#475569;margin-bottom:20px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Định dạng này chưa hỗ trợ xem trực tiếp.</p></div></div>';
}

function renderInteractivePlayer(area, title, sourceId, fallbackUrl, type) {
    let previewUrl = sourceId
        ? '/admincp/center/scorm/player/' + sourceId + '?preview=1'
        : fallbackUrl;
    let badgeText = type === 'xapi' ? 'Bài giảng tương tác xAPI' : 'Bài giảng tương tác SCORM';

    if (!previewUrl) {
        area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-archive" style="font-size:64px;color:#475569;margin-bottom:20px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Chưa có liên kết bài giảng tương tác.</p></div></div>';
        return;
    }

    area.innerHTML = `
        <div style="width:100%;height:100%;display:flex;flex-direction:column;background:#0f172a;">
            <div style="padding:10px 16px;background:#111827;color:#cbd5e1;font-size:13px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-shrink:0;border-bottom:1px solid rgba(255,255,255,.08);">
                <div><i class="fa fa-archive" style="margin-right:8px;color:#22c55e"></i>${badgeText}</div>
                <a href="${previewUrl}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;color:#fff;background:#10b981;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:600;">
                    <i class="fa fa-external-link"></i> Mở riêng
                </a>
            </div>
            <iframe src="${previewUrl}" style="width:100%;height:100%;border:none;background:#fff;flex:1;" allow="fullscreen; autoplay; microphone; camera" allowfullscreen></iframe>
        </div>
    `;
}

function renderHomeworkPlayer(area, title, previewUrl) {
    if (!previewUrl) {
        area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-file-text" style="font-size:64px;color:#475569;margin-bottom:20px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Chưa có liên kết bài tập.</p></div></div>';
        return;
    }

    let inlineUrl = previewUrl + (previewUrl.indexOf('?') > -1 ? '&' : '?') + 'preview=1';

    area.innerHTML = `
        <div style="width:100%;height:100%;display:flex;flex-direction:column;background:#0f172a;">
            <div style="padding:10px 16px;background:#111827;color:#cbd5e1;font-size:13px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-shrink:0;border-bottom:1px solid rgba(255,255,255,.08);">
                <div><i class="fa fa-file-text" style="margin-right:8px;color:#38bdf8"></i>Làm thử bài tập</div>
                <a href="${previewUrl}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;color:#fff;background:#0ea5e9;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:600;">
                    <i class="fa fa-external-link"></i> Mở riêng
                </a>
            </div>
            <iframe src="${inlineUrl}" style="width:100%;height:100%;border:none;background:#f1f5f9;flex:1;" allowfullscreen></iframe>
        </div>
    `;
}

async function renderAdminProtectedVideo(area, title, baigiangId, mediaType) {
    area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-spinner fa-spin" style="font-size:42px;color:#cbd5e1;margin-bottom:16px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Đang tải video...</p></div></div>';

    try {
        let response = await fetch(adminVideoPreviewBase + '/' + baigiangId, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error('Cannot load admin preview');
        }

        let payload = await response.json();
        let resolvedUrl = payload.signed_url || payload.public_url || payload.stream_url || '';
        let fallbackUrl = payload.signed_url ? (payload.stream_url || '') : '';

        if (!resolvedUrl) {
            throw new Error('No playable URL');
        }

        if (mediaType === 'audio') {
            renderAudioPlayer(area, resolvedUrl, title, fallbackUrl);
        } else {
            renderVideoPlayer(area, resolvedUrl, title, fallbackUrl);
        }
    } catch (error) {
        area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-exclamation-triangle" style="font-size:48px;color:#f59e0b;margin-bottom:16px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Không thể lấy nguồn phát video bảo mật.</p></div></div>';
    }
}

function showSubjectInfo(el) {
    let subjectObj = JSON.parse(el.dataset.info);
    let sessions = el.nextElementSibling;

    if (sessions.style.display === 'none') {
        sessions.style.display = 'block';
        el.classList.remove('collapsed');
    } else {
        sessions.style.display = 'none';
        el.classList.add('collapsed');
    }

    document.querySelectorAll('.lrn-item').forEach(i => i.classList.remove('active'));
    document.querySelectorAll('.lrn-subject-title').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.lrn-material-item.is-active').forEach(item => item.classList.remove('is-active'));
    
    if(el) el.classList.add('active');
    document.getElementById('lrn-current-title').textContent = subjectObj.ten;
    
    let area = document.getElementById('lrn-video-area');
    destroyProgramHlsInstance();
    let desc = subjectObj.mo_ta || 'Chưa có mô tả môn học này.';
    area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-book" style="font-size:48px;display:block;margin-bottom:16px;color:#cbd5e1"></i><h3 style="color:#f8fafc;font-size:18px;margin-bottom:8px">' + subjectObj.ten + '</h3><p style="max-width:500px;margin:0 auto;color:#94a3b8;line-height:1.5">' + desc + '</p></div></div>';
    let descContainer = document.getElementById('lrn-desc');

    if (descContainer) descContainer.innerHTML = desc;
}

function selectItem(el, e) {
    if(e) e.stopPropagation();

    document.querySelectorAll('.lrn-item').forEach(function(i) { i.classList.remove('active'); });
    document.querySelectorAll('.lrn-subject-title').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.lrn-material-item.is-active').forEach(item => item.classList.remove('is-active'));
    el.classList.add('active');

    // Expand parent module
    let module = el.closest('.lrn-module');

    if (module) {
        let head = module.querySelector('.lrn-module-head');
        if (!head.classList.contains('open')) head.classList.add('open');
    }

    let title = el.dataset.title;
    let url = el.dataset.url;
    let type = el.dataset.type;
    let desc = el.dataset.desc;
    let storageType = el.dataset.storageType || '';
    let baigiangId = el.dataset.baigiangId || el.dataset.sourceId || '';
    let fileExt = el.dataset.fileExt || '';
    let thoi_gian = el.dataset.thoiGian || 0;
    let so_lan = el.dataset.soLan || 0;
    let diem_toi_da = el.dataset.diemToiDa || 0;
    let diem_dung = el.dataset.diemDung || 0;
    let diem_sai = el.dataset.diemSai || 0;
    let so_cau = el.dataset.soCau || 0;
    document.getElementById('lrn-current-title').textContent = title;
    let descContainer = document.getElementById('lrn-desc');

    if (descContainer) descContainer.innerHTML = desc || 'Chưa có mô tả chi tiết.';

    let area = document.getElementById('lrn-video-area');
    destroyProgramHlsInstance();

    if (type === 'video' || type === 'bg' || type === 'audio') {
        if ((storageType === 'r2_protected' || !url) && baigiangId) {
            renderAdminProtectedVideo(area, title, baigiangId, type);
        } else if (url && type === 'audio') {
            renderAudioPlayer(area, url, title);
        } else if (url) {
            renderVideoPlayer(area, url, title);
        } else {
            area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-play-circle-o" style="font-size:64px;color:#475569;margin-bottom:20px;display:inline-block;"></i><h3 style="color:#e2e8f0;margin-bottom:8px;font-size:24px;">' + title + '</h3><p style="color:#94a3b8;">Chọn một bài giảng từ menu bên trái để bắt đầu học</p></div></div>';
        }
    } else if (type === 'flashcard') {
        renderProgramFlashcards(area, el.dataset.flashcards || '', url, title);
    } else if (type === 'vocabulary') {
        renderProgramVocabulary(area, el.dataset.vocabulary || '', url, title, el.dataset.sourceId || '', fileExt);
    } else if (type === 'dialogue') {
        window.CenterDialogueViewer.render(area, el.dataset.dialogue || '', url, title);
    } else if (type === 'doc' || type === 'document') {
        renderDocumentPlayer(area, url, title, fileExt);
    } else if (type === 'homework') {
        renderHomeworkPlayer(area, title, url);
    } else if (type === 'quiz' || type === 'homework'|| type === 'test' || type === 'exam' || type === 'center_exam') {
        let iconClass = type === 'quiz' ? 'fa-clipboard' : 'fa-file-text';
        let iconHtml = '<div style="background:#ff3366;color:#fff;width:56px;height:56px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 6px -1px rgba(255,51,102,.3)"><i class="fa ' + iconClass + '" style="font-size:28px"></i></div>';
        let subText = 'Hãy đọc kỹ yêu cầu và đáp án. Chú ý đến thời gian làm bài.';
        let quizDetailsHtml = `
            <div style="background:#f9fafb;border-radius:8px;padding:24px;text-align:left;margin-bottom:24px;border:1px solid #f1f5f9;">
                <div style="display:flex;margin-bottom:16px;">
                    <div style="width:120px;color:#94a3b8;font-size:13px">Tiêu đề</div>
                    <div style="flex:1;font-weight:600;color:#1e293b;font-size:14px">${title}</div>
                </div>
                <div style="display:flex;margin-bottom:24px;">
                    <div style="width:120px;color:#94a3b8;font-size:13px">Mô tả</div>
                    <div style="flex:1;color:#475569;font-size:14px">${desc || ''}</div>
                </div>
                <div style="display:flex;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;margin-bottom:-1px;">
                    <div style="flex:1;padding:16px 0;border-right:1px solid #e2e8f0;">
                        <div style="color:#94a3b8;font-size:13px;margin-bottom:8px">Thời gian</div>
                        <div style="font-weight:600;color:#475569;font-size:15px">${thoi_gian} phút</div>
                    </div>
                    <div style="flex:1;padding:16px;border-right:1px solid #e2e8f0;text-align:center;">
                        <div style="color:#94a3b8;font-size:13px;margin-bottom:8px">Số lần tham dự tối đa</div>
                        <div style="font-weight:600;color:#475569;font-size:15px">${so_lan == 0 ? 'Không giới hạn' : so_lan}</div>
                    </div>
                    <div style="flex:1;padding:16px;text-align:center;">
                        <div style="color:#94a3b8;font-size:13px;margin-bottom:8px">Điểm đạt</div>
                        <div style="font-weight:600;color:#475569;font-size:15px">50 %</div>
                    </div>
                </div>
                <div style="display:flex;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;">
                    <div style="flex:1;padding:16px 0;border-right:1px solid #e2e8f0;">
                        <div style="color:#94a3b8;font-size:13px;margin-bottom:8px">Số câu hỏi</div>
                        <div style="font-weight:600;color:#475569;font-size:15px">${so_cau}</div>
                    </div>
                    <div style="flex:1;padding:16px;border-right:1px solid #e2e8f0;text-align:center;">
                        <div style="color:#94a3b8;font-size:13px;margin-bottom:8px">Điểm cho câu hỏi đúng</div>
                        <div style="font-weight:600;color:#475569;font-size:15px">${diem_dung}</div>
                    </div>
                    <div style="flex:1;padding:16px;text-align:center;">
                        <div style="color:#94a3b8;font-size:13px;margin-bottom:8px">Điểm cho câu hỏi sai</div>
                        <div style="font-weight:600;color:#475569;font-size:15px">${diem_sai}</div>
                    </div>
                </div>
            </div>
            <div style="color:#f59e0b;font-size:13px;font-style:italic;text-align:left;line-height:1.5;margin-bottom:30px;">
                * Lưu ý: Hãy chuẩn bị kỹ trước khi làm bài. Không thể quay trở lại thao tác trước đó sau khi đã xác nhận.
            </div>
            <button class="btn btn-danger" onclick="startTest('${type}', '${el.dataset.sourceId}')" style="background:#ff3366;border-color:#ff3366;padding:12px 40px;font-weight:600;font-size:15px;border-radius:8px;box-shadow:0 4px 6px -1px rgba(255,51,102,.3);color:#fff;border:none;cursor:pointer;">
                Bắt đầu
            </button>`;  
        area.innerHTML = '<div style="width:100%;padding:40px 20px;box-sizing:border-box;"><div style="margin:0 auto;background:#fff;border:1px solid #e2e8f0;padding:24px;max-width:800px;width:100%;text-align:center;box-shadow:0 4px 6px -1px rgba(0,0,0,.05);border-radius:8px;">' + iconHtml + '<h3 style="color:#1e293b;font-size:24px;margin-bottom:8px;font-weight:600">' + title + '</h3><p style="color:#64748b;margin-bottom:30px;font-size:14px">' + subText + '</p>' + quizDetailsHtml + '</div></div>';
    } else if (type === 'scorm' || type === 'xapi') {
        let sourceId = el.dataset.sourceId || '';
        renderInteractivePlayer(area, title, sourceId, url, type);
    } else {
        area.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><div class="lrn-video-placeholder"><i class="fa fa-file-text-o" style="font-size:64px;display:block;margin-bottom:20px;color:#cbd5e1"></i><h3 style="color:#1e293b;font-size:22px;margin-bottom:8px;font-weight:700">' + title + '</h3><p style="color:#64748b;font-size:15px">Định dạng này chưa hỗ trợ xem trực tiếp.</p></div></div>';
    }
}

function navLesson(dir) {
    let current = document.querySelector('.lrn-item.active');
    if (!current) { if (allItems.length > 0) selectItem(allItems[0]); return; }
    let idx = allItems.indexOf(current);
    let next = idx + dir;
    if (next >= 0 && next < allItems.length) selectItem(allItems[next]);
}

function toggleAllModules() {
    let heads = document.querySelectorAll('.lrn-module-head');
    let subjHeads = document.querySelectorAll('.lrn-subject-title');
    let anyOpen = document.querySelector('.lrn-module-head.open');
    let toggleButton = document.getElementById('lrnToggleAll');
    
    if (anyOpen) {
        heads.forEach(h => h.classList.remove('open'));
        subjHeads.forEach(t => { 
            t.classList.add('collapsed'); 
            if(t.nextElementSibling) t.nextElementSibling.style.display = 'none'; 
        });
        document.getElementById('toggle-text').textContent = 'Mở tất cả';
        toggleButton.classList.add('is-collapsed');
        toggleButton.setAttribute('aria-expanded', 'false');
    } else {
        heads.forEach(h => h.classList.add('open'));
        subjHeads.forEach(t => { 
            t.classList.remove('collapsed'); 
            if(t.nextElementSibling) t.nextElementSibling.style.display = 'block'; 
        });
        document.getElementById('toggle-text').textContent = 'Đóng tất cả';
        toggleButton.classList.remove('is-collapsed');
        toggleButton.setAttribute('aria-expanded', 'true');
    }
}

function filterLessons(q) {
    q = q.toLowerCase();
    document.querySelectorAll('.lrn-subject').forEach(function(subj) {
        let hasVisibleMod = false;
        subj.querySelectorAll('.lrn-module').forEach(function(mod) {
            let hasVisibleItem = false;
            mod.querySelectorAll('.lrn-item').forEach(function(item) {
                let itemTitle = item.dataset.title || '';
                let itemMatch = itemTitle.toLowerCase().indexOf(q) > -1;
                
                if (itemMatch) {
                    item.style.display = '';
                    hasVisibleItem = true;
                } else {
                    item.style.display = 'none';
                }
            });
            
            if (hasVisibleItem) {
                mod.style.display = '';
                hasVisibleMod = true;
                if (q !== '') {
                    let head = mod.querySelector('.lrn-module-head');
                    if (head) head.classList.add('open');
                }
            } else {
                mod.style.display = 'none';
            }
        });
        
        if (hasVisibleMod) {
            subj.style.display = '';
            if (q !== '') {
                let sTitle = subj.querySelector('.lrn-subject-title');
                if (sTitle) sTitle.classList.remove('collapsed');
                let sSessions = subj.querySelector('.lrn-subject-sessions');
                if (sSessions) sSessions.style.display = 'block';
            }
        } else {
            subj.style.display = 'none';
        }
    });
}

function toggleFullscreen() {
    const content = document.getElementById('lrnContent');
    if (document.fullscreenElement === content) {
        document.exitFullscreen();
    } else if (content?.requestFullscreen) {
        content.requestFullscreen();
    }
}

document.addEventListener('fullscreenchange', function () {
    const button = document.getElementById('lrnFullscreenToggle');
    const expanded = document.fullscreenElement === document.getElementById('lrnContent');
    if (!button) return;

    button.setAttribute('aria-pressed', String(expanded));
    button.setAttribute('aria-label', expanded ? 'Thu nhỏ bài học' : 'Phóng to bài học');
    button.querySelector('span').textContent = expanded ? 'Thu nhỏ' : 'Phóng to';
    button.querySelector('i').className = expanded ? 'glyphicon glyphicon-resize-small' : 'glyphicon glyphicon-fullscreen';
});

function startTest(type, sourceId) {
    if (!sourceId || sourceId === 'undefined') {
        alert("Lỗi: Không tìm thấy ID bài làm (source_id). Vui lòng thử lại!");
        return;
    }
    
    let url = '';
    if (type === 'center_exam') {
        url = '/admincp/center/thi/' + sourceId + '/preview-student?iframe=1';
    } else if (type === 'quiz' || type === 'exam' || type === 'de_thi') {
        url = '/admincp/center/quiz/' + sourceId + '/preview-student?iframe=1';
    } else if (type === 'homework' || type === 'bai_tap') {
        url = '{{ $hvBase }}/bai-tap/' + sourceId;
    }
    
    if (url) {
        let area = document.getElementById('lrn-video-area');
        let isAdminPreview = type === 'center_exam' || type === 'quiz' || type === 'exam' || type === 'de_thi';
        if (area && isAdminPreview) {
            area.innerHTML = '<iframe src="' + url + '" title="Admin preview" style="width:100%;height:100%;border:none;background:#fff;display:block"></iframe>';
            return;
        }
        window.location.href = url;
    } else {
        alert("Chức năng bắt đầu chưa được trỏ đến link cho loại bài: " + type);
    }
}

// Bottom tabs
document.querySelectorAll('.lrn-btab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.lrn-btab').forEach(function(t) {
            t.classList.remove('active');
            t.setAttribute('aria-selected', 'false');
        });
        document.querySelectorAll('.lrn-bpanel').forEach(function(p) { p.classList.remove('active'); });
        tab.classList.add('active');
        tab.setAttribute('aria-selected', 'true');
        document.getElementById('bp-' + tab.dataset.btab).classList.add('active');
    });
});

document.querySelectorAll('[data-lrn-preview-doc]').forEach(function(button) {
    button.addEventListener('click', function() {
        showAttachmentInViewer(button);
    });
});

// Mobile Sidebar Toggle
function toggleLessonPanel() {
    const container = document.getElementById('lrnContainer');
    const button = document.getElementById('lrnPanelToggle');
    if (!container || !button) return;

    const collapsed = container.classList.toggle('is-sidebar-collapsed');
    button.setAttribute('aria-expanded', String(!collapsed));
    button.querySelector('span').textContent = collapsed ? 'Mở danh sách' : 'Thu gọn danh sách';
}

function lrnToggleSidebar() {
    const sb = document.getElementById('lrnSidebar');
    const ov = document.getElementById('lrnOverlay');
    if (sb) sb.classList.toggle('is-open');
    if (ov) ov.classList.toggle('show');
}
function lrnCloseSidebar() {
    const sb = document.getElementById('lrnSidebar');
    const ov = document.getElementById('lrnOverlay');
    if (sb) sb.classList.remove('is-open');
    if (ov) ov.classList.remove('show');
}


function showAttachmentInViewer(button) {
    const area = document.getElementById('lrn-video-area');
    const title = document.getElementById('lrn-current-title');
    if (!area || !title) return;

    const url = button.dataset.previewUrl || '';
    const name = button.dataset.previewName || 'Tài liệu giáo trình';
    const mode = button.dataset.previewMode || '';
    if (!url) return;

    destroyProgramHlsInstance();
    document.querySelectorAll('.lrn-item.active').forEach(item => item.classList.remove('active'));
    document.querySelectorAll('.lrn-subject-title.active').forEach(item => item.classList.remove('active'));
    document.querySelectorAll('.lrn-material-item.is-active').forEach(item => item.classList.remove('is-active'));
    button.closest('.lrn-material-item')?.classList.add('is-active');
    title.textContent = name;
    area.replaceChildren();

    if (mode === 'pdf') {
        renderProgramPdf(area, url);
    } else if (mode === 'image') {
        const image = document.createElement('img');
        image.src = url;
        image.alt = name;
        image.className = 'lrn-attachment-image';
        area.appendChild(image);
    } else {
        const frame = document.createElement('iframe');
        frame.src = url;
        frame.title = name;
        frame.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-forms');
        area.appendChild(frame);
    }
}
</script>
<script>
(function() {
    document.addEventListener('contextmenu', e => e.preventDefault());
    document.addEventListener('keydown', e => {
        if (e.keyCode === 123 || (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74 || e.keyCode === 67)) || (e.ctrlKey && (e.keyCode === 83 || e.keyCode === 85 || e.keyCode === 80))) {
            e.preventDefault();
        }
        if (e.ctrlKey && (e.keyCode === 67 || e.keyCode === 88)) e.preventDefault();
    });
    document.addEventListener('dragstart', e => e.preventDefault());
})();

let wmInterval = null;
function initWatermark() {
    const wm = document.getElementById('lrnWatermark');
    if (!wm) return;
    const container = document.getElementById('lrnVideoContainer');
    if (!container) return;
    
    if (wmInterval) clearInterval(wmInterval);

    function moveWatermark() {
        if (!container || !wm) return;
        const maxX = Math.max(0, container.clientWidth - wm.clientWidth - 40);
        const maxY = Math.max(0, container.clientHeight - wm.clientHeight - 40);
        const randomX = Math.floor(Math.random() * maxX);
        const randomY = Math.floor(Math.random() * maxY);
        wm.style.left = randomX + 'px';
        wm.style.top = randomY + 'px';
        wm.style.opacity = '1';
    }

    moveWatermark();
    wmInterval = setInterval(moveWatermark, 5000);
}
document.addEventListener('DOMContentLoaded', initWatermark);
setTimeout(initWatermark, 1500);

document.addEventListener('DOMContentLoaded', function() {
    let activeItem = document.querySelector('.lrn-item.active') || allItems[0];
    if (activeItem) {
        selectItem(activeItem);
    }
});
</script>
@stop

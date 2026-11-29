@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', $program->ten . ' — Chi tiết chương trình')
@section('content')
    <style>
        /* ═══ HERO ═══ */
        .cpd-hero{position:relative;background:linear-gradient(135deg,#0f172a 0%,#1e293b 55%,#2563eb 100%);border-radius:20px;padding:28px 36px;color:#fff;overflow:hidden;margin-bottom:0}
        .cpd-hero::before{content:'';position:absolute;top:-50%;right:-20%;width:60%;height:200%;background:radial-gradient(circle,rgba(255,255,255,.08) 0%,transparent 70%);pointer-events:none}
        .cpd-hero-flex{display:flex;gap:24px;align-items:flex-start;position:relative;z-index:1}
        .cpd-thumb{width:160px;height:120px;border-radius:12px;object-fit:contain;padding:6px;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.2);flex-shrink:0}
        .cpd-thumb-ph{width:160px;height:120px;border-radius:12px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:48px;flex-shrink:0;backdrop-filter:blur(4px)}
        .cpd-hero h2{margin:0 0 4px;font-size:24px;font-weight:800;color:inherit}
        .cpd-hero-desc{opacity:.82;font-size:13px;line-height:1.5;max-height:40px;overflow:hidden}
        .cpd-hero-meta{opacity:.7;font-size:11px;display:flex;gap:12px;margin-top:6px;flex-wrap:wrap}
        .cpd-hero-actions{text-align:right;flex-shrink:0;display:flex;flex-direction:row;align-items:center;gap:10px;flex-wrap:wrap}
        .cpd-btn-learn{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;padding:12px 28px;border-radius:10px;font-size:16px;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(37,99,235,.4);transition:all .2s;border:none}
        .cpd-btn-learn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(37,99,235,.5);color:#fff;text-decoration:none}
        .cpd-btn-sm{padding:6px 14px;border-radius:8px;font-size:12px;text-decoration:none;display:inline-flex;align-items:center;gap:4px;border:none;transition:all .15s}
        .cpd-btn-edit{background:rgba(255,255,255,.2);color:#fff}.cpd-btn-edit:hover{background:rgba(255,255,255,.35);color:#fff;text-decoration:none}

        /* ═══ STATS BAR ═══ */
        .cpd-hero-body{display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap;margin:0 0 8px}
        .cpd-hero-body .cpd-thumb{box-shadow:0 4px 12px rgba(15,23,42,.08);border:1px solid #e2e8f0}
        .cpd-hero-body .cpd-hero-desc{color:#475569;opacity:1;max-height:none}
        .cpd-hero-body .cpd-hero-meta{color:#64748b;opacity:1}
        .cpd-stats{display:flex;gap:8px;margin-top:14px;flex-wrap:wrap}
        .cpd-stat{background:#fff;padding:8px 16px;border-radius:10px;font-size:13px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px;border:1.5px solid #e2e8f0;user-select:none;color:#0f172a}
        .cpd-stat:hover{background:#f8fafc;border-color:#cbd5e1;transform:translateY(-1px)}
        .cpd-stat .cpd-stat-n{font-weight:800;font-size:16px}
        .cpd-stat .cpd-stat-l{opacity:.85;font-size:12px}

      
        .cpd-tabs{display:flex!important;width:100%!important;flex-direction:row!important;align-items:center!important;flex-wrap:nowrap!important;gap:6px!important;overflow-x:auto!important;background:#ffffff!important;border-radius:16px!important;padding:6px!important;border:1.5px solid #e2e8f0!important;margin-top:24px!important;margin-bottom:24px!important;box-shadow:0 4px 16px rgba(15,23,42,.03)!important;box-sizing:border-box!important;-webkit-overflow-scrolling:touch!important;scrollbar-width:none!important}
        .cpd-tabs::-webkit-scrollbar{display:none!important}
        .cpd-tab{flex:1!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important;min-width:max-content!important;height:42px!important;padding:0 16px!important;border-radius:12px!important;font-size:13.5px!important;font-weight:700!important;color:#64748b!important;cursor:pointer!important;border:none!important;white-space:nowrap!important;transition:all .2s cubic-bezier(0.4, 0, 0.2, 1)!important;background:transparent!important;gap:8px!important;user-select:none!important}
        .cpd-tab i{font-size:14px!important;opacity:.85!important;transition:transform .2s ease, opacity .2s ease!important}
        .cpd-tab.active{background:var(--primary-color, #1E3A8A)!important;color:#ffffff!important;font-weight:700!important;box-shadow:0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), .28)!important}
        .cpd-tab.active i{opacity:1!important;transform:scale(1.1)!important}
        .cpd-tab:hover:not(.active){background:#ffffff!important;color:#0f172a!important;box-shadow:0 2px 8px rgba(15,23,42,.06)!important}
        .cpd-tab:hover:not(.active) i{opacity:1!important}
        .cpd-panel{display:none;padding:24px 0;animation:cpdFadeIn .25s ease}.cpd-panel.active{display:block}
        @keyframes cpdFadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

        /* ═══ CARDS ═══ */
        .cpd-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:16px}
        .cpd-card h4{font-size:15px;font-weight:700;color:#1e293b;margin:0 0 12px;display:flex;align-items:center;gap:8px}
        .cpd-desc{color:#475569;font-size:13px;line-height:1.7}

        /* ═══ ACCORDION MÔN HỌC ═══ */
        .hp-acc-item{margin-bottom:10px;border-radius:10px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.06);border:1.5px solid #e2e8f0;transition:border-color .2s}
        .hp-acc-item.open{border-color:#6366f1}
        .hp-acc-header{display:flex;align-items:center;gap:10px;padding:12px 16px;background:#f8fafc;cursor:pointer;user-select:none;transition:background .15s}
        .hp-acc-header:hover{background:#eef2ff}
        .hp-acc-item.open .hp-acc-header{background:#eef2ff}
        .hp-acc-arrow{width:22px;height:22px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;transition:transform .25s,background .2s}
        .hp-acc-item.open .hp-acc-arrow{transform:rotate(90deg);background:#6366f1;color:#fff}
        .hp-acc-title{flex:1;font-size:13px;font-weight:700;color:#1e293b}
        .hp-acc-title strong{color:#6366f1}
        .hp-acc-badge{background:#ede9fe;color:#6366f1;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:600;flex-shrink:0}
        .hp-optional{background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;margin-left:4px}

        .hp-sessions{display:none;padding:10px 14px 14px;background:#fff}
        .hp-acc-item.open .hp-sessions{display:block}
        .roadmap-acc-item .roadmap-header{flex-wrap:wrap}
        .roadmap-acc-item .roadmap-header-files{display:flex;flex:1 1 100%;flex-wrap:wrap;gap:6px;margin-left:32px}
        .roadmap-acc-item .roadmap-header > div:last-child{flex:1 1 100%;flex-wrap:wrap}
        .roadmap-acc-item .roadmap-header-files{display:flex;flex:0 1 auto;flex-wrap:wrap;gap:6px;margin-left:auto}
        .roadmap-acc-item .hp-acc-title{min-width:180px}
        .session-item{margin-bottom:8px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0}
        .session-item.s-open{border-color:#a78bfa}
        .session-header{display:flex;align-items:center;gap:8px;padding:9px 13px;background:#fafafa;cursor:pointer;user-select:none;font-size:12px;font-weight:600;color:#374151;transition:background .15s}
        .session-header:hover{background:#f3f0ff}
        .session-item.s-open .session-header{background:#f3f0ff;color:#6366f1}
        .session-arrow{font-size:10px;transition:transform .2s;color:#94a3b8}
        .session-item.s-open .session-arrow{transform:rotate(90deg);color:#6366f1}
        .session-badge{margin-left:auto;background:#e0e7ff;color:#6366f1;padding:1px 8px;border-radius:12px;font-size:10px;font-weight:600}

        .session-items{display:none;padding:8px 12px 10px 28px;background:#fff;border-top:1px dashed #e2e8f0}
        .session-item.s-open .session-items{display:block}
        .s-item{display:flex;align-items:center;gap:8px;padding:5px 0;font-size:11.5px;color:#475569;border-bottom:1px solid #f1f5f9}
        .s-item:last-child{border-bottom:none}
        .s-item-icon{width:24px;height:24px;border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0}

        .cpd-cdr-item{padding:10px 14px;border-left:3px solid #10b981;margin-bottom:8px;background:#f0fdf4;border-radius:0 8px 8px 0;font-size:13px}

        /* ═══ MODAL ═══ */
        .cpd-overlay{display:none;position:fixed;top:0;left:0;right:0;bottom:0;width:100vw;height:100vh;background:rgba(15,23,42,.6);z-index:10000;justify-content:center;align-items:flex-start;padding:40px 20px;backdrop-filter:blur(6px);overflow-y:auto}
        .cpd-overlay.show{display:flex}
        .cpd-modal{background:#fff;border-radius:18px;width:100%;max-width:680px;margin:auto;border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.12);box-shadow:0 24px 60px rgba(15,23,42,.24);overflow:hidden;animation:cpdSlideIn .25s ease}
        @keyframes cpdSlideIn{from{opacity:0;transform:scale(.96) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
        .cpd-modal-head{background:#fff!important;border-bottom:1px solid #e9eef5;color:#1e293b!important;padding:18px 24px!important;display:flex;justify-content:space-between;align-items:center}
        .cpd-modal-head h4{margin:0;font-weight:800;font-size:18px;color:#1e293b!important;display:inline-flex;align-items:center;gap:10px}
        .cpd-modal-head h4 .modal-icon-badge{width:36px;height:36px;border-radius:10px;background:rgba(var(--primary-rgb, 30, 58, 138), 0.08);color:var(--primary-color, #1E3A8A);display:inline-flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
        .cpd-modal-close{background:#f8fafc!important;border:1px solid #e2e8f0!important;border-radius:8px!important;color:#64748b!important;font-size:18px!important;height:32px!important;width:32px!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;cursor:pointer;line-height:1;transition:all .2s ease}
        .cpd-modal-close:hover{background:rgba(var(--primary-rgb, 30, 58, 138), 0.08)!important;color:var(--primary-color, #1E3A8A)!important;border-color:rgba(var(--primary-rgb, 30, 58, 138), 0.2)!important}
        .cpd-modal-body{padding:24px;max-height:70vh;overflow-y:auto}
        .cpd-modal-empty{text-align:center;padding:40px;color:#94a3b8;font-size:13px}
        .cpd-modal-loading{text-align:center;padding:40px;color:#94a3b8}
        .cpd-modal-loading .spinner{width:32px;height:32px;border:3px solid #e2e8f0;border-top-color:var(--primary-color, #1E3A8A);border-radius:50%;animation:spin .7s linear infinite;margin:0 auto 8px}
        @keyframes spin{to{transform:rotate(360deg)}}

        /* ═══ LIST ITEMS IN MODALS ═══ */
        .cpd-list-item{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-bottom:1px solid #f1f5f9;transition:background .15s;font-size:13px}
        .cpd-list-item:last-child{border-bottom:none}
        .cpd-list-item:hover{background:#f8fafc}
        .cpd-badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:10px;font-weight:600}
        .cpd-badge-active{background:#d1fae5;color:#065f46}
        .cpd-badge-ended{background:#fee2e2;color:#991b1b}
        .cpd-badge-upcoming{background:#fef3c7;color:#92400e}
        .cpd-badge-unknown{background:#f1f5f9;color:#64748b}
        .cpd-badge-completed{background:#d1fae5;color:#065f46}
        .cpd-badge-studying{background:#dbeafe;color:#1d4ed8}

        .cpd-version-badge{display:inline-block;background:#dbeafe;color:#1d4ed8;padding:2px 10px;border-radius:6px;font-size:11px;font-weight:600}

        /* Fluid responsive – no fixed breakpoints needed for base, media queries handle collapse */
        @media(max-width: 767.98px){
            .cpd-hero{padding:16px!important;border-radius:12px!important}
            .cpd-hero-flex{flex-direction:column!important;align-items:center!important;text-align:center!important;gap:14px!important}
            .cpd-thumb,.cpd-thumb-ph{width:120px!important;height:90px!important;margin:0 auto!important;aspect-ratio:auto!important;max-height:90px!important;object-fit:contain!important}
            .cpd-hero-actions{width:100%!important;flex-direction:row!important;flex-wrap:wrap!important;justify-content:flex-start!important;text-align:left!important;align-items:flex-start!important}
            .cpd-hero h2{font-size:clamp(16px,4.5vw,22px)!important;overflow-wrap:anywhere}
            .cpd-hero-desc{max-height:none!important}
            .cpd-tabs{padding:0 4px!important;overflow-x:auto;scrollbar-width:thin}
            .cpd-tab{padding:10px 12px!important;font-size:12px!important;white-space:nowrap}
            .cpd-panel{padding:14px 0!important}
            .cpd-card{padding:16px!important}
            .hp-acc-header{flex-wrap:wrap!important;gap:8px!important;align-items:flex-start!important}
            .session-header{flex-wrap:wrap!important;gap:6px!important}
            .cpd-modal{max-width:calc(100vw - 16px)!important;border-radius:12px!important}
            .cpd-hero-actions{width:100%!important;flex-direction:row!important;flex-wrap:wrap!important;justify-content:flex-start!important;text-align:left!important;align-items:flex-start!important}
            .cpd-hero h2{font-size:clamp(16px,4.5vw,22px)!important;overflow-wrap:anywhere}
            .cpd-hero-desc{max-height:none!important}
            .cpd-tabs{padding:0 4px!important;overflow-x:auto;scrollbar-width:thin}
            .cpd-tab{padding:10px 12px!important;font-size:12px!important;white-space:nowrap}
            .cpd-panel{padding:14px 0!important}
            .cpd-card{padding:16px!important}
            .hp-acc-header{flex-wrap:wrap!important;gap:8px!important;align-items:flex-start!important}
            .session-header{flex-wrap:wrap!important;gap:6px!important}
            .cpd-modal{max-width:calc(100vw - 16px)!important;border-radius:12px!important}
            .cpd-modal-body{padding:16px!important;max-height:70vh!important}
            .cpd-overlay{padding:8px!important}
            .cpd-list-item{flex-wrap:wrap!important;gap:8px!important}
            .cpd-stats{grid-template-columns:repeat(auto-fit,minmax(90px,1fr))!important}
        }
        @media(max-width: 480px){
            .cpd-hero{padding:14px!important}
            .cpd-card{padding:14px!important}
            .cpd-overlay{padding:8px!important}
            .cpd-modal-head{padding:12px 14px!important}
            .cpd-stats{grid-template-columns:repeat(2,minmax(0,1fr))!important}
            .cpd-hero h2{font-size:16px!important}
        }
    </style>


    <div class="col-md-12" style="width:100%;max-width:none;margin:0">
        @if(session('flash_message'))
            <div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>
        @endif

        <x-center.page-header
            :title="$program->ten"
            :thumbnail="$program->thumbnail"
            icon="fa-graduation-cap"
        >
            <x-slot name="meta">
                @if($program->ma)
                    <span class="center-page-header-chip"><i class="fa fa-code"></i> {{ $program->ma }}</span>
                @endif
                @if($program->created_at)
                    <span class="center-page-header-chip"><i class="fa fa-calendar"></i> {{ optional($program->created_at)->format('d/m/Y') }}</span>
                @endif
                @if($program->tac_gia)
                    <span class="center-page-header-chip"><i class="fa fa-user"></i> {{ $program->tac_gia }}</span>
                @endif
                @if(!empty($programCurrentRevisionNumber))
                    <span class="center-page-header-chip"><i class="fa fa-history"></i> Phiên bản: v{{ $programCurrentRevisionNumber }}</span>
                @endif
                @php $lkCourses = $linked_courses ?? ($program->linked_courses ?? collect()); @endphp
                @foreach($lkCourses as $lc)
                    <span class="center-page-header-chip center-page-header-chip--accent">
                        <i class="fa fa-graduation-cap"></i>
                        <a href="/admincp/center/khoa-hoc/{{ $lc->id }}" title="Xem khóa học">{{ $lc->ten }}</a>
                    </span>
                @endforeach
            </x-slot>
            <x-slot name="actions">
                <a href="{{ $indexUrl }}" class="center-page-header-btn">
                    <i class="{{ $indexButtonIcon }}" aria-hidden="true"></i>
                    <span>{{ $indexButtonLabel }}</span>
                </a>
                <a href="{{ $editUrl }}" class="center-page-header-btn">
                    <i class="{{ $editButtonIcon }}" aria-hidden="true"></i>
                    <span>{{ $editButtonLabel }}</span>
                </a>
                <a href="{{ $learnUrl }}" class="center-page-header-btn center-page-header-btn--primary">
                    <i class="{{ $learnButtonIcon }}" aria-hidden="true"></i>
                    <span>{{ $learnButtonLabel }}</span>
                </a>
            </x-slot>
        </x-center.page-header>

        <div class="cpd-stats">
            <div class="cpd-stat" onclick="openStatModal('hocphan')" title="Click để xem danh sách môn học">
                <span>📚</span>
                <span class="cpd-stat-n">{{ $program->hocphan_count }}</span>
                <span class="cpd-stat-l">Môn học</span>
            </div>
            <div class="cpd-stat" onclick="openStatModal('cdr')" title="Click để xem chuẩn đầu ra">
                <span>✅</span>
                <span class="cpd-stat-n">{{ $program->cdr_count }}</span>
                <span class="cpd-stat-l">Chuẩn ĐR</span>
            </div>
            <div class="cpd-stat" onclick="openStatModal('classes')" title="Click để xem danh sách lớp">
                <span>🏫</span>
                <span class="cpd-stat-n">{{ $program->lop_count }}</span>
                <span class="cpd-stat-l">Lớp</span>
            </div>
            <div class="cpd-stat" onclick="openStatModal('lessons')" title="Click để xem bài giảng">
                <span>📖</span>
                <span class="cpd-stat-n">{{ $program->baigiang_count }}</span>
                <span class="cpd-stat-l">Bài giảng</span>
            </div>
            <div class="cpd-stat" onclick="openStatModal('exercises')" title="Click để xem bài tập / bài thi">
                <span>📝</span>
                <span class="cpd-stat-n">{{ $program->baitap_count + $program->exam_count }}</span>
                <span class="cpd-stat-l">BT/Thi</span>
            </div>
            <div class="cpd-stat" onclick="openStatModal('students')" title="Click để xem học viên">
                <span>👥</span>
                <span class="cpd-stat-n">{{ $program->sv_count }}</span>
                <span class="cpd-stat-l">Học viên</span>
            </div>
        </div>

        {{-- ═══ TABS ═══ --}}
        <div class="cpd-tabs">
            <div class="cpd-tab {{ $isOverviewTab ? 'active' : '' }}" data-tab="{{ $tabOverview }}">
                <i class="fa fa-th-large"></i><span>Tổng quan</span>
            </div>
            <div class="cpd-tab {{ $isContentTab ? 'active' : '' }}" data-tab="{{ $tabContent }}">
                <i class="fa fa-book"></i><span>Thông tin chương trình</span>
            </div>
            <div class="cpd-tab {{ $isRulesTab ? 'active' : '' }}" data-tab="{{ $tabRules }}">
                <i class="fa fa-file-text-o"></i><span>Quy định học tập</span>
            </div>
            <div class="cpd-tab {{ $isFaqTab ? 'active' : '' }}" data-tab="{{ $tabFaq }}">
                <i class="fa fa-question-circle-o"></i><span>Câu hỏi thường gặp</span>
            </div>
            <div class="cpd-tab {{ $isContactTab ? 'active' : '' }}" data-tab="{{ $tabContact }}">
                <i class="fa fa-phone"></i><span>{{ $contactTabLabel }}</span>
            </div>
            <div class="cpd-tab {{ $isVersionTab ? 'active' : '' }}" data-tab="{{ $tabVersion }}">
                <i class="fa fa-history"></i><span>{{ $versionTabLabel }}</span>
            </div>
        </div>

        {{-- Tab: Tổng quan --}}
        <div class="cpd-panel {{ $isOverviewTab ? 'active' : '' }}" id="panel-overview">
            @include($overviewPartial)
        </div>

        {{-- Tab: Thông tin CT --}}
        <div class="cpd-panel {{ $isContentTab ? 'active' : '' }}" id="panel-content">
        <div class="cpd-card">
            <h4 style="cursor: pointer; user-select: none; margin: 0;" onclick="const content = this.nextElementSibling; const icon = this.querySelector('i'); if (content.style.display === 'none') { content.style.display = 'block'; icon.style.transform = 'rotate(0deg)'; } else { content.style.display = 'none'; icon.style.transform = 'rotate(-90deg)'; }">
                <i class="fa fa-chevron-down" style="transition: transform 0.2s; margin-right: 8px;"></i> THÔNG TIN CHUNG
            </h4>
            <div style="display: block; margin-top: 16px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13.5px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: table;">
                    <tbody>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; width: 35%; background: #f8fafc; border-right: 1px solid #e2e8f0;">Chứng chỉ</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_chung_chi ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Thời gian bắt đầu - kết thúc</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_thoi_gian ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Loại khóa học</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_loai_khoa_hoc ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Danh mục</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_danh_muc ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Thời lượng</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_thoi_luong ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Số lượng học viên/lớp</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_so_luong_hv ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Học phí</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_hoc_phi ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Quy định chương trình</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_quy_dinh ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Đội ngũ xây dựng</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_doi_ngu ?? 'Đang cập nhật' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Phụ trách</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">{{ $program->meta_phu_trach ?? 'Đang cập nhật' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
            {{-- ▼ LỊCH TRÌNH --}}
            <div class="cpd-card" style="margin-bottom:16px">
                <div class="cpd-card-toggle" onclick="this.parentElement.classList.toggle('collapsed')" style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;user-select:none;margin-bottom:16px">
                    <h4 style="margin:0;font-size:14px;font-weight:700;color:#1e293b;text-transform:uppercase;letter-spacing:.5px">
                        <i class="fa fa-calendar" style="color:var(--primary-color,#1E3A8A);margin-right:6px"></i> Lịch trình
                    </h4>
                    <i class="fa fa-chevron-down cpd-toggle-icon" style="font-size:12px;color:#64748b;transition:transform .25s ease"></i>
                </div>

                {{-- 5 stat cards --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:20px">
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:10px">
                        <span style="font-size:20px">🕒</span>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#1e293b">{{ $program->schedule_duration }}</div>
                            <div style="font-size:11px;color:#64748b">Thời lượng</div>
                        </div>
                    </div>
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:10px">
                        <span style="font-size:20px">📖</span>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#1e293b">{{ $program->schedule_mon_count }} môn</div>
                            <div style="font-size:11px;color:#64748b">Số môn học</div>
                        </div>
                    </div>
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:10px">
                        <span style="font-size:20px">🎖</span>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#1e293b">{{ $program->schedule_cert_count }}</div>
                            <div style="font-size:11px;color:#64748b">Số chứng chỉ</div>
                        </div>
                    </div>
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:10px">
                        <span style="font-size:20px">📝</span>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#1e293b">{{ $program->schedule_exam_count }}</div>
                            <div style="font-size:11px;color:#64748b">Số bài thi</div>
                        </div>
                    </div>
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:10px">
                        <span style="font-size:20px">▶️</span>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#1e293b">{{ $program->schedule_online_class_count }}</div>
                            <div style="font-size:11px;color:#64748b">Số lớp trực tuyến</div>
                        </div>
                    </div>
                </div>

                {{-- Lộ trình dự kiến --}}
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748b;margin-bottom:10px">Lộ trình dự kiến</div>

                @forelse($roadmap as $subject)
                    @php $accId = 'rd-' . $subject['id']; @endphp
                    <div class="hp-acc-item roadmap-acc-item" id="{{ $accId }}-wrap" style="border:1px solid #e2e8f0;border-radius:10px;margin-bottom:8px;overflow:hidden">
                        <div class="roadmap-header" onclick="toggleRd('{{ $subject['id'] }}')"
                             style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;cursor:pointer;background:#f8fafc;user-select:none">
                            <div style="display:flex;align-items:center;gap:8px;flex:1;min-width:0">
                                <i class="fa fa-book-open" style="color:var(--primary-color,#1E3A8A);font-size:13px;flex-shrink:0"></i>
                                <span style="font-size:13px;font-weight:600;color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $subject['ten_monhoc'] }}</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
                                <span class="roadmap-header-files">
                                @foreach($subject['files'] as $file)
                                    <a href="{{ is_array($file) ? ($file['url'] ?? '#') : $file }}"
                                       download
                                       onclick="event.stopPropagation()"
                                       style="display:inline-flex;align-items:center;gap:4px;font-size:11px;background:#fffbeb;color:#92400e;border:1px solid #fde68a;padding:3px 8px;border-radius:6px;text-decoration:none;white-space:nowrap">
                                        📄 {{ is_array($file) ? ($file['name'] ?? 'Tài liệu') : basename($file) }}
                                    </a>
                                @endforeach
                                </span>
                                <i class="fa fa-chevron-down" style="font-size:11px;color:#94a3b8;transition:transform .25s ease"></i>
                            </div>
                        </div>
                        <div id="{{ $accId }}-body" class="hp-sessions" style="padding:0 16px 12px">
                            @forelse($subject['lessons'] as $lesson)
                                <div style="display:flex;align-items:center;gap:8px;padding:8px 0;border-bottom:1px solid #f1f5f9">
                                    <span style="width:24px;height:24px;border-radius:50%;background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A);font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0">{{ $lesson['index'] }}</span>
                                    <span style="font-size:13px;color:#374151">{{ $lesson['title'] }}</span>
                                    <span style="margin-left:auto;background:#ede9fe;color:#7c3aed;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:600">{{ $lesson['content_count'] ?? 0 }} nội dung</span>
                                    @foreach($lesson['files'] ?? [] as $lessonFile)
                                        <a href="{{ $lessonFile['url'] ?? '#' }}" download onclick="event.stopPropagation()" style="margin-left:auto;color:#64748b;font-size:11px;text-decoration:none;white-space:nowrap">
                                            <i class="fa fa-download"></i> {{ $lessonFile['name'] ?? 'Tài liệu' }}
                                        </a>
                                    @endforeach
                                </div>
                            @empty
                                <div style="font-size:12px;color:#94a3b8;padding:8px 0">Chưa có bài học nào.</div>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px">Chưa có lộ trình dự kiến.</div>
                @endforelse
            </div>

            <div class="cpd-card">
                <h4>📚 Danh sách môn học ({{ $program->hocphan_count }})</h4>

                @php
                    $hpSessionsData = [];
                    foreach($hocphans as $hp) {
                        $sessions = json_decode($hp->sessions_json ?? '[]', true);
                        $hpSessionsData[$hp->id] = is_array($sessions) ? $sessions : [];
                    }
                @endphp

                @forelse($hocphans as $hp)
                    @php $sessions = $hpSessionsData[$hp->id] ?? []; @endphp
                    <div class="hp-acc-item" id="hp-acc-{{ $hp->id }}">

                        <div class="hp-acc-header" onclick="toggleHp({{ $hp->id }})">
                            <span class="hp-acc-arrow">▶</span>
                            <span class="hp-acc-title">
                        <strong>{{ $hp->mahocphan }}</strong>
                        <span style="font-weight:400;color:#374151;margin-left:6px">{{ $hp->tenhocphan }}</span>
                        @if(!$hp->bat_buoc)<span class="hp-optional">Tự chọn</span>@endif
                    </span>
                            <span class="hp-acc-badge">{{ count($sessions) }} buổi</span>
                        </div>

                        <div class="hp-sessions">
                            @if(count($sessions) === 0)
                                <div style="text-align:center;padding:16px;color:#94a3b8;font-size:12px">Chưa có buổi học nào</div>
                            @else
                                @foreach($sessions as $sIdx => $session)
                                    @php
                                        $items = $session['comps'] ?? $session['items'] ?? [];
                                        $sessionName = $session['ten'] ?? ($session['name'] ?? ('Buổi ' . ($sIdx + 1)));
                                        $iconMap = ['video'=>'🎬','audio'=>'🎵','scorm'=>'📦','xapi'=>'🧩','doc'=>'📄','hw'=>'📝','exam'=>'🎯','quiz'=>'📋'];
                                        $colorMap = ['video'=>'#dbeafe','audio'=>'#fce7f3','scorm'=>'#dcfce7','xapi'=>'#fef9c3','doc'=>'#f1f5f9','hw'=>'#fff7ed','exam'=>'#ffe4e6','quiz'=>'#ede9fe'];
                                    @endphp
                                    <div class="session-item" id="si-{{ $hp->id }}-{{ $sIdx }}">
                                        <div class="session-header" onclick="toggleSession({{ $hp->id }},{{ $sIdx }})">
                                            <span class="session-arrow">▶</span>
                                            <span>📅 {{ $sessionName }}</span>
                                            @if(count($items) > 0)
                                                <span class="session-badge">{{ count($items) }} nội dung</span>
                                            @endif
                                        </div>
                                        <div class="session-items">
                                            @if(count($items) === 0)
                                                <div style="color:#94a3b8;font-size:11px;padding:4px 0">Chưa có nội dung</div>
                                            @else
                                                @foreach($items as $item)
                                                    @php
                                                        $itype = $item['type'] ?? 'doc';
                                                        $iname = $item['ten'] ?? ($item['name'] ?? ('Nội dung #' . ($loop->index+1)));
                                                        $iicon = $iconMap[$itype] ?? '📄';
                                                        $icolor = $colorMap[$itype] ?? '#f1f5f9';
                                                    @endphp
                                                    <div class="s-item">
                                                        <span class="s-item-icon" style="background:{{ $icolor }}">{{ $iicon }}</span>
                                                        <span>{{ $iname }}</span>
                                                        <span style="margin-left:auto;font-size:10px;color:#94a3b8;text-transform:uppercase">{{ $itype }}</span>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="text-align:center;padding:30px;color:#94a3b8">Chưa có môn học nào</div>
                @endforelse
            </div>
            <div class="cpd-card">
                <h4>🎓 Chuẩn đầu ra ({{ $program->cdr_count }})</h4>
                @forelse($cdrs as $cdr)
                    <div class="cpd-cdr-item">
                        <strong style="color:#059669">{{ $cdr->ten_cdr }}</strong>: {{ $cdr->noidung }}
                    </div>
                @empty
                    <div style="text-align:center;padding:20px;color:#94a3b8">Chưa có chuẩn đầu ra</div>
                @endforelse
            </div>

            @include($studentReviewsPartial)
        </div>

        <div class="cpd-panel {{ $isRulesTab ? 'active' : '' }}" id="panel-rules">
            @include($learningRulesPartial)
        </div>

        {{-- Tab: FAQ --}}
        <div class="cpd-panel {{ $isFaqTab ? 'active' : '' }}" id="panel-faq">
            @include($faqPartial)
        </div>

        {{-- Tab: Liên hệ hỗ trợ --}}
        <div class="cpd-panel {{ $isContactTab ? 'active' : '' }}" id="panel-contact">
            @include($contactPartial ?? 'trungtam.program.partials.program_contact')
        </div>

        {{-- Tab: Lịch sử phiên bản --}}
        <div class="cpd-panel {{ $isVersionTab ? 'active' : '' }}" id="panel-version">
            @include($programVersionPartial ?? 'trungtam.program.partials.program_versions')
        </div>

    </div>

    {{-- ═══ STAT MODALS ═══ --}}
    <div class="cpd-overlay" id="statOverlay" onclick="if(event.target===this)closeStatModal()">
        <div class="cpd-modal">
            <div class="cpd-modal-head">
                <h4 id="statModalTitle">—</h4>
                <button class="cpd-modal-close" onclick="closeStatModal()">&times;</button>
            </div>
            <div class="cpd-modal-body" id="statModalBody">
                <div class="cpd-modal-loading"><div class="spinner"></div><span>Đang tải...</span></div>
            </div>
        </div>
    </div>

    <script>
        // Move overlay to body
        document.querySelectorAll('.cpd-overlay').forEach(function(el){ document.body.appendChild(el); });

        // ═══ TABS ═══
        document.querySelectorAll('.cpd-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                const panel = document.getElementById('panel-' + tab.dataset.tab);

                if (!panel) {
                    return;
                }

                document.querySelectorAll('.cpd-tab').forEach(function(t) { t.classList.remove('active'); });
                document.querySelectorAll('.cpd-panel').forEach(function(p) { p.classList.remove('active'); });
                tab.classList.add('active');
                panel.classList.add('active');

                const url = new URL(window.location.href);
                url.searchParams.set('tab', tab.dataset.tab);
                window.history.replaceState({}, '', url);
            });
        });

        // ═══ AJAX PAGINATION FOR ALL TAB PANELS & CARDS ═══
        document.addEventListener('click', function(e) {
            let paginationLink = e.target.closest('.center-pagination a');
            if (!paginationLink) return;

            e.preventDefault();
            let targetUrl = paginationLink.getAttribute('href');
            if (!targetUrl) return;

            let targetContainer = paginationLink.closest('#student-reviews')
                || paginationLink.closest('.cpd-panel.active')
                || paginationLink.closest('.cpd-panel')
                || paginationLink.closest('.cpd-card');

            if (!targetContainer) return;

            targetContainer.style.opacity = '0.5';
            targetContainer.style.pointerEvents = 'none';

            fetch(targetUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function(res) { return res.text(); })
            .then(function(html) {
                let parser = new DOMParser();
                let doc = parser.parseFromString(html, 'text/html');

                let containerId = targetContainer.id;
                let newContent = containerId ? doc.getElementById(containerId) : null;

                if (newContent && targetContainer) {
                    targetContainer.innerHTML = newContent.innerHTML;
                    targetContainer.style.opacity = '1';
                    targetContainer.style.pointerEvents = 'auto';
                } else {
                    window.location.href = targetUrl;
                    return;
                }

                let topOffset = targetContainer.getBoundingClientRect().top + window.pageYOffset - 80;
                window.scrollTo({ top: topOffset, behavior: 'smooth' });
            })
            .catch(function(err) {
                console.error('AJAX Pagination Error:', err);
                window.location.href = targetUrl;
            });
        });

        // ═══ ACCORDION (3 cấp) ═══
        function toggleRd(subjectId) {
            let el = document.getElementById('rd-' + subjectId + '-wrap');

            if (!el) {
                return;
            }

            let isOpen = el.classList.contains('open');
            document.querySelectorAll('.roadmap-acc-item.open').forEach(function(item) {
                item.classList.remove('open');
            });

            if (!isOpen) {
                el.classList.add('open');
            }
        }

        function toggleHp(hpId) {
            let el = document.getElementById('hp-acc-' + hpId);
            let isOpen = el.classList.contains('open');
            document.querySelectorAll('.hp-acc-item.open').forEach(function(item) {
                item.classList.remove('open');
                item.querySelectorAll('.session-item.s-open').forEach(function(si) { si.classList.remove('s-open'); });
            });

            if (!isOpen) el.classList.add('open');
        }

        function toggleSession(hpId, sIdx) {
            let el = document.getElementById('si-' + hpId + '-' + sIdx);
            let isOpen = el.classList.contains('s-open');
            let parent = document.getElementById('hp-acc-' + hpId);
            parent.querySelectorAll('.session-item.s-open').forEach(function(si) { si.classList.remove('s-open'); });

            if (!isOpen) el.classList.add('s-open');
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.hp-acc-item')) {
                document.querySelectorAll('.hp-acc-item.open').forEach(function(item) {
                    item.classList.remove('open');
                    item.querySelectorAll('.session-item.s-open').forEach(function(si) { si.classList.remove('s-open'); });
                });
            }
        });

        let _programId = {{ $program->id }};
        let baseUrl = '{{ url("/admincp/center/chuong-trinh") }}';
        let _statApiMap = {
            hocphan:  { title: 'Danh sách Môn học', icon: '<span class="pg-summary-icon red" style="width:36px;height:36px;font-size:16px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center"><i class="fa fa-book"></i></span>', url: baseUrl + '/' + _programId + '/api/hocphan' },
            cdr:      { title: 'Chuẩn đầu ra', icon: '<span class="pg-summary-icon green" style="width:36px;height:36px;font-size:16px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center"><i class="fa fa-check-circle"></i></span>', url: baseUrl + '/' + _programId + '/api/cdr' },
            classes:  { title: 'Danh sách Lớp học', icon: '<span class="pg-summary-icon amber" style="width:36px;height:36px;font-size:16px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center"><i class="fa fa-users"></i></span>', url: baseUrl + '/' + _programId + '/api/classes' },
            lessons:  { title: 'Bài giảng / Nội dung', icon: '<span class="pg-summary-icon blue" style="width:36px;height:36px;font-size:16px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center"><i class="fa fa-file-text-o"></i></span>', url: baseUrl + '/' + _programId + '/api/lessons' },
            students: { title: 'Danh sách Học viên', icon: '<span class="pg-summary-icon magenta" style="width:36px;height:36px;font-size:16px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center"><i class="fa fa-graduation-cap"></i></span>', url: baseUrl + '/' + _programId + '/api/students' },
            exercises:{ title: 'Bài tập / Bài thi', icon: '<span class="pg-summary-icon purple" style="width:36px;height:36px;font-size:16px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center"><i class="fa fa-pencil-square-o"></i></span>', url: baseUrl + '/' + _programId + '/api/exercises' }
        };

        function openStatModal(type) {
            let cfg = _statApiMap[type];

            if (!cfg) return;

            document.getElementById('statModalTitle').innerHTML = '<div style="display:flex;align-items:center;gap:12px">' + cfg.icon + '<span style="font-size:17px;font-weight:800;color:#0f172a">' + cfg.title + '</span></div>';
            document.getElementById('statModalBody').innerHTML = '<div class="cpd-modal-loading"><div class="spinner"></div><span>Đang tải...</span></div>';
            document.getElementById('statOverlay').classList.add('show');
            document.body.style.overflow = 'hidden';

            fetch(cfg.url)
                .then(function(r){ return r.json(); })
                .then(function(data){ renderStatModal(type, data); })
                .catch(function(){ document.getElementById('statModalBody').innerHTML = '<div class="cpd-modal-empty">❌ Lỗi tải dữ liệu</div>'; });
        }

        function closeStatModal() {
            document.getElementById('statOverlay').classList.remove('show');
            document.body.style.overflow = '';
        }

        function renderStatModal(type, data) {
            let body = document.getElementById('statModalBody');
            let html = '';

            if (type === 'hocphan') {
                if (!data.length) { body.innerHTML = '<div class="cpd-modal-empty">Chưa có môn học nào</div>'; return; }
                html = '<div style="font-size:12px;color:#94a3b8;margin-bottom:12px">Tổng: ' + data.length + ' môn học </div>';
                data.forEach(function(hp) {
                    html += '<div class="cpd-list-item">'
                        + '<div><strong style="color:#6366f1">' + (hp.mahocphan||'') + '</strong>'
                        + '<span style="margin-left:8px">' + hp.tenhocphan + '</span>'
                        + '<span style="color:#94a3b8;margin-left:6px">(' + (hp.so_buoi || 0) + ' Buổi)</span>'
                        + (hp.bat_buoc ? '' : '<span style="color:#f59e0b;font-size:10px;margin-left:4px">Tự chọn</span>')
                        + '</div></div>';
                });
            }
            else if (type === 'cdr') {
                if (!data.length) { body.innerHTML = '<div class="cpd-modal-empty">Chưa có chuẩn đầu ra</div>'; return; }
                html = '<div style="font-size:12px;color:#94a3b8;margin-bottom:12px">Tổng: ' + data.length + ' chuẩn đầu ra</div>';
                data.forEach(function(c) {
                    html += '<div class="cpd-cdr-item"><strong style="color:#059669">' + c.ten_cdr + '</strong>: ' + c.noidung + '</div>';
                });
            }
            else if (type === 'classes') {
                if (!data.length) { body.innerHTML = '<div class="cpd-modal-empty">Chưa có lớp nào</div>'; return; }
                html = '<div style="font-size:12px;color:#94a3b8;margin-bottom:12px">Tổng: ' + data.length + ' lớp</div>';
                html += '<table style="width:100%;border-collapse:collapse;font-size:13px"><thead><tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0">'
                    + '<th style="padding:8px 12px;text-align:left">Tên lớp</th>'
                    + '<th style="padding:8px 12px;text-align:center">Học viên</th>'
                    + '<th style="padding:8px 12px;text-align:center">Trạng thái</th>'
                    + '<th style="padding:8px 12px;text-align:center">Thao tác</th>'
                    + '</tr></thead><tbody>';
                data.forEach(function(c) {
                    let badgeClass = 'cpd-badge-' + c.trang_thai_class;
                    html += '<tr style="border-bottom:1px solid #f1f5f9">'
                        + '<td style="padding:8px 12px"><strong>' + (c.ten_lop || 'Lớp #' + c.id) + '</strong>'
                        + (c.ngay_bat_dau ? '<br><small style="color:#94a3b8">' + c.ngay_bat_dau + ' → ' + (c.ngay_ket_thuc||'...') + '</small>' : '')
                        + '</td>'
                        + '<td style="padding:8px 12px;text-align:center">' + c.sv_count + '</td>'
                        + '<td style="padding:8px 12px;text-align:center"><span class="cpd-badge ' + badgeClass + '">' + c.trang_thai_text + '</span></td>'
                        + '<td style="padding:8px 12px;text-align:center"><a href="' + c.detail_url + '" style="color:#6366f1;font-weight:600;text-decoration:none"><i class="fa fa-eye"></i> Chi tiết</a></td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
            }
            else if (type === 'lessons') {
                if (!data.length) { body.innerHTML = '<div class="cpd-modal-empty">Chưa có bài giảng nào</div>'; return; }
                html = '<div style="font-size:12px;color:#94a3b8;margin-bottom:12px">Tổng: ' + data.length + ' bài giảng</div>';
                data.forEach(function(l) {
                    let typeIcon = l.loai === 'video' ? '🎬' : (l.loai === 'audio' ? '🎵' : (l.loai === 'scorm' ? '📦' : '📄'));
                    let typeBg = l.loai === 'video' ? '#dbeafe' : (l.loai === 'audio' ? '#fce7f3' : (l.loai === 'scorm' ? '#dcfce7' : '#f1f5f9'));
                    html += '<div class="cpd-list-item">'
                        + '<div style="display:flex;align-items:center;gap:10px">'
                        + '<span style="width:32px;height:32px;border-radius:6px;background:' + typeBg + ';display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0">' + typeIcon + '</span>'
                        + '<div><strong>' + l.ten + '</strong>'
                        + (l.duration_minutes ? '<br><small style="color:#94a3b8">' + l.duration_minutes + ' phút</small>' : '')
                        + '</div></div>'
                        + '<span class="cpd-badge" style="background:#f1f5f9;color:#64748b">' + (l.loai || 'doc') + '</span>'
                        + '</div>';
                });
            }
            else if (type === 'students') {
                if (!data.length) { body.innerHTML = '<div class="cpd-modal-empty">Chưa có học viên nào</div>'; return; }
                html = '<div style="font-size:12px;color:#94a3b8;margin-bottom:12px">Tổng: ' + data.length + ' bản ghi</div>';
                html += '<table style="width:100%;border-collapse:collapse;font-size:13px"><thead><tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0">'
                    + '<th style="padding:8px 12px;text-align:left">Mã SV</th>'
                    + '<th style="padding:8px 12px;text-align:left">Họ tên</th>'
                    + '<th style="padding:8px 12px;text-align:left">Lớp</th>'
                    + '<th style="padding:8px 12px;text-align:center">Trạng thái</th>'
                    + '</tr></thead><tbody>';
                data.forEach(function(s) {
                    let stClass = s.trang_thai == 0 ? 'cpd-badge-studying' : 'cpd-badge-completed';
                    let stText = s.trang_thai == 0 ? 'Đang học' : 'Hoàn thành';
                    html += '<tr style="border-bottom:1px solid #f1f5f9">'
                        + '<td style="padding:8px 12px"><strong style="color:#6366f1">' + s.masv + '</strong></td>'
                        + '<td style="padding:8px 12px">' + (s.ho_ten || s.masv) + '</td>'
                        + '<td style="padding:8px 12px">' + (s.ten_lop || '—') + '</td>'
                        + '<td style="padding:8px 12px;text-align:center"><span class="cpd-badge ' + stClass + '">' + stText + '</span></td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
            }
            else if (type === 'exercises') {
                let bt = data.bai_tap || [];
                let quiz = data.quiz || [];
                let exam = data.exam || [];

                if (!bt.length && !quiz.length && !exam.length) {
                    body.innerHTML = '<div class="cpd-modal-empty">Chưa có bài tập / bài thi nào</div>';
                    return;
                }

                if (bt.length) {
                    html += '<h5 style="font-size:14px;font-weight:700;color:#1e293b;margin:0 0 10px">📝 Bài tập (' + bt.length + ')</h5>';
                    bt.forEach(function(b) {
                        html += '<div class="cpd-list-item">'
                            + '<div><strong>' + (b.ten || b.tieu_de || 'Bài tập #' + b.id) + '</strong>'
                            + '<br><small style="color:#94a3b8">Lớp: ' + (b.ten_lop||'—') + (b.han_nop ? ' · Hạn: ' + b.han_nop : '') + '</small></div></div>';
                    });
                }

                if (quiz.length) {
                    html += '<h5 style="font-size:14px;font-weight:700;color:#1e293b;margin:16px 0 10px">📋 Quiz (' + quiz.length + ')</h5>';
                    quiz.forEach(function(q) {
                        html += '<div class="cpd-list-item">'
                            + '<div><strong>' + (q.title || 'Quiz #' + q.id) + '</strong>'
                            + '<br><small style="color:#94a3b8">Lớp: ' + (q.ten_lop||'—') + (q.duration_minutes ? ' · ' + q.duration_minutes + ' phút' : '') + '</small></div>'
                            + '<span class="cpd-badge" style="background:#dbeafe;color:#1d4ed8">' + (q.status||'draft') + '</span>'
                            + '</div>';
                    });
                }

                if (exam.length) {
                    html += '<h5 style="font-size:14px;font-weight:700;color:#1e293b;margin:16px 0 10px">🎯 Bài thi (' + exam.length + ')</h5>';
                    exam.forEach(function(e) {
                        html += '<div class="cpd-list-item">'
                            + '<div><strong>' + (e.ten || 'Đề thi #' + e.id) + '</strong>'
                            + (e.thoi_gian ? '<br><small style="color:#94a3b8">' + e.thoi_gian + ' phút</small>' : '')
                            + '</div></div>';
                    });
                }
            }

            body.innerHTML = html || '<div class="cpd-modal-empty">Không có dữ liệu</div>';
        }

        document.querySelectorAll('[onclick*="rd-"]').forEach(function(header) {
            header.addEventListener('click', function() {
                const icon = this.querySelector('.fa-chevron-down');

                if (icon) {
                    icon.style.transform = icon.style.transform === 'rotate(180deg)' ? '' : 'rotate(180deg)';
                }
            });
        });

    </script>
@stop

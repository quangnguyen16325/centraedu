@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', $program->ten . ' — Chi tiết chương trình')
@section('content')
    <style>
        /* ═══ STAT CARDS BELOW HEADER (Sync with /admincp/center/recordings) ═══ */
        .pg-summary-stats {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(145px, 1fr)) !important;
            gap: 14px !important;
            margin: 0 0 24px !important;
        }

        .pg-summary-stat {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            min-height: 84px !important;
            padding: 14px 16px !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .03) !important;
            transition: all .25s ease !important;
            cursor: pointer !important;
            user-select: none !important;
        }

        .pg-summary-stat:hover {
            border-color: var(--primary-color, #1E3A8A) !important;
            box-shadow: 0 10px 30px rgba(var(--primary-rgb, 30, 58, 138), .12) !important;
            transform: translateY(-3px) !important;
        }

        .pg-summary-stat strong,
        .pg-summary-stat small {
            display: block !important;
        }

        .pg-summary-stat strong {
            color: #0f172a !important;
            font-size: 22px !important;
            font-weight: 900 !important;
            line-height: 1.1 !important;
        }

        .pg-summary-stat small {
            margin-top: 4px !important;
            color: #64748b !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: .4px !important;
            text-transform: uppercase !important;
        }

        .pg-summary-icon {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 44px !important;
            height: 44px !important;
            flex: 0 0 44px !important;
            border-radius: 14px !important;
            font-size: 18px !important;
        }

        .pg-summary-icon.red { background: rgba(var(--primary-rgb, 30, 58, 138), .08) !important; color: var(--primary-color, #1E3A8A) !important; }
        .pg-summary-icon.green { background: #ecfdf5 !important; color: #10b981 !important; }
        .pg-summary-icon.blue { background: #eff6ff !important; color: #3b82f6 !important; }
        .pg-summary-icon.amber { background: #fff7ed !important; color: #d97706 !important; }
        .pg-summary-icon.purple { background: #f5f3ff !important; color: #8b5cf6 !important; }
        .pg-summary-icon.magenta { background: #fae8ff !important; color: #c026d3 !important; }

        /* ═══ TABS (Ultra-Modern Segmented Pill Bar - Evenly Distributed 100% Width) ═══ */
        .cpd-tabs {
            display: flex !important;
            width: 100% !important;
            flex-direction: row !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            gap: 6px !important;
            overflow-x: auto !important;
            background: #ffffff !important;
            border-radius: 16px !important;
            padding: 6px !important;
            border: 1.5px solid #e2e8f0 !important;
            margin-bottom: 24px !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .03) !important;
            box-sizing: border-box !important;
            font-family: Inter, system-ui, -apple-system, sans-serif !important;
            -webkit-overflow-scrolling: touch !important;
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
        .cpd-tabs::-webkit-scrollbar {
            display: none !important;
        }

        .cpd-tab {
            flex: 1 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
            min-width: max-content !important;
            height: 42px !important;
            padding: 0 16px !important;
            border-radius: 12px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            color: #64748b !important;
            cursor: pointer !important;
            border: none !important;
            white-space: nowrap !important;
            transition: all .2s cubic-bezier(0.4, 0, 0.2, 1) !important;
            background: transparent !important;
            gap: 8px !important;
            user-select: none !important;
        }

        .cpd-tab i {
            font-size: 14px !important;
            opacity: .85 !important;
            transition: transform .2s ease, opacity .2s ease !important;
        }

        .cpd-tab.active {
            background: var(--primary-color, #1E3A8A) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), .28) !important;
        }

        .cpd-tab.active i {
            opacity: 1 !important;
            transform: scale(1.1) !important;
        }

        .cpd-tab:hover:not(.active) {
            background: #ffffff !important;
            color: #0f172a !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .06) !important;
        }

        .cpd-tab:hover:not(.active) i {
            opacity: 1 !important;
        }

        .cpd-panel {
            display: none;
            padding: 4px 0;
            animation: cpdFadeIn .25s ease;
        }

        .cpd-panel.active {
            display: block;
        }

        @keyframes cpdFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ═══ CARDS ═══ */
        .cpd-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .03);
            font-family: Inter, system-ui, -apple-system, sans-serif;
        }

        .cpd-card h4 {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 16px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cpd-desc {
            color: #475569;
            font-size: 13.5px;
            line-height: 1.7;
        }

        /* ═══ ACCORDION MÔN HỌC ═══ */
        .hp-acc-item {
            margin-bottom: 10px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
            border: 1.5px solid #e2e8f0;
            transition: border-color .2s;
        }

        .hp-acc-item.open {
            border-color: #7c3aed;
        }

        .hp-acc-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #f8fafc;
            cursor: pointer;
            user-select: none;
            transition: background .15s;
        }

        .roadmap-acc-item .hp-acc-header {
            flex-wrap: wrap;
        }

        .roadmap-acc-item .hp-acc-title {
            min-width: 180px;
        }

        .roadmap-files {
            display: flex;
            flex: 1 1 100%;
            flex-wrap: wrap;
            gap: 6px;
            margin-left: 32px;
        }

        .roadmap-files {
            display: flex;
            flex: 0 1 auto;
            flex-wrap: wrap;
            gap: 6px;
            margin-left: auto;
        }

        .roadmap-files a {
            display: inline-flex !important;
            align-items: center;
            gap: 4px;
        }

        .roadmap-files > a {
            display: none !important;
        }

        .roadmap-acc-item.documents-open .roadmap-files > a {
            display: inline-flex !important;
        }

        .roadmap-doc-button,
        .roadmap-download-all {
            border: 1px solid #fde68a;
            border-radius: 16px;
            padding: 4px 10px;
            background: #fffbeb;
            color: #92400e;
            font-size: 11px;
            cursor: pointer;
        }

        .roadmap-download-all {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #4338ca;
        }

        #documentOverlay .cpd-modal {
            width: min(620px, calc(100vw - 32px));
            max-height: min(720px, calc(100vh - 48px));
            margin: auto;
            border: 0 !important;
            overflow: hidden;
        }

        #documentOverlay .cpd-modal-head {
            background: #ffffff !important;
            padding: 18px 24px;
            border: 0;
            border-bottom: 1px solid #e2e8f0;
        }

        #documentOverlay .cpd-modal-head h4 {
            color: #172033 !important;
            font-size: 18px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #documentOverlay .document-modal-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #fef2f2;
            color: var(--primary-color, #1E3A8A);
            font-size: 14px;
            flex-shrink: 0;
        }

        #documentOverlay .cpd-modal-close {
            color: #64748b !important;
            border: 0 !important;
            background: #f1f5f9 !important;
            box-shadow: none;
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 50%;
            font-size: 20px;
            line-height: 1;
            font-weight: 400;
            opacity: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #documentOverlay .cpd-modal-close:hover {
            background: #fee2e2 !important;
            color: #ef4444 !important;
        }

        #documentOverlay .cpd-modal-body {
            max-height: 560px;
            overflow-y: auto;
        }

        @media (max-width: 576px) {
            #documentOverlay .cpd-modal {
                width: calc(100vw - 20px);
                max-height: calc(100vh - 24px);
            }

            #documentOverlay .cpd-modal-head {
                padding: 14px 16px;
            }

            #documentOverlay .cpd-modal-body {
                padding: 12px 14px;
            }

            #documentOverlay .document-row {
                align-items: center !important;
            }

            #documentOverlay .document-row > span {
                min-width: 0;
                flex: 1 1 auto;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            #documentOverlay .document-row .btn {
                flex-shrink: 0;
            }
        }


        .hp-acc-header:hover {
            background: #f5f3ff;
        }

        .hp-acc-item.open .hp-acc-header {
            background: #f5f3ff;
        }

        .hp-acc-arrow {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ede9fe;
            color: #7c3aed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
            transition: transform .25s, background .2s;
        }

        .hp-acc-item.open .hp-acc-arrow {
            transform: rotate(90deg);
            background: #7c3aed;
            color: #ffffff;
        }

        .hp-acc-title {
            flex: 1;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .hp-acc-title strong {
            color: #7c3aed;
        }

        .hp-acc-badge {
            background: #ede9fe;
            color: #7c3aed;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .hp-optional {
            background: #fef3c7;
            color: #92400e;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            margin-left: 4px;
        }

        .hp-sessions {
            display: none;
            padding: 10px 14px 14px;
            background: #ffffff;
        }

        .hp-acc-item.open .hp-sessions {
            display: block;
        }


        .session-item {
            margin-bottom: 8px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .session-item.s-open {
            border-color: #c4b5fd;
        }

        .session-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            background: #fafafa;
            cursor: pointer;
            user-select: none;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            transition: background .15s;
        }

        .session-header:hover {
            background: #f5f3ff;
        }

        .session-item.s-open .session-header {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .session-arrow {
            font-size: 10px;
            transition: transform .2s;
            color: #94a3b8;
        }

        .session-item.s-open .session-arrow {
            transform: rotate(90deg);
            color: #7c3aed;
        }

        .session-badge {
            margin-left: auto;
            background: #ede9fe;
            color: #7c3aed;
            padding: 1px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
        }

        .session-items {
            display: none;
            padding: 8px 12px 10px 28px;
            background: #ffffff;
            border-top: 1px dashed #e2e8f0;
        }

        .session-item.s-open .session-items {
            display: block;
        }

        .s-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 0;
            font-size: 11.5px;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
        }

        .s-item:last-child {
            border-bottom: none;
        }

        .s-item-icon {
            width: 24px;
            height: 24px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            flex-shrink: 0;
        }

        .cpd-cdr-item {
            padding: 10px 14px;
            border-left: 3px solid #10b981;
            margin-bottom: 8px;
            background: #f0fdf4;
            border-radius: 0 8px 8px 0;
            font-size: 13px;
        }

        /* ═══ MODAL ═══ */
        .cpd-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, .6);
            z-index: 10000;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            backdrop-filter: blur(6px);
            overflow-y: auto;
        }

        @media(max-width: 1280px) {
            .pg-summary-stats { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 12px !important; }
        }

        @media(max-width: 767.98px) {
            .pg-summary-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px !important; }
            .cpd-tabs { padding: 4px !important; }
            .cpd-tab { padding: 8px 12px !important; font-size: 12px !important; }
            .hp-acc-header { flex-wrap: wrap !important; gap: 8px !important; }
            .session-header { flex-wrap: wrap !important; }
        }

        @media(max-width: 480px) {
            .cpd-card { padding: 16px !important; }
            .cpd-overlay { padding: 16px !important; }
            .cpd-modal-head { padding: 14px 16px !important; }
            .pg-summary-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 8px !important; }
            .pg-summary-stat { padding: 12px 10px !important; gap: 10px !important; min-height: 72px !important; }
            .pg-summary-stat strong { font-size: 19px !important; }
            .pg-summary-stat small { font-size: 10px !important; }
            .pg-summary-icon { width: 38px !important; height: 38px !important; flex: 0 0 38px !important; font-size: 16px !important; }
        }

        .cpd-overlay.show { display: flex; }

        .cpd-modal {
            background: #fff;
            border-radius: 18px;
            width: 100%;
            max-width: 680px;
            margin: auto;
            border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.12);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
            overflow: hidden;
            animation: cpdSlideIn .25s ease;
        }

        @keyframes cpdSlideIn {
            from { opacity: 0; transform: scale(.96) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .cpd-modal-head {
            background: #ffffff !important;
            border-bottom: 1px solid #e9eef5;
            color: #1e293b !important;
            padding: 18px 24px !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cpd-modal-head h4 {
            margin: 0;
            font-weight: 800;
            font-size: 18px;
            color: #1e293b !important;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .cpd-modal-head h4 .modal-icon-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
            color: var(--primary-color, #1E3A8A);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .cpd-modal-close {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            color: #64748b !important;
            font-size: 18px !important;
            height: 32px !important;
            width: 32px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer;
            line-height: 1;
            transition: all .2s ease;
        }

        .cpd-modal-close:hover {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
            color: var(--primary-color, #1E3A8A) !important;
            border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.2) !important;
        }

        .cpd-modal-body {
            padding: 24px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .cpd-modal-empty {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
            font-size: 13px;
        }

        .cpd-modal-loading {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
        }

        .cpd-modal-loading .spinner {
            width: 32px;
            height: 32px;
            border: 3px solid #e2e8f0;
            border-top-color: #7c3aed;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            margin: 0 auto 8px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* ═══ LIST ITEMS IN MODALS ═══ */
        .cpd-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            transition: background .15s;
            font-size: 13px;
        }

        .cpd-list-item:last-child { border-bottom: none; }

        .cpd-list-item:hover { background: #f8fafc; }

        .cpd-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .cpd-badge-active { background: #d1fae5; color: #065f46; }
        .cpd-badge-ended { background: #fee2e2; color: #991b1b; }
        .cpd-badge-upcoming { background: #fef3c7; color: #92400e; }
        .cpd-badge-unknown { background: #f1f5f9; color: #64748b; }
        .cpd-badge-completed { background: #d1fae5; color: #065f46; }
        .cpd-badge-studying { background: #dbeafe; color: #1d4ed8; }

        .cpd-version-badge {
            display: inline-block;
            background: #dbeafe !important;
            color: #1d4ed8 !important;
            border-color: #bfdbfe !important;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
    </style>

    <div class="col-md-12" style="width:100%;max-width:none;margin:0">
        @if(session('flash_message'))
            <div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>
        @endif

        @php
            $linkedCourses = $program->linked_courses ?? collect();
        @endphp
        <x-center.page-header
            :title="$program->ten"
            :thumbnail="$program->thumbnail"
            icon="fa-graduation-cap"
        >
            <x-slot name="meta">
                @if(!empty($program->ma))
                    <span class="center-page-header-chip"><i class="fa fa-code"></i> {{ $program->ma }}</span>
                @endif
                @if(!empty($program->created_at))
                    <span class="center-page-header-chip"><i class="fa fa-calendar"></i> {{ $program->created_at_display ?? \Carbon\Carbon::parse($program->created_at)->format('d/m/Y') }}</span>
                @endif
                @if(!empty($program->tac_gia))
                    <span class="center-page-header-chip"><i class="fa fa-user"></i> {{ $program->tac_gia }}</span>
                @endif
                @if(!empty($programCurrentRevisionNumber))
                    <span class="center-page-header-chip"><i class="fa fa-history"></i> Phiên bản: v{{ $programCurrentRevisionNumber }}</span>
                @endif
                @foreach($linkedCourses as $lc)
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

        {{-- ═══ STAT CARDS BELOW HEADER (Matching /admincp/center/recordings) ═══ --}}
        <div class="pg-summary-stats">
            <div class="pg-summary-stat" onclick="openStatModal('hocphan')" title="Click để xem danh sách môn học">
                <span class="pg-summary-icon red"><i class="fa fa-book"></i></span>
                <span><strong>{{ $program->hocphan_count }}</strong><small>Môn học</small></span>
            </div>
            <div class="pg-summary-stat" onclick="openStatModal('cdr')" title="Click để xem chuẩn đầu ra">
                <span class="pg-summary-icon green"><i class="fa fa-check-circle"></i></span>
                <span><strong>{{ $program->cdr_count }}</strong><small>Chuẩn ĐR</small></span>
            </div>
            <div class="pg-summary-stat" onclick="openStatModal('classes')" title="Click để xem danh sách lớp">
                <span class="pg-summary-icon amber"><i class="fa fa-users"></i></span>
                <span><strong>{{ $program->lop_count }}</strong><small>Lớp học</small></span>
            </div>
            <div class="pg-summary-stat" onclick="openStatModal('lessons')" title="Click để xem bài giảng">
                <span class="pg-summary-icon blue"><i class="fa fa-file-text-o"></i></span>
                <span><strong>{{ $program->baigiang_count }}</strong><small>Bài giảng</small></span>
            </div>
            <div class="pg-summary-stat" onclick="openStatModal('exercises')" title="Click để xem bài tập / bài thi">
                <span class="pg-summary-icon purple"><i class="fa fa-edit"></i></span>
                <span><strong>{{ $program->baitap_count + $program->exam_count }}</strong><small>BT / Bài thi</small></span>
            </div>
            <div class="pg-summary-stat" onclick="openStatModal('students')" title="Click để xem học viên">
                <span class="pg-summary-icon magenta"><i class="fa fa-graduation-cap"></i></span>
                <span><strong>{{ $program->sv_count }}</strong><small>Học viên</small></span>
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
                            <td style="padding: 12px 16px; color: #475569; font-weight: 600; background: #f8fafc; border-right: 1px solid #e2e8f0;">Loại chương trình</td>
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">
                                <div>{{ $program->meta_loai_khoa_hoc ?? 'Đang cập nhật' }}</div>
                                <a href="{{ $editUrl }}#program-line-field" style="display:inline-flex;align-items:center;gap:5px;margin-top:5px;color:var(--primary-color,#1E3A8A);font-size:12px;font-weight:700;text-decoration:none">
                                    <i class="fa fa-pencil" aria-hidden="true"></i> Chỉnh sửa tại Thông tin chung
                                </a>
                            </td>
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
                            <td style="padding: 12px 16px; color: #1e293b; font-weight: 500;">
                                <div>{{ $program->meta_hoc_phi ?? 'Đang cập nhật' }}</div>
                                <a href="{{ $editUrl }}#program-tuition-field" style="display:inline-flex;align-items:center;gap:5px;margin-top:5px;color:var(--primary-color,#1E3A8A);font-size:12px;font-weight:700;text-decoration:none">
                                    <i class="fa fa-pencil" aria-hidden="true"></i> Chỉnh sửa tại Thông tin chung
                                </a>
                            </td>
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
            <div class="cpd-card">
                <h4><i class="fa fa-calendar" style="color:var(--primary-color,#1E3A8A)"></i> Lịch trình</h4>

                <div class="pg-summary-stats" style="margin-bottom:24px">
                    <div class="pg-summary-stat" style="cursor:default">
                        <span class="pg-summary-icon red"><i class="fa fa-clock-o"></i></span>
                        <span>
                            <strong>{{ $program->schedule_duration }}</strong>
                            <small>Thời lượng</small>
                        </span>
                    </div>
                    <div class="pg-summary-stat" style="cursor:default">
                        <span class="pg-summary-icon blue"><i class="fa fa-book"></i></span>
                        <span>
                            <strong>{{ $program->schedule_mon_count }}</strong>
                            <small>Số môn học</small>
                        </span>
                    </div>
                    <div class="pg-summary-stat" style="cursor:default">
                        <span class="pg-summary-icon green"><i class="fa fa-certificate"></i></span>
                        <span>
                            <strong>{{ $program->schedule_cert_count }}</strong>
                            <small>Số chứng chỉ</small>
                        </span>
                    </div>
                    <div class="pg-summary-stat" style="cursor:default">
                        <span class="pg-summary-icon amber"><i class="fa fa-pencil-square-o"></i></span>
                        <span>
                            <strong>{{ $program->schedule_exam_count }}</strong>
                            <small>Số bài thi</small>
                        </span>
                    </div>
                    <div class="pg-summary-stat" style="cursor:default">
                        <span class="pg-summary-icon purple"><i class="fa fa-video-camera"></i></span>
                        <span>
                            <strong>{{ $program->schedule_online_class_count }}</strong>
                            <small>Lớp trực tuyến</small>
                        </span>
                    </div>
                </div>

                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#94a3b8;margin-bottom:12px;display:flex;align-items:center;gap:8px">
                    <span style="flex:1;height:1px;background:#f1f5f9"></span>
                    Lộ trình dự kiến
                    <span style="flex:1;height:1px;background:#f1f5f9"></span>
                </div>

                @forelse($roadmap as $subject)
                    @php $rdId = 'rd-' . $subject['id']; @endphp
                    <div class="hp-acc-item roadmap-acc-item" id="{{ $rdId }}-wrap">
                        <div class="hp-acc-header" onclick="toggleRd('{{ $subject['id'] }}')">
                            <span class="hp-acc-arrow">▶</span>
                            <span class="hp-acc-title">
                                <strong style="color:var(--primary-color,#1E3A8A)">{{ $loop->iteration }}.</strong>
                                {{ $subject['ten_monhoc'] }}
                            </span>
                            @if(count($subject['lessons']) > 0)
                                <span class="hp-acc-badge">{{ count($subject['lessons']) }} buổi học</span>
                            @endif
                            <span class="roadmap-files">
                            @if(count($subject['files']) > 0)
                                <button type="button" class="roadmap-doc-button" onclick="event.stopPropagation(); openDocumentModal({{ json_encode($subject['files']) }}, '{{ url('/admincp/center/chuong-trinh/' . $program->id . '/tai-lieu/' . $subject['id']) }}')">
                                    <i class="fa fa-file-text-o"></i> Tài liệu ({{ count($subject['files']) }})
                                </button>
                            @endif
                            @foreach($subject['files'] as $file)
                                <a href="{{ is_array($file) ? ($file['url'] ?? '#') : $file }}"
                                   download
                                   onclick="event.stopPropagation()"
                                   class="hp-optional"
                                   style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;border-radius:20px;padding:2px 10px;font-size:10px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;white-space:nowrap">
                                    📄 {{ is_array($file) ? ($file['name'] ?? 'Tài liệu') : basename($file) }}
                                </a>
                            @endforeach
                            </span>
                        </div>
                        <div class="hp-sessions" id="{{ $rdId }}-body">
                            @forelse($subject['lessons'] as $lesson)
                                <div class="session-item" style="margin-bottom:6px">
                                    <div style="display:flex;align-items:center;gap:10px;padding:9px 13px;background:#fafafa;font-size:12px;color:#374151">
                                        <span style="width:22px;height:22px;border-radius:50%;background:#ede9fe;color:#7c3aed;font-size:12px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fa fa-book"></i></span>
                                        <span style="font-weight:600">{{ $lesson['title'] }}</span>
                                        <span style="margin-left:auto;background:#ede9fe;color:#7c3aed;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:600">{{ $lesson['content_count'] ?? 0 }} nội dung</span>
                                    </div>
                                </div>
                            @empty
                                <div style="font-size:12px;color:#94a3b8;padding:10px 13px">Chưa có bài học nào.</div>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <div style="text-align:center;padding:32px;color:#94a3b8;font-size:13px">
                        <i class="fa fa-calendar-o" style="font-size:28px;display:block;margin-bottom:8px;opacity:.4"></i>
                        Chưa có lộ trình dự kiến.
                    </div>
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
    <div class="cpd-overlay" id="documentOverlay" onclick="if(event.target===this)closeDocumentModal()">
        <div class="cpd-modal">
            <div class="cpd-modal-head">
                <h4><span class="document-modal-icon"><i class="fa fa-file-text-o"></i></span> Tài liệu môn học</h4>
                <button class="cpd-modal-close" onclick="closeDocumentModal()">&times;</button>
            </div>
            <div class="cpd-modal-body" id="documentModalBody"></div>
        </div>
    </div>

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
        document.querySelectorAll('.cpd-overlay').forEach(function(el){ document.body.appendChild(el); });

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

        function toggleRoadmapDocuments(subjectId) {
            let item = document.getElementById('rd-' + subjectId + '-wrap');

            if (item) {
                item.classList.toggle('documents-open');
            }
        }

        function openDocumentModal(files, downloadBaseUrl) {
            let body = document.getElementById('documentModalBody');

            if (!files.length) {
                body.innerHTML = '<div class="cpd-modal-empty">Chưa có tài liệu.</div>';
            } else {
                body.innerHTML = files.filter(function(file) {
                    let value = typeof file === 'string' ? file : (file.url || '');
                    return /\.(pdf|doc|docx|xls|xlsx|ppt|pptx|zip|rar|7z|mp3|mp4|wav|avi|mov|scorm)(\?.*)?$/i.test(value);
                }).map(function(file, index) {
                    let url = typeof file === 'string' ? file : (file.url || '#');
                    let name = typeof file === 'string' ? file.split('/').pop() : (file.name || ('Tài liệu ' + (index + 1)));

                    let isDownloadable = /\.(pdf|doc|docx|xls|xlsx|ppt|pptx|zip|rar|7z|wav|avi|mov|scorm)(\?.*)?$/i.test(url);
                    let action = isDownloadable
                        ? '<button type="button" class="btn btn-sm" style="background:#1E3A8A;color:#fff;border:0" onclick="downloadRoadmapFile(\'' + url.replace(/'/g, "%27") + '\', \'' + name.replace(/'/g, "%27") + '\')"><i class="fa fa-download"></i> Tải xuống</button>'
                        : '<a class="btn btn-sm" style="background:#1E3A8A;color:#fff;border:0" href="' + url + '" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> Xem link</a>';

                    return '<div class="document-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #e2e8f0">'
                        + '<span title="' + name + '"><i class="fa fa-file-o" style="margin-right:8px;color:#1E3A8A"></i>' + name + '</span>'
                        + action
                        + '</div>';
                }).join('');
            }

            document.getElementById('documentOverlay').classList.add('show');
        }

        function closeDocumentModal() {
            document.getElementById('documentOverlay').classList.remove('show');
        }

        function downloadRoadmapFile(url, name) {
            let link = document.createElement('a');
            link.href = url;
            link.download = name || 'tai-lieu';
            link.target = '_blank';
            document.body.appendChild(link);
            link.click();
            link.remove();
        }

        function downloadRoadmapDocuments(files) {
            files.forEach(function(file, index) {
                let url = typeof file === 'string' ? file : file.url;

                if (!url) {
                    return;
                }

                window.setTimeout(function() {
                    let link = document.createElement('a');
                    link.href = url;
                    link.download = typeof file === 'string' ? '' : (file.name || 'tai-lieu');
                    link.click();
                }, index * 250);
            });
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

        // ═══ STAT MODALS ═══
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
                if (!data.length) { body.innerHTML = '<div class="cpd-modal-empty">Chưa có học phần nào</div>'; return; }
                html = '<div style="font-size:12px;color:#94a3b8;margin-bottom:12px">Tổng: ' + data.length + ' học phần</div>';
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

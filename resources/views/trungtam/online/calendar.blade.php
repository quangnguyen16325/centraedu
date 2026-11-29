@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<link rel="stylesheet" href="{{ asset('css/center-data-table.css') }}">

<style>
    :root {
        --primary: #1E3A8A;
        --primary-indigo: #6366f1;
        --primary-emerald: #10b981;
        --border-color: #e2e8f0;
        --primary-color: #1E3A8A;
        --primary-dark: #172554;
        --primary-light: #3B82F6;
        --primary-rgb: 30, 58, 138;
    }

    .cal-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        padding: 24px;
        margin-bottom: 30px;
        border: 1px solid var(--border-color);
        min-height: 500px;
    }

    #listView {
        min-height: 500px;
    }

    #listContent {
        min-height: 300px;
    }


    .ol-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:12px;overflow:hidden;transition:all .25s}
    .ol-card:hover{border-color:var(--primary-light);box-shadow:0 6px 16px rgba(var(--primary-rgb),.08);transform:translateY(-2px)}
    .ol-card-inner{display:flex;align-items:stretch}
    .ol-card-accent{width:4px;flex-shrink:0}
    .ol-card-accent-live{background:linear-gradient(180deg,#ef4444,#dc2626)}
    .ol-card-accent-scheduled{background:linear-gradient(180deg,#3b82f6,#2563eb)}
    .ol-card-accent-completed{background:linear-gradient(180deg,var(--primary-light),var(--primary-color))}
    .ol-card-accent-cancelled{background:linear-gradient(180deg,#94a3b8,#64748b)}
    
    .ol-card-body{flex:1;padding:14px 18px}
    .ol-card-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
    .ol-class-name{font-size:14px;font-weight:700;color:#1e293b}
    .ol-live-badge{background:var(--primary-color);color:#fff;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700;display:inline-flex;align-items:center;gap:4px;animation:pulse 2s infinite}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
    
    .ol-card-meta{display:flex;gap:16px;flex-wrap:wrap;font-size:12px;color:#64748b;margin-bottom:8px}
    .ol-card-meta i{color:var(--primary-color);margin-right:4px}
    
    .ol-card-session{background:rgba(var(--primary-rgb), 0.04);border-radius:10px;padding:10px 14px;font-size:12px;display:flex;align-items:center;gap:10px;margin-top:8px;border:1px solid rgba(var(--primary-rgb), 0.08)}
    .ol-card-session .time{font-weight:700;color:#1e293b;font-size:14px}
    
    .ol-card-actions{display:flex;align-items:center;padding:0 16px;border-left:1px solid #f1f5f9;gap:6px;flex-direction:column;justify-content:center}
    .ol-enter-btn{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));color:#fff;border:none;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;white-space:nowrap;transition:all .15s;text-decoration:none}
    .ol-enter-btn:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(var(--primary-rgb),.3);color:#fff}
    
    .ol-count-bar{background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:10px 16px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;font-size:13px;color:#64748b}
    .ol-count-bar strong{color:var(--primary-color) !important}
    .ol-pagination{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px;margin-top:16px;display:flex;gap:8px;justify-content:flex-start;align-items:center;flex-wrap:wrap}
    .ol-page-link{min-width:36px;height:36px;border:1.5px solid #e2e8f0;border-radius:10px;background:#fff;color:#475569;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;text-decoration:none;padding:0 12px;transition:all .2s ease}
    .ol-page-link:hover{border-color:var(--primary-color);background:rgba(var(--primary-rgb), 0.08);color:var(--primary-color);text-decoration:none}
    .ol-page-link.active{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));border-color:var(--primary-color);color:#fff;box-shadow:0 4px 10px rgba(var(--primary-rgb),.2)}
    .ol-page-link.disabled{opacity:.45;pointer-events:none}

    .view-tabs { display: flex; background: #f1f5f9; padding: 4px; border-radius: 12px; gap: 4px; margin-bottom: 20px; width: fit-content; }
    .view-tab { padding: 8px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; color: #64748b; cursor: pointer; border: none; background: transparent; transition: all .2s; }
    .view-tab.active { background: #fff; color: #1e293b; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }

    .learning-mode-tabs { display: flex; background: #f8fafc; padding: 4px; border-radius: 12px; gap: 4px; margin-bottom: 16px; flex-wrap: wrap; border: 1px solid #e2e8f0; }
    .learning-mode-tab { padding: 8px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; color: #64748b; cursor: pointer; border: none; background: transparent; transition: all .2s; display: inline-flex; align-items: center; gap: 6px; }
    .learning-mode-tab.active { background: #fff; color: #0f172a; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
    .learning-mode-tab .mode-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .mode-dot-all { background: linear-gradient(135deg, #6366f1 50%, #10b981 50%); }
    .mode-dot-offline { background: #10b981; }
    .mode-dot-online { background: #6366f1; }

    .calendar-mode-tag { display: inline-flex; align-items: center; gap: 3px; font-size: 9px; font-weight: 700; border-radius: 4px; padding: 1px 5px; line-height: 1.3; flex-shrink: 0; white-space: nowrap; }
    .calendar-mode-tag.offline { background: #d1fae5; color: #047857; }
    .calendar-mode-tag.online { background: #e0e7ff; color: #4338ca; }
    .day-session-mode-tag { display: inline-flex; align-items: center; font-size: 10px; font-weight: 800; border-radius: 6px; padding: 2px 8px; margin-left: 4px; }
    .day-session-mode-tag.offline { background: #d1fae5; color: #047857; }
    .day-session-mode-tag.online { background: #e0e7ff; color: #4338ca; }
    .day-session-room { color: #047857; font-weight: 700; }
    .day-session-room i { color: #047857; }

    .cal-legend-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 16px;
        padding: 10px 14px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        font-size: 12px;
        color: #475569;
    }
    .cal-legend-heading { font-weight: 700; color: #1e293b; display: inline-flex; align-items: center; gap: 5px; }
    .cal-legend-heading i { color: var(--primary-color); }
    .cal-legend-item { display: inline-flex; align-items: center; gap: 6px; font-weight: 500; }
    .cal-legend-swatch { width: 14px; height: 14px; border-radius: 4px; display: inline-block; flex-shrink: 0; }
    .cal-legend-swatch--today { background: rgba(var(--primary-rgb), 0.12); border: 1.5px solid var(--primary-color); }
    .cal-legend-swatch--past { background: #e2e8f0; border: 1px solid #cbd5e1; opacity: 0.85; }
    .cal-legend-tip { margin-left: auto; color: #64748b; font-size: 12px; display: inline-flex; align-items: center; gap: 5px; }
    .cal-legend-tip i { color: var(--primary-color); }

    .cal-topbar {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
    }
    .cal-nav-group { display: inline-flex; align-items: center; gap: 8px; justify-self: start; flex-wrap: wrap; }
    .cal-nav-btn,
    .cal-today-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 36px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background: #fff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
    }
    .cal-nav-btn:hover,
    .cal-today-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: rgba(var(--primary-rgb), 0.04);
    }
    .cal-nav-btn i { font-size: 11px; color: #64748b; }
    .cal-nav-btn:hover i { color: var(--primary-color); }
    .cal-today-btn.is-current-period {
        border-color: rgba(var(--primary-rgb), 0.25);
        background: rgba(var(--primary-rgb), 0.06);
        color: var(--primary-color);
        font-weight: 700;
    }
    .cal-period-display {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        justify-self: center;
        padding: 6px 14px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
    }
    .cal-period-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(var(--primary-rgb), 0.08);
        color: var(--primary-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }
    .cal-period-text { display: flex; flex-direction: column; line-height: 1.25; }
    .cal-period-caption { font-size: 11px; font-weight: 600; color: #64748b; }
    .cal-period-title { font-size: 15px; font-weight: 800; color: #0f172a; white-space: nowrap; }
    .cal-view-switch { display: inline-flex; align-items: center; gap: 8px; justify-self: end; }
    .cal-view-switch-label { font-size: 12px; font-weight: 600; color: #64748b; white-space: nowrap; }
    .cal-view-pills {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px;
        border-radius: 11px;
        background: #e2e8f0;
    }
    .cal-view-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 32px;
        padding: 0 13px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
    }
    .cal-view-pill:hover { color: #0f172a; background: rgba(255,255,255,.6); }
    .cal-view-pill.is-active {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        color: #fff;
        box-shadow: 0 3px 8px rgba(var(--primary-rgb), .22);
    }

    #calendar { min-height: 700px; }
    .fc .fc-toolbar-title { font-size: 18px !important; font-weight: 700 !important; }
    .fc .fc-button-primary { background: #fff !important; border: 1.5px solid #e2e8f0 !important; color: #475569 !important; text-transform: none !important; font-weight: 600 !important; font-size: 13px !important; padding: 8px 16px !important; border-radius: 10px !important; transition: all 0.2s ease !important; cursor: pointer !important; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important; }
    .fc .fc-button-primary:hover { background: rgba(var(--primary-rgb), 0.04) !important; border-color: var(--primary-color) !important; color: var(--primary-color) !important; }
    .fc .fc-button-primary:focus, .fc .fc-button-primary:active { outline: none !important; box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.15) !important; }
    .fc .fc-button-active { background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)) !important; border-color: var(--primary-color) !important; color: #fff !important; box-shadow: 0 4px 10px rgba(var(--primary-rgb), .2) !important; }
    .fc .fc-button-primary:disabled { background: #f1f5f9 !important; color: #94a3b8 !important; border-color: #e2e8f0 !important; }
    .fc .fc-prev-button:not(:disabled):hover, .fc .fc-next-button:not(:disabled):hover { background: #f8fafc !important; border-color: #cbd5e1 !important; color: #475569 !important; }
    .fc .fc-prev-button:not(:disabled):focus, .fc .fc-next-button:not(:disabled):focus,
    .fc .fc-prev-button:not(:disabled):active, .fc .fc-next-button:not(:disabled):active { background: #f8fafc !important; border-color: #cbd5e1 !important; color: #475569 !important; box-shadow: 0 0 0 3px rgba(148, 163, 184, .2) !important; }

    .fc .fc-button-group {
        display: inline-flex !important;
        gap: 6px !important;
    }
    .fc .fc-button-group > .fc-button {
        border-radius: 10px !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .fc .fc-toolbar-chunk {
        display: flex !important;
        align-items: center;
        gap: 8px !important;
    }

    
    .fc-theme-standard td, .fc-theme-standard th, .fc-theme-standard .fc-scrollgrid { border-color: #e2e8f0 !important; }
    .fc .fc-scrollgrid { border-radius: 12px; overflow: hidden; }
    .fc .fc-col-header-cell { background: #f8fafc; padding: 10px 0 !important; }
    .fc .fc-col-header-cell-cushion { color: #475569 !important; font-weight: 700; font-size: 13px; text-decoration: none !important; }
    .fc .fc-daygrid-day-number { color: #64748b !important; font-weight: 600; font-size: 13px; padding: 8px 10px !important; text-decoration: none !important; transition: color 0.15s; }
    .fc .fc-daygrid-day-number:hover { color: var(--primary-color) !important; }
    
    .fc-daygrid-day { cursor:pointer; }
    
    .fc .fc-daygrid-day.fc-day-past,
    .fc .fc-daygrid-day.fc-day-past .fc-daygrid-day-top,
    .fc .fc-daygrid-day.fc-day-past .fc-daygrid-day-number {
        background: #f8fafc;
        color: #94a3b8 !important;
        font-weight: 500 !important;
        opacity: 0.75 !important;
    }
    
    .fc .fc-daygrid-day.fc-day-today { background:rgba(var(--primary-rgb), 0.04) !important; }
    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number { color: var(--primary-color) !important; font-weight: 800; background: rgba(var(--primary-rgb), 0.1); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; margin: 6px; padding: 0 !important; opacity: 1 !important; }
    
    .fc .fc-daygrid-day.fc-day-future,
    .fc .fc-daygrid-day.fc-day-future .fc-daygrid-day-top,
    .fc .fc-daygrid-day.fc-day-future .fc-daygrid-day-number {
        background: #fff;
        color: #0f172a !important;
        font-weight: 800 !important;
        opacity: 1 !important;
    }
    .fc-daygrid-day:hover { background:#f1f5f9; }
    
    .fc-daygrid-event-harness { overflow: visible !important; }
    .fc-daygrid-event-harness:hover { z-index: 10 !important; }
    .fc-daygrid-event { background: var(--event-bg, #fff) !important; border: 1px solid var(--event-border, #e2e8f0) !important; border-left: 4px solid var(--event-border-accent, var(--primary-color)) !important; border-radius: 8px !important; padding: 6px 8px !important; margin: 2px 6px !important; box-shadow: 0 1px 3px rgba(0,0,0,0.02) !important; transition: all 0.2s ease !important; cursor: pointer !important; }
    .fc-daygrid-event:hover { transform: translateY(-2px) !important; box-shadow: 0 6px 16px rgba(0,0,0,0.1) !important; border-color: var(--event-border-accent, var(--primary-color)) !important; position: relative !important; z-index: 10 !important; }
    .fc-daygrid-event.calendar-event-past { opacity: 0.7; }
    .fc-daygrid-event.calendar-event-today { box-shadow: 0 2px 8px rgba(0,0,0,0.06) !important; }
    .fc-daygrid-event.calendar-event-future { }
    .fc-daygrid-event .fc-event-main { color: inherit !important; width:100%; }
    
    .calendar-cell-event { overflow:hidden; font-size:10px; line-height:1.25; }
    .calendar-cell-title { display:flex; align-items:center; gap:6px; min-width:0; margin-bottom:4px; }
    .calendar-cell-time { flex:0 0 auto; padding:2px 6px; border-radius:4px; font-size:9px; font-weight:700; color:#fff; line-height:1; }
    .calendar-cell-name { font-weight:700; font-size:11px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .calendar-cell-meta { font-size:10px; margin-top:2px; display:flex; align-items:center; gap:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; opacity:0.85; }
    .calendar-cell-meta i { font-size:10px; width:12px; text-align:center; }
    .fc-daygrid-more-link { color:var(--primary-color) !important; font-size:10px; font-weight:800; margin:4px auto 0; display:block; text-align:center; width:fit-content; text-decoration:none !important; }
    .fc-daygrid-more-link:hover { color:var(--primary-dark) !important; }

    .fc-timegrid-event, .fc-v-event {
        background: var(--event-bg, #fff) !important;
        border: 1px solid var(--event-border, #e2e8f0) !important;
        border-left: 4px solid var(--event-border-accent, var(--primary-color)) !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03) !important;
        padding: 4px 6px !important;
        transition: all 0.2s ease !important;
    }
    .fc-timegrid-event:hover, .fc-v-event:hover {
        box-shadow: 0 6px 16px rgba(0,0,0,0.1) !important;
        transform: translateY(-1px) !important;
        z-index: 10 !important;
    }
    .fc-timegrid-event .fc-event-main {
        color: var(--event-text, #1e293b) !important;
        padding: 0 !important;
    }
    .fc-timegrid-slot { height: 50px !important; }
    .fc-timegrid-col.fc-day-today { background: rgba(var(--primary-rgb), 0.03) !important; }
    .timegrid-cell-event { display: flex; flex-direction: column; gap: 2px; height: 100%; }
    .fc .fc-dayGridWeek-view .fc-daygrid-day-frame { min-height: 130px; }
    .calendar-cell-event * { pointer-events: none !important; }
    .fc-event { cursor: pointer !important; }

    .month-drawer-overlay {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        background: rgba(15, 23, 42, 0.4) !important;
        backdrop-filter: blur(4px);
        z-index: 999999 !important;
        display: none;
        justify-content: flex-end;
        transition: opacity 0.3s ease;
    }
    .month-drawer-overlay.open {
        display: flex !important;
    }
    .month-drawer-content {
        width: 440px;
        max-width: 90vw;
        height: 100%;
        background: #f8fafc;
        box-shadow: -10px 0 35px rgba(0, 0, 0, 0.12);
        display: flex;
        flex-direction: column;
        animation: slideInRight 0.25s ease-out;
    }
    @keyframes slideInRight {
        from { transform: translateX(100%); }
        to { transform: translateX(0); }
    }
    .month-drawer-header {
        padding: 24px 28px;
        border-bottom: 1px solid #e8edf4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
    }
    .month-drawer-header h4 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: -0.3px;
    }
    .month-drawer-close {
        width: 34px;
        height: 34px;
        border: none;
        background: #f4f6fa;
        color: #64748b;
        border-radius: 50%;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        flex-shrink: 0;
    }
    .month-drawer-close:hover {
        background: #e2e8f0;
        color: #0f172a;
        transform: scale(1.08);
    }
    .month-drawer-body {
        flex: 1;
        overflow-y: auto;
        padding: 18px 22px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        overscroll-behavior: contain;
    }
    .drawer-detail-section {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .drawer-detail-card {
        background: #ffffff;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        padding: 14px 16px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        transition: all 0.25s ease;
    }
    .drawer-detail-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        border-color: var(--primary-color);
    }
    .drawer-card-label {
        font-size: 11px;
        font-weight: 700;
        color: #7c8aa5;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .drawer-card-value {
        font-size: 14px;
        font-weight: 700;
        color: #24324b;
        word-break: break-word;
    }
    .month-drawer-divider {
        height: 1px;
        background: #e8edf4;
        margin: 4px 0;
    }
    .drawer-slot-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .drawer-slot-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }
    .drawer-slot-count {
        font-size: 12px;
        color: #475569;
        font-weight: 700;
        background: #e2e8f0;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .drawer-slot-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .drawer-slot-card {
        padding: 16px 18px;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e8edf4;
    }
    .drawer-slot-card:hover, .drawer-slot-card.active {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    }
    .drawer-slot-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .drawer-slot-card-bottom {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        opacity: 0.85;
    }

    .tooltip {
        opacity: 0;
        transition: opacity 0.15s linear;
    }
    .tooltip.in {
        opacity: 0.95 !important;
    }
    .tooltip-inner {
        max-width: 320px !important;
        white-space: normal !important;
        text-align: center !important;
        word-wrap: break-word !important;
        background-color: #2b2b2b !important;
        color: #fff !important;
        border-radius: 6px !important;
        padding: 8px 12px !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    }
    .tooltip.top .tooltip-arrow {
        border-top-color: #2b2b2b !important;
    }
    .tooltip.bottom .tooltip-arrow {
        border-bottom-color: #2b2b2b !important;
    }
    .tooltip.left .tooltip-arrow {
        border-left-color: #2b2b2b !important;
    }
    .tooltip.right .tooltip-arrow {
        border-right-color: #2b2b2b !important;
    }

    .tc-modal-overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15,23,42,.45); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; transition: all 0.3s; }
    .tc-modal-content { background:#fff; border-radius:16px; padding:0; max-width:650px; width:90%; position:relative; box-shadow:0 25px 50px -12px rgba(0,0,0,0.15); overflow:hidden; }
    .day-session-modal { display:flex; flex-direction:column; max-width:820px; max-height:calc(100vh - 32px); border-radius:16px; }
    .day-session-head { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 20px; border-bottom:1px solid #f1f5f9; background:#fff; }
    .day-session-head h4 { margin:0; font-size:16px; font-weight:800; color:#0f172a; border-left:4px solid var(--primary-color); padding-left:12px; }
    .day-session-close { width:32px; height:32px; border:none; background:#f1f5f9; color:#475569; border-radius:8px; font-size:22px; line-height:1; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
    .day-session-close:hover { background:rgba(var(--primary-rgb), 0.1); color:var(--primary-color); }
    .day-session-scroll { min-height:0; overflow-y:auto; overscroll-behavior:contain; scrollbar-gutter:stable; }
    .day-session-body { padding:20px; background:#fff; }
    .day-session-materials { margin-top:14px; padding:14px 0 0; border-top:1px dashed #cbd5e1; background:transparent; }
    .day-session-item { padding:16px; border-radius:12px; border:1px solid #f1f5f9; background:#f8fafc; margin-bottom:12px; transition:all 0.2s ease; }
    .day-session-item:hover { border-color:rgba(var(--primary-rgb), 0.2); box-shadow:0 4px 12px rgba(0,0,0,0.03); background:#fff; }
    .day-session-item.is-materials-open { border-color:rgba(var(--primary-rgb), 0.35); background:#fff; box-shadow:0 6px 18px rgba(15,23,42,.06); }
    .day-session-item:last-child { margin-bottom:0; }
    .day-session-title { display:flex; align-items:center; gap:8px; font-size:14px; font-weight:800; margin-bottom:12px; }
    .day-session-time { display:inline-flex; align-items:center; justify-content:center; padding:4px 8px; border-radius:6px; background:var(--primary-color); color:#fff; font-size:11px; font-weight:800; }
    .day-session-meta { display:grid; grid-template-columns:1fr 1fr; gap:10px; color:#475569; font-size:13px; padding-left:0; margin-top:12px; border-top:1px dashed #e2e8f0; padding-top:12px; }
    @media (max-width: 576px) { .day-session-meta { grid-template-columns: 1fr; } }
    .day-session-meta i { color:var(--primary-color); width:16px; text-align:center; margin-right:6px; }
    .day-session-room { color:#047857; font-weight:700; }
    .day-session-room i { color:#047857 !important; }
    .day-session-link { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-width:102px; min-height:44px; box-sizing:border-box; border:0; background:linear-gradient(135deg,var(--primary-dark),var(--primary-color)); color:#fff !important; font-weight:700; text-decoration:none !important; padding:8px 16px; border-radius:8px; font-size:12px; transition:all 0.2s; box-shadow:0 4px 10px rgba(var(--primary-rgb),0.2); margin-top:4px; width:fit-content; }
    .day-session-link:hover { transform:translateY(-1px); box-shadow:0 6px 14px rgba(var(--primary-rgb),0.3); }
    .day-session-empty { padding:36px 16px; text-align:center; color:#94a3b8; font-size:13px; }

    @media (max-width: 1024px) {
        .cal-topbar {
            grid-template-columns: 1fr;
            justify-items: center;
            gap: 10px;
        }
        .cal-nav-group,
        .cal-period-display,
        .cal-view-switch {
            justify-self: center;
        }
        .cal-legend-tip {
            margin-left: 0;
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .cal-container {
            border-radius: 12px;
            padding: 16px;
        }
        .cal-topbar { padding: 10px; }
        .cal-nav-group { width: 100%; justify-content: center; }
        .cal-nav-btn, .cal-today-btn { flex: 1 1 auto; height: 36px; padding: 0 10px; font-size: 12px; }
        .cal-period-display { width: 100%; justify-content: center; }
        .cal-view-switch { width: 100%; justify-content: center; }
        .cal-view-pills { flex: 1; }
        .cal-view-pill { flex: 1; padding: 0 8px; font-size: 12px; }

        .view-tabs {
            width: 100%;
        }

        .view-tab {
            flex: 1;
            padding: 9px 12px;
        }

        .learning-mode-tabs {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .learning-mode-tab {
            justify-content: center;
            padding: 8px;
        }

        .calendar-scroll { min-width: 0; }
        .calendar-scroll-hint { display: flex; }

        .fc .fc-header-toolbar {
            align-items: stretch;
            flex-direction: column;
            gap: 10px;
        }

        .fc .fc-toolbar-chunk {
            justify-content: center;
            flex-wrap: wrap;
        }

        .fc .fc-toolbar-title {
            font-size: 16px !important;
            line-height: 1.3;
            text-align: center;
            white-space: normal;
        }

        .fc .fc-button-primary {
            min-height: 38px;
            padding: 8px 12px !important;
        }

        .fc .fc-view-harness {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 8px;
        }

        .fc .fc-view-harness > .fc-view,
        .fc .fc-view-harness .fc-scrollgrid {
            min-width: 750px !important;
        }
    }

    @media (max-width: 768px) {
        .ol-card-inner {
            flex-direction: column !important;
        }
        .ol-card-actions {
            border-left: none !important;
            border-top: 1px solid #f1f5f9 !important;
            padding: 10px 16px !important;
            width: 100% !important;
            flex-direction: row !important;
            justify-content: center !important;
        }
        .ol-enter-btn {
            width: 100% !important;
            justify-content: center !important;
        }
        .view-tabs {
            width: 100% !important;
        }
        .view-tab {
            flex: 1 !important;
            text-align: center !important;
            padding: 8px 12px !important;
        }
        .fc .fc-toolbar {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            gap: 8px !important;
        }
        .fc .fc-toolbar-chunk {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            width: 100% !important;
            flex-wrap: wrap !important;
            gap: 6px !important;
        }
        .fc .fc-toolbar-chunk .fc-button-group {
            display: flex !important;
            width: 100% !important;
            gap: 6px !important;
        }
        .fc .fc-toolbar-chunk .fc-button-group > .fc-button {
            flex: 1 1 0% !important;
            width: 50% !important;
            text-align: center !important;
        }
        .fc .fc-today-button,
        .fc .fc-button-primary.fc-today-button {
            width: 100% !important;
            display: block !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            text-align: center !important;
        }
        .fc .fc-toolbar-title {
            font-size: 15px !important;
            line-height: 1.3 !important;
            text-align: center !important;
            width: 100% !important;
        }
        .fc .fc-button {
            padding: 6px 10px !important;
            font-size: 12px !important;
        }
    }

    @media (max-width: 420px) {
        .learning-mode-tabs {
            grid-template-columns: 1fr;
        }

        .fc .fc-button-group {
            justify-content: center;
            width: 100%;
        }

        .fc .fc-button-primary {
            flex: 1;
        }
    }
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Lịch dạy trực tuyến"
        description="Trực tiếp và trực tuyến · Trung tâm đào tạo"
        icon="fa-calendar"
    />

    <div class="view-tabs">
        <button class="view-tab {{ request('view') !== 'list' ? 'active' : '' }}" onclick="switchView('grid', this)"><i class="fa fa-calendar"></i> Dạng lịch</button>
        <button class="view-tab {{ request('view') === 'list' ? 'active' : '' }}" onclick="switchView('list', this)"><i class="fa fa-list-ul"></i> Dạng danh sách</button>
    </div>

    <div id="gridView" class="cal-container" style="display: {{ request('view') !== 'list' ? 'block' : 'none' }}">
        <div class="learning-mode-tabs">
            <button type="button" class="learning-mode-tab active" data-mode="all" onclick="setLearningMode('all', this)">
                <span class="mode-dot mode-dot-all"></span> Tổng quan
            </button>
            <button type="button" class="learning-mode-tab" data-mode="offline" onclick="setLearningMode('offline', this)">
                <span class="mode-dot mode-dot-offline"></span> Lịch Trực tiếp
            </button>
            <button type="button" class="learning-mode-tab" data-mode="online" onclick="setLearningMode('online', this)">
                <span class="mode-dot mode-dot-online"></span> Lịch Trực tuyến
            </button>
        </div>

        <div class="cal-topbar" id="calendarToolbar">
            <div class="cal-nav-group" role="group" aria-label="Điều hướng thời gian">
                <button type="button" class="cal-nav-btn" id="calPrevBtn" onclick="navigateCalendar('prev')" title="Chuyển về kỳ trước">
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                    <span id="calPrevLabel">Tháng trước</span>
                </button>
                <button type="button" class="cal-today-btn is-current-period" id="calTodayBtn" onclick="navigateCalendar('today')" title="Quay về thời điểm hiện tại">
                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                    <span id="calTodayLabel">Tháng này</span>
                </button>
                <button type="button" class="cal-nav-btn" id="calNextBtn" onclick="navigateCalendar('next')" title="Chuyển sang kỳ sau">
                    <span id="calNextLabel">Tháng sau</span>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>

            <div class="cal-period-display">
                <span class="cal-period-icon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
                <div class="cal-period-text">
                    <span class="cal-period-caption" id="calPeriodCaption">Lịch theo tháng</span>
                    <strong class="cal-period-title" id="calPeriodTitle">Tháng {{ now()->month }} năm {{ now()->year }}</strong>
                </div>
            </div>

            <div class="cal-view-switch" role="group" aria-label="Chế độ hiển thị lịch">
                <div class="cal-view-pills">
                    <button type="button" class="cal-view-pill is-active" data-cal-view="dayGridMonth" onclick="changeCalendarView('dayGridMonth')">
                        Tháng
                    </button>
                    <button type="button" class="cal-view-pill" data-cal-view="dayGridWeek" onclick="changeCalendarView('dayGridWeek')">
                        Tuần
                    </button>
                    <button type="button" class="cal-view-pill" data-cal-view="timeGridDay" onclick="changeCalendarView('timeGridDay')">
                        Ngày
                    </button>
                </div>
            </div>
        </div>

        <div class="center-data-table-scroll-hint calendar-scroll-hint">
            <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đủ các ngày trong tuần
        </div>

        <div class="calendar-scroll">
            <div id="calendar"></div>
        </div>
    </div>

    <div id="listView" style="display: {{ request('view') === 'list' ? 'block' : 'none' }}">
        <x-center.filter-bar id="olFilterForm" :action="route('ad.center.online.calendar')" title="Bộ lọc lịch dạy"
            search-name="q" search-label="Tìm kiếm" :search-value="$filters['q'] ?? ''"
            search-placeholder="Tìm lớp học hoặc giảng viên" :reset-url="route('ad.center.online.calendar', ['view' => 'list'])">
            <x-slot:fields>
                <div><x-center.form-date id="olFrom" name="from" :value="$filters['from'] ?? null" label="Từ ngày" /></div>
                <div><x-center.form-date id="olTo" name="to" :value="$filters['to'] ?? null" label="Đến ngày" /></div>
                <div><x-center.form-select id="olMode" name="hinh_thuc" label="Hình thức" :options="$modeSelectOptions" :selected="$filters['hinh_thuc'] ?? 'all'" placeholder="Tất cả hình thức" /></div>
                <div><x-center.form-select id="olStatus" name="status" label="Trạng thái" :options="[
                    ['value' => 'all', 'label' => 'Tất cả'],
                    ['value' => 'scheduled', 'label' => 'Sắp diễn ra'],
                    ['value' => 'live', 'label' => 'Đang diễn ra'],
                    ['value' => 'completed', 'label' => 'Hoàn thành'],
                    ['value' => 'cancelled', 'label' => 'Đã hủy'],
                ]" :selected="$filters['status'] ?? 'all'" :show-placeholder="false" /></div>
                <div><x-center.form-select id="olClass" name="class_id" label="Lớp học" :options="$classSelectOptions" :selected="(string)($filters['class_id'] ?? '')" placeholder="Tất cả lớp học" /></div>
                <div><x-center.form-select id="olPerPage" name="per_page" label="Số dòng" :options="$perPageSelectOptions" :selected="(string)($filters['per_page'] ?? 10)" :show-placeholder="false" /></div>
            </x-slot:fields>
        </x-center.filter-bar>

        <div class="ol-count-bar">
            <span>Tổng số <strong id="olTotal" style="color:#16a34a">{{ $schedules->total() }}</strong> buổi dạy</span>
        </div>

        <div id="listContent">
            @include('trungtam.online._calendar_list', ['schedules' => $schedules])
        </div>
    </div>
</div>

<div id="daySessionsModal" class="tc-modal-overlay">
    <div class="tc-modal-content day-session-modal">
        <div class="day-session-head">
            <h4 id="daySessionsTitle">Danh sách buổi học</h4>
            <button type="button" class="day-session-close" onclick="closeDaySessionsModal()">&times;</button>
        </div>
        <div class="day-session-scroll">
            <div id="daySessionsBody" class="day-session-body"></div>
            <div id="daySessionMaterialsHost">
                <div id="daySessionMaterials" class="day-session-materials" style="display:none">
                    <h5 style="margin:0 0 12px;font-size:14px;font-weight:700;color:#1e293b">Tài liệu buổi học</h5>
                    @include('trungtam.classroom.partials.material_manager', [
                        'workspaceSessionId' => '',
                        'workspaceBaseTemplate' => '/admincp/center/classroom/{sessionId}/workspace',
                        'workspaceCanManage' => true,
                    ])
                </div>
            </div>
        </div>
</div>

<div id="monthSessionDrawer" class="month-drawer-overlay" onclick="closeMonthSessionDrawerOnOverlay(event)">
    <div class="month-drawer-content" onclick="event.stopPropagation()">
        <div class="month-drawer-header">
            <h4>Chi tiết lịch</h4>
            <button type="button" class="month-drawer-close" onclick="closeMonthSessionDrawer()">&times;</button>
        </div>
        <div class="month-drawer-body">
            <div id="monthDrawerDetailContent" class="drawer-detail-section"></div>
            <div id="monthDrawerDivider" class="month-drawer-divider"></div>
            <div id="monthDrawerSlotSection" class="drawer-slot-section">
                <div class="drawer-slot-header">
                    <div>
                        <span class="drawer-slot-title">Danh sách lớp tại khung giờ này</span>
                        <span id="monthDrawerSlotTime" style="font-size:12px;color:#64748b;font-weight:600;margin-left:4px"></span>
                    </div>
                    <span id="monthDrawerSlotCount" class="drawer-slot-count">Tổng: 0 lớp</span>
                </div>
                <div id="monthDrawerSlotList" class="drawer-slot-list"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/public/js/classroom-workspace.js?v={{ filemtime(public_path('js/classroom-workspace.js')) }}"></script>

<script>
    let calendar = null;
    const allCalendarEvents = @json($calendarEvents);
    let calendarEvents = allCalendarEvents.slice();
    let activeLearningMode = 'all';
    const PREDEFINED_PALETTES = {
        'Tiếng Anh': { bg: 'rgba(59, 130, 246, 0.12)', border: '#3b82f6', text: '#1e40af', timeBg: '#3b82f6' },
        'Tin học': { bg: 'rgba(34, 197, 94, 0.12)', border: '#22c55e', text: '#15803d', timeBg: '#22c55e' },
        'Kỹ năng mềm': { bg: 'rgba(168, 85, 247, 0.12)', border: '#a855f7', text: '#7e22ce', timeBg: '#a855f7' },
        'Kế toán': { bg: 'rgba(249, 115, 22, 0.12)', border: '#f97316', text: '#c2410c', timeBg: '#f97316' },
        'Marketing': { bg: 'rgba(244, 63, 94, 0.12)', border: '#f43f5e', text: '#be123c', timeBg: '#f43f5e' }
    };

    function getHashPalette(str) {
        if (PREDEFINED_PALETTES[str]) {
            return PREDEFINED_PALETTES[str];
        }

        let hash = 0;

        for (let i = 0; i < str.length; i++) {
            hash = str.charCodeAt(i) + ((hash << 5) - hash);
        }

        const h = Math.abs(hash) % 360;

        return {
            bg: 'hsl(' + h + ', 85%, 96%)',
            border: 'hsl(' + h + ', 70%, 45%)',
            text: 'hsl(' + h + ', 80%, 25%)',
            timeBg: 'hsl(' + h + ', 70%, 45%)'
        };
    }

    function extractSubjectName(className) {
        if (!className) return 'Chưa phân nhóm';

        const str = String(className).trim();

        if (str.includes('-')) {
            const prefix = str.split('-')[0].trim();

            if (prefix.length > 0) return prefix;

        }

        if (str.includes(':')) {
            const prefix = str.split(':')[0].trim();

            if (prefix.length > 0) return prefix;

        }

        const words = str.split(/\s+/);

        if (words.length >= 2) {
            return words.slice(0, 2).join(' ');
        }

        return str;
    }

    const classColorCache = {};

    function getUniqueClassNames() {
        if (window._cachedUniqueClassNames) {
            return window._cachedUniqueClassNames;
        }

        const set = new Set();
        (allCalendarEvents || []).forEach(function(ev) {
            const props = ev.extendedProps || {};
            const title = props.class_name || ev.title || '';
            
            if (title) {
                set.add(String(title).trim());
            }

        });

        window._cachedUniqueClassNames = Array.from(set).sort();
        return window._cachedUniqueClassNames;
    }

    function getSubjectGroup(className) {
        const key = String(className || 'Chưa phân nhóm').trim();
        const palette = getSubjectPalette(key);

        return {
            name: key,
            palette: palette
        };
    }

    function getSubjectPalette(className) {
        if (!className) className = 'Chưa phân nhóm';

        const key = String(className).trim();

        if (classColorCache[key]) {
            return classColorCache[key];
        }

        if (PREDEFINED_PALETTES[key]) {
            classColorCache[key] = PREDEFINED_PALETTES[key];
            
            return classColorCache[key];
        }

        const uniqueClasses = getUniqueClassNames();
        const index = uniqueClasses.indexOf(key);

        let h = 0;

        if (index !== -1) {
            h = Math.floor((index * 137.508 + 25) % 360);
        } else {
            let hash = 0;

            for (let i = 0; i < key.length; i++) {
                hash = key.charCodeAt(i) + ((hash << 5) - hash);
            }

            h = Math.abs(hash) % 360;
        }

        classColorCache[key] = {
            bg: 'hsla(' + h + ', 80%, 92%, 0.55)',
            border: 'hsl(' + h + ', 75%, 42%)',
            text: 'hsl(' + h + ', 85%, 22%)',
            timeBg: 'hsl(' + h + ', 75%, 42%)'
        };

        return classColorCache[key];
    }



    function getEventLearningMode(event) {
        return (event.extendedProps && event.extendedProps.learning_mode)
            || event.learning_mode
            || event.type
            || 'online';
    }

    function filterEventsByLearningMode(mode) {
        if (mode === 'all') {
            return allCalendarEvents.slice();
        }

        return allCalendarEvents.filter(function(event) {
            return getEventLearningMode(event) === mode;
        });
    }

    function setLearningMode(mode, btn) {
        activeLearningMode = mode;
        document.querySelectorAll('.learning-mode-tab').forEach(function(tab) {
            tab.classList.toggle('active', tab === btn);
        });

        if (calendar) {
            calendar.refetchEvents();
        }
    }

    function getModeTagHtml(mode) {
        if (mode === 'offline') {
            return '<span class="calendar-mode-tag offline" title="Học trực tiếp">Trực tiếp</span>';
        }

        return '<span class="calendar-mode-tag online" title="Học trực tuyến">Trực tuyến</span>';
    }

    function getModeBadgeHtml(mode) {
        if (mode === 'offline') {
            return '<span class="day-session-mode-tag offline">Trực tiếp</span>';
        }

        return '<span class="day-session-mode-tag online">Trực tuyến</span>';
    }

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function formatDateLabel(dateString) {
        if (!dateString) return '';
        const cleanStr = String(dateString).split('T')[0].split(' ')[0];
        const parts = cleanStr.split('-');

        if (parts.length !== 3) {
            return dateString;
        }

        return parts[2] + '/' + parts[1] + '/' + parts[0];
    }

    function formatTime(value) {
        return value ? String(value).substring(0, 5) : '--:--';
    }

    function getDayOfWeekLabel(dateStr) {
        if (!dateStr) return '';

        const cleanStr = String(dateStr).split('T')[0].split(' ')[0];
        const parts = cleanStr.split('-');

        if (parts.length !== 3) return '';

        const date = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        const day = date.getDay();
        const days = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];

        return days[day] || '';
    }

    function getEventId(ev) {
        if (!ev) return '';

        const props = ev.extendedProps || {};

        return ev.id || props.session_id || props.class_name || '';
    }

    let currentDrawerMode = 'single';

    function openMonthDateDrawer(dateStr) {
        const sameDayEvents = getEventsByDate(dateStr);
        
        if (sameDayEvents.length > 0) {
            const mode = (sameDayEvents.length === 1) ? 'single' : 'all';
            openMonthSessionDrawer(sameDayEvents[0], mode);
        } else {
            openMonthSessionDrawer({
                extendedProps: {
                    date: dateStr,
                    is_empty: true
                }
            }, 'single');
        }
    }

    function findMatchingCalendarEvent(event) {
        if (!event) return null;

        const evId = String(getEventId(event));
        const props = event.extendedProps || {};
        const eventDate = getEventDate(event);
        const eventSessionId = props.session_id || event.session_id;

        return calendarEvents.find(function(item) {
            const itemProps = item.extendedProps || {};
            const itemId = String(getEventId(item));
            
            if (evId && itemId === evId) return true;
            
            if (eventSessionId && itemProps.session_id && String(itemProps.session_id) === String(eventSessionId)) {
                return true;
            }

            if (eventDate && getEventDate(item) === eventDate && (itemProps.class_name === props.class_name || item.title === event.title)) {
                return true;
            }

            return false;
        });
    }

    function openMonthSessionDrawer(event, mode) {
        const drawer = document.getElementById('monthSessionDrawer');
        
        if (!drawer) return;

        if (drawer.parentNode !== document.body) {
            document.body.appendChild(drawer);
        }

        const ev = findMatchingCalendarEvent(event) || event;
        const evId = getEventId(ev);

        const dateStr = getEventDate(ev);
        const dayOfWeek = getDayOfWeekLabel(dateStr);
        const formattedDate = formatDateLabel(dateStr);

        const sameDayEvents = getEventsByDate(dateStr);

        if (sameDayEvents.length <= 1) {
            currentDrawerMode = 'single';
        } else {
            currentDrawerMode = mode || 'single';
        }

        const slotEvents = (currentDrawerMode === 'all') ? sameDayEvents : [ev];

        renderMonthDrawerDetail(ev, dayOfWeek, formattedDate);

        const divider = document.getElementById('monthDrawerDivider');
        const slotSection = document.getElementById('monthDrawerSlotSection');

        if (currentDrawerMode === 'single') {
            if (divider) divider.style.display = 'none';
            
            if (slotSection) slotSection.style.display = 'none';
        } else {
            if (divider) divider.style.display = 'block';
            
            if (slotSection) slotSection.style.display = 'block';
            
            renderMonthDrawerSlotList(slotEvents, evId, ev);
        }

        document.body.style.overflow = 'hidden';
        drawer.style.display = 'flex';
        drawer.classList.add('open');
    }

    function closeMonthSessionDrawer() {
        const drawer = document.getElementById('monthSessionDrawer');
        
        if (drawer) {
            drawer.classList.remove('open');
            drawer.style.display = 'none';
        }

        document.body.style.overflow = '';
    }

    function closeMonthSessionDrawerOnOverlay(e) {
        if (e.target === document.getElementById('monthSessionDrawer')) {
            closeMonthSessionDrawer();
        }
    }

    function renderMonthDrawerDetail(event, dayOfWeek, formattedDate) {
        const container = document.getElementById('monthDrawerDetailContent');
        
        if (!container) return;

        const props = (event && event.extendedProps) ? event.extendedProps : {};

        if (props.is_empty) {
            const emptyHtml = [
                '<div class="drawer-detail-card" style="background:#ffffff; border:1px dashed #cbd5e1; padding:32px 24px; border-radius:20px; text-align:center;">',
                    '<div style="margin-bottom:12px;"><i class="fa fa-calendar-times-o" style="font-size:44px; color:#94a3b8;"></i></div>',
                    '<div style="font-size:18px; font-weight:800; color:#1e293b; margin-bottom:4px;">' + dayOfWeek + ', ' + formattedDate + '</div>',
                    '<div style="font-size:14px; font-weight:600; color:#64748b;">Không có buổi học nào trong ngày này</div>',
                '</div>'
            ].join('');

            container.innerHTML = emptyHtml;
            
            return;
        }

        const mode = getEventLearningMode(event);
        const title = props.class_name || event.title || 'Lớp học';
        const palette = getSubjectPalette(title);
        const teacher = props.teacher || 'Chưa phân công';
        const startTime = formatTime(props.start_time);
        const endTime = formatTime(props.end_time);

        let roomLine = '';
        let roomIcon = 'fa-video-camera';
        
        if (mode === 'offline') {
            roomIcon = 'fa-building';
            roomLine = escapeHtml(props.room || '');
        } else if (props.url) {
            roomLine = '<a href="' + escapeHtml(props.url) + '" target="_blank" rel="noopener noreferrer" style="color:#4f46e5; font-weight:700; text-decoration:none;">' + escapeHtml(props.room_type_label || 'Liên kết học') + ' <i class="fa fa-external-link"></i></a>';
        }
        
        const modeBadgeHtml = (mode === 'offline')
            ? '<span style="background:#ecfdf5; color:#059669; border-radius:999px; padding:6px 18px; font-weight:600; font-size:13px; flex-shrink:0;">Trực tiếp</span>'
            : '<span style="background:#eeeffe; color:#4f46e5; border-radius:999px; padding:6px 18px; font-weight:600; font-size:13px; flex-shrink:0;">Trực tuyến</span>';

        const html = [
            '<div style="background:' + palette.bg + '; border:1.5px solid ' + palette.border + '40; border-radius:16px; padding:16px 18px; box-shadow:0 6px 18px rgba(0,0,0,0.03); margin-bottom:12px;">',
                '<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">',
                    '<div>',
                        '<div style="font-size:14px; font-weight:700; color:#1e293b; display:flex; align-items:center; gap:6px;"><i class="fa fa-calendar" style="color:' + palette.border + ';"></i>' + dayOfWeek + ', ' + formattedDate + '</div>',
                        '<div style="font-size:13px; font-weight:600; color:#475569; margin-top:3px; display:flex; align-items:center; gap:6px;"><i class="fa fa-clock-o" style="color:' + palette.border + ';"></i>' + startTime + ' - ' + endTime + '</div>',
                    '</div>',
                    modeBadgeHtml,
                '</div>',
                '<div style="font-size:20px; font-weight:800; color:' + palette.text + '; margin-top:10px; display:flex; align-items:center; gap:8px; line-height:1.3;">',
                    '<span style="width:10px; height:10px; border-radius:50%; background:' + palette.border + '; flex-shrink:0; display:inline-block;"></span>',
                    escapeHtml(title),
                '</div>',
            '</div>',

            '<div style="display:flex; flex-direction:column; gap:12px;">',
                '<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px;">',
                    '<div class="drawer-detail-card">',
                        '<div class="drawer-card-label"><i class="fa fa-user-circle-o" style="color:#2563eb; font-size:15px;"></i> GIẢNG VIÊN</div>',
                        '<div class="drawer-card-value" style="font-size:13px;">' + escapeHtml(teacher) + '</div>',
                    '</div>',

                    roomLine ? '<div class="drawer-detail-card">'
                        + '<div class="drawer-card-label"><i class="fa ' + roomIcon + '" style="color:#8b5cf6; font-size:15px;"></i> ' + (mode === 'offline' ? 'PHÒNG HỌC' : 'LINK') + '</div>'
                        + '<div class="drawer-card-value" style="font-size:13px;">' + roomLine + '</div>'
                        + '</div>' : '',
                '</div>',
            '</div>'
        ].join('');

        container.innerHTML = html;
    }

    function renderMonthDrawerSlotList(sameDayEvents, activeId, currentEvent) {
        const container = document.getElementById('monthDrawerSlotList');
        const countEl = document.getElementById('monthDrawerSlotCount');
        const timeEl = document.getElementById('monthDrawerSlotTime');
        
        if (!container) return;

        if (countEl) {
            countEl.innerText = 'Tổng: ' + sameDayEvents.length + ' lớp';
        }

        if (timeEl && currentEvent) {
            const props = currentEvent.extendedProps || {};
            const startTime = formatTime(props.start_time || currentEvent.start_time);
            const endTime = formatTime(props.end_time || currentEvent.end_time);
            timeEl.innerText = '(' + startTime + ' - ' + endTime + ')';
        } else if (timeEl) {
            timeEl.innerText = '';
        }

        let html = '';
        sameDayEvents.forEach(function(ev) {
            const props = ev.extendedProps || {};
            const title = props.class_name || ev.title || 'Lớp học';
            const palette = getSubjectPalette(title);
            const teacher = props.teacher || 'Chưa phân công';
            const room = props.learning_mode === 'offline' ? props.room || '' : props.url ? 'Link: ' + (props.room_type_label || 'Liên kết học') : '';
            const startTime = formatTime(props.start_time);
            const endTime = formatTime(props.end_time);
            const evId = getEventId(ev);

            const isActive = (String(evId) === String(activeId));

            html += '<div class="drawer-slot-card' + (isActive ? ' active' : '') + '" style="background:' + palette.bg + '; color:' + palette.text + '; border:1.5px solid ' + (isActive ? palette.border : 'transparent') + '; border-radius:12px; padding:12px 14px; margin-bottom:8px; cursor:pointer; transition:all 0.2s ease;"'
                + ' onclick="switchMonthDrawerDetail(\'' + escapeHtml(evId) + '\')">'
                + '<div class="drawer-slot-card-top" style="display:flex; justify-content:space-between; align-items:center; font-size:14px; font-weight:700; margin-bottom:4px;">'
                + '<span><span style="display:inline-block; width:7px; height:7px; border-radius:50%; background:' + palette.border + '; margin-right:6px;"></span>' + escapeHtml(title) + '</span>'
                + '<span style="font-size:12px; opacity:0.9;">' + startTime + ' - ' + endTime + '</span>'
                + '</div>'
                + '<div class="drawer-slot-card-bottom" style="display:flex; align-items:center; gap:10px; font-size:12px; opacity:0.85;">'
                + '<span><i class="fa fa-user-o"></i> GV: ' + escapeHtml(teacher) + '</span>'
                + (room ? '<span><i class="fa ' + (props.learning_mode === 'offline' ? 'fa-building-o' : 'fa-link') + '"></i> ' + escapeHtml(room) + '</span>' : '')
                + '</div>'
                + '</div>';
        });

        container.innerHTML = html;
    }

    function switchMonthDrawerDetail(eventId) {
        const ev = calendarEvents.find(function(item) {
            return String(getEventId(item)) === String(eventId);
        });

        if (!ev) return;

        const dateStr = getEventDate(ev);
        const dayOfWeek = getDayOfWeekLabel(dateStr);
        const formattedDate = formatDateLabel(dateStr);
        const sameDayEvents = getEventsByDate(dateStr);
        const slotEvents = (currentDrawerMode === 'all') ? sameDayEvents : [ev];

        renderMonthDrawerDetail(ev, dayOfWeek, formattedDate);
        renderMonthDrawerSlotList(slotEvents, eventId, ev);

        const drawerBody = document.querySelector('#monthSessionDrawer .month-drawer-body');
        
        if (drawerBody) {
            if (typeof drawerBody.scrollTo === 'function') {
                drawerBody.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                drawerBody.scrollTop = 0;
            }
        }

    }

    function getEventDate(event) {
        if (!event) return '';

        if (event.extendedProps && event.extendedProps.date) {
            return String(event.extendedProps.date).split('T')[0].substring(0, 10);
        }

        if (event.startStr) {
            return event.startStr.substring(0, 10);
        }

        if (event.start) {
            if (typeof event.start === 'string') {
                return event.start.substring(0, 10);
            }

            if (event.start instanceof Date) {
                const y = event.start.getFullYear();
                const m = String(event.start.getMonth() + 1).padStart(2, '0');
                const d = String(event.start.getDate()).padStart(2, '0');
                
                return y + '-' + m + '-' + d;
            }
        }

        return '';
    }

    function getTodayString() {
        const today = new Date();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');

        return today.getFullYear() + '-' + month + '-' + day;
    }

    function getCalendarEventClass(arg) {
        const eventDate = getEventDate(arg.event);
        const today = getTodayString();

        if (eventDate < today) {
            return ['calendar-event-past'];
        }

        if (eventDate === today) {
            return ['calendar-event-today'];
        }

        return ['calendar-event-future'];
    }

    function getEventsByDate(dateString) {
        return calendarEvents
            .filter(function(event) {
                return getEventDate(event) === dateString;
            })
            .sort(function(first, second) {
                return String(first.extendedProps.start_time || '').localeCompare(String(second.extendedProps.start_time || ''));
            });
    }

    function renderSessionItem(event) {
        const props = event.extendedProps || {};
        const mode = getEventLearningMode(event);
        const title = props.class_name || event.title || 'Buổi học';
        const meetingUrl = props.url || '';
        let locationLine = '';

        if (mode === 'offline' && props.room) {
            locationLine = '<div class="day-session-room"><i class="fa fa-building"></i>Phòng học: ' + escapeHtml(props.room) + '</div>';
        } else if (meetingUrl) {
            locationLine = '<a class="day-session-link" href="' + escapeHtml(meetingUrl) + '" target="_blank" rel="noopener noreferrer"><i class="fa fa-link"></i> Link: ' + escapeHtml(props.room_type_label || 'Liên kết học') + '</a>';
        }
        if (mode === 'online' && props.room_type === 'webrtc') {
            locationLine += '<button type="button" class="day-session-link" onclick="openSessionMaterials(event, '
                + Number(props.session_id) + ')"><i class="fa fa-folder-open"></i> Tài liệu</button>';
        }

        return [
            '<div class="day-session-item">',
                '<div class="day-session-title">',
                    '<span>' + escapeHtml(title) + '</span>',
                    getModeBadgeHtml(mode),
                '</div>',
                '<div class="day-session-meta">',
                    '<div><i class="fa fa-user"></i>Giảng viên: ' + escapeHtml(props.teacher || 'Chưa phân công') + '</div>',
                    '<div><i class="fa fa-clock-o"></i>Thời gian: ' + escapeHtml(formatTime(props.start_time)) + ' - ' + escapeHtml(formatTime(props.end_time)) + '</div>',
                    locationLine,
                '</div>',
            '</div>'
        ].join('');
    }

    function renderCalendarEventContent(arg) {
        const props = arg.event.extendedProps || {};
        const mode = getEventLearningMode(arg.event);
        const title = props.class_name || arg.event.title || 'Buổi học';
        const palette = getSubjectPalette(title);
        const timeColor = palette.timeBg;

        const roomMeta = mode === 'offline' && props.room
            ? '<div class="calendar-cell-meta" style="color:' + palette.text + ';"><i class="fa fa-building" style="color:' + palette.border + ';"></i>Phòng: ' + escapeHtml(props.room) + '</div>'
            : mode === 'online' && props.url
                ? '<div class="calendar-cell-meta" style="color:' + palette.text + ';"><i class="fa fa-link" style="color:' + palette.border + ';"></i>Link: ' + escapeHtml(props.room_type_label || 'Liên kết học') + '</div>'
                : '';

        return {
            html: [
                '<div class="calendar-cell-event">',
                    '<div class="calendar-cell-title">',
                        '<span class="calendar-cell-time" style="background:' + timeColor + '">' + escapeHtml(formatTime(props.start_time)) + '–' + escapeHtml(formatTime(props.end_time)) + '</span>',
                        getModeTagHtml(mode),
                        '<span class="calendar-cell-name" style="color:' + palette.text + '" title="">' + escapeHtml(title) + '</span>',
                    '</div>',
                    '<div class="calendar-cell-meta" style="color:' + palette.text + ';" data-tooltip="Giảng viên: ' + escapeHtml(props.teacher || 'Chưa phân công') + '"><i class="fa fa-user" style="color:' + palette.border + ';"></i>Giảng viên: ' + escapeHtml(props.teacher || 'Chưa phân công') + '</div>',
                    roomMeta,
                '</div>'
            ].join('')
        };
    }

    function showDaySessions(dateString) {
        const modal = document.getElementById('daySessionsModal');
        const title = document.getElementById('daySessionsTitle');
        const body = document.getElementById('daySessionsBody');
        const events = getEventsByDate(dateString);

        resetSessionMaterialsPanel();
        title.innerText = 'Danh sách buổi học ngày ' + formatDateLabel(dateString);
        body.innerHTML = events.length
            ? events.map(renderSessionItem).join('')
            : '<div class="day-session-empty">Không có buổi học nào trong ngày này.</div>';
        document.body.style.overflow = 'hidden';
        modal.style.display = 'flex';
    }

    function openSessionMaterials(event, sessionId) {
        event.preventDefault();
        event.stopPropagation();
        const panel = document.getElementById('daySessionMaterials');
        const root = panel.querySelector('[data-classroom-material-manager]');
        const sessionItem = event.currentTarget.closest('.day-session-item');

        if (!sessionItem || !root) {
            return;
        }

        document.querySelectorAll('.day-session-item.is-materials-open').forEach(function(item) {
            item.classList.remove('is-materials-open');
        });

        sessionItem.classList.add('is-materials-open');
        sessionItem.appendChild(panel);
        panel.style.display = 'block';
        panel.dataset.sessionId = String(sessionId);
        root.classroomMaterialManager?.setSession(sessionId);

        requestAnimationFrame(function() {
            panel.scrollIntoView({behavior: 'smooth', block: 'nearest'});
        });
    }

    function resetSessionMaterialsPanel() {
        const panel = document.getElementById('daySessionMaterials');
        const host = document.getElementById('daySessionMaterialsHost');

        if (!panel || !host) {
            return;
        }

        panel.style.display = 'none';
        panel.dataset.sessionId = '';
        host.appendChild(panel);
        document.querySelectorAll('.day-session-item.is-materials-open').forEach(function(item) {
            item.classList.remove('is-materials-open');
        });
    }

    function closeDaySessionsModal() {
        resetSessionMaterialsPanel();
        document.getElementById('daySessionsModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-delete-session')) {
            const btn = e.target.closest('.btn-delete-session');
            const form = btn.closest('.delete-form');
            
            Swal.fire({
                title: 'Xác nhận xóa?',
                text: "Bạn không thể hoàn tác sau khi xóa buổi học này!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Đồng ý xóa',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        if (e.target.id === 'daySessionsModal') {
            closeDaySessionsModal();
        }
    });

    function switchView(view, btn) {
        document.querySelectorAll('.view-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');

        if (view === 'grid') {
            document.getElementById('gridView').style.display = 'block';
            document.getElementById('listView').style.display = 'none';

            if (calendar) calendar.render();

            updateCalendarUrl({ view: null });
        } else {
            document.getElementById('gridView').style.display = 'none';
            document.getElementById('listView').style.display = 'block';
            loadOlList({ page: 1 });
        }
    }

    function loadOlList(options) {
        let page = (options && options.page) ? options.page : getCurrentOlPage();
        let url = buildOlUrl(page, true);
        let listContent = document.getElementById('listContent');

        listContent.style.opacity = '.55';

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                listContent.innerHTML = data.html;
                let totalEl = document.getElementById('olTotal') || document.querySelector('.ol-count-bar strong');
                
                if (totalEl) {
                    totalEl.innerText = data.total;
                }
                listContent.style.opacity = '1';
                updateCalendarUrl({ page: page });
            })
            .catch(function() {
                listContent.style.opacity = '1';
                alert('Không thể tải danh sách lịch dạy.');
            });
    }

    const FULL_VI_DAYS = ['Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];

    function padTwo(num) {
        return String(num).padStart(2, '0');
    }

    function navigateCalendar(action) {
        if (!calendar) return;

        if (action === 'prev') {
            calendar.prev();
        } else if (action === 'next') {
            calendar.next();
        } else if (action === 'today') {
            calendar.today();
        }
    }

    function changeCalendarView(viewName) {
        if (!calendar) return;

        calendar.changeView(viewName);
    }

    function syncCalendarToolbar(info) {
        const viewType = info.view.type;
        const start = info.view.currentStart;
        const end = info.view.currentEnd;
        const now = new Date();
        const isCurrentPeriod = now >= start && now < end;

        const prevLabelEl = document.getElementById('calPrevLabel');
        const nextLabelEl = document.getElementById('calNextLabel');
        const prevBtnEl = document.getElementById('calPrevBtn');
        const nextBtnEl = document.getElementById('calNextBtn');
        const todayBtnEl = document.getElementById('calTodayBtn');
        const todayLabelEl = document.getElementById('calTodayLabel');
        const captionEl = document.getElementById('calPeriodCaption');
        const titleEl = document.getElementById('calPeriodTitle');

        let prevLabel = 'Tháng trước';
        let currentLabel = 'Tháng này';
        let nextLabel = 'Tháng sau';
        let captionText = 'Lịch theo tháng';
        let titleText = '';

        if (viewType === 'dayGridWeek') {
            const endInclusive = new Date(end.getTime() - 86400000);
            prevLabel = 'Tuần trước';
            currentLabel = 'Tuần này';
            nextLabel = 'Tuần sau';
            captionText = 'Lịch theo tuần';
            titleText = 'Từ ' + padTwo(start.getDate()) + '/' + padTwo(start.getMonth() + 1)
                + ' đến ' + padTwo(endInclusive.getDate()) + '/' + padTwo(endInclusive.getMonth() + 1) + '/' + endInclusive.getFullYear();
        } else if (viewType === 'timeGridDay') {
            prevLabel = 'Ngày trước';
            currentLabel = 'Hôm nay';
            nextLabel = 'Ngày sau';
            captionText = 'Lịch theo ngày';
            titleText = (FULL_VI_DAYS[start.getDay()] || '') + ', '
                + padTwo(start.getDate()) + '/' + padTwo(start.getMonth() + 1) + '/' + start.getFullYear();
        } else {
            titleText = 'Tháng ' + (start.getMonth() + 1) + ' năm ' + start.getFullYear();
        }

        if (prevLabelEl) prevLabelEl.textContent = prevLabel;
        if (nextLabelEl) nextLabelEl.textContent = nextLabel;
        if (prevBtnEl) prevBtnEl.title = 'Xem ' + prevLabel.toLowerCase();
        if (nextBtnEl) nextBtnEl.title = 'Xem ' + nextLabel.toLowerCase();
        if (captionEl) captionEl.textContent = captionText;
        if (titleEl) titleEl.textContent = titleText;

        if (todayBtnEl) {
            todayBtnEl.classList.toggle('is-current-period', isCurrentPeriod);
            todayBtnEl.title = (isCurrentPeriod ? 'Đang xem ' : 'Quay về ') + currentLabel.toLowerCase();
        }
        if (todayLabelEl) {
            todayLabelEl.textContent = currentLabel;
        }

        document.querySelectorAll('.cal-view-pill').forEach(function(btn) {
            btn.classList.toggle('is-active', btn.dataset.calView === viewType);
        });
    }

    function buildOlUrl(page, ajax) {
        let url = new URL(window.location.href);
        url.searchParams.set('view', 'list');
        url.searchParams.set('status', document.getElementById('olStatus').value);
        
        let qVal = document.querySelector('#olFilterForm [name="q"]').value;
        if (qVal) { url.searchParams.set('q', qVal); } else { url.searchParams.delete('q'); }

        let classVal = document.getElementById('olClass') ? document.getElementById('olClass').value : '';
        if (classVal) { url.searchParams.set('class_id', classVal); } else { url.searchParams.delete('class_id'); }

        let fromVal = document.getElementById('olFrom') ? document.getElementById('olFrom').value : '';
        if (fromVal) { url.searchParams.set('from', fromVal); } else { url.searchParams.delete('from'); }

        let toVal = document.getElementById('olTo') ? document.getElementById('olTo').value : '';
        if (toVal) { url.searchParams.set('to', toVal); } else { url.searchParams.delete('to'); }

        let modeVal = document.getElementById('olMode') ? document.getElementById('olMode').value : '';
        if (modeVal) { url.searchParams.set('hinh_thuc', modeVal); } else { url.searchParams.delete('hinh_thuc'); }

        url.searchParams.set('per_page', getOlPerPage());
        url.searchParams.set('page', page);

        if (ajax) {
            url.searchParams.set('ajax', '1');
        } else {
            url.searchParams.delete('ajax');
        }

        return url.toString();
    }

    function getOlPerPage() {
        let select = document.getElementById('olPerPage');

        return select ? select.value : '{{ $filters['per_page'] ?? 10 }}';
    }

    function getCurrentOlPage() {
        return new URL(window.location.href).searchParams.get('page') || 1;
    }

    function updateCalendarUrl(params) {
        let url = new URL(window.location.href);

        if (params.view === null) {
            url.searchParams.delete('view');
            url.searchParams.delete('ajax');
        } else {
            url = new URL(buildOlUrl(params.page || 1, false));
        }

        window.history.replaceState({}, '', url.toString());
    }

    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'vi',
            lazyFetching: false,
            headerToolbar: false,
            allDayText: 'Cả ngày',
            noEventsText: 'Không có buổi học nào để hiển thị',
            slotLabelFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
            eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
            dayHeaderContent: function(arg) {
                const dayLabel = FULL_VI_DAYS[arg.date.getDay()] || arg.text;

                if (arg.view.type === 'dayGridMonth') {
                    return dayLabel;
                }

                const dateLabel = padTwo(arg.date.getDate()) + '/' + padTwo(arg.date.getMonth() + 1);

                return dayLabel + ' (' + dateLabel + ')';
            },
            datesSet: syncCalendarToolbar,
            events: function(info, successCallback, failureCallback) {
                var startStr = info.startStr.split('T')[0];
                var endStr = info.endStr.split('T')[0];
                $.ajax({
                    url: '{{ route("ad.center.online.calendar_events") }}',
                    type: 'GET',
                    data: {
                        start: startStr,
                        end: endStr,
                        mode: activeLearningMode,
                        class_id: ($('#olClass').val() || null)
                    },
                    success: function(res) {
                        calendarEvents = res || [];
                        successCallback(calendarEvents);
                    },
                    error: function() {
                        failureCallback();
                    }
                });
            },
            slotEventOverlap: false,
            eventDidMount: function(info) {
                const props = info.event.extendedProps || {};
                const title = props.class_name || info.event.title || 'Buổi học';
                const palette = getSubjectPalette(title);

                info.el.style.setProperty('--event-bg', palette.bg);
                info.el.style.setProperty('--event-border', palette.border + '40');
                info.el.style.setProperty('--event-border-accent', palette.border);
                info.el.style.setProperty('--event-text', palette.text);
                const location = props.learning_mode === 'offline'
                    ? (props.room ? ' · Phòng: ' + props.room : '')
                    : (props.url ? ' · Link: ' + (props.room_type_label || 'Liên kết học') : '');
                info.el.title = title + ' · ' + formatTime(props.start_time) + '–' + formatTime(props.end_time)
                    + ' · GV: ' + (props.teacher || 'Chưa phân công') + location;
            },
            height: 'auto',
            firstDay: 1,
            nowIndicator: true,
            dayMaxEvents: 2,
            eventOrder: 'start',
            moreLinkContent: function(arg) {
                return 'Xem thêm ' + arg.num + ' buổi';
            },
            moreLinkClick: function(arg) {
                const date = arg.date;
                const y = date.getFullYear();
                const m = String(date.getMonth() + 1).padStart(2, '0');
                const d = String(date.getDate()).padStart(2, '0');
                const dateStr = y + '-' + m + '-' + d;
                openMonthDateDrawer(dateStr);
                
                return 'none';
            },
            eventClassNames: getCalendarEventClass,
            eventContent: renderCalendarEventContent,
            dateClick: function(info) {
                openMonthDateDrawer(info.dateStr);
            },
            eventClick: function(info) {
                if (info.jsEvent) {
                    info.jsEvent.preventDefault();
                    info.jsEvent.stopPropagation();
                }
                openMonthSessionDrawer(info.event, 'single');
            },
        });
        calendar.render();

        document.getElementById('olFilterForm').addEventListener('submit', function(event) {
            event.preventDefault();
            loadOlList({ page: 1 });
            if (calendar) calendar.refetchEvents();
        });

        document.addEventListener('click', function(e) {
            let pageLink = e.target.closest('#listContent .center-pagination a');

            if (!pageLink) {
                return;
            }

            e.preventDefault();
            let pageUrl = new URL(pageLink.href);
            loadOlList({ page: pageUrl.searchParams.get('page') || 1 });
        });

        $(document).on('mouseenter', '.fc-event', function() {
            this.removeAttribute('title');
            $(this).find('[title]').not('.calendar-cell-meta').attr('title', '');
        });

        if ($.fn.tooltip && typeof $.fn.tooltip === 'function') {
            try {
                $('body').tooltip({
                    selector: '.calendar-cell-meta',
                    container: 'body',
                    placement: 'auto top',
                    viewport: { selector: 'body', padding: 5 },
                    title: function() {
                        return $(this).attr('data-tooltip') || $(this).attr('title');
                    }
                });
            } catch (err) {
            }
        }

        $(document).on('show.bs.tooltip', function(e) {
            $('.tooltip').remove();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMonthSessionDrawer();
                closeDaySessionsModal();
            }
        });

    });
</script>
@stop

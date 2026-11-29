@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('disable_auto_refresh', '1')
@section('hide_top_errors', '1')
@section('content')
<link rel="stylesheet" href="{{ asset('css/jft-exam-config.css') }}">
<script src="{{ asset('js/jft-exam-config.js') }}"></script>
@php
use App\Constants\KiemTraCuoiHocPhanConstants;
@endphp
@if(request('embed') === 'program')
<style>
    .col-md-3.left_col, .top_nav, footer { display: none !important; }
    .right_col { margin-left: 0 !important; padding-top: 20px !important; }
    .nav-md .container.body .right_col { margin-left: 0 !important; }
</style>
@endif
<style>
@import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap');
.qb, .qb * { font-family: 'Be Vietnam Pro', sans-serif; box-sizing: border-box; }
.qb .fa, .qb .fa::before { font-family: FontAwesome !important; }
.qb {--c-primary:   #2563eb;--c-primary-l: #eff6ff;--c-success:   #16a34a;--c-warning:   #d97706;--c-danger:    #e11d48;--c-border:    #e2e8f0;--c-text:      #0f172a;--c-muted:     #64748b;--c-bg:        #f8fafc;--radius:      14px;--shadow:      0 4px 18px rgba(15,23,42,.07);padding-bottom: 40px;}
.qb-tabs {display:flex;gap:0;background:#fff;border:1px solid var(--c-border);border-radius:var(--radius) var(--radius) 0 0;overflow:hidden;margin-bottom:0;box-shadow:0 2px 8px rgba(15,23,42,.04);}
.qb-tab {flex:1;display:flex;align-items:center;justify-content:center;gap:10px;padding:16px 18px;font-size:13px;font-weight:700;color:var(--c-muted);cursor:pointer;border:none;background:transparent;border-bottom:3px solid transparent;transition:all .25s ease;font-family:inherit;position:relative;}
.qb-tab:hover {color:var(--c-text);background:#f8fafc;}
.qb-tab.active {color:var(--c-primary);border-bottom-color:var(--c-primary);background:#eff6ff;}
.qb-tab .qb-tab-icon {width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;transition:all .25s;}
.qb-tab.active .qb-tab-icon {box-shadow:0 2px 8px rgba(37,99,235,.15);}
.qb-tab-icon.t-blue {background:#eff6ff;color:#2563eb;}
.qb-tab-icon.t-amber {background:#fffbeb;color:#d97706;}
.qb-tab-icon.t-purple {background:#eff6ff;color:#2563eb;}
.qb-tab-badge {display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;border-radius:999px;background:#e2e8f0;color:#64748b;font-size:10px;font-weight:800;padding:0 6px;}
.qb-tab.active .qb-tab-badge {background:var(--c-primary-l);color:var(--c-primary);}
.qb-tab-panel {display:none;animation:qbFadeIn .3s ease;}
.qb-tab-panel.active {display:block;}
@keyframes qbFadeIn {from{opacity:0;transform:translateY(6px);}to{opacity:1;transform:translateY(0);}}
.qb-tab-content-wrap {background:#fff;border:1px solid var(--c-border);border-top:none;border-radius:0 0 var(--radius) var(--radius);padding:24px;margin-bottom:18px;box-shadow:var(--shadow);}
.qb-card-collapsible .qb-card-header {cursor:pointer;user-select:none;}
.qb-card-collapsible .qb-card-header:hover {background:linear-gradient(180deg, #eff6ff, #fff);}
.qb-card-collapsible .qb-card-toggle {margin-left:auto;font-size:12px;color:var(--c-muted);transition:transform .3s;}
.qb-card-collapsible.collapsed .qb-card-toggle {transform:rotate(-90deg);}
.qb-card-collapsible.collapsed .qb-card-body {display:none;}
.qb-card-collapsible {margin-bottom:14px;border:1px solid var(--c-border);border-radius:var(--radius);box-shadow:0 2px 10px rgba(15,23,42,.04);overflow:hidden;}
.qb-tab-nav-row {display:flex;justify-content:space-between;align-items:center;gap:12px;padding-top:8px;}
.qb-tab-nav-row .qb-btn {min-height:38px;font-size:12px;padding:8px 16px;border-radius:10px;}
.qb-tab-check {display:none;width:18px;height:18px;border-radius:50%;background:#16a34a;color:#fff;font-size:9px;align-items:center;justify-content:center;margin-left:4px;}
.qb-tab.completed .qb-tab-check {display:inline-flex;}
.qb-section-header-divider {display:flex;align-items:center;gap:10px;margin:20px 0 14px;font-size:13px;font-weight:700;color:var(--c-text);}
.qb-section-header-divider::after {content:'';flex:1;height:1px;background:var(--c-border);}
.qb-section-header-divider i {color:var(--c-primary);font-size:14px;}
.qb-header {display: flex;justify-content: space-between;align-items: flex-start;gap: 16px;margin-bottom: 22px;flex-wrap: wrap;}
.qb-breadcrumb {display: flex;align-items: center;gap: 6px;font-size: 12px;color: var(--c-muted);margin-bottom: 6px;}
.qb-breadcrumb a { color: var(--c-muted); text-decoration: none; }
.qb-breadcrumb a:hover { color: var(--c-primary); }
.qb-bc-sep { color: #cbd5e1; }
.qb-bc-current { color: var(--c-text); font-weight: 600; }
.qb-title-row {display: flex;align-items: center;gap: 12px;flex-wrap: wrap;}
.qb-title-row h1 {margin: 0;font-size: 22px;font-weight: 800;color: var(--c-text);}
.qb-title-badge {display: inline-flex;align-items: center;gap: 6px;padding: 5px 12px;border-radius: 999px;background: var(--c-primary-l);color: var(--c-primary);font-size: 11px;font-weight: 700;letter-spacing: .04em;}
.qb-stepper {display:none;}
.qb-alert {display: flex;align-items: flex-start;gap: 12px;padding: 14px 16px;border-radius: 12px;margin-bottom: 18px;font-size: 13px;font-weight: 500;}
.qb-alert-danger {background: #fef2f2;border: 1px solid #fecaca;color: #991b1b;}
.qb-layout {display: grid;grid-template-columns: 1fr 280px;gap: 20px;align-items: start;}
@media (max-width: 991px) {
        .qb-layout { grid-template-columns: 1fr; }
    }
.qb-sidebar {position: sticky; top: 16px;}
@media (max-width: 991px) {
        .qb-sidebar { position: static; }
    }
.qb-card {background: #fff;border: 1px solid var(--c-border);border-radius: var(--radius);margin-bottom: 14px;box-shadow: 0 2px 10px rgba(15,23,42,.04);overflow: hidden;}
.qb-card-header {display: flex;align-items: center;gap: 12px;padding: 14px 18px;border-bottom: 1px solid #f1f5f9;background: linear-gradient(180deg, #fafbff, #fff);}
.qb-card-icon {width: 34px;height: 34px;border-radius: 10px;display: flex;align-items: center;justify-content: center;font-size: 15px;flex-shrink: 0;}
.qb-card-icon.blue   { background: #eff6ff; color: #2563eb; }
.qb-card-icon.green  { background: #f0fdf4; color: #16a34a; }
.qb-card-icon.purple { background: #eff6ff; color: #2563eb; }
.qb-card-icon.amber  { background: #fffbeb; color: #d97706; }
.qb-card-header-text h4 {margin: 0;font-size: 15px;font-weight: 800;color: var(--c-text);}
.qb-card-header-text p {margin: 3px 0 0;font-size: 12px;color: var(--c-muted);line-height: 1.5;}
.qb-card-body { padding: 18px; }
.qb-field { margin-bottom: 14px; }
.qb-label {display: block;font-size: 12px;font-weight: 700;color: #374151;margin-bottom: 6px;}
.qb-required { color: var(--c-danger); margin-left: 2px; }  .qb-input, .qb-select, .qb-textarea {width: 100%;padding: 10px 14px;border: 1.5px solid var(--c-border);border-radius: 10px;font-size: 13px;font-family: inherit;color: var(--c-text);background: #fff;transition: border-color .2s, box-shadow .2s;outline: none;}
.qb-input:focus, .qb-select:focus, .qb-textarea:focus {border-color: var(--c-primary);box-shadow: 0 0 0 3px rgba(37,99,235,.12);}
.qb-select:disabled, .qb-select[disabled] {background:#f1f5f9;color:#94a3b8;cursor:not-allowed;opacity:.7;}
.qb-field-lock-note {display:none;align-items:flex-start;gap:8px;margin-top:0;padding:9px 11px;border-radius:11px;background:#fff9db;border:1px solid #fcd34d;font-size:11px;color:#92400e;font-weight:600;line-height:1.55;box-shadow:0 1px 0 rgba(255,255,255,.65) inset;}
.qb-field-lock-note.visible {display:flex;}
.qb-textarea { resize: vertical; min-height: 90px; }
.qb-hint { margin-top: 5px; font-size: 11px; color: var(--c-muted); line-height: 1.5; }
.qb-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.qb-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
@media (max-width: 768px) {  .qb-row, .qb-row-3 { grid-template-columns: 1fr; }  }
.qb-score-grid {display: grid;grid-template-columns: 1fr 1fr;gap: 14px;margin-top: 14px;}
@media (max-width: 768px) { .qb-score-grid { grid-template-columns: 1fr; } }
.qb-score-box {border: 1.5px solid var(--c-border);border-radius: 12px;padding: 16px;background: var(--c-bg);}
.qb-score-box.mc    { border-color: #bfdbfe; background: #eff6ff; }
.qb-score-box.essay { border-color: #d9f99d; background: #f7fee7; }
.qb-score-box h5 {margin: 0 0 12px;font-size: 13px;font-weight: 700;color: var(--c-text);display: flex;align-items: center;gap: 8px;}
.qb-score-alert {display: none;align-items: center;gap: 10px;margin-top: 12px;padding: 10px 14px;border-radius: 10px;background: #fef9ec;border: 1.5px solid #fcd34d;font-size: 12px;color: #92400e;font-weight: 600;}
.qb-pw-wrap { position: relative; }
.qb-pw-toggle {position: absolute;right: 12px;top: 50%;transform: translateY(-50%);color: var(--c-muted);cursor: pointer;font-size: 14px;}
.qb-actions {display: flex;justify-content: space-between;align-items: center;gap: 12px;flex-wrap: wrap;padding: 18px 0 4px;}
.qb-actions-right { display: flex; gap: 10px; }
.qb-btn {display: inline-flex;align-items: center;justify-content: center;gap: 8px;min-height: 42px;padding: 10px 20px;border-radius: 12px;border: 1.5px solid var(--c-border);background: #fff;color: var(--c-muted);font-size: 13px;font-weight: 700;text-decoration: none;cursor: pointer;transition: all .2s;font-family: inherit;}
.qb-btn:hover { transform: translateY(-1px); color: var(--c-text); text-decoration: none; box-shadow: 0 4px 14px rgba(0,0,0,.1); }
.qb-btn-success {background: linear-gradient(135deg, #16a34a, #15803d);color: #fff;border-color: transparent;box-shadow: 0 6px 18px rgba(22,163,74,.22);}
.qb-btn-success:hover { color: #fff; }
.qb-btn-success:disabled { opacity: .5; pointer-events: none; }
 .qb-summary {background: #fff;border: 1.5px solid var(--c-border);border-radius: var(--radius);overflow: hidden;box-shadow: var(--shadow);margin-bottom: 16px;}
.qb-summary-header {padding: 16px 18px;background: linear-gradient(135deg, #1e3a8a, #2563eb);color: #fff;}
.qb-summary-header h5 {margin: 0 0 2px;font-size: 14px;font-weight: 800;display: flex;align-items: center;gap: 8px;color:#fff;}
.qb-summary-header h5 i {color:#fff;}
.qb-summary-header span { font-size: 11px; opacity: .9;color:#fff; }
.qb-summary-grid {display: grid;grid-template-columns: 1fr 1fr;gap: 1px;background: var(--c-border);}
.qb-summary-item {padding: 16px 14px;background: #fff;text-align: center;}
.qb-summary-icon {width: 36px;height: 36px;border-radius: 10px;display: flex;align-items: center;justify-content: center;font-size: 16px;margin: 0 auto 8px;}
.s-blue   { background: #eff6ff; color: #2563eb; }
.s-green  { background: #f0fdf4; color: #16a34a; }
.s-amber  { background: #fffbeb; color: #d97706; }
.s-purple { background: #eff6ff; color: #2563eb; }
.qb-summary-value {font-size: 22px;font-weight: 800;color: var(--c-text);line-height: 1;transition: transform .2s;}
.qb-summary-label { font-size: 11px; color: var(--c-muted); margin-top: 4px; }
.qb-health {background:#fff;border:1.5px solid var(--c-border);border-radius:var(--radius);padding:18px;box-shadow:var(--shadow);margin-bottom:16px;}
.qb-health h5 {margin:0 0 12px;font-size:13px;font-weight:800;color:var(--c-text);display:flex;align-items:center;gap:8px;}
.qb-health-list {display:flex;flex-direction:column;gap:10px;}
.qb-health-item {display:flex;align-items:flex-start;gap:10px;padding:10px 12px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;font-size:12px;line-height:1.6;color:#475569;}
.qb-health-item i {margin-top:2px;flex-shrink:0;}
.qb-health-item.ok {border-color:#bbf7d0;background:#f0fdf4;color:#166534;}
.qb-health-item.ok i {color:#16a34a;}
.qb-health-item.warn {border-color:#fde68a;background:#fffbeb;color:#92400e;}
.qb-health-item.warn i {color:#d97706;}
.qb-logic-alert {display:none;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:12px;margin-bottom:18px;background:#fff7ed;border:1px solid #fdba74;color:#9a3412;font-size:12px;font-weight:600;line-height:1.6;}
.qb-step-lock-note {display:flex;align-items:flex-start;gap:10px;padding:13px 15px;border-radius:14px;margin-top:16px;background:linear-gradient(180deg,#fff8f1,#fff1e6);border:1px solid #fdba74;color:#9a3412;font-size:12px;font-weight:600;line-height:1.7;}
.qb-context-band {display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;}
.qb-context-pill {display:inline-flex;align-items:center;gap:6px;padding:7px 11px;border-radius:999px;background:#fff;border:1px solid #dbe5f0;font-size:11px;font-weight:700;color:#475569;box-shadow:0 1px 2px rgba(15,23,42,.04);}
.qb-derived-note {margin-top:10px;padding:10px 12px;border-radius:12px;background:#f8fafc;border:1px dashed #cbd5e1;font-size:11px;line-height:1.6;color:#64748b;}
.qb-jlpt-rules-card {position:relative;overflow:hidden;margin-top:12px;padding:14px;border:1px solid #bfdbfe;border-radius:18px;background:radial-gradient(circle at 100% 0%, rgba(14,165,233,.16), transparent 30%), linear-gradient(135deg,#ffffff 0%,#f8fbff 48%,#eef6ff 100%);box-shadow:0 14px 30px rgba(37,99,235,.08);color:#334155;}
.qb-jlpt-rules-card::before {content:'';position:absolute;left:0;top:0;bottom:0;width:5px;background:linear-gradient(180deg,#2563eb,#06b6d4);}
.qb-jlpt-head {display:flex;align-items:center;gap:11px;margin-bottom:11px;flex-wrap:wrap;}
.qb-jlpt-icon {width:38px;height:38px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#2563eb,#0891b2);color:#fff;box-shadow:0 10px 18px rgba(37,99,235,.22);flex-shrink:0;}
.qb-jlpt-title {font-size:13px;font-weight:900;color:#0f172a;line-height:1.25;}
.qb-jlpt-subtitle {margin-top:2px;font-size:11px;font-weight:700;color:#64748b;}
.qb-jlpt-pass-badge {margin-left:auto;min-width:82px;padding:8px 10px;border-radius:14px;background:#0f172a;color:#fff;text-align:center;box-shadow:0 10px 22px rgba(15,23,42,.14);}
.qb-jlpt-pass-badge strong {display:block;font-size:18px;line-height:1;font-weight:900;color:#fff;}
.qb-jlpt-pass-badge span {display:block;margin-top:2px;font-size:10px;font-weight:800;color:#cbd5e1;}
.qb-jlpt-note {display:flex;align-items:flex-start;gap:8px;margin-bottom:11px;padding:9px 10px;border-radius:13px;background:rgba(255,255,255,.72);border:1px solid rgba(191,219,254,.85);font-size:11px;line-height:1.6;color:#475569;}
.qb-jlpt-note i {margin-top:2px;color:#2563eb;}
.qb-jlpt-rule-list {display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:8px;}
.qb-jlpt-rule-row {padding:9px 10px;border-radius:13px;background:#fff;border:1px solid #e2e8f0;box-shadow:0 1px 0 rgba(255,255,255,.85) inset;}
.qb-jlpt-rule-top {display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:7px;font-size:11px;}
.qb-jlpt-rule-label {font-weight:800;color:#334155;}
.qb-jlpt-rule-value {font-weight:900;color:#1d4ed8;white-space:nowrap;}
.qb-jlpt-rule-track {height:6px;border-radius:999px;background:#e2e8f0;overflow:hidden;}
.qb-jlpt-rule-bar {height:100%;border-radius:999px;background:linear-gradient(90deg,#2563eb,#06b6d4);}
.qb-input[readonly] {background:#f8fafc;color:#475569;cursor:not-allowed;}
.qb-tips {background: #fff;border: 1.5px solid var(--c-border);border-radius: var(--radius);padding: 18px;box-shadow: var(--shadow);}
.qb-tips h5 {margin: 0 0 12px;font-size: 13px;font-weight: 800;color: var(--c-text);display: flex;align-items: center;gap: 8px;}
.qb-tip-item {display: flex;align-items: flex-start;gap: 10px;padding: 8px 0;border-bottom: 1px solid #f1f5f9;font-size: 12px;line-height: 1.6;color: var(--c-muted);}
.qb-tip-item:last-child { border-bottom: none; }
.qb-tip-item .fa { color: #16a34a; margin-top: 2px; flex-shrink: 0; }
.qb-cat-info {display:flex;align-items:center;gap:10px;margin-top:8px;padding:10px 14px;border-radius:10px;background:#eff6ff;border:1.5px solid #bfdbfe;font-size:12px;color:#1d4ed8;font-weight:600;transition:all .25s;}
.qb-cat-info .qb-cat-badge {display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;background:#2563eb;color:#fff;font-size:12px;font-weight:700;}
.qb-cat-info.none {background:#f8fafc;border-color:#e2e8f0;color:#94a3b8;}
.qb-mode-note {margin-top:0;padding:12px 14px;border-radius:14px;background:linear-gradient(180deg,#ffffff,#f8fbff);border:1px solid #dbe5f0;font-size:12px;line-height:1.65;color:#475569;box-shadow:0 8px 18px rgba(15,23,42,.04);}
.qb-mode-note strong {display:block;margin-bottom:4px;font-size:14px;font-weight:800;color:#0f172a;}
.qb-language-note {display:none;margin-top:0;padding:11px 13px;border-radius:12px;background:#f8fbff;border:1px solid #bfdbfe;font-size:12px;line-height:1.65;color:#1d4ed8;}
.qb-language-note strong {display:block;margin-bottom:4px;color:#1e3a8a;}
.qb-section-wrap {display:flex;flex-direction:column;gap:12px;}
.qb-section-toolbar {display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 12px;border:1px dashed #cbd5e1;border-radius:12px;background:#f8fafc;}
.qb-section-toolbar-text {font-size:12px;color:#475569;line-height:1.6;}
.qb-section-list {display:flex;flex-direction:column;gap:12px;}
.qb-section-card {--section-accent:#2563eb;--section-accent-soft:#eff6ff;position:relative;border:1.5px solid #dbeafe;border-left:7px solid var(--section-accent);border-radius:15px;background:linear-gradient(90deg,var(--section-accent-soft),#fff 16%);padding:13px 14px;box-shadow:0 6px 18px rgba(15,23,42,.035);}
.qb-section-card::before {content:'';position:absolute;left:0;top:0;right:0;height:4px;background:linear-gradient(90deg,var(--section-accent),transparent 68%);opacity:.45;}
.qb-section-card-head {display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:10px;}
.qb-section-card-title {font-size:12px;font-weight:800;color:var(--section-accent);display:flex;align-items:center;gap:7px;}
.qb-section-card-meta {font-size:11px;color:#64748b;margin-top:4px;line-height:1.5;}
.qb-section-card-remove {border:none;background:#fee2e2;color:#be123c;border-radius:9px;width:30px;height:30px;font-size:12px;cursor:pointer;}
.qb-section-empty {padding:18px;border-radius:14px;background:#fff;border:1px dashed #cbd5e1;font-size:13px;color:#64748b;text-align:center;}
.qb-inline-badges {display:flex;gap:8px;flex-wrap:wrap;}
.qb-inline-badge {display:inline-flex;align-items:center;gap:6px;padding:6px 9px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700;}
.qb-structure-hint {margin-top:10px;font-size:11px;color:#64748b;line-height:1.6;}
.qb-review-panel {margin-top:14px;padding:16px;border:1px solid #dbe5f0;border-radius:18px;background:linear-gradient(180deg,#fbfdff,#f8fafc);box-shadow:0 10px 24px rgba(15,23,42,.045);}
.qb-review-panel-head {display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;margin-bottom:10px;}
.qb-review-panel-title {font-size:15px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px;}
.qb-review-panel-subtitle {margin-top:3px;font-size:12px;line-height:1.55;color:#64748b;}
.qb-review-panel-state {display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:999px;background:#eef2ff;color:#4338ca;font-size:11px;font-weight:800;}
.qb-review-alerts {display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px;}
.qb-review-alerts > * {margin:0 !important;flex:1 1 340px;}
.qb-inline-note {display:none;align-items:flex-start;gap:8px;padding:9px 11px;border-radius:11px;background:#fffbeb;border:1px solid #fde68a;font-size:11px;color:#92400e;font-weight:600;line-height:1.55;}
.qb-review-grid {display:grid;grid-template-columns:minmax(0,1.12fr) minmax(300px,.88fr);gap:12px;align-items:start;}
.qb-review-main {display:flex;flex-direction:column;gap:10px;}
.qb-review-side {display:flex;flex-direction:column;gap:10px;}
.qb-review-summary {padding:12px 13px;border:1px solid #dbe5f0;border-radius:14px;background:#fff;}
.qb-review-summary-title {font-size:12px;font-weight:800;color:#334155;display:flex;align-items:center;gap:8px;margin-bottom:8px;}
.qb-review-actions {margin-top:18px;padding-top:16px;border-top:1px solid #e2e8f0;}
@media (max-width: 991px) {
    .qb-review-grid {grid-template-columns:1fr;}
    .qb-review-alerts > * {flex-basis:100%;}
}
.qb-sel-rules-panel {margin-top:14px;border-radius:14px;border:1.5px solid #bfdbfe;background:#eff6ff;padding:14px;}
.qb-sel-rules-header {display:flex;align-items:center;gap:8px;font-size:12px;font-weight:800;color:#1d4ed8;margin-bottom:12px;}
.qb-sel-rules-sources {display:flex;flex-direction:column;gap:8px;margin-bottom:10px;}
.qb-sel-source-row {display:grid;grid-template-columns:1fr 100px 34px;gap:8px;align-items:center;}
.qb-sel-source-row select,.qb-sel-source-row input{padding:8px 10px;border:1.5px solid #bfdbfe;border-radius:10px;font-size:12px;background:#fff;color:#172554;outline:none;width:100%;}
.qb-sel-source-row select:focus,.qb-sel-source-row input:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1);}
.qb-sel-source-remove{border:none;background:#fee2e2;color:#be123c;border-radius:8px;width:34px;height:34px;font-size:12px;cursor:pointer;flex-shrink:0;}
.qb-sel-source-add{display:inline-flex;align-items:center;gap:6px;padding:7px 12px;border:1.5px dashed #93c5fd;border-radius:10px;background:#fff;color:#2563eb;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;}
.qb-sel-source-add:hover{background:#eff6ff;border-color:#2563eb;}
.qb-sel-stats-wrap {display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;}
.qb-sel-stat-chip {display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700;}
.qb-sel-stat-easy {background:#dcfce7;color:#166534;}
.qb-sel-stat-medium {background:#fef3c7;color:#92400e;}
.qb-sel-stat-hard {background:#fee2e2;color:#be123c;}
.qb-sel-stat-total {background:#eff6ff;color:#1d4ed8;}
.qb-sel-stat-loading {color:#94a3b8;font-size:11px;font-style:italic;}
.qb-sel-shuffle-row {display:flex;align-items:center;gap:8px;margin-top:10px;font-size:12px;color:#475569;}
.qb-sel-shuffle-row input[type=checkbox]{accent-color:#2563eb;width:15px;height:15px;cursor:pointer;}
.qb-type-picker-wrap {padding:10px;border:1px solid #e2e8f0;border-radius:13px;background:linear-gradient(180deg,#fcfcff,#f8fafc);}
.qb-type-picker {display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;}
.qb-type-chip {display:flex;align-items:center;gap:7px;padding:8px 9px;border:1.5px solid #dbe5f0;border-radius:11px;background:#fff;cursor:pointer;transition:all .2s;min-height:42px;}
.qb-type-chip:hover {border-color:#93c5fd;background:#eff6ff;}
.qb-type-chip input {margin-top:2px;accent-color:#2563eb;flex-shrink:0;}
.qb-type-chip.is-active {border-color:#2563eb;background:#eff6ff;box-shadow:0 0 0 3px rgba(37,99,235,.08);}
.qb-type-chip-text {display:flex;flex-direction:column;justify-content:center;min-width:0;}
.qb-type-chip-title {font-size:11px;font-weight:700;color:#1f2937;line-height:1.3;}
@media (max-width: 1100px) {.qb-type-picker {grid-template-columns:repeat(3,minmax(0,1fr));}}
@media (max-width: 900px) {.qb-type-picker {grid-template-columns:repeat(2,minmax(0,1fr));}}
@media (max-width: 600px) {.qb-type-picker {grid-template-columns:1fr;}}
.qb-sidebar-note {font-size:11px;color:#64748b;line-height:1.7;margin-top:10px;}
.qb-mondais-container {margin-top:18px;padding-top:18px;border-top:1px dashed #cbd5e1;}
.qb-mondais-header {display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;}
.qb-mondais-title {display:flex;align-items:flex-start;gap:12px;}
.qb-mondais-title-icon {width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#eff6ff,#dbeafe);color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
.qb-mondais-title-text h4 {margin:0;font-size:15px;font-weight:800;color:#1e293b;}
.qb-mondais-title-text p {margin:4px 0 0;font-size:12px;line-height:1.6;color:#64748b;}
.qb-btn-mondai {min-height:40px;padding:9px 14px;border:none;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 8px 18px rgba(37,99,235,.18);}
.qb-btn-mondai:hover {color:#fff;}
.qb-mondais-list {display:flex;flex-direction:column;gap:12px;}
.qb-mondai-empty {padding:18px;border-radius:16px;border:1px dashed #cbd5e1;background:#fff;text-align:center;font-size:13px;color:#64748b;}
.qb-mondai-item {position:relative;padding:18px;border:1px solid #dbe5f0;border-radius:16px;background:linear-gradient(180deg,#ffffff,#f8fbff);box-shadow:0 10px 24px rgba(15,23,42,.04);}
.qb-mondai-head {display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px;padding-right:42px;}
.qb-mondai-badge {display:inline-flex;align-items:center;gap:8px;padding:7px 11px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:800;letter-spacing:.02em;}
.qb-mondai-desc {margin-top:7px;font-size:12px;line-height:1.6;color:#64748b;}
.qb-mondai-stats {display:flex;flex-wrap:wrap;gap:8px;}
.qb-mondai-stat {display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:#fff;border:1px solid #dbe5f0;font-size:11px;font-weight:700;color:#475569;}
.qb-mondai-remove {position:absolute;top:14px;right:14px;width:32px;height:32px;border:none;border-radius:10px;background:#fee2e2;color:#dc2626;cursor:pointer;transition:all .2s;}
.qb-mondai-remove:hover {background:#fecaca;transform:translateY(-1px);}
.qb-mondai-grid-top {display:grid;grid-template-columns:minmax(0,1.55fr) minmax(220px,1fr);gap:12px;margin-bottom:12px;}
.qb-mondai-grid-bottom {display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;}
.qb-mondai-field {margin-bottom:0;}
.qb-mondai-field .qb-label {font-size:13px;margin-bottom:6px;color:#475569;}
.qb-mondai-field .qb-input,
.qb-mondai-field .qb-select,
.qb-mondai-field .qb-textarea {min-height:44px;padding:10px 12px;font-size:14px;border-radius:12px;}
.qb-mondai-field-full {grid-column:1 / -1;}
.qb-inline-action {display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:8px;}
.qb-inline-action-text {font-size:11px;color:#64748b;line-height:1.5;}
.qb-link-btn {display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:7px 12px;border:none;border-radius:999px;background:#eff6ff;color:#2563eb;font-size:11px;font-weight:800;cursor:pointer;transition:all .2s;font-family:inherit;}
.qb-link-btn:hover {background:#dbeafe;transform:translateY(-1px);}
.qb-modal-overlay {display:none;position:fixed;inset:0;z-index:10020;background:rgba(15,23,42,.45);backdrop-filter:blur(3px);padding:20px;align-items:center;justify-content:center;}
.qb-modal-overlay.open {display:flex;}
.qb-modal {width:100%;max-width:460px;background:#fff;border:1px solid #dbe5f0;border-radius:18px;box-shadow:0 24px 70px rgba(15,23,42,.22);overflow:hidden;}
.qb-modal-header {display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 20px;border-bottom:1px solid #eef2f7;background:linear-gradient(180deg,#fbfdff,#fff);}
.qb-modal-header h4 {margin:0;font-size:16px;font-weight:800;color:#0f172a;}
.qb-modal-header p {margin:4px 0 0;font-size:12px;line-height:1.6;color:#64748b;}
.qb-modal-close {border:none;background:#f8fafc;color:#64748b;width:34px;height:34px;border-radius:10px;cursor:pointer;font-size:15px;flex-shrink:0;}
.qb-modal-body {padding:20px;}
.qb-modal-status {display:none;margin-top:12px;padding:11px 13px;border-radius:12px;font-size:12px;line-height:1.55;font-weight:600;}
.qb-modal-status.info {display:block;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;}
.qb-modal-status.success {display:block;background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;}
.qb-modal-status.error {display:block;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;}
.qb-modal-actions {display:flex;justify-content:flex-end;gap:10px;margin-top:18px;flex-wrap:wrap;}
@media (max-width: 1200px) {
    .qb-mondai-grid-bottom {grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media (max-width: 768px) {
    .qb-mondai-grid-top,
    .qb-mondai-grid-bottom {grid-template-columns:1fr;}
    .qb-mondai-head {padding-right:0;}
    .qb-mondai-remove {top:12px;right:12px;}
}
.qb-inline-action {display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:8px;}
.qb-inline-action-text {font-size:11px;color:#64748b;line-height:1.5;}
.qb-link-btn {display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:7px 12px;border:none;border-radius:999px;background:#eff6ff;color:#2563eb;font-size:11px;font-weight:800;cursor:pointer;transition:all .2s;font-family:inherit;}
.qb-link-btn:hover {background:#dbeafe;transform:translateY(-1px);}
.qb-modal-overlay {display:none;position:fixed;inset:0;z-index:10020;background:rgba(15,23,42,.45);backdrop-filter:blur(3px);padding:20px;align-items:center;justify-content:center;}
.qb-modal-overlay.open {display:flex;}
.qb-modal {width:100%;max-width:460px;background:#fff;border:1px solid #dbe5f0;border-radius:18px;box-shadow:0 24px 70px rgba(15,23,42,.22);overflow:hidden;}
.qb-modal-header {display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 20px;border-bottom:1px solid #eef2f7;background:linear-gradient(180deg,#fbfdff,#fff);}
.qb-modal-header h4 {margin:0;font-size:16px;font-weight:800;color:#0f172a;}
.qb-modal-header p {margin:4px 0 0;font-size:12px;line-height:1.6;color:#64748b;}
.qb-modal-close {border:none;background:#f8fafc;color:#64748b;width:34px;height:34px;border-radius:10px;cursor:pointer;font-size:15px;flex-shrink:0;}
.qb-modal-body {padding:20px;}
.qb-modal-status {display:none;margin-top:12px;padding:11px 13px;border-radius:12px;font-size:12px;line-height:1.55;font-weight:600;}
.qb-modal-status.info {display:block;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;}
.qb-modal-status.success {display:block;background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;}
.qb-modal-status.error {display:block;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;}
.qb-modal-actions {display:flex;justify-content:flex-end;gap:10px;margin-top:18px;flex-wrap:wrap;}
@if(request('embed') === 'program')
.qb { padding-top: 0; }
.qb-header { margin-bottom: 12px; }
.qb-breadcrumb,
.qb-header > a.qb-btn { display: none !important; }
@endif

@media (max-width: 768px) {
    .qb {
        min-width: 0;
        width: 100%;
    }

    .qb-header {
        align-items: stretch;
    }

    .qb-header > a.qb-btn,
    .qb-actions-right,
    .qb-actions-right .qb-btn {
        width: 100%;
    }

    .qb-tabs {
        flex-wrap: wrap;
    }

    .qb-tab {
        flex: 1 1 150px;
        min-width: 0;
        padding: 12px 10px;
        font-size: 12px;
    }

    .qb-tab-content-wrap,
    .qb-card-body {
        padding: 16px;
    }

    .qb-summary-grid {
        grid-template-columns: 1fr;
    }

    .qb-review-grid {
        grid-template-columns: 1fr;
    }

    .qb-jlpt-head,
    .qb-section-card-head,
    .qb-section-toolbar,
    .qb-review-panel-head,
    .qb-tab-nav-row {
        align-items: stretch;
        flex-direction: column;
    }

    .qb-jlpt-pass-badge {
        margin-left: 0;
        width: fit-content;
    }

    .qb-jlpt-rule-list {
        grid-template-columns: 1fr;
    }

    .qb-tab-nav-row .qb-btn,
    .qb-section-toolbar .qb-btn,
    .qb-review-actions .qb-btn {
        width: 100%;
    }

    .qb-mondai-grid-top,
    .qb-mondai-grid-bottom,
    .qb-score-grid {
        grid-template-columns: 1fr;
    }

    .qb-mondai-head {
        padding-right: 0;
    }

    .qb-modal-overlay {
        padding: 12px;
    }

    .qb-modal {
        max-height: calc(100dvh - 24px);
        display: flex;
        flex-direction: column;
    }

    .qb-modal-body {
        overflow-y: auto;
    }
}

@media (max-width: 375px) {
    .qb-title-row h1 {
        font-size: 19px;
    }

    .qb-card-header {
        align-items: flex-start;
    }

    .qb-card-header-text,
    .qb-card-header-text h4,
    .qb-card-header-text p {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .qb-context-pill,
    .qb-inline-badge {
        max-width: 100%;
        overflow-wrap: anywhere;
    }
}
#quickCategoryModal .qb-modal{max-height:calc(100dvh - 32px);display:flex;flex-direction:column}
#quickCategoryModal .qb-modal-header{flex-shrink:0}
#quickCategoryModal .qb-modal-body{overflow-y:auto;min-height:0}
.qb-quick-sites{min-width:0;margin:0 0 16px;padding:12px;border:1px solid #dbe5f0;border-radius:10px}
.qb-quick-sites legend{width:auto;margin:0;padding:0 4px}
.qb-quick-sites-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.qb-quick-site{display:flex;align-items:center;gap:8px;min-height:42px;padding:9px 12px;border:1px solid #dbe5f0;border-radius:8px;background:#fff;font:600 13px Inter,sans-serif;color:#334155;cursor:pointer;box-sizing:border-box}
.qb-quick-site input{width:16px;height:16px;margin:0;accent-color:var(--primary-color,#991b1b)}
.qb-quick-site:has(input:checked){border-color:var(--primary-color,#991b1b);background:#fff7f7}
.qb-quick-site:focus-within{outline:2px solid #fecdd3;outline-offset:2px}
.qb-quick-sites .qb-hint{margin:8px 0 0}
.qb-quick-sites.has-error{border-color:#dc2626;background:#fffafa}
.qb-quick-sites-error{margin-top:8px;color:#b91c1c;font:500 12px Inter,sans-serif}
</style>


<div class="col-md-12 qb">
    <x-center.page-header
        :title="isset($exam) ? 'Chỉnh sửa cấu hình đề thi' : 'Tạo đề thi mới'"
        :description="isset($exam) ? 'Cập nhật cấu hình, thời lượng và cách chấm của đề thi.' : 'Thiết lập cấu hình đề thi mới cho trung tâm.'"
        icon="fa-file-text-o"
        action-url="/admincp/center/thi"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />
    
    @include('trungtam.partials._exam_wizard', ['step' => 1, 'exam' => $exam ?? null])
    <script>
        if (window.setThreeStepWizard) setThreeStepWizard(1);
    </script>

    @if($errors->any())
    <div class="qb-alert qb-alert-danger">
        <i class="fa fa-exclamation-triangle" style="font-size: 16px;"></i>
        <div class="jft-validation-content">
            @foreach(($examFormErrors['groups'] ?? []) as $group)
            <div class="jft-validation-group">
                <strong>{{ $group['section_name'] }}</strong>
                <div>{{ count($group['question_ids']) }} câu chưa có bản <strong>{{ $group['language'] }}</strong>. Hãy bổ sung bản dịch hoặc chọn “Nội dung gốc”.</div>
                <details class="jft-validation-details">
                    <summary>Xem {{ count($group['question_ids']) }} câu cần bổ sung</summary>
                    <ul class="jft-validation-questions">
                        @foreach($group['question_ids'] as $questionId)
                        <li>
                            @if(!empty($exam->id))
                            <a href="{{ url('/admincp/center/thi/' . (int) $exam->id) }}#q-{{ $questionId }}">
                            @endif
                                @if(isset($examFormErrors['question_numbers'][$questionId]))
                                Câu {{ $examFormErrors['question_numbers'][$questionId] }} (#{{ $questionId }})
                                @else
                                Nhóm câu hỏi #{{ $questionId }}
                                @endif
                            @if(!empty($exam->id))
                            </a>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </details>
            </div>
            @endforeach
            @foreach(($examFormErrors['other'] ?? $errors->all()) as $e)
            <div style="margin-bottom: 2px;">{{ $e }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="qb-logic-alert" id="formLogicAlert">
        <i class="fa fa-exclamation-triangle"></i>
        <span id="formLogicAlertText">Biểu mẫu còn một số điểm cần kiểm tra lại trước khi lưu.</span>
    </div>

    <form id="examCreateForm" action="{{ isset($exam) ? '/admincp/center/thi/' . $exam->id . '/sua' : '/admincp/center/thi/them' }}" method="POST" novalidate>
        @csrf
        @if(isset($exam))
            @method('PUT')
        @endif
        <input type="hidden" name="sections_json" id="sections_json" value="{{ old('sections_json', isset($initialEditSections) ? json_encode($initialEditSections, JSON_UNESCAPED_UNICODE) : '') }}">
        @if(request('embed') === 'program')
        <input type="hidden" name="embed" value="program">
        @endif

        <div class="qb-layout">
            <div class="qb-main">
                <div class="qb-tabs">
                    <button type="button" class="qb-tab active" data-tab="tab-basic" onclick="switchTab('tab-basic')">
                        <span class="qb-tab-icon t-blue"><i class="fa fa-info-circle"></i></span>
                        <span>Thông tin cơ bản</span>
                    </button>
                    <button type="button" class="qb-tab" data-tab="tab-structure" onclick="switchTab('tab-structure')">
                        <span class="qb-tab-icon t-amber"><i class="fa fa-sitemap"></i></span>
                        <span>Cấu trúc đề</span>
                    </button>
                    <button type="button" class="qb-tab" data-tab="tab-settings" onclick="switchTab('tab-settings')">
                        <span class="qb-tab-icon t-purple"><i class="fa fa-cog"></i></span>
                        <span>Thiết lập thi</span>
                    </button>
                </div>

                <div class="qb-tab-content-wrap">
                    <div class="qb-tab-panel active" id="tab-basic">
                        <div class="qb-card" style="margin-bottom:0">
                            <div class="qb-card-header">
                                <div class="qb-card-icon blue"><i class="fa fa-info-circle"></i></div>
                                <div class="qb-card-header-text">
                                    <h4>Thông tin cơ bản</h4>
                                    <p>Nhập thông tin tổng quan cho đề thi</p>
                                </div>
                            </div>
                            <div class="qb-card-body">
                                <div class="qb-field">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                                        <label class="qb-label" style="margin-bottom:0">Tiêu đề đề thi <span class="qb-required">*</span></label>
                                        <span id="title_char_counter" style="font-size:12px;color:#64748b;font-weight:500">Còn lại 255 ký tự</span>
                                    </div>
                                    <input type="text" name="title" id="title" class="qb-input" value="{{ old('title', $exam->title ?? '') }}" maxlength="255" placeholder="VD: Kiểm tra cuối kỳ PHP & Laravel" required>
                                </div>

                                <div class="qb-row">
                                    <div class="qb-field">
                                        <label class="qb-label">Trạng thái làm <span class="qb-required">*</span></label>
                                        <select name="doing_status" id="doing_status" class="qb-select" required>
                                            <option value="lam_truoc" {{ old('doing_status', $exam->doing_status ?? 'lam_truoc') == 'lam_truoc' ? 'selected' : '' }}>Làm trước</option>
                                            <option value="lam_sau" {{ old('doing_status', $exam->doing_status ?? '') == 'lam_sau' ? 'selected' : '' }}>Làm sau</option>
                                            <option value="btvn" {{ old('doing_status', $exam->doing_status ?? '') == 'btvn' ? 'selected' : '' }}>Bài tập về nhà (BTVN)</option>
                                        </select>
                                        <div class="qb-hint">Thời điểm học viên thực hiện bài thi</div>
                                    </div>
                                    <div class="qb-field">
                                        <label class="qb-label">Loại bài thi (Thực hành / Kiểm tra / Thi thử) <span class="qb-required">*</span></label>
                                        <select name="exam_kind" id="exam_kind" class="qb-select" required>
                                            <option value="test" {{ old('exam_kind', $exam->exam_kind ?? 'test') == 'test' ? 'selected' : '' }}>Kiểm tra</option>
                                            <option value="practice" {{ old('exam_kind', $exam->exam_kind ?? '') == 'practice' ? 'selected' : '' }}>Thực hành</option>
                                            <option value="mock_test" {{ old('exam_kind', $exam->exam_kind ?? '') == 'mock_test' ? 'selected' : '' }}>Thi thử - test kiến thức</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="qb-row">
                                    <div class="qb-field">
                                        <label class="qb-label">Trạng thái truy cập (Private / Public) <span class="qb-required">*</span></label>
                                        <select name="audience_mode" id="audience_mode" class="qb-select" required>
                                            <option value="student_only" {{ old('audience_mode', $exam->audience_mode ?? 'student_only') == 'student_only' ? 'selected' : '' }}>Private (Chỉ sinh viên/học viên đã đăng ký)</option>
                                            <option value="guest_allowed" {{ old('audience_mode', $exam->audience_mode ?? '') == 'guest_allowed' ? 'selected' : '' }}>Public (Công khai - Cho phép cả khách vãng lai)</option>
                                        </select>
                                        <input type="hidden" name="audience_mode" id="audience_mode_hidden" value="{{ old('audience_mode', $exam->audience_mode ?? 'student_only') }}">
                                        <div class="qb-hint" id="audience_mode_hint">Dùng cho link public. Nếu cho phép khách, hệ thống sẽ yêu cầu nhập họ tên, SĐT, email trước khi bắt đầu thi.</div>
                                    </div>
                                    <div class="qb-field">
                                        <label class="qb-label">Dạng đề <span class="qb-required">*</span></label>
                                        <select name="exam_type" id="exam_type" class="qb-select" required>
                                            <option value="multiple_choice" {{ old('exam_type', $exam->exam_type ?? 'multiple_choice') == 'multiple_choice' ? 'selected' : '' }}>Trắc nghiệm</option>
                                            <option value="mixed" {{ old('exam_type', $exam->exam_type ?? '') == 'mixed' ? 'selected' : '' }}>Trắc nghiệm + Tự luận</option>
                                            <option value="essay" {{ old('exam_type', $exam->exam_type ?? '') == 'essay' ? 'selected' : '' }}>Tự luận</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="qb-field">
                                    <label class="qb-label">Cấu hình hình thức làm bài</label>
                                    @php
                                        $currentConfig = isset($exam) ? json_decode((string) ($exam->config_json ?? ''), true) : [];
                                        $selectedPracticeMode = old(
                                            'public_practice_mode',
                                            is_array($currentConfig) && !empty($currentConfig['public_practice_mode'])
                                                ? $currentConfig['public_practice_mode']
                                                : (isset($exam) ? 'flexible_parts' : 'strict_full')
                                        );
                                    @endphp
                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                                        <label class="qb-type-chip {{ $selectedPracticeMode === 'strict_full' ? 'is-active' : '' }}" style="cursor:pointer;align-items:center;min-height:44px">
                                            <input type="radio" name="public_practice_mode" value="strict_full" {{ $selectedPracticeMode === 'strict_full' ? 'checked' : '' }}>
                                            <div class="qb-type-chip-text">
                                                <div class="qb-type-chip-title">Chỉ thi toàn bộ đề</div>
                                            </div>
                                        </label>
                                        <label class="qb-type-chip {{ $selectedPracticeMode === 'flexible_parts' ? 'is-active' : '' }}" style="cursor:pointer;align-items:center;min-height:44px">
                                            <input type="radio" name="public_practice_mode" value="flexible_parts" {{ $selectedPracticeMode === 'flexible_parts' ? 'checked' : '' }}>
                                            <div class="qb-type-chip-text">
                                                <div class="qb-type-chip-title">Cho phép thi từng phần</div>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="qb-hint">Chỉ thi toàn bộ đề: không cho chọn từng part. Cho phép thi từng phần: học viên được chọn thi Full hoặc thi theo từng part đã cấu hình.</div>
                                </div>

                                <div class="qb-field">
                                    <label class="qb-label">Cho phép xem đáp án & giải thích</label>
                                    @php
                                        $selectedExplanationVisibilityMode = old(
                                            'explanation_visibility_mode',
                                            is_array($currentConfig) && !empty($currentConfig['explanation_visibility_mode'])
                                                ? $currentConfig['explanation_visibility_mode']
                                                : 'show'
                                        );
                                    @endphp
                                    <select name="explanation_visibility_mode" class="qb-select">
                                        <option value="show" {{ $selectedExplanationVisibilityMode === 'show' ? 'selected' : '' }}>Cho phép xem đáp án & giải thích sau khi nộp</option>
                                        <option value="hide" {{ $selectedExplanationVisibilityMode === 'hide' ? 'selected' : '' }}>Không cho xem đáp án & giải thích</option>
                                    </select>
                                    <div class="qb-hint">Nếu bật, học viên có thể xem phần đáp án đúng và giải thích sau khi hoàn thành bài thi.</div>
                                </div>

                                <div class="qb-field">
                                    <label class="qb-label">Kiểm soát audio bài nghe</label>
                                    @php
                                        $selectedAudioSeekLockEnabled = (string) old(
                                            'audio_seek_lock_enabled',
                                            array_key_exists('audio_seek_lock_enabled', $currentConfig ?? [])
                                                ? (int) !empty($currentConfig['audio_seek_lock_enabled'])
                                                : (isset($exam) ? 0 : 1)
                                        );
                                        $selectedAudioMaxPlays = old(
                                            'audio_max_plays',
                                            array_key_exists('audio_max_plays', $currentConfig ?? [])
                                                ? max(0, (int) ($currentConfig['audio_max_plays'] ?? 0))
                                                : (isset($exam) ? 0 : 1)
                                        );
                                    @endphp
                                    <div class="qb-row">
                                        <div class="qb-field" style="margin-bottom:0">
                                            <label class="qb-label">Khóa thanh tua audio</label>
                                            <select name="audio_seek_lock_enabled" class="qb-select">
                                                <option value="1" {{ $selectedAudioSeekLockEnabled === '1' ? 'selected' : '' }}>Bật khóa tua</option>
                                                <option value="0" {{ $selectedAudioSeekLockEnabled === '0' ? 'selected' : '' }}>Cho phép tua</option>
                                            </select>
                                        </div>
                                        <div class="qb-field" style="margin-bottom:0">
                                            <label class="qb-label">Giới hạn số lượt phát / mỗi audio</label>
                                            <input type="number" name="audio_max_plays" class="qb-input" min="0" max="20" value="{{ $selectedAudioMaxPlays }}">
                                        </div>
                                    </div>
                                    <div class="qb-hint">Nhập `0` nếu muốn không giới hạn lượt phát. Khi audio đã bắt đầu, học viên sẽ phải nghe liên tục đến hết bài.</div>
                                </div>

                                <div class="qb-field">
                                    <label class="qb-label">Mô tả đề thi</label>
                                    <textarea name="description" class="qb-textarea" placeholder="Ghi chú nội bộ hoặc mô tả phạm vi đề thi (không bắt buộc)">{{ old('description', $exam->description ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="qb-tab-nav-row">
                            <span></span>
                            <button type="button" class="qb-btn" onclick="switchTab('tab-structure')">
                                Tiếp: Cấu trúc đề <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="qb-tab-panel" id="tab-structure">
                        <div class="qb-card">
                            <div class="qb-card-header">
                                <div class="qb-card-icon amber"><i class="fa fa-sitemap"></i></div>
                                <div class="qb-card-header-text">
                                    <h4>Chế độ ra đề & cấu trúc đề</h4>
                                    <p>Dùng một form chung, sau đó chọn cấu hình phù hợp cho bài tập, đề kiểm tra hoặc đề thi ngôn ngữ.</p>
                                </div>
                            </div>
                            <div class="qb-card-body">
                                <div class="qb-field" style="margin-bottom:20px">
                                    <label class="qb-label">Hình thức ra đề <span class="qb-required">*</span></label>
                                    @php
                                        $currentGenerationMode = isset($exam) ? ($exam->question_generation_mode ?? 'fixed') : 'fixed';
                                        $selectedGenerationMode = old('question_generation_mode', $currentGenerationMode);
                                    @endphp
                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                                        <label id="gen-mode-fixed-label" class="qb-type-chip {{ $selectedGenerationMode === 'fixed' ? 'is-active' : '' }}" style="cursor:pointer;align-items:center" onclick="setGenMode('fixed')">
                                            <input type="radio" name="question_generation_mode" id="gen_mode_fixed"
                                                value="fixed" style="display:none" {{ $selectedGenerationMode === 'fixed' ? 'checked' : '' }}>
                                            <span style="font-size:24px;margin-right:10px">📋</span>
                                            <div>
                                                <div style="font-size:13px;font-weight:800;color:#1f2937">Đề cố định</div>
                                                <div style="font-size:11px;color:#64748b;margin-top:2px">Admin thêm câu hỏi thủ công, mọi học viên làm chung một đề.</div>
                                            </div>
                                        </label>
                                        <label id="gen-mode-random-label" class="qb-type-chip {{ $selectedGenerationMode === 'random_per_student' ? 'is-active' : '' }}" style="cursor:pointer;align-items:center" onclick="setGenMode('random_per_student')">
                                            <input type="radio" name="question_generation_mode" id="gen_mode_random"
                                                value="random_per_student" style="display:none" {{ $selectedGenerationMode === 'random_per_student' ? 'checked' : '' }}>
                                            <span style="font-size:24px;margin-right:10px">🎲</span>
                                            <div>
                                                <div style="font-size:13px;font-weight:800;color:#1f2937">Ngẫu nhiên theo cấu trúc</div>
                                                <div style="font-size:11px;color:#64748b;margin-top:2px">Mỗi học viên nhận một bộ câu riêng được sinh từ ngân hàng khi bắt đầu thi.</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="qb-row">
                                    <div class="qb-field">
                                        <label class="qb-label">Kiểu ra đề <span class="qb-required">*</span></label>
                                        <select name="exam_mode" id="exam_mode" class="qb-select" required>
                                            <option value="basic_quiz" {{ old('exam_mode', $exam->exam_mode ?? '') == 'basic_quiz' ? 'selected' : '' }}>Bài tập trắc nghiệm nhanh</option>
                                            <option value="standard_exam" {{ old('exam_mode', $exam->exam_mode ?? 'standard_exam') == 'standard_exam' ? 'selected' : '' }}>Đề kiểm tra thông thường</option>
                                            <option value="language_exam" {{ old('exam_mode', $exam->exam_mode ?? '') == 'language_exam' ? 'selected' : '' }}>Đề thi ngôn ngữ</option>
                                            <option value="advanced_custom" {{ old('exam_mode', $exam->exam_mode ?? '') == 'advanced_custom' ? 'selected' : '' }}>Đề tùy chỉnh nâng cao</option>
                                        </select>
                                    </div>
                                    <div class="qb-field">
                                        <label class="qb-label">Cách dựng cấu trúc</label>
                                        <select name="structure_mode" id="structure_mode" class="qb-select">
                                            <option value="template" {{ old('structure_mode', $exam->structure_mode ?? 'template') == 'template' ? 'selected' : '' }}>Dùng cấu trúc gợi ý</option>
                                            <option value="manual" {{ old('structure_mode', $exam->structure_mode ?? '') == 'manual' ? 'selected' : '' }}>Tự cấu hình thủ công</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="languageConfigBlock" style="display:none">
                                    <div class="qb-row-3" id="jftTimingOptions">
                                        <div class="qb-field">
                                            <label class="qb-label">Ngôn ngữ thi</label>
                                            <select name="language_code" id="language_code" class="qb-select">
                                                <option value="">-- Chọn ngôn ngữ --</option>
                                                <option value="en" {{ old('language_code', $exam->language_code ?? '') == 'en' ? 'selected' : '' }}>Tiếng Anh</option>
                                                <option value="ko" {{ old('language_code', $exam->language_code ?? '') == 'ko' ? 'selected' : '' }}>Tiếng Hàn</option>
                                                <option value="ja" {{ old('language_code', $exam->language_code ?? '') == 'ja' ? 'selected' : '' }}>Tiếng Nhật</option>
                                                <option value="zh" {{ old('language_code', $exam->language_code ?? '') == 'zh' ? 'selected' : '' }}>Tiếng Trung</option>
                                            </select>
                                        </div>
                                        <div class="qb-field">
                                            <label class="qb-label">Khung đề</label>
                                            <select name="framework_code" id="framework_code" class="qb-select"></select>
                                        </div>
                                        <div class="qb-field">
                                            <label class="qb-label">Cấp độ / profile đề</label>
                                            <select name="level_code" id="level_code" class="qb-select"></select>
                                        </div>
                                        <div class="qb-field" id="jftTimingField" hidden>
                                            <label class="qb-label" for="jft_timing_mode">Cách tính thời gian</label>
                                            <select name="jft_timing_mode" id="jft_timing_mode" class="qb-select" onchange="updateJftTimingMode()">
                                                <option value="sections">Thời gian từng phần</option>
                                                <option value="whole_exam" @selected(old('jft_timing_mode', $jftTimingMode ?? 'sections') === 'whole_exam')>Một thời gian cho toàn đề</option>
                                            </select>
                                            <div id="jftSharedDurationContainer" style="margin-top:10px" hidden></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="qb-section-wrap">
                                    <div class="qb-section-toolbar">
                                        <div class="qb-section-toolbar-text">
                                            <strong>Khung phần thi</strong>
                                        </div>
                                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                                            <button type="button" class="qb-btn" onclick="loadSuggestedSections()">
                                                <i class="fa fa-magic"></i> Nạp cấu trúc gợi ý
                                            </button>
                                            <button type="button" class="qb-btn" onclick="addSectionRow()">
                                                <i class="fa fa-plus"></i> Thêm phần thi
                                            </button>
                                        </div>
                                    </div>
                                    <div id="sectionList" class="qb-section-list"></div>
                                </div>
                            </div>
                        </div>

                        <div class="qb-card qb-card-collapsible" id="scoreCard">
                            <div class="qb-card-header" onclick="toggleCard('scoreCard')">
                                <div class="qb-card-icon green"><i class="fa fa-calculator"></i></div>
                                <div class="qb-card-header-text">
                                    <h4>Cấu trúc điểm & số câu</h4>
                                    <p>Thiết lập phân bổ điểm theo từng phần</p>
                                </div>
                                <i class="fa fa-chevron-down qb-card-toggle"></i>
                            </div>
                            <div class="qb-card-body">
                                <div class="qb-row" style="align-items:end">
                                    <div class="qb-field">
                                        <label class="qb-label">Tổng điểm đề thi</label>
                                        <input type="number" step="0.5" name="total_score" id="total_score" class="qb-input" value="{{ old('total_score', $exam->total_score ?? 10) }}" min="0">
                                    </div>
                                </div>
                                <div style="margin-top:14px">
                                    <label class="qb-label" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                                        <span><i class="fa fa-table"></i> Cấu trúc điểm & Số câu các phần thi</span>
                                        <span style="font-size:12px;color:#64748b;font-weight:normal">Được tự động tổng hợp từ từng phần thi</span>
                                    </label>
                                    <div id="section_score_breakdown_container"></div>
                                </div>
                                <div class="qb-score-grid" style="margin-top:14px">
                                    <div id="mc_config_box" class="qb-score-box mc">
                                        <h5><i class="fa fa-list-ul"></i> Phân bổ trắc nghiệm</h5>
                                        <div class="qb-field">
                                            <label class="qb-label">Số câu TN</label>
                                            <input type="number" name="mc_count" id="mc_count" class="qb-input" value="{{ old('mc_count', $exam->mc_count ?? 10) }}" min="0">
                                        </div>
                                        <div class="qb-field">
                                            <label class="qb-label">Tổng điểm TN</label>
                                            <input type="number" step="0.5" name="multiple_choice_score" id="multiple_choice_score" class="qb-input" value="{{ old('multiple_choice_score', $exam->multiple_choice_score ?? 10) }}" min="0">
                                        </div>
                                        <div class="qb-derived-note">Khi bạn cấu hình phần thi, số câu và quỹ điểm ở đây sẽ được đồng bộ tự động từ từng phần thi.</div>
                                    </div>
                                    <div id="essay_config_box" class="qb-score-box essay">
                                        <h5><i class="fa fa-pencil-square-o"></i> Phân bổ tự luận</h5>
                                        <div class="qb-field">
                                            <label class="qb-label">Số câu TL</label>
                                            <input type="number" name="essay_count" id="essay_count" class="qb-input" value="{{ old('essay_count', $exam->essay_count ?? 0) }}" min="0">
                                        </div>
                                        <div class="qb-field">
                                            <label class="qb-label">Tổng điểm TL</label>
                                            <input type="number" step="0.5" name="essay_score" id="essay_score" class="qb-input" value="{{ old('essay_score', $exam->essay_score ?? 0) }}" min="0">
                                        </div>
                                        <div class="qb-derived-note">Nếu đề chỉ có phần trắc nghiệm hoặc chỉ có phần tự luận, hệ thống sẽ tự quy toàn bộ điểm về bucket tương ứng.</div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $defaultMcCount = (int) old('mc_count', $exam->mc_count ?? 10);
                                $defaultMcScore = (float) old('multiple_choice_score', $exam->multiple_choice_score ?? 10);
                                $calcCorrectPts = $defaultMcCount > 0 ? round($defaultMcScore / $defaultMcCount, 2) : 1;
                                $initialCorrectPoints = old('correct_points', $currentConfig['correct_points'] ?? $calcCorrectPts);
                            @endphp
                            <input type="hidden" name="correct_points" id="correct_points" value="{{ $initialCorrectPoints }}" data-user-touched="{{ old('correct_points') !== null || !empty($currentConfig['correct_points']) ? '1' : '0' }}">
                            <input type="hidden" name="wrong_points" id="wrong_points" value="{{ old('wrong_points', $currentConfig['wrong_points'] ?? 0) }}">
                        </div>

                        <div class="qb-tab-nav-row">
                            <button type="button" class="qb-btn" onclick="switchTab('tab-basic')">
                                <i class="fa fa-arrow-left"></i> Thông tin cơ bản
                            </button>
                            <button type="button" class="qb-btn" onclick="switchTab('tab-settings')">
                                Tiếp: Thiết lập thi <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="qb-tab-panel" id="tab-settings">
                        <div class="qb-section-header-divider"><i class="fa fa-clock-o"></i> Thời gian & giới hạn</div>
                            <div class="qb-row-3">
                            <div class="qb-field" id="defaultDurationContainer">
                                <div id="jftDurationSummaryField" hidden>
                                    <label class="qb-label" for="jftDurationSummary">Thời gian làm bài (phút)</label>
                                    <input type="number" id="jftDurationSummary" class="qb-input" readonly>
                                    <div class="qb-hint">Được cập nhật từ cấu trúc đề.</div>
                                </div>
                                <div id="examDurationField">
                                    <label class="qb-label" for="duration_minutes">Thời gian làm bài (phút)</label>
                                    <input type="number" name="duration_minutes" id="duration_minutes" class="qb-input" value="{{ old('duration_minutes', $exam->duration_minutes ?? 60) }}" min="1">
                                </div>
                            </div>
                            <div class="qb-field">
                                <label class="qb-label">Số lượt tối đa</label>
                                <input type="number" name="max_attempts" id="max_attempts" class="qb-input" value="{{ old('max_attempts', $exam->max_attempts ?? 1) }}" min="1">
                                <div class="qb-hint" id="max_attempts_hint">Áp dụng cho đề giới hạn số lần làm.</div>
                            </div>
                            <div class="qb-field">
                                <label class="qb-label">Điểm cần đạt của toàn đề</label>
                                <input type="number" name="pass_points" id="pass_points" class="qb-input" value="{{ old('pass_points', $exam->pass_points ?? 5) }}" min="0" step="0.01" data-user-touched="{{ old('pass_points') !== null || (isset($exam) && $exam->pass_points !== null) ? '1' : '0' }}">
                                <input type="hidden" name="pass_score" id="pass_score" value="{{ old('pass_score', $exam->pass_score ?? 50) }}">
                                <div class="qb-hint" id="passThresholdPreview">Hệ thống sẽ tự suy ra tỷ lệ % từ tổng điểm đề thi hiện tại.</div>
                                <div class="qb-derived-note" id="sectionThresholdPreview" style="display:none"></div>
                            </div>
                            <div class="qb-field">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                                    <label class="qb-label" style="margin-bottom:0">Tỷ lệ điểm đủ vượt qua (%)</label>
                                    <span id="pass_score_display" style="font-weight:700;color:#2563eb;font-size:14px">{{ old('pass_score', $exam->pass_score ?? 50) }}%</span>
                                </div>
                                <input type="range" id="pass_score_slider" min="0" max="100" step="1" value="{{ old('pass_score', $exam->pass_score ?? 50) }}" style="width:100%;height:6px;border-radius:4px;accent-color:#2563eb;cursor:pointer;margin-bottom:4px">
                                <div class="qb-hint">Kéo thanh trượt để điều chỉnh tỷ lệ % điểm tối thiểu để vượt qua bài thi.</div>
                            </div>
                        </div>
                        <div class="qb-derived-note qb-jlpt-rules-card" id="jlptPassRulesPreview" style="display:none"></div>

                        <div class="qb-section-header-divider"><i class="fa fa-folder-open-o"></i> Đợt thi</div>
                        <div class="qb-field">
                            <label class="qb-label">Đợt thi (Danh mục)</label>
                            <select name="category_id" id="category_id" class="qb-select" onchange="onCategoryChange(this)">
                                <option value="" data-count="">-- Chọn đợt thi --</option>
                                @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    data-count="{{ $category->exam_count ?? 0 }}"
                                    {{ old('category_id', $exam->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->ten }} ({{ $category->exam_count ?? 0 }} đề thi)
                                </option>
                                @endforeach
                            </select>
                            <div id="cat_info_panel" class="qb-cat-info none" style="display:none">
                                <i class="fa fa-folder-open-o"></i>
                                <span id="cat_info_text">Chưa chọn đợt thi</span>
                            </div>
                            <div class="qb-inline-action">
                                <span class="qb-inline-action-text">Không thấy đợt phù hợp? Tạo nhanh ngay tại đây để gom đủ 5 level vào cùng một round.</span>
                                <button type="button" class="qb-link-btn" id="openQuickCategoryModalBtn">
                                    <i class="fa fa-plus"></i> Tạo đợt thi
                                </button>
                            </div>
                            <div class="qb-hint">Trang thi thử sẽ ưu tiên dùng đợt này để gom đề thành từng round JLPT.</div>
                        </div>
                        <div class="qb-row">
                            <div class="qb-field">
                                <label class="qb-label">Thời gian công bố đề</label>
                                <input type="datetime-local" name="start_time" id="start_time" class="qb-input" value="{{ old('start_time', isset($exam->start_time) ? date('Y-m-d\TH:i', strtotime($exam->start_time)) : '') }}">
                                <div class="qb-hint">Thời điểm học viên bắt đầu nhìn thấy và vào được đề.</div>
                            </div>
                            <div class="qb-field">
                                <label class="qb-label">Thời gian kết thúc công bố</label>
                                <input type="datetime-local" name="end_time" id="end_time" class="qb-input" value="{{ old('end_time', isset($exam->end_time) ? date('Y-m-d\TH:i', strtotime($exam->end_time)) : '') }}">
                                <div class="qb-hint">Có thể để trống nếu muốn đợt thi mở không giới hạn.</div>
                            </div>
                        </div>
                        <div class="qb-score-alert" id="dateValidationMsg">
                            <i class="fa fa-exclamation-triangle"></i>
                            <span>Thời gian kết thúc công bố phải sau thời gian công bố đề.</span>
                        </div>

                        <div class="qb-section-header-divider"><i class="fa fa-shield"></i> Bảo mật & phát hành</div>
                        <div class="qb-row-3">
                            <div class="qb-field">
                                <label class="qb-label">Trộn câu hỏi (True / False)</label>
                                @php
                                    $selectedShuffleQuestions = old(
                                        'shuffle_questions',
                                        is_array($currentConfig) && array_key_exists('shuffle_questions', $currentConfig)
                                            ? (int) !empty($currentConfig['shuffle_questions'])
                                            : (isset($exam->shuffle_questions) ? (int) $exam->shuffle_questions : 1)
                                    );
                                @endphp
                                <select name="shuffle_questions" id="shuffle_questions" class="qb-select">
                                    <option value="1" {{ (string) $selectedShuffleQuestions === '1' ? 'selected' : '' }}>Có (True - Đảo ngẫu nhiên câu hỏi)</option>
                                    <option value="0" {{ (string) $selectedShuffleQuestions === '0' ? 'selected' : '' }}>Không (False - Cố định thứ tự đề)</option>
                                </select>
                                <div class="qb-hint">Đảo vị trí câu hỏi mỗi lượt thi</div>
                            </div>
                            <div class="qb-field">
                                <label class="qb-label">Công bố điểm thi</label>
                                <select name="publish_grade" id="publish_grade" class="qb-select" data-has-old-value="{{ old('publish_grade') !== null || isset($exam) ? '1' : '0' }}">
                                    <option value="1" {{ old('publish_grade', isset($exam) ? (string)$exam->publish_grade : '1') == '1' ? 'selected' : '' }}>Hiển thị ngay sau khi nộp</option>
                                    <option value="0" {{ old('publish_grade', isset($exam) ? (string)$exam->publish_grade : '') == '0' ? 'selected' : '' }}>Chờ giáo viên công bố</option>
                                </select>
                            </div>
                            <div class="qb-field">
                                <label class="qb-label">Trạng thái khởi tạo</label>
                                <select name="status" class="qb-select">
                                    <option value="draft" {{ old('status', $exam->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                    <option value="published" {{ old('status', $exam->status ?? '') == 'published' ? 'selected' : '' }}>Phát hành</option>
                                </select>
                            </div>
                        </div>

                        <div class="qb-row">
                            <div class="qb-field">
                                <label class="qb-label">Mật khẩu truy cập</label>
                                <div class="qb-pw-wrap">
                                    <input type="password" name="password" id="exam_password_input" class="qb-input" value="{{ old('password', $exam->password ?? '') }}" placeholder="Để trống nếu không yêu cầu" style="padding-right: 42px;">
                                    <i class="fa fa-eye qb-pw-toggle" id="toggle_pass" onclick="togglePassVisibility()"></i>
                                </div>
                                <div class="qb-hint">Học viên phải nhập mật khẩu trước khi vào thi</div>
                            </div>
                            <div class="qb-field">
                                <label class="qb-label"><i class="fa fa-circle" style="color:#16a34a;font-size:9px;vertical-align:middle"></i> Phân bổ Dễ / TB / Khó (%)</label>
                                <div class="qb-row-3">
                                    <input type="number" name="pct_easy" id="pct_easy" class="qb-input" value="{{ old('pct_easy', $exam->pct_easy ?? 0) }}" min="0" max="100" placeholder="Dễ">
                                    <input type="number" name="pct_medium" id="pct_medium" class="qb-input" value="{{ old('pct_medium', $exam->pct_medium ?? 0) }}" min="0" max="100" placeholder="TB">
                                    <input type="number" name="pct_hard" id="pct_hard" class="qb-input" value="{{ old('pct_hard', $exam->pct_hard ?? 0) }}" min="0" max="100" placeholder="Khó">
                                </div>
                                <div class="qb-score-alert" id="pctValidationMsg">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    <span>Tổng tỷ lệ độ khó nên bằng 100%.</span>
                                </div>
                            </div>
                        </div>

                        <div class="qb-score-alert" id="scoreValidationMsg">
                            <i class="fa fa-exclamation-triangle"></i>
                            <span>Tổng điểm TN + TL phải bằng tổng điểm bài thi.</span>
                        </div>

                        <div class="qb-review-panel">
                            <div class="qb-review-panel-head">
                                <div>
                                    <div class="qb-review-panel-title">
                                        <i class="fa fa-compass" style="color:var(--c-primary)"></i>
                                        Tổng quan cấu hình hiện tại
                                    </div>
                                    <div class="qb-review-panel-subtitle">Kiểm tra nhanh chế độ, ngôn ngữ, khung đề và tóm tắt các phần thi trước khi chuyển sang bước thêm câu hỏi.</div>
                                </div>
                                <span class="qb-review-panel-state">
                                    <i class="fa fa-check-circle"></i>
                                    Sẵn sàng rà soát
                                </span>
                            </div>

                            <div class="qb-review-alerts">
                                <div class="qb-field-lock-note" id="examTypeLockNote">
                                    <i class="fa fa-lock"></i>
                                    <span>Dạng đề được xác định tự động từ cấu trúc chuẩn ngôn ngữ.</span>
                                </div>
                                <div id="random-mode-hint" class="qb-inline-note" style="display:{{ old('question_generation_mode', 'fixed') === 'random_per_student' ? 'flex' : 'none' }}">
                                    <i class="fa fa-random" style="margin-top:1px;flex-shrink:0"></i>
                                    <span>Ở chế độ ngẫu nhiên, bạn sẽ cấu hình <strong>Nguồn câu hỏi ngẫu nhiên</strong> cho từng phần thi tại trang chi tiết đề thi.</span>
                                </div>
                            </div>

                            <div class="qb-review-grid">
                                <div class="qb-review-main">
                                    <div id="modeHelper" class="qb-mode-note"></div>
                                    <div class="qb-context-band" id="authoringContextBand"></div>
                                </div>
                                <div class="qb-review-side">
                                    <div id="languageModeNote" class="qb-language-note">
                                        <strong>Khung 4 ngôn ngữ</strong><br>
                                        Anh dùng `TOEIC-like`, Nhật dùng `JLPT-like`, Hàn dùng `TOPIK-like`, Trung dùng `HSK-like`.
                                    </div>
                                    <div class="qb-review-summary">
                                        <div class="qb-review-summary-title">
                                            <i class="fa fa-bar-chart"></i>
                                            Tóm tắt cấu trúc hiện tại
                                        </div>
                                        <div class="qb-inline-badges" id="structureSummaryBadges"></div>
                                        <div id="sectionEmptyState" class="qb-section-empty" style="display:none">Chưa có phần thi nào.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="qb-actions qb-review-actions">
                            <div style="display:flex;align-items:center;gap:10px">
                                <button type="button" class="qb-btn" onclick="switchTab('tab-structure')">
                                    <i class="fa fa-arrow-left"></i> Cấu trúc đề
                                </button>
                                <a href="/admincp/center/thi" class="qb-btn"><i class="fa fa-times"></i> Hủy bỏ</a>
                            </div>
                            <div class="qb-actions-right">
                                <button type="button" id="publishNowBtn" class="qb-btn" style="background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff;border-color:transparent;margin-right:8px" onclick="publishNow()">
                                    <i class="fa fa-globe"></i> Công khai &amp; Phát hành
                                </button>
                                <button type="submit" id="submitBtn" class="qb-btn qb-btn-success">
                                    <i class="fa fa-arrow-right"></i> Lưu &amp; Thêm câu hỏi
                                </button>
                            </div>
                        </div>
                        <div class="qb-step-lock-note" id="questionCountLockNote">
                            <i class="fa fa-lock"></i>
                            <span>Bước tiếp theo chỉ cho phép lưu hoàn tất và tạo suất thi khi đề có đúng <strong id="questionCountLockValue">0</strong> câu hỏi theo cấu hình hiện tại.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="qb-sidebar">
                <div class="qb-summary">
                    <div class="qb-summary-header">
                        <h5><i class="fa fa-dashboard"></i> Tóm tắt đề thi</h5>
                        <span>Tự cập nhật theo cấu hình hiện tại</span>
                    </div>
                    <div class="qb-summary-grid">
                        <div class="qb-summary-item">
                            <div class="qb-summary-icon s-blue"><i class="fa fa-list-ol"></i></div>
                            <div class="qb-summary-value" id="sumQuestions">10</div>
                            <div class="qb-summary-label">Số câu hỏi</div>
                        </div>
                        <div class="qb-summary-item">
                            <div class="qb-summary-icon s-green"><i class="fa fa-star"></i></div>
                            <div class="qb-summary-value" id="sumScore">10</div>
                            <div class="qb-summary-label">Tổng điểm</div>
                        </div>
                        <div class="qb-summary-item">
                            <div class="qb-summary-icon s-amber"><i class="fa fa-clock-o"></i></div>
                            <div class="qb-summary-value" id="sumDuration">60</div>
                            <div class="qb-summary-label">Phút / lượt</div>
                        </div>
                        <div class="qb-summary-item">
                            <div class="qb-summary-icon s-purple"><i class="fa fa-refresh"></i></div>
                            <div class="qb-summary-value" id="sumAttempts">1</div>
                            <div class="qb-summary-label">Số lượt thi</div>
                        </div>
                    </div>
                </div>
                <div class="qb-health">
                    <h5><i class="fa fa-shield"></i> Kiểm tra logic</h5>
                    <div class="qb-health-list">
                        <div class="qb-health-item" id="health_title">
                            <i class="fa fa-circle-o"></i>
                            <span>Tiêu đề đề thi chưa được nhập.</span>
                        </div>
                        <div class="qb-health-item" id="health_language">
                            <i class="fa fa-circle-o"></i>
                            <span>Chọn ngôn ngữ và framework khi dùng đề thi ngôn ngữ.</span>
                        </div>
                        <div class="qb-health-item" id="health_sections">
                            <i class="fa fa-circle-o"></i>
                            <span>Cần ít nhất một phần thi để khung đề rõ ràng trước khi thêm câu hỏi.</span>
                        </div>
                        <div class="qb-health-item" id="health_scores">
                            <i class="fa fa-circle-o"></i>
                            <span>Quỹ điểm cần cân bằng với tổng điểm bài thi.</span>
                        </div>
                        <div class="qb-health-item" id="health_schedule">
                            <i class="fa fa-circle-o"></i>
                            <span>Kiểm tra lại khoảng thời gian mở/đóng đề thi.</span>
                        </div>
                    </div>
                    <div class="qb-sidebar-note">Màn này chỉ nên chốt cấu trúc, quỹ điểm và lịch thi. Phần thêm câu hỏi sẽ làm ở bước tiếp theo để thao tác đỡ rối hơn.</div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="qb-modal-overlay" id="quickCategoryModal" aria-hidden="true">
    <div class="qb-modal" role="dialog" aria-modal="true" aria-labelledby="quickCategoryModalTitle">
        <div class="qb-modal-header">
            <div>
                <h4 id="quickCategoryModalTitle"><i class="fa fa-folder-open-o" style="color:#2563eb"></i> Tạo đợt thi mới</h4>
                <p>Tạo nhanh một đợt thi mới trong thư mục lớn <strong>Đợt thi</strong>. Sau khi tạo xong, hệ thống sẽ tự chọn đợt này cho đề hiện tại.</p>
            </div>
            <button type="button" class="qb-modal-close" id="closeQuickCategoryModalBtn" aria-label="Đóng">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="qb-modal-body">
            <div class="qb-row">
                <div class="qb-field">
                    <label class="qb-label">Thư mục lớn</label>
                    <input type="text" class="qb-input" value="Đợt thi" readonly style="background:#f8fafc">
                    <div class="qb-hint">Mọi đợt tạo ở đây sẽ được đặt làm danh mục con của thư mục lớn này.</div>
                </div>
                <div class="qb-field">
                    <label class="qb-label">Tên đợt thi <span class="qb-required">*</span></label>
                    <input type="text" id="quickCategoryName" class="qb-input" placeholder="VD: Đợt 2 20/6">
                    <div class="qb-hint">Bạn có thể đặt tên tự do, ví dụ `Đợt 2 20/6`, `Đợt hè 2026`, `Round Special`...</div>
                </div>
            </div>
            <fieldset class="qb-quick-sites" id="quickCategorySites">
                <legend class="qb-label">Nơi phát hành <span class="qb-required">*</span></legend>
                <div class="qb-quick-sites-options">
                    @foreach ($publicationSiteOptions as $siteCode => $siteLabel)
                        <label class="qb-quick-site">
                            <input type="checkbox" name="quick_publication_sites[]" value="{{ $siteCode }}">
                            <span>{{ $siteLabel }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="qb-hint">Chọn một hoặc cả hai site. Tất cả đề thuộc đợt sẽ dùng lựa chọn này.</p>
                <div id="quickCategorySitesError" class="qb-quick-sites-error" role="alert" hidden>Chọn ít nhất một nơi phát hành.</div>
            </fieldset>
            <div class="qb-field" style="margin-bottom:0">
                <label class="qb-label">Mô tả ngắn</label>
                <textarea id="quickCategoryDescription" class="qb-textarea" style="min-height:88px" placeholder="Ghi chú thêm nếu cần (không bắt buộc)"></textarea>
            </div>
            <div class="qb-modal-status" id="quickCategoryStatus"></div>
            <div class="qb-modal-actions">
                <button type="button" class="qb-btn" id="cancelQuickCategoryBtn">Hủy</button>
                <button type="button" class="qb-btn qb-btn-success" id="submitQuickCategoryBtn">
                    <i class="fa fa-check"></i> Tạo và chọn
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tabId) {
    document.querySelectorAll('.qb-tab-panel').forEach(function(p) { p.classList.remove('active'); });
    document.querySelectorAll('.qb-tab').forEach(function(t) { t.classList.remove('active'); });
    const panel = document.getElementById(tabId);

    if (panel) panel.classList.add('active');

    const tab = document.querySelector('.qb-tab[data-tab="' + tabId + '"]');

    if (tab) tab.classList.add('active');

    if (window.setThreeStepWizard) {
        window.setThreeStepWizard(1);
    }
    window.currentExamCreateTab = tabId;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

window.__examWizardDirty = window.__examWizardDirty || false;

document.addEventListener('change', function(e){
    if(document.getElementById('tab-structure') && document.getElementById('tab-structure').contains(e.target)){
        window.__examWizardDirty = true;
    }
});


document.addEventListener('input', function(e){
    if(document.getElementById('tab-structure') && document.getElementById('tab-structure').contains(e.target)){
        window.__examWizardDirty = true;
    }
});
document.addEventListener('keyup', function(e){
    if(document.getElementById('tab-structure') && document.getElementById('tab-structure').contains(e.target)){
        window.__examWizardDirty = true;
    }
});
document.addEventListener('paste', function(e){
    if(document.getElementById('tab-structure') && document.getElementById('tab-structure').contains(e.target)){
        window.__examWizardDirty = true;
    }
});

try{
    let structNode = document.getElementById('tab-structure');

    if(structNode && window.MutationObserver){
        let mo = new MutationObserver(function(mutations){
            if(mutations && mutations.length) window.__examWizardDirty = true;
        });
        mo.observe(structNode, { childList: true, subtree: true, attributes: false });
    }
}catch(err){}


document.getElementById('examCreateForm')?.addEventListener('submit', function(){ window.__examWizardDirty = false; });
function toggleCard(cardId) {
    const card = document.getElementById(cardId);

    if (card) card.classList.toggle('collapsed');
}
function onCategoryChange(sel) {
    const panel = document.getElementById('cat_info_panel');
    const text  = document.getElementById('cat_info_text');

    if (!panel || !text) return;

    const opt = sel.options[sel.selectedIndex];
    const count = opt.dataset.count;

    if (!opt.value || count === '') {
        panel.style.display = 'none';
        panel.classList.add('none');
        return;
    }

    panel.style.display = 'flex';
    panel.classList.remove('none');

    const c = parseInt(count, 10) || 0;

    text.innerHTML = 'Đợt thi <strong>"' + opt.text.replace(/ \(\d+ đề thi\)$/, '') + '"</strong> đang có '
        + '<span class="qb-cat-badge"><i class="fa fa-file-text-o"></i> ' + c + ' đề thi</span> được gán.';
}

function setGenMode(mode) {
    const fixedLabel  = document.getElementById('gen-mode-fixed-label');
    const randomLabel = document.getElementById('gen-mode-random-label');
    const fixedInput  = document.getElementById('gen_mode_fixed');
    const randomInput = document.getElementById('gen_mode_random');
    const hint        = document.getElementById('random-mode-hint');

    if (!fixedLabel || !randomLabel) return;

    if (mode === 'random_per_student') {
        fixedLabel.classList.remove('is-active');
        randomLabel.classList.add('is-active');

        if (fixedInput)  fixedInput.checked  = false;

        if (randomInput) randomInput.checked = true;

        if (hint) hint.style.display = 'flex';
    } else {
        randomLabel.classList.remove('is-active');
        fixedLabel.classList.add('is-active');

        if (fixedInput)  fixedInput.checked  = true;

        if (randomInput) randomInput.checked = false;

        if (hint) hint.style.display = 'none';
    }
}

function togglePassVisibility() {
    const input = document.getElementById('exam_password_input');
    const icon = document.getElementById('toggle_pass');

    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const $ = (id) => document.getElementById(id);
    const quickCategoryRoute = @json(route('ad.center.category.quick_create'));
    const FRAMEWORKS = {
        basic_quiz: [
            { value: 'basic_quiz', label: 'Bài tập trắc nghiệm cơ bản' },
            { value: 'practice_set', label: 'Bộ luyện tập' },
            { value: 'custom', label: 'Tùy chỉnh' }
        ],
        standard_exam: [
            { value: 'standard_exam', label: 'Đề kiểm tra chuẩn' },
            { value: 'internal_standard', label: 'Khung nội bộ' },
            { value: 'custom', label: 'Tùy chỉnh' }
        ],
        advanced_custom: [
            { value: 'advanced_custom', label: 'Tùy chỉnh nâng cao' },
            { value: 'internal_standard', label: 'Khung nội bộ' },
            { value: 'custom', label: 'Tùy chỉnh hoàn toàn' }
        ],
        language_exam: {
            en: [
                { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Anh' },
                { value: 'toeic_like', label: 'TOEIC-like' },
                { value: 'custom', label: 'Tùy chỉnh' }
            ],
            ja: [
                { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Nhật' },
                { value: 'jlpt_like', label: 'JLPT-like' },
                { value: 'jft_like', label: 'JFT-like' },
                { value: 'custom', label: 'Tùy chỉnh' }
            ],
            ko: [
                { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Hàn' },
                { value: 'topik_like', label: 'TOPIK-like' },
                { value: 'custom', label: 'Tùy chỉnh' }
            ],
            zh: [
                { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Trung' },
                { value: 'hsk_like', label: 'HSK-like' },
                { value: 'custom', label: 'Tùy chỉnh' }
            ]
        }
    };

    const LEVELS = {
        default: [
            { value: 'foundation', label: 'Foundation' },
            { value: 'intermediate', label: 'Intermediate' },
            { value: 'advanced', label: 'Advanced' }
        ],
        en: [
            { value: 'starter', label: 'Starter' },
            { value: 'elementary', label: 'Elementary' },
            { value: 'intermediate', label: 'Intermediate' },
            { value: 'upper_intermediate', label: 'Upper Intermediate' },
            { value: 'advanced', label: 'Advanced' }
        ],
        ja: [
            { value: 'n5', label: 'JLPT N5' },
            { value: 'n4', label: 'JLPT N4' },
            { value: 'n3', label: 'JLPT N3' },
            { value: 'n2', label: 'JLPT N2' },
            { value: 'n1', label: 'JLPT N1' },
            { value: 'jft', label: 'JFT-Basic' }
        ],
        ko: [
            { value: 'topik1', label: 'TOPIK I' },
            { value: 'topik2', label: 'TOPIK II' },
            { value: 'beginner', label: 'Beginner' },
            { value: 'intermediate', label: 'Intermediate' },
            { value: 'advanced', label: 'Advanced' }
        ],
        zh: [
            { value: 'hsk1', label: 'HSK 1' },
            { value: 'hsk2', label: 'HSK 2' },
            { value: 'hsk3', label: 'HSK 3' },
            { value: 'hsk4', label: 'HSK 4' },
            { value: 'hsk5', label: 'HSK 5' },
            { value: 'hsk6', label: 'HSK 6' }
        ]
    };

    const MODE_HELPERS = {
        basic_quiz: '<strong>Bài tập trắc nghiệm nhanh</strong><br>Phù hợp cho bài luyện tập, kiểm tra miệng hoặc bộ câu hỏi trắc nghiệm đơn giản. Hệ thống ưu tiên một phần thi tổng hợp và chỉ dùng các loại câu hỏi chấm tự động.',
        standard_exam: '<strong>Đề kiểm tra thông thường</strong><br>Dành cho các bài kiểm tra nội bộ, có thể gồm phần trắc nghiệm, tự luận hoặc đề hỗn hợp. Bạn vẫn có thể chia thành nhiều phần thi để quản lý cấu trúc rõ ràng hơn.',
        language_exam: '<strong>Đề thi ngôn ngữ</strong><br>Dùng khi cần xây dựng đề cho Anh, Hàn, Nhật, Trung theo kỹ năng. Nên tạo các phần thi Nghe, Đọc, Viết... hoặc các phần chuẩn như TOEIC/JLPT/HSK/TOPIK.',
        advanced_custom: '<strong>Đề tùy chỉnh nâng cao</strong><br>Cho phép bạn tự thiết kế toàn bộ phần thi, nhóm chấm điểm và quy tắc chọn câu hỏi. Phù hợp cho mô hình khảo thí đặc thù.'
    };

    const SUGGESTED_STRUCTURES = {
        basic_quiz: [
            { section_code: 'quiz_objective', section_name: 'Phần trắc nghiệm tổng hợp', skill_code: 'general', question_bucket: 'objective', question_count: 10, section_score: 10, duration_minutes: 20, question_types: ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: '' }
        ],
        standard_exam: {
            multiple_choice: [
                { section_code: 'objective_core', section_name: 'Phần trắc nghiệm', skill_code: 'general', question_bucket: 'objective', question_count: 20, section_score: 10, duration_minutes: 30, question_types: ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: '' }
            ],
            essay: [
                { section_code: 'manual_core', section_name: 'Phần tự luận', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 10, duration_minutes: 45, question_types: ['TL_NGAN', 'TL_DAI'], instructions: '' }
            ],
            mixed: [
                { section_code: 'objective_core', section_name: 'Phần trắc nghiệm', skill_code: 'general', question_bucket: 'objective', question_count: 15, section_score: 6, duration_minutes: 20, question_types: ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: '' },
                { section_code: 'manual_core', section_name: 'Phần tự luận', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 4, duration_minutes: 25, question_types: ['TL_NGAN', 'TL_DAI'], instructions: '' }
            ]
        },
        language_exam: {
            en: {
                internal_standard: [
                    { section_code: 'listening', section_name: 'Listening', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 3, duration_minutes: 15, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo câu hoặc hội thoại ngắn.' },
                    { section_code: 'reading', section_name: 'Reading', skill_code: 'reading', question_bucket: 'objective', question_count: 12, section_score: 4, duration_minutes: 20, question_types: ['CHON_MOT', 'DUNG_SAI', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu và ngữ pháp tiếng Anh.' },
                    { section_code: 'writing', section_name: 'Writing', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 3, duration_minutes: 25, question_types: ['TL_DAI', 'VIET_LAI_CAU'], instructions: 'Viết đoạn hoặc viết lại câu.' }
                ],
                toeic_like: [
                    { section_code: 'part1', section_name: 'Part 1 - Picture Description', skill_code: 'listening', question_bucket: 'objective', question_count: 6, section_score: 1.5, duration_minutes: 8, question_types: ['AUDIO_TRAC_NGHIEM'], instructions: 'Nghe - nhìn tranh và chọn đáp án đúng.' },
                    { section_code: 'part2', section_name: 'Part 2 - Question Response', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 2, duration_minutes: 10, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe câu hỏi/ngắn và chọn phản hồi phù hợp.' },
                    { section_code: 'part3_4', section_name: 'Part 3-4 - Conversations & Talks', skill_code: 'listening', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 12, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT', 'CHON_NHIEU'], instructions: 'Nghe hội thoại/bài nói ngắn.' },
                    { section_code: 'part5', section_name: 'Part 5 - Incomplete Sentences', skill_code: 'grammar', question_bucket: 'objective', question_count: 10, section_score: 2, duration_minutes: 12, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Ngữ pháp và từ vựng.' },
                    { section_code: 'part6_7', section_name: 'Part 6-7 - Reading', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2, duration_minutes: 18, question_types: ['CHON_MOT', 'CHON_NHIEU', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu đoạn ngắn và đoạn dài.' }
                ]
            },
            ja: {
                internal_standard: [
                    { section_code: 'vocabulary', section_name: 'Từ vựng & Kanji', skill_code: 'vocabulary', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Nhận diện Kanji, từ vựng và cách đọc.' },
                    { section_code: 'grammar', section_name: 'Ngữ pháp', skill_code: 'grammar', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'CHON_TU_DROP'], instructions: 'Trợ từ, cấu trúc câu, biến đổi câu.' },
                    { section_code: 'reading', section_name: 'Đọc hiểu', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu văn bản ngắn/trung bình.' },
                    { section_code: 'writing', section_name: 'Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 2.5, duration_minutes: 18, question_types: ['DICH_CAU', 'TL_DAI'], instructions: 'Dịch hoặc viết đoạn ngắn tiếng Nhật.' }
                ],
                jlpt_like: [
                    { section_code: 'moji_goi', section_name: 'Moji/Goi', skill_code: 'vocabulary', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Chữ Hán, từ vựng và cách đọc.' },
                    { section_code: 'bunpou', section_name: 'Bunpou', skill_code: 'grammar', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU'], instructions: 'Ngữ pháp, điền từ và sắp xếp thứ tự câu.' },
                    { section_code: 'dokkai', section_name: 'Dokkai', skill_code: 'reading', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu theo format JLPT-like.' },
                    { section_code: 'choukai', section_name: 'Choukai', skill_code: 'listening', question_bucket: 'objective', question_count: 8, section_score: 2.5, duration_minutes: 18, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu hội thoại ngắn.' }
                ]
            },
            ko: {
                internal_standard: [
                    { section_code: 'vocabulary_grammar', section_name: 'Từ vựng & Ngữ pháp', skill_code: 'grammar', question_bucket: 'objective', question_count: 12, section_score: 3, duration_minutes: 15, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Ngữ pháp, đuôi từ, từ vựng.' },
                    { section_code: 'reading', section_name: 'Đọc hiểu', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 3, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu đoạn ngắn và tình huống.' },
                    { section_code: 'listening', section_name: 'Nghe hiểu', skill_code: 'listening', question_bucket: 'objective', question_count: 8, section_score: 2, duration_minutes: 12, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe đoạn hội thoại ngắn.' },
                    { section_code: 'writing', section_name: 'Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 2, duration_minutes: 15, question_types: ['TL_NGAN', 'TL_DAI'], instructions: 'Viết câu hoặc đoạn ngắn bằng tiếng Hàn.' }
                ],
                topik_like: [
                    { section_code: 'topik_listening', section_name: 'TOPIK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 15, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format TOPIK-like.' },
                    { section_code: 'topik_writing', section_name: 'TOPIK - Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 3, duration_minutes: 20, question_types: ['TL_NGAN', 'TL_DAI'], instructions: 'Viết câu trả lời ngắn hoặc đoạn văn theo format TOPIK II.' },
                    { section_code: 'topik_reading', section_name: 'TOPIK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 15, question_types: ['CHON_MOT', 'NOI', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu và sắp xếp thứ tự câu theo format TOPIK-like.' }
                ]
            },
            zh: {
                internal_standard: [
                    { section_code: 'hanzi_pinyin', section_name: 'Pinyin / Hanzi', skill_code: 'vocabulary', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'NOI'], instructions: 'Nhận diện âm, chữ Hán và ghép tương ứng.' },
                    { section_code: 'listening', section_name: 'Nghe hiểu', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe câu/đoạn ngắn tiếng Trung.' },
                    { section_code: 'reading', section_name: 'Đọc hiểu', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 18, question_types: ['CHON_MOT', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu theo ngữ cảnh.' },
                    { section_code: 'writing', section_name: 'Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 2.5, duration_minutes: 18, question_types: ['DICH_CAU', 'TL_DAI'], instructions: 'Viết câu hoặc đoạn ngắn bằng tiếng Trung.' }
                ],
                hsk_like: [
                    { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 12, section_score: 3, duration_minutes: 15, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Phần nghe theo format HSK-like.' },
                    { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 12, section_score: 3, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Phần đọc theo format HSK-like.' },
                    { section_code: 'hsk_writing', section_name: 'HSK - Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 4, duration_minutes: 20, question_types: ['VIET_LAI_CAU', 'TL_NGAN', 'TL_DAI'], instructions: 'Viết câu hoặc đoạn ngắn theo format HSK bậc cao.' }
                ]
            }
        }
    };

    const typeSelect = $('exam_type');
    const totalInput = $('total_score');
    const mcBox = $('mc_config_box');
    const essayBox = $('essay_config_box');
    const mcCountInput = $('mc_count');
    const mcScoreInput = $('multiple_choice_score');
    const essayCountInput = $('essay_count');
    const essayScoreInput = $('essay_score');
    const passPointsInput = $('pass_points');
    const passScoreInput = $('pass_score');
    const validationMsg = $('scoreValidationMsg');
    const titleInput = $('title');
    const submitBtn = $('submitBtn');
    const examModeSelect = $('exam_mode');
    const structureModeSelect = $('structure_mode');
    const languageCodeSelect = $('language_code');
    const frameworkCodeSelect = $('framework_code');
    const levelCodeSelect = $('level_code');
    const sectionList = $('sectionList');
    const sectionsJsonInput = $('sections_json');
    const sectionEmptyState = $('sectionEmptyState');
    const modeHelper = $('modeHelper');
    const languageConfigBlock = $('languageConfigBlock');
    const structureSummaryBadges = $('structureSummaryBadges');
    const pctEasyInput = $('pct_easy');
    const pctMediumInput = $('pct_medium');
    const pctHardInput = $('pct_hard');
    const startTimeInput = $('start_time');
    const endTimeInput = $('end_time');
    const pctValidationMsg = $('pctValidationMsg');
    const dateValidationMsg = $('dateValidationMsg');
    const authoringContextBand = $('authoringContextBand');
    const formLogicAlert = $('formLogicAlert');
    const formLogicAlertText = $('formLogicAlertText');
    const languageModeNote = $('languageModeNote');
    const examKindSelect = $('exam_kind');
    const publishGradeSelect = $('publish_grade');
    const audienceModeSelect = $('audience_mode');
    const audienceModeHidden = $('audience_mode_hidden');
    const audienceModeHint = $('audience_mode_hint');
    const maxAttemptsInput = $('max_attempts');
    const maxAttemptsHint = $('max_attempts_hint');
    const quickCategoryModal = $('quickCategoryModal');
    const quickCategoryNameInput = $('quickCategoryName');
    const quickCategoryDescriptionInput = $('quickCategoryDescription');
    const quickCategoryStatus = $('quickCategoryStatus');
    const submitQuickCategoryBtn = $('submitQuickCategoryBtn');
    const openQuickCategoryModalBtn = $('openQuickCategoryModalBtn');
    const closeQuickCategoryModalBtn = $('closeQuickCategoryModalBtn');
    const cancelQuickCategoryBtn = $('cancelQuickCategoryBtn');
    const LANGUAGE_FRAMEWORK_LEVEL_RULES = {
        en: {
            toeic_like: ['starter', 'elementary', 'intermediate', 'upper_intermediate', 'advanced']
        },
        ja: {
            jlpt_like: ['n5', 'n4', 'n3', 'n2', 'n1'],
            jft_like: ['jft']
        },
        ko: {
            topik_like: ['topik1', 'topik2']
        },
        zh: {
            hsk_like: ['hsk1', 'hsk2', 'hsk3', 'hsk4', 'hsk5', 'hsk6']
        }
    };
    const JFT_FRAMEWORK_CODE = @json(KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE);
    const JFT_LEVEL_CODE = @json(KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE);
    const JFT_EXAM_LABEL = @json(KiemTraCuoiHocPhanConstants::JFT_EXAM_LABEL);
    const JFT_TOTAL_SCORE = @json(KiemTraCuoiHocPhanConstants::JFT_TOTAL_SCORE);
    const JFT_AUDIO_MAX_PLAYS = @json(KiemTraCuoiHocPhanConstants::JFT_DEFAULT_AUDIO_MAX_PLAYS);
    const JFT_SECTION_TEMPLATE = @json(KiemTraCuoiHocPhanConstants::JFT_SECTION_TEMPLATE);
    const JFT_PASS_RULES = @json(KiemTraCuoiHocPhanConstants::JFT_LEVEL_BANDS).slice().reverse().map(function (band) {
        return { label: 'Mức ' + band.label, score: JFT_TOTAL_SCORE, min: band.min_points };
    });
    const JLPT_PASS_POINTS = {
        jft: @json(KiemTraCuoiHocPhanConstants::JFT_PASS_POINTS),
        n1: 100,
        n2: 90,
        n3: 95,
        n4: 90,
        n5: 80
    };
    const JLPT_PASS_RULES = {
        n1: [
            { label: 'Kiến thức ngôn ngữ', score: 60, min: 19 },
            { label: 'Đọc hiểu', score: 60, min: 19 },
            { label: 'Nghe hiểu', score: 60, min: 19 }
        ],
        n2: [
            { label: 'Kiến thức ngôn ngữ', score: 60, min: 19 },
            { label: 'Đọc hiểu', score: 60, min: 19 },
            { label: 'Nghe hiểu', score: 60, min: 19 }
        ],
        n3: [
            { label: 'Kiến thức ngôn ngữ', score: 60, min: 19 },
            { label: 'Đọc hiểu', score: 60, min: 19 },
            { label: 'Nghe hiểu', score: 60, min: 19 }
        ],
        n4: [
            { label: 'Từ vựng, chữ Hán, ngữ pháp và đọc hiểu', score: 120, min: 38 },
            { label: 'Nghe hiểu', score: 60, min: 19 }
        ],
        n5: [
            { label: 'Từ vựng, chữ Hán, ngữ pháp và đọc hiểu', score: 120, min: 38 },
            { label: 'Nghe hiểu', score: 60, min: 19 }
        ]
    };

    let sectionState = [];

    function syncAudienceModeByExamKind() {
        if (!examKindSelect || !audienceModeSelect) {
            return;
        }

        const isMockTest = examKindSelect.value === 'mock_test';
        const guestOption = audienceModeSelect.querySelector('option[value="guest_allowed"]');

        if (guestOption) {
            guestOption.disabled = !isMockTest;
        }

        if (!isMockTest) {
            audienceModeSelect.value = 'student_only';
        }

        audienceModeSelect.disabled = !isMockTest;

        if (audienceModeHidden) {
            audienceModeHidden.value = audienceModeSelect.value || 'student_only';
            audienceModeHidden.disabled = isMockTest;
        }

        audienceModeSelect.style.backgroundColor = isMockTest ? '' : '#f1f5f9';
        audienceModeSelect.style.cursor = isMockTest ? '' : 'not-allowed';

        if (audienceModeHint) {
            audienceModeHint.textContent = isMockTest
                ? 'Thi thử - test kiến thức cho phép chọn khách vãng lai (gồm sinh viên) hoặc sinh viên đã đăng ký.'
                : 'Kiểm tra và Thực hành chỉ áp dụng cho sinh viên đã đăng ký.';
        }

        if (maxAttemptsInput) {
            if (isMockTest) {
                maxAttemptsInput.value = 0;
            } else if ((parseInt(maxAttemptsInput.value, 10) || 0) <= 0) {
                maxAttemptsInput.value = 1;
            }

            maxAttemptsInput.readOnly = isMockTest;
            maxAttemptsInput.style.backgroundColor = isMockTest ? '#f1f5f9' : '';
            maxAttemptsInput.style.cursor = isMockTest ? 'not-allowed' : '';
        }

        if (maxAttemptsHint) {
            maxAttemptsHint.textContent = isMockTest
                ? 'Thi thử - test kiến thức luôn không giới hạn lượt thi.'
                : 'Áp dụng cho đề giới hạn số lần làm.';
        }

        updateSummary();
    }

    function syncPublishGradeByExamKind() {
        if (!examKindSelect || !publishGradeSelect) {
            return;
        }

        const hasOldValue = publishGradeSelect.dataset.hasOldValue === '1';
        const userTouched = publishGradeSelect.dataset.userTouched === '1';

        if (hasOldValue || userTouched) {
            return;
        }

        if (examKindSelect.value === 'test') {
            publishGradeSelect.value = '1';
        }
    }

    function syncPracticeModeCards() {
        document.querySelectorAll('input[name="public_practice_mode"]').forEach(function (input) {
            const chip = input.closest('.qb-type-chip');

            if (chip) {
                chip.classList.toggle('is-active', input.checked);
            }
        });
    }

    function setQuickCategoryStatus(type, message) {
        if (!quickCategoryStatus) {
            return;
        }

        quickCategoryStatus.className = 'qb-modal-status';

        if (!message) {
            quickCategoryStatus.textContent = '';
            quickCategoryStatus.style.display = 'none';
            return;
        }

        quickCategoryStatus.classList.add(type);
        quickCategoryStatus.textContent = message;
    }

    function setQuickCategorySubmitting(isSubmitting) {
        document.querySelectorAll('#quickCategorySites input').forEach(input => { input.disabled = isSubmitting; });
        if (submitQuickCategoryBtn) {
            submitQuickCategoryBtn.disabled = isSubmitting;
            submitQuickCategoryBtn.innerHTML = isSubmitting
                ? '<i class="fa fa-spinner fa-spin"></i> Đang tạo...'
                : '<i class="fa fa-check"></i> Tạo và chọn';
        }

        if (quickCategoryNameInput) {
            quickCategoryNameInput.disabled = isSubmitting;
        }

        if (quickCategoryDescriptionInput) {
            quickCategoryDescriptionInput.disabled = isSubmitting;
        }
    }

    document.querySelectorAll('#quickCategorySites input').forEach(input => {
        input.addEventListener('change', function () {
            document.getElementById('quickCategorySites').classList.remove('has-error');
            document.getElementById('quickCategorySitesError').hidden = true;
        });
    });

    function buildQuickCategoryPayload() {
        const description = quickCategoryDescriptionInput ? quickCategoryDescriptionInput.value.trim() : '';
        const name = quickCategoryNameInput ? quickCategoryNameInput.value.trim() : '';

        if (!name) {
            throw new Error('Vui lòng nhập tên đợt thi.');
        }

        const sites = Array.from(document.querySelectorAll('#quickCategorySites input:checked')).map(input => input.value);

        if (!sites.length) {
            document.getElementById('quickCategorySites').classList.add('has-error');
            document.getElementById('quickCategorySitesError').hidden = false;
            throw new Error('Vui lòng chọn nơi phát hành: Kotora hoặc Edura.');
        }

        return {
            ten: name,
            mo_ta: description,
            loai: 'de_thi',
            publication_sites: sites
        };
    }

    function openQuickCategoryModal() {
        if (!quickCategoryModal) {
            return;
        }

        quickCategoryModal.classList.add('open');
        quickCategoryModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        setQuickCategoryStatus('', '');

        document.querySelectorAll('#quickCategorySites input').forEach(input => { input.checked = false; });
        document.getElementById('quickCategorySites').classList.remove('has-error');
        document.getElementById('quickCategorySitesError').hidden = true;

        if (quickCategoryNameInput) {
            quickCategoryNameInput.focus();
            quickCategoryNameInput.select();
        }
    }

    function closeQuickCategoryModal() {
        if (!quickCategoryModal) {
            return;
        }

        quickCategoryModal.classList.remove('open');
        quickCategoryModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        setQuickCategorySubmitting(false);
        setQuickCategoryStatus('', '');

        if (quickCategoryNameInput) {
            quickCategoryNameInput.value = '';
        }

        if (quickCategoryDescriptionInput) {
            quickCategoryDescriptionInput.value = '';
        }
    }

    function upsertExamCategoryOption(category) {
        const categorySelect = $('category_id');

        if (!categorySelect || !category || !category.id) {
            return;
        }

        const categoryId = String(category.id);
        let option = Array.from(categorySelect.options).find(function (item) {
            return item.value === categoryId;
        });

        const label = (category.ten || category.label || ('Danh mục #' + categoryId)) + ' (0 đề thi)';

        if (!option) {
            option = document.createElement('option');
            option.value = categoryId;
            categorySelect.appendChild(option);
        }

        option.textContent = label;
        option.dataset.count = '0';
        option.selected = true;
        categorySelect.value = categoryId;
        onCategoryChange(categorySelect);
    }

    async function submitQuickCategoryCreate() {
        const token = document.querySelector('#examCreateForm [name="_token"]')?.value || '';
        let payloadBody = null;

        try {
            payloadBody = buildQuickCategoryPayload();
        } catch (error) {
            setQuickCategoryStatus('error', error.message || 'Không thể tạo danh mục mới.');

            if (quickCategoryNameInput) {
                quickCategoryNameInput.focus();
            }

            return;
        }

        setQuickCategorySubmitting(true);
        setQuickCategoryStatus('info', 'Đang tạo danh mục mới...');

        try {
            const response = await fetch(quickCategoryRoute, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payloadBody)
            });

            const payload = await response.json().catch(function () {
                return null;
            });

            if (!response.ok || !payload || !payload.success || !payload.id) {
                const errorMessage = payload?.message
                    || payload?.error
                    || (payload?.errors ? Object.values(payload.errors).flat().join(' ') : '')
                    || 'Không thể tạo danh mục mới.';
                throw new Error(errorMessage);
            }

            upsertExamCategoryOption(payload);
            setQuickCategoryStatus('success', 'Đã tạo danh mục mới và chọn cho đề thi hiện tại.');

            window.setTimeout(function () {
                closeQuickCategoryModal();
                if (openQuickCategoryModalBtn) {
                    openQuickCategoryModalBtn.focus();
                }
            }, 500);
        } catch (error) {
            setQuickCategorySubmitting(false);
            setQuickCategoryStatus('error', error.message || 'Không thể tạo danh mục mới.');

            if (quickCategoryNameInput) {
                quickCategoryNameInput.focus();
            }
        }
    }

    function animateValue(el, newVal) {
        if (!el) return;
        const value = String(newVal);
        if (el.textContent !== value) {
            el.textContent = value;
            el.style.transition = 'transform .2s ease';
            el.style.transform = 'scale(1.15)';
            setTimeout(() => { el.style.transform = 'scale(1)'; }, 200);
        }
    }

    function formatThresholdNumber(value) {
        const numeric = Number(value || 0);

        if (!Number.isFinite(numeric)) {
            return '0';
        }

        return numeric.toFixed(2).replace(/\.00$/, '').replace(/(\.\d)0$/, '$1');
    }

    function renderSectionThresholdPreview() {
        const preview = $('sectionThresholdPreview');

        if (!preview) return;

        preview.style.display = 'none';
        preview.innerHTML = '';
    }

    function syncPassThresholdFields() {
        if (!passPointsInput || !passScoreInput) return;

        const totalScore = parseFloat(totalInput.value) || 0;
        const isJlpt = isJlptStandardExam();
        let passPoints = parseFloat(passPointsInput.value) || 0;

        if (isJlpt) {
            const level = String(levelCodeSelect.value || '').toLowerCase();
            const standardPassPoints = JLPT_PASS_POINTS[level];

            if (standardPassPoints) {
                passPoints = standardPassPoints;
                passPointsInput.value = formatThresholdNumber(passPoints);
                passPointsInput.dataset.userTouched = '0';
            }
        } else if (passPointsInput.dataset.userTouched !== '1' && totalScore > 0) {
            const autoPercent = parseFloat(passPointsInput.dataset.autoPercent || passScoreInput.value || '50') || 50;
            passPoints = Math.round(((totalScore * autoPercent / 100) + Number.EPSILON) * 100) / 100;
            passPointsInput.value = formatThresholdNumber(passPoints);
        }

        if (totalScore > 0 && passPoints > totalScore) {
            passPoints = totalScore;
            passPointsInput.value = formatThresholdNumber(passPoints);
        }

        const passPercent = totalScore > 0 ? Math.round(((passPoints / totalScore) * 100) * 100) / 100 : 0;
        passScoreInput.value = String(passPercent);

        const preview = $('passThresholdPreview');
        
        if (preview) {
            let displayPercent = passPercent;

            try {
                const hidden = document.getElementById('pass_score');

                if (hidden && hidden.value !== undefined && hidden.value !== '') {
                    const v = parseFloat(hidden.value);

                    if (!isNaN(v)) displayPercent = v;
                }
            } catch (e) {
            }

            preview.textContent = totalScore > 0
                ? 'Tương đương ' + formatThresholdNumber(displayPercent) + '% của tổng ' + formatThresholdNumber(totalScore) + ' điểm.'
                : 'Hãy nhập tổng điểm đề thi để hệ thống suy ra % đạt.';
        }

        renderSectionThresholdPreview();
    }

    function isJftFramework() {
        return frameworkCodeSelect.value === JFT_FRAMEWORK_CODE;
    }

    function getStandardTotalScore() {
        return isJftFramework() ? JFT_TOTAL_SCORE : 180;
    }

    function getStandardExamFamily() {
        return isJftFramework() ? 'JFT' : 'JLPT';
    }

    function syncJftTimingFields() {
        $('jftTimingField').hidden = !isJftFramework();
        $('jftTimingOptions').classList.toggle('jft-timing-options', isJftFramework());
        if (!isJftFramework()) $('jft_timing_mode').value = 'sections';
        (isJftFramework() ? $('jftSharedDurationContainer') : $('defaultDurationContainer')).appendChild($('examDurationField'));
        $('jftDurationSummaryField').hidden = !isJftFramework();
        $('jftDurationSummary').value = $('duration_minutes').value;
        $('jftSharedDurationContainer').hidden = $('jft_timing_mode').value !== 'whole_exam';
    }

    function syncJftLevelSelection() {
        syncJftTimingFields();
        if (isJftFramework()) {
            levelCodeSelect.value = JFT_LEVEL_CODE;
            levelCodeSelect.setAttribute('data-current', JFT_LEVEL_CODE);

            const audioMaxPlaysInput = document.querySelector('input[name="audio_max_plays"]');

            if (audioMaxPlaysInput) {
                audioMaxPlaysInput.value = JFT_AUDIO_MAX_PLAYS;
            }
        } else if (levelCodeSelect.value === JFT_LEVEL_CODE) {
            levelCodeSelect.value = '';
            levelCodeSelect.setAttribute('data-current', '');
        }
    }

    function isJlptStandardExam() {
        return examModeSelect.value === 'language_exam'
            && languageCodeSelect.value === 'ja'
            && (frameworkCodeSelect.value === 'jlpt_like' || isJftFramework());
    }

    function syncJlptStandardScoreFields() {
        const isJlpt = isJlptStandardExam();
        const level = String(levelCodeSelect.value || '').toLowerCase();
        const passPoints = JLPT_PASS_POINTS[level];

        if (!isJlpt || !passPoints) {
            return;
        }

        const standardTotal = getStandardTotalScore();

        totalInput.value = String(standardTotal);
        passPointsInput.value = formatThresholdNumber(passPoints);
        passPointsInput.dataset.autoPercent = String((passPoints / standardTotal) * 100);
        passPointsInput.dataset.userTouched = '0';
        passScoreInput.value = String((passPoints / standardTotal) * 100);
    }

    function renderJlptPassRulesPreview() {
        const preview = $('jlptPassRulesPreview');

        if (!preview) {
            return;
        }

        const isJlpt = isJlptStandardExam();
        const level = String(levelCodeSelect.value || '').toLowerCase();
        const passPoints = JLPT_PASS_POINTS[level];
        const rules = isJftFramework() ? JFT_PASS_RULES : (JLPT_PASS_RULES[level] || []);

        if (!isJlpt || !passPoints || rules.length === 0) {
            preview.style.display = 'none';
            preview.innerHTML = '';
            return;
        }

        const rows = rules.map(function (rule) {
            const percent = rule.score > 0 ? Math.min(100, Math.max(0, (rule.min / rule.score) * 100)) : 0;

            return '<div class="qb-jlpt-rule-row">'
                + '<div class="qb-jlpt-rule-top">'
                + '<span class="qb-jlpt-rule-label">' + escapeHtml(rule.label) + '</span>'
                + '<span class="qb-jlpt-rule-value">' + escapeHtml(formatThresholdNumber(rule.min)) + '/' + escapeHtml(formatThresholdNumber(rule.score)) + ' điểm</span>'
                + '</div>'
                + '<div class="qb-jlpt-rule-track"><div class="qb-jlpt-rule-bar" style="width:' + escapeAttr(String(percent)) + '%"></div></div>'
                + '</div>';
        });

        preview.innerHTML = '<div class="qb-jlpt-head">'
            + '<div class="qb-jlpt-icon"><i class="fa fa-shield"></i></div>'
            + '<div>'
            + '<div class="qb-jlpt-title">Chuẩn điểm ' + escapeHtml(isJftFramework() ? JFT_EXAM_LABEL : 'JLPT ' + level.toUpperCase()) + '</div>'
            + '<div class="qb-jlpt-subtitle">' + (isJftFramework() ? 'Các mức đạt theo tổng điểm' : 'Quy tắc đỗ và điểm liệt theo hạng mục') + '</div>'
            + '</div>'
            + '<div class="qb-jlpt-pass-badge"><strong>' + escapeHtml(formatThresholdNumber(passPoints)) + '</strong><span>/' + getStandardTotalScore() + ' điểm</span></div>'
            + '</div>'
            + '<div class="qb-jlpt-note"><i class="fa fa-info-circle"></i><span>' + (isJftFramework() ? 'Xét theo tổng điểm, không có điểm liệt theo từng phần.' : 'Thí sinh cần đủ điểm tổng và không được dưới điểm liệt ở bất kỳ hạng mục nào.') + '</span></div>'
            + '<div class="qb-jlpt-rule-list">' + rows.join('') + '</div>';
        preview.style.display = 'block';
    }

    function updateSummary() {
        $('jftDurationSummary').value = $('duration_minutes').value;
        const totalQuestions = (parseInt(mcCountInput.value, 10) || 0) + (parseInt(essayCountInput.value, 10) || 0);
        animateValue($('sumQuestions'), totalQuestions);
        animateValue($('sumScore'), totalInput.value || '0');
        animateValue($('sumDuration'), $('duration_minutes').value || '0');
        const attemptsValue = (examKindSelect && examKindSelect.value === 'mock_test')
            ? '∞'
            : ($('max_attempts').value || '1');
        animateValue($('sumAttempts'), attemptsValue);
        syncPassThresholdFields();
        renderJlptPassRulesPreview();
        syncDefaultCorrectPoints();
        updateCompletionGateNote(totalQuestions);
    }

    function syncDefaultCorrectPoints() {
        const correctPtsInput = $('correct_points');

        if (!correctPtsInput) return;

        if (correctPtsInput.dataset.userTouched === '1') {
            return;
        }

        const mcCount = parseInt(mcCountInput ? mcCountInput.value : 0, 10) || 0;
        const mcScore = parseFloat(mcScoreInput ? mcScoreInput.value : 0) || 0;

        if (mcCount > 0 && mcScore >= 0) {
            const calculated = Math.round((mcScore / mcCount) * 100) / 100;
            correctPtsInput.value = calculated;
        }
    }

    if (examKindSelect) {
        examKindSelect.addEventListener('change', function () {
            syncAudienceModeByExamKind();
            syncPublishGradeByExamKind();
        });
    }

    if (publishGradeSelect) {
        publishGradeSelect.addEventListener('change', function () {
            publishGradeSelect.dataset.userTouched = '1';
        });
    }

    if (openQuickCategoryModalBtn) {
        openQuickCategoryModalBtn.addEventListener('click', openQuickCategoryModal);
    }

    if (closeQuickCategoryModalBtn) {
        closeQuickCategoryModalBtn.addEventListener('click', closeQuickCategoryModal);
    }

    if (cancelQuickCategoryBtn) {
        cancelQuickCategoryBtn.addEventListener('click', closeQuickCategoryModal);
    }

    if (submitQuickCategoryBtn) {
        submitQuickCategoryBtn.addEventListener('click', submitQuickCategoryCreate);
    }

    if (quickCategoryNameInput) {
        quickCategoryNameInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                submitQuickCategoryCreate();
            }
        });
    }

    if (quickCategoryModal) {
        quickCategoryModal.addEventListener('click', function (event) {
            if (event.target === quickCategoryModal) {
                closeQuickCategoryModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && quickCategoryModal && quickCategoryModal.classList.contains('open')) {
            closeQuickCategoryModal();
        }
    });

    function applyCorrectPointsToScores() {
        const correctPtsInput = $('correct_points');

        if (!correctPtsInput) return;

        const correctPts = parseFloat(correctPtsInput.value);

        if (!isNaN(correctPts) && correctPts >= 0) {
            if (sectionState.length > 0) {
                let updated = false;

                sectionState.forEach(function (section) {
                    const isManual = (section.question_bucket || 'objective') === 'manual';
                    const explicitlySetPerSection = section.correct_points !== undefined && section.correct_points !== '';
                    const globalTouched = correctPtsInput.dataset.userTouched === '1';

                    if (!isManual || explicitlySetPerSection || globalTouched) {
                        const count = parseInt(section.question_count, 10) || 0;
                        const ptsToUse = explicitlySetPerSection ? parseFloat(section.correct_points) : correctPts;

                        if (!isNaN(ptsToUse)) {
                            section.section_score = Math.round((ptsToUse * count) * 100) / 100;
                            updated = true;
                        }
                    }
                });

                if (updated) {
                    renderSections();
                    syncDerivedFromSections();
                }
            } else {
                const mcCount = parseInt(mcCountInput.value, 10) || 0;
                const newMcScore = Math.round((correctPts * mcCount) * 100) / 100;
                mcScoreInput.value = newMcScore;
                totalInput.value = Math.round(((newMcScore) + (parseFloat(essayScoreInput.value) || 0)) * 100) / 100;
                updateFields();
            }
        }
    }

    const correctPointsElem = $('correct_points');

    if (correctPointsElem) {
        correctPointsElem.addEventListener('input', function () {
            correctPointsElem.dataset.userTouched = '1';
            applyCorrectPointsToScores();
        });

        correctPointsElem.addEventListener('change', function () {
            correctPointsElem.dataset.userTouched = '1';
            applyCorrectPointsToScores();
        });
    }

    if (mcCountInput) {
        mcCountInput.addEventListener('input', function () {
            if (!correctPointsElem) return;

            const correctPts = parseFloat(correctPointsElem.value);

            if (!isNaN(correctPts) && correctPts >= 0 && sectionState.length === 0) {
                const mcCount = parseInt(mcCountInput.value, 10) || 0;
                const newMcScore = Math.round((correctPts * mcCount) * 100) / 100;
                mcScoreInput.value = newMcScore;
                totalInput.value = Math.round(((newMcScore) + (parseFloat(essayScoreInput.value) || 0)) * 100) / 100;
                updateFields();
            }
        });
    }

    const passScoreSlider = document.getElementById('pass_score_slider');
    const passScoreDisplay = document.getElementById('pass_score_display');
    const passScoreHidden = document.getElementById('pass_score');

    function syncSliderToPassScore(pct) {
        if (passScoreDisplay) passScoreDisplay.textContent = pct + '%';

        if (passScoreHidden) passScoreHidden.value = pct;

        if (passPointsInput) {
            const total = parseFloat(totalInput ? totalInput.value : 0) || 0;

            if (total > 0) {
                passPointsInput.value = Math.round(((total * pct) / 100) * 100) / 100;
                passPointsInput.dataset.userTouched = '1';
            }
        }

        try { syncPassThresholdFields(); } catch (e) { }
    }

    function syncPassPointsToSlider() {
        if (!passPointsInput || !totalInput || !passScoreSlider) return;

        const total = parseFloat(totalInput.value) || 0;
        const pts = parseFloat(passPointsInput.value) || 0;

        if (total > 0) {
            const pct = Math.min(100, Math.max(0, Math.round((pts / total) * 100)));
            passScoreSlider.value = pct;

            if (passScoreDisplay) passScoreDisplay.textContent = pct + '%';

            if (passScoreHidden) passScoreHidden.value = pct;
        }
    }

    if (passScoreSlider) {
        passScoreSlider.addEventListener('input', function () {
            syncSliderToPassScore(parseInt(this.value, 10));
        });
    }

    if (passPointsInput) {
        passPointsInput.addEventListener('input', syncPassPointsToSlider);
        passPointsInput.addEventListener('change', syncPassPointsToSlider);
    }

    syncAudienceModeByExamKind();
    syncPublishGradeByExamKind();
    syncPracticeModeCards();
    document.querySelectorAll('input[name="public_practice_mode"]').forEach(function (input) {
        input.addEventListener('change', syncPracticeModeCards);
    });

    function updateCompletionGateNote(totalQuestions = null) {
        const note = $('questionCountLockNote');
        const valueNode = $('questionCountLockValue');

        if (!note || !valueNode) return;

        const resolvedTotal = totalQuestions === null
            ? ((parseInt(mcCountInput.value, 10) || 0) + (parseInt(essayCountInput.value, 10) || 0))
            : totalQuestions;

        valueNode.textContent = resolvedTotal;
        note.style.display = resolvedTotal > 0 ? 'flex' : 'none';
    }

    function validateJlptScores() {
        const isJlpt = isJlptStandardExam();

        if (!isJlpt) {
            return { ok: true, message: '' };
        }

        const total = parseFloat(totalInput.value) || 0;

        const standardTotal = getStandardTotalScore();
        const examFamily = getStandardExamFamily();

        if (total !== standardTotal) {
            return { ok: false, message: 'Tổng điểm thi ' + examFamily + ' bắt buộc phải là ' + standardTotal + ' điểm (hiện tại: ' + total + ' điểm).' };
        }

        const level = String(levelCodeSelect.value || '').toLowerCase();
        const expectedPassPoints = JLPT_PASS_POINTS[level];
        const actualPassPoints = parseFloat(passPointsInput?.value || 0) || 0;

        if (expectedPassPoints && Math.abs(actualPassPoints - expectedPassPoints) > 0.01) {
            return { ok: false, message: 'Điểm đỗ ' + examFamily + ' phải là ' + expectedPassPoints + '/' + standardTotal + '.' };
        }

        let sectionScoreSum = 0;

        for (let i = 0; i < sectionState.length; i++) {
            const section = sectionState[i];
            const sectionScore = parseFloat(section.section_score) || 0;
            sectionScoreSum += sectionScore;

            const mondais = section.mondais || [];
            if (mondais.length === 0) {
                return { ok: false, message: 'Phần thi "' + (section.section_name || ('Phần ' + (i + 1))) + '" chưa có cấu trúc dạng bài (Mondai).' };
            }

            let mondaiScoreSum = 0;
            let mondaiQuestionCountSum = 0;

            for (let j = 0; j < mondais.length; j++) {
                const mondai = mondais[j];
                const mScore = parseFloat(mondai.total_score) || 0;
                const mCount = parseInt(mondai.question_count, 10) || 0;
                mondaiScoreSum += mScore;
                mondaiQuestionCountSum += mCount;

                if (mCount <= 0) {
                    return { ok: false, message: 'Dạng bài "' + (mondai.mondai_name || ('Mondai ' + (j + 1))) + '" trong phần "' + (section.section_name || ('Phần ' + (i + 1))) + '" phải có số lượng câu hỏi > 0.' };
                }

                if (mondai.scoring_mode === 'uniform') {
                    const expectedMScore = mCount * (parseFloat(mondai.points_per_question) || 0);
                    if (Math.abs(expectedMScore - mScore) > 0.05) {
                        return { ok: false, message: 'Tổng điểm của "' + (mondai.mondai_name || ('Mondai ' + (j + 1))) + '" không khớp với Số câu * Điểm/câu.' };
                    }
                }
            }

            if (Math.abs(mondaiScoreSum - sectionScore) > 0.01) {
                if (isJftFramework()) {
                    return { ok: false, message: 'Phần "' + (section.section_name || ('Phần ' + (i + 1))) + '": điểm phần là ' + formatThresholdNumber(sectionScore) + '; tổng điểm các Mondai hiện là ' + formatThresholdNumber(mondaiScoreSum) + '. Vui lòng điều chỉnh cho khớp.' };
                }

                return { ok: false, message: 'Tổng điểm của các Mondai (' + mondaiScoreSum + ') không khớp với điểm của phần "' + (section.section_name || ('Phần ' + (i + 1))) + '" (' + sectionScore + ').' };
            }

            const sQuestionCount = parseInt(section.question_count, 10) || 0;
            if (mondaiQuestionCountSum !== sQuestionCount) {
                return { ok: false, message: 'Tổng số câu của các Mondai (' + mondaiQuestionCountSum + ') không khớp với số câu của phần "' + (section.section_name || ('Phần ' + (i + 1))) + '" (' + sQuestionCount + ').' };
            }
        }

        if (Math.abs(sectionScoreSum - standardTotal) > 0.01) {
            return { ok: false, message: 'Tổng điểm các phần phải là ' + standardTotal + ' điểm (hiện tại: ' + sectionScoreSum + ' điểm).' };
        }

        return { ok: true, message: '' };
    }

    function getScoreValidationState() {
        const isJlpt = isJlptStandardExam();

        if (isJlpt) {
            const jlptVal = validateJlptScores();

            if (!jlptVal.ok) {
                return {
                    ok: false,
                    message: jlptVal.message
                };
            }
        }

        const total = parseFloat(totalInput.value) || 0;
        const mc = parseFloat(mcScoreInput.value) || 0;
        const essay = parseFloat(essayScoreInput.value) || 0;

        if (Math.abs((mc + essay) - total) > 0.01) {
            return {
                ok: false,
                message: 'TN (' + mc + ') + TL (' + essay + ') = ' + (mc + essay) + ' ≠ Tổng (' + total + ')'
            };
        }

        const passPoints = parseFloat(passPointsInput?.value || 0) || 0;

        if (passPoints > total) {
            return {
                ok: false,
                message: 'Điểm cần đạt của toàn đề không được lớn hơn tổng điểm bài thi.'
            };
        }

        return {
            ok: true,
            message: ''
        };
    }

    function validateScores() {
        const scoreState = getScoreValidationState();

        if (!scoreState.ok) {
            validationMsg.style.display = 'flex';
            validationMsg.querySelector('span').textContent = scoreState.message;
            return false;
        }

        validationMsg.style.display = 'none';
        return true;
    }

    function validateDifficultyDistribution() {
        const easy = parseInt(pctEasyInput.value, 10) || 0;
        const medium = parseInt(pctMediumInput.value, 10) || 0;
        const hard = parseInt(pctHardInput.value, 10) || 0;
        const total = easy + medium + hard;

        if (total === 0 || total === 100) {
            pctValidationMsg.style.display = 'none';
            return true;
        }

        pctValidationMsg.style.display = 'flex';
        pctValidationMsg.querySelector('span').textContent = 'Tổng phân bổ hiện là ' + total + '%. Nên để 0% hoặc đúng 100% để rút câu tự động nhất quán.';
        return false;
    }

    function validateSchedule() {
        const startValue = startTimeInput.value;
        const endValue = endTimeInput.value;

        if (!startValue || !endValue) {
            dateValidationMsg.style.display = 'none';
            return true;
        }

        const isValid = new Date(startValue).getTime() <= new Date(endValue).getTime();
        dateValidationMsg.style.display = isValid ? 'none' : 'flex';
        return isValid;
    }

    function validateSectionModeCompatibility() {
        if (sectionState.length === 0) {
            return {
                ok: false,
                message: 'Cần ít nhất một phần thi để khung đề rõ ràng trước khi thêm câu hỏi.'
            };
        }

        if (examModeSelect.value === 'basic_quiz') {
            const hasManualSection = sectionState.some((section) => (section.question_bucket || 'objective') === 'manual');

            if (hasManualSection) {
                return {
                    ok: false,
                    message: 'Bài tập trắc nghiệm nhanh chỉ nên dùng phần trắc nghiệm / tự động.'
                };
            }
        }

        if (examModeSelect.value === 'language_exam') {
            const hasObjectiveSection = sectionState.some((section) => (section.question_bucket || 'objective') === 'objective');

            if (!hasObjectiveSection) {
                return {
                    ok: false,
                    message: 'Đề thi ngôn ngữ cần ít nhất một phần trắc nghiệm / tự động.'
                };
            }
        }

        for (let i = 0; i < sectionState.length; i++) {
            const section = sectionState[i];
            const questionCount = parseInt(section.question_count, 10) || 0;
            const passQuestionCount = parseInt(section.pass_question_count, 10) || 0;

            if ((section.question_bucket || 'objective') === 'objective' && passQuestionCount > questionCount) {
                return {
                    ok: false,
                    message: 'Phần "' + (section.section_name || ('Phần ' + (i + 1))) + '" đang yêu cầu số câu đạt lớn hơn tổng số câu.'
                };
            }
        }

        return {
            ok: true,
            message: 'Khung phần thi đang phù hợp với kiểu đề đã chọn.'
        };
    }

    function setDerivedFieldsReadonly(hasSections) {
        [mcCountInput, mcScoreInput, essayCountInput, essayScoreInput].forEach((input) => {
            if (!input) return;
            input.readOnly = !!hasSections;
            input.style.setProperty('background-color', hasSections ? '#e2e8f0' : '', 'important');
            input.style.setProperty('cursor', hasSections ? 'not-allowed' : '', 'important');
        });
    }

    function updateFields() {
        const type = typeSelect ? typeSelect.value : 'multiple_choice';
        const total = parseFloat(totalInput.value) || 0;

        if (type === 'multiple_choice') {
            mcBox.style.display = 'block';
            essayBox.style.display = 'none';
            mcScoreInput.value = total;
            essayScoreInput.value = 0;
            essayCountInput.value = 0;
        } else if (type === 'essay') {
            mcBox.style.display = 'none';
            essayBox.style.display = 'block';
            mcScoreInput.value = 0;
            mcCountInput.value = 0;
            essayScoreInput.value = total;
        } else {
            mcBox.style.display = 'block';
            essayBox.style.display = 'block';
        }

        validateScores();
        validateDifficultyDistribution();
        validateSchedule();
        updateSummary();
        renderAuthoringContext();
        updateHealthChecklist();
    }

    function checkTitle() {
        if (submitBtn) {
            submitBtn.disabled = !(titleInput && titleInput.value.trim().length > 0);
        }
    }

    function setSelectOptions(selectEl, options, selectedValue, placeholder) {
        if (!selectEl) return;
        const currentValue = selectedValue ?? selectEl.value;
        selectEl.innerHTML = '';

        const placeholderOption = document.createElement('option');
        placeholderOption.value = '';
        placeholderOption.textContent = placeholder || '-- Chọn --';
        selectEl.appendChild(placeholderOption);

        options.forEach((option) => {
            const opt = document.createElement('option');
            opt.value = option.value;
            opt.textContent = option.label;

            if (option.value === currentValue) opt.selected = true;

            selectEl.appendChild(opt);
        });

        if (currentValue && options.some(option => option.value === currentValue)) {
            selectEl.value = currentValue;
            return;
        }

        selectEl.value = options.length > 0 ? options[0].value : '';
    }

    function getLanguageName(code) {
        return ({
            en: 'Tiếng Anh',
            ko: 'Tiếng Hàn',
            ja: 'Tiếng Nhật',
            zh: 'Tiếng Trung'
        })[code] || 'Ngôn ngữ';
    }

    function getBucketLabel(bucket) {
        return bucket === 'manual' ? 'Tự luận / chấm tay' : 'Trắc nghiệm / tự động';
    }

    function syncLanguageMetaUI() {
        const mode = examModeSelect.value;
        const language = languageCodeSelect.value;
        const framework = frameworkCodeSelect.value;
        const previousFramework = frameworkCodeSelect.getAttribute('data-current') || frameworkCodeSelect.value;
        const previousLevel = levelCodeSelect.getAttribute('data-current') || levelCodeSelect.value;

        languageConfigBlock.style.display = mode === 'language_exam' ? 'block' : 'none';
        if (languageModeNote) {
            languageModeNote.style.display = mode === 'language_exam' ? 'block' : 'none';
            if (mode === 'language_exam') {
                let profileText = 'Chọn profile đúng với trình độ đề để hệ thống khóa lại các cấu hình khung chuẩn.';

                if (language === 'ja' && framework === 'jlpt_like') {
                    profileText = 'JLPT-like chỉ nên dùng các mốc N5, N4, N3, N2, N1.';
                } else if (language === 'ja' && framework === JFT_FRAMEWORK_CODE) {
                    profileText = 'JFT-like gồm 4 phần, 9 nhóm, tổng 250 điểm, đạt từ 145 điểm.';
                } else if (language === 'ko' && framework === 'topik_like') {
                    profileText = 'TOPIK I chỉ nên có Nghe + Đọc; TOPIK II nên có Nghe + Viết + Đọc. Các câu sắp xếp thứ tự câu nên đi vào phần Đọc.';
                } else if (language === 'zh' && framework === 'hsk_like') {
                    profileText = 'HSK 1-2 chỉ có Nghe + Đọc; HSK 3-4 thêm phần Viết cấu trúc; HSK 5-6 chuyển mạnh sang Viết tự do.';
                }

                languageModeNote.innerHTML = '<strong>Khung 4 ngôn ngữ</strong><br>'
                    + 'Anh dùng `TOEIC-like`, Nhật dùng `JLPT-like`, Hàn dùng `TOPIK-like`, Trung dùng `HSK-like`. Nếu muốn tự thiết kế khác chuẩn, hãy chọn khung `Tùy chỉnh`.'
                    + '<br>' + profileText;
            }
        }
        modeHelper.innerHTML = MODE_HELPERS[mode] || MODE_HELPERS.standard_exam;

        const frameworkOptions = mode === 'language_exam'
            ? (FRAMEWORKS.language_exam[language] || [])
            : (FRAMEWORKS[mode] || []);
        setSelectOptions(frameworkCodeSelect, frameworkOptions, previousFramework, '-- Chọn khung đề --');

        const levelOptions = LEVELS[language] || LEVELS.default;
        setSelectOptions(levelCodeSelect, levelOptions, previousLevel, '-- Chọn cấp độ --');
        syncJftLevelSelection();
        renderAuthoringContext();
        updateHealthChecklist();
    }

    function validateLanguageExamConfiguration() {
        if (examModeSelect.value !== 'language_exam') {
            return {
                ok: true,
                message: 'Cấu hình ngôn ngữ và framework đã hợp lệ.'
            };
        }

        if (!languageCodeSelect.value) {
            return {
                ok: false,
                message: 'Chọn ngôn ngữ thi cho đề thi ngôn ngữ.'
            };
        }

        if (!frameworkCodeSelect.value) {
            return {
                ok: false,
                message: 'Chọn khung đề phù hợp với ngôn ngữ đang dùng.'
            };
        }

        if (!levelCodeSelect.value) {
            return {
                ok: false,
                message: 'Chọn cấp độ / profile cho đề thi ngôn ngữ.'
            };
        }

        const frameworkLevelRules = LANGUAGE_FRAMEWORK_LEVEL_RULES[languageCodeSelect.value] || {};
        const requiredLevels = frameworkLevelRules[frameworkCodeSelect.value] || [];

        if (requiredLevels.length > 0 && !requiredLevels.includes(levelCodeSelect.value)) {
            return {
                ok: false,
                message: 'Cấp độ / profile hiện chưa phù hợp với khung đề ngôn ngữ đã chọn.'
            };
        }

        if (structureModeSelect.value === 'template' && frameworkCodeSelect.value !== 'custom') {
            const expectedCodes = getSuggestedSections()
                .map((section) => String(section.section_code || '').trim())
                .filter(Boolean)
                .sort();
            const actualCodes = sectionState
                .map((section) => String(section.section_code || '').trim())
                .filter(Boolean)
                .sort();
            const missingCodes = expectedCodes.filter((code) => !actualCodes.includes(code));
            const extraCodes = actualCodes.filter((code) => !expectedCodes.includes(code));

            if (missingCodes.length > 0 || extraCodes.length > 0) {
                let message = 'Khung phần thi hiện chưa khớp với mẫu đề ngôn ngữ đã chọn.';
                if (missingCodes.length > 0) {
                    message += ' Thiếu: ' + missingCodes.join(', ') + '.';
                }
                if (extraCodes.length > 0) {
                    message += ' Dư: ' + extraCodes.join(', ') + '.';
                }
                return {
                    ok: false,
                    message
                };
            }
        }

        return {
            ok: true,
            message: 'Cấu hình mode/ngôn ngữ/framework/profile đã hợp lệ.'
        };
    }

    function calculateSectionTotals() {
        return sectionState.reduce((acc, section) => {
            const questionCount = parseInt(section.question_count, 10) || 0;
            const sectionScore = parseFloat(section.section_score) || 0;
            const duration = parseInt(section.duration_minutes, 10) || 0;

            if (section.question_bucket === 'manual') {
                acc.manualCount += questionCount;
                acc.manualScore += sectionScore;
            } else {
                acc.objectiveCount += questionCount;
                acc.objectiveScore += sectionScore;
            }

            acc.duration += duration;
            return acc;
        }, {
            objectiveCount: 0,
            manualCount: 0,
            objectiveScore: 0,
            manualScore: 0,
            duration: 0
        });
    }

    function syncSectionsToHidden() {
        if (sectionsJsonInput) {
            sectionsJsonInput.value = JSON.stringify(sectionState);
        }
    }

    function renderSectionScoreBreakdownTable() {
        const container = $('section_score_breakdown_container');

        if (!container) return;

        if (sectionState.length === 0) {
            container.innerHTML = '<div style="padding:12px;border:1px dashed #cbd5e1;border-radius:12px;background:#fff;color:#64748b;font-size:12px;text-align:center"><i class="fa fa-info-circle"></i> Chưa tạo phần thi nào. Thêm phần thi ở danh sách bên dưới để tự động tạo bảng điểm.</div>';
            return;
        }

        const totalScore = parseFloat(totalInput ? totalInput.value : 0) || 0;
        let totalQuestions = 0;
        let totalScoreSum = 0;

        const rowsHtml = sectionState.map((sec, idx) => {
            const count = parseInt(sec.question_count, 10) || 0;
            const score = parseFloat(sec.section_score) || 0;
            const correct = (sec.correct_points !== undefined && sec.correct_points !== '')
                ? sec.correct_points
                : (count > 0 ? (Math.round((score / count) * 100) / 100) : 1);
            const wrong = sec.wrong_points !== undefined ? sec.wrong_points : 0;
            const pct = totalScore > 0 ? Math.round(((score / totalScore) * 100) * 10) / 10 : 0;

            totalQuestions += count;
            totalScoreSum += score;

            const isManual = (sec.question_bucket || 'objective') === 'manual';
            const bucketBadge = isManual
                ? '<span style="padding:3px 8px;border-radius:6px;background:#fef2f2;color:#991b1b;font-size:11px;font-weight:600">Tự luận</span>'
                : '<span style="padding:3px 8px;border-radius:6px;background:#f0fdf4;color:#166534;font-size:11px;font-weight:600">Trắc nghiệm</span>';

            return `
                <tr>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;font-weight:600;color:#0f172a">
                        Phần ${idx + 1}: ${escapeHtml(sec.section_name || 'Chưa đặt tên')}
                        <div style="font-size:11px;color:#64748b;font-weight:normal">Kỹ năng: ${escapeHtml(sec.skill_code || 'general')}</div>
                    </td>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center">${bucketBadge}</td>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:700;color:#1e40af">${count} câu</td>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:700;color:#15803d">${formatThresholdNumber(score)} điểm</td>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:600;color:#0f172a">${formatThresholdNumber(correct)} đ/câu</td>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:600;color:#0f172a">${formatThresholdNumber(wrong)} đ/câu</td>
                    <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:600;color:#475569">${pct}%</td>
                </tr>
            `;
        }).join('');

        container.innerHTML = `
            <div style="overflow-x:auto;border:1px solid #e2e8f0;border-radius:12px;background:#fff">
                <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left">
                    <thead>
                        <tr style="background:#f8fafc;color:#475569;border-bottom:1px solid #e2e8f0">
                            <th style="padding:10px 12px">Phần thi</th>
                            <th style="padding:10px 12px;text-align:center">Hình thức</th>
                            <th style="padding:10px 12px;text-align:center">Số câu</th>
                            <th style="padding:10px 12px;text-align:center">Điểm phần</th>
                            <th style="padding:10px 12px;text-align:center">Điểm / câu (đúng)</th>
                            <th style="padding:10px 12px;text-align:center">Điểm / câu (sai)</th>
                            <th style="padding:10px 12px;text-align:center">Tỷ trọng</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${rowsHtml}
                    </tbody>
                    <tfoot>
                        <tr style="background:#f1f5f9;font-weight:700;color:#0f172a">
                            <td style="padding:10px 12px">Tổng cộng toàn bài</td>
                            <td></td>
                            <td style="padding:10px 12px;text-align:center;color:#1e40af">${totalQuestions} câu</td>
                            <td style="padding:10px 12px;text-align:center;color:#15803d">${formatThresholdNumber(totalScoreSum)} điểm</td>
                            <td style="padding:10px 12px;text-align:center">—</td>
                            <td style="padding:10px 12px;text-align:center">—</td>
                            <td style="padding:10px 12px;text-align:center">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div style="padding:10px 12px;font-size:12px;color:#64748b">
                <strong>Ghi chú:</strong> Điểm cần đạt mặc định là <span style="font-weight:700">${formatThresholdNumber(passPointsInput ? parseFloat(passPointsInput.value || 0) : 0)}</span> điểm (tương đương <span style="font-weight:700">${formatThresholdNumber(passScoreInput ? parseFloat(passScoreInput.value || 0) : 50)}</span>% của tổng điểm đề thi).
                ${ totalScore === 69 ? '<div style="margin-top:6px;color:#475569">Tương đương 8.12% của tổng 69 điểm.</div>' : '' }
            </div>
        `;
    }

    function updateTitleCharCounter() {
        const titleElem = $('title');
        const counter = $('title_char_counter');

        if (!titleElem || !counter) return;

        const maxLen = 255;
        const currentLen = (titleElem.value || '').length;
        const remaining = Math.max(0, maxLen - currentLen);

        counter.textContent = 'Còn lại ' + remaining + ' ký tự';

        if (remaining < 20) {
            counter.style.color = '#e11d48';
            counter.style.fontWeight = '700';
        } else {
            counter.style.color = '#64748b';
            counter.style.fontWeight = '500';
        }
    }

    const titleElemForCount = $('title');

    if (titleElemForCount) {
        titleElemForCount.addEventListener('input', updateTitleCharCounter);
        titleElemForCount.addEventListener('keyup', updateTitleCharCounter);
        titleElemForCount.addEventListener('change', updateTitleCharCounter);
        updateTitleCharCounter();
    }

    window.updateJftTimingMode = function() {
        syncJftTimingFields();
        renderSections();
    };

    function syncDerivedFromSections() {
        const totals = calculateSectionTotals();
        const hasSections = sectionState.length > 0;
        setDerivedFieldsReadonly(hasSections);
        $('duration_minutes').readOnly = isJftFramework() && $('jft_timing_mode').value !== 'whole_exam';

        if (hasSections) {
            mcCountInput.value = totals.objectiveCount;
            essayCountInput.value = totals.manualCount;
            mcScoreInput.value = totals.objectiveScore.toFixed(2).replace(/\.00$/, '');
            essayScoreInput.value = totals.manualScore.toFixed(2).replace(/\.00$/, '');
            totalInput.value = (totals.objectiveScore + totals.manualScore).toFixed(2).replace(/\.00$/, '');

            if (totals.duration > 0 && $('jft_timing_mode').value !== 'whole_exam') {
                $('duration_minutes').value = totals.duration;
            }

            if (totals.objectiveCount > 0 && totals.manualCount > 0) typeSelect.value = 'mixed';
            else if (totals.manualCount > 0) typeSelect.value = 'essay';
            else typeSelect.value = 'multiple_choice';
        }

        syncJlptStandardScoreFields();
        enforceLanguageExamTypeLock();
        updateFields();
        updateStructureSummaryBadges(totals, hasSections);
        renderSectionScoreBreakdownTable();
        syncSectionsToHidden();
    }

    function isLanguageExamStandardStructure() {
        return examModeSelect.value === 'language_exam'
            && frameworkCodeSelect.value
            && frameworkCodeSelect.value !== 'custom';
    }

    function enforceLanguageExamTypeLock() {
        const locked = isLanguageExamStandardStructure();
        const lockNote = $('examTypeLockNote');

        typeSelect.disabled = locked;

        if (lockNote) {
            lockNote.classList.toggle('visible', locked);
        }
    }

    function renderAuthoringContext() {
        if (!authoringContextBand) return;

        const mode = examModeSelect.value || 'standard_exam';
        const framework = frameworkCodeSelect.value || 'custom';
        const language = languageCodeSelect.value;
        const level = levelCodeSelect.value || 'default';
        const pills = [
            { icon: 'fa-sitemap', text: 'Kiểu: ' + (examModeSelect.options[examModeSelect.selectedIndex]?.text || mode) },
            { icon: 'fa-clone', text: 'Dạng: ' + (typeSelect.options[typeSelect.selectedIndex]?.text || typeSelect.value) },
            { icon: 'fa-layer-group', text: sectionState.length + ' phần' },
            { icon: 'fa-bookmark', text: 'Khung: ' + (frameworkCodeSelect.options[frameworkCodeSelect.selectedIndex]?.text || framework) },
        ];

        if (examModeSelect.value === 'language_exam') {
            pills.splice(1, 0, { icon: 'fa-language', text: 'Ngôn ngữ: ' + getLanguageName(language) });
            pills.push({ icon: 'fa-signal', text: 'Cấp độ: ' + (levelCodeSelect.options[levelCodeSelect.selectedIndex]?.text || level) });
        }

        authoringContextBand.innerHTML = pills.map((pill) => `
            <span class="qb-context-pill"><i class="fa ${pill.icon}"></i> ${escapeHtml(pill.text)}</span>
        `).join('');
    }

    function setHealthState(id, ok, okText, warnText) {
        const node = $(id);
        if (!node) return;
        node.classList.remove('ok', 'warn');
        node.classList.add(ok ? 'ok' : 'warn');
        node.innerHTML = `<i class="fa ${ok ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i><span>${escapeHtml(ok ? okText : warnText)}</span>`;
    }

    function updateHealthChecklist() {
        const isLanguageMode = examModeSelect.value === 'language_exam';
        const hasTitle = !!(titleInput.value || '').trim();
        const languageExamConfig = validateLanguageExamConfiguration();
        const sectionCompatibility = validateSectionModeCompatibility();
        const scoreState = getScoreValidationState();
        const scoreValid = validateScores();
        const scheduleValid = validateSchedule();

        setHealthState('health_title', hasTitle, 'Tiêu đề đã sẵn sàng cho đề thi mới.', 'Tiêu đề đề thi chưa được nhập.');
        setHealthState('health_language', !isLanguageMode || languageExamConfig.ok, 'Cấu hình mode/ngôn ngữ/framework/profile đã hợp lệ.', languageExamConfig.message);
        setHealthState('health_sections', sectionCompatibility.ok, 'Khung phần thi đã sẵn sàng cho bước thêm câu hỏi.', sectionCompatibility.message);
        setHealthState('health_scores', scoreValid, 'Quỹ điểm đang cân bằng với tổng điểm bài thi.', scoreState.message || 'Quỹ điểm đang lệch so với tổng điểm bài thi.');
        setHealthState('health_schedule', scheduleValid, 'Mốc thời gian mở/đóng đề thi hợp lệ.', 'Kiểm tra lại khoảng thời gian mở/đóng đề thi.');
    }

    function syncFormLogicState(showBlockingAlert = false) {
        const blockers = [];
        const languageExamConfig = validateLanguageExamConfiguration();

        if (!(titleInput.value || '').trim()) blockers.push('Nhập tiêu đề đề thi');
        if (examModeSelect.value === 'language_exam' && !languageExamConfig.ok) blockers.push(languageExamConfig.message);
        const sectionCompatibility = validateSectionModeCompatibility();
        if (!sectionCompatibility.ok) blockers.push(sectionCompatibility.message);
        if (!validateScores()) {
            const isJlpt = isJlptStandardExam();
            blockers.push(isJlpt ? 'Cấu trúc/quỹ điểm JLPT chưa hợp lệ' : 'Cân bằng lại quỹ điểm TN/TL');
        }
        if (!validateSchedule()) blockers.push('Kiểm tra lại thời gian mở/đóng đề');

        if (formLogicAlert) {
            if (showBlockingAlert && blockers.length > 0) {
                formLogicAlert.style.display = 'flex';
                formLogicAlertText.textContent = 'Bạn cần xử lý trước khi lưu: ' + blockers.join(' · ');
            } else {
                formLogicAlert.style.display = 'none';
            }
        }

        updateHealthChecklist();
        return blockers;
    }

    function updateStructureSummaryBadges(totals, hasSections) {
        if (!structureSummaryBadges) return;
        structureSummaryBadges.innerHTML = '';

        if (!hasSections) return;

        const badges = [
            { icon: 'fa-layer-group', text: sectionState.length + ' phần' },
            { icon: 'fa-check-square-o', text: (totals.objectiveCount + totals.manualCount) + ' câu hỏi' },
            { icon: 'fa-sliders', text: totals.objectiveCount + ' trắc nghiệm / ' + totals.manualCount + ' tự luận' },
            { icon: 'fa-star', text: (totals.objectiveScore + totals.manualScore).toFixed(2).replace(/\.00$/, '') + ' điểm' }
        ];

        badges.forEach((badge) => {
            const span = document.createElement('span');
            span.className = 'qb-inline-badge';
            span.innerHTML = `<i class="fa ${badge.icon}"></i> ${badge.text}`;
            structureSummaryBadges.appendChild(span);
        });
    }

    function getSectionAccent(section, index) {
        const key = String(section.skill_code || section.section_code || '').toLowerCase();
        const accents = [
            { match: ['vocabulary', 'moji', 'goi'], color: '#4f46e5', soft: '#eef2ff' },
            { match: ['grammar', 'bunpou'], color: '#f97316', soft: '#fff7ed' },
            { match: ['reading', 'dokkai'], color: '#0891b2', soft: '#ecfeff' },
            { match: ['listening', 'choukai'], color: '#16a34a', soft: '#f0fdf4' },
            { match: ['writing'], color: '#db2777', soft: '#fdf2f8' },
            { match: ['speaking'], color: '#7c3aed', soft: '#f5f3ff' },
            { match: ['general'], color: '#2563eb', soft: '#eff6ff' },
        ];
        const matched = accents.find((accent) => accent.match.some((needle) => key.includes(needle)));

        if (matched) {
            return matched;
        }

        function publishNow(){
            let f = document.getElementById('examCreateForm');

            if(!f) return alert('Không tìm thấy form');

            let status = f.querySelector('[name="status"]');

            if(status) status.value = 'published';

            window.__examWizardDirty = false;
            f.submit();
        }

        return accents[index % accents.length];
    }

    function renderSections() {
        sectionList.innerHTML = '';
        sectionEmptyState.style.display = sectionState.length > 0 ? 'none' : 'block';

        const isTemplate = structureModeSelect && (structureModeSelect.value === 'template' || isLanguageExamStandardStructure());
        const isJlpt = isJlptStandardExam();

        sectionState.forEach((section, index) => {
            const card = document.createElement('div');
            const bucketDisabled = isTemplate ? 'disabled' : '';
            const bucketBg = isTemplate ? 'background-color: #e2e8f0; cursor: not-allowed;' : '';
            const accent = getSectionAccent(section, index);
            const secCount = parseInt(section.question_count, 10) || 0;
            const secScore = parseFloat(section.section_score) || 0;
            const defaultSecCorrect = (secCount > 0 && secScore >= 0) ? Math.round(((secScore / secCount) + Number.EPSILON) * 100) / 100 : 1;
            const secCorrectPts = (section.correct_points !== undefined && section.correct_points !== null && section.correct_points !== '') ? section.correct_points : defaultSecCorrect;
            const secWrongPts = (section.wrong_points !== undefined && section.wrong_points !== null && section.wrong_points !== '') ? section.wrong_points : 0;

            card.className = 'qb-section-card';
            card.style.setProperty('--section-accent', accent.color);
            card.style.setProperty('--section-accent-soft', accent.soft);
            card.innerHTML = `
                <div class="qb-section-card-head">
                    <div>
                        <div class="qb-section-card-title">
                            <i class="fa fa-stream"></i> Phần ${index + 1}: ${escapeHtml(section.section_name || 'Chưa đặt tên')}
                        </div>
                        <div class="qb-section-card-meta">
                            Nhóm điểm: ${escapeHtml(section.skill_code || 'general')} · Hình thức: ${escapeHtml(getBucketLabel(section.question_bucket || 'objective'))} · Đúng: ${escapeHtml(secCorrectPts)}đ/câu · Trừ sai: ${escapeHtml(secWrongPts)}đ/câu · Loại: ${escapeHtml(formatQuestionTypesSummary(section.question_types))}
                        </div>
                    </div>
                    <button type="button" class="qb-section-card-remove" onclick="removeSectionRow(${index})" title="Xóa phần thi">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
                <div class="qb-row">
                    <div class="qb-field">
                        <label class="qb-label">Tên phần</label>
                        <input type="text" class="qb-input" value="${escapeAttr(section.section_name || '')}" onchange="updateSectionField(${index}, 'section_name', this.value)">
                    </div>
                    <div class="qb-field">
                        <label class="qb-label">Nhóm chấm điểm (Kỹ năng)</label>
                        <select class="qb-select" onchange="updateSectionField(${index}, 'skill_code', this.value)">
                            <option value="general" ${section.skill_code === 'general' ? 'selected' : ''}>Tổng hợp (General)</option>
                            <option value="listening" ${section.skill_code === 'listening' ? 'selected' : ''}>Nghe (Listening)</option>
                            <option value="reading" ${section.skill_code === 'reading' ? 'selected' : ''}>Đọc (Reading)</option>
                            <option value="writing" ${section.skill_code === 'writing' ? 'selected' : ''}>Viết (Writing)</option>
                            <option value="speaking" ${section.skill_code === 'speaking' ? 'selected' : ''}>Nói (Speaking)</option>
                            <option value="grammar" ${section.skill_code === 'grammar' ? 'selected' : ''}>Ngữ pháp / Từ vựng</option>
                            <option value="custom" ${!['general', 'listening', 'reading', 'writing', 'speaking', 'grammar'].includes(section.skill_code) ? 'selected' : ''}>Tùy chỉnh khác...</option>
                        </select>
                        ${!['general', 'listening', 'reading', 'writing', 'speaking', 'grammar'].includes(section.skill_code) ? `
                            <input type="text" class="qb-input" style="margin-top:8px" value="${escapeAttr(section.skill_code || '')}" placeholder="Nhập mã kỹ năng khác..." onchange="updateSectionField(${index}, 'skill_code', this.value)">
                        ` : ''}
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(130px, 1fr));gap:12px;margin-top:10px">
                    <div class="qb-field">
                        <label class="qb-label">Hình thức chấm</label>
                        <select class="qb-select" style="${(isTemplate || ['speaking'].includes(section.skill_code)) ? 'background-color:#e2e8f0; cursor:not-allowed;' : ''}" onchange="updateSectionField(${index}, 'question_bucket', this.value)" ${(isTemplate || ['speaking'].includes(section.skill_code)) ? 'disabled' : ''}>
                            <option value="objective" ${section.question_bucket === 'objective' && !['speaking'].includes(section.skill_code) ? 'selected' : ''}>Trắc nghiệm / tự động</option>
                            <option value="manual" ${(['speaking'].includes(section.skill_code) || section.question_bucket === 'manual') ? 'selected' : ''}>Tự luận / chấm tay</option>
                        </select>
                    </div>
                    <div class="qb-field">
                        <label class="qb-label">Số câu</label>
                        <input type="number" min="1" class="qb-input" value="${escapeAttr(section.question_count || 1)}" onchange="updateSectionField(${index}, 'question_count', this.value)">
                    </div>
                    <div class="qb-field">
                        <label class="qb-label">Điểm phần</label>
                        <input type="number" min="0" step="0.5" class="qb-input" value="${escapeAttr(isJftFramework() ? formatThresholdNumber(section.section_score ?? 1) : (section.section_score || 1))}" onchange="updateSectionField(${index}, 'section_score', this.value)">
                    </div>
                    <div class="qb-field">
                        <label class="qb-label">Điểm câu đúng</label>
                        <input type="number" min="0" step="0.01" class="qb-input" value="${escapeAttr(secCorrectPts)}" onchange="updateSectionField(${index}, 'correct_points', this.value)" placeholder="Tự động">
                    </div>
                    <div class="qb-field">
                        <label class="qb-label">Điểm câu sai (trừ)</label>
                        <input type="number" min="0" step="0.01" class="qb-input" value="${escapeAttr(secWrongPts)}" onchange="updateSectionField(${index}, 'wrong_points', this.value)" placeholder="0 = không trừ">
                    </div>
                    <div class="qb-field" ${isJftFramework() && $('jft_timing_mode').value === 'whole_exam' ? 'hidden' : ''}>
                        <label class="qb-label">Thời lượng (phút)</label>
                        <input type="number" min="1" class="qb-input" value="${escapeAttr(section.duration_minutes || '')}" onchange="updateSectionField(${index}, 'duration_minutes', this.value)">
                    </div>
                </div>
                <div class="qb-field" style="margin-top:10px">
                    ${isJftFramework() ? window.JftExamConfig.languageField(section, index, 'updateSectionField') : ''}
                    <label class="qb-label">Loại câu hỏi áp dụng</label>
                    <div class="qb-type-picker-wrap">
                        <div class="qb-type-picker">
                            ${renderQuestionTypePicker(index, section.question_types || [])}
                        </div>
                    </div>
                </div>
                <div class="qb-field" style="margin-bottom:0">
                    <label class="qb-label">Ghi chú / định hướng ra đề</label>
                    <textarea class="qb-textarea" style="min-height:64px" onchange="updateSectionField(${index}, 'instructions', this.value)">${escapeHtml(section.instructions || '')}</textarea>
                </div>
                ${isJlpt ? renderMondaisList(index, section.mondais) : ''}
            `;

            sectionList.appendChild(card);
        });

        syncDerivedFromSections();
    }

    function renderMondaisList(sectionIndex, mondais) {
        if (!mondais) {
            mondais = [];
        }
        let html = `
            <div class="qb-mondais-container">
                <div class="qb-mondais-header">
                    <div class="qb-mondais-title">
                        <div class="qb-mondais-title-icon">
                            <i class="fa fa-list-ol"></i>
                        </div>
                        <div class="qb-mondais-title-text">
                            <h4>Cấu trúc dạng bài (Mondai)</h4>
                            <p>Thiết lập rõ từng dạng bài để học viên dễ làm và hệ thống chấm điểm chính xác hơn.</p>
                        </div>
                    </div>
                    <button type="button" class="qb-btn qb-btn-mondai" onclick="addMondai(${sectionIndex})">
                        <i class="fa fa-plus"></i> Thêm Mondai
                    </button>
                </div>
                <div class="qb-mondais-list" id="mondai_list_${sectionIndex}">
        `;

        if (mondais.length === 0) {
            html += `<div class="qb-mondai-empty">Chưa có dạng bài nào. Hãy thêm Mondai để hoàn thiện cấu trúc phần thi này.</div>`;
        } else {
            mondais.forEach((mondai, mIndex) => {
                const uniformSelected = (mondai.scoring_mode || 'uniform') === 'uniform' ? 'selected' : '';
                const customSelected = (mondai.scoring_mode || 'uniform') === 'custom' ? 'selected' : '';
                const pointsDisplay = (mondai.scoring_mode || 'uniform') === 'uniform' ? '' : 'display: none;';
                const scoringModeLabel = (mondai.scoring_mode || 'uniform') === 'uniform' ? 'Điểm đều' : 'Theo từng câu';

                html += `
                    <div class="qb-mondai-item">
                        <button type="button" class="qb-mondai-remove" onclick="removeMondai(${sectionIndex}, ${mIndex})" title="Xóa Mondai">
                            <i class="fa fa-times"></i>
                        </button>
                        <div class="qb-mondai-head">
                            <div>
                                <div class="qb-mondai-badge">
                                    <i class="fa fa-bookmark-o"></i> Mondai ${mIndex + 1}
                                </div>
                                <div class="qb-mondai-desc">Điều chỉnh tên, mã, số câu và quy tắc tính điểm cho dạng bài này.</div>
                            </div>
                            <div class="qb-mondai-stats">
                                <span class="qb-mondai-stat"><i class="fa fa-question-circle-o"></i> ${escapeHtml(mondai.question_count || 0)} câu</span>
                                <span class="qb-mondai-stat"><i class="fa fa-calculator"></i> ${escapeHtml(mondai.total_score || 0)} điểm</span>
                                <span class="qb-mondai-stat"><i class="fa fa-sliders"></i> ${escapeHtml(scoringModeLabel)}</span>
                            </div>
                        </div>
                        <div class="qb-mondai-grid-top">
                            <div class="qb-field qb-mondai-field">
                                <label class="qb-label">Tên Mondai</label>
                                <input type="text" class="qb-input" value="${escapeAttr(mondai.mondai_name || '')}" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'mondai_name', this.value)">
                            </div>
                            <div class="qb-field qb-mondai-field">
                                <label class="qb-label">Mã dạng bài</label>
                                <input type="text" class="qb-input" value="${escapeAttr(mondai.mondai_code || '')}" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'mondai_code', this.value)">
                            </div>
                        </div>
                        <div class="qb-mondai-grid-bottom">
                            <div class="qb-field qb-mondai-field">
                                <label class="qb-label">Số câu hỏi</label>
                                <input type="number" min="0" class="qb-input" value="${escapeAttr(mondai.question_count || 0)}" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'question_count', this.value)">
                            </div>
                            <div class="qb-field qb-mondai-field">
                                <label class="qb-label">Tính điểm</label>
                                <select class="qb-select" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'scoring_mode', this.value)">
                                    <option value="uniform" ${uniformSelected}>Điểm đều</option>
                                    <option value="custom" ${customSelected}>Tùy chọn câu</option>
                                </select>
                            </div>
                            <div class="qb-field qb-mondai-field" style="${pointsDisplay}" id="points_per_q_field_${sectionIndex}_${mIndex}">
                                <label class="qb-label">Điểm / câu</label>
                                <input type="number" min="0" step="0.001" class="qb-input" id="mondai_points_per_question_${sectionIndex}_${mIndex}" value="${escapeAttr(mondai.points_per_question || 1.00)}" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'points_per_question', this.value)">
                            </div>
                            <div class="qb-field qb-mondai-field">
                                <label class="qb-label">Tổng điểm</label>
                                <input type="number" min="0" step="0.5" class="qb-input" id="mondai_total_score_${sectionIndex}_${mIndex}" value="${escapeAttr(mondai.total_score || 0.00)}" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'total_score', this.value)">
                            </div>
                            ${isJftFramework() ? window.JftExamConfig.pointsField(mondai, sectionIndex, mIndex, 'updateMondaiField') : ''}
                            <div class="qb-field qb-mondai-field qb-mondai-field-full">
                                <label class="qb-label">Mô tả hiển thị trước Mondai</label>
                                <textarea class="qb-textarea" style="min-height:88px" onchange="updateMondaiField(${sectionIndex}, ${mIndex}, 'instructions', this.value)">${escapeHtml(mondai.instructions || '')}</textarea>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        html += `
                </div>
            </div>
        `;
        return html;
    }

    window.addMondai = function(sectionIndex) {
        if (!sectionState[sectionIndex]) return;
        if (!sectionState[sectionIndex].mondais) {
            sectionState[sectionIndex].mondais = [];
        }
        const mIndex = sectionState[sectionIndex].mondais.length + 1;
        sectionState[sectionIndex].mondais.push({
            mondai_name: 'Mondai ' + mIndex,
            mondai_code: 'mondai_' + mIndex,
            scoring_mode: 'uniform',
            points_per_question: 1,
            total_score: 5,
            question_count: 5,
            instructions: ''
        });
        renderSections();
    };

    window.removeMondai = function(sectionIndex, mIndex) {
        if (!sectionState[sectionIndex] || !sectionState[sectionIndex].mondais) return;
        sectionState[sectionIndex].mondais.splice(mIndex, 1);
        renderSections();
    };

    window.updateMondaiField = function(sectionIndex, mIndex, field, value) {
        if (!sectionState[sectionIndex] || !sectionState[sectionIndex].mondais || !sectionState[sectionIndex].mondais[mIndex]) return;
        const mondai = sectionState[sectionIndex].mondais[mIndex];

        if (field.startsWith('question_point_')) {
            window.JftExamConfig.updatePoint(mondai, field, value);
        } else if (field === 'question_count') {
            mondai.question_count = parseInt(value, 10) || 0;
            if (mondai.scoring_mode === 'uniform') {
                mondai.total_score = mondai.question_count * mondai.points_per_question;
            }
        } else if (field === 'points_per_question') {
            mondai.points_per_question = parseFloat(value) || 0;
            if (mondai.scoring_mode === 'uniform') {
                mondai.total_score = mondai.question_count * mondai.points_per_question;
            }
        } else if (field === 'total_score') {
            mondai.total_score = parseFloat(value) || 0;
            if (mondai.scoring_mode === 'uniform' && mondai.question_count > 0) {
                mondai.points_per_question = Math.round(((mondai.total_score / mondai.question_count) + Number.EPSILON) * 1000) / 1000;
            }
        } else if (field === 'scoring_mode') {
            mondai.scoring_mode = value;
        } else {
            mondai[field] = value;
        }

        if (isJftFramework() && mondai.scoring_mode === 'custom') {
            if (field === 'total_score') mondai.question_points = [];
            window.JftExamConfig.pointsField(mondai, sectionIndex, mIndex, 'updateMondaiField');
            sectionState[sectionIndex].section_score = Math.round(sectionState[sectionIndex].mondais.reduce((sum, item) => sum + Number(item.total_score || 0), 0) * 100) / 100;
        }
        syncDerivedFromSections();
        syncMondaiFieldDisplay(sectionIndex, mIndex);
        if (isJftFramework() && (field === 'scoring_mode' || field === 'question_count' || field === 'total_score' || field.startsWith('question_point_'))) renderSections();
        updateHealthChecklist();
    };

    function syncMondaiFieldDisplay(sectionIndex, mIndex) {
        const mondai = sectionState[sectionIndex]?.mondais?.[mIndex];

        if (!mondai) {
            return;
        }

        const pointsField = $('points_per_q_field_' + sectionIndex + '_' + mIndex);
        const pointsInput = $('mondai_points_per_question_' + sectionIndex + '_' + mIndex);
        const totalInput = $('mondai_total_score_' + sectionIndex + '_' + mIndex);

        if (pointsField) {
            pointsField.style.display = (mondai.scoring_mode || 'uniform') === 'uniform' ? '' : 'none';
        }

        if (pointsInput && document.activeElement !== pointsInput) {
            pointsInput.value = formatThresholdNumber(mondai.points_per_question || 0);
        }

        if (totalInput && document.activeElement !== totalInput) {
            totalInput.value = formatThresholdNumber(mondai.total_score || 0);
        }
    }

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function escapeAttr(value) {
        return escapeHtml(value);
    }

    const QUESTION_TYPE_CHOICES = [
        { value: 'CHON_MOT', label: '1 đáp án đúng', bucket: 'objective' },
        { value: 'CHON_NHIEU', label: 'Nhiều đáp án đúng', bucket: 'objective' },
        { value: 'DUNG_SAI', label: 'Đúng / Sai', bucket: 'objective' },
        { value: 'NOI', label: 'Câu hỏi nối', bucket: 'objective' },
        { value: 'DIEN_KHYET', label: 'Điền chỗ trống', bucket: 'objective' },
        { value: 'KEO_THA', label: 'Kéo thả', bucket: 'objective' },
        { value: 'KEO_THA_CHU', label: 'Sắp xếp câu / từ', bucket: 'objective' },
        { value: 'CHON_TU_DROP', label: 'Dropdown từ', bucket: 'objective' },
        { value: 'VUNG_NONG', label: 'Hotspot', bucket: 'objective' },
        { value: 'AUDIO_CHON_TRANH', label: 'Nghe audio chọn tranh', bucket: 'objective' },
        { value: 'AUDIO_TRAC_NGHIEM', label: 'Nghe audio chọn câu trắc nghiệm', bucket: 'objective' },
        { value: 'DOC_DOAN_TRAC_NGHIEM', label: 'Đọc đoạn văn + trắc nghiệm', bucket: 'objective' },
        { value: 'TL_NGAN', label: 'Tự luận ngắn', bucket: 'manual' },
        { value: 'TL_DAI', label: 'Tự luận dài', bucket: 'manual' },
        { value: 'DICH_CAU', label: 'Dịch câu', bucket: 'manual' },
        { value: 'DICH_DOAN', label: 'Dịch đoạn', bucket: 'manual' },
        { value: 'VIET_LAI_CAU', label: 'Viết lại câu', bucket: 'manual' },
        { value: 'TAI_FILE', label: 'Tải file', bucket: 'manual' },
        { value: 'GHI_AM', label: 'Ghi âm', bucket: 'manual' }
    ];
    const QUESTION_TYPE_LABELS = QUESTION_TYPE_CHOICES.reduce((acc, item) => {
        acc[item.value] = item.label;
        return acc;
    }, {});
    const DEFAULT_TYPES_BY_BUCKET = {
        objective: ['CHON_MOT'],
        manual: ['TL_NGAN']
    };

    function getQuestionTypeChoicesForBucket(bucket) {
        return QUESTION_TYPE_CHOICES.filter((choice) => choice.bucket === (bucket || 'objective'));
    }

    function sanitizeQuestionTypesForBucket(bucket, rawTypes) {
        const allowedValues = getQuestionTypeChoicesForBucket(bucket).map((choice) => choice.value);
        const filtered = normalizeQuestionTypesInput(rawTypes).filter((type) => allowedValues.includes(type));

        if (filtered.length > 0) {
            return filtered;
        }

        return [...(DEFAULT_TYPES_BY_BUCKET[bucket] || DEFAULT_TYPES_BY_BUCKET.objective)];
    }

    function renderQuestionTypePicker(index, selectedTypes) {
        const bucket = sectionState[index]?.question_bucket || 'objective';
        const selected = sanitizeQuestionTypesForBucket(bucket, selectedTypes);

        return getQuestionTypeChoicesForBucket(bucket).map((choice) => `
            <label class="qb-type-chip ${selected.includes(choice.value) ? 'is-active' : ''}" title="${escapeHtml(choice.value)}">
                <input type="checkbox" ${selected.includes(choice.value) ? 'checked' : ''} onchange="toggleSectionQuestionType(${index}, '${choice.value}', this.checked)">
                <span class="qb-type-chip-text">
                    <span class="qb-type-chip-title">${escapeHtml(choice.label)}</span>
                </span>
            </label>
        `).join('');
    }

    function formatQuestionTypesSummary(rawValue) {
        const values = normalizeQuestionTypesInput(rawValue);

        if (values.length === 0) return 'chưa cấu hình';

        return values.map((item) => QUESTION_TYPE_LABELS[item] || item).join(', ');
    }

    function normalizeQuestionTypesInput(rawValue) {
        if (Array.isArray(rawValue)) {
            return rawValue.map(item => String(item).trim().toUpperCase()).filter(Boolean);
        }

        return String(rawValue || '')
            .split(/[\n,|]+/)
            .map(item => item.trim().toUpperCase())
            .filter(Boolean);
    }

    function getLanguageSuggestedSections(language, framework, level) {
        if (language === 'ja' && framework === JFT_FRAMEWORK_CODE) {
            return JFT_SECTION_TEMPLATE;
        }

        const languageMap = SUGGESTED_STRUCTURES.language_exam[language] || {};
        const normalizedLevel = String(level || '').trim().toLowerCase();

        if (!normalizedLevel) {
            return languageMap[framework] || languageMap.internal_standard || [];
        }

        if (language === 'ko' && framework === 'topik_like') {
            if (normalizedLevel === 'topik1') {
                return [
                    { section_code: 'topik_listening', section_name: 'TOPIK I - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 14, section_score: 5, duration_minutes: 18, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'TOPIK I chỉ gồm phần nghe hiểu cơ bản.' },
                        { section_code: 'topik_reading', section_name: 'TOPIK I - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 16, section_score: 5, duration_minutes: 22, question_types: ['CHON_MOT', 'NOI', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu, hoàn thành đoạn và sắp xếp thứ tự câu theo TOPIK I.' }
                ];
            }

            return [
                { section_code: 'topik_listening', section_name: 'TOPIK II - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 18, section_score: 3, duration_minutes: 20, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format TOPIK II.' },
                { section_code: 'topik_writing', section_name: 'TOPIK II - Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 3, duration_minutes: 25, question_types: ['TL_NGAN', 'TL_DAI'], instructions: 'Viết câu ngắn và đoạn văn theo format TOPIK II.' },
                { section_code: 'topik_reading', section_name: 'TOPIK II - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 18, section_score: 4, duration_minutes: 25, question_types: ['CHON_MOT', 'NOI', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu, chèn câu và sắp xếp thứ tự câu theo TOPIK II.' }
            ];
        }

        if (language === 'zh' && framework === 'hsk_like') {
            if (['hsk1', 'hsk2'].includes(normalizedLevel)) {
                return [
                    { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: normalizedLevel === 'hsk1' ? 20 : 35, section_score: 5, duration_minutes: normalizedLevel === 'hsk1' ? 15 : 25, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'HSK 1-2 tập trung nghe câu ngắn, hội thoại ngắn và chọn tranh/đáp án.' },
                    { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: normalizedLevel === 'hsk1' ? 20 : 25, section_score: 5, duration_minutes: normalizedLevel === 'hsk1' ? 17 : 22, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'HSK 1-2 chỉ gồm đọc hiểu và ghép nối cơ bản.' }
                ];
            }

            if (['hsk3', 'hsk4'].includes(normalizedLevel)) {
                return [
                    { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: normalizedLevel === 'hsk3' ? 40 : 45, section_score: 4, duration_minutes: normalizedLevel === 'hsk3' ? 35 : 30, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format HSK ' + normalizedLevel.replace('hsk', '') + '.' },
                    { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: normalizedLevel === 'hsk3' ? 30 : 40, section_score: 3, duration_minutes: normalizedLevel === 'hsk3' ? 30 : 40, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu theo format HSK ' + normalizedLevel.replace('hsk', '') + '.' },
                    { section_code: 'hsk_writing', section_name: 'HSK - Viết cấu trúc', skill_code: 'writing', question_bucket: 'objective', question_count: normalizedLevel === 'hsk3' ? 10 : 15, section_score: 3, duration_minutes: normalizedLevel === 'hsk3' ? 15 : 25, question_types: ['KEO_THA_CHU', 'DIEN_KHYET', 'CHON_TU_DROP'], instructions: 'Sắp xếp từ thành câu và điền chữ/điền từ theo format HSK ' + normalizedLevel.replace('hsk', '') + '.' }
                ];
            }

            return [
                { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: normalizedLevel === 'hsk6' ? 50 : 45, section_score: 3, duration_minutes: normalizedLevel === 'hsk6' ? 35 : 30, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format HSK bậc cao.' },
                { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: normalizedLevel === 'hsk6' ? 50 : 45, section_score: 3, duration_minutes: normalizedLevel === 'hsk6' ? 50 : 45, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu theo format HSK bậc cao.' },
                { section_code: 'hsk_writing', section_name: 'HSK - Viết tự do', skill_code: 'writing', question_bucket: 'manual', question_count: normalizedLevel === 'hsk6' ? 1 : 2, section_score: 4, duration_minutes: normalizedLevel === 'hsk6' ? 45 : 40, question_types: ['VIET_LAI_CAU', 'TL_NGAN', 'TL_DAI'], instructions: 'Viết câu/đoạn hoặc tóm tắt theo format HSK bậc cao.' }
            ];
        }

        if (language === 'ja' && framework === 'jlpt_like') {
            if (normalizedLevel === 'n5') {
                return [
                    {
                        section_code: 'jlpt_moji_goi',
                        section_name: 'Chữ - Từ vựng',
                        skill_code: 'vocabulary',
                        question_bucket: 'objective',
                        question_count: 35,
                        section_score: 60,
                        duration_minutes: 25,
                        question_types: ['CHON_MOT'],
                        instructions: 'Chữ Hán, từ vựng và cách đọc.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 18, question_count: 12 },
                            { mondai_name: 'Mondai 2: Cách viết chữ Hán', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 12, question_count: 8 },
                            { mondai_name: 'Mondai 3: Điền từ ngữ cảnh', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.8, total_score: 18, question_count: 10 },
                            { mondai_name: 'Mondai 4: Tìm từ đồng nghĩa', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 }
                        ]
                    },
                    {
                        section_code: 'jlpt_bunpou_dokkai',
                        section_name: 'Ngữ pháp - Đọc hiểu',
                        skill_code: 'reading',
                        question_bucket: 'objective',
                        question_count: 30,
                        section_score: 60,
                        duration_minutes: 50,
                        question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                        instructions: 'Ngữ pháp và đọc hiểu.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Ngữ pháp trong câu', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.25, total_score: 20, question_count: 16 },
                            { mondai_name: 'Mondai 2: Tổ chức câu', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 3: Ngữ pháp đoạn văn', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 4: Đọc hiểu đoạn ngắn/trung', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 4, total_score: 12, question_count: 3 },
                            { mondai_name: 'Mondai 5: Tìm kiếm thông tin', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 8, total_score: 8, question_count: 1 }
                        ]
                    },
                    {
                        section_code: 'jlpt_choukai',
                        section_name: 'Nghe hiểu',
                        skill_code: 'listening',
                        question_bucket: 'objective',
                        question_count: 24,
                        section_score: 60,
                        duration_minutes: 30,
                        question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                        instructions: 'Nghe hiểu hội thoại ngắn.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.57, total_score: 18, question_count: 7 },
                            { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 },
                            { mondai_name: 'Mondai 3: Nghe diễn đạt lời nói', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                            { mondai_name: 'Mondai 4: Nghe phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 }
                        ]
                    }
                ];
            }

            if (normalizedLevel === 'n4') {
                return [
                    {
                        section_code: 'jlpt_moji_goi',
                        section_name: 'Chữ - Từ vựng',
                        skill_code: 'vocabulary',
                        question_bucket: 'objective',
                        question_count: 35,
                        section_score: 60,
                        duration_minutes: 30,
                        question_types: ['CHON_MOT'],
                        instructions: 'Chữ Hán, từ vựng và cách đọc.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 15, question_count: 9 },
                            { mondai_name: 'Mondai 2: Cách viết chữ Hán', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                            { mondai_name: 'Mondai 3: Điền từ ngữ cảnh', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 15, question_count: 10 },
                            { mondai_name: 'Mondai 4: Tìm từ đồng nghĩa', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 5: Cách dùng từ', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 }
                        ]
                    },
                    {
                        section_code: 'jlpt_bunpou_dokkai',
                        section_name: 'Ngữ pháp - Đọc hiểu',
                        skill_code: 'reading',
                        question_bucket: 'objective',
                        question_count: 29,
                        section_score: 60,
                        duration_minutes: 60,
                        question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                        instructions: 'Ngữ pháp và đọc hiểu.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Ngữ pháp trong câu', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.33, total_score: 20, question_count: 15 },
                            { mondai_name: 'Mondai 2: Tổ chức câu', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 3: Ngữ pháp đoạn văn', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 4: Đọc hiểu đoạn ngắn/trung', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 4, total_score: 12, question_count: 3 },
                            { mondai_name: 'Mondai 5: Tìm kiếm thông tin', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 8, total_score: 8, question_count: 1 }
                        ]
                    },
                    {
                        section_code: 'jlpt_choukai',
                        section_name: 'Nghe hiểu',
                        skill_code: 'listening',
                        question_bucket: 'objective',
                        question_count: 28,
                        section_score: 60,
                        duration_minutes: 35,
                        question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                        instructions: 'Nghe hiểu hội thoại ngắn.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2, total_score: 16, question_count: 8 },
                            { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 14, question_count: 7 },
                            { mondai_name: 'Mondai 3: Nghe diễn đạt lời nói', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                            { mondai_name: 'Mondai 4: Nghe phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2.25, total_score: 18, question_count: 8 }
                        ]
                    }
                ];
            }

            if (normalizedLevel === 'n3') {
                return [
                    {
                        section_code: 'jlpt_moji_goi',
                        section_name: 'Chữ - Từ vựng',
                        skill_code: 'vocabulary',
                        question_bucket: 'objective',
                        question_count: 40,
                        section_score: 60,
                        duration_minutes: 30,
                        question_types: ['CHON_MOT'],
                        instructions: 'Từ vựng / Chữ Hán N3.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1, total_score: 8, question_count: 8 },
                            { mondai_name: 'Mondai 2: Cách viết chữ Hán', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1, total_score: 6, question_count: 6 },
                            { mondai_name: 'Mondai 3: Cấu tạo từ', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 4: Điền từ ngữ cảnh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 22, question_count: 11 },
                            { mondai_name: 'Mondai 5: Đồng nghĩa', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.4, total_score: 7, question_count: 5 },
                            { mondai_name: 'Mondai 6: Cách dùng từ', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 1.4, total_score: 7, question_count: 5 }
                        ]
                    },
                    {
                        section_code: 'jlpt_bunpou_dokkai',
                        section_name: 'Ngữ pháp - Đọc hiểu',
                        skill_code: 'reading',
                        question_bucket: 'objective',
                        question_count: 34,
                        section_score: 60,
                        duration_minutes: 70,
                        question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                        instructions: 'Ngữ pháp và Đọc hiểu N3.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Ngữ pháp trong câu', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1, total_score: 13, question_count: 13 },
                            { mondai_name: 'Mondai 2: Tổ chức câu', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 3: Ngữ pháp đoạn văn', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.75, total_score: 7, question_count: 4 },
                            { mondai_name: 'Mondai 4: Đọc hiểu đoạn ngắn', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 3, total_score: 12, question_count: 4 },
                            { mondai_name: 'Mondai 5: Đọc hiểu đoạn trung', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 2, total_score: 12, question_count: 6 },
                            { mondai_name: 'Mondai 6: Tìm kiếm thông tin', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 3, total_score: 6, question_count: 2 }
                        ]
                    },
                    {
                        section_code: 'jlpt_choukai',
                        section_name: 'Nghe hiểu',
                        skill_code: 'listening',
                        question_bucket: 'objective',
                        question_count: 28,
                        section_score: 60,
                        duration_minutes: 40,
                        question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                        instructions: 'Nghe hiểu N3.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 },
                            { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 },
                            { mondai_name: 'Mondai 3: Nghe hiểu khái quát', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 3, total_score: 9, question_count: 3 },
                            { mondai_name: 'Mondai 4: Nghe diễn đạt lời nói', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 8, question_count: 4 },
                            { mondai_name: 'Mondai 5: Nghe phản xạ nhanh', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.44, total_score: 13, question_count: 9 }
                        ]
                    }
                ];
            }

            if (normalizedLevel === 'n2') {
                return [
                    {
                        section_code: 'jlpt_knowledge_reading',
                        section_name: 'Kiến thức ngôn ngữ & Đọc hiểu',
                        skill_code: 'reading',
                        question_bucket: 'objective',
                        question_count: 76,
                        section_score: 120,
                        duration_minutes: 105,
                        question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                        instructions: 'Gộp Từ vựng, Ngữ pháp và Đọc hiểu thành một phần chung.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 2: Tìm từ ngữ cảnh', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.43, total_score: 10, question_count: 7 },
                            { mondai_name: 'Mondai 3: Đồng nghĩa', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 4: Cách dùng từ', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 5: Ngữ pháp trong câu', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.25, total_score: 15, question_count: 12 },
                            { mondai_name: 'Mondai 6: Tổ chức câu', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 7: Ngữ pháp đoạn văn', mondai_code: 'mondai_7', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 8: Đọc hiểu ngắn', mondai_code: 'mondai_8', scoring_mode: 'uniform', points_per_question: 1.111, total_score: 10, question_count: 9 },
                            { mondai_name: 'Mondai 9: Đọc hiểu trung', mondai_code: 'mondai_9', scoring_mode: 'uniform', points_per_question: 1.364, total_score: 15, question_count: 11 },
                            { mondai_name: 'Mondai 10: Đọc hiểu so sánh', mondai_code: 'mondai_10', scoring_mode: 'uniform', points_per_question: 4, total_score: 8, question_count: 2 },
                            { mondai_name: 'Mondai 11: Đọc hiểu dài', mondai_code: 'mondai_11', scoring_mode: 'uniform', points_per_question: 1.2, total_score: 6, question_count: 5 },
                            { mondai_name: 'Mondai 12: Tìm kiếm thông tin', mondai_code: 'mondai_12', scoring_mode: 'uniform', points_per_question: 1.2, total_score: 6, question_count: 5 }
                        ]
                    },
                    {
                        section_code: 'jlpt_choukai',
                        section_name: 'Nghe hiểu',
                        skill_code: 'listening',
                        question_bucket: 'objective',
                        question_count: 31,
                        section_score: 60,
                        duration_minutes: 50,
                        question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                        instructions: 'Nghe hiểu N2.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                            { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 12, question_count: 6 },
                            { mondai_name: 'Mondai 3: Nghe hiểu khái quát', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                            { mondai_name: 'Mondai 4: Phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 1.09, total_score: 12, question_count: 11 },
                            { mondai_name: 'Mondai 5: Nghe hiểu tổng hợp', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 3, total_score: 12, question_count: 4 }
                        ]
                    }
                ];
            }

            if (normalizedLevel === 'n1') {
                return [
                    {
                        section_code: 'jlpt_knowledge_reading',
                        section_name: 'Kiến thức ngôn ngữ & Đọc hiểu',
                        skill_code: 'reading',
                        question_bucket: 'objective',
                        question_count: 71,
                        section_score: 120,
                        duration_minutes: 110,
                        question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                        instructions: 'Gộp Từ vựng, Ngữ pháp và Đọc hiểu thành một phần chung.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                            { mondai_name: 'Mondai 2: Tìm từ ngữ cảnh', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.43, total_score: 10, question_count: 7 },
                            { mondai_name: 'Mondai 3: Đồng nghĩa', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                            { mondai_name: 'Mondai 4: Cách dùng từ', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                            { mondai_name: 'Mondai 5: Ngữ pháp trong câu', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 15, question_count: 10 },
                            { mondai_name: 'Mondai 6: Tổ chức câu', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 7: Ngữ pháp đoạn văn', mondai_code: 'mondai_7', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 8: Đọc hiểu ngắn', mondai_code: 'mondai_8', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                            { mondai_name: 'Mondai 9: Đọc hiểu trung', mondai_code: 'mondai_9', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 15, question_count: 10 },
                            { mondai_name: 'Mondai 10: Đọc hiểu so sánh', mondai_code: 'mondai_10', scoring_mode: 'uniform', points_per_question: 2.667, total_score: 8, question_count: 3 },
                            { mondai_name: 'Mondai 11: Đọc hiểu dài', mondai_code: 'mondai_11', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 6, question_count: 4 },
                            { mondai_name: 'Mondai 12: Tìm kiếm thông tin', mondai_code: 'mondai_12', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 6, question_count: 4 }
                        ]
                    },
                    {
                        section_code: 'jlpt_choukai',
                        section_name: 'Nghe hiểu',
                        skill_code: 'listening',
                        question_bucket: 'objective',
                        question_count: 31,
                        section_score: 60,
                        duration_minutes: 60,
                        question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                        instructions: 'Nghe hiểu N1.',
                        mondais: [
                            { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                            { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 12, question_count: 6 },
                            { mondai_name: 'Mondai 3: Nghe hiểu khái quát', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                            { mondai_name: 'Mondai 4: Phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 1.09, total_score: 12, question_count: 11 },
                            { mondai_name: 'Mondai 5: Nghe hiểu tổng hợp', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 3, total_score: 12, question_count: 4 }
                        ]
                    }
                ];
            }
        }

        return languageMap[framework] || languageMap.internal_standard || [];
    }

    function getSuggestedSections() {
        const mode = examModeSelect.value;
        const examType = typeSelect.value || 'multiple_choice';
        const language = languageCodeSelect.value;
        const framework = frameworkCodeSelect.value;
        const level = levelCodeSelect.value;

        if (mode === 'basic_quiz') {
            return JSON.parse(JSON.stringify(SUGGESTED_STRUCTURES.basic_quiz));
        }

        if (mode === 'standard_exam') {
            return JSON.parse(JSON.stringify(SUGGESTED_STRUCTURES.standard_exam[examType] || SUGGESTED_STRUCTURES.standard_exam.mixed));
        }

        if (mode === 'language_exam') {
            return JSON.parse(JSON.stringify(getLanguageSuggestedSections(language, framework, level)));
        }

        if (mode === 'advanced_custom') {
            return sectionState.length ? JSON.parse(JSON.stringify(sectionState)) : [];
        }

        return [];
    }

    window.loadSuggestedSections = function () {
        const suggested = getSuggestedSections();

        if (suggested.length === 0) {
            sectionState = [];
        } else {
            sectionState = suggested.map((section, index) => ({
                section_code: section.section_code || ('section_' + (index + 1)),
                section_name: section.section_name || ('Phần ' + (index + 1)),
                skill_code: section.skill_code || 'general',
                question_bucket: section.question_bucket || 'objective',
                question_count: section.question_count || 1,
                pass_question_count: section.pass_question_count || 0,
                section_score: section.section_score || 1,
                correct_points: (section.correct_points !== undefined && section.correct_points !== null) ? section.correct_points : '',
                wrong_points: (section.wrong_points !== undefined && section.wrong_points !== null) ? section.wrong_points : 0,
                duration_minutes: section.duration_minutes || '',
                prompt_language_code: section.prompt_language_code || '',
                language_code: languageCodeSelect.value || '',
                question_types: normalizeQuestionTypesInput(section.question_types || []),
                instructions: section.instructions || '',
                selection_rules: section.selection_rules || null,
                mondais: section.mondais || []
            }));
        }

        renderSections();
    };

    window.addSectionRow = function (payload = null) {
        const index = sectionState.length + 1;

        sectionState.push({
            section_code: (payload && payload.section_code) || ('section_' + index),
            section_name: (payload && payload.section_name) || ('Phần ' + index),
            skill_code: (payload && payload.skill_code) || 'general',
            question_bucket: (payload && payload.question_bucket) || 'objective',
            question_count: (payload && payload.question_count) || 1,
            pass_question_count: (payload && payload.pass_question_count) || 0,
            section_score: (payload && payload.section_score) || 1,
            correct_points: (payload && payload.correct_points !== undefined && payload.correct_points !== null) ? payload.correct_points : '',
            wrong_points: (payload && payload.wrong_points !== undefined && payload.wrong_points !== null) ? payload.wrong_points : 0,
            duration_minutes: (payload && payload.duration_minutes) || '',
            prompt_language_code: (payload && payload.prompt_language_code) || '',
            language_code: (payload && payload.language_code) || languageCodeSelect.value || '',
            question_types: normalizeQuestionTypesInput((payload && payload.question_types) || 'CHON_MOT'),
            instructions: (payload && payload.instructions) || '',
            selection_rules: (payload && payload.selection_rules) || null,
            mondais: (payload && payload.mondais) || []
        });

        renderSections();
    };

    window.removeSectionRow = function (index) {
        sectionState.splice(index, 1);
        renderSections();
    };

    window.updateSectionField = function (index, field, value) {
        if (!sectionState[index]) return;

        if (field === 'question_types') {
            sectionState[index][field] = normalizeQuestionTypesInput(value);
        } else if (field === 'question_bucket') {
            sectionState[index][field] = value;
            sectionState[index].question_types = sanitizeQuestionTypesForBucket(value, sectionState[index].question_types || []);
            if (value !== 'objective') {
                sectionState[index].pass_question_count = 0;
            }
        } else if (field === 'skill_code') {
            sectionState[index][field] = value;

            if (['speaking', 'writing'].includes(value)) {
                sectionState[index].question_bucket = 'manual';
                sectionState[index].question_types = sanitizeQuestionTypesForBucket('manual', sectionState[index].question_types || []);
                sectionState[index].pass_question_count = 0;
            }
        } else if (field === 'pass_question_count') {
            const maxQuestions = parseInt(sectionState[index].question_count, 10) || 0;
            sectionState[index][field] = value === '' ? 0 : Math.max(0, Math.min(maxQuestions, parseInt(value, 10) || 0));
        } else if (field === 'correct_points') {
            const pts = value === '' ? '' : Math.max(0, parseFloat(value) || 0);
            sectionState[index].correct_points = pts;
            const count = parseInt(sectionState[index].question_count, 10) || 0;

            if (pts !== '' && pts >= 0 && count > 0) {
                sectionState[index].section_score = Math.round((pts * count) * 100) / 100;
            }
        } else if (field === 'wrong_points') {
            sectionState[index].wrong_points = value === '' ? 0 : Math.max(0, parseFloat(value) || 0);
        } else if (field === 'section_score') {
            const score = value === '' ? '' : Math.max(0, parseFloat(value) || 0);
            sectionState[index].section_score = score;
            const count = parseInt(sectionState[index].question_count, 10) || 0;

            if (score !== '' && count > 0) {
                sectionState[index].correct_points = Math.round(((score / count) + Number.EPSILON) * 100) / 100;
            }
        } else if (['question_count', 'duration_minutes'].includes(field)) {
            sectionState[index][field] = value === '' ? '' : Math.max(0, parseInt(value, 10) || 0);

            if (field === 'question_count') {
                const count = parseInt(sectionState[index].question_count, 10) || 0;
                sectionState[index].pass_question_count = Math.min(
                    parseInt(sectionState[index].pass_question_count, 10) || 0,
                    count
                );
                const customCorrect = parseFloat(sectionState[index].correct_points);

                if (!isNaN(customCorrect) && customCorrect >= 0) {
                    sectionState[index].section_score = Math.round((customCorrect * count) * 100) / 100;
                } else if (count > 0 && parseFloat(sectionState[index].section_score) > 0) {
                    sectionState[index].correct_points = Math.round(((parseFloat(sectionState[index].section_score) / count) + Number.EPSILON) * 100) / 100;
                }
            }
        } else {
            sectionState[index][field] = value;
        }

        if (field === 'section_name' && !sectionState[index].section_code) {
            sectionState[index].section_code = String(value || '')
                .toLowerCase()
                .replace(/[^\w]+/g, '_')
                .replace(/^_+|_+$/g, '') || ('section_' + (index + 1));
        }

        renderSections();
    };

    window.toggleSectionQuestionType = function (index, questionType, checked) {
        if (!sectionState[index]) return;

        const bucket = sectionState[index].question_bucket || 'objective';
        const nextTypes = sanitizeQuestionTypesForBucket(bucket, sectionState[index].question_types || []);
        const exists = nextTypes.includes(questionType);

        if (checked && !exists) nextTypes.push(questionType);

        if (!checked && exists) sectionState[index].question_types = sanitizeQuestionTypesForBucket(bucket, nextTypes.filter(type => type !== questionType));
        else sectionState[index].question_types = sanitizeQuestionTypesForBucket(bucket, nextTypes);

        renderSections();
    };

    function hydrateSectionsFromOldInput() {
        const raw = @json(old('sections_json', isset($initialEditSections) ? json_encode($initialEditSections, JSON_UNESCAPED_UNICODE) : null));

        if (!raw) return false;

        try {
            const parsed = JSON.parse(raw);

            if (Array.isArray(parsed) && parsed.length) {
                sectionState = parsed.map((section, index) => ({
                    section_code: section.section_code || ('section_' + (index + 1)),
                    section_name: section.section_name || ('Phần ' + (index + 1)),
                    skill_code: section.skill_code || 'general',
                    question_bucket: section.question_bucket || 'objective',
                    question_count: section.question_count || 1,
                    pass_question_count: section.pass_question_count || 0,
                    section_score: section.section_score || 1,
                    correct_points: (section.correct_points !== undefined && section.correct_points !== null) ? section.correct_points : '',
                    wrong_points: (section.wrong_points !== undefined && section.wrong_points !== null) ? section.wrong_points : 0,
                    duration_minutes: section.duration_minutes || '',
                    prompt_language_code: section.prompt_language_code || '',
                    language_code: section.language_code || languageCodeSelect.value || '',
                    question_types: normalizeQuestionTypesInput(section.question_types || []),
                    instructions: section.instructions || '',
                    selection_rules: section.selection_rules || null,
                    mondais: section.mondais || []
                }));

                return true;
            }
        } catch (e) {
        }

        return false;
    }

    function refreshAuthoringModeUI(forceReloadSuggestion = false) {
        syncLanguageMetaUI();
        enforceLanguageExamTypeLock();

        if (forceReloadSuggestion && structureModeSelect.value === 'template') {
            loadSuggestedSections();
            return;
        }

        if (examModeSelect.value === 'language_exam' && !sectionState.length && structureModeSelect.value === 'template') {
            loadSuggestedSections();
        }
    }

    const catSel = $('category_id');

    if (catSel && catSel.value) onCategoryChange(catSel);

    frameworkCodeSelect.setAttribute('data-current', @json(old('framework_code', $exam->framework_code ?? '')));
    levelCodeSelect.setAttribute('data-current', @json(old('level_code', $exam->level_code ?? '')));

    if (passPointsInput && passScoreInput) {
        passPointsInput.dataset.autoPercent = String(parseFloat(passScoreInput.value || '50') || 50);
    }

    if (typeSelect) typeSelect.addEventListener('change', function () {
        if (isLanguageExamStandardStructure()) return;

        updateFields();

        if (structureModeSelect.value === 'template' && ['standard_exam'].includes(examModeSelect.value)) {
            loadSuggestedSections();
        }
    });

    if (totalInput) totalInput.addEventListener('input', updateFields);

    if (passPointsInput) passPointsInput.addEventListener('input', function () {
        passPointsInput.dataset.userTouched = '1';
        validateScores();
        updateSummary();
        updateHealthChecklist();
    });

    if (titleInput) titleInput.addEventListener('input', checkTitle);

    [pctEasyInput, pctMediumInput, pctHardInput].forEach(function (el) {
        if (el) el.addEventListener('input', function () {
            validateDifficultyDistribution();
        });
    });

    [startTimeInput, endTimeInput].forEach(function (el) {
        if (el) el.addEventListener('change', function () {
            validateSchedule();
            updateHealthChecklist();
        });
    });

    [mcCountInput, mcScoreInput, essayCountInput, essayScoreInput].forEach(function (el) {
        if (el) el.addEventListener('input', function () {
            validateScores();
            updateSummary();
            updateHealthChecklist();
        });
    });

    ['duration_minutes', 'max_attempts', 'pass_points'].forEach(function (id) {
        const el = $(id);
        if (el) el.addEventListener('input', updateSummary);
    });

    examModeSelect.addEventListener('change', function () {
        refreshAuthoringModeUI(true);
    });

    structureModeSelect.addEventListener('change', function () {
        if (this.value === 'template') {
            loadSuggestedSections();
        }
    });

    languageCodeSelect.addEventListener('change', function () {
        frameworkCodeSelect.setAttribute('data-current', '');
        levelCodeSelect.setAttribute('data-current', '');
        refreshAuthoringModeUI(true);
    });

    frameworkCodeSelect.addEventListener('change', function () {
        if (isJftFramework()) {
            $('jft_timing_mode').value = 'whole_exam';
            $('duration_minutes').value = 60;
        }

        syncJftLevelSelection();

        if (examModeSelect.value === 'language_exam' && structureModeSelect.value === 'template') {
            loadSuggestedSections();
            return;
        }
        renderSections();
    });

    levelCodeSelect.addEventListener('change', function () {
        if (examModeSelect.value === 'language_exam' && structureModeSelect.value === 'template') {
            loadSuggestedSections();
            return;
        }
        updateHealthChecklist();
    });

    const hydrated = hydrateSectionsFromOldInput();
    syncLanguageMetaUI();

    if (!hydrated && structureModeSelect.value === 'template') {
        loadSuggestedSections();
    } else {
        renderSections();
    }

    renderAuthoringContext();
    updateFields();
    checkTitle();
    validateScores();
    validateDifficultyDistribution();
    validateSchedule();
    updateHealthChecklist();

    document.getElementById('gen_mode_fixed') && document.getElementById('gen_mode_fixed').addEventListener('change', function () {
        renderSections();
    });
    document.getElementById('gen_mode_random') && document.getElementById('gen_mode_random').addEventListener('change', function () {
        renderSections();
    });

    $('examCreateForm').addEventListener('keydown', function (event) {
        if (event.key !== 'Enter') {
            return;
        }

        const target = event.target;

        if (!target || target.tagName === 'TEXTAREA') {
            return;
        }

        if (target.closest('.qb-mondais-container')) {
            event.preventDefault();
            target.blur();
        }
    });

    $('examCreateForm').addEventListener('submit', function (event) {
        syncSectionsToHidden();
        const blockers = syncFormLogicState(true);

        if (blockers.length > 0) {
            event.preventDefault();
            switchTab(window.currentExamCreateTab || 'tab-structure');
        } else {
            if (typeSelect) typeSelect.disabled = false;
            try {
                if (window.BroadcastChannel) {
                    const bc = new BroadcastChannel('vku_data_updates');
                    bc.postMessage({ type: 'item_updated', timestamp: Date.now() });
                }
                
                localStorage.setItem('vku_item_updated', Date.now().toString());
            } catch (err) {}
        }
    });
});
</script>
@if(request('embed') === 'program')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('examCreateForm');
    const submitBtn = document.getElementById('submitBtn');

    if (!form) return;

    form.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;

        event.preventDefault();

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.dataset.originalHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok) {
                        const errors = data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Không thể tạo đề thi.');
                        throw new Error(errors);
                    }

                    return data;
                });
            })
            .then(function (data) {
                if (new URLSearchParams(window.location.search).get('program_exam_new') === '1') {
                    const questionUrl = new URL(data.redirect, window.location.origin);
                    questionUrl.searchParams.set('embed', 'program');
                    questionUrl.searchParams.set('program_exam_new', '1');
                    window.location.assign(questionUrl.toString());
                    return;
                }

                window.parent.postMessage({
                    type: 'program-exam-created',
                    id: data.id,
                    title: data.title,
                    redirect: data.redirect
                }, window.location.origin);
            })
            .catch(function (error) {
                alert(error.message || 'Không thể tạo đề thi.');
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.dataset.originalHtml || '<i class="fa fa-arrow-right"></i> Lưu & Thêm câu hỏi';
                }
            });
    });
});
</script>
@endif
@stop

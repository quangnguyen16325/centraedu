@extends("trungtam.center_sv_master")
@section("page_title", $lhp->ten_lop)
@section("content")
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root {
    --to-primary: var(--primary-color, #0D1830);
    --to-primary-hover: var(--primary-dark, #071026);
    --to-primary-light: rgba(var(--primary-rgb, 13, 24, 48), 0.08);
    --to-success: #10b981;
    --to-success-light: #ecfdf5;
    --to-warning: #f59e0b;
    --to-warning-light: #fffbeb;
    --to-danger: #ef4444;
    --to-danger-light: #fef2f2;
    --to-slate-50: #f8fafc;
    --to-slate-100: #f1f5f9;
    --to-slate-200: #e2e8f0;
    --to-slate-300: #cbd5e1;
    --to-slate-700: #475569;
    --to-slate-800: #1e293b;
    --to-slate-900: #0f172a;
    --to-radius-lg: 16px;
    --to-radius-md: 12px;
    --to-radius-sm: 8px;
    --to-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
    --to-shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
}

.class-detail-container {
    max-width: 100%;
    margin: 0 auto;
    font-family: 'Inter', system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* ── Breadcrumb ── */
.ld-nav {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
}

.ld-nav a {
    color: var(--to-primary);
    text-decoration: none;
    transition: color 0.15s;
}

.ld-nav a:hover {
    color: var(--to-primary-hover);
    text-decoration: underline;
}

/* ── Hero Card ── */
.class-hero-card {
    background: linear-gradient(105deg, var(--primary-dark, #071026), var(--primary-color, #0D1830) 62%, var(--primary-light, #1A2E5A));
    color: #ffffff;
    border-radius: var(--to-radius-lg);
    padding: 30px;
    box-shadow: var(--to-shadow-md);
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    margin-bottom: 24px;
}

.class-hero-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.18) 0%, rgba(99, 102, 241, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}

.class-reservation-note {
    margin: -8px 0 24px;
    padding: 9px 12px;
    border: 1px solid #fde68a;
    border-radius: 8px;
    background: #fffbeb;
    color: #92400e;
    font-size: 13px;
    line-height: 1.4;
}

.class-reservation-note i {
    margin-right: 5px;
}

.hero-left {
    flex: 1;
    min-width: 0;
}

.hero-sub {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #a5b4fc;
    display: inline-block;
    margin-bottom: 8px;
}

.hero-title {
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 16px 0;
    line-height: 1.3;
    color: #ffffff;
}

.hero-meta-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px 24px;
    margin-bottom: 20px;
}

.hero-meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #cbd5e1;
}

.hero-meta-item i {
    color: #818cf8;
    font-size: 14px;
    width: 16px;
    text-align: center;
    flex-shrink: 0;
}

.hero-meta-item strong {
    color: #ffffff;
    font-weight: 600;
}

.hero-progress-section {
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.04);
    padding: 14px 18px;
    border-radius: var(--to-radius-md);
    border: 1px solid rgba(255, 255, 255, 0.08);
    max-width: 500px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-bottom: 6px;
}

.progress-info span {
    color: #cbd5e1;
}

.progress-info strong {
    color: #818cf8;
}

.progress-bar-bg {
    height: 6px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 99px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #6366f1, #a855f7);
    border-radius: 99px;
    transition: width 0.4s ease;
}

.hero-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 16px;
    flex-shrink: 0;
}
.class-company-card{display:grid;grid-template-columns:minmax(300px,.9fr) minmax(0,1.7fr);align-items:center;gap:30px;margin-bottom:24px;padding:20px 24px;border:0;border-radius:18px;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.09);position:relative;overflow:hidden}
.class-company-heading{display:flex;align-items:center;gap:14px;min-width:0;padding-left:2px}.class-company-icon{display:grid;place-items:center;flex:0 0 52px;width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#eef2ff,#ede9fe);color:#4f46e5;font-size:22px}.class-company-label{margin-bottom:3px;color:#6366f1;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}.class-company-name{margin:0;color:var(--to-slate-900);font-size:17px;font-weight:800;line-height:1.35;overflow-wrap:anywhere}.class-company-code{display:block;margin-top:4px;color:#64748b;font-size:11px;font-weight:600}.class-company-details{display:flex;align-items:center;align-content:center;gap:10px 22px;min-width:0;padding-left:28px;border-left:1px solid #e2e8f0;flex-wrap:wrap}.class-company-item{display:flex;align-items:center;gap:8px;min-width:calc(50% - 11px);max-width:100%;color:#52627a;font-size:12px;line-height:1.45}.class-company-item i{display:grid;place-items:center;flex:0 0 26px;width:26px;height:26px;border-radius:8px;background:#eef2ff;color:#4f46e5;font-size:12px;text-align:center}.class-company-item span,.class-company-item a{min-width:0;color:inherit;overflow-wrap:anywhere;text-decoration:none}.class-company-item strong{color:#334155}.class-company-item a:hover{color:#4f46e5;text-decoration:underline}.class-company-description{width:100%;min-width:100%;padding-top:2px;align-items:flex-start}.class-company-description i{margin-top:1px}
@media(max-width:991px){.class-company-card{grid-template-columns:1fr;gap:16px}.class-company-details{padding-left:0;padding-top:16px;border-left:0;border-top:1px solid #e2e8f0}}@media(max-width:767px){.class-company-card{gap:14px;padding:18px}.class-company-icon{flex-basis:46px;width:46px;height:46px;font-size:20px}.class-company-details{display:grid;grid-template-columns:1fr;gap:10px}.class-company-item{min-width:0}}

.class-status-badge {
    padding: 5px 12px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
}

.class-status-badge.badge-active {
    background: rgba(16, 185, 129, 0.15);
    color: #34d399;
    border: 1px solid rgba(16, 185, 129, 0.25);
}

.class-status-badge.badge-completed {
    background: rgba(99, 102, 241, 0.15);
    color: #818cf8;
    border: 1px solid rgba(99, 102, 241, 0.25);
}

.class-status-badge.badge-cancelled {
    background: rgba(239, 68, 68, 0.15);
    color: #f87171;
    border: 1px solid rgba(239, 68, 68, 0.25);
}

.class-status-badge.badge-pending {
    background: rgba(148, 163, 184, 0.15);
    color: #cbd5e1;
    border: 1px solid rgba(148, 163, 184, 0.25);
}

.hero-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn-hero-back {
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.32);
    padding: 10px 18px;
    border-radius: var(--to-radius-md);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.2s;
}

.btn-hero-back:hover {
    background: rgba(255, 255, 255, 0.18);
    color: #ffffff;
}

.btn-hero-enter {
    background: #ffffff;
    color: var(--to-primary);
    padding: 10px 22px;
    border-radius: var(--to-radius-md);
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
    border: 1px solid rgba(255, 255, 255, 0.9);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.22);
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-hero-enter:hover {
    transform: translateY(-1px);
    background: var(--to-primary-light);
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.3);
    color: var(--to-primary);
}

.ld-programs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 6px;
}

.ld-program-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid rgba(255, 255, 255, 0.12);
}

/* ── Layout Grid ── */
.class-layout-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(320px, 1fr);
    gap: 24px;
    align-items: start;
}

.class-layout-grid > .layout-main-col > .jlpt-exam-lb {
    margin: 0 0 24px;
}

@media (max-width: 768px) {
    .class-layout-grid {
        grid-template-columns: 1fr;
    }
}

/* ── Section Cards ── */
.custom-section-card {
    background: #ffffff;
    border-radius: var(--to-radius-lg);
    border: 1px solid var(--to-slate-200);
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--to-shadow);
}

.custom-section-card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.custom-section-card-head h5 {
    margin: 0;
    font-weight: 800;
    font-size: 15px;
    color: var(--to-slate-800);
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ── Curriculum Accordion ── */
.ld-cur-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.ld-cur-item {
    border: 1px solid var(--to-slate-200);
    border-radius: var(--to-radius-md);
    overflow: hidden;
    background: #ffffff;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.ld-cur-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
}

.ld-cur-head {
    padding: 12px 16px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    background: var(--to-slate-50);
    font-size: 13px;
    font-weight: 600;
    transition: background 0.15s, color 0.15s;
}

.ld-cur-head:hover {
    background: var(--to-primary-light);
    color: var(--to-primary);
}

.ld-cur-title {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    color: var(--to-slate-800);
}

.ld-cur-index {
    width: 24px;
    height: 24px;
    border-radius: var(--to-radius-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--to-primary-light);
    color: var(--to-primary);
    font-size: 12px;
    font-weight: 800;
    flex-shrink: 0;
}

.ld-cur-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ld-cur-meta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 600;
}

.ld-cur-count {
    padding: 2px 8px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid var(--to-slate-200);
    color: var(--to-slate-700);
    font-size: 11px;
}

.ld-cur-body {
    display: none;
    padding: 14px 16px;
    font-size: 13px;
    color: var(--to-slate-700);
    background: #ffffff;
    border-top: 1px solid var(--to-slate-100);
    line-height: 1.4;
}

.ld-lesson-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.ld-lesson-row {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    padding: 8px 12px;
    border: 1px solid var(--to-slate-200);
    border-radius: var(--to-radius-sm);
    background: #ffffff;
    transition: all 0.2s;
}

.ld-lesson-row:hover {
    border-color: #bfdbfe;
    background: #fbfdff;
}

.ld-lesson-no {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--to-slate-100);
    color: var(--to-slate-700);
    font-size: 10px;
    font-weight: 800;
    flex-shrink: 0;
}

.ld-lesson-icon {
    width: 24px;
    height: 24px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    flex-shrink: 0;
}

.ld-lesson-icon.video { background: #fee2e2; color: #dc2626; }
.ld-lesson-icon.audio { background: #fce7f3; color: #db2777; }
.ld-lesson-icon.text { background: #e0f2fe; color: #0284c7; }
.ld-lesson-icon.document { background: #ecfdf5; color: #059669; }
.ld-lesson-icon.quiz { background: #fef3c7; color: #d97706; }
.ld-lesson-icon.homework { background: #f3e8ff; color: #7c3aed; }
.ld-lesson-icon.default { background: var(--to-slate-100); color: var(--to-slate-700); }

.ld-lesson-title {
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--to-slate-800);
    font-weight: 500;
}

.ld-cur-empty {
    padding: 10px 12px;
    border-radius: var(--to-radius-sm);
    background: var(--to-slate-50);
    color: var(--to-slate-700);
    white-space: normal;
    border: 1px dashed var(--to-slate-200);
}

/* ── Timeline (Sessions List) ── */
.session-timeline {
    position: relative;
    padding-left: 24px;
    max-height: 480px;
    overflow-y: auto;
    overscroll-behavior: contain;
    scroll-behavior: smooth;
}

.session-quick-nav {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
    margin: -4px 0 14px 0;
    padding: 10px 12px;
    background: var(--to-slate-50);
    border: 1px solid var(--to-slate-200);
    border-radius: var(--to-radius-md);
    position: sticky;
    top: 0;
    z-index: 5;
}

.session-quick-nav-label {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.session-quick-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 11px;
    border-radius: var(--to-radius-sm);
    border: 1px solid var(--to-slate-300);
    background: #ffffff;
    color: var(--to-slate-700);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s;
}

.session-quick-btn:hover {
    border-color: var(--to-primary);
    color: var(--to-primary);
    background: var(--to-primary-light);
}

.session-quick-btn.active {
    border-color: var(--to-primary);
    background: var(--to-primary);
    color: #ffffff;
}

.session-quick-hint {
    font-size: 11px;
    color: #94a3b8;
    margin-left: auto;
}

.session-timeline::before {
    content: '';
    position: absolute;
    left: 4px;
    top: 6px;
    bottom: 6px;
    width: 2px;
    background: var(--to-slate-200);
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-dot {
    position: absolute;
    left: -24px;
    top: 6px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--to-slate-300);
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 1px var(--to-slate-300);
    z-index: 2;
    transition: all 0.2s;
}

.timeline-item.is-live .timeline-dot {
    background: var(--to-warning);
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
    animation: pulse-dot 1.5s infinite;
}

.timeline-item.is-completed .timeline-dot {
    background: var(--to-success);
}

.timeline-item.is-pending .timeline-dot {
    background: var(--to-primary);
}

@keyframes pulse-dot {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}

.timeline-content {
    background: var(--to-slate-50);
    border-radius: var(--to-radius-md);
    padding: 14px 16px;
    border: 1px solid var(--to-slate-200);
    transition: all 0.2s;
}

.timeline-content:hover {
    background: #ffffff;
    border-color: #bfdbfe;
    box-shadow: var(--to-shadow);
}

.timeline-item.quick-target .timeline-content {
    background: #fff7ed;
    border-color: #fdba74;
    box-shadow: 0 8px 20px rgba(251, 146, 60, 0.14);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 4px 10px;
}

.timeline-date {
    font-size: 13px;
    font-weight: 700;
    color: var(--to-slate-800);
    display: flex;
    align-items: center;
    gap: 5px;
}

.timeline-time {
    font-size: 11px;
    color: var(--to-slate-700);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.timeline-session-meta {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 6px 10px;
}

.timeline-mode {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 7px;
    border-radius: 999px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 10px;
    font-weight: 700;
}

.timeline-desc {
    font-size: 12px;
    color: var(--to-slate-700);
    margin: 4px 0 10px 0;
    line-height: 1.4;
}

.timeline-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(0, 0, 0, 0.05);
    flex-wrap: wrap;
    gap: 6px;
}

.badge-live {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: var(--to-warning-light);
    color: #b45309;
    animation: pulse-badge 1.5s infinite;
}

@keyframes pulse-badge {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.65; }
}

.badge-completed {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: var(--to-success-light);
    color: #15803d;
}

.badge-cancelled {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: var(--to-danger-light);
    color: #dc2626;
}

.badge-pending {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: var(--to-slate-100);
    color: #64748b;
}

.btn-join {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: var(--to-radius-sm);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.15s;
    white-space: nowrap;
}

.btn-join.zoom { background: #dbeafe; color: #1d4ed8; }
.btn-join.zoom:hover { background: #bfdbfe; color: #1e40af; }
.btn-join.meet { background: #dcfce7; color: #15803d; }
.btn-join.meet:hover { background: #bbf7d0; color: #166534; }
.btn-join.other { background: var(--to-slate-100); color: var(--to-slate-700); }
.btn-join.other:hover { background: var(--to-slate-200); }
.btn-join.live {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(217,119,6,0.25);
}
.btn-join.live:hover {
    transform: translateY(-0.5px);
    box-shadow: 0 3px 12px rgba(217,119,6,0.35);
    color: #ffffff;
}
.btn-join.recording {
    background: #eef2ff;
    color: #4338ca;
}
.btn-join.recording:hover {
    background: #e0e7ff;
    color: #3730a3;
}
.timeline-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

@media (max-width: 640px) {
    .session-quick-hint {
        width: 100%;
        margin-left: 0;
    }

    .session-quick-btn {
        flex: 1;
        justify-content: center;
    }
}

/* ── Content Tabs & Panels ── */
.ld-content-tabs {
    display: flex;
    gap: 0;
    background: #ffffff;
    border: 1px solid var(--to-slate-200);
    border-bottom: 1px solid var(--to-slate-200);
    border-radius: var(--to-radius-md) var(--to-radius-md) 0 0;
    overflow-x: auto;
}

.ld-content-tab {
    appearance: none;
    border: 0;
    padding: 12px 18px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: all 0.2s;
    white-space: nowrap;
    text-align: center;
    flex: 1;
}

.ld-content-tab:hover {
    color: var(--to-primary);
    background: var(--to-primary-light);
}

.ld-content-tab.active {
    color: var(--to-primary);
    border-bottom-color: var(--to-primary);
    background: var(--to-primary-light);
}

.ld-content-tab .badge-cnt {
    background: #e2e8f0;
    color: #334155;
    font-size: 10px;
    padding: 1px 6px;
    border-radius: 6px;
    margin-left: 4px;
    font-weight: 700;
}

.ld-content-tab.active .badge-cnt {
    background: var(--to-primary-light);
    color: var(--to-primary);
}

.ld-content-panel {
    display: none;
    border: 1px solid var(--to-slate-200);
    border-top: none;
    border-radius: 0 0 var(--to-radius-md) var(--to-radius-md);
    overflow: hidden;
}

.ld-content-panel.active {
    display: block;
}

.ld-doc-table-wrap {
    max-height: 390px;
    overflow-y: auto;
}

.ld-doc-table-wrap::-webkit-scrollbar {
    width: 6px;
}

.ld-doc-table-wrap::-webkit-scrollbar-track {
    background: var(--to-slate-50);
}

.ld-doc-table-wrap::-webkit-scrollbar-thumb {
    background: var(--to-slate-300);
    border-radius: 99px;
}

.ld-doc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.ld-doc-table th {
    text-align: left;
    padding: 14px 16px;
    font-size: 11px;
    color: #475569;
    text-transform: uppercase;
    background: #f8fafc;
    border-bottom: 1.5px solid var(--to-slate-200);
    font-weight: 700;
    letter-spacing: 0.5px;
    position: sticky;
    top: 0;
    z-index: 1;
}

.ld-doc-table td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--to-slate-100);
    color: var(--to-slate-800);
    vertical-align: middle;
}

.ld-doc-table tr:last-child td {
    border-bottom: none;
}

.ld-doc-table tr:hover td {
    background: var(--to-primary-light);
}

.ld-doc-title {
    font-weight: 600;
    color: var(--to-slate-850);
    max-width: 320px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ld-doc-sub {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ld-doc-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 99px;
    font-size: 10px;
    font-weight: 700;
    border: 1px solid transparent;
}

.ld-doc-badge.badge-tests {
    background: var(--to-warning-light);
    color: #b45309;
    border-color: rgba(245, 158, 11, 0.25);
}

.ld-doc-badge.badge-homework {
    background: #f3e8ff;
    color: #6b21a8;
    border-color: rgba(124, 58, 237, 0.2);
}

.ld-doc-badge.badge-lectures {
    background: var(--to-primary-light);
    color: var(--to-primary);
    border-color: rgba(79, 70, 229, 0.15);
}

.ld-doc-badge.badge-materials {
    background: var(--to-success-light);
    color: #065f46;
    border-color: rgba(16, 185, 129, 0.2);
}

.ld-doc-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.2s;
    border: 1px solid transparent;
}

.ld-doc-action.action-tests {
    background: linear-gradient(135deg, var(--primary-dark, #071026), var(--to-primary));
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(var(--primary-rgb, 13, 24, 48), 0.2);
}

.ld-doc-action.action-tests:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 13, 24, 48), 0.35);
}

.ld-doc-action.action-homework {
    background: var(--to-primary-light);
    color: var(--to-primary) !important;
    border-color: rgba(var(--primary-rgb, 13, 24, 48), 0.2);
}

.ld-doc-action.action-homework:hover {
    background: var(--to-primary);
    color: #ffffff !important;
}

.ld-doc-action.action-lectures {
    background: var(--to-primary-light);
    color: var(--to-primary) !important;
    border-color: rgba(79, 70, 229, 0.2);
}

.ld-doc-action.action-lectures:hover {
    background: var(--to-primary);
    color: #ffffff !important;
}

.ld-doc-action.action-materials {
    background: var(--to-success-light);
    color: #059669 !important;
    border-color: #a7f3d0;
}

.ld-doc-action.action-materials:hover {
    background: #059669;
    color: #ffffff !important;
}

.ld-empty-content {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
    font-size: 13px;
    background: #ffffff;
    border: 1px dashed var(--to-slate-200);
    border-radius: 0 0 var(--to-radius-md) var(--to-radius-md);
}

/* ── Review Card ── */
.review-card {
    background: #ffffff;
    border-radius: var(--to-radius-lg);
    border: 1px solid var(--to-slate-200);
    box-shadow: var(--to-shadow);
    overflow: hidden;
    margin-bottom: 24px;
}

.review-card-header {
    background: linear-gradient(135deg, #fffbeb, #fef3c7);
    padding: 16px 20px;
    border-bottom: 1px solid #fde68a;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.review-card-header h5 {
    margin: 0;
    font-weight: 800;
    font-size: 14px;
    color: #b45309;
    display: flex;
    align-items: center;
    gap: 6px;
}

.review-card-body {
    padding: 20px;
}

.rating-summary-text {
    font-size: 12px;
    color: #92400e;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.review-form-group {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.rating-picker-container {
    display: flex;
    align-items: center;
    gap: 6px;
}

.rating-picker-stars {
    display: flex;
    gap: 2px;
}

.rating-star-btn {
    font-size: 24px;
    cursor: pointer;
    transition: color 0.15s;
}

.review-input-text {
    flex: 1;
    min-width: 200px;
    padding: 9px 14px;
    border: 2px solid var(--to-slate-200);
    border-radius: var(--to-radius-sm);
    font-size: 12px;
    font-family: inherit;
    outline: none;
    transition: border-color 0.2s;
    box-sizing: border-box;
}

.review-input-text:focus {
    border-color: var(--to-warning);
}

.btn-review-submit {
    padding: 9px 20px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #ffffff;
    border: none;
    border-radius: var(--to-radius-sm);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s;
}

.btn-review-submit:hover {
    box-shadow: 0 4px 12px rgba(245,158,11,0.3);
    transform: translateY(-0.5px);
}

.btn-eval-gv-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    line-height: 1.2;
    outline: none;
}
.btn-eval-gv-badge:hover {
    background: #1d4ed8;
    color: #ffffff;
    border-color: #1d4ed8;
    box-shadow: 0 2px 6px rgba(29, 78, 216, 0.25);
}
.btn-eval-gv-badge i {
    color: #f59e0b;
    font-size: 10px;
    transition: color 0.2s ease;
}
.btn-eval-gv-badge:hover i {
    color: #fbbf24;
}

.custom-eval-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    animation: evalModalFadeIn 0.2s ease-out;
}

@keyframes evalModalFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.custom-eval-modal-backdrop.is-closing {
    animation: evalModalFadeOut 0.2s ease-in forwards;
}

@keyframes evalModalFadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

.custom-eval-modal-box {
    background: #ffffff;
    border-radius: 16px;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    max-height: 90vh;
    animation: evalModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes evalModalSlideUp {
    from { opacity: 0; transform: translateY(16px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.custom-eval-modal-backdrop.is-closing .custom-eval-modal-box {
    animation: evalModalSlideDown 0.2s ease-in forwards;
}

@keyframes evalModalSlideDown {
    from { opacity: 1; transform: translateY(0) scale(1); }
    to { opacity: 0; transform: translateY(16px) scale(0.97); }
}

.custom-eval-modal-header {
    background: linear-gradient(105deg, #111827, #202a50 58%, #3730a3);
    color: #ffffff;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.custom-eval-modal-title {
    font-size: 15px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #ffffff;
}

.custom-eval-modal-close {
    background: rgba(255, 255, 255, 0.15);
    border: none;
    color: #ffffff;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    transition: background 0.15s ease;
}

.custom-eval-modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
}

.custom-eval-modal-body {
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.eval-session-info {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
}

.eval-session-name {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}

.eval-session-sub {
    font-size: 12px;
    color: #64748b;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.eval-session-sub i {
    color: #2563eb;
    margin-right: 3px;
}

.eval-score-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    padding: 12px 16px;
    border-radius: 12px;
}

.eval-score-label {
    font-size: 13px;
    font-weight: 600;
    color: #1e40af;
}

.eval-score-value {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 18px;
    font-weight: 800;
    color: #1d4ed8;
}

.eval-score-max {
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
}

.eval-section-title {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.eval-criteria-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 8px;
}

.eval-crit-chip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 11px;
    color: #334155;
}

.eval-crit-chip-label {
    color: #64748b;
}

.eval-crit-chip-score {
    font-weight: 700;
    color: #1d4ed8;
}

.eval-note-box {
    background: #f8fafc;
    border-left: 3px solid #2563eb;
    border-radius: 0 10px 10px 0;
    padding: 12px 14px;
    font-size: 13px;
}

.eval-note-title {
    font-weight: 600;
    color: #1e40af;
    font-size: 11px;
    margin-bottom: 4px;
}

.eval-note-content {
    color: #334155;
    font-style: italic;
    line-height: 1.5;
}

.custom-eval-modal-footer {
    padding: 12px 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
}

.btn-eval-modal-done {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    border: none;
    padding: 7px 18px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
}

.btn-eval-modal-done:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
}

@media (max-width: 640px) {
    .custom-eval-modal-backdrop {
        padding: 8px;
    }
    .custom-eval-modal-box {
        border-radius: 12px;
        max-height: 94vh;
    }
    .custom-eval-modal-header {
        padding: 12px 16px;
    }
    .custom-eval-modal-title {
        font-size: 14px;
    }
    .custom-eval-modal-body {
        padding: 14px;
        gap: 12px;
    }
    .eval-session-info {
        padding: 10px 12px;
    }
    .eval-session-name {
        font-size: 13px;
    }
    .eval-score-hero {
        padding: 10px 12px;
    }
    .eval-score-value {
        font-size: 16px;
    }
    .eval-criteria-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
    }
    .eval-crit-chip {
        padding: 5px 8px;
        font-size: 10.5px;
    }
    .eval-note-box {
        padding: 10px 12px;
        font-size: 12px;
    }
    .custom-eval-modal-footer {
        padding: 10px 16px;
    }
    .btn-eval-modal-done {
        width: 100%;
        text-align: center;
        padding: 9px 16px;
        font-size: 13px;
    }
}
</style>

<div class="class-detail-container">
    <div class="ld-nav">
        @if($lhp->khoa_hoc_id_val)
            <a href="{{ $hvBase }}/khoa-hoc">Khóa học</a>
            <i class="fa fa-chevron-right" style="font-size:9px"></i>
            <a href="{{ $hvBase }}/khoa-hoc">{{ $lhp->ten_khoa_hoc ?? 'Khóa học' }}</a>
        @else
            <a href="{{ $hvBase }}/lop-hoc">Lớp học</a>
        @endif
        <i class="fa fa-chevron-right" style="font-size:9px"></i>
        <span>{{ $lhp->ten_lop }}</span>
    </div>

    @if(!empty($todayJoinCard))
        <link href="{{ asset('css/center-teacher-live.css') }}?v={{ filemtime(public_path('css/center-teacher-live.css')) }}" rel="stylesheet">
        <x-center.teacher-live-session :card="$todayJoinCard" variant="banner" />
        <script src="{{ asset('js/center-teacher-live.js') }}?v={{ filemtime(public_path('js/center-teacher-live.js')) }}" defer></script>
    @endif

    <div class="class-hero-card">
        <div class="hero-left">
            <span class="hero-sub">LỚP HỌC PHẦN</span>
            <h2 class="hero-title">{{ $lhp->ten_lop }}</h2>

            <div class="hero-meta-grid">
                @php $maLop = trim($lhp->ma_lop ?? ''); @endphp
                @if($maLop && $maLop !== '—')
                    <div class="hero-meta-item">
                        <i class="fa fa-code"></i>
                        <span>Mã lớp: <strong>{{ $maLop }}</strong></span>
                    </div>
                @endif

                <div class="hero-meta-item">
                    <i class="fa fa-book"></i>
                    <span>
                        Học phần: <strong>{{ $lhp->tenhocphan ?? '—' }}</strong>
                        @if($lhp->mahocphan ?? null)
                            <span style="color:#94a3b8">({{ $lhp->mahocphan }})</span>
                        @endif
                    </span>
                </div>

                <div class="hero-meta-item">
                    <i class="fa fa-user-circle-o"></i>
                    <span>
                        Giảng viên:
                        @php
                            $tenGV = trim(preg_replace('/^Đại học\s*/ui', '', $lhp->ten_gv ?? ''));
                        @endphp
                        <strong>{{ $tenGV ?: '—' }}</strong>
                    </span>
                </div>

                @php $learningModes = $lhp->learning_modes ?? []; @endphp
                @if(!empty($learningModes['enabled_modes']))
                    <div class="hero-meta-item" style="grid-column:1/-1">
                        <i class="fa fa-graduation-cap"></i>
                        <span style="display:flex;flex-wrap:wrap;gap:6px;align-items:center">
                            Hình thức:
                            @if(!empty($learningModes['offline']['enabled']))
                                <strong style="background:#ecfdf5;color:#059669;padding:2px 8px;border-radius:6px;font-size:12px">Trực tiếp</strong>
                            @endif
                            @if(!empty($learningModes['online']['enabled']))
                                <strong style="background:#eff6ff;color:#2563eb;padding:2px 8px;border-radius:6px;font-size:12px">Trực tuyến</strong>
                            @endif
                            @if(!empty($learningModes['video']['enabled']))
                                <strong style="background:#f5f3ff;color:#7c3aed;padding:2px 8px;border-radius:6px;font-size:12px">Video</strong>
                            @endif
                        </span>
                    </div>
                    @if(!empty($learningModes['offline']['enabled']))
                        <div class="hero-meta-item">
                            <i class="fa fa-building"></i>
                            <span>Cơ sở: <strong>{{ $learningModes['offline']['co_so'] ?? '—' }}</strong></span>
                        </div>
                        <div class="hero-meta-item">
                            <i class="fa fa-map-marker"></i>
                            <span>Phòng offline: <strong>{{ $learningModes['offline']['phong_hoc'] ?? '—' }}</strong></span>
                        </div>
                    @endif
                @endif

                @if(($lhp->ngay_bat_dau ?? null) || ($lhp->ngay_ket_thuc ?? null))
                    <div class="hero-meta-item">
                        <i class="fa fa-calendar"></i>
                        <span>Thời gian: <strong>{{ $lhp->ngay_bat_dau ?? '—' }}</strong> đến <strong>{{ $lhp->ngay_ket_thuc ?? '—' }}</strong></span>
                    </div>
                @endif
            </div>

            @if(isset($programs) && $programs->isNotEmpty())
                <div class="ld-programs">
                    @foreach($programs as $programItem)
                        <span class="ld-program-pill">
                            <i class="fa fa-tags" style="font-size:10px"></i> {{ $programItem->ten }}
                            @if(($programItem->session_count ?? 0) > 0)
                                ({{ $programItem->session_count }} buổi)
                            @endif
                        </span>
                    @endforeach
                </div>
            @elseif($lhp->ten_chuong_trinh ?? null)
                <div class="ld-programs">
                    <span class="ld-program-pill"><i class="fa fa-tag" style="font-size:10px"></i> {{ $lhp->ten_chuong_trinh }}</span>
                </div>
            @endif

            @if(($progress['total'] ?? 0) > 0)
                <div class="hero-progress-section">
                    <div class="progress-info">
                        <span>Tiến độ học tập</span>
                        <strong>{{ $progress['done'] }}/{{ $progress['total'] }} bài · {{ $progress['percent'] }}%</strong>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: {{ $progress['percent'] }}%"></div>
                    </div>
                </div>
            @endif
        </div>

        <div class="hero-right">
            <div>
                @php
                    $resStatus = $lhp->resolved_status ?? [];
                    $ttClass = $resStatus['badge_class'] ?? match($lhp->trang_thai ?? '') {
                        'active', 'dang_dien_ra' => 'badge-active',
                        'completed', 'da_ket_thuc', 'locked' => 'badge-completed',
                        'cancelled', 'da_huy' => 'badge-cancelled',
                        default => 'badge-pending',
                    };
                    $ttLabel = match($resStatus['status'] ?? '') {
                        'da_ket_thuc' => 'Kết thúc',
                        'dang_dien_ra' => 'Đang diễn ra',
                        'cancelled' => 'Đã hủy',
                        'locked' => 'Đã khóa',
                        'sap_mo' => 'Chưa diễn ra',
                        default => $resStatus['label'] ?? match($lhp->trang_thai ?? '') {
                            'active' => 'Đang diễn ra',
                            'completed', 'locked' => 'Kết thúc',
                            'cancelled' => 'Đã hủy',
                            default => 'Chưa học',
                        },
                    };
                @endphp
                <span class="class-status-badge {{ $ttClass }}">{{ $ttLabel }}</span>
            </div>
            <div class="hero-actions">
                <a href="{{ $hvBase }}/lop-hoc/{{ $lhp->id }}/danh-gia" class="btn-hero-back">
                    <i class="fa fa-star-o" aria-hidden="true"></i> Đánh giá buổi học
                </a>
                <a href="{{ $lhp->khoa_hoc_id_val ? $hvBase.'/khoa-hoc' : $hvBase.'/lop-hoc' }}"
                   class="btn-hero-back">
                    <i class="fa fa-arrow-left"></i> Quay lại
                </a>
                <a href="{{ $hvBase }}/lop-hoc/{{ $lhp->id }}/hoc" class="btn-hero-enter">
                    <i class="fa fa-play-circle"></i> VÀO HỌC NGAY
                </a>
            </div>
        </div>
    </div>

    @if($activeReservation)
        <div class="class-reservation-note" role="status">
            <i class="fa fa-pause-circle-o" aria-hidden="true"></i>
            Đang bảo lưu{{ $activeReservation->ngay_ket_thuc ? ' đến ' . \Carbon\Carbon::parse($activeReservation->ngay_ket_thuc)->format('d/m/Y') : '' }} · Không cần tham gia buổi học trong thời gian này.
        </div>
    @endif

    @if($lhp->company)
        <section class="class-company-card" aria-labelledby="classCompanyTitle">
            <div class="class-company-heading">
                <span class="class-company-icon"><i class="fa fa-building"></i></span>
                <div>
                    <div class="class-company-label">Doanh nghiệp đồng hành</div>
                    <h3 id="classCompanyTitle" class="class-company-name">{{ $lhp->company->ten }}</h3>
                    @if($lhp->company->ma_dn)<span class="class-company-code">Mã doanh nghiệp: {{ $lhp->company->ma_dn }}</span>@endif
                </div>
            </div>
            <div class="class-company-details">
                @if($lhp->company->linh_vuc)<div class="class-company-item"><i class="fa fa-briefcase"></i><span>Lĩnh vực: <strong>{{ $lhp->company->linh_vuc }}</strong></span></div>@endif
                @if($lhp->company->nguoi_lien_he)<div class="class-company-item"><i class="fa fa-user"></i><span>Liên hệ: <strong>{{ $lhp->company->nguoi_lien_he }}</strong></span></div>@endif
                @if($lhp->company->email)<div class="class-company-item"><i class="fa fa-envelope-o"></i><a href="mailto:{{ $lhp->company->email }}">{{ $lhp->company->email }}</a></div>@endif
                @if($lhp->company->sdt)<div class="class-company-item"><i class="fa fa-phone"></i><a href="tel:{{ preg_replace('/\s+/', '', $lhp->company->sdt) }}">{{ $lhp->company->sdt }}</a></div>@endif
                @if($lhp->company->dia_chi)<div class="class-company-item"><i class="fa fa-map-marker"></i><span>{{ $lhp->company->dia_chi }}</span></div>@endif
                @if($lhp->company->mo_ta)<div class="class-company-item class-company-description"><i class="fa fa-info-circle"></i><span>{{ $lhp->company->mo_ta }}</span></div>@endif
            </div>
        </section>
    @endif

    <div class="class-layout-grid">

        <div class="layout-main-col">
            @include('trungtam.lophocphan.partials.exam_leaderboard', [
                'examLeaderboardUrl' => route('center.hv.class.exam_leaderboard', $lhp->id),
                'examLeaderboardCurrentMasv' => $examLeaderboardCurrentMasv,
                'examLeaderboardCopy' => $examLeaderboardCopy,
            ])
            @include('trungtam.lophocphan.partials.exam_leaderboard', [
                'examLeaderboardUrl' => route('center.hv.class.certificate_leaderboard', $lhp->id),
                'examLeaderboardCurrentMasv' => $examLeaderboardCurrentMasv,
                'examLeaderboardCopy' => $certificateLeaderboardCopy,
            ])

            @if($curriculum->isNotEmpty())
            <div class="custom-section-card">
                <div class="custom-section-card-head">
                    <h5><i class="fa fa-tasks" style="color:var(--to-primary)"></i> Nội dung chương trình ({{ $curriculum->count() }} chương)</h5>
                </div>

                <div class="ld-cur-list">
                @foreach($curriculum as $c)
                @php
                    $sessionLessons = collect($c->lessons ?? []);
                    $sessionTitle = $c->title ?? $c->ten_chuong ?? $c->noidung_chuong ?? '';
                @endphp
                <div class="ld-cur-item">
                    <div class="ld-cur-head" onclick="var b=this.nextElementSibling;b.style.display=b.style.display==='block'?'none':'block'">
                        <span class="ld-cur-title">
                            <span class="ld-cur-index">{{ $loop->iteration }}</span>
                            <span class="ld-cur-text" title="{{ $sessionTitle }}">
                                {{ \Illuminate\Support\Str::limit($sessionTitle, 64) }}
                            </span>
                        </span>
                        <span class="ld-cur-meta">
                            @if($sessionLessons->isNotEmpty())
                                <span class="ld-cur-count">{{ $sessionLessons->count() }} nội dung</span>
                            @endif
                            <i class="fa fa-chevron-down" style="font-size:11px"></i>
                        </span>
                    </div>
                    <div class="ld-cur-body" style="display:none">
                        @if($sessionLessons->isNotEmpty())
                            <div class="ld-lesson-list">
                            @foreach($sessionLessons as $lesson)
                                @php
                                    $lessonTitle = $lesson->title ?? $lesson->ten ?? 'Nội dung học';
                                    $lessonType = strtolower($lesson->content_type ?? $lesson->type ?? 'text');
                                    $lessonTypeClass = match(true) {
                                        str_contains($lessonType, 'video') => 'video',
                                        str_contains($lessonType, 'audio') => 'audio',
                                        str_contains($lessonType, 'quiz') || str_contains($lessonType, 'exam') || str_contains($lessonType, 'test') => 'quiz',
                                        str_contains($lessonType, 'homework') || str_contains($lessonType, 'bai_tap') => 'homework',
                                        str_contains($lessonType, 'doc') || str_contains($lessonType, 'pdf') || str_contains($lessonType, 'file') => 'document',
                                        str_contains($lessonType, 'text') || str_contains($lessonType, 'article') => 'text',
                                        default => 'default',
                                    };
                                    $lessonIcon = match($lessonTypeClass) {
                                        'video' => 'fa-play',
                                        'audio' => 'fa-volume-up',
                                        'quiz' => 'fa-check-square-o',
                                        'homework' => 'fa-pencil',
                                        'document' => 'fa-file-text-o',
                                        'text' => 'fa-align-left',
                                        default => 'fa-circle-o',
                                    };
                                @endphp
                                <div class="ld-lesson-row" title="{{ $lessonTitle }}">
                                    <span class="ld-lesson-no">{{ $loop->iteration }}</span>
                                    <span class="ld-lesson-icon {{ $lessonTypeClass }}">
                                        <i class="fa {{ $lessonIcon }}"></i>
                                    </span>
                                    <span class="ld-lesson-title">{{ \Illuminate\Support\Str::limit($lessonTitle, 55) }}</span>
                                </div>
                            @endforeach
                            </div>
                        @else
                            <div class="ld-cur-empty">
                                {{ \Illuminate\Support\Str::limit($c->noi_dung ?? $c->mo_ta ?? $c->noidung_chuong ?? '', 160) }}
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
                </div>
            </div>
            @endif

            @php
                $learningContent = $learningContent ?? [
                    'lectures' => collect(),
                    'materials' => collect($taiLieu ?? []),
                    'tests' => collect(),
                    'homework' => collect(),
                ];
                $contentTabs = [
                    'lectures' => ['label' => 'Bài giảng', 'icon' => 'fa-graduation-cap', 'empty' => 'Chưa có bài giảng'],
                    'materials' => ['label' => 'Tài liệu chương trình', 'icon' => 'fa-file-text-o', 'empty' => 'Chưa có tài liệu chương trình'],
                    'session_materials' => ['label' => 'Tài liệu buổi học', 'icon' => 'fa-calendar', 'empty' => 'Chưa có tài liệu gắn theo buổi học'],
                    'tests' => ['label' => 'Kiểm tra', 'icon' => 'fa-pencil-square-o', 'empty' => 'Chưa có bài kiểm tra'],
                    'homework' => ['label' => 'Bài tập', 'icon' => 'fa-book', 'empty' => 'Chưa có bài tập'],
                ];
                $totalLearningContent = collect($learningContent)->sum(fn ($items) => collect($items)->count());
            @endphp
            @if($totalLearningContent > 0)
            <div class="custom-section-card" style="padding: 0; overflow: hidden; border: none;">
                <div class="ld-content-tabs">
                    @foreach($contentTabs as $tabKey => $tab)
                        <button type="button" class="ld-content-tab {{ $loop->first ? 'active' : '' }}" data-learning-tab="{{ $tabKey }}" onclick="switchLearningTab('{{ $tabKey }}')">
                            <i class="fa {{ $tab['icon'] }}"></i> {{ $tab['label'] }}
                            <span class="badge-cnt">{{ collect($learningContent[$tabKey] ?? [])->count() }}</span>
                        </button>
                    @endforeach
                </div>

                @foreach($contentTabs as $tabKey => $tab)
                    @php $tabItems = collect($learningContent[$tabKey] ?? []); @endphp
                    <div class="ld-content-panel {{ $loop->first ? 'active' : '' }}" id="learning-tab-{{ $tabKey }}">
                        @if($tabItems->isEmpty())
                            <div class="ld-empty-content">{{ $tab['empty'] }}</div>
                        @else
                            <div class="ld-doc-table-wrap">
                                <table class="ld-doc-table">
                                    <thead>
                                        <tr>
                                            <th>Tên {{ strtolower($tab['label']) }}</th>
                                            <th>Loại</th>
                                            @if($tabKey === 'tests')
                                                <th>Thời gian</th>
                                            @endif
                                            <th>{{ $tabKey === 'session_materials' ? 'Buổi học' : 'Môn học' }}</th>
                                            <th style="text-align:right">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($tabItems as $item)
                                    @php
                                        $fileSize = ($item->file_size ?? 0) > 0
                                            ? ($item->file_size > 1048576
                                                ? round($item->file_size / 1048576, 1) . ' MB'
                                                : round($item->file_size / 1024) . ' KB')
                                            : null;
                                        $filePath = $tabKey === 'materials'
                                            ? null
                                            : ($item->url ?? $item->file_path ?? null);
                                        $fileUrl = $filePath && (str_starts_with($filePath, 'http') || str_starts_with($filePath, '/'))
                                            ? $filePath
                                            : ($filePath ? '/storage/' . $filePath : null);
                                        if ($tabKey === 'homework' && $fileUrl) {
                                            $fileUrl .= str_contains($fileUrl, '?') ? '&class_id=' . $lhp->id : '?class_id=' . $lhp->id;
                                        }
                                        $actionLabel = match($tabKey) {
                                            'lectures' => 'Mở',
                                            'tests' => 'Làm bài',
                                            'homework' => 'Xem',
                                            'materials' => 'Xem trong chương trình',
                                            default => 'Mở',
                                        };
                                        $actionIcon = match($tabKey) {
                                            'lectures' => 'fa-external-link',
                                            'tests' => 'fa-play',
                                            'homework' => 'fa-eye',
                                            'materials' => 'fa-eye',
                                            default => 'fa-external-link',
                                        };
                                        $loaiHienThi = match(strtoupper($item->loai ?? '')) {
                                            'CENTER_EXAM', 'EXAM', 'QUIZ', 'TEST' => 'Kiểm tra',
                                            'HOMEWORK', 'BAI_TAP', 'ASSIGNMENT' => 'Bài tập',
                                            'LECTURE', 'LECTURES', 'BAI_GIANG' => 'Bài giảng',
                                            'MATERIAL', 'MATERIALS', 'TAI_LIEU' => 'Tài liệu',
                                            'PDF' => 'PDF',
                                            'DOC', 'DOCX', 'WORD' => 'Word',
                                            'PPT', 'PPTX', 'POWERPOINT' => 'PowerPoint',
                                            'XLS', 'XLSX', 'EXCEL' => 'Excel',
                                            'ZIP', 'RAR' => 'Tệp nén',
                                            'VIDEO', 'AUDIO' => 'Media',
                                            'LINK', 'URL' => 'Liên kết',
                                            default => $item->loai ? strtoupper($item->loai) : 'FILE'
                                        };
                                    @endphp
                                        <tr>
                                            <td>
                                                <div class="ld-doc-title" title="{{ $item->ten }}">{{ $item->ten }}</div>
                                                @if($fileSize || ($item->mo_ta ?? null))
                                                    <div class="ld-doc-sub">
                                                        @if($fileSize){{ $fileSize }}@endif
                                                        @if($fileSize && ($item->mo_ta ?? null)) · @endif
                                                        @if($item->mo_ta ?? null){{ \Illuminate\Support\Str::limit($item->mo_ta, 70) }}@endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td><span class="ld-doc-badge badge-{{ $tabKey }}">{{ $loaiHienThi }}</span></td>
                                            @if($tabKey === 'tests')
                                                <td style="font-size:11px;color:#64748b">{{ $item->duration_minutes ?: '—' }} phút</td>
                                            @endif
                                            <td style="font-size:11px;color:#94a3b8">{{ $tabKey === 'session_materials' ? ($item->session_context ?? '—') : ($item->ten_monhoc ?? 'Chương trình') }}</td>
                                            <td style="text-align:right">
                                                @if($tabKey === 'materials')
                                                    <a href="{{ $hvBase }}/lop-hoc/{{ $lhp->id }}/hoc" class="ld-doc-action action-{{ $tabKey }}">
                                                        <i class="fa {{ $actionIcon }}"></i> {{ $actionLabel }}
                                                    </a>
                                                @elseif($fileUrl)
                                                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="ld-doc-action action-{{ $tabKey }}">
                                                        <i class="fa {{ $actionIcon }}"></i> {{ $actionLabel }}
                                                    </a>
                                                @else
                                                    <span style="color:#cbd5e1;font-size:11px">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            @endif

        </div>

        <div class="layout-sidebar-col">

            <div class="timeline-card">
                <h5 class="timeline-title"><i class="fa fa-calendar-check-o" style="color:var(--to-primary)"></i> Lịch học các buổi ({{ count($sessions) }})</h5>

                @if($sessions->isEmpty())
                    <p style="color:#94a3b8;text-align:center;padding:20px 0;margin:0;font-size:13px">Chưa có buổi học nào.</p>
                @else
                    <div class="session-quick-nav" data-session-nav="hv">
                        <span class="session-quick-nav-label">Đi nhanh</span>
                        <button type="button" class="session-quick-btn" data-session-jump="month"><i class="fa fa-calendar"></i> Tháng này</button>
                        <button type="button" class="session-quick-btn" data-session-jump="week"><i class="fa fa-calendar-check-o"></i> Tuần này</button>
                        <button type="button" class="session-quick-btn" data-session-jump="today"><i class="fa fa-crosshairs"></i> Hôm nay</button>
                        <span class="session-quick-hint" data-session-nav-hint></span>
                    </div>
                    @php
                        $now = \Carbon\Carbon::now();
                    @endphp
                    <div class="session-timeline" data-session-timeline>
                        @foreach($sessions as $idx => $s)
                        @php
                            $meetingView = $s->meeting_view;
                            $sessionDate  = $s->ngay_hoc ?? null;
                            $sessionEnd   = $s->gio_ket_thuc ?? null;
                            $startDt = null;
                            $endDt = null;
                            $isLive = false;

                            if ($sessionDate) {
                                try {
                                    $endDt  = \Carbon\Carbon::parse($sessionDate . ' ' . ($sessionEnd ?: '23:59'));
                                    $startDt = \Carbon\Carbon::parse($sessionDate . ' ' . ($s->gio_bat_dau ?? '00:00'));
                                    $isLive = $now->gte($startDt) && $now->lte($endDt);
                                } catch (\Exception $e) {}
                            }

                            $tt = strtolower($s->trang_thai ?? '');
                            $isCancelled = in_array($tt, ['cancelled', 'huy', 'da_huy'], true);
                            $isCompleted = in_array($tt, ['completed', 'da_hoc', 'da_ket_thuc', 'ended'], true);
                            $isPastScheduledEnd = $s->learning_mode === 'truc_tuyen'
                                && !$isCancelled && !$isCompleted && $endDt && $now->gt($endDt);
                            $isCompleted = $isCompleted || ($s->learning_mode === 'truc_tiep'
                                && !$isCancelled && $endDt && $now->gt($endDt));
                            $isLive = !$isCancelled && !$isCompleted && !$isPastScheduledEnd
                                && ($tt === 'dang_hoc' || $isLive);
                            $platformInfo = $meetingView['platform_info'] ?? [];
                        @endphp
                        <div class="timeline-item @if($isLive) is-live @elseif($isCompleted) is-completed @else is-pending @endif"
                             data-session-item
                             data-session-date="{{ $s->ngay_hoc }}"
                             data-session-start="{{ isset($startDt) ? $startDt->format('Y-m-d H:i:s') : (($s->ngay_hoc ?? '') . ' ' . ($s->gio_bat_dau ?? '00:00:00')) }}"
                             data-session-end="{{ isset($endDt) ? $endDt->format('Y-m-d H:i:s') : (($s->ngay_hoc ?? '') . ' ' . ($s->gio_ket_thuc ?? '23:59:00')) }}">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <span class="timeline-date"><i class="fa fa-calendar-o"></i> {{ $s->ngay_hoc }}</span>
                                    <div class="timeline-session-meta">
                                        <span class="timeline-time"><i class="fa fa-clock-o"></i> {{ $s->gio_bat_dau ?? '' }} @if($s->gio_ket_thuc) – {{ $s->gio_ket_thuc }} @endif</span>
                                        <span class="timeline-mode">
                                            <i class="fa {{ $platformInfo['icon'] ?? 'fa-video-camera' }}"></i>
                                            {{ $platformInfo['label'] ?? 'Trực tuyến' }}
                                            @if(!empty($s->phong_hoc)) · {{ $s->phong_hoc }} @endif
                                        </span>
                                    </div>
                                </div>
                                @if($s->ghi_chu)
                                    <p class="timeline-desc">{{ $s->ghi_chu }}</p>
                                @endif
                                <div class="timeline-footer">
                                    <div style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        @if($isLive)
                                            <span class="badge-live"><i class="fa fa-circle" style="font-size:8px"></i> Live</span>
                                        @elseif($isCompleted)
                                            <span class="badge-completed">Đã kết thúc</span>
                                        @elseif($isCancelled)
                                            <span class="badge-cancelled">Huỷ</span>
                                        @elseif($isPastScheduledEnd)
                                            <span class="badge-pending">Đã qua giờ học</span>
                                        @else
                                            <span class="badge-pending">Chưa học</span>
                                        @endif

                                        @php
                                            $eval = isset($teacherEvaluations) ? $teacherEvaluations->get((int)$s->id) : null;
                                        @endphp
                                        @if($eval)
                                            <button type="button" class="btn-eval-gv-badge" onclick="openStudentEvalModal({{ (int)$s->id }})" title="Xem nhận xét & đánh giá từ giảng viên">
                                                <i class="fa fa-star"></i> Đánh giá của GV
                                            </button>
                                        @endif
                                    </div>
                                    <div class="timeline-actions">
                                        @if(!empty($s->recording_view['has_recording']))
                                            <a href="{{ $s->recording_view['url'] }}" target="_blank" rel="noopener noreferrer" class="btn-join recording">
                                                <i class="fa fa-play-circle"></i> {{ $s->recording_view['label'] }}
                                            </a>
                                        @endif
                                        @if($meetingView['has_meeting_link'])
                                            @if($isLive)
                                                <a href="{{ $meetingView['join_url'] }}" target="_blank" class="btn-join live">
                                                    <i class="fa fa-video-camera"></i> Vào học
                                                </a>
                                            @else
                                                <a href="{{ $meetingView['join_url'] }}" target="_blank" class="btn-join other">
                                                    Vào lớp <i class="fa fa-external-link" style="font-size:9px"></i>
                                                </a>
                                            @endif
                                        @elseif($isPastScheduledEnd)
                                            <span class="btn-join other" title="Liên hệ giảng viên hoặc trung tâm để kiểm tra và kết thúc buổi học.">Chưa ghi nhận kết thúc</span>
                                        @elseif(!$meetingView['access']['accessible'] && ($meetingView['access']['message'] ?? null))
                                            <span class="btn-join other" style="opacity: 0.65;">{{ $meetingView['access']['message'] }}</span>
                                        @elseif(empty($s->recording_view['has_recording']))
                                            <span style="color:#cbd5e1;font-size:11px">—</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($lhp->khoa_hoc_id_val ?? false)
            @php
                $mySvReview = $mySvReview ?? null;
                $courseAvg = $courseAvg ?? null;
                $courseReviewCount = $courseReviewCount ?? 0;
            @endphp
            <div class="review-card">
                <div class="review-card-header">
                    <h5>⭐ Đánh giá khóa học</h5>
                    <span class="rating-summary-text">
                        @if($courseAvg > 0)
                            {{ round($courseAvg, 1) }}/5
                            @for($s=1;$s<=5;$s++)
                                <i class="fa {{ $s <= round($courseAvg) ? 'fa-star' : 'fa-star-o' }}" style="color:#f59e0b; font-size: 11px;"></i>
                            @endfor
                            ({{ $courseReviewCount }})
                        @else
                            Chưa có đánh giá
                        @endif
                    </span>
                </div>
                <div class="review-card-body">
                    <form method="POST" action="{{ $hvBase }}/danh-gia">
                        @csrf
                        <input type="hidden" name="khoa_hoc_id" value="{{ $lhp->khoa_hoc_id_val }}">
                        <input type="hidden" name="rating" id="miniRatingInput" value="{{ $mySvReview->rating ?? 5 }}">

                        <div class="review-form-group">
                            <div class="rating-picker-container">
                                <span style="font-size:12px;color:var(--to-slate-700);font-weight:600">Chọn sao:</span>
                                <div id="miniStarsPicker" class="rating-picker-stars">
                                    @for($s=1;$s<=5;$s++)
                                    <span class="rating-star-btn"
                                          style="color:{{ $s <= ($mySvReview->rating ?? 5) ? '#f59e0b' : '#d1d5db' }}"
                                          data-val="{{ $s }}"
                                          onclick="setMiniRating({{ $s }})"
                                          onmouseover="hoverMiniStar({{ $s }})" onmouseout="resetMiniStars()">★</span>
                                    @endfor
                                </div>
                            </div>

                            <input type="text" name="comment" placeholder="Nhận xét ngắn của bạn..." value="{{ $mySvReview->comment ?? '' }}" class="review-input-text">

                            <button type="submit" class="btn-review-submit">
                                <i class="fa fa-paper-plane"></i> {{ $mySvReview ? 'Cập nhật' : 'Gửi' }}
                            </button>
                        </div>
                    </form>

                    <div style="margin-top: 14px; text-align: right;">
                        <a href="{{ $hvBase }}/khoa-hoc/{{ $lhp->khoa_hoc_id_val }}#reviews"
                           style="font-size:12px;color:var(--to-primary);font-weight:700;text-decoration:none">
                            Xem tất cả nhận xét <i class="fa fa-arrow-right" style="font-size:10px"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endif

        </div>

    </div>
</div>

<script>
function switchLearningTab(tabKey) {
    document.querySelectorAll('.ld-content-tab').forEach(function(tab) {
        tab.classList.toggle('active', tab.getAttribute('data-learning-tab') === tabKey);
    });
    document.querySelectorAll('.ld-content-panel').forEach(function(panel) {
        panel.classList.toggle('active', panel.id === 'learning-tab-' + tabKey);
    });
}

let currentMiniRating = {{ $mySvReview->rating ?? 5 }};
function setMiniRating(val) {
    currentMiniRating = val;
    document.getElementById('miniRatingInput').value = val;
    resetMiniStars();
}
function hoverMiniStar(val) {
    let stars = document.querySelectorAll('#miniStarsPicker span');
    stars.forEach(function(s) {
        s.style.color = parseInt(s.getAttribute('data-val')) <= val ? '#f59e0b' : '#d1d5db';
    });
}
function resetMiniStars() {
    let stars = document.querySelectorAll('#miniStarsPicker span');
    stars.forEach(function(s) {
        s.style.color = parseInt(s.getAttribute('data-val')) <= currentMiniRating ? '#f59e0b' : '#d1d5db';
    });
}

function initSessionQuickNav() {
    let items = Array.prototype.slice.call(document.querySelectorAll('[data-session-item]'));
    let nav = document.querySelector('[data-session-nav]');
    if (!items.length || !nav) {
        return;
    }

    let timelineCard = nav.closest('.timeline-card');
    let timeline = timelineCard ? timelineCard.querySelector('[data-session-timeline]') : document.querySelector('[data-session-timeline]');
    let hint = nav.querySelector('[data-session-nav-hint]');
    let today = new Date();
    today.setHours(0, 0, 0, 0);

    function parseDate(value) {
        let parts = (value || '').split('-').map(Number);
        if (parts.length !== 3) {
            return null;
        }

        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function startOfWeek(date) {
        let d = new Date(date);
        let day = d.getDay() || 7;
        d.setDate(d.getDate() - day + 1);
        d.setHours(0, 0, 0, 0);

        return d;
    }

    function toDateTime(value) {
        return new Date((value || '').replace(' ', 'T'));
    }

    function clearTarget() {
        items.forEach(function(item) {
            item.classList.remove('quick-target');
        });
        nav.querySelectorAll('[data-session-jump]').forEach(function(button) {
            button.classList.remove('active');
        });
    }

    function findTarget(mode) {
        let weekStart = startOfWeek(today);
        let weekEnd = new Date(weekStart);
        weekEnd.setDate(weekEnd.getDate() + 6);
        weekEnd.setHours(23, 59, 59, 999);

        return items.find(function(item) {
            let date = parseDate(item.dataset.sessionDate);
            if (!date) {
                return false;
            }

            if (mode === 'today') {
                return date.getTime() === today.getTime();
            }

            if (mode === 'week') {
                return date >= weekStart && date <= weekEnd;
            }

            return date.getFullYear() === today.getFullYear() && date.getMonth() === today.getMonth();
        });
    }

    function smartTarget() {
        let now = new Date();
        return items.find(function(item) {
            return toDateTime(item.dataset.sessionStart) <= now && toDateTime(item.dataset.sessionEnd) >= now;
        }) || findTarget('today') || items.find(function(item) {
            return toDateTime(item.dataset.sessionStart) >= now;
        });
    }

    function scrollToItem(item, mode, isAuto) {
        if (!item) {
            if (hint && !isAuto) {
                hint.textContent = 'Không có buổi học phù hợp.';
            }
            return;
        }

        clearTarget();
        item.classList.add('quick-target');
        if (mode) {
            let button = nav.querySelector('[data-session-jump="' + mode + '"]');
            if (button) {
                button.classList.add('active');
            }
        }

        if (timeline) {
            let timelineRect = timeline.getBoundingClientRect();
            let itemRect = item.getBoundingClientRect();
            let nextTop = timeline.scrollTop + itemRect.top - timelineRect.top - (timeline.clientHeight / 2) + (item.offsetHeight / 2);
            let maxTop = timeline.scrollHeight - timeline.clientHeight;

            timeline.scrollTo({
                top: Math.max(0, Math.min(nextTop, maxTop)),
                behavior: isAuto ? 'auto' : 'smooth'
            });
        }

        if (hint) {
            hint.textContent = isAuto ? 'Đã tự cuộn tới buổi gần nhất.' : 'Đã chuyển tới buổi phù hợp.';
        }
    }

    nav.addEventListener('click', function(e) {
        let button = e.target.closest('[data-session-jump]');
        if (!button) {
            return;
        }
        scrollToItem(findTarget(button.dataset.sessionJump), button.dataset.sessionJump, false);
    });

    window.setTimeout(function() {
        scrollToItem(smartTarget(), null, true);
    }, 250);
}

document.addEventListener('DOMContentLoaded', initSessionQuickNav);
</script>

<div id="studentTeacherEvalModal" class="custom-eval-modal-backdrop" style="display:none;" onclick="handleEvalModalBackdropClick(event)">
    <div class="custom-eval-modal-box">
        <div class="custom-eval-modal-header">
            <div class="custom-eval-modal-title">
                <i class="fa fa-graduation-cap"></i> Nhận xét & Đánh giá từ Giảng viên
            </div>
            <button type="button" class="custom-eval-modal-close" onclick="closeStudentTeacherEvalModal()">&times;</button>
        </div>
        <div class="custom-eval-modal-body">
            <div class="eval-session-info">
                <div class="eval-session-name" id="evalModalSessionTitle"></div>
                <div class="eval-session-sub">
                    <span id="evalModalDateTime"><i class="fa fa-calendar-o"></i> </span>
                    <span id="evalModalGv"><i class="fa fa-user-circle-o"></i> </span>
                </div>
            </div>
            <div class="eval-score-hero">
                <div class="eval-score-label">Điểm đánh giá buổi học</div>
                <div class="eval-score-value">
                    <i class="fa fa-star" style="color: #f59e0b;"></i>
                    <span id="evalModalScore">5.0</span>
                    <span class="eval-score-max">/ 5</span>
                </div>
            </div>

            <div class="eval-section-title" id="evalSectionTitle">Chi tiết các tiêu chí:</div>
            <div class="eval-criteria-grid" id="evalModalCriteria"></div>

            <div class="eval-note-box" id="evalModalNoteWrap">
                <div class="eval-note-title"><i class="fa fa-commenting-o"></i> Lời nhắn từ giảng viên:</div>
                <div class="eval-note-content" id="evalModalNote"></div>
            </div>
        </div>
        <div class="custom-eval-modal-footer">
            <button type="button" class="btn-eval-modal-done" onclick="closeStudentTeacherEvalModal()">Đóng</button>
        </div>
    </div>
</div>

<script>
var teacherEvalsData = @json($teacherEvaluations ?? []);

function openStudentEvalModal(sessionId) {
    var data = teacherEvalsData ? teacherEvalsData[sessionId] : null;
    if (!data) {
        return;
    }

    var titleEl = document.getElementById('evalModalSessionTitle');
    if (titleEl) {
        titleEl.textContent = data.session_title || 'Buổi học';
    }

    var dtText = data.date_display || '';
    if (data.time_display) {
        dtText += ' (' + data.time_display + ')';
    }

    var dtEl = document.getElementById('evalModalDateTime');
    if (dtEl) {
        dtEl.innerHTML = '<i class="fa fa-calendar-o"></i> ' + dtText;
    }

    var gvWrap = document.getElementById('evalModalGv');
    if (gvWrap) {
        if (data.gv_name) {
            gvWrap.innerHTML = '<i class="fa fa-user-circle-o"></i> Giảng viên: <strong>' + data.gv_name + '</strong>';
            gvWrap.style.display = 'inline';
        } else {
            gvWrap.style.display = 'none';
        }
    }

    var scoreEl = document.getElementById('evalModalScore');
    if (scoreEl) {
        scoreEl.textContent = data.score || '5.0';
    }

    var critContainer = document.getElementById('evalModalCriteria');
    var secTitle = document.getElementById('evalSectionTitle');
    if (critContainer) {
        critContainer.innerHTML = '';
        if (data.criteria && Array.isArray(data.criteria) && data.criteria.length > 0) {
            if (secTitle) {
                secTitle.style.display = 'block';
            }

            data.criteria.forEach(function(c) {
                var chip = document.createElement('div');
                chip.className = 'eval-crit-chip';
                chip.innerHTML = '<span class="eval-crit-chip-label">' + (c.label || '') + ':</span> <strong class="eval-crit-chip-score">' + (c.score || '') + '</strong>';
                critContainer.appendChild(chip);
            });
        } else {
            if (secTitle) {
                secTitle.style.display = 'none';
            }
        }
    }

    var noteWrap = document.getElementById('evalModalNoteWrap');
    var noteContent = document.getElementById('evalModalNote');
    if (noteWrap && noteContent) {
        if (data.gop_y && data.gop_y.trim() !== '') {
            noteContent.textContent = '"' + data.gop_y + '"';
            noteWrap.style.display = 'block';
        } else {
            noteWrap.style.display = 'none';
        }
    }

    var modal = document.getElementById('studentTeacherEvalModal');
    if (modal) {
        modal.classList.remove('is-closing');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeStudentTeacherEvalModal() {
    var modal = document.getElementById('studentTeacherEvalModal');
    if (!modal || modal.style.display === 'none' || modal.classList.contains('is-closing')) {
        return;
    }

    modal.classList.add('is-closing');
    document.body.style.overflow = '';

    window.setTimeout(function() {
        modal.style.display = 'none';
        modal.classList.remove('is-closing');
    }, 200);
}

function handleEvalModalBackdropClick(event) {
    if (event.target.id === 'studentTeacherEvalModal') {
        closeStudentTeacherEvalModal();
    }
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeStudentTeacherEvalModal();
    }
});
</script>
@endsection

@extends("trungtam.center_sv_master")
@section("distraction_free", "1")
@section("page_title", "Học: " . $lhp->ten_lop)
@section("content")
<link rel="stylesheet" href="{{ asset('css/center-dialogue-viewer.css') }}?v=2">
<script src="https://cdn.jsdelivr.net/npm/hls.js@1"></script>
<style>
/* ═══ Top Distraction-free Header ═══ */
.lrn-header {
    height: 52px;
    background: #0f172a;
    border-bottom: 1px solid #1e293b;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 16px;
    color: #fff;
    flex-shrink: 0;
    z-index: 100;
}
.lrn-header-left {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}
.lrn-head-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.08);
    color: #e2e8f0;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.2s ease;
    cursor: pointer;
    white-space: nowrap;
}
.lrn-head-btn:hover,
.lrn-head-btn:focus {
    background: rgba(255, 255, 255, 0.18);
    color: #fff;
    text-decoration: none;
}
.lrn-head-home {
    background: var(--accent-color, #e60012);
    border-color: var(--accent-color, #e60012);
    color: #fff;
}
.lrn-head-home:hover,
.lrn-head-home:focus {
    background: #c80010;
    color: #fff;
}
.lrn-head-divider {
    width: 1px;
    height: 18px;
    background: rgba(255, 255, 255, 0.15);
    margin: 0 4px;
}
.lrn-head-class-title {
    font-size: 13px;
    font-weight: 700;
    color: #f8fafc;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 320px;
    margin-left: 4px;
}
.lrn-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}
.lrn-head-progress {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
    color: #94a3b8;
}
.lrn-head-progress strong {
    color: #38bdf8;
}
.lrn-head-pbar {
    width: 90px;
    height: 6px;
    background: #334155;
    border-radius: 10px;
    overflow: hidden;
}
.lrn-head-pfill {
    height: 100%;
    background: linear-gradient(90deg, #38bdf8, #0ea5e9);
    border-radius: 10px;
    transition: width 0.3s;
}
.lrn-sb.is-collapsed {
    display: none !important;
}
.lrn-doc-expanded{position:fixed!important;inset:0!important;width:100vw!important;height:100dvh!important;z-index:2147483647!important;background:#edf1f6}
.lrn-doc-frame {
    width: 100%;
    height: 100%;
    border: none;
    background: #fff;
}
@media (max-width: 900px) {
    .lrn-header { padding: 0 10px; }
    .lrn-head-class-title { max-width: 180px; }
    .lrn-head-progress { display: none; }
}
@media (max-width: 640px) {
    .lrn-header { height: 48px; }
    .lrn-wrap { height: calc(100vh - 48px); }
    .lrn-header-left { gap: 4px; }
    .lrn-head-btn { padding: 6px 8px; font-size: 11px; }
    .lrn-head-btn span { display: none; }
    .lrn-head-divider { display: none; }
    .lrn-head-class-title { max-width: 150px; font-size: 11px; }
    .lrn-sb { width: min(86vw, 320px); min-width: min(86vw, 320px); }
}

/* ═══ Full-screen learning layout ═══ */
.lrn-wrap {
    display: flex;
    height: calc(100vh - 52px);
    margin: 0;
    overflow: hidden;
    background: var(--bg);
}

/* ── Sidebar ── */
.lrn-sb {
    width: 320px;
    min-width: 320px;
    background: #ffffff;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 4px 0 24px rgba(15, 23, 42, 0.02);
}
.lrn-sb-top {
    padding: 22px 20px 18px;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
    color: #ffffff;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
    border-bottom: none;
}
.lrn-sb-top::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(var(--primary-rgb), 0.2) 0%, transparent 70%);
    pointer-events: none;
}
.lrn-sb-back {
    font-size: 11px;
    color: #cbd5e1;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
    background: rgba(255, 255, 255, 0.08);
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    letter-spacing: 0.02em;
    backdrop-filter: blur(4px);
    transition: all 0.25s ease;
    border: 1px solid rgba(255, 255, 255, 0.05);
}
.lrn-sb-back:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.1);
    transform: translateX(-2px);
    text-decoration: none;
}
.lrn-sb-title {
    font-size: 15px;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.4;
    margin-bottom: 6px;
    letter-spacing: -0.01em;
}
.lrn-sb-meta {
    font-size: 11px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}
.lrn-sb-meta i {
    color: var(--primary-light);
}

.lrn-sb-progress {
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    background: #f8fafc;
    flex-shrink: 0;
}
.lrn-sb-pbar {
    background: #e2e8f0;
    height: 6px;
    border-radius: 10px;
    overflow: hidden;
}
.lrn-sb-pfill {
    height: 100%;
    border-radius: 10px;
    background: linear-gradient(90deg, var(--primary-light), var(--primary));
    transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.lrn-sb-list {
    flex: 1;
    overflow-y: auto;
    padding: 8px 0;
}
.lrn-sb-list[hidden] {
    display: none;
}
.lrn-sb-tabs {
    display: flex;
    gap: 6px;
    padding: 9px;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
    flex-shrink: 0;
}
.lrn-sb-tab {
    flex: 1;
    min-width: 0;
    padding: 10px 6px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: transparent;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}
.lrn-sb-tab[aria-selected="true"] {
    border-color: #e2e8f0;
    background: #fff;
    color: var(--primary);
}
.lrn-sb-tab:focus-visible {
    outline: 2px solid var(--primary);
    outline-offset: 2px;
}
.lrn-sb-list::-webkit-scrollbar {
    width: 6px;
}
.lrn-sb-list::-webkit-scrollbar-track {
    background: transparent;
}
.lrn-sb-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.lrn-sb-list::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Chapter section */
.lrn-ch {
    border-bottom: none;
    margin-bottom: 4px;
}
.lrn-ch.exam .lrn-ch-head {
    background: #fff1f2;
    color: #e11d48;
}
.lrn-ch.exam .lrn-ch-head:hover {
    background: #ffe4e6;
}
.lrn-ch-head {
    padding: 14px 20px;
    background: #ffffff;
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    user-select: none;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f1f5f9;
}
.lrn-ch-head:hover {
    background: #f8fafc;
    color: var(--primary);
}
.lrn-ch-head.locked {
    cursor: pointer;
    color: #94a3b8;
    background: #f8fafc;
}
.lrn-ch-head.locked:hover {
    color: var(--primary);
}
.lrn-ch-head.locked .ch-arrow {
    color: #cbd5e1;
}
.lrn-ch-head:hover .ch-arrow {
    color: var(--primary);
}
.lrn-ch-head .ch-arrow {
    margin-left: auto;
    font-size: 10px;
    color: #64748b;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.lrn-ch-head.collapsed .ch-arrow {
    transform: rotate(-90deg);
}

/* Lesson item */
.lrn-li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px 10px 32px;
    font-size: 12.5px;
    color: #475569;
    cursor: pointer;
    border-left: 3px solid transparent;
    transition: all 0.2s ease;
    position: relative;
}
.lrn-li:hover {
    background: #f8fafc;
    border-left-color: #cbd5e1;
    color: #0f172a;
}
.lrn-live-class {
    color: #475569;
    text-decoration: none;
}
.lrn-live-class:hover {
    text-decoration: none;
}
.lrn-live-class .lrn-li-icon i {
    color: #ef4444;
}
.lrn-live-class-time {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 11px;
}
.lrn-li:hover .lrn-li-icon {
    background: rgba(15, 23, 42, 0.05);
}
.lrn-li.active {
    background: rgba(var(--primary-rgb), 0.07);
    border-left-color: var(--primary);
    color: var(--primary);
    font-weight: 600;
}
.lrn-li.active .lrn-li-icon {
    background: rgba(var(--primary-rgb), 0.12);
}
.lrn-li.locked {
    cursor: not-allowed;
    opacity: 0.6;
}
.lrn-li.done .lrn-li-name {
    color: #64748b;
}
.lrn-li-icon {
    font-size: 14px;
    flex-shrink: 0;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease;
}
.lrn-li-name {
    flex: 1;
    min-width: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.5;
}
.lrn-li-dur {
    font-size: 10.5px;
    font-weight: 600;
    color: #94a3b8;
    flex-shrink: 0;
    background: #f1f5f9;
    padding: 2px 6px;
    border-radius: 6px;
}
.lrn-li.active .lrn-li-dur {
    background: rgba(var(--primary-rgb), 0.12);
    color: var(--primary);
}
.lrn-li-badge {
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 2px 6px;
    border-radius: 4px;
    letter-spacing: 0.03em;
    line-height: 1;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.badge-exam {
    background: #fee2e2;
    color: #ef4444;
}
.badge-homework {
    background: #dbeafe;
    color: #2563eb;
}
.badge-video {
    background: #ffedd5;
    color: #ea580c;
}
.badge-scorm {
    background: #f3e8ff;
    color: #7c3aed;
}
.badge-document {
    background: #dcfce7;
    color: #16a34a;
}

/* ── Main content area ── */
.lrn-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
}
.lrn-topbar {
    background: var(--primary);
    color: #fff;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    min-height: 44px;
}
.lrn-topbar-title {
    font-size: 13px;
    font-weight: 600;
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.lrn-area {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    background: #0f172a;
    position: relative;
    min-height: 0;
}
.lrn-video-container {
    position: relative;
    background: #000;
    width: 100%;
    height: 100%;
}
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
.lrn-area video { width: 100%; height: 100%; display: block; background: #000; object-fit: contain; }
.lrn-area iframe { width: 100%; height: 100%; border: none; min-height: 0; display: block; }
.lrn-area-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    min-height: 400px;
    text-align: center;
    color: #94a3b8;
}
.lrn-area-placeholder i { font-size: 64px; display: block; margin-bottom: 16px; color: #cbd5e1; }

/* Content detail panel below video */
.lrn-detail-panel {
    padding: 20px 24px;
    border-top: 1px solid #f1f5f9;
    background: #fff;
}
.lrn-detail-title { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
.lrn-detail-meta { font-size: 12px; color: #64748b; margin-bottom: 14px; display: flex; gap: 14px; flex-wrap: wrap; }
.lrn-detail-desc { font-size: 14px; color: #475569; line-height: 1.7; }

/* ── Bottom nav ── */
.lrn-bottom {
    background: #fff;
    border-top: 1px solid #e2e8f0;
    padding: 12px 20px;
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}
.lrn-nav-btn {
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    border: none;
    transition: all .15s;
    white-space: nowrap;
}
.lrn-btn-prev { justify-self: start; background:var(--primary-light);color:#fff; }
.lrn-btn-prev:hover { background:var(--primary-dark);color:#fff;text-decoration:none; }
.lrn-btn-next { justify-self: end; background:var(--accent-color);color:#fff; }
.lrn-btn-next:hover { filter:brightness(.9);color:#fff;text-decoration:none; }
.lrn-btn-cert { justify-self: end; background:#10b981;color:#fff; }
.lrn-btn-cert:hover { background:#059669;color:#fff;text-decoration:none; }

/* Mark done checkbox */
.lrn-done-check {
    display: flex;
    align-items: center;
    gap: 8px;
    justify-self: center;
    font-size: 12px;
    color: #64748b;
    cursor: pointer;
    white-space: nowrap;
}
.lrn-done-check input { width: 16px; height: 16px; cursor: pointer; accent-color: #10b981; }
.lrn-done-check input:disabled { cursor: not-allowed; opacity: .8; }
.lrn-done-check.is-locked { color: #475569; cursor: not-allowed; }
.lrn-pdf-reader { height: 100%; overflow: auto; background: #334155; padding: 18px; }
.lrn-pdf-page { display: block; max-width: 100%; margin: 0 auto 18px; background: #fff; box-shadow: 0 8px 24px rgba(15,23,42,.28); }
.lrn-pdf-status { position: sticky; top: 0; z-index: 2; margin: -18px -18px 16px; padding: 10px 14px; background: rgba(15,23,42,.92); color: #e2e8f0; font-size: 12px; display: flex; justify-content: space-between; gap: 12px; }
.lrn-doc-reader { height: 100%; overflow: auto; background: #334155; padding: 18px; }
.lrn-doc-page { max-width: 900px; min-height: calc(100% - 36px); margin: 0 auto; background: #fff; color: #0f172a; box-shadow: 0 8px 24px rgba(15,23,42,.28); padding: 46px 56px; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.7; }
.lrn-doc-page p { margin: 0 0 10px; }
.lrn-doc-page table { width: 100%; border-collapse: collapse; margin: 12px 0; }
.lrn-doc-page td { border: 1px solid #cbd5e1; padding: 6px 8px; vertical-align: top; }
.lrn-doc-page img { max-width: 100%; height: auto; display: block; margin: 12px auto; }
.lrn-office-frame { width: 100%; height: 100%; border: none; background: #fff; }

/* Quiz/Homework card */
.lrn-quiz-card {
    max-width: 640px;
    margin: 40px auto;
    background: #ffffff;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    padding: 36px 40px;
    text-align: center;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.08);
}
.lrn-quiz-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 8px 20px rgba(var(--primary-rgb), 0.2);
}
.lrn-quiz-title {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-quiz-desc {
    font-size: 13px;
    color: #475569;
    margin-bottom: 28px;
    line-height: 1.6;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-quiz-stats {
    display: flex;
    gap: 0;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 28px;
}
.lrn-quiz-stat {
    flex: 1;
    padding: 16px;
    border-right: 1px solid #e2e8f0;
}
.lrn-quiz-stat:last-child {
    border-right: none;
}
.lrn-quiz-stat-val {
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
}
.lrn-quiz-stat-label {
    font-size: 10px;
    color: #64748b;
    margin-top: 4px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.05em;
}
.lrn-quiz-btn {
    padding: 14px 44px;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.15);
}
.lrn-quiz-btn:hover {
    box-shadow: 0 8px 24px rgba(var(--primary-rgb), 0.35);
    transform: translateY(-1.5px);
    color: #ffffff;
    text-decoration: none;
}
.lrn-quiz-btn[disabled] {
    background: #cbd5e1;
    color: #64748b;
    cursor: not-allowed;
    box-shadow: none;
    transform: none;
}
.lrn-test-alert {
    margin: 20px 0;
    padding: 14px 20px;
    border-radius: 16px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-alert.success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.03);
}
.lrn-test-alert.warn {
    background: #fff5f5;
    border: 1px solid #feb2b2;
    color: #9b2c2c;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.03);
}
.lrn-test-shell {
    min-height: 100%;
    background: var(--primary-dark);
    padding: 36px 20px 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.lrn-test-card {
    width: 100%;
    max-width: 760px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 24px;
    padding: 36px 36px 40px;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.12);
    border: 1px solid #e2e8f0;
}
.lrn-test-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 16px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    box-shadow: 0 8px 20px rgba(var(--primary-rgb), 0.2);
}
.lrn-test-title {
    text-align: center;
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-sub {
    text-align: center;
    font-size: 13px;
    color: #475569;
    margin-bottom: 28px;
    max-width: 540px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.5;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}
.lrn-test-stat {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px 20px;
    background: #f8fafc;
    transition: all 0.25s ease;
}
.lrn-test-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.02);
    border-color: #cbd5e1;
}
.lrn-test-head {
    font-size: 10px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 8px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-val {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-subval {
    font-size: 12px;
    color: #475569;
    margin-top: 6px;
    font-weight: 500;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-meta {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #ffffff;
    overflow: hidden;
    margin-bottom: 20px;
}
.lrn-test-meta-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
}
.lrn-test-meta-row + .lrn-test-meta-row {
    border-top: 1px solid #f1f5f9;
}
.lrn-test-meta-item {
    padding: 16px 20px;
    border-right: 1px solid #f1f5f9;
}
.lrn-test-meta-item:last-child {
    border-right: none;
}
.lrn-test-note {
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    color: #b45309;
    padding: 12px 18px;
    border-radius: 0 12px 12px 0;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.5;
    text-align: left;
    margin: 20px 0 24px;
    font-style: normal;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
.lrn-test-actions {
    text-align: center;
}
.lrn-test-frame-wrap {
    position: absolute;
    inset: 0;
    background: #fff;
}
.lrn-test-frame {
    width: 100%;
    height: 100%;
    border: none;
    background: #fff;
}

.lrn-area:fullscreen {
    background: #f8fafc;
}
.lrn-area:fullscreen .lrn-test-frame-wrap {
    width: min(100%, 1480px);
    margin: 0 auto;
}
@media (max-width: 768px) {
    .lrn-test-summary {
        grid-template-columns: 1fr;
    }
    .lrn-test-meta-row {
        grid-template-columns: 1fr 1fr;
    }
    .lrn-test-meta-item {
        border-bottom: 1px solid #e5e7eb;
    }
    .lrn-test-meta-item:nth-child(2n) {
        border-right: none;
    }
}

/* ── Loading & Error states ── */
.lrn-loading { display:flex; align-items:center; justify-content:center; height:100%; min-height:400px; flex-direction:column; gap:12px; background:#fff; }
.lrn-spinner { width:44px; height:44px; border:3px solid #e2e8f0; border-top-color:var(--primary); border-radius:50%; animation:lrnSpin .75s linear infinite; }
@keyframes lrnSpin { to { transform:rotate(360deg); } }
.lrn-err { display:flex; align-items:center; justify-content:center; height:100%; min-height:400px; flex-direction:column; padding:40px 20px; text-align:center; background:#fff; }
.lrn-err i { font-size:44px; color:#fca5a5; margin-bottom:14px; }
.lrn-err h4 { color:#dc2626; font-size:15px; margin:0 0 8px; }
.lrn-err p { font-size:13px; color:#64748b; max-width:380px; line-height:1.6; margin:0; }
.lrn-flashcard-study{width:min(100%,680px);margin:auto;padding:32px 20px;text-align:center}
.lrn-flashcard-progress{margin-bottom:14px;color:#64748b;font-size:13px;font-weight:800}
.lrn-flashcard-card{width:100%;min-height:300px;padding:30px;border:1px solid #dbe4ef;border-radius:22px;background:#fff;box-shadow:0 18px 45px rgba(15,23,42,.1);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;cursor:pointer;color:#0f172a}
.lrn-flashcard-card.is-back{background:#f0fdf4;border-color:#bbf7d0}
.lrn-flashcard-side{font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#64748b}
.lrn-flashcard-text{font-size:clamp(24px,4vw,40px);line-height:1.35;font-weight:800;white-space:pre-wrap;overflow-wrap:anywhere}
.lrn-flashcard-hint{color:#64748b;font-size:12px}
.lrn-flashcard-controls{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-top:18px}
.lrn-flashcard-controls button{padding:10px 16px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#334155;font-weight:700;cursor:pointer}
.lrn-flashcard-controls button:disabled{opacity:.4;cursor:default}
.lrn-flashcard-controls .lrn-flashcard-flip{background:var(--primary);border-color:var(--primary);color:#fff}
.lrn-flashcard-card:focus-visible,.lrn-flashcard-controls button:focus-visible{outline:3px solid var(--accent-color);outline-offset:3px}
.lrn-flashcard-link{display:inline-flex;align-items:center;justify-content:center;margin-top:16px;padding:12px 20px;border-radius:10px;background:var(--primary);color:#fff;font-weight:700;text-decoration:none}
.lrn-vocabulary{padding:24px;max-width:1100px;margin:auto}
.lrn-vocabulary h3{margin:0 0 16px;color:#0f172a}
.lrn-vocabulary-table-wrap{overflow-x:auto;border:1px solid #dbe4ef;border-radius:12px;background:#fff}
.lrn-vocabulary table{width:100%;min-width:750px;border-collapse:collapse}
.lrn-vocabulary th,.lrn-vocabulary td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left;vertical-align:top;white-space:pre-wrap;overflow-wrap:anywhere}
.lrn-vocabulary th{background:#f8fafc;color:#475569;font-size:12px}

</style>

@php
    $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
    $cfgVideo = json_decode($lhp->cau_hinh_video ?? '', true) ?: [];
    $completionRulesEnabled = !empty($cfgVideo['completion_rules_enabled']);
    $learningFlow = $completionRulesEnabled ? strtolower(trim((string)($cfgVideo['learning_flow'] ?? 'free_flow'))) : 'free_flow';
    $videoCompletionMode = strtolower(trim((string)($cfgVideo['video_completion_mode'] ?? 'strict')));

    $allFlatLessons = $summary['lessons'];
    $totalL = (int)$summary['total'];
    $doneL = (int)$summary['done'];
    $pct = $summary['percent'];

    $firstLesson = $allFlatLessons->first();
    $currentLesson = $firstLesson;
@endphp

{{-- ═══ TOP RETURN / NAVIGATION BAR ═══ --}}
<header class="lrn-header">
    <div class="lrn-header-left">
        <a href="{{ $hvBase }}/lop-hoc/{{ $lhp->id }}" class="lrn-head-btn" title="Quay lại chi tiết lớp học" aria-label="Quay lại chi tiết lớp học">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> <span>Quay lại lớp học</span>
        </a>
        <div class="lrn-head-divider"></div>
        <a href="{{ $hvBase }}" class="lrn-head-btn lrn-head-home" title="Quay lại trang chủ học viên">
            <i class="fa fa-home"></i> <span>Trang chủ</span>
        </a>
        <div class="lrn-head-divider"></div>
        <a href="{{ $hvBase }}/lop-hoc" class="lrn-head-btn" title="Danh sách các lớp học">
            <i class="fa fa-th-large"></i> <span>Lớp học của tôi</span>
        </a>
    </div>
</header>

<div class="lrn-wrap" id="lrnWrap">

    {{-- ═══ SIDEBAR ═══ --}}
    <div class="lrn-sb">
        {{-- Back + Title --}}
        <div class="lrn-sb-top">
            <div class="lrn-sb-title">{{ $lhp->ten_lop }}</div>
            <div class="lrn-sb-meta">
                @if($lhp->ten_gv && trim($lhp->ten_gv))<i class="fa fa-user"></i> {{ trim($lhp->ten_gv) }} &nbsp;·&nbsp; @endif
                <i class="fa fa-book"></i> {{ $totalL }} bài
            </div>
        </div>

        {{-- Progress --}}
        <div class="lrn-sb-progress">
            <div style="display:flex;justify-content:space-between;font-size:11px;color:#64748b;margin-bottom:5px">
                <span>Tiến độ</span>
                <span style="font-weight:700;color:var(--primary)">{{ $doneL }}/{{ $totalL }} · {{ $pct }}%</span>
            </div>
            <div class="lrn-sb-pbar">
                <div class="lrn-sb-pfill" style="width:{{ $pct }}%"></div>
            </div>
        </div>

        <div class="lrn-sb-tabs" role="tablist" aria-label="Nội dung lớp học">
            <button class="lrn-sb-tab" type="button" role="tab" id="lrn-tab-content" aria-selected="true" aria-controls="lrn-panel-content" data-sidebar-tab="content">Nội dung</button>
            <button class="lrn-sb-tab" type="button" role="tab" id="lrn-tab-materials" aria-selected="false" aria-controls="lrn-panel-materials" data-sidebar-tab="materials">Giáo trình &amp; Tài liệu</button>
        </div>

        {{-- Lesson list --}}
        <div class="lrn-sb-list" id="lrn-panel-content" role="tabpanel" aria-labelledby="lrn-tab-content" data-sidebar-panel="content">
            @forelse($curriculum as $ch)
            @php
                $chLessons = $ch->lessons ?? collect();
                $liveClass = $liveClassesByChapter->get($loop->index);
                $chapterTitle = trim((string) preg_replace('/^Buổi\s*\d+\s*[:.·-]?\s*/iu', '', trim((string) $ch->title)));
            @endphp
            @if($chLessons->isNotEmpty() || $liveClass)
            <div class="lrn-ch {{ !empty($ch->is_program_exam) ? 'exam' : '' }}">
                <div class="lrn-ch-head {{ $loop->first ? '' : 'collapsed' }}" data-session-index="{{ $loop->iteration }}" onclick="toggleChapter(this)">
                    <span><i class="fa fa-calendar-check-o" style="color:var(--primary);margin-right:8px"></i>Buổi {{ $loop->iteration }}@if($chapterTitle) · {{ \Illuminate\Support\Str::limit($chapterTitle, 42) }}@endif</span>
                    <span style="font-size:10px;color:#94a3b8;margin-left:4px">({{ $chLessons->count() + (int) (bool) $liveClass }})</span>
                    <i class="fa fa-chevron-down ch-arrow"></i>
                </div>
                <div class="lrn-ch-body" @if(!$loop->first) style="display:none" @endif>
                    @if($liveClass)
                        @php $joinUrl = $liveClass->meeting_view['join_url'] ?? null; @endphp
                        @if($joinUrl)
                            <a class="lrn-li lrn-live-class" href="{{ $joinUrl }}" target="_blank" rel="noopener noreferrer">
                        @else
                            <div class="lrn-li lrn-live-class" aria-disabled="true">
                        @endif
                                <span class="lrn-li-icon"><i class="fa fa-video-camera"></i></span>
                                <span class="lrn-li-name">Live Class<span class="lrn-live-class-time">{{ $liveClass->ngay_hoc }} · {{ substr((string) $liveClass->gio_bat_dau, 0, 5) }}@if($liveClass->gio_ket_thuc) – {{ substr((string) $liveClass->gio_ket_thuc, 0, 5) }}@endif</span></span>
                                <span class="lrn-li-badge badge-video">{{ $joinUrl ? 'Vào lớp' : 'Chưa mở' }}</span>
                        @if($joinUrl)
                            </a>
                        @else
                            </div>
                        @endif
                    @endif
                    @foreach($chLessons as $i => $l)
                    @php
                        $isAssessment = !empty($l->is_assessment_gate);
                        $isProgressCountable = (bool)($l->counts_toward_progress ?? empty($l->is_program_exam));
                        $progressId = $l->id ?? $l->source_id ?? $l->baigiang_id ?? null;
                        $isDone = $isAssessment ? !empty($l->is_passed_gate) : ($progressId && in_array($progressId, $progressIds));
                        $ctype = strtolower($l->content_type ?? '');
                        $isHomework = str_contains($ctype, 'homework') || str_contains($ctype, 'bai_tap') || str_contains($ctype, 'bai-tap') || $ctype === 'hw' || $ctype === 'center_hw';
                        $isExam = str_contains($ctype, 'quiz') || str_contains($ctype, 'exam') || str_contains($ctype, 'test') || str_contains($ctype, 'trac_nghiem') || str_contains($ctype, 'trac-nghiem');
                        $icon = 'fa-file-o';
                        $iconColor = '#64748b';

                        if (str_contains($ctype, 'video') || $ctype === 'bg') {
                            $icon = 'fa-play-circle';
                            $iconColor = '#ef4444';
                        } elseif (str_contains($ctype, 'audio')) {
                            $icon = 'fa-volume-up';
                            $iconColor = '#db2777';
                        } elseif (str_contains($ctype, 'scorm')) {
                            $icon = 'fa-cube';
                            $iconColor = '#8b5cf6';
                        } elseif (str_contains($ctype, 'xapi')) {
                            $icon = 'fa-code';
                            $iconColor = '#0ea5e9';
                        } elseif ($ctype === 'flashcard') {
                            $icon = 'fa-clone';
                            $iconColor = '#16a34a';
                        } elseif ($ctype === 'vocabulary') {
                            $icon = 'fa-book';
                            $iconColor = '#9333ea';
                        } elseif ($ctype === 'dialogue') {
                            $icon = 'fa-comments-o';
                            $iconColor = '#d97706';
                        } elseif ($isExam) {
                            $icon = 'fa-clipboard';
                            $iconColor = '#f43f5e';
                        } elseif ($isHomework) {
                            $icon = 'fa-pencil-square-o';
                            $iconColor = '#2563eb';
                        } elseif (str_contains($ctype, 'document') || str_contains($ctype, 'doc') || str_contains($ctype, 'pdf') || str_contains($ctype, 'file')) {
                            $icon = 'fa-file-text-o';
                            $iconColor = '#059669';
                        }
                        $storageType = $l->bg_storage_type ?? 'public';
                        $baigiangId = $l->baigiang_id ?? '';
                        $effectiveUrl = $l->content_url ?? '';
                        if ($baigiangId && !$effectiveUrl) {
                            $effectiveUrl = $l->bg_url ?? $l->bg_file_path ?? '';
                        }
                        $fileExt = strtolower(pathinfo(!empty($l->file_name) ? $l->file_name : (parse_url($effectiveUrl, PHP_URL_PATH) ?: ''), PATHINFO_EXTENSION));
                        $previewMode = '';
                        $materialId = (int) ($l->source_id ?? 0);
                        if ('document' === $ctype && $materialId) {
                            if ('pdf' === $fileExt) {
                                $effectiveUrl = $hvBase . '/lop-hoc/' . $lhp->id . '/tai-lieu/' . $materialId . '/preview-pdf';
                                $previewMode = 'pdf';
                            } elseif (in_array($fileExt, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'], true)) {
                                $effectiveUrl = $hvBase . '/lop-hoc/' . $lhp->id . '/tai-lieu/' . $materialId . '/preview-office';
                                $previewMode = 'office';
                            }
                        }
                        if (($isHomework || 'center_exam' === $ctype) && $effectiveUrl && !str_contains($effectiveUrl, 'class_id=')) {
                            $effectiveUrl .= (str_contains($effectiveUrl, '?') ? '&' : '?') . 'class_id=' . $lhp->id;
                        }
                        $startUrl = $l->start_url ?? '';
                        if (($isHomework || 'center_exam' === $ctype) && $startUrl) {
                            $startUrl .= str_contains($startUrl, '?') ? '&class_id=' . $lhp->id : '?class_id=' . $lhp->id;
                        }

                        $badgeText = '';
                        $badgeClass = '';

                        if ($isExam) {
                            $badgeText = 'Bài thi';
                            $badgeClass = 'badge-exam';
                        } elseif ($isHomework) {
                            $badgeText = 'Bài tập';
                            $badgeClass = 'badge-homework';
                        } elseif (str_contains($ctype, 'video') || $ctype === 'bg') {
                            $badgeText = 'Video';
                            $badgeClass = 'badge-video';
                        } elseif (str_contains($ctype, 'scorm')) {
                            $badgeText = 'Scorm';
                            $badgeClass = 'badge-scorm';
                        } elseif ($ctype === 'flashcard') {
                            $badgeText = 'Flashcard';
                            $badgeClass = 'badge-document';
                        } elseif ($ctype === 'vocabulary') {
                            $badgeText = 'Từ vựng';
                            $badgeClass = 'badge-document';
                        } elseif ($ctype === 'dialogue') {
                            $badgeText = 'Mẫu hội thoại';
                            $badgeClass = 'badge-document';
                        } elseif (str_contains($ctype, 'document') || str_contains($ctype, 'doc') || str_contains($ctype, 'pdf') || str_contains($ctype, 'file')) {
                            $badgeText = 'Tài liệu';
                            $badgeClass = 'badge-document';
                        }
                    @endphp
                    <div class="lrn-li {{ $isDone ? 'done' : '' }}"
                         id="li-{{ $progressId ?: 'item-' . $loop->parent->iteration . '-' . $loop->iteration }}"
                         data-id="{{ $progressId }}"
                         data-session-index="{{ $loop->parent->iteration }}"
                         data-type="{{ $ctype }}"
                         data-url="{{ $effectiveUrl }}"
                         data-preview-mode="{{ $previewMode }}"
                         data-ext="{{ $fileExt }}"
                         data-flashcards="{{ $l->flashcards_payload ?? '' }}"
                         data-vocabulary="{{ $l->vocabulary_payload ?? '' }}"
                         data-file-ext="{{ strtolower(pathinfo($l->file_name ?? '', PATHINFO_EXTENSION)) }}"
                         data-dialogue="{{ $l->dialogue_payload ?? '' }}"
                         data-title="{{ addslashes($l->title ?? 'Bài ' . ($i+1)) }}"
                         data-desc="{{ addslashes($l->description ?? '') }}"
                         data-done="{{ $isDone ? '1' : '0' }}"
                         data-progress-countable="{{ $isProgressCountable ? '1' : '0' }}"
                         data-required-for-unlock="{{ ($l->required_for_unlock ?? $isProgressCountable) ? '1' : '0' }}"
                         data-unlock-exclusion-reason="{{ $l->unlock_exclusion_reason ?? '' }}"
                         data-storage-type="{{ $storageType }}"
                         data-source-id="{{ $l->source_id ?? '' }}"
                         data-baigiang-id="{{ $baigiangId }}"
                         data-start-url="{{ $startUrl }}"
                         data-question-count="{{ $l->question_count ?? 0 }}"
                         data-max-attempts="{{ $l->max_attempts ?? 0 }}"
                         data-attempt-count="{{ $l->attempt_count ?? 0 }}"
                         data-remaining-attempts="{{ $l->remaining_attempts ?? '' }}"
                         data-can-start="{{ array_key_exists('can_start_assessment', (array) $l) ? (!empty($l->can_start_assessment) ? '1' : '0') : '1' }}"
                         data-best-score="{{ $l->best_score ?? 0 }}"
                         data-best-score-percent="{{ $l->best_score_percent ?? 0 }}"
                         data-pass-score="{{ $l->pass_score ?? 0 }}"
                         data-max-score="{{ $l->max_score ?? 0 }}"
                         data-wrong-score="{{ $l->wrong_score ?? 0 }}"
                         data-assessment="{{ !empty($l->is_assessment_gate) ? '1' : '0' }}"
                         data-homework="{{ $isHomework ? '1' : '0' }}"
                         data-passed="{{ !empty($l->is_passed_gate) ? '1' : '0' }}"
                         onclick="selectLesson(this)">
                        <span class="lrn-li-icon">
                            @if($isDone)
                                <i class="fa fa-check-circle" style="color:#10b981"></i>
                            @else
                                <i class="fa {{ $icon }}" style="color:{{ $iconColor }}"></i>
                            @endif
                        </span>
                        <span class="lrn-li-name">{{ $l->title ?? 'Bài '.($i+1) }}</span>
                        <div class="lrn-li-meta-right" style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0">
                            @if($badgeText)
                                <span class="lrn-li-badge {{ $badgeClass }}">{{ $badgeText }}</span>
                            @endif
                            @if($l->duration_seconds ?? null)
                                <span class="lrn-li-dur">{{ floor(($l->duration_seconds ?? 0) / 60) }}:{{ str_pad(($l->duration_seconds ?? 0) % 60, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @empty
            <div style="padding:40px 20px;text-align:center;color:#94a3b8">
                <i class="fa fa-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                Chưa có nội dung bài học
            </div>
            @endforelse
        </div>

        <div class="lrn-sb-list" id="lrn-panel-materials" role="tabpanel" aria-labelledby="lrn-tab-materials" data-sidebar-panel="materials" hidden>
            @forelse($taiLieu as $doc)
                    @php
                        $docId = $doc->id ?? null;
                        $docFilePath = $doc->file_path ?? $doc->url ?? '';
                        $ext = strtolower(pathinfo(!empty($doc->file_name) ? $doc->file_name : (parse_url($docFilePath, PHP_URL_PATH) ?: ''), PATHINFO_EXTENSION));
                        if (!$ext) {
                            $ext = strtolower($doc->loai ?? 'pdf');
                        }
                        $previewUrl = '';
                        $previewMode = 'direct';
                        if ($docId) {
                            if ($ext === 'pdf') {
                                $previewUrl = $hvBase . '/lop-hoc/' . $lhp->id . '/tai-lieu/' . $docId . '/preview-pdf';
                                $previewMode = 'pdf';
                            } elseif (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'], true)) {
                                $previewUrl = $hvBase . '/lop-hoc/' . $lhp->id . '/tai-lieu/' . $docId . '/preview-office';
                                $previewMode = 'office';
                            }
                        }
                        if (!$previewUrl) {
                            if (str_starts_with($docFilePath, 'http://') || str_starts_with($docFilePath, 'https://')) {
                                $previewUrl = $docFilePath;
                            } elseif (str_starts_with($docFilePath, '/storage/')) {
                                $previewUrl = asset(ltrim($docFilePath, '/'));
                            } elseif ($docFilePath) {
                                $previewUrl = asset('storage/' . ltrim($docFilePath, '/'));
                            }
                            if ($ext === 'pdf') {
                                $previewMode = 'pdf';
                            } elseif (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'], true)) {
                                $previewMode = 'office';
                            }
                        }
                        $docIcon = match(true) {
                            $ext === 'pdf' => 'fa-file-pdf-o',
                            in_array($ext, ['doc', 'docx', 'word']) => 'fa-file-word-o',
                            in_array($ext, ['xls', 'xlsx', 'excel']) => 'fa-file-excel-o',
                            in_array($ext, ['ppt', 'pptx']) => 'fa-file-powerpoint-o',
                            in_array($ext, ['zip', 'rar']) => 'fa-file-archive-o',
                            default => 'fa-file-text-o'
                        };
                        $iconColor = match(true) {
                            $ext === 'pdf' => '#ef4444',
                            in_array($ext, ['doc', 'docx', 'word']) => '#2563eb',
                            in_array($ext, ['xls', 'xlsx', 'excel']) => '#10b981',
                            in_array($ext, ['ppt', 'pptx']) => '#f59e0b',
                            default => 'var(--primary)'
                        };
                    @endphp
                    <div class="lrn-li"
                         id="li-doc-{{ $docId ?: $loop->iteration }}"
                         data-id="doc-{{ $docId ?: $loop->iteration }}"
                         data-doc-id="{{ $docId }}"
                         data-type="document"
                         data-preview-mode="{{ $previewMode }}"
                         data-url="{{ $previewUrl }}"
                         data-raw-url="{{ $docFilePath }}"
                         data-ext="{{ $ext }}"
                         data-title="{{ addslashes($doc->ten ?? 'Giáo trình') }}"
                         data-desc="{{ addslashes($doc->mo_ta ?? '') }}"
                         data-done="0"
                         onclick="selectLesson(this)">
                        <span class="lrn-li-icon"><i class="fa {{ $docIcon }}" style="color:{{ $iconColor }}"></i></span>
                        <span class="lrn-li-name">{{ $doc->ten ?? 'Giáo trình' }}</span>
                        <div class="lrn-li-meta-right" style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0">
                            <span class="lrn-li-badge badge-document">Giáo trình</span>
                            <span class="lrn-li-dur" style="text-transform:uppercase;font-size:9px;background:rgba(var(--primary-rgb),.1);color:var(--primary);padding:1px 5px;border-radius:4px">{{ strtoupper($ext) }}</span>
                        </div>
                    </div>
            @empty
                <div style="padding:30px 20px;text-align:center;color:#94a3b8">Chưa có giáo trình hoặc tài liệu.</div>
            @endforelse
        </div>
    </div>

    {{-- ═══ MAIN AREA ═══ --}}
    <div class="lrn-main">
        {{-- Top bar --}}
        <div class="lrn-topbar">
            <i class="fa fa-expand" style="cursor:pointer;color:#94a3b8" onclick="toggleFullscreen()" title="Toàn màn hình"></i>
            <span class="lrn-topbar-title" id="topbar-title">
                {{ $firstLesson ? ($firstLesson->title ?? 'Bài học') : 'Chọn bài học' }}
            </span>
            <span id="done-badge" style="display:none;padding:3px 10px;border-radius:20px;font-size:10px;font-weight:700;background:#d1fae5;color:#059669">
                <i class="fa fa-check"></i> Đã hoàn thành
            </span>
        </div>

        {{-- Content area — rendered dynamically via JS to support all storage types --}}
        <div class="lrn-area" id="lrnArea">
            <div class="lrn-area-placeholder">
                <div>
                    <i class="fa fa-play-circle-o"></i>
                    <h3 style="color:#475569;font-size:18px;margin-bottom:8px">{{ $lhp->ten_lop }}</h3>
                    <p style="font-size:13px">Đang tải bài học...</p>
                </div>
            </div>
        </div>


        {{-- Bottom navigation --}}
        <div class="lrn-bottom">
            <button class="lrn-nav-btn lrn-btn-prev" id="btnPrev" onclick="navLesson(-1)">
                ← BÀI TRƯỚC
            </button>

            <label class="lrn-done-check" id="doneCheckWrap">
                <input type="checkbox" id="doneCheck" onchange="markDone(this)">
                <span>Đánh dấu hoàn thành</span>
            </label>

            <button class="lrn-nav-btn lrn-btn-next" id="btnNext" onclick="navLesson(1)">
                BÀI TIẾP →
            </button>
        </div>
    </div>
</div>

<script src="{{ asset('js/center-dialogue-viewer.js') }}?v=2"></script>
<script>
// All lesson items
let allItems = Array.from(document.querySelectorAll('.lrn-li[data-id]'));
let lockItems = Array.from(document.querySelectorAll('.lrn-li[data-id][data-session-index]'));
let progressItems = Array.from(document.querySelectorAll('.lrn-li[data-id][data-session-index][data-progress-countable="1"]'));
let chapterHeads = Array.from(document.querySelectorAll('.lrn-ch-head[data-session-index]'));
let currentIdx = 0;
let learningFlow = String(@json($learningFlow) || 'free_flow').trim().toLowerCase();
let videoCompletionMode = String(@json($videoCompletionMode) || 'strict').trim().toLowerCase();

function showSidebarTab(tab) {
    document.querySelectorAll('[data-sidebar-tab]').forEach(button => {
        button.setAttribute('aria-selected', button.dataset.sidebarTab === tab ? 'true' : 'false');
    });
    document.querySelectorAll('[data-sidebar-panel]').forEach(panel => {
        panel.hidden = panel.dataset.sidebarPanel !== tab;
    });
}

document.querySelectorAll('[data-sidebar-tab]').forEach(button => {
    button.addEventListener('click', () => showSidebarTab(button.dataset.sidebarTab));
});

// Progress tracking
let progressIds = @json($progressIds);
let certificateState = @json($certificateStatus ?? null);
applyAssessmentLocks();

function getProgressItemId(rawId) {
    rawId = rawId || '';
    if (rawId.startsWith('doc-')) {
        return parseInt(rawId.replace('doc-', ''), 10);
    }

    return parseInt(rawId, 10);
}

function isLessonComplete(item) {
    return !!item && (item.classList.contains('done') || item.dataset.done === '1' || item.dataset.passed === '1');
}

function isSequentiallyAvailable(item) {
    if (learningFlow === 'free_flow' || !item || !item.dataset.sessionIndex) {
        return true;
    }

    return isSessionAvailable(item.dataset.sessionIndex);
}

function updateSequentialLocks() {
    lockItems.forEach((item) => {
        let locked = !isSequentiallyAvailable(item);
        item.dataset.locked = locked ? '1' : '0';
        item.classList.toggle('locked', locked);
        item.title = locked ? 'Cần hoàn thành bài trước để mở bài này' : '';
    });
}

function getSessionItems(sessionIndex) {
    return lockItems.filter(item => item.dataset.sessionIndex === String(sessionIndex));
}

function getSessionRequiredItems(sessionIndex) {
    return getSessionItems(sessionIndex).filter(item => item.dataset.requiredForUnlock === '1');
}

function isSessionComplete(sessionIndex) {
    const items = getSessionRequiredItems(sessionIndex);

    return items.every(item => isLessonComplete(item));
}

function isSessionAvailable(sessionIndex) {
    if (learningFlow === 'free_flow') {
        return true;
    }

    let index = parseInt(sessionIndex, 10);

    if (!index || index <= 1) {
        return true;
    }

    for (let previousIndex = 1; previousIndex < index; previousIndex++) {
        if (!isSessionComplete(previousIndex)) {
            return false;
        }
    }

    return true;
}

function updateChapterLocks() {
    chapterHeads.forEach((head) => {
        let locked = !isSessionAvailable(head.dataset.sessionIndex);
        head.dataset.locked = locked ? '1' : '0';
        head.classList.toggle('locked', locked);
        head.title = locked ? 'Buổi này đang bị khóa, bạn vẫn có thể mở để xem danh sách nội dung' : '';

    });
}

function enforceStrictVideo(video) {
    if (!video || videoCompletionMode !== 'strict') {
        return;
    }

    video.addEventListener('seeking', function () {
        const played = video.played;
        const seekable = video.seekable;
        const tolerance = 0.05;
        let maxWatched = seekable.length ? seekable.start(0) : 0;

        for (let index = 0; index < played.length; index++) {
            if (played.start(index) > maxWatched + tolerance) {
                break;
            }
            maxWatched = Math.max(maxWatched, played.end(index));
        }

        if (video.currentTime > maxWatched + tolerance) {
            video.currentTime = maxWatched;
        }
    });
    video.addEventListener('ratechange', function () {
        if (video.playbackRate !== 1) {
            video.playbackRate = 1;
        }
    });
}

function toggleChapter(head) {
    head.classList.toggle('collapsed');
    head.dataset.userCollapsed = head.classList.contains('collapsed') ? '1' : '0';
    let body = head.nextElementSibling;
    body.style.display = head.classList.contains('collapsed') ? 'none' : 'block';
}

/* ─── Loading & Error helpers ─── */
function showLoading(area) {
    area.innerHTML = '<div class="lrn-loading"><div class="lrn-spinner"></div><p style="font-size:13px;color:#64748b;margin:0">Đang tải nội dung...</p></div>';
}

function errHtml(msg) {
    return '<div class="lrn-err">'
        + '<i class="fa fa-exclamation-triangle"></i>'
        + '<h4>Không thể tải nội dung bài giảng</h4>'
        + '<p>' + (msg || 'Nội dung không thể tải lúc này. Vui lòng thử lại sau.') + '</p>'
        + '</div>';
}

function selectLesson(el) {
    if (el.dataset.locked === '1') {
        alert('Bạn cần hoàn thành bài trước để mở bài này.');
        return;
    }

    showSidebarTab(el.closest('[data-sidebar-panel]').dataset.sidebarPanel);
    document.querySelectorAll('.lrn-li').forEach(l => l.classList.remove('active'));
    el.classList.add('active');
    currentIdx = allItems.indexOf(el);

    let id    = el.dataset.id;
    let type  = el.dataset.type;
    let url   = el.dataset.url;
    let title = el.dataset.title;
    let desc  = el.dataset.desc;
    let isAssessment = el.dataset.assessment === '1';
    let isHomework = el.dataset.homework === '1'
        || type.includes('homework')
        || type.includes('bai_tap')
        || type.includes('bai-tap')
        || type === 'center_hw'
        || type === 'hw'
        || (url || '').includes('/bai-tap/');
    let isPassed = el.dataset.passed === '1';
    let progressItemId = getProgressItemId(id);
    let isDone = !el.dataset.sessionIndex ? false : isAssessment
        ? isPassed
        : (el.dataset.done === '1' || progressIds.includes(progressItemId));
    let storageType = el.dataset.storageType || 'public';
    let baigiangId  = el.dataset.baigiangId || '';
    let startUrl = el.dataset.startUrl || '';
    let questionCount = el.dataset.questionCount || '0';
    let maxAttempts = el.dataset.maxAttempts || '0';
    let attemptCount = el.dataset.attemptCount || '0';
    let remainingAttempts = el.dataset.remainingAttempts || '';
    let canStart = el.dataset.canStart !== '0';
    let bestScore = el.dataset.bestScore || '0';
    let bestScorePercent = el.dataset.bestScorePercent || '0';
    let passScore = el.dataset.passScore || '0';
    let maxScore = el.dataset.maxScore || '0';
    let wrongScore = el.dataset.wrongScore || '0';

    document.getElementById('topbar-title').textContent = title;
    document.getElementById('done-badge').style.display = isDone ? '' : 'none';

    let chk = document.getElementById('doneCheck');
    chk.checked = isDone;
    chk.dataset.lessonId = id;
    chk.dataset.assessment = isAssessment ? '1' : '0';
    chk.dataset.passed = isPassed ? '1' : '0';
    chk.disabled = videoCompletionMode === 'strict' || isAssessment || !!el.dataset.unlockExclusionReason;
    let doneWrap = document.getElementById('doneCheckWrap');
    doneWrap.style.display = el.dataset.sessionIndex ? 'flex' : 'none';
    doneWrap.classList.toggle('is-locked', chk.disabled);

    let area = document.getElementById('lrnArea');

    if (el.dataset.unlockExclusionReason) {
        const message = 'Bài chưa có tệp. Bạn có thể học bài tiếp theo trong khi chờ cập nhật.';
        area.innerHTML = errHtml(message);
        return;
    }

    showLoading(area);

    // Slight delay lets spinner render before heavy DOM work
    setTimeout(() => renderContent(area, type, url, title, desc, storageType, baigiangId, startUrl, questionCount, maxAttempts, attemptCount, remainingAttempts, canStart, bestScore, bestScorePercent, isPassed, passScore, maxScore, wrongScore), 40);

    el.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    updateNextButton();
}

/* ─── Content renderer with error handling ─── */
let currentBlobUrl = null;
let currentHlsInstance = null;

function destroyCurrentHls() {
    if (currentHlsInstance) {
        try {
            currentHlsInstance.destroy();
        } catch (e) {}
        currentHlsInstance = null;
    }
}

function isHlsVideoUrl(url) {
    if (!url) return false;
    try {
        let parsedUrl = new URL(url, window.location.origin);
        return parsedUrl.pathname.toLowerCase().endsWith('.m3u8') || parsedUrl.pathname.toLowerCase().includes('.m3u8');
    } catch (e) {
        return url.toLowerCase().includes('.m3u8');
    }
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

function renderHlsVideo(video, url, area, title) {
    destroyCurrentHls();
    if (window.Hls && window.Hls.isSupported()) {
        class ProgramHlsLoader extends window.Hls.DefaultConfig.loader {
            load(context, config, callbacks) {
                context.url = resolveLegacyCloudworksSegmentUrl(context, currentHlsInstance);
                super.load(context, config, callbacks);
            }
        }
        let hls = new window.Hls({
            loader: ProgramHlsLoader,
            startLevel: 0,
            capLevelToPlayerSize: true
        });
        currentHlsInstance = hls;
        hls.loadSource(url);
        hls.attachMedia(video);
        hls.on(window.Hls.Events.MANIFEST_PARSED, function() {
            video.play().catch(function() {});
        });
        let recoveryAttempts = 0;
        hls.on(window.Hls.Events.ERROR, function(event, data) {
            if (!data.fatal) return;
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
            destroyCurrentHls();
            area.innerHTML = errHtml('Không thể phát video HLS. Vui lòng thử lại hoặc liên hệ quản trị viên nếu lỗi tiếp diễn.');
        });
    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
        video.src = url;
        video.load();
        video.play().catch(function() {});
        video.addEventListener('error', function() {
            area.innerHTML = errHtml('Không thể phát video. File có thể bị lỗi hoặc không còn tồn tại.');
        }, { once: true });
    } else {
        area.innerHTML = errHtml('Trình duyệt của bạn không hỗ trợ định dạng video này.');
    }
}

function renderContent(area, type, url, title, desc, storageType, baigiangId, startUrl, questionCount, maxAttempts, attemptCount, remainingAttempts, canStart, bestScore, bestScorePercent, isPassed, passScore, maxScore, wrongScore) {
    // Revoke previous blob URL to free memory
    if (currentBlobUrl) {
        URL.revokeObjectURL(currentBlobUrl);
        currentBlobUrl = null;
    }

    storageType = storageType || 'public';
    baigiangId = baigiangId || '';

    if (type === 'flashcard') {
        renderFlashcardContent(area, allItems[currentIdx]?.dataset.flashcards || '', url, title);
        return;
    }
    if (type === 'vocabulary') {
        renderVocabularyContent(area, allItems[currentIdx]?.dataset.vocabulary || '', url, title, allItems[currentIdx]?.dataset.sourceId || '', allItems[currentIdx]?.dataset.fileExt || '');
        return;
    }
    if (type === 'dialogue') {
        window.CenterDialogueViewer.render(area, allItems[currentIdx]?.dataset.dialogue || '', url, title);
        return;
    }

    if (type.includes('video') || type === 'bg') {
        // Protected video (R2 or Google Drive): server proxy → blob URL / chunked streaming
        if ((storageType === 'r2_protected' || storageType === 'google_drive') && baigiangId) {
            renderProtectedVideo(area, baigiangId, title, desc);
            return;
        }

        if (!url || (!url.startsWith('http') && !url.startsWith('/') && !url.startsWith('blob:'))) {
            area.innerHTML = errHtml('Video chưa có đường dẫn hợp lệ. Vui lòng liên hệ giảng viên hoặc admin.');
            return;
        }
        if (url.includes('youtube.com') || url.includes('youtu.be')) {
            destroyCurrentHls();
            let m = url.match(/(?:v=|\/embed\/|\.be\/)([a-zA-Z0-9_-]+)/);
            if (!m) { area.innerHTML = errHtml('Link YouTube không hợp lệ.'); return; }
            let embedUrl = 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1&enablejsapi=1&origin=' + encodeURIComponent(window.location.origin);
            let wmInfo = "{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study Protected' }}";
            area.innerHTML = `<div class="lrn-video-container" id="lrnVideoContainer">
                <iframe src="${embedUrl}" id="lrnYoutubeFrame" allowfullscreen></iframe>
                <div id="lrnWatermark" class="lrn-watermark">${wmInfo}</div>
            </div>${detailHtml(title, type, desc)}`;
            initYoutubeCompletion('lrnYoutubeFrame');
        } else {
            destroyCurrentHls();
            let wmInfo = "{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study Protected' }}";
            area.innerHTML = `<div class="lrn-video-container" id="lrnVideoContainer">
                <video controls autoplay preload="metadata" id="lrnVid"
                       controlsList="nodownload noremoteplayback" disablePictureInPicture oncontextmenu="return false">
                </video>
                <div id="lrnWatermark" class="lrn-watermark">${wmInfo}</div>
            </div>${detailHtml(title, type, desc)}`;
            let vid = document.getElementById('lrnVid');
            if (vid) {
                enforceStrictVideo(vid);
                vid.addEventListener('play', () => initMovingWatermark());
                vid.addEventListener('ended', () => autoCompleteLearningItem(allItems[currentIdx]));
                if (isHlsVideoUrl(url)) {
                    renderHlsVideo(vid, url, area, title);
                } else {
                    vid.src = url;
                    vid.addEventListener('error', () => { area.innerHTML = errHtml('Không thể phát video. File có thể bị lỗi hoặc không còn tồn tại.'); });
                    vid.play().catch(() => {});
                }
            }
        }
        initMovingWatermark();

    } else if (type.includes('quiz') || type.includes('exam') || type.includes('test') || type.includes('trac_nghiem') || type.includes('trac-nghiem') || type.includes('bai_tap') || type.includes('homework') || type === 'center_hw') {
        let isQuiz = type.includes('quiz') || type.includes('exam') || type.includes('test') || type.includes('trac_nghiem') || type.includes('trac-nghiem');
        let btnUrl = startUrl || url || '#';

        if (!isQuiz && btnUrl !== '#') {
            openAssessmentFrame(btnUrl);
            return;
        }

        if (isQuiz) {
            let actualStartUrl = startUrl || btnUrl;
            let durationText = '—';
            let remainingText = remainingAttempts === '' ? '—' : remainingAttempts;
            let bestScoreText = Number(bestScore || 0).toLocaleString('vi-VN', { maximumFractionDigits: 2 });
            let bestPercentText = Number(bestScorePercent || 0).toLocaleString('vi-VN', { maximumFractionDigits: 2 });
            let statusAlertHtml = '';

            if (isPassed) {
                statusAlertHtml = `<div class="lrn-test-alert success"><i class="fa fa-check-circle"></i> Bạn đã hoàn thành bài thi. Điểm cao nhất hiện tại đạt yêu cầu.</div>`;
            } else if (!canStart) {
                statusAlertHtml = '<div class="lrn-test-alert warn"><i class="fa fa-exclamation-triangle"></i> Bạn đã hết lượt thi. Số lần tham dự còn lại: 0.</div>';
            }

            let startButtonHtml = actualStartUrl !== '#'
                ? `<button type="button" class="lrn-quiz-btn" ${canStart ? '' : 'disabled'} ${canStart ? `onclick="openAssessmentFrame('${actualStartUrl.replace(/'/g, "\\'")}')"` : ''}>Bắt đầu</button>`
                : '<p style="color:#94a3b8;font-size:13px">Link bài làm chưa được thiết lập</p>';
            let activeEl = allItems[currentIdx];
            if (activeEl && activeEl.querySelector('.lrn-li-dur')) {
                durationText = activeEl.querySelector('.lrn-li-dur').textContent.trim();
            }

            area.innerHTML = `<div class="lrn-test-shell">
                <div class="lrn-test-card">
                    <div class="lrn-test-icon"><i class="fa fa-clipboard"></i></div>
                    <div class="lrn-test-title">${title}</div>
                    <div class="lrn-test-sub">${desc || 'Hãy đọc kỹ yêu cầu và đáp án. Chú ý đến thời gian làm bài.'}</div>
                    <div class="lrn-test-summary">
                        <div class="lrn-test-stat">
                            <div class="lrn-test-head">Điểm cao nhất</div>
                            <div class="lrn-test-val">${bestScoreText}</div>
                            <div class="lrn-test-subval">Mục tiêu: ${passScore || '0'}%</div>
                        </div>
                        <div class="lrn-test-stat">
                            <div class="lrn-test-head">Tỷ lệ cao nhất</div>
                            <div class="lrn-test-val">${bestPercentText}%</div>
                            <div class="lrn-test-subval">${isPassed ? 'Đã đạt yêu cầu' : 'Chưa đạt yêu cầu'}</div>
                        </div>
                        <div class="lrn-test-stat">
                            <div class="lrn-test-head">Lượt còn lại</div>
                            <div class="lrn-test-val">${remainingText}</div>
                            <div class="lrn-test-subval">Đã thi ${attemptCount || '0'}/${maxAttempts || '—'} lượt</div>
                        </div>
                    </div>
                    <div class="lrn-test-meta">
                        <div class="lrn-test-meta-row">
                            <div class="lrn-test-meta-item">
                                <div class="lrn-test-head">Thời gian</div>
                                <div class="lrn-test-subval">${durationText}</div>
                            </div>
                            <div class="lrn-test-meta-item">
                                <div class="lrn-test-head">Số câu hỏi</div>
                                <div class="lrn-test-subval">${questionCount || '0'}</div>
                            </div>
                            <div class="lrn-test-meta-item">
                                <div class="lrn-test-head">Điểm tối đa</div>
                                <div class="lrn-test-subval">${maxScore || '0'}</div>
                            </div>
                            <div class="lrn-test-meta-item">
                                <div class="lrn-test-head">Điểm câu sai</div>
                                <div class="lrn-test-subval">${wrongScore || '0'}</div>
                            </div>
                        </div>
                        <div class="lrn-test-meta-row">
                            <div class="lrn-test-meta-item">
                                <div class="lrn-test-head">Tiêu đề</div>
                                <div class="lrn-test-subval">${title}</div>
                            </div>
                            <div class="lrn-test-meta-item" style="grid-column: span 3;">
                                <div class="lrn-test-head">Mô tả</div>
                                <div class="lrn-test-subval">${desc || 'Đề kiểm tra trực tuyến'}</div>
                            </div>
                        </div>
                    </div>
                    ${statusAlertHtml}
                    <div class="lrn-test-note">* Lưu ý: Hãy chuẩn bị kỹ trước khi làm bài. Không thể quay lại thao tác trước đó sau khi xác nhận.</div>
                    <div class="lrn-test-actions">
                        ${startButtonHtml}
                    </div>
                </div>
            </div>`;
        } else {
            area.innerHTML = `<div style="padding:40px 20px;overflow-y:auto">
                <div class="lrn-quiz-card">
                    <div class="lrn-quiz-icon" style="background:#dbeafe;color:#2563eb"><i class="fa fa-file-text"></i></div>
                    <div class="lrn-quiz-title">${title}</div>
                    <div class="lrn-quiz-desc">${desc || 'Nộp bài tập theo yêu cầu.'}</div>
                    ${btnUrl !== '#' ? `<a href="${btnUrl}" class="lrn-quiz-btn"><i class="fa fa-arrow-right"></i> Bắt đầu làm bài</a>` : '<p style="color:#94a3b8;font-size:13px">Link bài làm chưa được thiết lập</p>'}
                </div></div>`;
        }

    } else if (type === 'document') {
        if (!url) { area.innerHTML = placeholder('fa-paperclip', title, 'Tài liệu chưa có đường dẫn'); return; }
        let ext = (allItems[currentIdx]?.dataset.ext || url.split('?')[0].split('.').pop() || '').toLowerCase();
        let previewMode = allItems[currentIdx]?.dataset.previewMode || '';

        if (previewMode === 'office' || ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'].includes(ext)) {
            renderOfficeViewer(area, url, title);
            return;
        }

        if (previewMode === 'pdf' || ext === 'pdf') {
            renderPdfDocument(area, url, title);
            return;
        }

        if (ext === 'zip') {
            renderZipDocument(area, url, title);
            return;
        }

        if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(ext)) {
            renderImageViewer(area, url, title);
            return;
        }

        renderGenericDocumentViewer(area, url, title, ext);

    } else {
        if (url) {
            area.innerHTML = `<iframe src="${url}"></iframe>${desc ? detailHtml(title, type, desc) : ''}`;
        } else {
            area.innerHTML = placeholder('fa-file-o', title, desc || 'Nội dung học tập');
        }
    }
}

function renderFlashcardContent(area, payloadText, url, title) {
    let payload = {};
    try { payload = JSON.parse(payloadText || '{}'); } catch (error) {}
    const cards = Array.isArray(payload.cards)
        ? payload.cards.filter(card => typeof card.front === 'string' && typeof card.back === 'string' && card.front.trim() && card.back.trim())
        : [];

    if (!cards.length) {
        area.innerHTML = '<div class="lrn-flashcard-study"><div class="lrn-flashcard-progress"></div></div>';
        const study = area.querySelector('.lrn-flashcard-study');
        study.querySelector('.lrn-flashcard-progress').textContent = title;
        if (url) {
            try {
                const target = new URL(url, window.location.origin);
                if (['http:', 'https:'].includes(target.protocol)) {
                    const link = document.createElement('a');
                    link.href = target.href;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.className = 'lrn-flashcard-link';
                    link.textContent = 'Mở Flashcard';
                    study.appendChild(link);
                }
            } catch (error) {}
        }
        if (!study.querySelector('a')) {
            const message = document.createElement('p');
            message.textContent = 'Bộ thẻ này chưa có nội dung.';
            study.appendChild(message);
        }
        return;
    }

    area.innerHTML = '<div class="lrn-flashcard-study"><div class="lrn-flashcard-progress"></div><button type="button" class="lrn-flashcard-card" aria-label="Lật thẻ"><span class="lrn-flashcard-side"></span><span class="lrn-flashcard-text"></span><span class="lrn-flashcard-hint">Bấm vào thẻ để lật</span></button><div class="lrn-flashcard-controls"><button type="button" class="lrn-flashcard-prev">← Thẻ trước</button><button type="button" class="lrn-flashcard-flip">Lật thẻ</button><button type="button" class="lrn-flashcard-next">Thẻ sau →</button></div></div>';
    let index = 0;
    let flipped = false;
    const card = area.querySelector('.lrn-flashcard-card');
    const prev = area.querySelector('.lrn-flashcard-prev');
    const next = area.querySelector('.lrn-flashcard-next');
    const render = function() {
        area.querySelector('.lrn-flashcard-progress').textContent = 'Thẻ ' + (index + 1) + ' / ' + cards.length;
        area.querySelector('.lrn-flashcard-side').textContent = flipped ? 'Mặt sau' : 'Mặt trước';
        area.querySelector('.lrn-flashcard-text').textContent = flipped ? cards[index].back : cards[index].front;
        card.classList.toggle('is-back', flipped);
        prev.disabled = index === 0;
        next.disabled = index === cards.length - 1;
    };
    const flip = function() { flipped = !flipped; render(); };
    card.addEventListener('click', flip);
    area.querySelector('.lrn-flashcard-flip').addEventListener('click', flip);
    prev.addEventListener('click', function() { index--; flipped = false; render(); });
    next.addEventListener('click', function() { index++; flipped = false; render(); });
    render();
}

function renderVocabularyContent(area, payloadText, url, title, sourceId, fileExt) {
    let payload = {};
    try { payload = JSON.parse(payloadText || '{}'); } catch (error) {}
    const words = Array.isArray(payload.words) ? payload.words : [];
    if (!words.length && !String(payload.content || '').trim() && (fileExt === 'pdf' || String(url || '').split('?')[0].toLowerCase().endsWith('.pdf'))) {
        const previewUrl = sourceId
            ? (@json((bool)session('is_center_sv'))
                ? @json($hvBase . '/lop-hoc/' . $lhp->id . '/tu-vung/') + encodeURIComponent(sourceId) + '/preview-pdf'
                : '/admincp/center/tai-lieu/' + encodeURIComponent(sourceId) + '/preview-pdf')
            : url;
        renderPdfDocument(area, previewUrl, title);
        return;
    }
    area.innerHTML = '<div class="lrn-vocabulary"><h3></h3><div class="lrn-vocabulary-table-wrap"><table><thead><tr><th>#</th><th>Từ vựng</th><th>Cách đọc</th><th>Nghĩa</th><th>Ví dụ</th><th>Dịch ví dụ</th></tr></thead><tbody></tbody></table></div></div>';
    area.querySelector('h3').textContent = title;
    if (!words.length) {
        const wrap = area.querySelector('.lrn-vocabulary-table-wrap');
        wrap.replaceChildren();
        if (typeof payload.content === 'string' && payload.content.trim()) {
            const content = document.createElement('div');
            content.style.cssText = 'white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.7;padding:16px';
            content.textContent = payload.content;
            wrap.appendChild(content);
        }
        if (!wrap.childElementCount && url) {
            try {
                const target = new URL(url, window.location.origin);
                if (['http:', 'https:'].includes(target.protocol)) {
                    const extension = target.pathname.split('.').pop().toLowerCase();
                    if (['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt'].includes(extension)) {
                        const viewer = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)
                            ? document.createElement('img') : document.createElement('iframe');
                        viewer.src = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(extension)
                            ? 'https://view.officeapps.live.com/op/view.aspx?src=' + encodeURIComponent(target.href) : target.href;
                        viewer.style.cssText = 'display:block;width:100%;height:70vh;min-height:480px;border:0;object-fit:contain;background:#fff';
                        viewer.title = 'Xem file từ vựng';
                        wrap.appendChild(viewer);
                    } else if (['drive.google.com', 'docs.google.com'].includes(target.hostname)) {
                        const link = document.createElement('a');
                        link.href = target.href;
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                        link.className = 'lrn-flashcard-link';
                        link.textContent = 'Mở danh sách từ vựng trên Drive';
                        wrap.appendChild(link);
                    } else {
                        wrap.textContent = 'Định dạng file này chưa hỗ trợ xem trực tiếp.';
                    }
                }
            } catch (error) {}
        }
        if (!wrap.childElementCount && !wrap.textContent.trim()) wrap.textContent = 'Danh sách này chưa có từ vựng.';
        return;
    }
    const body = area.querySelector('tbody');
    words.forEach(function(word, index) {
        const row = document.createElement('tr');
        [index + 1, word.term, word.reading, word.meaning, word.example, word.translation].forEach(function(value) {
            const cell = document.createElement('td');
            cell.textContent = value || '';
            row.appendChild(cell);
        });
        body.appendChild(row);
    });
}

/* ─── Protected Video: Blob URL Masking + Chunked Streaming ─── */
const BLOB_SIZE_LIMIT = 100 * 1024 * 1024; // 100MB — above this, use chunked streaming

async function renderProtectedVideo(area, baigiangId, title, desc) {
    destroyCurrentHls();
    let wmInfo = "{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study Protected' }}";
    let hvBase = "{{ config('app.is_center') ? '/hoc-vien' : '/sv/center' }}";
    let INFO_URL = hvBase + '/api/center/hls-info/' + baigiangId;
    let STREAM_BASE = hvBase + '/api/center/video-stream/' + baigiangId;

    area.innerHTML = `<div class="lrn-video-container" id="lrnVideoContainer">
        <video controls preload="metadata" id="lrnVid"
               controlsList="nodownload noremoteplayback" disablePictureInPicture oncontextmenu="return false">
            <p style="color:rgba(255,255,255,.5);padding:20px">Đang tải video...</p>
        </video>
        <div id="lrnWatermark" class="lrn-watermark">${wmInfo}</div>
        <div id="videoLoadingOverlay" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,0.95);z-index:10;flex-direction:column;gap:12px;">
            <div style="width:40px;height:40px;border:3px solid rgba(255,255,255,0.1);border-top-color:var(--primary-light);border-radius:50%;animation:lrnSpin 0.8s linear infinite"></div>
            <div style="color:rgba(255,255,255,0.6);font-size:13px" id="videoLoadingText">Đang tải video bảo mật...</div>
        </div>
    </div>${detailHtml(title, 'video', desc)}`;

    let video = document.getElementById('lrnVid');
    if (!video) return;
    enforceStrictVideo(video);
    video.addEventListener('ended', () => autoCompleteLearningItem(allItems[currentIdx]));

    try {
        let infoRes = await fetch(INFO_URL, {
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        if (!infoRes.ok) throw new Error('Info failed');
        let infoData = await infoRes.json();

        let overlay = document.getElementById('videoLoadingOverlay');
        
        if (infoData.hls_url) {
            if (overlay) overlay.remove();
            
            let controlsHtml = '<div id="qualitySelectorContainer" style="margin-top:10px;color:#fff;font-size:13px;position:absolute;top:10px;right:10px;z-index:2147483647;background:rgba(0,0,0,0.6);padding:6px 10px;border-radius:6px;display:flex;align-items:center;backdrop-filter:blur(4px);"><label style="margin-right:8px;opacity:0.9;font-weight:500;">Chất lượng:</label><select id="hlsQualitySelect" style="background:#1e293b;color:#fff;border:1px solid #475569;border-radius:4px;padding:4px 8px;font-size:12px;cursor:pointer;outline:none;"><option value="-1">Tự động (Auto)</option></select></div>';
            let container = document.getElementById('lrnVideoContainer');
            if (container) container.insertAdjacentHTML('beforeend', controlsHtml);

            function initPlayer() {
                if (Hls.isSupported()) {
                    class CustomLoader extends Hls.DefaultConfig.loader {
                        load(context, config, callbacks) {
                            if (context.keyInfo || (context.url && context.url.indexOf('/hls-key/') !== -1)) {
                                if (context.url.indexOf('token=') === -1) {
                                    const sep = context.url.indexOf('?') === -1 ? '?' : '&';
                                    context.url = context.url + sep + 'token=' + encodeURIComponent(infoData.hls_key_token);
                                }
                            }
                            super.load(context, config, callbacks);
                        }
                    }
                    let hls = new Hls({
                        loader: CustomLoader,
                        xhrSetup: function(xhr, url) {
                            xhr.withCredentials = true;
                        }
                    });
                    currentHlsInstance = hls;
                    hls.loadSource(infoData.hls_url);
                    hls.attachMedia(video);
                    
                    hls.on(Hls.Events.MANIFEST_PARSED, function() {
                        let select = document.getElementById('hlsQualitySelect');
                        if (select) {
                            hls.levels.forEach((level, index) => {
                                let name = level.name || (level.height ? level.height + 'p' : 'Chất lượng ' + (index + 1));
                                select.innerHTML += '<option value="' + index + '">' + name + '</option>';
                            });
                            select.addEventListener('change', function() {
                                hls.currentLevel = parseInt(this.value);
                            });
                        }
                        video.play().catch(()=>{});
                    });
                    
                    hls.on(Hls.Events.ERROR, function(event, data) {
                        if (data.fatal) {
                            hls.destroy();
                            playProtectedFallback(video, infoData.fallback_stream_url, area);
                        }
                    });
                } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                    video.src = infoData.hls_url;
                    video.play().catch(()=>{});
                }
            }

            if (typeof Hls === 'undefined') {
                let script = document.createElement('script');
                script.src = "{{ asset('vendor/hls.js/hls.min.js') }}";
                script.onerror = function() {
                    let cdnScript = document.createElement('script');
                    cdnScript.src = 'https://cdn.jsdelivr.net/npm/hls.js@1';
                    cdnScript.onload = initPlayer;
                    document.head.appendChild(cdnScript);
                };
                script.onload = initPlayer;
                document.head.appendChild(script);
            } else {
                initPlayer();
            }

        } else {
            await playProtectedFallback(video, infoData.fallback_stream_url || (STREAM_BASE + '?token=' + (infoData.token||'')), area, infoData.file_size || 0);
        }

        video.addEventListener('play', () => initMovingWatermark());

    } catch (err) {
        area.innerHTML = errHtml('Không thể tải video này. Vui lòng thử lại sau hoặc liên hệ quản trị viên.');
        let overlay = document.getElementById('videoLoadingOverlay');
        if (overlay) overlay.remove();
    }

    initMovingWatermark();
}

async function playProtectedFallback(video, streamUrl, area, fileSize = 0) {
    if (!streamUrl) {
        area.innerHTML = errHtml('Video chưa có nguồn phát hợp lệ.');
        return;
    }

    let overlay = document.getElementById('videoLoadingOverlay');
    let hideOverlay = function() {
        if (overlay) overlay.remove();
    };
    video.addEventListener('error', function() {
        area.innerHTML = errHtml('Không thể phát video. File có thể bị lỗi hoặc không còn tồn tại.');
    }, { once: true });
    video.addEventListener('loadeddata', hideOverlay, { once: true });
    video.addEventListener('canplay', function() {
        this.play().catch(() => {});
    }, { once: true });

    if (fileSize > BLOB_SIZE_LIMIT) {
        let loadingText = document.getElementById('videoLoadingText');
        if (loadingText) loadingText.textContent = 'Đang chuẩn bị video dung lượng lớn...';
        video.src = streamUrl;
        video.load();
        return;
    }

    let streamRes = await fetch(streamUrl);
    if (!streamRes.ok) throw new Error('Stream failed');
    currentBlobUrl = URL.createObjectURL(await streamRes.blob());
    video.src = currentBlobUrl;
    video.load();
}

function detailHtml(title, type, desc) {
    if (!desc) return '';
    return `<div class="lrn-detail-panel">
        <div class="lrn-detail-title">${title}</div>
        <div class="lrn-detail-meta"><span>${type}</span></div>
        <div class="lrn-detail-desc">${desc}</div>
    </div>`;
}

function placeholder(icon, title, sub) {
    return `<div class="lrn-area-placeholder">
        <div><i class="fa ${icon}"></i>
            <h3 style="color:#475569;font-size:18px;margin-bottom:8px">${title}</h3>
            <p style="font-size:13px;max-width:400px">${sub}</p>
        </div></div>`;
}

function openAssessmentFrame(url) {
    url = appendIframeMode(url);
    let area = document.getElementById('lrnArea');
    area.innerHTML = `<div class="lrn-test-frame-wrap"><iframe class="lrn-test-frame" id="lrnAssessmentFrame" src="${url}"></iframe></div>`;

    let frame = document.getElementById('lrnAssessmentFrame');
    if (frame) {
        frame.addEventListener('load', function () {
            try {
                let frameUrl = frame.contentWindow.location.href || '';
                if (isAssessmentRedirectFallback(frameUrl)) {
                    restoreActiveAssessmentCard('Bai thi khong kha dung');
                    return;
                }

                if (frameUrl.includes('submitted=1') || isAssessmentFrameSubmitted(frame)) {
                    markAssessmentSubmitted(null);
                }
            } catch (e) {
            }
        });
    }
}

function isAssessmentRedirectFallback(frameUrl) {
    try {
        let current = new URL(frameUrl, window.location.origin);
        let path = current.pathname.replace(/\/+$/, '');
        let hvBase = "{{ config('app.is_center') ? '/hoc-vien' : '/sv/center' }}";

        return path === hvBase + '/thi' || path === hvBase + '/quiz';
    } catch (e) {
        return false;
    }
}

function restoreActiveAssessmentCard(message) {
    let activeEl = allItems[currentIdx];

    if (!activeEl) {
        return;
    }

    activeEl.dataset.canStart = '0';
    let area = document.getElementById('lrnArea');
    renderContent(
        area,
        activeEl.dataset.type || '',
        activeEl.dataset.url || '',
        activeEl.dataset.title || '',
        activeEl.dataset.desc || '',
        activeEl.dataset.storageType || 'public',
        activeEl.dataset.baigiangId || '',
        activeEl.dataset.startUrl || '',
        activeEl.dataset.questionCount || '0',
        activeEl.dataset.maxAttempts || '0',
        activeEl.dataset.attemptCount || '0',
        activeEl.dataset.remainingAttempts || '',
        false,
        activeEl.dataset.bestScore || '0',
        activeEl.dataset.bestScorePercent || '0',
        activeEl.dataset.passed === '1',
        activeEl.dataset.passScore || '0',
        activeEl.dataset.maxScore || '0',
        activeEl.dataset.wrongScore || '0'
    );

    let card = area.querySelector('.lrn-test-card');
    if (card) {
        card.querySelectorAll('.lrn-test-alert.warn').forEach(el => el.remove());
        card.insertAdjacentHTML('beforeend', `<div class="lrn-test-alert warn"><i class="fa fa-exclamation-triangle"></i> ${message}</div>`);
    }
}

function isAssessmentFrameSubmitted(frame) {
    let doc = frame.contentDocument || frame.contentWindow.document;

    if (!doc) {
        return false;
    }

    return !!(
        doc.getElementById('submittedHomeworkTop')
        || doc.querySelector('.hwd-submitted-files')
        || doc.body.textContent.includes('Xem bài đã nộp')
    );
}

function appendIframeMode(url) {
    if (!url) {
        return url;
    }

    let res = url.includes('?') ? `${url}&iframe=1` : `${url}?iframe=1`;
    let classId = '{{ $lhp->id ?? "" }}';
    if (classId && !res.includes('class_id=')) {
        res += `&class_id=${classId}`;
    }
    return res;
}

let pdfJsLoader = null;
function loadPdfJs() {
    if (!pdfJsLoader) {
        pdfJsLoader = import(@json(asset('js/pdf.min.js'))).then((pdfjsLib) => {
            pdfjsLib.GlobalWorkerOptions.workerSrc = @json(asset('js/pdf.worker.min.js'));
            return pdfjsLib;
        });
    }

    return pdfJsLoader;
}

let jsZipLoader = null;
function loadJsZip() {
    if (window.JSZip) {
        return Promise.resolve(window.JSZip);
    }

    if (!jsZipLoader) {
        jsZipLoader = new Promise((resolve, reject) => {
            let script = document.createElement('script');
            script.src = '/vendor/jszip/dist/jszip.min.js';
            script.onload = () => resolve(window.JSZip);
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }

    return jsZipLoader;
}

async function renderDocxDocument(area, url, title) {
    area.innerHTML = `<div class="lrn-doc-reader">
        <div class="lrn-pdf-status"><span>${title}</span><span id="lrnDocStatus">Dang tai tai lieu...</span></div>
        <div class="lrn-doc-page" id="lrnDocPage"></div>
    </div>`;

    let page = document.getElementById('lrnDocPage');
    let status = document.getElementById('lrnDocStatus');

    try {
        let JSZip = await loadJsZip();
        let res = await fetch(url, { credentials: 'same-origin' });

        if (!res.ok) {
            throw new Error('Cannot fetch document');
        }

        let docBuffer = await res.arrayBuffer();
        let zip = JSZip.loadAsync ? await JSZip.loadAsync(docBuffer) : new JSZip().load(docBuffer);
        let xmlFile = zip.file('word/document.xml');

        if (!xmlFile) {
            throw new Error('Missing document.xml');
        }

        let xmlText = xmlFile.async ? await xmlFile.async('text') : xmlFile.asText();
        let doc = new DOMParser().parseFromString(xmlText, 'application/xml');
        let body = doc.getElementsByTagNameNS('*', 'body')[0];
        let html = body ? docxBodyToHtml(body) : '';

        page.innerHTML = html || '<p>Tai lieu khong co noi dung hien thi.</p>';
        if (status) {
            status.textContent = 'Da tai xong';
        }
        setTimeout(() => autoCompleteLearningItem(allItems[currentIdx]), 800);
    } catch (err) {
        renderOfficeDocument(area, url, title);
    }
}

function renderOfficeDocument(area, url, title) {
    let absoluteUrl = new URL(url, window.location.origin).href;
    let officeUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(absoluteUrl);

    area.innerHTML = `<div class="lrn-doc-reader" style="padding:0">
        <iframe class="lrn-office-frame" src="${officeUrl}" title="${escapeHtml(title)}"></iframe>
    </div>`;
}

window.addEventListener('message', event => {
    if (event.data?.type !== 'homework-docx-fullscreen') return;
    const frame = document.querySelector('.lrn-doc-frame');
    if (!frame || event.source !== frame.contentWindow) return;
    frame.classList.toggle('lrn-doc-expanded', event.data.expanded === true);
});

async function renderOfficeViewer(area, url, title) {
    area.innerHTML = '<div class="lrn-loading"><div class="lrn-spinner"></div><p>Đang tải tài liệu...</p></div>';
    const loading = area.firstElementChild;
    const item = allItems[currentIdx];

    try {
        const previewUrl = new URL(url, window.location.origin);
        if (previewUrl.origin !== window.location.origin) throw new Error('Invalid preview origin');
        const response = await fetch(previewUrl.href, { credentials: 'same-origin' });
        if (!response.ok) throw new Error('Preview failed');
        if (!loading.isConnected) return;
        const contentType = response.headers.get('content-type') || '';

        if (contentType.includes('application/pdf')) {
            const pdfData = await response.arrayBuffer();
            if (!loading.isConnected) return;
            await renderPdfDocument(area, url, title, pdfData);
            return;
        }

        if (!contentType.includes('text/html')) throw new Error('Unsupported preview');
        const html = await response.text();
        if (!loading.isConnected) return;
        const policy = response.headers.get('content-security-policy');
        if (!policy || !/<head(?:\s[^>]*)?>/i.test(html)) throw new Error('Missing preview policy');
        const securedHtml = html.replace(/<head(?:\s[^>]*)?>/i, head => head
            + '<meta http-equiv="Content-Security-Policy" content="' + escapeHtml(policy) + '">');
        area.innerHTML = '<iframe class="lrn-doc-frame" sandbox="allow-scripts" allow="fullscreen" allowfullscreen title="' + escapeHtml(title) + '"></iframe>';
        area.querySelector('iframe').srcdoc = securedHtml;
        autoCompleteLearningItem(item);
    } catch (error) {
        if (loading.isConnected) area.innerHTML = errHtml('Không thể hiển thị tài liệu này.');
    }
}

function renderImageViewer(area, url, title) {
    area.innerHTML = `
        <div style="display:flex;flex-direction:column;height:100%;background:#0f172a;">
            <div style="padding:10px 16px;background:#1e293b;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;color:#fff;">
                <div style="font-weight:700;font-size:14px;display:flex;align-items:center;gap:8px;">
                    <i class="fa fa-file-image-o" style="color:#38bdf8"></i> <span>${escapeHtml(title)}</span>
                </div>
            </div>
            <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:20px;overflow:auto;">
                <img src="${url}" alt="${escapeHtml(title)}" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px;box-shadow:0 10px 30px rgba(0,0,0,0.5);">
            </div>
        </div>
    `;
    setTimeout(() => autoCompleteLearningItem(allItems[currentIdx]), 1000);
}

function renderGenericDocumentViewer(area, url, title, ext) {
    area.innerHTML = `<div class="lrn-doc-scroll" style="height:100%;overflow:auto;padding:60px 20px;text-align:center">
        <i class="fa fa-file-text-o" style="font-size:64px;color:#cbd5e1;display:block;margin-bottom:16px"></i>
        <div style="font-size:18px;font-weight:700;color:#1e293b;margin-bottom:8px">${escapeHtml(title)}</div>
        <div style="font-size:13px;color:#64748b">Định dạng file (.${escapeHtml(ext)}) chưa hỗ trợ xem trực tiếp.</div>
    </div>`;
}

async function renderZipDocument(area, url, title) {
    area.innerHTML = `<div class="lrn-doc-scroll" style="height:100%;overflow:auto;padding:28px;max-width:960px;margin:auto;width:100%;box-sizing:border-box">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px"><i class="fa fa-file-archive-o" style="font-size:28px;color:#f59e0b"></i><div><strong>${escapeHtml(title)}</strong><div style="font-size:12px;color:#64748b;margin-top:3px">Đang giải nén tài liệu...</div></div></div>
        <div id="lrnZipContent" style="border:1px solid #e2e8f0;border-radius:12px;background:#fff;padding:16px"></div>
    </div>`;
    let content = document.getElementById('lrnZipContent');

    try {
        let JSZip = await loadJsZip();
        let response = await fetch(url, { credentials: 'same-origin' });

        if (!response.ok) throw new Error('Cannot fetch archive');

        let zip = await JSZip.loadAsync(await response.arrayBuffer());
        let files = Object.values(zip.files).filter(file => !file.dir && !file.name.startsWith('__MACOSX/'));

        if (!files.length) throw new Error('Archive is empty');

        let supported = files.filter(file => /\.(pdf|txt|md|csv|json|html?|jpg|jpeg|png|gif|webp)$/i.test(file.name));
        content.innerHTML = `<div style="font-size:13px;color:#475569;margin-bottom:12px">Đã giải nén ${files.length} tệp. Chọn tệp để xem trực tiếp.</div><div id="lrnZipFiles" style="display:grid;gap:6px"></div><div id="lrnZipPreview" style="margin-top:16px"></div>`;
        let list = document.getElementById('lrnZipFiles');

        (supported.length ? supported : files).forEach(file => {
            let button = document.createElement('button');
            button.type = 'button';
            button.className = 'lrn-head-btn';
            button.style.cssText = 'color:#334155;background:#f8fafc;border-color:#e2e8f0;justify-content:flex-start;text-align:left;white-space:normal';
            button.textContent = file.name;
            button.addEventListener('click', async () => renderZipFile(file));
            list.appendChild(button);
        });

        async function renderZipFile(file) {
            let preview = document.getElementById('lrnZipPreview');
            let extension = file.name.split('.').pop().toLowerCase();
            let blob = await file.async('blob');
            let objectUrl = URL.createObjectURL(blob);

            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                preview.innerHTML = `<img src="${objectUrl}" alt="${escapeHtml(file.name)}" style="max-width:100%;max-height:65vh;display:block;margin:auto;object-fit:contain">`;
            } else if (extension === 'pdf') {
                preview.innerHTML = `<iframe src="${objectUrl}" title="${escapeHtml(file.name)}" style="width:100%;height:65vh;border:1px solid #e2e8f0;border-radius:8px"></iframe>`;
            } else {
                let text = await file.async('text');
                preview.innerHTML = `<pre style="margin:0;max-height:65vh;overflow:auto;white-space:pre-wrap;overflow-wrap:anywhere;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px">${escapeHtml(text)}</pre>`;
                URL.revokeObjectURL(objectUrl);
            }
        }
        setTimeout(() => autoCompleteLearningItem(allItems[currentIdx]), 1000);
    } catch (error) {
        content.innerHTML = '<div style="color:#b91c1c;font-size:13px">Không thể mở hoặc giải nén tệp ZIP này.</div>';
    }
}

function docxBodyToHtml(body) {
    let parts = [];

    Array.from(body.childNodes).forEach((node) => {
        if (node.nodeType !== 1) {
            return;
        }

        if (node.localName === 'p') {
            let text = docxParagraphText(node);
            if (text !== '') {
                parts.push(`<p>${escapeHtml(text)}</p>`);
            }
            return;
        }

        if (node.localName === 'tbl') {
            parts.push(docxTableToHtml(node));
        }
    });

    return parts.join('');
}

function docxParagraphText(paragraph) {
    let chunks = [];

    Array.from(paragraph.getElementsByTagNameNS('*', 'r')).forEach((run) => {
        Array.from(run.childNodes).forEach((node) => {
            if (node.nodeType !== 1) {
                return;
            }

            if (node.localName === 't') {
                chunks.push(node.textContent || '');
            } else if (node.localName === 'tab') {
                chunks.push('    ');
            } else if (node.localName === 'br') {
                chunks.push('\n');
            }
        });
    });

    return chunks.join('').trim();
}

function docxTableToHtml(table) {
    let rows = Array.from(table.getElementsByTagNameNS('*', 'tr')).map((row) => {
        let cells = Array.from(row.getElementsByTagNameNS('*', 'tc')).map((cell) => {
            let cellText = Array.from(cell.getElementsByTagNameNS('*', 'p'))
                .map(docxParagraphText)
                .filter(Boolean)
                .map(escapeHtml)
                .join('<br>');

            return `<td>${cellText}</td>`;
        }).join('');

        return `<tr>${cells}</tr>`;
    }).join('');

    return `<table>${rows}</table>`;
}

function escapeHtml(value) {
    return String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;')
        .replace(/\n/g, '<br>');
}

async function renderPdfDocument(area, url, title, pdfData = null) {
    area.innerHTML = '<div class="lrn-pdf-reader"><div class="lrn-pdf-status"><span></span><span>Đang tải tài liệu...</span></div><div class="lrn-pdf-pages"></div></div>';
    const reader = area.querySelector('.lrn-pdf-reader');
    const status = reader.querySelector('.lrn-pdf-status');
    const pages = reader.querySelector('.lrn-pdf-pages');
    const item = allItems[currentIdx];
    status.firstElementChild.textContent = title;

    try {
        const pdfjsLib = await loadPdfJs();
        if (!pdfData) {
            const response = await fetch(url, { credentials: 'same-origin' });
            if (!response.ok) {
                throw new Error('Preview failed');
            }
            pdfData = await response.arrayBuffer();
        }
        const pdf = await pdfjsLib.getDocument({ data: pdfData }).promise;

        for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
            if (!reader.isConnected) return;
            const page = await pdf.getPage(pageNumber);
            const viewport = page.getViewport({ scale: 1.35 });
            const canvas = document.createElement('canvas');
            canvas.className = 'lrn-pdf-page';
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            pages.appendChild(canvas);
            await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
            status.lastElementChild.textContent = pageNumber + '/' + pdf.numPages + ' trang';
        }

        if (reader.isConnected) autoCompleteLearningItem(item);
    } catch (error) {
        if (reader.isConnected) status.lastElementChild.textContent = 'Không thể hiển thị tài liệu PDF.';
    }
}

async function initPdfFallbackCompletion(area, url, item) {
    if (!item || item.classList.contains('done')) {
        return;
    }

    let frame = document.getElementById('lrnDocFrame');
    let pageCount = await countPdfPages(url);

    if (pageCount <= 1) {
        setTimeout(() => autoCompleteLearningItem(item), 800);
        return;
    }

    if (pageCount > 1) {
        watchScrollToEnd(area, item);
    }
}

async function countPdfPages(url) {
    try {
        let response = await fetch(url, { headers: { 'Accept': 'application/pdf' } });
        let buffer = await response.arrayBuffer();
        let text = new TextDecoder('latin1').decode(buffer);
        let matches = text.match(/\/Type\s*\/Page\b/g);

        return matches ? matches.length : 1;
    } catch (err) {
        return 1;
    }
}

function watchScrollToEnd(scrollEl, item) {
    if (!scrollEl || !item || item.classList.contains('done')) {
        return;
    }

    let checkEnd = function () {
        let reachedEnd = scrollEl.scrollTop + scrollEl.clientHeight >= scrollEl.scrollHeight - 12;

        if (reachedEnd) {
            scrollEl.removeEventListener('scroll', checkEnd);
            autoCompleteLearningItem(item);
        }
    };

    scrollEl.addEventListener('scroll', checkEnd);
    setTimeout(checkEnd, 500);
}

let youtubeApiPromise = null;
function loadYoutubeApi() {
    if (window.YT && window.YT.Player) {
        return Promise.resolve(window.YT);
    }

    if (!youtubeApiPromise) {
        youtubeApiPromise = new Promise((resolve) => {
            let previous = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = function () {
                if (typeof previous === 'function') {
                    previous();
                }
                resolve(window.YT);
            };
            let script = document.createElement('script');
            script.src = 'https://www.youtube.com/iframe_api';
            document.head.appendChild(script);
        });
    }

    return youtubeApiPromise;
}

function initYoutubeCompletion(frameId) {
    loadYoutubeApi().then((YT) => {
        let maxWatched = 0;
        new YT.Player(frameId, {
            events: {
                onReady: function (event) {
                    if (videoCompletionMode !== 'strict') {
                        return;
                    }

                    setInterval(function () {
                        let player = event.target;
                        let current = player.getCurrentTime ? player.getCurrentTime() : 0;

                        if (current > maxWatched + 2) {
                            player.seekTo(maxWatched, true);
                            return;
                        }

                        if (current > maxWatched) {
                            maxWatched = current;
                        }

                        if (player.getPlaybackRate && player.getPlaybackRate() !== 1) {
                            player.setPlaybackRate(1);
                        }
                    }, 1000);
                },
                onStateChange: function (event) {
                    if (event.data === YT.PlayerState.ENDED) {
                        autoCompleteLearningItem(allItems[currentIdx]);
                    }
                }
            }
        });
    }).catch(() => {});
}

window.addEventListener('message', function (event) {
    let data = event.data || {};

    if (!['homework_submitted', 'quiz_submitted', 'exam_submitted', 'assessment_submitted'].includes(data.action)) {
        return;
    }

    markAssessmentSubmitted(data.homework_id || data.quiz_id || data.exam_id || data.assessment_id);
});

function markAssessmentSubmitted(assessmentId) {
    let submittedId = parseInt(assessmentId, 10);
    let matched = false;

    if (submittedId) {
        allItems.forEach(function (li) {
            let type = li.dataset.type || '';
            let isSubmittableAssessment = li.dataset.assessment === '1'
                || li.dataset.homework === '1'
                || type.includes('homework')
                || type.includes('bai_tap')
                || type.includes('bai-tap')
                || type === 'center_hw'
                || type === 'hw'
                || type.includes('quiz')
                || type.includes('exam')
                || type.includes('test')
                || type.includes('trac_nghiem')
                || type.includes('trac-nghiem')
                || (li.dataset.url || '').includes('/bai-tap/');
            let sourceId = parseInt(li.dataset.sourceId || '', 10);

            if (!isSubmittableAssessment || sourceId !== submittedId) {
                return;
            }

            markLessonItemCompleted(li);
            matched = true;
        });
    }

    if (!matched && allItems[currentIdx]) {
        let activeItem = allItems[currentIdx];
        let activeType = activeItem.dataset.type || '';
        let activeIsSubmittableAssessment = activeItem.dataset.assessment === '1'
            || activeItem.dataset.homework === '1'
            || activeType.includes('homework')
            || activeType.includes('bai_tap')
            || activeType.includes('bai-tap')
            || activeType === 'center_hw'
            || activeType === 'hw'
            || activeType.includes('quiz')
            || activeType.includes('exam')
            || activeType.includes('test')
            || activeType.includes('trac_nghiem')
            || activeType.includes('trac-nghiem')
            || (activeItem.dataset.url || '').includes('/bai-tap/');

        if (activeIsSubmittableAssessment) {
            markLessonItemCompleted(activeItem);
        }
    }

    applyAssessmentLocks();
    updateProgress();
}

function markLessonItemCompleted(li) {
        li.dataset.done = '1';
        li.dataset.passed = '1';
        li.dataset.homework = '1';
        li.dataset.attemptCount = String(Math.max(1, parseInt(li.dataset.attemptCount || '0', 10)));
        li.classList.add('done');

        let iconEl = li.querySelector('.lrn-li-icon i');
        if (iconEl) {
            iconEl.className = 'fa fa-check-circle';
            iconEl.style.color = '#10b981';
        }

        if (li.classList.contains('active')) {
            let doneCheck = document.getElementById('doneCheck');
            if (doneCheck) {
                doneCheck.checked = true;
                doneCheck.dataset.passed = '1';
            }
            document.getElementById('done-badge').style.display = '';
        }
}

function autoCompleteLearningItem(li) {
    if (!li || !li.dataset.sessionIndex || li.classList.contains('done')) {
        return;
    }

    if (li.dataset.assessment === '1') {
        markLessonItemCompleted(li);
        applyAssessmentLocks();
        updateProgress();
        return;
    }

    let rawLessonId = li.dataset.id || '';
    let lessonId = getProgressItemId(rawLessonId);

    if (!lessonId) {
        return;
    }

    fetch('{{ $hvBase }}/progress', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ item_type: 'lesson', item_id: lessonId, center_lhp_id: {{ (int)$lhp->id }}, completed: 1, manual: 0 })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            markLessonItemCompleted(li);
            if (!progressIds.includes(lessonId)) {
                progressIds.push(lessonId);
            }
            updateCertificateState(data.certificate || null);
            applyAssessmentLocks();
            updateProgress();
        } else if (data.message) {
            alert(data.message);
        }
    });
}

function navLesson(dir) {
    if (dir > 0 && isLastLessonSelected() && getCertificateId()) {
        window.location.href = getCertificateUrl();
        return;
    }

    let next = currentIdx + dir;
    while (next >= 0 && next < allItems.length && allItems[next].dataset.locked === '1') {
        next += dir;
    }

    if (next < 0 || next >= allItems.length) return;
    selectLesson(allItems[next]);
}

function applyAssessmentLocks() {
    updateSequentialLocks();
    updateChapterLocks();
}

function markDone(chk) {
    let rawLessonId = chk.dataset.lessonId || '';
    let lessonId = getProgressItemId(rawLessonId);
    let itemType = rawLessonId.startsWith('doc-') ? 'document' : 'lesson';
    let completed = chk.checked ? 1 : 0;
    if (!lessonId) return;
    if (!completed) {
        chk.checked = true;
        return;
    }
    if (chk.dataset.assessment === '1') {
        chk.checked = chk.dataset.passed === '1';
        return;
    }

    fetch('{{ $hvBase }}/progress', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ item_type: itemType, item_id: lessonId, center_lhp_id: {{ (int)$lhp->id }}, completed: completed, manual: 1 })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            let li = document.getElementById('li-' + lessonId);
            if (!li && rawLessonId.startsWith('doc-')) {
                li = document.getElementById('li-' + rawLessonId);
            }
            if (li) {
                li.dataset.done = completed ? '1' : '0';
                let iconEl = li.querySelector('.lrn-li-icon i');
                if (completed) {
                    li.classList.add('done');
                    if (iconEl) { iconEl.className = 'fa fa-check-circle'; iconEl.style.color = '#10b981'; }
                    if (!progressIds.includes(lessonId)) progressIds.push(lessonId);
                } else {
                    li.classList.remove('done');
                    progressIds = progressIds.filter(x => x !== lessonId);
                }
            }
            updateCertificateState(data.certificate || null);
            document.getElementById('done-badge').style.display = completed ? '' : 'none';
            applyAssessmentLocks();
            updateProgress();
        } else {
            chk.checked = false;
            if (data.message) {
                alert(data.message);
            }
        }
    });
}

function updateProgress() {
    let lessonItems = progressItems;
    let total = lessonItems.length;
    let done  = lessonItems.filter(l => l.classList.contains('done')).length;
    let pct   = total > 0 ? Math.round(done / total * 100) : 0;
    let fill  = document.querySelector('.lrn-sb-pfill');
    if (fill) fill.style.width = pct + '%';
    let label = document.querySelector('.lrn-sb-progress span:last-child');
    if (label) label.textContent = done + '/' + total + ' · ' + pct + '%';
}

function updateCertificateState(status) {
    if (!status) {
        return;
    }

    certificateState = status;
    updateNextButton();
}

function getCertificateId() {
    return certificateState && certificateState.certificate && certificateState.certificate.id
        ? certificateState.certificate.id
        : null;
}

function getCertificateUrl() {
    return '{{ $hvBase }}/chung-chi/' + getCertificateId() + '/in';
}

function isLastLessonSelected() {
    if (progressItems.length > 0) {
        return allItems[currentIdx] === progressItems[progressItems.length - 1];
    }

    return allItems.length > 0 && currentIdx >= allItems.length - 1;
}

function updateNextButton() {
    let btn = document.getElementById('btnNext');
    if (!btn) {
        return;
    }

    if (isLastLessonSelected() && getCertificateId()) {
        btn.classList.remove('lrn-btn-next');
        btn.classList.add('lrn-btn-cert');
        btn.innerHTML = '<i class="fa fa-certificate"></i> Xem chứng chỉ';
        btn.title = 'Xem chứng chỉ hoàn thành';
        return;
    }

    btn.classList.remove('lrn-btn-cert');
    btn.classList.add('lrn-btn-next');
    btn.innerHTML = 'BÀI TIẾP →';
    btn.title = '';
}

function syncAssessmentIcons() {
    allItems.forEach(function (li) {
        if (li.classList.contains('done')) {
            return;
        }

        let type = li.dataset.type || '';
        let isExam = type.includes('quiz')
            || type.includes('exam')
            || type.includes('test')
            || type.includes('trac_nghiem')
            || type.includes('trac-nghiem');

        if (!isExam) {
            return;
        }

        let iconEl = li.querySelector('.lrn-li-icon i');
        if (iconEl) {
            iconEl.className = 'fa fa-clipboard';
            iconEl.style.color = '#f43f5e';
        }
    });
}

function toggleFullscreen() {
    let el = document.getElementById('lrnArea');
    if (el.requestFullscreen) el.requestFullscreen();
    else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
}

if (allItems.length > 0) {
    syncAssessmentIcons();
    // Render the first lesson dynamically (supports all storage types)
    selectLesson(allItems[0]);
}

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
function initMovingWatermark() {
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
document.addEventListener('DOMContentLoaded', initMovingWatermark);
setTimeout(initMovingWatermark, 1500);

// Cleanup: revoke blob URL when leaving page
window.addEventListener('beforeunload', function() {
    if (currentBlobUrl) {
        URL.revokeObjectURL(currentBlobUrl);
    }
});
</script>
@endsection

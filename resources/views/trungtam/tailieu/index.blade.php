@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-dialogue-viewer.css') }}?v=2">
<script src="{{ asset('js/center-dialogue-viewer.js') }}?v=2"></script>
<script src="{{ asset('js/center-vocabulary-editor.js') }}?v=2"></script>
<style>
:root {
    --tl-primary: var(--primary-color, #1E3A8A);
    --tl-primary-hover: var(--primary-dark, #172554);
    --tl-gradient: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A), var(--primary-light, #3B82F6));
    --tl-radius: 16px;
    --tl-card: #ffffff;
    --tl-border: #e2e8f0;
    --tl-bg: #f8fafc;
    --tl-text-main: #0f172a;
    --tl-text-muted: #475569;
    --tl-shadow-soft: 0 12px 30px rgba(var(--primary-rgb, 30, 58, 138), 0.06);
}
.right_col { background: var(--tl-bg) !important; }
.tl-top-panel { margin-bottom: 24px; }
.tl-header {background: var(--tl-gradient);border-radius: 24px;padding: 32px 36px;color: #fff;box-shadow: 0 20px 40px rgba(var(--primary-rgb, 2, 132, 199), 0.16);position: relative;overflow: hidden;}
.tl-header::before {content: '';position: absolute;top: -80px;right: -60px;width: 260px;height: 260px;background: radial-gradient(circle, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 72%);border-radius: 50%;pointer-events: none;}
.tl-header::after {content: '';position: absolute;left: 36%;bottom: -120px;width: 420px;height: 220px;background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0) 70%);pointer-events: none;}
.tl-header-layout { position: relative; display: grid; grid-template-columns: minmax(0, 1.3fr) 340px; gap: 28px; align-items: stretch; z-index: 1; }
.tl-kicker { display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; margin-bottom: 16px; border-radius: 999px; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18); font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.tl-header h3 { margin: 0 0 10px; font-weight: 800; font-size: 32px; line-height: 1.1; position: relative; letter-spacing: -0.02em; color: #ffffff !important; }
.tl-header p { margin: 0; max-width: 680px; opacity: 0.9; font-size: 14px; line-height: 1.6; position: relative; }
.tl-header-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 20px; }
.tl-header-tag { display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; border-radius: 10px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-size: 12px; font-weight: 600; }
.tl-header-side { display: flex; flex-direction: column; gap: 16px; justify-content: space-between; }
.tl-header-actions { display: flex; justify-content: flex-end; }
.tl-header-upload { background: rgba(255,255,255,0.95); color: var(--tl-primary); border: none; border-radius: 12px; padding: 12px 20px; font-weight: 800; font-size: 13px; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1); transition: all 0.2s ease; cursor: pointer; }
.tl-header-upload:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.15); background: #ffffff; color: var(--tl-primary-hover); }
.tl-header-metrics { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.tl-header-metric { padding: 14px 16px; border-radius: 14px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(8px); min-height: 80px; display: flex; flex-direction: column; justify-content: center; }
.tl-header-metric .num { display: block; font-size: 22px; font-weight: 800; line-height: 1.1; margin-bottom: 4px; }
.tl-header-metric .lbl { display: block; font-size: 11px; opacity: 0.85; line-height: 1.3; }
.tl-top-tools { display: grid; grid-template-columns: 1.2fr .8fr; gap: 20px; margin-top: 20px; }
@media (max-width: 991.98px) {
    .tl-header-layout { grid-template-columns: 1fr !important; gap: 20px !important; }
    .tl-top-tools { grid-template-columns: 1fr !important; gap: 16px !important; }
    .tl-header h3 { font-size: 24px !important; }
}
@media (max-width: 640px) {
    .tl-header { padding: 20px 18px !important; border-radius: 16px !important; }
    .tl-header-side { gap: 12px !important; }
    .tl-header-actions { justify-content: stretch !important; }
    .tl-header-upload { width: 100% !important; justify-content: center !important; }
    .tl-row { flex-direction: column !important; align-items: flex-start !important; padding: 14px !important; }
}
.tl-tool-card { background: #ffffff; border: 1px solid var(--tl-border); border-radius: 18px; padding: 20px; box-shadow: var(--tl-shadow-soft); }
.tl-tool-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
.tl-tool-head h4 { margin: 0; font-size: 15px; font-weight: 800; color: var(--tl-text-main); }
.tl-tool-head p { margin: 4px 0 0; font-size: 12px; color: var(--tl-text-muted); }
.tl-counter-pill { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 12px; border-radius: 10px; background: rgba(var(--primary-rgb, 2, 132, 199), 0.08); color: var(--tl-primary); font-size: 13px; font-weight: 800; }
.tl-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
.tl-tab { padding: 8px 14px; border-radius: 10px; font-size: 12px; font-weight: 700; border: 1px solid var(--tl-border); background: #ffffff; cursor: pointer; text-decoration: none !important; color: var(--tl-text-muted); transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 6px; }
.tl-tab:hover { background: var(--tl-bg); color: var(--tl-primary); border-color: rgba(var(--primary-rgb, 2, 132, 199), 0.3); transform: translateY(-1px); }
.tl-tab.active { background: var(--tl-primary); color: #fff; border-color: var(--tl-primary); box-shadow: 0 8px 16px rgba(var(--primary-rgb, 2, 132, 199), 0.2); }
.tl-tab.active i { color: #fff !important; }
.tl-dropzone { border: 2px dashed #cbd5e1; border-radius: 16px; padding: 24px 20px; text-align: center; cursor: pointer; background: #f8fafc; transition: all 0.2s ease; }
.tl-dropzone:hover { border-color: var(--tl-primary); background: #f0f9ff; }
.tl-filter { background: #fff; border-radius: 18px; border: 1px solid var(--tl-border); padding: 18px 20px; margin-bottom: 20px; display: flex; gap: 16px; align-items: center; flex-wrap: wrap; box-shadow: var(--tl-shadow-soft); }
.tl-filter-main { flex: 1; min-width: 260px; }
.tl-filter-label { display: block; margin-bottom: 8px; font-size: 12px; font-weight: 800; color: var(--tl-text-main); text-transform: uppercase; letter-spacing: .06em; }
.tl-filter-input-wrap { position: relative; }
.tl-filter-input-wrap .fa { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 15px; }
.tl-filter input { width: 100%; border: 1.5px solid var(--tl-border); border-radius: 12px; padding: 12px 16px 12px 42px; font-size: 13px; background: #f8fafc; transition: all .2s; }
.tl-filter input:focus { border-color: #64748b !important; outline: none; background: #fff; box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15) !important; }
.tl-filter-side { display: flex; align-items: center; gap: 8px; margin-left: auto; }
.tl-filter-summary { padding: 10px 14px; border-radius: 10px; background: #f8fafc; border: 1px solid var(--tl-border); font-size: 12px; color: var(--tl-text-muted); font-weight: 700; white-space: nowrap; }
.tl-filter-summary strong { color: var(--tl-primary); }
.tl-filter-tag { display: inline-flex; align-items: center; gap: 6px; padding: 10px 14px; border-radius: 10px; background: rgba(var(--primary-rgb, 2, 132, 199), 0.08); color: var(--tl-primary); font-size: 12px; font-weight: 800; }
.tl-row { display: flex; align-items: center; gap: 20px; background: #fff; border: 1px solid var(--tl-border); border-radius: 16px; padding: 16px 24px; margin-bottom: 12px; transition: all .25s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 2px 8px rgba(0, 0, 0, 0.015); }
.tl-row:hover { border-color: var(--tl-primary); transform: translateY(-2px); box-shadow: 0 10px 25px rgba(var(--primary-rgb, 2, 132, 199), 0.1); }
.tl-thumb { width: 68px; height: 68px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0; position: relative; box-shadow: inset 0 -3px 0 rgba(0,0,0,0.05); }
.tl-thumb-pdf{background:#fee2e2;color:#dc2626}.tl-thumb-word{background:#e0e7ff;color:#4338ca}.tl-thumb-ppt{background:#fef3c7;color:#d97706}.tl-thumb-excel{background:#d1fae5;color:#059669}.tl-thumb-image{background:#f5f3ff;color:#7c3aed}.tl-thumb-video{background:#ede9fe;color:#7c3aed}.tl-thumb-audio{background:#e0f2fe;color:#0284c7}.tl-thumb-youtube{background:#fee2e2;color:#ef4444}.tl-thumb-drive{background:#e0e7ff;color:#3b82f6}.tl-thumb-flashcard{background:#dcfce7;color:#16a34a}.tl-thumb-dialogue{background:#fef3c7;color:#ca8a04}.tl-thumb-vocabulary{background:#f3e8ff;color:#9333ea}.tl-thumb-scorm{background:#ffedd5;color:#ea580c}.tl-thumb-xapi{background:#ffe4e6;color:#e11d48}.tl-thumb-homework_template{background:#f1f5f9;color:#475569}.tl-thumb-speaking_prompt{background:#ecfdf5;color:#059669}.tl-thumb-ai_prompt{background:#f0f9ff;color:#0284c7}.tl-thumb-archive{background:#ecfeff;color:#0891b2}.tl-thumb-other{background:#f1f5f9;color:#64748b}
.tl-info { flex: 1; min-width: 0; }
.tl-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tl-desc { font-size: 13px; color: var(--tl-text-muted); margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
.tl-meta { font-size: 12px; color: #94a3b8; display: flex; gap: 16px; flex-wrap: wrap; }
.tl-meta span { display: flex; align-items: center; gap: 5px; }
.tl-type-badge { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 3px 10px; border-radius: 8px; display: inline-block; margin-bottom: 5px; }
.tl-type-pdf{background:#fee2e2;color:#dc2626}.tl-type-word{background:#e0e7ff;color:#4338ca}.tl-type-ppt{background:#fef3c7;color:#d97706}.tl-type-excel{background:#d1fae5;color:#059669}.tl-type-image{background:#f5f3ff;color:#7c3aed}.tl-type-video{background:#ede9fe;color:#7c3aed}.tl-type-audio{background:#e0f2fe;color:#0284c7}.tl-type-youtube{background:#fee2e2;color:#ef4444}.tl-type-drive{background:#e0e7ff;color:#3b82f6}.tl-type-flashcard{background:#dcfce7;color:#16a34a}.tl-type-dialogue{background:#fef3c7;color:#ca8a04}.tl-type-vocabulary{background:#f3e8ff;color:#9333ea}.tl-type-scorm{background:#ffedd5;color:#ea580c}.tl-type-xapi{background:#ffe4e6;color:#e11d48}.tl-type-homework_template{background:#f1f5f9;color:#475569}.tl-type-speaking_prompt{background:#ecfdf5;color:#059669}.tl-type-ai_prompt{background:#f0f9ff;color:#0284c7}.tl-type-archive{background:#ecfeff;color:#0891b2}.tl-type-other{background:#f1f5f9;color:#64748b}
.tl-stats { text-align: right; flex-shrink: 0; min-width: 100px; border-right: 1px solid var(--tl-border); padding-right: 20px; margin-right: 4px; }
.act-btn, a.act-btn, button.act-btn { width: 34px !important; height: 34px !important; min-width: 34px !important; max-width: 34px !important; min-height: 34px !important; max-height: 34px !important; border-radius: 10px !important; border: none !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; font-size: 14px !important; cursor: pointer !important; transition: all .15s ease !important; text-decoration: none !important; box-sizing: border-box !important; outline: none !important; flex-shrink: 0 !important; padding: 0 !important; margin: 0 !important; line-height: 1 !important; vertical-align: middle !important; }
.act-btn i, a.act-btn i, button.act-btn i { font-size: 14px !important; line-height: 1 !important; display: inline-block !important; }
.act-btn.btn-view, .act-btn.btn-eye { background: #e0f2fe !important; color: #0284c7 !important; }
.act-btn.btn-view:hover, .act-btn.btn-eye:hover { background: #bae6fd !important; color: #0369a1 !important; transform: translateY(-1px) !important; }
.act-btn.btn-edit { background: #fef3c7 !important; color: #d97706 !important; }
.act-btn.btn-edit:hover { background: #fde68a !important; color: #b45309 !important; transform: translateY(-1px) !important; }
.act-btn.btn-download { background: #f1f5f9 !important; color: #475569 !important; }
.act-btn.btn-download:hover { background: #e2e8f0 !important; color: #1e293b !important; transform: translateY(-1px) !important; }
.act-btn.btn-del { background: #fef2f2 !important; color: #ef4444 !important; }
.act-btn.btn-del:hover { background: #fee2e2 !important; color: #b91c1c !important; transform: translateY(-1px) !important; }
.tl-actions { display: flex; gap: 8px; flex-shrink: 0; align-items: center; margin-left: auto; justify-content: flex-end; }
.tl-action-btns { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }
.tl-action-btns .tl-view-btn{display:inline-flex;align-self:center;align-items:center;justify-content:center;gap:6px;height:34px !important;min-height:34px !important;max-height:34px !important;min-width:72px;margin:0 !important;padding:0 12px !important;border:1px solid #bae6fd;border-radius:10px;background:#e0f2fe;color:#0369a1;font-size:12px;font-weight:800;line-height:1 !important;vertical-align:middle;box-sizing:border-box !important;cursor:pointer;white-space:nowrap;flex-shrink:0;transition:background .15s ease}
.tl-view-btn:hover{background:#bae6fd}
.tl-view-btn:focus-visible{outline:2px solid #0284c7;outline-offset:2px}
.tl-badge { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 0 12px; height: 34px; border-radius: 10px; font-size: 13px; font-weight: 700; background: #f0f9ff; color: #0369a1; border: none; transition: all .2s; cursor: default; box-sizing: border-box !important; margin: 0; line-height: 34px; flex-shrink: 0; }
a.tl-badge:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); opacity: 0.9; }
.tl-badge-cloud { background: rgba(5, 150, 105, 0.1); color: #059669; }
.tl-badge-local { background: rgba(194, 65, 12, 0.1); color: #c2410c; }
.tl-modal {display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;width: 100% !important; height: 100% !important;background: rgba(15, 23, 42, 0.56); z-index: 9999999;backdrop-filter: blur(12px); padding: 0; margin: 0;}
.tl-modal.show { display: block; animation: tlFadeIn .3s ease; }
@keyframes tlFadeIn { from{opacity:0} to{opacity:1} }
.tl-modal-content {background: #fff; border-radius: 28px;width: 95vw; max-width: 1300px; height: 90vh;position: fixed; top: 50%; left: 50%;transform: translate(-50%, -50%) !important;display: flex; flex-direction: column;box-shadow: 0 50px 100px -20px rgba(0,0,0,0.5);overflow: hidden;border: 1px solid rgba(255,255,255,0.1);animation: tlScaleInCentered .4s cubic-bezier(0.34, 1.56, 0.64, 1);}
@keyframes tlScaleInCentered { from{opacity:0; transform: translate(-50%, -45%) scale(0.95)} to{opacity:1; transform: translate(-50%, -50%) scale(1)} }
.tl-modal-header { display: flex; justify-content: space-between; align-items: center; padding: 24px 36px; border-bottom: 1px solid var(--tl-border); background: #fff; flex-shrink: 0; }
.tl-modal-header h4 { margin: 0; font-weight: 800; font-size: 22px; color: var(--tl-text-main); letter-spacing: -0.5px; }
.tl-modal-body { padding: 0; overflow: hidden; flex: 1; background: #f8fafc; display: flex; position: relative; }
.tl-modal.is-flashcard .tl-modal-content{width:min(92vw,880px);max-width:880px;height:min(720px,calc(100dvh - 48px));border-radius:24px;box-shadow:0 32px 90px rgba(15,23,42,.28)}
.tl-modal.is-flashcard .tl-modal-header{padding:23px 30px;background:#fff}
.tl-preview-eyebrow{display:none}
.tl-modal.is-flashcard .tl-preview-eyebrow{display:flex;align-items:center;gap:7px;margin-bottom:6px;color:#8a3232;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.tl-modal.is-flashcard .tl-modal-header h4{font-size:22px;line-height:1.25}
.tl-modal.is-flashcard .tl-modal-body{overflow-y:auto;background:radial-gradient(circle at 15% 12%,rgba(30, 58, 138,.07),transparent 34%),radial-gradient(circle at 88% 88%,rgba(14,165,148,.08),transparent 32%),#f8fafc}
.tl-modal.is-vocabulary .tl-modal-content{width:min(92vw,1200px);max-width:1200px;height:auto;max-height:calc(100dvh - 48px);border-radius:24px}
.tl-modal.is-vocabulary .tl-modal-body{display:block;flex:1 1 auto;min-height:0;overflow:auto;padding:20px 24px 24px;background:#fff}
.tl-modal.is-vocabulary .tl-vocabulary-scroll{width:100%;margin:0;overflow-x:auto}
.tl-card-study{width:100%;max-width:660px;margin:auto;padding:32px 24px 40px;box-sizing:border-box;text-align:center}
.tl-study-topline{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;text-align:left}
.tl-study-kicker{display:inline-flex;align-items:center;gap:8px;color:#8a3232;font-size:12px;font-weight:800;letter-spacing:.04em}
.tl-study-kicker i{display:grid;place-items:center;width:29px;height:29px;border-radius:9px;background:#fbeeee;font-size:13px}
.tl-card-progress{color:#64748b;font-size:13px;font-weight:800;white-space:nowrap}
.tl-study-progress-track{height:5px;border-radius:999px;background:#e2e8f0;overflow:hidden;margin-bottom:26px}
.tl-study-progress-fill{display:block;width:0;height:100%;border-radius:inherit;background:linear-gradient(90deg,#9c3838,#d57860);transition:width .25s ease}
.tl-study-stage{position:relative;padding:0 9px 12px}
.tl-study-stage::before{content:'';position:absolute;inset:10px 22px 4px;border:1px solid #ead9d9;border-radius:24px;background:#fff;box-shadow:0 15px 30px rgba(63,42,42,.06)}
.tl-study-card{position:relative;width:100%;min-height:310px;border:1px solid #eadede;border-radius:24px;background:#fff;box-shadow:0 16px 44px rgba(51,39,46,.1);cursor:pointer;padding:36px;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:22px;color:#172033;transition:transform .2s ease,box-shadow .2s ease,background .2s ease}
.tl-study-card:hover{transform:translateY(-3px);box-shadow:0 22px 50px rgba(51,39,46,.14)}
.tl-study-card:focus-visible,.tl-study-controls button:focus-visible{outline:3px solid #c77666;outline-offset:3px}
.tl-study-card.is-back{background:linear-gradient(145deg,#fff,#f1faf7);border-color:#cce5da}
.tl-study-side{display:inline-flex;align-items:center;gap:7px;padding:7px 13px;border-radius:999px;background:#f9eeee;color:#8a3232;font-size:11px;letter-spacing:.1em;text-transform:uppercase;font-weight:800}
.tl-study-card.is-back .tl-study-side{background:#ddf3e9;color:#14755b}
.tl-study-text{font-size:clamp(28px,4vw,44px);line-height:1.35;font-weight:800;white-space:pre-wrap;overflow-wrap:anywhere}
.tl-study-hint{display:inline-flex;align-items:center;gap:7px;color:#7b8799;font-size:12px;font-weight:600}
.tl-study-controls{display:flex;justify-content:center;align-items:center;gap:12px;margin-top:27px}
.tl-study-controls button{min-height:42px;border:1px solid #d8e0e9;border-radius:11px;background:#fff;padding:10px 16px;font-size:13px;font-weight:700;color:#334155;cursor:pointer;transition:background .2s ease,border-color .2s ease,transform .2s ease}
.tl-study-controls button:hover:not(:disabled){background:#f8fafc;border-color:#a7b4c5;transform:translateY(-1px)}
.tl-study-controls .tl-card-flip{border-color:#822b2b;background:#822b2b;color:#fff;box-shadow:0 8px 18px rgba(30, 58, 138,.18)}
.tl-study-controls .tl-card-flip:hover:not(:disabled){background:#682020;border-color:#682020}
.tl-study-controls button:disabled{opacity:.4;cursor:default}
.tl-card-empty{padding:48px 28px;border:1px dashed #d4bcbc;border-radius:20px;background:#fff;color:#64748b;font-size:15px;line-height:1.6}
.tl-modal-close { width: 44px; height: 44px; border-radius: 14px; background: #f1f5f9; border: none; font-size: 24px; cursor: pointer; color: var(--tl-text-muted); display: flex; align-items: center; justify-content: center; transition: all .3s; }
.tl-modal-close:hover{background:#e2e8f0;color:#0f172a}
.preview-container { width: 100%; height: 100%; flex: 1; display: flex; align-items: center; justify-content: center; background: #f1f5f9; }
.preview-container iframe, .preview-container img { width: 100% !important; height: 100% !important; border: none; display: block; }
.tl-pagination-footer { margin-top: 24px; background: #ffffff; border: 1px solid var(--tl-border); border-radius: 18px; padding: 12px 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; width: 100%; box-shadow: var(--tl-shadow-soft); box-sizing: border-box; }
#tlResultsContainer.is-loading { opacity: .55; pointer-events: none; }
.tl-pagination-footer .center-pagination-wrapper { margin: 0 !important; padding: 0 !important; background: transparent !important; border: none !important; box-shadow: none !important; }
@media (max-width: 1100px) {
    .tl-header-layout, .tl-top-tools { grid-template-columns: 1fr; }
    .tl-header-side { gap: 18px; }
    .tl-header-actions { justify-content: flex-start; }
    .tl-top-panel .center-stat-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .tl-top-panel .center-stat-card {
        height: 100% !important;
        min-height: 120px !important;
        box-sizing: border-box !important;
    }
}
@media (max-width: 768px) {
    .tl-modal-content { width: 100vw !important; max-width: 100vw !important; height: 100dvh !important; max-height: 100dvh !important; border-radius: 0 !important; top: 0 !important; left: 0 !important; transform: none !important; overflow-y: auto !important; }
    .tl-modal.is-flashcard .tl-modal-content { width: 100vw !important; max-width: 100vw !important; height: 100dvh !important; max-height: 100dvh !important; border-radius: 0 !important; }
    .tl-modal.is-flashcard .tl-modal-header { padding: 18px 20px; }
    .tl-card-study { padding: 26px 18px 34px; }
    .tl-study-card { min-height: 290px; padding: 26px 20px; }
    .tl-study-controls { gap: 8px; }
    .tl-study-controls button { padding: 10px 12px; font-size: 12px; }
    .tl-modal-content > form > div:first-of-type { padding: 16px !important; }
    .tl-modal-content > form > div:last-of-type { padding: 14px 16px !important; }
    .tl-tool-card { padding: 16px; border-radius: 18px; }
    .tl-filter { padding: 16px; }
    .tl-filter-side { width: 100%; margin-left: 0; flex-wrap: wrap; }
    .tl-filter-summary, .tl-filter-tag { width: 100%; justify-content: center; }
    .tl-row { flex-wrap: wrap !important; gap: 10px !important; padding: 12px 14px !important; box-sizing: border-box !important; width: 100% !important; overflow: visible !important; }
    .tl-info { width: calc(100% - 62px) !important; flex: 1 !important; min-width: 0 !important; }
    .tl-thumb { width: 48px !important; height: 48px !important; font-size: 20px !important; flex-shrink: 0 !important; }
    .tl-stats { display: none !important; }
    .tl-actions {
        width: 100% !important;
        justify-content: flex-start !important;
        align-items: center !important;
        margin-left: 0 !important;
        border-top: 1px solid var(--tl-border) !important;
        padding-top: 10px !important;
        flex-wrap: nowrap !important;
        gap: 4px !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .tl-actions::-webkit-scrollbar { display: none; }
    .tl-badge {
        font-size: 10px !important;
        padding: 0 6px !important;
        height: 26px !important;
        line-height: 26px !important;
        gap: 3px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }
    .tl-action-btns {
        margin-left: auto !important;
        flex-wrap: nowrap !important;
        flex-shrink: 0 !important;
        gap: 3px !important;
    }
    .tl-action-btns .tl-view-btn { height: 26px !important; min-height: 26px !important; max-height: 26px !important; min-width: 56px; padding: 0 7px !important; font-size: 10px; border-radius: 8px; }
    .act-btn, a.act-btn, button.act-btn {
        width: 26px !important;
        height: 26px !important;
        min-width: 26px !important;
        max-width: 26px !important;
        min-height: 26px !important;
        max-height: 26px !important;
        border-radius: 8px !important;
    }
    .act-btn i, a.act-btn i, button.act-btn i { font-size: 12px !important; }
    .tl-actions > div[style*="width:1px"] {
        display: none !important;
    }
    .tl-row { padding: 12px 10px !important; }
    .tl-attach-pill-wrap { flex-direction: column !important; }
    .tl-attach-pill-wrap button { width: 100% !important; }
    .tl-pagination-container .page-link { min-width: 32px; height: 32px; font-size: 12px; }
    .center-management-responsive, .tl-tabs, .tl-form-modal-body, .tl-modal-content {
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
    }
    .center-management-responsive::-webkit-scrollbar,
    .tl-tabs::-webkit-scrollbar,
    .tl-form-modal-body::-webkit-scrollbar,
    .tl-modal-content::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
}
</style>

<div class="col-md-12 center-management-responsive">
    <div class="tl-top-panel">
        <x-center.page-header
            title="Giáo trình & Tài liệu"
            description="Quản lý tập trung tài liệu học tập, video, file nén và nhóm SCORM đã gắn nhãn trong cùng một giao diện rõ ràng và dễ lọc."
            icon="fa-book"
        >
            <x-slot name="actions">
                <button type="button" onclick="openUploadModal()" class="center-page-header-btn">
                    <i class="fa fa-plus"></i> <span>Upload mới</span>
                </button>
            </x-slot>
        </x-center.page-header>

        <x-center.stat-cards :items="[
            ['count' => $allCount, 'label' => 'Tổng tài liệu đang quản lý', 'icon' => 'fa-file-text-o', 'type' => 'primary'],
            ['count' => $pdfCount + $pptCount + $driveCount + $audioCount + $flashcardCount + $dialogueCount + $vocabularyCount + $homeworkTemplateCount + $speakingPromptCount + $aiPromptCount, 'label' => 'Tài liệu Office và PDF', 'icon' => 'fa-file-pdf-o', 'type' => 'info'],
            ['count' => $videoCount + $youtubeCount, 'label' => 'Video học liệu', 'icon' => 'fa-video-camera', 'type' => 'danger'],
            ['count' => $scormCount + $xapiCount, 'label' => 'ZIP và SCORM phân loại', 'icon' => 'fa-file-archive-o', 'type' => 'warning']
        ]" />

        <div class="tl-top-tools">
            <div class="tl-tool-card">
                <div class="tl-tool-head">
                    <div>
                        <h4>Bộ lọc nhanh theo loại</h4>
                        <p>Chọn nhóm tài liệu để thu hẹp danh sách ngay lập tức.</p>
                    </div>
                    <span class="tl-counter-pill">{{ $typeCounts['all'] ?? $allCount }}</span>
                </div>
                <div class="tl-tabs">
                    <a href="{{ request()->fullUrlWithQuery(['loai' => null, 'page' => 1]) }}" class="tl-tab {{ !$loai ? 'active' : '' }}" data-loai="">Tất cả ({{ $allCount }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'video', 'page' => 1]) }}" class="tl-tab {{ $loai=='video' ? 'active' : '' }}" data-loai="video"><i class="fa fa-file-video-o" style="color:#8b5cf6"></i> Video ({{ $videoCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'audio', 'page' => 1]) }}" class="tl-tab {{ $loai=='audio' ? 'active' : '' }}" data-loai="audio"><i class="fa fa-file-audio-o text-info"></i> Audio ({{ $audioCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'pdf', 'page' => 1]) }}" class="tl-tab {{ $loai=='pdf' ? 'active' : '' }}" data-loai="pdf"><i class="fa fa-file-pdf-o text-danger"></i> PDF ({{ $pdfCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'ppt', 'page' => 1]) }}" class="tl-tab {{ $loai=='ppt' ? 'active' : '' }}" data-loai="ppt"><i class="fa fa-file-powerpoint-o text-warning"></i> Slide PPT ({{ $pptCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'youtube', 'page' => 1]) }}" class="tl-tab {{ $loai=='youtube' ? 'active' : '' }}" data-loai="youtube"><i class="fa fa-youtube-play text-danger"></i> Link Youtube ({{ $youtubeCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'drive', 'page' => 1]) }}" class="tl-tab {{ $loai=='drive' ? 'active' : '' }}" data-loai="drive"><i class="fa fa-google-plus text-primary"></i> Link Drive ({{ $driveCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'flashcard', 'page' => 1]) }}" class="tl-tab {{ $loai=='flashcard' ? 'active' : '' }}" data-loai="flashcard"><i class="fa fa-clone text-success"></i> Flashcard ({{ $flashcardCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'dialogue', 'page' => 1]) }}" class="tl-tab {{ $loai=='dialogue' ? 'active' : '' }}" data-loai="dialogue"><i class="fa fa-comments-o text-warning"></i> Mẫu hội thoại ({{ $dialogueCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'vocabulary', 'page' => 1]) }}" class="tl-tab {{ $loai=='vocabulary' ? 'active' : '' }}" data-loai="vocabulary"><i class="fa fa-book" style="color:#9333ea"></i> Từ vựng ({{ $vocabularyCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'scorm', 'page' => 1]) }}" class="tl-tab {{ $loai=='scorm' ? 'active' : '' }}" data-loai="scorm"><i class="fa fa-cubes text-warning"></i> SCORM ({{ $scormCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'xapi', 'page' => 1]) }}" class="tl-tab {{ $loai=='xapi' ? 'active' : '' }}" data-loai="xapi"><i class="fa fa-bolt" style="color:#e11d48"></i> XAPI ({{ $xapiCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'homework_template', 'page' => 1]) }}" class="tl-tab {{ $loai=='homework_template' ? 'active' : '' }}" data-loai="homework_template"><i class="fa fa-tasks text-secondary"></i> Homework Template ({{ $homeworkTemplateCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'speaking_prompt', 'page' => 1]) }}" class="tl-tab {{ $loai=='speaking_prompt' ? 'active' : '' }}" data-loai="speaking_prompt"><i class="fa fa-microphone text-success"></i> Prompt luyện nói ({{ $speakingPromptCount ?? 0 }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['loai' => 'ai_prompt', 'page' => 1]) }}" class="tl-tab {{ $loai=='ai_prompt' ? 'active' : '' }}" data-loai="ai_prompt"><i class="fa fa-magic text-info"></i> AI Prompt ({{ $aiPromptCount ?? 0 }})</a>
                </div>
            </div>

            <div class="tl-tool-card">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                    <div style="flex:1; min-width:0;">
                        <h4 style="margin:0; font-size:15px; font-weight:800; color:var(--tl-text-main); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Tra cứu danh sách</h4>
                    </div>
                    <span class="tl-counter-pill" id="tlResultCount" style="flex-shrink:0;">{{ $materials->total() }}</span>
                </div>
                <div class="tl-filter" style="margin-bottom:0;padding:0;border:none;box-shadow:none;background:transparent">
                    <div class="tl-filter-main" style="width:100%">
                        <label class="tl-filter-label" for="tlSearch">TÌM KIẾM TÀI LIỆU</label>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <div class="tl-filter-input-wrap" style="flex:1; min-width:180px;">
                                <i class="fa fa-search"></i>
                                <input type="text" id="tlSearch" placeholder="Tìm nhanh tài liệu..." value="{{ $search ?? '' }}">
                            </div>
                            <div class="tl-filter-summary" id="tlFilterSummary" style="display:inline-flex; align-items:center; height:44px; box-sizing:border-box; white-space:nowrap; flex-shrink:0; max-width:100%;">
                                @if($loai)
                                    <i class="fa fa-filter" style="margin-right:4px;"></i> {{ strtoupper($loai) }} &nbsp;·&nbsp;
                                @endif
                                <strong>{{ $materials->total() }}</strong>&nbsp;kết quả
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('trungtam.tailieu.partials.hoclieu_modal', [
        'modalId' => 'uploadModal',
        'formId' => 'tailieuUploadForm',
        'formAction' => '/admincp/center/tai-lieu/upload',
        'title' => 'Thêm học liệu mới',
        'icon' => 'fa-plus-circle',
        'mode' => 'add',
        'categories' => $categories
    ])

    @include('trungtam.tailieu.partials.results')
</div>

<div class="tl-modal" id="previewModal">
    <div class="tl-modal-content">
        <div class="tl-modal-header">
            <div><span class="tl-preview-eyebrow"><i class="fa fa-clone" aria-hidden="true"></i> Học bằng flashcard</span><h4 id="previewTitle">Xem chi tiết học liệu</h4></div>
            <button type="button" class="tl-modal-close" onclick="closePreview()" aria-label="Đóng cửa sổ">&times;</button>
        </div>
        <div class="tl-modal-body" id="previewBody">
        </div>
    </div>
</div>

<div class="tl-modal" id="deleteDocModal">
    <div class="tl-modal-content" style="max-width: 520px; height: auto; border-radius: 24px;">
        <div class="tl-modal-header" style="background: #fef2f2; border-bottom: 1px solid #fee2e2;">
            <h4 style="color: #dc2626;"><i class="fa fa-exclamation-triangle"></i> Xác nhận xóa học liệu</h4>
            <button class="tl-modal-close" onclick="closeDeleteDocModal()">&times;</button>
        </div>
        <div style="padding: 24px; text-align: center;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: #fee2e2; color: #dc2626; font-size: 28px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <i class="fa fa-trash"></i>
            </div>
            <p style="font-size: 15px; color: var(--tl-text-main); margin-bottom: 8px;">
                Bạn có chắc chắn muốn xóa học liệu <strong id="deleteDocTitle" style="color:#dc2626"></strong>?
            </p>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Hành động này không thể hoàn tác.</p>
        </div>
        <form id="deleteDocForm" action="" method="POST">
            @csrf
            <div style="display: flex; justify-content: flex-end; gap: 12px; padding: 16px 24px; background: #f8fafc; border-top: 1px solid var(--tl-border);">
                <button type="button" class="btn btn-default" onclick="closeDeleteDocModal()" style="border-radius: 10px; padding: 10px 20px; font-weight: 700; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">Hủy</button>
                <button type="submit" class="btn btn-danger" style="border-radius: 10px; padding: 10px 24px; font-weight: 700; background: #dc2626; border: none; color: #fff;">Xác nhận xóa</button>
            </div>
        </form>
    </div>
</div>

@include('trungtam.tailieu.partials.hoclieu_modal', [
    'modalId' => 'editDocModal',
    'formId' => 'editDocForm',
    'formAction' => '',
    'title' => 'Chỉnh sửa thông tin học liệu',
    'icon' => 'fa-pencil-square-o',
    'mode' => 'edit',
    'categories' => $categories
])

<script src="/js/jszip.min.js" defer></script>
<script>
const TAI_LIEU_JSZIP_SOURCES = [
    '/js/jszip.min.js',
    '/vendor/jszip/dist/jszip.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js',
    'https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js',
    'https://unpkg.com/jszip@3.10.1/dist/jszip.min.js'
];

function refreshMaterialFlashcards(prefix) {
    const rows = document.querySelectorAll('#' + prefix + 'flashcardList .tl-flashcard-item');
    rows.forEach(function(row, index) {
        row.querySelector('.tl-flashcard-number').textContent = 'Thẻ ' + (index + 1);
        row.querySelector('[data-side="front"]').name = 'flashcards[' + index + '][front]';
        row.querySelector('[data-side="back"]').name = 'flashcards[' + index + '][back]';
        row.querySelector('.tl-flashcard-remove').disabled = rows.length === 1;
    });
}

function addMaterialFlashcard(prefix, front = '', back = '') {
    const list = document.getElementById(prefix + 'flashcardList');
    if (!list) return;
    if (list.children.length >= 200) {
        document.getElementById(prefix + 'flashcardImportStatus').textContent = 'Tối đa 200 thẻ trong một học liệu.';
        return;
    }
    const row = document.createElement('div');
    row.className = 'tl-flashcard-item';
    row.innerHTML = '<div class="tl-flashcard-item-head"><span class="tl-flashcard-number"></span><button type="button" class="tl-flashcard-remove tl-btn-secondary" aria-label="Xóa thẻ">Xóa</button></div>' +
        '<div class="tl-flashcard-fields"><div><label>Mặt trước *</label><textarea data-side="front" placeholder="Ví dụ: こんにちは" maxlength="2000"></textarea></div>' +
        '<div><label>Mặt sau *</label><textarea data-side="back" placeholder="Ví dụ: Xin chào" maxlength="2000"></textarea></div></div>';
    row.querySelector('[data-side="front"]').value = front;
    row.querySelector('[data-side="back"]').value = back;
    row.querySelector('.tl-flashcard-remove').addEventListener('click', function() {
        row.remove();
        refreshMaterialFlashcards(prefix);
    });
    list.appendChild(row);
    refreshMaterialFlashcards(prefix);
}

function parseMaterialCsvRows(text) {
    const input = text.replace(/^\uFEFF/, '');
    const firstLine = input.split(/\r?\n/, 1)[0];
    const delimiter = firstLine.includes(';') && !firstLine.includes(',') ? ';' : ',';
    const rows = [];
    let row = [];
    let value = '';
    let quoted = false;
    for (let index = 0; index < input.length; index++) {
        const char = input[index];
        if (char === '"') {
            if (quoted && input[index + 1] === '"') { value += '"'; index++; }
            else quoted = !quoted;
        } else if (char === delimiter && !quoted) {
            row.push(value);
            value = '';
        } else if ((char === '\n' || char === '\r') && !quoted) {
            if (char === '\r' && input[index + 1] === '\n') index++;
            row.push(value);
            rows.push(row);
            row = [];
            value = '';
        } else {
            value += char;
        }
    }
    if (quoted) throw new Error('File CSV có dấu ngoặc kép chưa đóng.');
    if (value || row.length) { row.push(value); rows.push(row); }
    return rows;
}

function parseFlashcardCsv(text) {
    const rows = parseMaterialCsvRows(text);
    const normalized = function(value) {
        return value.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, ' ');
    };
    if (!rows.length || !['mat truoc', 'front'].includes(normalized(rows[0][0] || '')) || !['mat sau', 'back'].includes(normalized(rows[0][1] || ''))) {
        throw new Error('Dòng đầu cần có hai cột: Mặt trước, Mặt sau.');
    }
    const cards = [];
    rows.slice(1).forEach(function(columns, index) {
        if (columns.every(function(cell) { return !cell.trim(); })) return;
        const front = (columns[0] || '').trim();
        const back = (columns[1] || '').trim();
        if (columns.length > 2 && columns.slice(2).some(function(cell) { return cell.trim(); })) {
            throw new Error('Dòng ' + (index + 2) + ' có nhiều hơn hai cột.');
        }
        if (!front || !back) throw new Error('Dòng ' + (index + 2) + ' thiếu mặt trước hoặc mặt sau.');
        if (front.length > 2000 || back.length > 2000) throw new Error('Dòng ' + (index + 2) + ' vượt quá 2.000 ký tự ở một mặt.');
        cards.push({ front: front, back: back });
    });
    if (!cards.length) throw new Error('File chưa có thẻ nào sau dòng tiêu đề.');
    if (cards.length > 200) throw new Error('Mỗi học liệu chỉ nhận tối đa 200 thẻ.');
    return cards;
}

const vocabularyFields = ['term', 'reading', 'meaning', 'example', 'translation'];

function normalizeMaterialVocabularyHeader(value) {
    return value.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').replace(/\s+/g, ' ');
}

function refreshMaterialVocabulary(prefix) {
    document.querySelectorAll('#' + prefix + 'vocabularyList tr').forEach(function(row, index) {
        row.querySelector('.tl-vocabulary-number').textContent = index + 1;
    });
}

function addMaterialVocabulary(prefix, word = {}) {
    const list = document.getElementById(prefix + 'vocabularyList');
    if (!list) return;
    if (list.children.length >= 500) {
        document.getElementById(prefix + 'vocabularyImportStatus').textContent = 'Tối đa 500 dòng từ vựng.';
        return;
    }
    const row = document.createElement('tr');
    row.innerHTML = '<td class="tl-vocabulary-number"></td>' + vocabularyFields.map(function(field) {
        return '<td><input type="text" data-field="' + field + '" maxlength="2000"></td>';
    }).join('') + '<td><button type="button" class="tl-btn-secondary" aria-label="Xóa dòng">Xóa</button></td>';
    vocabularyFields.forEach(function(field) { row.querySelector('[data-field="' + field + '"]').value = word[field] || ''; });
    row.querySelector('[data-field="term"]').addEventListener('paste', function(event) {
        const text = event.clipboardData?.getData('text/plain') || '';
        if (!text.includes('\t') && !text.includes('\n')) return;
        event.preventDefault();
        const rows = text.replace(/\r/g, '').trimEnd().split('\n').filter(Boolean);
        if (list.children.length - 1 + rows.length > 500) {
            document.getElementById(prefix + 'vocabularyImportStatus').textContent = 'Tối đa 500 dòng từ vựng.';
            return;
        }
        rows.forEach(function(line, index) {
            const columns = line.split('\t');
            const target = index === 0 ? row : (addMaterialVocabulary(prefix), list.lastElementChild);
            vocabularyFields.forEach(function(field, column) {
                target.querySelector('[data-field="' + field + '"]').value = columns[column] || '';
            });
        });
    });
    row.querySelector('button').addEventListener('click', function() { row.remove(); refreshMaterialVocabulary(prefix); });
    list.appendChild(row);
    refreshMaterialVocabulary(prefix);
}

function parseVocabularyCsv(text) {
    const rows = parseMaterialCsvRows(text);
    const aliases = {
        term: ['tu vung', 'word', 'term'],
        reading: ['cach doc', 'reading', 'kana'],
        meaning: ['nghia', 'meaning'],
        example: ['vi du', 'example'],
        translation: ['dich vi du', 'translation', 'example translation']
    };
    const headers = (rows[0] || []).map(normalizeMaterialVocabularyHeader);
    const columnIndexes = Object.fromEntries(vocabularyFields.map(function(field) {
        return [field, headers.findIndex(function(header) { return aliases[field].includes(header); })];
    }));
    if (columnIndexes.term < 0) throw new Error('File cần có cột Từ vựng. Hãy xem file mẫu CSV.');
    const words = rows.slice(1).filter(function(columns) { return columns.some(function(cell) { return cell.trim(); }); }).map(function(columns) {
        return Object.fromEntries(vocabularyFields.map(function(field) { return [field, (columns[columnIndexes[field]] || '').trim()]; }));
    });
    if (!words.length) throw new Error('File chưa có dòng từ vựng nào.');
    if (words.length > 500) throw new Error('Mỗi học liệu chỉ nhận tối đa 500 dòng từ vựng.');
    if (words.some(function(word) { return vocabularyFields.some(function(field) { return word[field].length > 2000; }); })) {
        throw new Error('Mỗi ô chỉ được tối đa 2.000 ký tự.');
    }
    return words;
}

function switchVocabularyInputMode(prefix, mode) {
    document.getElementById(prefix + 'vocabularyInputMode').value = mode === 'text' ? 'text' : 'table';
    syncMaterialContentType(prefix);
}

function switchVocabularyFileMode(prefix, mode) {
    document.getElementById(prefix + 'vocabularyFileMode').value = mode === 'original' ? 'original' : 'table';
    syncMaterialContentType(prefix);
    switchAttachMethod(prefix, 'file');
}

function parsePastedVocabularyTable(event) {
    const plain = event.clipboardData?.getData('text/plain') || '';
    let rows = plain.replace(/\r/g, '').replace(/^\n+|\n+$/g, '').split('\n').map(function(line) { return line.split('\t'); });
    if (!plain.includes('\t')) {
        const html = event.clipboardData?.getData('text/html') || '';
        const table = new DOMParser().parseFromString(html, 'text/html').querySelector('table');
        if (!table) return null;
        rows = Array.from(table.querySelectorAll('tr'), function(row) {
            return Array.from(row.querySelectorAll('th,td'), function(cell) { return cell.textContent.trim(); });
        });
    }
    rows = rows.filter(function(row) { return row.some(function(cell) { return cell.trim(); }); });
    if (!rows.length || rows[0].length < 2) return null;
    const aliases = {
        term: ['tu vung', 'word', 'term'], reading: ['cach doc', 'reading', 'kana'],
        meaning: ['nghia', 'meaning'], example: ['vi du', 'example'],
        translation: ['dich vi du', 'translation', 'example translation']
    };
    const headers = rows[0].map(normalizeMaterialVocabularyHeader);
    const indexes = Object.fromEntries(vocabularyFields.map(function(field) {
        return [field, headers.findIndex(function(header) { return aliases[field].includes(header); })];
    }));
    const hasHeader = Object.values(indexes).some(function(index) { return index >= 0; });
    const words = (hasHeader ? rows.slice(1) : rows).map(function(columns) {
        return Object.fromEntries(vocabularyFields.map(function(field, index) {
            return [field, (columns[hasHeader ? indexes[field] : index] || '').trim()];
        }));
    });
    return words.length ? words : null;
}

function pasteMaterialVocabulary(prefix, event) {
    if (document.getElementById(prefix + 'loaiSelect')?.value !== 'vocabulary' || document.getElementById(prefix + 'vocabularyInputMode').value !== 'text') return;
    const words = parsePastedVocabularyTable(event);
    if (!words) return;
    event.preventDefault();
    const status = document.getElementById(prefix + 'vocabularyPasteStatus');
    status.style.display = 'block';
    if (words.length > 500 || words.some(function(word) { return vocabularyFields.some(function(field) { return word[field].length > 2000; }); })) {
        status.style.color = '#b91c1c';
        status.textContent = 'Bảng tối đa 500 dòng, mỗi ô tối đa 2.000 ký tự.';
        return;
    }
    document.getElementById(prefix + 'vocabularyList').replaceChildren();
    words.forEach(function(word) { addMaterialVocabulary(prefix, word); });
    switchVocabularyInputMode(prefix, 'table');
    status.style.color = '#047857';
    status.textContent = 'Đã chuyển ' + words.length + ' dòng vào bảng. Bạn có thể sửa trước khi lưu.';
}

['upload_', 'edit_'].forEach(function(prefix) {
    document.getElementById(prefix + 'contentTextInput')?.addEventListener('paste', function(event) { pasteMaterialVocabulary(prefix, event); });
});

async function importMaterialVocabulary(prefix, input) {
    const status = document.getElementById(prefix + 'vocabularyImportStatus');
    const file = input.files && input.files[0];
    if (!file) return;
    try {
        if (!file.name.toLowerCase().endsWith('.csv')) throw new Error('Vui lòng chọn file .csv.');
        if (file.size > 2 * 1024 * 1024) throw new Error('File CSV không được quá 2 MB.');
        const words = parseVocabularyCsv(await file.text());
        document.getElementById(prefix + 'vocabularyList').replaceChildren();
        words.forEach(function(word) { addMaterialVocabulary(prefix, word); });
        status.dataset.imported = '1';
        status.style.color = '#047857';
        status.textContent = file.name + ': đã đọc ' + words.length + ' dòng. Có thể sửa hoặc để trống ô trong bảng trước khi lưu.';
        syncMaterialContentType(prefix);
    } catch (error) {
        status.style.color = '#b91c1c';
        status.textContent = error.message || 'Không đọc được file CSV.';
    }
    input.value = '';
}

async function importMaterialFlashcards(prefix, input) {
    const status = document.getElementById(prefix + 'flashcardImportStatus');
    const file = input.files && input.files[0];
    if (!file) return;
    try {
        if (!file.name.toLowerCase().endsWith('.csv')) throw new Error('Vui lòng chọn file .csv.');
        if (file.size > 2 * 1024 * 1024) throw new Error('File CSV không được quá 2 MB.');
        const cards = parseFlashcardCsv(await file.text());
        const list = document.getElementById(prefix + 'flashcardList');
        list.replaceChildren();
        cards.forEach(function(card) { addMaterialFlashcard(prefix, card.front, card.back); });
        status.dataset.imported = '1';
        syncMaterialContentType(prefix);
        status.style.color = '#047857';
        status.textContent = file.name + ': đã đọc ' + cards.length + ' thẻ. Kiểm tra và sửa bên dưới trước khi lưu.';
    } catch (error) {
        status.style.color = '#b91c1c';
        delete status.dataset.imported;
        status.textContent = error.message || 'Không đọc được file CSV.';
        syncMaterialContentType(prefix);
    }
    input.value = '';
}

function syncMaterialContentType(prefix) {
    const isFlashcard = document.getElementById(prefix + 'loaiSelect')?.value === 'flashcard';
    const isVocabulary = document.getElementById(prefix + 'loaiSelect')?.value === 'vocabulary';
    const isDialogue = document.getElementById(prefix + 'loaiSelect')?.value === 'dialogue';
    const method = document.getElementById(prefix + 'attachMethodInput')?.value;
    const editor = document.getElementById(prefix + 'flashcardEditor');
    const plain = document.getElementById(prefix + 'plainContentEditor');
    if (!editor || !plain) return;
    const showCards = isFlashcard && (method === 'content' || (method === 'file' && document.getElementById(prefix + 'flashcardImportStatus').dataset.imported === '1'));
    const vocabularyEditor = document.getElementById(prefix + 'vocabularyEditor');
    const vocabularyText = document.getElementById(prefix + 'vocabularyInputMode').value === 'text';
    const vocabularyOriginalFile = document.getElementById(prefix + 'vocabularyFileMode').value === 'original';
    const showVocabulary = isVocabulary && ((method === 'content' && !vocabularyText) || (method === 'file' && !vocabularyOriginalFile && document.getElementById(prefix + 'vocabularyImportStatus').dataset.imported === '1'));
    const showVocabularyText = isVocabulary && method === 'content' && vocabularyText;
    const modeSwitch = document.getElementById(prefix + 'vocabularyModeSwitch');
    modeSwitch.style.display = isVocabulary && method === 'content' ? 'flex' : 'none';
    document.getElementById(prefix + 'vocabularyFileModeSwitch').style.display = isVocabulary && method === 'file' ? 'flex' : 'none';
    ['Csv', 'Original'].forEach(function(mode) {
        document.getElementById(prefix + 'vocabulary' + mode + 'Button').className = (mode === (vocabularyOriginalFile ? 'Original' : 'Csv')) ? 'tl-btn-primary' : 'tl-btn-secondary';
    });
    ['table', 'text'].forEach(function(mode) {
        const button = document.getElementById(prefix + 'vocabulary' + (mode === 'table' ? 'Table' : 'Text') + 'Button');
        button.className = (mode === (vocabularyText ? 'text' : 'table')) ? 'tl-btn-primary' : 'tl-btn-secondary';
    });
    editor.classList.toggle('is-visible', showCards);
    vocabularyEditor.classList.toggle('is-visible', showVocabulary);
    plain.style.display = isFlashcard || (isVocabulary && !showVocabularyText) ? 'none' : '';
    editor.querySelectorAll('textarea').forEach(function(input) { input.disabled = !showCards; });
    vocabularyEditor.querySelectorAll('input').forEach(function(input) { input.disabled = !showVocabulary; });
    plain.querySelector('textarea').disabled = isFlashcard || (isVocabulary && !showVocabularyText);
    document.getElementById(prefix + 'regularFileUpload').style.display = isFlashcard || (isVocabulary && !vocabularyOriginalFile) ? 'none' : '';
    document.getElementById(prefix + 'flashcardImport').style.display = isFlashcard && method === 'file' ? 'block' : 'none';
    document.getElementById(prefix + 'vocabularyImport').style.display = isVocabulary && method === 'file' && !vocabularyOriginalFile ? 'block' : 'none';
    document.getElementById(prefix + 'flashcardUrlHint').style.display = isFlashcard && method === 'url' ? 'block' : 'none';
    const regularUrlHint = document.getElementById(prefix + 'regularUrlHint');
    regularUrlHint.style.display = isFlashcard ? 'none' : '';
    if (!regularUrlHint.dataset.defaultText) regularUrlHint.dataset.defaultText = regularUrlHint.textContent;
    regularUrlHint.textContent = isVocabulary
        ? 'Dán link danh sách từ vựng trên Google Drive. Học viên sẽ mở link này; hệ thống không tự nhập các từ từ Drive.'
        : regularUrlHint.dataset.defaultText;
    document.getElementById(prefix + 'urlInput').placeholder = isFlashcard ? 'Dán link bộ Flashcard (https://...)' : (isVocabulary ? 'Dán link Google Drive của danh sách từ vựng...' : 'Dán link YouTube, Google Drive hoặc URL đính kèm...');
    document.getElementById(prefix + 'flashcardManualHint').style.display = isFlashcard && method === 'content' ? 'block' : 'none';
    document.getElementById(prefix + 'vocabularyManualHint').style.display = isVocabulary && method === 'content' && !vocabularyText ? 'block' : 'none';
    const contentInput = document.getElementById(prefix + 'contentTextInput');
    contentInput.placeholder = showVocabularyText ? 'Dán danh sách từ vựng vào đây. Nếu dán bảng từ Excel, hệ thống sẽ đưa vào bảng để bạn sửa.' : (isDialogue ? '女：こんにちは。\n男：こんにちは。' : 'Nhập nội dung mẫu hội thoại hoặc câu lệnh Prompt...');
    contentInput.rows = isDialogue || showVocabularyText ? 10 : 5;
    document.getElementById(prefix + 'contentHint').textContent = showVocabularyText
        ? 'Có thể nhập văn bản tự do. Dán bảng nhiều cột từ Excel sẽ tự chuyển sang chế độ Nhập bảng.' : isDialogue
        ? 'Dán nguyên đoạn hội thoại, mỗi lượt một dòng. Nếu cần đính kèm file, chuyển sang tab File đính kèm; nội dung này vẫn được giữ khi lưu.'
        : 'Có thể nhập văn bản hoặc JSON.';
    if (showCards && !editor.querySelector('.tl-flashcard-item')) addMaterialFlashcard(prefix);
    if (showVocabulary && !vocabularyEditor.querySelector('tbody tr')) addMaterialVocabulary(prefix);
}

function validateMaterialVocabulary(prefix) {
    const rows = document.querySelectorAll('#' + prefix + 'vocabularyList tr');
    if (rows.length < 1 || rows.length > 500) {
        document.getElementById(prefix + 'vocabularyImportStatus').textContent = 'Danh sách cần có từ 1 đến 500 dòng.';
        return false;
    }
    const words = Array.from(rows, function(row) {
        return Object.fromEntries(vocabularyFields.map(function(field) {
            return [field, row.querySelector('[data-field="' + field + '"]').value];
        }));
    });
    document.getElementById(prefix + 'vocabularyJson').value = JSON.stringify(words);
    return true;
}

function validateMaterialFlashcards(prefix) {
    const rows = document.querySelectorAll('#' + prefix + 'flashcardList .tl-flashcard-item');
    if (rows.length > 200) return false;
    for (const row of rows) {
        for (const side of ['front', 'back']) {
            const input = row.querySelector('[data-side="' + side + '"]');
            if (!input.value.trim()) {
                if (window.CenterValidation) window.CenterValidation.showError(input, 'Vui lòng nhập cả hai mặt của thẻ.');
                else input.focus();
                return false;
            }
        }
    }
    return rows.length > 0;
}

function openUploadModal() {
    const modal = document.getElementById('uploadModal');
    const catSelect = document.getElementById('upload_category_id');

    if (catSelect) {
        catSelect.value = '';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(catSelect);
        }
    }
    const loaiSelect = document.getElementById('upload_loaiSelect');

    if (loaiSelect) {
        loaiSelect.value = 'pdf';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(loaiSelect);
        }

        switchMaterialTypeUI('upload_', 'pdf');
    }
    document.getElementById('upload_flashcardList').replaceChildren();
    document.getElementById('upload_flashcardImportStatus').textContent = '';
    delete document.getElementById('upload_flashcardImportStatus').dataset.imported;
    document.getElementById('upload_vocabularyList').replaceChildren();
    document.getElementById('upload_vocabularyInputMode').value = 'table';
    document.getElementById('upload_vocabularyFileMode').value = 'table';
    document.getElementById('upload_vocabularyPasteStatus').style.display = 'none';
    document.getElementById('upload_vocabularyImportStatus').textContent = '';
    delete document.getElementById('upload_vocabularyImportStatus').dataset.imported;
    syncMaterialContentType('upload_');
    modal.classList.add('show');
}

function closeUploadModal() {
    const modal = document.getElementById('uploadModal');
    modal.classList.remove('show');
}

document.getElementById('uploadModal').addEventListener('click', function(e) {
    if (e.target === this) closeUploadModal();
});

@if(session('upload_form_failed'))
openUploadModal();
document.getElementById('upload_ten').value = @json(old('ten', ''));
document.getElementById('upload_mo_ta').value = @json(old('mo_ta', ''));
document.getElementById('upload_contentTextInput').value = @json(old('content_text', ''));
document.getElementById('upload_urlInput').value = @json(old('url', ''));
document.getElementById('upload_loaiSelect').value = @json(old('loai', 'pdf'));
document.getElementById('upload_category_id').value = @json(old('category_id', ''));
window.CenterFormSelect?.sync(document.getElementById('upload_loaiSelect'));
window.CenterFormSelect?.sync(document.getElementById('upload_category_id'));
document.getElementById('upload_vocabularyFileMode').value = @json(old('vocabulary_file_mode', 'table'));
switchAttachMethod('upload_', @json(old('attach_method', 'file')));
switchVocabularyInputMode('upload_', @json(old('vocabulary_input_mode', 'table')));
let oldVocabulary = [];
try { oldVocabulary = JSON.parse(@json(old('vocabulary_json', '[]'))); } catch (error) {}
if (Array.isArray(oldVocabulary)) oldVocabulary.forEach(function(word) { addMaterialVocabulary('upload_', word); });
if (oldVocabulary.length && document.getElementById('upload_attachMethodInput').value === 'file') {
    document.getElementById('upload_vocabularyImportStatus').dataset.imported = '1';
}
syncMaterialContentType('upload_');
document.querySelector('#uploadModal .tl-form-modal-body').scrollTop = 0;
@endif

function materialPhpSizeToBytes(value) {
    const match = String(value || '').trim().match(/^(\d+(?:\.\d+)?)\s*([KMG])?/i);
    if (!match || Number(match[1]) === 0) return Infinity;
    const multiplier = {K: 1024, M: 1024 ** 2, G: 1024 ** 3}[String(match[2] || '').toUpperCase()] || 1;
    return Number(match[1]) * multiplier;
}

const uploadFormEl = document.getElementById('tailieuUploadForm');
if (uploadFormEl) {
    uploadFormEl.addEventListener('submit', function(e) {
        const tenInput = document.getElementById('upload_ten');
        if (tenInput && !tenInput.value.trim()) {
            e.preventDefault();
            if (window.CenterValidation) {
                window.CenterValidation.showError(tenInput, 'Vui lòng nhập tên học liệu!');
            } else {
                tenInput.focus();
            }
            return false;
        }

        const method = document.getElementById('upload_attachMethodInput')?.value || 'file';
        const isFlashcard = document.getElementById('upload_loaiSelect')?.value === 'flashcard';
        const isVocabulary = document.getElementById('upload_loaiSelect')?.value === 'vocabulary';
        const fileInput = document.getElementById('upload_fileInput');
        const originalVocabularyFile = isVocabulary && method === 'file' && document.getElementById('upload_vocabularyFileMode').value === 'original';
        const file = method !== 'url' && !isFlashcard && (!isVocabulary || originalVocabularyFile) ? fileInput?.files?.[0] : null;
        const serverFileLimit = Math.min(
            materialPhpSizeToBytes(@json(ini_get('upload_max_filesize'))),
            materialPhpSizeToBytes(@json(ini_get('post_max_size')))
        );
        const fileLimit = Math.min(200 * 1024 * 1024, serverFileLimit || Infinity);

        if (file && file.size > fileLimit) {
            e.preventDefault();
            const limitMB = (fileLimit / (1024 * 1024)).toFixed(1);
            const message = 'File "' + file.name + '" vượt quá giới hạn tải lên hiện tại (' + limitMB + ' MB).';
            const dropzone = document.getElementById('upload_dropzone');
            if (window.CenterValidation && dropzone) {
                window.CenterValidation.showError(dropzone, message);
            } else {
                alert(message);
            }
            return false;
        }

        if (file && file.size > 100 * 1024 * 1024) {
            const confirmInput = document.getElementById('confirmLargeFileInput');
            if (confirmInput && confirmInput.value !== '1') {
                e.preventDefault();
                const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
                const message = 'File "' + file.name + '" có dung lượng lớn (' + sizeMB + 'MB). Bạn có chắc chắn muốn upload file này không?';
                if (window.showCenterConfirmModal) {
                    window.showCenterConfirmModal({
                        title: 'Xác nhận upload file lớn',
                        message: message,
                        confirmText: 'Đồng ý upload',
                        cancelText: 'Hủy',
                        onConfirm: function() {
                            confirmInput.value = '1';
                            uploadFormEl.submit();
                        }
                    });
                } else if (confirm(message)) {
                    confirmInput.value = '1';
                    uploadFormEl.submit();
                }
                return false;
            }
        }

        if (method === 'file') {
            if (isVocabulary) {
                if (originalVocabularyFile) {
                    if (!file) {
                        e.preventDefault();
                        window.CenterValidation?.showError(document.getElementById('upload_dropzone'), 'Vui lòng chọn file từ vựng.');
                    }
                    return;
                }
                if (!document.getElementById('upload_vocabularyImportStatus').dataset.imported) {
                    e.preventDefault();
                    document.getElementById('upload_vocabularyImportStatus').textContent = 'Vui lòng chọn file CSV từ vựng.';
                    return;
                }
                if (!validateMaterialVocabulary('upload_')) e.preventDefault();
                return;
            }
            if (isFlashcard) {
                if (!document.getElementById('upload_flashcardImportStatus').dataset.imported) {
                    e.preventDefault();
                    document.getElementById('upload_flashcardImportStatus').textContent = 'Vui lòng chọn file CSV để tạo thẻ.';
                    return;
                }
                if (!validateMaterialFlashcards('upload_')) e.preventDefault();
                return;
            }
            if (!file) {
                e.preventDefault();
                const dropzone = document.getElementById('upload_dropzone') || document.getElementById('upload_fileDisplay');
                if (window.CenterValidation && dropzone) {
                    window.CenterValidation.showError(dropzone, 'Vui lòng chọn file học liệu để upload!');
                }
                return false;
            }
        } else if (method === 'url') {
            const urlInput = document.getElementById('upload_urlInput');
            if (!urlInput || !urlInput.value.trim()) {
                e.preventDefault();
                if (window.CenterValidation) {
                    window.CenterValidation.showError(urlInput, 'Vui lòng dán đường dẫn link (YouTube / Drive / URL)!');
                } else if (urlInput) {
                    urlInput.focus();
                }

                return false;
            }
        } else if (method === 'content') {
            if (isVocabulary) {
                if (document.getElementById('upload_vocabularyInputMode').value === 'text') {
                    const input = document.getElementById('upload_contentTextInput');
                    if (!input.value.trim()) {
                        e.preventDefault();
                        window.CenterValidation?.showError(input, 'Vui lòng nhập nội dung từ vựng.');
                        input.focus();
                    }
                } else if (!validateMaterialVocabulary('upload_')) e.preventDefault();
                return;
            }
            if (isFlashcard) {
                if (!validateMaterialFlashcards('upload_')) e.preventDefault();
                return;
            }
            const contentInput = document.getElementById('upload_contentTextInput');

            if (!contentInput || !contentInput.value.trim()) {
                e.preventDefault();
                if (window.CenterValidation) {
                    window.CenterValidation.showError(contentInput, 'Vui lòng nhập nội dung / prompt học liệu!');
                } else if (contentInput) {
                    contentInput.focus();
                }

                return false;
            }
        }
    });
}

function loadTaiLieuJsZip() {
    if (window.JSZip) {
        return Promise.resolve(window.JSZip);
    }

    if (window.taiLieuJsZipPromise) {
        return window.taiLieuJsZipPromise;
    }

    window.taiLieuJsZipPromise = new Promise(function(resolve, reject) {
        function trySource(index) {
            if (index >= TAI_LIEU_JSZIP_SOURCES.length) {
                window.taiLieuJsZipPromise = null;
                reject(new Error('Không tải được thư viện đọc PPTX.'));
                return;
            }

            const script = document.createElement('script');
            script.src = TAI_LIEU_JSZIP_SOURCES[index];
            script.async = true;

            script.onload = function() {
                if (window.JSZip) {
                    resolve(window.JSZip);
                } else {
                    script.remove();
                    trySource(index + 1);
                }
            };

            script.onerror = function() {
                script.remove();
                trySource(index + 1);
            };

            document.head.appendChild(script);
        }

        trySource(0);
    });

    return window.taiLieuJsZipPromise;
}

function readFileAsBinaryString(file) {
    return new Promise(function(resolve, reject) {
        const reader = new FileReader();
        reader.onload = function() {
            resolve(reader.result);
        };
        reader.onerror = function() {
            reject(new Error('Không đọc được tệp PPTX.'));
        };
        reader.readAsBinaryString(file);
    });
}

function normalizePptxPath(path) {
    const parts = [];

    path.split('/').forEach(function(part) {
        if (part === '..') {
            parts.pop();
        } else if (part && part !== '.') {
            parts.push(part);
        }
    });

    return parts.join('/');
}

function getPptxElementsByLocalName(element, localName) {
    if (!element) {
        return [];
    }

    return Array.from(element.getElementsByTagName('*')).filter(function(child) {
        return child.localName === localName;
    });
}

function getPptxRelationships(zip, path) {
    const file = zip.file(path);

    if (!file) {
        return {};
    }

    const xml = new DOMParser().parseFromString(file.asText(), 'application/xml');
    const relationships = {};

    getPptxElementsByLocalName(xml, 'Relationship').forEach(function(relation) {
        const id = relation.getAttribute('Id');
        const target = relation.getAttribute('Target');
        if (id && target) {
            relationships[id] = target;
        }
    });

    return relationships;
}

function getPptxColor(element, defaultColor) {
    if (!element) {
        return defaultColor || '';
    }

    const rgb = getPptxElementsByLocalName(element, 'srgbClr')[0];
    if (rgb && rgb.getAttribute('val')) {
        return '#' + rgb.getAttribute('val');
    }

    const scheme = getPptxElementsByLocalName(element, 'schemeClr')[0];
    if (scheme && scheme.getAttribute('val')) {
        const schemeColors = {
            lt1: '#ffffff',
            dk1: '#000000',
            lt2: '#e7e6e6',
            dk2: '#44546a',
            tx1: '#000000',
            tx2: '#44546a',
            bg1: '#ffffff',
            bg2: '#e7e6e6',
            accent1: '#4472c4',
            accent2: '#ed7d31',
            accent3: '#a5a5a5',
            accent4: '#ffc000',
            accent5: '#5b9bd5',
            accent6: '#70ad47',
        };
        const val = scheme.getAttribute('val');
        if (schemeColors[val]) {
            return schemeColors[val];
        }
    }

    const sys = getPptxElementsByLocalName(element, 'sysClr')[0];
    if (sys && sys.getAttribute('lastClr')) {
        return '#' + sys.getAttribute('lastClr');
    }

    const prst = getPptxElementsByLocalName(element, 'prstClr')[0];
    if (prst && prst.getAttribute('val')) {
        return prst.getAttribute('val');
    }

    return defaultColor || '';
}

function isPptxColorDark(hex) {
    if (!hex || hex[0] !== '#') {
        return false;
    }

    let c = hex.slice(1);
    if (c.length === 3) {
        c = c[0] + c[0] + c[1] + c[1] + c[2] + c[2];
    }
    if (c.length !== 6) {
        return false;
    }

    const r = parseInt(c.slice(0, 2), 16);
    const g = parseInt(c.slice(2, 4), 16);
    const b = parseInt(c.slice(4, 6), 16);

    return (r * 0.299 + g * 0.587 + b * 0.114) < 140;
}

function getPptxTransform(element) {
    const shapeProperties = getPptxElementsByLocalName(element, 'spPr')[0];
    const transform = shapeProperties ? getPptxElementsByLocalName(shapeProperties, 'xfrm')[0] : null;
    const offset = transform ? getPptxElementsByLocalName(transform, 'off')[0] : null;
    const extent = transform ? getPptxElementsByLocalName(transform, 'ext')[0] : null;

    return offset && extent ? {
        x: Number(offset.getAttribute('x')) || 0,
        y: Number(offset.getAttribute('y')) || 0,
        width: Number(extent.getAttribute('cx')) || 0,
        height: Number(extent.getAttribute('cy')) || 0,
        rotation: (Number(transform.getAttribute('rot')) || 0) / 60000,
        flipH: transform.getAttribute('flipH') === '1',
        flipV: transform.getAttribute('flipV') === '1',
    } : null;
}

function getPptxPlaceholderKey(shape) {
    const placeholder = getPptxElementsByLocalName(shape, 'ph')[0];

    if (!placeholder) {
        return '';
    }

    const index = placeholder.getAttribute('idx');
    return index ? 'idx:' + index : 'type:' + (placeholder.getAttribute('type') || 'obj');
}

function getPptxLayoutTransforms(zip, slidePath) {
    const slideRelationsFile = zip.file('ppt/slides/_rels/' + slidePath.split('/').pop() + '.rels');
    if (!slideRelationsFile) {
        return {};
    }

    const slideRelationsXml = new DOMParser().parseFromString(slideRelationsFile.asText(), 'application/xml');
    const layoutRelation = getPptxElementsByLocalName(slideRelationsXml, 'Relationship').find(function(relation) {
        return /\/slideLayout$/.test(relation.getAttribute('Type') || '');
    });
    if (!layoutRelation) {
        return {};
    }

    const transforms = {};
    const layoutPath = normalizePptxPath('ppt/slides/' + layoutRelation.getAttribute('Target'));
    const layoutFile = zip.file(layoutPath);
    if (layoutFile) {
        const layoutXml = new DOMParser().parseFromString(layoutFile.asText(), 'application/xml');
        getPptxElementsByLocalName(layoutXml, 'sp').forEach(function(shape) {
            const key = getPptxPlaceholderKey(shape);
            const transform = getPptxTransform(shape);
            if (key && transform) {
                transforms[key] = transform;
            }
        });

        const layoutRelationsPath = layoutPath.replace(/[^/]+$/, '_rels/$&.rels');
        const layoutRelationsFile = zip.file(layoutRelationsPath);
        if (layoutRelationsFile) {
            const layoutRelationsXml = new DOMParser().parseFromString(layoutRelationsFile.asText(), 'application/xml');
            const masterRelation = getPptxElementsByLocalName(layoutRelationsXml, 'Relationship').find(function(relation) {
                return /\/slideMaster$/.test(relation.getAttribute('Type') || '');
            });
            const masterPath = masterRelation ? normalizePptxPath(layoutPath.replace(/[^/]+$/, '') + masterRelation.getAttribute('Target')) : '';
            const masterFile = masterPath ? zip.file(masterPath) : null;
            if (masterFile) {
                const masterXml = new DOMParser().parseFromString(masterFile.asText(), 'application/xml');
                getPptxElementsByLocalName(masterXml, 'sp').forEach(function(shape) {
                    const key = getPptxPlaceholderKey(shape);
                    const transform = getPptxTransform(shape);
                    if (key && transform && !transforms[key]) {
                        transforms[key] = transform;
                    }
                });
            }
        }
    }

    return transforms;
}

function getPptxGroupTransform(group, parentMapping) {
    const properties = getPptxElementsByLocalName(group, 'grpSpPr')[0];
    const transform = properties ? getPptxElementsByLocalName(properties, 'xfrm')[0] : null;
    const offset = transform ? getPptxElementsByLocalName(transform, 'off')[0] : null;
    const extent = transform ? getPptxElementsByLocalName(transform, 'ext')[0] : null;
    const childOffset = transform ? getPptxElementsByLocalName(transform, 'chOff')[0] : null;
    const childExtent = transform ? getPptxElementsByLocalName(transform, 'chExt')[0] : null;

    if (!offset || !extent || !childOffset || !childExtent) {
        return null;
    }

    const width = Number(extent.getAttribute('cx')) || 0;
    const height = Number(extent.getAttribute('cy')) || 0;
    const childWidth = Number(childExtent.getAttribute('cx')) || width;
    const childHeight = Number(childExtent.getAttribute('cy')) || height;
    const scaleX = childWidth ? width / childWidth : 1;
    const scaleY = childHeight ? height / childHeight : 1;

    return {
        scaleX: parentMapping.scaleX * scaleX,
        scaleY: parentMapping.scaleY * scaleY,
        offsetX: parentMapping.offsetX + ((Number(offset.getAttribute('x')) || 0) - (Number(childOffset.getAttribute('x')) || 0) * scaleX) * parentMapping.scaleX,
        offsetY: parentMapping.offsetY + ((Number(offset.getAttribute('y')) || 0) - (Number(childOffset.getAttribute('y')) || 0) * scaleY) * parentMapping.scaleY,
    };
}

function mapPptxTransform(transform, mapping) {
    return {
        x: mapping.offsetX + transform.x * mapping.scaleX,
        y: mapping.offsetY + transform.y * mapping.scaleY,
        width: transform.width * mapping.scaleX,
        height: transform.height * mapping.scaleY,
        rotation: transform.rotation,
        flipH: transform.flipH,
        flipV: transform.flipV,
    };
}

function positionPptxElement(node, transform, slideWidth, slideHeight) {
    node.style.left = (transform.x / slideWidth * 100) + '%';
    node.style.top = (transform.y / slideHeight * 100) + '%';
    node.style.width = (transform.width / slideWidth * 100) + '%';
    node.style.height = (transform.height / slideHeight * 100) + '%';

    if (transform.rotation || transform.flipH || transform.flipV) {
        const transforms = [];

        if (transform.rotation) {
            transforms.push('rotate(' + transform.rotation + 'deg)');
        }
        if (transform.flipH || transform.flipV) {
            transforms.push('scale(' + (transform.flipH ? '-1' : '1') + ', ' + (transform.flipV ? '-1' : '1') + ')');
        }

        node.style.transform = transforms.join(' ');
    }
}

function renderPptxTextShape(shape, slideWidth, slideHeight, mapping, placeholderTransforms, slideIsDark) {
    const placeholderKey = getPptxPlaceholderKey(shape);
    const rawTransform = getPptxTransform(shape) || placeholderTransforms[placeholderKey] || {
        x: 0,
        y: 0,
        width: slideWidth,
        height: slideHeight / 8,
        rotation: 0,
        flipH: false,
        flipV: false,
    };
    const transform = rawTransform && mapping ? mapPptxTransform(rawTransform, mapping) : rawTransform;
    const textBody = getPptxElementsByLocalName(shape, 'txBody')[0];

    if (!transform || !textBody) {
        return null;
    }

    const node = document.createElement('div');
    node.className = 'tl-pptx-slide__item tl-pptx-slide__text';
    node.style.zIndex = '2';
    positionPptxElement(node, transform, slideWidth, slideHeight);

    const shapeProperties = getPptxElementsByLocalName(shape, 'spPr')[0];
    const fill = shapeProperties ? getPptxElementsByLocalName(shapeProperties, 'solidFill')[0] : null;
    const backgroundColor = getPptxColor(fill);
    if (backgroundColor) {
        node.style.backgroundColor = backgroundColor;
        node.style.color = isPptxColorDark(backgroundColor) ? '#f8fafc' : '#1f2937';
    } else {
        node.style.color = slideIsDark ? '#f8fafc' : '#1f2937';
    }

    const presetGeometry = shapeProperties ? getPptxElementsByLocalName(shapeProperties, 'prstGeom')[0] : null;
    if (presetGeometry && ['ellipse', 'roundRect'].includes(presetGeometry.getAttribute('prst'))) {
        node.style.borderRadius = presetGeometry.getAttribute('prst') === 'ellipse' ? '50%' : '8%';
    }

    const line = shapeProperties ? getPptxElementsByLocalName(shapeProperties, 'ln')[0] : null;
    const lineColor = line ? getPptxColor(getPptxElementsByLocalName(line, 'solidFill')[0]) : '';
    if (lineColor) {
        node.style.border = '1px solid ' + lineColor;
    }

    const bodyProperties = getPptxElementsByLocalName(textBody, 'bodyPr')[0];
    if (bodyProperties) {
        const anchor = bodyProperties.getAttribute('anchor');
        node.style.justifyContent = anchor === 'ctr' ? 'center' : (anchor === 'b' ? 'flex-end' : 'flex-start');
    }

    const paragraphs = getPptxElementsByLocalName(textBody, 'p');
    paragraphs.forEach(function(paragraph) {
        const line = document.createElement('p');
        const paragraphProperties = getPptxElementsByLocalName(paragraph, 'pPr')[0];
        const alignment = paragraphProperties ? paragraphProperties.getAttribute('algn') : '';
        line.style.textAlign = alignment === 'ctr' ? 'center' : (alignment === 'r' ? 'right' : (alignment === 'just' ? 'justify' : 'left'));

        getPptxElementsByLocalName(paragraph, 't').forEach(function(textElement) {
            const run = textElement.parentElement;
            const span = document.createElement('span');
            span.textContent = textElement.textContent;
            const runProperties = getPptxElementsByLocalName(run, 'rPr')[0]
                || getPptxElementsByLocalName(run, 'defRPr')[0]
                || getPptxElementsByLocalName(paragraph, 'defRPr')[0]
                || getPptxElementsByLocalName(textBody, 'defRPr')[0];
            if (runProperties) {
                const fontSize = Number(runProperties.getAttribute('sz'));
                if (fontSize) {
                    span.style.fontSize = (((fontSize / 100) * 12700 / slideWidth) * 100) + 'cqw';
                }
                if (runProperties.getAttribute('b') === '1') {
                    span.style.fontWeight = '700';
                }
                const color = getPptxColor(runProperties)
                    || getPptxColor(paragraphProperties)
                    || getPptxColor(textBody);
                if (color) {
                    span.style.color = color;
                }
            }
            line.appendChild(span);
        });

        if (line.textContent) {
            node.appendChild(line);
        }
    });

    if (!node.textContent) {
        const rawText = getPptxElementsByLocalName(shape, 't').map(function(textElement) {
            return textElement.textContent;
        }).join(' ');
        if (rawText) {
            const fallbackText = document.createElement('span');
            fallbackText.textContent = rawText;
            fallbackText.style.fontSize = '1.5cqw';
            node.appendChild(fallbackText);
        }
    }

    return node.textContent || backgroundColor || lineColor ? node : null;
}

async function renderPptxPreview(file, content, preview) {
    if (file.size > 50 * 1024 * 1024) {
        content.replaceChildren(createPreviewNotice('Tệp trên 50 MB quá lớn để dựng bản xem trước trong trình duyệt.'));
        return;
    }

    content.classList.add('is-pptx-preview');
    content.innerHTML = '<div class="tl-file-preview__notice">Đang dựng bản xem trước PowerPoint...</div>';

    try {
        const JSZip = await loadTaiLieuJsZip();
        const binary = await readFileAsBinaryString(file);
        const zip = new JSZip(binary);
        const presentationRelations = getPptxRelationships(zip, 'ppt/_rels/presentation.xml.rels');
        const presentationFile = zip.file('ppt/presentation.xml');
        let slidePaths = [];
        let slideWidth = 12192000;
        let slideHeight = 6858000;

        if (presentationFile) {
            const presentationXml = new DOMParser().parseFromString(presentationFile.asText(), 'application/xml');
            const slideSize = getPptxElementsByLocalName(presentationXml, 'sldSz')[0];
            if (slideSize) {
                slideWidth = Number(slideSize.getAttribute('cx')) || slideWidth;
                slideHeight = Number(slideSize.getAttribute('cy')) || slideHeight;
            }
            const slideIds = getPptxElementsByLocalName(presentationXml, 'sldId');
            slidePaths = slideIds.map(function(slideId) {
                const relationId = slideId.getAttribute('r:id')
                    || Array.from(slideId.attributes).find(function(attr) { return attr.localName === 'id'; })?.value;
                const target = relationId ? presentationRelations[relationId] : '';

                return target ? normalizePptxPath('ppt/' + target) : '';
            }).filter(Boolean);
        }

        if (!slidePaths.length) {
            slidePaths = Object.keys(zip.files)
                .filter(function(path) { return /^ppt\/slides\/slide\d+\.xml$/.test(path); })
                .sort(function(left, right) {
                    return Number(left.match(/slide(\d+)/)[1]) - Number(right.match(/slide(\d+)/)[1]);
                });
        }

        if (!slidePaths.length) {
            throw new Error('Không tìm thấy trang trình chiếu trong tệp.');
        }

        const imageUrls = [];
        const imageMimeTypes = {
            png: 'image/png',
            jpg: 'image/jpeg',
            jpeg: 'image/jpeg',
            gif: 'image/gif',
            svg: 'image/svg+xml',
        };
        content.replaceChildren();

        for (let index = 0; index < slidePaths.length; index++) {
            const slidePath = slidePaths[index];
            const slideFile = zip.file(slidePath);

            if (!slideFile) {
                continue;
            }

            const slideXml = new DOMParser().parseFromString(slideFile.asText(), 'application/xml');
            const slide = document.createElement('section');
            slide.className = 'tl-pptx-slide';
            slide.style.aspectRatio = slideWidth + ' / ' + slideHeight;
            slide.dataset.slideHeight = String(slideHeight);

            const background = getPptxElementsByLocalName(slideXml, 'bg')[0];
            const backgroundColor = getPptxColor(background);
            const slideIsDark = backgroundColor ? isPptxColorDark(backgroundColor) : false;
            if (backgroundColor) {
                slide.style.backgroundColor = backgroundColor;
            }

            const slideNumber = slidePath.match(/slide\d+\.xml$/)[0];
            const relationsPath = 'ppt/slides/_rels/' + slideNumber + '.rels';
            const slideRelations = getPptxRelationships(zip, relationsPath);
            const placeholderTransforms = getPptxLayoutTransforms(zip, slidePath);
            const shapeTree = getPptxElementsByLocalName(slideXml, 'spTree')[0];
            const rootMapping = { scaleX: 1, scaleY: 1, offsetX: 0, offsetY: 0 };
            function renderShape(shape, mapping, renderImages) {
                if (shape.localName === 'grpSp') {
                    const groupMapping = getPptxGroupTransform(shape, mapping);
                    if (groupMapping) {
                        Array.from(shape.children).forEach(function(child) {
                            renderShape(child, groupMapping, renderImages);
                        });
                    }
                } else if (shape.localName === 'pic' && renderImages) {
                    const blip = getPptxElementsByLocalName(shape, 'blip')[0];
                    const rawTransform = getPptxTransform(shape);
                    const transform = rawTransform ? mapPptxTransform(rawTransform, mapping) : null;
                    const embedId = blip ? (blip.getAttribute('r:embed') || Array.from(blip.attributes).find(function(attr) { return attr.localName === 'embed'; })?.value) : '';
                    const target = embedId ? slideRelations[embedId] : '';
                    const imagePath = target ? normalizePptxPath('ppt/slides/' + target) : '';
                    const imageFile = imagePath ? zip.file(imagePath) : null;

                    if (!imageFile || !transform) {
                        return;
                    }

                    const extension = imagePath.split('.').pop().toLowerCase();
                    const imageBlob = new Blob([imageFile.asUint8Array()], {
                        type: imageMimeTypes[extension] || 'application/octet-stream',
                    });
                    const imageUrl = URL.createObjectURL(imageBlob);
                    imageUrls.push(imageUrl);

                    const image = document.createElement('img');
                    image.className = 'tl-pptx-slide__item tl-pptx-slide__image';
                    image.src = imageUrl;
                    image.alt = 'Ảnh trên trang ' + (index + 1);
                    positionPptxElement(image, transform, slideWidth, slideHeight);
                    slide.appendChild(image);
                } else if (shape.localName === 'sp' && !renderImages) {
                    const textShape = renderPptxTextShape(shape, slideWidth, slideHeight, mapping, placeholderTransforms, slideIsDark);
                    if (textShape) {
                        slide.appendChild(textShape);
                    }
                }
            }
            Array.from(shapeTree ? shapeTree.children : []).forEach(function(shape) {
                renderShape(shape, rootMapping, true);
            });
            Array.from(shapeTree ? shapeTree.children : []).forEach(function(shape) {
                renderShape(shape, rootMapping, false);
            });

            content.appendChild(slide);
        }

        preview.dataset.objectUrls = JSON.stringify(imageUrls);

        if (!content.childElementCount) {
            throw new Error('Không đọc được nội dung trình chiếu.');
        }
    } catch (error) {
        content.innerHTML = '';
        const notice = document.createElement('div');
        notice.className = 'tl-file-preview__notice';
        notice.textContent = error.message || 'Không thể tạo bản xem trước PowerPoint.';
        content.appendChild(notice);
    }
}

function handleFileSelected(input, displayId, nameId, sizeId) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const displayEl = document.getElementById(displayId);
    const nameEl = document.getElementById(nameId);
    const sizeEl = document.getElementById(sizeId);
    const prefix = input.id.startsWith('edit_') ? 'edit_' : 'upload_';
    const preview = document.getElementById(prefix + 'filePreview');
    const previewName = document.getElementById(prefix + 'previewFileName');
    const previewContent = document.getElementById(prefix + 'previewContent');

    if (preview && preview.dataset.objectUrl) {
        URL.revokeObjectURL(preview.dataset.objectUrl);
        delete preview.dataset.objectUrl;
    }
    if (preview && preview.dataset.objectUrls) {
        JSON.parse(preview.dataset.objectUrls).forEach(URL.revokeObjectURL);
        delete preview.dataset.objectUrls;
    }

    nameEl.textContent = file.name;
    const sz = file.size > 1048576 ? (file.size / 1048576).toFixed(2) + ' MB' : (file.size / 1024).toFixed(0) + ' KB';
    sizeEl.textContent = sz;
    displayEl.style.display = 'flex';
    const confirmButton = document.getElementById(prefix + 'confirmDialogueFile');
    if (confirmButton) confirmButton.dataset.confirmed = '0';
    syncDialogueFileSelection(prefix);

    if (preview && previewName && previewContent) {
        preview.hidden = false;
        previewName.textContent = file.name;
        previewContent.replaceChildren();
        previewContent.classList.remove('is-pptx-preview');

        const extension = file.name.split('.').pop().toLowerCase();
        const objectUrl = URL.createObjectURL(file);
        preview.dataset.objectUrl = objectUrl;
        let previewElement = null;

        if (file.type.startsWith('image/') || ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
            previewElement = document.createElement('img');
            previewElement.src = objectUrl;
            previewElement.alt = file.name;
        } else if (file.type === 'application/pdf' || extension === 'pdf') {
            previewElement = document.createElement('iframe');
            previewElement.src = objectUrl;
            previewElement.title = 'PDF preview: ' + file.name;
        } else if (file.type.startsWith('video/') || ['mp4', 'webm', 'mov', 'avi', 'mkv'].includes(extension)) {
            previewElement = document.createElement('video');
            previewElement.src = objectUrl;
            previewElement.controls = true;
            previewElement.preload = 'metadata';
            previewElement.addEventListener('error', function() {
                previewElement.replaceWith(createPreviewNotice('Trình duyệt không hỗ trợ giải mã video này.'));
            }, { once: true });
        } else if (file.type.startsWith('audio/') || ['mp3', 'wav', 'ogg', 'm4a'].includes(extension)) {
            previewElement = document.createElement('audio');
            previewElement.src = objectUrl;
            previewElement.controls = true;
            previewElement.addEventListener('error', function() {
                previewElement.replaceWith(createPreviewNotice('Trình duyệt không hỗ trợ giải mã audio này.'));
            }, { once: true });
        } else if (extension === 'pptx') {
            renderPptxPreview(file, previewContent, preview);
            previewElement = null;
        } else if (['txt', 'md', 'csv'].includes(extension) && file.size <= 2 * 1024 * 1024) {
            previewElement = document.createElement('pre');
            file.text().then(function(text) {
                previewElement.textContent = text;
            });
        } else {
            previewElement = createPreviewNotice('Trình duyệt không hỗ trợ xem trước định dạng này trước khi upload.');
        }

        if (previewElement) {
            previewContent.appendChild(previewElement);
        }
    }

    if (input.id === 'fileInput') {
        const ext = file.name.split('.').pop().toLowerCase();
        const scormOpt = document.getElementById('scormOption');
        if (scormOpt) {
            scormOpt.style.display = (ext === 'zip' || ext === 'rar') ? 'block' : 'none';
        }
    }
}

function createPreviewNotice(message) {
    const notice = document.createElement('div');
    notice.className = 'tl-file-preview__notice';
    notice.textContent = message;

    return notice;
}

function clearSelectedFile(inputId, displayId) {
    const input = document.getElementById(inputId);
    const displayEl = document.getElementById(displayId);
    input.value = '';
    displayEl.style.display = 'none';
    const prefix = inputId.startsWith('edit_') ? 'edit_' : 'upload_';
    const confirmButton = document.getElementById(prefix + 'confirmDialogueFile');
    if (confirmButton) confirmButton.dataset.confirmed = '0';
    syncDialogueFileSelection(prefix);
    const preview = document.getElementById(prefix + 'filePreview');

    if (preview) {
        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
            delete preview.dataset.objectUrl;
        }
        if (preview.dataset.objectUrls) {
            JSON.parse(preview.dataset.objectUrls).forEach(URL.revokeObjectURL);
            delete preview.dataset.objectUrls;
        }
        preview.hidden = true;
        document.getElementById(prefix + 'previewContent').replaceChildren();
        document.getElementById(prefix + 'previewFileName').textContent = '';
    }

    if (inputId === 'fileInput') {
        const scormOpt = document.getElementById('scormOption');
        if (scormOpt) scormOpt.style.display = 'none';
    }
}

function syncDialogueFileSelection(prefix) {
    const actions = document.getElementById(prefix + 'dialogueFileActions');
    const button = document.getElementById(prefix + 'confirmDialogueFile');
    const status = document.getElementById(prefix + 'dialogueFileSelectionStatus');
    const file = document.getElementById(prefix + 'fileInput')?.files?.[0];
    const isDialogue = document.getElementById(prefix + 'loaiSelect')?.value === 'dialogue';
    if (!actions || !button || !status) return;

    const visible = isDialogue && !!file;
    actions.style.display = visible ? 'flex' : 'none';
    if (!visible) return;

    const confirmed = button.dataset.confirmed === '1';
    actions.classList.toggle('is-confirmed', confirmed);
    button.disabled = confirmed;
    button.querySelector('span').textContent = confirmed ? 'Đã xác nhận file' : 'Xác nhận file';
    status.textContent = confirmed
        ? 'File sẽ được lưu cùng nội dung khi bấm Lưu học liệu.'
        : 'File đã được chọn. Xác nhận để hoàn tất bước đính kèm.';
}

function confirmDialogueFile(prefix) {
    const button = document.getElementById(prefix + 'confirmDialogueFile');
    if (!button || !document.getElementById(prefix + 'fileInput')?.files?.length) return;
    button.dataset.confirmed = '1';
    syncDialogueFileSelection(prefix);
}

function switchMaterialTypeUI(prefix, type) {
    if (['youtube', 'drive'].includes(type)) {
        switchAttachMethod(prefix, 'url');
    } else if (['dialogue', 'speaking_prompt', 'ai_prompt', 'homework_template'].includes(type)) {
        switchAttachMethod(prefix, 'content');
    } else {
        switchAttachMethod(prefix, 'file');
    }
}

function switchAttachMethod(prefix, method) {
    if (typeof prefix === 'string' && (prefix === 'file' || prefix === 'url' || prefix === 'content')) {
        method = prefix;
        prefix = 'upload_';
    }
    const attachMethodInput = document.getElementById(prefix + 'attachMethodInput');
    const fileSec = document.getElementById(prefix + 'attachFileSection');
    const urlSec = document.getElementById(prefix + 'attachUrlSection');
    const contentSec = document.getElementById(prefix + 'attachContentSection');
    const fileInput = document.getElementById(prefix + 'fileInput');
    const urlInput = document.getElementById(prefix + 'urlInput');
    const contentInput = document.getElementById(prefix + 'contentTextInput');
    const contentSectionFileNotice = document.getElementById(prefix + 'contentSelectedFile');
    const fileContentStatus = document.getElementById(prefix + 'dialogueFileContentStatus');
    const btnFile = document.getElementById(prefix + 'btnAttachFile');
    const btnUrl = document.getElementById(prefix + 'btnAttachUrl');
    const btnContent = document.getElementById(prefix + 'btnAttachContent');
    const type = document.getElementById(prefix + 'loaiSelect')?.value || '';

    if (!attachMethodInput) return;
    attachMethodInput.value = method;
    if (btnFile) btnFile.innerHTML = type === 'vocabulary' ? '<i class="fa fa-cloud-upload"></i> Upload file' : '<i class="fa fa-cloud-upload"></i> File đính kèm';
    if (btnContent) btnContent.innerHTML = type === 'vocabulary' ? '<i class="fa fa-pencil"></i> Nhập trực tiếp' : '<i class="fa fa-code"></i> Nội dung / Prompt';
    if (btnUrl) btnUrl.innerHTML = type === 'vocabulary' ? '<i class="fa fa-google"></i> Link Drive / URL' : '<i class="fa fa-link"></i> Link URL / Embed';

    const activeStyle = 'flex:1;font-size:13px;padding:9px 14px !important;';
    const inactiveStyle = 'flex:1;font-size:13px;padding:9px 14px !important;border:none !important;background:transparent !important;box-shadow:none !important;color:#64748b !important;';

    if (fileSec) fileSec.style.display = 'none';
    if (urlSec) urlSec.style.display = 'none';
    if (contentSec) contentSec.style.display = 'none';
    if (fileInput) fileInput.removeAttribute('required');
    if (urlInput) urlInput.removeAttribute('required');
    if (contentInput) contentInput.removeAttribute('required');

    if (fileContentStatus) {
        const hasDialogueText = type === 'dialogue' && method === 'file' && !!contentInput?.value.trim();
        fileContentStatus.style.display = hasDialogueText ? 'block' : 'none';
        fileContentStatus.textContent = hasDialogueText
            ? 'Đã nhập nội dung ở tab Nội dung / Prompt. Nội dung này sẽ được lưu cùng file đã chọn.'
            : '';
    }
    if (contentSectionFileNotice) {
        const selectedFile = fileInput?.files?.[0];
        contentSectionFileNotice.style.display = type === 'dialogue' && method === 'content' && selectedFile ? 'block' : 'none';
        contentSectionFileNotice.textContent = selectedFile
            ? 'File "' + selectedFile.name + '" cũng sẽ được lưu. Muốn bỏ file, quay lại mục File đính kèm để xóa.'
            : '';
    }

    if (btnFile) { btnFile.className = 'tl-btn-secondary'; btnFile.style.cssText = inactiveStyle; }
    if (btnUrl) { btnUrl.className = 'tl-btn-secondary'; btnUrl.style.cssText = inactiveStyle; }
    if (btnContent) { btnContent.className = 'tl-btn-secondary'; btnContent.style.cssText = inactiveStyle; }

    if (method === 'url') {
        if (urlSec) urlSec.style.display = 'block';
        if (btnUrl) { btnUrl.className = 'tl-btn-primary'; btnUrl.style.cssText = activeStyle; }
    } else if (method === 'content') {
        if (contentSec) contentSec.style.display = 'block';
        if (btnContent) { btnContent.className = 'tl-btn-primary'; btnContent.style.cssText = activeStyle; }
    } else {
        if (fileSec) fileSec.style.display = 'block';
        if (btnFile) { btnFile.className = 'tl-btn-primary'; btnFile.style.cssText = activeStyle; }
    }
    if (fileInput) fileInput.disabled = type === 'flashcard' || (type === 'vocabulary' && !(method === 'file' && document.getElementById(prefix + 'vocabularyFileMode').value === 'original')) || (type === 'dialogue' && method === 'url');
    if (urlInput) urlInput.disabled = ['flashcard', 'vocabulary'].includes(type) && method !== 'url';
    syncMaterialContentType(prefix);
    syncDialogueFileSelection(prefix);
}

function isGoogleDriveUrl(url) {
    return url.includes('drive.google.com') || url.includes('docs.google.com');
}

function getGoogleDriveEmbedUrl(url) {
    if (!url) return '';

    const dMatch = url.match(/\/d\/([a-zA-Z0-9_-]+)/);

    if (dMatch && dMatch[1]) {
        const fileId = dMatch[1];
        
        if (url.includes('docs.google.com/document')) {
            return 'https://docs.google.com/document/d/' + fileId + '/preview';
        }

        if (url.includes('docs.google.com/spreadsheets')) {
            return 'https://docs.google.com/spreadsheets/d/' + fileId + '/preview';
        }

        if (url.includes('docs.google.com/presentation')) {
            return 'https://docs.google.com/presentation/d/' + fileId + '/preview';
        }

        return 'https://drive.google.com/file/d/' + fileId + '/preview';
    }

    const idMatch = url.match(/[?&]id=([a-zA-Z0-9_-]+)/);
    if (idMatch && idMatch[1]) {
        return 'https://drive.google.com/file/d/' + idMatch[1] + '/preview';
    }

    if (url.includes('/view') || url.includes('/edit')) {
        return url.replace(/\/(view|edit).*/, '/preview');
    }

    return url;
}

function getAudioPlaybackUrl(url) {
    try {
        const parsed = new URL(url, window.location.origin);
        if (['dropbox.com', 'www.dropbox.com'].includes(parsed.hostname.toLowerCase())) {
            parsed.searchParams.delete('dl');
            parsed.searchParams.set('raw', '1');
        }

        return parsed.href;
    } catch (error) {
        return url;
    }
}

function openDeleteDocModal(deleteUrl, docTitle) {
    const modal = document.getElementById('deleteDocModal');
    document.getElementById('deleteDocForm').action = deleteUrl;
    document.getElementById('deleteDocTitle').textContent = '"' + docTitle + '"';
    modal.classList.add('show');
}

function closeDeleteDocModal() {
    const modal = document.getElementById('deleteDocModal');
    modal.classList.remove('show');
}

document.getElementById('deleteDocModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteDocModal();
});

function openEditDocModal(doc) {
    const modal = document.getElementById('editDocModal');
    document.getElementById('editDocForm').action = '/admincp/center/tai-lieu/' + doc.id + '/sua';
    document.getElementById('edit_ten').value = doc.ten || '';
    const loaiSelect = document.getElementById('edit_loaiSelect');

    if (loaiSelect) {
        let currentLoai = doc.loai || '';

        if (!currentLoai && doc.file_path) {
            const fp = (doc.file_path || '').toLowerCase();
            const fn = (doc.file_name || '').toLowerCase();

            if (fp.includes('youtube.com') || fp.includes('youtu.be')) {
                currentLoai = 'youtube';
            } else if (fp.includes('drive.google.com')) {
                currentLoai = 'drive';
            } else if (fp.endsWith('.mp4') || fp.endsWith('.webm') || fn.endsWith('.mp4')) {
                currentLoai = 'video';
            } else if (fp.endsWith('.mp3') || fp.endsWith('.wav') || fn.endsWith('.mp3')) {
                currentLoai = 'audio';
            } else if (fp.endsWith('.ppt') || fp.endsWith('.pptx') || fn.endsWith('.pptx')) {
                currentLoai = 'ppt';
            } else if (fp.endsWith('.zip') && (doc.ten || '').toUpperCase().includes('SCORM')) {
                currentLoai = 'scorm';
            } else {
                currentLoai = 'pdf';
            }
        }

        loaiSelect.value = currentLoai || 'pdf';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(loaiSelect);
        }
    }

    const catSelect = document.getElementById('edit_category_id');

    if (catSelect) {
        catSelect.value = doc.category_id || '';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(catSelect);
        }
    }
    document.getElementById('edit_mo_ta').value = doc.mo_ta || '';

    let savedPayload = {};
    try {
        const parsed = JSON.parse(doc.payload || '{}');
        if (parsed && typeof parsed === 'object') savedPayload = parsed;
    } catch (error) {}
    const cardList = document.getElementById('edit_flashcardList');
    cardList.replaceChildren();
    if (Array.isArray(savedPayload.cards) && savedPayload.cards.length) {
        savedPayload.cards.forEach(function(card) {
            addMaterialFlashcard('edit_', card.front || '', card.back || '');
        });
    } else {
        addMaterialFlashcard('edit_', savedPayload.content || '', '');
    }
    document.getElementById('edit_contentTextInput').value = savedPayload.content || '';
    document.getElementById('edit_vocabularyInputMode').value = doc.loai === 'vocabulary' && !Array.isArray(savedPayload.words) && savedPayload.content ? 'text' : 'table';
    const vocabularyHasOriginalFile = doc.loai === 'vocabulary' && doc.file_path && doc.file_name && !/^https?:\/\//i.test(doc.file_name);
    document.getElementById('edit_vocabularyFileMode').value = vocabularyHasOriginalFile ? 'original' : 'table';
    document.getElementById('edit_fileInput').dataset.existingOriginalFile = vocabularyHasOriginalFile ? '1' : '';
    document.getElementById('edit_vocabularyPasteStatus').style.display = 'none';
    const vocabularyList = document.getElementById('edit_vocabularyList');
    vocabularyList.replaceChildren();
    if (Array.isArray(savedPayload.words)) {
        savedPayload.words.forEach(function(word) { addMaterialVocabulary('edit_', word); });
    }
    delete document.getElementById('edit_vocabularyImportStatus').dataset.imported;

    clearSelectedFile('edit_fileInput', 'edit_fileDisplay');
    document.getElementById('edit_urlInput').value = '';
    if (doc.loai === 'dialogue' && doc.file_path) {
        if (String(doc.file_name || '').startsWith('http://') || String(doc.file_name || '').startsWith('https://')) {
            document.getElementById('edit_urlInput').value = doc.file_path;
            switchAttachMethod('edit_', 'url');
        } else {
            switchAttachMethod('edit_', 'file');
        }
    } else if (doc.loai === 'flashcard' && doc.file_path) {
        document.getElementById('edit_urlInput').value = doc.file_path;
        switchAttachMethod('edit_', 'url');
    } else if (doc.loai === 'vocabulary' && doc.file_path) {
        if (vocabularyHasOriginalFile) {
            switchAttachMethod('edit_', 'file');
        } else {
            document.getElementById('edit_urlInput').value = doc.file_path;
            switchAttachMethod('edit_', 'url');
        }
    } else if (doc.loai === 'vocabulary') {
        switchAttachMethod('edit_', 'content');
    } else if (doc.loai === 'flashcard' || ['dialogue', 'speaking_prompt', 'ai_prompt', 'homework_template'].includes(doc.loai)) {
        switchAttachMethod('edit_', 'content');
    } else if (doc.file_path && (doc.file_path.startsWith('http://') || doc.file_path.startsWith('https://'))) {
        document.getElementById('edit_urlInput').value = doc.file_path;
        switchAttachMethod('edit_', 'url');
    } else {
        switchAttachMethod('edit_', 'file');
    }
    syncMaterialContentType('edit_');

    modal.classList.add('show');
}

document.getElementById('editDocForm').addEventListener('submit', function(event) {
    if (document.getElementById('edit_loaiSelect')?.value === 'flashcard' && document.getElementById('edit_attachMethodInput')?.value !== 'url' && !validateMaterialFlashcards('edit_')) {
        event.preventDefault();
    }
    if (document.getElementById('edit_loaiSelect')?.value === 'vocabulary' && document.getElementById('edit_attachMethodInput')?.value !== 'url') {
        if (document.getElementById('edit_attachMethodInput').value === 'file' && document.getElementById('edit_vocabularyFileMode').value === 'original') {
            const fileInput = document.getElementById('edit_fileInput');
            if (!fileInput.files.length && fileInput.dataset.existingOriginalFile !== '1') {
                event.preventDefault();
                window.CenterValidation?.showError(document.getElementById('edit_dropzone'), 'Vui lòng chọn file từ vựng.');
            }
        } else if (document.getElementById('edit_attachMethodInput').value === 'content' && document.getElementById('edit_vocabularyInputMode').value === 'text') {
            const input = document.getElementById('edit_contentTextInput');
            if (!input.value.trim()) {
                event.preventDefault();
                window.CenterValidation?.showError(input, 'Vui lòng nhập nội dung từ vựng.');
                input.focus();
            }
        } else if (!validateMaterialVocabulary('edit_')) event.preventDefault();
    }
});

function closeEditDocModal() {
    const modal = document.getElementById('editDocModal');
    modal.classList.remove('show');
}

document.getElementById('editDocModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditDocModal();
});

function switchEditAttachMethod(method) {
    const attachMethodInput = document.getElementById('edit_attachMethodInput');
    const fileSec = document.getElementById('edit_attachFileSection');
    const urlSec = document.getElementById('edit_attachUrlSection');
    const btnFile = document.getElementById('edit_btnAttachFile');
    const btnUrl = document.getElementById('edit_btnAttachUrl');

    attachMethodInput.value = method;

    if (method === 'url') {
        fileSec.style.display = 'none';
        urlSec.style.display = 'block';

        btnFile.style.background = '#f1f5f9';
        btnFile.style.color = 'var(--tl-text-muted)';
        btnFile.style.border = '1px solid var(--tl-border)';

        btnUrl.style.background = 'var(--tl-primary)';
        btnUrl.style.color = '#fff';
        btnUrl.style.border = 'none';
    } else {
        fileSec.style.display = 'block';
        urlSec.style.display = 'none';

        btnUrl.style.background = '#f1f5f9';
        btnUrl.style.color = 'var(--tl-text-muted)';
        btnUrl.style.border = '1px solid var(--tl-border)';

        btnFile.style.background = 'var(--tl-primary)';
        btnFile.style.color = '#fff';
        btnFile.style.border = 'none';
    }
}

function toggleUploadForm() {
    openUploadModal();
}

let tlFilterRequest = null;
let tlSearchTimer = null;

function buildTlPublicUrl(sourceUrl) {
    const url = new URL(sourceUrl, window.location.origin);
    url.searchParams.delete('ajax');

    return url;
}

function getTlListUrl(overrides) {
    const url = new URL(window.location.href);
    url.searchParams.delete('ajax');
    overrides = overrides || {};

    Object.keys(overrides).forEach(function (key) {
        const value = overrides[key];

        if (value === null || value === undefined || String(value).trim() === '') {
            url.searchParams.delete(key);
            return;
        }

        url.searchParams.set(key, value);
    });

    return url;
}

function syncTlFilterUi(publicUrl, total) {
    const parsed = new URL(publicUrl, window.location.origin);
    const loai = parsed.searchParams.get('loai') || '';
    const search = parsed.searchParams.get('search') || '';
    const searchInput = document.getElementById('tlSearch');

    if (searchInput && document.activeElement !== searchInput) {
        searchInput.value = search;
    }

    document.querySelectorAll('.tl-tabs .tl-tab').forEach(function (tab) {
        tab.classList.toggle('active', (tab.getAttribute('data-loai') || '') === loai);
    });

    const countEl = document.getElementById('tlResultCount');

    if (countEl && typeof total !== 'undefined') {
        countEl.textContent = total;
    }

    const summary = document.getElementById('tlFilterSummary');

    if (summary && typeof total !== 'undefined') {
        let html = '';

        if (loai) {
            html += '<i class="fa fa-filter" style="margin-right:4px;"></i> ' + loai.toUpperCase() + ' &nbsp;·&nbsp;';
        }

        html += '<strong>' + total + '</strong>&nbsp;kết quả';
        summary.innerHTML = html;
    }
}

function loadTlResults(sourceUrl, shouldUpdateHistory) {
    const publicUrl = buildTlPublicUrl(sourceUrl);
    const requestUrl = new URL(publicUrl);
    requestUrl.searchParams.set('ajax', '1');

    if (tlFilterRequest) {
        tlFilterRequest.abort();
    }

    const container = document.getElementById('tlResultsContainer');

    if (container) {
        container.classList.add('is-loading');
    }

    const controller = new AbortController();
    tlFilterRequest = controller;

    return fetch(requestUrl, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        signal: controller.signal,
    })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('filter failed');
            }

            return response.json();
        })
        .then(function (payload) {
            const parsed = new DOMParser().parseFromString(payload.html || '', 'text/html');
            const next = parsed.getElementById('tlResultsContainer');
            const current = document.getElementById('tlResultsContainer');

            if (!next || !current) {
                throw new Error('missing results');
            }

            current.replaceWith(next);

            if (window.CenterFormSelect) {
                window.CenterFormSelect.initialize(next);
            }

            if (shouldUpdateHistory !== false) {
                window.history.replaceState({}, '', publicUrl);
            }

            syncTlFilterUi(publicUrl, payload.total);
        })
        .catch(function (error) {
            if (error && error.name === 'AbortError') {
                return;
            }

            window.location.assign(publicUrl);
        })
        .finally(function () {
            if (tlFilterRequest === controller) {
                tlFilterRequest = null;
            }

            const latest = document.getElementById('tlResultsContainer');

            if (latest) {
                latest.classList.remove('is-loading');
            }
        });
}

function searchTlDocuments() {
    const searchInput = document.getElementById('tlSearch');
    const query = searchInput ? searchInput.value.trim() : '';
    const url = getTlListUrl({
        search: query,
        page: 1,
    });

    loadTlResults(url);
}

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('tlSearch');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(tlSearchTimer);
            tlSearchTimer = setTimeout(searchTlDocuments, 400);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(tlSearchTimer);
                searchTlDocuments();
            }
        });
    }

    window.addEventListener('popstate', function () {
        loadTlResults(window.location.href, false);
    });

    document.addEventListener('click', function (event) {
        const tab = event.target.closest('.tl-tabs .tl-tab');

        if (tab) {
            event.preventDefault();
            loadTlResults(getTlListUrl({
                loai: tab.getAttribute('data-loai') || '',
                page: 1,
            }));
            return;
        }

        const pageLink = event.target.closest('#tlResultsContainer .center-pagination a');

        if (pageLink && pageLink.href) {
            event.preventDefault();
            loadTlResults(pageLink.href);
        }
    });

    document.addEventListener('change', function (event) {
        if (!event.target || event.target.id !== 'per_page_select') {
            return;
        }

        loadTlResults(getTlListUrl({
            per_page: event.target.value,
            page: 1,
        }));
    });
});

function previewFile(url, type, title) {
    const modal = document.getElementById('previewModal');
    const body = document.getElementById('previewBody');
    modal.classList.remove('is-flashcard', 'is-vocabulary');
    document.getElementById('previewTitle').textContent = title;
    document.body.style.overflow = 'hidden';

    let html = '';
    const encodedUrl = encodeURIComponent(url);
    const cleanUrl = url.split('?')[0].toLowerCase();
    const ext = cleanUrl.split('.').pop();
    const isVideo = ['mp4', 'webm', 'ogg', 'avi', 'mkv'].includes(ext) || type === 'video';

    if ((type === 'audio' || ['mp3', 'wav', 'm4a'].includes(ext)) && !isGoogleDriveUrl(url)) {
        const container = document.createElement('div');
        container.className = 'preview-container';
        const audio = document.createElement('audio');
        audio.controls = true;
        audio.preload = 'metadata';
        audio.style.cssText = 'width:min(100% - 48px,720px)';
        audio.src = getAudioPlaybackUrl(url);
        const fallback = document.createElement('a');
        fallback.href = url;
        fallback.target = '_blank';
        fallback.rel = 'noopener noreferrer';
        fallback.textContent = 'Mở file âm thanh trong tab mới';
        fallback.style.cssText = 'display:none;margin-top:16px';
        audio.addEventListener('error', function() {
            fallback.style.display = 'block';
        });
        container.style.flexDirection = 'column';
        container.append(audio, fallback);
        body.replaceChildren(container);
        modal.classList.add('show');
        return;
    }

    if (url.includes('youtube.com') || url.includes('youtu.be')) {
        let ytId = '';
        const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
        if (match && match[1]) ytId = match[1];
        html = '<div class="preview-container"><iframe src="https://www.youtube.com/embed/'+ytId+'?autoplay=1" allowfullscreen></iframe></div>';
    } else if (isGoogleDriveUrl(url)) {
        let embedUrl = getGoogleDriveEmbedUrl(url);
        html = '<div class="preview-container"><iframe src="'+embedUrl+'" allowfullscreen style="width:100%;height:100%;border:none"></iframe></div>';
    } else if (type === 'pdf' || ext === 'pdf') {
        html = '<div class="preview-container"><iframe src="'+url+'#toolbar=0"></iframe></div>';
    } else if (type === 'image' || ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(ext)) {
        html = '<div class="preview-container"><img src="'+url+'" style="object-fit:contain" alt=""></div>';
    } else if (['word', 'excel', 'ppt'].includes(type) || ['doc','docx','xls','xlsx','ppt','pptx'].includes(ext)) {
        html = '<div class="preview-container"><iframe src="https://view.officeapps.live.com/op/view.aspx?src='+encodedUrl+'"></iframe></div>';
    } else if (isVideo) {
        html = '<div class="preview-container" style="background:#000"><video controls autoplay style="width:100%;height:100%"><source src="'+url+'"></video></div>';
    } else if (type === 'scorm') {
        html = '<div class="preview-container"><div style="text-align:center;padding:60px;color:#94a3b8"><i class="fa fa-archive" style="font-size:64px;margin-bottom:20px;color:var(--tl-primary)"></i><p style="font-size:16px;color:var(--tl-text-main);font-weight:600">Tài liệu này được gắn nhãn SCORM nhưng vẫn lưu dưới dạng ZIP</p><p style="font-size:13px;max-width:520px;margin:12px auto 0">Mục đích là để phân biệt trong bộ lọc SCORM và ZIP. Muốn xem nội dung, hãy tải file về hoặc mở trực tiếp file ZIP.</p><a href="'+url+'" target="_blank" class="btn btn-primary" style="margin-top:20px;border-radius:12px;padding:10px 24px;background:var(--tl-gradient);border:none;color:#fff;">Mở file ZIP</a></div></div>';
    } else if (url.startsWith('http://') || url.startsWith('https://')) {
        html = '<div class="preview-container"><iframe src="'+url+'" style="width:100%;height:100%;border:none"></iframe></div>';
    } else {
        html = '<div class="preview-container"><div style="text-align:center;padding:60px;color:#94a3b8"><i class="fa fa-info-circle" style="font-size:64px;margin-bottom:20px;color:var(--tl-primary)"></i><p style="font-size:16px;color:var(--tl-text-main);font-weight:600">Loại file này không hỗ trợ xem trực tuyến</p><a href="'+url+'" target="_blank" class="btn btn-primary" style="margin-top:20px;border-radius:12px;padding:10px 24px;background:var(--tl-gradient);border:none;color:#fff;">Tải xuống để xem</a></div></div>';
    }

    body.innerHTML = html;
    modal.classList.add('show');
}

function previewFlashcards(row) {
    let payload = {};
    try { payload = JSON.parse(row.dataset.flashcards || '{}'); } catch (error) {}
    const cards = Array.isArray(payload.cards) ? payload.cards.filter(function(card) { return card.front && card.back; }) : [];
    const modal = document.getElementById('previewModal');
    const body = document.getElementById('previewBody');
    modal.classList.remove('is-vocabulary');
    modal.classList.add('is-flashcard');
    document.getElementById('previewTitle').textContent = row.dataset.title || 'Flashcard';
    body.replaceChildren();
    const study = document.createElement('div');
    study.className = 'tl-card-study';
    if (!cards.length) {
        study.classList.add('tl-card-empty');
        study.textContent = 'Học liệu này đang ở dạng nội dung cũ. Bấm Chỉnh sửa để tạo các thẻ mặt trước / mặt sau.';
    } else {
        study.innerHTML = '<div class="tl-study-topline"><span class="tl-study-kicker"><i class="fa fa-clone" aria-hidden="true"></i> Bộ thẻ ôn tập</span><span class="tl-card-progress"></span></div><div class="tl-study-progress-track" aria-hidden="true"><span class="tl-study-progress-fill"></span></div><div class="tl-study-stage"><button type="button" class="tl-study-card" aria-label="Lật thẻ"><span class="tl-study-side"></span><span class="tl-study-text"></span><span class="tl-study-hint"><i class="fa fa-refresh" aria-hidden="true"></i> Bấm vào thẻ để lật</span></button></div><div class="tl-study-controls"><button type="button" class="tl-card-prev"><i class="fa fa-arrow-left" aria-hidden="true"></i> Thẻ trước</button><button type="button" class="tl-card-flip"><i class="fa fa-refresh" aria-hidden="true"></i> Lật thẻ</button><button type="button" class="tl-card-next">Thẻ sau <i class="fa fa-arrow-right" aria-hidden="true"></i></button></div>';
        let index = 0;
        let flipped = false;
        const cardButton = study.querySelector('.tl-study-card');
        const render = function() {
            study.querySelector('.tl-card-progress').textContent = 'Thẻ ' + (index + 1) + ' / ' + cards.length;
            study.querySelector('.tl-study-progress-fill').style.width = ((index + 1) / cards.length * 100) + '%';
            study.querySelector('.tl-study-side').textContent = flipped ? 'Mặt sau' : 'Mặt trước';
            study.querySelector('.tl-study-text').textContent = flipped ? cards[index].back : cards[index].front;
            cardButton.classList.toggle('is-back', flipped);
            study.querySelector('.tl-card-prev').disabled = index === 0;
            study.querySelector('.tl-card-next').disabled = index === cards.length - 1;
        };
        cardButton.addEventListener('click', function() { flipped = !flipped; render(); });
        study.querySelector('.tl-card-flip').addEventListener('click', function() { flipped = !flipped; render(); });
        study.querySelector('.tl-card-prev').addEventListener('click', function() { index--; flipped = false; render(); });
        study.querySelector('.tl-card-next').addEventListener('click', function() { index++; flipped = false; render(); });
        render();
    }
    body.appendChild(study);
    document.body.style.overflow = 'hidden';
    modal.classList.add('show');
}

function previewVocabulary(row) {
    let payload = {};
    try { payload = JSON.parse(row.dataset.vocabulary || '{}'); } catch (error) {}
    const words = Array.isArray(payload.words) ? payload.words : [];
    const modal = document.getElementById('previewModal');
    const body = document.getElementById('previewBody');
    modal.classList.remove('is-flashcard');
    modal.classList.add('is-vocabulary');
    document.getElementById('previewTitle').textContent = row.dataset.title || 'Từ vựng';
    body.innerHTML = '<div class="tl-vocabulary-scroll"><table class="tl-vocabulary-table"><thead><tr><th>#</th><th>Từ vựng</th><th>Cách đọc</th><th>Nghĩa</th><th>Ví dụ</th><th>Dịch ví dụ</th></tr></thead><tbody></tbody></table></div>';
    if (!words.length) {
        body.replaceChildren();
        if (typeof payload.content === 'string' && payload.content.trim()) {
            const content = document.createElement('div');
            content.style.cssText = 'padding:24px;white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.7';
            content.textContent = payload.content;
            body.appendChild(content);
        }
        const url = row.dataset.fileUrl || '';
        const extension = row.dataset.fileExt || url.split('?')[0].split('.').pop().toLowerCase();
        if (!body.childElementCount && extension === 'pdf') {
            const previewUrl = '/admincp/center/tai-lieu/' + encodeURIComponent(row.dataset.materialId) + '/preview-pdf';
            window.CenterVocabularyEditor.preview(body, payload, url, previewUrl);
        } else if (!body.childElementCount && ['jpg', 'jpeg', 'png', 'gif', 'webp', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt'].includes(extension)) {
            previewFile(url, extension, row.dataset.title || 'Từ vựng');
            return;
        }
        if (!body.childElementCount && url) {
            try {
                const target = new URL(url, window.location.origin);
                if (['http:', 'https:'].includes(target.protocol)) {
                    const link = document.createElement('a');
                    link.href = target.href;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.textContent = 'Mở danh sách từ vựng trên Drive';
                    body.appendChild(link);
                }
            } catch (error) {}
        }
        if (!body.childElementCount) body.textContent = 'Danh sách này chưa có từ vựng.';
    } else {
        const tbody = body.querySelector('tbody');
        words.forEach(function(word, index) {
            const rowElement = document.createElement('tr');
            [index + 1, word.term, word.reading, word.meaning, word.example, word.translation].forEach(function(value) {
                const cell = document.createElement('td');
                cell.textContent = value || '';
                rowElement.appendChild(cell);
            });
            tbody.appendChild(rowElement);
        });
    }
    document.body.style.overflow = 'hidden';
    modal.classList.add('show');
}

function previewDialogue(row) {
    const modal = document.getElementById('previewModal');
    const body = document.getElementById('previewBody');
    modal.classList.remove('is-flashcard', 'is-vocabulary');
    document.getElementById('previewTitle').textContent = row.dataset.title || 'Mẫu hội thoại';
    window.CenterDialogueViewer.render(body, row.dataset.dialogue || '', row.dataset.fileUrl || '', row.dataset.title || 'Mẫu hội thoại');
    document.body.style.overflow = 'hidden';
    modal.classList.add('show');
}

function closePreview() {
    const modal = document.getElementById('previewModal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
    setTimeout(function() { document.getElementById('previewBody').innerHTML = ''; }, 300);
}

document.getElementById('previewModal').addEventListener('click', function(e) {
    if (e.target === this) closePreview();
});
</script>
@endsection

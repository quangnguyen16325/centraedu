@extends(($portalContext ?? '') === 'gv' ? 'trungtam.center_gv_master' : (($portalContext ?? '') === 'sv' ? 'trungtam.center_sv_master' : (session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')))
@section('title', 'Phòng học: ' . ($classInfo->ten_lop ?? 'Trực tuyến'))
@section('content')
<style>
*{box-sizing:border-box}

.left_col, .col-md-3.left_col, .nav-sm .left_col, .nav-md .left_col, .ctr-sidebar, footer {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
}

html, body {
    overflow-x: hidden !important;
    width: 100% !important;
    height: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}

@if($isRecordingMode ?? false)
/* Recording Mode Styles: Hide UI for the bot */
.top-bar, .controls-bar, .notice-overlay, .leave-btn, .chat-toggle-btn {
    display: none !important;
}
.main-layout {
    height: 100vh !important;
    padding-bottom: 0 !important;
}
@endif

body.nav-md,
body.nav-sm,
.container.body,
.main_container,
.right_col,
.top_nav,
.content-wrapper,
.page-content {
    margin-left: 0 !important;
    margin-right: 0 !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    padding-top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    background: #0f172a !important;
    position: relative !important;
    border: none !important;
}

.top_nav {
    border: none !important;
    float: none !important;
}

.cr-wrap {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #0f172a !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 100000;
}

.cr-top{background:linear-gradient(135deg,#1e1b4b,#312e81);padding:10px 20px;display:flex;justify-content:space-between;align-items:center;color:#fff;flex-shrink:0;border-bottom:1px solid rgba(255,255,255,.1)}
.cr-top-left{display:flex;align-items:center;gap:12px}
.cr-top-left h4{margin:0;font-size:15px;font-weight:700;color:#fff!important}
.cr-top-meta{font-size:11px;color:#fff!important;opacity:.82}
.cr-top-right{display:flex;align-items:center;gap:8px}
.cr-rec-badge{background:#ef4444;color:#fff;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;display:none;align-items:center;gap:4px;animation:recPulse 1.5s infinite}
.cr-rec-badge.active{display:inline-flex}
@keyframes recPulse{0%,100%{opacity:1}50%{opacity:.5}}
.cr-top-right>*{flex:0 0 auto;margin:0!important;box-sizing:border-box}
.cr-participant-count{height:34px;min-width:48px;align-self:center;background:rgba(255,255,255,.12);color:#fff!important;padding:0 11px;border:1px solid rgba(255,255,255,.18);border-radius:8px;font-size:12px;font-weight:700;line-height:1;display:inline-flex;align-items:center;justify-content:center;gap:6px}
.cr-participant-count i{width:14px;color:#fff!important;line-height:1;text-align:center}
.cr-participant-count span{color:#fff!important}
.cr-btn-settings{background:none;border:1px solid rgba(255,255,255,.2);color:#fff!important;padding:5px 10px;border-radius:8px;cursor:pointer;font-size:12px;transition:all .15s}
.cr-btn-settings i,.cr-btn-settings span{color:inherit!important}
.cr-btn-settings:hover{background:rgba(255,255,255,.13);border-color:rgba(255,255,255,.34)}
.cr-top-action{height:34px;appearance:none;background:rgba(255,255,255,.06);padding:0 12px;font-family:inherit;font-weight:600;line-height:1;display:inline-flex;align-items:center;justify-content:center;gap:7px;white-space:nowrap;vertical-align:middle;transition:background-color .15s,border-color .15s,box-shadow .15s}
.cr-top-action.is-active{background:#4f46e5;border-color:#818cf8;box-shadow:inset 0 0 0 1px rgba(255,255,255,.12)}
.cr-btn-settings .cr-raised-hand-count{height:20px;min-width:28px;padding:0 6px;border-radius:999px;background:rgba(250,204,21,.16);border:1px solid rgba(250,204,21,.38);color:#fde68a!important;font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:3px}

.cr-main{display:flex;flex:1;min-height:0;position:relative}
.cr-stage{flex:1;display:flex;flex-direction:column;position:relative;background:#0f172a;min-height:0}

.cr-video-area{flex:1;display:flex;gap:8px;padding:8px;position:relative;min-height:0}
.cr-main-video{flex:3;background:#1e293b;border-radius:12px;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;min-height:0}
.cr-main-video video,.cr-main-video canvas{width:100%;height:100%;object-fit:cover;border-radius:12px}
.cr-main-video-label{position:absolute;bottom:10px;left:10px;background:rgba(0,0,0,.6);color:#fff;padding:4px 10px;border-radius:6px;font-size:11px;backdrop-filter:blur(4px)}
.cr-main-placeholder{color:#475569;display:flex;flex-direction:column;align-items:center;gap:10px;font-size:14px}
.cr-main-placeholder i{font-size:36px;opacity:.3}

.cr-side{width:240px;display:flex;flex-direction:column;gap:6px;padding:8px;overflow-y:auto;flex-shrink:0;background:#1e293b20}
.cr-cam-tile{width:100%;aspect-ratio:4/3;background:#1e293b;border-radius:10px;position:relative;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:border-color .2s}
.cr-cam-tile:hover{border-color:#6366f1}
.cr-cam-tile.speaking{border-color:#22c55e;box-shadow:0 0 12px rgba(34,197,94,.4)}
.cr-cam-tile video{width:100%;height:100%;object-fit:cover;border-radius:8px}
.cr-cam-tile .cam-name{position:absolute;bottom:4px;left:4px;background:rgba(0,0,0,.6);color:#fff;padding:2px 8px;border-radius:4px;font-size:10px;max-width:90%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cr-cam-tile .cam-muted{position:absolute;top:4px;right:4px;background:rgba(239,68,68,.8);color:#fff;width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px}
.cr-cam-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:24px;color:#475569}
.cr-local-preview{border:2px solid #6366f1}

.cr-chat{width:0;overflow:hidden;background:#1e293b;border-left:1px solid rgba(255,255,255,.1);display:flex;flex-direction:column;transition:width .3s ease}
.cr-chat.open{width:300px}
.cr-chat-head{padding:12px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(255,255,255,.1);color:#fff;flex-shrink:0}
.cr-chat-head h5{margin:0;font-size:13px;font-weight:700}
.cr-chat-close{background:none;border:none;color:#94a3b8;font-size:16px;cursor:pointer}
.cr-chat-messages{flex:1;overflow-y:auto;padding:8px 12px;display:flex;flex-direction:column;gap:6px}
.cr-chat-msg{animation:chatFadeIn .2s ease}
@keyframes chatFadeIn{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:translateY(0)}}
.cr-chat-msg .msg-name{color:#818cf8;font-size:10px;font-weight:600;margin-bottom:1px}
.cr-chat-msg .msg-text{color:#e2e8f0;font-size:12px;line-height:1.4;background:rgba(255,255,255,.05);padding:6px 10px;border-radius:8px;word-break:break-word}
.cr-chat-msg.self .msg-text{background:rgba(99,102,241,.2)}
.cr-chat-input{display:flex;gap:6px;padding:8px 12px;border-top:1px solid rgba(255,255,255,.1);flex-shrink:0}
.cr-chat-input input{flex:1;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);color:#fff;padding:8px 12px;border-radius:8px;font-size:12px;outline:none}
.cr-chat-input input::placeholder{color:#64748b}
.cr-chat-input button{background:#6366f1;color:#fff;border:none;padding:8px 14px;border-radius:8px;cursor:pointer;font-size:12px;transition:background .15s}
.cr-chat-input button:hover{background:#4f46e5}

.cr-controls{background:linear-gradient(180deg,rgba(15,23,42,.8),#0f172a);padding:12px 20px;display:flex;justify-content:center;gap:8px;align-items:center;flex-shrink:0;border-top:1px solid rgba(255,255,255,.08)}
.cr-ctrl{width:48px;height:48px;border-radius:14px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;transition:all .2s;position:relative}
.cr-ctrl-on{background:rgba(255,255,255,.12);color:#fff}
.cr-ctrl-on:hover{background:rgba(255,255,255,.2)}
.cr-ctrl-off{background:rgba(239,68,68,.2);color:#ef4444}
.cr-ctrl-off:hover{background:rgba(239,68,68,.3)}
.cr-ctrl-special{background:rgba(99,102,241,.2);color:#818cf8}
.cr-ctrl-special:hover{background:rgba(99,102,241,.3)}
.cr-ctrl-record{background:rgba(239,68,68,.15);color:#ef4444}
.cr-ctrl-record.recording{background:#ef4444;color:#fff;animation:recPulse 1.5s infinite}
.cr-ctrl-danger{background:#ef4444;color:#fff}
.cr-ctrl-danger:hover{background:#dc2626}
.cr-ctrl-label{position:absolute;bottom:-16px;font-size:8px;color:#64748b;white-space:nowrap}
.cr-ctrl-divider{width:1px;height:32px;background:rgba(255,255,255,.1);margin:0 8px}
.cr-timer{color:#94a3b8;font-size:12px;font-family:monospace;padding:0 12px}

.cr-slide-overlay{display:none;position:absolute;top:0;left:0;right:0;bottom:0;width:100%;height:100%;background:#0f172a;z-index:20;padding:6px 12px 10px 12px;flex-direction:column;box-sizing:border-box;}
.cr-slide-overlay.show{display:flex}
.cr-slide-toolbar{display:flex;justify-content:space-between;align-items:center;padding:2px 0;color:#fff;flex-shrink:0}
.cr-slide-toolbar button{background:rgba(255,255,255,.12);border:none;color:#fff;padding:6px 14px;border-radius:8px;cursor:pointer;font-size:12px;transition:all .15s}
.cr-slide-toolbar button:hover{background:rgba(255,255,255,.2)}
.cr-slide-canvas{width:100%;height:calc(100% - 48px);display:flex;align-items:center;justify-content:center;padding:12px;box-sizing:border-box;overflow:hidden;}
.cr-slide-canvas canvas{max-width:100%;max-height:100%;width:100%;height:100%;border-radius:12px;object-fit:contain;}
.cr-slide-canvas canvas#slideCanvas{background:#fff;box-shadow:0 12px 40px rgba(0,0,0,0.4);}
.cr-slide-canvas canvas#drawingCanvas{background:transparent !important;box-shadow:none !important;}
.cr-slide-nav{display:flex;gap:10px;justify-content:center;padding:8px 0;flex-shrink:0}
.cr-slide-nav button{background:rgba(99,102,241,.3);border:none;color:#fff;padding:8px 20px;border-radius:8px;cursor:pointer;font-size:13px}
.cr-slide-nav button:hover{background:rgba(99,102,241,.5)}
.cr-slide-page{color:#94a3b8;font-size:12px;padding:8px 12px}

.cr-cursor{position:absolute;pointer-events:none;z-index:100;transition:left .08s linear,top .08s linear}
.cr-cursor-dot{width:10px;height:10px;border-radius:50%;background:#818cf8;border:2px solid #fff;box-shadow:0 0 8px rgba(129,140,248,.5)}
.cr-cursor-name{position:absolute;top:12px;left:6px;background:rgba(99,102,241,.9);color:#fff;padding:1px 6px;border-radius:4px;font-size:9px;white-space:nowrap}

.cr-not-configured{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:calc(100vh - 120px);color:#94a3b8;text-align:center;padding:40px}
.cr-not-configured i{font-size:64px;color:#475569;margin-bottom:16px}
.cr-not-configured h3{color:#e2e8f0;font-size:20px;margin:0 0 8px}
.cr-not-configured p{font-size:13px;max-width:360px;line-height:1.6}
.cr-not-configured a{display:inline-block;margin-top:16px;background:#6366f1;color:#fff;padding:10px 24px;border-radius:10px;text-decoration:none;font-weight:600;transition:background .15s}
.cr-not-configured a:hover{background:#4f46e5;color:#fff;text-decoration:none}

.cr-hand-indicator {
    position: absolute;
    top: 4px;
    left: 4px;
    font-size: 16px;
    animation: handWave 0.6s ease infinite alternate;
    z-index: 10;
}
@keyframes handWave {
    from { transform: rotate(-15deg) }
    to { transform: rotate(15deg) }
}

@media(max-width:768px){
    .cr-top{padding:8px 10px;gap:10px}
    .cr-top-left{min-width:0}
    .cr-top-left>div{min-width:0}
    .cr-top-left h4,.cr-top-meta{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .cr-top-right{gap:6px}
    .cr-top-action{width:34px;padding:0}
    .cr-top-action .cr-top-action-label{display:none}
    .cr-participant-count{min-width:42px;padding:0 8px}
    .cr-side{width:100%;flex-direction:row;height:80px;overflow-x:auto}
    .cr-cam-tile{width:100px;aspect-ratio:4/3;flex-shrink:0}
    .cr-chat.open{width:100%;position:absolute;top:0;left:0;right:0;bottom:60px;z-index:40}
    .cr-main{flex-direction:column}
    .cr-video-area{flex-direction:column}
    .cr-main-video{min-height:200px}
    .cr-participant-panel{width:100%;min-width:0;position:absolute;inset:0 0 60px 0;z-index:40}
}
.lrn-watermark {
    position: absolute;
    z-index: 2147483647;
    color: rgba(255, 255, 255, 0.4);
    background: rgba(0,0,0,0.3);
    border-radius: 4px;
    font-size: 14px;
    font-weight: 700;
    pointer-events: none;
    white-space: nowrap;
    padding: 4px 10px;
    transition: all 1s ease-in-out;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.1);
}
.cr-slide-toolbar button.active-tool {
    background: #6366f1 !important;
    border-color: #818cf8 !important;
    box-shadow: 0 0 8px rgba(99,102,241,0.4);
}
.active-tab {
    background: #6366f1 !important;
    border-color: #818cf8 !important;
}
[contenteditable=true]:empty:before{
  content: attr(placeholder);
  pointer-events: none;
  display: block;
  color: #64748b;
}

/* Premium Whiteboard Floating Toolbar */
.cr-wb-toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0 !important;
    background: rgba(15, 23, 42, 0.75) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    padding: 6px 12px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.1) !important;
    pointer-events: auto;
    z-index: 50;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.cr-wb-tool-group, .cr-wb-color-group, .cr-wb-action-group {
    display: flex;
    align-items: center;
    gap: 8px;
    min-height: 32px;
}

.cr-wb-divider {
    width: 1px;
    height: 22px;
    background: rgba(255, 255, 255, 0.15);
}

/* Whiteboard Buttons styling */
.cr-wb-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.05);
    color: #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.cr-wb-toolbar .cr-wb-btn {
    min-width: 32px;
    min-height: 32px;
    max-width: 32px;
    max-height: 32px;
    margin: 0;
    padding: 0;
    line-height: 1;
    align-self: center;
}

.cr-wb-btn:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    transform: translateY(-1px);
}

.cr-wb-btn.active {
    background: linear-gradient(135deg, #6366f1, #4f46e5) !important;
    border-color: #818cf8 !important;
    color: #fff !important;
    box-shadow: 0 0 12px rgba(99, 102, 241, 0.5) !important;
    transform: translateY(0);
}

/* Colored Dot styling */
.cr-wb-color-dot {
    width: 18px;
    height: 18px;
    min-width: 18px;
    min-height: 18px;
    margin: 0;
    padding: 0;
    border-radius: 50%;
    border: 2px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 0 4px rgba(0,0,0,0.3);
}

.cr-wb-color-dot:hover {
    transform: scale(1.2);
}

.cr-wb-color-dot.active {
    border-color: #fff !important;
    box-shadow: 0 0 10px rgba(255,255,255,0.6) !important;
    transform: scale(1.15);
}

.cr-wb-split-control{position:relative;display:inline-flex;align-items:stretch;align-self:center;gap:0!important;width:54px;height:32px;min-width:54px;min-height:32px;margin:0;border:1px solid rgba(255,255,255,.07);border-radius:8px;background:rgba(255,255,255,.05);overflow:visible;transition:background-color .15s,border-color .15s,box-shadow .15s}
.cr-wb-toolbar .cr-wb-split-control>button{box-sizing:border-box;margin:0!important;padding:0!important;border:0!important;box-shadow:none!important;flex:0 0 auto}
.cr-wb-split-control .cr-wb-btn{width:32px;min-width:32px;max-width:32px;height:30px;min-height:30px;max-height:30px;border-radius:7px 0 0 7px;background:transparent}
.cr-wb-split-control .cr-wb-btn.active{background:transparent!important;transform:none}
.cr-wb-split-control.is-active{background:linear-gradient(135deg,#6366f1,#4f46e5);border-color:#818cf8;box-shadow:0 0 12px rgba(99,102,241,.42)}
.cr-wb-split-control.is-open{border-color:#a5b4fc}
.cr-wb-toolbar .cr-wb-width-toggle{width:20px;min-width:20px;max-width:20px;height:30px;min-height:30px;max-height:30px;padding:0!important;border-left:1px solid rgba(255,255,255,.16)!important;border-radius:0 7px 7px 0;background:transparent;color:#e2e8f0;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;font-size:9px;line-height:1}
.cr-wb-width-toggle:hover,.cr-wb-width-toggle.active{background:rgba(255,255,255,.16);color:#fff}
.cr-wb-width-popover{position:absolute;top:39px;left:0;width:176px;padding:10px 12px;border:1px solid rgba(255,255,255,.14);border-radius:8px;background:#172033;box-shadow:0 12px 28px rgba(0,0,0,.45);z-index:80}
.cr-wb-width-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;color:#e2e8f0;font-size:11px;font-weight:600}
.cr-wb-width-value{color:#a5b4fc;font-variant-numeric:tabular-nums}
.cr-wb-width-slider{width:100%;height:4px;margin:4px 0 8px;accent-color:#6366f1;cursor:pointer}
.cr-wb-width-preview{height:16px;display:flex;align-items:center;justify-content:center}
.cr-wb-width-preview span{width:100%;max-height:10px;border-radius:999px;background:#fff;display:block}
.cr-wb-text-popover{position:absolute;top:39px;left:0;width:210px;padding:10px 12px;border:1px solid rgba(255,255,255,.14);border-radius:8px;background:#172033;box-shadow:0 12px 28px rgba(0,0,0,.45);z-index:80}
.cr-wb-text-label{display:block;margin:0 0 6px;color:#cbd5e1;font-size:11px;font-weight:600}
.cr-wb-text-font{width:100%;height:32px;margin:0 0 12px;padding:0 8px;border:1px solid rgba(255,255,255,.14);border-radius:6px;background:#0f172a;color:#f8fafc;font-size:12px;outline:none}
.cr-wb-text-font:focus{border-color:#818cf8}

/* Red Delete/Clear button styling */
.cr-wb-clear-btn {
    height: 32px;
    min-height: 32px;
    margin: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: rgba(239, 68, 68, 0.15);
    border: 1px solid rgba(239, 68, 68, 0.25);
    color: #f87171;
    padding: 0 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.cr-wb-clear-btn:hover {
    background: rgba(239, 68, 68, 0.3);
    border-color: rgba(239, 68, 68, 0.4);
    color: #fff;
    transform: translateY(-1px);
}

.cr-wb-clear-btn:active {
    transform: translateY(0);
}

.cr-wb-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
}

/* Premium Navigation Buttons */
.cr-nav-btn {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.05) !important;
    color: #cbd5e1 !important;
    padding: 6px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 11px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cr-nav-btn:hover {
    background: rgba(255, 255, 255, 0.18) !important;
    color: #fff !important;
    transform: translateY(-1px);
}

.cr-nav-btn:active {
    transform: translateY(0);
}

/* Premium Close Presentation Button */
.cr-close-btn {
    background: rgba(239, 68, 68, 0.15) !important;
    border: 1px solid rgba(239, 68, 68, 0.3) !important;
    color: #fca5a5 !important;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.cr-close-btn:hover {
    background: rgba(239, 68, 68, 0.3) !important;
    color: #fff !important;
    box-shadow: 0 0 10px rgba(239, 68, 68, 0.25);
    transform: translateY(-1px);
}

.cr-close-btn:active {
    transform: translateY(0);
}

.cr-student-pill {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    flex-shrink: 0 !important;
    gap: 8px !important;
    align-items: center !important;
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    padding: 4px 10px !important;
    border-radius: 12px !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
}

.cr-nav-pill {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    flex-shrink: 0 !important;
    gap: 8px !important;
    align-items: center !important;
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    padding: 4px 8px !important;
    border-radius: 12px !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
}

/* Floating controls overlay inside main video */
.cr-video-controls-overlay {
    position: absolute;
    bottom: 12px;
    right: 12px;
    z-index: 15;
    display: flex;
    gap: 8px;
    background: rgba(15, 23, 42, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 4px;
    border-radius: 10px;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    transition: all 0.2s ease;
}

.cr-v-control-btn {
    background: transparent;
    border: none;
    color: #e2e8f0;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all 0.15s ease;
}

.cr-v-control-btn:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    transform: scale(1.08);
}

.cr-v-control-btn:active {
    transform: scale(0.95);
}

/* Aspect ratio video fitting overrides */
.cr-main-video.fit-cover video {
    object-fit: cover !important;
}
.cr-main-video.fit-fill video {
    object-fit: fill !important;
}

.cr-workspace-notice {
    position: fixed;
    top: 72px;
    left: 50%;
    z-index: 10020;
    width: min(560px, calc(100vw - 32px));
    padding: 12px 16px;
    border: 1px solid transparent;
    border-radius: 8px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.32);
    color: #f8fafc;
    font-size: 13px;
    line-height: 1.45;
    transform: translateX(-50%);
}

.cr-workspace-notice.is-error {
    border-color: rgba(248, 113, 113, 0.6);
    background: #991b1b;
}

.cr-workspace-notice.is-info {
    border-color: rgba(96, 165, 250, 0.6);
    background: #1d4ed8;
}

.cr-participant-panel {
    width: 340px;
    min-width: 340px;
    border-left: 1px solid rgba(255, 255, 255, 0.1);
    background: #1e293b;
    color: #e2e8f0;
    overflow-y: auto;
}

.cr-participant-head-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.cr-participant-title {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #fff;
}

.cr-participant-title i {
    width: 14px;
    color: #60a5fa;
    text-align: center;
}

.cr-lower-hands {
    min-height: 26px;
    padding: 4px 8px;
    border: 1px solid rgba(250, 204, 21, 0.3);
    border-radius: 5px;
    background: rgba(234, 179, 8, 0.12);
    color: #fde68a;
    cursor: pointer;
    font-size: 10px;
}

.cr-lower-hands:disabled {
    cursor: not-allowed;
    opacity: 0.4;
}

.cr-participant-search {
    position: relative;
    margin: 8px;
}

.cr-participant-search i {
    position: absolute;
    top: 50%;
    left: 10px;
    color: #64748b;
    font-size: 11px;
    transform: translateY(-50%);
    pointer-events: none;
}

.cr-participant-search input {
    width: 100%;
    height: 34px;
    padding: 6px 30px;
    border: 1px solid rgba(148, 163, 184, 0.25);
    border-radius: 6px;
    outline: none;
    background: rgba(15, 23, 42, 0.7);
    color: #f8fafc;
    font-size: 11px;
}

.cr-participant-search input::placeholder {
    color: #64748b;
}

.cr-participant-search input:focus {
    border-color: #818cf8;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.18);
}

.cr-participant-search-clear {
    position: absolute;
    top: 50%;
    right: 5px;
    width: 24px;
    height: 24px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #94a3b8;
    cursor: pointer;
    transform: translateY(-50%);
}

.cr-participant-empty {
    margin: 16px 12px;
    color: #94a3b8;
    font-size: 11px;
    text-align: center;
}

.cr-participant-row {
    margin: 8px;
    padding: 10px;
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 6px;
    background: rgba(15, 23, 42, 0.55);
}

.cr-participant-row-head,
.cr-participant-status,
.cr-participant-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.cr-participant-row-head {
    justify-content: space-between;
    font-size: 12px;
    font-weight: 600;
}

.cr-participant-status {
    margin-top: 8px;
    color: #94a3b8;
    font-size: 11px;
}

.cr-participant-status .is-on {
    color: #4ade80;
}

.cr-participant-status .is-blocked {
    color: #f87171;
}

.cr-participant-permissions {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 7px;
}

.cr-participant-permission {
    padding: 2px 6px;
    border: 1px solid rgba(74, 222, 128, 0.28);
    border-radius: 4px;
    background: rgba(34, 197, 94, 0.1);
    color: #86efac;
    font-size: 9px;
    line-height: 1.4;
}

.cr-participant-actions {
    position: relative;
    flex-wrap: nowrap;
    margin-top: 8px;
}

.cr-participant-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 28px;
    padding: 4px 8px;
    border: 1px solid rgba(148, 163, 184, 0.25);
    border-radius: 5px;
    background: #334155;
    color: #f8fafc;
    cursor: pointer;
    font-size: 10px;
}

.cr-participant-action.icon-only {
    width: 30px;
    padding: 0;
    font-size: 12px;
}

.cr-participant-more {
    position: relative;
    margin-left: auto;
}

.cr-participant-menu {
    position: absolute;
    top: calc(100% + 6px);
    right: 0;
    z-index: 60;
    width: 180px;
    padding: 6px;
    border: 1px solid rgba(148, 163, 184, 0.28);
    border-radius: 6px;
    background: #0f172a;
    box-shadow: 0 12px 28px rgba(2, 6, 23, 0.45);
}

.cr-participant-menu button {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    min-height: 32px;
    padding: 6px 8px;
    border: 0;
    border-radius: 4px;
    background: transparent;
    color: #e2e8f0;
    cursor: pointer;
    font-size: 11px;
    text-align: left;
}

.cr-participant-menu button:hover,
.cr-participant-menu button:focus-visible {
    background: #1e293b;
    outline: none;
}

.cr-participant-menu button.danger {
    color: #fca5a5;
}

.cr-participant-menu button:disabled {
    cursor: not-allowed;
    opacity: 0.45;
}

.cr-participant-action:disabled,
.cr-ctrl:disabled {
    cursor: not-allowed;
    opacity: 0.45;
}
</style>

@if(!$token)
<div class="cr-not-configured">
    <i class="fa fa-video-camera"></i>
    <h3>Phòng học WebRTC chưa được cấu hình</h3>
    <p>Cần thiết lập LiveKit Cloud credentials trong file <code>.env</code> để sử dụng tính năng phòng học trực tuyến.</p>
    <p style="font-size:11px;color:#64748b;margin-top:8px">
        <code>LIVEKIT_HOST</code>, <code>LIVEKIT_API_KEY</code>, <code>LIVEKIT_API_SECRET</code>
    </p>
    <a href="{{ ($portalContext ?? '') === 'gv' ? '/gv/center' : (($portalContext ?? '') === 'sv' ? (config('app.is_center') ? '/hoc-vien/hoc-tap' : '/sv/center/hoc-tap') : '/admincp/center/online/lich') }}"><i class="fa fa-arrow-left"></i> Quay lại</a>
</div>
@else
<div class="cr-wrap" x-data="classroomApp()" x-init="init()">

    <div x-show="noticeMessage"
         x-transition
         class="cr-workspace-notice"
         :class="noticeType === 'error' ? 'is-error' : 'is-info'"
         x-text="noticeMessage"
         style="display:none">
    </div>

    {{-- Top Bar --}}
    <div class="cr-top">
        <div class="cr-top-left">
            <span style="font-size:20px">🎥</span>
            <div>
                <h4>{{ $classInfo->ten_lop ?? 'Phòng học' }} — Buổi {{ $session->id }}</h4>
                <div class="cr-top-meta">{{ $session->ngay_hoc ?? '' }} · {{ $session->gio_bat_dau ?? '' }} — {{ $session->gio_ket_thuc ?? '' }}</div>
            </div>
        </div>
        <div class="cr-top-right">
            <div class="cr-rec-badge" :class="{'active': isRecording}" id="recBadge">
                <span style="width:8px;height:8px;background:#fff;border-radius:50%;display:block"></span>
                REC <span x-show="isTeacher" x-text="recTime"></span>
            </div>
            <div class="cr-participant-count" title="Số người đang tham gia">
                <i class="fa fa-users" aria-hidden="true"></i>
                <span x-text="participants.length + 1"></span>
            </div>
            <button class="cr-btn-settings cr-top-action"
                    :class="{'is-active': participantsOpen}"
                    @click="participantsOpen = !participantsOpen; if(participantsOpen) { chatOpen = false; widgetsOpen = false; }"
                    title="Người tham gia">
                <i class="fa fa-users" aria-hidden="true"></i>
                <span class="cr-top-action-label">Người tham gia</span>
                <span class="cr-raised-hand-count"
                      x-show="raisedHandCount() > 0"
                      x-text="'✋ ' + raisedHandCount()"
                      title="Số người đang giơ tay"
                      style="display:none">
                </span>
            </button>
            <button class="cr-btn-settings cr-top-action"
                    :class="{'is-active': widgetsOpen}"
                    @click="widgetsOpen = !widgetsOpen; if(widgetsOpen) { chatOpen = false; participantsOpen = false; }"
                    title="Tiện ích lớp học">
                <i class="fa fa-th-large" aria-hidden="true"></i>
                <span class="cr-top-action-label">Tiện ích</span>
            </button>
            <button class="cr-btn-settings cr-top-action"
                    :class="{'is-active': chatOpen}"
                    @click="chatOpen = !chatOpen; if(chatOpen) { widgetsOpen = false; participantsOpen = false; }"
                    title="Trò chuyện">
                <i class="fa fa-comments" aria-hidden="true"></i>
                <span class="cr-top-action-label">Chat</span>
            </button>
        </div>
    </div>

    {{-- Main Area --}}
    <div class="cr-main">

        {{-- Stage --}}
        <div class="cr-stage">
            <div class="cr-video-area">
                {{-- Main Video (screen share, slide, or focused participant) --}}
                <div class="cr-main-video" id="mainVideo" :class="{'fit-contain': videoObjectFit === 'contain', 'fit-fill': videoObjectFit === 'fill'}">
                    <div class="cr-main-placeholder" x-show="!mainTrack && !slideOpen">
                        <i class="fa fa-desktop"></i>
                        <span>Chưa có chia sẻ màn hình</span>
                        <span style="font-size:11px;color:#475569">Nhấn 🖥️ để bắt đầu chia sẻ</span>
                    </div>
                    <div class="cr-main-video-label" x-show="mainTrackLabel" x-text="mainTrackLabel"></div>

                    {{-- Floating Video Zoom & Fullscreen Controls --}}
                    <div class="cr-video-controls-overlay" x-show="mainTrack">
                        <button @click="toggleTheaterMode()" class="cr-v-control-btn" :title="isTheaterMode ? 'Thu nhỏ giao diện' : 'Chế độ rạp hát (Rộng rãi)'">
                            <i class="fa" :class="isTheaterMode ? 'fa-compress' : 'fa-arrows-alt'"></i>
                        </button>
                        <button @click="toggleVideoObjectFit()" class="cr-v-control-btn" :title="'Chế độ hiển thị: ' + (videoObjectFit === 'contain' ? 'Tự động (Vừa khít)' : (videoObjectFit === 'cover' ? 'Tràn viền (Cắt cạnh)' : 'Kéo giãn (Đầy khung)'))">
                            <i class="fa" :class="videoObjectFit === 'contain' ? 'fa-television' : (videoObjectFit === 'cover' ? 'fa-crop' : 'fa-arrows')"></i>
                        </button>
                        <button @click="toggleNativeFullscreen()" class="cr-v-control-btn" :title="isNativeFullscreen ? 'Thoát toàn màn hình' : 'Toàn màn hình (Fullscreen)'">
                            <i class="fa" :class="isNativeFullscreen ? 'fa-compress' : 'fa-expand'"></i>
                        </button>
                    </div>

                    {{-- Embedded Slide Overlay --}}
                    <div class="cr-slide-overlay" :class="{'show': slideOpen}">
                        <div class="cr-slide-toolbar">
                            <div class="cr-student-pill">
                                <i class="fa fa-file-text-o" style="color:#818cf8"></i>
                                <span style="color:#e2e8f0;font-size:12px;font-weight:600;flex-shrink:0;" x-text="slideName || 'Slide'" :title="slideName"></span>
                            </div>

                            {{-- Whiteboard Annotation Toolbar --}}
                            <div class="cr-wb-toolbar" x-show="slideOpen && canAnnotate">
                                <!-- Tool Selector -->
                                <div class="cr-wb-tool-group">
                                    <div class="cr-wb-split-control"
                                         :class="{'is-active': drawingTool === 'pen', 'is-open': drawingWidthOpen}"
                                         @click.outside="drawingWidthOpen = false">
                                        <button @click="setDrawingTool('pen')" :class="{'active': drawingTool === 'pen'}" class="cr-wb-btn" title="Bút vẽ tự do">
                                            <i class="fa fa-paint-brush"></i>
                                        </button>
                                        <button @click="drawingWidthOpen = !drawingWidthOpen"
                                                :class="{'active': drawingWidthOpen}"
                                                class="cr-wb-width-toggle"
                                                title="Chọn độ dày nét"
                                                aria-label="Chọn độ dày nét"
                                                :aria-expanded="drawingWidthOpen">
                                            <i class="fa fa-caret-down"></i>
                                        </button>
                                        <div class="cr-wb-width-popover"
                                             x-show="drawingWidthOpen"
                                             x-transition
                                             style="display:none">
                                            <div class="cr-wb-width-head">
                                                <span>Độ dày nét</span>
                                                <span class="cr-wb-width-value" x-text="drawingWidth + ' px'"></span>
                                            </div>
                                            <input class="cr-wb-width-slider"
                                                   type="range"
                                                   min="1"
                                                   max="12"
                                                   step="1"
                                                   x-model.number="drawingWidth"
                                                   aria-label="Độ dày nét vẽ">
                                            <div class="cr-wb-width-preview">
                                                <span :style="'height:' + drawingWidth + 'px'"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <button @click="setDrawingTool('arrow')" :class="{'active': drawingTool === 'arrow'}" class="cr-wb-btn" title="Mũi tên chỉ dẫn">
                                        <i class="fa fa-long-arrow-right"></i>
                                    </button>
                                    <button @click="setDrawingTool('rect')" :class="{'active': drawingTool === 'rect'}" class="cr-wb-btn" title="Vẽ hình vuông">
                                        <i class="fa fa-square-o"></i>
                                    </button>
                                    <button @click="setDrawingTool('circle')" :class="{'active': drawingTool === 'circle'}" class="cr-wb-btn" title="Vẽ hình tròn">
                                        <i class="fa fa-circle-o"></i>
                                    </button>
                                    <div class="cr-wb-split-control"
                                         :class="{'is-active': drawingTool === 'text', 'is-open': textStyleOpen}"
                                         @click.outside="textStyleOpen = false">
                                        <button @click="setDrawingTool('text')" :class="{'active': drawingTool === 'text'}" class="cr-wb-btn" title="Chèn chữ viết">
                                            <i class="fa fa-font"></i>
                                        </button>
                                        <button @click="setDrawingTool('text'); textStyleOpen = !textStyleOpen"
                                                :class="{'active': textStyleOpen}"
                                                class="cr-wb-width-toggle"
                                                title="Chọn font và kích thước chữ"
                                                aria-label="Chọn font và kích thước chữ"
                                                :aria-expanded="textStyleOpen">
                                            <i class="fa fa-caret-down"></i>
                                        </button>
                                        <div class="cr-wb-text-popover"
                                             x-show="textStyleOpen"
                                             x-transition
                                             style="display:none">
                                            <label class="cr-wb-text-label" for="classroom-text-font">Font chữ</label>
                                            <select id="classroom-text-font"
                                                    class="cr-wb-text-font"
                                                    x-model="textFontFamily">
                                                <option value="Arial">Arial</option>
                                                <option value="Times New Roman">Times New Roman</option>
                                                <option value="Georgia">Georgia</option>
                                                <option value="Courier New">Courier New</option>
                                                <option value="Noto Sans JP">Noto Sans JP (Nhật)</option>
                                                <option value="Yu Mincho">Yu Mincho (Nhật)</option>
                                            </select>
                                            <div class="cr-wb-width-head">
                                                <span>Kích thước chữ</span>
                                                <span class="cr-wb-width-value" x-text="textFontSize + ' px'"></span>
                                            </div>
                                            <input class="cr-wb-width-slider"
                                                   type="range"
                                                   min="12"
                                                   max="48"
                                                   step="1"
                                                   x-model.number="textFontSize"
                                                   aria-label="Kích thước chữ">
                                        </div>
                                    </div>
                                    <button @click="setDrawingTool('eraser')" :class="{'active': drawingTool === 'eraser'}" class="cr-wb-btn" title="Cục tẩy nét">
                                        <i class="fa fa-eraser" style="color:#f43f5e"></i>
                                    </button>
                                </div>

                                <div class="cr-wb-divider"></div>

                                <!-- Direct Color Selection Dots -->
                                <div class="cr-wb-color-group">
                                    <button @click="drawingColor = '#ef4444'" :class="{'active': drawingColor === '#ef4444'}" class="cr-wb-color-dot" style="background: #ef4444;" title="Màu đỏ"></button>
                                    <button @click="drawingColor = '#3b82f6'" :class="{'active': drawingColor === '#3b82f6'}" class="cr-wb-color-dot" style="background: #3b82f6;" title="Màu xanh dương"></button>
                                    <button @click="drawingColor = '#22c55e'" :class="{'active': drawingColor === '#22c55e'}" class="cr-wb-color-dot" style="background: #22c55e;" title="Màu xanh lá"></button>
                                    <button @click="drawingColor = '#eab308'" :class="{'active': drawingColor === '#eab308'}" class="cr-wb-color-dot" style="background: #eab308;" title="Màu vàng"></button>
                                    <button @click="drawingColor = '#ffffff'" :class="{'active': drawingColor === '#ffffff'}" class="cr-wb-color-dot" style="background: #ffffff;" title="Màu trắng"></button>
                                </div>

                                <div class="cr-wb-divider"></div>

                                <!-- Action Buttons -->
                                <div class="cr-wb-action-group">
                                    <button x-show="isTeacher" @click="undoAnnotation()" :disabled="!canUndoAnnotation()" class="cr-wb-btn" title="Hoàn tác thao tác gần nhất trên toàn bảng" aria-label="Hoàn tác thao tác gần nhất trên toàn bảng">
                                        <i class="fa fa-undo"></i>
                                    </button>
                                    <button x-show="isTeacher" @click="clearLocalAndRemoteDrawing()" class="cr-wb-clear-btn" title="Xóa toàn bộ nét vẽ">
                                        <i class="fa fa-eraser"></i> <span>Xóa nét</span>
                                    </button>
                                </div>
                            </div>

                            <div class="cr-nav-pill">
                                <button x-show="slideIsPresenter" @click="prevSlide()" class="cr-nav-btn" title="Trang trước">
                                    <i class="fa fa-chevron-left"></i>
                                </button>
                                <span style="font-size:12px; font-weight:600; color:#e2e8f0; padding:0 8px; flex-shrink:0;" x-text="'Trang ' + currentPage + ' / ' + (totalPages || 1)"></span>
                                <button x-show="slideIsPresenter" @click="nextSlide()" class="cr-nav-btn" title="Trang sau">
                                    <i class="fa fa-chevron-right"></i>
                                </button>
                            </div>

                            <button @click="toggleNativeFullscreen()"
                                    :title="isNativeFullscreen ? 'Thoát toàn màn hình' : 'Xem slide toàn màn hình'"
                                    :aria-label="isNativeFullscreen ? 'Thoát toàn màn hình' : 'Xem slide toàn màn hình'">
                                <i class="fa" :class="isNativeFullscreen ? 'fa-compress' : 'fa-expand'"></i>
                            </button>

                            <button x-show="slideIsPresenter" @click="closeSlide()" class="cr-close-btn" title="Dừng trình chiếu">
                                <i class="fa fa-times-circle"></i> Kết thúc
                            </button>
                        </div>
                        <div class="cr-slide-canvas" style="position:relative; width:100%; height:calc(100% - 48px); overflow:hidden;">
                            <div x-show="slideLoading" style="position:absolute; inset:0; z-index:1100; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:10px; background:rgba(15,23,42,.92); color:#e2e8f0;">
                                <i class="fa fa-spinner fa-spin" style="font-size:24px;"></i>
                                <span x-text="slideLoadingMessage"></span>
                            </div>
                            <div id="slideWrapper" style="position:relative; display:inline-block; max-width:100%; max-height:100%;">
                                <canvas id="slideCanvas" width="960" height="540" style="display:block; max-width:100%; max-height:100%;"></canvas>
                                {{-- Whiteboard Drawing Canvas Overlay --}}
                                <canvas id="drawingCanvas" width="960" height="540" style="position:absolute; top:0; left:0; width:100%; height:100%; pointer-events:auto; touch-action:none;" @pointerdown="onDrawingMouseDown($event)" @pointermove="onDrawingMouseMove($event)" @pointerup="onDrawingMouseUp($event)" @pointercancel="onDrawingMouseUp($event)" @pointerleave="onDrawingMouseUp($event)"></canvas>
                            </div>
                            {{-- Remote cursors --}}
                            <template x-for="c in cursors" :key="c.identity">
                                <div class="cr-cursor" :style="'left:'+c.x+'%;top:'+c.y+'%'">
                                    <div class="cr-cursor-dot"></div>
                                    <div class="cr-cursor-name" x-text="c.name"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                    {{-- Watermark --}}
                    @if(isset($portalContext) && $portalContext === 'sv')
                    <div id="lrnWatermark" class="lrn-watermark">{{ session('masv') ?? 'V-Study' }}</div>
                    @endif
                </div>

                {{-- Side Cameras --}}
                <div class="cr-side" x-show="!isTheaterMode">
                    {{-- Local camera --}}
                    <div class="cr-cam-tile cr-local-preview" id="localVideo">
                        <div class="cr-cam-placeholder" x-show="!camEnabled">📷</div>
                        <span class="cam-name">{{ $userName }} (Bạn)</span>
                        <span class="cam-muted" x-show="!micEnabled" title="Tắt mic">🔇</span>
                        <div class="cr-hand-indicator" x-show="handRaised">✋</div>
                    </div>

                    {{-- Remote participants --}}
                    <template x-for="p in participants" :key="p.identity">
                        <div class="cr-cam-tile" :class="{'speaking': p.isSpeaking}" :id="'cam-' + p.identity" @click="focusParticipant(p)">
                            <div class="cr-cam-placeholder" x-show="!p.hasVideo">👤</div>
                            <span class="cam-name" x-text="p.name || p.identity"></span>
                            <span class="cam-muted" x-show="!p.hasAudio">🔇</span>
                            <div class="cr-hand-indicator" x-show="p.handRaised">✋</div>
                        </div>
                    </template>
                </div>
            </div>

        </div>

        <div class="cr-participant-panel" x-show="participantsOpen" style="display:none">
            <div class="cr-chat-head">
                <h5 class="cr-participant-title">
                    <i class="fa fa-users" aria-hidden="true"></i>
                    <span>Người tham gia (<span x-text="participants.length + 1"></span>)</span>
                </h5>
                <div class="cr-participant-head-actions">
                    <button class="cr-lower-hands"
                            x-show="canModerate"
                            @click="lowerAllHands()"
                            :disabled="!hasRaisedHands()">
                        Hạ tất cả tay
                    </button>
                    <button class="cr-chat-close" @click="participantsOpen = false; participantActionMenu = null">&times;</button>
                </div>
            </div>
            <div class="cr-participant-search">
                <i class="fa fa-search"></i>
                <input type="search"
                       x-model.debounce.200ms="participantSearch"
                       @keydown.escape="participantSearch = ''"
                       placeholder="Tìm theo tên hoặc mã học viên"
                       aria-label="Tìm kiếm người tham gia">
                <button type="button"
                        class="cr-participant-search-clear"
                        x-show="participantSearch"
                        @click="participantSearch = ''"
                        aria-label="Xóa nội dung tìm kiếm"
                        title="Xóa tìm kiếm">
                    &times;
                </button>
            </div>
            <div class="cr-participant-row">
                <div class="cr-participant-row-head">
                    <span x-text="userName + ' (Bạn)'"></span>
                    <span x-text="canModerate ? 'Quản lý' : 'Học viên'"></span>
                </div>
                <div class="cr-participant-status">
                    <span :class="micEnabled ? 'is-on' : ''">🎙 Mic</span>
                    <span :class="camEnabled ? 'is-on' : ''">📹 Cam</span>
                    <span x-show="isScreenSharing" class="is-on">🖥 Đang chia sẻ</span>
                    <span x-show="handRaised">✋ Giơ tay</span>
                </div>
            </div>
            <template x-for="p in sortedParticipants()" :key="'moderation-' + p.identity">
                <div class="cr-participant-row">
                    <div class="cr-participant-row-head">
                        <span x-text="p.name || p.identity"></span>
                        <span x-text="p.role === moderationConfig.roles.teacher || p.role === moderationConfig.roles.admin ? 'Quản lý' : 'Học viên'"></span>
                    </div>
                    <div class="cr-participant-status">
                        <span :class="p.hasAudio ? 'is-on' : ''">🎙 Mic</span>
                        <span :class="p.hasVideo ? 'is-on' : ''">📹 Cam</span>
                        <span x-show="p.isScreenSharing" class="is-on">🖥 Đang chia sẻ</span>
                        <span x-show="p.handRaised">✋ Giơ tay</span>
                        <span x-show="p.microphoneBlocked || p.cameraBlocked" class="is-blocked">Đang bị giới hạn</span>
                    </div>
                    <div class="cr-participant-permissions"
                         x-show="canModerate && p.role === moderationConfig.roles.student">
                        <span class="cr-participant-permission" x-show="!p.microphoneBlocked">Mic</span>
                        <span class="cr-participant-permission" x-show="!p.cameraBlocked">Camera</span>
                        <span class="cr-participant-permission" x-show="!p.screenShareBlocked">Chia sẻ</span>
                        <span class="cr-participant-permission" x-show="!p.annotationBlocked">Vẽ &amp; con trỏ</span>
                    </div>
                    <div class="cr-participant-actions" x-show="canModerate && p.role === moderationConfig.roles.student">
                        <button class="cr-participant-action icon-only"
                                @click="stopParticipantMedia(p, moderationConfig.media.microphone)"
                                :disabled="!p.hasAudio || isModerationPending(p.identity, moderationConfig.media.microphone)"
                                title="Tắt mic">
                            <i class="fa fa-microphone-slash"></i>
                        </button>
                        <button class="cr-participant-action icon-only"
                                @click="stopParticipantMedia(p, moderationConfig.media.camera)"
                                :disabled="!p.hasVideo || isModerationPending(p.identity, moderationConfig.media.camera)"
                                title="Tắt camera">
                            <i class="fa fa-video-camera"></i>
                        </button>
                        <button class="cr-participant-action icon-only"
                                x-show="p.isScreenSharing"
                                @click="stopParticipantMedia(p, moderationConfig.media.screen_share)"
                                :disabled="isModerationPending(p.identity, moderationConfig.media.screen_share)"
                                title="Dừng chia sẻ màn hình">
                            <i class="fa fa-desktop"></i>
                        </button>
                        <div class="cr-participant-more" @click.outside="if (participantActionMenu === p.identity) participantActionMenu = null">
                            <button class="cr-participant-action icon-only"
                                    @click.stop="participantActionMenu = participantActionMenu === p.identity ? null : p.identity"
                                    :aria-expanded="participantActionMenu === p.identity"
                                    aria-label="Mở thêm thao tác"
                                    title="Thêm thao tác">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <div class="cr-participant-menu"
                                 x-show="participantActionMenu === p.identity"
                                 x-transition
                                 style="display:none">
                                <button @click="participantActionMenu = null; toggleParticipantRestriction(p, moderationConfig.media.microphone)"
                                        :disabled="isModerationPending(p.identity, moderationConfig.media.microphone)">
                                    <i class="fa" :class="p.microphoneBlocked ? 'fa-unlock' : 'fa-ban'"></i>
                                    <span x-text="p.microphoneBlocked ? 'Cho phép bật mic' : 'Cấm bật mic'"></span>
                                </button>
                                <button @click="participantActionMenu = null; toggleParticipantRestriction(p, moderationConfig.media.camera)"
                                        :disabled="isModerationPending(p.identity, moderationConfig.media.camera)">
                                    <i class="fa" :class="p.cameraBlocked ? 'fa-unlock' : 'fa-ban'"></i>
                                    <span x-text="p.cameraBlocked ? 'Cho phép bật camera' : 'Cấm bật camera'"></span>
                                </button>
                                <button @click="participantActionMenu = null; toggleParticipantRestriction(p, moderationConfig.media.screen_share)"
                                        :disabled="isModerationPending(p.identity, moderationConfig.media.screen_share)">
                                    <i class="fa" :class="p.screenShareBlocked ? 'fa-unlock' : 'fa-ban'"></i>
                                    <span x-text="p.screenShareBlocked ? 'Mở quyền chia sẻ màn hình' : 'Cấm chia sẻ màn hình'"></span>
                                </button>
                                <button @click="participantActionMenu = null; toggleParticipantRestriction(p, moderationConfig.permissions.annotation)"
                                        :disabled="isModerationPending(p.identity, moderationConfig.permissions.annotation)">
                                    <i class="fa" :class="p.annotationBlocked ? 'fa-pencil' : 'fa-ban'"></i>
                                    <span x-text="p.annotationBlocked ? 'Mở quyền vẽ và con trỏ' : 'Tắt quyền vẽ và con trỏ'"></span>
                                </button>
                                <button class="danger"
                                        @click="participantActionMenu = null; kickParticipant(p)"
                                        :disabled="isModerationPending(p.identity, moderationConfig.actions.kick)">
                                    <i class="fa fa-sign-out"></i>
                                    <span>Mời khỏi phòng</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <div class="cr-participant-empty"
                 x-show="participantSearch && sortedParticipants().length === 0">
                Không tìm thấy học viên phù hợp.
            </div>
        </div>

        {{-- Chat --}}
        <div class="cr-chat" :class="{'open': chatOpen}">
            <div class="cr-chat-head">
                <h5>💬 Tin nhắn</h5>
                <button class="cr-chat-close" @click="chatOpen = false">&times;</button>
            </div>
            <div class="cr-chat-messages" id="chatMessages">
                <template x-for="(msg, i) in chatMessages" :key="i">
                    <div class="cr-chat-msg" :class="{'self': msg.self}">
                        <div class="msg-name" x-text="msg.name"></div>
                        <div class="msg-text" x-text="msg.text"></div>
                    </div>
                </template>
                <div x-show="chatMessages.length === 0" style="text-align:center;padding:20px;color:#475569;font-size:12px">
                    Chưa có tin nhắn nào
                </div>
            </div>
            <div class="cr-chat-input">
                <input type="text" placeholder="Nhập tin nhắn..." x-model="chatInput" @keyup.enter="sendChat()" maxlength="500">
                <button @click="sendChat()">Gửi</button>
            </div>
        </div>

        {{-- Widgets Panel (Notes & Materials Sidebar) --}}
        <div class="cr-chat" :class="{'open': widgetsOpen}" style="background:#1e293b; border-left:1px solid rgba(255,255,255,0.1); display:flex; flex-direction:column; transition:width .3s ease">
            <div class="cr-chat-head" style="padding:10px 12px; display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; gap:6px">
                    <button class="cr-btn-settings" :class="{'active-tab': activeTab === 'notes'}" @click="activeTab = 'notes'" style="padding:4px 8px; font-size:11px;">📝 Ghi chú</button>
                    <button class="cr-btn-settings" :class="{'active-tab': activeTab === 'materials'}" @click="activeTab = 'materials'" style="padding:4px 8px; font-size:11px;">📂 Tài liệu</button>
                </div>
                <button class="cr-chat-close" @click="widgetsOpen = false">&times;</button>
            </div>

            {{-- Tab: Notes --}}
            <div x-show="activeTab === 'notes'" style="flex:1; display:flex; flex-direction:column; padding:12px; gap:10px; overflow-y:auto;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:11px; color:#94a3b8">Ghi chú cá nhân</span>
                    <button @click="downloadNotes()" style="background:#6366f1; color:#fff; border:none; padding:4px 10px; border-radius:6px; font-size:10px; cursor:pointer;">💾 Tải về .txt</button>
                </div>
                <div style="display:flex; gap:4px; background:rgba(255,255,255,0.05); padding:4px; border-radius:6px">
                    <button @mousedown.prevent="formatNote('bold', 'personal')" style="background:none; border:none; color:#fff; cursor:pointer; padding:2px 8px; font-weight:bold; font-size:12px;" title="In đậm">B</button>
                    <button @mousedown.prevent="formatNote('italic', 'personal')" style="background:none; border:none; color:#fff; cursor:pointer; padding:2px 8px; font-style:italic; font-size:12px;" title="In nghiêng">I</button>
                    <button @mousedown.prevent="formatNote('insertUnorderedList', 'personal')" style="background:none; border:none; color:#fff; cursor:pointer; padding:2px 4px; font-size:11px;" title="Danh sách">• List</button>
                </div>
                <div id="personalNotesEditor" contenteditable="true" @input="scheduleNoteSave('personal')" style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.1); border-radius:8px; padding:12px; color:#e2e8f0; font-size:12px; outline:none; overflow-y:auto; min-height:140px;" placeholder="Bắt đầu ghi chép nội dung buổi học tại đây..."></div>
                <span style="font-size:11px; color:#94a3b8">Ghi chú chung của lớp</span>
                <div x-show="isTeacher" style="display:flex; gap:4px; background:rgba(255,255,255,0.05); padding:4px; border-radius:6px">
                    <button @mousedown.prevent="formatNote('bold', 'shared')" style="background:none; border:none; color:#fff; cursor:pointer; padding:2px 8px; font-weight:bold; font-size:12px;" title="In đậm">B</button>
                    <button @mousedown.prevent="formatNote('italic', 'shared')" style="background:none; border:none; color:#fff; cursor:pointer; padding:2px 8px; font-style:italic; font-size:12px;" title="In nghiêng">I</button>
                    <button @mousedown.prevent="formatNote('insertUnorderedList', 'shared')" style="background:none; border:none; color:#fff; cursor:pointer; padding:2px 4px; font-size:11px;" title="Danh sách">• List</button>
                </div>
                <div id="sharedNotesEditor" :contenteditable="isTeacher" @input="scheduleNoteSave('shared')" style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.1); border-radius:8px; padding:12px; color:#e2e8f0; font-size:12px; outline:none; overflow-y:auto; min-height:120px;" placeholder="Giảng viên chưa có ghi chú chung."></div>
            </div>

            {{-- Tab: Materials --}}
            <div x-show="activeTab === 'materials'" style="flex:1; display:flex; flex-direction:column; padding:12px; gap:12px; overflow-y:auto;">
                <span style="font-size:11px; color:#94a3b8">Tài liệu phụ trợ & Bài tập về nhà</span>
                @php
                    $workspaceSessionId = $session->id;
                    $workspaceCanManage = (bool)$isTeacher;
                    $workspaceBaseTemplate = ($portalContext ?? '') === 'gv'
                        ? '/gv/center/classroom/{sessionId}/workspace'
                        : (($portalContext ?? '') === 'sv'
                            ? (config('app.is_center') ? '/hoc-vien' : '/sv/center') . '/classroom/{sessionId}/workspace'
                            : '/admincp/center/classroom/{sessionId}/workspace');
                    $moderationBaseTemplate = ($portalContext ?? '') === 'gv'
                        ? '/gv/center/classroom/{sessionId}/moderation'
                        : (($portalContext ?? '') === 'sv'
                            ? (config('app.is_center') ? '/hoc-vien' : '/sv/center') . '/classroom/{sessionId}/moderation'
                            : '/admincp/center/classroom/{sessionId}/moderation');
                @endphp
                @include('trungtam.classroom.partials.material_manager')
            </div>
            </div>
        </div>

    {{-- Bottom Controls --}}
    <div class="cr-controls">
        <button class="cr-ctrl" :class="micEnabled ? 'cr-ctrl-on' : 'cr-ctrl-off'" @click="toggleMic()" :disabled="microphoneBlocked" :title="microphoneBlocked ? 'Giảng viên đã giới hạn micro' : 'Mic'">
            <i class="fa" :class="micEnabled ? 'fa-microphone' : 'fa-microphone-slash'"></i>
            <span class="cr-ctrl-label">Mic</span>
        </button>
        <button class="cr-ctrl" :class="camEnabled ? 'cr-ctrl-on' : 'cr-ctrl-off'" @click="toggleCam()" :disabled="cameraBlocked" :title="cameraBlocked ? 'Giảng viên đã giới hạn camera' : 'Camera'">
            <i class="fa" :class="camEnabled ? 'fa-video-camera' : 'fa-ban'"></i>
            <span class="cr-ctrl-label">Camera</span>
        </button>

        <div class="cr-ctrl-divider"></div>

        <button class="cr-ctrl cr-ctrl-special" @click="toggleScreenShare()" :class="{'cr-ctrl-off': isScreenSharing}" :disabled="screenShareBlocked || (!!screenShareOwner && screenShareOwner !== userIdentity)" :title="screenShareControlTitle()">
            <i class="fa fa-desktop"></i>
            <span class="cr-ctrl-label" x-text="isScreenSharing ? 'Dừng share' : 'Chia sẻ'"></span>
        </button>
        <button x-show="isTeacher" class="cr-ctrl cr-ctrl-special" @click="toggleSlide()" title="Bảng trắng">
            📖
            <span class="cr-ctrl-label">Bảng</span>
        </button>

        <div class="cr-ctrl-divider" x-show="isTeacher"></div>

        <button class="cr-ctrl cr-ctrl-record" :class="{'recording': isRecording}" @click="toggleRecording()" title="Ghi hình" x-show="isTeacher">
            <i class="fa" :class="isRecording ? 'fa-stop' : 'fa-circle'"></i>
            <span class="cr-ctrl-label" x-text="isRecording ? 'Dừng' : 'Ghi hình'"></span>
        </button>
        <span class="cr-timer" x-show="isRecording && isTeacher" x-text="recTime"></span>

        <div class="cr-ctrl-divider" x-show="isTeacher"></div>

        <button class="cr-ctrl cr-ctrl-on" @click="raiseHand()" title="Giơ tay">
            ✋
            <span class="cr-ctrl-label">Giơ tay</span>
        </button>

        <div class="cr-ctrl-divider"></div>

        <button class="cr-ctrl cr-ctrl-danger" @click="leaveRoom()" title="Rời phòng">
            <i class="fa fa-phone" style="transform:rotate(135deg)"></i>
            <span class="cr-ctrl-label">Rời phòng</span>
        </button>
    </div>



    <!-- Google Meet-style Start Recording confirmation modal -->
    <template x-teleport="body">
        <div x-show="showConfirmRecordModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="position: fixed; inset: 0; z-index: 999997; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); padding: 24px;">
            <div x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="scale-95 translate-y-4"
                 x-transition:enter-end="scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="scale-100 translate-y-0"
                 x-transition:leave-end="scale-95 translate-y-4"
                 style="background: rgba(30, 41, 59, 0.75); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; padding: 32px; width: 100%; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); backdrop-filter: blur(12px); text-align: left;">

                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                    <div style="font-size: 20px; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: rgba(234, 179, 8, 0.15); color: #eab308;">
                        🔴
                    </div>
                    <h3 style="color: #fff; font-size: 18px; font-weight: 700; margin: 0; font-family: system-ui, -apple-system, sans-serif;">Ghi lại cuộc họp?</h3>
                </div>

                <p style="color: #cbd5e1; font-size: 13.5px; line-height: 1.6; margin: 0 0 24px; font-family: system-ui, -apple-system, sans-serif;">
                    Hãy xác nhận mọi người đã sẵn sàng. Ghi cuộc họp khi không có sự đồng ý của tất cả những người tham gia có thể là hành vi bất hợp pháp và có thể bị kiện. Bạn nên xin phép tất cả những người tham gia để ghi cuộc họp này.
                </p>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button @click="showConfirmRecordModal = false" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); color: #cbd5e1; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; outline: none;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                        Hủy
                    </button>
                    <button @click="showConfirmRecordModal = false; startClientRecording();" style="background: linear-gradient(135deg, #eab308, #ca8a04); border: none; color: #0f172a; padding: 10px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(234, 179, 8, 0.3); outline: none;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(234, 179, 8, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(234, 179, 8, 0.3)'">
                        Bắt đầu
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Stop Recording confirmation modal -->
    <template x-teleport="body">
        <div x-show="showStopRecordModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="position: fixed; inset: 0; z-index: 999998; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); padding: 24px;">
            <div x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="scale-95 translate-y-4"
                 x-transition:enter-end="scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="scale-100 translate-y-0"
                 x-transition:leave-end="scale-95 translate-y-4"
                 style="background: rgba(30, 41, 59, 0.75); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; padding: 32px; width: 100%; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); backdrop-filter: blur(12px); text-align: left;">

                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                    <div style="font-size: 20px; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.15); color: #ef4444;">
                        ⏹️
                    </div>
                    <h3 style="color: #fff; font-size: 18px; font-weight: 700; margin: 0; font-family: system-ui, -apple-system, sans-serif;">Dừng ghi hình bài giảng?</h3>
                </div>

                <p style="color: #cbd5e1; font-size: 13.5px; line-height: 1.6; margin: 0 0 24px; font-family: system-ui, -apple-system, sans-serif;">
                    Bạn có chắc chắn muốn dừng ghi hình buổi học này? Bản ghi sẽ tự động được đóng gói, đồng bộ hóa lên máy chủ và lưu trữ an toàn trên Google Drive.
                </p>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button @click="showStopRecordModal = false" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); color: #cbd5e1; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; outline: none;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                        Hủy
                    </button>
                    <button @click="showStopRecordModal = false; stopClientRecording();" style="background: linear-gradient(135deg, #ef4444, #dc2626); border: none; color: #fff; padding: 10px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); outline: none;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(239, 68, 68, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.3)'">
                        Dừng ghi
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Google Meet-style End Call confirmation modal (Dark Glassmorphic UI synchronized) -->
    <template x-teleport="body">
        <div x-show="showEndCallModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click.self="showEndCallModal = false"
             style="position: fixed; inset: 0; z-index: 999999; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); padding: 24px;">
            <div x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="scale-95 translate-y-4"
                 x-transition:enter-end="scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="scale-100 translate-y-0"
                 x-transition:leave-end="scale-95 translate-y-4"
                 style="background: rgba(30, 41, 59, 0.75); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; padding: 32px; width: 100%; max-width: 540px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); backdrop-filter: blur(12px); text-align: left;">

                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: rgba(234, 67, 53, 0.15); color: #ea4335;">
                        <i class="fa fa-phone" style="transform: rotate(135deg); font-size: 18px;"></i>
                    </div>
                    <h3 x-text="isClientRecording ? 'Bạn chưa thể kết thúc cuộc gọi video này' : 'Kết thúc cuộc gọi hay chỉ rời khỏi cuộc gọi?'" style="color: #fff; font-size: 18px; font-weight: 700; margin: 0; font-family: system-ui, -apple-system, sans-serif;"></h3>
                </div>

                <p x-text="isClientRecording ? 'Cuộc gọi video này đang được ghi lại. Nếu bạn muốn kết thúc cuộc gọi này đối với mọi người, trước tiên hãy dừng ghi lại.' : 'Bạn có thể rời khỏi cuộc gọi này nếu không muốn kết thúc cuộc gọi này đối với tất cả mọi người'" style="color: #cbd5e1; font-size: 13.5px; line-height: 1.6; margin: 0 0 24px; font-family: system-ui, -apple-system, sans-serif;">
                </p>

                <div style="display: flex; flex-direction: column; gap: 16px; align-items: stretch; width: 100%;">
                    <div style="display: flex; justify-content: flex-end;">
                        <button @click="executeOnlyLeave()" :class="{ 'active-rec': isClientRecording }" class="cr-btn-leave-only">
                            Chỉ rời khỏi cuộc gọi
                        </button>
                    </div>
                    <button @click="executeEndCallForAll()" :disabled="isClientRecording" class="cr-btn-end-all">
                        Kết thúc cuộc gọi này đối với tất cả mọi người
                    </button>
                </div>
            </div>
        </div>
    </template>

    <style>
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .cr-btn-leave-only {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            color: #cbd5e1;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            outline: none;
        }
        .cr-btn-leave-only:hover {
            background: rgba(255,255,255,0.15);
        }
        .cr-btn-leave-only.active-rec {
            color: #3b82f6;
            border-color: rgba(59, 130, 246, 0.4);
            background: rgba(59, 130, 246, 0.1);
        }
        .cr-btn-leave-only.active-rec:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.6);
        }
        .cr-btn-end-all {
            background: #ea4335;
            border: none;
            color: #fff;
            padding: 14px 24px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(234, 67, 53, 0.3);
            outline: none;
            width: 100%;
            text-align: center;
        }
        .cr-btn-end-all:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(234, 67, 53, 0.4);
            background: #ec5246;
        }
        .cr-btn-end-all:disabled {
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.05);
            cursor: not-allowed;
            box-shadow: none;
            pointer-events: none;
            transform: none;
        }
    </style>
</div>

<script src="https://cdn.jsdelivr.net/npm/livekit-client/dist/livekit-client.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    window.pdfjsLib = window['pdfjs-dist/build/pdf'] || window.pdfjsLib;

    if (window.pdfjsLib) {
        window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

    window.classroomPptxReady = import('https://cdn.jsdelivr.net/npm/pptx-browser@4.1.5/+esm')
        .then(module => {
            window.PptxRenderer = module.PptxRenderer;
        });
</script>
<script src="/public/js/classroom-workspace.js?v={{ filemtime(public_path('js/classroom-workspace.js')) }}"></script>
<script src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js" defer></script>

<script>
const CLASSROOM_ANNOTATION_HISTORY_LIMIT = 20;
const CLASSROOM_ARROW_HEAD_MIN_LENGTH = 15;
const CLASSROOM_ARROW_HEAD_STROKE_RATIO = 3;
const CLASSROOM_TEXT_FONT_SIZE_MIN = 12;
const CLASSROOM_TEXT_FONT_SIZE_MAX = 48;
const CLASSROOM_TEXT_FONT_STACKS = {
    'Arial': 'Arial, sans-serif',
    'Times New Roman': '"Times New Roman", serif',
    'Georgia': 'Georgia, serif',
    'Courier New': '"Courier New", monospace',
    'Noto Sans JP': '"Noto Sans JP", "Yu Gothic", Meiryo, sans-serif',
    'Yu Mincho': '"Yu Mincho", "Hiragino Mincho ProN", "Noto Serif JP", serif'
};

function classroomApp() {
    let room = null;
    let annotationSaveChain = Promise.resolve();

    let pdfDoc = null;
    let recInterval = null;

    return {
        micEnabled: false,
        camEnabled: false,
        isScreenSharing: false,
        isRecording: @json($isRecordingBeforeJoin ?? false),
        chatOpen: false,
        widgetsOpen: false,
        participantsOpen: false,
        participantActionMenu: null,
        participantSearch: '',
        activeTab: 'notes',
        slideOpen: false,
        slideLoading: false,
        slideLoadingMessage: '',
        materialLoadSequence: 0,
        slideIsPresenter: false,
        drawingTool: 'pen',
        drawingColor: '#ef4444',
        drawingWidth: 4,
        drawingWidthOpen: false,
        textFontFamily: 'Arial',
        textFontSize: 16,
        textStyleOpen: false,
        isDrawing: false,
        drawStartX: 0,
        drawStartY: 0,
        drawingPaths: [],
        annotationHistory: {},
        annotationActionId: null,
        annotationActionSnapshot: null,
        annotationActionRecorded: false,
        annotationActionPublished: false,
        handRaised: false,
        handRaisedAt: null,
        participants: [],
        chatMessages: [],
        chatInput: '',
        cursors: [],
        mainTrack: null,
        mainTrackLabel: '',
        recTime: '00:00',
        recStartTime: @json($recordingStartedAt ?? null),
        recordedChunks: [],
        isRecordingBot: false,
        _togglingMic: false,
        isTheaterMode: false,
        isNativeFullscreen: false,
        videoObjectFit: 'cover',

        isClientRecording: false,
        showConfirmRecordModal: false,
        showStopRecordModal: false,
        showEndCallModal: false,
        clientRecStartTime: null,
        clientMediaRecorder: null,
        clientRecordedChunks: [],
        clientScreenStream: null,
        clientAudioCtx: null,
        clientAudioDest: null,
        isUploadingRecording: false,
        uploadProgress: 0,
        shouldRedirectAfterUpload: false,
        isLeaving: false,

        pdfUrl: null,
        currentPage: 1,
        totalPages: 0,
        slideName: '',
        workspace: null,
        whiteboardMaterialType: window.ClassroomWhiteboardMaterialType,
        workspaceLoaded: false,
        pendingWorkspaceEvents: [],
        activeMaterialId: null,
        presentationSequence: 0,
        sharedNoteRevision: 0,
        canAnnotate: @json((bool)($isTeacher ?? false)),
        noticeMessage: '',
        noticeType: 'info',
        noticeTimer: null,
        noteSaveTimers: {},
        annotationSaveTimer: null,
        annotationPendingState: null,
        annotationRevision: 0,
        annotationDeltaQueue: [],
        annotationDeltaActionId: null,
        annotationDeltaFrame: null,
        workspaceEventTypes: window.ClassroomWorkspaceEventTypes,
        moderationConfig: @json($moderationClientConfig ?? []),
        canModerate: @json((bool)($canModerate ?? false)),
        microphoneBlocked: @json((bool)($mediaAccess['state']['microphone_blocked'] ?? false)),
        cameraBlocked: @json((bool)($mediaAccess['state']['camera_blocked'] ?? false)),
        screenShareBlocked: @json((bool)($mediaAccess['state']['screen_share_blocked'] ?? false)),
        annotationBlocked: @json((bool)($mediaAccess['state']['annotation_blocked'] ?? true)),
        moderationStates: {},
        annotationPermissions: {},
        moderationPending: {},
        screenShareOwner: null,
        screenShareRevision: 0,
        screenShareLeaseToken: null,
        screenShareHeartbeatSeconds: 10,
        screenShareHeartbeatTimer: null,

        roomEnded: false,
        reconnecting: false,

        wsUrl: @json($wsUrl ?? ''),
        token: @json($token ?? ''),
        roomName: @json($config->room_name ?? ''),
        userIdentity: @json($userEmail ?? ''),
        userName: @json($userName ?? ''),
        isTeacher: @json($isTeacher ?? false),
        canManageRoom: @json($canManageRoom ?? false),
        isRecordingMode: @json($isRecordingMode ?? false),
        sessionId: @json($session->id ?? 0),
        lhpId: @json($session->center_lhp_id ?? 0),
        teacherPresenceJoined: false,
        teacherPresenceLeft: false,
        participantPresenceJoined: false,
        participantPresenceLeft: false,

        async init() {
            const workspacePromise = this.initWorkspace();
            const urlParams = new URLSearchParams(window.location.search);
            this.isRecordingBot = urlParams.get('recording') === '1';
            const moderationPromise = this.isRecordingBot
                ? Promise.resolve()
                : this.initModeration();

            window.addEventListener('resize', () => {
                if (this.slideOpen) {
                    this.resizeSlide();
                }
            });

            document.addEventListener('fullscreenchange', () => {
                this.isNativeFullscreen = !!document.fullscreenElement;

                if (this.slideOpen) {
                    this.$nextTick(() => this.resizeSlide());
                }
            });

            window.addEventListener('beforeunload', (e) => {
                if (this.isClientRecording) {
                    e.preventDefault();
                    e.returnValue = 'Buổi học đang được ghi hình. Nếu rời đi bây giờ, video ghi hình có thể không được lưu lại.';

                    return e.returnValue;
                }

                if (this.isUploadingRecording) {
                    e.preventDefault();
                    e.returnValue = 'Video ghi hình bài giảng đang được đồng bộ hóa. Nếu đóng trình duyệt bây giờ, video bài giảng sẽ bị mất.';

                    return e.returnValue;
                }

                this.sendPresenceBeacon('left');
            });

            window.addEventListener('pagehide', () => {
                this.sendPresenceBeacon('left');
            });

            this.initWatermark();
            document.addEventListener('workspace:open-material', event => {
                if (event.detail) {
                    this.openWorkspaceMaterial(event.detail, 1, this.isTeacher, this.isTeacher);
                }
            });
            document.addEventListener('workspace:updated', event => {
                if (event.detail && Number(event.detail.session_id) === Number(this.sessionId)) {
                    this.workspace = event.detail;
                    this.canAnnotate = !!event.detail.can_annotate;
                }
            });
            if (!this.wsUrl || !this.token) return;

            if (this.isRecording) {
                this.startRecTimer();
            }

            // Check HTTPS requirement
            if (location.protocol !== 'https:' && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                console.log('⚠️ Camera/Mic requires HTTPS. Some features may be restricted on HTTP.', 'warning');
            }

            try {
                const { Room, RoomEvent, Track, ConnectionState } = LivekitClient;

                room = new Room({
                    adaptiveStream: true,
                    dynacast: true,
                    videoCaptureDefaults: { resolution: { width: 640, height: 480, frameRate: 24 } },
                });

                room.on(RoomEvent.ParticipantConnected, p => this.onParticipantJoined(p));
                room.on(RoomEvent.ParticipantDisconnected, p => this.onParticipantLeft(p));
                room.on(RoomEvent.TrackSubscribed, (track, pub, p) => this.onTrackSubscribed(track, pub, p));
                room.on(RoomEvent.TrackUnsubscribed, (track, pub, p) => this.onTrackUnsubscribed(track, pub, p));

                if (RoomEvent.TrackPublished) {
                    room.on(RoomEvent.TrackPublished, (pub, p) => this.onRemotePublicationStateChanged(pub, p));
                }

                if (RoomEvent.TrackUnpublished) {
                    room.on(RoomEvent.TrackUnpublished, (pub, p) => this.onRemotePublicationStateChanged(pub, p));
                }

                if (RoomEvent.TrackMuted) {
                    room.on(RoomEvent.TrackMuted, (pub, p) => this.onRemotePublicationStateChanged(pub, p));
                }

                if (RoomEvent.TrackUnmuted) {
                    room.on(RoomEvent.TrackUnmuted, (pub, p) => this.onRemotePublicationStateChanged(pub, p));
                }

                if (RoomEvent.ParticipantMetadataChanged) {
                    room.on(RoomEvent.ParticipantMetadataChanged, (metadata, p) => this.updateParticipantMetadata(p));
                }
                room.on(RoomEvent.DataReceived, (payload, participant, kind, topic) => this.onDataReceived(payload, participant, kind, topic));
                room.on(RoomEvent.ActiveSpeakersChanged, speakers => this.onSpeakersChanged(speakers));
                // Connect (retry up to 3 times)
                let connected = false;
                for (let attempt = 1; attempt <= 3 && !connected; attempt++) {
                    try {
                        await room.connect(this.wsUrl, this.token);
                        connected = true;
                        await this.markParticipantJoined();
                    } catch (connErr) {
                        if (attempt < 3) await new Promise(r => setTimeout(r, 2000));
                    }
                }

                if (!connected) {
                    throw new Error('Không thể kết nối sau 3 lần thử');
                }

                await Promise.all([workspacePromise, moderationPromise]);




                // Check initial metadata (for late joiners) with a small delay to ensure consistency
                setTimeout(() => {
                    if (room && room.metadata) {
                        this.handleMetadataUpdate(room.metadata);
                    }
                }, 1000);

                room.on(RoomEvent.RoomMetadataChanged, (metadata) => {
                    this.handleMetadataUpdate(metadata);
                });

                room.on(RoomEvent.Disconnected, reason => this.onDisconnected(reason));

                room.on(RoomEvent.LocalTrackPublished, (pub) => {
                    if (pub.track && pub.track.kind === 'video' && pub.source === this.moderationConfig.media.camera) {
                        this.camEnabled = true;
                        this.attachLocalVideo();
                    }

                    if (pub.track && pub.track.kind === 'audio' && !this._togglingMic) {
                        this.micEnabled = true;
                    }
                });

                room.on(RoomEvent.LocalTrackUnpublished, (pub) => {
                    if (pub.kind === 'video' && pub.source === this.moderationConfig.media.camera) {
                        this.camEnabled = false;
                    }

                    if (pub.kind === 'audio' && !this._togglingMic) {
                        this.micEnabled = false;
                    }
                });

                room.on(RoomEvent.LocalTrackMuted, (track) => this.onLocalTrackSync(track));
                room.on(RoomEvent.LocalTrackUnmuted, (track) => this.onLocalTrackSync(track));
                room.on(RoomEvent.Reconnected, () => {
                    this.attachLocalVideo();
                    this.publishWorkspaceEvent(this.workspaceEventTypes.PRESENTATION_STATE_REQUEST, {}, true);

                    if (!this.isRecordingBot) {
                        this.initModeration();
                    }
                });

                this.camEnabled = false;
                this.micEnabled = false;

                room.remoteParticipants.forEach((p) => {
                    this.onParticipantJoined(p);
                    this.syncParticipantPublications(p, true);
                });

                if (this.isTeacher) {
                    setTimeout(() => this.broadcastFullState(), 2000);
                }

            } catch (err) {
                console.error('❌ Failed to connect:', err);
                console.log('❌ Connection failed: ' + err.message, 'error');
            }
        },

        workspaceBaseUrl() {
            const template = @json($workspaceBaseTemplate);

            return template.replace('{sessionId}', this.sessionId);
        },

        moderationBaseUrl() {
            const template = @json($moderationBaseTemplate);

            return template.replace('{sessionId}', this.sessionId);
        },

        async moderationRequest(path, options = {}) {
            const headers = {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            };
            const response = await fetch(this.moderationBaseUrl() + path, {
                credentials: 'same-origin',
                ...options,
                headers: {...headers, ...(options.headers || {})}
            });
            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(data.message || data.error || 'Không thể cập nhật quyền phòng học.');
            }

            return data;
        },

        async initModeration() {
            try {
                const state = await this.moderationRequest('/');
                this.canModerate = !!state.can_moderate;
                this.moderationStates = state.participants || {};
                this.annotationPermissions = state.annotation_permissions || {};
                this.screenShareOwner = state.screen_share?.owner_identity || null;
                this.screenShareRevision = Number(state.screen_share?.revision || 0);
                this.screenShareHeartbeatSeconds = Number(state.screen_share_heartbeat_seconds || 10);
                this.applySelfModerationState(state.self || {});
                this.refreshParticipantModerationStates();
            } catch (error) {
                this.showNotice(error.message, 'error');
            }
        },

        applySelfModerationState(state) {
            this.microphoneBlocked = !!state.microphone_blocked;
            this.cameraBlocked = !!state.camera_blocked;
            this.screenShareBlocked = !!state.screen_share_blocked;
            this.annotationBlocked = !!state.annotation_blocked;
            this.canAnnotate = this.isTeacher || !this.annotationBlocked;

            if (!this.canAnnotate) {
                this.disableAnnotationInput();
            }
        },

        refreshParticipantModerationStates() {
            this.participants = this.participants.map(participant => {
                const state = this.moderationStates[participant.identity] || {};

                return {
                    ...participant,
                    microphoneBlocked: !!state.microphone_blocked,
                    cameraBlocked: !!state.camera_blocked,
                    screenShareBlocked: !!state.screen_share_blocked,
                    annotationBlocked: !!state.annotation_blocked
                };
            });
        },

        async workspaceRequest(path, options = {}) {
            const headers = {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            };
            const response = await fetch(this.workspaceBaseUrl() + path, {
                method: options.method || 'GET',
                headers,
                body: options.body ? JSON.stringify(options.body) : null,
                credentials: 'same-origin'
            });
            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(payload.message || 'Không thể tải workspace của buổi học.');
            }

            return payload;
        },

        async initWorkspace() {
            try {
                this.workspace = await this.workspaceRequest('');
                this.canAnnotate = !!this.workspace.can_annotate;
                this.presentationSequence = Number(this.workspace.presentation?.sequence || 0);
                this.sharedNoteRevision = Number(this.workspace.notes?.shared?.revision || 0);
                this.applyWorkspaceNotes();
                const materialId = this.workspace.presentation?.material_id
                    || this.workspace.primary_material_id;
                const material = this.workspace.materials.find(item => Number(item.id) === Number(materialId));

                if (material?.type === this.whiteboardMaterialType) {
                    await this.openWhiteboardMaterial(material, this.isTeacher, false);
                    this.applyAnnotation(this.workspace.annotation);
                } else if (material) {
                    await this.openWorkspaceMaterial(
                        material,
                        Number(this.workspace.presentation?.page || 1),
                        this.isTeacher,
                        false
                    );
                    this.applyAnnotation(this.workspace.annotation);
                }

                this.workspaceLoaded = true;
                this.flushPendingWorkspaceEvents();
            } catch (error) {
                this.workspaceLoaded = true;
                this.showNotice(error.message, 'error');
                this.flushPendingWorkspaceEvents();
            }
        },

        flushPendingWorkspaceEvents() {
            const events = this.pendingWorkspaceEvents.splice(0);

            events.forEach(event => this.onDataReceived(
                event.payload,
                event.participant,
                event.kind,
                event.topic
            ));
        },

        applyWorkspaceNotes() {
            this.$nextTick(() => {
                const personal = document.getElementById('personalNotesEditor');
                const shared = document.getElementById('sharedNotesEditor');

                if (personal) {
                    personal.innerHTML = this.workspace?.notes?.personal?.content || '';
                }

                if (shared) {
                    shared.innerHTML = this.workspace?.notes?.shared?.content || '';
                }
            });
        },

        scheduleNoteSave(scope) {
            if (scope === 'shared' && !this.isTeacher) {
                return;
            }

            clearTimeout(this.noteSaveTimers[scope]);
            this.noteSaveTimers[scope] = setTimeout(() => this.saveNote(scope), 1500);
        },

        async saveNote(scope) {
            const editor = document.getElementById(scope === 'shared'
                ? 'sharedNotesEditor'
                : 'personalNotesEditor');

            if (!editor) {
                return;
            }

            try {
                const note = await this.workspaceRequest('/notes', {
                    method: 'POST',
                    body: { scope, content: editor.innerHTML }
                });

                if (scope === 'shared') {
                    this.sharedNoteRevision = Number(note.revision || 0);
                    this.publishWorkspaceEvent(this.workspaceEventTypes.SHARED_NOTE_UPDATED, {
                        revision: note.revision,
                        content: note.content
                    }, true);
                }
            } catch (error) {
                this.showNotice(error.message, 'error');
            }
        },

        async openWorkspaceMaterial(material, page = 1, presenter = false, persist = false) {
            if (!material || !['pdf', 'pptx'].includes(material.type)) {
                return;
            }

            const url = this.workspaceBaseUrl() + '/materials/' + material.id + '/download';
            const loadSequence = ++this.materialLoadSequence;
            const materialChanged = Number(this.activeMaterialId) !== Number(material.id);
            this.activeMaterialId = Number(material.id);

            if (materialChanged) {
                this.annotationRevision = 0;
            }

            this.slideName = material.name;
            this.slideOpen = true;
            this.slideIsPresenter = !!presenter;
            this.pdfUrl = url;
            this.currentPage = Number(page || 1);
            this.slideLoading = true;
            this.slideLoadingMessage = 'Đang chuẩn bị tài liệu...';
            this.destroyActiveSlideRenderers();

            try {
                if (material.type === 'pptx') {
                    await window.classroomPptxReady;

                    if (loadSequence !== this.materialLoadSequence) {
                        return;
                    }

                    if (!window.PptxRenderer) {
                        throw new Error('Trình đọc PPTX chưa sẵn sàng.');
                    }

                    const response = await fetch(url, { credentials: 'same-origin' });

                    if (!response.ok) {
                        throw new Error('Không tải được file PPTX.');
                    }

                    const renderer = new window.PptxRenderer();
                    await renderer.load(await response.blob(), (progress, message) => {
                        if (loadSequence === this.materialLoadSequence) {
                            this.slideLoadingMessage = 'Đang xử lý PPTX '
                                + Math.round(progress * 100) + '%'
                                + (message ? ' - ' + message : '');
                        }
                    });

                    if (loadSequence !== this.materialLoadSequence) {
                        renderer.destroy();
                        return;
                    }

                    window._activePptxRenderer = renderer;
                    this.totalPages = renderer.slideCount || 1;
                    this.currentPage = Math.min(this.currentPage, this.totalPages);
                    await this.renderPptxPage(this.currentPage);
                } else {
                    const pdfjsLib = window.pdfjsLib;

                    if (!pdfjsLib) {
                        throw new Error('PDF.js chưa được tải.');
                    }

                    const loadedPdf = await pdfjsLib.getDocument({
                        url,
                        withCredentials: true
                    }).promise;

                    if (loadSequence !== this.materialLoadSequence) {
                        loadedPdf.destroy();
                        return;
                    }

                    window._activePdfDoc = loadedPdf;
                    this.totalPages = window._activePdfDoc.numPages;
                    this.currentPage = Math.min(this.currentPage, this.totalPages);
                    await this.renderPage(this.currentPage);
                }

                await this.loadAnnotation(this.activeMaterialId, this.currentPage);

                if (persist && this.isTeacher) {
                    await this.persistPresentation(this.workspaceEventTypes.PRESENTATION_OPEN);
                }
            } catch (error) {
                if (loadSequence !== this.materialLoadSequence) {
                    return;
                }

                this.showNotice(error.message + ' Bạn vẫn có thể tải file trong danh sách tài liệu.', 'error');
                this.slideOpen = false;
            } finally {
                if (loadSequence === this.materialLoadSequence) {
                    this.slideLoading = false;
                    this.slideLoadingMessage = '';
                }
            }
        },

        async openWhiteboardMaterial(material, presenter = false, persist = false) {
            this.materialLoadSequence++;
            this.destroyActiveSlideRenderers();
            this.activeMaterialId = Number(material.id);
            this.slideName = material.name || 'Bảng trắng';
            this.slideOpen = true;
            this.slideLoading = false;
            this.slideLoadingMessage = '';
            this.slideIsPresenter = !!presenter;
            this.currentPage = 1;
            this.totalPages = 1;

            const canvas = document.getElementById('slideCanvas');

            if (canvas) {
                canvas.width = 960;
                canvas.height = 540;
                const context = canvas.getContext('2d');
                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                this.resizeSlide();
            }

            await this.loadAnnotation(this.activeMaterialId, 1);

            if (persist && this.isTeacher) {
                await this.persistPresentation(this.workspaceEventTypes.PRESENTATION_OPEN);
            }
        },

        async persistPresentation(eventType) {
            if (!this.isTeacher) {
                return;
            }

            const activeMaterial = this.workspace?.materials?.find(
                item => Number(item.id) === Number(this.activeMaterialId)
            );
            const state = await this.workspaceRequest('/presentation', {
                method: 'POST',
                body: {
                    material_id: this.activeMaterialId,
                    page: this.currentPage,
                    closed: eventType === this.workspaceEventTypes.PRESENTATION_CLOSE
                }
            });
            this.presentationSequence = Number(state.sequence || 0);
            this.publishWorkspaceEvent(eventType, {
                material_id: state.material_id,
                material_type: activeMaterial?.type || null,
                material_name: activeMaterial?.name || null,
                page: state.page,
                sequence: state.sequence
            }, true);
        },

        publishWorkspaceEvent(type, payload = {}, reliable = true) {
            if (!room) {
                return;
            }

            const message = {
                schema_version: 1,
                type,
                session_id: this.sessionId,
                material_id: payload.material_id ?? this.activeMaterialId,
                page: payload.page ?? this.currentPage,
                sequence: payload.sequence ?? this.presentationSequence,
                sender_identity: this.userIdentity,
                ...payload
            };
            room.localParticipant.publishData(
                new TextEncoder().encode(JSON.stringify(message)),
                { reliable }
            );
        },

        senderIsTeacher(participant) {
            if (!participant) {
                return false;
            }

            try {
                return JSON.parse(participant.metadata || '{}').isTeacher === true;
            } catch (error) {
                return false;
            }
        },

        senderCanAnnotate(participant) {
            if (this.senderIsTeacher(participant)) {
                return true;
            }

            return !!participant
                && this.annotationPermissions[participant.identity] === true;
        },

        disableAnnotationInput() {
            this.isDrawing = false;
            this.endAnnotationAction();
            this.annotationDeltaQueue = [];
            this.annotationDeltaActionId = null;
            this.annotationPendingState = null;
            clearTimeout(this.annotationSaveTimer);
            this.annotationSaveTimer = null;

            if (this.annotationDeltaFrame) {
                cancelAnimationFrame(this.annotationDeltaFrame);
                this.annotationDeltaFrame = null;
            }
        },

        async loadAnnotation(materialId, page) {
            if (!materialId) {
                this.applyAnnotation(null);
                return;
            }

            try {
                const annotation = await this.workspaceRequest('/annotations/' + materialId + '/' + page);

                if (Number(materialId) !== Number(this.activeMaterialId)
                    || Number(page) !== Number(this.currentPage)) {
                    return;
                }

                this.applyAnnotation(annotation);
            } catch (error) {
                if (Number(materialId) === Number(this.activeMaterialId)
                    && Number(page) === Number(this.currentPage)) {
                    this.applyAnnotation(null);
                }
            }
        },

        applyAnnotation(annotation) {
            this.drawingPaths = Array.isArray(annotation?.snapshot) ? annotation.snapshot : [];
            this.annotationRevision = Number(annotation?.revision || 0);
            this.$nextTick(() => this.redrawDrawingCanvas());
        },

        scheduleAnnotationSave(delay = 750) {
            clearTimeout(this.annotationSaveTimer);
            this.annotationPendingState = {
                materialId: this.activeMaterialId,
                page: this.currentPage,
                actionId: this.annotationActionId,
                snapshot: JSON.parse(JSON.stringify(this.drawingPaths))
            };
            this.annotationSaveTimer = setTimeout(() => this.saveAnnotation(), delay);
        },

        saveAnnotation(state = null) {
            clearTimeout(this.annotationSaveTimer);
            const target = state || this.annotationPendingState || {
                materialId: this.activeMaterialId,
                page: this.currentPage,
                actionId: this.annotationActionId,
                snapshot: JSON.parse(JSON.stringify(this.drawingPaths))
            };
            this.annotationPendingState = null;

            if (!target.materialId || !this.canAnnotate) {
                return Promise.resolve();
            }

            const saveOperation = annotationSaveChain
                .catch(() => undefined)
                .then(() => this.persistAnnotation(target));
            annotationSaveChain = saveOperation;

            return saveOperation;
        },

        async persistAnnotation(target) {
            try {
                const annotation = await this.workspaceRequest('/annotations', {
                    method: 'POST',
                    body: {
                        material_id: target.materialId,
                        page: target.page,
                        snapshot: target.snapshot
                    }
                });
                if (Number(target.materialId) === Number(this.activeMaterialId)
                    && Number(target.page) === Number(this.currentPage)) {
                    this.annotationRevision = Number(annotation.revision || 0);
                }
                this.completeSharedAnnotationAction(
                    target.actionId,
                    target.materialId,
                    target.page
                );
                this.publishWorkspaceEvent(this.workspaceEventTypes.ANNOTATION_REFRESH, {
                    material_id: target.materialId,
                    page: target.page,
                    action_id: target.actionId,
                    revision: annotation.revision
                }, true);
            } catch (error) {
                this.showNotice(error.message, 'error');
            }
        },

        showNotice(msg, type = 'info') {
            clearTimeout(this.noticeTimer);
            this.noticeMessage = msg;
            this.noticeType = type;
            this.noticeTimer = setTimeout(() => {
                this.noticeMessage = '';
            }, type === 'error' ? 8000 : 4000);
        },

        onLocalTrackSync(pub) {
            const track = pub.track;

            if (!track) {
                return;
            }

            if (track.kind === 'audio' && !this._togglingMic) {
                this.micEnabled = !track.isMuted;
            }

            if (track.kind === 'video') {
                this.camEnabled = !track.isMuted;
            }
        },

        attachLocalVideo() {
            const container = document.getElementById('localVideo');

            if (!container) {
                return;
            }

            container.querySelectorAll('video').forEach(v => v.remove());
            const tracks = room.localParticipant.getTrackPublications();
            tracks.forEach(pub => {
                if (pub.track && pub.track.kind === 'video' && pub.source === this.moderationConfig.media.camera) {
                    const el = pub.track.attach();
                    el.style.width = '100%';
                    el.style.height = '100%';
                    el.style.objectFit = 'cover';
                    el.style.borderRadius = '8px';
                    el.setAttribute('muted', '');
                    el.setAttribute('autoplay', '');
                    el.setAttribute('playsinline', '');
                    container.prepend(el);
                    el.play().catch(() => {});
                }
            });
        },

        onParticipantJoined(participant) {
            if (participant.identity === 'RECORDER_BOT' || participant.identity.startsWith('EG_')) {
                return;
            }

            const idx = this.participants.findIndex(p => p.identity === participant.identity);

            if (idx === -1) {
                const metadata = this.parseParticipantMetadata(participant);
                const moderation = this.moderationStates[participant.identity] || {};
                this.participants.push({
                    identity: participant.identity,
                    name: participant.name || participant.identity,
                    hasVideo: false,
                    hasAudio: false,
                    isSpeaking: false,
                    handRaised: false,
                    handRaisedAt: null,
                    isScreenSharing: false,
                    role: metadata.role || this.moderationConfig.roles.student,
                    canModerate: !!metadata.canModerate,
                    microphoneBlocked: !!moderation.microphone_blocked,
                    cameraBlocked: !!moderation.camera_blocked,
                    screenShareBlocked: !!moderation.screen_share_blocked,
                    annotationBlocked: !!moderation.annotation_blocked,
                });
            }
        },

        parseParticipantMetadata(participant) {
            try {
                return JSON.parse(participant?.metadata || '{}');
            } catch (error) {
                return {};
            }
        },

        updateParticipantMetadata(participant) {
            const metadata = this.parseParticipantMetadata(participant);
            this.participants = this.participants.map(item => item.identity === participant.identity
                ? {...item, role: metadata.role || item.role, canModerate: !!metadata.canModerate}
                : item
            );
        },

        onRemotePublicationStateChanged(publication, participant) {
            if (!participant) {
                return;
            }

            queueMicrotask(() => this.syncParticipantPublications(participant));
        },

        syncParticipantPublications(participant, attachExisting = false) {
            if (!participant) {
                return;
            }

            this.onParticipantJoined(participant);

            const publications = Array.from(participant.getTrackPublications().values());
            const hasAudio = publications.some(pub => pub.source === this.moderationConfig.media.microphone && !pub.isMuted);
            const hasVideo = publications.some(pub => pub.source === this.moderationConfig.media.camera && !pub.isMuted);
            const screenPublication = publications.find(pub => pub.source === this.moderationConfig.media.screen_share && !pub.isMuted);

            this.participants = this.participants.map(item => item.identity === participant.identity
                ? {...item, hasAudio, hasVideo, isScreenSharing: !!screenPublication}
                : item
            );

            if (screenPublication) {
                this.screenShareOwner = participant.identity;
            }

            if (attachExisting) {
                publications.forEach(publication => {
                    if (publication.track) {
                        this.onTrackSubscribed(publication.track, publication, participant);
                    }
                });
            }
        },

        onParticipantLeft(participant) {
            this.participants = this.participants.filter(p => p.identity !== participant.identity);

            if (this.participantActionMenu === participant.identity) {
                this.participantActionMenu = null;
            }

            const container = document.getElementById('cam-' + participant.identity);

            if (container) {
                container.querySelectorAll('video,audio').forEach(el => el.remove());
            }

            if (this.screenShareOwner === participant.identity) {
                this.screenShareOwner = null;
                this.clearRemoteScreenShare(participant.identity);
            }
        },

        onTrackSubscribed(track, publication, participant) {
            this.onParticipantJoined(participant);
            const pIdx = this.participants.findIndex(p => p.identity === participant.identity);

            if (pIdx === -1) {
                return;
            }

            if (track.kind === 'video') {
                if (publication.source === this.moderationConfig.media.screen_share) {
                    const mainEl = document.getElementById('mainVideo');

                    mainEl.querySelectorAll('video').forEach(el => el.remove());
                    mainEl.querySelectorAll('.cr-main-placeholder').forEach(p => p.style.display = 'none');

                    const el = track.attach();
                    el.id = 'screen-' + participant.identity;
                    el.style.width = '100%';
                    el.style.height = '100%';
                    el.style.objectFit = 'cover';
                    el.style.imageRendering = '-webkit-optimize-contrast';
                    el.muted = true;
                    el.playsInline = true;
                    mainEl.prepend(el);
                    el.play().catch(e => console.warn('🎬 Remote video autoplay blocked:', e));

                    this.mainTrack = track;
                    this.mainTrackLabel = '🖥️ ' + (participant.name || participant.identity) + ' đang chia sẻ';
                    this.screenShareOwner = participant.identity;
                    this.participants[pIdx].isScreenSharing = true;

                    this.$nextTick(() => { });
                } else {
                    this.participants[pIdx].hasVideo = true;
                    const container = document.getElementById('cam-' + participant.identity);

                    if (container) {
                        const existingVideo = container.querySelector('video');

                        if (existingVideo) {
                            return;
                        }

                        const el = track.attach();
                        el.style.width = '100%';
                        el.style.height = '100%';
                        el.style.objectFit = 'cover';
                        el.style.borderRadius = '8px';
                        el.muted = true;
                        el.playsInline = true;
                        container.prepend(el);
                        el.play().catch(e => console.warn('🎬 Side camera autoplay blocked:', e));
                    }
                }
            } else if (track.kind === 'audio') {
                this.participants[pIdx].hasAudio = true;

                if (document.getElementById('audio-' + publication.trackSid)) {
                    return;
                }
                const el = track.attach();
                el.id = 'audio-' + publication.trackSid;
                document.body.appendChild(el);

                // Dynamically connect remote audio to the client-side recorder if active
                if (this.isClientRecording && this.clientAudioCtx && this.clientAudioDest) {
                    try {
                        const remoteStream = new MediaStream([track.mediaStreamTrack]);
                        const source = this.clientAudioCtx.createMediaStreamSource(remoteStream);
                        source.connect(this.clientAudioDest);
                    } catch (err) {
                        console.warn('Failed to connect new subscriber audio track to mixer:', err);
                    }
                }
            }
        },

        onTrackUnsubscribed(track, publication, participant) {
            track.detach().forEach(el => el.remove());

            if (publication.source === this.moderationConfig.media.screen_share) {
                const screenEl = document.getElementById('screen-' + participant.identity);
                if (screenEl) screenEl.remove();

                this.mainTrack = null;
                this.mainTrackLabel = '';
                this.screenShareOwner = null;

                document.querySelectorAll('#mainVideo .cr-main-placeholder').forEach(p => {
                    p.removeAttribute('style');
                });
            }

            const pIdx = this.participants.findIndex(p => p.identity === participant.identity);
            if (pIdx !== -1) {
                this.participants = this.participants.map((p, i) => {
                    if (i !== pIdx) return p;
                    return {
                        ...p,
                        hasVideo: track.kind === 'video' && publication.source !== this.moderationConfig.media.screen_share ? false : p.hasVideo,
                        hasAudio: track.kind === 'audio' ? false : p.hasAudio,
                        isScreenSharing: publication.source === this.moderationConfig.media.screen_share ? false : p.isScreenSharing,
                    };
                });
            }
            queueMicrotask(() => this.syncParticipantPublications(participant));
        },

        // ——— Controls ———
        async toggleMic() {
            if (this.microphoneBlocked) {
                this.showNotice('Giảng viên đã giới hạn quyền bật micro.', 'error');
                return;
            }
            const desired = !this.micEnabled;
            this._togglingMic = true;
            try {
                await room.localParticipant.setMicrophoneEnabled(desired);
                this.micEnabled = desired;

                room.localParticipant.getTrackPublications().forEach(pub => {
                    if (pub.track
                        && pub.track.kind === 'audio'
                        && pub.source !== this.moderationConfig.media.screen_share_audio) {
                        const mst = pub.track.mediaStreamTrack;
                        if (mst) mst.enabled = desired;
                    }
                });
            } catch (e) {
                console.error('toggleMic failed:', e);
                this.micEnabled = !desired;
                console.log('Cannot change microphone: ' + e.message, 'error');
            } finally {
                setTimeout(() => { this._togglingMic = false; }, 500);
            }
        },

        async toggleCam() {
            if (this.cameraBlocked) {
                this.showNotice('Giảng viên đã giới hạn quyền bật camera.', 'error');

                return;
            }

            const desired = !this.camEnabled;

            try {
                await room.localParticipant.setCameraEnabled(desired, {
                    resolution: { width: 1280, height: 720 },
                    simulcast: true,
                    maxPublishBitrate: 1500000
                });
                this.camEnabled = desired;
                if (!desired) {
                    document.querySelectorAll('#localVideo video').forEach(el => el.remove());
                } else {
                    setTimeout(() => this.attachLocalVideo(), 500);
                }
            } catch (error) {
                this.camEnabled = false;
                this.showNotice('Không thể bật camera: ' + error.message, 'error');
            }
        },

        async toggleScreenShare() {
            if (!this.isScreenSharing) {
                if (this.screenShareBlocked) {
                    this.showNotice('Giảng viên đã giới hạn quyền chia sẻ màn hình.', 'error');

                    return;
                }

                if (this.screenShareOwner && this.screenShareOwner !== this.userIdentity) {
                    this.showNotice('Một người khác đang chia sẻ màn hình.', 'error');

                    return;
                }

                if (this.slideOpen && !this.slideIsPresenter) {
                    console.log('⚠️ Someone else is already sharing a presentation.', 'warning');

                    return;
                }

                if (this.slideOpen && this.slideIsPresenter) {
                    this.closeSlide();
                }

                try {
                    const lease = await this.moderationRequest('/screen-share/acquire', {
                        method: 'POST',
                        body: JSON.stringify({})
                    });
                    if (!lease.ok) {
                        this.screenShareOwner = lease.screen_share?.owner_identity || null;
                        this.showNotice('Một người khác đang chia sẻ màn hình.', 'error');

                        return;
                    }

                    this.screenShareLeaseToken = lease.lease_token;
                    this.screenShareOwner = this.userIdentity;
                    this.startScreenShareHeartbeat();
                    const capture = await room.localParticipant.setScreenShareEnabled(true, {
                        videoContentHint: 'text',
                        resolution: { width: 1920, height: 1080 },
                        maxPublishBitrate: 3000000,
                    });
                    this.isScreenSharing = true;

                    if (capture && capture.track) {
                        if (capture.track.mediaStreamTrack) {
                            capture.track.mediaStreamTrack.contentHint = 'text';
                        }

                        const mainEl = document.getElementById('mainVideo');
                        const el = capture.track.attach();
                        el.id = 'screen-local';
                        el.style.width = '100%';
                        el.style.height = '100%';
                        el.style.objectFit = 'cover';

                        mainEl.querySelectorAll('.cr-main-placeholder').forEach(p => p.style.display = 'none');
                        mainEl.prepend(el);
                        el.play().catch(e => console.warn('🎬 Local screen autoplay blocked:', e));

                        this.mainTrack = capture.track;
                        this.mainTrackLabel = '🖥️ Bạn đang chia sẻ màn hình';

                        capture.track.mediaStreamTrack.onended = () => {
                            if (this.isScreenSharing) {
                                this.toggleScreenShare();
                            }
                        };
                    }
                } catch (e) {
                    console.warn('❌ Screen share failed:', e.message);
                    this.isScreenSharing = false;
                    await this.releaseScreenShareLease();
                    this.showNotice(e.message, 'error');
                }
            } else {
                await room.localParticipant.setScreenShareEnabled(false);
                this.isScreenSharing = false;
                this.mainTrack = null;
                this.mainTrackLabel = '';

                const localScreen = document.getElementById('screen-local');
                if (localScreen) localScreen.remove();

                document.querySelectorAll('#mainVideo .cr-main-placeholder').forEach(p => p.style.display = 'flex');
                await this.releaseScreenShareLease();
            }
        },

        screenShareControlTitle() {
            if (this.screenShareBlocked) {
                return 'Giảng viên đã giới hạn chia sẻ màn hình';
            }

            if (this.screenShareOwner && this.screenShareOwner !== this.userIdentity) {
                return 'Một người khác đang chia sẻ màn hình';
            }

            return this.isScreenSharing ? 'Dừng chia sẻ màn hình' : 'Chia sẻ màn hình';
        },

        startScreenShareHeartbeat() {
            clearInterval(this.screenShareHeartbeatTimer);
            this.screenShareHeartbeatTimer = setInterval(async () => {
                if (!this.screenShareLeaseToken || !this.isScreenSharing) {
                    return;
                }

                try {
                    const result = await this.moderationRequest('/screen-share/renew', {
                        method: 'POST',
                        body: JSON.stringify({lease_token: this.screenShareLeaseToken})
                    });
                    if (!result.ok) {
                        await this.stopLocalScreenShare();
                    }
                } catch (error) {
                    await this.stopLocalScreenShare();
                }
            }, this.screenShareHeartbeatSeconds * 1000);
        },

        async releaseScreenShareLease() {
            clearInterval(this.screenShareHeartbeatTimer);
            this.screenShareHeartbeatTimer = null;
            const leaseToken = this.screenShareLeaseToken;
            this.screenShareLeaseToken = null;
            this.screenShareOwner = null;

            if (!leaseToken) {
                return;
            }

            try {
                await this.moderationRequest('/screen-share/release', {
                    method: 'POST',
                    body: JSON.stringify({lease_token: leaseToken})
                });
            } catch (error) {
                console.warn('Screen-share lease release failed:', error.message);
            }
        },

        async stopLocalScreenShare() {
            if (room && this.isScreenSharing) {
                await room.localParticipant.setScreenShareEnabled(false).catch(() => {});
            }

            this.isScreenSharing = false;
            this.mainTrack = null;
            this.mainTrackLabel = '';
            document.getElementById('screen-local')?.remove();
            await this.releaseScreenShareLease();
        },

        clearRemoteScreenShare(identity) {
            document.getElementById('screen-' + identity)?.remove();

            if (!this.isScreenSharing) {
                this.mainTrack = null;
                this.mainTrackLabel = '';
            }
        },

        participantTrackSids(participant, source) {
            const remote = room?.getParticipantByIdentity(participant.identity);

            if (!remote) {
                return [];
            }

            return Array.from(remote.getTrackPublications().values())
                .filter(publication => publication.source === source)
                .map(publication => publication.trackSid)
                .filter(Boolean);
        },

        moderationActionKey(identity, source) {
            return identity + ':' + source;
        },

        isModerationPending(identity, source) {
            return !!this.moderationPending[this.moderationActionKey(identity, source)];
        },

        setModerationPending(identity, source, pending) {
            const key = this.moderationActionKey(identity, source);
            const next = {...this.moderationPending};

            if (pending) {
                next[key] = true;
            } else {
                delete next[key];
            }

            this.moderationPending = next;
        },

        async stopParticipantMedia(participant, source) {
            if (this.isModerationPending(participant.identity, source)) {
                return;
            }

            this.setModerationPending(participant.identity, source, true);

            try {
                const result = await this.moderationRequest('/stop', {
                    method: 'POST',
                    body: JSON.stringify({
                        identity: participant.identity,
                        source,
                        track_sids: this.participantTrackSids(participant, source)
                    })
                });

                if (!result.ok) {
                    this.showNotice(result.error || 'LiveKit chưa xác nhận thao tác tắt thiết bị.', 'error');
                }
            } catch (error) {
                this.showNotice(error.message, 'error');
            } finally {
                this.setModerationPending(participant.identity, source, false);
            }
        },

        async toggleParticipantRestriction(participant, source) {
            const property = source === this.moderationConfig.media.microphone
                ? 'microphoneBlocked'
                : (source === this.moderationConfig.media.camera
                    ? 'cameraBlocked'
                    : (source === this.moderationConfig.media.screen_share
                        ? 'screenShareBlocked'
                        : 'annotationBlocked'));

            if (this.isModerationPending(participant.identity, source)) {
                return;
            }

            const blocked = !participant[property];
            this.setModerationPending(participant.identity, source, true);
            this.participants = this.participants.map(item => item.identity === participant.identity
                ? {...item, [property]: blocked}
                : item
            );

            try {
                const result = await this.moderationRequest('/restriction', {
                    method: 'POST',
                    body: JSON.stringify({
                        identity: participant.identity,
                        source,
                        blocked
                    })
                });
                this.applyParticipantModerationState(participant.identity, result.state || {});

                if (!result.livekit_synced) {
                    this.showNotice('Đã lưu hạn chế nhưng LiveKit chưa đồng bộ tức thời. Vui lòng thử lại.', 'error');
                }
            } catch (error) {
                this.participants = this.participants.map(item => item.identity === participant.identity
                    ? {...item, [property]: !blocked}
                    : item
                );
                this.showNotice(error.message, 'error');
            } finally {
                this.setModerationPending(participant.identity, source, false);
            }
        },

        async kickParticipant(participant) {
            if (!window.confirm('Mời ' + (participant.name || participant.identity) + ' ra khỏi phòng?')) {
                return;
            }

            const action = this.moderationConfig.actions.kick;

            if (this.isModerationPending(participant.identity, action)) {
                return;
            }

            this.setModerationPending(participant.identity, action, true);

            try {
                const result = await this.moderationRequest('/kick', {
                    method: 'POST',
                    body: JSON.stringify({identity: participant.identity})
                });

                if (!result.ok) {
                    this.showNotice(result.error || 'Không thể mời học viên khỏi phòng.', 'error');
                }
            } catch (error) {
                this.showNotice(error.message, 'error');
            } finally {
                this.setModerationPending(participant.identity, action, false);
            }
        },

        applyParticipantModerationState(identity, state) {
            const currentRevision = Number(this.moderationStates[identity]?.revision || 0);

            if (Number(state.revision || 0) < currentRevision) {
                return;
            }

            this.moderationStates = {...this.moderationStates, [identity]: state};
            this.annotationPermissions = {
                ...this.annotationPermissions,
                [identity]: !state.annotation_blocked
            };

            if (state.annotation_blocked) {
                this.cursors = this.cursors.filter(cursor => cursor.identity !== identity);
            }

            if (identity === this.userIdentity) {
                this.applySelfModerationState(state);
            }

            this.refreshParticipantModerationStates();
        },

        async enforceModerationCommand(action, source) {
            if (action === this.moderationConfig.actions.kick) {
                if (this.isLeaving) {
                    return;
                }

                this.isLeaving = true;
                this.showNotice('Bạn đã được mời khỏi phòng học.', 'error');
                setTimeout(() => this.executeLeaveRedirect(), 1200);

                return;
            }

            if (source === this.moderationConfig.media.microphone) {
                await room.localParticipant.setMicrophoneEnabled(false).catch(() => {});
                this.micEnabled = false;
            } else if (source === this.moderationConfig.media.camera) {
                await room.localParticipant.setCameraEnabled(false).catch(() => {});
                this.camEnabled = false;
                document.querySelectorAll('#localVideo video').forEach(element => element.remove());
            } else if (source === this.moderationConfig.media.screen_share) {
                await this.stopLocalScreenShare();
            } else if (source === this.moderationConfig.permissions.annotation) {
                this.annotationBlocked = true;
                this.canAnnotate = false;
                this.disableAnnotationInput();
                this.cursors = this.cursors.filter(cursor => cursor.identity !== this.userIdentity);
            }
        },

        handleModerationEvent(data, participant) {
            if (participant
                || Number(data.schema_version) !== Number(this.moderationConfig.schema_version)
                || Number(data.session_id) !== Number(this.sessionId)) {
                return;
            }

            if (data.type === this.moderationConfig.events.state_updated && data.target_identity) {
                this.applyParticipantModerationState(data.target_identity, data.state || {});
            } else if (data.type === this.moderationConfig.events.screen_share_updated) {
                const revision = Number(data.screen_share?.revision || 0);

                if (revision < this.screenShareRevision) {
                    return;
                }

                this.screenShareRevision = revision;
                this.screenShareOwner = data.screen_share?.owner_identity || null;
                this.refreshParticipantModerationStates();
            } else if (data.type === this.moderationConfig.events.command
                && data.target_identity === this.userIdentity) {
                this.enforceModerationCommand(data.action, data.source);
            }
        },

        focusParticipant(p) {
            if (this.mainTrack && this.mainTrack.source === this.moderationConfig.media.screen_share) {
                console.log('Screen is currently being shared — camera cannot be changed.', 'info');
                return;
            }

            // Find the track for this participant
            let trackToFocus = null;
            if (p.identity === this.userIdentity) {
                // Local user
                const pubs = Array.from(room.localParticipant.getTrackPublications().values());
                trackToFocus = pubs.find(pub => pub.track && pub.track.kind === 'video' && pub.source === this.moderationConfig.media.camera)?.track;
            } else {
                // Remote user
                const participant = room.getParticipantByIdentity(p.identity);
                if (participant) {
                    const pubs = Array.from(participant.getTrackPublications().values());
                    trackToFocus = pubs.find(pub => pub.track && pub.track.kind === 'video' && pub.source === this.moderationConfig.media.camera)?.track;
                }
            }

            if (trackToFocus) {
                const mainEl = document.getElementById('mainVideo');
                mainEl.querySelectorAll('video').forEach(el => el.remove());

                const el = trackToFocus.attach();
                el.style.width = '100%';
                el.style.height = '100%';
                el.style.objectFit = 'cover';
                el.play().catch(e => console.warn('🎬 Autoplay blocked:', e));

                mainEl.prepend(el);
                this.mainTrackLabel = '📹 ' + (p.name || p.identity);
                this.mainTrack = trackToFocus;
            } else {
                console.log('This participant does not have their camera enabled.', 'warning');
            }
        },

        // ——— Chat via DataChannel ———
        sendChat() {
            if (!this.chatInput.trim() || !room) return;
            const msgId = Date.now().toString() + '_' + Math.random().toString(36).substr(2, 9);
            const msg = { type: 'chat', name: this.userName, text: this.chatInput.trim(), id: msgId };

            try {
                const encoder = new TextEncoder();
                room.localParticipant.publishData(encoder.encode(JSON.stringify(msg)), { reliable: true, topic: 'chat' });
            } catch (err) {
                console.error('❌ Failed to send chat:', err);
            }

            this.chatMessages = [...this.chatMessages, { id: msgId, name: 'Bạn', text: msg.text, self: true }];
            this.chatInput = '';
            this.$nextTick(() => {
                const el = document.getElementById('chatMessages');
                if (el) el.scrollTop = el.scrollHeight;
            });
        },

        // ——— Live Cursor ———
        sendCursor(event) {
            if (!room || !this.slideOpen || !this.canAnnotate) {
                return;
            }

            const rect = event.target.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width * 100).toFixed(1);
            const y = ((event.clientY - rect.top) / rect.height * 100).toFixed(1);
            const msg = { type: 'cursor', name: this.userName, x: parseFloat(x), y: parseFloat(y) };
            const encoder = new TextEncoder();
            room.localParticipant.publishData(encoder.encode(JSON.stringify(msg)), { reliable: false });
        },

        // ——— Hand Raise ———
        raiseHand() {
            this.handRaised = !this.handRaised;
            this.handRaisedAt = this.handRaised ? Date.now() : null;

            if (room) {
                const msg = {
                    type: 'hand',
                    raised: this.handRaised,
                    raised_at: this.handRaisedAt
                };
                const encoder = new TextEncoder();
                room.localParticipant.publishData(encoder.encode(JSON.stringify(msg)), { reliable: true, topic: 'hand' });
            }
        },

        sortedParticipants() {
            const keyword = this.normalizeParticipantSearch(this.participantSearch);
            const participants = this.participants.filter(participant => {
                if (!keyword) {
                    return true;
                }

                const searchableValue = this.normalizeParticipantSearch([
                    participant.name,
                    participant.identity
                ].filter(Boolean).join(' '));

                return searchableValue.includes(keyword);
            });

            return participants.sort((first, second) => {
                if (first.handRaised !== second.handRaised) {
                    return first.handRaised ? -1 : 1;
                }

                if (first.handRaised && second.handRaised) {
                    return Number(first.handRaisedAt || Number.MAX_SAFE_INTEGER)
                        - Number(second.handRaisedAt || Number.MAX_SAFE_INTEGER);
                }

                return 0;
            });
        },

        normalizeParticipantSearch(value) {
            return String(value || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/Đ/g, 'D')
                .toLowerCase()
                .trim();
        },

        hasRaisedHands() {
            return this.participants.some(participant => participant.handRaised);
        },

        raisedHandCount() {
            const remoteRaisedHands = this.participants.filter(participant => participant.handRaised).length;

            return remoteRaisedHands + (this.handRaised ? 1 : 0);
        },

        lowerAllHands() {
            if (!this.canModerate || !room || !this.hasRaisedHands()) {
                return;
            }

            this.participants = this.participants.map(participant => ({
                ...participant,
                handRaised: false,
                handRaisedAt: null
            }));
            const message = {
                type: this.moderationConfig.events.lower_all_hands
            };
            room.localParticipant.publishData(
                new TextEncoder().encode(JSON.stringify(message)),
                { reliable: true, topic: 'hand' }
            );
        },

        broadcastFullState() {
            if (!room || !this.isTeacher) {
                return;
            }

            if (this.slideOpen && this.activeMaterialId) {
                const activeMaterial = this.workspace?.materials?.find(
                    item => Number(item.id) === Number(this.activeMaterialId)
                );
                this.publishWorkspaceEvent(this.workspaceEventTypes.PRESENTATION_STATE_RESPONSE, {
                    material_id: this.activeMaterialId,
                    material_type: activeMaterial?.type || null,
                    material_name: activeMaterial?.name || null,
                    page: this.currentPage,
                    sequence: this.presentationSequence
                }, true);
            }
            // Sync hand raises
            if (this.handRaised) {
                const msg = {
                    type: 'hand',
                    raised: true,
                    raised_at: this.handRaisedAt || Date.now()
                };
                room.localParticipant.publishData(new TextEncoder().encode(JSON.stringify(msg)), { reliable: true, topic: 'hand' });
            }
        },

        // ——— Data Received ———
        onDataReceived(payload, participant, kind, topic) {
            try {
                const decoder = new TextDecoder();
                const data = JSON.parse(decoder.decode(payload));
                const workspaceTypes = Object.values(this.workspaceEventTypes || {});

                if (topic === this.moderationConfig.topic) {
                    this.handleModerationEvent(data, participant);
                    return;
                }

                if (workspaceTypes.includes(data.type)) {
                    if (Number(data.schema_version) !== 1
                        || Number(data.session_id) !== Number(this.sessionId)) {
                        return;
                    }

                    if (!this.workspaceLoaded) {
                        this.pendingWorkspaceEvents.push({ payload, participant, kind, topic });
                        return;
                    }
                }

                if (topic === 'chat' || data.type === 'chat') {
                    if (data.id && this.chatMessages.some(m => m.id === data.id)) {
                        return;
                    }
                    this.chatMessages = [...this.chatMessages, { id: data.id || null, name: data.name, text: data.text, self: false }];
                    this.$nextTick(() => {
                        const el = document.getElementById('chatMessages');
                        if (el) el.scrollTop = el.scrollHeight;
                    });
                } else if (data.type === 'cursor') {
                    if (!this.senderCanAnnotate(participant)) {
                        return;
                    }

                    const idx = this.cursors.findIndex(c => c.identity === (participant?.identity || data.name));
                    const cursor = { identity: participant?.identity || data.name, name: data.name, x: data.x, y: data.y };
                    if (idx !== -1) {
                        this.cursors[idx] = cursor;
                    } else {
                        this.cursors.push(cursor);
                    }
                } else if (data.type === this.moderationConfig.events.lower_all_hands) {
                    if (!this.senderIsTeacher(participant)) {
                        return;
                    }

                    this.handRaised = false;
                    this.handRaisedAt = null;
                    this.participants = this.participants.map(item => ({
                        ...item,
                        handRaised: false,
                        handRaisedAt: null
                    }));
                } else if (topic === 'hand' || data.type === 'hand') {
                    const id = participant?.identity;

                    if (!id) {
                        return;
                    }

                    const pIdx = this.participants.findIndex(p => p.identity === id);
                    if (pIdx !== -1) {
                        this.participants = this.participants.map((p, i) =>
                            i === pIdx
                                ? {
                                    ...p,
                                    handRaised: !!data.raised,
                                    handRaisedAt: data.raised
                                        ? (p.handRaisedAt || Number(data.raised_at || Date.now()))
                                        : null
                                }
                                : p
                        );
                    }
                } else if (data.type === this.workspaceEventTypes.PRESENTATION_STATE_REQUEST) {
                    if (this.isTeacher) {
                        this.broadcastFullState();
                    }
                } else if ([
                    this.workspaceEventTypes.PRESENTATION_OPEN,
                    this.workspaceEventTypes.PRESENTATION_PAGE,
                    this.workspaceEventTypes.PRESENTATION_STATE_RESPONSE
                ].includes(data.type)) {
                    if (Number(data.session_id) !== Number(this.sessionId)
                        || !this.senderIsTeacher(participant)
                        || Number(data.sequence || 0) <= this.presentationSequence) {
                        return;
                    }

                    this.presentationSequence = Number(data.sequence || 0);
                    let material = this.workspace?.materials?.find(
                        item => Number(item.id) === Number(data.material_id)
                    );

                    if (!material && data.material_type === this.whiteboardMaterialType) {
                        material = {
                            id: Number(data.material_id),
                            name: data.material_name || 'Bảng trắng',
                            type: this.whiteboardMaterialType
                        };
                        this.workspace.materials.push(material);
                    }

                    if (material?.type === this.whiteboardMaterialType
                        && Number(this.activeMaterialId) !== Number(material.id)) {
                        this.openWhiteboardMaterial(material, false, false);
                    } else if (material && Number(this.activeMaterialId) !== Number(material.id)) {
                        this.openWorkspaceMaterial(material, Number(data.page || 1), false, false);
                    } else if (material?.type === this.whiteboardMaterialType) {
                        this.currentPage = 1;
                        this.loadAnnotation(material.id, 1);
                    } else if (material) {
                        this.currentPage = Number(data.page || 1);
                        const rendered = window._activePdfDoc
                            ? this.renderPage(this.currentPage)
                            : this.renderPptxPage(this.currentPage);
                        Promise.resolve(rendered).then(() => this.loadAnnotation(material.id, this.currentPage));
                    }
                } else if (data.type === this.workspaceEventTypes.PRESENTATION_CLOSE) {
                    if (Number(data.session_id) !== Number(this.sessionId)
                        || !this.senderIsTeacher(participant)
                        || Number(data.sequence || 0) <= this.presentationSequence) {
                        return;
                    }

                    this.presentationSequence = Number(data.sequence || 0);
                    this.resetSlideState();
                } else if (data.type === this.workspaceEventTypes.ANNOTATION_ACTION_BEGIN) {
                    if (Number(data.session_id) !== Number(this.sessionId)
                        || Number(data.material_id) !== Number(this.activeMaterialId)
                        || Number(data.page) !== Number(this.currentPage)
                        || !this.senderCanAnnotate(participant)) {
                        return;
                    }

                    this.recordSharedAnnotationAction(
                        data.action_id,
                        Number(data.material_id),
                        Number(data.page)
                    );
                } else if (data.type === this.workspaceEventTypes.ANNOTATION_DELTA) {
                    if (Number(data.session_id) !== Number(this.sessionId)
                        || Number(data.material_id) !== Number(this.activeMaterialId)
                        || Number(data.page) !== Number(this.currentPage)
                        || !this.senderCanAnnotate(participant)) {
                        return;
                    }

                    this.recordSharedAnnotationAction(
                        data.action_id,
                        Number(data.material_id),
                        Number(data.page)
                    );
                    const shapes = Array.isArray(data.shapes)
                        ? data.shapes
                        : (data.shape ? [data.shape] : []);

                    if (shapes.length) {
                        this.drawingPaths.push(...shapes);
                        this.redrawDrawingCanvas();
                    }
                } else if (data.type === this.workspaceEventTypes.ANNOTATION_SNAPSHOT) {
                    if (Number(data.session_id) !== Number(this.sessionId)
                        || Number(data.material_id) !== Number(this.activeMaterialId)
                        || Number(data.page) !== Number(this.currentPage)
                        || !this.senderCanAnnotate(participant)) {
                        return;
                    }

                    this.applyAnnotation({
                        snapshot: data.snapshot || [],
                        revision: data.revision || 0
                    });
                } else if (data.type === this.workspaceEventTypes.ANNOTATION_REFRESH) {
                    if (Number(data.session_id) !== Number(this.sessionId)
                        || Number(data.material_id) !== Number(this.activeMaterialId)
                        || Number(data.page) !== Number(this.currentPage)
                        || !this.senderCanAnnotate(participant)) {
                        return;
                    }

                    this.recordSharedAnnotationAction(
                        data.action_id,
                        Number(data.material_id),
                        Number(data.page)
                    );
                    this.completeSharedAnnotationAction(
                        data.action_id,
                        Number(data.material_id),
                        Number(data.page)
                    );

                    if (Number(data.revision || 0) <= this.annotationRevision) {
                        return;
                    }

                    this.loadAnnotation(Number(data.material_id), Number(data.page));
                } else if (data.type === this.workspaceEventTypes.SHARED_NOTE_UPDATED) {
                    const revision = Number(data.revision || 0);

                    if (!this.senderIsTeacher(participant) || revision <= this.sharedNoteRevision) {
                        return;
                    }

                    this.sharedNoteRevision = revision;
                    const sharedEditor = document.getElementById('sharedNotesEditor');

                    if (sharedEditor) {
                        sharedEditor.innerHTML = data.content || '';
                    }
                } else if (data.type === 'room_ended_by_teacher') {
                    this.roomEnded = true;
                    this.showNotice('Giảng viên đã kết thúc buổi học cho tất cả mọi người.', 'error');
                    setTimeout(() => {
                        this.executeLeaveRedirect();
                    }, 2500);
                }
            } catch (e) {
                console.warn('[Data] Parse error:', e.message);
            }
        },

        // ——— Active speakers ———
        onSpeakersChanged(speakers) {
            const speakerIds = speakers.map(s => s.identity);
            this.participants.forEach(p => {
                p.isSpeaking = speakerIds.includes(p.identity);
            });
        },

        // ——— Slides System (local PDF/PPTX rendering + synchronized page state) ———
        async broadcastCurrentSlide() {
            if (!room || !this.activeMaterialId || !this.isTeacher) return;

            try {
                await this.persistPresentation(this.workspaceEventTypes.PRESENTATION_PAGE);
            } catch (error) {
                this.showNotice(error.message, 'error');
            }
        },

        async closeSlide() {
            await this.saveAnnotation();

            if (this.isTeacher) {
                await this.persistPresentation(this.workspaceEventTypes.PRESENTATION_CLOSE);
            }

            this.resetSlideState();
        },

        resetSlideState() {
            this.materialLoadSequence++;
            this.destroyActiveSlideRenderers();
            this.slideOpen = false;
            this.slideLoading = false;
            this.slideLoadingMessage = '';
            this.slideIsPresenter = false;
            this.pdfUrl = null;
            this.slideName = null;
            this.activeMaterialId = null;
            this.currentPage = 1;
            this.totalPages = 0;
            this.annotationRevision = 0;
            const canvas = document.getElementById('slideCanvas');
            if (canvas) {
                const ctx2d = canvas.getContext('2d');
                ctx2d.clearRect(0, 0, canvas.width, canvas.height);
            }
            this.drawingPaths = [];
            this.redrawDrawingCanvas();
        },

        destroyActiveSlideRenderers() {
            if (window._activePptxRenderer?.destroy) {
                window._activePptxRenderer.destroy();
            }

            if (window._activePdfDoc?.destroy) {
                window._activePdfDoc.destroy();
            }

            window._activePdfDoc = null;
            window._activePptxRenderer = null;
        },

        resizeSlide() {
            const canvas = document.getElementById('slideCanvas');
            const drawingCanvas = document.getElementById('drawingCanvas');
            const wrapper = document.getElementById('slideWrapper');
            if (!canvas || !wrapper) return;

            // Sync drawingCanvas internal resolution with slideCanvas
            if (drawingCanvas && (drawingCanvas.width !== canvas.width || drawingCanvas.height !== canvas.height)) {
                drawingCanvas.width = canvas.width;
                drawingCanvas.height = canvas.height;
                this.redrawDrawingCanvas();
            }

            const container = canvas.closest('.cr-slide-canvas');
            if (!container) return;

            wrapper.style.width = 'auto';
            wrapper.style.height = 'auto';

            this.$nextTick(() => {
                const containerW = container.clientWidth - 32;
                const containerH = container.clientHeight - 32;

                if (canvas.width > 0 && canvas.height > 0) {
                    const pageRatio = canvas.width / canvas.height;
                    let targetW = containerW;
                    let targetH = containerW / pageRatio;

                    if (targetH > containerH) {
                        targetH = containerH;
                        targetW = containerH * pageRatio;
                    }

                    wrapper.style.width = Math.round(targetW) + 'px';
                    wrapper.style.height = Math.round(targetH) + 'px';
                }
            });
        },

        async toggleSlide() {
            if (!this.isTeacher) {
                return;
            }

            if (this.slideOpen && this.slideIsPresenter) {
                await this.closeSlide();
            } else if (this.slideOpen && !this.slideIsPresenter) {
                console.log('⚠️ Someone else is already sharing a presentation.', 'warning');
            } else {
                if (this.mainTrack && !this.isScreenSharing) {
                    console.log('⚠️ Someone else is already sharing their screen.', 'warning');
                    return;
                }
                if (this.isScreenSharing) {
                    await this.toggleScreenShare();
                }

                try {
                    this.workspace = await this.workspaceRequest('/whiteboard', {
                        method: 'POST'
                    });
                    const material = this.workspace.materials.find(
                        item => item.type === this.whiteboardMaterialType
                    );

                    if (!material) {
                        throw new Error('Không thể chuẩn bị bảng trắng.');
                    }

                    await this.openWhiteboardMaterial(material, true, true);
                } catch (error) {
                    this.showNotice(error.message, 'error');
                }
            }
        },

        async renderPage(num) {
            if (!window._activePdfDoc || num < 1 || num > this.totalPages) {
                return;
            }

            try {
                const page = await window._activePdfDoc.getPage(num);
                const canvas = document.getElementById('slideCanvas');
                if (!canvas) throw new Error('Không tìm thấy thẻ canvas HTML');

                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                const viewport = page.getViewport({ scale: 1.5 });
                canvas.width = viewport.width;
                canvas.height = viewport.height;

                await page.render({ canvasContext: ctx, viewport }).promise;
                this.resizeSlide();
            } catch (e) {
                console.error('PDF render error:', e);
            }
        },

        // --- Whiteboard & Drawing System ---
        annotationHistoryKey() {
            return this.activeMaterialId + ':' + this.currentPage;
        },

        createAnnotationActionId() {
            if (window.crypto?.randomUUID) {
                return window.crypto.randomUUID();
            }

            return this.userIdentity + '-' + Date.now() + '-' + Math.random().toString(16).slice(2);
        },

        beginAnnotationAction() {
            if (!this.activeMaterialId) {
                return;
            }

            this.annotationActionId = this.createAnnotationActionId();
            this.annotationActionSnapshot = this.isTeacher
                ? JSON.parse(JSON.stringify(this.drawingPaths))
                : null;
            this.annotationActionRecorded = false;
            this.annotationActionPublished = false;
        },

        recordAnnotationAction() {
            if (!this.annotationActionId) {
                return;
            }

            if (!this.annotationActionPublished) {
                this.publishWorkspaceEvent(this.workspaceEventTypes.ANNOTATION_ACTION_BEGIN, {
                    action_id: this.annotationActionId
                }, true);
                this.annotationActionPublished = true;
            }

            if (!this.annotationActionRecorded) {
                if (this.isTeacher && this.annotationActionSnapshot) {
                    this.recordSharedAnnotationAction(
                        this.annotationActionId,
                        this.activeMaterialId,
                        this.currentPage,
                        this.annotationActionSnapshot
                    );
                }

                this.annotationActionRecorded = true;
            }
        },

        recordSharedAnnotationAction(actionId, materialId, page, snapshot = null) {
            if (!this.isTeacher
                || !actionId
                || Number(materialId) !== Number(this.activeMaterialId)
                || Number(page) !== Number(this.currentPage)) {
                return;
            }

            const key = materialId + ':' + page;
            const history = [...(this.annotationHistory[key] || [])];

            if (history.some(entry => entry.actionId === actionId)) {
                return;
            }

            history.push({
                actionId,
                complete: false,
                snapshot: JSON.parse(JSON.stringify(snapshot || this.drawingPaths))
            });

            if (history.length > CLASSROOM_ANNOTATION_HISTORY_LIMIT) {
                history.shift();
            }

            this.annotationHistory = {
                ...this.annotationHistory,
                [key]: history
            };
        },

        completeSharedAnnotationAction(actionId, materialId, page) {
            if (!this.isTeacher || !actionId) {
                return;
            }

            const key = materialId + ':' + page;
            const history = [...(this.annotationHistory[key] || [])];
            const actionIndex = history.findIndex(entry => entry.actionId === actionId);

            if (actionIndex === -1 || history[actionIndex].complete) {
                return;
            }

            history[actionIndex] = {
                ...history[actionIndex],
                complete: true
            };
            this.annotationHistory = {
                ...this.annotationHistory,
                [key]: history
            };
        },

        endAnnotationAction() {
            this.annotationActionId = null;
            this.annotationActionSnapshot = null;
            this.annotationActionRecorded = false;
            this.annotationActionPublished = false;
        },

        completeAnnotationAction() {
            if (!this.annotationActionRecorded) {
                this.endAnnotationAction();
                return;
            }

            this.flushAnnotationDeltas();
            this.saveAnnotation();
            this.endAnnotationAction();
        },

        canUndoAnnotation() {
            if (!this.isTeacher || !this.activeMaterialId) {
                return false;
            }

            const history = this.annotationHistory[this.annotationHistoryKey()] || [];
            const latestAction = history[history.length - 1];

            return !!latestAction?.complete;
        },

        undoAnnotation() {
            if (!this.canUndoAnnotation()) {
                return;
            }

            const key = this.annotationHistoryKey();
            const history = [...this.annotationHistory[key]];
            const previousAction = history.pop();

            this.annotationHistory = {
                ...this.annotationHistory,
                [key]: history
            };
            this.isDrawing = false;
            this.endAnnotationAction();
            this.annotationDeltaQueue = [];
            this.annotationDeltaActionId = null;

            if (this.annotationDeltaFrame) {
                cancelAnimationFrame(this.annotationDeltaFrame);
                this.annotationDeltaFrame = null;
            }

            this.drawingPaths = JSON.parse(JSON.stringify(previousAction.snapshot));
            this.redrawDrawingCanvas();
            this.broadcastAllDrawingPaths();
        },

        setDrawingTool(tool) {
            this.drawingTool = tool;
        },

        onDrawingMouseDown(event) {
            if (!this.canAnnotate) return;
            const canvas = document.getElementById('drawingCanvas');
            if (!canvas) return;
            const rect = canvas.getBoundingClientRect();

            if (event.pointerId && canvas.setPointerCapture) {
                canvas.setPointerCapture(event.pointerId);
            }

            this.beginAnnotationAction();

            if (this.drawingTool === 'eraser') {
                this.isDrawing = true;
                const mx = this.relativeCoordinate(event.clientX, rect.left, rect.width);
                const my = this.relativeCoordinate(event.clientY, rect.top, rect.height);

                const originalLength = this.drawingPaths.length;
                const remainingPaths = this.drawingPaths.filter(p => !this.isPointNearPath(mx, my, p));

                if (remainingPaths.length !== originalLength) {
                    this.recordAnnotationAction();
                    this.drawingPaths = remainingPaths;
                    this.redrawDrawingCanvas();
                    this.broadcastAllDrawingPaths();
                }
                return;
            }

            this.isDrawing = true;
            this.drawStartX = this.relativeCoordinate(event.clientX, rect.left, rect.width);
            this.drawStartY = this.relativeCoordinate(event.clientY, rect.top, rect.height);
            this.lastDrawX = this.drawStartX;
            this.lastDrawY = this.drawStartY;

            if (this.drawingTool === 'text') {
                this.isDrawing = false;

                const existingInput = document.getElementById('active-wb-text-input');
                if (existingInput) {
                    existingInput.blur();
                    return;
                }

                const wrapper = document.getElementById('slideWrapper');
                if (!wrapper) {
                    this.endAnnotationAction();

                    return;
                }

                const clickX = event.clientX - rect.left;
                const clickY = event.clientY - rect.top;
                const textFontFamily = this.resolveTextFontFamily(this.textFontFamily);
                const textFontStack = this.resolveTextFontStack(textFontFamily);
                const textFontSize = this.resolveTextFontSize(this.textFontSize);

                const input = document.createElement('input');
                input.id = 'active-wb-text-input';
                input.type = 'text';
                input.placeholder = 'Nhập chữ...';

                input.style.position = 'absolute';
                input.style.left = clickX + 'px';
                input.style.top = (clickY - textFontSize) + 'px';
                input.style.background = 'rgba(15, 23, 42, 0.9)';
                input.style.color = this.drawingColor;
                input.style.fontFamily = textFontStack;
                input.style.fontSize = textFontSize + 'px';
                input.style.border = '1px dashed ' + this.drawingColor;
                input.style.borderRadius = '4px';
                input.style.padding = '2px 6px';
                input.style.outline = 'none';
                input.style.zIndex = '1000';
                input.style.minWidth = '120px';
                input.style.boxShadow = '0 4px 12px rgba(0,0,0,0.5)';

                wrapper.appendChild(input);

                setTimeout(() => input.focus(), 50);

                // Keep track of percentage coordinates for final path
                const pathX = this.drawStartX;
                const pathY = this.drawStartY;
                const textColor = this.drawingColor;

                let textFinalized = false;
                const submitText = () => {
                    if (textFinalized) {
                        return;
                    }

                    textFinalized = true;
                    const val = input.value.trim();
                    if (val) {
                        const newPath = {
                            shape: 'text',
                            text: val,
                            x: pathX,
                            y: pathY,
                            color: textColor,
                            font_family: textFontFamily,
                            font_size: textFontSize
                        };
                        this.recordAnnotationAction();
                        this.drawingPaths.push(newPath);
                        this.redrawDrawingCanvas();
                        this.broadcastDrawingShape(newPath);
                    }
                    input.remove();
                    this.completeAnnotationAction();
                };

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        submitText();
                    } else if (e.key === 'Escape') {
                        textFinalized = true;
                        input.remove();
                        this.endAnnotationAction();
                    }
                });

                input.addEventListener('blur', () => {
                    setTimeout(() => {
                        submitText();
                    }, 150);
                });
            }
        },

        onDrawingMouseMove(event) {
            this.sendCursor(event);

            if (!this.isDrawing || !this.canAnnotate) return;
            const canvas = document.getElementById('drawingCanvas');
            if (!canvas) return;
            const rect = canvas.getBoundingClientRect();
            const currentX = this.relativeCoordinate(event.clientX, rect.left, rect.width);
            const currentY = this.relativeCoordinate(event.clientY, rect.top, rect.height);

            if (this.drawingTool === 'eraser') {
                const originalLength = this.drawingPaths.length;
                const remainingPaths = this.drawingPaths.filter(p => !this.isPointNearPath(currentX, currentY, p));

                if (remainingPaths.length !== originalLength) {
                    this.recordAnnotationAction();
                    this.drawingPaths = remainingPaths;
                    this.redrawDrawingCanvas();
                    this.broadcastAllDrawingPaths();
                }
                return;
            }

            if (this.drawingTool === 'pen') {
                const newStroke = {
                    shape: 'pen',
                    x0: this.lastDrawX, y0: this.lastDrawY,
                    x1: currentX, y1: currentY,
                    color: this.drawingColor,
                    width: this.drawingWidth
                };
                this.recordAnnotationAction();
                this.drawingPaths.push(newStroke);
                this.redrawDrawingCanvas();
                this.broadcastDrawingShape(newStroke);

                this.lastDrawX = currentX;
                this.lastDrawY = currentY;
            } else if (['rect', 'circle', 'arrow'].includes(this.drawingTool)) {
                    this.redrawDrawingCanvas();
                const ctx = canvas.getContext('2d');
                ctx.strokeStyle = this.drawingColor;
                ctx.lineWidth = this.drawingWidth;
                ctx.fillStyle = this.drawingColor;
                ctx.beginPath();

                const x0 = this.drawStartX * canvas.width;
                const y0 = this.drawStartY * canvas.height;
                const x1 = currentX * canvas.width;
                const y1 = currentY * canvas.height;

                if (this.drawingTool === 'rect') {
                    ctx.strokeRect(x0, y0, x1 - x0, y1 - y0);
                } else if (this.drawingTool === 'circle') {
                    const r = Math.sqrt((x1 - x0) * (x1 - x0) + (y1 - y0) * (y1 - y0));
                    ctx.arc(x0, y0, r, 0, 2 * Math.PI);
                    ctx.stroke();
                } else if (this.drawingTool === 'arrow') {
                    this.drawArrowOnCtx(ctx, x0, y0, x1, y1);
                }
            }
        },

        onDrawingMouseUp(event) {
            if (!this.isDrawing || !this.canAnnotate) return;
            this.isDrawing = false;
            if (this.drawingTool === 'eraser') {
                this.completeAnnotationAction();
                return;
            }

            const canvas = document.getElementById('drawingCanvas');
            if (!canvas) {
                this.endAnnotationAction();
                return;
            }
            const rect = canvas.getBoundingClientRect();
            const currentX = this.relativeCoordinate(event.clientX, rect.left, rect.width);
            const currentY = this.relativeCoordinate(event.clientY, rect.top, rect.height);

            if (['rect', 'circle', 'arrow'].includes(this.drawingTool)) {
                const newShape = {
                    shape: this.drawingTool,
                    x0: this.drawStartX, y0: this.drawStartY,
                    x1: currentX, y1: currentY,
                    color: this.drawingColor,
                    width: this.drawingWidth
                };
                this.recordAnnotationAction();
                this.drawingPaths.push(newShape);
                this.redrawDrawingCanvas();
                this.broadcastDrawingShape(newShape);
            }

            this.completeAnnotationAction();
        },

        drawArrowOnCtx(ctx, x0, y0, x1, y1) {
            const deltaX = x1 - x0;
            const deltaY = y1 - y0;
            const arrowLength = Math.hypot(deltaX, deltaY);

            if (arrowLength === 0) {
                return;
            }

            const directionX = deltaX / arrowLength;
            const directionY = deltaY / arrowLength;
            const scaledHeadLength = Math.max(
                CLASSROOM_ARROW_HEAD_MIN_LENGTH,
                ctx.lineWidth * CLASSROOM_ARROW_HEAD_STROKE_RATIO
            );
            const headLength = Math.min(scaledHeadLength, arrowLength * 0.6);
            const headHalfWidth = Math.max(headLength * 0.45, ctx.lineWidth);
            const baseX = x1 - headLength * directionX;
            const baseY = y1 - headLength * directionY;
            const shaftOverlap = Math.min(ctx.lineWidth / 2, headLength / 3);
            const shaftEndX = baseX + shaftOverlap * directionX;
            const shaftEndY = baseY + shaftOverlap * directionY;
            const perpendicularX = -directionY;
            const perpendicularY = directionX;

            ctx.moveTo(x0, y0);
            ctx.lineTo(shaftEndX, shaftEndY);
            ctx.stroke();

            ctx.beginPath();
            ctx.moveTo(x1, y1);
            ctx.lineTo(
                baseX + headHalfWidth * perpendicularX,
                baseY + headHalfWidth * perpendicularY
            );
            ctx.lineTo(
                baseX - headHalfWidth * perpendicularX,
                baseY - headHalfWidth * perpendicularY
            );
            ctx.closePath();
            ctx.fill();
        },

        resolveTextFontFamily(fontFamily) {
            return Object.prototype.hasOwnProperty.call(CLASSROOM_TEXT_FONT_STACKS, fontFamily)
                ? fontFamily
                : 'Arial';
        },

        resolveTextFontStack(fontFamily) {
            return CLASSROOM_TEXT_FONT_STACKS[this.resolveTextFontFamily(fontFamily)];
        },

        resolveTextFontSize(fontSize) {
            return Math.max(
                CLASSROOM_TEXT_FONT_SIZE_MIN,
                Math.min(CLASSROOM_TEXT_FONT_SIZE_MAX, Number(fontSize) || 16)
            );
        },

        redrawDrawingCanvas() {
            const canvas = document.getElementById('drawingCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            this.drawingPaths.forEach(p => {
                ctx.strokeStyle = p.color;
                ctx.lineWidth = p.width;
                ctx.fillStyle = p.color;
                ctx.beginPath();

                const x0 = p.x0 * canvas.width;
                const y0 = p.y0 * canvas.height;
                const x1 = p.x1 * canvas.width;
                const y1 = p.y1 * canvas.height;

                if (p.shape === 'pen') {
                    ctx.moveTo(x0, y0);
                    ctx.lineTo(x1, y1);
                    ctx.stroke();
                } else if (p.shape === 'rect') {
                    ctx.strokeRect(x0, y0, x1 - x0, y1 - y0);
                } else if (p.shape === 'circle') {
                    const r = Math.sqrt((x1 - x0) * (x1 - x0) + (y1 - y0) * (y1 - y0));
                    ctx.arc(x0, y0, r, 0, 2 * Math.PI);
                    ctx.stroke();
                } else if (p.shape === 'arrow') {
                    this.drawArrowOnCtx(ctx, x0, y0, x1, y1);
                } else if (p.shape === 'text') {
                    const fontFamily = this.resolveTextFontFamily(p.font_family);
                    const fontStack = this.resolveTextFontStack(fontFamily);
                    const fontSize = this.resolveTextFontSize(p.font_size);
                    ctx.font = fontSize + 'px ' + fontStack;
                    ctx.fillText(p.text, p.x * canvas.width, p.y * canvas.height);
                }
            });
        },

        broadcastDrawingShape(shape) {
            if (this.annotationDeltaQueue.length === 0) {
                this.annotationDeltaActionId = this.annotationActionId;
            }

            this.annotationDeltaQueue.push(shape);

            if (!this.annotationDeltaFrame) {
                this.annotationDeltaFrame = requestAnimationFrame(() => {
                    this.flushAnnotationDeltas();
                });
            }

            this.scheduleAnnotationSave();
        },

        flushAnnotationDeltas() {
            if (this.annotationDeltaFrame) {
                cancelAnimationFrame(this.annotationDeltaFrame);
                this.annotationDeltaFrame = null;
            }

            if (this.annotationDeltaQueue.length === 0) {
                this.annotationDeltaActionId = null;
                return;
            }

            this.publishWorkspaceEvent(this.workspaceEventTypes.ANNOTATION_DELTA, {
                action_id: this.annotationDeltaActionId,
                shapes: this.annotationDeltaQueue.splice(0)
            }, true);
            this.annotationDeltaActionId = null;
        },

        broadcastAllDrawingPaths() {
            this.scheduleAnnotationSave(120);
        },

        relativeCoordinate(position, offset, size) {
            return Math.max(0, Math.min(1, (position - offset) / size));
        },

        isPointNearPath(mx, my, p) {
            const tolerance = 0.025;

            if (p.shape === 'pen' || p.shape === 'arrow') {
                return this.distToSegment(mx, my, p.x0, p.y0, p.x1, p.y1) < tolerance;
            }
            if (p.shape === 'rect') {
                // Check if near any of the 4 borders
                const d1 = this.distToSegment(mx, my, p.x0, p.y0, p.x1, p.y0);
                const d2 = this.distToSegment(mx, my, p.x1, p.y0, p.x1, p.y1);
                const d3 = this.distToSegment(mx, my, p.x1, p.y1, p.x0, p.y1);
                const d4 = this.distToSegment(mx, my, p.x0, p.y1, p.x0, p.y0);
                return Math.min(d1, d2, d3, d4) < tolerance;
            }
            if (p.shape === 'circle') {
                const r = Math.sqrt((p.x1 - p.x0)*(p.x1 - p.x0) + (p.y1 - p.y0)*(p.y1 - p.y0));
                const distToCenter = Math.hypot(mx - p.x0, my - p.y0);
                return Math.abs(distToCenter - r) < tolerance;
            }
            if (p.shape === 'text') {
                return Math.hypot(mx - p.x, my - p.y) < tolerance * 2;
            }
            return false;
        },

        distToSegment(x, y, x0, y0, x1, y1) {
            const dx = x1 - x0;
            const dy = y1 - y0;
            if (dx === 0 && dy === 0) return Math.hypot(x - x0, y - y0);
            let t = ((x - x0) * dx + (y - y0) * dy) / (dx * dx + dy * dy);
            t = Math.max(0, Math.min(1, t));
            return Math.hypot(x - (x0 + t * dx), y - (y0 + t * dy));
        },

        clearLocalAndRemoteDrawing() {
            if (!this.canAnnotate || this.drawingPaths.length === 0) return;

            this.beginAnnotationAction();
            this.recordAnnotationAction();
            this.drawingPaths = [];
            this.redrawDrawingCanvas();
            this.broadcastAllDrawingPaths();
            this.completeAnnotationAction();
        },

        async renderPptxPage(num) {
            const canvas = document.getElementById('slideCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');

            try {
                if (window._activePptxRenderer && num <= this.totalPages) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    await window._activePptxRenderer.renderSlide(num - 1, canvas);
                    this.resizeSlide();
                } else {
                    ctx.fillStyle = '#1e293b';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.fillStyle = '#ffffff';
                    ctx.font = '24px sans-serif';
                    ctx.fillText('Slide ' + num + ' (Đang kết xuất PPTX...)', 100, 200);
                }
            } catch (err) {
                console.warn('PPTX Render slide error:', err);
                ctx.fillStyle = '#1e293b';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#ffffff';
                ctx.font = '24px sans-serif';
                ctx.fillText('Slide ' + num + ' - ' + this.slideName, 100, 200);
            }
        },

        // --- Rich-Text Notes System ---
        formatNote(command, scope) {
            const editor = document.getElementById(scope === 'shared'
                ? 'sharedNotesEditor'
                : 'personalNotesEditor');

            if (!editor || (scope === 'shared' && !this.isTeacher)) {
                return;
            }

            editor.focus();
            document.execCommand(command, false, null);
            this.scheduleNoteSave(scope);
        },

        async downloadNotes() {
            const personalEditor = document.getElementById('personalNotesEditor');
            const sharedEditor = document.getElementById('sharedNotesEditor');

            if (!personalEditor || !sharedEditor) {
                this.showNotice('Không tìm thấy nội dung ghi chú để tải xuống.', 'error');

                return;
            }

            const normalizeText = editor => (editor.innerText || editor.textContent || '')
                .replace(/\u00a0/g, ' ')
                .replace(/\r?\n{3,}/g, '\n\n')
                .trim();
            const personalText = normalizeText(personalEditor);
            const sharedText = normalizeText(sharedEditor);

            if (!personalText && !sharedText) {
                this.showNotice('Ghi chú cá nhân và ghi chú chung đang trống.', 'error');

                return;
            }

            try {
                await this.saveNote('personal');

                if (this.isTeacher) {
                    await this.saveNote('shared');
                }

                const content = [
                    'GHI CHÚ BUỔI HỌC ' + this.sessionId,
                    '',
                    '=== GHI CHÚ CÁ NHÂN ===',
                    personalText || '(Không có nội dung)',
                    '',
                    '=== GHI CHÚ CHUNG CỦA LỚP ===',
                    sharedText || '(Không có nội dung)'
                ].join('\n');
                const blob = new Blob(['\uFEFF' + content], { type: 'text/plain;charset=utf-8' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'Ghi_chu_buoi_hoc_' + this.sessionId + '.txt';
                link.style.display = 'none';
                document.body.appendChild(link);
                link.click();
                link.remove();

                setTimeout(() => URL.revokeObjectURL(url), 1000);
                this.showNotice('Đã tải ghi chú buổi học.', 'info');
            } catch (error) {
                this.showNotice('Không thể tải ghi chú. Vui lòng thử lại.', 'error');
            }
        },

        async prevSlide() {
            if (this.currentPage > 1) {
                await this.saveAnnotation();
                this.currentPage--;
                if (window._activePdfDoc) {
                    await this.renderPage(this.currentPage);
                } else if (window._activePptxRenderer) {
                    await this.renderPptxPage(this.currentPage);
                }
                await this.loadAnnotation(this.activeMaterialId, this.currentPage);
                await this.broadcastCurrentSlide();
            }
        },

        async nextSlide() {
            if (this.currentPage < this.totalPages) {
                await this.saveAnnotation();
                this.currentPage++;
                if (window._activePdfDoc) {
                    await this.renderPage(this.currentPage);
                } else if (window._activePptxRenderer) {
                    await this.renderPptxPage(this.currentPage);
                }
                await this.loadAnnotation(this.activeMaterialId, this.currentPage);
                await this.broadcastCurrentSlide();
            }
        },

        presenceUrl(eventName) {
            const ctx = @json($portalContext ?? 'admin');

            if (ctx === 'gv') {
                return `/gv/center/classroom/${this.sessionId}/${eventName}`;
            }

            if (ctx === 'sv') {
                const hvBase = @json(config('app.is_center') ? '/hoc-vien' : '/sv/center');

                return `${hvBase}/classroom/${this.sessionId}/${eventName}`;
            }

            return null;
        },

        lifecycleUrl(action) {
            const ctx = @json($portalContext ?? 'admin');

            if (ctx === 'gv') {
                return `/gv/center/classroom/${this.sessionId}/${action}`;
            }

            if (ctx === 'sv') {
                const hvBase = @json(config('app.is_center') ? '/hoc-vien' : '/sv/center');

                return `${hvBase}/classroom/${this.sessionId}/${action}`;
            }

            return `/admincp/center/classroom/${this.sessionId}/${action}`;
        },

        async refreshAccessToken() {
            const url = this.lifecycleUrl('token');

            if (!url) {
                return false;
            }

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({})
                });
                const data = await res.json();

                if (!res.ok || !data.ok || !data.token) {
                    const message = data.error || 'Không thể làm mới token truy cập phòng học.';
                    this.showNotice(message, 'error');

                    if (res.status === 403 || res.status === 400) {
                        this.roomEnded = true;
                    }

                    return false;
                }

                this.token = data.token;
                this.wsUrl = data.ws_url || this.wsUrl;
                this.roomName = data.room_name || this.roomName;
                this.roomEnded = data.room_status === 'ended';

                return true;
            } catch (e) {
                console.warn('[Token] Refresh failed:', e);

                return false;
            }
        },

        async markParticipantJoined() {
            if (this.isRecordingBot || this.participantPresenceJoined) return;

            const url = this.presenceUrl('joined');
            if (!url) return;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({})
                });

                if (res.ok) {
                    this.teacherPresenceJoined = true;
                    this.teacherPresenceLeft = false;
                    this.participantPresenceJoined = true;
                    this.participantPresenceLeft = false;
                }
            } catch (e) {
                console.warn('[Presence] Unable to mark participant joined:', e);
            }
        },

        async markParticipantLeft() {
            if (this.isRecordingBot || this.participantPresenceLeft) return;

            const url = this.presenceUrl('left');
            if (!url) return;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({})
                });

                if (res.ok) {
                    this.teacherPresenceLeft = true;
                    this.participantPresenceLeft = true;
                }
            } catch (e) {
                console.warn('[Presence] Unable to mark participant left:', e);
            }
        },

        sendPresenceBeacon(eventName) {
            if (eventName !== 'left' || this.isRecordingBot || this.participantPresenceLeft) return;

            const url = this.presenceUrl('left');
            if (!url) return;

            const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const data = new FormData();
            data.append('_token', token);

            if (navigator.sendBeacon && navigator.sendBeacon(url, data)) {
                this.teacherPresenceLeft = true;
                this.participantPresenceLeft = true;
            }
        },

        // ——— Leave ———
        async leaveRoom() {
            if (this.canManageRoom) {
                this.showEndCallModal = true;
            } else {
                this.executeLeaveRedirect();
            }
        },

        async executeOnlyLeave() {
            this.showEndCallModal = false;

            if (this.isClientRecording) {
                this.shouldRedirectAfterUpload = true;
                await this.stopClientRecording();
                return;
            }

            if (this.isUploadingRecording) {
                console.log('⏳ Uploading recording. You will automatically leave once complete.', 'info');
                this.shouldRedirectAfterUpload = true;
                return;
            }

            this.executeLeaveRedirect();
        },

        async executeEndCallForAll() {
            if (this.isClientRecording) {
                console.warn('Cannot end call for all while recording is active.');
                return;
            }
            this.showEndCallModal = false;

            const endUrl = this.lifecycleUrl('end');

            if (endUrl) {
                try {
                    const res = await fetch(endUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({})
                    });
                    const data = await res.json();

                    if (!res.ok || !data.ok) {
                        this.showNotice(data.error || 'Không thể kết thúc buổi học.', 'error');

                        return;
                    }

                    this.roomEnded = true;
                    this.showNotice(data.message || 'Buổi học đã kết thúc cho tất cả mọi người.', 'info');
                } catch (e) {
                    this.showNotice('Không thể kết thúc buổi học. Vui lòng thử lại.', 'error');

                    return;
                }
            }

            if (room) {
                const msg = { type: 'room_ended_by_teacher' };
                const encoder = new TextEncoder();
                try {
                    room.localParticipant.publishData(encoder.encode(JSON.stringify(msg)), { reliable: true });
                } catch (err) {
                    console.error('Failed to broadcast room end signal:', err);
                }
            }

            if (this.isClientRecording) {
                this.shouldRedirectAfterUpload = true;
                await this.stopClientRecording();
                return;
            }

            if (this.isUploadingRecording) {
                console.log('⏳ Uploading recording. You will automatically leave once complete.', 'info');
                this.shouldRedirectAfterUpload = true;
                return;
            }

            this.executeLeaveRedirect();
        },

        async executeLeaveRedirect() {
            this.isLeaving = true;
            await this.markParticipantLeft();

            if (room) {
                try {
                    console.log('[LeaveRoom] Disconnecting from LiveKit...');
                    await room.disconnect();
                } catch(e) {
                    console.error('[LeaveRoom] Disconnect error:', e);
                }
            }

            const ctx = @json($portalContext ?? 'admin');
            if (ctx === 'gv') {
                window.location.href = '/gv/center';
            } else if (ctx === 'sv') {
                const hvBase = @json(config('app.is_center') ? '/hoc-vien' : '/sv/center');
                window.location.href = hvBase + '/hoc-tap';
            } else {
                window.location.href = '/admincp/center/online/lich';
            }
        },

        onDisconnected(reason) {
            console.warn('❌ Disconnected from room. ICE failed or server closed connection.');
            if (this.isLeaving || this.roomEnded) {
                if (this.roomEnded && !this.isLeaving) {
                    this.showNotice('Buổi học đã kết thúc. Bạn sẽ được chuyển về trang trước.', 'error');
                    setTimeout(() => this.executeLeaveRedirect(), 2500);
                }

                return;
            }

            if (reason === LivekitClient.DisconnectReason.PARTICIPANT_REMOVED) {
                this.isLeaving = true;
                this.showNotice('Bạn đã được mời khỏi phòng học.', 'error');
                setTimeout(() => this.executeLeaveRedirect(), 1200);

                return;
            }
            this.camEnabled = false;
            this.micEnabled = false;
            this.participants = [];
            clearInterval(this.screenShareHeartbeatTimer);
            this.screenShareHeartbeatTimer = null;

            if (this.isScreenSharing) {
                this.stopLocalScreenShare();
            }

            setTimeout(async () => {
                if (this.isLeaving || this.roomEnded) {
                    return;
                }

                if (!room || room.state !== 'disconnected') {
                    return;
                }

                this.reconnecting = true;
                const refreshed = await this.refreshAccessToken();

                if (!refreshed || this.roomEnded) {
                    this.reconnecting = false;
                    this.showNotice('Buổi học đã kết thúc hoặc quyền truy cập bị từ chối.', 'error');
                    setTimeout(() => this.executeLeaveRedirect(), 2500);

                    return;
                }

                room.connect(this.wsUrl, this.token).then(() => {
                    this.reconnecting = false;
                    this.camEnabled = false;
                    this.micEnabled = false;

                    if (!this.isRecordingBot) {
                        this.initModeration();
                    }

                    room.remoteParticipants.forEach(participant => {
                        this.onParticipantJoined(participant);
                        this.syncParticipantPublications(participant, true);
                    });
                }).catch(e => {
                    this.reconnecting = false;
                    console.error('Auto-reconnect failed', e);
                    this.showNotice('Không thể kết nối lại phòng học.', 'error');
                });
            }, 3000);
        },

        initWatermark() {
            const wm = document.getElementById('lrnWatermark');
            if (!wm) return;
            const container = document.getElementById('mainVideo');
            if (!container) return;

            let wmInterval = null;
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
            setInterval(moveWatermark, 6000);
        },

        startRecTimer() {
            if (this.recInterval) clearInterval(this.recInterval);
            if (!this.recStartTime) {
                this.recStartTime = Date.now();
            }
            this.recInterval = setInterval(() => {
                const seconds = Math.floor((Date.now() - this.recStartTime) / 1000);
                const h = Math.floor(seconds / 3600);
                const m = Math.floor((seconds % 3600) / 60);
                const s = seconds % 60;
                this.recTime = (h > 0 ? [h, m, s] : [m, s])
                    .map(v => v < 10 ? '0' + v : v)
                    .join(':');
            }, 1000);
        },

        stopRecTimer() {
            if (this.recInterval) clearInterval(this.recInterval);
            this.recInterval = null;
            this.recStartTime = null;
            this.recTime = '00:00';
        },

        handleMetadataUpdate(metadata) {
            if (!metadata) {
                return;
            }

            try {
                const data = JSON.parse(metadata);
                if (data && typeof data.recording !== 'undefined') {
                    const newState = !!data.recording;
                    if (newState !== this.isRecording) {
                        this.isRecording = newState;
                        if (this.isRecording) {
                            this.startRecTimer();
                        } else {
                            this.stopRecTimer();
                        }
                    }
                }
            } catch (e) {
                console.warn('[Metadata] Parse error:', e);
            }
        },

        // --- Client-side Recording System ---
        toggleRecording() {
            if (!this.isTeacher) {
                console.log('⚠️ Only the teacher is authorized to record this session.', 'warning');
                return;
            }
            if (this.isClientRecording) {
                this.showStopRecordModal = true;
            } else {
                this.showConfirmRecordModal = true;
            }
        },

        async startClientRecording() {
            if (this.isClientRecording) return;

            try {

                const screenStream = await navigator.mediaDevices.getDisplayMedia({
                    preferCurrentTab: true,
                    selfBrowserSurface: "include",
                    systemAudio: "include",
                    video: {
                        displaySurface: "browser",
                        width: { ideal: 1920 },
                        height: { ideal: 1080 },
                        frameRate: { ideal: 24 }
                    },
                    audio: {
                        echoCancellation: true,
                        noiseSuppression: true
                    }
                });

                let micStream = null;
                try {
                    micStream = await navigator.mediaDevices.getUserMedia({
                        audio: {
                            echoCancellation: true,
                            noiseSuppression: true,
                            autoGainControl: true
                        }
                    });
                } catch (micErr) {
                    console.warn("Failed to get microphone stream for recording:", micErr);
                    console.log("⚠️ Cannot connect microphone for recording. Please grant microphone access.", "warning");
                }

                this.clientAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
                this.clientAudioDest = this.clientAudioCtx.createMediaStreamDestination();

                if (screenStream.getAudioTracks().length > 0) {
                    const screenAudioSource = this.clientAudioCtx.createMediaStreamSource(new MediaStream([screenStream.getAudioTracks()[0]]));
                    screenAudioSource.connect(this.clientAudioDest);
                }

                if (micStream && micStream.getAudioTracks().length > 0) {
                    const micSource = this.clientAudioCtx.createMediaStreamSource(micStream);
                    micSource.connect(this.clientAudioDest);
                }

                room.remoteParticipants.forEach(participant => {
                    participant.getTrackPublications().forEach(pub => {
                        if (pub.track && pub.track.kind === 'audio') {
                            try {
                                const remoteStream = new MediaStream([pub.track.mediaStreamTrack]);
                                const source = this.clientAudioCtx.createMediaStreamSource(remoteStream);
                                source.connect(this.clientAudioDest);
                            } catch (err) {
                                console.warn('Failed to mix remote audio track:', err);
                            }
                        }
                    });
                });

                const recordTracks = [];
                if (screenStream.getVideoTracks().length > 0) {
                    recordTracks.push(screenStream.getVideoTracks()[0]);
                }
                if (this.clientAudioDest.stream.getAudioTracks().length > 0) {
                    recordTracks.push(this.clientAudioDest.stream.getAudioTracks()[0]);
                }

                const recordStream = new MediaStream(recordTracks);

                let options = { mimeType: 'video/webm;codecs=vp9,opus' };
                if (!MediaRecorder.isTypeSupported(options.mimeType)) {
                    options = { mimeType: 'video/webm;codecs=vp8,opus' };
                }
                if (!MediaRecorder.isTypeSupported(options.mimeType)) {
                    options = { mimeType: 'video/webm' };
                }
                if (!MediaRecorder.isTypeSupported(options.mimeType)) {
                    options = { mimeType: 'video/mp4' };
                }

                this.clientMediaRecorder = new MediaRecorder(recordStream, options);
                this.clientRecordedChunks = [];

                this.clientMediaRecorder.ondataavailable = (event) => {
                    if (event.data && event.data.size > 0) {
                        this.clientRecordedChunks.push(event.data);
                    }
                };

                this.clientMediaRecorder.onstop = () => {
                    screenStream.getTracks().forEach(track => track.stop());
                    if (micStream) {
                        micStream.getTracks().forEach(track => track.stop());
                    }

                    this.uploadClientRecording();
                };

                this.clientScreenStream = screenStream;

                screenStream.getVideoTracks()[0].onended = () => {
                    if (this.isClientRecording) {
                        this.stopClientRecording();
                    }
                };

                this.clientMediaRecorder.start(1000);
                this.isClientRecording = true;
                this.clientRecStartTime = Date.now();
                this.isRecording = true;
                this.startRecTimer();

                await this.updateRecordingMetadataOnServer(true);

            } catch (err) {
                console.error('Failed to start client-side recording:', err);
                this.isClientRecording = false;
                this.isRecording = false;
                this.stopRecTimer();
            }
        },

        async stopClientRecording() {
            if (!this.isClientRecording) return;

            this.isClientRecording = false;
            this.isRecording = false;
            this.stopRecTimer();

            await this.updateRecordingMetadataOnServer(false);

            if (this.clientMediaRecorder && this.clientMediaRecorder.state !== 'inactive') {
                this.clientMediaRecorder.stop();
            }

            if (this.clientAudioCtx) {
                this.clientAudioCtx.close().catch(e => console.warn(e));
            }
        },

        async updateRecordingMetadataOnServer(isRecording) {
            try {
                await fetch(`/gv/center/classroom/${this.sessionId}/recording/metadata`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                    },
                    body: JSON.stringify({ recording: isRecording })
                });
            } catch (e) {
                console.error('[Metadata Sync] Failed:', e);
            }
        },

        async uploadClientRecording() {
            if (this.clientRecordedChunks.length === 0) {
                console.log('⚠️ Recording data not found.', 'warning');
                return;
            }

            const videoBlob = new Blob(this.clientRecordedChunks, { type: 'video/webm' });

            const cleanClassName = (this.classInfo?.ten_lop || 'classroom')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]/g, '_');
            const fileName = `rec_${cleanClassName}_session_${this.sessionId}_${Date.now()}.webm`;

            this.isUploadingRecording = true;
            this.uploadProgress = 0;

            const durationMs = this.clientRecStartTime ? (Date.now() - this.clientRecStartTime) : 0;
            const durationMinutes = Math.max(1, Math.round(durationMs / 60000));

            const formData = new FormData();
            formData.append('recording', videoBlob, fileName);
            formData.append('duration_minutes', durationMinutes);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', `/gv/center/classroom/${this.sessionId}/recording`, true);
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]')?.content || '');

            xhr.upload.onprogress = (event) => {
                if (event.lengthComputable) {
                    this.uploadProgress = Math.round((event.loaded / event.total) * 100);
                }
            };

            xhr.onload = () => {
                this.isUploadingRecording = false;
                if (xhr.status >= 200 && xhr.status < 300) {
                    if (this.shouldRedirectAfterUpload) {
                        this.executeLeaveRedirect();
                    }
                } else {
                    console.error('Upload failed with status:', xhr.status, xhr.responseText);
                    this.handleUploadError(videoBlob, fileName);
                }
            };

            xhr.onerror = () => {
                this.isUploadingRecording = false;
                console.error('Network error during upload');
                this.handleUploadError(videoBlob, fileName);
            };

            xhr.send(formData);
        },

        handleUploadError(blob, fileName) {
            console.log('❌ Failed to upload recording due to connection or server issues.', 'error');

            const localUrl = URL.createObjectURL(blob);

            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; inset: 0; z-index: 9999999;
                display: flex; align-items: center; justify-content: center;
                background: rgba(15, 23, 42, 0.9); backdrop-filter: blur(12px);
                padding: 24px; font-family: sans-serif;
            `;

            modal.innerHTML = `
                <div style="background: #1e293b; border: 1px solid rgba(239, 68, 68, 0.4); border-radius: 20px; padding: 32px; width: 100%; max-width: 450px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                    <div style="font-size: 40px; margin-bottom: 16px;">⚠️</div>
                    <h3 style="color: #ef4444; font-size: 18px; font-weight: 700; margin: 0 0 12px;">Không thể đồng bộ video bài giảng</h3>
                    <p style="color: #94a3b8; font-size: 13px; margin: 0 0 24px; line-height: 1.5; text-align: left;">
                        Hệ thống đã cố trạng tải lên video ghi hình bài giảng nhưng không thành công do sự cố mạng hoặc bộ nhớ máy chủ.
                        Để tránh mất mát buổi học, bạn hãy tải ngay tệp ghi hình về lưu trữ thủ công trên máy tính.
                    </p>
                    <div style="display: flex; gap: 12px; justify-content: center;">
                        <a id="btnBackupDownload" href="${localUrl}" download="${fileName}" style="background: linear-gradient(135deg, #10b981, #059669); color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                            📥 Tải về máy tính
                        </a>
                        <button id="btnSkipBackup" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: #cbd5e1; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                            Bỏ qua
                        </button>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);

            const btnDownload = modal.querySelector('#btnBackupDownload');
            const btnSkip = modal.querySelector('#btnSkipBackup');

            btnDownload.onclick = () => {
                setTimeout(() => {
                    modal.remove();
                    URL.revokeObjectURL(localUrl);
                    if (this.shouldRedirectAfterUpload) {
                        this.executeLeaveRedirect();
                    }
                }, 1000);
            };

            btnSkip.onclick = () => {
                modal.remove();
                URL.revokeObjectURL(localUrl);
                if (this.shouldRedirectAfterUpload) {
                    this.executeLeaveRedirect();
                }
            };
        },

        toggleTheaterMode() {
            this.isTheaterMode = !this.isTheaterMode;
            if (this.isTheaterMode) {
                this.chatOpen = false;
                this.widgetsOpen = false;
            }
        },

        toggleVideoObjectFit() {
            if (this.videoObjectFit === 'contain') {
                this.videoObjectFit = 'cover';
                console.log('📺 Layout mode: Cover (cropped)', 'info');
            } else if (this.videoObjectFit === 'cover') {
                this.videoObjectFit = 'fill';
                console.log('📺 Layout mode: Fill (stretched)', 'info');
            } else {
                this.videoObjectFit = 'contain';
                console.log('📺 Layout mode: Contain (auto)', 'info');
            }
        },

        toggleNativeFullscreen() {
            const mainEl = document.getElementById('mainVideo');
            if (!mainEl) {
                return;
            }

            if (!document.fullscreenElement) {
                if (mainEl.requestFullscreen) {
                    mainEl.requestFullscreen();
                } else if (mainEl.webkitRequestFullscreen) {
                    mainEl.webkitRequestFullscreen();
                } else if (mainEl.msRequestFullscreen) {
                    mainEl.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        }
    };
}
</script>
@endif
@endsection

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-dialogue-viewer.css') }}?v=2">
<script src="{{ asset('js/center-dialogue-viewer.js') }}?v=2"></script>
<script src="{{ asset('js/curriculum-editor.js') }}?v={{ filemtime(public_path('js/curriculum-editor.js')) }}"></script>
<style>

.mh-hero{position:relative;overflow:hidden;margin-bottom:20px;padding:24px 28px;border-radius:16px;background:linear-gradient(135deg,var(--primary-dark,#172554) 0%,var(--primary-color,#1E3A8A) 62%,var(--primary-light,#3B82F6) 100%);box-shadow:0 12px 28px rgba(var(--primary-rgb,30, 58, 138),.22);color:#fff}
.mh-hero::before,.mh-hero::after{position:absolute;right:-28px;border:1px solid rgba(255,255,255,.15);border-radius:50%;content:'';pointer-events:none}
.mh-hero::before{top:-100px;width:230px;height:230px}
.mh-hero::after{right:72px;bottom:-118px;width:180px;height:180px}
.mh-hero-content{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:20px}
.mh-hero-title{display:flex;align-items:center;min-width:0;gap:14px}
.mh-hero-icon{display:inline-flex;flex:0 0 44px;align-items:center;justify-content:center;width:44px;height:44px;border-radius:13px;background:rgba(255,255,255,.15);font-size:19px}
.mh-hero h3{margin:0 0 4px;font-size:22px;font-weight:800;line-height:1.2;color:#fff}
.mh-hero p{margin:0;font-size:13px;font-weight:500;opacity:.86}
.mh-hero-action{display:inline-flex;flex:0 0 auto;align-items:center;justify-content:center;gap:7px;min-height:42px;padding:0 18px;border:1px solid rgba(255,255,255,.32);border-radius:11px;background:rgba(255,255,255,.12);color:#fff;font-size:13px;font-weight:700;transition:background-color .2s ease,transform .2s ease;cursor:pointer}
.mh-hero-action:hover{background:rgba(255,255,255,.2);transform:translateY(-1px)}

.mh-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:20px}
.mh-stat-card{display:flex;align-items:center;gap:10px;min-width:0;padding:12px 14px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.03)}
.mh-stat-icon{display:inline-flex;flex:0 0 38px;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;font-size:16px}
.mh-stat-icon--primary{background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A)}
.mh-stat-icon--success{background:#ecfdf5;color:#10b981}
.mh-stat-icon--muted{background:#f8fafc;color:#64748b}
.mh-stat-icon--info{background:#eff6ff;color:#3b82f6}
.mh-stat-card strong{display:block;color:#0f172a;font-size:20px;font-weight:800;line-height:1.15}
.mh-stat-card span:last-child{display:block;margin-top:2px;color:#64748b;font-size:10.5px;font-weight:700;line-height:1.4;text-transform:uppercase}

.mh-filter-card{position:relative;z-index:2;margin-bottom:16px;padding:16px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;box-shadow:0 5px 18px rgba(15,23,42,.04)}
.mh-filter-grid{display:grid;grid-template-columns:minmax(200px,1.5fr) minmax(180px,1fr) minmax(160px,.8fr) minmax(180px,.9fr) auto;align-items:end;gap:12px}
.mh-filter-field{position:relative;display:flex;flex-direction:column;min-width:0}
.mh-filter-field label{display:block;height:14px;margin:0 0 6px;color:#64748b;font-family:Inter,sans-serif;font-size:12px;font-weight:700;line-height:14px}
.mh-filter-field>.center-form-select,.mh-filter-field>.center-form-date,.mh-filter-field>.mh-filter-search{flex:0 0 42px;height:42px;margin:0}
.mh-filter-search{position:relative}
.mh-filter-search i{position:absolute;top:50%;left:14px;color:#94a3b8;font-size:13px;transform:translateY(-50%);pointer-events:none}
.mh-filter-search input{width:100%;height:42px;padding:0 14px 0 38px;border:1.5px solid #e2e8f0;border-radius:12px;background:#fff;color:#334155;font:600 13px Inter,sans-serif;box-sizing:border-box}
.mh-filter-search input:focus, .mh-fg .form-control:focus, .mh-prompt-input:focus {border-color:#cbd5e1!important;outline:0!important;box-shadow:0 0 0 3px rgba(203,213,225,.4)!important;background-color:#f8fafc!important}
.mh-filter-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;min-height:42px}
.mh-filter-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:42px;margin:0;padding:0 16px;border:1px solid transparent;border-radius:11px;font:700 13px Inter,sans-serif;white-space:nowrap;box-sizing:border-box;cursor:pointer;text-decoration:none}
.mh-filter-button--advanced{border-color:#cbd5e1;background:#fff;color:#475569}
.mh-filter-button--advanced i{transition:transform 0.25s ease}
.mh-filter-button--advanced[aria-expanded="true"] i{transform:rotate(180deg)}
.mh-filter-button--advanced:hover{border-color:var(--primary-light,#3B82F6);color:var(--primary-color,#1E3A8A);background:#fff7f7}
.mh-filter-button--submit{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));box-shadow:0 4px 12px rgba(var(--primary-rgb,30, 58, 138),.2);color:#fff}
.mh-filter-button--reset{border-color:#cbd5e1;background:#f8fafc;color:#475569}
.mh-filter-button--reset:hover{border-color:var(--primary-light,#3B82F6);background:#fff7f7;color:var(--primary-color,#1E3A8A)}
.mh-filter-advanced{display:none;grid-template-columns:repeat(2,minmax(0,220px));gap:12px;margin-top:14px;padding-top:14px;border-top:1px dashed #e2e8f0}
.mh-filter-advanced.is-open{display:grid}
.mh-filter-bar{width:100%;max-width:100%;min-width:0;box-sizing:border-box}
.mh-hero,.mh-filter-card,.mh-table-wrap{width:100%;max-width:100%;min-width:0;box-sizing:border-box}
.mh-file-dropzone{border:2px dashed #cbd5e1;border-radius:14px;padding:20px;text-align:center;background:#f8fafc;cursor:pointer;transition:all 0.2s ease;box-sizing:border-box;}
.mh-file-dropzone:hover{border-color:var(--primary-color,#1E3A8A);background:#fff5f5;}
.mh-curriculum-upload{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;min-height:122px;padding:18px 16px;border-color:#cbd5e1;background:#f8fafc}
.mh-curriculum-upload:hover,.mh-curriculum-upload.is-dragover{border-color:var(--primary-color,#1E3A8A);background:#fef2f2}
.mh-curriculum-upload-icon{display:flex;align-items:center;justify-content:center;width:44px;height:44px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;color:var(--primary-color,#1E3A8A);font-size:20px;box-shadow:0 4px 6px -1px rgba(0,0,0,.04)}
.mh-curriculum-upload-title{color:#0f172a;font-size:13px;font-weight:800}
.mh-curriculum-upload-hint{color:#64748b;font-size:11px;line-height:1.5}
.mh-curriculum-library{display:flex;align-items:center;gap:12px;width:100%;margin-top:12px;padding:12px 16px;border:1px solid #cbd5e1;border-radius:12px;background:#fff;color:#334155;text-align:left;cursor:pointer;box-sizing:border-box;transition:border-color .2s ease,background-color .2s ease}
.mh-curriculum-library:hover,.mh-curriculum-library:focus-visible{border-color:var(--primary-color,#1E3A8A);background:#fef2f2;outline:none}
.mh-curriculum-library-icon{display:flex;flex:0 0 36px;align-items:center;justify-content:center;width:36px;height:36px;border-radius:9px;background:#fef2f2;color:var(--primary-color,#1E3A8A);font-size:16px}
.mh-curriculum-library-copy{display:flex;flex:1;flex-direction:column;min-width:0;gap:2px}
.mh-curriculum-library-copy strong{font-size:13px;font-weight:700}
.mh-curriculum-library-copy small{color:#64748b;font-size:11px}
.mh-curriculum-library-chevron{color:#94a3b8;font-size:12px}

.mh-table-wrap{overflow-x:auto;border:1px solid #e2e8f0;border-radius:18px;background:#fff;box-shadow:0 10px 30px rgba(15,23,42,.03)}
.mh-table{width:100%;min-width:1040px;margin:0;border-collapse:separate;border-spacing:0}
.mh-table th{padding:13px 12px;border-bottom:2px solid #e2e8f0;background:linear-gradient(to right,#f8fafc,#f1f5f9);color:#475569;font-size:11px;font-weight:700;letter-spacing:.5px;text-align:left;text-transform:uppercase;white-space:nowrap}
.mh-table td{padding:14px 12px;border-bottom:1px solid #e2e8f0;color:#1e293b;font-size:13px;font-weight:500;vertical-align:middle}
.mh-table tbody tr:last-child td{border-bottom:0}
.mh-table tbody tr:hover td{background:#f8fafc}
.mh-table-name{min-width:220px;max-width:340px}
.mh-table-name strong{display:block;color:#1e293b;font-size:14px;line-height:1.4;overflow-wrap:anywhere}
.mh-table-name small{display:-webkit-box;max-width:320px;margin-top:4px;overflow:hidden;color:#94a3b8;font-size:11px;line-height:1.4;-webkit-box-orient:vertical;-webkit-line-clamp:2}
.mh-table-code{display:inline-flex;padding:4px 7px;border-radius:6px;background:#fdf2f4;color:#be123c;font-size:11px;font-weight:700;white-space:nowrap}
.mh-table-category{max-width:150px;color:#64748b;overflow-wrap:anywhere}
.mh-table-resources{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px;min-width:200px;color:#475569;font-size:11px}
.mh-table-resources span{display:flex;align-items:center;gap:6px;min-width:0;padding:5px 7px;border:1px solid #e9eef5;border-radius:7px;background:#f8fafc;line-height:1.4;overflow-wrap:anywhere}
.mh-table-resources i{flex:0 0 14px;color:#64748b;text-align:center}
.mh-program-count{display:inline-flex;align-items:center;justify-content:center;gap:5px;min-width:110px;height:27px;padding:0 8px;border-radius:7px;background:#e0f2fe;color:#0369a1;font-size:11px;font-weight:700;line-height:1;white-space:nowrap;box-sizing:border-box}
.mh-program-count.is-unused{background:#f1f5f9;color:#64748b}
.mh-table-date{color:#94a3b8;white-space:nowrap;font-size:11px}
.mh-table-actions{display:inline-flex;align-items:center;justify-content:center;gap:6px;white-space:nowrap}
.mh-table-actions form{display:inline-flex;margin:0}
.mh-status-dropdown{position:relative;flex:0 0 auto}
.mh-status-badge{display:inline-flex;align-items:center;justify-content:center;gap:5px;width:110px;height:27px!important;min-height:27px!important;margin:0!important;padding:0 8px!important;border:1px solid;border-radius:7px;font-size:11px;font-weight:700;line-height:1!important;white-space:nowrap;box-sizing:border-box;appearance:none;cursor:pointer}
.mh-status-badge.is-public{border-color:#bbf7d0;background:#fff;color:#15803d}
.mh-status-badge.is-private{border-color:#cbd5e1;background:#fff;color:#64748b}
.mh-status-badge:hover,.mh-status-badge:focus-visible{box-shadow:0 0 0 3px rgba(148,163,184,.2);outline:none}
.mh-status-menu{display:none;position:absolute;top:calc(100% + 6px);right:0;z-index:20;min-width:120px;padding:4px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;box-shadow:0 10px 25px rgba(15,23,42,.14)}
.mh-status-menu button{display:flex;align-items:center;gap:8px;width:100%;padding:8px 10px;border:0;border-radius:7px;background:#fff;color:#334155;text-align:left;font-size:12px;font-weight:600;cursor:pointer}
.mh-status-menu button:hover{background:#f8fafc}
.mh-table .mh-status-menu{position:fixed;top:0;right:auto;left:0;z-index:10020;margin:0}

.mh-edit-body::-webkit-scrollbar, .pg-modal-body::-webkit-scrollbar, .mh-edit-overlay::-webkit-scrollbar, #editOverlay::-webkit-scrollbar {width:6px;height:6px}
.mh-edit-body::-webkit-scrollbar-track, .pg-modal-body::-webkit-scrollbar-track, .mh-edit-overlay::-webkit-scrollbar-track, #editOverlay::-webkit-scrollbar-track {background:transparent}
.mh-edit-body::-webkit-scrollbar-thumb, .pg-modal-body::-webkit-scrollbar-thumb, .mh-edit-overlay::-webkit-scrollbar-thumb, #editOverlay::-webkit-scrollbar-thumb {background:#cbd5e1;border-radius:999px}
.mh-edit-body::-webkit-scrollbar-thumb:hover, .pg-modal-body::-webkit-scrollbar-thumb:hover, .mh-edit-overlay::-webkit-scrollbar-thumb:hover, #editOverlay::-webkit-scrollbar-thumb:hover {background:#94a3b8}
.mh-edit-body, .pg-modal-body, .mh-edit-overlay, #editOverlay {scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}

.mh-edit-overlay{display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;overflow-y:auto;padding:24px;background:rgba(15,23,42,.5);backdrop-filter:blur(8px)}
.mh-edit-panel{display:flex;flex-direction:column;width:min(95%,920px);max-height:90vh;overflow:hidden;border:1px solid #e2e8f0;border-radius:20px;background:#fff;box-shadow:0 25px 50px -12px rgba(0,0,0,.2)}
.mh-edit-header{display:flex;flex:0 0 auto;align-items:center;justify-content:space-between;gap:16px;padding:20px 24px;border-bottom:1px solid #e2e8f0;background:#fff;color:#172033}
.mh-edit-header h4{display:flex;align-items:center;gap:10px;margin:0;font-size:18px;font-weight:800;color:inherit}
.mh-edit-title-icon{display:inline-flex;flex:0 0 32px;align-items:center;justify-content:center;width:32px;height:32px;border-radius:10px;background:#fef2f2;color:var(--primary-color,#1E3A8A);font-size:15px}
.mh-modal-close{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border:0;border-radius:50%;background:#f1f5f9;color:#64748b;font-size:20px;line-height:1;cursor:pointer}
.mh-modal-close:hover{background:#fee2e2;color:#b91c1c}
.mh-edit-form{display:flex;flex:1;flex-direction:column;min-height:0}
.mh-edit-body{flex:1;min-height:0;overflow-x:hidden;overflow-y:auto;padding:24px}
.mh-edit-footer{display:flex;flex:0 0 auto;justify-content:flex-end;gap:10px;padding:16px 24px;border-top:1px solid #e2e8f0;background:#f8fafc}
.mh-section-title{margin:20px 0 12px;padding-top:16px;border-top:1px solid #e2e8f0;color:#1e293b;font-size:14px;font-weight:700}
.mh-section-title .fa{margin-right:7px;color:var(--primary-color,#1E3A8A);font-size:13px}
.mh-fg{min-width:0;margin-bottom:18px}
.mh-fg label{display:block;margin-bottom:8px;color:#334155;font-size:13px;font-weight:700}
.mh-edit-body .mh-form-control{display:block;width:100%;border:1px solid #cbd5e1;border-radius:12px!important;background:#f8fafc;color:#1e293b;font:500 13px Inter,sans-serif;box-shadow:none;box-sizing:border-box;outline:none;transition:border-color .2s ease,background-color .2s ease,box-shadow .2s ease}
.mh-edit-body input.mh-form-control{height:44px;padding:0 16px}
.mh-edit-body textarea.mh-form-control{height:66px;min-height:66px;padding:12px 16px;line-height:1.5;resize:vertical}
.mh-edit-body input.mh-form-control[readonly]{background:#f1f5f9;color:#64748b}
.mh-edit-body .mh-form-control:focus{border-color:#cbd5e1;background:#fff;box-shadow:0 0 0 3px rgba(148,163,184,.2);outline:none}
.mh-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 18px}
.mh-category-control{display:flex;align-items:stretch;gap:8px}
.mh-category-control .center-form-select{min-width:0;flex:1}
.mh-category-control .center-form-select__button{height:44px;border-radius:12px!important;background:#f8fafc!important;font-weight:500}
.mh-category-add{width:44px;height:44px;min-width:44px;padding:0;box-shadow:none}
.mh-status-toggle{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;width:100%;min-height:44px}
.mh-status-toggle label{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:0;width:100%;height:44px;margin:0;padding:0 10px;border:1px solid #cbd5e1;border-radius:12px;background:#f8fafc;color:#475569;font-size:13px;font-weight:600;box-sizing:border-box;cursor:pointer;transition:all .2s ease}
.mh-status-toggle label span{white-space:nowrap}
.mh-status-toggle label:hover{border-color:#94a3b8;background:#fff}
.mh-status-toggle label:has(input[type=radio]:checked){border-color:var(--primary-color,#1E3A8A);background:#fef2f2;color:var(--primary-color,#1E3A8A);font-weight:700}
.mh-status-toggle input[type=radio]:checked + span{color:inherit}

.mh-session{border:2px solid rgba(var(--primary-rgb,30, 58, 138),0.2);border-radius:12px;margin-top:12px;overflow:hidden}
.mh-session-head{display:flex;align-items:center;justify-content:space-between;padding:10px 16px;background:rgba(var(--primary-rgb,30, 58, 138),0.03)}
.mh-session-head .title{font-size:13px;font-weight:600;color:#1e293b}
.mh-session-head .title .idx{color:var(--primary-color,#1E3A8A);font-weight:700;margin-right:4px}
.mh-session-body{padding:8px 16px 14px}
.mh-comp{display:flex;align-items:center;gap:10px;padding:8px 12px;border-radius:8px;background:#f8fafc;border:1px solid #f1f5f9;margin-top:6px;font-size:12px}
.mh-comp-icon{color:var(--primary-color,#1E3A8A);font-size:12px;flex-shrink:0}
.mh-comp-name{flex:1;color:#1e293b;font-weight:500}
.mh-comp-meta{color:#94a3b8;font-size:11px}
.mh-add-comp{text-align:center;margin-top:10px}
.mh-btn-red{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));color:#fff;border:none;padding:10px 22px;border-radius:10px;font-size:13px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;box-shadow:0 4px 14px rgba(var(--primary-rgb,30, 58, 138),.2)}
.mh-btn-outline{background:#fff;color:#475569;border:1px solid #cbd5e1;padding:10px 18px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer}
.mh-curriculum{background:#f8fafc;border:1px dashed rgba(var(--primary-rgb,30, 58, 138),0.3);border-radius:10px;padding:14px 18px;margin-bottom:16px;font-size:12px;color:#64748b}
.mh-curriculum label{color:var(--primary-color,#1E3A8A);font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px}
.wz-btn{padding:11px 24px;border-radius:14px;font-size:13px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:all .2s cubic-bezier(.4,0,.2,1);letter-spacing:.2px}
.wz-btn-primary{background:linear-gradient(135deg,var(--primary-color,#1E3A8A),var(--primary-light,#3B82F6));color:#fff;box-shadow:0 4px 16px rgba(var(--primary-rgb,30, 58, 138),.3)}
.wz-btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(var(--primary-rgb,30, 58, 138),.4)}
.wz-btn-outline{background:rgba(255,255,255,.9);color:#64748b;border:2px solid #e2e8f0;backdrop-filter:blur(8px)}
.wz-btn-outline:hover{border-color:var(--primary-light,#3B82F6);color:var(--primary-color,#1E3A8A);background:#fff5f5}
.subj-num{background:var(--primary-color,#1E3A8A);color:#fff;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:800}
.lesson-block{background:#ffffff;border:1.5px solid #e2e8f0;border-radius:14px;margin-bottom:14px;overflow:hidden;transition:all .2s ease}
.lesson-block:hover{border-color:#cbd5e1;box-shadow:0 4px 14px rgba(15,23,42,.04)}
.lesson-head{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:#f8fafc;border-bottom:1px solid #e2e8f0}
.lesson-head .title{font-size:13px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:8px}
.lesson-body{padding:12px 16px}
.lesson-actions button{background:none;border:none;font-size:12px;color:#94a3b8;cursor:pointer;padding:4px 8px;border-radius:8px;transition:all .15s}
.lesson-actions button:hover{background:#fee2e2;color:#dc2626}

.type-card{padding:16px 10px;border-radius:14px;border:2px solid #e2e8f0;text-align:center;cursor:pointer;transition:all .2s;font-size:11px;font-weight:700;background:#fff}
.type-card:hover{border-color:var(--primary-light,#3B82F6);background:#fff5f5}
.type-card.selected{border-color:var(--primary-color,#1E3A8A);background:linear-gradient(135deg,#fff5f5,#ffe3e3);color:var(--primary-dark,#172554)}
.type-card .ico{font-size:24px;display:block;margin-bottom:6px}
.source-btn{flex:1;padding:10px;border-radius:12px;border:2px solid #e2e8f0;background:#fff;text-align:center;cursor:pointer;font-size:12px;font-weight:700;transition:all .2s;color:#64748b}
.source-btn.active{background:linear-gradient(135deg,#fff5f5,#ffe3e3);border-color:var(--primary-color,#1E3A8A);color:var(--primary-dark,#172554)}
.source-btn:hover{border-color:var(--primary-light,#3B82F6)}
.mh-error-msg{color:#ef4444;font-size:11px;margin-top:4px;display:none;font-weight:600}
.mh-category-control .center-form-select__button[aria-invalid="true"]{border-color:#ef4444!important;box-shadow:0 0 0 3px rgba(239,68,68,.1)!important}
.mh-alert-panel{width:min(100%,460px);overflow:hidden;border-radius:18px;background:#fff;box-shadow:0 28px 72px rgba(15,23,42,.34)}
.mh-alert-header{display:flex;align-items:center;gap:12px;padding:18px 20px;border-bottom:1px solid #e2e8f0}
.mh-alert-icon{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:10px;background:#fff1f2;color:#e11d48;font-size:16px}
.mh-alert-title{margin:0;flex:1;color:#1e293b;font-size:17px;font-weight:800}
.mh-alert-body{padding:20px;color:#64748b;font-size:14px;line-height:1.55}
.mh-alert-body p{margin:0}
.mh-alert-footer{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px;border-top:1px solid #e2e8f0;background:#f8fafc}
.mh-alert-button{min-height:40px;padding:0 16px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#475569;font:700 13px Inter,sans-serif;cursor:pointer}
.mh-alert-button--danger{border-color:#be123c;background:linear-gradient(135deg,#be123c,#e11d48);color:#fff;box-shadow:0 4px 12px rgba(225,29,72,.2)}

.cnt-item{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:12px;background:linear-gradient(135deg,#fff,#f8fafc);border:1.5px solid #e2e8f0;margin-bottom:8px;font-size:12px;transition:all .2s}
.cnt-item:hover{border-color:var(--primary-light,#3B82F6);box-shadow:0 2px 8px rgba(var(--primary-rgb,30, 58, 138),.06);transform:translateX(2px)}
.cnt-icon{width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;box-shadow:0 2px 6px rgba(0,0,0,.06)}
.cnt-icon-video{background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb}
.cnt-icon-audio{background:linear-gradient(135deg,#fce7f3,#fbcfe8);color:#db2777}
.cnt-icon-scorm{background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#059669}
.cnt-icon-xapi{background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706}
.cnt-icon-doc{background:linear-gradient(135deg,#e0e7ff,#c7d2fe);color:#4338ca}
.cnt-icon-exam{background:linear-gradient(135deg,#fee2e2,#fecaca);color:#dc2626}
.cnt-icon-center_exam{background:linear-gradient(135deg,#fee2e2,#fecaca);color:#dc2626}
.cnt-icon-hw{background:linear-gradient(135deg,#f3e8ff,#e9d5ff);color:#7c3aed}
.cnt-info{flex:1;min-width:0;font-weight:700;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cnt-meta{font-size:9px;color:#94a3b8;background:#f1f5f9;padding:3px 8px;border-radius:6px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
.cnt-del{background:none;border:none;color:#cbd5e1;cursor:pointer;font-size:14px;padding:4px;border-radius:6px;transition:all .15s}
.cnt-del:hover{color:#ef4444;background:#fee2e2}

#contentModal{display:none;position:fixed;inset:0;z-index:9999;align-items:center!important;justify-content:center!important;overflow-y:auto;padding:24px;background:rgba(15,23,42,.56);backdrop-filter:blur(4px)}
#contentModal.show{display:flex!important}
.pg-modal{width:min(100%,980px);max-height:calc(100dvh - 48px);overflow:hidden;border-radius:20px;background:#fff;box-shadow:0 28px 72px rgba(15,23,42,.34);animation:modalPop .2s ease-out}
@keyframes modalPop{from{opacity:0;transform:scale(.92) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}
#contentModal .pg-modal-head{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid #e2e8f0;background:#fff!important;color:#1e293b!important}
#contentModal .pg-modal-head h4{margin:0;color:#1e293b!important;font-size:18px;font-weight:800}
.pg-modal-close{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border:0;border-radius:50%;background:#f1f5f9;color:#64748b;font-size:20px;line-height:1;cursor:pointer}
.pg-modal-close:hover{background:#fee2e2;color:#b91c1c}
.pg-modal-body{max-height:calc(100dvh - 136px);overflow-y:auto;padding:24px}
.mh-prompt-overlay{display:none;position:fixed;inset:0;z-index:10010;align-items:center;justify-content:center;padding:24px;background:rgba(15,23,42,.56);backdrop-filter:blur(4px)}
.mh-prompt-panel{width:min(100%,480px);overflow:hidden;border-radius:18px;background:#fff;box-shadow:0 28px 72px rgba(15,23,42,.34)}
.mh-prompt-header{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid #e2e8f0;background:#fff;color:#1e293b}
.mh-prompt-header h4{margin:0;font-size:17px;font-weight:800;color:inherit}.mh-prompt-header h4 i{margin-right:8px;color:var(--primary-color,#1E3A8A)}
.mh-prompt-body{padding:20px}.mh-prompt-body label{display:block;margin-bottom:7px;color:#64748b;font:700 12px Inter,sans-serif}
.mh-prompt-input{width:100%;height:42px;padding:0 14px;border:1.5px solid #e2e8f0;border-radius:12px;color:#334155;font:600 13px Inter,sans-serif;box-sizing:border-box}.mh-prompt-input:focus{border-color:var(--primary-color,#1E3A8A);outline:0;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.08)}
.mh-prompt-error{display:none;margin-top:7px;color:#e11d48;font:600 12px Inter,sans-serif}.mh-prompt-error.is-visible{display:block}
.mh-prompt-footer{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px;border-top:1px solid #e2e8f0;background:#f8fafc}

.type-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px;margin-bottom:20px}
.type-card{padding:16px 10px;border-radius:14px;border:2px solid #e2e8f0;text-align:center;cursor:pointer;transition:all .2s cubic-bezier(.4,0,.2,1);font-size:11px;font-weight:700;background:#fff}
.type-card:hover{border-color:var(--primary-light,#3B82F6);background:#fff5f5;transform:translateY(-2px);box-shadow:0 4px 12px rgba(var(--primary-rgb,30, 58, 138),.1)}
.type-card.selected{border-color:var(--primary-color,#1E3A8A);background:linear-gradient(135deg,#fff5f5,#ffe3e3);color:var(--primary-dark,#172554);box-shadow:0 4px 16px rgba(var(--primary-rgb,30, 58, 138),.2);transform:translateY(-2px)}
.type-card .ico{font-size:28px;display:block;margin-bottom:6px}

.cc-preview{border:3px dashed var(--primary-light,#3B82F6);border-radius:20px;padding:48px;text-align:center;background:linear-gradient(135deg,#fff5f5,#fff8f8);transition:all .2s}
.cc-preview:hover{border-color:var(--primary-color,#1E3A8A)}

.empty-state{text-align:center;padding:48px 24px;color:#94a3b8;font-size:13px;background:linear-gradient(135deg,rgba(250,245,255,.5),rgba(248,250,252,.5));border:2px dashed #e2e8f0;border-radius:16px;margin:8px 0}
.empty-state .emoji{font-size:40px;display:block;margin-bottom:10px;opacity:.6}

.source-btn{flex:1;padding:10px;border-radius:12px;border:2px solid #e2e8f0;background:#fff;text-align:center;cursor:pointer;font-size:12px;font-weight:700;transition:all .2s;color:#64748b}
.source-btn.active{background:linear-gradient(135deg,#fff5f5,#ffe3e3);border-color:var(--primary-color,#1E3A8A);color:var(--primary-dark,#172554)}
.source-btn:hover{border-color:var(--primary-light,#3B82F6)}

@media (max-width: 1100px) {
    .mh-table-wrap{overflow:visible;border:0;border-radius:0;background:transparent;box-shadow:none}
    .mh-table,.mh-table tbody{display:block;min-width:0}
    .mh-table thead{position:absolute;width:1px;height:1px;padding:0;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
    .mh-table tbody{display:grid;gap:12px}
    .mh-table tbody tr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));grid-template-areas:"code status" "name name" "category category" "resources resources" "program date" "actions actions";gap:12px 16px;padding:16px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;box-shadow:0 3px 12px rgba(15,23,42,.03)}
    .mh-table td{display:block;min-width:0;max-width:none;padding:0;border:0}
    .mh-table td[data-label]::before{content:attr(data-label);display:block;margin-bottom:6px;color:#94a3b8;font-size:10px;font-weight:700;letter-spacing:.4px;text-transform:uppercase}
    .mh-table tbody tr:hover td{background:transparent}
    .mh-table td:nth-child(1){grid-area:code;align-self:center}
    .mh-table td:nth-child(2){grid-area:name}
    .mh-table td:nth-child(3){grid-area:category}
    .mh-table td:nth-child(4){grid-area:resources}
    .mh-table td:nth-child(5){grid-area:program}
    .mh-table td:nth-child(6){grid-area:status;justify-self:end;align-self:center}
    .mh-table td:nth-child(7){grid-area:date;text-align:right}
    .mh-table td:nth-child(8){grid-area:actions;padding-top:12px;border-top:1px solid #eef2f7;text-align:right!important}
    .mh-table-name small{max-width:none}
    .mh-table-code{max-width:100%;white-space:normal;overflow-wrap:anywhere}
    .mh-table-resources{min-width:0;gap:8px}
    .mh-table-resources span{padding:8px;font-size:12px}
    .mh-table-actions{gap:8px}
    .mh-table-actions .center-act-btn{width:38px;height:38px}
    .mh-table .mh-status-badge{height:34px!important;min-height:34px!important}
    .mh-table tbody tr:has(td[colspan]){display:block}
    .mh-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }

    .mh-filter-actions { grid-column:1 / -1; justify-content:flex-end; flex-wrap:wrap; }

}

/* iPad Mini (~744–768) and similar tablet widths */
@media (max-width: 900px) {
    .mh-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
    .mh-hero {
        padding: 18px;
        border-radius: 12px;
    }

    .mh-hero-content { align-items:flex-start;flex-wrap:wrap;gap:14px; }

    .mh-hero h3 { font-size:19px; }

    .mh-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }

    .mh-filter-actions {
        grid-column:1 / -1;
        justify-content:stretch;
        flex-wrap:wrap;
    }

    .mh-filter-button { flex:1 1 auto; min-width:0; }

    .mh-filter-advanced { grid-template-columns:repeat(2,minmax(0,1fr)); }

    .mh-edit-overlay,
    .pg-overlay,
    #contentModal {
        align-items: flex-start;
        padding: 12px;
    }

    .mh-edit-panel,
    .pg-modal {
        width: 100%;
        max-height: calc(100dvh - 24px);
        border-radius: 14px;
    }

    .mh-edit-header,
    .pg-modal-head {
        padding: 14px 16px;
    }

    .mh-edit-body,
    .pg-modal-body {
        padding: 16px;
        max-height: calc(100dvh - 92px);
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-y;
    }

    .mh-row {
        grid-template-columns: 1fr;
    }

    .mh-edit-body .mh-row[style] {
        grid-template-columns: 1fr !important;
    }

    .mh-edit-body .mh-row[style] > .mh-fg {
        min-width: 0;
    }

    .cat-icon-inline {
        flex-wrap: wrap;
    }

    .type-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .source-btn {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .mh-session-head,
    .lesson-head {
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 8px;
    }

    .mh-comp {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .mh-comp-name {
        overflow-wrap: anywhere;
    }
}

@media (max-width: 600px) {
    .mh-hero-title { align-items:flex-start; }

    .mh-hero-action { width:100%; }

    .mh-filter-grid,
    .mh-filter-advanced { grid-template-columns:1fr; }

    .mh-filter-actions { grid-column:auto; align-items:stretch;flex-wrap:wrap; }

    .mh-filter-button { flex:1 1 140px; }
}

@media (max-width: 768px) {
    .mh-page {
        float: none !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .mh-filter-grid,
    .mh-filter-advanced {
        grid-template-columns: minmax(0, 1fr);
    }

    .mh-edit-body [style*="grid-template-columns"] {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .mh-edit-body input[style*="width:260px"] {
        width: 100% !important;
        max-width: 100%;
    }
}

@media (max-width: 375px) {
    .mh-stats{grid-template-columns:minmax(0,1fr)}
    .type-grid {
        grid-template-columns: 1fr;
    }
}


</style>

<div class="col-md-12 mh-page">
    <x-center.page-header
        title="Môn học"
        description="Quản lý môn học của trung tâm đào tạo"
        icon="fa-book"
    >
        <x-slot name="actions">
            <button type="button" class="center-page-header-btn" onclick="openAddEdit(null)">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Thêm môn học</span>
            </button>
        </x-slot>
    </x-center.page-header>

    @php
        $subjectStatItems = [
            ['count' => $subjectStats['total'], 'label' => 'Tổng môn học', 'icon' => 'fa-book', 'type' => 'primary'],
            ['count' => $subjectStats['used'], 'label' => 'Đang sử dụng', 'icon' => 'fa-graduation-cap', 'type' => 'success'],
            ['count' => $subjectStats['unused'], 'label' => 'Chưa sử dụng', 'icon' => 'fa-minus-circle', 'type' => 'muted'],
            ['count' => $subjectStats['usage_count'], 'label' => 'Lượt sử dụng', 'icon' => 'fa-link', 'type' => 'info'],
        ];
    @endphp
    <div class="mh-stats" aria-label="Thống kê môn học">
        @foreach($subjectStatItems as $stat)
            <div class="mh-stat-card">
                <i class="fa {{ $stat['icon'] }} mh-stat-icon mh-stat-icon--{{ $stat['type'] }}" aria-hidden="true"></i>
                <div>
                    <strong>{{ number_format($stat['count']) }}</strong>
                    <span>{{ $stat['label'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mh-filter-bar">
        <form id="subjectFilterForm" action="/admincp/center/mon-hoc" method="GET" class="mh-filter-card">
            <div class="mh-filter-grid">
                <div class="mh-filter-field">
                    <label for="subject-filter-search">Tìm kiếm</label>
                    <div class="mh-filter-search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input id="subject-filter-search" type="search" name="q" value="{{ $subjectFilters['q'] }}" placeholder="Tên hoặc mã môn học">
                    </div>
                </div>
                <div class="mh-filter-field">
                    <label for="subject-filter-category">Danh mục</label>
                    <x-center.form-select id="subject-filter-category" name="category_id" :options="$subjectCategorySelectOptions" :selected="$subjectFilters['category_id']" placeholder="Tất cả danh mục" />
                </div>
                <div class="mh-filter-field">
                    <label for="subject-filter-status">Trạng thái</label>
                    <x-center.form-select id="subject-filter-status" name="status" :options="$subjectStatusSelectOptions" :selected="$subjectFilters['status']" placeholder="Tất cả trạng thái" />
                </div>
                <div class="mh-filter-field">
                    <label for="subject-filter-sort">Sắp xếp</label>
                    <x-center.form-select id="subject-filter-sort" name="sort" :options="$subjectSortSelectOptions" :selected="$subjectFilters['sort']" placeholder="Mặc định" />
                </div>
                <div class="mh-filter-actions">
                    <button id="subjectAdvancedToggle" type="button" class="mh-filter-button mh-filter-button--advanced" aria-controls="subjectAdvancedFilters" aria-expanded="{{ $hasSubjectAdvancedFilters ? 'true' : 'false' }}">Lọc nâng cao <i class="fa fa-chevron-down" aria-hidden="true"></i></button>
                    <button type="submit" class="mh-filter-button mh-filter-button--submit"><i class="fa fa-filter" aria-hidden="true"></i> Lọc</button>
                    <a href="/admincp/center/mon-hoc" class="mh-filter-button mh-filter-button--reset"><i class="fa fa-refresh" aria-hidden="true"></i> Đặt lại</a>
                </div>
            </div>
            <div id="subjectAdvancedFilters" class="mh-filter-advanced {{ $hasSubjectAdvancedFilters ? 'is-open' : '' }}">
                <div class="mh-filter-field">
                    <label for="subject-filter-date-from">Từ ngày</label>
                    <x-center.form-date id="subject-filter-date-from" name="date_from" :value="$subjectFilters['date_from']" />
                </div>
                <div class="mh-filter-field">
                    <label for="subject-filter-date-to">Đến ngày</label>
                    <x-center.form-date id="subject-filter-date-to" name="date_to" :value="$subjectFilters['date_to']" />
                </div>
            </div>
        </form>
    </div>

    <script>
        window.showCenterAlert = function(message, title = 'Thông báo') {
            let overlay = document.getElementById('mhCenterAlertOverlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.id = 'mhCenterAlertOverlay';
                overlay.className = 'mh-prompt-overlay';
                overlay.style.zIndex = '10050';
                overlay.innerHTML = `
                    <div class="mh-prompt-panel" style="width:min(100%,420px);border-radius:18px;overflow:hidden;">
                        <div class="mh-prompt-header" style="padding:16px 20px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;">
                            <h4 style="margin:0;font-size:16px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px;">
                                <i class="fa fa-info-circle" style="color:var(--primary-color,#1E3A8A);"></i>
                                <span id="mhAlertTitle">${title}</span>
                            </h4>
                            <button type="button" class="mh-modal-close" onclick="closeCenterAlert()">&times;</button>
                        </div>
                        <div class="mh-prompt-body" style="padding:20px;font-size:14px;color:#334155;line-height:1.55;" id="mhAlertMessage">${message}</div>
                        <div class="mh-prompt-footer" style="padding:12px 20px;background:#f8fafc;display:flex;justify-content:flex-end;border-top:1px solid #e2e8f0;">
                            <button type="button" class="wz-btn wz-btn-primary" style="padding:8px 22px;font-size:13px;border-radius:10px;" onclick="closeCenterAlert()">Đã hiểu</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(overlay);
            } else {
                document.getElementById('mhAlertTitle').innerText = title;
                document.getElementById('mhAlertMessage').innerText = message;
            }
            overlay.style.display = 'flex';
        };

        window.closeCenterAlert = function() {
            const overlay = document.getElementById('mhCenterAlertOverlay');
            if (overlay) overlay.style.display = 'none';
        };

        window.alert = function(msg) {
            showCenterAlert(msg);
        };

        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('subjectFilterForm');
            const advancedToggle = document.getElementById('subjectAdvancedToggle');
            const advancedFilters = document.getElementById('subjectAdvancedFilters');
            const results = document.getElementById('subjectFilterResults');
            let activeRequest;

            if (!form || !advancedToggle || !advancedFilters || !results) {
                return;
            }

            const synchronizeEditData = () => {
                const data = results.querySelector('#monHocEditData');

                if (!data) {
                    window.monHocEditData = {};

                    return;
                }

                try {
                    window.monHocEditData = JSON.parse(data.textContent || '{}');
                } catch (error) {
                    console.error('Invalid subject edit data:', error);
                }
            };

            const loadResults = async (url) => {
                activeRequest?.abort();
                activeRequest = new AbortController();
                results.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: {'X-Requested-With': 'XMLHttpRequest'},
                        signal: activeRequest.signal,
                    });

                    if (!response.ok) {
                        throw new Error('Không thể tải danh sách môn học.');
                    }

                    const documentResponse = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextResults = documentResponse.getElementById('subjectFilterResults');

                    if (!nextResults) {
                        throw new Error('Không tìm thấy danh sách môn học mới.');
                    }

                    results.innerHTML = nextResults.innerHTML;
                    synchronizeEditData();
                    window.history.replaceState({}, '', url);
                } catch (error) {
                    if ('AbortError' !== error.name) {
                        window.location.assign(url);
                    }
                } finally {
                    results.removeAttribute('aria-busy');
                }
            };

            const submitFilters = () => {
                const parameters = new URLSearchParams(new FormData(form));
                const query = parameters.toString();
                const url = query ? `${form.action}?${query}` : form.action;

                loadResults(url);
            };

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                submitFilters();
            });

            advancedToggle.addEventListener('click', () => {
                const isOpen = advancedFilters.classList.toggle('is-open');

                advancedToggle.setAttribute('aria-expanded', String(isOpen));
            });

            form.querySelector('.mh-filter-button--reset').addEventListener('click', (event) => {
                event.preventDefault();
                form.querySelectorAll('input[type="search"], input[type="date"]').forEach((field) => {
                    field.value = '';
                });
                form.querySelectorAll('select').forEach((select) => {
                    select.value = '';
                    window.CenterFormSelect?.sync(select);
                });
                advancedFilters.classList.remove('is-open');
                advancedToggle.setAttribute('aria-expanded', 'false');
                loadResults(form.action);
            });

            document.addEventListener('click', (event) => {
                const paginationLink = event.target.closest('#subjectFilterResults .center-pagination a');

                if (!paginationLink) {
                    return;
                }

                event.preventDefault();
                loadResults(paginationLink.href);
            });
        });
    </script>

    <div id="subjectFilterResults" aria-live="polite">
    <div class="mh-table-wrap" role="region" aria-label="Danh sách môn học" tabindex="0">
        <table class="mh-table">
            <thead>
                <tr>
                    <th scope="col">Mã môn học</th>
                    <th scope="col">Tên môn học</th>
                    <th scope="col">Danh mục</th>
                    <th scope="col">Nội dung</th>
                    <th scope="col">Chương trình</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col">Cập nhật</th>
                    <th scope="col" style="text-align:center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $s)
                    <tr>
                        <td><span class="mh-table-code">{{ $s->ma_monhoc ?: '—' }}</span></td>
                        <td class="mh-table-name">
                            <strong>{{ $s->ten_monhoc }}</strong>
                            <small>{{ trim((string) $s->mo_ta) !== '' ? $s->mo_ta : 'Chưa có mô tả môn học.' }}</small>
                        </td>
                        <td class="mh-table-category" data-label="Danh mục">{{ $s->category_name ?: '—' }}</td>
                        <td data-label="Nội dung">
                            <div class="mh-table-resources">
                                <span><i class="fa fa-calendar" aria-hidden="true"></i> {{ $s->so_buoi_hien_thi ?? 0 }} buổi học</span>
                                <span><i class="fa fa-play-circle" aria-hidden="true"></i> {{ $s->video_count ?? 0 }} video</span>
                                <span><i class="fa fa-book" aria-hidden="true"></i> {{ $s->curriculum_count ?? 0 }} giáo trình</span>
                                <span><i class="fa fa-file-text-o" aria-hidden="true"></i> {{ $s->document_count ?? 0 }} tài liệu</span>
                            </div>
                        </td>
                        <td><span class="mh-program-count {{ ($s->program_count ?? 0) == 0 ? 'is-unused' : '' }}" title="Đã dùng trong {{ $s->program_count ?? 0 }} chương trình"><i class="fa fa-graduation-cap" aria-hidden="true"></i> {{ $s->program_count ?? 0 }} chương trình</span></td>
                        <td>
                            <div class="mh-status-dropdown">
                                <button type="button" id="statusBadge{{ $s->id }}" class="mh-status-badge {{ isset($s->is_active) && $s->is_active == 0 ? 'is-private' : 'is-public' }}" onclick="toggleStatusMenu(event, {{ $s->id }})" aria-label="Đổi trạng thái môn học" aria-expanded="false">
                                    <i id="statusIcon{{ $s->id }}" class="fa {{ isset($s->is_active) && $s->is_active == 0 ? 'fa-lock' : 'fa-globe' }}" aria-hidden="true"></i>
                                    <span id="statusText{{ $s->id }}">{{ isset($s->is_active) && $s->is_active == 0 ? 'Private' : 'Public' }}</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                                <div id="statusMenu{{ $s->id }}" class="status-menu mh-status-menu" style="display:none">
                                    <button type="button" onclick="updateSubjectStatus(event, {{ $s->id }}, 1)"><i class="fa fa-globe" aria-hidden="true"></i> Public</button>
                                    <button type="button" onclick="updateSubjectStatus(event, {{ $s->id }}, 0)"><i class="fa fa-lock" aria-hidden="true"></i> Private</button>
                                </div>
                            </div>
                        </td>
                        <td><span class="mh-table-date"><i class="fa fa-clock-o" aria-hidden="true"></i> {{ optional($s->updated_at ? \Carbon\Carbon::parse($s->updated_at) : null)->format('d/m/Y') ?: '—' }}</span></td>
                        <td style="text-align:center">
                            <div class="mh-table-actions">
                                <button type="button" class="center-act-btn center-act-btn-edit btn-edit-subject" data-subject-id="{{ $s->id }}" onclick="openEditSubject({{ $s->id }})" title="Sửa môn học" aria-label="Sửa {{ $s->ten_monhoc }}"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                                <form action="/admincp/center/mon-hoc/{{ $s->id }}/xoa" method="POST" onsubmit="requestDeleteSubject(event, {{ $s->program_count ?? 0 }})">@csrf<button type="submit" class="center-act-btn center-act-btn-danger btn-del-subject" title="Xóa môn học" aria-label="Xóa {{ $s->ten_monhoc }}"><i class="fa fa-trash" aria-hidden="true"></i></button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="padding:60px 20px;text-align:center;color:#94a3b8"><i class="fa fa-book" style="font-size:32px;display:block;margin-bottom:10px" aria-hidden="true"></i>Chưa có môn học nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-center.pagination :paginator="$subjects" :query="$subjectFilterQuery" item-label="môn học" />
    <script type="application/json" id="monHocEditData">@json($subjects->keyBy('id'))</script>
    </div>
</div>

<div class="mh-edit-overlay" id="editOverlay">
    <div class="mh-edit-panel">
        <div class="mh-edit-header">
            <h4 id="editTitle"><span class="mh-edit-title-icon"><i class="fa fa-plus"></i></span><span>Thêm môn học</span></h4>
            <button type="button" class="mh-modal-close" onclick="closeEdit()" aria-label="Đóng">&times;</button>
        </div>
        <form id="editForm" class="mh-edit-form" method="POST" enctype="multipart/form-data" onsubmit="return serializeSessions()">
            <div class="mh-edit-body">
                @csrf
                <input type="hidden" name="_method" id="editMethod" value="POST">
                <input type="hidden" name="sessions_json" id="fSessionsJson">

                <div class="mh-row">
                    <div class="mh-fg">
                        <label for="fTenMH">Tên môn học <span style="color:#ef4444;font-weight:700">*</span></label>
                        <input type="text" class="mh-form-control" name="ten_monhoc" id="fTenMH" required placeholder="VD: JLPT N4 (35 buổi)">
                    </div>
                    <div class="mh-fg" style="position:relative;">
                        <label for="fMaMH">Mã môn học <span style="color:#ef4444;font-weight:700">*</span></label>
                        <input type="text" class="mh-form-control" name="ma_monhoc" id="fMaMH" required placeholder="VD: CNTT01" oninput="scheduleCheckMaMonHoc(this)">
                        <div id="maMhError" class="mh-error-msg"><i class="fa fa-exclamation-circle"></i> Mã môn học đã tồn tại</div>
                    </div>
                    <div class="mh-fg">
                        <label>Danh mục <span style="color:#ef4444;font-weight:700">*</span></label>
                        <div class="mh-category-control">
                            <x-center.form-select id="fCat" name="category_id" :options="$subjectCategorySelectOptions" placeholder="-- Chọn --" :required="true" />
                            <button type="button" class="mh-btn-red mh-category-add" onclick="quickAddCategoryMonHoc()" title="Tạo nhanh danh mục">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div id="fCatError" class="mh-error-msg" role="alert">Vui lòng chọn danh mục môn học.</div>
                    </div>
                    <div class="mh-fg">
                        <label>Trạng thái</label>
                        <div class="mh-status-toggle">
                            <label><input type="radio" name="is_active" value="0" id="fActive0" style="display:none"><span><i class="fa fa-lock"></i> Private</span></label>
                            <label><input type="radio" name="is_active" value="1" id="fActive1" checked style="display:none"><span><i class="fa fa-globe"></i> Public</span></label>
                        </div>
                    </div>
                </div>
                <div class="mh-fg">
                    <label for="fMoTa">Mô tả</label>
                    <textarea class="mh-form-control" name="mo_ta" id="fMoTa" rows="2" placeholder="Mô tả ngắn về môn học"></textarea>
                </div>

                <div class="mh-section-title"><i class="fa fa-book" aria-hidden="true"></i>Giáo trình môn học</div>
                <div class="mh-file-dropzone mh-curriculum-upload" id="giaoTrinhDropzone" onclick="if (event.target.id !== 'giaoTrinhInput') document.getElementById('giaoTrinhInput').click()">
                    <span class="mh-curriculum-upload-icon"><i class="fa fa-cloud-upload" aria-hidden="true"></i></span>
                    <div class="mh-curriculum-upload-title">Nhấn để chọn hoặc kéo thả file vào đây</div>
                    <div class="mh-curriculum-upload-hint">docx, doc, pdf, xls, xlsx, zip</div>
                    <input type="file" id="giaoTrinhInput" name="giao_trinh[]" accept=".docx,.doc,.pdf,.xls,.xlsx,.zip" multiple style="display:none" onchange="showUploadedFiles(this)">
                </div>
                <button type="button" class="mh-curriculum-library" onclick="openCurriculumLibrary()">
                    <span class="mh-curriculum-library-icon"><i class="fa fa-folder-open" aria-hidden="true"></i></span>
                    <span class="mh-curriculum-library-copy"><strong>Chọn từ Kho tài liệu trung tâm</strong><small>Chọn tài liệu đã lưu trên hệ thống</small></span>
                    <i class="fa fa-chevron-right mh-curriculum-library-chevron" aria-hidden="true"></i>
                </button>
                <div id="currFiles" style="margin-bottom:12px"></div>

                <div id="currLibraryModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.56);backdrop-filter:blur(4px);z-index:10002;align-items:center;justify-content:center;padding:20px">
                    <div style="background:#fff;border-radius:20px;width:100%;max-width:520px;box-shadow:0 28px 72px rgba(15,23,42,.34);position:relative;overflow:visible;">
                        <div style="background:#ffffff;color:#1e293b;padding:18px 24px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0;border-top-left-radius:20px;border-top-right-radius:20px;">
                            <h4 style="margin:0;font-size:17px;font-weight:800;color:#1e293b;display:flex;align-items:center;gap:8px;"><i class="fa fa-folder-open" style="color:var(--primary-color,#1E3A8A)"></i> Chọn từ kho tài liệu</h4>
                            <button type="button" class="mh-modal-close" onclick="closeCurriculumLibrary()">&times;</button>
                        </div>
                        <div style="padding:24px;border-bottom-left-radius:20px;border-bottom-right-radius:20px;">
                            <div style="margin-bottom:20px">
                                <x-center.form-select id="currLibSelect" name="curr_lib_select" :options="$taiLieuSelectOptions ?? []" placeholder="-- Chọn tài liệu --" />
                            </div>
                            <div style="display:flex;justify-content:flex-end;gap:10px">
                                <button type="button" class="mh-btn-outline" onclick="closeCurriculumLibrary()">Hủy</button>
                                <button type="button" class="mh-btn-red" onclick="confirmSelectCurriculum()"><i class="fa fa-plus"></i> Thêm vào giáo trình</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mh-section-title"><i class="fa fa-calendar" aria-hidden="true"></i>Quản lý buổi học</div>
                <div id="editSessions"></div>
            </div>
            <div class="mh-edit-footer">
                <button type="button" onclick="closeEdit()" class="mh-btn-outline">Hủy</button>
                <button type="submit" id="btnSaveSubject" class="mh-btn-red">
                    <i class="fa fa-save"></i> <span>Lưu thay đổi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="categoryPromptModal" class="mh-prompt-overlay" role="dialog" aria-modal="true" aria-labelledby="categoryPromptTitle">
    <form class="mh-prompt-panel" onsubmit="submitQuickAddCategory(event)">
        <div class="mh-prompt-header">
            <h4 id="categoryPromptTitle"><i class="fa fa-folder-plus" aria-hidden="true"></i> Thêm danh mục môn học</h4>
            <button type="button" class="mh-modal-close" onclick="closeQuickAddCategory()" aria-label="Đóng">&times;</button>
        </div>
        <div class="mh-prompt-body">
            <label for="quickCategoryName">Tên danh mục *</label>
            <input id="quickCategoryName" class="mh-prompt-input" type="text" autocomplete="off" placeholder="Nhập tên danh mục">
            <div id="quickCategoryError" class="mh-prompt-error"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Vui lòng nhập tên danh mục.</div>
        </div>
        <div class="mh-prompt-footer">
            <button type="button" class="mh-alert-button" onclick="closeQuickAddCategory()">Hủy</button>
            <button id="quickCategorySubmit" type="submit" class="mh-alert-button mh-alert-button--danger"><i class="fa fa-plus" aria-hidden="true"></i> Thêm danh mục</button>
        </div>
    </form>
</div>

<div class="pg-overlay" id="contentModal">
    <div class="pg-modal">
        <div class="pg-modal-head">
            <h4><i class="fa fa-paperclip" aria-hidden="true"></i> Thêm nội dung buổi học</h4>
            <button type="button" class="pg-modal-close" onclick="closeContentModal()" aria-label="Đóng">&times;</button>
        </div>
        <div class="pg-modal-body">
            <input type="hidden" id="cm_subjIdx"><input type="hidden" id="cm_sessionIdx"><input type="hidden" id="cm_lessonIdx">
            <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">1. Chọn loại nội dung</div>
            <div class="type-grid" id="typeGrid">
                <div class="type-card" data-type="video" onclick="selectContentType('video')"><span class="ico"><i class="fa fa-play-circle" style="color:#2563eb"></i></span>Video</div>
                <div class="type-card" data-type="audio" onclick="selectContentType('audio')"><span class="ico"><i class="fa fa-headphones" style="color:#db2777"></i></span>Audio</div>
                <div class="type-card" data-type="scorm" onclick="selectContentType('scorm')"><span class="ico"><i class="fa fa-cubes" style="color:#059669"></i></span>SCORM</div>
                <div class="type-card" data-type="xapi" onclick="selectContentType('xapi')"><span class="ico"><i class="fa fa-share-alt" style="color:#d97706"></i></span>xAPI</div>
                <div class="type-card" data-type="doc" onclick="selectContentType('doc')"><span class="ico"><i class="fa fa-file-text" style="color:#4338ca"></i></span>Tài liệu</div>
                <div class="type-card" data-type="flashcard" onclick="selectContentType('flashcard')"><span class="ico"><i class="fa fa-clone" style="color:#16a34a"></i></span>Flashcard</div>
                <div class="type-card" data-type="dialogue" onclick="selectContentType('dialogue')"><span class="ico"><i class="fa fa-comments-o" style="color:#0284c7"></i></span>Mẫu hội thoại</div>
                <div class="type-card" data-type="center_exam" onclick="selectContentType('center_exam')"><span class="ico"><i class="fa fa-pencil-square-o" style="color:#dc2626"></i></span>Bài thi</div>
                <div class="type-card" data-type="hw" onclick="selectContentType('hw')"><span class="ico"><i class="fa fa-book" style="color:#7c3aed"></i></span>BTVN</div>
            </div>

            <div id="contentSource" style="display:none">
                <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">2. Nguồn nội dung</div>
                <div style="display:flex;gap:10px;margin-bottom:16px">
                    <div class="source-btn" id="btnLibrary" onclick="showSource('library')"><i class="fa fa-folder-open" style="margin-right:4px;"></i> Chọn từ kho có sẵn</div>
                    <div class="source-btn" id="btnUpload" onclick="showSource('upload')"><i class="fa fa-cloud-upload" style="margin-right:4px;"></i> Upload mới</div>
                    <div class="source-btn" id="btnCreateHw" onclick="showSource('create_hw')" style="display:none"><i class="fa fa-pencil" style="margin-right:4px;"></i> Tạo bài tập</div> 
                    <div class="source-btn" id="btnCreateExam" onclick="showSource('create_exam')" style="display:none"><i class="fa fa-pencil-square" style="margin-right:4px;"></i> Tạo bài thi</div>
                </div>
                <div id="libraryPanel" style="display:none">
                    <x-center.form-select id="librarySelect" name="library_item" :options="[]" placeholder="── Chọn nội dung ──" style="margin-bottom:10px" />
                </div>
                <div id="uploadPanel" style="display:none">
                    <div class="wz-form-group"><label>Tên nội dung <span style="color:#ef4444;font-weight:700">*</span></label><input type="text" class="form-control" id="upName" placeholder="Nhập tên nội dung"></div>
                    <div class="wz-form-group"><label>Link URL (tùy chọn)</label><input type="text" class="form-control" id="upUrl" placeholder="https://..."></div>
                    <div class="wz-form-group">
                        <label>Hoặc Tải tệp lên</label>
                        <div class="mh-file-dropzone" onclick="document.getElementById('upFile').click()" style="padding:20px;margin-top:6px;">
                            <i class="fa fa-cloud-upload" style="font-size:28px;color:var(--primary-color,#1E3A8A);margin-bottom:6px;"></i>
                            <div style="font-size:13px;font-weight:700;color:#0f172a">Kéo thả tệp vào đây hoặc nhấp để tải tệp lên</div>
                            <div style="font-size:11px;color:#94a3b8;margin-top:2px;">(mp4, mp3, pdf, docx, xlsx, zip...)</div>
                            <input type="file" id="upFile" style="display:none" multiple onchange="handleFileSelect(this)">
                        </div>
                        <div id="uploadFilePreview" style="margin-top:10px; display:flex; flex-direction:column; gap:6px;"></div>
                    </div>
                </div>
                
                <div id="createExamPanel" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0; height:780px;">
                </div>
                
                <div id="createHwPanel" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0;">
                    <form id="formCreateHw" onsubmit="submitAjaxHw(event)">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;margin-bottom:18px">
        <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:10px">Hình thức giao bài</div>
        <label style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;cursor:pointer">
            <input type="radio" name="loai_bai_tap" value="file" checked onchange="syncHomeworkModeUI()">
            <span>
                <strong>Giao bằng File đính kèm</strong><br>
                <span style="font-size:12px;color:#64748b">Học viên nộp nội dung/file bài làm, giáo viên chấm thủ công.</span>
            </span>
        </label>
        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer">
            <input type="radio" name="loai_bai_tap" value="quiz" onchange="syncHomeworkModeUI()">
            <span>
                <strong>Giao dạng Trắc nghiệm trên hệ thống</strong><br>
                <span style="font-size:12px;color:#64748b">Cho phép mọi loại câu hỏi, hệ thống sẽ tự tách phần auto chấm và phần chấm tay.</span>
            </span>
        </label>
    </div>

    <div class="form-group"><label style="font-size:13px;font-weight:500">Tên bài tập <span style="color:#ef4444">*</span></label><input type="text" name="ten" class="form-control" required style="border-radius:10px"></div>
    <div class="form-group"><label style="font-size:13px;font-weight:500">Mô tả / Hướng dẫn chung</label><textarea name="mo_ta" class="form-control" rows="2" style="border-radius:10px"></textarea></div>

    <div id="modeText" style="background:#f1f5f9;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #cbd5e1">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Bài tập / Câu hỏi</label>
            <button type="button" class="btn btn-sm btn-primary" onclick="addBtItem()" style="border-radius:8px"><i class="fa fa-plus"></i> Thêm nội dung</button>
        </div>
        <div id="btItemsContainer"></div>
    </div>

    <div id="modeFile" style="background:#f1f5f9;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #cbd5e1">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Tài liệu / File đính kèm</label>
            <button type="button" class="btn btn-sm btn-primary" onclick="addBtFile()" style="border-radius:8px"><i class="fa fa-plus"></i> Thêm File mới</button>
        </div>
        <div id="btFilesContainer"></div>
    </div>

    <div id="modeQuiz" style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #fb923c">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <label style="font-size:13px;font-weight:600;margin:0;color:#9a3412">Danh sách Câu hỏi Trắc nghiệm</label>
            <div style="display:flex;gap:8px">
                <button type="button" class="btn btn-sm" style="background:#fff;color:#fb923c;border:1px solid #fb923c;border-radius:8px" onclick="openQuickAddQuestion()"><i class="fa fa-plus"></i> Tạo trực tiếp</button>
                <button type="button" class="btn btn-sm" style="background:#fb923c;color:#fff;border-radius:8px" onclick="toggleQuestionPicker()"><i class="fa fa-search"></i> Chọn từ ngân hàng</button>
            </div>
        </div>
        <div id="btQuestionsContainer"></div>
        <script type="application/json" id="selectedQuestionsData">[]</script>

        <div id="questionPicker" style="display:none;margin-top:12px;background:#fff;padding:15px;border-radius:10px;border:1px solid #fb923c;box-shadow:0 4px 12px rgba(251,146,60,0.1)">
            <div style="display:flex;gap:10px;margin-bottom:12px">
                <select class="form-control" id="search_mon_hoc" style="width:150px;border-radius:8px;border:1px solid #fdba74" onchange="searchQuestions(document.getElementById('qSearchInput').value)">
                    <option value="">-- Tất cả môn --</option>
                    @foreach($allSubjects as $s)
                    <option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>
                    @endforeach
                </select>
                <input type="text" id="qSearchInput" class="form-control" placeholder="Tìm kiếm câu hỏi..." oninput="searchQuestions(this.value)" style="border-radius:8px;flex:1;border:1px solid #fdba74">
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
                <div id="qSearchSummary" style="font-size:12px;color:#9a3412;font-weight:600">
                    Chọn kiểu câu hỏi để lọc danh sách.
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" id="qFilter_all" class="btn btn-xs" onclick="setQuestionPickerFilter('all')" style="border-radius:999px;padding:6px 12px;border:1px solid #fb923c;background:#fff7ed;color:#c2410c;font-weight:700">Tất cả</button>
                    <button type="button" id="qFilter_group" class="btn btn-xs" onclick="setQuestionPickerFilter('group')" style="border-radius:999px;padding:6px 12px;border:1px solid #e9d5ff;background:#fff;color:#7c3aed;font-weight:700">Câu hỏi nhóm</button>
                    <button type="button" id="qFilter_single" class="btn btn-xs" onclick="setQuestionPickerFilter('single')" style="border-radius:999px;padding:6px 12px;border:1px solid #bae6fd;background:#fff;color:#0f766e;font-weight:700">Câu hỏi đơn</button>
                </div>
            </div>
            <div id="qSearchResults" style="max-height:300px;overflow-y:auto;background:#fff;border-radius:8px"></div>
        </div>
    </div>

    <div id="scoreConfigPanel" style="background:#eff6ff;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #bfdbfe">
        <div style="font-size:14px;font-weight:700;color:#1d4ed8;margin-bottom:10px"><i class="fa fa-calculator"></i> Cấu hình thang điểm & điều kiện đạt</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#1e3a8a">Tổng số điểm</label>
                <input type="number" id="homework_total_score" name="total_score" class="form-control" value="10" min="0.01" step="0.01" placeholder="Ví dụ: 10" style="border-radius:8px">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#1e3a8a">% đạt</label>
                <input type="number" id="homework_pass_percent" name="ti_le_dat" class="form-control" value="50" min="0" max="100" step="1" placeholder="Ví dụ: 50" style="border-radius:8px">
            </div>
        </div>
        <small id="homeworkPassHint" style="display:block;margin-top:8px;color:#1d4ed8;font-size:11px">
            Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.
        </small>
    </div>

    <div id="quizConfigPanel" style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #fed7aa">
        <div style="font-size:14px;font-weight:700;color:#9a3412;margin-bottom:10px"><i class="fa fa-sliders"></i> Cấu hình chấm điểm & công bố kết quả</div>
        <div id="quizConfigSummaryText" style="font-size:12px;color:#9a3412;margin-bottom:12px">
            Hệ thống sẽ tự phân loại bài theo số câu trắc nghiệm tự động và số câu cần chấm tay.
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#7c2d12">Tổng số câu hỏi</label>
                <input type="number" id="quiz_total_questions" name="total_questions" class="form-control" value="0" readonly style="border-radius:8px;background:#fffbeb">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#7c2d12">Số lần làm tối đa</label>
                <input type="number" id="quiz_max_attempts" name="max_attempts" class="form-control" value="1" min="1" step="1" placeholder="Ví dụ: 2" style="border-radius:8px">
                <small style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                    Học viên chỉ được làm lại khi điểm tốt nhất hiện tại vẫn chưa đạt mức % pass.
                </small>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu trắc nghiệm tự động</label>
                <input type="number" id="quiz_auto_question_count" name="auto_question_count" class="form-control" value="0" readonly style="border-radius:8px;background:#fffbeb">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần tự động</label>
                <input type="number" id="quiz_auto_score_max" name="auto_score_max" class="form-control" min="0" step="0.01" placeholder="Tự động phân bổ" style="border-radius:8px">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu chấm tay</label>
                <input type="number" id="quiz_essay_question_count" name="essay_question_count" class="form-control" value="0" readonly style="border-radius:8px;background:#fffbeb">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần chấm tay</label>
                <input type="number" id="quiz_essay_score_max" name="essay_score_max" class="form-control" min="0" step="0.01" placeholder="Tự động phân bổ" style="border-radius:8px">
            </div>
        </div>
        <div class="form-group" style="margin-bottom:0">
            <label style="font-size:12px;font-weight:600;color:#7c2d12">Công bố kết quả</label>
            <select id="quiz_result_publish_mode" name="result_publish_mode" class="form-control" style="border-radius:8px">
                <option value="manual_publish">Chờ giáo viên công bố</option>
                <option value="immediate_auto">Hiển thị ngay sau khi nộp</option>
                <option value="after_manual_grade">Đợi chấm tay xong mới công bố</option>
            </select>
            <small id="quizPublishModeHint" style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                Nếu bài có câu cần chấm tay, hệ thống sẽ khóa về chế độ chờ giáo viên chấm xong mới công bố.
            </small>
        </div>
    </div>

    @php
        $defaultMaxFileSizeMb = (int) ceil(config('center.upload_max_size', 10240) / 1024);
        $defaultAllowedFileTypes = \App\Helpers\CenterHomeworkFileTypeHelper::toCsv(null, config('center.allowed_upload_mimes', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar,pptx'));
    @endphp
    
    <div style="background:#f8fafc;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #e2e8f0">
        <h5 style="margin:0 0 12px 0;font-size:14px;font-weight:600;color:#334155"><i class="fa fa-cogs"></i> Cấu hình File Upload</h5>
        <div style="display:flex;gap:10px">
            <div class="form-group" style="flex:1">
                <label style="font-size:12px;font-weight:500;color:#64748b">Dung lượng tối đa (MB)</label>
                <input type="number" name="max_file_size" class="form-control" value="{{ $defaultMaxFileSizeMb }}" min="1" max="100" style="border-radius:8px">
            </div>
            <div class="form-group" style="flex:2">
                <label style="font-size:12px;font-weight:500;color:#64748b">Loại file cho phép</label>
                <input type="text" name="allowed_file_types" class="form-control" value="{{ $defaultAllowedFileTypes }}" placeholder="pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,zip,rar" style="border-radius:8px">
            </div>
        </div>
    </div>
    
    <div style="display:flex;gap:10px">
        <div class="form-group" style="flex:1"><label style="font-size:13px;font-weight:500">Ngày giao</label><input type="datetime-local" name="ngay_giao" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" style="border-radius:10px"></div>
        <div class="form-group" style="flex:1"><label style="font-size:13px;font-weight:500">Hạn nộp</label><input type="datetime-local" name="han_nop" class="form-control" style="border-radius:10px"></div>
    </div>
    <div class="form-group"><label style="font-size:13px;font-weight:500">Trạng thái</label><select name="trang_thai" class="form-control" style="border-radius:10px"><option value="published">🌐 Public</option><option value="draft">🔒 Draft</option><option value="closed">🔴 Closed</option></select></div>

    <button type="submit" id="btnSubmitHwAjax" style="width:100%;padding:12px;border-radius:12px;font-size:14px;font-weight:600;border:none;cursor:pointer;background:linear-gradient(135deg,var(--primary-light,#3B82F6),var(--primary-color,#1E3A8A));color:#fff;margin-top:8px"><i class="fa fa-plus"></i> Tạo & Thêm bài tập</button>
</form>
                </div>
                
                <div id="modalFooterActions" style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:16px;border-top:2px solid #f1f5f9">
                    <button type="button" class="wz-btn wz-btn-outline" onclick="closeContentModal()">Hủy</button>
                    <button type="button" class="wz-btn wz-btn-primary" onclick="confirmAddContent()"><i class="fa fa-plus"></i> Thêm vào buổi học</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.monHocEditData = {};
window.editSessions = window.editSessions || [];
window.currentEditingSubjectId = '';

try {
    window.monHocEditData = JSON.parse(document.getElementById('monHocEditData').textContent || '{}');
} catch (e) {
    console.error('Invalid subject edit data:', e);
}

function setFieldValue(id, value) {
    let el = document.getElementById(id);

    if (el) {
        el.value = value || '';
        window.CenterFormSelect?.sync(el);
    }
}

function setElementHtml(id, html) {
    let el = document.getElementById(id);

    if (el) el.innerHTML = html;
}

function esc(s) {
    let d = document.createElement('div');
    d.textContent = s || '';

    return d.innerHTML;
}

function escAttr(s) {
    return (s || '').toString().replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function renderEmbeddedExamCreator() {
    let examPanel = document.getElementById('createExamPanel');

    if (!examPanel || examPanel.dataset.loaded === '1') return;

    examPanel.dataset.loaded = '1';
    examPanel.innerHTML = '<iframe src="/admincp/center/thi/them?embed=program" style="width:100%;height:760px;border:1px solid #e2e8f0;border-radius:12px;background:#fff"></iframe>';
}

window.addEventListener('message', function(event) {
    if (event.origin !== window.location.origin || !event.data || event.data.type !== 'program-exam-created') {
        return;
    }

    let si = 0;
    let li = parseInt(document.getElementById('cm_lessonIdx').value);

    if (!editSessions[li]) {
        alert('Không xác định được buổi học để thêm bài thi.');
        return;
    }

    let title = event.data.title || 'Bài thi';

    editSessions[li].comps.push({type: 'center_exam', name: title, sourceId: String(event.data.id)});

    if (!contentLibrary.center_exam) contentLibrary.center_exam = [];

    contentLibrary.center_exam.push({id: event.data.id, ten: title});
    renderEditSessions();
    alert('Đã thêm bài thi vào buổi học! Vui lòng tiếp tục cấu hình câu hỏi cho bài thi này.');
});

window.addEventListener('message', function(event) {
    if (event.origin !== window.location.origin || !event.data) {
        return;
    }

    if (event.data.action === 'homework_updated') {
        let hwId = String(event.data.id || '');
        let hwName = event.data.name || 'Bài tập';
        let si = parseInt(event.data.si);
        let li = parseInt(event.data.li);
        let ii = parseInt(event.data.ii);

        if (contentLibrary.hw) {
            let libItem = contentLibrary.hw.find(function(x) {
                return String(x.id) === hwId;
            });

            if (libItem) {
                libItem.ten = hwName;
            }
        }

        if (!isNaN(li) && !isNaN(ii) && editSessions[li] && editSessions[li].comps && editSessions[li].comps[ii]) {
            editSessions[li].comps[ii].sourceId = hwId;
            editSessions[li].comps[ii].name = hwName;
            closeInlineEditor(isNaN(si) ? 0 : si, li, ii);
        }

        renderEditSessions();
        alert('Đã lưu bài tập thành công!');

        return;
    }

    if (event.data.action === 'close_iframe') {
        let si = parseInt(event.data.si);
        let li = parseInt(event.data.li);
        let ii = parseInt(event.data.ii);

        if (!isNaN(li) && !isNaN(ii)) {
            closeInlineEditor(isNaN(si) ? 0 : si, li, ii);
        }
    }
});

function uploadContentFile(f, selectedType, name, si) {
    let csrfToken = document.querySelector('input[name="_token"]').value;
    let fd = new FormData();
    let uploadEndpoint = '/admincp/center/tai-lieu/upload-ajax';
    let itemType = selectedType;
    let finalName = name ? (modalSelectedFiles.length > 1 ? name + ' - ' + f.name : name) : f.name;

    fd.append('_token', csrfToken);

    if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1) {
        uploadEndpoint = '/admincp/center/bai-giang/upload-ajax';
        fd.append('file', f);
        fd.append('ten', finalName);
        fd.append('loai', selectedType);
        fd.append('storage_type', 'r2');
       
        if (window.currentEditingSubjectId) {
            fd.append('monhoc_id', window.currentEditingSubjectId);
        }
    } else if (selectedType === 'hw') {
        uploadEndpoint = '/admincp/center/bai-tap/them-ajax';
        fd.append('ten', finalName);
        fd.append('loai_bai_tap', 'file');
        fd.append('files[0][file]', f);
        fd.append('files[0][ghi_chu]', 'File đính kèm từ Program Creator');
        if (window.currentEditingSubjectId) {
            fd.append('monhoc_id', window.currentEditingSubjectId);
        }
        fd.append('program_id', "{{ isset($program) ? $program->id : '' }}");
    } else if (selectedType === 'exam') {
        uploadEndpoint = '/admincp/center/de-thi/them-ajax';
        fd.append('ten', finalName);
        fd.append('loai', 'trac_nghiem');
        fd.append('nguon_cau_hoi', 'manual');
        if (window.currentEditingSubjectId) {
            fd.append('monhoc_id', window.currentEditingSubjectId);
        }
    } else {
        fd.append('file', f);
        fd.append('ten', finalName);
        itemType = 'doc';
    }

    return fetch(uploadEndpoint, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: fd
    }).then(function(r) { return r.json(); }).then(function(data) {
        if(data.error || data.message) throw new Error(data.error || data.message);

        if(!data.id) throw new Error('Upload thành công nhưng không nhận được ID từ server.');

        return {
            type: itemType,
            name: name ? (modalSelectedFiles.length > 1 ? name + ' - ' + f.name : name) : f.name,
            sourceId: String(data.id),
            cloudUrl: data.url,
            cho_phep_xem_truoc: itemType === 'video'
        };
    });
}

function createLectureFromUrl(selectedType, name, url, si) {
    let csrfToken = document.querySelector('input[name="_token"]').value;
    let fd = new FormData();
    let finalName = name || url;

    fd.append('_token', csrfToken);
    fd.append('ten', finalName);
    fd.append('loai', selectedType);
    fd.append('url', url);
    fd.append('storage_type', (url.includes('youtube.com') || url.includes('youtu.be')) ? 'public' : 'r2');

    if (window.currentEditingSubjectId) {
        fd.append('monhoc_id', window.currentEditingSubjectId);
    }

    return fetch('/admincp/center/bai-giang/upload-ajax', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: fd
    }).then(function(r) { return r.json(); }).then(function(data) {
        if(data.error || data.message) throw new Error(data.error || data.message);
        if(!data.id) throw new Error('Tao bai giang thanh cong nhung khong nhan duoc ID tu server.');

        return {
            type: selectedType,
            name: data.ten || finalName,
            sourceId: String(data.id),
            cloudUrl: data.url || url,
            cho_phep_xem_truoc: selectedType === 'video'
        };
    });
}

function confirmAddContent() {
    if(!selectedType) return alert('Chọn loại nội dung trước');

    let si = 0;
    let li = parseInt(document.getElementById('cm_lessonIdx').value);
    let libP = document.getElementById('libraryPanel'), upP = document.getElementById('uploadPanel');
    let name = '', sourceId = '';

    if(libP.style.display !== 'none') {
        let sel = document.getElementById('librarySelect');

        if(!sel.value) return alert('Chọn một mục từ kho');

        name = sel.options[sel.selectedIndex].dataset.name; sourceId = sel.value;
        editSessions[li].comps.push({type:selectedType, name:name, sourceId:sourceId, cloudUrl:sel.options[sel.selectedIndex].dataset.url || '', cho_phep_xem_truoc:selectedType === 'video'});
    } else if(upP.style.display !== 'none') {
        name = document.getElementById('upName').value.trim();

        if(modalSelectedFiles.length > 0) {
            let btn = document.getElementById('btnConfirmAddContent') || document.querySelector('#modalFooterActions .wz-btn-primary');
            if(btn) { btn.dataset.originalHtml = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Uploading...'; }

            Promise.all(modalSelectedFiles.map(function(f) {
                return uploadContentFile(f, selectedType, name, si);
            })).then(function(items) {
                items.forEach(function(item) {
                    editSessions[li].comps.push(item);
                });

                if(btn) { btn.disabled = false; btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML; }

                renderEditSessions(); closeContentModal();
            }).catch(function(err) {
                if(btn) { btn.disabled = false; btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML; }
                alert('Loi upload file: ' + err.message);
            });

            return;
        } else {
            let url = document.getElementById('upUrl').value.trim();

            if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1 && url) {
                let btn = document.getElementById('btnConfirmAddContent') || document.querySelector('#modalFooterActions .wz-btn-primary');

                if(btn) { btn.dataset.originalHtml = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Dang luu...'; }

                createLectureFromUrl(selectedType, name, url, si).then(function(item) {
                    editSessions[li].comps.push(item);
                    if(!contentLibrary[selectedType]) contentLibrary[selectedType] = [];
                    contentLibrary[selectedType].push({id: item.sourceId, ten: item.name, url: item.cloudUrl, loai: selectedType});
                    if(btn) { btn.disabled = false; btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML; }
                    renderEditSessions(); closeContentModal();
                }).catch(function(err) {
                    if(btn) { btn.disabled = false; btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML; }
                    alert('Loi khi tao bai giang: ' + err.message);
                });

                return;
            }

            if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1) {
                return alert('Vui long nhap link URL hoac upload file de tao bai giang trong kho quan ly.');
            }

            if(!name && !document.getElementById('upUrl').value.trim()) return alert('Nhập tên nội dung hoặc thêm tệp');

            if(!name) name = document.getElementById('upUrl').value.trim() ? "Link liên kết" : "Chưa đặt tên";

            editSessions[li].comps.push({type:selectedType, name:name, sourceId:'', cho_phep_xem_truoc:selectedType === 'video'});
        }
    } else return alert('Chọn "Từ kho" hoặc "Upload mới"');
    
    renderEditSessions(); closeContentModal();
}

function removeContent(si, li, ii) { editSessions[li].comps.splice(ii, 1); renderEditSessions(); }

function editContent(si, li, ii) {
    let item = editSessions[li].comps[ii];
    let container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
   
    if (!container) return;

    if (container.style.display === 'block') {
        container.style.display = 'none';
        container.innerHTML = '';

        return;
    }

    if (item.type === 'doc' && (contentLibrary.flashcard || []).some(card => String(card.id) === String(item.sourceId))) {
        item.type = 'flashcard';
    }
    if (item.type === 'doc' && (contentLibrary.dialogue || []).some(dialogue => String(dialogue.id) === String(item.sourceId))) {
        item.type = 'dialogue';
    }

    if (item.type === 'flashcard') {
        container.innerHTML = renderInlineFlashcardEditor(si, li, ii, item);
        container.style.display = 'block';
        return;
    }
    if (item.type === 'dialogue') {
        container.innerHTML = renderInlineDialogueEditor(si, li, ii, item);
        container.style.display = 'block';
        renderInlineDialoguePreview(si, li, ii);
        return;
    }

    let url = '';
   
    if (item.type === 'center_exam' || item.type === 'exam') {
        if (!item.sourceId) { alert('Không tìm thấy ID đề thi.'); return; }
        container.innerHTML = renderInlineExamEditor(si, li, ii, item);
        container.style.display = 'block';
    } else if (item.type === 'hw' || item.type === 'homework') {
        if (!item.sourceId) { alert('Không tìm thấy ID bài tập.'); return; }
        container.innerHTML = '<div style="padding:20px; text-align:center"><i class="fa fa-spinner fa-spin fa-2x" style="color:#3b82f6"></i><br><span style="color:#64748b; font-size:13px; margin-top:8px; display:inline-block">Đang tải dữ liệu bài tập...</span></div>';
        container.style.display = 'block';
        
        container.innerHTML = renderInlineHomeworkEditor(si, li, ii, item, null);

        return;

        fetch('/admincp/center/bai-tap/' + item.sourceId + '/json')
            .then(res => res.json())
            .then(data => {
                if(data.error) throw new Error(data.error);
                container.innerHTML = renderInlineHomeworkEditor(si, li, ii, item, data.data);
            })
            .catch(err => {
                container.innerHTML = '<div style="padding:20px; color:#ef4444; text-align:center; font-weight:600"><i class="fa fa-exclamation-triangle"></i> Lỗi tải bài tập: ' + err.message + '</div>';
            });

    } else if (['video', 'audio', 'scorm', 'xapi', 'doc'].includes(item.type)) {
        container.innerHTML = renderInlineGenericEditor(si, li, ii, item);
        container.style.display = 'block';
    } else {
        alert('Chức năng sửa trực tiếp chưa hỗ trợ loại nội dung này.');

        return;
    }
}

function renderInlineFlashcardEditor(si, li, ii, item) {
    let options = (contentLibrary.flashcard || []).map(function(card) {
        let selected = String(card.id) === String(item.sourceId) || (!item.sourceId && card.ten === item.name) ? ' selected' : '';
        return '<option value="' + escHtml(card.id) + '"' + selected + '>' + escHtml(card.ten || 'Flashcard') + '</option>';
    }).join('');

    return '<div class="inline-editor-card">' +
        '<h5 class="inline-editor-head"><i class="fa fa-clone" style="color:#16a34a;margin-right:8px"></i>Sửa Flashcard trong buổi học</h5>' +
        '<label for="inline-flashcard-select-' + si + '-' + li + '-' + ii + '" style="display:block;font-weight:700;color:#475569;margin-bottom:8px">Chọn bộ thẻ từ kho</label>' +
        '<select id="inline-flashcard-select-' + si + '-' + li + '-' + ii + '" class="form-control"><option value="">-- Chọn Flashcard --</option>' + options + '</select>' +
        '<p style="color:#64748b;font-size:12px;margin:12px 0 0">Nội dung thẻ được quản lý trong Kho học liệu.</p>' +
        '<div class="inline-editor-footer" style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0">' +
        '<button type="button" class="btn btn-default" onclick="closeInlineEditor(' + si + ',' + li + ',' + ii + ')">Hủy</button>' +
        '<button type="button" class="btn btn-primary" onclick="saveInlineFlashcard(' + si + ',' + li + ',' + ii + ')">Cập nhật</button></div></div>';
}

function saveInlineFlashcard(si, li, ii) {
    let select = document.getElementById('inline-flashcard-select-' + si + '-' + li + '-' + ii);
    let card = (contentLibrary.flashcard || []).find(entry => String(entry.id) === select?.value);

    if (!card) return alert('Vui lòng chọn một bộ thẻ từ kho.');

    let item = editSessions[li].comps[ii];
    item.type = 'flashcard';
    item.sourceId = String(card.id);
    item.name = card.ten || 'Flashcard';
    item.url = card.file_path || '';
    item.cloudUrl = item.url;
    renderEditSessions();
}

function renderInlineDialogueEditor(si, li, ii, item) {
    const options = (contentLibrary.dialogue || []).map(function(dialogue) {
        return '<option value="' + escHtml(String(dialogue.id)) + '"' + (String(dialogue.id) === String(item.sourceId) ? ' selected' : '') + '>' + escHtml(dialogue.ten || 'Mẫu hội thoại') + '</option>';
    }).join('');
    return '<div class="inline-editor-card"><h5 class="inline-editor-head"><i class="fa fa-comments-o" style="color:#0284c7;margin-right:8px"></i>Mẫu hội thoại trong buổi học</h5>' +
        '<label for="inline-dialogue-select-' + si + '-' + li + '-' + ii + '" style="display:block;font-weight:700;color:#475569;margin-bottom:8px">Chọn mẫu từ kho</label>' +
        '<select id="inline-dialogue-select-' + si + '-' + li + '-' + ii + '" class="form-control" onchange="renderInlineDialoguePreview(' + si + ',' + li + ',' + ii + ')"><option value="">-- Chọn mẫu hội thoại --</option>' + options + '</select>' +
        '<div id="inline-dialogue-preview-' + si + '-' + li + '-' + ii + '" style="margin-top:16px"></div>' +
        '<p style="color:#64748b;font-size:12px;margin:12px 0 0">Nội dung hội thoại được quản lý trong Kho học liệu.</p>' +
        '<div class="inline-editor-footer" style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0">' +
        '<button type="button" class="btn btn-default" onclick="closeInlineEditor(' + si + ',' + li + ',' + ii + ')">Hủy</button>' +
        '<button type="button" class="btn btn-primary" onclick="saveInlineDialogue(' + si + ',' + li + ',' + ii + ')">Cập nhật</button></div></div>';
}

function renderInlineDialoguePreview(si, li, ii) {
    const select = document.getElementById('inline-dialogue-select-' + si + '-' + li + '-' + ii);
    const preview = document.getElementById('inline-dialogue-preview-' + si + '-' + li + '-' + ii);
    if (!select || !preview) return;
    const dialogue = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select.value);
    preview.replaceChildren();
    if (dialogue) window.CenterDialogueViewer.render(preview, dialogue.payload || '', dialogue.file_path || '', dialogue.ten || 'Mẫu hội thoại');
}

function saveInlineDialogue(si, li, ii) {
    const select = document.getElementById('inline-dialogue-select-' + si + '-' + li + '-' + ii);
    const dialogue = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select?.value);
    if (!dialogue) return alert('Vui lòng chọn một mẫu hội thoại từ kho.');
    const item = editSessions[li].comps[ii];
    item.type = 'dialogue';
    item.sourceId = String(dialogue.id);
    item.name = dialogue.ten || 'Mẫu hội thoại';
    item.url = dialogue.file_path || '';
    item.cloudUrl = item.url;
    renderEditSessions();
}

function showInlineFlashcardChoice(si, li, ii) {
    let item = editSessions[li]?.comps?.[ii];
    let container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
    if (item && container) container.innerHTML = renderInlineFlashcardEditor(si, li, ii, item);
}

function renderInlineGenericEditor(si, li, ii, item) {
    let safeN = escHtml(item.name || '').replace(/'/g, "&apos;").replace(/"/g, "&quot;");
    let derivedUrl = item.url || item.cloudUrl || '';

    if (!derivedUrl && item.sourceId && contentLibrary[item.type]) {
        let libItem = contentLibrary[item.type].find(x => String(x.id) === String(item.sourceId));

        if (libItem) {
            derivedUrl = libItem.url || libItem.file_path || '';
        }
    }
    let safeUrl = escHtml(derivedUrl).replace(/'/g, "&apos;").replace(/"/g, "&quot;");
    let typeName = 'Video'; let typeIcon = 'fa-play'; let typeColor = '#ef4444'; let linkLabel = 'Link đến video'; let libLabel = 'Chọn video có sẵn';
    let isVideo = item.type === 'video';

    if (item.type === 'scorm') { typeName = 'SCORM'; typeIcon = 'fa-cube'; typeColor = '#a855f7'; linkLabel = 'Link file scorm'; libLabel = 'Chọn scorm từ thư viện'; }
    else if (item.type === 'xapi') { typeName = 'xAPI'; typeIcon = 'fa-link'; typeColor = '#3b82f6'; linkLabel = 'Link file xapi'; libLabel = 'Chọn xapi từ thư viện'; }
    else if (item.type === 'doc') { typeName = 'Tài liệu'; typeIcon = 'fa-file-pdf-o'; typeColor = '#f97316'; linkLabel = 'Link tài liệu'; libLabel = 'Chọn tài liệu từ thư viện'; }
    else if (item.type === 'audio') { typeName = 'Audio'; typeIcon = 'fa-music'; typeColor = '#10b981'; linkLabel = 'Link audio'; libLabel = 'Chọn audio từ thư viện'; }

    let libOptionsHtml = '<option value="">-- Chọn file --</option>';
    let availableLibs = contentLibrary[item.type] || [];

    availableLibs.forEach(function(libItem) {
        let val = libItem.url || libItem.file_path || libItem.file_name || '';
        let name = libItem.ten || '';
        let safeName = escHtml(name).replace(/"/g, "&quot;");
        libOptionsHtml += '<option value="' + val + '" data-name="' + safeName + '">' + safeName + '</option>';
    });

    let acceptTypes = '';

    if (item.type === 'video') acceptTypes = '.mp4,.mov,.avi,.mkv,.webm';
    else if (item.type === 'audio') acceptTypes = '.mp3,.wav,.ogg';
    else if (item.type === 'doc') acceptTypes = '.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf';
    else if (item.type === 'scorm' || item.type === 'xapi') acceptTypes = '.zip';

    let html = `
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,.05); position:relative; margin-top:8px;">
        <h5 style="margin-top:0; font-weight:700; color:#1e293b; margin-bottom:16px;">
            <span style="background:${typeColor};color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;font-size:12px"><i class="fa ${typeIcon}"></i></span>
            Sửa Nội Dung ${typeName}
        </h5>
        
        <div style="margin-bottom:15px">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Tên bài học/Nội dung *</label>
            <input type="text" id="inline-gen-name-${si}-${li}-${ii}" class="form-control" value="${safeN}" style="border-radius:8px">
        </div>
        
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:15px;">
            <div style="flex:1">
                <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:5px;">${linkLabel}</label>
                <input type="text" id="inline-gen-url-${si}-${li}-${ii}" class="form-control" value="${safeUrl}" style="border-radius:8px">
            </div>
            <div style="margin-top:22px;">
                <button type="button" class="btn btn-default" style="border-radius:8px; font-weight:600; border:1px solid #cbd5e1; padding:8px 16px; color:#475569" onclick="previewInlineGeneric(${si},${li},${ii}, '${item.type}')"><i class="fa fa-play"></i> Xem trước</button>
            </div>
        </div>
        
        <div id="inline-gen-preview-box-${si}-${li}-${ii}" style="border:1px solid #cbd5e1; border-radius:8px; padding:20px; text-align:center; margin-bottom:15px; display:none; background:#f1f5f9;">
        </div>

        <div style="display:flex; justify-content:center; gap:20px; margin-bottom:15px; font-size:13px; font-weight:600">
            <label style="color:#2563eb; cursor:pointer; margin:0" id="inline-gen-upload-btn-${si}-${li}-${ii}">
                <i class="fa fa-cloud-upload"></i> Upload (Tải lên)
                <input type="file" style="display:none" accept="${acceptTypes}" onchange="handleInlineUpload(this, ${si}, ${li}, ${ii})">
            </label>
            <span style="color:#94a3b8">Hoặc</span>
            <a href="javascript:void(0)" style="color:#2563eb" onclick="toggleInlineLibrarySelect(${si},${li},${ii})"><i class="fa fa-list"></i> ${libLabel}</a>
        </div>
        
        <div id="inline-gen-lib-container-${si}-${li}-${ii}" style="display:none; margin-bottom:15px; background:#eff6ff; padding:15px; border-radius:8px; border:1px dashed #bfdbfe;">
            <label style="font-size:12px; font-weight:600; color:#1e40af; display:block; margin-bottom:5px;">Chọn từ thư viện hệ thống</label>
            <div style="display:flex; gap:10px;">
                <select id="inline-gen-lib-select-${si}-${li}-${ii}" class="form-control" style="border-radius:8px; flex:1">
                    ${libOptionsHtml}
                </select>
                <button type="button" class="btn btn-primary" style="border-radius:8px;" onclick="applyInlineLibraryFile(${si},${li},${ii})">Chọn</button>
            </div>
        </div>
        `;

    if (item.type === 'doc' && (contentLibrary.flashcard || []).length) {
        html += '<button type="button" class="btn btn-default" style="margin-bottom:15px;color:#15803d;border-color:#bbf7d0" onclick="showInlineFlashcardChoice(' + si + ',' + li + ',' + ii + ')"><i class="fa fa-clone"></i> Dùng Flashcard từ kho</button>';
    }
        
    if (isVideo) {
        let safeDesc = escHtml(item.mo_ta || '');
        let isPreview = item.cho_phep_xem_truoc ? 'checked' : '';
        html += `
        <div style="margin-bottom:15px">
            <label style="font-weight:600; font-size:13px; color:#475569; display:flex; align-items:center; gap:8px">
                <input type="checkbox" id="inline-gen-convert-${si}-${li}-${ii}" checked disabled> Convert link (Luôn bật)
            </label>
        </div>
        <div style="margin-bottom:15px">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Mô tả video</label>
            <textarea id="inline-gen-desc-${si}-${li}-${ii}" class="form-control" rows="3" style="border-radius:8px" placeholder="Nhập mô tả cho video">${safeDesc}</textarea>
        </div>
        <div style="margin-bottom:20px">
            <label style="font-weight:600; font-size:13px; color:#475569; display:flex; align-items:center; gap:8px">
                <input type="checkbox" id="inline-gen-preview-allowed-${si}-${li}-${ii}" ${isPreview}> Cho phép xem trước
            </label>
        </div>
        `;
    }

    html += `
        <div style="display:flex; justify-content:flex-end; gap:10px; border-top:1px solid #e2e8f0; padding-top:15px;">
            <button type="button" class="btn btn-default" style="border-radius:8px; font-weight:600" onclick="closeInlineEditor(${si},${li},${ii})">Hủy</button>
            <button type="button" class="btn btn-danger" style="border-radius:8px; font-weight:600; background:#ef4444; border:none; color:#fff; padding:6px 20px" onclick="saveInlineGeneric(${si},${li},${ii})">Cập nhật</button>
        </div>
    </div>
    `;
    return html;
}

function renderInlineHomeworkEditor(si, li, ii, item, hwData) {
    let safeN = escHtml((hwData && hwData.ten) || item.name || '');
    
    let libOptionsHtml = '<option value="">-- Chọn bài tập --</option>';

    if (contentLibrary['hw']) {
        contentLibrary['hw'].forEach(libItem => {
            let safeName = escHtml(libItem.ten);
            let sel = (libItem.id == item.sourceId) ? 'selected' : '';
            libOptionsHtml += '<option value="' + libItem.id + '" data-name="' + safeName + '" ' + sel + '>' + safeName + '</option>';
        });
    }

    let html = `
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,.05); position:relative; margin-top:8px;">
        <h5 style="margin-top:0; font-weight:700; color:#1e293b; margin-bottom:16px;">
            <span style="background:#8b5cf6;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;font-size:12px"><i class="fa fa-book"></i></span>
            Sửa Nội Dung Bài Tập Về Nhà
            <button type="button" class="btn btn-xs btn-default pull-right" onclick="closeInlineEditor(${si},${li},${ii})" style="border-radius:6px"><i class="fa fa-times"></i> Đóng</button>
        </h5>
        
        <div style="display:flex; justify-content:center; gap:20px; margin-bottom:15px; font-size:13px; font-weight:600; padding-bottom:15px; border-bottom:1px solid #e2e8f0;">
            <a href="javascript:void(0)" style="color:#2563eb" onclick="toggleInlineHwLibrarySelect(${si},${li},${ii})"><i class="fa fa-list"></i> Chọn bài tập từ thư viện</a>
            <span style="color:#94a3b8">|</span>
            <label style="color:#8b5cf6; cursor:pointer; margin:0; font-weight:600">
                <i class="fa fa-upload"></i> Upload từ máy (Tạo mới)
                <input type="file" style="display:none" accept=".doc,.docx,.pdf,.xls,.xlsx,.zip" onchange="handleInlineHomeworkUpload(this, ${si}, ${li}, ${ii})">
            </label>
        </div>
        
        <div id="inline-hw-lib-container-${si}-${li}-${ii}" style="display:none; margin-bottom:15px; background:#eff6ff; padding:15px; border-radius:8px; border:1px dashed #bfdbfe;">
            <label style="font-size:12px; font-weight:600; color:#1e40af; display:block; margin-bottom:5px;">Chọn từ thư viện hệ thống</label>
            <div style="display:flex; gap:10px;">
                <select id="inline-hw-lib-select-${si}-${li}-${ii}" class="form-control" style="border-radius:8px; flex:1">
                    ${libOptionsHtml}
                </select>
                <button type="button" class="btn btn-primary" style="border-radius:8px;" onclick="applyInlineLibraryHw(${si},${li},${ii})">Thay đổi</button>
            </div>
            <small style="display:block; color:#64748b; margin-top:5px;">Lưu ý: Bạn có thể chọn bài tập khác để thay thế bài tập hiện tại.</small>
        </div>

        <div style="width:100%; height:750px; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0; position:relative;">
            <div id="inline-hw-loader-${si}-${li}-${ii}" style="position:absolute; top:0; left:0; right:0; bottom:0; background:#f8fafc; display:flex; justify-content:center; align-items:center; z-index:10;">
                <div style="text-align:center;">
                    <i class="fa fa-spinner fa-spin" style="font-size:28px; color:#8b5cf6; margin-bottom:12px;"></i>
                    <div style="font-weight:600; color:#475569;">Đang tải giao diện bài tập...</div>
                    <div style="font-size:12px; color:#94a3b8; margin-top:4px;">Vui lòng đợi giây lát</div>
                </div>
            </div>
            <iframe onload="document.getElementById('inline-hw-loader-${si}-${li}-${ii}').style.display='none'" src="/admincp/center/bai-tap/${item.sourceId}/sua?embed=program&si=${si}&li=${li}&ii=${ii}&program_id={{ isset($program) ? $program->id : '' }}" style="width:100%; height:100%; border:none;"></iframe>
        </div>
    </div>
    `;
    return html;
}

function toggleInlineHwLibrarySelect(si, li, ii) {
    let libBox = document.getElementById('inline-hw-lib-container-' + si + '-' + li + '-' + ii);
    libBox.style.display = libBox.style.display === 'none' ? 'block' : 'none';
}

function applyInlineLibraryHw(si, li, ii) {
    let select = document.getElementById('inline-hw-lib-select-' + si + '-' + li + '-' + ii);

    if (!select.value) return alert('Vui lòng chọn một bài tập từ thư viện');
    
    let opt = select.options[select.selectedIndex];
    let newId = select.value;
    let newName = opt.dataset.name;
    let item = editSessions[li].comps[ii];
    item.sourceId = newId;
    item.name = newName;
    
    renderEditSessions();
    alert('Đã đổi sang bài tập: ' + newName);
}

function handleInlineHomeworkUpload(input, si, li, ii) {
    if (!input.files || !input.files[0]) return;
   
    let file = input.files[0];
    let csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value;
    let fd = new FormData();
    fd.append('_token', csrfToken);
    fd.append('ten', file.name.split('.').slice(0, -1).join('.'));
    fd.append('loai_bai_tap', 'file');
    fd.append('files[0][file]', file);
    fd.append('files[0][ghi_chu]', '');
    
    if (window.currentEditingSubjectId) {
        fd.append('monhoc_id', window.currentEditingSubjectId);
    }
    
    fd.append('program_id', "{{ isset($program) ? $program->id : '' }}");
    fetch('/admincp/center/bai-tap/them-ajax', {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if(data.error) throw new Error(data.error);

        if(!data.id) throw new Error('Không nhận được ID bài tập.');
        
        let item = editSessions[li].comps[ii];
        item.sourceId = String(data.id);
        item.name = data.ten;
        
        if (!contentLibrary['hw']) contentLibrary['hw'] = [];

        contentLibrary['hw'].push({id: String(data.id), ten: data.ten});
        
        alert('Upload thành công! Đã tạo bài tập mới từ file của bạn.');
        closeInlineEditor(si, li, ii);
        renderEditSessions();
    })
    .catch(err => {
        alert('Lỗi upload: ' + err.message);
    });
    
    input.value = '';
}

function escHtml(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function closeInlineEditor(si, li, ii) {
    let container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);

    if(container) {
        container.style.display = 'none';
        container.innerHTML = '';
    }
}

function renderInlineExamEditor(si, li, ii, item) {
    let safeN = escHtml(item.name || '');
    
    let libOptionsHtml = '<option value="">-- Chọn đề thi --</option>';
    let itemType = String(item.type || '').toLowerCase();
    let examLibs = itemType === 'center_exam' ? (contentLibrary['center_exam'] || []) : (contentLibrary['exam'] || []);

    examLibs.forEach(libItem => {
        let safeName = escHtml(libItem.ten);
        let sel = (libItem.id == item.sourceId) ? 'selected' : '';
        libOptionsHtml += '<option value="' + libItem.id + '" data-name="' + safeName + '" ' + sel + '>' + safeName + '</option>';
    });

    let html = `
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,.05); position:relative; margin-top:8px;">
        <h5 style="margin-top:0; font-weight:700; color:#1e293b; margin-bottom:16px;">
            <span style="background:#ef4444;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;font-size:12px"><i class="fa fa-file-text-o"></i></span>
            Sửa Nội Dung Đề Thi
            <button type="button" class="btn btn-xs btn-default pull-right" onclick="closeInlineEditor(${si},${li},${ii})" style="border-radius:6px"><i class="fa fa-times"></i> Đóng</button>
        </h5>
        
        <div style="display:flex; justify-content:center; gap:20px; margin-bottom:15px; font-size:13px; font-weight:600; padding-bottom:15px; border-bottom:1px solid #e2e8f0;">
            <a href="javascript:void(0)" style="color:#2563eb" onclick="toggleInlineExamLibrarySelect(${si},${li},${ii})"><i class="fa fa-list"></i> Chọn đề thi từ thư viện</a>

        </div>
        
        <div id="inline-exam-lib-container-${si}-${li}-${ii}" style="display:none; margin-bottom:15px; background:#eff6ff; padding:15px; border-radius:8px; border:1px dashed #bfdbfe;">
            <label style="font-size:12px; font-weight:600; color:#1e40af; display:block; margin-bottom:5px;">Chọn từ thư viện hệ thống</label>
            <div style="display:flex; gap:10px;">
                <select id="inline-exam-lib-select-${si}-${li}-${ii}" class="form-control" style="border-radius:8px; flex:1">
                    ${libOptionsHtml}
                </select>
                <button type="button" class="btn btn-primary" style="border-radius:8px;" onclick="applyInlineLibraryExam(${si},${li},${ii})">Thay đổi</button>
            </div>
            <small style="display:block; color:#64748b; margin-top:5px;">Lưu ý: Bạn có thể chọn đề thi khác để thay thế đề thi hiện tại.</small>
        </div>

        <div style="width:100%; height:800px; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0; position:relative;">
            <div id="inline-exam-loader-${si}-${li}-${ii}" style="position:absolute; top:0; left:0; right:0; bottom:0; background:#f8fafc; display:flex; justify-content:center; align-items:center; z-index:10;">
                <div style="text-align:center;">
                    <i class="fa fa-spinner fa-spin" style="font-size:28px; color:#ef4444; margin-bottom:12px;"></i>
                    <div style="font-weight:600; color:#475569;">Đang tải giao diện đề thi...</div>
                    <div style="font-size:12px; color:#94a3b8; margin-top:4px;">Vui lòng đợi giây lát</div>
                </div>
            </div>
            <iframe onload="handleInlineExamFrameLoad(this, ${si}, ${li}, ${ii})" src="/admincp/center/thi/${item.sourceId}?embed=program&si=${si}&li=${li}&ii=${ii}" style="width:100%; height:100%; border:none;"></iframe>
        </div>
    </div>
    `;
    return html;
}

function toggleInlineExamLibrarySelect(si, li, ii) {
    let libBox = document.getElementById('inline-exam-lib-container-' + si + '-' + li + '-' + ii);
    libBox.style.display = libBox.style.display === 'none' ? 'block' : 'none';
}

function applyInlineLibraryExam(si, li, ii) {
    let select = document.getElementById('inline-exam-lib-select-' + si + '-' + li + '-' + ii);

    if (!select.value) return alert('Vui lòng chọn một đề thi!');
    
    let opt = select.options[select.selectedIndex];
    let newId = select.value;
    let newName = opt.dataset.name;
    let item = editSessions[li].comps[ii];
    item.sourceId = newId;
    item.name = newName;
    
    renderEditSessions();
    alert('Đã đổi sang đề thi: ' + newName);
}



function toggleInlineLibrarySelect(si, li, ii) {
    let libBox = document.getElementById('inline-gen-lib-container-' + si + '-' + li + '-' + ii);
    libBox.style.display = libBox.style.display === 'none' ? 'block' : 'none';
}

function applyInlineLibraryFile(si, li, ii) {
    let select = document.getElementById('inline-gen-lib-select-' + si + '-' + li + '-' + ii);
    let urlInput = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii);
    let nameInput = document.getElementById('inline-gen-name-' + si + '-' + li + '-' + ii);
    
    if (!select.value) return alert('Vui lòng chọn một file từ thư viện');
    
    let opt = select.options[select.selectedIndex];
    urlInput.value = select.value;  
    let currentName = nameInput.value.trim();
    
    if (!currentName || currentName === 'Link liên kết' || currentName === 'Chưa đặt tên') {
        nameInput.value = opt.getAttribute('data-name') || select.value;
    }
    
    document.getElementById('inline-gen-lib-container-' + si + '-' + li + '-' + ii).style.display = 'none';
}

function saveInlineGeneric(si, li, ii) {
    let item = editSessions[li].comps[ii];
    let newName = document.getElementById('inline-gen-name-' + si + '-' + li + '-' + ii).value.trim();
    let newUrl = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii).value.trim();
    
    if (!newName) return alert('Vui lòng nhập tên nội dung');

    if (!newUrl) return alert('Vui lòng nhập link URL');
    
    item.name = newName;
    item.url = newUrl;
    item.cloudUrl = newUrl;
    
    if (item.type === 'video') {
        let isPreviewAllowed = document.getElementById('inline-gen-preview-allowed-' + si + '-' + li + '-' + ii).checked;
        let newDesc = document.getElementById('inline-gen-desc-' + si + '-' + li + '-' + ii).value.trim();
        
        item.convert_link = true;
        item.cho_phep_xem_truoc = isPreviewAllowed;
        item.mo_ta = newDesc;
    }
    
    if (item.sourceId && ['video', 'audio', 'scorm', 'xapi'].includes(item.type)) {
        let isYouTube = newUrl.includes('youtube.com') || newUrl.includes('youtu.be') || newUrl.includes('youtube-nocookie.com');
        let stType = isYouTube ? 'public' : 'r2';  
        let fd = new FormData();
        
        fd.append('_token', document.querySelector('input[name="_token"]').value);
        fd.append('ten', newName);
        fd.append('url', newUrl);
        fd.append('loai', item.type);
        fd.append('storage_type', stType);
        
        if (item.mo_ta) {
            fd.append('mo_ta', item.mo_ta);
        }

        fetch('/admincp/center/bai-giang/' + item.sourceId + '/sua', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: fd
        }).catch(err => console.error('Error updating library data:', err));
    }
    
    renderEditSessions();
}

function getSimpleVideoEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let host = parsed.hostname.toLowerCase();
        let path = parsed.pathname.replace(/^\/+/, '');
       
        if (host.includes('youtu.be')) return 'https://www.youtube-nocookie.com/embed/' + (path.split('/')[0]||'') + '?autoplay=1';

        if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
            let v = parsed.searchParams.get('v') || path.split('/')[1] || '';
            return 'https://www.youtube-nocookie.com/embed/' + v + '?autoplay=1';
        }
        if (host.includes('vimeo.com')) {
            let m = path.match(/(?:video\/)?(\d+)/);
            if (m) return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
        }
      
        return '';
    } catch(e) { return ''; }
}

function previewInlineGeneric(si, li, ii, type) {
    let url = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii).value.trim();
    let box = document.getElementById('inline-gen-preview-box-' + si + '-' + li + '-' + ii);
  
    if (!url) return alert('Vui lòng nhập link để xem trước'); 

    if (type === 'video' && window.CurriculumEditor && window.CurriculumEditor.renderPreviewForUrl) {
        window.CurriculumEditor.renderPreviewForUrl(url, type, box);
    } else if (type === 'video') {
        box.style.display = 'block';
        let embedUrl = getSimpleVideoEmbedUrl(url);
      
        if (embedUrl) {
            box.innerHTML = '<div style="position:relative;padding-top:56.25%;width:100%;"><iframe src="' + escAttr(embedUrl) + '" style="position:absolute;inset:0;width:100%;height:100%;border:none;border-radius:8px" allowfullscreen></iframe></div>';
        } else {
            box.innerHTML = '<video controls style="width:100%;border-radius:8px;background:#000;max-height:400px" preload="metadata"><source src="' + escAttr(url) + '"></video>';
        }
    } else if (type === 'audio') {
        box.style.display = 'block';
        box.innerHTML = '<audio controls style="width:100%"><source src="' + escAttr(url) + '"></audio>';
    } else if (type === 'doc') {
        box.style.display = 'block';
       
        if (url.toLowerCase().endsWith('.pdf')) {
            let pdfUrl = url.includes('#') ? url : url + '#toolbar=0';
            box.innerHTML = '<iframe src="' + escAttr(pdfUrl) + '" style="width:100%;height:500px;border:none;border-radius:8px"></iframe>';
        } else {
            let encodedUrl = encodeURIComponent(url);
            let isOffice = url.match(/\.(doc|docx|xls|xlsx|ppt|pptx)$/i);
            let viewerUrl = isOffice
                ? 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodedUrl
                : 'https://docs.google.com/gview?url=' + encodedUrl + '&embedded=true';
            box.innerHTML = '<iframe src="' + escAttr(viewerUrl) + '" style="width:100%;height:500px;border:none;border-radius:8px"></iframe>';
        }
    } else {
        box.style.display = 'block';
        box.innerHTML = '<iframe src="' + escAttr(url) + '" style="width:100%;height:600px;border:none;border-radius:8px;background:#fff"></iframe>';
    }
}


function initEditors() {
    if (typeof ClassicEditor !== 'undefined') {
        const textareas = document.querySelectorAll('#btItemsContainer textarea');
        textareas.forEach(ta => {
            if (!editors[ta.id]) {
                ClassicEditor.create(document.getElementById(ta.id))
                    .then(editor => { editors[ta.id] = editor; })
                    .catch(error => console.error(error));
            }
        });
    }
}

function addBtItem() {
    const uid = Date.now() + '_' + btItemIndex++;
    const html = `
                        <div class="bt-item-row" id="row_item_${uid}" style="background:#fff;padding:16px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:12px">
                            <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                                <span style="font-size:12px;font-weight:600;color:#64748b"><i class="fa fa-pencil"></i> Nội dung mới</span>
                                <button type="button" class="btn btn-xs btn-danger" onclick="removeBtItem('${uid}')"><i class="fa fa-trash"></i> Xóa</button>
                            </div>
                            <textarea name="items[${uid}][noi_dung]" id="editor_${uid}" class="form-control" rows="3"></textarea>
                            <input type="text" name="items[${uid}][ghi_chu]" class="form-control" placeholder="Ghi chú thêm cho nội dung này (không bắt buộc)..." style="margin-top:10px;border-radius:8px;font-size:12px">
                        </div>
                    `;
    document.getElementById('btItemsContainer').insertAdjacentHTML('beforeend', html);

    if (typeof ClassicEditor !== 'undefined') {
        ClassicEditor.create(document.getElementById('editor_' + uid))
            .then(editor => { editors['editor_' + uid] = editor; })
            .catch(error => console.error(error));
    }
}

function removeBtItem(uid) {
  
    if (editors['editor_' + uid]) {
        editors['editor_' + uid].destroy();
        delete editors['editor_' + uid];
    }

    const row = document.getElementById('row_item_' + uid);
    if (row) row.remove();
}

function addBtFile() {
    const uid = Date.now() + '_' + btFileIndex++;
    const html = `
                        <div class="bt-file-row" id="row_file_${uid}" style="background:#fff;padding:12px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:10px;display:flex;gap:12px;align-items:center">
                            <input type="file" name="files[${uid}][file]" class="form-control" required style="flex:1;border-radius:8px">
                            <input type="text" name="files[${uid}][ghi_chu]" class="form-control" placeholder="Mô tả ngắn gọn về file..." style="flex:1;border-radius:8px">
                            <button type="button" class="btn btn-sm btn-danger" onclick="document.getElementById('row_file_${uid}').remove()" style="height:34px;border-radius:8px"><i class="fa fa-trash"></i></button>
                        </div>
                    `
    document.getElementById('btFilesContainer').insertAdjacentHTML('beforeend', html);
}

function getHomeworkMode() {
    return document.querySelector('#formCreateHw input[name="loai_bai_tap"]:checked')?.value || 'file';
}

function roundQuizValue(value) {
    return Math.round((Number(value) + Number.EPSILON) * 100) / 100;
}

function updatePassScorePreview() {
    const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
    const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
    const hint = document.getElementById('homeworkPassHint');
   
    if (!hint) return;

    if (!(totalScore > 0)) {
        hint.textContent = 'Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.';
        return;
    }

    const passScore = roundQuizValue(totalScore * Math.max(0, Math.min(100, passPercent)) / 100);
    hint.textContent = `Điểm đạt tối thiểu: ${passScore} / ${roundQuizValue(totalScore)} điểm (${Math.max(0, Math.min(100, passPercent))}%).`;
}

function detectQuizQuestionTypeCounts() {
    const cards = Array.from(document.querySelectorAll('#btQuestionsContainer .q-compact-card'));
    let objective = 0;
    let essay = 0;

    cards.forEach(card => {
        const objectiveCount = parseInt(card.getAttribute('data-objective-count') || '0', 10);
        const essayCount = parseInt(card.getAttribute('data-essay-count') || '0', 10);
        objective += Number.isNaN(objectiveCount) ? 0 : objectiveCount;
        essay += Number.isNaN(essayCount) ? 0 : essayCount;
    });
    
    return { total: objective + essay, objective, essay };
}

function syncQuizPublishMode(summary) {
    const publishSelect = document.getElementById('quiz_result_publish_mode');
    const hint = document.getElementById('quizPublishModeHint');
   
    if (!publishSelect) return;

    const hasEssay = summary.essay > 0;
    const afterManualOption = publishSelect.querySelector('option[value="after_manual_grade"]');
    const autoOption = publishSelect.querySelector('option[value="immediate_auto"]');
    const manualOption = publishSelect.querySelector('option[value="manual_publish"]');
   
    if (afterManualOption) afterManualOption.disabled = !hasEssay;

    if (autoOption) autoOption.disabled = hasEssay;

    if (manualOption) manualOption.disabled = false;

    if (hasEssay) {
        publishSelect.value = 'after_manual_grade';
        publishSelect.dataset.locked = '1';
        publishSelect.style.pointerEvents = 'none';
        publishSelect.style.background = '#fffbeb';
    } else {
        if (publishSelect.value === 'after_manual_grade') publishSelect.value = 'manual_publish';
        publishSelect.dataset.locked = '0';
        publishSelect.style.pointerEvents = 'auto';
        publishSelect.style.background = '#fff';
    }
   
    if (hint) {
        hint.textContent = hasEssay
            ? 'Bài có câu cần chấm tay nên kết quả chỉ được công bố sau khi giáo viên chấm xong.'
            : 'Với bài chỉ có câu trắc nghiệm tự động, bạn có thể chọn hiển thị ngay sau khi nộp hoặc chờ công bố.';
    }
}

function updateQuizConfigSummary(changedField = null) {
    const summary = detectQuizQuestionTypeCounts();
    const totalQuestionsInput = document.getElementById('quiz_total_questions');
    const totalScoreInput = document.getElementById('homework_total_score');
    const autoCountInput = document.getElementById('quiz_auto_question_count');
    const essayCountInput = document.getElementById('quiz_essay_question_count');
    const autoScoreInput = document.getElementById('quiz_auto_score_max');
    const essayScoreInput = document.getElementById('quiz_essay_score_max');
    const summaryText = document.getElementById('quizConfigSummaryText');
   
    if (totalQuestionsInput) totalQuestionsInput.value = summary.total;

    if (autoCountInput) autoCountInput.value = summary.objective;

    if (essayCountInput) essayCountInput.value = summary.essay;

    if (!totalScoreInput || !autoScoreInput || !essayScoreInput) {
        updatePassScorePreview();
        syncQuizPublishMode(summary);
      
        return summary;
    }

    const totalScore = roundQuizValue(parseFloat(totalScoreInput.value) || 0);
    const hasMixed = summary.objective > 0 && summary.essay > 0;
    autoScoreInput.disabled = summary.objective === 0;
    essayScoreInput.disabled = summary.essay === 0;
    autoScoreInput.style.background = summary.objective === 0 ? '#f8fafc' : '#fff';
    essayScoreInput.style.background = summary.essay === 0 ? '#f8fafc' : '#fff';
   
    if (summary.objective === 0) autoScoreInput.value = '';

    if (summary.essay === 0) essayScoreInput.value = '';

    if (summary.total === 0) {
        autoScoreInput.value = '';
        essayScoreInput.value = '';
    } else if (!hasMixed) {
        if (summary.objective > 0) {
            autoScoreInput.value = totalScore > 0 ? totalScore : '';
            essayScoreInput.value = '';
        } else {
            autoScoreInput.value = '';
            essayScoreInput.value = totalScore > 0 ? totalScore : '';
        }
    } else {
        const totalSafe = totalScore > 0 ? totalScore : summary.total;

        if (changedField === 'auto') {
            const autoScore = roundQuizValue(parseFloat(autoScoreInput.value) || 0);
            essayScoreInput.value = autoScore <= totalSafe ? roundQuizValue(totalSafe - autoScore) : '';
        } else if (changedField === 'essay') {
            const essayScore = roundQuizValue(parseFloat(essayScoreInput.value) || 0);
            autoScoreInput.value = essayScore <= totalSafe ? roundQuizValue(totalSafe - essayScore) : '';
        } else {
            const currentAuto = parseFloat(autoScoreInput.value);
            const currentEssay = parseFloat(essayScoreInput.value);
            const shouldRedistribute = (!(currentAuto > 0) && !(currentEssay > 0)) || changedField === 'total';

            if (shouldRedistribute) {
                const autoScore = roundQuizValue(totalSafe * (summary.objective / summary.total));
                autoScoreInput.value = autoScore;
                essayScoreInput.value = roundQuizValue(totalSafe - autoScore);
            } else if (currentAuto > 0 && !(currentEssay > 0)) {
                essayScoreInput.value = roundQuizValue(totalSafe - currentAuto);
            } else if (currentEssay > 0 && !(currentAuto > 0)) {
                autoScoreInput.value = roundQuizValue(totalSafe - currentEssay);
            }
        }
    }
    updatePassScorePreview();
    syncQuizPublishMode(summary);
    
    if (summaryText) {
        if (summary.total === 0) {
            summaryText.textContent = 'Chưa có câu hỏi nào trong bài trắc nghiệm.';
        } else if (summary.objective > 0 && summary.essay > 0) {
            summaryText.textContent = `Bài trắc nghiệm hỗn hợp gồm ${summary.objective} câu tự động và ${summary.essay} câu chấm tay.`;
        } else if (summary.objective > 0) {
            summaryText.textContent = `Bài trắc nghiệm tự động gồm ${summary.objective} câu.`;
        } else {
            summaryText.textContent = `Bài trên hệ thống gồm ${summary.essay} câu cần chấm tay.`;
        }
    }
   
    return summary;
}

function syncHomeworkModeUI() {
    const mode = getHomeworkMode();
    const quizSection = document.getElementById('modeQuiz');
    const fileSection = document.getElementById('modeFile');
    const textSection = document.getElementById('modeText');
    const quizConfigPanel = document.getElementById('quizConfigPanel');
    
    if (quizConfigPanel) quizConfigPanel.style.display = mode === 'quiz' ? 'block' : 'none';

    if (quizSection) quizSection.style.display = mode === 'quiz' ? 'block' : 'none';

    if (fileSection) fileSection.style.display = mode === 'file' ? 'block' : 'none';

    if (textSection) textSection.style.display = mode === 'file' ? 'block' : 'none';

    if (mode === 'quiz') updateQuizConfigSummary();
    else updatePassScorePreview();
}

function validateHomeworkForm() {
    const mode = getHomeworkMode();
    const summary = updateQuizConfigSummary();
    const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
    const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
    const autoScore = parseFloat(document.getElementById('quiz_auto_score_max')?.value || 0);
    const essayScore = parseFloat(document.getElementById('quiz_essay_score_max')?.value || 0);
  
    if (mode === 'file' && summary.total > 0) {
        alert('Bài tập dạng file không được tạo câu hỏi trắc nghiệm trên hệ thống.');

        return false;
    }

    if (mode === 'quiz' && summary.total === 0) {
        alert('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi.');

        return false;
    }

    if (!(totalScore > 0)) {
        alert('Vui lòng cấu hình tổng số điểm của bài tập lớn hơn 0.');

        return false;
    }

    if (passPercent < 0 || passPercent > 100) {
        alert('Phần trăm đạt phải nằm trong khoảng từ 0 đến 100.');

        return false;
    }

    if (mode === 'quiz' && summary.objective > 0 && summary.essay > 0) {
        if (!(autoScore > 0) || !(essayScore > 0)) {
            alert('Bài trắc nghiệm hỗn hợp phải có điểm cho cả phần tự động và phần chấm tay.');

            return false;
        }

        if (Math.abs(roundQuizValue(autoScore + essayScore) - roundQuizValue(totalScore)) > 0.01) {
            alert('Tổng điểm phần tự động và phần chấm tay phải bằng tổng số điểm toàn bài.');

            return false;
        }
    }
   
    return true;
}

function toggleQuestionPicker() {
    const p = document.getElementById('questionPicker');
    p.style.display = p.style.display === 'none' ? 'block' : 'none';
   
    if (p.style.display !== 'none') {
        searchQuestions(document.getElementById('qSearchInput')?.value || '');
    }
}

function setQuestionPickerFilter(filter) {
    window._questionPickerFilter = filter || 'all';
    updateQuestionFilterButtons();
    
    if (!Array.isArray(window._searchData) || window._searchData.length === 0) {
        searchQuestions(document.getElementById('qSearchInput')?.value || '');

        return;
    }
    renderQuestionSearchResults(window._searchData || []);
}

function updateQuestionFilterButtons() {
    const styles = {
        all: { active: ['#fff7ed', '#fb923c', '#c2410c'], inactive: ['#fff', '#fdba74', '#9a3412'] },
        group: { active: ['#f3e8ff', '#c4b5fd', '#7c3aed'], inactive: ['#fff', '#e9d5ff', '#7c3aed'] },
        single: { active: ['#ecfeff', '#67e8f9', '#0f766e'], inactive: ['#fff', '#bae6fd', '#0f766e'] }
    };
    ['all', 'group', 'single'].forEach(key => {
        const btn = document.getElementById(`qFilter_${key}`);
      
        if (!btn) return;

        const mode = window._questionPickerFilter === key ? 'active' : 'inactive';
        const [bg, border, color] = styles[key][mode];
        btn.style.background = bg;
        btn.style.borderColor = border;
        btn.style.color = color;
    });
}

function isQuestionGroupItem(item) {
    return String(item?.source || '').toLowerCase() === 'group';
}
function getQuestionRowKey(item) {
    const source = String(item?.source || item?.question_source || '').toLowerCase() || 'bank';
    
    return `${source}_${item?.id}`;
}
function getQuestionPreviewText(content) {
    const holder = document.createElement('div');
    holder.innerHTML = String(content || '');
  
    return (holder.textContent || holder.innerText || '').replace(/\s+/g, ' ').trim();
}

function renderGroupChildren(group, idx) {
    const children = Array.isArray(group.children) ? group.children : [];
   
    if (!children.length) return '<div style="padding:12px 16px;color:#94a3b8;font-size:12px">Bấm mở nhóm để tải danh sách câu hỏi con.</div>';

    return `
        <div style="padding:0 14px 14px">
            <div style="display:flex;justify-content:flex-end;margin:8px 0 10px">
                <button type="button" class="btn btn-xs" onclick="addAllQuestionsFromGroup(window._searchData[${idx}])" style="border-radius:999px;padding:6px 12px;background:#7c3aed;color:#fff;border:none;font-weight:700">
                    <i class="fa fa-object-group"></i> Chọn cả nhóm
                </button>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
                ${children.map((child, childIdx) => `
                    <div style="display:flex;gap:10px;align-items:flex-start;justify-content:space-between;padding:10px 12px;border-radius:10px;background:#fff;border:1px solid #e9d5ff">
                        <div style="flex:1;min-width:0">
                            <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin-bottom:4px">
                                <span style="font-size:10px;font-weight:800;color:#6d28d9;background:#f3e8ff;padding:2px 6px;border-radius:999px">Câu ${childIdx + 1}</span>
                                <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:2px 6px;border-radius:999px">${escHtml(child.loai || '')}</span>
                            </div>
                            <div style="font-size:12.5px;color:#1e293b;line-height:1.5">${escHtml(getQuestionPreviewText(child.noi_dung || ''))}</div>
                        </div>
                        <button type="button" class="btn btn-xs btn-primary" onclick="addQuestionToBt(window._searchData[${idx}].children[${childIdx}])" style="border-radius:6px;padding:4px 12px;height:30px;font-weight:600;min-width:72px;display:inline-flex;align-items:center;justify-content:center;gap:4px;white-space:nowrap">
                            <i class="fa fa-plus"></i><span>Chọn</span>
                        </button>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
}

function renderQuestionSearchResults(data) {
    const resultsEl = document.getElementById('qSearchResults');
    const summaryEl = document.getElementById('qSearchSummary');
   
    if (!resultsEl) return;

    const allQuestions = Array.isArray(data) ? data : [];
    const grouped = [];
    const single = [];

    allQuestions.forEach((item, idx) => {
        const isGroup = isQuestionGroupItem(item);
        const entry = { item, idx };

        if (isGroup) grouped.push(entry);

        else single.push(entry);
    });
    const filter = window._questionPickerFilter || 'all';
    let filtered = allQuestions.map((item, idx) => ({ item, idx }));
   
    if (filter === 'group') filtered = grouped;

    if (filter === 'single') filtered = single;

    if (summaryEl) {
        const summaryMap = {
            all: `Hiển thị ${filtered.length} câu hỏi: ${grouped.length} câu hỏi nhóm, ${single.length} câu hỏi đơn.`,
            group: `Đang lọc ${filtered.length} câu hỏi nhóm để chọn nhanh theo cụm.`,
            single: `Đang lọc ${filtered.length} câu hỏi đơn để lướt và chọn từng câu.`
        };
        summaryEl.textContent = summaryMap[filter] || summaryMap.all;
    }

    if (!filtered.length) {
        resultsEl.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Không tìm thấy câu hỏi phù hợp với bộ lọc hiện tại</div>';
        return;
    }

    const renderItem = ({ item: q, idx }) => {
        const childCount = Number(q.child_count || 0);
        const isGroup = isQuestionGroupItem(q);
        const childrenHtml = isGroup ? renderGroupChildren(q, idx) : '';
      
        return `
            <div style="border-bottom:1px solid #f1f5f9">
                <div style="padding:12px;border-bottom:0;display:flex;align-items:center;justify-content:space-between;gap:12px">
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;flex-wrap:wrap">
                            <span style="font-size:10px;font-weight:800;color:#64748b;background:#f1f5f9;padding:1px 5px;border-radius:4px">#${q.id}</span>
                            <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:1px 5px;border-radius:4px">${q.loai}</span>
                            <span style="font-size:9px;font-weight:700;color:${isGroup ? '#7c3aed' : '#0f766e'};background:${isGroup ? '#f3e8ff' : '#ecfeff'};padding:1px 5px;border-radius:4px">${isGroup ? `Nhóm ${childCount} câu` : 'Câu đơn'}</span>
                            ${q.mon_hoc_ten ? `<span style="font-size:9px;font-weight:700;color:#059669;background:#ecfdf5;padding:1px 5px;border-radius:4px">${q.mon_hoc_ten}</span>` : ''}
                        </div>
                        <div style="font-size:12.5px;color:#1e293b;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${escHtml(getQuestionPreviewText(q.noi_dung || ''))}">${escHtml(getQuestionPreviewText(q.noi_dung || ''))}</div>
                    </div>
                    <div style="display:flex;gap:6px;align-items:center;flex-shrink:0">
                        <button type="button" class="btn btn-xs" onclick="previewQ(window._searchData[${idx}])" style="border-radius:6px;width:30px;height:30px;padding:0;background:#f8fafc;border:1px solid #e2e8f0;color:#64748b"><i class="fa fa-eye"></i></button>
                        ${isGroup ? `<button type="button" class="btn btn-xs" onclick="toggleGroupPickerDetail(${idx})" style="border-radius:6px;padding:4px 12px;height:30px;font-weight:700;background:#fff;border:1px solid #c4b5fd;color:#7c3aed"><i class="fa fa-list"></i> Câu trong nhóm</button>` : ''}
                        <button type="button" class="btn btn-xs btn-primary" onclick="${isGroup ? `addAllQuestionsFromGroup(window._searchData[${idx}])` : `addQuestionToBt(window._searchData[${idx}])`}" style="border-radius:6px;padding:4px 12px;height:30px;font-weight:600;min-width:72px;display:inline-flex;align-items:center;justify-content:center;gap:4px;white-space:nowrap"><i class="fa fa-plus"></i><span>${isGroup ? 'Chọn nhóm' : 'Chọn'}</span></button>
                    </div>
                </div>
                ${isGroup ? `<div id="group_picker_children_${idx}" style="display:none;background:#faf5ff;border-top:1px solid #ede9fe">${childrenHtml}</div>` : ''}
            </div>
        `;
    };

    const sections = [];
   
    if (filter === 'all' || filter === 'group') {
        if (grouped.length) {
            sections.push(`
                <div style="border:1px solid #ede9fe;border-radius:10px;overflow:hidden;margin-bottom:${filter === 'all' && single.length ? '12px' : '0'}">
                    <div style="padding:10px 12px;background:#faf5ff;color:#6d28d9;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span><i class="fa fa-object-group"></i> Câu hỏi nhóm</span>
                        <span>${grouped.length} mục</span>
                    </div>
                    ${grouped.map(renderItem).join('')}
                </div>
            `);
        }
    }
    
    if (filter === 'all' || filter === 'single') {
        if (single.length) {
            sections.push(`
                <div style="border:1px solid #ccfbf1;border-radius:10px;overflow:hidden">
                    <div style="padding:10px 12px;background:#f0fdfa;color:#0f766e;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span><i class="fa fa-list"></i> Câu hỏi đơn</span>
                        <span>${single.length} mục</span>
                    </div>
                    ${single.map(renderItem).join('')}
                </div>
            `);
        }
    }
   
    resultsEl.innerHTML = sections.join('');
}

function searchQuestions(q) {
    const monHocId = document.getElementById('search_mon_hoc').value;
    const resultsEl = document.getElementById('qSearchResults');
    const summaryEl = document.getElementById('qSearchSummary');
   
    if (resultsEl) resultsEl.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Đang tải danh sách câu hỏi...</div>';

    if (summaryEl && !q && !monHocId) summaryEl.textContent = 'Đang tải danh sách câu hỏi mới nhất từ ngân hàng.';

    fetch(`/admincp/center/ajax-search-homework-questions?q=${encodeURIComponent(q)}&mon_hoc_id=${monHocId}`)
        .then(res => res.json())
        .then(data => {
            window._searchData = data;
            renderQuestionSearchResults(data);
        })
        .catch(err => {
            console.error('Question search error:', err);
            if (resultsEl) resultsEl.innerHTML = '<div style="font-size:12px;color:#dc2626;padding:25px;text-align:center">Lỗi tải danh sách câu hỏi. Vui lòng thử lại.</div>';
        });
}

async function fetchQuestionDetails(id, source = 'bank') {
    source = String(source || 'bank').toLowerCase();
    const url = source === 'group'
        ? `/admincp/center/nhom-cau-hoi/${id}/details`
        : `/admincp/center/ngan-hang-cau-hoi/${id}/details`;
    const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    
    if (!res.ok || data.error || !data.question) throw new Error(data.error || data.message || 'Không thể tải chi tiết câu hỏi');

    return { ...data.question, source: data.question?.source || source, children: Array.isArray(data.children) ? data.children : [] };
}

async function addQuestionToBt(q) {
   
    if (!q || document.getElementById(`q_row_${getQuestionRowKey(q)}`)) return;

    let question = q;

    try {
        const type = String(q.loai || q.loai_cau_hoi || '').toUpperCase();
        const isGrouped = isQuestionGroupItem(q) || type === 'CUM_CAU_HOI';
        const needsDetail = !Array.isArray(q.children) || isGrouped || (!q.pairs_json && !q.pairs && ['NOI', 'MATCHING'].includes(type)) || (!q.options && !q.dap_an_a && ['AUDIO_TRAC_NGHIEM', 'GHI_AM', 'TAI_FILE', 'UPLOAD', 'VUNG_NONG'].includes(type));
        if (q.id && needsDetail) question = await fetchQuestionDetails(q.id, q.source);
    } catch (err) { console.error(err); }
    const html = renderQuestionCompact(question);
    document.getElementById('btQuestionsContainer').insertAdjacentHTML('beforeend', html);
    
    if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();

    updateQuizConfigSummary();
}

function toggleGroupPickerDetail(idx) {
    const box = document.getElementById(`group_picker_children_${idx}`);
    
    if (!box) return;

    const isHidden = box.style.display === 'none';
    box.style.display = isHidden ? 'block' : 'none';
    
    if (!isHidden) return;

    const group = (window._searchData || [])[idx];
   
    if (!group || String(group.source || '').toLowerCase() !== 'group') return;

    if (Array.isArray(group.children) && group.children.length) return;

    box.innerHTML = '<div style="padding:12px 16px;color:#7c3aed;font-size:12px"><i class="fa fa-spinner fa-spin"></i> Đang tải câu hỏi trong nhóm...</div>';

    fetchQuestionDetails(group.id, 'group')
        .then(fullGroup => {
            if (!window._searchData || !window._searchData[idx]) return;
            window._searchData[idx] = { ...window._searchData[idx], ...fullGroup, children: fullGroup.children || [] };
            box.innerHTML = renderGroupChildren(window._searchData[idx], idx);
        })
        .catch(err => {
            console.error(err);
            box.innerHTML = '<div style="padding:12px 16px;color:#dc2626;font-size:12px">Không tải được câu hỏi trong nhóm.</div>';
        });
}

async function addAllQuestionsFromGroup(group) {
    if (!group) return;

    let fullGroup = group;

    if (!Array.isArray(group.children) || !group.children.length) {
        fullGroup = await fetchQuestionDetails(group.id, 'group');
    }

    await addQuestionToBt(fullGroup);
}

function bindQuickHomeworkQuestionForm() {
    const form = document.getElementById('questionForm');
   
    if (!form || form.dataset.quickHomeworkBound === '1') return;

    form.addEventListener('submit', function (e) {
        if (this.dataset.submitMode !== 'quick-homework') return;
        e.preventDefault();

        if (!validateQuestionForm()) return;

        const fd = new FormData(this);
        const btn = this.querySelector('button[type::submit]') || document.querySelector('.qb-btn-primary');
        const oldText = btn.innerHTML;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
        btn.disabled = true;
        
        if (typeof syncComplexQuestions === 'function') syncComplexQuestions();

        fetch(this.action, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(async res => {
                const isJson = res.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await res.json() : null;

                if (!res.ok) throw new Error(data?.message || data?.error || 'Lỗi từ hệ thống (Status: ' + res.status + ')');

                return data;
            })
            .then(res => {
                if (res.status === 'success' && res.question) {
                    this.dataset.submitMode = 'default';
                    addQuestionToBt(res.question);
                    closeModal('m-addModal');

                    if (typeof toastr !== 'undefined') toastr.success('Đã thêm câu hỏi vào bài tập');
                    else alert('Đã thêm câu hỏi thành công');

                } else {
                    alert('Lỗi: ' + (res.message || 'Không thể lưu câu hỏi'));
                }
            })
            .catch(err => { console.error(err); alert('Lỗi: ' + err.message); })
            .finally(() => { btn.innerHTML = oldText; btn.disabled = false; });
    });
    form.dataset.quickHomeworkBound = '1';
}

function openQuickAddQuestion() {
    bindQuickHomeworkQuestionForm();
    resetModalData();
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Tạo nhanh câu hỏi';
    const form = document.getElementById('questionForm');
    form.action = '/admincp/center/ngan-hang-cau-hoi/them';
    form.dataset.submitMode = 'quick-homework';
    openModal('m-addModal');
}function submitAjaxHw(e) {
    e.preventDefault();

    for (const uid in editors) {
        document.getElementById(uid).value = editors[uid].getData();
    }

    if (!validateHomeworkForm()) return;

    let form = document.getElementById('formCreateHw');
    let fd = new FormData(form);
    const autoScoreInput = document.getElementById('quiz_auto_score_max');
    const essayScoreInput = document.getElementById('quiz_essay_score_max');
    
    if (autoScoreInput && autoScoreInput.disabled) fd.append('auto_score_max', autoScoreInput.value);

    if (essayScoreInput && essayScoreInput.disabled) fd.append('essay_score_max', essayScoreInput.value);

    let subjectId = window.currentEditingSubjectId || document.getElementById('editForm')?.action?.match(/mon-hoc\/(\d+)\/sua/)?.[1] || '';
    if (subjectId) {
        fd.append('monhoc_id', subjectId);
    }
    
    let programId = "{{ $editProgram->id ?? '' }}";
    if (programId) {
        fd.append('program_id', programId);
    }

    let btn = document.getElementById('btnSubmitHwAjax');
    btn.disabled = true;
    btn.innerHTML = 'Đang lưu...';

    fetch('/admincp/center/bai-tap/them-ajax', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json'
        },
        body: fd
    })
    .then(r => r.json())
    .then(d => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-plus"></i> Tạo & Thêm bài tập';
        
        if (d.error) {
            alert(d.error);
        } else if (d.success) {
            let li = parseInt(document.getElementById('cm_lessonIdx').value);

            if (!editSessions[li]) {
                editSessions[li] = {title: 'Buổi ' + (li + 1), comps: []};
            }

            if (!Array.isArray(editSessions[li].comps)) {
                editSessions[li].comps = [];
            }

            editSessions[li].comps.push({type: 'hw', name: d.ten, sourceId: d.id+''});

            if(!contentLibrary.hw) contentLibrary.hw = [];
            contentLibrary.hw.push({id: d.id, ten: d.ten});

            if (window.contentLibrary && window.contentLibrary.hw) {
                window.contentLibrary.hw.push({id: d.id, ten: d.ten});
            }
            
            renderEditSessions(); 
            closeContentModal();
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-plus"></i> Tạo & Thêm bài tập';
        alert('Lỗi khi tạo bài tập: ' + err);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    ['homework_total_score', 'homework_pass_percent', 'quiz_auto_score_max', 'quiz_essay_score_max'].forEach(id => {
        const input = document.getElementById(id);
        
        if (!input) return;

        input.addEventListener('input', function () {
            const changedField = id === 'homework_total_score' ? 'total' : (id === 'quiz_auto_score_max' ? 'auto' : 'essay');

            if (id === 'homework_pass_percent') {
                updatePassScorePreview();
                return;
            }
            updateQuizConfigSummary(changedField);
        });
    });
    syncHomeworkModeUI();
});
function goExamStep(n) {
    document.getElementById('examStep1').style.display = 'none';
    document.getElementById('examStep2').style.display = 'none';
    document.getElementById('examStep3').style.display = 'none';
    document.getElementById('examStep'+n).style.display = 'block';

    document.getElementById('ews1').classList.remove('active', 'done');
    document.getElementById('ews2').classList.remove('active', 'done');
    document.getElementById('ews3').classList.remove('active', 'done');
    document.getElementById('ewl1').classList.remove('done');
    document.getElementById('ewl2').classList.remove('done');

    if(n === 3) examUpdateSummary();

    if(n >= 1) document.getElementById('ews1').classList.add(n === 1 ? 'active' : 'done');

    if(n >= 2) {
        document.getElementById('ewl1').classList.add('done');
        document.getElementById('ews2').classList.add(n === 2 ? 'active' : 'done');
    }

    if(n >= 3) {
        document.getElementById('ewl2').classList.add('done');
        document.getElementById('ews3').classList.add('active');
    }
}

function updateExamDistBar() {
    let d = parseInt(document.getElementById('exaDistDe').value)||0;
    let tb = parseInt(document.getElementById('exaDistTb').value)||0;
    let k = parseInt(document.getElementById('exaDistKho').value)||0;
    let total = d+tb+k;
    let bar = document.getElementById('exaDistBar');
   
    if(total > 0) {
        bar.children[0].style.width = (d/total*100)+'%';
        bar.children[1].style.width = (tb/total*100)+'%';
        bar.children[2].style.width = (k/total*100)+'%';
    } else {
        bar.children[0].style.width = '33.3%';
        bar.children[1].style.width = '33.3%';
        bar.children[2].style.width = '33.3%';
    }
    
    let tEl = document.getElementById('exaDistTotal');
    tEl.innerText = 'Tổng: ' + total + '%';
    tEl.style.color = (total === 100) ? '#10b981' : '#ef4444';
}

function examSwitchSource(src) {
    document.getElementById('exaSrcManual').style.cssText = src === 'manual' ? 'padding:10px 18px;border-radius:10px;border:2px solid #dc2626;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff5f5;color:#dc2626;flex:1;justify-content:center;cursor:pointer' : 'padding:10px 18px;border-radius:10px;border:2px solid #e2e8f0;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff;color:#64748b;flex:1;justify-content:center;cursor:pointer';
    document.getElementById('exaSrcAuto').style.cssText = src === 'auto' ? 'padding:10px 18px;border-radius:10px;border:2px solid #dc2626;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff5f5;color:#dc2626;flex:1;justify-content:center;cursor:pointer' : 'padding:10px 18px;border-radius:10px;border:2px solid #e2e8f0;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff;color:#64748b;flex:1;justify-content:center;cursor:pointer';
    document.getElementById('exaAutoInfo').style.display = src === 'auto' ? 'block' : 'none';
    document.getElementById('exaQTypeTabs').style.display = src === 'manual' ? 'flex' : 'none';
    
    if(src === 'auto') {
        document.getElementById('exaQTabSingle').style.display = 'none';
        document.getElementById('exaQTabGroup').style.display = 'none';
    }
    else {
        let activeTab = document.querySelector('#exaQTypeTabs .active');
        examSwitchQTab(activeTab.innerText.includes('nhóm') ? 'group' : 'single', activeTab);
    }
}

function examSwitchQTab(tab, btn) {
    document.querySelectorAll('#exaQTypeTabs .exa-qc-filter').forEach(function(el){ el.classList.remove('active'); });
    btn.classList.add('active');
    document.getElementById('exaQTabSingle').style.display = tab === 'single' ? 'block' : 'none';
    document.getElementById('exaQTabGroup').style.display = tab === 'group' ? 'block' : 'none';
}

function examFilterQ(diff, btn) {
    let p = btn.parentElement;
    p.querySelectorAll('.exa-qc-filter').forEach(function(el){ el.classList.remove('active'); });
    btn.classList.add('active');
    let rows = document.querySelectorAll('.exa-qc-q-item');

    rows.forEach(function(r) {
        if(diff === 'all' || r.dataset.diff === diff) {
            let catActive = document.querySelector('#exaQTabSingle > div:nth-child(3) .active');
            let catFilter = catActive ? catActive.innerText.includes('Tất cả') ? 'all' : catActive.onclick.toString().match(/'(.+?)'/)[1] : 'all';

            if(catFilter === 'all' || r.dataset.cat === catFilter) r.style.display = 'flex';
            else r.style.display = 'none';
        } else {
            r.style.display = 'none';
        }
    });
}
function examFilterCat(cat, btn) {
    let p = btn.parentElement;
    p.querySelectorAll('.exa-qc-filter').forEach(function(el){ el.classList.remove('active'); });
    btn.classList.add('active');
    let diffFilter = document.querySelector('.exa-qc-filters .active').onclick.toString().match(/'(.+?)'/)[1];
    let rows = document.querySelectorAll('.exa-qc-q-item');

    rows.forEach(function(r) {
       
        if(cat === 'all' || r.dataset.cat === cat) {
            if(diffFilter === 'all' || r.dataset.diff === diffFilter) r.style.display = 'flex';
            else r.style.display = 'none';
        } else {
            r.style.display = 'none';
        }
    });
}

function examUpdateSelectedQ() {
    let count = document.querySelectorAll('.exa-qc-q-item input:checked').length;
    document.getElementById('exaQSelectedCount').innerText = 'Đã chọn: ' + count + ' câu hỏi';
}
function examUpdateSelectedG() {
    let count = document.querySelectorAll('.exa-qc-g-item input:checked').length;
    document.getElementById('exaGSelectedCount').innerText = 'Đã chọn: ' + count + ' bộ';
}

function examUpdateSummary() {
    let name = document.getElementById('exaTen').value || 'Chưa đặt tên';
    let time = document.getElementById('exaThoiGian').value;
    let amount = document.getElementById('exaSoCau').value;
    let manualSrc = document.querySelector('input[name="nguon_cau_hoi"]:checked').value;
    let modeText = manualSrc === 'manual' ? 'Thủ công' : 'Tự động';
    let qCount = document.querySelectorAll('.exa-qc-q-item input:checked').length;
    let gCount = document.querySelectorAll('.exa-qc-g-item input:checked').length; 
    let sumHtml = '<div style="margin-bottom:8px"><strong>Tên đề:</strong> '+name+'</div>';
    sumHtml += '<div style="margin-bottom:8px"><strong>Thời gian:</strong> '+time+' phút</div>';
    sumHtml += '<div style="margin-bottom:8px"><strong>Số câu dự kiến:</strong> '+amount+' (Nguồn: '+modeText+')</div>';
   
    if(manualSrc === 'manual') {
        sumHtml += '<div><strong>Đã chọn:</strong> '+qCount+' câu rời, '+gCount+' bộ nhóm.</div>';
    } else {
        sumHtml += '<div><strong>Đã chọn:</strong> Tự động bốc thăm phân bổ độ khó.</div>';
    }
    document.getElementById('examWzSummary').innerHTML = sumHtml;
}

function submitAjaxExam(e) {
    e.preventDefault();
    let form = document.getElementById('formCreateExam');
    let fd = new FormData(form);
    let si = 0;

    if (window.currentEditingSubjectId) {
        fd.append('monhoc_id', window.currentEditingSubjectId);
    }

    let programId = "{{ $editProgram->id ?? '' }}";
   
    if (programId) {
        fd.append('program_id', programId);
    }
    
    let btn = document.getElementById('btnSubmitExamAjax');
    btn.disabled = true;
    btn.innerHTML = 'Đang lưu...';

    fetch('/admincp/center/de-thi/them-ajax', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json'
        },
        body: fd
    })
    .then(r => r.json())
    .then(d => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-check"></i> Tạo bài thi';
      
        if (d.error) {
            alert(d.error);
        } else if (d.success) {
            let si = 0;
            let li = parseInt(document.getElementById('cm_lessonIdx').value);
            editSessions[li].comps.push({type: 'exam', name: d.ten, sourceId: d.id+''});

            if(!contentLibrary.exam) contentLibrary.exam = [];

            contentLibrary.exam.push({id: d.id, ten: d.ten});
            
            renderEditSessions(); 
            closeContentModal();
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-check"></i> Tạo bài thi';
        alert('Lỗi khi tạo bài thi: ' + err);
    });
}

function addStandaloneExam() {
    let exams = contentLibrary.center_exam || [];
    let html = '<div style="display:flex;gap:8px;align-items:center;margin-bottom:8px" class="se-row">';
    html += '<select class="form-control se-sel" style="flex:1"><option value="">── Chọn bài thi ──</option>';
    exams.forEach(function(e){ html += '<option value="'+e.id+'" data-name="'+(e.ten||'')+'">'+e.ten+'</option>'; });
    html += '</select>';
    html += '<button type="button" class="wz-btn wz-btn-primary" style="padding:8px 14px;font-size:11px" onclick="confirmSE(this)">Thêm</button></div>';
    document.getElementById('standaloneExams').insertAdjacentHTML('beforeend', html);
}
function confirmSE(btn) {
    let row = btn.closest('.se-row'), sel = row.querySelector('.se-sel');

    if(!sel||!sel.value) return alert('Chọn bài thi');

    let name = sel.options[sel.selectedIndex].dataset.name, id = sel.value;
    row.outerHTML = '<div class="cnt-item"><div class="cnt-icon cnt-icon-exam">📝</div><div class="cnt-info">'+name+'</div>'
        +'<input type="hidden" name="standalone_exam_ids[]" value="'+id+'"><button type="button" class="cnt-del" onclick="this.closest(\'.cnt-item\').remove()">✕</button></div>';
}
function esc(s) { let d=document.createElement('div'); d.textContent=s; return d.innerHTML; }
function previewCert(sel) {
    let preview = document.getElementById('certPreviewContent');

    if (!preview) return;

    if (!sel.value) {
        preview.innerHTML = '<div style="font-size:56px;margin-bottom:12px;filter:drop-shadow(0 4px 8px rgba(124,58,237,.2))">🏅</div>'
            + '<p style="color:#7c3aed;margin:0;font-size:14px;font-weight:700">Phôi chứng chỉ</p>'
            + '<p style="color:#a78bfa;margin:4px 0 0;font-size:12px">Chọn một phôi ở trên để xem trước</p>';
        return;
    }

    let opt = sel.options[sel.selectedIndex];
    let html = opt.dataset.html || '';
    let tmp = document.createElement('textarea'); tmp.innerHTML = html;
    let decoded = tmp.value;
    decoded = decoded.replace(/\{hoten\}/g, 'Nguyễn Văn A')
        .replace(/\{masv\}/g, 'SV001')
        .replace(/\{chuong_trinh\}/g, document.getElementById('fTen') ? document.getElementById('fTen').value || 'Chương trình mẫu' : 'Chương trình mẫu')
        .replace(/\{ngay_cap\}/g, new Date().toLocaleDateString('vi-VN'))
        .replace(/\{ma_chung_chi\}/g, 'CC-SAMPLE-001');
    preview.innerHTML = '<div style="border:1px solid #e2e8f0;border-radius:12px;padding:16px;background:#fff;text-align:left;font-size:12px;max-height:300px;overflow:auto">'
        + '<div style="font-size:10px;color:#94a3b8;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">Xem trước phôi: ' + esc(opt.text) + '</div>'
        + decoded + '</div>';
}

@if(isset($editSubjects) && $editSubjects->count() > 0)
(function() {
    let rawSubjects = @json($editSubjects);

    rawSubjects.forEach(function(s) {
        let lessons = [];

        if (s.sessions_json) {
            try {
                let parsed = (typeof s.sessions_json === 'string')
                    ? JSON.parse(s.sessions_json)
                    : s.sessions_json;

                if (Array.isArray(parsed)) {
                    parsed.forEach(function(les) {
                        let items = [];
                        let lessonItems = les.comps || les.items || [];

                        if (Array.isArray(lessonItems)) {
                            lessonItems.forEach(function(item) {
                                let tType = item.type || 'doc';
                                let tSourceId = item.source_id || item.sourceId || '';
                                let tCloudUrl = item.url || item.cloudUrl || '';

                                if (!tCloudUrl && tSourceId && contentLibrary[tType]) {
                                    let libItem = contentLibrary[tType].find(x => String(x.id) === String(tSourceId));

                                    if (libItem) {
                                        tCloudUrl = libItem.url || libItem.file_path || '';
                                    }
                                }
                                items.push({
                                    type: tType,
                                    name: item.name || '',
                                    sourceId: tSourceId,
                                    cloudUrl: tCloudUrl,
                                    cho_phep_xem_truoc: !!(item.cho_phep_xem_truoc || item.free_demo)
                                });
                            });
                        }
                        lessons.push({ title: les.title || 'Buổi học', items: items });
                    });
                }
            } catch(e) {}
        }
        subjects.push({
            id: s.id,
            name: s.tenhocphan || '',
            ma: s.mahocphan || '',
            lessons: lessons,
            giao_trinh: s.giao_trinh_files || '',
            giao_trinh_add_lib: [],
            giao_trinh_remove: [],
            giao_trinh_uploads: []
        });
    });

    subjectCounter = subjects.length;
})();

@endif
@if(isset($editStandaloneExams) && $editStandaloneExams->count() > 0)
(function() {
    let rawExams = @json($editStandaloneExams);

    rawExams.forEach(function(e) {
        let html = '<div class="cnt-item"><div class="cnt-icon cnt-icon-exam">📝</div><div class="cnt-info">'+esc(e.ten)+'</div>'
        +'<input type="hidden" name="standalone_exam_ids[]" value="'+e.exam_id+'"><button type="button" class="cnt-del" onclick="this.closest(\'.cnt-item\').remove()">✕</button></div>';
        document.getElementById('standaloneExams').insertAdjacentHTML('beforeend', html);
    });
})();
@endif

@if(isset($editProgram) && !empty($editProgram->cert_template_id))
(function() {
    let sel = document.getElementById('certTemplateSelect');

    if (sel && sel.value) { previewCert(sel); }
})();
@endif

let contentLibrary = {
    video: @json($allBaiGiang->where('loai','video')->values() ?? []),
    audio: @json($allBaiGiang->where('loai','audio')->values() ?? []),
    scorm: @json($allBaiGiang->where('loai','scorm')->values() ?? []),
    xapi:  @json($allBaiGiang->where('loai','xapi')->values() ?? []),
    doc:   @json($allTaiLieu->whereNotIn('loai', ['flashcard', 'dialogue'])->values() ?? []),
    flashcard: @json($allTaiLieu->where('loai', 'flashcard')->values() ?? []),
    dialogue: @json($allTaiLieu->where('loai', 'dialogue')->values() ?? []),
    exam:  @json($allDeThi->values() ?? []),
    center_exam: @json(($allCenterExams ?? collect())->values()),
    hw:    @json($allBaiTap->values() ?? []),
};
let selectedType = '';
let modalSelectedFiles = [];
let editSessions = [];

function openEditSubject(id) {
    let subject = window.monHocEditData[String(id)];

    if (!subject) {
        alert('Không tìm thấy dữ liệu môn học để sửa.');
        return;
    }

    openAddEdit(subject);
}

function openAddEdit(subject) {
    let overlay = document.getElementById('editOverlay');

    if (!overlay) return;

    overlay.style.display = 'flex';

    let currFilesEl = document.getElementById('currFiles');

    if (currFilesEl) currFilesEl.innerHTML = '';

    uploadedGiaoTrinhFiles = [];

    let fileInput = document.getElementById('giaoTrinhInput');

    if (fileInput) fileInput.value = '';

    let btnSave = document.getElementById('btnSaveSubject');

    if (subject) {
        window.currentEditingSubjectId = subject.id || '';
        setElementHtml('editTitle', '<span class="mh-edit-title-icon"><i class="fa fa-pencil"></i></span><span>Chỉnh sửa môn học</span>');

        if (btnSave) {
            btnSave.innerHTML = '<i class="fa fa-save"></i> <span>Lưu thay đổi</span>';
        }

        document.getElementById('editForm').action = '/admincp/center/mon-hoc/' + subject.id + '/sua';
        setFieldValue('fTenMH', subject.ten_monhoc || '');
        setFieldValue('fMaMH', subject.ma_monhoc || '');
        let fMaMH = document.getElementById('fMaMH');

        if (fMaMH) {
            fMaMH.readOnly = true;
        }

        let errorDiv = document.getElementById('maMhError');

        if (errorDiv) errorDiv.style.display = 'none';

        isMaMhDuplicate = false;

        setFieldValue('fMoTa', subject.mo_ta || '');
        setFieldValue('fCat', subject.category_id || '');

        let isActive = subject.is_active != null ? parseInt(subject.is_active, 10) : 1;
        let iconNode = document.getElementById('statusIcon' + subject.id);

        if (iconNode) {
            isActive = iconNode.classList.contains('fa-globe') ? 1 : 0;
        }

        let fActive0 = document.getElementById('fActive0');
        let fActive1 = document.getElementById('fActive1');

        if (fActive0) fActive0.checked = (isActive === 0);

        if (fActive1) fActive1.checked = (isActive === 1);

        try {
            if (subject.giao_trinh_files && currFilesEl) {
                let files = subject.giao_trinh_files.split(',');
                let fHtml = '';

                files.forEach(function(f) {
                    f = f.trim();

                    if (f) {
                        let fileUrl = /^https?:\/\//.test(f) ? f : '/storage/center_monhoc/' + f;
                        let fileLabel = f.split('/').pop().split('?')[0];

                        try {
                            fileLabel = decodeURIComponent(fileLabel);
                        } catch (e) {}
                        fHtml += '<span class="gt-existing-file" style="display:inline-flex;align-items:center;gap:8px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:6px 14px;font-size:12px;font-weight:600;color:#334155;margin:4px 6px 4px 0;box-shadow:0 1px 2px rgba(15,23,42,.04);"><i class="fa fa-file-text-o" style="color:#64748b;"></i> <a href="' + fileUrl + '" target="_blank" style="text-decoration:none;color:inherit;" title="Click để tải về / Xem">' + esc(fileLabel) + '</a> <button type="button" onclick="removeExistingFile(this,\'' + f.replace(/'/g,"\\'").replace(/"/g,'&quot;') + '\')" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;padding:0 2px;line-height:1;margin-left:4px;transition:color 0.15s;" onmouseover="this.style.color=\'#ef4444\'" onmouseout="this.style.color=\'#94a3b8\'" title="Xóa giáo trình">&times;</button></span> ';
                    }
                });
                currFilesEl.innerHTML = fHtml;
            }
        } catch(e) {
            console.error('Lỗi hiển thị giáo trình:', e);
        }

        editSessions = [];
        let rawSessions = subject.sessions_data;

        if (!rawSessions && subject.sessions_json) {
            try { rawSessions = JSON.parse(subject.sessions_json); } catch(e) {}
        }

        if (rawSessions) {
            if (Array.isArray(rawSessions)) {
                editSessions = rawSessions;
            } else if (typeof rawSessions === 'object' && rawSessions !== null) {
                editSessions = Object.values(rawSessions);
            }
        }

        editSessions.forEach(function(ses) {
            if (ses.comps && typeof ses.comps === 'object' && !Array.isArray(ses.comps)) {
                ses.comps = Object.values(ses.comps);
            }
        });

        editSessions = editSessions.filter(function(ses) {
            return ses.comps && ses.comps.length > 0;
        });

        if (editSessions.length === 0) {
            editSessions = [{title: 'Buổi 1', comps: []}];
        }

    } else {
        window.currentEditingSubjectId = '';
        setElementHtml('editTitle', '<span class="mh-edit-title-icon"><i class="fa fa-plus"></i></span><span>Thêm môn học</span>');

        if (btnSave) {
            btnSave.innerHTML = '<i class="fa fa-plus"></i> <span>Tạo môn học</span>';
        }

        document.getElementById('editForm').action = '/admincp/center/mon-hoc/them';
        setFieldValue('fTenMH', '');
        setFieldValue('fMaMH', '');
        let fMaMH = document.getElementById('fMaMH');

        if (fMaMH) {
            fMaMH.readOnly = false;
        }

        let errorDiv = document.getElementById('maMhError');

        if (errorDiv) errorDiv.style.display = 'none';

        isMaMhDuplicate = false;

        setFieldValue('fMoTa', '');
        setFieldValue('fCat', '');
        let fActive0 = document.getElementById('fActive0');
        let fActive1 = document.getElementById('fActive1');

        if (fActive0) fActive0.checked = false;

        if (fActive1) fActive1.checked = true;

        editSessions = [{title: 'Buổi 1', comps: []}];
    }

    editSidCount = editSessions.length;
    validateSubjectCategory(false);
    renderEditSessions();
}

function closeEdit() {
    let overlay = document.getElementById('editOverlay');

    if (!overlay) return;

    overlay.classList.remove('show');
    overlay.style.display = 'none';
}

function quickAddCategoryMonHoc() {
    const modal = document.getElementById('categoryPromptModal');
    const input = document.getElementById('quickCategoryName');
    const error = document.getElementById('quickCategoryError');

    input.value = '';
    error.classList.remove('is-visible');
    modal.style.display = 'flex';
    input.focus();
}

function closeQuickAddCategory() {
    document.getElementById('categoryPromptModal').style.display = 'none';
}

function submitQuickAddCategory(event) {
    event.preventDefault();

    const input = document.getElementById('quickCategoryName');
    const error = document.getElementById('quickCategoryError');
    const submitButton = document.getElementById('quickCategorySubmit');
    const name = input.value.trim();

    if (!name) {
        error.textContent = 'Vui lòng nhập tên danh mục.';
        error.classList.add('is-visible');
        input.focus();

        return;
    }

    const tokenEl = document.querySelector('meta[name="csrf-token"]') || document.querySelector('input[name="_token"]');
    const token = tokenEl ? (tokenEl.content || tokenEl.value) : '';

    error.classList.remove('is-visible');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang thêm';

    fetch('/admincp/center/danh-muc/them-nhanh', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({ ten: name.trim(), loai: 'mon_hoc' })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success || data.id) {
            const select = document.getElementById('fCat');

            if (select) {
                const opt = document.createElement('option');
                opt.value = data.id;
                opt.text = data.ten || data.label || name;
                opt.title = opt.text;
                opt.selected = true;
                select.add(opt);
                window.CenterFormSelect?.sync(select);
                validateSubjectCategory(false);
            }

            closeQuickAddCategory();
        } else {
            error.textContent = data.error || 'Không thể tạo danh mục.';
            error.classList.add('is-visible');
        }
    })
    .catch(err => {
        console.error('Lỗi khi tạo danh mục:', err);
        error.textContent = 'Có lỗi xảy ra khi tạo danh mục.';
        error.classList.add('is-visible');
    })
    .finally(() => {
        submitButton.disabled = false;
        submitButton.innerHTML = '<i class="fa fa-plus" aria-hidden="true"></i> Thêm danh mục';
    });
}

function renderEditSessions() {
    try {
        let container = document.getElementById('editSessions');
        let html = '';
        editSessions.forEach(function(session) {
            (session.comps || []).forEach(function(item) {
                if (item.type === 'doc' && (contentLibrary.flashcard || []).some(card => String(card.id) === String(item.sourceId))) {
                    item.type = 'flashcard';
                }
                if (item.type === 'doc' && (contentLibrary.dialogue || []).some(dialogue => String(dialogue.id) === String(item.sourceId))) {
                    item.type = 'dialogue';
                }
            });
        });
        editSessions.forEach(function(ses, idx) {
            let sid = idx + 1;
            html += '<div class="lesson-block" data-sid="' + sid + '">';
            html += '<div class="lesson-head"><div class="title">';
            html += '<span style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff;width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:800">' + sid + '</span>';
            html += '<input type="text" value="' + escAttr(ses.title) + '" onchange="editSessions[' + idx + '].title=this.value" style="border:none;background:none;font-size:13px;font-weight:700;color:#0f172a;outline:none;width:260px" placeholder="Nhập tên buổi học..."></div>';
            html += '<div class="lesson-actions">';
            html += '<button type="button" onclick="removeEditSession(' + idx + ')" title="Xóa buổi học"><i class="fa fa-trash"></i></button>';
            html += '</div></div>';

            if (ses.showWarning && (!ses.comps || ses.comps.length === 0)) {
                html += '<div style="padding: 6px 16px; background: #fff5f5; color: #ef4444; font-size: 11px; font-weight: 600; border-bottom: 1px solid #fee2e2; display: flex; align-items: center; gap: 4px;"><i class="fa fa-exclamation-triangle"></i> Nội dung buổi học không được để trống. Vui lòng thêm nội dung trước khi tạo buổi mới.</div>';
            }

            html += '<div class="lesson-body"><div class="mh-comp-list" id="compList' + sid + '">';
            (ses.comps || []).forEach(function(comp, ci) {
                let ico = 'fa-play', cCls = 'cnt-icon-video';
                
                if(comp.type==='video'){ico='fa-play-circle';cCls='cnt-icon-video';}
                else if(comp.type==='audio'){ico='fa-volume-up';cCls='cnt-icon-audio';}
                else if(comp.type==='scorm'){ico='fa-cubes';cCls='cnt-icon-scorm';}
                else if(comp.type==='xapi'){ico='fa-link';cCls='cnt-icon-xapi';}
                else if(comp.type==='doc'){ico='fa-file-text-o';cCls='cnt-icon-doc';}
                else if(comp.type==='flashcard'){ico='fa-clone';cCls='cnt-icon-doc';}
                else if(comp.type==='dialogue'){ico='fa-comments-o';cCls='cnt-icon-doc';}
                else if(comp.type==='exam' || comp.type==='center_exam'){ico='fa-list-alt';cCls='cnt-icon-exam';}
                else if(comp.type==='hw'){ico='fa-book';cCls='cnt-icon-hw';}

                html += '<div class="cnt-item">';
                html += '<div class="cnt-icon ' + cCls + '"><i class="fa ' + ico + '" aria-hidden="true"></i></div>';
                html += '<div class="cnt-info">' + esc(comp.name) + '</div>';
                html += '<span class="cnt-meta">' + (comp.type || '').toUpperCase() + '</span>';
                html += '<button type="button" onclick="toggleEditContentPreview(' + idx + ',' + ci + ')" title="Bật/Tắt xem thử miễn phí" style="border:none;background:' + (comp.cho_phep_xem_truoc ? '#dcfce7' : '#f1f5f9') + ';color:' + (comp.cho_phep_xem_truoc ? '#16a34a' : '#94a3b8') + ';border-radius:6px;padding:3px 9px;font-size:11px;font-weight:600;cursor:pointer;margin-right:4px"><i class="fa ' + (comp.cho_phep_xem_truoc ? 'fa-eye' : 'fa-eye-slash') + '"></i></button>';
                html += '<button type="button" data-name="' + escAttr(comp.name || '') + '" onclick="editContent(0, ' + idx + ', ' + ci + ')" title="Sửa nội dung" style="border:none;background:#fef3c7;color:#d97706;border-radius:6px;padding:3px 9px;font-size:11px;font-weight:600;cursor:pointer;margin-right:4px"><i class="fa fa-pencil"></i></button>';
                html += '<button type="button" class="cnt-del" title="Xóa nội dung" onclick="removeEditComp(' + idx + ',' + ci + ')"><i class="fa fa-times"></i></button>';
                html += '</div>';    
                html += '<div id="inline-edit-0-' + idx + '-' + ci + '" style="display:none; margin-bottom:12px; padding:0 8px"></div>';
            });
            html += '</div>';
            html += '<button type="button" class="wz-btn wz-btn-outline" style="width:100%;justify-content:center;padding:8px;font-size:11px;margin-top:8px;border-style:dashed" onclick="openContentModal(0,' + idx + ')"><i class="fa fa-plus"></i> Thêm nội dung cho buổi này</button>';
            html += '</div></div>';
        });
        html += '<button type="button" class="wz-btn wz-btn-primary" style="width:100%;justify-content:center;padding:10px;font-size:12px;margin-top:6px" onclick="addEditSession()"><i class="fa fa-plus-circle"></i> Thêm buổi học mới</button>';
        container.innerHTML = html;
    } catch(e) {
        console.error("Lỗi renderEditSessions:", e);
        alert("Có lỗi hiển thị buổi học. Vui lòng xem console.");
    }
}

function addEditSession() {
    if (editSessions.length > 0) {
        let lastSession = editSessions[editSessions.length - 1];

        if (!lastSession.comps || lastSession.comps.length === 0) {
            lastSession.showWarning = true;
            renderEditSessions();
            return;
        }
    }
    editSessions.push({title:'Buổi ' + (editSessions.length + 1), comps:[]});
    editSidCount = editSessions.length;
    renderEditSessions();
}

function removeEditSession(idx) {
    if (editSessions.length <= 1) return alert('Cần ít nhất 1 buổi');

    editSessions.splice(idx, 1);
    editSidCount = editSessions.length;
    renderEditSessions();
}

function removeEditComp(sesIdx, compIdx) {
    editSessions[sesIdx].comps.splice(compIdx, 1);
    renderEditSessions();
}

function toggleEditContentPreview(sesIdx, compIdx) {
    let item = editSessions[sesIdx] && editSessions[sesIdx].comps && editSessions[sesIdx].comps[compIdx];

    if (!item) return;

    item.cho_phep_xem_truoc = !item.cho_phep_xem_truoc;
    renderEditSessions();
}

function addSessionComp(sid) {
    openContentModal(0, sid - 1);
}

function openContentModal(si, li) {
    if (li === undefined) {
        li = parseInt(si, 10) - 1;
    }

    if (document.getElementById('cm_subjIdx')) {
        document.getElementById('cm_subjIdx').value = si || 0;
    }
    document.getElementById('cm_sessionIdx').value = li + 1;
    document.getElementById('cm_lessonIdx').value = li;
    selectedType = '';
    modalSelectedFiles = [];
    document.querySelectorAll('.type-card').forEach(function(c){c.classList.remove('selected');});
    document.getElementById('contentSource').style.display = 'none';
    document.getElementById('libraryPanel').style.display = 'none';
    document.getElementById('uploadPanel').style.display = 'none';
    document.getElementById('btnLibrary').classList.remove('active');
    document.getElementById('btnUpload').classList.remove('active');
    document.getElementById('librarySelect').innerHTML = '<option value="">── Chọn nội dung ──</option>';
    window.CenterFormSelect?.sync(document.getElementById('librarySelect'));
    document.getElementById('upName').value = '';
    document.getElementById('upUrl').value = '';
    
    if(document.getElementById('upDur')) document.getElementById('upDur').value = '';
    document.getElementById('upFile').value = '';
    renderFilePreview();
    document.getElementById('contentModal').classList.add('show');
}

function closeContentModal() {
    document.getElementById('contentModal').classList.remove('show');
}

function isExamContentType(type) { return type === 'exam' || type === 'center_exam'; }

function selectContentType(type) {
    selectedType = type;

    document.querySelectorAll('.type-card').forEach(function(c){
        c.classList.remove('selected');
        if(c.dataset.type === type) c.classList.add('selected');
    });

    document.getElementById('contentSource').style.display = 'block';

    let btnCreateExam = document.getElementById('btnCreateExam');

    if (btnCreateExam) btnCreateExam.style.display = isExamContentType(type) ? 'block' : 'none';

    let btnCreateHw = document.getElementById('btnCreateHw');

    if (btnCreateHw) btnCreateHw.style.display = (type === 'hw') ? 'block' : 'none';

    let fileAcceptMap = {
        'video': '.mp4,.webm,.mov,.mkv',
        'audio': '.mp3,.wav,.m4a,.aac',
        'scorm': '.zip',
        'xapi': '.zip',
        'doc': '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx',
        'exam': '.json,.zip',
        'center_exam': '.json,.zip',
        'hw': '.pdf,.doc,.docx,.zip,.xlsx'
    };

    let upFile = document.getElementById('upFile');

    if(upFile) {
        if(fileAcceptMap[type]) upFile.setAttribute('accept', fileAcceptMap[type]);
        else upFile.removeAttribute('accept');
    }

    populateLibrary(type);

    let btnLibrary = document.getElementById('btnLibrary');
    let btnUpload = document.getElementById('btnUpload');

    if (btnLibrary) btnLibrary.style.display = 'block';

    if (btnUpload) btnUpload.style.display = isExamContentType(type) || ['flashcard', 'dialogue'].includes(type) ? 'none' : 'block';

    if (btnCreateHw) btnCreateHw.style.display = (type === 'hw') ? 'block' : 'none';

    showSource(isExamContentType(type) || ['flashcard', 'dialogue'].includes(type) ? 'library' : 'upload');
}

function showSource(src) {
    let libP = document.getElementById('libraryPanel');
    if(libP) libP.style.display = (src === 'library') ? 'block' : 'none';
    let upP = document.getElementById('uploadPanel');

    if(upP) upP.style.display = (src === 'upload') ? 'block' : 'none';
    
    let btnLib = document.getElementById('btnLibrary'), btnUp = document.getElementById('btnUpload');

    if(btnLib) btnLib.classList.toggle('active', src === 'library');

    if(btnUp) btnUp.classList.toggle('active', src === 'upload');

    let createHwPanel = document.getElementById('createHwPanel');

    if (createHwPanel) createHwPanel.style.display = (src === 'create_hw') ? 'block' : 'none';
    let btnCreateHw = document.getElementById('btnCreateHw');

    if(btnCreateHw) btnCreateHw.classList.toggle('active', src === 'create_hw');

    let createExamPanel = document.getElementById('createExamPanel');

    if (createExamPanel) createExamPanel.style.display = (src === 'create_exam') ? 'block' : 'none';
    let btnCreateExam = document.getElementById('btnCreateExam');

    if(btnCreateExam) btnCreateExam.classList.toggle('active', src === 'create_exam');

    let modalFooterActions = document.getElementById('modalFooterActions');

    if (modalFooterActions) {
        modalFooterActions.style.display = (src === 'library' || src === 'upload') ? 'flex' : 'none';
    }

    if (src === 'create_exam') {
        renderEmbeddedExamCreator();
    }
}

function populateLibrary(type) {
    let sel = document.getElementById('librarySelect');
    sel.innerHTML = '<option value="">── Chọn từ kho ──</option>';

    (contentLibrary[type] || []).forEach(function(it) {
        let opt = document.createElement('option');
        opt.value = it.id;
        opt.dataset.name = it.ten || it.title || it.name || '';
        opt.textContent = (it.ten || it.title || it.name || '—') + (it.loai ? ' [' + it.loai + ']' : '');
        sel.appendChild(opt);
    });

    window.CenterFormSelect?.sync(sel);
}

function handleFileSelect(input) {
    for (let i = 0; i < input.files.length; i++) {
        modalSelectedFiles.push(input.files[i]);
    }

    input.value = '';
    renderFilePreview();
}

function renderFilePreview() {
    let preview = document.getElementById('uploadFilePreview');

    if (!preview) {
        return;
    }

    preview.innerHTML = '';

    modalSelectedFiles.forEach(function(f, idx) {
        let item = document.createElement('div');
        item.style.cssText = 'display:flex;justify-content:space-between;align-items:center;background:#f8fafc;padding:6px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;font-weight:600;color:#475569;';
        item.innerHTML =
            '<span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-right:10px;">📄 ' + esc(f.name) + '</span>' +
            '<button type="button" onclick="removeSelectedFile(' + idx + ')" style="background:none;border:none;color:#ef4444;cursor:pointer;font-weight:bold;font-size:16px;padding:0;line-height:1;">&times;</button>';
        preview.appendChild(item);
    });
}

function removeSelectedFile(idx) {
    modalSelectedFiles.splice(idx, 1);
    renderFilePreview();
}

function validateSubjectCategory(showError) {
    const select = document.getElementById('fCat');
    const error = document.getElementById('fCatError');
    const button = select?.closest('.center-form-select')?.querySelector('.center-form-select__button');
    const invalid = !select?.value && showError;

    if (error) error.style.display = invalid ? 'block' : 'none';
    if (button) button.setAttribute('aria-invalid', invalid ? 'true' : 'false');
    if (invalid && button) {
        button.scrollIntoView({block: 'center'});
        button.focus();
    }

    return Boolean(select?.value);
}

function serializeSessions() {
    if (!validateSubjectCategory(true)) return false;

    let fMaMH = document.getElementById('fMaMH');
   
    if (isMaMhDuplicate && !fMaMH.readOnly) {
        fMaMH.focus();
        return false;
    }

    if (!fMaMH.readOnly && !fMaMH.value.trim()) {
        let errorDiv = document.getElementById('maMhError');
        errorDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> Mã môn học không được để trống';
        errorDiv.style.color = '#ef4444';
        errorDiv.style.display = 'block';
        fMaMH.style.borderColor = '#ef4444';
        fMaMH.focus();
        return false;
    }

    let titleInputs = document.querySelectorAll('#editSessions .lesson-block input[type=text]');
    titleInputs.forEach(function(inp, idx) {
        if (idx < editSessions.length) editSessions[idx].title = inp.value;
    });
    document.querySelectorAll('.appended-file-input').forEach(function(el) { el.remove(); });
    let form = document.getElementById('editForm');

    let validSessions = editSessions.filter(function(session) {
        return session.comps && session.comps.length > 0;
    });

    let payload = validSessions.map(function(session, sIdx) {
     
        return {
            title: session.title,
            comps: (session.comps || []).map(function(comp, cIdx) {
                let uKey = '';

                if(comp.fileObj && comp.fileObj instanceof File) {

                    uKey = 'session_' + sIdx + '_comp_' + cIdx;
                    let dt = new DataTransfer();
                    dt.items.add(comp.fileObj);
                    let inp = document.createElement('input');
                    inp.type = 'file';
                    inp.name = uKey;
                    inp.files = dt.files;
                    inp.className = 'appended-file-input';
                    inp.style.display = 'none';
                    form.appendChild(inp);
                }

                return {name: comp.name || '', type: comp.type || '', dur: comp.dur || '0m 0s', source: comp.source || '', sourceId: comp.sourceId || '', url: comp.url || '', cloudUrl: comp.cloudUrl || '', mo_ta: comp.mo_ta || '', cho_phep_xem_truoc: !!comp.cho_phep_xem_truoc, upload_key: uKey};
            })
        };
    });
    document.getElementById('fSessionsJson').value = JSON.stringify(payload);

    return true;
}

let uploadedGiaoTrinhFiles = [];

const subjectEditForm = document.getElementById('editForm');
subjectEditForm?.addEventListener('invalid', function(event) {
    if (event.target.id === 'fCat') {
        event.preventDefault();
        validateSubjectCategory(true);
    }
}, true);
document.getElementById('fCat')?.addEventListener('change', function() {
    validateSubjectCategory(false);
});
subjectEditForm?.addEventListener('submit', async function(event) {
    if (event.defaultPrevented) return;
    event.preventDefault();

    const formData = new FormData(this);
    formData.delete('giao_trinh[]');
    uploadedGiaoTrinhFiles.forEach(function(file) {
        formData.append('giao_trinh[]', file, file.name);
    });
    formData.set('expected_giao_trinh_count', String(uploadedGiaoTrinhFiles.length));

    const attachedFiles = formData.getAll('giao_trinh[]').filter(function(file) {
        return file instanceof File && file.name && file.size > 0;
    });
    if (attachedFiles.length !== uploadedGiaoTrinhFiles.length) {
        showCenterAlert('Không thể đính kèm file giáo trình. Vui lòng chọn lại file rồi lưu.');
        return;
    }

    const saveButton = document.getElementById('btnSaveSubject');
    saveButton.disabled = true;

    try {
        const response = await fetch(this.action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (response.status === 413) {
            throw new Error('Dung lượng file giáo trình vượt quá giới hạn tải lên của máy chủ.');
        }
        if (!(response.headers.get('content-type') || '').includes('application/json')) {
            throw new Error('Máy chủ không trả về kết quả lưu. Vui lòng thử lại.');
        }

        const result = await response.json();
        if (!response.ok || !result.success) {
            const firstError = result.errors ? Object.values(result.errors).flat()[0] : null;
            throw new Error(firstError || result.message || 'Không thể lưu môn học.');
        }

        window.location.assign(result.redirect || '/admincp/center/mon-hoc');
    } catch (error) {
        showCenterAlert(error.message || 'Không thể lưu môn học. Vui lòng thử lại.');
        saveButton.disabled = false;
    }
});

const giaoTrinhDropzone = document.getElementById('giaoTrinhDropzone');

if (giaoTrinhDropzone) {
    giaoTrinhDropzone.addEventListener('dragover', function(event) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
        this.classList.add('is-dragover');
    });

    giaoTrinhDropzone.addEventListener('dragleave', function(event) {
        if (!this.contains(event.relatedTarget)) {
            this.classList.remove('is-dragover');
        }
    });

    giaoTrinhDropzone.addEventListener('drop', function(event) {
        event.preventDefault();
        event.stopPropagation();
        this.classList.remove('is-dragover');

        if (event.dataTransfer.files.length) {
            addUploadedGiaoTrinhFiles(event.dataTransfer.files);
        }
    });
}

window.openCurriculumLibrary = function() {
    const modal = document.getElementById('currLibraryModal');
    if (modal) {
        modal.style.display = 'flex';
    }
};

window.closeCurriculumLibrary = function() {
    const modal = document.getElementById('currLibraryModal');
    if (modal) {
        modal.style.display = 'none';
    }
};

window.confirmSelectCurriculum = function() {
    const select = document.getElementById('currLibSelect');
    if (!select || !select.value) {
        showCenterAlert('Vui lòng chọn một tài liệu từ kho!');
        return;
    }
    const filePath = select.value;
    const selectedOption = select.options[select.selectedIndex];
    const fileName = selectedOption ? (selectedOption.getAttribute('data-name') || selectedOption.text) : filePath;

    const currFilesDiv = document.getElementById('currFiles');
    if (currFilesDiv) {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'cnt-item';
        itemDiv.style.cssText = 'display:inline-flex;align-items:center;gap:8px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:6px 14px;font-size:12px;font-weight:600;color:#334155;margin:4px 6px 4px 0;box-shadow:0 1px 2px rgba(15,23,42,.04);';
        itemDiv.innerHTML = `
            <i class="fa fa-folder-open" style="color:#64748b;"></i>
            <span title="${esc(fileName)}">${esc(fileName)}</span>
            <input type="hidden" name="existing_giao_trinh[]" value="${esc(filePath)}">
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;padding:0 2px;line-height:1;margin-left:4px;transition:color 0.15s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'" title="Xóa">&times;</button>
        `;
        currFilesDiv.appendChild(itemDiv);
    }

    closeCurriculumLibrary();
    select.value = '';
};

function showUploadedFiles(input) {
    const files = Array.from(input.files);
    addUploadedGiaoTrinhFiles(files);
}

function addUploadedGiaoTrinhFiles(files) {
    uploadedGiaoTrinhFiles.push(...Array.from(files));
    renderGiaoTrinhPreviews();
}

function renderGiaoTrinhPreviews() {
    let c = document.getElementById('currFiles');
    c.querySelectorAll('.gt-upload-preview').forEach(function(el){ el.remove(); });

    uploadedGiaoTrinhFiles.forEach(function(f, idx) {
        let span = document.createElement('span');
        span.className = 'gt-upload-preview';
        span.style.cssText = 'display:inline-flex;align-items:center;gap:8px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:6px 14px;font-size:12px;font-weight:600;color:#334155;margin:4px 6px 4px 0;box-shadow:0 1px 2px rgba(15,23,42,.04);';
        span.innerHTML = '<i class="fa fa-file-text-o" style="color:#64748b;"></i> <span>' + esc(f.name) + '</span> ' +
            ' <button type="button" onclick="removeUploadedGiaoTrinh(' + idx + ')" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;padding:0 2px;line-height:1;margin-left:4px;transition:color 0.15s;" onmouseover="this.style.color=\'#ef4444\'" onmouseout="this.style.color=\'#94a3b8\'" title="Xóa tệp mới chọn">&times;</button>';
        c.appendChild(span);
    });

    let realInput = document.getElementById('giaoTrinhInput');

    if (realInput && window.DataTransfer) {
        try {
            let dt = new DataTransfer();
            uploadedGiaoTrinhFiles.forEach(function(f){ dt.items.add(f); });
            realInput.files = dt.files;
        } catch (error) {
            // The submit handler attaches files directly to FormData.
            console.warn('Không thể đồng bộ danh sách tệp với input:', error);
        }
    }
}

function removeUploadedGiaoTrinh(idx) {
    uploadedGiaoTrinhFiles.splice(idx, 1);
    renderGiaoTrinhPreviews();
}

function removeExistingFile(btn, filename) {
    let span = btn.parentElement;
    span.style.textDecoration = 'line-through';
    span.style.opacity = '0.4';
    btn.disabled = true;
    let h = document.createElement('input');
    h.type = 'hidden'; h.name = 'remove_giao_trinh[]'; h.value = filename;
    span.appendChild(h);
}

function escAttr(s) { return String(s||'').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

document.addEventListener('DOMContentLoaded', function() {
    if (new URLSearchParams(window.location.search).get('focus') === 'q') {
        let el = document.getElementById('searchInput');

        if (el) {
            el.focus();
            let v = el.value;
            el.value = '';
            el.value = v;
        }
    }
});

function toggleStatusMenu(e, id) {
    e.stopPropagation();
    let m = document.getElementById('statusMenu' + id);
    let isVisible = m.style.display === 'block';
    document.querySelectorAll('.status-menu').forEach(function(el) { el.style.display = 'none'; });
    document.querySelectorAll('.mh-status-badge').forEach(function(el) { el.setAttribute('aria-expanded', 'false'); });

    if (!isVisible) {
        m.style.display = 'block';
        let badge = document.getElementById('statusBadge' + id);
        let badgeRect = badge.getBoundingClientRect();
        let menuRect = m.getBoundingClientRect();
        let top = badgeRect.bottom + 6;
        if (top + menuRect.height > window.innerHeight - 8) {
            top = Math.max(8, badgeRect.top - menuRect.height - 6);
        }
        m.style.top = top + 'px';
        m.style.left = Math.max(8, Math.min(badgeRect.left, window.innerWidth - menuRect.width - 8)) + 'px';
        badge.setAttribute('aria-expanded', 'true');
    }
}

document.addEventListener('click', function(e) {
    document.querySelectorAll('.status-menu').forEach(function(el) { el.style.display = 'none'; });
    document.querySelectorAll('.mh-status-badge').forEach(function(el) { el.setAttribute('aria-expanded', 'false'); });
});

window.addEventListener('scroll', function() {
    document.querySelectorAll('.mh-status-menu').forEach(function(el) { el.style.display = 'none'; });
    document.querySelectorAll('.mh-status-badge').forEach(function(el) { el.setAttribute('aria-expanded', 'false'); });
}, true);
window.addEventListener('resize', function() {
    document.querySelectorAll('.mh-status-menu').forEach(function(el) { el.style.display = 'none'; });
    document.querySelectorAll('.mh-status-badge').forEach(function(el) { el.setAttribute('aria-expanded', 'false'); });
});

function updateSubjectStatus(e, id, status) {
    e.stopPropagation();
    let m = document.getElementById('statusMenu' + id);
    m.style.display = 'none';
    let badge = document.getElementById('statusBadge' + id);
    badge.setAttribute('aria-expanded', 'false');
    
    fetch('/admincp/center/mon-hoc/' + id + '/toggle-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ is_active: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let icon = document.getElementById('statusIcon' + id);
            let statusText = document.getElementById('statusText' + id);

            if (status == 1) {
                icon.className = 'fa fa-globe';
                badge.className = 'mh-status-badge is-public';
                statusText.textContent = 'Public';
            } else {
                icon.className = 'fa fa-lock';
                badge.className = 'mh-status-badge is-private';
                statusText.textContent = 'Private';
            }
        } else {
            alert(data.message || 'Lỗi khi cập nhật trạng thái');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}

let checkMaTimeout;
let isMaMhDuplicate = false;

function scheduleCheckMaMonHoc(input) {
    clearTimeout(checkMaTimeout);
    checkMaTimeout = setTimeout(() => checkMaMonHoc(input), 500);
}

function checkMaMonHoc(input) {
    let ma = input.value.trim();
    let errorDiv = document.getElementById('maMhError');
   
    if (!ma || input.readOnly) {
        isMaMhDuplicate = false;
        errorDiv.style.display = 'none';
        input.style.borderColor = '#e2e8f0';

        return;
    }
    
    errorDiv.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang kiểm tra...';
    errorDiv.style.color = '#64748b';
    errorDiv.style.display = 'block';

    fetch('/admincp/center/mon-hoc/check-ma', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ ma_monhoc: ma })
    })
    .then(r => r.json())
    .then(data => {
        if (data.exists) {
            isMaMhDuplicate = true;
            errorDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> Mã môn học đã tồn tại';
            errorDiv.style.color = '#ef4444';
            errorDiv.style.display = 'block';
            input.style.borderColor = '#ef4444';
        } else {
            isMaMhDuplicate = false;
            errorDiv.style.display = 'none';
            input.style.borderColor = '#10b981';
        }
    })
    .catch(e => {
        console.error(e);
        errorDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Lỗi kiểm tra. Vui lòng thử lại.';
        errorDiv.style.color = '#ef4444';
        errorDiv.style.display = 'block';
    });
}

@if($errors->has('ma_monhoc'))
document.addEventListener('DOMContentLoaded', function() {
    openAddEdit(null);
    let fMaMH = document.getElementById('fMaMH');
    let errorDiv = document.getElementById('maMhError');
    fMaMH.value = '{{ old('ma_monhoc') }}';
    document.getElementById('fTenMH').value = '{{ old('ten_monhoc') }}';
    document.getElementById('fMoTa').value = '{{ old('mo_ta') }}';
    errorDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> {{ $errors->first('ma_monhoc') }}';
    errorDiv.style.color = '#ef4444';
    errorDiv.style.display = 'block';
    fMaMH.style.borderColor = '#ef4444';
});
@endif




































































let modalBtItemIndex = 1;
let modalBtFileIndex = 1;
let modalEditors = {};
let btItemIndex = 0;
let btFileIndex = 0;
let editors = {};
window._questionPickerFilter = 'all';


























// Attach listeners for quiz config calculations
document.addEventListener('DOMContentLoaded', function() {
    ['homework_total_score', 'homework_pass_percent', 'quiz_auto_score_max', 'quiz_essay_score_max'].forEach(id => {
        const input = document.getElementById(id);

        if (!input) return;
        input.addEventListener('input', function () {
            const changedField = id === 'homework_total_score' ? 'total' : (id === 'quiz_auto_score_max' ? 'auto' : 'essay');

            if (id === 'homework_pass_percent') {
                updatePassScorePreview();

                return;
            }
            updateQuizConfigSummary(changedField);
        });
    });
    syncHomeworkModeUI();
});









// ═══ STANDALONE EXAMS ═══

@if(isset($editSubjects) && $editSubjects->count() > 0)
(function() {
    let rawSubjects = @json($editSubjects);
    rawSubjects.forEach(function(s) {
        let lessons = [];

        if (s.sessions_json) {
            try {
                let parsed = (typeof s.sessions_json === 'string')
                    ? JSON.parse(s.sessions_json)
                    : s.sessions_json;

                if (Array.isArray(parsed)) {
                    parsed.forEach(function(les) {
                        let items = [];
                        let lessonItems = les.comps || les.items || [];
                        if (Array.isArray(lessonItems)) {
                            lessonItems.forEach(function(item) {
                                let tType = item.type || 'doc';
                                let tSourceId = item.source_id || item.sourceId || '';
                                let tCloudUrl = item.url || item.cloudUrl || '';
                                if (!tCloudUrl && tSourceId && contentLibrary[tType]) {
                                    let libItem = contentLibrary[tType].find(x => String(x.id) === String(tSourceId));
                                    if (libItem) {
                                        tCloudUrl = libItem.url || libItem.file_path || '';
                                    }
                                }
                                items.push({
                                    type: tType,
                                    name: item.name || '',
                                    sourceId: tSourceId,
                                    cloudUrl: tCloudUrl,
                                    cho_phep_xem_truoc: !!(item.cho_phep_xem_truoc || item.free_demo)
                                });
                            });
                        }
                        lessons.push({ title: les.title || 'Buổi học', items: items });
                    });
                }
            } catch(e) {}
        }
        subjects.push({
            id: s.id,
            name: s.tenhocphan || '',
            ma: s.mahocphan || '',
            lessons: lessons,
            giao_trinh: s.giao_trinh_files || '',
            giao_trinh_add_lib: [],
            giao_trinh_remove: [],
            giao_trinh_uploads: []
        });
    });
    subjectCounter = subjects.length;
})();

@endif
@if(isset($editStandaloneExams) && $editStandaloneExams->count() > 0)
(function() {
    let rawExams = @json($editStandaloneExams);
    rawExams.forEach(function(e) {
        let html = '<div class="cnt-item"><div class="cnt-icon cnt-icon-exam">📝</div><div class="cnt-info">'+esc(e.ten)+'</div>'
        +'<input type="hidden" name="standalone_exam_ids[]" value="'+e.exam_id+'"><button type="button" class="cnt-del" onclick="this.closest(\'.cnt-item\').remove()">✕</button></div>';
        document.getElementById('standaloneExams').insertAdjacentHTML('beforeend', html);
    });
})();
@endif

@if(isset($editProgram) && !empty($editProgram->cert_template_id))
(function() {
    let sel = document.getElementById('certTemplateSelect');
    if (sel && sel.value) { previewCert(sel); }
})();
@endif





</script>

<script>
let currentDeleteForm = null;
function requestDeleteSubject(e, count) {
    e.preventDefault();
    currentDeleteForm = e.currentTarget;
    let modal = document.getElementById('deleteAlertModal');
    let btn = document.getElementById('delAlertConfirmBtn');
    let title = document.getElementById('delAlertTitle');
    let msg = document.getElementById('delAlertMsg');
    let icon = document.getElementById('delAlertIcon');
    let closeButton = document.getElementById('delAlertCloseBtn');
    
    if(count > 0) {
        icon.innerHTML = '<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>';
        title.innerHTML = 'Không thể xóa môn học!';
        msg.innerHTML = 'Môn học này đang được sử dụng trong <b>' + count + '</b> chương trình. Vui lòng gỡ môn học khỏi các chương trình đó trước khi xóa.';
        closeButton.textContent = 'Đã hiểu';
        btn.style.display = 'none';
    } else {
        icon.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i>';
        title.innerHTML = 'Xác nhận xóa môn học';
        msg.innerHTML = 'Bạn có chắc chắn muốn xóa môn học này không? Hành động này không thể hoàn tác.';
        closeButton.textContent = 'Hủy';
        btn.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i> Xóa môn học';
        btn.style.display = 'inline-block';
    }
    modal.style.display = 'flex';
}
function submitDeleteForm() {
    if(currentDeleteForm) currentDeleteForm.submit();
}
</script>

<div id="deleteAlertModal" class="mh-edit-overlay" style="z-index:10000;">
    <div class="mh-alert-panel" role="dialog" aria-modal="true" aria-labelledby="delAlertTitle">
        <div class="mh-alert-header">
            <span id="delAlertIcon" class="mh-alert-icon"><i class="fa fa-trash" aria-hidden="true"></i></span>
            <h3 id="delAlertTitle" class="mh-alert-title">Xác nhận xóa môn học</h3>
            <button type="button" class="mh-modal-close" onclick="document.getElementById('deleteAlertModal').style.display='none'" aria-label="Đóng">&times;</button>
        </div>
        <div class="mh-alert-body">
            <p id="delAlertMsg"></p>
        </div>
        <div class="mh-alert-footer">
            <button type="button" id="delAlertCloseBtn" class="mh-alert-button" onclick="document.getElementById('deleteAlertModal').style.display='none'">Hủy</button>
            <button type="button" id="delAlertConfirmBtn" class="mh-alert-button mh-alert-button--danger" onclick="submitDeleteForm()"><i class="fa fa-trash" aria-hidden="true"></i> Xóa môn học</button>
        </div>
    </div>
</div>

@endsection

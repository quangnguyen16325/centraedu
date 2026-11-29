@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-dialogue-viewer.css') }}?v=2">
<script src="{{ asset('js/center-dialogue-viewer.js') }}?v=2"></script>
<script src="{{ asset('js/center-vocabulary-editor.js') }}?v=1"></script>
<link rel="stylesheet" href="{{ asset('css/class-program-schedule.css') }}?v=4">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{font-family:'Inter',sans-serif;box-sizing:border-box}
.cd-page{width:100%!important;max-width:100%!important;float:none!important;padding:0!important;position:relative!important}
.cd-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:16px}
.cd-card-head{padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center}
.cd-card-head h5{margin:0;font-weight:700;font-size:14px;color:#1e293b}
.cd-mini-table{width:100%;border-collapse:collapse;font-size:12px}
.cd-mini-table th{text-align:left;padding:10px 14px;font-size:10px;color:#64748b;text-transform:uppercase;letter-spacing:.4px;background:#f8fafc;border-bottom:2px solid #f1f5f9;font-weight:700;white-space:nowrap}
.cd-mini-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9;color:#334155;vertical-align:middle}
.cd-mini-table tbody tr:hover td{background:#f8fafc}
.cd-mini-table tbody tr:last-child td{border-bottom:none}
.cd-mini-table-wrap{overflow-x:auto}
.cd-session-table-wrap{max-height:min(620px,65vh);overflow:auto;scrollbar-width:none;-ms-overflow-style:none}
.cd-session-table-wrap::-webkit-scrollbar{display:none;width:0;height:0}
.cd-session-table-wrap .cd-mini-table thead{position:sticky;top:0;z-index:2}
.cd-table-empty{text-align:center;padding:48px 20px;color:#94a3b8;font-size:13px}
.cd-table-empty i{font-size:22px;display:block;margin-bottom:8px;color:#cbd5e1}
.cd-badge{font-size:10px;padding:2px 8px;border-radius:6px;font-weight:700;display:inline-block}
.cd-badge-green{background:#d1fae5;color:#059669}.cd-badge-amber{background:#fef3c7;color:#d97706}.cd-badge-blue{background:#dbeafe;color:#1e40af}.cd-badge-red{background:#fee2e2;color:#dc2626}.cd-badge-gray{background:#f1f5f9;color:#64748b}.cd-badge-indigo{background:#e0e7ff;color:#3730a3}
.badge-cnt{background:#e2e8f0;color:#64748b;font-size:10px;padding:1px 6px;border-radius:6px;margin-left:4px;font-weight:700}
.cd-schedule-tags{display:grid;grid-template-columns:repeat(auto-fill,minmax(124px,1fr));gap:6px}
.cd-schedule-tag{display:flex;align-items:center;justify-content:center;min-width:0;background:#e0f2fe;color:#0369a1;padding:4px 8px;border-radius:8px;font-size:12px;font-weight:600;white-space:nowrap}
.cd-panel-toolbar{padding:10px 16px;background:#f8fafc;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.cd-panel-toolbar-label{font-size:12px;color:#64748b;font-weight:600}
.cd-student-name-cell{display:flex;flex-direction:column;gap:2px;min-width:160px}
.cd-student-name-cell strong{color:#1e293b;font-size:13px;font-weight:700}
.cd-student-name-cell span{color:#94a3b8;font-size:11px}
.cd-score-pill{display:inline-flex;align-items:center;justify-content:center;min-width:38px;padding:3px 9px;border-radius:999px;font-size:12px;font-weight:800;background:#f1f5f9;color:#475569}
.cd-score-pill.is-good{background:#d1fae5;color:#059669}
.cd-score-pill.is-warn{background:#fef3c7;color:#b45309}
.cd-score-pill.is-bad{background:#fee2e2;color:#dc2626}
.cd-score-empty{color:#cbd5e1;font-size:12px}
.cd-attn-tags{display:flex;flex-wrap:wrap;gap:4px}
.cd-attn-tag{border:1px solid #e2e8f0;background:#fff;color:#64748b;border-radius:999px;font-size:10px;font-weight:700;padding:3px 9px;line-height:1.3;cursor:pointer;white-space:nowrap;transition:all .15s ease}
.cd-attn-tag.is-active{background:var(--tag-bg,#f1f5f9);color:var(--tag-color,#475569);border-color:transparent}
.cd-attn-tag:disabled{opacity:.55;cursor:not-allowed}
.cd-attn-legend{display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:11px;color:#94a3b8}
.cd-attn-legend .cd-attn-tag{cursor:default;pointer-events:none}
.cd-config-table td:first-child{color:#64748b;width:180px;white-space:nowrap}
.cd-config-table td:last-child{font-weight:600;color:#1e293b}
.cd-config-section-title td{padding-top:16px!important;font-weight:800!important;color:#0f172a!important;font-size:12px;text-transform:uppercase;letter-spacing:.4px;background:#f8fafc!important}
.cd-info-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px}
@media(max-width:768px){.cd-info-row{grid-template-columns:1fr}}
.cd-tabs{display:flex;gap:0;background:#fff;border-radius:14px 14px 0 0;border:1px solid #e2e8f0;border-bottom:2px solid #e2e8f0;overflow-x:auto;-webkit-overflow-scrolling:touch}
.cd-tabs::-webkit-scrollbar{height:0}
.cd-tab{padding:12px 20px;font-size:12px;font-weight:600;color:#94a3b8;cursor:pointer;border-bottom:3px solid transparent;transition:all .2s;white-space:nowrap;text-align:center;flex:1;min-width:0}
.cd-tab i{margin-right:5px}
.cd-tab:hover{color:#3b82f6;background:#f8fafc}
.cd-tab.active{color:#1e40af;border-bottom-color:#3b82f6;background:#eff6ff}
.cd-tab .badge-cnt{background:#e2e8f0;color:#64748b;font-size:10px;padding:1px 6px;border-radius:6px;margin-left:4px;font-weight:700}
.cd-tab.active .badge-cnt{background:#dbeafe;color:#1e40af}
.cd-tab-panel{display:none;background:#fff;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 14px 14px;min-height:200px;margin-bottom:20px}
.cd-tab-panel.active{display:block}
.cd-manual-session-form{display:grid;grid-template-columns:120px 145px 115px 115px minmax(220px,320px) 90px;gap:10px;align-items:end;justify-content:start}
.cd-manual-session-form>div{min-width:0}
.cd-manual-session-form .form-control,.cd-manual-session-form .btn{box-sizing:border-box;width:100%;height:36px!important;min-height:36px!important;padding-top:6px!important;padding-bottom:6px!important}
.cd-manual-session-form>.btn{align-self:end;margin:0!important}
.cd-manual-session-form .is-invalid,#manualSessionEditForm .is-invalid{border-color:#ef4444!important;box-shadow:0 0 0 3px rgba(239,68,68,.12)!important}
@media(max-width:1100px){.cd-manual-session-form{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:640px){.cd-manual-session-form{grid-template-columns:1fr}}
.st-session-actions{flex-shrink:0;display:flex;align-items:center;gap:6px}
.st-session-actions form{display:flex;margin:0}
.st-session-actions .cd-session-action,.st-session-actions .cd-session-cancel{display:inline-flex;align-items:center;justify-content:center;min-height:30px;padding:0 10px;border-radius:7px;border:1px solid;font-size:11px;font-weight:700;line-height:1;cursor:pointer;white-space:nowrap}
.st-session-actions .cd-session-action{border-color:#bfdbfe;background:#eff6ff;color:#1d4ed8}
.st-session-actions .cd-session-cancel{border-color:#fecaca;background:#fff7f7;color:#dc2626}
.st-session-actions .cd-session-action:hover{background:#dbeafe}
.st-session-actions .cd-session-cancel:hover{background:#fee2e2}
.st-session-actions .cd-session-create-extra{display:inline-flex;align-items:center;justify-content:center;gap:4px;min-height:30px;padding:0 10px;border-radius:7px;border:1px solid var(--primary-color,#1E3A8A);background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));color:#fff;font-size:11px;font-weight:700;line-height:1;cursor:pointer;white-space:nowrap;text-decoration:none;transition:all .15s ease}
.st-session-actions .cd-session-create-extra:hover{background:linear-gradient(135deg,var(--primary-color,#1E3A8A),var(--primary-dark,#172554));color:#fff;box-shadow:0 2px 6px rgba(30, 58, 138,.25)}
.cd-feedback-overlay{display:none;position:fixed;inset:0;z-index:220000;background:rgba(15,23,42,.54);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px}
.cd-feedback-overlay.is-visible{display:flex}
.cd-feedback-dialog{width:min(460px,100%);background:#fff;border-radius:16px;box-shadow:0 24px 64px rgba(15,23,42,.28);overflow:hidden}
.cd-feedback-head{display:flex;align-items:center;gap:12px;padding:18px 20px;border-bottom:1px solid #e2e8f0}
.cd-feedback-icon{width:36px;height:36px;border-radius:10px;background:#eff6ff;color:#2563eb;display:inline-flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.cd-feedback-overlay.is-danger .cd-feedback-icon{background:#fff1f2;color:#e11d48}
.cd-feedback-title{margin:0;flex:1;color:#1e293b;font-size:16px;font-weight:800}
.cd-feedback-close{border:0;background:#f1f5f9;color:#64748b;width:32px;height:32px;border-radius:50%;font-size:20px;line-height:1;cursor:pointer}
.cd-feedback-close:hover{background:#e2e8f0;color:#334155}
.cd-feedback-message{margin:0;padding:20px;color:#475569;font-size:13px;line-height:1.6;white-space:pre-line}
.cd-feedback-actions{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px;border-top:1px solid #e2e8f0;background:#f8fafc}
.cd-feedback-button{border:1px solid #dbe4f0;background:#fff;color:#334155;border-radius:8px;padding:9px 15px;font-size:13px;font-weight:700;cursor:pointer}
.cd-feedback-button:hover{background:#f1f5f9}
.cd-homework-form .cd-homework-section{padding:16px;margin-bottom:16px;border:1px solid #e2e8f0;border-radius:10px;background:#fff}
.cd-homework-form .cd-homework-heading{display:flex;align-items:center;gap:6px;margin:0 0 12px;color:#475569;font-size:12px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
.cd-homework-form .cd-homework-mode-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.cd-homework-form .cd-homework-mode{position:relative;display:flex;min-width:0;margin:0;cursor:pointer}
.cd-homework-form .cd-homework-mode input{position:absolute;width:1px;height:1px;opacity:0}
.cd-homework-form .cd-homework-mode-copy{display:flex;flex-direction:column;gap:3px;width:100%;min-width:0;min-height:74px;padding:12px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#475569;font-size:12px;line-height:1.4}
.cd-homework-form .cd-homework-mode-copy strong{font-size:12px;font-weight:700;color:#334155}
.cd-homework-form .cd-homework-mode-copy small{color:#64748b;font-size:11px;line-height:1.4}
.cd-homework-form .cd-homework-mode input:checked+.cd-homework-mode-copy{border-color:var(--primary-color,#1E3A8A);background:#fff5f5}
.cd-homework-form .cd-homework-mode input:checked+.cd-homework-mode-copy strong{color:var(--primary-color,#1E3A8A)}
.cd-homework-form .cd-homework-mode input:focus-visible+.cd-homework-mode-copy{outline:2px solid var(--primary-color,#1E3A8A);outline-offset:2px}
.cd-homework-form .form-group{margin-bottom:14px}
.cd-homework-form .form-group label{display:block;margin:0 0 6px;color:#475569;font-size:12px;font-weight:700}
.cd-homework-form .form-control{width:100%;height:38px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#0f172a;font-size:13px;line-height:1.4;box-shadow:none}
.cd-homework-form textarea.form-control{height:auto;min-height:80px;resize:vertical}
.cd-homework-form input[type="file"].form-control{height:auto;min-height:38px;padding:6px 10px}
.cd-homework-form .form-control:focus{border-color:var(--primary-color,#1E3A8A);box-shadow:0 0 0 3px rgba(30, 58, 138,.1)}
.cd-homework-form .cd-homework-section-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.cd-homework-form .cd-homework-section-head .cd-homework-heading{margin:0}
.cd-homework-form .cd-homework-section-actions{display:flex;gap:8px;flex-wrap:wrap}
.cd-homework-form .cd-homework-section-actions .ce-btn{min-height:38px}
.cd-homework-form .cd-homework-question-picker{padding:14px;margin-top:12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc}
.cd-homework-form .cd-homework-question-picker .cd-homework-picker-fields{display:flex;gap:10px;margin-bottom:12px}
.cd-homework-form .cd-homework-question-picker .cd-homework-picker-subject{flex:0 1 220px;min-width:0}
.cd-homework-form .cd-homework-question-picker .cd-homework-picker-search{position:relative;flex:1;min-width:0}
.cd-homework-form .cd-homework-question-picker .cd-homework-picker-search>i{position:absolute;z-index:1;top:50%;left:14px;transform:translateY(-50%);color:#94a3b8;font-size:14px;pointer-events:none}
.cd-homework-form .cd-homework-question-picker .cd-homework-picker-search-input{box-sizing:border-box;height:42px!important;padding:0 14px 0 40px!important;border-radius:10px;font-size:13px;font-weight:500}
.cd-homework-form .cd-homework-question-picker .cd-homework-picker-search-input::placeholder{color:#94a3b8}
.cd-homework-form .cd-homework-filter{padding:6px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#475569;font-size:12px;font-weight:700;cursor:pointer}
.cd-homework-form .cd-homework-filter.is-active{border-color:var(--primary-color,#1E3A8A);background:#fff5f5;color:var(--primary-color,#1E3A8A)}
.cd-homework-form .cd-homework-submit{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;min-height:40px;margin-top:8px}
.cd-homework-form .cd-homework-file-row{display:flex;align-items:center;gap:10px;padding:10px;margin-bottom:8px;border:1px solid #e2e8f0;border-radius:10px;background:#fff}
.cd-homework-form .cd-homework-file-row .form-control{min-width:0;flex:1}
.cd-homework-form .cd-homework-file-row .center-form-file{flex:1 1 48%;min-width:0}
.cd-homework-form .cd-homework-file-row input[name$="[ghi_chu]"]{flex:1 1 40%;min-width:0}
.cd-homework-form .cd-homework-field-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.cd-homework-form .cd-homework-date-time{display:grid;grid-template-columns:minmax(0,1fr) 110px;gap:8px}
.cd-homework-form .cd-homework-date-time>.center-form-date{min-width:0;height:42px}
.cd-homework-form .cd-homework-date-time>.center-form-date>i{top:0;bottom:0;right:14px;height:42px;display:flex;align-items:center;transform:none}
.cd-homework-form .cd-homework-date-time .is-invalid{border-color:#ef4444!important}
.cd-homework-form .cd-homework-date-error{display:block;min-height:16px;margin-top:4px;color:#dc2626;font-size:11px;line-height:16px}
.cd-homework-form .center-form-select__button,.cd-homework-form .center-form-date-visible{height:42px;font-size:13px;font-weight:600}
@media(max-width:640px){.cd-homework-form .cd-homework-section{padding:14px}.cd-homework-form .cd-homework-mode-grid,.cd-homework-form .cd-homework-field-grid{grid-template-columns:1fr}.cd-homework-form .cd-homework-file-row{flex-wrap:wrap}.cd-homework-form .cd-homework-file-row .center-form-file,.cd-homework-form .cd-homework-file-row input[name$="[ghi_chu]"]{flex:1 1 100%}.cd-homework-form .cd-homework-question-picker .cd-homework-picker-fields{flex-wrap:wrap}.cd-homework-form .cd-homework-question-picker .cd-homework-picker-subject,.cd-homework-form .cd-homework-question-picker .cd-homework-picker-search{flex:1 1 100%}}
.cd-feedback-button-primary{border-color:#9f1239;background:linear-gradient(135deg,#1E3A8A,#a61b31);color:#fff}
.cd-flashcard-row{overflow:hidden;margin-bottom:12px;border:1px solid #dbe4ef;border-radius:14px;background:#fff;box-shadow:0 3px 12px rgba(15,23,42,.04)}
.cd-flashcard-row-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;border-bottom:1px solid #e8eef5;background:#f8fafc}
.cd-flashcard-row-title{display:flex;align-items:center;gap:10px;color:#1e293b;font-size:14px}
.cd-flashcard-row-title i{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:9px;background:#dcfce7;color:#15803d;font-size:14px}
.cd-flashcard-row-head .center-form-button--danger{min-height:34px;padding:0 12px;border-radius:9px}
.cd-flashcard-row-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding:16px}
.cd-flashcard-row-field{display:block;min-width:0;margin:0;color:#64748b;font-size:12px;font-weight:700}
.cd-flashcard-row-field span{display:block;margin-bottom:7px}
.cd-flashcard-row-field textarea.form-control{width:100%;min-height:100px;padding:11px 12px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#1e293b;font-size:14px;font-weight:500;line-height:1.5;resize:vertical;box-shadow:none}
.cd-flashcard-row-field textarea.form-control:focus{border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.12)}
.cd-dialogue-copy-text{width:100%;min-height:240px;padding:14px 16px;border:1px solid #cbd5e1;border-radius:12px;background:#fff;color:#1e293b;font-size:15px;line-height:1.7;resize:vertical;box-sizing:border-box}
@media(max-width:640px){.cd-flashcard-row-fields{grid-template-columns:1fr;gap:12px;padding:14px}}
.cd-flashcard-library-editor{padding:20px;border:1px solid #dbe4ef;border-radius:16px;background:#fff}
.cd-flashcard-library-head{display:flex;align-items:center;gap:11px;margin-bottom:20px}
.cd-flashcard-library-head>i{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:11px;background:#dcfce7;color:#15803d;font-size:18px}
.cd-flashcard-library-head h5{margin:0;color:#0f172a;font-size:16px;font-weight:800}
.cd-flashcard-library-head p{margin:3px 0 0;color:#64748b;font-size:12px}
.cd-flashcard-library-label{display:block;margin-bottom:8px;color:#475569;font-size:12px;font-weight:700}
.cd-flashcard-library-select.form-control{height:44px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#1e293b;font-size:13px;box-shadow:none}
.cd-flashcard-library-select.form-control:focus{border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.12)}
.cd-flashcard-source-preview{margin-top:18px}
.cd-flashcard-preview-stage{padding:16px;border:1px solid #e2e8f0;border-radius:14px;background:#f8fafc}
.cd-flashcard-preview-head{display:flex;align-items:center;justify-content:space-between;gap:10px;max-width:720px;margin:0 auto 12px}
.cd-flashcard-preview-head strong{color:#334155;font-size:12px}
.cd-flashcard-preview-progress{padding:5px 10px;border-radius:999px;background:#e8f7ed;color:#15803d;font-size:11px;font-weight:800;white-space:nowrap}
.cd-flashcard-preview-card{display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;width:min(100%,720px);min-height:220px;padding:24px;border:1px solid #dbe4ef;border-radius:16px;background:#fff;box-shadow:0 10px 28px rgba(15,23,42,.07);cursor:pointer;transition:transform .2s,box-shadow .2s,border-color .2s}
.cd-flashcard-preview-stage .cd-flashcard-preview-card{margin-left:auto!important;margin-right:auto!important}
.cd-flashcard-preview-card:hover{transform:translateY(-2px);border-color:#86efac;box-shadow:0 14px 32px rgba(15,23,42,.1)}
.cd-flashcard-preview-card:focus-visible{outline:3px solid rgba(22,163,74,.25);outline-offset:3px}
.cd-flashcard-preview-card.is-flipped{background:#f0fdf4;border-color:#bbf7d0}
.cd-flashcard-preview-side{color:#64748b;font-size:10px;font-weight:800;letter-spacing:.1em}
.cd-flashcard-preview-text{color:#0f172a;font-size:clamp(20px,2vw,28px);font-weight:800;line-height:1.4;text-align:center;white-space:pre-wrap;overflow-wrap:anywhere}
.cd-flashcard-preview-hint{color:#94a3b8;font-size:11px}
.cd-flashcard-preview-nav{display:flex;justify-content:center;gap:8px;margin-top:14px}
.cd-flashcard-preview-nav .center-form-button:disabled{opacity:.45;background:#f8fafc}
.cd-flashcard-library-note{display:flex;align-items:flex-start;gap:10px;margin-top:16px;padding:12px 14px;border:1px solid #dbeafe;border-radius:11px;background:#f8fbff;color:#475569;font-size:12px;line-height:1.6}
.cd-flashcard-library-note i{margin-top:2px;color:#2563eb;font-size:14px}
.cd-flashcard-library-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px}
.cd-flashcard-library-actions-end{display:flex;gap:8px;flex-wrap:wrap}
@media(max-width:640px){.cd-flashcard-library-editor{padding:14px}.cd-flashcard-preview-stage{padding:12px}.cd-flashcard-preview-card{min-height:180px}.cd-flashcard-library-actions>.center-form-button,.cd-flashcard-library-actions-end{width:100%}.cd-flashcard-library-actions-end .center-form-button{flex:1}}
.cd-feedback-button-primary:hover{background:linear-gradient(135deg,#671314,#8f1730)}
.modal.class-student-modal-open{display:flex!important;opacity:1!important;align-items:center;justify-content:center;position:fixed;inset:0;z-index:210000;padding:20px;background:rgba(15,23,42,.54);backdrop-filter:blur(4px)}
.modal.class-student-modal-open .modal-dialog{width:min(520px,100%);margin:0;transform:none!important}
#createSessionModal.class-student-modal-open .modal-dialog{width:min(640px,100%)!important;max-width:640px!important}
#manualSessionModal.class-student-modal-open .modal-dialog{width:min(720px,100%)!important;max-width:720px!important}
.class-student-modal-open .modal-content{display:flex;max-height:calc(100vh - 40px);overflow:hidden;border:0!important;border-radius:16px!important;box-shadow:0 24px 64px rgba(15,23,42,.28);flex-direction:column}
.class-student-modal-open .modal-header{display:flex;align-items:center;padding:18px 20px;border-bottom:1px solid #e2e8f0;background:#fff!important;color:#1e293b!important}
.class-student-modal-open .modal-header .close{order:2;margin-left:auto;font-size:24px;line-height:1;color:#64748b!important;opacity:1}
.class-student-modal-open .modal-title{font-size:16px;font-weight:800;color:inherit!important}
.class-student-modal-open .modal-body{min-height:0;overflow-y:auto;padding:20px}
.class-student-modal-open .modal-footer{flex-shrink:0;padding:14px 20px;background:#f8fafc;border-top:1px solid #e2e8f0}
.manual-session-label{display:block;margin:0 0 6px;font-size:13px!important;font-weight:700!important;color:#475569!important}
.class-mode-radio-pills{display:flex;flex-wrap:wrap;gap:10px}
.cps-platform-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));width:100%}
.cps-platform-options .custom-radio-pill{display:flex;justify-content:center;width:100%;min-width:0}
.custom-radio-pill{display:inline-flex;align-items:center;gap:8px;padding:9px 15px;border:1px solid #cbd5e1!important;border-radius:10px!important;background:#f8fafc!important;cursor:pointer;font-size:13px!important;color:#334155!important;margin:0!important;outline:none!important;box-shadow:none!important;user-select:none;-webkit-tap-highlight-color:transparent!important;transition:border-color .15s ease,background-color .15s ease,color .15s ease!important}
.custom-radio-pill:hover{border-color:#94a3b8!important;background:#f1f5f9!important}
.custom-radio-pill.is-active,.custom-radio-pill:has(input:checked){border-color:#2563eb!important;background:#eff6ff!important;box-shadow:0 0 0 1px #2563eb!important;color:#1d4ed8!important;font-weight:600!important}
.custom-radio-pill:focus,.custom-radio-pill:focus-visible,.custom-radio-pill:focus-within{outline:none!important;box-shadow:none!important}
.custom-radio-pill.is-active:focus,.custom-radio-pill.is-active:focus-visible{outline:none!important;box-shadow:0 0 0 1px #2563eb!important}
.custom-radio-pill input[type="radio"]{width:15px!important;height:15px!important;min-height:15px!important;max-height:15px!important;padding:0!important;margin:0!important;border:none!important;outline:none!important;box-shadow:none!important;background:transparent!important;cursor:pointer;-webkit-appearance:auto!important;appearance:auto!important;accent-color:#2563eb!important}
.custom-radio-pill input[type="radio"]:focus,.custom-radio-pill input[type="radio"]:focus-visible,.custom-radio-pill input[type="radio"]:active{outline:none!important;box-shadow:none!important;border:none!important}
#manualSessionModal .form-control,#manualSessionModal input:not([type="radio"]):not([type="checkbox"]),#manualSessionModal select,#manualSessionModal textarea,#createSessionModal .form-control,#createSessionModal input:not([type="radio"]):not([type="checkbox"]),#createSessionModal select,#createSessionModal textarea{height:42px!important;min-height:42px!important;padding:0 14px!important;border-radius:10px!important;border:1px solid #cbd5e1!important;font-size:13px!important;font-weight:600!important;line-height:1.4!important;color:#334155!important;background:#f8fafc!important;box-shadow:none!important;transition:border-color .2s ease,box-shadow .2s ease,background-color .2s ease!important}
#manualSessionModal textarea,#createSessionModal textarea{height:auto!important;min-height:72px!important;padding:10px 14px!important}
#manualSessionModal .form-control:focus,#manualSessionModal input:not([type="radio"]):not([type="checkbox"]):focus,#manualSessionModal select:focus,#manualSessionModal textarea:focus,#createSessionModal .form-control:focus,#createSessionModal input:not([type="radio"]):not([type="checkbox"]):focus,#createSessionModal select:focus,#createSessionModal textarea:focus{background:#fff!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important}
#createSessionModal .center-form-select__button,#manualSessionModal .center-form-select__button,#createSessionModal .center-form-date input,#manualSessionModal .center-form-date input{background-color:#f8fafc!important;border:1px solid #cbd5e1!important;border-radius:10px!important;font-size:13px!important;font-weight:600!important;color:#334155!important;height:42px!important}
#createSessionModal .center-form-select__button:focus,#createSessionModal .center-form-select.is-open .center-form-select__button,#manualSessionModal .center-form-select__button:focus,#manualSessionModal .center-form-select.is-open .center-form-select__button,#createSessionModal .center-form-date input:focus,#manualSessionModal .center-form-date input:focus{background-color:#fff!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important}
#manualSessionModal .modal-footer .btn,#createSessionModal .modal-footer .btn{min-height:38px;border-radius:9px!important;font-size:13px;font-weight:700}
.ce-live-edit-box{background:#fff;border:1px solid #cbd5e1;border-radius:14px;padding:18px 20px;margin-top:10px;box-shadow:0 4px 14px rgba(15,23,42,.05);box-sizing:border-box}
.ce-live-datetime-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:12px;margin-bottom:14px}
.ce-live-edit-box input:not([type="radio"]):not([type="checkbox"]),.ce-live-edit-box select,.ce-live-edit-box textarea,.ce-live-edit-box .center-form-date input{height:42px!important;min-height:42px!important;padding:0 14px!important;border-radius:10px!important;border:1px solid #cbd5e1!important;font-size:13px!important;font-weight:600!important;line-height:1.4!important;color:#334155!important;background:#f8fafc!important;box-shadow:none!important;transition:border-color .2s ease,box-shadow .2s ease,background-color .2s ease!important}
.ce-live-edit-box .center-form-date input{padding:0 42px 0 14px!important}
.ce-live-edit-box textarea{height:auto!important;min-height:72px!important;padding:10px 14px!important}
.ce-live-edit-box input:not([type="radio"]):not([type="checkbox"]):focus,.ce-live-edit-box select:focus,.ce-live-edit-box textarea:focus,.ce-live-edit-box .center-form-date input:focus{background:#fff!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important}
@media(max-width:640px){
.ce-live-edit-box{padding:12px 10px!important;border-radius:12px!important}
.ce-live-datetime-grid{grid-template-columns:1fr 1fr!important;gap:10px!important}
.ce-live-date-col{grid-column:1/-1!important}
.ce-live-edit-footer{display:flex!important;justify-content:flex-end!important;gap:8px!important}
.ce-live-edit-footer .ce-btn{flex:1 1 auto!important;text-align:center!important;justify-content:center!important}
}
@media(max-width:320px){
.ce-live-datetime-grid{grid-template-columns:1fr!important}
.ce-live-date-col{grid-column:auto!important}
}
.class-student-search{display:flex;gap:8px}
.class-student-search .form-control{height:40px;border-radius:9px}
.class-student-search-button{flex:0 0 auto;border:0;border-radius:9px;padding:0 15px;background:#1E3A8A;color:#fff;font-size:13px;font-weight:700}
.class-student-search-results,.class-student-selection-list{display:flex;flex-direction:column;gap:8px;margin-top:14px}
.class-student-search-results{max-height:250px;overflow-y:auto;padding-right:4px}
.class-student-selection-list{max-height:220px;overflow-y:auto;padding-right:4px}
.class-student-search-result,.class-student-selection-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:9px}
.class-student-search-result strong,.class-student-selection-item strong{display:block;color:#1e293b;font-size:13px}
.class-student-search-result small,.class-student-selection-item small{display:block;margin-top:2px;color:#64748b;font-size:11px}
.class-student-select-button,.class-student-remove-button{flex:0 0 auto;border:1px solid #dbe4f0;border-radius:7px;padding:6px 9px;background:#fff;color:#334155;font-size:12px;font-weight:700}
.class-student-select-button:hover{border-color:#1E3A8A;color:#1E3A8A}
.class-student-remove-button{border-color:#fecdd3;color:#e11d48}
.class-student-search-empty{margin:14px 0 0;padding:10px 12px;border-radius:9px;background:#f8fafc;color:#64748b;font-size:12px}
.class-student-selection-heading{margin:18px 0 0;color:#475569;font-size:12px;font-weight:800}
@media(max-width:640px){.lesson-head{display:grid;grid-template-columns:minmax(0,1fr) 34px;gap:8px;padding:12px}.lesson-head .title{display:grid;grid-template-columns:22px minmax(0,1fr);align-items:center;min-width:0;width:100%}.lesson-head .title input{min-width:0!important;width:100%!important;text-overflow:ellipsis}.lesson-actions{margin-left:0!important}.lesson-actions button{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;padding:0!important;border:1px solid #fecdd3!important;background:#fff7f7!important;color:#e11d48!important;font-size:13px!important}.lesson-block{margin:10px}.cur-lesson-row{align-items:flex-start}.cur-actions{margin-left:auto}.cd-mini-table-wrap{overflow-x:auto}.cd-mini-table{min-width:560px}}
</style>
<link href="{{ asset('css/center-class-ui.css') }}?v={{ filemtime(public_path('css/center-class-ui.css')) }}" rel="stylesheet">

<div class="cd-page center-class-detail-page">

<div class="cd-feedback-overlay" id="classFeedbackModal" aria-hidden="true">
    <div class="cd-feedback-dialog" role="dialog" aria-modal="true" aria-labelledby="classFeedbackTitle">
        <div class="cd-feedback-head">
            <span class="cd-feedback-icon" id="classFeedbackIcon"><i class="fa fa-info"></i></span>
            <h2 class="cd-feedback-title" id="classFeedbackTitle">Thông báo</h2>
            <button type="button" class="cd-feedback-close" data-class-feedback-close aria-label="Đóng">&times;</button>
        </div>
        <p class="cd-feedback-message" id="classFeedbackMessage"></p>
        <div class="cd-feedback-actions">
            <button type="button" class="cd-feedback-button" id="classFeedbackCancel" hidden>Hủy</button>
            <button type="button" class="cd-feedback-button cd-feedback-button-primary" id="classFeedbackConfirm">Đã hiểu</button>
        </div>
    </div>
</div>

<x-center.page-header
    :title="$lhp->ten_lop"
    :description="$lhp->ma_lop ? 'Mã lớp: ' . $lhp->ma_lop : null"
    icon="fa-users"
>
    <x-slot name="actions">
        <a href="{{ route('ad.center.lhp.edit', $lhp->id) }}" class="center-page-header-btn">
            <i class="fa fa-pencil"></i> <span>Sửa</span>
        </a>
        <a href="{{ route('ad.center.attendance.index', ['lhpId' => $lhp->id]) }}" class="center-page-header-btn">
            <i class="fa fa-check-square-o"></i> <span>Điểm danh</span>
        </a>
        <a href="{{ route('ad.center.lhp.index') }}" class="center-page-header-btn">
            <i class="fa fa-arrow-left"></i> <span>Quay lại</span>
        </a>
    </x-slot>
</x-center.page-header>

<x-center.stat-cards :items="[
    ['count' => count($students), 'label' => 'Học viên', 'icon' => 'fa-users', 'type' => 'primary'],
    ['count' => $programSchedule['class_session_count'] ?? 0, 'label' => 'Bài học', 'icon' => 'fa-calendar', 'type' => 'info'],
    ['count' => $pastSessionCount, 'label' => 'Lịch đã học', 'icon' => 'fa-check', 'type' => 'success'],
    ['count' => $futureSessionCount, 'label' => 'Lịch còn lại', 'icon' => 'fa-clock-o', 'type' => 'warning'],
    ['count' => $lhp->expected_test_count ?? 0, 'label' => 'Kiểm tra/Thi', 'icon' => 'fa-file-text-o', 'type' => 'purple'],
]" />

<div class="cd-info-row">
    <div class="cd-card">
        <div class="cd-card-head"><h5><span style="width:26px;height:26px;font-size:12px;background:#dbeafe;color:#2563eb;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;margin-right:6px;"><i class="fa fa-info-circle" aria-hidden="true"></i></span> Thông tin lớp & Lịch học</h5></div>
        <div style="padding:14px 18px;font-size:13px">
            <table style="width:100%;font-size:13px">
                <tr><td style="color:#94a3b8;width:110px;padding:4px 0">Khóa học</td><td style="font-weight:600;padding:4px 0">{{ $lhp->ten_khoa_hoc ?? '—' }}</td></tr>
                @if(!empty($primaryTeachers) || !empty($secondaryTeachers))
                <tr><td style="color:#94a3b8;padding:4px 0;vertical-align:top">Giáo viên</td><td style="padding:4px 0;font-weight:600">
                    @foreach($primaryTeachers as $teacher)
                        <div>{{ trim($teacher->chucdanh . ' ' . $teacher->hodem . ' ' . $teacher->ten) }} <span style="color:#94a3b8;font-weight:400;font-size:12px">(GV chính)</span></div>
                    @endforeach
                    @foreach($secondaryTeachers as $teacher)
                        <div>{{ trim($teacher->chucdanh . ' ' . $teacher->hodem . ' ' . $teacher->ten) }} <span style="color:#94a3b8;font-weight:400;font-size:12px">(GV phụ)</span></div>
                    @endforeach
                </td></tr>
                @endif
                @if($company)
                    <tr>
                        <td style="color:#94a3b8;padding:4px 0">Doanh nghiệp</td>
                        <td style="padding:4px 0">
                            {{ $company->ten }}
                            @if(!empty($company->ma_dn))
                                <span style="color:#64748b;font-weight:400">({{ $company->ma_dn }})</span>
                            @endif
                        </td>
                    </tr>
                @endif
                <tr><td style="color:#94a3b8;padding:4px 0">Hình thức học</td><td style="padding:4px 0">
                    @if(!empty($learningModes['offline']['enabled']))
                        <span class="cd-badge" style="background:#d1fae5;color:#059669">Trực tiếp</span>
                    @endif

                    @if(!empty($learningModes['online']['enabled']))
                        <span class="cd-badge cd-badge-blue">Trực tuyến</span>
                    @endif

                    @if(!empty($learningModes['video']['enabled']))
                        <span class="cd-badge" style="background:#ede9fe;color:#7c3aed">Video</span>
                    @endif

                    @if(empty($learningModes['enabled_modes']))
                        <span style="color:#94a3b8">—</span>
                    @endif
                </td></tr>
                @if(!empty($learningModes['offline']['enabled']))
                <tr><td style="color:#94a3b8;padding:4px 0">Cơ sở đào tạo</td><td style="padding:4px 0">{{ $learningModes['offline']['co_so'] ?? '—' }}</td></tr>
                <tr><td style="color:#94a3b8;padding:4px 0">Phòng offline</td><td style="padding:4px 0">{{ $learningModes['offline']['phong_hoc'] ?? '—' }}</td></tr>
                <tr><td style="color:#94a3b8;padding:4px 0">Điểm danh</td><td style="padding:4px 0">{{ $learningModes['offline']['quy_che_label'] ?? '—' }}</td></tr>
                @endif
                <tr><td style="color:#94a3b8;padding:4px 0">Phòng</td><td style="padding:4px 0">{{ $lhp->phong ?? '—' }}</td></tr>
                <tr><td style="color:#94a3b8;padding:4px 0">Nghỉ tối đa HV</td><td style="padding:4px 0"><strong style="color:#1e293b">{{ $lhp->so_buoi_hv_nghi_toi_da ?? 0 }}</strong> buổi</td></tr>
                <tr><td style="color:#94a3b8;padding:4px 0">Nghỉ tối đa GV</td><td style="padding:4px 0"><strong style="color:#1e293b">{{ $lhp->so_buoi_gv_nghi_toi_da ?? 0 }}</strong> buổi</td></tr>
                @if(isset($lhp->applied_leave_config))
                <tr>
                    <td style="color:#94a3b8;padding:4px 0">Cấu hình Báo nghỉ</td>
                    <td style="padding:4px 0">
                        <span style="font-weight:700;color:#1E3A8A;background:#fef2f2;padding:2px 8px;border-radius:6px;font-size:11.5px;border:1px solid #fca5a5">
                            ⚙️ {{ $lhp->applied_leave_config->ten_cau_hinh }}
                        </span>
                    </td>
                </tr>
                @endif
                <tr><td style="color:#94a3b8;padding:4px 0">Trạng thái</td><td style="padding:4px 0"><span class="cd-badge {{ $lhp->status_class }}">● {{ $lhp->status_label }}</span></td></tr>
            </table>
            @if($lhp->lich_hoc)
            <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9">
                <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px"><i class="fa fa-calendar" aria-hidden="true"></i> Lịch học</div>
                <div class="cd-schedule-tags">
                    @foreach($classSchedules as $lh)
                        <span class="cd-schedule-tag">{{ $lh['thu'] }}: {{ $lh['gio_bat_dau'] }} – {{ $lh['gio_ket_thuc'] }}</span>
                    @endforeach
                </div>
                <div class="cd-schedule-summary" style="margin-top:8px;font-size:11px;color:#94a3b8"><i class="fa fa-bar-chart" aria-hidden="true"></i> Tổng: <strong style="color:#1e293b">{{ $onlineActiveSessionCount }}</strong> buổi học trực tuyến | Đã học: <strong style="color:#059669">{{ $onlinePastSessionCount }}</strong> | Còn lại: <strong>{{ $onlineFutureSessionCount }}</strong></div>
            </div>
            @endif
            @if($lhp->ghi_chu)
            <div style="margin-top:12px;padding:8px 12px;background:#fef3c7;border-radius:8px;font-size:12px;color:#92400e"><i class="fa fa-sticky-note-o" aria-hidden="true"></i> {{ $lhp->ghi_chu }}</div>
            @endif
        </div>
    </div>
    <div class="cd-card cd-upcoming-card" style="border:2px solid {{ $upcoming ? '#3b82f6' : '#e2e8f0' }}">
        <div class="cd-card-head" style="{{ $upcoming ? 'background:linear-gradient(135deg,#eff6ff,#dbeafe)' : '' }}"><h5><span style="width:26px;height:26px;font-size:12px;background:#d1fae5;color:#059669;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;margin-right:6px;"><i class="fa fa-video-camera" aria-hidden="true"></i></span> Buổi học tiếp theo</h5></div>
        <div style="padding:18px;text-align:center">
            @if($upcoming)
                @if($upcoming->is_today)<div style="background:#dcfce7;color:#166534;padding:4px 12px;border-radius:8px;font-size:11px;font-weight:700;display:inline-block;margin-bottom:8px"><i class="fa fa-circle" aria-hidden="true"></i> HÔM NAY</div>@endif
                <div style="font-size:20px;font-weight:800;color:#1e293b">{{ $upcoming->display_day }}</div>
                <div class="cd-upcoming-date" style="font-size:28px;font-weight:800;color:#3b82f6;margin:4px 0">{{ substr($upcoming->display_date, 0, 5) }}</div>
                <div style="font-size:14px;color:#64748b;font-weight:600">{{ $upcoming->display_start_time }} – {{ $upcoming->display_end_time }}</div>
                <div style="margin-top:6px"><span class="cd-badge" style="background:{{ $classroomPlatformInfo['bg'] }};color:{{ $classroomPlatformInfo['color'] }}">{{ $classroomPlatformInfo['label'] }}</span></div>
                @if($upcoming->meeting_view['has_meeting_link'])
                <a href="{{ $upcoming->meeting_view['join_url'] }}" target="_blank" class="cd-join-button" style="display:inline-block;margin-top:12px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;padding:10px 28px;border-radius:10px;font-weight:700;font-size:13px;text-decoration:none"><i class="fa fa-external-link" aria-hidden="true"></i> Vào lớp</a>
                @else<div style="margin-top:12px;font-size:11px;color:#94a3b8">Chưa có link học</div>@endif
            @else
                <div style="font-size:32px;margin:12px 0;color:#cbd5e1"><i class="fa fa-calendar-o" aria-hidden="true"></i></div><div style="color:#94a3b8;font-size:13px">Không có buổi học sắp tới</div>
            @endif
        </div>
    </div>
</div>

{{-- Manual session creation is disabled; classes rely on the automatic weekly schedule only. --}}

<div class="cd-tabs">
    <div class="cd-tab active" data-tab="sessions"><i class="fa fa-calendar" aria-hidden="true"></i> Lịch học <span class="badge-cnt">{{ $activeSessionCount }}</span></div>
    <div class="cd-tab" data-tab="students"><i class="fa fa-users" aria-hidden="true"></i> Học viên <span class="badge-cnt">{{ count($students) }}</span></div>
    <div class="cd-tab" data-tab="{{ $examLeaderboardCopy['tab_key'] }}"><i class="fa {{ $examLeaderboardCopy['trophy_icon'] }}" aria-hidden="true"></i> {{ $examLeaderboardCopy['title'] }}</div>
    <div class="cd-tab" data-tab="{{ $certificateLeaderboardCopy['tab_key'] }}"><i class="fa {{ $certificateLeaderboardCopy['trophy_icon'] }}" aria-hidden="true"></i> {{ $certificateLeaderboardCopy['title'] }}</div>
    <div class="cd-tab" data-tab="leaves"><i class="fa fa-plane" aria-hidden="true"></i> Nghỉ phép <span class="badge-cnt">{{ $leaves->count() }}</span></div>
    <div class="cd-tab" data-tab="classroom"><i class="fa fa-video-camera" aria-hidden="true"></i> Phòng học</div>
</div>
<div class="cd-tab-panel active" id="tab-sessions">
    @include('trungtam.lophocphan.partials.session_panel')
</div>
@include('trungtam.lophocphan.partials.online_session_form')
@include('trungtam.lophocphan.partials.bbb_public_access')

<script>
document.addEventListener('click', async (event) => {
    const button = event.target.closest('.js-copy-zoom-public');

    if (!button) {
        return;
    }

    const originalHtml = button.innerHTML;
    const originalTitle = button.title;

    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang lấy link';

    try {
        const response = await fetch(button.dataset.publicLinkUrl, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
        });
        const data = await response.json().catch(() => ({}));

        if (!response.ok || !data.url) {
            throw new Error(data.message || 'Không lấy được link Zoom cho khách.');
        }

        try {
            await navigator.clipboard.writeText(data.url);
        } catch (clipboardError) {
            const input = document.createElement('textarea');
            input.value = data.url;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            input.remove();
        }
    } catch (error) {
        button.innerHTML = '<i class="fa fa-exclamation-circle" aria-hidden="true"></i> Không lấy được link';
        button.title = error.message || 'Vui lòng thử lại.';
        window.setTimeout(() => {
            button.innerHTML = originalHtml;
            button.title = originalTitle;
            button.disabled = false;
        }, 3000);

        return;
    }

    button.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i> Đã sao chép';
    window.setTimeout(() => {
        button.innerHTML = originalHtml;
        button.title = originalTitle;
        button.disabled = false;
    }, 1800);
});
</script>

<div class="modal fade cps-session-modal" id="manualSessionModal" tabindex="-1">
    <div class="modal-dialog" style="max-width:720px;width:100%">
        <div class="modal-content">
            <form method="POST" id="manualSessionEditForm" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-header" style="background:#f8fafc;border-bottom:1px solid #e2e8f0;padding:16px 20px">
                    <button type="button" class="close" data-dismiss="modal" style="font-size:22px;color:#64748b">&times;</button>
                    <h4 class="modal-title" style="font-weight:700;color:#1e293b;font-size:16px;display:flex;align-items:center;gap:8px">
                        <i class="fa fa-pencil-square-o" style="color:#2563eb"></i> Sửa buổi học
                    </h4>
                </div>
                <div class="modal-body" style="padding:20px">
                    <input type="hidden" name="learning_mode" id="manual_edit_mode">
                    <input type="hidden" name="email_gv" value="{{ $defaultTeacherEmail }}">
                    <input type="hidden" name="allow_schedule_conflicts" value="0">

                    <div id="manual_edit_online_platform_group" style="display:none">
                        <div class="form-group" style="margin-bottom:16px">
                            <label class="manual-session-label">Nền tảng phòng học trực tuyến</label>
                            <div class="class-mode-radio-pills cps-platform-options" style="margin-top:6px">
                                <label class="class-mode-radio-pill custom-radio-pill is-active" id="pill_manual_edit_platform_zoom">
                                    <input type="radio" name="meeting_platform" value="{{ $zoomRoomType }}" checked onchange="syncEditPlatformPill(this)">
                                    <i class="fa fa-video-camera" style="color:#2d8cff"></i>
                                    <span>{{ $zoomLabel }}</span>
                                </label>
                                <label class="class-mode-radio-pill custom-radio-pill" id="pill_manual_edit_platform_bbb">
                                    <input type="radio" name="meeting_platform" value="{{ $bbbRoomType }}" onchange="syncEditPlatformPill(this)">
                                    <i class="fa fa-building" style="color:#283593"></i>
                                    <span>{{ $bbbLabel }}</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:16px">
                        <label class="manual-session-label" id="manual_edit_content_label">Nội dung buổi học / Ghi chú</label>
                        <input type="text" name="noi_dung" id="manual_edit_noi_dung" class="form-control" placeholder="Nội dung bài học hoặc ghi chú bù" maxlength="255">
                    </div>

                    <div id="manual_edit_online_link_group" style="display:none">
                        <div class="form-group" style="margin-bottom:16px">
                            <label class="manual-session-label">Link phòng học trực tuyến <small style="color:#64748b;font-weight:400">(Tùy chọn)</small></label>
                            <input type="url" name="meeting_url" id="manual_edit_meeting_url" class="form-control" placeholder="https://..." maxlength="500">
                            <small style="color:#64748b;display:block;margin-top:4px">Hệ thống sẽ tự động tạo phòng Zoom/BBB khi đến giờ học nếu để trống.</small>
                        </div>
                    </div>

                    <div class="form-group" id="manual_edit_room_group" style="margin-bottom:16px">
                        <label for="manual_edit_room" class="manual-session-label">Phòng học</label>
                        <input type="text" name="room" id="manual_edit_room" class="form-control" placeholder="Nhập phòng học" maxlength="255">
                    </div>

                    <div class="form-group" style="margin-bottom:16px">
                        <label class="manual-session-label">Ngày học <span style="color:#ef4444">*</span></label>
                        <x-center.form-date
                            id="manual_edit_date"
                            name="session_date"
                            required
                        />
                    </div>
                    <div class="row" style="margin-bottom:4px">
                        <div class="col-sm-6">
                            <div class="form-group" style="margin-bottom:16px">
                                <label class="manual-session-label">Giờ bắt đầu <span style="color:#ef4444">*</span></label>
                                <x-center.form-time
                                    id="manual_edit_start"
                                    name="start_time"
                                    label="Giờ bắt đầu"
                                    required
                                />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group" style="margin-bottom:16px">
                                <label class="manual-session-label">Giờ kết thúc <span style="color:#ef4444">*</span></label>
                                <x-center.form-time
                                    id="manual_edit_end"
                                    name="end_time"
                                    label="Giờ kết thúc"
                                    required
                                />
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="is_bu" id="manual_edit_is_bu" value="1">
                    <div class="teacher-conflict-feedback" style="display:none">
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                        <span class="conflict-message"></span>
                    </div>
                    <div id="manual_edit_extra_note" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;display:flex;align-items:flex-start;gap:10px">
                        <i class="fa fa-info-circle" style="color:#2563eb;font-size:15px;margin-top:2px;flex-shrink:0"></i>
                        <div style="font-size:12.5px;color:#475569;line-height:1.45">
                            Buổi học này là <strong>buổi học phát sinh / học bù</strong>, không bị ảnh hưởng bởi số buổi tối đa và ngày kết thúc của lớp.
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:14px 20px;display:flex;justify-content:flex-end;gap:10px">
                    <x-center.form-button type="button" variant="secondary" data-dismiss="modal">Đóng</x-center.form-button>
                    <x-center.form-button type="submit" variant="primary">
                        <i class="fa fa-save"></i> Lưu
                    </x-center.form-button>
                </div>
            </form>
        </div>
    </div>
</div>
<x-center.confirm-modal
    id="sessionScheduleConflictConfirmModal"
    title="Xác nhận lưu lịch bị trùng"
    message="Lịch hiện có sẽ không bị thay đổi. Bạn có chắc chắn muốn lưu thêm buổi học bù hoặc buổi học đặc biệt này?"
    confirm-text="Vẫn lưu lịch"
    cancel-text="Kiểm tra lại"
    type="warning"
/>
<div class="cd-tab-panel" id="tab-students">
    @if(empty($students))
        <div class="cd-table-empty"><i class="fa fa-users" aria-hidden="true"></i>Chưa có học viên</div>
    @else
        @if(!empty($studentTagCatalog))
        <div class="cd-panel-toolbar">
            <span class="cd-panel-toolbar-label">Chú thích cờ chú ý:</span>
            <div class="cd-attn-legend">
                @foreach($studentTagCatalog as $tag)
                    <span class="cd-attn-tag is-active" style="--tag-bg: {{ $tag->bg }}; --tag-color: {{ $tag->color }};">{{ $tag->label }}</span>
                @endforeach
            </div>
        </div>
        @endif
        <div class="cd-mini-table-wrap">
        <table class="cd-mini-table">
            <thead>
                <tr>
                    <th>Học viên</th>
                    <th>Email</th>
                    <th>Điểm cuối kỳ</th>
                    <th>Trạng thái</th>
                    @if(!empty($studentTagCatalog))<th>Cờ chú ý</th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach($students as $sv)
                    @php
                        $score = $sv->diem_cuoi_ky ?? null;
                        $scoreClass = $score === null ? '' : ($score >= 8 ? 'is-good' : ($score >= 5 ? 'is-warn' : 'is-bad'));
                        $activeTagKeys = collect($studentTagsByMasv[$sv->masv] ?? [])->pluck('key')->all();
                    @endphp
                    <tr>
                        <td>
                            <div class="cd-student-name-cell">
                                <strong>{{ $sv->hodem }} {{ $sv->ten }}</strong>
                                <span>{{ $sv->masv }}</span>
                            </div>
                        </td>
                        <td style="color:#64748b">{{ $sv->email }}</td>
                        <td>
                            @if($score !== null)
                                <span class="cd-score-pill {{ $scoreClass }}">{{ $score }}</span>
                            @else
                                <span class="cd-score-empty">Chưa có</span>
                            @endif
                        </td>
                        <td>
                            @if($sv->trang_thai == 2)
                                <span class="cd-badge cd-badge-red">Đã rút</span>
                            @else
                                <span class="cd-badge cd-badge-green">Đang học</span>
                            @endif
                        </td>
                        @if(!empty($studentTagCatalog))
                        <td>
                            <div class="cd-attn-tags" data-masv="{{ $sv->masv }}">
                                @foreach($studentTagCatalog as $tag)
                                    <button type="button"
                                            class="cd-attn-tag{{ in_array($tag->key, $activeTagKeys, true) ? ' is-active' : '' }}"
                                            data-tag-key="{{ $tag->key }}"
                                            title="{{ $tag->label }}"
                                            style="--tag-bg: {{ $tag->bg }}; --tag-color: {{ $tag->color }};">
                                        {{ $tag->label }}
                                    </button>
                                @endforeach
                            </div>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>
<div class="cd-tab-panel" id="tab-{{ $examLeaderboardCopy['tab_key'] }}">
    @include('trungtam.lophocphan.partials.exam_leaderboard', [
        'examLeaderboardUrl' => route('ad.center.lhp.exam_leaderboard', $lhp->id),
        'examLeaderboardCopy' => $examLeaderboardCopy,
        'examLeaderboardCurrentMasv' => '',
    ])
</div>
<div class="cd-tab-panel" id="tab-{{ $certificateLeaderboardCopy['tab_key'] }}">
    @include('trungtam.lophocphan.partials.exam_leaderboard', [
        'examLeaderboardUrl' => route('ad.center.lhp.certificate_leaderboard', $lhp->id),
        'examLeaderboardCopy' => $certificateLeaderboardCopy,
        'examLeaderboardCurrentMasv' => '',
    ])
</div>
<div class="cd-tab-panel" id="tab-leaves">
    @if($leaves->isEmpty())
        <div class="cd-table-empty"><i class="fa fa-plane" aria-hidden="true"></i>Chưa có yêu cầu báo nghỉ</div>
    @else
        <div class="cd-mini-table-wrap">
        <table class="cd-mini-table">
            <thead>
                <tr>
                    <th>Giảng viên</th>
                    <th>Ngày nghỉ</th>
                    <th>Số tiết</th>
                    <th>Lý do</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaves as $l)
                <tr>
                    <td style="font-weight:600">{{ $l->ho_ten_gv }}</td>
                    <td>{{ $l->display_date }}</td>
                    <td style="text-align:center">{{ $l->so_tiet_nghi ?? '—' }}</td>
                    <td style="color:#64748b">{{ $l->reason_summary }}</td>
                    <td>
                        @if($l->trang_thai == 'cho_duyet')
                            <span class="cd-badge cd-badge-amber"><i class="fa fa-clock-o" aria-hidden="true"></i> Chờ duyệt</span>
                        @elseif($l->trang_thai == 'da_duyet')
                            <span class="cd-badge cd-badge-green"><i class="fa fa-check" aria-hidden="true"></i> Đã duyệt</span>
                        @else
                            <span class="cd-badge cd-badge-red"><i class="fa fa-times" aria-hidden="true"></i> Từ chối</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

<div class="cd-tab-panel" id="tab-classroom">
    <div class="cd-panel-toolbar">
        <span class="cd-panel-toolbar-label">
            <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:6px;background:{{ $classroomPlatformInfo['color'] }};color:#fff;font-size:11px;margin-right:6px;"><i class="fa {{ $classroomPlatformInfo['icon'] }}"></i></span>
            Nền tảng: <strong style="color:#1e293b">{{ $classroomPlatformInfo['label'] }}</strong>
        </span>
        @if(strtolower($classroomRoomType) === 'webrtc')
            <span class="cd-badge cd-badge-red"><i class="fa fa-exclamation-triangle"></i> room_type: {{ $classroomRoomType }} (Đã cũ — cần cập nhật sang Zoom hoặc BBB)</span>
        @else
            <span class="cd-badge cd-badge-gray">room_type: {{ $classroomRoomType }}</span>
        @endif
    </div>
    <div class="cd-mini-table-wrap">
    <table class="cd-mini-table cd-config-table">
        <tbody>
            <tr class="cd-config-section-title"><td colspan="2"><i class="fa fa-cog" aria-hidden="true"></i> Cấu hình phòng học</td></tr>
            <tr><td>Room Name</td><td style="font-family:monospace">{{ $classroomConfig->room_name ?? '—' }}</td></tr>
            <tr><td>Max Participants</td><td>{{ $classroomConfig->max_participants ?? 50 }}</td></tr>
            <tr><td>Auto Record</td><td>@if($classroomAutoRecord)<span class="cd-badge cd-badge-green"><i class="fa fa-check" aria-hidden="true"></i> Bật</span>@else<span class="cd-badge cd-badge-gray"><i class="fa fa-times" aria-hidden="true"></i> Tắt</span>@endif</td></tr>
            <tr><td>Chat</td><td>@if($classroomConfig->enable_chat ?? true)<span class="cd-badge cd-badge-green"><i class="fa fa-check" aria-hidden="true"></i> Bật</span>@else<span class="cd-badge cd-badge-gray"><i class="fa fa-times" aria-hidden="true"></i> Tắt</span>@endif</td></tr>
            <tr><td>Screen Share</td><td>@if($classroomConfig->enable_screen_share ?? true)<span class="cd-badge cd-badge-green"><i class="fa fa-check" aria-hidden="true"></i> Bật</span>@else<span class="cd-badge cd-badge-gray"><i class="fa fa-times" aria-hidden="true"></i> Tắt</span>@endif</td></tr>

            @if($classroomRoomType === $jitsiRoomType)
            <tr class="cd-config-section-title"><td colspan="2"><i class="fa fa-video-camera" aria-hidden="true"></i> Jitsi Meet Config</td></tr>
            <tr><td>Domain</td><td style="color:#1976d2">{{ config('jitsi.domain', '—') }}</td></tr>
            <tr><td>XMPP Domain</td><td style="font-family:monospace">{{ config('jitsi.xmpp_domain', '—') }}</td></tr>
            <tr><td>App ID</td><td style="font-family:monospace">{{ config('jitsi.jwt_app_id', '—') }}</td></tr>
            <tr><td>JWT Secret</td><td>@if($jitsiConfigured)<span class="cd-badge cd-badge-green"><i class="fa fa-check" aria-hidden="true"></i> Đã cấu hình</span>@else<span class="cd-badge cd-badge-red"><i class="fa fa-times" aria-hidden="true"></i> Chưa có JITSI_JWT_SECRET</span>@endif</td></tr>
            <tr><td>JWT TTL</td><td>{{ config('jitsi.jwt_ttl', 7200) }}s ({{ round(config('jitsi.jwt_ttl', 7200)/3600, 1) }}h)</td></tr>
            @if($jitsiRoomSlug)
            <tr><td>Room Slug</td><td style="font-family:monospace;color:#1976d2">{{ $jitsiRoomSlug }}</td></tr>
            @endif
            <tr><td>Quyền Giảng viên</td><td>
                <div style="display:flex;flex-wrap:wrap;gap:6px">
                    @foreach($jitsiTeacherPermissions as $permission)
                        <span class="cd-badge" style="background:#dbeafe;color:#1d4ed8">{{ $permission }}</span>
                    @endforeach
                </div>
            </td></tr>
            <tr><td>Quyền Học viên</td><td>
                <div style="display:flex;flex-wrap:wrap;gap:6px">
                    @foreach($jitsiStudentPermissions as $permission)
                        <span class="cd-badge" style="background:#e0e7ff;color:#4338ca">{{ $permission }}</span>
                    @endforeach
                </div>
            </td></tr>
            @if($jitsiConfigured && $upcoming)
            <tr><td>Test Join</td><td>
                <a href="{{ route('ad.center.classroom.join', $upcoming->id) }}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,#1976d2,#1565c0);color:#fff;padding:6px 14px;border-radius:8px;font-weight:700;font-size:12px;text-decoration:none"><i class="fa fa-external-link" aria-hidden="true"></i> Vào phòng thử (Session #{{ $upcoming->id }})</a>
            </td></tr>
            @endif
            @elseif($isBBB)
            <tr class="cd-config-section-title"><td colspan="2"><i class="fa fa-video-camera" aria-hidden="true"></i> BigBlueButton Config</td></tr>
            <tr><td>Server URL</td><td style="color:#2563eb">{{ config('bbb.url', '—') ?: '—' }}</td></tr>
            <tr><td>Secret</td><td>@if(!empty(config('bbb.secret')))<span class="cd-badge cd-badge-green"><i class="fa fa-check" aria-hidden="true"></i> Đã cấu hình</span>@else<span class="cd-badge cd-badge-red"><i class="fa fa-times" aria-hidden="true"></i> Chưa có BBB_SECRET</span>@endif</td></tr>
            <tr><td>Checksum</td><td style="font-family:monospace">{{ config('bbb.checksum_algorithm', 'sha256') }}</td></tr>
            @endif
        </tbody>
    </table>
    </div>
</div>

<div class="modal fade" id="addSvModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content" style="border-radius:12px">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Thêm học viên</h4></div>
        <div class="modal-body">
            <label for="add-student-search" style="font-size:13px;font-weight:700;color:#475569">Tìm học viên</label>
            <div class="class-student-search">
                <input type="search" id="add-student-search" class="form-control" placeholder="Nhập mã, họ tên hoặc email">
                <button type="button" id="add-student-search-button" class="class-student-search-button"><i class="fa fa-search"></i> Tìm</button>
            </div>
            <div id="add-student-search-results" class="class-student-search-results" aria-live="polite"></div>
            <p class="class-student-selection-heading">Học viên sẽ được thêm (<span id="add-student-selected-count">0</span>)</p>
            <div id="add-student-selection-list" class="class-student-selection-list"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
            <button type="button" id="add-student-confirm" class="btn btn-primary" style="border-radius:8px" disabled><i class="fa fa-plus"></i> Thêm học viên</button>
        </div>
    </div></div>
</div>

<div class="modal fade" id="importSvModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content" style="border-radius:12px">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Import học viên</h4></div>
        <div class="modal-body"><textarea id="import-masv" class="form-control" rows="5" placeholder="Nhập danh sách MASV&#10;(mỗi dòng 1 mã, hoặc phân cách dấu phẩy)" style="border-radius:8px"></textarea></div>
        <div class="modal-footer"><button class="btn btn-success" style="border-radius:8px" onclick="importSv({{ $lhp->id }})">Import</button></div>
    </div></div>
</div>

<script>
const classFeedbackModal = document.getElementById('classFeedbackModal');
const classFeedbackTitle = document.getElementById('classFeedbackTitle');
const classFeedbackMessage = document.getElementById('classFeedbackMessage');
const classFeedbackIcon = document.getElementById('classFeedbackIcon');
const classFeedbackConfirm = document.getElementById('classFeedbackConfirm');
const classFeedbackCancel = document.getElementById('classFeedbackCancel');
let classFeedbackConfirmCallback = null;
let classFeedbackCloseCallback = null;

function closeClassFeedbackModal() {
    const closeCallback = classFeedbackCloseCallback;

    classFeedbackModal.classList.remove('is-visible', 'is-danger');
    classFeedbackModal.setAttribute('aria-hidden', 'true');
    classFeedbackConfirmCallback = null;
    classFeedbackCloseCallback = null;

    if (closeCallback) {
        closeCallback();
    }
}

function showClassAlert(message, options = {}) {
    classFeedbackTitle.textContent = options.title || 'Thông báo';
    classFeedbackMessage.textContent = message;
    classFeedbackIcon.innerHTML = '<i class="fa fa-info-circle"></i>';
    classFeedbackConfirm.textContent = options.confirmLabel || 'Đã hiểu';
    classFeedbackCancel.hidden = true;
    classFeedbackConfirmCallback = null;
    classFeedbackCloseCallback = options.onClose || null;
    classFeedbackModal.classList.toggle('is-danger', options.tone === 'danger');
    classFeedbackModal.classList.add('is-visible');
    classFeedbackModal.setAttribute('aria-hidden', 'false');
    classFeedbackConfirm.focus();
}

function showClassConfirm(message, options = {}) {
    classFeedbackTitle.textContent = options.title || 'Xác nhận thao tác';
    classFeedbackMessage.textContent = message;
    classFeedbackIcon.innerHTML = '<i class="fa fa-exclamation-triangle"></i>';
    classFeedbackConfirm.textContent = options.confirmLabel || 'Xác nhận';
    classFeedbackCancel.hidden = false;
    classFeedbackConfirmCallback = options.onConfirm || null;
    classFeedbackCloseCallback = null;
    classFeedbackModal.classList.add('is-danger');
    classFeedbackModal.classList.add('is-visible');
    classFeedbackModal.setAttribute('aria-hidden', 'false');
    classFeedbackConfirm.focus();
}

window.alert = showClassAlert;

classFeedbackConfirm.addEventListener('click', function () {
    const confirmCallback = classFeedbackConfirmCallback;

    closeClassFeedbackModal();
    if (confirmCallback) {
        confirmCallback();
    }
});

classFeedbackCancel.addEventListener('click', closeClassFeedbackModal);
classFeedbackModal.addEventListener('click', function (event) {
    if (event.target === classFeedbackModal) {
        closeClassFeedbackModal();
    }
});
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        if (classFeedbackModal.classList.contains('is-visible')) {
            closeClassFeedbackModal();
        }
        const openStudentModal = document.querySelector('.modal.class-student-modal-open');
        if (openStudentModal) {
            closeClassStudentModal(openStudentModal);
        }
    }
});
document.querySelectorAll('[data-class-feedback-close]').forEach(function (button) {
    button.addEventListener('click', closeClassFeedbackModal);
});
document.addEventListener('submit', function (event) {
    const form = event.target.closest('form[data-class-confirm]');

    if (!form || form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();
    showClassConfirm(form.dataset.classConfirmMessage, {
        title: form.dataset.classConfirm,
        confirmLabel: form.querySelector('input[name="force_delete"]') ? 'Xóa buổi học' : '  buổi học',
        onConfirm: function () {
            submitClassSessionForm(form);
        },
    });
});

function openClassStudentModal(modalId) {
    const modal = document.querySelector(modalId);

    if (modalId === '#addSvModal') {
        resetStudentSearchModal();
    }

    modal.classList.add('class-student-modal-open');
    modal.setAttribute('aria-hidden', 'false');
}

function closeClassStudentModal(modal) {
    if (!modal) return;
    if (modal.id === 'createSessionModal') {
        window.activeCurriculumTarget = null;
    }
    modal.classList.remove('class-student-modal-open');
    modal.setAttribute('aria-hidden', 'true');
}

const offlineSessionMode = @json($offlineMode);

function syncManualSessionRoom(mode, groupId, inputId) {
    const roomGroup = document.getElementById(groupId);
    const roomInput = document.getElementById(inputId);
    const isOfflineSession = mode === offlineSessionMode;

    if (!roomGroup || !roomInput) {
        return;
    }

    roomGroup.hidden = !isOfflineSession;
    roomInput.disabled = !isOfflineSession;

    if (!isOfflineSession) {
        roomInput.value = '';
    }
}

function loadClassSessionPanel(url) {
    const requestUrl = new URL(url, window.location.origin);
    const displayUrl = new URL(url, window.location.origin);

    requestUrl.searchParams.set('session_panel', '1');
    requestUrl.searchParams.delete('page');
    displayUrl.searchParams.delete('session_panel');

    const panel = document.getElementById('tab-sessions');
    const request = new XMLHttpRequest();

    panel.classList.add('is-loading');
    request.open('GET', requestUrl.toString(), true);
    request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    request.timeout = 15000;
    request.onload = function () {
        if (request.status >= 200 && request.status < 300) {
            panel.innerHTML = request.responseText;
            const sessionCount = panel.querySelector('[data-session-count]')?.dataset.sessionCount;
            const sessionBadge = document.querySelector('.cd-tab[data-tab="sessions"] .badge-cnt');

            if (sessionCount !== undefined && sessionBadge) {
                sessionBadge.textContent = sessionCount;
            }
            window.history.replaceState({}, '', displayUrl.toString());
            refreshClassProgramSchedule();

            return;
        }

        showClassAlert('Không thể tải danh sách buổi học. Vui lòng thử lại.', { title: 'Tải dữ liệu' });
    };
    request.onerror = request.ontimeout = function () {
        showClassAlert('Không thể tải danh sách buổi học. Vui lòng thử lại.', { title: 'Tải dữ liệu' });
    };
    request.onloadend = function () {
        panel.classList.remove('is-loading');
    };
    request.send();
}

function refreshClassTab(selector) {
    $.get(window.location.href, function (html) {
        const documentResult = new DOMParser().parseFromString(html, 'text/html');
        const updatedPanel = documentResult.querySelector(selector);
        const currentPanel = document.querySelector(selector);

        if (updatedPanel && currentPanel) {
            currentPanel.innerHTML = updatedPanel.innerHTML;
        }
    });
}

function submitClassSessionForm(form) {
    if (form.id === 'manualSessionEditForm') {
        const mode = form.querySelector('[name="learning_mode"]').value;
        const isOnline = (mode === 'online' || mode === 'truc_tuyen');
        if (isOnline) {
            const roomEl = form.querySelector('[name="room"]');
            if (roomEl) roomEl.value = '';
        } else {
            const urlEl = form.querySelector('[name="meeting_url"]');
            if (urlEl) urlEl.value = '';
        }
    } else if (form.id === 'createSessionForm') {
        const dateInput = form.querySelector('[name="session_date"]');
        const startInput = form.querySelector('[name="start_time"]');
        if (dateInput && startInput) {
            const dateVal = dateInput.value;
            const startVal = startInput.value;
            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            const todayStr = `${yyyy}-${mm}-${dd}`;
            const currentTimeStr = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;

            if (dateVal < todayStr || (dateVal === todayStr && startVal <= currentTimeStr)) {
                const errorEl = form.querySelector('.cps-shared-session-error');
                if (errorEl) {
                    errorEl.textContent = 'Thời gian không hợp lệ: Chỉ có thể thêm các buổi học trong tương lai.';
                }
                return;
            }
        }
        const modeChecked = form.querySelector('[name="learning_mode"]:checked');
        const mode = modeChecked ? modeChecked.value : 'online';
        const isOnline = (mode === 'online' || mode === 'truc_tuyen');
        if (isOnline) {
            const roomEl = form.querySelector('[name="room"]');
            if (roomEl) roomEl.value = '';
        } else {
            const urlEl = form.querySelector('[name="meeting_url"]');
            if (urlEl) urlEl.value = '';
        }
    }

    const button = form.querySelector('button[type="submit"]');
    const originalLabel = button ? button.innerHTML : '';
    const request = new XMLHttpRequest();

    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu';
    }

    request.open('POST', form.action, true);
    request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    request.timeout = 15000;
    request.onload = function () {
        let response = {};

        try {
            response = JSON.parse(request.responseText);
        } catch {
            response = {};
        }

        if (request.status >= 200 && request.status < 300) {
            const parentModal = form.closest('.modal');

            const curTarget = window.activeCurriculumTarget;
            window.activeCurriculumTarget = null;

            if (form.id === 'createSessionForm' && curTarget) {
                const targetSubjIdx = curTarget.subjectIdx;
                const targetSessIdx = curTarget.sessionIdx;

                if (typeof targetSubjIdx === 'number' && !isNaN(targetSubjIdx) && classCurriculumSubjects && classCurriculumSubjects[targetSubjIdx]) {
                    const subj = classCurriculumSubjects[targetSubjIdx];
                    if (subj.sessions && subj.sessions[targetSessIdx]) {
                        const sess = subj.sessions[targetSessIdx];
                        const dateVal = form.querySelector('[name="session_date"]')?.value || '';
                        const startVal = form.querySelector('[name="start_time"]')?.value || '';
                        const endVal = form.querySelector('[name="end_time"]')?.value || '';
                        const contentVal = form.querySelector('[name="noi_dung"]')?.value || '';

                        let displayDate = dateVal;
                        const dParts = dateVal.split('-');
                        if (dParts.length === 3) {
                            displayDate = dParts[2] + '/' + dParts[1] + '/' + dParts[0];
                        }

                        const createdSessionId = (response && response.session_id) ? response.session_id : '';
                        const createdSchedule = {
                            id: createdSessionId,
                            is_manual: true,
                            can_edit: true,
                            can_delete: true,
                            date: dateVal,
                            date_label: displayDate,
                            start_time: startVal,
                            end_time: endVal,
                            meeting_url: form.querySelector('[name="meeting_url"]')?.value || '',
                            meeting_platform: form.querySelector('[name="meeting_platform"]:checked')?.value || '',
                            email_gv: '',
                            noi_dung: contentVal,
                            time_label: startVal + '–' + endVal,
                            label: displayDate + ' · ' + startVal + '–' + endVal
                        };
                        sess.online_sessions = Array.isArray(sess.online_sessions) ? sess.online_sessions : [];
                        sess.online_sessions.push(createdSchedule);
                        sess.online_sessions.sort(function (left, right) {
                            return String(left.time_label || '').localeCompare(String(right.time_label || ''));
                        });
                        sess.online_session = sess.online_sessions[0] || null;

                        if (curriculumEditorInstance && typeof curriculumEditorInstance.render === 'function') {
                            curriculumEditorInstance.render();
                        }
                    }
                }
            }

            if (parentModal) {
                closeClassStudentModal(parentModal);
            }

            form.reset();
            loadClassSessionPanel(new URL(window.location.href, window.location.origin).toString() + (window.location.search ? '&' : '?') + 'all_sessions=1');
            showClassAlert(
                response.message || (form.matches('.cd-manual-session-form, #createSessionForm')
                    ? 'Đã thêm buổi học trực tuyến vào chương trình và danh sách buổi học.'
                    : 'Đã cập nhật buổi học.'),
                { title: 'Cập nhật thành công' }
            );

            return;
        }

        const conflictMessage = response.errors?.schedule_conflict?.[0] || '';

        if (conflictMessage) {
            const conflictBox = form.querySelector('.teacher-conflict-feedback');
            const overrideInput = form.querySelector('[name="allow_schedule_conflicts"]');

            if (conflictBox) {
                conflictBox.querySelector('.conflict-message').textContent = conflictMessage;
                conflictBox.style.display = 'flex';
            }

            window.centerConfirmModal('sessionScheduleConflictConfirmModal', {
                message: conflictMessage + ' Lịch hiện có sẽ được giữ nguyên. Bạn có muốn tiếp tục lưu lịch này?',
            }).then(function (confirmed) {
                if (confirmed && overrideInput) {
                    overrideInput.value = '1';
                    submitClassSessionForm(form);
                }
            });

            return;
        }

        showClassSessionError({ responseJSON: response });
    };
    request.onerror = request.ontimeout = function () {
        showClassAlert('Không thể kết nối máy chủ. Vui lòng thử lại.', { title: 'Cập nhật buổi học' });
    };
    request.onloadend = function () {
        if (button) {
            button.disabled = false;
            button.innerHTML = originalLabel;
        }
    };
    request.send(new FormData(form));
}

function validateClassSessionForm(form) {
    const modeInput = form.querySelector('[name="learning_mode"]');
    let modeVal = '{{ $onlineMode }}';
    if (modeInput) {
        const modeChecked = form.querySelector('[name="learning_mode"]:checked');
        modeVal = modeChecked ? modeChecked.value : modeInput.value;
    }
    const isOnline = (modeVal === '{{ $onlineMode }}' || modeVal === 'online');

    const isCreateForm = (form.id === 'createSessionForm');
    const fields = isCreateForm
        ? [
            {name: 'session_date', label: 'Ngày học'},
            {name: 'start_time', label: 'Giờ bắt đầu'},
            {name: 'end_time', label: 'Giờ kết thúc'},
        ]
        : [
            {name: 'session_date', label: 'Ngày học'},
            {name: 'start_time', label: 'Giờ bắt đầu'},
            {name: 'end_time', label: 'Giờ kết thúc'},
        ];
    const invalidFields = fields.filter(function (field) {
        const input = form.querySelector('[name="' + field.name + '"]');
        if (!input) return false;

        const isInvalid = !input.value || input.value.trim() === '';
        input.classList.toggle('is-invalid', isInvalid);

        const customSelectContainer = input.closest('.center-form-select');
        if (customSelectContainer) {
            const btn = customSelectContainer.querySelector('.center-form-select-btn');
            if (btn) btn.classList.toggle('is-invalid', isInvalid);
        }

        return isInvalid;
    });

    if (invalidFields.length) {
        const firstInvalidInput = form.querySelector('[name="' + invalidFields[0].name + '"]');
        const labels = invalidFields.map(function (field) {
            return field.label;
        });
        showClassAlert('Vui lòng chọn hoặc nhập đầy đủ: ' + labels.join(', ') + '.', {
            title: 'Thông tin chưa đầy đủ',
            tone: 'danger',
            onClose: function () {
                if (firstInvalidInput) {
                    const dateContainer = firstInvalidInput.closest('.center-form-date');
                    if (dateContainer) {
                        const visibleInput = dateContainer.querySelector('.center-form-date-visible');
                        if (visibleInput) {
                            visibleInput.focus();
                            return;
                        }
                    }
                    const customSelectContainer = firstInvalidInput.closest('.center-form-select');
                    if (customSelectContainer) {
                        const btn = customSelectContainer.querySelector('.center-form-select-btn');
                        if (btn) {
                            btn.focus();
                            return;
                        }
                    }
                    firstInvalidInput.focus();
                }
            },
        });

        return false;
    }

    const startTime = form.querySelector('[name="start_time"]').value;
    const endTime = form.querySelector('[name="end_time"]').value;

    if (endTime <= startTime) {
        const endTimeInput = form.querySelector('[name="end_time"]');
        endTimeInput.classList.add('is-invalid');
        showClassAlert('Giờ kết thúc phải sau giờ bắt đầu.', {
            title: 'Kiểm tra thời gian buổi học',
            tone: 'danger',
            onClose: function () {
                endTimeInput.focus();
            },
        });

        return false;
    }

    // Validate string lengths for all inputs
    const teacherInput = form.querySelector('[name="email_gv"]');
    if (teacherInput && teacherInput.value.length > 255) {
        showClassAlert('Email giảng viên không được vượt quá 255 ký tự.', { title: 'Dữ liệu quá dài', tone: 'danger' });
        return false;
    }

    const noiDungInput = form.querySelector('[name="noi_dung"]');
    if (noiDungInput && noiDungInput.value.length > 1000) {
        noiDungInput.classList.add('is-invalid');
        showClassAlert('Nội dung buổi học không được vượt quá 1000 ký tự.', {
            title: 'Dữ liệu quá dài',
            tone: 'danger',
            onClose: function () { noiDungInput.focus(); }
        });
        return false;
    }

    if (isOnline) {
        const meetingUrlInput = form.querySelector('[name="meeting_url"]');
        if (meetingUrlInput && meetingUrlInput.value.trim() !== '') {
            const urlVal = meetingUrlInput.value.trim();
            if (urlVal.length > 500) {
                meetingUrlInput.classList.add('is-invalid');
                showClassAlert('Link phòng học trực tuyến không được vượt quá 500 ký tự.', {
                    title: 'Dữ liệu quá dài',
                    tone: 'danger',
                    onClose: function () { meetingUrlInput.focus(); }
                });
                return false;
            }
            const urlRegex = /^https?:\/\/.+/i;
            if (!urlRegex.test(urlVal)) {
                meetingUrlInput.classList.add('is-invalid');
                showClassAlert('Link phòng học trực tuyến không đúng định dạng URL (phải bắt đầu bằng http:// hoặc https://).', {
                    title: 'Định dạng link không hợp lệ',
                    tone: 'danger',
                    onClose: function () {
                        meetingUrlInput.focus();
                    }
                });
                return false;
            }
            meetingUrlInput.classList.remove('is-invalid');
        }
    } else {
        const roomInput = form.querySelector('[name="room"]');
        if (roomInput && roomInput.value.length > 255) {
            roomInput.classList.add('is-invalid');
            showClassAlert('Tên phòng học không được vượt quá 255 ký tự.', {
                title: 'Dữ liệu quá dài',
                tone: 'danger',
                onClose: function () { roomInput.focus(); }
            });
            return false;
        }
    }

    return true;
}

document.addEventListener('submit', function (event) {
    const form = event.target;

    if (!form.matches('.cd-manual-session-form, #manualSessionEditForm, #createSessionForm')) {
        return;
    }

    event.preventDefault();

    if (!validateClassSessionForm(form)) {
        return;
    }

    const conflictBox = form.querySelector('.teacher-conflict-feedback');
    const conflictMessage = conflictBox?.querySelector('.conflict-message')?.textContent.trim() || '';
    const overrideInput = form.querySelector('[name="allow_schedule_conflicts"]');

    if (conflictBox && conflictBox.style.display !== 'none' && conflictMessage && '1' !== overrideInput?.value) {
        window.centerConfirmModal('sessionScheduleConflictConfirmModal', {
            message: conflictMessage + ' Lịch hiện có sẽ được giữ nguyên. Bạn có muốn tiếp tục lưu lịch này?',
        }).then(function (confirmed) {
            if (!confirmed || !overrideInput) {
                return;
            }

            overrideInput.value = '1';
            submitClassSessionForm(form);
        });

        return;
    }

    submitClassSessionForm(form);
});

document.addEventListener('input', function (event) {
    if (event.target.matches('.cd-manual-session-form [name="session_date"], .cd-manual-session-form [name="start_time"], .cd-manual-session-form [name="end_time"], #manualSessionEditForm [name="session_date"], #manualSessionEditForm [name="start_time"], #manualSessionEditForm [name="end_time"], #manualSessionEditForm [name="meeting_url"], #manualSessionEditForm [name="room"], #createSessionForm [name="session_date"], #createSessionForm [name="start_time"], #createSessionForm [name="end_time"], #createSessionForm [name="meeting_url"], #createSessionForm [name="room"]')) {
        event.target.classList.remove('is-invalid');
    }
});

document.addEventListener('change', function (event) {
    if (event.target.matches('#createSessionForm [name="email_gv"], #manualSessionEditForm [name="email_gv"], #createSessionForm [name="learning_mode"]')) {
        event.target.classList.remove('is-invalid');
        const customSelectContainer = event.target.closest('.center-form-select');
        if (customSelectContainer) {
            const btn = customSelectContainer.querySelector('.center-form-select-btn');
            if (btn) btn.classList.remove('is-invalid');
        }
    }
});

let teacherConflictTimer = null;
function checkFormTeacherConflict(form) {
    if (!form) return;
    const overrideInput = form.querySelector('[name="allow_schedule_conflicts"]');

    if (overrideInput) {
        overrideInput.value = '0';
    }
    clearTimeout(teacherConflictTimer);
    teacherConflictTimer = setTimeout(function () {
        const teacherSelect = form.querySelector('[name="email_gv"]');
        const dateInput = form.querySelector('[name="session_date"]');
        const startInput = form.querySelector('[name="start_time"]');
        const endInput = form.querySelector('[name="end_time"]');
        const conflictBox = form.querySelector('.teacher-conflict-feedback');

        if (!teacherSelect || !dateInput || !startInput || !endInput || !conflictBox) {
            return;
        }

        const emailGv = teacherSelect.value;
        const sessionDate = dateInput.value;
        const startTime = startInput.value;
        const endTime = endInput.value;
        const sessionId = form.dataset.sessionId || null;
        const mode = form.dataset.sessionMode || (form.querySelector('[name="learning_mode"]:checked') ? form.querySelector('[name="learning_mode"]:checked').value : 'online');

        if (!emailGv || !sessionDate || !startTime || !endTime || endTime <= startTime) {
            conflictBox.style.display = 'none';
            conflictBox.querySelector('.conflict-message').textContent = '';
            return;
        }

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('email_gv', emailGv);
        formData.append('session_date', sessionDate);
        formData.append('start_time', startTime);
        formData.append('end_time', endTime);
        if (sessionId) {
            formData.append('exclude_session_id', sessionId);
            formData.append('mode', mode);
        }

        fetch('{{ route('ad.center.lhp.sessions.check_teacher_conflict', $lhp->id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data && data.has_conflict) {
                conflictBox.querySelector('.conflict-message').textContent = data.message;
                conflictBox.style.display = 'flex';
            } else {
                conflictBox.style.display = 'none';
                conflictBox.querySelector('.conflict-message').textContent = '';
            }
        })
        .catch(function () {
            conflictBox.style.display = 'none';
        });
    }, 250);
}

document.addEventListener('change', function (e) {
    const form = e.target.closest('#createSessionForm, #manualSessionEditForm');
    if (form && e.target.matches('[name="email_gv"], [name="session_date"], [name="start_time"], [name="end_time"], [name="learning_mode"]')) {
        checkFormTeacherConflict(form);
    }
});

document.addEventListener('input', function (e) {
    const form = e.target.closest('#createSessionForm, #manualSessionEditForm');
    if (form && e.target.matches('[name="session_date"], [name="start_time"], [name="end_time"]')) {
        checkFormTeacherConflict(form);
    }
});

function openCreateSessionModal() {
    const form = document.getElementById('createSessionForm');
    const targetBadge = document.getElementById('create_session_target_badge');
    const error = form ? form.querySelector('.cps-shared-session-error') : null;

    if (form) {
        form.reset();
        form.querySelector('[name="email_gv"]').value = '{{ $defaultTeacherEmail }}';
        form.querySelector('[name="allow_schedule_conflicts"]').value = '0';
        const selectedClassPlatform = document.querySelector('input[name="room_type"]:checked');
        const platform = selectedClassPlatform
            ? selectedClassPlatform.value
            : form.dataset.defaultMeetingPlatform;
        form.querySelectorAll('input[name="meeting_platform"]').forEach(function (radio) {
            radio.checked = radio.value === platform;
        });
        form.action = form.dataset.storeAction;
        form.querySelector('#create_session_method').disabled = true;
        form.querySelector('[name="is_bu"]').value = '1';
        form.querySelector('.js-session-form-title').textContent = 'Thêm buổi học trực tuyến';
        form.querySelector('.js-session-form-note').textContent = 'Buổi trực tuyến này sẽ thêm vào danh sách buổi học của lớp.';
        syncCreatePlatformPill();

        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');
        const todayStr = `${yyyy}-${mm}-${dd}`;
        const dateInput = form.querySelector('[name="session_date"]');
        if (dateInput) {
            dateInput.min = todayStr;
            dateInput.value = todayStr;
        }

        const currentHour = now.getHours();
        let nextHour = currentHour + 1;
        if (nextHour >= 23) {
            const tomorrow = new Date(now.getTime() + 24 * 60 * 60 * 1000);
            const tY = tomorrow.getFullYear();
            const tM = String(tomorrow.getMonth() + 1).padStart(2, '0');
            const tD = String(tomorrow.getDate()).padStart(2, '0');
            if (dateInput) dateInput.value = `${tY}-${tM}-${tD}`;
            nextHour = 9;
        }
        const startH = String(nextHour).padStart(2, '0');
        const endH = String(nextHour + 1).padStart(2, '0');
        const startInput = form.querySelector('[name="start_time"]');
        const endInput = form.querySelector('[name="end_time"]');
        if (startInput) startInput.value = `${startH}:00`;
        if (endInput) endInput.value = `${endH}:30`;
    }
    if (targetBadge) targetBadge.style.display = 'none';
    if (error) error.textContent = '';
    if (window.CenterFormDate) {
        window.CenterFormDate.init();
    }
    openClassStudentModal('#createSessionModal');
}


function syncCreatePlatformPill(radioInput) {
    document.querySelectorAll('#createSessionModal input[name="meeting_platform"]').forEach(function (radio) {
        const pill = radio.closest('.custom-radio-pill');
        if (pill) {
            pill.classList.toggle('is-active', radio.checked);
        }
    });
}

function syncEditPlatformPill(radioInput) {
    document.querySelectorAll('#manualSessionModal input[name="meeting_platform"]').forEach(function (radio) {
        const pill = radio.closest('.custom-radio-pill');
        if (pill) {
            pill.classList.toggle('is-active', radio.checked);
        }
    });
}

$(document).on('click', '[data-student-modal]', function () {
    const modalId = $(this).data('student-modal') === 'import' ? '#importSvModal' : '#addSvModal';

    openClassStudentModal(modalId);
});

$(document).on('change', '#manual_session_mode', function () {
    syncManualSessionRoom(this.value, 'manual_session_room_group', 'manual_session_room');
});

document.addEventListener('DOMContentLoaded', function () {
    const manualSessionMode = document.getElementById('manual_session_mode');

    if (manualSessionMode) {
        syncManualSessionRoom(
            manualSessionMode.value,
            'manual_session_room_group',
            'manual_session_room'
        );
    }
});

$(document).on('click', '.js-class-session-view', function (event) {
    event.preventDefault();
    loadClassSessionPanel(this.href);
});

$(document).on('click', '.modal.class-student-modal-open [data-dismiss="modal"]', function () {
    closeClassStudentModal(this.closest('.modal'));
});

$(document).on('click', '.modal.class-student-modal-open', function (event) {
    if (event.target === this) {
        closeClassStudentModal(this);
    }
});

$(document).on('click', '#add-student-search-button', searchStudentsToAdd);
$(document).on('input', '#add-student-search', function () {
    clearTimeout(studentSearchTimer);
    studentSearchTimer = setTimeout(searchStudentsToAdd, 300);
});
$(document).on('keydown', '#add-student-search', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        searchStudentsToAdd();
    }
});
document.addEventListener('click', function (event) {
    const addButton = event.target.closest('[data-add-student-candidate]');
    const removeButton = event.target.closest('[data-remove-student-candidate]');

    if (addButton) {
        const student = studentSearchCandidates.get(addButton.dataset.addStudentCandidate);
        const remainingCapacity = classStudentCapacity > 0
            ? Math.max(0, classStudentCapacity - currentActiveStudentCount)
            : null;

        if (!student) {
            return;
        }

        if (remainingCapacity !== null && selectedStudentCandidates.size >= remainingCapacity) {
            showClassAlert('Lớp chỉ còn ' + remainingCapacity + ' chỗ trống.', { title: 'Đã đủ sĩ số' });

            return;
        }

        selectedStudentCandidates.set(student.masv, student);
        renderStudentSelection();
        renderStudentSearchResults(Array.from(studentSearchCandidates.values()));

        return;
    }

    if (removeButton) {
        selectedStudentCandidates.delete(removeButton.dataset.removeStudentCandidate);
        renderStudentSelection();
        renderStudentSearchResults(Array.from(studentSearchCandidates.values()));

        return;
    }

    if (event.target.closest('#add-student-confirm')) {
        addSv({{ $lhp->id }});
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.class-student-modal-open').forEach(closeClassStudentModal);
    }
});

document.querySelectorAll('.cd-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.cd-tab').forEach(function(t) { t.classList.remove('active'); });
        document.querySelectorAll('.cd-tab-panel').forEach(function(p) { p.classList.remove('active'); });
        this.classList.add('active');
        let panel = document.getElementById('tab-' + this.dataset.tab);
        if (panel) panel.classList.add('active');
    });
});

const studentSearchUrl = @json(route('ad.center.api.search_sv'));
const existingClassStudentCodes = new Set(@json(collect($students)->pluck('masv')->values()));
const classStudentCapacity = @json($studentCapacity);
const currentActiveStudentCount = @json($activeStudentCount);
const selectedStudentCandidates = new Map();
const studentSearchCandidates = new Map();
let studentSearchTimer = null;

function escapeStudentHtml(value) {
    return String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderStudentSelection() {
    const list = document.getElementById('add-student-selection-list');
    const selected = Array.from(selectedStudentCandidates.values());

    document.getElementById('add-student-selected-count').textContent = selected.length;
    document.getElementById('add-student-confirm').disabled = selected.length === 0;
    list.innerHTML = selected.length
        ? selected.map(function (student) {
            const name = [student.hodem, student.ten].filter(Boolean).join(' ');

            return '<div class="class-student-selection-item">'
                + '<div><strong>' + escapeStudentHtml(student.masv) + ' — ' + escapeStudentHtml(name) + '</strong>'
                + '<small>' + escapeStudentHtml(student.email || 'Chưa có email') + '</small></div>'
                + '<button type="button" class="class-student-remove-button" data-remove-student-candidate="' + escapeStudentHtml(student.masv) + '">Bỏ chọn</button>'
                + '</div>';
        }).join('')
        : '<div class="class-student-search-empty">Chưa chọn học viên nào.</div>';
}

function renderStudentSearchResults(results) {
    const container = document.getElementById('add-student-search-results');

    studentSearchCandidates.clear();
    results.forEach(function (student) {
        studentSearchCandidates.set(student.masv, student);
    });

    if (!results.length) {
        container.innerHTML = '<div class="class-student-search-empty">Không tìm thấy học viên phù hợp.</div>';

        return;
    }

    container.innerHTML = results.map(function (student) {
        const name = [student.hodem, student.ten].filter(Boolean).join(' ');
        const isExisting = existingClassStudentCodes.has(student.masv);
        const isSelected = selectedStudentCandidates.has(student.masv);
        const remainingCapacity = classStudentCapacity > 0
            ? Math.max(0, classStudentCapacity - currentActiveStudentCount)
            : null;
        const hasReachedSelectionCapacity = remainingCapacity !== null
            && selectedStudentCandidates.size >= remainingCapacity;
        const action = isExisting
            ? '<span class="cd-badge cd-badge-gray">Đã ở trong lớp</span>'
            : isSelected
                ? '<span class="cd-badge cd-badge-green">Đã chọn</span>'
                : hasReachedSelectionCapacity
                    ? '<span class="cd-badge cd-badge-amber">Đã đủ sĩ số</span>'
                : '<button type="button" class="class-student-select-button" data-add-student-candidate="' + escapeStudentHtml(student.masv) + '">Chọn</button>';

        return '<div class="class-student-search-result">'
            + '<div><strong>' + escapeStudentHtml(student.masv) + ' — ' + escapeStudentHtml(name) + '</strong>'
            + '<small>' + escapeStudentHtml(student.email || 'Chưa có email') + '</small></div>'
            + action
            + '</div>';
    }).join('');
}

function searchStudentsToAdd() {
    const input = document.getElementById('add-student-search');
    const button = document.getElementById('add-student-search-button');
    const keyword = input.value.trim();

    if (keyword.length < 2) {
        renderStudentSearchResults([]);

        return;
    }

    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
    $.get(studentSearchUrl, { q: keyword, limit: 12 })
        .done(function (response) {
            renderStudentSearchResults(response.results || []);
        })
        .fail(function () {
            showClassAlert('Không thể tìm học viên lúc này. Vui lòng thử lại.', { title: 'Tìm học viên' });
        })
        .always(function () {
            button.disabled = false;
            button.innerHTML = '<i class="fa fa-search"></i> Tìm';
        });
}

function resetStudentSearchModal() {
    selectedStudentCandidates.clear();
    studentSearchCandidates.clear();
    document.getElementById('add-student-search').value = '';
    document.getElementById('add-student-search-results').innerHTML = '';
    renderStudentSelection();
}

function addSv(lhpId) {
    const studentIds = Array.from(selectedStudentCandidates.keys());
    const button = $('#add-student-confirm');

    if (!studentIds.length) {
        showClassAlert('Vui lòng chọn ít nhất một học viên.', { title: 'Thêm học viên' });

        return;
    }

    button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Đang thêm');
    $.post('/admincp/center/lop-hoc/' + lhpId + '/import-students', {
        _token: '{{ csrf_token() }}',
        student_ids: studentIds,
    }, function (response) {
        showClassAlert('Đã thêm ' + response.imported + ' học viên vào lớp.', {
            title: 'Thêm học viên thành công',
        });
        closeClassStudentModal(document.getElementById('addSvModal'));
        refreshClassTab('#tab-students');
    }).fail(showStudentScheduleError).always(function () {
        button.prop('disabled', false).html('<i class="fa fa-plus"></i> Thêm học viên');
    });
}
$(document).on('click', '.cd-attn-tags .cd-attn-tag', function () {
    const button = $(this);

    if (button.prop('disabled')) {
        return;
    }

    const wrap = button.closest('.cd-attn-tags');
    button.prop('disabled', true);
    $.post('{{ $studentTagToggleUrl ?? '' }}', {
        _token: '{{ csrf_token() }}',
        masv: wrap.data('masv'),
        tag_key: button.data('tag-key')
    }, function (res) {
        if (!res || !res.success) {
            showClassAlert((res && res.message) ? res.message : 'Không thể cập nhật tag học viên.', {
                title: 'Tag học viên',
            });

            return;
        }

        const keys = res.active_keys || [];
        wrap.find('.cd-attn-tag').each(function () {
            $(this).toggleClass('is-active', keys.indexOf($(this).data('tag-key')) !== -1);
        });
    }).fail(function (xhr) {
        let message = 'Không thể cập nhật tag học viên.';

        if (xhr.responseJSON) {
            message = xhr.responseJSON.message || message;

            if (xhr.responseJSON.errors) {
                const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                
                if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                    message = xhr.responseJSON.errors[firstKey][0];
                }
            }
        }
        showClassAlert(message, { title: 'Tag học viên' });
    }).always(function () {
        button.prop('disabled', false);
    });
});
function removeSv(lhpId, masv) {
    showClassConfirm('Bạn có chắc chắn muốn xóa học viên ' + masv + '?', {
        title: 'Xác nhận xóa học viên',
        confirmLabel: 'Xóa học viên',
        onConfirm: function () {
            $.post('/admincp/center/lop-hoc/'+lhpId+'/remove-student', {_token:'{{ csrf_token() }}', masv:masv}, function() {
                refreshClassTab('#tab-students');
                showClassAlert('Đã xóa học viên khỏi lớp.', { title: 'Cập nhật thành công' });
            });
        },
    });
}
function importSv(lhpId) {
    const list = $('#import-masv').val();

    if (!list) {
        showClassAlert('Vui lòng nhập danh sách mã học viên.', { title: 'Import học viên' });

        return;
    }

    const studentIds = list.split(/[\n,;]+/).map(studentId => studentId.trim()).filter(Boolean);

    $.post('/admincp/center/lop-hoc/'+lhpId+'/import-students', {_token:'{{ csrf_token() }}', student_ids:studentIds}, function(res) {
        showClassAlert('Đã import ' + res.imported + ' học viên', {
            title: 'Import học viên thành công',
        });
        closeClassStudentModal(document.getElementById('importSvModal'));
        refreshClassTab('#tab-students');
    }).fail(showSessionContentError);
}
function showStudentScheduleError(xhr) {
    let message = 'Không thể thêm học viên vào lớp.';
    if (xhr.responseJSON) {
        if (xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }
        if (xhr.responseJSON.errors) {
            let firstKey = Object.keys(xhr.responseJSON.errors)[0];
            if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                message = xhr.responseJSON.errors[firstKey][0];
            }
        }
    }
    alert(message);
}

function showClassSessionError(xhr) {
    let message = 'Không thể cập nhật buổi học.';

    if (xhr.responseJSON) {
        message = xhr.responseJSON.message || message;
        if (xhr.responseJSON.errors) {
            const firstKey = Object.keys(xhr.responseJSON.errors)[0];
            if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                message = xhr.responseJSON.errors[firstKey][0];
            }
        }
    }

    showClassAlert(message, { title: 'Cập nhật buổi học' });
}

function showSessionContentError(xhr) {
    let message = 'Không thể cập nhật nội dung buổi học.';

    if (xhr.responseJSON) {
        message = xhr.responseJSON.message || message;
        if (xhr.responseJSON.errors) {
            const firstKey = Object.keys(xhr.responseJSON.errors)[0];
            if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                message = xhr.responseJSON.errors[firstKey][0];
            }
        }
    }

    showClassAlert(message, { title: 'Cập nhật nội dung' });
}

$(document).on('click', '.btn-edit-session', function(e) {
    e.preventDefault();
    const button = $(this);
    const s = {
        id: button.data('id'),
        mode: button.data('mode') || 'online',
        ngay_hoc: button.data('date'),
        gio_bat_dau: button.data('start'),
        gio_ket_thuc: button.data('end'),
        noi_dung_giang: button.data('content'),
        trang_thai: button.data('status'),
        so_sv_co_mat: button.data('present'),
        so_sv_vang: button.data('absent'),
        ghi_chu: button.data('note'),
    };
    
    $('#se-id').val(s.id || '');
    $('#se-mode').val(s.mode || 'online');
    $('#se-date-value').text((s.ngay_hoc || '') + ' | ' + (s.gio_bat_dau || '') + ' - ' + (s.gio_ket_thuc || ''));
    $('#se-noidung').val(s.noi_dung_giang || '');
    const statusSelect = document.getElementById('se-trangthai');
    if (statusSelect) {
        statusSelect.value = s.trang_thai || 'chua_hoc';
        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(statusSelect);
        }
    }
    $('#se-comat').val(s.so_sv_co_mat || '');
    $('#se-vang').val(s.so_sv_vang || '');
    $('#se-ghichu').val(s.ghi_chu || '');
    $('#session-content-error').text('');
    $('#sessionContentEditForm .is-invalid').removeClass('is-invalid');
    
    if (window.CenterFormSelect) {
        window.CenterFormSelect.initialize();
    }
    openClassStudentModal('#sessionEditModal');
});
function saveSession() {
    let id = $('#se-id').val();
    let mode = $('#se-mode').val() || 'online';
    let ndi = $('#se-noidung').val();
    let ghichu = $('#se-ghichu').val();
    const error = $('#session-content-error');
    const submitButton = document.getElementById('sessionContentSaveButton');

    error.text('');
    $('#sessionContentEditForm .is-invalid').removeClass('is-invalid');
    
    if (!ndi || ndi.trim() === '') {
        error.text('Vui lòng nhập nội dung giảng dạy.');
        $('#se-noidung').addClass('is-invalid').focus();

        return;
    }

    if (ndi.length > 1000) {
        error.text('Nội dung giảng dạy không được vượt quá 1000 ký tự.');
        $('#se-noidung').addClass('is-invalid').focus();
        return;
    }

    if (ghichu && ghichu.length > 255) {
        error.text('Ghi chú không được vượt quá 255 ký tự.');
        $('#se-ghichu').addClass('is-invalid').focus();
        return;
    }

    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang lưu';
    }

    $.post('/admincp/center/session/' + id + '/update-content', {
        _token: '{{ csrf_token() }}',
        mode: mode,
        noi_dung_giang: ndi,
        trang_thai: $('#se-trangthai').val() || 'chua_hoc',
        so_sv_co_mat: $('#se-comat').val() || null,
        so_sv_vang: $('#se-vang').val() || null,
        ghi_chu: ghichu
    }, function(res) {
        if (res.success) {
            closeClassStudentModal(document.getElementById('sessionEditModal'));
            loadClassSessionPanel(window.location.href);
            showClassAlert('Đã cập nhật nội dung buổi học.', { title: 'Cập nhật thành công' });
        }
    }).fail(showSessionContentError).always(function () {
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fa fa-save" aria-hidden="true"></i> Lưu';
        }
    });
}

$(document).on('submit', '#sessionContentEditForm', function(event) {
    event.preventDefault();
    saveSession();
});
</script>

<div class="modal fade cps-session-modal" id="sessionEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="sessionContentEditForm" novalidate>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Nhập nội dung buổi học</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="se-id">
                    <input type="hidden" id="se-mode" value="online">
                    <div id="se-date" class="cps-session-target">
                        <i class="fa fa-calendar-o" aria-hidden="true"></i>
                        <span id="se-date-value"></span>
                    </div>

                    <div class="form-group">
                        <x-center.form-select
                            id="se-trangthai"
                            name="trang_thai"
                            label="Trạng thái buổi học"
                            :show-placeholder="false"
                            :selected="'chua_hoc'"
                            :options="[
                                ['value' => 'chua_hoc', 'label' => '⚪ Chưa học'],
                                ['value' => 'dang_hoc', 'label' => '🔴 Đang học'],
                                ['value' => 'da_hoc', 'label' => '✅ Đã học'],
                                ['value' => 'huy', 'label' => '✗ Hủy'],
                            ]"
                        />
                    </div>

                    <div class="form-group">
                        <label for="se-noidung" class="manual-session-label">Nội dung giảng dạy <span class="cps-required">*</span></label>
                        <textarea id="se-noidung" class="form-control" rows="4" placeholder="VD: Chương 3: Automat hữu hạn, bài tập trang 45-50..." maxlength="1000"></textarea>
                    </div>

                    <div class="cps-session-time-grid">
                        <div class="form-group">
                            <label for="se-comat" class="manual-session-label">Học viên có mặt</label>
                            <input type="number" id="se-comat" class="form-control" min="0" placeholder="25">
                        </div>
                        <div class="form-group">
                            <label for="se-vang" class="manual-session-label">Học viên vắng</label>
                            <input type="number" id="se-vang" class="form-control" min="0" placeholder="5">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="se-ghichu" class="manual-session-label">Ghi chú</label>
                        <input type="text" id="se-ghichu" class="form-control" placeholder="Ghi chú thêm..." maxlength="255">
                    </div>

                    <p id="session-content-error" class="cps-shared-session-error" role="alert"></p>
                    <div class="cps-session-note">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        <span>Nội dung và số lượng điểm danh sẽ được cập nhật trực tiếp vào buổi học này.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <x-center.form-button type="button" variant="secondary" data-dismiss="modal">Đóng</x-center.form-button>
                    <x-center.form-button id="sessionContentSaveButton" type="submit" variant="primary">
                        <i class="fa fa-save" aria-hidden="true"></i> Lưu
                    </x-center.form-button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="cd-section" id="sec-curriculum">
    <div class="cd-curriculum-card" style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.05)">
        <div class="cd-curriculum-header" style="display:flex;align-items:center;padding:14px 22px;border-bottom:1px solid #e2e8f0;background:#ffffff;">
            <div>
                <div style="font-size:18px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px;">
                    <span style="width:28px;height:28px;font-size:13px;background:#fee2e2;color:#1E3A8A;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="fa fa-book" aria-hidden="true"></i>
                    </span>
                    Chương trình học
                </div>
            </div>
        </div>
        <div style="padding:20px 24px;min-height:120px">
            <x-curriculum.editor
                wrapper-id="classCurriculum"
                mode="nested"
                :read-only="true"
                :subject-select-options="$subjectSelectOptions"
                :exam-select-options="$examSelectOptions"
                :survey-select-options="$surveySelectOptions"
            />
        </div>
    </div>
</div>

<div id="examConfigModal" class="faq-modal-overlay" aria-hidden="true">
    <div class="faq-modal" role="dialog" aria-modal="true" style="max-width:700px;width:95%;">
        <div class="faq-modal-header">
            <h2 class="faq-modal-title">
                <i class="fa fa-sliders" aria-hidden="true"></i>Form Cấu hình Bài thi chi tiết
            </h2>
            <button type="button" onclick="closeExamConfigModal()" class="faq-modal-close" aria-label="Đóng">&times;</button>
        </div>
        <form id="formConfigExam" onsubmit="submitExamConfigForm(event)" class="faq-form" novalidate>
            <input type="hidden" id="ecm_targetContext" value="standalone">

            <div class="faq-form-group">
                <label for="ecm_ten">1. Tên bài thi <span style="color:#ef4444">*</span></label>
                <input type="text" id="ecm_ten" name="ten" class="faq-form-control" required placeholder="VD: Bài thi lớn đánh giá năng lực cấp Chương trình">
            </div>

            <div class="wz-row">
                <div class="faq-form-group" style="flex:1;">
                    <x-center.form-select
                        id="ecm_visibility"
                        name="visibility"
                        label="2. Trạng thái"
                        :options="[
                            ['value' => 'public', 'label' => 'Công khai (Public)', 'title' => 'Công khai (Public)', 'attributes' => []],
                            ['value' => 'private', 'label' => 'Riêng tư (Private)', 'title' => 'Riêng tư (Private)', 'attributes' => []],
                        ]"
                        selected="public"
                    />
                </div>
                <div class="faq-form-group" style="flex:1;">
                    <label for="ecm_thoi_gian_phut">3. Thời gian thi (phút)</label>
                    <input type="number" id="ecm_thoi_gian_phut" name="thoi_gian_phut" class="faq-form-control" value="60" min="1" step="1">
                </div>
            </div>

            <div class="wz-row">
                <div class="faq-form-group" style="flex:1;">
                    <label for="ecm_so_lan_thi_toi_da">4. Số lần tham gia tối đa</label>
                    <input type="number" id="ecm_so_lan_thi_toi_da" name="so_lan_thi_toi_da" class="faq-form-control" value="1" min="1" step="1">
                </div>
                <div class="faq-form-group" style="flex:1;">
                    <label for="ecm_so_cau">5. Số lượng câu hỏi</label>
                    <input type="number" id="ecm_so_cau" name="so_cau" class="faq-form-control" value="10" min="1" step="1">
                </div>
            </div>

            <div class="wz-row-3">
                <div class="faq-form-group" style="flex:1;">
                    <label for="ecm_diem_dung">6. Điểm đúng / câu</label>
                    <input type="number" id="ecm_diem_dung" name="diem_dung" class="faq-form-control" value="1.0" min="0" step="0.1">
                </div>
                <div class="faq-form-group" style="flex:1;">
                    <label for="ecm_diem_sai">7. Điểm trừ sai / câu</label>
                    <input type="number" id="ecm_diem_sai" name="diem_sai" class="faq-form-control" value="0.0" min="0" step="0.1">
                </div>
                <div class="faq-form-group" style="flex:1;">
                    <label for="ecm_diem_toi_da">8. Tổng điểm tối đa</label>
                    <input type="number" id="ecm_diem_toi_da" name="diem_toi_da" class="faq-form-control" value="10.0" min="0.1" step="0.1">
                </div>
            </div>

            <div class="wz-row">
                <div class="faq-form-group" style="flex:1;">
                    <x-center.form-select
                        id="ecm_do_kho"
                        name="do_kho"
                        label="9. Độ khó đề thi"
                        :options="[
                            ['value' => 'de', 'label' => 'Dễ', 'title' => 'Dễ', 'attributes' => []],
                            ['value' => 'trung_binh', 'label' => 'Trung bình', 'title' => 'Trung bình', 'attributes' => []],
                            ['value' => 'kho', 'label' => 'Khó', 'title' => 'Khó', 'attributes' => []],
                        ]"
                        selected="trung_binh"
                    />
                </div>
                <div class="faq-form-group" style="flex:1;">
                    <x-center.form-select
                        id="ecm_nguon_de"
                        name="nguon_de"
                        label="10. Nguồn đề"
                        :options="[
                            ['value' => 'manual', 'label' => 'Chọn thủ công từ Ngân hàng câu hỏi', 'title' => 'Chọn thủ công từ Ngân hàng câu hỏi', 'attributes' => []],
                            ['value' => 'auto', 'label' => 'Tự động ngẫu nhiên theo độ khó', 'title' => 'Tự động ngẫu nhiên theo độ khó', 'attributes' => []],
                        ]"
                        selected="manual"
                    />
                </div>
            </div>

            <div class="faq-modal-actions">
                <button type="button" class="faq-modal-cancel" onclick="closeExamConfigModal()">Hủy</button>
                <button type="submit" id="btnSubmitExamConfig" class="faq-form-submit">
                    <i class="fa fa-save" aria-hidden="true" style="margin-right: 6px;"></i><span>Lưu & Gắn Bài thi</span>
                </button>
            </div>
        </form>
    </div>
</div>

@once('center-form-date-assets')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css">
    <link rel="stylesheet" href="/css/center-form-date.css?v=6.0">
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="/js/center-form-date.js?v=6.0"></script>
@endonce
@once('center-form-file-assets')
    <link rel="stylesheet" href="/css/center-form-file.css?v=1.2">
    <script src="/js/center-form-file.js?v=1.1"></script>
@endonce
@once('center-form-time-assets')
    <link rel="stylesheet" href="/css/center-form-time.css?v=1">
    <script src="/js/center-form-time.js?v=1"></script>
@endonce
@once('center-searchable-select-assets')
    <link rel="stylesheet" href="/css/center-searchable-select.css">
    <script src="/js/center-searchable-select.js"></script>
@endonce
<template id="classHomeworkPublishSelectTemplate">
    <x-center.form-select id="quiz_result_publish_mode" name="result_publish_mode" selected="manual_publish" :show-placeholder="false" :options="[
        ['value' => 'manual_publish', 'label' => 'Chờ giáo viên công bố'],
        ['value' => 'immediate_auto', 'label' => 'Hiển thị ngay sau khi nộp'],
        ['value' => 'after_manual_grade', 'label' => 'Đợi chấm tay xong mới công bố'],
    ]" />
</template>
<template id="classHomeworkStatusSelectTemplate">
    <x-center.form-select id="class-homework-status" name="trang_thai" selected="published" :show-placeholder="false" :options="[
        ['value' => 'published', 'label' => 'Công khai'],
        ['value' => 'draft', 'label' => 'Bản nháp'],
        ['value' => 'closed', 'label' => 'Đã đóng'],
    ]" />
</template>
<template id="classHomeworkAssignedDateTemplate">
    <x-center.form-date id="class-homework-assigned-date" name="assigned_date" label="Ngày giao" :value="now()->toDateString()" />
</template>
<template id="classHomeworkDueDateTemplate">
    <x-center.form-date id="class-homework-due-date" name="due_date" label="Hạn nộp" />
</template>
<template id="classHomeworkAssignedTimeTemplate">
    <x-center.form-time id="class-homework-assigned-time" :value="now()->format('H:i')" label="Giờ giao" />
</template>
<template id="classHomeworkDueTimeTemplate">
    <x-center.form-time id="class-homework-due-time" value="23:59" label="Giờ hạn nộp" />
</template>
<template id="classHomeworkFileTemplate">
    <x-center.form-file id="class-homework-file-template" name="files[0][file]" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" choose-label="Chọn file" />
</template>
<template id="classHomeworkSubjectSelectTemplate">
    <x-center.searchable-select id="search_mon_hoc" name="search_mon_hoc" placeholder="Tất cả môn" search-placeholder="Tìm môn học..." :options="[]" />
</template>
<template id="classFlashcardActionButtonsTemplate">
    <x-center.form-button type="button" variant="secondary" data-flashcard-action="add"><i class="fa fa-plus"></i> Thêm thẻ</x-center.form-button>
    <x-center.form-button type="button" variant="danger" data-flashcard-action="remove" aria-label="Xóa thẻ"><i class="fa fa-trash" aria-hidden="true"></i> Xóa</x-center.form-button>
    <x-center.form-button type="button" variant="secondary" data-flashcard-action="use-library">Dùng lại bản từ kho</x-center.form-button>
    <x-center.form-button type="button" variant="secondary" data-flashcard-action="cancel">Hủy</x-center.form-button>
    <x-center.form-button type="button" variant="primary" data-flashcard-action="save-copy">Lưu bản riêng</x-center.form-button>
    <x-center.form-button type="button" variant="secondary" data-flashcard-action="create-copy"><i class="fa fa-clone" aria-hidden="true"></i> Tạo bản riêng cho lớp này</x-center.form-button>
    <x-center.form-button type="button" variant="primary" data-flashcard-action="update-selection">Cập nhật lựa chọn</x-center.form-button>
    <x-center.form-button type="button" variant="secondary" data-flashcard-action="previous" data-card-prev><i class="fa fa-arrow-left" aria-hidden="true"></i> Thẻ trước</x-center.form-button>
    <x-center.form-button type="button" variant="secondary" data-flashcard-action="next" data-card-next>Thẻ sau <i class="fa fa-arrow-right" aria-hidden="true"></i></x-center.form-button>
</template>

@stop

@section('scripts')
<script>
let LHP_ID = {{ $lhp->id }};
let CSRF   = '{{ csrf_token() }}';
let curriculumLoaded = false;

document.addEventListener('DOMContentLoaded', function() {
    loadCurriculum();
});

function loadCurriculum() {
    curriculumLoaded = true;
    fetch('/admincp/center/lop-hoc/' + LHP_ID + '/curriculum', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            standaloneExams = buildStandaloneExams(data.chapters || []);
            programSurveys = (data.programSurveys || []).map(function (s) {
                return { id: s.survey_id || s.id, name: s.tenmau };
            });
            renderCurriculum(data.chapters);
        });
}

function refreshClassProgramSchedule() {
    fetch('/admincp/center/lop-hoc/' + LHP_ID + '/curriculum', { headers: { 'Accept': 'application/json' } })
        .then(response => {
            if (!response.ok) throw new Error('Curriculum schedule unavailable');

            return response.json();
        })
        .then(data => {
            const schedules = new Map((data.chapters || []).map(chapter => [
                chapter.program_id + ':' + chapter.subject_id + ':' + (chapter.sort_order - 1),
                {
                    online_sessions: chapter.online_sessions || [],
                    schedule_date: chapter.schedule_date || null,
                    schedule_date_label: chapter.schedule_date_label || null,
                    content_dates: (chapter.lessons || []).map(item => ({
                        date: item.session_date || null,
                        label: item.session_date_label || null
                    }))
                }
            ]));

            classCurriculumSubjects.forEach(subject => {
                subject.sessions.forEach(session => {
                    const schedule = schedules.get(session.schedule_key) || {};
                    session.online_sessions = schedule.online_sessions || [];
                    session.online_session = session.online_sessions[0] || null;
                    session.schedule_date = schedule.schedule_date || null;
                    session.schedule_date_label = schedule.schedule_date_label || null;
                    session.comps.forEach((item, index) => {
                        item.session_date = schedule.content_dates?.[index]?.date || null;
                        item.session_date_label = schedule.content_dates?.[index]?.label || null;
                    });
                });
            });

            if (curriculumEditorInstance) curriculumEditorInstance.render();
        })
        .catch(() => showClassAlert('Chưa tải lại được lịch trong chương trình. Vui lòng tải lại trang.'));
}

let classCurriculumSubjects = [];
let standaloneExams = [];
let programSurveys = [];
let editSessions = [];
let currentEditingSubjectIdx = 0;
let curriculumEditorInstance = null;
@php
    $classDocumentLibrary = $allTaiLieu->whereNotIn('loai', ['flashcard', 'dialogue', 'vocabulary'])->values();
@endphp
let contentLibrary = {
    video: @json($allBaiGiang->where('loai','video')->values() ?? []),
    audio: @json($allBaiGiang->where('loai','audio')->values() ?? []),
    scorm: @json($allBaiGiang->where('loai','scorm')->values() ?? []),
    xapi: @json($allBaiGiang->where('loai','xapi')->values() ?? []),
    doc: @json($classDocumentLibrary),
    flashcard: @json($allTaiLieu->where('loai', 'flashcard')->values() ?? []),
    dialogue: @json($allTaiLieu->where('loai', 'dialogue')->values() ?? []),
    vocabulary: @json($allTaiLieu->where('loai', 'vocabulary')->values() ?? []),
    exam: @json($allDeThi->values() ?? []),
    center_exam: @json($allCenterExams->values() ?? []),
    hw: @json($allBaiTap->values() ?? []),
    subjects: []
};

function renderCurriculum(chapters) {
    classCurriculumSubjects = buildClassCurriculumSubjects(chapters || []);

    if (!curriculumEditorInstance) {
        curriculumEditorInstance = window.CurriculumEditor.init('classCurriculum', {
            mode: 'nested',
            sessionLabel: 'Bài học',
            readOnly: true,
            getData: function () { return classCurriculumSubjects; },
            onChange: function () {},
            contentLibrary: contentLibrary,
            onAttachExtra: function (formData, type, subjectIdx) {
                const subject = classCurriculumSubjects[subjectIdx] || {};

                if (subject.subject_id) formData.append('monhoc_id', subject.subject_id);

                return formData;
            },
            hooks: {
                onOpenHomeworkCreator: function () {},
                onEditContent: function () {},
                onRemoveContent: function () {},
                getLibraryItems: function (type, subjectIdx) {
                    return type === 'center_exam' ? getAvailableCenterExams(subjectIdx) : (contentLibrary[type] || []);
                },
                getStandaloneExams: function () { return standaloneExams; },
                getProgramSurveys: function () { return programSurveys; },
                onAttachSubject: function () {},
                onCreateSubject: function () {},
                onAttachStandaloneExam: function () {},
                onAttachProgramSurvey: function () {},
                onOpenExamConfigModal: function () {},
                onRemoveStandaloneExam: function () {},
                onRemoveProgramSurvey: function () {},
                onRemoveSubject: function () {},
                onNotify: function (message, type) { showClassCurriculumToast(message, type); },
                renderPendingSessionNotice: function () { return ''; },
                renderSessionHeaderActions: function () { return ''; },
                renderOnlineSessionActions: function () { return ''; },
            },
        });
    } else {
        curriculumEditorInstance.render();
        if (typeof curriculumEditorInstance.renderStandaloneExams === 'function') curriculumEditorInstance.renderStandaloneExams();
        if (typeof curriculumEditorInstance.renderProgramSurveys === 'function') curriculumEditorInstance.renderProgramSurveys();
    }
}

function buildClassCurriculumSubjects(chapters) {
    let grouped = {};
    chapters.forEach(function(ch) {
        let programId = ch.program_id || 0;
        let subjectId = ch.subject_id || 0;

        if (subjectId === 0) return;

        let key = programId + '-' + subjectId;
        if (!grouped[key]) {
            grouped[key] = {
                program_id: programId, 
                subject_id: subjectId, 
                program_name: ch.program_name || '', 
                subject_name: ch.subject_name || ch.ten_monhoc || 'Môn học',
                ma_monhoc: ch.ma_monhoc || ch.ma || ch.subject_code || ch.mahocphan || '',
                giao_trinh_files: ch.giao_trinh_files || ch.giao_trinh || '',
                sessions: []
            };
        }
        grouped[key].sessions.push({
            title: ch.title || ('Buổi ' + (grouped[key].sessions.length + 1)),
            online_session: ch.online_session || null,
            online_sessions: ch.online_sessions || [],
            schedule_date: ch.schedule_date || null,
            schedule_date_label: ch.schedule_date_label || null,
            schedule_key: programId + ':' + subjectId + ':' + (ch.sort_order - 1),
            comps: (ch.lessons || []).map(function(item) {
                return {
                    type: item.content_type || item.type || 'doc', 
                    name: item.title || item.name || 'Bài học', 
                    sourceId: item.source_id || item.baigiang_id || '', 
                    cloudUrl: item.cloud_url || item.content_url || item.url || '', 
                    mo_ta: item.mo_ta || item.description || '',
                    cho_phep_xem_truoc: !!(item.cho_phep_xem_truoc || item.free_demo),
                    class_copy: !!item.class_copy,
                    program_copy: !!item.program_copy,
                    program_flashcard_copy: !!item.program_flashcard_copy,
                    snapshot_source_id: item.snapshot_source_id || null,
                    flashcards_payload: item.flashcards_payload || null,
                    class_dialogue_copy: !!item.class_dialogue_copy,
                    program_dialogue_copy: !!item.program_dialogue_copy,
                    dialogue_payload: item.dialogue_payload || null,
                    program_dialogue_payload: item.program_dialogue_payload || (item.program_dialogue_copy ? item.dialogue_payload : null),
                    class_vocabulary_copy: !!item.class_vocabulary_copy,
                    program_vocabulary_copy: !!item.program_vocabulary_copy,
                    vocabulary_payload: item.vocabulary_payload || null,
                    program_vocabulary_payload: item.program_vocabulary_payload || (item.program_vocabulary_copy ? item.vocabulary_payload : null),
                    session_date: item.session_date || null,
                    session_date_label: item.session_date_label || null,
                    start_time: item.start_time || null,
                    end_time: item.end_time || null
                };
            })
        });
    });
    return Object.values(grouped);
}

function buildStandaloneExams(chapters) {
    let exams = [];
    chapters.forEach(function (ch) {
        if ((ch.subject_id || 0) !== 0) return;
        (ch.lessons || []).forEach(function (item) {
            exams.push({ id: item.source_id || item.baigiang_id || '', name: item.title || 'Bài thi' });
        });
    });
    return exams;
}

function getAvailableCenterExams(subjectIdx) {
    let exams = contentLibrary.center_exam || [];

    return exams.filter(function(exam) {
        return exam.status === 'published';
    });
}

function attachClassSubject(sel) {
    if (!sel || !sel.value) return;

    let subjectId = sel.value;

    fetch('/admincp/center/lop-hoc/' + LHP_ID + '/program-subject/gan', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ subject_id: subjectId }),
    })
        .then(r => r.json())
        .then(function (result) {
            if (!result.success) {
                alert(result.message || 'Không thể gắn môn học.');
                return;
            }

            showClassCurriculumToast('Đã gắn môn học vào chương trình.', 'success');
            loadCurriculum();
        })
        .catch(function () { alert('Lỗi kết nối khi gắn môn học.'); });
}

function removeClassSubject(subjectIdx) {
    const subject = classCurriculumSubjects[subjectIdx];

    if (!subject) return;

    showClassConfirm(
        'Môn học này sẽ bị gỡ khỏi chương trình đào tạo cùng toàn bộ buổi học. Bạn có chắc chắn muốn tiếp tục?',
        {
            title: 'Xác nhận xóa môn học',
            confirmLabel: 'Xóa môn',
            onConfirm: function() {
                fetch('/admincp/center/lop-hoc/' + LHP_ID + '/program-subject/' + subject.subject_id + '/xoa', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({ program_id: subject.program_id }),
                })
                    .then(function(response) {
                        return response.json().catch(function() { return {}; }).then(function(result) {
                            if (!response.ok || !result.success) {
                                throw new Error(result.message || 'Không thể xóa môn học.');
                            }

                            return result;
                        });
                    })
                    .then(function() {
                        showClassCurriculumToast('Đã xóa môn học khỏi chương trình.', 'success');
                        loadCurriculum();
                    })
                    .catch(function(error) {
                        showClassCurriculumToast(error.message || 'Không thể xóa môn học.', 'error');
                    });
            },
        }
    );
}

function createClassSubject(data, button) {
    if (button && button.disabled) {
        return;
    }

    let originalText = button ? button.innerHTML : '';
    if (button) { button.disabled = true; button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo...'; }

    fetch('/admincp/center/mon-hoc/them-nhanh', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ ten_monhoc: data.name, ma_monhoc: data.ma }),
    })
        .then(async function (r) {
            const contentType = r.headers.get('content-type') || '';
            const result = contentType.includes('application/json') ? await r.json() : {};

            if (!r.ok) {
                throw new Error(result.error || result.message || 'Không thể tạo môn học.');
            }

            if (!result.success || !result.id) {
                throw new Error(result.error || 'Không thể tạo môn học.');
            }

            return result;
        })
        .then(function (result) {
            return fetch('/admincp/center/lop-hoc/' + LHP_ID + '/program-subject/gan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ subject_id: result.id }),
            }).then(r => r.json());
        })
        .then(function (attachResult) {
            if (attachResult && !attachResult.success) {
                alert(attachResult.message || 'Không thể gắn môn học vào chương trình.');
                return;
            }
            loadCurriculum();
        })
        .catch(function (error) {
            alert(error && error.message ? error.message : 'Lỗi kết nối khi tạo môn học.');
        })
        .finally(function () {
            if (button) { button.disabled = false; button.innerHTML = originalText; }
        });
}

function saveStandaloneExamsList(exams) {
    return fetch('/admincp/center/lop-hoc/' + LHP_ID + '/curriculum', { headers: { 'Accept': 'application/json' } })
        .then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok) throw new Error(data.message || 'Không thể tải chương trình học.');

                return data;
            });
        })
        .then(function (data) {
            let programId = 0;
            (data.chapters || []).forEach(function (ch) { if (ch.program_id) programId = ch.program_id; });

            let subjects = classCurriculumSubjects.map(function (subject) {
                return {
                    program_id: subject.program_id,
                    subject_id: subject.subject_id,
                    sessions: subject.sessions,
                };
            });

            subjects.push({
                program_id: programId,
                subject_id: 0,
                sessions: [{ title: 'Bài thi chương trình', comps: exams.map(function (e) {
                    return { type: 'center_exam', name: e.name, sourceId: e.id };
                }) }],
            });

            return fetch('/admincp/center/lop-hoc/' + LHP_ID + '/curriculum', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ subjects: subjects }),
            }).then(function (response) {
                return response.json().then(function (result) {
                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Không thể cập nhật bài thi của chương trình.');
                    }

                    return result;
                });
            });
        });
}

function attachClassStandaloneExam(sel) {
    if (!sel || !sel.value) return;

    let opt = sel.options[sel.selectedIndex];
    let newExam = { id: sel.value, name: opt.dataset.name || opt.text };

    saveStandaloneExamsList(standaloneExams.concat([newExam]))
        .then(function () {
            showClassCurriculumToast('Đã gắn bài thi vào chương trình.', 'success');
            loadCurriculum();
        })
        .catch(function (error) {
            showClassCurriculumToast(error.message || 'Lỗi kết nối khi gắn bài thi.', 'error');
        });
}

function removeClassStandaloneExam(idx) {
    let exams = standaloneExams.slice();
    exams.splice(idx, 1);

    saveStandaloneExamsList(exams)
        .then(function () {
            showClassCurriculumToast('Đã gỡ bài thi khỏi chương trình.', 'success');
            loadCurriculum();
        })
        .catch(function (error) {
            showClassCurriculumToast(error.message || 'Lỗi kết nối khi gỡ bài thi.', 'error');
        });
}

function attachClassProgramSurvey(sel) {
    if (!sel || !sel.value) return;

    let surveyId = sel.value;

    fetch('/admincp/center/lop-hoc/' + LHP_ID + '/program-survey/gan', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ survey_id: surveyId }),
    })
        .then(function (response) {
            return response.json().then(function (result) {
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Không thể đính kèm khảo sát.');
                }

                return result;
            });
        })
        .then(function (result) {
            showClassCurriculumToast('Đã đính kèm mẫu khảo sát vào chương trình.', 'success');
            loadCurriculum();
        })
        .catch(function (error) {
            showClassCurriculumToast(error.message || 'Lỗi kết nối khi đính kèm khảo sát.', 'error');
        });
}

function removeClassProgramSurvey(idx) {
    let survey = programSurveys[idx];
    if (!survey) return;

    fetch('/admincp/center/lop-hoc/' + LHP_ID + '/program-survey/' + survey.id + '/xoa', {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
    })
        .then(function (response) {
            return response.json().then(function (result) {
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Không thể gỡ khảo sát.');
                }

                return result;
            });
        })
        .then(function (result) {
            showClassCurriculumToast('Đã gỡ mẫu khảo sát khỏi chương trình.', 'success');
            loadCurriculum();
        })
        .catch(function (error) {
            showClassCurriculumToast(error.message || 'Lỗi kết nối khi gỡ khảo sát.', 'error');
        });
}

function openExamConfigModal(context) {
    document.getElementById('ecm_targetContext').value = context || 'standalone';
    document.getElementById('ecm_ten').value = '';

    const visSelect = document.getElementById('ecm_visibility');
    if (visSelect) {
        visSelect.value = 'public';
        const w = visSelect.closest('.center-form-select');
        if (w && window.CenterFormSelect && window.CenterFormSelect.sync) window.CenterFormSelect.sync(w);
    }

    document.getElementById('ecm_thoi_gian_phut').value = '60';
    document.getElementById('ecm_so_lan_thi_toi_da').value = '1';
    document.getElementById('ecm_diem_dung').value = '1.0';
    document.getElementById('ecm_diem_sai').value = '0.0';
    document.getElementById('ecm_diem_toi_da').value = '10.0';

    const doKhoSelect = document.getElementById('ecm_do_kho');
    if (doKhoSelect) {
        doKhoSelect.value = 'trung_binh';
        const w = doKhoSelect.closest('.center-form-select');
        if (w && window.CenterFormSelect && window.CenterFormSelect.sync) window.CenterFormSelect.sync(w);
    }

    const nguonDeSelect = document.getElementById('ecm_nguon_de');
    if (nguonDeSelect) {
        nguonDeSelect.value = 'manual';
        const w = nguonDeSelect.closest('.center-form-select');
        if (w && window.CenterFormSelect && window.CenterFormSelect.sync) window.CenterFormSelect.sync(w);
    }

    const modal = document.getElementById('examConfigModal');
    modal.classList.add('is-visible');
    modal.setAttribute('aria-hidden', 'false');
}

function closeExamConfigModal() {
    const modal = document.getElementById('examConfigModal');
    modal.classList.remove('is-visible');
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
}

async function submitExamConfigForm(event) {
    event.preventDefault();
    let btn = document.getElementById('btnSubmitExamConfig');
    let originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo...';

    let fd = new FormData(document.getElementById('formConfigExam'));
    fd.append('_token', CSRF);

    try {
        let res = await fetch('/admincp/center/chuong-trinh/tao-de-thi-ajax', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd,
        });
        let result = await res.json();

        if (!res.ok || !result.success) {
            alert(result.error || 'Lỗi khi tạo bài thi');
            return;
        }

        let exam = result.exam;

        saveStandaloneExamsList(standaloneExams.concat([{ id: exam.id, name: exam.ten }]))
            .then(function () {
                closeExamConfigModal();
                loadCurriculum();
            });
    } catch (err) {
        alert('Lỗi kết nối khi tạo bài thi: ' + err);
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function renderEmbeddedHomeworkCreator(hwPanel) {
    if (!hwPanel) return;
    contentLibrary.subjects = classCurriculumSubjects.map(function(subject) {
        return {id: subject.subject_id, ten_monhoc: subject.subject_name};
    }).filter(function(subject, index, arr) {
        return subject.id && arr.findIndex(function(item) { return String(item.id) === String(subject.id); }) === index;
    });

    hwPanel.innerHTML = `
        <form id="formCreateHw" class="cd-homework-form" onsubmit="submitClassAjaxHw(event)">
            <input type="hidden" name="_token" value="${CSRF}">

            <div class="cd-homework-section">
                <div class="cd-homework-heading">Hình thức giao bài</div>
                <div class="cd-homework-mode-grid">
                    <label class="cd-homework-mode">
                        <input type="radio" name="loai_bai_tap" value="file" checked onchange="syncClassHomeworkModeUI()">
                        <span class="cd-homework-mode-copy">
                            <strong><i class="fa fa-paperclip" aria-hidden="true"></i> Giao bằng file</strong>
                            <small>Học viên nộp bài, giáo viên chấm thủ công.</small>
                        </span>
                    </label>
                    <label class="cd-homework-mode">
                        <input type="radio" name="loai_bai_tap" value="quiz" onchange="syncClassHomeworkModeUI()">
                        <span class="cd-homework-mode-copy">
                            <strong><i class="fa fa-list-ul" aria-hidden="true"></i> Trắc nghiệm trên hệ thống</strong>
                            <small>Hệ thống tách phần tự chấm và chấm tay.</small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="class-homework-name">Tên bài tập <span style="color:#ef4444">*</span></label>
                <input type="text" id="class-homework-name" name="ten" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="class-homework-description">Mô tả / Hướng dẫn chung</label>
                <textarea id="class-homework-description" name="mo_ta" class="form-control" rows="3"></textarea>
            </div>

            <div id="classModeText" class="cd-homework-section">
                <div class="cd-homework-section-head">
                    <div class="cd-homework-heading">Danh sách bài tập / câu hỏi</div>
                    <button type="button" class="ce-btn ce-btn-outline" onclick="addClassBtItem()"><i class="fa fa-plus" aria-hidden="true"></i> Thêm nội dung</button>
                </div>
                <div id="classBtItemsContainer"></div>
            </div>

            <div id="classModeFile" class="cd-homework-section">
                <div class="cd-homework-section-head">
                    <div class="cd-homework-heading">Danh sách tài liệu / file đính kèm</div>
                    <button type="button" class="ce-btn ce-btn-outline" onclick="addClassBtFile()"><i class="fa fa-plus" aria-hidden="true"></i> Thêm file</button>
                </div>
                <div id="classBtFilesContainer"></div>
            </div>

            <div id="classModeQuiz" class="cd-homework-section" style="display:none">
                <div class="cd-homework-section-head">
                    <div class="cd-homework-heading">Danh sách câu hỏi trắc nghiệm</div>
                    <div class="cd-homework-section-actions">
                        <button type="button" class="ce-btn ce-btn-outline" onclick="openQuickAddQuestion()"><i class="fa fa-plus" aria-hidden="true"></i> Tạo trực tiếp</button>
                        <button type="button" class="ce-btn ce-btn-primary" onclick="toggleQuestionPicker()"><i class="fa fa-search" aria-hidden="true"></i> Chọn từ ngân hàng</button>
                    </div>
                </div>
                <div id="btQuestionsContainer"></div>
                <div id="questionPicker" class="cd-homework-question-picker" style="display:none">
                    <div class="cd-homework-picker-fields">
                        <div class="cd-homework-picker-subject">${document.getElementById('classHomeworkSubjectSelectTemplate').innerHTML}</div>
                        <div class="cd-homework-picker-search"><i class="fa fa-search" aria-hidden="true"></i><input type="text" id="qSearchInput" class="form-control cd-homework-picker-search-input" placeholder="Tìm kiếm câu hỏi..." aria-label="Tìm kiếm câu hỏi" oninput="searchQuestions(this.value)"></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
                        <div id="qSearchSummary" style="font-size:12px;color:#64748b;font-weight:600">Chọn kiểu câu hỏi để lọc danh sách.</div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <button type="button" id="qFilter_all" class="cd-homework-filter is-active" onclick="setQuestionPickerFilter('all')">Tất cả</button>
                            <button type="button" id="qFilter_group" class="cd-homework-filter" onclick="setQuestionPickerFilter('group')">Câu hỏi nhóm</button>
                            <button type="button" id="qFilter_single" class="cd-homework-filter" onclick="setQuestionPickerFilter('single')">Câu hỏi đơn</button>
                        </div>
                    </div>
                    <div id="qSearchResults" style="max-height:300px;overflow-y:auto;background:#fff;border-radius:8px"></div>
                </div>
            </div>

            <div id="scoreConfigPanel" class="cd-homework-section">
                <div class="cd-homework-heading"><i class="fa fa-calculator" aria-hidden="true"></i> Cấu hình thang điểm & điều kiện đạt</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label for="homework_total_score">Tổng số điểm</label>
                        <input type="number" id="homework_total_score" name="total_score" class="form-control" value="10" min="0.01" step="0.01" placeholder="Ví dụ: 10">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="homework_pass_percent">% đạt</label>
                        <input type="number" id="homework_pass_percent" name="ti_le_dat" class="form-control" value="50" min="0" max="100" step="1" placeholder="Ví dụ: 50">
                    </div>
                </div>
                <small id="homeworkPassHint" style="display:block;margin-top:8px;color:#64748b;font-size:11px">
                    Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.
                </small>
            </div>

            <div id="quizConfigPanel" class="cd-homework-section" style="display:none">
                <div class="cd-homework-heading"><i class="fa fa-sliders" aria-hidden="true"></i> Cấu hình chấm điểm & công bố kết quả</div>
                <div id="quizConfigSummaryText" style="font-size:12px;color:#64748b;margin-bottom:12px">Hệ thống sẽ tự phân loại bài theo số câu trắc nghiệm tự động và số câu cần chấm tay.</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label for="quiz_total_questions">Tổng số câu hỏi</label>
                        <input type="number" id="quiz_total_questions" name="total_questions" class="form-control" value="0" readonly>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="quiz_max_attempts">Số lần làm tối đa</label>
                        <input type="number" id="quiz_max_attempts" name="max_attempts" class="form-control" value="1" min="1" step="1" placeholder="Ví dụ: 2">
                        <small style="display:block;margin-top:6px;color:#64748b;font-size:11px">
                            Học viên chỉ được làm lại khi điểm tốt nhất hiện tại vẫn chưa đạt mức % pass.
                        </small>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label for="quiz_auto_question_count">Số câu tự động</label>
                        <input type="number" id="quiz_auto_question_count" name="auto_question_count" class="form-control" value="0" readonly>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="quiz_auto_score_max">Điểm phần tự động</label>
                        <input type="number" id="quiz_auto_score_max" name="auto_score_max" class="form-control" min="0" step="0.01" placeholder="Tự động phân bổ">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label for="quiz_essay_question_count">Số câu chấm tay</label>
                        <input type="number" id="quiz_essay_question_count" name="essay_question_count" class="form-control" value="0" readonly>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="quiz_essay_score_max">Điểm phần chấm tay</label>
                        <input type="number" id="quiz_essay_score_max" name="essay_score_max" class="form-control" min="0" step="0.01" placeholder="Tự động phân bổ">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label for="quiz_result_publish_mode">Công bố kết quả</label>
                    ${document.getElementById('classHomeworkPublishSelectTemplate').innerHTML}
                    <small id="quizPublishModeHint" style="display:block;margin-top:6px;color:#64748b;font-size:11px">
                        Nếu bài có câu cần chấm tay, hệ thống sẽ khóa về chế độ chờ giáo viên chấm xong mới công bố.
                    </small>
                </div>
            </div>

            <div class="cd-homework-section">
                <div class="cd-homework-heading"><i class="fa fa-cogs" aria-hidden="true"></i> Cấu hình file upload</div>
                <div style="display:flex;gap:10px">
                    <div class="form-group" style="flex:1">
                        <label for="class-homework-max-file-size">Dung lượng tối đa (MB)</label>
                        <input type="number" id="class-homework-max-file-size" name="max_file_size" class="form-control" value="10" min="1" max="100">
                    </div>
                    <div class="form-group" style="flex:2">
                        <label for="class-homework-file-types">Loại file cho phép</label>
                        <input type="text" id="class-homework-file-types" name="allowed_file_types" class="form-control" value="pdf,doc,docx,txt,jpg,jpeg,png,zip,rar,pptx" placeholder="pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,zip,rar">
                    </div>
                </div>
            </div>

            <div class="cd-homework-field-grid">
                <div class="form-group"><label for="class-homework-assigned-date_visible">Ngày giao</label><div class="cd-homework-date-time">${document.getElementById('classHomeworkAssignedDateTemplate').innerHTML}${document.getElementById('classHomeworkAssignedTimeTemplate').innerHTML}</div><small id="class-homework-assigned-error" class="cd-homework-date-error" aria-live="polite"></small></div>
                <div class="form-group"><label for="class-homework-due-date_visible">Hạn nộp</label><div class="cd-homework-date-time">${document.getElementById('classHomeworkDueDateTemplate').innerHTML}${document.getElementById('classHomeworkDueTimeTemplate').innerHTML}</div><small id="class-homework-due-error" class="cd-homework-date-error" aria-live="polite"></small></div>
            </div>
            <div class="form-group"><label for="class-homework-status">Trạng thái</label>${document.getElementById('classHomeworkStatusSelectTemplate').innerHTML}</div>

            <button type="submit" id="btnSubmitClassHwAjax" class="ce-btn ce-btn-primary cd-homework-submit"><i class="fa fa-plus" aria-hidden="true"></i> Tạo & Thêm bài tập</button>
        </form>`;
    window.CenterFormSelect?.initialize(hwPanel);
    window.CenterFormDate?.initialize(hwPanel);
    window.CenterFormTime?.initialize(hwPanel);
    const subjectSelect = hwPanel.querySelector('#search_mon_hoc');
    (contentLibrary.subjects || []).forEach(function(subject) {
        subjectSelect.add(new Option(subject.ten_monhoc || subject.ten || '', subject.id));
    });
    window.CenterSearchableSelect?.initialize(hwPanel);
    window.CenterSearchableSelect?.sync(subjectSelect);
    subjectSelect.addEventListener('change', function() {
        searchQuestions(document.getElementById('qSearchInput')?.value || '');
    });
    hwPanel.querySelector('#formCreateHw')?.addEventListener('change', function(event) {
        if (event.target.closest('.cd-homework-date-time')) validateClassHomeworkSchedule();
    });
    addClassBtFile();
    syncClassHomeworkModeUI();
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
}

function syncClassHomeworkModeUI() {
    let checked = document.querySelector('#formCreateHw input[name="loai_bai_tap"]:checked');
    let mode = checked ? checked.value : 'file';
    let fileBox = document.getElementById('classModeFile');
    let textBox = document.getElementById('classModeText');
    let quizBox = document.getElementById('classModeQuiz');
    let quizConfig = document.getElementById('quizConfigPanel');
    if (fileBox) fileBox.style.display = mode === 'file' ? 'block' : 'none';
    if (textBox) textBox.style.display = mode === 'file' ? 'block' : 'none';
    if (quizBox) quizBox.style.display = mode === 'quiz' ? 'block' : 'none';
    if (quizConfig) quizConfig.style.display = mode === 'quiz' ? 'block' : 'none';
    if (mode === 'quiz') updateQuizConfigSummary();
    else updatePassScorePreview();
}

function addClassBtItem() {
    let wrap = document.getElementById('classBtItemsContainer');
    if (!wrap) return;
    let idx = Date.now();
    wrap.insertAdjacentHTML('beforeend', `
        <div style="background:#fff;padding:12px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:8px">
                <span style="font-size:12px;font-weight:600;color:#64748b"><i class="fa fa-pencil"></i> Nội dung mới</span>
                <button type="button" class="ce-btn ce-btn-danger-outline ce-btn-sm" onclick="this.closest('div[style*=background]').remove()"><i class="fa fa-trash" aria-hidden="true"></i> Xóa</button>
            </div>
            <textarea name="items[${idx}][noi_dung]" class="form-control" rows="3" placeholder="Nhập nội dung/câu hỏi tự luận..."></textarea>
            <input type="text" name="items[${idx}][ghi_chu]" class="form-control" placeholder="Ghi chú thêm..." style="margin-top:8px">
        </div>
    `);
}

function addClassBtFile() {
    let wrap = document.getElementById('classBtFilesContainer');
    if (!wrap) return;
    let idx = Number(wrap.dataset.nextFileIndex || 0);
    wrap.dataset.nextFileIndex = String(idx + 1);
    let fileControl = document.getElementById('classHomeworkFileTemplate').innerHTML
        .replaceAll('class-homework-file-template', 'class-homework-file-' + idx)
        .replace('files[0][file]', 'files[' + idx + '][file]');
    wrap.insertAdjacentHTML('beforeend', `
        <div class="cd-homework-file-row">
            ${fileControl}
            <input type="text" name="files[${idx}][ghi_chu]" class="form-control" placeholder="Ghi chú">
            <button type="button" class="ce-btn ce-btn-danger-outline ce-btn-sm" onclick="this.closest('.cd-homework-file-row').remove()" aria-label="Xóa file"><i class="fa fa-times" aria-hidden="true"></i></button>
        </div>
    `);
    window.CenterFormFile?.bind(wrap.lastElementChild);
}

window._questionPickerFilter = window._questionPickerFilter || 'all';
window._searchData = window._searchData || [];

function getQuestionRowKey(item) {
    let source = String(item && (item.source || item.question_source) || 'bank').toLowerCase();
    return source + '_' + (item && item.id);
}

function isQuestionGroupItem(item) {
    return String(item && item.source || '').toLowerCase() === 'group';
}

function getQuestionPreviewText(content) {
    let holder = document.createElement('div');
    holder.innerHTML = String(content || '');
    return (holder.textContent || holder.innerText || '').replace(/\s+/g, ' ').trim();
}

function isObjectiveQuestion(type) {
    return ['MULTIPLE_CHOICE', 'TRUE_FALSE', 'FILL_BLANK', 'MATCHING', 'NOI', 'AUDIO_TRAC_NGHIEM', 'VUNG_NONG'].indexOf(String(type || '').toUpperCase()) !== -1;
}

function roundQuizValue(val) {
    return Math.round(val * 100) / 100;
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
    } else {
        if (publishSelect.value === 'after_manual_grade') publishSelect.value = 'manual_publish';
        publishSelect.dataset.locked = '0';
    }
    window.CenterFormSelect?.sync(publishSelect);
    const publishButton = publishSelect.closest('.center-form-select')?.querySelector('.center-form-select__button');
    if (publishButton) publishButton.disabled = hasEssay;
   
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

function toggleQuestionPicker() {
    let picker = document.getElementById('questionPicker');
    if (!picker) return;
    picker.style.display = picker.style.display === 'none' ? 'block' : 'none';
    if (picker.style.display !== 'none') searchQuestions(document.getElementById('qSearchInput')?.value || '');
}

function setQuestionPickerFilter(filter) {
    window._questionPickerFilter = filter || 'all';
    ['all', 'group', 'single'].forEach(function (value) {
        const button = document.getElementById('qFilter_' + value);
        if (button) button.classList.toggle('is-active', value === window._questionPickerFilter);
    });
    searchQuestions(document.getElementById('qSearchInput')?.value || '');
}

function searchQuestions(q) {
    let monHocId = document.getElementById('search_mon_hoc')?.value || '';
    let resultsEl = document.getElementById('qSearchResults');
    let summaryEl = document.getElementById('qSearchSummary');
    if (resultsEl) resultsEl.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Đang tải danh sách câu hỏi...</div>';
    fetch('/admincp/center/ajax-search-homework-questions?q=' + encodeURIComponent(q || '') + '&mon_hoc_id=' + encodeURIComponent(monHocId), {
        headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
    }).then(function(res) {
        return res.json();
    }).then(function(data) {
        window._searchData = Array.isArray(data) ? data : [];
        let filter = window._questionPickerFilter || 'all';
        let rows = window._searchData.map(function(item, idx) { return {item: item, idx: idx}; }).filter(function(row) {
            if (filter === 'group') return isQuestionGroupItem(row.item);
            if (filter === 'single') return !isQuestionGroupItem(row.item);
            return true;
        });
        if (summaryEl) summaryEl.textContent = 'Tìm thấy ' + rows.length + ' câu hỏi phù hợp.';
        if (!rows.length) {
            resultsEl.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Không tìm thấy câu hỏi phù hợp</div>';
            return;
        }
        resultsEl.innerHTML = rows.map(function(row) {
            let qItem = row.item;
            let isGroup = isQuestionGroupItem(qItem);
            return `
                <div style="padding:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;gap:12px">
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;gap:6px;margin-bottom:4px;flex-wrap:wrap">
                            <span style="font-size:10px;font-weight:800;color:#64748b;background:#f1f5f9;padding:1px 5px;border-radius:4px">#${escHtml(qItem.id)}</span>
                            <span style="font-size:9px;font-weight:700;color:#3b82f6;background:#eff6ff;padding:1px 5px;border-radius:4px">${escHtml(qItem.loai || '')}</span>
                            <span style="font-size:9px;font-weight:700;color:${isGroup ? '#7c3aed' : '#0f766e'};background:${isGroup ? '#f3e8ff' : '#ecfeff'};padding:1px 5px;border-radius:4px">${isGroup ? 'Câu hỏi nhóm' : 'Câu hỏi đơn'}</span>
                        </div>
                        <div style="font-size:12.5px;color:#1e293b;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${escHtml(getQuestionPreviewText(qItem.noi_dung || ''))}</div>
                    </div>
                    <button type="button" class="ce-btn ce-btn-primary ce-btn-sm" onclick="addQuestionToBt(window._searchData[${row.idx}])"><i class="fa fa-plus" aria-hidden="true"></i> Chọn</button>
                </div>`;
        }).join('');
    }).catch(function(error) {
        console.error(error);
        if (resultsEl) resultsEl.innerHTML = '<div style="font-size:12px;color:#dc2626;padding:25px;text-align:center">Lỗi tải danh sách câu hỏi.</div>';
    });
}

async function addQuestionToBt(qItem) {
    if (!qItem || document.getElementById('q_row_' + getQuestionRowKey(qItem))) return;
    if (isQuestionGroupItem(qItem) && (!Array.isArray(qItem.children) || !qItem.children.length)) {
        try {
            let response = await fetch('/admincp/center/nhom-cau-hoi/' + qItem.id + '/details', {
                headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
            });
            let data = await response.json();
            qItem = Object.assign({}, qItem, data.question || {}, {children: Array.isArray(data.children) ? data.children : []});
        } catch (error) {
            console.error(error);
        }
    }
    let uid = getQuestionRowKey(qItem);
    let type = qItem.loai || qItem.loai_cau_hoi || '';
    let children = Array.isArray(qItem.children) ? qItem.children : [];
    let objective = isQuestionGroupItem(qItem) ? (children.length || parseInt(qItem.child_count || 1, 10) || 1) : (isObjectiveQuestion(type) ? 1 : 0);
    let essay = isQuestionGroupItem(qItem) ? 0 : (objective ? 0 : 1);
    let hidden = isQuestionGroupItem(qItem)
        ? '<input type="hidden" name="selected_questions[' + uid + '][source]" value="group"><input type="hidden" name="selected_questions[' + uid + '][group_id]" value="' + escAttr(qItem.id) + '">' + children.map(function(child) {
            let refId = child.ref_id || child.group_item_ref || (qItem.id + ':' + (child.item_id || child.id));
            return '<input type="hidden" name="selected_questions[' + uid + '][child_ref_ids][]" value="' + escAttr(refId) + '">';
        }).join('')
        : '<input type="hidden" name="selected_questions[' + uid + '][source]" value="bank"><input type="hidden" name="selected_questions[' + uid + '][question_id]" value="' + escAttr(qItem.id) + '">';

    document.getElementById('btQuestionsContainer').insertAdjacentHTML('beforeend', `
        <div id="q_row_${escAttr(uid)}" class="q-compact-card" data-objective-count="${objective}" data-essay-count="${essay}" style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;margin-bottom:8px">
            ${hidden}
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start">
                <div style="flex:1">
                    <div style="font-size:11px;font-weight:800;color:#475569;margin-bottom:4px">${escHtml(type || 'QUESTION')}</div>
                    <div style="font-size:12.5px;color:#1e293b">${escHtml(getQuestionPreviewText(qItem.noi_dung || ''))}</div>
                </div>
                <button type="button" class="ce-btn ce-btn-danger-outline ce-btn-sm" onclick="this.closest('.q-compact-card').remove();updateQuizConfigSummary()" aria-label="Xóa câu hỏi"><i class="fa fa-trash" aria-hidden="true"></i></button>
            </div>
        </div>
    `);
    updateQuizConfigSummary();
}

function bindQuickHomeworkQuestionForm() {
    let form = document.getElementById('questionForm');
    if (!form || form.dataset.quickHomeworkBound === '1') return;

    form.addEventListener('submit', function(event) {
        if (this.dataset.submitMode !== 'quick-homework') return;
        event.preventDefault();

        if (typeof validateQuestionForm === 'function' && !validateQuestionForm()) return;
        if (typeof syncComplexQuestions === 'function') syncComplexQuestions();

        let fd = new FormData(this);
        let btn = this.querySelector('button[type="submit"]') || document.querySelector('.qb-btn-primary');
        let oldHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
        }

        fetch(this.action, {
            method: 'POST',
            body: fd,
            headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
        }).then(async function(response) {
            let data = await response.json();
            if (!response.ok || data.error) throw new Error(data.message || data.error || 'Không thể lưu câu hỏi.');
            return data;
        }).then(function(data) {
            if (data.status === 'success' && data.question) {
                form.dataset.submitMode = 'default';
                addQuestionToBt(data.question);
                closeModal('m-addModal', true);
                return;
            }
            throw new Error(data.message || 'Không thể lưu câu hỏi.');
        }).catch(function(error) {
            alert('Lỗi: ' + error.message);
        }).finally(function() {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = oldHtml;
            }
        });
    });

    form.dataset.quickHomeworkBound = '1';
}

function openQuickAddQuestion() {
    bindQuickHomeworkQuestionForm();
    if (typeof resetModalData === 'function') resetModalData();

    let title = document.getElementById('modalTitle');
    let form = document.getElementById('questionForm');
    if (!title || !form || typeof openModal !== 'function') {
        alert('Không tìm thấy modal tạo câu hỏi.');
        return;
    }

    title.innerHTML = '<i class="fa fa-plus"></i> Tạo nhanh câu hỏi';
    form.action = '/admincp/center/ngan-hang-cau-hoi/them';
    form.dataset.submitMode = 'quick-homework';
    openModal('m-addModal');
}

function validateClassHomeworkSchedule() {
    const assignedDate = document.getElementById('class-homework-assigned-date')?.value || '';
    const assignedTime = document.getElementById('class-homework-assigned-time')?.value || '';
    const dueDate = document.getElementById('class-homework-due-date')?.value || '';
    const dueTime = document.getElementById('class-homework-due-time')?.value || '';
    const assignedError = !assignedDate || !assignedTime ? 'Vui lòng chọn đầy đủ ngày và giờ giao bài.' : '';
    const dueError = dueDate && !dueTime
        ? 'Vui lòng chọn giờ hạn nộp.'
        : dueDate && assignedDate && assignedTime && `${dueDate}T${dueTime}` < `${assignedDate}T${assignedTime}`
            ? 'Hạn nộp không được trước thời điểm giao bài.'
            : '';

    [['assigned', assignedError], ['due', dueError]].forEach(function([field, message]) {
        document.getElementById(`class-homework-${field}-error`).textContent = message;
        ['date_visible', 'time'].forEach(function(part) {
            const input = document.getElementById(`class-homework-${field}-${part}`);
            if (!input) return;
            input.classList.toggle('is-invalid', Boolean(message));
            input.setAttribute('aria-invalid', String(Boolean(message)));
        });
    });

    return !assignedError && !dueError;
}

function submitClassAjaxHw(event) {
    event.preventDefault();
    let form = document.getElementById('formCreateHw');
    let checked = document.querySelector('#formCreateHw input[name="loai_bai_tap"]:checked');
    let mode = checked ? checked.value : 'file';

    const summary = updateQuizConfigSummary();
    const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
    const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
    const autoScore = parseFloat(document.getElementById('quiz_auto_score_max')?.value || 0);
    const essayScore = parseFloat(document.getElementById('quiz_essay_score_max')?.value || 0);

    if (mode === 'file') {
        let hasFile = Array.from(form.querySelectorAll('input[type="file"]')).some(function(input) {
            return input.files && input.files.length > 0;
        });
        let hasItem = Array.from(form.querySelectorAll('#classBtItemsContainer textarea')).some(function(input) {
            return input.value.trim() !== '';
        });
        if (!hasFile && !hasItem) return showClassCurriculumToast('Vui lòng thêm ít nhất một nội dung hoặc file đính kèm.', 'error');
        if (summary.total > 0) return showClassCurriculumToast('Bài tập dạng file không được tạo câu hỏi trắc nghiệm trên hệ thống.', 'error');
    }

    if (mode === 'quiz') {
        if (summary.total === 0) return showClassCurriculumToast('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi.', 'error');
        if (summary.objective > 0 && summary.essay > 0) {
            if (!(autoScore > 0) || !(essayScore > 0)) {
                return showClassCurriculumToast('Bài trắc nghiệm hỗn hợp phải có điểm cho cả phần tự động và phần chấm tay.', 'error');
            }
            if (Math.abs(roundQuizValue(autoScore + essayScore) - roundQuizValue(totalScore)) > 0.01) {
                return showClassCurriculumToast('Tổng điểm phần tự động và phần chấm tay phải bằng tổng số điểm toàn bài.', 'error');
            }
        }
    }

    if (!(totalScore > 0)) {
        return showClassCurriculumToast('Vui lòng cấu hình tổng số điểm của bài tập lớn hơn 0.', 'error');
    }
    if (passPercent < 0 || passPercent > 100) {
        return showClassCurriculumToast('Phần trăm đạt phải nằm trong khoảng từ 0 đến 100.', 'error');
    }

    let fd = new FormData(form);
    fd.delete('search_mon_hoc');
    const assignedDate = document.getElementById('class-homework-assigned-date').value;
    const assignedTime = document.getElementById('class-homework-assigned-time').value;
    const dueDate = document.getElementById('class-homework-due-date').value;
    const dueTime = document.getElementById('class-homework-due-time').value;
    if (!validateClassHomeworkSchedule()) return;
    fd.delete('assigned_date');
    fd.delete('due_date');
    fd.set('ngay_giao', `${assignedDate}T${assignedTime}`);
    fd.set('han_nop', dueDate ? `${dueDate}T${dueTime}` : '');
    
    const autoScoreInput = document.getElementById('quiz_auto_score_max');
    const essayScoreInput = document.getElementById('quiz_essay_score_max');
    if (autoScoreInput && autoScoreInput.disabled) fd.append('auto_score_max', autoScoreInput.value);
    if (essayScoreInput && essayScoreInput.disabled) fd.append('essay_score_max', essayScoreInput.value);

    let subjectIdx = parseInt(document.getElementById('cm_subjIdx').value);
    let li = parseInt(document.getElementById('cm_lessonIdx').value);
    let subject = classCurriculumSubjects[subjectIdx] || {};
    let session = subject.sessions && subject.sessions[li];

    if (!session) {
        showClassCurriculumToast('Không tìm thấy buổi học để gắn bài tập. Vui lòng tải lại trang.', 'error');
        return;
    }

    if (subject.subject_id) fd.append('monhoc_id', subject.subject_id);
    if (subject.program_id) fd.append('program_id', subject.program_id);

    let btn = document.getElementById('btnSubmitClassHwAjax');
    let oldHtml = btn ? btn.innerHTML : '';
    let createdHomeworkId = null;
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    }

    fetch('/admincp/center/bai-tap/them-ajax', {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'},
        body: fd
    }).then(async function(response) {
        const data = await response.json().catch(function() { return {}; });

        if (!response.ok || data.error) throw new Error(data.error || data.message || 'Không thể tạo BTVN.');

        return data;
    }).then(function(data) {
        if (!data.success || !data.id) throw new Error('Không nhận được ID BTVN từ server.');

        createdHomeworkId = data.id;
        let name = data.ten || fd.get('ten') || 'BTVN';
        if (!contentLibrary.hw) contentLibrary.hw = [];
        contentLibrary.hw.push({id: data.id, ten: name});

        if (!classCurriculumSubjects[subjectIdx] || classCurriculumSubjects[subjectIdx].sessions[li] !== session) {
            showClassCurriculumToast('Đã tạo BTVN trong kho. Buổi học đã thay đổi; hãy chọn bài từ kho để gắn lại.', 'error');
            return;
        }

        if (!Array.isArray(session.comps)) session.comps = [];
        session.comps.push({type: 'hw', name: name, sourceId: String(data.id)});
        curriculumEditorInstance.render();
        curriculumEditorInstance.closeContentModal();
        showClassCurriculumToast('Đã thêm BTVN vào buổi học. Bấm Lưu để lưu chương trình học.', 'success');
    }).catch(function(error) {
        const message = createdHomeworkId
            ? 'BTVN đã được tạo trong kho nhưng chưa hiển thị ở buổi học. Hãy tải lại và chọn từ kho để gắn bài.'
            : (error.message || 'Không thể tạo BTVN.');
        showClassCurriculumToast(message, 'error');
    }).finally(function() {
        if (!btn) return;
        btn.disabled = false;
        btn.innerHTML = oldHtml;
    });
}

function setActiveSubjectEditor(subjectIdx) {
    currentEditingSubjectIdx = subjectIdx;
    editSessions = classCurriculumSubjects[subjectIdx].sessions || [];
}

function getActiveSubject() {
    return classCurriculumSubjects[currentEditingSubjectIdx] || {};
}

function editContent(item, subjectIdx, li, ii, container) {
    setActiveSubjectEditor(subjectIdx);

    if (!item || !container) return;

    document.querySelectorAll('[id^="inline-edit-"]').forEach(function(el) {
        if (el !== container) {
            el.style.display = 'none';
            el.innerHTML = '';
            const key = el.id.slice('inline-edit-'.length).replaceAll('-', ':');
            const viewButton = document.querySelector('[data-curr-view-flashcard="' + key + '"], [data-curr-view-dialogue="' + key + '"], [data-curr-view-vocabulary="' + key + '"]');
            if (viewButton) viewButton.style.display = '';
        }
    });

    let type = String(item.type || 'doc').toLowerCase();
    if (type === 'flashcard') {
        container.innerHTML = renderInlineFlashcardEditor(subjectIdx, li, ii, item);
        if (!item.class_copy) renderClassFlashcardSourcePreview(subjectIdx, li, ii);
    } else if (type === 'dialogue') {
        container.innerHTML = renderInlineDialogueEditor(subjectIdx, li, ii, item);
        renderClassDialogueSourcePreview(subjectIdx, li, ii);
    } else if (type === 'vocabulary') {
        container.innerHTML = renderInlineVocabularyEditor(subjectIdx, li, ii, item);
        renderClassVocabularySourcePreview(subjectIdx, li, ii);
        if (item.class_vocabulary_copy) CenterVocabularyEditor.bind(container);
    } else if (type === 'center_exam' || type === 'exam') {
        if (!item.sourceId) return alert('Khong tim thay ID bai thi.');
        container.innerHTML = renderInlineExamEditor(subjectIdx, li, ii, item);
    } else if (type === 'hw' || type === 'homework') {
        if (!item.sourceId) return alert('Khong tim thay ID BTVN.');
        container.innerHTML = renderInlineHomeworkEditor(subjectIdx, li, ii, item);
    } else if (type === 'live' || type === 'live_class') {
        container.innerHTML = renderInlineLiveClassEditor(subjectIdx, li, ii, item);
        if (window.CenterFormDate && typeof window.CenterFormDate.init === 'function') {
            window.CenterFormDate.init(container);
        }
    } else {
        container.innerHTML = renderInlineGenericEditor(subjectIdx, li, ii, item);

        const librarySelect = container.querySelector('#inline-gen-lib-select-' + subjectIdx + '-' + li + '-' + ii);

        if (librarySelect && window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
            window.CenterFormSelect.sync(librarySelect);

            const libraryPicker = librarySelect.closest('[data-center-form-select]');

            if (libraryPicker) {
                libraryPicker.style.flex = '1 1 0';
                libraryPicker.style.minWidth = '0';
            }
        }
    }
}

function renderInlineDialogueEditor(subjectIdx, li, ii, item) {
    if (item.class_dialogue_copy && item.dialogue_payload) {
        return renderClassDialogueCopyEditor(subjectIdx, li, ii, item);
    }
    const options = (contentLibrary.dialogue || []).map(function(dialogue) {
        return '<option value="' + escHtml(String(dialogue.id)) + '"' + (String(dialogue.id) === String(item.sourceId) ? ' selected' : '') + '>' + escHtml(dialogue.ten || 'Mẫu hội thoại') + '</option>';
    }).join('');
    return '<div class="inline-editor-card cd-flashcard-library-editor">' +
        '<div class="cd-flashcard-library-head"><i class="fa fa-comments-o" aria-hidden="true"></i><div><h5>Mẫu hội thoại trong bài học</h5><p>Chọn và xem hội thoại từ Kho học liệu</p></div></div>' +
        '<label class="cd-flashcard-library-label" for="inline-dialogue-select-' + subjectIdx + '-' + li + '-' + ii + '">Mẫu hội thoại từ kho</label>' +
        '<select id="inline-dialogue-select-' + subjectIdx + '-' + li + '-' + ii + '" class="form-control cd-flashcard-library-select" onchange="renderClassDialogueSourcePreview(' + subjectIdx + ',' + li + ',' + ii + ')"><option value="">-- Chọn mẫu hội thoại --</option>' + options + '</select>' +
        '<div id="inline-dialogue-source-preview-' + subjectIdx + '-' + li + '-' + ii + '" class="cd-flashcard-source-preview"></div>' +
        '<div class="cd-flashcard-library-note"><i class="fa fa-info-circle" aria-hidden="true"></i><span>Mẫu đang dùng trực tiếp từ kho hoặc chương trình. Muốn sửa chỉ cho lớp này, hãy tạo bản riêng; mẫu gốc và các lớp khác vẫn giữ nguyên.</span></div>' +
        '<div class="cd-flashcard-library-actions">' + renderClassFlashcardActionButton('create-copy', 'startClassDialogueCopy(' + subjectIdx + ',' + li + ',' + ii + ')') +
        '<div class="cd-flashcard-library-actions-end">' + renderClassFlashcardActionButton('cancel', 'closeInlineEditor(' + subjectIdx + ',' + li + ',' + ii + ')') +
        renderClassFlashcardActionButton('update-selection', 'saveInlineDialogue(' + subjectIdx + ',' + li + ',' + ii + ')') + '</div></div></div>';
}

function getClassDialogueContent(payload) {
    if (typeof payload === 'string') {
        try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
    }
    if (typeof payload?.content === 'string') return payload.content;
    return Array.isArray(payload?.turns) ? payload.turns.map(turn => (turn.speaker || '') + '：' + (turn.text || '')).join('\n') : '';
}

function renderClassDialogueCopyEditor(subjectIdx, li, ii, item) {
    return '<div class="inline-editor-card cd-flashcard-library-editor">' +
        '<div class="cd-flashcard-library-head"><i class="fa fa-comments-o" aria-hidden="true"></i><div><h5>Bản hội thoại riêng của lớp</h5><p>Sửa nguyên đoạn trong một ô</p></div></div>' +
        '<p class="cd-flashcard-library-note">Nội dung này chỉ áp dụng cho lớp này. Mẫu trong kho, chương trình và các lớp khác vẫn giữ nguyên.</p>' +
        '<textarea class="form-control cd-dialogue-copy-text" maxlength="65535" placeholder="Dán hoặc sửa nguyên đoạn hội thoại">' + escHtml(getClassDialogueContent(item.dialogue_payload)) + '</textarea>' +
        '<div class="cd-flashcard-library-actions">' + renderClassFlashcardActionButton('use-library', 'useLibraryClassDialogue(' + subjectIdx + ',' + li + ',' + ii + ')', item.program_dialogue_copy ? 'Dùng lại bản từ chương trình' : null) +
        '<div class="cd-flashcard-library-actions-end">' + renderClassFlashcardActionButton('cancel', 'closeInlineEditor(' + subjectIdx + ',' + li + ',' + ii + ')') +
        renderClassFlashcardActionButton('save-copy', 'saveClassDialogueCopy(' + subjectIdx + ',' + li + ',' + ii + ',this)') + '</div></div></div>';
}

function startClassDialogueCopy(subjectIdx, li, ii) {
    const select = document.getElementById('inline-dialogue-select-' + subjectIdx + '-' + li + '-' + ii);
    const source = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select?.value);
    if (!source) return alert('Vui lòng chọn mẫu hội thoại từ kho trước khi tạo bản riêng.');
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const programPayload = item.program_dialogue_copy && String(item.sourceId) === String(source.id)
        ? (item.program_dialogue_payload || item.dialogue_payload)
        : null;
    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    container.dataset.dialogueSourceId = String(source.id);
    container.innerHTML = renderClassDialogueCopyEditor(subjectIdx, li, ii, {dialogue_payload: programPayload || source.payload, program_dialogue_copy: !!programPayload});
}

function saveClassDialogueCopy(subjectIdx, li, ii, button) {
    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    const text = container.querySelector('.cd-dialogue-copy-text')?.value.trim() || '';
    if (!text || text.length > 65535) return alert('Nhập đoạn hội thoại, tối đa 65.535 ký tự.');
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const sourceId = container.dataset.dialogueSourceId || item.sourceId;
    const source = (contentLibrary.dialogue || []).find(entry => String(entry.id) === String(sourceId));
    if (!source) return alert('Mẫu hội thoại gốc không còn trong kho. Vui lòng tải lại trang.');
    const before = Object.assign({}, item);
    const keepProgramCopy = item.program_dialogue_copy && String(item.sourceId) === String(source.id);
    item.type = 'dialogue';
    item.sourceId = String(source.id);
    item.name = source.ten || 'Mẫu hội thoại';
    item.url = source.file_path || '';
    item.cloudUrl = item.url;
    item.class_dialogue_copy = true;
    item.program_dialogue_copy = !!keepProgramCopy;
    item.program_dialogue_payload = keepProgramCopy ? (item.program_dialogue_payload || item.dialogue_payload) : null;
    item.dialogue_payload = JSON.stringify({content: text});
    button.disabled = true;
    saveClassCurriculum({silent: true}).then(function() {
        showClassCurriculumToast('Đã lưu bản hội thoại riêng cho lớp này.', 'success');
    }).catch(function() {
        Object.assign(item, before);
        button.disabled = false;
    });
}

function useLibraryClassDialogue(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const before = Object.assign({}, item);
    item.class_dialogue_copy = false;
    const fallbackLabel = item.program_dialogue_copy ? 'bản hội thoại của chương trình' : 'mẫu hội thoại gốc';
    if (item.program_dialogue_copy) {
        item.dialogue_payload = item.program_dialogue_payload;
    } else {
        delete item.dialogue_payload;
    }
    saveClassCurriculum({silent: true}).then(function() {
        showClassCurriculumToast('Đã dùng lại ' + fallbackLabel + '.', 'success');
    }).catch(function() { Object.assign(item, before); });
}

function renderClassDialogueSourcePreview(subjectIdx, li, ii) {
    const select = document.getElementById('inline-dialogue-select-' + subjectIdx + '-' + li + '-' + ii);
    const preview = document.getElementById('inline-dialogue-source-preview-' + subjectIdx + '-' + li + '-' + ii);
    if (!select || !preview) return;
    const dialogue = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select.value);
    preview.replaceChildren();
    if (dialogue) {
        setActiveSubjectEditor(subjectIdx);
        const item = editSessions[li]?.comps?.[ii];
        const programPayload = item?.program_dialogue_copy && String(item.sourceId) === select.value
            ? (item.program_dialogue_payload || item.dialogue_payload)
            : null;
        window.CenterDialogueViewer.render(preview, programPayload || dialogue.payload || '', dialogue.file_path || '', dialogue.ten || 'Mẫu hội thoại');
    }
}

function saveInlineDialogue(subjectIdx, li, ii) {
    const select = document.getElementById('inline-dialogue-select-' + subjectIdx + '-' + li + '-' + ii);
    const dialogue = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select?.value);
    if (!dialogue) return alert('Vui lòng chọn một mẫu hội thoại từ kho.');
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const keepProgramCopy = item.program_dialogue_copy && String(item.sourceId) === String(dialogue.id);
    item.type = 'dialogue';
    item.sourceId = String(dialogue.id);
    item.name = dialogue.ten || 'Mẫu hội thoại';
    item.url = dialogue.file_path || '';
    item.cloudUrl = item.url;
    item.class_dialogue_copy = false;
    if (keepProgramCopy) {
        item.dialogue_payload = item.program_dialogue_payload || item.dialogue_payload;
    } else {
        item.program_dialogue_copy = false;
        delete item.dialogue_payload;
        delete item.program_dialogue_payload;
    }
    curriculumEditorInstance.render();
    showClassCurriculumToast('Đã chọn mẫu hội thoại. Bấm Lưu để lưu chương trình học.', 'success');
}

function renderInlineFlashcardEditor(subjectIdx, li, ii, item) {
    if (item.class_copy && item.flashcards_payload) {
        return renderClassFlashcardCardEditor(subjectIdx, li, ii, getClassFlashcardCards(item.flashcards_payload));
    }

    const options = (contentLibrary.flashcard || []).map(function(card) {
        const selected = String(card.id) === String(item.sourceId) || (!item.sourceId && card.ten === item.name) ? ' selected' : '';
        return '<option value="' + escHtml(card.id) + '"' + selected + '>' + escHtml(card.ten || 'Flashcard') + '</option>';
    }).join('');
    const sourceNote = item.program_flashcard_copy
        ? 'Đang dùng bản Flashcard riêng của chương trình. Muốn sửa chỉ cho lớp này, hãy tạo bản riêng của lớp; chương trình và Kho học liệu sẽ giữ nguyên.'
        : 'Bộ thẻ hiện dùng trực tiếp từ kho. Muốn sửa chỉ cho lớp này, hãy tạo bản riêng; bộ thẻ gốc và các lớp khác sẽ giữ nguyên. Sau khi đổi bộ thẻ, hãy lưu chương trình học.';

    return '<div class="inline-editor-card cd-flashcard-library-editor">' +
        '<div class="cd-flashcard-library-head"><i class="fa fa-clone" aria-hidden="true"></i><div><h5>Flashcard trong bài học</h5><p>Chọn và xem bộ thẻ trước khi đưa vào lớp</p></div></div>' +
        '<label class="cd-flashcard-library-label" for="inline-flashcard-select-' + subjectIdx + '-' + li + '-' + ii + '">Bộ thẻ từ kho</label>' +
        '<select id="inline-flashcard-select-' + subjectIdx + '-' + li + '-' + ii + '" class="form-control cd-flashcard-library-select" onchange="renderClassFlashcardSourcePreview(' + subjectIdx + ',' + li + ',' + ii + ')"><option value="">-- Chọn Flashcard --</option>' + options + '</select>' +
        '<div id="inline-flashcard-source-preview-' + subjectIdx + '-' + li + '-' + ii + '" class="cd-flashcard-source-preview"></div>' +
        '<div class="cd-flashcard-library-note"><i class="fa fa-info-circle" aria-hidden="true"></i><span data-flashcard-source-note>' + sourceNote + '</span></div>' +
        '<div class="cd-flashcard-library-actions">' + renderClassFlashcardActionButton('create-copy', 'startClassFlashcardCopy(' + subjectIdx + ',' + li + ',' + ii + ')') +
        '<div class="cd-flashcard-library-actions-end">' + renderClassFlashcardActionButton('cancel', 'closeInlineEditor(' + subjectIdx + ',' + li + ',' + ii + ')') +
        renderClassFlashcardActionButton('update-selection', 'saveInlineFlashcard(' + subjectIdx + ',' + li + ',' + ii + ')') + '</div></div></div>';
}

function getClassFlashcardCards(payload) {
    if (typeof payload === 'string') {
        try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
    }
    return Array.isArray(payload?.cards) ? payload.cards.filter(function(card) {
        return card && String(card.front || '').trim() && String(card.back || '').trim();
    }) : [];
}

function renderClassFlashcardSourcePreview(subjectIdx, li, ii) {
    const select = document.getElementById('inline-flashcard-select-' + subjectIdx + '-' + li + '-' + ii);
    const preview = document.getElementById('inline-flashcard-source-preview-' + subjectIdx + '-' + li + '-' + ii);
    if (!select || !preview) return;

    const material = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === select.value; });
    const item = editSessions[li]?.comps?.[ii];
    const programCopy = item?.program_flashcard_copy && String(item.sourceId) === select.value;
    const sourceNote = preview.parentElement.querySelector('[data-flashcard-source-note]');
    if (sourceNote) {
        sourceNote.textContent = programCopy
            ? 'Đang dùng bản Flashcard riêng của chương trình. Muốn sửa chỉ cho lớp này, hãy tạo bản riêng của lớp; chương trình và Kho học liệu sẽ giữ nguyên.'
            : 'Bộ thẻ hiện dùng trực tiếp từ kho. Muốn sửa chỉ cho lớp này, hãy tạo bản riêng; bộ thẻ gốc và các lớp khác sẽ giữ nguyên. Sau khi đổi bộ thẻ, hãy lưu chương trình học.';
    }
    const cards = getClassFlashcardCards(programCopy ? item.flashcards_payload : material?.payload);
    if (!cards.length) {
        preview.textContent = material ? 'Bộ thẻ này chưa có nội dung.' : '';
        return;
    }

    preview.innerHTML = '<div class="cd-flashcard-preview-stage"><div class="cd-flashcard-preview-head"><strong>Xem trước bộ thẻ</strong><span class="cd-flashcard-preview-progress" data-card-progress></span></div>' +
        '<button type="button" data-card-flip class="cd-flashcard-preview-card" aria-label="Lật thẻ"><span data-card-side class="cd-flashcard-preview-side"></span><span data-card-text class="cd-flashcard-preview-text"></span><span class="cd-flashcard-preview-hint"><i class="fa fa-refresh" aria-hidden="true"></i> Bấm để lật thẻ</span></button>' +
        '<div class="cd-flashcard-preview-nav">' + renderClassFlashcardActionButton('previous') + renderClassFlashcardActionButton('next') + '</div></div>';
    let index = 0;
    let flipped = false;
    const previous = preview.querySelector('[data-card-prev]');
    const next = preview.querySelector('[data-card-next]');
    const render = function() {
        preview.querySelector('[data-card-progress]').textContent = 'Thẻ ' + (index + 1) + ' / ' + cards.length;
        preview.querySelector('[data-card-side]').textContent = flipped ? 'MẶT SAU' : 'MẶT TRƯỚC';
        preview.querySelector('[data-card-text]').textContent = flipped ? cards[index].back : cards[index].front;
        preview.querySelector('[data-card-flip]').classList.toggle('is-flipped', flipped);
        previous.disabled = index === 0;
        next.disabled = index === cards.length - 1;
    };
    preview.querySelector('[data-card-flip]').addEventListener('click', function() { flipped = !flipped; render(); });
    previous.addEventListener('click', function() { index--; flipped = false; render(); });
    next.addEventListener('click', function() { index++; flipped = false; render(); });
    render();
}

function startClassFlashcardCopy(subjectIdx, li, ii) {
    const select = document.getElementById('inline-flashcard-select-' + subjectIdx + '-' + li + '-' + ii);
    const material = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === select?.value; });
    const item = editSessions[li]?.comps?.[ii];
    const programCopy = item?.program_flashcard_copy && String(item.sourceId) === select?.value;
    const cards = getClassFlashcardCards(programCopy ? item.flashcards_payload : material?.payload);
    if (!material || !cards.length) return alert('Vui lòng chọn một bộ Flashcard có nội dung từ kho.');

    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    container.dataset.flashcardSourceId = String(material.id);
    container.innerHTML = renderClassFlashcardCardEditor(subjectIdx, li, ii, cards);
}

function renderClassFlashcardActionButton(action, handler, label) {
    const button = document.getElementById('classFlashcardActionButtonsTemplate').content.querySelector('[data-flashcard-action="' + action + '"]').cloneNode(true);
    if (handler) button.setAttribute('onclick', handler);
    if (label) button.textContent = label;
    return button.outerHTML;
}

function renderClassFlashcardRow(card, index) {
    return '<div data-class-flashcard-row class="cd-flashcard-row">' +
        '<div class="cd-flashcard-row-head"><div class="cd-flashcard-row-title"><i class="fa fa-clone" aria-hidden="true"></i><strong>Thẻ ' + (index + 1) + '</strong></div>' + renderClassFlashcardActionButton('remove', 'removeClassFlashcardCard(this)') + '</div>' +
        '<div class="cd-flashcard-row-fields"><label class="cd-flashcard-row-field"><span>Mặt trước *</span><textarea data-card-front class="form-control" maxlength="2000" rows="3" placeholder="Nhập nội dung mặt trước">' + escHtml(card.front || '') + '</textarea></label>' +
        '<label class="cd-flashcard-row-field"><span>Mặt sau *</span><textarea data-card-back class="form-control" maxlength="2000" rows="3" placeholder="Nhập nội dung mặt sau">' + escHtml(card.back || '') + '</textarea></label></div></div>';
}

function renderClassFlashcardCardEditor(subjectIdx, li, ii, cards) {
    const rows = cards.map(renderClassFlashcardRow).join('');

    return '<div style="padding:18px;border:1px solid #dbe4ef;border-radius:12px;background:#fff">' +
        '<h5 style="margin:0 0 8px;color:#0f172a"><i class="fa fa-clone" style="color:#16a34a;margin-right:8px"></i>Bản riêng của lớp</h5>' +
        '<p style="font-size:12px;color:#475569;line-height:1.6;margin:0 0 14px">Các thay đổi dưới đây chỉ áp dụng cho lớp này. Bộ thẻ trong kho và các lớp khác vẫn giữ nguyên.</p>' +
        '<div data-class-flashcard-list>' + rows + '</div>' +
        renderClassFlashcardActionButton('add', 'addClassFlashcardCard(this)') +
        '<div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px">' + renderClassFlashcardActionButton('use-library', 'useLibraryFlashcard(' + subjectIdx + ',' + li + ',' + ii + ')') +
        '<span style="display:flex;gap:10px">' + renderClassFlashcardActionButton('cancel', 'closeInlineEditor(' + subjectIdx + ',' + li + ',' + ii + ')') +
        renderClassFlashcardActionButton('save-copy', 'saveClassFlashcardCopy(' + subjectIdx + ',' + li + ',' + ii + ',this)') + '</span></div></div>';
}

function updateClassFlashcardNumbers(list) {
    list.querySelectorAll('[data-class-flashcard-row]').forEach(function(row, index) {
        row.querySelector('strong').textContent = 'Thẻ ' + (index + 1);
    });
}

function addClassFlashcardCard(button) {
    const list = button.parentElement.querySelector('[data-class-flashcard-list]');
    if (list.querySelectorAll('[data-class-flashcard-row]').length >= 200) return alert('Tối đa 200 thẻ.');
    const wrapper = document.createElement('div');
    wrapper.innerHTML = renderClassFlashcardRow({front: '', back: ''}, 0);
    list.appendChild(wrapper.querySelector('[data-class-flashcard-row]'));
    updateClassFlashcardNumbers(list);
}

function removeClassFlashcardCard(button) {
    const list = button.closest('[data-class-flashcard-list]');
    if (list.querySelectorAll('[data-class-flashcard-row]').length <= 1) return alert('Cần ít nhất một thẻ.');
    button.closest('[data-class-flashcard-row]').remove();
    updateClassFlashcardNumbers(list);
}

function saveClassFlashcardCopy(subjectIdx, li, ii, button) {
    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    const rows = Array.from(container.querySelectorAll('[data-class-flashcard-row]'));
    const cards = rows.map(function(row) {
        return {front: row.querySelector('[data-card-front]').value.trim(), back: row.querySelector('[data-card-back]').value.trim()};
    });
    if (!cards.length || cards.length > 200 || cards.some(function(card) {
        return !card.front || !card.back || card.front.length > 2000 || card.back.length > 2000;
    })) return alert('Mỗi thẻ cần đủ hai mặt, tối đa 2000 ký tự mỗi mặt và 200 thẻ.');

    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const before = Object.assign({}, item);
    const sourceId = container.dataset.flashcardSourceId || item.sourceId;
    const source = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === String(sourceId); });
    if (!source && !item.class_copy) return alert('Không tìm thấy bộ thẻ gốc trong kho. Vui lòng tải lại trang.');

    item.type = 'flashcard';
    item.sourceId = String(source?.id || sourceId);
    item.name = source?.ten || item.name || 'Flashcard';
    item.cloudUrl = source?.file_path || '';
    item.url = item.cloudUrl;
    item.class_copy = true;
    item.program_flashcard_copy = false;
    item.snapshot_source_id = String(source?.id || sourceId);
    item.flashcards_payload = JSON.stringify({cards: cards});
    button.disabled = true;
    saveClassCurriculum({silent: true}).then(function() {
        showClassCurriculumToast('Đã lưu bản Flashcard riêng cho lớp này.', 'success');
    }).catch(function() {
        Object.assign(item, before);
        button.disabled = false;
    });
}

function useLibraryFlashcard(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    if (!item.class_copy) {
        const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
        if (container) {
            delete container.dataset.flashcardSourceId;
            container.innerHTML = renderInlineFlashcardEditor(subjectIdx, li, ii, item);
            renderClassFlashcardSourcePreview(subjectIdx, li, ii);
        }
        return;
    }
    if (!(contentLibrary.flashcard || []).some(function(card) { return String(card.id) === String(item.sourceId); })) {
        return alert('Bộ thẻ gốc không còn trong kho. Bản riêng của lớp vẫn sử dụng được.');
    }
    const before = Object.assign({}, item);
    item.class_copy = false;
    item.program_flashcard_copy = false;
    delete item.flashcards_payload;
    delete item.snapshot_source_id;
    saveClassCurriculum({silent: true}).then(function() {
        showClassCurriculumToast('Lớp này đã dùng lại bộ Flashcard từ kho.', 'success');
    }).catch(function() { Object.assign(item, before); });
}

function saveInlineFlashcard(subjectIdx, li, ii) {
    const select = document.getElementById('inline-flashcard-select-' + subjectIdx + '-' + li + '-' + ii);
    const card = (contentLibrary.flashcard || []).find(function(entry) { return String(entry.id) === select?.value; });
    if (!card) return alert('Vui lòng chọn một bộ thẻ từ kho.');

    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const keepProgramCopy = item.program_flashcard_copy && String(item.sourceId) === String(card.id);
    item.type = 'flashcard';
    item.sourceId = String(card.id);
    item.name = card.ten || 'Flashcard';
    item.url = card.file_path || '';
    item.cloudUrl = item.url;
    item.class_copy = false;
    if (!keepProgramCopy) {
        item.program_flashcard_copy = false;
        delete item.flashcards_payload;
    }
    delete item.snapshot_source_id;
    curriculumEditorInstance.render();
    showClassCurriculumToast('Đã chọn Flashcard. Bấm Lưu để lưu chương trình học.', 'success');
}

function showInlineFlashcardChoice(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li]?.comps?.[ii];
    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    if (item && container) {
        container.innerHTML = renderInlineFlashcardEditor(subjectIdx, li, ii, item);
        renderClassFlashcardSourcePreview(subjectIdx, li, ii);
    }
}

function renderInlineVocabularyEditor(subjectIdx, li, ii, item) {
    if (item.class_vocabulary_copy && item.vocabulary_payload) {
        return renderClassVocabularyCopyEditor(subjectIdx, li, ii, item);
    }
    const options = (contentLibrary.vocabulary || []).map(function(material) {
        const selected = String(material.id) === String(item.sourceId) ? ' selected' : '';
        return '<option value="' + escAttr(material.id) + '"' + selected + '>' + escHtml(material.ten || 'Từ vựng') + '</option>';
    }).join('');
    return '<div class="inline-editor-card cd-flashcard-library-editor">' +
        '<div class="cd-flashcard-library-head"><i class="fa fa-book" aria-hidden="true"></i><div><h5>Từ vựng trong buổi học</h5><p>Chọn và xem danh sách từ kho học liệu</p></div></div>' +
        '<select id="inline-vocabulary-select-' + subjectIdx + '-' + li + '-' + ii + '" class="form-control cd-flashcard-library-select" onchange="renderClassVocabularySourcePreview(' + subjectIdx + ',' + li + ',' + ii + ')"><option value="">-- Chọn từ vựng --</option>' + options + '</select>' +
        '<div id="inline-vocabulary-source-preview-' + subjectIdx + '-' + li + '-' + ii + '" class="cd-flashcard-source-preview"></div>' +
        '<div class="cd-flashcard-library-note"><i class="fa fa-info-circle"></i><span>Bản riêng chỉ áp dụng cho lớp này. Danh sách gốc và các lớp khác giữ nguyên.</span></div>' +
        '<div class="cd-flashcard-library-actions">' + renderClassFlashcardActionButton('create-copy', 'startClassVocabularyCopy(' + subjectIdx + ',' + li + ',' + ii + ')') +
        '<div class="cd-flashcard-library-actions-end">' + renderClassFlashcardActionButton('cancel', 'closeInlineEditor(' + subjectIdx + ',' + li + ',' + ii + ')') +
        renderClassFlashcardActionButton('update-selection', 'saveInlineVocabulary(' + subjectIdx + ',' + li + ',' + ii + ')') + '</div></div></div>';
}

function renderClassVocabularySourcePreview(subjectIdx, li, ii) {
    const select = document.getElementById('inline-vocabulary-select-' + subjectIdx + '-' + li + '-' + ii);
    const preview = document.getElementById('inline-vocabulary-source-preview-' + subjectIdx + '-' + li + '-' + ii);
    if (!select || !preview) return;
    const source = (contentLibrary.vocabulary || []).find(entry => String(entry.id) === select.value);
    preview.replaceChildren();
    if (!source) return;
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li]?.comps?.[ii];
    const programPayload = item?.program_vocabulary_copy && String(item.sourceId) === select.value
        ? (item.program_vocabulary_payload || item.vocabulary_payload)
        : null;
    if (programPayload) {
        const programLabel = document.createElement('strong');
        programLabel.textContent = 'Bản đang dùng từ chương trình';
        preview.appendChild(programLabel);
        const programPreview = document.createElement('div');
        preview.appendChild(programPreview);
        CenterVocabularyEditor.preview(programPreview, programPayload, source.file_path, '/admincp/center/tai-lieu/' + encodeURIComponent(source.id) + '/preview-pdf');
        const sourceLabel = document.createElement('strong');
        sourceLabel.textContent = 'Tài liệu gốc trong kho';
        preview.appendChild(sourceLabel);
        const sourcePreview = document.createElement('div');
        preview.appendChild(sourcePreview);
        CenterVocabularyEditor.preview(sourcePreview, source.payload, source.file_path, '/admincp/center/tai-lieu/' + encodeURIComponent(source.id) + '/preview-pdf');
        return;
    }
    CenterVocabularyEditor.preview(preview, source.payload, source.file_path, '/admincp/center/tai-lieu/' + encodeURIComponent(source.id) + '/preview-pdf');
}

function renderClassVocabularyCopyEditor(subjectIdx, li, ii, item) {
    const content = CenterVocabularyEditor.content(item.vocabulary_payload);
    return '<div class="inline-editor-card cd-flashcard-library-editor">' +
        '<div class="cd-flashcard-library-head"><i class="fa fa-book"></i><div><h5>Bản từ vựng riêng của lớp</h5><p>' + (content ? 'Sửa nội dung từ vựng' : 'Sửa danh sách trong bảng') + '</p></div></div>' +
        '<p class="cd-flashcard-library-note">Nội dung này chỉ áp dụng cho lớp này. Danh sách trong kho, chương trình và các lớp khác giữ nguyên.</p>' +
        (content ? CenterVocabularyEditor.textEditor(content) : CenterVocabularyEditor.editor(CenterVocabularyEditor.parse(item.vocabulary_payload))) +
        '<div class="cd-flashcard-library-actions">' + renderClassFlashcardActionButton('use-library', 'useLibraryClassVocabulary(' + subjectIdx + ',' + li + ',' + ii + ')', item.program_vocabulary_copy ? 'Dùng lại bản từ chương trình' : null) +
        '<div class="cd-flashcard-library-actions-end">' + renderClassFlashcardActionButton('cancel', 'closeInlineEditor(' + subjectIdx + ',' + li + ',' + ii + ')') +
        renderClassFlashcardActionButton('save-copy', 'saveClassVocabularyCopy(' + subjectIdx + ',' + li + ',' + ii + ',this)') + '</div></div></div>';
}

function startClassVocabularyCopy(subjectIdx, li, ii) {
    const select = document.getElementById('inline-vocabulary-select-' + subjectIdx + '-' + li + '-' + ii);
    const source = (contentLibrary.vocabulary || []).find(entry => String(entry.id) === select?.value);
    if (!source) return alert('Vui lòng chọn danh sách từ vựng từ kho trước khi tạo bản riêng.');
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const programPayload = item.program_vocabulary_copy && String(item.sourceId) === String(source.id)
        ? (item.program_vocabulary_payload || item.vocabulary_payload)
        : null;
    const copyPayload = programPayload || source.payload;
    if (source.file_path && !CenterVocabularyEditor.parse(copyPayload).length && !CenterVocabularyEditor.content(copyPayload).trim()) {
        return alert('File gốc được xem trực tiếp. Chọn dùng danh sách từ kho để giữ nguyên file.');
    }
    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    container.dataset.vocabularySourceId = String(source.id);
    container.innerHTML = renderClassVocabularyCopyEditor(subjectIdx, li, ii, {vocabulary_payload: copyPayload, program_vocabulary_copy: !!programPayload});
    CenterVocabularyEditor.bind(container);
}

function saveClassVocabularyCopy(subjectIdx, li, ii, button) {
    const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    const textInput = container.querySelector('[data-vocabulary-copy-text]');
    const words = textInput ? null : CenterVocabularyEditor.read(container);
    if (textInput && !textInput.value.trim()) return alert('Vui lòng nhập nội dung từ vựng.');
    if (!textInput && (!words.length || words.length > 500)) return alert('Cần có từ 1 đến 500 dòng từ vựng.');
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const sourceId = container.dataset.vocabularySourceId || item.sourceId;
    const source = (contentLibrary.vocabulary || []).find(entry => String(entry.id) === String(sourceId));
    if (!source) return alert('Danh sách từ vựng gốc không còn trong kho. Vui lòng tải lại trang.');
    const before = Object.assign({}, item);
    const keepProgramCopy = item.program_vocabulary_copy && String(item.sourceId) === String(source.id);
    item.type = 'vocabulary';
    item.sourceId = String(source.id);
    item.name = source.ten || 'Từ vựng';
    item.url = source.file_path || '';
    item.cloudUrl = item.url;
    item.class_vocabulary_copy = true;
    item.program_vocabulary_copy = !!keepProgramCopy;
    item.program_vocabulary_payload = keepProgramCopy ? (item.program_vocabulary_payload || item.vocabulary_payload) : null;
    item.vocabulary_payload = JSON.stringify(textInput ? {content: textInput.value} : {words: words});
    button.disabled = true;
    saveClassCurriculum({silent: true}).then(function() {
        showClassCurriculumToast('Đã lưu bản từ vựng riêng cho lớp này.', 'success');
    }).catch(function() {
        Object.assign(item, before);
        button.disabled = false;
    });
}

function useLibraryClassVocabulary(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const before = Object.assign({}, item);
    item.class_vocabulary_copy = false;
    if (item.program_vocabulary_copy) {
        item.vocabulary_payload = item.program_vocabulary_payload || item.vocabulary_payload;
    } else {
        delete item.vocabulary_payload;
    }
    saveClassCurriculum({silent: true}).then(function() {
        showClassCurriculumToast('Đã dùng lại danh sách từ vựng từ ' + (item.program_vocabulary_copy ? 'chương trình.' : 'kho.'), 'success');
    }).catch(function() { Object.assign(item, before); });
}

function saveInlineVocabulary(subjectIdx, li, ii) {
    const id = document.getElementById('inline-vocabulary-select-' + subjectIdx + '-' + li + '-' + ii)?.value;
    const material = (contentLibrary.vocabulary || []).find(function(entry) { return String(entry.id) === id; });
    if (!material) return alert('Vui lòng chọn danh sách từ vựng từ kho.');
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li].comps[ii];
    const keepProgramCopy = item.program_vocabulary_copy && String(item.sourceId) === String(material.id);
    item.type = 'vocabulary';
    item.sourceId = String(material.id);
    item.name = material.ten || 'Từ vựng';
    item.url = material.file_path || '';
    item.cloudUrl = item.url;
    item.class_vocabulary_copy = false;
    if (keepProgramCopy) {
        item.vocabulary_payload = item.program_vocabulary_payload || item.vocabulary_payload;
    } else {
        item.program_vocabulary_copy = false;
        delete item.vocabulary_payload;
        delete item.program_vocabulary_payload;
    }
    curriculumEditorInstance.render();
    showClassCurriculumToast('Đã chọn từ vựng. Bấm Lưu để lưu buổi học.', 'success');
}

function renderInlineGenericEditor(subjectIdx, li, ii, item) {
    let type = String(item.type || 'doc').toLowerCase();
    item.type = type;
    let derivedUrl = item.url || item.cloudUrl || '';
    if (!derivedUrl && item.sourceId && contentLibrary[type]) {
        let libItem = contentLibrary[type].find(function(x) {
            return String(x.id) === String(item.sourceId);
        });
        if (libItem) derivedUrl = libItem.url || libItem.file_path || '';
    }

    let typeName = 'Video';
    let typeIcon = 'fa-play';
    let typeColor = '#ef4444';
    let linkLabel = 'Link đến video';
    let libLabel = 'Chọn video có sẵn';
    let isVideo = type === 'video';

    if (type === 'scorm') {
        typeName = 'SCORM';
        typeIcon = 'fa-cube';
        typeColor = '#a855f7';
        linkLabel = 'Link file scorm';
        libLabel = 'Chọn scorm từ thư viện';
    } else if (type === 'xapi') {
        typeName = 'xAPI';
        typeIcon = 'fa-link';
        typeColor = '#3b82f6';
        linkLabel = 'Link file xapi';
        libLabel = 'Chọn xapi từ thư viện';
    } else if (type === 'doc') {
        typeName = 'Tài liệu';
        typeIcon = 'fa-file-pdf-o';
        typeColor = '#f97316';
        linkLabel = 'Link tài liệu';
        libLabel = 'Chọn tài liệu từ thư viện';
    } else if (type === 'audio') {
        typeName = 'Audio';
        typeIcon = 'fa-music';
        typeColor = '#10b981';
        linkLabel = 'Link audio';
        libLabel = 'Chọn audio từ thư viện';
    }

    let libOptionsHtml = '<option value="">-- Chọn nội dung --</option>';
    (contentLibrary[type] || []).forEach(function(libItem) {
        let url = libItem.url || libItem.file_path || libItem.file_name || '';
        let id = libItem.id || '';
        let val = url || id;
        let name = libItem.ten || libItem.name || libItem.title || '';
        let selected = String(id) === String(item.sourceId || '') ? 'selected' : '';
        libOptionsHtml += '<option value="' + escAttr(val) + '" data-id="' + escAttr(id) + '" data-url="' + escAttr(url) + '" data-name="' + escAttr(name) + '" ' + selected + '>' + escHtml(name) + '</option>';
    });

    let acceptTypes = '';
    if (type === 'video') acceptTypes = '.mp4,.mov,.avi,.mkv,.webm';
    else if (type === 'audio') acceptTypes = '.mp3,.wav,.ogg';
    else if (type === 'doc') acceptTypes = '.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf';
    else if (type === 'scorm' || type === 'xapi') acceptTypes = '.zip';

    let html = `
        <div style="background:#ffffff;border:1px solid #cbd5e1;border-radius:14px;padding:20px;margin-top:10px;box-shadow:0 4px 14px rgba(15,23,42,.05)">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9">
                <h5 style="margin:0;font-size:14px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px">
                    <span style="background:${typeColor};color:#fff;border-radius:8px;width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;font-size:13px"><i class="fa ${typeIcon}"></i></span>
                    Sửa nội dung ${escHtml(typeName)}
                </h5>
                <button type="button" class="ce-btn ce-btn-outline ce-btn-sm" style="flex-shrink:0;padding:5px 10px;line-height:1;border-radius:8px" onclick="closeInlineEditor(${subjectIdx},${li},${ii})" title="Đóng" aria-label="Đóng"><i class="fa fa-times" aria-hidden="true"></i></button>
            </div>
            <div class="ce-form-group" style="margin-bottom:14px">
                <label style="font-size:12px;font-weight:700;color:#475569">Tên nội dung *</label>
                <input type="text" id="inline-gen-name-${subjectIdx}-${li}-${ii}" class="ce-form-control" value="${escAttr(item.name || '')}">
            </div>
            <div class="ce-form-group" style="margin-bottom:14px">
                <label style="font-size:12px;font-weight:700;color:#475569">${linkLabel}</label>
                <div style="display:flex;gap:10px">
                    <input type="text" id="inline-gen-url-${subjectIdx}-${li}-${ii}" class="ce-form-control" value="${escAttr(derivedUrl)}" style="flex:1">
                    <button type="button" class="ce-btn ce-btn-outline" onclick="previewInlineGeneric(${subjectIdx},${li},${ii}, '${escAttr(type)}')" style="white-space:nowrap"><i class="fa fa-play" aria-hidden="true"></i> Xem trước</button>
                </div>
            </div>
            <div id="inline-gen-preview-box-${subjectIdx}-${li}-${ii}" style="display:none;border:1px solid #cbd5e1;border-radius:10px;padding:14px;text-align:center;margin-bottom:14px;background:#f8fafc"></div>
            <div style="display:flex;justify-content:center;gap:16px;margin-bottom:14px;font-size:12px;font-weight:700">
                <label class="ce-link-btn" style="cursor:pointer;">
                    <i class="fa fa-cloud-upload" aria-hidden="true"></i> Upload / thay file
                    <input type="file" style="display:none" accept="${acceptTypes}" onchange="handleInlineGenericUpload(this, ${subjectIdx}, ${li}, ${ii})">
                </label>
                <span style="color:#cbd5e1">|</span>
                <a href="javascript:void(0)" class="ce-link-btn" onclick="toggleInlineLibrarySelect(${subjectIdx},${li},${ii})"><i class="fa fa-list" aria-hidden="true"></i> ${libLabel}</a>
            </div>
            <div id="inline-gen-lib-container-${subjectIdx}-${li}-${ii}" style="display:none;margin-bottom:14px;background:#eff6ff;padding:14px;border-radius:10px;border:1px dashed #bfdbfe">
                <div style="display:flex;gap:10px">
                    <select id="inline-gen-lib-select-${subjectIdx}-${li}-${ii}" class="ce-form-control" style="flex:1">${libOptionsHtml}</select>
                    <button type="button" class="ce-btn ce-btn-primary" onclick="applyInlineLibraryFile(${subjectIdx},${li},${ii})">Chọn</button>
                </div>
            </div>
        `;

    if (type === 'doc' && (contentLibrary.flashcard || []).length) {
        html += '<button type="button" class="ce-btn ce-btn-outline" style="margin-bottom:14px;color:#15803d;border-color:#bbf7d0" onclick="showInlineFlashcardChoice(' + subjectIdx + ',' + li + ',' + ii + ')"><i class="fa fa-clone"></i> Dùng Flashcard từ kho</button>';
    }

    if (isVideo) {
        let safeDesc = escHtml(item.mo_ta || '');
        let isPreview = item.cho_phep_xem_truoc ? 'checked' : '';
        html += `
            <div style="margin-bottom:14px">
                <label style="font-weight:600;font-size:13px;color:#475569;display:flex;align-items:center;gap:8px">
                    <input type="checkbox" id="inline-gen-convert-${subjectIdx}-${li}-${ii}" checked disabled> Convert link (Luôn bật)
                </label>
            </div>
            <div class="ce-form-group" style="margin-bottom:14px">
                <label style="font-size:12px;font-weight:700;color:#475569">Mô tả video</label>
                <textarea id="inline-gen-desc-${subjectIdx}-${li}-${ii}" class="ce-form-control" rows="3" style="height:auto;padding:8px 12px" placeholder="Nhập mô tả cho video">${safeDesc}</textarea>
            </div>
            <div style="margin-bottom:14px">
                <label style="font-weight:600;font-size:13px;color:#475569;display:flex;align-items:center;gap:8px">
                    <input type="checkbox" id="inline-gen-preview-allowed-${subjectIdx}-${li}-${ii}" ${isPreview}> Cho phép xem trước
                </label>
            </div>
        `;
    }

    html += `
            <div style="display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #e2e8f0;padding-top:14px">
                <button type="button" class="ce-btn ce-btn-outline" onclick="closeInlineEditor(${subjectIdx},${li},${ii})">Hủy</button>
                <button type="button" class="ce-btn ce-btn-primary" onclick="saveInlineGeneric(${subjectIdx},${li},${ii})">Cập nhật</button>
            </div>
        </div>
    `;

    return html;

    return html;
}

function renderInlineHomeworkEditor(subjectIdx, li, ii, item) {
    let subject = classCurriculumSubjects[subjectIdx] || {};

    if (!item.class_copy) {
        const sourceLabel = item.program_copy ? 'Bản riêng chương trình' : 'Bản dùng chung';
        const previewUrl = '/admincp/center/bai-tap/' + encodeURIComponent(item.sourceId) + '/lam-thu?preview=1';
        return `
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-top:8px;box-shadow:0 4px 10px rgba(15,23,42,.06)">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h5 style="margin:0;font-size:14px;font-weight:800;color:#1e293b"><i class="fa fa-book"></i> ${escHtml(item.name || 'BTVN')} <span style="font-size:10px;color:#9a3412;background:#ffedd5;border-radius:999px;padding:4px 8px;margin-left:6px">${sourceLabel}</span></h5>
                        <div style="font-size:12px;color:#64748b;margin-top:8px">Xem nội dung hiện có. Tạo bản riêng nếu muốn chỉnh sửa chỉ cho lớp này.</div>
                    </div>
                    <button type="button" class="ce-btn ce-btn-outline" onclick="closeInlineEditor(${subjectIdx},${li},${ii})" aria-label="Đóng"><i class="fa fa-times"></i> Đóng</button>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px">
                    <button type="button" class="ce-btn ce-btn-primary" onclick="copyClassContentForEdit('homework', ${subjectIdx}, ${li}, ${ii}, this)"><i class="fa fa-copy"></i> Tạo bản riêng để sửa</button>
                </div>
                <iframe src="${previewUrl}" title="Xem trước ${escAttr(item.name || 'BTVN')}" style="width:100%;height:750px;border:1px solid #e2e8f0;border-radius:8px;background:#fff"></iframe>
            </div>`;
    }

    let libOptionsHtml = '<option value="">-- Chọn BTVN --</option>';
    (contentLibrary.hw || []).forEach(function(libItem) {
        let selected = String(libItem.id) === String(item.sourceId) ? 'selected' : '';
        let name = libItem.ten || libItem.name || '';
        libOptionsHtml += '<option value="' + escAttr(libItem.id) + '" data-name="' + escAttr(name) + '" ' + selected + '>' + escHtml(name) + '</option>';
    });

    return `
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-top:8px;box-shadow:0 4px 10px rgba(15,23,42,.06)">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
                <h5 style="margin:0;font-size:13px;font-weight:800;color:#1e293b"><i class="fa fa-book"></i> Sửa nội dung BTVN <span style="font-size:10px;color:#166534;background:#dcfce7;border-radius:999px;padding:4px 8px;margin-left:6px">Bản riêng lớp</span></h5>
                <button type="button" class="btn btn-xs btn-default" onclick="closeInlineEditor(${subjectIdx},${li},${ii})" style="border-radius:6px;padding:4px 8px" title="Đóng" aria-label="Đóng"><i class="fa fa-times"></i></button>
            </div>
            <div style="display:flex;justify-content:center;gap:16px;margin-bottom:14px;font-size:12px;font-weight:700;border-bottom:1px solid #e2e8f0;padding-bottom:14px">
                <a href="javascript:void(0)" onclick="toggleInlineHwLibrarySelect(${subjectIdx},${li},${ii})"><i class="fa fa-list"></i> Chọn BTVN từ thư viện</a>
                <span style="color:#94a3b8">|</span>
                <label style="color:#8b5cf6;cursor:pointer;margin:0">
                    <i class="fa fa-upload"></i> Upload từ máy
                    <input type="file" style="display:none" onchange="handleInlineHomeworkUpload(this, ${subjectIdx}, ${li}, ${ii})">
                </label>
            </div>
            <div id="inline-hw-lib-container-${subjectIdx}-${li}-${ii}" style="display:none;margin-bottom:14px;background:#eff6ff;padding:14px;border-radius:8px;border:1px dashed #bfdbfe">
                <div style="display:flex;gap:10px">
                    <select id="inline-hw-lib-select-${subjectIdx}-${li}-${ii}" class="form-control" style="border-radius:8px;flex:1">${libOptionsHtml}</select>
                    <button type="button" class="btn btn-primary" onclick="applyInlineLibraryHw(${subjectIdx},${li},${ii})" style="border-radius:8px">Thay doi</button>
                </div>
            </div>
            <div style="width:100%;height:750px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;position:relative">
                <div id="inline-hw-loader-${subjectIdx}-${li}-${ii}" style="position:absolute;inset:0;background:#f8fafc;display:flex;justify-content:center;align-items:center;z-index:10">
                    <div style="text-align:center"><i class="fa fa-spinner fa-spin" style="font-size:28px;color:#8b5cf6;margin-bottom:12px"></i><div style="font-weight:700;color:#475569">Đang tải giao diện BTVN...</div></div>
                </div>
                <iframe onload="document.getElementById('inline-hw-loader-${subjectIdx}-${li}-${ii}').style.display='none'" src="/admincp/center/bai-tap/${item.sourceId}/sua?embed=program&si=${subjectIdx}&li=${li}&ii=${ii}&program_id=${encodeURIComponent(subject.program_id || '')}" style="width:100%;height:100%;border:none"></iframe>
            </div>
        </div>`;
}

function renderInlineExamEditor(subjectIdx, li, ii, item) {
    if (!item.class_copy) {
        return renderClassContentCopyPrompt('exam', subjectIdx, li, ii, item);
    }

    let libOptionsHtml = '<option value="">-- Chọn bài thi --</option>';
    let itemType = String(item.type || '').toLowerCase();
    let examLibs = itemType === 'center_exam' ? getAvailableCenterExams(subjectIdx) : (contentLibrary.exam || []);
    examLibs.forEach(function(libItem) {
        let selected = String(libItem.id) === String(item.sourceId) ? 'selected' : '';
        let name = libItem.ten || libItem.name || '';
        libOptionsHtml += '<option value="' + escAttr(libItem.id) + '" data-name="' + escAttr(name) + '" ' + selected + '>' + escHtml(name) + '</option>';
    });

    return `
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-top:8px;box-shadow:0 4px 10px rgba(15,23,42,.06)">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
                <h5 style="margin:0;font-size:13px;font-weight:800;color:#1e293b"><i class="fa fa-file-text-o"></i> Sửa nội dung bài thi <span style="font-size:10px;color:#166534;background:#dcfce7;border-radius:999px;padding:4px 8px;margin-left:6px">Bản riêng lớp</span></h5>
                <button type="button" class="btn btn-xs btn-default" onclick="closeInlineEditor(${subjectIdx},${li},${ii})" style="border-radius:6px;padding:4px 8px" title="Đóng" aria-label="Đóng"><i class="fa fa-times"></i></button>
            </div>
            <div style="display:flex;justify-content:center;gap:16px;margin-bottom:14px;font-size:12px;font-weight:700;border-bottom:1px solid #e2e8f0;padding-bottom:14px">
                <a href="javascript:void(0)" onclick="toggleInlineExamLibrarySelect(${subjectIdx},${li},${ii})"><i class="fa fa-list"></i> Chọn bài thi từ thư viện</a>
            </div>
            <div id="inline-exam-lib-container-${subjectIdx}-${li}-${ii}" style="display:none;margin-bottom:14px;background:#eff6ff;padding:14px;border-radius:8px;border:1px dashed #bfdbfe">
                <div style="display:flex;gap:10px">
                    <select id="inline-exam-lib-select-${subjectIdx}-${li}-${ii}" class="form-control" style="border-radius:8px;flex:1">${libOptionsHtml}</select>
                    <button type="button" class="btn btn-primary" onclick="applyInlineLibraryExam(${subjectIdx},${li},${ii})" style="border-radius:8px">Thay doi</button>
                </div>
            </div>
            <div style="width:100%;height:800px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;position:relative">
                <div id="inline-exam-loader-${subjectIdx}-${li}-${ii}" style="position:absolute;inset:0;background:#f8fafc;display:flex;justify-content:center;align-items:center;z-index:10">
                    <div style="text-align:center"><i class="fa fa-spinner fa-spin" style="font-size:28px;color:#ef4444;margin-bottom:12px"></i><div style="font-weight:700;color:#475569">Đang tải giao diện bài thi...</div></div>
                </div>
                <iframe onload="handleInlineExamFrameLoad(this, ${subjectIdx}, ${li}, ${ii})" src="/admincp/center/thi/${item.sourceId}?embed=program&si=${subjectIdx}&li=${li}&ii=${ii}" style="width:100%;height:100%;border:none"></iframe>
            </div>
        </div>`;
}

function renderClassContentCopyPrompt(kind, subjectIdx, li, ii, item) {
    const isHomework = kind === 'homework';
    const label = isHomework ? 'BTVN' : 'bài thi';
    const icon = isHomework ? 'fa-book' : 'fa-file-text-o';
    const sourceLabel = item && item.program_copy ? 'Bản riêng chương trình' : 'Bản dùng chung';

    return `
        <div style="background:#fffaf5;border:1px solid #fed7aa;border-radius:12px;padding:20px;margin-top:8px">
            <div style="display:flex;gap:14px;align-items:flex-start">
                <span style="width:38px;height:38px;border-radius:10px;background:#ffedd5;color:#9a3412;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto">
                    <i class="fa ${icon}"></i>
                </span>
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
                        <strong style="font-size:14px;color:#1e293b">${isHomework ? 'BTVN' : 'Bài thi'} chưa có bản riêng cho lớp</strong>
                        <span style="font-size:11px;font-weight:700;color:#9a3412;background:#ffedd5;border-radius:999px;padding:4px 8px">${sourceLabel}</span>
                    </div>
                    <div style="font-size:12px;line-height:1.6;color:#64748b;margin-bottom:14px">
                        Để không ảnh hưởng chương trình và các lớp khác, hệ thống sẽ tạo một bản ${label} riêng cho lớp này trước khi sửa. Điểm và bài nộp trước đây vẫn được giữ nguyên.
                    </div>
                    <div style="display:flex;gap:10px;flex-wrap:wrap">
                        <button type="button" class="ce-btn ce-btn-primary" onclick="copyClassContentForEdit('${kind}', ${subjectIdx}, ${li}, ${ii}, this)">
                            <i class="fa fa-copy"></i> Tạo bản riêng cho lớp và sửa
                        </button>
                        <button type="button" class="ce-btn ce-btn-outline" onclick="closeInlineEditor(${subjectIdx},${li},${ii})">Đóng</button>
                    </div>
                </div>
            </div>
        </div>`;
}

function copyClassContentForEdit(kind, subjectIdx, li, ii, button) {
    setActiveSubjectEditor(subjectIdx);
    const subject = classCurriculumSubjects[subjectIdx];
    const item = subject && subject.sessions && subject.sessions[li]
        ? subject.sessions[li].comps[ii]
        : null;

    if (!item || !item.sourceId || !subject.program_id || !subject.subject_id) {
        showClassCurriculumToast('Không xác định được nội dung cần tạo bản riêng. Vui lòng tải lại trang.', 'error');
        return;
    }

    const originalHtml = button ? button.innerHTML : '';
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo bản riêng...';
    }

    const resource = kind === 'homework' ? 'bai-tap' : 'de-thi';
    fetch('/admincp/center/lop-hoc/' + LHP_ID + '/' + resource + '/' + encodeURIComponent(item.sourceId) + '/sao-chep', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
        },
        body: JSON.stringify({
            program_id: subject.program_id,
            subject_id: subject.subject_id,
            lesson_index: li,
            item_index: ii,
        }),
    })
        .then(function(response) {
            return response.json().catch(function() { return {}; }).then(function(data) {
                if (!response.ok || !data.success || !data.id) {
                    throw new Error(data.message || data.error || 'Không thể tạo bản riêng cho lớp.');
                }

                return data;
            });
        })
        .then(function(data) {
            const sourceId = item.sourceId;
            item.sourceId = String(data.id);
            item.snapshot_source_id = sourceId;
            item.class_copy = true;
            item.program_copy = false;
            item.name = data.ten || data.title || item.name;

            const container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
            if (container) {
                container.innerHTML = kind === 'homework'
                    ? renderInlineHomeworkEditor(subjectIdx, li, ii, item)
                    : renderInlineExamEditor(subjectIdx, li, ii, item);
            }

            showClassCurriculumToast('Đã tạo bản riêng cho lớp. Các thay đổi sẽ không ảnh hưởng nội dung gốc.', 'success');
        })
        .catch(function(error) {
            showClassCurriculumToast(error.message || 'Không thể tạo bản riêng cho lớp.', 'error');
            if (button) {
                button.disabled = false;
                button.innerHTML = originalHtml;
            }
        });
}

function handleInlineExamFrameLoad(iframe, subjectIdx, li, ii) {
    let loader = document.getElementById('inline-exam-loader-' + subjectIdx + '-' + li + '-' + ii);
    if (loader) loader.style.display = 'none';

    try {
        let pathname = iframe.contentWindow.location.pathname.replace(/\/+$/, '');
        if (pathname === '/admincp/center/thi') {
            closeInlineEditor(subjectIdx, li, ii);
            return;
        }

        iframe.contentDocument.addEventListener('click', function(event) {
            let cancelLink = event.target.closest('a[href="/admincp/center/thi"]');
            if (!cancelLink) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            closeInlineEditor(subjectIdx, li, ii);
        }, true);
    } catch (e) {}
}

function closeInlineEditor(subjectIdx, li, ii) {
    let container = document.getElementById('inline-edit-' + subjectIdx + '-' + li + '-' + ii);
    if (container) {
        container.style.display = 'none';
        container.innerHTML = '';
    }
    const viewButton = document.querySelector('[data-curr-view-flashcard="' + subjectIdx + ':' + li + ':' + ii + '"], [data-curr-view-dialogue="' + subjectIdx + ':' + li + ':' + ii + '"], [data-curr-view-vocabulary="' + subjectIdx + ':' + li + ':' + ii + '"]');
    if (viewButton) viewButton.style.display = '';
}

function toggleInlineLibrarySelect(subjectIdx, li, ii) {
    let box = document.getElementById('inline-gen-lib-container-' + subjectIdx + '-' + li + '-' + ii);
    if (box) box.style.display = box.style.display === 'none' ? 'block' : 'none';
}

function toggleInlineHwLibrarySelect(subjectIdx, li, ii) {
    let box = document.getElementById('inline-hw-lib-container-' + subjectIdx + '-' + li + '-' + ii);
    if (box) box.style.display = box.style.display === 'none' ? 'block' : 'none';
}

function toggleInlineExamLibrarySelect(subjectIdx, li, ii) {
    let box = document.getElementById('inline-exam-lib-container-' + subjectIdx + '-' + li + '-' + ii);
    if (box) box.style.display = box.style.display === 'none' ? 'block' : 'none';
}

function applyInlineLibraryFile(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    let select = document.getElementById('inline-gen-lib-select-' + subjectIdx + '-' + li + '-' + ii);
    let urlInput = document.getElementById('inline-gen-url-' + subjectIdx + '-' + li + '-' + ii);
    let nameInput = document.getElementById('inline-gen-name-' + subjectIdx + '-' + li + '-' + ii);
    if (!select || select.selectedIndex <= 0) return alert('Vui lòng chọn một nội dung từ thư viện.');

    let opt = select.options[select.selectedIndex];
    let selectedUrl = opt.dataset.url || select.value || '';
    let selectedId = opt.dataset.id || '';
    let selectedName = opt.dataset.name || opt.textContent || selectedUrl;

    if (urlInput) urlInput.value = selectedUrl;
    if (nameInput) nameInput.value = selectedName;
    editSessions[li].comps[ii].sourceId = selectedId || editSessions[li].comps[ii].sourceId || '';
    editSessions[li].comps[ii].name = selectedName;
    editSessions[li].comps[ii].url = selectedUrl;
    editSessions[li].comps[ii].cloudUrl = selectedUrl;

    const libraryContainer = document.getElementById('inline-gen-lib-container-' + subjectIdx + '-' + li + '-' + ii);
    if (libraryContainer) libraryContainer.style.display = 'none';

    showClassCurriculumToast('Đã chọn nội dung từ thư viện. Bấm Cập nhật để lưu thay đổi.', 'success');
}

function applyInlineLibraryHw(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    let select = document.getElementById('inline-hw-lib-select-' + subjectIdx + '-' + li + '-' + ii);
    if (!select || !select.value) return alert('Vui lòng chọn BTVN.');
    let opt = select.options[select.selectedIndex];
    editSessions[li].comps[ii].sourceId = select.value;
    editSessions[li].comps[ii].name = opt.dataset.name || opt.textContent;
    editSessions[li].comps[ii].class_copy = false;
    editSessions[li].comps[ii].program_copy = false;
    delete editSessions[li].comps[ii].snapshot_source_id;
    curriculumEditorInstance.render();
}

function applyInlineLibraryExam(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    let select = document.getElementById('inline-exam-lib-select-' + subjectIdx + '-' + li + '-' + ii);
    if (!select || !select.value) return alert('Vui lòng chọn bài thi.');
    let opt = select.options[select.selectedIndex];
    editSessions[li].comps[ii].sourceId = select.value;
    editSessions[li].comps[ii].name = opt.dataset.name || opt.textContent;
    editSessions[li].comps[ii].type = 'center_exam';
    editSessions[li].comps[ii].class_copy = false;
    editSessions[li].comps[ii].program_copy = false;
    delete editSessions[li].comps[ii].snapshot_source_id;
    curriculumEditorInstance.render();
}

function saveInlineGeneric(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    let item = editSessions[li].comps[ii];
    let name = document.getElementById('inline-gen-name-' + subjectIdx + '-' + li + '-' + ii).value.trim();
    let url = document.getElementById('inline-gen-url-' + subjectIdx + '-' + li + '-' + ii).value.trim();
    if (!name) return alert('Vui lòng nhập tên nội dung.');
    if (!url) return alert('Vui lòng nhập link URL.');

    item.name = name;
    item.url = url;
    item.cloudUrl = url;
    item.type = String(item.type || '').toLowerCase();

    if (item.type === 'video') {
        let previewAllowed = document.getElementById('inline-gen-preview-allowed-' + subjectIdx + '-' + li + '-' + ii);
        let descInput = document.getElementById('inline-gen-desc-' + subjectIdx + '-' + li + '-' + ii);
        item.convert_link = true;
        item.cho_phep_xem_truoc = previewAllowed ? previewAllowed.checked : false;
        item.mo_ta = descInput ? descInput.value.trim() : '';
    }

    if (item.sourceId && ['video', 'audio', 'scorm', 'xapi'].includes(item.type)) {
        item.class_edit = true;
    }

    curriculumEditorInstance.render();
    showClassCurriculumToast('Đã cập nhật nội dung trong lớp. Bấm Lưu để lưu chương trình học.', 'success');
}

function findClassOnlineSession(item) {
    if (!item) return null;

    if (item.sourceId) {
        const rowById = document.querySelector('#tab-sessions tr[data-id="' + item.sourceId + '"]');
        if (rowById) {
            return {
                id: rowById.dataset.id,
                mode: rowById.dataset.mode || 'online',
                emailGv: rowById.dataset.emailGv || ''
            };
        }
        return { id: String(item.sourceId), mode: 'online', emailGv: '' };
    }

    const title = item.name || '';
    let targetDate = item.session_date || '';
    let targetStart = item.start_time || '';
    if (!targetDate) {
        const dMatch = title.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
        if (dMatch) targetDate = `${dMatch[3]}-${dMatch[2].padStart(2, '0')}-${dMatch[1].padStart(2, '0')}`;
    }
    if (!targetStart) {
        const tMatch = title.match(/(\d{1,2}:\d{2})/);
        if (tMatch) targetStart = tMatch[1];
    }
    if (targetDate) {
        const tableRows = document.querySelectorAll('#tab-sessions tr[data-id]');
        for (let i = 0; i < tableRows.length; i++) {
            const row = tableRows[i];
            // CRITICAL: Only match extra/bu sessions, never original schedule sessions
            if (row.dataset.isBu === '1' && row.dataset.date === targetDate) {
                if (!targetStart || row.dataset.start === targetStart || (row.dataset.start && row.dataset.start.startsWith(targetStart))) {
                    return {
                        id: row.dataset.id,
                        mode: row.dataset.mode || 'online',
                        emailGv: row.dataset.emailGv || ''
                    };
                }
            }
        }
    }

    return null;
}

function renderInlineLiveClassEditor(subjectIdx, li, ii, item) {
    let title = item.name || '';
    let curDate = item.session_date || '';
    let curStart = item.start_time || '';
    let curEnd = item.end_time || '';
    let curUrl = item.cloudUrl || item.url || '';
    let curDesc = item.mo_ta || '';

    if (!curDate) {
        const dMatch = title.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
        if (dMatch) {
            curDate = `${dMatch[3]}-${dMatch[2].padStart(2, '0')}-${dMatch[1].padStart(2, '0')}`;
        }
    }
    if (!curStart || !curEnd) {
        const tMatch = title.match(/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/);
        if (tMatch) {
            curStart = tMatch[1];
            curEnd = tMatch[2];
        }
    }

    let visibleDate = '';
    if (curDate) {
        const parts = curDate.split('-');
        if (parts.length === 3) {
            visibleDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
        } else {
            visibleDate = curDate;
        }
    }

    return `
        <div class="ce-live-edit-box">
            <div class="ce-live-edit-header" style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #f1f5f9">
                <h5 style="margin:0;font-size:13.5px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px;min-width:0;flex:1">
                    <span style="background:#ef4444;color:#fff;border-radius:8px;width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0"><i class="fa fa-podcast"></i></span>
                    <span style="min-width:0;line-height:1.3">Sửa buổi học trực tuyến (Live class)</span>
                </h5>
                <button type="button" class="ce-btn ce-btn-outline ce-btn-sm" style="flex-shrink:0;padding:5px 10px;line-height:1;border-radius:8px" onclick="closeInlineEditor(${subjectIdx},${li},${ii})" title="Đóng" aria-label="Đóng"><i class="fa fa-times" aria-hidden="true"></i></button>
            </div>
            <div class="ce-live-datetime-grid">
                <div class="ce-live-date-col">
                    <label style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;display:block">Ngày học <span style="color:#ef4444">*</span></label>
                    <div class="center-form-date">
                        <input
                            id="inline-live-date-${subjectIdx}-${li}-${ii}_visible"
                            type="text"
                            class="center-form-date-visible"
                            value="${escAttr(visibleDate)}"
                            placeholder="dd/mm/yyyy"
                            aria-label="Ngày học"
                        >
                        <input
                            id="inline-live-date-${subjectIdx}-${li}-${ii}"
                            type="hidden"
                            value="${escAttr(curDate)}"
                            data-center-form-date-input
                        >
                        <i class="fa fa-calendar" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="ce-live-time-col">
                    <label style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;display:block">Bắt đầu <span style="color:#ef4444">*</span></label>
                    <input type="time" id="inline-live-start-${subjectIdx}-${li}-${ii}" class="ce-form-control" value="${escAttr(curStart || '18:00')}">
                </div>
                <div class="ce-live-time-col">
                    <label style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;display:block">Kết thúc <span style="color:#ef4444">*</span></label>
                    <input type="time" id="inline-live-end-${subjectIdx}-${li}-${ii}" class="ce-form-control" value="${escAttr(curEnd || '19:30')}">
                </div>
            </div>
            <div class="ce-form-group" style="margin-bottom:14px">
                <label style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;display:block">Link phòng trực tuyến <small style="color:#64748b;font-weight:400">(Tùy chọn)</small></label>
                <input type="url" id="inline-live-url-${subjectIdx}-${li}-${ii}" class="ce-form-control" value="${escAttr(curUrl)}" placeholder="https://zoom.us/... hoặc https://...">
                <div style="font-size:11.5px;color:#64748b;margin-top:6px;line-height:1.45"><i class="fa fa-info-circle" style="color:#3b82f6"></i> Hệ thống sẽ tự động tạo phòng Zoom/BBB khi đến giờ học nếu để trống.</div>
            </div>
            <div class="ce-form-group" style="margin-bottom:14px">
                <label style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;display:block">Nội dung buổi học / Ghi chú</label>
                <textarea id="inline-live-desc-${subjectIdx}-${li}-${ii}" class="ce-form-control" rows="2" placeholder="Ghi chú cho buổi học trực tuyến">${escHtml(curDesc)}</textarea>
            </div>
            <div class="ce-live-edit-footer" style="display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #e2e8f0;padding-top:14px;flex-wrap:wrap">
                <button type="button" class="ce-btn ce-btn-outline" onclick="closeInlineEditor(${subjectIdx},${li},${ii})">Hủy</button>
                <button type="button" class="ce-btn ce-btn-primary" onclick="saveInlineLiveClass(${subjectIdx},${li},${ii})">Cập nhật</button>
            </div>
        </div>
    `;
}

function saveInlineLiveClass(subjectIdx, li, ii) {
    setActiveSubjectEditor(subjectIdx);
    const item = editSessions[li] && editSessions[li].comps && editSessions[li].comps[ii];
    if (!item) return;

    const dateInput = document.getElementById('inline-live-date-' + subjectIdx + '-' + li + '-' + ii);
    const startInput = document.getElementById('inline-live-start-' + subjectIdx + '-' + li + '-' + ii);
    const endInput = document.getElementById('inline-live-end-' + subjectIdx + '-' + li + '-' + ii);
    const urlInput = document.getElementById('inline-live-url-' + subjectIdx + '-' + li + '-' + ii);
    const descInput = document.getElementById('inline-live-desc-' + subjectIdx + '-' + li + '-' + ii);

    let dateVal = dateInput ? dateInput.value.trim() : '';
    if (!dateVal) {
        const visibleDateInput = document.getElementById('inline-live-date-' + subjectIdx + '-' + li + '-' + ii + '_visible');
        if (visibleDateInput && visibleDateInput.value) {
            const parts = visibleDateInput.value.trim().split('/');
            if (parts.length === 3) {
                dateVal = `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
            }
        }
    }
    const startVal = startInput ? startInput.value : '';
    const endVal = endInput ? endInput.value : '';
    const urlVal = urlInput ? urlInput.value.trim() : '';
    const descVal = descInput ? descInput.value.trim() : '';

    if (!dateVal || !startVal || !endVal) {
        showClassAlert('Vui lòng chọn ngày học và khung giờ học đầy đủ.', { title: 'Thông tin chưa đủ', tone: 'danger' });
        return;
    }

    if (endVal <= startVal) {
        showClassAlert('Giờ kết thúc phải sau giờ bắt đầu.', { title: 'Giờ học không hợp lệ', tone: 'danger' });
        return;
    }

    let displayDate = dateVal;
    const dParts = dateVal.split('-');
    if (dParts.length === 3) {
        displayDate = dParts[2] + '/' + dParts[1] + '/' + dParts[0];
    }

    const newTitle = 'Live class - ' + startVal + ' - ' + endVal + ' ' + displayDate;

    const found = findClassOnlineSession(item);
    if (found && found.id) {
        const updateUrl = '/admincp/center/lop-hoc/' + LHP_ID + '/sessions/' + found.mode + '/' + found.id;
        const formData = new FormData();
        formData.append('_token', CSRF);
        formData.append('_method', 'PUT');
        formData.append('learning_mode', found.mode);
        formData.append('session_date', dateVal);
        formData.append('start_time', startVal);
        formData.append('end_time', endVal);
        formData.append('meeting_url', urlVal);
        formData.append('noi_dung', descVal);
        formData.append('is_bu', '1');
        formData.append('email_gv', found.emailGv || '{{ $defaultTeacherEmail }}');

        fetch(updateUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        }).then(async function (response) {
            const data = await response.json().catch(function () { return {}; });
            if (!response.ok || (data && data.success === false)) {
                let msg = (data && data.message) ? data.message : '';
                if (!msg && data && data.errors) {
                    msg = Object.values(data.errors).flat().join(', ');
                }
                throw new Error(msg || 'Không thể cập nhật buổi học trực tuyến.');
            }

            item.name = newTitle;
            item.session_date = dateVal;
            item.start_time = startVal;
            item.end_time = endVal;
            item.cloudUrl = urlVal;
            item.url = urlVal;
            item.mo_ta = descVal;

            closeInlineEditor(subjectIdx, li, ii);
            if (curriculumEditorInstance && typeof curriculumEditorInstance.render === 'function') {
                curriculumEditorInstance.render();
            }
            saveClassCurriculum({ silent: true });
            loadClassSessionPanel(new URL(window.location.href, window.location.origin).toString() + (window.location.search ? '&' : '?') + 'all_sessions=1');
            showClassCurriculumToast('Đã cập nhật buổi học trực tuyến.', 'success');
        }).catch(function (e) {
            showClassAlert(e.message || 'Lỗi khi cập nhật buổi học trực tuyến.', { title: 'Cập nhật thất bại', tone: 'danger' });
        });
        return;
    }

    item.name = newTitle;
    item.session_date = dateVal;
    item.start_time = startVal;
    item.end_time = endVal;
    item.cloudUrl = urlVal;
    item.url = urlVal;
    item.mo_ta = descVal;

    closeInlineEditor(subjectIdx, li, ii);
    if (curriculumEditorInstance && typeof curriculumEditorInstance.render === 'function') {
        curriculumEditorInstance.render();
    }
    saveClassCurriculum({ silent: true });
    showClassCurriculumToast('Đã cập nhật buổi học trực tuyến.', 'success');
}

function handleRemoveCurriculumContent(item, subjectIdx, sessionIdx, compIdx, next) {
    if (!item) {
        if (typeof next === 'function') next();
        return;
    }

    const isLive = (item.type === 'live' || item.type === 'live_class');
    const confirmMsg = isLive
        ? 'Bạn có chắc chắn muốn xóa buổi học trực tuyến này khỏi chương trình và lịch học của lớp?'
        : 'Bạn có chắc chắn muốn xóa nội dung này?';

    showClassConfirm(confirmMsg, {
        title: isLive ? 'Xóa buổi học trực tuyến' : 'Xác nhận xóa nội dung',
        confirmLabel: 'Xóa',
        onConfirm: function () {
            if (isLive) {
                const found = findClassOnlineSession(item);
                if (found && found.id) {
                    const deleteUrl = '/admincp/center/lop-hoc/' + LHP_ID + '/sessions/' + found.mode + '/' + found.id;
                    const formData = new FormData();
                    formData.append('_token', CSRF);
                    formData.append('_method', 'DELETE');
                    formData.append('force_delete', '1');

                    fetch(deleteUrl, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: formData
                    }).then(async function (response) {
                        const data = await response.json().catch(function () { return {}; });
                        if (!response.ok || (data && data.success === false)) {
                            let msg = (data && data.message) ? data.message : 'Không thể xóa buổi học trực tuyến.';
                            throw new Error(msg);
                        }

                        if (typeof next === 'function') {
                            next();
                        }

                        saveClassCurriculum({ silent: true });
                        loadClassSessionPanel(new URL(window.location.href, window.location.origin).toString() + (window.location.search ? '&' : '?') + 'all_sessions=1');
                        showClassCurriculumToast('Đã xóa buổi học trực tuyến.', 'success');
                    }).catch(function (e) {
                        showClassAlert(e.message || 'Lỗi khi xóa buổi học trực tuyến.', { title: 'Xóa thất bại', tone: 'danger' });
                    });
                    return;
                }
            }

            if (typeof next === 'function') {
                next();
            }

            saveClassCurriculum({ silent: true });
            showClassCurriculumToast(isLive ? 'Đã xóa buổi học trực tuyến.' : 'Đã xóa nội dung.', 'success');
        }
    });
}

function previewInlineGeneric(subjectIdx, li, ii, type) {
    let url = document.getElementById('inline-gen-url-' + subjectIdx + '-' + li + '-' + ii).value.trim();
    let box = document.getElementById('inline-gen-preview-box-' + subjectIdx + '-' + li + '-' + ii);
    let item = classCurriculumSubjects[subjectIdx]
        && classCurriculumSubjects[subjectIdx].sessions[li]
        && classCurriculumSubjects[subjectIdx].sessions[li].comps[ii];

    if (!['video', 'audio'].includes(type) || !item || !item.sourceId || item.class_edit) {
        window.CurriculumEditor.renderPreviewForUrl(url, type, box);

        return;
    }

    box.style.display = 'block';
    box.innerHTML = '<div style="padding:24px;color:#64748b"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang tải video...</div>';

    fetch('/admincp/center/api/center/admin-video-url/' + item.sourceId, {
        headers: { 'Accept': 'application/json' },
    })
        .then(function(response) {
            return response.json().catch(function() { return {}; }).then(function(data) {
                if (!response.ok || data.error) {
                    throw new Error(data.error || 'Không thể tạo đường dẫn xem trước.');
                }

                return data;
            });
        })
        .then(function(data) {
            const previewUrl = data.signed_url || data.public_url || data.stream_url || url;

            window.CurriculumEditor.renderPreviewForUrl(previewUrl, type, box);
        })
        .catch(function(error) {
            box.innerHTML = '<div style="padding:24px;color:#dc2626">' + escHtml(error.message || 'Không thể xem trước video.') + '</div>';
        });
}

function handleInlineGenericUpload(input, subjectIdx, li, ii) {
    if (!input.files || !input.files[0]) return;
    setActiveSubjectEditor(subjectIdx);
    let item = editSessions[li].comps[ii];
    let file = input.files[0];
    let type = String(item.type || 'doc').toLowerCase();

    let urlInput = document.getElementById('inline-gen-url-' + subjectIdx + '-' + li + '-' + ii);
    let nameInput = document.getElementById('inline-gen-name-' + subjectIdx + '-' + li + '-' + ii);
    if (urlInput) {
        urlInput.dataset.oldVal = urlInput.value;
        urlInput.value = 'Đang upload... vui lòng đợi!';
        urlInput.disabled = true;
    }

    let endpoint = ['video', 'audio', 'scorm', 'xapi'].includes(type) ? '/admincp/center/bai-giang/upload-ajax' : '/admincp/center/tai-lieu/upload-ajax';
    let fd = new FormData();
    fd.append('_token', CSRF);
    fd.append('file', file);
    fd.append('ten', file.name);
    if (endpoint.includes('bai-giang')) {
        fd.append('loai', type);
        fd.append('storage_type', 'r2');
        let subject = classCurriculumSubjects[subjectIdx] || {};
        if (subject.subject_id) fd.append('monhoc_id', subject.subject_id);
    }

    fetch(endpoint, {method:'POST', headers:{'Accept':'application/json'}, body:fd})
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.error || data.message) throw new Error(data.error || data.message);
            item.name = data.ten || file.name;
            item.sourceId = String(data.id || '');
            item.cloudUrl = data.url || '';

            if (urlInput) { urlInput.value = item.cloudUrl; urlInput.disabled = false; }
            if (nameInput) nameInput.value = item.name;

            alert('Upload thành công! Bấm Cập nhật để lưu thay đổi.');
            curriculumEditorInstance.render();
        })
        .catch(function(err) {
            alert('Lỗi upload: ' + err.message);
            if (urlInput) { urlInput.value = urlInput.dataset.oldVal || ''; urlInput.disabled = false; }
        });
}

function handleInlineHomeworkUpload(input, subjectIdx, li, ii) {
    if (!input.files || !input.files[0]) return;
    setActiveSubjectEditor(subjectIdx);
    let subject = getActiveSubject();
    let file = input.files[0];
    let fd = new FormData();
    fd.append('_token', CSRF);
    fd.append('ten', file.name.split('.').slice(0, -1).join('.') || file.name);
    fd.append('loai_bai_tap', 'file');
    fd.append('files[0][file]', file);
    fd.append('files[0][ghi_chu]', '');
    if (subject.subject_id) fd.append('monhoc_id', subject.subject_id);
    if (subject.program_id) fd.append('program_id', subject.program_id);

    fetch('/admincp/center/bai-tap/them-ajax', {method:'POST', headers:{'Accept':'application/json'}, body:fd})
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.error || data.message) throw new Error(data.error || data.message);
            editSessions[li].comps[ii].sourceId = String(data.id || '');
            editSessions[li].comps[ii].name = data.ten || file.name;
            if (!contentLibrary.hw) contentLibrary.hw = [];
            contentLibrary.hw.push({id: data.id, ten: data.ten || file.name});
            curriculumEditorInstance.render();
        })
        .catch(function(err) { alert('Loi upload BTVN: ' + err.message); });
}

window.addEventListener('message', function(event) {
    if (event.origin !== window.location.origin || !event.data) return;
    if (event.data.type === 'program-exam-created') {
        let subjectIdx = parseInt(document.getElementById('cm_subjIdx').value);
        let li = parseInt(document.getElementById('cm_lessonIdx').value);
        if (!classCurriculumSubjects[subjectIdx] || !classCurriculumSubjects[subjectIdx].sessions[li]) {
            alert('Không xác định được buổi học để thêm bài thi.');
            return;
        }

        let title = event.data.title || 'Bài thi';
        classCurriculumSubjects[subjectIdx].sessions[li].comps.push({type: 'center_exam', name: title, sourceId: String(event.data.id)});
        if (!contentLibrary.center_exam) contentLibrary.center_exam = [];
        contentLibrary.center_exam.push({id: event.data.id, ten: title});
        curriculumEditorInstance.render();
        curriculumEditorInstance.closeContentModal();
        return;
    }

    if (event.data.type === 'program-exam-finished') {
        let subjectIdx = parseInt(event.data.si);
        let li = parseInt(event.data.li);
        let ii = parseInt(event.data.ii);
        let title = event.data.title || 'Bài thi';
        let id = String(event.data.id || '');

        if (!isNaN(subjectIdx) && !isNaN(li) && !isNaN(ii)
            && classCurriculumSubjects[subjectIdx]
            && classCurriculumSubjects[subjectIdx].sessions[li]
            && classCurriculumSubjects[subjectIdx].sessions[li].comps
            && classCurriculumSubjects[subjectIdx].sessions[li].comps[ii]) {
            classCurriculumSubjects[subjectIdx].sessions[li].comps[ii].sourceId = id || classCurriculumSubjects[subjectIdx].sessions[li].comps[ii].sourceId;
            classCurriculumSubjects[subjectIdx].sessions[li].comps[ii].name = title;
            classCurriculumSubjects[subjectIdx].sessions[li].comps[ii].type = 'center_exam';
            if (!contentLibrary.center_exam) contentLibrary.center_exam = [];
            contentLibrary.center_exam.push({id: id, ten: title});
            curriculumEditorInstance.render();
            return;
        }

        if (!isNaN(subjectIdx) && !isNaN(li)
            && classCurriculumSubjects[subjectIdx]
            && classCurriculumSubjects[subjectIdx].sessions[li]) {
            if (!classCurriculumSubjects[subjectIdx].sessions[li].comps) {
                classCurriculumSubjects[subjectIdx].sessions[li].comps = [];
            }
            classCurriculumSubjects[subjectIdx].sessions[li].comps.push({type: 'center_exam', name: title, sourceId: id});
            if (!contentLibrary.center_exam) contentLibrary.center_exam = [];
            contentLibrary.center_exam.push({id: id, ten: title});
            curriculumEditorInstance.render();
            curriculumEditorInstance.closeContentModal();
        }
        return;
    }

    if (event.data.action === 'close_iframe') {
        let subjectIdx = parseInt(event.data.si);
        let li = parseInt(event.data.li);
        let ii = parseInt(event.data.ii);

        if (!isNaN(subjectIdx) && !isNaN(li) && !isNaN(ii)) {
            closeInlineEditor(subjectIdx, li, ii);
        }
        return;
    }

    if (event.data.action !== 'homework_updated') return;

    let subjectIdx = parseInt(event.data.si);
    let li = parseInt(event.data.li);
    let ii = parseInt(event.data.ii);
    if (isNaN(subjectIdx) || isNaN(li)) return;

    let sessions = classCurriculumSubjects[subjectIdx] && classCurriculumSubjects[subjectIdx].sessions;
    if (!sessions || !sessions[li] || !sessions[li].comps) return;

    if (isNaN(ii) || !sessions[li].comps[ii]) {
        sessions[li].comps.push({
            type: 'hw',
            name: event.data.name || 'BTVN',
            sourceId: String(event.data.id || '')
        });
        if (!contentLibrary.hw) contentLibrary.hw = [];
        contentLibrary.hw.push({id: event.data.id, ten: event.data.name || 'BTVN'});
        curriculumEditorInstance.render();
        curriculumEditorInstance.closeContentModal();
        return;
    }

    sessions[li].comps[ii].sourceId = String(event.data.id || sessions[li].comps[ii].sourceId || '');
    sessions[li].comps[ii].name = event.data.name || sessions[li].comps[ii].name || 'BTVN';
    curriculumEditorInstance.render();
});

function saveClassCurriculum(options) {
    const opts = (typeof options === 'boolean') ? { silent: options } : (options || {});
    const silent = !!opts.silent;

    let btn = document.querySelector('button[onclick="saveClassCurriculum()"]');
    let oldHtml = btn ? btn.innerHTML : '';
    if (btn && !silent) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    }

    return fetch('/admincp/center/lop-hoc/' + LHP_ID + '/curriculum', {
        method: 'POST',
        headers: {'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({subjects: classCurriculumSubjects})
    }).then(function(response) {
        return response.json().catch(function() { return {}; }).then(function(data) {
            if (!response.ok) throw new Error(data.message || 'Không thể lưu chương trình học.');

            return data;
        });
    }).then(function(data) {
        if (!data.success) throw new Error(data.message || 'Không thể lưu chương trình học.');
        if (btn && !silent) btn.innerHTML = '<i class="fa fa-check"></i> Đã lưu';
        if (!silent) {
            showClassCurriculumToast('Đã lưu chương trình học và tài liệu.', 'success');
        }
        loadCurriculum();
        if (btn && !silent) {
            setTimeout(function() {
                btn.disabled = false;
                btn.innerHTML = oldHtml;
            }, 1000);
        }
        return data;
    }).catch(function(err) {
        console.error(err);
        showClassCurriculumToast(err.message || 'Không thể lưu chương trình học.', 'error');
        if (btn && !silent) {
            btn.disabled = false;
            btn.innerHTML = oldHtml;
        }
        throw err;
    });
}

function showClassCurriculumToast(message, type) {
    if (window.toastr && typeof window.toastr[type] === 'function') {
        window.toastr[type](message);

        const toastContainer = document.getElementById('toast-container');
        if (toastContainer) {
            toastContainer.style.setProperty('z-index', '10100', 'important');
        }

        return;
    }

    let toast = document.getElementById('classCurriculumToast');

    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'classCurriculumToast';
        toast.style.cssText = 'position:fixed;right:20px;top:20px;z-index:10100;max-width:360px;padding:11px 16px;border-radius:8px;color:#fff;font-size:14px;font-weight:600;box-shadow:0 8px 24px rgba(15,23,42,.18);transition:opacity .2s ease;';
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.style.background = type === 'error' ? '#dc2626' : '#16a34a';
    toast.style.opacity = '1';
    toast.style.display = 'block';

    clearTimeout(showClassCurriculumToast.hideTimer);
    showClassCurriculumToast.hideTimer = setTimeout(function() {
        toast.style.opacity = '0';
        setTimeout(function() { toast.style.display = 'none'; }, 200);
    }, 3000);
}

function escHtml(str) {
    return window.CurriculumEditor.escHtml(str);
}

function escAttr(str) {
    return window.CurriculumEditor.escAttr(str);
}

$(document).on('click', '.btn-edit-manual-session', function () {
    const form = document.getElementById('manualSessionEditForm');
    const mode = this.dataset.mode;
    const sessionId = this.dataset.id;

    form.action = '{{ url('/admincp/center/lop-hoc/' . $lhp->id . '/sessions') }}/' + mode + '/' + sessionId;
    form.dataset.sessionId = sessionId;
    form.dataset.sessionMode = mode;
    form.querySelector('[name="email_gv"]').value = '{{ $defaultTeacherEmail }}';
    form.querySelector('[name="allow_schedule_conflicts"]').value = '0';
    document.getElementById('manual_edit_mode').value = mode;
    if (window.CenterFormDate) {
        window.CenterFormDate.init();
    }
    const editDateInput = document.getElementById('manual_edit_date');
    if (editDateInput) {
        editDateInput.value = this.dataset.date || '';
        if (window.CenterFormDate && window.CenterFormDate.sync) {
            window.CenterFormDate.sync(editDateInput);
        }
    }
    document.getElementById('manual_edit_start').value = this.dataset.start;
    document.getElementById('manual_edit_end').value = this.dataset.end;
    document.getElementById('manual_edit_room').value = this.dataset.room || '';
    if (document.getElementById('manual_edit_meeting_url')) {
        document.getElementById('manual_edit_meeting_url').value = this.dataset.meetingUrl || '';
    }
    if (document.getElementById('manual_edit_noi_dung')) {
        document.getElementById('manual_edit_noi_dung').value = this.dataset.noiDung || '';
    }
    if (document.getElementById('manual_edit_is_bu')) {
        document.getElementById('manual_edit_is_bu').value = this.dataset.isBu === '1' ? '1' : '0';
    }

    const platform = this.dataset.meetingPlatform || '{{ $zoomRoomType }}';
    const platformRadios = form.querySelectorAll('input[name="meeting_platform"]');
    platformRadios.forEach(function (radio) {
        radio.checked = radio.value === platform;
        const pill = radio.closest('.custom-radio-pill');
        if (pill) {
            pill.classList.toggle('is-active', radio.checked);
        }
    });

    const isOnline = (mode === '{{ $onlineMode }}' || mode === 'online');
    const onlinePlatformGroup = document.getElementById('manual_edit_online_platform_group');
    const onlineLinkGroup = document.getElementById('manual_edit_online_link_group');
    if (onlinePlatformGroup) onlinePlatformGroup.style.display = isOnline ? '' : 'none';
    if (onlineLinkGroup) onlineLinkGroup.style.display = isOnline ? '' : 'none';
    const roomGroup = document.getElementById('manual_edit_room_group');
    if (roomGroup) {
        roomGroup.style.display = (!isOnline) ? '' : 'none';
    }
    const modalTitle = form.querySelector('.modal-title');
    if (modalTitle) {
        modalTitle.innerHTML = '<i class="fa fa-pencil-square-o" style="color:#2563eb"></i> ' +
            (isOnline ? 'Sửa buổi học trực tuyến' : 'Sửa buổi học');
    }
    const contentLabel = document.getElementById('manual_edit_content_label');
    const contentInput = document.getElementById('manual_edit_noi_dung');
    if (contentLabel) {
        contentLabel.textContent = isOnline ? 'Tên buổi học trực tuyến' : 'Nội dung buổi học / Ghi chú';
    }
    if (contentInput) {
        contentInput.placeholder = isOnline ? 'Ví dụ: Ôn tập cuối khóa' : 'Nội dung bài học hoặc ghi chú bù';
    }
    const extraNote = document.getElementById('manual_edit_extra_note');
    if (extraNote) {
        extraNote.style.display = this.dataset.isBu === '1' ? 'flex' : 'none';
    }

    if (window.CenterFormSelect) {
        window.CenterFormSelect.initialize();
    }

    openClassStudentModal('#manualSessionModal');
});

window.handleCurriculumPendingSaveClick = function (btn, e) {
    if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }

    if (!btn || btn.disabled) return;

    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang lưu...';

    saveClassCurriculum().catch(function () {}).finally(function () {
        if (document.body.contains(btn)) {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });
};

window.handleCurriculumAddLiveClick = function (btn, e) {
    if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }

    const sessionTitle = (btn && btn.dataset && btn.dataset.sessionTitle) ? btn.dataset.sessionTitle : '';
    const sessionDate = (btn && btn.dataset && btn.dataset.sessionDate) ? btn.dataset.sessionDate : '';
    const subjectIdx = (btn && btn.dataset && btn.dataset.subjectIdx !== undefined) ? parseInt(btn.dataset.subjectIdx, 10) : null;
    const sessionIdx = (btn && btn.dataset && btn.dataset.sessionIdx !== undefined) ? parseInt(btn.dataset.sessionIdx, 10) : null;

    window.activeCurriculumTarget = (subjectIdx !== null && sessionIdx !== null && !isNaN(subjectIdx) && !isNaN(sessionIdx))
        ? { subjectIdx: subjectIdx, sessionIdx: sessionIdx, sessionTitle: sessionTitle }
        : null;

    openCreateSessionModal();

    const isBuInput = document.querySelector('#createSessionForm [name="is_bu"]');
    if (isBuInput) {
        isBuInput.value = (!btn || !btn.dataset || btn.dataset.isBu !== '0') ? '1' : '0';
    }

    const targetBadge = document.getElementById('create_session_target_badge');
    if (targetBadge) {
        const titleSpan = targetBadge.querySelector('.js-target-session-title');
        if (titleSpan) {
            titleSpan.textContent = sessionTitle || ('Buổi ' + ((sessionIdx !== null ? sessionIdx : 0) + 1));
        }
        targetBadge.style.display = 'flex';
    }

    const dateMatch = sessionTitle.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
    if (sessionDate || dateMatch) {
        const formattedDate = sessionDate
            || `${dateMatch[3]}-${dateMatch[2].padStart(2, '0')}-${dateMatch[1].padStart(2, '0')}`;
        const dateInput = document.getElementById('create_session_date');
        if (dateInput) {
            dateInput.value = formattedDate;
            if (window.CenterFormDate && window.CenterFormDate.sync) {
                window.CenterFormDate.sync(dateInput);
            }
        }
    }

    const timeMatch = sessionTitle.match(/(\d{1,2}):(\d{2})(?::(\d{2}))?/);
    if (timeMatch) {
        const startH = timeMatch[1].padStart(2, '0');
        const startM = timeMatch[2];
        const startInput = document.getElementById('create_session_start');
        if (startInput) {
            startInput.value = `${startH}:${startM}`;
        }
        let endH = parseInt(startH, 10) + 1;
        let endM = parseInt(startM, 10) + 30;
        if (endM >= 60) {
            endH += 1;
            endM -= 60;
        }
        const endInput = document.getElementById('create_session_end');
        if (endInput) {
            endInput.value = `${String(endH % 24).padStart(2, '0')}:${String(endM).padStart(2, '0')}`;
        }
    }

    const noiDungInput = document.getElementById('create_session_noi_dung');
    if (noiDungInput) {
        noiDungInput.value = '';
    }
};

$(document).on('click', '.js-curriculum-add-live-btn', function (e) {
    if (window.handleCurriculumAddLiveClick) {
        window.handleCurriculumAddLiveClick(this, e);
    }
});

</script>

@endsection

@include('trungtam.partials.question_modal')

@extends('trungtam.center_admin_master')
@section('title', 'Video Library')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
@php
    $sc = $storageCounts ?? [];
    $total = array_sum($sc);
    $activeStorage = (string)request('storage_type', $filters['storage_type'] ?? '');
    $subjectOptions = collect($subjects ?? [])->map(function ($subject) {
        return [
            'value' => (string)$subject->id,
            'label' => $subject->ten_monhoc,
        ];
    })->all();
    $categoryOptions = collect($allCategories ?? [])->map(function ($category) {
        return [
            'value' => (string)$category->id,
            'label' => $category->ten,
        ];
    })->all();
    $sortOptions = [
        ['value' => 'created_at', 'label' => 'Mới nhất'],
        ['value' => 'ten', 'label' => 'Tên A-Z'],
        ['value' => 'view_count', 'label' => 'Lượt xem'],
        ['value' => 'duration_seconds', 'label' => 'Thời lượng'],
    ];
    $statusOptions = [
        ['value' => '1', 'label' => 'Hoạt động'],
        ['value' => '0', 'label' => 'Tạm ẩn'],
    ];
    $statCards = [
        [
            'count' => $total,
            'label' => 'Tổng video',
            'icon' => 'fa-film',
            'type' => 'primary',
            'url' => route('ad.center.video_library'),
        ],
        [
            'count' => $sc['r2_protected'] ?? 0,
            'label' => 'R2 Protected',
            'icon' => 'fa-lock',
            'type' => 'danger',
            'url' => route('ad.center.video_library', ['storage_type' => 'r2_protected']),
        ],
        [
            'count' => $sc['google_drive'] ?? 0,
            'label' => 'Google Drive',
            'icon' => 'fa-cloud',
            'type' => 'success',
            'url' => route('ad.center.video_library', ['storage_type' => 'google_drive']),
        ],
        [
            'count' => $sc['public'] ?? 0,
            'label' => 'Public',
            'icon' => 'fa-globe',
            'type' => 'info',
            'url' => route('ad.center.video_library', ['storage_type' => 'public']),
        ],
    ];
@endphp
<style>
.vl-tabs{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;align-items:center}
.vl-tab{padding:12px 28px;border-radius:5px;background:#f1f5f9;color:#475569;text-decoration:none;font-size:14px;font-weight:800;transition:transform .15s,box-shadow .15s,background .15s,color .15s;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px;letter-spacing:.2px;font-family:Inter,system-ui,sans-serif;box-sizing:border-box}
.vl-tab:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.06);background:#e2e8f0;color:#1e293b;text-decoration:none}
.vl-tab.active{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color)) !important;color:#fff !important;box-shadow:0 4px 14px rgba(var(--primary-rgb),.25)}
.vl-tab.active:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(var(--primary-rgb),.4);color:#fff !important}
.vl-btn-add{background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.35);padding:11px 22px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s ease;display:inline-flex;align-items:center;gap:8px;flex-shrink:0;box-shadow:0 4px 12px rgba(0,0,0,.1);font-family:Inter,system-ui,sans-serif}
.vl-btn-add:hover{background:rgba(255,255,255,.32);transform:translateY(-1px);box-shadow:0 6px 16px rgba(0,0,0,.15)}
#vlResultsContainer.is-loading{opacity:.55;pointer-events:none}
.vl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px}
.vl-card{background:#fff;border-radius:5px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:transform .2s,box-shadow .2s;border:1px solid #f1f5f9}
.vl-card:hover{transform:translateY(-3px);box-shadow:0 8px 30px rgba(0,0,0,.1)}
.vl-thumb{position:relative;height:175px;background:linear-gradient(135deg,#1e1b4b,#312e81);display:flex;align-items:center;justify-content:center;overflow:hidden}
.vl-thumb img{width:100%;height:100%;object-fit:cover}
.vl-thumb .play-icon{width:50px;height:50px;background:rgba(255,255,255,.9);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--primary-color);cursor:pointer;transition:transform .2s}
.vl-thumb:hover .play-icon{transform:scale(1.15)}
.vl-dur{position:absolute;bottom:8px;right:8px;background:rgba(0,0,0,.8);color:#fff;padding:2px 8px;border-radius:5px;font-size:11px;font-weight:600}
.vl-badge{position:absolute;top:8px;left:8px;padding:3px 10px;border-radius:5px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
.vl-badge.r2{background:rgba(239,68,68,.9);color:#fff}
.vl-badge.drive{background:rgba(34,197,94,.9);color:#fff}
.vl-badge.pub{background:rgba(59,130,246,.9);color:#fff}
.vl-info{padding:14px 16px}
.vl-info h3{margin:0 0 6px;font-size:14px;font-weight:700;color:#1e293b;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.vl-duration-info{display:inline-flex;align-items:center;gap:6px;margin:0 0 9px;padding:5px 9px;border-radius:6px;background:#f1f5f9;color:#475569;font-size:12px;font-weight:700}
.vl-duration-info i{color:#64748b}
.vl-meta{font-size:11px;color:#94a3b8;display:flex;gap:10px;flex-wrap:wrap;margin-bottom:10px}
.vl-actions{display:flex;gap:8px}
.vl-actions a,.vl-actions button{width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border:none;cursor:pointer;font-size:14px;transition:all .15s ease;outline:none !important;box-shadow:none;-webkit-tap-highlight-color:transparent}
.vl-actions a:focus,.vl-actions a:focus-visible,.vl-actions a:active,.vl-actions button:focus,.vl-actions button:focus-visible,.vl-actions button:active{outline:none !important;box-shadow:none !important}
.vl-thumb.js-preview,.vl-card .js-preview{-webkit-tap-highlight-color:transparent;outline:none}
.vl-act-view{background:rgba(8, 145, 178, 0.08);color:#0891b2}
.vl-act-view:hover{background:rgba(8, 145, 178, 0.15);color:#0e7490;transform:translateY(-1px)}
.vl-act-edit{background:#fef3c7;color:#d97706}
.vl-act-edit:hover{background:#fde68a !important;color:#b45309 !important;transform:translateY(-1px)}
.vl-act-del{background:#fef2f2;color:#ef4444}
.vl-act-del:hover{background:#fee2e2 !important;color:#b91c1c !important;transform:translateY(-1px)}
.vl-usage-list{list-style:none;padding:0;margin:12px 0 0}
.vl-usage-list li{padding:8px 14px;background:#f8fafc;border-radius:5px;margin-bottom:6px;font-size:13px;display:flex;align-items:center;gap:8px}
.vl-usage-list li .u-badge{padding:2px 8px;border-radius:5px;font-size:10px;font-weight:700;text-transform:uppercase}
.vl-usage-list li .u-badge.lesson{background:#dbeafe;color:#1d4ed8}
.vl-usage-list li .u-badge.quiz{background:#fef3c7;color:#92400e}
.vl-usage-list li .u-badge.homework{background:#fce7f3;color:#9d174d}
.vl-ver-timeline{margin:16px 0;padding:0;list-style:none}
.vl-ver-item{position:relative;padding:14px 16px 14px 36px;background:#f8fafc;border-radius:5px;margin-bottom:8px;border:2px solid transparent;transition:all .2s}
.vl-ver-item.current{border-color:var(--primary-color);background:rgba(var(--primary-rgb),0.05)}
.vl-ver-item::before{content:'';position:absolute;left:14px;top:20px;width:10px;height:10px;border-radius:50%;background:#cbd5e1}
.vl-ver-item.current::before{background:var(--primary-color)}
.vl-ver-item .ver-head{display:flex;align-items:center;gap:8px;margin-bottom:4px}
.vl-ver-item .ver-num{font-weight:800;font-size:13px;color:#1e293b}
.vl-ver-item .ver-date{font-size:11px;color:#94a3b8}
.vl-ver-item .ver-current-badge{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));color:#fff;font-size:9px;font-weight:700;padding:2px 8px;border-radius:5px;text-transform:uppercase;letter-spacing:.3px}
.vl-ver-item .ver-meta{font-size:11px;color:#64748b;display:flex;gap:10px;flex-wrap:wrap}
.vl-ver-item .ver-actions{margin-top:6px;display:flex;gap:6px}
.vl-ver-item .ver-actions button{padding:4px 10px;border-radius:5px;font-size:11px;font-weight:600;border:none;cursor:pointer;transition:all .15s}
.vl-tab-bar{display:flex;gap:0;border-bottom:2px solid #e2e8f0;margin-bottom:0;flex-shrink:0;padding:0 24px}
.vl-tab-bar button{padding:10px 20px;border:none;background:none;font-size:13px;font-weight:600;color:#94a3b8;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s}
.vl-tab-bar button.active{color:var(--primary-color);border-bottom-color:var(--primary-color)}
.vl-toast-container{position:fixed;top:24px;right:24px;z-index:200000;display:flex;flex-direction:column;gap:10px;pointer-events:none}
.vl-toast{pointer-events:auto;min-width:320px;max-width:440px;padding:14px 20px 14px 16px;border-radius:5px;font-size:13px;font-weight:600;color:#fff;display:flex;align-items:flex-start;gap:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);animation:vlToastIn .4s cubic-bezier(.21,1.02,.73,1);backdrop-filter:blur(12px);position:relative;overflow:hidden}
.vl-toast.hiding{animation:vlToastOut .35s ease forwards}
.vl-toast::after{content:'';position:absolute;bottom:0;left:0;height:3px;background:rgba(255,255,255,.35);animation:vlToastTimer var(--toast-dur,4s) linear forwards;border-radius:0 0 5px 5px}
.vl-toast .t-icon{font-size:20px;flex-shrink:0;margin-top:1px}
.vl-toast .t-body{flex:1;line-height:1.45}
.vl-toast .t-title{font-weight:800;font-size:13px;margin-bottom:2px}
.vl-toast .t-msg{font-weight:500;font-size:12px;opacity:.92}
.vl-toast .t-close{background:none;border:none;color:rgba(255,255,255,.7);font-size:16px;cursor:pointer;padding:2px 4px;border-radius:5px;flex-shrink:0;margin-top:-2px}
.vl-toast .t-close:hover{color:#fff;background:rgba(255,255,255,.15)}
.vl-toast.success{background:linear-gradient(135deg,#059669,#10b981)}
.vl-toast.error{background:linear-gradient(135deg,#dc2626,#ef4444)}
.vl-toast.warning{background:linear-gradient(135deg,#d97706,#f59e0b)}
.vl-toast.info{background:linear-gradient(135deg,#2563eb,#3b82f6)}
@keyframes vlToastIn{from{opacity:0;transform:translateX(80px) scale(.95)}to{opacity:1;transform:translateX(0) scale(1)}}
@keyframes vlToastOut{to{opacity:0;transform:translateX(80px) scale(.95)}}
@keyframes vlToastTimer{from{width:100%}to{width:0}}
@keyframes vlSpin{to{transform:rotate(360deg)}}
.vl-empty{text-align:center;padding:60px 20px;color:#94a3b8}
.vl-empty i{font-size:48px;margin-bottom:12px;display:block;opacity:.4}
.vl-modal-overlay{display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,.6);z-index:99999}
.vl-modal{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:16px;width:92%;max-width:780px;max-height:90vh;overflow:hidden;display:none;flex-direction:column;box-shadow:0 25px 60px rgba(0,0,0,.3);z-index:100000}
.vl-modal[style*="display: none"], .vl-modal[style*="display:none"] {display:none!important}
.vl-modal-head{padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-shrink:0}
.vl-modal-head h2{margin:0;font-size:18px;font-weight:700;color:#1e293b}
.vl-modal-close{background:none;border:none;font-size:20px;color:#94a3b8;cursor:pointer;padding:4px 8px;border-radius:5px}
.vl-modal-close:hover{background:#f1f5f9;color:#1e293b}
.vl-modal-body{padding:24px;overflow-y:auto;flex:1;min-height:0}
.vl-field{margin-bottom:16px}
.vl-field label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px}
.vl-field input,.vl-field textarea,.vl-field select{width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:5px;font-size:13px;transition:border .2s;box-sizing:border-box}
@media (min-width:768px){#vlFilterForm .center-filter-fields > .vl-filter-subject{flex:0 1 230px!important;max-width:250px!important}}
.vl-modal .vl-field{overflow:visible}
.vl-modal .center-form-select,.vl-modal .center-form-file{width:100%;max-width:100%}
.vl-modal .center-form-file{
    height:42px;
    min-height:42px;
    padding:4px 10px 4px 6px;
    border:2px solid #e2e8f0;
    border-radius:5px;
    background:#fff;
    box-sizing:border-box;
}
.vl-modal .center-form-file:focus-within{border-color:var(--primary-color)}
.vl-modal .center-form-file__btn{padding:6px 12px;height:28px}
.vl-modal .center-form-select.is-open{z-index:30}
.vl-field input:focus,.vl-field textarea:focus,.vl-field select:focus{outline:none;border-color:var(--primary-color)}
.vl-dropzone{border:2px dashed #cbd5e1;border-radius:5px;padding:36px 20px;text-align:center;cursor:pointer;transition:all .2s;background:#fafbff}
.vl-dropzone:hover,.vl-dropzone.drag-over{border-color:var(--primary-color);background:rgba(var(--primary-rgb),0.03)}
.vl-dropzone i{font-size:36px;color:var(--primary-color);margin-bottom:8px}
.vl-dropzone p{margin:4px 0 0;font-size:13px;color:#64748b}
.vl-dropzone .formats{font-size:11px;color:#94a3b8;margin-top:6px}
.vl-file-info{display:none;background:#f8fafc;border-radius:5px;padding:12px 16px;margin-top:10px;font-size:12px;color:#334155}
.vl-storage-note{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:5px;padding:10px 14px;font-size:12px;color:#166534;margin-bottom:16px}
.vl-nav{display:flex;gap:6px;margin-bottom:20px;background:#f1f5f9;border-radius:12px;padding:6px;overflow-x:auto;flex-wrap:nowrap;scrollbar-width:none;-ms-overflow-style:none;box-sizing:border-box}
.vl-nav::-webkit-scrollbar{display:none}
.vl-nav a{padding:9px 18px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none!important;color:#475569;transition:all .2s ease;white-space:nowrap;display:inline-flex;align-items:center;gap:8px}
.vl-nav a:hover{background:#e2e8f0;color:#1e293b;text-decoration:none!important}
.vl-nav a.active{background:#ffffff!important;color:var(--primary-color, #1E3A8A)!important;font-weight:700!important;box-shadow:0 4px 12px rgba(15,23,42,.08)!important}
.vl-nav a.active i{color:var(--primary-color, #1E3A8A)!important}
.vl-nav a.vl-nav-all{margin-left:auto;color:#64748b}
.vl-nav a.vl-nav-all:hover{color:#1e293b}
.vl-nav a.vl-nav-all.active{color:var(--primary-color, #1E3A8A)}
.vl-progress{display:none;margin-top:12px;background:#f1f5f9;border-radius:5px;overflow:hidden;position:relative;height:32px}
.vl-progress-bar{height:100%;background:linear-gradient(90deg,var(--primary-dark),var(--primary-color),var(--primary-light));border-radius:5px;transition:width .3s;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;min-width:40px}
.vl-progress-text{font-size:11px;color:#64748b;margin-top:4px;text-align:center}
.vl-detect-row{display:none;gap:16px;align-items:center;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:5px;padding:12px 16px;margin-top:10px}
.vl-detect-row .det-item{display:flex;align-items:center;gap:6px;font-size:12px;color:#166534;font-weight:600}
.vl-storage-note.warn{background:#fffbeb;border-color:#fde68a;color:#92400e}
.vl-storage-note.info{background:#eff6ff;border-color:#bfdbfe;color:#1e40af}
.vl-row{display:flex;gap:12px;align-items:flex-start}
.vl-row .vl-field{flex:1;min-width:0}
.vl-row .vl-field input[type=text],
.vl-row .vl-field input[type=number]{
    height:42px;
    min-height:42px;
    line-height:20px;
}
.vl-row .vl-field textarea{
    min-height:78px;
    line-height:20px;
    resize:vertical;
    overflow-y:auto;
    word-break:break-word;
    overflow-wrap:break-word;
    white-space:pre-wrap;
}
.vl-modal-foot{padding:16px 24px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;gap:10px;flex-shrink:0;background:#fff;position:relative;z-index:2}
#formStep, #uploadForm {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    min-height: 0 !important;
    overflow: hidden !important;
    margin: 0 !important;
}
#formStep[style*="display: none"], #formStep[style*="display:none"] {
    display: none !important;
}
#editFormWrap {display:flex;flex-direction:column;flex:1;min-height:0;overflow:hidden}
.vl-modal .vl-modal-foot button{padding:10px 24px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all .15s}
:is(#uploadModal,#editModal) .vl-upload-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 24px;border-bottom:1px solid #eef2f7;flex-shrink:0}
:is(#uploadModal,#editModal) .vl-upload-toolbar h2{margin:0;font-size:14px;font-weight:700;color:#334155}
:is(#uploadModal,#editModal) .vl-field{min-width:0}
:is(#uploadModal,#editModal) input,:is(#uploadModal,#editModal) textarea,:is(#uploadModal,#editModal) button{font-family:inherit}
:is(#uploadModal,#editModal) .vl-field > input:not([type="file"]),:is(#uploadModal,#editModal) .vl-field > textarea{
    border:1px solid #cbd5e1;
    border-radius:10px;
    background:#fff;
    color:#334155;
    font-size:13px;
    font-weight:600;
    line-height:20px;
    padding:10px 14px;
    box-shadow:none;
}
:is(#uploadModal,#editModal) .vl-field > input:not([type="file"]){height:42px}
:is(#uploadModal,#editModal) .vl-field > textarea{min-height:90px}
:is(#uploadModal,#editModal) .vl-field > input:focus:not(.is-invalid),:is(#uploadModal,#editModal) .vl-field > textarea:focus:not(.is-invalid){
    border-color:#94a3b8!important;
    box-shadow:0 0 0 3px rgba(148,163,184,.15)!important;
    outline:none;
}
:is(#uploadModal,#editModal) .center-ss__search-input{height:34px;min-height:34px;padding:0 10px 0 30px;font-family:inherit;font-weight:500;border:1px solid #cbd5e1;border-radius:8px}
:is(#uploadModal,#editModal) .center-ss__search-input:focus{border-color:#94a3b8!important;box-shadow:none!important}
:is(#uploadModal,#editModal) .center-form-select,:is(#uploadModal,#editModal) .center-form-file{width:100%;max-width:100%}
:is(#uploadModal,#editModal) .vl-row{min-width:0}
:is(#uploadModal,#editModal) .vl-dropzone{display:block;width:100%;background:#f8fafc;font-family:inherit;margin-bottom:10px}
:is(#uploadModal,#editModal) .vl-pick-card{font-family:inherit;min-width:0}
:is(#uploadModal,#editModal) .vl-pick-card:focus-visible,:is(#uploadModal,#editModal) .vl-dropzone:focus-visible{outline:3px solid var(--primary-color);outline-offset:3px}
:is(#uploadModal,#editModal) .vl-pick-card .pick-icon{margin-top:12px}
:is(#uploadModal,#editModal) .vl-file-info{overflow-wrap:anywhere}
:is(#uploadModal,#editModal) .vl-storage-note{line-height:1.6}
:is(#uploadModal,#editModal) .vl-storage-note.success{background:#f0fdf4;color:#166534}
@media(max-width:767px){
    :is(#uploadModal,#editModal) .vl-row{flex-direction:column;gap:0}
    :is(#uploadModal,#editModal) .vl-row .vl-field{width:100%}
    :is(#uploadModal,#editModal) .vl-modal-body{padding:16px}
    :is(#uploadModal,#editModal) .vl-upload-toolbar{padding:12px 16px;flex-wrap:wrap}
    :is(#uploadModal,#editModal) .vl-modal-foot{padding:12px 16px}
    :is(#uploadModal,#editModal) .vl-modal-foot .center-form-button{flex:1;min-width:0}
    :is(#uploadModal,#editModal) .vl-detect-row{flex-wrap:wrap}
}
.vl-btn-cancel{background:#f1f5f9!important;color:#475569!important;border:1px solid #cbd5e1!important;border-radius:10px!important;padding:9px 22px!important;font-size:13px!important;font-weight:600!important;cursor:pointer!important;transition:all .2s ease!important;box-shadow:none!important;outline:none!important}
.vl-btn-cancel:hover{background:#e2e8f0!important;color:#0f172a!important}
.vl-btn-submit{background:var(--primary-color, #1E3A8A);color:#fff}
.vl-btn-submit:hover{background:var(--primary-dark, #172554);box-shadow:0 4px 15px rgba(var(--primary-rgb),.4)}
.vl-preview-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:200000;align-items:center;justify-content:center}
.vl-preview-overlay.show{display:flex}
.vl-preview-overlay video,.vl-preview-overlay iframe{max-width:90%;max-height:80vh;border-radius:5px}
#previewContent{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;width:100%;height:100%;padding:4vh 4vw;box-sizing:border-box}
#previewContent video,#previewContent iframe{display:block;max-width:100%;max-height:100%;object-fit:contain;margin:0 auto}
.vl-preview-duration{position:absolute;bottom:18px;left:50%;transform:translateX(-50%);z-index:10001;padding:7px 12px;border-radius:20px;background:rgba(15,23,42,.82);color:#fff;font-size:12px;font-weight:700;white-space:nowrap}
.vl-preview-duration[hidden]{display:none}
.vl-preview-close{position:absolute;top:20px;right:30px;color:#fff;font-size:28px;cursor:pointer;z-index:10000}
.vl-picker{padding:28px 24px 20px;text-align:center;max-height:85vh;overflow-y:auto}
.vl-picker h2{font-size:20px;font-weight:800;color:#1e293b;margin:0 0 6px}
.vl-picker p{color:#64748b;font-size:13px;margin:0 0 24px}
.vl-picker-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.vl-pick-card{position:relative;border-radius:14px;padding:24px 16px 20px;cursor:pointer;transition:all .25s cubic-bezier(.4,0,.2,1);border:2px solid transparent;text-align:center;overflow:hidden}
.vl-pick-card::before{content:'';position:absolute;inset:0;border-radius:14px;opacity:.12;transition:opacity .25s;z-index:0}
.vl-pick-card>*{position:relative;z-index:1}
.vl-pick-card:hover{transform:translateY(-4px);box-shadow:0 12px 40px rgba(0,0,0,.12)}
.vl-pick-card .pick-icon{width:64px;height:64px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 12px;transition:transform .3s}
.vl-pick-card:hover .pick-icon{transform:scale(1.08)}
.vl-pick-card h3{font-size:15px;font-weight:800;margin:0 0 4px}
.vl-pick-card .pick-sub{font-size:11px;font-weight:600;letter-spacing:.3px;text-transform:uppercase;margin-bottom:10px}
.vl-pick-card .pick-desc{font-size:11.5px;line-height:1.5;color:#64748b;margin:0}
.vl-pick-card.pick-r2{background:linear-gradient(145deg,rgba(var(--primary-rgb),.03),rgba(var(--primary-rgb),.08))}
.vl-pick-card.pick-r2::before{background:linear-gradient(135deg,var(--primary-dark),var(--primary-light))}
.vl-pick-card.pick-r2:hover{border-color:var(--primary-light)}
.vl-pick-card.pick-r2 .pick-icon{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));color:#fff;box-shadow:0 8px 24px rgba(var(--primary-rgb),.3)}
.vl-pick-card.pick-r2 h3{color:var(--primary-dark)}
.vl-pick-card.pick-r2 .pick-sub{color:var(--primary-color)}
.vl-pick-badge{position:absolute;top:12px;right:12px;font-size:9px;font-weight:700;padding:3px 8px;border-radius:5px;text-transform:uppercase;letter-spacing:.5px}
.vl-pick-card.pick-r2 .vl-pick-badge{background:rgba(var(--primary-rgb),.1);color:var(--primary-dark)}
.vl-pick-card.pick-drive{background:linear-gradient(145deg,#f0fdf4,#dcfce7)}
.vl-pick-card.pick-drive::before{background:linear-gradient(135deg,#16a34a,#22c55e)}
.vl-pick-card.pick-drive:hover{border-color:#86efac}
.vl-pick-card.pick-drive .pick-icon{background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff;box-shadow:0 8px 24px rgba(22,163,74,.3)}
.vl-pick-card.pick-drive h3{color:#15803d}
.vl-pick-card.pick-drive .pick-sub{color:#16a34a}
.vl-pick-card.pick-public{background:linear-gradient(145deg,#eff6ff,#dbeafe)}
.vl-pick-card.pick-public::before{background:linear-gradient(135deg,#2563eb,#3b82f6)}
.vl-pick-card.pick-public:hover{border-color:#93c5fd}
.vl-pick-card.pick-public .pick-icon{background:linear-gradient(135deg,#2563eb,#3b82f6);color:#fff;box-shadow:0 8px 24px rgba(37,99,235,.3)}
.vl-pick-card.pick-public h3{color:#1d4ed8}
.vl-pick-card.pick-public .pick-sub{color:#2563eb}
.vl-back-btn{display:inline-flex;align-items:center;gap:6px;background:#f1f5f9;border:1px solid #cbd5e1;color:#475569;font-size:12px;font-weight:600;cursor:pointer;padding:6px 12px;border-radius:8px;transition:all .15s;white-space:nowrap!important;flex-shrink:0!important;margin-right:8px}
.vl-back-btn:hover{background:#e2e8f0;color:#1e293b}
@media (max-width: 640px) {
    .vl-picker { padding: 20px 16px; }
    .vl-picker h2 { font-size: 18px; }
    .vl-picker p { font-size: 12px; margin-bottom: 18px; }
    .vl-picker-grid { grid-template-columns: 1fr !important; gap: 12px !important; }
    .vl-pick-card { padding: 16px 14px !important; text-align: left !important; display: flex !important; flex-direction: column !important; align-items: flex-start !important; }
    .vl-pick-card .pick-icon { width: 48px !important; height: 48px !important; font-size: 22px !important; margin: 0 0 10px !important; }
}
#videoLibraryConfirm-body{white-space:pre-line}
#editModal .vl-tab-bar{flex-shrink:0}
#editModal .vl-tab-bar button{font-family:inherit}
#editModal .vl-version-toolbar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:12px}
.vl-duration-repair{padding:20px;min-height:0;overflow:auto;font-size:13px;color:#64748b;line-height:1.6}
.vl-duration-repair p{margin:0 0 14px}
.vl-duration-repair__status{display:grid;gap:8px;padding:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px}
.vl-duration-repair__status strong{color:#334155}
.vl-duration-repair progress{width:100%;height:8px;accent-color:var(--primary-color,#1E3A8A)}
.vl-duration-repair__results {
    margin-top: 16px;
    max-height: 280px;
    max-height: clamp(96px, 36dvh, 280px);
    overflow: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
}
.vl-duration-repair__results:focus-visible {
    outline: 2px solid var(--primary-color, #1E3A8A);
    outline-offset: 2px;
}
.vl-duration-repair table{width:100%;border-collapse:collapse;font-size:12px}
.vl-duration-repair th,.vl-duration-repair td{padding:9px 12px;text-align:left;border-bottom:1px solid #eef2f7;overflow-wrap:anywhere}
.vl-duration-repair th{background:#f8fafc;position:sticky;top:0;color:#475569}
#durationRepairModal [hidden]{display:none!important}
</style>

<div class="center-management-responsive">

<div class="vl-toast-container" id="toastContainer"></div>

@if(session('flash_message'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    vlToast('{{ session("flash_level","success") }}', '{{ session("flash_message") }}');
});
</script>
@endif

<div class="vl-nav">
    <a href="/admincp/center/video-library" class="active">🎬 Video</a>
    <a href="/admincp/center/bai-giang?loai=audio">🎵 Audio</a>
    <a href="/admincp/center/bai-giang?loai=scorm">📦 SCORM</a>
    <a href="/admincp/center/bai-giang?loai=xapi">🔗 xAPI</a>
    <a href="/admincp/center/bai-giang" style="margin-left:auto;color:#94a3b8"><i class="fa fa-th-list"></i> Tất cả</a>
</div>
<x-center.page-header
    title="Video Library"
    description="Quản lý tư liệu video bài giảng — Upload, phân loại và preview."
    icon="fa-video-camera"
>
    <x-slot:actions>
        <button type="button" class="center-page-header-btn" onclick="openDurationRepair()"><i class="fa fa-clock-o" aria-hidden="true"></i> Bổ sung thời lượng video</button>
        <button type="button" class="center-page-header-btn" onclick="openUploadModal()"><i class="fa fa-plus" aria-hidden="true"></i> Thêm Video</button>
    </x-slot:actions>
</x-center.page-header>

<x-center.stat-cards :items="$statCards" />

@if(!($googleDriveStatus['authorized'] ?? false))
<div style="margin:18px 0;padding:14px 16px;border:1px solid #fde68a;background:#fffbeb;color:#92400e;border-radius:12px;display:flex;align-items:center;gap:12px;justify-content:space-between;flex-wrap:wrap">
    <div>
        <strong><i class="fa fa-exclamation-triangle"></i> {{ $googleDriveStatus['error_title'] }}</strong>
        <div style="font-size:13px;margin-top:4px;color:#b45309">{{ $googleDriveStatus['message'] ?? 'Google Drive chưa được ủy quyền.' }}</div>
        <div style="font-size:12px;margin-top:4px;color:#78350f">{{ $googleDriveStatus['error_help'] }}</div>
    </div>
    @if($googleDriveStatus['can_reauthorize'])
    <a href="{{ $googleDriveStatus['auth_url'] ?? url('google-drive-authorize') }}" style="background:#f59e0b;color:#fff;padding:9px 14px;border-radius:9px;text-decoration:none;font-weight:700">
        <i class="fa fa-google"></i> Kết nối Google Drive (OAuth)
    </a>
    @endif
</div>
@elseif(($googleDriveStatus['auth_mode'] ?? '') === 'service_account')
<div style="margin:18px 0;padding:10px 14px;border:1px solid #bbf7d0;background:#f0fdf4;color:#166534;border-radius:10px;display:flex;align-items:center;gap:10px;font-size:13px">
    <i class="fa fa-check-circle" style="color:#16a34a;font-size:16px"></i>
    <span><strong>Google Drive:</strong> Đã kết nối qua Service Account (<code>{{ $googleDriveStatus['service_account_email'] }}</code>).</span>
</div>
@elseif(($googleDriveStatus['auth_mode'] ?? '') === 'oauth2')
<div style="margin:18px 0;padding:12px 16px;border:1px solid #bbf7d0;background:#f0fdf4;color:#166534;border-radius:12px;display:flex;align-items:center;gap:12px;justify-content:space-between;flex-wrap:wrap;font-size:13px">
    <div style="display:flex;align-items:center;gap:10px">
        <i class="fa fa-check-circle" style="color:#16a34a;font-size:20px"></i>
        <div>
            <div style="font-weight:700">Google Drive: Đã kết nối tài khoản {{ $googleDriveStatus['account_email'] ?? 'Google' }} @if(!empty($googleDriveStatus['account_name']))({{ $googleDriveStatus['account_name'] }})@endif</div>
            <div style="font-size:12px;color:#15803d;margin-top:2px">
                Trạng thái: Hoạt động • Xác thực: OAuth2 (Trưởng dự án)
                @if(!empty($googleDriveStatus['folder_id']))
                    • Thư mục: <code>{{ $googleDriveStatus['folder_name'] ?? $googleDriveStatus['folder_id'] }}</code>
                @endif
            </div>
        </div>
    </div>
    <div style="display:flex;gap:8px;align-items:center">
        <button type="button" onclick="checkDriveConnectionLive()" class="btn btn-sm btn-outline-success" style="font-size:12px;padding:6px 12px;border-radius:6px;background:#fff;cursor:pointer;border:1px solid #16a34a;color:#16a34a;font-weight:600">
            <i class="fa fa-refresh"></i> Kiểm tra kết nối
        </button>
        <a href="{{ $googleDriveStatus['auth_url'] ?? url('google-drive-authorize') }}" style="background:#fff;color:#334155;border:1px solid #cbd5e1;padding:6px 12px;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600">
            <i class="fa fa-exchange"></i> Kết nối lại / Đổi tài khoản
        </a>
    </div>
</div>
@endif

<div class="vl-tabs">
    <a href="javascript:void(0)" class="vl-tab {{ !$activeStorage ? 'active' : '' }}" data-storage="" onclick="filterStorage('')">📁 Tất cả ({{ $total }})</a>
    <a href="javascript:void(0)" class="vl-tab {{ $activeStorage=='r2_protected' ? 'active' : '' }}" data-storage="r2_protected" onclick="filterStorage('r2_protected')">🔒 R2 Protected ({{ $sc['r2_protected'] ?? 0 }})</a>
    <a href="javascript:void(0)" class="vl-tab {{ $activeStorage=='google_drive' ? 'active' : '' }}" data-storage="google_drive" onclick="filterStorage('google_drive')">☁️ Google Drive ({{ $sc['google_drive'] ?? 0 }})</a>
    <a href="javascript:void(0)" class="vl-tab {{ $activeStorage=='public' ? 'active' : '' }}" data-storage="public" onclick="filterStorage('public')">🌐 Public ({{ $sc['public'] ?? 0 }})</a>
</div>
<input type="hidden" id="vl-storage-type" value="{{ $activeStorage }}">

<x-center.filter-bar
    :action="route('ad.center.video_library')"
    id="vlFilterForm"
    title="Bộ lọc"
    :collapsible="true"
    search-name="search"
    search-label="Tìm kiếm"
    :search-value="request('search', $filters['search'] ?? '')"
    search-placeholder="Tìm tên video..."
    :reset-url="route('ad.center.video_library')"
>
    <x-slot:fields>
        <x-center.form-select
            id="vl-monhoc"
            name="monhoc_id"
            label="Môn học"
            placeholder="Tất cả môn học"
            :options="$subjectOptions"
            :selected="(string)request('monhoc_id', $filters['monhoc_id'] ?? '')"
            class="vl-filter-subject"
        />
        <x-center.form-select
            id="vl-sort"
            name="sort"
            label="Sắp xếp"
            :options="$sortOptions"
            :selected="(string)($filters['sort'] ?? request('sort', 'created_at'))"
            :show-placeholder="false"
        />
    </x-slot:fields>
</x-center.filter-bar>

@include('trungtam.baigiang.partials.video_library_results')

<x-center.form-modal id="durationRepairModal" title="Bổ sung thời lượng video" description="Áp dụng cho toàn bộ thư viện, chỉ cập nhật bài đang thiếu thời lượng." icon="fa-clock-o" on-close="closeDurationRepair">
    <div class="vl-duration-repair">
        <p>Đọc thời lượng từ YouTube và lưu vào bài giảng nguồn. Các lớp dùng chung bài giảng sẽ nhận dữ liệu mới. Video không đọc được cần kiểm tra hoặc nhập tay.</p>
        <div class="vl-duration-repair__status" role="status" aria-live="polite">
            <strong id="durationRepairStatus">Sẵn sàng kiểm tra</strong>
            <progress id="durationRepairProgress" max="1" value="0" aria-label="Tiến độ bổ sung thời lượng"></progress>
            <span id="durationRepairSummary">Chưa thay đổi dữ liệu.</span>
        </div>
        <div class="vl-duration-repair__results" id="durationRepairResults" role="region" aria-label="Kết quả bổ sung thời lượng video" tabindex="0" hidden>
            <table><thead><tr><th scope="col">Bài giảng</th><th scope="col">Thời lượng</th><th scope="col">Kết quả</th><th scope="col">Thao tác</th></tr></thead><tbody id="durationRepairRows"></tbody></table>
        </div>
        <p id="durationRepairLimit" hidden>Hiển thị tối đa 200 kết quả gần nhất. Số tổng hợp bao gồm tất cả bài đã kiểm tra.</p>
    </div>
    <div class="vl-modal-foot">
        <x-center.form-button onclick="closeDurationRepair()">Đóng</x-center.form-button>
        <x-center.form-button id="durationRepairStop" onclick="stopDurationRepair()" hidden>Dừng sau nhóm này</x-center.form-button>
        <x-center.form-button id="durationRepairStart" variant="primary" onclick="runDurationRepair()"><i class="fa fa-refresh" aria-hidden="true"></i> Bắt đầu bổ sung</x-center.form-button>
    </div>
</x-center.form-modal>

<x-center.form-modal id="uploadModal" title="Thêm video" description="Chọn nơi lưu trữ và bổ sung thông tin bài giảng." icon="fa-video-camera" size="wide" on-close="closeUploadModal">
    <div id="pickerStep" class="vl-picker">
        <h2>Chọn phương thức lưu trữ</h2>
        <p>Video sẽ được lưu trữ và phân phối theo cách bạn chọn</p>
        <div class="vl-picker-grid">
            <button type="button" class="vl-pick-card pick-r2" onclick="selectStorage('r2_protected')">
                <span class="vl-pick-badge">Khuyên dùng</span>
                <div class="pick-icon"><i class="fa fa-lock" aria-hidden="true"></i></div>
                <h3>R2 Protected</h3>
                <div class="pick-sub">Cloudflare R2</div>
                <p class="pick-desc">Lưu trữ riêng tư. Học viên xem qua luồng phát có kiểm tra quyền truy cập.</p>
            </button>
            <button type="button" class="vl-pick-card pick-drive" onclick="selectStorage('google_drive')">
                <div class="pick-icon"><i class="fa fa-cloud" aria-hidden="true"></i></div>
                <h3>Google Drive</h3>
                <div class="pick-sub">Drive Education</div>
                <p class="pick-desc">Lưu trên Shared Drive. Phát qua hệ thống bằng quyền Service Account.</p>
            </button>
            <button type="button" class="vl-pick-card pick-public" onclick="selectStorage('public')">
                <div class="pick-icon"><i class="fa fa-globe" aria-hidden="true"></i></div>
                <h3>Public Link</h3>
                <div class="pick-sub">YouTube · Vimeo · URL</div>
                <p class="pick-desc">Dán liên kết YouTube, Vimeo hoặc tải lên tệp có đường dẫn công khai.</p>
            </button>
        </div>
        <div style="margin-top:20px;text-align:right">
            <x-center.form-button onclick="closeUploadModal()">Hủy</x-center.form-button>
        </div>
    </div>

    <div id="formStep" style="display:none">
    <div class="vl-upload-toolbar">
        <x-center.form-button onclick="backToStep1()" id="uploadBackBtn"><i class="fa fa-arrow-left" aria-hidden="true"></i> Đổi phương thức</x-center.form-button>
        <h2 id="modalTitle">Tải lên video</h2>
    </div>
    <form method="POST" action="/admincp/center/bai-giang/them" enctype="multipart/form-data" id="uploadForm" onsubmit="event.preventDefault(); doUpload();">
    @csrf
    <input type="hidden" name="loai" value="video">
    <input type="hidden" name="_redirect" id="modalRedirect" value="/admincp/center/video-library{{ $activeStorage ? '?storage_type='.$activeStorage : '' }}">
    <input type="hidden" name="storage_type" id="modalStorageType" value="{{ $activeStorage ?: 'r2_protected' }}">
    <div class="vl-modal-body">
        <div id="vl_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div id="storageNote" class="vl-storage-note">🔒 Video sẽ được bảo vệ — học viên chỉ xem qua streaming</div>

        <div class="vl-field" id="urlFieldWrap" style="display:none">
            <label for="urlField">Liên kết video (YouTube, Vimeo, URL trực tiếp)</label>
            <input type="text" name="url" id="urlField" placeholder="https://youtube.com/watch?v=...">
            <div style="text-align:center;padding:10px 0;color:#94a3b8;font-size:12px">── hoặc upload file ──</div>
        </div>

        <div class="vl-field">
            <label for="vl_file">File video</label>
            <button type="button" class="vl-dropzone" id="dropZone" onclick="document.getElementById('vl_file').click()">
                <i class="fa fa-cloud-upload"></i>
                <p>Kéo thả file video vào đây hoặc <b>click để chọn</b></p>
                <div class="formats">.mp4, .mov, .webm, .mkv — Mốc khuyến nghị 50MB</div>
            </button>
            <x-center.form-file id="vl_file" name="file" accept="video/*" choose-label="Chọn video" empty-label="Chưa chọn video" />
            <div class="vl-file-info" id="fileInfo">
                <span id="fi_name"></span> — <span id="fi_size"></span> <span id="fi_dur"></span>
            </div>
        </div>

        <div class="vl-detect-row" id="detectRow">
            <div class="det-item">⏱ <span id="det_dur">--</span></div>
            <div class="det-item">📐 <span id="det_res">--</span></div>
            <div class="det-item" style="flex:1"><img id="thumbPreview" style="display:none;height:48px;border-radius:5px"> <span id="det_thumb">Đang tạo thumbnail...</span></div>
        </div>

        <div class="vl-row" style="margin-top:12px">
            <div class="vl-field">
                <label for="vl_monhoc_id">Môn học <span style="color:#ef4444">*</span></label>
                <x-center.searchable-select
                    id="vl_monhoc_id"
                    name="monhoc_id"
                    :options="$subjectOptions"
                    placeholder="-- Chọn môn học --"
                    search-placeholder="Tìm môn học..."
                    :required="true"
                />
            </div>
            <div class="vl-field">
                <label for="vl_category_id">Danh mục</label>
                <x-center.searchable-select
                    id="vl_category_id"
                    name="category_id"
                    :options="$categoryOptions"
                    placeholder="-- Chọn danh mục --"
                    search-placeholder="Tìm danh mục..."
                />
            </div>
        </div>

        <div class="vl-field">
            <label for="vl_video_name">Tên video <span style="color:#ef4444">*</span></label>
            <input type="text" id="vl_video_name" name="ten" required placeholder="VD: Bài 1 - Giới thiệu ngôn ngữ lập trình">
        </div>

        <div class="vl-row">
            <div class="vl-field">
                <label for="durInput">Thời lượng (giây)</label>
                <input type="number" name="duration_seconds" id="durInput" min="0" value="0">
            </div>
            <div class="vl-field">
                <label for="vl_video_tags">Tags</label>
                <input type="text" id="vl_video_tags" name="tags" placeholder="vd: lap-trinh, python, co-ban">
            </div>
        </div>

        <div class="vl-row">
            <div class="vl-field">
                <label for="thumbInput">Ảnh đại diện <span style="font-weight:400;color:#94a3b8">(tự tạo hoặc chọn ảnh)</span></label>
                <x-center.form-file
                    id="thumbInput"
                    name="thumbnail"
                    accept="image/*"
                    choose-label="Chọn tệp"
                    empty-label="Chưa chọn tệp"
                />
            </div>
            <div class="vl-field">
                <label for="vl_video_description">Mô tả</label>
                <textarea id="vl_video_description" name="mo_ta" rows="3" placeholder="Mô tả ngắn..."></textarea>
            </div>
        </div>

    </div>
    <div class="vl-modal-foot">
        <x-center.form-button id="cancelBtn" onclick="closeUploadModal()">Hủy</x-center.form-button>
        <x-center.form-button variant="primary" id="submitBtn" onclick="doUpload()">Tải lên video</x-center.form-button>
    </div>
    </form>
</div>
</x-center.form-modal>

<x-center.form-modal id="uploadStatusModal" title="Tiến trình tải video" icon="fa-cloud-upload" on-close="closeUploadFeedback">
    <div style="padding:24px" role="status" aria-live="polite">
        <p id="uploadStatusMessage">Đang tải video. Vui lòng không đóng trang.</p>
        <div class="vl-progress" id="uploadProgress" role="progressbar" aria-label="Tiến độ tải video" aria-valuemin="0" aria-valuemax="100">
            <div class="vl-progress-bar" id="progressBar" style="width:0%">0%</div>
        </div>
        <div class="vl-progress-text" id="progressText"></div>
    </div>
    <div class="vl-modal-foot">
        <x-center.form-button id="uploadStatusAction" onclick="closeUploadFeedback()">Hủy tải lên</x-center.form-button>
    </div>
</x-center.form-modal>

<x-center.form-modal id="editModal" title="Chỉnh sửa video" description="Cập nhật thông tin, ảnh đại diện và phiên bản video." icon="fa-pencil" size="wide" on-close="closeEditModal">
    <div class="vl-tab-bar">
        <button type="button" class="active" onclick="switchEditTab('info',this)"><i class="fa fa-info-circle" aria-hidden="true"></i> Thông tin</button>
        <button type="button" onclick="switchEditTab('versions',this)"><i class="fa fa-history" aria-hidden="true"></i> Phiên bản</button>
    </div>
    <div id="editFormWrap" data-action="" data-csrf="{{ csrf_token() }}">
    <input type="hidden" id="ed_loai" value="video">
    <input type="hidden" id="ed_redirect" value="/admincp/center/video-library{{ $activeStorage ? '?storage_type='.$activeStorage : '' }}">
    <div id="editTabInfo" class="vl-modal-body">
        <div id="vlEd_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div class="vl-field" id="ed_url_wrap" style="display:none">
            <label for="ed_url">Đường dẫn Video (URL)</label>
            <input type="text" id="ed_url" placeholder="https://youtube.com/watch?v=... hoặc link trực tiếp">
            <div style="font-size:11px;color:#94a3b8;margin-top:4px">Hỗ trợ YouTube, Vimeo hoặc URL video trực tiếp</div>
        </div>
        <div class="vl-row">
            <div class="vl-field">
                <label for="ed_ten">Tên video <span style="color:#ef4444">*</span></label>
                <input type="text" name="ten" id="ed_ten" required>
            </div>
            <div class="vl-field">
                <label for="ed_mo_ta">Mô tả</label>
                <textarea name="mo_ta" id="ed_mo_ta" rows="3" placeholder="Mô tả ngắn..."></textarea>
            </div>
        </div>
        <div class="vl-row">
            <div class="vl-field">
                <label for="ed_monhoc_id">Môn học</label>
                <x-center.searchable-select
                    id="ed_monhoc_id"
                    name="monhoc_id"
                    :options="$subjectOptions"
                    placeholder="-- Chọn môn học --"
                    search-placeholder="Tìm môn học..."
                />
            </div>
            <div class="vl-field">
                <label for="ed_category_id">Danh mục</label>
                <x-center.searchable-select
                    id="ed_category_id"
                    name="category_id"
                    :options="$categoryOptions"
                    placeholder="-- Chọn danh mục --"
                    search-placeholder="Tìm danh mục..."
                />
            </div>
        </div>
        <div class="vl-row">
            <div class="vl-field">
                <label for="ed_duration">Thời lượng (giây)</label>
                <input type="number" name="duration_seconds" id="ed_duration" min="0" value="0">
                <small>Video chưa có thời lượng được lưu nháp. Đổi link cần đọc lại hoặc nhập thời lượng thực.</small>
            </div>
            <div class="vl-field">
                <label for="ed_tags">Tags</label>
                <input type="text" name="tags" id="ed_tags">
            </div>
        </div>
        <div class="vl-row">
            <div class="vl-field">
                <label for="ed_thumbnail">Ảnh đại diện mới</label>
                <x-center.form-file
                    id="ed_thumbnail"
                    name="thumbnail"
                    accept="image/*"
                    choose-label="Chọn tệp"
                    empty-label="Chưa chọn tệp"
                />
            </div>
            <div class="vl-field">
                <label for="ed_is_active">Trạng thái</label>
                <x-center.form-select
                    id="ed_is_active"
                    name="is_active"
                    :options="$statusOptions"
                    selected="1"
                    :show-placeholder="false"
                />
            </div>
        </div>
        <input type="hidden" name="storage_type" id="ed_storage_type">
    </div>
    <div id="editTabVersions" class="vl-modal-body" style="display:none">
        <div class="vl-version-toolbar">
            <h3 style="margin:0;font-size:15px;font-weight:700;color:#1e293b">Lịch sử phiên bản</h3>
            <x-center.form-button onclick="showUploadVersionForm()"><i class="fa fa-upload" aria-hidden="true"></i> Tải phiên bản mới</x-center.form-button>
        </div>
        <div id="uploadVersionForm" style="display:none;background:#f8fafc;border-radius:5px;padding:16px;margin-bottom:16px;border:1px solid #e2e8f0">
            <div class="vl-field" id="ver_file_wrap">
                <label>File video mới</label>
                <x-center.form-file id="ver_file" name="version_file" accept="video/*" />
            </div>
            <div class="vl-field" id="ver_url_wrap" style="display:none">
                <label>Link video mới</label>
                <input type="text" id="ver_url" placeholder="https://youtube.com/watch?v=... hoặc link trực tiếp">
                <div style="font-size:11px;color:#94a3b8;margin-top:4px">Nhập URL mới để tạo version</div>
            </div>
            <div class="vl-row">
                <div class="vl-field">
                    <label for="ver_duration">Thời lượng (giây)</label>
                    <input type="number" id="ver_duration" min="0" value="0">
                </div>
                <div class="vl-field">
                    <label>Ghi chú thay đổi</label>
                    <input type="text" id="ver_note" placeholder="VD: Sửa lỗi audio, cập nhật nội dung...">
                </div>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:8px">
                <x-center.form-button onclick="document.getElementById('uploadVersionForm').style.display='none'">Hủy</x-center.form-button>
                <x-center.form-button variant="primary" onclick="doUploadVersion()"><i class="fa fa-upload" aria-hidden="true"></i> Tải lên</x-center.form-button>
            </div>
        </div>
        <ul class="vl-ver-timeline" id="versionList">
            <li style="text-align:center;color:#94a3b8;padding:20px">Đang tải...</li>
        </ul>
    </div>
    <div class="vl-modal-foot">
        <x-center.form-button onclick="closeEditModal()">Hủy</x-center.form-button>
        <x-center.form-button variant="primary" id="editSubmitBtn" onclick="doEditSubmit()"><i class="fa fa-save" aria-hidden="true"></i> Lưu thay đổi</x-center.form-button>
    </div>
    </div>
</x-center.form-modal>

<x-center.form-modal id="usageModal" title="Không thể xóa video" description="Video đang được sử dụng trong hệ thống." icon="fa-exclamation-triangle" on-close="closeUsageModal">
    <div class="vl-modal-body">
        <p style="color:#475569;font-size:13px;margin:0 0 8px" id="usageMsg"></p>
        <ul class="vl-usage-list" id="usageList"></ul>
    </div>
    <div class="vl-modal-foot">
        <x-center.form-button onclick="closeUsageModal()">Đóng</x-center.form-button>
    </div>
</x-center.form-modal>

<x-center.confirm-modal id="videoLibraryConfirm" title="Xác nhận thao tác" confirm-text="Tiếp tục" cancel-text="Hủy" />

<div class="vl-preview-overlay" id="previewOverlay">
    <span class="vl-preview-close" onclick="closePreview()">&times;</span>
    <span class="vl-preview-duration" id="previewDuration" hidden></span>
    <div id="previewContent"></div>
</div>

</div>
@endsection
@section('scripts')
<script>
let vlFilterRequest = null;
let vlDurationObserver = null;
const VIDEO_LIBRARY_HLS_URL = @json(asset('vendor/hls.js/hls.min.js') . '?v=' . filemtime(public_path('vendor/hls.js/hls.min.js')));

function isEmbeddableVideoUrl(url) {
    try {
        const host = new URL(url, window.location.origin).hostname.toLowerCase();

        return host.includes('youtube.com')
            || host.includes('youtube-nocookie.com')
            || host.includes('youtu.be')
            || host.includes('vimeo.com')
            || host.includes('drive.google.com');
    } catch (error) {
        return false;
    }
}

function getVideoProvider(url) {
    try {
        const parsed = new URL(url, window.location.origin);
        const host = parsed.hostname.toLowerCase();
        const path = parsed.pathname.replace(/^\/+/, '');

        if (host === 'youtu.be' || host.endsWith('.youtu.be')) {
            return { name: 'youtube', id: path.split('/')[0] || '' };
        }

        if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
            const id = path.startsWith('embed/') || path.startsWith('shorts/')
                ? path.split('/')[1]
                : parsed.searchParams.get('v');

            return id ? { name: 'youtube', id: id } : null;
        }

        if (host.includes('vimeo.com')) {
            const match = path.match(/(?:video\/)?(\d+)/);

            return match ? { name: 'vimeo', id: match[1] } : null;
        }
    } catch (error) {
        return null;
    }

    return null;
}

function loadYouTubePlayerApi() {
    if (window.YT && window.YT.Player) {
        return Promise.resolve(window.YT);
    }

    if (window.youtubePlayerApiPromise) {
        return window.youtubePlayerApiPromise;
    }

    window.youtubePlayerApiPromise = new Promise(function (resolve, reject) {
        const previousCallback = window.onYouTubeIframeAPIReady;
        const timeout = window.setTimeout(function () {
            reject(new Error('YouTube API timed out'));
        }, 10000);

        window.onYouTubeIframeAPIReady = function () {
            window.clearTimeout(timeout);
            if (typeof previousCallback === 'function') {
                previousCallback();
            }
            resolve(window.YT);
        };

        const script = document.createElement('script');
        script.src = 'https://www.youtube.com/iframe_api';
        script.onerror = function () {
            window.clearTimeout(timeout);
            reject(new Error('YouTube API could not load'));
        };
        document.head.appendChild(script);
    });

    return window.youtubePlayerApiPromise;
}

function getYouTubeDuration(videoId) {
    return loadYouTubePlayerApi().then(function (YT) {
        return new Promise(function (resolve) {
            const mount = document.createElement('div');
            const playerId = 'vl-youtube-duration-' + Date.now() + '-' + Math.random().toString(36).slice(2);
            const timeout = window.setTimeout(function () {
                finish(0);
            }, 12000);
            let player = null;
            let settled = false;

            mount.id = playerId;
            mount.style.cssText = 'position:fixed;left:-10000px;top:0;width:320px;height:180px;';
            document.body.appendChild(mount);

            function finish(duration) {
                if (settled) {
                    return;
                }

                settled = true;
                window.clearTimeout(timeout);
                if (player) {
                    player.destroy();
                }
                mount.remove();
                resolve(duration);
            }

            function readDuration() {
                const duration = player ? Number(player.getDuration()) : 0;

                if (Number.isFinite(duration) && duration > 0) {
                    finish(Math.round(duration));
                } else if (!settled) {
                    window.setTimeout(readDuration, 300);
                }
            }

            player = new YT.Player(playerId, {
                width: '320',
                height: '180',
                videoId: videoId,
                playerVars: { controls: 0, autoplay: 0, playsinline: 1 },
                events: {
                    onReady: function () {
                        player.cueVideoById(videoId);
                        readDuration();
                    },
                    onError: function () {
                        finish(0);
                    },
                },
            });
        });
    });
}

function loadVimeoPlayerApi() {
    if (window.Vimeo && window.Vimeo.Player) {
        return Promise.resolve(window.Vimeo);
    }

    if (window.vimeoPlayerApiPromise) {
        return window.vimeoPlayerApiPromise;
    }

    window.vimeoPlayerApiPromise = new Promise(function (resolve, reject) {
        const script = document.createElement('script');
        script.src = 'https://player.vimeo.com/api/player.js';
        script.onload = function () {
            resolve(window.Vimeo);
        };
        script.onerror = function () {
            reject(new Error('Vimeo API could not load'));
        };
        document.head.appendChild(script);
    });

    return window.vimeoPlayerApiPromise;
}

function getVimeoDuration(videoId, sourceUrl) {
    return loadVimeoPlayerApi().then(function (Vimeo) {
        return new Promise(function (resolve) {
            const mount = document.createElement('div');
            const timeout = window.setTimeout(function () {
                finish(0);
            }, 12000);
            let settled = false;
            let player = null;

            mount.style.cssText = 'position:fixed;left:-10000px;top:0;width:320px;height:180px;';
            mount.setAttribute('aria-hidden', 'true');
            document.body.appendChild(mount);

            function finish(duration) {
                if (settled) {
                    return;
                }

                settled = true;
                window.clearTimeout(timeout);
                if (player) {
                    player.destroy().catch(function () {});
                }
                mount.remove();
                resolve(duration);
            }

            player = new Vimeo.Player(mount, {
                url: sourceUrl || 'https://vimeo.com/' + videoId,
                controls: false,
                autoplay: false,
            });
            player.getDuration().then(function (duration) {
                finish(Number.isFinite(duration) && duration > 0 ? Math.round(duration) : 0);
            }).catch(function () {
                finish(0);
            });
        });
    });
}

function loadHlsApi() {
    if (window.Hls) {
        return Promise.resolve(window.Hls);
    }

    if (window.videoLibraryHlsPromise) {
        return window.videoLibraryHlsPromise;
    }

    window.videoLibraryHlsPromise = new Promise(function (resolve, reject) {
        const script = document.createElement('script');
        script.src = VIDEO_LIBRARY_HLS_URL;
        script.onload = function () {
            resolve(window.Hls);
        };
        script.onerror = function () {
            reject(new Error('HLS.js could not load'));
        };
        document.head.appendChild(script);
    });

    return window.videoLibraryHlsPromise;
}

function readHlsDuration(url) {
    return loadHlsApi().then(function (Hls) {
        if (!Hls || !Hls.isSupported()) {
            return readVideoMetadataDuration(url);
        }

        return new Promise(function (resolve) {
            const video = document.createElement('video');
            const hls = new Hls();
            let duration = 0;
            let settled = false;
            const timeout = window.setTimeout(function () {
                finish(0);
            }, 20000);

            function finish(value) {
                if (settled) {
                    return;
                }

                settled = true;
                window.clearTimeout(timeout);
                hls.destroy();
                video.removeAttribute('src');
                video.load();
                resolve(value);
            }

            hls.on(Hls.Events.LEVEL_LOADED, function (event, data) {
                if (!data.details.live && Number.isFinite(data.details.totalduration)) {
                    duration = Math.round(data.details.totalduration);
                }
            });
            hls.on(Hls.Events.FRAG_LOADED, function () {
                finish(duration);
            });
            hls.on(Hls.Events.ERROR, function (event, data) {
                if (data.fatal) {
                    finish(0);
                }
            });
            hls.attachMedia(video);
            hls.loadSource(url);
        });
    });
}

function isHlsUrl(url) {
    try {
        return new URL(url, window.location.origin).pathname.toLowerCase().endsWith('.m3u8');
    } catch (error) {
        return false;
    }
}

function formatVideoDuration(seconds) {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const remainder = seconds % 60;

    return hours > 0
        ? hours + ':' + String(minutes).padStart(2, '0') + ':' + String(remainder).padStart(2, '0')
        : minutes + ':' + String(remainder).padStart(2, '0');
}

function readVideoMetadataDuration(url) {
    return new Promise(function (resolve) {
        const video = document.createElement('video');
        let settled = false;
        let duration = 0;
        const timeout = window.setTimeout(function () {
            finish(0);
        }, 20000);

        function finish(duration) {
            if (settled) {
                return;
            }

            settled = true;
            window.clearTimeout(timeout);
            video.removeAttribute('src');
            video.load();
            resolve(duration);
        }

        video.preload = 'auto';
        video.onloadedmetadata = function () {
            duration = Number.isFinite(video.duration) && video.duration > 0
                ? Math.round(video.duration)
                : 0;
        };
        video.onloadeddata = function () {
            finish(duration);
        };
        video.onerror = function () {
            finish(0);
        };
        video.src = url;
    });
}

async function hydrateVideoDuration(card) {
    if (!card || card.dataset.durationLoading === '1') {
        return;
    }

    card.dataset.durationLoading = '1';
    const storageType = card.dataset.storageType || 'public';
    const preview = card.querySelector('.js-preview');
    let sourceUrl = preview ? preview.dataset.url : '';
    const badge = card.querySelector('.vl-dur');

    if (badge) {
        badge.textContent = '--:--';
    }

    if (storageType === 'google_drive') {
        return;
    }

    if (storageType === 'r2_protected') {
        try {
            const response = await fetch(card.dataset.metadataUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            const metadata = await response.json();
            sourceUrl = metadata.signed_url || '';
        } catch (error) {
            sourceUrl = '';
        }
    }

    if (!sourceUrl) {
        return;
    }

    let duration = 0;
    const provider = getVideoProvider(sourceUrl);

    try {
        if (provider?.name === 'youtube') {
            duration = await getYouTubeDuration(provider.id);
        } else if (provider?.name === 'vimeo') {
            duration = await getVimeoDuration(provider.id, sourceUrl);
        } else if (isHlsUrl(sourceUrl)) {
            duration = await readHlsDuration(sourceUrl);
        } else if (!isEmbeddableVideoUrl(sourceUrl)) {
            duration = await readVideoMetadataDuration(sourceUrl);
        }
    } catch (error) {
        duration = 0;
    }

    if (duration <= 0) {
        return;
    }

    try {
        const response = await fetch(card.dataset.durationSaveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ duration_seconds: duration, source_url: card.dataset.sourceUrl }),
        });

        if (!response.ok) {
            throw new Error('Duration metadata could not be saved');
        }

        if (badge) {
            badge.textContent = formatVideoDuration(duration);
        }

        card.querySelectorAll('.js-preview').forEach(function (element) {
            element.dataset.duration = String(duration);
            if (window.jQuery) {
                window.jQuery(element).data('duration', duration);
            }
        });
        const warning = card.querySelector('[data-duration-warning]');
        if (warning) warning.hidden = true;
    } catch (error) {
        const warning = card.querySelector('[data-duration-warning]');
        if (warning) {
            warning.hidden = false;
            warning.textContent = 'Chưa lưu được thời lượng. Vui lòng tải lại hoặc sửa video để nhập thời lượng.';
        }
    }
}

function hydrateMissingVideoDurations(container) {
    if (vlDurationObserver) {
        vlDurationObserver.disconnect();
        vlDurationObserver = null;
    }

    if (!container) {
        return;
    }

    const cards = Array.from(container.querySelectorAll('.vl-card')).filter(function (card) {
        const preview = card.querySelector('.js-preview');

        return preview && Number(preview.dataset.duration || 0) <= 0;
    });

    if ('IntersectionObserver' in window) {
        vlDurationObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    hydrateVideoDuration(entry.target);
                }
            });
        }, { rootMargin: '250px' });

        cards.forEach(function (card) {
            vlDurationObserver.observe(card);
        });

        return;
    }

    cards.forEach(hydrateVideoDuration);
}

function syncVlFormSelect(id) {
    const select = document.getElementById(id);

    if (select && select.closest('[data-center-searchable-select]') && window.CenterSearchableSelect) {
        window.CenterSearchableSelect.sync(select);
        return;
    }

    if (select && window.CenterFormSelect) {
        window.CenterFormSelect.sync(select);
    }
}

function syncVlFilePickerLabel(input, fileName) {
    const root = input ? input.closest('[data-center-form-file]') : null;

    if (root && window.CenterFormFile) {
        window.CenterFormFile.setFileLabel(root, fileName, true);
    }
}

function resetVlFilePicker(input) {
    const root = input ? input.closest('[data-center-form-file]') : null;

    if (input) {
        input.value = '';
    }

    if (root && window.CenterFormFile) {
        window.CenterFormFile.setFileLabel(root, root.dataset.emptyLabel || 'Chưa chọn tệp', false);
    }
}

function buildVlPublicUrl(sourceUrl) {
    const url = new URL(sourceUrl, window.location.origin);
    url.searchParams.delete('ajax');

    return url;
}

function getVlFilterActionUrl() {
    const form = document.getElementById('vlFilterForm');
    const url = new URL(form.action, window.location.origin);
    const data = new FormData(form);
    const current = new URL(window.location.href);

    if (current.searchParams.get('per_page')) {
        url.searchParams.set('per_page', current.searchParams.get('per_page'));
    }

    data.forEach(function (value, key) {
        if (String(value).trim() === '') {
            url.searchParams.delete(key);
            return;
        }

        url.searchParams.set(key, value);
    });

    const storage = document.getElementById('vl-storage-type');

    if (storage && storage.value) {
        url.searchParams.set('storage_type', storage.value);
    } else {
        url.searchParams.delete('storage_type');
    }

    url.searchParams.delete('page');

    return url;
}

function syncVlFilterForm(sourceUrl) {
    const parsed = new URL(sourceUrl, window.location.origin);
    const form = document.getElementById('vlFilterForm');

    if (!form) {
        return;
    }

    const search = form.querySelector('input[name="search"]');
    const storage = document.getElementById('vl-storage-type');
    const subject = document.getElementById('vl-monhoc');
    const sort = document.getElementById('vl-sort');
    const storageType = parsed.searchParams.get('storage_type') || '';

    if (search) {
        search.value = parsed.searchParams.get('search') || '';
    }

    if (storage) {
        storage.value = storageType;
    }

    if (subject) {
        subject.value = parsed.searchParams.get('monhoc_id') || '';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(subject);
        }
    }

    if (sort) {
        sort.value = parsed.searchParams.get('sort') || 'created_at';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(sort);
        }
    }

    document.querySelectorAll('.vl-tab').forEach(function (tab) {
        tab.classList.toggle('active', (tab.getAttribute('data-storage') || '') === storageType);
    });
}

function loadVlResults(sourceUrl, shouldUpdateHistory) {
    const publicUrl = buildVlPublicUrl(sourceUrl);
    const requestUrl = new URL(publicUrl);
    requestUrl.searchParams.set('ajax', '1');

    if (vlFilterRequest) {
        vlFilterRequest.abort();
    }

    const container = document.getElementById('vlResultsContainer');

    if (container) {
        container.classList.add('is-loading');
    }

    const controller = new AbortController();
    vlFilterRequest = controller;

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
            const next = parsed.getElementById('vlResultsContainer');
            const current = document.getElementById('vlResultsContainer');

            if (!next || !current) {
                throw new Error('missing results');
            }

            current.replaceWith(next);
            hydrateMissingVideoDurations(next);

            if (shouldUpdateHistory !== false) {
                window.history.replaceState({}, '', publicUrl);
            }

            syncVlFilterForm(publicUrl);
        })
        .catch(function (error) {
            if (error && error.name === 'AbortError') {
                return;
            }

            window.location.assign(publicUrl);
        })
        .finally(function () {
            if (vlFilterRequest === controller) {
                vlFilterRequest = null;
            }

            const latest = document.getElementById('vlResultsContainer');

            if (latest) {
                latest.classList.remove('is-loading');
            }
        });
}

function filterStorage(type) {
    const storage = document.getElementById('vl-storage-type');

    if (storage) {
        storage.value = type || '';
    }

    const url = new URL(window.location.href);
    url.searchParams.delete('ajax');

    if (type) {
        url.searchParams.set('storage_type', type);
    } else {
        url.searchParams.delete('storage_type');
    }

    url.searchParams.delete('page');
    loadVlResults(url);
}

document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('vlFilterForm');

    if (!filterForm) {
        return;
    }

    filterForm.addEventListener('submit', function (event) {
        event.preventDefault();
        loadVlResults(getVlFilterActionUrl());
    });

    window.addEventListener('popstate', function () {
        loadVlResults(window.location.href, false);
    });

    document.addEventListener('click', function (event) {
        const statCard = event.target.closest('.center-management-responsive a.center-stat-card');

        if (statCard && statCard.href) {
            event.preventDefault();
            filterStorage(new URL(statCard.href, window.location.origin).searchParams.get('storage_type') || '');
            return;
        }

        const resetLink = event.target.closest('#vlFilterForm .center-filter-btn-reset');

        if (resetLink && resetLink.href) {
            event.preventDefault();
            loadVlResults(resetLink.href);
            return;
        }

        const pageLink = event.target.closest('#vlResultsContainer .center-pagination a');

        if (pageLink && pageLink.href) {
            event.preventDefault();
            loadVlResults(pageLink.href);
        }
    });
});

let _videoConfirmOpen = false;

async function showVideoLibraryConfirm(options = {}) {
    if (_videoConfirmOpen) return false;
    _videoConfirmOpen = true;
    const overlay = document.getElementById('videoLibraryConfirm');
    const previousFocus = document.activeElement;
    const tone = ['danger', 'warning', 'info', 'success'].includes(options.tone) ? options.tone : 'warning';
    const icons = {danger: 'fa-trash', warning: 'fa-exclamation', info: 'fa-info', success: 'fa-check'};
    document.body.appendChild(overlay);
    document.getElementById('videoLibraryConfirm-title').textContent = options.title || 'Xác nhận thao tác';
    const badge = overlay.querySelector('.center-confirm-modal-badge');
    badge.className = 'center-confirm-modal-badge center-confirm-modal-badge--' + tone;
    badge.querySelector('i').className = 'fa ' + icons[tone];
    const cancel = overlay.querySelector('.center-confirm-modal-btn--cancel');
    const confirm = document.getElementById('videoLibraryConfirm-confirm-btn');
    cancel.textContent = options.cancelText || 'Hủy';
    confirm.textContent = options.confirmText || 'Tiếp tục';
    confirm.className = 'center-confirm-modal-btn center-confirm-modal-btn--confirm-' + tone;
    const result = window.centerConfirmModal('videoLibraryConfirm', {
        message: [options.message, options.meta].filter(Boolean).join('\n\n'),
    });
    cancel.focus();

    try {
        return await result;
    } finally {
        _videoConfirmOpen = false;
        if (previousFocus && previousFocus.isConnected) previousFocus.focus();
    }
}

let durationRepairRunning = false;
let durationRepairStopped = false;
let durationRepairTrigger = null;
let durationRepairUpdated = false;

function openDurationRepair() {
    durationRepairTrigger = document.activeElement;
    const modal = document.getElementById('durationRepairModal');
    document.body.appendChild(modal);
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');
    modal.querySelector('.center-form-modal-close').focus();
}

function stopDurationRepair() {
    durationRepairStopped = true;
    document.getElementById('durationRepairStop').disabled = true;
    document.getElementById('durationRepairStatus').textContent = 'Đang dừng sau nhóm hiện tại…';
}

function closeDurationRepair() {
    if (durationRepairRunning) stopDurationRepair();
    const modal = document.getElementById('durationRepairModal');
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    if (durationRepairTrigger && durationRepairTrigger.isConnected) durationRepairTrigger.focus();
    refreshDurationRepairResults();
}

function refreshDurationRepairResults() {
    const modal = document.getElementById('durationRepairModal');
    if (durationRepairUpdated && !durationRepairRunning && !modal.classList.contains('show')) {
        durationRepairUpdated = false;
        loadVlResults(window.location.href, false);
    }
}

function durationRepairMessage(status) {
    const labels = {
        updated: 'Đã cập nhật',
        source_changed_or_already_updated: 'Nguồn đã đổi hoặc đã được cập nhật',
        manual_review_non_youtube_source: 'Nguồn khác YouTube — kiểm tra hoặc nhập tay',
        youtube_auth_unavailable: 'Chưa kết nối được YouTube',
        youtube_network_error: 'Không kết nối được YouTube',
        youtube_video_not_available: 'Video bị ẩn, bị xóa hoặc không truy cập được',
        youtube_live_duration_not_final: 'Video trực tiếp chưa kết thúc',
        duration_unavailable: 'Chưa đọc được thời lượng',
    };
    return labels[status] || 'Chưa cập nhật được — ' + status;
}

async function runDurationRepair() {
    if (durationRepairRunning) return;
    durationRepairRunning = true;
    durationRepairStopped = false;
    const start = document.getElementById('durationRepairStart');
    const stop = document.getElementById('durationRepairStop');
    const progress = document.getElementById('durationRepairProgress');
    const status = document.getElementById('durationRepairStatus');
    const summary = document.getElementById('durationRepairSummary');
    const rows = document.getElementById('durationRepairRows');
    start.disabled = true;
    stop.hidden = false;
    stop.disabled = false;
    progress.removeAttribute('value');
    summary.textContent = 'Đang kiểm tra nhóm đầu tiên…';
    rows.replaceChildren();
    document.getElementById('durationRepairResults').hidden = true;
    document.getElementById('durationRepairLimit').hidden = true;
    let afterId = 0;
    let inspected = 0;
    let updated = 0;
    let hasMore = true;
    try {
        while (hasMore && !durationRepairStopped) {
            status.textContent = 'Đang đọc và bổ sung thời lượng…';
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 40000);
            let response;
            try {
                response = await fetch(@json(route('ad.center.video_library.repair_durations', [], false)), {
                    signal: controller.signal,
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({after_id: afterId}),
                });
            } finally {
                clearTimeout(timeout);
            }
            if (!response.ok) {
                const messages = {401: 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.', 403: 'Tài khoản không có quyền cập nhật.', 419: 'Phiên làm việc hết hạn. Vui lòng tải lại trang.', 429: 'Đang có tiến trình khác hoặc thao tác quá nhanh. Vui lòng thử lại sau.'};
                throw new Error(messages[response.status] || 'Chưa kết nối được máy chủ. Bạn có thể chạy lại; bài đã cập nhật sẽ được bỏ qua.');
            }
            const page = await response.json();
            if (!Array.isArray(page.rows) || (page.has_more && Number(page.last_id) <= afterId)) throw new Error('Dữ liệu trả về không hợp lệ. Vui lòng thử lại.');
            afterId = Number(page.last_id);
            hasMore = page.has_more === true;
            for (const item of page.rows) {
                inspected++;
                if (item.status === 'updated') {
                    updated++;
                    durationRepairUpdated = true;
                }
                const row = document.createElement('tr');
                const seconds = Math.max(0, Number(item.seconds) || 0);
                const duration = seconds ? Math.floor(seconds / 60) + ' phút ' + seconds % 60 + ' giây' : '—';
                const lecture = document.createElement('td');
                const title = document.createElement('strong');
                title.textContent = item.title || 'Bài giảng chưa đặt tên';
                const lectureId = document.createElement('div');
                lectureId.textContent = '#' + item.lecture_id;
                lecture.append(title, lectureId);
                row.appendChild(lecture);
                for (const value of [duration, durationRepairMessage(item.status)]) {
                    const cell = document.createElement('td');
                    cell.textContent = value;
                    row.appendChild(cell);
                }
                const actions = document.createElement('td');
                if (item.status !== 'updated') {
                    const edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'center-form-button center-form-button--secondary';
                    edit.textContent = 'Sửa';
                    edit.setAttribute('aria-label', 'Sửa thời lượng bài ' + title.textContent + ' ' + lectureId.textContent);
                    edit.addEventListener('click', function () {
                        closeDurationRepair();
                        editVideo(item.lecture_id, true);
                    });
                    actions.appendChild(edit);
                }
                row.appendChild(actions);
                rows.appendChild(row);
                if (rows.children.length > 200) rows.firstElementChild.remove();
            }
            document.getElementById('durationRepairResults').hidden = inspected === 0;
            document.getElementById('durationRepairLimit').hidden = inspected <= 200;
            summary.textContent = inspected + ' bài đã kiểm tra · ' + updated + ' đã cập nhật · ' + (inspected - updated) + ' cần kiểm tra';
            if (page.rows.some(item => item.status === 'youtube_auth_unavailable' || /^youtube_http_(401|403|429)$/.test(item.status))) {
                throw new Error('YouTube chưa được kết nối hoặc đã giới hạn truy cập. Hãy kiểm tra kết nối rồi chạy lại.');
            }
            if (hasMore && !durationRepairStopped) await new Promise(resolve => setTimeout(resolve, 2100));
        }
        status.textContent = durationRepairStopped ? 'Đã dừng. Có thể chạy lại để tiếp tục các bài còn thiếu.' : (inspected ? 'Đã kiểm tra xong' : 'Không còn video thiếu thời lượng.');
    } catch (error) {
        status.textContent = error.name === 'AbortError'
            ? 'Máy chủ phản hồi chậm. Bạn có thể chạy lại; bài đã cập nhật sẽ được bỏ qua.'
            : (error.message || 'Chưa cập nhật được. Vui lòng thử lại.');
    } finally {
        durationRepairRunning = false;
        start.disabled = false;
        start.innerHTML = '<i class="fa fa-refresh" aria-hidden="true"></i> Kiểm tra lại';
        stop.hidden = true;
        progress.value = 1;
        refreshDurationRepairResults();
    }
}

function openUploadModal() {
    document.getElementById('pickerStep').style.display = '';
    document.getElementById('formStep').style.display = 'none';
    const modal = document.getElementById('uploadModal');
    document.body.appendChild(modal);
    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
    modal.querySelector('.center-form-modal-close').focus();
}
function selectStorage(st) {
    document.getElementById('modalStorageType').value = st;
    let redirectInput = document.getElementById('modalRedirect');
    if (redirectInput) {
        redirectInput.value = '/admincp/center/video-library?storage_type=' + encodeURIComponent(st);
    }
    updateModalUI(st);
    document.getElementById('pickerStep').style.display = 'none';
    document.getElementById('formStep').style.display = 'flex';
    document.getElementById('uploadBackBtn').focus();
}
function backToStep1() {
    if (_uploading) return;
    document.getElementById('formStep').style.display = 'none';
    document.getElementById('pickerStep').style.display = '';
    document.querySelector('#pickerStep button').focus();
}
async function closeUploadModal() {
    if (_uploading) {
        let shouldClose = await showVideoLibraryConfirm({
            title: 'Hủy tiến trình upload?',
            message: 'File vẫn đang được tải lên máy chủ.\nNếu tiếp tục, tiến trình hiện tại sẽ bị dừng.',
            meta: 'Dữ liệu đang upload sẽ không được giữ lại.',
            confirmText: 'Hủy upload',
            cancelText: 'Tiếp tục upload',
            tone: 'danger',
            icon: '⛔',
        });

        if (!shouldClose) return;

        _uploadAborted = true;

        if (_uploadXhr) { _uploadXhr.abort(); _uploadXhr = null; }
        if (_uploadController) _uploadController.abort();

    }
    const modal = document.getElementById('uploadModal');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    document.getElementById('uploadStatusModal').style.display = 'none';
    document.getElementById('uploadStatusModal').setAttribute('aria-hidden', 'true');
    resetUploadState();
}

function updateModalUI(st) {
    const note = document.getElementById('storageNote');
    const urlWrap = document.getElementById('urlFieldWrap');
    const title = document.getElementById('modalTitle');
    const btn = document.getElementById('submitBtn');
    note.style.background = '';

    if(st === 'r2_protected') {
        title.textContent = 'R2 Protected';
        note.className = 'vl-storage-note'; note.textContent = 'Video được lưu trữ riêng tư và phát qua hệ thống có kiểm tra quyền truy cập.';
        urlWrap.style.display = 'none';
        btn.textContent = 'Tải lên R2';
    } else if(st === 'google_drive') {
        title.textContent = 'Google Drive';
        note.className = 'vl-storage-note success'; note.textContent = 'Video lưu trên Shared Drive. Service Account cần quyền thêm tệp và tải nội dung để hệ thống phát video.';
        urlWrap.style.display = 'none';
        btn.textContent = 'Tải lên Drive';
    } else {
        title.textContent = 'Liên kết công khai';
        note.className = 'vl-storage-note info'; note.textContent = 'Dán liên kết YouTube, Vimeo hoặc tải lên tệp công khai. Không dùng cho nội dung cần bảo mật.';
        urlWrap.style.display = 'block';
        btn.textContent = 'Lưu video';
    }
}

const VIDEO_LIBRARY_MAX_FILE_BYTES = {{ $videoMaxUploadBytes ?? 52428800 }};
const VIDEO_LIBRARY_MAX_FILE_MB = {{ $videoMaxUploadMb ?? 50 }};
let _confirmedLargeVideoFileKey = '';

function formatVideoLibraryFileSize(bytes) {
    return (bytes / 1048576).toFixed(2) + ' MB';
}

function clearVideoLibrarySelectedFile() {
    let fileInput = document.getElementById('vl_file');
    let fileInfo = document.getElementById('fileInfo');
    let detectRow = document.getElementById('detectRow');
    let thumbInput = document.getElementById('thumbInput');
    let thumbPreview = document.getElementById('thumbPreview');

    resetVlFilePicker(fileInput);
    fileInfo.style.display = 'none';
    detectRow.style.display = 'none';
    resetVlFilePicker(thumbInput);
    thumbPreview.removeAttribute('src');
    thumbPreview.style.display = 'none';
    document.getElementById('fi_name').textContent = '';
    document.getElementById('fi_size').textContent = '';
    document.getElementById('fi_dur').textContent = '';
    document.getElementById('det_dur').textContent = '--';
    document.getElementById('det_res').textContent = '--';
    document.getElementById('det_thumb').textContent = 'Đang tạo thumbnail...';
    document.getElementById('durInput').value = '0';
    _confirmedLargeVideoFileKey = '';
}

function getVideoLibraryFileKey(file) {
    if (!file) {
        return '';
    }

    return [file.name, file.size, file.lastModified].join('::');
}

async function confirmVideoLibraryLargeFile(file, options) {
    options = options || {};

    if (!file || file.size <= VIDEO_LIBRARY_MAX_FILE_BYTES) {
        return true;
    }

    let fileKey = getVideoLibraryFileKey(file);

    if (fileKey && fileKey === _confirmedLargeVideoFileKey) {
        return true;
    }

    let confirmed = await showVideoLibraryConfirm({
        title: 'File video có dung lượng lớn',
        message: 'File này vượt mốc khuyến nghị và có thể làm thời gian upload lâu hơn bình thường.\nBạn vẫn muốn tiếp tục upload chứ?',
        meta: 'Dung lượng hiện tại: ' + formatVideoLibraryFileSize(file.size) + ' • Mốc khuyến nghị: ' + VIDEO_LIBRARY_MAX_FILE_MB + ' MB',
        confirmText: 'Vẫn upload',
        cancelText: 'Chọn file khác',
        tone: 'warning',
        icon: '📁',
    });

    if (confirmed) {
        _confirmedLargeVideoFileKey = fileKey;

        return true;
    }

    if (typeof options.onInvalid === 'function') {
        options.onInvalid();
    } else {
        clearVideoLibrarySelectedFile();
    }

    vlToast('warning', 'Đã hủy upload file dung lượng ' + formatVideoLibraryFileSize(file.size) + '.', 5000);

    return false;
}

function getVideoLibraryErrorMessage(xhr, fallback) {
    let message = fallback || 'Upload thất bại. Vui lòng thử lại.';

    try {
        let response = JSON.parse(xhr.responseText || '{}');

        if (response.message) {
            return response.message;
        }

        if (response.error) {
            return response.error;
        }

        if (response.errors) {
            let firstKey = Object.keys(response.errors)[0];

            if (firstKey && response.errors[firstKey] && response.errors[firstKey][0]) {
                return response.errors[firstKey][0];
            }
        }
    } catch (error) {
    }

    return message;
}

let dz = document.getElementById('dropZone');
['dragenter','dragover'].forEach(e => dz.addEventListener(e, ev => { ev.preventDefault(); dz.classList.add('drag-over'); }));
['dragleave','drop'].forEach(e => dz.addEventListener(e, ev => { ev.preventDefault(); dz.classList.remove('drag-over'); }));
dz.addEventListener('drop', ev => {
    let f = ev.dataTransfer.files[0];

    if(f) { document.getElementById('vl_file').files = ev.dataTransfer.files; handleFile(f); }
});

document.getElementById('vl_file').addEventListener('change', function(e) {
    if(e.target.files[0]) handleFile(e.target.files[0]);
});

let _videoThumbnailReady = Promise.resolve();
let _videoThumbnailPreviewUrl = '';

function showVideoThumbnail(file) {
    if (_videoThumbnailPreviewUrl) URL.revokeObjectURL(_videoThumbnailPreviewUrl);
    _videoThumbnailPreviewUrl = URL.createObjectURL(file);
    const preview = document.getElementById('thumbPreview');
    preview.src = _videoThumbnailPreviewUrl;
    preview.style.display = 'inline-block';
}

document.getElementById('thumbInput').addEventListener('change', function() {
    delete this.dataset.autoGenerated;
    if (this.files[0]) {
        document.getElementById('detectRow').style.display = 'flex';
        showVideoThumbnail(this.files[0]);
        document.getElementById('det_thumb').textContent = 'Đã chọn ảnh đại diện';
    }
});

async function handleFile(f) {
    if (!await confirmVideoLibraryLargeFile(f)) return;
    const fileInput = document.getElementById('vl_file');
    if (fileInput.files[0] !== f) return;
    document.getElementById('durInput').value = '0';
    document.getElementById('fi_name').textContent = f.name;
    document.getElementById('fi_size').textContent = (f.size / 1048576).toFixed(2) + ' MB';
    document.getElementById('fileInfo').style.display = 'block';
    document.getElementById('detectRow').style.display = 'flex';
    document.getElementById('det_dur').textContent = 'Đang phân tích...';
    document.getElementById('det_res').textContent = '...';
    const thumbInput = document.getElementById('thumbInput');
    if (thumbInput.dataset.autoGenerated) {
        resetVlFilePicker(thumbInput);
        delete thumbInput.dataset.autoGenerated;
    }
    const hasManualThumbnail = () => thumbInput.files[0] && !thumbInput.dataset.autoGenerated;
    document.getElementById('det_thumb').textContent = hasManualThumbnail() ? 'Đã chọn ảnh đại diện' : 'Đang tạo thumbnail...';
    if (!hasManualThumbnail()) document.getElementById('thumbPreview').style.display = 'none';
    const nameInput = document.querySelector('#uploadForm [name="ten"]');
    if (nameInput && (!nameInput.value.trim() || nameInput.value === nameInput.dataset.generatedName)) {
        nameInput.value = f.name.replace(/\.[^.]+$/, '').replace(/[_-]/g, ' ');
        nameInput.dataset.generatedName = nameInput.value;
    }

    _videoThumbnailReady = new Promise(resolve => {
        const video = document.createElement('video');
        const sourceUrl = URL.createObjectURL(f);
        let finished = false;
        let attempt = 0;
        const current = () => fileInput.files[0] === f;
        const finish = () => {
            if (finished) return;
            finished = true;
            clearTimeout(timer);
            video.onloadedmetadata = video.onloadeddata = video.onseeked = video.onerror = null;
            video.removeAttribute('src');
            video.load();
            URL.revokeObjectURL(sourceUrl);
            resolve();
        };
        const fail = () => {
            if (current() && !hasManualThumbnail()) {
                document.getElementById('det_thumb').textContent = 'Không tạo được ảnh từ video này. Vui lòng chọn ảnh đại diện.';
            }
            finish();
        };
        const timer = setTimeout(fail, 12000);
        video.preload = 'auto';
        video.muted = true;
        video.playsInline = true;
        video.onloadedmetadata = () => {
            if (!current()) { finish(); return; }
            if (Number.isFinite(video.duration) && video.duration > 0) {
                document.getElementById('durInput').value = Math.round(video.duration);
                const duration = Math.floor(video.duration / 60) + ':' + String(Math.floor(video.duration % 60)).padStart(2, '0');
                document.getElementById('det_dur').textContent = duration;
                document.getElementById('fi_dur').textContent = '| ' + duration;
            }
        };
        video.onloadeddata = () => {
            video.onloadeddata = null;
            if (!current() || hasManualThumbnail()) { finish(); return; }
            if (!video.videoWidth || !video.videoHeight || !Number.isFinite(video.duration)) { fail(); return; }
            document.getElementById('det_res').textContent = video.videoWidth + ' × ' + video.videoHeight;
            video.currentTime = Math.min(1, video.duration * 0.1);
        };
        video.onseeked = () => {
            if (!current() || hasManualThumbnail()) { finish(); return; }
            if (video.readyState < 2 || !video.videoWidth || !video.videoHeight) { fail(); return; }
            try {
                const canvas = document.createElement('canvas');
                const scale = Math.min(1, 640 / video.videoWidth);
                canvas.width = Math.max(1, Math.round(video.videoWidth * scale));
                canvas.height = Math.max(1, Math.round(video.videoHeight * scale));
                const context = canvas.getContext('2d', {willReadFrequently: true});
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const pixels = context.getImageData(0, 0, canvas.width, canvas.height).data;
                let min = 255, max = 0;
                for (let i = 0; i < pixels.length; i += 16) {
                    const brightness = (pixels[i] + pixels[i + 1] + pixels[i + 2]) / 3;
                    min = Math.min(min, brightness);
                    max = Math.max(max, brightness);
                }
                if (max < 12 || max - min < 8) {
                    attempt++;
                    if (attempt < 3) { video.currentTime = video.duration * (attempt === 1 ? 0.35 : 0.6); return; }
                    fail();
                    return;
                }
                canvas.toBlob(blob => {
                    if (finished) return;
                    if (!blob || !current() || hasManualThumbnail()) { finish(); return; }
                    const thumbnail = new File([blob], 'auto_thumb.jpg', {type: 'image/jpeg'});
                    const transfer = new DataTransfer();
                    transfer.items.add(thumbnail);
                    thumbInput.files = transfer.files;
                    thumbInput.dataset.autoGenerated = 'true';
                    syncVlFilePickerLabel(thumbInput, thumbnail.name);
                    showVideoThumbnail(thumbnail);
                    document.getElementById('det_thumb').textContent = 'Đã tạo ảnh đại diện';
                    finish();
                }, 'image/jpeg', 0.85);
            } catch (e) { fail(); }
        };
        video.onerror = fail;
        video.src = sourceUrl;
    });
}

async function ensureVideoDuration(file) {
    const durationInput = document.getElementById('durInput');

    if (!file || Number(durationInput.value) > 0) {
        return;
    }

    const video = document.createElement('video');
    const objectUrl = URL.createObjectURL(file);

    await new Promise(function (resolve) {
        let completed = false;
        const timeout = setTimeout(function () {
            finish(0);
        }, 10000);

        function finish(duration) {
            if (completed) {
                return;
            }

            completed = true;
            clearTimeout(timeout);
            video.removeAttribute('src');
            video.load();
            URL.revokeObjectURL(objectUrl);

            if (duration > 0) {
                durationInput.value = String(duration);
                const minutes = Math.floor(duration / 60);
                const seconds = String(duration % 60).padStart(2, '0');
                const formatted = minutes + ':' + seconds;
                document.getElementById('det_dur').textContent = formatted;
                document.getElementById('fi_dur').textContent = '| ⏱ ' + formatted;
            }

            resolve();
        }

        video.preload = 'metadata';
        video.onloadedmetadata = function () {
            finish(Number.isFinite(video.duration) ? Math.round(video.duration) : 0);
        };
        video.onerror = function () {
            finish(0);
        };
        video.src = objectUrl;
    });
}

function setVlFieldInvalid(input, errorMsg) {
    if (window.CenterValidation) {
        window.CenterValidation.showError(input, errorMsg);
    }
}

function getSelectedVideoSubjectId(form) {
    const subjectSelect = form.querySelector('[name="monhoc_id"]');
    if (!subjectSelect) {
        return '';
    }

    if (subjectSelect.value) {
        return subjectSelect.value;
    }

    const picker = subjectSelect.closest('[data-center-form-select], [data-center-searchable-select]');
    const selectedOption = picker ? picker.querySelector('.center-form-select__option.is-selected, .center-ss__option.is-selected') : null;
    let selectedValue = selectedOption ? selectedOption.dataset.value : '';

    if (!selectedValue && picker) {
        const visibleLabel = picker.querySelector('.center-form-select__button span, .center-ss__button span');
        const selectedLabel = visibleLabel ? visibleLabel.textContent.trim() : '';
        const matchingOption = Array.from(subjectSelect.options).find(function(option) {
            return option.value && option.text.trim() === selectedLabel;
        });
        selectedValue = matchingOption ? matchingOption.value : '';
    }

    if (selectedValue) {
        subjectSelect.value = selectedValue;
        subjectSelect.dispatchEvent(new Event('change', { bubbles: true }));
    }

    return subjectSelect.value;
}

let _uploading = false;
let _uploadPreparing = false;
let _uploadXhr = null;
let _uploadAborted = false;
let _uploadController = null;
let _uploadFeedbackRedirect = '';

function showUploadFeedback() {
    const modal = document.getElementById('uploadStatusModal');
    document.body.appendChild(modal);
    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
    _uploadFeedbackRedirect = '';
    document.getElementById('uploadStatusMessage').textContent = 'Đang tải video. Vui lòng không đóng trang.';
    document.getElementById('uploadStatusAction').textContent = 'Hủy tải lên';
    const bar = document.getElementById('progressBar');
    bar.style.width = '0%';
    bar.style.background = '';
    bar.textContent = '0%';
    document.getElementById('uploadProgress').removeAttribute('aria-valuenow');
    document.getElementById('uploadStatusAction').focus();
}

function finishUploadFeedback(success, message, redirect = '') {
    resetUploadState();
    _uploadFeedbackRedirect = success ? redirect : '';
    document.getElementById('uploadStatusMessage').textContent = success ? 'Tải video lên thành công' : 'Tải video lên thất bại';
    document.getElementById('progressText').textContent = message;
    document.getElementById('uploadProgress').style.display = 'none';
    document.getElementById('progressText').style.display = 'block';
    document.getElementById('uploadStatusAction').textContent = success ? 'Xem danh sách video' : 'Quay lại để thử lại';
    document.getElementById('uploadStatusAction').focus();
}

function closeUploadFeedback() {
    if (_uploading) {
        closeUploadModal();
        return;
    }

    const modal = document.getElementById('uploadStatusModal');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    if (_uploadFeedbackRedirect) {
        window.location.href = _uploadFeedbackRedirect;
        return;
    }

    document.getElementById('submitBtn').focus();
}

async function doUpload() {
    if (_uploading || _uploadPreparing) return;

    let form = document.getElementById('uploadForm');
    let tenInput = form.querySelector('[name="ten"]');
    let dropZone = document.getElementById('dropZone');
    let fileInput = document.getElementById('vl_file');
    let selectedFile = fileInput ? fileInput.files[0] : null;

    if (tenInput && !tenInput.value.trim() && selectedFile) {
        tenInput.value = selectedFile.name.replace(/\.[^.]+$/, '').replace(/[_-]/g, ' ');
    }

    if (!tenInput || !tenInput.value.trim()) {
        setVlFieldInvalid(tenInput, 'Vui lòng nhập tên video bài giảng');
        return;
    }

    const subjectInput = form.querySelector('[name="monhoc_id"]');
    const subjectId = getSelectedVideoSubjectId(form);

    if (!subjectInput || !subjectId) {
        setVlFieldInvalid(
            subjectInput ? subjectInput.closest('.center-form-select, .center-ss') : null,
            'Vui lòng chọn môn học cho video'
        );
        return;
    }

    if (selectedFile) {
        _uploadPreparing = true;

        try {
            await _videoThumbnailReady;
            await ensureVideoDuration(selectedFile);
        } finally {
            _uploadPreparing = false;
        }
    }

    let storageType = document.getElementById('modalStorageType').value;
    let urlVal = document.getElementById('urlField') ? document.getElementById('urlField').value.trim() : '';

    if (storageType === 'google_drive' || storageType === 'r2_protected') {
        if (!selectedFile) {
            setVlFieldInvalid(dropZone || fileInput, 'Vui lòng chọn tệp video để upload');
            return;
        }
        if (storageType === 'google_drive') {
            if (!await confirmVideoLibraryLargeFile(selectedFile)) { return; }
            doChunkedDriveUpload(form, selectedFile, subjectId);
            return;
        }
    } else if (storageType === 'public') {
        if (!selectedFile && !urlVal) {
            setVlFieldInvalid(dropZone || fileInput, 'Vui lòng chọn tệp video hoặc dán link URL');
            return;
        }
    } else {
        if (!selectedFile && !urlVal) {
            setVlFieldInvalid(dropZone || fileInput, 'Vui lòng chọn tệp video để upload');
            return;
        }
    }

    if (selectedFile && !await confirmVideoLibraryLargeFile(selectedFile)) { return; }

    _uploading = true;
    _uploadAborted = false;
    showUploadFeedback();
    let btn = document.getElementById('submitBtn');
    let cancelBtn = document.getElementById('cancelBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang upload...';
    cancelBtn.textContent = 'Hủy tải lên';

    let progressDiv = document.getElementById('uploadProgress');
    let progressBar = document.getElementById('progressBar');
    let progressText = document.getElementById('progressText');
    progressDiv.style.display = 'block';
    progressText.style.display = 'block';

    let formData = new FormData(form);
    formData.set('ten', tenInput.value.trim());
    formData.set('monhoc_id', subjectId);
    formData.set('storage_type', storageType);
    formData.set('_redirect', '/admincp/center/video-library?storage_type=' + encodeURIComponent(storageType));
    let xhr = new XMLHttpRequest();
    _uploadXhr = xhr;
    let startTime = Date.now();

    xhr.upload.onprogress = function(e) {
        if (!e.lengthComputable) return;

        let pct = Math.round(e.loaded / e.total * 100);
        progressBar.style.width = pct + '%';
        progressBar.textContent = pct + '%';
        progressDiv.setAttribute('aria-valuenow', String(pct));

        let elapsed = (Date.now() - startTime) / 1000;
        let speed = e.loaded / elapsed;
        let remaining = (e.total - e.loaded) / speed;
        let speedStr = speed > 1048576 ? (speed/1048576).toFixed(1)+' MB/s' : (speed/1024).toFixed(0)+' KB/s';
        let loadedMB = (e.loaded/1048576).toFixed(1);
        let totalMB = (e.total/1048576).toFixed(1);
        let etaStr = remaining > 60 ? Math.floor(remaining/60)+'p '+Math.floor(remaining%60)+'s' : Math.floor(remaining)+'s';
        progressText.textContent = loadedMB+'/'+totalMB+' MB • '+speedStr+' • Còn ~'+etaStr;
    };

    xhr.onload = function() {
        let payload = null;
        try { payload = JSON.parse(xhr.responseText); } catch (e) {}
        if (xhr.status >= 200 && xhr.status < 300 && payload && payload.success === true) {
            progressBar.style.width = '100%';
            progressBar.textContent = '✅ Hoàn thành!';
            progressBar.style.background = 'linear-gradient(90deg,#059669,#10b981)';
            finishUploadFeedback(true, 'Video đã được lưu. Nhấn bên dưới để xem danh sách.', formData.get('_redirect') || '/admincp/center/video-library');
        } else {
            const errorMessage = payload && payload.message ? payload.message : getVideoLibraryErrorMessage(xhr, 'Máy chủ chưa xác nhận tải thành công. Kiểm tra danh sách trước khi thử lại.');
            let errBanner = document.getElementById('vl_errorBanner');
            if (errBanner) {
                errBanner.textContent = '❌ ' + errorMessage;
                errBanner.style.display = 'block';
            }
            progressDiv.style.display = 'none';
            vlToast('error', errorMessage, 7000);
            finishUploadFeedback(false, errorMessage);
        }
    };

    xhr.onerror = function() {
        progressBar.style.background = '#ef4444';
        progressBar.textContent = '❌ Lỗi kết nối';
        progressText.textContent = 'Không thể kết nối server. Vui lòng thử lại.';
        finishUploadFeedback(false, 'Không thể kết nối máy chủ. Vui lòng kiểm tra mạng và thử lại.');
    };

    xhr.onabort = function() {
        progressBar.style.width = '100%';
        progressBar.style.background = '#f59e0b';
        progressBar.textContent = '⛔ Đã hủy';
        progressText.textContent = 'Upload đã bị hủy bởi người dùng.';
        resetUploadState();
    };

    xhr.open('POST', form.action);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(formData);
}

function handleDriveAuthRequired(response, progressBar, progressText) {
    if (!response || !response.requires_auth) {
        return false;
    }

    const message = response.message || 'Google Drive chưa được ủy quyền. Vui lòng kết nối lại.';
    progressBar.style.background = '#f59e0b';
    progressBar.textContent = '⚠️ Cần kết nối';
    progressText.textContent = message;
    finishUploadFeedback(false, message);

    return true;
}

async function checkDriveConnectionLive() {
    vlToast('info', 'Đang kiểm tra kết nối Google Drive...', 3000);
    try {
        let r = await fetch('/google-drive-test');
        let data = await r.json();
        let conn = data.connection || {};
        if (conn.ok) {
            let msg = '✅ Kết nối Google Drive hoạt động tốt!';
            if (conn.email) {
                msg += ' Tài khoản: ' + conn.email;
            }
            if (conn.folder_name) {
                msg += ' • Thư mục: ' + conn.folder_name;
            } else if (conn.folder_id) {
                msg += ' • Thư mục: ' + (conn.folder_accessible ? 'OK' : '⚠️ Chưa cấp quyền');
            }
            if (conn.storage_used_gb !== null && conn.storage_total_gb !== null) {
                msg += ' • Dung lượng: ' + conn.storage_used_gb + ' GB / ' + conn.storage_total_gb + (typeof conn.storage_total_gb === 'number' ? ' GB' : '');
            }
            vlToast('success', msg, 8000);
        } else {
            vlToast('error', '❌ Lỗi kết nối Google Drive: ' + (conn.error || 'Không xác định'), 8000);
        }
    } catch (e) {
        vlToast('error', '❌ Không thể kiểm tra: ' + e.message, 6000);
    }
}

/**
 * Chunked resumable upload for Google Drive.
 * Sends 5 MB chunks sequentially; progress bar reflects actual bytes sent to Drive.
 */
async function doChunkedDriveUpload(form, file, selectedSubjectId = '') {
    _uploading = true;
    _uploadAborted = false;
    _uploadController = new AbortController();
    const uploadSignal = _uploadController.signal;
    showUploadFeedback();

    let btn = document.getElementById('submitBtn');
    let cancelBtn = document.getElementById('cancelBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang upload...';
    cancelBtn.textContent = 'Hủy tải lên';

    let progressDiv = document.getElementById('uploadProgress');
    let progressBar = document.getElementById('progressBar');
    let progressText = document.getElementById('progressText');
    progressDiv.style.display = 'block';
    progressText.style.display = 'block';
    progressBar.style.width = '0%';
    progressBar.textContent = '0%';
    progressText.textContent = 'Đang khởi tạo phiên upload Google Drive...';

    let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let redirectTo = form.querySelector('[name=_redirect]') ? form.querySelector('[name=_redirect]').value : '/admincp/center/video-library';

    let ten = form.querySelector('[name="ten"]').value.trim();
    let mo_ta = form.querySelector('[name=mo_ta]') ? form.querySelector('[name=mo_ta]').value : '';
    let duration_seconds = form.querySelector('[name=duration_seconds]') ? form.querySelector('[name=duration_seconds]').value : '0';
    let monhoc_id = selectedSubjectId || getSelectedVideoSubjectId(form);
    let category_id = form.querySelector('[name=category_id]') ? form.querySelector('[name=category_id]').value : '';
    let tags = form.querySelector('[name=tags]') ? form.querySelector('[name=tags]').value : '';

    let filename = file.name;
    let fileSize = file.size;
    let mimeType = file.type || 'video/mp4';

    let initResp;
    try {
        let r = await fetch('/admincp/center/drive-upload/init', {
            method: 'POST',
            signal: uploadSignal,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                filename,
                filesize: fileSize,
                mimetype: mimeType,
                ten,
                monhoc_id,
            }),
        });
        initResp = await r.json();
        if (!r.ok) initResp.success = false;
    } catch (e) {
        if (uploadSignal.aborted) return;
        progressBar.style.background = '#ef4444';
        progressBar.textContent = '❌ Lỗi';
        progressText.textContent = 'Không thể khởi tạo phiên upload: ' + e.message;
        vlToast('error', 'Không thể khởi tạo phiên upload: ' + e.message, 7000);
        finishUploadFeedback(false, 'Không thể khởi tạo phiên tải lên. Vui lòng kiểm tra kết nối và thử lại.');
        return;
    }

    if (uploadSignal.aborted) return;

    if (!initResp.success) {
        if (handleDriveAuthRequired(initResp, progressBar, progressText)) {
            return;
        }

        const initMessage = initResp.message || 'Không rõ lý do';
        progressBar.style.background = '#ef4444';
        progressBar.textContent = '❌ Lỗi';
        progressText.textContent = 'Lỗi khởi tạo Drive: ' + initMessage;
        vlToast('error', initMessage, 7000);
        finishUploadFeedback(false, initMessage);
        return;
    }

    let sessionUri = initResp.session_uri;
    let CHUNK_SIZE = 5 * 1024 * 1024; // 5 MB
    let offset = 0;
    let startTime = Date.now();

    progressText.textContent = 'Đang gửi dữ liệu lên Google Drive...';

    while (offset < fileSize) {
        if (_uploadAborted) {
            progressBar.style.background = '#f59e0b';
            progressBar.textContent = '⛔ Đã hủy';
            progressText.textContent = 'Upload đã bị hủy.';
            resetUploadState();
            return;
        }

        let chunkEnd = Math.min(offset + CHUNK_SIZE, fileSize);
        let chunk = file.slice(offset, chunkEnd);

        let isLast = chunkEnd >= fileSize;
        let url = '/admincp/center/drive-upload/chunk';

        if (isLast) {
            let params = new URLSearchParams({
                ten,
                filename: file.name,
                mo_ta,
                duration_seconds,
                monhoc_id,
                category_id,
                tags,
                _redirect: redirectTo,
            });
            url += '?' + params.toString();
        }

        let chunkResp;
        try {
            const headers = {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'X-Drive-Session-Uri': sessionUri,
                'X-Chunk-Start': String(offset),
                'X-Total-Size': String(fileSize),
                'X-Mime-Type': mimeType,
            };
            let body = chunk;
            const thumbnail = document.getElementById('thumbInput').files[0];
            if (isLast && thumbnail) {
                body = new FormData();
                body.append('chunk', chunk, 'video-chunk.bin');
                body.append('thumbnail', thumbnail);
            } else {
                headers['Content-Type'] = mimeType;
            }
            let r = await fetch(url, {
                method: 'POST',
                signal: uploadSignal,
                headers,
                body,
            });
            chunkResp = await r.json();
            if (!r.ok) chunkResp.success = false;
        } catch (e) {
            if (uploadSignal.aborted) return;
            progressBar.style.background = '#ef4444';
            progressBar.textContent = '❌ Lỗi kết nối';
            progressText.textContent = 'Lỗi gửi chunk: ' + e.message;
            vlToast('error', 'Lỗi gửi chunk: ' + e.message, 7000);
            finishUploadFeedback(false, 'Gửi dữ liệu video thất bại. Vui lòng kiểm tra kết nối và thử lại.');
            return;
        }

        if (uploadSignal.aborted) return;

        if (!chunkResp.success) {
            if (handleDriveAuthRequired(chunkResp, progressBar, progressText)) {
                return;
            }

            const chunkMessage = chunkResp.message || 'Server error';
            progressBar.style.background = '#ef4444';
            progressBar.textContent = '❌ Lỗi';
            progressText.textContent = 'Lỗi upload: ' + chunkMessage;
            vlToast('error', chunkMessage, 7000);
            finishUploadFeedback(false, chunkMessage);
            return;
        }

        const nextOffset = Number(chunkResp.next_offset !== undefined ? chunkResp.next_offset : chunkEnd);
        if (!Number.isFinite(nextOffset) || nextOffset <= offset || nextOffset > fileSize) {
            finishUploadFeedback(false, 'Máy chủ trả về tiến độ tải không hợp lệ. Vui lòng thử lại.');
            return;
        }
        offset = nextOffset;

        let pct = Math.min(99, Math.round(offset / fileSize * 100));
        progressBar.style.width = pct + '%';
        progressBar.textContent = pct + '%';
        progressDiv.setAttribute('aria-valuenow', String(pct));

        let elapsed = (Date.now() - startTime) / 1000;

        if (elapsed > 0) {
            let speed = offset / elapsed;
            let remaining = (fileSize - offset) / speed;
            let speedStr = speed > 1048576 ? (speed/1048576).toFixed(1)+' MB/s' : (speed/1024).toFixed(0)+' KB/s';
            let loadedMB = (offset/1048576).toFixed(1);
            let totalMB = (fileSize/1048576).toFixed(1);
            let etaStr = remaining > 60 ? Math.floor(remaining/60)+'p '+Math.floor(remaining%60)+'s' : Math.floor(remaining)+'s';
            progressText.textContent = loadedMB+'/'+totalMB+' MB • '+speedStr+' • Còn ~'+etaStr;
        }

        if (chunkResp.done) {
            progressBar.style.width = '100%';
            progressBar.textContent = '✅ Hoàn thành!';
            progressBar.style.background = 'linear-gradient(90deg,#059669,#10b981)';
            finishUploadFeedback(true, 'Video đã được lưu. Nhấn bên dưới để xem danh sách.', chunkResp.redirect || redirectTo);
            return;
        }
    }

    finishUploadFeedback(false, 'Đã gửi dữ liệu nhưng máy chủ chưa xác nhận lưu video. Vui lòng kiểm tra danh sách trước khi thử lại.');
}

function resetUploadState() {
    _uploading = false;
    _uploadXhr = null;
    _uploadController = null;
    let btn = document.getElementById('submitBtn');
    btn.disabled = false;
    updateModalUI(document.getElementById('modalStorageType').value);
    let cancelBtn = document.getElementById('cancelBtn');
    cancelBtn.textContent = 'Hủy';
    cancelBtn.style.display = '';
}

function previewVideo(id, st, url, durationSeconds) {
    let c = document.getElementById('previewContent');
    let po = document.getElementById('previewOverlay');
    setPreviewDuration(durationSeconds);

    if (window._previewDurationObserver) {
        window._previewDurationObserver.disconnect();
    }

    window._previewDurationObserver = new MutationObserver(function() {
        let video = c.querySelector('video');

        if (video && !video.dataset.durationObserverAttached) {
            video.dataset.durationObserverAttached = 'true';
            video.addEventListener('loadedmetadata', function() {
                if (video.duration && Number.isFinite(video.duration)) {
                    setPreviewDuration(video.duration);
                }
            }, { once: true });
        }
    });
    window._previewDurationObserver.observe(c, { childList: true, subtree: true });

    document.body.appendChild(po);
    po.style.display = 'flex';
    po.classList.add('show');

    c.innerHTML = '<div style="color:#fff;text-align:center"><div style="width:36px;height:36px;border:3px solid rgba(255,255,255,.2);border-top-color:var(--primary-color);border-radius:50%;animation:vlSpin .7s linear infinite;margin:0 auto 12px"></div><p style="font-size:13px;opacity:.7">Đang tải preview...</p></div>';

    if (st === 'google_drive') {
        let fileId = '';

        if (url) {
            let m = url.match(/\/d\/([a-zA-Z0-9_-]+)/);
            if (m) {
                fileId = m[1];
            } else if (/^[a-zA-Z0-9_-]{10,}$/.test(url.trim())) {
                fileId = url.trim();
            }
        }

        if (!fileId) {
            c.innerHTML = '<p style="color:#fca5a5;font-size:14px;text-align:center"><i class="fa fa-exclamation-triangle" style="font-size:28px;display:block;margin-bottom:8px"></i>Video Google Drive chưa có đường dẫn hợp lệ.<br><span style="font-size:11px;opacity:.6">url: '+(url||'null')+'</span></p>';
            return;
        }

        const video = document.createElement('video');
        video.controls = true;
        video.autoplay = true;
        video.style.cssText = 'width:900px;max-width:90vw;max-height:80vh;border-radius:12px;background:#000';
        video.addEventListener('error', () => {
            if (!c.contains(video)) return;

            const message = document.createElement('p');
            message.style.cssText = 'color:#fca5a5;font-size:14px;text-align:center;max-width:600px;padding:24px';
            message.textContent = 'Không tải được video. Kiểm tra quyền đọc/tải của Service Account trên Shared Drive hoặc kết nối máy chủ.';
            c.replaceChildren(message);
        }, { once: true });
        video.src = '/admincp/center/api/center/video-stream/' + id;
        c.replaceChildren(video);
        return;
    }

    if (st === 'r2_protected') {
        fetch('/admincp/center/api/center/admin-video-url/' + id)
            .then(r => {
                if (!r.ok) {
                    throw new Error('Unable to get protected video URL');
                }

                return r.json();
            })
            .then(d => {
                let sources = [d.signed_url, d.stream_url].filter(Boolean);

                if (!sources.length) {
                    c.innerHTML = '<p style="color:#fca5a5;font-size:14px;text-align:center"><i class="fa fa-exclamation-triangle" style="font-size:28px;display:block;margin-bottom:8px"></i>Không thể tạo URL phát video. Kiểm tra file trên R2.</p>';

                    return;
                }

                let video = document.createElement('video');
                video.controls = true;
                video.autoplay = true;
                video.style.cssText = 'width:900px;max-width:90vw;max-height:80vh;border-radius:12px;background:#000';

                let sourceIndex = 0;
                video.addEventListener('error', function() {
                    sourceIndex += 1;

                    if (sourceIndex < sources.length) {
                        video.src = sources[sourceIndex];
                        video.load();

                        return;
                    }

                    c.innerHTML = '<p style="color:#fca5a5;padding:20px;text-align:center"><i class="fa fa-exclamation-triangle" style="font-size:28px;display:block;margin-bottom:8px"></i>Không thể phát file video gốc. Hãy kiểm tra định dạng hoặc quyền truy cập file.</p>';
                });
                video.src = sources[sourceIndex];
                c.replaceChildren(video);
            }).catch(function() {
                c.innerHTML = '<p style="color:#fca5a5;font-size:14px;text-align:center">Không thể kết nối để lấy video. Vui lòng thử lại.</p>';
            });
        return;
    }

    if (!url || (!url.startsWith('http') && !url.startsWith('/'))) {
        c.innerHTML = '<p style="color:#fca5a5;font-size:14px;text-align:center"><i class="fa fa-exclamation-triangle" style="font-size:28px;display:block;margin-bottom:8px"></i>Video chưa có đường dẫn hợp lệ.<br><span style="font-size:11px;opacity:.6">storage_type: '+st+' | url: '+(url||'null')+'</span></p>';
        return;
    }

    let embedUrl = getVideoLibraryEmbedUrl(url);

    if (embedUrl) {
        c.innerHTML = '<iframe src="'+embedUrl+'" width="900" height="520" style="border:none;border-radius:12px" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>';
    } else {
        c.innerHTML = '<video controls autoplay style="max-width:90vw;max-height:80vh;border-radius:12px"><source src="'+url+'"></video>';
    }
}

function getVideoLibraryEmbedUrl(url) {
    return getVideoLibraryYoutubeEmbedUrl(url) || getVideoLibraryVimeoEmbedUrl(url);
}

function setPreviewDuration(durationSeconds) {
    let durationLabel = document.getElementById('previewDuration');
    let duration = Math.round(Number(durationSeconds) || 0);

    if (duration <= 0) {
        durationLabel.hidden = true;
        durationLabel.textContent = '';

        return;
    }

    let hours = Math.floor(duration / 3600);
    let minutes = Math.floor((duration % 3600) / 60);
    let seconds = duration % 60;
    let formatted = hours > 0
        ? hours + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0')
        : minutes + ':' + String(seconds).padStart(2, '0');

    durationLabel.textContent = 'Thời lượng: ' + formatted;
    durationLabel.hidden = false;
}

function getVideoLibraryYoutubeEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let host = parsed.hostname.toLowerCase();
        let path = parsed.pathname.replace(/^\/+/, '');
        let videoId = '';

        if (host.includes('youtu.be')) {
            videoId = path.split('/')[0] || '';
        } else if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
            if (path.startsWith('embed/')) {
                videoId = path.split('/')[1] || '';
            } else if (path.startsWith('shorts/')) {
                videoId = path.split('/')[1] || '';
            } else {
                videoId = parsed.searchParams.get('v') || '';
            }
        }

        if (!/^[a-zA-Z0-9_-]+$/.test(videoId)) {
            return '';
        }

        return 'https://www.youtube-nocookie.com/embed/' + videoId + '?autoplay=1&rel=0';
    } catch (error) {
        return '';
    }
}

function getVideoLibraryVimeoEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let match = parsed.pathname.match(/\/(?:video\/)?(\d+)/);

        if (!parsed.hostname.toLowerCase().includes('vimeo.com') || !match) {
            return '';
        }

        return 'https://player.vimeo.com/video/' + match[1] + '?autoplay=1';
    } catch (error) {
        return '';
    }
}
function closePreview() {
    if (window._previewFallbackTimer) {
        clearTimeout(window._previewFallbackTimer);
        window._previewFallbackTimer = null;
    }

    if (window._previewHlsInstance) {
        try { window._previewHlsInstance.destroy(); } catch (e) {}
        window._previewHlsInstance = null;
    }
    let po = document.getElementById('previewOverlay');
    po.classList.remove('show');
    po.style.display = 'none';
    document.getElementById('previewContent').innerHTML = '';
    document.getElementById('previewDuration').hidden = true;

    if (window._previewDurationObserver) {
        window._previewDurationObserver.disconnect();
    }
}
document.getElementById('previewOverlay').addEventListener('click', function(e) { if(e.target === this) closePreview(); });
document.addEventListener('keydown', function(e) {
    if (_videoConfirmOpen) return;

    const statusModal = document.getElementById('uploadStatusModal');
    const editModal = document.getElementById('editModal');
    const usageModal = document.getElementById('usageModal');
    const repairModal = document.getElementById('durationRepairModal');
    const modal = repairModal.getAttribute('aria-hidden') === 'false' ? repairModal
        : usageModal.getAttribute('aria-hidden') === 'false' ? usageModal
        : statusModal.getAttribute('aria-hidden') === 'false' ? statusModal
        : editModal.getAttribute('aria-hidden') === 'false' ? editModal : document.getElementById('uploadModal');
    if (modal.getAttribute('aria-hidden') === 'true') return;

    if (e.key === 'Escape') {
        if (modal === repairModal) closeDurationRepair();
        else if (modal === statusModal) closeUploadFeedback();
        else if (modal === usageModal) closeUsageModal();
        else if (modal === editModal) closeEditModal();
        else closeUploadModal();
    } else if (e.key === 'Tab') {
        const controls = Array.from(modal.querySelectorAll('button, input, textarea, select, [tabindex="0"]'))
            .filter(control => !control.disabled && control.getClientRects().length > 0);
        const first = controls[0];
        const last = controls[controls.length - 1];
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    }
});

let _csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let _currentEditId = null;

const _toastIcons = {success:'✅',error:'❌',warning:'⚠️',info:'ℹ️'};
const _toastTitles = {success:'Thành công',error:'Lỗi',warning:'Cảnh báo',info:'Thông báo'};
function vlToast(type, msg, duration) {
    duration = duration || 4000;
    const container = document.getElementById('toastContainer');
    const el = document.createElement('div');
    el.className = 'vl-toast ' + (type || 'info');
    el.style.setProperty('--toast-dur', duration + 'ms');
    el.innerHTML = '<span class="t-icon">' + (_toastIcons[type]||'ℹ️') + '</span>'
        + '<div class="t-body"><div class="t-title">' + (_toastTitles[type]||'Thông báo') + '</div><div class="t-msg">' + msg + '</div></div>'
        + '<button class="t-close" onclick="this.parentElement.remove()">✕</button>';
    container.appendChild(el);
    setTimeout(function() {
        el.classList.add('hiding');
        setTimeout(function() { el.remove(); }, 350);
    }, duration);
}

async function deleteVideo(id, name) {
    try {
        let usageResponse = await fetch('/admincp/center/bai-giang/'+id+'/usage');
        let usageData = await usageResponse.json();

        if (!usageData.can_delete) {
            showUsageModal(usageData, name);
            return;
        }
    } catch (error) {
    }

    let shouldDelete = await showVideoLibraryConfirm({
        title: 'Xóa video này?',
        message: 'Video "' + name + '" sẽ bị xóa khỏi thư viện.',
        meta: 'Hành động này không thể hoàn tác.',
        confirmText: 'Xóa video',
        cancelText: 'Giữ lại',
        tone: 'danger',
        icon: '🗑️',
    });

    if (!shouldDelete) {
        return;
    }

    fetch('/admincp/center/bai-giang/'+id+'/xoa', {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': _csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
    }).then(r => r.json()).then(res => {
        if (res.success) {
            vlToast('success', 'Đã xóa video "' + name + '"');
            const card = document.querySelector('.vl-card[data-id="'+id+'"]');

            if (card) { card.style.transition='all .4s'; card.style.opacity='0'; card.style.transform='scale(.9)'; }
            
            setTimeout(function() { window.location.reload(); }, 1500);
        } else {
            vlToast('error', res.message || 'Không thể xóa video');
        }
    }).catch(function() { vlToast('error', 'Lỗi kết nối server'); });
}

function showUsageModal(data, name) {
    document.getElementById('usageMsg').textContent = 'Video "'+name+'" đang được sử dụng tại '+data.usage_count+' nơi. Vui lòng gỡ video khỏi các nơi này trước khi xóa.';
    let list = document.getElementById('usageList');
    list.innerHTML = '';
    (data.usages||[]).forEach(u => {
        let li = document.createElement('li');
        li.innerHTML = '<span class="u-badge '+u.type+'">'+u.type+'</span><span>'+u.label+(u.detail ? ' — '+u.detail : '')+'</span>'
            + (u.link ? '<a href="'+u.link+'" target="_blank" style="margin-left:auto;font-size:11px;color:#3b82f6">Xem →</a>' : '');
        list.appendChild(li);
    });
    const modal = document.getElementById('usageModal');
    document.body.appendChild(modal);
    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
    modal.querySelector('.center-form-modal-close').focus();
}
function closeUsageModal() {
    document.getElementById('usageModal').style.display = 'none';
    document.getElementById('usageModal').setAttribute('aria-hidden', 'true');
}

function editVideo(id, focusDuration = false) {
    _currentEditId = id;
    const modal = document.getElementById('editModal');
    modal.querySelector('.center-form-modal-head p').textContent = 'Đang tải thông tin video...';
    switchEditTab('info', document.querySelector('.vl-tab-bar button'));
    document.body.appendChild(modal);
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');
    modal.querySelector('.center-form-modal-close').focus();
    document.getElementById('editSubmitBtn').disabled = true;
    fetch('/admincp/center/bai-giang/'+id+'/json', {
        headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
    }).then(function(r) {
            if (!r.ok) {
                return r.text().then(function(txt) {
                    try { const j = JSON.parse(txt); throw new Error(j.error || j.message || 'Server error '+r.status); }
                    catch(pe) { if (pe.message) throw pe; throw new Error('Server error '+r.status); }
                });
            }
            return r.json();
        })
        .then(function(d) {
            if (_currentEditId !== id || modal.getAttribute('aria-hidden') === 'true') return;
            if (d.error) { vlToast('error', d.error); return; }

            document.getElementById('ed_ten').value = d.ten || '';
            document.getElementById('ed_mo_ta').value = d.mo_ta || '';
            document.getElementById('ed_monhoc_id').value = d.monhoc_id || '';
            document.getElementById('ed_duration').value = d.duration_seconds || 0;
            document.getElementById('ed_duration').dataset.sourceUrl = d.url || d.file_path || '';
            document.getElementById('ed_tags').value = d.tags || '';
            document.getElementById('ed_is_active').value = d.is_active != null ? String(d.is_active) : '1';
            document.getElementById('ed_storage_type').value = d.storage_type || 'r2_protected';
            document.getElementById('ed_url').value = d.url || d.file_path || '';
            document.getElementById('ed_url_wrap').style.display = d.storage_type === 'public' ? '' : 'none';
            const catSel = document.getElementById('ed_category_id');

            if (catSel) {
                catSel.value = d.category_id || '';
            }

            syncVlFormSelect('ed_monhoc_id');
            syncVlFormSelect('ed_category_id');
            syncVlFormSelect('ed_is_active');
            resetVlFilePicker(document.getElementById('ed_thumbnail'));
            
            document.getElementById('editFormWrap').setAttribute('data-action', '/admincp/center/bai-giang/'+id+'/sua');
            modal.querySelector('.center-form-modal-head p').textContent = d.ten || 'Cập nhật thông tin video.';
            document.getElementById('editSubmitBtn').disabled = false;
            if (focusDuration && document.activeElement === modal.querySelector('.center-form-modal-close')) {
                document.getElementById('ed_duration').focus();
            }
        }).catch(function(e) { vlToast('error', 'Không thể tải thông tin video: ' + e.message); });
}
function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    document.getElementById('uploadVersionForm').style.display = 'none';
    resetVlFilePicker(document.getElementById('ed_thumbnail'));
    _currentEditId = null;
}
function switchEditTab(tab, btn) {
    document.querySelectorAll('.vl-tab-bar button').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    document.getElementById('editTabInfo').style.display = tab === 'info' ? '' : 'none';
    document.getElementById('editTabVersions').style.display = tab === 'versions' ? '' : 'none';
    document.getElementById('editSubmitBtn').style.display = tab === 'info' ? '' : 'none';
    
    if (tab === 'versions' && _currentEditId) loadVersions(_currentEditId);
}
document.getElementById('ed_url').addEventListener('input', function () {
    const durationInput = document.getElementById('ed_duration');
    durationInput.value = '0';
    durationInput.dataset.sourceUrl = '';
});
document.getElementById('ed_duration').addEventListener('input', function () {
    this.dataset.sourceUrl = document.getElementById('ed_url').value.trim();
});

function doEditSubmit() {
    let tenInput = document.getElementById('ed_ten');
    if (!tenInput || !tenInput.value.trim()) {
        setVlFieldInvalid(tenInput, 'Vui lòng nhập tên video bài giảng');
        return;
    }
    const wrap = document.getElementById('editFormWrap');
    const actionUrl = wrap.getAttribute('data-action');
    const csrfToken = wrap.getAttribute('data-csrf');
    const fd = new FormData();
    fd.append('_token', csrfToken);
    fd.append('ten', tenInput.value);
    fd.append('mo_ta', document.getElementById('ed_mo_ta').value || '');
    fd.append('loai', document.getElementById('ed_loai').value);
    fd.append('monhoc_id', document.getElementById('ed_monhoc_id').value || '');
    fd.append('duration_seconds', document.getElementById('ed_duration').value || '0');
    fd.append('duration_source_url', document.getElementById('ed_duration').dataset.sourceUrl || '');
    fd.append('tags', document.getElementById('ed_tags').value || '');
    fd.append('is_active', document.getElementById('ed_is_active').value);
    fd.append('storage_type', document.getElementById('ed_storage_type').value);
    
    if (document.getElementById('ed_storage_type').value === 'public') {
        fd.append('url', document.getElementById('ed_url').value || '');
    }

    fd.append('_redirect', document.getElementById('ed_redirect').value);
    const catSel = document.getElementById('ed_category_id');
    
    if (catSel) fd.append('category_id', catSel.value || '');
    
    const thumbInput = document.getElementById('ed_thumbnail');

    if (thumbInput && thumbInput.files[0]) {
        fd.append('thumbnail', thumbInput.files[0]);
    }

    const btn = document.getElementById('editSubmitBtn');
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    const xhr = new XMLHttpRequest();
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 400) {
            try {
                const res = JSON.parse(xhr.responseText);

                if (res.success) {
                    try {
                        if (window.BroadcastChannel) {
                            const bc = new BroadcastChannel('vku_data_updates');
                            bc.postMessage({ type: 'item_updated', timestamp: Date.now() });
                        }
                        
                        localStorage.setItem('vku_item_updated', Date.now().toString());
                    } catch(err) {}
                    closeEditModal();
                    vlToast('success', 'Đã cập nhật thông tin video');
                    setTimeout(function() { window.location.href = res.redirect || window.location.href; }, 1500);
                } else {
                    vlToast('error', res.message || 'Lỗi cập nhật');
                    btn.disabled = false; btn.innerHTML = '<i class="fa fa-save" aria-hidden="true"></i> Lưu thay đổi';
                }
            } catch(pe) { window.location.reload(); }
        } else {
            vlToast('error', 'Lỗi server: ' + xhr.status);
            btn.disabled = false; btn.innerHTML = '<i class="fa fa-save" aria-hidden="true"></i> Lưu thay đổi';
        }
    };
    xhr.onerror = function() {
        vlToast('error', 'Lỗi kết nối server');
        btn.disabled = false; btn.innerHTML = '<i class="fa fa-save" aria-hidden="true"></i> Lưu thay đổi';
    };
    xhr.open('POST', actionUrl);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(fd);
}

function loadVersions(id) {
    let list = document.getElementById('versionList');
    list.innerHTML = '<li style="text-align:center;color:#94a3b8;padding:20px"><i class="fa fa-spinner fa-spin"></i> Đang tải...</li>';
    fetch('/admincp/center/bai-giang/'+id+'/versions')
        .then(r => r.json())
        .then(d => {
            let vers = d.versions || [];

            if (vers.length === 0) {
                list.innerHTML = '<li style="text-align:center;color:#94a3b8;padding:30px"><i class="fa fa-inbox" style="font-size:24px;display:block;margin-bottom:8px;opacity:.4"></i>Chưa có version nào. Upload version đầu tiên!</li>';
                return;
            }

            list.innerHTML = '';
            vers.forEach(v => {
                let li = document.createElement('li');
                li.className = 'vl-ver-item' + (v.is_current ? ' current' : '');
                let sizeMB = v.file_size_bytes ? (v.file_size_bytes/1048576).toFixed(1)+' MB' : '--';
                let durStr = v.duration_seconds ? Math.floor(v.duration_seconds/60)+':'+String(v.duration_seconds%60).padStart(2,'0') : '--';
                let dateStr = v.created_at ? new Date(v.created_at).toLocaleDateString('vi-VN') + ' ' + new Date(v.created_at).toLocaleTimeString('vi-VN',{hour:'2-digit',minute:'2-digit'}) : '';
                li.innerHTML = '<div class="ver-head">'
                    + '<span class="ver-num">v'+v.version_number+'</span>'
                    + '<span class="ver-date">'+dateStr+'</span>'
                    + (v.is_current ? '<span class="ver-current-badge">⭐ Đang dùng</span>' : '')
                    + '</div>'
                    + '<div class="ver-meta">'
                    + '<span>📁 '+(v.file_name||v.storage_type||'--')+'</span>'
                    + '<span>💾 '+sizeMB+'</span>'
                    + '<span>⏱ '+durStr+'</span>'
                    + '<span>👤 '+(v.uploaded_by||'--')+'</span>'
                    + (v.change_note ? '<span>📝 '+v.change_note+'</span>' : '')
                    + '</div>'
                    + (!v.is_current ? '<div class="ver-actions"><button onclick="setVersion('+id+','+v.id+')" style="background:#f0fdf4;color:#16a34a">⭐ Đặt làm chính</button></div>' : '');
                list.appendChild(li);
            });
        }).catch(function() { list.innerHTML = '<li style="text-align:center;color:#ef4444;padding:20px">Lỗi tải versions</li>'; });
}
async function setVersion(bgId, verId) {
    let shouldSet = await showVideoLibraryConfirm({
        title: 'Đặt version này làm chính?',
        message: 'Video hiện tại sẽ được cập nhật sang version bạn vừa chọn.',
        meta: 'Thao tác này vẫn có thể đổi lại ở danh sách versions.',
        confirmText: 'Đặt làm chính',
        cancelText: 'Hủy',
        tone: 'info',
        icon: '⭐',
    });

    if (!shouldSet) return;

    fetch('/admincp/center/bai-giang/'+bgId+'/version/set', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': _csrfToken, 'X-Requested-With': 'XMLHttpRequest'},
        body: JSON.stringify({version_id: verId})
    }).then(r => r.json()).then(d => {
        if (d.success) {
            vlToast('success', 'Đã chuyển version thành công');
            loadVersions(bgId);
        } else {
            vlToast('error', d.message || 'Không thể chuyển version');
        }
    }).catch(function() { vlToast('error', 'Lỗi kết nối server'); });
}
function showUploadVersionForm() {
    document.getElementById('uploadVersionForm').style.display = '';
    resetVlFilePicker(document.getElementById('ver_file'));
    document.getElementById('ver_duration').value = '0';
    document.getElementById('ver_note').value = '';
    const isPublic = document.getElementById('ed_storage_type').value === 'public';
    document.getElementById('ver_file_wrap').style.display = isPublic ? 'none' : '';
    document.getElementById('ver_url_wrap').style.display = isPublic ? '' : 'none';
    
    if (isPublic) document.getElementById('ver_url').value = '';
}
async function doUploadVersion() {
    const isPublic = document.getElementById('ed_storage_type').value === 'public';
    
    if (isPublic) {
        const verUrl = document.getElementById('ver_url').value.trim();
        
        if (!verUrl) { vlToast('warning', 'Vui lòng nhập link video'); return; }
    } else {
        let fileInput = document.getElementById('ver_file');
        
        if (!fileInput.files[0]) { vlToast('warning', 'Vui lòng chọn file video'); return; }
        
        if (!await confirmVideoLibraryLargeFile(fileInput.files[0], {onInvalid: function() { fileInput.value = ''; _confirmedLargeVideoFileKey = ''; }})) { return; }
    }
    let fd = new FormData();

    if (isPublic) {
        fd.append('url', document.getElementById('ver_url').value.trim());
        fd.append('storage_type', 'public');
    } else {
        fd.append('file', document.getElementById('ver_file').files[0]);
    }

    fd.append('duration_seconds', document.getElementById('ver_duration').value || '0');
    fd.append('change_note', document.getElementById('ver_note').value);
    fd.append('_token', _csrfToken);
    let btn = document.querySelector('#uploadVersionForm .vl-btn-submit');
    btn.disabled = true; btn.textContent = '⏳ Đang upload...';
    let xhr = new XMLHttpRequest();
    xhr.timeout = 300000;
    xhr.onload = function() {
        btn.disabled = false; btn.textContent = '📤 Upload';
        
        if (xhr.status >= 200 && xhr.status < 400) {
            try {
                let res = JSON.parse(xhr.responseText);

                if (res.success) {
                    document.getElementById('uploadVersionForm').style.display = 'none';
                    vlToast('success', 'Upload version mới thành công');
                    loadVersions(_currentEditId);
                } else {
                    vlToast('error', res.message || 'Lỗi upload version');
                }
            } catch(e) {
                vlToast('error', 'Server trả về phản hồi không hợp lệ');
            }
        } else {
            let errMsg = 'Lỗi server: ' + xhr.status;
            try {
                const res = JSON.parse(xhr.responseText);
                
                if (res.message) errMsg = res.message;
            } catch(e) {}
            vlToast('error', errMsg);
        }
    };
    xhr.onerror = function() {
        btn.disabled = false; btn.textContent = '📤 Upload';
        vlToast('error', 'Lỗi kết nối server');
    };
    xhr.ontimeout = function() {
        btn.disabled = false; btn.textContent = '📤 Upload';
        vlToast('error', 'Upload quá thời gian cho phép. Vui lòng thử file nhỏ hơn.');
    };
    xhr.open('POST', '/admincp/center/bai-giang/'+_currentEditId+'/version/upload');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(fd);
}

$(document).on('click', '.js-preview', function(e) {
    e.preventDefault(); e.stopPropagation();
    const $el = $(this);
    previewVideo($el.data('vid'), $el.data('st'), $el.data('url'), $el.data('duration'));
});
$(document).on('click', '.js-edit', function(e) {
    e.preventDefault(); e.stopPropagation();
    editVideo($(this).data('vid'));
});
$(document).on('click', '.js-delete', function(e) {
    e.preventDefault(); e.stopPropagation();
    const $el = $(this);
    deleteVideo($el.data('vid'), $el.data('name'));
});
hydrateMissingVideoDurations(document.getElementById('vlResultsContainer'));
@if(!empty($edit_id))
document.addEventListener('DOMContentLoaded', function() {
    if (typeof editVideo === 'function') {
        editVideo({{ $edit_id }});
    }
});
@endif
</script>
@endsection

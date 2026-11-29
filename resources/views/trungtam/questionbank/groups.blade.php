@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
:root {
    --primary-color: #1E3A8A;
    --primary-dark: #172554;
    --primary-light: #3B82F6;
    --primary-rgb: 30, 58, 138;
}
*{font-family:'Inter',sans-serif}

.qg-hero {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    border-radius: 24px;
    padding: 36px 40px;
    color: #fff;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(var(--primary-rgb), .2);
}
.qg-hero::before {
    content: '';
    position: absolute;
    top: -60%;
    right: -5%;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(255, 255, 255, .15), transparent 70%);
    border-radius: 50%;
}
.qg-hero::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: 10%;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(255, 255, 255, .1), transparent 70%);
    border-radius: 50%;
}
.qg-hero-inner {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.qg-hero-copy,
.qg-hero-actions {
    min-width: 0;
}
.qg-hero-actions {
    display: flex;
    gap: 10px;
}
.qg-hero h3 {
    margin: 0 0 8px;
    font-weight: 800;
    font-size: 26px;
    letter-spacing: -.5px;
    display: flex;
    align-items: center;
    gap: 12px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, .2));
    color: #fff;
}
.qg-hero h3 span.icon {
    font-size: 20px;
    background: rgba(255, 255, 255, .15);
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
    color: #fff;
}
.qg-hero p {
    margin: 0;
    opacity: .85;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: -.1px;
}

.qg-toolbar {margin-bottom:20px;background:#ffffff;padding:0;border-radius:20px;box-shadow:0 10px 40px rgba(49, 16, 66, .04), 0 1px 3px rgba(0,0,0, .02);border:1px solid rgba(226, 232, 240, .9);overflow:hidden;display:flex;flex-direction:column}
.qg-toolbar-header {display:flex;align-items:center;justify-content:space-between;padding:16px 24px 14px;border-bottom:1px solid #f1f5f9;cursor:pointer;user-select:none;transition:background-color 0.2s ease}
.qg-toolbar-header:hover {background-color:#fafbfc}
.qg-toolbar-title {display:flex;align-items:center;gap:10px;font-size:14px;font-weight:800;color:#1e293b;letter-spacing:-.2px}
.qg-toolbar-title i {width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;background:var(--primary-color);color:#fff;box-shadow:0 4px 12px rgba(var(--primary-rgb),.25);transition:transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)}
.qg-toolbar-content {max-height:0;opacity:0;overflow:hidden;transition:max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease}
.qg-toolbar-content.show {opacity:1}
.qg-toolbar-body {display:grid;grid-template-columns:1fr;gap:0}
.qg-filter-group {padding:18px 24px}
.qg-filter-group-label {display:flex;align-items:center;gap:8px;font-size:11px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.8px;margin-bottom:12px}
.qg-filter-group-label i {width:22px;height:22px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:10px}
.qg-filter-group-label .icon-classify {background:rgba(var(--primary-rgb),0.08);color:var(--primary-color)}
.qg-filter-group-fields {display:grid;grid-template-columns:1fr;gap:10px}
.qg-toolbar select, .qg-toolbar input[type="text"] {width:100%;border-radius:12px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;font-weight:600;color:#334155;background:#fff;transition:all .2s;appearance:none;-webkit-appearance:none;-moz-appearance:none}
.qg-toolbar select {background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;background-size:16px;padding-right:34px}
.qg-toolbar select:focus, .qg-toolbar input[type="text"]:focus {border-color:var(--primary-color);outline:none;box-shadow:0 0 0 3px rgba(var(--primary-rgb),.08);background-color:rgba(var(--primary-rgb),0.02)}
.qg-toolbar select.has-value {border-color:rgba(var(--primary-rgb),0.2);background-color:rgba(var(--primary-rgb),0.05);color:var(--primary-dark)}
.qg-toolbar-footer {display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 24px;background:linear-gradient(135deg,#f8fafc,#f1f5f9);border-top:1px solid #e2e8f0}
.qg-toolbar-search {display:flex;gap:8px;align-items:center;flex:1;max-width:480px}
.qg-toolbar-search input {flex:1;min-width:0;border-radius:12px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;font-weight:600;color:#334155;background:#fff;transition:all .2s}
.qg-toolbar-search input:focus {border-color:var(--primary-color);outline:none;box-shadow:0 0 0 3px rgba(var(--primary-rgb),.08)}
.qg-toolbar-actions-right {display:flex;align-items:center;gap:10px}
.qg-active-filters {display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.qg-active-pill {display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:20px;font-size:11px;font-weight:700;background:rgba(var(--primary-rgb),0.05);color:var(--primary-dark);border:1px solid rgba(var(--primary-rgb),0.2);animation:pillIn .25s ease-out}
.qg-active-pill i {font-size:9px;opacity:.6}
.qg-toolbar-clear {padding:8px 16px;font-size:12px;border-radius:10px;border:1.5px solid #fca5a5;background:#fff;color:#dc2626;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all .2s;text-decoration:none}
.qg-toolbar-clear:hover {background:#fef2f2;border-color:#f87171;color:#b91c1c;text-decoration:none;transform:translateY(-1px)}

.qg-btn {height:40px;padding:0 18px;border-radius:12px;font-size:13px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:all .2s cubic-bezier(.4, 0, .2, 1);text-decoration:none;box-sizing:border-box}
.qg-btn:hover {text-decoration:none}
.qg-btn-hero {background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(8px)}
.qg-btn-hero:hover {background:rgba(255,255,255,.2);color:#fff;transform:translateY(-1px);border-color:rgba(255,255,255,.4)}
.qg-btn-primary {background:linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);color:#fff;border-radius:12px;box-shadow:0 4px 12px rgba(0, 0, 0, 0.15);transition:all .2s cubic-bezier(.4, 0, .2, 1)}
.qg-btn-primary:hover {background:linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);transform:translateY(-2px);box-shadow:0 8px 20px rgba(0, 0, 0, 0.2);color:#fff}
.qg-btn-outline {background:#fff;color:#64748b;border:2px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.02)}
.qg-btn-outline:hover {border-color:#cbd5e1;color:#1e293b;background:#f8fafc}
.qg-btn-action {width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;border:none;cursor:pointer;transition:all .15s}
.qg-btn-view {background:rgba(8, 145, 178, 0.08);color:#0891b2}
.qg-btn-view:hover {background:rgba(8, 145, 178, 0.15);color:#0e7490;transform:translateY(-1px)}
.qg-btn-edit {background:#fef3c7;color:#d97706}
.qg-btn-edit:hover {background:#fde68a;color:#b45309;transform:translateY(-1px)}
.qg-btn-del {background:#fef2f2;color:#ef4444}
.qg-btn-del:hover {background:#fee2e2;color:#b91c1c;transform:translateY(-1px)}

.qg-card{background:#fff;border-radius:20px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.03)}
.qg-table-wrap{max-width:100%;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch}
.qg-table{width:100%;border-collapse:separate;border-spacing:0}
.qg-table{min-width:820px}
.qg-table th{background:linear-gradient(to right,#f8fafc,#f1f5f9);padding:14px 16px;font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;border-bottom:2px solid #e2e8f0;text-align:left;letter-spacing:.5px}
.qg-table td{padding:14px 16px;font-size:13px;border-bottom:1px solid #e2e8f0;color:#1e293b;vertical-align:middle;font-weight:500;transition:all .15s}
.qg-table tbody tr:hover td{background:#f8fafc}
.qg-table tbody tr:last-child td{border-bottom:none}
.qg-badge{display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:10px;font-size:11px;font-weight:700;background:rgba(var(--primary-rgb),0.08);color:var(--primary-color)}
.qg-actions{display:flex;gap:6px;justify-content:flex-end}

.imp-overlay{display:none;position:fixed;inset:0;width:100%;height:100%;padding:20px;background:rgba(15,23,42,.65);z-index:9999;align-items:flex-start;justify-content:center;backdrop-filter:blur(8px);overflow-y:auto;box-sizing:border-box;scrollbar-width:none;-ms-overflow-style:none}
.imp-overlay::-webkit-scrollbar{display:none;width:0;height:0}
.imp-panel{background:linear-gradient(145deg,#fff,#fafafa);border-radius:24px;width:100%;max-width:760px;padding:28px;margin:auto;box-shadow:0 32px 80px rgba(0,0,0,.25);overflow:visible;box-sizing:border-box;min-width:0}
.imp-panel.has-preview{max-width:1120px}
.qg-import-dropzone{display:flex;min-height:124px;padding:20px;align-items:center;justify-content:center;flex-direction:column;gap:9px;border:2px dashed #cbd5e1;border-radius:12px;background:#f8fafc;text-align:center;cursor:pointer;transition:border-color .2s ease,background-color .2s ease,box-shadow .2s ease}
.qg-import-dropzone:hover,.qg-import-dropzone:focus-visible,.qg-import-dropzone.is-dragover{border-color:var(--primary-color);background:rgba(var(--primary-rgb),.03);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.08);outline:none}
.qg-import-dropzone .fa-cloud-upload{font-size:34px;color:var(--primary-color)}
.qg-import-dropzone strong{font-size:13px;color:#1e293b}
.qg-import-dropzone span{font-size:11px;color:#64748b}
#qgImportFile{display:none!important}
.qg-import-error{display:none;margin-top:12px;padding:10px 14px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#991b1b;font-size:12px;font-weight:600}
.qg-import-preview{display:none;margin-top:18px;padding-top:16px;border-top:1px dashed #cbd5e1}
.qg-import-preview-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:10px}
.qg-import-summary{display:flex;gap:8px;flex-wrap:wrap}
.qg-import-summary span{padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700}
.qg-import-summary .all{background:#eff6ff;color:#1d4ed8}.qg-import-summary .valid{background:#ecfdf5;color:#047857}.qg-import-summary .invalid{background:#fef2f2;color:#b91c1c}
.qg-import-table-wrap{width:100%;max-width:100%;max-height:330px;overflow:auto;border:1px solid #e2e8f0;border-radius:10px;background:#fff;-webkit-overflow-scrolling:touch}
.qg-import-table{width:100%;min-width:900px;margin:0;border-collapse:collapse;font-size:12px}
.qg-import-table th{position:sticky;top:0;z-index:2;padding:9px 10px;background:#f8fafc;color:#475569;border-bottom:1px solid #e2e8f0;text-align:left;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
.qg-import-table td{padding:8px 10px;border-bottom:1px solid #f1f5f9;vertical-align:top;color:#475569}
.qg-import-table th:not(:last-child),.qg-import-table td:not(:last-child){border-right:1px solid #e2e8f0}
.qg-import-table tr.is-invalid td{background:#fef2f2}.qg-import-table tr.is-valid td{background:#fff}
.qg-import-status{display:inline-flex;padding:4px 8px;border-radius:999px;font-size:10.5px;font-weight:700;white-space:nowrap}
.qg-import-status.is-valid{background:#dcfce7;color:#166534}.qg-import-status.is-invalid{background:#fee2e2;color:#991b1b}
.qg-import-reason{display:block;max-width:300px;margin-top:4px;color:#b91c1c;font-size:10.5px;white-space:normal}
.qg-import-remove-btn{width:26px;height:26px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #fca5a5;border-radius:6px;background:#fff;color:#ef4444;cursor:pointer;transition:all .15s}
.qg-import-remove-btn:hover,.qg-import-remove-btn:focus-visible{border-color:#ef4444;background:#ef4444;color:#fff;outline:none}
.qg-import-legend{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:8px;color:#64748b;font-size:11px}
.qg-import-legend span{display:inline-flex;align-items:center;gap:5px}
.qg-import-legend i{width:10px;height:10px;border:1px solid;border-radius:2px}
.qg-import-legend .valid{background:#ecfdf5;border-color:#6ee7b7}.qg-import-legend .invalid{background:#fef2f2;border-color:#fca5a5}
.qg-import-guide{margin-bottom:16px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;overflow:hidden}
.qg-import-guide summary{padding:12px 14px;color:#334155;font-size:12px;font-weight:700;cursor:pointer;list-style:none}
.qg-import-guide summary::-webkit-details-marker{display:none}
.qg-import-guide summary::after{content:'+';float:right;color:var(--primary-color);font-size:16px}
.qg-import-guide[open] summary::after{content:'−'}
.qg-import-guide-content{padding:0 14px 14px;color:#64748b;font-size:11.5px;overflow-x:auto;-webkit-overflow-scrolling:touch}
.qg-import-guide-table{width:100%;min-width:680px;margin:8px 0 10px;border-collapse:collapse}
.qg-import-guide-table th,.qg-import-guide-table td{padding:7px 8px;border:1px solid #e2e8f0;text-align:left;vertical-align:top}
.qg-import-guide-table th{background:#f8fafc;color:#334155;font-size:10.5px;text-transform:uppercase}
.qg-import-progress{display:none;margin-top:12px;padding:11px 13px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc}
.qg-import-progress.is-active{display:block}
.qg-import-progress-head{display:flex;justify-content:space-between;gap:12px;margin-bottom:7px;color:#475569;font-size:11.5px;font-weight:700}
.qg-import-progress-track{height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden}
.qg-import-progress-bar{width:0;height:100%;border-radius:inherit;background:linear-gradient(90deg,var(--primary-dark),var(--primary-light));transition:width .2s ease}
.qg-import-progress.is-indeterminate .qg-import-progress-bar{width:45%!important;animation:qgImportProgress 1.1s ease-in-out infinite}
.qg-scroll-hint{display:flex;align-items:center;gap:6px;margin:8px 0;color:#64748b;font-size:11px;font-weight:600}
.qg-scroll-hint i{color:var(--primary-color)}
.qg-guide-scroll-hint,.qg-preview-scroll-hint{display:none}
@keyframes qgImportProgress{0%{transform:translateX(-110%)}100%{transform:translateX(245%)}}

.qg-pagination {margin-top:20px;padding:14px 18px;background:linear-gradient(145deg,rgba(255,255,255,.96),rgba(248,250,252,.92));border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 8px 24px rgba(15,23,42,.04);display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.qg-pagination-meta {font-size:12px;font-weight:600;color:#64748b}
.qg-pagination .pagination {margin:0;display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.qg-pagination .page-item {list-style:none}
.qg-pagination .page-link {min-width:38px;height:38px;padding:0 12px;border-radius:12px !important;border:1px solid #e2e8f0;background:#fff !important;color:#475569 !important;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;box-shadow:0 2px 8px rgba(15, 23, 42, .03);transition:all .2s cubic-bezier(.4, 0, .2, 1)}
.qg-pagination .page-link:hover {background:rgba(var(--primary-rgb),0.05) !important;border-color:rgba(var(--primary-rgb),0.2) !important;color:var(--primary-color) !important;text-decoration:none;transform:translateY(-1px)}
.qg-pagination .page-item.active .page-link {background:var(--primary-color) !important;border-color:transparent !important;color:#fff !important;box-shadow:0 8px 18px rgba(var(--primary-rgb),.28) !important}
.qg-pagination .page-item.disabled .page-link {background:#f8fafc;color:#94a3b8;border-color:#e2e8f0;box-shadow:none;cursor:not-allowed}

@media (max-width: 768px) {
    .qg-hero {
        padding: 24px 20px;
        border-radius: 18px;
    }
    .qg-hero-inner {
        align-items: stretch;
        flex-direction: column;
        gap: 18px;
    }
    .qg-hero h3 {
        font-size: 22px;
        line-height: 1.15;
        letter-spacing: 0;
    }
    .qg-hero p {
        font-size: 13px;
    }
    .qg-hero-actions {
        width: 100%;
    }
    .qg-hero-actions .qg-btn {
        flex: 1 1 0;
        min-width: 0;
        padding-left: 10px;
        padding-right: 10px;
    }
    .imp-overlay {padding:8px}
    .imp-panel {padding:18px 14px;border-radius:16px}
    .imp-panel.has-preview {max-width:100%}
    .qg-import-intro {align-items:stretch !important;flex-direction:column}
    .qg-import-intro .qg-btn {width:100%}
    .qg-import-preview-head {align-items:flex-start;flex-direction:column}
    .qg-guide-scroll-hint,.qg-preview-scroll-hint {display:flex}
    .qg-import-summary {width:100%}
    .qg-toolbar-body {grid-template-columns:1fr}
    .qg-import-defaults {grid-template-columns:1fr !important}
    .qg-toolbar-header {flex-direction:column;gap:10px;align-items:flex-start}
    .qg-toolbar-footer {flex-direction:column;gap:12px}
    .qg-toolbar-search {max-width:none;width:100%}
    .qg-toolbar-actions-right {width:100%;justify-content:flex-end}
    .qg-toolbar-clear {width:100%;justify-content:center}
    .qg-pagination {justify-content:center}
    .qg-pagination-meta {width:100%;text-align:center}
}

@media (max-width: 480px) {
    .qg-hero h3 {
        font-size: 21px;
    }
    .qg-hero h3 span.icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
    }
}
</style>

<div class="col-md-12 center-management-responsive">
<x-center.page-header
    title="Câu hỏi nhóm"
    description="Tài nguyên đào tạo · Quản lý bộ đề câu hỏi nhóm"
    icon="fa-object-group"
>
    <x-slot name="actions">
        <button type="button" class="center-page-header-btn" onclick="document.getElementById('impOverlay').style.display='flex'">
            <i class="fa fa-upload" aria-hidden="true"></i>
            <span>Import</span>
        </button>
        <a href="/admincp/center/nhom-cau-hoi/them" class="center-page-header-btn">
            <i class="fa fa-plus" aria-hidden="true"></i>
            <span>Thêm bộ đề</span>
        </a>
    </x-slot>
</x-center.page-header>

@if(session('flash_message'))<div id="flashMsg" style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">✓ {{ session('flash_message') }}</div><script>setTimeout(function(){const e=document.getElementById('flashMsg');if(e)e.style.display='none'},3000)</script>@endif
@if(session('question_group_import_result'))
    @php
        $importResult = session('question_group_import_result');
        $importResultType = empty($importResult['errors']) ? 'success' : 'warning';
    @endphp
    <x-center.alert :type="$importResultType" :dismissible="true">
        <strong>Import hoàn tất:</strong>
        {{ $importResult['group_count'] }} nhóm được tạo,
        {{ $importResult['question_count'] }} câu hỏi con được thêm.
    </x-center.alert>

    @if(!empty($importResult['errors']))
        <div class="qg-card" style="margin-bottom:20px">
            <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;font-weight:700;color:#b45309">
                <i class="fa fa-exclamation-triangle"></i>
                {{ count($importResult['errors']) }} dòng không được import
            </div>
            <div class="qg-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đầy đủ nội dung bảng.</div>
            <x-center.data-table label="Danh sách dòng import lỗi" :min-width="620">
                <x-slot name="head">
                    <tr>
                        <th style="width:90px">Dòng</th>
                        <th>Nguyên nhân</th>
                    </tr>
                </x-slot>
                @foreach($importResult['errors'] as $importError)
                    <tr>
                        <td>{{ $importError['row'] }}</td>
                        <td>{{ $importError['reason'] }}</td>
                    </tr>
                @endforeach
            </x-center.data-table>
        </div>
    @endif
@endif
<x-center.stat-cards :items="[
    ['count' => $totalGroups, 'label' => 'Tổng bộ đề', 'icon' => 'fa-object-group', 'type' => 'primary'],
    ['count' => $totalQuestions, 'label' => 'Tổng câu hỏi', 'icon' => 'fa-question-circle', 'type' => 'info'],
]" />

@php
    $groupCategoryOptions = [];
    foreach ($categories as $category) {
        $groupCategoryOptions[] = [
            'value' => (string) $category->id,
            'label' => $category->ten,
            'title' => $category->ten,
            'keywords' => $category->ten,
            'attributes' => [],
        ];
    }
@endphp

<x-center.filter-bar
    action="/admincp/center/nhom-cau-hoi"
    id="qgFilterForm"
    title="Bộ lọc câu hỏi"
    :collapsible="true"
    :defaultCollapsed="false"
    searchName="q"
    searchLabel="Tìm kiếm"
    searchValue="{{ request('q') ?: request('search') }}"
    searchPlaceholder="Tìm tên bộ đề, tiêu đề, mô tả..."
    resetUrl="/admincp/center/nhom-cau-hoi"
>
    <x-slot name="fields">
        <div class="ch-filter-field" style="min-width:200px;flex:1">
            <x-center.form-select
                id="qgFilterSub"
                name="monhoc_id"
                :options="$groupSubOptions"
                :selected="(string)request('monhoc_id')"
                placeholder="Tất cả môn học"
                label="Môn học"
            />
        </div>
        <div class="ch-filter-field" style="min-width:160px;flex:1">
            <x-center.form-date
                id="qgFilterFromDate"
                name="tu_ngay"
                :value="request('tu_ngay') ?: request('from_date')"
                label="Từ ngày"
            />
        </div>
        <div class="ch-filter-field" style="min-width:160px;flex:1">
            <x-center.form-date
                id="qgFilterToDate"
                name="den_ngay"
                :value="request('den_ngay') ?: request('to_date')"
                label="Đến ngày"
            />
        </div>
    </x-slot>
</x-center.filter-bar>

@if($groups->isEmpty())
<div style="text-align:center;padding:60px 20px;color:#94a3b8;background:#fff;border-radius:20px;border:1px solid #e2e8f0;box-shadow:0 10px 30px rgba(0,0,0,.03)">
    <i class="fa fa-search" style="font-size:52px;display:block;margin-bottom:14px;color:rgba(var(--primary-rgb),0.3)"></i>
    <div style="font-size:15px;font-weight:600;margin-bottom:6px">Không tìm thấy bộ đề nào</div>
    <div style="font-size:12px;margin-bottom:16px">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.</div>
    @if(request()->anyFilled(['monhoc_id', 'q', 'search', 'tu_ngay', 'den_ngay', 'from_date', 'to_date']))
        <a href="/admincp/center/nhom-cau-hoi" class="qg-btn qg-btn-primary" style="font-size:13px"><i class="fa fa-times"></i> Xóa bộ lọc</a>
     @else
        <a href="/admincp/center/nhom-cau-hoi/them" class="qg-btn qg-btn-primary" style="font-size:13px"><i class="fa fa-plus"></i> Thêm bộ đề đầu tiên</a>
     @endif
</div>
@else
<div class="qg-card" id="qgGroupListContainer">
<div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
    <span style="font-size:14px;color:#1e293b;font-weight:700">{{ $groups->total() }} bộ đề nhóm</span>
    <a href="{{ route('ad.center.qgroup.import_template') }}" style="font-size:12px;color:var(--primary-color);text-decoration:none;font-weight:600"><i class="fa fa-download"></i> Tải mẫu import</a>
</div>
<div style="display:flex;flex-direction:column;gap:1px;background:#f1f5f9">
@foreach($groups as $i => $g)
<div class="qg-row-item" style="background:#fff;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;transition:background-color .2s ease">
    <div style="display:flex;align-items:center;gap:14px;flex:1;min-width:0">
        <div style="color:#94a3b8;font-weight:700;font-size:13px;min-width:24px">{{ ($groups->currentPage() - 1) * $groups->perPage() + $i + 1 }}</div>
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;flex-wrap:wrap">
                <a href="/admincp/center/nhom-cau-hoi/{{ $g->id }}" style="color:#1e293b;font-weight:800;text-decoration:none;font-size:15px;letter-spacing:-.2px" title="{{ $g->ten_nhom }}">
                    {{ $g->ten_nhom }}
                </a>
                @if($g->ten_monhoc)
                    <span style="font-size:11px;font-weight:700;background:rgba(var(--primary-rgb),0.06);color:var(--primary-color);padding:2px 8px;border-radius:6px"><i class="fa fa-book"></i> {{ $g->ten_monhoc }}</span>
                @endif
                @if($g->file_dinh_kem)
                    <a href="{{ asset($g->file_dinh_kem) }}" target="_blank" style="color:var(--primary-color);font-size:11px;font-weight:600"><i class="fa fa-paperclip"></i> Tệp đính kèm</a>
                @endif
            </div>
            @if($g->preview_description)
                <div style="font-size:12.5px;color:#64748b;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $g->preview_description }}
                </div>
            @endif
            <div style="font-size:11px;color:#94a3b8;display:flex;align-items:center;gap:12px">
                <span><i class="fa fa-clock-o"></i> Ngày tạo: {{ $g->created_at_display }}</span>
            </div>
        </div>
        <div style="text-align:center;min-width:140px;padding:0 12px">
            <span class="qg-badge" style="font-size:12.5px;padding:6px 14px;border-radius:12px;background:rgba(var(--primary-rgb),0.08);color:var(--primary-color);font-weight:800">
                <i class="fa fa-list-ol"></i> {{ $g->children_count }} câu hỏi sử dụng
            </span>
        </div>
    </div>
    <div class="qg-actions" style="display:flex;align-items:center;gap:8px;flex-shrink:0">
        <a href="/admincp/center/nhom-cau-hoi/{{ $g->id }}/sua" class="qg-btn qg-btn-primary" style="padding:6px 16px;font-size:12.5px;border-radius:10px;height:34px;display:inline-flex;align-items:center;gap:6px">
            <i class="fa fa-pencil"></i> <span>Cập nhật</span>
        </a>
        <a href="/admincp/center/nhom-cau-hoi/{{ $g->id }}" class="qg-btn-action qg-btn-view" title="Xem chi tiết"><i class="fa fa-eye"></i></a>
        <form id="qg-del-form-{{ $g->id }}" action="/admincp/center/nhom-cau-hoi/{{ $g->id }}/xoa" method="POST" style="margin:0">
            @csrf
            <button
                type="button"
                class="qg-btn-action qg-btn-del"
                title="Xóa"
                onclick="qgOpenDeleteModal({{ $g->id }}, '{{ addslashes($g->ten_nhom) }}')"
            ><i class="fa fa-trash"></i></button>
        </form>
    </div>
</div>
@endforeach
</div>
</div>

<div class="qg-pagination">
    <div class="qg-pagination-meta">
        Hiển thị {{ $groups->firstItem() ?? 0 }}-{{ $groups->lastItem() ?? 0 }} / {{ $groups->total() }} bộ đề
    </div>
    {{ $groups->appends(request()->query())->links('pagination::bootstrap-4') }}
</div>
@endif

<x-center.confirm-modal
    id="qgDeleteConfirmModal"
    type="danger"
    title="Xóa bộ đề"
    message="Bạn có chắc chắn muốn xóa bộ đề này?"
    confirmText="Xóa"
    cancelText="Hủy"
/>

</div>

<div class="imp-overlay" id="impOverlay" onclick="if(event.target===this)this.style.display='none'">
<div class="imp-panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h4 style="margin:0;font-weight:700"><i class="fa fa-upload" style="color:var(--primary-color)"></i> Import câu hỏi nhóm từ file</h4>
        <button type="button" onclick="document.getElementById('impOverlay').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer" aria-label="Đóng">&times;</button>
    </div>

    @if($errors->any())
        <x-center.alert type="danger" :dismissible="false">
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-center.alert>
    @endif

    <div class="qg-import-intro" style="background:rgba(var(--primary-rgb),0.06);border-radius:12px;padding:14px 16px;margin-bottom:16px;font-size:12px;color:var(--primary-dark);display:flex;align-items:center;justify-content:space-between;gap:16px">
        <div>
            <strong>Cấu trúc phân cấp 2 tầng</strong><br>
            Dòng đầu khai báo Tên nhóm; các dòng tiếp theo để trống Tên nhóm để thêm câu con vào nhóm gần nhất.
            Môn học và Danh mục chỉ lấy từ hai lựa chọn bên dưới, không đọc từ file import.
        </div>
        <a href="{{ route('ad.center.qgroup.import_template') }}" class="qg-btn qg-btn-primary" style="white-space:nowrap">
            <i class="fa fa-download"></i> Tải file mẫu
        </a>
    </div>

    <div class="qg-scroll-hint qg-guide-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đầy đủ nội dung bảng</div>
    <details class="qg-import-guide">
        <summary><i class="fa fa-info-circle" aria-hidden="true"></i> Hướng dẫn cột và quy tắc dữ liệu</summary>
        <div class="qg-import-guide-content">
            <table class="qg-import-guide-table">
                <thead>
                    <tr><th>Cột</th><th>Mức độ</th><th>Quy tắc</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>ten_nhom</code></td><td>Bắt buộc</td><td>Cột phải tồn tại; nhập tên tại dòng khai báo nhóm, tối đa 255 ký tự.</td></tr>
                    <tr><td><code>noi_dung_cau_hoi</code></td><td>Bắt buộc</td><td>Cột phải tồn tại; nhập nội dung tại mỗi dòng câu con, tối đa 500 ký tự.</td></tr>
                    <tr><td><code>tieu_de_passage</code></td><td>Tùy chọn</td><td>Tiêu đề hoặc nội dung passage; để trống sẽ lưu rỗng.</td></tr>
                    <tr><td><code>tron_cau</code></td><td>Tùy chọn</td><td>Số nguyên không âm; để trống mặc định 0.</td></tr>
                    <tr><td><code>loai_cau_hoi</code></td><td>Tùy chọn</td><td>CHON_MOT, CHON_NHIEU, DUNG_SAI, TL_NGAN, TL_DAI; để trống mặc định CHON_MOT.</td></tr>
                    <tr><td><code>do_kho</code></td><td>Tùy chọn</td><td>de, trung_binh hoặc kho; để trống mặc định de.</td></tr>
                    <tr><td><code>dap_an_a ... dap_an_h</code></td><td>Theo loại</td><td>Câu lựa chọn cần ít nhất 2 đáp án liên tục từ A; câu tự luận phải để trống.</td></tr>
                    <tr><td><code>dap_an_dung</code></td><td>Theo loại</td><td>Chọn một/đúng sai cần 1 đáp án; chọn nhiều cần ít nhất 2; câu tự luận để trống.</td></tr>
                    <tr><td><code>giai_thich</code></td><td>Tùy chọn</td><td>Giải thích đáp án, tối đa 1.000 ký tự.</td></tr>
                </tbody>
            </table>
            <strong>Lưu ý:</strong> dòng không hợp lệ sẽ được liệt kê kèm nguyên nhân; nhóm và câu hỏi hợp lệ vẫn được import.
            Hệ thống gom nhóm và kiểm tra dữ liệu cũ theo Tên nhóm trong cùng Môn học.
        </div>
    </details>

    <form id="qgImportForm" action="/admincp/center/nhom-cau-hoi/import" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="qgImportExcludedRows" name="excluded_rows" value="[]">
        <div class="qg-import-defaults" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-bottom:16px">
            <x-center.searchable-select
                id="qgImportSubject"
                name="monhoc_id"
                :options="$groupSubOptions"
                :selected="(string)old('monhoc_id')"
                placeholder="Không chọn môn học"
                search-placeholder="Nhập mã hoặc tên môn học..."
                empty-text="Không tìm thấy môn học"
                label="Môn học"
            />
            <x-center.searchable-select
                id="qgImportCategory"
                name="category_id"
                :options="$groupCategoryOptions"
                :selected="(string)old('category_id')"
                placeholder="Không chọn danh mục"
                search-placeholder="Nhập tên danh mục..."
                empty-text="Không tìm thấy danh mục"
                label="Danh mục"
            />
        </div>
        <label for="qgImportFile" class="qg-import-dropzone" id="qgImportDropzone" tabindex="0">
            <i class="fa fa-cloud-upload" aria-hidden="true"></i>
            <strong>Chọn file từ máy tính hoặc kéo thả vào đây</strong>
            <span id="qgImportFileName">Hỗ trợ định dạng .xlsx, .xls, .csv · Tối đa 5 MB</span>
            <input type="file" id="qgImportFile" name="file" accept=".xlsx,.xls,.csv" required hidden>
        </label>
        <div id="qgImportError" class="qg-import-error" role="alert"></div>
        <div id="qgImportProgress" class="qg-import-progress" role="status" aria-live="polite">
            <div class="qg-import-progress-head">
                <span id="qgImportProgressLabel">Đang chuẩn bị...</span>
                <span id="qgImportProgressPercent">0%</span>
            </div>
            <div class="qg-import-progress-track">
                <div id="qgImportProgressBar" class="qg-import-progress-bar"></div>
            </div>
        </div>

        <div id="qgImportPreview" class="qg-import-preview">
            <div class="qg-import-preview-head">
                <strong><i class="fa fa-table" style="color:var(--primary-color)"></i> Kiểm tra dữ liệu trước khi import</strong>
                <div class="qg-import-summary">
                    <span class="all">Tổng dòng: <b id="qgImportTotalCount">0</b></span>
                    <span class="valid">Hợp lệ: <b id="qgImportValidCount">0</b></span>
                    <span class="invalid">Không hợp lệ: <b id="qgImportInvalidCount">0</b></span>
                </div>
            </div>
            <div class="qg-scroll-hint qg-preview-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đầy đủ nội dung bảng.</div>
            <div class="qg-import-table-wrap">
                <table class="qg-import-table">
                    <thead>
                        <tr>
                            <th style="width:55px">Dòng</th>
                            <th>Tên nhóm</th>
                            <th>Câu hỏi con</th>
                            <th>Loại</th>
                            <th style="width:75px">Đáp án</th>
                            <th style="width:230px">Trạng thái</th>
                            <th style="width:56px;text-align:center">Bỏ</th>
                        </tr>
                    </thead>
                    <tbody id="qgImportPreviewBody"></tbody>
                </table>
            </div>
            <div class="qg-import-legend" aria-label="Chú thích trạng thái dữ liệu">
                <span><i class="valid" aria-hidden="true"></i> Hợp lệ</span>
                <span><i class="invalid" aria-hidden="true"></i> Lỗi / Thiếu trường bắt buộc</span>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px">
            <button type="button" class="qg-btn" onclick="document.getElementById('impOverlay').style.display='none'">Hủy</button>
            <button type="button" id="qgImportConfirmButton" class="qg-btn qg-btn-primary" disabled>
                <i class="fa fa-upload"></i> Xác nhận import
            </button>
        </div>
    </form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
function qgOpenDeleteModal(groupId, groupName) {
    centerConfirmModal('qgDeleteConfirmModal', {
        message: 'Bạn có chắc chắn muốn xóa bộ đề "' + groupName + '"?'
    }).then(function (confirmed) {
        if (confirmed) {
            document.getElementById('qg-del-form-' + groupId).submit();
        }
    });
}

function toggleFilter(header) {
    const toolbar = header.closest('.qb-toolbar') || header.closest('.qg-toolbar');
    const content = toolbar.querySelector('.qb-toolbar-content') || toolbar.querySelector('.qg-toolbar-content');
    const icon = toolbar.querySelector('.qb-toolbar-title i') || toolbar.querySelector('.qg-toolbar-title i');
    
    if (content.classList.contains('show')) {
        content.style.maxHeight = '0px';
        content.classList.remove('show');
        if (icon) icon.style.transform = 'rotate(0deg)';
    } else {
        content.style.maxHeight = content.scrollHeight + 'px';
        content.classList.add('show');
        if (icon) icon.style.transform = 'rotate(180deg)';
    }
}

const qgImportAliases = {
    ten_nhom: ['ten_nhom', 'group_name', 'ten nhom'],
    tieu_de_passage: ['tieu_de_passage', 'passage_title', 'tieu de passage', 'tieu_de'],
    tron_cau: ['tron_cau', 'shuffle_count', 'tron cau'],
    noi_dung_cau_hoi: ['noi_dung_cau_hoi', 'question', 'noi dung cau hoi', 'noi_dung'],
    loai_cau_hoi: ['loai_cau_hoi', 'type', 'loai cau hoi', 'loai'],
    do_kho: ['do_kho', 'difficulty', 'do kho'],
    dap_an_a: ['dap_an_a', 'answer_a', 'dap an a'],
    dap_an_b: ['dap_an_b', 'answer_b', 'dap an b'],
    dap_an_c: ['dap_an_c', 'answer_c', 'dap an c'],
    dap_an_d: ['dap_an_d', 'answer_d', 'dap an d'],
    dap_an_e: ['dap_an_e', 'answer_e', 'dap an e'],
    dap_an_f: ['dap_an_f', 'answer_f', 'dap an f'],
    dap_an_g: ['dap_an_g', 'answer_g', 'dap an g'],
    dap_an_h: ['dap_an_h', 'answer_h', 'dap an h'],
    dap_an_dung: ['dap_an_dung', 'correct_answer', 'dap an dung'],
    giai_thich: ['giai_thich', 'explanation', 'giai thich']
};
const qgAnswerColumns = [
    'dap_an_a',
    'dap_an_b',
    'dap_an_c',
    'dap_an_d',
    'dap_an_e',
    'dap_an_f',
    'dap_an_g',
    'dap_an_h'
];
let qgImportPreviewRows = [];
const qgImportExcludedRows = new Set();

function normalizeQgroupImportKey(value) {
    return String(value ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '');
}

function resolveQgroupImportColumn(value) {
    const normalized = normalizeQgroupImportKey(value);
    const entries = Object.entries(qgImportAliases);

    for (const [key, aliases] of entries) {
        const candidates = [key, ...aliases].map(normalizeQgroupImportKey);

        if (candidates.includes(normalized)) {
            return key;
        }
    }

    return null;
}

function findQgroupImportHeader(rows) {
    const limit = Math.min(rows.length, 10);
    const requiredColumns = ['ten_nhom', 'noi_dung_cau_hoi'];
    let candidate = null;

    for (let rowIndex = 0; rowIndex < limit; rowIndex++) {
        const columns = {};
        const duplicateColumns = [];

        for (let columnIndex = 0; columnIndex < rows[rowIndex].length; columnIndex++) {
            const key = resolveQgroupImportColumn(rows[rowIndex][columnIndex]);

            if (!key) {
                continue;
            }

            if (Number.isInteger(columns[key])) {
                duplicateColumns.push(key);
            }

            columns[key] = columnIndex;
        }

        const missingColumns = requiredColumns.filter(column => !Number.isInteger(columns[column]));
        const current = { rowIndex, columns, duplicateColumns, missingColumns };

        if (!candidate || Object.keys(columns).length > Object.keys(candidate.columns).length) {
            candidate = current;
        }

        if (missingColumns.length === 0) {
            return current;
        }
    }

    return candidate;
}

function mapQgroupImportRow(row, columns) {
    const data = {};

    Object.entries(columns).forEach(([key, index]) => {
        data[key] = String(row[index] ?? '').trim();
    });

    return data;
}

function qgroupImportCorrectLetters(value) {
    const normalized = String(value ?? '').trim().toUpperCase();

    if (!normalized) {
        return [];
    }

    if (normalized.replace(/[A-H,;|\/\s-]/g, '')) {
        throw new Error('Đáp án đúng chỉ được chứa A đến H, phân cách bằng dấu phẩy.');
    }

    const letters = normalized.match(/[A-H]/g) ?? [];

    if (new Set(letters).size !== letters.length) {
        throw new Error('Đáp án đúng không được lặp lại.');
    }

    return letters;
}

function qgroupImportQuestionType(value) {
    const normalized = String(value || '').trim().toUpperCase();
    const aliases = {
        '': 'CHON_MOT',
        '1': 'TL_DAI',
        TL: 'TL_DAI',
        TL_DAI: 'TL_DAI',
        TL_NGAN: 'TL_NGAN',
        '2': 'CHON_NHIEU',
        CHON_NHIEU: 'CHON_NHIEU',
        '3': 'CHON_MOT',
        '4': 'CHON_MOT',
        '5': 'CHON_MOT',
        CHON_MOT: 'CHON_MOT',
        DUNG_SAI: 'DUNG_SAI',
    };

    if (!Object.prototype.hasOwnProperty.call(aliases, normalized)) {
        throw new Error('Loại câu hỏi không hợp lệ.');
    }

    return aliases[normalized];
}

function qgroupImportDifficulty(value) {
    const normalized = normalizeQgroupImportKey(value);
    const accepted = ['', '1', 'de', 'easy', '2', 'trungbinh', 'medium', '3', 'kho', 'hard'];

    if (!accepted.includes(normalized)) {
        throw new Error('Độ khó không hợp lệ. Dùng de, trung_binh hoặc kho.');
    }
}

function validateQgroupImportRows(rows, header) {
    const previewRows = [];
    const knownGroups = new Map();
    let currentGroup = null;

    for (let index = header.rowIndex + 1; index < rows.length; index++) {
        const data = mapQgroupImportRow(rows[index] ?? [], header.columns);
        const hasData = Object.values(data).some(value => '' !== value);

        if (!hasData) {
            continue;
        }

        const errors = [];
        const suppliedGroupName = data.ten_nhom ?? '';
        const declaresGroup = Boolean(suppliedGroupName);
        let startsGroup = false;

        if (declaresGroup) {
            const groupKey = suppliedGroupName.toLocaleLowerCase('vi-VN');

            if (suppliedGroupName.length > 255) {
                errors.push('Tên nhóm không được vượt quá 255 ký tự.');
                currentGroup = null;
            } else if (knownGroups.has(groupKey)) {
                currentGroup = knownGroups.get(groupKey);
                const repeatedGroupFields = [
                    data.tieu_de_passage,
                    data.tron_cau
                ];

                if (currentGroup.name !== suppliedGroupName) {
                    errors.push('Tên nhóm đã được khai báo với tên nhóm khác.');
                    currentGroup = null;
                } else if (repeatedGroupFields.some(value => String(value ?? '').trim() !== '')) {
                    errors.push('Thông tin nhóm đã được khai báo trước đó. Các dòng sau chỉ cần để trống thông tin nhóm.');
                    currentGroup = null;
                }
            } else {
                try {
                    if (knownGroups.size >= 1000) {
                        throw new Error('File import không được vượt quá 1.000 nhóm.');
                    }

                    if (String(data.tieu_de_passage ?? '').length > 65535) {
                        throw new Error('Tiêu đề passage không được vượt quá 65.535 ký tự.');
                    }

                    const shuffleCount = String(data.tron_cau ?? '').trim();

                    if (shuffleCount && !/^\d+$/.test(shuffleCount)) {
                        throw new Error('Trộn câu phải là số nguyên không âm.');
                    }

                    startsGroup = true;
                    currentGroup = {
                        key: groupKey,
                        name: suppliedGroupName,
                        validQuestionCount: 0,
                        declarationRowIndex: previewRows.length
                    };
                    knownGroups.set(groupKey, currentGroup);
                } catch (error) {
                    errors.push(error.message);
                    currentGroup = null;
                }
            }
        }

        if (!currentGroup && errors.length === 0) {
            errors.push('Chưa xác định nhóm cha.');
        }

        const question = data.noi_dung_cau_hoi ?? '';
        const questionFields = [
            data.loai_cau_hoi,
            data.do_kho,
            data.dap_an_dung,
            data.giai_thich,
            ...qgAnswerColumns.map(column => data[column])
        ];
        const hasQuestionData = questionFields.some(value => String(value ?? '').trim() !== '');
        const declarationOnly = declaresGroup && !question && !hasQuestionData;
        let type = '';
        let answers = [];

        if (!declarationOnly) {
            if (!question) {
                errors.push('Nội dung câu hỏi con không được để trống.');
            } else if (question.length > 500) {
                errors.push('Nội dung câu hỏi không được vượt quá 500 ký tự.');
            }

            try {
                type = qgroupImportQuestionType(data.loai_cau_hoi);
                qgroupImportDifficulty(data.do_kho);

                if (String(data.giai_thich ?? '').length > 1000) {
                    throw new Error('Giải thích không được vượt quá 1.000 ký tự.');
                }

                answers = qgAnswerColumns
                    .map((column, answerIndex) => ({
                        label: String.fromCharCode(65 + answerIndex),
                        text: data[column] ?? ''
                    }))
                    .filter(answer => answer.text !== '');
                const answerLabels = answers.map(answer => answer.label);
                const expectedLabels = answers.length > 0
                    ? Array.from(
                        { length: answerLabels[answerLabels.length - 1].charCodeAt(0) - 64 },
                        (item, answerIndex) => String.fromCharCode(65 + answerIndex)
                    )
                    : [];

                if (JSON.stringify(answerLabels) !== JSON.stringify(expectedLabels)) {
                    throw new Error('Các đáp án phải liên tục từ A, không được bỏ trống ở giữa.');
                }

                if (answers.some(answer => answer.text.length > 10000)) {
                    throw new Error('Mỗi đáp án không được vượt quá 10.000 ký tự.');
                }

                const normalizedAnswers = answers
                    .map(answer => answer.text.trim().toLowerCase())
                    .filter(Boolean);

                if (new Set(normalizedAnswers).size !== normalizedAnswers.length) {
                    throw new Error('Nội dung các đáp án không được trùng nhau.');
                }

                const correctLetters = qgroupImportCorrectLetters(data.dap_an_dung);
                const essayType = ['TL_NGAN', 'TL_DAI'].includes(type);

                if (essayType && (answers.length > 0 || correctLetters.length > 0)) {
                    throw new Error('Câu hỏi tự luận không được khai báo đáp án lựa chọn.');
                }

                if (!essayType && answers.length < 2) {
                    throw new Error('Câu hỏi lựa chọn phải có ít nhất 2 đáp án.');
                }

                if (!essayType && correctLetters.length === 0) {
                    throw new Error('Chưa khai báo đáp án đúng.');
                }

                if (correctLetters.some(letter => !answerLabels.includes(letter))) {
                    throw new Error('Đáp án đúng không khớp danh sách đáp án.');
                }

                if ('CHON_MOT' === type && correctLetters.length !== 1) {
                    throw new Error('Câu hỏi chọn một phải có đúng 1 đáp án đúng.');
                }

                if ('CHON_NHIEU' === type && correctLetters.length < 2) {
                    throw new Error('Câu hỏi chọn nhiều phải có ít nhất 2 đáp án đúng.');
                }

                if ('DUNG_SAI' === type && (answers.length !== 2 || correctLetters.length !== 1)) {
                    throw new Error('Câu hỏi đúng/sai phải có đúng 2 lựa chọn và 1 đáp án đúng.');
                }

            } catch (error) {
                errors.push(error.message);
            }
        }

        const item = {
            rowNumber: index + 1,
            groupKey: currentGroup?.key ?? null,
            groupName: suppliedGroupName || currentGroup?.name || '',
            question: declarationOnly ? 'Dòng khai báo nhóm' : question,
            type: declarationOnly ? 'NHÓM CHA' : type,
            answerCount: answers.length,
            declarationOnly,
            declaresGroup,
            startsGroup,
            errors,
            valid: errors.length === 0
        };
        previewRows.push(item);

        if (item.valid && !declarationOnly && currentGroup) {
            currentGroup.validQuestionCount++;
        }
    }

    knownGroups.forEach(group => {
        if (group.validQuestionCount > 0) {
            return;
        }

        const declaration = previewRows[group.declarationRowIndex];

        if (declaration) {
            declaration.errors.push('Nhóm không có câu hỏi con hợp lệ.');
            declaration.valid = false;
        }
    });

    return previewRows;
}

function syncQgroupImportExcludedRows() {
    document.getElementById('qgImportExcludedRows').value = JSON.stringify([...qgImportExcludedRows]);
}

function removeQgroupImportRow(rowNumber) {
    const selectedRow = qgImportPreviewRows.find(row => row.rowNumber === rowNumber);

    if (!selectedRow) {
        return;
    }

    let removedRows = [selectedRow];
    const groupRows = qgImportPreviewRows.filter(row => row.groupKey && row.groupKey === selectedRow.groupKey);
    const remainingValidQuestions = groupRows.filter(row => (
        row.rowNumber !== selectedRow.rowNumber && row.valid && !row.declarationOnly
    ));

    if (selectedRow.startsGroup || (selectedRow.valid && !selectedRow.declarationOnly && remainingValidQuestions.length === 0)) {
        removedRows = groupRows;
    }

    removedRows.forEach(row => qgImportExcludedRows.add(row.rowNumber));
    const removedNumbers = new Set(removedRows.map(row => row.rowNumber));
    qgImportPreviewRows = qgImportPreviewRows.filter(row => !removedNumbers.has(row.rowNumber));
    syncQgroupImportExcludedRows();
    renderQgroupImportPreview();
}

function appendQgroupImportCell(row, value) {
    const cell = document.createElement('td');
    cell.textContent = value || '—';
    row.appendChild(cell);

    return cell;
}

function renderQgroupImportPreview() {
    const body = document.getElementById('qgImportPreviewBody');
    const preview = document.getElementById('qgImportPreview');
    const panel = document.querySelector('#impOverlay .imp-panel');
    const confirmButton = document.getElementById('qgImportConfirmButton');
    const validRows = qgImportPreviewRows.filter(row => row.valid && !row.declarationOnly);
    const invalidRows = qgImportPreviewRows.filter(row => !row.valid);
    const validGroups = new Set(validRows.map(row => row.groupKey).filter(Boolean));

    body.innerHTML = '';

    qgImportPreviewRows.forEach(item => {
        const row = document.createElement('tr');
        row.className = item.valid ? 'is-valid' : 'is-invalid';
        appendQgroupImportCell(row, String(item.rowNumber));
        appendQgroupImportCell(row, item.groupName);
        appendQgroupImportCell(row, item.question);
        appendQgroupImportCell(row, item.type);
        appendQgroupImportCell(row, String(item.answerCount));
        const statusCell = document.createElement('td');
        const status = document.createElement('span');
        status.className = 'qg-import-status ' + (item.valid ? 'is-valid' : 'is-invalid');
        status.textContent = item.valid ? 'Hợp lệ' : 'Không hợp lệ';
        statusCell.appendChild(status);

        if (!item.valid) {
            const reason = document.createElement('span');
            reason.className = 'qg-import-reason';
            reason.textContent = item.errors.join(' ');
            statusCell.appendChild(reason);
        }

        row.appendChild(statusCell);
        const actionCell = document.createElement('td');
        actionCell.style.textAlign = 'center';
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'qg-import-remove-btn';
        removeButton.title = item.startsGroup ? 'Bỏ nhóm và các câu hỏi con' : 'Bỏ dòng này';
        removeButton.setAttribute('aria-label', removeButton.title);
        removeButton.innerHTML = '<i class="fa fa-trash-o" aria-hidden="true"></i>';
        removeButton.addEventListener('click', () => removeQgroupImportRow(item.rowNumber));
        actionCell.appendChild(removeButton);
        row.appendChild(actionCell);
        body.appendChild(row);
    });

    document.getElementById('qgImportTotalCount').textContent = String(qgImportPreviewRows.length);
    document.getElementById('qgImportValidCount').textContent = String(validRows.length);
    document.getElementById('qgImportInvalidCount').textContent = String(invalidRows.length);
    preview.style.display = qgImportPreviewRows.length > 0 ? 'block' : 'none';
    panel.classList.toggle('has-preview', qgImportPreviewRows.length > 0);
    confirmButton.disabled = validRows.length === 0 || validGroups.size === 0;
}

function showQgroupImportError(message) {
    const error = document.getElementById('qgImportError');
    const progress = document.getElementById('qgImportProgress');
    error.textContent = message;
    error.style.display = 'block';
    progress.classList.remove('is-active', 'is-indeterminate');
}

function setQgroupImportProgress(percent, label, indeterminate = false) {
    const progress = document.getElementById('qgImportProgress');
    const progressBar = document.getElementById('qgImportProgressBar');
    const progressLabel = document.getElementById('qgImportProgressLabel');
    const progressPercent = document.getElementById('qgImportProgressPercent');
    const normalizedPercent = Math.max(0, Math.min(100, Math.round(percent)));
    progress.classList.add('is-active');
    progress.classList.toggle('is-indeterminate', indeterminate);
    progressBar.style.width = normalizedPercent + '%';
    progressLabel.textContent = label;
    progressPercent.textContent = indeterminate ? 'Đang xử lý' : normalizedPercent + '%';
}

function resetQgroupImportPreview() {
    const error = document.getElementById('qgImportError');
    const preview = document.getElementById('qgImportPreview');
    const panel = document.querySelector('#impOverlay .imp-panel');
    const confirmButton = document.getElementById('qgImportConfirmButton');
    const progress = document.getElementById('qgImportProgress');
    qgImportPreviewRows = [];
    qgImportExcludedRows.clear();
    syncQgroupImportExcludedRows();
    error.textContent = '';
    error.style.display = 'none';
    preview.style.display = 'none';
    panel.classList.remove('has-preview');
    progress.classList.remove('is-active', 'is-indeterminate');
    confirmButton.disabled = true;
}

function readQgroupImportFile(file) {
    resetQgroupImportPreview();
    const extension = file.name.split('.').pop().toLowerCase();

    if (!['xlsx', 'xls', 'csv'].includes(extension)) {
        showQgroupImportError('Chỉ chấp nhận file .xlsx, .xls hoặc .csv.');

        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        showQgroupImportError('Dung lượng file không được vượt quá 5 MB.');

        return;
    }

    if ('undefined' === typeof XLSX) {
        showQgroupImportError('Không tải được thư viện đọc Excel. Vui lòng tải lại trang.');

        return;
    }

    const reader = new FileReader();
    setQgroupImportProgress(5, 'Đang đọc file...');
    reader.onprogress = event => {
        if (!event.lengthComputable) {
            setQgroupImportProgress(25, 'Đang đọc file...', true);

            return;
        }

        setQgroupImportProgress((event.loaded / event.total) * 45, 'Đang đọc file...');
    };
    reader.onload = function(event) {
        try {
            setQgroupImportProgress(55, 'Đang phân tích cấu trúc...');
            const workbook = 'csv' === extension
                ? XLSX.read(new TextDecoder('utf-8').decode(event.target.result), { type: 'string' })
                : XLSX.read(event.target.result, { type: 'array' });
            const sheet = workbook.Sheets[workbook.SheetNames[0]];
            const rows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '', raw: false });
            const header = findQgroupImportHeader(rows);

            if (!header || Object.keys(header.columns).length === 0) {
                showQgroupImportError('Không tìm thấy dòng tiêu đề chuẩn trong 10 dòng đầu.');
                document.getElementById('qgImportProgress').classList.remove('is-active');

                return;
            }

            if (header.duplicateColumns.length > 0) {
                showQgroupImportError('Dòng tiêu đề có cột bị lặp: ' + [...new Set(header.duplicateColumns)].join(', ') + '.');
                document.getElementById('qgImportProgress').classList.remove('is-active');

                return;
            }

            if (header.missingColumns.length > 0) {
                showQgroupImportError('Thiếu cột bắt buộc: ' + header.missingColumns.join(', ') + '.');
                document.getElementById('qgImportProgress').classList.remove('is-active');

                return;
            }

            if (rows.length - header.rowIndex - 1 > 5000) {
                showQgroupImportError('File import không được vượt quá 5.000 dòng dữ liệu.');

                return;
            }

            setQgroupImportProgress(75, 'Đang kiểm tra từng dòng...');
            qgImportPreviewRows = validateQgroupImportRows(rows, header);

            if (qgImportPreviewRows.length === 0) {
                showQgroupImportError('File không có dòng dữ liệu câu hỏi.');

                return;
            }

            renderQgroupImportPreview();
            setQgroupImportProgress(100, 'Đã kiểm tra xong dữ liệu.');
        } catch (error) {
            showQgroupImportError('Không thể đọc file. Vui lòng kiểm tra lại đúng cấu trúc file mẫu.');
        }
    };
    reader.onerror = function() {
        document.getElementById('qgImportProgress').classList.remove('is-active');
        showQgroupImportError('Không đọc được file đã chọn.');
    };
    reader.readAsArrayBuffer(file);
}

(function initializeQgroupImport() {
    const input = document.getElementById('qgImportFile');
    const dropzone = document.getElementById('qgImportDropzone');
    const fileName = document.getElementById('qgImportFileName');
    const form = document.getElementById('qgImportForm');
    const confirmButton = document.getElementById('qgImportConfirmButton');

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, event => {
            event.preventDefault();
            dropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, event => {
            event.preventDefault();
            dropzone.classList.remove('is-dragover');
        });
    });

    dropzone.addEventListener('drop', event => {
        const droppedFile = event.dataTransfer?.files?.[0];

        if (!droppedFile) {
            return;
        }

        const transfer = new DataTransfer();
        transfer.items.add(droppedFile);
        input.files = transfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    dropzone.addEventListener('keydown', event => {
        if (!['Enter', ' '].includes(event.key)) {
            return;
        }

        event.preventDefault();
        input.click();
    });

    input.addEventListener('change', event => {
        const file = event.target.files?.[0];

        if (!file) {
            resetQgroupImportPreview();

            return;
        }

        fileName.textContent = file.name;
        readQgroupImportFile(file);
    });

    confirmButton.addEventListener('click', () => {
        const validRows = qgImportPreviewRows.filter(row => row.valid && !row.declarationOnly);

        if (validRows.length === 0) {
            showQgroupImportError('Không có câu hỏi hợp lệ để import.');

            return;
        }

        confirmButton.disabled = true;
        confirmButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang import...';
        setQgroupImportProgress(100, 'Đang gửi và lưu dữ liệu...', true);
        setTimeout(() => form.submit(), 80);
    });
})();

(function() {
    function refreshDataSilently() {
        const url = window.location.href;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newCard = doc.getElementById('qgGroupListContainer') || doc.querySelector('.qg-card');
                const oldCard = document.getElementById('qgGroupListContainer') || document.querySelector('.qg-card');
                
                if (newCard && oldCard) {
                    oldCard.innerHTML = newCard.innerHTML;
                }
            })
            .catch(function(err) { console.error(err); });
    }

    if (window.BroadcastChannel) {
        const bc = new BroadcastChannel('vku_data_updates');
        bc.onmessage = function() { refreshDataSilently(); };
    }

    window.addEventListener('storage', function(e) {
        if (e.key === 'vku_item_updated') refreshDataSilently();
    });
    window.addEventListener('focus', function() {
        const lastUpdated = localStorage.getItem('vku_item_updated');
        
        if (lastUpdated && (!window._lastHandledUpdate || parseInt(lastUpdated) > window._lastHandledUpdate)) {
            window._lastHandledUpdate = parseInt(lastUpdated);
            refreshDataSilently();
        }
    });
})();
</script>
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('impOverlay').style.display = 'flex';
});
</script>
@endif
@endsection

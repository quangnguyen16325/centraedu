@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Quản lý học viên - Edura')
@section('hide_top_errors', true)
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
.edura-hv-wrap{font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1e293b}

.edura-hv-wrap select.form-control,.hv-modal-overlay select.form-control{appearance:none;-webkit-appearance:none;border-radius:12px!important;border:1.5px solid #cbd5e1!important;height:48px!important;font-size:14px!important;color:#1e293b!important;font-weight:700!important;padding:0 42px 0 16px!important;background-color:#fff!important;background-image:linear-gradient(45deg,transparent 50%,#94a3b8 50%),linear-gradient(135deg,#94a3b8 50%,transparent 50%)!important;background-position:calc(100% - 18px) 50%,calc(100% - 12px) 50%!important;background-size:6px 6px,6px 6px!important;background-repeat:no-repeat!important;box-shadow:none!important}
.edura-hv-wrap select.form-control:focus,.hv-modal-overlay select.form-control:focus{border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important;background-color:#fff!important;outline:none}
.edura-hv-wrap .center-filter-search-input:focus,
.edura-hv-wrap .center-form-select__button:focus,
.edura-hv-wrap .center-form-select.is-open .center-form-select__button,
.hv-modal-overlay .center-form-select__button:focus,
.hv-modal-overlay .center-form-select.is-open .center-form-select__button,
.hv-modal-overlay input:focus,
.hv-modal-overlay textarea:focus {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
    background-color: #fff !important;
    outline: none !important;
}
.hv-header-action{height:46px;padding:0 18px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.14);color:#fff!important;font-size:13px;font-weight:800;text-decoration:none!important;box-shadow:none;cursor:pointer}
.hv-header-action:hover{background:rgba(255,255,255,.22);color:#fff!important;text-decoration:none!important}
.hv-header-action-primary{background:rgba(255,255,255,.18)}

.edura-table-wrap{background:#fff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.03);margin-bottom:20px}
.edura-table-wrap::-webkit-scrollbar{height:8px}
.edura-table-wrap::-webkit-scrollbar-track{background:#f1f5f9}
.edura-table-wrap::-webkit-scrollbar-thumb{background:#94a3b8;border-radius:999px}
.edura-table{margin:0;font-size:13px;width:100%;min-width:0;table-layout:fixed}
.edura-table thead th{background:#f8fafc;border-bottom:2px solid #e2e8f0!important;font-weight:700;color:#475569;font-size:11px;text-transform:uppercase;letter-spacing:.5px;padding:12px 16px!important;white-space:nowrap}
.edura-table tbody td{padding:12px 16px!important;vertical-align:middle!important;border-color:#f1f5f9!important;color:#334155}
.edura-table tbody tr{transition:background .15s}
.edura-table tbody tr:hover,
.edura-table tbody tr:hover td{background:#f8fafc!important;color:#0f172a!important}
.edura-table tbody tr:hover .edura-name{color:#0f172a!important}
.hv-student-edit-target{cursor:text;user-select:text}

.edura-avatar{width:36px;height:36px;border-radius:50%;background:#475569;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;margin-right:10px;flex-shrink:0;box-shadow:none}
.edura-name{font-weight:700;color:#0f172a;text-decoration:none;transition:color .15s}
.edura-name:hover{color:#475569;text-decoration:none}
.edura-masv{font-size:11px;font-weight:700;color:#64748b;background:#f1f5f9;padding:3px 8px;border-radius:6px;font-family:monospace;display:inline-block;border:1px solid #e2e8f0}
.edura-student-email{display:none;margin-top:3px;color:#64748b;font-size:11px;line-height:1.4;overflow-wrap:anywhere}
.hv-class-count{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:68px;height:28px;padding:0 10px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;color:#475569;font-size:11.5px;font-weight:700;white-space:nowrap;box-sizing:border-box}
.hv-class-count i{color:#64748b;font-size:11px}

.edura-hv-wrap .gv-status{display:inline-flex;align-items:center;justify-content:center;gap:6px;width:104px;height:30px;padding:0 10px;border-radius:6px;font-size:11.5px;font-weight:700;white-space:nowrap;box-sizing:border-box}
.edura-hv-wrap .gv-status--active{border:1px solid #a7f3d0;background:#ecfdf5;color:#047857}
.edura-hv-wrap .gv-status--inactive{border:1px solid #fecaca;background:#fef2f2;color:#b91c1c}

.hv-action-btn{width:30px;height:30px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;border:1px solid transparent;cursor:pointer;transition:all .15s;text-decoration:none;padding:0;box-sizing:border-box}
.hv-btn-view{background:#f8fafc;border-color:#cbd5e1;color:#64748b!important}
.hv-btn-view:hover{background:#f1f5f9;border-color:#94a3b8;color:#334155!important}
.hv-btn-edit{background:#fff7ed;border-color:#fed7aa;color:#ea580c!important}
.hv-btn-edit:hover{background:#ffedd5;border-color:#fb923c;color:#c2410c!important}
.hv-btn-toggle-disable,.hv-btn-toggle-enable{background:#f8fafc;border-color:#cbd5e1;color:#64748b!important}
.hv-btn-toggle-disable:hover,.hv-btn-toggle-enable:hover{background:#f1f5f9;border-color:#94a3b8;color:#334155!important}
.hv-btn-del{background:#fef2f2;border-color:#fecaca;color:#ef4444!important}
.hv-btn-del:hover{background:#fee2e2;border-color:#fca5a5;color:#b91c1c!important}

.hv-empty{background:#fff;border-radius:16px;border:1.5px dashed #e2e8f0;padding:60px;text-align:center;color:#94a3b8}
.edura-hv-wrap .center-page-header{margin-bottom:24px!important}
.edura-hv-wrap .center-filter-content{gap:24px!important}
.edura-hv-wrap .center-filter-fields > *{flex:1!important;min-width:180px!important;max-width:none!important}
.edura-hv-wrap .center-filter-search-box{flex:0 1 280px!important;min-width:240px!important;max-width:280px!important}
.edura-hv-wrap .center-pagination-wrapper{margin-top:0!important}

.hv-quick-search{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:0 0 16px}
.hv-quick-search__input{position:relative;flex:1;min-width:260px;max-width:420px}
.hv-quick-search__icon{position:absolute;left:14px;top:50%;z-index:1;transform:translateY(-50%);color:#94a3b8;font-size:13px;pointer-events:none}
.hv-quick-search input{width:100%;height:38px;padding:0 14px 0 36px;border:1px solid #cbd5e1;border-radius:10px;color:#0f172a;font-size:13px;font-weight:500;background:#fff;outline:0;box-sizing:border-box;transition:border-color .2s,box-shadow .2s}
.hv-quick-search input::placeholder{color:#94a3b8}
.hv-quick-search input:focus{border-color:#64748b;box-shadow:0 0 0 3px rgba(100,116,139,.15)}
.hv-quick-search__sort{display:flex;align-items:center;gap:8px;margin-left:auto}
.hv-quick-search__sort label{display:flex;align-items:center;gap:6px;margin:0;color:#475569;font-size:13px;font-weight:600;white-space:nowrap}
.hv-quick-search__sort .center-form-select{min-width:170px;max-width:210px;margin-bottom:0!important}
.hv-quick-search__sort .center-form-select__button{height:38px!important;min-height:38px!important;max-height:38px!important;border:1px solid #cbd5e1!important;border-radius:10px!important;color:#0f172a!important;font-size:13px!important;font-weight:600!important;background:#fff!important}
.hv-quick-search__sort .center-form-select__button:focus,.hv-quick-search__sort .center-form-select.is-open .center-form-select__button{border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.12)!important;background:#f8fafc!important}
.hv-quick-search__sort .center-form-select__option:hover,.hv-quick-search__sort .center-form-select__option.is-selected{background:#f1f5f9!important;color:#0f172a!important}

.hv-class-history-button{border:0;background:transparent;padding:0;cursor:pointer}
.hv-class-history-button:hover .hv-class-count{border-color:var(--primary-color,#1E3A8A);color:var(--primary-color,#1E3A8A);background:#fff7f7}
.hv-class-history-button:disabled{cursor:default}
.hv-class-history-button:disabled .hv-class-count{opacity:.65}
.hv-history-summary{padding:16px 20px;border-bottom:1px solid #e2e8f0;background:#f8fafc}
.hv-history-name{font-size:15px;font-weight:800;color:#0f172a}.hv-history-meta{margin-top:4px;font-size:12px;color:#64748b}
.hv-history-list{max-height:440px;padding:12px 20px 20px;display:grid;gap:10px;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#94a3b8 #f1f5f9}.hv-history-list::-webkit-scrollbar{width:8px}.hv-history-list::-webkit-scrollbar-track{background:#f1f5f9;border-radius:999px}.hv-history-list::-webkit-scrollbar-thumb{background:#94a3b8;border-radius:999px}
.hv-history-row{width:100%;border:1px solid #e2e8f0;border-radius:10px;background:#fff;padding:14px;text-align:left;cursor:pointer;transition:.15s}.hv-history-row:hover{border-color:#94a3b8;background:#f8fafc}.hv-history-row__top{display:flex;align-items:flex-start;gap:12px}.hv-history-row__main{min-width:0;flex:1}.hv-history-row__name{font-size:13px;font-weight:800;color:#1e293b;overflow-wrap:anywhere}.hv-history-row__code{display:inline-flex;margin-top:5px;padding:2px 6px;border-radius:5px;background:#f1f5f9;border:1px solid #e2e8f0;color:#475569;font:700 11px monospace}.hv-history-row__badge{margin-left:auto;white-space:nowrap;font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#f1f5f9;color:#475569}.hv-history-row__badge.is-active{background:#ecfdf5;color:#047857}.hv-history-row__progress{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;gap:8px;margin-top:12px;color:#64748b;font-size:11px;font-weight:700}.hv-history-row__progress-track{height:7px;border-radius:999px;background:#e2e8f0;overflow:hidden}.hv-history-row__progress-bar{height:100%;border-radius:inherit;background:#10b981}.hv-history-row__joined{display:flex;justify-content:flex-end;align-items:center;gap:5px;margin-top:7px;color:#94a3b8;font-size:11px}.hv-history-row__details{display:none;margin-top:12px;padding-top:12px;border-top:1px solid #e2e8f0;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.hv-history-row.is-expanded .hv-history-row__details{display:grid}.hv-history-row__item{font-size:11px;color:#64748b}.hv-history-row__item strong{display:block;margin-top:3px;color:#334155;font-size:12px;line-height:1.4}.hv-history-empty{padding:32px 20px;text-align:center;color:#94a3b8;font-size:13px}.hv-history-loading{padding:36px;text-align:center;color:#64748b}

.hv-template-download {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    color: #334155;
    text-decoration: none !important;
    transition: all .2s ease;
    margin-bottom: 16px;
}
.hv-template-download:hover {
    border-color: #16a34a;
    background: #f0fdf4;
    color: #16a34a !important;
    text-decoration: none !important;
}
.hv-template-download > .fa-file-excel-o {
    color: #16a34a;
    font-size: 22px;
}
.hv-template-download > div {
    flex: 1;
}
.hv-template-download strong {
    display: block;
    color: #16a34a;
    font-size: 13px;
    font-weight: 700;
}
.hv-template-download small {
    color: #64748b;
    font-size: 11px;
}
.hv-template-download > .fa-download {
    color: #16a34a;
}

.hv-import-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 12.5px;
    font-weight: 600;
    margin-bottom: 14px;
    display: none;
}
.hv-import-preview {
    margin-top: 16px;
    border-top: 1px dashed #cbd5e1;
    padding-top: 16px;
}
.hv-import-preview-head {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 10px;
    flex-wrap: wrap;
    gap: 6px;
}
.hv-import-preview-head strong {
    font-size: 13.5px;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
}
.hv-import-preview-head span {
    font-size: 12px;
    color: #64748b;
}
.hv-modal-table-container {
    max-height: 280px;
    overflow-y: auto;
    overflow-x: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    -webkit-overflow-scrolling: touch;
}
.hv-import-table {
    width: 100%;
    min-width: 920px;
    margin-bottom: 0;
    font-size: 12px;
}
.hv-import-table thead th {
    position: sticky;
    top: 0;
    background: #f8fafc !important;
    color: #475569;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
    padding: 9px 12px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    white-space: nowrap;
    z-index: 2;
}
.hv-import-table tbody td {
    padding: 8px 12px !important;
    vertical-align: middle !important;
    border-color: #f1f5f9 !important;
    white-space: nowrap;
}
.hv-import-table tbody tr.hv-row-valid td {
    background: #ffffff;
}
.hv-import-table tbody tr.hv-row-invalid td {
    background: #fef2f2 !important;
    color: #475569;
}
.hv-remove-row-btn {
    background: #ffffff;
    border: 1px solid #fca5a5;
    color: #ef4444;
    width: 26px;
    height: 26px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    padding: 0;
}
.hv-remove-row-btn:hover {
    background: #ef4444;
    color: #ffffff;
    border-color: #ef4444;
}
.hv-filter-invalid-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: #b91c1c;
    background: #ffffff;
    border: 1px solid #fecaca;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.hv-filter-invalid-btn:hover {
    background: #fef2f2;
    border-color: #ef4444;
    color: #991b1b;
}
.hv-import-legend {
    display: flex;
    gap: 16px;
    font-size: 11.5px;
    color: #64748b;
    margin-top: 8px;
    align-items: center;
}
.hv-import-empty {
    text-align: center;
    padding: 24px;
    color: #94a3b8;
    font-size: 13px;
    font-weight: 600;
    border: 1px dashed #cbd5e1;
    border-radius: 10px;
    margin-top: 14px;
}

.hv-modal-overlay {
    display: none;
    position: fixed;
    z-index: 1080;
    inset: 0;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    transition: opacity 0.2s ease, visibility 0.2s ease;
}
.hv-modal-overlay.is-visible {
    display: flex;
}
.hv-modal-overlay .modal-dialog {
    width: min(1000px, calc(100% - 24px)) !important;
    max-width: 1000px !important;
    margin: 0 auto !important;
    transition: width 0.25s ease, max-width 0.25s ease;
}
.hv-modal-overlay .modal-dialog.hv-modal-dialog--wide {
    width: min(1000px, calc(100% - 24px)) !important;
    max-width: 1000px !important;
}
.hv-modal-overlay .modal-content {
    display: flex;
    flex-direction: column;
    max-height: calc(100dvh - 32px);
    border-radius: 18px !important;
    overflow: hidden !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22) !important;
    background: #ffffff !important;
}
.hv-modal-overlay form {
    display: flex;
    flex-direction: column;
    min-height: 0;
    flex: 1;
}
.hv-modal-overlay .modal-body {
    overflow-y: auto;
    min-height: 0;
    scrollbar-width: thin;
    scrollbar-color: #94a3b8 #f1f5f9;
}
.hv-modal-overlay .modal-body::-webkit-scrollbar {
    width: 8px;
}
.hv-modal-overlay .modal-body::-webkit-scrollbar-track {
    background: #f1f5f9;
}
.hv-modal-overlay .modal-body::-webkit-scrollbar-thumb {
    border: 2px solid #f1f5f9;
    border-radius: 999px;
    background: #94a3b8;
}
.hv-dialog-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    background: #ffffff;
    border-radius: 18px 18px 0 0;
}
.hv-dialog-title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
}
.hv-dialog-title i {
    color: var(--primary-color, #1E3A8A);
}
.hv-dialog-close {
    background: transparent;
    border: none;
    font-size: 22px;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px;
    border-radius: 8px;
    line-height: 1;
    transition: color 0.15s ease, background-color 0.15s ease;
}
.hv-dialog-close:hover {
    color: #0f172a;
    background-color: #f1f5f9;
}

.center-modal-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    padding: 0 20px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.15s ease;
    text-decoration: none !important;
}
.center-modal-action--secondary {
    border-color: #cbd5e1;
    background: #ffffff;
    color: #475569;
}
.center-modal-action--secondary:hover {
    border-color: #94a3b8;
    background: #f1f5f9;
    color: #0f172a;
}
.center-modal-action--primary {
    background: var(--primary-color, #1E3A8A);
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.2);
}
.center-modal-action--primary:hover {
    background: var(--primary-dark, #172554);
    color: #ffffff !important;
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
}

.hv-file-box {
    width: 100%;
    height: 48px;
    padding: 0 12px;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    background: #ffffff;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.hv-file-box:focus-within {
    border-color: #94a3b8;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    background: #fff;
}
.hv-file-box .center-form-file {
    width: 100%;
    display: flex;
    align-items: center;
    margin: 0 !important;
}
.hv-file-box .center-form-file__btn {
    margin: 0 !important;
    line-height: 1.2;
}
.hv-file-box .center-form-file__name {
    margin: 0 !important;
    display: inline-flex;
    align-items: center;
    line-height: 1.2;
}
.hv-import-dropzone {
    display: flex;
    min-height: 124px;
    padding: 20px;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 10px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
}
.hv-import-dropzone:hover,
.hv-import-dropzone:focus-visible,
.hv-import-dropzone.is-dragover {
    border-color: #94a3b8;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    outline: none;
}
.hv-import-dropzone > .fa-cloud-upload {
    color: var(--primary-color, #1E3A8A);
    font-size: 30px;
}
.hv-import-dropzone > span,
.hv-import-dropzone > input {
    display: block;
}
.hv-import-dropzone > span {
    color: #1e293b;
    font-size: 13px;
}
.hv-import-dropzone > span:last-of-type {
    color: #64748b;
    font-size: 11px;
}
.hv-guide-table-wrap {
    max-height: 240px;
    overflow-y: auto;
    overflow-x: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    margin-top: 6px;
}
.hv-guide-table {
    width: 100%;
    margin-bottom: 0;
    font-size: 12px;
    border-collapse: collapse;
}
.hv-guide-table thead th {
    position: sticky;
    top: 0;
    background: #f8fafc !important;
    color: #475569;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
    padding: 8px 12px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    white-space: nowrap;
    z-index: 2;
}
.hv-guide-table tbody td {
    padding: 7px 12px !important;
    vertical-align: middle !important;
    border-color: #f1f5f9 !important;
    font-size: 12px;
    line-height: 1.4;
}
.hv-guide-table code {
    padding: 2px 6px;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}
.hv-badge-required {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
    white-space: nowrap;
}
.hv-badge-optional {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    white-space: nowrap;
}

.scroll-hint-mobile,
.center-data-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 8px;
    font-weight: 600;
}
.scroll-hint-mobile i,
.center-data-table-scroll-hint i {
    color: var(--primary-color, #1E3A8A);
    font-size: 13px;
}

@media (max-width: 1024px) {
    .scroll-hint-mobile,
    .center-data-table-scroll-hint {
        display: flex;
    }
}

@media(max-width:767px){
    .hv-quick-search{align-items:stretch;flex-direction:column;gap:10px}.hv-quick-search__input,.hv-quick-search__sort{flex:1 1 auto;width:100%;min-width:0;margin-left:0}.hv-quick-search__sort{justify-content:space-between}.hv-quick-search__sort .center-form-select{min-width:0;max-width:calc(100% - 110px);flex:1}
    .hv-history-list{padding:10px 14px 14px}.hv-history-summary{padding:14px}.hv-history-row__details{grid-template-columns:1fr}
    .edura-hv-wrap .center-filter-search-box{
        flex:1 1 100%!important;
        width:100%!important;
        min-width:0!important;
        max-width:none!important;
    }
    .edura-hv-wrap .hv-student-stat-cards{
        grid-template-columns:repeat(2,minmax(0,1fr))!important;
        gap:10px!important;
    }
    .edura-hv-wrap .hv-student-stat-cards .center-stat-card{
        min-width:0!important;
        width:100%!important;
    }
    .edura-table-wrap{border-radius:12px}
    .hv-modal-overlay{padding:12px}
    .hv-modal-overlay .modal-dialog{width:100%!important;max-width:100%!important;margin:0 auto!important}
    .hv-modal-overlay .modal-body{padding:18px!important}
    .hv-modal-overlay .modal-footer{
        display:flex!important;
        align-items:stretch!important;
        flex-direction:column!important;
        gap:10px!important;
        padding:14px 18px!important;
    }
    .hv-modal-overlay #import-student-valid-count{
        display:flex!important;
        align-items:flex-start;
        gap:6px;
        width:100%;
        min-width:0;
        line-height:1.4;
        text-align:left!important;
        white-space:normal;
        overflow-wrap:anywhere;
    }
    .hv-modal-overlay #import-student-valid-count[style*="display:none"],
    .hv-modal-overlay #import-student-valid-count[style*="display: none"]{
        display:none!important;
    }
    .hv-modal-overlay #import-student-valid-count > i{
        flex:0 0 auto;
        margin-top:2px;
    }
    .hv-import-footer-actions{
        display:flex!important;
        width:100%;
        margin-left:0!important;
        gap:10px!important;
    }
    .hv-import-footer-actions .center-modal-action{
        flex:1 1 0;
        min-width:0;
        padding:0 10px;
        white-space:nowrap;
    }
    .scroll-hint-mobile,
    .center-data-table-scroll-hint {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 500;
    }
}

@media (min-width:768px) and (max-width:1024px){
    .edura-table thead th,.edura-table tbody td{padding:10px 8px!important}
    .edura-table th:nth-child(1),.edura-table td:nth-child(1),.edura-table th:nth-child(4),.edura-table td:nth-child(4){display:none}
    .edura-table th:nth-child(2){width:104px!important}
    .edura-table th:nth-child(5){width:118px!important}
    .edura-table th:nth-child(6){width:88px!important}
    .edura-table th:nth-child(7){width:118px!important}
    .edura-table th:nth-child(8){width:136px!important}
    .edura-student-email{display:block}
}

@media(max-width:767px){
    .center-data-table-scroll-hint{display:none!important}
    .edura-table,.edura-table tbody,.edura-table tr,.edura-table td{display:block;width:100%}
    .edura-table thead{display:none}
    .edura-table tbody{padding:10px}
    .edura-table tbody tr{display:grid;gap:0;margin-bottom:10px;padding:6px 0;border:1px solid #e2e8f0;border-radius:12px;background:#fff;overflow:hidden}
    .edura-table tbody tr:last-child{margin-bottom:0}
    .edura-table tbody td{display:grid;grid-template-columns:minmax(110px,34%) minmax(0,1fr);align-items:center;gap:10px;padding:10px 14px!important;border:0!important;border-bottom:1px solid #f1f5f9!important;text-align:left!important;min-width:0}
    .edura-table tbody td:last-child{border-bottom:0!important}
    .edura-table tbody td::before{content:attr(data-label);font-size:10px;font-weight:800;letter-spacing:.4px;text-transform:uppercase;color:#64748b}
    .edura-table tbody td:first-child{display:none}
    .edura-table tbody td > *{min-width:0}
    .edura-table tbody td:nth-child(3) > div{justify-content:flex-start!important}
    .edura-table tbody td:nth-child(6),.edura-table tbody td:nth-child(7),.edura-table tbody td:nth-child(8){justify-items:start}
    .edura-table tbody td[data-label="Lớp đã tham gia"]{justify-items:start!important;text-align:left!important}
    .edura-table tbody td[data-label="Lớp đã tham gia"] .hv-class-history-button{justify-self:start}
}

</style>

<div class="col-md-12 edura-hv-wrap">

@php
    $classFilterOptions = collect($classes ?? [])->map(function ($class) {
        $value = (string) data_get($class, 'id', '');
        $label = data_get($class, 'ten_lop') ?: data_get($class, 'tenlop') ?: data_get($class, 'ma_lop') ?: data_get($class, 'malop') ?: $value;

        return ['value' => $value, 'label' => (string) $label];
    })->filter(fn ($option) => '' !== $option['value'])->values()->all();

    $programFilterOptions = collect($programs ?? [])->map(function ($program) {
        $value = (string) data_get($program, 'id', '');
        $label = data_get($program, 'ten') ?: data_get($program, 'name') ?: $value;

        return ['value' => $value, 'label' => (string) $label];
    })->filter(fn ($option) => '' !== $option['value'])->values()->all();

    $courseFilterOptions = collect($courses ?? [])->map(function ($course) {
        $value = (string) data_get($course, 'id', '');
        $code = (string) data_get($course, 'ma_khoa_hoc', '');
        $name = (string) (data_get($course, 'ten') ?: $value);
        $label = '' !== $code ? $code . ' - ' . $name : $name;

        return ['value' => $value, 'label' => $label];
    })->filter(fn ($option) => '' !== $option['value'])->values()->all();

    $classStatusOptions = [
        ['value' => 'assigned', 'label' => 'Đã xếp lớp'],
        ['value' => 'unassigned', 'label' => 'Chưa xếp lớp'],
    ];

    $scoreSortOptions = [
        ['value' => '', 'label' => 'Mặc định'],
        ['value' => 'name_asc', 'label' => 'Theo tên A-Z'],
        ['value' => 'name_desc', 'label' => 'Theo tên Z-A'],
        ['value' => 'score_desc', 'label' => 'Điểm cao đến thấp'],
        ['value' => 'score_asc', 'label' => 'Điểm thấp đến cao'],
    ];

    $accountStatusOptions = [
        ['value' => 'active', 'label' => 'Hoạt động'],
        ['value' => 'inactive', 'label' => 'Vô hiệu hóa'],
    ];
@endphp

<x-center.page-header title="Quản lý học viên" description="Quản lý danh sách, hồ sơ và trạng thái học viên trung tâm" icon="users">
    <x-slot:actions>
        <a href="{{ route('ad.center.class_assignment_requests.index') }}" class="center-page-header-btn">
            <i class="fa fa-list-alt"></i><span>Chờ xếp lớp</span>
        </a>
        <a href="{{ route('ad.center.student.create') }}" class="center-page-header-btn">
            <i class="fa fa-user-plus"></i><span>Thêm học viên</span>
        </a>
        <button type="button" class="center-page-header-btn" onclick="openImportModal()">
            <i class="fa fa-upload"></i><span>Import</span>
        </button>
    </x-slot:actions>
</x-center.page-header>

@if(session('import_errors') || $errors->any())
@php
    $importErrors = session('import_errors') ?: $errors->all();
@endphp
<div style="background:#fff7f7;color:#991b1b;border:1px solid #fecaca;border-left:4px solid #b91c1c;padding:14px 16px;border-radius:12px;margin-bottom:16px;font-size:13px">
    <div style="display:flex;align-items:center;gap:8px;font-weight:800;margin-bottom:8px">
        <i class="fa fa-exclamation-circle"></i>
        <span>Không import dữ liệu. Vui lòng kiểm tra lại file.</span>
    </div>
    <ul style="margin:0;padding-left:22px;line-height:1.7;font-weight:600">
        @foreach(array_slice($importErrors, 0, 8) as $importError)
            <li>{{ $importError }}</li>
        @endforeach
    </ul>
    @if(count($importErrors) > 8)
        <div style="margin-top:6px;color:#7f1d1d;font-weight:700">
            Còn {{ count($importErrors) - 8 }} lỗi khác. Vui lòng sửa các lỗi đầu tiên rồi import lại.
        </div>
    @endif
</div>
@endif

<x-center.stat-cards class="hv-student-stat-cards" :items="[
    ['count' => number_format($totalCount ?? 0), 'label' => 'Tổng học viên', 'icon' => 'fa-users', 'type' => 'primary'],
    ['count' => number_format($activatedCount ?? 0), 'label' => 'Đang hoạt động', 'icon' => 'fa-check-circle', 'type' => 'success'],
    ['count' => number_format($enrolledCount ?? 0), 'label' => 'Đã xếp lớp', 'icon' => 'fa-graduation-cap', 'type' => 'info'],
    ['count' => number_format($disabledCount ?? 0), 'label' => 'Vô hiệu hóa', 'icon' => 'fa-ban', 'type' => 'danger'],
]" />

<x-center.filter-bar :action="route('ad.center.student.index')" method="GET" title="Bộ lọc học viên"
    searchName="search" searchLabel="Từ khóa tìm kiếm" :searchValue="$search ?? ''"
    searchPlaceholder="Nhập mã SV, tên hiển thị hoặc email" :resetUrl="route('ad.center.student.index')">
    <x-slot:fields>
        <div class="center-filter-field"><x-center.form-select id="studentClassFilter" name="lhp_id" label="Lớp học phần" :options="$classFilterOptions" :selected="(string)($lhpId ?? '')" placeholder="Tất cả lớp học phần" /></div>
        <div class="center-filter-field"><x-center.form-select id="studentProgramFilter" name="program_id" label="Chương trình" :options="$programFilterOptions" :selected="(string)($programId ?? '')" placeholder="Tất cả chương trình" /></div>
        <div class="center-filter-field"><x-center.form-select id="studentCourseFilter" name="course_id" label="Khóa học" :options="$courseFilterOptions" :selected="(string)($courseId ?? '')" placeholder="Tất cả khóa học" /></div>
        <div class="center-filter-field"><x-center.form-select id="studentClassStatusFilter" name="class_status" label="Xếp lớp" :options="$classStatusOptions" :selected="(string)($classStatus ?? '')" placeholder="Tất cả trạng thái" /></div>
        <div class="center-filter-field"><x-center.form-select id="studentAccountStatusFilter" name="account_status" label="Trạng thái" :options="$accountStatusOptions" :selected="(string)($accountStatus ?? '')" placeholder="Tất cả trạng thái" /></div>
    </x-slot:fields>
</x-center.filter-bar>


<form id="studentQuickSearchForm" class="hv-quick-search" action="{{ route('ad.center.student.index') }}" method="GET" role="search">
    @foreach(request()->except(['search', 'score_sort', 'page']) as $key => $value)
        @if(is_scalar($value))
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endif
    @endforeach
    <div class="hv-quick-search__input">
        <i class="fa fa-search hv-quick-search__icon" aria-hidden="true"></i>
        <input id="studentQuickSearchInput" type="search" name="search" value="{{ $search ?? '' }}" placeholder="Tìm nhanh theo mã, tên, email hoặc số điện thoại" aria-label="Tìm nhanh học viên">
    </div>
    <div class="hv-quick-search__sort">
        <label for="studentQuickSort"><i class="fa fa-sort-amount-desc"></i> Sắp xếp theo</label>
        <x-center.form-select
            id="studentQuickSort"
            name="score_sort"
            :options="$scoreSortOptions"
            :selected="(string)($scoreSort ?? '')"
            :show-placeholder="false"
        />
    </div>
</form>

<div id="studentListContainer">
@if(empty($students) || (is_countable($students) && count($students) == 0))
<div class="hv-empty">
    <i class="fa fa-users" style="font-size:48px;display:block;margin-bottom:12px;color:var(--primary-color,#8b1e1e);opacity:.6"></i>
    <div style="font-weight:600;color:#475569;margin-bottom:4px">Chưa có học viên nào</div>
    <div style="font-size:13px">Chọn <strong>Thêm mới</strong> hoặc <strong>Import Excel</strong> để bắt đầu</div>
</div>
@else
<div class="edura-table-wrap">
<table class="table edura-table">
<thead><tr>
    <th style="width:40px">#</th>
    <th style="width:130px">Mã SV</th>
    <th>Học viên</th>
    <th>Liên hệ (Email / SĐT)</th>
    <th style="text-align:center">Số lượng lớp</th>
    <th style="text-align:center">Điểm BQ</th>
    <th style="text-align:center">Trạng thái</th>
    <th style="width:190px;text-align:center">Thao tác</th>
</tr></thead>
<tbody>
@foreach($students as $i => $s)
@php
    $currentPage = method_exists($students, 'currentPage') ? $students->currentPage() : 1;
    $perPage = method_exists($students, 'perPage') ? $students->perPage() : 20;
    $indexNum = ($currentPage - 1) * $perPage + $i + 1;
    $masv = is_object($s) ? $s->masv : ($s['masv'] ?? '');
    $hodem = is_object($s) ? ($s->hodem ?? '') : ($s['hodem'] ?? '');
    $ten = is_object($s) ? ($s->ten ?? '') : ($s['ten'] ?? '');
    $displayName = is_object($s) ? ($s->ten_hien_thi ?? trim($hodem.' '.$ten)) : ($s['ten_hien_thi'] ?? trim($hodem.' '.$ten));
    $email = is_object($s) ? ($s->email ?? '') : ($s['email'] ?? '');
    $phone = is_object($s) ? ($s->sdt_zalo_line ?? $s->dienthoai ?? '') : ($s['sdt_zalo_line'] ?? $s['dienthoai'] ?? '');
    $isActivated = is_object($s) ? ($s->is_activated ?? 1) : ($s['is_activated'] ?? 1);
    $lopCount = is_object($s) ? ($s->lop_count ?? 0) : ($s['lop_count'] ?? 0);
    $classHistoryUrl = route('ad.center.student.class_history', ['masv' => $masv]);
    $diemTb = is_object($s) ? ($s->diem_tb ?? null) : ($s['diem_tb'] ?? null);
    $anhthe = is_object($s) ? ($s->avatar_url ?: ($s->anhthe ?? $s->avatar ?? null)) : (($s['avatar_url'] ?? null) ?: ($s['anhthe'] ?? $s['avatar'] ?? null));
    $anhtheSrc = !empty($anhthe) && filter_var($anhthe, FILTER_VALIDATE_URL)
        ? $anhthe
        : (!empty($anhthe) ? asset(ltrim($anhthe, '/')) : null);
    $initials = mb_strtoupper(mb_substr($ten ?: $displayName, 0, 1, 'UTF-8'));
@endphp
<tr class="hv-student-row" data-edit-url="{{ route('ad.center.student.edit', ['masv' => $masv]) }}">
    <td data-label="STT" style="color:#94a3b8;font-size:12px;font-weight:700">{{ $indexNum }}</td>
    <td data-label="Mã học viên">
        <x-center.student-code :code="$masv" class="hv-student-edit-target" title="Nhấn chuột phải để chỉnh sửa thông tin học viên" />
    </td>
    <td data-label="Học viên">
        <div style="display:flex;align-items:center">
            @if(!empty($anhtheSrc))
                <img src="{{ $anhtheSrc }}" class="edura-avatar" style="object-fit:cover;border:1.5px solid #e2e8f0" alt="{{ $displayName }}">
            @else
                <span class="edura-avatar">{{ $initials }}</span>
            @endif
            <div>
                <span class="edura-name hv-student-edit-target" title="Nhấn chuột phải để chỉnh sửa thông tin học viên">{{ $displayName }}</span>
                @if($email)
                    <div class="edura-student-email">{{ $email }}</div>
                @endif
            </div>
        </div>
    </td>
    <td data-label="Liên hệ" style="font-size:12px">
        <div style="color:#1e293b;font-weight:600">{{ $email ?: '—' }}</div>
        @if($phone)
        <div style="font-size:11px;color:#64748b;margin-top:2px"><i class="fa fa-phone"></i> {{ $phone }}</div>
        @endif
    </td>
    <td data-label="Lớp đã tham gia" style="text-align:center">
        <button type="button" class="hv-class-history-button" onclick="openStudentClassHistory('{{ $classHistoryUrl }}')" title="Xem các lớp học đã tham gia">
            <span class="hv-class-count">
                <i class="fa fa-book" aria-hidden="true"></i>
                {{ $lopCount }} lớp
            </span>
        </button>
    </td>
    <td data-label="Điểm trung bình" style="text-align:center">
        @if($diemTb !== null && $diemTb !== '')
            <span style="font-weight:700;color:#334155;font-size:13px">
                {{ number_format((float)$diemTb, 1) }}
            </span>
        @else
            <span style="color:#cbd5e1">—</span>
        @endif
    </td>
    <td data-label="Trạng thái" style="text-align:center">
        @if(1 == $isActivated)
            <span class="gv-status gv-status--active">
                <i class="fa fa-circle" aria-hidden="true"></i> Hoạt động
            </span>
        @else
            <span class="gv-status gv-status--inactive">
                <i class="fa fa-circle" aria-hidden="true"></i> Vô hiệu hóa
            </span>
        @endif
    </td>
    <td data-label="Thao tác" style="text-align:center">
        <div style="display:flex;gap:4px;justify-content:center">
            <a href="{{ route('ad.center.student.show', ['masv' => $masv]) }}" class="hv-action-btn hv-btn-view" title="Xem chi tiết"><i class="fa fa-eye"></i></a>
            <a href="{{ route('ad.center.student.edit', ['masv' => $masv]) }}" class="hv-action-btn hv-btn-edit" title="Chỉnh sửa"><i class="fa fa-pencil"></i></a>
            
            @if(1 == $isActivated)
            <button type="button" class="hv-action-btn hv-btn-toggle-disable" title="Vô hiệu hóa" onclick="openDeleteModal('{{ $masv }}', '{{ addslashes($displayName) }}', 'toggle_disable')">
                <i class="fa fa-power-off"></i>
            </button>
            @else
            <button type="button" class="hv-action-btn hv-btn-toggle-enable" title="Kích hoạt" onclick="openDeleteModal('{{ $masv }}', '{{ addslashes($displayName) }}', 'toggle_enable')">
                <i class="fa fa-check"></i>
            </button>
            @endif

            <button type="button" class="hv-action-btn hv-btn-del" title="Xóa học viên" onclick="openDeleteModal('{{ $masv }}', '{{ addslashes($displayName) }}', 'delete')">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    </td>
</tr>
@endforeach
</tbody></table>
</div>

@if(method_exists($students, 'hasPages') && $students->hasPages())
    @include('center.partials.center_pagination', [
        'paginator' => $students,
        'itemLabel' => 'học viên',
    ])
@endif

@endif
</div>
</div>

@include('center.partials.center_confirm_modal', [
    'modalId' => 'bhtt-delete-overlay',
    'titleTextId' => 'bhtt-delete-title',
    'iconId' => 'bhtt-delete-icon',
    'contentId' => 'bhtt-delete-message',
    'cancelId' => 'bhtt-delete-cancel',
    'confirmId' => 'bhtt-delete-btn',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận thao tác',
    'message' => '',
    'confirmText' => 'Xác nhận',
])
<form id="bhtt-delete-form" method="POST" action="" hidden>
    @csrf
</form>

<div class="hv-modal-overlay" id="importModal" tabindex="-1">
    <div class="modal-dialog" id="importModalDialog">
        <div class="modal-content">
            <div class="hv-dialog-header">
                <h4 class="hv-dialog-title">
                    <i class="fa fa-upload"></i>
                    <span>Import Học viên từ CSV/XLSX</span>
                </h4>
                <button type="button" class="hv-dialog-close" onclick="closeImportModal()" aria-label="Đóng">&times;</button>
            </div>
            <form id="studentImportForm" action="{{ route('ad.center.student.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:24px">
                    <div class="form-group" style="margin-bottom:20px">
                        <x-center.form-select
                            id="importClassFilter"
                            name="center_lhp_id"
                            label="Lớp học phần *"
                            :options="$classFilterOptions"
                            selected=""
                            placeholder="Chọn lớp"
                            :required="true"
                        />
                    </div>
                    <a href="{{ route('ad.center.student.import.template', ['v' => 'xlsx']) }}" class="hv-template-download" title="Tải xuống file mẫu Excel chuẩn" style="margin-bottom:16px">
                        <i class="fa fa-file-excel-o"></i>
                        <div>
                            <strong>Tải file mẫu Excel (.xlsx)</strong>
                            <small>Cấu trúc dữ liệu chuẩn Edura dành cho học viên</small>
                        </div>
                        <i class="fa fa-download"></i>
                    </a>

                    <div class="form-group" style="margin-bottom:0">
                        <label for="importStudentFile" style="font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;display:block">
                            Tệp CSV/XLSX thông tin học viên <span style="color:var(--primary-color,#1E3A8A)">*</span>
                        </label>
                        <label for="importStudentFile" class="hv-import-dropzone" id="importStudentDropzone" tabindex="0">
                            <i class="fa fa-cloud-upload"></i>
                            <span>Chọn file từ máy tính hoặc kéo thả vào đây</span>
                            <span id="importStudentFileName">Hỗ trợ định dạng file .xlsx, .xls, .csv</span>
                            <input type="file" id="importStudentFile" name="file" accept=".csv,.xlsx,.xls" style="display:none">
                        </label>

                        <div class="hv-import-guide-wrap" style="margin-top:12px">
                            <div class="center-data-table-scroll-hint scroll-hint-mobile" id="importGuideScrollHint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ bảng</div>
                            <div class="hv-guide-table-wrap">
                                <table class="table table-bordered hv-guide-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 130px;">Tên cột file</th>
                                            <th style="width: 105px; text-align: center;">Tính chất</th>
                                            <th>Quy tắc &amp; Diễn giải</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>masv</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                            <td>Mã học viên (nhập thủ công, tối đa 50 ký tự). Chỉ gồm chữ cái, chữ số và <code>. @ # _ -</code>. Tự động loại bỏ mọi khoảng trắng ở giữa. Không trùng trong file &amp; hệ thống.</td>
                                        </tr>
                                        <tr>
                                            <td><code>ho_ten</code><br><small style="color:#64748b">hoặc <code>hodem</code> &amp; <code>ten</code></small></td>
                                            <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                            <td>Họ tên học viên (tối đa 255 ký tự). Có thể nhập 1 cột <code>ho_ten</code> (hệ thống tự tách) hoặc 2 cột <code>hodem</code> &amp; <code>ten</code>. Khoảng trắng dư thừa ở giữa sẽ tự động gộp thành 1.</td>
                                        </tr>
                                        <tr>
                                            <td><code>email</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                            <td>Email đăng nhập (ví dụ: <code>hocvien@edura.edu.vn</code>). Tối đa 255 ký tự, không trùng trong file và trên hệ thống.</td>
                                        </tr>
                                        <tr>
                                            <td><code>password</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                            <td>Mật khẩu tài khoản học viên, tối thiểu 6 ký tự.</td>
                                        </tr>
                                        <tr>
                                            <td><code>gioitinh</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Chấp nhận: Nam/Nữ, 1/0, Male/Female, M/F. <b>Nếu để trống hoặc không có cột:</b> mặc định là <b>Nam</b>.</td>
                                        </tr>
                                        <tr>
                                            <td><code>quoc_gia</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Quốc gia đang ở (tối đa 50 ký tự). <b>Nếu để trống hoặc không có cột:</b> mặc định là <b>Việt Nam</b>.</td>
                                        </tr>
                                        <tr>
                                            <td><code>sdt_zalo_line</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Số điện thoại / Zalo / Line (từ 5 đến 50 ký tự). Chỉ gồm chữ cái, chữ số, khoảng trắng và <code>+ - .</code>. Không trùng lặp.</td>
                                        </tr>
                                        <tr>
                                            <td><code>ngaysinh</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Ngày sinh theo định dạng <code>yyyy-mm-dd</code> hoặc <code>dd/mm/yyyy</code> (hoặc định dạng ngày Excel), phải là ngày trong quá khứ.</td>
                                        </tr>
                                        <tr>
                                            <td><code>link_facebook</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Liên kết Facebook cá nhân (ví dụ: <code>https://facebook.com/username</code>), tối đa 500 ký tự.</td>
                                        </tr>
                                        <tr>
                                            <td><code>link_qr_ket_ban</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Liên kết ảnh mã QR kết bạn Zalo/Line (bắt đầu bằng <code>http://</code> hoặc <code>https://</code>), tối đa 500 ký tự.</td>
                                        </tr>
                                        <tr>
                                            <td><code>trinh_do_dau_vao</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Trình độ ban đầu của học viên (tối đa 100 ký tự, không chứa ký tự đặc biệt).</td>
                                        </tr>
                                        <tr>
                                            <td><code>thong_tin_ban_giao</code></td>
                                            <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                            <td>Ghi chú hoặc thông tin bàn giao học viên, tối đa 2000 ký tự.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div style="margin-top: 8px; font-size: 11.5px; color: #475569; line-height: 1.5; padding: 10px 14px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <i class="fa fa-info-circle" style="color: var(--primary-color, #1E3A8A); margin-right: 4px;"></i>
                                <b>Lưu ý quan trọng:</b> Tên hiển thị (<code>ten_hien_thi</code>) sẽ được hệ thống tự động sinh theo công thức <code>[Mã học viên] [Họ tên]</code>. Khi xem trước bảng học viên, bạn có thể bấm <b>"Bỏ các dòng lỗi"</b> để tự động loại bỏ nhanh các dòng đỏ không hợp lệ trước khi bấm Tải lên.
                            </div>
                        </div>

                        <div id="import-student-error" class="hv-import-error" style="margin-top:12px;margin-bottom:0"></div>

                        <div id="import-progress-wrap" style="display:none;margin-top:14px;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
                                <span id="import-progress-status" style="font-size:13px;font-weight:700;color:#1e293b;">
                                    <i class="fa fa-spinner fa-spin" style="color:var(--primary-color,#1E3A8A);margin-right:6px"></i> Đang tải lên và xử lý dữ liệu học viên...
                                </span>
                                <span id="import-progress-percent" style="font-size:13px;font-weight:800;color:var(--primary-color,#1E3A8A);">0%</span>
                            </div>
                            <div style="height:10px;background:#e2e8f0;border-radius:999px;overflow:hidden;position:relative">
                                <div id="import-progress-bar" style="width:0%;height:100%;background:linear-gradient(90deg, #1E3A8A, #dc2626);border-radius:999px;transition:width 0.25s ease;"></div>
                            </div>
                            <div id="import-progress-subtext" style="font-size:11.5px;color:#64748b;margin-top:6px">
                                Đang kiểm tra tính hợp lệ, khởi tạo tài khoản và xếp học viên vào lớp học phần...
                            </div>
                        </div>

                        <div id="import-success-alert" class="alert alert-success" style="display:none;margin-top:14px;border-radius:10px;background:#ecfdf5;border-color:#a7f3d0;color:#065f46;font-size:13px;font-weight:600;padding:12px 16px;">
                            <i class="fa fa-check-circle" style="font-size:16px;vertical-align:middle;margin-right:6px;"></i>
                            <span id="import-success-message">Import học viên thành công! Đang tải lại trang...</span>
                        </div>
                    </div>

                    <div id="import-student-preview" class="hv-import-preview" style="display: none;">
                        <div class="hv-import-preview-head" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                            <div>
                                <strong><i class="fa fa-table" style="color:var(--primary-color,#8b1e1e)"></i> Danh sách học viên từ file (<span id="import-student-count">0</span> học viên)</strong>
                                <span style="display:block;margin-top:2px">Kiểm tra thông tin trước khi import. Dòng thiếu thông tin phụ vẫn hợp lệ (bổ sung sau).</span>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center">
                                <button type="button" id="removeInvalidRowsBtn" class="hv-filter-invalid-btn" style="display:none;" title="Xóa tất cả các dòng đang bị lỗi khỏi danh sách">
                                    <i class="fa fa-trash-o"></i> Bỏ các dòng lỗi
                                </button>
                            </div>
                        </div>
                        <div class="center-data-table-scroll-hint scroll-hint-mobile" id="importPreviewScrollHint">
                            <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
                        </div>
                        <div class="hv-modal-table-container">
                            <table class="table table-bordered table-hover hv-import-table">
                                <thead>
                                    <tr>
                                        <th style="width: 36px; text-align: center;">#</th>
                                        <th style="min-width: 90px;">Mã HV</th>
                                        <th>Họ đệm</th>
                                        <th>Tên</th>
                                        <th>Email</th>
                                        <th>Điện thoại / Zalo</th>
                                        <th>Ngày sinh</th>
                                        <th style="text-align: center;">Giới tính</th>
                                        <th style="width: 140px; text-align: center;">Trạng thái</th>
                                        <th style="width: 48px; text-align: center;">Bỏ</th>
                                    </tr>
                                </thead>
                                <tbody id="import-student-tbody"></tbody>
                            </table>
                        </div>
                        <div class="hv-import-legend">
                            <span><span style="display: inline-block; width: 10px; height: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 2px; margin-right: 5px; vertical-align: middle;"></span>Hợp lệ</span>
                            <span><span style="display: inline-block; width: 10px; height: 10px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 2px; margin-right: 5px; vertical-align: middle;"></span>Lỗi / Thiếu trường bắt buộc</span>
                        </div>
                    </div>

                    <div id="import-student-empty" class="hv-import-empty" style="display: none;">
                        <i class="fa fa-inbox" style="font-size: 24px; margin-bottom: 6px; display: block;"></i>
                        Không tìm thấy dòng dữ liệu học viên hợp lệ trong file
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9;padding:16px 24px;display:flex;align-items:center;justify-content:space-between;background:#f8fafc;border-radius:0 0 18px 18px">
                    <div id="import-student-valid-count" style="font-size:12.5px;font-weight:700;color:#16a34a;display:none;"></div>
                    <div class="hv-import-footer-actions" style="display:flex;gap:10px;margin-left:auto">
                        <button type="button" onclick="closeImportModal()" class="center-modal-action center-modal-action--secondary">Hủy</button>
                        <button type="button" id="importStudentConfirmBtn" class="center-modal-action center-modal-action--primary" style="display:none;">
                            <i class="fa fa-cloud-upload"></i> Tải lên
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="hv-modal-overlay" id="studentClassHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="studentClassHistoryTitle">
        <div class="modal-content">
            <div class="hv-dialog-header">
                <h3 class="hv-dialog-title" id="studentClassHistoryTitle"><i class="fa fa-graduation-cap"></i> Các lớp học đã tham gia</h3>
                <button type="button" class="hv-dialog-close" onclick="closeStudentClassHistory()" aria-label="Đóng">×</button>
            </div>
            <div id="studentClassHistoryContent" class="hv-history-loading"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu...</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
const hvStudentDestroyUrl = @json(route('ad.center.student.destroy', ['masv' => '__MASV__']));
const hvStudentToggleUrl = @json(route('ad.center.student.toggleStatus', ['masv' => '__MASV__']));
const hvImportCheckDuplicatesUrl = @json(route('ad.center.student.import.check_duplicates'));
let importedStudentData = [];

function escapeStudentHistoryHtml(value) {
    const element = document.createElement('div');
    element.textContent = value || '';

    return element.innerHTML;
}

async function openStudentClassHistory(url) {
    const modal = document.getElementById('studentClassHistoryModal');
    const content = document.getElementById('studentClassHistoryContent');
    if (!modal || !content) return;

    modal.classList.add('is-visible');
    modal.setAttribute('aria-hidden', 'false');
    content.className = 'hv-history-loading';
    content.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu...';

    try {
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error('Không thể tải danh sách lớp học.');

        const data = await response.json();
        if (!data.student) throw new Error('Không tìm thấy thông tin học viên.');

        const classes = data.classes || [];
        const summary = `<div class="hv-history-summary"><div class="hv-history-name">${escapeStudentHistoryHtml(data.student.name)}</div><div class="hv-history-meta">${escapeStudentHistoryHtml(data.student.masv)}${data.student.email ? ` · ${escapeStudentHistoryHtml(data.student.email)}` : ''} · ${classes.length} lớp đã tham gia</div></div>`;
        const rows = classes.length
            ? `<div class="hv-history-list">${classes.map(item => {
                const progress = Math.min(100, Math.max(0, Number(item.progress_percent) || 0));
                const total = Number(item.progress_total) || 0;
                const progressLabel = total > 0
                    ? `${Number(item.progress_done) || 0}/${total} bài học`
                    : 'Chưa có bài học';

                return `<button type="button" class="hv-history-row" onclick="this.classList.toggle('is-expanded')"><div class="hv-history-row__top"><div class="hv-history-row__main"><div class="hv-history-row__name">${escapeStudentHistoryHtml(item.name)}</div><span class="hv-history-row__code">${escapeStudentHistoryHtml(item.code)}</span></div><span class="hv-history-row__badge${item.is_active ? ' is-active' : ''}">${escapeStudentHistoryHtml(item.status)}</span></div><div class="hv-history-row__progress"><span>${progressLabel}</span><div class="hv-history-row__progress-track" aria-hidden="true"><div class="hv-history-row__progress-bar" style="width:${progress}%"></div></div><strong>${progress}%</strong></div><div class="hv-history-row__joined"><i class="fa fa-clock-o" aria-hidden="true"></i><span>Tham gia lúc ${escapeStudentHistoryHtml(item.opened_at)}</span></div><div class="hv-history-row__details"><div class="hv-history-row__item">Khóa học<strong>${escapeStudentHistoryHtml(item.course_name)}</strong></div><div class="hv-history-row__item">Chương trình<strong>${escapeStudentHistoryHtml(item.program_name || 'Chưa cập nhật')}</strong></div><div class="hv-history-row__item">Thời gian lớp<strong>${escapeStudentHistoryHtml(item.schedule)}</strong></div></div></button>`;
            }).join('')}</div>`
            : '<div class="hv-history-empty"><i class="fa fa-folder-open-o"></i><br>Học viên chưa tham gia lớp học nào.</div>';

        content.className = '';
        content.innerHTML = summary + rows;
    } catch (error) {
        content.className = 'hv-history-empty';
        content.textContent = error.message || 'Không thể tải danh sách lớp học.';
    }
}

function closeStudentClassHistory() {
    const modal = document.getElementById('studentClassHistoryModal');
    if (!modal) return;

    modal.classList.remove('is-visible');
    modal.setAttribute('aria-hidden', 'true');
}

function hvMarkExistingImportRows(rows) {
    const payload = { masvs: [], emails: [], phones: [] };
    rows.forEach(row => {
        if (row.dbCheck.masv) payload.masvs.push(row.dbCheck.masv);
        if (row.dbCheck.email) payload.emails.push(row.dbCheck.email);
        if (row.dbCheck.phone) payload.phones.push(row.dbCheck.phone);
    });

    if (!payload.masvs.length && !payload.emails.length && !payload.phones.length) {
        return Promise.resolve();
    }

    return fetch(hvImportCheckDuplicatesUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token()),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.ok ? res.json() : Promise.reject(res))
    .then(data => {
        const existingMasvs = new Set((data.masvs || []).map(v => String(v).toLowerCase()));
        const existingEmails = new Set((data.emails || []).map(v => String(v).toLowerCase()));
        const existingPhones = new Set((data.phones || []).map(String));

        rows.forEach(row => {
            if (row.dbCheck.masv && existingMasvs.has(row.dbCheck.masv)) {
                row.errors.push('Mã học viên đã tồn tại trên hệ thống');
            }
            if (row.dbCheck.email && existingEmails.has(row.dbCheck.email)) {
                row.errors.push('Email đã tồn tại trên hệ thống');
            }
            if (row.dbCheck.phone && existingPhones.has(row.dbCheck.phone)) {
                row.errors.push('SĐT/Zalo/Line đã tồn tại trên hệ thống');
            }
            row.valid = row.errors.length === 0;
        });
    });
}

function hvBuildActionUrl(template, masv) {
    return template.replace('__MASV__', encodeURIComponent(masv));
}

function updateTableScrollHints() {
    const pairs = [
        {
            hint: document.getElementById('importPreviewScrollHint'),
            wrap: document.querySelector('.hv-modal-table-container')
        },
        {
            hint: document.getElementById('importGuideScrollHint'),
            wrap: document.querySelector('.hv-guide-table-wrap')
        }
    ];

    pairs.forEach(({ hint, wrap }) => {
        if (!hint || !wrap) return;
        const hasOverflow = wrap.scrollWidth > wrap.clientWidth + 2;
        if (window.innerWidth <= 1024 || hasOverflow) {
            hint.style.display = 'flex';
        } else {
            hint.style.display = 'none';
        }
    });
}

function openImportModal() {
    const modal = document.getElementById('importModal');
    if (modal) {
        modal.classList.add('is-visible');
        setTimeout(updateTableScrollHints, 50);
        setTimeout(updateTableScrollHints, 200);
    }
}

function closeImportModal() {
    const modal = document.getElementById('importModal');
    if (modal) {
        modal.classList.remove('is-visible');
    }

    const dialog = document.getElementById('importModalDialog');
    if (dialog) dialog.classList.remove('hv-modal-dialog--wide');

    const previewDiv = document.getElementById('import-student-preview');
    if (previewDiv) previewDiv.style.display = 'none';

    const emptyDiv = document.getElementById('import-student-empty');
    if (emptyDiv) emptyDiv.style.display = 'none';

    const errDiv = document.getElementById('import-student-error');
    if (errDiv) {
        errDiv.style.display = 'none';
        errDiv.textContent = '';
    }

    const validCountDiv = document.getElementById('import-student-valid-count');
    if (validCountDiv) {
        validCountDiv.style.display = 'none';
        validCountDiv.textContent = '';
    }

    const confirmBtn = document.getElementById('importStudentConfirmBtn');
    if (confirmBtn) confirmBtn.style.display = 'none';

    const fileInput = document.getElementById('importStudentFile');
    if (fileInput) fileInput.value = '';

    const dropzone = document.getElementById('importStudentDropzone');
    if (dropzone) {
        dropzone.classList.remove('is-dragover');
    }

    const fileBox = document.querySelector('#importModal [data-center-form-file]');
    if (fileBox && window.CenterFormFile?.setFileLabel) {
        window.CenterFormFile.setFileLabel(fileBox, fileBox.dataset.emptyLabel || 'Chưa chọn tệp', false);
    }

    const fileNameDisplay = document.getElementById('importStudentFileName');
    if (fileNameDisplay) {
        fileNameDisplay.textContent = 'Hỗ trợ định dạng file .xlsx, .xls, .csv';
    }

    const tbody = document.getElementById('import-student-tbody');
    if (tbody) tbody.innerHTML = '';

    const progressWrap = document.getElementById('import-progress-wrap');
    if (progressWrap) progressWrap.style.display = 'none';

    const progressBar = document.getElementById('import-progress-bar');
    if (progressBar) {
        progressBar.style.width = '0%';
        progressBar.style.background = 'linear-gradient(90deg, #1E3A8A, #dc2626)';
    }

    const successAlert = document.getElementById('import-success-alert');
    if (successAlert) successAlert.style.display = 'none';

    const cancelButtons = document.querySelectorAll('#importModal .center-modal-action--secondary, #importModal .hv-dialog-close');
    cancelButtons.forEach(btn => btn.disabled = false);

    importedStudentData = [];
}

document.addEventListener('DOMContentLoaded', () => {
    const deleteOverlay = document.getElementById('bhtt-delete-overlay');
    const importOverlay = document.getElementById('importModal');
    const studentClassHistoryOverlay = document.getElementById('studentClassHistoryModal');
    const deleteConfirmButton = document.getElementById('bhtt-delete-btn');
    const deleteForm = document.getElementById('bhtt-delete-form');
    const quickSearchForm = document.getElementById('studentQuickSearchForm');
    const quickSearchInput = document.getElementById('studentQuickSearchInput');
    const quickSort = document.getElementById('studentQuickSort');
    const filterBarSearchInput = document.querySelector('.center-filter-bar input[name="search"]');

    let quickSearchTimer;
    let quickSearchAbortController = null;

    function bindStudentRowEvents(scope = document) {
        scope.querySelectorAll('.hv-student-row[data-edit-url]').forEach(row => {
            if (row.dataset.boundEditContextMenu === '1') {
                return;
            }
            row.dataset.boundEditContextMenu = '1';

            row.addEventListener('contextmenu', event => {
                if (event.button !== 2 || !event.target.closest('.hv-student-edit-target') || window.getSelection()?.toString().trim()) {
                    return;
                }

                event.preventDefault();
                window.location.assign(row.dataset.editUrl);
            });
        });
    }

    function fetchStudentListAjax(targetUrl) {
        const listContainer = document.getElementById('studentListContainer');
        if (!listContainer) {
            window.location.href = targetUrl;
            return;
        }

        if (quickSearchAbortController) {
            quickSearchAbortController.abort();
        }
        quickSearchAbortController = new AbortController();

        listContainer.style.opacity = '0.55';
        listContainer.style.pointerEvents = 'none';
        listContainer.style.transition = 'opacity 0.15s ease';

        fetch(targetUrl, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            signal: quickSearchAbortController.signal
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error');
            return res.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newContainer = doc.getElementById('studentListContainer');

            if (newContainer) {
                listContainer.innerHTML = newContainer.innerHTML;
                bindStudentRowEvents(listContainer);
            }

            const newStatCards = doc.querySelector('.hv-student-stat-cards');
            const currentStatCards = document.querySelector('.hv-student-stat-cards');
            if (newStatCards && currentStatCards) {
                currentStatCards.innerHTML = newStatCards.innerHTML;
            }

            window.history.replaceState({}, '', targetUrl);
        })
        .catch(err => {
            if (err.name === 'AbortError') {
                return;
            }
            console.error('Lỗi tải danh sách học viên:', err);
        })
        .finally(() => {
            listContainer.style.opacity = '1';
            listContainer.style.pointerEvents = '';
        });
    }

    function triggerQuickSearchUpdate() {
        if (!quickSearchForm) return;
        const formData = new FormData(quickSearchForm);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            const trimmed = String(value).trim();
            if (trimmed !== '') {
                params.append(key, trimmed);
            }
        }

        if (filterBarSearchInput && quickSearchInput) {
            filterBarSearchInput.value = quickSearchInput.value;
        }

        const baseUrl = quickSearchForm.getAttribute('action') || window.location.pathname;
        const queryString = params.toString();
        const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;

        fetchStudentListAjax(targetUrl);
    }

    if (quickSearchForm) {
        quickSearchForm.addEventListener('submit', event => {
            event.preventDefault();
            window.clearTimeout(quickSearchTimer);
            triggerQuickSearchUpdate();
        });
    }

    if (quickSearchForm && quickSearchInput) {
        quickSearchInput.addEventListener('input', () => {
            window.clearTimeout(quickSearchTimer);
            quickSearchTimer = window.setTimeout(() => {
                triggerQuickSearchUpdate();
            }, 300);
        });
    }

    if (quickSearchForm && quickSort) {
        quickSort.addEventListener('change', () => {
            window.clearTimeout(quickSearchTimer);
            triggerQuickSearchUpdate();
        });
    }

    bindStudentRowEvents(document);

    if (deleteConfirmButton && deleteForm) {
        deleteConfirmButton.addEventListener('click', () => deleteForm.submit());
    }

    if (deleteOverlay) {
        deleteOverlay.addEventListener('click', (e) => {
            if (e.target === deleteOverlay) {
                deleteOverlay.classList.remove('is-visible');
                deleteOverlay.style.display = 'none';
                deleteOverlay.setAttribute('aria-hidden', 'true');
            }
        });
    }

    if (importOverlay) {
        importOverlay.addEventListener('click', (e) => {
            if (e.target === importOverlay) {
                closeImportModal();
            }
        });
    }

    if (studentClassHistoryOverlay) {
        studentClassHistoryOverlay.addEventListener('click', (event) => {
            if (event.target === studentClassHistoryOverlay) {
                closeStudentClassHistory();
            }
        });
    }

    const fileInput = document.getElementById('importStudentFile');
    const dropzone = document.getElementById('importStudentDropzone');

    if (fileInput && dropzone) {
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
            fileInput.files = transfer.files;
            fileInput.dispatchEvent(new Event('change', { bubbles: true }));
        });

        dropzone.addEventListener('keydown', event => {
            if (!['Enter', ' '].includes(event.key)) {
                return;
            }

            event.preventDefault();
            fileInput.click();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) {
                return;
            }

            const fileNameDisplay = document.getElementById('importStudentFileName');
            if (fileNameDisplay) {
                fileNameDisplay.textContent = file.name;
            }

            const errDiv = document.getElementById('import-student-error');
            const previewDiv = document.getElementById('import-student-preview');
            const emptyDiv = document.getElementById('import-student-empty');
            const confirmBtn = document.getElementById('importStudentConfirmBtn');
            const validCountDiv = document.getElementById('import-student-valid-count');
            const dialog = document.getElementById('importModalDialog');

            if (errDiv) { errDiv.style.display = 'none'; errDiv.textContent = ''; }
            if (previewDiv) previewDiv.style.display = 'none';
            if (emptyDiv) emptyDiv.style.display = 'none';
            if (confirmBtn) confirmBtn.style.display = 'none';
            if (validCountDiv) { validCountDiv.style.display = 'none'; validCountDiv.textContent = ''; }
            if (dialog) dialog.classList.remove('hv-modal-dialog--wide');
            importedStudentData = [];

            const validExts = ['xlsx', 'xls', 'csv'];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!validExts.includes(ext)) {
                if (errDiv) {
                    errDiv.textContent = 'Chỉ chấp nhận file định dạng .xlsx, .xls hoặc .csv!';
                    errDiv.style.display = 'block';
                }
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                if (errDiv) {
                    errDiv.textContent = 'Dung lượng file không được vượt quá 5 MB.';
                    errDiv.style.display = 'block';
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = function(ev) {
                try {
                    const workbook = 'csv' === ext
                        ? XLSX.read(new TextDecoder('utf-8').decode(ev.target.result), { type: 'string' })
                        : XLSX.read(ev.target.result, { type: 'array' });

                    let headerIdx = -1;
                    const colMap = {};
                    let rows = [];
                    let rawSheetRows = [];

                    for (let s = 0; s < workbook.SheetNames.length; s++) {
                        const sheet = workbook.Sheets[workbook.SheetNames[s]];
                        const tempRows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '', raw: false });
                        const rawRows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '', raw: true });

                        for (let i = 0; i < Math.min(tempRows.length, 25); i++) {
                            const rowLower = (tempRows[i] || []).map(c => String(c).toLowerCase().replace(/[*]/g, '').replace(/\s+/g, ' ').trim());

                            const masvCol = rowLower.findIndex(c =>
                                c === 'masv' || c === 'ma_sv' || c === 'mã sinh viên' || c === 'ma sinh vien' ||
                                c === 'mã học viên' || c === 'ma hoc vien' || c === 'mahocvien' || c === 'mã hv' ||
                                c === 'ma hv' || c === 'code' || c === 'student_code'
                            );
                            const hoTenCol = rowLower.findIndex(c =>
                                c === 'họ và tên' || c === 'ho va ten' || c === 'họ tên' || c === 'ho ten' ||
                                c === 'ho_ten' || c === 'hoten' || c === 'full name' || c === 'fullname'
                            );
                            const hodemCol = rowLower.findIndex(c =>
                                c.includes('họ đệm') || c.includes('ho dem') || c === 'họ' || c === 'ho' ||
                                c.includes('họ và tên đệm') || c.includes('họ và đệm') || c.includes('ho va dem') || c.startsWith('họ ') || c === 'hodem'
                            );
                            const tenCol = rowLower.findIndex(c =>
                                c === 'tên' || c === 'ten' || c === 'tên học viên' || c === 'ten hoc vien' ||
                                c.startsWith('tên ') || c.startsWith('ten ') || c === 'name'
                            );
                            const emailCol = rowLower.findIndex(c => c.includes('email') || c.includes('thư điện tử'));

                            if ((tenCol >= 0 || hoTenCol >= 0 || masvCol >= 0) && (hodemCol >= 0 || emailCol >= 0 || masvCol >= 0)) {
                                headerIdx = i;
                                rows = tempRows;
                                rawSheetRows = rawRows;
                                colMap.masv = masvCol;
                                colMap.ho_ten = hoTenCol;
                                colMap.hodem = hodemCol;
                                colMap.ten = tenCol;
                                colMap.email = emailCol;
                                colMap.phone = rowLower.findIndex(c =>
                                    c.includes('sđt') || c.includes('sdt') || c.includes('điện thoại') ||
                                    c.includes('dien thoai') || c.includes('phone') || c.includes('zalo') || c.includes('line')
                                );
                                colMap.gioitinh = rowLower.findIndex(c =>
                                    c.includes('giới tính') || c.includes('gioi tinh') || c === 'gioitinh' || c === 'gt' || c === 'gender'
                                );
                                colMap.ngaysinh = rowLower.findIndex(c =>
                                    c.includes('ngày sinh') || c.includes('ngay sinh') || c === 'ngaysinh' || c === 'dob' || c === 'birthday'
                                );
                                colMap.password = rowLower.findIndex(c =>
                                    (c.includes('mật khẩu') || c.includes('mat khau') || c.includes('password'))
                                    && !c.includes('xác nhận') && !c.includes('xac nhan')
                                    && !c.includes('nhập lại') && !c.includes('nhap lai')
                                    && !c.includes('confirmation')
                                );
                                colMap.ten_hien_thi = rowLower.findIndex(c =>
                                    c.includes('tên hiển thị') || c.includes('ten hien thi') || c === 'ten_hien_thi' || c === 'display name'
                                );
                                colMap.quoc_gia = rowLower.findIndex(c =>
                                    c.includes('quốc gia') || c.includes('quoc gia') || c === 'quoc_gia' || c === 'country'
                                );
                                colMap.link_facebook = rowLower.findIndex(c => c.includes('facebook') || c === 'link_facebook');
                                colMap.link_qr_ket_ban = rowLower.findIndex(c =>
                                    c.includes('link qr') || c.includes('qr kết bạn') || c.includes('qr ket ban') || c === 'link_qr_ket_ban'
                                );
                                colMap.trinh_do_dau_vao = rowLower.findIndex(c =>
                                    c.includes('trình độ đầu vào') || c.includes('trinh do dau vao') || c === 'trinh_do_dau_vao'
                                );
                                colMap.thong_tin_ban_giao = rowLower.findIndex(c =>
                                    c.includes('thông tin bàn giao') || c.includes('thong tin ban giao') ||
                                    c.includes('ghi chú') || c.includes('ghi chu') || c === 'thong_tin_ban_giao'
                                );
                                break;
                            }
                        }

                        if (headerIdx >= 0) break;
                    }

                    if (headerIdx < 0) {
                        if (errDiv) {
                            errDiv.innerHTML = 'Không nhận diện được dòng tiêu đề. File mẫu cần có các cột như <b>Mã học viên</b>, <b>Họ đệm</b>, <b>Tên</b> (hoặc <b>Họ và tên</b>), <b>Email</b>.';
                            errDiv.style.display = 'block';
                        }
                        return;
                    }

                    importedStudentData = [];
                    const seenMasvs = new Set();
                    const seenEmails = new Set();
                    const seenPhones = new Set();

                    for (let i = headerIdx + 1; i < rows.length; i++) {
                        const r = rows[i];
                        const rRaw = rawSheetRows[i] ?? [];

                        const isAllEmpty = !r || r.every(c => String(c).trim() === '');
                        if (isAllEmpty) continue;

                        const masv = colMap.masv >= 0 ? String(r[colMap.masv] ?? '').replace(/\s+/g, '').trim() : '';
                        let hoTen = colMap.ho_ten >= 0 ? String(r[colMap.ho_ten] ?? '').replace(/\s+/g, ' ').trim() : '';
                        let hodem = colMap.hodem >= 0 ? String(r[colMap.hodem] ?? '').replace(/\s+/g, ' ').trim() : '';
                        let ten = colMap.ten >= 0 ? String(r[colMap.ten] ?? '').replace(/\s+/g, ' ').trim() : '';
                        const email = colMap.email >= 0 ? String(r[colMap.email] ?? '').trim() : '';
                        const phone = colMap.phone >= 0 ? String(r[colMap.phone] ?? '').trim() : '';
                        const gioitinhRaw = colMap.gioitinh >= 0 ? String(r[colMap.gioitinh] ?? '').trim() : '';
                        const password = colMap.password >= 0 ? String(r[colMap.password] ?? '').trim() : '';
                        const tenHienThi = colMap.ten_hien_thi >= 0 ? String(r[colMap.ten_hien_thi] ?? '').trim() : '';
                        const quocGia = colMap.quoc_gia >= 0 ? String(r[colMap.quoc_gia] ?? '').trim() : '';
                        const linkFacebook = colMap.link_facebook >= 0 ? String(r[colMap.link_facebook] ?? '').trim() : '';
                        const linkQrKetBan = colMap.link_qr_ket_ban >= 0 ? String(r[colMap.link_qr_ket_ban] ?? '').trim() : '';
                        const trinhDoDauVao = colMap.trinh_do_dau_vao >= 0 ? String(r[colMap.trinh_do_dau_vao] ?? '').trim() : '';
                        const thongTinBanGiao = colMap.thong_tin_ban_giao >= 0 ? String(r[colMap.thong_tin_ban_giao] ?? '').trim() : '';

                        if (hoTen && !ten) {
                            const cleanName = hoTen.replace(/\s+/g, ' ').trim();
                            const parts = cleanName.split(' ');
                            if (parts.length === 1) {
                                hodem = '';
                                ten = parts[0];
                            } else if (parts.length > 1) {
                                ten = parts.pop();
                                hodem = parts.join(' ');
                            }
                        } else if (ten && !hoTen) {
                            hoTen = [hodem, ten].filter(Boolean).join(' ');
                        }

                        let ngaysinh = colMap.ngaysinh >= 0 ? String(r[colMap.ngaysinh] ?? '').trim() : '';
                        const ngaysinhRawVal = colMap.ngaysinh >= 0 ? rRaw[colMap.ngaysinh] : '';
                        let birthdayInvalid = false;

                        if (ngaysinhRawVal && typeof ngaysinhRawVal === 'number' && ngaysinhRawVal > 10000 && ngaysinhRawVal < 60000) {
                            const excelEpoch = new Date(Math.round((ngaysinhRawVal - 25569) * 86400 * 1000));
                            ngaysinh = excelEpoch.getFullYear() + '-' +
                                       String(excelEpoch.getMonth() + 1).padStart(2, '0') + '-' +
                                       String(excelEpoch.getDate()).padStart(2, '0');
                        } else if (ngaysinh && !isNaN(ngaysinh) && Number(ngaysinh) > 10000 && Number(ngaysinh) < 60000) {
                            const excelEpoch = new Date(Math.round((Number(ngaysinh) - 25569) * 86400 * 1000));
                            ngaysinh = excelEpoch.getFullYear() + '-' +
                                       String(excelEpoch.getMonth() + 1).padStart(2, '0') + '-' +
                                       String(excelEpoch.getDate()).padStart(2, '0');
                        }

                        if (ngaysinh) {
                            let parsedValid = false;
                            if (ngaysinh.includes('/')) {
                                const parts = ngaysinh.split('/');
                                if (parts.length === 3) {
                                    const d = parseInt(parts[0], 10);
                                    const m = parseInt(parts[1], 10);
                                    const y = parseInt(parts[2], 10);
                                    if (!isNaN(d) && !isNaN(m) && !isNaN(y) && y >= 1900 && y <= 2100 && m >= 1 && m <= 12 && d >= 1 && d <= 31) {
                                        const testDate = new Date(y, m - 1, d);
                                        if (testDate.getFullYear() === y && testDate.getMonth() === (m - 1) && testDate.getDate() === d) {
                                            ngaysinh = y + '-' + String(m).padStart(2, '0') + '-' + String(d).padStart(2, '0');
                                            parsedValid = true;
                                        }
                                    }
                                }
                            } else if (ngaysinh.includes('-')) {
                                const parts = ngaysinh.split('-');
                                if (parts.length === 3) {
                                    const y = parseInt(parts[0], 10);
                                    const m = parseInt(parts[1], 10);
                                    const d = parseInt(parts[2], 10);
                                    if (!isNaN(d) && !isNaN(m) && !isNaN(y) && y >= 1900 && y <= 2100 && m >= 1 && m <= 12 && d >= 1 && d <= 31) {
                                        const testDate = new Date(y, m - 1, d);
                                        if (testDate.getFullYear() === y && testDate.getMonth() === (m - 1) && testDate.getDate() === d) {
                                            ngaysinh = y + '-' + String(m).padStart(2, '0') + '-' + String(d).padStart(2, '0');
                                            parsedValid = true;
                                        }
                                    }
                                }
                            }

                            if (!parsedValid) {
                                birthdayInvalid = true;
                            }
                        }

                        const normGt = gioitinhRaw.toLowerCase();
                        let gioitinhVal = 1;
                        let gioitinhLabel = 'Nam';
                        let genderInvalid = false;
                        if (['1', 'nam', 'male', 'm'].includes(normGt)) {
                            gioitinhVal = 1;
                            gioitinhLabel = 'Nam';
                        } else if (['0', 'nữ', 'nu', 'female', 'f'].includes(normGt)) {
                            gioitinhVal = 0;
                            gioitinhLabel = 'Nữ';
                        } else if (normGt === '') {
                            gioitinhVal = 1;
                            gioitinhLabel = 'Nam';
                        } else {
                            gioitinhVal = null;
                            gioitinhLabel = gioitinhRaw;
                            genderInvalid = true;
                        }

                        const missingFields = [];
                        const dbCheck = { masv: '', email: '', phone: '' };

                        const masvRegex = /^[a-zA-Z0-9.@#_-]+$/;
                        if (!masv) {
                            missingFields.push('Thiếu Mã học viên (bắt buộc)');
                        } else if (masv.length > 50) {
                            missingFields.push('Mã học viên không được vượt quá 50 ký tự');
                        } else if (!masvRegex.test(masv)) {
                            missingFields.push('Mã học viên chỉ được chứa chữ cái, chữ số và các ký tự: . @ # _ -');
                        } else {
                            const masvLower = masv.toLowerCase();
                            if (seenMasvs.has(masvLower)) {
                                missingFields.push('Mã học viên trùng trong file');
                            } else {
                                dbCheck.masv = masvLower;
                            }
                            seenMasvs.add(masvLower);
                        }

                        if (!ten && !hoTen) {
                            missingFields.push('Thiếu Tên hoặc Họ tên học viên (bắt buộc)');
                        } else {
                            if (ten.length > 255) {
                                missingFields.push('Tên không được vượt quá 255 ký tự');
                            }
                            if (hodem.length > 255) {
                                missingFields.push('Họ đệm không được vượt quá 255 ký tự');
                            }
                        }

                        if (!email) {
                            missingFields.push('Thiếu Email (bắt buộc)');
                        } else {
                            const emailLower = email.toLowerCase();
                            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                            if (!emailRegex.test(emailLower)) {
                                missingFields.push('Email không đúng định dạng, ví dụ: hocvien@edura.edu.vn');
                            } else if (emailLower.length > 255) {
                                missingFields.push('Email không được vượt quá 255 ký tự');
                            } else if (seenEmails.has(emailLower)) {
                                missingFields.push('Email trùng trong file');
                            } else {
                                dbCheck.email = emailLower;
                            }
                            seenEmails.add(emailLower);
                        }

                        if (phone) {
                            const phoneRegex = /^[a-zA-Z0-9+\-.\s]+$/;
                            if (phone.length < 5 || phone.length > 50) {
                                missingFields.push('SĐT/Zalo/Line phải từ 5 đến 50 ký tự');
                            } else if (!phoneRegex.test(phone)) {
                                missingFields.push('SĐT/Zalo/Line chỉ được chứa chữ cái, chữ số, khoảng trắng và các ký tự + - .');
                            } else if (seenPhones.has(phone)) {
                                missingFields.push('SĐT trùng trong file');
                            } else {
                                dbCheck.phone = phone;
                            }
                            seenPhones.add(phone);
                        }

                        if (birthdayInvalid) {
                            missingFields.push('Ngày sinh không hợp lệ; dùng định dạng yyyy-mm-dd hoặc dd/mm/yyyy');
                        } else if (ngaysinh) {
                            const bDate = new Date(ngaysinh + 'T00:00:00');
                            if (isNaN(bDate.getTime())) {
                                missingFields.push('Ngày sinh không hợp lệ; dùng định dạng yyyy-mm-dd hoặc dd/mm/yyyy');
                            } else if (bDate >= new Date()) {
                                missingFields.push('Ngày sinh phải là một ngày trong quá khứ');
                            }
                        }

                        if (genderInvalid) {
                            missingFields.push('Giới tính chỉ chấp nhận Nam/Nữ, 1/0, Male/Female hoặc M/F');
                        }

                        if (password && password.length < 6) {
                            missingFields.push('Mật khẩu phải có ít nhất 6 ký tự');
                        }

                        if (!password) {
                            missingFields.push('Thiếu Mật khẩu (bắt buộc)');
                        }

                        const finalQuocGia = quocGia || 'Việt Nam';
                        if (quocGia && quocGia.length > 50) {
                            missingFields.push('Quốc gia không được vượt quá 50 ký tự');
                        }

                        const urlRegex = /^https?:\/\/[^\s]+$/i;
                        const facebookRegex = /^https?:\/\/(www\.)?(facebook\.com|fb\.com)\/.+$/i;

                        if (linkFacebook && (linkFacebook.length > 500 || !urlRegex.test(linkFacebook) || !facebookRegex.test(linkFacebook))) {
                            missingFields.push('Link Facebook không đúng định dạng hoặc vượt quá 500 ký tự');
                        }

                        if (linkQrKetBan && (linkQrKetBan.length > 500 || !urlRegex.test(linkQrKetBan))) {
                            missingFields.push('Link QR kết bạn không đúng định dạng URL hoặc vượt quá 500 ký tự');
                        }

                        if (trinhDoDauVao.length > 100 || (trinhDoDauVao && !/^[\p{L}0-9\s\-_.+\/]+$/u.test(trinhDoDauVao))) {
                            missingFields.push('Trình độ đầu vào không hợp lệ hoặc vượt quá 100 ký tự');
                        }

                        if (thongTinBanGiao && thongTinBanGiao.length > 2000) {
                            missingFields.push('Thông tin bàn giao không được vượt quá 2000 ký tự');
                        }

                        const valid = missingFields.length === 0;

                        const fullCombinedName = [hodem, ten].filter(Boolean).join(' ');
                        const autoDisplayName = [masv, fullCombinedName].filter(Boolean).join(' ');

                        const studentItem = {
                            rowNumber: i + 1,
                            row_number: i + 1,
                            masv,
                            ho_ten: fullCombinedName,
                            hodem,
                            ten,
                            ten_hien_thi: tenHienThi || autoDisplayName,
                            email,
                            sdt_zalo_line: phone,
                            ngaysinh,
                            gioitinh: gioitinhVal !== null ? gioitinhVal : 1,
                            gioitinhLabel,
                            password,
                            quoc_gia: finalQuocGia,
                            link_facebook: linkFacebook,
                            link_qr_ket_ban: linkQrKetBan,
                            trinh_do_dau_vao: trinhDoDauVao,
                            thong_tin_ban_giao: thongTinBanGiao,
                            valid,
                            errors: missingFields,
                            dbCheck
                        };
                        importedStudentData.push(studentItem);
                    }

                    hvMarkExistingImportRows(importedStudentData)
                        .catch(err => {
                            console.error('Lỗi kiểm tra trùng dữ liệu:', err);
                            if (errDiv) {
                                errDiv.textContent = 'Không kiểm tra được dữ liệu trùng trên hệ thống. Hệ thống vẫn sẽ kiểm tra lại khi import.';
                                errDiv.style.display = 'block';
                            }
                        })
                        .finally(() => {
                            if (dialog) dialog.classList.add('hv-modal-dialog--wide');
                            renderImportTable();
                        });

                } catch(err) {
                    console.error('Lỗi parse file:', err);
                    if (errDiv) {
                        errDiv.textContent = 'Lỗi phân tích file. Vui lòng đảm bảo đúng định dạng Excel/CSV chuẩn.';
                        errDiv.style.display = 'block';
                    }
                }
            };

            reader.onerror = function() {
                if (errDiv) {
                    errDiv.textContent = 'Không đọc được file đã chọn.';
                    errDiv.style.display = 'block';
                }
            };

            reader.readAsArrayBuffer(file);
        });
    }

    const removeInvalidBtn = document.getElementById('removeInvalidRowsBtn');
    if (removeInvalidBtn) {
        removeInvalidBtn.addEventListener('click', function() {
            importedStudentData = importedStudentData.filter(s => s.valid);
            renderImportTable();
        });
    }

    const confirmBtn = document.getElementById('importStudentConfirmBtn');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            const classSelect = document.getElementById('importClassFilter') || document.querySelector('[name="center_lhp_id"]');
            const classId = classSelect ? classSelect.value : '';
            const errDiv = document.getElementById('import-student-error');

            if (!classId || classId === '') {
                if (errDiv) {
                    errDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Vui lòng chọn <b>Lớp học phần</b> trước khi import học viên!';
                    errDiv.style.display = 'block';
                    errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                if (classSelect) classSelect.focus();
                return;
            }

            const validList = importedStudentData.filter(s => s.valid);
            if (validList.length === 0) {
                if (errDiv) {
                    errDiv.textContent = 'Không có học viên hợp lệ nào để import.';
                    errDiv.style.display = 'block';
                }
                return;
            }

            const progressWrap = document.getElementById('import-progress-wrap');
            const progressBar = document.getElementById('import-progress-bar');
            const progressStatus = document.getElementById('import-progress-status');
            const progressPercent = document.getElementById('import-progress-percent');
            const progressSubtext = document.getElementById('import-progress-subtext');
            const successAlert = document.getElementById('import-success-alert');
            const successMessage = document.getElementById('import-success-message');

            confirmBtn.disabled = true;
            const cancelButtons = document.querySelectorAll('#importModal .center-modal-action--secondary, #importModal .hv-dialog-close');
            cancelButtons.forEach(btn => btn.disabled = true);

            const origHtml = confirmBtn.innerHTML;
            confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang import...';
            if (errDiv) errDiv.style.display = 'none';
            if (successAlert) successAlert.style.display = 'none';

            if (progressWrap) progressWrap.style.display = 'block';
            if (progressBar) {
                progressBar.style.width = '12%';
                progressBar.style.background = 'linear-gradient(90deg, #1E3A8A, #dc2626)';
            }
            if (progressPercent) progressPercent.textContent = '12%';
            if (progressStatus) progressStatus.innerHTML = '<i class="fa fa-spinner fa-spin" style="color:var(--primary-color,#1E3A8A);margin-right:6px"></i> Đang tải lên và xử lý dữ liệu học viên...';

            let currentProgress = 12;
            const progressInterval = setInterval(() => {
                if (currentProgress < 88) {
                    currentProgress += Math.floor(Math.random() * 8) + 4;
                    if (currentProgress > 88) currentProgress = 88;
                    if (progressBar) progressBar.style.width = currentProgress + '%';
                    if (progressPercent) progressPercent.textContent = currentProgress + '%';
                }
            }, 280);

            fetch(@json(route('ad.center.student.import')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    center_lhp_id: parseInt(classId, 10),
                    students: validList
                })
            })
            .then(res => res.json())
            .then(data => {
                clearInterval(progressInterval);
                if (data.success) {
                    if (progressBar) {
                        progressBar.style.width = '100%';
                        progressBar.style.background = '#16a34a';
                    }
                    if (progressPercent) progressPercent.textContent = '100%';
                    if (progressStatus) progressStatus.innerHTML = '<i class="fa fa-check-circle" style="color:#16a34a;margin-right:6px"></i> Hoàn tất import!';
                    if (progressSubtext) progressSubtext.textContent = 'Dữ liệu đã được lưu thành công vào hệ thống.';

                    if (successAlert) {
                        const importedCount = data.imported || validList.length;
                        if (successMessage) successMessage.textContent = `Đã import thành công ${importedCount} học viên vào lớp học phần! Đang làm mới dữ liệu...`;
                        successAlert.style.display = 'block';
                    }

                    setTimeout(() => {
                        window.location.reload();
                    }, 1200);
                } else {
                    cancelButtons.forEach(btn => btn.disabled = false);
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = origHtml;
                    if (progressWrap) progressWrap.style.display = 'none';

                    if (errDiv) {
                        errDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + (data.error || 'Import thất bại. Vui lòng kiểm tra lại.');
                        errDiv.style.display = 'block';
                        errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            })
            .catch(err => {
                clearInterval(progressInterval);
                console.error('Import error:', err);
                cancelButtons.forEach(btn => btn.disabled = false);
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = origHtml;
                if (progressWrap) progressWrap.style.display = 'none';

                if (errDiv) {
                    errDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> Có lỗi xảy ra khi kết nối máy chủ. Vui lòng thử lại.';
                    errDiv.style.display = 'block';
                }
            });
        });
    }

    window.addEventListener('resize', updateTableScrollHints, { passive: true });
    window.addEventListener('orientationchange', updateTableScrollHints, { passive: true });

    if (typeof ResizeObserver !== 'undefined') {
        const tableScrollObserver = new ResizeObserver(() => {
            updateTableScrollHints();
        });
        const previewContainer = document.querySelector('.hv-modal-table-container');
        const guideContainer = document.querySelector('.hv-guide-table-wrap');
        if (previewContainer) tableScrollObserver.observe(previewContainer);
        if (guideContainer) tableScrollObserver.observe(guideContainer);
    }
});

function renderImportTable() {
    const tbody = document.getElementById('import-student-tbody');
    const previewDiv = document.getElementById('import-student-preview');
    const emptyDiv = document.getElementById('import-student-empty');
    const countSpan = document.getElementById('import-student-count');
    const validCountDiv = document.getElementById('import-student-valid-count');
    const errDiv = document.getElementById('import-student-error');
    const confirmBtn = document.getElementById('importStudentConfirmBtn');
    const removeInvalidBtn = document.getElementById('removeInvalidRowsBtn');

    if (!tbody) {
        return;
    }
    tbody.innerHTML = '';

    if (importedStudentData.length === 0) {
        if (previewDiv) {
            previewDiv.style.display = 'none';
        }
        if (emptyDiv) {
            emptyDiv.style.display = 'block';
        }
        if (confirmBtn) {
            confirmBtn.style.display = 'none';
        }
        if (validCountDiv) {
            validCountDiv.style.display = 'none';
        }
        if (removeInvalidBtn) {
            removeInvalidBtn.style.display = 'none';
        }
        if (errDiv) {
            errDiv.textContent = 'File không có dòng dữ liệu học viên để import.';
            errDiv.style.display = 'block';
        }
        return;
    }

    if (emptyDiv) emptyDiv.style.display = 'none';
    if (previewDiv) previewDiv.style.display = 'block';

    let validCount = 0;
    let invalidCount = 0;

    importedStudentData.forEach((item, idx) => {
        if (item.valid) validCount++;
        else invalidCount++;

        const tr = tbody.insertRow();
        tr.className = item.valid ? 'hv-row-valid' : 'hv-row-invalid';

        const idxCell = tr.insertCell();
        idxCell.style.textAlign = 'center';
        idxCell.textContent = idx + 1;

        const masvCell = tr.insertCell();
        if (item.masv) {
            masvCell.textContent = item.masv;
            masvCell.style.fontWeight = '700';
        } else {
            masvCell.innerHTML = '<span style="color:#dc2626;font-weight:700">Thiếu mã</span>';
        }

        const hodemCell = tr.insertCell();
        hodemCell.textContent = item.hodem || '—';

        const tenCell = tr.insertCell();
        if (item.ten) {
            tenCell.textContent = item.ten;
            tenCell.style.fontWeight = '600';
        } else {
            tenCell.innerHTML = '<span style="color:#dc2626;font-weight:700">Thiếu tên</span>';
        }

        const emailCell = tr.insertCell();
        if (item.email) {
            emailCell.textContent = item.email;
        } else {
            emailCell.innerHTML = '<span style="color:#dc2626;font-weight:700">Thiếu email</span>';
        }

        const phoneCell = tr.insertCell();
        phoneCell.textContent = item.sdt_zalo_line || '—';

        const ngaysinhCell = tr.insertCell();
        ngaysinhCell.textContent = item.ngaysinh || '—';

        const gtCell = tr.insertCell();
        gtCell.style.textAlign = 'center';
        gtCell.textContent = item.gioitinhLabel || 'Nam';

        const statusCell = tr.insertCell();
        statusCell.style.textAlign = 'center';
        if (item.valid) {
            let note = '';
            if (!item.sdt_zalo_line || !item.ngaysinh) {
                note = '<br><span style="color:#64748b;font-size:10px;font-weight:normal">(Bổ sung TT sau)</span>';
            }
            statusCell.innerHTML = '<span style="color:#16a34a;font-weight:700;display:inline-flex;align-items:center;gap:4px"><i class="fa fa-check-circle"></i> Hợp lệ</span>' + note;
        } else {
            statusCell.innerHTML = '<span style="color:#dc2626;font-size:11px;font-weight:700;line-height:1.25;display:block" title="' + item.errors.join(', ') + '"><i class="fa fa-exclamation-circle"></i> ' + item.errors.join('<br>') + '</span>';
        }

        const actionCell = tr.insertCell();
        actionCell.style.textAlign = 'center';
        actionCell.innerHTML = '<button type="button" class="hv-remove-row-btn" onclick="removeImportRow(' + idx + ')" title="Bỏ dòng này khỏi danh sách import"><i class="fa fa-trash-o"></i></button>';
    });

    if (countSpan) countSpan.textContent = importedStudentData.length;

    if (removeInvalidBtn) {
        removeInvalidBtn.style.display = invalidCount > 0 ? 'inline-flex' : 'none';
    }

    if (errDiv) {
        errDiv.textContent = '';
        errDiv.style.display = 'none';
    }

    if (validCount > 0) {
        if (validCountDiv) {
            validCountDiv.innerHTML = '<i class="fa fa-check-circle"></i> Phát hiện <b>' + validCount + '/' + importedStudentData.length + '</b> học viên hợp lệ' + (invalidCount > 0 ? ' <span style="color:#dc2626">(' + invalidCount + ' dòng lỗi)</span>' : '');
            validCountDiv.style.display = 'block';
            validCountDiv.style.color = '#16a34a';
        }
        if (confirmBtn) {
            confirmBtn.style.display = 'inline-flex';
        }
    } else {
        if (validCountDiv) {
            validCountDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> Không tìm thấy dòng học viên nào hợp lệ để import.';
            validCountDiv.style.display = 'block';
            validCountDiv.style.color = '#dc2626';
        }
        if (confirmBtn) {
            confirmBtn.style.display = 'none';
        }
    }

    setTimeout(updateTableScrollHints, 50);
}

function removeImportRow(idx) {
    if (idx >= 0 && idx < importedStudentData.length) {
        importedStudentData.splice(idx, 1);
        renderImportTable();
    }
}
window.removeImportRow = removeImportRow;
window.renderImportTable = renderImportTable;

function openDeleteModal(masv, name, mode) {
    const overlay = document.getElementById('bhtt-delete-overlay');
    const title = document.getElementById('bhtt-delete-title');
    const icon = document.getElementById('bhtt-delete-icon');
    const msg = document.getElementById('bhtt-delete-message');
    const form = document.getElementById('bhtt-delete-form');
    const btn = document.getElementById('bhtt-delete-btn');

    if (mode === 'delete') {
        title.innerText = 'Xác nhận xóa học viên';
        icon.className = 'center-confirm-icon danger';
        icon.innerHTML = '<i class="fa fa-trash"></i>';
        msg.innerHTML = 'Bạn có chắc chắn muốn <strong>xóa vĩnh viễn</strong> học viên <strong>' + name + '</strong> (' + masv + ') khỏi trung tâm? Thao tác này không thể hoàn tác.';
        form.action = hvBuildActionUrl(hvStudentDestroyUrl, masv);
        btn.className = 'center-confirm-button center-confirm-button-primary';
        btn.innerText = 'Xóa học viên';
    } else if (mode === 'toggle_disable') {
        title.innerText = 'Xác nhận vô hiệu hóa';
        icon.className = 'center-confirm-icon danger';
        icon.innerHTML = '<i class="fa fa-power-off"></i>';
        msg.innerHTML = 'Bạn có chắc chắn muốn <strong>vô hiệu hóa</strong> tài khoản học viên <strong>' + name + '</strong> (' + masv + ')? Học viên sẽ tạm thời không thể đăng nhập.';
        form.action = hvBuildActionUrl(hvStudentToggleUrl, masv);
        btn.className = 'center-confirm-button center-confirm-button-primary';
        btn.innerText = 'Vô hiệu hóa';
    } else if (mode === 'toggle_enable') {
        title.innerText = 'Xác nhận kích hoạt';
        icon.className = 'center-confirm-icon success';
        icon.innerHTML = '<i class="fa fa-check"></i>';
        msg.innerHTML = 'Bạn có chắc chắn muốn <strong>kích hoạt lại</strong> tài khoản học viên <strong>' + name + '</strong> (' + masv + ')?';
        form.action = hvBuildActionUrl(hvStudentToggleUrl, masv);
        btn.className = 'center-confirm-button center-confirm-button-primary success';
        btn.innerText = 'Kích hoạt ngay';
    }

    if (overlay) {
        overlay.style.display = 'flex';
        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');
    }
}
</script>
@endsection

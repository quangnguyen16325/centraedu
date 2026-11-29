@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@php
    $suppressGlobalFlashModal = true;
@endphp
@section('content')
<style>
/* ─── Layout ─── */
.pdt-wrap{max-width:100%;padding:0 4px}
/* ─── Header ─── */
/* ─── Table ─── */
.pdt-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px 20px}
.pdt-table{width:100%;min-width:0;border-collapse:collapse;font-size:13px}
.pdt-table th{text-align:left;padding:10px 12px;font-size:11px;color:#64748b;text-transform:uppercase;border-bottom:2px solid #f1f5f9;font-weight:600;white-space:nowrap}
.pdt-table td{padding:10px 12px;border-bottom:1px solid #f1f5f9;color:#334155;vertical-align:middle;white-space:nowrap}
.pdt-table tr:hover td{background:#f8fafc}
.pdt-table tr:last-child td{border-bottom:none}
/* ─── Badges ─── */
.pdt-avatar{width:34px;height:34px;border-radius:50%;background:#475569;color:#fff;border:1px solid #e2e8f0;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;margin-right:8px;flex-shrink:0}
.pdt-badge{display:inline-flex;align-items:center;padding:4px 9px;border-radius:999px;font-size:11px;font-weight:700;white-space:nowrap}.pdt-badge-primary{background:#f1f5f9;color:#475569}.pdt-badge-info{background:#e0f2fe;color:#075985}.pdt-badge-warning{background:#fef3c7;color:#92400e}.pdt-badge-active{background:#dcfce7;color:#166534}.pdt-badge-locked{background:#fee2e2;color:#991b1b}
.pdt-wrap .rpt-badge{display:inline-flex;align-items:center;justify-content:center;min-width:90px;height:26px;padding:0 12px;border-radius:6px;font-size:11px;font-weight:600;line-height:1;white-space:nowrap;box-sizing:border-box}.pdt-wrap .rpt-badge-green{background:#d1fae5;color:#065f46}.pdt-wrap .rpt-badge-yellow{background:#fef3c7;color:#92400e}.pdt-wrap .rpt-badge-red{background:#fee2e2;color:#991b1b}.pdt-wrap .rpt-badge-blue{background:#dbeafe;color:#1e40af}
.pdt-staff-status{display:inline-flex;align-items:center;justify-content:center;gap:6px;width:104px;height:30px;padding:0 10px;border-radius:6px;font-size:11.5px;font-weight:700;white-space:nowrap;box-sizing:border-box}.pdt-staff-status i{font-size:10px}.pdt-staff-status--active{border:1px solid #a7f3d0;background:#ecfdf5;color:#047857}.pdt-staff-status--locked{border:1px solid #fecaca;background:#fef2f2;color:#b91c1c}
/* ─── Action buttons ─── */
.pdt-btn-edit,.pdt-btn-del{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;border-radius:9px;font-size:13px;cursor:pointer;transition:.18s}
.pdt-btn-edit{background:#fff;color:#475569;border:1px solid #cbd5e1}
.pdt-btn-edit:hover{background:#f1f5f9;transform:translateY(-1px)}
.pdt-btn-del{background:#fff;color:#b91c1c;border:1px solid #fecaca}
.pdt-btn-del:hover{background:#fee2e2}
.pdt-btn-edit:focus-visible,.pdt-btn-del:focus-visible,.pdt-modal-close:focus-visible,.btn-outline:focus-visible,.btn-red:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(148,163,184,.25)}
#deleteStaffModal .center-confirm-dialog{width:min(100%,460px);border-radius:16px}
#deleteStaffModal .center-confirm-header{gap:12px;padding:20px 22px 14px;font-size:17px}
#deleteStaffModal .center-confirm-icon{width:38px;height:38px;font-size:18px}
#deleteStaffModal .center-confirm-content{padding:0 22px 20px;font-size:13px}
#deleteStaffModal .center-confirm-actions{gap:10px;padding:16px 22px}
#deleteStaffModal .center-confirm-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:130px;height:42px;padding:0 17px;border-radius:10px;font-size:13px;font-weight:700;transition:.18s}
#deleteStaffModal .center-confirm-button:hover{transform:translateY(-1px)}
#deleteStaffModal .center-confirm-button:disabled{cursor:not-allowed;opacity:.65;transform:none}
#deleteStaffModal .center-confirm-button:focus-visible{outline:3px solid rgba(100,116,139,.2);outline-offset:2px}
#deleteStaffModal .center-confirm-button-primary.danger{border-color:#8b1e1e;background:#8b1e1e;box-shadow:0 7px 16px rgba(139,30,30,.18)}
#deleteStaffModal .center-confirm-button-primary.danger:hover{border-color:#6f1717;background:#6f1717}
#deleteStaffCancel{min-width:88px;padding-right:14px;padding-left:14px}
/* ─── Flash ─── */
.right_col>.alert{margin-right:19px;margin-left:19px;border-radius:12px!important}
.pdt-flash{position:relative;display:flex;align-items:center;min-height:52px;margin:0 0 24px;padding:13px 48px 13px 20px;border:1px solid #a7f3d0;border-left:4px solid #059669;border-radius:10px;background:#ecfdf5;color:#065f46;font-size:13px;font-weight:600}.pdt-flash.is-error{border-color:#fecaca;border-left-color:#dc2626;background:#fef2f2;color:#991b1b}.pdt-flash-close{position:absolute;top:50%;right:14px;transform:translateY(-50%);width:30px;height:30px;padding:0;border:0;border-radius:7px;background:transparent;color:currentColor;font-size:20px;line-height:1;opacity:.35;cursor:pointer}.pdt-flash-close:hover{background:rgba(15,23,42,.06);opacity:.7}.pdt-flash-close:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(5,150,105,.16)}
/* ─── Empty ─── */
.pdt-empty{text-align:center;padding:48px;color:#94a3b8}
.pdt-empty-icon{display:block;margin-bottom:12px;color:#8b1e1e;font-size:48px}
.pdt-table-scroll{width:100%;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch;scrollbar-width:thin;scrollbar-color:#94a3b8 #f1f5f9}
.pdt-table-scroll::-webkit-scrollbar{height:8px}.pdt-table-scroll::-webkit-scrollbar-track{background:#f1f5f9}.pdt-table-scroll::-webkit-scrollbar-thumb{background:#94a3b8;border-radius:999px}
.pdt-table-scroll-hint{display:none;align-items:center;gap:8px;padding:8px 12px;margin-bottom:10px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;color:#64748b;font-size:12px;font-weight:600}
.pdt-cell-center{text-align:center}.pdt-status-wrap{display:flex;width:100%;align-items:center;justify-content:center}.pdt-actions-heading{width:100px;text-align:center}
.pdt-person{display:flex;align-items:center;min-width:0}.pdt-avatar-img{display:block;object-fit:cover}
.pdt-user-name{font-weight:700;color:#1e293b}
.pdt-user-name--clickable{cursor:pointer;transition:color .15s ease;user-select:text;-webkit-user-select:text}
.pdt-user-name--clickable:hover{color:var(--primary-color,#8b1e1e);text-decoration:underline}
.pdt-email{color:#1e293b;text-decoration:none;overflow-wrap:anywhere}.pdt-email:hover{color:#475569;text-decoration:underline}
.pdt-muted{color:#94a3b8;font-size:12px}.pdt-program-list{display:flex;flex-wrap:nowrap;gap:4px}
.pdt-program-tag{max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;padding:3px 7px;border-radius:6px;font-size:11px}
.pdt-program-summary{display:inline-flex;align-items:center;gap:5px;background:#f8fafc;color:#475569;border:1px solid #e2e8f0;padding:4px 8px;border-radius:999px;font:600 11px inherit;cursor:pointer}
.pdt-program-summary:hover,.pdt-program-summary:focus-visible{border-color:#8b1e1e;color:#8b1e1e;outline:0;box-shadow:0 0 0 3px rgba(139,30,30,.1)}
.pdt-action-group{display:flex;gap:5px;justify-content:center}.pdt-inline-form{margin:0}
/* ─── Modal ─── */
.pdt-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center}
.pdt-overlay.open{display:flex}
.pdt-modal-close{background:none;border:none;font-size:20px;cursor:pointer;color:#64748b;line-height:1}
.pdt-modal-close:hover{color:#ef4444}
/* ─── Tooltip ─── */
.pdt-prog-tooltip-wrap{position:relative;display:inline-block}.pdt-prog-tooltip-wrap:hover .pdt-prog-tooltip,.pdt-prog-tooltip-wrap.is-open .pdt-prog-tooltip{display:block}
.pdt-prog-tooltip{display:none;position:absolute;bottom:calc(100% + 8px);left:50%;transform:translateX(-50%);background:#1e293b;color:#fff;padding:10px 13px;border-radius:8px;font-size:12px;width:max-content;max-width:min(280px,80vw);box-shadow:0 4px 12px rgba(0,0,0,.15);z-index:20}
.pdt-prog-tooltip ul{margin:0;padding-left:16px;list-style:disc}.pdt-prog-tooltip li{margin-bottom:4px;color:#e2e8f0;white-space:normal;overflow-wrap:anywhere}.pdt-prog-tooltip li:last-child{margin-bottom:0}
.pdt-prog-tooltip-arrow{position:absolute;top:100%;left:50%;transform:translateX(-50%);border:6px solid transparent;border-top-color:#1e293b}
/* ─── Modal Edit & Add ─── */
.pdt-modal-lg { background:#fff; border-radius:12px; max-width:1000px; width:95%; box-shadow:0 10px 40px rgba(0,0,0,0.2); display:flex; flex-direction:column; margin: 40px auto; max-height:90vh; overflow:hidden; box-sizing:border-box; }
.pdt-modal-hdr-lg { padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-shrink:0; box-sizing:border-box; }
.pdt-modal-hdr-lg .title-bar { border-left:4px solid #991b1b; padding-left:12px; font-size:16px; font-weight:700; color:#334155; }
.pdt-modal-body-lg { display:flex; padding:0; flex:1; overflow:hidden; min-width:0; box-sizing:border-box; }
.pdt-modal-left { width:260px; padding:24px; border-right:1px solid #e2e8f0; background:#f8fafc; display:flex; flex-direction:column; align-items:center; flex-shrink:0; box-sizing:border-box; }
.pdt-avatar-pl { background:#d1d5db; width:160px; height:160px; border-radius:50%; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.pdt-avatar-label{cursor:pointer;position:relative}.pdt-avatar-label:hover .pdt-avatar-overlay,.pdt-avatar-label:focus-within .pdt-avatar-overlay{background:rgba(127,29,29,.82)}.pdt-avatar-pl .pdt-file-input{display:none!important}.pdt-avatar-svg{width:140px;height:140px;margin-top:20px}.pdt-avatar-preview{width:100%;height:100%;object-fit:cover;display:none;border-radius:50%}.pdt-avatar-overlay{position:absolute;inset:0;z-index:2;display:flex;align-items:center;justify-content:center;gap:6px;border-radius:50%;background:rgba(15,23,42,.56);color:#fff;font-size:13px;font-weight:700;transition:background .18s}.pdt-avatar-overlay i{font-size:15px}
.pdt-modal-right { flex:1; min-width:0; display:flex; flex-direction:column; overflow-y:auto; overflow-x:hidden; box-sizing:border-box; }
.pdt-right-hdr { background:#e2e8f0; padding:12px 24px; font-size:14px; font-weight:600; color:#475569; position:sticky; top:0; z-index:10; flex-shrink:0; box-sizing:border-box; }
.pdt-right-form { padding:24px; width:100%; max-width:100%; min-width:0; box-sizing:border-box; }
.frm-row { display:flex; align-items:flex-start; margin-bottom:16px; min-height:38px; width:100%; max-width:100%; min-width:0; box-sizing:border-box; }
.frm-lbl { width:150px; text-align:right; padding:13px 16px 0 0; font-size:13px; color:#475569; flex-shrink:0; box-sizing:border-box; }
.frm-inp { flex:1; min-width:0; max-width:100%; display:flex; align-items:center; gap:8px; flex-wrap:wrap; box-sizing:border-box; }
.frm-req { color:#ef4444; }
.pdt-form-errors{margin:0 0 18px;padding:13px 15px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#991b1b;font-size:12px;line-height:1.5}.pdt-form-errors strong{display:flex;align-items:center;gap:7px;margin-bottom:5px;font-size:13px}.pdt-form-errors ul{margin:0;padding-left:20px}.pdt-form-errors li+li{margin-top:2px}
.pdt-inline-error{display:none;flex:0 0 100%;margin-top:-2px;color:#b91c1c;font-size:11px;font-weight:600;line-height:1.4}.pdt-inline-error.is-visible{display:block}.frm-inp input.is-invalid,.frm-inp textarea.is-invalid{border-color:#dc2626!important;background:#fffafa}.frm-inp input.is-invalid:focus,.frm-inp textarea.is-invalid:focus{box-shadow:0 0 0 3px rgba(220,38,38,.12)!important}
.pdt-password-wrap{position:relative;width:100%}.pdt-password-wrap input{padding-right:44px!important}.pdt-password-toggle{position:absolute;right:5px;top:5px;width:34px;height:34px;border:0;border-radius:8px;background:transparent;color:#64748b;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}.pdt-password-toggle:hover{background:#f1f5f9;color:#7f1d1d}.pdt-password-toggle:focus-visible{outline:2px solid #94a3b8;outline-offset:1px}
.pdt-password-reset-action{width:100%;display:flex;justify-content:flex-start}.pdt-password-reset-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;padding:8px 14px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#475569;font-size:13px;font-weight:700;cursor:pointer;transition:.18s}.pdt-password-reset-button:hover{border-color:#8b1e1e;background:#fff7f7;color:#8b1e1e;transform:translateY(-1px)}.pdt-password-reset-button:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(139,30,30,.12)}.pdt-password-reset-button.is-active{border-color:#fecaca;background:#fef2f2;color:#991b1b}.pdt-edit-password-fields[hidden]{display:none!important}
.frm-inp input[type="text"], .frm-inp input[type="email"], .frm-inp input[type="password"], .frm-inp input[type="tel"], .frm-inp select, .frm-inp textarea { width:100%; min-height:44px; padding:9px 13px; border:1px solid #cbd5e1; border-radius:10px; background:#fff; font-size:13px; color:#334155; outline:none; transition:border-color 0.2s,box-shadow .2s;box-sizing:border-box }
.frm-inp .center-form-select{width:100%}.frm-inp .center-form-select__button{height:44px!important;border-radius:10px!important}.frm-inp .center-form-select__menu{z-index:100100}
.frm-inp input:focus, .frm-inp select:focus, .frm-inp textarea:focus { outline:0;border-color:#94a3b8;box-shadow:0 0 0 3px rgba(148,163,184,.15) }
.pdt-modal-ftr-lg { padding:16px 24px; border-top:1px solid #e2e8f0; display:flex; justify-content:flex-end; gap:12px; background:#fff; flex-shrink:0; box-sizing:border-box; }
.pdt-modal-form{margin:0;display:flex;flex-direction:column;flex:1;overflow:hidden}.pdt-row-spaced{margin-bottom:20px}.pdt-row-top{align-items:flex-start}.pdt-label-top{padding-top:8px}.pdt-radio-group{gap:24px;color:#334155;font-size:13px}.pdt-radio{display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:normal}.pdt-textarea{resize:vertical}.pdt-full-width{width:100%}.pdt-picker-help{font-size:11px;color:#94a3b8;margin-top:4px}.pdt-picker-empty{color:#94a3b8;font-size:12px;padding:4px}.pdt-reset-link{color:#7f1d1d;font-size:13px;text-decoration:none}.pdt-reset-link i{margin-right:4px}
.btn-outline { background:#fff; border:1px solid #cbd5e1; min-width:130px;min-height:44px;padding:9px 18px; border-radius:10px; cursor:pointer; color:#64748b; display:inline-flex;align-items:center;justify-content:center; gap:8px; font-weight:700; font-size:13px;transition:all .18s }
.btn-outline:hover { background:#f1f5f9; }
.btn-red { display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:130px;min-height:44px;background:#8b1e1e; border:1px solid #8b1e1e; color:#fff; padding:9px 22px; border-radius:10px; cursor:pointer; font-weight:700; font-size:13px; transition:all 0.2s; }
.btn-red:hover { opacity:0.9; }
.btn-red:disabled,.btn-outline:disabled{cursor:not-allowed;opacity:.65;transform:none}.btn-red .fa-spinner{margin:0}
.switch { position:relative; display:inline-block; width:44px; height:24px; margin:0; }
.switch input { opacity:0; width:0; height:0; }
.slider { position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background-color:#ccc; transition:.4s; border-radius:24px; }
.slider:before { position:absolute; content:""; height:18px; width:18px; left:3px; bottom:3px; background-color:white; transition:.4s; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,0.3); }
.switch input:checked + .slider { background-color:#8b1e1e; }
.switch input:checked + .slider:before { transform:translateX(20px); }
/* ─── Program Multi-select ─── */
.pdt-prog-picker-wrap{width:100%;max-width:100%;min-width:0;box-sizing:border-box;margin-top:4px}
.pdt-prog-picker{width:100%;max-width:100%;box-sizing:border-box;max-height:160px;overflow-y:auto;overflow-x:hidden;border:1px solid #cbd5e1;border-radius:10px;padding:8px 10px;background:#fafafa;display:flex;flex-wrap:wrap;gap:6px;scrollbar-width:thin}
.pdt-prog-picker label{display:inline-flex;align-items:center;gap:6px;cursor:pointer;font-size:12px;padding:5px 10px;border-radius:8px;border:1px solid #e2e8f0;background:#fff;transition:all .15s;max-width:100%;white-space:normal;word-break:break-word;line-height:1.35;box-sizing:border-box}
.pdt-prog-picker label:hover{border-color:#8b1e1e;background:#fff7f7}
.pdt-prog-picker label input{display:none}
.pdt-prog-picker label.checked{background:#fef2f2;border-color:#8b1e1e;color:#7f1d1d;font-weight:600}
.pdt-name-status{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:14px;align-items:center;width:100%}.pdt-status-control{display:inline-flex;align-items:center;gap:9px;white-space:nowrap;color:#475569;font-size:13px}.pdt-status-control i{color:#8b1e1e}.pdt-status-control .switch input:checked + .slider{background:#8b1e1e}
.pdt-wrap .center-filter-content{gap:12px!important}
.pdt-wrap .center-filter-fields>.center-filter-field{flex:1 1 165px!important;min-width:155px!important;max-width:185px!important}
.pdt-wrap .center-filter-fields>.pdt-filter-status{flex-basis:165px!important;min-width:155px!important;max-width:175px!important}
.pdt-wrap .center-filter-fields>.pdt-filter-program{flex-basis:220px!important;min-width:200px!important;max-width:230px!important}
.pdt-wrap .center-filter-search-box{flex:1 1 250px!important;min-width:225px!important;max-width:280px!important}

/* ─── Responsive for Tablet & Mobile (No Horizontal Scroll) ─── */
.pdt-table-scroll-hint{display:none!important}

@media(min-width:768px) and (max-width:1024px){
    .pdt-table-scroll{overflow-x:visible}
    .pdt-card{padding:14px}
    .pdt-table,.pdt-table tbody,.pdt-table tr,.pdt-table td{display:block;width:100%;box-sizing:border-box}
    .pdt-table thead{display:none}
    .pdt-table tbody{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:0}
    .pdt-table tbody tr{display:flex;flex-direction:column;margin:0;border:1px solid #e2e8f0;border-radius:12px;background:#fff;box-shadow:0 1px 3px rgba(15,23,42,.04);overflow:hidden;padding:4px 0}
    .pdt-table tbody td{display:grid;grid-template-columns:115px minmax(0,1fr);align-items:center;gap:8px;padding:8px 12px!important;border:0!important;border-bottom:1px solid #f1f5f9!important;text-align:left!important;min-width:0;white-space:normal!important}
    .pdt-table tbody td::before{content:attr(data-label);font-size:11px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;color:#64748b}
    .pdt-table tbody td[data-label="STT"]{display:none!important}
    .pdt-table tbody td[data-label="Họ tên"]{border-top:0!important;background:#fafbfc}
    .pdt-table tbody td[data-label="Vai trò"] .rpt-badge{justify-self:start}
    .pdt-table tbody td[data-label="Trạng thái"] .pdt-status-wrap{justify-content:flex-start}
    .pdt-table tbody td[data-label="Chương trình"] .pdt-program-list{flex-wrap:wrap}
    .pdt-table tbody td[data-label="Chương trình"] .pdt-program-tag{max-width:100%}
    .pdt-table tbody td[data-label="Hành động"]{display:flex!important;justify-content:flex-end;padding:8px 12px!important;border-bottom:0!important;background:#f8fafc;margin-top:auto}
    .pdt-table tbody td[data-label="Hành động"]::before{display:none!important}
    .pdt-table tbody td[data-label="Hành động"] .pdt-action-group{justify-content:flex-end;width:100%}
}

@media(max-width:767px){
    .pdt-table-scroll{overflow-x:visible}
    .pdt-card{padding:12px}
    .pdt-table,.pdt-table tbody,.pdt-table tr,.pdt-table td{display:block;width:100%;box-sizing:border-box}
    .pdt-table thead{display:none}
    .pdt-table tbody{display:flex;flex-direction:column;gap:12px;padding:0}
    .pdt-table tbody tr{display:flex;flex-direction:column;margin:0;border:1px solid #e2e8f0;border-radius:12px;background:#fff;box-shadow:0 1px 3px rgba(15,23,42,.04);overflow:hidden;padding:4px 0}
    .pdt-table tbody td{display:grid;grid-template-columns:110px minmax(0,1fr);align-items:center;gap:8px;padding:8px 12px!important;border:0!important;border-bottom:1px solid #f1f5f9!important;text-align:left!important;min-width:0;white-space:normal!important}
    .pdt-table tbody td::before{content:attr(data-label);font-size:11px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;color:#64748b}
    .pdt-table tbody td[data-label="STT"]{display:none!important}
    .pdt-table tbody td[data-label="Họ tên"]{border-top:0!important;background:#fafbfc}
    .pdt-table tbody td[data-label="Vai trò"] .rpt-badge{justify-self:start}
    .pdt-table tbody td[data-label="Trạng thái"] .pdt-status-wrap{justify-content:flex-start}
    .pdt-table tbody td[data-label="Chương trình"] .pdt-program-list{flex-wrap:wrap}
    .pdt-table tbody td[data-label="Chương trình"] .pdt-program-tag{max-width:100%}
    .pdt-table tbody td[data-label="Hành động"]{display:flex!important;justify-content:flex-end;padding:8px 12px!important;border-bottom:0!important;background:#f8fafc;margin-top:auto}
    .pdt-table tbody td[data-label="Hành động"]::before{display:none!important}
    .pdt-table tbody td[data-label="Hành động"] .pdt-action-group{justify-content:flex-end;width:100%}

    .pdt-modal-lg{width:calc(100% - 20px);margin:10px auto;max-height:calc(100vh - 20px)}
    .pdt-modal-body-lg{display:flex;flex-direction:column;overflow-y:auto}
    .pdt-modal-left{width:100%;padding:16px;border-right:0;border-bottom:1px solid #e2e8f0;flex-shrink:0}
    .pdt-avatar-pl{width:96px;height:96px}
    .pdt-avatar-svg{width:82px;height:82px;margin-top:12px}
    .pdt-modal-right{overflow-y:visible;overflow-x:hidden;width:100%}
    .pdt-right-form{padding:16px}
    .frm-row{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
    .frm-lbl{width:100%;text-align:left;padding:0}
    .frm-inp{width:100%}
    .pdt-modal-ftr-lg{padding:12px 16px;position:sticky;bottom:0}
    .pdt-program-summary{min-height:36px}
    .pdt-prog-tooltip{position:fixed;left:16px;right:16px;bottom:auto;top:50%;width:auto;max-width:none;transform:translateY(-50%)}
    .pdt-prog-tooltip-arrow{display:none}
    .pdt-wrap .center-filter-fields>.center-filter-field,.pdt-wrap .center-filter-search-box{width:100%!important;min-width:100%!important;max-width:100%!important;flex:1 1 100%!important}
}
@media(max-width:520px){.right_col>.alert{margin-right:4px;margin-left:4px}.pdt-name-status{grid-template-columns:1fr}.pdt-status-control{justify-content:flex-start}#deleteStaffModal .center-confirm-actions{display:grid;grid-template-columns:1fr 1fr}#deleteStaffModal .center-confirm-button,#deleteStaffCancel{min-width:0;width:100%}}
</style>

<div class="col-md-12">
<div class="pdt-wrap">

@if(session('flash_message') || session('success'))
    @php
        $staffFlashLevel = session('flash_level', 'success');
        $staffFlashIsError = in_array($staffFlashLevel, ['danger', 'error'], true);
    @endphp
    <div class="pdt-flash{{ $staffFlashIsError ? ' is-error' : '' }}" role="status" aria-live="polite">
        <span>{{ session('flash_message') ?: session('success') }}</span>
        <button type="button" class="pdt-flash-close" aria-label="Đóng thông báo" onclick="this.parentElement.remove()">&times;</button>
    </div>
@endif

<x-center.page-header title="Phòng đào tạo" description="Quản lý nhân sự nội bộ, vai trò và chương trình phụ trách" icon="building" :badge="number_format($staff->total())">
    <x-slot:actions>
        <button type="button" onclick="document.getElementById('modalAdd').classList.add('open')" class="center-page-header-btn">
            <i class="fa fa-plus"></i><span>Thêm nhân sự</span>
        </button>
    </x-slot:actions>
</x-center.page-header>

<x-center.filter-bar :action="route('ad.center.phongdt')" method="GET" title="Bộ lọc nhân sự"
    searchName="search" searchLabel="Từ khóa tìm kiếm" :searchValue="$filters['search'] ?? ''"
    searchPlaceholder="Nhập tên, email hoặc số điện thoại" :resetUrl="route('ad.center.phongdt')">
    <x-slot:fields>
        <div class="center-filter-field pdt-filter-status"><x-center.form-select id="staffStatusFilter" name="trang_thai" label="Trạng thái" :options="$statusFilterOptions" :selected="(string)($filters['trang_thai'] ?? '')" placeholder="Tất cả trạng thái" /></div>
        <div class="center-filter-field"><x-center.form-select id="staffRoleFilter" name="role" label="Chức năng / Vai trò" :options="$roleFilterOptions" :selected="(string)($filters['role'] ?? '')" placeholder="Tất cả vai trò" /></div>
        <div class="center-filter-field pdt-filter-program"><x-center.form-select id="staffProgramFilter" name="program_id" label="Chương trình quản lý" :options="$programFilterOptions" :selected="(string)($filters['program_id'] ?? '')" placeholder="Tất cả chương trình" /></div>
    </x-slot:fields>
</x-center.filter-bar>

{{-- Table --}}
@if(!$staff->isEmpty())
<div class="pdt-table-scroll-hint">
    <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
</div>
@endif
<div class="pdt-card">
@if($staff->isEmpty())
    <div class="pdt-empty">
        <i class="fa fa-building pdt-empty-icon"></i>
        Chưa có nhân viên nào
    </div>
@else
<div class="pdt-table-scroll">
<table class="pdt-table">
    <thead>
        <tr>
            <th class="pdt-cell-center" style="width:54px">STT</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>SĐT</th>
            <th class="pdt-cell-center">Chức năng / Vai trò</th>
            <th class="pdt-cell-center">Trạng thái</th>
            <th>Chương trình tạo/quản lý</th>
            <th class="pdt-actions-heading">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($staff as $index => $s)
        <tr>
            <td class="pdt-cell-center pdt-muted" data-label="STT">{{ ($staff->currentPage() - 1) * $staff->perPage() + $index + 1 }}</td>
            <td data-label="Họ tên">
                <div class="pdt-person">
                    @if(!empty($s->avatar))
                        @php
                            $staffAvatar = str_replace('\\', '/', $s->avatar);
                            $staffAvatarUrl = \Illuminate\Support\Str::startsWith($staffAvatar, ['http://', 'https://'])
                                ? $staffAvatar
                                : asset(ltrim($staffAvatar, '/'));
                        @endphp
                        <img src="{{ $staffAvatarUrl }}" class="pdt-avatar pdt-avatar-img" alt="Ảnh đại diện {{ $s->ho_ten }}" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex'">
                        <span class="pdt-avatar" style="display:none">{{ mb_strtoupper(mb_substr($s->ho_ten, 0, 1)) }}</span>
                    @else
                        <span class="pdt-avatar">{{ mb_strtoupper(mb_substr($s->ho_ten, 0, 1)) }}</span>
                    @endif
                    <strong class="pdt-user-name pdt-user-name--clickable"
                        title="Nhấp để sửa thông tin"
                        draggable="false">{{ $s->ho_ten }}</strong>
                </div>
            </td>
            <td data-label="Email"><a href="mailto:{{ $s->email }}" class="pdt-email">{{ $s->email }}</a></td>
            <td data-label="Số điện thoại">{{ $s->sdt ?? '—' }}</td>
            <td class="pdt-cell-center" data-label="Vai trò">
                <span class="rpt-badge {{ 'info' === ($s->role_type ?? '') ? 'rpt-badge-blue' : ('warning' === ($s->role_type ?? '') ? 'rpt-badge-yellow' : 'rpt-badge-red') }}">{{ $s->role_label ?? 'Phòng Đào tạo (Admin)' }}</span>
            </td>
            <td class="pdt-cell-center" data-label="Trạng thái">
                <div class="pdt-status-wrap">
                    @if($s->trang_thai ?? 1)
                        <span class="pdt-staff-status pdt-staff-status--active"><i class="fa fa-circle" aria-hidden="true"></i> Hoạt động</span>
                    @else
                        <span class="pdt-staff-status pdt-staff-status--locked"><i class="fa fa-circle" aria-hidden="true"></i> Đã khóa</span>
                    @endif
                </div>
            </td>
            <td data-label="Chương trình">
                @if(($s->program_count ?? 0) === 0)
                    <span class="pdt-muted">Chưa có</span>
                @elseif(($s->program_count ?? 0) <= 2)
                    <div class="pdt-program-list">
                        @foreach($s->programs as $p)
                            <span class="pdt-program-tag" title="{{ $p->ten }}">{{ $p->ten }}</span>
                        @endforeach
                    </div>
                @else
                    <div class="pdt-prog-tooltip-wrap">
                        <button type="button" class="pdt-program-summary" aria-expanded="false" onclick="toggleProgramTooltip(this)">
                            <i class="fa fa-book"></i><span>{{ $s->program_count }} chương trình</span>
                        </button>
                        <div class="pdt-prog-tooltip" role="tooltip">
                            <ul>
                                @foreach($s->programs as $p)
                                    <li>{{ $p->ten }}</li>
                                @endforeach
                            </ul>
                            <div class="pdt-prog-tooltip-arrow"></div>
                        </div>
                    </div>
                @endif
            </td>
            <td class="pdt-cell-center" data-label="Hành động">
                <div class="pdt-action-group">
                    <button type="button" class="pdt-btn-edit"
                        onclick="openEdit(
                            {{ $s->id }},
                            {{ $s->trang_thai ?? 1 }},
                            '{{ addslashes($s->avatar ?? '') }}',
                            '{{ addslashes($s->ho_ten) }}',
                            '{{ addslashes($s->email) }}',
                            '{{ addslashes($s->sdt ?? '') }}',
                            '{{ addslashes($s->chuc_vu ?? '') }}',
                            '{{ addslashes($s->phong_ban ?? '') }}',
                            '{{ addslashes($s->ghi_chu ?? '') }}',
                            {{ json_encode($s->programs->pluck('id')->toArray()) }},
                            '{{ addslashes($s->role ?? "trungtam_admin") }}'
                        )"
                        title="Sửa thông tin">
                        <i class="fa fa-pencil"></i>
                    </button>
                    {{-- Delete --}}
                    <button type="button" class="pdt-btn-del" title="Xóa"
                        data-delete-staff
                        data-delete-name="{{ $s->ho_ten }}"
                        data-delete-url="{{ route('ad.center.phongdt.destroy', $s->id) }}">
                        <i class="fa fa-trash-o"></i>
                    </button>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endif
</div>{{-- /pdt-card --}}

@if($staff->hasPages())
    @include('center.partials.center_pagination', [
        'paginator' => $staff,
        'itemLabel' => 'nhân sự',
    ])
@endif

</div>{{-- /pdt-wrap --}}
</div>{{-- /col --}}

{{-- ═══════════════════════════════════════
     MODAL: THÊM NHÂN VIÊN
════════════════════════════════════════ --}}
<div id="modalAdd" class="pdt-overlay" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="pdt-modal-lg" onclick="event.stopPropagation()">
        <div class="pdt-modal-hdr-lg">
            <div class="title-bar">Thêm thông tin phòng đào tạo</div>
            <button type="button" class="pdt-modal-close" onclick="document.getElementById('modalAdd').classList.remove('open')" aria-label="Đóng">&times;</button>
        </div>
        <form action="{{ route('ad.center.phongdt.store') }}" method="POST" enctype="multipart/form-data" class="pdt-modal-form" data-submit-form>
            @csrf
            <input type="hidden" name="form_context" value="add">
            <input type="hidden" name="chuc_vu">
            <input type="hidden" name="phong_ban">
            
            <div class="pdt-modal-body-lg">
                <div class="pdt-modal-left">
                    <label class="pdt-avatar-pl pdt-avatar-label" title="Nhấn để chọn ảnh">
                        <input type="file" name="avatar" accept="image/*" class="pdt-file-input" onchange="previewAvatar(this, 'add_avatar_img', 'add_avatar_svg')">
                        <svg id="add_avatar_svg" class="pdt-avatar-svg" viewBox="0 0 24 24" fill="#f8fafc"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <img id="add_avatar_img" src="" class="pdt-avatar-preview" alt="Ảnh đại diện đã chọn">
                        <span class="pdt-avatar-overlay"><i class="fa fa-camera"></i> Chọn ảnh</span>
                    </label>
                </div>
                <div class="pdt-modal-right">
                    <div class="pdt-right-hdr">Thông tin chung</div>
                    <div class="pdt-right-form">
                        @if($errors->any() && old('form_context') === 'add')
                            <div class="pdt-form-errors" role="alert" aria-live="assertive">
                                <strong><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Không thể thêm nhân sự</strong>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="frm-row">
                            <div class="frm-lbl">Họ tên <span class="frm-req">*</span></div>
                            <div class="frm-inp"><div class="pdt-name-status">
                                <input type="text" name="ho_ten" required maxlength="200" placeholder="Nhập họ và tên">
                                <label class="pdt-status-control"><i class="fa fa-check-circle"></i><span data-status-label>Hoạt động</span><span class="switch"><input type="checkbox" name="trang_thai" value="1" checked><span class="slider"></span></span></label>
                            </div></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Email <span class="frm-req">*</span></div>
                            <div class="frm-inp"><input type="email" name="email" required maxlength="200" autocomplete="email" placeholder="Email"></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Mật khẩu tài khoản <span class="frm-req">*</span></div>
                            <div class="frm-inp"><div class="pdt-password-wrap"><input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Nhập mật khẩu"><button type="button" class="pdt-password-toggle" data-password-toggle aria-label="Hiện mật khẩu" title="Hiện mật khẩu"><i class="fa fa-eye"></i></button></div></div>
                        </div>

                        <div class="frm-row pdt-row-spaced">
                            <div class="frm-lbl">Nhập lại mật khẩu <span class="frm-req">*</span></div>
                            <div class="frm-inp"><div class="pdt-password-wrap"><input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Nhập lại mật khẩu"><button type="button" class="pdt-password-toggle" data-password-toggle aria-label="Hiện mật khẩu" title="Hiện mật khẩu"><i class="fa fa-eye"></i></button></div></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Chức năng / Vai trò <span class="frm-req">*</span></div>
                            <div class="frm-inp"><x-center.form-select id="addStaffRole" name="role" :options="$roleFilterOptions" selected="trungtam_admin" placeholder="Chọn vai trò" :required="true" :show-placeholder="false" /></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Số điện thoại <span class="frm-req">*</span></div>
                            <div class="frm-inp"><input type="tel" name="sdt" required minlength="8" maxlength="20" inputmode="tel" pattern="(?=(?:[^0-9]*[0-9]){8,})[0-9+().\s-]+" title="Số điện thoại phải có ít nhất 8 chữ số; chỉ dùng chữ số, dấu +, ngoặc, dấu chấm, khoảng trắng hoặc gạch ngang" placeholder="Ví dụ: 0905 123 456"></div>
                        </div>

                        <div class="frm-row pdt-row-top">
                            <div class="frm-lbl pdt-label-top">Giới thiệu bản thân</div>
                            <div class="frm-inp">
                                <textarea name="ghi_chu" rows="4" maxlength="2000" placeholder="Sơ lược bản thân" class="pdt-textarea"></textarea>
                            </div>
                        </div>

                        <div class="frm-row pdt-row-top">
                            <div class="frm-lbl pdt-label-top">Chương trình quản lý</div>
                            <div class="frm-inp">
                                <div class="pdt-prog-picker-wrap pdt-full-width">
                                    <div class="pdt-prog-picker" id="add_prog_picker">
                                        @foreach($programs as $prog)
                                            <label id="add_prog_lbl_{{ $prog->id }}">
                                                <input type="checkbox" name="program_ids[]" value="{{ $prog->id }}"
                                                    onchange="this.closest('label').classList.toggle('checked', this.checked)">
                                                {{ $prog->ten }}
                                            </label>
                                        @endforeach
                                        @if($programs->isEmpty())
                                            <span class="pdt-picker-empty">Chưa có chương trình nào</span>
                                        @endif
                                    </div>
                                    <div class="pdt-picker-help">Chọn một hoặc nhiều chương trình</div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="pdt-modal-ftr-lg">
                <button type="button" class="btn-outline" onclick="document.getElementById('modalAdd').classList.remove('open')"><i class="fa fa-arrow-left"></i> Hủy</button>
                <button type="submit" class="btn-red" data-submit-button data-idle-label="Lưu"><i class="fa fa-save"></i><span>Lưu</span></button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════
     MODAL: SỬA NHÂN VIÊN
════════════════════════════════════════ --}}
<div id="modalEdit" class="pdt-overlay" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="pdt-modal-lg" onclick="event.stopPropagation()">
        <div class="pdt-modal-hdr-lg">
            <div class="title-bar">Sửa thông tin phòng đào tạo</div>
            <button type="button" class="pdt-modal-close" onclick="document.getElementById('modalEdit').classList.remove('open')" aria-label="Đóng">&times;</button>
        </div>
        <form id="formEdit" action="" method="POST" enctype="multipart/form-data" class="pdt-modal-form" data-submit-form>
            @csrf
            <input type="hidden" name="form_context" value="edit">
            <input type="hidden" id="e_staff_id" name="staff_id">
            <input type="hidden" id="e_chuc_vu" name="chuc_vu">
            <input type="hidden" id="e_phong_ban" name="phong_ban">
            
            <div class="pdt-modal-body-lg">
                <div class="pdt-modal-left">
                    <label class="pdt-avatar-pl pdt-avatar-label" title="Nhấn để thay ảnh">
                        <input type="file" name="avatar" accept="image/*" class="pdt-file-input" onchange="previewAvatar(this, 'e_avatar_img', 'e_avatar_svg')">
                        <svg id="e_avatar_svg" class="pdt-avatar-svg" viewBox="0 0 24 24" fill="#f8fafc"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <img id="e_avatar_img" src="" class="pdt-avatar-preview" alt="Ảnh đại diện hiện tại">
                        <span class="pdt-avatar-overlay"><i class="fa fa-camera"></i> Chọn ảnh</span>
                    </label>
                </div>
                <div class="pdt-modal-right">
                    <div class="pdt-right-hdr">Thông tin chung</div>
                    <div class="pdt-right-form">
                        
                        <div class="frm-row">
                            <div class="frm-lbl">Họ tên <span class="frm-req">*</span></div>
                            <div class="frm-inp"><div class="pdt-name-status">
                                <input type="text" id="e_ho_ten" name="ho_ten" required maxlength="200">
                                <label class="pdt-status-control"><i class="fa fa-check-circle"></i><span data-status-label>Hoạt động</span><span class="switch"><input type="checkbox" id="e_trang_thai" name="trang_thai" value="1" checked><span class="slider"></span></span></label>
                            </div></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Email <span class="frm-req">*</span></div>
                            <div class="frm-inp"><input type="email" id="e_email" name="email" required maxlength="200" autocomplete="email"></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Mật khẩu</div>
                            <div class="frm-inp pdt-password-reset-action">
                                <button type="button" id="editPasswordResetToggle" class="pdt-password-reset-button" aria-expanded="false" aria-controls="editPasswordFields">
                                    <i class="fa fa-key" aria-hidden="true"></i><span>Reset password</span>
                                </button>
                            </div>
                        </div>

                        <div id="editPasswordFields" class="pdt-edit-password-fields" hidden>
                            <div class="frm-row">
                                <div class="frm-lbl">Mật khẩu mới <span class="frm-req">*</span></div>
                                <div class="frm-inp"><div class="pdt-password-wrap"><input type="password" id="e_password" name="password" minlength="8" autocomplete="new-password" placeholder="Nhập mật khẩu mới" disabled><button type="button" class="pdt-password-toggle" data-password-toggle aria-label="Hiện mật khẩu" title="Hiện mật khẩu"><i class="fa fa-eye"></i></button></div></div>
                            </div>

                            <div class="frm-row pdt-row-spaced">
                                <div class="frm-lbl">Nhập lại mật khẩu <span class="frm-req">*</span></div>
                                <div class="frm-inp"><div class="pdt-password-wrap"><input type="password" id="e_password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Nhập lại mật khẩu mới" disabled><button type="button" class="pdt-password-toggle" data-password-toggle aria-label="Hiện mật khẩu" title="Hiện mật khẩu"><i class="fa fa-eye"></i></button></div></div>
                            </div>
                        </div>
                        <div class="frm-row">
                            <div class="frm-lbl">Chức năng / Vai trò <span class="frm-req">*</span></div>
                            <div class="frm-inp"><x-center.form-select id="e_role" name="role" :options="$roleFilterOptions" selected="trungtam_admin" placeholder="Chọn vai trò" :required="true" :show-placeholder="false" /></div>
                        </div>

                        <div class="frm-row">
                            <div class="frm-lbl">Số điện thoại <span class="frm-req">*</span></div>
                            <div class="frm-inp"><input type="tel" id="e_sdt" name="sdt" required minlength="8" maxlength="20" inputmode="tel" pattern="(?=(?:[^0-9]*[0-9]){8,})[0-9+().\s-]+" title="Số điện thoại phải có ít nhất 8 chữ số; chỉ dùng chữ số, dấu +, ngoặc, dấu chấm, khoảng trắng hoặc gạch ngang" placeholder="Ví dụ: 0905 123 456"></div>
                        </div>

                        <div class="frm-row pdt-row-top">
                            <div class="frm-lbl pdt-label-top">Giới thiệu bản thân</div>
                            <div class="frm-inp">
                                <textarea id="e_ghi_chu" name="ghi_chu" rows="4" maxlength="2000" placeholder="Sơ lược bản thân" class="pdt-textarea"></textarea>
                            </div>
                        </div>

                        <div class="frm-row pdt-row-top">
                            <div class="frm-lbl pdt-label-top">Chương trình quản lý</div>
                            <div class="frm-inp">
                                <div class="pdt-prog-picker-wrap pdt-full-width">
                                    <div class="pdt-prog-picker" id="edit_prog_picker">
                                        @foreach($programs as $prog)
                                            <label id="edit_prog_lbl_{{ $prog->id }}">
                                                <input type="checkbox" name="program_ids[]" value="{{ $prog->id }}"
                                                    onchange="this.closest('label').classList.toggle('checked', this.checked)">
                                                {{ $prog->ten }}
                                            </label>
                                        @endforeach
                                        @if($programs->isEmpty())
                                            <span class="pdt-picker-empty">Chưa có chương trình nào</span>
                                        @endif
                                    </div>
                                    <div class="pdt-picker-help">Chọn một hoặc nhiều chương trình</div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="pdt-modal-ftr-lg">
                <button type="button" class="btn-outline" onclick="document.getElementById('modalEdit').classList.remove('open')"><i class="fa fa-arrow-left"></i> Hủy</button>
                <button type="submit" class="btn-red" data-submit-button data-idle-label="Lưu"><i class="fa fa-save"></i><span>Lưu</span></button>
            </div>
        </form>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'modalId' => 'deleteStaffModal',
    'contentId' => 'deleteStaffMessage',
    'cancelId' => 'deleteStaffCancel',
    'confirmId' => 'deleteStaffConfirm',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa nhân sự',
    'message' => 'Nhân sự sẽ bị xóa và thao tác này không thể hoàn tác.',
    'confirmText' => 'Xóa nhân sự',
])
<form id="deleteStaffForm" method="POST" hidden>@csrf</form>

<script>
function previewAvatar(input, imgId, svgId) {
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(imgId).src = e.target.result;
            document.getElementById(imgId).style.display = 'block';
            document.getElementById(svgId).style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function setEditPasswordResetState(enabled) {
    const fields = document.getElementById('editPasswordFields');
    const toggle = document.getElementById('editPasswordResetToggle');
    const password = document.getElementById('e_password');
    const confirmation = document.getElementById('e_password_confirmation');
    if (!fields || !toggle || !password || !confirmation) return;

    fields.hidden = !enabled;
    toggle.classList.toggle('is-active', enabled);
    toggle.setAttribute('aria-expanded', enabled ? 'true' : 'false');
    toggle.querySelector('span').textContent = enabled ? 'Hủy reset password' : 'Reset password';
    toggle.querySelector('i').className = enabled ? 'fa fa-times' : 'fa fa-key';
    password.disabled = !enabled;
    confirmation.disabled = !enabled;
    password.required = enabled;
    confirmation.required = enabled;

    if (!enabled) {
        [password, confirmation].forEach(function (field) {
            field.value = '';
            field.type = 'password';
            field.setCustomValidity('');
            field.classList.remove('is-invalid');
            const container = field.closest('.frm-inp');
            const error = container ? container.querySelector('.pdt-inline-error[data-error-for="' + field.name + '"]') : null;
            if (error) {
                error.textContent = '';
                error.classList.remove('is-visible');
            }
            const icon = container ? container.querySelector('.pdt-password-toggle i') : null;
            if (icon) icon.className = 'fa fa-eye';
        });
    } else {
        password.focus();
    }
}

const editPasswordResetToggle = document.getElementById('editPasswordResetToggle');
if (editPasswordResetToggle) {
    editPasswordResetToggle.addEventListener('click', function () {
        setEditPasswordResetState(this.getAttribute('aria-expanded') !== 'true');
    });
}

function openEdit(id, trang_thai, avatar, ho_ten, email, sdt, chuc_vu, phong_ban, ghi_chu, programIds, role) {
    programIds = programIds || [];
    setEditPasswordResetState(false);
    document.getElementById('formEdit').action = {!! \Illuminate\Support\Js::from(route('ad.center.phongdt.update', ['id' => '__ID__'])) !!}.replace('__ID__', id);
    document.getElementById('e_staff_id').value = id;
    
    if (document.getElementById('e_trang_thai')) {
        document.getElementById('e_trang_thai').checked = (trang_thai == 1);
        document.getElementById('e_trang_thai').dispatchEvent(new Event('change'));
    }
    
    if (document.getElementById('e_role')) {
        document.getElementById('e_role').value = role || 'trungtam_admin';
        if (window.CenterFormSelect) window.CenterFormSelect.sync(document.getElementById('e_role'));
    }
    
    if (avatar) {
        document.getElementById('e_avatar_img').src = /^https?:\/\//i.test(avatar)
            ? avatar
            : '/' + avatar.replace(/^\/+/, '');
        document.getElementById('e_avatar_img').style.display = 'block';
        document.getElementById('e_avatar_svg').style.display = 'none';
    } else {
        document.getElementById('e_avatar_img').src = '';
        document.getElementById('e_avatar_img').style.display = 'none';
        document.getElementById('e_avatar_svg').style.display = 'block';
    }
    
    if (document.getElementById('e_ho_ten')) document.getElementById('e_ho_ten').value = ho_ten;
    
    if (document.getElementById('e_email')) document.getElementById('e_email').value = email;
    if (document.getElementById('e_password')) document.getElementById('e_password').value = '';
    if (document.getElementById('e_password_confirmation')) document.getElementById('e_password_confirmation').value = '';
    
    if (document.getElementById('e_sdt')) document.getElementById('e_sdt').value = sdt;
    
    if (document.getElementById('e_chuc_vu')) document.getElementById('e_chuc_vu').value = chuc_vu;
    
    if (document.getElementById('e_phong_ban')) document.getElementById('e_phong_ban').value = phong_ban;
    
    if (document.getElementById('e_ghi_chu')) document.getElementById('e_ghi_chu').value = ghi_chu;

    // Sync program checkboxes
    document.querySelectorAll('#edit_prog_picker input[type="checkbox"]').forEach(function(cb) {
        let checked = programIds.includes(parseInt(cb.value));
        cb.checked = checked;
        cb.closest('label').classList.toggle('checked', checked);
    });
    
    document.getElementById('modalEdit').classList.add('open');
}

// Click staff name to open edit modal
document.addEventListener('click', function(event) {
    const nameEl = event.target.closest('.pdt-user-name--clickable');
    if (!nameEl) return;
    const tr = nameEl.closest('tr');
    const editBtn = tr ? tr.querySelector('.pdt-btn-edit') : null;
    if (editBtn) {
        editBtn.click();
    }
});

// Hover name to select/bôi đen for easy copying
document.addEventListener('mouseover', function(event) {
    const nameEl = event.target.closest('.pdt-user-name--clickable');
    if (!nameEl) return;
    try {
        const selection = window.getSelection();
        if (selection) {
            const range = document.createRange();
            range.selectNodeContents(nameEl);
            selection.removeAllRanges();
            selection.addRange(range);
        }
    } catch (e) {
        // ignore
    }
});

// Unselect when mouse leaves name
document.addEventListener('mouseout', function(event) {
    const nameEl = event.target.closest('.pdt-user-name--clickable');
    if (!nameEl) return;
    if (event.relatedTarget && nameEl.contains(event.relatedTarget)) return;

    try {
        const selection = window.getSelection();
        if (selection && selection.anchorNode && nameEl.contains(selection.anchorNode)) {
            selection.removeAllRanges();
        }
    } catch (e) {
        // ignore
    }
});

function toggleProgramTooltip(button) {
    const wrapper = button.closest('.pdt-prog-tooltip-wrap');
    const willOpen = !wrapper.classList.contains('is-open');
    document.querySelectorAll('.pdt-prog-tooltip-wrap.is-open').forEach(function (item) {
        item.classList.remove('is-open');
        const trigger = item.querySelector('.pdt-program-summary');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
    });
    wrapper.classList.toggle('is-open', willOpen);
    button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
}
document.addEventListener('click', function (event) {
    if (!event.target.closest('.pdt-prog-tooltip-wrap')) {
        document.querySelectorAll('.pdt-prog-tooltip-wrap.is-open').forEach(function (item) {
            item.classList.remove('is-open');
            const trigger = item.querySelector('.pdt-program-summary');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        });
    }
});
document.querySelectorAll('[data-submit-form]').forEach(function (form) {
    form.addEventListener('submit', function () {
        const button = form.querySelector('[data-submit-button]');
        if (!button || button.disabled) return;
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.innerHTML = '<i class="fa fa-spinner fa-spin"></i><span>Đang lưu...</span>';
    });
});
document.querySelectorAll('[name="ho_ten"]').forEach(function (nameInput) {
    const validateStaffName = function () {
        const value = nameInput.value.trim();
        const valid = value !== '' && /^[\p{L}\s]+$/u.test(value);
        nameInput.setCustomValidity(valid ? '' : 'Họ tên chỉ được chứa chữ cái và khoảng trắng.');
    };
    nameInput.addEventListener('input', validateStaffName);
    nameInput.addEventListener('blur', validateStaffName);
});
function validatePasswordConfirmation(form) {
    const password = form ? form.querySelector('[name="password"]') : null;
    const confirmation = form ? form.querySelector('[name="password_confirmation"]') : null;
    if (!password || !confirmation) return true;
    const matches = confirmation.value === password.value;
    confirmation.setCustomValidity(matches ? '' : 'Mật khẩu nhập lại không khớp với mật khẩu.');
    return matches;
}

document.querySelectorAll('.pdt-modal-form').forEach(function (form) {
    const password = form.querySelector('[name="password"]');
    const confirmation = form.querySelector('[name="password_confirmation"]');
    if (!password || !confirmation) return;
    password.addEventListener('input', function () { validatePasswordConfirmation(form); });
    confirmation.addEventListener('input', function () { validatePasswordConfirmation(form); });
    form.addEventListener('submit', function (event) {
        if (!validatePasswordConfirmation(form)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            confirmation.reportValidity();
        }
    });
});

document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = button.closest('.pdt-password-wrap').querySelector('input');
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        button.querySelector('i').className = showing ? 'fa fa-eye' : 'fa fa-eye-slash';
        button.setAttribute('aria-label', showing ? 'Hiện mật khẩu' : 'Ẩn mật khẩu');
        button.setAttribute('title', showing ? 'Hiện mật khẩu' : 'Ẩn mật khẩu');
    });
});

const staffFieldMessages = {
    ho_ten: {
        valueMissing: 'Vui lòng nhập họ tên nhân sự.',
        patternMismatch: 'Họ tên chỉ được chứa chữ cái và khoảng trắng.',
        tooLong: 'Họ tên không được vượt quá 200 ký tự.'
    },
    email: {
        valueMissing: 'Vui lòng nhập địa chỉ email.',
        typeMismatch: 'Địa chỉ email không đúng định dạng.',
        tooLong: 'Địa chỉ email không được vượt quá 200 ký tự.'
    },
    password: {
        tooShort: 'Mật khẩu phải có ít nhất 8 ký tự.'
    },
    password_confirmation: {
        tooShort: 'Mật khẩu nhập lại phải có ít nhất 8 ký tự.',
        customError: 'Mật khẩu nhập lại không khớp với mật khẩu.'
    },
    sdt: {
        tooShort: 'Số điện thoại phải có ít nhất 8 ký tự.',
        tooLong: 'Số điện thoại không được vượt quá 20 ký tự.',
        patternMismatch: 'Số điện thoại không đúng định dạng hoặc chưa đủ 8 chữ số.'
    },
    role: {
        valueMissing: 'Vui lòng chọn chức năng hoặc vai trò.'
    },
    ghi_chu: {
        tooLong: 'Ghi chú không được vượt quá 2000 ký tự.'
    },
    avatar: {
        customError: 'Ảnh đại diện phải là tệp hình ảnh và không vượt quá 5 MB.'
    }
};

function validateStaffAvatar(field) {
    if (field.name !== 'avatar') return;
    field.setCustomValidity('');
    const file = field.files && field.files[0];
    if (file && (!file.type.startsWith('image/') || file.size > 5 * 1024 * 1024)) {
        field.setCustomValidity('Ảnh đại diện phải là tệp hình ảnh và không vượt quá 5 MB.');
    }
}

function staffValidationMessage(field) {
    const messages = staffFieldMessages[field.name] || {};
    const validityOrder = ['valueMissing', 'typeMismatch', 'tooShort', 'tooLong', 'patternMismatch', 'customError'];
    const failedRule = validityOrder.find(function (rule) { return field.validity[rule]; });
    return failedRule ? (messages[failedRule] || field.validationMessage) : '';
}

function renderStaffFieldValidation(field) {
    validateStaffAvatar(field);
    if (field.name === 'password' || field.name === 'password_confirmation') {
        validatePasswordConfirmation(field.closest('form'));
    }

    const container = field.closest('.frm-inp');
    if (!container) return field.checkValidity();
    let error = container.querySelector('.pdt-inline-error[data-error-for="' + field.name + '"]');
    if (!error) {
        error = document.createElement('small');
        error.className = 'pdt-inline-error';
        error.dataset.errorFor = field.name;
        error.setAttribute('role', 'alert');
        container.appendChild(error);
    }

    const message = staffValidationMessage(field);
    field.classList.toggle('is-invalid', message !== '');
    field.setAttribute('aria-invalid', message !== '' ? 'true' : 'false');
    error.textContent = message;
    error.classList.toggle('is-visible', message !== '');
    return message === '';
}

document.querySelectorAll('.pdt-modal-form input, .pdt-modal-form textarea, .pdt-modal-form select').forEach(function (field) {
    if (!field.name || field.type === 'hidden' || field.type === 'checkbox' || field.type === 'radio') return;
    field.addEventListener('blur', function () {
        field.dataset.validationTouched = 'true';
        renderStaffFieldValidation(field);
    });
    field.addEventListener('input', function () {
        if (field.dataset.validationTouched === 'true') renderStaffFieldValidation(field);
    });
    field.addEventListener('change', function () {
        if (field.dataset.validationTouched === 'true' || field.type === 'file') {
            field.dataset.validationTouched = 'true';
            renderStaffFieldValidation(field);
        }
    });
    field.addEventListener('invalid', function (event) {
        event.preventDefault();
        field.dataset.validationTouched = 'true';
        renderStaffFieldValidation(field);
    });
});
const deleteStaffModal = document.getElementById('deleteStaffModal');
const deleteStaffForm = document.getElementById('deleteStaffForm');
const deleteStaffMessage = document.getElementById('deleteStaffMessage');
const deleteStaffCancel = document.getElementById('deleteStaffCancel');
const deleteStaffConfirm = document.getElementById('deleteStaffConfirm');
deleteStaffCancel.innerHTML = '<i class="fa fa-times" aria-hidden="true"></i><span>Hủy</span>';
deleteStaffConfirm.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i><span>Xóa nhân sự</span>';
function closeDeleteStaffModal() {
    deleteStaffModal.classList.remove('is-visible');
    deleteStaffModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}
document.querySelectorAll('[data-delete-staff]').forEach(function (button) {
    button.addEventListener('click', function () {
        deleteStaffForm.action = button.dataset.deleteUrl;
        deleteStaffMessage.textContent = 'Bạn có chắc muốn xóa nhân sự “' + button.dataset.deleteName + '”? Thao tác này không thể hoàn tác.';
        deleteStaffModal.classList.add('is-visible');
        deleteStaffModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        deleteStaffCancel.focus();
    });
});
deleteStaffCancel.addEventListener('click', closeDeleteStaffModal);
deleteStaffModal.addEventListener('click', function (event) {
    if (event.target === deleteStaffModal) closeDeleteStaffModal();
});
deleteStaffConfirm.addEventListener('click', function () {
    if (deleteStaffConfirm.disabled) return;
    deleteStaffConfirm.disabled = true;
    deleteStaffConfirm.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span>Đang xóa...</span>';
    deleteStaffForm.requestSubmit();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.getElementById('modalAdd').classList.remove('open');
        document.getElementById('modalEdit').classList.remove('open');
        closeDeleteStaffModal();
    }
});
document.querySelectorAll('.pdt-status-control input[type="checkbox"]').forEach(function (checkbox) {
    const syncStatus = function () {
        const control = checkbox.closest('.pdt-status-control');
        control.querySelector('[data-status-label]').textContent = checkbox.checked ? 'Hoạt động' : 'Đã khóa';
        control.querySelector('i').className = checkbox.checked ? 'fa fa-check-circle' : 'fa fa-ban';
    };
    checkbox.addEventListener('change', syncStatus);
    syncStatus();
});
@if($errors->any() && in_array(old('form_context'), ['add', 'edit'], true))
document.addEventListener('DOMContentLoaded', function () {
    @if(old('form_context') === 'edit' && old('staff_id'))
        openEdit(
            {{ (int) old('staff_id') }},
            {{ old('trang_thai') ? 1 : 0 }},
            '',
            {!! \Illuminate\Support\Js::from(old('ho_ten', '')) !!},
            {!! \Illuminate\Support\Js::from(old('email', '')) !!},
            {!! \Illuminate\Support\Js::from(old('sdt', '')) !!},
            {!! \Illuminate\Support\Js::from(old('chuc_vu', '')) !!},
            {!! \Illuminate\Support\Js::from(old('phong_ban', '')) !!},
            {!! \Illuminate\Support\Js::from(old('ghi_chu', '')) !!},
            {!! \Illuminate\Support\Js::from(array_map('intval', (array) old('program_ids', []))) !!},
            {!! \Illuminate\Support\Js::from(old('role', 'trungtam_admin')) !!}
        );
    @else
        const addForm = document.querySelector('#modalAdd form');
        const oldValues = {!! \Illuminate\Support\Js::from(old()) !!};
        Object.keys(oldValues).forEach(function (name) {
            if (['password', 'password_confirmation', '_token', 'program_ids'].includes(name)) return;
            const fields = addForm.querySelectorAll('[name="' + name + '"], [name="' + name + '[]"]');
            fields.forEach(function (field) {
                if (field.type === 'checkbox' || field.type === 'radio') {
                    field.checked = Array.isArray(oldValues[name])
                        ? oldValues[name].map(String).includes(String(field.value))
                        : String(oldValues[name]) === String(field.value);
                    field.dispatchEvent(new Event('change'));
                } else {
                    field.value = oldValues[name] == null ? '' : oldValues[name];
                    if (window.CenterFormSelect && field.tagName === 'SELECT') window.CenterFormSelect.sync(field);
                }
            });
        });
        const oldPrograms = {!! \Illuminate\Support\Js::from(array_map('intval', (array) old('program_ids', []))) !!};
        addForm.querySelectorAll('[name="program_ids[]"]').forEach(function (field) {
            field.checked = oldPrograms.includes(parseInt(field.value));
            field.closest('label').classList.toggle('checked', field.checked);
        });
        document.getElementById('modalAdd').classList.add('open');
    @endif
});
@endif
</script>
@endsection

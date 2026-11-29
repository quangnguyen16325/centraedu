@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')

<style>
.vm-wrap{max-width:100%;padding:0 4px}
.vm-header{
    background:linear-gradient(135deg,var(--primary-dark,#172554) 0%,var(--primary-color,#1E3A8A) 100%);
    border-radius:16px;
    padding:24px 28px;
    color:#fff;
    margin-bottom:20px;
    box-shadow:0 10px 25px -5px rgba(var(--primary-rgb,30, 58, 138),0.3);
}
.vm-header h3{margin:0 0 3px;font-weight:700;font-size:20px;display:flex;align-items:center;gap:10px;color:#fff}
.vm-header p{margin:0;opacity:.85;font-size:13px;color:#fff}
.vm-header-row{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.vm-hdr-btns{display:flex;gap:8px;align-items:center}
.vm-btn{
    height:42px !important;
    padding:0 20px !important;
    border-radius:10px;
    font-size:13px;
    font-weight:600;
    border:none;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:6px;
    box-sizing:border-box !important;
    transition:all 0.2s ease;
    vertical-align:middle !important;
    margin:0 !important;
}
.vm-btn:hover,
.vm-btn:focus {
    text-decoration: none !important;
}
.vm-btn-white{
    background:rgba(255,255,255,.18);
    color:#fff;
    border:1px solid rgba(255,255,255,.35);
}
.vm-btn-white:hover{
    background:rgba(255,255,255,.3);
    color:#fff;
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
.vm-btn-export{
    background:#fff;
    color:var(--primary-color,#1E3A8A);
    border:none;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
}
.vm-btn-export:hover{
    background:#fdfefe;
    color:var(--primary-dark,#172554);
    transform:translateY(-1px);
    box-shadow:0 6px 14px rgba(0,0,0,0.1);
    text-decoration:none !important;
}
.vm-tabs{
    display:flex;
    gap:8px;
    margin-bottom:16px;
    flex-wrap:wrap;
}
.vm-tab{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    height:38px;
    padding:0 16px;
    border-radius:10px;
    border:1px solid #e2e8f0;
    background:#fff;
    color:#475569;
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    transition:all .15s ease;
}
.vm-tab:hover{background:#f8fafc;color:#0f172a;text-decoration:none}
.vm-tab.active{
    background:var(--primary-color,#1E3A8A);
    border-color:var(--primary-color,#1E3A8A);
    color:#fff;
}
.vm-stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:16px;
    margin-bottom:24px;
}
.vm-stat{
    background:#fff;
    border-radius:14px;
    border:1px solid #e2e8f0;
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 4px 12px rgba(15, 23, 42, 0.03);
    transition:transform 0.2s ease,box-shadow 0.2s ease;
}
.vm-stat:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(15, 23, 42, 0.06);
}
.vm-stat .num{font-size:26px;font-weight:800;line-height:1.1;letter-spacing:-0.5px}
.vm-stat .lbl{font-size:12px;color:#64748b;margin-top:4px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px}
.vm-filter {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #cbd5e1;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    overflow: visible;
}
.vm-filter-form {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    margin: 0 !important;
    padding: 0 !important;
    min-width: 0;
    max-width: 100%;
}
.vm-filter-item {
    flex: 1 1 160px;
    min-width: 0;
    max-width: 100%;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
    overflow: visible;
    position: relative;
    z-index: 1;
}
.vm-filter-item.is-open {
    z-index: 30;
}
.vm-filter-item--class {
    flex: 1.4 1 200px;
}
.vm-filter-item--dir {
    flex: 0 1 120px;
}
.vm-filter-item.search-item {
    flex: 2 1 220px;
    min-width: 0;
}
.vm-filter-btn-group {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    height: 42px !important;
    margin: 0 !important;
    padding: 0 !important;
    align-self: center !important;
}
.vm-input-group {
    position: relative;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    height: 42px !important;
    margin: 0 !important;
}
.vm-input-group i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.vm-form-control {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    height: 42px !important;
    line-height: 1.25 !important;
    padding: 0 14px !important;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    background-color: #fff;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
    outline: none;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.vm-input-group .vm-form-control {
    padding-left: 36px !important;
}
select.vm-form-control,
.vm-modal select.form-control {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0 !important;
    opacity: 0;
    pointer-events: none;
}
.vm-cs {
    position: relative;
    width: 100%;
    min-width: 0;
}
.vm-cs-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    height: 42px;
    padding: 0 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    color: #334155;
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    box-sizing: border-box;
    transition: all 0.2s ease;
}
.vm-cs-trigger span {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.vm-cs-trigger:after {
    content: '';
    flex: 0 0 16px;
    width: 16px;
    height: 16px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 16px;
    transition: transform 0.2s ease;
}
.vm-cs.is-open .vm-cs-trigger {
    border-color: var(--primary-color, #1E3A8A);
    background-color: rgba(var(--primary-rgb, 30, 58, 138), 0.02);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
}
.vm-cs.is-open .vm-cs-trigger:after {
    transform: rotate(180deg);
}
.vm-cs-trigger:disabled {
    background: #f8fafc;
    color: #94a3b8;
    cursor: not-allowed;
}
.vm-cs-panel {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    z-index: 40;
    max-height: 200px;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    padding: 6px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
    box-sizing: border-box !important;
}
.vm-cs-panel::-webkit-scrollbar {
    width: 5px !important;
    height: 0px !important;
}
.vm-cs-panel::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}
.vm-cs-panel::-webkit-scrollbar-track {
    background: transparent !important;
}
.vm-cs.is-open .vm-cs-panel {
    display: block;
}
.vm-cs-option {
    display: block;
    width: 100%;
    box-sizing: border-box !important;
    padding: 9px 12px;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.vm-cs-option:hover {
    background: #f8fafc;
}
.vm-cs-option.is-selected {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.1);
    color: var(--primary-color, #1E3A8A);
}
.vm-modal .vm-cs {
    margin-top: 0;
}
.vm-ss {
    position: relative;
    width: 100%;
}
.vm-ss-trigger {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    width: 100% !important;
    height: 44px !important;
    padding: 0 14px !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 12px !important;
    background: #fff !important;
    color: #334155 !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    text-align: left !important;
    cursor: pointer;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
}
.vm-ss-trigger span {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.vm-ss-trigger:after {
    content: '';
    flex: 0 0 16px;
    width: 16px;
    height: 16px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 16px;
    transition: transform 0.2s ease;
}
.vm-ss.is-open .vm-ss-trigger {
    border-color: var(--primary-color, #1E3A8A) !important;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.1) !important;
}
.vm-ss.is-open .vm-ss-trigger:after {
    transform: rotate(180deg);
}
.form-group.has-open-dropdown,
.form-group:has(.is-open) {
    position: relative !important;
    z-index: 1050 !important;
}
.vm-modal-body.has-open-dropdown,
.vm-modal-body:has(.is-open) {
    overflow: visible !important;
}
.vm-ss {
    position: relative;
    width: 100%;
}
.vm-ss.is-open {
    position: relative !important;
    z-index: 1050 !important;
}
.vm-ss-panel {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    z-index: 1100 !important;
    max-height: 230px;
    padding: 8px;
    border: 1px solid #cbd5e1;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
    box-sizing: border-box !important;
    flex-direction: column;
}
.vm-ss.is-open .vm-ss-panel {
    display: flex !important;
}
.vm-ss-search-wrap {
    position: relative !important;
    margin-bottom: 8px !important;
    flex-shrink: 0 !important;
    width: 100% !important;
}
.vm-ss-search-wrap i {
    position: absolute !important;
    left: 12px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: #94a3b8 !important;
    font-size: 14px !important;
    pointer-events: none !important;
    z-index: 2 !important;
}
.vm-ss-search-input {
    width: 100% !important;
    height: 40px !important;
    line-height: 1.4 !important;
    padding: 0 12px 0 36px !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 10px !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    color: #334155 !important;
    background: #fff !important;
    outline: none !important;
    box-sizing: border-box !important;
}
.vm-ss-search-input:focus {
    border-color: var(--primary-color, #1E3A8A) !important;
}
.vm-ss-list {
    overflow-y: auto !important;
    max-height: 165px;
    display: flex;
    flex-direction: column;
    gap: 3px;
    flex: 1;
}
.vm-ss-list::-webkit-scrollbar {
    width: 5px;
}
.vm-ss-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 99px;
}
.vm-ss-option {
    display: flex !important;
    align-items: center !important;
    width: 100% !important;
    min-height: 38px !important;
    height: auto !important;
    line-height: 1.4 !important;
    padding: 9px 12px !important;
    margin: 0 !important;
    border: none !important;
    border-radius: 10px !important;
    background: transparent;
    color: #334155 !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    text-align: left !important;
    cursor: pointer;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    transition: background 0.15s ease;
    box-sizing: border-box !important;
}
.vm-ss-option.is-hidden {
    display: none !important;
}
.vm-ss-option:hover {
    background: #f1f5f9 !important;
}
.vm-ss-option.is-selected {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
    color: var(--primary-color, #1E3A8A) !important;
}
.vm-ss-empty {
    padding: 14px;
    text-align: center;
    font-size: 12px;
    color: #94a3b8;
}
.vm-ss.vm-field-invalid .vm-ss-trigger {
    border-color: #ef4444 !important;
    background-color: #fef2f2 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
}
input[type="time"]::-webkit-calendar-picker-indicator {
    background: transparent;
    position: absolute;
    right: 8px;
    top: 0;
    bottom: 0;
    width: 32px;
    height: 100%;
    color: transparent;
    cursor: pointer;
    opacity: 0;
    z-index: 5;
}
.vm-form-control:focus,
.vm-custom-select:focus,
.center-form-select__button:focus,
.form-control:focus,
.vm-modal select.form-control:focus,
.vm-cs.is-open .vm-cs-trigger {
    outline: none !important;
    border-color: #cbd5e1 !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.2) !important;
}

.vm-btn-filter {
    height: 42px !important;
    line-height: 42px !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #fff !important;
    border: none !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    cursor: pointer;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
}
.vm-btn-filter:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
    color: #fff !important;
}
.vm-btn-reset {
    height: 42px !important;
    line-height: 40px !important;
    padding: 0 16px !important;
    background: #f1f5f9;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    text-decoration: none !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
}
.vm-btn-reset:hover {
    background: #e2e8f0;
    color: #334155 !important;
    text-decoration: none !important;
    border-color: #cbd5e1 !important;
}
.vm-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    padding: 0;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
}
#vmFilterForm .center-filter-fields > * {
    flex: 1 1 200px !important;
    min-width: 180px !important;
    max-width: 260px !important;
}
#vmFilterForm .center-filter-fields > .vm-filter-target {
    flex: 1 1 190px !important;
    min-width: 180px !important;
    max-width: 230px !important;
}
#vmFilterForm .center-filter-fields > .vm-filter-class {
    flex: 2 1 280px !important;
    min-width: 240px !important;
    max-width: 380px !important;
}
#vmFilterForm .center-filter-fields > .vm-filter-status {
    flex: 1.2 1 200px !important;
    min-width: 190px !important;
    max-width: 250px !important;
}
#vmFilterForm .center-filter-fields > .vm-filter-sort {
    flex: 1.2 1 200px !important;
    min-width: 190px !important;
    max-width: 250px !important;
}
#vmPageRoot .center-form-select__menu {
    min-width: 100% !important;
    width: auto !important;
    max-width: 480px !important;
}
.vm-quick-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 16px;
    margin-bottom: 14px;
}
.vm-quick-toolbar__dates {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.vm-quick-date-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.vm-quick-date-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    margin: 0;
    white-space: nowrap;
}
.vm-quick-date-item .center-form-date {
    width: 155px;
}
.vm-quick-toolbar__sort {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}
.vm-quick-sort-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    margin: 0;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.vm-quick-toolbar__sort .center-form-select {
    min-width: 165px;
}
.vm-date-range-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px 16px;
    padding: 11px 18px;
    background: linear-gradient(90deg, #fff5f5 0%, #f8fafc 100%);
    border-bottom: 1px solid #e2e8f0;
    font-size: 13px;
    color: #334155;
}
.vm-date-range-info {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    font-weight: 600;
}
.vm-date-range-info i {
    color: var(--primary-color, #1E3A8A);
}
.vm-date-range-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #fecaca;
    color: var(--primary-color, #1E3A8A);
    font-weight: 700;
    font-size: 12.5px;
}
.vm-date-range-total {
    font-size: 12.5px;
    color: #64748b;
    font-weight: 600;
}
.vm-card .center-data-table-scroll {
    overflow-x: hidden !important;
}
.vm-table {
    width: 100% !important;
    min-width: 0 !important;
    table-layout: fixed !important;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}
.vm-table th {
    text-align: left;
    padding: 12px 14px;
    font-size: 11px;
    color: #64748b;
    text-transform: uppercase;
    border-bottom: 1px solid #e2e8f0;
    font-weight: 700;
    letter-spacing: 0.05em;
    background: #f8fafc;
    white-space: nowrap;
}
.vm-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
    text-align: left;
    vertical-align: middle;
    word-break: break-word;
    overflow-wrap: anywhere;
}
.vm-table th.vm-col-person { width: 22%; }
.vm-table th.vm-col-class { width: 20%; }
.vm-table th.vm-col-email { width: 20%; }
.vm-table th.vm-col-scheduled { width: 12%; text-align: center; }
.vm-table th.vm-col-actual { width: 13%; text-align: center; }
.vm-table th.vm-col-status { width: 13%; text-align: center; }
.vm-table td.vm-col-scheduled,
.vm-table td.vm-col-actual,
.vm-table td.vm-col-status {
    text-align: center;
}
.vm-table tr:hover td {
    background: #fffafa !important;
}
.vm-table tr:last-child td {
    border-bottom: none;
}
.vm-person-cell {
    display: flex;
    flex-direction: column;
    gap: 4px;
    align-items: flex-start;
}
.vm-person-top {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}
.vm-person-name {
    font-weight: 700;
    color: #0f172a;
    font-size: 13.5px;
    line-height: 1.35;
}
.vm-person-code {
    font-size: 11.5px;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    padding: 1px 6px;
    border-radius: 5px;
}
.vm-class-cell {
    display: flex;
    flex-direction: column;
    gap: 3px;
    align-items: flex-start;
}
.vm-class-title {
    font-weight: 600;
    color: #1e293b;
    font-size: 13px;
    line-height: 1.35;
}
.vm-class-code {
    font-size: 11.5px;
    color: #64748b;
    font-family: monospace;
}
.vm-who {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px 7px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.25;
    white-space: nowrap;
    box-sizing: border-box;
}
.vm-hv {
    background: #dbeafe;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.vm-gv {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}
.vm-late{color:var(--primary-color,#1E3A8A);font-weight:700;font-size:13px}
.vm-status-cell {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    max-width: 100%;
}
.vm-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: auto;
    max-width: 100%;
    padding: 4px 9px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1.25;
    white-space: normal;
    text-align: center;
    box-sizing: border-box;
}
.vm-status-on-time{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0}
.vm-status-late{background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5}
.vm-status-absent{background:#fff1f2;color:#9f1239;border:1px solid #fda4af}
.vm-status-not-started{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
.vm-status-no-data{background:#fff1f2;color:#9f1239;border:1px solid #fda4af}
.vm-source-sub {
    font-size: 11px;
    color: #64748b;
    line-height: 1.25;
}
.vm-reason-sub {
    font-size: 11px;
    color: #991b1b;
    background: #fef2f2;
    border-radius: 5px;
    padding: 2px 6px;
    line-height: 1.3;
    max-width: 100%;
}
.vm-time-val {
    font-weight: 600;
    font-size: 12.5px;
    color: #1e293b;
    line-height: 1.35;
}
.vm-email-val {
    font-size: 12.5px;
    color: #475569;
    line-height: 1.35;
    word-break: break-all;
}
.vm-action-btns{display:flex;gap:6px;align-items:center}
.vm-btn-action{
    width:32px;
    height:32px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:all .15s ease;
    text-decoration:none;
    box-sizing:border-box;
    outline:none;
}
.vm-btn-action-edit {
    background:#fef3c7;
    color:#d97706 !important;
}
.vm-btn-action-edit:hover {
    background:#fde68a;
    color:#b45309 !important;
    transform:translateY(-1px);
}
.vm-btn-action-del {
    background:#fef2f2;
    color:#ef4444 !important;
}
.vm-btn-action-del:hover {
    background:#fee2e2;
    color:#b91c1c !important;
    transform:translateY(-1px);
}
.vm-flash{background:#d1fae5;color:#065f46;padding:10px 14px;border-radius:10px;margin-bottom:14px;font-size:13px;display:flex;align-items:center;gap:7px}
.vm-empty{text-align:center;padding:40px;color:#94a3b8}
.vm-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}
.vm-modal-overlay.open { display: flex; }
.vm-modal {
    background: #fff;
    border-radius: 20px;
    padding: 0;
    max-width: 540px;
    width: 94%;
    max-height: 88vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
    border: 1px solid #e2e8f0;
    overflow: hidden;
}
.vm-modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    flex-shrink: 0;
}
.vm-modal-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #172033;
    display: flex;
    align-items: center;
    gap: 10px;
}
.vm-modal-header-icon-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 15px;
    flex-shrink: 0;
}
.vm-modal-close {
    background: #f1f5f9;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}
.vm-modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
}
.vm-modal-body {
    padding: 24px;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    flex: 1;
    min-height: 0;
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 #f1f5f9 !important;
}
.vm-modal-overlay::-webkit-scrollbar,
.vm-modal::-webkit-scrollbar,
.vm-modal-body::-webkit-scrollbar,
.vm-modal *::-webkit-scrollbar {
    width: 6px !important;
    height: 0px !important;
}
.vm-modal-overlay::-webkit-scrollbar-thumb,
.vm-modal::-webkit-scrollbar-thumb,
.vm-modal-body::-webkit-scrollbar-thumb,
.vm-modal *::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}
.vm-modal-overlay::-webkit-scrollbar-track,
.vm-modal::-webkit-scrollbar-track,
.vm-modal-body::-webkit-scrollbar-track,
.vm-modal *::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
}
.vm-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-shrink: 0;
}
.vm-form-row { display: flex; gap: 14px; }
.vm-form-row .form-group { flex: 1; }
.vm-submit-btn {
    padding: 10px 22px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #fff;
    box-shadow: 0 4px 14px rgba(30, 58, 138, 0.3);
    transition: all 0.2s ease;
}
.vm-submit-btn:hover {
    opacity: .95;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(30, 58, 138, 0.4);
}
.vm-field-invalid,
.vm-form-control.vm-field-invalid,
.center-form-date-visible.vm-field-invalid {
    border-color: #ef4444 !important;
    background-color: #fef2f2 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
}
.vm-cs.vm-field-invalid .vm-cs-trigger {
    border-color: #ef4444 !important;
    background-color: #fef2f2 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
}
.vm-field-error {
    color: #dc2626;
    font-size: 12px;
    font-weight: 500;
    margin-top: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
    line-height: 1.3;
    animation: vmFadeIn 0.2s ease-in-out;
}
@keyframes vmFadeIn {
    from { opacity: 0; transform: translateY(-2px); }
    to { opacity: 1; transform: translateY(0); }
}
@media (max-width: 1024px) {
    .vm-table,
    .vm-table tbody {
        display: block;
        width: 100% !important;
        min-width: 0 !important;
    }
    .vm-table thead {
        display: none;
    }
    .vm-table tbody tr {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px 12px;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        align-items: start;
    }
    .vm-table tbody td {
        display: flex;
        flex-direction: column;
        align-items: flex-start !important;
        text-align: left !important;
        padding: 0 !important;
        border: none !important;
        min-width: 0 !important;
        width: 100% !important;
    }
    .vm-table tbody td::before {
        content: attr(data-label);
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 3px;
    }
    .vm-status-cell {
        align-items: flex-start;
    }
}
@media (max-width: 767px) {
    #vmFilterForm .center-filter-fields > * {
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        flex: 1 1 100% !important;
    }
    .vm-quick-toolbar {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }
    .vm-quick-toolbar__dates {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        width: 100%;
    }
    .vm-quick-date-item {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
        min-width: 0;
    }
    .vm-quick-date-item .center-form-date {
        width: 100%;
    }
    .vm-quick-toolbar__sort {
        width: 100%;
        margin-left: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .vm-quick-toolbar__sort .center-form-select {
        flex: 1;
        min-width: 0;
    }
    .vm-date-range-bar {
        padding: 10px 12px;
        font-size: 12px;
    }
    .vm-table tbody tr {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 10px;
        padding: 12px;
    }
    .vm-table tbody td.vm-col-person,
    .vm-table tbody td.vm-col-email {
        grid-column: 1 / -1;
    }
    .vm-modal {
        max-height: calc(100vh - 32px);
        overflow: hidden !important;
        padding: 0;
    }
    .vm-form-row {
        flex-direction: column;
    }
}
@media (max-width: 420px) {
    .vm-tabs,
    .vm-stats {
        grid-template-columns: 1fr;
    }
    .vm-stat {
        padding: 14px;
    }
}
</style>

<div class="col-md-12" id="vmPageRoot">
<div class="vm-wrap">

<x-center.page-header
    :title="$vaoMuonPageTitle"
    :description="$vaoMuonPageSubtitle"
    icon="fa-clock-o"
>
    <x-slot name="actions">
        <a href="{{ $vaoMuonExportUrl }}" class="center-page-header-btn center-page-header-btn-secondary">
            <i class="fa fa-download" aria-hidden="true"></i>
            <span>{{ $vaoMuonExportLabel }}</span>
        </a>
        <button type="button" class="center-page-header-btn" onclick="openModalAdd()">
            <i class="fa fa-plus" aria-hidden="true"></i>
            <span>{{ $vaoMuonRecordButtonLabel }}</span>
        </button>
    </x-slot>
</x-center.page-header>

<x-center.stat-cards :items="[
    [
        'count' => $statTotal,
        'label' => 'Tổng bản ghi',
        'icon' => 'fa-exclamation-circle',
        'type' => 'danger',
        'numberColor' => '#dc2626'
    ],
    [
        'count' => $statManual,
        'label' => 'Ghi nhận thủ công',
        'icon' => 'fa-pencil-square-o',
        'type' => 'primary',
        'numberColor' => 'var(--primary-color, #1E3A8A)'
    ],
    [
        'count' => $statAuto,
        'label' => 'Tự động từ hệ thống',
        'icon' => 'fa-laptop',
        'type' => 'info',
        'numberColor' => '#1d4ed8'
    ],
    [
        'count' => $statClasses,
        'label' => 'Lớp có dữ liệu',
        'icon' => 'fa-graduation-cap',
        'type' => 'warning',
        'numberColor' => '#d97706'
    ]
]" />

<x-center.filter-bar
    id="vmFilterForm"
    :action="$vaoMuonIndexUrl"
    title="Bộ lọc"
    :collapsible="true"
    :default-collapsed="false"
    search-name="q"
    search-label="Tìm kiếm"
    :search-value="$filters['q'] ?? ''"
    search-placeholder="{{ $vaoMuonSearchPlaceholder }}"
    :reset-url="$vaoMuonResetUrl"
>
    <x-slot:fields>
        <x-center.form-select
            id="vmTargetFilter"
            class="vm-filter-target"
            name="{{ $vaoMuonTargetParam }}"
            label="Đối tượng"
            :options="$vaoMuonTargetOptions"
            :selected="$vaoMuonCurrentTarget"
            placeholder="-- Tất cả đối tượng --"
        />

        <x-center.form-select
            id="vmClassFilter"
            class="vm-filter-class"
            name="center_lhp_id"
            label="Lớp học"
            :options="$classOptions"
            :selected="(string)($filters['center_lhp_id'] ?? '')"
            placeholder="-- Tất cả lớp học --"
        />

        <x-center.form-select
            id="vmStatusFilter"
            class="vm-filter-status"
            name="status"
            label="Trạng thái"
            :options="$vaoMuonStatusOptions"
            :selected="$filters['status'] ?? $vaoMuonDefaultStatus"
        />

        <x-center.form-select
            id="vmSortFilter"
            class="vm-filter-sort"
            name="sort"
            label="Sắp xếp theo"
            :options="$vaoMuonSortOptions"
            :selected="$filters['sort'] ?? $vaoMuonDefaultSort"
        />

        <input type="hidden" name="tu_ngay" id="vmHiddenTuNgay" value="{{ $filters['tu_ngay'] ?? '' }}">
        <input type="hidden" name="den_ngay" id="vmHiddenDenNgay" value="{{ $filters['den_ngay'] ?? '' }}">
        <input type="hidden" name="dir" id="vmHiddenDir" value="{{ $filters['dir'] ?? $vaoMuonDefaultSortDir }}">
    </x-slot:fields>
</x-center.filter-bar>

<div class="vm-quick-toolbar" id="vmQuickToolbar">
    <div class="vm-quick-toolbar__dates">
        <div class="vm-quick-date-item">
            <label class="vm-quick-date-label" for="vmTuNgay_visible">Từ ngày</label>
            <x-center.form-date id="vmTuNgay" name="quick_tu_ngay" :value="$filters['tu_ngay'] ?? null" label="Từ ngày" />
        </div>
        <div class="vm-quick-date-item">
            <label class="vm-quick-date-label" for="vmDenNgay_visible">Đến ngày</label>
            <x-center.form-date id="vmDenNgay" name="quick_den_ngay" :value="$filters['den_ngay'] ?? null" label="Đến ngày" />
        </div>
    </div>
    <div class="vm-quick-toolbar__sort">
        <label class="vm-quick-sort-label" for="vmQuickTimeSort">
            <i class="fa fa-sort-amount-desc" aria-hidden="true"></i> Thời gian
        </label>
        <x-center.form-select
            id="vmQuickTimeSort"
            name="quick_dir"
            :options="$vaoMuonSortDirOptions"
            :selected="$filters['dir'] ?? $vaoMuonDefaultSortDir"
            :show-placeholder="false"
        />
    </div>
</div>

<div class="vm-card">
    <div class="vm-date-range-bar">
        <div class="vm-date-range-info">
            <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
            <span>Khoảng thời gian hiển thị:</span>
            <span class="vm-date-range-badge">
                Từ ngày {{ $vaoMuonFromDateDisplay }} đến ngày {{ $vaoMuonToDateDisplay }}
            </span>
        </div>
        <div class="vm-date-range-total">
            Tổng số: <strong>{{ $statTotal }}</strong> bản ghi
        </div>
    </div>
@if($records->isEmpty())
    <div class="vm-empty">
        <i class="fa fa-clock-o" style="font-size:44px;display:block;margin-bottom:10px;color:rgba(var(--primary-rgb,30, 58, 138),0.3)"></i>
        {{ $vaoMuonEmptyData }}
    </div>
@else
<x-center.data-table min-width="0" layout="fixed" label="Lịch sử vào lớp của học viên và giáo viên" table-class="vm-table">
    <x-slot:head>
        <tr>
            <th class="vm-col-person">Họ tên</th>
            <th class="vm-col-class">Lớp học</th>
            <th class="vm-col-email">Email</th>
            <th class="vm-col-scheduled">Thời gian vào lớp</th>
            <th class="vm-col-actual">Thời gian thực tế vào lớp</th>
            <th class="vm-col-status">Trạng thái</th>
        </tr>
    </x-slot:head>
    @foreach($records as $row)
    <tr>
        <td class="vm-col-person" data-label="Họ tên">
            <div class="vm-person-cell">
                <div class="vm-person-top">
                    <span class="vm-who {{ $row->target_badge_class }}">{{ $row->target_role_label }}</span>
                    @if(!empty($row->person_code_label))
                        <span class="vm-person-code">{{ $row->person_code_label }}</span>
                    @endif
                </div>
                <span class="vm-person-name">{{ $row->person_name }}</span>
            </div>
        </td>
        <td class="vm-col-class" data-label="Lớp học">
            <div class="vm-class-cell">
                <span class="vm-class-title">{{ $row->class_name }}</span>
                <span class="vm-class-code">Mã lớp: {{ $row->class_id_label }}</span>
            </div>
        </td>
        <td class="vm-col-email" data-label="Email">
            <span class="vm-email-val">{{ $row->person_email }}</span>
        </td>
        <td class="vm-col-scheduled" data-label="Thời gian vào lớp">
            <span class="vm-time-val">{{ $row->scheduled_entry_label }}</span>
        </td>
        <td class="vm-col-actual" data-label="Thời gian thực tế vào lớp">
            <span class="vm-time-val">{{ $row->actual_entry_label }}</span>
            @if(!empty($row->source_label))
                <div class="vm-source-sub">{{ $row->source_label }}</div>
            @endif
        </td>
        <td class="vm-col-status" data-label="Trạng thái">
            <div class="vm-status-cell">
                <span class="vm-status-badge {{ $row->status_badge_class }}">{{ $row->status_label }}</span>
                @if(!empty($row->ly_do) && $row->ly_do !== $vaoMuonEmptyValue)
                    <span class="vm-reason-sub">{{ $row->ly_do }}</span>
                @endif
            </div>
        </td>
    </tr>
    @endforeach
</x-center.data-table>
@endif
</div>

@include('center.partials.center_pagination', ['paginator' => $records, 'itemLabel' => $vaoMuonPaginationItemLabel])

</div>
</div>

<div id="modalAdd" class="vm-modal-overlay" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="vm-modal">
        <div class="vm-modal-header">
            <h3>
                <span class="vm-modal-header-icon-badge"><i class="fa fa-plus-circle"></i></span>
                <span>{{ $vaoMuonRecordModalTitle }}</span>
            </h3>
            <button type="button" class="vm-modal-close" onclick="document.getElementById('modalAdd').classList.remove('open')" aria-label="Đóng">&times;</button>
        </div>
        <form action="{{ $vaoMuonStoreUrl }}" method="POST" class="vm-form-validate" novalidate style="display:flex;flex-direction:column;flex:1;min-height:0">
            @csrf
            <div class="vm-modal-body">
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldTargetLabel }}</label>
                    <select id="add_doi_tuong" name="{{ $vaoMuonTargetParam }}" class="form-control vm-custom-select">
                        @foreach($vaoMuonTargetOptions as $option)
                            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldEmailOrCodeLabel }}</label>
                    <div class="vm-ss" id="vmSearchablePersonAdd">
                        <input type="hidden" name="email_or_masv" id="add_email_or_masv" value="">
                        <button type="button" class="vm-ss-trigger">
                            <span>-- Nhập họ tên hoặc mã SV để tìm --</span>
                        </button>
                        <div class="vm-ss-panel">
                            <div class="vm-ss-search-wrap">
                                <i class="fa fa-search"></i>
                                <input type="text" class="vm-ss-search-input" placeholder="Gõ họ tên, mã SV hoặc email để tìm...">
                            </div>
                            <div class="vm-ss-list"></div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldClassLabel }}</label>
                    <select id="add_lhp" name="center_lhp_id" class="form-control vm-custom-select">
                        <option value="">-- Chọn lớp học phần --</option>
                        @foreach($classes as $c)
                            @php
                                $lichHocArr = json_decode($c->lich_hoc ?? '[]', true) ?: [];
                                $thuList = collect($lichHocArr)->pluck('thu')->filter()->unique()->values()->implode(',');
                                $scheduleMap = [];
                                $startMap = [];
                                $scheduleSummaryList = [];
                                foreach ($lichHocArr as $slot) {
                                    $t = $slot['thu'] ?? '';
                                    $st = !empty($slot['gio_bat_dau']) ? date('H:i', strtotime($slot['gio_bat_dau'])) : '';
                                    $et = !empty($slot['gio_ket_thuc']) ? date('H:i', strtotime($slot['gio_ket_thuc'])) : '';
                                    if ($t && $st) {
                                        $timeStr = $st . ($et ? ' - ' . $et : '');
                                        $scheduleMap[$t] = $timeStr;
                                        $startMap[$t] = $st;
                                        $scheduleSummaryList[] = $t . ': ' . $timeStr;
                                    }
                                }
                                $scheduleJson = json_encode($scheduleMap);
                                $startJson = json_encode($startMap);
                                $scheduleSummary = implode(', ', array_unique($scheduleSummaryList));
                            @endphp
                            <option value="{{ $c->id }}" data-thu="{{ $thuList }}" data-schedule-json="{{ $scheduleJson }}" data-start-json="{{ $startJson }}" data-schedule-summary="{{ $scheduleSummary }}">{{ $c->ten_lop }}{{ $scheduleSummary ? ' (' . $scheduleSummary . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldSessionLabel }}</label>
                    <select id="add_online_session" name="online_session_id" class="form-control vm-custom-select" disabled>
                        <option value="">-- Chọn lớp và ngày trước --</option>
                    </select>
                </div>
                <div class="vm-form-row">
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldDateLabel }}</label>
                        <x-center.form-date id="modalAddNgay" name="ngay" value="{{ $vaoMuonTodayDate }}" label="{{ $vaoMuonFieldDateLabel }}" />
                    </div>
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldJoinTimeLabel }}</label>
                        <div style="position:relative;display:flex;align-items:center;">
                            <input id="add_gio_vao" type="time" name="gio_vao" class="form-control vm-form-control" style="border-radius:12px;padding-right:36px;height:44px;font-weight:600;color:#1e293b;background:#f8fafc;">
                            <i class="fa fa-clock-o" style="position:absolute;right:14px;color:#64748b;pointer-events:none;font-size:15px;"></i>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldLateMinutesLabel }}</label>
                    <input id="add_muon_phut" type="number" name="muon_phut" class="form-control vm-form-control" value="0" min="0" max="999" readonly style="border-radius:12px">
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldReasonLabel }}</label>
                    <textarea name="ly_do" class="form-control vm-form-control" rows="2" style="border-radius:12px;height:auto !important"></textarea>
                </div>
            </div>
            <div class="vm-modal-footer">
                <button type="button" class="btn btn-default" onclick="document.getElementById('modalAdd').classList.remove('open')" style="border-radius:10px;font-weight:600;padding:8px 18px;">Hủy</button>
                <button type="submit" class="vm-submit-btn" style="margin:0;width:auto;padding:8px 20px;border-radius:10px;">
                    <i class="fa fa-plus"></i> {{ $vaoMuonRecordButtonLabel }}
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modalEdit" class="vm-modal-overlay" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="vm-modal">
        <div class="vm-modal-header">
            <h3>
                <span class="vm-modal-header-icon-badge"><i class="fa fa-pencil"></i></span>
                <span>{{ $vaoMuonEditModalTitle }}</span>
            </h3>
            <button type="button" class="vm-modal-close" onclick="document.getElementById('modalEdit').classList.remove('open')" aria-label="Đóng">&times;</button>
        </div>
        <form id="formEdit" action="" method="POST" class="vm-form-validate" novalidate style="display:flex;flex-direction:column;flex:1;min-height:0">
            @csrf
            <div class="vm-modal-body">
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldTargetLabel }}</label>
                    <select id="edit_doi_tuong" name="{{ $vaoMuonTargetParam }}" class="form-control vm-custom-select">
                        @foreach($vaoMuonTargetOptions as $option)
                            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldEmailOrCodeLabel }}</label>
                    <div class="vm-ss" id="vmSearchablePersonEdit">
                        <input id="edit_email" type="hidden" name="email_or_masv" value="">
                        <button type="button" class="vm-ss-trigger">
                            <span>-- Nhập họ tên hoặc mã SV để tìm --</span>
                        </button>
                        <div class="vm-ss-panel">
                            <div class="vm-ss-search-wrap">
                                <i class="fa fa-search"></i>
                                <input type="text" class="vm-ss-search-input" placeholder="Gõ họ tên, mã SV hoặc email để tìm...">
                            </div>
                            <div class="vm-ss-list"></div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldClassLabel }}</label>
                    <select id="edit_lhp" name="center_lhp_id" class="form-control vm-custom-select">
                        <option value="">-- Chọn lớp học phần --</option>
                        @foreach($classes as $c)
                            @php
                                $lichHocArrEdit = json_decode($c->lich_hoc ?? '[]', true) ?: [];
                                $thuListEdit = collect($lichHocArrEdit)->pluck('thu')->filter()->unique()->values()->implode(',');
                                $scheduleMapEdit = [];
                                $startMapEdit = [];
                                $scheduleSummaryListEdit = [];
                                foreach ($lichHocArrEdit as $slot) {
                                    $t = $slot['thu'] ?? '';
                                    $st = !empty($slot['gio_bat_dau']) ? date('H:i', strtotime($slot['gio_bat_dau'])) : '';
                                    $et = !empty($slot['gio_ket_thuc']) ? date('H:i', strtotime($slot['gio_ket_thuc'])) : '';
                                    if ($t && $st) {
                                        $timeStr = $st . ($et ? ' - ' . $et : '');
                                        $scheduleMapEdit[$t] = $timeStr;
                                        $startMapEdit[$t] = $st;
                                        $scheduleSummaryListEdit[] = $t . ': ' . $timeStr;
                                    }
                                }
                                $scheduleJsonEdit = json_encode($scheduleMapEdit);
                                $startJsonEdit = json_encode($startMapEdit);
                                $scheduleSummaryEdit = implode(', ', array_unique($scheduleSummaryListEdit));
                            @endphp
                            <option value="{{ $c->id }}" data-thu="{{ $thuListEdit }}" data-schedule-json="{{ $scheduleJsonEdit }}" data-start-json="{{ $startJsonEdit }}" data-schedule-summary="{{ $scheduleSummaryEdit }}">{{ $c->ten_lop }}{{ $scheduleSummaryEdit ? ' (' . $scheduleSummaryEdit . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldSessionLabel }}</label>
                    <select id="edit_online_session" name="online_session_id" class="form-control vm-custom-select" disabled>
                        <option value="">-- Chọn lớp và ngày trước --</option>
                    </select>
                </div>
                <div class="vm-form-row">
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldDateLabel }}</label>
                        <x-center.form-date id="edit_ngay" name="ngay" label="{{ $vaoMuonFieldDateLabel }}" />
                    </div>
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldJoinTimeLabel }}</label>
                        <div style="position:relative;display:flex;align-items:center;">
                            <input id="edit_gio_vao" type="time" name="gio_vao" class="form-control vm-form-control" style="border-radius:12px;padding-right:36px;height:44px;font-weight:600;color:#1e293b;background:#f8fafc;">
                            <i class="fa fa-clock-o" style="position:absolute;right:14px;color:#64748b;pointer-events:none;font-size:15px;"></i>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldLateMinutesLabel }}</label>
                    <input id="edit_muon_phut" type="number" name="muon_phut" class="form-control vm-form-control" min="0" max="999" readonly style="border-radius:10px">
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;display:block">{{ $vaoMuonFieldReasonLabel }}</label>
                    <textarea id="edit_ly_do" name="ly_do" class="form-control vm-form-control" rows="2" style="border-radius:10px;height:auto !important"></textarea>
                </div>
            </div>
            <div class="vm-modal-footer">
                <button type="button" class="btn btn-default" onclick="document.getElementById('modalEdit').classList.remove('open')" style="border-radius:10px;font-weight:600;padding:8px 18px;">Hủy</button>
                <button type="submit" class="vm-submit-btn" style="margin:0;width:auto;padding:8px 20px;border-radius:10px;">
                    <i class="fa fa-save"></i> {{ $vaoMuonSaveButtonLabel }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
window.vaoMuonStudents = @json($vaoMuonStudentsOptions ?? []);
window.vaoMuonTeachers = @json($vaoMuonTeachersOptions ?? []);
window.vaoMuonSessionsUrl = @json($vaoMuonSessionsUrl);
window.vaoMuonTodayDate = @json($vaoMuonTodayDate);

let vmPersonAdd = null;
let vmPersonEdit = null;

function closeAllVmSearchablePersons() {
    document.querySelectorAll('.vm-ss.is-open').forEach(function(el) {
        el.classList.remove('is-open');
        const group = el.closest('.form-group');
        if (group) group.classList.remove('has-open-dropdown');
        const modalBody = el.closest('.vm-modal-body');
        if (modalBody) modalBody.classList.remove('has-open-dropdown');
    });
}

function createVmSearchablePerson(config) {
    const container = document.getElementById(config.containerId);
    if (!container) return null;

    const hiddenInput = container.querySelector('input[type="hidden"]');
    const trigger = container.querySelector('.vm-ss-trigger');
    const triggerSpan = trigger.querySelector('span');
    const panel = container.querySelector('.vm-ss-panel');
    const searchInput = container.querySelector('.vm-ss-search-input');
    const listContainer = container.querySelector('.vm-ss-list');

    const targetSelect = document.getElementById(config.targetSelectId);
    const classSelect = document.getElementById(config.classSelectId);

    let currentOptions = [];
    let selectedValue = hiddenInput ? (hiddenInput.value || '') : '';
    let selectedPersonClassIds = null;

    function isStudentTarget() {
        const val = targetSelect ? targetSelect.value : 'hv';
        return val === 'hv' || val === 'hoc_vien' || val === 'student';
    }

    function updateTriggerText() {
        const isStudent = isStudentTarget();
        const defaultPlaceholder = isStudent
            ? '-- Nhập họ tên hoặc mã SV để tìm --'
            : '-- Nhập họ tên hoặc mã GV để tìm --';

        if (!selectedValue) {
            triggerSpan.textContent = defaultPlaceholder;
            return;
        }

        const match = currentOptions.find(o => String(o.value) === String(selectedValue) || (o.email && o.email.toLowerCase() === String(selectedValue).toLowerCase()));
        if (match) {
            triggerSpan.textContent = match.label;
        } else {
            triggerSpan.textContent = selectedValue;
        }
    }

    function renderOptions() {
        const isStudent = isStudentTarget();
        currentOptions = isStudent ? (window.vaoMuonStudents || []) : (window.vaoMuonTeachers || []);

        const defaultPlaceholder = isStudent
            ? '-- Nhập họ tên hoặc mã SV để tìm --'
            : '-- Nhập họ tên hoặc mã GV để tìm --';

        const searchPlaceholder = isStudent
            ? 'Gõ họ tên, mã SV hoặc email để tìm...'
            : 'Gõ họ tên, mã GV hoặc email để tìm...';

        searchInput.placeholder = searchPlaceholder;
        searchInput.value = '';

        listContainer.innerHTML = '';

        const defaultBtn = document.createElement('button');
        defaultBtn.type = 'button';
        defaultBtn.className = 'vm-ss-option' + (!selectedValue ? ' is-selected' : '');
        defaultBtn.setAttribute('data-value', '');
        defaultBtn.setAttribute('data-search', '');
        defaultBtn.textContent = defaultPlaceholder;
        listContainer.appendChild(defaultBtn);

        currentOptions.forEach(opt => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'vm-ss-option' + (String(opt.value) === String(selectedValue) ? ' is-selected' : '');
            btn.setAttribute('data-value', opt.value);
            btn.setAttribute('data-search', opt.search || '');
            btn.setAttribute('data-class-ids', (opt.class_ids || []).join(','));
            btn.textContent = opt.label;
            listContainer.appendChild(btn);
        });

        updateTriggerText();
    }

    function removeVietnameseTones(str) {
        if (!str) return '';
        str = String(str).toLowerCase();
        str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, 'a');
        str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, 'e');
        str = str.replace(/ì|í|ị|ỉ|ĩ/g, 'i');
        str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, 'o');
        str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, 'u');
        str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, 'y');
        str = str.replace(/đ/g, 'd');
        return str;
    }

    function filterOptions() {
        const rawTerm = searchInput.value.trim().toLowerCase();
        const normalizedTerm = removeVietnameseTones(rawTerm);
        let matchCount = 0;

        listContainer.querySelectorAll('.vm-ss-option').forEach(btn => {
            const val = btn.getAttribute('data-value');
            if (!val) {
                btn.classList.toggle('is-hidden', !!rawTerm);
                return;
            }

            const rawSearch = (btn.getAttribute('data-search') || '').toLowerCase();
            const normalizedSearch = removeVietnameseTones(rawSearch);

            const isMatch = !rawTerm || rawSearch.includes(rawTerm) || normalizedSearch.includes(normalizedTerm);

            btn.classList.toggle('is-hidden', !isMatch);
            if (isMatch) {
                matchCount++;
            }
        });

        let emptyEl = listContainer.querySelector('.vm-ss-empty');
        if (matchCount === 0 && rawTerm) {
            if (!emptyEl) {
                emptyEl = document.createElement('div');
                emptyEl.className = 'vm-ss-empty';
                emptyEl.textContent = 'Không tìm thấy kết quả phù hợp';
                listContainer.appendChild(emptyEl);
            }
            emptyEl.style.display = 'block';
        } else if (emptyEl) {
            emptyEl.style.display = 'none';
        }
    }

    trigger.addEventListener('click', function(e) {
        e.preventDefault();
        const isOpen = container.classList.contains('is-open');
        closeAllVmCustomSelects();
        closeAllVmSearchablePersons();

        if (!isOpen) {
            container.classList.add('is-open');
            const group = container.closest('.form-group');
            if (group) group.classList.add('has-open-dropdown');
            const modalBody = container.closest('.vm-modal-body');
            if (modalBody) modalBody.classList.add('has-open-dropdown');
            renderOptions();
            filterOptions();
            searchInput.focus();
            setTimeout(function() {
                container.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }, 60);
        }
    });

    searchInput.addEventListener('input', filterOptions);

    listContainer.addEventListener('click', function(e) {
        const btn = e.target.closest('.vm-ss-option');
        if (!btn) return;

        const val = btn.getAttribute('data-value') || '';
        const classIdsStr = btn.getAttribute('data-class-ids') || '';

        selectedValue = val;
        hiddenInput.value = val;
        if (classIdsStr) {
            const classIds = classIdsStr.split(',').map(s => s.trim()).filter(Boolean);
            selectedPersonClassIds = classIds.length > 0 ? classIds : null;
        } else {
            selectedPersonClassIds = null;
        }

        updateTriggerText();
        container.classList.remove('is-open');

        listContainer.querySelectorAll('.vm-ss-option').forEach(b => {
            b.classList.toggle('is-selected', b.getAttribute('data-value') === val);
        });

        hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
        hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));

        filterLhpOptions(config.classSelectId, selectedPersonClassIds);
    });

    if (targetSelect) {
        targetSelect.addEventListener('change', function() {
            selectedValue = '';
            hiddenInput.value = '';
            selectedPersonClassIds = null;
            renderOptions();
            hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            filterLhpOptions(config.classSelectId, null);
        });
    }

    renderOptions();

    return {
        setValue: function(val, targetType) {
            if (targetType && targetSelect) {
                targetSelect.value = targetType;
                syncVmCustomSelect(targetSelect);
            }
            selectedValue = val || '';
            hiddenInput.value = selectedValue;
            renderOptions();

            const match = currentOptions.find(o => String(o.value) === String(selectedValue) || (o.email && o.email.toLowerCase() === String(selectedValue).toLowerCase()));
            selectedPersonClassIds = match && match.class_ids && match.class_ids.length > 0 ? match.class_ids : null;

            listContainer.querySelectorAll('.vm-ss-option').forEach(b => {
                b.classList.toggle('is-selected', b.getAttribute('data-value') === selectedValue);
            });
        },
        getSelectedClassIds: function() {
            return selectedPersonClassIds;
        },
        reset: function() {
            selectedValue = '';
            hiddenInput.value = '';
            selectedPersonClassIds = null;
            renderOptions();
        }
    };
}

function initVmSearchablePersons() {
    vmPersonAdd = createVmSearchablePerson({
        containerId: 'vmSearchablePersonAdd',
        targetSelectId: 'add_doi_tuong',
        classSelectId: 'add_lhp',
        dateInputId: 'modalAddNgay'
    });

    vmPersonEdit = createVmSearchablePerson({
        containerId: 'vmSearchablePersonEdit',
        targetSelectId: 'edit_doi_tuong',
        classSelectId: 'edit_lhp',
        dateInputId: 'edit_ngay'
    });
}

/**
 * Automatically calculate late minutes based on class schedule start time and actual join time.
 * @param {string} sessionSelectId - online-session select id
 * @param {string} timeInputId - 'add_gio_vao' or 'edit_gio_vao'
 * @param {string} lateMinutesInputId - 'add_muon_phut' or 'edit_muon_phut'
 */
function autoCalculateLateMinutes(sessionSelectId, timeInputId, lateMinutesInputId) {
    const select = document.getElementById(sessionSelectId);
    const timeInput = document.getElementById(timeInputId);
    const lateInput = document.getElementById(lateMinutesInputId);
    if (!select || !timeInput || !lateInput) return;

    const actualTimeStr = timeInput.value ? timeInput.value.trim() : '';
    if (!actualTimeStr) return;

    const opt = select.options[select.selectedIndex];
    if (!opt || !opt.value) return;

    const scheduledStartTimeStr = opt.getAttribute('data-start-time');
    if (!scheduledStartTimeStr) return;

    function timeToMinutes(tStr) {
        const tParts = tStr.split(':');
        if (tParts.length < 2) return null;
        const h = parseInt(tParts[0], 10);
        const m = parseInt(tParts[1], 10);
        if (isNaN(h) || isNaN(m)) return null;
        return h * 60 + m;
    }

    const startMins = timeToMinutes(scheduledStartTimeStr);
    const actualMins = timeToMinutes(actualTimeStr);

    if (startMins !== null && actualMins !== null) {
        const diff = actualMins - startMins;
        const lateMinutes = Math.max(0, diff);
        lateInput.value = lateMinutes;
        lateInput.dispatchEvent(new Event('input', { bubbles: true }));
        lateInput.dispatchEvent(new Event('change', { bubbles: true }));
    }
}

/**
 * Filter the class select to only show classes assigned to the selected person.
 * @param {string} selectId - id of the <select> element (add_lhp / edit_lhp)
 * @param {Array<string|number>|null} [personClassIds] - array of class IDs of selected person
 */
function filterLhpOptions(selectId, personClassIds) {
    const select = document.getElementById(selectId);
    if (!select) return;

    let validClassIds = null;
    if (Array.isArray(personClassIds) && personClassIds.length > 0) {
        validClassIds = personClassIds.map(function(id) { return String(id).trim(); });
    }

    Array.from(select.options).forEach(function(opt) {
        if (!opt.value) {
            opt.style.display = '';
            return;
        }

        let matchPerson = true;
        if (validClassIds !== null) {
            matchPerson = validClassIds.indexOf(String(opt.value)) !== -1;
        }

        opt.style.display = matchPerson ? '' : 'none';
    });

    const currentOpt = select.options[select.selectedIndex];
    if (currentOpt && currentOpt.value && currentOpt.style.display === 'none') {
        select.value = '';
        select.dispatchEvent(new Event('change', { bubbles: true }));
    }

    syncVmCustomSelect(select);
}

function replaceVmSessionOptions(selectId, sessions, selectedId) {
    const select = document.getElementById(selectId);
    if (!select) return;

    select.innerHTML = '';
    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = sessions.length > 0
        ? '-- Chọn buổi học trực tuyến --'
        : '-- Không có buổi học phù hợp --';
    select.appendChild(placeholder);

    sessions.forEach(function(session) {
        const option = document.createElement('option');
        option.value = String(session.value);
        option.textContent = session.label;
        option.setAttribute('data-start-time', session.start_time);
        select.appendChild(option);
    });

    select.disabled = sessions.length === 0;
    select.value = selectedId && sessions.some(function(session) {
        return String(session.value) === String(selectedId);
    }) ? String(selectedId) : '';
    rebuildVmCustomSelect(select);
}

async function loadVaoMuonSessions(classSelectId, dateInputId, sessionSelectId, selectedId) {
    const classSelect = document.getElementById(classSelectId);
    const dateInput = document.getElementById(dateInputId);
    const sessionSelect = document.getElementById(sessionSelectId);
    if (!classSelect || !dateInput || !sessionSelect) return;

    const classId = classSelect.value;
    const date = dateInput.value;
    if (!classId || !date) {
        replaceVmSessionOptions(sessionSelectId, [], '');
        return;
    }

    const requestKey = classId + ':' + date + ':' + Date.now();
    sessionSelect.dataset.requestKey = requestKey;
    sessionSelect.disabled = true;
    replaceVmSessionOptions(sessionSelectId, [], '');
    sessionSelect.options[0].textContent = '-- Đang tải buổi học --';
    rebuildVmCustomSelect(sessionSelect);

    try {
        const params = new URLSearchParams({ center_lhp_id: classId, ngay: date });
        const response = await fetch(window.vaoMuonSessionsUrl + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        });
        if (!response.ok) throw new Error('Unable to load sessions');

        const payload = await response.json();
        if (sessionSelect.dataset.requestKey !== requestKey) return;
        replaceVmSessionOptions(sessionSelectId, payload.sessions || [], selectedId || '');
    } catch (error) {
        if (sessionSelect.dataset.requestKey !== requestKey) return;
        replaceVmSessionOptions(sessionSelectId, [], '');
        sessionSelect.options[0].textContent = '-- Không tải được buổi học --';
        rebuildVmCustomSelect(sessionSelect);
    }
}

function initVmDateClassFilter() {
    const addNgayHidden = document.getElementById('modalAddNgay');
    if (addNgayHidden) {
        addNgayHidden.addEventListener('change', function() {
            const personClassIds = vmPersonAdd ? vmPersonAdd.getSelectedClassIds() : null;
            filterLhpOptions('add_lhp', personClassIds);
            loadVaoMuonSessions('add_lhp', 'modalAddNgay', 'add_online_session');
        });
    }
    const addLhpSelect = document.getElementById('add_lhp');
    if (addLhpSelect) {
        addLhpSelect.addEventListener('change', function() {
            loadVaoMuonSessions('add_lhp', 'modalAddNgay', 'add_online_session');
        });
    }
    const addSessionSelect = document.getElementById('add_online_session');
    if (addSessionSelect) {
        addSessionSelect.addEventListener('change', function() {
            autoCalculateLateMinutes('add_online_session', 'add_gio_vao', 'add_muon_phut');
        });
    }
    const addGioVaoInput = document.getElementById('add_gio_vao');
    if (addGioVaoInput) {
        addGioVaoInput.addEventListener('input', function() {
            autoCalculateLateMinutes('add_online_session', 'add_gio_vao', 'add_muon_phut');
        });
        addGioVaoInput.addEventListener('change', function() {
            autoCalculateLateMinutes('add_online_session', 'add_gio_vao', 'add_muon_phut');
        });
    }

    const editNgayHidden = document.getElementById('edit_ngay');
    if (editNgayHidden) {
        editNgayHidden.addEventListener('change', function() {
            const personClassIds = vmPersonEdit ? vmPersonEdit.getSelectedClassIds() : null;
            filterLhpOptions('edit_lhp', personClassIds);
            loadVaoMuonSessions('edit_lhp', 'edit_ngay', 'edit_online_session');
        });
    }
    const editLhpSelect = document.getElementById('edit_lhp');
    if (editLhpSelect) {
        editLhpSelect.addEventListener('change', function() {
            loadVaoMuonSessions('edit_lhp', 'edit_ngay', 'edit_online_session');
        });
    }
    const editSessionSelect = document.getElementById('edit_online_session');
    if (editSessionSelect) {
        editSessionSelect.addEventListener('change', function() {
            autoCalculateLateMinutes('edit_online_session', 'edit_gio_vao', 'edit_muon_phut');
        });
    }
    const editGioVaoInput = document.getElementById('edit_gio_vao');
    if (editGioVaoInput) {
        editGioVaoInput.addEventListener('input', function() {
            autoCalculateLateMinutes('edit_online_session', 'edit_gio_vao', 'edit_muon_phut');
        });
        editGioVaoInput.addEventListener('change', function() {
            autoCalculateLateMinutes('edit_online_session', 'edit_gio_vao', 'edit_muon_phut');
        });
    }
}

function resetVmFormErrors(form) {
    if (!form) return;
    form.querySelectorAll('.vm-field-error').forEach(function(el) { el.remove(); });
    form.querySelectorAll('.vm-field-invalid').forEach(function(el) { el.classList.remove('vm-field-invalid'); });
}

function openModalAdd() {
    const modal = document.getElementById('modalAdd');
    if (!modal) return;
    const form = modal.querySelector('form');
    if (form) resetVmFormErrors(form);
    if (vmPersonAdd) vmPersonAdd.reset();
    const addNgayHidden = document.getElementById('modalAddNgay');
    if (addNgayHidden && !addNgayHidden.value) {
        addNgayHidden.value = window.vaoMuonTodayDate;
        if (window.CenterFormDate) window.CenterFormDate.sync(addNgayHidden);
    }
    filterLhpOptions('add_lhp', null);
    const addLhpSelect = document.getElementById('add_lhp');
    if (addLhpSelect) {
        addLhpSelect.value = '';
        syncVmCustomSelect(addLhpSelect);
    }
    replaceVmSessionOptions('add_online_session', [], '');
    document.getElementById('add_gio_vao').value = '';
    document.getElementById('add_muon_phut').value = '0';
    modal.classList.add('open');
}

function clearVmFieldError(field) {
    const group = field.closest('.form-group');
    if (!group) return;

    group.querySelectorAll('.vm-field-error').forEach(function(el) { el.remove(); });
    field.classList.remove('vm-field-invalid');

    const csWrapper = field.closest('.vm-cs');
    if (csWrapper) {
        csWrapper.classList.remove('vm-field-invalid');
    }

    const ssWrapper = field.closest('.vm-ss');
    if (ssWrapper) {
        ssWrapper.classList.remove('vm-field-invalid');
    }

    const dateContainer = field.closest('.center-form-date');
    if (dateContainer) {
        const visibleInput = dateContainer.querySelector('.center-form-date-visible');
        if (visibleInput) visibleInput.classList.remove('vm-field-invalid');
    }
}

function showVmFieldError(field, message) {
    clearVmFieldError(field);
    const group = field.closest('.form-group');
    if (!group) return;

    const ssWrapper = field.closest('.vm-ss');
    if (ssWrapper) {
        ssWrapper.classList.add('vm-field-invalid');
    } else {
        const csWrapper = field.closest('.vm-cs');
        if (csWrapper) {
            csWrapper.classList.add('vm-field-invalid');
        } else {
            const dateContainer = field.closest('.center-form-date');
            if (dateContainer) {
                const visibleInput = dateContainer.querySelector('.center-form-date-visible');
                if (visibleInput) {
                    visibleInput.classList.add('vm-field-invalid');
                }
            } else {
                field.classList.add('vm-field-invalid');
            }
        }
    }

    const errDiv = document.createElement('div');
    errDiv.className = 'vm-field-error';
    errDiv.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + message;
    group.appendChild(errDiv);
}

function validateVmField(field) {
    const name = field.name;
    const val = field.value ? field.value.trim() : '';

    if (name === 'email_or_masv') {
        if (!val) {
            showVmFieldError(field, 'Vui lòng chọn học viên hoặc giảng viên.');
            return false;
        }
    } else if (name === 'center_lhp_id') {
        if (!val) {
            showVmFieldError(field, 'Vui lòng chọn lớp học phần.');
            return false;
        }
    } else if (name === 'online_session_id') {
        if (!val) {
            showVmFieldError(field, 'Vui lòng chọn buổi học trực tuyến.');
            return false;
        }
    } else if (name === 'ngay') {
        if (!val) {
            showVmFieldError(field, 'Vui lòng chọn ngày.');
            return false;
        }
    } else if (name === 'gio_vao') {
        if (!val) {
            showVmFieldError(field, 'Vui lòng chọn giờ vào.');
            return false;
        }
    } else if (name === 'muon_phut') {
        if (!val || isNaN(val) || parseInt(val, 10) <= 0) {
            showVmFieldError(field, 'Vui lòng nhập số phút muộn hợp lệ (lớn hơn 0).');
            return false;
        }
    }

    clearVmFieldError(field);
    return true;
}

function initVmFormValidation() {
    document.querySelectorAll('.vm-form-validate').forEach(function(form) {
        const fields = form.querySelectorAll('input[name], select[name], textarea[name]');

        fields.forEach(function(field) {
            const handleLiveValidation = function() {
                const group = field.closest('.form-group');
                if (group && group.querySelector('.vm-field-error')) {
                    validateVmField(field);
                }
            };

            field.addEventListener('input', handleLiveValidation);
            field.addEventListener('keyup', handleLiveValidation);
            field.addEventListener('change', handleLiveValidation);

            const dateContainer = field.closest('.center-form-date');
            if (dateContainer) {
                const visibleInput = dateContainer.querySelector('.center-form-date-visible');
                if (visibleInput) {
                    visibleInput.addEventListener('input', handleLiveValidation);
                    visibleInput.addEventListener('change', handleLiveValidation);
                }
            }
        });

        form.addEventListener('submit', function(e) {
            let isValid = true;
            let firstInvalidField = null;

            fields.forEach(function(field) {
                if (['email_or_masv', 'center_lhp_id', 'online_session_id', 'ngay', 'gio_vao', 'muon_phut'].includes(field.name)) {
                    const fieldValid = validateVmField(field);
                    if (!fieldValid && !firstInvalidField) {
                        firstInvalidField = field;
                        isValid = false;
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
                if (firstInvalidField) {
                    const ssWrapper = firstInvalidField.closest('.vm-ss');
                    if (ssWrapper) {
                        const trigger = ssWrapper.querySelector('.vm-ss-trigger');
                        if (trigger) trigger.focus();
                    } else {
                        const csWrapper = firstInvalidField.closest('.vm-cs');
                        if (csWrapper) {
                            const trigger = csWrapper.querySelector('.vm-cs-trigger');
                            if (trigger) trigger.focus();
                        } else {
                            const dateContainer = firstInvalidField.closest('.center-form-date');
                            if (dateContainer) {
                                const visibleInput = dateContainer.querySelector('.center-form-date-visible');
                                if (visibleInput) visibleInput.focus();
                            } else {
                                firstInvalidField.focus();
                            }
                        }
                    }
                }
            }
        });
    });
}

async function openEdit(id, doi_tuong, email, lhp_id, ngay, gio_vao, muon_phut, ly_do, onlineSessionId) {
    const formEdit = document.getElementById('formEdit');
    resetVmFormErrors(formEdit);
    formEdit.action = '{{ $vaoMuonUpdatePathPrefix }}' + id + '{{ $vaoMuonUpdatePathSuffix }}';
    
    if (vmPersonEdit) {
        vmPersonEdit.setValue(email, doi_tuong);
    } else {
        document.getElementById('edit_doi_tuong').value = doi_tuong;
        document.getElementById('edit_email').value = email;
    }
    
    document.getElementById('edit_lhp').value = lhp_id;
    
    const elNgay = document.getElementById('edit_ngay');
    if (elNgay) {
        elNgay.value = ngay || '';
        if (window.CenterFormDate) window.CenterFormDate.sync(elNgay);
    }

    const personClassIds = vmPersonEdit ? vmPersonEdit.getSelectedClassIds() : null;
    filterLhpOptions('edit_lhp', personClassIds);
    const editLhpSel = document.getElementById('edit_lhp');
    if (editLhpSel && lhp_id) {
        const savedOpt = Array.from(editLhpSel.options).find(function(o) { return o.value === String(lhp_id); });
        if (savedOpt) savedOpt.style.display = '';
        editLhpSel.value = lhp_id;
    }

    document.getElementById('edit_gio_vao').value = gio_vao;
    document.getElementById('edit_muon_phut').value = muon_phut;
    document.getElementById('edit_ly_do').value = ly_do;
    document.getElementById('modalEdit').classList.add('open');
    syncVmCustomSelect(document.getElementById('edit_doi_tuong'));
    syncVmCustomSelect(document.getElementById('edit_lhp'));
    await loadVaoMuonSessions('edit_lhp', 'edit_ngay', 'edit_online_session', onlineSessionId);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAllVmCustomSelects();
        closeAllVmSearchablePersons();
        document.getElementById('modalAdd').classList.remove('open');
        document.getElementById('modalEdit').classList.remove('open');
    }
});

function closeAllVmCustomSelects() {
    document.querySelectorAll('.vm-cs.is-open').forEach(function (wrapper) {
        wrapper.classList.remove('is-open');
        const item = wrapper.closest('.vm-filter-item');

        if (item) {
            item.classList.remove('is-open');
        }
    });
}

function selectedOptionLabel(select) {
    const option = select.options[select.selectedIndex];

    return option ? option.textContent.trim() : '';
}

function syncVmCustomSelect(select) {
    if (!select) {
        return;
    }

    const wrapper = select.closest('.vm-cs');

    if (!wrapper) {
        return;
    }

    const triggerLabel = wrapper.querySelector('.vm-cs-trigger span');
    const trigger = wrapper.querySelector('.vm-cs-trigger');

    if (triggerLabel) {
        triggerLabel.textContent = selectedOptionLabel(select);
    }

    if (trigger) {
        trigger.disabled = select.disabled;
    }

    wrapper.querySelectorAll('.vm-cs-option').forEach(function (button) {
        const val = button.getAttribute('data-value');
        const opt = Array.from(select.options).find(function(o) { return o.value === val; });
        if (opt) {
            button.style.display = opt.style.display;
        }
        button.classList.toggle('is-selected', val === select.value);
    });
}

function rebuildVmCustomSelect(select) {
    if (!select) return;

    const wrapper = select.closest('.vm-cs');
    if (!wrapper) return;

    const panel = wrapper.querySelector('.vm-cs-panel');
    if (!panel) return;

    panel.innerHTML = '';
    Array.from(select.options).forEach(function(option) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'vm-cs-option';
        button.setAttribute('data-value', option.value);
        button.textContent = option.textContent.trim();
        panel.appendChild(button);
    });
    syncVmCustomSelect(select);
}

function initVmCustomSelects(root) {
    const scope = root || document;

    scope.querySelectorAll('select.vm-custom-select').forEach(function (select) {
        if (select.closest('.vm-cs')) {
            syncVmCustomSelect(select);
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'vm-cs';
        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'vm-cs-trigger';
        trigger.innerHTML = '<span></span>';
        wrapper.appendChild(trigger);

        const panel = document.createElement('div');
        panel.className = 'vm-cs-panel';
        wrapper.appendChild(panel);

        rebuildVmCustomSelect(select);

        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            const isOpen = wrapper.classList.contains('is-open');
            closeAllVmCustomSelects();
            closeAllVmSearchablePersons();

            if (!isOpen) {
                wrapper.classList.add('is-open');
                const item = wrapper.closest('.vm-filter-item');
                
                if (item) {
                    item.classList.add('is-open');
                }
            }
        });

        panel.addEventListener('click', function (event) {
            const optionButton = event.target.closest('.vm-cs-option');
            if (!optionButton) {
                return;
            }

            select.value = optionButton.getAttribute('data-value');
            syncVmCustomSelect(select);
            closeAllVmCustomSelects();
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
}

document.addEventListener('click', function (event) {
    if (!event.target.closest('.vm-cs')) {
        closeAllVmCustomSelects();
    }
    if (!event.target.closest('.vm-ss')) {
        closeAllVmSearchablePersons();
    }
});

(function () {
    let rootContainer = document.getElementById('vmPageRoot');
    let filterForm = document.getElementById('vmFilterForm');
    const supportsAjax = !!(rootContainer && filterForm && window.fetch && window.DOMParser);

    function wireAjaxBehaviors() {
        if (window.CenterFormSelect) {
            window.CenterFormSelect.initialize(rootContainer || document);
        }

        if (window.CenterFormDate) {
            window.CenterFormDate.initialize(rootContainer || document);
        }

        initVmCustomSelects(document);
        initVmSearchablePersons();
        initVmFormValidation();
        initVmDateClassFilter();

        const addNgayHidden = document.getElementById('modalAddNgay');
        if (addNgayHidden && addNgayHidden.value) {
            const personClassIds = vmPersonAdd ? vmPersonAdd.getSelectedClassIds() : null;
            filterLhpOptions('add_lhp', personClassIds);
        }

        if (!supportsAjax) {
            return;
        }

        filterForm = document.getElementById('vmFilterForm');
        rootContainer = document.getElementById('vmPageRoot');

        if (!filterForm || !rootContainer) {
            return;
        }

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            submitFilterAjax();
        });

        filterForm.querySelectorAll('select').forEach(function (control) {
            control.addEventListener('change', function () {
                submitFilterAjax();
            });
        });

        const quickTuNgay = document.getElementById('vmTuNgay');
        const quickDenNgay = document.getElementById('vmDenNgay');
        const quickTimeSort = document.getElementById('vmQuickTimeSort');
        const hiddenTuNgay = document.getElementById('vmHiddenTuNgay');
        const hiddenDenNgay = document.getElementById('vmHiddenDenNgay');
        const hiddenDir = document.getElementById('vmHiddenDir');

        if (quickTuNgay && hiddenTuNgay) {
            quickTuNgay.addEventListener('change', function () {
                hiddenTuNgay.value = quickTuNgay.value || '';
                submitFilterAjax();
            });
        }

        if (quickDenNgay && hiddenDenNgay) {
            quickDenNgay.addEventListener('change', function () {
                hiddenDenNgay.value = quickDenNgay.value || '';
                submitFilterAjax();
            });
        }

        if (quickTimeSort && hiddenDir) {
            quickTimeSort.addEventListener('change', function () {
                hiddenDir.value = quickTimeSort.value || 'desc';
                submitFilterAjax();
            });
        }

        const searchInput = filterForm.querySelector('input[name="q"]');
        if (searchInput) {
            let searchTimer = null;
            searchInput.addEventListener('input', function () {
                if (searchTimer) {
                    clearTimeout(searchTimer);
                }
                searchTimer = setTimeout(function () {
                    submitFilterAjax();
                }, 400);
            });
        }

        rootContainer.querySelectorAll('.center-pagination a, .vm-tab, .vm-btn-reset, .center-filter-btn-reset').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                loadVmPage(link.href);
            });
        });
    }

    function submitFilterAjax() {
        if (!filterForm) {
            return;
        }

        const params = new URLSearchParams(new FormData(filterForm));
        loadVmPage(filterForm.getAttribute('action') + '?' + params.toString());
    }

    function executeInlineScripts(container) {
        container.querySelectorAll('script').forEach(function (script) {
            if (!script.textContent) {
                return;
            }

            try {
                new Function(script.textContent)();
            } catch (error) {
                console.error(error);
            }
        });
    }

    function loadVmPage(url) {
        fetch(url, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (response) { return response.text(); })
            .then(function (html) {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const newContainer = doc.getElementById('vmPageRoot');

                if (!newContainer || !rootContainer) {
                    window.location.href = url;
                    return;
                }

                rootContainer.innerHTML = newContainer.innerHTML;
                history.replaceState({}, '', url);
                executeInlineScripts(rootContainer);
                wireAjaxBehaviors();
            })
            .catch(function () {
                window.location.href = url;
            });
    }

    wireAjaxBehaviors();
})();
</script>
@endsection

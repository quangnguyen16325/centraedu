@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.cert-stat-row {
    display: grid;
    gap: 16px;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    margin-bottom: 28px;
}
.cert-stat {
    align-items: center;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    display: flex;
    gap: 16px;
    min-height: 90px;
    min-width: 0;
    padding: 20px 22px;
    transition: all .25s ease;
}
.cert-stat:hover {
    border-color: var(--primary-color);
    box-shadow: 0 10px 30px rgba(var(--primary-rgb), .12);
    transform: translateY(-3px);
}
.cert-stat-icon {
    align-items: center;
    border-radius: 14px;
    display: inline-flex;
    flex: 0 0 48px;
    font-size: 20px;
    height: 48px;
    justify-content: center;
    width: 48px;
}
.cert-stat-icon.red { background: rgba(var(--primary-rgb), .08); color: var(--primary-color); }
.cert-stat-icon.rose { background: #fff1f2; color: #e11d48; }
.cert-stat-icon.amber { background: #fffbeb; color: #d97706; }
.cert-stat-icon.green { background: #ecfdf5; color: #10b981; }
.cert-stat-icon.blue { background: #eff6ff; color: #3b82f6; }
.cert-stat-copy { min-width: 0; }
.cert-stat .num {
    color: #0f172a !important;
    display: block;
    font-size: 24px;
    font-weight: 900;
    line-height: 1.1;
}
.cert-stat .lbl {
    display: block;
    font-size: 11px;
    color: #64748b;
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: .5px;
    font-weight: 700;
}
.cert-filter {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 14px 18px;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
}
.cert-filter-form {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    margin: 0 !important;
    padding: 0 !important;
}
.cert-filter-item {
    flex: 1;
    min-width: 200px;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
}
.cert-filter-item.search-item {
    flex: 1.5;
    min-width: 240px;
}
.cert-filter-btn-group {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    height: 42px !important;
    margin: 0 !important;
    padding: 0 !important;
}
.cert-form-control {
    width: 100%;
    height: 42px !important;
    line-height: normal !important;
    padding: 0 14px !important;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    background-color: #fff;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    margin: 0 !important;
    vertical-align: middle !important;
    outline: none;
}
.cert-filter select.cert-form-control {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 16px;
    padding-right: 36px !important;
}
.cert-form-control:focus {
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
    box-shadow: 0 0 0 3px rgba(203, 213, 225, 0.4) !important;
    outline: none !important;
}
.cert-input-group {
    position: relative;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    height: 42px !important;
    margin: 0 !important;
}
.cert-input-group i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.cert-input-group .cert-form-control {
    padding-left: 36px !important;
}
.cert-btn-filter {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
    color: #fff !important;
    border: none !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    cursor: pointer;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb), 0.2);
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
}
.cert-btn-filter:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb), 0.3);
    color: #fff !important;
}
.cert-btn-reset {
    height: 42px !important;
    line-height: normal !important;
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
}
.cert-btn-reset:hover {
    background: #e2e8f0;
    color: #334155 !important;
    border-color: #cbd5e1 !important;
}
.nt-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    padding: 20px;
    margin-bottom: 16px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}
.nt-item {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 20px;
    margin-bottom: 12px;
    display: flex;
    gap: 14px;
    align-items: center;
    transition: all 0.2s ease-in-out;
    position: relative;
    box-shadow: 0 2px 4px rgba(15, 23, 42, 0.015);
}
.nt-item:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 16px rgba(15, 23, 42, 0.05);
    border-color: var(--primary-light);
}
.nt-item--info { border-left: 3px solid #60a5fa; }
.nt-item--warning { border-left: 3px solid #fbbf24; }
.nt-item--success { border-left: 3px solid #34d399; }
.nt-item--urgent { border-left: 3px solid #fb7185; }
.nt-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 18px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
.nt-icon-info { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
.nt-icon-warning { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
.nt-icon-success { background: #ecfdf5; color: #10b981; border: 1px solid #d1fae5; }
.nt-icon-urgent { background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }
.nt-item-content { flex: 1; min-width: 0; }
.nt-item-head { align-items: flex-start; display: flex; gap: 12px; justify-content: space-between; margin-bottom: 8px; }
.nt-item-title { align-items: center; display: flex; flex-wrap: wrap; gap: 8px; min-width: 0; }
.nt-item-title strong { color: #1e293b; font-size: 15px; line-height: 1.4; }
.nt-item-routing { align-items: center; display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
.nt-delivery { align-items: center; display: flex; flex-wrap: wrap; gap: 5px; }
.nt-delivery-label { color: #64748b; font-size: 10px; font-weight: 800; letter-spacing: .35px; text-transform: uppercase; }
.nt-badge {
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    vertical-align: middle;
    background: #f8fafc;
    color: #64748b;
    border: 1px solid #cbd5e1;
}
.nt-badge-all { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
.nt-badge-all_students { background: #fdf2f8; color: #be185d; border: 1px solid #fbcfe8; }
.nt-badge-hoc_vien { background: #fdf2f8; color: #be185d; border: 1px solid #fbcfe8; }
.nt-badge-class { background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; }
.nt-badge-student { background: #fdf2f8; color: #be185d; border: 1px solid #fbcfe8; }
.nt-badge-all_teachers { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.nt-badge-teacher_single { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.nt-badge-staff { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.nt-badge-all_parents { background: #faf5ff; color: #6b21a8; border: 1px solid #e9d5ff; }
.nt-badge-parent_of_class { background: #faf5ff; color: #6b21a8; border: 1px solid #e9d5ff; }
.nt-badge-parent_of_student { background: #faf5ff; color: #6b21a8; border: 1px solid #e9d5ff; }
.nt-badge-all_companies { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.nt-badge-company_single { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.nt-channel {
    align-items: center;
    border: 1px solid transparent;
    border-radius: 999px;
    display: inline-flex;
    gap: 4px;
    padding: 4px 8px;
    font-size: 10px;
    font-weight: 800;
    line-height: 1;
    white-space: nowrap;
}
.nt-channel-web { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
.nt-channel-email { background: #faf5ff; border-color: #ddd6fe; color: #7c3aed; }
.nt-channel-app { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
.nt-item-content > p { color: #475569; font-size: 13px; line-height: 1.5; margin: 6px 0 10px; }
.nt-item-meta { align-items: center; color: #94a3b8; display: flex; flex-wrap: wrap; font-size: 11.5px; gap: 12px; }

.nt-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, .6);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}
.nt-modal {
    background: #fff;
    border-radius: 18px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    padding: 16px 20px;
    max-width: 620px;
    width: 92%;
    max-height: 95vh;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    animation: ntSlideUp .3s ease;
    border: 1px solid #cbd5e1;
}
.nt-modal-head {
    align-items: center;
    display: flex;
    flex-shrink: 0;
    justify-content: space-between;
    margin-bottom: 14px;
}
.nt-modal-form {
    -webkit-overflow-scrolling: touch;
    flex: 1 1 auto;
    min-height: 0;
    overflow-x: hidden;
    overflow-y: auto;
    overscroll-behavior: contain;
    padding-right: 2px;
}
.nt-confirm-modal {
    border: 0;
    border-radius: 14px;
    max-width: 440px;
    overflow: hidden;
    padding: 0;
}
.nt-confirm-header {
    align-items: center;
    display: flex;
    gap: 10px;
    padding: 18px 20px 12px;
}
.nt-confirm-icon {
    align-items: center;
    background: #fff1f2;
    border-radius: 50%;
    color: #be123c;
    display: inline-flex;
    height: 32px;
    justify-content: center;
    width: 32px;
}
.nt-confirm-header h4 {
    color: #172033;
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}
.nt-confirm-body {
    color: #64748b;
    font-size: 13px;
    line-height: 1.55;
    padding: 0 20px 18px;
}
.nt-confirm-footer {
    align-items: center;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    padding: 12px 20px;
}
.nt-confirm-btn {
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    height: 34px;
    padding: 0 13px;
}
.nt-confirm-cancel { background:#fff; border:1px solid #cbd5e1; color:#475569; }
.nt-confirm-delete { background:var(--primary-color); border:1px solid var(--primary-color); color:#fff; }
.nt-template-modal {
    max-width: 820px;
}
.nt-template-summary {
    color: #64748b;
    font-size: 13px;
    margin: -6px 0 14px;
}
.nt-template-list {
    display: grid;
    gap: 12px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    min-height: 0;
    overflow-y: auto;
    padding: 2px;
}
.nt-template-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    min-width: 0;
    padding: 16px;
}
.nt-template-card-head {
    align-items: flex-start;
    display: flex;
    gap: 10px;
    justify-content: space-between;
    margin-bottom: 10px;
}
.nt-template-card-name {
    color: #0f172a;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.4;
    margin: 0;
}
.nt-template-card-title {
    color: #334155;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.5;
    margin: 0 0 6px;
}
.nt-template-card-content {
    color: #64748b;
    display: -webkit-box;
    font-size: 12px;
    line-height: 1.55;
    margin: 0 0 14px;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
}
.nt-template-card.is-highlighted {
    background: rgba(var(--primary-rgb), .04);
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb), .12);
}
.nt-template-card-target {
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    margin: -6px 0 12px;
}
.nt-template-card-actions {
    align-items: center;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: space-between;
    margin-top: auto;
}
.nt-template-card-manage {
    display: inline-flex;
    gap: 6px;
}
.nt-template-manage-btn {
    align-items: center;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    font-size: 12px;
    font-weight: 600;
    gap: 5px;
    padding: 7px 10px;
}
.nt-template-manage-btn:hover {
    border-color: #94a3b8;
    color: #0f172a;
}
.nt-template-manage-btn.is-danger:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}
.nt-template-head-actions {
    align-items: center;
    display: flex;
    gap: 12px;
}
.nt-template-create-btn {
    align-items: center;
    background: var(--primary-color);
    border: 1px solid var(--primary-color);
    border-radius: 8px;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-size: 13px;
    font-weight: 700;
    gap: 6px;
    padding: 8px 12px;
}
.nt-template-create-btn:hover {
    filter: brightness(1.08);
}
.nt-field-label {
    color: #475569;
    display: block;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .5px;
    margin-bottom: 6px;
    text-transform: uppercase;
}
.nt-required {
    color: #dc2626;
}
.nt-template-form-row {
    display: flex;
    gap: 12px;
    margin-bottom: 8px;
}
.nt-template-form-errors {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 10px;
    color: #b91c1c;
    font-size: 13px;
    margin-bottom: 12px;
    padding: 10px 12px;
}
.nt-template-form-errors ul {
    margin: 6px 0 0;
    padding-left: 18px;
}
.nt-template-form-footer {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 6px;
}
.nt-template-card-use {
    align-items: center;
    background: rgba(var(--primary-rgb), .08);
    border: 1px solid rgba(var(--primary-rgb), .18);
    border-radius: 8px;
    color: var(--primary-color);
    cursor: pointer;
    display: inline-flex;
    font-size: 12px;
    font-weight: 700;
    gap: 6px;
    padding: 8px 11px;
}
.nt-template-card-use:hover {
    background: var(--primary-color);
    color: #fff;
}
.nt-template-empty {
    color: #94a3b8;
    grid-column: 1 / -1;
    padding: 36px 20px;
    text-align: center;
}
.nt-template-type-info { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
.nt-template-type-warning { background: #fffbeb; border-color: #fde68a; color: #b45309; }
.nt-template-type-success { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
.nt-template-type-urgent { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
@keyframes ntSlideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: none; }
}
.tg-section { margin-bottom: 8px; }
.tg-label {
    font-size: 10px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: .8px;
    padding: 6px 0 4px;
    border-top: 1px solid #e2e8f0;
    margin-top: 10px;
}
.tg-label:first-of-type { border-top: none; margin-top: 0; }
.tg-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13.5px;
    font-weight: 500;
    color: #334155;
    transition: all 0.15s ease;
}
.tg-option:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.tg-option input[type=radio] {
    accent-color: var(--primary-color);
    width: 16px;
    height: 16px;
}
.tg-sub {
    margin-left: 26px;
    margin-top: 6px;
    margin-bottom: 8px;
    display: none;
    animation: tgFadeIn 0.2s ease-in-out;
}
.tg-sub.show { display: block; }
.recipient-search {
    position: relative;
    margin-top: 8px;
}
.recipient-search-input-wrap {
    position: relative;
}
.recipient-search-input-wrap .form-control {
    padding-right: 42px !important;
}
.recipient-search-clear {
    position: absolute;
    top: 50%;
    right: 8px;
    width: 26px;
    height: 26px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #f1f5f9;
    color: #64748b;
    cursor: pointer;
    transform: translateY(-50%);
}
.recipient-search-clear:hover {
    background: #e2e8f0;
    color: #334155;
}
.recipient-search-results {
    position: absolute;
    z-index: 4;
    top: calc(100% + 4px);
    right: 0;
    left: 0;
    display: none;
    max-height: 220px;
    overflow-y: auto;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 10px 24px rgba(15, 23, 42, .14);
}
.recipient-search-results.show {
    display: block;
}
.recipient-search-option,
.recipient-search-empty {
    width: 100%;
    padding: 9px 12px;
    border: 0;
    border-bottom: 1px solid #e2e8f0;
    background: #fff;
    color: #334155;
    font-size: 13px;
    line-height: 1.4;
    text-align: left;
}
.recipient-search-option {
    cursor: pointer;
}
.recipient-search-option:hover,
.recipient-search-option:focus {
    background: #f8fafc;
    color: var(--primary-dark);
    outline: none;
}
.recipient-search-empty {
    color: #64748b;
    cursor: default;
}
.recipient-search-results > :last-child {
    border-bottom: 0;
}
@keyframes tgFadeIn {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: translateY(0); }
}
.ch-row { display: flex; gap: 12px; flex-wrap: wrap; }
.ch-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    background: #f8fafc;
    transition: all 0.2s ease;
    user-select: none;
}
.ch-item:hover {
    border-color: var(--primary-light);
    background: #f1f5f9;
}
.ch-item.active {
    border-color: var(--primary-color);
    background: rgba(var(--primary-rgb), 0.08);
    color: var(--primary-dark);
    box-shadow: 0 2px 6px rgba(var(--primary-rgb), 0.08);
}
.ch-item input { display: none; }
.email-template-picker {
    background: #f8fafc;
    border: 1px solid #dbe4ef;
    border-radius: 12px;
    display: none;
    margin-top: 10px;
    padding: 11px 13px;
}
.email-template-picker.is-visible { display: block; }
.email-template-picker-head {
    align-items: center;
    display: flex;
    gap: 8px;
    justify-content: space-between;
    margin-bottom: 7px;
}
.email-template-picker-head label { margin: 0 !important; }
.email-template-picker-head a { color: var(--primary-color); font-size: 11px; font-weight: 700; }
.email-template-picker-help { color: #64748b; display: block; font-size: 11px; margin-top: 6px; }
.popup-option {
    background: linear-gradient(135deg, #fff7ed, #fff);
    border: 1px solid #fed7aa;
    border-radius: 12px;
    margin-top: 10px;
    padding: 11px 13px;
}
.popup-option-main {
    align-items: center;
    cursor: pointer;
    display: flex;
    gap: 11px;
    margin: 0 !important;
}
.popup-option-main input { height: 17px; margin: 0; width: 17px; }
.popup-option-icon {
    align-items: center;
    background: #ffedd5;
    border-radius: 9px;
    color: #c2410c;
    display: inline-flex;
    flex: 0 0 34px;
    height: 34px;
    justify-content: center;
}
.popup-option-copy { display: flex; flex: 1; flex-direction: column; gap: 2px; }
.popup-option-copy strong { color: #7c2d12; font-size: 13px; }
.popup-option-copy small { color: #9a3412; font-size: 11px; font-weight: 500; }
.popup-schedule {
    border-top: 1px dashed #fdba74;
    display: none;
    gap: 10px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin-top: 10px;
    padding-top: 10px;
}
.popup-schedule.is-visible { display: grid; }
.popup-schedule .form-group { margin: 0 !important; }
.popup-schedule .form-control { font-size: 12px !important; }
.nt-popup-badge {
    align-items: center;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 20px;
    color: #c2410c;
    display: inline-flex;
    font-size: 10px;
    font-weight: 800;
    gap: 5px;
    padding: 4px 8px;
}
.preview-badge {
    background: rgba(var(--primary-rgb), 0.03);
    border: 1px solid rgba(var(--primary-rgb), 0.15);
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: var(--primary-dark);
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 16px;
    transition: all 0.3s;
    font-weight: 600;
}
.preview-badge.loading { opacity: .5; }

.nt-btn-delete {
    width: 28px !important;
    height: 28px !important;
    padding: 0 !important;
    border-radius: 6px !important;
    background: #fef2f2 !important;
    color: #ef4444 !important;
    border: 1px solid #fecaca !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease !important;
    cursor: pointer;
}
.nt-btn-delete:hover {
    background: #fee2e2 !important;
    color: #b91c1c !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.1) !important;
}

.nt-modal .form-control {
    background: #fff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 12px !important;
    color: #334155 !important;
    font-family: Inter, sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    height: 42px !important;
    padding: 0 14px !important;
    transition: all 0.2s ease-in-out;
}
.nt-modal textarea.form-control {
    height: auto !important;
    min-height: 96px;
    padding: 12px 14px !important;
}
.nt-modal label {
    color: #475569 !important;
    font-family: Inter, sans-serif !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    margin-bottom: 6px !important;
    text-transform: none !important;
}
.nt-modal .form-control:focus,
.nt-modal input:focus,
.nt-modal textarea:focus,
.nt-modal select:focus {
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
    box-shadow: 0 0 0 3px rgba(203, 213, 225, 0.4) !important;
    outline: none !important;
}

.nt-modal, .nt-modal *, .nt-modal div {
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 transparent !important;
}
.nt-modal::-webkit-scrollbar, .nt-modal *::-webkit-scrollbar {
    width: 6px !important;
    height: 6px !important;
}
.nt-modal::-webkit-scrollbar-track, .nt-modal *::-webkit-scrollbar-track {
    background: transparent !important;
}
.nt-modal::-webkit-scrollbar-thumb, .nt-modal *::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 6px !important;
}
.nt-modal::-webkit-scrollbar-thumb:hover, .nt-modal *::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}
@media (max-width: 767px) {
    .cert-stat-row {
        gap: 12px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        margin-bottom: 20px;
    }
    .cert-stat {
        padding: 16px;
    }
    .cert-filter {
        padding: 14px;
    }
    .cert-filter-form {
        align-items: stretch !important;
        flex-direction: column;
    }
    .cert-filter-item,
    .cert-filter-item.search-item,
    .cert-filter-btn-group {
        min-width: 0 !important;
        width: 100%;
    }
    .cert-filter-btn-group {
        align-items: stretch !important;
        flex-direction: row;
        height: auto !important;
    }
    .cert-btn-filter,
    .cert-btn-reset {
        flex: 1 1 0;
        justify-content: center;
        min-width: 0;
        width: auto;
    }
    .nt-item {
        align-items: flex-start;
        border-radius: 16px;
        box-shadow: 0 5px 14px rgba(15, 23, 42, .04);
        flex-direction: row;
        gap: 12px;
        padding: 14px;
    }
    .nt-item .nt-icon {
        flex: 0 0 40px;
        height: 40px;
        margin-top: 1px;
        width: 40px;
    }
    .nt-item-content {
        min-width: 0;
        width: auto;
    }
    .nt-item-head {
        align-items: flex-start;
        margin: 0 0 8px;
    }
    .nt-item-title {
        gap: 6px;
    }
    .nt-item-title strong {
        font-size: 14px;
    }
    .nt-item-routing {
        align-items: center;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 10px;
        gap: 6px;
        justify-content: space-between;
        margin-bottom: 8px;
        padding: 6px 8px;
    }
    .nt-delivery {
        gap: 4px;
        justify-content: flex-start;
    }
    .nt-delivery-label {
        display: none;
    }
    .nt-channel {
        font-size: 9px;
        padding: 4px 6px;
    }
    .nt-btn-delete {
        flex: 0 0 28px;
    }
    .popup-schedule { grid-template-columns: 1fr; }
    .nt-item-content > p {
        font-size: 12px;
        line-height: 1.55;
        margin: 10px 0;
    }
    .nt-item-meta {
        border-top: 1px solid #f1f5f9;
        font-size: 10.5px;
        gap: 6px;
        line-height: 1.5;
        padding-top: 8px;
    }
    .nt-modal-overlay {
        align-items: flex-start;
        height: 100dvh;
        max-height: 100dvh;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding: 12px;
    }
    .nt-modal {
        margin: 0 auto;
        max-height: calc(100dvh - 24px);
        max-width: 100%;
        width: 100%;
    }
    .nt-modal-form {
        touch-action: pan-y;
    }
    .nt-modal form > div[style*="display: flex"] {
        flex-direction: column !important;
    }
    .nt-template-list {
        grid-template-columns: 1fr;
    }
    .nt-template-form-row {
        flex-direction: column;
    }
    .nt-template-create-btn {
        font-size: 12px;
        padding: 7px 10px;
    }
}
@media (max-width: 480px) {
    .cert-stat-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Gửi thông báo"
        description="Gửi thông báo đến học viên, giáo viên, phụ huynh và nội bộ."
        icon="fa-bell"
    >
        <x-slot name="actions">
            <a href="/admincp/center/phu-huynh" class="center-page-header-btn">
                <i class="fa fa-users" aria-hidden="true"></i>
                <span>Phụ huynh</span>
            </a>
            <button type="button" class="center-page-header-btn" onclick="openNotificationTemplateModal()">
                <i class="fa fa-file-text-o" aria-hidden="true"></i>
                <span>Mẫu thông báo</span>
            </button>
            <button type="button" class="center-page-header-btn" onclick="document.getElementById('sendModal').style.display='flex'; document.body.style.overflow='hidden';">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Gửi thông báo</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <div class="cert-stat-row">
        <div class="cert-stat">
            <span class="cert-stat-icon red"><i class="fa fa-bell"></i></span>
            <span class="cert-stat-copy"><strong class="num">{{ $stats['total'] }}</strong><span class="lbl">Tổng TB</span></span>
        </div>
        <div class="cert-stat">
            <span class="cert-stat-icon rose"><i class="fa fa-exclamation"></i></span>
            <span class="cert-stat-copy"><strong class="num">{{ $stats['urgent'] }}</strong><span class="lbl">Khẩn cấp</span></span>
        </div>
        <div class="cert-stat">
            <span class="cert-stat-icon amber"><i class="fa fa-exclamation-triangle"></i></span>
            <span class="cert-stat-copy"><strong class="num">{{ $stats['warning'] }}</strong><span class="lbl">Cảnh báo</span></span>
        </div>
        <div class="cert-stat">
            <span class="cert-stat-icon green"><i class="fa fa-envelope-o"></i></span>
            <span class="cert-stat-copy"><strong class="num">{{ $stats['email_sent'] }}</strong><span class="lbl">Email</span></span>
        </div>
        <div class="cert-stat">
            <span class="cert-stat-icon blue"><i class="fa fa-mobile"></i></span>
            <span class="cert-stat-copy"><strong class="num">{{ $stats['app_push_sent'] ?? 0 }}</strong><span class="lbl">App</span></span>
        </div>
    </div>

    <div class="cert-filter">
        <form method="GET" action="{{ route('ad.center.notification.index') }}" class="cert-filter-form" id="notificationFilterForm">
            <div class="cert-filter-item search-item">
                <div class="cert-input-group">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="cert-form-control" placeholder="Tìm theo tiêu đề, nội dung...">
                </div>
            </div>

            <div class="cert-filter-item">
                <x-center.form-select
                    id="filter_target"
                    name="target"
                    :options="$targetSelectOptions"
                    :selected="$filters['target'] ?? ''"
                    placeholder="Tất cả đối tượng"
                />
            </div>

            <div class="cert-filter-btn-group">
                <button type="submit" class="cert-btn-filter"><i class="fa fa-filter"></i> Lọc</button>
                <a href="/admincp/center/thong-bao" class="cert-btn-reset"><i class="fa fa-refresh"></i> Đặt lại</a>
            </div>
        </form>
    </div>

    <div id="notificationResults" style="margin-top: 10px;">
        @if($notifications->isEmpty())
        <div style="text-align:center;padding:40px;color:#94a3b8;background:#fff;border-radius:14px;border:1px solid #cbd5e1;">
            <i class="fa fa-bell-slash-o" style="font-size:48px;display:block;margin-bottom:12px;color:#93c5fd"></i>
            Chưa có thông báo nào
        </div>
        @else
        @foreach($notifications as $n)
        <div class="nt-item nt-item--{{ $n->loai ?? 'info' }}">
            <div class="nt-icon nt-icon-{{ $n->loai ?? 'info' }}">
                @if(($n->loai ?? 'info') === 'info') <i class="fa fa-info-circle"></i>
                @elseif($n->loai === 'warning') <i class="fa fa-exclamation-triangle"></i>
                @elseif($n->loai === 'success') <i class="fa fa-check"></i>
                @else <i class="fa fa-exclamation"></i>
                @endif
            </div>

            <div class="nt-item-content">
                <div class="nt-item-head">
                    <div class="nt-item-title">
                        <strong>{{ $n->title }}</strong>
                        @if($n->show_as_popup)
                            <span class="nt-popup-badge"><i class="fa fa-window-restore"></i> Popup</span>
                        @endif
                    </div>
                    <button type="button" class="nt-btn-delete" onclick="openNotificationDeleteModal({{ $n->id }})" title="Xóa thông báo"><i class="fa fa-trash-o"></i></button>
                </div>
                <div class="nt-item-routing">
                    <span class="nt-badge nt-badge-{{ $n->target }}">
                        @switch($n->target)
                            @case('all') 📢 Broadcast @break
                            @case('all_students') 🎓 Tất cả HV @break
                            @case('hoc_vien') 🎓 Học viên @break
                            @case('class') 🏫 Lớp @break
                            @case('student') 👤 Cá nhân @break
                            @case('all_teachers') 👨‍🏫 Giáo viên @break
                            @case('teacher_single') 👤 GV @break
                            @case('staff') 🏢 Staff @break
                            @case('all_parents') 👨‍👩‍👦 PH @break
                            @case('parent_of_class') 👪 PH lớp @break
                            @case('parent_of_student') 👤 PH cá nhân @break
                            @case('all_companies') 🏭 Doanh nghiệp @break
                            @case('company_single') 🏭 DN cụ thể @break
                            @default 📢 {{ $n->target }}
                        @endswitch
                    </span>
                    <div class="nt-delivery">
                        <span class="nt-delivery-label">Kênh gửi</span>
                        @if($n->has_web_channel)<span class="nt-channel nt-channel-web" title="Hiển thị trên Web"><i class="fa fa-globe"></i> Web</span>@endif
                        @if($n->has_email_channel)<span class="nt-channel nt-channel-email" title="Gửi qua Email"><i class="fa fa-envelope-o"></i> Email</span>@endif
                        @if($n->has_app_channel)<span class="nt-channel nt-channel-app" title="Gửi App Push"><i class="fa fa-mobile"></i> App</span>@endif
                        @if($n->email_template_name)
                            <span class="nt-channel nt-channel-email" title="Mẫu Email đã sử dụng"><i class="fa fa-file-text-o"></i> {{ $n->email_template_name }}</span>
                        @endif
                    </div>
                </div>

                @if($n->content)
                    <p style="overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">{{ $n->content }}</p>
                @endif

                <div class="nt-item-meta">
                    <span><i class="fa fa-clock-o"></i> {{ $n->created_at_human }}</span>
                    <span>· <i class="fa fa-user"></i> Người gửi: <strong>{{ $n->sent_by ?? 'System' }}</strong></span>
                    @if(($n->email_sent_count ?? 0) > 0)<span>· 📧 <strong>{{ $n->email_sent_count }}</strong> đã gửi</span>@endif
                    @if(($n->app_push_sent_count ?? 0) > 0)<span>· 📱 <strong>{{ $n->app_push_sent_count }}</strong> đã gửi</span>@endif
                </div>
            </div>
        </div>
        @endforeach
        @if(!$notifications->isEmpty())
            <div style="margin-top: 20px;">
                @include('center.partials.center_pagination', ['paginator' => $notifications, 'itemLabel' => 'thông báo'])
            </div>
        @endif
        @endif
    </div>
</div>

<div id="notificationDeleteModal" class="nt-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="notificationDeleteTitle">
    <div class="nt-modal nt-confirm-modal">
        <div class="nt-confirm-header">
            <span class="nt-confirm-icon"><i class="fa fa-trash"></i></span>
            <h4 id="notificationDeleteTitle">Xác nhận xóa thông báo</h4>
        </div>
        <form id="notificationDeleteForm" method="POST" action="">
            @csrf
            <div class="nt-confirm-body">Thông báo sẽ bị xóa. Hành động này không thể hoàn tác.</div>
            <div class="nt-confirm-footer">
                <button type="button" class="nt-confirm-btn nt-confirm-cancel" onclick="closeNotificationDeleteModal()">Hủy</button>
                <button type="submit" class="nt-confirm-btn nt-confirm-delete">Xóa thông báo</button>
            </div>
        </form>
    </div>
</div>

<div id="notificationTemplateModal" class="nt-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="notificationTemplateTitle" onclick="if(event.target===this){closeNotificationTemplateModal();}">
    <div class="nt-modal nt-template-modal">
        <div class="nt-modal-head">
            <h4 id="notificationTemplateTitle" style="margin:0;font-weight:700"><i class="fa fa-file-text-o" style="color:var(--primary-color)"></i> Mẫu thông báo</h4>
            <div class="nt-template-head-actions">
                <button type="button" class="nt-template-create-btn" onclick="openNotificationTemplateForm('')">
                    <i class="fa fa-plus"></i> Tạo mẫu mới
                </button>
                <button type="button" onclick="closeNotificationTemplateModal()" aria-label="Đóng danh sách mẫu" style="background:none;border:none;font-size:26px;cursor:pointer;color:#94a3b8;line-height:1">&times;</button>
            </div>
        </div>
        @php
            $targetLabels = array_column($targetModalOptions, 'label', 'value');
        @endphp
        <p class="nt-template-summary">Danh sách {{ count($templates) }} mẫu. Bấm "Sử dụng mẫu" để điền nhanh vào form gửi, hoặc "Sửa" để cập nhật nội dung mẫu.</p>
        <div class="nt-template-list">
            @forelse($templates as $template)
                <article class="nt-template-card {{ $templateHighlightId === $template['id'] ? 'is-highlighted' : '' }}" data-template-card-id="{{ $template['id'] }}">
                    <div class="nt-template-card-head">
                        <h5 class="nt-template-card-name">{{ $template['name'] }}</h5>
                        <span class="nt-channel nt-template-type-{{ $template['loai'] }}">
                            {{ $typeLabels[$template['loai']] ?? $template['loai'] }}
                        </span>
                    </div>
                    <p class="nt-template-card-title">{{ $template['title'] }}</p>
                    <p class="nt-template-card-content">{{ $template['content'] }}</p>
                    @if(!empty($template['default_target']))
                        <p class="nt-template-card-target">Đối tượng mặc định: {{ $targetLabels[$template['default_target']] ?? $template['default_target'] }}</p>
                    @endif
                    <div class="nt-template-card-actions">
                        <button type="button" class="nt-template-card-use" data-template-id="{{ $template['id'] }}" onclick="useNotificationTemplate(this.dataset.templateId)">
                            <i class="fa fa-check"></i> Sử dụng mẫu
                        </button>
                        <div class="nt-template-card-manage">
                            <button type="button" class="nt-template-manage-btn" data-template-id="{{ $template['id'] }}" onclick="openNotificationTemplateForm(this.dataset.templateId)" aria-label="Sửa mẫu {{ $template['name'] }}">
                                <i class="fa fa-pencil"></i> Sửa
                            </button>
                            <button type="button" class="nt-template-manage-btn is-danger" data-template-id="{{ $template['id'] }}" onclick="openNotificationTemplateDelete(this.dataset.templateId)" aria-label="Xóa mẫu {{ $template['name'] }}">
                                <i class="fa fa-trash"></i> Xóa
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="nt-template-empty">
                    <i class="fa fa-file-text-o" style="display:block;font-size:36px;margin-bottom:10px"></i>
                    <p style="margin:0 0 14px">Chưa có mẫu thông báo nào.</p>
                    <button type="button" class="nt-template-create-btn" onclick="openNotificationTemplateForm('')">
                        <i class="fa fa-plus"></i> Tạo mẫu đầu tiên
                    </button>
                </div>
            @endforelse
        </div>
    </div>
</div>

@php
    $templateErrors = $errors->getBag($templateErrorBag);
@endphp
<div id="notificationTemplateFormModal" class="nt-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="notificationTemplateFormTitle" onclick="if(event.target===this){closeNotificationTemplateForm();}">
    <div class="nt-modal">
        <div class="nt-modal-head">
            <h4 id="notificationTemplateFormTitle" style="margin:0;font-weight:700"><i class="fa fa-pencil-square-o" style="color:var(--primary-color)"></i> <span id="notificationTemplateFormHeading">Tạo mẫu thông báo</span></h4>
            <button type="button" onclick="closeNotificationTemplateForm()" aria-label="Đóng form mẫu" style="background:none;border:none;font-size:26px;cursor:pointer;color:#94a3b8;line-height:1">&times;</button>
        </div>
        <form id="notificationTemplateForm" method="POST" action="{{ route('ad.center.notification.template.store') }}" class="nt-modal-form">
            @csrf
            <input type="hidden" name="template_form_id" id="notificationTemplateFormId" value="{{ old('template_form_id') }}">
            <div class="nt-template-form-errors" id="notificationTemplateFormErrors" role="alert" @if(!$templateErrors->any()) hidden @endif>
                <strong><i class="fa fa-exclamation-circle"></i> Vui lòng kiểm tra lại:</strong>
                <ul>
                    @foreach($templateErrors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="form-group" style="margin-bottom: 8px;">
                <label class="nt-field-label" for="notificationTemplateName">Tên mẫu <span class="nt-required">*</span></label>
                <input type="text" name="template_name" id="notificationTemplateName" class="form-control" maxlength="{{ $templateNameMaxLength }}" value="{{ old('template_name') }}" placeholder="VD: Nhắc lịch thi giữa kỳ" required>
            </div>
            <div class="nt-template-form-row">
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label class="nt-field-label">Loại <span class="nt-required">*</span></label>
                    <x-center.form-select
                        id="notificationTemplateLoai"
                        name="template_loai"
                        :options="$typeSelectOptions"
                        :selected="old('template_loai', 'info')"
                    />
                </div>
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label class="nt-field-label">Đối tượng nhận mặc định</label>
                    <x-center.form-select
                        id="notificationTemplateTarget"
                        name="template_default_target"
                        :options="$targetModalOptions"
                        :selected="old('template_default_target', '')"
                        placeholder="Không đặt mặc định"
                    />
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 8px;">
                <label class="nt-field-label" for="notificationTemplateTitleInput">Tiêu đề <span class="nt-required">*</span></label>
                <input type="text" name="template_title" id="notificationTemplateTitleInput" class="form-control" maxlength="{{ $templateTitleMaxLength }}" value="{{ old('template_title') }}" placeholder="VD: Thông báo lịch thi giữa kỳ" required>
            </div>
            <div class="form-group" style="margin-bottom: 8px;">
                <label class="nt-field-label" for="notificationTemplateContent">Nội dung <span class="nt-required">*</span></label>
                <textarea name="template_content" id="notificationTemplateContent" class="form-control" rows="5" maxlength="{{ $templateContentMaxLength }}" placeholder="Nội dung sẽ được điền sẵn khi chọn mẫu..." required>{{ old('template_content') }}</textarea>
            </div>
            <div class="nt-template-form-footer">
                <button type="button" class="nt-confirm-btn nt-confirm-cancel" onclick="closeNotificationTemplateForm()">Hủy</button>
                <button type="submit" class="nt-confirm-btn nt-confirm-delete"><i class="fa fa-save"></i> <span id="notificationTemplateSubmitLabel">Tạo mẫu</span></button>
            </div>
        </form>
    </div>
</div>

<div id="notificationTemplateDeleteModal" class="nt-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="notificationTemplateDeleteTitle" onclick="if(event.target===this){closeNotificationTemplateDelete();}">
    <div class="nt-modal nt-confirm-modal">
        <div class="nt-confirm-header">
            <span class="nt-confirm-icon"><i class="fa fa-trash"></i></span>
            <h4 id="notificationTemplateDeleteTitle">Xác nhận xóa mẫu</h4>
        </div>
        <form id="notificationTemplateDeleteForm" method="POST" action="">
            @csrf
            <div class="nt-confirm-body">Mẫu "<strong id="notificationTemplateDeleteName"></strong>" sẽ bị xóa. Các thông báo đã gửi trước đó không bị ảnh hưởng.</div>
            <div class="nt-confirm-footer">
                <button type="button" class="nt-confirm-btn nt-confirm-cancel" onclick="closeNotificationTemplateDelete()">Hủy</button>
                <button type="submit" class="nt-confirm-btn nt-confirm-delete">Xóa mẫu</button>
            </div>
        </form>
    </div>
</div>

<div id="sendModal" class="nt-modal-overlay" onclick="if(event.target===this){this.style.display='none'; document.body.style.overflow='';}">
<div class="nt-modal">
    <div class="nt-modal-head">
        <h4 style="margin:0;font-weight:700"><i class="fa fa-paper-plane" style="color:var(--primary-color)"></i> Gửi thông báo mới</h4>
        <button onclick="document.getElementById('sendModal').style.display='none'; document.body.style.overflow='';" style="background:none;border:none;font-size:26px;cursor:pointer;color:#94a3b8;line-height:1;transition:color 0.2s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#94a3b8'">&times;</button>
    </div>
    <form action="/admincp/center/thong-bao/gui" method="POST" id="sendForm" class="nt-modal-form">
        @csrf
        @php
            $templateSelectOptions = array_map(function($template) {
                return ['value' => (string)$template['id'], 'label' => $template['name']];
            }, $templates);
        @endphp
        <div style="display: flex; gap: 12px; margin-bottom: 8px;">
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label style="font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Mẫu thông báo</label>
                <x-center.form-select
                    id="notificationTemplate"
                    name="template_id"
                    :options="$templateSelectOptions"
                    placeholder="— Tự nhập nội dung —"
                />
            </div>
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label style="font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Loại</label>
                <x-center.form-select
                    id="notificationLoai"
                    name="loai"
                    :options="$typeSelectOptions"
                    selected="info"
                />
            </div>
        </div>
        
        <div class="form-group" style="margin-bottom: 8px;">
            <label style="font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px">Tiêu đề</label>
            <input type="text" name="title" id="notificationTitle" class="form-control" placeholder="VD: Lịch thi cuối kỳ..." required>
        </div>
        <div class="form-group" style="margin-bottom: 8px;">
            <label style="font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px">Nội dung</label>
            <textarea name="content" id="notificationContent" class="form-control" rows="2" placeholder="Chi tiết thông báo..."></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 8px;">
            <label style="font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px">Hình thức gửi</label>
            <div class="ch-row" style="gap: 8px;">
                <label class="ch-item active" style="padding: 6px 12px; font-size: 12px;"><input type="checkbox" name="channel_web" value="1" checked onchange="toggleCh(this)"> 🌐 Web</label>
                <label class="ch-item" style="padding: 6px 12px; font-size: 12px;"><input type="checkbox" name="channel_email" value="1" id="channelEmail" onchange="toggleCh(this)"> 📧 Email</label>
                <label class="ch-item" style="padding: 6px 12px; font-size: 12px;"><input type="checkbox" name="channel_app" value="1" onchange="toggleCh(this)"> 📱 App</label>
            </div>
            <div class="email-template-picker" id="emailTemplatePicker">
                <div class="email-template-picker-head">
                    <label for="notificationEmailTemplate">Mẫu Email đang dùng <span style="color:#dc2626">*</span></label>
                    <a href="{{ route('ad.center.email_template.index') }}" target="_blank" rel="noopener">Quản lý mẫu <i class="fa fa-external-link"></i></a>
                </div>
                <x-center.form-select
                    id="notificationEmailTemplate"
                    name="email_template_id"
                    :options="$emailTemplateOptions"
                    placeholder="Chọn mẫu Email"
                />
                @if(empty($emailTemplateOptions))
                    <small class="email-template-picker-help" style="color:#dc2626;">Chưa có mẫu đang hoạt động. Vui lòng tạo hoặc kích hoạt mẫu Email trước.</small>
                @else
                    <small class="email-template-picker-help">Nội dung Email được lấy từ mẫu trong Vận hành; tiêu đề và nội dung thông báo bên trên sẽ được gợi ý tự động.</small>
                @endif
            </div>
            <div class="popup-option">
                <label class="popup-option-main" for="showAsPopup">
                    <input type="checkbox" name="show_as_popup" value="1" id="showAsPopup">
                    <span class="popup-option-icon"><i class="fa fa-window-restore"></i></span>
                    <span class="popup-option-copy">
                        <strong>Hiển thị dạng popup ưu tiên</strong>
                        <small>Tự bật trên màn hình của đối tượng đã chọn; kênh Web sẽ được bật tự động.</small>
                    </span>
                </label>
                <div class="popup-schedule" id="popupSchedule">
                    <div class="form-group">
                        <label for="popupStartsAt">Bắt đầu hiển thị</label>
                        <input
                            type="datetime-local"
                            name="popup_starts_at"
                            id="popupStartsAt"
                            class="form-control"
                            value="{{ now()->format('Y-m-d\TH:i') }}"
                        >
                    </div>
                    <div class="form-group">
                        <label for="popupEndsAt">Kết thúc (không bắt buộc)</label>
                        <input type="datetime-local" name="popup_ends_at" id="popupEndsAt" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 8px;">
            <label style="font-weight:600;font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Đối tượng nhận</label>
            <x-center.form-select
                id="targetSelect"
                name="target"
                :options="$targetModalOptions"
                selected="all_students"
            />
            <small style="color:#64748b;display:block;font-size:11px;margin-top:5px;">
                Chọn “Tất cả (HV + GV + Staff + PH)” khi cần phát popup trên toàn hệ thống.
            </small>
            
            <div class="tg-sub" id="sub_class">
                <div class="recipient-search" data-recipient-search data-type="class">
                    <input type="hidden" name="center_lhp_id">
                    <div class="recipient-search-input-wrap">
                        <input type="search" class="form-control" placeholder="Nhập mã hoặc tên lớp để tìm" autocomplete="off" data-recipient-search-input>
                        <button type="button" class="recipient-search-clear" aria-label="Xóa lớp đã chọn" data-recipient-search-clear>&times;</button>
                    </div>
                    <div class="recipient-search-results" role="listbox" data-recipient-search-results></div>
                </div>
            </div>
            <div class="tg-sub" id="sub_student">
                <div class="recipient-search" data-recipient-search data-type="student">
                    <input type="hidden" name="masv">
                    <div class="recipient-search-input-wrap">
                        <input type="search" class="form-control" placeholder="Nhập tên, mã SV hoặc email để tìm" autocomplete="off" data-recipient-search-input>
                        <button type="button" class="recipient-search-clear" aria-label="Xóa học viên đã chọn" data-recipient-search-clear>&times;</button>
                    </div>
                    <div class="recipient-search-results" role="listbox" data-recipient-search-results></div>
                </div>
            </div>
            <div class="tg-sub" id="sub_teacher_single">
                <div class="recipient-search" data-recipient-search data-type="teacher">
                    <input type="hidden" name="gv_id">
                    <div class="recipient-search-input-wrap">
                        <input type="search" class="form-control" placeholder="Nhập tên hoặc email giáo viên để tìm" autocomplete="off" data-recipient-search-input>
                        <button type="button" class="recipient-search-clear" aria-label="Xóa giáo viên đã chọn" data-recipient-search-clear>&times;</button>
                    </div>
                    <div class="recipient-search-results" role="listbox" data-recipient-search-results></div>
                </div>
            </div>
            <div class="tg-sub" id="sub_parent_of_class">
                <div class="recipient-search" data-recipient-search data-type="class">
                    <input type="hidden" name="parent_class_id">
                    <div class="recipient-search-input-wrap">
                        <input type="search" class="form-control" placeholder="Nhập mã hoặc tên lớp để tìm" autocomplete="off" data-recipient-search-input>
                        <button type="button" class="recipient-search-clear" aria-label="Xóa lớp đã chọn" data-recipient-search-clear>&times;</button>
                    </div>
                    <div class="recipient-search-results" role="listbox" data-recipient-search-results></div>
                </div>
            </div>
            <div class="tg-sub" id="sub_parent_of_student">
                <div class="recipient-search" data-recipient-search data-type="student">
                    <input type="hidden" name="parent_masv">
                    <div class="recipient-search-input-wrap">
                        <input type="search" class="form-control" placeholder="Nhập tên, mã SV hoặc email để tìm" autocomplete="off" data-recipient-search-input>
                        <button type="button" class="recipient-search-clear" aria-label="Xóa học viên đã chọn" data-recipient-search-clear>&times;</button>
                    </div>
                    <div class="recipient-search-results" role="listbox" data-recipient-search-results></div>
                </div>
            </div>
        </div>

        <div class="preview-badge" id="recipientPreview" style="margin-top: 8px; padding: 8px 12px;">
            <span>👥</span>
            <span id="previewText">Chọn đối tượng để xem ước tính</span>
        </div>

        <button type="submit" id="sendBtn" style="width:100%;padding:10px;border-radius:10px;font-size:14px;font-weight:700;border:none;cursor:pointer;background:linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);color:#fff;margin-top:8px;transition:all .2s;box-shadow:0 4px 12px rgba(var(--primary-rgb), 0.25);" onmouseover="this.style.transform='translateY(-1px)';" onmouseout="this.style.transform='none';">
            <i class="fa fa-paper-plane"></i> Gửi thông báo
        </button>
    </form>
</div>
</div>

<script>
const notificationTemplates = @json($templateMap);
const notificationTemplateBaseUrl = @json(route('ad.center.notification.template.store'));
const emailTemplateMap = @json($emailTemplateMap);
const recipientSearchEndpoint = @json(route('ad.center.notification.recipient_search'));
const showAsPopupInput = document.getElementById('showAsPopup');
const popupSchedule = document.getElementById('popupSchedule');
const popupStartsAt = document.getElementById('popupStartsAt');
const channelEmailInput = document.getElementById('channelEmail');
const emailTemplatePicker = document.getElementById('emailTemplatePicker');
const emailTemplateSelect = document.getElementById('notificationEmailTemplate');

function updatePopupSchedule() {
    const isEnabled = showAsPopupInput && showAsPopupInput.checked;

    if (popupSchedule) popupSchedule.classList.toggle('is-visible', isEnabled);
    if (popupStartsAt) popupStartsAt.required = isEnabled;
}

if (showAsPopupInput) {
    showAsPopupInput.addEventListener('change', updatePopupSchedule);
    updatePopupSchedule();
}

function updateEmailTemplatePicker() {
    const isEnabled = channelEmailInput && channelEmailInput.checked;

    if (emailTemplatePicker) emailTemplatePicker.classList.toggle('is-visible', isEnabled);
}

function applyEmailTemplate() {
    const template = emailTemplateSelect ? emailTemplateMap[emailTemplateSelect.value] : null;

    if (!template) return;

    const titleInput = document.getElementById('notificationTitle');
    const contentInput = document.getElementById('notificationContent');

    if (titleInput) titleInput.value = template.subject || '';
    if (contentInput) contentInput.value = template.content || '';
}

if (emailTemplateSelect) {
    emailTemplateSelect.addEventListener('change', applyEmailTemplate);
}

updateEmailTemplatePicker();

function applyNotificationTemplate(selectEl) {
    const template = notificationTemplates[selectEl.value] || notificationTemplates[''];
    if (!template) {
        return;
    }

    const titleInput = document.getElementById('notificationTitle');
    const contentInput = document.getElementById('notificationContent');
    const loaiSelect = document.getElementById('notificationLoai');

    if (titleInput) {
        titleInput.value = template.title || '';
    }

    if (contentInput) {
        contentInput.value = template.content || '';
    }

    if (loaiSelect && template.loai) {
        loaiSelect.value = template.loai;
        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(loaiSelect);
        }
    }

    const targetSelect = document.getElementById('targetSelect');

    if (targetSelect && template.default_target) {
        targetSelect.value = template.default_target;
        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(targetSelect);
        }
        onTargetSelectChange(targetSelect);
    }
}

function openNotificationTemplateModal() {
    document.getElementById('notificationTemplateModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function setNotificationTemplateSelectValue(selectId, value) {
    const select = document.getElementById(selectId);
    if (!select) {
        return;
    }

    select.value = value;
    if (window.CenterFormSelect) {
        window.CenterFormSelect.sync(select);
    }
}

function openNotificationTemplateForm(templateId, keepValues) {
    const id = templateId ? String(templateId) : '';
    const template = id ? notificationTemplates[id] : null;

    if (id && !template) {
        return;
    }

    document.getElementById('notificationTemplateForm').action = id
        ? notificationTemplateBaseUrl + '/' + encodeURIComponent(id) + '/sua'
        : notificationTemplateBaseUrl;
    document.getElementById('notificationTemplateFormId').value = id;
    document.getElementById('notificationTemplateFormHeading').textContent = id ? 'Cập nhật mẫu thông báo' : 'Tạo mẫu thông báo';
    document.getElementById('notificationTemplateSubmitLabel').textContent = id ? 'Lưu thay đổi' : 'Tạo mẫu';

    if (!keepValues) {
        document.getElementById('notificationTemplateName').value = template ? template.name : '';
        document.getElementById('notificationTemplateTitleInput').value = template ? template.title : '';
        document.getElementById('notificationTemplateContent').value = template ? template.content : '';
        setNotificationTemplateSelectValue('notificationTemplateLoai', template ? template.loai : 'info');
        setNotificationTemplateSelectValue('notificationTemplateTarget', template && template.default_target ? template.default_target : '');
        document.getElementById('notificationTemplateFormErrors').hidden = true;
    }

    document.getElementById('notificationTemplateModal').style.display = 'none';
    document.getElementById('notificationTemplateFormModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    document.getElementById('notificationTemplateName').focus();
}

function closeNotificationTemplateForm() {
    document.getElementById('notificationTemplateFormModal').style.display = 'none';
    openNotificationTemplateModal();
}

function openNotificationTemplateDelete(templateId) {
    const id = String(templateId || '');
    const template = notificationTemplates[id];

    if (!id || !template) {
        return;
    }

    document.getElementById('notificationTemplateDeleteForm').action = notificationTemplateBaseUrl + '/' + encodeURIComponent(id) + '/xoa';
    document.getElementById('notificationTemplateDeleteName').textContent = template.name;
    document.getElementById('notificationTemplateModal').style.display = 'none';
    document.getElementById('notificationTemplateDeleteModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeNotificationTemplateDelete() {
    document.getElementById('notificationTemplateDeleteModal').style.display = 'none';
    openNotificationTemplateModal();
}

function revealHighlightedNotificationTemplate() {
    const card = document.querySelector('.nt-template-card.is-highlighted');
    if (card) {
        card.scrollIntoView({ block: 'nearest' });
    }
}

function closeNotificationTemplateModal() {
    document.getElementById('notificationTemplateModal').style.display = 'none';
    document.body.style.overflow = '';
}

function useNotificationTemplate(templateId) {
    const templateSelect = document.getElementById('notificationTemplate');

    closeNotificationTemplateModal();
    document.getElementById('sendModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';

    if (!templateSelect) {
        return;
    }

    templateSelect.value = templateId;
    if (window.CenterFormSelect) {
        window.CenterFormSelect.sync(templateSelect);
    }
    applyNotificationTemplate(templateSelect);
}

function toggleCh(el) {
    el.closest('.ch-item').classList.toggle('active', el.checked);
    updateEmailTemplatePicker();
}

function onTargetSelectChange(selectEl) {
    document.querySelectorAll('.tg-sub').forEach((sub) => sub.classList.remove('show'));

    const sub = document.getElementById('sub_' + selectEl.value);
    
    if (sub) {
        sub.classList.add('show');
    }

    fetchRecipientCount();
}

function getRecipientSearchElements(searchContainer) {
    return {
        input: searchContainer.querySelector('[data-recipient-search-input]'),
        hiddenInput: searchContainer.querySelector('input[type=hidden]'),
        results: searchContainer.querySelector('[data-recipient-search-results]'),
    };
}

function hideRecipientSearchResults(results) {
    results.replaceChildren();
    results.classList.remove('show');
}

function renderRecipientSearchMessage(results, message) {
    const empty = document.createElement('div');
    empty.className = 'recipient-search-empty';
    empty.textContent = message;
    results.replaceChildren(empty);
    results.classList.add('show');
}

function renderRecipientSearchResults(searchContainer, options) {
    const { input, hiddenInput, results } = getRecipientSearchElements(searchContainer);
    const fragment = document.createDocumentFragment();

    options.forEach((option) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'recipient-search-option';
        button.textContent = option.label;
        button.addEventListener('click', () => {
            input.value = option.label;
            hiddenInput.value = option.value;
            hideRecipientSearchResults(results);
            fetchRecipientCount();
        });
        fragment.appendChild(button);
    });

    results.replaceChildren(fragment);
    results.classList.add('show');
}

let recipientSearchTimer = null;
let recipientSearchRequestId = 0;

function fetchRecipientSearchResults(searchContainer) {
    const { input, results } = getRecipientSearchElements(searchContainer);
    const search = input.value.trim();

    if (search.length < 2) {
        renderRecipientSearchMessage(results, 'Nhập ít nhất 2 ký tự để tìm kiếm.');
        return;
    }

    const requestId = ++recipientSearchRequestId;
    const params = new URLSearchParams({
        type: searchContainer.dataset.type,
        search,
    });

    fetch(recipientSearchEndpoint + '?' + params.toString())
        .then((response) => response.ok ? response.json() : Promise.reject())
        .then((payload) => {
            if (requestId !== recipientSearchRequestId) {
                return;
            }

            if (!payload.data.length) {
                renderRecipientSearchMessage(results, 'Không tìm thấy kết quả phù hợp.');
                return;
            }

            renderRecipientSearchResults(searchContainer, payload.data);
        })
        .catch(() => {
            if (requestId === recipientSearchRequestId) {
                renderRecipientSearchMessage(results, 'Không thể tìm kiếm dữ liệu.');
            }
        });
}

function initializeRecipientSearches() {
    document.querySelectorAll('[data-recipient-search]').forEach((searchContainer) => {
        const { input, hiddenInput, results } = getRecipientSearchElements(searchContainer);
        const clearButton = searchContainer.querySelector('[data-recipient-search-clear]');

        input.addEventListener('input', () => {
            hiddenInput.value = '';
            fetchRecipientCount();
            clearTimeout(recipientSearchTimer);
            recipientSearchTimer = setTimeout(() => fetchRecipientSearchResults(searchContainer), 250);
        });

        input.addEventListener('focus', () => {
            if (!input.value.trim()) {
                renderRecipientSearchMessage(results, 'Nhập ít nhất 2 ký tự để tìm kiếm.');
            }
        });

        clearButton.addEventListener('click', () => {
            input.value = '';
            hiddenInput.value = '';
            hideRecipientSearchResults(results);
            input.focus();
            fetchRecipientCount();
        });
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-recipient-search]')) {
            return;
        }

        document.querySelectorAll('[data-recipient-search-results]').forEach(hideRecipientSearchResults);
    });
}

let fetchTimer = null;

function buildRecipientCountParams() {
    const targetSelect = document.getElementById('targetSelect');
    
    if (!targetSelect) {
        return null;
    }
    
    const targetVal = targetSelect.value;
    const params = new URLSearchParams();
    params.set('target', targetVal);

    const classSelect = document.querySelector('input[name=center_lhp_id]');
    const studentSelect = document.querySelector('input[name=masv]');
    const teacherSelect = document.querySelector('input[name=gv_id]');
    const parentClassSelect = document.querySelector('input[name=parent_class_id]');
    const parentStudentSelect = document.querySelector('input[name=parent_masv]');

    if (
        (targetVal === 'class' && !classSelect?.value)
        || (targetVal === 'student' && !studentSelect?.value)
        || (targetVal === 'teacher_single' && !teacherSelect?.value)
        || (targetVal === 'parent_of_class' && !parentClassSelect?.value)
        || (targetVal === 'parent_of_student' && !parentStudentSelect?.value)
    ) {
        return null;
    }

    if (targetVal === 'class' && classSelect?.value) {
        params.set('center_lhp_id', classSelect.value);
    }

    if (targetVal === 'student' && studentSelect?.value) {
        params.set('masv', studentSelect.value);
    }

    if (targetVal === 'teacher_single' && teacherSelect?.value) {
        params.set('gv_id', teacherSelect.value);
    }

    if (targetVal === 'parent_of_class' && parentClassSelect?.value) {
        params.set('center_lhp_id', parentClassSelect.value);
    }

    if (targetVal === 'parent_of_student' && parentStudentSelect?.value) {
        params.set('masv', parentStudentSelect.value);
    }

    return params;
}

function fetchRecipientCount() {
    clearTimeout(fetchTimer);
    fetchTimer = setTimeout(() => {
        const params = buildRecipientCountParams();
        
        if (!params) {
            document.getElementById('previewText').textContent = 'Chọn đối tượng cụ thể để xem ước tính';
            return;
        }

        const badge = document.getElementById('recipientPreview');
        badge.classList.add('loading');

        fetch('/admincp/center/thong-bao/recipient-count?' + params.toString())
            .then((response) => response.json())
            .then((data) => {
                badge.classList.remove('loading');

                let text = '👥 ' + data.count + ' người nhận';
                
                if (data.emails > 0) {
                    text += ' · 📧 ' + data.emails + ' email';
                }
                
                if (data.labels && data.labels.length) {
                    text += '\n' + data.labels.join(' · ');
                }

                document.getElementById('previewText').textContent = text;
            })
            .catch(() => badge.classList.remove('loading'));
    }, 300);
}

document.getElementById('sendForm').addEventListener('submit', function(event) {
    const targetSelect = document.getElementById('targetSelect');
    const targetVal = targetSelect ? targetSelect.value : '';

    if (channelEmailInput?.checked && !emailTemplateSelect?.value) {
        event.preventDefault();
        emailTemplatePicker?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        emailTemplatePicker?.querySelector('.center-form-select__button')?.focus();

        if (window.showCenterAlertModal) {
            window.showCenterAlertModal({
                type: 'warning',
                title: 'Chưa chọn mẫu Email',
                message: 'Vui lòng chọn một mẫu đang hoạt động trước khi gửi qua Email.',
            });
        }

        return;
    }

    if (targetVal === 'parent_of_class') {
        const parentClassId = document.querySelector('input[name=parent_class_id]').value;
        document.querySelector('input[name=center_lhp_id]').value = parentClassId;
    }

    if (targetVal === 'parent_of_student') {
        const parentStudentId = document.querySelector('input[name=parent_masv]').value;
        document.querySelector('input[name=masv]').value = parentStudentId;
    }
});

const notificationFilterForm = document.getElementById('notificationFilterForm');
let notificationSearchTimer;

async function loadNotificationResults(params) {
    const query = new URLSearchParams(params);
    const response = await fetch(notificationFilterForm.action + (query.toString() ? '?' + query.toString() : ''), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });

    if (!response.ok) {
        window.location.assign(response.url);
        return;
    }

    const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
    const nextResults = responseDocument.getElementById('notificationResults');

    if (!nextResults) {
        window.location.assign(response.url);
        return;
    }

    document.getElementById('notificationResults').innerHTML = nextResults.innerHTML;
    window.history.replaceState({}, '', response.url);
}

notificationFilterForm.addEventListener('submit', function (event) {
    event.preventDefault();
    loadNotificationResults(new FormData(this));
});

notificationFilterForm.querySelector('[name="target"]').addEventListener('change', function () {
    loadNotificationResults(new FormData(notificationFilterForm));
});

notificationFilterForm.querySelector('[name="search"]').addEventListener('input', function () {
    clearTimeout(notificationSearchTimer);
    notificationSearchTimer = setTimeout(() => loadNotificationResults(new FormData(notificationFilterForm)), 400);
});

document.addEventListener('click', function (event) {
    const resetLink = event.target.closest('#notificationFilterForm .cert-btn-reset');
    const paginationLink = event.target.closest('#notificationResults .center-pagination a');
    const targetLink = resetLink || paginationLink;

    if (!targetLink) {
        return;
    }

    event.preventDefault();

    if (resetLink) {
        notificationFilterForm.reset();
        loadNotificationResults(new FormData(notificationFilterForm));
        return;
    }

    loadNotificationResults(new URL(targetLink.href).searchParams);
});

function openNotificationDeleteModal(id) {
    document.getElementById('notificationDeleteForm').action = '/admincp/center/thong-bao/' + id + '/xoa';
    document.getElementById('notificationDeleteModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeNotificationDeleteModal() {
    document.getElementById('notificationDeleteModal').style.display = 'none';
    document.body.style.overflow = '';
}

const notificationTemplateSelect = document.getElementById('notificationTemplate');
if (notificationTemplateSelect) {
    notificationTemplateSelect.addEventListener('change', function () {
        applyNotificationTemplate(this);
    });
}

initializeRecipientSearches();
fetchRecipientCount();

@if($templateErrors->any())
openNotificationTemplateForm(@json((string)old('template_form_id', '')), true);
@elseif($templateOpenList)
openNotificationTemplateModal();
revealHighlightedNotificationTemplate();
@endif
</script>
@stop

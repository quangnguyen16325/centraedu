@extends('trungtam.center_admin_master')

@section('content')
<link rel="stylesheet" href="/css/center-action-buttons.css">
<style>
:root {
    --primary-color: #1E3A8A;
    --primary-dark: #172554;
    --primary-light: #3B82F6;
    --primary-rgb: 30, 58, 138;
}

.coupon-container {
    padding: 20px 24px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: #0f172a;
    min-height: 100vh;
}

.coupon-tabs-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.coupon-tabs {
    display: inline-flex;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 14px;
    gap: 6px;
    border: 1px solid #e2e8f0;
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
}

.coupon-tab-item {
    padding: 9px 18px;
    font-size: 13.5px;
    font-weight: 700;
    color: #64748b;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 10px;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.coupon-tab-item:hover {
    color: #0f172a;
    background: rgba(255, 255, 255, 0.6);
    text-decoration: none;
}

.coupon-tab-item.active {
    color: var(--primary-color, #1E3A8A);
    background: #ffffff;
    border-color: #e2e8f0;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
}

.coupon-tab-count {
    background: #e2e8f0;
    color: #475569;
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 999px;
    font-weight: 800;
    transition: all 0.2s ease;
}

.coupon-tab-item.active .coupon-tab-count {
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
}

.coupon-table-panel {
    margin-bottom: 20px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
}

.coupon-code {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--primary-color);
    background: rgba(var(--primary-rgb), 0.08);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid rgba(var(--primary-rgb), 0.18);
    display: inline-block;
    letter-spacing: 0.3px;
}

.coupon-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border-radius: 999px;
    padding: 3px 10px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
    line-height: 1.3;
    max-width: fit-content;
    border: 1px solid transparent;
}

.coupon-badge-active { background: #ecfdf5; color: #059669; border-color: #a7f3d0; }
.coupon-badge-inactive { background: #f8fafc; color: #64748b; border-color: #e2e8f0; }
.coupon-badge-expired { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
.coupon-badge-used { background: #fff7ed; color: #ea580c; border-color: #ffedd5; }
.coupon-badge-pending { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
.coupon-badge-scope { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
.coupon-badge-purpose { background: #f8fafc; color: #475569; border-color: #e2e8f0; }
.coupon-badge-template { background: #fffbeb; color: #d97706; border-color: #fde68a; }
.coupon-badge-personal { background: #faf5ff; color: #9333ea; border-color: #f3e8ff; }

.coupon-row-actions {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    justify-content: flex-end;
    white-space: nowrap;
}


.coupon-input {
    width: 100%;
    height: 42px;
    padding: 0 14px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    outline: none;
    font-family: inherit;
    box-sizing: border-box;
    background: #ffffff;
    color: #334155;
    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
}

.coupon-input:hover {
    border-color: #94a3b8;
}

.coupon-input:focus {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
}

.coupon-input-error {
    border-color: #ef4444 !important;
    background-color: #fff5f5 !important;
}

.coupon-field-error {
    font-size: 11.5px;
    font-weight: 700;
    color: #dc2626;
    margin-top: 3px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.coupon-modal-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow-y: auto;
    box-sizing: border-box;
}

.coupon-modal-backdrop.active {
    display: flex;
}

.coupon-modal {
    background: #ffffff;
    border-radius: 18px;
    width: 100%;
    max-width: 760px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    animation: modalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    margin: auto;
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 32px);
    box-sizing: border-box;
}

.coupon-modal form {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-height: 0;
    overflow: hidden;
}

.coupon-modal-sm {
    max-width: 440px;
}

@keyframes modalSlideUp {
    from { opacity: 0; transform: translateY(18px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.coupon-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ffffff;
    flex-shrink: 0;
    gap: 12px;
}

.coupon-modal-header h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
    line-height: 1.3;
}

.coupon-modal-header-icon-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 14px;
    flex-shrink: 0;
}

.coupon-modal-close {
    border: none;
    background: #f1f5f9;
    font-size: 18px;
    color: #64748b;
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    transition: all 0.15s ease;
    flex-shrink: 0;
}

.coupon-modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
}

.coupon-modal-body {
    padding: 22px 24px;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    flex: 1 1 auto;
    min-height: 0;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 #f1f5f9 !important;
}

.coupon-modal-body::-webkit-scrollbar {
    width: 6px !important;
}

.coupon-modal-body::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 99px !important;
}

.coupon-modal-body::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}

.coupon-modal-body::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

.coupon-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-shrink: 0;
    box-sizing: border-box;
    flex-wrap: wrap;
    min-width: 0;
    width: 100%;
}

.coupon-form-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    align-items: start;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

.coupon-field {
    display: flex;
    flex-direction: column;
    position: relative;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
}

.coupon-field .center-form-select {
    min-width: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}

.coupon-field .center-form-select__button {
    min-width: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}

.coupon-field .center-form-select.is-open {
    z-index: 50 !important;
}

.coupon-field label,
.coupon-field .center-form-select__label {
    display: block !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    color: #334155 !important;
    text-transform: none !important;
    letter-spacing: normal !important;
    margin-bottom: 6px !important;
    line-height: 1.25 !important;
}

.coupon-field-full {
    grid-column: span 4;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
}

.coupon-field-half {
    grid-column: span 2;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
}

.coupon-help {
    font-size: 12px;
    color: #64748b;
    line-height: 1.4;
    margin-top: 2px;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
    word-break: break-word;
}

.coupon-scope-tabs {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 4px;
    width: 100%;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}

.coupon-tab-scope-card {
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.2s ease;
    user-select: none;
    margin: 0;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
    overflow: hidden;
}

.coupon-tab-scope-card:hover {
    background: #fff;
    border-color: #fca5a5;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.05);
}

.coupon-tab-scope-card.active {
    background: #fef2f2;
    border-color: var(--primary-color, #1E3A8A);
    box-shadow: 0 0 0 1px var(--primary-color, #1E3A8A), 0 4px 12px rgba(30, 58, 138, 0.08);
}

.coupon-tab-scope-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: #64748b;
    flex-shrink: 0;
    transition: all 0.2s ease;
}

.coupon-tab-scope-card.active .coupon-tab-scope-icon {
    background: var(--primary-color, #1E3A8A);
    border-color: var(--primary-color, #1E3A8A);
    color: #ffffff;
}

.coupon-tab-scope-info {
    min-width: 0;
    flex: 1 1 auto;
    overflow: hidden;
}

.coupon-tab-scope-info strong {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.coupon-tab-scope-card.active .coupon-tab-scope-info strong {
    color: var(--primary-color, #1E3A8A);
}

.coupon-tab-scope-info span {
    display: block;
    font-size: 11px;
    color: #64748b;
    font-weight: 500;
    margin-top: 2px;
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.coupon-picker-panel {
    display: none;
    margin-top: 14px;
    padding: 16px;
    border: 1.5px dashed #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
}

.coupon-picker-toolbar {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.coupon-picker-search {
    flex: 1;
    min-width: 0;
}

.coupon-picker-btn {
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    background: #ffffff;
    color: #475569;
    border: 1px solid #cbd5e1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.coupon-picker-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: #94a3b8;
}

.coupon-picker-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    max-height: 220px;
    overflow-y: auto !important;
    padding: 4px;
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 #f1f5f9 !important;
}

.coupon-picker-list::-webkit-scrollbar,
.coupon-student-results::-webkit-scrollbar {
    width: 6px !important;
}

.coupon-picker-list::-webkit-scrollbar-track,
.coupon-student-results::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 99px !important;
}

.coupon-picker-list::-webkit-scrollbar-thumb,
.coupon-student-results::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}

.coupon-picker-list::-webkit-scrollbar-thumb:hover,
.coupon-student-results::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

.coupon-picker-item {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #ffffff;
    font-size: 13px;
    color: #334155;
    cursor: pointer;
    transition: all 0.15s ease;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}

.coupon-picker-item:hover {
    border-color: var(--primary-color);
    background: rgba(var(--primary-rgb), 0.04);
}

.coupon-picker-item input {
    margin-top: 3px;
    accent-color: var(--primary-color);
    flex-shrink: 0;
}

.coupon-picker-item > span {
    min-width: 0;
    flex: 1 1 auto;
    overflow: hidden;
}

.coupon-picker-item strong {
    display: block;
    color: #0f172a;
    font-size: 13px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.coupon-picker-item span span {
    display: block;
    color: #64748b;
    font-size: 11.5px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.coupon-picker-empty {
    display: none;
    padding: 16px;
    color: #94a3b8;
    text-align: center;
    font-size: 13px;
}

.coupon-student-results {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    max-height: 180px;
    overflow-y: auto;
    z-index: 100;
    margin-top: 4px;
}

.coupon-student-item {
    padding: 10px 14px;
    cursor: pointer;
    font-size: 13px;
    border-bottom: 1px solid #f1f5f9;
}

.coupon-student-item:hover {
    background: rgba(var(--primary-rgb), 0.06);
    color: var(--primary-color);
}

.coupon-modal-btn-submit {
    height: 42px;
    padding: 0 22px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 800;
    background: var(--primary-color, #1E3A8A);
    color: #ffffff;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.coupon-modal-btn-submit:hover {
    background: var(--primary-dark, #172554);
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
}

.coupon-modal-btn-cancel {
    height: 42px;
    padding: 0 18px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    background: #ffffff;
    color: #475569;
    border: 1px solid #cbd5e1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.coupon-modal-btn-cancel:hover {
    background: #f8fafc;
    color: #0f172a;
    border-color: #94a3b8;
}

.coupon-modal-btn-delete {
    height: 42px;
    padding: 0 22px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 800;
    background: #ef4444;
    color: #ffffff;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25);
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.coupon-modal-btn-delete:hover {
    background: #dc2626;
}

@media (max-width: 992px) {
    .coupon-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .coupon-field-half { grid-column: span 2; }
    .coupon-scope-tabs { grid-template-columns: minmax(0, 1fr) !important; }
    .coupon-picker-list { grid-template-columns: minmax(0, 1fr) !important; }
}

@media (max-width: 768px) {
    .coupon-container {
        padding: 16px;
    }
    .coupon-tabs {
        width: 100%;
        flex-direction: column;
    }
    .coupon-tab-item {
        width: 100%;
        justify-content: space-between;
    }
    .coupon-modal {
        max-width: 100% !important;
        border-radius: 16px !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .coupon-form-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .coupon-field-half, .coupon-field-full {
        grid-column: span 1 !important;
        width: 100% !important;
        min-width: 0 !important;
    }
}

@media (max-width: 576px) {
    .coupon-container {
        padding: 14px 10px;
    }
    .coupon-modal-backdrop {
        padding: 10px;
    }
    .coupon-modal {
        border-radius: 14px !important;
        max-height: calc(100vh - 20px) !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .coupon-modal-header {
        padding: 12px 14px !important;
        gap: 8px !important;
    }
    .coupon-modal-header h3 {
        font-size: 14.5px !important;
        gap: 8px !important;
        min-width: 0 !important;
    }
    .coupon-modal-header h3 span:last-child {
        min-width: 0 !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: normal;
    }
    .coupon-modal-body {
        padding: 14px 12px !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .coupon-form-grid {
        gap: 12px !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .coupon-modal-footer {
        padding: 10px 12px !important;
        flex-direction: column-reverse !important;
        gap: 8px !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    .coupon-modal-btn-submit,
    .coupon-modal-btn-cancel,
    .coupon-modal-btn-delete {
        width: 100% !important;
        height: 42px !important;
        justify-content: center !important;
    }
    .coupon-tab-scope-card {
        padding: 10px 12px !important;
        gap: 10px !important;
    }
    .coupon-picker-toolbar {
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .coupon-picker-search {
        min-width: 0 !important;
        width: 100% !important;
    }
    .coupon-picker-btn {
        width: 100% !important;
        justify-content: center !important;
    }
}

@media (max-width: 320px) {
    .coupon-modal-backdrop {
        padding: 6px;
    }
    .coupon-modal-header {
        padding: 10px 10px !important;
    }
    .coupon-modal-body {
        padding: 12px 8px !important;
    }
    .coupon-modal-footer {
        padding: 8px 10px !important;
    }
}
</style>

<div class="coupon-container">
    <x-center.page-header
        title="Quản lý Khuyến mãi"
        description="Tạo và quản lý các mã giảm giá công khai, mẫu thưởng BXH và mã riêng cho từng học viên."
        icon="fa-tags"
    >
        <x-slot name="actions">
            <button type="button" class="center-page-header-btn" onclick="openCreateCouponModal()">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Tạo voucher mới</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="$statCards" />

    <div class="coupon-tabs-container">
        <div class="coupon-tabs" role="tablist">
            <a href="{{ route('ad.center.coupons.index', array_merge(request()->except('page', 'tab'), ['tab' => $systemTab])) }}" class="coupon-tab-item {{ $tab === $systemTab ? 'active' : '' }}" role="tab" aria-selected="{{ $tab === $systemTab ? 'true' : 'false' }}">
                <i class="fa fa-globe" aria-hidden="true"></i>
                <span>Voucher Hệ thống &amp; Công khai</span>
                <span class="coupon-tab-count">{{ $systemCount }}</span>
            </a>
            <a href="{{ route('ad.center.coupons.index', array_merge(request()->except('page', 'tab'), ['tab' => $personalTab])) }}" class="coupon-tab-item {{ $tab === $personalTab ? 'active' : '' }}" role="tab" aria-selected="{{ $tab === $personalTab ? 'true' : 'false' }}">
                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                <span>Thưởng riêng Học viên</span>
                <span class="coupon-tab-count">{{ $personalCount }}</span>
            </a>
        </div>
    </div>

    <x-center.filter-bar
        :action="route('ad.center.coupons.index')"
        id="coupon-filter-form"
        title="Bộ lọc"
        :collapsible="true"
        :default-collapsed="empty(array_filter([$filters['q'], $filters['status'] !== $defaultStatus ? $filters['status'] : null, $filters['type'], $filters['scope']]))"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="$filters['q'] ?? ''"
        search-placeholder="Tìm theo mã code, MSSV, tên học viên, mô tả..."
        :reset-url="route('ad.center.coupons.index', ['tab' => $tab])"
    >
        <x-slot name="fields">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <x-center.form-select
                id="coupon-filter-status"
                name="status"
                :options="$statusFilterSelectOptions"
                :selected="$filters['status'] ?? $defaultStatus"
                label="Trạng thái"
                :show-placeholder="false"
            />
            <x-center.form-select
                id="coupon-filter-type"
                name="type"
                :options="$typeFilterSelectOptions"
                :selected="$filters['type'] ?? ''"
                placeholder="Tất cả loại giảm"
                label="Loại giảm"
            />
            <x-center.form-select
                id="coupon-filter-scope"
                name="scope"
                :options="$scopeFilterSelectOptions"
                :selected="$filters['scope'] ?? ''"
                placeholder="Tất cả phạm vi"
                label="Phạm vi"
            />
        </x-slot>
    </x-center.filter-bar>

    <section class="center-data-table-panel coupon-table-panel">
        <div class="center-data-table-panel-head">
            <div>
                <strong class="center-data-table-panel-title">Danh sách mã giảm giá</strong>
                <span class="center-data-table-panel-meta">
                    Hiển thị {{ number_format($coupons->total()) }} voucher theo điều kiện lọc
                </span>
            </div>
        </div>

        @if($coupons->isEmpty())
            <x-center.empty-state
                icon="fa-ticket"
                title="Không tìm thấy mã giảm giá nào phù hợp"
                description="Thử thay đổi từ khóa hoặc điều kiện lọc để tìm kiếm."
                style="display: block; margin: 0;"
            />
        @else
            <div class="center-data-table-scroll-hint">
                <i class="fa fa-arrows-h" aria-hidden="true"></i>
                Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <x-center.data-table min-width="1120" layout="auto" label="Danh sách mã giảm giá">
                <x-slot name="head">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th style="min-width: 220px;">Mã voucher &amp; Thông tin</th>
                        <th style="min-width: 140px;">Mục đích</th>
                        <th style="min-width: 130px;">Giá trị giảm</th>
                        <th style="min-width: 160px;">Điều kiện áp dụng</th>
                        <th style="min-width: 100px;">Đã dùng</th>
                        <th style="min-width: 160px;">Thời hạn</th>
                        <th style="min-width: 120px;">Trạng thái</th>
                        <th style="min-width: 130px; text-align: right;">Thao tác</th>
                    </tr>
                </x-slot>

                @foreach($coupons as $coupon)
                    <tr>
                        <td style="color: #64748b; font-weight: 600;">{{ ($coupons->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <div class="center-data-inline" style="margin-bottom: 4px;">
                                <span class="coupon-code">{{ $coupon->code }}</span>
                            </div>
                            @if(!empty($coupon->assigned_masv))
                                <div class="center-data-inline" style="margin-top: 4px;">
                                    <x-center.student-code :code="$coupon->assigned_masv" />
                                    @if(!empty($coupon->student_name))
                                        <span class="center-data-cell-sub center-data-cell-sub--compact">({{ $coupon->student_name }})</span>
                                    @endif
                                </div>
                            @endif
                            @if($coupon->description)
                                <span class="center-data-cell-sub" title="{{ $coupon->description }}">{{ $coupon->description }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="coupon-badge {{ $coupon->purpose_class }}">{{ $coupon->purpose_label }}</span>
                        </td>
                        <td>
                            <span class="center-data-cell-main">{{ $coupon->formatted_value }}</span>
                            @if($coupon->max_discount)
                                <span class="center-data-cell-sub">Tối đa {{ number_format($coupon->max_discount) }}đ</span>
                            @endif
                        </td>
                        <td>
                            <span class="coupon-badge coupon-badge-scope">{{ $coupon->scope_label }}</span>
                            @if($coupon->is_scope_courses)
                                <span class="center-data-cell-sub">{{ count($coupon->course_ids ?? []) }} khóa học</span>
                            @elseif($coupon->is_scope_categories)
                                <span class="center-data-cell-sub">{{ count($coupon->category_ids ?? []) }} danh mục</span>
                            @endif
                            @if($coupon->min_order > 0)
                                <span class="center-data-cell-sub">Đơn từ {{ number_format($coupon->min_order) }}đ</span>
                            @endif
                        </td>
                        <td>
                            <span class="center-data-cell-main">{{ $coupon->used_count }} / {{ $coupon->max_uses > 0 ? $coupon->max_uses : '∞' }}</span>
                        </td>
                        <td>
                            <span class="center-data-cell-main" style="font-size: 12.5px;">
                                <i class="fa fa-clock-o" style="color: #94a3b8;" aria-hidden="true"></i> {{ $coupon->formatted_starts_at }}
                            </span>
                            <span class="center-data-cell-sub">
                                <i class="fa fa-hourglass-end" style="color: #94a3b8;" aria-hidden="true"></i> {{ $coupon->formatted_expires_at }}
                            </span>
                        </td>
                        <td>
                            <span class="coupon-badge {{ $coupon->status_class }}">
                                <i class="fa fa-circle" style="font-size: 7px;" aria-hidden="true"></i>
                                {{ $coupon->status_label }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="coupon-row-actions">
                                <form method="POST" action="{{ route('ad.center.coupons.toggle', ['id' => $coupon->id]) }}" style="display:inline; margin:0;">
                                    @csrf
                                    <button type="submit" class="center-act-btn {{ $coupon->is_active ? 'center-act-btn-success' : 'center-act-btn-view' }}" title="{{ $coupon->is_active ? 'Tắt mã giảm giá' : 'Bật mã giảm giá' }}">
                                        <i class="fa {{ $coupon->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}" style="font-size: 15px;"></i>
                                    </button>
                                </form>
                                <button type="button" class="center-act-btn center-act-btn-edit" onclick="openEditCouponModal({{ $coupon->id }})" title="Sửa thông tin">
                                    <i class="fa fa-pencil"></i>
                                </button>
                                <button type="button" class="center-act-btn center-act-btn-danger" onclick="openDeleteModal({{ $coupon->id }}, '{{ $coupon->code }}')" title="Xóa">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </section>

    <x-center.pagination :paginator="$coupons" item-label="mã giảm giá" />
</div>

<div id="createCouponModal" class="coupon-modal-backdrop">
    <div class="coupon-modal">
        <div class="coupon-modal-header">
            <h3 id="couponModalTitle">
                <span class="coupon-modal-header-icon-badge"><i class="fa fa-ticket"></i></span>
                <span id="couponModalTitleText">Tạo Mã Khuyến Mãi Mới</span>
            </h3>
            <button type="button" class="coupon-modal-close" onclick="closeCreateCouponModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('ad.center.coupons.store') }}" id="createCouponForm">
            @csrf
            <div class="coupon-modal-body">
                @if($errors->any())
                    <x-center.alert type="danger" :dismissible="false" style="margin-bottom: 16px;">
                        <div style="font-weight: 800; margin-bottom: 4px;">Vui lòng sửa các lỗi sau:</div>
                        <ul style="margin: 0; padding-left: 18px; font-weight: 600; font-size: 13px; line-height: 1.5;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </x-center.alert>
                @endif

                <div class="coupon-form-grid">
                    <div class="coupon-field coupon-field-half">
                        <label>Mã Voucher (Code) *</label>
                        <input type="text" name="code" class="coupon-input {{ $errors->has('code') ? 'coupon-input-error' : '' }}" value="{{ old('code') }}" placeholder="Ví dụ: SUMMER2026" required style="text-transform:uppercase;font-weight:700">
                        @error('code')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field coupon-field-half">
                        <x-center.form-select
                            id="modal_coupon_purpose"
                            name="coupon_purpose"
                            :options="$purposeSelectOptions"
                            :selected="old('coupon_purpose', $defaultPurpose)"
                            label="Mục đích Voucher *"
                            :required="true"
                            :show-placeholder="false"
                        />
                        @error('coupon_purpose')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field-full">
                        <div id="couponPurposeHelp" class="coupon-help" style="background:#f1f5f9;padding:10px 14px;border-radius:8px"></div>
                    </div>

                    <div class="coupon-field coupon-field-half">
                        <x-center.form-select
                            id="modal_type"
                            name="type"
                            :options="$typeModalSelectOptions"
                            :selected="old('type', $defaultType)"
                            label="Loại giảm giá *"
                            :required="true"
                            :show-placeholder="false"
                        />
                        @error('type')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field coupon-field-half">
                        <label>Giá trị giảm *</label>
                        <input type="number" name="value" class="coupon-input {{ $errors->has('value') ? 'coupon-input-error' : '' }}" value="{{ old('value') }}" placeholder="20 (% hoặc VNĐ)" min="0" step="0.01" required>
                        @error('value')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field">
                        <label>Đơn tối thiểu (VNĐ)</label>
                        <input type="number" name="min_order" class="coupon-input {{ $errors->has('min_order') ? 'coupon-input-error' : '' }}" value="{{ old('min_order', 0) }}" min="0" step="1000">
                        @error('min_order')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field">
                        <label>Giảm tối đa (VNĐ)</label>
                        <input type="number" name="max_discount" class="coupon-input {{ $errors->has('max_discount') ? 'coupon-input-error' : '' }}" value="{{ old('max_discount') }}" min="0" step="1000" placeholder="Không giới hạn">
                        @error('max_discount')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field">
                        <label>Giới hạn lượt dùng</label>
                        <input type="number" name="max_uses" class="coupon-input {{ $errors->has('max_uses') ? 'coupon-input-error' : '' }}" value="{{ old('max_uses', 0) }}" min="0" placeholder="0 = Không giới hạn">
                        @error('max_uses')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field" style="position:relative">
                        <label>Gán Mã SV (Học viên)</label>
                        <input type="text" id="assignedMasvInput" name="assigned_masv" class="coupon-input {{ $errors->has('assigned_masv') ? 'coupon-input-error' : '' }}" value="{{ old('assigned_masv') }}" placeholder="Nhập Mã SV..." style="text-transform:uppercase" autocomplete="off">
                        <div id="studentSearchResults" class="coupon-student-results"></div>
                        @error('assigned_masv')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field coupon-field-half">
                        <label>Ngày bắt đầu hiệu lực</label>
                        <x-center.form-date
                            id="modal_starts_at"
                            name="starts_at"
                            :value="old('starts_at')"
                            :min="date('Y-m-d')"
                            label="Ngày bắt đầu hiệu lực"
                        />
                        @error('starts_at')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field coupon-field-half">
                        <label>Ngày hết hạn</label>
                        <x-center.form-date
                            id="modal_expires_at"
                            name="expires_at"
                            :value="old('expires_at')"
                            :min="date('Y-m-d')"
                            label="Ngày hết hạn"
                        />
                        @error('expires_at')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field coupon-field-full">
                        <label>Mô tả chi tiết</label>
                        <input type="text" name="description" class="coupon-input {{ $errors->has('description') ? 'coupon-input-error' : '' }}" value="{{ old('description') }}" placeholder="Ví dụ: Chương trình khuyến mãi hè 2026">
                        @error('description')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="coupon-field coupon-field-full">
                        <label><i class="fa fa-sliders" style="color:var(--primary-color)"></i> Điều kiện áp dụng *</label>
                        <div class="coupon-scope-tabs">
                            <label class="coupon-tab-scope-card {{ old('apply_scope', $defaultScope) === 'all' ? 'active' : '' }}" onclick="selectScope('all')">
                                <input type="radio" name="apply_scope" value="all" @checked(old('apply_scope', $defaultScope) === 'all') style="display:none;">
                                <div class="coupon-tab-scope-icon"><i class="fa fa-globe"></i></div>
                                <div class="coupon-tab-scope-info">
                                    <strong>Toàn hệ thống</strong>
                                    <span>Áp dụng cho mọi khóa học</span>
                                </div>
                            </label>

                            <label class="coupon-tab-scope-card {{ old('apply_scope', $defaultScope) === 'courses' ? 'active' : '' }}" onclick="selectScope('courses')">
                                <input type="radio" name="apply_scope" value="courses" @checked(old('apply_scope', $defaultScope) === 'courses') style="display:none;">
                                <div class="coupon-tab-scope-icon"><i class="fa fa-book"></i></div>
                                <div class="coupon-tab-scope-info">
                                    <strong>Chọn khóa học</strong>
                                    <span>Chỉ giảm cho khóa chọn</span>
                                </div>
                            </label>

                            <label class="coupon-tab-scope-card {{ old('apply_scope', $defaultScope) === 'categories' ? 'active' : '' }}" onclick="selectScope('categories')">
                                <input type="radio" name="apply_scope" value="categories" @checked(old('apply_scope', $defaultScope) === 'categories') style="display:none;">
                                <div class="coupon-tab-scope-icon"><i class="fa fa-th-large"></i></div>
                                <div class="coupon-tab-scope-info">
                                    <strong>Chọn danh mục</strong>
                                    <span>Theo danh mục chương trình</span>
                                </div>
                            </label>
                        </div>
                        @error('apply_scope')
                            <div class="coupon-field-error"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div id="couponCoursePanel" class="coupon-picker-panel">
                    <div class="coupon-field">
                        <label>Chọn các khóa học áp dụng</label>
                        <div class="coupon-picker-toolbar">
                            <input type="text" id="couponCourseSearch" class="coupon-input coupon-picker-search" placeholder="Tìm khóa học theo tên hoặc học phí...">
                            <button type="button" class="coupon-picker-btn" onclick="setVisibleCourses(true)"><i class="fa fa-check-square-o"></i> Chọn kết quả</button>
                            <button type="button" class="coupon-picker-btn" onclick="setVisibleCourses(false)"><i class="fa fa-square-o"></i> Bỏ chọn kết quả</button>
                        </div>
                        <div id="couponCourseList" class="coupon-picker-list">
                            @foreach($courses as $course)
                                <label class="coupon-picker-item" data-course-item data-search="{{ $course->search_text }}">
                                    <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" @checked(in_array($course->id, old('course_ids', []))) onchange="updateCourseSelectionCount()">
                                    <span>
                                         <strong>{{ $course->ten }}</strong>
                                        <span>{{ $course->price_label }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div id="couponCourseEmpty" class="coupon-picker-empty">Không tìm thấy khóa học phù hợp.</div>
                        <div class="coupon-help">Đã chọn: <strong id="couponCourseCount" style="color:var(--primary-color)">0</strong> khóa học.</div>
                        @error('course_ids')
                            <div class="coupon-field-error" style="margin-top:6px"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div id="couponCategoryPanel" class="coupon-picker-panel">
                    <div class="coupon-field">
                        <label>Chọn các danh mục áp dụng</label>
                        <div class="coupon-picker-toolbar">
                            <input type="text" id="couponCategorySearch" class="coupon-input coupon-picker-search" placeholder="Tìm danh mục theo tên hoặc loại...">
                            <button type="button" class="coupon-picker-btn" onclick="setVisibleCategories(true)"><i class="fa fa-check-square-o"></i> Chọn kết quả</button>
                            <button type="button" class="coupon-picker-btn" onclick="setVisibleCategories(false)"><i class="fa fa-square-o"></i> Bỏ chọn kết quả</button>
                        </div>
                        <div id="couponCategoryList" class="coupon-picker-list">
                            @foreach($categories as $category)
                                <label class="coupon-picker-item" data-category-item data-search="{{ $category->search_text }}">
                                    <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id, old('category_ids', []))) onchange="updateCategorySelectionCount()">
                                    <span>
                                        <strong>{{ $category->ten }}</strong>
                                        <span>{{ $category->type_label }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div id="couponCategoryEmpty" class="coupon-picker-empty">Không tìm thấy danh mục phù hợp.</div>
                        <div class="coupon-help">Đã chọn: <strong id="couponCategoryCount" style="color:var(--primary-color)">0</strong> danh mục.</div>
                        @error('category_ids')
                            <div class="coupon-field-error" style="margin-top:6px"><i class="fa fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="margin-top:16px">
                    <label style="display:inline-flex;gap:8px;align-items:center;font-size:13.5px;color:#334155;cursor:pointer;font-weight:600">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1')) style="accent-color:var(--primary-color);width:16px;height:16px">
                        Kích hoạt mã ngay sau khi tạo
                    </label>
                </div>
            </div>
            <div class="coupon-modal-footer">
                <button type="button" class="coupon-modal-btn-cancel" onclick="closeCreateCouponModal()">Hủy</button>
                <button type="submit" class="coupon-modal-btn-submit" id="btnSubmitCreateCoupon">
                    <i class="fa fa-plus"></i> Tạo voucher
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deleteCouponModal" class="coupon-modal-backdrop">
    <div class="coupon-modal coupon-modal-sm" style="overflow:hidden;max-width:440px;position:relative">
        <button type="button" class="coupon-modal-close" onclick="closeDeleteModal()" style="position:absolute;top:16px;right:18px;z-index:10;">&times;</button>
        <form id="deleteCouponForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="coupon-modal-body" style="text-align:center;padding:34px 28px 24px">
                <div style="display:inline-flex;align-items:center;justify-content:center;width:54px;height:54px;border-radius:50%;background:#fef2f2;color:#ef4444;font-size:24px;margin-bottom:14px">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <h3 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 8px">Xác nhận xóa mã giảm giá</h3>
                <p style="font-size:14px;color:#64748b;margin:0 0 16px;line-height:1.5">Bạn có chắc chắn muốn xóa mã giảm giá này không?</p>
                <div style="display:inline-block;padding:10px 22px;background:#fef2f2;border:1.5px solid #fecaca;border-radius:12px;margin-bottom:14px">
                    <strong id="deleteCouponCodeText" style="font-size:17px;font-weight:800;color:#991b1b;letter-spacing:0.5px">CODE</strong>
                </div>
                <p style="font-size:12.5px;color:#94a3b8;margin:0">Hành động này không thể hoàn tác.</p>
            </div>
            <div class="coupon-modal-footer" style="background:#ffffff;border-top:1px solid #f1f5f9;">
                <button type="button" class="coupon-modal-btn-cancel" onclick="closeDeleteModal()">Hủy bỏ</button>
                <button type="submit" class="coupon-modal-btn-delete" id="btnSubmitDeleteCoupon">
                    <i class="fa fa-trash"></i> Xóa ngay
                </button>
            </div>
        </form>
    </div>
</div>

<div id="noticeModal" class="coupon-modal-backdrop">
    <div class="coupon-modal coupon-modal-sm" style="overflow:hidden;max-width:420px;position:relative">
        <button type="button" class="coupon-modal-close" onclick="closeNoticeModal()" style="position:absolute;top:16px;right:18px;z-index:10;">&times;</button>
        <div class="coupon-modal-body" style="text-align:center;padding:34px 28px 24px">
            <div id="noticeModalIcon" style="display:inline-flex;align-items:center;justify-content:center;width:54px;height:54px;border-radius:50%;background:#fef3c7;color:#d97706;font-size:24px;margin-bottom:14px">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
            <h3 id="noticeModalTitle" style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 8px">Thông báo</h3>
            <p id="noticeModalMessage" style="font-size:14px;color:#64748b;margin:0 0 20px;line-height:1.5">Nội dung thông báo</p>
            <button type="button" class="coupon-modal-btn-submit" onclick="closeNoticeModal()" style="width:100%;justify-content:center;height:42px;border-radius:10px">Đóng</button>
        </div>
    </div>
</div>

<script>
const JS_CONSTANTS = @json($jsConstants);

function selectScope(scopeValue) {
    const targetRadio = document.querySelector('input[name="apply_scope"][value="' + scopeValue + '"]');
    
    if (targetRadio) {
        targetRadio.checked = true;
    }

    toggleCouponScope();
}

function openCreateCouponModal() {
    const modal = document.getElementById('createCouponModal');
    const form = document.getElementById('createCouponForm');
    const modalTitle = document.getElementById('couponModalTitle');
    const submitBtn = document.getElementById('btnSubmitCreateCoupon');

    if (form) {
        form.reset();
        form.action = "{{ route('ad.center.coupons.store') }}";
    }

    if (modalTitle) {
        modalTitle.innerHTML = '<span class="coupon-modal-header-icon-badge"><i class="fa fa-ticket"></i></span> <span id="couponModalTitleText">Tạo Mã Khuyến Mãi Mới</span>';
    }

    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa fa-plus"></i> Tạo voucher';
    }

    const purposeSelect = form ? form.querySelector('select[name="coupon_purpose"]') : null;
    
    if (purposeSelect) {
        purposeSelect.value = 'public';
        
        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(purposeSelect);
        }
    }

    const typeSelect = form ? form.querySelector('select[name="type"]') : null;
    if (typeSelect) {
        typeSelect.value = 'percent';
        
        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(typeSelect);
        }
    }

    const startsInput = form ? form.querySelector('[name="starts_at"]') : null;
    const expiresInput = form ? form.querySelector('[name="expires_at"]') : null;
    
    if (window.CenterFormDate) {
        if (startsInput) window.CenterFormDate.clear(startsInput);
        
        if (expiresInput) window.CenterFormDate.clear(expiresInput);
    }

    document.querySelectorAll('#couponCourseList input[type="checkbox"]').forEach(cb => cb.checked = false);
    document.querySelectorAll('#couponCategoryList input[type="checkbox"]').forEach(cb => cb.checked = false);
    updateCourseSelectionCount();
    updateCategorySelectionCount();
    selectScope('all');
    updateCouponPurposeHelp();
    updateCouponTypeHelper();

    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function showNoticeModal(message, type = 'warning', title = 'Thông báo') {
    const modal = document.getElementById('noticeModal');
    const msgEl = document.getElementById('noticeModalMessage');
    const titleEl = document.getElementById('noticeModalTitle');
    const iconEl = document.getElementById('noticeModalIcon');

    if (msgEl) msgEl.textContent = message;
    
    if (titleEl) titleEl.textContent = title;

    if (iconEl) {
        if (type === 'error') {
            iconEl.style.background = '#fef2f2';
            iconEl.style.color = '#ef4444';
            iconEl.innerHTML = '<i class="fa fa-times-circle"></i>';
        } else if (type === 'success') {
            iconEl.style.background = '#dcfce7';
            iconEl.style.color = '#15803d';
            iconEl.innerHTML = '<i class="fa fa-check-circle"></i>';
        } else {
            iconEl.style.background = '#fef3c7';
            iconEl.style.color = '#d97706';
            iconEl.innerHTML = '<i class="fa fa-exclamation-triangle"></i>';
        }
    }

    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeNoticeModal() {
    const modal = document.getElementById('noticeModal');

    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function openEditCouponModal(couponId) {
    const modal = document.getElementById('createCouponModal');
    const form = document.getElementById('createCouponForm');
    const modalTitle = document.getElementById('couponModalTitle');
    const submitBtn = document.getElementById('btnSubmitCreateCoupon');

    if (!modal || !form) return;

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tải...';
    }

    fetch('/admincp/center/coupons/' + couponId + '/edit', {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(res => {
        if (!res.success || !res.data) {
            showNoticeModal('Không tìm thấy dữ liệu mã giảm giá.', 'warning');

            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa fa-plus"></i> Tạo voucher';
            }

            return;
        }

        const coupon = res.data.coupon;
        const courseIds = res.data.course_ids || [];
        const categoryIds = res.data.category_ids || [];

        form.action = '/admincp/center/coupons/' + couponId;

        if (modalTitle) {
            modalTitle.innerHTML = '<span class="coupon-modal-header-icon-badge"><i class="fa fa-pencil"></i></span> <span id="couponModalTitleText">Chỉnh Sửa Mã Khuyến Mãi #' + coupon.code + '</span>';
        }

        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-check"></i> Lưu thay đổi';
        }

        form.querySelector('[name="code"]').value = coupon.code || '';
        form.querySelector('[name="value"]').value = coupon.value || 0;
        form.querySelector('[name="min_order"]').value = coupon.min_order || 0;
        form.querySelector('[name="max_discount"]').value = coupon.max_discount !== null ? coupon.max_discount : '';
        form.querySelector('[name="max_uses"]').value = coupon.max_uses || 0;
        form.querySelector('[name="assigned_masv"]').value = coupon.assigned_masv || '';
        form.querySelector('[name="description"]').value = coupon.description || '';

        const purposeSelect = form.querySelector('select[name="coupon_purpose"]');
        
        if (purposeSelect) {
            purposeSelect.value = coupon.coupon_purpose || 'public';
            
            if (window.CenterFormSelect) {
                window.CenterFormSelect.sync(purposeSelect);
            }
        }

        const typeSelect = form.querySelector('select[name="type"]');
        
        if (typeSelect) {
            typeSelect.value = coupon.type || 'percent';
            
            if (window.CenterFormSelect) {
                window.CenterFormSelect.sync(typeSelect);
            }
        }

        const startsInput = form.querySelector('[name="starts_at"]');
        const expiresInput = form.querySelector('[name="expires_at"]');

        if (startsInput) {
            startsInput.value = coupon.starts_at ? coupon.starts_at.substring(0, 10) : '';
            
            if (window.CenterFormDate) {
                window.CenterFormDate.sync(startsInput);
            }
        }

        if (expiresInput) {
            expiresInput.value = coupon.expires_at ? coupon.expires_at.substring(0, 10) : '';
            
            if (window.CenterFormDate) {
                window.CenterFormDate.sync(expiresInput);
            }
        }

        const activeCheckbox = form.querySelector('[name="is_active"]');

        if (activeCheckbox) {
            activeCheckbox.checked = parseInt(coupon.is_active) === 1;
        }

        selectScope(coupon.apply_scope || 'all');

        document.querySelectorAll('#couponCourseList input[type="checkbox"]').forEach(cb => {
            cb.checked = courseIds.includes(parseInt(cb.value));
        });

        document.querySelectorAll('#couponCategoryList input[type="checkbox"]').forEach(cb => {
            cb.checked = categoryIds.includes(parseInt(cb.value));
        });

        updateCourseSelectionCount();
        updateCategorySelectionCount();
        updateCouponPurposeHelp();
        updateCouponTypeHelper();

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    })
    .catch(err => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-plus"></i> Tạo voucher';
        }

        showNoticeModal('Không thể kết nối máy chủ để tải dữ liệu.', 'error');
    });
}

function closeCreateCouponModal() {
    const modal = document.getElementById('createCouponModal');
    
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function openDeleteModal(couponId, couponCode) {
    const modal = document.getElementById('deleteCouponModal');
    const form = document.getElementById('deleteCouponForm');
    const codeText = document.getElementById('deleteCouponCodeText');

    if (modal && form && codeText) {
        const destroyUrl = "{{ route('ad.center.coupons.destroy', ['id' => ':id']) }}".replace(':id', couponId);
        form.action = destroyUrl;
        codeText.textContent = couponCode;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteCouponModal');
    
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function toggleCouponScope() {
    const selectedRadio = document.querySelector('input[name="apply_scope"]:checked');
    
    if (!selectedRadio) return;
    
    const selected = selectedRadio.value;
    
    document.querySelectorAll('.coupon-tab-scope-card').forEach(card => {
        const input = card.querySelector('input[name="apply_scope"]');
        
        if (input && input.value === selected) {
            card.classList.add('active');
        } else {
            card.classList.remove('active');
        }
    });

    const coursePanel = document.getElementById('couponCoursePanel');
    const categoryPanel = document.getElementById('couponCategoryPanel');

    if (coursePanel) {
        coursePanel.style.display = selected === JS_CONSTANTS.SCOPE_COURSES ? 'block' : 'none';
    }
    
    if (categoryPanel) {
        categoryPanel.style.display = selected === JS_CONSTANTS.SCOPE_CATEGORIES ? 'block' : 'none';
    }
}

function updateCouponTypeHelper() {
    const typeSelect = document.querySelector('select[name="type"]');
    const valueInput = document.querySelector('input[name="value"]');

    if (!typeSelect || !valueInput) return;

    if (typeSelect.value === 'percent') {
        valueInput.placeholder = 'Ví dụ: 20 (%)';
        valueInput.max = '100';
    } else {
        valueInput.placeholder = 'Ví dụ: 50000 (VNĐ)';
        valueInput.removeAttribute('max');
    }
}

function updateCouponPurposeHelp() {
    const select = document.querySelector('select[name="coupon_purpose"]');
    const help = document.getElementById('couponPurposeHelp');
    const masvField = document.getElementById('assignedMasvInput') ? document.getElementById('assignedMasvInput').closest('.coupon-field') : null;
    const masvLabel = masvField ? masvField.querySelector('label') : null;
    const masvInput = document.getElementById('assignedMasvInput');

    if (!select || !help) return;

    if (select.value === JS_CONSTANTS.PURPOSE_REWARD_TEMPLATE) {
        help.innerHTML = '<i class="fa fa-info-circle"></i> Dùng làm <strong>Mẫu phát thưởng BXH</strong> cho hệ thống tự động sinh voucher khi học viên đạt Top. Mã này không dùng trực tiếp tại giỏ hàng.';
        
        if (masvLabel) masvLabel.innerHTML = 'Gán Mã SV (Học viên)';
        
        if (masvInput) masvInput.placeholder = 'Không áp dụng cho mẫu thưởng';
    } else if (select.value === JS_CONSTANTS.PURPOSE_PERSONAL_REWARD) {
        help.innerHTML = '<i class="fa fa-lock"></i> Dùng cấp <strong>Thưởng riêng Học viên</strong> theo Mã SV. Chỉ học viên được gán Mã SV mới có thể áp dụng ở giỏ hàng.';
        
        if (masvLabel) masvLabel.innerHTML = 'Gán Mã SV (Học viên) <span style="color:#ef4444;font-weight:bold">*</span>';
        
        if (masvInput) masvInput.placeholder = 'Bắt buộc: Nhập Mã SV...';
    } else {
        help.innerHTML = '<i class="fa fa-globe"></i> Mã <strong>Công khai</strong> có thể nhập trực tiếp ở giỏ hàng nếu mã đang mở và còn lượt sử dụng.';
        
        if (masvLabel) masvLabel.innerHTML = 'Gán Mã SV (Học viên)';
        
        if (masvInput) masvInput.placeholder = 'Nhập Mã SV (tùy chọn)...';
    }
}

function filterCouponCourses() {
    const searchInput = document.getElementById('couponCourseSearch');
    const emptyState = document.getElementById('couponCourseEmpty');
    const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const items = document.querySelectorAll('[data-course-item]');
    let visibleCount = 0;

    items.forEach((item) => {
        const searchText = item.getAttribute('data-search') || '';
        const isVisible = !keyword || searchText.toLowerCase().includes(keyword);
        item.style.display = isVisible ? 'flex' : 'none';
        
        if (isVisible) visibleCount++;
    });

    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

function setVisibleCourses(checked) {
    document.querySelectorAll('[data-course-item]').forEach((item) => {
        if (item.style.display === 'none') return;
        
        const checkbox = item.querySelector('input[type="checkbox"]');
        
        if (checkbox) checkbox.checked = checked;
    });
    updateCourseSelectionCount();
}

function updateCourseSelectionCount() {
    const counter = document.getElementById('couponCourseCount');
    
    if (counter) {
        counter.textContent = document.querySelectorAll('input[name="course_ids[]"]:checked').length;
    }
}

function filterCouponCategories() {
    const searchInput = document.getElementById('couponCategorySearch');
    const emptyState = document.getElementById('couponCategoryEmpty');
    const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const items = document.querySelectorAll('[data-category-item]');
    let visibleCount = 0;

    items.forEach((item) => {
        const searchText = item.getAttribute('data-search') || '';
        const isVisible = !keyword || searchText.toLowerCase().includes(keyword);
        item.style.display = isVisible ? 'flex' : 'none';
        
        if (isVisible) visibleCount++;
    });

    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

function setVisibleCategories(checked) {
    document.querySelectorAll('[data-category-item]').forEach((item) => {
        if (item.style.display === 'none') return;
        
        const checkbox = item.querySelector('input[type="checkbox"]');
        
        if (checkbox) checkbox.checked = checked;
    });
    updateCategorySelectionCount();
}

function updateCategorySelectionCount() {
    const counter = document.getElementById('couponCategoryCount');
    
    if (counter) {
        counter.textContent = document.querySelectorAll('input[name="category_ids[]"]:checked').length;
    }
}

let studentSearchTimer = null;
const masvInput = document.getElementById('assignedMasvInput');
const studentResultsBox = document.getElementById('studentSearchResults');

if (masvInput && studentResultsBox) {
    masvInput.addEventListener('input', function() {
        clearTimeout(studentSearchTimer);
        const query = masvInput.value.trim();

        if (query.length < 2) {
            studentResultsBox.style.display = 'none';
            studentResultsBox.innerHTML = '';
            return;
        }

        studentSearchTimer = setTimeout(function() {
            fetch("{{ route('ad.center.coupons.search_students') }}?q=" + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    studentResultsBox.innerHTML = '';
                    
                    if (data && data.length > 0) {
                        data.forEach(student => {
                            const item = document.createElement('div');
                            item.className = 'coupon-student-item';
                            const fullName = ((student.hodem || '') + ' ' + (student.ten || '')).trim();
                            item.innerHTML = '<strong>' + student.masv + '</strong> - ' + fullName + ' (' + (student.email || 'N/A') + ')';
                            item.addEventListener('click', function() {
                                masvInput.value = student.masv;
                                studentResultsBox.style.display = 'none';
                            });
                            studentResultsBox.appendChild(item);
                        });
                        studentResultsBox.style.display = 'block';
                    } else {
                        studentResultsBox.style.display = 'none';
                    }
                })
                .catch(() => {
                    studentResultsBox.style.display = 'none';
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!masvInput.contains(e.target) && !studentResultsBox.contains(e.target)) {
            studentResultsBox.style.display = 'none';
        }
    });
}

const courseSearch = document.getElementById('couponCourseSearch');

if (courseSearch) {
    courseSearch.addEventListener('input', filterCouponCourses);
}

const categorySearch = document.getElementById('couponCategorySearch');

if (categorySearch) {
    categorySearch.addEventListener('input', filterCouponCategories);
}

const createForm = document.getElementById('createCouponForm');

if (createForm) {
    createForm.addEventListener('submit', function(e) {
        const isCreate = !createForm.action.match(/\/coupons\/\d+$/);
        const typeSelect = createForm.querySelector('[name="type"]');
        const type = typeSelect ? typeSelect.value : 'percent';
        const valueInput = createForm.querySelector('[name="value"]');
        const value = valueInput ? parseFloat(valueInput.value) : 0;
        const startsInput = createForm.querySelector('[name="starts_at"]');
        const expiresInput = createForm.querySelector('[name="expires_at"]');
        const startsVal = startsInput ? startsInput.value : '';
        const expiresVal = expiresInput ? expiresInput.value : '';
        const scopeRadio = createForm.querySelector('input[name="apply_scope"]:checked');
        const scope = scopeRadio ? scopeRadio.value : 'all';
        const purposeSelect = createForm.querySelector('[name="coupon_purpose"]');
        const purpose = purposeSelect ? purposeSelect.value : 'public';
        const masvInputEl = createForm.querySelector('[name="assigned_masv"]');
        const masv = masvInputEl ? masvInputEl.value.trim() : '';

        const now = new Date();
        const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();

        if (type === 'percent' && value > 100) {
            e.preventDefault();
            showNoticeModal('Giảm giá theo phần trăm không được vượt quá 100%.', 'warning');
            return;
        }

        if (purpose === JS_CONSTANTS.PURPOSE_PERSONAL_REWARD && !masv) {
            e.preventDefault();
            showNoticeModal('Vui lòng nhập Mã SV khi chọn mục đích Thưởng riêng học viên.', 'warning');
            return;
        }

        if (scope === JS_CONSTANTS.SCOPE_COURSES) {
            const checkedCourses = createForm.querySelectorAll('input[name="course_ids[]"]:checked');
            
            if (checkedCourses.length === 0) {
                e.preventDefault();
                showNoticeModal('Vui lòng chọn ít nhất một khóa học áp dụng khi chọn phạm vi Theo khóa học.', 'warning');
                
                return;
            }
        }

        if (scope === JS_CONSTANTS.SCOPE_CATEGORIES) {
            const checkedCategories = createForm.querySelectorAll('input[name="category_ids[]"]:checked');
            
            if (checkedCategories.length === 0) {
                e.preventDefault();
                showNoticeModal('Vui lòng chọn ít nhất một danh mục áp dụng khi chọn phạm vi Theo danh mục.', 'warning');
                
                return;
            }
        }

        if (isCreate && startsVal) {
            const startsTime = new Date(startsVal).getTime();
            
            if (startsTime < todayStart) {
                e.preventDefault();
                showNoticeModal('Ngày bắt đầu hiệu lực không được ở trong quá khứ.', 'warning');
                
                return;
            }
        }

        if (isCreate && expiresVal) {
            const expiresTime = new Date(expiresVal).getTime();
            
            if (expiresTime <= now.getTime()) {
                e.preventDefault();
                showNoticeModal('Ngày hết hạn phải sau thời điểm hiện tại.', 'warning');
                
                return;
            }
        }

        if (startsVal && expiresVal) {
            const startsTime = new Date(startsVal).getTime();
            const expiresTime = new Date(expiresVal).getTime();
            
            if (expiresTime <= startsTime) {
                e.preventDefault();
                showNoticeModal('Ngày hết hạn phải sau ngày bắt đầu hiệu lực.', 'warning');
                
                return;
            }
        }

        const btn = document.getElementById('btnSubmitCreateCoupon');
        
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
        }
    });
}

const deleteForm = document.getElementById('deleteCouponForm');

if (deleteForm) {
    deleteForm.addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmitDeleteCoupon');
        
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xóa...';
        }
    });
}

const purposeSelectEl = document.querySelector('select[name="coupon_purpose"]');

if (purposeSelectEl) {
    purposeSelectEl.addEventListener('change', updateCouponPurposeHelp);
}

const typeSelectEl = document.querySelector('select[name="type"]');

if (typeSelectEl) {
    typeSelectEl.addEventListener('change', updateCouponTypeHelper);
}

toggleCouponScope();
updateCouponPurposeHelp();
updateCouponTypeHelper();
filterCouponCourses();
updateCourseSelectionCount();
filterCouponCategories();
updateCategorySelectionCount();

@if($errors->any())
    openCreateCouponModal();
@endif
</script>
@endsection

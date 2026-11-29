@extends("trungtam.center_admin_master")
@section("title", "Khách vãng lai (Leads)")

@php
    $hasFilters = collect($filters ?? [])->except(['per_page'])->filter(function ($value) {
        return $value !== null && $value !== '';
    })->isNotEmpty();
@endphp

@section("content")
<link rel="stylesheet" href="{{ asset('css/center-form-select.css') }}">
<script src="{{ asset('js/center-form-select.js') }}"></script>
<style>
:root {
    --lead-primary: var(--primary-color, #dc2626);
    --lead-primary-dark: var(--primary-dark, #991b1b);
    --lead-primary-light: var(--primary-light, #ef4444);
    --lead-primary-rgb: var(--primary-rgb, 220, 38, 38);
    --lead-radius: 20px;
}

.lead-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    padding-bottom: 30px;
}
.lead-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 0;
    padding: 24px 28px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 62%, var(--primary-light, #3B82F6) 100%);
    box-shadow: 0 12px 28px rgba(var(--primary-rgb, 30, 58, 138), .22);
    color: #fff;
}
.lead-hero::before, .lead-hero::after {
    position: absolute;
    right: -28px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
    content: '';
    pointer-events: none;
}
.lead-hero::before { top: -100px; width: 230px; height: 230px; }
.lead-hero::after { right: 72px; bottom: -118px; width: 180px; height: 180px; }
.lead-hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}
.lead-hero-title {
    display: flex;
    align-items: center;
    min-width: 0;
    gap: 14px;
}
.lead-hero-icon {
    display: inline-flex;
    flex: 0 0 44px;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 13px;
    background: rgba(255,255,255,.15);
    font-size: 19px;
}
.lead-hero h3 {
    margin: 0 0 4px;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.2;
    color: #fff;
}
.lead-hero p {
    margin: 0;
    font-size: 13px;
    font-weight: 500;
    opacity: .86;
    color: rgba(255,255,255,.9);
}
.lead-hero-action {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 42px;
    padding: 0 18px;
    border: 1px solid rgba(255,255,255,.32);
    border-radius: 11px;
    background: rgba(255,255,255,.12);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    transition: background-color .2s ease, transform .2s ease;
    cursor: pointer;
    text-decoration: none;
}
.lead-hero-action:hover {
    background: rgba(255,255,255,.2);
    transform: translateY(-1px);
    color: #fff;
}

.lead-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 4px;
}
.lead-stat {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: var(--lead-radius);
    padding: 20px 22px;
    display: flex;
    gap: 16px;
    align-items: center;
    min-height: 90px;
    transition: all 0.25s ease;
}
.lead-stat:hover {
    border-color: var(--lead-primary);
    box-shadow: 0 10px 30px rgba(var(--lead-primary-rgb), 0.12);
    transform: translateY(-3px);
}
.lead-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex: 0 0 48px;
}
.lead-stat-icon.red { background: #fef2f2; color: #ef4444; }
.lead-stat-icon.blue { background: #eff6ff; color: #3b82f6; }
.lead-stat-icon.purple { background: #f5f3ff; color: #8b5cf6; }
.lead-stat-icon.green { background: #ecfdf5; color: #10b981; }

.lead-stat h3 {
    margin: 0;
    font-size: 24px;
    font-weight: 900;
    color: #0f172a;
}
.lead-stat p {
    margin: 4px 0 0;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}



.lead-panel {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(49, 16, 66, 0.04), 0 1px 3px rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(226, 232, 240, 0.9);
    padding: 20px 24px;
    margin-bottom: 4px;
}
.lead-panel-title {
    font-size: 16px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.lead-panel-title i {
    color: var(--lead-primary);
}

.lead-toolbar {
    margin-bottom: 4px;
    background: #ffffff;
    padding: 0;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(49, 16, 66, 0.04), 0 1px 3px rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(226, 232, 240, 0.9);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.lead-toolbar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 24px 14px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.2s ease;
    margin-bottom: 0;
}
.lead-toolbar-header:hover {
    background-color: #fafbfc;
}
.lead-toolbar-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15px;
    font-weight: 800;
    color: #1e293b;
}
.lead-toolbar-title i {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    background: linear-gradient(135deg, var(--lead-primary), var(--lead-primary-dark));
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(var(--lead-primary-rgb), 0.25);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.lead-toolbar-content {
    padding: 16px 24px 14px 24px;
    transition: opacity 0.25s ease;
}

.lead-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    height: 42px !important;
    padding: 0 18px !important;
    border-radius: 12px !important;
    border: 1.5px solid transparent !important;
    font-weight: 700 !important;
    font-size: 13.5px !important;
    line-height: 1 !important;
    box-sizing: border-box !important;
    text-decoration: none !important;
    cursor: pointer !important;
    margin: 0 !important;
    vertical-align: middle !important;
    transition: all 0.2s ease !important;
}
.lead-btn-primary {
    background: linear-gradient(135deg, var(--lead-primary), var(--lead-primary-dark)) !important;
    color: #ffffff !important;
    border-color: transparent !important;
    box-shadow: 0 4px 14px rgba(var(--lead-primary-rgb), 0.25) !important;
}
.lead-btn-primary:hover, .lead-btn-primary:focus {
    background: linear-gradient(135deg, var(--lead-primary-dark), #7f1d1d) !important;
    box-shadow: 0 6px 18px rgba(var(--lead-primary-rgb), 0.35) !important;
    transform: translateY(-2px) !important;
    color: #ffffff !important;
}
.lead-btn-success {
    background: #ffffff !important;
    color: var(--lead-primary) !important;
    border-color: var(--lead-primary) !important;
    box-shadow: 0 2px 8px rgba(var(--lead-primary-rgb), 0.12) !important;
}
.lead-btn-success:hover, .lead-btn-success:focus {
    background: rgba(var(--lead-primary-rgb), 0.08) !important;
    border-color: var(--lead-primary-dark) !important;
    color: var(--lead-primary-dark) !important;
    box-shadow: 0 4px 14px rgba(var(--lead-primary-rgb), 0.2) !important;
    transform: translateY(-2px) !important;
}
.lead-btn-muted {
    background: #f8fafc !important;
    color: #475569 !important;
    border-color: #e2e8f0 !important;
}
.lead-btn-muted:hover, .lead-btn-muted:focus {
    background: #ffffff !important;
    border-color: var(--lead-primary) !important;
    color: var(--lead-primary) !important;
}

.lead-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.lead-filter-wrap {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    background: #ffffff;
    margin-top: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.lead-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 900px;
}
.lead-table thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 16px;
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
}
.lead-table tbody td {
    padding: 16px 16px;
    border-bottom: 1px solid #eef2f7;
    vertical-align: middle;
    color: #334155;
    font-size: 13.5px;
}
.lead-table tbody tr {
    transition: background 0.15s ease;
}
.lead-table tbody tr:hover td {
    background: rgba(var(--lead-primary-rgb), 0.03);
}
.lead-table tbody tr:last-child td {
    border-bottom: none;
}

.lead-participant strong {
    display: block;
    font-size: 14px;
    color: #0f172a;
    font-weight: 700;
}
.lead-muted {
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
}
.lead-ellipsis {
    max-width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

.lead-exam-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
    max-width: 100%;
}
.lead-exam-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.lead-exam-icon {
    color: var(--lead-primary);
    font-size: 11px;
    flex-shrink: 0;
}
.lead-exam-more {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-top: 2px;
}
.lead-exam-toggle-btn {
    background: none;
    border: none;
    color: var(--lead-primary);
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    padding: 2px 0;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.15s ease;
    margin-top: 2px;
}
.lead-exam-toggle-btn:hover {
    color: var(--lead-primary-dark);
    text-decoration: underline;
}
.lead-exam-toggle-btn i {
    font-size: 10px;
    transition: transform 0.2s ease;
}

.lead-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1.2;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.lead-badge i {
    font-size: 10.5px;
}
.lead-new {
    background: rgba(var(--lead-primary-rgb), 0.08);
    color: var(--lead-primary);
    border: 1px solid rgba(var(--lead-primary-rgb), 0.25);
}
.lead-contacted {
    background: #fffbe6;
    color: #b45309;
    border: 1px solid #fde68a;
}
.lead-converted {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.lead-rejected {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #cbd5e1;
}

.lead-type {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.lead-type-student { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.lead-type-guest {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}

.lead-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1.2;
    box-sizing: border-box;
    text-align: center;
    transition: all 0.2s ease;
}
.lead-chip i {
    font-size: 11px;
}
.lead-chip-source {
    background: #f0fdf4;
    color: #166534;
    border: 1.5px solid #bbf7d0;
}
.lead-chip-internal {
    background: #f0f9ff;
    color: #0369a1;
    border: 1.5px solid #bae6fd;
}

.lead-link-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    text-decoration: none;
    margin-right: 2px;
    font-size: 13px;
    transition: all 0.2s ease;
    cursor: pointer;
}
.lead-link-info { background: #eff6ff; color: #2563eb; }
.lead-link-info:hover { background: #2563eb; color: #ffffff; transform: translateY(-1px); }

.lead-link-success { background: #ecfdf5; color: #059669; }
.lead-link-success:hover { background: #059669; color: #ffffff; transform: translateY(-1px); }

.lead-link-dark { background: #f1f5f9; color: #475569; }
.lead-link-dark:hover { background: #475569; color: #ffffff; transform: translateY(-1px); }

.lead-status-form-auto {
    display: inline-flex;
    align-items: center;
    margin: 0;
}

.center-form-select.lead-status-select-wrap {
    display: inline-block;
    width: auto;
    min-width: 105px;
}
.center-form-select.lead-status-select-wrap .center-form-select__button {
    height: 30px !important;
    padding: 0 10px !important;
    border-radius: 999px !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
}

.center-form-select.lead-status-select-wrap.status-new .center-form-select__button {
    background: #f1f5f9 !important;
    border-color: #cbd5e1 !important;
    color: #475569 !important;
}

.center-form-select.lead-status-select-wrap.status-contacted .center-form-select__button {
    background: #fffbe6 !important;
    border-color: #fde68a !important;
    color: #b45309 !important;
}

.center-form-select.lead-status-select-wrap.status-rejected .center-form-select__button {
    background: #fff1f2 !important;
    border-color: #fecdd3 !important;
    color: #e11d48 !important;
}

.center-form-select.lead-status-select-wrap .center-form-select__menu {
    min-width: 135px;
    width: max-content;
    left: 50%;
    transform: translateX(-50%);
}

.lead-status-select-wrap.status-converted {
    background: #ecfdf5;
    border: 1.5px solid #a7f3d0;
    color: #047857;
}

.lead-status-select-badge {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    border: none;
    background: transparent;
    font-size: 11.5px;
    font-weight: 800;
    color: inherit;
    padding: 5px 26px 5px 12px;
    border-radius: 999px;
    cursor: pointer;
    outline: none;
    line-height: 1.2;
}

.lead-status-select-badge option {
    background: #ffffff;
    color: #1e293b;
    font-weight: 600;
    padding: 8px;
}

.lead-status-arrow {
    position: absolute;
    right: 10px;
    pointer-events: none;
    font-size: 9px;
    color: inherit;
    opacity: 0.85;
}

.lead-empty {
    padding: 56px 20px;
    text-align: center;
    color: #64748b;
}
.lead-empty-icon {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 14px;
    display: block;
}
.lead-empty-title {
    font-weight: 800;
    font-size: 16px;
    color: #334155;
    margin-bottom: 4px;
}
.lead-empty-desc {
    font-size: 13px;
    color: #94a3b8;
}

.lead-alert {
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}
.lead-alert-success {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.lead-alert-error {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecdd3;
}

.qb-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 15px;
}
.qb-sidebar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.qb-sidebar-title {
    font-size: 12px;
    font-weight: 800;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.qb-sidebar-title i {
    color: var(--lead-primary);
}
.qb-workspace-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 15px;
    min-width: 0;
}
.qb-fields-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 10px;
}
.qb-field-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    cursor: grab;
    transition: all 0.2s ease;
    user-select: none;
}
.qb-field-item:hover {
    border-color: var(--lead-primary);
    background: rgba(var(--lead-primary-rgb), 0.04);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(var(--lead-primary-rgb), 0.08);
}
.qb-field-item:active {
    cursor: grabbing;
    opacity: 0.6;
}
.qb-field-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}
.qb-field-info i {
    color: var(--lead-primary);
    font-size: 14px;
    width: 16px;
    text-align: center;
}
.qb-field-add-btn {
    background: none;
    border: none;
    color: var(--lead-primary);
    cursor: pointer;
    font-size: 12px;
    width: 24px;
    height: 24px;
    padding: 0;
    margin: 0 0 0 auto;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    transition: background 0.15s;
    flex-shrink: 0;
}
.qb-field-add-btn i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    margin: 0;
}
.qb-field-add-btn:hover {
    background: rgba(var(--lead-primary-rgb), 0.1);
}
.qb-workspace {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px;
    min-height: 220px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    position: relative;
    transition: all 0.2s ease;
}
.qb-workspace.workspace-dragover {
    border-color: var(--lead-primary);
    background: rgba(var(--lead-primary-rgb), 0.04);
    box-shadow: inset 0 0 10px rgba(var(--lead-primary-rgb), 0.08);
}
.qb-dropzone {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 36px 20px;
    text-align: center;
    color: #64748b;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    background: #fafafa;
}
.qb-dropzone.dragover {
    border-color: var(--lead-primary);
    background: rgba(var(--lead-primary-rgb), 0.04);
    color: var(--lead-primary);
}
.qb-dropzone i {
    font-size: 34px;
    margin-bottom: 4px;
    color: #cbd5e1;
}
.qb-logic-control {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 4px;
    flex-wrap: wrap;
    gap: 12px;
}
.qb-rules-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.qb-rule-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-left: 4px solid var(--lead-primary);
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    transition: all 0.2s ease;
    animation: qb-slide-in 0.2s ease-out;
}
@keyframes qb-slide-in {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
.qb-rule-card.dragging {
    opacity: 0.4;
    border-style: dashed;
}
.qb-rule-card.drag-over {
    border-top: 2px solid var(--lead-primary-dark);
    margin-top: 4px;
}
.qb-rule-handle {
    flex: 0 0 24px;
    cursor: move;
    color: #94a3b8;
    padding: 4px;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.qb-rule-label {
    flex: 0 0 170px;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 6px;
}
.qb-rule-label i {
    color: var(--lead-primary);
    font-size: 14px;
}
.qb-rule-value input {
    width: 100%;
    height: 38px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    padding: 0 10px;
    font-size: 13px;
    color: #1e293b;
    background: #f8fafc;
    transition: all 0.15s ease;
}
.qb-rule-value input:focus {
    outline: none;
    border-color: #94a3b8;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
}
.qb-rule-operator .center-form-select,
.qb-rule-value .center-form-select {
    width: 100%;
}
.qb-rule-operator .center-form-select__button,
.qb-rule-value .center-form-select__button {
    height: 38px;
    border-radius: 8px !important;
    background: #f8fafc !important;
    font-size: 13px;
}
.qb-rule-operator .center-form-select__button:focus,
.qb-rule-operator .center-form-select.is-open .center-form-select__button,
.qb-rule-value .center-form-select__button:focus,
.qb-rule-value .center-form-select.is-open .center-form-select__button {
    background: #ffffff !important;
}
.qb-rule-value-range {
    display: flex;
    align-items: center;
    gap: 8px;
}
.qb-rule-value-range span {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
    flex-shrink: 0;
}
.qb-rule-operator {
    flex: 0 0 170px;
}
.qb-rule-value {
    flex: 1;
    min-width: 0;
}
.qb-rule-delete {
    flex: 0 0 36px;
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    padding: 6px;
    font-size: 14px;
    border-radius: 6px;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}
.qb-rule-delete:hover {
    background: #fee2e2;
    color: #dc2626;
}
.qb-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 5px;
}

@media (max-width: 1200px) {
    .lead-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 991px) {
    .qb-rule-card {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        border-left: none;
        border-top: 4px solid var(--lead-primary);
        position: relative;
        padding-top: 32px;
        padding-bottom: 12px;
    }
    .qb-rule-handle {
        position: absolute;
        top: 8px;
        left: 8px;
    }
    .qb-rule-delete {
        position: absolute;
        top: 6px;
        right: 8px;
    }
    .qb-rule-label {
        flex: 0 0 auto;
        padding-left: 20px;
    }
    .qb-rule-operator {
        flex: 0 0 auto;
    }
}

@media (max-width: 640px) {
    .lead-stats {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }
    .lead-hero {
        padding: 18px 20px;
    }
    .lead-hero h3 {
        font-size: 18px;
    }
    .lead-hero-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .lead-hero-action {
        width: 100%;
        justify-content: center;
    }
    .lead-panel {
        padding: 16px;
    }
    .qb-actions > div {
        flex-direction: column;
        width: 100%;
    }
    .qb-actions .lead-btn {
        width: 100%;
    }
}

.lead-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.lead-view-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    padding: 3px;
    height: 42px;
    box-sizing: border-box;
    border-radius: 999px;
    border: 1.5px solid var(--lead-primary);
    box-shadow: 0 4px 14px rgba(var(--lead-primary-rgb), 0.08);
    gap: 0;
}

.lead-switch-pill {
    position: absolute;
    top: 3px;
    left: 3px;
    height: calc(100% - 6px);
    width: 0;
    background: var(--lead-primary);
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(var(--lead-primary-rgb), 0.35);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), width 0.3s ease;
    z-index: 1;
    pointer-events: none;
}

.lead-switch-btn {
    border: none;
    background: transparent !important;
    height: 34px;
    padding: 0 18px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    line-height: 1;
    position: relative;
    z-index: 2;
    transition: color 0.25s ease;
    box-shadow: none !important;
    margin: 0;
}

.lead-switch-btn i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    line-height: 1;
}

.lead-switch-btn:hover {
    color: var(--lead-primary);
}

.lead-switch-btn.active {
    color: #ffffff !important;
}

.lead-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
    color: #c2410c;
    margin-bottom: 14px;
}

.lead-mobile-cards,
.lead-table-wrap {
    animation: fadeInLeadView 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes fadeInLeadView {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.lead-mobile-cards {
    display: none;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

@media (max-width: 1200px) {
    .lead-mobile-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .lead-mobile-cards {
        grid-template-columns: minmax(0, 1fr);
    }
}

.lead-card-item {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    transition: all 0.25s cubic-bezier(.4, 0, .2, 1);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
}

.lead-card-item:hover {
    transform: translateY(-3px);
    border-color: rgba(var(--lead-primary-rgb), 0.3);
    box-shadow: 0 12px 30px rgba(var(--lead-primary-rgb), 0.12);
}

.lead-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}

.lead-card-name {
    font-size: 16px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.4;
}

.bt-type-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
}

.lead-card-contact {
    font-size: 12.5px;
    color: #64748b;
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 12px;
}

.lead-card-contact-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.lead-metric-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 12px;
    margin-bottom: 14px;
}

.lead-metric-card {
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 10px;
    padding: 10px 8px;
    text-align: center;
    transition: all 0.2s ease;
}

.lead-metric-card:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
}

.lead-metric-card.highlight {
    background: rgba(var(--lead-primary-rgb), 0.03);
    border-color: rgba(var(--lead-primary-rgb), 0.15);
}

.lead-metric-card.highlight:hover {
    background: rgba(var(--lead-primary-rgb), 0.05);
    border-color: var(--lead-primary);
}

.lead-metric-label {
    font-size: 9.5px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}

.lead-metric-value {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
}

.lead-metric-value.score-val {
    font-size: 18px;
    font-weight: 900;
    color: #0f172a;
}

.lead-metric-sub {
    font-size: 10px;
    color: #64748b;
    font-weight: 600;
    margin-top: 2px;
}

.lead-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    box-sizing: border-box;
    animation: leadModalFadeIn 0.2s ease;
}

@keyframes leadModalFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.lead-modal-dialog {
    background: #ffffff;
    border-radius: 16px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18), 0 4px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transform: translateY(0);
    animation: leadModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes leadModalSlideUp {
    from { transform: translateY(16px) scale(0.97); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
}

.lead-modal-header {
    padding: 20px 24px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #f1f5f9;
    position: relative;
}

.lead-modal-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #ecfdf5;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.lead-modal-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #0f172a;
    flex: 1;
}

.lead-modal-close {
    border: none;
    background: transparent;
    color: #94a3b8;
    font-size: 16px;
    cursor: pointer;
    padding: 6px;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.lead-modal-close:hover {
    background: #f1f5f9;
    color: #334155;
}

.lead-modal-body {
    padding: 20px 24px;
}

.lead-modal-warning-box {
    background: #fffbe6;
    border: 1px solid #fef3c7;
    border-radius: 12px;
    padding: 14px 16px;
    margin-top: 12px;
}

.lead-modal-footer {
    padding: 16px 24px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
}

.lead-modal-btn {
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.lead-modal-btn-cancel {
    background: #ffffff;
    color: #475569;
    border: 1.5px solid #cbd5e1;
}

.lead-modal-btn-cancel:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.lead-modal-btn-confirm {
    background: #059669;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(5, 150, 105, 0.25);
}

.lead-modal-btn-confirm:hover {
    background: #047857;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
}
</style>

<div class="lead-page">
    <x-center.page-header
        title="Đăng ký thi thử"
        description="{{ number_format($stats['total_people'] ?? 0) }} đối tượng · Khách vãng lai và học viên nội bộ"
        icon="fa-user-plus"
        :badge="number_format($stats['total_people'] ?? 0)"
    />


    <div class="lead-stats">
        <div class="lead-stat">
            <div class="lead-stat-icon red">
                <i class="fa fa-users"></i>
            </div>
            <div>
                <h3>{{ number_format($stats['total_people'] ?? 0) }}</h3>
                <p>Người tham gia thi thử</p>
            </div>
        </div>
        <div class="lead-stat">
            <div class="lead-stat-icon blue">
                <i class="fa fa-user-plus"></i>
            </div>
            <div>
                <h3>{{ number_format($stats['guest_people'] ?? 0) }}</h3>
                <p>Khách vãng lai (Leads)</p>
            </div>
        </div>
        <div class="lead-stat">
            <div class="lead-stat-icon purple">
                <i class="fa fa-graduation-cap"></i>
            </div>
            <div>
                <h3>{{ number_format($stats['student_people'] ?? 0) }}</h3>
                <p>Học viên nội bộ</p>
            </div>
        </div>
        <div class="lead-stat">
            <div class="lead-stat-icon green">
                <i class="fa fa-exchange"></i>
            </div>
            <div>
                <h3>{{ number_format($stats['converted_leads'] ?? 0) }}</h3>
                <p>Chuyển đổi thành công</p>
            </div>
        </div>
    </div>
    <div class="lead-toolbar">
        <div class="lead-toolbar-header" onclick="toggleFilter(this)" title="Click để thu gọn / mở rộng bộ lọc">
            <div class="lead-toolbar-title">
                <i class="fa fa-sliders"></i>
                <span>Bộ lọc nâng cao & Tìm kiếm</span>
            </div>
        </div>

        <div class="lead-toolbar-content" id="lead-filter-collapse-body" style="display: none;">
            <p style="font-size: 13px; color: #64748b; margin-bottom: 14px;">
                Tự do kéo thả hoặc click chọn các trường dữ liệu bên dưới để ghép các điều kiện lọc linh hoạt.
            </p>

            <form id="qb-filter-form" method="GET" action="{{ route('center.leads.index') }}">
                <input type="hidden" id="filter-rules-input" name="filter_rules" value="">
                <input type="hidden" id="filter-operator-input" name="filter_logical_operator" value="AND">

                <div class="qb-container">
                    <!-- Left Panel: Available Fields -->
                    <div class="qb-sidebar">
                        <div class="qb-sidebar-title">
                            <i class="fa fa-plus-circle"></i> Trường thông tin có sẵn
                        </div>
                        <div class="qb-fields-container">
                            <div class="qb-field-item" data-field="search" draggable="true">
                                <div class="qb-field-info">
                                    <i class="fa fa-search"></i>
                                    <span>Từ khóa tìm kiếm</span>
                                </div>
                                <button type="button" class="qb-field-add-btn" title="Thêm vào bộ lọc"><i class="fa fa-plus"></i></button>
                            </div>
                            <div class="qb-field-item" data-field="exam_id" draggable="true">
                                <div class="qb-field-info">
                                    <i class="fa fa-file-text-o"></i>
                                    <span>Bài thi thử</span>
                                </div>
                                <button type="button" class="qb-field-add-btn" title="Thêm vào bộ lọc"><i class="fa fa-plus"></i></button>
                            </div>
                            <div class="qb-field-item" data-field="lead_status" draggable="true">
                                <div class="qb-field-info">
                                    <i class="fa fa-tag"></i>
                                    <span>Trạng thái Lead</span>
                                </div>
                                <button type="button" class="qb-field-add-btn" title="Thêm vào bộ lọc"><i class="fa fa-plus"></i></button>
                            </div>
                            <div class="qb-field-item" data-field="participant_type" draggable="true">
                                <div class="qb-field-info">
                                    <i class="fa fa-users"></i>
                                    <span>Loại đối tượng</span>
                                </div>
                                <button type="button" class="qb-field-add-btn" title="Thêm vào bộ lọc"><i class="fa fa-plus"></i></button>
                            </div>
                            <div class="qb-field-item" data-field="score" draggable="true">
                                <div class="qb-field-info">
                                    <i class="fa fa-line-chart"></i>
                                    <span>Điểm số</span>
                                </div>
                                <button type="button" class="qb-field-add-btn" title="Thêm vào bộ lọc"><i class="fa fa-plus"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel: Query Workspace -->
                    <div class="qb-workspace-wrapper">
                        <div class="qb-workspace" id="qb-workspace">
                            <div class="qb-logic-control">
                                <div style="font-size: 13px; font-weight: 700; color: #334155; display: flex; align-items: center; gap: 8px;">
                                    <span>Điều kiện đang áp dụng</span>
                                    <span class="lead-badge lead-new" id="qb-summary-badge">Đang áp dụng 0 điều kiện</span>
                                </div>
                            </div>

                            <div class="qb-dropzone" id="qb-dropzone">
                                <i class="fa fa-hand-o-down"></i>
                                <div style="font-weight: 700; font-size: 14px; color: #475569;">Kéo & thả trường dữ liệu vào đây</div>
                                <div style="font-size: 12px; color: #94a3b8;">Hoặc click vào các thẻ ở danh sách trên để thêm điều kiện lọc</div>
                            </div>

                            <div class="qb-rules-list" id="qb-rules-list">
                            </div>
                        </div>

                        <div class="qb-actions">
                            <div style="display: flex; gap: 10px; width: 100%; justify-content: flex-end; align-items: center; flex-wrap: wrap; margin: 0; padding: 0;">
                                <button type="button" class="lead-btn lead-btn-muted" onclick="clearRules()"><i class="fa fa-refresh"></i> Đặt lại</button>
                                @if($hasFilters)
                                    <a href="{{ route('center.leads.index') }}" class="lead-btn lead-btn-muted"><i class="fa fa-times"></i> Hủy lọc</a>
                                @endif
                                <button type="submit" id="btn-submit-filter" class="lead-btn lead-btn-primary"><i class="fa fa-filter"></i> Lọc</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="lead-panel">
        <div class="lead-panel-header">
            <div class="lead-panel-title" style="margin-bottom:0">
                <i class="fa fa-list-alt"></i> Danh sách thí sinh thi thử
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <button type="button" class="lead-btn lead-btn-success" id="btn-export-csv-panel" onclick="exportLeadCsv()" title="Xuất dữ liệu theo bộ lọc hiện tại">
                    <i class="fa fa-download"></i> Xuất CSV
                </button>
                <div class="lead-view-switcher">
                    <div class="lead-switch-pill" id="leadSwitchPill"></div>
                    <button type="button" class="lead-switch-btn" id="btnSwitchCard" onclick="switchLeadView('card')">
                        <i class="fa fa-th-large"></i> Thẻ
                    </button>
                    <button type="button" class="lead-switch-btn active" id="btnSwitchTable" onclick="switchLeadView('table')">
                        <i class="fa fa-table"></i> Bảng
                    </button>
                </div>
            </div>
        </div>

        <div class="lead-table-scroll-hint">
            <i class="fa fa-info-circle"></i> Vẫn còn thêm cột ở bên phải, hãy vuốt ngang bảng để xem đầy đủ thông tin.
        </div>

        <div class="lead-mobile-cards">
            @forelse($participants as $participant)
                <div class="lead-card-item">
                    <div>
                        <div class="lead-card-header">
                            <div>
                                <div class="lead-card-name" title="{{ $participant->participant_name }}">
                                    {{ $participant->participant_name }}
                                </div>
                                <div style="margin-top: 4px; display: flex; gap: 6px; flex-wrap: wrap;">
                                    @if($participant->participant_type === 'guest')
                                        <span class="lead-type lead-type-guest">Khách vãng lai</span>
                                    @else
                                        <span class="lead-type lead-type-student">Học viên nội bộ</span>
                                    @endif

                                    @if($participant->masv)
                                        <span class="bt-type-tag">SV: {{ $participant->masv }}</span>
                                    @endif
                                    @if($participant->lead_id)
                                        <span class="bt-type-tag">ID: #{{ $participant->lead_id }}</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if($participant->participant_type === 'guest')
                                    @if($participant->lead_id && $participant->lead_status !== ($statusConverted ?? 'converted'))
                                        <form method="POST" action="{{ route('center.leads.update_status', ['id' => $participant->lead_id]) }}" class="lead-status-form-auto">
                                            @csrf
                                            <div class="center-form-select lead-status-select-wrap status-{{ $participant->lead_status ?: 'new' }}" data-center-form-select style="display:inline-block;width:auto">
                                                <select name="trang_thai" onchange="this.form.submit()" title="Click để đổi trạng thái lead">
                                                    @foreach(($leadStatusSelectOptions ?? []) as $statusVal => $statusLabel)
                                                        <option value="{{ $statusVal }}" @selected($participant->lead_status === $statusVal)>{{ $statusLabel }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="center-form-select__button" aria-haspopup="listbox" aria-expanded="false">
                                                    <span>{{ $leadStatusSelectOptions[$participant->lead_status] ?? 'Mới' }}</span>
                                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                                </button>
                                                <div class="center-form-select__menu" role="listbox" hidden>
                                                    @foreach(($leadStatusSelectOptions ?? []) as $statusVal => $statusLabel)
                                                        <button type="button" class="center-form-select__option {{ $participant->lead_status === $statusVal ? 'is-selected' : '' }}" data-value="{{ $statusVal }}">{{ $statusLabel }}</button>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <input type="hidden" name="ghi_chu" value="">
                                        </form>
                                    @else
                                        <span class="lead-badge lead-converted">
                                            <i class="fa fa-check-circle"></i> Đã chuyển đổi
                                        </span>
                                    @endif
                                @elseif($participant->participant_type === 'student')
                                    <span class="lead-chip lead-chip-internal" style="margin:0">
                                        <i class="fa fa-graduation-cap"></i> Nội bộ
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="lead-card-contact">
                            <div class="lead-card-contact-item">
                                <i class="fa fa-envelope-o" style="width:14px;color:var(--lead-primary)"></i>
                                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $participant->participant_email ?: 'Chưa có email' }}</span>
                            </div>
                            <div class="lead-card-contact-item">
                                <i class="fa fa-phone" style="width:14px;color:var(--lead-primary)"></i>
                                <span>{{ $participant->participant_phone ?: 'Chưa có SĐT' }}</span>
                            </div>
                            @if($participant->converted_to_masv)
                                <div class="lead-card-contact-item" style="color:#059669;font-weight:700">
                                    <i class="fa fa-check-circle" style="width:14px"></i>
                                    <span>Đã sang SV: {{ $participant->converted_to_masv }}</span>
                                </div>
                            @endif
                        </div>

                        @if(!empty($participant->exam_titles))
                            @php
                                $cardExamList = array_values(array_filter(array_map('trim', explode(' | ', $participant->exam_titles))));
                                $cardExamCellId = 'card_exam_list_' . $loop->index . '_' . ($participant->lead_id ?? $participant->masv ?? rand(100, 999));
                            @endphp
                            <div style="background:#f8fafc;padding:10px 12px;border-radius:10px;border:1px solid #edf2f7;margin-bottom:12px">
                                <div style="font-size:10px;font-weight:800;color:#64748b;text-transform:uppercase;margin-bottom:6px">Bài thi đã làm:</div>
                                <div class="lead-exam-list" style="max-width:100%">
                                    @foreach(array_slice($cardExamList, 0, 2) as $examTitle)
                                        <div class="lead-exam-item" title="{{ $examTitle }}">
                                            <i class="fa fa-book lead-exam-icon"></i>
                                            <span style="overflow: hidden; text-overflow: ellipsis;">{{ $examTitle }}</span>
                                        </div>
                                    @endforeach
                                    @if(count($cardExamList) > 2)
                                        <div class="lead-exam-more" id="{{ $cardExamCellId }}" style="display: none;">
                                            @foreach(array_slice($cardExamList, 2) as $examTitle)
                                                <div class="lead-exam-item" title="{{ $examTitle }}">
                                                    <i class="fa fa-book lead-exam-icon"></i>
                                                    <span style="overflow: hidden; text-overflow: ellipsis;">{{ $examTitle }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="lead-exam-toggle-btn" onclick="toggleExams('{{ $cardExamCellId }}', this)">
                                            <i class="fa fa-chevron-down"></i> <span>Xem thêm {{ count($cardExamList) - 2 }} bài</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="lead-metric-grid">
                            <div class="lead-metric-card highlight">
                                <div class="lead-metric-label">Điểm tốt nhất</div>
                                <div class="lead-metric-value score-val">
                                    {{ $participant->best_score !== null ? number_format((float) $participant->best_score, 1) . '%' : '—' }}
                                </div>
                            </div>

                            <div class="lead-metric-card">
                                <div class="lead-metric-label">Tóm tắt lượt thi</div>
                                <div class="lead-metric-value" style="font-size:12px;font-weight:700">
                                    {{ (int) $participant->attempt_count }} lượt (Nộp: {{ (int) $participant->submitted_count }})
                                </div>
                                <div class="lead-metric-sub" style="color:#059669">Đạt: {{ (int) $participant->pass_count }}</div>
                            </div>

                            <div class="lead-metric-card" style="grid-column: 1 / -1">
                                <div class="lead-metric-label">Hoạt động</div>
                                <div style="font-size:11px;color:#334155;display:flex;justify-content:space-between;flex-wrap:wrap;gap:4px">
                                    <span><strong>Đầu:</strong> {{ $participant->first_registered_at ? \Carbon\Carbon::parse($participant->first_registered_at)->format('d/m/Y H:i') : '—' }}</span>
                                    <span><strong>Gần nhất:</strong> {{ $participant->latest_registered_at ? \Carbon\Carbon::parse($participant->latest_registered_at)->format('d/m/Y H:i') : '—' }}</span>
                                </div>
                                @if($participant->latest_submitted_at)
                                    <div class="lead-metric-sub" style="text-align:left;margin-top:4px">
                                        <strong>Nộp bài:</strong> {{ \Carbon\Carbon::parse($participant->latest_submitted_at)->format('d/m/Y H:i') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="lead-card-footer">
                        <div style="font-size:11px;color:#94a3b8">
                            @if($participant->lead_id)
                                <span style="font-weight:700;color:#64748b">Lead #{{ $participant->lead_id }}</span>
                            @elseif($participant->masv)
                                <span style="font-weight:700;color:#64748b">SV: {{ $participant->masv }}</span>
                            @endif
                        </div>
                        <div style="display:flex;gap:6px">
                            @if($participant->participant_type === 'guest' && $participant->lead_id)
                                <a href="{{ route('center.leads.show', ['id' => $participant->lead_id, 'return_to' => $listUrl]) }}" class="lead-link-btn lead-link-info" title="Xem chi tiết lead">
                                    <i class="fa fa-eye"></i>
                                </a>
                                @if(!$participant->converted_to_masv)
                                    <form method="POST" action="{{ route('center.leads.convert', ['id' => $participant->lead_id]) }}" id="convert_form_card_{{ $participant->lead_id }}" style="display:inline">
                                        @csrf
                                        <button type="button" class="lead-link-btn lead-link-success" onclick="openConvertModal({{ $participant->lead_id }}, '{{ addslashes($participant->participant_name) }}', 'card')" title="Chuyển thành học viên">
                                            <i class="fa fa-exchange"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif

                            @if($participant->participant_type === 'student' && $participant->masv)
                                <a href="{{ route('center.leads.show_student', ['masv' => $participant->masv, 'return_to' => $listUrl]) }}" class="lead-link-btn lead-link-info" title="Xem chi tiết học viên">
                                    <i class="fa fa-user"></i>
                                </a>
                            @endif

                            @if($participant->participant_type === 'guest' && $participant->lead_id && (int) $participant->submitted_count > 0)
                                <a href="{{ route('center.leads.show', ['id' => $participant->lead_id, 'return_to' => $listUrl]) }}#exam-attempts" class="lead-link-btn lead-link-dark" title="Xem lịch sử làm bài">
                                    <i class="fa fa-history"></i>
                                </a>
                            @elseif($participant->participant_type === 'student' && $participant->masv && (int) $participant->submitted_count > 0)
                                <a href="{{ route('center.leads.show_student', ['masv' => $participant->masv, 'return_to' => $listUrl]) }}#exam-attempts" class="lead-link-btn lead-link-dark" title="Xem lịch sử làm bài">
                                    <i class="fa fa-history"></i>
                                </a>
                            @elseif($participant->latest_attempt_id)
                                <a href="/admincp/center/thi/review/{{ $participant->latest_attempt_id }}" class="lead-link-btn lead-link-dark" title="Xem bài làm gần nhất">
                                    <i class="fa fa-file-text-o"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="lead-empty" style="grid-column: 1 / -1">
                    <i class="fa fa-inbox lead-empty-icon"></i>
                    <div class="lead-empty-title">Chưa có dữ liệu thi thử phù hợp</div>
                    <div class="lead-empty-desc">Vui lòng kiểm tra hoặc thay đổi các điều kiện trong bộ lọc nâng cao.</div>
                </div>
            @endforelse
        </div>

        <div class="lead-table-wrap">
            <table class="lead-table">
                <thead>
                    <tr>
                        <th style="min-width: 145px; width: 145px; text-align: center;">Loại / mã</th>
                        <th style="text-align: center;">Người tham gia</th>
                        <th style="width: 145px; min-width: 145px; max-width: 145px;">Bài thi thử</th>
                        <th style="text-align: center;">Nguồn / trạng thái</th>
                        <th style="width: 105px; white-space: nowrap; text-align: center;">Tóm tắt lượt thi</th>
                        <th style="text-align: center; width: 86px;">Điểm tốt nhất</th>
                        <th>Hoạt động</th>
                        <th style="text-align: right; width: 140px; white-space: nowrap; padding-right: 16px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                        <tr>
                            <td style="min-width: 145px; width: 145px; text-align: center;">
                                <div style="margin-bottom: 4px; display: flex; justify-content: center;">
                                    @if($participant->participant_type === 'guest')
                                        <span class="lead-type lead-type-guest">Khách vãng lai</span>
                                    @else
                                        <span class="lead-type lead-type-student">Học viên nội bộ</span>
                                    @endif
                                </div>
                                @if($participant->masv)
                                    <div><strong>Mã SV:</strong> {{ $participant->masv }}</div>
                                @endif
                                @if($participant->lead_id)
                                    <div class="lead-muted"><strong>Lead ID:</strong> #{{ $participant->lead_id }}</div>
                                @endif
                                @if($participant->converted_to_masv)
                                    <div class="lead-muted" style="color:#059669">
                                        <i class="fa fa-check-circle"></i> Đã sang SV: {{ $participant->converted_to_masv }}
                                    </div>
                                @endif
                            </td>
                            <td class="lead-participant" style="text-align: center;">
                                <strong class="lead-ellipsis" style="margin: 0 auto;" title="{{ $participant->participant_name }}">{{ $participant->participant_name }}</strong>
                                <div class="lead-muted lead-ellipsis" style="margin: 0 auto;" title="{{ $participant->participant_email ?? 'Chưa có email' }}">
                                    <i class="fa fa-envelope-o"></i> {{ $participant->participant_email ?: 'Chưa có email' }}
                                </div>
                                <div class="lead-muted">
                                    <i class="fa fa-phone"></i> {{ $participant->participant_phone ?: 'Chưa có SĐT' }}
                                </div>
                            </td>
                            <td style="width: 145px; min-width: 145px; max-width: 145px; overflow: hidden;">
                                @if(!empty($participant->exam_titles))
                                    @php
                                        $examList = array_values(array_filter(array_map('trim', explode(' | ', $participant->exam_titles))));
                                        $visibleExams = array_slice($examList, 0, 2);
                                        $hiddenExams = array_slice($examList, 2);
                                        $examCellId = 'exam_list_' . $loop->index . '_' . ($participant->lead_id ?? $participant->masv ?? rand(100, 999));
                                    @endphp
                                    <div class="lead-exam-list">
                                        @foreach($visibleExams as $examTitle)
                                            <div class="lead-exam-item" title="{{ $examTitle }}">
                                                <i class="fa fa-book lead-exam-icon"></i>
                                                <span style="overflow: hidden; text-overflow: ellipsis;">{{ $examTitle }}</span>
                                            </div>
                                        @endforeach

                                        @if(count($hiddenExams) > 0)
                                            <div class="lead-exam-more" id="{{ $examCellId }}" style="display: none;">
                                                @foreach($hiddenExams as $examTitle)
                                                    <div class="lead-exam-item" title="{{ $examTitle }}">
                                                        <i class="fa fa-book lead-exam-icon"></i>
                                                        <span style="overflow: hidden; text-overflow: ellipsis;">{{ $examTitle }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="lead-exam-toggle-btn" onclick="toggleExams('{{ $examCellId }}', this)">
                                                <i class="fa fa-chevron-down"></i> <span>Xem thêm {{ count($hiddenExams) }} bài</span>
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <span class="lead-muted">—</span>
                                @endif
                            </td>
                            <td style="text-align: center; min-width: 170px;">
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;">
                                    @if($participant->participant_type === 'student')
                                        <span class="lead-chip lead-chip-internal">
                                            <i class="fa fa-graduation-cap"></i> Học viên nội bộ
                                        </span>
                                    @else
                                        <span class="lead-chip lead-chip-source">
                                            <i class="fa fa-globe"></i> {{ $sourceLabels[$participant->lead_source] ?? ($participant->lead_source ?: 'Thi thử công khai') }}
                                        </span>
                                    @endif

                                    @if($participant->participant_type === 'guest')
                                        @if($participant->lead_id && $participant->lead_status !== ($statusConverted ?? 'converted'))
                                            <form method="POST" action="{{ route('center.leads.update_status', ['id' => $participant->lead_id]) }}" class="lead-status-form-auto">
                                                @csrf
                                                <div class="center-form-select lead-status-select-wrap status-{{ $participant->lead_status ?: 'new' }}" data-center-form-select style="display:inline-block;width:auto">
                                                    <select name="trang_thai" onchange="this.form.submit()" title="Click để đổi trạng thái lead">
                                                        @foreach(($leadStatusSelectOptions ?? []) as $statusVal => $statusLabel)
                                                            <option value="{{ $statusVal }}" @selected($participant->lead_status === $statusVal)>{{ $statusLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" class="center-form-select__button" aria-haspopup="listbox" aria-expanded="false">
                                                        <span>{{ $leadStatusSelectOptions[$participant->lead_status] ?? 'Mới' }}</span>
                                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                                    </button>
                                                    <div class="center-form-select__menu" role="listbox" hidden>
                                                        @foreach(($leadStatusSelectOptions ?? []) as $statusVal => $statusLabel)
                                                            <button type="button" class="center-form-select__option {{ $participant->lead_status === $statusVal ? 'is-selected' : '' }}" data-value="{{ $statusVal }}">{{ $statusLabel }}</button>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <input type="hidden" name="ghi_chu" value="">
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td style="width: 105px; white-space: nowrap; padding: 12px 10px; text-align: center;">
                                <div class="lead-muted" style="font-size:11.5px"><strong>Tổng lượt:</strong> {{ (int) $participant->attempt_count }}</div>
                                <div class="lead-muted" style="font-size:11.5px"><strong>Đã nộp:</strong> {{ (int) $participant->submitted_count }}</div>
                                <div class="lead-muted" style="font-size:11.5px"><strong>Đạt:</strong> {{ (int) $participant->pass_count }}</div>
                            </td>
                            <td style="text-align: center; width: 86px;">
                                <div style="font-size:20px; font-weight:900; text-align:center; color:{{ $participant->best_score !== null ? '#0f172a' : '#94a3b8' }}">
                                    {{ $participant->best_score !== null ? number_format((float) $participant->best_score, 1) . '%' : '—' }}
                                </div>
                            </td>
                            <td>
                                <div class="lead-muted"><strong>Đầu tiên:</strong> {{ $participant->first_registered_at ? \Carbon\Carbon::parse($participant->first_registered_at)->format('d/m/Y H:i') : '—' }}</div>
                                <div class="lead-muted"><strong>Gần nhất:</strong> {{ $participant->latest_registered_at ? \Carbon\Carbon::parse($participant->latest_registered_at)->format('d/m/Y H:i') : '—' }}</div>
                                <div class="lead-muted"><strong>Nộp bài:</strong> {{ $participant->latest_submitted_at ? \Carbon\Carbon::parse($participant->latest_submitted_at)->format('d/m/Y H:i') : '—' }}</div>
                            </td>
                            <td style="text-align: right; white-space: nowrap; width: 140px; padding: 12px 16px 12px 6px;">
                                <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; white-space: nowrap; width: 100%;">
                                    @if($participant->participant_type === 'guest' && $participant->lead_id)
                                        <a href="{{ route('center.leads.show', ['id' => $participant->lead_id, 'return_to' => $listUrl]) }}" class="lead-link-btn lead-link-info" title="Xem chi tiết lead">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        @if(!$participant->converted_to_masv)
                                            <form method="POST" action="{{ route('center.leads.convert', ['id' => $participant->lead_id]) }}" id="convert_form_table_{{ $participant->lead_id }}" style="display:inline-flex;margin:0">
                                                @csrf
                                                <button type="button" class="lead-link-btn lead-link-success" onclick="openConvertModal({{ $participant->lead_id }}, '{{ addslashes($participant->participant_name) }}', 'table')" title="Chuyển thành học viên">
                                                    <i class="fa fa-exchange"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    @if($participant->participant_type === 'student' && $participant->masv)
                                        <a href="{{ route('center.leads.show_student', ['masv' => $participant->masv, 'return_to' => $listUrl]) }}" class="lead-link-btn lead-link-info" title="Xem chi tiết học viên">
                                            <i class="fa fa-user"></i>
                                        </a>
                                    @endif

                                    @if($participant->participant_type === 'guest' && $participant->lead_id && (int) $participant->submitted_count > 0)
                                        <a href="{{ route('center.leads.show', ['id' => $participant->lead_id, 'return_to' => $listUrl]) }}#exam-attempts" class="lead-link-btn lead-link-dark" title="Xem lịch sử làm bài">
                                            <i class="fa fa-history"></i>
                                        </a>
                                    @elseif($participant->participant_type === 'student' && $participant->masv && (int) $participant->submitted_count > 0)
                                        <a href="{{ route('center.leads.show_student', ['masv' => $participant->masv, 'return_to' => $listUrl]) }}#exam-attempts" class="lead-link-btn lead-link-dark" title="Xem lịch sử làm bài">
                                            <i class="fa fa-history"></i>
                                        </a>
                                    @elseif($participant->latest_attempt_id)
                                        <a href="/admincp/center/thi/review/{{ $participant->latest_attempt_id }}" class="lead-link-btn lead-link-dark" title="Xem bài làm gần nhất">
                                            <i class="fa fa-file-text-o"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="lead-empty">
                                <i class="fa fa-inbox lead-empty-icon"></i>
                                <div class="lead-empty-title">Chưa có dữ liệu thi thử phù hợp</div>
                                <div class="lead-empty-desc">Vui lòng kiểm tra hoặc thay đổi các điều kiện trong bộ lọc nâng cao.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    @if($participants->lastPage() > 1)
        <x-center.pagination :paginator="$participants" :query="request()->query()" item-label="thí sinh" class="mt-3" />
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Available fields configuration
    const FIELDS = {
        search: {
            label: 'Từ khóa tổng hợp',
            icon: 'fa-search',
            operators: [
                { value: 'contains', label: 'Chứa' },
                { value: 'not_contains', label: 'Không chứa' }
            ],
            type: 'text',
            placeholder: 'Tên, email, SĐT, mã SV, bài thi...'
        },
        participant_name: {
            label: 'Họ tên',
            icon: 'fa-user',
            operators: [
                { value: 'contains', label: 'Chứa' },
                { value: 'equals', label: 'Bằng' },
                { value: 'starts_with', label: 'Bắt đầu với' },
                { value: 'ends_with', label: 'Kết thúc với' },
                { value: 'is_empty', label: 'Rỗng' },
                { value: 'is_not_empty', label: 'Không rỗng' }
            ],
            type: 'text'
        },
        participant_email: {
            label: 'Email',
            icon: 'fa-envelope-o',
            operators: [
                { value: 'contains', label: 'Chứa' },
                { value: 'equals', label: 'Bằng' },
                { value: 'is_empty', label: 'Rỗng' },
                { value: 'is_not_empty', label: 'Không rỗng' }
            ],
            type: 'text'
        },
        participant_phone: {
            label: 'Số điện thoại',
            icon: 'fa-phone',
            operators: [
                { value: 'contains', label: 'Chứa' },
                { value: 'equals', label: 'Bằng' },
                { value: 'is_empty', label: 'Rỗng' },
                { value: 'is_not_empty', label: 'Không rỗng' }
            ],
            type: 'text'
        },
        masv: {
            label: 'Mã sinh viên',
            icon: 'fa-id-card-o',
            operators: [
                { value: 'equals', label: 'Bằng' },
                { value: 'contains', label: 'Chứa' },
                { value: 'is_empty', label: 'Rỗng' },
                { value: 'is_not_empty', label: 'Không rỗng' }
            ],
            type: 'text'
        },
        exam_id: {
            label: 'Bài thi thử',
            icon: 'fa-file-text-o',
            operators: [
                { value: 'equals', label: 'Bằng' },
                { value: 'not_equals', label: 'Khác' }
            ],
            type: 'select',
            options: [
                @foreach($exams as $exam)
                    { value: "{{ $exam->id }}", label: "{{ $exam->title }}{{ $exam->ten_lop ? ' - ' . $exam->ten_lop : '' }}" },
                @endforeach
            ]
        },
        participant_type: {
            label: 'Đối tượng',
            icon: 'fa-users',
            operators: [
                { value: 'equals', label: 'Bằng' }
            ],
            type: 'select',
            options: [
                { value: 'guest', label: 'Khách vãng lai' },
                { value: 'student', label: 'Học viên nội bộ' }
            ]
        },
        attempt_status: {
            label: 'Trạng thái bài làm',
            icon: 'fa-refresh',
            operators: [
                { value: 'equals', label: 'Bằng' }
            ],
            type: 'select',
            options: [
                { value: 'in_progress', label: 'Đang làm' },
                { value: 'submitted', label: 'Đã nộp' },
                { value: 'graded', label: 'Đã chấm' }
            ]
        },
        lead_status: {
            label: 'Trạng thái Lead',
            icon: 'fa-briefcase',
            operators: [
                { value: 'equals', label: 'Bằng' },
                { value: 'not_equals', label: 'Khác' },
                { value: 'is_empty', label: 'Chưa gán' }
            ],
            type: 'select',
            options: [
                { value: 'new', label: 'Mới' },
                { value: 'contacted', label: 'Đã liên hệ' },
                { value: 'converted', label: 'Đã chuyển đổi' },
                { value: 'rejected', label: 'Từ chối' }
            ]
        },
        source: {
            label: 'Nguồn Lead',
            icon: 'fa-globe',
            operators: [
                { value: 'equals', label: 'Bằng' },
                { value: 'not_equals', label: 'Khác' }
            ],
            type: 'select',
            options: [
                { value: 'internal_student', label: 'Học viên nội bộ' },
                { value: 'public_exam', label: 'Thi thử công khai' },
                { value: 'web', label: 'Website' },
                @foreach($sources as $src)
                    @if(!in_array($src, ['public_exam', 'web']))
                        { value: "{{ $src }}", label: "{{ $src }}" },
                    @endif
                @endforeach
            ]
        },
        result: {
            label: 'Kết quả thi',
            icon: 'fa-trophy',
            operators: [
                { value: 'equals', label: 'Bằng' }
            ],
            type: 'select',
            options: [
                { value: 'passed', label: 'Đạt' },
                { value: 'failed', label: 'Chưa đạt' },
                { value: 'not_submitted', label: 'Chưa nộp' }
            ]
        },
        registered_at: {
            label: 'Ngày đăng ký',
            icon: 'fa-calendar',
            operators: [
                { value: 'equals', label: 'Bằng' },
                { value: 'greater_than_or_equals', label: 'Từ ngày' },
                { value: 'less_than_or_equals', label: 'Đến ngày' },
                { value: 'between', label: 'Trong khoảng' }
            ],
            type: 'date'
        },
        score: {
            label: 'Điểm số',
            icon: 'fa-line-chart',
            operators: [
                { value: 'equals', label: 'Bằng' },
                { value: 'greater_than_or_equals', label: 'Từ điểm' },
                { value: 'less_than_or_equals', label: 'Đến điểm' },
                { value: 'between', label: 'Trong khoảng' }
            ],
            type: 'number'
        }
    };

    // Active rules state
    const activeRules = @json($filters['rules_array'] ?? []);
    const currentLogicalOperator = 'AND';

    // Generate unique temporary IDs for active rules
    activeRules.forEach(rule => {
        if (!rule.id) {
            rule.id = 'rule_' + Date.now() + '_' + Math.floor(Math.random() * 1000000);
        }
    });

    const dropzone = document.getElementById('qb-dropzone');
    const workspace = document.getElementById('qb-workspace');

    // Sidebar field drag & click listeners
    document.querySelectorAll('.qb-field-item').forEach(item => {
        item.addEventListener('dragstart', handleFieldDragStart);
        item.addEventListener('click', function(e) {
            if (e.target.closest('.qb-field-add-btn')) return;

            addRule(this.dataset.field);
        });

        const addBtn = item.querySelector('.qb-field-add-btn');

        if (addBtn) {
            addBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                addRule(item.dataset.field);
            });
        }
    });

    // Workspace dropzone listeners
    workspace.addEventListener('dragover', (e) => {
        if (e.dataTransfer.types.includes('text/plain')) {
            e.preventDefault();
            workspace.classList.add('workspace-dragover');
        }
    });

    workspace.addEventListener('dragleave', () => {
        workspace.classList.remove('workspace-dragover');
    });

    workspace.addEventListener('drop', (e) => {
        if (e.dataTransfer.types.includes('text/plain')) {
            e.preventDefault();
            workspace.classList.remove('workspace-dragover');

            const field = e.dataTransfer.getData('text/plain');
            if (field && FIELDS[field]) {
                addRule(field);
            }
        }
    });

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('dragover');
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
    });

    function handleFieldDragStart(e) {
        e.dataTransfer.setData('text/plain', this.dataset.field);
    }

    // Drag and drop reordering inside workspace
    let draggingRuleId = null;

    function handleRuleDragStart(e) {
        draggingRuleId = this.dataset.id;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
    }

    function handleRuleDragOver(e) {
        if (e.preventDefault) {
            e.preventDefault();
        }
        this.classList.add('drag-over');
        return false;
    }

    function handleRuleDragEnd(e) {
        this.classList.remove('dragging');
        document.querySelectorAll('.qb-rule-card').forEach(card => card.classList.remove('drag-over'));
    }

    function handleRuleDrop(e) {
        if (e.stopPropagation) {
            e.stopPropagation();
        }
        const dropRuleId = this.dataset.id;
        if (draggingRuleId && draggingRuleId !== dropRuleId) {
            const sourceIndex = activeRules.findIndex(r => String(r.id) === String(draggingRuleId));
            const targetIndex = activeRules.findIndex(r => String(r.id) === String(dropRuleId));

            if (sourceIndex !== -1 && targetIndex !== -1) {
                const [movedRule] = activeRules.splice(sourceIndex, 1);
                activeRules.splice(targetIndex, 0, movedRule);
                renderRules();
            }
        }
        return false;
    }

    // Add rule helper
    window.addRule = function(field) {
        const config = FIELDS[field];

        if (!config) return;

        const defaultOp = config.operators[0].value;
        const defaultVal = defaultOp === 'between' ? ['', ''] : '';

        activeRules.push({
            id: 'rule_' + Date.now() + '_' + Math.floor(Math.random() * 1000000),
            field: field,
            operator: defaultOp,
            value: defaultVal
        });

        renderRules();
    };

    // Reset helper
    window.clearRules = function() {
        activeRules.length = 0;
        renderRules();
    };

    // Render active rules to workspace
    function renderRules() {
        const listContainer = document.getElementById('qb-rules-list');
        listContainer.innerHTML = '';

        const totalRules = activeRules.length;
        document.getElementById('qb-summary-badge').textContent = `Đang áp dụng ${totalRules} điều kiện`;

        if (totalRules === 0) {
            dropzone.style.display = 'flex';
        } else {
            dropzone.style.display = 'none';
        }

        activeRules.forEach((rule, index) => {
            const fieldConfig = FIELDS[rule.field];
            if (!fieldConfig) return;

            const card = document.createElement('div');
            card.className = 'qb-rule-card';
            card.setAttribute('draggable', 'true');
            card.dataset.id = rule.id;

            // Bind drag reordering
            card.addEventListener('dragstart', handleRuleDragStart);
            card.addEventListener('dragover', handleRuleDragOver);
            card.addEventListener('drop', handleRuleDrop);
            card.addEventListener('dragend', handleRuleDragEnd);

            // Handle
            const handle = document.createElement('div');
            handle.className = 'qb-rule-handle';
            handle.innerHTML = '<i class="fa fa-ellipsis-v"></i><i class="fa fa-ellipsis-v" style="margin-left: 2px;"></i>';

            // Label
            const label = document.createElement('div');
            label.className = 'qb-rule-label';
            label.innerHTML = `<i class="fa ${fieldConfig.icon}"></i> <span>${fieldConfig.label}</span>`;

            // Operator select
            const opDiv = document.createElement('div');
            opDiv.className = 'qb-rule-operator';
            const selectOp = document.createElement('select');
            selectOp.addEventListener('change', function() {
                rule.operator = this.value;
                if (rule.operator === 'is_empty' || rule.operator === 'is_not_empty') {
                    rule.value = '';
                } else if (rule.operator === 'between') {
                    rule.value = ['', ''];
                } else if (Array.isArray(rule.value)) {
                    rule.value = '';
                }
                renderRules();
            });

            fieldConfig.operators.forEach(op => {
                const opt = document.createElement('option');
                opt.value = op.value;
                opt.textContent = op.label;
                if (rule.operator === op.value) {
                    opt.selected = true;
                }
                selectOp.appendChild(opt);
            });
            opDiv.appendChild(selectOp);
            window.CenterFormSelect?.sync(selectOp);

            if (fieldConfig.operators.length === 1) {
                opDiv.style.display = 'none';
            }

            // Value field
            const valDiv = document.createElement('div');
            valDiv.className = 'qb-rule-value';

            if (rule.operator !== 'is_empty' && rule.operator !== 'is_not_empty') {
                if (rule.operator === 'between') {
                    const rangeDiv = document.createElement('div');
                    rangeDiv.className = 'qb-rule-value-range';

                    const val1 = Array.isArray(rule.value) ? (rule.value[0] || '') : '';
                    const val2 = Array.isArray(rule.value) ? (rule.value[1] || '') : '';

                    const input1 = document.createElement('input');
                    input1.type = fieldConfig.type;
                    input1.value = val1;

                    if (fieldConfig.type === 'number') {
                        input1.min = 0; input1.max = 100; input1.step = 0.01; input1.placeholder = '0';
                    }

                    input1.addEventListener('input', function() {
                        if (!Array.isArray(rule.value)) rule.value = ['', ''];
                        
                        rule.value[0] = this.value;
                    });

                    const separator = document.createElement('span');
                    separator.textContent = 'đến';

                    const input2 = document.createElement('input');
                    input2.type = fieldConfig.type;
                    input2.value = val2;
                    
                    if (fieldConfig.type === 'number') {
                        input2.min = 0; input2.max = 100; input2.step = 0.01; input2.placeholder = '100';
                    }

                    input2.addEventListener('input', function() {
                        if (!Array.isArray(rule.value)) rule.value = ['', ''];
                        
                        rule.value[1] = this.value;
                    });

                    rangeDiv.appendChild(input1);
                    rangeDiv.appendChild(separator);
                    rangeDiv.appendChild(input2);
                    valDiv.appendChild(rangeDiv);
                } else if (fieldConfig.type === 'select') {
                    const selectVal = document.createElement('select');
                    selectVal.addEventListener('change', function() {
                        rule.value = this.value;
                    });

                    const emptyOpt = document.createElement('option');
                    emptyOpt.value = '';
                    emptyOpt.textContent = '-- Chọn giá trị --';
                    selectVal.appendChild(emptyOpt);

                    fieldConfig.options.forEach(opt => {
                        const o = document.createElement('option');
                        o.value = opt.value;
                        o.textContent = opt.label;
                        
                        if (String(rule.value) === String(opt.value)) {
                            o.selected = true;
                        }

                        selectVal.appendChild(o);
                    });
                    valDiv.appendChild(selectVal);
                    window.CenterFormSelect?.sync(selectVal);
                } else {
                    const inputVal = document.createElement('input');
                    inputVal.type = fieldConfig.type;
                    inputVal.value = Array.isArray(rule.value) ? '' : (rule.value || '');
                    
                    if (fieldConfig.placeholder) {
                        inputVal.placeholder = fieldConfig.placeholder;
                    }

                    inputVal.addEventListener('input', function() {
                        rule.value = this.value;
                    });
                    valDiv.appendChild(inputVal);
                }
            }

            // Delete
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'qb-rule-delete';
            delBtn.innerHTML = '<i class="fa fa-trash-o"></i>';
            delBtn.title = 'Xóa điều kiện';
            delBtn.addEventListener('click', () => {
                activeRules.splice(index, 1);
                renderRules();
            });

            card.appendChild(handle);
            card.appendChild(label);
            card.appendChild(opDiv);
            card.appendChild(valDiv);
            card.appendChild(delBtn);

            listContainer.appendChild(card);
        });
    }

    // Submit serialization
    const form = document.getElementById('qb-filter-form');
    form.addEventListener('submit', function(e) {
        const rulesInput = document.getElementById('filter-rules-input');
        const operatorInput = document.getElementById('filter-operator-input');

        rulesInput.value = JSON.stringify(activeRules);
        operatorInput.value = currentLogicalOperator;

        const clickedBtn = document.activeElement;

        if (clickedBtn && clickedBtn.id === 'btn-submit-filter') {
            clickedBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lọc...';
        }
    });

    /**
     * Export leads data to CSV using current filter state.
     * Serializes active rules into the hidden form input then submits with export=csv.
     */
    window.exportLeadCsv = function() {
        const rulesInput = document.getElementById('filter-rules-input');
        const operatorInput = document.getElementById('filter-operator-input');

        rulesInput.value = JSON.stringify(activeRules);
        operatorInput.value = currentLogicalOperator;

        let exportInput = document.getElementById('_export_csv_tmp');

        if (!exportInput) {
            exportInput = document.createElement('input');
            exportInput.type = 'hidden';
            exportInput.id = '_export_csv_tmp';
            exportInput.name = 'export';
            form.appendChild(exportInput);
        }
        exportInput.value = 'csv';

        const btn = document.getElementById('btn-export-csv-panel');

        if (btn) {
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xuất...';
            btn.disabled = true;
        }

        form.submit();

        setTimeout(() => {
            if (exportInput) exportInput.remove();

            if (btn) {
                btn.innerHTML = '<i class="fa fa-download"></i> Xuất CSV';
                btn.disabled = false;
            }
        }, 3500);
    };


    renderRules();

    const isMobile = window.innerWidth <= 768;
    switchLeadView(isMobile ? 'card' : 'table');

    window.addEventListener('resize', function () {
        const activeBtn = document.querySelector('.lead-switch-btn.active');

        if (activeBtn) {
            updateLeadSwitchPill(activeBtn);
        }

        checkLeadTableScrollHint();
    });
});

function updateLeadSwitchPill(activeBtn) {
    const pill = document.getElementById('leadSwitchPill');
    const switcher = document.querySelector('.lead-view-switcher');

    if (!pill || !switcher || !activeBtn) return;

    const switcherRect = switcher.getBoundingClientRect();
    const btnRect = activeBtn.getBoundingClientRect();

    const leftOffset = btnRect.left - switcherRect.left - 3;
    const width = btnRect.width;

    pill.style.width = width + 'px';
    pill.style.transform = 'translateX(' + leftOffset + 'px)';
}

function checkLeadTableScrollHint() {
    const hintEl = document.querySelector('.lead-table-scroll-hint');
    const tableWrap = document.querySelector('.lead-table-wrap');
    const btnTable = document.getElementById('btnSwitchTable');

    if (!hintEl || !tableWrap || !btnTable) return;

    const isTableActive = btnTable.classList.contains('active');
    const hasHorizontalScroll = tableWrap.scrollWidth > tableWrap.clientWidth + 5;

    if (isTableActive && hasHorizontalScroll) {
        hintEl.style.display = 'flex';
    } else {
        hintEl.style.display = 'none';
    }
}

function switchLeadView(mode) {
    const cardEl = document.querySelector('.lead-mobile-cards');
    const tableWrap = document.querySelector('.lead-table-wrap');
    const btnCard = document.getElementById('btnSwitchCard');
    const btnTable = document.getElementById('btnSwitchTable');

    if (!cardEl || !tableWrap) return;

    const targetBtn = mode === 'card' ? btnCard : btnTable;

    if (mode === 'card') {
        cardEl.style.display = 'grid';
        tableWrap.style.display = 'none';

        if (btnCard) btnCard.classList.add('active');
        
        if (btnTable) btnTable.classList.remove('active');
    } else {
        cardEl.style.display = 'none';
        tableWrap.style.display = 'block';

        if (btnTable) btnTable.classList.add('active');
        
        if (btnCard) btnCard.classList.remove('active');
    }

    if (targetBtn) {
        updateLeadSwitchPill(targetBtn);
    }

    checkLeadTableScrollHint();
}

function toggleExams(targetId, btn) {
    const el = document.getElementById(targetId);

    if (!el) return;

    const isHidden = el.style.display === 'none';
    const icon = btn.querySelector('i');
    const label = btn.querySelector('span');
    const totalMore = el.querySelectorAll('.lead-exam-item').length;

    if (isHidden) {
        el.style.display = 'flex';
        
        if (icon) icon.className = 'fa fa-chevron-up';
        
        if (label) label.textContent = 'Thu gọn';
    } else {
        el.style.display = 'none';
        
        if (icon) icon.className = 'fa fa-chevron-down';
        
        if (label) label.textContent = 'Xem thêm ' + totalMore + ' bài';
    }
}

function toggleFilter(header) {
    const toolbar = header.closest('.lead-panel') || header.closest('.lead-toolbar');
    
    if (!toolbar) return;

    const content = toolbar.querySelector('.lead-toolbar-content');
    const icon = toolbar.querySelector('.lead-toolbar-title i');
    
    if (!content) return;

    if (window.jQuery) {
        $(content).stop(true, true).slideToggle(250, function() {
            const isVisible = $(this).is(':visible');
            if (icon) {
                icon.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        });
    } else {
        const isHidden = (content.style.display === 'none') || (window.getComputedStyle(content).display === 'none');
        
        if (isHidden) {
            content.style.display = 'block';
            
            if (icon) icon.style.transform = 'rotate(0deg)';
        } else {
            content.style.display = 'none';
            
            if (icon) icon.style.transform = 'rotate(180deg)';
        }
    }
}
window.toggleFilter = toggleFilter;
window.toggleFilterCollapse = toggleFilter;

let currentConvertLeadFormId = null;

function openConvertModal(leadId, leadName, viewPrefix) {
    const formId = viewPrefix ? ('convert_form_' + viewPrefix + '_' + leadId) : ('convert_form_' + leadId);
    currentConvertLeadFormId = formId;
    const nameEl = document.getElementById('convertLeadTargetName');
    
    if (nameEl) {
        nameEl.innerText = leadName || ('Lead #' + leadId);
    }
    
    const modal = document.getElementById('leadConvertModal');
    
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeConvertModal() {
    const modal = document.getElementById('leadConvertModal');
    
    if (modal) {
        modal.style.display = 'none';
    }

    currentConvertLeadFormId = null;
}

function submitConvertLeadForm() {
    if (currentConvertLeadFormId) {
        const form = document.getElementById(currentConvertLeadFormId);
        
        if (form) {
            form.submit();
        }
    }
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('leadConvertModal');
    if (modal && e.target === modal) {
        closeConvertModal();
    }
});
</script>

<div id="leadConvertModal" class="lead-modal-backdrop" style="display: none;">
    <div class="lead-modal-dialog">
        <div class="lead-modal-header">
            <div class="lead-modal-icon">
                <i class="fa fa-exchange"></i>
            </div>
            <h5 class="lead-modal-title">Xác nhận chuyển đổi thành Học viên</h5>
            <button type="button" class="lead-modal-close" onclick="closeConvertModal()">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="lead-modal-body">
            <p style="margin-bottom: 12px; font-size: 13.5px; color: #334155; line-height: 1.5;">
                Bạn có chắc chắn muốn chuyển đổi khách vãng lai <strong id="convertLeadTargetName" style="color: var(--lead-primary);">—</strong> thành học viên chính thức không?
            </p>
            <div class="lead-modal-warning-box">
                <div style="font-weight: 800; color: #92400e; margin-bottom: 6px; font-size: 12.5px; display: flex; align-items: center; gap: 6px;">
                    <i class="fa fa-exclamation-triangle"></i> Lưu ý & Hậu quả chuyển đổi:
                </div>
                <ul style="margin: 0; padding-left: 18px; font-size: 12px; color: #78350f; line-height: 1.6;">
                    <li>Hệ thống sẽ tự động khởi tạo <strong>Mã sinh viên chính thức</strong> cho đối tượng này.</li>
                    <li>Toàn bộ <strong>lịch sử & kết quả thi thử</strong> sẽ được đồng bộ trực tiếp vào hồ sơ học viên.</li>
                    <li>Trạng thái lead chuyển sang <strong>Đã chuyển đổi</strong> và không thể hoàn tác sau khi thực hiện.</li>
                </ul>
            </div>
        </div>
        <div class="lead-modal-footer">
            <button type="button" class="lead-modal-btn lead-modal-btn-cancel" onclick="closeConvertModal()">
                Hủy bỏ
            </button>
            <button type="button" class="lead-modal-btn lead-modal-btn-confirm" onclick="submitConvertLeadForm()">
                <i class="fa fa-check"></i> Xác nhận chuyển đổi
            </button>
        </div>
    </div>
</div>
@endsection

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="/css/center-action-buttons.css">
<style>
.cat-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
    overflow-x: clip;
    color: #1f2937;
    --primary-color: var(--primary-color, #1E3A8A);
    --primary-dark: var(--primary-dark, #172554);
    --primary-light: var(--primary-light, #3B82F6);
    --primary-rgb: var(--primary-rgb, 30, 58, 138);
}

.cat-panel {
    background: #fff;
    border: 1px solid #dbe4f0;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 14px;
}

.center-filter-bar .center-filter-fields > .cat-filter-category {
    flex: 0 1 230px !important;
    max-width: 250px !important;
}

.cat-filter-category .center-ss__menu {
    width: max(100%, min(360px, calc(100vw - 48px)));
    right: auto;
}

.cat-filter-category .center-ss__option {
    white-space: normal;
    overflow-wrap: anywhere;
}

@media (max-width: 767.98px) {
    .center-filter-bar .center-filter-fields > .cat-filter-category {
        flex: 1 1 100% !important;
        width: 100% !important;
        max-width: 100% !important;
    }
}

.cat-hero-header {
    background: linear-gradient(135deg, #172554 0%, #1E3A8A 50%, #3B82F6 100%) !important;
    border-radius: 20px;
    padding: 24px 28px;
    color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 8px 24px rgba(var(--primary-rgb), 0.25);
    position: relative;
    overflow: hidden;
}

.cat-hero-header::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -30px;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
    border-radius: 50%;
}

.cat-hero-header h3 {
    margin: 0 0 4px;
    font-weight: 800;
    font-size: 22px;
    position: relative;
    color: #fff;
}

.cat-hero-header h3 i {
    margin-right: 6px;
}

.cat-hero-header p {
    margin: 0;
    opacity: 0.7;
    font-size: 13px;
    position: relative;
    color: #fff;
}

.cat-hero-btn {
    background: rgba(255,255,255,0.2);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    position: relative;
    z-index: 2;
}

.cat-hero-btn:hover,
.cat-hero-btn:focus {
    background: rgba(255,255,255,0.3);
    color: #fff;
    text-decoration: none;
    transform: translateY(-1px);
}

.cat-section-head {
    background: var(--primary-color);
    color: #fff;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 700;
}

.is-hidden {
    display: none !important;
}

.cat-create-body.is-hidden {
    display: none;
}

.cat-alert {
    border-radius: 6px;
    padding: 10px 12px;
    margin-bottom: 12px;
    font-size: 13px;
}

.cat-alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.cat-alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.cat-form-wrap {
    padding: 14px 16px 10px;
}

.cat-form-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.cat-form-table th {
    width: 180px;
    padding: 0 14px 0 0;
    text-align: right;
    vertical-align: top;
    font-size: 13px;
    font-weight: 600;
    color: #111827;
}

.cat-form-table td {
    vertical-align: top;
}

.cat-req {
    color: #ef4444;
}

.cat-control,
.cat-textarea {
    width: 100%;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    color: #0f172a;
    padding: 9px 14px;
    font-size: 13.5px;
    line-height: 1.4;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.cat-control {
    height: 42px;
}

.cat-textarea {
    min-height: 80px;
    resize: vertical;
}

.cat-control:focus,
.cat-textarea:focus,
.cat-control:invalid:focus,
.cat-control:required:focus {
    outline: 0 !important;
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.16) !important;
    background: #ffffff !important;
}

.cat-icon-inline {
    display: flex;
    gap: 10px;
    align-items: flex-start;
}

.cat-icon-preview {
    width: 38px;
    height: 38px;
    border: 1px dashed #cbd5e1;
    border-radius: 6px;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    overflow: hidden;
    flex-shrink: 0;
}

.cat-icon-preview img,
.cat-icon-preview svg {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cat-upload-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    color: var(--primary-color);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.cat-upload-label input {
    display: none;
}

.cat-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 10px 0 0;
    border-top: 1px solid #e5e7eb;
    margin-top: 6px;
}

.cat-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease, visibility 0.2s ease;
}

.cat-modal-overlay.is-open {
    opacity: 1;
    visibility: visible;
}

.cat-modal-dialog {
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 640px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    transform: translateY(12px) scale(0.97);
    transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    max-height: 88vh;
    height: auto;
    display: flex;
    flex-direction: column;
}

#catForm {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-height: 0;
    overflow: hidden;
}

.cat-modal-overlay.is-open .cat-modal-dialog {
    transform: translateY(0) scale(1);
}

.cat-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    flex-shrink: 0;
}

.cat-modal-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #172033;
    display: flex;
    align-items: center;
    gap: 10px;
}

.cat-modal-header-icon-badge {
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

.cat-modal-close {
    background: #f1f5f9;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    color: #64748b;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}

.cat-modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
}

.cat-modal-body {
    padding: 20px 24px;
    overflow-y: auto !important;
    overflow-x: hidden;
    flex: 1;
    min-height: 0;
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 #f1f5f9 !important;
}

.cat-modal-body::-webkit-scrollbar {
    width: 6px !important;
}

.cat-modal-body::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 99px !important;
}

.cat-modal-body::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}

.cat-modal-body::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

.cat-form-group {
    margin-bottom: 16px;
}

.cat-form-label {
    display: block;
    margin-bottom: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

.cat-form-guidance {
    margin: 0 0 16px;
    padding: 12px 14px;
    border: 1px solid #dbeafe;
    border-radius: 10px;
    background: #f8fbff;
    color: #475569;
    font-size: 12px;
    line-height: 1.6;
}

.cat-form-guidance ul {
    margin: 6px 0 0;
    padding-left: 18px;
}

.cat-upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 6px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}

.cat-upload-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.cat-upload-btn input[type="file"] {
    display: none;
}

.cat-icon-hint {
    font-size: 11.5px;
    color: #64748b;
    margin-top: 6px;
    line-height: 1.45;
    display: block !important;
}

.cat-icon-hint i {
    color: #64748b;
    margin-right: 4px;
}

.cat-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-shrink: 0;
}

.cat-action-btn-edit {
    background: #eff6ff;
    color: #2563eb;
}

.cat-action-btn-edit:hover {
    background: #dbeafe;
    color: #1d4ed8;
    transform: translateY(-1px);
}

.cat-toolbar {
    padding: 16px 20px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    align-content: flex-start;
    gap: 12px;
}

.cat-toolbar .cat-field {
    flex: 1 1 160px;
    min-width: 150px;
}

.cat-toolbar .cat-field:first-child {
    flex: 1.5 1 200px;
    min-width: 180px;
}

.cat-toolbar label,
.cat-toolbar .cat-field-label,
.cat-toolbar .center-form-select__label {
    display: block !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    margin-bottom: 6px !important;
    line-height: 1.2 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.04em !important;
    height: 15px !important;
}

.cat-toolbar .cat-control,
.cat-toolbar .center-form-select__button,
.cat-toolbar .cat-btn-filter,
.cat-toolbar .cat-btn-reset {
    height: 40px !important;
    min-height: 40px !important;
    max-height: 40px !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    font-size: 13px !important;
    border-radius: 10px !important;
}

.cat-toolbar .cat-control {
    padding: 0 14px !important;
    line-height: 38px !important;
    border: 1px solid #cbd5e1 !important;
}

.cat-toolbar-actions {
    display: flex !important;
    align-items: flex-end !important;
    gap: 8px !important;
    flex-shrink: 0 !important;
    height: 40px !important;
}

.cat-btn-filter {
    background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
    color: #ffffff !important;
    border: none !important;
    padding: 0 20px !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.22) !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
}

.cat-btn-filter:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554)) !important;
    color: #ffffff !important;
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.32) !important;
    transform: translateY(-1px) !important;
}

.cat-btn-reset {
    background: #ffffff !important;
    color: #475569 !important;
    border: 1px solid #cbd5e1 !important;
    padding: 0 16px !important;
    font-weight: 700 !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    text-decoration: none !important;
}

.cat-btn-reset:hover {
    background: #f8fafc !important;
    color: #1e293b !important;
    border-color: #94a3b8 !important;
}



.cat-list-wrap {
    padding: 0 0 8px;
}

.cat-tree-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    margin-bottom: 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 13px;
    color: #475569;
}

.cat-tree-summary {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

.cat-tree-summary i {
    color: var(--primary-color);
}

.cat-tree-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.cat-tree-btn {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.cat-tree-btn:hover {
    background: #f1f5f9;
    color: #1e293b;
    border-color: #94a3b8;
}

.cat-type-block {
    transition: all 0.25s ease;
}

.cat-type-block + .cat-type-block {
    border-top: 1px solid #edf2f7;
    margin-top: 20px;
    padding-top: 16px;
}

.cat-type-head {
    padding: 12px 16px;
    font-size: 14px;
    font-weight: 700;
    color: #374151;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    cursor: pointer;
    user-select: none;
    border-radius: 10px;
    transition: background-color 0.2s ease;
}

.cat-type-head:hover {
    background-color: #f1f5f9;
}

.cat-type-head-title {
    display: flex;
    align-items: center;
    gap: 8px;
}

.cat-type-head-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.cat-type-toggle-arrow {
    transition: transform 0.2s ease;
    color: #64748b;
    font-size: 12px;
}

.cat-type-toggle-hint {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    text-transform: none;
}

.cat-type-block.is-collapsed > *:not(.cat-type-head) {
    display: none !important;
}

.cat-type-block.is-collapsed .cat-type-toggle-arrow {
    transform: rotate(-90deg);
}

.cat-type-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 22px;
    height: 22px;
    padding: 0 7px;
    border-radius: 999px;
    background: rgba(var(--primary-rgb), 0.08);
    color: var(--primary-color);
    font-size: 11px;
    font-weight: 700;
}

.cat-empty {
    margin: 0 16px 14px;
    padding: 12px 14px;
    border: 1px dashed #cbd5e1;
    border-radius: 6px;
    background: #fff;
    color: #6b7280;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    font-size: 13px;
}

.cat-empty strong {
    color: #374151;
}

@keyframes catFadeIn {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cat-list-container {
    margin: 0 16px 14px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.cat-item-card {
    display: grid;
    grid-template-columns: 1.3fr 1fr auto;
    gap: 20px;
    align-items: center;
    padding: 20px 24px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    animation: catFadeIn 0.25s ease-out;
}

.cat-item-card:hover {
    background: #fafbfe;
    box-shadow: 0 8px 24px rgba(var(--primary-rgb), 0.08);
    border-color: rgba(var(--primary-rgb), 0.2);
    transform: translateY(-2px);
}

.cat-item-card.is-child {
    margin-left: calc(var(--depth, 1) * 48px);
    margin-right: calc(var(--depth, 1) * 16px);
    background: #fcfdfd;
    border-left: 3px solid rgba(var(--primary-rgb), 0.4) !important;
    padding: 12px 18px;
    position: relative;
    margin-top: 2px;
    margin-bottom: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.01);
    animation: catFadeIn 0.25s ease-out;
}

.cat-item-card.is-child:hover {
    background: #f5f8ff;
    box-shadow: 0 6px 18px rgba(var(--primary-rgb), 0.06);
    border-color: rgba(var(--primary-rgb), 0.2);
    transform: translateY(-1px);
}

.cat-item-card.is-child::before {
    content: "";
    position: absolute;
    left: -24px;
    width: 24px;
    border-left: 1.5px solid #cbd5e1;
    pointer-events: none;
}

.cat-item-card.is-child:not(.is-last-child)::before {
    top: -14px;
    bottom: -14px;
}

.cat-item-card.is-child.is-last-child::before {
    top: -14px;
    height: calc(50% + 14px);
    border-bottom: 1.5px solid #cbd5e1;
    border-bottom-left-radius: 6px;
}

.cat-item-card.is-child::after {
    content: "";
    position: absolute;
    top: 50%;
    left: -24px;
    width: 24px;
    height: 1.5px;
    background-color: #cbd5e1;
    pointer-events: none;
}

.cat-item-card.is-child.is-last-child::after {
    display: none;
}

.cat-item-card.is-child .cat-indent {
    display: none;
}

.cat-item-main {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
}

.cat-indent {
    width: calc(var(--depth, 0) * 20px);
    min-width: calc(var(--depth, 0) * 20px);
    position: relative;
    flex-shrink: 0;
}

.cat-item-avatar {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: rgba(var(--primary-rgb), 0.08);
    border: 1px solid rgba(var(--primary-rgb), 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    overflow: hidden;
    flex-shrink: 0;
    color: var(--primary-color);
    position: relative;
}

.cat-item-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cat-avatar-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--primary-rgb), 0.08);
    color: var(--primary-color);
}

.cat-default-svg-icon {
    width: 24px;
    height: 24px;
    color: var(--primary-color);
    opacity: 0.85;
}

.cat-avatar-text {
    font-size: 15px;
    font-weight: 700;
    color: var(--primary-color);
    text-align: center;
    word-break: break-all;
    padding: 0 2px;
}

.cat-item-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.cat-item-name {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.3;
}

.cat-item-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.cat-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
}

.cat-pill-badge-root {
    background: rgba(var(--primary-rgb), 0.08);
    color: var(--primary-color);
    border: 1px solid rgba(var(--primary-rgb), 0.12);
}

.cat-pill-badge-child {
    background: #f0f9ff;
    color: #0369a1;
    border: 1px solid #bae6fd;
    box-shadow: 0 1px 2px rgba(3, 105, 161, 0.03);
}

.cat-item-parent-line {
    font-size: 12px;
    color: #64748b;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.cat-parent-connector {
    color: #cbd5e1;
    font-family: monospace;
}

.cat-parent-name {
    color: #475569;
    font-weight: 600;
}

.cat-pill-badge-level {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
}

.cat-item-meta {
    font-size: 12.5px;
    color: #475569;
    line-height: 1.6;
    display: flex;
    flex-direction: column;
    gap: 3px;
    border-left: 1px solid #e2e8f0;
    padding-left: 20px;
}

.cat-item-meta div {
    display: flex;
    align-items: center;
    gap: 6px;
}

.cat-item-meta i {
    width: 14px;
    color: #94a3b8;
    text-align: center;
}

.cat-item-actions-wrapper {
    display: flex;
    align-items: center;
    gap: 16px;
    justify-content: flex-end;
}

.cat-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    padding: 5px 12px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
}

.cat-status-badge-active {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}

.cat-status-badge-inactive {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.cat-action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

.cat-action-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}

.cat-action-btn-status.active {
    background: rgba(16, 185, 129, 0.08);
    color: #10b981;
}

.cat-action-btn-status.active:hover {
    background: rgba(16, 185, 129, 0.15);
    color: #059669;
    transform: translateY(-1px);
}

.cat-action-btn-status.inactive {
    background: #f1f5f9;
    color: #94a3b8;
}

.cat-action-btn-status.inactive:hover {
    background: #e2e8f0;
    color: #475569;
    transform: translateY(-1px);
}

.cat-action-btn-delete {
    background: #fef2f2;
    color: #ef4444;
}

.cat-action-btn-delete:hover {
    background: #fee2e2;
    color: #b91c1c;
    transform: translateY(-1px);
}

.cat-row-toggle-btn {
    background: #fff;
    border: 1px solid #e2e8f0;
    color: #64748b;
    cursor: pointer;
    padding: 0;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    transition: transform 0.2s ease, all 0.2s ease;
    margin-right: 8px;
    flex-shrink: 0;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.cat-row-toggle-btn:hover {
    color: var(--primary-color);
    background: #f8fafc;
    border-color: rgba(var(--primary-rgb), 0.3);
    box-shadow: 0 2px 6px rgba(var(--primary-rgb), 0.08);
}

.cat-row-toggle-btn.is-active {
    transform: rotate(90deg);
}

.cat-row-toggle-placeholder {
    width: 28px;
    margin-right: 8px;
    flex-shrink: 0;
    display: inline-block;
}

@media (max-width: 1024px) {
    .cat-toolbar {
        justify-content: space-between;
    }
    
    .cat-item-card {
        grid-template-columns: 1fr;
        align-items: flex-start;
        gap: 16px;
    }

    .cat-item-actions-wrapper {
        justify-content: flex-start;
        width: 100%;
    }

    .cat-toolbar .cat-field,
    .cat-toolbar .cat-field:first-child {
        flex: 1 1 220px;
        min-width: 0;
    }

    .cat-toolbar-actions {
        margin-left: 0;
    }
}

@media (max-width: 768px) {
    .cat-page-head,
    .cat-empty {
        flex-direction: column;
        align-items: flex-start;
    }

    .cat-toolbar {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
    }

    .cat-toolbar .cat-field {
        width: 100%;
        margin-right: 0 !important;
    }

    .cat-toolbar-actions {
        width: 100%;
        justify-content: flex-end;
        margin-top: 4px;
        margin-left: 0 !important;
    }

    .cat-form-table,
    .cat-form-table tbody,
    .cat-form-table tr,
    .cat-form-table th,
    .cat-form-table td {
        display: block;
        width: 100%;
    }

    .cat-form-table th {
        text-align: left;
        padding: 0;
        margin-bottom: 4px;
    }

    .cat-form-table td {
        margin-bottom: 2px;
    }

    .cat-form-table tr {
        margin-bottom: 10px;
    }
}

@media (max-width: 1024px) {
    .cat-item-card.is-child {
        margin-left: 12px;
        margin-right: 0;
    }

    .cat-hero-header > div {
        gap: 16px;
        flex-wrap: wrap;
    }

    .cat-item-card {
        grid-template-columns: minmax(0, 1.2fr) minmax(180px, 1fr) auto;
        gap: 14px;
        padding: 16px;
    }

    .cat-item-main,
    .cat-item-info,
    .cat-item-meta {
        min-width: 0;
    }

    .cat-item-name,
    .cat-item-parent-line,
    .cat-item-meta div {
        overflow-wrap: anywhere;
    }
}

@media (max-width: 768px) {
    .cat-page {
        min-width: 0;
    }

    .cat-hero-header {
        padding: 18px;
        border-radius: 14px;
    }

    .cat-hero-header > div {
        align-items: stretch !important;
    }

    .cat-hero-header > div > div,
    .cat-hero-btn {
        width: 100%;
    }

    .cat-hero-btn {
        justify-content: center;
    }

    .cat-form-wrap {
        padding: 14px;
    }

    .cat-toolbar {
        padding: 14px;
        gap: 12px;
    }

    .cat-toolbar .cat-field,
    .cat-toolbar .cat-field:first-child {
        flex: 1 1 100% !important;
        min-width: 100% !important;
        width: 100% !important;
    }

    .cat-toolbar-actions {
        width: 100% !important;
        margin-left: 0 !important;
        margin-top: 4px !important;
        height: auto !important;
        display: flex !important;
        gap: 8px !important;
    }

    .cat-toolbar-actions .cat-btn-filter,
    .cat-toolbar-actions .cat-btn-reset {
        flex: 1 !important;
        justify-content: center !important;
    }

    .cat-item-card,
    .cat-item-card.is-child {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        margin-left: 0;
        margin-right: 0;
        padding: 14px;
    }

    .cat-item-card.is-child {
        border-left-width: 2px !important;
    }

    .cat-item-card.is-child::before,
    .cat-item-card.is-child::after {
        display: none;
    }

    .cat-item-main {
        align-items: flex-start;
        gap: 10px;
    }

    .cat-indent,
    .cat-row-toggle-placeholder {
        display: none;
    }

    .cat-item-avatar {
        width: 44px;
        height: 44px;
        font-size: 18px;
    }

    .cat-item-meta {
        border-left: 0;
        border-top: 1px solid #e2e8f0;
        padding: 10px 0 0;
    }

    .cat-item-actions-wrapper {
        justify-content: space-between;
        width: 100%;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }

    .cat-type-head {
        padding: 12px;
    }

    .cat-list-container {
        margin-left: 10px;
        margin-right: 10px;
    }
}

@media (max-width: 375px) {
    .cat-item-badges {
        align-items: flex-start;
    }
}
.cat-publication-sites{border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;min-width:0}
.cat-publication-sites[hidden]{display:none}
.cat-publication-sites legend{width:auto;padding:0 5px}
.cat-publication-options,.cat-publication-badges{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.cat-publication-option{display:inline-flex;align-items:center;gap:8px;margin:0;padding:10px 14px;border:1px solid #dbe3ef;border-radius:8px;font:600 13px Inter,sans-serif;color:#334155;cursor:pointer}
.cat-publication-option input{accent-color:var(--primary-color);width:16px;height:16px;margin:0}
.cat-publication-option:has(input:checked){border-color:var(--primary-color);background:#fff7f7}
.cat-site-badge{white-space:nowrap}
.cat-site-badge-kotora{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
.cat-site-badge-edura{background:#fff1f2;color:#9f1239;border:1px solid #fecdd3}
</style>

<div class="cat-page">
    <x-center.page-header
        title="Quản lý danh mục"
        description="Quản lý hệ thống phân loại danh mục cho chương trình, đề thi, môn học và câu hỏi."
        icon="fa-folder-open"
    >
        <x-slot name="actions">
            <button type="button" class="center-page-header-btn" onclick="openCreateModal()">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Thêm danh mục</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="$statCards" />

    <div id="catModal" class="cat-modal-overlay" onclick="if(event.target===this) closeCategoryModal()">
        <div class="cat-modal-dialog">
            <div class="cat-modal-header">
                <h3 id="catModalTitle">
                    <span class="cat-modal-header-icon-badge"><i class="fa fa-plus"></i></span> Thêm danh mục mới
                </h3>
                <button type="button" class="cat-modal-close" onclick="closeCategoryModal()" aria-label="Đóng">&times;</button>
            </div>
            <form id="catForm" action="{{ route('ad.center.category.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="icon" id="catIconHidden" value="{{ old('icon') }}">
                <input type="hidden" name="thu_tu" id="catOrderInput" value="{{ old('thu_tu', 0) }}">
                
                <div class="cat-modal-body">
                    <div class="cat-form-group">
                        <x-center.form-select
                            id="catTypeSelect"
                            name="loai"
                            label="Sử dụng cho *"
                            placeholder="-- Chọn nơi sử dụng --"
                            selected="{{ $defaultType }}"
                            :options="$typeSelectOptions"
                            required
                        />
                    </div>

                    <div class="cat-form-group">
                        <label class="cat-form-label">Tên danh mục <span class="cat-req">*</span></label>
                        <input
                            type="text"
                            name="ten"
                            id="catNameInput"
                            class="cat-control"
                            placeholder="Nhập tên danh mục..."
                            value="{{ old('ten') }}"
                            required
                        >
                    </div>

                    <div class="cat-form-guidance">
                        <strong>Cách sử dụng</strong>
                        <ul>
                            <li>Để trống “Nằm trong danh mục nào?” thì danh mục mới sẽ là danh mục cha.</li>
                            <li>Chọn một danh mục có sẵn thì danh mục mới sẽ là danh mục con. Ví dụ: chọn “Tiếng Nhật”, rồi tạo “Ngữ pháp” thì “Ngữ pháp” nằm trong “Tiếng Nhật”.</li>
                        </ul>
                        <div id="parentCatHint"></div>
                    </div>

                    <div class="cat-form-group">
                        <x-center.searchable-select
                            id="parentCatSelect"
                            name="parent_id"
                            label="Nằm trong danh mục nào?"
                            placeholder="Không chọn — tạo danh mục cấp cha"
                            search-placeholder="Tìm tên danh mục cha..."
                            empty-text="Không tìm thấy danh mục phù hợp"
                            selected="{{ old('parent_id', '') }}"
                            :options="$parentSelectOptions"
                        />
                    </div>

                    <fieldset id="catPublicationSites" class="cat-form-group cat-publication-sites" hidden>
                        <legend class="cat-form-label">Nơi phát hành đợt thi</legend>
                        <div class="cat-publication-options">
                            @foreach ($publicationSiteOptions as $siteCode => $siteLabel)
                                <label class="cat-publication-option">
                                    <input type="checkbox" name="publication_sites[]" value="{{ $siteCode }}" @checked(in_array($siteCode, old('publication_sites', []), true))>
                                    <span>{{ $siteLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="cat-icon-hint">Áp dụng cho tất cả đề thuộc đợt. Chọn cả hai để phát hành chung; bỏ chọn để ngừng nhận lượt thi mới.</p>
                    </fieldset>

                    <div class="cat-form-group">
                        <label class="cat-form-label">Icon đại diện</label>
                        <div class="cat-icon-inline">
                            <div class="cat-icon-preview" id="iconPreview" style="width: 48px; height: 48px; border-radius: 8px;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px; color: var(--primary-color); opacity: 0.8;">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                            <div style="flex:1">
                                <label class="cat-upload-btn">
                                    <i class="fa fa-cloud-upload"></i> Chọn ảnh Icon
                                    <input type="file" name="icon_image" accept="image/*" onchange="previewIcon(this)">
                                </label>
                                <span id="selectedFileName" style="font-size: 12px; color: #475569; margin-left: 8px; font-weight: 500;"></span>
                                <div class="cat-icon-hint">
                                    <i class="fa fa-info-circle"></i> Kích thước gợi ý: <strong>32x32px</strong> (Chấp nhận JPG, PNG, GIF, SVG - Tối đa 2MB)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cat-form-group">
                        <label class="cat-form-label">Mô tả</label>
                        <textarea name="mo_ta" id="catDescInput" class="cat-textarea" placeholder="Nhập mô tả ngắn gọn về danh mục (tùy chọn)...">{{ old('mo_ta') }}</textarea>
                    </div>

                    <div class="cat-form-group">
                        <x-center.form-select
                            id="catActiveSelect"
                            name="is_active"
                            label="Chế độ hiển thị"
                            placeholder="Chọn trạng thái"
                            selected="{{ old('is_active', '1') }}"
                            :options="$activeSelectOptions"
                            :show-placeholder="false"
                        />
                    </div>
                </div>

                <div class="cat-modal-footer">
                    <x-center.form-button type="button" variant="secondary" onclick="closeCategoryModal()">
                        <i class="fa fa-times"></i> Hủy
                    </x-center.form-button>
                    <x-center.form-button type="submit" variant="primary" id="catModalSubmitBtn">
                        <i class="fa fa-save"></i> Lưu danh mục
                    </x-center.form-button>
                </div>
            </form>
        </div>
    </div>

    <x-center.filter-bar
        :action="route('ad.center.category.index')"
        id="category-filter-form"
        title="Bộ lọc danh mục"
        :collapsible="true"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="request('search', request('q', ''))"
        search-placeholder="Tìm kiếm theo tên danh mục..."
        :reset-url="route('ad.center.category.index')"
    >
        <x-slot:fields>
            <x-center.form-select
                id="filterPublicationSite"
                name="publication_site"
                label="Nơi phát hành"
                placeholder="Tất cả site"
                :selected="$publicationSiteFilter"
                :options="$publicationSiteFilterOptions"
            />
            <x-center.form-select
                id="filterLoaiSelect"
                name="loai"
                label="Sử dụng cho"
                placeholder="Tất cả mục sử dụng"
                selected="{{ request('loai', '') }}"
                :options="$filterTypeOptions"
            />
            <x-center.searchable-select
                class="cat-filter-category"
                id="filterCategorySelect"
                name="category_id"
                label="Danh mục"
                placeholder="Tất cả danh mục"
                search-placeholder="Tìm tên danh mục..."
                empty-text="Không tìm thấy danh mục phù hợp"
                selected="{{ request('category_id', '') }}"
                :options="$filterCategoryOptions"
            />
            <x-center.form-select
                id="filterActiveSelect"
                name="is_active"
                label="Chế độ hiển thị"
                placeholder="Tất cả chế độ"
                selected="{{ request('is_active', '') }}"
                :options="$activeSelectOptions"
            />
            <x-center.form-select
                id="filterSortSelect"
                name="sort"
                label="Sắp xếp"
                placeholder="Chọn kiểu sắp xếp"
                selected="{{ request('sort', 'newest') }}"
                :options="$sortOptions"
                :show-placeholder="false"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="cat-panel">
        <div class="cat-list-wrap">
            @php
                $hasSearchOrFilter = !empty(request('search')) || !empty(request('q')) || !empty(request('loai')) || request()->filled('category_id') || request()->filled('is_active') || request()->filled('publication_site');
            @endphp

            <div class="cat-tree-toolbar">
                <div class="cat-tree-summary">
                    <i class="fa fa-folder-open-o"></i> 
                    Hiển thị <strong>{{ count($typeLabels) }}</strong> nhóm danh mục
                </div>
                <div class="cat-tree-actions">
                    <button type="button" class="cat-tree-btn" onclick="expandAllTypeBlocks()">
                        <i class="fa fa-expand"></i> Mở rộng tất cả
                    </button>
                    <button type="button" class="cat-tree-btn" onclick="collapseAllTypeBlocks()">
                        <i class="fa fa-compress"></i> Thu gọn tất cả
                    </button>
                </div>
            </div>

            @foreach($typeLabels as $type => $typeLabel)
                @php
                    $cats = $grouped[$type] ?? collect();
                    $visibleCount = $cats->where('is_virtual', '!=', true)->count();
                    $shouldCollapse = !$hasSearchOrFilter;
                @endphp
                <div class="cat-type-block {{ $shouldCollapse ? 'is-collapsed' : '' }}">
                    <div class="cat-type-head" onclick="toggleTypeBlock(this)">
                        <div class="cat-type-head-title">
                            <i class="fa fa-chevron-down cat-type-toggle-arrow"></i>
                            <span>{{ $typeIcons[$type] ?? '📁' }}</span>
                            <span>{{ $typeLabel }}</span>
                            <span class="cat-type-badge">{{ $visibleCount }}</span>
                        </div>
                        <div class="cat-type-head-right">
                            <span class="cat-type-toggle-hint">{{ $shouldCollapse ? 'Mở rộng' : 'Thu gọn' }}</span>
                        </div>
                    </div>

                    @if($cats->isEmpty())
                        <x-center.empty-state
                            style="display: block;"
                            icon="fa-folder-open-o"
                            title="Chưa có danh mục cho nhóm {{ $typeLabel }}"
                            description="Dùng nút Thêm danh mục phía trên để tạo mới và gán vào cây phân cấp phù hợp."
                        />
                    @else
                        <div class="cat-list-container">
                            @foreach($cats as $c)
                                @php
                                    $depth = (int) ($c->depth ?? 0);
                                    $isVirtual = !empty($c->is_virtual);
                                    $hasChildren = $cats->contains('parent_id', $c->id) || ($isVirtual && $cats->count() > 1);
                                @endphp
                                @php
                                    $isLastChildOfDepth = false;
                                    if ($depth > 0) {
                                        $nextItem = $cats->slice($loop->index + 1, 1)->first();
                                        if (!$nextItem || (int)($nextItem->depth ?? 0) < $depth) {
                                            $isLastChildOfDepth = true;
                                        }
                                    }
                                @endphp
                                <div class="cat-item-card {{ $depth > 0 ? 'is-child' : '' }} {{ $isLastChildOfDepth ? 'is-last-child' : '' }}" 
                                     data-depth="{{ $depth }}" 
                                     @if($depth > 0) style="display: none;" @endif>
                                    <div class="cat-item-main">
                                        <div class="cat-indent" style="--depth: {{ min($depth, 4) }};"></div>
                                        
                                        @if($depth === 0 && $hasChildren)
                                            <button type="button" class="cat-row-toggle-btn" onclick="toggleSubcategories(this)">
                                                <i class="fa fa-chevron-right"></i>
                                            </button>
                                        @elseif($depth === 0)
                                            <span class="cat-row-toggle-placeholder"></span>
                                        @endif

                                        @php
                                            $iconUrl = null;
                                            $iconText = null;
                                            if (!empty($c->icon)) {
                                                $trimmedIcon = trim($c->icon);
                                                if (str_starts_with($trimmedIcon, 'http://') || str_starts_with($trimmedIcon, 'https://')) {
                                                    $iconUrl = $trimmedIcon;
                                                } elseif (str_starts_with($trimmedIcon, 'storage/')) {
                                                    $iconUrl = asset($trimmedIcon);
                                                } elseif (str_starts_with($trimmedIcon, '/') || str_starts_with($trimmedIcon, './')) {
                                                    $iconUrl = asset(ltrim($trimmedIcon, './'));
                                                } elseif (preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $trimmedIcon) || str_contains($trimmedIcon, '/')) {
                                                    $iconUrl = asset('storage/' . ltrim($trimmedIcon, '/'));
                                                } else {
                                                    $iconText = mb_substr($trimmedIcon, 0, 10);
                                                }
                                            }
                                        @endphp

                                        <div class="cat-item-avatar">
                                            @if($iconUrl)
                                                <img src="{{ $iconUrl }}" alt="{{ $c->ten }}" onerror="this.onerror=null; this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                                                <div class="cat-avatar-fallback" style="display: none;">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cat-default-svg-icon">
                                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                        <polyline points="21 15 16 10 5 21"></polyline>
                                                    </svg>
                                                </div>
                                            @elseif($iconText)
                                                <span class="cat-avatar-text">{{ $iconText }}</span>
                                            @else
                                                <div class="cat-avatar-fallback" style="display: flex;">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cat-default-svg-icon">
                                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                        <polyline points="21 15 16 10 5 21"></polyline>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="cat-item-info">
                                            <div class="cat-item-badges">
                                                <span class="cat-pill-badge {{ empty($c->parent_name) ? 'cat-pill-badge-root' : 'cat-pill-badge-child' }}">
                                                    <i class="fa {{ empty($c->parent_name) ? 'fa-sitemap' : 'fa-level-down' }}"></i>
                                                    {{ $isVirtual ? 'Nhóm gốc' : (empty($c->parent_name) ? 'Danh mục gốc' : 'Danh mục con') }}
                                                </span>
                                                <span class="cat-pill-badge cat-pill-badge-level">Cấp {{ $depth + 1 }}</span>
                                            </div>
                                            <h4 class="cat-item-name">{{ $c->ten }}</h4>
                                            @if(!empty($c->parent_name))
                                                <div class="cat-item-parent-line">
                                                    <span class="cat-parent-connector">↳</span> Thuộc danh mục: <strong class="cat-parent-name">{{ $c->parent_name }}</strong>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="cat-item-meta">
                                        <div><i class="fa fa-tag"></i> <strong>Loại danh mục:</strong> {{ $c->type_full_label ?? ('Danh mục ' . $typeLabel) }}</div>
                                        <div><i class="fa fa-file-text-o"></i> <strong>Số đề thi thuộc danh mục:</strong> {{ number_format($c->exam_count ?? 0) }} đề thi</div>
                                        @if(!empty($c->created_at))
                                            <div><i class="fa fa-calendar"></i> <strong>Ngày tạo:</strong> {{ $c->created_at_formatted ?? \Carbon\Carbon::parse($c->created_at)->format('d/m/Y H:i') }}</div>
                                        @endif
                                        @if(!empty($c->parent_name))
                                            <div><i class="fa fa-sitemap"></i> Thuộc: <strong>{{ $c->parent_name }}</strong></div>
                                        @endif
                                        @if(!$isVirtual && !empty($c->source_loai_label) && $c->source_loai_label !== $typeLabel)
                                            <div><i class="fa fa-folder-open"></i> Nguồn gốc: {{ $c->source_loai_label }}</div>
                                        @endif
                                        @if(($c->related_count_label ?? '') !== 'đề thi' && ($c->related_count ?? 0) > 0)
                                            <div><i class="fa fa-cubes"></i> Có {{ number_format($c->related_count ?? 0) }} {{ $c->related_count_label ?? 'mục' }} liên quan</div>
                                        @endif
                                    </div>

                                    <div class="cat-item-actions-wrapper">
                                        @if ($c->is_publication_round ?? false)
                                            <span class="cat-publication-badges" aria-label="Nơi phát hành">
                                                @forelse ($c->publication_badges as $siteCode => $siteLabel)
                                                    <span class="cat-status-badge cat-site-badge cat-site-badge-{{ $siteCode }}">{{ $siteLabel }}</span>
                                                @empty
                                                    <span class="cat-status-badge cat-status-badge-inactive">Chưa chọn site</span>
                                                @endforelse
                                            </span>
                                        @endif
                                        @if($isVirtual)
                                            <span class="cat-status-badge cat-status-badge-active">Nhóm hệ thống</span>
                                        @else
                                            <span class="cat-status-badge {{ $c->is_active ? 'cat-status-badge-active' : 'cat-status-badge-inactive' }}">{{ $c->is_active ? 'Công khai' : 'Cá nhân' }}</span>
                                            <div class="cat-action-buttons">
                                                <button type="button" class="center-act-btn center-act-btn-edit" onclick="openEditModal({{ json_encode($c) }})" title="Chỉnh sửa">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                                <form action="{{ route('ad.center.category.toggle_status', ['id' => $c->id]) }}" method="POST" style="margin:0;">
                                                    @csrf
                                                    <button type="submit" class="center-act-btn {{ $c->is_active ? 'center-act-btn-success' : 'center-act-btn-view' }}" title="{{ $c->is_active ? 'Chuyển sang Cá nhân' : 'Chuyển sang Công khai' }}" aria-label="{{ $c->is_active ? 'Chuyển sang Cá nhân' : 'Chuyển sang Công khai' }}">
                                                        <i class="fa {{ $c->is_active ? 'fa-lock' : 'fa-globe' }}"></i>
                                                    </button>
                                                </form>
                                                @if($c->can_delete ?? false)
                                                    <form action="{{ route('ad.center.category.destroy', ['id' => $c->id]) }}" method="POST" onsubmit="return confirm('Xóa danh mục «{{ $c->ten }}»?')" style="margin:0;">
                                                        @csrf
                                                        <button type="submit" class="center-act-btn center-act-btn-danger" title="Xóa">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
</div>

<script>
function filterParentCats(showAll = false) {
    const typeSelect = document.getElementById('catTypeSelect');
    const parentSelect = document.getElementById('parentCatSelect');

    if (!typeSelect || !parentSelect) {
        return;
    }

    const selectedType = typeSelect.value;
    const parentHint = document.getElementById('parentCatHint');
    let availableParents = 0;

    parentSelect.options[0].text = selectedType === 'dot_thi'
        ? 'Không chọn danh mục cấp trên'
        : 'Không chọn — tạo danh mục cấp cha';

    Array.from(parentSelect.options).forEach(function (option) {
        const optionType = option.getAttribute('data-type');
        const visible = showAll || !optionType || optionType === selectedType;

        option.hidden = !visible;
        option.disabled = !visible;
        if (optionType && visible) availableParents++;
    });

    if (parentSelect.selectedOptions.length && parentSelect.selectedOptions[0].hidden) {
        parentSelect.value = '';
    }

    window.CenterSearchableSelect?.sync(parentSelect);
    window.CenterFormSelect?.sync(typeSelect);

    if (parentHint) {
        parentHint.textContent = selectedType === 'dot_thi'
            ? 'Riêng Đợt thi: khi tạo mới và không chọn danh mục cha, hệ thống tự xếp dưới danh mục Đợt thi.'
            : !showAll && availableParents === 0
                ? 'Mục này chưa có danh mục cha. Bạn có thể tạo danh mục cấp cha đầu tiên.'
                : '';
    }
}

function toggleTypeBlock(headEl) {
    const block = headEl.closest('.cat-type-block');
    if (!block) return;
    const isCollapsed = block.classList.toggle('is-collapsed');
    const hint = headEl.querySelector('.cat-type-toggle-hint');
    if (hint) {
        hint.textContent = isCollapsed ? 'Mở rộng' : 'Thu gọn';
    }
}

function expandAllTypeBlocks() {
    document.querySelectorAll('.cat-type-block').forEach(block => {
        block.classList.remove('is-collapsed');
        const hint = block.querySelector('.cat-type-toggle-hint');
        if (hint) hint.textContent = 'Thu gọn';
    });
    document.querySelectorAll('.cat-row-toggle-btn').forEach(btn => {
        if (!btn.classList.contains('is-active')) {
            toggleSubcategories(btn);
        }
    });
}

function collapseAllTypeBlocks() {
    document.querySelectorAll('.cat-type-block').forEach(block => {
        block.classList.add('is-collapsed');
        const hint = block.querySelector('.cat-type-toggle-hint');
        if (hint) hint.textContent = 'Mở rộng';
    });
    document.querySelectorAll('.cat-row-toggle-btn').forEach(btn => {
        if (btn.classList.contains('is-active')) {
            toggleSubcategories(btn);
        }
    });
}

function toggleSubcategories(btn) {
    const row = btn.closest('.cat-item-card');
    
    if (!row) return;

    btn.classList.toggle('is-active');
    const isExpanded = btn.classList.contains('is-active');
    let next = row.nextElementSibling;

    while (next && next.classList.contains('cat-item-card') && next.classList.contains('is-child')) {
        next.style.display = isExpanded ? 'grid' : 'none';
        next = next.nextElementSibling;
    }
}

function syncPublicationSites() {
    const group = document.getElementById('catPublicationSites');
    const form = document.getElementById('catForm');
    const isRound = document.getElementById('catTypeSelect')?.value === 'dot_thi' && form?.dataset.publicationRoot !== '1';
    group.hidden = !isRound;
    group.querySelectorAll('input').forEach(input => { input.disabled = !isRound; });
}

function openCreateModal(type, restoreInput = false) {
    const modal = document.getElementById('catModal');
    const form = document.getElementById('catForm');
    const title = document.getElementById('catModalTitle');
    const submitBtn = document.getElementById('catModalSubmitBtn');
    const typeSelect = document.getElementById('catTypeSelect');

    if (!modal || !form) return;

    form.reset();
    form.dataset.publicationRoot = '0';
    const selectedSites = restoreInput ? @json(old('publication_sites', [])) : [];
    form.querySelectorAll('[name="publication_sites[]"]').forEach(input => { input.checked = selectedSites.includes(input.value); });
    form.action = "{{ route('ad.center.category.store') }}";

    document.getElementById('catOrderInput').value = '0';
    
    const hiddenIcon = document.getElementById('catIconHidden');
    
    if (hiddenIcon) hiddenIcon.value = '';

    const fileNameSpan = document.getElementById('selectedFileName');
    
    if (fileNameSpan) fileNameSpan.textContent = '';

    if (title) {
        title.innerHTML = '<span class="cat-modal-header-icon-badge"><i class="fa fa-plus"></i></span> Thêm danh mục mới';
    }

    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fa fa-save"></i> Lưu danh mục';
    }

    if (type && typeSelect) {
        typeSelect.value = type;
    }

    const activeSelect = document.getElementById('catActiveSelect');
    
    if (activeSelect) activeSelect.value = '1';

    syncPublicationSites();
    updateIconPreview('');
    filterParentCats(true);

    if (window.CenterFormSelect) {
        if (typeSelect) window.CenterFormSelect.sync(typeSelect);
        
        if (activeSelect) window.CenterFormSelect.sync(activeSelect);
    }

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';

    setTimeout(function () {
        const nameInput = document.getElementById('catNameInput');
        
        if (nameInput) nameInput.focus();
    }, 150);
}

function openEditModal(category) {
    const modal = document.getElementById('catModal');
    const form = document.getElementById('catForm');
    const title = document.getElementById('catModalTitle');
    const submitBtn = document.getElementById('catModalSubmitBtn');

    if (!modal || !form || !category) return;

    form.reset();
    form.action = `/admincp/center/danh-muc/${category.id}/sua`;
    form.dataset.publicationRoot = category.display_loai === 'dot_thi' && !category.is_publication_round ? '1' : '0';
    form.querySelectorAll('[name="publication_sites[]"]').forEach(input => {
        input.checked = (category.publication_sites || []).includes(input.value);
    });

    if (title) {
        title.innerHTML = '<span class="cat-modal-header-icon-badge"><i class="fa fa-pencil"></i></span> Chỉnh sửa danh mục';
    }
    
    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fa fa-save"></i> Cập nhật danh mục';
    }

    document.getElementById('catNameInput').value = category.ten || '';

    const typeSelect = document.getElementById('catTypeSelect');
    
    if (typeSelect) {
        typeSelect.value = category.display_loai || category.loai || 'general';
    }

    document.getElementById('catDescInput').value = category.mo_ta || '';
    document.getElementById('catOrderInput').value = category.thu_tu ?? 0;

    const activeSelect = document.getElementById('catActiveSelect');
    
    if (activeSelect) {
        activeSelect.value = category.is_active ? '1' : '0';
    }

    const hiddenIcon = document.getElementById('catIconHidden');
    
    if (hiddenIcon) hiddenIcon.value = category.icon || '';

    const fileNameSpan = document.getElementById('selectedFileName');
    
    if (fileNameSpan) fileNameSpan.textContent = '';

    const parentSelect = document.getElementById('parentCatSelect');
    
    if (parentSelect) {
        parentSelect.value = category.parent_id || '';
    }

    filterParentCats();

    syncPublicationSites();
    updateIconPreview(category.icon);

    if (window.CenterFormSelect) {
        if (typeSelect) window.CenterFormSelect.sync(typeSelect);
        
        if (activeSelect) window.CenterFormSelect.sync(activeSelect);
    }

    window.CenterSearchableSelect?.sync(parentSelect);

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

function closeCategoryModal() {
    const modal = document.getElementById('catModal');
    
    if (modal) {
        modal.classList.remove('is-open');
    }
    document.body.style.overflow = '';
}

function updateIconPreview(value) {
    const preview = document.getElementById('iconPreview');
    
    if (!preview) return;

    preview.innerHTML = '';

    if (value) {
        const str = String(value).trim();
        if (str.startsWith('http://') || str.startsWith('https://')) {
            preview.innerHTML = '<img src="' + str + '" alt="icon" style="width:100%;height:100%;object-fit:cover;" onerror="this.onerror=null; this.style.display=\'none\';">';
        } else if (str.includes('/') || /\.(jpg|jpeg|png|gif|webp|svg)$/i.test(str)) {
            const src = str.startsWith('/') ? str : '/storage/' + str.replace(/^\.\//, '');
            preview.innerHTML = '<img src="' + src + '" alt="icon" style="width:100%;height:100%;object-fit:cover;" onerror="this.onerror=null; this.style.display=\'none\';">';
        } else {
            preview.textContent = str;
        }
    } else {
        preview.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px; color: var(--primary-color); opacity: 0.8;">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <polyline points="21 15 16 10 5 21"></polyline>
        </svg>`;
    }
}

function previewIcon(input) {
    if (!input.files || !input.files[0]) {
        return;
    }

    const file = input.files[0];
    const fileNameSpan = document.getElementById('selectedFileName');
    
    if (fileNameSpan) {
        fileNameSpan.textContent = file.name;
    }

    const reader = new FileReader();
    reader.onload = function (event) {
        const preview = document.getElementById('iconPreview');
        
        if (preview) {
            preview.innerHTML = '<img src="' + event.target.result + '" alt="icon" style="width:100%;height:100%;object-fit:cover;">';
        }
    };
    reader.readAsDataURL(file);
}

document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('catTypeSelect');
    const parentSelect = document.getElementById('parentCatSelect');
    const filterTypeSelect = document.getElementById('filterLoaiSelect');
    const filterCategorySelect = document.getElementById('filterCategorySelect');

    function filterCategoryOptions() {
        if (!filterCategorySelect) return;

        const selectedType = filterTypeSelect?.value || '';

        Array.from(filterCategorySelect.options).forEach(option => {
            const optionType = option.getAttribute('data-type');
            const visible = !selectedType || !optionType || optionType === selectedType;

            option.hidden = !visible;
            option.disabled = !visible;
        });

        if (filterCategorySelect.selectedOptions[0]?.hidden) {
            filterCategorySelect.value = '';
        }

        window.CenterSearchableSelect?.sync(filterCategorySelect);
    }

    filterTypeSelect?.addEventListener('change', filterCategoryOptions);
    filterCategoryOptions();

    typeSelect?.addEventListener('change', function () {
        syncPublicationSites();
        filterParentCats();
    });

    parentSelect?.addEventListener('change', function () {
        const parentType = this.selectedOptions[0]?.getAttribute('data-type');

        if (parentType && typeSelect) {
            typeSelect.value = parentType;
        }

        syncPublicationSites();
        filterParentCats(!parentType);
    });

    filterParentCats(!parentSelect?.value);

    if (window.CenterFormSelect) {
        ['filterLoaiSelect', 'filterActiveSelect', 'filterSortSelect', 'catTypeSelect', 'catActiveSelect'].forEach(id => {
            const el = document.getElementById(id);
            
            if (el) window.CenterFormSelect.sync(el);
        });
    }

    window.CenterSearchableSelect?.sync(parentSelect);

    if (@json($errors->any()) || @json((bool) session('flash_error'))) {
        openCreateModal(undefined, true);
    }
});
</script>
@endsection

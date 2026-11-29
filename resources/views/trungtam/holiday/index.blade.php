@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Cài đặt ngày nghỉ - Trung tâm')

@section('content')
<style>
:root {
    --primary-color: #1E3A8A;
    --primary-dark: #172554;
    --primary-light: #fef2f2;
    --primary-rgb: 30, 58, 138;
}

.order-hero {
    background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));
    border-radius: 16px;
    padding: 24px 28px;
    color: #ffffff;
    margin-bottom: 24px;
    box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.25);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}
.order-hero-content h2 {
    font-size: 22px;
    font-weight: 800;
    margin: 0 0 6px 0;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 10px;
}
.order-hero-content p {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.85);
    margin: 0;
}
.order-hero-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.order-hero-badge {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    color: #ffffff;
}
.order-btn-primary {
    background: #ffffff;
    color: var(--primary-color, #1E3A8A);
    border: none;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
.order-btn-primary:hover {
    background: #f8fafc;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    color: var(--primary-dark, #172554);
}

.order-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.order-stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 16px 20px;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    transition: all 0.2s ease;
}
.order-stat-card:hover {
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px -2px rgba(0, 0, 0, 0.05);
}
.order-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.order-stat-card h3 {
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 2px 0;
    color: #0f172a;
    line-height: 1.2;
}
.order-stat-card p {
    font-size: 12px;
    color: #64748b;
    margin: 0;
    font-weight: 600;
}

.order-status-summary {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 12px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 24px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.order-status-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    white-space: nowrap;
}
.order-status-item {
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}
.order-status-dot {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
}
.order-status-item strong {
    font-size: 13px;
    color: #0f172a;
}
.order-status-item span {
    font-size: 12px;
    color: #64748b;
    margin-left: 3px;
}

.dv-filter {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}
.dv-filter-form {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    margin: 0 !important;
    padding: 0 !important;
}
.dv-filter-item {
    flex: 1;
    min-width: 150px;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
}
.dv-filter-item.search-item {
    flex: 1.5;
    min-width: 180px;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
}
.dv-filter-item.has-picker {
    overflow: visible;
    position: relative;
    z-index: 2;
}
.dv-filter-item.has-picker .center-form-select,
.dv-filter-item.has-picker .center-form-date {
    width: 100%;
}
.dv-filter-item.has-picker .center-form-select.is-open {
    z-index: 30;
}
.dv-input-group {
    position: relative;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    height: 42px !important;
    margin: 0 !important;
}
.dv-input-group i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.dv-form-control {
    width: 100%;
    height: 42px !important;
    line-height: 40px !important;
    padding: 0 14px !important;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    color: #1e293b;
    background-color: #f8fafc;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    margin: 0 !important;
    vertical-align: middle !important;
    align-self: center !important;
    outline: none;
}
.dv-input-group .dv-form-control {
    padding-left: 36px !important;
}
select.dv-form-control {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%252364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 14px;
    padding-left: 36px !important;
    padding-right: 28px !important;
    cursor: pointer;
    height: 42px !important;
    line-height: 40px !important;
}
.dv-form-control:focus {
    outline: none;
    border-color: var(--primary-color, #1E3A8A);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12);
}
.dv-filter-btn-group {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    height: 42px !important;
    margin: 0 !important;
    padding: 0 !important;
    align-self: center !important;
}
.dv-btn-filter {
    height: 42px !important;
    line-height: 42px !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #ffffff !important;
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
.dv-btn-filter:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
    color: #ffffff !important;
}
.dv-btn-reset {
    height: 42px !important;
    line-height: 40px !important;
    padding: 0 16px !important;
    background: #f1f5f9;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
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
.dv-btn-reset:hover {
    background: #e2e8f0;
    color: #334155 !important;
    text-decoration: none !important;
    border-color: #cbd5e1 !important;
}

.order-panel {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}
.order-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    flex-wrap: wrap;
    gap: 12px;
}
.order-panel-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.order-panel-subtitle {
    font-size: 12px;
    color: #64748b;
    font-weight: 400;
}

.order-view-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    padding: 3px;
    height: 42px;
    box-sizing: border-box;
    border-radius: 999px;
    border: 1.5px solid var(--primary-color, #1E3A8A);
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
    gap: 0;
}
.order-switch-pill {
    position: absolute;
    top: 3px;
    left: 3px;
    height: calc(100% - 6px);
    width: 0;
    background: var(--primary-color, #1E3A8A);
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), width 0.3s ease;
    z-index: 1;
    pointer-events: none;
}
.order-switch-btn {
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
.order-switch-btn i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    line-height: 1;
}
.order-switch-btn:hover {
    color: var(--primary-color, #1E3A8A);
}
.order-switch-btn.active {
    color: #ffffff !important;
}

.order-table-scroll-hint {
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

.order-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}
.order-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
    font-size: 13px;
}
.order-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 14px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
    white-space: nowrap;
}
.order-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
    vertical-align: middle;
}
.order-table tbody tr:last-child td {
    border-bottom: none;
}
.order-table tbody tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04) !important;
}

.order-mobile-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
@media (max-width: 1024px) {
    .order-mobile-cards { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .order-mobile-cards { grid-template-columns: 1fr; }
}
.order-card-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.2s ease;
}
.order-card-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transform: translateY(-2px);
}
.order-card-body-top {
    margin-bottom: 14px;
}
.order-card-title {
    font-weight: 700;
    font-size: 15px;
    color: #0f172a;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.order-card-dates {
    display: flex;
    gap: 8px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}
.order-date-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
}
.order-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
}
.order-chip-general {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.order-chip-class {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.order-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}
.order-card-action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}
.order-card-action-btn.delete {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}
.order-card-action-btn.delete:hover {
    background: #dc2626;
    color: #ffffff;
}

.order-empty {
    text-align: center;
    padding: 60px 20px;
}
.order-empty-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin: 0 auto 14px auto;
}

.hl-modal-container {
    background: #ffffff;
    border-radius: 16px;
    padding: 0 !important;
    max-width: 480px !important;
    width: 90% !important;
    box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.25), 0 10px 15px -5px rgba(15, 23, 42, 0.1);
    position: relative;
    overflow: visible;
    margin: auto !important;
}
.hl-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    border-radius: 16px 16px 0 0;
    color: #0f172a;
}
.hl-modal-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary-color, #1E3A8A);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.hl-modal-title i {
    color: var(--primary-color, #1E3A8A);
}
.hl-modal-close {
    background: #f1f5f9;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    font-size: 18px;
    color: #64748b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    line-height: 1;
}
.hl-modal-close:hover {
    background: #fee2e2;
    color: #b91c1c;
}
.hl-modal-body {
    padding: 20px;
}
.hl-form-group {
    margin-bottom: 14px;
}
.hl-form-group label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 5px;
}
.hl-form-control {
    width: 100%;
    height: 42px;
    padding: 0 16px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 13px;
    color: #1e293b;
    background-color: #ffffff;
    box-sizing: border-box;
    transition: all 0.2s ease-in-out;
    outline: none;
}
.hl-form-control::placeholder,
textarea.hl-form-control::placeholder {
    color: #94a3b8;
}
select.hl-form-control {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%252364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    background-size: 14px;
    padding-right: 36px !important;
    cursor: pointer;
}
textarea.hl-form-control {
    height: auto !important;
    padding: 12px 16px;
    line-height: 1.5;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    resize: vertical;
    min-height: 80px;
    font-family: inherit;
    font-size: 13px;
}
.hl-form-control:focus,
textarea.hl-form-control:focus {
    outline: none;
    border-color: var(--primary-color, #1E3A8A) !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12) !important;
}
.hl-form-control.is-invalid,
textarea.hl-form-control.is-invalid {
    outline: none;
    border-color: #ef4444 !important;
    background-color: #fef2f2 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
}
.hl-invalid-feedback {
    display: none;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 500;
    color: #ef4444;
    margin-top: 5px;
}
.hl-invalid-feedback i {
    font-size: 12px;
}
.hl-form-row {
    display: flex;
    gap: 12px;
}
.hl-form-group .center-form-select,
.hl-form-group .center-form-date {
    width: 100%;
}
.hl-form-group .center-form-select.is-open {
    z-index: 40;
}
.hl-form-group .center-form-date-visible.is-invalid {
    background-color: #fff5f5 !important;
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15) !important;
}
.hl-btn-submit-modal {
    width: 100%;
    height: 42px;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    transition: all 0.2s ease;
    margin-top: 16px;
}
.hl-btn-submit-modal:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
}

.hl-confirm-modal {
    max-width: 440px !important;
    padding: 22px 24px !important;
    text-align: left !important;
    border-radius: 16px !important;
}
.hl-confirm-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 0;
}
.hl-confirm-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #fee2e2;
    color: #ef4444;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.hl-confirm-header h4 {
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.hl-confirm-body {
    font-size: 13.5px;
    color: #64748b;
    margin-top: 14px;
    margin-bottom: 20px;
    line-height: 1.55;
    text-align: left;
}
.hl-confirm-footer {
    border-top: 1.5px solid #f1f5f9;
    padding-top: 14px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.hl-confirm-btn {
    padding: 9px 20px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
}
.hl-confirm-cancel {
    background: #ffffff;
    color: #475569;
    border: 1px solid #cbd5e1;
}
.hl-confirm-cancel:hover {
    background: #f8fafc;
    color: #1e293b;
}
.hl-confirm-delete {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2);
}
.hl-confirm-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
}

@media (max-width: 768px) {
    .order-stats { grid-template-columns: repeat(2, 1fr); }
    .order-hero { flex-direction: column; align-items: flex-start; }
    .dv-filter-item { min-width: 100%; }
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Cài đặt ngày nghỉ"
        description="Trung tâm đào tạo · Quản lý ngày nghỉ lễ và nghỉ theo lớp"
        icon="fa-calendar-times-o"
        :badge="number_format($statTotal ?? 0) . ' ngày nghỉ'"
        action-label="Thêm ngày nghỉ"
        action-icon="fa-plus"
        action-on-click="document.getElementById('addHl').style.display='flex'; document.body.style.overflow='hidden';"
    />

    <div class="order-stats">
        <div class="order-stat-card">
            <div class="order-stat-icon" style="background:#fef2f2;color:#dc2626">
                <i class="fa fa-calendar-times-o"></i>
            </div>
            <div>
                <h3>{{ number_format($statTotal ?? 0) }}</h3>
                <p>Tổng số ngày nghỉ</p>
            </div>
        </div>
        <div class="order-stat-card">
            <div class="order-stat-icon" style="background:#ecfdf5;color:#047857">
                <i class="fa fa-building-o"></i>
            </div>
            <div>
                <h3>{{ number_format($statGeneral ?? 0) }}</h3>
                <p>Nghỉ toàn trung tâm</p>
            </div>
        </div>
        <div class="order-stat-card">
            <div class="order-stat-icon" style="background:#eff6ff;color:#1d4ed8">
                <i class="fa fa-graduation-cap"></i>
            </div>
            <div>
                <h3>{{ number_format($statClassSpecific ?? 0) }}</h3>
                <p>Nghỉ theo lớp học</p>
            </div>
        </div>
        <div class="order-stat-card">
            <div class="order-stat-icon" style="background:#f5f3ff;color:#7c3aed">
                <i class="fa fa-list-alt"></i>
            </div>
            <div>
                <h3>{{ number_format($classCount ?? 0) }}</h3>
                <p>Lớp học trong hệ thống</p>
            </div>
        </div>
    </div>

    @php
        $holidayClassOptions = [];

        foreach ($classes as $c) {
            $holidayClassOptions[] = [
                'value' => (string) $c->id,
                'label' => $c->ten_lop,
                'title' => $c->ten_lop,
            ];
        }
    @endphp
    <div class="dv-filter">
        <form method="GET" action="/admincp/center/ngay-nghi" class="dv-filter-form" id="filter-form">
            <div class="dv-filter-item search-item">
                <div class="dv-input-group">
                    <i class="fa fa-search"></i>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" class="dv-form-control" placeholder="Tìm theo tên ngày nghỉ...">
                </div>
            </div>

            <div class="dv-filter-item has-picker">
                <x-center.form-select
                    id="holiday-filter-lhp"
                    name="center_lhp_id"
                    :options="$holidayClassOptions"
                    :selected="request('center_lhp_id')"
                    placeholder="-- Tất cả lớp học --"
                />
            </div>

            <div class="dv-filter-item has-picker">
                <x-center.form-date id="holiday-filter-from" name="tu_ngay" :value="request('tu_ngay')" label="Từ ngày" />
            </div>

            <div class="dv-filter-item has-picker">
                <x-center.form-date id="holiday-filter-to" name="den_ngay" :value="request('den_ngay')" label="Đến ngày" />
            </div>

            <div class="dv-filter-btn-group">
                <button type="submit" class="dv-btn-filter"><i class="fa fa-filter"></i> Lọc</button>
                <a href="/admincp/center/ngay-nghi" class="dv-btn-reset" id="holidayResetBtn" style="display: {{ (request('center_lhp_id') || request('tu_ngay') || request('den_ngay') || request('keyword')) ? 'inline-flex' : 'none' }}">
                    <i class="fa fa-refresh"></i> Đặt lại
                </a>
            </div>
        </form>
    </div>

    <div id="holidayResults">
        <div class="order-panel">
            <div class="order-panel-header">
                <div>
                    <div class="order-panel-title">
                        <i class="fa fa-list-ul" style="color:var(--primary-color, #1E3A8A)"></i>
                        Danh sách ngày nghỉ
                    </div>
                    <div class="order-panel-subtitle">Hiển thị {{ number_format($holidays->total()) }} ngày nghỉ trong hệ thống</div>
                </div>

                <div class="order-view-switcher">
                    <div class="order-switch-pill" id="orderSwitchPill"></div>
                    <button type="button" class="order-switch-btn active" id="btnSwitchCard" onclick="switchHolidayView('card')" title="Xem dạng Thẻ">
                        <i class="fa fa-th-large"></i> Thẻ
                    </button>
                    <button type="button" class="order-switch-btn" id="btnSwitchTable" onclick="switchHolidayView('table')" title="Xem dạng Bảng">
                        <i class="fa fa-table"></i> Bảng
                    </button>
                </div>
            </div>

            <div class="order-table-scroll-hint" id="holidayTableScrollHint">
                <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <div class="order-table-wrap">
                @if($holidays->isEmpty())
                    <div class="order-empty">
                        <div class="order-empty-icon"><i class="fa fa-calendar-times-o"></i></div>
                        <div style="font-weight:700;font-size:15px;color:#334155;margin-bottom:4px">Chưa có ngày nghỉ nào phù hợp</div>
                        <div style="font-size:13px;color:#64748b">Thử thay đổi bộ lọc hoặc thêm ngày nghỉ mới.</div>
                    </div>
                @else
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th style="width:50px;text-align:center">STT</th>
                                <th>Tên ngày nghỉ</th>
                                <th style="text-align:center;width:130px">Từ ngày</th>
                                <th style="text-align:center;width:130px">Đến ngày</th>
                                <th>Lớp áp dụng</th>
                                <th>Ghi chú</th>
                                <th style="text-align:center;width:90px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($holidays as $h)
                                <tr>
                                    <td style="text-align:center;font-weight:700;color:#64748b">{{ $h->row_number ?? $loop->iteration }}</td>
                                    <td>
                                        <span style="font-weight:700;color:#0f172a;font-size:14px">{{ $h->ten }}</span>
                                    </td>
                                    <td style="text-align:center;color:#475569;font-weight:600">
                                        <i class="fa fa-calendar" style="color:#94a3b8;margin-right:4px"></i>
                                        {{ $h->start_date_display }}
                                    </td>
                                    <td style="text-align:center;color:#475569;font-weight:600">
                                        <i class="fa fa-calendar" style="color:#94a3b8;margin-right:4px"></i>
                                        {{ $h->end_date_display }}
                                    </td>
                                    <td>
                                        @if($h->ten_lop)
                                            <span class="order-chip order-chip-class">
                                                <i class="fa fa-graduation-cap"></i> {{ $h->ten_lop }}
                                            </span>
                                        @else
                                            <span class="order-chip order-chip-general">
                                                <i class="fa fa-building-o"></i> Tất cả lớp học
                                            </span>
                                        @endif
                                    </td>
                                    <td style="font-size:12px;color:#64748b">
                                        {{ $h->ghi_chu_display }}
                                    </td>
                                    <td style="text-align:center">
                                        <button type="button" class="order-card-action-btn delete" onclick="openHolidayDeleteModal({{ $h->id }})" title="Xóa ngày nghỉ">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="order-mobile-cards" style="display:none">
                @forelse($holidays as $h)
                    <div class="order-card-item">
                        <div class="order-card-body-top">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                                @if($h->ten_lop)
                                    <span class="order-chip order-chip-class"><i class="fa fa-graduation-cap"></i> Theo lớp</span>
                                @else
                                    <span class="order-chip order-chip-general"><i class="fa fa-building-o"></i> Toàn trung tâm</span>
                                @endif
                                <span style="font-size:11px;font-weight:700;color:#94a3b8">#{{ $h->row_number ?? $loop->iteration }}</span>
                            </div>

                            <div class="order-card-title">
                                <i class="fa fa-calendar-times-o" style="color:var(--primary-color, #1E3A8A)"></i>
                                <span>{{ $h->ten }}</span>
                            </div>

                            <div class="order-card-dates">
                                <span class="order-date-badge"><i class="fa fa-calendar"></i> Từ: {{ $h->start_date_display }}</span>
                                <span class="order-date-badge"><i class="fa fa-calendar"></i> Đến: {{ $h->end_date_display }}</span>
                            </div>

                            @if($h->ten_lop)
                                <div style="font-size:12px;color:#334155;font-weight:600;margin-bottom:8px">
                                    <i class="fa fa-graduation-cap" style="color:#64748b"></i> Lớp: {{ $h->ten_lop }}
                                </div>
                            @endif

                            @if($h->ghi_chu)
                                <div style="font-size:12px;color:#64748b">
                                    {{ $h->ghi_chu_card_display }}
                                </div>
                            @endif
                        </div>

                        <div class="order-card-footer">
                            <span style="font-size:11px;color:#94a3b8">ID: #{{ $h->id }}</span>
                            <button type="button" class="order-card-action-btn delete" onclick="openHolidayDeleteModal({{ $h->id }})" title="Xóa ngày nghỉ">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="order-empty" style="grid-column:1 / -1">
                        <div class="order-empty-icon"><i class="fa fa-calendar-times-o"></i></div>
                        <div style="font-weight:700;font-size:15px;color:#334155;margin-bottom:4px">Chưa có ngày nghỉ nào phù hợp</div>
                        <div style="font-size:13px;color:#64748b">Thử thay đổi bộ lọc hoặc thêm ngày nghỉ mới.</div>
                    </div>
                @endforelse
            </div>

            @if(!$holidays->isEmpty())
                <div style="margin-top:20px">
                    @include('center.partials.center_pagination', ['paginator' => $holidays, 'itemLabel' => 'ngày nghỉ'])
                </div>
            @endif
        </div>
    </div>
</div>

<div id="addHl" onclick="if(event.target===this){this.style.display='none';document.body.style.overflow='';}" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;padding:20px">
    <div class="hl-modal-container" style="max-width: 480px !important; width: 90% !important; margin: auto !important;">
        <div class="hl-modal-header">
            <h4 class="hl-modal-title"><i class="fa fa-calendar-plus-o"></i> Thêm ngày nghỉ mới</h4>
            <button onclick="document.getElementById('addHl').style.display='none';document.body.style.overflow='';" class="hl-modal-close">&times;</button>
        </div>
        <div class="hl-modal-body">
            <form action="/admincp/center/ngay-nghi/them" method="POST" id="addHolidayForm" novalidate>
                @csrf
                <div class="hl-form-group">
                    <label>Tên ngày nghỉ *</label>
                    <input type="text" name="ten" class="hl-form-control" required placeholder="VD: Nghỉ Tết Nguyên Đán 2026">
                    <div class="hl-invalid-feedback" id="err_ten">
                        <i class="fa fa-exclamation-circle"></i> Vui lòng nhập tên ngày nghỉ.
                    </div>
                </div>
                
                <div class="hl-form-row">
                    <div class="hl-form-group" style="flex:1">
                        <label>Từ ngày *</label>
                        <x-center.form-date id="holiday-start-date" name="ngay_bat_dau" required label="Từ ngày" />
                        <div class="hl-invalid-feedback" id="err_ngay_bat_dau">
                            <i class="fa fa-exclamation-circle"></i> Vui lòng chọn từ ngày.
                        </div>
                    </div>
                    <div class="hl-form-group" style="flex:1">
                        <label>Đến ngày *</label>
                        <x-center.form-date id="holiday-end-date" name="ngay_ket_thuc" required label="Đến ngày" />
                        <div class="hl-invalid-feedback" id="err_ngay_ket_thuc">
                            <i class="fa fa-exclamation-circle"></i> Vui lòng chọn đến ngày.
                        </div>
                    </div>
                </div>
                
                <div class="hl-form-group">
                    <label>Lớp học áp dụng</label>
                    <x-center.form-select
                        id="holiday-class"
                        name="center_lhp_id"
                        :options="$holidayClassOptions"
                        placeholder="-- Tất cả lớp học (Áp dụng toàn trung tâm) --"
                    />
                </div>
                
                <div class="hl-form-group">
                    <label>Ghi chú</label>
                    <textarea name="ghi_chu" class="hl-form-control" rows="2" placeholder="Nhập ghi chú thêm nếu có..."></textarea>
                </div>
                
                <button type="submit" class="hl-btn-submit-modal"><i class="fa fa-plus"></i> Thêm ngày nghỉ</button>
            </form>
        </div>
    </div>
</div>

<div id="deleteHl" onclick="if(event.target===this)closeHolidayDeleteModal()" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;padding:20px">
    <div class="hl-modal-container hl-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="holidayDeleteTitle">
        <div class="hl-confirm-header">
            <span class="hl-confirm-icon"><i class="fa fa-trash"></i></span>
            <h4 id="holidayDeleteTitle">Xác nhận xóa ngày nghỉ</h4>
        </div>
        <form id="holidayDeleteForm" method="POST" action="">
            @csrf
            <div class="hl-confirm-body">
                Bạn chắc chắn muốn xóa ngày nghỉ này chứ? Hành động này không thể hoàn tác.
            </div>
            <div class="hl-confirm-footer">
                <button type="button" class="hl-confirm-btn hl-confirm-cancel" onclick="closeHolidayDeleteModal()">Hủy</button>
                <button type="submit" class="hl-confirm-btn hl-confirm-delete">Xóa ngày nghỉ</button>
            </div>
        </form>
    </div>
</div>

<script>
const holidayFilterForm = document.getElementById('filter-form');
let holidaySearchTimer;

function updateSwitchPill(activeBtn) {
    const pill = document.getElementById('orderSwitchPill');
    const switcher = document.querySelector('.order-view-switcher');

    if (!pill || !switcher || !activeBtn) return;

    const switcherRect = switcher.getBoundingClientRect();
    const btnRect = activeBtn.getBoundingClientRect();

    const leftOffset = btnRect.left - switcherRect.left - 3;
    const width = btnRect.width;

    pill.style.width = width + 'px';
    pill.style.transform = 'translateX(' + leftOffset + 'px)';
}

function checkHolidayTableScrollHint() {
    const hintEl = document.getElementById('holidayTableScrollHint');
    const tableWrap = document.querySelector('.order-table-wrap');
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

function switchHolidayView(mode) {
    const cardEl = document.querySelector('.order-mobile-cards');
    const tableWrap = document.querySelector('.order-table-wrap');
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
        updateSwitchPill(targetBtn);
    }

    localStorage.setItem('holiday_view_mode', mode);
    checkHolidayTableScrollHint();
}

function updateHolidayResetBtnVisibility() {
    const resetBtn = document.getElementById('holidayResetBtn');
    
    if (!resetBtn || !holidayFilterForm) return;

    const searchParams = new URLSearchParams(window.location.search);
    searchParams.delete('page');
    let hasFilterQueryParams = false;
    searchParams.forEach((value) => {
        if (value.trim() !== '') {
            hasFilterQueryParams = true;
        }
    });

    if (hasFilterQueryParams) {
        resetBtn.style.display = 'inline-flex';
    } else {
        resetBtn.style.display = 'none';
    }
}

function getCurrentHolidayViewMode() {
    const btnCard = document.getElementById('btnSwitchCard');
    const btnTable = document.getElementById('btnSwitchTable');

    if (btnCard && btnCard.classList.contains('active')) {
        return 'card';
    }

    if (btnTable && btnTable.classList.contains('active')) {
        return 'table';
    }

    return localStorage.getItem('holiday_view_mode') || (window.innerWidth <= 768 ? 'card' : 'table');
}

async function loadHolidayResults(params) {
    const activeViewMode = getCurrentHolidayViewMode();

    const query = new URLSearchParams(params);
    const response = await fetch(holidayFilterForm.action + (query.toString() ? '?' + query.toString() : ''), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });

    if (!response.ok) {
        window.location.assign(response.url);
        return;
    }

    const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
    const nextResults = responseDocument.getElementById('holidayResults');

    if (!nextResults) {
        window.location.assign(response.url);
        return;
    }

    document.getElementById('holidayResults').innerHTML = nextResults.innerHTML;
    window.history.replaceState({}, '', response.url);

    switchHolidayView(activeViewMode);
    requestAnimationFrame(function () {
        const activeBtn = document.querySelector('.order-switch-btn.active');
        
        if (activeBtn) {
            updateSwitchPill(activeBtn);
        }
    });
    updateHolidayResetBtnVisibility();
}

if (holidayFilterForm) {
    holidayFilterForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const kw = (holidayFilterForm.querySelector('[name="keyword"]')?.value || '').trim();
        const lhp = (holidayFilterForm.querySelector('[name="center_lhp_id"]')?.value || '').trim();
        const tu = (holidayFilterForm.querySelector('[name="tu_ngay"]')?.value || '').trim();
        const den = (holidayFilterForm.querySelector('[name="den_ngay"]')?.value || '').trim();

        const isAllEmpty = !kw && !lhp && !tu && !den;
        const searchParams = new URLSearchParams(window.location.search);
        searchParams.delete('page');
        let hasFilterQueryParams = false;
        searchParams.forEach((value) => {
            if (value.trim() !== '') {
                hasFilterQueryParams = true;
            }
        });

        if (isAllEmpty) {
            if (hasFilterQueryParams) {
                loadHolidayResults({});
            }

            return;
        }

        loadHolidayResults(new FormData(this));
    });
}

document.addEventListener('click', function (event) {
    const resetLink = event.target.closest('#filter-form .dv-btn-reset');
    const paginationLink = event.target.closest('#holidayResults .center-pagination a');
    const targetLink = resetLink || paginationLink;

    if (!targetLink) {
        return;
    }

    event.preventDefault();

    if (resetLink) {
        holidayFilterForm.querySelectorAll('input[name], select[name]').forEach((input) => {
            if (input.matches('[data-center-form-date-input]')) {
                if (window.CenterFormDate) {
                    window.CenterFormDate.clear(input);
                } else {
                    input.value = '';
                }

                return;
            }

            if (input.tagName === 'SELECT') {
                input.value = '';

                if (window.CenterFormSelect) {
                    window.CenterFormSelect.sync(input);
                }

                return;
            }

            if (input.type === 'checkbox' || input.type === 'radio') {
                input.checked = false;
            } else {
                input.value = '';
            }
        });
        loadHolidayResults({});
        updateHolidayResetBtnVisibility();
        
        return;
    }

    loadHolidayResults(new URL(targetLink.href).searchParams);
});

function openHolidayDeleteModal(id) {
    document.getElementById('holidayDeleteForm').action = '/admincp/center/ngay-nghi/' + id + '/xoa';
    document.getElementById('deleteHl').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeHolidayDeleteModal() {
    document.getElementById('deleteHl').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        const deleteModal = document.getElementById('deleteHl');
        
        if (deleteModal && deleteModal.style.display === 'flex') {
            closeHolidayDeleteModal();
        }

        const addModal = document.getElementById('addHl');
        
        if (addModal && addModal.style.display === 'flex') {
            addModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const savedMode = localStorage.getItem('holiday_view_mode');
    const defaultMode = savedMode || (window.innerWidth <= 768 ? 'card' : 'table');

    switchHolidayView(defaultMode);
    updateHolidayResetBtnVisibility();

    window.addEventListener('resize', function () {
        const activeBtn = document.querySelector('.order-switch-btn.active');
        
        if (activeBtn) {
            updateSwitchPill(activeBtn);
        }

        checkHolidayTableScrollHint();
    });

    const addHolidayForm = document.getElementById('addHolidayForm');
    
    if (addHolidayForm) {
        addHolidayForm.addEventListener('submit', function (event) {
            let isValid = true;
            const requiredFields = [
                { name: 'ten', errId: 'err_ten' },
                { name: 'ngay_bat_dau', errId: 'err_ngay_bat_dau' },
                { name: 'ngay_ket_thuc', errId: 'err_ngay_ket_thuc' }
            ];

            requiredFields.forEach(f => {
                const input = addHolidayForm.querySelector(`[name="${f.name}"]`);
                const errEl = document.getElementById(f.errId);

                if (input) {
                    const dateWrap = input.closest('.center-form-date');
                    const visibleInput = dateWrap ? dateWrap.querySelector('.center-form-date-visible') : null;
                    const target = visibleInput || input;

                    if (!input.value.trim()) {
                        isValid = false;
                        target.classList.add('is-invalid');
                        
                        if (errEl) errEl.style.display = 'flex';
                    } else {
                        target.classList.remove('is-invalid');
                        
                        if (errEl) errEl.style.display = 'none';
                    }
                }
            });

            if (!isValid) {
                event.preventDefault();
            }
        });

        addHolidayForm.querySelectorAll('input, select, textarea').forEach(input => {
            const clearError = function () {
                if (this.value.trim()) {
                    const dateWrap = this.closest('.center-form-date');
                    const visibleInput = dateWrap ? dateWrap.querySelector('.center-form-date-visible') : null;

                    this.classList.remove('is-invalid');

                    if (visibleInput) {
                        visibleInput.classList.remove('is-invalid');
                    }

                    const group = this.closest('.hl-form-group');
                    const errEl = group ? group.querySelector('.hl-invalid-feedback') : null;
                    
                    if (errEl) errEl.style.display = 'none';
                }
            };
            input.addEventListener('input', clearError);
            input.addEventListener('change', clearError);
        });
    }
});
</script>
@endsection

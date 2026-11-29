@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    .bt-wrapper {
        font-family: Inter, sans-serif;
        color: #1e293b;
    }
    
    .bt-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 24px;
    }

    .bt-card {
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
    .bt-card:hover {
        transform: translateY(-3px);
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .bt-card-title {
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        display: -webkit-box;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        cursor: pointer;
        line-height: 1.4;
        overflow: hidden;
        overflow-wrap: anywhere;
        transition: color 0.2s ease;
    }
    .bt-card-title:hover {
        color: var(--primary-color, #1E3A8A);
    }

    .bt-badge {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        line-height: 1;
    }
    .bt-draft { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
    .bt-published { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .bt-closed { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }

    .bt-action-btn {
        width: 30px;
        height: 30px;
        min-width: 30px;
        min-height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
        border: 1px solid transparent !important;
        cursor: pointer;
        font-size: 13px;
        line-height: 1;
        margin: 0;
        padding: 0 !important;
        text-decoration: none;
    }
    .bt-action-btn.view {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #64748b !important;
    }
    .bt-action-btn.view:hover {
        background: #f1f5f9 !important;
        border-color: #94a3b8 !important;
        color: #334155 !important;
        transform: translateY(-1px);
    }
    .bt-action-btn.edit {
        background: #fff7ed !important;
        border-color: #fed7aa !important;
        color: #ea580c !important;
    }
    .bt-action-btn.edit:hover {
        background: #ffedd5 !important;
        border-color: #fb923c !important;
        color: #c2410c !important;
        transform: translateY(-1px);
    }
    .bt-question-picker__load-more-wrap {
        padding-top: 14px;
        text-align: center;
    }
    .bt-question-picker__load-more {
        align-items: center;
        background: #fffaf7 !important;
        border: 1px solid #fed7aa !important;
        border-radius: 999px !important;
        box-shadow: 0 3px 10px rgba(154, 52, 18, .08);
        color: #9a3412 !important;
        display: inline-flex;
        font-size: 12px !important;
        font-weight: 700 !important;
        gap: 8px;
        justify-content: center;
        min-height: 44px;
        min-width: 218px;
        padding: 0 18px !important;
        transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }
    .bt-question-picker__load-more:hover:not(:disabled) {
        background: #fff7ed !important;
        border-color: #fb923c !important;
        box-shadow: 0 5px 14px rgba(154, 52, 18, .12);
        transform: translateY(-1px);
    }
    .bt-question-picker__load-more:disabled {
        box-shadow: none;
        cursor: wait;
        opacity: .7;
    }
    .bt-question-picker__load-more i {
        font-size: 11px;
        width: 12px;
    }
    .bt-action-btn.download {
        background: #ecfdf5 !important;
        border-color: #a7f3d0 !important;
        color: #10b981 !important;
    }
    .bt-action-btn.download:hover {
        background: #d1fae5 !important;
        border-color: #34d399 !important;
        color: #047857 !important;
        transform: translateY(-1px);
    }
    .bt-action-btn.delete {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #ef4444 !important;
    }
    .bt-action-btn.delete:hover {
        background: #fee2e2 !important;
        border-color: #fca5a5 !important;
        color: #b91c1c !important;
        transform: translateY(-1px);
    }
    .bt-card-actions {
        align-items: center;
        display: flex;
        flex-shrink: 0;
        gap: 5px;
    }
    .bt-card-actions form {
        display: inline-flex;
        margin: 0;
        padding: 0;
    }

    .bt-toolbar {
        margin-bottom: 20px;
        background: #ffffff;
        padding: 0;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(49, 16, 66, .04), 0 1px 3px rgba(0,0,0, .02);
        border: 1px solid rgba(226, 232, 240, .9);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .bt-toolbar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 24px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s ease;
    }
    .bt-toolbar-header:hover {
        background-color: #fafbfc;
    }
    .bt-toolbar-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -.2px;
    }
    .bt-toolbar-title i {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        background: var(--primary-color, #1E3A8A);
        color: #fff;
        box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), .25);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .bt-toolbar-content {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    }
    .bt-toolbar-content.show {
        opacity: 1;
    }
    .bt-toolbar-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
    }
    .bt-filter-group {
        padding: 18px 24px;
    }
    .bt-filter-group + .bt-filter-group {
        border-left: 1px solid #f1f5f9;
    }
    .bt-filter-group-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: .8px;
        margin-bottom: 12px;
    }
    .bt-filter-group-label i {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
        color: var(--primary-color, #1E3A8A);
    }
    .bt-filter-group-fields {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .bt-toolbar select,
    .bt-toolbar input[type="text"],
    .bt-toolbar input[type="date"] {
        width: 100%;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        background: #fff;
        transition: all .2s;
        height: auto;
    }
    .bt-toolbar select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 16px;
        padding-right: 34px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }
    .bt-toolbar select:focus,
    .bt-toolbar input[type="text"]:focus,
    .bt-toolbar input[type="date"]:focus {
        border-color: var(--primary-color, #1E3A8A);
        outline: none;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .08);
        background-color: rgba(var(--primary-rgb, 30, 58, 138), 0.02);
    }
    .bt-toolbar select.has-value {
        border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.2);
        background-color: rgba(var(--primary-rgb, 30, 58, 138), 0.05);
        color: var(--primary-dark, #172554);
    }
    .bt-toolbar-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 24px;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-top: 1px solid #e2e8f0;
    }
    .bt-toolbar-search {
        display: flex;
        gap: 8px;
        align-items: center;
        flex: 1;
        max-width: 480px;
    }
    .bt-toolbar-search input {
        flex: 1;
        min-width: 0;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        background: #fff;
        transition: all .2s;
    }
    .bt-toolbar-search input:focus {
        border-color: var(--primary-color, #1E3A8A);
        outline: none;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .08);
    }
    .bt-toolbar-actions-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .bt-active-filters {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .bt-active-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.05);
        color: var(--primary-dark, #172554);
        border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    }
    .bt-active-pill i {
        font-size: 9px;
        opacity: .6;
    }
    .bt-toolbar-clear {
        padding: 8px 16px;
        font-size: 12px;
        border-radius: 10px;
        border: 1.5px solid #fca5a5;
        background: #fff;
        color: #dc2626;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s;
        text-decoration: none;
    }
    .bt-toolbar-clear:hover {
        background: #fef2f2;
        border-color: #f87171;
        color: #b91c1c;
        text-decoration: none;
        transform: translateY(-1px);
    }
    .bt-btn-primary {
        background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%) !important;
        color: #fff !important;
        border: none !important;
        box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.25) !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .bt-btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%) !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(var(--primary-rgb, 30, 58, 138), 0.3) !important;
        color: #fff !important;
    }


    .bt-metric-card {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        padding: 8px;
        text-align: center;
        transition: all 0.2s ease;
    }
    .bt-metric-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    }
    .bt-metric-card--score {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }
    .bt-metric-card--target {
        background: #f5f3ff;
        border-color: #ddd6fe;
        color: #6d28d9;
    }
    .bt-metric-card--attempts-positive {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857;
    }
    .bt-metric-card--attempts-zero {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }
    .bt-metric-card--questions {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #c2410c;
    }
    .bt-metric-card--neutral {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #64748b;
    }
    .bt-metric-label {
        font-size: 9px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }
    .bt-metric-value { font-size: 14px; font-weight: 700; color: #0f172a; }
    .bt-metric-sub { font-size: 10px; color: #64748b; font-weight: 500; margin-top: 2px; }
    .bt-metric-card .bt-metric-label,
    .bt-metric-card .bt-metric-value,
    .bt-metric-card .bt-metric-sub { color: inherit; }

    .bt-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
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

    .bt-pagination {
        margin-top: 24px;
        padding: 14px 18px;
        background: linear-gradient(145deg, rgba(255, 255, 255, .96), rgba(248, 250, 252, .92));
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .bt-pagination-meta {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }
    .bt-pagination .pagination {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .bt-pagination .page-item {
        list-style: none;
    }
    .bt-pagination .page-link {
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 12px !important;
        border: 1px solid #e2e8f0;
        background: #fff !important;
        color: #475569 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        transition: all .2s cubic-bezier(.4, 0, .2, 1);
    }
    .bt-pagination .page-link:hover {
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.05) !important;
        border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.2) !important;
        color: var(--primary-color, #1E3A8A) !important;
        text-decoration: none;
        transform: translateY(-1px);
    }
    .bt-pagination .page-item.active .page-link {
        background: var(--primary-color, #1E3A8A) !important;
        border-color: transparent !important;
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(var(--primary-rgb, 30, 58, 138), .28) !important;
    }
    .bt-pagination .page-item.disabled .page-link {
        background: #f8fafc;
        color: #94a3b8;
        border-color: #e2e8f0;
        box-shadow: none;
        cursor: not-allowed;
    }
    .bt-pagination .page-item:first-child .page-link,
    .bt-pagination .page-item:last-child .page-link {
        padding: 0 14px;
        min-width: auto;
    }

    .bt-delete-overlay {
        align-items: center;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        inset: 0;
        justify-content: center;
        padding: 20px;
        position: fixed;
        z-index: 10010;
    }
    .bt-delete-modal {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        max-width: 420px;
        padding: 28px;
        width: 100%;
    }
    .bt-delete-icon {
        align-items: center;
        background: #fef2f2;
        border-radius: 14px;
        color: #dc2626;
        display: flex;
        font-size: 20px;
        height: 48px;
        justify-content: center;
        margin-bottom: 16px;
        width: 48px;
    }
    .bt-delete-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 24px;
    }
    .bt-delete-actions .btn {
        border-radius: 10px;
        font-weight: 700;
        padding: 9px 16px;
    }

    .bt-detail-modal {
        position: fixed;
        z-index: 100040;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .54);
    }
    .bt-detail-modal.is-visible { display: flex; }
    .bt-detail-dialog {
        width: min(100%, 760px);
        max-height: calc(100vh - 40px);
        overflow: hidden;
        border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), .1);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 24px 60px rgba(15,23,42,.24);
    }
    .bt-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 24px;
        color: #1e293b;
        background: #fff;
        border-bottom: 1px solid #e9eef5;
    }
    .bt-detail-title {
        align-items: center;
        color: #1e293b;
        display: inline-flex;
        font-size: 18px;
        font-weight: 800;
        gap: 8px;
        margin: 0;
    }
    .bt-detail-title i {
        align-items: center;
        background: rgba(var(--primary-rgb, 30, 58, 138), .1);
        border-radius: 8px;
        color: var(--primary-color, #1E3A8A);
        display: inline-flex;
        font-size: 14px;
        height: 30px;
        justify-content: center;
        width: 30px;
    }
    .bt-detail-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 50%;
        background: #f8fafc;
        color: #64748b;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }
    .bt-detail-close:hover { background: rgba(var(--primary-rgb, 30, 58, 138), .08); color: var(--primary-color, #1E3A8A); }
    .bt-detail-body {
        max-height: calc(100vh - 105px);
        overflow-y: auto;
        padding: 22px 24px 24px;
        background: #fff;
    }
    .bt-detail-name {
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 18px;
    }
    .bt-detail-name strong {
        background: #fff;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        color: #1e293b;
        display: block;
        font-size: 14px;
        line-height: 1.5;
        margin-top: 7px;
        min-height: 42px;
        padding: 10px 13px;
    }
    .bt-detail-summary {
        display: grid;
        gap: 14px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        margin-bottom: 18px;
    }
    .bt-detail-field {
        min-width: 0;
    }
    .bt-detail-field__label {
        color: #475569;
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }
    .bt-detail-field__value {
        align-items: center;
        background: #fff;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        color: #1e293b;
        display: flex;
        font-size: 13px;
        font-weight: 600;
        min-height: 42px;
        overflow-wrap: anywhere;
        padding: 10px 13px;
    }
    .bt-detail-field--accent .bt-detail-field__value {
        background: rgba(var(--primary-rgb, 30, 58, 138), .03);
        border-color: rgba(var(--primary-rgb, 30, 58, 138), .18);
        color: var(--primary-color, #1E3A8A);
    }

    @media (max-width: 1024px) {
        .bt-wrapper {
            float: none !important;
            max-width: none;
            width: 100% !important;
        }
        .bt-toolbar-body { grid-template-columns: 1fr; }
        .bt-filter-group + .bt-filter-group { border-left: 0; border-top: 1px solid #f1f5f9; }
        .bt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .bt-toolbar-footer { align-items: stretch; flex-direction: column; }
        .bt-toolbar-search,
        .bt-toolbar-actions-right { width: 100%; max-width: none; }
    }
    @media (max-width: 640px) {
        .bt-toolbar-header,
        .bt-filter-group,
        .bt-toolbar-footer { padding-left: 16px; padding-right: 16px; }
        .bt-filter-group-fields,
        .bt-toolbar-search { grid-template-columns: 1fr; flex-direction: column; }
        .bt-toolbar-search .bt-btn-primary,
        .bt-toolbar-clear { width: 100%; }
        .bt-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
        .bt-card { padding: 16px; }
        .bt-card-footer { align-items: flex-start; flex-direction: column; gap: 12px; }
        .bt-delete-actions { flex-direction: column-reverse; }
        .bt-delete-actions .btn { width: 100%; }
    }

    @media (max-width: 640px) {
        .bt-detail-modal { padding: 12px; }
        .bt-detail-dialog { max-height: calc(100vh - 24px); border-radius: 16px; }
        .bt-detail-header { padding: 18px; }
        .bt-detail-body { max-height: calc(100vh - 93px); padding: 18px; }
        .bt-detail-summary { grid-template-columns: minmax(0, 1fr); gap: 12px; }
    }

    .bt-stat-grid {
        display: grid;
        gap: 14px;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        margin: 20px 0;
    }
    .bt-stat-card {
        align-items: center;
        background: #fff;
        border: 1px solid #dde5f0;
        border-radius: 16px;
        display: flex;
        gap: 14px;
        min-height: 88px;
        padding: 16px 20px;
    }
    .bt-stat-card__icon {
        align-items: center;
        background: #fff0f1;
        border-radius: 13px;
        color: var(--primary-color, #1E3A8A);
        display: inline-flex;
        font-size: 18px;
        height: 44px;
        justify-content: center;
        width: 44px;
    }
    .bt-stat-card:nth-child(2) .bt-stat-card__icon { background: #ecfdf5; color: #10b981; }
    .bt-stat-card:nth-child(3) .bt-stat-card__icon { background: #eff6ff; color: #3b82f6; }
    .bt-stat-card:nth-child(4) .bt-stat-card__icon { background: #fff7ed; color: #f97316; }
    .bt-stat-card__value { color: #0f172a; font-size: 24px; font-weight: 800; line-height: 1; }
    .bt-stat-card__label { color: #64748b; font-size: 11px; font-weight: 800; margin-top: 6px; text-transform: uppercase; }
    .bt-toolbar {
        border-radius: 16px;
        margin-bottom: 20px;
        overflow: visible;
    }
    .bt-toolbar-header { border-bottom: 0; border-radius: 16px; cursor: pointer; padding: 14px 20px; }
    .bt-toolbar-header {
        background: transparent;
        border-left: 0;
        border-right: 0;
        border-top: 0;
        text-align: left;
        width: 100%;
    }
    .bt-toolbar.is-filter-open .bt-toolbar-header {
        border-radius: 16px 16px 0 0;
    }
    .bt-filter-toggle {
        color: #94a3b8;
        font-size: 13px;
        margin-left: auto;
        transition: transform .2s ease;
    }
    .bt-toolbar-content { transition: max-height .3s ease, opacity .2s ease; }
    .bt-toolbar-content.show {
        background: #fff;
        border-radius: 0 0 16px 16px;
        overflow: visible;
    }
    .bt-results-loading { opacity: .55; pointer-events: none; }
    .bt-date-range-error { color: #e11d48; font-size: 12px; font-weight: 600; left: 0; line-height: 16px; margin: 0; position: absolute; right: 0; top: calc(100% + 2px); }
    .center-form-date.is-invalid .center-form-date-visible { border-color: #e11d48; box-shadow: 0 0 0 3px rgba(225, 29, 72, .1); }
    .bt-filter-grid {
        border-top: 1px solid #edf1f6;
        display: grid;
        gap: 14px;
        grid-template-columns: repeat(6, minmax(0, 1fr)) minmax(184px, auto);
        padding: 18px 20px;
    }
    .bt-filter-field { min-width: 0; }
    .bt-filter-field label {
        color: #64748b;
        display: block;
        font-family: Inter, sans-serif;
        font-size: 12px;
        font-weight: 700;
        margin: 0 0 7px;
    }
    .bt-filter-field .center-form-select,
    .bt-filter-field .center-form-date {
        display: block;
        height: 42px;
        width: 100%;
    }
    .bt-filter-field .center-form-date input[type="date"] {
        height: 42px;
        line-height: 42px;
        padding: 0 42px 0 14px;
    }
    .bt-filter-field input[type="text"] {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        box-sizing: border-box;
        color: #334155;
        font-family: Inter, sans-serif;
        font-size: 13px;
        font-weight: 600;
        height: 42px;
        padding: 0 14px;
        width: 100%;
    }
    .bt-filter-actions {
        align-items: center;
        align-self: end;
        display: flex;
        gap: 8px;
        grid-column: auto;
        height: 40px;
        justify-content: flex-end;
    }
    .bt-filter-actions .btn,
    .bt-filter-actions .bt-toolbar-clear {
        align-items: center;
        border-radius: 12px;
        box-sizing: border-box;
        display: inline-flex;
        font-family: Inter, sans-serif;
        font-size: 13px !important;
        font-weight: 700 !important;
        gap: 7px;
        height: 40px;
        justify-content: center;
        margin: 0;
        padding: 0 16px;
        white-space: nowrap;
    }
    .bt-filter-actions .bt-btn-primary {
        background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%) !important;
        border: 0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15) !important;
    }
    .bt-filter-actions .bt-btn-primary:hover {
        background: linear-gradient(135deg, #991b1b 0%, #7f1d1d 100%) !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .2) !important;
        transform: translateY(-2px);
    }
    .bt-filter-actions .bt-toolbar-clear {
        background: #fff !important;
        border: 1.5px solid rgba(153, 27, 27, .3) !important;
        border-radius: 12px !important;
        color: #991b1b !important;
    }
    .bt-filter-actions .bt-toolbar-clear:hover {
        background: rgba(var(--primary-rgb, 30, 58, 138), .05);
        border-color: #991b1b;
        color: #7f1d1d;
        transform: translateY(-1px);
    }
    .bt-pagination { display: none; }
    .center-pagination-wrapper { margin-top: 22px; }

    @media (max-width: 1500px) and (min-width: 1201px) {
        .bt-filter-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .bt-filter-actions { grid-column: span 3; }
    }
    @media (max-width: 1200px) {
        .bt-filter-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .bt-filter-actions { grid-column: span 3; }
    }
    @media (max-width: 768px) {
        .bt-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .bt-stat-card { min-height: 78px; padding: 14px; }
        .bt-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 16px; }
        .bt-filter-actions { grid-column: span 2; }
    }
    @media (max-width: 480px) {
        .bt-stat-grid { gap: 10px; }
        .bt-stat-card { gap: 10px; padding: 12px; }
        .bt-stat-card__icon { flex: 0 0 38px; height: 38px; width: 38px; }
        .bt-stat-card__value { font-size: 20px; }
        .bt-filter-grid { grid-template-columns: 1fr; }
        .bt-filter-actions { grid-column: auto; justify-content: stretch; }
        .bt-filter-actions .btn,
        .bt-filter-actions .bt-toolbar-clear { flex: 1; }
    }
</style>
<div class="col-md-12 center-management-responsive bt-wrapper">
    <x-center.page-header
        title="Bài tập về nhà"
        description="Quản lý bài tập, nội dung đánh giá và kết quả nộp bài của học viên."
        icon="fa-book"
        action-url="/admincp/center/bai-tap/them"
        action-label="Thêm bài tập mới"
        action-icon="fa-plus"
    />

    <x-center.stat-cards :items="[
        ['count' => $stats['total'], 'label' => 'Tổng bài tập', 'icon' => 'fa-book', 'type' => 'primary'],
        ['count' => $stats['objective'], 'label' => 'Trắc nghiệm', 'icon' => 'fa-check-square-o', 'type' => 'success'],
        ['count' => $stats['essay'], 'label' => 'Tự luận', 'icon' => 'fa-file-text-o', 'type' => 'info'],
        ['count' => $stats['mixed'], 'label' => 'Hỗn hợp', 'icon' => 'fa-cubes', 'type' => 'warning'],
    ]" />

    @php
        $dateFieldOptions = [
            ['value' => 'created_at', 'label' => 'Ngày tạo bài tập', 'title' => 'Ngày tạo bài tập', 'attributes' => []],
            ['value' => 'han_nop', 'label' => 'Hạn nộp bài', 'title' => 'Hạn nộp bài', 'attributes' => []],
        ];
        $programOptions = $programs->map(fn ($program) => [
            'value' => (string) $program->id,
            'label' => $program->ten,
            'title' => $program->ten,
            'attributes' => [],
        ])->all();
        $typeOptions = [
            ['value' => 'objective', 'label' => 'Chỉ trắc nghiệm', 'title' => 'Chỉ trắc nghiệm', 'attributes' => []],
            ['value' => 'essay', 'label' => 'Chỉ tự luận', 'title' => 'Chỉ tự luận', 'attributes' => []],
            ['value' => 'mixed', 'label' => 'Hỗn hợp (TN + TL)', 'title' => 'Hỗn hợp (TN + TL)', 'attributes' => []],
        ];

    @endphp

    <x-center.filter-bar
        id="btFilterForm"
        :action="url('/admincp/center/bai-tap')"
        title="Bộ lọc nâng cao"
        :default-collapsed="!request()->anyFilled(['from_date', 'to_date', 'program_id', 'type', 'search'])"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tên bài tập, mô tả..."
        :reset-url="url('/admincp/center/bai-tap')"
    >
        <x-slot:fields>
            <x-center.form-select id="date_field" name="date_field" label="Trường ngày" placeholder="Ngày tạo bài tập" :options="$dateFieldOptions" :selected="(string) ($filters['date_field'] ?? 'created_at')" />
            <div>
                <label class="center-filter-label" for="from_date_visible">Từ ngày</label>
                <x-center.form-date id="from_date" name="from_date" label="Từ ngày" :value="$filters['from_date'] ?? ''" />
            </div>
            <div>
                <label class="center-filter-label" for="to_date_visible">Đến ngày</label>
                <x-center.form-date id="to_date" name="to_date" label="Đến ngày" :value="$filters['to_date'] ?? ''" />
                <p id="btDateRangeError" class="bt-date-range-error" role="alert" hidden>Ngày bắt đầu không thể lớn hơn ngày kết thúc.</p>
            </div>
            <x-center.form-select id="program_id" name="program_id" label="Chương trình" placeholder="Tất cả chương trình" :options="$programOptions" :selected="(string) ($filters['program_id'] ?? '')" />
            <x-center.form-select id="type" name="type" label="Loại bài tập" placeholder="Tất cả loại bài tập" :options="$typeOptions" :selected="(string) ($filters['type'] ?? '')" />
        </x-slot:fields>
    </x-center.filter-bar>

    @if(session('flash_error') || session('error'))
    <div
        style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
        ✕ {{ session('flash_error') ?: session('error') }}</div>
    @elseif(session('flash_message'))
        @php
            $isErrMsg = str_starts_with(mb_strtolower(trim((string)session('flash_message'))), 'lỗi');
        @endphp
        @if($isErrMsg)
        <div
            style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
            ✕ {{ session('flash_message') }}</div>
        @else
        <div
            style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
            ✓ {{ session('flash_message') }}</div>
        @endif
    @endif
    <div id="btResults">
    @if($homeworks->isEmpty())
    <div
        style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px;text-align:center;color:#94a3b8">
        <i class="fa fa-pencil-square-o" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>

        @if(!empty($filters['has_filter']))
        Không tìm thấy bài tập phù hợp với bộ lọc hiện tại
        @else
        Chưa có bài tập · <a href="/admincp/center/bai-tap/them" style="color:var(--primary-color, #1E3A8A)">Tạo bài tập đầu tiên</a>
        @endif

    </div>
    @else
    <div class="bt-grid">@foreach($homeworks as $h)
        @php
        $fPath = $h->file_path ?? '';
        $dlUrl = $fPath ? (str_starts_with($fPath, '/storage/') || str_starts_with($fPath, 'http') ? $fPath :
        '/storage/' . ltrim($fPath, '/')) : '';
        $cardTotalScore = (float) ($h->total_score ?? 0);
        $cardPassPercent = (int) ($h->ti_le_dat ?? 50);
        $cardPassScore = $cardTotalScore > 0 ? round($cardTotalScore * $cardPassPercent / 100, 2) : null;
        $cardAttemptCount = (int) ($h->so_luot_lam ?? 0);
        @endphp
        <div class="bt-card">
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <span class="bt-badge bt-{{ $h->trang_thai }}">
                        <i class="fa {{ $h->card_status_icon }}" aria-hidden="true"></i>
                        {{ $h->card_status_label }}
                    </span>
                    @if($h->so_bai_nop > 0)
                        <span style="font-size:10px;color:#334155;font-weight:800;background:#f1f5f9;padding:2px 8px;border-radius:6px">
                            {{ $h->so_bai_nop }} NỘP
                        </span>
                    @endif
                </div>

                <div class="bt-card-title" title="{{ $h->ten }}" style="font-size:16px;font-weight:800;color:#0f172a;margin-bottom:6px;cursor:pointer;line-height:1.4;transition:color 0.2s"
                    data-id="{{ $h->id }}" onclick="showBtDetail(this)">
                    {{ $h->ten }}
                </div>

                <div style="display:flex;gap:6px;margin-bottom:16px;flex-wrap:wrap">
                    @if($h->loai_bai_tap === 'quiz')
                        @php
                            $auto = (int)($h->auto_question_count ?? 0);
                            $essay = (int)($h->essay_question_count ?? 0);
                            $typeLabel = ($auto > 0 && $essay > 0) ? 'Hỗn hợp' : ($auto > 0 ? 'Trắc nghiệm' : 'Tự luận');
                        @endphp
                        <span class="bt-type-tag" style="background:#f1f5f9;color:#334155"><i class="fa fa-check-square-o"></i> {{ $typeLabel }}</span>
                    @else
                        <span class="bt-type-tag"><i class="fa fa-file-text-o"></i> File đính kèm</span>
                    @endif

                    @if($h->ten_chuong_trinh)
                        <span class="bt-type-tag" style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $h->ten_chuong_trinh }}">
                            <i class="fa fa-book"></i> {{ \Illuminate\Support\Str::limit($h->ten_chuong_trinh, 25) }}
                        </span>
                    @endif
                </div>

                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:16px">
                    <div class="bt-metric-card bt-metric-card--score">
                        <div class="bt-metric-label">Tổng điểm</div>
                        <div class="bt-metric-value">{{ $cardTotalScore > 0 ? number_format($cardTotalScore, $cardTotalScore == (int) $cardTotalScore ? 0 : 2) : '---' }}</div>
                    </div>
                    <div class="bt-metric-card bt-metric-card--target">
                        <div class="bt-metric-label">Mục tiêu</div>
                        <div class="bt-metric-value">{{ $cardPassPercent }}%</div>
                        @if($cardPassScore !== null)
                            <div class="bt-metric-sub">≥ {{ rtrim(rtrim(number_format($cardPassScore, 2, '.', ''), '0'), '.') }}đ</div>
                        @endif
                    </div>
                    <div class="bt-metric-card {{ $cardAttemptCount > 0 ? 'bt-metric-card--attempts-positive' : 'bt-metric-card--attempts-zero' }}">
                        <div class="bt-metric-label">Lượt đã làm</div>
                        <div class="bt-metric-value">{{ $cardAttemptCount }}</div>
                    </div>
                    <div class="bt-metric-card {{ $h->loai_bai_tap === 'quiz' ? 'bt-metric-card--questions' : 'bt-metric-card--neutral' }}">
                        <div class="bt-metric-label">Câu hỏi</div>
                        <div class="bt-metric-value">{{ $h->loai_bai_tap === 'quiz' ? (($h->auto_question_count ?? 0) + ($h->essay_question_count ?? 0)) : '---' }}</div>
                        @if($h->loai_bai_tap === 'quiz' && (int)($h->auto_question_count ?? 0) > 0 && (int)($h->essay_question_count ?? 0) > 0)
                            <div class="bt-metric-sub">{{ $h->auto_question_count }} TN + {{ $h->essay_question_count }} TL</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bt-card-footer">
                <div style="font-size:11px;color:#94a3b8">
                    @if($h->file_name)<i class="fa fa-paperclip" title="Có file đính kèm"></i>@endif
                    <span style="margin-left:4px">ID: #{{ $h->id }}</span>
                </div>
                <div class="bt-card-actions">
                    <a href="/admincp/center/bai-tap/{{ $h->id }}/sua" class="bt-action-btn edit" title="Sửa" target="_blank">
                        <i class="fa fa-pencil"></i>
                    </a>
                    <button class="bt-action-btn view" data-id="{{ $h->id }}" onclick="showBtDetail(this)" title="Xem">
                        <i class="fa fa-eye"></i>
                    </button>
                    @if(!empty($dlUrl))
                        <button type="button" class="bt-action-btn download" onclick="downloadFile('{{ $dlUrl }}')" title="Tải">
                            <i class="fa fa-download"></i>
                        </button>
                    @endif
                    <form action="/admincp/center/bai-tap/{{ $h->id }}/xoa" method="POST">
                        @csrf
                        <button type="button" class="bt-action-btn delete" onclick="openHomeworkDeleteModal(this.form)" title="Xóa">
                            <i class="fa fa-trash-o"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @if($homeworks->hasPages())
        <x-center.pagination :paginator="$homeworks" :query="request()->query()" item-label="bài tập" />
    @endif
    @endif
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'btDeleteModal',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa bài tập',
    'message' => 'Bài tập và dữ liệu liên quan sẽ không thể khôi phục sau khi xóa.',
    'cancelId' => 'btDeleteCancel',
    'confirmId' => 'btDeleteConfirm',
    'confirmText' => 'Xóa bài tập',
])

<div id="btDetailModal" class="bt-detail-modal" role="dialog" aria-modal="true" aria-labelledby="btDetailTitle" onclick="if(event.target===this)closeBtDetailModal()">
    <div class="bt-detail-dialog">
        <div class="bt-detail-header">
            <h2 id="btDetailTitle" class="bt-detail-title"><i class="fa fa-eye" aria-hidden="true"></i>Chi tiết bài tập</h2>
            <button type="button" class="bt-detail-close" onclick="closeBtDetailModal()" aria-label="Đóng">&times;</button>
        </div>
        <div class="bt-detail-body" id="btDetailBody"></div>
    </div>
</div>

<div id="addBt"
    style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:10000;align-items:center;justify-content:center">
    <div
        style="background:#fff;border-radius:16px;padding:28px;max-width:1000px;width:95%;max-height:85vh;overflow-y:auto">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h4 style="margin:0;font-weight:700">Thêm bài tập</h4><button
                onclick="document.getElementById('addBt').style.display='none'"
                style="background:none;border:none;font-size:20px;cursor:pointer">&times;</button>
        </div>
        <form action="/admincp/center/bai-tap/them" method="POST" enctype="multipart/form-data" id="formAddBt">@csrf
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;margin-bottom:18px">
                <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:10px">Hình thức giao bài</div>
                <label style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;cursor:pointer">
                    <input type="radio" name="loai_bai_tap" value="file" checked onchange="syncHomeworkModeUI()">
                    <span>
                        <strong>Giao bằng File đính kèm</strong><br>
                        <span style="font-size:12px;color:#64748b">Học viên nộp nội dung/file bài làm, giáo viên chấm thủ công.</span>
                    </span>
                </label>
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer">
                    <input type="radio" name="loai_bai_tap" value="quiz" onchange="syncHomeworkModeUI()">
                    <span>
                        <strong>Giao dạng Trắc nghiệm trên hệ thống</strong><br>
                        <span style="font-size:12px;color:#64748b">Cho phép mọi loại câu hỏi, hệ thống sẽ tự tách phần auto chấm và phần chấm tay.</span>
                    </span>
                </label>
            </div>
            <div class="form-group"><label style="font-size:13px;font-weight:500">Tên bài tập <span
                        style="color:#ef4444">*</span></label><input type="text" name="ten" class="form-control"
                    required style="border-radius:10px"></div>
            <div class="form-group"><label style="font-size:13px;font-weight:500">Mô tả / Hướng dẫn
                    chung</label><textarea name="mo_ta" class="form-control" rows="2"
                    style="border-radius:10px"></textarea></div>

            <div
                style="display:flex;gap:10px;margin-bottom:20px;background:#f8fafc;padding:12px;border-radius:12px;border:1px solid #e2e8f0">
                <button type="button" class="btn btn-sm btn-default" onclick="toggleSection('modeText')"
                    style="flex:1;border-radius:8px;font-weight:600"><i class="fa fa-file-text-o"></i> + Nội dung/Ghi
                    chú
                </button>
                <button type="button" class="btn btn-sm btn-default" onclick="toggleSection('modeFile')"
                    style="flex:1;border-radius:8px;font-weight:600"><i class="fa fa-paperclip"></i> + File đính
                    kèm
                </button>
                <button type="button" class="btn btn-sm btn-default" id="toggleQuizSectionBtn" onclick="toggleSection('modeQuiz')"
                    style="flex:1;border-radius:8px;font-weight:600;color:#fb923c"><i class="fa fa-list-ul"></i> + Câu
                    hỏi Trắc nghiệm
                </button>
            </div>

            <div id="modeText"
                style="display:none;background:#f1f5f9;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #cbd5e1">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Câu hỏi / Ghi chú chi
                        tiết</label>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addBtItem()"
                        style="border-radius:8px"><i class="fa fa-plus"></i> Thêm nội dung</button>
                </div>
                <div id="btItemsContainer"></div>
            </div>

            <div id="modeFile"
                style="display:none;background:#f1f5f9;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #cbd5e1">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Tài liệu / File đính
                        kèm</label>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addBtFile()"
                        style="border-radius:8px"><i class="fa fa-plus"></i> Thêm File</button>
                </div>
                <div id="btFilesContainer"></div>
            </div>

            <div id="modeQuiz"
                style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #fb923c">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <label style="font-size:13px;font-weight:600;margin:0;color:#9a3412">Danh sách Câu hỏi Trắc
                        nghiệm</label>
                    <div style="display:flex;gap:8px">
                        <button type="button" class="btn btn-sm"
                            style="background:#fff;color:#fb923c;border:1px solid #fb923c;border-radius:8px"
                            onclick="openQuickAddQuestion()"><i class="fa fa-plus"></i> Tạo trực tiếp</button>
                        <button type="button" class="btn btn-sm" style="background:#fb923c;color:#fff;border-radius:8px"
                            onclick="toggleQuestionPicker()"><i class="fa fa-search"></i> Chọn từ ngân hàng</button>
                    </div>
                </div>
                <div id="btQuestionsContainer"></div>

                <div id="questionPicker"
                    style="display:none;margin-top:12px;background:#fff;padding:15px;border-radius:10px;border:1px solid #fb923c;box-shadow:0 4px 12px rgba(251,146,60,0.1)">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;margin-bottom:12px">
                        <div>
                            <label for="search_mon_hoc" style="display:block;margin-bottom:6px;font-size:12px;font-weight:700;color:#9a3412">Môn học</label>
                            <select class="form-control" id="search_mon_hoc"
                                style="min-height:44px;border-radius:8px;border:1px solid #fdba74"
                                onchange="searchQuestions(document.getElementById('qSearchInput').value)">
                                <option value="">Tất cả môn học</option>
                                @foreach($subjects as $s)
                                <option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-center.searchable-select
                            id="qSearchCategory"
                            name="q_search_category"
                            label="Danh mục câu hỏi đơn"
                            :options="[]"
                            selected=""
                            placeholder="Tất cả danh mục"
                            search-placeholder="Tìm danh mục..."
                        />
                        <div>
                            <label for="qSearchTag" style="display:block;margin-bottom:6px;font-size:12px;font-weight:700;color:#9a3412">Thẻ tag câu hỏi đơn</label>
                            <input type="text" id="qSearchTag" class="form-control" placeholder="VD: toeic, reading"
                                oninput="searchQuestions(document.getElementById('qSearchInput').value)"
                                style="min-height:44px;border-radius:8px;border:1px solid #fdba74">
                        </div>
                        <div>
                            <label for="qSearchInput" style="display:block;margin-bottom:6px;font-size:12px;font-weight:700;color:#9a3412">Tìm kiếm</label>
                            <input type="text" id="qSearchInput" class="form-control" placeholder="Nhập nội dung câu hỏi..."
                                oninput="searchQuestions(this.value)"
                                style="min-height:44px;border-radius:8px;border:1px solid #fdba74">
                        </div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
                        <div id="qSearchSummary" style="font-size:12px;color:#9a3412;font-weight:600">
                            Chọn kiểu câu hỏi để lọc danh sách.
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <button type="button" id="qFilter_all" class="btn btn-xs" onclick="setQuestionPickerFilter('all')"
                                style="border-radius:999px;padding:6px 12px;border:1px solid #fb923c;background:#fff7ed;color:#c2410c;font-weight:700">Tất cả</button>
                            <button type="button" id="qFilter_group" class="btn btn-xs" onclick="setQuestionPickerFilter('group')"
                                style="border-radius:999px;padding:6px 12px;border:1px solid #e9d5ff;background:#fff;color:#7c3aed;font-weight:700">Câu hỏi nhóm</button>
                            <button type="button" id="qFilter_single" class="btn btn-xs" onclick="setQuestionPickerFilter('single')"
                                style="border-radius:999px;padding:6px 12px;border:1px solid #bae6fd;background:#fff;color:#0f766e;font-weight:700">Câu hỏi đơn</button>
                        </div>
                    </div>
                    <div id="qSearchResults" style="max-height:300px;overflow-y:auto;background:#fff;border-radius:8px">
                    </div>
                    <div id="qLoadMoreWrap" class="bt-question-picker__load-more-wrap" hidden>
                        <button type="button" id="qLoadMoreButton" class="btn bt-question-picker__load-more"
                            onclick="loadMoreHomeworkQuestions()" aria-live="polite">
                            <i id="qLoadMoreIcon" class="fa fa-arrow-down" aria-hidden="true"></i>
                            <span id="qLoadMoreLabel">Tải thêm câu hỏi</span>
                        </button>
                    </div>
                </div>

            </div>

            <div id="quizConfigPanel"
                style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #fed7aa">
                <div style="font-size:14px;font-weight:700;color:#9a3412;margin-bottom:10px"><i class="fa fa-sliders"></i> Cấu hình chấm điểm & công bố kết quả</div>
                <div id="quizConfigSummaryText" style="font-size:12px;color:#9a3412;margin-bottom:12px">
                    Hệ thống sẽ tự phân loại bài theo số câu trắc nghiệm tự động và số câu cần chấm tay.
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Tổng số câu hỏi</label>
                        <input type="number" id="quiz_total_questions" name="total_questions" class="form-control"
                            value="{{ old('total_questions', 0) }}" readonly style="border-radius:8px;background:#fffbeb">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Tổng số điểm</label>
                        <input type="number" id="quiz_total_score" name="total_score" class="form-control"
                            value="{{ old('total_score') }}" min="0.01" step="0.01" placeholder="Ví dụ: 10"
                            style="border-radius:8px">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số lần làm tối đa</label>
                        <input type="number" id="quiz_max_attempts" name="max_attempts" class="form-control"
                            value="{{ old('max_attempts', 1) }}" min="1" step="1" placeholder="Ví dụ: 2"
                            style="border-radius:8px">
                        <small style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                            Học viên chỉ được làm lại nếu điểm cao nhất hiện tại vẫn chưa đạt mức % pass.
                        </small>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu trắc nghiệm tự động</label>
                        <input type="number" id="quiz_auto_question_count" name="auto_question_count" class="form-control"
                            value="{{ old('auto_question_count', 0) }}" readonly style="border-radius:8px;background:#fffbeb">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần tự động</label>
                        <input type="number" id="quiz_auto_score_max" name="auto_score_max" class="form-control"
                            value="{{ old('auto_score_max') }}" min="0" step="0.01" placeholder="Tự động phân bổ"
                            style="border-radius:8px">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu chấm tay</label>
                        <input type="number" id="quiz_essay_question_count" name="essay_question_count" class="form-control"
                            value="{{ old('essay_question_count', 0) }}" readonly style="border-radius:8px;background:#fffbeb">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần chấm tay</label>
                        <input type="number" id="quiz_essay_score_max" name="essay_score_max" class="form-control"
                            value="{{ old('essay_score_max') }}" min="0" step="0.01" placeholder="Tự động phân bổ"
                            style="border-radius:8px">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label style="font-size:12px;font-weight:600;color:#7c2d12">Công bố kết quả</label>
                    <select id="quiz_result_publish_mode" name="result_publish_mode" class="form-control" style="border-radius:8px">
                        <option value="manual_publish" {{ old('result_publish_mode', 'manual_publish') === 'manual_publish' ? 'selected' : '' }}>Chờ giáo viên công bố</option>
                        <option value="immediate_auto" {{ old('result_publish_mode') === 'immediate_auto' ? 'selected' : '' }}>Hiển thị ngay sau khi nộp</option>
                        <option value="after_manual_grade" {{ old('result_publish_mode') === 'after_manual_grade' ? 'selected' : '' }}>Đợi chấm tay xong mới công bố</option>
                    </select>
                    <small id="quizPublishModeHint" style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                        Nếu bài có câu cần chấm tay, hệ thống sẽ khóa về chế độ chờ giáo viên chấm xong mới công bố.
                    </small>
                </div>
            </div>

            <div class="form-group">
                <label style="font-size:13px;font-weight:500">Chương trình</label>
                <select name="program_id" class="form-control" style="border-radius:10px">
                    <option value="">-- Không chọn chương trình --</option>
                    @foreach($programs as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->ten }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group"><label style="font-size:13px;font-weight:500">Trạng thái</label><select
                    name="trang_thai" class="form-control" style="border-radius:10px">
                    <option value="published">🌐 Public</option>
                    <option value="draft">🔒 Draft</option>
                </select></div>

            <div style="background:#f8fafc;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #e2e8f0">
                <h5 style="margin:0 0 12px 0;font-size:14px;font-weight:600;color:#334155"><i class="fa fa-cogs"></i> Cấu hình File Upload</h5>
                <div style="display:flex;gap:10px">
                    <div class="form-group" style="flex:1">
                        <label style="font-size:12px;font-weight:500;color:#64748b">Dung lượng tối đa (MB)</label>
                        <input type="number" name="max_file_size" class="form-control" value="10" min="1" max="100" style="border-radius:8px">
                        <small style="color:#6b7280;font-size:11px">Mặc định: 10MB. Để trống để dùng cấu hình hệ thống.</small>
                    </div>
                    <div class="form-group" style="flex:2">
                        <label style="font-size:12px;font-weight:500;color:#64748b">Loại file cho phép</label>
                        <input type="text" name="allowed_file_types" class="form-control" value="pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,zip,rar" placeholder="pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,zip,rar" style="border-radius:8px">
                        <small style="color:#6b7280;font-size:11px">Ngăn cách bằng dấu phẩy. Để trống để dùng cấu hình hệ thống.</small>
                    </div>
                </div>
            </div>

            <button type="submit"
                style="width:100%;padding:12px;border-radius:12px;font-size:14px;font-weight:600;border:none;cursor:pointer;background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;margin-top:8px"><i
                    class="fa fa-plus"></i> Thêm bài tập</button>
        </form>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'btMessageModal',
    'type' => 'success',
    'icon' => 'fa-info-circle',
    'title' => 'Thông báo',
    'message' => '',
    'contentId' => 'btMessageContent',
    'confirmId' => 'btMessageConfirm',
    'confirmText' => 'Đã hiểu',
    'showCancel' => false,
])

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
    let btItemIndex = 0;
    let btFileIndex = 0;
    let editors = {};
    window._questionPickerFilter = 'all';

    function showHomeworkMessage(message, title = 'Thông báo') {
        const modal = document.getElementById('btMessageModal');
        modal.querySelector('#btMessageModalTitle span:last-child').textContent = title;
        document.getElementById('btMessageContent').textContent = message;
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeHomeworkMessage() {
        const modal = document.getElementById('btMessageModal');
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('btMessageConfirm').addEventListener('click', closeHomeworkMessage);
    document.getElementById('btMessageModal').addEventListener('click', event => {
        if (event.target === event.currentTarget) {
            closeHomeworkMessage();
        }
    });

    function addBtItem() {
        const uid = Date.now() + '_' + btItemIndex++;
        const html = `
                                    <div class="bt-item-row" id="row_item_${uid}" style="background:#fff;padding:16px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:12px">
                                        <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                                            <span style="font-size:12px;font-weight:600;color:#64748b"><i class="fa fa-pencil"></i> Nội dung ${btItemIndex}</span>
                                            <button type="button" class="bt-action-btn delete" onclick="removeBtItem('${uid}')"><i class="fa fa-trash"></i> Xóa</button>
                                        </div>
                                        <textarea name="items[${uid}][noi_dung]" id="editor_${uid}" class="form-control" rows="3"></textarea>
                                        <input type="text" name="items[${uid}][ghi_chu]" class="form-control" placeholder="Ghi chú thêm cho nội dung này (không bắt buộc)..." style="margin-top:10px;border-radius:8px;font-size:12px">
                                    </div>
                                `;
        document.getElementById('btItemsContainer').insertAdjacentHTML('beforeend', html);

        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor.create(document.getElementById('editor_' + uid))
                .then(editor => { editors['editor_' + uid] = editor; })
                .catch(error => console.error(error));
        }
    }

    function removeBtItem(uid) {
        if (editors['editor_' + uid]) {
            editors['editor_' + uid].destroy();
            delete editors['editor_' + uid];
        }

        const row = document.getElementById('row_item_' + uid);

        if (row) row.remove();

    }

    function addBtFile() {
        const uid = Date.now() + '_' + btFileIndex++;
        const html = `
                                    <div class="bt-file-row" id="row_file_${uid}" style="background:#fff;padding:12px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:10px;display:flex;gap:12px;align-items:center">
                                        <input type="file" name="files[${uid}][file]" class="form-control" required style="flex:1;border-radius:8px">
                                        <input type="text" name="files[${uid}][ghi_chu]" class="form-control" placeholder="Mô tả ngắn gọn về file..." style="flex:1;border-radius:8px">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="document.getElementById('row_file_${uid}').remove()" style="height:34px;border-radius:8px"><i class="fa fa-trash"></i></button>
                                    </div>
                                `;
        document.getElementById('btFilesContainer').insertAdjacentHTML('beforeend', html);
    }

    document.getElementById('formAddBt').addEventListener('submit', function (e) {
        console.log('Submitting homework form...');
        for (const uid in editors) {
            const el = document.getElementById(uid);

            if (el) {
                el.value = editors[uid].getData();
            } else {
                console.warn('Editor element not found:', uid);
            }

        }

        if (!validateHomeworkForm()) {
            e.preventDefault();
        }
    });



    function toggleSection(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (id === 'modeQuiz' && getHomeworkMode() !== 'quiz') return;
        const isShowing = el.style.display !== 'none';
        el.style.display = isShowing ? 'none' : 'block';

        // Auto-add first item if opening and empty
        if (!isShowing) {
            if (id === 'modeText' && document.getElementById('btItemsContainer').children.length === 0) addBtItem();
            if (id === 'modeFile' && document.getElementById('btFilesContainer').children.length === 0) addBtFile();
        }
    }

    function getHomeworkMode() {
        return document.querySelector('input[name="loai_bai_tap"]:checked')?.value || 'file';
    }

    function roundQuizValue(value) {
        return Math.round((Number(value) + Number.EPSILON) * 100) / 100;
    }

    function detectQuizQuestionTypeCounts() {
        const cards = Array.from(document.querySelectorAll('#btQuestionsContainer .q-compact-card'));
        let objective = 0;
        let essay = 0;

        cards.forEach(card => {
            const objectiveCount = parseInt(card.getAttribute('data-objective-count') || '0', 10);
            const essayCount = parseInt(card.getAttribute('data-essay-count') || '0', 10);

            objective += Number.isNaN(objectiveCount) ? 0 : objectiveCount;
            essay += Number.isNaN(essayCount) ? 0 : essayCount;
        });

        return {
            total: objective + essay,
            objective,
            essay,
        };
    }

    function syncQuizPublishMode(summary) {
        const publishSelect = document.getElementById('quiz_result_publish_mode');
        const hint = document.getElementById('quizPublishModeHint');

        if (!publishSelect) return;

        const hasEssay = summary.essay > 0;
        const afterManualOption = publishSelect.querySelector('option[value="after_manual_grade"]');
        const autoOption = publishSelect.querySelector('option[value="immediate_auto"]');
        const manualOption = publishSelect.querySelector('option[value="manual_publish"]');

        if (afterManualOption) {
            afterManualOption.disabled = !hasEssay;
        }

        if (autoOption) {
            autoOption.disabled = hasEssay;
        }

        if (manualOption) {
            manualOption.disabled = false;
        }

        if (hasEssay) {
            publishSelect.value = 'after_manual_grade';
            publishSelect.dataset.locked = '1';
            publishSelect.style.pointerEvents = 'none';
            publishSelect.style.background = '#fffbeb';
        } else {
            if (publishSelect.value === 'after_manual_grade') {
                publishSelect.value = 'manual_publish';
            }

            publishSelect.dataset.locked = '0';
            publishSelect.style.pointerEvents = 'auto';
            publishSelect.style.background = '#fff';
        }

        if (hint) {
            hint.textContent = hasEssay
                ? 'Bài có câu cần chấm tay nên kết quả chỉ được công bố sau khi giáo viên chấm xong.'
                : 'Bài chỉ có câu trắc nghiệm tự động nên giáo viên có thể chọn hiển thị ngay hoặc chờ công bố.';
        }
    }

    function updateQuizConfigSummary(changedField = null) {
        const summary = detectQuizQuestionTypeCounts();
        const totalQuestionsInput = document.getElementById('quiz_total_questions');
        const totalScoreInput = document.getElementById('quiz_total_score');
        const autoCountInput = document.getElementById('quiz_auto_question_count');
        const essayCountInput = document.getElementById('quiz_essay_question_count');
        const autoScoreInput = document.getElementById('quiz_auto_score_max');
        const essayScoreInput = document.getElementById('quiz_essay_score_max');
        const summaryText = document.getElementById('quizConfigSummaryText');

        if (totalQuestionsInput) {
            totalQuestionsInput.value = summary.total;
        }

        if (autoCountInput) {
            autoCountInput.value = summary.objective;
        }

        if (essayCountInput) {
            essayCountInput.value = summary.essay;
        }

        if (!totalScoreInput || !autoScoreInput || !essayScoreInput) {
            syncQuizPublishMode(summary);
            return summary;
        }

        const totalScore = roundQuizValue(parseFloat(totalScoreInput.value) || 0);
        const hasMixed = summary.objective > 0 && summary.essay > 0;

        autoScoreInput.disabled = summary.objective === 0;
        essayScoreInput.disabled = summary.essay === 0;

        autoScoreInput.style.background = summary.objective === 0 ? '#f8fafc' : '#fff';
        essayScoreInput.style.background = summary.essay === 0 ? '#f8fafc' : '#fff';

        if (summary.objective === 0) {
            autoScoreInput.value = '';
        }

        if (summary.essay === 0) {
            essayScoreInput.value = '';
        }

        if (summary.total === 0) {
            autoScoreInput.value = '';
            essayScoreInput.value = '';
        } else if (!hasMixed) {
            if (summary.objective > 0) {
                autoScoreInput.value = totalScore > 0 ? totalScore : '';
                essayScoreInput.value = '';
            } else {
                autoScoreInput.value = '';
                essayScoreInput.value = totalScore > 0 ? totalScore : '';
            }
        } else {
            const totalSafe = totalScore > 0 ? totalScore : summary.total;

            if (changedField === 'auto') {
                const autoScore = roundQuizValue(parseFloat(autoScoreInput.value) || 0);
                essayScoreInput.value = autoScore <= totalSafe ? roundQuizValue(totalSafe - autoScore) : '';
            } else if (changedField === 'essay') {
                const essayScore = roundQuizValue(parseFloat(essayScoreInput.value) || 0);
                autoScoreInput.value = essayScore <= totalSafe ? roundQuizValue(totalSafe - essayScore) : '';
            } else {
                const currentAuto = parseFloat(autoScoreInput.value);
                const currentEssay = parseFloat(essayScoreInput.value);
                const shouldRedistribute = !(currentAuto > 0) && !(currentEssay > 0) || changedField === 'total';

                if (shouldRedistribute) {
                    const autoScore = roundQuizValue(totalSafe * (summary.objective / summary.total));
                    autoScoreInput.value = autoScore;
                    essayScoreInput.value = roundQuizValue(totalSafe - autoScore);
                } else if (currentAuto > 0 && !(currentEssay > 0)) {
                    essayScoreInput.value = roundQuizValue(totalSafe - currentAuto);
                } else if (currentEssay > 0 && !(currentAuto > 0)) {
                    autoScoreInput.value = roundQuizValue(totalSafe - currentEssay);
                }
            }
        }

        syncQuizPublishMode(summary);

        if (summaryText) {
            if (summary.total === 0) {
                summaryText.textContent = 'Chưa có câu hỏi nào trong bài trắc nghiệm.';
            } else if (summary.objective > 0 && summary.essay > 0) {
                summaryText.textContent = `Bài trắc nghiệm hỗn hợp gồm ${summary.objective} câu tự động và ${summary.essay} câu chấm tay.`;
            } else if (summary.objective > 0) {
                summaryText.textContent = `Bài trắc nghiệm tự động gồm ${summary.objective} câu.`;
            } else {
                summaryText.textContent = `Bài trên hệ thống gồm ${summary.essay} câu cần chấm tay.`;
            }
        }

        return summary;
    }

    function syncHomeworkModeUI() {
        const mode = getHomeworkMode();
        const quizSection = document.getElementById('modeQuiz');
        const quizButton = document.getElementById('toggleQuizSectionBtn');
        const quizConfigPanel = document.getElementById('quizConfigPanel');

        if (quizButton) {
            quizButton.style.display = mode === 'quiz' ? 'block' : 'none';
        }

        if (quizConfigPanel) {
            quizConfigPanel.style.display = mode === 'quiz' ? 'block' : 'none';
        }

        if (quizSection) {
            quizSection.style.display = mode === 'quiz' ? quizSection.style.display : 'none';
        }

        if (mode === 'quiz') {
            updateQuizConfigSummary();
        }
    }

    function validateHomeworkForm() {
        const mode = getHomeworkMode();
        const summary = updateQuizConfigSummary();
        const totalScore = parseFloat(document.getElementById('quiz_total_score')?.value || 0);
        const autoScore = parseFloat(document.getElementById('quiz_auto_score_max')?.value || 0);
        const essayScore = parseFloat(document.getElementById('quiz_essay_score_max')?.value || 0);

        if (mode === 'file' && summary.total > 0) {
            showHomeworkMessage('Bài tập dạng file không được tạo câu hỏi trắc nghiệm trên hệ thống.');
            return false;
        }

        if (mode === 'quiz' && summary.total === 0) {
            showHomeworkMessage('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi.');
            return false;
        }

        if (mode === 'quiz' && !(totalScore > 0)) {
            showHomeworkMessage('Vui lòng cấu hình tổng số điểm của bài trắc nghiệm lớn hơn 0.');
            return false;
        }

        if (mode === 'quiz' && summary.objective > 0 && summary.essay > 0) {
            if (!(autoScore > 0) || !(essayScore > 0)) {
                showHomeworkMessage('Bài trắc nghiệm hỗn hợp phải có điểm cho cả phần tự động và phần chấm tay.');
                return false;
            }

            if (Math.abs(roundQuizValue(autoScore + essayScore) - roundQuizValue(totalScore)) > 0.01) {
                showHomeworkMessage('Tổng điểm phần tự động và phần chấm tay phải bằng tổng số điểm toàn bài.');
                return false;
            }
        }

        return true;
    }

    function toggleQuestionPicker() {
        const p = document.getElementById('questionPicker');
        p.style.display = p.style.display === 'none' ? 'block' : 'none';

        if (p.style.display !== 'none') {
            searchQuestions(document.getElementById('qSearchInput')?.value || '');
        }

    }

    function setQuestionPickerFilter(filter) {
        window._questionPickerFilter = filter || 'all';
        updateQuestionFilterButtons();

        if (!Array.isArray(window._searchData) || window._searchData.length === 0) {
            searchQuestions(document.getElementById('qSearchInput')?.value || '');
            return;
        }

        renderQuestionSearchResults(window._searchData || []);
    }

    function updateQuestionFilterButtons() {
        const styles = {
            all: {
                active: ['#fff7ed', '#fb923c', '#c2410c'],
                inactive: ['#fff', '#fdba74', '#9a3412']
            },
            group: {
                active: ['#f3e8ff', '#c4b5fd', '#7c3aed'],
                inactive: ['#fff', '#e9d5ff', '#7c3aed']
            },
            single: {
                active: ['#ecfeff', '#67e8f9', '#0f766e'],
                inactive: ['#fff', '#bae6fd', '#0f766e']
            }
        };

        ['all', 'group', 'single'].forEach(key => {
            const btn = document.getElementById(`qFilter_${key}`);
            if (!btn) return;

            const mode = window._questionPickerFilter === key ? 'active' : 'inactive';
            const [bg, border, color] = styles[key][mode];
            btn.style.background = bg;
            btn.style.borderColor = border;
            btn.style.color = color;
        });
    }

    function isQuestionGroupItem(item) {
        return String(item?.source || '').toLowerCase() === 'group';
    }

    function getQuestionRowKey(item) {
        const source = String(item?.source || item?.question_source || '').toLowerCase() || 'bank';
        return `${source}_${item?.id}`;
    }

    function getQuestionPreviewText(content) {
        const holder = document.createElement('div');
        holder.innerHTML = String(content || '');

        return (holder.textContent || holder.innerText || '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function renderGroupChildren(group, idx) {
        const children = Array.isArray(group.children) ? group.children : [];
        if (!children.length) {
            return '<div style="padding:12px 16px;color:#94a3b8;font-size:12px">Bấm mở nhóm để tải danh sách câu hỏi con.</div>';
        }

        return `
            <div style="padding:0 14px 14px">
                <div style="display:flex;justify-content:flex-end;margin:8px 0 10px">
                    <button type="button" class="btn btn-xs" onclick="addAllQuestionsFromGroup(window._searchData[${idx}])" style="border-radius:999px;padding:6px 12px;background:#7c3aed;color:#fff;border:none;font-weight:700">
                        <i class="fa fa-object-group"></i> Chọn cả nhóm
                    </button>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    ${children.map((child, childIdx) => `
                        <div style="display:flex;gap:10px;align-items:flex-start;justify-content:space-between;padding:10px 12px;border-radius:10px;background:#fff;border:1px solid #e9d5ff">
                            <div style="flex:1;min-width:0">
                                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin-bottom:4px">
                                    <span style="font-size:10px;font-weight:800;color:#6d28d9;background:#f3e8ff;padding:2px 6px;border-radius:999px">Câu ${childIdx + 1}</span>
                                    <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:2px 6px;border-radius:999px">${escHtml(child.loai || '')}</span>
                                </div>
                                <div style="font-size:12.5px;color:#1e293b;line-height:1.5">${escHtml(getQuestionPreviewText(child.noi_dung || ''))}</div>
                            </div>
                            <button type="button" class="btn btn-xs btn-primary" onclick="addQuestionToBt(window._searchData[${idx}].children[${childIdx}])" style="border-radius:6px;padding:4px 12px;height:30px;font-weight:600;min-width:72px;display:inline-flex;align-items:center;justify-content:center;gap:4px;white-space:nowrap">
                                <i class="fa fa-plus"></i><span>Chọn</span>
                            </button>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    function renderQuestionSearchResults(data) {
        const resultsEl = document.getElementById('qSearchResults');
        const summaryEl = document.getElementById('qSearchSummary');
        if (!resultsEl) return;

        const allQuestions = Array.isArray(data) ? data : [];
        const grouped = [];
        const single = [];

        allQuestions.forEach((item, idx) => {
            const isGroup = isQuestionGroupItem(item);
            const entry = { item, idx };
            if (isGroup) grouped.push(entry);
            else single.push(entry);
        });

        const filter = window._questionPickerFilter || 'all';
        let filtered = allQuestions.map((item, idx) => ({ item, idx }));
        if (filter === 'group') filtered = grouped;
        if (filter === 'single') filtered = single;

        if (summaryEl) {
            const summaryMap = {
                all: `Hiển thị ${filtered.length} câu hỏi: ${grouped.length} câu hỏi nhóm, ${single.length} câu hỏi đơn.`,
                group: `Đang lọc ${filtered.length} câu hỏi nhóm để chọn nhanh theo cụm.`,
                single: `Đang lọc ${filtered.length} câu hỏi đơn để lướt và chọn từng câu.`
            };
            summaryEl.textContent = summaryMap[filter] || summaryMap.all;
        }

        if (!filtered.length) {
            resultsEl.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Không tìm thấy câu hỏi phù hợp với bộ lọc hiện tại</div>';
            return;
        }

        const renderItem = ({ item: q, idx }) => {
            const childCount = Number(q.child_count || 0);
            const isGroup = isQuestionGroupItem(q);
            const childrenHtml = isGroup ? renderGroupChildren(q, idx) : '';
            return `
                <div style="border-bottom:1px solid #f1f5f9">
                    <div style="padding:12px;display:flex;align-items:center;justify-content:space-between;gap:12px">
                        <div style="flex:1;min-width:0">
                            <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;flex-wrap:wrap">
                                <span style="font-size:10px;font-weight:800;color:#64748b;background:#f1f5f9;padding:1px 5px;border-radius:4px">#${q.id}</span>
                                <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:1px 5px;border-radius:4px">${q.loai}</span>
                                <span style="font-size:9px;font-weight:700;color:${isGroup ? '#7c3aed' : '#0f766e'};background:${isGroup ? '#f3e8ff' : '#ecfeff'};padding:1px 5px;border-radius:4px">${isGroup ? `Nhóm ${childCount} câu` : 'Câu đơn'}</span>
                                ${q.mon_hoc_ten ? `<span style="font-size:9px;font-weight:700;color:#059669;background:#ecfdf5;padding:1px 5px;border-radius:4px">${q.mon_hoc_ten}</span>` : ''}
                            </div>
                            <div style="font-size:12.5px;color:#1e293b;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${escHtml(getQuestionPreviewText(q.noi_dung || ''))}">${escHtml(getQuestionPreviewText(q.noi_dung || ''))}</div>
                        </div>
                        <div style="display:flex;gap:6px;align-items:center;flex-shrink:0">
                            <button type="button" class="btn btn-xs" onclick="previewQ(window._searchData[${idx}])" style="border-radius:6px;width:30px;height:30px;padding:0;background:#f8fafc;border:1px solid #e2e8f0;color:#64748b"><i class="fa fa-eye"></i></button>
                            ${isGroup ? `<button type="button" class="btn btn-xs" onclick="toggleGroupPickerDetail(${idx})" style="border-radius:6px;padding:4px 12px;height:30px;font-weight:700;background:#fff;border:1px solid #c4b5fd;color:#7c3aed"><i class="fa fa-list"></i> Câu trong nhóm</button>` : ''}
                            <button type="button" class="btn btn-xs btn-primary" onclick="${isGroup ? `addAllQuestionsFromGroup(window._searchData[${idx}])` : `addQuestionToBt(window._searchData[${idx}])`}" style="border-radius:6px;padding:4px 12px;height:30px;font-weight:600;min-width:72px;display:inline-flex;align-items:center;justify-content:center;gap:4px;white-space:nowrap"><i class="fa fa-plus"></i><span>${isGroup ? 'Chọn nhóm' : 'Chọn'}</span></button>
                        </div>
                    </div>
                    ${isGroup ? `<div id="group_picker_children_${idx}" style="display:none;background:#faf5ff;border-top:1px solid #ede9fe">${childrenHtml}</div>` : ''}
                </div>
            `;
        };

        const sections = [];
        if (filter === 'all' || filter === 'group') {
            if (grouped.length) {
                sections.push(`
                    <div style="border:1px solid #ede9fe;border-radius:10px;overflow:hidden;margin-bottom:${filter === 'all' && single.length ? '12px' : '0'}">
                        <div style="padding:10px 12px;background:#faf5ff;color:#6d28d9;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                            <span><i class="fa fa-object-group"></i> Câu hỏi nhóm</span>
                            <span>${grouped.length} mục</span>
                        </div>
                        ${grouped.map(renderItem).join('')}
                    </div>
                `);
            }
        }

        if (filter === 'all' || filter === 'single') {
            if (single.length) {
                sections.push(`
                    <div style="border:1px solid #ccfbf1;border-radius:10px;overflow:hidden">
                        <div style="padding:10px 12px;background:#f0fdfa;color:#0f766e;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                            <span><i class="fa fa-list"></i> Câu hỏi đơn</span>
                            <span>${single.length} mục</span>
                        </div>
                        ${single.map(renderItem).join('')}
                    </div>
                `);
            }
        }

        resultsEl.innerHTML = sections.join('');
    }

    async function fetchQuestionDetails(id, source = 'bank') {
        source = String(source || 'bank').toLowerCase();
        const url = source === 'group'
            ? `/admincp/center/nhom-cau-hoi/${id}/details`
            : `/admincp/center/ngan-hang-cau-hoi/${id}/details`;
        const res = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const data = await res.json();

        if (!res.ok || data.error || !data.question) {
            throw new Error(data.error || data.message || 'Không thể tải chi tiết câu hỏi');
        }

        return {
            ...data.question,
            source: data.question?.source || source,
            children: Array.isArray(data.children) ? data.children : []
        };
    }

    async function addQuestionToBt(q) {
        if (!q || document.getElementById(`q_row_${getQuestionRowKey(q)}`)) return;
        let question = q;

        try {
            const type = String(q.loai || q.loai_cau_hoi || '').toUpperCase();
            const isGrouped = isQuestionGroupItem(q) || type === 'CUM_CAU_HOI';
            const needsDetail = !Array.isArray(q.children)
                || isGrouped
                || (!q.pairs_json && !q.pairs && ['NOI', 'MATCHING'].includes(type))
                || (!q.options && !q.dap_an_a && ['AUDIO_CHON_TRANH', 'AUDIO_TRAC_NGHIEM', 'GHI_AM', 'TAI_FILE', 'UPLOAD', 'VUNG_NONG'].includes(type));

            if (q.id && needsDetail) {
                question = await fetchQuestionDetails(q.id, q.source);
            }

        } catch (err) {
            console.error(err);
        }

        const html = renderQuestionCompact(question);
        document.getElementById('btQuestionsContainer').insertAdjacentHTML('beforeend', html);
        if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
        updateQuizConfigSummary();
    }

    function toggleGroupPickerDetail(idx) {
        const box = document.getElementById(`group_picker_children_${idx}`);
        if (!box) return;
        const isHidden = box.style.display === 'none';
        box.style.display = isHidden ? 'block' : 'none';
        if (!isHidden) return;

        const group = (window._searchData || [])[idx];
        if (!group || String(group.source || '').toLowerCase() !== 'group') return;
        if (Array.isArray(group.children) && group.children.length) return;

        box.innerHTML = '<div style="padding:12px 16px;color:#7c3aed;font-size:12px"><i class="fa fa-spinner fa-spin"></i> Đang tải câu hỏi trong nhóm...</div>';

        fetchQuestionDetails(group.id, 'group')
            .then(fullGroup => {
                if (!window._searchData || !window._searchData[idx]) return;
                window._searchData[idx] = { ...window._searchData[idx], ...fullGroup, children: fullGroup.children || [] };
                box.innerHTML = renderGroupChildren(window._searchData[idx], idx);
            })
            .catch(err => {
                console.error(err);
                box.innerHTML = '<div style="padding:12px 16px;color:#dc2626;font-size:12px">Không tải được câu hỏi trong nhóm.</div>';
            });
    }

    async function addAllQuestionsFromGroup(group) {
        if (!group) return;
        let fullGroup = group;

        if (!Array.isArray(group.children) || !group.children.length) {
            fullGroup = await fetchQuestionDetails(group.id, 'group');
        }

        await addQuestionToBt(fullGroup);
    }

    function bindQuickHomeworkQuestionForm() {
        const form = document.getElementById('questionForm');

        if (!form || form.dataset.quickHomeworkBound === '1') {
            return;
        }

        form.addEventListener('submit', function (e) {
            if (this.dataset.submitMode !== 'quick-homework') {
                return;
            }

            e.preventDefault();
            if (!validateQuestionForm()) return;

            const fd = new FormData(this);
            const btn = this.querySelector('button[type="submit"]') || document.querySelector('.qb-btn-primary');
            const oldText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
            btn.disabled = true;

            if (typeof syncComplexQuestions === 'function') syncComplexQuestions();

            fetch(this.action, {
                method: 'POST',
                body: fd,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(async res => {
                    const isJson = res.headers.get('content-type')?.includes('application/json');
                    const data = isJson ? await res.json() : null;
                    if (!res.ok) throw new Error(data?.message || data?.error || 'Lỗi từ hệ thống (Status: ' + res.status + ')');
                    return data;
                })
                .then(res => {
                    if (res.status === 'success' && res.question) {
                        this.dataset.submitMode = 'default';
                        addQuestionToBt(res.question);
                        closeModal('m-addModal', true);
                        if (typeof toastr !== 'undefined') toastr.success('Đã thêm câu hỏi vào bài tập');
                        else showHomeworkMessage('Đã thêm câu hỏi thành công');
                    } else {
                        showHomeworkMessage(res.message || 'Không thể lưu câu hỏi', 'Không thể lưu câu hỏi');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showHomeworkMessage(err.message, 'Không thể lưu câu hỏi');
                })
                .finally(() => {
                    btn.innerHTML = oldText;
                    btn.disabled = false;
                });
        });

        form.dataset.quickHomeworkBound = '1';
    }

    function openQuickAddQuestion() {
        bindQuickHomeworkQuestionForm();
        resetModalData();
        document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Tạo nhanh câu hỏi';
        const form = document.getElementById('questionForm');
        form.action = '/admincp/center/ngan-hang-cau-hoi/them';
        form.dataset.submitMode = 'quick-homework';
        openModal('m-addModal');
    }

    function parseBtQuestionJson(value, fallback = {}) {
        if (!value) return fallback;

        if (typeof value === 'string') {
            try {
                return JSON.parse(value);
            } catch (err) {
                return fallback;
            }
        }

        return value;
    }

    function getBtQuestionTypeLabel(type) {
        const map = {
            CHON_MOT: 'Chọn một',
            CHON_NHIEU: 'Chọn nhiều',
            NOI: 'Ghép nối',
            TL_NGAN: 'Tự luận ngắn',
            TL_DAI: 'Tự luận dài',
            DIEN_KHYET: 'Điền khuyết',
            KEO_THA: 'Kéo thả',
            KEO_THA_CHU: 'Kéo thả chữ',
            CHON_TU_DROP: 'Dropdown',
            VUNG_NONG: 'Vùng nóng',
            AUDIO_CHON_TRANH: 'Nghe audio chọn tranh',
            AUDIO_TRAC_NGHIEM: 'Audio trắc nghiệm',
            DOC_DOAN_TRAC_NGHIEM: 'Đọc đoạn trắc nghiệm',
            GHI_AM: 'Ghi âm',
            RECORDING: 'Ghi âm',
            TAI_FILE: 'Tải file',
            UPLOAD: 'Tải file',
            CUM_CAU_HOI: 'Nhóm câu hỏi'
        };
        return map[String(type || '').toUpperCase()] || (type || 'Câu hỏi');
    }

    function renderBtChoiceOptions(question, compact = false) {
        const opts = parseBtQuestionJson(question.options_json, []);
        const optionList = [];
        const correctRaw = String(question.dap_an_dung || '').toUpperCase();

        const sourceOptions = Array.isArray(opts?.options) ? opts.options : opts;

        if (Array.isArray(sourceOptions) && sourceOptions.length) {
            sourceOptions.forEach((opt, idx) => {
                if (!opt || (!opt.text && !opt.content)) return;
                optionList.push({
                    label: opt.label || String.fromCharCode(65 + idx),
                    text: opt.text || opt.content || '',
                    image: opt.image || '',
                    isCorrect: !!opt.is_correct || correctRaw.includes(String(opt.label || String.fromCharCode(65 + idx)).toUpperCase())
                });
            });
        }

        if (!optionList.length) {
            ['a', 'b', 'c', 'd', 'e', 'f'].forEach((key, idx) => {
                const text = question['dap_an_' + key];
                if (!text) return;
                optionList.push({
                    label: String.fromCharCode(65 + idx),
                    text,
                    isCorrect: correctRaw.includes(key.toUpperCase())
                });
            });
        }

        if (!optionList.length) return '';

        const padding = compact ? '12px 14px' : '14px 16px';
        const size = compact ? '13px' : '14px';

        return `
            <div style="display:flex;flex-direction:column;gap:${compact ? '10px' : '12px'};margin-top:${compact ? '12px' : '16px'}">
                ${optionList.map(option => `
                    <div style="background:${option.isCorrect ? '#ecfdf5' : '#fff'};border:1px solid ${option.isCorrect ? '#86efac' : '#dbe4ee'};border-radius:14px;padding:${padding};display:flex;gap:12px;align-items:flex-start">
                        <span style="width:${compact ? '30px' : '34px'};height:${compact ? '30px' : '34px'};border-radius:999px;background:${option.isCorrect ? '#16a34a' : '#e2e8f0'};color:${option.isCorrect ? '#fff' : '#475569'};font-size:${compact ? '12px' : '13px'};font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0">${option.label}</span>
                        <div style="flex:1;min-width:0">
                            ${option.image ? `<img src="${option.image}" style="display:block;max-width:220px;max-height:150px;border-radius:12px;border:1px solid #e2e8f0;object-fit:cover;background:#fff;margin-bottom:8px">` : ''}
                            <div style="font-size:${size};font-weight:${option.isCorrect ? '700' : '600'};line-height:1.65;color:${option.isCorrect ? '#166534' : '#1e293b'}">${option.text}</div>
                            ${option.isCorrect ? '<div style="margin-top:8px;font-size:11px;font-weight:800;color:#16a34a;text-transform:uppercase;letter-spacing:.4px">Đáp án đúng</div>' : ''}
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    function renderBtQuestionExtras(question, compact = false) {
        const type = String(question.loai || '').toUpperCase();
        const opts = parseBtQuestionJson(question.options_json, {});
        let html = '';

        if (['AUDIO_CHON_TRANH', 'AUDIO_TRAC_NGHIEM'].includes(type) && opts.audio) {
            html += `
                <div style="margin-top:${compact ? '12px' : '16px'};background:#fff;border:1px solid #e9d5ff;border-radius:16px;padding:${compact ? '12px' : '14px'}">
                    <div style="font-size:12px;font-weight:800;color:#7c3aed;text-transform:uppercase;letter-spacing:.4px;margin-bottom:8px"><i class="fa fa-volume-up"></i> File audio</div>
                    <audio src="${opts.audio}" controls style="width:100%"></audio>
                </div>
            `;
        }

        if (type === 'NOI') {
            const pairs = parseBtQuestionJson(question.pairs_json, []);

            if (Array.isArray(pairs) && pairs.length) {
                html += `
                    <div style="margin-top:${compact ? '12px' : '16px'};display:grid;gap:10px">
                        ${pairs.map(pair => `
                            <div style="display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);gap:10px;align-items:center;background:#fff;border:1px solid #d1fae5;border-radius:14px;padding:${compact ? '10px 12px' : '12px 14px'}">
                                <div style="font-size:${compact ? '12.5px' : '13px'};color:#1e293b;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px">${pair.left || ''}</div>
                                <div style="font-size:18px;font-weight:800;color:#10b981">→</div>
                                <div style="font-size:${compact ? '12.5px' : '13px'};color:#1e293b;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px">${pair.right || ''}</div>
                            </div>
                        `).join('')}
                    </div>
                `;
            }
        }

        if (['DIEN_KHYET', 'KEO_THA', 'KEO_THA_CHU', 'CHON_TU_DROP'].includes(type)) {
            const optionPool = Array.isArray(opts.options) ? opts.options : [];
            const extractedAnswers = Array.isArray(opts.extracted_answers) ? opts.extracted_answers : [];
            const extraDistractors = opts.extra_distractors ? String(opts.extra_distractors).split(',').map(v => v.trim()).filter(Boolean) : [];

            if (optionPool.length || extractedAnswers.length || extraDistractors.length) {
                const tagItems = [
                    ...optionPool.map(opt => opt?.text || opt?.content || opt).filter(Boolean),
                    ...extractedAnswers,
                    ...extraDistractors
                ];
                html += `
                    <div style="margin-top:${compact ? '12px' : '16px'};background:#fff;border:1px solid #bfdbfe;border-radius:16px;padding:${compact ? '12px' : '14px'}">
                        <div style="font-size:12px;font-weight:800;color:#2563eb;text-transform:uppercase;letter-spacing:.4px;margin-bottom:10px"><i class="fa fa-list-ul"></i> Từ / lựa chọn hiển thị</div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px">
                            ${tagItems.map(item => `<span style="display:inline-flex;align-items:center;padding:7px 12px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700">${item}</span>`).join('')}
                        </div>
                    </div>
                `;
            }
        }

        if (type === 'VUNG_NONG' && opts.image) {
            html += `
                <div style="margin-top:${compact ? '12px' : '16px'};background:#fff;border:1px solid #cbd5e1;border-radius:16px;padding:${compact ? '12px' : '14px'}">
                    <div style="font-size:12px;font-weight:800;color:#0f172a;text-transform:uppercase;letter-spacing:.4px;margin-bottom:10px"><i class="fa fa-image"></i> Ảnh vùng nóng</div>
                    <img src="${opts.image}" style="display:block;max-width:100%;max-height:${compact ? '220px' : '320px'};border-radius:12px;margin:0 auto">
                    ${opts.coords_text ? `<div style="margin-top:10px;font-size:12px;color:#64748b;background:#f8fafc;border-radius:10px;padding:10px 12px;font-family:monospace">Tọa độ đích: ${opts.coords_text}</div>` : ''}
                </div>
            `;
        }

        if (['GHI_AM', 'RECORDING'].includes(type)) {
            html += `
                <div style="margin-top:${compact ? '12px' : '16px'};background:#fff;border:1px solid #fbcfe8;border-radius:16px;padding:${compact ? '12px' : '14px'}">
                    <div style="font-size:12px;font-weight:800;color:#be185d;text-transform:uppercase;letter-spacing:.4px;margin-bottom:8px"><i class="fa fa-microphone"></i> Câu hỏi ghi âm</div>
                    <div style="font-size:${compact ? '12.5px' : '13px'};color:#475569;line-height:1.6">Học viên sẽ ghi âm trực tiếp để trả lời câu hỏi này.</div>
                </div>
            `;
        }

        if (['TAI_FILE', 'UPLOAD'].includes(type)) {
            html += `
                <div style="margin-top:${compact ? '12px' : '16px'};background:#fff;border:1px solid #cbd5e1;border-radius:16px;padding:${compact ? '12px' : '14px'}">
                    <div style="font-size:12px;font-weight:800;color:#334155;text-transform:uppercase;letter-spacing:.4px;margin-bottom:8px"><i class="fa fa-paperclip"></i> Câu hỏi tải file</div>
                    <div style="font-size:${compact ? '12.5px' : '13px'};color:#475569;line-height:1.6">Học viên sẽ nộp file đính kèm cho câu hỏi này.</div>
                </div>
            `;
        }

        return html;
    }

    function renderBtChildQuestion(child, index) {
        const type = String(child.loai || '').toUpperCase();
        return `
            <div style="background:#fff;border:1px solid #e7e5e4;border-radius:18px;padding:18px 20px">
                <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;margin-bottom:12px;flex-wrap:wrap">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                        <span style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:999px;background:#fff7ed;color:#c2410c;font-size:11px;font-weight:800">Câu con ${index + 1}</span>
                        <span style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:999px;background:#f8fafc;color:#475569;font-size:11px;font-weight:800">${getBtQuestionTypeLabel(type)}</span>
                    </div>
                </div>
                <div style="font-size:15px;font-weight:700;line-height:1.7;color:#0f172a">${child.noi_dung || '(Chưa có nội dung câu hỏi)'}</div>
                ${renderBtChoiceOptions(child, true)}
                ${renderBtQuestionExtras(child, true)}
                ${child.giai_thich ? `<div style="margin-top:14px;background:#fefce8;border:1px solid #fde68a;border-radius:14px;padding:12px 14px;color:#854d0e;font-size:12.5px;line-height:1.65"><div style="font-weight:800;margin-bottom:6px"><i class="fa fa-lightbulb-o"></i> Giải thích</div>${child.giai_thich}</div>` : ''}
            </div>
        `;
    }

    function renderBtQuestionCard(question, index) {
        const type = String(question.loai || '').toUpperCase();
        const children = Array.isArray(question.children) ? question.children : [];
        const nestedQuestionSections = {
            AUDIO_TRAC_NGHIEM: {
                background: '#fff7ed',
                border: '#fed7aa',
                color: '#c2410c',
                icon: 'volume-up',
                title: 'Danh sách câu con trong audio'
            },
            DOC_DOAN_TRAC_NGHIEM: {
                background: '#eff6ff',
                border: '#bfdbfe',
                color: '#1d4ed8',
                icon: 'file-text-o',
                title: 'Danh sách câu con trong đoạn đọc'
            },
            CUM_CAU_HOI: {
                background: '#faf5ff',
                border: '#e9d5ff',
                color: '#7c3aed',
                icon: 'object-group',
                title: 'Câu hỏi trong nhóm'
            }
        };
        const nestedSection = children.length ? nestedQuestionSections[type] || null : null;
        const isNestedParent = nestedSection !== null;

        return `
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:22px;padding:24px;box-shadow:0 14px 32px rgba(15,23,42,.06);margin-bottom:18px">
                <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap;margin-bottom:16px">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                        <span style="display:inline-flex;align-items:center;padding:8px 14px;border-radius:999px;background:#fff7ed;color:#c2410c;font-size:12px;font-weight:800">Câu ${index + 1}</span>
                        <span style="display:inline-flex;align-items:center;padding:8px 14px;border-radius:999px;background:#eef2ff;color:#4f46e5;font-size:12px;font-weight:800">${getBtQuestionTypeLabel(type)}</span>
                        ${children.length ? `<span style="display:inline-flex;align-items:center;padding:8px 14px;border-radius:999px;background:#ecfeff;color:#0f766e;font-size:12px;font-weight:800">${children.length} câu con</span>` : ''}
                    </div>
                </div>
                <div style="font-size:18px;font-weight:800;line-height:1.75;color:#0f172a">${question.noi_dung || '(Chưa có nội dung câu hỏi)'}</div>
                ${!isNestedParent ? renderBtChoiceOptions(question) : ''}
                ${renderBtQuestionExtras(question)}
                ${isNestedParent ? `
                    <div style="margin-top:18px;background:${nestedSection.background};border:1px solid ${nestedSection.border};border-radius:18px;padding:18px">
                        <div style="font-size:12px;font-weight:800;color:${nestedSection.color};text-transform:uppercase;letter-spacing:.4px;margin-bottom:12px"><i class="fa fa-${nestedSection.icon}"></i> ${nestedSection.title}</div>
                        <div style="display:grid;gap:14px">
                            ${children.map((child, childIdx) => renderBtChildQuestion(child, childIdx)).join('')}
                        </div>
                    </div>
                ` : ''}
                ${question.giai_thich ? `<div style="margin-top:16px;background:#fefce8;border:1px solid #fde68a;border-radius:16px;padding:14px 16px;color:#854d0e;font-size:13px;line-height:1.7"><div style="font-weight:800;margin-bottom:6px"><i class="fa fa-lightbulb-o"></i> Giải thích</div>${question.giai_thich}</div>` : ''}
            </div>
        `;
    }

    async function showBtDetail(btn) {
        const id = btn.getAttribute('data-id');
        if (!id) return;

        const modal = document.getElementById('btDetailModal');
        const body = document.getElementById('btDetailBody');
        body.innerHTML = '<div style="padding:40px;text-align:center;color:#94a3b8"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></div>';
        modal.classList.add('is-visible');

        let payload;
        try {
            const response = await fetch(`/admincp/center/bai-tap/${id}/chi-tiet`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const json = await response.json();

            if (!response.ok || !json.success) {
                throw new Error(json.error || 'Không thể tải chi tiết bài tập');
            }

            payload = json.data;
        } catch (e) {
            console.error('Homework detail fetch error', e);
            body.innerHTML = '<div style="padding:40px;text-align:center;color:#e11d48">Không thể tải chi tiết bài tập. Vui lòng thử lại.</div>';
            return;
        }

        const h = payload.homework || {};
        const fPath = h.file_path || '';
        const dlUrl = fPath ? (fPath.startsWith('/storage/') || fPath.startsWith('http') ? fPath : '/storage/' + fPath.replace(/^\//, '')) : '';
        const d = {
            ten: h.ten,
            mo_ta: h.mo_ta,
            ten_chuong_trinh: h.ten_chuong_trinh,
            status_label: h.card_status_label || h.trang_thai,
            trang_thai: h.trang_thai,
            file_name: h.file_name,
            dl_url: dlUrl,
            so_bai_nop: payload.submission_stats ? payload.submission_stats.total : 0,
            total_score: h.total_score,
            ti_le_dat: h.ti_le_dat,
            items: payload.items || [],
            files: payload.files || [],
            questions: payload.questions || [],
        };
        const stats = payload.submission_stats || { total: 0, graded: 0, avg_score: null };
        const recentSubmissions = payload.recent_submissions || [];

        const totalScore = parseFloat(d.total_score || 0) || 0;
        const passPercent = parseInt(d.ti_le_dat || 50, 10) || 0;
        const passScore = totalScore > 0 ? Math.round((totalScore * passPercent / 100) * 100) / 100 : null;
        const formatScore = (value) => {
            if (value === null || Number.isNaN(value)) {
                return '0';
            }

            return Number.isInteger(value) ? String(value) : value.toFixed(2).replace(/\.?0+$/, '');
        };
        let html = `
            <div class="bt-detail-name">Tên bài tập<strong>${d.ten || 'Chưa có tên bài tập'}</strong></div>
            <div class="bt-detail-summary">
                <div class="bt-detail-field">
                    <span class="bt-detail-field__label">Trạng thái</span>
                    <div class="bt-detail-field__value">${d.status_label || d.trang_thai || 'Chưa rõ'}</div>
                </div>
                <div class="bt-detail-field">
                    <span class="bt-detail-field__label">Bài nộp</span>
                    <div class="bt-detail-field__value">${d.so_bai_nop || 0} bài</div>
                </div>
                <div class="bt-detail-field">
                    <span class="bt-detail-field__label">Chương trình</span>
                    <div class="bt-detail-field__value">${d.ten_chuong_trinh || 'Chưa gán'}</div>
                </div>
                <div class="bt-detail-field">
                    <span class="bt-detail-field__label">Tổng điểm</span>
                    <div class="bt-detail-field__value">${totalScore > 0 ? `${formatScore(totalScore)} điểm` : 'Chưa cấu hình'}</div>
                </div>
                <div class="bt-detail-field bt-detail-field--accent">
                    <span class="bt-detail-field__label">Mức đạt</span>
                    <div class="bt-detail-field__value">${passPercent}%${passScore !== null ? ` · ${formatScore(passScore)}/${formatScore(totalScore)} điểm` : ''}</div>
                </div>
                <div class="bt-detail-field">
                    <span class="bt-detail-field__label">Số câu trắc nghiệm</span>
                    <div class="bt-detail-field__value">${Array.isArray(d.questions) ? d.questions.length : 0} câu</div>
                </div>
            </div>
        `;

        if (d.mo_ta) {
            html += `
                <div style="margin-bottom:24px;padding:18px 20px;background:#fff;border-radius:18px;border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.15);box-shadow:0 10px 24px rgba(var(--primary-rgb, 30, 58, 138),.04)">
                    <div style="font-size:12px;color:var(--primary-color, #1E3A8A);font-weight:800;text-transform:uppercase;letter-spacing:.4px;margin-bottom:10px"><i class="fa fa-info-circle"></i> Mô tả chung</div>
                    <div style="font-size:14px;color:#334155;line-height:1.8">${d.mo_ta}</div>
                </div>
            `;
        }

        if (stats.total > 0) {
            const gradedPercent = stats.total > 0 ? Math.round((stats.graded / stats.total) * 100) : 0;
            html += `
                <div style="margin-bottom:24px">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px">
                        <h5 style="font-size:17px;font-weight:800;margin:0;color:#0f172a"><i class="fa fa-bar-chart" style="color:var(--primary-color, #1E3A8A)"></i> Bài nộp gần đây</h5>
                        <span style="font-size:12px;font-weight:700;color:#64748b">Đã chấm ${stats.graded}/${stats.total} (${gradedPercent}%)${stats.avg_score !== null ? ` · TB ${formatScore(stats.avg_score)} điểm` : ''}</span>
                    </div>
                    ${recentSubmissions.length > 0 ? `
                        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:18px;overflow:hidden;box-shadow:0 10px 24px rgba(15,23,42,.04)">
                            ${recentSubmissions.map((s, idx) => `
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;${idx > 0 ? 'border-top:1px solid #f1f5f9' : ''}">
                                    <div style="min-width:0">
                                        <div style="font-size:13px;font-weight:700;color:#0f172a;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${s.ten_sinh_vien && s.ten_sinh_vien.trim() ? s.ten_sinh_vien : (s.masv || 'Chưa rõ')}</div>
                                        <div style="font-size:11px;color:#94a3b8;margin-top:2px">${s.ngay_nop ? new Date(s.ngay_nop).toLocaleString('vi-VN') : 'Chưa rõ thời gian nộp'}</div>
                                    </div>
                                    <div style="font-size:13px;font-weight:800;color:${s.diem !== null ? '#059669' : '#94a3b8'};flex-shrink:0">${s.diem !== null ? `${formatScore(parseFloat(s.diem))} điểm` : 'Chưa chấm'}</div>
                                </div>
                            `).join('')}
                        </div>
                    ` : ''}
                </div>
            `;
        }

        if (d.items && d.items.length > 0) {
            html += '<div style="margin-bottom:24px"><div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px"><h5 style="font-size:17px;font-weight:800;margin:0;color:#0f172a"><i class="fa fa-file-text-o" style="color:var(--primary-color, #1E3A8A)"></i> Nội dung chi tiết</h5><span style="font-size:12px;font-weight:800;color:var(--primary-color, #1E3A8A);background:rgba(var(--primary-rgb, 30, 58, 138),0.06);padding:6px 10px;border-radius:999px">' + d.items.length + ' mục</span></div>';
            d.items.forEach((it, idx) => {
                html += `
                    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:18px 20px;margin-bottom:12px;box-shadow:0 10px 24px rgba(15,23,42,.04)">
                        <div style="font-size:12px;font-weight:800;color:#6366f1;text-transform:uppercase;letter-spacing:.4px;margin-bottom:10px">Nội dung ${idx + 1}</div>
                        <div style="font-size:14px;color:#334155;line-height:1.8">${it.noi_dung || ''}</div>
                        ${it.ghi_chu ? `<div style="font-size:12px;color:#64748b;margin-top:12px;padding-top:12px;border-top:1px dashed #e2e8f0"><i class="fa fa-sticky-note-o"></i> ${it.ghi_chu}</div>` : ''}
                    </div>
                `;
            });
            html += '</div>';
        }

        if ((d.files && d.files.length > 0) || d.file_name) {
            html += '<div style="margin-bottom:24px"><div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px"><h5 style="font-size:17px;font-weight:800;margin:0;color:#0f172a"><i class="fa fa-paperclip" style="color:var(--primary-color, #1E3A8A)"></i> File đính kèm</h5></div>';
            
            if (d.file_name) {
                const dlUrl = d.dl_url || (d.file_path ? (d.file_path.startsWith('/storage/') || d.file_path.startsWith('http') ? d.file_path : '/storage/' + d.file_path.replace(/^\//, '')) : '');
                html += `
                    <div style="margin-bottom:12px;padding:16px 18px;background:#fff;border:1px solid #e2e8f0;border-radius:18px;display:flex;align-items:center;gap:14px;box-shadow:0 10px 24px rgba(15,23,42,.04)">
                        <div style="width:46px;height:46px;background:#eef2ff;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fa fa-file-o" style="font-size:20px;color:#4f46e5"></i></div>
                        <div style="flex:1;min-width:0">
                            <div style="font-size:14px;font-weight:700;color:#0f172a;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${d.file_name}</div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px">File chính của bài tập</div>
                        </div>
                        ${dlUrl ? `<a href="${dlUrl}" class="btn btn-sm" style="background:#4f46e5;color:#fff;border-radius:10px;font-weight:700;padding:8px 16px" target="_blank" download><i class="fa fa-download"></i> Tải</a>` : ''}
                    </div>
                `;
            }

            if (d.files && d.files.length > 0) {
                d.files.forEach(f => {
                    const fallBackUrl = f.file_path ? (f.file_path.startsWith('/storage/') || f.file_path.startsWith('http') ? f.file_path : '/storage/' + f.file_path.replace(/^\//, '')) : '';
                    html += `
                        <div style="margin-bottom:12px;padding:16px 18px;background:#fff;border:1px solid #e2e8f0;border-radius:18px;display:flex;align-items:center;gap:14px;box-shadow:0 10px 24px rgba(15,23,42,.04)">
                            <div style="width:46px;height:46px;background:rgba(var(--primary-rgb, 30, 58, 138),0.06);border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fa fa-paperclip" style="font-size:20px;color:var(--primary-color, #1E3A8A)"></i></div>
                            <div style="flex:1;min-width:0">
                                <div style="font-size:14px;font-weight:700;color:#0f172a;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${f.file_path ? f.file_path.split('/').pop() : 'File'}</div>
                                ${f.ghi_chu ? `<div style="font-size:12px;color:#64748b;margin-top:3px">${f.ghi_chu}</div>` : ''}
                            </div>
                            ${fallBackUrl ? `<a href="${fallBackUrl}" class="btn btn-sm" style="background:var(--primary-color, #1E3A8A);color:#fff;border-radius:10px;font-weight:700;padding:8px 16px" target="_blank" download><i class="fa fa-download"></i> Tải</a>` : ''}
                        </div>
                    `;
                });
            }

            html += '</div>';
        }

        if (d.questions && d.questions.length > 0) {
            html += '<div style="margin-bottom:12px"><div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;flex-wrap:wrap"><h5 style="font-size:18px;font-weight:800;margin:0;color:#0f172a"><i class="fa fa-question-circle" style="color:#ea580c"></i> Câu hỏi trắc nghiệm</h5><span style="font-size:12px;font-weight:800;color:#c2410c;background:#ffedd5;padding:7px 12px;border-radius:999px">' + d.questions.length + ' câu</span></div>';
            d.questions.forEach((q, idx) => {
                html += renderBtQuestionCard(q, idx);
            });
            html += '</div>';
        }

        document.getElementById('btDetailBody').innerHTML = html;
        document.getElementById('btDetailModal').classList.add('is-visible');
    }

    function closeBtDetailModal() {
        document.getElementById('btDetailModal').classList.remove('is-visible');
    }

    function downloadFile(url) {
        const a = document.createElement('a');
        a.href = url;
        a.download = '';
        a.target = '_blank';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }

    let homeworkDeleteForm = null;

    function openHomeworkDeleteModal(form) {
        homeworkDeleteForm = form;
        const modal = document.getElementById('btDeleteModal');
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeHomeworkDeleteModal() {
        const modal = document.getElementById('btDeleteModal');
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
        homeworkDeleteForm = null;
    }

    function submitHomeworkDelete() {
        if (!homeworkDeleteForm) {
            return;
        }

        homeworkDeleteForm.submit();
    }

    document.getElementById('btDeleteCancel').addEventListener('click', closeHomeworkDeleteModal);
    document.getElementById('btDeleteConfirm').addEventListener('click', submitHomeworkDelete);
    document.getElementById('btDeleteModal').addEventListener('click', event => {
        if (event.target === event.currentTarget) {
            closeHomeworkDeleteModal();
        }
    });

    updateQuestionFilterButtons();
    syncHomeworkModeUI();

    ['quiz_total_score', 'quiz_auto_score_max', 'quiz_essay_score_max'].forEach(id => {
        const input = document.getElementById(id);

        if (!input) return;

        input.addEventListener('input', function () {
            const changedField = id === 'quiz_total_score'
                ? 'total'
                : (id === 'quiz_auto_score_max' ? 'auto' : 'essay');
            updateQuizConfigSummary(changedField);
        });
    });

    const homeworkFilterForm = document.getElementById('btFilterForm');
    const homeworkResults = document.getElementById('btResults');
    const homeworkFromDate = homeworkFilterForm.querySelector('[name="from_date"]');
    const homeworkToDate = homeworkFilterForm.querySelector('[name="to_date"]');
    const homeworkDateRangeError = document.getElementById('btDateRangeError');

    const validateHomeworkDateRange = () => {
        const hasInvalidRange = homeworkFromDate.value && homeworkToDate.value
            && homeworkFromDate.value > homeworkToDate.value;

        homeworkDateRangeError.hidden = !hasInvalidRange;
        [homeworkFromDate, homeworkToDate].forEach((input) => {
            input.closest('.center-form-date')?.classList.toggle('is-invalid', hasInvalidRange);
            input.closest('.center-form-date')?.querySelector('.center-form-date-visible')?.setAttribute('aria-invalid', String(hasInvalidRange));
        });

        return !hasInvalidRange;
    };

    const loadHomeworkResults = async (url) => {
        homeworkResults.classList.add('bt-results-loading');

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Unable to load homework results.');
            }

            const documentFragment = new DOMParser().parseFromString(await response.text(), 'text/html');
            const updatedResults = documentFragment.getElementById('btResults');

            if (!updatedResults) {
                throw new Error('Homework result section is unavailable.');
            }

            homeworkResults.innerHTML = updatedResults.innerHTML;
            window.history.pushState({}, '', url);
        } catch {
            window.location.assign(url);
        } finally {
            homeworkResults.classList.remove('bt-results-loading');
        }
    };

    const buildHomeworkFilterUrl = () => {
        const url = new URL(homeworkFilterForm.action, window.location.origin);
        const formData = new FormData(homeworkFilterForm);

        formData.forEach((value, key) => {
            if (value !== '') {
                url.searchParams.set(key, value);
            }
        });

        return url.toString();
    };

    homeworkFilterForm.addEventListener('submit', (event) => {
        event.preventDefault();

        if (!validateHomeworkDateRange()) {
            return;
        }

        loadHomeworkResults(buildHomeworkFilterUrl());
    });

    [homeworkFromDate, homeworkToDate].forEach((input) => {
        input.addEventListener('change', validateHomeworkDateRange);
    });

    homeworkFilterForm.querySelector('.center-filter-btn-reset').addEventListener('click', (event) => {
        event.preventDefault();
        homeworkFilterForm.reset();

        homeworkFilterForm.querySelectorAll('[data-center-form-select] select').forEach((select) => {
            window.CenterFormSelect.sync(select);
        });

        loadHomeworkResults(event.currentTarget.href);
    });

    document.addEventListener('click', (event) => {
        const paginationLink = event.target.closest('#btResults .center-pagination-wrapper a');

        if (!paginationLink) {
            return;
        }

        event.preventDefault();
        loadHomeworkResults(paginationLink.href);
    });

    (function() {
        if (window.BroadcastChannel) {
            const bc = new BroadcastChannel('vku_data_updates');
            bc.onmessage = function() { loadHomeworkResults(window.location.href); };
        }

        window.addEventListener('storage', function(e) {
            if (e.key === 'vku_item_updated') loadHomeworkResults(window.location.href);
        });
        window.addEventListener('focus', function() {
            const lastUpdated = localStorage.getItem('vku_item_updated');
            
            if (lastUpdated && (!window._lastHandledUpdate || parseInt(lastUpdated) > window._lastHandledUpdate)) {
                window._lastHandledUpdate = parseInt(lastUpdated);
                loadHomeworkResults(window.location.href);
            }
        });
    })();
</script>
<script src="{{ asset('js/homework-question-picker-pagination.js') }}"></script>
@endsection

@include('trungtam.partials.question_modal')

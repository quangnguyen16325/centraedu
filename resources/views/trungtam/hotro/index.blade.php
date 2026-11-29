@extends(request()->routeIs('center.gv.support.*') || request()->is('gv/center/*') ? 'trungtam.center_gv_master' : (request()->routeIs('ad.center.support.*') || request()->is('admincp/*') || session('admin_email') || session('emailadmin') || session('emailtrungtam') ? 'trungtam.center_admin_master' : 'trungtam.center_sv_master'))

@section('title', 'Danh Sách Yêu Cầu Hỗ Trợ')

@section('content')
@php
    $isAdminView = request()->routeIs('ad.center.support.*') || request()->is('admincp/*') || (bool) session('admin_email') || (bool) session('emailadmin') || (bool) session('emailtrungtam') || (bool) session('is_center_admin');
    $isTeacherView = !$isAdminView && (request()->routeIs('center.gv.support.*') || request()->is('gv/center/*'));
    $isStudentView = !$isAdminView && !$isTeacherView;

    if ($isAdminView) {
        $createRoute = route('ad.center.support.create');
        $indexRoute = route('ad.center.support.index');
        $deleteRouteName = 'ad.center.support.destroy';
    } elseif ($isTeacherView) {
        $createRoute = route('center.gv.support.create');
        $indexRoute = route('center.gv.support.index');
        $deleteRouteName = 'center.gv.support.destroy';
    } else {
        $createRoute = route('center.hv.support.create');
        $indexRoute = route('center.hv.support.index');
        $deleteRouteName = 'center.hv.support.destroy';
    }

    $currentUserEmail = session('emailtrungtam')
        ?: session('emailgv')
        ?: session('admin_email')
        ?: session('email')
        ?: session('user.email')
        ?: session('masv');

    $categoryOptions = collect($categories)->map(fn ($label, $value) => [
        'value' => $value,
        'label' => $label,
    ])->values()->all();
    $priorityOptions = collect($priorities)->map(fn ($value) => [
        'value' => $value,
        'label' => $priorityLabels[$value] ?? ucfirst($value),
    ])->values()->all();
    $statusOptions = collect($statuses)->map(fn ($value) => [
        'value' => $value,
        'label' => $statusLabels[$value] ?? ucfirst($value),
    ])->values()->all();
@endphp

<style>
    :root {
        --ht-primary: var(--primary-color, #1E3A8A);
        --ht-primary-dark: var(--primary-dark, #172554);
        --ht-primary-light: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
        --ht-primary-border: rgba(var(--primary-rgb, 30, 58, 138), 0.2);
        --ht-primary-rgb: var(--primary-rgb, 30, 58, 138);
    }

    .ht-wrapper {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #1e293b;
        padding-bottom: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .ht-results .center-data-table-wrap,
    .ht-results .center-data-table {
        background: #ffffff;
    }

    .ht-results.is-loading {
        opacity: 0.55;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }

    .ht-table-region {
        min-width: 0;
    }

    .ht-results .ht-scroll-hint {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 10px;
        border: 1px solid #dbe5f1;
        border-radius: 8px;
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .ht-header {
        background: linear-gradient(135deg, var(--ht-primary-dark) 0%, var(--ht-primary) 100%);
        border-radius: 16px;
        padding: 28px 32px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 8px 24px rgba(var(--ht-primary-rgb), 0.25);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }

    .ht-header::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -20px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ht-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 2;
    }

    .ht-header p {
        margin: 6px 0 0 0;
        color: rgba(255, 255, 255, 0.85);
        font-size: 13px;
        position: relative;
        z-index: 2;
    }

    .ht-btn-create {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 10px;
        padding: 11px 22px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        position: relative;
        z-index: 2;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .ht-btn-create:hover {
        background: rgba(255, 255, 255, 0.32);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .ht-filter-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .ht-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .ht-filter-form input, .ht-filter-form select {
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        padding: 9px 14px;
        font-size: 13px;
        outline: none;
        background-color: #f8fafc;
        transition: all 0.2s ease;
    }

    .ht-filter-form input:focus, .ht-filter-form select:focus {
        border-color: var(--ht-primary);
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(var(--ht-primary-rgb), 0.12);
    }

    .ht-btn-filter {
        background: var(--ht-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .ht-btn-filter:hover {
        background: var(--ht-primary-dark);
    }

    .ht-btn-reset {
        background: #e2e8f0;
        color: #475569;
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        text-decoration: none !important;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }

    .ht-btn-reset:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    .ht-table-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .ht-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .ht-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 12px;
        text-align: left;
        padding: 14px 16px;
        border-bottom: 1.5px solid #e2e8f0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .ht-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #1e293b;
        vertical-align: middle;
    }

    .ht-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .ht-code {
        font-family: monospace;
        font-weight: 700;
        color: var(--ht-primary-dark);
        background: var(--ht-primary-light);
        border: 1px solid var(--ht-primary-border);
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-priority-low { background: #d1fae5; color: #065f46; font-weight: 600; padding: 3px 10px; border-radius: 20px; font-size: 11px; display: inline-block; white-space: nowrap; }
    .badge-priority-medium { background: #dbeafe; color: #1e40af; font-weight: 600; padding: 3px 10px; border-radius: 20px; font-size: 11px; display: inline-block; white-space: nowrap; }
    .badge-priority-high { background: #fef3c7; color: #92400e; font-weight: 600; padding: 3px 10px; border-radius: 20px; font-size: 11px; display: inline-block; white-space: nowrap; }
    .badge-priority-urgent { background: #fee2e2; color: #991b1b; font-weight: 600; padding: 3px 10px; border-radius: 20px; font-size: 11px; display: inline-block; white-space: nowrap; }

    .badge-status-pending { background: #fef3c7; color: #92400e; font-weight: 600; padding: 4px 10px; border-radius: 6px; font-size: 11px; display: inline-block; white-space: nowrap; }
    .badge-status-processing { background: #dbeafe; color: #1e40af; font-weight: 600; padding: 4px 10px; border-radius: 6px; font-size: 11px; display: inline-block; white-space: nowrap; }
    .badge-status-resolved { background: #d1fae5; color: #065f46; font-weight: 600; padding: 4px 10px; border-radius: 6px; font-size: 11px; display: inline-block; white-space: nowrap; }
    .badge-status-rejected { background: #fee2e2; color: #991b1b; font-weight: 600; padding: 4px 10px; border-radius: 6px; font-size: 11px; display: inline-block; white-space: nowrap; }

    .ht-img-thumbnail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    .ht-img-thumbnail:hover {
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(0,0,0,0.18);
        border-color: var(--ht-primary);
    }

    .ht-action-btn-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .btn-action {
        border: none;
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .btn-action-view {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
    }

    .btn-action-view:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .btn-action-edit {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .btn-action-edit:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    .btn-action-delete {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    .ht-reason-box {
        background: #fef2f2;
        border-left: 3px solid #ef4444;
        padding: 6px 10px;
        border-radius: 5px;
        margin-top: 6px;
        font-size: 11px;
        color: #991b1b;
        word-break: break-word;
    }

    .ht-empty-state {
        text-align: center;
        padding: 48px 24px;
        color: #64748b;
    }

    .ht-empty-state i {
        font-size: 48px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .ht-faq-card {
        margin-bottom: 24px;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .ht-faq-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .ht-faq-heading h3 {
        margin: 0;
        color: #1e293b;
        font-size: 17px;
        font-weight: 800;
    }

    .ht-faq-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.5;
    }

    .ht-faq-count {
        flex: 0 0 auto;
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--ht-primary-light);
        color: var(--ht-primary-dark);
        font-size: 12px;
        font-weight: 700;
    }

    .ht-faq-heading-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ht-faq-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        padding: 0;
        border: 1px solid #dbe3ee;
        border-radius: 8px;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
    }

    .ht-faq-toggle:hover,
    .ht-faq-toggle:focus-visible {
        border-color: var(--ht-primary);
        color: var(--ht-primary);
        outline: none;
    }

    .ht-faq-toggle i {
        transition: transform 0.2s ease;
    }

    .ht-faq-toggle[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    .ht-faq-search {
        position: relative;
        margin-bottom: 18px;
    }

    .ht-faq-search i {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .ht-faq-search input {
        width: 100%;
        padding: 10px 14px 10px 36px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        color: #1e293b;
        font-size: 13px;
    }

    .ht-faq-search input:focus {
        outline: none;
        border-color: var(--ht-primary);
        box-shadow: 0 0 0 3px rgba(var(--ht-primary-rgb), 0.1);
    }

    .ht-faq-group + .ht-faq-group {
        margin-top: 18px;
    }

    .ht-faq-group-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 10px;
        color: #334155;
        font-size: 14px;
        font-weight: 800;
    }

    .ht-faq-group-title i {
        color: var(--ht-primary);
    }

    .ht-faq-group-description {
        margin: -5px 0 10px;
        color: #64748b;
        font-size: 12px;
    }

    .ht-faq-item {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
    }

    .ht-faq-item + .ht-faq-item {
        margin-top: 8px;
    }

    .ht-faq-item summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 12px 14px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .ht-faq-item summary::-webkit-details-marker {
        display: none;
    }

    .ht-faq-item summary::after {
        content: '\f078';
        color: #94a3b8;
        font-family: FontAwesome;
        font-size: 11px;
        transition: transform 0.2s ease;
    }

    .ht-faq-item[open] summary {
        background: #f8fafc;
    }

    .ht-faq-item[open] summary::after {
        transform: rotate(180deg);
    }

    .ht-faq-answer {
        padding: 0 14px 14px;
        color: #475569;
        font-size: 13px;
        line-height: 1.65;
        word-break: break-word;
    }

    .ht-faq-no-results {
        display: none;
        padding: 12px;
        border-radius: 9px;
        background: #f8fafc;
        color: #64748b;
        font-size: 13px;
        text-align: center;
    }

    .ht-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 10050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .ht-modal-overlay.is-open {
        display: flex;
    }

    .ht-modal-card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: none;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.35);
        max-width: 580px;
        width: 100%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        animation: htModalPop 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .ht-modal-card-lg {
        max-width: 720px;
    }

    @keyframes htModalPop {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .ht-modal-close {
        position: absolute;
        right: 18px;
        top: 18px;
        width: 32px;
        height: 32px;
        background: rgba(255, 255, 255, 0.25) !important;
        border: none !important;
        border-radius: 50% !important;
        color: #ffffff !important;
        font-size: 22px !important;
        line-height: 1 !important;
        text-align: center;
        cursor: pointer;
        opacity: 1 !important;
        transition: all 0.2s ease;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        outline: none !important;
    }

    .ht-modal-close:hover {
        background: rgba(255, 255, 255, 0.4) !important;
        transform: scale(1.08);
    }

    #lightboxModal .ht-modal-close {
        background: #ffffff !important;
        border: 1px solid #dbe5f1 !important;
        color: var(--ht-primary-dark) !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.28);
    }

    #lightboxModal .ht-modal-close i {
        font-size: 16px;
        line-height: 1;
    }

    #lightboxModal .ht-modal-close:hover,
    #lightboxModal .ht-modal-close:focus-visible {
        background: #f8eeee !important;
        color: var(--ht-primary) !important;
    }

    .ht-modal-header {
        background: linear-gradient(135deg, var(--ht-primary-dark) 0%, var(--ht-primary) 100%) !important;
        color: #ffffff !important;
        padding: 20px 24px !important;
        position: relative !important;
    }

    .ht-btn-submit-modal {
        background: linear-gradient(135deg, var(--ht-primary) 0%, var(--ht-primary-dark) 100%) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 9px 22px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        box-shadow: 0 4px 12px rgba(var(--ht-primary-rgb), 0.35) !important;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .ht-btn-submit-modal:hover {
        transform: translateY(-1px);
    }

    .ht-pagination-container {
        padding: 16px 24px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .ht-pagination-info {
        font-size: 13px;
        color: #475569;
        font-weight: 600;
    }

    .ht-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
    }

    .ht-page-btn {
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none !important;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .ht-page-btn:hover {
        border-color: var(--ht-primary);
        color: var(--ht-primary-dark);
        background: var(--ht-primary-light);
    }

    .ht-page-btn.active {
        background: linear-gradient(135deg, var(--ht-primary-dark) 0%, var(--ht-primary) 100%);
        border-color: var(--ht-primary-dark);
        color: #ffffff !important;
    }

    .ht-page-btn.disabled {
        color: #cbd5e1;
        background: #f8fafc;
        border-color: #e2e8f0;
        pointer-events: none;
    }

    .ht-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 18px;
    }

    .ht-detail-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
    }

    .ht-detail-item label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 2px;
    }

    .ht-detail-item div {
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }

    #detailModal .ht-modal-card,
    #statusModal .ht-modal-card {
        display: block;
        max-height: min(740px, calc(100vh - 40px));
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    #detailModal .ht-modal-card::-webkit-scrollbar,
    #statusModal .ht-modal-card::-webkit-scrollbar {
        display: none;
    }

    #detailModal .ht-modal-header,
    #statusModal .ht-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 24px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #e9eef5;
        color: #1e293b !important;
    }

    #detailModal .ht-modal-title i,
    #statusModal .ht-modal-title i {
        color: var(--ht-primary);
    }

    #detailModal .ht-modal-close,
    #statusModal .ht-modal-close {
        position: static;
        flex: 0 0 32px;
        background: #f8fafc !important;
        color: #64748b !important;
        font-size: 20px !important;
    }

    #detailModal .ht-modal-close:hover,
    #statusModal .ht-modal-close:hover {
        background: #e2e8f0 !important;
        color: #1e293b !important;
    }

    .ht-modal-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: inherit;
        font-size: 18px;
        font-weight: 800;
    }

    .ht-modal-title i {
        color: inherit;
        font-size: 17px;
    }

    .ht-modal-subtitle {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .ht-modal-body {
        padding: 22px 24px;
        background: #ffffff;
    }

    .ht-modal-field {
        margin-bottom: 18px;
    }

    .ht-modal-field-label {
        display: block;
        margin-bottom: 7px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .ht-modal-readonly {
        padding: 11px 13px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #f8fafc;
        color: #1e293b;
        font-size: 13px;
        line-height: 1.55;
        white-space: pre-line;
        word-break: break-word;
    }

    #detailModal .ht-detail-item {
        background: #f8fafc;
        border-color: #dbe3ee;
    }

    .ht-detail-item--wide {
        grid-column: span 2;
    }

    .ht-modal-summary {
        padding: 12px 14px;
        margin-bottom: 20px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #f8fafc;
    }

    .ht-modal-summary .ht-modal-field:last-child {
        margin-bottom: 0;
    }

    #statusUpdateForm::after {
        display: none;
        content: none;
    }

    #statusModal .center-form-select__button,
    #statusModal .ht-modal-textarea {
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #1e293b;
        font-size: 13px;
    }

    #statusModal .ht-modal-textarea {
        width: 100%;
        min-height: 92px;
        padding: 10px 13px;
        resize: vertical;
    }

    #statusModal .ht-modal-textarea:focus {
        outline: 0;
        border-color: var(--ht-primary) !important;
        box-shadow: 0 0 0 3px rgba(var(--ht-primary-rgb), 0.12);
    }

    .ht-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 24px 22px;
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .ht-modal-cancel,
    .ht-modal-footer .ht-btn-submit-modal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        margin: 0;
        padding: 0 16px !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .ht-modal-cancel {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
    }

    .ht-modal-cancel:hover {
        background: #f8fafc;
    }

    .ht-modal-footer .ht-btn-submit-modal {
        background: var(--ht-primary) !important;
    }

    @media (max-width: 600px) {
        .ht-detail-grid {
            grid-template-columns: 1fr;
        }

        .ht-detail-item--wide {
            grid-column: auto;
        }

        .ht-modal-overlay {
            padding: 12px;
        }
    }

    .ht-lightbox-img {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }
</style>

<div class="ht-wrapper">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" style="border-radius: 12px; margin-bottom: 20px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" style="border-radius: 12px; margin-bottom: 20px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <x-center.page-header
        title="Yêu cầu hỗ trợ"
        description="Theo dõi và gửi yêu cầu đến bộ phận kỹ thuật, chăm sóc học viên."
        icon="fa-life-ring"
        :badge="$requests->total() . ' yêu cầu'"
    >
        <x-slot:actions>
            @if(request()->routeIs('ad.center.support.*') && !session('is_trial_report_viewer'))
                <button type="button" class="center-page-header-btn" onclick="document.getElementById('supportCategoryDialog').showModal()">
                    <i class="fa fa-sliders" aria-hidden="true"></i>
                    <span>Cấu hình danh mục</span>
                </button>
            @endif
            <a href="{{ $createRoute }}" class="center-page-header-btn">
                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                <span>{{ $isAdminView ? 'Tạo ticket hỗ trợ' : 'Gửi yêu cầu mới' }}</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    @if($isStudentView)
        <section class="ht-faq-card" aria-labelledby="faq-title">
            <div class="ht-faq-heading">
                <div>
                    <h3 id="faq-title"><i class="fa fa-question-circle" aria-hidden="true"></i> Câu hỏi thường gặp</h3>
                    <p>Tra cứu nhanh hướng dẫn chung và nội dung liên quan đến các chương trình bạn đang học.</p>
                </div>
                <div class="ht-faq-heading-actions">
                    <span class="ht-faq-count">{{ $faqCount ?? 0 }} câu hỏi</span>
                    <button id="faq-toggle" class="ht-faq-toggle" type="button" aria-expanded="true" aria-controls="faq-body" title="Thu gọn câu hỏi thường gặp">
                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div id="faq-body">
                @if(!empty($faqGroups))
                    <div class="ht-faq-search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input id="faq-search" type="search" placeholder="Tìm câu hỏi hoặc nội dung cần hỗ trợ..." autocomplete="off">
                    </div>

                    <div id="faq-groups">
                        @foreach($faqGroups as $group)
                            <section class="ht-faq-group" data-faq-group>
                                <h4 class="ht-faq-group-title"><i class="fa fa-bookmark-o" aria-hidden="true"></i> {{ $group['title'] }}</h4>
                                <p class="ht-faq-group-description">{{ $group['description'] }}</p>
                                @foreach($group['items'] as $item)
                                    <details class="ht-faq-item" data-faq-item data-search-text="{{ $item['searchText'] }}">
                                        <summary>{{ $item['question'] }}</summary>
                                        <div class="ht-faq-answer">{!! $item['answerHtml'] !!}</div>
                                    </details>
                                @endforeach
                            </section>
                        @endforeach
                    </div>
                    <p id="faq-no-results" class="ht-faq-no-results">Không tìm thấy câu hỏi phù hợp. Bạn có thể gửi yêu cầu mới để được hỗ trợ.</p>
                @else
                    <div class="ht-faq-no-results" style="display:block;">Chưa có câu hỏi thường gặp phù hợp với các chương trình bạn đang học.</div>
                @endif
            </div>
        </section>
    @endif

    <x-center.filter-bar
        id="support-filter-form"
        :action="$indexRoute"
        title="Bộ lọc yêu cầu"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tìm mã yêu cầu, tiêu đề hoặc người gửi..."
        :reset-url="$indexRoute"
    >
        <x-slot:fields>
            <x-center.form-select
                id="support-category-filter"
                name="category"
                label="Danh mục"
                placeholder="Tất cả danh mục"
                :options="$categoryOptions"
                :selected="$filters['category'] ?? ''"
            />
            @if($isAdminView)
                <x-center.form-select
                    id="support-priority-filter"
                    name="priority"
                    label="Độ ưu tiên"
                    placeholder="Tất cả độ ưu tiên"
                    :options="$priorityOptions"
                    :selected="$filters['priority'] ?? ''"
                />
            @endif
            <x-center.form-select
                id="support-status-filter"
                name="status"
                label="Trạng thái"
                placeholder="Tất cả trạng thái"
                :options="$statusOptions"
                :selected="$filters['status'] ?? ''"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="ht-results" id="support-results">
        @if($requests->count() > 0)
            <div class="ht-table-region">
                <div class="ht-scroll-hint center-data-table-scroll-hint" aria-hidden="true">
                    <i class="fa fa-arrows-h" aria-hidden="true"></i>
                    <span>Cuộn ngang để xem toàn bộ thông tin bảng</span>
                </div>
                <x-center.data-table
                    min-width="1180"
                    layout="auto"
                    label="Danh sách yêu cầu hỗ trợ"
                    table-class="support-request-table"
                >
                    <x-slot:head>
                        <tr>
                            <th style="width: 110px;">Mã Yêu Cầu</th>
                            <th style="width: 260px;">Tiêu Đề & Nội Dung</th>
                            <th style="width: 85px; text-align: center;">Hình Ảnh</th>
                            <th style="width: 130px;">Danh Mục</th>
                            @if($isAdminView)
                                <th style="width: 95px;">Độ Ưu Tiên</th>
                            @endif
                            <th style="width: 95px;">Trạng Thái</th>
                            <th style="width: 130px;">Người Gửi</th>
                            <th style="width: 110px;">Thời Gian</th>
                            <th style="width: 110px; text-align: center;">Thao Tác</th>
                        </tr>
                    </x-slot:head>
                        @foreach($requests as $req)
                            @php
                                $firstImg = null;

                                if (!empty($req->attachments)) {
                                    foreach ($req->attachments as $att) {
                                        $ext = strtolower(pathinfo($att['original_name'] ?? $att['file_name'] ?? '', PATHINFO_EXTENSION));
                                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) || !empty($att['url'])) {
                                            $firstImg = !empty($att['url']) ? $att['url'] : asset($att['path']);
                                            break;
                                        }
                                    }
                                }

                                $canDelete = $isAdminView;
                            @endphp
                            <tr>
                                <td>
                                    <span class="ht-code">{{ $req->ticket_code ?: ('HT-' . $req->id) }}</span>
                                </td>
                                <td>
                                    <div style="font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 4px; word-break: break-word;">
                                        {{ $req->title }}
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word;">
                                        {{ $req->description }}
                                    </div>
                                    @if($req->status === 'rejected' && !empty($req->response_note))
                                        <div class="ht-reason-box">
                                            <strong><i class="fa fa-exclamation-triangle"></i> Lý do không xử lý:</strong> {{ $req->response_note }}
                                        </div>
                                    @elseif(!empty($req->response_note))
                                        <div style="background: #f0fdf4; border-left: 3px solid #16a34a; padding: 4px 8px; border-radius: 5px; margin-top: 5px; font-size: 11px; color: #15803d; word-break: break-word;">
                                            <strong>Ghi chú xử lý:</strong> {{ $req->response_note }}
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    @if($firstImg)
                                        <img src="{{ $firstImg }}" alt="Ảnh đính kèm" class="ht-img-thumbnail" onclick="openLightbox('{{ $firstImg }}')" title="Nhấp để xem ảnh phóng to" />
                                    @else
                                        <span style="font-size: 11px; color: #94a3b8;">Không có</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size: 12px; font-weight: 500; color: #334155;">
                                        {{ $req->category_label }}
                                    </span>
                                </td>
                                @if($isAdminView)
                                    <td>
                                        <span class="{{ $req->priority_badge }}">
                                            {{ $req->priority_label }}
                                        </span>
                                    </td>
                                @endif
                                <td>
                                    <span class="{{ $req->status_badge }}">
                                        {{ $req->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 600; color: #334155; word-break: break-word;">
                                        {{ $req->requester_name ?: ($req->created_by_name ?: 'Người dùng') }}
                                    </div>
                                    <small style="color: #94a3b8; font-size: 11px; word-break: break-all;">{{ $req->requester_email ?: ($req->requester_phone ?: ($req->source_channel ? 'Chưa có liên hệ' : $req->created_by)) }}</small>
                                </td>
                                <td>
                                    <span style="font-size: 12px; color: #64748b; white-space: nowrap;">
                                        {{ $req->created_at_display }}
                                    </span>
                                </td>
                                <td>
                                    <div class="ht-action-btn-group" style="justify-content: center;">
                                        <button type="button"
                                                class="btn-action btn-action-view"
                                                onclick="openDetailModal({{ json_encode($req) }})"
                                                title="Xem chi tiết">
                                            <i class="fa fa-eye"></i> Xem
                                        </button>

                                        @if($isAdminView)
                                            <!-- Nút Cập nhật yêu cầu hỗ trợ (Admin) -->
                                            <button type="button"
                                                    class="btn-action btn-action-edit"
                                                    onclick="openStatusModal({{ $req->id }}, '{{ $req->status }}', '{{ $req->priority }}', '{{ addslashes($req->response_note ?? '') }}', '{{ addslashes($req->ticket_code ?: ('HT-' . $req->id)) }}', '{{ addslashes($req->title) }}', '{{ addslashes($req->description) }}')"
                                                    title="Sửa yêu cầu hỗ trợ">
                                                <i class="fa fa-pencil"></i> Sửa
                                            </button>
                                        @endif

                                        @if($canDelete)
                                            <button type="button"
                                                    class="btn-action btn-action-delete"
                                                    onclick="openDeleteModal('{{ route($deleteRouteName, $req->id) }}', '{{ addslashes($req->ticket_code ?: ('HT-' . $req->id)) }}', '{{ addslashes($req->title) }}')"
                                                    title="Xóa yêu cầu">
                                                <i class="fa fa-trash"></i> Xóa
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                </x-center.data-table>
            </div>

            <x-center.pagination :paginator="$requests" :query="request()->query()" item-label="yêu cầu hỗ trợ" />
        @else
            <x-center.empty-state
                id="support-empty-state"
                icon="fa-inbox"
                title="Chưa có yêu cầu hỗ trợ nào"
                description="Hãy tạo yêu cầu mới khi bạn cần trợ giúp từ đội ngũ kỹ thuật hoặc chăm sóc học viên."
                style="display: block; margin: 0; border: 0; box-shadow: none;"
            />
        @endif
    </div>
</div>

@if(request()->routeIs('ad.center.support.*') && !session('is_trial_report_viewer'))
<dialog id="supportCategoryDialog" class="support-category-dialog" aria-labelledby="supportCategoryTitle" aria-describedby="supportCategoryDescription">
    <form method="POST" action="{{ route('ad.center.support.categories') }}">
        @csrf
        <header class="support-category-header">
            <span class="support-category-icon" aria-hidden="true"><i class="fa fa-sliders"></i></span>
            <div>
                <h2 id="supportCategoryTitle">Danh mục hỗ trợ</h2>
                <p id="supportCategoryDescription">Chọn các mục được hiển thị khi tạo yêu cầu mới.</p>
            </div>
            <button type="button" class="support-category-close" onclick="document.getElementById('supportCategoryDialog').close()" aria-label="Đóng">&times;</button>
        </header>
        <div class="support-category-body">
            <div class="support-category-caption"><span>Danh mục có sẵn</span><span>Hiển thị</span></div>
            <div class="support-category-list">
                @foreach($categories as $key => $label)
                    <label class="support-category-option">
                        <span>{{ $label }}</span>
                        <input type="checkbox" name="enabled_categories[]" value="{{ $key }}" @checked(in_array($key, $enabledCategoryKeys, true))>
                        <span class="support-category-switch" aria-hidden="true"></span>
                    </label>
                @endforeach
            </div>
            <p class="support-category-note"><i class="fa fa-info-circle" aria-hidden="true"></i><span>Áp dụng cho web và ứng dụng. Tắt danh mục không làm thay đổi yêu cầu cũ. Nếu tắt tất cả, người dùng vẫn gửi được yêu cầu không chọn danh mục.</span></p>
        </div>
        <div class="support-category-footer">
            <button type="button" class="support-category-cancel" onclick="document.getElementById('supportCategoryDialog').close()">Hủy</button>
            <button type="submit" class="support-category-save"><i class="fa fa-check" aria-hidden="true"></i> Lưu cấu hình</button>
        </div>
    </form>
</dialog>
<style>
    .support-category-dialog { width: min(520px, calc(100% - 28px)); max-height: calc(100dvh - 32px); padding: 0; border: 1px solid #e2e8f0; border-radius: 18px; color: #1e293b; background: #fff; box-shadow: 0 24px 80px rgba(15,23,42,.2); font-family: Inter, sans-serif; overflow: hidden; }
    .support-category-dialog::backdrop { background: rgba(15,23,42,.46); }
    .support-category-dialog form { display: flex; flex-direction: column; max-height: calc(100dvh - 34px); margin: 0; }
    .support-category-header { display: flex; align-items: flex-start; gap: 12px; padding: 22px; border-bottom: 1px solid #edf1f5; }
    .support-category-icon { display: grid; place-items: center; flex: 0 0 40px; height: 40px; border-radius: 12px; background: #faf0f1; color: var(--primary-color, #1E3A8A); font-size: 18px; }
    .support-category-header h2 { margin: 0 0 5px; font-size: 17px; font-weight: 700; line-height: 1.4; }
    .support-category-header p { margin: 0; color: #64748b; font-size: 13px; line-height: 1.5; }
    .support-category-close { flex: 0 0 32px; height: 32px; margin: -4px -6px 0 auto; border: 0; border-radius: 9px; color: #64748b; background: #f5f7fa; font-size: 24px; line-height: 1; }
    .support-category-body { min-height: 0; padding: 18px 22px; overflow-y: auto; overscroll-behavior: contain; scrollbar-width: none; }
    .support-category-body::-webkit-scrollbar { display: none; }
    .support-category-header, .support-category-footer { flex-shrink: 0; }
    .support-category-header > div { min-width: 0; overflow-wrap: anywhere; }
    .support-category-caption { display: flex; justify-content: space-between; margin-bottom: 10px; color: #64748b; font-size: 12px; font-weight: 600; }
    .support-category-list { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
    .support-category-option { position: relative; display: flex; align-items: center; gap: 14px; min-height: 56px; margin: 0; padding: 12px 14px; cursor: pointer; font-size: 13px; font-weight: 500; }
    .support-category-option > span:first-child { flex: 1; min-width: 0; overflow-wrap: anywhere; line-height: 1.5; }
    .support-category-option + .support-category-option { border-top: 1px solid #edf1f5; }
    .support-category-option:hover { background: #f8fafc; }
    .support-category-option input { position: absolute; right: 14px; width: 38px; height: 22px; opacity: 0; }
    .support-category-switch { position: relative; flex: 0 0 38px; height: 22px; margin-left: auto; border-radius: 999px; background: #cbd5e1; }
    .support-category-switch::after { content: ''; position: absolute; left: 3px; top: 3px; width: 16px; height: 16px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(15,23,42,.15); }
    .support-category-option input:checked + .support-category-switch { background: var(--primary-color, #1E3A8A); }
    .support-category-option input:checked + .support-category-switch::after { transform: translateX(16px); }
    .support-category-option input:focus-visible + .support-category-switch, .support-category-dialog button:focus-visible { outline: 3px solid #c8949b; outline-offset: 3px; }
    .support-category-note { display: flex; align-items: flex-start; gap: 8px; margin: 14px 0 0; padding: 11px 12px; border-radius: 10px; background: #f5f7fa; color: #64748b; font-size: 12px; line-height: 1.6; }
    .support-category-note i { margin-top: 3px; }
    .support-category-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #edf1f5; }
    .support-category-footer button { min-height: 40px; padding: 9px 16px; border: 1px solid #dce3ec; border-radius: 10px; font: 600 13px/1.5 Inter, sans-serif; cursor: pointer; }
    .support-category-cancel { background: #fff; color: #475569; }
    .support-category-footer .support-category-save { border-color: var(--primary-color, #1E3A8A); background: var(--primary-color, #1E3A8A); color: #fff; }
    @media (max-width: 480px) {
        .support-category-header { padding: 18px 16px; gap: 10px; }
        .support-category-body { padding: 16px; }
        .support-category-footer { padding: 14px 16px; }
        .support-category-footer button { flex: 1; min-height: 44px; }
    }
</style>
@endif

<div class="ht-modal-overlay" id="detailModal" onclick="closeDetailModalOnOverlay(event)">
    <div class="ht-modal-card ht-modal-card-lg" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle" onclick="event.stopPropagation()">
        <div class="ht-modal-header">
            <div>
                <h4 class="ht-modal-title" id="detailModalTitle"><i class="fa fa-info-circle" aria-hidden="true"></i> Chi tiết yêu cầu hỗ trợ</h4>
                <span id="detailTicketCode" class="ht-modal-subtitle">Mã: HT-000</span>
            </div>
            <button type="button" class="ht-modal-close" onclick="closeDetailModal()" aria-label="Đóng">&times;</button>
        </div>

        <div class="ht-modal-body">
            <div class="ht-detail-grid">
                <div class="ht-detail-item">
                    <label>Danh mục</label>
                    <div id="detailCategory">-</div>
                </div>
                @if($isAdminView)
                    <div class="ht-detail-item">
                        <label>Độ ưu tiên</label>
                        <div id="detailPriority">-</div>
                    </div>
                @endif
                <div class="ht-detail-item">
                    <label>Trạng thái</label>
                    <div id="detailStatus">-</div>
                </div>
                <div class="ht-detail-item">
                    <label>Thời gian gửi</label>
                    <div id="detailCreatedAt">-</div>
                </div>
                <div class="ht-detail-item ht-detail-item--wide">
                    <label>Người cần hỗ trợ</label>
                    <div id="detailSender">-</div>
                </div>
                <div class="ht-detail-item">
                    <label>Kênh tiếp nhận</label>
                    <div id="detailSourceChannel">-</div>
                </div>
                <div class="ht-detail-item">
                    <label>Người nhập ticket</label>
                    <div id="detailCreatedBy">-</div>
                </div>
            </div>

            <div class="ht-modal-field">
                <label class="ht-modal-field-label">Tiêu đề yêu cầu</label>
                <div id="detailTitle" class="ht-modal-readonly">-</div>
            </div>

            <div class="ht-modal-field">
                <label class="ht-modal-field-label">Nội dung mô tả</label>
                <div id="detailDescription" class="ht-modal-readonly">-</div>
            </div>

            <div id="detailAttachmentSection" class="ht-modal-field" style="display: none;">
                <label class="ht-modal-field-label">Hình ảnh đính kèm</label>
                <div style="background: #0f172a; padding: 12px; border-radius: 10px; text-align: center;">
                    <img id="detailImgPreview" src="" alt="Ảnh đính kèm" style="max-height: 350px; max-width: 100%; object-fit: contain; border-radius: 8px; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,0.3);" onclick="openLightbox(this.src)" title="Nhấp để phóng to" />
                </div>
            </div>

            <div id="detailResponseSection" style="display: none;">
                <label class="ht-modal-field-label">Phản hồi từ ban quản trị</label>
                <div id="detailResponseNote" style="font-size: 13px; padding: 12px 14px; border-radius: 10px; line-height: 1.5; word-break: break-word;">-</div>
            </div>
        </div>

        <div class="ht-modal-footer">
            <div id="detailModalActionLeft"></div>
            <button type="button" class="ht-modal-cancel" onclick="closeDetailModal()">Đóng</button>
        </div>
    </div>
</div>

@if($isAdminView)
<div class="ht-modal-overlay" id="statusModal" onclick="closeStatusModalOnOverlay(event)">
    <div class="ht-modal-card" role="dialog" aria-modal="true" aria-labelledby="statusModalTitle" onclick="event.stopPropagation()">
        <div class="ht-modal-header">
            <div>
                <h4 class="ht-modal-title" id="statusModalTitle"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Cập nhật yêu cầu hỗ trợ</h4>
                <span id="modalTicketCodeBadge" class="ht-modal-subtitle">Mã yêu cầu: HT-000</span>
            </div>
            <button type="button" class="ht-modal-close" onclick="closeStatusModal()" aria-label="Đóng">&times;</button>
        </div>

        <form id="statusUpdateForm" method="POST" action="">
            @csrf
            <div class="ht-modal-body">
                <div class="ht-modal-summary">
                    <div class="ht-modal-field">
                        <span class="ht-modal-field-label">Tiêu đề yêu cầu</span>
                        <div id="modalTicketTitle">-</div>
                    </div>
                    <div class="ht-modal-field">
                        <span class="ht-modal-field-label">Nội dung yêu cầu</span>
                        <div id="modalTicketDescription">-</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="ht-modal-field">
                            <x-center.form-select
                                id="modalStatusSelect"
                                name="status"
                                label="Trạng thái xử lý *"
                                :options="$statusOptions"
                                :show-placeholder="false"
                                :required="true"
                            />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="ht-modal-field">
                            <x-center.form-select
                                id="modalPrioritySelect"
                                name="priority"
                                label="Mức độ ưu tiên"
                                :options="$priorityOptions"
                                :show-placeholder="false"
                            />
                        </div>
                    </div>
                </div>

                <div class="ht-modal-field" id="reasonGroup" style="margin-bottom: 0;">
                    <label class="ht-modal-field-label" for="modalResponseNote">
                        Ghi chú phản hồi <span id="reasonRequiredStar" style="color:#ef4444; font-size: 12px; font-weight: 600; display:none;">* (Bắt buộc khi Không xử lý)</span>
                    </label>
                    <textarea name="response_note"
                              id="modalResponseNote"
                              rows="3"
                              class="ht-modal-textarea"
                              placeholder="Nhập ghi chú phản hồi hoặc lý do..."></textarea>
                </div>
            </div>

            <div class="ht-modal-footer">
                <button type="button" class="ht-modal-cancel" onclick="closeStatusModal()">Hủy</button>
                <button type="submit" class="ht-btn-submit-modal">
                    <i class="fa fa-save"></i> Lưu cập nhật
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="ht-modal-overlay" id="deleteConfirmModal" onclick="closeDeleteConfirmModalOnOverlay(event)" style="z-index: 10060;">
    <div class="ht-modal-card" onclick="event.stopPropagation()" style="max-width: 440px;">
        <div class="ht-modal-header" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%) !important;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #ffffff;">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h4 style="font-weight: 700; font-size: 16px; margin: 0; color: #ffffff;">Xác Nhận Xóa Yêu Cầu</h4>
                    <span id="deleteModalTicketCode" style="font-size: 12px; color: rgba(255, 255, 255, 0.9); display: inline-block; margin-top: 2px;">Mã yêu cầu: HT-000</span>
                </div>
            </div>
            <button type="button" class="ht-modal-close" onclick="closeDeleteConfirmModal()" aria-label="Đóng">&times;</button>
        </div>

        <div style="padding: 24px; background: #ffffff; text-align: center;">
            <p style="font-size: 14px; color: #334155; margin: 0; font-weight: 500;">Bạn có chắc chắn muốn xóa yêu cầu hỗ trợ này không?</p>
        </div>

        <form id="deleteConfirmForm" method="POST" action="">
            @csrf
            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" class="btn" onclick="closeDeleteConfirmModal()" style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 18px; font-weight: 600; font-size: 13px;">Hủy</button>
                <button type="submit" style="background: #dc2626; color: #ffffff; border: none; border-radius: 8px; padding: 9px 20px; font-weight: 700; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-trash"></i> Xác nhận xóa
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Phóng To Ảnh (Lightbox) -->
<div class="ht-modal-overlay" id="lightboxModal" onclick="closeLightbox()" style="z-index: 10070;">
    <div style="position: relative; max-width: 90vw; max-height: 90vh;" onclick="event.stopPropagation()">
        <button type="button" class="ht-modal-close" onclick="closeLightbox()" aria-label="Đóng" style="top: -16px; right: -16px;"><i class="fa fa-times" aria-hidden="true"></i></button>
        <img id="lightboxImg" src="" alt="Ảnh đính kèm" class="ht-lightbox-img" />
    </div>
</div>

<script>
    (() => {
        const filterForm = document.getElementById('support-filter-form');
        const searchInput = filterForm?.querySelector('input[name="search"]');
        let activeRequest;

        function updateScrollHint(root = document) {
            const region = root.querySelector?.('.ht-table-region');
            const tableWrap = region?.querySelector('.center-data-table-wrap');
            const hint = region?.querySelector('.ht-scroll-hint');

            if (!tableWrap || !hint) {
                return;
            }

            hint.style.display = tableWrap.scrollWidth > tableWrap.clientWidth + 1 ? 'flex' : 'none';
        }

        async function loadSupportResults(targetUrl) {
            if (!filterForm) {
                return;
            }

            const requestUrl = targetUrl
                ? new URL(targetUrl, window.location.origin)
                : new URL(filterForm.action, window.location.origin);

            if (!targetUrl) {
                new FormData(filterForm).forEach((value, key) => {
                    const normalizedValue = String(value).trim();

                    if (normalizedValue) {
                        requestUrl.searchParams.set(key, normalizedValue);
                    }
                });
            }

            activeRequest?.abort();
            activeRequest = new AbortController();

            const currentResults = document.getElementById('support-results');
            currentResults?.classList.add('is-loading');

            try {
                const response = await fetch(requestUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                    signal: activeRequest.signal,
                });

                if (!response.ok) {
                    throw new Error('Unable to filter support requests.');
                }

                const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
                const nextResults = responseDocument.getElementById('support-results');
                const results = document.getElementById('support-results');

                if (!results || !nextResults) {
                    throw new Error('Support-request results are unavailable.');
                }

                results.replaceWith(nextResults);
                window.history.replaceState({}, '', response.url || requestUrl);
                updateScrollHint(nextResults);
                window.setTimeout(() => updateScrollHint(nextResults), 100);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                window.location.assign(requestUrl);
            } finally {
                document.getElementById('support-results')?.classList.remove('is-loading');
            }
        }

        filterForm?.addEventListener('submit', event => {
            event.preventDefault();
            loadSupportResults();
        });

        document.addEventListener('click', event => {
            const paginationLink = event.target.closest('#support-results .center-pagination a');
            const resetLink = event.target.closest('#support-filter-form .center-filter-btn-reset');
            const targetLink = paginationLink || resetLink;

            if (!targetLink) {
                return;
            }

            event.preventDefault();

            if (resetLink) {
                filterForm.reset();
                filterForm.querySelectorAll('select').forEach(select => window.CenterFormSelect?.sync(select));

                if (searchInput) {
                    searchInput.value = '';
                }
            }

            loadSupportResults(targetLink.href);
        });

        document.addEventListener('DOMContentLoaded', () => updateScrollHint());
        window.addEventListener('resize', () => updateScrollHint(), { passive: true });
    })();

    function openDetailModal(req) {
        if (!req) return;

        document.getElementById('detailTicketCode').textContent = 'Mã yêu cầu: ' + (req.ticket_code || ('HT-' + req.id));
        document.getElementById('detailTitle').textContent = req.title || '-';
        document.getElementById('detailCategory').textContent = req.category_label || '-';
        const detailPriority = document.getElementById('detailPriority');

        if (detailPriority) {
            detailPriority.innerHTML = `<span class="${req.priority_badge || ''}">${req.priority_label || '-'}</span>`;
        }
        document.getElementById('detailStatus').innerHTML = `<span class="${req.status_badge || ''}">${req.status_label || '-'}</span>`;
        document.getElementById('detailCreatedAt').textContent = req.created_at_display || '-';
        const requesterContact = [req.requester_email, req.requester_phone].filter(Boolean).join(' · ');
        document.getElementById('detailSender').textContent = (req.requester_name || req.created_by_name || 'Người dùng') + (requesterContact ? ' (' + requesterContact + ')' : '');
        document.getElementById('detailSourceChannel').textContent = ({website: 'Website', zalo: 'Zalo', email: 'Email', phone: 'Điện thoại', other: 'Khác'})[req.source_channel] || '-';
        document.getElementById('detailCreatedBy').textContent = (req.created_by_name || 'Người dùng') + ' (' + (req.created_by || '-') + ')';
        document.getElementById('detailDescription').textContent = req.description || '-';

        const attachmentSec = document.getElementById('detailAttachmentSection');
        const imgPreview = document.getElementById('detailImgPreview');
        let imgUrl = null;

        if (req.attachments && req.attachments.length) {
            for (let i = 0; i < req.attachments.length; i++) {
                const att = req.attachments[i];

                if (att.url || att.path) {
                    imgUrl = att.url || ('/' + att.path);

                    break;
                }
            }
        }

        if (imgUrl) {
            imgPreview.src = imgUrl;
            attachmentSec.style.display = 'block';
        } else {
            attachmentSec.style.display = 'none';
        }

        const responseSec = document.getElementById('detailResponseSection');
        const responseNoteEl = document.getElementById('detailResponseNote');

        if (req.response_note) {
            responseSec.style.display = 'block';
            let noteHtml = '<div><strong>' + (req.resolved_by ? ('Bởi: ' + req.resolved_by + ' ') : '') + (req.resolved_at_display ? ('(' + req.resolved_at_display + ')') : '') + '</strong></div>';
            noteHtml += '<div style="margin-top: 4px;">' + escapeHtml(req.response_note) + '</div>';

            if (req.status === 'rejected') {
                responseNoteEl.style.background = '#fef2f2';
                responseNoteEl.style.borderLeft = '4px solid #ef4444';
                responseNoteEl.style.color = '#991b1b';
            } else {
                responseNoteEl.style.background = '#f0fdf4';
                responseNoteEl.style.borderLeft = '4px solid #16a34a';
                responseNoteEl.style.color = '#15803d';
            }
            responseNoteEl.innerHTML = noteHtml;
        } else {
            responseSec.style.display = 'none';
        }

        const modalEl = document.getElementById('detailModal');

        if (modalEl) {
            modalEl.classList.add('is-open');
        }
    }

    function closeDetailModal() {
        const modalEl = document.getElementById('detailModal');

        if (modalEl) {
            modalEl.classList.remove('is-open');
        }
    }

    function closeDetailModalOnOverlay(e) {
        if (e.target.id === 'detailModal') {
            closeDetailModal();
        }
    }

    function openLightbox(url) {
        if (!url) return;

        const img = document.getElementById('lightboxImg');
        const modal = document.getElementById('lightboxModal');

        if (img && modal) {
            img.src = url;
            modal.classList.add('is-open');
        }
    }

    function closeLightbox() {
        const modal = document.getElementById('lightboxModal');

        if (modal) {
            modal.classList.remove('is-open');
        }
    }

    function escapeHtml(str) {
        if (!str) return '';

        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    @if($isAdminView)
    function openStatusModal(id, currentStatus, currentPriority, currentNote, ticketCode, ticketTitle, ticketDescription) {
        const form = document.getElementById('statusUpdateForm');

        if (form) {
            form.action = '/admincp/center/ho-tro/' + id + '/cap-nhat-trang-thai';
        }

        const statusSelect = document.getElementById('modalStatusSelect');

        if (statusSelect) {
            statusSelect.value = currentStatus;
            window.CenterFormSelect?.sync(statusSelect);
        }

        const prioritySelect = document.getElementById('modalPrioritySelect');

        if (prioritySelect) {
            prioritySelect.value = currentPriority || 'medium';
            window.CenterFormSelect?.sync(prioritySelect);
        }

        const noteTextarea = document.getElementById('modalResponseNote');

        if (noteTextarea) {
            noteTextarea.value = currentNote || '';
        }

        const codeBadge = document.getElementById('modalTicketCodeBadge');

        if (codeBadge) {
            codeBadge.textContent = 'Mã yêu cầu: ' + (ticketCode || ('HT-' + id));
        }

        const titleEl = document.getElementById('modalTicketTitle');

        if (titleEl) {
            titleEl.textContent = ticketTitle || 'Yêu cầu hỗ trợ';
        }

        const descEl = document.getElementById('modalTicketDescription');

        if (descEl) {
            descEl.textContent = ticketDescription || 'Không có nội dung mô tả.';
        }

        toggleReasonBox();

        const modalEl = document.getElementById('statusModal');
        if (modalEl) {
            modalEl.classList.add('is-open');
        }
    }

    function closeStatusModal() {
        const modalEl = document.getElementById('statusModal');
        if (modalEl) {
            modalEl.classList.remove('is-open');
        }
    }

    function closeStatusModalOnOverlay(e) {
        if (e.target.id === 'statusModal') {
            closeStatusModal();
        }
    }

    function toggleReasonBox() {
        const statusVal = document.getElementById('modalStatusSelect').value;
        const star = document.getElementById('reasonRequiredStar');

        if (statusVal === 'rejected') {
            star.style.display = 'inline';
        } else {
            star.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('modalStatusSelect')?.addEventListener('change', toggleReasonBox);
    });
    @endif

    function openDeleteModal(url, ticketCode, ticketTitle) {
        const form = document.getElementById('deleteConfirmForm');

        if (form) {
            form.action = url;
        }

        const codeEl = document.getElementById('deleteModalTicketCode');

        if (codeEl) {
            codeEl.textContent = 'Mã yêu cầu: ' + (ticketCode || 'HT');
        }

        const titleEl = document.getElementById('deleteModalTicketTitle');

        if (titleEl) {
            titleEl.textContent = ticketTitle || 'Yêu cầu hỗ trợ';
        }

        const modalEl = document.getElementById('deleteConfirmModal');

        if (modalEl) {
            modalEl.classList.add('is-open');
        }
    }

    function closeDeleteConfirmModal() {
        const modalEl = document.getElementById('deleteConfirmModal');

        if (modalEl) {
            modalEl.classList.remove('is-open');
        }
    }

    function closeDeleteConfirmModalOnOverlay(e) {
        if (e.target.id === 'deleteConfirmModal') {
            closeDeleteConfirmModal();
        }
    }

    document.getElementById('faq-search')?.addEventListener('input', function(event) {
        const keyword = event.target.value.trim().toLocaleLowerCase();
        const items = document.querySelectorAll('[data-faq-item]');
        const groups = document.querySelectorAll('[data-faq-group]');
        let visibleItems = 0;

        items.forEach(function(item) {
            const matches = !keyword || item.dataset.searchText.includes(keyword);
            item.hidden = !matches;

            if (matches) {
                visibleItems += 1;
            }
        });

        groups.forEach(function(group) {
            group.hidden = !Array.from(group.querySelectorAll('[data-faq-item]')).some(function(item) {
                return !item.hidden;
            });
        });

        document.getElementById('faq-no-results')?.style.setProperty('display', visibleItems ? 'none' : 'block');
    });

    document.getElementById('faq-toggle')?.addEventListener('click', function() {
        const body = document.getElementById('faq-body');
        const isExpanded = this.getAttribute('aria-expanded') === 'true';

        body.hidden = isExpanded;
        this.setAttribute('aria-expanded', String(!isExpanded));
        this.setAttribute('title', isExpanded ? 'Mở rộng câu hỏi thường gặp' : 'Thu gọn câu hỏi thường gặp');
    });
</script>
@endsection

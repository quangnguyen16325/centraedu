@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-color: #1E3A8A;
        --primary-dark: #172554;
        --primary-light: #3B82F6;
        --primary-rgb: 30, 58, 138;
    }

    * {
        font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif
    }

    .qb-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 24px 28px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 62%, var(--primary-light, #3B82F6) 100%);
        box-shadow: 0 12px 28px rgba(var(--primary-rgb, 30, 58, 138), .22);
        color: #fff
    }

    .qb-hero::before, .qb-hero::after {
        position: absolute;
        right: -28px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 50%;
        content: '';
        pointer-events: none
    }

    .qb-hero::before {
        top: -100px;
        width: 230px;
        height: 230px
    }

    .qb-hero::after {
        right: 72px;
        bottom: -118px;
        width: 180px;
        height: 180px
    }

    .qb-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px
    }

    .qb-hero-title-wrap {
        display: flex;
        align-items: center;
        min-width: 0;
        gap: 14px
    }

    .qb-hero-icon {
        display: inline-flex;
        flex: 0 0 44px;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: rgba(255, 255, 255, .15);
        font-size: 19px
    }

    .qb-hero-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        flex-shrink: 0;
        min-width: 0
    }

    .qb-hero-actions .qb-btn {
        min-width: 0;
        white-space: nowrap;
        text-align: center
    }

    .qb-hero h3 {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
        color: #fff
    }

    .qb-hero p {
        margin: 0;
        font-size: 13px;
        font-weight: 500;
        opacity: .88;
        color: #fff
    }

    .qb-tag {
        background: rgba(var(--primary-rgb), 0.08);
        color: var(--primary-color);
        border: 1px solid rgba(var(--primary-rgb), 0.2);
        gap: 6px;
    }

    .qb-tag i {
        opacity: 0.7;
    }

    .qb-toolbar {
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

    .qb-toolbar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 24px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s ease;
    }

    .qb-toolbar-header:hover {
        background-color: #fafbfc;
    }

    .qb-toolbar-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -.2px;
    }

    .qb-toolbar-title i {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        background: var(--primary-color);
        color: #fff;
        box-shadow: 0 4px 12px rgba(var(--primary-rgb), .25);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .qb-toolbar-content {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    }

    .qb-toolbar-content.show {
        opacity: 1;
    }

    .qb-toolbar-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
    }

    .qb-filter-group {
        padding: 18px 24px;
    }

    .qb-filter-group + .qb-filter-group {
        border-left: 1px solid #f1f5f9;
    }

    .qb-filter-group-label {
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

    .qb-filter-group-label i {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
    }

    .qb-filter-group-label .icon-classify {
        background: rgba(var(--primary-rgb), 0.08);
        color: var(--primary-color);
    }

    .qb-filter-group-label .icon-refine {
        background: rgba(var(--primary-rgb), 0.08);
        color: var(--primary-color);
    }

    .qb-filter-group-fields {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .qb-toolbar select,
    .qb-toolbar input[type="text"] {
        width: 100%;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        background: #fff;
        transition: all .2s;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .qb-toolbar select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 16px;
        padding-right: 34px;
    }

    .qb-toolbar select:focus,
    .qb-toolbar input[type="text"]:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb), .08);
        background-color: rgba(var(--primary-rgb), 0.02);
    }

    .qb-toolbar select.has-value {
        border-color: rgba(var(--primary-rgb), 0.2);
        background-color: rgba(var(--primary-rgb), 0.05);
        color: var(--primary-dark);
    }

    .qb-toolbar-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 24px;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-top: 1px solid #e2e8f0;
    }

    .qb-toolbar-search {
        display: flex;
        gap: 8px;
        align-items: center;
        flex: 1;
        max-width: 480px;
    }

    .qb-toolbar-search input {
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

    .qb-toolbar-search input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb), .08);
    }

    .qb-toolbar-actions-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .qb-active-filters {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .qb-active-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(var(--primary-rgb), 0.05);
        color: var(--primary-dark);
        border: 1px solid rgba(var(--primary-rgb), 0.2);
        animation: pillIn .25s ease-out;
    }

    .qb-active-pill i {
        font-size: 9px;
        opacity: .6;
    }

    @keyframes pillIn {
        from { opacity: 0; transform: scale(.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .qb-toolbar-clear {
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

    .qb-toolbar-clear:hover {
        background: #fef2f2;
        border-color: #f87171;
        color: #b91c1c;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .qb-btn {
        height: 40px;
        padding: 0 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all .2s cubic-bezier(.4, 0, .2, 1);
        text-decoration: none;
        box-sizing: border-box;
    }

    .qb-btn:hover {
        text-decoration: none
    }

    .qb-btn-hero {
        background: rgba(255, 255, 255, .1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .2);
        backdrop-filter: blur(8px)
    }

    .qb-btn-hero:hover {
        background: rgba(255, 255, 255, .2);
        color: #fff;
        transform: translateY(-1px);
        border-color: rgba(255, 255, 255, .4)
    }

    .qb-btn-primary {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all .2s cubic-bezier(.4, 0, .2, 1);
    }

    .qb-btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        color: #fff;
    }

    .qb-list-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 10px;
        background: #fff;
        border: 1px solid rgba(226, 232, 240, .9);
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 14px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .03);
    }

    .qb-list-bar-field {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .qb-list-bar .qb-list-bar-field-label {
        display: block;
        margin: 0;
        padding: 0;
        height: 16px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b !important;
        letter-spacing: .01em;
        line-height: 16px;
        white-space: nowrap;
        background: transparent;
    }

    .qb-list-bar-search {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        min-width: 180px;
        max-width: 320px;
    }

    .qb-list-bar-field-search {
        flex: 1 1 220px;
        min-width: 180px;
        max-width: 320px;
    }

    .qb-list-bar-field-search .qb-list-bar-search {
        max-width: none;
    }

    .qb-list-bar-search i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
        z-index: 3;
    }

    .qb-list-bar-search input {
        width: 100%;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding-left: 38px !important;
        padding-right: 14px !important;
        font-size: 13px;
        background: #f8fafc;
        outline: none;
        box-sizing: border-box;
    }

    .qb-list-bar-search input:focus {
        border-color: rgba(var(--primary-rgb), .45);
        background: #fff;
    }

    .qb-list-bar-field select {
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0 32px 0 12px;
        font-size: 13px;
        background-color: #f8fafc;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 14px;
        min-width: 168px;
        max-width: 220px;
        box-sizing: border-box;
    }

    .qb-list-bar-field select:focus {
        border-color: rgba(var(--primary-rgb), .45);
        background-color: #fff;
        outline: none;
    }

    .qb-access-filters {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
        height: 40px;
    }

    .qb-access-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 40px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        text-decoration: none;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        box-sizing: border-box;
        transition: all .15s ease;
    }

    .qb-access-chip .icon {
        font-size: 14px;
        line-height: 1;
    }

    .qb-access-chip:hover {
        border-color: rgba(var(--primary-rgb), .35);
        background: #fff;
        text-decoration: none;
        color: #0f172a;
    }

    .qb-access-chip.active {
        border-color: var(--primary-color);
        background: rgba(var(--primary-rgb), .08);
        box-shadow: 0 0 0 2px rgba(var(--primary-rgb), .12);
        color: var(--primary-dark);
    }

    .qb-list-bar-actions {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-left: auto;
        padding-top: 20px;
    }

    .qb-list-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .qb-list-meta .count {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }

    .qb-empty-state {
        text-align: center;
        padding: 64px 24px;
        background: #fff;
        border: 1px dashed #e2e8f0;
        border-radius: 16px;
        margin-bottom: 16px;
    }

    .qb-empty-state .icon {
        font-size: 48px;
        line-height: 1;
        margin-bottom: 12px;
    }

    .qb-empty-state .title {
        font-size: 16px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 16px;
    }

    .qb-btn-empty {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        color: #fff !important;
        border: none;
        border-radius: 12px;
        padding: 12px 22px;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(var(--primary-rgb), .28);
    }

    .qb-btn-empty:hover {
        color: #fff !important;
        transform: translateY(-1px);
    }

    .qb-btn-outline {
        background: #fff;
        color: #64748b;
        border: 2px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .02)
    }

    .qb-btn-outline:hover {
        border-color: #cbd5e1;
        color: #1e293b;
        background: #f8fafc
    }

    .qb-btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all .15s
    }

    .qb-btn-view {
        background: rgba(8, 145, 178, 0.08);
        color: #0891b2
    }

    .qb-btn-view:hover {
        background: rgba(8, 145, 178, 0.15);
        color: #0e7490;
        transform: translateY(-1px)
    }

    .qb-btn-edit {
        background: #fef3c7;
        color: #d97706
    }

    .qb-btn-edit:hover {
        background: #fde68a;
        color: #b45309;
        transform: translateY(-1px)
    }

    .qb-btn-del {
        background: #fef2f2;
        color: #ef4444
    }

    .qb-btn-del:hover {
        background: #fee2e2;
        color: #b91c1c;
        transform: translateY(-1px)
    }

    .qb-btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 8px
    }

    .qb-btn-danger-sm {
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fecaca
    }

    .qb-btn-danger-sm:hover {
        background: #fee2e2
    }

    .qb-btn-success-sm {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0
    }

    .qb-btn-success-sm:hover {
        background: #dcfce7
    }

    .qb-table-wrap {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow-x: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .03)
    }

    .qb-table {
        width: 100%;
        min-width: 1300px;
        border-collapse: separate;
        border-spacing: 0
    }

    .qb-table th {
        background: linear-gradient(to right, #f8fafc, #f1f5f9);
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 2px solid #e2e8f0;
        text-align: left
    }

    .qb-table td {
        padding: 14px 16px;
        font-size: 13px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
        vertical-align: middle;
        font-weight: 500;
        transition: all .15s
    }

    .qb-table tbody tr {
        transition: all .2s ease
    }

    .qb-table tbody tr:hover td {
        background: #f8fafc
    }

    .qb-table tbody tr:last-child td {
        border-bottom: none
    }

    .qb-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap
    }

    .qb-text-content {
        font-size: 13.5px;
        font-weight: 500;
        color: #0f172a;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: 220px
    }

    .qb-text-content b,
    .qb-text-content strong {
        font-weight: 700;
    }

    .qb-text-content u {
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .qb-meta-text {
        font-size: 12px;
        color: #64748b;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap
    }

    .qb-switch-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .qb-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        margin: 0;
        cursor: pointer;
    }

    .qb-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .qb-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 24px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
    }

    .qb-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .qb-switch input:checked + .qb-slider {
        background-color: #10b981;
    }

    .qb-switch input:focus + .qb-slider {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .qb-switch input:checked + .qb-slider:before {
        transform: translateX(20px);
    }

    .qb-status-text {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .qb-status-text.text-active {
        color: #059669;
    }

    .qb-status-text.text-deactive {
        color: #64748b;
    }

    .qb-metric-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        white-space: nowrap;
    }

    .qb-metric-pill.pill-success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .qb-metric-pill.pill-info {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e40af;
    }

    .qb-audio-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        background: #e0f2fe;
        color: #0284c7;
        border: 1px solid #bae6fd;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        outline: none;
    }

    .qb-audio-pill:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .qb-audio-pill.is-playing {
        background: #10b981;
        color: #ffffff;
        border-color: #10b981;
    }

    .qb-toast-container {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    .qb-toast {
        background: #1e293b;
        color: #fff;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 8px;
        animation: qbToastIn .3s ease-out;
        pointer-events: auto;
    }

    .qb-toast.toast-success {
        border-left: 4px solid #10b981;
    }

    .qb-toast.toast-error {
        border-left: 4px solid #ef4444;
    }

    @keyframes qbToastIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .qb-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, .65);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px 16px;
        backdrop-filter: blur(8px);
        opacity: 0;
        transition: opacity .3s ease;
    }

    .qb-modal-overlay.show {
        display: flex;
        opacity: 1
    }

    .qb-modal {
        background: linear-gradient(145deg, #fff, #fafafa);
        border-radius: 24px;
        width: 100%;
        max-height: 95vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 32px 80px rgba(0, 0, 0, .25), 0 0 0 1px rgba(255, 255, 255, .1);
        transform: scale(.95) translateY(10px);
        transition: all .3s cubic-bezier(.34, 1.56, .64, 1);
        margin: auto;
        position: relative;
    }

    .qb-modal-overlay.show .qb-modal {
        transform: scale(1) translateY(0)
    }

    .m-add {
        max-width: 840px
    }

    .m-import {
        max-width: 540px
    }

    .m-preview {
        max-width: 680px
    }

    .qb-modal-head {
        background: var(--primary-color);
        color: #fff;
        padding: 20px 28px;
        border-radius: 24px 24px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0
    }

    .qb-modal-head h4 {
        margin: 0;
        font-weight: 800;
        font-size: 18px;
        letter-spacing: -.3px;
        display: flex;
        align-items: center;
        gap: 10px
    }

    .qb-modal-close {
        background: rgba(255, 255, 255, .2);
        border: none;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        transition: all .2s;
        flex-shrink: 0
    }

    .qb-modal-close:hover {
        background: rgba(255, 255, 255, .3);
        transform: rotate(90deg)
    }

    .qb-modal-body {
        padding: 24px 28px;
        overflow-y: auto;
        flex: 1
    }

    .qb-import-modal {
        max-width: 960px
    }

    .qb-import-head {
        background: var(--primary-color)
    }

    .qb-import-body {
        display: flex;
        flex-direction: column;
        gap: 18px
    }

    .qb-import-dropzone { position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:7px; min-height:132px; padding:18px; border:2px dashed #d1d5db; border-radius:14px; background:#f9fafb; color:#334155; text-align:center; cursor:pointer; transition:background .15s,border-color .15s,box-shadow .15s }
    .qb-import-dropzone:hover, .qb-import-dropzone:focus-visible, .qb-import-dropzone.is-dragging { border-color:#9ca3af; background:#f3f4f6; box-shadow:0 0 0 3px rgba(156,163,175,.12); outline:0 }
    .qb-import-dropzone i { color:#16a34a; font-size:25px }
    .qb-import-dropzone strong { font-size:14px }
    .qb-import-dropzone small { color:#64748b; font-size:12px }
    .qb-import-dropzone-action { color:#166534; font-size:12px; font-weight:700; text-decoration:underline }
    .qb-import-file-queue { border:1px solid #dbe4ef; border-radius:12px; background:#f8fafc; padding:12px 14px }
    .qb-import-file-queue-title { color:#334155; font-size:12px; font-weight:700; margin-bottom:8px }
    .qb-import-loading { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; border-radius:12px; background:rgba(249,250,251,.88); color:#334155; font-size:16px; font-weight:700; pointer-events:none }
    .qb-import-loading[hidden] { display:none }
    .qb-import-spinner { width:32px; height:32px; border:3px solid #d1d5db; border-top-color:#16a34a; border-radius:50%; animation:qb-import-spin .7s linear infinite }
    @keyframes qb-import-spin { to { transform:rotate(360deg) } }
    .qb-import-file-empty { color:#64748b; font-size:12px }
    .qb-import-file-list { display:flex; flex-direction:column; gap:7px; max-height:210px; overflow-y:auto }
    .qb-import-file-row { display:flex; align-items:center; justify-content:space-between; gap:12px; border:1px solid #e2e8f0; border-radius:9px; background:#fff; padding:8px 10px }
    .qb-import-file-name { display:flex; align-items:center; gap:9px; min-width:0; color:#334155; font-size:12px; font-weight:600 }
    .qb-import-file-name span { overflow-wrap:anywhere }
    .qb-import-file-name i { color:#16a34a; flex:none }
    .qb-import-file-size { color:#64748b; font-weight:400; white-space:nowrap }
    .qb-import-file-remove { display:grid; place-items:center; flex:none; width:34px; height:34px; border:0; border-radius:8px; background:transparent; color:#b91c1c; font-size:16px; cursor:pointer }
    .qb-import-file-remove:hover, .qb-import-file-remove:focus-visible { background:#fee2e2; outline:0 }

    .qb-import-preview { display:none; border-top:1px solid #e2e8f0; padding-top:18px }
    .qb-import-preview.show { display:block }
    .qb-import-summary { font-weight:700; margin-bottom:12px }
    .qb-import-file-errors, .qb-import-row-errors { color:#991b1b; background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:9px 12px; margin:8px 0; white-space:pre-line }
    .qb-import-card { border:1px solid #e2e8f0; border-radius:14px; padding:18px; margin-bottom:14px; background:#fff; box-shadow:0 4px 16px rgba(15,23,42,.04) }
    .qb-import-card.has-error { border-color:#fca5a5; background:#fffafa }
    .qb-import-card-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px }
    .qb-import-source { display:flex; align-items:center; gap:9px; color:#64748b; font-size:12px; font-weight:600 }
    .qb-import-status { display:inline-flex; align-items:center; border-radius:20px; padding:4px 9px; color:#166534; background:#dcfce7; font-size:11px; font-weight:700 }
    .qb-import-card.has-error .qb-import-status { color:#991b1b; background:#fee2e2 }
    .qb-import-card-actions { display:flex; gap:7px }
    .qb-import-icon-button { display:grid; place-items:center; width:34px; height:34px; padding:0; border:1px solid #dbe3f3; border-radius:9px; background:#fff; color:#475569; cursor:pointer }
    .qb-import-icon-button:hover, .qb-import-icon-button:focus-visible { border-color:#94a3b8; background:#f8fafc; outline:0 }
    .qb-import-icon-button.is-save { display:inline-flex; align-items:center; justify-content:center; gap:6px; width:auto; padding:0 12px; color:var(--primary-color); font-size:12px; font-weight:700 }
    .qb-import-icon-button.is-delete { color:#b91c1c }
    .qb-import-icon-button.is-delete:hover, .qb-import-icon-button.is-delete:focus-visible { border-color:#fca5a5; background:#fef2f2 }
    .qb-import-question { font-size:16px; font-weight:500; line-height:1.6; color:#172033; margin:0 0 14px; white-space:pre-wrap }
    .qb-import-question b, .qb-import-question strong { font-weight:700 }
    .qb-import-question u { text-decoration:underline; text-underline-offset:3px }
    .qb-import-options { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px }
    .qb-import-option { display:flex; align-items:center; gap:10px; min-height:47px; padding:8px 12px; border:1px solid #e2e8f0; border-radius:10px; color:#334155; background:#f8fafc; line-height:1.4 }
    .qb-import-option-letter { display:grid; place-items:center; flex:none; width:28px; height:28px; border-radius:8px; background:#e2e8f0; color:#475569; font-weight:800; font-size:12px }
    .qb-import-option-text { flex:1; overflow-wrap:anywhere }
    .qb-import-option.is-correct { border-color:#86efac; background:#f0fdf4; color:#166534; font-weight:700 }
    .qb-import-option.is-correct .qb-import-option-letter { color:#fff; background:#16a34a }
    .qb-import-option.is-empty { border-style:dashed; color:#b91c1c; background:#fff }
    .qb-import-correct-mark { font-size:11px; font-weight:700; white-space:nowrap }
    .qb-import-edit { display:none; margin-top:18px; padding-top:16px; border-top:1px solid #e2e8f0 }
    .qb-import-edit.show { display:block }
    .qb-import-card-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px }
    .qb-import-card-grid label { display:flex; flex-direction:column; gap:5px; font-size:12px; font-weight:600 }
    .qb-import-card-grid .wide { grid-column:1 / -1 }
    .qb-import-card-grid input, .qb-import-card-grid textarea { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:8px; box-sizing:border-box; font:inherit }
    .qb-import-edit-note { color:#64748b; font-size:12px; margin:10px 0 0 }
    @media(max-width:650px) { .qb-import-options, .qb-import-card-grid { grid-template-columns:1fr } .qb-import-card-head { align-items:flex-start; flex-direction:column } }

    .qb-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px
    }

    .qb-fg {
        display: flex;
        flex-direction: column;
        gap: 8px
    }

    .qb-fg-full {
        grid-column: 1 / -1
    }

    .qb-fg label {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: #475569
    }

    .qb-fg input[type="text"] {
        width: 100%;
        min-height: 46px;
        border-radius: 14px;
        border: 1.5px solid #dbe3f3;
        background: #fff;
        color: #0f172a;
        font-size: 14px;
        font-weight: 500;
        transition: border-color .2s, box-shadow .2s, background .2s
    }

    .qb-fg input[type="text"] {
        padding: 0 14px
    }

    .qb-fg input[type="text"]:hover {
        border-color: #94a3b8
    }

    .qb-fg input[type="text"]:focus {
        outline: none;
        border-color: #94a3b8;
        box-shadow: 0 0 0 4px rgba(148,163,184,.12)
    }

    .qb-import-body .center-form-select__button { min-height:46px; height:46px; border-color:#dbe3f3!important; border-radius:14px!important; color:#0f172a; font-size:14px; font-weight:500; justify-content:flex-start }
    .qb-import-body .center-form-select__button span {
        flex: 1;
        margin-right: 0;
        text-align: left
    }
    .qb-import-body .center-form-select__button i { margin-left:12px }
    .qb-import-body .center-form-select__button:hover,
    .qb-import-body .center-form-select__button:focus,
    .qb-import-body .center-form-select.is-open .center-form-select__button { border-color:#94a3b8!important; box-shadow:0 0 0 3px rgba(148,163,184,.12)!important }

    .qb-import-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 4px
    }

    .qb-import-actions .center-form-button {
        width: 180px;
        height: 40px
    }

    .qb-quick-create {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 8px
    }

    .qb-quick-create-row {
        display: flex;
        gap: 10px;
        align-items: stretch
    }

    .qb-quick-create-row input[type="text"] {
        flex: 1;
        min-width: 0;
        height: 46px;
        box-sizing: border-box
    }

    .qb-quick-create-row .center-form-button {
        flex: none;
        min-height: 46px;
        padding: 0 16px;
        white-space: nowrap
    }

    .qb-quick-create-status {
        min-height: 18px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b
    }

    .qb-quick-create-status:empty {
        display: none
    }

    .qb-quick-create-status.is-success {
        color: #15803d
    }

    .qb-quick-create-status.is-error {
        color: #b91c1c
    }

    .qb-form .fg {
        margin-bottom: 18px
    }

    .qb-form label {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
        display: block;
        text-transform: uppercase;
        letter-spacing: .5px
    }

    .qb-form .fc {
        width: 100%;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        transition: all .2s;
        background: #fff
    }

    .qb-form .fc:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .1)
    }

    .qb-form textarea.fc {
        min-height: 90px;
        resize: vertical
    }

    .grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px
    }

    #optionsSection {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px
    }

    .opt-row {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        margin-bottom: 12px !important;
        background: #fff !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 12px 16px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        transition: border-color .2s ease !important;
    }

    .opt-row:hover {
        border-color: #94a3b8 !important;
    }

    .opt-row.correct-opt {
        border-color: #34d399 !important;
        background: #f0fdf4 !important;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.08) !important;
    }

    .opt-row .opt-label {
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        flex-shrink: 0 !important;
        background: #f1f5f9 !important;
        color: #64748b !important;
    }

    .opt-row.correct-opt .opt-label {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        color: #fff !important;
    }

    .opt-row textarea,
    .opt-row .opt-text,
    .opt-row .cke,
    .opt-row .cke_chrome,
    .opt-row .ck,
    .opt-row .ck-editor,
    .opt-row .note-editor {
        flex: 1 1 0% !important;
        min-width: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
        border: none;
        outline: none;
    }

    .opt-row .cke_contents,
    .opt-row .ck-content {
        width: 100% !important;
    }

    .opt-row .opt-check {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        width: 24px !important;
        height: 24px !important;
        border: 2px solid #cbd5e1 !important;
        border-radius: 50% !important;
        background: #ffffff !important;
        cursor: pointer !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        outline: none !important;
        position: relative !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06) !important;
    }

    .opt-row .opt-check[type="checkbox"] {
        border-radius: 6px !important;
    }

    .opt-row .opt-check:hover {
        border-color: #10b981 !important;
        background: #f0fdf4 !important;
    }

    .opt-row .opt-check:checked {
        border-color: #10b981 !important;
        background: #10b981 !important;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.35) !important;
    }

    .opt-row .opt-check[type="radio"]:checked::after {
        content: '' !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 8px !important;
        height: 8px !important;
        border-radius: 50% !important;
        background: #ffffff !important;
    }

    .opt-row .opt-check[type="checkbox"]:checked::after {
        content: '✓' !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
    }

    .opt-del {
        width: 28px;
        height: 28px;
        border: none;
        background: #fef2f2;
        color: #ef4444;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background .15s
    }

    .opt-del:hover {
        background: #fee2e2
    }

    #addOptionBtn {
        width: 100%;
        margin-top: 4px;
        padding: 10px;
        border: 2px dashed rgba(var(--primary-rgb), 0.25);
        background: transparent;
        border-radius: 10px;
        color: var(--primary-color);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s
    }

    #addOptionBtn:hover {
        background: rgba(var(--primary-rgb), 0.05);
        border-color: var(--primary-color)
    }

    #matchingSection {
        background: #f0fdf4;
        border: 1.5px solid #bbf7d0;
        border-radius: 14px;
        padding: 18px
    }

    .pair-row {
        display: grid;
        grid-template-columns: 1fr 30px 1fr 36px;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        background: #fff;
        border: 1.5px solid #d1fae5;
        border-radius: 10px;
        padding: 10px 12px;
        transition: border-color .2s
    }

    .pair-row:hover {
        border-color: #34d399
    }

    .pair-input {
        border: none;
        outline: none;
        font-size: 13px;
        font-weight: 500;
        background: transparent;
        color: #1e293b;
        width: 100%
    }

    .pair-arrow {
        text-align: center;
        color: #6ee7b7;
        font-size: 16px;
        font-weight: 700
    }

    .pair-del {
        width: 30px;
        height: 30px;
        border: none;
        background: #fef2f2;
        color: #ef4444;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .15s
    }

    .pair-del:hover {
        background: #fee2e2
    }

    #addPairBtn {
        width: 100%;
        margin-top: 4px;
        padding: 10px;
        border: 2px dashed #6ee7b7;
        background: transparent;
        border-radius: 10px;
        color: #059669;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s
    }

    #addPairBtn:hover {
        background: #f0fdf4;
        border-color: #34d399
    }

    .pv-q {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.6;
        margin-bottom: 20px;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 16px;
        border-left: 4px solid var(--primary-color);
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, .02)
    }

    .pv-opts {
        display: grid;
        gap: 10px;
        margin-bottom: 20px
    }

    .pv-opt {
        padding: 14px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 500;
        border: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #334155;
        background: #fff;
        transition: all .2s
    }

    .pv-opt.correct {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-color: #34d399;
        color: #065f46;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(16, 185, 129, .1)
    }

    .pv-opt .letter {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
        flex-shrink: 0;
        background: #f1f5f9;
        color: #64748b
    }

    .pv-opt.correct .letter {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        box-shadow: 0 2px 6px rgba(16, 185, 129, .3)
    }

    .pv-explain {
        background: rgba(var(--primary-rgb), 0.05);
        border-radius: 14px;
        padding: 16px 20px;
        font-size: 13.5px;
        color: var(--primary-dark);
        margin-bottom: 20px;
        line-height: 1.6;
        border-left: 4px solid var(--primary-color);
    }

    .pv-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 16px;
        border-top: 2px solid #f1f5f9
    }

    .pv-pair-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 20px
    }

    .pv-pair-table th {
        background: #f0fdf4;
        padding: 10px 14px;
        font-size: 11px;
        font-weight: 700;
        color: #065f46;
        text-transform: uppercase;
        border-bottom: 2px solid #bbf7d0;
        text-align: left
    }

    .pv-pair-table td {
        padding: 12px 14px;
        font-size: 13px;
        border-bottom: 1px solid #f0fdf4;
        color: #1e293b;
        font-weight: 500
    }

    .pv-pair-table tbody tr:hover td {
        background: #f0fdf4
    }

    .imp-drop {
        background: #f8fafc;
        border: 2px dashed #94a3b8;
        border-radius: 16px;
        padding: 32px 24px;
        text-align: center;
        margin-bottom: 20px;
        transition: all .2s
    }

    .imp-drop:hover {
        border-color: var(--primary-color);
        background: rgba(var(--primary-rgb), 0.05)
    }

    .qb-pagination {
        margin-top: 20px;
        padding: 14px 18px;
        background: linear-gradient(145deg, rgba(255, 255, 255, .96), rgba(248, 250, 252, .92));
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap
    }

    .qb-pagination-meta {
        font-size: 12px;
        font-weight: 600;
        color: #64748b
    }

    .qb-pagination .pagination {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap
    }

    .qb-pagination .page-item {
        list-style: none
    }

    .qb-pagination .page-link {
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 12px !important;
        border: 1px solid #e2e8f0;
        background: #fff !important;
        color: #475569 !important;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        transition: all .2s cubic-bezier(.4, 0, .2, 1)
    }

    .qb-pagination .page-link:hover {
        background: rgba(var(--primary-rgb), 0.05) !important;
        border-color: rgba(var(--primary-rgb), 0.2) !important;
        color: var(--primary-color) !important;
        text-decoration: none;
        transform: translateY(-1px)
    }

    .qb-pagination .page-item.active .page-link {
        background: var(--primary-color) !important;
        border-color: transparent !important;
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(var(--primary-rgb), .28) !important;
    }

    .qb-pagination .page-item.disabled .page-link {
        background: #f8fafc;
        color: #94a3b8;
        border-color: #e2e8f0;
        box-shadow: none;
        cursor: not-allowed
    }

    .qb-pagination .page-item:first-child .page-link,
    .qb-pagination .page-item:last-child .page-link {
        padding: 0 14px;
        min-width: auto
    }

    @media (max-width: 768px) {
        .qb-toolbar-body {
            grid-template-columns: 1fr;
        }

        .qb-filter-group + .qb-filter-group {
            border-left: none;
            border-top: 1px solid #f1f5f9;
        }

        .qb-filter-group-fields {
            grid-template-columns: 1fr;
        }

        .qb-toolbar-header {
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }

        .qb-toolbar-footer {
            flex-direction: column;
            gap: 12px;
        }

        .qb-toolbar-search {
            max-width: none;
            width: 100%;
        }

        .qb-toolbar-actions-right {
            width: 100%;
            justify-content: flex-end;
        }

        .qb-toolbar-clear {
            width: 100%;
            justify-content: center;
        }

        .qb-import-body {
            padding: 20px
        }

        .qb-form-grid {
            grid-template-columns: 1fr
        }

        .qb-import-actions {
            flex-direction: column-reverse
        }

        .qb-import-actions .center-form-button {
            width: 100%;
            justify-content: center
        }

        .qb-quick-create-row {
            flex-direction: column
        }

        .qb-quick-create-row .center-form-button {
            width: 100%
        }

        .qb-pagination {
            justify-content: center
        }

        .qb-pagination-meta {
            width: 100%;
            text-align: center
        }
    }
</style>

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-database"
    >
        <x-slot name="actions">
            <button type="button" class="center-page-header-btn" onclick="openModal('m-importModal')">
                <i class="fa fa-upload" aria-hidden="true"></i>
                <span>{{ $importFromFileLabel }}</span>
            </button>
            <button type="button" class="center-page-header-btn" onclick="openAddModal()">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>{{ $addQuestionLabel }}</span>
            </button>
        </x-slot>
    </x-center.page-header>

    @if(session('qbank_import_error') && $errors->any())
        <div
            style="background:linear-gradient(135deg,#fee2e2,#fecaca);color:#991b1b;padding:14px 20px;border-radius:14px;margin-bottom:20px;font-size:13px;font-weight:600;border:1px solid #fca5a5">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
                <i class="fa fa-exclamation-circle" style="font-size:16px"></i>
                <span>{{ $importFailedLabel }}</span>
            </div>
            <ul style="margin:0;padding-left:18px;font-weight:500">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-center.stat-cards :items="[
        ['count' => $total, 'label' => $statTotalQuestionsLabel, 'icon' => 'fa-question-circle', 'type' => 'primary'],
        ['count' => $subjectCount, 'label' => $subjectLabel, 'icon' => 'fa-book', 'type' => 'info'],
        ['count' => $categoryCount, 'label' => $statCategoriesLabel, 'icon' => 'fa-folder-open', 'type' => 'success'],
        ['count' => $difficultyGroupCount, 'label' => $statDifficultyGroupsLabel, 'icon' => 'fa-signal', 'type' => 'warning'],
    ]" />

    @php
        $catOptions = [];
        foreach ($categories as $cat) {
            $catOptions[] = [
                'value' => (string) $cat->id,
                'label' => $cat->ten,
                'title' => $cat->ten,
                'attributes' => [],
            ];
        }

        $subOptions = [];
        foreach ($subjects as $sub) {
            $subOptions[] = [
                'value' => (string) $sub->id,
                'label' => $sub->ten_monhoc,
                'title' => $sub->ten_monhoc,
                'attributes' => [],
            ];
        }

        $loaiOptions = [];
        foreach ($questionTypeOptions as $opt) {
            $loaiOptions[] = [
                'value' => (string) $opt['value'],
                'label' => $opt['label'],
                'title' => $opt['label'],
                'attributes' => [],
            ];
        }

        $doKhoOpts = [];
        foreach ($difficultyOptions as $opt) {
            $doKhoOpts[] = [
                'value' => (string) $opt['value'],
                'label' => $opt['label'],
                'title' => $opt['label'],
                'attributes' => [],
            ];
        }

        $statusOpts = [
            ['value' => 'draft', 'label' => 'Bản nháp', 'title' => 'Bản nháp', 'attributes' => []],
            ['value' => 'active', 'label' => 'Công khai', 'title' => 'Công khai', 'attributes' => []],
            ['value' => 'archived', 'label' => 'Lưu trữ', 'title' => 'Lưu trữ', 'attributes' => []],
        ];

        $sortOpts = [];
        foreach ($sortOptions as $opt) {
            $sortOpts[] = [
                'value' => (string) $opt['value'],
                'label' => $opt['label'],
                'title' => $opt['label'],
                'attributes' => [],
            ];
        }
    @endphp

    <x-center.filter-bar
        action="{{ $indexPath }}"
        id="qbFilterForm"
        title="Bộ lọc câu hỏi"
        :collapsible="true"
        :defaultCollapsed="false"
        searchName="q"
        searchLabel="Tìm kiếm"
        searchValue="{{ $filters['q'] ?? '' }}"
        searchPlaceholder="{{ $searchPlaceholder }}"
        resetUrl="{{ $indexPath }}"
    >
        <x-slot name="fields">
            <div class="ch-filter-field" style="min-width:160px;flex:1">
                <x-center.form-select
                    id="qbFilterCat"
                    name="category_id"
                    :options="$catOptions"
                    :selected="(string)($filters['category_id'] ?? '')"
                    placeholder="Tất cả danh mục"
                    label="Danh mục"
                />
            </div>

            <div class="ch-filter-field" style="min-width:160px;flex:1">
                <x-center.form-select
                    id="qbFilterSub"
                    name="monhoc_id"
                    :options="$subOptions"
                    :selected="(string)($filters['monhoc_id'] ?? '')"
                    placeholder="Tất cả môn học"
                    label="Môn học"
                />
            </div>

            <div class="ch-filter-field" style="min-width:160px;flex:1">
                <x-center.form-select
                    id="qbFilterLoai"
                    name="loai"
                    :options="$loaiOptions"
                    :selected="(string)($filters['loai'] ?? '')"
                    placeholder="Tất cả loại câu hỏi"
                    label="Loại câu hỏi"
                />
            </div>

            <div class="ch-filter-field" style="min-width:140px;flex:1">
                <x-center.form-select
                    id="qbFilterDoKho"
                    name="do_kho"
                    :options="$doKhoOpts"
                    :selected="(string)($filters['do_kho'] ?? '')"
                    placeholder="Tất cả độ khó"
                    label="Độ khó"
                />
            </div>

            <div class="ch-filter-field" style="min-width:140px;flex:1">
                <x-center.form-select
                    id="qbFilterStatus"
                    name="trang_thai"
                    :options="$statusOpts"
                    :selected="(string)($filters['trang_thai'] ?? '')"
                    placeholder="Tất cả trạng thái"
                    label="Trạng thái"
                />
            </div>

            <div class="ch-filter-field" style="min-width:150px;flex:1">
                <x-center.form-select
                    id="qbFilterSort"
                    name="{{ $sortFilterParam }}"
                    :options="$sortOpts"
                    :selected="(string)$currentSort"
                    :show-placeholder="false"
                    label="Sắp xếp"
                />
            </div>
        </x-slot>
    </x-center.filter-bar>

    <div class="qb-list-meta">
        <div class="count">{{ $totalRecordsPrefix }}{{ $filteredTotal }}{{ $totalRecordsSuffix }}</div>
    </div>

    @if($isEmptyList)
        <div class="qb-empty-state">
            <div class="icon">{{ $emptyStateIcon }}</div>
            <div class="title">{{ $emptyStateTitle }}</div>
            <button type="button" onclick="openAddModal()" class="qb-btn qb-btn-empty">
                <i class="fa fa-plus"></i> {{ $addQuestionNowLabel }}
            </button>
        </div>
    @else
        <div class="qb-table-wrap">
            <table class="qb-table">
                <thead>
                    <tr>
                        <th style="width:40px;text-align:center">#</th>
                        <th style="max-width:220px">{{ $columnContentLabel }}</th>
                        <th style="width:115px">Trạng thái</th>
                        <th style="width:120px">Loại câu hỏi</th>
                        <th style="width:90px">Độ khó</th>
                        <th style="width:120px">{{ $categoryLabel }}</th>
                        <th style="width:110px">{{ $columnTagsLabel }}</th>
                        <th style="width:165px">Tác giả & Thời gian</th>
                        <th style="width:135px;text-align:center">Thống kê làm bài</th>
                        <th style="width:105px;text-align:center">Số đề sử dụng</th>
                        <th style="width:90px;text-align:right"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $question)
                        <tr>
                            <td style="text-align:center;color:#94a3b8;font-weight:700">{{ $question->id }}</td>
                            <td style="max-width:220px">
                                <div class="qb-text-content">{!! render_safe_html($question->content_display ?? $question->noi_dung ?? '') !!}</div>
                            </td>
                            <td>
                                @php
                                    $displayStatus = $question->trang_thai === 'deactive' ? 'archived' : $question->trang_thai;
                                    $displayStatus = $displayStatus === 'active' && !$question->is_public ? 'draft' : $displayStatus;
                                @endphp
                                <span class="qb-badge" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;font-weight:600">{{ \App\Constants\CenterQuestionBankConstants::STATUS_LABELS[$displayStatus] ?? 'Bản nháp' }}</span>
                            </td>
                            <td>
                                <span class="qb-badge" style="background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;font-weight:600">{{ $question->loai_label }}</span>
                            </td>
                            <td>
                                @if($question->do_kho === 'de')
                                    <span class="qb-meta-text" style="background:#dcfce7;color:#15803d"><i class="fa fa-circle" style="font-size:7px"></i> Dễ</span>
                                @elseif($question->do_kho === 'kho')
                                    <span class="qb-meta-text" style="background:#ffe4e6;color:#be123c"><i class="fa fa-circle" style="font-size:7px"></i> Khó</span>
                                @elseif($question->do_kho_label)
                                    <span class="qb-meta-text" style="background:#fef3c7;color:#b45309"><i class="fa fa-circle" style="font-size:7px"></i> {{ $question->do_kho_label }}</span>
                                @else
                                    <span class="qb-meta-text" style="background:#f8fafc;color:#94a3b8">-</span>
                                @endif
                            </td>
                            <td>
                                @if($question->ten_cat_display)
                                    <span class="qb-meta-text" style="background:#f1f5f9;color:#475569">{{ $question->ten_cat_display }}</span>
                                @else
                                    <span class="qb-meta-text" style="background:#f8fafc;color:#94a3b8">{{ $unassignedLabel }}</span>
                                @endif
                            </td>
                            <td>
                                @if($question->tag)
                                    <span class="qb-badge qb-tag" style="background:#f8fafc;color:#475569;border:1px solid #e2e8f0"><i class="fa fa-tag"></i> {{ $question->tag }}</span>
                                @else
                                    <span class="qb-meta-text" style="background:#f8fafc;color:#94a3b8">{{ $unassignedLabel }}</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;flex-direction:column;gap:4px">
                                    <div style="font-size:12px;font-weight:700;color:#334155;display:flex;align-items:center;gap:5px" title="Giáo viên tạo">
                                        <i class="fa fa-user-circle-o" style="color:#64748b;font-size:13px"></i>
                                        <span>{{ $question->creator_display }}</span>
                                    </div>
                                    @if($question->created_at_date)
                                        <div style="font-size:11px;color:#64748b;display:flex;align-items:center;gap:4px;white-space:nowrap">
                                            <i class="fa fa-clock-o" style="color:#94a3b8"></i>
                                            <span>{{ $question->created_at_date }} {{ $question->created_at_time }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td style="text-align:center">
                                <span class="qb-metric-pill" style="background:#f8fafc;color:#475569;border:1px solid #e2e8f0;font-weight:600" title="Số lượt làm đúng / Tổng số lượt làm">
                                    <i class="fa fa-check-circle-o" style="color:#64748b"></i>
                                    <span>{{ $question->so_luot_dung }} / {{ $question->so_luot_lam }}</span>
                                </span>
                            </td>
                            <td style="text-align:center">
                                <span class="qb-metric-pill" style="background:#f8fafc;color:#475569;border:1px solid #e2e8f0;font-weight:600" title="Số đề thi sử dụng câu hỏi này">
                                    <i class="fa fa-file-text-o" style="color:#64748b"></i>
                                    <span>{{ $question->so_de_su_dung }} đề</span>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;justify-content:flex-end;gap:6px">
                                    <button class="qb-btn-action qb-btn-view" onclick='previewQ(@json($question))' title="{{ $previewLabel }}"><i class="fa fa-eye"></i></button>
                                    <a href="{{ route('ad.center.qbank.edit', $question->id) }}" class="qb-btn-action qb-btn-edit" title="{{ $editLabel }}"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ $destroyPathPrefix }}{{ $question->id }}{{ $destroyPathSuffix }}" method="POST"
                                          onsubmit="return confirm(@json($confirmDeleteLabel))">@csrf
                                        <button class="qb-btn-action qb-btn-del" title="{{ $deleteLabel }}"><i class="fa fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="qb-pagination">
            <div class="qb-pagination-meta">
                {{ $paginationMeta }}
            </div>
            {{ $questions->links('pagination::bootstrap-4') }}
        </div>
    @endif

</div>

<div id="m-importModal" class="qb-modal-overlay" onclick="if(event.target===this)closeModal('m-importModal')">
    <div class="qb-modal qb-import-modal">
        <div class="qb-modal-head qb-import-head">
            <h4><i class="fa fa-upload"></i> {{ $importModalTitle }}</h4>
            <button class="qb-modal-close" onclick="closeModal('m-importModal')">&times;</button>
        </div>
        <form id="qbImportForm" action="{{ $importPath }}" method="POST" enctype="multipart/form-data"
            class="qb-modal-body qb-import-body">
            @csrf
            <input id="qbImportFileInput" type="file" accept=".csv,.txt,.xls,.xlsx" multiple hidden style="display:none!important">

            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div style="font-size:12.5px;color:#475569;display:flex;align-items:center;gap:8px">
                    <i class="fa fa-file-excel-o" style="color:#16a34a;font-size:18px"></i>
                    <span>{{ $downloadTemplateHint }}</span>
                </div>
                <x-center.form-button variant="primary" :href="$downloadTemplatePath">
                    <i class="fa fa-download"></i> {{ $downloadTemplateLabel }}
                </x-center.form-button>
            </div>

            <div class="qb-form-grid">
                <div class="qb-fg qb-fg-full">
                    <label>{{ $importFileLabel }}</label>
                    <div id="qbImportDropzone" class="qb-import-dropzone" role="button" tabindex="0" aria-label="Kéo thả hoặc chọn tệp Excel CSV">
                        <i class="fa fa-cloud-upload" aria-hidden="true"></i>
                        <strong>Kéo thả tệp Excel / CSV vào đây</strong>
                        <span class="qb-import-dropzone-action">hoặc bấm để chọn thêm tệp</span>
                        <small>Có thể thêm nhiều lần · tối đa 20 tệp · 10 MB mỗi tệp</small>
                        <div id="qbImportLoading" class="qb-import-loading" role="status" hidden>
                            <span class="qb-import-spinner" aria-hidden="true"></span>
                            <span>Đang tải tệp...</span>
                        </div>
                    </div>
                    <div id="qbImportFileQueue" class="qb-import-file-queue" aria-live="polite">
                        <div id="qbImportFileQueueTitle" class="qb-import-file-queue-title">Đã chọn 0 tệp</div>
                        <div id="qbImportFileList" class="qb-import-file-list"></div>
                    </div>
                </div>
                <div class="qb-fg">
                    <x-center.form-select
                        id="importSubjectId"
                        name="monhoc_id"
                        :options="$subjects->map(fn ($subject) => ['value' => (string)$subject->id, 'label' => $subject->ten_monhoc])->all()"
                        :selected="(string)old('monhoc_id', '')"
                        :placeholder="$importNoneLabel"
                        :label="$importDefaultSubjectLabel"
                    />
                </div>
                <div class="qb-fg">
                    <x-center.form-select
                        id="importCategoryId"
                        name="category_id"
                        :options="$categories->map(fn ($category) => ['value' => (string)$category->id, 'label' => $category->ten])->all()"
                        :selected="(string)old('category_id', '')"
                        :placeholder="$importNoneLabel"
                        :label="$importDefaultCategoryLabel"
                    />
                    <div class="qb-quick-create">
                        <div class="qb-quick-create-row">
                            <input type="text" id="importQuickCategoryName" placeholder="{{ $importQuickCategoryPlaceholder }}">
                            <x-center.form-button variant="primary" id="importQuickCategoryBtn" onclick="createImportCategoryQuick()">
                                <i class="fa fa-plus"></i> {{ $importQuickCreateLabel }}
                            </x-center.form-button>
                        </div>
                        <div id="importQuickCategoryStatus" class="qb-quick-create-status" aria-live="polite"></div>
                    </div>
                </div>
                <div class="qb-fg qb-fg-full">
                    <label>{{ $importDefaultTagLabel }}</label>
                    <input type="text" name="tag" value="{{ old('tag') }}" placeholder="{{ $importTagPlaceholder }}">
                </div>
            </div>

            <div id="qbImportNotice" role="status" aria-live="polite"></div>
            <div id="qbImportPreview" class="qb-import-preview">
                <div id="qbImportSummary" class="qb-import-summary"></div>
                <div id="qbImportFileErrors"></div>
                <div id="qbImportCards"></div>
            </div>

            <div class="qb-import-actions" style="margin-top:16px">
                <x-center.form-button onclick="closeModal('m-importModal')">{{ $cancelLabel }}</x-center.form-button>
                <x-center.form-button variant="primary" id="qbImportSaveButton" disabled><i class="fa fa-plus" aria-hidden="true"></i> Lưu câu hỏi</x-center.form-button>
            </div>
        </form>
    </div>
</div>

@include('trungtam.partials.question_modal')


@section('scripts')
    <script>
        const quickCategoryRoute = @json($quickCategoryRoute);
        const qbImportForm = document.getElementById('qbImportForm');
        const qbImportPreview = document.getElementById('qbImportPreview');
        const qbImportCards = document.getElementById('qbImportCards');
        const qbImportNotice = document.getElementById('qbImportNotice');
        const qbImportSaveButton = document.getElementById('qbImportSaveButton');
        const qbImportFileInput = document.getElementById('qbImportFileInput');
        const qbImportDropzone = document.getElementById('qbImportDropzone');
        const qbImportFileList = document.getElementById('qbImportFileList');
        const qbImportLoading = document.getElementById('qbImportLoading');
        let qbImportFiles = [];
        let qbImportQuestions = [];
        let qbImportFileErrors = [];
        let qbImportPreviewCurrent = false;
        let qbImportQueueRevision = 0;
        let qbImportPreviewRequestId = 0;
        let qbImportReviewRevision = 0;
        let qbImportReviewing = false;
        let qbImportSaving = false;
        const qbImportDeletedQuestions = new Set();

        function qbImportSetLoading(isLoading) {
            qbImportLoading.hidden = !isLoading;
            qbImportDropzone.classList.toggle('is-loading', isLoading);
            qbImportDropzone.setAttribute('aria-busy', String(isLoading));
        }

        function qbImportInvalidatePreview() {
            qbImportSetLoading(false);
            if (qbImportPreview.classList.contains('show')) {
                qbImportReadEdits();
            }
            qbImportPreviewCurrent = false;
            qbImportReviewRevision++;
            qbImportReviewing = false;
            qbImportFileErrors = [];
            qbImportPreview.classList.remove('show');
            qbImportCards.replaceChildren();
            qbImportSaveButton.disabled = true;
            qbImportNotice.textContent = qbImportFiles.length ? 'Đang cập nhật câu hỏi từ các tệp đã chọn...' : '';
        }

        function qbImportRenderFiles() {
            document.getElementById('qbImportFileQueueTitle').textContent = `Đã chọn ${qbImportFiles.length} tệp`;
            qbImportFileList.replaceChildren();

            if (!qbImportFiles.length) {
                const empty = document.createElement('div');
                empty.className = 'qb-import-file-empty';
                empty.textContent = 'Chưa có tệp nào. Kéo thả hoặc bấm vùng phía trên để chọn tệp.';
                qbImportFileList.appendChild(empty);
                return;
            }

            qbImportFiles.forEach((file, index) => {
                const row = document.createElement('div');
                row.className = 'qb-import-file-row';
                const name = document.createElement('div');
                name.className = 'qb-import-file-name';
                const icon = document.createElement('i');
                icon.className = 'fa fa-file-excel-o';
                const label = document.createElement('span');
                label.textContent = file.name;
                const size = document.createElement('span');
                size.className = 'qb-import-file-size';
                size.textContent = `${(file.size / 1024).toFixed(1)} KB`;
                name.append(icon, label, size);
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'qb-import-file-remove';
                const trashIcon = document.createElement('i');
                trashIcon.className = 'fa fa-trash-o';
                trashIcon.setAttribute('aria-hidden', 'true');
                remove.appendChild(trashIcon);
                remove.setAttribute('aria-label', `Xóa tệp ${file.name}`);
                remove.title = `Xóa tệp ${file.name}`;
                remove.addEventListener('click', () => {
                    if (qbImportSaving) {
                        return;
                    }
                    qbImportInvalidatePreview();
                    qbImportFiles.splice(index, 1);
                    qbImportQueueRevision++;
                    qbImportQuestions = qbImportQuestions.filter(question => question.file_name !== file.name);
                    for (const key of qbImportDeletedQuestions) {
                        if (key.startsWith(`${file.name}\u0000`)) {
                            qbImportDeletedQuestions.delete(key);
                        }
                    }
                    qbImportRenderFiles();
                    if (qbImportFiles.length) {
                        qbImportLoadPreview('', false);
                    } else {
                        qbImportNotice.textContent = 'Hãy chọn ít nhất một tệp.';
                    }
                });
                row.append(name, remove);
                qbImportFileList.appendChild(row);
            });
        }

        function qbImportAddSelectedFiles(incoming) {
            if (qbImportSaving) {
                return;
            }
            let added = 0;
            let duplicate = 0;

            incoming.forEach(file => {
                if (qbImportFiles.some(selected => selected.name.toLowerCase() === file.name.toLowerCase())) {
                    duplicate++;
                    return;
                }
                if (qbImportFiles.length >= 20) {
                    return;
                }
                qbImportFiles.push(file);
                added++;
            });

            if (added) {
                qbImportInvalidatePreview();
                qbImportQueueRevision++;
            }
            if (!added) {
                qbImportRenderFiles();
            }
            const warning = duplicate
                ? `${duplicate} tệp trùng tên đã có trong danh sách. Hãy xóa tệp cũ nếu muốn thay thế.`
                : incoming.length > added ? 'Chỉ có thể chọn tối đa 20 tệp.' : '';
            if (warning) {
                qbImportNotice.textContent = warning;
            }
            if (added || (!qbImportPreviewCurrent && qbImportFiles.length)) {
                qbImportLoadPreview(warning);
            }
        }

        qbImportDropzone.addEventListener('click', () => {
            if (!qbImportSaving) {
                qbImportFileInput.click();
            }
        });
        qbImportDropzone.addEventListener('keydown', event => {
            if (event.key !== 'Enter' && event.key !== ' ') {
                return;
            }
            event.preventDefault();
            if (!qbImportSaving) {
                qbImportFileInput.click();
            }
        });
        qbImportFileInput.addEventListener('change', () => {
            qbImportAddSelectedFiles(Array.from(qbImportFileInput.files || []));
            qbImportFileInput.value = '';
        });

        let qbImportDragDepth = 0;
        qbImportDropzone.addEventListener('dragenter', event => {
            event.preventDefault();
            qbImportDragDepth++;
            qbImportDropzone.classList.add('is-dragging');
        });
        qbImportDropzone.addEventListener('dragover', event => {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'copy';
        });
        qbImportDropzone.addEventListener('dragleave', event => {
            event.preventDefault();
            qbImportDragDepth = Math.max(0, qbImportDragDepth - 1);
            if (!qbImportDragDepth) {
                qbImportDropzone.classList.remove('is-dragging');
            }
        });
        qbImportDropzone.addEventListener('drop', event => {
            event.preventDefault();
            qbImportDragDepth = 0;
            qbImportDropzone.classList.remove('is-dragging');
            qbImportAddSelectedFiles(Array.from(event.dataTransfer.files || []));
        });
        qbImportRenderFiles();

        function qbImportPrepareQuestion(question) {
            const data = question.data || {};
            let marked = [];

            if (data.options_json) {
                try {
                    const options = JSON.parse(data.options_json);
                    if (Array.isArray(options)) {
                        options.slice(0, 8).forEach((option, index) => {
                            const letter = 'ABCDEFGH'[index];
                            data[`dap_an_${letter.toLowerCase()}`] = typeof option === 'object' ? (option.text ?? option.content ?? '') : option;
                            if (option?.is_correct) {
                                marked.push(letter);
                            }
                        });
                    }
                } catch (error) {
                    // Keep original fields visible when the JSON column is malformed.
                }
                data.options_json = null;
            }

            'ABCDEFGH'.split('').forEach(letter => {
                const field = `dap_an_${letter.toLowerCase()}`;
                if (typeof data[field] === 'string' && data[field].startsWith('*')) {
                    data[field] = data[field].slice(1).trim();
                    marked.push(letter);
                }
            });
            if (marked.length) {
                data.dap_an_dung = marked.join(',');
            }
            if (['DUNG_SAI', 'TRUE_FALSE'].includes(String(data.loai || '').toUpperCase())) {
                if (!data.dap_an_a && !data.dap_an_b) {
                    data.dap_an_a = 'Đúng';
                    data.dap_an_b = 'Sai';
                }
                const correct = String(data.dap_an_dung || '').trim().toUpperCase();
                if (['1', 'TRUE', 'DUNG', 'ĐÚNG'].includes(correct)) {
                    data.dap_an_dung = 'A';
                }
                if (['0', 'FALSE', 'SAI'].includes(correct)) {
                    data.dap_an_dung = 'B';
                }
            }
            question.data = data;
            return question;
        }

        function qbImportField(parent, label, field, value, wide = false, multiline = false) {
            const wrapper = document.createElement('label');
            wrapper.className = wide ? 'wide' : '';
            wrapper.textContent = label;
            const input = multiline ? document.createElement('textarea') : document.createElement('input');
            input.value = value ?? '';
            input.dataset.field = field;
            wrapper.appendChild(input);
            parent.appendChild(wrapper);
        }

        function renderSafeImportHtml(input) {
            if (!input) return '';
            let str = String(input);
            str = str.replace(/\*\*(.+?)\*\*/g, '<b>$1</b>');
            str = str.replace(/__([^_\n]+?)__/g, '<u>$1</u>');
            const allowedTags = ['b', 'strong', 'u', 'i', 'em', 's', 'ruby', 'rt', 'rp', 'br'];
            const tokens = [];
            str = str.replace(/<\/?([a-z0-9]+)[^>]*>/gi, (match, tag) => {
                if (allowedTags.includes(tag.toLowerCase())) {
                    tokens.push(match);
                    return `___ALLOWED_TAG_${tokens.length - 1}___`;
                }
                return '';
            });
            const dummy = document.createElement('div');
            dummy.textContent = str;
            let escaped = dummy.innerHTML;
            escaped = escaped.replace(/___ALLOWED_TAG_(\d+)___/g, (match, idx) => tokens[Number(idx)] || '');
            return escaped;
        }

        function qbImportRender() {
            qbImportPreview.classList.add('show');
            qbImportCards.replaceChildren();
            const errorCount = qbImportQuestions.filter(question => question.errors?.length).length;
            document.getElementById('qbImportSummary').textContent = `${qbImportQuestions.length} câu hỏi từ ${new Set(qbImportQuestions.map(question => question.file_name)).size} file · ${errorCount} câu lỗi`;
            const fileErrors = document.getElementById('qbImportFileErrors');
            fileErrors.replaceChildren();
            qbImportFileErrors.forEach(error => {
                const item = document.createElement('div');
                item.className = 'qb-import-file-errors';
                item.textContent = error;
                fileErrors.appendChild(item);
            });

            qbImportQuestions.forEach((question, index) => {
                const card = document.createElement('div');
                card.className = 'qb-import-card' + (question.errors?.length ? ' has-error' : '');
                const head = document.createElement('div');
                head.className = 'qb-import-card-head';
                const source = document.createElement('div');
                source.className = 'qb-import-source';
                const title = document.createElement('span');
                title.textContent = `${question.file_name} · dòng ${question.row_number}`;
                const status = document.createElement('span');
                status.className = 'qb-import-status';
                status.textContent = question.errors?.length ? 'Cần sửa' : 'Hợp lệ';
                source.append(title, status);

                const actions = document.createElement('div');
                actions.className = 'qb-import-card-actions';
                const editButton = document.createElement('button');
                editButton.type = 'button';
                editButton.className = 'qb-import-icon-button';
                editButton.setAttribute('aria-label', `Sửa câu hỏi ${index + 1}`);
                editButton.setAttribute('aria-expanded', 'false');
                editButton.title = 'Sửa câu hỏi';
                const editIcon = document.createElement('i');
                editIcon.className = 'fa fa-pencil';
                editIcon.setAttribute('aria-hidden', 'true');
                editButton.appendChild(editIcon);
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'qb-import-icon-button is-delete';
                remove.setAttribute('aria-label', `Xóa câu hỏi ${index + 1}`);
                remove.title = 'Xóa câu hỏi';
                const removeIcon = document.createElement('i');
                removeIcon.className = 'fa fa-trash-o';
                removeIcon.setAttribute('aria-hidden', 'true');
                remove.appendChild(removeIcon);
                remove.addEventListener('click', () => {
                    qbImportReadEdits();
                    qbImportReviewRevision++;
                    qbImportReviewing = false;
                    qbImportDeletedQuestions.add(`${question.file_name}\u0000${question.row_number}`);
                    qbImportQuestions.splice(index, 1);
                    qbImportRender();
                });
                actions.append(editButton, remove);
                head.append(source, actions);
                card.appendChild(head);

                const data = question.data || {};
                const questionText = document.createElement('div');
                questionText.className = 'qb-import-question';
                questionText.innerHTML = `${index + 1}. ${renderSafeImportHtml(data.noi_dung || 'Chưa có nội dung câu hỏi')}`;
                card.appendChild(questionText);

                const answers = document.createElement('div');
                answers.className = 'qb-import-options';
                const correctValue = String(data.dap_an_dung || '').trim().toUpperCase();
                const correctLetters = correctValue.split(/[\s,;|/]+/).filter(Boolean);
                const visibleLetters = 'ABCDEFGH'.split('').filter(letter =>
                    'ABCD'.includes(letter) || correctLetters.includes(letter) || String(data[`dap_an_${letter.toLowerCase()}`] || '').trim()
                );

                visibleLetters.forEach(letter => {
                    const answer = String(data[`dap_an_${letter.toLowerCase()}`] || '').trim();
                    if (!answer && !'AB'.includes(letter) && !correctLetters.includes(letter)) {
                        return;
                    }

                    const isCorrect = correctLetters.includes(letter) || (answer && correctValue === answer.toUpperCase());
                    const option = document.createElement('div');
                    option.className = 'qb-import-option' + (isCorrect ? ' is-correct' : '') + (!answer ? ' is-empty' : '');
                    const badge = document.createElement('span');
                    badge.className = 'qb-import-option-letter';
                    badge.textContent = letter;
                    const content = document.createElement('span');
                    content.className = 'qb-import-option-text';
                    content.innerHTML = renderSafeImportHtml(answer || 'Thiếu đáp án');
                    option.append(badge, content);
                    if (isCorrect) {
                        const mark = document.createElement('span');
                        mark.className = 'qb-import-correct-mark';
                        mark.textContent = '✓ Đúng';
                        option.appendChild(mark);
                    }
                    answers.appendChild(option);
                });
                card.appendChild(answers);

                if (question.errors?.length) {
                    const errors = document.createElement('div');
                    errors.className = 'qb-import-row-errors';
                    errors.textContent = question.errors.join('\n');
                    card.appendChild(errors);
                }

                const edit = document.createElement('div');
                edit.className = 'qb-import-edit';
                const grid = document.createElement('div');
                grid.className = 'qb-import-card-grid';
                qbImportField(grid, 'Nội dung câu hỏi', 'noi_dung', data.noi_dung, true, true);
                qbImportField(grid, 'Loại câu hỏi', 'loai', data.loai || 'CHON_MOT');
                qbImportField(grid, 'Đáp án đúng (ví dụ: A hoặc A,B)', 'dap_an_dung', data.dap_an_dung);
                visibleLetters.forEach(letter => qbImportField(grid, `Đáp án ${letter}`, `dap_an_${letter.toLowerCase()}`, data[`dap_an_${letter.toLowerCase()}`]));
                if (['NOI', 'MATCHING'].includes(String(data.loai || '').toUpperCase())) {
                    qbImportField(grid, 'Cặp nối (JSON)', 'pairs_json', data.pairs_json, true, true);
                }
                edit.appendChild(grid);
                const note = document.createElement('p');
                note.className = 'qb-import-edit-note';
                note.textContent = 'Bấm “Lưu” để cập nhật câu này, sau đó bấm “Lưu câu hỏi” để nhập toàn bộ.';
                edit.appendChild(note);
                card.appendChild(edit);
                editButton.addEventListener('click', () => {
                    if (edit.classList.contains('show')) {
                        qbImportReadEdits();
                        editButton.disabled = true;
                        qbImportReviewEdits().finally(() => { editButton.disabled = false; });
                    } else {
                        edit.classList.add('show');
                        editButton.classList.add('is-save');
                        editIcon.className = 'fa fa-save';
                        editButton.appendChild(document.createTextNode(' Lưu'));
                        editButton.setAttribute('aria-label', `Lưu chỉnh sửa câu hỏi ${index + 1}`);
                        editButton.setAttribute('aria-expanded', 'true');
                        editButton.title = 'Lưu chỉnh sửa';
                    }
                });
                qbImportCards.appendChild(card);
            });

            qbImportSaveButton.disabled = qbImportReviewing || !qbImportPreviewCurrent || !qbImportQuestions.length || !!qbImportFileErrors.length;
        }

        function qbImportReadEdits() {
            qbImportCards.querySelectorAll('.qb-import-card').forEach((card, index) => {
                card.querySelectorAll('[data-field]').forEach(input => {
                    qbImportQuestions[index].data[input.dataset.field] = input.value;
                });
                qbImportQuestions[index].data.options_json = null;
            });
        }

        async function qbImportReviewEdits() {
            const reviewRevision = ++qbImportReviewRevision;
            const queueRevision = qbImportQueueRevision;
            qbImportReviewing = true;
            qbImportSaveButton.disabled = true;
            qbImportNotice.textContent = 'Đang kiểm tra lại câu hỏi đã sửa...';

            try {
                const response = await fetch(@json(route('ad.center.qbank.import.review')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': qbImportForm.querySelector('[name="_token"]').value,
                    },
                    body: JSON.stringify({
                        questions: qbImportQuestions,
                        monhoc_id: qbImportForm.querySelector('[name="monhoc_id"]').value || null,
                        category_id: qbImportForm.querySelector('[name="category_id"]').value || null,
                        tag: qbImportForm.querySelector('[name="tag"]').value,
                    }),
                });
                const result = await response.json();
                if (reviewRevision !== qbImportReviewRevision || queueRevision !== qbImportQueueRevision) {
                    return;
                }
                if (!response.ok) {
                    throw new Error(result.message || 'Không thể kiểm tra câu hỏi.');
                }
                qbImportReadEdits();
                result.questions.forEach((question, index) => {
                    qbImportQuestions[index].errors = question.errors;
                });
                qbImportNotice.textContent = result.questions.some(question => question.errors?.length)
                    ? 'Còn câu lỗi. Hãy sửa hoặc xóa trước khi lưu.'
                    : 'Các câu hỏi đã được kiểm tra lại.';
                qbImportRender();
            } catch (error) {
                if (reviewRevision === qbImportReviewRevision && queueRevision === qbImportQueueRevision) {
                    qbImportNotice.textContent = error.message || 'Không thể kiểm tra câu hỏi.';
                }
            } finally {
                if (reviewRevision === qbImportReviewRevision) {
                    qbImportReviewing = false;
                    qbImportSaveButton.disabled = !qbImportPreviewCurrent || !qbImportQuestions.length || !!qbImportFileErrors.length;
                }
            }
        }

        qbImportForm.addEventListener('submit', event => event.preventDefault());

        async function qbImportLoadPreview(warning = '', showLoading = true) {
            if (!qbImportFiles.length) {
                return;
            }
            qbImportNotice.textContent = 'Đang đọc và kiểm tra tệp...';
            const queueRevision = qbImportQueueRevision;
            const requestId = ++qbImportPreviewRequestId;
            qbImportSetLoading(showLoading);

            try {
                if (qbImportPreview.classList.contains('show')) {
                    qbImportReadEdits();
                }
                const previousQuestions = new Map(qbImportQuestions.map(question => [`${question.file_name}\u0000${question.row_number}`, question]));
                const formData = new FormData(qbImportForm);
                formData.delete('files[]');
                qbImportFiles.forEach(file => formData.append('files[]', file));
                const response = await fetch(@json(route('ad.center.qbank.import.preview')), {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData,
                });
                const result = await response.json();
                if (queueRevision !== qbImportQueueRevision || requestId !== qbImportPreviewRequestId) {
                    return;
                }
                if (!response.ok) {
                    throw new Error(result.message || 'Không thể đọc tệp.');
                }
                qbImportQuestions = (result.questions || []).filter(question =>
                    !qbImportDeletedQuestions.has(`${question.file_name}\u0000${question.row_number}`)
                ).map(question => {
                    const previous = previousQuestions.get(`${question.file_name}\u0000${question.row_number}`);
                    if (previous) {
                        question.data = previous.data;
                    }
                    return qbImportPrepareQuestion(question);
                });
                qbImportFileErrors = result.file_errors || [];
                qbImportPreviewCurrent = true;
                qbImportRender();
                const resultMessage = qbImportFileErrors.length ? 'Có tệp lỗi. Hãy chọn lại các tệp sau khi sửa.' : 'Hãy kiểm tra từng câu trước khi lưu.';
                qbImportNotice.textContent = warning ? `${resultMessage} ${warning}` : resultMessage;
            } catch (error) {
                if (queueRevision === qbImportQueueRevision && requestId === qbImportPreviewRequestId) {
                    qbImportNotice.textContent = error.message || 'Không thể đọc tệp.';
                }
            } finally {
                if (queueRevision === qbImportQueueRevision && requestId === qbImportPreviewRequestId) {
                    qbImportSetLoading(false);
                    if (showLoading) {
                        qbImportRenderFiles();
                    }
                }
            }
        }

        qbImportSaveButton.addEventListener('click', async () => {
            if (qbImportSaveButton.disabled || qbImportReviewing || qbImportSaving) {
                return;
            }
            qbImportReadEdits();
            qbImportSaving = true;
            qbImportSaveButton.disabled = true;
            qbImportNotice.textContent = 'Đang kiểm tra và lưu câu hỏi...';

            try {
                const response = await fetch(qbImportForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': qbImportForm.querySelector('[name="_token"]').value,
                    },
                    body: JSON.stringify({
                        questions: qbImportQuestions,
                        monhoc_id: qbImportForm.querySelector('[name="monhoc_id"]').value || null,
                        category_id: qbImportForm.querySelector('[name="category_id"]').value || null,
                        tag: qbImportForm.querySelector('[name="tag"]').value,
                    }),
                });
                const result = await response.json();
                if (result.questions?.length) {
                    qbImportQuestions = result.questions;
                    qbImportRender();
                    qbImportNotice.textContent = 'Còn câu lỗi. Hãy sửa hoặc xóa rồi xác nhận lại.';
                    return;
                }
                if (!response.ok) {
                    throw new Error(result.message || 'Không thể nhập câu hỏi.');
                }
                qbImportNotice.textContent = `Đã nhập ${result.imported} câu hỏi.`;
                window.location.reload();
            } catch (error) {
                qbImportNotice.textContent = error.message || 'Không thể nhập câu hỏi.';
            } finally {
                qbImportSaving = false;
                qbImportSaveButton.disabled = !qbImportPreviewCurrent || !qbImportQuestions.length || !!qbImportFileErrors.length;
            }
        });

        let currentQbAudio = null;
        let currentQbAudioBtn = null;

        function playQbAudio(btn, audioUrl) {
            if (window.event) {
                window.event.stopPropagation();
            }

            if (!audioUrl) {
                showQbToast('Không tìm thấy liên kết Audio', 'error');

                return;
            }

            if (currentQbAudio && currentQbAudioBtn === btn) {
                if (currentQbAudio.paused) {
                    currentQbAudio.play();
                    btn.classList.add('is-playing');
                    const icon = btn.querySelector('i');

                    if (icon) icon.className = 'fa fa-pause-circle';
                } else {
                    currentQbAudio.pause();
                    btn.classList.remove('is-playing');
                    const icon = btn.querySelector('i');

                    if (icon) icon.className = 'fa fa-play-circle';
                }
                return;
            }

            if (currentQbAudio) {
                currentQbAudio.pause();

                if (currentQbAudioBtn) {
                    currentQbAudioBtn.classList.remove('is-playing');
                    const icon = currentQbAudioBtn.querySelector('i');

                    if (icon) icon.className = 'fa fa-play-circle';
                }
            }

            currentQbAudio = new Audio(audioUrl);
            currentQbAudioBtn = btn;

            btn.classList.add('is-playing');
            const icon = btn.querySelector('i');

            if (icon) icon.className = 'fa fa-spinner fa-spin';

            currentQbAudio.play().then(() => {
                if (icon) icon.className = 'fa fa-pause-circle';
            }).catch(err => {
                console.error('Play audio error:', err);
                btn.classList.remove('is-playing');

                if (icon) icon.className = 'fa fa-play-circle';
                
                showQbToast('Không thể phát file âm thanh', 'error');
            });

            currentQbAudio.onended = function () {
                btn.classList.remove('is-playing');

                if (icon) icon.className = 'fa fa-play-circle';
            };
        }

        function showQbToast(message, type = 'success') {
            let container = document.getElementById('qbToastContainer');

            if (!container) {
                container = document.createElement('div');
                container.id = 'qbToastContainer';
                container.className = 'qb-toast-container';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = 'qb-toast ' + (type === 'success' ? 'toast-success' : 'toast-error');
            toast.innerHTML = (type === 'success' ? '<i class="fa fa-check-circle" style="color:#10b981"></i> ' : '<i class="fa fa-exclamation-circle" style="color:#ef4444"></i> ') + message;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function toggleQuestionStatus(checkboxElement, questionId) {
            const isChecked = checkboxElement.checked;
            const targetStatus = isChecked ? 'active' : 'archived';
            const statusLabel = document.getElementById('qb-status-lbl-' + questionId);

            checkboxElement.disabled = true;

            fetch('/admincp/center/ngan-hang-cau-hoi/' + questionId + '/toggle-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ trang_thai: targetStatus })
            })
            .then(response => response.json())
            .then(data => {
                checkboxElement.disabled = false;

                if (data.success) {
                    if (statusLabel) {
                        statusLabel.innerText = data.is_active ? 'Công khai' : 'Lưu trữ';
                        statusLabel.className = 'qb-status-text ' + (data.is_active ? 'text-active' : 'text-deactive');
                    }

                    showQbToast(data.message || 'Cập nhật trạng thái thành công', 'success');
                } else {
                    checkboxElement.checked = !isChecked;
                    showQbToast(data.message || 'Không thể cập nhật trạng thái', 'error');
                }
            })
            .catch(error => {
                checkboxElement.disabled = false;
                checkboxElement.checked = !isChecked;
                showQbToast('Lỗi kết nối máy chủ', 'error');
            });
        }

        @if(session('qbank_import_error'))
            document.addEventListener('DOMContentLoaded', function () {
                openModal('m-importModal');
            });
        @endif

        function setImportQuickCategoryStatus(message, type) {
            const status = document.getElementById('importQuickCategoryStatus');

            if (!status) {
                return;
            }

            status.textContent = message || '';
            status.classList.remove('is-success', 'is-error');

            if (type) {
                status.classList.add(type === 'success' ? 'is-success' : 'is-error');
            }
        }

        function upsertQuestionCategoryOption(select, payload, shouldSelect) {
            if (!select || !payload || !payload.id) {
                return;
            }

            const optionValue = String(payload.id);
            let option = Array.from(select.options).find((item) => String(item.value) === optionValue);

            if (!option) {
                option = document.createElement('option');
                option.value = optionValue;
                select.appendChild(option);
            }

            option.textContent = payload.label || payload.ten || (@json($categoryFallbackPrefix) + optionValue);

            if (shouldSelect) {
                select.value = optionValue;
            }

            if (window.CenterFormSelect) {
                window.CenterFormSelect.sync(select);
            }
        }

        async function createImportCategoryQuick() {
            const input = document.getElementById('importQuickCategoryName');
            const button = document.getElementById('importQuickCategoryBtn');
            const select = document.getElementById('importCategoryId');

            if (!input || !button || !select) {
                return;
            }

            const name = input.value.trim();

            if (!name) {
                setImportQuickCategoryStatus('Vui lòng nhập tên danh mục.', 'error');
                input.focus();
                return;
            }

            input.disabled = true;
            button.disabled = true;
            setImportQuickCategoryStatus('Đang tạo danh mục...', null);

            try {
                const response = await fetch(quickCategoryRoute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        ten: name,
                        loai: 'cauhoi',
                    }),
                });

                const payload = await response.json().catch(() => null);

                if (!response.ok || !payload || !payload.success || !payload.id) {
                    throw new Error(payload?.message || payload?.error || 'Không thể tạo danh mục mới.');
                }

                document.querySelectorAll('select[name="category_id"]').forEach((categorySelect) => {
                    upsertQuestionCategoryOption(categorySelect, payload, categorySelect === select);
                });

                input.value = '';
                setImportQuickCategoryStatus('Đã tạo danh mục mới và chọn sẵn để nhập câu hỏi.', 'success');
            } catch (error) {
                setImportQuickCategoryStatus(error.message || 'Không thể tạo danh mục mới.', 'error');
            } finally {
                input.disabled = false;
                button.disabled = false;
                input.focus();
            }
        }

        function openAddModal() {
            resetModalData();
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Thêm câu hỏi mới';
            document.getElementById('questionForm').action = QUESTION_BANK_FORM.store_path;
            document.getElementById('bankOnlyFields').style.display = 'block';
            const saveAndContinueBtn = document.getElementById('btnSaveAndContinue');

            if (saveAndContinueBtn) {
                saveAndContinueBtn.style.display = '';
            }

            if (typeof resetQuestionBankMetaFields === 'function') {
                resetQuestionBankMetaFields();
            }
            
            openModal('m-addModal');
        }

        function parseChoiceOptions(question) {
            if (Array.isArray(question.options) && question.options.length) {
                return question.options.map((option, index) => ({
                    text: option.text || option.content || '',
                    image: option.image || '',
                    is_correct: !!option.is_correct,
                    label: option.label || LETTERS[index] || String(index + 1),
                }));
            }

            if (question.options_json) {
                try {
                    const parsed = typeof question.options_json === 'string'
                        ? JSON.parse(question.options_json)
                        : question.options_json;

                    if (Array.isArray(parsed)) {
                        return parsed.map((option, index) => ({
                            text: option.text || option.content || '',
                            image: option.image || '',
                            is_correct: !!option.is_correct,
                            label: option.label || LETTERS[index] || String(index + 1),
                        }));
                    }

                    if (Array.isArray(parsed.options)) {
                        return parsed.options.map((option, index) => ({
                            text: option.text || option.content || '',
                            image: option.image || '',
                            is_correct: !!option.is_correct,
                            label: option.label || LETTERS[index] || String(index + 1),
                        }));
                    }
                } catch (error) {
                }
            }

            const correctStr = String(question.dap_an_dung || '').toUpperCase();

            return [question.dap_an_a, question.dap_an_b, question.dap_an_c, question.dap_an_d]
                .filter((value) => value)
                .map((value, index) => ({
                    text: value,
                    is_correct: correctStr.indexOf(LETTERS[index]) !== -1,
                    label: LETTERS[index],
                }));
        }

        function normalizeEditorChildType(child) {
            const childType = String(child.loai || child.type || 'CHON_MOT').toUpperCase();

            if (['MULTIPLE', 'CHON_NHIEU'].includes(childType)) {
                return 'CHON_NHIEU';
            }

            if (['DUNG_SAI', 'TRUE_FALSE'].includes(childType)) {
                return 'DUNG_SAI';
            }

            return ['SINGLE', 'CHON_MOT'].includes(childType) ? 'CHON_MOT' : childType;
        }

        function mapNestedChildForEditor(child, index, prefix) {
            return {
                id: child.id || (prefix + '-' + index),
                noi_dung: child.noi_dung || child.content || '',
                loai: normalizeEditorChildType(child),
                options: parseChoiceOptions(child).map((option) => ({
                    text: option.text || '',
                    is_correct: !!option.is_correct,
                })),
                giai_thich: child.giai_thich || child.explanation || '',
            };
        }

        async function editQ(q) {
            resetModalData();
            window._currentQ = q;
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil"></i> Cập nhật câu hỏi #' + q.id;
            document.getElementById('questionForm').action = QUESTION_BANK_FORM.update_path_prefix
                + q.id
                + QUESTION_BANK_FORM.update_path_suffix;
            document.getElementById('bankOnlyFields').style.display = 'block';
            
            const saveAndContinueBtn = document.getElementById('btnSaveAndContinue');
            
            if (saveAndContinueBtn) {
                saveAndContinueBtn.style.display = 'none';
            }

            try {
                const data = await fetchQuestionDetailsPayload(q);
                const question = data.question || q;
                const children = Array.isArray(data.children) ? data.children : [];

                setQuestionContentValue(question.noi_dung || '');
                setQuestionFieldValue('fGiaiThich', question.giai_thich || '');
                setQuestionFieldValue('fDapAnDung', question.dap_an_dung || '');
                let finalType = question.loai || 'CHON_MOT';
                const typeMap = { 'single': 'CHON_MOT', 'multiple': 'CHON_NHIEU', 'matching': 'NOI', 'short_answer': 'TL_NGAN', 'long_answer': 'TL_DAI', 'MULTIPLE_CHOICE': 'CHON_MOT', 'multiple_choice': 'CHON_MOT' };

                if (typeMap[finalType]) finalType = typeMap[finalType];
                
                const loaiEl = document.getElementById('fLoai');

                if (loaiEl) {
                    let optionExists = Array.from(loaiEl.options).some(opt => opt.value === finalType);

                    if (!optionExists) {
                        if (String(finalType).toUpperCase().includes('MULTIPLE') || String(finalType).toUpperCase().includes('CHOICE')) {
                            finalType = 'CHON_MOT';
                        } else if (String(finalType).toUpperCase() === 'TRUE_FALSE') {
                            finalType = 'DUNG_SAI';
                        } else {
                            finalType = 'CHON_MOT';
                        }
                    }
                    
                    loaiEl.value = finalType;
                }
                question.loai = finalType;
                document.getElementById('fDoKho').value = question.do_kho || '';
                document.getElementById('fMonhoc').value = question.monhoc_id || '';
                document.getElementById('fCat').value = question.category_id || '';
                document.getElementById('fTag').value = question.tag || '';
                document.getElementById('fParentId').value = question.parent_id || '';

                if (typeof setQuestionBankStatus === 'function') {
                    const status = question.trang_thai === 'active' && question.is_public == 0
                        ? 'draft'
                        : question.trang_thai;
                    setQuestionBankStatus(status);
                }

                const descriptionField = document.getElementById('fMoTa');
                
                if (descriptionField) {
                    descriptionField.value = question.mo_ta || '';
                }

                const mediaUrl = question.media_url || question.media_file || question.file_dinh_kem || '';

                if (typeof updateQuestionAttachmentPreview === 'function') {
                    updateQuestionAttachmentPreview(mediaUrl);
                }
                _options = [];
                _pairs = [];
                _audioChildren = [];
                _passageChildren = [];

                if (['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH'].includes(question.loai)) {
                    _options = parseChoiceOptions(question).map((option) => ({
                        text: option.text || '',
                        image: option.image || '',
                        is_correct: !!option.is_correct,
                    }));

                    if (question.loai === 'AUDIO_CHON_TRANH') {
                        const opts = typeof question.options_json === 'string'
                            ? (JSON.parse(question.options_json || '{}') || {})
                            : (question.options_json || {});

                        if (opts.audio) {
                            if (typeof updateAudioPreview === 'function') {
                                updateAudioPreview(opts.audio);
                            }

                            if (opts.audio_source === 'online') {
                                document.querySelector('input[name="audio_source"][value="online"]').checked = true;
                                document.getElementById('fAudioUrl').value = opts.audio;
                            } else if (opts.audio_source === 'library') {
                                document.querySelector('input[name="audio_source"][value="library"]').checked = true;
                                document.getElementById('fAudioBaigiang').value = opts.baigiang_id || '';
                            } else {
                                document.querySelector('input[name="audio_source"][value="upload"]').checked = true;
                            }

                            if (typeof toggleAudioSource === 'function') toggleAudioSource();
                        }
                    }
                } else if (question.loai === 'NOI') {
                    try {
                        _pairs = JSON.parse(question.pairs_json || question.options_json || '[]');
                    } catch (error) {
                        _pairs = [];
                    }
                } else {
                    try {
                        const opts = typeof question.options_json === 'string'
                            ? (JSON.parse(question.options_json || '{}') || {})
                            : (question.options_json || {});

                        if (question.loai === 'TAI_FILE') document.getElementById('fAllowedExt').value = opts.allowed_extensions || '.doc, .docx, .pdf';

                        if (question.loai === 'GHI_AM') {
                            document.getElementById('fMaxDuration').value = opts.max_duration || 300;

                            if (opts.sample_audio) {
                                if (typeof updateSampleAudioPreview === 'function') {
                                    updateSampleAudioPreview(opts.sample_audio);
                                }

                                if (opts.sample_audio_source === 'online') {
                                    document.querySelector('input[name="sample_audio_source"][value="online"]').checked = true;
                                    document.getElementById('fSampleAudioUrl').value = opts.sample_audio;
                                } else if (opts.sample_audio_source === 'library') {
                                    document.querySelector('input[name="sample_audio_source"][value="library"]').checked = true;
                                    document.getElementById('fSampleAudioBaigiang').value = opts.sample_baigiang_id || '';
                                } else {
                                    document.querySelector('input[name="sample_audio_source"][value="upload"]').checked = true;
                                }

                                if (typeof toggleSampleAudioSource === 'function') toggleSampleAudioSource();
                            }
                        }

                        if (question.loai === 'KEO_THA') document.getElementById('fDistractors').value = opts.extra_distractors || '';

                        if (question.loai === 'AUDIO_TRAC_NGHIEM') {
                            _audioChildren = children.map((child, index) => mapNestedChildForEditor(child, index, 'audio-child'));

                            if (opts.image) {
                                document.getElementById('fAudioImageExisting').value = opts.image;

                                if (typeof updateAudioImagePreview === 'function') {
                                    updateAudioImagePreview(opts.image);
                                }
                            }

                            if (opts.audio) {
                                if (typeof updateAudioPreview === 'function') {
                                    updateAudioPreview(opts.audio);
                                }

                                if (opts.audio_source === 'online') {
                                    document.querySelector('input[name="audio_source"][value="online"]').checked = true;
                                    document.getElementById('fAudioUrl').value = opts.audio;
                                } else if (opts.audio_source === 'library') {
                                    document.querySelector('input[name="audio_source"][value="library"]').checked = true;
                                    document.getElementById('fAudioBaigiang').value = opts.baigiang_id || '';
                                } else {
                                    document.querySelector('input[name="audio_source"][value="upload"]').checked = true;
                                }

                                if (typeof toggleAudioSource === 'function') toggleAudioSource();
                            }
                        }

                        if (question.loai === 'DOC_DOAN_TRAC_NGHIEM') {
                            _passageChildren = children.map((child, index) => mapNestedChildForEditor(child, index, 'passage-child'));
                        }

                        if (question.loai === 'VUNG_NONG') {
                            document.getElementById('fHotspotCoords').value = opts.coords || '';

                            if (opts.image) {
                                document.getElementById('currentHotspotImg').style.display = 'block';
                                document.getElementById('hotspotImgLink').href = opts.image.startsWith('http') ? opts.image : '/storage/' + opts.image;
                            }
                        }
                    } catch (error) {
                    }
                }

                updateAnswerFields();
                openModal('m-addModal');
            } catch (error) {
                if (typeof showQuestionToast === 'function') {
                    showQuestionToast(error.message || 'Không tải được dữ liệu câu hỏi để chỉnh sửa.', 'error');
                } else if (window.toastr) {
                    toastr.error(error.message || 'Không tải được dữ liệu câu hỏi để chỉnh sửa.');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const url = new URL(window.location.href);
            const editId = Number(url.searchParams.get('edit_question'));
            if (!Number.isInteger(editId) || editId <= 0) {
                return;
            }
            url.searchParams.delete('edit_question');
            window.history.replaceState({}, '', url);
            editQ({ id: editId });
        });

        function toggleFilter(header) {
            const toolbar = header.closest('.qb-toolbar') || header.closest('.qg-toolbar');
            const content = toolbar.querySelector('.qb-toolbar-content') || toolbar.querySelector('.qg-toolbar-content');
            const icon = toolbar.querySelector('.qb-toolbar-title i') || toolbar.querySelector('.qg-toolbar-title i');
            
            if (content.classList.contains('show')) {
                content.style.maxHeight = '0px';
                content.classList.remove('show');

                if (icon) icon.style.transform = 'rotate(0deg)';
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
                content.classList.add('show');

                if (icon) icon.style.transform = 'rotate(180deg)';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('qbFilterForm');

            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitQuestionBankFilterAjax(filterForm);
                });
            }

            document.addEventListener('click', function(e) {
                const link = e.target.closest('.qb-pagination a, .qb-toolbar-clear, .qb-active-pill-remove');

                if (link && link.href) {
                    e.preventDefault();
                    submitQuestionBankFilterAjax(null, link.href);
                }
            });

            window.addEventListener('popstate', function() {
                submitQuestionBankFilterAjax(null, window.location.href);
            });
        });

        function submitQuestionBankFilterAjax(form, targetUrl) {
            const formEl = form || document.getElementById('qbFilterForm');
            let fetchUrl = targetUrl;

            if (!fetchUrl && formEl) {
                const formData = new FormData(formEl);
                const params = new URLSearchParams();

                for (const [key, val] of formData.entries()) {
                    if (val !== null && val !== '') {
                        params.append(key, val);
                    }
                }
                fetchUrl = formEl.action + (params.toString() ? '?' + params.toString() : '');
            }

            if (!fetchUrl) return;

            const mainContainer = document.querySelector('.qb-table-wrap') || document.querySelector('.qb-empty-state') || document.querySelector('.qb-list-meta');

            if (mainContainer) {
                mainContainer.style.opacity = '0.4';
                mainContainer.style.pointerEvents = 'none';
                mainContainer.style.transition = 'opacity 0.2s ease';
            }

            fetch(fetchUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newStats = doc.querySelector('.center-stat-cards');
                const oldStats = document.querySelector('.center-stat-cards');

                if (newStats && oldStats) {
                    oldStats.innerHTML = newStats.innerHTML;
                }

                const newFormHeader = doc.querySelector('#qbFilterForm .qb-toolbar-header');
                const oldFormHeader = document.querySelector('#qbFilterForm .qb-toolbar-header');

                if (newFormHeader && oldFormHeader) {
                    oldFormHeader.innerHTML = newFormHeader.innerHTML;
                    oldFormHeader.style.display = newFormHeader.style.display;
                }

                const newActions = doc.querySelector('#qbFilterForm .qb-list-bar-actions');
                const oldActions = document.querySelector('#qbFilterForm .qb-list-bar-actions');

                if (newActions && oldActions) {
                    oldActions.innerHTML = newActions.innerHTML;
                }

                const newMeta = doc.querySelector('.qb-list-meta');
                const oldMeta = document.querySelector('.qb-list-meta');

                if (newMeta && oldMeta) {
                    oldMeta.innerHTML = newMeta.innerHTML;
                }

                const newTable = doc.querySelector('.qb-table-wrap') || doc.querySelector('.qb-empty-state');
                const oldTable = document.querySelector('.qb-table-wrap') || document.querySelector('.qb-empty-state');

                if (newTable && oldTable) {
                    oldTable.outerHTML = newTable.outerHTML;
                }

                const newPag = doc.querySelector('.qb-pagination');
                const oldPag = document.querySelector('.qb-pagination');

                if (newPag && oldPag) {
                    oldPag.outerHTML = newPag.outerHTML;
                } else if (!newPag && oldPag) {
                    oldPag.remove();
                } else if (newPag && !oldPag) {
                    const tableWrapNow = document.querySelector('.qb-table-wrap') || document.querySelector('.qb-empty-state');

                    if (tableWrapNow) {
                        tableWrapNow.insertAdjacentHTML('afterend', newPag.outerHTML);
                    }
                }

                window.history.pushState({}, '', fetchUrl);
            })
            .catch(err => {
                console.error('AJAX filter error:', err);
                window.location.href = fetchUrl;
            })
            .finally(() => {
                const mainContainerNow = document.querySelector('.qb-table-wrap') || document.querySelector('.qb-empty-state') || document.querySelector('.qb-list-meta');

                if (mainContainerNow) {
                    mainContainerNow.style.opacity = '1';
                    mainContainerNow.style.pointerEvents = '';
                }
            });
        }

        (function() {
            if (window.BroadcastChannel) {
                const bc = new BroadcastChannel('vku_data_updates');
                bc.onmessage = function() { fetchFilterResults(window.location.href); };
            }

            window.addEventListener('storage', function(e) {
                if (e.key === 'vku_item_updated') fetchFilterResults(window.location.href);
            });
            window.addEventListener('focus', function() {
                const lastUpdated = localStorage.getItem('vku_item_updated');
                
                if (lastUpdated && (!window._lastHandledUpdate || parseInt(lastUpdated) > window._lastHandledUpdate)) {
                    window._lastHandledUpdate = parseInt(lastUpdated);
                    fetchFilterResults(window.location.href);
                }
            });
        })();
    </script>
@endsection
@stop

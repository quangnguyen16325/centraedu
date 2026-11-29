@extends('trungtam.center_admin_master')

@section('title', 'Chương trình đào tạo')

@section('content')

<style>
    .pg-header {
        background: linear-gradient(135deg, #7c3aed, #8b5cf6);
        border-radius: 16px;
        padding: 24px 28px;
        color: #fff;
        margin-bottom: 20px;
        box-shadow: 0 8px 24px rgba(124, 58, 237, .25);
        position: relative;
        overflow: hidden
    }

    .pg-header::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -40px;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(255, 255, 255, .1), transparent 70%);
        border-radius: 50%
    }

    .pg-header h3 {
        margin: 0 0 4px;
        font-weight: 800;
        font-size: 20px;
        position: relative
    }

    .pg-header p {
        margin: 0;
        opacity: .65;
        font-size: 13px;
        position: relative
    }

    .pg-statss {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 16px;
        position: relative
    }

    .pg-stat {
        background: rgba(255, 255, 255, .12);
        border-radius: 10px;
        padding: 12px 14px;
        text-align: center;
        backdrop-filter: blur(4px)
    }

    .pg-stat .n {
        font-size: 22px;
        font-weight: 800;
        color: #fff
    }

    .pg-stat .l {
        font-size: 10px;
        color: rgba(255, 255, 255, .6);
        margin-top: 2px
    }

    .pg-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        cursor: pointer;
        transition: transform .2s
    }

    .pg-icon:hover {
        transform: scale(1.1)
    }

    .pg-filter-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        align-items: center;
    }

    .pg-filter-bar .pg-filter-input {
        transition: all 0.2s ease !important;
        outline: none !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        padding: 0 12px !important;
        width: 100% !important;
        font-size: 13px !important;
        background-color: #f8fafc !important;
        height: 36px !important;
        line-height: 34px !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        vertical-align: middle !important;
    }

    .pg-filter-bar .pg-filter-input:focus {
        outline: none !important;
        border-color: #64748b !important;
        background-color: #fff !important;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15) !important;
    }

    .pg-filter-bar .pg-filter-btn {
        height: 36px !important;
        line-height: 36px !important;
        padding: 0 16px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-sizing: border-box !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        margin: 0 !important;
        vertical-align: middle !important;
        text-decoration: none !important;
        outline: none !important;
    }

    .pg-filter-bar .pg-filter-btn-submit {
        background: var(--primary-color, #1E3A8A) !important;
        color: #fff !important;
        border: none !important;
    }

    .pg-filter-bar .pg-filter-btn-submit:hover {
        background: var(--primary-dark, #172554) !important;
        color: #fff !important;
    }

    .pg-filter-bar .pg-filter-btn-reset {
        background: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        color: #64748b !important;
    }

    .pg-filter-bar .pg-filter-btn-reset:hover {
        background: #e2e8f0 !important;
        color: #334155 !important;
    }

    .pg-info {
        flex: 1;
        min-width: 0
    }

    .pg-name {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        transition: color .15s
    }

    .pg-name:hover {
        color: #7c3aed
    }

    .pg-meta {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        gap: 10px;
        margin-top: 2px;
        flex-wrap: wrap
    }

    .pg-actions {
        display: flex;
        gap: 6px;
        flex-shrink: 0
    }

    .pg-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600
    }

    .pg-badge-active {
        background: #d1fae5;
        color: #065f46
    }

    .pg-badge-draft {
        background: #fef3c7;
        color: #92400e
    }

    .pg-badge-archived {
        background: #f1f5f9;
        color: #64748b
    }

    .qb-toolbar {
        position: relative;
        z-index: 50;
    }
    .qb-toolbar.is-expanded,
    .qb-toolbar.is-filter-open,
    .qb-toolbar:focus-within {
        z-index: 1000 !important;
    }
    .qb-toolbar-content.show {
        overflow: visible !important;
    }

    .pg-toolbar {
        display: flex;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
        align-items: center;
    }

    .pg-btn {
        height: 38px;
        box-sizing: border-box !important;
        padding: 0 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all .15s
    }

    .pg-btn-primary {
        background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-light, #3B82F6));
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), .3)
    }

    .pg-btn-primary:hover {
        transform: translateY(-1px);
        color: #fff !important;
        text-decoration: none
    }

    .pg-btn-success {
        background: var(--primary-color, #1E3A8A);
        color: #1E3A8A !important
    }

    .pg-btn-success:hover {
        background: var(--primary-dark, #172554);
        color: #1E3A8A !important;
        text-decoration: none
    }

    .pg-btn-outline {
        background: #fff;
        color: var(--primary-color, #1E3A8A) !important;
        border: 1.5px solid var(--primary-color, #1E3A8A)
    }

    .pg-btn-outline:hover {
        border-color: var(--primary-color, #1E3A8A);
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.05);
        color: var(--primary-color, #1E3A8A) !important;
        text-decoration: none
    }

    .pg-btn-sm {
        padding: 5px 12px;
        font-size: 11px;
        border-radius: 8px
    }

    .pg-btn-danger {
        background: #fee2e2;
        color: #dc2626;
        border: none
    }

    .pg-btn-danger:hover {
        background: #fca5a5
    }

    .pg-btn-view {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff;
        border: none
    }

    .pg-btn-view:hover {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff
    }

    .pg-btn-learn-sm {
        background: linear-gradient(135deg, #059669, #10b981);
        color: #fff;
        border: none
    }

    .pg-btn-learn-sm:hover {
        background: linear-gradient(135deg, #047857, #059669);
        color: #fff
    }

    .pg-import-card {
        background: #fff;
        border-radius: 14px;
        border: 1.5px dashed #c4b5fd;
        padding: 24px;
        margin-bottom: 16px;
        text-align: center
    }

    .pg-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, .5);
        z-index: 9999;
        backdrop-filter: blur(3px);
        overflow-y: auto;
        padding: 40px 0
    }

    .pg-overlay.show {
        display: flex !important;
        align-items: center;
        justify-content: center
    }

    .pg-modal {
        background: #fff;
        border-radius: 16px;
        width: 96%;
        max-width: 860px;
        max-height: 92vh;
        overflow-y: auto;
        box-shadow: 0 25px 60px rgba(0, 0, 0, .3);
        margin: auto;
        animation: pgSlideIn .25s ease
    }

    @keyframes pgSlideIn {
        from {
            opacity: 0;
            transform: scale(.96) translateY(20px)
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0)
        }
    }

    .pg-modal-head {
        background: linear-gradient(135deg, #7c3aed, #8b5cf6);
        color: #fff;
        padding: 20px 24px;
        border-radius: 16px 16px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center
    }

    .pg-modal-head h4 {
        margin: 0;
        font-weight: 700;
        color: inherit;
    }

    .pg-modal-body {
        padding: 24px
    }

    .pg-form-group {
        margin-bottom: 14px
    }

    .pg-form-group label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block
    }

    .pg-form-group .form-control {
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        padding: 9px 14px;
        font-size: 13px;
        width: 100%
    }

    .pg-form-group .form-control:focus {
        border-color: #8b5cf6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12)
    }

    .pg-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px
    }

    /* Tag input */
    .pg-tag-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 6px 10px;
        min-height: 40px;
        align-items: center;
        cursor: text;
        transition: border .2s
    }

    .pg-tag-wrap:focus-within {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12)
    }

    .pg-tag-pill {
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        color: #6d28d9;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 4px;
        animation: pgTagIn .2s ease
    }

    @keyframes pgTagIn {
        from {
            opacity: 0;
            transform: scale(.8)
        }

        to {
            opacity: 1;
            transform: scale(1)
        }
    }

    .pg-tag-pill .pg-tag-x {
        cursor: pointer;
        font-size: 14px;
        line-height: 1;
        opacity: .6;
        transition: opacity .15s
    }

    .pg-tag-pill .pg-tag-x:hover {
        opacity: 1;
        color: #dc2626
    }

    .pg-tag-input {
        border: none;
        outline: none;
        font-size: 13px;
        flex: 1;
        min-width: 80px;
        padding: 3px 0;
        background: transparent
    }

    .pg-tag-suggest {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
        max-height: 180px;
        overflow-y: auto;
        z-index: 10;
        margin-top: 4px;
        display: none
    }

    .pg-tag-suggest.show {
        display: block
    }

    .pg-tag-suggest-item {
        padding: 8px 14px;
        font-size: 13px;
        cursor: pointer;
        transition: background .15s
    }

    .pg-tag-suggest-item:hover,
    .pg-tag-suggest-item.active {
        background: #f3f0ff;
        color: #6d28d9
    }

    /* Ma validation */
    .pg-ma-feedback {
        font-size: 11px;
        margin-top: 4px;
        font-weight: 600
    }

    .pg-ma-feedback.ok {
        color: #059669
    }

    .pg-ma-feedback.err {
        color: #dc2626
    }

    /* ═══ Detail Modal ═══ */

    .dtl-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, .6);
        z-index: 10000;
        justify-content: center;
        align-items: flex-start;
        padding: 24px;
        backdrop-filter: blur(6px);
        overflow-y: auto
    }

    .dtl-overlay.show {
        display: flex
    }

    .dtl-modal {
        background: #f8fafc;
        border-radius: 20px;
        width: 100%;
        max-width: 960px;
        margin: auto;
        box-shadow: 0 32px 80px rgba(0, 0, 0, .35);
        overflow: hidden;
        animation: dtlSlideIn .35s ease
    }

    @keyframes dtlSlideIn {
        from {
            opacity: 0;
            transform: translateY(30px) scale(.97)
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1)
        }
    }

    .dtl-hero {
        position: relative;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        padding: 28px 32px;
        color: #fff;
        overflow: hidden
    }

    .dtl-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -15%;
        width: 50%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, .08) 0%, transparent 70%);
        pointer-events: none
    }

    .dtl-hero-flex {
        display: flex;
        gap: 20px;
        align-items: flex-start;
        position: relative;
        z-index: 1
    }

    .dtl-thumb {
        width: 130px;
        height: 98px;
        border-radius: 12px;
        object-fit: cover;
        background: #fff;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .2);
        flex-shrink: 0
    }

    .dtl-thumb-ph {
        width: 130px;
        height: 98px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        flex-shrink: 0;
        backdrop-filter: blur(4px)
    }

    .dtl-hero h2 {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.3;
        color: inherit;
    }

    .dtl-hero-desc {
        opacity: .82;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 8px;
        max-height: 40px;
        overflow: hidden
    }

    .dtl-hero-meta {
        opacity: .7;
        font-size: 11px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap
    }

    .dtl-hero-stats {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 12px
    }

    .dtl-hstat {
        background: rgba(255, 255, 255, .15);
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        gap: 4px
    }

    .dtl-close {
        position: absolute;
        top: 16px;
        right: 20px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .15);
        border: none;
        color: #fff;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all .2s;
        z-index: 2
    }

    .dtl-close:hover {
        background: rgba(255, 255, 255, .3);
        transform: scale(1.1)
    }

    .dtl-hero-actions {
        position: absolute;
        bottom: 20px;
        right: 24px;
        display: flex;
        gap: 8px;
        z-index: 2
    }

    .dtl-btn-learn {
        background: #fff;
        color: #6366f1;
        padding: 10px 22px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        transition: all .2s;
        border: none
    }

    .dtl-btn-learn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, .25);
        color: #6366f1;
        text-decoration: none
    }

    .dtl-btn-edit {
        background: rgba(255, 255, 255, .2);
        color: #fff;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: none;
        transition: all .15s
    }

    .dtl-btn-edit:hover {
        background: rgba(255, 255, 255, .35);
        color: #fff;
        text-decoration: none
    }

    .dtl-tabs {
        display: flex;
        border-bottom: 2px solid #e2e8f0;
        background: #fff;
        padding: 0 24px;
        overflow-x: auto
    }

    .dtl-tab {
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        white-space: nowrap;
        transition: all .2s;
        display: flex;
        align-items: center;
        gap: 5px
    }

    .dtl-tab.active {
        color: #6366f1;
        border-bottom-color: #6366f1;
        font-weight: 600
    }

    .dtl-tab:hover {
        color: #6366f1
    }

    .dtl-tab i {
        font-size: 12px
    }

    .dtl-content {
        background: #fff;
        padding: 24px 28px;
        min-height: 260px
    }

    .dtl-panel {
        display: none;
        animation: dtlFadeIn .25s ease
    }

    .dtl-panel.active {
        display: block
    }

    @keyframes dtlFadeIn {
        from {
            opacity: 0;
            transform: translateY(8px)
        }

        to {
            opacity: 1;
            transform: translateY(0)
        }
    }

    .dtl-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 14px
    }

    .dtl-card h4 {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 10px;
        display: flex;
        align-items: center;
        gap: 6px
    }

    .dtl-desc {
        color: #475569;
        font-size: 13px;
        line-height: 1.7
    }

    .dtl-hp-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        border-left: 3px solid #6366f1;
        margin-bottom: 6px;
        background: #fff;
        border-radius: 0 8px 8px 0;
        transition: background .15s;
        font-size: 13px
    }

    .dtl-hp-item:hover {
        background: #eef2ff
    }

    .dtl-cdr-item {
        padding: 8px 12px;
        border-left: 3px solid #10b981;
        margin-bottom: 6px;
        background: #f0fdf4;
        border-radius: 0 8px 8px 0;
        font-size: 13px
    }

    .dtl-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px
    }

    .dtl-info-row {
        display: flex;
        gap: 8px;
        padding: 6px 0;
        border-bottom: 1px dotted #e2e8f0;
        font-size: 13px
    }

    .dtl-info-lbl {
        color: #94a3b8;
        font-weight: 500;
        min-width: 110px;
        flex-shrink: 0
    }

    .dtl-info-val {
        color: #1e293b;
        font-weight: 600;
        flex: 1
    }

    .dtl-faq-item {
        margin-bottom: 10px
    }

    .dtl-faq-q {
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        padding: 10px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        transition: all .15s
    }

    .dtl-faq-q:hover {
        background: #eef2ff;
        border-color: #c4b5fd
    }

    .dtl-faq-a {
        padding: 10px 14px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
        display: none;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 8px 8px
    }

    .dtl-faq-a.show {
        display: block
    }

    .dtl-lesson-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 6px;
        background: #fff;
        font-size: 13px
    }

    .dtl-lesson-icon {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0
    }

    .dtl-lesson-icon.video {
        background: #dbeafe;
        color: #2563eb
    }

    .dtl-lesson-icon.audio {
        background: #fce7f3;
        color: #db2777
    }

    .dtl-lesson-icon.scorm {
        background: #dcfce7;
        color: #16a34a
    }

    .dtl-lesson-icon.default {
        background: #f1f5f9;
        color: #64748b
    }

    .dtl-version-timeline {
        border-left: 3px solid #6366f1;
        padding-left: 16px;
        margin-left: 8px
    }

    .dtl-version-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #6366f1;
        position: absolute;
        left: -23px;
        top: 4px
    }

    .dtl-version-item {
        position: relative;
        margin-bottom: 16px
    }

    .dtl-version-badge {
        display: inline-block;
        background: #dbeafe;
        color: #1d4ed8;
        padding: 2px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600
    }

    .dtl-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px;
        color: #94a3b8;
        flex-direction: column;
        gap: 12px
    }

    .dtl-loading .spinner {
        width: 36px;
        height: 36px;
        border: 3px solid #e2e8f0;
        border-top-color: #6366f1;
        border-radius: 50%;
        animation: spin .7s linear infinite
    }

    @keyframes spin {
        to {
            transform: rotate(360deg)
        }
    }

    .dtl-empty {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
        font-size: 13px
    }

    .dtl-contact-row {
        display: flex;
        gap: 12px;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px
    }

    .dtl-contact-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0
    }

    .pg-grid#programGrid {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 20px;
        align-items: stretch;
        justify-content: flex-start !important;
    }

    .pg-grid#programGrid > .pg-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        transition: transform .25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow .25s cubic-bezier(0.4, 0, 0.2, 1), border-color .25s ease;
        margin-bottom: 0;
        padding: 0;
        overflow: hidden;
        position: relative;
        text-align: left;
        z-index: 1;
        flex: 0 0 calc((100% - 60px) / 4) !important;
        width: calc((100% - 60px) / 4) !important;
        max-width: calc((100% - 60px) / 4) !important;
        min-width: 0;
    }

    .pg-card:hover {
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.09);
        transform: translateY(-4px);
        border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.22);
    }

    .pg-cover {
        height: 145px;
        position: relative;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        background-color: #f1f5f9;
        border-radius: 16px 16px 0 0;
        overflow: hidden;
    }

    .pg-status-dropdown {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 10;
    }

    .pg-status-badge {
        height: 28px;
        padding: 0 12px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s ease;
    }

    .pg-status-badge:hover {
        transform: translateY(-1px) scale(1.03);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
    }

    .pg-status-badge i {
        font-size: 13px;
    }

    .pg-status-menu {
        display: none;
        position: absolute;
        top: 34px;
        right: 0;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
        border: 1px solid #e2e8f0;
        width: 140px;
        z-index: 100;
        padding: 6px;
        text-align: left;
    }

    .pg-status-menu.is-portal {
        position: fixed;
        z-index: 100050;
    }

    .pg-cover-overlay {
        position: absolute !important;
        bottom: 10px !important;
        left: 10px !important;
        right: auto !important;
        background: transparent !important;
        padding: 0 !important;
        z-index: 2 !important;
    }

    .pg-cover-overlay span {
        background: rgba(15, 23, 42, 0.75) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
    }

    .pg-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        gap: 0;
    }

    .pg-body-top {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        margin-bottom: 6px;
        gap: 10px;
    }

    .pg-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
        text-decoration: none;
        line-height: 1.35;
        text-align: left;
        overflow-wrap: anywhere;
        display: block;
        margin: 0;
        transition: color .2s ease;
    }

    .pg-title:hover {
        color: var(--primary-color, #1E3A8A);
        text-decoration: none;
    }

    .pg-actions {
        display: flex;
        gap: 5px;
        align-items: center;
        align-self: flex-end;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .pg-act-btn {
        width: 30px;
        height: 30px;
        min-width: 30px;
        min-height: 30px;
        padding: 0 !important;
        margin: 0;
        border: 1px solid transparent;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .15s ease;
        text-decoration: none;
        box-sizing: border-box;
        outline: none;
        line-height: 1;
        font-family: inherit;
        appearance: none;
        -webkit-appearance: none;
    }

    .pg-act-btn i {
        font-size: 13px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        width: auto;
        height: auto;
    }

    .pg-act-btn-learn {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #10b981 !important;
    }
    .pg-act-btn-learn:hover {
        background: #d1fae5;
        border-color: #34d399;
        color: #047857 !important;
    }

    .pg-act-btn-edit {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #ea580c !important;
    }
    .pg-act-btn-edit:hover {
        background: #ffedd5;
        border-color: #fb923c;
        color: #c2410c !important;
    }

    .pg-act-btn-view {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #64748b !important;
    }
    .pg-act-btn-view:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #334155 !important;
    }

    .pg-act-btn-del {
        background: #fef2f2;
        border-color: #fecaca;
        color: #ef4444 !important;
    }
    .pg-act-btn-del:hover {
        background: #fee2e2;
        border-color: #fca5a5;
        color: #b91c1c !important;
    }

    .pg-code-row {
        display: flex;
        align-items: center;
        margin-top: 0;
        margin-bottom: 4px;
    }

    .pg-code-pill {
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        line-height: 1.3;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pg-author-row {
        display: flex;
        align-items: center;
        margin-top: 0;
        margin-bottom: 6px;
    }

    .pg-author-tag {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pg-desc {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-top: 0;
        margin-bottom: 10px;
    }

    .pg-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        margin-top: auto;
    }

    .pg-footer {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 18px;
        min-height: 18px;
    }

    .pg-view-bar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-bottom: 14px;
    }

    @media (min-width: 768px) {
        #program-filter-form .center-filter-fields > .pg-sort-filter {
            flex: 0 0 210px !important;
            min-width: 210px !important;
            max-width: 210px !important;
        }
    }

    .pg-view-mode-toggle {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        height: 40px;
        padding: 3px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .03);
    }

    .pg-view-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 12px;
        height: 32px;
        border-radius: 7px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .pg-view-button:hover {
        color: var(--primary-color, #1E3A8A);
        background: #f8fafc;
        text-decoration: none;
    }

    .pg-view-button.is-active {
        color: #fff;
        background: var(--primary-color, #1E3A8A);
        box-shadow: 0 2px 6px rgba(var(--primary-rgb, 30, 58, 138), .25);
    }

    .pg-view-button.is-active:hover {
        color: #fff;
        background: var(--primary-dark, #172554);
    }

    #programGrid .pg-card-info,
    #programGrid .pg-card-summary {
        min-width: 0;
    }

    #programGrid .pg-card-summary {
        margin-top: auto;
    }

    #programGrid .pg-actions {
        align-self: stretch !important;
        justify-content: flex-end;
        width: 100%;
        margin: 12px 0 0 !important;
        padding-top: 12px !important;
        border-top: 1px solid #edf1f6;
    }

    #programGrid.pg-grid--list {
        flex-direction: column;
        flex-wrap: nowrap !important;
        gap: 12px;
    }

    #programGrid.pg-grid.pg-grid--list > .pg-card {
        flex: 0 0 100% !important;
        flex-direction: row !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    #programGrid.pg-grid--list .pg-cover {
        flex: 0 0 156px;
        width: 156px;
        height: auto !important;
        min-height: 140px;
        margin: 12px 0 12px 12px;
        border-radius: 10px;
    }

    #programGrid.pg-grid--list .pg-body {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) 240px;
        align-items: center;
        gap: 10px 24px !important;
        min-width: 0;
    }

    #programGrid.pg-grid--list .pg-card-info {
        grid-row: 1 / 3;
    }

    #programGrid.pg-grid--list .pg-title {
        font-size: 16px !important;
        line-height: 1.5 !important;
    }

    #programGrid.pg-grid--list .pg-card-summary {
        margin-top: 0;
        align-self: end;
    }

    #programGrid.pg-grid--list .pg-stats {
        flex-wrap: wrap;
        justify-content: flex-end !important;
        gap: 6px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
    }

    #programGrid.pg-grid--list .pg-footer {
        display: flex;
        flex-direction: column;
        align-items: flex-end !important;
        gap: 3px;
        height: auto;
        margin-top: 10px;
        padding-top: 0 !important;
        color: #64748b !important;
    }

    #programGrid.pg-grid--list .pg-actions {
        grid-column: 2;
        align-self: start !important;
        justify-content: flex-end;
        margin: 0 !important;
        padding: 0 !important;
        border: 0;
    }

    @media (max-width: 1199px) {
        #programGrid.pg-grid--list .pg-cover {
            flex-basis: 150px;
            width: 150px;
        }

        #programGrid.pg-grid--list .pg-body {
            grid-template-columns: minmax(0, 1fr) 220px;
            gap: 10px 16px !important;
        }

        #programGrid.pg-grid--list .pg-card-info {
            grid-row: 1 / 3;
        }

        #programGrid.pg-grid--list .pg-actions {
            grid-column: 2;
        }
    }

    @media (max-width: 650px) {
        #programGrid.pg-grid.pg-grid--list > .pg-card {
            display: grid !important;
            grid-template-columns: 120px minmax(0, 1fr);
            gap: 12px;
            padding: 12px;
            align-items: start;
        }

        #programGrid.pg-grid--list .pg-cover {
            width: 120px;
            height: 120px !important;
            min-height: 0;
            margin: 0;
        }

        #programGrid.pg-grid--list .pg-status-dropdown {
            top: 6px !important;
            right: 6px !important;
        }

        #programGrid.pg-grid--list .pg-status-badge {
            padding: 3px 7px !important;
            font-size: 10px !important;
        }

        #programGrid.pg-grid--list .pg-cover-overlay {
            left: 6px !important;
            bottom: 6px !important;
        }

        #programGrid.pg-grid--list .pg-cover-overlay span {
            padding: 4px 6px !important;
            font-size: 10px !important;
        }

        #programGrid.pg-grid--list .pg-body {
            display: contents !important;
        }

        #programGrid.pg-grid--list .pg-card-info {
            grid-row: auto;
        }

        #programGrid.pg-grid--list .pg-card-summary {
            grid-column: 1 / -1;
            margin-top: 0;
            align-self: stretch;
        }

        #programGrid.pg-grid--list .pg-stats {
            justify-content: flex-start !important;
        }

        #programGrid.pg-grid--list .pg-footer {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: flex-start !important;
            gap: 4px 16px;
            margin-top: 8px;
            align-items: flex-start !important;
        }

        #programGrid.pg-grid--list .pg-actions {
            grid-column: 1 / -1;
            align-self: stretch !important;
            justify-content: flex-end;
            margin-top: 0 !important;
            padding-top: 10px !important;
            border-top: 1px solid #edf1f6;
        }
    }


    .qb-toolbar {
        margin-bottom: 20px;
        background: #ffffff;
        padding: 0;
        border: 1px solid rgba(226, 232, 240, .9);
        border-radius: 20px;
        box-shadow: none;
        display: flex;
        flex-direction: column;
        overflow: visible;
        position: relative;
        z-index: 2;
    }

    .qb-toolbar:not(.is-filter-open) {
        overflow: hidden;
    }

    .qb-toolbar-header {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 14px 18px;
        border: 0;
        border-bottom: 0;
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        text-align: left;
    }

    .qb-toolbar.is-filter-open .qb-toolbar-header {
        border-radius: 12px 12px 0 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .qb-toolbar-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: -.2px;
    }

    .qb-toolbar-title > i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: var(--primary-color);
        box-shadow: 0 3px 8px rgba(var(--primary-rgb), .24);
        color: #fff;
        font-size: 13px;
    }

    .qb-toolbar-content {
        display: none;
        max-height: 0;
        height: 0;
        margin: 0;
        padding: 0;
        overflow: hidden;
        opacity: 0;
        transition: max-height .35s cubic-bezier(.4, 0, .2, 1), opacity .3s ease;
    }

    .qb-toolbar-content.show {
        display: block;
        height: auto;
        max-height: 600px;
        overflow: visible;
        opacity: 1;
    }

    .qb-filter-group {
        padding: 18px 24px;
    }

    .qb-filter-group-label {
        margin-bottom: 12px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .qb-filter-group-fields {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 10px;
    }

    .qb-toolbar-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 24px;
        border-top: 1px solid #e2e8f0;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .qb-toolbar-search {
        display: flex;
        flex: 1;
        max-width: 480px;
    }

    .qb-toolbar-search input {
        width: 100%;
        height: 40px;
        min-width: 0;
        padding: 0 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .qb-toolbar-actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
    }

    .qb-btn-primary,
    .qb-toolbar-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        min-height: 40px;
        max-height: 40px;
        box-sizing: border-box;
        margin: 0;
        padding: 0 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        text-decoration: none !important;
    }

    .qb-btn-primary {
        border: 0;
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        color: #fff;
    }

    .qb-toolbar-clear {
        border: 1.5px solid rgba(var(--primary-rgb), .3);
        background: #fff;
        color: var(--primary-color);
    }

    @media (max-width: 767px) {
        .qb-toolbar-header {
            padding: 14px 18px;
        }

        .qb-filter-group,
        .qb-toolbar-footer {
            padding: 16px;
        }

        .qb-filter-group-fields {
            grid-template-columns: minmax(0, 1fr);
        }

        .qb-toolbar-footer {
            align-items: stretch;
            flex-wrap: wrap;
        }

        .qb-toolbar-search,
        .qb-toolbar-actions {
            width: 100%;
            max-width: none;
        }

        .qb-toolbar-actions > * {
            flex: 1 1 0;
        }
    }
    @media (max-width: 1399px) {
        .pg-grid#programGrid > .pg-card {
            flex-basis: calc((100% - 40px) / 3) !important;
            width: calc((100% - 40px) / 3) !important;
            max-width: calc((100% - 40px) / 3) !important;
        }
    }
    @media (max-width: 991px) {
        .pg-grid#programGrid > .pg-card {
            flex-basis: calc((100% - 20px) / 2) !important;
            width: calc((100% - 20px) / 2) !important;
            max-width: calc((100% - 20px) / 2) !important;
        }
    }
    @media (max-width: 600px) {
        .pg-header {
            padding: 16px !important;
        }
        .pg-header h3 {
            font-size: 18px !important;
        }
        .pg-grid#programGrid {
            gap: 12px !important;
        }
        .pg-grid#programGrid > .pg-card {
            flex-basis: 100% !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .pg-form-row {
            grid-template-columns: 1fr !important;
        }
        .dtl-hero {
            padding: 16px !important;
        }
        .dtl-hero-flex {
            flex-direction: column !important;
        }
        .dtl-thumb, .dtl-thumb-ph {
            width: 100% !important;
            height: auto !important;
        }
        .dtl-overlay {
            padding: 16px !important;
        }
    }
</style>

<div class="order-page">
    <x-center.page-header
        title="Chương trình đào tạo"
        description="Quản lý các chương trình đào tạo ngắn hạn"
        icon="fa-graduation-cap"
    >
        <x-slot name="actions">
            <a href="/admincp/center/chuong-trinh/them" class="center-page-header-btn center-page-header-btn--primary">
                <i class="fa fa-plus"></i> <span>Thêm mới</span>
            </a>
            <a href="/admincp/center/chuong-trinh/import" class="center-page-header-btn">
                <i class="fa fa-upload"></i> <span>Import mẫu</span>
            </a>
            <a href="https://docs.google.com/spreadsheets/d/1s9ni5JVAtCVo7h1YtfDw4V3ngZWjOuHS/export?format=xlsx" class="center-page-header-btn">
                <i class="fa fa-download"></i> <span>Tải file mẫu</span>
            </a>
            <a href="/admincp/center/chuong-trinh/phien-ban" class="center-page-header-btn">
                <i class="fa fa-tags"></i> <span>Phiên bản CT</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="[
        ['count' => $programStats['programs'] ?? $programs->total(), 'label' => 'Tổng CT', 'icon' => 'fa-graduation-cap', 'type' => 'primary'],
        ['count' => $programStats['classes'] ?? 0, 'label' => 'Lớp học', 'icon' => 'fa-users', 'type' => 'success'],
        ['count' => $programStats['students'] ?? 0, 'label' => 'Học viên', 'icon' => 'fa-user', 'type' => 'warning']
    ]" />

    <x-center.filter-bar
        action="/admincp/center/chuong-trinh"
        id="program-filter-form"
        title="Bộ lọc"
        :collapsible="true"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="request('search')"
        search-placeholder="Tìm kiếm tên hoặc mã chương trình"
        reset-url="/admincp/center/chuong-trinh"
    >
        <x-slot name="fields">
            <input type="hidden" name="view_mode" value="{{ request('view_mode') === 'list' ? 'list' : 'card' }}">
            <x-center.form-select id="filterCategory" name="category_id" :options="$categorySelectOptions" :selected="request('category_id')" placeholder="Danh mục" label="Danh mục" />
            <x-center.form-select id="filterAuthor" name="author" :options="$authorSelectOptions" :selected="request('author')" placeholder="Tác giả" label="Tác giả" />
            <x-center.form-select id="filterStatus" name="status" :options="$statusSelectOptions" :selected="request('status')" placeholder="Trạng thái" label="Trạng thái" />
            <x-center.form-select id="filterTag" name="tag" :options="$tagSelectOptions ?? []" :selected="request('tag')" placeholder="Tất cả tag" label="Tag" />
            <x-center.form-select class="pg-sort-filter" id="sortDate" name="sort" :options="$sortSelectOptions" :selected="request('sort', 'desc')" placeholder="Sắp xếp" label="Sắp xếp" />
        </x-slot>
    </x-center.filter-bar>

    <div class="pg-view-bar">
        <nav class="pg-view-mode-toggle" aria-label="Kiểu hiển thị chương trình">
            <a href="{{ request()->fullUrlWithQuery(['view_mode' => 'card']) }}" class="pg-view-button {{ request('view_mode') === 'list' ? '' : 'is-active' }}" title="Dạng lưới" aria-label="Hiển thị dạng lưới" @if(request('view_mode') !== 'list') aria-current="page" @endif><i class="fa fa-th-large" aria-hidden="true"></i><span>Lưới</span></a>
            <a href="{{ request()->fullUrlWithQuery(['view_mode' => 'list']) }}" class="pg-view-button {{ request('view_mode') === 'list' ? 'is-active' : '' }}" title="Dạng danh sách" aria-label="Hiển thị dạng danh sách" @if(request('view_mode') === 'list') aria-current="page" @endif><i class="fa fa-list" aria-hidden="true"></i><span>Danh sách</span></a>
        </nav>
    </div>

<div id="program-list-content" aria-live="polite">
@if ($programs->isEmpty())
    <div class="pg-empty-programs">
        <i class="fa fa-graduation-cap"></i>
        <div>Không tìm thấy chương trình phù hợp với bộ lọc.</div>
        <small>Thử thay đổi điều kiện hoặc đặt lại bộ lọc để xem toàn bộ chương trình.</small>
    </div>
@else
<div class="pg-grid {{ request('view_mode') === 'list' ? 'pg-grid--list' : '' }}" id="programGrid">

    @foreach ($programs as $p)
    <x-center.program-card :program="$p" />
    @endforeach

    <x-center.empty-state
        id="noResultFound"
        icon="fa-search"
        title="Không tìm thấy chương trình phù hợp"
        description="Thử thay đổi từ khóa tìm kiếm hoặc điều kiện lọc."
        style="display: none; grid-column: 1 / -1; margin-top: 10px;"
    />

</div>

</div>

@if ($programs->hasPages())
    <x-center.pagination :paginator="$programs" :query="request()->query()" item-label="chương trình" />
@endif

@endif
</div>

{{-- Edit Modal --}}

<div class="pg-overlay" id="editOverlay" onclick="if(event.target===this)closeEditModal()">
    <div class="pg-modal">
        <div class="pg-modal-head">
            <h4><i class="fa fa-pencil-square-o"></i> Sửa chương trình</h4>
            <button onclick="closeEditModal()"
                style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;line-height:1">&times;</button>
        </div>

        <form id="editForm" method="POST">
            @csrf
            <div class="pg-modal-body">
                <div class="pg-form-row">
                    <div class="pg-form-group">
                        <label>Mã CT</label>
                        <input type="text" class="form-control" name="ma" id="eMa"
                            placeholder="VD: CT202604-0001">
                        <div id="eMaFeedback" class="pg-ma-feedback"></div>
                    </div>
                    <div class="pg-form-group"><label>Tên chương trình *</label><input type="text"
                            class="form-control" name="ten" id="eTen" required
                            placeholder="Nhập tên chương trình đào tạo"></div>
                </div>
                <div class="pg-form-group"><label>Tác giả</label><input type="text" class="form-control"
                        name="tac_gia" id="eTacGia" placeholder="Tên tác giả / giảng viên phụ trách"></div>
                <div class="pg-form-group"><label>Mục tiêu chương trình</label>
                    <textarea class="form-control" name="muc_tieu" id="eMucTieu" rows="5"
                        placeholder="Mô tả mục tiêu, kết quả mong đợi của chương trình đào tạo..."></textarea>
                </div>
                <div class="pg-form-group"><label>Mô tả</label>
                    <textarea class="form-control" name="mota" id="eMota" rows="3"
                        placeholder="Giới thiệu tổng quan về chương trình..."></textarea>
                </div>
                <div class="pg-form-row">
                    <div class="pg-form-group"><label>Quy định đăng ký</label>
                        <textarea class="form-control" name="quy_dinh_dang_ky" id="eQuyDinh" rows="3"
                            placeholder="Điều kiện tiên quyết, đối tượng tham gia..."></textarea>
                    </div>
                    <div class="pg-form-group"><label>Điều kiện tốt nghiệp</label>
                        <textarea class="form-control" name="dieu_kien_tot_nghiep" id="eDieuKien" rows="3"
                            placeholder="Yêu cầu để hoàn thành chương trình..."></textarea>
                    </div>
                </div>

                <div class="pg-form-row">
                    <div class="pg-form-group" style="position:relative">
                        <label>Tags</label>
                        <input type="hidden" name="tags" id="eTagsHidden">
                        <div class="pg-tag-wrap" id="eTagWrap"
                            onclick="document.getElementById('eTagInput').focus()">
                            <input type="text" class="pg-tag-input" id="eTagInput"
                                placeholder="Nhập tag rồi Enter..." autocomplete="off">
                        </div>
                        <div class="pg-tag-suggest" id="eTagSuggest"></div>
                    </div>

                    <div class="pg-form-group"><label>Trạng thái</label>

                        <select class="form-control" name="trang_thai" id="eTrangThai">

                            <option value="active">🌐 Công khai</option>

                            <option value="archived">🔒 Cá nhân</option>

                        </select>

                    </div>

                </div>

            </div>

            <div style="padding:0 24px 20px;display:flex;justify-content:flex-end;gap:8px">

                <button type="button" onclick="closeEditModal()" class="pg-btn pg-btn-outline">Hủy</button>

                <button type="submit" class="pg-btn pg-btn-primary"><i class="fa fa-save"></i> Lưu</button>

            </div>

        </form>

    </div>

</div>

{{-- ═══════════════════════════════════════════ --}}

{{-- ═══ DETAIL MODAL (6-TAB EDURA STYLE) ═══  --}}

{{-- ═══════════════════════════════════════════ --}}

<div class="dtl-overlay" id="dtlOverlay" onclick="if(event.target===this)closeDetail()">

    <div class="dtl-modal">

        {{-- Hero --}}

        <div class="dtl-hero" id="dtlHero">

            <button class="dtl-close" onclick="closeDetail()">&times;</button>

            <div class="dtl-hero-flex">

                <div id="dtlThumb"></div>

                <div style="flex:1;min-width:0">

                    <h2 id="dtlTitle">—</h2>

                    <div class="dtl-hero-desc" id="dtlDesc"></div>

                    <div class="dtl-hero-meta" id="dtlMeta"></div>

                    <div class="dtl-hero-stats" id="dtlStats"></div>

                </div>

            </div>

            <div class="dtl-hero-actions" id="dtlActions"></div>

        </div>

        {{-- Tabs --}}

        <div class="dtl-tabs" id="dtlTabs">

            <div class="dtl-tab active" data-tab="overview"><i class="fa fa-list-ul"></i> Tổng quan</div>

            <div class="dtl-tab" data-tab="info"><i class="fa fa-info-circle"></i> Thông tin CT</div>

            <div class="dtl-tab" data-tab="rules"><i class="fa fa-gavel"></i> Quy định</div>

            <div class="dtl-tab" data-tab="faq"><i class="fa fa-question-circle"></i> FAQ</div>

            <div class="dtl-tab" data-tab="contact"><i class="fa fa-phone"></i> Liên hệ</div>

            <div class="dtl-tab" data-tab="version"><i class="fa fa-tags"></i> Phiên bản</div>

        </div>

        {{-- Content --}}

        <div class="dtl-content" id="dtlContent">

            <div class="dtl-loading" id="dtlLoading">

                <div class="spinner"></div>

                <span>Đang tải dữ liệu…</span>

            </div>

        </div>

    </div>

</div>

@include('center.partials.center_confirm_modal', [
    'modalId' => 'programDeleteModal',
    'titleId' => 'programDeleteModalTitle',
    'contentId' => 'programDeleteModalMessage',
    'cancelId' => 'programDeleteModalCancel',
    'confirmId' => 'programDeleteModalConfirm',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa chương trình',
    'message' => 'Chương trình sẽ bị xóa. Dữ liệu lịch sử vẫn được giữ lại.',
    'confirmText' => 'Xóa chương trình',
])

@include('center.partials.center_confirm_modal', [
    'modalId' => 'programStatusModal',
    'titleId' => 'programStatusModalTitle',
    'contentId' => 'programStatusModalMessage',
    'cancelId' => 'programStatusModalCancel',
    'confirmId' => 'programStatusModalConfirm',
    'type' => 'warning',
    'icon' => 'fa-refresh',
    'title' => 'Xác nhận chuyển trạng thái',
    'message' => 'Bạn có chắc chắn muốn thay đổi trạng thái chương trình này?',
    'confirmText' => 'Xác nhận chuyển',
])

<script>
    (() => {
        const filterForm = document.getElementById('program-filter-form');
        const advancedToggle = document.getElementById('program-filter-toggle');
        const advancedFilters = document.getElementById('program-advanced-filters');
        const deleteModal = document.getElementById('programDeleteModal');
        const deleteModalCancel = document.getElementById('programDeleteModalCancel');
        const deleteModalConfirm = document.getElementById('programDeleteModalConfirm');
        let pendingDeleteForm = null;

        if (!filterForm) {
            return;
        }

        advancedToggle?.addEventListener('click', () => {
            const isOpen = advancedFilters.classList.toggle('show');
            filterForm.classList.toggle('is-expanded', isOpen);
            filterForm.classList.toggle('is-filter-open', isOpen);
            advancedToggle.setAttribute('aria-expanded', String(isOpen));
            advancedFilters.setAttribute('aria-hidden', String(!isOpen));
            advancedFilters.toggleAttribute('inert', !isOpen);
            if (isOpen) {
                advancedFilters.style.maxHeight = `${advancedFilters.scrollHeight + 400}px`;
                setTimeout(() => {
                    if (advancedFilters.classList.contains('show')) {
                        advancedFilters.style.maxHeight = 'none';
                    }
                }, 350);
            } else {
                advancedFilters.style.maxHeight = `${advancedFilters.scrollHeight}px`;
                setTimeout(() => {
                    advancedFilters.style.maxHeight = '0px';
                }, 10);
            }
        });

        const closeDeleteModal = () => {
            deleteModal?.classList.remove('is-visible');
            deleteModal?.setAttribute('aria-hidden', 'true');
            pendingDeleteForm = null;
        };

        document.addEventListener('submit', event => {
            const deleteForm = event.target.closest('[data-program-delete-form]');

            if (!deleteForm) {
                return;
            }

            event.preventDefault();
            pendingDeleteForm = deleteForm;
            const modalEl = document.getElementById('programDeleteModal') || deleteModal;
            if (modalEl) {
                modalEl.classList.add('is-visible');
                modalEl.setAttribute('aria-hidden', 'false');
                const confirmBtn = document.getElementById('programDeleteModalConfirm') || deleteModalConfirm;
                if (confirmBtn) confirmBtn.focus();
            }
        });

        deleteModalCancel?.addEventListener('click', closeDeleteModal);
        deleteModal?.addEventListener('click', event => {
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        });
        deleteModalConfirm?.addEventListener('click', () => {
            const form = pendingDeleteForm;
            closeDeleteModal();
            form?.submit();
        });

        filterForm.addEventListener('submit', event => {
            event.preventDefault();

            const url = new URL(filterForm.action, window.location.origin);

            new FormData(filterForm).forEach((rawValue, name) => {
                const value = String(rawValue).trim();

                if (value === '' || (name === 'sort' && value === 'desc')) {
                    return;
                }

                url.searchParams.set(name, value);
            });

            window.location.assign(url.toString());
        });

    })();

    // Move overlays to body so position:fixed works regardless of parent transforms

    document.querySelectorAll('.pg-overlay').forEach(function(el) {
        document.body.appendChild(el);
    });

    function toggleProgramStatusMenu(e, id) {
        if (e) e.stopPropagation();

        const menu = document.getElementById('pgStatusMenu' + id);

        if (!menu) return;

        const isVisible = menu.style.display === 'block';

        document.querySelectorAll('.pg-status-menu').forEach(function(el) {
            el.style.display = 'none';
        });

        if (isVisible) return;

        const trigger = e?.currentTarget;

        if (!trigger) return;

        const triggerBounds = trigger.getBoundingClientRect();
        document.body.appendChild(menu);
        menu.classList.add('is-portal');
        menu.style.display = 'block';

        const menuBounds = menu.getBoundingClientRect();
        const viewportGap = 8;
        const left = Math.min(
            window.innerWidth - menuBounds.width - viewportGap,
            Math.max(viewportGap, triggerBounds.right - menuBounds.width)
        );
        const opensAbove = triggerBounds.bottom + menuBounds.height + viewportGap > window.innerHeight &&
            triggerBounds.top > menuBounds.height + viewportGap;
        const top = opensAbove ?
            triggerBounds.top - menuBounds.height - 6 :
            triggerBounds.bottom + 6;

        menu.style.left = left + 'px';
        menu.style.right = 'auto';
        menu.style.top = top + 'px';
    }

    document.addEventListener('click', function(e) {
        document.querySelectorAll('.pg-status-menu').forEach(function(el) {
            el.style.display = 'none';
        });
    });

    window.addEventListener('scroll', function() {
        document.querySelectorAll('.pg-status-menu').forEach(function(el) {
            el.style.display = 'none';
        });
    }, true);

    window.addEventListener('resize', function() {
        document.querySelectorAll('.pg-status-menu').forEach(function(el) {
            el.style.display = 'none';
        });
    });

    let pendingStatusUpdate = null;

    function updateProgramStatus(id, status, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        document.querySelectorAll('.pg-status-menu').forEach(function(el) {
            el.style.display = 'none';
        });

        pendingStatusUpdate = { id: id, status: status };

        const modal = document.getElementById('programStatusModal');
        if (modal) {
            modal.classList.add('is-visible');
        } else {
            executeProgramStatusUpdate(id, status);
        }
    }

    function executeProgramStatusUpdate(id, status) {
        fetch('/admincp/center/chuong-trinh/' + id + '/status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || ''
                },
                body: JSON.stringify({
                    trang_thai: status
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else if (typeof toastr !== 'undefined') {
                    toastr.error('Có lỗi xảy ra: ' + (data.message || ''));
                } else {
                    alert('Có lỗi xảy ra: ' + (data.message || ''));
                }
            })
            .catch(e => {
                console.error(e);
                if (typeof toastr !== 'undefined') {
                    toastr.error('Lỗi kết nối.');
                } else {
                    alert('Lỗi kết nối.');
                }
            });
    }

    document.getElementById('programStatusModalCancel')?.addEventListener('click', function() {
        document.getElementById('programStatusModal')?.classList.remove('is-visible');
        pendingStatusUpdate = null;
    });

    document.getElementById('programStatusModalConfirm')?.addEventListener('click', function() {
        if (pendingStatusUpdate) {
            document.getElementById('programStatusModal')?.classList.remove('is-visible');
            executeProgramStatusUpdate(pendingStatusUpdate.id, pendingStatusUpdate.status);
            pendingStatusUpdate = null;
        }
    });

    let programData = {};

    @foreach($programs as $p)

    programData[{{ $p->id }}] = @json($p);

    @endforeach

    function closeEditModal() {
        let ov = document.getElementById('editOverlay');
        ov.classList.remove('show');
        ov.style.display = '';
        document.getElementById('eMaFeedback').textContent = '';
    }

    let _editingProgramId = null;

    function editProgram(id) {
        let p = programData[id];

        if (!p) return alert('Không tìm thấy dữ liệu chương trình');

        _editingProgramId = id;

        document.getElementById('editForm').action = '/admincp/center/chuong-trinh/' + p.id + '/sua';

        document.getElementById('eMa').value = p.ma || '';

        document.getElementById('eTen').value = p.ten || '';

        document.getElementById('eTacGia').value = p.tac_gia || '';

        document.getElementById('eMucTieu').value = p.muc_tieu || '';

        document.getElementById('eMota').value = p.mota || '';

        document.getElementById('eQuyDinh').value = p.quy_dinh_dang_ky || '';

        document.getElementById('eDieuKien').value = p.dieu_kien_tot_nghiep || '';

        document.getElementById('eTrangThai').value = p.trang_thai || 'archived';

        // Populate tags
        initTagsFromString(p.tags || '');

        document.getElementById('eMaFeedback').textContent = '';

        let ov = document.getElementById('editOverlay');
        ov.classList.add('show');

    }

    // ═══ Tag Input Logic ═══
    let _editTags = [];

    function initTagsFromString(str) {
        _editTags = [];
        let wrap = document.getElementById('eTagWrap');
        wrap.querySelectorAll('.pg-tag-pill').forEach(function(el) {
            el.remove();
        });

        if (str && str.trim()) {
            str.split(',').forEach(function(t) {
                t = t.trim();

                if (t) addTag(t);
            });
        }

        syncTagsHidden();
    }

    function addTag(text) {
        text = text.trim();

        if (!text || _editTags.indexOf(text) !== -1) return;

        _editTags.push(text);
        let pill = document.createElement('span');
        pill.className = 'pg-tag-pill';
        pill.innerHTML = text + ' <span class="pg-tag-x" onclick="removeTag(this,\'' + text.replace(/'/g, "\\'") +
            '\')">×</span>';
        let wrap = document.getElementById('eTagWrap');
        wrap.insertBefore(pill, document.getElementById('eTagInput'));
        syncTagsHidden();
    }

    function removeTag(el, text) {
        _editTags = _editTags.filter(function(t) {
            return t !== text;
        });
        el.parentElement.remove();
        syncTagsHidden();
    }

    function syncTagsHidden() {
        document.getElementById('eTagsHidden').value = _editTags.join(', ');
    }

    // Tag input events
    document.getElementById('eTagInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            let v = this.value.trim().replace(/,$/, '');

            if (v) {
                addTag(v);
                this.value = '';
            }

            document.getElementById('eTagSuggest').classList.remove('show');
        }

        if (e.key === 'Backspace' && !this.value && _editTags.length) {
            let last = _editTags[_editTags.length - 1];
            removeTag(null, last);
            let pills = document.getElementById('eTagWrap').querySelectorAll('.pg-tag-pill');

            if (pills.length) pills[pills.length - 1].remove();
        }
    });

    document.getElementById('eTagInput').addEventListener('input', function() {
        let q = this.value.trim();
        let suggest = document.getElementById('eTagSuggest');

        if (q.length < 1) {
            suggest.classList.remove('show');
            return;
        }

        // Suggest from existing tags in all programs
        let allTags = [];

        Object.values(programData).forEach(function(pr) {
            if (pr.tags) pr.tags.split(',').forEach(function(t) {
                t = t.trim();

                if (t && allTags.indexOf(t) === -1 && _editTags.indexOf(t) === -1) allTags.push(
                    t);
            });
        });

        let filtered = allTags.filter(function(t) {
            return t.toLowerCase().indexOf(q.toLowerCase()) !== -1;
        }).slice(0, 8);

        if (filtered.length) {
            suggest.innerHTML = filtered.map(function(t) {
                return '<div class="pg-tag-suggest-item" onclick="addTag(\'' + t.replace(/'/g, "\\'") +
                    '\');document.getElementById(\'eTagInput\').value=\'\';document.getElementById(\'eTagSuggest\').classList.remove(\'show\');">' +
                    t + '</div>';
            }).join('');
            suggest.classList.add('show');
        } else {
            suggest.classList.remove('show');
        }
    });

    // Ma CT uniqueness check
    document.getElementById('eMa').addEventListener('blur', function() {
        let ma = this.value.trim();
        let fb = document.getElementById('eMaFeedback');

        if (!ma) {
            fb.textContent = '';
            return;
        }

        // Check against local data
        let dup = false;

        Object.values(programData).forEach(function(pr) {
            if (pr.ma === ma && pr.id !== _editingProgramId) dup = true;
        });

        if (dup) {
            fb.textContent = '⚠ Mã CT đã tồn tại, vui lòng chọn mã khác';
            fb.className = 'pg-ma-feedback err';
        } else {
            fb.textContent = '✓ Mã CT hợp lệ';
            fb.className = 'pg-ma-feedback ok';
        }
    });

    // ═══ Detail Modal ═══

    let _dtlData = null;

    let _dtlId = null;

    function openDetail(id) {
        _dtlId = id;

        _dtlData = null;

        document.getElementById('dtlOverlay').classList.add('show');

        document.body.style.overflow = 'hidden';

        // Show loading

        document.getElementById('dtlContent').innerHTML =
            '<div class="dtl-loading"><div class="spinner"></div><span>Đang tải dữ liệu…</span></div>';

        document.getElementById('dtlTitle').textContent = '—';

        document.getElementById('dtlDesc').textContent = '';

        document.getElementById('dtlMeta').innerHTML = '';

        document.getElementById('dtlStats').innerHTML = '';

        document.getElementById('dtlThumb').innerHTML = '<div class="dtl-thumb-ph">📚</div>';

        document.getElementById('dtlActions').innerHTML = '';

        // Reset tabs

        document.querySelectorAll('.dtl-tab').forEach(function(t) {
            t.classList.remove('active');
        });

        document.querySelector('.dtl-tab[data-tab="overview"]').classList.add('active');

        fetch('/admincp/center/chuong-trinh/' + id + '/detail-json')

            .then(function(r) {
                return r.json()
            })

            .then(function(d) {

                _dtlData = d;

                renderDetailHero(d);

                renderDetailPanel('overview');

            })

            .catch(function() {

                document.getElementById('dtlContent').innerHTML =
                    '<div class="dtl-empty"><i class="fa fa-exclamation-triangle" style="font-size:32px;display:block;margin-bottom:8px;color:#f59e0b"></i>Lỗi tải dữ liệu. Vui lòng thử lại.</div>';
            
                });
    }

    function closeDetail() {
        document.getElementById('dtlOverlay').classList.remove('show');

        document.body.style.overflow = '';
    }

    function renderDetailHero(d) {
        let p = d.program;

        document.getElementById('dtlTitle').textContent = p.ten || 'Chương trình';

        document.getElementById('dtlDesc').textContent = p.mota ? p.mota.substring(0, 200) : '';

        // Thumb

        if (p.thumbnail) {
            let thumbUrl = p.thumbnail;

            if (!thumbUrl.startsWith('http')) {
                let fname = thumbUrl.split('/').pop();
                thumbUrl = '{{ asset('storage/center_programs') }}/' + fname;
            }

            document.getElementById('dtlThumb').innerHTML = '<img src="' + thumbUrl + '" class="dtl-thumb" alt="">';
        } else {
            document.getElementById('dtlThumb').innerHTML = '<img src="{{ config('site_assets.public_images_default2') }}" class="dtl-thumb" alt="">';
        }

        // Meta

        let meta = '';

        if (p.created_at) {
            let dt = new Date(p.created_at);

            meta += '<span><i class="fa fa-clock-o"></i> ' + dt.toLocaleDateString('vi-VN') + '</span>';
        }

        if (p.ma) meta += '<span><i class="fa fa-code"></i> ' + p.ma + '</span>';

        if (p.tac_gia) meta += '<span><i class="fa fa-user"></i> ' + p.tac_gia + '</span>';

        let stLabel = p.trang_thai === 'active' ? '✅ Active' : (p.trang_thai === 'archived' ? '📦 Archived' :
            '📝 Draft');

        meta += '<span>' + stLabel + '</span>';

        document.getElementById('dtlMeta').innerHTML = meta;

        // Stats

        let stats = '';

        stats += '<span class="dtl-hstat"><i class="fa fa-book"></i> ' + d.hocphan_count + ' Học phần</span>';

        stats += '<span class="dtl-hstat"><i class="fa fa-check-circle"></i> ' + d.cdr_count + ' Chuẩn ĐR</span>';

        stats += '<span class="dtl-hstat"><i class="fa fa-users"></i> ' + d.lop_count + ' Lớp</span>';

        stats += '<span class="dtl-hstat"><i class="fa fa-play-circle"></i> ' + d.baigiang_count + ' Bài giảng</span>';

        stats += '<span class="dtl-hstat"><i class="fa fa-user"></i> ' + (d.sv_count || 0) + ' Học viên</span>';

        document.getElementById('dtlStats').innerHTML = stats;

        // Actions

        let act = '<a href="/admincp/center/chuong-trinh/' + p.id +
            '/hoc" class="dtl-btn-learn"><i class="fa fa-play"></i> VÀO HỌC</a>';

        act += '<a href="/admincp/center/chuong-trinh/them?edit=' + p.id +
            '" class="dtl-btn-edit"><i class="fa fa-edit"></i> Chỉnh sửa</a>';

        document.getElementById('dtlActions').innerHTML = act;
    }

    // Tab switching

    document.querySelectorAll('.dtl-tab').forEach(function(tab) {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.dtl-tab').forEach(function(t) {
                t.classList.remove('active');
            });

            tab.classList.add('active');

            renderDetailPanel(tab.dataset.tab);
        });
    });

    function renderDetailPanel(tab) {
        if (!_dtlData) return;

        let html = '';

        switch (tab) {
            case 'overview':
                html = renderOverview(_dtlData);
                break;

            case 'info':
                html = renderInfo(_dtlData);
                break;

            case 'rules':
                html = renderRules(_dtlData);
                break;

            case 'faq':
                html = renderFaq(_dtlData);
                break;

            case 'contact':
                html = renderContact(_dtlData);
                break;

            case 'version':
                html = renderVersion(_dtlData);
                break;
        }

        document.getElementById('dtlContent').innerHTML = '<div class="dtl-panel active">' + html + '</div>';
    }

    function esc(s) {
        if (!s) return '';

        let d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function nl2br(s) {
        return s ? esc(s).replace(/\n/g, '<br>') : '';
    }

    function renderOverview(d) {
        let p = d.program;
        let h = '';

        // Intro

        h += '<div class="dtl-card"><h4>🎯 GIỚI THIỆU KHÓA HỌC</h4>';

        h += '<div class="dtl-desc">' + (p.mota ? nl2br(p.mota) : '<span style="color:#94a3b8">Chưa có mô tả.</span>') +
            '</div></div>';

        // Goals

        h += '<div class="dtl-card"><h4>📋 MỤC TIÊU KHÓA HỌC</h4>';

        if (p.muc_tieu) {
            h += '<div class="dtl-desc">' + nl2br(p.muc_tieu) + '</div>';
        }

        if (d.cdrs && d.cdrs.length > 0) {
            d.cdrs.forEach(function(c) {
                h += '<div style="margin-top:6px"><strong style="color:#6366f1">' + esc(c.ten_cdr) +
                    '</strong>: ' + esc(c.noidung) + '</div>';
            });
        } else if (!p.muc_tieu) {
            h += '<span style="color:#94a3b8">Chưa có mục tiêu / chuẩn đầu ra.</span>';
        }

        h += '</div>';

        // Strengths

        h += '<div class="dtl-card"><h4>💪 ĐIỂM MẠNH</h4><div class="dtl-desc">';

        if (p.diem_manh) {
            h += nl2br(p.diem_manh);
        } else {
            h += '<ul style="margin:0;padding-left:18px">';

            h += '<li>Chương trình đào tạo chuẩn, được cập nhật liên tục</li>';

            h += '<li>Giảng viên có kinh nghiệm thực tế</li>';

            h += '<li>Hỗ trợ học tập trực tuyến 24/7</li>';

            h += '<li>Cấp chứng chỉ sau khi hoàn thành</li>';

            h += '</ul>';
        }

        h += '</div></div>';

        return h;
    }

    function renderInfo(d) {
        let p = d.program;
        let h = '';

        // General info

        h += '<div class="dtl-card"><h4>📊 THÔNG TIN CHUNG</h4>';

        h += '<div class="dtl-info-grid">';

        h += infoRow('Mã CT', p.ma);

        h += infoRow('Tên CT', p.ten);

        h += infoRow('Tác giả', p.tac_gia);

        h += infoRow('Trạng thái', p.trang_thai === 'active' ? '✅ Active' : (p.trang_thai === 'archived' ?
            '📦 Archived' : '📝 Draft'));

        h += infoRow('Tags', p.tags);

        h += infoRow('Ngày tạo', p.created_at ? new Date(p.created_at).toLocaleDateString('vi-VN') : '—');

        h += infoRow('Số học phần', d.hocphan_count);

        h += infoRow('Số lớp', d.lop_count);

        h += infoRow('Số bài giảng', d.baigiang_count);

        h += infoRow('Số học viên', d.sv_count || 0);

        h += '</div></div>';

        // Subjects

        h += '<div class="dtl-card"><h4>📚 DANH SÁCH HỌC PHẦN (' + d.hocphan_count + ')</h4>';

        if (d.hocphans && d.hocphans.length > 0) {
            d.hocphans.forEach(function(hp, i) {
                h += '<div class="dtl-hp-item"><div>';

                h += '<strong style="color:#6366f1">' + esc(hp.mahocphan) + '</strong>';

                h += '<span style="margin-left:8px">' + esc(hp.tenhocphan) + '</span>';

                h += '<span style="color:#94a3b8;margin-left:6px">(' + (hp.soTC || 0) + ' TC)</span>';

                if (!hp.bat_buoc) h +=
                    '<span style="color:#f59e0b;font-size:11px;margin-left:4px">Tự chọn</span>';

                h += '</div><span style="color:#94a3b8;font-size:11px">#' + (i + 1) + '</span></div>';
            });
        } else {
            h += '<div class="dtl-empty">Chưa có học phần nào</div>';
        }

        h += '</div>';

        // Lessons / Schedule

        h += '<div class="dtl-card"><h4>📖 LỊCH TRÌNH / BÀI GIẢNG (' + d.baigiang_count + ')</h4>';

        if (d.lessons && d.lessons.length > 0) {
            d.lessons.forEach(function(les, i) {
                let ico = les.loai === 'video' ? 'video' : (les.loai === 'audio' ? 'audio' : (les.loai ===
                    'scorm' ? 'scorm' : 'default'));

                let icoEmoji = les.loai === 'video' ? '🎬' : (les.loai === 'audio' ? '🎧' : (les.loai ===
                    'scorm' ? '📦' : '📄'));

                h += '<div class="dtl-lesson-item">';

                h += '<div class="dtl-lesson-icon ' + ico + '">' + icoEmoji + '</div>';

                h += '<div style="flex:1;min-width:0"><div style="font-weight:600;color:#1e293b">' + esc(les
                    .ten) + '</div>';

                h += '<div style="font-size:11px;color:#94a3b8">' + (les.loai || '—').toUpperCase();

                if (les.duration_minutes) h += ' · ' + les.duration_minutes + ' phút';

                h += '</div></div>';

                h += '<span style="color:#c4b5fd;font-size:11px">Buổi ' + (i + 1) + '</span>';

                h += '</div>';
            });
        } else {
            h += '<div class="dtl-empty">Chưa có bài giảng nào</div>';
        }

        h += '</div>';

        // CDRs

        h += '<div class="dtl-card"><h4>🎓 CHUẨN ĐẦU RA (' + d.cdr_count + ')</h4>';

        if (d.cdrs && d.cdrs.length > 0) {
            d.cdrs.forEach(function(c) {
                h += '<div class="dtl-cdr-item"><strong style="color:#059669">' + esc(c.ten_cdr) +
                    '</strong>: ' + esc(c.noidung) + '</div>';
            });
        } else {
            h += '<div class="dtl-empty">Chưa có chuẩn đầu ra</div>';
        }

        h += '</div>';

        return h;
    }

    function renderRules(d) {
        let p = d.program;
        let h = '';

        h += '<div class="dtl-card"><h4>📜 QUY ĐỊNH ĐĂNG KÝ ĐỐI VỚI HỌC VIÊN</h4>';

        h += '<div class="dtl-desc">';

        if (p.quy_dinh_dang_ky) {
            h += nl2br(p.quy_dinh_dang_ky);
        } else {
            h +=
                '<ul style="padding-left:18px;margin:0"><li>Học viên phải đăng ký và được phê duyệt trước khi tham gia lớp</li>';

            h += '<li>Hoàn thành kiểm tra đầu vào (nếu có)</li><li>Đảm bảo thiết bị học tập đủ tiêu chuẩn</li></ul>';
        }

        h += '</div></div>';

        h += '<div class="dtl-card"><h4>📋 YÊU CẦU CHƯƠNG TRÌNH</h4>';

        h += '<div class="dtl-desc">';

        if (p.yeu_cau_chuong_trinh) {
            h += nl2br(p.yeu_cau_chuong_trinh);
        } else {
            h += '<span style="color:#94a3b8">Chưa có thông tin.</span>';
        }

        h += '</div></div>';

        h += '<div class="dtl-card"><h4>🎓 ĐIỀU KIỆN TỐT NGHIỆP</h4>';

        h += '<div class="dtl-desc">';

        if (p.dieu_kien_tot_nghiep) {
            h += nl2br(p.dieu_kien_tot_nghiep);
        } else {
            h += '<ul style="padding-left:18px;margin:0"><li>Tham gia ≥ 95% buổi học</li>';

            h += '<li>Hoàn thành 100% bài tập về nhà</li><li>Đạt điểm thi cuối khóa ≥ 5.0/10</li>';

            h += '<li>Hoàn thành khảo sát chương trình</li></ul>';
        }

        h += '</div></div>';

        return h;

    }

    function renderFaq(d) {
        let h = '<div class="dtl-card"><h4>❓ CÂU HỎI THƯỜNG GẶP</h4>';

        if (d.faqs && d.faqs.length > 0) {
            d.faqs.forEach(function(faq, i) {
                h += '<div class="dtl-faq-item">';

                h += '<div class="dtl-faq-q" onclick="this.nextElementSibling.classList.toggle(\'show\')">';

                h += '<span>' + esc(faq.cau_hoi) + '</span>';

                h += '<i class="fa fa-chevron-down" style="font-size:11px;color:#94a3b8;transition:transform .2s"></i>';

                h += '</div>';

                h += '<div class="dtl-faq-a">' + nl2br(faq.tra_loi) + '</div>';

                h += '</div>';

            });

        } else {

            h += '<div class="dtl-empty"><i class="fa fa-question-circle" style="font-size:32px;display:block;margin-bottom:8px;color:#c4b5fd"></i>Chưa có FAQ nào.</div>';
        
        }

        h += '</div>';

        return h;
    
    }

    function renderContact(d) {
        if (d && d.contactGroups && d.contactGroups.length > 0) {
            let h = '<div class="dtl-card">';
            h += '<h4>📞 THÔNG TIN LIÊN HỆ & HỖ TRỢ</h4>';
            h += '<p style="color:#64748b;font-size:13px;margin-bottom:16px">Phân loại thông tin liên lạc theo 3 nhóm mục tiêu hỗ trợ:</p>';
            h += '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px">';
            
            d.contactGroups.forEach(function(g) {
                h += '<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;display:flex;flex-direction:column;justify-content:space-between">';
                h += '<div>';
                h += '<div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">';
                h += '<span style="font-size:20px">' + (g.icon || '📞') + '</span>';
                h += '<span style="font-weight:700;font-size:14px;color:#0f172a">' + esc(g.title) + '</span>';
                h += '</div>';
                h += '<div style="font-size:12px;color:#64748b;margin-bottom:12px">' + esc(g.desc) + '</div>';
                h += '<div style="display:flex;flex-direction:column;gap:8px">';
                
                (g.items || []).forEach(function(item) {
                    h += '<div style="display:flex;align-items:center;justify-content:space-between;background:#fff;padding:8px 12px;border-radius:8px;border:1px solid #e2e8f0">';
                    h += '<div style="display:flex;align-items:center;gap:8px;min-width:0">';
                    h += '<span style="font-size:16px">' + (item.icon || '📞') + '</span>';
                    h += '<div style="min-width:0">';
                    h += '<div style="font-size:11px;color:#64748b;font-weight:600">' + esc(item.label) + '</div>';
                    h += '<div style="font-size:12px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">' + esc(item.value) + '</div>';
                    h += '</div>';
                    h += '</div>';

                    if (item.link) {
                        let btnClass = item.isButton ? 'background:#0284c7;color:#fff' : 'background:#f1f5f9;color:#0284c7;border:1px solid #cbd5e1';
                        h += '<a href="' + item.link + '" style="padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;' + btnClass + '"' + (item.link.indexOf('http') === 0 ? ' target="_blank"' : '') + '>' + esc(item.actionLabel || 'Liên hệ') + '</a>';
                    }

                    h += '</div>';
                });
                
                h += '</div>';
                h += '</div>';
                h += '</div>';
            });
            
            h += '</div></div>';

            return h;
        }

        let h = '<div class="dtl-card"><h4>📞 THÔNG TIN LIÊN HỆ</h4>';

        h += '<div class="dtl-contact-row"><div class="dtl-contact-icon" style="background:#dbeafe;color:#2563eb"><i class="fa fa-phone"></i></div>';
        h += '<div><div style="font-weight:600;color:#1e293b">Hotline tư vấn khóa học</div><div style="color:#64748b">0123 456 7890</div></div></div>';
        h += '<div class="dtl-contact-row"><div class="dtl-contact-icon" style="background:#fce7f3;color:#db2777"><i class="fa fa-envelope"></i></div>';
        h += '<div><div style="font-weight:600;color:#1e293b">Email tư vấn chương trình</div><div style="color:#64748b">tuvan.khoahoc@abc.def.ghk</div></div></div>';
        h += '<div class="dtl-contact-row"><div class="dtl-contact-icon" style="background:#dcfce7;color:#16a34a"><i class="fa fa-globe"></i></div>';
        h += '<div><div style="font-weight:600;color:#1e293b">Đăng ký trực tuyến</div><div style="color:#64748b">Trực tuyến 24/7</div></div></div>';
        h += '<div class="dtl-contact-row"><div class="dtl-contact-icon" style="background:#fef3c7;color:#d97706"><i class="fa fa-phone"></i></div>';
        h += '<div><div style="font-weight:600;color:#1e293b">Hotline hỗ trợ kỹ thuật LMS 24/7</div><div style="color:#64748b">1900 2470</div></div></div>';
        h += '</div>';

        return h;
    }

    function renderVersion(d) {

        let p = d.program;

        let h = '<div class="dtl-card"><h4>🏷 LỊCH SỬ PHIÊN BẢN</h4>';

        h += '<div class="dtl-version-timeline">';

        h += '<div class="dtl-version-item"><div class="dtl-version-dot"></div>';

        h += '<span class="dtl-version-badge">v' + p.id + '.0</span>';

        if (p.updated_at) h += '<span style="color:#94a3b8;margin-left:8px;font-size:12px">' + new Date(p.updated_at)
            .toLocaleDateString('vi-VN') + '</span>';

        h += '<div style="color:#475569;margin-top:4px;font-size:13px">Phiên bản đang sử dụng</div></div>';

        h += '<div class="dtl-version-item"><div class="dtl-version-dot" style="background:#94a3b8"></div>';

        h += '<span class="dtl-version-badge" style="background:#f1f5f9;color:#64748b">v1.0</span>';

        if (p.created_at) h += '<span style="color:#94a3b8;margin-left:8px;font-size:12px">' + new Date(p.created_at)
            .toLocaleDateString('vi-VN') + '</span>';

        h += '<div style="color:#475569;margin-top:4px;font-size:13px">Khởi tạo chương trình</div></div>';

        h += '</div></div>';

        return h;

    }

    function infoRow(label, val) {

        return '<div class="dtl-info-row"><span class="dtl-info-lbl">' + label + '</span><span class="dtl-info-val">' +
            esc(val || '—') + '</span></div>';
    }

    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDetail();
    });
</script>

@endsection

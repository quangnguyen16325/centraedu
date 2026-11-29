@extends("trungtam.center_admin_master")

@section("title", (($isStudentParticipant ?? false) ? "Chi tiết học viên — " : "Chi tiết Lead — ") . $lead->ho_ten)

@section("content")
@php
    use Carbon\Carbon;

    $leadCreatedAt = !empty($lead->created_at) ? Carbon::parse($lead->created_at) : null;
    $lastLoginAt = !empty($lead->last_login_at) ? Carbon::parse($lead->last_login_at) : null;
    $submittedCount = (int) ($examStats['submitted_count'] ?? 0);
    $attemptCount = (int) ($examStats['attempt_count'] ?? 0);
    $bestScore = $examStats['best_score'] !== null ? number_format((float) $examStats['best_score'], 0) . '%' : '—';
    $latestScore = $examStats['latest_score'] !== null ? number_format((float) $examStats['latest_score'], 0) . '%' : '—';
    $totalOrderValue = collect($orders ?? [])->sum(fn ($order) => (float) ($order->thanh_toan ?? 0));
    $rawPhone = $lead->phone ? preg_replace('/\D/', '', $lead->phone) : '';
    $zaloUrl = $rawPhone ? 'https://zalo.me/' . $rawPhone : '#';
    $isStudentParticipant = (bool) ($isStudentParticipant ?? false);
@endphp

<style>
    /* Premium style for CRM Leads Detail page */
    .crm-lead-wrapper {
        font-family: 'Inter', sans-serif;
        color: #1e293b;
        padding-bottom: 40px;
    }

    /* Quick CRM Action panel */
    .crm-action-bar {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .crm-action-title {
        font-size: 14px;
        font-weight: 700;
        color: #475569;
        margin: 0;
        margin-right: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .crm-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        color: #ffffff !important;
        transition: all 0.2s;
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }

    .crm-action-btn:hover {
        transform: translateY(-2px);
    }

    .crm-action-btn.zalo {
        background-color: #0068ff;
    }
    .crm-action-btn.zalo:hover {
        background-color: #0052cc;
        box-shadow: 0 4px 12px rgba(0, 104, 255, 0.25);
    }

    .crm-action-btn.call {
        background-color: #10b981;
    }
    .crm-action-btn.call:hover {
        background-color: #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .crm-action-btn.email {
        background-color: #6366f1;
    }
    .crm-action-btn.email:hover {
        background-color: #4f46e5;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
    }

    .crm-action-btn.disabled {
        background-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        cursor: not-allowed;
        box-shadow: none;
        transform: none !important;
    }

    /* Metric grid & cards */
    .crm-metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 991px) {
        .crm-metrics-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 576px) {
        .crm-metrics-grid {
            grid-template-columns: 1fr;
        }
    }

    .crm-metric-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        transition: all 0.2s;
    }
    .crm-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        border-color: #cbd5e1;
    }

    .crm-metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .crm-metric-icon.indigo { background-color: #fef2f2; color: var(--primary-color, #dc2626); }
    .crm-metric-icon.blue { background-color: #fff1f2; color: var(--primary-dark, #991b1b); }
    .crm-metric-icon.green { background-color: #ecfdf5; color: #059669; }
    .crm-metric-icon.amber { background-color: #fffbeb; color: #d97706; }

    .crm-metric-content {
        display: flex;
        flex-direction: column;
    }
    .crm-metric-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .crm-metric-value {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin-top: 4px;
    }
    .crm-metric-desc {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 2px;
    }

    /* Core details split layout */
    .crm-details-split {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .crm-details-split {
            grid-template-columns: 1fr;
        }
    }

    /* CRM Cards */
    .crm-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        margin-bottom: 24px;
        overflow: hidden;
    }

    .crm-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #ffffff;
    }

    .crm-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .crm-card-title i {
        color: var(--primary-color, #dc2626);
    }

    .crm-card-body {
        padding: 24px;
    }

    /* Profiles key-value lines */
    .crm-info-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .crm-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f8fafc;
    }
    .crm-info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .crm-info-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .crm-info-value {
        font-size: 13px;
        color: #0f172a;
        font-weight: 600;
        text-align: right;
        max-width: 60%;
        word-break: break-all;
    }

    /* CRM follow-up form controls */
    .crm-form-group {
        margin-bottom: 16px;
    }
    .crm-form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
        display: block;
    }
    .crm-form-control {
        width: 100%;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 10px 14px;
        font-size: 14px;
        color: #1e293b;
        background-color: #ffffff;
        outline: none;
        transition: all 0.2s;
    }
    .crm-form-control:focus {
        border-color: var(--primary-color, #dc2626);
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
    }

    select.crm-form-control {
        appearance: menulist !important;
        -webkit-appearance: menulist !important;
        height: auto !important;
    }

    .crm-btn-primary {
        background: linear-gradient(135deg, var(--primary-color, #dc2626), var(--primary-dark, #991b1b));
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: all 0.2s;
        text-align: center;
        box-shadow: 0 2px 4px rgba(220, 38, 38, 0.15);
    }
    .crm-btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark, #991b1b), #7f1d1d);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }

    .crm-btn-convert {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.1);
    }
    .crm-btn-convert:hover {
        background: linear-gradient(135deg, #059669, #047857);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    /* Right column Tabs style */
    .crm-tabs-header {
        display: flex;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 20px;
        gap: 12px;
    }

    .crm-tab-trigger {
        background: none;
        border: none;
        padding: 12px 24px;
        font-size: 15px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        position: relative;
        bottom: -2px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .crm-tab-trigger:hover {
        color: var(--primary-color, #dc2626);
    }
    .crm-tab-trigger.active {
        color: var(--primary-color, #dc2626);
        border-bottom: 2px solid var(--primary-color, #dc2626);
    }

    .crm-tab-pane {
        display: none;
    }
    .crm-tab-pane.active {
        display: block;
        animation: fadeIn 0.25s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Attempt Timeline / Cards */
    .crm-attempt-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .crm-attempt-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        transition: all 0.2s;
    }
    .crm-attempt-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .crm-attempt-top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .crm-attempt-info {
        flex: 1;
        min-width: 250px;
    }

    .crm-attempt-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .crm-attempt-date {
        font-size: 13px;
        color: #64748b;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .crm-attempt-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .crm-attempt-badge.submitted { background-color: #ecfdf5; color: #047857; }
    .crm-attempt-badge.graded { background-color: #eff6ff; color: #1d4ed8; }
    .crm-attempt-badge.draft { background-color: #f1f5f9; color: #475569; }

    /* Score breakdown meter */
    .crm-score-box {
        display: flex;
        align-items: center;
        gap: 16px;
        background-color: #f8fafc;
        padding: 12px 18px;
        border-radius: 12px;
        border: 1px solid #f1f5f9;
        min-width: 220px;
    }

    .crm-score-value {
        font-size: 30px;
        font-weight: 800;
        line-height: 1;
    }
    .crm-score-value.is-pass { color: #10b981; }
    .crm-score-value.is-fail { color: #ef4444; }
    .crm-score-value.is-empty { color: #94a3b8; }

    .crm-score-progress-bar {
        flex-grow: 1;
    }
    .crm-progress-bg {
        height: 6px;
        background-color: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .crm-progress-fill {
        height: 100%;
        border-radius: 99px;
    }
    .crm-progress-fill.is-pass { background-color: #10b981; }
    .crm-progress-fill.is-fail { background-color: #ef4444; }

    .crm-score-details {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    /* Teacher comments box */
    .crm-feedback-box {
        margin-top: 16px;
        padding: 14px 18px;
        border-radius: 10px;
        background-color: #f8fafc;
        border-left: 4px solid #cbd5e1;
        font-size: 13px;
        color: #475569;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .crm-feedback-box.has-feedback {
        background-color: #fffbeb;
        border-left-color: #f59e0b;
        color: #78350f;
    }

    .crm-feedback-box i {
        font-size: 15px;
        color: #64748b;
        margin-top: 2px;
    }
    .crm-feedback-box.has-feedback i {
        color: #d97706;
    }

    .crm-feedback-content {
        flex-grow: 1;
    }
    .crm-feedback-label {
        font-weight: 700;
        margin-bottom: 2px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .crm-attempt-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px dashed #e2e8f0;
    }

    .crm-btn-review {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px;
        background-color: #fef2f2;
        color: var(--primary-color, #dc2626);
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        transition: all 0.2s;
        border: 1px solid rgba(220, 38, 38, 0.15);
    }
    .crm-btn-review:hover {
        background-color: var(--primary-color, #dc2626);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.2);
    }

    /* Orders Tab view */
    .crm-order-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        margin-bottom: 18px;
    }

    .crm-order-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 14px;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .crm-order-code-section {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .crm-order-code {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .crm-order-date {
        font-size: 13px;
        color: #64748b;
    }

    .crm-order-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .crm-order-status.is-pending { background-color: #fffbeb; color: #d97706; }
    .crm-order-status.is-paid { background-color: #eff6ff; color: #1d4ed8; }
    .crm-order-status.is-confirmed { background-color: #ecfdf5; color: #047857; }
    .crm-order-status.is-cancelled { background-color: #fef2f2; color: #dc2626; }

    .crm-order-receipt {
        margin-bottom: 16px;
    }
    .crm-receipt-table {
        width: 100%;
    }
    .crm-receipt-table th {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding-bottom: 8px;
        border-bottom: 1px solid #f1f5f9;
    }
    .crm-receipt-table td {
        font-size: 13px;
        color: #334155;
        padding: 10px 0;
        border-bottom: 1px solid #f8fafc;
    }
    .crm-receipt-table tr:last-child td {
        border-bottom: none;
    }

    .crm-order-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #f8fafc;
        padding: 12px 18px;
        border-radius: 10px;
        border: 1px solid #f1f5f9;
    }

    .crm-order-summary-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .crm-order-summary-value {
        font-size: 18px;
        font-weight: 800;
        color: #10b981;
    }

    /* Empty state styling */
    .crm-empty-state {
        padding: 40px 24px;
        text-align: center;
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        background-color: #f8fafc;
        color: #64748b;
    }

    .crm-empty-state i {
        font-size: 36px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .crm-empty-state-text {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }
</style>

<div class="crm-lead-wrapper">
    <!-- Hero Details Card -->
    <x-center.page-header
        :title="$lead->ho_ten"
        :description="($lead->email ?: 'Chưa có email') . (!empty($lead->phone) ? ' · ' . $lead->phone : '') . ($leadCreatedAt ? ' · Đăng ký lúc ' . $leadCreatedAt->format('H:i, d/m/Y') : '') . (!empty($lead->converted_to_masv) ? ' · HV: ' . $lead->converted_to_masv : '')"
        icon="fa-user"
        :badge="$statusMeta['label']"
        :action-url="$backUrl"
        action-label="Quay lại danh sách"
        action-icon="fa-arrow-left"
    />

    <!-- Quick Sales actions Panel -->
    <div class="crm-action-bar">
        <h3 class="crm-action-title"><i class="fa fa-headphones"></i> Liên hệ nhanh:</h3>
        @if(!empty($lead->phone))
            <a href="{{ $zaloUrl }}" target="_blank" class="crm-action-btn zalo">
                <i class="fa fa-comments"></i> Chat Zalo
            </a>
            <a href="tel:{{ $lead->phone }}" class="crm-action-btn call">
                <i class="fa fa-phone"></i> Gọi điện thoại
            </a>
        @else
            <button class="crm-action-btn disabled" disabled>
                <i class="fa fa-comments"></i> Không có SĐT Zalo
            </button>
            <button class="crm-action-btn disabled" disabled>
                <i class="fa fa-phone"></i> Không có SĐT gọi
            </button>
        @endif

        @if(!empty($lead->email))
            <a href="mailto:{{ $lead->email }}" class="crm-action-btn email">
                <i class="fa fa-envelope"></i> Gửi Email
            </a>
        @else
            <button class="crm-action-btn disabled" disabled>
                <i class="fa fa-envelope"></i> Không có Email
            </button>
        @endif
    </div>

    <!-- Quick Metrics Row -->
    <div class="crm-metrics-grid">
        <!-- Metric 1: Best Score -->
        <div class="crm-metric-card">
            <div class="crm-metric-icon indigo">
                <i class="fa fa-trophy"></i>
            </div>
            <div class="crm-metric-content">
                <span class="crm-metric-label">Điểm thi cao nhất</span>
                <span class="crm-metric-value">{{ $bestScore }}</span>
                <span class="crm-metric-desc">Trong tất cả lượt làm test online</span>
            </div>
        </div>

        <!-- Metric 2: Latest Score -->
        <div class="crm-metric-card">
            <div class="crm-metric-icon blue">
                <i class="fa fa-line-chart"></i>
            </div>
            <div class="crm-metric-content">
                <span class="crm-metric-label">Lần thi gần nhất</span>
                <span class="crm-metric-value">{{ $latestScore }}</span>
                <span class="crm-metric-desc">Điểm số ở lượt nộp cuối</span>
            </div>
        </div>

        <!-- Metric 3: Total attempts -->
        <div class="crm-metric-card">
            <div class="crm-metric-icon amber">
                <i class="fa fa-file-text-o"></i>
            </div>
            <div class="crm-metric-content">
                <span class="crm-metric-label">Số lượt làm bài</span>
                <span class="crm-metric-value">{{ $attemptCount }} <span style="font-size: 14px; font-weight: 500; color: #64748b;">lượt</span></span>
                <span class="crm-metric-desc">Đã nộp: <strong>{{ $submittedCount }}</strong> lượt</span>
            </div>
        </div>

        <!-- Metric 4: Spent / revenue -->
        <div class="crm-metric-card">
            <div class="crm-metric-icon green">
                <i class="fa fa-credit-card"></i>
            </div>
            <div class="crm-metric-content">
                <span class="crm-metric-label">Doanh thu đơn hàng</span>
                <span class="crm-metric-value">{{ number_format($totalOrderValue) }}₫</span>
                <span class="crm-metric-desc">Tổng số: <strong>{{ count($orders) }}</strong> đơn hàng</span>
            </div>
        </div>
    </div>

    <!-- Core details split layout -->
    <div class="crm-details-split">
        <!-- Left Column: Profiles and sales updates -->
        <div>
            <!-- Card 1: Lead profile -->
            <div class="crm-card">
                <div class="crm-card-header">
                    <h3 class="crm-card-title">
                        <i class="fa fa-user"></i>
                        Thông tin hồ sơ
                    </h3>
                </div>
                <div class="crm-card-body">
                    <div class="crm-info-list">
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-tag"></i> Nguồn đăng ký</span>
                            <span class="crm-info-value" style="color: var(--primary-color, #dc2626)">
                                @if($lead->nguon === 'public_exam')
                                    Thi test online
                                @elseif($lead->nguon === 'internal_student')
                                    Học viên hệ thống
                                @elseif($lead->nguon === 'web')
                                    Website
                                @else
                                    {{ $lead->nguon ?: 'Không rõ nguồn' }}
                                @endif
                            </span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-envelope"></i> Email</span>
                            <span class="crm-info-value">{{ $lead->email ?: '—' }}</span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-phone"></i> Số điện thoại</span>
                            <span class="crm-info-value">{{ $lead->phone ?: '—' }}</span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-user-o"></i> Giới tính</span>
                            <span class="crm-info-value">{{ $genderLabel }}</span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-birthday-cake"></i> Ngày sinh</span>
                            <span class="crm-info-value">{{ $lead->ngay_sinh ? Carbon::parse($lead->ngay_sinh)->format('d/m/Y') : '—' }}</span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-map-marker"></i> Địa chỉ</span>
                            <span class="crm-info-value">{{ $lead->dia_chi ?: '—' }}</span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-calendar"></i> Ngày tạo</span>
                            <span class="crm-info-value">{{ $leadCreatedAt ? $leadCreatedAt->format('d/m/Y H:i') : '—' }}</span>
                        </div>
                        <div class="crm-info-row">
                            <span class="crm-info-label"><i class="fa fa-sign-in"></i> Đăng nhập cuối</span>
                            <span class="crm-info-value">{{ $lastLoginAt ? $lastLoginAt->format('d/m/Y H:i') : 'Chưa có đăng nhập' }}</span>
                        </div>
                        @if(!empty($lead->converted_to_masv))
                            <div class="crm-info-row">
                                <span class="crm-info-label"><i class="fa fa-id-badge"></i> Mã sinh viên</span>
                                <span class="crm-info-value" style="color:#059669; font-weight: 800;">{{ $lead->converted_to_masv }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Card 2: CRM status & note follow-up updates -->
            @if(!$isStudentParticipant && $lead->trang_thai !== 'converted')
                <div class="crm-card">
                    <div class="crm-card-header">
                        <h3 class="crm-card-title">
                            <i class="fa fa-pencil-square-o"></i>
                            Tư vấn & Chăm sóc
                        </h3>
                    </div>
                    <div class="crm-card-body">
                        <form method="POST" action="{{ route('center.leads.update_status', ['id' => $lead->id]) }}" class="crm-form">
                            @csrf
                            <div class="crm-form-group">
                                <label for="trang_thai">Trạng thái chăm sóc</label>
                                <select name="trang_thai" id="trang_thai" class="crm-form-control">
                                    <option value="{{ \App\Constants\CenterLeadConstants::STATUS_NEW }}" {{ $lead->trang_thai == \App\Constants\CenterLeadConstants::STATUS_NEW ? 'selected' : '' }}>Mới (Chưa chăm sóc)</option>
                                    <option value="{{ \App\Constants\CenterLeadConstants::STATUS_CONTACTED }}" {{ $lead->trang_thai == \App\Constants\CenterLeadConstants::STATUS_CONTACTED ? 'selected' : '' }}>Đã liên hệ</option>
                                    <option value="{{ \App\Constants\CenterLeadConstants::STATUS_REJECTED }}" {{ $lead->trang_thai == \App\Constants\CenterLeadConstants::STATUS_REJECTED ? 'selected' : '' }}>Từ chối</option>
                                </select>
                            </div>
                            <div class="crm-form-group">
                                <label for="ghi_chu">Ghi chú tư vấn của Sales</label>
                                <textarea name="ghi_chu" id="ghi_chu" rows="5" class="crm-form-control" placeholder="Nhập nội dung tư vấn, phản hồi của khách hàng...">{{ $lead->ghi_chu }}</textarea>
                            </div>
                            <button type="submit" class="crm-btn-primary">
                                <i class="fa fa-save"></i> Cập nhật trạng thái
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Card 3: Convert to student action -->
                <div class="crm-card">
                    <div class="crm-card-header">
                        <h3 class="crm-card-title">
                            <i class="fa fa-graduation-cap"></i>
                            Tuyển sinh & Quy đổi học viên
                        </h3>
                    </div>
                    <div class="crm-card-body">
                        <p style="font-size: 13px; color: #64748b; line-height: 1.6; margin-bottom: 16px;">
                            Thực hiện chuyển đổi lead này thành học viên chính thức trong hệ thống đào tạo sau khi họ đồng ý tham gia học. Lớp học và đơn hàng liên quan sẽ được liên kết đồng bộ.
                        </p>
                        <form method="POST" action="{{ route('center.leads.convert', ['id' => $lead->id]) }}" onsubmit="return confirm('Xác nhận chuyển đổi Lead này thành Học Viên chính thức?')">
                            @csrf
                            <button type="submit" class="crm-btn-convert">
                                <i class="fa fa-exchange"></i>
                                Chuyển đổi thành Học viên
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="crm-card" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                    <div class="crm-card-body text-center" style="padding: 30px 20px;">
                        <i class="fa fa-check-circle" style="font-size: 48px; color: #16a34a; margin-bottom: 14px;"></i>
                        <h4 style="font-weight: 700; color: #14532d; margin: 0 0 6px;">{{ $isStudentParticipant ? 'Đang là học viên hệ thống' : 'Đã quy đổi học viên thành công' }}</h4>
                        <p style="font-size: 13px; color: #166534; line-height: 1.5; margin: 0 0 16px;">
                            {{ $isStudentParticipant ? 'Người dùng này đang là học viên trong hệ thống và admin có thể xem đầy đủ lịch sử bài test online tại đây.' : 'Khách hàng đã trở thành học viên chính thức trong hệ thống đào tạo.' }}
                        </p>
                        <div style="background-color: #ffffff; padding: 10px; border-radius: 8px; border: 1px solid #bbf7d0; display: inline-block;">
                            <span style="font-size: 12px; color: #475569; font-weight: 600;">Mã số sinh viên:</span>
                            <span style="font-size: 14px; font-weight: 800; color: #16a34a; margin-left: 4px;">{{ $lead->converted_to_masv }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Interactive Tab contents (Mock exams and purchases) -->
        <div>
            <!-- Navigation Tabs -->
            <div class="crm-tabs-header">
                <button class="crm-tab-trigger active" onclick="switchCrmTab(event, 'tab-exams')">
                    <i class="fa fa-file-text-o"></i> Lịch sử test online ({{ count($examAttempts) }})
                </button>
                <button class="crm-tab-trigger" onclick="switchCrmTab(event, 'tab-orders')">
                    <i class="fa fa-shopping-cart"></i> Đơn hàng đã tạo ({{ count($orders) }})
                </button>
            </div>

            <!-- Tab 1: Mock test attempts history -->
            <div id="tab-exams" class="crm-tab-pane active">
                <div id="exam-attempts" class="crm-attempt-list">
                    @forelse($examAttempts as $attempt)
                        @php
                            $passScore = (float) ($attempt->pass_score ?? 50);
                            $attemptScore = $attempt->score !== null ? (float) $attempt->score : null;
                            $scoreClass = $attemptScore === null
                                ? 'is-empty'
                                : ($attemptScore >= $passScore ? 'is-pass' : 'is-fail');

                            $scoreClassBar = $attemptScore === null
                                ? 'is-empty'
                                : ($attemptScore >= $passScore ? 'is-pass' : 'is-fail');

                            $statusBadgeClass = match($attempt->status) {
                                'submitted' => 'submitted',
                                'graded' => 'graded',
                                default => 'draft',
                            };

                            $statusLabel = match($attempt->status) {
                                'submitted' => 'Đã nộp bài',
                                'graded' => 'Đã chấm điểm',
                                'draft' => 'Đang làm bài',
                                default => $attempt->status,
                            };

                            $scoreChange = $attempt->score_change ?? null;
                            $scoreChangeClass = $scoreChange === null
                                ? null
                                : ($scoreChange > 0 ? 'up' : ($scoreChange < 0 ? 'down' : 'flat'));
                            $reviewBackPath = $isStudentParticipant
                                ? route('center.leads.show_student', ['masv' => $lead->converted_to_masv]) . '#exam-attempts'
                                : route('center.leads.show', ['id' => $lead->id]) . '#exam-attempts';
                            $reviewBackUrl = urlencode($reviewBackPath);
                        @endphp

                        <div class="crm-attempt-card">
                            <div class="crm-attempt-top-row">
                                <div class="crm-attempt-info">
                                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                                        <span class="crm-attempt-badge" style="background:#fef2f2;color:var(--primary-color, #dc2626);border:1px solid rgba(220,38,38,0.15);">
                                            Lần {{ (int) ($attempt->attempt_number ?? 0) }}
                                        </span>
                                        @if($scoreChangeClass)
                                            <span class="crm-attempt-badge" style="background:{{ $scoreChange > 0 ? '#ecfdf5' : ($scoreChange < 0 ? '#fef2f2' : '#f8fafc') }};color:{{ $scoreChange > 0 ? '#059669' : ($scoreChange < 0 ? '#dc2626' : '#475569') }};">
                                                {{ $scoreChange > 0 ? '+' : '' }}{{ number_format((float) $scoreChange, 0) }}% so với lần trước
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="crm-attempt-title">{{ $attempt->exam_title ?? ('Đề thi #' . $attempt->exam_id) }}</h4>
                                    <div class="crm-attempt-date">
                                        <i class="fa fa-clock-o"></i>
                                        @if($attempt->submitted_at)
                                            Nộp bài lúc: <strong>{{ Carbon::parse($attempt->submitted_at)->format('H:i, d/m/Y') }}</strong>
                                        @else
                                            Bắt đầu lúc: <strong>{{ Carbon::parse($attempt->created_at)->format('H:i, d/m/Y') }}</strong>
                                        @endif
                                        <span style="color: #cbd5e1;">|</span>
                                        <span class="crm-attempt-badge {{ $statusBadgeClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>
                                </div>

                                <div class="crm-score-box">
                                    <div class="crm-score-value {{ $scoreClass }}">
                                        {{ $attemptScore !== null ? number_format($attemptScore, 0) . '%' : '—' }}
                                    </div>
                                    <div class="crm-score-progress-bar">
                                        <div class="crm-progress-bg">
                                            <div class="crm-progress-fill {{ $scoreClassBar }}" style="width: {{ $attemptScore !== null ? $attemptScore : 0 }}%"></div>
                                        </div>
                                        <div class="crm-score-details">
                                            {{ (int) ($attempt->correct_count ?? 0) }} / {{ (int) ($attempt->total_questions ?? 0) }} câu đúng
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher comments box -->
                            @if(!empty($attempt->teacher_feedback))
                                <div class="crm-feedback-box has-feedback">
                                    <i class="fa fa-commenting"></i>
                                    <div class="crm-feedback-content">
                                        <div class="crm-feedback-label">Nhận xét của giáo viên</div>
                                        <div>{!! nl2br(e($attempt->teacher_feedback)) !!}</div>
                                    </div>
                                </div>
                            @endif

                            <div class="crm-attempt-footer">
                                <a href="/admincp/center/thi/review/{{ $attempt->id }}?back={{ $reviewBackUrl }}" class="crm-btn-review">
                                    <i class="fa fa-eye"></i>
                                    Xem chi tiết bài làm
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="crm-empty-state">
                            <i class="fa fa-file-text-o"></i>
                            <p class="crm-empty-state-text">{{ $isStudentParticipant ? 'Học viên này chưa thực hiện bài test online nào.' : 'Lead này chưa thực hiện bài test online nào.' }}</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Tab 2: Orders history -->
            <div id="tab-orders" class="crm-tab-pane">
                @forelse($orders as $o)
                    @php
                        $orderStatusMeta = [
                            'pending' => ['label' => 'Chờ thanh toán', 'class' => 'is-pending'],
                            'paid' => ['label' => 'Đã thanh toán', 'class' => 'is-paid'],
                            'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'is-confirmed'],
                            'cancelled' => ['label' => 'Đã hủy', 'class' => 'is-cancelled'],
                        ][$o->trang_thai] ?? ['label' => $o->trang_thai, 'class' => 'is-default'];
                    @endphp

                    <div class="crm-order-card">
                        <div class="crm-order-top-bar">
                            <div class="crm-order-code-section">
                                <span class="crm-order-status {{ $orderStatusMeta['class'] }}">
                                    {{ $orderStatusMeta['label'] }}
                                </span>
                                <h4 class="crm-order-code">{{ $o->order_code }}</h4>
                            </div>
                            <span class="crm-order-date">
                                <i class="fa fa-calendar"></i> {{ Carbon::parse($o->created_at)->format('H:i, d/m/Y') }}
                            </span>
                        </div>

                        <div class="crm-order-receipt">
                            <table class="crm-receipt-table">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">Tên khóa học</th>
                                        <th style="text-align: right; width: 140px;">Đơn giá</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($o->items as $item)
                                        <tr>
                                            <td style="text-align: left; font-weight: 600; color: #1e293b;">
                                                {{ $item->ten_khoa_hoc }}
                                            </td>
                                            <td style="text-align: right; font-weight: 700; color: #475569;">
                                                {{ number_format($item->don_gia) }}₫
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @php
                            $orderDiscount = (float)($o->discount_amount ?? $o->giam_gia ?? 0);
                        @endphp
                        <div class="crm-order-summary-row">
                            <span class="crm-order-summary-label">Tạm tính:</span>
                            <span class="crm-order-summary-value">{{ number_format($o->tong_tien ?? $o->thanh_toan + $orderDiscount) }}₫</span>
                        </div>
                        @if($orderDiscount > 0)
                            <div class="crm-order-summary-row">
                                <span class="crm-order-summary-label">
                                    Giảm giá
                                    @if(!empty($o->coupon_code))
                                        ({{ $o->coupon_code }})
                                    @endif:
                                </span>
                                <span class="crm-order-summary-value" style="color:#059669;">-{{ number_format($orderDiscount) }}₫</span>
                            </div>
                        @endif

                        <div class="crm-order-summary-row">
                            <span class="crm-order-summary-label">Số tiền thanh toán:</span>
                            <span class="crm-order-summary-value">{{ number_format($o->thanh_toan) }}₫</span>
                        </div>
                    </div>
                @empty
                    <div class="crm-empty-state">
                        <i class="fa fa-shopping-cart"></i>
                        <p class="crm-empty-state-text">Lead này chưa có đơn hàng nào được tạo.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Handles switching between CRM details tab panels.
     *
     * @param {Event} event
     * @param {string} tabId
     * @returns {void}
     */
    function switchCrmTab(event, tabId) {
        const triggers = document.querySelectorAll('.crm-tab-trigger');
        triggers.forEach(trigger => {
            trigger.classList.remove('active');
        });

        event.currentTarget.classList.add('active');

        const panes = document.querySelectorAll('.crm-tab-pane');
        panes.forEach(pane => {
            pane.classList.remove('active');
        });

        const targetPane = document.getElementById(tabId);
        if (targetPane) {
            targetPane.classList.add('active');
        }
    }
</script>
@endsection

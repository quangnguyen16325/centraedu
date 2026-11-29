@extends('trungtam.center_admin_master')
@section('title', 'Cấu hình thanh toán')

@section('content')
<style>
    .pay-cfg-container {
        width: 100%;
        max-width: 1680px;
        margin: 0 auto;
        padding: 0 4px 24px;
        box-sizing: border-box;
        color: #1e293b;
        font-family: Inter, system-ui, -apple-system, sans-serif;
    }

    .pay-cfg-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 20px;
        padding-bottom: 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .pay-cfg-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 18px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
    }

    .pay-cfg-tab-btn:hover {
        color: var(--primary-color, #1E3A8A);
        text-decoration: none;
    }

    .pay-cfg-tab-btn.active {
        color: var(--primary-color, #1E3A8A);
        border-bottom-color: var(--primary-color, #1E3A8A);
        background: transparent;
    }

    .pay-cfg-tab-pane {
        display: none;
    }

    .pay-cfg-tab-pane.active {
        display: block;
    }

    .pay-cfg-overview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .pay-cfg-overview-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-sizing: border-box;
        min-width: 0;
    }

    .pay-cfg-overview-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }

    .pay-cfg-overview-card.accent-vnpay { border-left: 4px solid #0284c7; }
    .pay-cfg-overview-card.accent-momo { border-left: 4px solid #d82d8b; }
    .pay-cfg-overview-card.accent-bank { border-left: 4px solid #2563eb; }
    .pay-cfg-overview-card.accent-payos { border-left: 4px solid #7c3aed; }

    .pay-cfg-gateway-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .accent-vnpay .pay-cfg-gateway-icon { background: #e0f2fe; color: #0369a1; }
    .accent-momo .pay-cfg-gateway-icon { background: #fce7f3; color: #be185d; }
    .accent-bank .pay-cfg-gateway-icon { background: #dbeafe; color: #1d4ed8; }
    .accent-payos .pay-cfg-gateway-icon { background: #f3e8ff; color: #6b21a8; }

    .pay-cfg-gateway-meta {
        flex: 1;
        min-width: 0;
    }

    .pay-cfg-gateway-meta-title {
        font-size: 14px;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 2px;
        line-height: 1.2;
    }

    .pay-cfg-gateway-meta-sub {
        font-size: 11.5px;
        color: #64748b;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .pay-cfg-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        box-sizing: border-box;
    }

    .pay-cfg-card.accent-vnpay { border-left: 4px solid #0284c7; }
    .pay-cfg-card.accent-momo { border-left: 4px solid #d82d8b; }
    .pay-cfg-card.accent-bank { border-left: 4px solid #2563eb; }
    .pay-cfg-card.accent-payos { border-left: 4px solid #7c3aed; }

    .pay-cfg-card-header {
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pay-cfg-card-title {
        font-size: 15px;
        font-weight: 750;
        color: #0f172a;
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .pay-cfg-card-title-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .pay-cfg-card-body {
        padding: 20px;
    }

    .pay-cfg-form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .pay-cfg-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .pay-cfg-label {
        margin: 0;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        line-height: 1.2;
    }

    .pay-cfg-input {
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 12px;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        background: #ffffff;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .pay-cfg-input:focus {
        border-color: var(--primary-color, #1E3A8A);
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12);
    }

    .pay-cfg-input[readonly] {
        background: #f8fafc;
        color: #64748b;
    }

    .pay-cfg-help {
        margin: 2px 0 0;
        font-size: 11px;
        color: #94a3b8;
        line-height: 1.4;
    }

    .pay-cfg-secret-wrapper {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .pay-cfg-secret-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        user-select: none;
        margin-top: 2px;
    }

    .pay-cfg-secret-toggle input[type="checkbox"] {
        margin: 0;
        width: 15px;
        height: 15px;
        accent-color: var(--primary-color, #1E3A8A);
        cursor: pointer;
    }

    .center-switch-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        cursor: pointer;
        user-select: none;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
    }

    .center-switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 22px;
        flex-shrink: 0;
    }

    .center-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .center-switch-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: 0.25s ease;
        border-radius: 22px;
    }

    .center-switch-slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: #ffffff;
        transition: 0.25s ease;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .center-switch input:checked + .center-switch-slider {
        background-color: #10b981;
    }

    .center-switch input:checked + .center-switch-slider:before {
        transform: translateX(18px);
    }

    .pay-cfg-webhook-box {
        display: flex !important;
        align-items: stretch !important;
        width: 100% !important;
        max-width: 100% !important;
        position: relative !important;
    }

    .pay-cfg-webhook-input {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
        border-right: none !important;
        font-family: monospace !important;
        font-size: 12.5px !important;
        height: 40px !important;
        background: #f8fafc !important;
    }

    .pay-cfg-webhook-copy-btn {
        flex: 0 0 auto !important;
        height: 40px !important;
        padding: 0 18px !important;
        border: 1px solid #cbd5e1 !important;
        border-left: none !important;
        border-top-right-radius: 10px !important;
        border-bottom-right-radius: 10px !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        background: #ffffff !important;
        color: #334155 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 7px !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        line-height: 1 !important;
    }

    .pay-cfg-webhook-copy-btn:hover {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        border-color: #bfdbfe !important;
    }

    .center-btn {
        box-sizing: border-box;
        height: 40px;
        min-height: 40px;
        padding: 0 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none !important;
        white-space: nowrap;
        border: 1px solid transparent;
        line-height: 1;
    }

    .center-btn-primary {
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.25) !important;
    }

    .center-btn-primary:hover {
        background: linear-gradient(135deg, #450a0a, var(--primary-dark, #172554)) !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(var(--primary-rgb, 30, 58, 138), 0.35) !important;
        color: #ffffff !important;
    }

    .center-btn-outline {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #475569 !important;
    }

    .center-btn-outline:hover {
        background: #f8fafc !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }

    .edura-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
        white-space: nowrap;
    }

    .edura-badge--success {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #a7f3d0;
    }

    .edura-badge--muted {
        background: #f8fafc;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .pay-cfg-table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .pay-cfg-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .pay-cfg-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        padding: 12px 16px;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .pay-cfg-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        vertical-align: middle;
        text-align: center;
    }

    .pay-cfg-table tr:hover td {
        background: #f8fafc;
    }

    .pay-cfg-table tr:last-child td {
        border-bottom: none;
    }

    .pay-cfg-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
        font-size: 13px;
    }

    .pay-cfg-action-btn:hover {
        background: #1d4ed8;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(29, 78, 216, 0.25);
    }

    .center-pagination-wrapper {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 16px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        padding: 12px 18px !important;
        margin-top: 16px !important;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04) !important;
        width: 100% !important;
        box-sizing: border-box !important;
        flex-wrap: wrap !important;
    }

    .center-pagination-info {
        font-size: 13.5px !important;
        color: #64748b !important;
        font-weight: 500 !important;
    }

    .center-pagination {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        margin: 0 !important;
        padding: 0 !important;
        list-style: none !important;
    }

    .center-pagination-arrow,
    .center-pagination-num {
        min-width: 38px !important;
        height: 38px !important;
        padding: 0 12px !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #334155 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        text-decoration: none !important;
        transition: all 0.15s ease !important;
        cursor: pointer !important;
        user-select: none !important;
        box-sizing: border-box !important;
    }

    .center-pagination-arrow:hover,
    .center-pagination-num:hover {
        border-color: var(--primary-color, #1E3A8A) !important;
        color: var(--primary-color, #1E3A8A) !important;
        background-color: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
        text-decoration: none !important;
    }

    .center-pagination-num.active {
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
        border-color: var(--primary-dark, #172554) !important;
        color: #ffffff !important;
    }

    .center-pagination-arrow.disabled {
        color: #cbd5e1 !important;
        background: #f8fafc !important;
        border-color: #f1f5f9 !important;
        pointer-events: none !important;
        cursor: not-allowed !important;
    }

    .pay-cfg-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #0f172a;
        color: #ffffff;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 9999;
        display: none;
        align-items: center;
        gap: 8px;
        animation: toastFadeIn 0.25s ease;
    }

    @keyframes toastFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pay-cfg-alert-success {
        padding: 12px 18px;
        border-radius: 12px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    @media (max-width: 1200px) {
        .pay-cfg-overview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .pay-cfg-overview-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .pay-cfg-card-body {
            padding: 14px;
        }

        .pay-cfg-form-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .pay-cfg-save-bar {
            text-align: center !important;
        }

        .pay-cfg-save-bar .center-btn {
            width: 100%;
        }

        .center-pagination-wrapper {
            flex-direction: column !important;
            align-items: center !important;
            gap: 12px !important;
        }
    }
</style>

<div class="pay-cfg-container">

    <x-center.page-header
        title="Cấu hình thanh toán"
        description="Quản lý tích hợp các cổng thanh toán trực tuyến, bảo mật cấu hình API và theo dõi báo cáo doanh thu."
        icon="fa-credit-card"
        badge="{{ $active_gateways_count }} / 4 cổng hoạt động"
    />

    @if(session('flash_message'))
        <div class="pay-cfg-alert-success">
            <i class="fa fa-check-circle" style="color:#10b981;font-size:16px" aria-hidden="true"></i>
            <span>{{ session('flash_message') }}</span>
        </div>
    @endif

    <div class="pay-cfg-tabs" role="tablist">
        <button type="button" class="pay-cfg-tab-btn active" data-tab="tab-config" role="tab" aria-selected="true">
            <i class="fa fa-sliders" aria-hidden="true"></i>
            <span>Cấu hình phương thức thanh toán</span>
        </button>
        <button type="button" class="pay-cfg-tab-btn" data-tab="tab-reports" role="tab" aria-selected="false">
            <i class="fa fa-bar-chart" aria-hidden="true"></i>
            <span>Báo cáo & Lịch sử giao dịch</span>
        </button>
    </div>

    <div class="pay-cfg-tab-pane active" id="tab-config" role="tabpanel">
        <form method="POST" action="{{ url('/admincp/center/cau-hinh-thanh-toan') }}" id="paymentConfigForm">
            @csrf

            <div class="pay-cfg-overview-grid">
                <div class="pay-cfg-overview-card accent-vnpay">
                    <div class="pay-cfg-gateway-icon">🏦</div>
                    <div class="pay-cfg-gateway-meta">
                        <h4 class="pay-cfg-gateway-meta-title">VNPay</h4>
                        <p class="pay-cfg-gateway-meta-sub">Thẻ ATM / QR / Visa</p>
                    </div>
                    <div>
                        <span class="edura-badge {{ $settings['vnpay']['enabled'] ? 'edura-badge--success' : 'edura-badge--muted' }}">
                            {{ $settings['vnpay']['enabled'] ? 'Đang bật' : 'Tắt' }}
                        </span>
                    </div>
                </div>

                <div class="pay-cfg-overview-card accent-momo">
                    <div class="pay-cfg-gateway-icon">📱</div>
                    <div class="pay-cfg-gateway-meta">
                        <h4 class="pay-cfg-gateway-meta-title">MoMo</h4>
                        <p class="pay-cfg-gateway-meta-sub">Ví điện tử MoMo</p>
                    </div>
                    <div>
                        <span class="edura-badge {{ $settings['momo']['enabled'] ? 'edura-badge--success' : 'edura-badge--muted' }}">
                            {{ $settings['momo']['enabled'] ? 'Đang bật' : 'Tắt' }}
                        </span>
                    </div>
                </div>

                <div class="pay-cfg-overview-card accent-bank">
                    <div class="pay-cfg-gateway-icon">💳</div>
                    <div class="pay-cfg-gateway-meta">
                        <h4 class="pay-cfg-gateway-meta-title">Chuyển khoản</h4>
                        <p class="pay-cfg-gateway-meta-sub">VietQR thủ công</p>
                    </div>
                    <div>
                        <span class="edura-badge {{ $settings['bank']['enabled'] ? 'edura-badge--success' : 'edura-badge--muted' }}">
                            {{ $settings['bank']['enabled'] ? 'Đang bật' : 'Tắt' }}
                        </span>
                    </div>
                </div>

                <div class="pay-cfg-overview-card accent-payos">
                    <div class="pay-cfg-gateway-icon">⚡</div>
                    <div class="pay-cfg-gateway-meta">
                        <h4 class="pay-cfg-gateway-meta-title">PayOS</h4>
                        <p class="pay-cfg-gateway-meta-sub">VietQR tự động</p>
                    </div>
                    <div>
                        <span class="edura-badge {{ $settings['payos']['configured'] ? 'edura-badge--success' : 'edura-badge--muted' }}">
                            {{ $settings['payos']['configured'] ? 'Đã cấu hình' : 'Chưa cấu hình' }}
                        </span>
                    </div>
                </div>
            </div>

            <section class="pay-cfg-card accent-vnpay">
                <header class="pay-cfg-card-header">
                    <h3 class="pay-cfg-card-title">
                        <span class="pay-cfg-card-title-icon" style="background:#e0f2fe;color:#0369a1">🏦</span>
                        <span>VNPay — Cổng thanh toán trực tuyến</span>
                    </h3>
                    <div>
                        <label class="center-switch-label">
                            <span>Bật cổng VNPay</span>
                            <span class="center-switch">
                                <input type="checkbox" name="vnpay_enabled" value="1" @checked($settings['vnpay']['enabled'])>
                                <span class="center-switch-slider"></span>
                            </span>
                        </label>
                    </div>
                </header>
                <div class="pay-cfg-card-body">
                    <div class="pay-cfg-form-row">
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="vnpayTmnCode">
                                <i class="fa fa-key" style="color:#0284c7" aria-hidden="true"></i> TMN Code (Merchant ID)
                            </label>
                            <input type="text" id="vnpayTmnCode" name="vnpay_tmn_code" class="pay-cfg-input"
                                   value="{{ $settings['vnpay']['tmn_code'] }}" placeholder="VD: ABCDEF12">
                            <small class="pay-cfg-help">Mã định danh Merchant được cấp trên VNPay Merchant Portal.</small>
                        </div>
                        <div class="pay-cfg-form-group pay-cfg-secret-wrapper">
                            <label class="pay-cfg-label" for="vnpayHashSecretInput">
                                <i class="fa fa-lock" style="color:#0284c7" aria-hidden="true"></i> Hash Secret
                            </label>
                            <input type="password" id="vnpayHashSecretInput" name="vnpay_hash_secret" class="pay-cfg-input"
                                   value="{{ $settings['vnpay']['hash_secret_masked'] }}" placeholder="••••••••" readonly>
                            <label class="pay-cfg-secret-toggle">
                                <input type="checkbox" name="change_vnpay_secret" id="changeVnpaySecretToggle" value="1">
                                <span>Thay đổi Hash Secret</span>
                            </label>
                        </div>
                    </div>
                    <div class="pay-cfg-form-group">
                        <label class="center-switch-label">
                            <span class="center-switch">
                                <input type="checkbox" name="vnpay_sandbox" value="1" @checked($settings['vnpay']['sandbox'])>
                                <span class="center-switch-slider"></span>
                            </span>
                            <span>🧪 Chế độ Sandbox (môi trường thử nghiệm VNPay)</span>
                        </label>
                    </div>
                </div>
            </section>

            {{-- MoMo Config --}}
            <section class="pay-cfg-card accent-momo">
                <header class="pay-cfg-card-header">
                    <h3 class="pay-cfg-card-title">
                        <span class="pay-cfg-card-title-icon" style="background:#fce7f3;color:#be185d">📱</span>
                        <span>MoMo — Ví điện tử</span>
                    </h3>
                    <div>
                        <label class="center-switch-label">
                            <span>Bật cổng MoMo</span>
                            <span class="center-switch">
                                <input type="checkbox" name="momo_enabled" value="1" @checked($settings['momo']['enabled'])>
                                <span class="center-switch-slider"></span>
                            </span>
                        </label>
                    </div>
                </header>
                <div class="pay-cfg-card-body">
                    <div class="pay-cfg-form-row">
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="momoPartnerCode">
                                <i class="fa fa-building" style="color:#d82d8b" aria-hidden="true"></i> Partner Code
                            </label>
                            <input type="text" id="momoPartnerCode" name="momo_partner_code" class="pay-cfg-input"
                                   value="{{ $settings['momo']['partner_code'] }}" placeholder="MOMO_xxx">
                        </div>
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="momoAccessKey">
                                <i class="fa fa-key" style="color:#d82d8b" aria-hidden="true"></i> Access Key
                            </label>
                            <input type="text" id="momoAccessKey" name="momo_access_key" class="pay-cfg-input"
                                   value="{{ $settings['momo']['access_key'] }}" placeholder="Access Key">
                        </div>
                        <div class="pay-cfg-form-group pay-cfg-secret-wrapper">
                            <label class="pay-cfg-label" for="momoSecretKeyInput">
                                <i class="fa fa-lock" style="color:#d82d8b" aria-hidden="true"></i> Secret Key
                            </label>
                            <input type="password" id="momoSecretKeyInput" name="momo_secret_key" class="pay-cfg-input"
                                   value="{{ $settings['momo']['secret_key_masked'] }}" placeholder="••••••••" readonly>
                            <label class="pay-cfg-secret-toggle">
                                <input type="checkbox" name="change_momo_secret" id="changeMomoSecretToggle" value="1">
                                <span>Thay đổi Secret Key</span>
                            </label>
                        </div>
                    </div>
                    <div class="pay-cfg-form-group">
                        <label class="center-switch-label">
                            <span class="center-switch">
                                <input type="checkbox" name="momo_sandbox" value="1" @checked($settings['momo']['sandbox'])>
                                <span class="center-switch-slider"></span>
                            </span>
                            <span>🧪 Chế độ Sandbox (môi trường thử nghiệm MoMo)</span>
                        </label>
                    </div>
                </div>
            </section>

            {{-- Bank Transfer Config --}}
            <section class="pay-cfg-card accent-bank">
                <header class="pay-cfg-card-header">
                    <h3 class="pay-cfg-card-title">
                        <span class="pay-cfg-card-title-icon" style="background:#dbeafe;color:#1d4ed8">💳</span>
                        <span>Chuyển khoản ngân hàng — VietQR</span>
                    </h3>
                    <div>
                        <label class="center-switch-label">
                            <span>Bật Chuyển khoản</span>
                            <span class="center-switch">
                                <input type="checkbox" name="bank_enabled" value="1" @checked($settings['bank']['enabled'])>
                                <span class="center-switch-slider"></span>
                            </span>
                        </label>
                    </div>
                </header>
                <div class="pay-cfg-card-body">
                    <div class="pay-cfg-form-row">
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="bankName">Tên ngân hàng (VietQR Code)</label>
                            <input type="text" id="bankName" name="bank_name" class="pay-cfg-input"
                                   value="{{ $settings['bank']['bank_name'] }}" placeholder="VD: VCB, TCB, MB">
                            <small class="pay-cfg-help">Mã viết tắt chuẩn VietQR.io</small>
                        </div>
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="bankAccount">Số tài khoản</label>
                            <input type="text" id="bankAccount" name="bank_account" class="pay-cfg-input"
                                   value="{{ $settings['bank']['bank_account'] }}" placeholder="VD: 1234567890">
                        </div>
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="bankHolder">Chủ tài khoản</label>
                            <input type="text" id="bankHolder" name="bank_holder" class="pay-cfg-input"
                                   value="{{ $settings['bank']['bank_holder'] }}" placeholder="VD: NGUYEN VAN A">
                        </div>
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label" for="bankBranch">Chi nhánh (tùy chọn)</label>
                            <input type="text" id="bankBranch" name="bank_branch" class="pay-cfg-input"
                                   value="{{ $settings['bank']['bank_branch'] }}" placeholder="VD: CN Đà Nẵng">
                        </div>
                    </div>
                </div>
            </section>

{{-- PayOS Config (read from .env) --}}
            <section class="pay-cfg-card accent-payos">
                <header class="pay-cfg-card-header">
                    <h3 class="pay-cfg-card-title">
                        <span class="pay-cfg-card-title-icon" style="background:#f3e8ff;color:#6b21a8">⚡</span>
                        <span>PayOS — Tự động xác nhận qua VietQR</span>
                    </h3>
                    <div>
                        <span class="edura-badge {{ $settings['payos']['configured'] ? 'edura-badge--success' : 'edura-badge--muted' }}">
                            {{ $settings['payos']['configured'] ? 'Đã cấu hình .env' : 'Chưa cấu hình .env' }}
                        </span>
                    </div>
                </header>
                <div class="pay-cfg-card-body">
                    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:12px 16px;color:#1e40af;font-size:12.5px;line-height:1.5;margin-bottom:16px">
                        <strong><i class="fa fa-info-circle"></i> Lưu ý bảo mật:</strong> Các API Key của PayOS (Client ID, API Key, Checksum Key) được lưu trong biến môi trường hệ thống (file <code>.env</code>) để tăng cường bảo mật.
                    </div>
                    <div class="pay-cfg-form-row">
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label">Client ID</label>
                            <input type="text" class="pay-cfg-input" value="{{ $settings['payos']['client_id_masked'] }}" readonly>
                        </div>
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label">API Key</label>
                            <input type="text" class="pay-cfg-input" value="{{ $settings['payos']['api_key_masked'] }}" readonly>
                        </div>
                        <div class="pay-cfg-form-group">
                            <label class="pay-cfg-label">Checksum Key</label>
                            <input type="text" class="pay-cfg-input" value="{{ $settings['payos']['checksum_key_masked'] }}" readonly>
                        </div>
                    </div>

                    <div class="pay-cfg-form-group">
                        <label class="pay-cfg-label" for="payosWebhookInput">Webhook URL (Dán vào PayOS Dashboard)</label>
                        <div class="pay-cfg-webhook-box">
                            <input type="text" id="payosWebhookInput" class="pay-cfg-input pay-cfg-webhook-input"
                                   value="{{ $settings['payos']['webhook_url'] }}" readonly>
                            <button type="button" class="pay-cfg-webhook-copy-btn" id="copyWebhookBtn" title="Sao chép Webhook URL">
                                <i class="fa fa-copy" id="copyWebhookIcon" aria-hidden="true"></i>
                                <span id="copyWebhookText">Sao chép</span>
                            </button>
                        </div>
                        <small class="pay-cfg-help">PayOS sẽ tự động gửi thông báo thanh toán thành công đến địa chỉ Webhook này.</small>
                    </div>
                </div>
            </section>

            {{-- Save --}}
            <div class="pay-cfg-save-bar" style="text-align:right;margin-bottom:20px">
                <button type="submit" class="center-btn center-btn-primary" id="saveConfigBtn" style="padding:0 28px;height:42px">
                    <i class="fa fa-save" aria-hidden="true"></i>
                    <span>Lưu cấu hình thanh toán</span>
                </button>
            </div>
        </form>
    </div>

    <div class="pay-cfg-tab-pane" id="tab-reports" role="tabpanel">

        {{-- Summary cards --}}
        <x-center.stat-cards :items="$stat_cards" id="reportStatCardsContainer" />

        <section class="center-data-table-panel" id="statsMethodPanel" style="margin-bottom:20px">
            <div class="center-data-table-panel-head">
                <strong class="center-data-table-panel-title">
                    <i class="fa fa-pie-chart" style="color:var(--primary-color, #1E3A8A);margin-right:6px" aria-hidden="true"></i>
                    Thống kê theo phương thức thanh toán
                </strong>
                <span class="center-data-table-panel-meta">Chi tiết tổng số đơn, đơn đã xác nhận, đơn chờ xử lý và doanh thu thực thu theo từng kênh</span>
            </div>

            <div class="center-data-table-scroll-hint">
                <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <x-center.data-table min-width="650" layout="auto" label="Thống kê theo phương thức thanh toán">
                <x-slot:head>
                    <tr>
                        <th style="font-weight:700">Phương thức</th>
                        <th style="font-weight:700;text-align:center">Tổng số đơn</th>
                        <th style="font-weight:700;text-align:center">Đã xác nhận</th>
                        <th style="font-weight:700;text-align:center">Chờ xử lý</th>
                        <th style="font-weight:700;text-align:right">Doanh thu</th>
                    </tr>
                </x-slot:head>

                @forelse($stats['by_method'] as $bm)
                <tr>
                    <td>
                        <div class="center-data-cell-main">{{ $bm['label'] }}</div>
                    </td>
                    <td style="text-align:center;font-weight:600">{{ $bm['total'] }}</td>
                    <td style="text-align:center">
                        <span class="edura-badge edura-badge--success">{{ $bm['confirmed'] }}</span>
                    </td>
                    <td style="text-align:center">
                        <span class="edura-badge" style="background:#fef3c7;color:#b45309;border:1px solid #fde68a">{{ $bm['pending'] }}</span>
                    </td>
                    <td style="font-weight:750;color:#0f172a;text-align:right">{{ $bm['revenue_formatted'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:0;border:none">
                        <x-center.empty-state
                            id="noStatsFound"
                            icon="fa-pie-chart"
                            title="Chưa có dữ liệu thống kê"
                            description="Không có dữ liệu phát sinh trong khoảng thời gian đã chọn."
                            style="display:block;margin:20px 0;"
                        />
                    </td>
                </tr>
                @endforelse
            </x-center.data-table>
        </section>

        <x-center.filter-bar
            id="reportFilterForm"
            action="{{ url('/admincp/center/cau-hinh-thanh-toan') }}"
            method="GET"
            title="Bộ lọc báo cáo & đơn hàng"
            :collapsible="true"
            :default-collapsed="false"
            search-name="search"
            search-label="Tìm kiếm"
            :search-value="$filters['search'] ?? ''"
            search-placeholder="Tìm kiếm mã đơn, khách hàng, email..."
            reset-url="{{ url('/admincp/center/cau-hinh-thanh-toan#reports') }}"
        >
            <x-slot name="fields">
                <x-center.form-date id="filterFromDate" name="from_date" :value="$filters['from_date']" label="Từ ngày" />
                <x-center.form-date id="filterToDate" name="to_date" :value="$filters['to_date']" label="Đến ngày" />
                <x-center.form-select id="filterMethod" name="phuong_thuc" :options="$filters['method_select_options']" :selected="$filters['phuong_thuc']" placeholder="Phương thức" label="Phương thức" :show-placeholder="false" />
                <x-center.form-select id="filterStatus" name="trang_thai" :options="$filters['status_select_options']" :selected="$filters['trang_thai']" placeholder="Trạng thái" label="Trạng thái" :show-placeholder="false" />
            </x-slot>
            <x-slot name="actions">
                <button type="submit" class="center-filter-btn-submit">
                    <i class="fa fa-filter" aria-hidden="true"></i> Lọc
                </button>
                <button type="button" id="resetFilterBtn" class="center-filter-btn-reset">
                    <i class="fa fa-refresh" aria-hidden="true"></i> Đặt lại
                </button>
            </x-slot>
        </x-center.filter-bar>

        <section class="center-data-table-panel" id="ordersTablePanel">
            <div class="center-data-table-panel-head">
                <strong class="center-data-table-panel-title">
                    <i class="fa fa-list-alt" style="color:var(--primary-color, #1E3A8A);margin-right:6px" aria-hidden="true"></i>
                    Danh sách đơn hàng gần đây
                </strong>
                <span class="center-data-table-panel-meta">Hiển thị các giao dịch mới nhất và trạng thái thanh toán</span>
            </div>

            <div class="center-data-table-scroll-hint">
                <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <x-center.data-table min-width="960" layout="auto" label="Danh sách đơn hàng gần đây" id="ordersDataTable">
                <x-slot:head>
                    <tr>
                        <th style="width:50px;text-align:center">#</th>
                        <th style="width:140px">Mã đơn</th>
                        <th style="min-width:180px">Khách hàng</th>
                        <th style="width:160px">Phương thức</th>
                        <th style="width:150px">Số tiền</th>
                        <th style="width:130px;text-align:center">Trạng thái</th>
                        <th style="width:130px;text-align:center">Ngày tạo</th>
                        <th style="width:80px;text-align:center">Thao tác</th>
                    </tr>
                </x-slot:head>

                @forelse($orders as $ord)
                <tr>
                    <td style="text-align:center;color:#64748b;font-weight:600">{{ $ord['id'] }}</td>
                    <td>
                        <a href="{{ $ord['detail_url'] }}" style="font-weight:750;color:var(--primary-color, #1E3A8A);text-decoration:none">
                            {{ $ord['order_code'] }}
                        </a>
                    </td>
                    <td>
                        <div class="center-data-cell-main">{{ $ord['customer_name'] }}</div>
                        @if(!empty($ord['customer_email']) && $ord['customer_email'] !== $ord['customer_name'])
                            <div class="center-data-cell-sub">{{ $ord['customer_email'] }}</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;color:#334155">{{ $ord['method_label'] }}</div>
                    </td>
                    <td>
                        <div style="font-weight:750;color:#0f172a">{{ $ord['amount_formatted'] }}</div>
                        @if(!empty($ord['discount_formatted']))
                            <div style="font-size:11px;color:#059669;margin-top:2px">
                                -{{ $ord['discount_formatted'] }} {{ !empty($ord['coupon_code']) ? '(' . $ord['coupon_code'] . ')' : '' }}
                            </div>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <span class="edura-badge" style="background:{{ $ord['status_bg'] }};color:{{ $ord['status_color'] }};border:1px solid {{ $ord['status_border'] }}">
                            {{ $ord['status_label'] }}
                        </span>
                    </td>
                    <td style="color:#64748b;font-size:12px;text-align:center">{{ $ord['created_at_formatted'] }}</td>
                    <td style="text-align:center">
                        <a href="{{ $ord['detail_url'] }}" class="pay-cfg-action-btn" title="Xem chi tiết đơn hàng">
                            <i class="fa fa-eye" aria-hidden="true"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding:0;border:none">
                        <x-center.empty-state
                            id="noOrdersFound"
                            icon="fa-inbox"
                            title="Không tìm thấy đơn hàng nào"
                            description="Thử thay đổi từ khóa hoặc khoảng ngày tìm kiếm."
                            style="display:block;margin:20px 0;"
                        />
                    </td>
                </tr>
                @endforelse
            </x-center.data-table>
        </section>

        <div id="paginationWrapperContainer">
            <x-center.pagination :paginator="$orders_paginator" item-label="đơn hàng" />
        </div>

    </div>

</div>

<div id="payCfgToast" class="pay-cfg-toast" role="status" aria-live="polite">
    <i class="fa fa-check-circle" style="color:#34d399;font-size:16px" aria-hidden="true"></i>
    <span id="payCfgToastText">Thao tác thành công</span>
</div>

<script>
    const jsConstants = @json($js_constants);
    let activeRequest = null;
    let debounceTimer = null;

    document.addEventListener('DOMContentLoaded', function () {
        initTabs();
        initSecretToggles();
        initCopyWebhook();
        initFormSubmissions();
        initFilterListeners();
    });

    function showToast(message) {
        const toast = document.getElementById('payCfgToast');
        const text = document.getElementById('payCfgToastText');

        if (!toast || !text) {
            return;
        }

        text.textContent = message;
        toast.style.display = 'flex';
        setTimeout(function () {
            toast.style.display = 'none';
        }, 3000);
    }

    function initTabs() {
        const tabs = document.querySelectorAll('.pay-cfg-tab-btn');
        const panes = document.querySelectorAll('.pay-cfg-tab-pane');

        function switchTab(tabId) {
            tabs.forEach(function (t) {
                const isActive = t.getAttribute('data-tab') === tabId;
                t.classList.toggle('active', isActive);
                t.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            panes.forEach(function (p) {
                p.classList.toggle('active', p.id === tabId);
            });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function (e) {
                e.preventDefault();
                const tabId = this.getAttribute('data-tab');
                switchTab(tabId);
                window.location.hash = tabId === 'tab-reports' ? '#reports' : '#config';
            });
        });

        if (window.location.hash === '#reports') {
            switchTab('tab-reports');
        }
    }

    function initSecretToggles() {
        const vnpayToggle = document.getElementById('changeVnpaySecretToggle');
        const vnpayInput = document.getElementById('vnpayHashSecretInput');

        if (vnpayToggle && vnpayInput) {
            vnpayToggle.addEventListener('change', function () {
                if (this.checked) {
                    vnpayInput.removeAttribute('readonly');
                    vnpayInput.value = '';
                    vnpayInput.focus();
                } else {
                    vnpayInput.setAttribute('readonly', 'readonly');
                    vnpayInput.value = '••••••••';
                }
            });
        }

        const momoToggle = document.getElementById('changeMomoSecretToggle');
        const momoInput = document.getElementById('momoSecretKeyInput');

        if (momoToggle && momoInput) {
            momoToggle.addEventListener('change', function () {
                if (this.checked) {
                    momoInput.removeAttribute('readonly');
                    momoInput.value = '';
                    momoInput.focus();
                } else {
                    momoInput.setAttribute('readonly', 'readonly');
                    momoInput.value = '••••••••';
                }
            });
        }
    }

    function initCopyWebhook() {
        const copyBtn = document.getElementById('copyWebhookBtn');
        const webhookInput = document.getElementById('payosWebhookInput');
        const copyIcon = document.getElementById('copyWebhookIcon');
        const copyText = document.getElementById('copyWebhookText');

        if (copyBtn && webhookInput) {
            copyBtn.addEventListener('click', function () {
                const textToCopy = webhookInput.value;

                function onCopied() {
                    showToast(jsConstants.copy_success_msg || '✅ Đã sao chép Webhook URL!');
                    
                    if (copyIcon && copyText) {
                        copyIcon.className = 'fa fa-check';
                        copyText.textContent = 'Đã chép!';
                        setTimeout(function () {
                            copyIcon.className = 'fa fa-copy';
                            copyText.textContent = 'Sao chép';
                        }, 2000);
                    }
                }

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(textToCopy).then(onCopied).catch(function () {
                        webhookInput.select();
                        document.execCommand('copy');
                        onCopied();
                    });
                } else {
                    webhookInput.select();
                    document.execCommand('copy');
                    onCopied();
                }
            });
        }
    }

    function initFormSubmissions() {
        const configForm = document.getElementById('paymentConfigForm');
        const saveBtn = document.getElementById('saveConfigBtn');

        if (configForm && saveBtn) {
            configForm.addEventListener('submit', function () {
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> <span>Đang lưu...</span>';
            });
        }
    }

    function initFilterListeners() {
        const filterForm = document.getElementById('reportFilterForm');
        const resetBtn = document.getElementById('resetFilterBtn');

        if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                fetchReportData(1);
            });

            filterForm.addEventListener('change', function () {
                fetchReportData(1);
            });

            const searchInput = filterForm.querySelector('input[name="search"]');

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(function () {
                        fetchReportData(1);
                    }, 400);
                });
            }
        }

        if (resetBtn && filterForm) {
            resetBtn.addEventListener('click', function () {
                filterForm.reset();
                const customSelects = filterForm.querySelectorAll('[data-center-form-select]');
                customSelects.forEach(function (cs) {
                    const sel = cs.querySelector('select');
                    const span = cs.querySelector('.center-form-select__button span');
                    const firstOption = cs.querySelector('.center-form-select__option');
                    
                    if (sel) sel.value = '';
                    
                    if (span && firstOption) span.textContent = firstOption.textContent;
                });
                fetchReportData(1);
            });
        }

        document.addEventListener('click', function (e) {
            const pageLink = e.target.closest('#paginationWrapperContainer a');

            if (pageLink && !pageLink.classList.contains('disabled') && !pageLink.classList.contains('active')) {
                e.preventDefault();
                let pageVal = pageLink.getAttribute('data-page');

                if (!pageVal && pageLink.href) {
                    try {
                        const urlObj = new URL(pageLink.href, window.location.origin);
                        pageVal = urlObj.searchParams.get('page');
                    } catch (_) {
                        const match = pageLink.href.match(/[?&]page=(\d+)/);
                        
                        if (match) {
                            pageVal = match[1];
                        }
                    }
                }

                if (pageVal) {
                    fetchReportData(pageVal);
                }
            }
        });
    }

    function fetchReportData(page) {
        if (activeRequest) {
            activeRequest.abort();
        }

        const filterForm = document.getElementById('reportFilterForm');
        const formData = new FormData(filterForm);

        const params = new URLSearchParams();
        formData.forEach(function (val, key) {
            if (val !== null && val !== '') {
                params.append(key, val);
            }
        });
        params.set('page', page);

        const tbody = document.getElementById('ordersTableBody');

        if (tbody) {
            tbody.style.opacity = '0.5';
        }

        const controller = new AbortController();
        activeRequest = controller;

        const requestUrl = jsConstants.api_url + '?' + params.toString();

        fetch(requestUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            signal: controller.signal
        })
        .then(function (res) {
            if (!res.ok) {
                throw new Error('HTTP error ' + res.status);
            }

            return res.json();
        })
        .then(function (data) {
            renderReportView(data);

            if (tbody) {
                tbody.style.opacity = '1';
            }

            activeRequest = null;
        })
        .catch(function (err) {
            if (err.name === 'AbortError') {
                return;
            }

            if (tbody) {
                tbody.style.opacity = '1';
            }

            showToast('⚠️ Lỗi kết nối khi tải dữ liệu báo cáo');
            activeRequest = null;
        });
    }

    function renderCenterPaginationHtml(p) {
        if (!p || p.last_page <= 1) {
            return '';
        }

        const currentPage = p.current_page;
        const lastPage = p.last_page;
        const total = p.total;
        const firstItem = p.from || 0;
        const lastItem = p.to || 0;
        const startPage = p.start_page || 1;
        const endPage = p.end_page || lastPage;

        let html = '<div class="center-pagination-wrapper">';
        html += `<div class="center-pagination-info">Hiển thị ${firstItem}-${lastItem} / ${total} đơn hàng</div>`;
        html += '<nav class="center-pagination" aria-label="Phân trang">';

        if (currentPage > 1) {
            html += `<a class="center-pagination-arrow" data-page="1" title="Trang đầu">&laquo;</a>`;
            html += `<a class="center-pagination-arrow" data-page="${currentPage - 1}" title="Trang trước">&lsaquo;</a>`;
        } else {
            html += `<span class="center-pagination-arrow disabled">&laquo;</span>`;
            html += `<span class="center-pagination-arrow disabled">&lsaquo;</span>`;
        }

        for (let page = startPage; page <= endPage; page++) {
            if (page === currentPage) {
                html += `<span class="center-pagination-num active">${page}</span>`;
            } else {
                html += `<a class="center-pagination-num" data-page="${page}">${page}</a>`;
            }
        }

        if (currentPage < lastPage) {
            html += `<a class="center-pagination-arrow" data-page="${currentPage + 1}" title="Trang sau">&rsaquo;</a>`;
            html += `<a class="center-pagination-arrow" data-page="${lastPage}" title="Trang cuối">&raquo;</a>`;
        } else {
            html += `<span class="center-pagination-arrow disabled">&rsaquo;</span>`;
            html += `<span class="center-pagination-arrow disabled">&raquo;</span>`;
        }

        html += '</nav></div>';

        return html;
    }

    function renderReportView(data) {
        if (!data) return;

        if (data.stat_cards && Array.isArray(data.stat_cards)) {
            const statCardsWrap = document.querySelector('#reportStatCardsContainer');
            
            if (statCardsWrap) {
                const numbers = statCardsWrap.querySelectorAll('.center-stat-number');
                
                if (numbers.length >= 4) {
                    data.stat_cards.forEach(function (sc, idx) {
                        if (numbers[idx]) {
                            numbers[idx].textContent = sc.count;
                        }
                    });
                }
            }
        }

        if (data.stats && data.stats.by_method) {
            const methodTbody = document.querySelector('#statsMethodPanel .center-data-table tbody');

            if (methodTbody) {
                let html = '';
                data.stats.by_method.forEach(function (bm) {
                    html += `
                        <tr>
                            <td><strong>${bm.label}</strong></td>
                            <td style="text-align:center">${bm.total}</td>
                            <td style="text-align:center">
                                <span class="edura-badge edura-badge--success">${bm.confirmed}</span>
                            </td>
                            <td style="text-align:center">
                                <span class="edura-badge" style="background:#fef3c7;color:#b45309;border:1px solid #fde68a">${bm.pending}</span>
                            </td>
                            <td style="font-weight:750;color:#0f172a;text-align:right">${bm.revenue_formatted}</td>
                        </tr>
                    `;
                });
                methodTbody.innerHTML = html;
            }
        }

        const tbody = document.querySelector('#ordersTablePanel .center-data-table tbody');

        if (tbody) {
            if (!data.orders || data.orders.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" style="padding:0">
                            <div style="padding:40px 20px;text-align:center;color:#94a3b8">
                                <div style="font-size:36px;margin-bottom:8px">
                                    <i class="fa fa-inbox" aria-hidden="true"></i>
                                </div>
                                <h4 style="font-size:14px;font-weight:700;color:#334155;margin:0 0 4px">Không tìm thấy đơn hàng nào</h4>
                                <p style="font-size:12px;color:#64748b;margin:0">Thử thay đổi từ khóa hoặc khoảng ngày tìm kiếm.</p>
                            </div>
                        </td>
                    </tr>
                `;
            } else {
                let html = '';
                data.orders.forEach(function (ord) {
                    const discountHtml = ord.discount_formatted ? `<div style="font-size:11px;color:#059669">-${ord.discount_formatted} ${ord.coupon_code ? '(' + ord.coupon_code + ')' : ''}</div>` : '';
                    const customerEmailHtml = (ord.customer_email && ord.customer_email !== ord.customer_name) ? `<div style="font-size:11px;color:#64748b">${ord.customer_email}</div>` : '';

                    html += `
                        <tr>
                            <td>${ord.id}</td>
                            <td>
                                <a href="${ord.detail_url}" style="font-weight:750;color:var(--primary-color, #1E3A8A);text-decoration:none">
                                    ${ord.order_code}
                                </a>
                            </td>
                            <td>
                                <div style="font-weight:600">${ord.customer_name}</div>
                                ${customerEmailHtml}
                            </td>
                            <td>${ord.method_label}</td>
                            <td>
                                <div style="font-weight:750">${ord.amount_formatted}</div>
                                ${discountHtml}
                            </td>
                            <td>
                                <span class="edura-badge" style="background:${ord.status_bg};color:${ord.status_color};border:1px solid ${ord.status_border}">
                                    ${ord.status_label}
                                </span>
                            </td>
                            <td style="color:#64748b;font-size:12px">${ord.created_at_formatted}</td>
                            <td>
                                <a href="${ord.detail_url}" class="pay-cfg-action-btn" title="Xem chi tiết đơn hàng">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            }
        }

        if (data.pagination) {
            const pagContainer = document.getElementById('paginationWrapperContainer');

            if (pagContainer) {
                pagContainer.innerHTML = renderCenterPaginationHtml(data.pagination);
            }
        }
    }
</script>
@endsection

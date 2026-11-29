@extends("trungtam.center_admin_master")
@section("title", "Quản lý đơn hàng")

@section("content")
<style>
.order-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    color: #0f172a;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    width: 100%;
    max-width: 1680px;
    margin: 0 auto;
    padding: 0 4px 24px;
    box-sizing: border-box;
}

.order-page .center-page-header,
.order-page .center-stat-cards,
.order-page .center-filter-bar {
    margin-bottom: 0 !important;
}



.order-muted {
    color: #64748b;
    font-size: 12px;
}

.order-code-title {
    font-weight: 800;
    color: #0f172a;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 2px;
}

.order-customer {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.text-truncate-custom {
    max-width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: inline-block;
}

.order-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    margin-top: 4px;
}
.order-chip-info {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #dbeafe;
}
.order-chip-guest {
    background: #f8fafc;
    color: #475569;
    border: 1px solid #e2e8f0;
}
.order-chip-internal {
    background: #f5f3ff;
    color: #7c3aed;
    border: 1px solid #ede9fe;
}
.order-chip-coupon {
    background: #fff7ed;
    color: #ea580c;
    border: 1px solid #ffedd5;
}

.order-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}
.order-badge-pending {
    background: #fff7ed;
    color: #c2410c;
    border: 1px solid #ffedd5;
}
.order-badge-paid {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #dbeafe;
}
.order-badge-confirmed {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.order-badge-cancelled {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fee2e2;
}
.order-badge-refunded {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
}

.order-actions-cell {
    text-align: right !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
    padding-right: 18px !important;
}

.order-action-group {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 6px !important;
    vertical-align: middle !important;
    line-height: 1 !important;
    width: 100% !important;
}

.order-card-actions {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 6px !important;
    vertical-align: middle !important;
    line-height: 1 !important;
}

.order-action-btn,
.order-card-action-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    min-height: 34px !important;
    max-width: 34px !important;
    max-height: 34px !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 8px !important;
    border: 1px solid transparent !important;
    text-decoration: none !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
    font-size: 13px !important;
    line-height: 1 !important;
    box-sizing: border-box !important;
    outline: none !important;
    box-shadow: none !important;
    flex: 0 0 34px !important;
    vertical-align: middle !important;
}

.order-action-btn i,
.order-card-action-btn i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 100% !important;
    line-height: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: 13px !important;
}

.order-action-view,
.order-card-action-btn.view,
.order-card-action-view {
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    border-color: #bfdbfe !important;
    box-shadow: none !important;
}
.order-action-view:hover,
.order-card-action-btn.view:hover,
.order-card-action-view:hover {
    background: #1d4ed8 !important;
    color: #ffffff !important;
    border-color: #1d4ed8 !important;
}

.order-action-lead,
.order-card-action-btn.lead,
.order-card-action-lead {
    background: #fff7ed !important;
    color: #c2410c !important;
    border-color: #fed7aa !important;
    box-shadow: none !important;
}
.order-action-lead:hover,
.order-card-action-btn.lead:hover,
.order-card-action-lead:hover {
    background: #ea580c !important;
    color: #ffffff !important;
    border-color: #ea580c !important;
}

.order-action-confirm,
.order-card-action-btn.confirm,
.order-card-action-confirm {
    background: #ecfdf5 !important;
    color: #047857 !important;
    border-color: #a7f3d0 !important;
    box-shadow: none !important;
}
.order-action-confirm:hover,
.order-card-action-btn.confirm:hover,
.order-card-action-confirm:hover {
    background: #059669 !important;
    color: #ffffff !important;
    border-color: #059669 !important;
}

.order-action-cancel,
.order-card-action-btn.cancel,
.order-card-action-cancel {
    background: #fef2f2 !important;
    color: #b91c1c !important;
    border-color: #fecaca !important;
    box-shadow: none !important;
}
.order-action-cancel:hover,
.order-card-action-btn.cancel:hover,
.order-card-action-cancel:hover {
    background: #dc2626 !important;
    color: #ffffff !important;
    border-color: #dc2626 !important;
}

.center-data-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 6px;
    margin: 0 0 10px;
    color: #64748b;
    font-size: 12px;
}

@media (max-width: 1024px) {
    .center-data-table-scroll-hint {
        display: flex;
    }
}

.order-view-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    padding: 3px;
    height: 38px;
    box-sizing: border-box;
    border-radius: 999px;
    border: 1.5px solid var(--primary-color, #1E3A8A);
    box-shadow: 0 2px 8px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
}
.order-switch-pill {
    position: absolute;
    top: 3px;
    left: 3px;
    height: calc(100% - 6px);
    width: 0;
    background: var(--primary-color, #1E3A8A);
    border-radius: 999px;
    transition: transform 0.25s ease, width 0.2s ease;
    z-index: 1;
    pointer-events: none;
}
.order-switch-btn {
    border: none;
    background: transparent !important;
    height: 30px;
    padding: 0 16px;
    border-radius: 999px;
    font-size: 12.5px;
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
    transition: color 0.2s ease;
    margin: 0;
}
.order-switch-btn:hover {
    color: var(--primary-color, #1E3A8A);
}
.order-switch-btn.active {
    color: #ffffff !important;
}

.order-mobile-cards {
    display: none;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-top: 14px;
}
@media (max-width: 1200px) {
    .order-mobile-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 640px) {
    .order-mobile-cards {
        grid-template-columns: 1fr;
    }
}

.order-card-item {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    box-sizing: border-box;
}
.order-card-code {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.order-card-tags {
    display: flex;
    flex-wrap: wrap;
    align-content: flex-start;
    gap: 6px;
    min-height: 52px;
    margin-bottom: 12px;
}
.bt-type-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 6px;
    font-size: 10.5px;
    font-weight: 700;
}
.order-metric-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 4px;
    margin-bottom: 14px;
}
.order-metric-card {
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 10px;
    padding: 8px 10px;
    text-align: center;
    min-height: 68px;
    height: 68px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-sizing: border-box;
}
.order-metric-card.highlight {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04);
    border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.15);
}
.order-metric-label {
    font-size: 9.5px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 3px;
    letter-spacing: 0.3px;
}
.order-metric-value {
    font-size: 13px;
    font-weight: 800;
    color: #0f172a;
}
.order-metric-sub {
    font-size: 10px;
    color: #64748b;
    margin-top: 2px;
    font-weight: 600;
}
.order-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}
.order-card-meta {
    font-size: 11px;
    color: #94a3b8;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.order-card-actions {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.order-list-relative {
    position: relative;
    min-height: 250px;
}
.order-loading-overlay {
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.78);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
    z-index: 50;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    border-radius: 16px;
    font-weight: 700;
    color: var(--primary-color, #1E3A8A);
    font-size: 14px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
}
.order-loading-overlay.active {
    opacity: 1;
    pointer-events: auto;
}
.order-spinner {
    width: 36px;
    height: 36px;
    border: 3px solid rgba(var(--primary-rgb, 30, 58, 138), 0.15);
    border-top-color: var(--primary-color, #1E3A8A);
    border-radius: 50%;
    animation: orderSpin 0.7s linear infinite;
}
@keyframes orderSpin {
    to { transform: rotate(360deg); }
}

.edura-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.edura-modal-overlay.active {
    display: flex;
}
.edura-modal-card {
    background: #ffffff;
    border-radius: 18px;
    width: 100%;
    max-width: 460px;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
    overflow: hidden;
    animation: eduraModalIn 0.2s ease;
}
@keyframes eduraModalIn {
    from { opacity: 0; transform: scale(0.95) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.edura-modal-head {
    padding: 20px 24px 16px;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    border-bottom: 1px solid #f1f5f9;
}
.edura-modal-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.edura-modal-icon.confirm-type {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #d1fae5;
}
.edura-modal-icon.cancel-type {
    background: #fff1f2;
    color: #1E3A8A;
    border: 1px solid #ffe4e6;
}
.edura-modal-title {
    margin: 0 0 4px;
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
}
.edura-modal-body {
    padding: 20px 24px;
    font-size: 14px;
    color: #334155;
    line-height: 1.55;
}
.edura-modal-foot {
    padding: 16px 24px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    border-top: 1px solid #f8fafc;
}

.order-btn-primary-action,
.order-btn-success,
.order-btn-danger {
    background: var(--primary-color, #741515) !important;
    color: #ffffff !important;
    padding: 0 20px !important;
    height: 40px !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    border: none !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    box-shadow: 0 2px 6px rgba(116, 21, 21, 0.25) !important;
    transition: all 0.15s ease !important;
}
.order-btn-primary-action:hover,
.order-btn-success:hover,
.order-btn-danger:hover {
    background: var(--primary-dark, #172554) !important;
    color: #ffffff !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(116, 21, 21, 0.35) !important;
}
.order-btn-muted {
    background: #f8fafc !important;
    color: #334155 !important;
    padding: 0 20px !important;
    height: 40px !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    border: 1px solid #cbd5e1 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.15s ease !important;
}
.order-btn-muted:hover {
    background: #f1f5f9 !important;
    color: #0f172a !important;
    border-color: #94a3b8 !important;
}

@media (min-width: 992px) {
    .order-page .center-filter-bar .center-filter-content {
        display: grid !important;
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 14px 16px !important;
        align-items: end !important;
    }
    .order-page .center-filter-fields {
        display: contents !important;
    }
    .order-page .center-filter-fields > * {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        flex: none !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }
    .order-page .center-filter-search-box {
        grid-column: span 2 !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        flex: none !important;
        margin: 0 !important;
    }
    .order-page .center-filter-actions {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        width: 100% !important;
        margin: 0 !important;
    }
    .order-page .center-filter-btn-submit,
    .order-page .center-filter-btn-reset {
        flex: 1 !important;
        height: 38px !important;
        min-height: 38px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
}

@media (min-width: 640px) and (max-width: 991px) {
    .order-page .center-filter-bar .center-filter-content {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px 14px !important;
        align-items: end !important;
    }
    .order-page .center-filter-fields {
        display: contents !important;
    }
    .order-page .center-filter-fields > * {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        flex: none !important;
    }
    .order-page .center-filter-search-box {
        grid-column: span 2 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .order-page .center-filter-actions {
        grid-column: span 2 !important;
        display: flex !important;
        gap: 8px !important;
    }
    .order-page .center-filter-btn-submit,
    .order-page .center-filter-btn-reset {
        flex: 1 !important;
    }
}
</style>

<div class="order-page">
    <x-center.page-header
        title="Quản lý đơn hàng"
        description="Theo dõi danh sách đơn hàng toàn trung tâm, xử lý xác nhận thanh toán, cấp quyền tự động cho học viên và xuất dữ liệu CSV chính xác."
        icon="fa-shopping-bag"
    >
        <x-slot name="actions">
            <a href="{{ route('center.orders.index', array_merge(request()->all(), ['export' => 'csv'])) }}" class="center-page-header-btn" id="btnExportCsv">
                <i class="fa fa-download" aria-hidden="true"></i>
                <span>Xuất CSV</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <div id="orderStatsContainer">
        @include('trungtam.orders.partials.order_stats')
    </div>

    <x-center.filter-bar
        action="{{ route('center.orders.index') }}"
        id="orderFilterForm"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        :default-collapsed="empty($hasFilters)"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Mã đơn, tên, email, SĐT, khóa học..."
        reset-url="{{ route('center.orders.index') }}"
    >
        <x-slot:fields>
            <x-center.form-select id="filterStatus" name="status" :options="$statusSelectOptions" :selected="$filters['status'] ?? ''" placeholder="Trạng thái" label="Trạng thái" :show-placeholder="false" />
            <x-center.form-select id="filterPaymentMethod" name="payment_method" :options="$paymentMethodSelectOptions" :selected="$filters['payment_method'] ?? ''" placeholder="Phương thức" label="Phương thức" :show-placeholder="false" />
            <x-center.form-select id="filterCheckoutType" name="checkout_type" :options="$checkoutTypeSelectOptions" :selected="$filters['checkout_type'] ?? ''" placeholder="Loại đối tượng" label="Loại đối tượng" :show-placeholder="false" />
            <x-center.form-select id="filterInvoice" name="invoice_requested" :options="$invoiceSelectOptions" :selected="$filters['invoice_requested'] ?? ''" placeholder="Hóa đơn VAT" label="Hóa đơn VAT" :show-placeholder="false" />

            <div>
                <label class="center-filter-label" for="orderDateFrom_visible">
                    <i class="fa fa-calendar" style="color:var(--primary-color, #1E3A8A);margin-right:4px"></i> Từ ngày
                </label>
                <x-center.form-date id="orderDateFrom" name="date_from" :value="$filters['date_from'] ?? ''" label="Từ ngày" />
            </div>
            <div>
                <label class="center-filter-label" for="orderDateTo_visible">
                    <i class="fa fa-calendar" style="color:var(--primary-color, #1E3A8A);margin-right:4px"></i> Đến ngày
                </label>
                <x-center.form-date id="orderDateTo" name="date_to" :value="$filters['date_to'] ?? ''" label="Đến ngày" />
            </div>
            <div>
                <label class="center-filter-label" for="amountMinInput">Số tiền từ (VNĐ)</label>
                <input type="number" min="0" step="1000" name="amount_min" id="amountMinInput" value="{{ $filters['amount_min'] ?? '' }}" placeholder="0" class="center-filter-search-input" style="padding-left:14px !important">
            </div>
            <div>
                <label class="center-filter-label" for="amountMaxInput">Số tiền đến (VNĐ)</label>
                <input type="number" min="0" step="1000" name="amount_max" id="amountMaxInput" value="{{ $filters['amount_max'] ?? '' }}" placeholder="10000000" class="center-filter-search-input" style="padding-left:14px !important">
            </div>

            <x-center.form-select id="filterProof" name="has_proof" :options="$proofSelectOptions" :selected="$filters['has_proof'] ?? ''" placeholder="Chứng từ" label="Chứng từ" :show-placeholder="false" />
        </x-slot:fields>
        <x-slot:actions>
            <button type="submit" class="center-filter-btn-submit">
                <i class="fa fa-filter" aria-hidden="true"></i> Lọc
            </button>
            <button type="button" id="btnResetFilters" class="center-filter-btn-reset">
                <i class="fa fa-refresh" aria-hidden="true"></i> Đặt lại
            </button>
        </x-slot:actions>
    </x-center.filter-bar>

    <div class="order-list-relative">
        <div class="order-loading-overlay" id="orderLoadingOverlay">
            <div class="order-spinner"></div>
            <span>Đang tải dữ liệu đơn hàng...</span>
        </div>

        <div id="orderListContainer">
            @include('trungtam.orders.partials.order_list')
        </div>
    </div>
</div>

<form id="orderConfirmFormAction" method="POST" action="" style="display:none">
    @csrf
</form>

<div class="edura-modal-overlay" id="orderConfirmModalOverlay">
    <div class="edura-modal-card">
        <div class="edura-modal-head">
            <div class="edura-modal-icon" id="orderModalIcon">
                <i class="fa fa-question" id="orderModalIconInner"></i>
            </div>
            <div>
                <h3 class="edura-modal-title" id="orderModalTitle">Xác nhận thao tác</h3>
                <div class="order-muted">Vui lòng kiểm tra kỹ thông tin trước khi thực hiện.</div>
            </div>
        </div>
        <div class="edura-modal-body" id="orderModalMessage">
            Nội dung thông báo xác nhận thao tác.
        </div>
        <div class="edura-modal-foot">
            <button type="button" class="order-btn-muted" onclick="closeOrderModal()">Hủy bỏ</button>
            <button type="button" class="order-btn-success" id="orderModalSubmitBtn" onclick="submitOrderModalAction()">
                Đồng ý thực hiện
            </button>
        </div>
    </div>
</div>

<script>
    let activeModalOrderId = null;
    let activeModalActionType = null;
    let currentViewMode = 'table';
    let debounceTimer = null;
    let currentAbortController = null;

    function openOrderModal(actionType, orderId, orderCode) {
        activeModalOrderId = orderId;
        activeModalActionType = actionType;

        const overlay = document.getElementById('orderConfirmModalOverlay');
        const iconContainer = document.getElementById('orderModalIcon');
        const iconInner = document.getElementById('orderModalIconInner');
        const titleEl = document.getElementById('orderModalTitle');
        const messageEl = document.getElementById('orderModalMessage');
        const submitBtn = document.getElementById('orderModalSubmitBtn');

        if (actionType === 'confirm') {
            iconContainer.className = 'edura-modal-icon confirm-type';
            iconInner.className = 'fa fa-check';
            titleEl.textContent = 'Xác nhận thanh toán đơn hàng';
            messageEl.innerHTML = 'Bạn có chắc chắn muốn xác nhận đã nhận thanh toán cho đơn hàng <strong>#' + orderCode + '</strong> và tự động cấp quyền truy cập khóa học cho học viên?';
            submitBtn.className = 'order-btn-success';
            submitBtn.innerHTML = '<i class="fa fa-check"></i> Xác nhận thanh toán';
        } else if (actionType === 'cancel') {
            iconContainer.className = 'edura-modal-icon cancel-type';
            iconInner.className = 'fa fa-times';
            titleEl.textContent = 'Hủy đơn hàng';
            messageEl.innerHTML = 'Bạn có chắc chắn muốn hủy đơn hàng <strong>#' + orderCode + '</strong>? Hệ thống sẽ thu hồi các quyền truy cập chưa hoàn tất liên quan.';
            submitBtn.className = 'order-btn-danger';
            submitBtn.innerHTML = '<i class="fa fa-trash"></i> Đồng ý hủy đơn';
        }

        submitBtn.disabled = false;
        overlay.classList.add('active');
    }

    function closeOrderModal() {
        const overlay = document.getElementById('orderConfirmModalOverlay');
        overlay.classList.remove('active');
        activeModalOrderId = null;
        activeModalActionType = null;
    }

    function submitOrderModalAction() {
        if (!activeModalOrderId || !activeModalActionType) return;

        const submitBtn = document.getElementById('orderModalSubmitBtn');
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xử lý...';

        const actionUrl = activeModalActionType === 'confirm'
            ? '/admincp/center/orders/' + activeModalOrderId + '/confirm'
            : '/admincp/center/orders/' + activeModalOrderId + '/cancel';

        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(async response => {
            const data = await response.json();
            
            if (!response.ok || (!data.success && !data.ok)) {
                throw new Error(data.message || 'Có lỗi xảy ra trong quá trình xử lý.');
            }

            return data;
        })
        .then(data => {
            closeOrderModal();
            
            if (typeof window.showCenterAlertModal === 'function') {
                window.showCenterAlertModal({
                    type: 'success',
                    title: 'Thành công',
                    message: data.message || (activeModalActionType === 'confirm' ? 'Xác nhận đơn hàng thành công.' : 'Hủy đơn hàng thành công.')
                });
            }

            fetchOrdersAjax();
        })
        .catch(err => {
            closeOrderModal();
            
            if (typeof window.showCenterAlertModal === 'function') {
                window.showCenterAlertModal({
                    type: 'error',
                    title: 'Thất bại',
                    message: err.message || 'Có lỗi xảy ra, vui lòng thử lại.'
                });
            }
        });
    }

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

    function switchOrderView(mode) {
        currentViewMode = mode;
        const cardEl = document.querySelector('.order-mobile-cards');
        const tableWrap = document.querySelector('.order-table-view-wrap');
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

        checkOrderTableScrollHint();
    }

    function checkOrderTableScrollHint() {
        const hintEl = document.querySelector('.order-table-view-wrap .center-data-table-scroll-hint');
        const tableWrap = document.querySelector('.center-data-table-wrap');
        const btnTable = document.getElementById('btnSwitchTable');

        if (!hintEl) return;

        if (btnTable && btnTable.classList.contains('active')) {
            const hasOverflow = window.innerWidth <= 1024 || (tableWrap ? (tableWrap.scrollWidth > tableWrap.clientWidth + 5) : false);
            hintEl.style.display = hasOverflow ? 'flex' : 'none';
        } else {
            hintEl.style.display = 'none';
        }
    }

    function getFilterFormData(extraParams = {}) {
        const form = document.getElementById('orderFilterForm');
        
        if (!form) return new URLSearchParams();

        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            if (value !== '' && key !== '_token') {
                params.append(key, value);
            }
        }

        for (const [key, value] of Object.entries(extraParams)) {
            if (value !== null && value !== undefined && value !== '') {
                params.set(key, value);
            }
        }

        return params;
    }

    function showLoadingState() {
        const overlay = document.getElementById('orderLoadingOverlay');
        
        if (overlay) overlay.classList.add('active');
    }

    function hideLoadingState() {
        const overlay = document.getElementById('orderLoadingOverlay');
        
        if (overlay) overlay.classList.remove('active');
    }

    function fetchOrdersAjax(extraParams = {}, pushHistory = true) {
        if (currentAbortController) {
            currentAbortController.abort();
        }

        currentAbortController = new AbortController();

        const params = getFilterFormData(extraParams);
        const queryString = params.toString();
        const requestUrl = '/admincp/center/orders' + (queryString ? '?' + queryString : '');

        showLoadingState();

        fetch(requestUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            signal: currentAbortController.signal
        })
        .then(async res => {
            if (!res.ok) throw new Error('Lỗi máy chủ (' + res.status + ')');
            
            return res.json();
        })
        .then(data => {
            hideLoadingState();
            
            if (!data.success) return;

            const statsContainer = document.getElementById('orderStatsContainer');
            const listContainer = document.getElementById('orderListContainer');
            const exportBtn = document.getElementById('btnExportCsv');

            if (statsContainer && data.statsHtml) {
                statsContainer.innerHTML = data.statsHtml;
            }

            if (listContainer && data.html) {
                listContainer.innerHTML = data.html;
            }

            if (exportBtn && data.exportUrl) {
                exportBtn.href = data.exportUrl;
            }

            if (pushHistory) {
                window.history.pushState({ path: requestUrl }, '', requestUrl);
            }

            switchOrderView(currentViewMode);
        })
        .catch(err => {
            if (err.name === 'AbortError') return;
            
            hideLoadingState();
        });
    }

    function debounceFetch() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetchOrdersAjax();
        }, 400);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('orderFilterForm');

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchOrdersAjax();
            });

            form.addEventListener('change', function (e) {
                if (e.target && (e.target.tagName === 'SELECT' || e.target.type === 'date')) {
                    fetchOrdersAjax();
                }
            });

            form.querySelectorAll('input[type="text"], input[type="number"]').forEach(input => {
                input.addEventListener('input', debounceFetch);
            });
        }

        document.addEventListener('click', function (e) {
            const resetBtn = e.target.closest('#btnResetFilters');
            
            if (resetBtn && form) {
                e.preventDefault();
                form.reset();

                const customSelects = form.querySelectorAll('[data-center-form-select]');
                customSelects.forEach(function (cs) {
                    const sel = cs.querySelector('select');
                    const span = cs.querySelector('.center-form-select__button span');
                    const firstOption = cs.querySelector('.center-form-select__option');
                    
                    if (sel) sel.value = '';
                    
                    if (span && firstOption) span.textContent = firstOption.textContent;
                });

                form.querySelectorAll('[data-center-form-date-input]').forEach(input => {
                    input.value = '';
                    window.CenterFormDate?.sync(input);
                });

                clearTimeout(debounceTimer);
                fetchOrdersAjax({}, true);
                
                return;
            }

            const paginationLink = e.target.closest('#orderPaginationContainer a, #orderListContainer [data-page]');
            
            if (paginationLink) {
                e.preventDefault();
                const href = paginationLink.getAttribute('href');
                let page = paginationLink.getAttribute('data-page');

                if (!page && href && href !== '#') {
                    try {
                        const urlObj = new URL(href, window.location.origin);
                        page = urlObj.searchParams.get('page');
                    } catch (_) {
                        const match = href.match(/[?&]page=(\d+)/);
                        
                        if (match) page = match[1];
                    }
                }

                if (page) {
                    fetchOrdersAjax({ page: page });
                }
            }
        });

        window.addEventListener('popstate', function () {
            const params = new URLSearchParams(window.location.search);
            
            if (form) {
                form.querySelectorAll('input, select').forEach(el => {
                    
                    if (!el.name || el.classList.contains('center-form-date-visible')) {
                        return;
                    }

                    const val = params.get(el.name);
                    el.value = val !== null ? val : '';
                    
                    if (el.hasAttribute('data-center-form-date-input')) {
                        window.CenterFormDate?.sync(el);
                    }
                });
            }

            fetchOrdersAjax({}, false);
        });

        switchOrderView('table');

        window.addEventListener('resize', function () {
            const activeBtn = document.querySelector('.order-switch-btn.active');
            
            if (activeBtn) {
                updateSwitchPill(activeBtn);
            }
            
            checkOrderTableScrollHint();
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeOrderModal();
        }
    });
</script>
@endsection

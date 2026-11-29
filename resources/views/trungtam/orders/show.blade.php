@extends("trungtam.center_admin_master")
@section("title", "Đơn hàng - " . $order->order_code)
@php
    $statusMap = [
        'pending' => ['label' => 'Chờ thanh toán', 'bg' => '#fff7ed', 'color' => '#c2410c', 'border' => '#fed7aa'],
        'paid' => ['label' => 'Chờ xác nhận', 'bg' => '#eff6ff', 'color' => '#1d4ed8', 'border' => '#bfdbfe'],
        'confirmed' => ['label' => 'Đã xác nhận', 'bg' => '#ecfdf5', 'color' => '#047857', 'border' => '#a7f3d0'],
        'cancelled' => ['label' => 'Đã hủy', 'bg' => '#fef2f2', 'color' => '#b91c1c', 'border' => '#fecaca'],
        'refunded' => ['label' => 'Đã hoàn tiền', 'bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#cbd5e1'],
    ];
    $status = $status ?? ($statusMap[$order->trang_thai] ?? ['label' => $order->trang_thai, 'bg' => '#f8fafc', 'color' => '#475569', 'border' => '#e2e8f0']);
    $discountAmount = $discountAmount ?? (float)($order->discount_amount ?? $order->giam_gia ?? 0);
    $customerName = $customerName ?? ($order->customer_name ?? $order->ho_ten ?? 'Chưa có thông tin');
    $customerEmail = $customerEmail ?? ($order->customer_email ?? $order->email ?? 'Chưa có email');
    $customerPhone = $customerPhone ?? ($order->customer_phone ?? $order->phone ?? 'Chưa có SĐT');
@endphp

@section("content")
<style>
.order-detail-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    color: #0f172a;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.order-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155 !important;
    font-weight: 700;
    font-size: 13px;
    text-decoration: none !important;
    transition: all 0.15s ease;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
}
.order-btn-back:hover {
    background: #f8fafc;
    color: #0f172a !important;
}

.status-pill-detail {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 999px;
    border: 1px solid {{ $status['border'] }};
    background: {{ $status['bg'] }};
    color: {{ $status['color'] }};
    font-size: 13px;
    font-weight: 800;
}

.detail-summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-top: 0;
}
.detail-summary-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 16px;
}
.detail-summary-label {
    font-size: 11px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
}
.detail-summary-value {
    margin-top: 6px;
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.order-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
}
.order-card-head {
    padding: 16px 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.order-card-title {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.order-card-body {
    padding: 20px;
}

.info-table {
    width: 100%;
    font-size: 13px;
}
.info-table td {
    padding: 10px 0;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: top;
}
.info-table tr:last-child td {
    border-bottom: 0;
}
.info-label {
    color: #64748b;
    width: 140px;
    font-weight: 600;
}
.info-value {
    color: #0f172a;
    font-weight: 700;
    word-break: break-word;
}

.items-table-wrap {
    overflow-x: auto;
}
.items-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}
.items-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 800;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 13px 18px !important;
}
.items-table td {
    padding: 16px 18px !important;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle !important;
    color: #334155;
    font-size: 13px;
    transition: background-color 0.15s ease;
}
.items-table tbody tr:hover,
.items-table tbody tr:hover td,
.table.items-table tbody tr:hover,
.table.items-table tbody tr:hover td {
    background-color: rgba(var(--primary-rgb, 30, 58, 138), 0.035) !important;
    color: #334155 !important;
}
.items-table tbody tr:hover td strong {
    color: #0f172a !important;
}
.items-table tbody tr:hover td .order-muted {
    color: #64748b !important;
}
.items-table tbody tr:hover td.money {
    color: var(--primary-color, #1E3A8A) !important;
}
.items-table tfoot td {
    background: #fffbfb;
    border-bottom: 0;
    font-size: 15px;
    font-weight: 800;
}
.money {
    text-align: right;
    white-space: nowrap;
    font-weight: 800;
}

.proof-img-thumb {
    max-width: 100%;
    max-height: 380px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    object-fit: contain;
    background: #f8fafc;
}
.proof-img-thumb:hover {
    transform: scale(1.01);
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
}

.action-box {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.btn-action-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px 18px;
    border-radius: 10px;
    border: none;
    font-weight: 800;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-confirm-pay {
    background: linear-gradient(135deg, #059669, #047857);
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
}
.btn-confirm-pay:hover {
    background: linear-gradient(135deg, #047857, #065f46);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(5, 150, 105, 0.28);
}
.btn-cancel-ord {
    background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.22);
}
.btn-cancel-ord:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554));
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
}

.image-zoom-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(6px);
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
}
.image-zoom-overlay.active {
    display: flex;
}
.image-zoom-card {
    max-width: 90vw;
    max-height: 90vh;
    position: relative;
}
.image-zoom-card img {
    max-width: 100%;
    max-height: 85vh;
    border-radius: 14px;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
    object-fit: contain;
}
.image-zoom-close {
    position: absolute;
    top: -16px;
    right: -16px;
    width: 36px;
    height: 36px;
    border-radius: 999px;
    background: #ffffff;
    color: #0f172a;
    border: none;
    font-size: 18px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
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
    animation: eduraModalIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.edura-modal-head {
    padding: 22px 24px 16px;
    display: flex;
    align-items: flex-start;
    gap: 16px;
}
.edura-modal-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.edura-modal-icon.confirm-type {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.edura-modal-icon.cancel-type {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}
.edura-modal-title {
    margin: 0 0 6px;
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
}
.edura-modal-body {
    padding: 0 24px 22px;
    font-size: 13px;
    color: #475569;
    line-height: 1.6;
}
.edura-modal-foot {
    padding: 16px 24px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.order-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    height: 40px !important;
    padding: 0 20px !important;
    border-radius: 10px !important;
    border: none !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    text-decoration: none !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
    box-sizing: border-box !important;
    outline: none !important;
    line-height: 1 !important;
}
.order-btn-primary {
    background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.22) !important;
}
.order-btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554)) !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.3) !important;
}
.order-btn-danger {
    background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.25) !important;
}
.order-btn-danger:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554)) !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(var(--primary-rgb, 30, 58, 138), 0.35) !important;
}
.order-btn-success {
    background: linear-gradient(135deg, #10b981, #059669) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25) !important;
}
.order-btn-success:hover {
    background: linear-gradient(135deg, #059669, #047857) !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35) !important;
}
.order-btn-muted {
    background: #f1f5f9 !important;
    color: #475569 !important;
    border: 1px solid #cbd5e1 !important;
}
.order-btn-muted:hover {
    background: #e2e8f0 !important;
    color: #1e293b !important;
}

@media (max-width: 900px) {
    .detail-summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 640px) {
    .detail-summary-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>

<div class="order-detail-page">
    <x-center.page-header
        :title="'Đơn hàng #' . $order->order_code"
        :description="'Mã hệ thống: ID #' . $order->id . ' · Khởi tạo lúc ' . \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i')"
        icon="fa-shopping-cart"
        :badge="$status['label']"
        :action-url="route('center.orders.index')"
        action-label="Quay lại danh sách"
        action-icon="fa-arrow-left"
    />

    <div class="detail-summary-grid">
            <div class="detail-summary-box">
                <div class="detail-summary-label">Tổng thanh toán</div>
                <div class="detail-summary-value">{{ number_format($order->thanh_toan) }}đ</div>
            </div>
            <div class="detail-summary-box">
                <div class="detail-summary-label">Phương thức</div>
                <div class="detail-summary-value">{{ strtoupper($order->phuong_thuc ?: 'N/A') }}</div>
            </div>
            <div class="detail-summary-box">
                <div class="detail-summary-label">Khách hàng</div>
                <div class="detail-summary-value" title="{{ $customerName }}">{{ $customerName }}</div>
            </div>
            <div class="detail-summary-box">
                <div class="detail-summary-label">Loại đối tượng</div>
                <div class="detail-summary-value">{{ !empty($order->is_guest_checkout) ? 'Khách vãng lai' : 'Học viên nội bộ' }}</div>
            </div>
        </div>

    <div class="row">
        <div class="col-md-8">
            <div class="order-card">
                <div class="order-card-head">
                    <h4 class="order-card-title"><i class="fa fa-book" style="color:var(--primary-color, #1E3A8A)"></i> Danh sách khóa học đặt mua</h4>
                </div>
                <div class="items-table-wrap">
                    <table class="table items-table">
                        <thead>
                            <tr>
                                <th>Tên khóa học</th>
                                <th class="text-right">Đơn giá</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>
                                    <strong style="color:#0f172a">{{ $item->ten_khoa_hoc }}</strong>
                                    @if(!empty($item->khoa_hoc_id))
                                        <div class="order-muted" style="margin-top:2px">Mã KH: #{{ $item->khoa_hoc_id }}</div>
                                    @endif
                                </td>
                                <td class="money">{{ number_format($item->don_gia) }}đ</td>
                                <td class="text-center"><strong>{{ $item->so_luong }}</strong></td>
                                <td class="money" style="color:var(--primary-color, #1E3A8A)">{{ number_format($item->thanh_tien) }}đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right" style="color:#64748b">Tạm tính:</td>
                                <td class="money">{{ number_format($order->tong_tien ?? 0) }}đ</td>
                            </tr>
                            @if($discountAmount > 0 || !empty($order->coupon_code))
                            <tr>
                                <td colspan="3" class="text-right" style="color:#64748b">
                                    Giảm giá{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}:
                                </td>
                                <td class="money" style="color:#059669">-{{ number_format($discountAmount) }}đ</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-right" style="color:#0f172a;font-size:16px">Tổng thanh toán thực tế:</td>
                                <td class="money" style="color:var(--primary-color, #1E3A8A);font-size:20px">{{ number_format($order->thanh_toan) }}đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if($order->payment_proof)
            <div class="order-card">
                <div class="order-card-head">
                    <h4 class="order-card-title"><i class="fa fa-picture-o" style="color:var(--primary-color, #1E3A8A)"></i> Chứng từ chuyển khoản / thanh toán</h4>
                    <span class="order-muted">Click vào ảnh để phóng to</span>
                </div>
                <div class="order-card-body text-center">
                    <img src="{{ $order->payment_proof }}" class="proof-img-thumb" alt="Chứng từ thanh toán" onclick="openZoomImage('{{ $order->payment_proof }}')">
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="order-card">
                <div class="order-card-head">
                    <h4 class="order-card-title"><i class="fa fa-user" style="color:var(--primary-color, #1E3A8A)"></i> Khách hàng</h4>
                </div>
                <div class="order-card-body">
                    <table class="info-table">
                        <tr>
                            <td class="info-label">Họ và tên</td>
                            <td class="info-value">{{ $customerName }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Email</td>
                            <td class="info-value">{{ $customerEmail }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Số điện thoại</td>
                            <td class="info-value">{{ $customerPhone }}</td>
                        </tr>
                        @if(!empty($order->converted_to_masv))
                        <tr>
                            <td class="info-label">Mã học viên</td>
                            <td class="info-value" style="color:#059669"><strong>{{ $order->converted_to_masv }}</strong></td>
                        </tr>
                        @endif
                    </table>

                    @if($order->lead_id)
                        <div style="margin-top:14px">
                            <a href="/admincp/center/leads/{{ $order->lead_id }}" class="order-btn order-btn-muted" style="width:100%">
                                <i class="fa fa-address-card"></i> Xem chi tiết hồ sơ Lead (#{{ $order->lead_id }})
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="order-card">
                <div class="order-card-head">
                    <h4 class="order-card-title"><i class="fa fa-credit-card" style="color:var(--primary-color, #1E3A8A)"></i> Thông tin thanh toán</h4>
                </div>
                <div class="order-card-body">
                    <table class="info-table">
                        <tr>
                            <td class="info-label">Phương thức</td>
                            <td class="info-value">{{ strtoupper($order->phuong_thuc ?: 'Chưa xác định') }}</td>
                        </tr>
                        @if(!empty($order->coupon_code))
                        <tr>
                            <td class="info-label">Mã Coupon</td>
                            <td class="info-value"><span class="order-chip order-chip-coupon"><i class="fa fa-ticket"></i> {{ $order->coupon_code }}</span></td>
                        </tr>
                        @endif
                        @if($discountAmount > 0)
                        <tr>
                            <td class="info-label">Số tiền giảm</td>
                            <td class="info-value" style="color:#059669">-{{ number_format($discountAmount) }}đ</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="info-label">Ngày khởi tạo</td>
                            <td class="info-value">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                        @if($order->bank_ref)
                        <tr>
                            <td class="info-label">Mã GD Ngân hàng</td>
                            <td class="info-value"><code>{{ $order->bank_ref }}</code></td>
                        </tr>
                        @endif
                        @if($order->payos_transaction_id)
                        <tr>
                            <td class="info-label">Giao dịch PayOS</td>
                            <td class="info-value"><code>{{ $order->payos_transaction_id }}</code></td>
                        </tr>
                        @endif
                        @if($order->confirmed_at)
                        <tr>
                            <td class="info-label">Ngày xác nhận</td>
                            <td class="info-value">{{ \Carbon\Carbon::parse($order->confirmed_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endif
                        @if($order->confirmed_by)
                        <tr>
                            <td class="info-label">Người xác nhận</td>
                            <td class="info-value">{{ $order->confirmed_by }}</td>
                        </tr>
                        @endif
                        @if($order->cancelled_at)
                        <tr>
                            <td class="info-label">Ngày hủy đơn</td>
                            <td class="info-value" style="color:#b91c1c">{{ \Carbon\Carbon::parse($order->cancelled_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            @if(!empty($order->vat_requested))
            <div class="order-card">
                <div class="order-card-head">
                    <h4 class="order-card-title"><i class="fa fa-file-text-o" style="color:var(--primary-color, #1E3A8A)"></i> Yêu cầu hóa đơn VAT</h4>
                </div>
                <div class="order-card-body">
                    <table class="info-table">
                        <tr>
                            <td class="info-label">Tên công ty</td>
                            <td class="info-value">{{ $order->vat_company_name ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Mã số thuế</td>
                            <td class="info-value">{{ $order->vat_tax_code ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Email nhận HĐ</td>
                            <td class="info-value">{{ $order->vat_email ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        @if(!empty($order->vat_address))
                        <tr>
                            <td class="info-label">Địa chỉ công ty</td>
                            <td class="info-value">{{ $order->vat_address }}</td>
                        </tr>
                        @endif
                        @if(!empty($order->vat_phone))
                        <tr>
                            <td class="info-label">SĐT hóa đơn</td>
                            <td class="info-value">{{ $order->vat_phone }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
            @endif

            @if(!empty($order->can_confirm) || !empty($order->can_cancel))
            <div class="order-card">
                <div class="order-card-head">
                    <h4 class="order-card-title"><i class="fa fa-cogs" style="color:var(--primary-color, #1E3A8A)"></i> Thao tác quản lý</h4>
                </div>
                <div class="order-card-body">
                    <div class="action-box">
                        @if(!empty($order->can_confirm))
                            <button type="button" class="btn-action-primary btn-confirm-pay" onclick="openOrderModal('confirm', {{ $order->id }}, '{{ $order->order_code }}')">
                                <i class="fa fa-check"></i> Xác nhận thanh toán
                            </button>
                        @endif
                        @if(!empty($order->can_cancel))
                            <button type="button" class="btn-action-primary btn-cancel-ord" onclick="openOrderModal('cancel', {{ $order->id }}, '{{ $order->order_code }}')">
                                <i class="fa fa-times"></i> Hủy đơn hàng này
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<form id="orderDetailConfirmForm" method="POST" action="" style="display:none">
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
            <button type="button" class="order-btn order-btn-muted" onclick="closeOrderModal()">Hủy bỏ</button>
            <button type="button" class="order-btn" id="orderModalSubmitBtn" onclick="submitOrderModalAction()">
                Đồng ý thực hiện
            </button>
        </div>
    </div>
</div>

<div class="image-zoom-overlay" id="imageZoomOverlay" onclick="closeZoomImage()">
    <div class="image-zoom-card" onclick="event.stopPropagation()">
        <button type="button" class="image-zoom-close" onclick="closeZoomImage()">&times;</button>
        <img src="" id="imageZoomTarget" alt="Chứng từ xem trước">
    </div>
</div>

<script>
    let activeModalOrderId = null;
    let activeModalActionType = null;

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
            submitBtn.className = 'order-btn order-btn-success';
            submitBtn.innerHTML = '<i class="fa fa-check"></i> Xác nhận thanh toán';
        } else if (actionType === 'cancel') {
            iconContainer.className = 'edura-modal-icon cancel-type';
            iconInner.className = 'fa fa-times';
            titleEl.textContent = 'Hủy đơn hàng';
            messageEl.innerHTML = 'Bạn có chắc chắn muốn hủy đơn hàng <strong>#' + orderCode + '</strong>? Hệ thống sẽ thu hồi các quyền truy cập chưa hoàn tất liên quan.';
            submitBtn.className = 'order-btn order-btn-danger';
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

        const form = document.getElementById('orderDetailConfirmForm');
        const submitBtn = document.getElementById('orderModalSubmitBtn');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-circle-o-notch fa-spin"></i> Đang xử lý...';

        if (activeModalActionType === 'confirm') {
            form.action = '/admincp/center/orders/' + activeModalOrderId + '/confirm';
        } else if (activeModalActionType === 'cancel') {
            form.action = '/admincp/center/orders/' + activeModalOrderId + '/cancel';
        }

        form.submit();
    }

    function openZoomImage(imgSrc) {
        const overlay = document.getElementById('imageZoomOverlay');
        const target = document.getElementById('imageZoomTarget');
        target.src = imgSrc;
        overlay.classList.add('active');
    }

    function closeZoomImage() {
        const overlay = document.getElementById('imageZoomOverlay');
        overlay.classList.remove('active');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeOrderModal();
            closeZoomImage();
        }
    });
</script>
@endsection

<div class="center-data-table-panel">
    <div class="center-data-table-panel-head" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <strong class="center-data-table-panel-title">
                <i class="fa fa-list-alt" style="color:var(--primary-color, #1E3A8A);margin-right:6px" aria-hidden="true"></i>
                Danh sách đơn hàng
            </strong>
            <span class="center-data-table-panel-meta">Hiển thị {{ number_format($orders->total()) }} kết quả tìm kiếm theo bộ lọc</span>
        </div>
        <div class="order-view-switcher">
            <div class="order-switch-pill" id="orderSwitchPill"></div>
            <button type="button" class="order-switch-btn" id="btnSwitchCard" onclick="switchOrderView('card')" title="Xem dạng Thẻ">
                <i class="fa fa-th-large"></i> Thẻ
            </button>
            <button type="button" class="order-switch-btn active" id="btnSwitchTable" onclick="switchOrderView('table')" title="Xem dạng Bảng">
                <i class="fa fa-table"></i> Bảng
            </button>
        </div>
    </div>

    <div class="order-table-view-wrap" style="display:block">
        <div class="center-data-table-scroll-hint">
            <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
        </div>

        <x-center.data-table min-width="1100" layout="auto" label="Danh sách đơn hàng" id="ordersDataTable">
            <x-slot:head>
                <tr>
                    <th style="width:210px">Mã đơn & Giao dịch</th>
                    <th style="width:250px">Thông tin khách hàng</th>
                    <th style="width:190px">Số tiền thanh toán</th>
                    <th style="width:160px">Phương thức</th>
                    <th style="width:150px">Trạng thái</th>
                    <th style="width:180px">Thời gian tạo</th>
                    <th style="width:180px;text-align:center">Hành động</th>
                </tr>
            </x-slot:head>

            @forelse($orders as $order)
                <tr>
                    <td>
                        <div class="order-code-title">
                            <i class="fa fa-file-text-o" style="color:var(--primary-color, #1E3A8A)"></i>
                            <span>{{ $order->order_code }}</span>
                        </div>
                        <div class="order-muted">ID: #{{ $order->id }}</div>
                        @if($order->bank_ref)
                            <div class="order-muted text-truncate-custom" title="Bank Ref: {{ $order->bank_ref }}">
                                <strong>Bank:</strong> {{ $order->bank_ref }}
                            </div>
                        @endif
                        @if($order->payos_transaction_id)
                            <div class="order-muted text-truncate-custom" title="PayOS: {{ $order->payos_transaction_id }}">
                                <strong>PayOS:</strong> {{ $order->payos_transaction_id }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="order-customer">
                            <strong class="text-truncate-custom" title="{{ $order->customer_name ?: 'Chưa có tên' }}">
                                {{ $order->customer_name ?: 'Chưa có thông tin' }}
                            </strong>
                            <div class="order-muted text-truncate-custom" title="{{ $order->customer_email }}">
                                {{ $order->customer_email ?: 'Chưa có email' }}
                            </div>
                            <div class="order-muted">
                                {{ $order->customer_phone ?: 'Chưa có SĐT' }}
                            </div>
                        </div>
                        @if($order->converted_to_masv)
                            <div class="order-chip order-chip-guest">
                                <i class="fa fa-graduation-cap"></i> Mã SV: {{ $order->converted_to_masv }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-size:18px;font-weight:800;color:var(--primary-color, #1E3A8A)">
                            {{ number_format($order->thanh_toan ?? 0) }}đ
                        </div>
                        @if((float) ($order->giam_gia ?? 0) > 0)
                            <div class="order-muted"><strong>Gốc:</strong> {{ number_format($order->tong_tien ?? 0) }}đ</div>
                            <div class="order-muted"><strong>Giảm:</strong> {{ number_format($order->giam_gia ?? 0) }}đ</div>
                        @endif
                        @if($order->coupon_code)
                            <div class="order-chip order-chip-coupon">
                                <i class="fa fa-ticket"></i> {{ $order->coupon_code }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span class="order-chip order-chip-info">
                            {{ $paymentMethodLabels[$order->phuong_thuc] ?? strtoupper($order->phuong_thuc ?: 'N/A') }}
                        </span>
                        @if(!empty($order->is_guest_checkout))
                            <span class="order-chip order-chip-guest">Khách vãng lai</span>
                        @else
                            <span class="order-chip order-chip-internal">Học viên nội bộ</span>
                        @endif
                        @if(!empty($order->vat_requested))
                            <span class="order-chip order-chip-coupon" title="Yêu cầu hóa đơn VAT"><i class="fa fa-building"></i> Hóa đơn</span>
                        @endif
                    </td>
                    <td>
                        <div style="margin-bottom:8px">
                            <span class="{{ $order->status_class ?? 'order-badge order-badge-refunded' }}">
                                <i class="fa fa-circle" style="font-size:8px"></i>
                                {{ $order->status_label ?? $order->trang_thai }}
                            </span>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:700;color:#0f172a">
                            {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') : '—' }}
                        </div>
                        @if($order->confirmed_at)
                            <div class="order-muted" title="Xác nhận lúc: {{ \Carbon\Carbon::parse($order->confirmed_at)->format('d/m/Y H:i') }}">
                                <strong>XN:</strong> {{ \Carbon\Carbon::parse($order->confirmed_at)->format('d/m/Y H:i') }}
                            </div>
                        @endif
                        @if($order->cancelled_at)
                            <div class="order-muted" title="Hủy lúc: {{ \Carbon\Carbon::parse($order->cancelled_at)->format('d/m/Y H:i') }}">
                                <strong>Hủy:</strong> {{ \Carbon\Carbon::parse($order->cancelled_at)->format('d/m/Y H:i') }}
                            </div>
                        @endif
                    </td>
                    <td class="order-actions-cell">
                        <div class="order-action-group">
                            @if(!empty($order->can_confirm))
                                <button type="button" class="order-action-btn order-action-confirm" title="Xác nhận thanh toán" onclick="openOrderModal('confirm', {{ $order->id }}, '{{ $order->order_code }}')">
                                    <i class="fa fa-check"></i>
                                </button>
                            @endif
                            @if(!empty($order->can_cancel))
                                <button type="button" class="order-action-btn order-action-cancel" title="Hủy đơn hàng" onclick="openOrderModal('cancel', {{ $order->id }}, '{{ $order->order_code }}')">
                                    <i class="fa fa-times"></i>
                                </button>
                            @endif
                            <a href="/admincp/center/orders/{{ $order->id }}" class="order-action-btn order-action-view" title="Xem chi tiết đơn hàng">
                                <i class="fa fa-eye"></i>
                            </a>
                            @if($order->lead_id)
                                <a href="/admincp/center/leads/{{ $order->lead_id }}" class="order-action-btn order-action-lead" title="Xem thông tin Lead khách hàng">
                                    <i class="fa fa-address-card"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:0;border:none">
                        <x-center.empty-state
                            id="noOrdersFound"
                            icon="fa-inbox"
                            title="Không tìm thấy đơn hàng phù hợp"
                            description="Thử thay đổi hoặc xóa các tiêu chí bộ lọc để xem đầy đủ danh sách."
                            style="display:block;margin:20px 0;"
                        />
                    </td>
                </tr>
            @endforelse
        </x-center.data-table>
    </div>

    <div class="order-mobile-cards" style="display:none">
        @forelse($orders as $order)
            <div class="order-card-item">
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                        <span class="{{ $order->status_class ?? 'order-badge order-badge-refunded' }}">
                            <i class="fa fa-circle" style="font-size:7px"></i>
                            {{ $order->status_label ?? $order->trang_thai }}
                        </span>
                        @if(!empty($order->is_guest_checkout))
                            <span style="font-size:10px;color:var(--primary-color, #1E3A8A);font-weight:800;background:rgba(var(--primary-rgb, 30, 58, 138), 0.06);padding:3px 9px;border-radius:6px">
                                KHÁCH VÃNG LAI
                            </span>
                        @else
                            <span style="font-size:10px;color:#7c3aed;font-weight:800;background:#f5f3ff;padding:3px 9px;border-radius:6px">
                                HỌC VIÊN NỘI BỘ
                            </span>
                        @endif
                    </div>

                    <div class="order-card-code">
                        <i class="fa fa-file-text-o" style="color:var(--primary-color, #1E3A8A)"></i>
                        <span>{{ $order->order_code }}</span>
                    </div>

                    <div class="order-card-tags">
                        <span class="bt-type-tag" style="background:rgba(var(--primary-rgb, 30, 58, 138), 0.06);color:var(--primary-color, #1E3A8A)">
                            <i class="fa fa-credit-card"></i> {{ $paymentMethodLabels[$order->phuong_thuc] ?? strtoupper($order->phuong_thuc ?: 'N/A') }}
                        </span>
                        @if($order->converted_to_masv)
                            <span class="bt-type-tag"><i class="fa fa-graduation-cap"></i> Mã SV: {{ $order->converted_to_masv }}</span>
                        @endif
                        @if($order->coupon_code)
                            <span class="bt-type-tag" style="background:#fff7ed;color:#ea580c"><i class="fa fa-ticket"></i> {{ $order->coupon_code }}</span>
                        @endif
                        @if(!empty($order->vat_requested))
                            <span class="bt-type-tag" style="background:#fff7ed;color:#ea580c"><i class="fa fa-building"></i> VAT</span>
                        @endif
                    </div>

                    <div class="order-metric-grid">
                        <div class="order-metric-card highlight">
                            <div class="order-metric-label" style="color:var(--primary-color, #1E3A8A)">Số tiền thanh toán</div>
                            <div class="order-metric-value" style="color:var(--primary-color, #1E3A8A);font-size:15px;line-height:1.2">
                                {{ number_format($order->thanh_toan ?? 0) }}đ
                            </div>
                        </div>
                        <div class="order-metric-card">
                            <div class="order-metric-label">Giá gốc / Giảm</div>
                            <div class="order-metric-value" style="font-size:12px;line-height:1.2">{{ number_format($order->tong_tien ?? 0) }}đ</div>
                            @if((float) ($order->giam_gia ?? 0) > 0)
                                <div class="order-metric-sub" style="color:#dc2626;font-weight:700;line-height:1.2">-{{ number_format($order->giam_gia ?? 0) }}đ</div>
                            @else
                                <div class="order-metric-sub" style="color:#64748b;line-height:1.2">Không giảm</div>
                            @endif
                        </div>
                        <div class="order-metric-card">
                            <div class="order-metric-label">Khách hàng</div>
                            <div class="order-metric-value" style="font-size:12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.2" title="{{ $order->customer_name }}">
                                {{ $order->customer_name ?: 'Chưa có thông tin' }}
                            </div>
                            <div class="order-metric-sub" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.2" title="{{ $order->customer_phone ?: $order->customer_email }}">
                                {{ $order->customer_phone ?: ($order->customer_email ?: '---') }}
                            </div>
                        </div>
                        <div class="order-metric-card">
                            <div class="order-metric-label">Thời gian tạo</div>
                            <div class="order-metric-value" style="font-size:11.5px;line-height:1.2">
                                {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') : '---' }}
                            </div>
                            @if($order->confirmed_at)
                                <div class="order-metric-sub" style="color:#059669;line-height:1.2">XN: {{ \Carbon\Carbon::parse($order->confirmed_at)->format('d/m/Y H:i') }}</div>
                            @elseif($order->cancelled_at)
                                <div class="order-metric-sub" style="color:#dc2626;line-height:1.2">Hủy: {{ \Carbon\Carbon::parse($order->cancelled_at)->format('d/m/Y H:i') }}</div>
                            @else
                                <div class="order-metric-sub" style="color:#94a3b8;line-height:1.2">Chờ xử lý</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="order-card-footer">
                    <div class="order-card-meta">
                        <span style="font-weight:700;color:#64748b">ID: #{{ $order->id }}</span>
                        @if($order->bank_ref)
                            <span style="margin-left:4px" title="Bank Ref: {{ $order->bank_ref }}">• {{ \Illuminate\Support\Str::limit($order->bank_ref, 12) }}</span>
                        @endif
                    </div>
                    <div class="order-card-actions">
                        @if(!empty($order->can_confirm))
                            <button type="button" class="order-action-btn order-action-confirm" title="Xác nhận thanh toán" onclick="openOrderModal('confirm', {{ $order->id }}, '{{ $order->order_code }}')">
                                <i class="fa fa-check"></i>
                            </button>
                        @endif
                        @if(!empty($order->can_cancel))
                            <button type="button" class="order-action-btn order-action-cancel" title="Hủy đơn hàng" onclick="openOrderModal('cancel', {{ $order->id }}, '{{ $order->order_code }}')">
                                <i class="fa fa-times"></i>
                            </button>
                        @endif
                        <a href="/admincp/center/orders/{{ $order->id }}" class="order-action-btn order-action-view" title="Xem chi tiết đơn hàng">
                            <i class="fa fa-eye"></i>
                        </a>
                        @if($order->lead_id)
                            <a href="/admincp/center/leads/{{ $order->lead_id }}" class="order-action-btn order-action-lead" title="Xem thông tin Lead">
                                <i class="fa fa-address-card"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="order-empty" style="grid-column: 1 / -1">
                <x-center.empty-state
                    id="noOrdersFoundCard"
                    icon="fa-inbox"
                    title="Không tìm thấy đơn hàng phù hợp"
                    description="Thử thay đổi hoặc xóa các tiêu chí bộ lọc để xem đầy đủ danh sách."
                    style="display:block;margin:20px 0;"
                />
            </div>
        @endforelse
    </div>
</div>

<div id="orderPaginationContainer" style="margin-top:16px">
    <x-center.pagination :paginator="$orders" item-label="đơn hàng" />
</div>

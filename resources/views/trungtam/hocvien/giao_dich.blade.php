@extends("trungtam.center_sv_master")
@section("page_title", "Giao dịch")

@php
    $transactions = $transactions ?? collect();
    $stats = $stats ?? ['total' => 0, 'confirmed' => 0, 'pending' => 0, 'cancelled' => 0, 'paid_amount' => 0];
    $statusLabels = [
        'pending' => 'Chờ thanh toán',
        'paid' => 'Chờ xác nhận',
        'confirmed' => 'Thành công',
        'cancelled' => 'Đã hủy',
        'refunded' => 'Hoàn tiền',
    ];
    $paymentLabels = [
        'bank_transfer' => 'Chuyển khoản',
        'momo' => 'MoMo',
        'vnpay' => 'VNPay',
        'payos' => 'PayOS',
        'free' => 'Miễn phí',
    ];

    $statusFilterOptions = [
        ['value' => 'confirmed', 'label' => 'Thành công', 'title' => 'Thành công', 'attributes' => []],
        ['value' => 'pending', 'label' => 'Chờ thanh toán', 'title' => 'Chờ thanh toán', 'attributes' => []],
        ['value' => 'paid', 'label' => 'Chờ xác nhận', 'title' => 'Chờ xác nhận', 'attributes' => []],
        ['value' => 'cancelled', 'label' => 'Đã hủy', 'title' => 'Đã hủy', 'attributes' => []],
        ['value' => 'refunded', 'label' => 'Hoàn tiền', 'title' => 'Hoàn tiền', 'attributes' => []],
    ];

    $paymentFilterOptions = [
        ['value' => 'bank_transfer', 'label' => 'Chuyển khoản', 'title' => 'Chuyển khoản', 'attributes' => []],
        ['value' => 'momo', 'label' => 'MoMo', 'title' => 'MoMo', 'attributes' => []],
        ['value' => 'vnpay', 'label' => 'VNPay', 'title' => 'VNPay', 'attributes' => []],
        ['value' => 'payos', 'label' => 'PayOS', 'title' => 'PayOS', 'attributes' => []],
        ['value' => 'free', 'label' => 'Miễn phí', 'title' => 'Miễn phí', 'attributes' => []],
    ];

    $statCards = [
        [
            'count' => $stats['total'] ?? $transactions->count(),
            'label' => 'Tổng giao dịch',
            'icon' => 'fa-credit-card',
            'type' => 'info',
        ],
        [
            'count' => $stats['confirmed'] ?? 0,
            'label' => 'Thành công',
            'icon' => 'fa-check-circle',
            'type' => 'success',
            'numberColor' => '#10b981',
        ],
        [
            'count' => $stats['pending'] ?? 0,
            'label' => 'Đang xử lý',
            'icon' => 'fa-clock-o',
            'type' => 'warning',
            'numberColor' => '#f59e0b',
        ],
        [
            'count' => number_format($stats['paid_amount'] ?? 0) . 'đ',
            'label' => 'Đã thanh toán',
            'icon' => 'fa-money',
            'type' => 'success',
            'numberColor' => '#0f766e',
        ],
    ];
@endphp

@section("content")
<style>
.bl-container .center-page-header,
.gd-container .center-page-header,
header.center-page-header {
    background: linear-gradient(105deg, #111827, #202a50 58%, #3730a3) !important;
    box-shadow: 0 12px 28px rgba(30, 41, 89, 0.2) !important;
    margin-bottom: 24px !important;
}

.bl-container .center-filter-btn-submit {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    box-shadow: 0 3px 10px rgba(59, 130, 246, 0.25) !important;
}
.bl-container .center-filter-btn-submit:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
}
.bl-container .center-filter-title-icon {
    background: #eff6ff !important;
    color: #2563eb !important;
}
.bl-container .center-form-date input {
    border-radius: 12px !important;
    height: 42px !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    border: 1px solid #cbd5e1 !important;
    padding-left: 14px !important;
}
.bl-container .center-form-date input:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
}
.bl-container .center-form-select__button {
    border-radius: 12px !important;
    border: 1px solid #cbd5e1 !important;
    height: 42px !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
}

.bl-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 5px 8px;
    width: 120px;
    height: 28px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    box-sizing: border-box;
}
.bl-badge-pending {
    background: #fef3c7;
    color: #d97706;
}
.bl-badge-approved {
    background: #d1fae5;
    color: #059669;
}
.bl-badge-rejected {
    background: #fee2e2;
    color: #dc2626;
}
.gd-payment-chip {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 5px 8px;
    width: 120px;
    height: 28px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    white-space: nowrap;
    box-sizing: border-box;
}
.gd-payment-chip-free {
    background: #ecfdf5 !important;
    color: #059669 !important;
    border-color: #a7f3d0 !important;
}
.gd-scroll-hint {
    display: none;
}
@media (max-width: 991px) {
    .gd-scroll-hint {
        display: flex !important;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 12px;
    }
    .gd-scroll-hint i {
        color: #475569;
        font-size: 13px;
    }
}
@media (min-width: 992px) {
    .gd-scroll-hint {
        display: none !important;
    }
}
#transactionsDataTable th,
#transactionsDataTable td {
    overflow-wrap: normal !important;
    word-break: normal !important;
    white-space: nowrap !important;
}
.gd-course-name {
    font-weight: 600;
    color: #1e293b;
    line-height: 1.4;
    white-space: nowrap !important;
}
.bl-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    border: 1px solid #e2e8f0;
    margin-bottom: 28px;
    overflow: hidden;
}
.bl-card-header {
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
}
.bl-card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.bl-empty-state {
    text-align: center;
    padding: 56px 24px;
}
.bl-empty-icon {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 12px;
}
</style>

<div class="col-md-12 bl-container gd-container">
    <x-center.page-header
        title="Giao Dịch"
        description="Lịch sử thanh toán các khóa học của bạn"
        icon="fa-credit-card"
        style="background: linear-gradient(105deg, #111827, #202a50 58%, #3730a3) !important; box-shadow: 0 12px 28px rgba(30, 41, 89, 0.2) !important; margin-bottom: 24px !important;"
    />

    <x-center.stat-cards :items="$statCards" />

    <x-center.filter-bar
        id="student-transaction-filter"
        :action="$hvBase . '/giao-dich'"
        title="Bộ lọc"
        :default-collapsed="!request()->hasAny(['trang_thai', 'phuong_thuc', 'tu_ngay', 'den_ngay', 'search'])"
        search-name="search"
        search-placeholder="Nhập mã đơn, mã GD, hoặc tên khóa học..."
        :search-value="request('search')"
        :reset-url="$hvBase . '/giao-dich'"
    >
        <x-slot:fields>
            <x-center.form-select
                id="filter_trang_thai"
                name="trang_thai"
                :options="$statusFilterOptions"
                :selected="request('trang_thai')"
                placeholder="Tất cả trạng thái"
                label="Trạng thái"
            />

            <x-center.form-select
                id="filter_phuong_thuc"
                name="phuong_thuc"
                :options="$paymentFilterOptions"
                :selected="request('phuong_thuc')"
                placeholder="Tất cả phương thức"
                label="Phương thức"
            />

            <div>
                <label class="center-filter-label">Từ ngày</label>
                <x-center.form-date id="tu_ngay" name="tu_ngay" :value="request('tu_ngay')" />
            </div>

            <div>
                <label class="center-filter-label">Đến ngày</label>
                <x-center.form-date id="den_ngay" name="den_ngay" :value="request('den_ngay')" />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="bl-card">
        <div class="bl-card-header">
            <h3 class="bl-card-title">
                <i class="fa fa-list-alt" style="color:var(--primary-color, #2563eb)"></i>
                Danh sách giao dịch
            </h3>
            <span style="font-size:13px;color:#64748b">Hiển thị {{ number_format($transactions->count()) }} kết quả giao dịch</span>
        </div>

        @if($transactions->isEmpty())
            <div class="bl-empty-state">
                <div class="bl-empty-icon">
                    <i class="fa fa-credit-card"></i>
                </div>
                <h4 style="margin:0 0 6px 0;font-size:16px;color:#334155;font-weight:700">Không tìm thấy giao dịch nào</h4>
                <p style="margin:0;font-size:13.5px;color:#64748b">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm để xem kết quả.</p>
            </div>
        @else
            <div style="padding:16px 20px 20px">
                <div class="center-data-table-scroll-hint gd-scroll-hint" role="status">
                    <i class="fa fa-arrows-h" aria-hidden="true"></i>
                    <span>Cuộn ngang để xem toàn bộ thông tin bảng</span>
                </div>
                <x-center.data-table min-width="1060" layout="auto" label="Danh sách giao dịch" id="transactionsDataTable">
                <x-slot:head>
                    <tr>
                        <th style="width:55px;text-align:center">STT</th>
                        <th style="min-width:190px">Mã đơn & Giao dịch</th>
                        <th style="min-width:280px">Khóa học</th>
                        <th style="min-width:140px;text-align:right">Thanh toán</th>
                        <th style="width:140px;text-align:center">Phương thức</th>
                        <th style="width:140px;text-align:center">Trạng thái</th>
                        <th style="min-width:130px;text-align:center">Thời gian</th>
                    </tr>
                </x-slot:head>

                @foreach($transactions as $index => $transaction)
                    @php
                        $status = $transaction->trang_thai ?? 'pending';
                        $statusClass = match($status) {
                            'confirmed' => 'approved',
                            'cancelled', 'refunded' => 'rejected',
                            default => 'pending',
                        };
                        $statusIcon = match($status) {
                            'confirmed' => 'fa-check',
                            'cancelled', 'refunded' => 'fa-times',
                            default => 'fa-clock-o',
                        };
                        $paymentMethod = $paymentLabels[$transaction->phuong_thuc] ?? strtoupper((string) $transaction->phuong_thuc);
                    @endphp
                    <tr>
                        <td style="text-align:center;font-weight:600;color:#64748b">
                            {{ $index + 1 }}
                        </td>
                        <td>
                            <div style="font-weight:700;color:#0f172a;font-size:13.5px">
                                @if(!empty($transaction->is_free))
                                    <i class="fa fa-gift" style="color:#059669;margin-right:4px"></i>
                                @else
                                    <i class="fa fa-file-text-o" style="color:var(--primary-color, #2563eb);margin-right:4px"></i>
                                @endif
                                {{ $transaction->order_code }}
                            </div>
                            @if(!empty($transaction->is_free))
                                <div style="font-size:11.5px;color:#059669;margin-top:3px">
                                    <i class="fa fa-check-circle"></i> Đăng ký miễn phí
                                </div>
                            @elseif($transaction->transaction_code && $transaction->transaction_code !== $transaction->order_code)
                                <div style="font-size:11.5px;color:#64748b;margin-top:3px" title="Mã GD: {{ $transaction->transaction_code }}">
                                    <strong>Mã GD:</strong> {{ $transaction->transaction_code }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if(!empty($transaction->items) && $transaction->items->isNotEmpty())
                                @foreach($transaction->items as $item)
                                    <div class="gd-course-name">
                                        {{ $item->ten_khoa_hoc ?? 'Khóa học' }}
                                        @if(($item->so_luong ?? 1) > 1)
                                            <span style="font-size:11.5px;color:#64748b">x{{ $item->so_luong }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <span class="gd-course-name" style="color:#94a3b8;font-style:italic">{{ $transaction->course_names ?: 'Khóa học' }}</span>
                            @endif
                        </td>
                        <td style="text-align:right">
                            <div style="font-size:15px;font-weight:800;color:{{ (float) $transaction->thanh_toan > 0 ? '#0f766e' : '#059669' }}">
                                {{ (float) $transaction->thanh_toan > 0 ? number_format($transaction->thanh_toan) . 'đ' : '0đ' }}
                            </div>
                            @if((float) ($transaction->giam_gia ?? 0) > 0)
                                <div style="font-size:11.5px;color:#94a3b8;margin-top:2px">
                                    <span>Gốc: {{ number_format($transaction->tong_tien ?? 0) }}đ</span>
                                    <span style="color:#ef4444">(-{{ number_format($transaction->giam_gia) }}đ)</span>
                                </div>
                            @elseif(!empty($transaction->is_free) && (float)($transaction->tong_tien ?? 0) > 0)
                                <div style="font-size:11.5px;color:#94a3b8;margin-top:2px">
                                    <span>Gốc: {{ number_format($transaction->tong_tien ?? 0) }}đ</span>
                                    <span style="color:#059669">(Miễn phí)</span>
                                </div>
                            @endif
                            @if($transaction->coupon_code)
                                <div style="font-size:11px;color:#2563eb;margin-top:2px">
                                    <i class="fa fa-tag"></i> {{ $transaction->coupon_code }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align:center">
                            <span class="gd-payment-chip {{ $transaction->phuong_thuc === 'free' ? 'gd-payment-chip-free' : '' }}">
                                <i class="fa {{ $transaction->phuong_thuc === 'free' ? 'fa-gift' : 'fa-credit-card' }}" style="font-size:11px"></i>
                                {{ $paymentMethod }}
                            </span>
                        </td>
                        <td style="text-align:center">
                            <span class="bl-badge bl-badge-{{ $statusClass }}">
                                <i class="fa {{ $statusIcon }}"></i>
                                {{ $statusLabels[$status] ?? $status }}
                            </span>
                        </td>
                        <td style="text-align:center;font-size:12.5px;color:#475569">
                            <div>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}</div>
                            <div style="font-size:11.5px;color:#94a3b8">{{ \Carbon\Carbon::parse($transaction->created_at)->format('H:i') }}</div>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
            </div>
        @endif
    </div>
</div>
@endsection

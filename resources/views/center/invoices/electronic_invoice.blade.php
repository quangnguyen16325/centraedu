<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px 32px; }
        body { color: #111827; font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.45; }
        h1, h2, h3, p { margin: 0; }
        .top { border-bottom: 2px solid #1f2937; padding-bottom: 14px; }
        .brand { font-size: 18px; font-weight: 700; text-transform: uppercase; }
        .muted { color: #6b7280; }
        .title { font-size: 24px; font-weight: 700; margin-top: 24px; text-align: center; text-transform: uppercase; }
        .code { margin-top: 5px; text-align: center; }
        .grid { margin-top: 24px; width: 100%; }
        .grid td { vertical-align: top; width: 50%; }
        .box { border: 1px solid #d1d5db; padding: 12px 14px; min-height: 112px; }
        .box h3 { font-size: 13px; margin-bottom: 8px; text-transform: uppercase; }
        .row { margin-bottom: 5px; }
        .label { color: #6b7280; display: inline-block; min-width: 92px; }
        .items { border-collapse: collapse; margin-top: 24px; width: 100%; }
        .items th { background: #f3f4f6; border: 1px solid #d1d5db; font-size: 11px; padding: 8px; text-align: left; text-transform: uppercase; }
        .items td { border: 1px solid #d1d5db; padding: 8px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .total td { font-size: 13px; font-weight: 700; }
        .signatures { margin-top: 36px; width: 100%; }
        .signatures td { text-align: center; width: 50%; }
        .sign-title { font-weight: 700; }
        .sign-note { color: #6b7280; font-size: 10px; margin-top: 4px; }
        .footer { border-top: 1px solid #d1d5db; color: #6b7280; font-size: 10px; margin-top: 48px; padding-top: 10px; text-align: center; }
    </style>
</head>
<body>
@php
    $paidAt = \Carbon\Carbon::parse($order->confirmed_at ?? $order->updated_at)->format('d/m/Y H:i');
    $invoiceDate = \Carbon\Carbon::now()->format('d/m/Y');
    $discountAmount = (float)($order->discount_amount ?? $order->giam_gia ?? 0);
@endphp
    <div class="top">
        <div class="brand">{{ $centerName }}</div>
        @if(!empty($sellerTaxCode))
            <div><span class="label">MST:</span> {{ $sellerTaxCode }}</div>
        @endif
        @if(!empty($sellerAddress))
            <div><span class="label">Địa chỉ:</span> {{ $sellerAddress }}</div>
        @endif
        <div class="muted">
            @if(!empty($sellerEmail))Email: {{ $sellerEmail }}@endif
            @if(!empty($sellerPhone)) | Điện thoại: {{ $sellerPhone }}@endif
        </div>
    </div>

    <h1 class="title">Hóa đơn điện tử</h1>
    <p class="code">Số hóa đơn: {{ $order->order_code }} | Ngày lập: {{ $invoiceDate }}</p>

    <table class="grid">
        <tr>
            <td style="padding-right:8px">
                <div class="box">
                    <h3>Thông tin bên mua</h3>
                    <div class="row"><span class="label">Tên công ty:</span> {{ $order->vat_company_name }}</div>
                    <div class="row"><span class="label">MST:</span> {{ $order->vat_tax_code }}</div>
                    <div class="row"><span class="label">Địa chỉ:</span> {{ $order->vat_address }}</div>
                    <div class="row"><span class="label">Email:</span> {{ $order->vat_email }}</div>
                    @if(!empty($order->vat_phone))
                        <div class="row"><span class="label">Điện thoại:</span> {{ $order->vat_phone }}</div>
                    @endif
                </div>
            </td>
            <td style="padding-left:8px">
                <div class="box">
                    <h3>Thông tin đơn hàng</h3>
                    <div class="row"><span class="label">Mã đơn:</span> {{ $order->order_code }}</div>
                    <div class="row"><span class="label">Người mua:</span> {{ $lead->ho_ten ?? 'Học viên' }}</div>
                    <div class="row"><span class="label">Email:</span> {{ $lead->email ?? '' }}</div>
                    <div class="row"><span class="label">Thanh toán:</span> {{ $paidAt }}</div>
                    <div class="row"><span class="label">Phương thức:</span> {{ $order->phuong_thuc }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th class="center" style="width:36px">STT</th>
                <th>Nội dung</th>
                <th class="center" style="width:72px">SL</th>
                <th class="right" style="width:110px">Đơn giá</th>
                <th class="right" style="width:120px">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->ten_khoa_hoc }}</td>
                    <td class="center">{{ $item->so_luong ?? 1 }}</td>
                    <td class="right">{{ number_format($item->don_gia ?? 0) }} đ</td>
                    <td class="right">{{ number_format($item->thanh_tien ?? 0) }} đ</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="4" class="right">Tổng tiền hàng</td>
                <td class="right">{{ number_format($order->tong_tien) }} đ</td>
            </tr>
            @if($discountAmount > 0)
                <tr class="total">
                    <td colspan="4" class="right">
                        Giảm giá
                        @if(!empty($order->coupon_code))
                            ({{ $order->coupon_code }})
                        @endif
                    </td>
                    <td class="right">-{{ number_format($discountAmount) }} đ</td>
                </tr>
            @endif
            <tr class="total">
                <td colspan="4" class="right">Tổng thanh toán</td>
                <td class="right">{{ number_format($order->thanh_toan) }} đ</td>
            </tr>
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>
                <div class="sign-title">Người mua hàng</div>
                <div class="sign-note">Ký, ghi rõ họ tên</div>
            </td>
            <td>
                <div class="sign-title">Đơn vị bán hàng</div>
                <div class="sign-note">Ký, đóng dấu hoặc ký điện tử</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Hóa đơn điện tử được tạo tự động từ hệ thống sau khi đơn hàng thanh toán thành công.
    </div>
</body>
</html>

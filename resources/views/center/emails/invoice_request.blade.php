<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { margin: 0; padding: 0; background: #eef2f7; color: #111827; font-family: Arial, Helvetica, sans-serif; }
        table { border-collapse: collapse; }
        .wrap { width: 100%; background: #eef2f7; padding: 28px 12px; }
        .container { width: 100%; max-width: 700px; margin: 0 auto; background: #ffffff; border-radius: 18px; overflow: hidden; box-shadow: 0 18px 45px rgba(15, 23, 42, .12); }
        .header { background: {{ $primaryColor ?? '#0D1B3D' }}; padding: 30px 34px; color: #ffffff; }
        .kicker { font-size: 13px; line-height: 18px; color: rgba(255,255,255,.82); margin: 0 0 8px; }
        .title { font-size: 26px; line-height: 34px; font-weight: 800; margin: 0; }
        .subtitle { font-size: 14px; line-height: 22px; color: rgba(255,255,255,.86); margin: 8px 0 0; }
        .content { padding: 32px 34px 26px; }
        .text { font-size: 15px; line-height: 24px; color: #4b5563; margin: 0 0 16px; }
        .section { border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; margin: 22px 0; }
        .section-title { background: #f8fafc; color: #475569; padding: 14px 18px; font-size: 12px; line-height: 18px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; }
        .info td { padding: 10px 18px; border-top: 1px solid #eef2f7; font-size: 14px; line-height: 21px; vertical-align: top; }
        .label { color: #64748b; width: 36%; }
        .value { color: #111827; font-weight: 700; }
        .items th { padding: 12px 14px; background: #f8fafc; color: #64748b; font-size: 12px; line-height: 18px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        .items td { padding: 14px; color: #1f2937; font-size: 14px; line-height: 21px; border-bottom: 1px solid #eef2f7; }
        .money { text-align: right; font-weight: 700; white-space: nowrap; }
        .total td { background: #eff6ff; border-bottom: 0; font-size: 16px; font-weight: 800; }
        .total .money { color: {{ $primaryColor ?? '#0D1B3D' }}; }
        .notice { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 14px; padding: 16px 18px; color: #9a3412; font-size: 13px; line-height: 22px; margin-top: 22px; }
        .footer { padding: 22px 34px 28px; background: #0f172a; color: #94a3b8; text-align: center; font-size: 12px; line-height: 20px; }
        @media only screen and (max-width: 600px) {
            .header, .content, .footer { padding-left: 22px !important; padding-right: 22px !important; }
            .label, .value { display: block; width: 100% !important; }
        }
    </style>
</head>
<body>
    @php
        $paidAt = \Carbon\Carbon::parse($order->confirmed_at ?? $order->updated_at)->format('d/m/Y H:i');
        $discountAmount = (float)($order->discount_amount ?? $order->giam_gia ?? 0);
    @endphp
    <div class="wrap">
        <div class="container">
            <div class="header">
                <p class="kicker">{{ $centerName ?? 'Trung tâm Đào tạo' }}</p>
                <h1 class="title">Yêu cầu xuất hóa đơn đã được ghi nhận</h1>
                <p class="subtitle">Thông tin hóa đơn cho đơn hàng {{ $order->order_code }} đã được tiếp nhận.</p>
            </div>

            <div class="content">
                <p class="text">Xin chào <strong>{{ $leadName ?? 'Học viên' }}</strong>,</p>
                <p class="text">Chúng tôi đã ghi nhận yêu cầu xuất hóa đơn của bạn. Vui lòng kiểm tra lại thông tin dưới đây để đảm bảo hóa đơn được phát hành chính xác.</p>

                <div class="section">
                    <div class="section-title">Thông tin xuất hóa đơn</div>
                    <table class="info" width="100%">
                        <tr>
                            <td class="label">Tên đơn vị</td>
                            <td class="value">{{ $order->vat_company_name ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Mã số thuế</td>
                            <td class="value">{{ $order->vat_tax_code ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Địa chỉ</td>
                            <td class="value">{{ $order->vat_address ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Email nhận hóa đơn</td>
                            <td class="value">{{ $order->vat_email ?: 'Chưa cung cấp' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Điện thoại</td>
                            <td class="value">{{ $order->vat_phone ?: 'Chưa cung cấp' }}</td>
                        </tr>
                    </table>
                </div>

                <div class="section">
                    <div class="section-title">Thông tin đơn hàng</div>
                    <table class="info" width="100%">
                        <tr>
                            <td class="label">Mã đơn hàng</td>
                            <td class="value">{{ $order->order_code }}</td>
                        </tr>
                        <tr>
                            <td class="label">Người đăng ký</td>
                            <td class="value">{{ $leadName ?? 'Học viên' }}</td>
                        </tr>
                        @if(!empty($leadEmail))
                        <tr>
                            <td class="label">Email đăng ký</td>
                            <td class="value">{{ $leadEmail }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="label">Ngày thanh toán</td>
                            <td class="value">{{ $paidAt }}</td>
                        </tr>
                    </table>

                    @if($items && $items->count())
                    <table class="items" width="100%">
                        <thead>
                            <tr>
                                <th>Khóa học</th>
                                <th style="text-align:right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->ten_khoa_hoc }}</td>
                                <td class="money">{{ number_format($item->thanh_tien) }}đ</td>
                            </tr>
                            @endforeach
                            <tr>
                                <td>Tạm tính</td>
                                <td class="money">{{ number_format($order->tong_tien ?? $order->thanh_toan + $discountAmount) }}đ</td>
                            </tr>
                            @if($discountAmount > 0)
                            <tr>
                                <td>
                                    Giảm giá
                                    @if(!empty($order->coupon_code))
                                        ({{ $order->coupon_code }})
                                    @endif
                                </td>
                                <td class="money">-{{ number_format($discountAmount) }}đ</td>
                            </tr>
                            @endif
                            <tr class="total">
                                <td>Tổng thanh toán</td>
                                <td class="money">{{ number_format($order->thanh_toan) }}đ</td>
                            </tr>
                        </tbody>
                    </table>
                    @endif
                </div>

                <div class="notice">
                    Bộ phận phụ trách sẽ kiểm tra và phát hành hóa đơn theo quy trình của trung tâm. Nếu cần điều chỉnh thông tin, bạn có thể phản hồi email này hoặc liên hệ bộ phận hỗ trợ.
                </div>
            </div>

            <div class="footer">
                @if($contactEmail ?? false)Email: {{ $contactEmail }}@endif
                @if($contactPhone ?? false) · Hotline: {{ $contactPhone }}@endif
                @if($contactAddress ?? false)<br>{{ $contactAddress }}@endif
                <br>© {{ date('Y') }} {{ $centerName ?? 'Trung tâm Đào tạo' }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>

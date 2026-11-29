<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { margin: 0; padding: 0; background: #eef2f7; color: #111827; font-family: Arial, Helvetica, sans-serif; }
        table { border-collapse: collapse; }
        img { border: 0; }
        .wrap { width: 100%; background: #eef2f7; padding: 28px 12px; }
        .container { width: 100%; max-width: 680px; margin: 0 auto; background: #ffffff; border-radius: 18px; overflow: hidden; box-shadow: 0 18px 45px rgba(15, 23, 42, .12); }
        .header { background: {{ $primaryColor ?? '#0D1B3D' }}; padding: 30px 34px; color: #ffffff; }
        .brand { font-size: 13px; line-height: 18px; color: rgba(255,255,255,.82); margin: 0 0 8px; }
        .title { font-size: 26px; line-height: 34px; font-weight: 800; margin: 0; }
        .subtitle { font-size: 14px; line-height: 22px; color: rgba(255,255,255,.86); margin: 8px 0 0; }
        .content { padding: 32px 34px 26px; }
        .text { font-size: 15px; line-height: 24px; color: #4b5563; margin: 0 0 18px; }
        .panel { border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; margin: 22px 0; }
        .panel-head { background: #f8fafc; padding: 14px 18px; font-size: 12px; line-height: 18px; color: #64748b; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; }
        .info td { padding: 10px 18px; border-top: 1px solid #eef2f7; font-size: 14px; line-height: 21px; }
        .label { color: #64748b; width: 42%; }
        .value { color: #111827; font-weight: 700; text-align: right; }
        .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; background: #dcfce7; color: #166534; font-size: 12px; line-height: 16px; font-weight: 800; }
        .items th { padding: 12px 14px; background: #f8fafc; color: #64748b; font-size: 12px; line-height: 18px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        .items td { padding: 14px; color: #1f2937; font-size: 14px; line-height: 21px; border-bottom: 1px solid #eef2f7; }
        .items .money { text-align: right; font-weight: 700; white-space: nowrap; }
        .total td { background: #eff6ff; border-bottom: 0; font-size: 16px; font-weight: 800; color: #111827; }
        .total .money { color: {{ $primaryColor ?? '#0D1B3D' }}; }
        .class-card { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; padding: 16px 18px; margin: 12px 0; }
        .class-title { color: #166534; font-size: 14px; line-height: 20px; font-weight: 800; margin: 0 0 8px; }
        .class-line { color: #374151; font-size: 13px; line-height: 21px; margin: 0; }
        .cta { display: inline-block; background: {{ $primaryColor ?? '#0D1B3D' }}; color: #ffffff !important; text-decoration: none; padding: 13px 26px; border-radius: 10px; font-size: 14px; font-weight: 800; }
        .support { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 14px; padding: 16px 18px; color: #64748b; font-size: 13px; line-height: 22px; }
        .footer { padding: 22px 34px 28px; background: #0f172a; color: #94a3b8; text-align: center; font-size: 12px; line-height: 20px; }
        @media only screen and (max-width: 600px) {
            .header, .content, .footer { padding-left: 22px !important; padding-right: 22px !important; }
            .title { font-size: 22px !important; line-height: 30px !important; }
            .label, .value { display: block; width: 100% !important; text-align: left !important; }
        }
    </style>
</head>
<body>
    @php
        $paidAt = \Carbon\Carbon::parse($order->confirmed_at ?? $order->updated_at)->format('d/m/Y H:i');
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $discountAmount = (float)($order->discount_amount ?? $order->giam_gia ?? 0);
    @endphp
    <div class="wrap">
        <div class="container">
            <div class="header">
                <p class="brand">{{ $centerName ?? 'Trung tâm Đào tạo' }}</p>
                <h1 class="title">Thanh toán đã được xác nhận</h1>
                <p class="subtitle">Cảm ơn bạn đã đăng ký. Quyền truy cập khóa học đã được kích hoạt cho đơn hàng này.</p>
            </div>

            <div class="content">
                <p class="text">Xin chào <strong>{{ $leadName ?? 'Học viên' }}</strong>,</p>
                <p class="text">Đơn hàng <strong>{{ $order->order_code }}</strong> của bạn tại <strong>{{ $centerName ?? 'Trung tâm' }}</strong> đã được xác nhận thành công.</p>

                <div class="panel">
                    <div class="panel-head">Thông tin thanh toán</div>
                    <table class="info" width="100%">
                        <tr>
                            <td class="label">Mã đơn hàng</td>
                            <td class="value">{{ $order->order_code }}</td>
                        </tr>
                        <tr>
                            <td class="label">Trạng thái</td>
                            <td class="value"><span class="badge">Đã thanh toán</span></td>
                        </tr>
                        <tr>
                            <td class="label">Thời gian xác nhận</td>
                            <td class="value">{{ $paidAt }}</td>
                        </tr>
                    </table>
                </div>

                <div class="panel">
                    <div class="panel-head">Chi tiết khóa học</div>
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
                                <td class="money">{{ $item->thanh_tien > 0 ? number_format($item->thanh_tien) . 'đ' : 'Miễn phí' }}</td>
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
                                <td class="money">{{ $order->thanh_toan > 0 ? number_format($order->thanh_toan) . 'đ' : 'Miễn phí' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if(!empty($classInfo) && count($classInfo) > 0)
                    <div style="margin: 24px 0 8px; font-size: 16px; font-weight: 800; color: #111827;">Thông tin lớp học</div>
                    @foreach($classInfo as $ci)
                        <div class="class-card">
                            <p class="class-title">{{ $ci['course_name'] }}</p>
                            @foreach($ci['classes'] as $cl)
                                <p class="class-line">
                                    <strong>{{ $cl->ten_lop }}</strong>
                                    @if($cl->gv_name) · GV: {{ $cl->gv_name }} @endif
                                    @if($cl->phong) · Phòng: {{ $cl->phong }} @endif
                                </p>
                            @endforeach
                        </div>
                    @endforeach
                @endif

                <div style="text-align:center;margin:28px 0 22px;">
                    <a href="{{ ($portalUrl ?? '#') . $hvBase }}" class="cta">Vào học ngay</a>
                </div>

                <div class="support">
                    <strong style="color:#111827">Cần hỗ trợ?</strong><br>
                    @if($contactEmail ?? false)Email: {{ $contactEmail }}<br>@endif
                    @if($contactPhone ?? false)Hotline: {{ $contactPhone }}<br>@endif
                    @if($contactAddress ?? false){{ $contactAddress }}@endif
                </div>
            </div>

            <div class="footer">
                © {{ date('Y') }} {{ $centerName ?? 'Trung tâm Đào tạo' }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>

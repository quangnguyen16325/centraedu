<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { margin: 0; padding: 0; background: #eef2f7; color: #111827; font-family: Arial, Helvetica, sans-serif; }
        table { border-collapse: collapse; }
        .wrap { width: 100%; background: #eef2f7; padding: 28px 12px; }
        .container { width: 100%; max-width: 680px; margin: 0 auto; background: #ffffff; border-radius: 18px; overflow: hidden; box-shadow: 0 18px 45px rgba(15, 23, 42, .12); }
        .header { background: {{ $primaryColor ?? '#0D1B3D' }}; padding: 30px 34px; color: #ffffff; }
        .brand { font-size: 13px; line-height: 18px; color: rgba(255,255,255,.82); margin: 0 0 8px; }
        .title { font-size: 26px; line-height: 34px; font-weight: 800; margin: 0; }
        .subtitle { font-size: 14px; line-height: 22px; color: rgba(255,255,255,.86); margin: 8px 0 0; }
        .content { padding: 32px 34px 26px; }
        .text { font-size: 15px; line-height: 24px; color: #4b5563; margin: 0 0 18px; }
        .credential { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px; padding: 20px; margin: 22px 0; }
        .credential-title { color: #1d4ed8; font-size: 12px; line-height: 18px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; margin: 0 0 14px; }
        .info td { padding: 9px 0; font-size: 14px; line-height: 21px; vertical-align: top; }
        .label { width: 120px; color: #64748b; }
        .value { color: #111827; font-weight: 800; }
        .password { display: inline-block; background: #ffffff; border: 1px solid #93c5fd; border-radius: 9px; padding: 8px 12px; color: #1d4ed8; font-family: Consolas, Monaco, monospace; font-size: 16px; letter-spacing: 1px; }
        .otp { display: inline-block; background: #ffffff; border: 1px solid #f59e0b; border-radius: 9px; padding: 8px 12px; color: #92400e; font-family: Consolas, Monaco, monospace; font-size: 18px; letter-spacing: 4px; }
        .notice { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 12px; padding: 13px 15px; color: #9a3412; font-size: 13px; line-height: 21px; margin-top: 14px; }
        .panel { border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; margin: 22px 0; }
        .panel-title { background: #f8fafc; padding: 14px 18px; color: #475569; font-size: 12px; line-height: 18px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; }
        .items td { padding: 13px 18px; border-top: 1px solid #eef2f7; color: #1f2937; font-size: 14px; line-height: 21px; }
        .money { text-align: right; font-weight: 700; white-space: nowrap; }
        .total td { background: #f8fafc; font-size: 16px; font-weight: 800; }
        .total .money { color: {{ $primaryColor ?? '#0D1B3D' }}; }
        .cta { display: inline-block; background: {{ $primaryColor ?? '#0D1B3D' }}; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 14px; font-weight: 800; }
        .footer { padding: 22px 34px 28px; background: #0f172a; color: #94a3b8; text-align: center; font-size: 12px; line-height: 20px; }
        @media only screen and (max-width: 600px) {
            .header, .content, .footer { padding-left: 22px !important; padding-right: 22px !important; }
            .label, .value { display: block; width: 100% !important; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="container">
            <div class="header">
                <p class="brand">{{ $centerName ?? 'Trung tâm Đào tạo' }}</p>
                <h1 class="title">Tài khoản học viên đã sẵn sàng</h1>
                <p class="subtitle">Bạn có thể đăng nhập để bắt đầu học và theo dõi các khóa học đã đăng ký.</p>
            </div>

            <div class="content">
                <p class="text">Xin chào <strong>{{ $leadName }}</strong>,</p>
                <p class="text">Cảm ơn bạn đã đăng ký khóa học tại <strong>{{ $centerName }}</strong>. Dưới đây là thông tin đăng nhập dành cho tài khoản của bạn.</p>
                @if($items && $items->count())
                <p class="text">Khóa học <strong>{{ $items->pluck('ten_khoa_hoc')->implode(', ') }}</strong> đã được thêm vào tài khoản của bạn. Mật khẩu đăng nhập mới là: <strong>{{ $password }}</strong>.</p>
                @endif

                <div class="credential">
                    <p class="credential-title">Thông tin đăng nhập</p>
                    <table class="info" width="100%">
                        <tr>
                            <td class="label">Email</td>
                            <td class="value">{{ $email }}</td>
                        </tr>
                        <tr>
                            <td class="label">Mật khẩu</td>
                            <td class="value"><span class="password">{{ $password }}</span></td>
                        </tr>
                        <tr>
                            <td class="label">Mã OTP</td>
                            <td class="value"><span class="otp">{{ $otp }}</span></td>
                        </tr>
                    </table>
                    <div class="notice">Sau khi đăng nhập bằng mật khẩu tạm, hệ thống sẽ yêu cầu nhập OTP và đổi mật khẩu chính thức trước khi vào không gian học tập.</div>
                </div>

                @if($order)
                <div class="panel">
                    <div class="panel-title">Đơn hàng {{ $order->order_code }}</div>
                    @php
                        $discountAmount = (float)($order->discount_amount ?? $order->giam_gia ?? 0);
                    @endphp
                    @if($items && $items->count())
                    <table class="items" width="100%">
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
                    </table>
                    @endif
                </div>
                @endif

                <div style="text-align:center;margin:28px 0 22px;">
                    <a href="{{ $loginUrl }}" class="cta">Đăng nhập ngay</a>
                </div>

                <p class="text" style="text-align:center;color:#64748b;font-size:13px;margin-bottom:0;">
                    @if($contactEmail)Email hỗ trợ: {{ $contactEmail }}@endif
                    @if($contactPhone) · Hotline: {{ $contactPhone }}@endif
                </p>
            </div>

            <div class="footer">
                © {{ date('Y') }} {{ $centerName }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>

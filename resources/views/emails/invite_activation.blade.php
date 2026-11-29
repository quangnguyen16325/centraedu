<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kích hoạt tài khoản</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9; padding:40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                    {{-- Header --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); padding:32px 40px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0; font-size:22px; font-weight:600;">🎓 {{ $schoolName }}</h1>
                            <p style="color:rgba(255,255,255,0.85); margin:8px 0 0; font-size:14px;">Hệ thống quản lý đào tạo</p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:36px 40px;">
                            <p style="font-size:16px; color:#1e293b; margin:0 0 8px;">Xin chào <strong>{{ $studentName }}</strong>,</p>
                            <p style="font-size:14px; color:#475569; line-height:1.7; margin:0 0 24px;">
                                Bạn đã được mời tham gia hệ thống đào tạo trực tuyến. Vui lòng nhấn vào nút bên dưới để kích hoạt tài khoản và thiết lập mật khẩu đăng nhập.
                            </p>

                            {{-- CTA Button --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center" style="padding:8px 0 24px;">
                                        <a href="{{ $activationUrl }}"
                                           style="display:inline-block; background:linear-gradient(135deg,#2563eb,#1d4ed8); color:#ffffff; text-decoration:none; padding:14px 36px; border-radius:8px; font-size:15px; font-weight:600; letter-spacing:0.3px;">
                                            ✉️ Kích hoạt tài khoản
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size:13px; color:#64748b; line-height:1.6; margin:0 0 16px;">
                                Nếu nút không hoạt động, bạn có thể sao chép đường dẫn bên dưới và dán vào trình duyệt:
                            </p>
                            <p style="font-size:12px; color:#3b82f6; word-break:break-all; background:#f1f5f9; padding:12px; border-radius:6px; margin:0 0 24px;">
                                {{ $activationUrl }}
                            </p>

                            <hr style="border:none; border-top:1px solid #e2e8f0; margin:24px 0;">

                            <p style="font-size:13px; color:#94a3b8; line-height:1.5; margin:0;">
                                ⏰ Link kích hoạt có hiệu lực trong <strong>7 ngày</strong> kể từ khi nhận email này.<br>
                                🔒 Nếu bạn không yêu cầu tạo tài khoản, vui lòng bỏ qua email này.<br>
                                📧 Mọi thắc mắc xin liên hệ bộ phận quản trị hệ thống.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#f8fafc; padding:20px 40px; text-align:center; border-top:1px solid #e2e8f0;">
                            <p style="font-size:12px; color:#94a3b8; margin:0;">
                                © {{ date('Y') }} {{ $schoolName }}. Email tự động, vui lòng không trả lời.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

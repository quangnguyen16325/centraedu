<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mã OTP đặt lại mật khẩu</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9; padding:40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); padding:32px 40px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0; font-size:22px; font-weight:600;">🎓 {{ $appName }}</h1>
                            <p style="color:rgba(255,255,255,0.85); margin:8px 0 0; font-size:14px;">Yêu cầu đặt lại mật khẩu</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:36px 40px;">
                            <p style="font-size:16px; color:#1e293b; margin:0 0 8px;">Xin chào <strong>{{ $userName }}</strong>,</p>
                            <p style="font-size:14px; color:#475569; line-height:1.7; margin:0 0 24px;">
                                Bạn vừa gửi yêu cầu đặt lại mật khẩu cho tài khoản trên ứng dụng {{ $appName }}. Vui lòng sử dụng mã OTP dưới đây để hoàn tất quy trình đặt lại mật khẩu:
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center" style="padding:12px 0 28px;">
                                        <div style="display:inline-block; background:#f1f5f9; border:2px dashed #2563eb; border-radius:12px; padding:16px 36px; text-align:center;">
                                            <span style="font-size:32px; font-weight:700; letter-spacing:8px; color:#1e40af; font-family:monospace;">{{ $otp }}</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <hr style="border:none; border-top:1px solid #e2e8f0; margin:24px 0;">

                            <p style="font-size:13px; color:#94a3b8; line-height:1.6; margin:0;">
                                ⏰ Mã OTP này có hiệu lực trong <strong>15 phút</strong>.<br>
                                🔒 Nếu bạn không thực hiện yêu cầu này, tuyệt đối không chia sẻ mã OTP với bất kỳ ai để bảo vệ tài khoản.<br>
                                📧 Mọi thắc mắc xin liên hệ bộ phận hỗ trợ kỹ thuật.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color:#f8fafc; padding:20px 40px; text-align:center; border-top:1px solid #e2e8f0;">
                            <p style="font-size:12px; color:#94a3b8; margin:0;">
                                © {{ date('Y') }} {{ $appName }}. Email tự động, vui lòng không trả lời.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

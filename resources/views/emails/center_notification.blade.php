<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:40px 20px">
    <tr><td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08)">
            {{-- Header --}}
            <tr><td style="background:linear-gradient(135deg,#3b82f6,#2563eb);padding:28px 32px;text-align:center">
                <h1 style="color:#fff;margin:0;font-size:20px;font-weight:700">📢 Thông báo từ Trung tâm Đào tạo</h1>
            </td></tr>
            {{-- Body --}}
            <tr><td style="padding:32px">
                <h2 style="color:#1e293b;font-size:18px;margin:0 0 16px;font-weight:600">{{ $notifTitle }}</h2>
                <div style="color:#475569;font-size:14px;line-height:1.7;white-space:pre-line">{{ $notifContent }}</div>
            </td></tr>
            {{-- Footer --}}
            <tr><td style="background:#f8fafc;padding:20px 32px;border-top:1px solid #e2e8f0;text-align:center">
                <p style="color:#94a3b8;font-size:11px;margin:0">
                    Email này được gửi tự động từ Hệ thống Quản lý Đào tạo.<br>
                    Vui lòng không trả lời email này.
                </p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>

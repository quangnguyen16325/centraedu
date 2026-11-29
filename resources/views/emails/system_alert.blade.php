<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px">
    <tr><td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0">
            <tr><td style="background:{{ $isIncident ? '#b91c1c' : '#047857' }};padding:20px 28px">
                <h1 style="color:#fff;margin:0;font-size:18px;font-weight:700">{{ $heading }}</h1>
            </td></tr>
            <tr><td style="padding:24px 28px;color:#334155;font-size:14px;line-height:1.6">
                <ul style="margin:0;padding-left:20px">
                    @foreach ($lines as $line)
                        <li style="margin-bottom:6px">{{ $line }}</li>
                    @endforeach
                </ul>
            </td></tr>
            <tr><td style="background:#f8fafc;padding:14px 28px;border-top:1px solid #e2e8f0">
                <p style="color:#94a3b8;font-size:11px;margin:0">Email tự động từ lệnh kiểm tra hệ thống chạy mỗi phút.</p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>

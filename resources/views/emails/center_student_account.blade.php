<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin tài khoản học tập</title>
</head>
<body style="margin:0;padding:20px 24px;background:#ffffff;color:#222222;font-family:'Times New Roman',Times,serif;font-size:16px;line-height:1.55;">
    @php
        $appButtonStyle = 'display:inline-block;margin:0 8px 8px 0;padding:9px 16px;border:1px solid #222222;border-radius:8px;color:#222222;text-decoration:none;font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:bold;';
    @endphp
    <div style="max-width:760px;">
        <p style="margin:0 0 18px;font-size:19px;font-weight:bold;">THÔNG TIN TÀI KHOẢN HỌC TẬP</p>
        <p>Xin chào {{ $studentLabel }},</p>
        <p>Phòng Đào tạo Kotora chân thành cảm ơn bạn đã tin tưởng và lựa chọn học tập cùng Kotora.</p>
        <p>Trong suốt quá trình học tập, Kotora sẽ luôn đồng hành và hỗ trợ để bạn có trải nghiệm học tập tốt nhất, đạt được mục tiêu đã đề ra.</p>
        <p>Phòng Đào tạo xin gửi bạn thông tin đăng nhập hệ thống học tập như sau:</p>
        <p style="margin:0 0 8px;"><strong>Tên đăng nhập:</strong> {{ $username }}</p>
        <p style="margin:0 0 20px;"><strong>Mật khẩu:</strong> mật khẩu bạn đã tạo khi đăng ký</p>

        <p style="margin:0 0 24px;">
            <a href="{{ $loginUrl }}" style="display:inline-block;padding:11px 26px;background:#8b1e28;border-radius:8px;color:#ffffff;text-decoration:none;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;">Đăng nhập trên web</a>
        </p>
        <p style="margin:0 0 6px;font-size:14px;color:#555555;">Nếu nút không hoạt động, bạn vui lòng truy cập: <a href="{{ $loginUrl }}" style="color:#8b1e28;">{{ $loginUrl }}</a></p>

        <p style="margin:20px 0 10px;">Hoặc tải ứng dụng <strong>Kotora</strong> để học mọi lúc mọi nơi:</p>
        <p style="margin:0 0 20px;">
            @if('' !== $appIosUrl)
                <a href="{{ $appIosUrl }}" style="{{ $appButtonStyle }}">Kotora trên App Store</a>
            @else
                <span style="{{ $appButtonStyle }}">Kotora trên App Store</span>
            @endif
            @if('' !== $appAndroidUrl)
                <a href="{{ $appAndroidUrl }}" style="{{ $appButtonStyle }}">Kotora trên Google Play</a>
            @else
                <span style="{{ $appButtonStyle }}">Kotora trên Google Play</span>
            @endif
        </p>

        <p>Nếu cần hỗ trợ, bạn vui lòng liên hệ Phòng Đào tạo qua email <a href="mailto:support@kotora.edu.vn" style="color:#8b1e28;">support@kotora.edu.vn</a>.</p>
        <p>Chúc bạn có một khóa học thật hiệu quả và bổ ích cùng Kotora!</p>
        <p style="margin-top:24px;">Trân trọng,<br><strong>PHÒNG ĐÀO TẠO TIẾNG NHẬT KOTORA</strong></p>
    </div>
</body>
</html>

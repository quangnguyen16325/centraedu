<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo giảng viên nghỉ dạy</title>
</head>
<body style="margin:0;padding:20px 24px;background:#ffffff;color:#222222;font-family:'Times New Roman',Times,serif;font-size:16px;line-height:1.55;">
    <div style="max-width:760px;">
        @if('student' === $recipientRole)
            <p style="margin:0 0 18px;font-size:19px;font-weight:bold;">THÔNG BÁO BUỔI HỌC TẠM NGHỈ</p>
            <p>Gửi: Học viên,</p>
            <p>Phòng Đào tạo Kotora thông báo buổi học của lớp tạm nghỉ theo đơn báo nghỉ của giảng viên đã được phê duyệt. Thông tin cụ thể như sau:</p>
        @else
            <p style="margin:0 0 18px;font-size:19px;font-weight:bold;">THÔNG BÁO PHÊ DUYỆT ĐƠN BÁO NGHỈ DẠY</p>
            <p>Kính gửi Giảng viên {{ $teacherCode ? $teacherCode . ' - ' : '' }}{{ $teacherName }},</p>
        @endif

        @if('student' === $recipientRole)
            <p style="margin:0 0 8px;"><strong>Giảng viên:</strong> {{ $teacherCode ? $teacherCode . ' - ' : '' }}{{ $teacherName }}</p>
        @endif
        <p style="margin:0 0 8px;"><strong>Lớp:</strong> {{ $classLabel }}</p>
        <p style="margin:0 0 8px;"><strong>Thời gian nghỉ:</strong> {{ $leaveDateLabel }}, {{ $timeLabel }}</p>
        <p style="margin:0 0 20px;"><strong>Lý do nghỉ:</strong> {{ $reason }}</p>

        @if('student' === $recipientRole)
            <p>Lịch dạy bù sẽ được giảng viên thông báo sau. Kính mong học viên theo dõi thông tin để sắp xếp việc học.</p>
        @else
            <p>Kính đề nghị giáo viên thông báo lịch dạy bù cho học viên sau khi thống nhất.</p>
        @endif
        <p style="margin-top:24px;">Trân trọng,<br><strong>Phòng Đào tạo Kotora</strong></p>
        <p style="margin-top:24px;color:#555555;font-size:13px;">Mọi thắc mắc, vui lòng liên hệ <a href="mailto:support@kotora.edu.vn">support@kotora.edu.vn</a>.</p>
    </div>
</body>
</html>

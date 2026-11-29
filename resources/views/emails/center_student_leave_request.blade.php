<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ 'teacher' === $recipientRole ? 'Thông báo học viên nghỉ học' : 'Thông báo phê duyệt đơn nghỉ học' }}</title>
</head>
<body style="margin:0;padding:20px 24px;background:#ffffff;color:#222222;font-family:'Times New Roman',Times,serif;font-size:16px;line-height:1.55;">
    <div style="max-width:760px;">
        @if('teacher' === $recipientRole)
            <p style="margin:0 0 18px;font-size:19px;font-weight:bold;">THÔNG BÁO HỌC VIÊN NGHỈ HỌC</p>
            <p>Kính gửi Giáo viên,</p>
            <p>Hệ thống ghi nhận thông tin học viên nghỉ học như sau:</p>
        @else
            <p style="margin:0 0 18px;font-size:19px;font-weight:bold;">THÔNG BÁO PHÊ DUYỆT ĐƠN NGHỈ HỌC</p>
            <p>Gửi: Học viên {{ $studentLabel }},</p>
            @if($autoApproved)
                <p>Đơn xin nghỉ học của bạn đã được phê duyệt tự động theo định mức của lớp. Thông tin cụ thể như sau:</p>
            @else
                <p>Đơn xin nghỉ học của bạn đã được Phòng Đào tạo phê duyệt. Thông tin cụ thể như sau:</p>
            @endif
        @endif

        <p style="margin:0 0 8px;"><strong>Họ và tên học viên:</strong> {{ $studentLabel }}</p>
        <p style="margin:0 0 8px;"><strong>Lớp:</strong> {{ $classLabel }}</p>
        <p style="margin:0 0 8px;"><strong>Thời gian nghỉ:</strong> {{ $leaveDateLabel }}, {{ $timeLabel }}</p>
        <p style="margin:0 0 20px;"><strong>Lý do nghỉ:</strong> {{ $reason }}</p>

        @if('teacher' === $recipientRole)
            <p>Thông tin nghỉ học đã được ghi nhận trên hệ thống. Kính mong giáo viên nắm thông tin để phối hợp theo dõi tình hình học tập của học viên.</p>
        @else
            <p>Thông tin nghỉ học đã được ghi nhận trên hệ thống để giáo viên phụ trách theo dõi.</p>
        @endif
        <p style="margin-top:24px;">Trân trọng,<br><strong>Phòng Đào tạo Kotora</strong></p>
    </div>
</body>
</html>

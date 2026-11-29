<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:'Inter',Arial,sans-serif; background:#f8fafc; margin:0; padding:0">
<div style="max-width:560px; margin:40px auto; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08)">
  <div style="background:linear-gradient(135deg,#ef4444,#dc2626); padding:32px; text-align:center">
    <div style="font-size:48px">❌</div>
    <h2 style="color:#fff; margin:12px 0 0">Ảnh đại diện bị từ chối</h2>
  </div>
  <div style="padding:32px">
    <p style="font-size:15px; color:#334155; line-height:1.7">
      Xin chào <strong>{{ $name }}</strong>,
    </p>
    <p style="font-size:15px; color:#334155; line-height:1.7">
      Ảnh đại diện bạn gửi đã bị <strong style="color:#dc2626">từ chối</strong>.
    </p>
    <div style="background:#fef2f2; border-left:4px solid #ef4444; padding:16px; border-radius:0 8px 8px 0; margin:16px 0">
      <strong style="color:#991b1b; font-size:13px">Lý do:</strong>
      <p style="color:#991b1b; margin:4px 0 0; font-size:14px">{{ $reason }}</p>
    </div>
    <p style="font-size:15px; color:#334155; line-height:1.7">
      Vui lòng tải lên ảnh đại diện mới phù hợp hơn (ảnh chân dung, rõ mặt).
    </p>
    <p style="font-size:13px; color:#94a3b8; margin-top:24px; border-top:1px solid #e2e8f0; padding-top:16px">
      Đây là email tự động từ hệ thống quản lý đào tạo. Vui lòng không phản hồi email này.
    </p>
  </div>
</div>
</body>
</html>

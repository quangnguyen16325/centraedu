<b>Phòng Tổ chức - Hành chính kính chuyển công văn mới:</b><br><b>Số hiệu:</b> {{ $docDetail->index }}<br><b>Nội dung:</b> {{ $docDetail->abstract }}<br>
<b>Ngày ban hành:</b> {{ $docDetail->release_date }}<br><b>Link công văn:</b> <a href={{ route('accessfromemail',$docDetail->id)  }}>link xem</a>
<br><b>Người gửi:</b> {{ Auth::user()->lastname . " " . Auth::user()->firstname }}<br><br>
Trân trọng.<br>
Để truy cập hệ thống, vui lòng thực hiện theo hướng dẫn:<br>
<ul><li>Đăng nhập bằng tài khoản: @vku.udn.vn</li>
  <li>Sau khi xem Công văn, Lãnh đạo đơn vị có thể <b>1. chuyển Công văn</b> hoặc <b>2. Giao công việc</b> cho CBVC đơn vị mình và quản lý quá trình xử lý công việc</li>
</ul><br><i> Đây là email tự động, vui lòng không phản hồi lại email này.</i>

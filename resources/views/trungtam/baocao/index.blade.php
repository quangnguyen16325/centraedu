@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.bc-header{background:linear-gradient(135deg,#0f172a,#334155);border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:20px}
.bc-tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:20px}
.bc-tab{padding:6px 14px;border-radius:20px;font-size:11px;font-weight:600;border:1px solid #e2e8f0;text-decoration:none;color:#64748b;background:#fff;transition:all .15s}
.bc-tab:hover,.bc-tab.active{background:#0f172a;color:#fff;border-color:#0f172a}
.bc-panel{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px}
.bc-table{width:100%;border-collapse:collapse;font-size:12px}
.bc-table th{text-align:left;padding:8px;font-size:10px;color:#64748b;text-transform:uppercase;border-bottom:2px solid #f1f5f9;font-weight:600}
.bc-table td{padding:8px;border-bottom:1px solid #f1f5f9;color:#334155}
.bc-table tr:hover td{background:#f8fafc}
.bc-empty{text-align:center;padding:40px;color:#94a3b8;font-size:13px}
.bc-stats{display:flex;gap:12px;margin-bottom:16px;flex-wrap:wrap}
.bc-stat{flex:1;min-width:100px;background:#f8fafc;border-radius:10px;padding:12px;text-align:center}
.bc-num{font-size:22px;font-weight:800;line-height:1}.bc-lbl{font-size:9px;color:#94a3b8;margin-top:3px;text-transform:uppercase}
</style>
<div class="col-md-12">
<div class="bc-header">
    <h3 style="margin:0 0 4px;font-weight:700"><i class="fa fa-line-chart"></i> Báo cáo thống kê</h3>
    <p style="margin:0;opacity:.6;font-size:13px">Tổng hợp dữ liệu hoạt động trung tâm đào tạo</p>
</div>
<div class="bc-tabs">
    <a href="?tab=" class="bc-tab {{ !request('tab') ? 'active' : '' }}">📊 Tổng quan</a>
    <a href="?tab=ls_hoc" class="bc-tab {{ request('tab')=='ls_hoc' ? 'active' : '' }}">LS học TT</a>
    <a href="?tab=tt_buoihoc" class="bc-tab {{ request('tab')=='tt_buoihoc' ? 'active' : '' }}">TT buổi học</a>
    <a href="?tab=ls_day" class="bc-tab {{ request('tab')=='ls_day' ? 'active' : '' }}">LS dạy GV</a>
    <a href="?tab=tg_day" class="bc-tab {{ request('tab')=='tg_day' ? 'active' : '' }}">TG giảng dạy</a>
    <a href="?tab=tg_day_lop" class="bc-tab {{ request('tab')=='tg_day_lop' ? 'active' : '' }}">TL theo lớp</a>
    <a href="?tab=tt_hoctap" class="bc-tab {{ request('tab')=='tt_hoctap' ? 'active' : '' }}">Tình trạng HV</a>
    <a href="?tab=kq_hoctap" class="bc-tab {{ request('tab')=='kq_hoctap' ? 'active' : '' }}">KQ học tập</a>
    <a href="?tab=td_hoctap" class="bc-tab {{ request('tab')=='td_hoctap' ? 'active' : '' }}">Tiến độ HV</a>
    <a href="?tab=ls_hoctap" class="bc-tab {{ request('tab')=='ls_hoctap' ? 'active' : '' }}">LS HV</a>
    <a href="?tab=kq_khaosat" class="bc-tab {{ request('tab')=='kq_khaosat' ? 'active' : '' }}">KQ khảo sát</a>
    <a href="?tab=taikhoan" class="bc-tab {{ request('tab')=='taikhoan' ? 'active' : '' }}">Tài khoản</a>
    <a href="?tab=kq_baitap" class="bc-tab {{ request('tab')=='kq_baitap' ? 'active' : '' }}">BC bài tập</a>
    <a href="?tab=chamcong" class="bc-tab {{ request('tab')=='chamcong' ? 'active' : '' }}">Chấm công GV</a>
    <a href="?tab=dangky" class="bc-tab {{ request('tab')=='dangky' ? 'active' : '' }}">BC đăng ký</a>
</div>
<div class="bc-panel">
@if(!request('tab') || request('tab')=='')
{{-- TỔNG QUAN --}}
<h5 style="margin-top:0;font-weight:700">📊 Tổng quan thống kê</h5>
<div class="bc-stats">
    <div class="bc-stat"><div class="bc-num" style="color:#7c3aed">{{ $data['programs'] }}</div><div class="bc-lbl">Chương trình</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#2563eb">{{ $data['classes'] }}</div><div class="bc-lbl">Lớp học</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#059669">{{ $data['students'] }}</div><div class="bc-lbl">Học viên</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#d97706">{{ $data['teachers'] }}</div><div class="bc-lbl">Giảng viên</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#dc2626">{{ $data['schedules'] }}</div><div class="bc-lbl">Buổi dạy</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#0ea5e9">{{ $data['late_total'] }}</div><div class="bc-lbl">Vào muộn</div></div>
</div>
@elseif(request('tab')=='ls_hoc')
<h5 style="margin-top:0;font-weight:700">📅 Lịch sử học lớp trực tuyến</h5>
@if($data['ls_hoc']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Lớp</th><th>MSSV</th><th>Ngày</th></tr></thead><tbody>
@foreach($data['ls_hoc'] as $r)<tr><td>{{ $r->ten_lop }}</td><td><code>{{ $r->masv }}</code></td><td>{{ $r->created_at ? \Carbon\Carbon::parse($r->created_at)->format('d/m/Y') : '—' }}</td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='tt_buoihoc')
<h5 style="margin-top:0;font-weight:700">📡 Trạng thái buổi học trực tuyến</h5>
@if($data['tt_buoihoc']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Lớp</th><th>Ngày</th><th>Giờ</th><th>GV</th><th>Trạng thái</th></tr></thead><tbody>
@foreach($data['tt_buoihoc'] as $r)<tr><td>{{ $r->ten_lop }}</td><td>{{ \Carbon\Carbon::parse($r->ngay)->format('d/m') }}</td><td>{{ $r->gio_bat_dau ? substr($r->gio_bat_dau,0,5) : '—' }}</td><td>{{ $r->email_gv ?? '—' }}</td><td><span style="padding:2px 8px;border-radius:8px;font-size:10px;font-weight:600;{{ $r->trang_thai=='completed' ? 'background:#d1fae5;color:#059669' : 'background:#fef3c7;color:#92400e' }}">{{ $r->trang_thai }}</span></td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='ls_day')
<h5 style="margin-top:0;font-weight:700">👨‍🏫 Lịch sử dạy trực tuyến của GV</h5>
@if($data['ls_day']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Giảng viên</th><th>Lớp</th><th>Ngày</th><th>Trạng thái</th></tr></thead><tbody>
@foreach($data['ls_day'] as $r)<tr><td>{{ $r->email_gv }}</td><td>{{ $r->ten_lop }}</td><td>{{ \Carbon\Carbon::parse($r->ngay)->format('d/m') }}</td><td>{{ $r->trang_thai }}</td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='tg_day')
<h5 style="margin-top:0;font-weight:700">⏱️ Tổng thời gian giảng dạy của GV</h5>
@if($data['tg_day']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Giảng viên</th><th>Số buổi</th><th>Đã hoàn thành</th></tr></thead><tbody>
@foreach($data['tg_day'] as $r)<tr><td>{{ $r->email_gv }}</td><td><strong>{{ $r->so_buoi }}</strong></td><td style="color:#059669;font-weight:600">{{ $r->hoan_thanh }}</td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='tg_day_lop')
<h5 style="margin-top:0;font-weight:700">📚 Thời lượng GV theo mỗi lớp</h5>
@if($data['tg_day_lop']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Giảng viên</th><th>Lớp</th><th>Số buổi</th></tr></thead><tbody>
@foreach($data['tg_day_lop'] as $r)<tr><td>{{ $r->email_gv }}</td><td>{{ $r->ten_lop }}</td><td><strong>{{ $r->so_buoi }}</strong></td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='tt_hoctap')
<h5 style="margin-top:0;font-weight:700">📈 Tình trạng học tập của HV</h5>
<div class="bc-stats">
    <div class="bc-stat"><div class="bc-num" style="color:#059669">{{ $data['hv_active'] }}</div><div class="bc-lbl">Đang học</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#f59e0b">{{ $data['hv_reserve'] }}</div><div class="bc-lbl">Bảo lưu</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#ef4444">{{ $data['hv_late'] }}</div><div class="bc-lbl">Vào muộn</div></div>
</div>
@elseif(request('tab')=='kq_hoctap')
<h5 style="margin-top:0;font-weight:700">🏆 Kết quả học tập của HV</h5>
<div class="bc-stats">
    <div class="bc-stat"><div class="bc-num" style="color:#7c3aed">{{ $data['quiz_total'] }}</div><div class="bc-lbl">Quiz đã nộp</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#059669">{{ $data['exam_total'] }}</div><div class="bc-lbl">Bài thi</div></div>
</div>
@elseif(request('tab')=='td_hoctap')
<h5 style="margin-top:0;font-weight:700">📊 Tiến độ học tập của HV</h5>
@if($data['td_hoctap']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>MSSV</th><th>Số lớp</th></tr></thead><tbody>
@foreach($data['td_hoctap'] as $r)<tr><td><code>{{ $r->masv }}</code></td><td><strong>{{ $r->so_lop }}</strong></td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='ls_hoctap')
<h5 style="margin-top:0;font-weight:700">📋 Lịch sử học tập của HV</h5>
@if($data['ls_hoctap']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>MSSV</th><th>Lớp</th><th>Trạng thái</th></tr></thead><tbody>
@foreach($data['ls_hoctap'] as $r)<tr><td><code>{{ $r->masv }}</code></td><td>{{ $r->ten_lop }}</td><td><span style="padding:2px 8px;border-radius:8px;font-size:10px;font-weight:600;background:#dbeafe;color:#2563eb">{{ $r->trang_thai == 0 ? 'Đang học' : 'Hoàn thành' }}</span></td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='kq_khaosat')
<h5 style="margin-top:0;font-weight:700">📝 Kết quả khảo sát chương trình</h5>
<div class="bc-stats">
    <div class="bc-stat"><div class="bc-num" style="color:#0ea5e9">{{ $data['survey_count'] }}</div><div class="bc-lbl">Khảo sát</div></div>
</div>
@elseif(request('tab')=='taikhoan')
<h5 style="margin-top:0;font-weight:700">👤 Tài khoản người dùng</h5>
<div class="bc-stats">
    <div class="bc-stat"><div class="bc-num" style="color:#059669">{{ $data['students'] }}</div><div class="bc-lbl">Học viên</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#2563eb">{{ $data['teachers'] }}</div><div class="bc-lbl">Giảng viên</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#8b5cf6">{{ $data['phong_dt'] }}</div><div class="bc-lbl">Phòng ĐT</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#dc2626">{{ $data['doanh_nghiep'] }}</div><div class="bc-lbl">Doanh nghiệp</div></div>
</div>
@elseif(request('tab')=='kq_baitap')
<h5 style="margin-top:0;font-weight:700">📝 Báo cáo kết quả bài tập</h5>
<div class="bc-stats">
    <div class="bc-stat"><div class="bc-num" style="color:#7c3aed">{{ $data['bt_total'] }}</div><div class="bc-lbl">Bài tập</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#059669">{{ $data['bt_nop'] }}</div><div class="bc-lbl">Bài nộp</div></div>
    <div class="bc-stat"><div class="bc-num" style="color:#f59e0b">{{ $data['bt_cham'] }}</div><div class="bc-lbl">Đã chấm</div></div>
</div>
@elseif(request('tab')=='chamcong')
<h5 style="margin-top:0;font-weight:700">⏰ Chấm công giảng viên</h5>
@if($data['chamcong']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Giảng viên</th><th>Tổng buổi</th><th>Hoàn thành</th><th>Tỷ lệ</th></tr></thead><tbody>
@foreach($data['chamcong'] as $r)<tr><td>{{ $r->email_gv }}</td><td>{{ $r->tong }}</td><td style="color:#059669;font-weight:600">{{ $r->hoan_thanh }}</td><td>{{ $r->tong > 0 ? round($r->hoan_thanh/$r->tong*100) : 0 }}%</td></tr>@endforeach
</tbody></table>@endif
@elseif(request('tab')=='dangky')
<h5 style="margin-top:0;font-weight:700">📈 Báo cáo đăng ký</h5>
@if($data['dangky']->isEmpty())<div class="bc-empty">Chưa có dữ liệu</div>
@else<table class="bc-table"><thead><tr><th>Lớp</th><th>Số HV đăng ký</th></tr></thead><tbody>
@foreach($data['dangky'] as $r)<tr><td>{{ $r->ten_lop }}</td><td><strong style="color:#2563eb">{{ $r->so_hv }}</strong></td></tr>@endforeach
</tbody></table>@endif
@endif
</div></div>
@endsection

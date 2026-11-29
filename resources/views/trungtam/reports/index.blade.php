@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.rp-header{background:linear-gradient(135deg,#0ea5e9,#0369a1);border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:24px}
.rp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:24px}
.rp-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px}
.rp-card h5{margin:0 0 12px;font-size:14px;font-weight:700;color:#1e293b}
.rp-bar{display:flex;align-items:center;gap:8px;margin-bottom:6px;font-size:12px;color:#475569}
.rp-bar-fill{height:8px;border-radius:4px;flex:1;background:#f1f5f9;overflow:hidden}
.rp-bar-fill span{display:block;height:100%;border-radius:4px;transition:width .5s}
.rp-table{width:100%;border-collapse:collapse;font-size:12px;margin-top:8px}
.rp-table th{text-align:left;padding:6px 8px;font-size:10px;color:#64748b;text-transform:uppercase;border-bottom:2px solid #f1f5f9;font-weight:600}
.rp-table td{padding:6px 8px;border-bottom:1px solid #f1f5f9;color:#334155}
.rp-num{font-size:28px;font-weight:800;line-height:1}
</style>
<div class="col-md-12">
<div class="rp-header">
    <h3 style="margin:0 0 4px;font-weight:700"><i class="fa fa-bar-chart"></i> Báo cáo tổng hợp</h3>
    <p style="margin:0;opacity:.75;font-size:13px">Thống kê toàn diện hoạt động trung tâm đào tạo</p>
</div>

<div class="rp-grid">
    {{-- Tài nguyên đào tạo --}}
    <div class="rp-card">
        <h5>📦 Tài nguyên đào tạo</h5>
        @foreach([['Bài giảng Video', $rp['bg_video'], '#ef4444'], ['Bài giảng Audio', $rp['bg_audio'], '#3b82f6'], ['SCORM', $rp['bg_scorm'], '#22c55e'], ['xAPI', $rp['bg_xapi'], '#8b5cf6']] as $item)
        <div class="rp-bar"><span style="min-width:80px">{{ $item[0] }}</span><div class="rp-bar-fill"><span style="width:{{ $rp['bg_total'] > 0 ? ($item[1]/$rp['bg_total']*100) : 0 }}%;background:{{ $item[2] }}"></span></div><strong>{{ $item[1] }}</strong></div>
        @endforeach
        <div style="margin-top:12px;display:flex;gap:16px;font-size:12px;color:#94a3b8">
            <span>📄 {{ $rp['tailieu'] }} tài liệu</span>
            <span>❓ {{ $rp['faq'] }} FAQ</span>
            <span>📋 {{ $rp['survey'] }} khảo sát</span>
        </div>
    </div>

    {{-- NH Câu hỏi --}}
    <div class="rp-card">
        <h5>❓ Ngân hàng câu hỏi</h5>
        <div style="display:flex;gap:20px;margin-bottom:12px">
            <div><div class="rp-num" style="color:#3b82f6">{{ $rp['q_total'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">CÂU HỎI ĐƠN</div></div>
            <div><div class="rp-num" style="color:#8b5cf6">{{ $rp['q_groups'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">NHÓM</div></div>
        </div>
        @foreach([['Dễ', $rp['q_easy'], '#22c55e'], ['Trung bình', $rp['q_medium'], '#f59e0b'], ['Khó', $rp['q_hard'], '#ef4444']] as $item)
        <div class="rp-bar"><span style="min-width:70px">{{ $item[0] }}</span><div class="rp-bar-fill"><span style="width:{{ $rp['q_total'] > 0 ? ($item[1]/$rp['q_total']*100) : 0 }}%;background:{{ $item[2] }}"></span></div><strong>{{ $item[1] }}</strong></div>
        @endforeach
    </div>

    {{-- Vận hành --}}
    <div class="rp-card">
        <h5>⚙️ Vận hành đào tạo</h5>
        <table class="rp-table"><tbody>
            <tr><td>Lịch dạy đã lên</td><td style="text-align:right;font-weight:700">{{ $rp['schedules'] }}</td></tr>
            <tr><td>Buổi đã hoàn thành</td><td style="text-align:right;font-weight:700;color:#22c55e">{{ $rp['schedules_done'] }}</td></tr>
            <tr><td>Bài tập đã giao</td><td style="text-align:right;font-weight:700">{{ $rp['homeworks'] }}</td></tr>
            <tr><td>Lượt vào muộn (HV)</td><td style="text-align:right;font-weight:700;color:#ef4444">{{ $rp['late_hv'] }}</td></tr>
            <tr><td>Lượt vào muộn (GV)</td><td style="text-align:right;font-weight:700;color:#f59e0b">{{ $rp['late_gv'] }}</td></tr>
            <tr><td>Đơn nghỉ chờ duyệt</td><td style="text-align:right;font-weight:700;color:#0ea5e9">{{ $rp['leave_pending'] }}</td></tr>
        </tbody></table>
    </div>

    {{-- Đánh giá --}}
    <div class="rp-card">
        <h5>⭐ Đánh giá lớp trực tuyến</h5>
        <div style="display:flex;gap:16px;margin-bottom:12px">
            <div><div class="rp-num" style="color:#f59e0b">{{ $rp['avg_rating'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">TB SAO</div></div>
            <div><div class="rp-num" style="color:#6366f1">{{ $rp['total_reviews'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">ĐÁNH GIÁ</div></div>
        </div>
        <div style="font-size:12px;color:#475569">
            @for($i=5;$i>=1;$i--)
            <div class="rp-bar"><span style="min-width:30px">{{ $i }}★</span><div class="rp-bar-fill"><span style="width:{{ $rp['total_reviews'] > 0 ? ($rp['rating_'.$i]/$rp['total_reviews']*100) : 0 }}%;background:#f59e0b"></span></div><span style="font-size:11px;color:#94a3b8">{{ $rp['rating_'.$i] }}</span></div>
            @endfor
        </div>
    </div>

    {{-- Thiết bị --}}
    <div class="rp-card">
        <h5>💻 Chất lượng thiết bị</h5>
        @foreach([['Mạng tốt', $rp['net_good'], '#22c55e'], ['Mạng TB', $rp['net_avg'], '#f59e0b'], ['Mạng yếu', $rp['net_bad'], '#ef4444']] as $item)
        <div class="rp-bar"><span style="min-width:70px">{{ $item[0] }}</span><div class="rp-bar-fill"><span style="width:{{ $rp['devices'] > 0 ? ($item[1]/$rp['devices']*100) : 0 }}%;background:{{ $item[2] }}"></span></div><strong>{{ $item[1] }}</strong></div>
        @endforeach
        <div style="margin-top:12px;display:flex;gap:16px;font-size:12px;color:#94a3b8">
            <span>📷 {{ $rp['cam_yes'] }} có camera</span>
            <span>🎤 {{ $rp['mic_yes'] }} có mic</span>
        </div>
    </div>

    {{-- Chứng chỉ & Phôi --}}
    <div class="rp-card">
        <h5>🎓 Chứng chỉ & Phôi</h5>
        <div style="display:flex;gap:20px;margin-bottom:12px">
            <div><div class="rp-num" style="color:#16a34a">{{ $rp['certs'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">CHỨNG CHỈ</div></div>
            <div><div class="rp-num" style="color:#ca8a04">{{ $rp['templates'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">PHÔI</div></div>
            <div><div class="rp-num" style="color:#64748b">{{ $rp['holidays'] }}</div><div style="font-size:10px;color:#94a3b8;margin-top:2px">NGÀY NGHỈ</div></div>
        </div>
    </div>
</div>
</div>
@endsection

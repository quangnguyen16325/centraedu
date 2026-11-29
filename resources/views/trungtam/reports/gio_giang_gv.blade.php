@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<style>
.payroll-total{background:linear-gradient(135deg,#0f172a,#1e293b);border-radius:14px;padding:20px 24px;color:#fff;margin-bottom:18px;display:flex;gap:24px;align-items:center;flex-wrap:wrap}
.payroll-total .pt-item{text-align:center;flex:1;min-width:120px}
.payroll-total .pt-num{font-size:24px;font-weight:800;line-height:1.2}
.payroll-total .pt-lbl{font-size:10px;opacity:.5;text-transform:uppercase;letter-spacing:.6px;margin-top:3px}
.payroll-total .pt-money{color:#34d399}
</style>
<div class="col-md-12">
<x-center.page-header
    title="Giờ giảng & Thanh toán GV"
    description="Bảng kê giờ giảng theo tháng — phục vụ kế toán tính lương giảng viên."
    icon="fa-clock-o"
/>

<form class="rpt-filters" method="GET">
<label style="font-size:11px;font-weight:600;color:#64748b">Từ:</label>
<input type="date" name="from" value="{{ $filters['from'] ?? $from }}">
<label style="font-size:11px;font-weight:600;color:#64748b">Đến:</label>
<input type="date" name="to" value="{{ $filters['to'] ?? $to }}">
<input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="🔍 Tìm GV...">
<label style="font-size:11px;font-weight:600;color:#64748b">Đơn giá/giờ (VNĐ):</label>
<input type="number" name="rate" value="{{ $rate }}" style="width:120px" step="10000" min="0">
<button type="submit" class="rpt-btn rpt-btn-primary"><i class="fa fa-filter"></i> Lọc</button>
<a href="?from={{ $filters['from'] ?? $from }}&to={{ $filters['to'] ?? $to }}&search={{ $filters['search'] ?? '' }}&rate={{ $rate }}&export=csv" class="rpt-btn rpt-btn-excel" style="text-decoration:none"><i class="fa fa-file-excel-o"></i> Xuất CSV</a>
</form>

{{-- Summary totals --}}
<div class="payroll-total">
    <div class="pt-item"><div class="pt-num">{{ $summary['so_gv'] }}</div><div class="pt-lbl">Giảng viên</div></div>
    <div class="pt-item"><div class="pt-num">{{ $summary['tong_buoi'] }}</div><div class="pt-lbl">Tổng buổi dạy</div></div>
    <div class="pt-item"><div class="pt-num">{{ $summary['tong_gio'] }}h</div><div class="pt-lbl">Tổng giờ giảng</div></div>
    <div class="pt-item"><div class="pt-num pt-money">{{ number_format($summary['tong_tien']) }}đ</div><div class="pt-lbl">Tổng thành tiền</div></div>
</div>

{{-- Chart --}}
<div class="rpt-chart-box"><h5 style="margin:0 0 12px;font-weight:700;font-size:14px;color:#334155">📊 Giờ giảng theo GV</h5><canvas id="payrollChart" height="130"></canvas></div>

{{-- Table --}}
<div class="rpt-table-wrap">
@if($rows->isEmpty())<div class="rpt-empty"><i class="fa fa-inbox"></i>Chưa có buổi dạy nào (trạng thái "đã dạy") trong khoảng thời gian này</div>
@else
<table class="rpt-table">
<thead><tr><th>#</th><th>Giảng viên</th><th>Email</th><th>Tháng</th><th>Số buổi</th><th>Tổng giờ</th><th style="text-align:right">Đơn giá</th><th style="text-align:right">Thành tiền</th></tr></thead>
<tbody>
@foreach($rows as $i => $r)
<tr>
<td>{{ $i+1 }}</td>
<td style="font-weight:600">{{ $r->ho_ten_gv }}</td>
<td style="color:#64748b;font-size:11px">{{ $r->email_gv ?? '' }}</td>
<td><span class="rpt-badge rpt-badge-blue">{{ $r->thang }}</span></td>
<td><strong>{{ $r->so_buoi }}</strong></td>
<td><strong style="color:#2563eb">{{ $r->tong_gio }}h</strong></td>
<td style="text-align:right;color:#64748b">{{ number_format($r->don_gia) }}đ</td>
<td style="text-align:right;font-weight:700;color:#059669">{{ number_format($r->thanh_tien) }}đ</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr style="background:#f8fafc;font-weight:700">
<td colspan="4" style="text-align:right;text-transform:uppercase;letter-spacing:.5px;font-size:11px;color:#6366f1">TỔNG CỘNG</td>
<td><strong>{{ $summary['tong_buoi'] }}</strong></td>
<td><strong style="color:#2563eb">{{ $summary['tong_gio'] }}h</strong></td>
<td></td>
<td style="text-align:right;font-size:15px;color:#059669">{{ number_format($summary['tong_tien']) }}đ</td>
</tr>
</tfoot>
</table>
@endif
</div>

<div style="margin-top:12px;padding:12px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;font-size:11px;color:#92400e">
    <strong>💡 Lưu ý:</strong> Chỉ tính các buổi có trạng thái <code>đã dạy</code>. Đơn giá mặc định: 150,000 VNĐ/giờ (có thể thay đổi ở bộ lọc). Xuất CSV để gửi kế toán.
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
    var d=@json($rows);
    if(!d.length) return;
    // Group by GV
    var gvMap={};
    d.forEach(function(r){ var k=r.ho_ten_gv||r.email_gv||'—'; if(!gvMap[k])gvMap[k]=0; gvMap[k]+=r.tong_gio; });
    var labels=Object.keys(gvMap), values=Object.values(gvMap);
    new Chart(document.getElementById('payrollChart'),{
        type:'bar',
        data:{labels:labels,datasets:[{label:'Tổng giờ',data:values,backgroundColor:'rgba(37,99,235,.6)',borderColor:'#2563eb',borderWidth:1,borderRadius:6}]},
        options:{responsive:true,indexAxis:'y',plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,title:{display:true,text:'Giờ giảng',font:{size:11}},ticks:{font:{size:10}}},y:{ticks:{font:{size:10}}}}}
    });
});
</script>
@stop

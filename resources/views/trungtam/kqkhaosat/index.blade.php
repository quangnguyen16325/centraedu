@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ks-header{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:20px}
.ks-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px;margin-bottom:12px}
.ks-card-head,.ks-response-row{display:flex;justify-content:space-between;align-items:center}
@media (max-width:768px){.ks-header,.ks-card{border-radius:12px;padding:18px}.ks-card-head,.ks-response-row{align-items:flex-start;flex-direction:column;gap:8px}.ks-response-row{padding:10px 0!important}.ks-card-head>strong{word-break:break-word}}
</style>
<div class="col-md-12">
<div class="ks-header">
    <h3 style="margin:0 0 4px;font-weight:700"><i class="fa fa-pie-chart"></i> KQ khảo sát chương trình</h3>
    <p style="margin:0;opacity:.75;font-size:13px">Phản hồi khảo sát từ học viên</p>
</div>
@if($surveys->isEmpty())
<div class="ks-card" style="text-align:center;padding:40px;color:#94a3b8"><i class="fa fa-pie-chart" style="font-size:48px;display:block;margin-bottom:12px;color:#7dd3fc"></i>Chưa có phản hồi</div>
@else
@foreach($surveys as $sv)
<div class="ks-card">
    <div class="ks-card-head" style="margin-bottom:8px">
        <strong style="font-size:15px">{{ $sv->ten_khaosat ?? $sv->ten ?? $sv->name_display ?? '' }}</strong>
        <span style="font-size:12px;padding:4px 12px;border-radius:20px;background:#e0f2fe;color:#0284c7;font-weight:600">{{ $sv->so_phan_hoi }} phản hồi</span>
    </div>
    @if($sv->responses->count() > 0)
    <div style="font-size:12px;color:#475569;margin-top:8px">
        @foreach($sv->responses->take(5) as $r)
        <div class="ks-response-row" style="padding:6px 0;border-bottom:1px solid #f1f5f9">
            <span><code>{{ $r->masv ?? $r->email ?? 'Ẩn danh' }}</code></span>
            <span style="color:#94a3b8">{{ \Carbon\Carbon::parse($r->created_at)->format('d/m H:i') }}</span>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endforeach
@endif
</div>
@endsection

@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.ml-header{background:#fff;padding:24px 30px;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,.05);margin-bottom:24px;display:flex;justify-content:space-between;align-items:center}
.ml-card{background:#fff;border-radius:16px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,.05);margin-bottom:20px;transition:all .3s ease;border:1px solid transparent}
.ml-card:hover{transform:translateY(-4px);box-shadow:0 12px 20px rgba(0,0,0,.08);border-color:#6366f1}
.ml-badge{padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;text-transform:uppercase}
</style>

<div class="center-management-responsive">
<div class="ml-header">
    <div>
        <h2 style="margin:0;font-size:20px;font-weight:800;color:#1e293b">👨‍🏫 Chấm điểm bài tập & Quiz</h2>
        <p style="margin:4px 0 0;color:#64748b;font-size:13px">Danh sách các bài Quiz có phần tự luận cần chấm điểm.</p>
    </div>
</div>

<div class="row">
    @forelse($quizzes as $q)
    <div class="col-md-6 col-lg-4">
        <a href="/admincp/center/cham-thi/{{ $q->id }}" style="text-decoration:none">
            <div class="ml-card">
                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:16px">
                    <span class="ml-badge" style="background:#fef3c7;color:#92400e">Cần chấm điểm</span>
                    <span style="font-size:12px;color:#94a3b8"><i class="fa fa-calendar"></i> {{ date('d/m/Y', strtotime($q->created_at)) }}</span>
                </div>
                <h3 style="margin:0 0 8px;font-size:16px;font-weight:700;color:#1e293b;line-height:1.4">{{ $q->title }}</h3>
                <p style="margin:0 0 20px;font-size:13px;color:#64748b;display:flex;align-items:center;gap:6px">
                    <i class="fa fa-university"></i> {{ $q->ten_lop }} ({{ $q->ma_lop }})
                </p>
                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:16px;border-top:1px solid #f1f5f9">
                    <div style="font-size:12px;color:#64748b">
                        <i class="fa fa-pencil-square-o"></i> Điểm tự luận: <strong>{{ number_format($q->essay_score, 1) }}đ</strong>
                    </div>
                    <span style="font-weight:600;color:#6366f1;font-size:13px">Xem bài làm →</span>
                </div>
            </div>
        </a>
    </div>
    @empty
    <div class="col-md-12">
        <div style="text-align:center;padding:80px 20px;background:#fff;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,.05)">
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800592.png" style="width:200px;opacity:0.6;margin-bottom:20px">
            <h3 style="margin:0;color:#1e293b;font-weight:700">Chưa có bài nào cần chấm</h3>
            <p style="margin:10px 0 0;color:#64748b">Tất cả bài Quiz hiện tại đã được chấm xong hoặc không có phần tự luận.</p>
        </div>
</div>
@endforelse
</div>
</div>
@endsection

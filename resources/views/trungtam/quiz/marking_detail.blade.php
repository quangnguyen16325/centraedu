@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.md-header{background:#fff;padding:24px 30px;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,.05);margin-bottom:24px;display:flex;justify-content:space-between;align-items:center}
.md-card{background:#fff;border-radius:16px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.05);margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;border:1.5px solid transparent;transition:all .2s ease}
.md-card:hover{border-color:#6366f1;background:#f5f3ff}
.md-badge{padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase}
.md-status-pending{background:#fef3c7;color:#92400e}
.md-status-graded{background:#d1fae5;color:#065f46}
</style>

<div class="center-management-responsive">
<div class="md-header">
    <div style="display:flex;align-items:center;gap:16px">
        <a href="/admincp/center/cham-thi" style="width:40px;height:40px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#475569;text-decoration:none"><i class="fa fa-arrow-left"></i></a>
        <div>
            <h2 style="margin:0;font-size:18px;font-weight:800;color:#1e293b">{{ $quiz->title }}</h2>
            <p style="margin:4px 0 0;color:#64748b;font-size:13px">{{ $quiz->ten_lop }} · Danh sách sinh viên nộp bài</p>
        </div>
    </div>
    <div style="background:#f8fafc;padding:8px 16px;border-radius:12px;border:1px solid #e2e8f0;text-align:right">
        <div style="font-size:11px;color:#64748b">TỔNG SINH VIÊN</div>
        <div style="font-size:20px;font-weight:800;color:#6366f1">{{ count($attempts) }} bài làm</div>
    </div>
</div>

<div class="row">
    <div class="col-md-10 col-md-offset-1">
        @forelse($attempts as $a)
        <a href="/admincp/center/quiz/attempt/{{ $a->id }}" style="text-decoration:none">
            <div class="md-card">
                <div style="display:flex;align-items:center;gap:16px">
                    <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:16px">
                        {{ substr($a->ten_sinhvien, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#1e293b">{{ $a->ten_sinhvien }}</div>
                        <div style="font-size:12px;color:#94a3b8">MSV: {{ $a->masv }} · Nộp lúc: {{ date('H:i d/m/Y', strtotime($a->submitted_at)) }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:24px">
                    <div style="text-align:center">
                        <div style="font-size:10px;color:#94a3b8;text-transform:uppercase;font-weight:700">Điểm số</div>
                        <div style="font-size:16px;font-weight:800;color:#1e293b">{{ number_format($a->score, 1) }}đ</div>
                    </div>
                    <div>

                        @if($a->grading_status === 'pending_essay')
                            <span class="md-badge md-status-pending"><i class="fa fa-clock-o"></i> Chờ chấm</span>
                        @else
                            <span class="md-badge md-status-graded"><i class="fa fa-check-circle"></i> Đã có điểm</span>
                        @endif

                    </div>
                    <div style="color:#6366f1;font-size:18px"><i class="fa fa-chevron-right"></i></div>
                </div>
            </div>
        </a>
        @empty
        <div style="text-align:center;padding:60px 20px;background:#fff;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,.05)">
            <p style="margin:0;color:#64748b">Quiz này chưa có sinh viên nào nộp bài.</p>
        </div>
        @endforelse
</div>
</div>
</div>
@endsection

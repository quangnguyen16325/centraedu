@extends("trungtam.center_sv_master")
@section("page_title", "Danh gia cheo bai tap")
@section("content")
<style>
.pr-wrap{max-width:820px;margin:0 auto}
.pr-section-title{font-size:15px;font-weight:700;color:#1e293b;margin-bottom:12px;display:flex;align-items:center;gap:8px}
.pr-card{background:#fff;border:1.5px solid #e2e8f0;border-radius:13px;padding:18px 22px;margin-bottom:12px;transition:.15s;position:relative}
.pr-card:hover{border-color:#a78bfa;box-shadow:0 4px 12px rgba(139,92,246,.1)}
.pr-card-header{display:flex;align-items:flex-start;gap:12px}
.pr-icon{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:17px;flex-shrink:0}
.pr-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:4px}
.pr-meta{font-size:11px;color:#94a3b8;display:flex;gap:10px;flex-wrap:wrap}
.pr-meta span{display:flex;align-items:center;gap:3px}
.pr-actions{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
.pr-btn{padding:7px 16px;border-radius:9px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:.15s}
.pr-btn-primary{background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff}
.pr-btn-primary:hover{box-shadow:0 4px 10px rgba(139,92,246,.35);color:#fff;text-decoration:none}
.pr-btn-gray{background:#f1f5f9;color:#64748b}
.pr-btn-gray:hover{background:#e2e8f0;color:#475569;text-decoration:none}
.pr-due{display:inline-flex;align-items:center;gap:4px;padding:2px 9px;border-radius:10px;font-size:10px;font-weight:700}
.pr-due-soon{background:#fef3c7;color:#92400e}
.pr-due-ok{background:#f0fdf4;color:#166534}
.pr-due-overdue{background:#fee2e2;color:#991b1b}
.pr-hero{background:linear-gradient(135deg,#7c3aed,#6d28d9);border-radius:16px;padding:22px 26px;margin-bottom:20px;color:#fff}
.pr-hero h3{margin:0 0 4px;font-weight:800;font-size:17px}
.pr-hero-meta{opacity:.75;font-size:12px;display:flex;gap:16px;flex-wrap:wrap;margin-top:10px}
.pr-hero-stat{text-align:center}
.pr-hero-stat-val{font-size:22px;font-weight:800;display:block}
.pr-hero-stat-lbl{font-size:11px;opacity:.75}
.pr-empty{text-align:center;padding:30px;color:#94a3b8;font-size:13px}
.pr-score-badge{position:absolute;top:14px;right:16px;background:#8b5cf6;color:#fff;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700}
.pr-received-bar{background:#f1f5f9;border-radius:10px;height:8px;overflow:hidden;margin-top:8px}
.pr-received-fill{background:linear-gradient(90deg,#8b5cf6,#6d28d9);height:100%;border-radius:10px;transition:width .4s}
</style>

<div class="pr-wrap">

@if(session('flash_message'))
<div style="background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:12px;padding:12px 18px;margin-bottom:16px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px">
    <i class="fa fa-check-circle" style="color:#10b981"></i> {{ session('flash_message') }}
</div>
@endif

{{-- Hero --}}
@php
    $pending = $assigned->where('da_review', 0)->count();
    $done    = $assigned->where('da_review', 1)->count();
@endphp
<div class="pr-hero">
    <h3><i class="fa fa-users"></i> Đánh giá chéo bài tập</h3>
    <p style="margin:4px 0 0;opacity:.7;font-size:12px">Đây là chế độ học viên chấm chéo bài của nhau để tạo điểm và nhận xét công bằng hơn</p>
    <div class="pr-hero-meta">
        <div class="pr-hero-stat"><span class="pr-hero-stat-val">{{ $pending }}</span><span class="pr-hero-stat-lbl">Cần đánh giá</span></div>
        <div class="pr-hero-stat"><span class="pr-hero-stat-val" style="color:#86efac">{{ $done }}</span><span class="pr-hero-stat-lbl">Đã hoàn thành</span></div>
        <div class="pr-hero-stat"><span class="pr-hero-stat-val">{{ $mySubmissions->count() }}</span><span class="pr-hero-stat-lbl">Bài của bạn</span></div>
    </div>
</div>

{{-- Pending reviews --}}
<div class="pr-section-title">
    <i class="fa fa-pencil-square-o" style="color:#8b5cf6"></i>
    Bài cần đánh giá của bạn ({{ $pending }})
</div>

@forelse($assigned->where('da_review', 0) as $a)
@php
    $due = \Carbon\Carbon::parse($a->due_at);
    $daysLeft = now()->diffInDays($due, false);
    $dueClass = $daysLeft < 0 ? 'pr-due-overdue' : ($daysLeft <= 1 ? 'pr-due-soon' : 'pr-due-ok');
    $dueLabel = $daysLeft < 0 ? 'Qua han' : ($daysLeft == 0 ? 'Hom nay' : "Con {$daysLeft} ngay");
@endphp
<div class="pr-card">
    <div class="pr-card-header">
        <div class="pr-icon" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)">
            <i class="fa fa-tasks"></i>
        </div>
        <div style="flex:1">
            <div class="pr-title">{{ $a->title }}</div>
            <div class="pr-meta">
                <span><i class="fa fa-user-o"></i> Nguoi nop: <strong>{{ substr($a->reviewee_masv, 0, 6) }}***</strong></span>
                <span class="pr-due {{ $dueClass }}"><i class="fa fa-clock-o"></i> {{ $dueLabel }}</span>
                @if($a->rubric)
                <span><i class="fa fa-list-ul"></i> Co rubric</span>
                @endif
            </div>
        </div>
    </div>
    <div class="pr-actions">
        <a href="{{ $hvBase }}/peer-review/{{ $a->assignment_id }}/lam" class="pr-btn pr-btn-primary">
            <i class="fa fa-star"></i> Bat dau danh gia
        </a>
    </div>
</div>
@empty
<div class="pr-empty">
    <i class="fa fa-check-circle" style="font-size:28px;display:block;margin-bottom:8px;color:#10b981;opacity:.5"></i>
    Khong co bai nao can danh gia!
</div>
@endforelse

{{-- My submissions + received reviews --}}
<div class="pr-section-title" style="margin-top:28px">
    <i class="fa fa-bar-chart" style="color:#8b5cf6"></i>
   Bài nộp của bạn và kết quả đánh giá chéo
</div>

@forelse($mySubmissions as $s)
@php
    $progress = $s->total_assigned > 0 ? round($s->review_count / $s->total_assigned * 100) : 0;
@endphp
<div class="pr-card">
    @if($s->peer_final_score !== null)
    <div class="pr-score-badge">{{ number_format($s->peer_final_score, 1) }}/10</div>
    @endif
    <div class="pr-card-header">
        <div class="pr-icon" style="background:{{ $s->peer_review_status==='done' ? 'linear-gradient(135deg,#10b981,#059669)' : 'linear-gradient(135deg,#f59e0b,#d97706)' }}">
            <i class="fa fa-{{ $s->peer_review_status==='done' ? 'check' : 'hourglass-half' }}"></i>
        </div>
        <div style="flex:1">
            <div class="pr-title">{{ $s->title }}</div>
            <div class="pr-meta">
                <span><i class="fa fa-comments-o"></i> {{ $s->review_count }}/{{ $s->total_assigned }} danh gia</span>
                <span>Trang thai: <strong>{{ $s->peer_review_status === 'done' ? 'Hoan tat' : ($s->peer_review_status === 'assigned' ? 'Dang cho danh gia' : 'Chua phan cong') }}</strong></span>
            </div>
            @if($s->total_assigned > 0)
            <div class="pr-received-bar" style="margin-top:8px">
                <div class="pr-received-fill" style="width:{{ $progress }}%"></div>
            </div>
            <div style="font-size:10px;color:#94a3b8;margin-top:3px">{{ $progress }}% hoan thanh</div>
            @endif
        </div>
    </div>
    @if($s->peer_review_status === 'done' || $s->review_count > 0)
    <div class="pr-actions">
        <a href="{{ $hvBase }}/peer-review/ket-qua/{{ $s->id }}" class="pr-btn pr-btn-gray">
            <i class="fa fa-eye"></i> Xem nhan xet
        </a>
    </div>
    @endif
</div>
@empty
<div class="pr-empty">
   Chưa có bài tập đánh giá chéo
</div>
@endforelse

</div>
@endsection
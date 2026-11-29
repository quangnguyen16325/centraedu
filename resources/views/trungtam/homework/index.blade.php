@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-stat-row{display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap}
.ctr-stat{flex:1;min-width:120px;background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;text-align:center}
.ctr-stat .num{font-size:28px;font-weight:700;line-height:1}
.ctr-stat .lbl{font-size:11px;color:#64748b;margin-top:4px;text-transform:uppercase;letter-spacing:.5px}
.ctr-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.ctr-card h4{font-size:15px;font-weight:600;color:#1e293b;margin:0 0 14px;padding-bottom:10px;border-bottom:2px solid #f1f5f9;display:flex;align-items:center;gap:8px}
.hw-card{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-radius:12px;border:1.5px solid #f1f5f9;margin-bottom:8px;transition:all .2s}
.hw-card:hover{background:#ecfeff;border-color:#67e8f9;transform:translateX(2px)}
.hw-meta{display:flex;gap:12px;font-size:11px;color:#64748b;margin-top:4px}
.hw-meta i{color:#22d3ee;margin-right:2px}
</style>

<div class="col-md-11 col-md-offset-0">
    <x-center.page-header
        title="Bài tập về nhà"
        description="Giao bài & chấm điểm · Trung tâm đào tạo"
        icon="fa-tasks"
        :badge="count($homework)"
        action-url="/admincp/center/bai-tap/them"
        action-label="Tạo bài tập"
        action-icon="fa-plus"
    />

    @if(session('flash_message'))
    <div class="alert alert-success" style="border-radius:10px;border:none;background:#d1fae5;color:#065f46">✓ {{ session('flash_message') }}</div>
    @endif

    <div class="ctr-stat-row">
        <div class="ctr-stat"><div class="num" style="color:#0891b2">{{ count($homework) }}</div><div class="lbl">Tổng bài tập</div></div>
        <div class="ctr-stat"><div class="num" style="color:#f59e0b">{{ $homework->filter(fn($h) => $h->han_nop && \Carbon\Carbon::parse($h->han_nop)->isFuture())->count() }}</div><div class="lbl">Đang mở</div></div>
        <div class="ctr-stat"><div class="num" style="color:#10b981">{{ $homework->sum('submission_count') }}</div><div class="lbl">Bài nộp</div></div>
    </div>

    <div class="ctr-card">
        <h4><i class="fa fa-list" style="color:#0891b2"></i> Danh sách bài tập</h4>
        @forelse($homework as $hw)
        <div class="hw-card">
            <div style="flex:1">
                <a href="/admincp/center/bai-tap/{{ $hw->id }}" style="font-weight:600;color:#0891b2;text-decoration:none;font-size:14px">{{ $hw->tieu_de }}</a>
                <span style="font-size:12px;color:#94a3b8;margin-left:8px">· {{ $hw->ten_lop }}</span>
                <div class="hw-meta">
                    @if($hw->han_nop)<span><i class="fa fa-calendar"></i> Hạn: {{ \Carbon\Carbon::parse($hw->han_nop)->format('d/m/Y H:i') }}</span>@endif
                    <span><i class="fa fa-file-text"></i> {{ $hw->submission_count ?? 0 }} bài nộp</span>
                    <span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($hw->created_at)->diffForHumans() }}</span>
                </div>
            </div>
            @if($hw->han_nop && \Carbon\Carbon::parse($hw->han_nop)->isFuture())
            <span style="padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;background:#d1fae5;color:#065f46">Đang mở</span>
            @elseif($hw->han_nop)
            <span style="padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;background:#fee2e2;color:#991b1b">Hết hạn</span>
            @endif
        </div>
        @empty
        <div style="text-align:center;padding:40px;color:#94a3b8">
            <i class="fa fa-tasks" style="font-size:42px;display:block;margin-bottom:12px;color:#67e8f9"></i>
            Chưa có bài tập · <a href="/admincp/center/bai-tap/them" style="color:#0891b2">Tạo bài tập đầu tiên</a>
        </div>
        @endforelse
    </div>
</div>
@stop

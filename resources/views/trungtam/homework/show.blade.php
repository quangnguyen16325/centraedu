@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;margin-bottom:12px}
.ctr-card h4{font-size:15px;font-weight:600;color:#1e293b;margin:0 0 12px;border-bottom:1px solid #f1f5f9;padding-bottom:8px}
.ctr-stat{background:#f8fafc;border-radius:10px;padding:14px;text-align:center;border:1px solid #e2e8f0}
</style>
<div class="col-md-10 col-md-offset-1">
    <x-center.page-header
        :title="$homework->tieu_de"
        :description="$homework->ten_lop . ($homework->han_nop ? ' · Hạn: ' . $homework->han_nop : '')"
        icon="fa-tasks"
        action-url="/admincp/center/bai-tap"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />
    @if(session('flash_message'))<div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>@endif

    <div class="row" style="margin-bottom:12px">
        <div class="col-md-3"><div class="ctr-stat"><div style="font-size:24px;font-weight:700;color:#1e293b">{{ $enrolled }}</div><div style="font-size:11px;color:#64748b">Tổng HV</div></div></div>
        <div class="col-md-3"><div class="ctr-stat"><div style="font-size:24px;font-weight:700;color:#10b981">{{ $submitted }}</div><div style="font-size:11px;color:#64748b">Đã nộp</div></div></div>
        <div class="col-md-3"><div class="ctr-stat"><div style="font-size:24px;font-weight:700;color:#ef4444">{{ $not_submitted }}</div><div style="font-size:11px;color:#64748b">Chưa nộp</div></div></div>
        <div class="col-md-3"><div class="ctr-stat"><div style="font-size:24px;font-weight:700;color:#7c3aed">{{ $avg_score ?? '—' }}</div><div style="font-size:11px;color:#64748b">Điểm TB</div></div></div>
    </div>

    @if($homework->noi_dung)
    <div class="ctr-card"><h4><i class="fa fa-file-text-o"></i> Nội dung bài tập</h4><div style="white-space:pre-wrap;font-size:13px">{{ $homework->noi_dung }}</div></div>
    @endif

    <div class="ctr-card">
        <h4><i class="fa fa-inbox"></i> Bài nộp ({{ count($submissions) }})</h4>
        @forelse($submissions as $s)
        <div style="border:1px solid #f1f5f9;border-radius:8px;padding:12px;margin-bottom:8px">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <strong style="color:#0ea5e9">{{ $s->masv }}</strong> {{ $s->hodem }} {{ $s->ten }}
                    <span style="font-size:11px;color:#94a3b8">· {{ $s->ngay_nop }}</span>
                </div>
                @if($s->diem !== null)
                <span style="font-weight:700;color:{{ $s->diem >= 5 ? '#10b981' : '#ef4444' }}">{{ $s->diem }}/10</span>
                @else
                <span style="font-size:11px;color:#f59e0b">⏳ Chưa chấm</span>
                @endif
            </div>
            @if($s->noi_dung_bai_lam)<div style="margin-top:6px;font-size:13px;color:#64748b;white-space:pre-wrap">{{ \Illuminate\Support\Str::limit($s->noi_dung_bai_lam, 200) }}</div>@endif
            @if($s->diem === null)
            <form action="/admincp/center/bai-tap/cham/{{ $s->id }}" method="POST" style="margin-top:8px;display:flex;gap:8px;align-items:center">@csrf
                <input type="number" name="diem" step="0.5" min="0" max="10" class="form-control" style="width:80px;border-radius:8px" placeholder="Điểm" required>
                <input type="text" name="nhan_xet" class="form-control" style="flex:1;border-radius:8px" placeholder="Nhận xét">
                <button class="btn btn-sm btn-success" style="border-radius:8px"><i class="fa fa-check"></i></button>
            </form>
            @elseif($s->nhan_xet)
            <div style="margin-top:4px;font-size:12px;font-style:italic;color:#64748b">💬 {{ $s->nhan_xet }}</div>
            @endif
        </div>
        @empty
        <div style="text-align:center;padding:20px;color:#94a3b8">Chưa có bài nộp</div>
        @endforelse
    </div>
</div>
@stop

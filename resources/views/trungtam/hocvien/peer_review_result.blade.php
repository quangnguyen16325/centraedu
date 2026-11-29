@extends("trungtam.center_sv_master")
@section("page_title", "Ket qua danh gia cheo")
@section("content")
<style>
.prr-wrap{max-width:760px;margin:0 auto}
.prr-hero{border-radius:18px;padding:28px;margin-bottom:24px;text-align:center;color:#fff;position:relative;overflow:hidden}
.prr-hero.done{background:linear-gradient(135deg,#7c3aed,#6d28d9)}
.prr-hero.pending{background:linear-gradient(135deg,#f59e0b,#d97706)}
.prr-score{font-size:56px;font-weight:900;margin:8px 0}
.prr-stats{display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin-top:12px}
.prr-stat{text-align:center}
.prr-stat-val{font-size:18px;font-weight:800}
.prr-stat-lbl{font-size:11px;opacity:.7}
.prr-card{background:#fff;border:1.5px solid #e2e8f0;border-radius:13px;padding:20px 22px;margin-bottom:14px}
.prr-card-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:14px;display:flex;align-items:center;gap:7px}
.review-item{background:#f8fafc;border-radius:12px;padding:16px;margin-bottom:12px;border-left:4px solid #8b5cf6}
.review-item:last-child{margin-bottom:0}
.review-reviewer{font-size:11px;color:#94a3b8;font-weight:600;margin-bottom:8px}
.review-score{font-size:22px;font-weight:800;color:#7c3aed}
.review-comment{font-size:13px;color:#334155;margin-top:8px;font-style:italic}
.rubric-breakdown{display:grid;grid-template-columns:1fr auto;gap:6px;font-size:12px;margin-top:10px;background:#fff;border-radius:8px;padding:10px}
.rubric-breakdown-bar{grid-column:1/-1;background:#e2e8f0;border-radius:8px;height:5px;overflow:hidden}
.rubric-breakdown-bar-fill{background:#8b5cf6;height:100%;border-radius:8px}
.prr-ai-badge{background:#ede9fe;color:#5b21b6;padding:3px 10px;border-radius:10px;font-size:11px;font-weight:700}
.prr-btn-back{padding:9px 20px;border-radius:10px;background:#f1f5f9;color:#64748b;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:.15s}
.prr-btn-back:hover{background:#e2e8f0;color:#475569;text-decoration:none}
</style>

<div class="prr-wrap">

@php
    $isDone = $submission->peer_review_status === 'done';
    $finalScore = $submission->peer_final_score ?? $submission->diem;
@endphp

{{-- Hero --}}
<div class="prr-hero {{ $isDone ? 'done' : 'pending' }}">
    @if($isDone)
    <div style="font-size:32px;margin-bottom:6px">🎯</div>
    <div class="prr-score">{{ number_format($finalScore, 1) }}<span style="font-size:20px">/10</span></div>
    <div style="opacity:.8;font-size:13px">Điểm trung bình từ {{ $reviews->count() }} bạn cùng lớp đánh giá</div>
    @else
    <div style="font-size:32px;margin-bottom:6px">⏳</div>
    <div style="font-size:22px;font-weight:800;margin:8px 0">Dang cho danh gia</div>
    <div style="opacity:.8;font-size:13px">Da nhan {{ $reviews->count() }} nhan xet</div>
    @endif
    <div class="prr-stats">
        <div class="prr-stat">
            <div class="prr-stat-val">{{ $reviews->count() }}</div>
            <div class="prr-stat-lbl">Danh gia nhan</div>
        </div>
        @if($baiTap)
        <div class="prr-stat">
            <div class="prr-stat-val">{{ $baiTap->pass_score ?? 5 }}</div>
            <div class="prr-stat-lbl">Diem dat</div>
        </div>
        @endif
    </div>
    <div style="margin-top:16px">
        <a href="{{ $hvBase }}/peer-review" class="prr-btn-back" style="color:#fff;background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3)">
            <i class="fa fa-arrow-left"></i> Quay lai
        </a>
    </div>
</div>

{{-- Feedback tong hop --}}
@if($submission->peer_feedback)
<div class="prr-card">
    <div class="prr-card-title"><i class="fa fa-comments" style="color:#8b5cf6"></i> Nhan xet tong hop</div>
    <div style="background:#f5f3ff;border-radius:10px;padding:14px;font-size:13px;color:#5b21b6;white-space:pre-line;line-height:1.7">
        {{ $submission->peer_feedback }}
    </div>
</div>
@endif

{{-- Individual reviews --}}
@if($reviews->count())
<div class="prr-card">
    <div class="prr-card-title"><i class="fa fa-star" style="color:#8b5cf6"></i> Chi tiet danh gia (an danh)</div>
    @foreach($reviews as $i => $r)
    @php
        $rubricScores = $r->rubric_scores ? json_decode($r->rubric_scores, true) : [];
        $isAI = str_starts_with($r->comment ?? '', '[AI Fallback]');
    @endphp
    <div class="review-item">
        <div class="review-reviewer">
            Nguoi danh gia #{{ $i + 1 }}
            @if($isAI) <span class="prr-ai-badge"><i class="fa fa-magic"></i> AI Fallback</span> @endif
            <span style="float:right">{{ $r->submitted_at ? \Carbon\Carbon::parse($r->submitted_at)->format('d/m H:i') : '' }}</span>
        </div>
        <div class="review-score">{{ number_format($r->total_score, 1) }}<span style="font-size:14px;color:#94a3b8">/{{ $r->max_score }}</span></div>

        {{-- Rubric breakdown --}}
        @if(!empty($rubricScores) && count($rubric) > 0)
        <div class="rubric-breakdown">
            @foreach($rubric as $crit)
            @php $cid = $crit['id'] ?? \Illuminate\Support\Str::slug($crit['label'] ?? 'c'); $max = $crit['max'] ?? 10; $got = $rubricScores[$cid] ?? 0; @endphp
            <div style="color:#475569">{{ $crit['label'] ?? 'Tieu chi' }}</div>
            <div style="font-weight:700;color:#7c3aed;text-align:right">{{ $got }}/{{ $max }}</div>
            <div class="rubric-breakdown-bar">
                <div class="rubric-breakdown-bar-fill" style="width:{{ $max>0?round($got/$max*100):0 }}%"></div>
            </div>
            @endforeach
        </div>
        @endif

        @if($r->comment)
        <div class="review-comment">
            <i class="fa fa-quote-left" style="color:#8b5cf6;opacity:.5;margin-right:4px"></i>
            {{ ltrim($r->comment, '[AI Fallback] ') }}
        </div>
        @endif
    </div>
    @endforeach
</div>
@endif

</div>
@endsection
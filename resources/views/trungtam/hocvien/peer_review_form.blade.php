@extends("trungtam.center_sv_master")
@section("page_title", "Danh gia: " . ($baiTap->ten ?? $baiTap->title ?? "Bai tap"))
@section("content")
<style>
.prf-wrap{max-width:800px;margin:0 auto}
.prf-hero{background:linear-gradient(135deg,#7c3aed,#6d28d9);border-radius:16px;padding:22px 26px;color:#fff;margin-bottom:20px}
.prf-hero h3{margin:0 0 4px;font-weight:800;font-size:17px}
.prf-hero p{margin:4px 0 0;opacity:.75;font-size:12px}
.prf-card{background:#fff;border:1.5px solid #e2e8f0;border-radius:14px;padding:22px 24px;margin-bottom:16px}
.prf-card-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:14px;display:flex;align-items:center;gap:7px}
.prf-submission{background:#f8fafc;border-radius:12px;padding:16px;font-size:13px;color:#334155;line-height:1.7;white-space:pre-wrap;word-break:break-word;max-height:300px;overflow-y:auto}
/* Rubric */
.rubric-row{padding:14px 0;border-bottom:1px solid #f1f5f9;display:grid;grid-template-columns:1fr auto;gap:14px;align-items:center}
.rubric-row:last-child{border-bottom:none}
.rubric-label{font-size:13px;font-weight:600;color:#1e293b;margin-bottom:4px}
.rubric-desc{font-size:11px;color:#94a3b8}
.rubric-score-wrap{display:flex;align-items:center;gap:8px;min-width:160px}
.rubric-range{width:100%;accent-color:#8b5cf6}
.rubric-val{min-width:32px;height:32px;border-radius:8px;background:#8b5cf6;color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center}
/* No rubric: star rating */
.star-rating{display:flex;gap:10px;flex-wrap:wrap}
.star-opt{display:none}
.star-opt + label{font-size:28px;cursor:pointer;color:#e2e8f0;transition:.15s;line-height:1}
.star-opt:checked ~ label, .star-opt:checked + label ~ input + label, .star-group:hover label:hover, .star-group:hover label:hover ~ label{color:#f59e0b}
/* General score slider (no rubric) */
.score-slider-wrap{display:flex;align-items:center;gap:10px}
.score-slider{width:100%;accent-color:#8b5cf6}
.score-display{font-size:24px;font-weight:900;color:#8b5cf6;min-width:50px;text-align:center}
/* Comment */
.prf-textarea{width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:12px 14px;font-size:13px;resize:vertical;min-height:100px;outline:none;font-family:inherit;transition:.2s}
.prf-textarea:focus{border-color:#8b5cf6;box-shadow:0 0 0 3px rgba(139,92,246,.1)}
/* Submit */
.prf-footer{display:flex;justify-content:space-between;align-items:center;margin-top:8px}
.prf-submit{padding:11px 28px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:.2s;display:flex;align-items:center;gap:8px}
.prf-submit:hover{box-shadow:0 6px 16px rgba(139,92,246,.35);transform:translateY(-1px)}
.prf-back{color:#64748b;font-size:13px;font-weight:500;text-decoration:none;display:flex;align-items:center;gap:5px}
.prf-back:hover{color:#475569;text-decoration:none}
</style>

<div class="prf-wrap">

{{-- Hero --}}
<div class="prf-hero">
    <h3><i class="fa fa-star"></i> Chấm bài theo chế độ đánh giá chéo</h3>
    <p>Bạn đang chám bài của học viên . Hãy cho điểm công bằng và nhận xét  .</p>
    @if($assignment->due_at)
    <p style="margin-top:8px;opacity:.75">
        <i class="fa fa-clock-o"></i> Han danh gia: {{ \Carbon\Carbon::parse($assignment->due_at)->format('d/m/Y H:i') }}
    </p>
    @endif
</div>

{{-- Bài nộp cần review --}}
<div class="prf-card">
    <div class="prf-card-title"><i class="fa fa-file-text-o" style="color:#8b5cf6"></i> Bai lam can danh gia</div>
    @if($baiTap)
    <div style="font-size:12px;color:#64748b;margin-bottom:8px"><i class="fa fa-info-circle"></i> Bai tap: <strong>{{ $baiTap->ten ?? $baiTap->title }}</strong></div>
    @endif
    <div class="prf-submission">{{ $submission->noi_dung_bai_lam ?? '(Khong co noi dung van ban)' }}</div>
    @if($submission->file_dinh_kem)
    <div style="margin-top:10px">
        <a href="{{ asset('storage/'.$submission->file_dinh_kem) }}" target="_blank" class="prf-back">
            <i class="fa fa-paperclip"></i> Xem file dinh kem
        </a>
    </div>
    @endif
</div>

{{-- Form danh gia --}}
<form action="{{ $hvBase }}/peer-review/{{ $assignment->id }}/nop" method="POST">
    @csrf

    {{-- Rubric scoring --}}
    @if(count($rubric) > 0)
    <div class="prf-card">
        <div class="prf-card-title"><i class="fa fa-list-ul" style="color:#8b5cf6"></i> Tieu chi danh gia (Rubric)</div>
        @foreach($rubric as $crit)
        @php $cid = $crit['id'] ?? \Illuminate\Support\Str::slug($crit['label'] ?? 'c'.$loop->index); $max = $crit['max'] ?? 10; @endphp
        <div class="rubric-row">
            <div>
                <div class="rubric-label">{{ $crit['label'] ?? 'Tieu chi '.($loop->iteration) }}</div>
                @if(!empty($crit['desc']))<div class="rubric-desc">{{ $crit['desc'] }}</div>@endif
            </div>
            <div class="rubric-score-wrap">
                <input type="range" name="rubric_scores[{{ $cid }}]" min="0" max="{{ $max }}" value="{{ floor($max/2) }}"
                    class="rubric-range" style="width:110px"
                    oninput="this.nextElementSibling.textContent=this.value">
                <div class="rubric-val">{{ floor($max/2) }}</div>
                <span style="font-size:11px;color:#94a3b8">/{{ $max }}</span>
            </div>
        </div>
        @endforeach
    </div>
    @else
    {{-- No rubric: general score 0-10 --}}
    <div class="prf-card">
        <div class="prf-card-title"><i class="fa fa-sliders" style="color:#8b5cf6"></i> Diem tong quat (0-10)</div>
        <div class="score-slider-wrap">
            <input type="range" name="rubric_scores[general]" min="0" max="10" value="5"
                class="score-slider" style="flex:1"
                oninput="document.getElementById('prf-score-display').textContent=this.value">
            <div class="score-display" id="prf-score-display">5</div>
        </div>
    </div>
    @endif

    {{-- Comment --}}
    <div class="prf-card">
        <div class="prf-card-title"><i class="fa fa-comment-o" style="color:#8b5cf6"></i> Nhan xet (khong bat buoc)</div>
        <textarea name="comment" class="prf-textarea" placeholder="Viet nhan xet xay dung... Chung minh diem manh/yeu cua bai lam..."></textarea>
    </div>

    <div class="prf-footer">
        <a href="{{ $hvBase }}/peer-review" class="prf-back"><i class="fa fa-arrow-left"></i> Quay lai</a>
        <button type="submit" class="prf-submit" onclick="return confirm('Xac nhan nop danh gia? Khong the sua sau khi nop.')">
            <i class="fa fa-paper-plane"></i> Nop danh gia
        </button>
    </div>
</form>

</div>
@endsection
@extends("trungtam.center_sv_master")
@section("page_title", "Kết quả Quiz")
@section("content")
<style>
.qr-card{background:#fff;border-radius:16px;padding:40px;box-shadow:0 1px 3px rgba(0,0,0,.06);text-align:center;max-width:500px;margin:0 auto}
.qr-score{font-size:64px;font-weight:800;line-height:1;margin:20px 0 8px}
.qr-circle{width:140px;height:140px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:20px}
.qr-pass{background:linear-gradient(135deg,#d1fae5,#a7f3d0);border:4px solid #10b981}
.qr-fail{background:linear-gradient(135deg,#fee2e2,#fecaca);border:4px solid #ef4444}
.qr-detail{font-size:14px;color:#64748b;margin:8px 0}
.qr-badge{display:inline-block;padding:6px 20px;border-radius:20px;font-size:14px;font-weight:600;margin-top:16px}
.qr-badge-pass{background:#d1fae5;color:#065f46}
.qr-badge-fail{background:#fee2e2;color:#991b1b}
.qr-actions{margin-top:28px;display:flex;gap:10px;justify-content:center}
.qr-btn{padding:10px 24px;border-radius:12px;text-decoration:none;font-size:13px;font-weight:500;transition:all .2s}
.qr-btn:hover{transform:translateY(-1px);text-decoration:none}
</style>

<div class="qr-card">
    <h3 style="margin:0;font-size:18px;font-weight:700;color:#1e293b">{{ $quiz->title }}</h3>
    <p style="margin:4px 0 24px;font-size:13px;color:#64748b">{{ $quiz->ten_lop }}</p>

    @php
        $maxScore = $quiz->total_score ?? 10;
        $earnedScore = $result->score;
        $percent = ($maxScore > 0) ? round(($earnedScore / $maxScore) * 100, 1) : 0;
        $isPending = isset($result->has_essay) && $result->has_essay && $percent < $quiz->pass_score;
        $attempt = $attempt ?? null;
        $passed = $percent >= $quiz->pass_score;
    @endphp

    @if((int)$quiz->publish_grade === 1)
        @if($result->has_essay)
            <div class="qr-circle" style="background:linear-gradient(135deg,#fef3c7,#fde68a);border:4px solid #f59e0b">
                <div class="qr-score" style="color:#d97706">{{ $percent }}%</div>
            </div>
            <h4 style="color:#d97706; margin-bottom:20px">☕ Đang chờ giáo viên chấm...</h4>
            <div style="background:#f8fafc; padding:20px; border-radius:16px; margin:0 auto 24px; max-width:400px; text-align:left; border:1px solid #e2e8f0">
                <p style="font-weight:700; font-size:13px; color:#64748b; margin-bottom:14px; text-transform:uppercase; letter-spacing:0.5px">Phân loại câu hỏi:</p>
                <div style="display:flex; justify-content:space-between; font-size:14px; margin-bottom:8px">
                    <span style="color:#475569">Trắc nghiệm (Tự động):</span>
                    <span style="font-weight:700; color:#059669">{{ $result->correct }} / {{ $result->mc_count }} câu đúng</span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:14px; margin-bottom:12px">
                    <span style="color:#475569">Tự luận (Đang chờ):</span>
                    <span style="font-weight:700; color:#f59e0b">{{ $result->essay_count }} câu cần chấm</span>
                </div>
                <hr style="border:0; border-top:1px dashed #cbd5e1; margin:12px 0">
                <div style="display:flex; justify-content:space-between; font-size:15px">
                    <span style="color:#1e293b; font-weight:600">Điểm hiện tại:</span>
                    <span style="font-weight:800; color:#1e293b">{{ number_format($earnedScore, 2) }} / {{ $maxScore }}đ</span>
                </div>
            </div>
        @else

            <div class="qr-circle {{ $passed ? 'qr-pass' : 'qr-fail' }}">
                <div class="qr-score" style="color:{{ $passed ? '#059669' : '#dc2626' }}">{{ $percent }}%</div>
            </div>

            <div class="qr-detail">
                <strong>{{ $result->correct }}</strong> / {{ $result->total }} câu đúng
            </div>
            <div class="qr-detail" style="font-size:16px;margin-top:12px">
                Điểm tổng: <strong style="color:{{ $passed ? '#059669' : '#dc2626' }}">{{ number_format($earnedScore, 2) }}</strong> / {{ $maxScore }}đ
            </div>

            <span class="qr-badge {{ $passed ? 'qr-badge-pass' : 'qr-badge-fail' }}">
                {{ $passed ? '🎉 Chúc mừng! Bạn đã đạt yêu cầu' : '😔 Chưa đạt mục tiêu — cần ≥' . $quiz->pass_score . '%' }}
            </span>
        @endif

    @else
        <div style="padding: 40px 0">
            <div style="width:100px; height:100px; background:#f0fdf4; color:#10b981; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:40px; margin-bottom:20px">
                <i class="fa fa-check-circle"></i>
            </div>
            <h3 style="color:#1e293b; font-weight:800">Nộp bài thành công!</h3>
            <p style="color:#64748b; font-size:15px">Kết quả của bạn đã được ghi nhận. Vui lòng đợi giáo viên công bố điểm chính thức.</p>
        </div>
    @endif

    <div class="qr-actions">
        <a href="{{ $hvBase }}/quiz" class="qr-btn" style="background:#f1f5f9;color:#475569">← Quay lại</a>
        @if((int)$quiz->publish_grade === 1)
            <a href="{{ $hvBase }}/quiz/{{ $quiz->id }}" class="qr-btn" style="background:#e2e8f0;color:#1e293b">🔄 Làm lại</a>
            <a href="{{ $hvBase }}/quiz/attempt/{{ $attemptId ?? '' }}/review" class="qr-btn" style="background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff">👁️ Xem chi tiết bài làm</a>
        @endif
    </div>
</div>
@if(request()->boolean('iframe'))
<script>
    if (window.parent) {
        window.parent.postMessage({
            action: 'quiz_submitted',
            quiz_id: @json((int) ($quiz->id ?? 0))
        }, '*');
    }
</script>
@endif
@endsection

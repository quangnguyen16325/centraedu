@extends('admincp.ad_master')
@section('content')
<style>
.eg-header { background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%); border-radius: 12px; padding: 20px 24px; color: #fff; margin-bottom: 16px; }
.eg-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
.attempt-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin-bottom:12px; }
.attempt-card h4 { margin:0 0 10px; font-size:14px; color:#1e293b; font-weight:600; display:flex; justify-content:space-between; }
.essay-answer { background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; font-size:13px; margin-bottom:8px; white-space:pre-wrap; max-height:200px; overflow-y:auto; }
.grade-row { display:flex; align-items:center; gap:10px; margin-bottom:6px; padding:8px 12px; background:#f1f5f9; border-radius:8px; }
.grade-input { width:80px; text-align:center; border:1px solid #cbd5e1; border-radius:6px; padding:4px; font-weight:600; }
.badge-submitted { background:#fef3c7; color:#92400e; padding:2px 8px; border-radius:6px; font-size:10px; font-weight:600; }
.badge-graded { background:#d1fae5; color:#065f46; padding:2px 8px; border-radius:6px; font-size:10px; font-weight:600; }
.total-score { font-size:16px; font-weight:700; color:#7c3aed; }
.toast-container { position:fixed; top:20px; right:20px; z-index:9999; }
.toast-msg { padding:12px 20px; border-radius:8px; color:#fff; font-size:13px; margin-bottom:8px; animation: fadeIn 0.3s; }
.toast-success { background:#059669; }
@keyframes fadeIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
.model-answer { background:#ede9fe; border:1px solid #c4b5fd; border-radius:6px; padding:8px 12px; font-size:11px; color:#5b21b6; margin-bottom:6px; }
</style>

<div class="col-md-12">
    <div class="eg-header">
        <a href="{{ route('ad.examfinal.detail', $hocphan->id) }}" class="back-link"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-edit"></i> Chấm tự luận — {{ $hocphan->tenhocphan }}</h2>
        <div style="opacity:0.85; font-size:12px; margin-top:4px">{{ $hocphan->mahocphan }} • {{ $attempts->count() }} bài thi • {{ $essayQuestions->count() }} câu tự luận</div>
    </div>

    <div id="toast-area" class="toast-container"></div>

    @if($essayQuestions->isEmpty())
    <div style="text-align:center; padding:40px; background:#fff; border-radius:10px; border:1px solid #e2e8f0; color:#94a3b8">
        <i class="fa fa-edit" style="font-size:32px"></i>
        <p style="margin-top:12px">Không có câu hỏi tự luận trong đề thi này.</p>
    </div>
    @else
        @forelse($attempts as $att)
        @php
            $answers = json_decode($att->answers ?? '{}', true) ?: [];
            $grades = json_decode($att->essay_grades ?? '{}', true) ?: [];
            $hasEssay = false;
            foreach ($essayQuestions as $eq) {
                if (isset($answers[$eq->id])) { $hasEssay = true; break; }
            }
        @endphp
        @if($hasEssay)
        <div class="attempt-card" id="attempt-{{ $att->id }}">
            <h4>
                <span>
                    <strong>{{ $att->masv }}</strong> — {{ $att->tensinhvien ?? 'N/A' }}
                    <span class="{{ $att->status === 'graded' ? 'badge-graded' : 'badge-submitted' }}">{{ $att->status === 'graded' ? '✅ Đã chấm' : '⏳ Chờ chấm' }}</span>
                </span>
                <span class="total-score" id="total-{{ $att->id }}">{{ $att->score ?? 0 }} / {{ $att->total_score }}</span>
            </h4>
            <div style="font-size:11px; color:#64748b; margin-bottom:10px">{{ $att->exam_title }} • Nộp: {{ $att->end_time }}</div>

            @foreach($essayQuestions as $eq)
                @if(isset($answers[$eq->id]))
                <div style="border:1px solid #e2e8f0; border-radius:8px; padding:12px; margin-bottom:8px">
                    <div style="font-size:12px; font-weight:600; color:#7c3aed; margin-bottom:6px">📝 {{ \Illuminate\Support\Str::limit($eq->question_text, 80) }}</div>
                    @if($eq->correct_answer)
                    <div class="model-answer">💡 Đáp án mẫu: {{ $eq->correct_answer }}</div>
                    @endif
                    <div class="essay-answer">{{ $answers[$eq->id] }}</div>
                    <div class="grade-row">
                        <label style="font-size:12px; font-weight:600; color:#334155">Điểm:</label>
                        <input type="number" class="grade-input" id="grade-{{ $att->id }}-{{ $eq->id }}"
                               value="{{ $grades[$eq->id] ?? 0 }}" min="0" max="{{ $eq->score }}" step="0.25"
                               onchange="saveGrade({{ $att->id }}, {{ $eq->id }}, this.value, {{ $eq->score }})">
                        <span style="font-size:11px; color:#64748b">/ {{ $eq->score }} điểm</span>
                        <button class="btn btn-sm btn-success" style="border-radius:6px; margin-left:auto"
                                onclick="saveGrade({{ $att->id }}, {{ $eq->id }}, document.getElementById('grade-{{ $att->id }}-{{ $eq->id }}').value, {{ $eq->score }})">
                            <i class="fa fa-check"></i> Lưu
                        </button>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @endif
        @empty
        <div style="text-align:center; padding:40px; background:#fff; border-radius:10px">Chưa có bài thi nào.</div>
        @endforelse
    @endif
</div>

<script>
const CSRF = "{{ csrf_token() }}";
function saveGrade(attemptId, questionId, grade, maxScore) {
    grade = parseFloat(grade) || 0;
    if (grade > maxScore) { alert('Điểm không thể vượt quá ' + maxScore); return; }
    if (grade < 0) { alert('Điểm không thể âm'); return; }

    fetch("{{ url('/admincp/exam-final/essay-grade') }}/" + attemptId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ question_id: questionId, grade: grade })
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            document.getElementById('total-' + attemptId).textContent = data.total_score + ' / ' + document.getElementById('total-' + attemptId).textContent.split('/')[1];
            let ta = document.getElementById('toast-area');
            ta.innerHTML = '<div class="toast-msg toast-success"><i class="fa fa-check"></i> Đã lưu điểm (' + data.total_score + ')</div>';
            setTimeout(() => ta.innerHTML = '', 3000);
        }
    })
    .catch(e => alert('Lỗi: ' + e.message));
}
</script>
@stop

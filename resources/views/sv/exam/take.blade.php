@extends('sv.sv_master')
@section('content')
<style>
.take-header { background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border-radius: 12px; padding: 16px 24px; margin-bottom: 16px; color: #fff; display: flex; justify-content: space-between; align-items: center; flex-wrap:wrap; gap:12px; }
.take-header h2 { margin:0 0 4px; font-size:16px; font-weight:600; }
.timer { font-size: 24px; font-weight: 700; font-family: monospace; background: rgba(255,255,255,0.15); padding: 8px 16px; border-radius: 8px; letter-spacing:2px; }
.timer-warn { animation: pulse 1s infinite; }
@keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:0.5; } }
.q-nav { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:12px; margin-bottom:12px; display:flex; gap:4px; flex-wrap:wrap; }
.q-nav-btn { width:36px; height:36px; border-radius:6px; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:12px; font-weight:600; background:#fff; color:#64748b; transition:all .15s; }
.q-nav-btn:hover { border-color:#6366f1; }
.q-nav-btn.active { background:#4f46e5; color:#fff; border-color:#4f46e5; }
.q-nav-btn.answered { background:#d1fae5; color:#065f46; border-color:#059669; }
.q-item { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 20px 24px; margin-bottom: 12px; display:none; }
.q-item.active { display:block; }
.q-item .q-label { font-weight: 600; font-size: 14px; color: #4f46e5; margin-bottom: 6px; }
.q-item .q-score { font-size:11px; color:#64748b; float:right; }
.q-item .q-text { font-size:14px; color:#1e293b; margin-bottom:14px; line-height:1.6; }
.answer-option { display: flex; align-items:flex-start; gap:10px; padding: 10px 14px; margin: 4px 0; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-size: 13px; transition: all 0.15s; }
.answer-option:hover { background: #eef2ff; border-color: #a5b4fc; }
.answer-option input:checked + span { color: #4338ca; font-weight: 600; }
.answer-option.selected { border-color: #4f46e5; background: #eef2ff; }
.submit-bar { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 20px; display:flex; justify-content:space-between; align-items:center; }
.save-indicator { position:fixed; bottom:20px; right:20px; background:#059669; color:#fff; padding:6px 14px; border-radius:6px; font-size:11px; display:none; z-index:999; }
</style>
<div class="col-md-10 col-md-offset-1">
    <div class="take-header">
        <div>
            <h2><i class="fa fa-pencil-square"></i> {{ $exam->title }}</h2>
            <span style="opacity:0.85; font-size:12px">{{ $exam->tenhocphan ?? '' }} • {{ $questions->count() }} câu</span>
        </div>
        <div class="timer" id="timer">--:--</div>
    </div>

    {{-- Question navigation --}}
    <div class="q-nav" id="q-nav">
        @foreach($questions as $i => $q)
        <button class="q-nav-btn {{ $i === 0 ? 'active' : '' }} {{ isset($savedAnswers[(string)$q->id]) ? 'answered' : '' }}"
                data-idx="{{ $i }}" onclick="goToQuestion({{ $i }})">{{ $i + 1 }}</button>
        @endforeach
    </div>

    {{-- Questions --}}
    @foreach($questions as $i => $q)
    <div class="q-item {{ $i === 0 ? 'active' : '' }}" id="q-{{ $i }}">
        <div class="q-label">Câu {{ $i + 1 }} / {{ $questions->count() }} <span class="q-score">{{ $q->points }} điểm</span></div>
        <div class="q-text">{!! $q->content !!}</div>

        @if(in_array($q->type, ['multiple_choice', 'true_false']))
            @foreach(($answers[$q->id] ?? collect()) as $a)
            <label class="answer-option {{ (isset($savedAnswers[(string)$q->id]) && (string)$savedAnswers[(string)$q->id] === (string)$a->id) ? 'selected' : '' }}"
                   onclick="selectOption({{ $q->id }}, {{ $a->id }}, this)">
                <input type="radio" name="q_{{ $q->id }}" value="{{ $a->id }}"
                    {{ (isset($savedAnswers[(string)$q->id]) && (string)$savedAnswers[(string)$q->id] === (string)$a->id) ? 'checked' : '' }}
                    style="margin-top:3px">
                <span>{{ $a->content }}</span>
            </label>
            @endforeach
        @else
            <textarea class="form-control" name="q_{{ $q->id }}" rows="4" placeholder="Nhập câu trả lời..."
                      oninput="autoSaveEssay({{ $q->id }}, this.value)">{{ $savedAnswers[(string)$q->id] ?? '' }}</textarea>
        @endif
    </div>
    @endforeach

    {{-- Navigation + Submit --}}
    <div class="submit-bar">
        <div>
            <button class="btn btn-default" style="border-radius:8px" onclick="prevQuestion()" id="btn-prev" disabled><i class="fa fa-arrow-left"></i> Câu trước</button>
            <button class="btn btn-default" style="border-radius:8px" onclick="nextQuestion()"><i class="fa fa-arrow-right"></i> Câu sau</button>
        </div>
        <div>
            <span id="answered-count" style="color:#64748b; font-size:12px; margin-right:12px">0/{{ $questions->count() }} đã trả lời</span>
            <button class="btn" style="border-radius:8px; font-weight:600; background:linear-gradient(135deg,#4f46e5,#3730a3); color:#fff; border:none; padding:8px 20px" onclick="showSubmitModal()"><i class="fa fa-send"></i> Nộp bài</button>
        </div>
    </div>

    {{-- Submit confirmation modal --}}
    <div id="submit-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:10000; justify-content:center; align-items:center">
        <div style="background:#fff; border-radius:16px; padding:32px 40px; max-width:420px; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.3)">
            <div style="font-size:48px; margin-bottom:12px">📝</div>
            <h3 style="margin:0 0 8px; color:#1e293b">Xác nhận nộp bài?</h3>
            <p style="color:#64748b; font-size:13px; margin-bottom:20px">Sau khi nộp bạn không thể sửa đổi câu trả lời.<br><strong id="modal-answered"></strong></p>
            <div style="display:flex; gap:10px; justify-content:center">
                <button onclick="hideSubmitModal()" class="btn btn-default" style="border-radius:8px; padding:8px 24px">Quay lại</button>
                <button onclick="doSubmit()" class="btn" style="border-radius:8px; padding:8px 24px; font-weight:600; background:linear-gradient(135deg,#4f46e5,#3730a3); color:#fff; border:none"><i class="fa fa-send"></i> Nộp bài ngay</button>
            </div>
        </div>
    </div>

    <div class="save-indicator" id="save-indicator"><i class="fa fa-check"></i> Đã lưu</div>
</div>

{{-- Hidden submit form --}}
<form id="submit-form" method="POST" action="{{ route('sv.exam.submit', $attempt->id) }}" style="display:none">
    @csrf
</form>

<script>
const ATTEMPT_ID = {{ $attempt->id }};
const EXAM_ID = {{ $exam->id }};
const TOTAL_Q = {{ $questions->count() }};
const CSRF = "{{ csrf_token() }}";
let currentQ = 0;
let answeredSet = new Set({!! json_encode(array_map('strval', array_keys($savedAnswers))) !!});

// Timer
var duration = {{ $exam->duration_minutes }} * 60;
var startedAt = new Date('{{ $attempt->started_at }}').getTime();
var endAt = startedAt + duration * 1000;

function updateTimer() {
    var now = Date.now();
    var remaining = Math.max(0, Math.floor((endAt - now) / 1000));
    var m = Math.floor(remaining / 60);
    var s = remaining % 60;
    document.getElementById('timer').textContent =
        String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    if (remaining <= 0) {
        doSubmit();
    } else {
        if (remaining <= 60) document.getElementById('timer').classList.add('timer-warn');
        setTimeout(updateTimer, 1000);
    }
}
updateTimer();

// Navigation
function goToQuestion(idx) {
    document.querySelectorAll('.q-item').forEach(el => el.classList.remove('active'));
    document.getElementById('q-' + idx).classList.add('active');
    document.querySelectorAll('.q-nav-btn').forEach(el => el.classList.remove('active'));
    document.querySelector('.q-nav-btn[data-idx="' + idx + '"]').classList.add('active');
    currentQ = idx;
    document.getElementById('btn-prev').disabled = (idx === 0);
}
function prevQuestion() { if (currentQ > 0) goToQuestion(currentQ - 1); }
function nextQuestion() { if (currentQ < TOTAL_Q - 1) goToQuestion(currentQ + 1); }

// Auto-save via AJAX
let saveTimeout = null;
function saveAnswer(qId, answer) {
    answeredSet.add(String(qId));
    updateAnsweredCount();
    // Mark nav button
    @foreach($questions as $i => $q)
    if (String(qId) === '{{ $q->id }}') document.querySelector('.q-nav-btn[data-idx="{{ $i }}"]').classList.add('answered');
    @endforeach

    if (saveTimeout) clearTimeout(saveTimeout);
    saveTimeout = setTimeout(() => {
        fetch("{{ route('sv.exam.submit', $attempt->id) }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ _save_only: true, question_id: qId, answer: answer })
        }).then(r => r.json()).then(data => {
            let si = document.getElementById('save-indicator');
            si.style.display = 'block';
            setTimeout(() => si.style.display = 'none', 1500);
        }).catch(e => console.error('Auto-save failed:', e));
    }, 500);
}

function selectOption(qId, val, el) {
    el.closest('.q-item').querySelectorAll('.answer-option').forEach(l => l.classList.remove('selected'));
    el.classList.add('selected');
    saveAnswer(qId, val);
}

let essayTimeout = null;
function autoSaveEssay(qId, val) {
    if (essayTimeout) clearTimeout(essayTimeout);
    essayTimeout = setTimeout(() => saveAnswer(qId, val), 1000);
}

function updateAnsweredCount() {
    document.getElementById('answered-count').textContent = answeredSet.size + '/' + TOTAL_Q + ' đã trả lời';
}
updateAnsweredCount();

// Submit
let isSubmitting = false;
function showSubmitModal() {
    document.getElementById('modal-answered').textContent = answeredSet.size + '/' + TOTAL_Q + ' câu đã trả lời';
    document.getElementById('submit-modal').style.display = 'flex';
}
function hideSubmitModal() {
    document.getElementById('submit-modal').style.display = 'none';
}
function doSubmit() {
    if (isSubmitting) return;
    isSubmitting = true;
    document.getElementById('submit-form').submit();
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft') prevQuestion();
    if (e.key === 'ArrowRight') nextQuestion();
});
</script>
@stop

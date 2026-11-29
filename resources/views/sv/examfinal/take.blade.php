@extends('sv.sv_master')
@section('content')
<style>
.exam-header { background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border-radius: 12px; padding: 16px 24px; color: #fff; margin-bottom: 12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
.exam-header h2 { margin: 0; font-size: 16px; font-weight: 600; }
.timer-box { background: rgba(255,255,255,0.15); border-radius: 8px; padding: 8px 16px; text-align: center; min-width:120px; }
.timer-box .time { font-size: 24px; font-weight: 700; font-family: monospace; letter-spacing: 2px; }
.timer-box .lbl { font-size: 10px; opacity: 0.8; }
.timer-warn { animation: pulse 1s infinite; }
@keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:0.5; } }
.q-nav { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:12px; margin-bottom:12px; display:flex; gap:4px; flex-wrap:wrap; }
.q-nav-btn { width:36px; height:36px; border-radius:6px; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:12px; font-weight:600; background:#fff; color:#64748b; transition:all .15s; }
.q-nav-btn:hover { border-color:#6366f1; }
.q-nav-btn.active { background:#4f46e5; color:#fff; border-color:#4f46e5; }
.q-nav-btn.answered { background:#d1fae5; color:#065f46; border-color:#059669; }
.q-panel { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:20px 24px; margin-bottom:10px; }
.q-panel .q-num { font-size:12px; color:#4f46e5; font-weight:700; margin-bottom:6px; }
.q-panel .q-text { font-size:14px; color:#1e293b; margin-bottom:14px; line-height:1.6; }
.q-panel .q-score { font-size:11px; color:#64748b; float:right; }
.opt-label { display:flex; align-items:flex-start; gap:10px; padding:10px 14px; margin-bottom:6px; border:2px solid #e2e8f0; border-radius:8px; cursor:pointer; font-size:13px; transition:all .15s; }
.opt-label:hover { border-color:#a5b4fc; background:#eef2ff; }
.opt-label input:checked + span { font-weight:600; }
.opt-label.selected { border-color:#4f46e5; background:#eef2ff; }
.tf-group { display:flex; gap:12px; }
.tf-label { flex:1; padding:14px; text-align:center; border:2px solid #e2e8f0; border-radius:8px; cursor:pointer; font-weight:600; font-size:14px; }
.tf-label:hover { border-color:#6366f1; } .tf-label.selected { border-color:#4f46e5; background:#eef2ff; color:#4f46e5; }
.essay-area { width:100%; border:1px solid #e2e8f0; border-radius:8px; padding:12px; font-size:13px; min-height:120px; resize:vertical; }
.save-indicator { position:fixed; bottom:20px; right:20px; background:#059669; color:#fff; padding:6px 14px; border-radius:6px; font-size:11px; display:none; z-index:999; }
.submit-bar { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 20px; display:flex; justify-content:space-between; align-items:center; }
/* Anti-cheat — keep red for genuine warnings */
.ac-warning { position:fixed; top:0; left:0; right:0; background:#dc2626; color:#fff; padding:8px 16px; font-size:12px; font-weight:600; text-align:center; z-index:10000; display:none; animation:slideDown .3s; }
@keyframes slideDown { from { transform:translateY(-100%); } to { transform:translateY(0); } }
.ac-badge { position:fixed; top:60px; right:20px; background:rgba(0,0,0,0.7); color:#fff; padding:4px 10px; border-radius:6px; font-size:10px; z-index:9999; }
</style>

<div class="col-md-12">
    {{-- Anti-cheat warning bar --}}
    <div class="ac-warning" id="ac-warning">⚠️ Bạn đã chuyển tab! Hành vi này đã được ghi lại. (<span id="ac-switch-count">0</span> lần)</div>
    <div class="ac-badge" id="ac-badge">🛡️ Giám sát: <span id="ac-count-badge">0</span> vi phạm</div>

    <div class="exam-header">
        <div>
            <h2><i class="fa fa-pencil-square"></i> {{ $session->title ?? $session->exam_title ?? 'Bài thi' }}</h2>
            <div style="font-size:11px; opacity:0.8; margin-top:4px">{{ $session->tenhocphan ?? '' }} • {{ count($questions) }} câu • {{ $duration }} phút</div>
        </div>
        <div class="timer-box" id="timer-box">
            <div class="time" id="timer-display">--:--</div>
            <div class="lbl">Còn lại</div>
        </div>
    </div>

    {{-- Question navigation --}}
    <div class="q-nav" id="q-nav">
        @foreach($questions as $i => $q)
        <button class="q-nav-btn {{ $i === 0 ? 'active' : '' }} {{ isset($savedAnswers[$q->question_id]) ? 'answered' : '' }}"
                data-idx="{{ $i }}" onclick="goToQuestion({{ $i }})">{{ $i + 1 }}</button>
        @endforeach
    </div>

    {{-- Questions --}}
    <form id="exam-form">
    @foreach($questions as $i => $q)
    @php $opts = $q->options ? json_decode($q->options, true) : []; @endphp
    <div class="q-panel" id="q-{{ $i }}" style="{{ $i > 0 ? 'display:none' : '' }}">
        <div class="q-num">Câu {{ $i + 1 }} / {{ count($questions) }} <span class="q-score">{{ $q->score }} điểm</span></div>
        <div class="q-text">{!! nl2br(e($q->question_text)) !!}</div>

        @if($q->question_type === 'multiple_choice')
            @foreach($opts as $oi => $opt)
            <label class="opt-label {{ (isset($savedAnswers[$q->question_id]) && (string)$savedAnswers[$q->question_id] === (string)$oi) ? 'selected' : '' }}"
                   onclick="selectOption({{ $q->question_id }}, {{ $oi }}, this)">
                <input type="radio" name="q_{{ $q->question_id }}" value="{{ $oi }}"
                       {{ (isset($savedAnswers[$q->question_id]) && (string)$savedAnswers[$q->question_id] === (string)$oi) ? 'checked' : '' }}
                       style="margin-top:3px">
                <span><strong>{{ chr(65 + $oi) }}.</strong> {{ $opt['text'] }}</span>
            </label>
            @endforeach

        @elseif($q->question_type === 'true_false')
            <div class="tf-group">
                <label class="tf-label {{ (isset($savedAnswers[$q->question_id]) && $savedAnswers[$q->question_id] === 'true') ? 'selected' : '' }}"
                       onclick="selectOption({{ $q->question_id }}, 'true', this)">
                    <input type="radio" name="q_{{ $q->question_id }}" value="true"
                           {{ (isset($savedAnswers[$q->question_id]) && $savedAnswers[$q->question_id] === 'true') ? 'checked' : '' }}
                           style="display:none"> ✓ Đúng
                </label>
                <label class="tf-label {{ (isset($savedAnswers[$q->question_id]) && $savedAnswers[$q->question_id] === 'false') ? 'selected' : '' }}"
                       onclick="selectOption({{ $q->question_id }}, 'false', this)">
                    <input type="radio" name="q_{{ $q->question_id }}" value="false"
                           {{ (isset($savedAnswers[$q->question_id]) && $savedAnswers[$q->question_id] === 'false') ? 'checked' : '' }}
                           style="display:none"> ✗ Sai
                </label>
            </div>

        @elseif($q->question_type === 'essay')
            <textarea class="essay-area" name="q_{{ $q->question_id }}"
                      data-qid="{{ $q->question_id }}"
                      oninput="autoSaveEssay({{ $q->question_id }}, this.value)"
                      placeholder="Nhập câu trả lời...">{{ $savedAnswers[$q->question_id] ?? '' }}</textarea>
        @endif
    </div>
    @endforeach
    </form>

    {{-- Navigation + Submit --}}
    <div class="submit-bar">
        <div>
            <button class="btn btn-default" style="border-radius:8px" onclick="prevQuestion()" id="btn-prev" disabled><i class="fa fa-arrow-left"></i> Câu trước</button>
            <button class="btn btn-default" style="border-radius:8px" onclick="nextQuestion()"><i class="fa fa-arrow-right"></i> Câu sau</button>
        </div>
        <div>
            <span id="answered-count" style="color:#64748b; font-size:12px; margin-right:12px">0/{{ count($questions) }} đã trả lời</span>
            <button class="btn" style="border-radius:8px; font-weight:600; background:linear-gradient(135deg,#4f46e5,#3730a3); color:#fff; border:none; padding:8px 20px" onclick="showSubmitModal()"><i class="fa fa-send"></i> Nộp bài</button>
        </div>
    </div>

    {{-- Submit confirmation modal (in-page, works in fullscreen) --}}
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
<form id="submit-form" method="POST" action="{{ route('sv.examfinal.submit', $currentAttempt->id) }}" style="display:none">
    @csrf
    <input type="hidden" name="tab_switches" id="tab-switches-input" value="0">
</form>

<script>
const ATTEMPT_ID = {{ $currentAttempt->id }};
const TOTAL_Q = {{ count($questions) }};
const SAVE_URL = "{{ route('sv.examfinal.saveAnswer', $currentAttempt->id) }}";
const CSRF = "{{ csrf_token() }}";
let currentQ = 0;
let remaining = {{ $remainingSeconds }};
let answeredSet = new Set({!! json_encode(array_keys($savedAnswers)) !!}.map(String));

// ===================== ANTI-CHEAT =====================
let tabSwitchCount = 0;

// 1. Fullscreen enforcement
function requestFullscreen() {
    let el = document.documentElement;
    if (el.requestFullscreen) el.requestFullscreen();
    else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
    else if (el.msRequestFullscreen) el.msRequestFullscreen();
}
// Request on first interaction
document.addEventListener('click', function fsOnce() {
    requestFullscreen();
    document.removeEventListener('click', fsOnce);
}, { once: true });

// 2. Tab visibility detection
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        tabSwitchCount++;
        let warn = document.getElementById('ac-warning');
        document.getElementById('ac-switch-count').textContent = tabSwitchCount;
        document.getElementById('ac-count-badge').textContent = tabSwitchCount;
        warn.style.display = 'block';
        setTimeout(() => warn.style.display = 'none', 5000);
        document.getElementById('tab-switches-input').value = tabSwitchCount;
        // Log to server
        fetch(SAVE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ question_id: '__ac_tab_switch', answer: tabSwitchCount })
        });
    }
});

// 3. Prevent copy/paste/right-click
document.addEventListener('copy', e => e.preventDefault());
document.addEventListener('cut', e => e.preventDefault());
document.addEventListener('paste', e => e.preventDefault());
document.addEventListener('contextmenu', e => e.preventDefault());

// 4. Prevent keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Block Ctrl+C, Ctrl+V, Ctrl+A, PrintScreen, F12
    if ((e.ctrlKey && ['c','v','a','u','s'].includes(e.key.toLowerCase())) || e.key === 'F12' || e.key === 'PrintScreen') {
        e.preventDefault();
        return false;
    }
    if (e.key === 'ArrowLeft') prevQuestion();
    if (e.key === 'ArrowRight') nextQuestion();
});

// 5. Warn on window blur
window.addEventListener('blur', function() {
    tabSwitchCount++;
    document.getElementById('ac-switch-count').textContent = tabSwitchCount;
    document.getElementById('ac-count-badge').textContent = tabSwitchCount;
    document.getElementById('tab-switches-input').value = tabSwitchCount;
});
// ===================== END ANTI-CHEAT =====================

// Timer
function updateTimer() {
    if (remaining <= 0) {
        document.getElementById('timer-display').textContent = '00:00';
        document.getElementById('submit-form').submit(); // Force submit, no confirm
        return;
    }
    remaining--;
    let m = Math.floor(remaining / 60);
    let s = remaining % 60;
    let display = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    document.getElementById('timer-display').textContent = display;
    if (remaining < 300) document.getElementById('timer-box').classList.add('timer-warn');
}
setInterval(updateTimer, 1000);
updateTimer();

// Navigation
function goToQuestion(idx) {
    document.querySelectorAll('.q-panel').forEach(el => el.style.display = 'none');
    document.getElementById('q-' + idx).style.display = 'block';
    document.querySelectorAll('.q-nav-btn').forEach(el => el.classList.remove('active'));
    document.querySelector('.q-nav-btn[data-idx="' + idx + '"]').classList.add('active');
    currentQ = idx;
    document.getElementById('btn-prev').disabled = (idx === 0);
}
function prevQuestion() { if (currentQ > 0) goToQuestion(currentQ - 1); }
function nextQuestion() { if (currentQ < TOTAL_Q - 1) goToQuestion(currentQ + 1); }

// Auto-save
let saveTimeout = null;
function saveAnswer(qId, answer) {
    answeredSet.add(String(qId));
    updateAnsweredCount();
    document.querySelectorAll('.q-nav-btn').forEach(btn => {
        let idx = parseInt(btn.dataset.idx);
        if (answeredSet.has(String(qId))) btn.classList.add('answered');
    });
    if (saveTimeout) clearTimeout(saveTimeout);
    saveTimeout = setTimeout(() => {
        fetch(SAVE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ question_id: qId, answer: answer })
        }).then(r => r.json()).then(data => {
            let si = document.getElementById('save-indicator');
            si.style.display = 'block';
            setTimeout(() => si.style.display = 'none', 1500);
        }).catch(e => console.error('Auto-save failed:', e));
    }, 500);
}

function selectOption(qId, val, el) {
    if (el.closest('.tf-group')) {
        el.closest('.tf-group').querySelectorAll('.tf-label').forEach(l => l.classList.remove('selected'));
    } else {
        el.closest('.q-panel').querySelectorAll('.opt-label').forEach(l => l.classList.remove('selected'));
    }
    el.classList.add('selected');
    saveAnswer(qId, val);
    let navBtns = document.querySelectorAll('.q-nav-btn');
    navBtns[currentQ].classList.add('answered');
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
    document.getElementById('tab-switches-input').value = tabSwitchCount;
    document.getElementById('submit-form').submit();
}
</script>
@stop

@extends("trungtam.center_sv_master")
@section("page_title", $quiz->title)
@section("content")
<style>
/* === VOD Quiz Take - Compact inline player === */
.vq-wrap{max-width:760px;margin:0 auto}
.vq-header{background:linear-gradient(135deg,#10b981,#059669);border-radius:16px;padding:20px 24px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.vq-header::before{content:'';position:absolute;top:-30px;right:-30px;width:140px;height:140px;background:rgba(255,255,255,.07);border-radius:50%}
.vq-header h3{margin:0 0 4px;font-weight:800;font-size:18px;position:relative}
.vq-header-meta{display:flex;gap:16px;opacity:.8;font-size:12px;flex-wrap:wrap;position:relative}
.vq-header-meta span{display:flex;align-items:center;gap:4px}
.vq-timer{background:rgba(255,255,255,.2);border-radius:10px;padding:8px 16px;font-weight:700;font-size:20px;font-family:monospace;border:1px solid rgba(255,255,255,.3);white-space:nowrap;backdrop-filter:blur(4px)}
.vq-timer.warning{background:rgba(239,68,68,.3);animation:pulse-warn .8s infinite}
@keyframes pulse-warn{0%,100%{opacity:1}50%{opacity:.6}}

/* Lesson badge */
.vq-lesson-badge{background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:10px;padding:9px 14px;margin-bottom:16px;font-size:12px;color:#065f46;display:flex;align-items:center;gap:8px}

/* Progress */
.vq-progress-bar{background:#e2e8f0;border-radius:20px;height:7px;margin-bottom:8px;overflow:hidden}
.vq-progress-fill{background:linear-gradient(90deg,#10b981,#3b82f6);height:100%;border-radius:20px;transition:width .4s}
.vq-progress-text{font-size:11px;color:#64748b;text-align:right;margin-bottom:16px}

/* Questions */
.vq-q{background:#fff;border-radius:14px;border:1.5px solid #e2e8f0;padding:22px 24px;margin-bottom:16px;transition:all .2s}
.vq-q:hover{border-color:#a7f3d0}
.vq-q.answered{border-left:5px solid #10b981;border-color:#a7f3d0}
.vq-q-num{display:inline-flex;width:32px;height:32px;align-items:center;justify-content:center;background:#10b981;color:#fff;border-radius:9px;font-size:13px;font-weight:700;margin-right:10px;flex-shrink:0}
.vq-q-text{font-size:15px;font-weight:600;color:#1e293b;margin-bottom:16px;line-height:1.6;display:flex;align-items:flex-start;gap:0}
.vq-option{display:flex;align-items:center;padding:11px 16px;border:1.5px solid #e2e8f0;border-radius:10px;margin-bottom:8px;cursor:pointer;transition:all .15s;gap:12px}
.vq-option:hover{background:#f0fdf4;border-color:#10b981}
.vq-option.selected{background:#ecfdf5;border-color:#10b981;box-shadow:0 2px 8px rgba(16,185,129,.12)}
.vq-option input{width:18px;height:18px;accent-color:#10b981;cursor:pointer;flex-shrink:0}
.vq-option-label{font-size:14px;color:#334155;flex:1}
.vq-textarea{width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:12px 14px;font-size:14px;resize:vertical;min-height:90px;outline:none;transition:border .2s;font-family:inherit}
.vq-textarea:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.1)}
.vq-input{width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:11px 14px;font-size:14px;outline:none;transition:border .2s}
.vq-input:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.1)}

/* Submit footer */
.vq-footer{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:16px 20px;display:flex;justify-content:space-between;align-items:center;margin-top:8px}
.vq-submit-btn{padding:11px 28px;background:linear-gradient(135deg,#10b981,#059669);color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:8px}
.vq-submit-btn:hover{box-shadow:0 6px 16px rgba(16,185,129,.3);transform:translateY(-1px)}
.vq-submit-btn:disabled{opacity:.6;cursor:not-allowed;transform:none}

/* Grade method chip */
.vq-grade-chip{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700}
.gm-auto{background:#d1fae5;color:#065f46}
.gm-gv{background:#dbeafe;color:#1e40af}
.gm-ai{background:#ede9fe;color:#5b21b6}
.vq-back-btn{color:#64748b;font-size:13px;font-weight:500;display:flex;align-items:center;gap:5px;text-decoration:none}
.vq-back-btn:hover{color:#475569;text-decoration:none}

/* Matching */
.match-pool{display:flex;flex-wrap:wrap;gap:8px;padding:14px;background:#f1f5f9;border-radius:10px;margin-bottom:16px;min-height:50px}
.match-item{padding:7px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:30px;cursor:grab;font-size:13px;font-weight:500;color:#334155;user-select:none;transition:.2s}
.match-item:hover{border-color:#10b981;background:#f0fdf4}
.match-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:8px;background:#f8fafc;padding:10px 12px;border-radius:10px;border:1px dashed #e2e8f0}
.match-left{padding:8px 12px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-weight:600}
.match-drop-zone{min-height:42px;background:#fff;border:2px dashed #cbd5e1;border-radius:8px;display:flex;align-items:center;justify-content:center;padding:6px;transition:.2s}
.match-drop-zone.dragover{background:#f0fdf4;border-color:#10b981}

/* Blank inputs */
.blank-input{border:none;border-bottom:2px solid #cbd5e1;outline:none;padding:0 6px;width:100px;text-align:center;color:#10b981;font-weight:600;background:#f0fdf4;border-radius:4px;transition:.2s}
.blank-input:focus{border-bottom-color:#10b981}
.blank-select{border:1px solid #cbd5e1;border-radius:5px;padding:2px 6px;outline:none;margin:0 3px;background:#fff;cursor:pointer;color:#10b981;font-weight:600}
.complex-content{line-height:2.4;font-size:15px;color:#1e293b}
</style>

<div class="vq-wrap">

{{-- Breadcrumb --}}
<div style="font-size:12px;color:#64748b;margin-bottom:12px;display:flex;align-items:center;gap:6px">
    <a href="{{ $hvBase }}/bai-tap" style="color:#3b82f6;text-decoration:none">Bai tap</a>
    <i class="fa fa-chevron-right" style="font-size:9px"></i>
    <span>{{ $quiz->title }}</span>
</div>

{{-- Lesson badge --}}
@if($baigiang)
<div class="vq-lesson-badge">
    <i class="fa fa-video-camera" style="color:#10b981"></i>
    <span><strong>Bai giang:</strong> {{ $baigiang->ten }}</span>
    <span class="vq-grade-chip {{ $quiz->grade_method === 'ai' ? 'gm-ai' : ($quiz->grade_method === 'gv' ? 'gm-gv' : 'gm-auto') }}">
        <i class="fa fa-magic"></i>
        {{ $quiz->grade_method === 'ai' ? 'AI cham' : ($quiz->grade_method === 'gv' ? 'GV cham' : 'Tu dong') }}
    </span>
</div>
@endif

{{-- Header --}}
<form action="{{ $hvBase }}/vod-quiz/{{ $attempt->id }}/nop" method="POST" id="vodQuizForm">@csrf
<div class="vq-header" style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px">
    <div>
        <h3>{{ $quiz->title }}</h3>
        <div class="vq-header-meta">
            @php $soC = $questions->count() @endphp
            <span><i class="fa fa-list"></i> {{ $soC }} cau</span>
            <span><i class="fa fa-star"></i> Diem dat: {{ $quiz->pass_score }}/10</span>
            @if($quiz->max_attempts > 0)
            <span><i class="fa fa-refresh"></i> Max: {{ $quiz->max_attempts }} luot</span>
            @endif
        </div>
    </div>
    @if($quiz->duration_minutes > 0)
    <div class="vq-timer" id="vqTimer">{{ sprintf('%02d:%02d', $quiz->duration_minutes, 0) }}</div>
    @endif
</div>

{{-- Progress --}}
<div class="vq-progress-bar"><div class="vq-progress-fill" id="vqProgressFill" style="width:0%"></div></div>
<div class="vq-progress-text" id="vqProgressText">Hoan thanh: 0/{{ $soC }}</div>

{{-- Questions --}}
@foreach($questions as $i => $q)
<div class="vq-q" id="vq-{{ $q->id }}">
    <div class="vq-q-text">
        <span class="vq-q-num">{{ $i + 1 }}</span>
        @if(!in_array($q->type, ['DIEN_KHYET','KEO_THA','CHON_TU_DROP','KEO_THA_CHU']))
            {!! nl2br(e($q->content)) !!}
        @endif
    </div>

    @if(in_array($q->type, ['single','true_false']))
        @foreach($q->answers as $a)
        <label class="vq-option" onclick="vqSelect(this, {{ $q->id }})">
            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
            <span class="vq-option-label">{{ $a->content }}</span>
        </label>
        @endforeach

    @elseif(in_array($q->type, ['multiple','multiple_choice']))
        @foreach($q->answers as $a)
        <label class="vq-option" onclick="vqSelect(this, {{ $q->id }})">
            <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $a->id }}">
            <span class="vq-option-label">{{ $a->content }}</span>
        </label>
        @endforeach

    @elseif($q->type === 'short_answer')
        <input type="text" name="answers[{{ $q->id }}]" class="vq-input" placeholder="Nhap cau tra loi..." oninput="vqInputCheck({{ $q->id }}, this)">

    @elseif($q->type === 'long_answer')
        <textarea name="answers[{{ $q->id }}]" class="vq-textarea" placeholder="Nhap cau tra loi chi tiet..." oninput="vqInputCheck({{ $q->id }}, this)"></textarea>

    @elseif($q->type === 'matching')
        @php $lItems = $q->answers; $rPool = $q->answers->shuffle(); @endphp
        <div class="match-pool" id="vq-pool-{{ $q->id }}" data-question="{{ $q->id }}">
            @foreach($rPool as $rp)
            <div class="match-item" data-id="{{ $rp->id }}">{{ $rp->match_content ?? $rp->content }}</div>
            @endforeach
        </div>
        <div>
            @foreach($lItems as $a)
            <div class="match-row">
                <div class="match-left">{{ $a->content }}</div>
                <div class="match-drop-zone" id="vq-drop-{{ $q->id }}-{{ $a->id }}" data-answer-id="{{ $a->id }}" data-question="{{ $q->id }}">
                    <span style="color:#94a3b8;font-size:11px">Tha dap an</span>
                    <input type="hidden" name="answers[{{ $q->id }}][{{ $a->id }}]" id="vq-inp-{{ $q->id }}-{{ $a->id }}" value="">
                </div>
            </div>
            @endforeach
        </div>

    @elseif(in_array($q->type, ['DIEN_KHYET','KEO_THA','CHON_TU_DROP','KEO_THA_CHU']))
        @php
            $opts = json_decode($q->options_json, true);
            $content = $opts['content'] ?? $q->content;
            $blanks  = $opts['blanks'] ?? [];
            if (empty($blanks) && preg_match_all('/\[([^\]]+)\]/', $content, $m, PREG_OFFSET_CAPTURE)) {
                $shift = 0;
                foreach ($m[0] as $idx => $match) {
                    $fullMatch = $match[0]; $inner = $m[1][$idx][0]; $bid = "b_".$idx; $rep = '';
                    if (str_contains($inner, '|')) {
                        $parts = explode('|', $inner);
                        $rep = '<select name="answers['.$q->id.']['.$bid.']" class="blank-select" onchange="vqComplexCheck('.$q->id.')"><option value="">...</option>';
                        foreach($parts as $p) { $p=trim($p); $v=ltrim($p,'*'); $rep.='<option value="'.e($v).'">'.e($v).'</option>'; }
                        $rep .= '</select>';
                    } else {
                        $rep = '<input type="text" name="answers['.$q->id.']['.$bid.']" class="blank-input" oninput="vqComplexCheck('.$q->id.')" placeholder="...">';
                    }
                    $content = substr_replace($content, $rep, $match[1]+$shift, strlen($fullMatch));
                    $shift += strlen($rep)-strlen($fullMatch);
                }
            }
        @endphp
        <div class="complex-content">{!! $content !!}</div>
    @endif
</div>
@endforeach

{{-- Footer --}}
<div class="vq-footer">
    <a href="{{ $hvBase }}/bai-tap" class="vq-back-btn"><i class="fa fa-arrow-left"></i> Quay lai</a>
    <button type="submit" class="vq-submit-btn" id="vqSubmitBtn" onclick="return confirmSubmit()">
        <i class="fa fa-paper-plane"></i> Nop bai
    </button>
</div>

</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const VQ_TOTAL = {{ $soC }};
@if($quiz->duration_minutes > 0)
let vqSeconds = {{ $quiz->duration_minutes * 60 }};
const vqTimerEl = document.getElementById('vqTimer');
const vqInterval = setInterval(function() {
    vqSeconds--;
    if (vqSeconds <= 0) { clearInterval(vqInterval); alert('Het gio! Bai se tu dong nop.'); document.getElementById('vodQuizForm').submit(); return; }
    const m = Math.floor(vqSeconds / 60), s = vqSeconds % 60;
    vqTimerEl.textContent = (m<10?'0':'')+m+':'+(s<10?'0':'')+s;
    if (vqSeconds <= 90) vqTimerEl.classList.add('warning');
}, 1000);
@endif

function vqSelect(el, qId) {
    const qDiv = document.getElementById('vq-' + qId);
    const inp = el.querySelector('input');
    if (inp.type === 'radio') qDiv.querySelectorAll('.vq-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    setTimeout(() => { qDiv.classList.add('answered'); updateVqProgress(); }, 50);
}
function vqInputCheck(qId, el) {
    const qDiv = document.getElementById('vq-' + qId);
    el.value.trim() ? qDiv.classList.add('answered') : qDiv.classList.remove('answered');
    updateVqProgress();
}
function vqComplexCheck(qId) {
    const qDiv = document.getElementById('vq-'+qId);
    let ok = true;
    qDiv.querySelectorAll('.blank-input').forEach(i => { if(!i.value.trim()) ok=false; });
    qDiv.querySelectorAll('.blank-select').forEach(s => { if(!s.value) ok=false; });
    ok ? qDiv.classList.add('answered') : qDiv.classList.remove('answered');
    updateVqProgress();
}
function updateVqProgress() {
    const done = document.querySelectorAll('.vq-q.answered').length;
    document.getElementById('vqProgressFill').style.width = (done/VQ_TOTAL*100)+'%';
    document.getElementById('vqProgressText').textContent = 'Hoan thanh: '+done+'/'+VQ_TOTAL;
}
function confirmSubmit() {
    const done = document.querySelectorAll('.vq-q.answered').length;
    if (done < VQ_TOTAL) {
        return confirm('Ban con ' + (VQ_TOTAL - done) + ' cau chua lam. Xac nhan nop?');
    }
    return confirm('Xac nhan nop bai?');
}

// Matching drag-drop
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.match-pool').forEach(function(pool) {
        new Sortable(pool, {
            group: { name: 'match-' + pool.dataset.question, pull: 'clone', put: true },
            animation: 150, sort: false
        });
    });
    document.querySelectorAll('.match-drop-zone').forEach(function(zone) {
        new Sortable(zone, {
            group: 'match-' + zone.dataset.question, animation: 150, maxItems: 1,
            onAdd: function(evt) {
                zone.querySelectorAll('.match-item').forEach((item, i) => { if(item !== evt.item) item.remove(); });
                const aid = evt.item.dataset.id, qId = zone.dataset.question, rowId = zone.dataset.answerId;
                document.getElementById('vq-inp-'+qId+'-'+rowId).value = aid;
                vqMatchCheck(qId);
                const sp = zone.querySelector('span'); if(sp) sp.style.display='none';
            },
            onRemove: function(evt) {
                const qId = zone.dataset.question, rowId = zone.dataset.answerId;
                document.getElementById('vq-inp-'+qId+'-'+rowId).value = '';
                vqMatchCheck(qId);
                if(zone.querySelectorAll('.match-item').length===0) { const sp = zone.querySelector('span'); if(sp) sp.style.display='block'; }
            }
        });
    });
});
function vqMatchCheck(qId) {
    const qDiv = document.getElementById('vq-'+qId);
    const all = Array.from(qDiv.querySelectorAll('input[type="hidden"]')).every(i => i.value !== '');
    all ? qDiv.classList.add('answered') : qDiv.classList.remove('answered');
    updateVqProgress();
}
</script>
@endsection
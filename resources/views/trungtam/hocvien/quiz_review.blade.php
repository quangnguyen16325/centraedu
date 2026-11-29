@extends("trungtam.center_sv_master")
@section("page_title", "Xem chi tiết bài làm")
@section("content")
<style>
    .et-header {
        background: linear-gradient(135deg, #1e293b, #334155);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .et-score-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 12px 20px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .et-question {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        padding: 30px;
        margin-bottom: 24px;
        position: relative;
    }

    .et-question.correct {
        border-left: 6px solid #10b981;
        background: #f0fdf4;
    }

    .et-question.incorrect {
        border-left: 6px solid #ef4444;
        background: #fef2f2;
    }

    .et-question.pending {
        border-left: 6px solid #f59e0b;
        background: #fffbeb;
    }

    .et-question-num {
        display: inline-flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        background: #475569;
        color: #fff;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        margin-right: 12px;
    }

    .et-option {
        display: flex;
        align-items: center;
        padding: 14px 20px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 10px;
        gap: 14px;
        background: #fff;
        opacity: 0.8;
    }

    .et-option.selected {
        border-width: 2px;
        opacity: 1;
    }

    .et-option.is-correct {
        border-color: #10b981;
        background: #d1fae5;
        color: #065f46;
        opacity: 1;
    }

    .et-option.is-wrong {
        border-color: #ef4444;
        background: #fee2e2;
        color: #991b1b;
        opacity: 1;
    }

    .feedback-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .badge-correct {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-wrong {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .ai-quiz-card {
        background: #FFFFFF;
        border: 1px solid #BFDBFE;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(30, 58, 138, 0.08);
        font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
    }
    .ai-quiz-head {
        background: linear-gradient(120deg, #0F172A 0%, #1E3A8A 60%, #2563EB 100%);
        color: #FFFFFF;
        padding: 16px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .ai-quiz-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ai-quiz-head-icon {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #EFF6FF;
        border: 2px solid rgba(255, 255, 255, 0.55);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .ai-quiz-head-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .ai-quiz-head h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #FFFFFF;
    }
    .ai-quiz-head p {
        margin: 2px 0 0;
        font-size: 12.5px;
        color: #DBEAFE;
    }
    .ai-quiz-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .ai-quiz-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 16px;
        border-radius: 10px;
        border: 0;
        background: #FFFFFF;
        color: #1E3A8A;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none !important;
        transition: background-color 0.15s ease, transform 0.12s ease;
    }
    .ai-quiz-btn:hover:not(:disabled) {
        background: #EFF6FF;
        color: #1E3A8A;
    }
    .ai-quiz-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }
    .ai-quiz-btn--ghost {
        background: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.28);
    }
    .ai-quiz-btn--ghost:hover:not(:disabled) {
        background: rgba(255, 255, 255, 0.24);
        color: #FFFFFF;
    }
    .ai-quiz-body {
        padding: 20px 22px;
    }
    .ai-quiz-summary {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-left: 4px solid #2563EB;
        border-radius: 11px;
        padding: 14px 16px;
        font-size: 14px;
        line-height: 1.65;
        color: #0F172A;
        margin-bottom: 16px;
    }
    .ai-quiz-topics {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .ai-quiz-topic-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #FEF2F2;
        color: #B91C1C;
        border: 1px solid #FECACA;
        font-size: 12px;
        font-weight: 600;
    }
    .ai-quiz-fb-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }
    .ai-quiz-fb-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .ai-quiz-fb-q {
        font-size: 13.5px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 8px;
    }
    .ai-quiz-fb-compare {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 12.5px;
    }
    .ai-quiz-ans-wrong {
        padding: 3px 10px;
        border-radius: 7px;
        background: #FEE2E2;
        color: #991B1B;
        font-weight: 600;
    }
    .ai-quiz-ans-right {
        padding: 3px 10px;
        border-radius: 7px;
        background: #D1FAE5;
        color: #065F46;
        font-weight: 600;
    }
    .ai-quiz-fb-reason {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.6;
        margin-bottom: 8px;
    }
    .ai-quiz-fb-tip {
        font-size: 12.8px;
        color: #1E3A8A;
        background: #EFF6FF;
        border-radius: 8px;
        padding: 8px 12px;
        line-height: 1.5;
    }
    .ai-quiz-docs {
        border-top: 1px solid #E2E8F0;
        padding-top: 14px;
    }
    .ai-quiz-doc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 10px;
        margin-top: 8px;
    }
    .ai-quiz-doc-card {
        padding: 10px 12px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #DBEAFE;
        font-size: 12px;
    }
</style>

<div class="et-header">
    <div>
        <h4 style="margin:0 0 4px;font-weight:700">Chi tiết bài làm: {{ $quiz->title }}</h4>
        <p style="margin:0;opacity:.75;font-size:13px">{{ $quiz->ten_lop }} · Nộp lúc: {{ date('H:i d/m/Y',
            strtotime($attempt->submitted_at)) }}</p>
    </div>
    <div class="et-score-box">
        <div style="font-size:12px;opacity:0.8">ĐIỂM SỐ</div>
        <div style="font-size:24px;font-weight:800">{{ number_format($attempt->score, 2) }} / {{ $quiz->total_score }}
        </div>
    </div>
</div>

{{-- AI Quiz Error Analysis Coach --}}
@php
    $aiHvBase = $hvBase ?? (config('app.is_center') ? '/hoc-vien' : '/sv/center');
    $aiTutorAskUrl = $aiHvBase . '/ai-tutor?class_id=' . urlencode((string)($quiz->center_lhp_id ?? ''))
        . '&attempt_id=' . urlencode((string)$attempt->id)
        . '&prompt=' . urlencode('Hãy giúp mình ôn lại các lỗi sai trong bài "' . ($quiz->title ?? 'Quiz') . '"');
@endphp
<div class="ai-quiz-card" id="aiQuizCoachCard">
    <div class="ai-quiz-head">
        <div class="ai-quiz-head-left">
            <span class="ai-quiz-head-icon">
                <img src="{{ asset('images/centra/ai-tutor-avatar-sm.webp') }}" alt="Centra AI Coach">
            </span>
            <div>
                <h5>Phân tích lỗi sai bằng AI (Centra AI Coach)</h5>
                <p>Chẩn đoán điểm yếu kiến thức, giải thích sâu từng câu sai &amp; gợi ý mục giáo trình PDF cần ôn</p>
            </div>
        </div>
        <div class="ai-quiz-actions">
            <button type="button" id="aiAnalyzeBtn" class="ai-quiz-btn">
                <i class="fa fa-bolt" aria-hidden="true"></i>
                <span id="aiAnalyzeBtnLabel">{{ !empty($cachedAiAnalysis) ? 'Phân tích lại bằng AI' : 'Phân tích lỗi sai bằng AI' }}</span>
            </button>
            <a href="{{ $aiTutorAskUrl }}" class="ai-quiz-btn ai-quiz-btn--ghost">
                <i class="fa fa-comments-o" aria-hidden="true"></i>
                <span>Hỏi thêm Trợ lý AI</span>
            </a>
        </div>
    </div>
    <div class="ai-quiz-body" id="aiQuizBody">
        <div id="aiQuizNotice" style="display:none;margin-bottom:14px;padding:10px 14px;border-radius:10px;background:#FFFBEB;border:1px solid #FDE68A;color:#92400E;font-size:13px;font-weight:600;"></div>
        <div id="aiQuizPlaceholder" style="{{ !empty($cachedAiAnalysis) ? 'display:none;' : '' }}text-align:center;padding:12px 10px;color:#64748B;font-size:13.5px;">
            Bấm <strong>"Phân tích lỗi sai bằng AI"</strong> để AI tổng hợp nguyên nhân sai, mẹo ghi nhớ và tự động trích xuất đoạn giáo trình PDF của lớp liên quan.
        </div>
        <div id="aiQuizResult"></div>
    </div>
</div>

{{-- Teacher Feedback --}}
@php
    $teacherFeedback = $attempt->teacher_feedback ?? null;
@endphp
@if($teacherFeedback)
<div
    style="background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1.5px solid #86efac; border-radius:18px; padding:25px; margin-bottom:24px; box-shadow:0 4px 6px rgba(0,0,0,.02)">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px">
        <div
            style="width:40px; height:40px; border-radius:12px; background:#10b981; display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px">
            <i class="fa fa-commenting"></i>
        </div>
        <h5 style="margin:0; font-size:17px; font-weight:700; color:#166534">Góp ý từ giảng viên</h5>
    </div>
    <div
        style="font-size:15px; color:#065f46; line-height:1.7; white-space:pre-wrap; background:rgba(255,255,255,0.6); padding:15px; border-radius:12px; border:1px solid rgba(16,185,129,0.3)">
        {{ $teacherFeedback }}</div>
</div>
@endif

@foreach($questions as $i => $q)
@php
$manualTypes = ['long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE', 'VIDEO'];
$isManual = in_array($q->type, $manualTypes);
$submitted = $submittedAnswers[$q->id] ?? null;
$isCorrect = false;

if (!$isManual) {

if (in_array($q->type, ['single', 'true_false', 'multiple', 'multiple_choice'])) {
$correctIds = [];
foreach ($q->answers as $a) { if ($a->is_correct) $correctIds[] = $a->id; }

if (is_array($submitted)) {
$subInts = array_map('intval', $submitted);
sort($subInts); sort($correctIds);
$isCorrect = ($subInts === $correctIds);
} else {
$isCorrect = (in_array((int)$submitted, $correctIds));
}

} elseif (in_array($q->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'])) {
$optsBadge = json_decode($q->options_json, true) ?: [];
$extBadge = $optsBadge['extracted_answers'] ?? [];
$contentBadge = $optsBadge['content'] ?? $q->content;
$matchOk = true;

if (preg_match_all('/\[([^\]]+)\]/', $contentBadge, $matches)) {
foreach ($matches[1] as $idx => $inner) {
$bid = "b_" . $idx;
$ans = trim($submitted[$bid] ?? '');
$correct = isset($extBadge[$idx]) ? $extBadge[$idx] : '';

if (!$correct) {
if (str_contains($inner, '|')) {
foreach(explode('|', $inner) as $p) {
$tp = trim($p);
if (str_starts_with($tp, '*')) { $correct = trim(substr($tp, 1)); break; }
}
} else {
$correct = trim($inner);
}
}

if (trim(mb_strtolower($ans)) !== trim(mb_strtolower($correct ?? ''))) { $matchOk = false; break; }
}
}

$isCorrect = $matchOk;

} elseif ($q->type === 'matching') {
$matchOk = true;
if (!is_array($submitted)) $matchOk = false;
else {
foreach ($q->answers as $a) {
if (!isset($submitted[$a->id]) || (int)$submitted[$a->id] !== $a->id) { $matchOk = false; break; }
}
}
$isCorrect = $matchOk;
} elseif ($q->type === 'VUNG_NONG') {
$optsVN = json_decode($q->options_json, true) ?: [];
$coordsVN = $optsVN['coords'] ?? [];

if (is_array($submitted) && isset($submitted['x'], $submitted['y'])) {
foreach ($coordsVN as $c) {
if (sqrt(pow($submitted['x']-$c['x'],2)+pow($submitted['y']-$c['y'],2)) <= ($c['r']??5)) { $isCorrect=true; break; } } }
    } } @endphp <div class="et-question {{ $isManual ? 'pending' : ($isCorrect ? 'correct' : 'incorrect') }}">

    @if($isManual)
    <span class="feedback-badge badge-pending">Đang chờ chấm</span>
    @else
    <span class="feedback-badge {{ $isCorrect ? 'badge-correct' : 'badge-wrong' }}">
        {{ $isCorrect ? 'Chính xác' : 'Chưa đúng' }}
    </span>
    @endif

    <div class="et-question-text" style="font-size:16px;font-weight:600;margin-bottom:20px">
        <span class="et-question-num">{{ $i + 1 }}</span>

        @if(!in_array($q->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU']))
        {!! nl2br(e($q->content)) !!}
        @endif

    </div>

    @if($q->type === 'single' || $q->type === 'true_false' || $q->type === 'multiple' || $q->type === 'multiple_choice')
    @foreach($q->answers as $a)
    @php
    $isSelected = is_array($submitted) ? in_array($a->id, $submitted) : ((int)$submitted === $a->id);
    $class = '';
    if ($isSelected && !$a->is_correct) $class = 'is-wrong selected';
    if ($a->is_correct) $class = 'is-correct';
    if ($isSelected && $a->is_correct) $class = 'is-correct selected';
    @endphp
    <div class="et-option {{ $class }}">
        <i
            class="fa {{ $isSelected ? ($q->type === 'single' ? 'fa-dot-circle-o' : 'fa-check-square') : ($q->type === 'single' ? 'fa-circle-o' : 'fa-square-o') }}"></i>
        <span class="et-option-label">{{ $a->content }}</span>
        @if($isSelected && !$a->is_correct) <i class="fa fa-times-circle" title="Bạn chọn sai"></i> @endif
        @if($a->is_correct) <i class="fa fa-check-circle" title="Đáp án đúng"></i> @endif
    </div>
    @endforeach

    @elseif($q->type === 'short_answer' || $q->type === 'long_answer')
    <div style="padding:15px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0">
        <div style="font-size:12px; color:#64748b; margin-bottom:8px">BÀI LÀM CỦA BẠN:</div>
        <div style="font-size:15px; color:#1e293b">{!! nl2br(e($submitted ?: '(Không có câu trả lời)')) !!}</div>
    </div>

    @if(!$isManual && !empty($q->answers))
    <div style="margin-top:10px; color:#059669; font-size:14px">
        <i class="fa fa-info-circle"></i> Đáp án gợi ý:
        @foreach($q->answers as $ans) @if($ans->is_correct) <strong>{{ $ans->content }}</strong> @endif @endforeach
    </div>
    @endif

    @elseif($q->type === 'GHI_AM')
    <div style="padding:15px; background:#f8fafc; border-radius:12px">
        <audio src="{{ $submitted }}" controls style="width:100%"></audio>
    </div>
    @elseif(in_array($q->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU']))
    @php
    $opts = json_decode($q->options_json, true) ?: [];
    $content = render_safe_html((string) ($opts['content'] ?? $q->content ?? ''));
    $extracted = $opts['extracted_answers'] ?? [];

    if (preg_match_all('/\[([^\]]+)\]/', $content, $matches, PREG_OFFSET_CAPTURE)) {
    $offsetShift = 0;
    foreach ($matches[0] as $idx => $match) {
    $fullMatch = $match[0];
    $inner = $matches[1][$idx][0];
    $bid = "b_" . $idx;
    $ans = trim((string) ($submitted[$bid] ?? ''));
    $correct = '';

    if (isset($extracted[$idx])) {
    $correct = (string) $extracted[$idx];
    } else {

    if (str_contains($inner, '|')) {
    $parts = explode('|', $inner);
    foreach($parts as $p) {
    $tp = trim($p);

    if (str_starts_with($tp, '*')) {
    $correct = trim(substr($tp, 1));
    break;
    }

    }
    } else {
    $correct = trim($inner);
    }
    }

    $isRight = (trim(mb_strtolower($ans)) === trim(mb_strtolower($correct)));
    $color = $isRight ? '#059669' : '#dc2626';
    $replacement = '<span style="border-bottom:2px solid '.$color.'; font-weight:700; color:'.$color.'; padding:0 4px"
        title="Đáp án đúng: '.e($correct).'">'.e($ans ?: '___').'</span>';
    if (!$isRight) $replacement .= ' <small style="color:#059669">('. e($correct) .')</small>';
    $content = substr_replace($content, $replacement, $match[1] + $offsetShift, strlen($fullMatch));
    $offsetShift += strlen($replacement) - strlen($fullMatch);
    }
    }
    @endphp
    <div style="line-height:2.2; font-size:16px; color:#334155">
        {!! $content !!}
    </div>
    @elseif($q->type === 'matching')
    <div style="display:flex; flex-direction:column; gap:10px">
        @foreach($q->answers as $a)

        @php
        $userMatchId = isset($submitted[$a->id]) ? (int)$submitted[$a->id] : null;
        $isPairCorrect = ($userMatchId === (int)$a->id);
        $matchAns = $q->answers->firstWhere('id', $userMatchId);
        @endphp

        <div
            style="display:grid; grid-template-columns: 1fr 40px 1fr; align-items:center; background:#f8fafc; padding:12px 16px; border-radius:12px; border:1px solid {{ $isPairCorrect ? '#10b981' : '#ef4444' }}">
            <div style="font-weight:600; color:#1e293b">{{ $a->content }}</div>
            <div style="text-align:center; color:#94a3b8"><i class="fa fa-long-arrow-right"></i></div>
            <div style="font-weight:500; color:{{ $isPairCorrect ? '#059669' : '#dc2626' }}">
                {{ $matchAns ? ($matchAns->match_content ?: $matchAns->content) : '(Chưa chọn)' }}

                @if(!$isPairCorrect)
                <div style="font-size:11px; color:#059669; margin-top:2px; font-weight:400">→ Đáp án đúng: {{
                    $a->match_content ?: $a->content }}</div>
                @endif

            </div>
        </div>
        @endforeach
    </div>

    @elseif($q->type === 'GHI_AM')
    <div style="background:#f8fafc;padding:15px;border-radius:12px;border:1px solid #e2e8f0">
        <p style="font-size:12px;color:#64748b;margin-bottom:8px">Bản ghi âm bài làm của bạn:</p>

        @if($submitted && is_string($submitted))
        <audio src="{{ $submitted }}" controls style="width:100%"></audio>
        @else
        <div style="color:#94a3b8;font-style:italic">Bạn không có bản ghi âm nào.</div>
        @endif

    </div>
    @elseif($q->type === 'TAI_FILE')
    <div
        style="background:#f0f9ff;padding:15px;border-radius:12px;border:1px dashed #3b82f6;display:flex;align-items:center;gap:12px">
        <div style="font-size:24px;color:#3b82f6"><i class="fa fa-file-pdf-o"></i></div>
        <div style="flex:1">
            <div style="font-weight:700;color:#1e40af">Tệp tin bạn đã nộp</div>

            @if($submitted && is_string($submitted))
            <a href="{{ $submitted }}" target="_blank"
                style="font-size:13px;color:#3b82f6;text-decoration:underline">Xem hoặc Tải xuống bài làm</a>
            @else
            <div style="color:#94a3b8;font-style:italic">Bạn chưa nộp tệp tin nào.</div>
            @endif

        </div>
    </div>
    @elseif($q->type === 'VUNG_NONG')
    @php $opts = json_decode($q->options_json, true) ?: []; @endphp
    <div style="position:relative;display:inline-block">
        <img src="{{ $opts['image'] ?? '' }}" style="max-width:100%;border-radius:12px;border:1px solid #e2e8f0">

        @if(is_array($submitted) && isset($submitted['x'], $submitted['y']))
        <div
            style="position:absolute;left:{{ $submitted['x'] }}%;top:{{ $submitted['y'] }}%;width:24px;height:24px;border:3px solid #3b82f6;border-radius:50%;background:rgba(59,130,246,0.3);transform:translate(-50%,-50%)">
        </div>
        @endif

        @if(isset($opts['coords']) && is_array($opts['coords']))
        @foreach($opts['coords'] as $c)
        <div
            style="position:absolute;left:{{ $c['x'] }}%;top:{{ $c['y'] }}%;width:{{ ($c['r']??5)*2 }}%;height:{{ ($c['r']??5)*2 }}%;border:2px dashed #10b981;border-radius:50%;transform:translate(-50%,-50%);pointer-events:none">
        </div>
        @endforeach
        @endif

    </div>
    <div style="margin-top:10px;font-size:12px;color:#64748b">
        <i class="fa fa-info-circle"></i> Vòng chấm xanh là vị trí bạn chọn. Đường nét đứt xanh lá là khu vực đáp án
        đúng.
    </div>

    @elseif(in_array($q->type, ['long_answer', 'short_answer', 'TL_DAI', 'TL_NGAN']))
    <div style="padding:15px; background:#f8fafc; border-radius:12px; color:#334155; white-space:pre-wrap">{{ $submitted
        ?: '(Không trả lời)' }}</div>
    @else
    <div style="padding:15px; background:#f8fafc; border-radius:12px; font-style:italic; color:#64748b">
        (Phần hiển thị chi tiết cho loại câu hỏi {{ $q->type }} đang được cập nhật)
    </div>
    @endif

    </div>
    @endforeach

    <div style="margin-top:30px; text-align:center; padding-bottom:50px">
        <a href="{{ $aiHvBase }}/quiz" class="btn btn-default" style="padding:12px 30px; border-radius:12px">Quay lại danh
            sách</a>
        <a href="{{ $aiHvBase }}/quiz/{{ $quiz->id }}" class="btn btn-primary"
            style="padding:12px 30px; border-radius:12px; margin-left:10px">Làm lại bài này</a>
    </div>

<script>
(function () {
    'use strict';

    const analyzeBtn = document.getElementById('aiAnalyzeBtn');
    const analyzeBtnLabel = document.getElementById('aiAnalyzeBtnLabel');
    const noticeEl = document.getElementById('aiQuizNotice');
    const placeholderEl = document.getElementById('aiQuizPlaceholder');
    const resultEl = document.getElementById('aiQuizResult');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const analyzeUrl = @json($aiHvBase . '/quiz/attempt/' . $attempt->id . '/ai-analyze');
    const initialAnalysis = @json($cachedAiAnalysis ?? null);
    let cooldownTimer = null;
    let isLimitReached = false;

    const showNotice = (msg) => {
        if (!noticeEl) return;
        if (!msg) {
            noticeEl.style.display = 'none';
            noticeEl.textContent = '';
            return;
        }
        noticeEl.textContent = msg;
        noticeEl.style.display = 'block';
    };

    const formatMmSs = (sec) => {
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        return m > 0 ? (m + ':' + String(s).padStart(2, '0')) : (s + 's');
    };

    const syncButtonGuard = (data) => {
        if (!analyzeBtn || !analyzeBtnLabel || !data) return;
        if (cooldownTimer) {
            clearInterval(cooldownTimer);
            cooldownTimer = null;
        }

        if (data.limit_reached) {
            isLimitReached = true;
            analyzeBtn.disabled = true;
            analyzeBtnLabel.textContent = 'Đã hết lượt phân tích lại';
            return;
        }

        isLimitReached = false;
        let remaining = Number(data.cooldown_remaining || 0);
        const leftText = (typeof data.regenerations_left === 'number')
            ? ' (còn ' + data.regenerations_left + ' lượt)'
            : '';

        if (remaining > 0) {
            analyzeBtn.disabled = true;
            analyzeBtnLabel.textContent = 'Phân tích lại (' + formatMmSs(remaining) + ')';
            cooldownTimer = setInterval(() => {
                remaining -= 1;
                if (remaining <= 0) {
                    clearInterval(cooldownTimer);
                    cooldownTimer = null;
                    analyzeBtn.disabled = false;
                    analyzeBtnLabel.textContent = 'Phân tích lại bằng AI' + leftText;
                } else {
                    analyzeBtnLabel.textContent = 'Phân tích lại (' + formatMmSs(remaining) + ')';
                }
            }, 1000);
        } else {
            analyzeBtn.disabled = false;
            analyzeBtnLabel.textContent = 'Phân tích lại bằng AI' + leftText;
        }
    };

    const esc = (str) => String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const renderAnalysis = (data) => {
        if (!data) return;
        placeholderEl.style.display = 'none';
        showNotice('');

        let html = '';
        html += '<div class="ai-quiz-summary">' + esc(data.summary) + '</div>';

        if (Array.isArray(data.weak_topics) && data.weak_topics.length > 0) {
            html += '<div class="ai-quiz-topics">';
            html += '<span style="font-size:12px;font-weight:700;color:#475569;">Chủ điểm cần ôn tập:</span>';
            data.weak_topics.forEach((topic) => {
                html += '<span class="ai-quiz-topic-pill"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> ' + esc(topic) + '</span>';
            });
            html += '</div>';
        }

        if (Array.isArray(data.question_feedback) && data.question_feedback.length > 0) {
            html += '<div class="ai-quiz-fb-list">';
            data.question_feedback.forEach((item) => {
                html += '<div class="ai-quiz-fb-item">';
                html += '<div class="ai-quiz-fb-q">Câu ' + esc(item.number) + ': ' + esc(item.question) + '</div>';
                html += '<div class="ai-quiz-fb-compare">';
                html += '<span class="ai-quiz-ans-wrong"><i class="fa fa-times" aria-hidden="true"></i> Bạn chọn: ' + esc(item.student_answer) + '</span>';
                html += '<span class="ai-quiz-ans-right"><i class="fa fa-check" aria-hidden="true"></i> Đáp án đúng: ' + esc(item.correct_answer) + '</span>';
                html += '</div>';
                html += '<div class="ai-quiz-fb-reason">' + esc(item.reason) + '</div>';
                html += '<div class="ai-quiz-fb-tip"><strong><i class="fa fa-lightbulb-o" aria-hidden="true"></i> Mẹo ghi nhớ:</strong> ' + esc(item.tip) + '</div>';
                html += '</div>';
            });
            html += '</div>';
        }

        if (Array.isArray(data.recommended_docs) && data.recommended_docs.length > 0) {
            html += '<div class="ai-quiz-docs">';
            html += '<div style="font-size:12.5px;font-weight:700;color:#1E3A8A;"><i class="fa fa-book" aria-hidden="true"></i> Giáo trình PDF trong lớp nên xem lại (RAG)</div>';
            html += '<div class="ai-quiz-doc-grid">';
            data.recommended_docs.forEach((doc, idx) => {
                const hasSection = doc.section && doc.section !== doc.title;
                const heading = hasSection ? doc.section : doc.title;
                html += '<div class="ai-quiz-doc-card">';
                html += '<div style="font-weight:700;color:#0F172A;margin-bottom:3px;"><span style="display:inline-flex;align-items:center;justify-content:center;width:19px;height:19px;border-radius:5px;background:#1E3A8A;color:#fff;font-size:10.5px;margin-right:6px;">' + (idx + 1) + '</span>' + esc(heading) + '</div>';
                if (hasSection) {
                    html += '<div style="font-size:11px;color:#64748B;margin-bottom:5px;"><i class="fa fa-file-pdf-o" style="color:#DC2626;margin-right:4px;" aria-hidden="true"></i>' + esc(doc.title) + '</div>';
                }
                html += '<div style="color:#475569;line-height:1.45;">' + esc(doc.snippet) + '</div>';
                html += '</div>';
            });
            html += '</div></div>';
        }

        html += '<div style="margin-top:12px;font-size:11.5px;color:#94A3B8;text-align:right;">Phân tích tự động bởi Centra AI Coach</div>';

        resultEl.innerHTML = html;
        syncButtonGuard(data);
    };

    if (initialAnalysis) {
        renderAnalysis(initialAnalysis);
    }

    let hasAnalyzed = Boolean(initialAnalysis);
    analyzeBtn?.addEventListener('click', async () => {
        if (isLimitReached || analyzeBtn.disabled) return;
        analyzeBtn.disabled = true;
        analyzeBtnLabel.textContent = 'Đang phân tích lỗi sai...';
        showNotice('');

        try {
            const res = await fetch(analyzeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ force: hasAnalyzed }),
            });
            const json = await res.json();
            if (res.status === 429 || json.rate_limited) {
                showNotice(json.message || 'Vui lòng đợi một lát trước khi phân tích lại.');
                syncButtonGuard({
                    limit_reached: Boolean(json.limit_reached),
                    cooldown_remaining: Number(json.retry_after || 0),
                });
                return;
            }
            if (!res.ok || !json.ok) {
                throw new Error(json.message || 'Không thể phân tích bài làm.');
            }
            hasAnalyzed = true;
            renderAnalysis(json.data);
        } catch (err) {
            showNotice(err.message || 'Không thể phân tích bài làm.');
            analyzeBtn.disabled = false;
            analyzeBtnLabel.textContent = hasAnalyzed ? 'Phân tích lại bằng AI' : 'Thử phân tích lại';
        }
    });
})();
</script>

    @endsection
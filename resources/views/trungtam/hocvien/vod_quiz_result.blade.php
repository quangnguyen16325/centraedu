@extends("trungtam.center_sv_master")
@section("page_title", "Ket qua: " . $quiz->title)
@section("content")
<style>
    .vqr-wrap {
        max-width: 760px;
        margin: 0 auto
    }

    .vqr-hero {
        border-radius: 20px;
        padding: 32px;
        text-align: center;
        margin-bottom: 24px;
        color: #fff;
        position: relative;
        overflow: hidden
    }

    .vqr-hero.pass {
        background: linear-gradient(135deg, #10b981, #059669)
    }

    .vqr-hero.fail {
        background: linear-gradient(135deg, #ef4444, #dc2626)
    }

    .vqr-hero.pending {
        background: linear-gradient(135deg, #f59e0b, #d97706)
    }

    .vqr-hero::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 160px;
        height: 160px;
        background: rgba(255, 255, 255, .08);
        border-radius: 50%
    }

    .vqr-score {
        font-size: 56px;
        font-weight: 900;
        margin: 8px 0
    }

    .vqr-label {
        font-size: 14px;
        opacity: .85;
        margin-bottom: 16px
    }

    .vqr-stats {
        display: flex;
        justify-content: center;
        gap: 24px;
        flex-wrap: wrap
    }

    .vqr-stat {
        text-align: center
    }

    .vqr-stat-val {
        font-size: 20px;
        font-weight: 800
    }

    .vqr-stat-lbl {
        font-size: 11px;
        opacity: .7
    }

    .vqr-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap
    }

    .vqr-btn {
        padding: 10px 22px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: .2s;
        cursor: pointer;
        border: none
    }

    .vqr-btn-retry {
        background: rgba(255, 255, 255, .2);
        color: #fff;
        border: 1.5px solid rgba(255, 255, 255, .4)
    }

    .vqr-btn-retry:hover {
        background: rgba(255, 255, 255, .3);
        color: #fff;
        text-decoration: none
    }

    .vqr-btn-back {
        background: rgba(255, 255, 255, .15);
        color: #fff;
        border: 1.5px solid rgba(255, 255, 255, .3)
    }

    .vqr-btn-back:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
        text-decoration: none
    }

    /* Q review */
    .vqr-review-q {
        background: #fff;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        padding: 20px 22px;
        margin-bottom: 14px
    }

    .vqr-review-q.correct-q {
        border-left: 5px solid #10b981;
        border-color: #a7f3d0
    }

    .vqr-review-q.wrong-q {
        border-left: 5px solid #ef4444;
        border-color: #fca5a5
    }

    .vqr-review-q.manual-q {
        border-left: 5px solid #f59e0b;
        border-color: #fcd34d
    }

    .vqr-q-num {
        display: inline-flex;
        width: 28px;
        height: 28px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        margin-right: 8px;
        flex-shrink: 0
    }

    .vqr-ans {
        padding: 7px 12px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px
    }

    .vqr-ans.user-correct {
        background: #d1fae5;
        color: #065f46;
        font-weight: 600
    }

    .vqr-ans.user-wrong {
        background: #fee2e2;
        color: #991b1b;
        font-weight: 600
    }

    .vqr-ans.correct-ans {
        background: #dbeafe;
        color: #1e40af
    }

    .vqr-explain {
        margin-top: 8px;
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 8px;
        border-left: 3px solid #e2e8f0;
        font-size: 12px;
        color: #64748b;
        font-style: italic
    }
</style>

<div class="vqr-wrap">

    @php
    $totalQ = $questions->count();
    $hasEssay = in_array(true, $questions->map(fn($q) => in_array($q->type,
    \App\Handler\Center\Quiz\QuizHandler::MANUAL_GRADING_TYPES))->toArray());
    @endphp

    {{-- Hero --}}
    <div class="vqr-hero {{ $hasEssay && !$passed ? 'pending' : ($passed ? 'pass' : 'fail') }}">
        @if($hasEssay)
        <div style="font-size:36px;margin-bottom:8px">⏳</div>
        <div class="vqr-score" style="font-size:32px">Cho cham...</div>
        <div class="vqr-label">Co cau tu luan — Giao vien / AI se cham va tra ket qua sau</div>
        @else
        <div style="font-size:36px;margin-bottom:8px">{{ $passed ? '🎉' : '💪' }}</div>
        <div class="vqr-score">{{ number_format($attempt->score, 1) }}<span style="font-size:20px">/10</span></div>
        <div class="vqr-label">{{ $passed ? 'Chuc mung! Ban da qua bai kiem tra' : 'Ban chua dat diem toi thieu. Co the
            lam lai!' }}</div>
        @endif
        <div class="vqr-stats" style="margin-top:12px">
            <div class="vqr-stat">
                <div class="vqr-stat-val">{{ $attempt->correct_count }}/{{ $totalQ }}</div>
                <div class="vqr-stat-lbl">Dung</div>
            </div>
            <div class="vqr-stat">
                <div class="vqr-stat-val">{{ $quiz->pass_score }}</div>
                <div class="vqr-stat-lbl">Diem dat</div>
            </div>
            <div class="vqr-stat">
                <div class="vqr-stat-val">{{ $totalAttempts }}</div>
                <div class="vqr-stat-lbl">Lan lam</div>
            </div>
        </div>
        <div class="vqr-actions">
            <a href="{{ $hvBase }}/bai-tap" class="vqr-btn vqr-btn-back"><i class="fa fa-arrow-left"></i> Ve Bai tap</a>
            @if(!$passed && $canRetry)
            <a href="{{ $hvBase }}/vod-quiz/{{ $quiz->id }}" class="vqr-btn vqr-btn-retry"><i class="fa fa-refresh"></i>
                Lam lai</a>
            @endif
            @if($baigiang)
            <a href="{{ $hvBase }}/bai-giang/{{ $baigiang->id ?? '' }}" class="vqr-btn vqr-btn-back"><i
                    class="fa fa-video-camera"></i> Ve bai giang</a>
            @endif
        </div>
    </div>
</div>

{{-- Teacher Feedback --}}
@php
    $teacherFeedback = $attempt->teacher_feedback ?? null;
@endphp
@if($teacherFeedback)
<div
    style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1.5px solid #86efac;border-radius:14px;padding:20px;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
        <div
            style="width:36px;height:36px;border-radius:10px;background:#10b981;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px">
            <i class="fa fa-commenting"></i>
        </div>
        <div style="font-size:15px;font-weight:700;color:#166534">Góp ý từ giảng viên</div>
    </div>
    <div
        style="font-size:14px;color:#065f46;line-height:1.6;white-space:pre-wrap;background:rgba(255,255,255,0.5);padding:12px;border-radius:8px;border:1px solid rgba(16,185,129,0.2)">
        {{ $teacherFeedback }}</div>
</div>
@endif

{{-- AI Grading Status --}}
@if($aiStatus === 'processing' || $aiStatus === 'pending')
<div
    style="background:linear-gradient(135deg,#ede9fe,#ddd6fe);border:1.5px solid #c4b5fd;border-radius:14px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px">
    <div
        style="width:40px;height:40px;border-radius:11px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0">
        <i class="fa fa-magic"></i>
    </div>
    <div>
        <div style="font-size:14px;font-weight:700;color:#5b21b6">AI dang cham diem...</div>
        <div style="font-size:12px;color:#7c3aed">
            Cac cau tu luan dang duoc AI phan tich. Trang se tu lam moi sau vai giy.
        </div>
    </div>
    <div style="margin-left:auto">
        <script>setTimeout(function () { window.location.reload() }, 5000);</script>
        <div style="color:#7c3aed;font-size:11px"><i class="fa fa-spinner fa-spin"></i> 5s...</div>
    </div>
</div>
@elseif($aiStatus === 'done' && !empty($aiGrades))
<div
    style="background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:14px;padding:13px 18px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#065f46">
    <i class="fa fa-check-circle" style="color:#10b981;font-size:16px"></i>
    <strong>AI da cham diem xong!</strong> Ket qua da duoc cap nhat — {{ count($aiGrades) }} cau.
</div>
@elseif($aiStatus === 'failed')
<div
    style="background:#fef2f2;border:1.5px solid #fca5a5;border-radius:14px;padding:13px 18px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#991b1b">
    <i class="fa fa-exclamation-triangle" style="color:#ef4444"></i>
    AI khong the cham diem — Giao vien se cham thu cong.
</div>
@endif
{{-- Review Questions --}}
@php $submittedSync = $submitted; @endphp
<div style="font-size:16px;font-weight:700;color:#1e293b;margin-bottom:12px"><i class="fa fa-list-alt"
        style="color:#10b981;margin-right:8px"></i>Xem lai bai lam</div>

@foreach($questions as $i => $q)
@php
$isManual = in_array($q->type, \App\Handler\Center\Quiz\QuizHandler::MANUAL_GRADING_TYPES);
$userAns = $submittedSync[$q->id] ?? null;
$correctAns = $q->answers->where('is_correct', 1)->pluck('id')->toArray();
$userIds = is_array($userAns) ? array_map('intval', $userAns) : ($userAns ? [(int)$userAns] : []);
sort($userIds); sort($correctAns);
$isCorrect = !$isManual && ($userIds === $correctAns) && !empty($correctAns);
$qClass = $isManual ? 'manual-q' : ($isCorrect ? 'correct-q' : 'wrong-q');
$numBg = $isManual ? '#f59e0b' : ($isCorrect ? '#10b981' : '#ef4444');
@endphp
<div class="vqr-review-q {{ $qClass }}">
    <div style="display:flex;align-items:flex-start;gap:4px;margin-bottom:12px">
        <span class="vqr-q-num" style="background:{{ $numBg }}">{{ $i+1 }}</span>
        <span style="font-size:14px;font-weight:600;color:#1e293b;flex:1">{!! nl2br(e($q->content)) !!}</span>
        @if($isManual)<span
            style="font-size:11px;background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:10px;font-weight:700;white-space:nowrap">Cho
            GV / AI cham</span>
        @elseif($isCorrect)<span style="font-size:18px">✅</span>
        @else<span style="font-size:18px">❌</span>@endif
    </div>

    @if(!$isManual)
    @foreach($q->answers as $a)
    @php
    $isUserPicked = in_array($a->id, $userIds);
    $isCorrectAns = (int)$a->is_correct === 1;
    $cls = '';
    if ($isUserPicked && $isCorrectAns) $cls = 'user-correct';
    elseif ($isUserPicked && !$isCorrectAns) $cls = 'user-wrong';
    elseif (!$isUserPicked && $isCorrectAns) $cls = 'correct-ans';
    @endphp
    @if($cls)
    <div class="vqr-ans {{ $cls }}">
        <i
            class="fa {{ $isUserPicked ? ($isCorrectAns ? 'fa-check-circle' : 'fa-times-circle') : 'fa-info-circle' }}"></i>
        {{ $a->content }}
        @if($isUserPicked && !$isCorrectAns) <span style="font-size:10px;opacity:.7">(Ban chon)</span>@endif
        @if(!$isUserPicked && $isCorrectAns) <span style="font-size:10px;opacity:.7">(Dap an dung)</span>@endif
    </div>
    @endif
    @endforeach

    @if($userAns && !in_array($q->type, ['single','multiple','multiple_choice','true_false']))
    <div class="vqr-ans user-correct">
        <i class="fa fa-edit"></i> Ban viet: <em>{{ is_array($userAns) ? implode(', ', $userAns) : $userAns }}</em>
    </div>
    @endif
    @else
    @if($userAns)
    <div class="vqr-ans" style="background:#f8fafc;color:#475569">
        <i class="fa fa-edit"></i> Ban viet: <em>{{ is_array($userAns) ? implode(' | ', $userAns) : $userAns }}</em>
    </div>
    @else
    @if(!empty($aiGrades[$q->id]))
    <div
        style="background:#f5f3ff;border-left:3px solid #8b5cf6;padding:10px 14px;border-radius:8px;margin-top:8px;font-size:12px;color:#5b21b6">
        <i class="fa fa-magic" style="margin-right:5px"></i>
        <strong>AI cham:</strong> {{ $aiGrades[$q->id]['score'] ?? 0 }}/{{ $quiz->total_score }}
        @if(!empty($aiGrades[$q->id]['feedback']))
        <br><span style="color:#6b7280;font-style:italic;margin-left:18px">{{ $aiGrades[$q->id]['feedback'] }}</span>
        @endif
    </div>
    @else
    <div style="font-size:12px;color:#94a3b8;font-style:italic">Chua tra loi</div>
    @endif
    @endif
    @endif

    @if($q->explanation)
    <div class="vqr-explain"><i class="fa fa-lightbulb-o" style="color:#f59e0b;margin-right:4px"></i> {{ $q->explanation
        }}</div>
    @endif
</div>
@endforeach

</div>
@endsection
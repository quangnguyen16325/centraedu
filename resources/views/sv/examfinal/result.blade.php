@extends('sv.sv_master')
@section('content')
<style>
.res-header { background: linear-gradient(135deg, #059669 0%, #065f46 100%); border-radius: 12px; padding: 20px 24px; color: #fff; margin-bottom: 16px; }
.res-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.res-header.fail { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); }
.score-box { text-align: center; background:#fff; border-radius:12px; border:1px solid #e2e8f0; padding:20px; margin-bottom:16px; }
.score-box .big { font-size: 48px; font-weight: 700; }
.score-box .pass { color:#059669; } .score-box .fail { color:#dc2626; }
.rq-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin-bottom:10px; }
.rq-num { font-size:12px; color:#dc2626; font-weight:700; margin-bottom:6px; }
.rq-text { font-size:13px; color:#1e293b; margin-bottom:10px; line-height:1.5; }
.rq-opt { padding:6px 12px; margin-bottom:4px; border-radius:6px; font-size:12px; }
.rq-opt.correct { background:#d1fae5; color:#065f46; font-weight:600; }
.rq-opt.wrong { background:#fee2e2; color:#991b1b; }
.rq-opt.neutral { background:#f1f5f9; color:#475569; }
.rq-result { font-size:11px; font-weight:600; float:right; padding:2px 8px; border-radius:4px; }
.rq-result.got { background:#d1fae5; color:#065f46; } .rq-result.lost { background:#fee2e2; color:#991b1b; }
.explain-box { background:#eff6ff; border-left:3px solid #2563eb; padding:8px 12px; font-size:11px; color:#1e40af; margin-top:8px; border-radius:0 6px 6px 0; }
</style>

<div class="col-md-12">
    @php
        $passed = $attempt->score >= ($session->pass_score ?? 5);
        $totalPossible = $session->total_score ?? 10;
        $percent = $totalPossible > 0 ? round($attempt->score / $totalPossible * 100) : 0;
    @endphp

    <div class="res-header {{ $passed ? '' : 'fail' }}">
        <a href="{{ route('sv.examfinal.index') }}" style="color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px"><i class="fa fa-arrow-left"></i> Danh sách kỳ thi</a>
        <h2 style="margin-top:8px"><i class="fa fa-{{ $passed ? 'check-circle' : 'times-circle' }}"></i> Kết quả: {{ $session->tenhocphan ?? '' }} — {{ $session->title ?? '' }}</h2>
        <div style="font-size:12px; opacity:0.85; margin-top:4px">
            Nộp lúc: {{ \Carbon\Carbon::parse($attempt->end_time)->format('d/m/Y H:i:s') }}
            • Trạng thái: {{ $attempt->status === 'graded' ? 'Đã chấm' : 'Chờ chấm tự luận' }}
        </div>
    </div>

    <div class="score-box">
        <div class="big {{ $passed ? 'pass' : 'fail' }}">{{ $attempt->score }} / {{ $totalPossible }}</div>
        <div style="font-size:14px; color:#64748b; margin-top:4px">{{ $percent }}% • Điểm đạt: {{ $session->pass_score ?? 5 }}</div>
        <div style="margin-top:8px; font-size:18px; font-weight:700; color:{{ $passed ? '#059669' : '#dc2626' }}">{{ $passed ? '✅ ĐẠT' : '❌ KHÔNG ĐẠT' }}</div>
    </div>

    {{-- Anti-cheat summary --}}
    @if(($attempt->tab_switches ?? 0) > 0)
    <div style="background:#fef3c7; border:1px solid #f59e0b; border-radius:10px; padding:12px 16px; margin-bottom:16px; display:flex; gap:12px; align-items:center">
        <div style="font-size:28px">🛡️</div>
        <div>
            <div style="font-size:13px; font-weight:600; color:#92400e">Cảnh báo giám sát</div>
            <div style="font-size:12px; color:#78350f">Bạn đã chuyển tab/cửa sổ <strong>{{ $attempt->tab_switches }}</strong> lần trong quá trình thi. Thông tin này đã được ghi lại.</div>
        </div>
    </div>
    @endif

    <h4 style="font-size:14px; color:#1e293b; margin-bottom:12px"><i class="fa fa-list"></i> Chi tiết từng câu</h4>

    @foreach($questions as $i => $q)
    @php
        $opts = $q->options ? json_decode($q->options, true) : [];
        $studentAnswer = $answers[$q->question_id] ?? null;
        $isCorrect = false;

        if ($q->question_type === 'true_false') {
            $isCorrect = strtolower(trim($studentAnswer ?? '')) === strtolower(trim($q->correct_answer ?? ''));
        } elseif ($q->question_type === 'multiple_choice') {
            $correctIdx = null;
            foreach ($opts as $oi => $opt) {
                if ($opt['is_correct'] ?? false) { $correctIdx = (string)$oi; break; }
            }
            $isCorrect = ($studentAnswer !== null && (string)$studentAnswer === $correctIdx);
        }
    @endphp
    <div class="rq-card">
        <div class="rq-num">Câu {{ $i + 1 }} <span class="rq-result {{ ($q->question_type === 'essay') ? '' : ($isCorrect ? 'got' : 'lost') }}">{{ $q->question_type === 'essay' ? 'Chờ chấm' : ($isCorrect ? '+' . $q->score . 'đ' : '0đ') }}</span></div>
        <div class="rq-text">{!! nl2br(e($q->question_text)) !!}</div>

        @if($q->question_type === 'multiple_choice')
            @foreach($opts as $oi => $opt)
            @php
                $isStudentChoice = ($studentAnswer !== null && (string)$studentAnswer === (string)$oi);
                $isCorrectOpt = $opt['is_correct'] ?? false;
                $cls = 'neutral';
                if ($isCorrectOpt) $cls = 'correct';
                elseif ($isStudentChoice && !$isCorrectOpt) $cls = 'wrong';
            @endphp
            <div class="rq-opt {{ $cls }}">
                {{ $isStudentChoice ? '👉 ' : '' }}{{ $isCorrectOpt ? '✓ ' : '' }}<strong>{{ chr(65 + $oi) }}.</strong> {{ $opt['text'] }}
            </div>
            @endforeach

        @elseif($q->question_type === 'true_false')
            <div class="rq-opt {{ $isCorrect ? 'correct' : 'wrong' }}">
                Bạn chọn: <strong>{{ $studentAnswer === 'true' ? 'Đúng' : ($studentAnswer === 'false' ? 'Sai' : 'Chưa trả lời') }}</strong>
                • Đáp án: <strong>{{ $q->correct_answer === 'true' ? 'Đúng' : 'Sai' }}</strong>
            </div>

        @elseif($q->question_type === 'essay')
            <div class="rq-opt neutral"><strong>Câu trả lời:</strong> {{ $studentAnswer ?? '(chưa trả lời)' }}</div>
        @endif

        @if($q->explanation)
        <div class="explain-box"><i class="fa fa-info-circle"></i> {{ $q->explanation }}</div>
        @endif
    </div>
    @endforeach

    <div style="text-align:center; margin-top:16px">
        <a href="{{ route('sv.examfinal.index') }}" class="btn btn-default" style="border-radius:8px"><i class="fa fa-arrow-left"></i> Về danh sách kỳ thi</a>
    </div>
</div>
@stop

@extends('sv.sv_master')
@section('content')
<style>
.result-header { border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; text-align: center; }
.result-pass { background: linear-gradient(135deg, #059669, #047857); }
.result-fail { background: linear-gradient(135deg, #dc2626, #b91c1c); }
.result-score { font-size: 48px; font-weight: 700; margin: 8px 0; }
.result-detail { font-size: 14px; opacity: 0.85; }
.review-item { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 16px; margin-bottom: 12px; }
.review-correct { border-left: 4px solid #059669; }
.review-wrong { border-left: 4px solid #dc2626; }
.answer-line { font-size: 13px; padding: 3px 0; }
.answer-line.correct { color: #059669; font-weight: 600; }
.answer-line.selected-wrong { color: #dc2626; text-decoration: line-through; }
</style>
<div class="col-md-10 col-md-offset-1">
    <div class="result-header {{ $attempt->score >= $exam->pass_score ? 'result-pass' : 'result-fail' }}">
        <h2 style="margin:0; font-size:16px">{{ $exam->title }}</h2>
        <div class="result-score">{{ $attempt->score }}/10</div>
        <div class="result-detail">
            Đúng {{ $attempt->correct_count }}/{{ $attempt->total_questions }} câu •
            {{ $attempt->score >= $exam->pass_score ? '✅ Đạt' : '❌ Chưa đạt' }}
            (Cần ≥ {{ $exam->pass_score }})
        </div>
    </div>

    <h4 style="color:#475569; font-size:14px; margin-bottom:12px">📋 Chi tiết bài làm</h4>

    @foreach($questions as $i => $q)
    @php
        $selectedId = $submittedAnswers[$q->id] ?? null;
        $correctAnswer = ($allAnswers[$q->id] ?? collect())->firstWhere('is_correct', 1);
        $isCorrect = $correctAnswer && $selectedId == $correctAnswer->id;
    @endphp
    <div class="review-item {{ $isCorrect ? 'review-correct' : 'review-wrong' }}">
        <div style="font-weight:600; font-size:14px; margin-bottom:8px">
            Câu {{ $i + 1 }} <span style="color:#94a3b8; font-weight:400">({{ $q->points }} đ)</span>
            @if($isCorrect) <span style="color:#059669">✅</span> @else <span style="color:#dc2626">❌</span> @endif
        </div>
        <div style="font-size:14px; margin-bottom:8px">{!! $q->content !!}</div>

        @if(in_array($q->type, ['multiple_choice', 'true_false']))
            @foreach(($allAnswers[$q->id] ?? collect()) as $a)
            @php
                $isSelected = $selectedId == $a->id;
                $class = '';
                if ($a->is_correct) $class = 'correct';
                elseif ($isSelected) $class = 'selected-wrong';
            @endphp
            <div class="answer-line {{ $class }}">
                @if($a->is_correct) ✅ @elseif($isSelected) ❌ @else ○ @endif
                {{ $a->content }}
                @if($isSelected && !$a->is_correct) <small>(Bạn chọn)</small> @endif
            </div>
            @endforeach
        @else
            <div style="background:#f8fafc; padding:10px; border-radius:6px; font-size:13px; color:#475569">
                {{ $selectedId ?? '(Không trả lời)' }}
            </div>
        @endif

        @if($q->explanation)
        <div style="margin-top:8px; font-size:12px; color:#2563eb; background:#eff6ff; padding:8px; border-radius:6px">
            💡 {{ $q->explanation }}
        </div>
        @endif
    </div>
    @endforeach

    <div style="text-align:center; margin:20px 0">
        <a href="{{ route('sv.exam.index') }}" class="btn btn-primary" style="border-radius:8px">← Quay lại danh sách</a>
    </div>
</div>
@stop

@extends('sv.sv_master')
@section('content')
<div class="col-md-8 col-md-offset-2">
    <div style="background:linear-gradient(135deg,{{ $attempt->score >= $quiz->pass_score ? '#059669,#047857' : '#dc2626,#b91c1c' }});border-radius:12px;padding:24px;color:#fff;text-align:center;margin-bottom:16px">
        <h2 style="margin:0 0 4px">{{ $attempt->score >= $quiz->pass_score ? '🎉 ĐẠT' : '❌ CHƯA ĐẠT' }}</h2>
        <div style="font-size:42px;font-weight:700">{{ $attempt->score }}<span style="font-size:18px">/10</span></div>
        <div style="opacity:.8;margin-top:4px">Đúng {{ $attempt->correct_count }}/{{ $attempt->total_questions }} câu · Điểm đạt: {{ $quiz->pass_score }}</div>
    </div>

    @foreach($questions as $i => $q)
    @php
        $selected = $submittedAnswers[$q->id] ?? null;
        $correct = isset($allAnswers[$q->id]) ? $allAnswers[$q->id]->firstWhere('is_correct', 1) : null;
        $isCorrect = $selected && $correct && $selected == $correct->id;
    @endphp
    <div style="background:#fff;border-radius:10px;border:1px solid {{ $isCorrect ? '#d1fae5' : '#fee2e2' }};padding:14px 16px;margin-bottom:8px">
        <strong>Câu {{ $i+1 }}.</strong> {{ $q->content }}
        <span style="color:{{ $isCorrect ? '#059669' : '#dc2626' }};font-size:12px;margin-left:8px">{{ $isCorrect ? '✓ Đúng' : '✗ Sai' }}</span>
        @if(isset($allAnswers[$q->id]))
        <ul style="margin-top:6px;padding-left:20px;font-size:13px">
            @foreach($allAnswers[$q->id] as $a)
            <li style="{{ $a->is_correct ? 'color:#059669;font-weight:600' : '' }}{{ $selected==$a->id && !$a->is_correct ? ';color:#dc2626;text-decoration:line-through' : '' }}">
                {{ $a->content }} @if($a->is_correct) ✓ @endif @if($selected==$a->id) ← bạn chọn @endif
            </li>
            @endforeach
        </ul>
        @endif
        @if($q->explanation)<div style="font-size:12px;color:#6366f1;margin-top:4px">💡 {{ $q->explanation }}</div>@endif
    </div>
    @endforeach

    <a href="{{ route('sv.baigiang', $lesson->id_hocphan ?? 0) }}" class="btn btn-default" style="border-radius:8px">← Quay lại bài giảng</a>
</div>
@stop

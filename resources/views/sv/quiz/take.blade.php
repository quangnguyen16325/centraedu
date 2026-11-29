@extends('sv.sv_master')
@section('content')
<style>
.quiz-q{background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:16px;margin-bottom:12px} .quiz-q .opt{padding:8px 12px;border-radius:8px;margin:4px 0;cursor:pointer;border:2px solid #e2e8f0;transition:.15s} .quiz-q .opt:hover{border-color:#6366f1;background:#f8f7ff} .quiz-q input:checked+.opt-label{border-color:#6366f1;background:#eef2ff}
</style>
<div class="col-md-8 col-md-offset-2">
    <div style="background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff;display:flex;justify-content:space-between;align-items:center">
        <div><h3 style="margin:0 0 4px">📝 {{ $quiz->title }}</h3><small>{{ $lesson->noidung_chuong ?? '' }} · {{ $quiz->duration_minutes }} phút</small></div>
        <div id="timer" style="font-size:24px;font-weight:700"></div>
    </div>
    <form method="POST" action="{{ route('sv.quiz.submit', $attempt->id) }}" id="quizForm">@csrf
        @foreach($questions as $i => $q)
        <div class="quiz-q">
            <strong>Câu {{ $i+1 }}.</strong> {{ $q->content }} <span style="color:#6366f1;font-size:11px">({{ $q->points }} đ)</span>
            @if(isset($answers[$q->id]))
            @foreach($answers[$q->id] as $a)
            <div style="margin-top:6px">
                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}" id="a_{{ $a->id }}" {{ ($savedAnswers[$q->id] ?? '') == $a->id ? 'checked' : '' }} style="display:none">
                <label for="a_{{ $a->id }}" class="opt-label opt" style="display:block;margin:0">{{ $a->content }}</label>
            </div>
            @endforeach
            @endif
        </div>
        @endforeach
        <button type="submit" class="btn btn-primary btn-lg" style="border-radius:8px;width:100%;margin-top:8px" onclick="return confirm('Nộp bài?')"><i class="fa fa-check"></i> Nộp bài</button>
    </form>
</div>
<script>
var dur = {{ $quiz->duration_minutes }} * 60;
var started = new Date('{{ $attempt->started_at }}').getTime();
var remaining = dur - Math.floor((Date.now() - started) / 1000);
if (remaining < 0) remaining = 0;
var timer = setInterval(function() {
    remaining--;
    var m = Math.floor(remaining / 60), s = remaining % 60;
    document.getElementById('timer').textContent = m + ':' + (s < 10 ? '0' : '') + s;
    if (remaining <= 0) { clearInterval(timer); document.getElementById('quizForm').submit(); }
    if (remaining <= 60) document.getElementById('timer').style.color = '#fca5a5';
}, 1000);
</script>
@stop

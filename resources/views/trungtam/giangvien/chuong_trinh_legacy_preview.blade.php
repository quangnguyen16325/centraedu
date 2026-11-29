@extends('trungtam.preview_empty')
@section('content')
<style>
.trial{max-width:920px;margin:0 auto;padding:24px;color:#17233b}
.trial-head,.trial-question{padding:22px;margin-bottom:16px;border:1px solid #dfe6ef;border-radius:14px;background:#fff}
.trial-head h1{margin:0 0 8px;font-size:22px}
.trial-head p{margin:0;color:#64748b}
.trial-question h2{margin:0 0 16px;font-size:16px}
.trial-answer{display:flex;gap:9px;align-items:flex-start;padding:10px;margin-top:7px;border:1px solid #e2e8f0;border-radius:9px;cursor:pointer}
.trial-answer:has(input:checked){border-color:#1E3A8A;background:#fff5f5}
.trial-answer input{margin-top:4px}
.trial-answer p{margin:0}
.trial-input{width:100%;min-height:42px;padding:10px;border:1px solid #cbd5e1;border-radius:9px;font:inherit}
.trial-input--long{min-height:120px;resize:vertical}
.trial-pair{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:9px}
.trial-actions{position:sticky;bottom:0;padding:14px;background:#fff;border-top:1px solid #dfe6ef;text-align:right}
.trial-actions button{padding:11px 18px;border:0;border-radius:9px;background:#1E3A8A;color:#fff;font-weight:700;cursor:pointer}
.trial-result{margin-right:14px;font-weight:700;color:#334155}
</style>
<div class="trial">
    <div class="trial-head"><h1>{{ $exam->ten ?? 'Đề thi' }}</h1><p>Chế độ làm thử · {{ count($questions) }} câu hỏi · Kết quả không được lưu</p></div>
    @forelse($questions as $index => $question)
        <div class="trial-question" data-trial-question>
            <h2>Câu {{ $index + 1 }}: {!! render_safe_html($question->content) !!}</h2>
            @if(in_array($question->type, ['single', 'multiple'], true))
                @foreach($question->answers as $answer)
                    <label class="trial-answer"><input type="{{ $question->type === 'single' ? 'radio' : 'checkbox' }}" name="answer_{{ $index }}" data-correct="{{ $answer->is_correct ? '1' : '0' }}"><span>{!! render_safe_html($answer->content) !!}</span></label>
                @endforeach
            @elseif($question->type === 'matching')
                @foreach($question->answers as $answer)
                    <div class="trial-pair"><span>{!! render_safe_html($answer->content) !!}</span><input class="trial-input" type="text" data-match="{{ strip_tags($answer->match_content) }}" aria-label="Ghép đáp án cho câu {{ $index + 1 }}"></div>
                @endforeach
            @else
                <textarea class="trial-input trial-input--long" aria-label="Trả lời câu {{ $index + 1 }}"></textarea>
            @endif
        </div>
    @empty
        <div class="trial-question">Đề thi này chưa có câu hỏi để làm thử.</div>
    @endforelse
</div>
<div class="trial-actions"><span class="trial-result" id="trialResult"></span><button type="button" id="trialCheck">Kiểm tra bài làm</button></div>
<script>
document.getElementById('trialCheck').addEventListener('click', function () {
    let checked = 0;
    let correct = 0;
    document.querySelectorAll('[data-trial-question]').forEach(function (question) {
        const answers = Array.from(question.querySelectorAll('input[data-correct]'));
        const pairs = Array.from(question.querySelectorAll('input[data-match]'));
        if (answers.length) {
            checked++;
            if (answers.every(function (answer) { return answer.checked === (answer.dataset.correct === '1'); })) correct++;
        } else if (pairs.length) {
            checked++;
            if (pairs.every(function (pair) { return pair.value.trim().toLocaleLowerCase() === pair.dataset.match.trim().toLocaleLowerCase(); })) correct++;
        }
    });
    document.getElementById('trialResult').textContent = checked ? 'Đúng ' + correct + '/' + checked + ' câu tự chấm' : 'Bài tự luận cần chấm thủ công';
});
</script>
@endsection

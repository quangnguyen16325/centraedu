@include('trungtam.hocvien.class_exam_review', [
    'exam' => $exam,
    'attempt' => $attempt ?? null,
    'result' => $result ?? null,
    'canShowImmediateResult' => $canShowImmediateResult ?? false,
    'canShowExplanation' => $canShowExplanation ?? true,
    'questions' => $questions ?? collect(),
    'submittedAnswers' => $submittedAnswers ?? [],
    'hvBase' => $hvBase ?? (config('app.is_center') ? '/hoc-vien' : '/sv/center'),
    'title' => 'Kết quả bài thi - ' . ($exam->title ?? ''),
])
@if(request()->boolean('iframe'))
<script>
    if (window.parent) {
        window.parent.postMessage({
            action: 'exam_submitted',
            exam_id: @json((int) ($exam->id ?? 0))
        }, '*');
    }
</script>
@endif

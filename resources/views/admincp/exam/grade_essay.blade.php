@extends('admincp.ad_master')
@section('content')
<div class="col-md-8 col-md-offset-2">
    <div style="background:linear-gradient(135deg,#d97706,#b45309);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff">
        <h3 style="margin:0 0 4px">✍️ Chấm bài tự luận</h3>
        <small>SV: {{ $attempt->hodem }} {{ $attempt->ten }} ({{ $attempt->masv }}) · Đề: {{ $exam->title }}</small>
    </div>
    <form method="POST" action="{{ route('ad.exam.saveGrades', $attempt->id) }}">@csrf
        @foreach($essayQuestions as $i => $q)
        <div style="background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:16px;margin-bottom:12px">
            <strong>Câu {{ $i+1 }}.</strong> {{ $q->content }} <span style="color:#d97706;font-size:11px">({{ $q->points }} đ)</span>
            <div style="background:#f8fafc;border-radius:8px;padding:12px;margin:8px 0;font-size:13px;border:1px solid #e2e8f0">
                <strong>Bài làm SV:</strong><br>
                {{ $savedAnswers[$q->id] ?? '(Không có bài làm)' }}
            </div>
            <div class="form-group" style="margin-top:8px">
                <label>Điểm (0 - {{ $q->points }}):</label>
                <input type="number" name="essay_scores[{{ $q->id }}]" class="form-control" min="0" max="{{ $q->points }}" step="0.5" value="0" style="width:120px;border-radius:8px">
            </div>
        </div>
        @endforeach

        @if($essayQuestions->isEmpty())
        <div style="text-align:center;padding:30px;color:#94a3b8">Không có câu tự luận</div>
        @else
        <button type="submit" class="btn btn-warning btn-lg" style="border-radius:8px;width:100%" onclick="return confirm('Xác nhận chấm điểm?')"><i class="fa fa-check"></i> Lưu điểm</button>
        @endif
    </form>
</div>
@stop

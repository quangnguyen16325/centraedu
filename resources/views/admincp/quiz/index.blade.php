@extends('admincp.ad_master')
@section('content')
<style>.qz-card{background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:14px 16px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center}.qz-card .title{font-size:14px;font-weight:500}.qz-badge{padding:2px 8px;border-radius:8px;font-size:11px}</style>
<div class="col-md-10 col-md-offset-1">
    <div style="background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff">
        <h3 style="margin:0 0 4px">📝 Quiz — {{ $lesson->noidung_chuong ?? 'Bài #'.$lessonId }}</h3>
        <a href="{{ route('ad.quiz.create', $lessonId) }}" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:none;border-radius:8px;margin-top:6px"><i class="fa fa-plus"></i> Tạo quiz mới</a>
    </div>
    @if(session('flash_message'))<div class="alert alert-success">{{ session('flash_message') }}</div>@endif
    @forelse($quizzes as $q)
    <div class="qz-card">
        <div>
            <div class="title">{{ $q->title }}</div>
            <small style="color:#94a3b8">{{ $q->duration_minutes }} phút · Tối đa {{ $q->max_attempts }} lần · Điểm đạt: {{ $q->pass_score }}</small>
            <small style="color:#64748b;margin-left:8px">{{ $qCounts[$q->id] ?? 0 }} câu hỏi</small>
        </div>
        <div>
            <span class="qz-badge" style="background:{{ $q->status=='published'?'#d1fae5':'#fef3c7' }};color:{{ $q->status=='published'?'#065f46':'#92400e' }}">{{ $q->status=='published'?'Đã mở':'Nháp' }}</span>
            <a href="{{ route('ad.quiz.questions', $q->id) }}" class="btn btn-xs btn-info" style="border-radius:6px">Câu hỏi</a>
            <a href="{{ route('ad.quiz.results', $q->id) }}" class="btn btn-xs btn-success" style="border-radius:6px">Kết quả</a>
            <a href="{{ route('ad.quiz.edit', $q->id) }}" class="btn btn-xs btn-warning" style="border-radius:6px">Sửa</a>
            <a href="{{ route('ad.quiz.toggle', $q->id) }}" class="btn btn-xs btn-default" style="border-radius:6px">Toggle</a>
            <a href="{{ route('ad.quiz.destroy', $q->id) }}" class="btn btn-xs btn-danger" style="border-radius:6px" onclick="return confirm('Xoá quiz?')">Xoá</a>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:40px;color:#94a3b8"><i class="fa fa-puzzle-piece" style="font-size:36px;display:block;margin-bottom:12px"></i>Chưa có quiz nào cho bài học này</div>
    @endforelse
</div>
@stop

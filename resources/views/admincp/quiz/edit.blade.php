@extends('admincp.ad_master')
@section('content')
<div class="col-md-8 col-md-offset-2">
    <div style="background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff">
        <h3 style="margin:0">✏️ Sửa Quiz: {{ $quiz->title }}</h3>
    </div>
    <div style="background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:24px">
        <form method="POST" action="{{ route('ad.quiz.update', $quiz->id) }}">@csrf
            <div class="form-group"><label>Tiêu đề *</label><input type="text" name="title" class="form-control" value="{{ $quiz->title }}" required style="border-radius:8px"></div>
            <div class="form-group"><label>Mô tả</label><textarea name="description" class="form-control" rows="3" style="border-radius:8px">{{ $quiz->description }}</textarea></div>
            <div class="row">
                <div class="col-md-4 form-group"><label>Thời gian (phút)</label><input type="number" name="duration_minutes" class="form-control" value="{{ $quiz->duration_minutes }}" style="border-radius:8px"></div>
                <div class="col-md-4 form-group"><label>Số lần tối đa</label><input type="number" name="max_attempts" class="form-control" value="{{ $quiz->max_attempts }}" style="border-radius:8px"></div>
                <div class="col-md-4 form-group"><label>Điểm đạt</label><input type="number" step="0.5" name="pass_score" class="form-control" value="{{ $quiz->pass_score }}" style="border-radius:8px"></div>
            </div>
            <button type="submit" class="btn btn-warning" style="border-radius:8px"><i class="fa fa-save"></i> Cập nhật</button>
            <a href="{{ route('ad.quiz.index', $quiz->hocphan_noidung_id) }}" class="btn btn-default" style="border-radius:8px">← Quay lại</a>
        </form>
    </div>
</div>
@stop

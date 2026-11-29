@extends('admincp.ad_master')
@section('content')
<style>
.edit-header { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.edit-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.form-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; }
.form-card .form-group { margin-bottom: 16px; }
.form-card label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
.form-card .form-control { border-radius: 8px; border: 1px solid #cbd5e1; font-size: 13px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
</style>
<div class="col-md-12">
    <div class="edit-header">
        <a href="{{ route('ad.exam.index') }}" style="color:rgba(255,255,255,0.7); font-size:12px; text-decoration:none"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-pencil"></i> Sửa đề kiểm tra: {{ $exam->title }}</h2>
    </div>
    <div class="form-card">
        <form method="POST" action="{{ route('ad.exam.update', $exam->id) }}">@csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Học phần *</label>
                    <select name="hocphan_id" id="hocphan_select" class="form-control">
                        <option value="">-- Chọn học phần --</option>
                        @foreach($hocphans as $hp)
                        <option value="{{ $hp->id }}" {{ $exam->hocphan_id == $hp->id ? 'selected' : '' }}>{{ $hp->tenhocphan }} ({{ $hp->mahocphan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Bài học</label>
                    <select name="hocphan_noidung_id" id="lesson_select" class="form-control">
                        <option value="">-- Tổng hợp --</option>
                        @foreach($lessons as $l)
                        <option value="{{ $l->id }}" {{ ($exam->hocphan_noidung_id ?? '') == $l->id ? 'selected' : '' }}>Buổi {{ $l->buoi }}: {{ $l->noidung_chuong }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Tiêu đề *</label><input type="text" name="title" class="form-control" value="{{ $exam->title }}" required></div>
            <div class="form-group"><label>Mô tả</label><textarea name="description" class="form-control" rows="3">{{ $exam->description }}</textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Thời gian (phút) *</label><input type="number" name="duration_minutes" class="form-control" value="{{ $exam->duration_minutes }}" min="5" required></div>
                <div class="form-group"><label>Điểm đạt *</label><input type="number" name="pass_score" class="form-control" value="{{ $exam->pass_score }}" min="0" max="10" step="0.5" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Số lần làm tối đa</label><input type="number" name="max_attempts" class="form-control" value="{{ $exam->max_attempts ?? 1 }}" min="1"></div>
                <div class="form-group"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Bắt đầu</label><input type="datetime-local" name="start_time" class="form-control" value="{{ $exam->start_time ? \Carbon\Carbon::parse($exam->start_time)->format('Y-m-d\TH:i') : '' }}"></div>
                <div class="form-group"><label>Kết thúc</label><input type="datetime-local" name="end_time" class="form-control" value="{{ $exam->end_time ? \Carbon\Carbon::parse($exam->end_time)->format('Y-m-d\TH:i') : '' }}"></div>
            </div>
            <div style="display:flex; gap:10px; margin-top:12px">
                <button type="submit" class="btn btn-primary" style="border-radius:8px; padding:10px 28px"><i class="fa fa-save"></i> Lưu</button>
                <a href="{{ route('ad.exam.delete', $exam->id) }}" class="btn btn-danger" style="border-radius:8px; padding:10px 28px" onclick="return confirm('Xoá đề kiểm tra này?')"><i class="fa fa-trash"></i> Xoá</a>
            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('hocphan_select').addEventListener('change', function() {
    var hpId = this.value;
    var lessonSelect = document.getElementById('lesson_select');
    lessonSelect.innerHTML = '<option value="">-- Đang tải... --</option>';
    if (!hpId) { lessonSelect.innerHTML = '<option value="">-- Chọn học phần trước --</option>'; return; }
    fetch('/admincp/exam/lessons/' + hpId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            var html = '<option value="">-- Tổng hợp --</option>';
            data.forEach(function(l) { html += '<option value="' + l.id + '">Buổi ' + (l.buoi||'?') + ': ' + (l.noidung_chuong||'') + '</option>'; });
            lessonSelect.innerHTML = html;
        });
});
</script>
@stop

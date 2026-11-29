@extends('admincp.ad_master')
@section('content')
<style>
.create-header { background: linear-gradient(135deg, #059669 0%, #047857 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.create-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.form-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; }
.form-card .form-group { margin-bottom: 16px; }
.form-card label { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
.form-card .form-control { border-radius: 8px; border: 1px solid #cbd5e1; font-size: 13px; }
.form-card .form-control:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,0.1); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.lesson-hint { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #166534; margin-top: 6px; }
</style>
<div class="col-md-12">
    <div class="create-header">
        <a href="{{ route('ad.exam.index') }}" style="color:rgba(255,255,255,0.7); font-size:12px; text-decoration:none"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-plus-circle"></i> Tạo đề kiểm tra mới</h2>
    </div>
    <div class="form-card">
        <form method="POST" action="{{ route('ad.exam.store') }}">@csrf
            <input type="hidden" name="lhp_id" value="{{ $lhpId ?? '' }}">
            <div class="form-row">
                <div class="form-group">
                    <label>Học phần *</label>
                    <select name="hocphan_id" id="hocphan_select" class="form-control" required>
                        <option value="">-- Chọn học phần --</option>
                        @foreach($hocphans as $hp)
                        <option value="{{ $hp->id }}" {{ ($hocphanId ?? '') == $hp->id ? 'selected' : '' }}>{{ $hp->tenhocphan }} ({{ $hp->mahocphan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Bài học (tùy chọn)</label>
                    <select name="hocphan_noidung_id" id="lesson_select" class="form-control">
                        <option value="">-- Tổng hợp (không gắn bài cụ thể) --</option>
                        @foreach($lessons as $l)
                        <option value="{{ $l->id }}" {{ ($noidungId ?? '') == $l->id ? 'selected' : '' }}>Buổi {{ $l->buoi }}: {{ $l->noidung }}</option>
                        @endforeach
                    </select>
                    <div class="lesson-hint"><i class="fa fa-info-circle"></i> Chọn bài học cụ thể để gắn đề kiểm tra vào buổi học đó, hoặc để trống cho đề tổng hợp.</div>
                </div>
            </div>
            <div class="form-group">
                <label>Tiêu đề *</label>
                <input type="text" name="title" class="form-control" required placeholder="VD: Ôn tập chương 1 - Cơ sở dữ liệu">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Mô tả nội dung đề kiểm tra..."></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Thời gian làm bài (phút) *</label>
                    <input type="number" name="duration_minutes" class="form-control" value="30" min="5" required>
                </div>
                <div class="form-group">
                    <label>Điểm đạt (thang 10) *</label>
                    <input type="number" name="pass_score" class="form-control" value="5" min="0" max="10" step="0.5" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Số lần làm tối đa</label>
                    <input type="number" name="max_attempts" class="form-control" value="1" min="1">
                </div>
                <div class="form-group"></div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Thời gian bắt đầu</label>
                    <input type="datetime-local" name="start_time" class="form-control">
                </div>
                <div class="form-group">
                    <label>Thời gian kết thúc</label>
                    <input type="datetime-local" name="end_time" class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-success" style="border-radius:8px; padding:10px 28px; font-size:14px; margin-top:8px"><i class="fa fa-check"></i> Tạo đề kiểm tra</button>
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
            var html = '<option value="">-- Tổng hợp (không gắn bài cụ thể) --</option>';
            data.forEach(function(l) { html += '<option value="' + l.id + '">Buổi ' + (l.buoi||'?') + ': ' + (l.noidung||'') + '</option>'; });
            lessonSelect.innerHTML = html;
        });
});
</script>
@stop

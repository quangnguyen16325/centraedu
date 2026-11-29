@extends('admincp.ad_master')
@section('content')
<style>
.nc-header { background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.nc-form { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 24px; }
.nc-form label { font-weight: 500; font-size: 13px; color: #475569; }
</style>
<div class="col-md-8 col-md-offset-2">
    <div class="nc-header">
        <h2 style="margin:0; font-size:18px"><i class="fa fa-send"></i> Gửi thông báo</h2>
    </div>
    <div class="nc-form">
        <form method="POST" action="{{ route('ad.notification.store') }}">
            @csrf
            <div class="form-group">
                <label>Loại thông báo</label>
                <select name="type" class="form-control" style="border-radius:8px; width:220px">
                    <option value="system">📢 Hệ thống</option>
                    <option value="exam_reminder">⏰ Nhắc thi</option>
                    <option value="deadline">🔥 Deadline</option>
                    <option value="score">🎯 Điểm mới</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tiêu đề *</label>
                <input type="text" name="title" class="form-control" required placeholder="VD: Nhắc nhở nộp bài tập" style="border-radius:8px">
            </div>
            <div class="form-group">
                <label>Nội dung *</label>
                <textarea name="message" class="form-control" rows="4" required placeholder="Nội dung thông báo..." style="border-radius:8px"></textarea>
            </div>
            <div class="form-group">
                <label>Link (tùy chọn)</label>
                <input type="text" name="link" class="form-control" placeholder="/sv/exam/5" style="border-radius:8px">
            </div>
            <div class="form-group">
                <label>Người nhận (mã SV, cách nhau bằng dấu phẩy)</label>
                <textarea name="recipients" class="form-control" rows="3" placeholder="2110001, 2110002, 2110003" style="border-radius:8px"></textarea>
            </div>
            <div class="checkbox">
                <label><input type="checkbox" name="send_to_all" value="1"> Gửi cho tất cả SV đã kích hoạt</label>
            </div>
            <button type="submit" class="btn btn-warning" style="border-radius:8px; margin-top:12px"><i class="fa fa-send"></i> Gửi thông báo</button>
            <a href="{{ route('ad.notification.index') }}" class="btn btn-default" style="border-radius:8px; margin-top:12px">← Quay lại</a>
        </form>
    </div>
</div>
@stop

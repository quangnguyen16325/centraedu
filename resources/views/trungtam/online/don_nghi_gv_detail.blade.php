@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.badge-status{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700}
.detail-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden}
.detail-row{display:flex;padding:14px 24px;border-bottom:1px solid #f1f5f9}
.detail-row:last-child{border-bottom:none}
.detail-label{width:160px;font-weight:600;color:#64748b;font-size:13px;flex-shrink:0}
.detail-value{flex:1;font-size:14px;color:#1e293b}
</style>
<div class="col-md-12">
<x-center.page-header
    :title="'Chi tiết đơn nghỉ Giảng viên #' . $leave->id"
    description="Xem thông tin đơn nghỉ và xử lý phê duyệt."
    icon="fa-calendar-check-o"
    action-url="/admincp/center/don-nghi-gv"
    action-label="Quay lại danh sách"
    action-icon="fa-arrow-left"
/>

@if(session('flash_message'))<div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>@endif

<div class="detail-card">
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-user" style="margin-right:6px;color:#3b82f6"></i> Giảng viên</div>
        <div class="detail-value">
            <strong>{{ $leave->ho_ten_gv }}</strong>
            <br><small class="text-muted">{{ $leave->email_gv }}</small>
        </div>
    </div>
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-book" style="margin-right:6px;color:#8b5cf6"></i> Lớp</div>
        <div class="detail-value">{{ $leave->ten_lop ?? '—' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-calendar" style="margin-right:6px;color:#f59e0b"></i> Ngày nghỉ</div>
        <div class="detail-value">{{ $leave->ngay_nghi_display }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-clock-o" style="margin-right:6px;color:#06b6d4"></i> Số tiết nghỉ</div>
        <div class="detail-value">{{ $leave->so_tiet_nghi ?? '—' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-comment" style="margin-right:6px;color:#10b981"></i> Lý do</div>
        <div class="detail-value">{{ $leave->ly_do ?? '—' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-info-circle" style="margin-right:6px;color:#6366f1"></i> Trạng thái</div>
        <div class="detail-value">
            @if($leave->trang_thai == 'da_duyet')
                <span class="badge-status" style="background:#dcfce7;color:#166534">Đã duyệt</span>
            @elseif($leave->trang_thai == 'tu_choi')
                <span class="badge-status" style="background:#fee2e2;color:#991b1b">Từ chối</span>
            @else
                <span class="badge-status" style="background:#fef3c7;color:#92400e">Chờ duyệt</span>
            @endif
        </div>
    </div>
    @if($leave->duyet_luc)
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-check-circle" style="margin-right:6px;color:#059669"></i> Duyệt lúc</div>
        <div class="detail-value">{{ $leave->duyet_luc_display }}</div>
    </div>
    @endif
    <div class="detail-row">
        <div class="detail-label"><i class="fa fa-clock-o" style="margin-right:6px;color:#94a3b8"></i> Ngày tạo</div>
        <div class="detail-value">{{ $leave->created_at_display }}</div>
    </div>
</div>

@if($leave->trang_thai == 'cho_duyet')
<div style="margin-top:20px;display:flex;gap:12px">
    <form method="POST" action="/admincp/center/don-nghi-gv/{{ $leave->id }}/duyet" style="display:inline">
        {{ csrf_field() }}
        <button class="btn btn-success" style="border-radius:8px;padding:10px 24px;font-weight:600" onclick="return confirm('Duyệt đơn nghỉ này?')">
            <i class="fa fa-check"></i> Duyệt đơn nghỉ
        </button>
    </form>
    <form method="POST" action="/admincp/center/don-nghi-gv/{{ $leave->id }}/tu-choi" style="display:inline">
        {{ csrf_field() }}
        <button class="btn btn-danger" style="border-radius:8px;padding:10px 24px;font-weight:600" onclick="return confirm('Từ chối đơn nghỉ này?')">
            <i class="fa fa-times"></i> Từ chối
        </button>
    </form>
</div>
@endif

<div style="margin-top:16px">
    <a href="/admincp/center/don-nghi-gv" class="btn btn-default" style="border-radius:8px"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
</div>
</div>
@stop

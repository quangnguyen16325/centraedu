@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.badge-status{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700}
</style>
<div class="col-md-12">
<x-center.page-header
    title="Phê duyệt đơn nghỉ Giảng viên"
    :description="count($leaves) . ' đơn nghỉ'"
    icon="fa-calendar-check-o"
/>

@if(session('flash_message'))<div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>@endif

@if($leaves->isEmpty())
<div style="background:#fff;border-radius:12px;padding:50px;text-align:center;color:#94a3b8;border:1px solid #e2e8f0">
    <i class="fa fa-check-circle" style="font-size:36px;margin-bottom:12px;display:block"></i>Chưa có đơn nghỉ nào
</div>
@else
<div class="table-responsive" style="background:#fff;border-radius:12px;border:1px solid #e2e8f0">
<table class="table table-striped" style="margin:0;font-size:13px">
<thead><tr><th>#</th><th>Giảng viên</th><th>Lớp</th><th>Ngày nghỉ</th><th>Số tiết</th><th>Lý do</th><th>Trạng thái</th><th></th></tr></thead>
<tbody>
@foreach($leaves as $l)
<tr>
    <td>{{ $l->id }}</td>
    <td><strong>{{ $l->ho_ten_gv }}</strong><br><small class="text-muted">{{ $l->email_gv }}</small></td>
    <td>{{ $l->ten_lop ?? '—' }}</td>
    <td>{{ $l->ngay_nghi_display }}</td>
    <td>{{ $l->so_tiet_nghi ?? '—' }}</td>
    <td style="max-width:200px">{{ $l->ly_do ?? '—' }}</td>
    <td>
        @if($l->trang_thai == 'da_duyet')
            <span class="badge-status" style="background:#dcfce7;color:#166534">Đã duyệt</span>
        @elseif($l->trang_thai == 'tu_choi')
            <span class="badge-status" style="background:#fee2e2;color:#991b1b">Từ chối</span>
        @else
            <span class="badge-status" style="background:#fef3c7;color:#92400e">Chờ duyệt</span>
        @endif
    </td>
    <td>
        @if($l->trang_thai == 'cho_duyet')
        <form method="POST" action="/admincp/center/don-nghi-gv/{{ $l->id }}/duyet" style="display:inline">{{ csrf_field() }}
            <button class="btn btn-xs btn-success" style="border-radius:6px" onclick="return confirm('Duyệt đơn này?')"><i class="fa fa-check"></i></button>
        </form>
        <form method="POST" action="/admincp/center/don-nghi-gv/{{ $l->id }}/tu-choi" style="display:inline">{{ csrf_field() }}
            <button class="btn btn-xs btn-danger" style="border-radius:6px" onclick="return confirm('Từ chối đơn này?')"><i class="fa fa-times"></i></button>
        </form>
        @endif
    </td>
</tr>
@endforeach
</tbody></table></div>
@if(!$leaves->isEmpty())
    @include('center.partials.center_pagination', ['paginator' => $leaves, 'itemLabel' => 'đơn'])
@endif
@endif
</div>
@stop

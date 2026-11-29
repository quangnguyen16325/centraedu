@extends('admincp.ad_master')
@section('content')
<!-- page content -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>CHI TIẾT KHỐI LƯỢNG ĐĂNG KÝ HỌC PHẦN THU HỌC PHÍ SINH VIÊN THEO TÍN CHỈ
		  <a href="/admincp/getKhoiLuongTong"><button class="btn btn-success btn-sm">Khối lượng tổng</button></a>
          @if($time)
            <small class="text-muted" style="font-size:13px; font-weight:normal; margin-left:8px;">
              <i class="fa fa-clock-o"></i> Cache: {{ $time }}
              &nbsp;<a href="/admincp/getKhoiLuong?cache=1" class="btn btn-xs btn-default" title="Tạo lại cache">
                <i class="fa fa-refresh"></i> Cập nhật
              </a>
            </small>
          @endif
		</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <table id="datatable-buttons" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>Khóa</th>
            <th>Mã sinh viên</th>
            <th>Họ và tên</th>
            <th>Mã HP</th>
            <th>Tên lớp học phần</th>
            <th>Số TC</th>
            <th>Ngày đăng ký</th>
            <th>Lần học</th>
            <th>Ngành</th>
		  </tr>
          </thead>

          <tbody class="lophocphan">
          @if(!empty($ds))
            @foreach($ds as $item)
		     <tr class="even pointer">
                <td>{!! $item->khoahoc !!}</td>
                <td>{!! $item->masv !!}</td>
				<td>{!! $item->ten !!}</td>
				<td>{!! $item->mahocphan !!}</td>
				<td>{!! $item->tenlop !!}</td>
				<td>{!! $item->sotc !!}</td>
				<td>{!! $item->thoigiandk !!}</td>
				<td>{!! $item->lanhoc !!}</td>
				<td>{!! $item->tennganh !!}</td>
              </tr>
            @endforeach
          @else
            <tr><td colspan="9" class="text-center text-muted" style="padding:20px">Chưa có dữ liệu. File cache JSON chưa được tạo.</td></tr>
          @endif
          </tbody>
        </table>
      </div>
	
    </div>
  </div>

{{-- Toast cảnh báo thiếu cache --}}
@if(!$time || empty($ds))
<div id="cache-toast" style="
    position: fixed;
    top: 70px;
    right: 20px;
    z-index: 9999;
    min-width: 320px;
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-left: 5px solid #e67e22;
    border-radius: 6px;
    padding: 14px 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    font-size: 14px;
">
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
        <div>
            <strong><i class="fa fa-exclamation-triangle" style="color:#e67e22"></i> Cache chưa được tạo</strong><br>
            <span class="text-muted" style="font-size:13px;">
                File <code>khoiluong/*_chung.json</code> không tồn tại hoặc chưa được generate.
            </span>
            <br><br>
            <a href="/admincp/getKhoiLuong?cache=1" class="btn btn-warning btn-sm">
                <i class="fa fa-refresh"></i> &nbsp;Tạo cache ngay
            </a>
        </div>
        <button onclick="document.getElementById('cache-toast').style.display='none'"
                style="background:none;border:none;font-size:18px;cursor:pointer;margin-left:10px;color:#888;">&times;</button>
    </div>
</div>
@endif

<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
(function ($) {
			
		 $('.dialog_link').click(function () {
			 
			 if (jQuery.trim($(this).text()) != "0"){
				 $(".ui-dialog").remove();
				 hp = $(this).attr("id");
				 $('#dialog'+hp).dialog();
				return false;
			 }
	});
	})(jQuery);
	</script>
<style>
.ui-dialog {min-width: 700px }
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}

.badge-success {
    color: #fff;
    background-color: #28a745;
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop
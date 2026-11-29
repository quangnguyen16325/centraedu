<?php
if (session()->get('emailctsv') != ""){
?>
@extends('admincp.ad_master')	
<?php
}else{
	?>
@extends('gv.master')
<?php
}
?>
@section('content')
    <!-- page content -->
        <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="x_title">
      <h2>Danh sách sinh viên cảnh báo học vụ lớp {!! $lop->tenlop !!}</h2>
      <div class="clearfix"></div>
    </div>

    <div class="x_content">

      <p>Dưới đây là danh sách sinh viên bị cảnh báo học vụ học kỳ.... <code>Bạn có thể dùng để thông báo cho sinh viết biết thông tin tình hình học tập</code></p>


      <div class="table-responsive">
        <table class="table table-striped jambo_table bulk_action">
          <thead>
            <tr class="headings">
              <th>STT</th>
              <th>Mã Sinh viên</th>
              <th>Họ đệm</th>
              <th>Tên</th>
              <th>Ngày sinh</th> 
              <th>Email</th>
              <th>SĐT</th>
              <th align="center"></th>
            </tr>
          </thead>
            <?php $stt = 1; ?>
          <tbody>
            @foreach($dsCb as $item)
            <tr>
                <td align="center">{!! $stt++ !!}</td>
                <td align="center">{!! $item->masv !!}</td>
                <td align="left">{!! $item->hodem !!}</td>
                <td align="left">{!! $item->ten !!}</td>
                <td align="left">{!! $item->ngaysinh !!}</td>
                <td align="left">{!! $item->email !!}</td>
                <td align="left"></td>
                <td align="left"></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>        
    </div>
  </div>
</div>
</div>
</div>
</div>
    <!-- /page content -->
@stop
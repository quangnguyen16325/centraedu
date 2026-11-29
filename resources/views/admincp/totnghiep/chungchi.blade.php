@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách sinh viên lớp {!! $lopsh['tenlop'] !!}</h2>
				<a style="float:right" href="/admincp/xet-tot-nghiep/chung-chi-excel/<?php echo $id;?>"><button class="btn btn-primary">Excel</button></a>
                <div class="clearfix"></div>
            </div>         
        </div>
      </div>
    </div>
  
        <!-- top tiles -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Chi tiết chứng chỉ</h2>              
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-striped jambo_table bulk_action">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã sinh viên</th>
                        <th>Họ đệm</th>
                        <th>Tên</th>
                        <th>Ngày sinh</th>
                        <th>Thể chất</th>
                        <th>Quốc phòng</th>
                        <th>Ngoại ngữ</th>
                        <th>Tin học</th>
                        <th>Tốt nghiệp</th>
                    </tr>
                    </thead>
                    <tbody class="dsdiem">
                    <?php $stt=1; ?>
                    @foreach($dsSv as $item)
                        <tr>
                            <td scope="row">{!! $stt++ !!}</td>
                            <td>{!! $item['masv'] !!}</td>
                            <td>{!! $item['hodem'] !!}</td>
                            <td>{!! $item['ten'] !!}</td>
                            <td>{!! $item['ngaysinh'] !!}</td>
                            <td><input type="text" value="{!! $item['thechat'] !!}" class="{!! $item['masv'] !!} form-control" name="{!! $item['masv'] !!} thechat" size="12" onkeyup="myFunction('{!! $item['masv'] !!}','1',this.value)"></td>
                            <td><input type="text" value="{!! $item['quocphong'] !!}" class="{!! $item['masv'] !!} form-control" name="{!! $item['masv'] !!} quocphong" size="12" onkeyup="myFunction('{!! $item['masv'] !!}','2',this.value)"></td>
                            <td><input type="text" value="{!! $item['ngoaingu'] !!}" class="{!! $item['masv'] !!} form-control" name="{!! $item['masv'] !!} ngoaingu" size="12" onkeyup="myFunction('{!! $item['masv'] !!}','3',this.value)"></td>
                            <td><input type="text" value="{!! $item['tinhoc'] !!}" class="{!! $item['masv'] !!} form-control" name="{!! $item['masv'] !!} tinhoc" size="12" onkeyup="myFunction('{!! $item['masv'] !!}','4',this.value)"></td>
                            <td>
                              @if($item['type'] == 8)
                                Đã tốt nghiệp
                              @endif

                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
        <!-- /top tiles -->
<script>
  function myFunction(_masv,_loai,_value) {
       
          var url = "{{ url('admincp/xet-tot-nghiep/ad_save_chungchi') }}";
          var token = '{{ csrf_token() }}';

           //var a = parseFloat(document.getElementById('diem-hoc-phan').value);

          $.post(url, {
              masv: _masv,
              loai: _loai,
              thongtin: _value,
              _token: token
          }, function (data) {

          });

   }
</script>
    <!-- /page content -->
@stop
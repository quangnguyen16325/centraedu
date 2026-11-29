@extends('sv.sv_master')
@section('content')
    <!-- page content -->
    
        <!-- top tiles -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Chi tiết chứng chỉ để xét tốt nghiệp</h2>              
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
                        <th>Chứng chỉ Thể chất</th>
                        <th>Chứng chỉ Quốc phòng</th>
                        <th>Chứng chỉ Ngoại ngữ</th>
                        <th>Chứng chỉ Tin học</th>
                        <th></th>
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
                            <td>{!! $item['thechat'] !!}</td>
                            <td>{!! $item['quocphong'] ? $item['quocphong'] : "Chưa có" !!}</td>
                            <td>{!! $item['ngoaingu'] ? $item['ngoaingu'] : "Chưa có" !!}</td>
                            <td>{!! $item['tinhoc'] ? $item['tinhoc'] : "Chưa có" !!}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
				<hr/>
				<u>Lưu ý</u>
				<br/>
				1. Phòng Đào tạo đã cập nhật các chứng chỉ Giáo dục Quốc Phòng - Giáo dục thể chất - Ngoại ngữ.  Sinh viên kiểm tra lại toàn bộ thông tin của mình;
				<br/>
				2. Trường hợp những sinh viên xin miễn học do đã có các chứng chỉ tương ứng thì phải photo chứng chỉ (không cần công chứng) và kèm bản chính nộp về Phòng Đào tạo để đối chiếu; 
<br/>
				3. Đối với sinh viên ngành Quản trị kinh doanh phải có thêm chứng chỉ Tin học cơ bản.  
<br/>
				Mọi thắc mắc sinh viên liên hệ Phòng Đào tạo để giải đáp.
<br/><br/>
				Phòng Đào tạo.
				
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
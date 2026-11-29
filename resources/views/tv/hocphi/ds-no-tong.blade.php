@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

@if($dsno!=null)
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
          <h2>Thống kê danh sách nợ học phí</h2>
          <div class="clearfix"></div>
        </div>
    <a class="btn btn-primary"  style="float: right" href="" role="button">Đưa sinh viên ra khỏi lớp học phần</a>
    <table id="datatable" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th>STT</th>
                          <td>Mã sinh viên</td>
                          <td>Tên Sinh viên</td>
                          <td>Tổng số TC nợ</td>
                          <td>Học phần nợ</td>
                          <td>Số nợ</td>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <?php $tonghoclai=0; $tonghocmoi=0?>
                  @foreach ($dsno as $key=>$item)
                    <?php $tonghocmoi+=$item->tienmoi; 
                          $tonghoclai+=$item->tienlai;
                    ?>
                    <td> {{$key+1}} </td>
                    <td> {{$item->masv}}</td>
                    <td> {{$item->hodem."  ".$item->ten}}</td>
                    <td>{{$item->slmonmoi+ $item->slmonlai}}</td>
                    <td>{{number_format($item->tienmoi  + $item->tienlai )}}</td>
                    <td><a href="{{route('ad.getNoHocPhiTongSV')}}?masv={{$item->masv}}">Xem chi tiết SV này</a></td>
                  </tr>
                  @endforeach
                      </tbody>
                    </table>
                    <h3 >Tổng thu nợ học mới: <span style="color:red">{{number_format($tonghocmoi)}}</span></h3>
                    <h3 >Tổng thu nợ học lại: <span style="color:red">{{number_format($tonghoclai)}}</span></h3>
</div>
</div>
</div>
  <script >

      // $('#reportrange_right').data('daterangepicker');
      $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
      console.log(ev);
      $('#daterange').val('');
    });
  </script>
@endif
@stop
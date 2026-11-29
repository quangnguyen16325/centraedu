@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách nợ học phí</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="{{route('ad.getNoHocPhi')}}" class="form-horizontal form-label-left">
              <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="hocky" class="hocky select2_single form-control">
                        @if ($nhHienhanh["hocky"]==1)
                            <option value="1">Học kỳ 1</option>
                            <option value="2">Học kỳ 2</option>
                            <option value="3">Học kỳ hè</option>
                        @elseif ($nhHienhanh["hocky"]==2)
                            <option value="2">Học kỳ 2</option>
                            <option value="1">Học kỳ 1</option>
                            <option value="3">Học kỳ hè</option>
                        @elseif ($nhHienhanh["hocky"]==3)
                            <option value="3">Học kỳ hè</option>
                            <option value="1">Học kỳ 1</option>
                            <option value="2">Học kỳ 2</option>
                        @endif
                      </select>
                    </div>
                  </div>
                
                <!-- Năm học -->
                  <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="namhoc" class="namhoc select2_single form-control">
                        @foreach ($namhoc as $item)
                          <option value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="ln_solid"></div>
                  <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                      <button type="submit" class="btn btn-primary">Xem học phí</button>
                    </div>
                  </div>  
      </form>
    </div>
  </div>
</div>
</div>
@if($dsno!=null)
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
          <h2>Thống kê</h2>      
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
    Danh sách hóa đơn:  <a class="btn btn-primary" id="hudoacucmanh" style="float: right" href="javascript:void(0)" role="button">Loại sinh viên khỏi lớp học phần</a>
          <table id="datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>STT</th>
                <td>Mã sinh viên</td>
                <td>Tên Sinh viên</td>
                <td>Tổng số TC nợ</td>
                <td>Số nợ</td>
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php $tonghoclai=0; $tonghocmoi=0?>
                  @foreach ($dsno as $key=>$item)
                    <td> {{$key+1}} </td>
                    <td> {{$item->masv}}</td>
                    <td> {{$item->hodem."  ".$item->ten}}</td>
                    <td>{{$item->slmonmoi+ $item->slmonlai}}</td>
                    <td>{{number_format($item->slmonmoi * $hoadon->dongia_hocmoi + $item->slmonlai * $hoadon->dongia_hoclai)}}</td>
                  </tr>
                  @endforeach
       
            </tbody>
          </table>
          <h3 >Tổng thu nợ học mới: <span style="color:red">{{number_format($tonghocmoi)}}</span></h3>
          <h3 >Tổng thu nợ học lại: <span style="color:red">{{number_format($tonghoclai)}}</span></h3>
      </div>
    </div>
  </div>
</div>
  <script >

      // $('#reportrange_right').data('daterangepicker');
      $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
      console.log(ev);
      $('#daterange').val('');
    });
      $('#hudoacucmanh').click(function(event) {
          submit_post_via_hidden_form(
                 '{!!route("ad.postCamThiDoHocPhi")!!}',
                {
                    _token:'{{ csrf_token() }}',
                    hocky:<?=(isset($_GET['namhoc']))?$_GET['namhoc']:""?>,
                    namhoc:<?=(isset($_GET['hocky']))?$_GET['hocky']:""?>
                }
            );
      });
      function submit_post_via_hidden_form(url, params) {
    var f = $("<form target='_blank' method='POST' style='display:none;'></form>").attr({
        action: url
    }).appendTo(document.body);

    for (var i in params) {
        if (params.hasOwnProperty(i)) {
            $('<input type="hidden" />').attr({
                name: i,
                value: params[i]
            }).appendTo(f);
        }
    }

    f.submit();

    f.remove();
}
  </script>
@endif
@stop
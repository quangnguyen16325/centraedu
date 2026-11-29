@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách sinh viên lớp</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="{{route('ad.getHPThongKe')}}" class="form-horizontal form-label-left">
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

            <div class="form-group">
              <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
              </label>
              <div class="col-md-6 col-sm-6 col-xs-12">
                <input type="hidden" name="start" id="daterange_input_start">
                <input type="hidden" name="end" id="daterange_input_end">
                <div class="well" style="overflow: auto">
                  <div class="col-md-9">
                    <div id="reportrange_right" class="pull-left" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc">
                      <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                      <span>December 30, 2014 - January 28, 2015</span> <b class="caret"></b>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="ln_solid"></div>
            <div class="form-group">
              <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                <button type="submit" class="btn btn-primary">Xem học phí</button>
              </div>
            </div>  

            
        <div class="clearfix"></div>
          
         
      </div>

      </form>
      </div>
    </div>
  </div>
</div>

@if($hoadonlist!=null)
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">
          Thống kê học phí <b><?php if(isset($_GET['start'])&& isset($_GET['end'])) echo "từ ".$_GET['start']." đến ".$_GET['end'] ?></b>
        </div>
    <div class="x_content">
      <table id="datatable" class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>STT</th>
            <td>Mã hóa đơn</td>
            <td>Mã sinh viên</td>
            <td>Tên Sinh viên</td>
            <td>Người thu</td>
            <td>Ngày thu</td>
            <td>Số tiền</td>
          </tr>
        </thead>
        <tbody>
          <tr>
            @foreach ($hoadonlist as $key=>$item)
            @if($item->sobienlai)
              <td> {{$key+1}} </td>
              <td> {{sprintf('%0' . 7 . 's', $item->sobienlai )}} </td>
              <td>{{$item->masv }}</td>
              <td>{{$item->hodemsv." ".$item->tensv }}</td>
              <?php 
                $tongtien = 0;
                    $str = "[";
                        foreach ($hoadonall as $h) {
                            if($h->sobienlai == $item->sobienlai){
                                $str=$str.'"'.$h->hpid.'",';
                                $tongtien+= $h->sotien;
                            }
                        }
                         $str=substr($str, 0,strlen($str)-1)."]";
                     ?> 
                     <td>{{number_format($tongtien)}}</td>
                      <td>{{$item->ngaythu}}</td>
                         <td>{{$item->hodem." ".$item->ten }}</td>
                    <!--  <td>

                    <a href="javascript: void(0)" onclick="inhoadon({{$str}})">In Hóa Đơn Số {{$item->sobienlai}}</a> -->
                    </td>
                     </tr>
                @endif
                @endforeach  
        </tbody>
      </table>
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
  </script>
@endif
@stop
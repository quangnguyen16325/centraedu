@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Thống kê điểm học phần</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
             <div class="alert alert-info">
                Dữ liệu được thống kê theo <b>Năm học {!! $nhHienhanh->id ?? '...' !!} - Học kỳ {!! $nhHienhanh->hocky ?? '...' !!}</b> đã chọn ở thanh công cụ phía trên.
             </div>
          </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách học phần</h2>
        
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã học phần</th>
            <th>Tên học phần</th>
            <!-- <th>Số TC</th> -->
            <th>Số lượng A</th>
            <th>Số lượng B</th>
            <th>Số lượng C</th>
            <th>Số lượng D</th>
            <th>Số lượng F</th>
          </tr>
          </thead>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dshp as $item)
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">{!! $item['mahocphan'] !!}</a></td>
                <td class=" ">{!! $item['tenhocphan'] !!}</td>
                <!-- <td class=" ">{!! $item['soTC'] !!}</td> -->
                <td>{{$item->countA}}</td>
                <td>{{$item->countB}}</td>
                <td>{{$item->countC}}</td>
                <td>{{$item->countD}}</td>
                <td>{!!($item->countF>25)?'<span style="color: red">'.$item->countF.'</span>':'<span>'.$item->countF.'</span>'!!}</td>
            @endforeach
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
  

  <!-- /top tiles -->
<!-- /page content -->
@stop
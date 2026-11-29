@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

@if($dsno!=null)
<div class="row">
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
          <h2>Chi tiết nợ học phí</h2>
          <div class="clearfix"></div>
        </div>
    <table id="datatable" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th>STT</th>
                          <td>Tên lớp học phần</td>
                          <td>Số TC</td>
                          <td>Năm học</td>
                          <td>Học kỳ</td>
                          <td>Số nợ</td>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                        <?php $tonghoclai=0; $tonghocmoi=0?>
                  @foreach ($dsno as $key=>$item)
                    <?php 
                      if($item->lanhoc==1) $tonghocmoi+=$hoadon->dongia_hocmoi*$item->soTC; 
                      else $tonghoclai+=$hoadon->dongia_hoclai*$item->soTC;
                    ?>
                    <td> {{$key+1}} </td>
                    <td> {{$item->tenlop}}</td>
                    <td> {{$item->soTC}}</td>
                    <td>{{$item->nambatdau."-".$item->namketthuc}}</td>
                    <td>{{$item->hocky}}</td>
                    <td>{{number_format(($item->lanhoc==1)?$hoadon->dongia_hocmoi*$item->soTC:$hoadon->dongia_hoclai*$item->soTC)}}</td>
                  </tr>
                  @endforeach
                      </tbody>
                    </table>
                    <h3 >Tổng thu nợ học mới: <span style="color:red">{{number_format($tonghocmoi)}}</span></h3>
                    <h3 >Tổng thu nợ học lại: <span style="color:red">{{number_format($tonghoclai)}}</span></h3>
</div>
</div>
</div>
@endif
@stop
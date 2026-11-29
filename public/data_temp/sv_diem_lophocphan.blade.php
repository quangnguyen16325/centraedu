@extends('gv.master')
@section('content')
<!-- page content -->
<div class="right_col" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Sinh viên lớp học phần: <b><u>{!! $lophp['tenlop'] !!}</u></b> </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table id="datatable-fixed-header" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã Sinh viên</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp SH</th>
            <th align="center">CC</th>
            <th align="center">GK</th>
            <th align="center">CK</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
                ?>
            @foreach($dssvlhp as $item)
              <tr class="even pointer">
                <td align="center" class=" ">{!! $stt++ !!}</td>
                <td class=" ">{!! $item->masv !!}</td>
                <td class=" ">{!! $item->hodem !!}</td>
                <td class=" ">{!! $item->ten !!}</td>
                <td align="center" class=" ">{!! $item->tenlop !!}</td>
                <td align="center" class=" "><input type="text"  class="form-control" size="5"></td>
                <td align="center" class=" "><input type="text"  class="form-control" size="5"></td>
                <td align="center" class=" "><input type="text"  class="form-control" size="5"></td>
              </tr>
             @endforeach
            <?php
              /*}
            } */?>
          </tbody>
        </table>
      </div>
    </div>
  </div>


  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop
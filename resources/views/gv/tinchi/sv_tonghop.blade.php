@extends('gv.master')
@section('content')
<!-- page content -->
<style>

.ui-dialog {width:50% !important}
</style>
<div class="" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách đăng ký tín chỉ toàn Khoa</b> </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">

<script>

$(document).ready(function () {
	
	
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         masv = $(this).attr("id");
		 $('#dialog'+masv).dialog();
        return false;
    });
});
</script>
        <table  id="datatable-fixed-header" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th width="7%">STT</th>
            <th >Thẻ SV</th>
            <th colspan=2>Họ tên sinh viên</th>
            <th>Lớp</th>
            
            <th width="15%">Tình hình chuyên cần</th>
            <th width="20%">Đăng ký khối lượng</th>
            <th width="20%">Học phí</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
                ?>
            @foreach($dssvlsh as $item)
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">
                  {!! $item->masv !!}
				  </td>
				<td class=" ">
                                
				<b>{!! $item->hodem !!}</b>
<td class=" ">
                
				{!! $item->ten !!}</b> <br>
                </td><td class=" ">
                <?php 
				
				foreach ($lopsh as $v){
					
					if ($v->id == $item->lopsh_id){
						echo " ".$v->tenlop;
						break;
					}
				}
				
				
				?>
				</b> <br>
                </td>
				<?php
				$results = DB::select("SELECT DISTINCT(DATE(a.ngaynghi)) AS ngaynghi, b.tenlop FROM table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = '$item->masv' AND a.ngaynghi > '$ngaybatdau' AND a.trangthai = 0");
				$songaynghi = count($results);
				?>
                <td class=" " align="center">
                    
                       Vắng {!! $songaynghi !!}
					
				</td>
				<td align="center">
				<?php
				$xacnhankhoiluong = false;
				foreach ($dsdkkhoiluong as $v){
					
					if ($v->masv == $item->masv){
						$xacnhankhoiluong = true;
						echo " ".$v->sotc. "TC";
						
						?>
						
						<?php
						break;
					}
				}
				
				if (!$xacnhankhoiluong) echo "<span style='color: red'>Chưa xác nhận</span>";
				?>
				
				</td>
					<td align="center">
				<?php
				$nophocphi = false;

				foreach ($dsdanophocphi as $v){
					
					if ($v->masv == $item->masv){
						$nophocphi = true;
						echo "Đã nộp học phí ";
						break;
						?>
						
						<?php
					}
				}
				if (!$nophocphi) echo "<span style='color: red'>Chưa nộp học phí</span>";
				
				?>
				
				</td>
				
              </tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop
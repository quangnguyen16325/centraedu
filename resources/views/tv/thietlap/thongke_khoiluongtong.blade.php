@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>DANH SÁCH SINH VIÊN TRÌNH ĐỘ ĐẠI HỌC<br/>
ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP HKII- 2020 - 2021 THEO TÍN CHỈ
		
          <small>

           
          </small>
		  </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th style="vertical-align: middle" rowspan="2">STT							
</th>
            <th style="vertical-align: middle"  rowspan="2">Mã sinh viên</th>
            <th style="vertical-align: middle"  rowspan="2">Họ và tên</th>
            <th style="vertical-align: middle"  rowspan="2">Lớp sinh hoạt</th>
           
            <th style="vertical-align: middle; text-align:center"  colspan="4">TC đăng ký</th>
           
            <th style="vertical-align: middle"  rowspan="2">Tổng</th>
            <th style="vertical-align: middle"  rowspan="2">Ngành</th>
            <th style="vertical-align: middle"  rowspan="2">Tiền nộp</th>
            <th style="vertical-align: middle"  rowspan="2">Tiền giảm 5%</th>
			</tr>
			
			
          <tr>
           
            <th>TC học lần 1</th>
            <th>TC học lại</th>
            <th>GDTC</th>
            <th>TADB</th>
           
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; $totalsv = 0; $totallop = 0; 
		  
		  $total1 = 0;
		  $total2 = 0;
		  $total3 = 0;
		  $total4 = 0;
		  
				$dongiass = json_decode(\App\Helpers\CacheHelper::getRaw('config/dongia_hocphi.json'));
				
				
		  ?>
            @foreach($dssv as $item)
				<?php
				
					
				$dongia = "";

				foreach ($dongiass as $d){
					
					if ($d->nganh_id == $item[4]){
						
						$dongia = $d->dongia_hocmoi;
					}
				}
			
				$total = 0;
				?>
		     <tr class="even pointer">
                <td class=" "><?php echo $stt++;?></a></td>
                <td class=" ">
				{!! $item[0] !!}
				</td> 
				<td class=" ">
				{!! $item[1] !!}
				</td>
				<td class=" ">
				{!! $item[2] !!}
				</td>
				
				<td class=" ">
					<?php 
					foreach ($ds1 as $v){
						if (trim($v->masv) == trim($item[0])){
							$total1+= $v->sotc;
							$total+=$v->sotc;
					?>
						<?php echo $v->sotc;?>
					<?php
						}
					}
					?>
				</td>
				<td class=" ">
					<?php 
					foreach ($ds2 as $v){
						if (trim($v->masv) == trim($item[0])){
							$total2+= $v->sotc;
							$total+=$v->sotc;
					?>
						<?php echo $v->sotc;?>
					<?php
						}
					}
					?>
				</td>
				<td class=" ">
					<?php 
					foreach ($dstc as $v){
						if ($v->masv == $item[0]){
							$total3+= $v->sotc;
							$total+=$v->sotc;
					?>
						<?php echo $v->sotc;?>
					<?php
						}
					}
					?>
				</td>
				<td class=" ">
					<?php 
					foreach ($tadb as $v){
						if ($v->masv == $item[0]){
							$total4+= $v->sotc;
							$total+=$v->sotc;
					?>
						<?php echo $v->sotc;?>
					<?php
						}
					}
					?>
				</td>
				
				<td class=" ">
				<?php echo $total;?>
				</td>
				<td class=" ">
				{!! $item[3] !!}
				</td>
				<td><?php
					$tiennop1 = $dongia*$total;
					echo $tiennop1;
					?></td>
					<td><?php
					$tiengiam =$tiennop1 * 0.05;
					echo $tiengiam;
					?></td>
              </tr>
            @endforeach
				<tr>
					<td colspan="4" align="right">Tổng</td>
					<td><b><?php echo $total1;?></b></td>
					<td><b><?php echo $total2;?></b></td>
					<td><b><?php echo $total3;?></b></td>
					<td><b><?php echo $total4;?></b></td>
					<td><?php $tong = $total1+$total2+$total3+$total4; echo $tong;?></td>
					<td><?php
					$tiennop = $dongia*$tong;
					echo $tiennop;
					?></td>
					
					<td><?php
					echo ($tiennop * 0.05);
					?></td>
				</tr>
          </tbody>
        </table>
      </div>
	
	
    </div>
  </div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
(function ($) {
				
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 
					 $(".ui-dialog").remove();
					 hp = $(this).attr("id");
					 
					 $('#dialog'+hp).dialog();
					return false;
				 }
		});
		})(jQuery);
		</script>
<style>
.ui-dialog {min-width: 700px }
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}

.badge-success {
    color: #fff;
    background-color: #28a745;
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop
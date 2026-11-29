@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  
                    <div class="x_title">
					
                        <h2>Danh sách sinh viên đăng ký trùng môn</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên lớp</th>
							<th>Kiểm tra còn thiếu</th>
							
						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */?>

							@foreach($thongtin as $item)
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" "><?php echo $item->tenlop;?></td>
								<td class=" ">
									<?php
									//LẤY TÊN LỚP
									
									$sql = "SELECT id, tenlop FROM table_lophocphan where id_hocphan=". $item->id_hocphan." AND namhoc = ".$item->namhoc." AND hocky= ".$item->hocky;
									$thongtinchitiet = DB::select($sql);
									echo $thongtinchitiet[0]->tenlop;
									?>
								</td><td>
								<?php echo "<a href='/admincp/lop-hoc-phan/sua-lop-hp/".$item->id."'>Chỉnh lại Lịch con của ".$thongtinchitiet[0]->tenlop."</a>";?>
								
								
								</td>
								
								<td>
								<div class="row">
								
								</div>
								</td>
								<td>
							
								</td>
							
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					
					
                    <div class="x_title">
					
                        <h2>Danh sách lớp học phần Lý thuyết trục trặc </h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên lớp</th>
							<th>Lớp cha</th>
							<th>Kiểm tra còn thiếu</th>
							
							

						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */?>

							@foreach($thongtin2 as $item)
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" "><?php echo $item->tenlop;?></td>
								<td class=" ">
									<?php
									//LẤY TÊN LỚP
									
									$sql = "SELECT id, tenlop FROM table_lophocphan where id_hocphan=". $item->id_hocphan." AND namhoc = ".$item->namhoc." AND hocky= ".$item->hocky;
									$thongtinchitiet = DB::select($sql);
									echo $thongtinchitiet[0]->tenlop;
									?>
								</td><td>
								<?php echo "<a href='/admincp/lop-hoc-phan/sua-lop-hp/".$item->id."'>Chỉnh lại Lịch con của ".$thongtinchitiet[0]->tenlop."</a>";?>
								
								
								</td>
								
								<td>
								<div class="row">
								
								</div>
								</td>
								<td>
							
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
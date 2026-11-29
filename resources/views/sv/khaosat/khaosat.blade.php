@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Khảo sát đăng ký học ghép/học cải thiện/học với lớp riêng
          <select class="hocky form-control" style="display: inline; width: auto;">
				  <?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])){
				  ?>
				  @if ($nhHienhanh["hocky"]==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh["hocky"]==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh["hocky"]==3)
				  @php
					  $hk3 = "selected";
				  @endphp
				  @endif

					 <option {{$hk1}} value="1">Học kỳ 1</option>
					  <option  {{$hk2}} value="2">Học kỳ 2</option>
					  <option  {{$hk3}} value="3">Học kỳ hè</option>
					<?php
					}else {
					?>
					  
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
					<?php
					}
					?>				
				</select>
				<select class="namhoc form-control"  style="display: inline; width: auto;">
				<?php
				
				if (!isset($_GET['hocky'])){
				?>
				  @foreach ($namhoc as $item)
					<?php
					$namhientai = "";
					?>
					@if ($nhHienhanh->id==$item->id)
					@php
						$namhientai = "selected";
					@endphp
					@else
					  $namhientai = "";
					@endif
					<option {{$namhientai}} value="{!! $item->id !!}">
					  Năm học {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
					</option>
				  @endforeach
				 <?php
				}else {
				?>
				@foreach ($namhoc as $item)
				<?php
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item->id) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item->id !!}">
                            Năm học {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
                          </option>
						  @endforeach
					<?php
					}
					?>
				</select>
					
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        
		
<script>

$(document).ready(function () {
	
	
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         id = $(this).attr("id");
		 $('#dialog'+id).dialog({width: 600});
        return false;
    });
});
</script>
	<div class="Khaosat">
        <h2>Khảo sát nhu cầu học lại, học cải thiện từ ngày <?php echo $khaosat[0]->ngaybatdau;?> - <?php echo $khaosat[0]->ngayketthuc?></h2>
        
        <table  class="table table-striped jambo_table bulk_action">
            <tr>
                <td>Năm học: 2020-2021</td>
                <td>Thời gian bắt đầu mở khảo sát: <span class="fa fa-fw fa-calendar"></span><b><?php echo $khaosat[0]->ngaybatdau;?></td>
            </tr>
            <tr>
                <td>Học kỳ: 1</b></td>
                <td>Thời gian kết thúc mở khảo sát: <span class="fa fa-fw fa-calendar"></span><b><?php echo $khaosat[0]->ngayketthuc?></b></td>
               
            </tr>
            
        </table>
		
		<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			<div class="alert alert-success">
		  <strong> Danh sách học phần bạn đã đăng ký yêu cầu học lại cải thiện!</strong> 
		</div>
		
		<table class="table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th style="width: 10%;">Mã học phần</th>
				<th width="50%">Tên học phần</th>
				<th style="width: 10%;">Số tín chỉ</th>
			</tr>
			</thead>
			<tbody>
			<script>
					function sortTable() {
					  var table, rows, switching, i, x, y, shouldSwitch;
					  table = document.getElementById("total_hp");
					  switching = true;
					  /* Make a loop that will continue until
					  no switching has been done: */
					  while (switching) {
						// Start by saying: no switching is done:
						switching = false;
						rows = table.rows;
						/* Loop through all table rows (except the
						first, which contains table headers): */
						for (i = 1; i < (rows.length - 1); i++) {
						  // Start by saying there should be no switching:
						  shouldSwitch = false;
						  /* Get the two elements you want to compare,
						  one from current row and one from the next: */
						  x = rows[i].getElementsByTagName("TD")[4];
						  y = rows[i + 1].getElementsByTagName("TD")[4];
						  
						  // Check if the two rows should switch place:
						  if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
							// If so, mark as a switch and break the loop:
							shouldSwitch = true;
							break;
						  }
						}
						if (shouldSwitch) {
						  /* If a switch has been marked, make the switch
						  and mark that a switch has been done: */
						  
						  rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
						  switching = true;
						}
					  }
					}
					
					</script>
			<?php
			$i=0;
			$total_tc = 0;
		   foreach ($khao_sat_chitiet as $ks){
			   $i++;
					?>
				<tr>
				<td><?php echo $i;?></td>
				<td><?php echo $ks->mahocphan;?></td>
				<td><?php echo $ks->tenhocphan;?></td>
				<td><?php echo $ks->soTC;?></td>
				</tr>
		   <?php 
			$total_tc +=$ks->soTC;
		   } ?>
		   <tr>
		   <td colspan="3">Đơn giá/tín chỉ ngành <b><?php echo $nganh[0]->tennganh;?></b></td>
		   <td><?php echo number_format($nganh[0]->dongia_hocmoi);?> đ</td>
		   </tr>
		   <tr>
		   <td colspan="3"><b>Tổng tiền phải nộp</b></td>
		   <td><?php echo number_format($nganh[0]->dongia_hocmoi * $total_tc);?> đ</td>
		   </tr>
			</tbody>
		</table>
		</div>
        <h2 class="title-khaosat"><span class="fa fa-fw fa-th-list"></span> Danh sách tất cả học phần </h2>
        <?php
        //$total_ = round(count($chuongtrinh) / 2,0);
		$total = 77;
        ?>
        </ul>
        <div id="thongbao">
           
               <table id="total_hp" class="table table-striped jambo_table bulk_action">
                    <thead>
                    <tr>
                        <th class="hidden-xs" style="width: 40px;"><div style="text-align:center">STT</div></th>
                        <th class="hidden-xs" style="width: 10%;"><div style="text-align:center">Mã học phần</div></th>
                        <th align="center" width="30%"><div style="">Tên học phần</div></th>
                        <th align="center" style="width: 5%;"><div style="text-align:center">Số tín chỉ</div></th>
                        <th align="center" style="width: 15%;"><div style="text-align:center">Trạng thái</div></th>
                         <th align="center" style="width: 8%"><div style="text-align:center">Điểm<br/>(nếu đã học)</div></th>
						 <th align="center" style="width: 15%;"><div style="text-align:center">Tình trạng <br/>mở lớp HP</div></th>
                        <th align="center" style="width: 15%;"><div style="">Đăng ký <br/>học ghép</div></th>
                        <th align="center" style="width: 15%;"><div style="">Khảo sát<br/> mở lớp mới</div></th>
                    </tr>
                    </thead>
                    <?php
					$i=0;
                   foreach ($dsLophp as $h){
					   $i++;
					   
                            ?>
						<form action="<?php echo route('sv.themKhaoSat',$h->id); ?>" method="POST">
						
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
                            <tr class="hk">
                                 <td class="hidden-xs" > <?php echo $i;?>  </td>
								 <td class="hidden-xs" ><?php echo $h->mahocphan;?> </td>
								 <td title="<?php echo $h->id;?>"><?php echo $h->tenhocphan;?></td>  
								 <td align="center"><?php echo $h->soTC;?> TC</td>  
								 <td align="center">
								 <?php
								
									 $danghoc = true; 
									if ($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id){
										echo "<span class='a' style='color: #008000'><b>Đang học ";
										foreach($namhoc as $n){
											if ($n['id'] == $h->namhoc){
												echo "HK ".$h->hocky." / ".$n['nambatdau']."-".$n['namketthuc'];
												
											}
												
										}
										echo "</b></span>";
									}else{
										//CHƯA HỌC
										if ($h->namhoc == 0){
											echo "<span class='a' style='color: #000; font-style:italic'>Đợi</span>";
										}else{
											// ĐÃ HỌC
											echo "<span class='a' style='color: #000'><b>Đã học ";
											foreach($namhoc as $n){
												if ($n['id'] == $h->namhoc){
													echo "HK ".$h->hocky." / ".$n['nambatdau']."-".$n['namketthuc'];
												}
													
											}
											echo "</b></span>"; 
										}
									}
								
								 ?>
								 </td>
								
								 
								 <td align="center">
								 <?php 
								 $danghoc = false;
									if ($h->trangthai == "0"){
									}else{
										switch($h->trangthai){
											case "F" : echo "<span class='e' style='color: red'><b>F</b></span> (Nợ)"; break;
											case "D" : echo "<span class='f' style='color: red'><b>D</b></span>"; break;
											case "C" : echo "<span class='d' style='color: '><b>C</b></span>"; break;
											case "B" : echo "<span class='c' style='color: '><b>B</b></span>"; break;
											case "A" : echo "<span class='b' style='color: blue'><b>A</b></span>"; break;
											case "E" : default: $h->trangthai; break;
										}
									}
									?></td>
									
									<td align="center">								 
								 <?php
								 
								 $tinhtranglop = DB::select("SELECT id FROM table_lophocphan WHERE id_hocphan=? AND namhoc = ? AND hocky = ?", [$h->id, $nhHienhanh->id, $nhHienhanh->hocky]);
								 echo count($tinhtranglop) > 0 ? "<span style='color: blue'>Đang mở lớp</span>" : "Chưa có lớp";
								 ?>
								</td>
								 
								 <td>
								<?php
								if ((($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id) || $h->trangthai == "")){
								}else{
									
									 if ($h->dangky == "0"){
										 if ($danghoc == true){
										 }else{
											 if ($h->trangthai != "A" && count($tinhtranglop) > 0){
												?>
											  <button type="submit" 
											  <?php echo (time() >= strtotime($khaosat[0]->ngaybatdau) && time() <= strtotime($khaosat[0]->ngayketthuc)) ? "" : "disabled ";?>
											  class="btn btn-<?php echo $h->trangthai != "B" ? "success" : "light";?>">Đăng ký</button>
											 <?php } ?>
											 
									 </form>
									 <?php
										 }
									 }
								 
									else{
									 ?>
									 </form>
									 <form action="<?php echo route('sv.xoaKhaoSat',$h->id); ?>" method="POST">
							
							  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
									 <button type="submit" 
									<?php echo (time() >= strtotime($khaosat[0]->ngaybatdau) && time() <= strtotime($khaosat[0]->ngayketthuc)) ? "" : "disabled ";?>
									 class="btn btn-danger">Hủy đăng ký</button>
								   </form>
									 <?php
									 }
								 }
								 ?>
								 </td>  
								 
								 
								  <td>
								 <?php
								 if ((($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id) || $h->trangthai == "")){
								}else{
									 if ($h->dangky == "0"){
										 if ($danghoc == true){
										 }else{
											 if ($h->trangthai != "A" && count($tinhtranglop) == 0){
										?>
										 <button type="submit" 
										 <?php echo (time() >= strtotime($khaosat[0]->ngaybatdau) && time() <= strtotime($khaosat[0]->ngayketthuc)) ? "" : "disabled ";?>
										 class="btn btn-<?php echo $h->trangthai != "B" ? "success" : "light";?>">Đề nghị mở lớp</button>
												 <?php } ?>
												 
										 </form>
										 <?php
										}
									 }else{
									 ?>
									 </form>
									 <form action="<?php echo route('sv.xoaKhaoSat',$h->id); ?>" method="POST">
							
							  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
									 <button type="submit" 
									<?php echo (time() >= strtotime($khaosat[0]->ngaybatdau) && time() <= strtotime($khaosat[0]->ngayketthuc)) ? "" : "disabled ";?>
									 class="btn btn-danger">Hủy đề nghị mở lớp</button>
								   </form>
									 <?php
									 }
								}
								 ?>
								 </td>  
                               </tr>
                       <?php
				   }
					?>				
                        
                      
                </table>
        
        </div>
		
        
		
    </div>
	
        <script>
		sortTable();
		</script>

  <!-- /top tiles -->
<!-- /page content -->
@stop
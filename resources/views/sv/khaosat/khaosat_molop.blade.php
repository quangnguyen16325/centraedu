@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
  
	<?php
	
		if ($khaosat == null){
			?>
			<h2>Hiện chưa có đợt mở đăng ký học mới - học vượt trong học kỳ này</h2>
			
			<hr/>
		Sinh viên có nhu cầu học vượt so với kế hoạch đào tạo, vui lòng gửi <a style="font-weight:bold" href="https://vku.udn.vn/tai-nguyen/phong-dao-tao/27-don-xin-hoc-vuot.html">đơn đăng ký mở lớp</a> về địa chỉ email: <a href="mailto:dangkytinchi@vku.udn.vn">dangkytinchi@vku.udn.vn</a> để được hỗ trợ.
			<?php
		}else{
		?>
    <div class="x_panel">
      <div class="x_title">
        <h2>Khảo sát mở lớp học phần riêng
		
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
					$array = array();
				?>
				  @foreach ($namhoc as $item)
					<?php
					if (!in_array($item->id, $array)) $array[] = $item->id;
					else continue;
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
					$array = array();
				?>
				@foreach ($namhoc as $item)
				<?php
				
				if (!in_array($item->id, $array)) $array[] = $item->id;
				else continue;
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
	
	
});
</script>
	<div class="Khaosat">
        <h2>Thời gian khảo sát mở lớp học phần riêng từ ngày

		<?php 
		$createdAt = Carbon::parse($khaosat[0]->ngaybatdau);
		echo $createdAt->format('d/m/Y H:i:s'); ?>
		
		
		- 
		<?php 
		$createdAt = Carbon::parse($khaosat[0]->ngayketthuc);
		echo $createdAt->format('d/m/Y H:i:s'); ?>
		
		</h2>
        
        <table  class="table table-striped jambo_table bulk_action">
            <tr>
                <td>Năm học: 2021-2022</td>
                <td>Thời gian bắt đầu khảo sát: <span class="fa fa-fw fa-calendar"></span><b><?php 
		$createdAt = Carbon::parse($khaosat[0]->ngaybatdau);
		echo $createdAt->format('d/m/Y H:i:s'); ?></td>
            </tr>
            <tr>
                <td>Học kỳ: <?php echo 
				$khaosat[0]->hocky == 3 ? "Hè" : $khaosat[0]->hocky;
				?></b></td>
                <td>Thời gian kết thúc khảo sát: <span class="fa fa-fw fa-calendar"></span><b><?php 
		$createdAt = Carbon::parse($khaosat[0]->ngayketthuc);
		echo $createdAt->format('d/m/Y H:i:s'); ?></b></td>
            </tr>
             <tr>
                <td colspan="2">Sinh viên chú ý thường xuyên kiểm tra tình trạng duyệt đồng ý ghép lớp tại đây</td>
            </tr>
            
        </table>
		
		<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			<div class="alert alert-success">
		  <strong> Danh sách yêu cầu của bạn</strong> 
		</div>
		
		<table class="table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th style="width: 10%;">Yêu cầu</th>
				<th style="width: 10%;">Mã học phần</th>
				<th width="50%">Tên học phần</th>
				<th style="width: 10%;">Số tín chỉ</th>
				<th style="width: 20%;">Trạng thái chấp thuận mở lớp riêng</th>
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
			$total_ok = 0;
		   foreach ($khao_sat_chitiet as $ks){
			   $i++;
					?>
				<tr>
				<td><?php echo $i;?></td>
				<td><b><?php echo $ks->loaikhaosat;?></b></td>
				<td><?php echo $ks->mahocphan;?></td>
				<td><?php echo $ks->tenhocphan;?></td>
				<td><?php echo $ks->soTC;?></td>
				<td><?php echo $ks->trangthai == 0 ? "<span style='color: red'>PĐT chưa đồng ý</span>" : "<span style='color: green'>Được chấp thuận</span>";?></td>
				</tr>
		   <?php 
			$total_tc +=$ks->soTC;
			if ($ks->trangthai == 1){
				$total_ok +=$ks->soTC;
			}
		   } ?>
		   <tr>
		   <td colspan="5">Đơn giá/tín chỉ ngành <b><?php echo $nganh[0]->tennganh;?></b></td>
		   <td></td>
		   </tr>
		   <tr>
		   <td colspan="5"></td>
		   <td></td>
		   </tr>
		   <tr>
		   <td colspan="5"><b>Tổng tiền nộp đã được Phòng Đào tạo được duyệt. Sinh viên cần nộp tiền học phí theo đúng thông báo</b></td>
		   <td><b><?php 
		   
				
			
			?> đ</b></td>
		   </tr>
			</tbody>
		</table>
		</div>
        <h2 class="title-khaosat"><span class="fa fa-fw fa-th-list"></span> Danh sách học phần chưa mở lớp trong học kỳ này</h2>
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
                        <th class="hidden-xs" style="width: 10%;"><div style="">Mã học phần</div></th>
                        <th align="center" width="30%"><div style="">Tên học phần</div></th>
                        <th class="hidden-xs" align="center" style="width: 5%;"><div style="text-align:center">Số tín chỉ</div></th>
                        <th align="center" style="width: 15%;"><div style="text-align:center">Đã học</div></th>
                         <th align="center" style="width: 8%"><div style="text-align:center">Điểm<br/>(nếu đã học)</div></th>
                         <th align="center" style="width: 15%"><div style="text-align:center">Số lượng đã <br/>đề nghị mở lớp</br> trong đợt này</div></th>
                        <th align="center" style="width: 20%;"><div style="">Khảo sát<br/> mở lớp mới</div></th>
                    </tr>
                    </thead>
                    <?php
					$ii=0;
                   foreach ($dsLophp as $h){
						
						//LOAI MON GIAO DUC THE CHAT
						$gdtc = DB::table('table_hocphan_loai')->select('values')->where('type','2')->first();
							
						$gdtc_value = explode(",",$gdtc->values);
						foreach ($gdtc_value as $da){
							if ($h->id == $da) {
								continue;
							}
						}
						//if ($h->id == 33 OR $h->id == 18 OR $h->id == 8  OR $h->id == 63 OR $h->id == 50 OR $h->id == 11  OR $h->id == 166  OR $h->id == 167) continue;
						if ($h->mahocphan == "") continue;
						
						
						//NEU CAC LOP DA MO THI BO QUA
						 $tinhtranglop = DB::select("SELECT id FROM table_lophocphan WHERE id_hocphan=? AND namhoc = ? AND hocky = ?", [$h->id, $nhHienhanh->id, $nhHienhanh->hocky]);
						 if  (count($tinhtranglop) > 0) continue;
						 
						 //NEU CAO DANG 
						 
						 //NEU CAC MON DANG HOC
						 if ($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id) continue;
						 
						 //NEU KHAC KHUNG CHUONG TRINH
						 if ($h->namhoc == 0) continue;
						 if ($h->soTC == 0) continue;
						 $ii++;
								
                            ?>
						
                            <tr class="hk">
                                 <td class="hidden-xs" > <div style="text-align:center"><?php echo $ii;?></div> </td>
								 <td class="hidden-xs" ><?php echo $h->mahocphan;?> </td>
								 <td title="<?php echo $h->id;?>"><?php echo $h->tenhocphan;?></td>  
								 <td class="hidden-xs" align="center"><?php echo $h->soTC;?> TC</td>  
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
											echo "<span class='a' style='color: #000'><b>";
											foreach($namhoc as $n){
												if ($n['id'] == $h->namhoc){
													echo "HK ".$h->hocky." / ".$n['nambatdau']."-".$n['namketthuc']."<br/>";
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
									
									if ($h->trangthai == ""){
										
										$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
									
										$doan_value = explode(",",$doan->values);
										if (!in_array($h->id, $doan_value)){
										}else{
											$diem_doan = DB::select("SELECT a.*, b.trangthai AS locked FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.hocphan_id=? AND  a.masv = ? AND b.lhp_id != '' ", [$h->id, $ttSv->masv]);
											
											if (count($diem_doan) > 0){
												//NEU MA QUA 1 HOC KY (TRU TRUONG HOP LA CHUA NHAP DIEM)
												if ($diem_doan[0]->locked == 0){
													$h->trangthai = $diem_doan[0]->diemchu ? $diem_doan[0]->diemchu : "F";
												}
											}
										}
									
									}
									
									if ($h->trangthai == "0"){
										
									}else{
										switch($h->trangthai){
											case "F" : echo "<span class='e' style='color: red'><b>F</b></span> (Nợ)"; break;
											case "D" : echo "<span class='f' style='color: red'><b>D</b></span>"; break;
											case "C" : echo "<span class='d' style='color: orange'><b>C</b></span>"; break;
											case "B" : echo "<span class='c' style='color: blue'><b>B</b></span>"; break;
											case "A" : echo "<span class='b' style='color: green'><b>A</b></span>"; break;
											case "E" : default: 
											
											//echo "<span class='e' style='color: red'><b>F</b></span> (Nợ)"; break;
											//$h->trangthai; break;
										}
									}
									
									
									?></td>
									
									<td>
									<div style="text-align:center">
									
									<?php
									$soluong = DB::select("SELECT a.*, b.* FROM table_khaosat_chitiet AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.hp_id=? AND a.dot_id = ?", [$h->id, $khaosat[0]->id]);
									//NEU CAC LOP DA MO THI BO QUA
									
									
									
									if( count($soluong) == 0){ echo "0";}
									else{
										echo '<span class="badge dialog_link" id='.  $h->id.' style=cursor:pointer>'.count($soluong)." <span class=hidden-xs'>yêu cầu</span></span>";
									}
									?> 
									</div>
									<div id="dialog{!! $h->id !!}" title="Chi tiết danh sách sinh viên đăng ký học phần" style="display:none; ">
										<table class="table table-striped jambo_table bulk_action" width="100%" >
											<tr>
												<td><b>ST</b></td>
												<td><b>Họ tên</b></td>
												<td><b>Mã SV</b></td>
												<td><b>Ngày đăng ký</b></td>
											</tr>
											<?php 
											$i=0;
											foreach($soluong as $s){
												echo "<tr>";
												echo  "<td>". ++$i."</td>";
												echo  "<td>". $s->hodem." ".$s->ten."</td>";
												echo  "<td>".$s->masv."</td>";
												echo  "<td>".$s->ngaydangky."</td>";
												echo "</tr>";
											}
											?>
										</table>
									</div>
									</td>
								
								  <td>
								 <?php
								 //HOC KY NAY THI KHONG MO NHE
								 if ((($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id))){
									 
								}else{
									 if ($h->dangky == "0"){
										 if ($danghoc == true){
										 }else{
											 if ($h->trangthai != "A" && count($tinhtranglop) == 0){
										?>
										<form class="sm<?php echo $h->id;?>" action="<?php echo route('sv.themKhaoSat',$h->id); ?>" method="POST">
						
										  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
										  <input type="hidden" name="dot_id" value="<?php echo $khaosat[0]->id;?>" >
										  <input type="hidden" class="nv<?php echo $h->id;?>" name="nv" value="" >
										 <button type="submit" 
										 <?php echo (time() >= strtotime($khaosat[0]->ngaybatdau) && time() <= strtotime($khaosat[0]->ngayketthuc)) ? "" : "disabled  title='Đã hết thời hạn đăng ký khảo sát đề nghị mở lớp' ";?>
										 class="btn btn-<?php echo $h->trangthai != "B" ? "success" : "light";?>" <?php echo $h->trangthai != "B" ? "onclick='return dkbuoi(". $h->id.");'" : "onclick='return dkbuoi(". $h->id.");confirm(\"Học phần này bạn được điểm B. Bạn có chắc chắn là muốn học ghép học phần này nữa không\")'";?>>
										 Đề nghị <br/>mở lớp</button>
										 </form>
												 <?php } ?>
												 
										 
										 <?php
										}
									 }else{
									 ?>
									 
									 <form action="<?php echo route('sv.xoaKhaoSat',$h->id); ?>" method="POST">
							
							  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
							  <input type="hidden" name="dot_id" value="<?php echo $khaosat[0]->id;?>" >
									 <button type="submit" 
									<?php echo (time() >= strtotime($khaosat[0]->ngaybatdau) && time() <= strtotime($khaosat[0]->ngayketthuc)) ? "" : "disabled ";?>
									 class="btn btn-danger">Hủy <br/>mở lớp</button>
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
		<h2 class="title-khaosat"><span class="fa fa-fw fa-th-list"></span> Danh sách học phần đăng ký học vượt</h2>
		Sinh viên có nhu cầu học vượt so với kế hoạch đào tạo, vui lòng gửi <a style="font-weight:bold" href="https://vku.udn.vn/tai-nguyen/phong-dao-tao/27-don-xin-hoc-vuot.html">đơn đăng ký mở lớp</a> về địa chỉ email: <a href="mailto:dangkytinchi@vku.udn.vn">dangkytinchi@vku.udn.vn</a> để được hỗ trợ.
        
		
    </div>
<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<button data-toggle="modal" data-target="#nguyenvong" class="nv" style="display:none">Nguyện Vọng</button>
<script>
var breturn = false;
var idmon = 0;
function dkbuoi(id){
	idmon = id;
	$(".nv").click();
	return breturn;
}
</script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />
<div class="modal fade" id="nguyenvong" role="dialog">
<div class="modal-dialog modal-lg">
  <div class="modal-content">
	<div class="modal-header">
	  <button type="button" class="close" data-dismiss="modal">&times;</button>
	  <h2>Chọn tất cả nguyện vọng buổi/ngày xếp lịch học</h2>
	  <br/>
	  <div class="row">
		<div class="col-md-3">
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="s2">
			  <label class="custom-control-label" for="customCheck1">Sáng thứ 2</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="c2">
			  <label class="custom-control-label" for="customCheck1">Chiều thứ 2</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="t2">
			  <label class="custom-control-label" for="customCheck1">Tối thứ 2</label>
			</div>
			<br/>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="s6">
			  <label class="custom-control-label" for="customCheck1">Sáng thứ 6</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="c6">
			  <label class="custom-control-label" for="customCheck1">Chiều thứ 6</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="t6">
			  <label class="custom-control-label" for="customCheck1">Tối thứ 6</label>
			</div>
		</div>
		
		<div class="col-md-3">
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="s3">
			  <label class="custom-control-label" for="customCheck1">Sáng thứ 3</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="c3">
			  <label class="custom-control-label" for="customCheck1">Chiều thứ 3</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="t3">
			  <label class="custom-control-label" for="customCheck1">Tối thứ 3</label>
			</div>
			<br/>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="s7">
			  <label class="custom-control-label" for="customCheck1">Sáng thứ 7</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="c7">
			  <label class="custom-control-label" for="customCheck1">Chiều thứ 7</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="t7">
			  <label class="custom-control-label" for="customCheck1">Tối thứ 7</label>
			</div>
		</div>
		
		
		<div class="col-md-3">
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="s4">
			  <label class="custom-control-label" for="customCheck1">Sáng thứ 4</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="c4">
			  <label class="custom-control-label" for="customCheck1">Chiều thứ 4</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="t4">
			  <label class="custom-control-label" for="customCheck1">Tối thứ 4</label>
			</div>
			
				<br/>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="scn">
			  <label class="custom-control-label" for="customCheck1">Sáng CN</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="ccn">
			  <label class="custom-control-label" for="customCheck1">Chiều CN</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="tcn">
			  <label class="custom-control-label" for="customCheck1">Tối CN</label>
			</div>
		</div>
		
		
		
		<div class="col-md-3">
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="s5">
			  <label class="custom-control-label" for="customCheck1">Sáng thứ 5</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="c5">
			  <label class="custom-control-label" for="customCheck1">Chiều thứ 5</label>
			</div>
			  <div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input" name="nguyenvong" value="t5">
			  <label class="custom-control-label" for="customCheck1">Tối thứ 5</label>
			</div>
		</div>
	   </div>
	
	</div>
	<div class="modal-body">
		
		<button type="button" onclick="capnhat()" class="btn btn-warning">Đồng ý</button>
	  </div>
	</div>
	
	</div>
	
  </div>
</div>
</div>
	<?php 
		}
		?>
		</div>
       <script>
	   
(function ($) {
				//sortTable();
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 
					 $(".ui-dialog").remove();
					 hp = $(this).attr("id");
					 
					 $('#dialog'+hp).dialog();
					return false;
				 }
		});
		})(jQuery);
		
		nguyenvong = "";
		function capnhat(){
			$('input[name="nguyenvong"]:checked').each(function() {
			   nguyenvong +=this.value+",";
			});
			
			
			  $(".nv"+idmon).val(nguyenvong);
			
			
			breturn = true;
			
			$(".sm"+idmon).submit();
		}
		</script>
<style>
.ui-dialog {min-width: 700px }
@media (max-width: 575px)
{
.ui-dialog {width: 300px !important}
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop
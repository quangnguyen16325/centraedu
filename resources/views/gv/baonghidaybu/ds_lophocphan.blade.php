@extends('gv.master')
@section('content')
    <!-- page content -->
	<style>
	.dataTables_filter, .btn-group, .pagination {display :none}
	</style>
        <!-- top tiles -->
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
			<?php
                
                $item = "";
                $hk = "";
              ?>
			  
              @if ($nhHienhanh["hocky"]==1)
              @php
                  $hk = "Học kỳ 1";
              @endphp
              @elseif ($nhHienhanh["hocky"]==2)
              @php
                  $hk = "Học kỳ 2";
              @endphp

              @elseif ($nhHienhanh["hocky"]==3)
              @php
                  $hk = "Học kỳ hè";
              @endphp
              @endif

                <div class="x_title">

                    <h2>Báo nghỉ {{$hk}} 
					  @foreach ($namhoc as $item)
						@if ($nhHienhanh["id"]==$item['id'])
						Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
						@endif
					  @endforeach
                       
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
					<?php
					
						$namhoc = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
						$tuanbatdau = $namhoc[0]->batdaunamhoc;
						$ngaybatdau = strtotime($tuanbatdau) + 25200;
						
						$khoangcach = time() - $ngaybatdau  + 60*60*7;
						$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);
						
					?>
            
                    </h2>
                    <div class="clearfix"></div>
                </div>
                
                <div class="row">
					<div class="col-md-6">
					
						<div class="alert alert-success"><span class="glyphicon glyphicon-inbox"></span> Danh sách <b>lớp học phần</b> còn đang dạy</div>
						<table id="tuan2" class="table table-striped table-bordered">

							<thead>
							<tr>
								<th>STT</th>
								<th>Tên lớp học phần</th>
								<th>TKB</th>
								<th></th>
							</tr>
							</thead>

							<tbody class="lophocphan">

							<?php $stt=1; $iii=0; $ten = ""; $idlop = null;
							
							$id_parent = array();
							foreach($dsLophp as $item){
								if ($dsmon_chophep != null && in_array($item->id, $dsmon_chophep)){
									$item->na = true;
									
									if ($item->lhp_id){
										$id_parent[] = $item->lhp_id;
									}else{
										$id_parent[] = $item->id;
									}
									
								}else{
									$item->na = false;
								}
							}
							
							
							?>
							@foreach($dsLophp as $item)
							
							<?php
							
							
							
							if ($item->lhp_id == ""){
								echo "<tr><td colspan=6 style='background: #CCC; height:10px'></td></tr>";
							}
							$item->tuan2 = $item->tuan;
							$item->tuan = str_replace(", ", ",", $item->tuan);
							$item->tuan = str_replace(" ", "", $item->tuan);										
							

							$item->tuan = Helper::convert_tuan($item->tuan);
							
							if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
								$item->phong = "V.".$item->phong;
							}
							
							//NEU TUAN CUOI CUNG > TUAN HIEN TAI THI NEXT
							$tc = explode(",",$item->tuan);
							if (count($tc)>1){
								
								if ($tc[count($tc)-1] < $tuanhientai) continue;
							}
							
							if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {
								
							}else{
								
							}
							
							$thu = "CN";
							switch($item->thu){
								case "Hai": $thu = "T2"; break;
								case "Ba": $thu = "T3"; break;
								case "Tư": $thu = "T4"; break;
								case "Năm": $thu = "T5"; break;
								case "Sáu": $thu = "T6"; break;
								case "Bảy": $thu = "T7"; break;
								case "CN": $thu = "CN"; break;
							}
							$hide = "";
							
							?>
								<tr <?php echo $hide;?> class="even pointer">
									<td style="vertical-align:middle"  align="center" class=" ">
									<?php 
									
										if ($item->id != $idlop){
											$idlop = $item->id;
											
											$iii++;
											
										}
										echo $iii;
										
										?>
									</td>
									<td style="vertical-align:middle" class=" ">{!! $item->tenlop !!}</td>
									<td class=" ">{!! $thu !!},{!! $item->tiet !!},{!! $item->phong !!}<br/>Tuần {!! $item->tuan2 !!}</td>
									<td class=" ">
										<?php
										//NEU TRUNG BI AN
										if (in_array($item->id, $id_parent) || ($item->lhp_id != "" && in_array($item->lhp_id, $id_parent)) || $item->na == true){
										
											?>
											<div style="    color: #fff!important;ox-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);border-radius: .25rem;   background-color: #dc3545!important;padding:10px;">
											  <div class="inner">
												Không báo online được vì đã nghỉ 02 buổi
											  </div>
											  <div class="icon">
												<i class="fa fa-chart-pie"></i>
											  </div>
											  <a href="#" class="small-box-footer">
												<a style="color: #FFF" href="https://vku.udn.vn/tai-nguyen/">Tải mẫu báo nghỉ </a> <i class="fa fa-arrow-circle-right"></i>
											  </a>
											</div>
											<?php
											
										}else{
										?>
										
										<a style="color: #FFF"  data-toggle="modal" data-target="#baonghi_<?php echo $item->id;?>"><button type="button" class="btn btn-info">Báo nghỉ</button></a>
										
										 <!-- Modal BAO NGHI -->
										  <div class="modal fade" id="baonghi_<?php echo $item->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											<form action="<?php echo route('gv.setBaoNghi', $item->id);?>" onsubmit="if(document.getElementById('agree_<?php echo $item->id;?>').checked) {$('#loading').show();  return true; } else { alert('Vui lòng xác nhận đồng ý báo nghỉ trên hệ thống?'); return false; }" method="POST">
											 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
											  <div class="modal-content">
												<div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Yêu cầu báo nghỉ</h4>
												</div>
												<div class="modal-body">
												<div class="table-responsive">
												  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
													<thead>
														<tr>
															<th style="width:30%">Tên LHP</th>     
															<th align="center" style="width:30%">Ngày xin nghỉ</th>
															<th align="center" style="width: 40%">Lý do xin nghỉ</th>
														</tr>
													</thead>
															<tbody><tr>
														<td>
															{!! $item->tenlop !!}
														</td>
														<td align="center">
														 <?php
														 
														 if ($item->tuan != ""){
															 
															$oth = explode(",", $item->tuan);
															if (count($oth) > 0){
																
															try{
																$ketthuc = $oth[count($oth)-1]; 
																
																$down = (int)$ketthuc - $tuanhientai;
																
																$down2 ="<select align=center class='ngaynghi form-control' name='ngaynghi' style=width:100%>";
																if ($down <0){
																	echo "<b style='color: #008000'>Lịch đã kết thúc</b>";
																}else{
																	switch($item->thu){
																		case 'Hai':  
																			$i=-1;
																			if (date('w')>1) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				
																				$thu2 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																			case 'Ba':  
																			$i=-1;
																			if (date('w')>2) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu3 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Tư':
																			$i=-1;
																			if (date('w')>3) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu4 = $ngaybatdau +($tuanhientai+$i)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Năm':
																			$i=-1;
																			
																			if (date('w')>4) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu5 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Sáu':
																			$i=-1;
																			if (date('w')>5) $i++;
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu6 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Bảy':
																			$i=-1;
																			if (date('w')>6) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu7 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 5*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu7).">(Thứ Bảy) ".gmdate("Y-m-d", $thu7)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		
																	}
																	
																	
																	//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
																	echo $down2;
																}
															}
															catch(Exception $e) {
															}
														}else{
															
																$item->tuan = str_replace(", ", ",", $item->tuan);
																$item->tuan = str_replace(" ", "", $item->tuan);
																
																$item->tuan = Helper::convert_tuan($item->tuan);
																
																$congatquangkhong = explode(",", $item->tuan);
																
																$down2 ="<select align=center class='ngaynghi form-control' name='ngaynghi' style=width:100%>";
																for ($i=0; $i<count($congatquangkhong); $i++){
																	if ($congatquangkhong[$i]<$tuanhientai){
																		continue;
																	}
																	
																	
																	
																	switch($item->thu){
																		case 'Hai':  																		
																		$thu2 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																		break;
																			
																		case 'Ba':  
																		$thu3 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																		break;
																		
																		case 'Tư':
																		$thu4 = $ngaybatdau +($congatquangkhong[$i] - 1)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																		break;
																		
																		case 'Năm':
																		$thu5 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																		break;
																		
																		case 'Sáu':
																		$thu6 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																		break;
																		
																		case 'Bảy':
																		$thu7 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 5*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu7).">(Thứ Bảy) ".gmdate("Y-m-d", $thu7)."</option>";
																		break;
																		
																	}
																	
																	
																	//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
																	
																	
																	
																}
																	$down2 .="</select>";																
																	echo $down2;
														 }
													}
														 ?>
														 
														</td>
														      
														<td><textarea placeholder="Bận họp, Đau ốm, Đi công tác,..." required class="form-control" style="width:100%"  name="lydo"></textarea>
														<input type="hidden" name="tenhocphan" value="{!! $item->tenlop !!}" />
														</td>
													</tr>
														</tbody></table>
													</div>
													<br/>
													<i>Chú ý:</i>
													<br/>
													
													- Khi không báo được trên hệ thống vì lý do đột xuất hoặc quá thời hạn tối thiểu (02 ngày) hoặc không quá 02 buổi / lớp học phần, GV vui lòng gửi email qua <b>daotao@vku.udn.vn</b> và <b>thanhtraphapche@vku.udn.vn</b> với thông tin như sau:
													<br/>
													<ul>
													<li>Tiêu đề: Ghi đầy đủ họ và tên Giảng viên và học phần giảng dạy.</li>
													<li>Tên giảng viên (Ghi đầy đủ họ và tên)</li>
													<li>Tên học phần giảng dạy (Ghi đầy đủ) ví dụ: - Tin học đại cương(2), Tin học đại cương(2)-Nhóm 1</li>
													<li>Ngày, tiết học phần nghỉ</li>
													<li>Lý do nghỉ</li>
													</ul>
													<p/>
													- Đối với các Giảng viên nghỉ dạy vì lý do đi họp thì vẫn báo nghỉ và dạy bù theo quy định. <br/>- Phòng Đào tạo đề nghị Giảng viên thực hiện đúng theo nội dung trên. Nếu thực hiện không đúng theo yêu cầu trên Phòng Đào tạo sẽ không ghi nhận việc báo nghỉ của Giảng viên.
																										
																										
												</div>
											
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input onclick="check('agree_<?php echo $item->id;?>')" type="checkbox" name="checkbox" value="0" id="agree_<?php echo $item->id;?>" /> <label for="agree_<?php echo $item->id;?>">Tôi xác nhận đồng ý báo nghỉ</label>
												<br/>
												</div>
												<div class="col-md-6">
												  <button type="submit" disabled class="dongy btn btn-warning">Đồng ý báo nghỉ</button>
												  </div>
												</div>
												
												</div>
											  </div>
											  </form>
											</div>
										  </div>
										  
										<?php 
										}
										?>
									</td>
								</tr>
								<?php
								
								//DAT TEN CHO CAI SAU
								$ten = $item->tenlop;
								?>
							@endforeach
							</tbody>
						</table>
						
						<div class="alert alert-success"><span class="glyphicon glyphicon-file"></span> Danh sách <b>lớp đồ án</b> còn đang hướng dẫn</div>
						<table id="tuan2" class="table table-striped table-bordered">

							<thead>
							<tr>
								<th>STT</th>
								<th>Tên lớp học phần</th>
								<th>TKB</th>
								<th></th>
							</tr>
							</thead>

							<tbody class="lophocphan">

							<?php $stt=1; $iii=0; $ten = "";?>
							@foreach($ds_lopdoan as $item)
							
							<?php
							if ($item->lhp_id == ""){
								echo "<tr><td colspan=6 style='background: #CCC; height:10px'></td></tr>";
							}
							$item->tuan2 = $item->tuan;
							$item->tuan = str_replace(", ", ",", $item->tuan);
							$item->tuan = str_replace(" ", "", $item->tuan);										
							

							$item->tuan = Helper::convert_tuan($item->tuan);
							
							if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
								$item->phong = "V.".$item->phong;
							}
							
							//NEU TUAN CUOI CUNG > TUAN HIEN TAI THI NEXT
							$tc = explode(",",$item->tuan);
							if (count($tc)>1){
								
								if ($tc[count($tc)-1] < $tuanhientai) continue;
							}
							
							if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {
								
							}else{
								
							}
							
							$thu = "CN";
							switch($item->thu){
								case "Hai": $thu = "T2"; break;
								case "Ba": $thu = "T3"; break;
								case "Tư": $thu = "T4"; break;
								case "Năm": $thu = "T5"; break;
								case "Sáu": $thu = "T6"; break;
								case "Bảy": $thu = "T7"; break;
								case "CN": $thu = "CN"; break;
							}
							$hide = "";
							
							?>
								<tr <?php echo $hide;?> class="even pointer">
									<td style="vertical-align:middle"  align="center" class=" ">
									<?php 
										
											
										if ($item->tenlop != $ten){
											$iii++;
											
										}
										echo $iii;
										?>
									</td>
									<td style="vertical-align:middle" class=" ">{!! $item->tenlop !!}</td>
									<td class=" ">{!! $thu !!},{!! $item->tiet !!},{!! $item->phong !!}<br/>Tuần {!! $item->tuan2 !!}</td>
									<td class=" ">
										
										
										<a style="color: #FFF"  data-toggle="modal" data-target="#baonghi_<?php echo $item->id;?>"><button type="button" class="btn btn-info">Báo nghỉ</button></a>
										
										 <!-- Modal BAO NGHI -->
										  <div class="modal fade" id="baonghi_<?php echo $item->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											<form action="<?php echo route('gv.setBaoNghi', $item->id);?>" onsubmit="if(document.getElementById('agree_<?php echo $item->id;?>').checked) {$('#loading').show();  return true; } else { alert('Vui lòng xác nhận đồng ý báo nghỉ trên hệ thống?'); return false; }" method="POST">
											 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
											  <div class="modal-content">
												<div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Yêu cầu báo nghỉ</h4>
												</div>
												<div class="modal-body">
												<div class="table-responsive">
												  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
													<thead>
														<tr>
															<th style="width:30%">Tên LHP</th>     
															<th align="center" style="width:30%">Ngày xin nghỉ</th>
															<th align="center" style="width: 40%">Lý do xin nghỉ</th>
														</tr>
													</thead>
															<tbody><tr>
														<td>
															{!! $item->tenlop !!}
														</td>
														<td align="center">
														 <?php
														 
														 if ($item->tuan != ""){
															 
															$oth = explode(",", $item->tuan);
															if (count($oth) > 1){
																
															try{
																$ketthuc = $oth[count($oth)-1]; 
																
																$down = (int)$ketthuc - $tuanhientai;
																
																$down2 ="<select align=center class='ngaynghi form-control' name='ngaynghi' style=width:100%>";
																if ($down <0){
																	echo "<b style='color: #008000'>Lịch đã kết thúc</b>";
																}else{
																	switch($item->thu){
																		case 'Hai':  
																			$i=-1;
																			if (date('w')>1) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				
																				$thu2 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																			case 'Ba':  
																			$i=-1;
																			if (date('w')>2) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu3 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Tư':
																			$i=-1;
																			if (date('w')>3) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu4 = $ngaybatdau +($tuanhientai+$i)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Năm':
																			$i=-1;
																			
																			if (date('w')>4) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu5 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Sáu':
																			$i=-1;
																			if (date('w')>5) $i++;
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu6 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Bảy':
																			$i=-1;
																			if (date('w')>6) $i++;
																			
																			for (; $i<$down; $i++){
																				$tuandangxet = $tuanhientai+$i+1;
																				if (strpos(",".$item->tuan.",", ",".$tuandangxet.",") !== false) {
																				}else {continue;}
																				$thu7 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 5*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu7).">(Thứ Bảy) ".gmdate("Y-m-d", $thu7)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		
																	}
																	
																	
																	//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
																	echo $down2;
																}
															}
															catch(Exception $e) {
															}
														}else{
															
																$item->tuan = str_replace(", ", ",", $item->tuan);
																$item->tuan = str_replace(" ", "", $item->tuan);
																
																$item->tuan = Helper::convert_tuan($item->tuan);
																
																$congatquangkhong = explode(",", $item->tuan);
																
																$down2 ="<select align=center class='form-control ngaynghi' name='ngaynghi' style=width:100%>";
																for ($i=0; $i<count($congatquangkhong); $i++){
																	if ($congatquangkhong[$i]<$tuanhientai){
																		continue;
																	}
																	
																	
																	
																	switch($item->thu){
																		case 'Hai':  																		
																		$thu2 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																		break;
																			
																		case 'Ba':  
																		$thu3 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																		break;
																		
																		case 'Tư':
																		$thu4 = $ngaybatdau +($congatquangkhong[$i] - 1)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																		break;
																		
																		case 'Năm':
																		$thu5 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																		break;
																		
																		case 'Sáu':
																		$thu6 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																		break;
																		
																		case 'Bảy':
																		$thu7 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 5*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu7).">(Thứ Bảy) ".gmdate("Y-m-d", $thu7)."</option>";
																		break;
																		
																	}
																	
																	
																	//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
																	
																	
																	
																}
																	$down2 .="</select>";																
																	echo $down2;
														 }
													}
														 ?>
														 
														</td>
														      
														<td><textarea placeholder="Bận họp, Đau ốm, Đi công tác,..." required class="form-control" style="width:100%"  name="lydo"></textarea>
														<input type="hidden" name="tenhocphan" value="{!! $item->tenlop !!}" />
														</td>
													</tr>
														</tbody></table>
													</div>
													<br/>
													<i>Chú ý:</i>
													<br/>
													
													- Khi không báo được trên hệ thống vì lý do đột xuất hoặc quá thời hạn tối thiểu (01 ngày), GV vui lòng gửi email qua <b>daotao@vku.udn.vn</b> và <b>thanhtraphapche@vku.udn.vn</b> với thông tin như sau:
													<br/>
													<ul>
													<li>Tiêu đề: Ghi đầy đủ họ và tên Giảng viên và học phần giảng dạy.</li>
													<li>Tên giảng viên (Ghi đầy đủ họ và tên)</li>
													<li>Tên học phần giảng dạy (Ghi đầy đủ) ví dụ: - Tin học đại cương(2), Tin học đại cương(2)-Nhóm 1</li>
													<li>Ngày, tiết học phần nghỉ</li>
													<li>Lý do nghỉ</li>
													</ul>
													<p/>
													- Đối với các Giảng viên nghỉ dạy vì lý do đi họp thì vẫn báo nghỉ và dạy bù theo quy định. <br/>- Phòng Đào tạo đề nghị Giảng viên thực hiện đúng theo nội dung trên. Nếu thực hiện không đúng theo yêu cầu trên Phòng Đào tạo sẽ không ghi nhận việc báo nghỉ của Giảng viên.
																										
																										
												</div>
											
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input onclick="check('agree_<?php echo $item->id;?>')" type="checkbox" name="checkbox" value="0" id="agree_<?php echo $item->id;?>" /> <label for="agree_<?php echo $item->id;?>">Tôi xác nhận đồng ý báo nghỉ</label>
												<br/>
												
												</div>

												<div class="col-md-6">
												  <button type="submit" disabled class="dongy btn btn-warning">Đồng ý báo nghỉ</button>
												  </div>
												</div>
												
												</div>
											  </div>
											  </form>
											</div>
										  </div>
										  
									</td>
								</tr>
								<?php
								
								//DAT TEN CHO CAI SAU
								$ten = $item->tenlop;
								?>
							@endforeach
							</tbody>
						</table>
						Theo quy định 751/QĐ-ĐHVH về sử dụng hệ thống thông tin trong công tác giảng day, Giảng viên có lý do chính đáng phải nghỉ dạy cần thông báo trước 3 ngày (theo quy trình báo nghỉ dạy) và không được nghỉ dạy quá 2 buổi/học kỳ/lớp học phần (trừ những trường hợp nghỉ do điều động công tác của Trường). Trường hợp nghỉ
quá số buổi tối đa cho phép, giảng viên phải làm phiếu báo nghỉ có xác nhận của khoa chuyên môn nộp cho phòng Đào tạo, tải mẫu báo nghỉ dạy <a href="http://vku.udn.vn/tai-nguyen" target="blank"><b>tại đây</b></a>.
					</div>
					
					<div class="col-md-6">
						<div class="alert alert-warning">Danh sách lớp <b><?php echo $ttGv->chucdanh." ".$ttGv->hodem." ".$ttGv->ten ;?></b> đã báo nghỉ</div>
						<script>
						function SummerizeTable(table) {
						  $(table).each(function() {
							$(table).find('td:nth-child(1), td:nth-child(2), td:nth-child(6)').each(function() {
							  var $this = $(this);
							  var col = $this.index();
							  var html = $this.html();
							  var row = $(this).parent()[0].rowIndex; 
							  var span = 1;
							  var cell_above = $($this.parent().prev().children()[col]);

							  // look for cells one above another with the same text
							  while (cell_above.html() === html) { // if the text is the same
								span += 1; // increase the span
								cell_above_old = cell_above; // store this cell
								cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
							  }

							  // if there are at least two columns with the same value, 
							  // set a new span to the first and hide the other
							  if (span > 1) {
								// console.log(span);
								$(cell_above_old).attr('rowspan', span);
								$this.hide();
							  }
							  
							});
						  });
						}
						</script>
						<table id="tuan" class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							<th>Tên lớp học phần</th>
							
							<th align="center">Ngày nghỉ</th>
							<th align="center">Lý do</th>
							
							
							<th>Số tiết nghỉ</th>
							<th>Số tiết bù</th>
							
							<th>Tùy chọn</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						 $i=0;
						 $tongnghi = 0;
						 $tongbu = 0;
						 $tongtongbu = 0;
						 $ten = "";
						 $idlast = "";
						 $array_bu = array();
						 $baonghi = DB::select("SELECT b.thanhtra_id, a.id, b.id AS bid, a.tiet AS tietnghi, b.huy, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaonghi, b.id_lhp, b.thoidiembaonghi, b.sotietnghi, b.lydo, d.soTC, a.tiet FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? ORDER BY a.id_hocphan DESC, a.tenlop, b.ngaybaonghi DESC", [$nhHienhanh['id'], $nhHienhanh['hocky'], $ttGv['id']]);						 
						 foreach($baonghi as $n){
							 
							 
							 $tenhientai = str_replace("_", "", $n->tenlop);
							 $tenhientai = str_replace("_", "",  $tenhientai);
									
							if ($i!=0 && ($ten == "" || $tenhientai != $ten)){
								
								?>
								
								
								<tr style="">
									<td colspan="4" align="center"><b>Tổng</b></td>
									<td style="text-align:center"><b><?php echo $tongnghi;?></b></td>
									<td style="text-align:center"><b><?php echo $tongbu;?></b></td>
									<td>
									<?php
									if ($tongbu < $tongnghi){
									?>
									<span style="color: red">	 thiếu <?php echo $tongnghi - $tongbu;?> tiết</span><br/>
																		
									<a style="color: #FFF" href="/gv/day-bu?id=<?php echo $idlast;?>"><button class="btn btn-success">Dạy bù </button></a>
									<?php
									}else{
										?>
										<span style="color: #008000">Đã bù đủ</span>
										<!--<a style="color: #FFF" data-toggle="modal" data-target="#daybu_<?php echo $idlast;?>"><button class="btn btn-success">Dạy bù trước</button></a>-->
										<?php
									}
									?>
									</td>
								</tr>
								<tr style="background: #ddddcb">
									<td colspan="8"></td>
								</tr>
								<?php
								$tongnghi = 0;
								$tongbu = 0;
								$tongtongbu = 0;
							}
							 ?>
							 <tr>
								<td style="vertical-align:middle" title="<?php echo $n->bid;?>" align="center">
								<?php 
								$tenhientai = str_replace("_", "", $n->tenlop);
									
								if ($ten == "" || $tenhientai != $ten){
									$i++;
									
									echo $i;
								}else{
									echo $i;
								}
								$idlast = $n->id;
								?>
								
								</td>
								
									
									
									<input type="hidden" id="id_<?php echo $n->id;?>" value="<?php echo $n->bid;?>" />
								<td style="vertical-align:middle" id="tenlop_<?php echo $n->id;?>"><?php
									$daco = true;
									$tenhientai = str_replace("_", "", $n->tenlop);
									if ($ten == "" || $tenhientai != $ten){
										
										$n->tenlop = str_replace("_", "", $n->tenlop);
										$ten = trim($n->tenlop);
									echo $n->tenlop;
									}else{
										$n->tenlop = str_replace("_", "", $n->tenlop);
										$ten = trim($n->tenlop);

										echo $n->tenlop;
										$daco = false;
									}
								?></td>
								<td  title="Lý do: <?php echo $n->lydo;?> - <?php echo $n->bid;?>"style="vertical-align:middle" ><?php 
									$time = strtotime($n->ngaybaonghi);
									$myFormatForView = date("d/m/Y", $time);
									echo $myFormatForView;
									?></td>
									
									
								<td style="vertical-align:middle" ><?php 
									if ($n->thanhtra_id != ""){
										$chitietthanhtra = DB::select("SELECT * FROM table_thanhtra WHERE id = ?", [$n->thanhtra_id]);		
										if ($chitietthanhtra != null){
											?>
											<div style="    color: #fff!important;ox-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);border-radius: .25rem;   background-color: #dc3545!important;padding:10px;">
											  <div class="inner">
												
											<?php
											if ($chitietthanhtra[0]->loai == 3) echo "<span style='color: '><b>Nghỉ đột xuất</b></span><br/>";
											if ($chitietthanhtra[0]->loai == 2) echo "<span style='color: '><b>Bỏ dạy</b></span><br/>";
											?>
											</div>
											  <div class="icon">
												<i class="fa fa-chart-pie"></i>
											  </div>
											  <a href="#" class="small-box-footer">
												</a><?php echo $n->lydo;?> <i class="fa fa-arrow-circle-right"></i>
											  
											</div>
											<?php
										}
									}
									
									?>
									
									<input type="hidden" id="ngaybaonghi_<?php echo $n->id;?>" value="<?php echo $myFormatForView;?>" />
									</td>
								
								<td style="vertical-align:middle;  text-align:center" ><?php 
										$n->tietnghi = str_replace(">", "", $n->tietnghi);
										
										$tam = explode("-", $n->tietnghi);
										if (count($tam) > 1){
											$sotc = $tam[1]-$tam[0]+1;
											
											if ($n->huy == 0){
												$tongnghi += $sotc;
											}
											echo $sotc;
										}
									
									?></td>
								<td style="vertical-align:middle; text-align:center" ><?php
								$baobu = DB::select("SELECT * FROM table_daybu WHERE id_lhp = ? AND huy = 0", [$n->id_lhp]);
								$tietnghi = 0;
								foreach($baobu as $b){
									if (!in_array($b->id, $array_bu)){
										$array_bu[] = $b->id;
										$tiets = explode("-",$b->tiet);
										if (count($tiets) > 1){
											$tietnghi += $tiets[1] - $tiets[0] + 1;
										}
									}
								}
								
								if ($tietnghi == 0) $tietnghi = "<span style='color: red'>0</span>";
								if ($daco){
									$tongbu +=(int) $tietnghi;
									
									$tongtongbu += (int)$tietnghi;
								
								}else{
									
									if ($tongbu == 0 ||  $tietnghi != 0){
										
										$tongbu += (int)$tietnghi;
										$tongtongbu += (int)$tietnghi;
									}
									
								}
								echo $tietnghi."";
								
								?></td>
								<input type="hidden" id="tietnghi_<?php echo $n->id;?>" value="<?php echo $n->tiet;?>" />
								<input type="hidden" id="id_<?php echo $n->id;?>" value="<?php echo $n->bid;?>" />
								<td>
								<!--<a style="color: #FFF" data-toggle="modal" data-target="#daybu_<?php echo $n->id;?>" ><button type="button" class="btn btn-danger">Dạy bù</button></a>-->
								
										 
								
								<?php
								$time = strtotime($n->ngaybaonghi);
								if ($n->huy == true){
								?>
									Đã Hủy báo nghỉ
								<?php
								}else{
									if (($time > time() && $n->thanhtra_id == "") || session()->get("emailadmin") != ""){
									?>
									<button onclick="huy(<?php echo $n->id;?>)" class="btn btn-warning">Hủy B.nghỉ</button>
									<?php
									}
								}
								?>
								</td>
							 </tr>
							 <?php
						 }
						?>
						 <?php
						if ($i!=0){
						?>
						<tr style="">
							<td colspan="4" align="right" ><b>Tổng</b></td>
							<td align="center" style=" text-align:center"><b><?php echo $tongnghi;?></b></td>
							<td style=" text-align:center"><b><?php echo $tongbu;?></b></td>
							<td style=" text-align:center">
							<?php
							if ($tongbu < $tongnghi){
							?>
							
									<span style="color: red">Còn thiếu <?php echo $tongnghi - $tongbu;?> tiết</span><br/>
							<a style="color: #FFF" class="daybu" data-id="<?php echo $idlast;?>"><button class="btn btn-success">Dạy bù</button></a>
							<?php
							}else{
								?>
								<span style="color: #008000">Đã bù đủ</span>
								<?php
							}
							?>
							</td>
						</tr>
						<tr style="background: #ddddcb">
							<td colspan="7"></td>
						</tr>
						<?php
						}
						?>
						</tbody>
						</table>
					</div>
                </div>
                
            </div>
        </div>


        <!-- /top tiles -->
    <script type="text/javascript">
	function huy(a){
		
		tenhp = $("#tenlop_"+a).html();
		id = $("#id_"+a).val();
		thoigian = 
jQuery.trim($("#ngaybaonghi_"+a).val())+" - tiết "+$("#tietnghi_"+a).val();
		if (confirm("Hệ thống sẽ ghi nhận bạn HỦY BÁO NGHỈ "+tenhp+" vào "+thoigian+".\r\nBạn có chắc chắn muốn hủy báo nghỉ hay không?")){
			$('#loading').show();
			window.location.replace("/gv/huy-bao-nghi/"+id);
		}
		
	}
	
	function check(a){
		ketqua = $('#'+a).is(':checked');
		if (ketqua){
			$(".dongy").attr("disabled", false);
		}else{
			$(".dongy").attr("disabled", true);
		}
	}
		function get_phong(id){
			ngay = $("#ngaynghi_"+id).val();
			tiet = $("#tiet_"+id).val();

			$.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
				$(".phong_"+id).show();
				$(".phong_"+id).html("");
				
				
				  $.each( data, function( key, val ) {
					  
					  $(".phong_"+id).append(new Option(val, key));
					  
				  });
				 
				});
	
			//2019-11-30 2
		}
		
		function motiet(id){
			$("#tiet_"+id).show();
		}
        function loadModelsSelectHocky(_hocky,_namhoc,_id_gv)
        {
            var url = "{{ url('get_ajax_hocky') }}";
            var token = '{{ csrf_token() }}';

            $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
                $('.lophocphan').html(data);
            });
        }

        $(document).ready(function(){
			SummerizeTable('#tuan');
			SummerizeTable('#tuan2');
			
            $('.phongphong').change(function(){
                phong_id = $(this).val();
                alert(phong_id);
				return;
				$namhoc = $('.namhoc').val();
                $id_gv = "{!! $ttGv['id'] !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
            });
			
            $('.hocky').change(function(){
                $hocky = $(this).val();
                $namhoc = $('.namhoc').val();
                $id_gv = "{!! $ttGv['id'] !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
            });
			
			
			$("#guiyeucau").click(function() {
				var ten = $(this).attr("class");
				tens = ten.split("_");
				id = tens[1];
				var phong = $(".phong_"+id).val();
				alert(phong);
				//class: phong_1 id:tiet_1 id:ngaynghi_1 
			}); 
			$(".daybu").click(function() {
				var id = $(this).data("id");
				location.href = "/gv/day-bu?id="+id;
			}); 
			
        });

        function loadModelsSelectNamhoc(_hocky,_namhoc,_id_gv)
        {
              var url = "{{ url('get_ajax_namhoc') }}";
              var token = '{{ csrf_token() }}';
              $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
                  $('.lophocphan').html(data);
              });
        }  

		Date.prototype.addDays = function(days) {
			var date = new Date(this.valueOf());
			date.setDate(date.getDate() + days);
			return date;
		}

		
        $(document).ready(function(){
			$(".ngaynghi").each(function() {
				var today = new Date();
				myDate = $(this).find("option:first").val();
				newDate = new Date(myDate);
				
				if(newDate.getTime() < today.getTime()){
					old = $(this).find("option:first").text();
					$(this).find("option:first").text(old+" (thời gian không hợp lệ vì đã là quá khứ)").css("color", "red").attr("disabled", true);
					$(this).find("option:nth-child(2)").attr("selected", "selected");
				}else{				
					newDate.addDays(-2);
					if(newDate.getTime() < today.getTime()){
						old = $(this).find("option:first").text();
						$(this).find("option:first").text(old+" (thời gian không hợp lệ vì cần báo trước 02 ngày)").css("color", "red").attr("disabled", true);
						$(this).find("option:nth-child(2)").attr("selected", "selected");
					}
				}
				
				myDate = $(this).find("option:eq(1)").val();
				newDate = new Date(myDate);
				newDate.addDays(-2);
				if(newDate.getTime() < today.getTime()){
					old = $(this).find("option:eq(1)").text();
					$(this).find("option:eq(1)").text(old+" (thời gian không hợp lệ vì cần báo trước 02 ngày)").css("color", "red").attr("disabled", true);
					$(this).find("option:nth-child(3)").attr("selected", "selected");
				}
			});
          
		  
		  //KIEM TRA 02 NGAY TRUOC NGHI
        });
    </script>
	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%; z-index:10000 !important; top:0px; left:0px">
	<img src="/images/popup/loading.gif"  style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
    <!-- /page content -->
@stop
@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
	<style>
	.dataTables_filter, .btn-group, .pagination {display :none}
	.table>tbody>tr>td { padding: 4px 8px; vertical-align: middle; }
	.table>tbody>tr:hover { background: #f1f9f2; }
	.table>thead>tr>th { padding: 6px 8px; background: #f7f7f7; font-weight: 600; font-size: 13px; white-space: nowrap; }
	.bn-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
	.bn-nav { display: flex; align-items: center; gap: 6px; font-size: 15px; font-weight: 600; }
	.bn-nav a { color: #337ab7; font-size: 18px; text-decoration: none; }
	.bn-nav a:hover { color: #23527c; }
	.bn-controls { display: flex; align-items: center; gap: 8px; }
	.bn-week-input { width: 60px; display: inline-block; text-align: center; font-weight: 700; font-size: 14px; padding: 4px 6px; height: 30px; }
	.btn-action { cursor: pointer; padding: 3px 10px; font-size: 12px; border-radius: 3px; }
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
                  <div class="bn-header">
                    <h2 style="margin:0; font-size:18px;">Báo nghỉ {{$hk}}
					  @foreach ($namhoc as $nh)
						@if ($nhHienhanh["id"]==$nh['id'])
						({!! $nh['nambatdau'] !!}–{!! $nh['namketthuc'] !!})
						@endif
					  @endforeach
                    </h2>
                    <div class="bn-controls">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <?php
			$namhoc = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");
		$tuanbatdau = $namhoc[0]->batdaunamhoc;
		$ngaybatdau = strtotime($tuanbatdau);

		  $ngaybatdau2 = strtotime($tuanbatdau);
		  $ngaynghi = time();
		  if (isset($_GET['today'])){
			  $ngay = $_GET['today'];
			  $temp = explode("-", $ngay);
			  if (count($temp) > 1){
				  $y = $temp[0];
				  $m = $temp[1];
				  $d = $temp[2];
				  $ngaynghi = strtotime($y."-".$m."-".$d);
			  }
		  }
		  
		$khoangcach = $ngaynghi - $ngaybatdau + 60*60*7;
		$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);
		
		if (isset($_GET['tuan']) && is_numeric($_GET['tuan']) && (int)$_GET['tuan'] > 0) {
			$tuanhientai = (int)$_GET['tuan'];
		}
			  
		$current = date("Y-m-d");
        if (isset($_GET['today'])){
			$current = $_GET['today'];
		}
		$weekdayMap = ['monday'=>'Thứ hai','tuesday'=>'Thứ ba','wednesday'=>'Thứ tư','thursday'=>'Thứ năm','friday'=>'Thứ sáu','saturday'=>'Thứ bảy','sunday'=>'CN'];
		$weekday = $weekdayMap[strtolower(date("l", strtotime($current)))] ?? 'CN';
		$todayParam = isset($_GET['today']) ? $_GET['today'] : date('d-m-Y');
		$tuanParam = isset($_GET['tuan']) ? '&tuan='.$_GET['tuan'] : '';
		?>
                      <div class="bn-nav">
                        <a href="/admincp/bao-nghi?today=<?php echo date('d-m-Y', strtotime($current) - 86400).$tuanParam; ?>"><span class="glyphicon glyphicon-chevron-left"></span></a>
                        <span><?php echo $weekday; ?> (<?php echo date('d-m-Y', strtotime($current)); ?>)</span>
                        <a href="/admincp/bao-nghi?today=<?php echo date('d-m-Y', strtotime($current) + 86400).$tuanParam; ?>"><span class="glyphicon glyphicon-chevron-right"></span></a>
                      </div>
                      <span style="font-size:13px;color:#666;">Tuần</span>
                      <input type="number" id="tuanInput" value="<?php echo $tuanhientai; ?>" min="1" max="52" class="form-control bn-week-input" />
                      <button onclick="goToTuan()" class="btn btn-success" style="height:30px;padding:4px 12px;">Đi</button>
                    </div>
                  </div>
                    <div class="clearfix"></div>
                </div>
                
                <div class="x_content">
					<table id="datatable-buttons" class="table table-striped table-bordered">

							<thead>
							<tr>
								<th>STT</th>
								<th width="20%">Lớp học phần</th>
								<th>Giảng viên</th>
								<th>TKB</th>
								<th>Thao tác</th>
								<th>Trạng thái</th>
							</tr>
							</thead>

							<tbody class="lophocphan">

							<?php $stt=1; ?>
							@foreach($dsLophp as $item)
							
							<?php
							
							$tuan2 = $item->tuan;
							$item->tuan = Helper::convert_tuan($item->tuan);
							
							if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {
								
							}else{
								
							//echo $item->tuan."-".$item->tenlop."-".$tuanhientai."<br/>";
								continue;
							}
							
							$item->tuan = str_replace(", ", ",", $item->tuan);
							$item->tuan = str_replace(" ", "", $item->tuan);
							
							$item->tuan = Helper::convert_tuan($item->tuan);
							
							if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
									$item->phong = "V.".$item->phong;
								}
							
							?>
								<tr class="even pointer">
									<td align="center">{!! $stt++ !!}</td>
									<td><strong>{!! $item->tenlop !!}</strong></td>
									<td>{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
									<td style="font-size:12px;">
									 Thứ {!! $item->thu !!} | Tiết {!! $item->tiet !!} | {!! $item->phong !!}<br/><span style="color:#999">{!! $tuan2 !!}</span></td>
									<td>
										
										
										 <!-- Modal BAO NGHI -->
										  <div class="modal fade" id="baonghi_<?php echo $item->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											<form  enctype="multipart/form-data" action="<?php echo route('ad.setBaoNghi', $item->id);?>" onsubmit="if(document.getElementById('agree_<?php echo $item->id;?>').checked) {$('#loading').show(); return true; } else { alert('Vui lòng xác nhận đồng ý báo nghỉ trên hệ thống?'); return false; }" method="POST">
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
														 
														 $namhoc = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
															$tuanbatdau = $namhoc[0]->batdaunamhoc;
															$ngaybatdau = strtotime($tuanbatdau) + 25200;
															
															$khoangcach = time() - $ngaybatdau;
															//$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);
															
															
														 if ($item->tuan != ""){
															$oth = explode(">", $item->tuan);
															if (count($oth) > 1){
																
															try{
																$ketthuc = $oth[1]; 
																$down = (int)$ketthuc - $tuanhientai;
																$down2 ="<select align=center class=form-control name='ngaynghi' style=width:100%>";
																if ($down <0){
																	echo "<b style='color: #008000'>Lớp đã kết thúc</b>";
																}else{
																	switch($item->thu){
																		case 'Hai':  
																			$i=-5;
																			if (date('w')>1) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu2 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																			case 'Ba':  
																			$i=-5;
																			if (date('w')>2) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu3 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Tư':
																		$i=-5;
																			if (date('w')>3) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu4 = $ngaybatdau +($tuanhientai+$i)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Năm':
																			$i=-5;
																			if (date('w')>4) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu5 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Sáu':
																			$i=-5;
																			if (date('w')>5) $i++;
																			for (; $i<$down; $i++){
																				$thu6 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Bảy':
																		$i=-5;
																			if (date('w')>6) $i++;
																			
																			for (; $i<$down; $i++){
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
																
																
																$congatquangkhong = explode(",", $item->tuan);
																
																$down2 ="<select align=center class=form-control name='ngaynghi' style=width:100%>";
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
													
													- Khi không báo được trên hệ thống vì lý do đột xuất, GV vui lòng gửi email qua <b>daotao@vku.udn.vn</b> với thông tin như sau:
													<br/>
													<ul>
													<li>Tiêu đề: Ghi đầy đủ họ và tên Giảng viên và học phần giảng dạy.</li>
													<li>Tên giảng viên (Ghi đầy đủ họ và tên)</li>
													<li>Tên học phần giảng dạy (Ghi đầy đủ) ví dụ: - Tin học đại cương(2), Tin học đại cương(2)-Nhóm 1</li>
													<li>Ngày, tiết học phần nghỉ</li>
													<li>Lý do nghỉ</li>
													</ul>
													<p/>
													- Đối với các Giảng viên nghỉ dạy vì lý do đi họp thì vẫn báo nghỉ và dạy bù theo quy định. <br/>- Tổ Đào tạo đề nghị Giảng viên thực hiện đúng theo nội dung trên. Nếu thực hiện không đúng theo yêu cầu trên Tổ Đào tạo sẽ không ghi nhận việc báo nghỉ của Giảng viên.
																										
																										
												</div>
											
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input onclick="check('agree_<?php echo $item->id;?>')" type="checkbox" name="checkbox" value="0" id="agree_<?php echo $item->id;?>" /> Tôi xác nhận đồng ý báo nghỉ
												<br/>
												<input type="checkbox" checked="checked" name="email" id="agree_<?php echo $item->id;?>" /> Tôi muốn gửi email cho sinh viên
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
										//KIEM TRA XEM DA BAO NGHI NGAY DO CHUA
										$day = isset($_GET['today']) && $_GET['today'] != "" ? $_GET['today'] : date("d-m-Y");
										$temp = explode("-",$day);
										$day = $temp[2]."-".$temp[1]."-".$temp[0];
											
															
										$daco = DB::select("SELECT * FROM table_baonghi WHERE id_lhp = ? AND DATE(ngaybaonghi) = ? AND huy = 0", [$item->id, $day]);
										if (count($daco) > 0){
											?>
											<span style="color: red"><?php echo $daco[0]->lydo;?>. Báo vào lúc <?php echo $daco[0]->thoidiembaonghi;?></span>
											<?php
										}else{
										?>
										
										<a style="color:#FFF" data-toggle="modal" data-target="#baonghi_<?php echo $item->id;?>"><button type="button" class="btn btn-info btn-action">Báo nghỉ</button></a>
										  <a style="color:#FFF" data-toggle="modal" data-target="#baonghi2_<?php echo $item->id;?>"><button type="button" class="btn btn-warning btn-action">Quá khứ</button></a>
										  <a style="color:#FFF" data-toggle="modal" data-target="#ditre_<?php echo $item->id;?>"><button type="button" class="btn btn-danger btn-action">Đi trễ</button></a>
										<?php
										}
										?>
										
										 <!-- Modal BAO NGHI -->
										  <div class="modal fade" id="ditre_<?php echo $item->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											<form action="<?php echo route('ad.themminhchung', $item->id);?>" onsubmit="if(document.getElementById('agree_<?php echo $item->id;?>').checked) {$('#loading').show(); return true; } else { }" method="POST">
											 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
											
											  <div class="modal-content">
												 <div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Ghi nhận giảng viên đi trễ</h4>
												</div>
												<div class="modal-body">
												<h4>{!! $item->tenlop !!} | 
													
													{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}
													</h4>
													Ghi nhận <textarea class="form-control" placeholder="GV đi trễ bao nhiêu phút" name="ghinhan"></textarea>
													<br/>
													Minh chứng <input class="form-control" type="file" id="basicinput" name="Attachment[]" multiple="multiple" class="span8 img-upload">
													<br/>
													<input type="hidden" name="type" value="0"/>
												</div>
											
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input type="checkbox" name="checkbox" value="0" id="agree_<?php echo $item->id;?>" /> Thanh tra xác nhận đúng hiện trạng
												<br/>
												<input type="checkbox" name="email" id="agree_<?php echo $item->id;?>" /> Tôi muốn gửi email cho giảng viên
												</div>

												<div class="col-md-6">
												  <button type="submit" class="dongy btn btn-warning">Đồng ý ghi nhận đi trễ</button>
												  </div>
												</div>
												
												</div>
											  </div>
											  </form>
											</div>
										  </div>
										  
										   <!-- Modal BAO NGHI -->
										  <div class="modal fade" id="baonghi2_<?php echo $item->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											<form action="<?php echo route('ad.setBaoNghi', $item->id);?>" onsubmit="if(document.getElementById('agree_<?php echo $item->id;?>').checked) {$('#loading').show(); return true; } else { }" method="POST">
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
														 
														 $namhoc = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
															$tuanbatdau = $namhoc[0]->batdaunamhoc;
															$ngaybatdau = strtotime($tuanbatdau) + 25200;
															
															$khoangcach = time() - $ngaybatdau;
															//$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);
															
															$down2 ="<select align=center class=form-control name='ngaynghi' style=width:100%>";
															
															$day = isset($_GET['today']) && $_GET['today'] != "" ? $_GET['today'] : date("d-m-Y");
															
															$temp = explode("-",$day);
															$day = $temp[2]."-".$temp[1]."-".$temp[0];
															
															$down2 .= "<option value=".$day.">".$day."</option>";
													
															$down2 .= "</select>";

															//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
															echo $down2;
																
														 ?>
														 
														</td>
														      
														<td><textarea placeholder="Bận họp, Đau ốm, Đi công tác,..." required class="form-control" style="width:100%"  name="lydo"></textarea>
														<input type="hidden" name="tenhocphan" value="{!! $item->tenlop !!}" />
														<input type="hidden" name="today" value="<?php echo isset($_GET['today']) && $_GET['today'] != "" ? $_GET['today'] : date("d-m-Y");?>" />
														</td>
													</tr>
														</tbody></table>
													</div>
													<br/>
													<i>Chú ý:</i>
													<br/>
													
													- Khi không báo được trên hệ thống vì lý do đột xuất, GV vui lòng gửi email qua <b>daotao@vku.udn.vn</b> với thông tin như sau:
													<br/>
													<ul>
													<li>Tiêu đề: Ghi đầy đủ họ và tên Giảng viên và học phần giảng dạy.</li>
													<li>Tên giảng viên (Ghi đầy đủ họ và tên)</li>
													<li>Tên học phần giảng dạy (Ghi đầy đủ) ví dụ: - Tin học đại cương(2), Tin học đại cương(2)-Nhóm 1</li>
													<li>Ngày, tiết học phần nghỉ</li>
													<li>Lý do nghỉ</li>
													</ul>
													<p/>
													- Đối với các Giảng viên nghỉ dạy vì lý do đi họp thì vẫn báo nghỉ và dạy bù theo quy định. <br/>- Tổ Đào tạo đề nghị Giảng viên thực hiện đúng theo nội dung trên. Nếu thực hiện không đúng theo yêu cầu trên Tổ Đào tạo sẽ không ghi nhận việc báo nghỉ của Giảng viên.
																										
																										
												</div>
											
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input type="checkbox" name="checkbox" value="0" id="agree_<?php echo $item->id;?>" /> Tôi xác nhận đồng ý báo nghỉ
												<br/>
												<input type="checkbox" name="email" id="agree_<?php echo $item->id;?>" /> Tôi muốn gửi email cho sinh viên
												</div>

												<div class="col-md-6">
												  <button type="submit" class="dongy btn btn-warning">Đồng ý báo nghỉ quá khứ</button>
												  </div>
												</div>
												
												</div>
											  </div>
											  </form>
											</div>
										  </div>
										  
										  
									
										  
									</td>
									<td>
										  @foreach($isdiemdanh as $item_DD)
										  @if($item_DD->id==$item->id)
											<?php $temp=1; ?>
										  @endif
									  @endforeach
								
									  
									  @foreach($isdaydu as $item_DD)
										  @if($item_DD->id==$item->id)
											<?php $temp=1; ?>
										  @endif
									  @endforeach

									  
									  @if($temp==1)
										     
												<span  style="color: #008000">Rồi</span>
										  <?php $temp=0; ?>
									  @endif
									</td>
								</tr>
							@endforeach
							</tbody>
						</table>
					</div>
                
            </div>
        </div>


        <!-- /top tiles -->
    <script type="text/javascript">

	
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
            $('.hocky').change(function(){
                $hocky = $(this).val();
                $namhoc = $('.namhoc').val();
                $id_gv = "{!! isset($ttGv) && $ttGv ? (is_object($ttGv) ? $ttGv->id : ($ttGv['id'] ?? '')) : '' !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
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

        $(document).ready(function(){
          $('.namhoc').change(function(){
              $hocky = $('.hocky').val();
              $namhoc = $(this).val();
              $id_gv = "{!! isset($ttGv) && $ttGv ? (is_object($ttGv) ? $ttGv->id : ($ttGv['id'] ?? '')) : '' !!}";
              loadModelsSelectNamhoc($hocky,$namhoc,$id_gv);
          });
        });
    </script>
    <!-- /page content -->
	
	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%; z-index:10000">
	<img src="/images/popup/loading.gif"  style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
@stop
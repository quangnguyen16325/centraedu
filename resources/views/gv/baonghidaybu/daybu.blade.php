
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
<h2>
                    Đăng ký dạy bù {{$hk}} 
					  @foreach ($namhoc as $item)
						@if ($nhHienhanh["id"]==$item['id'])
						Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
						@endif
					  @endforeach
                       
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
    </h2>
	<button onclick="chitiet()"	style="float:right" class="btn btn-warning">Chi tiết buổi đã bù</button>
<div class="clearfix"></div>	
                </div>
				
				 <div class="alert alert-warning">Thống kê tình trạng báo nghỉ của <b><?php echo $ttGv->hodem." ".$ttGv->ten ;?></b></div>
                <div class="row">	
					<div class="col-md-12">
						<table id="tuan" class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th class="">STT</th>
							<th class="">Thời điểm báo nghỉ</th>
							<th>Ngày nghỉ</th>
							<th>Tên lớp học phần</th>
							<th  class="hidden-xs" align="center" style="">Lý do</th>
							
							<!--<th  align="center" style="text-align:center">Ngày nghỉ</th>-->
							<th align="center" style="text-align:center">Số tiết nghỉ</th>
							<th align="center" style="text-align:center">Số tiết đã bù</th>
							<th class="hidden-xs" style=" text-align:center">Tình trạng</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						 $i=0;
						 
						 $tongtongnghi = 0;
						 $tongtongbu = 0;
						 $tongnghi = 0;
						 $tongbu = 0;
						 $ten = "";
						 $id = "";
						 $array_bu = array();
						 $baonghi = DB::select("SELECT b.thoidiembaonghi, a.tuan, a.id_hocphan, a.thu, a.tiet, b.id AS bid, a.tiet AS tietnghi, a.phong, b.id_lhp, a.lhp_id, a.id, a.tenlop, c.chucdanh, c.hodem,c.ten,   b.sotietnghi,  b.huy, b.ngaybaonghi, b.lydo, d.soTC FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? ORDER BY a.id_hocphan DESC, a.tenlop, b.ngaybaonghi DESC", [$nhHienhanh['id'], $nhHienhanh['hocky'], $ttGv['id']]);
						 
						 $baobu = DB::select("SELECT b.thoidiembaobu AS thoidiembaonghi, a.tuan, a.id_hocphan, '' AS thu, b.tiet, b.id AS bid, b.tiet as tietnghi, b.phong, b.id_lhp, a.lhp_id, a.id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.tiet as sotietnghi, b.huy, b.ngaybaobu AS ngaybaonghi, '' AS lydo, '' AS soTC FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_hocphan AS d, table_phong AS e WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND b.phong = e.id AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? ORDER BY ngaybaobu DESC", [$nhHienhanh['id'], $nhHienhanh['hocky'], $ttGv['id']]);	
						 
						 
						 //$baonghi = array_merge($baonghi,$baobu);

			 // --- PRE-FETCH to avoid N+1 queries ---
			 $allIdLhp = [];
			 $allIds = [];
			 foreach ($baonghi as $bn) {
			     $allIdLhp[] = $bn->id_lhp;
			     $allIds[] = $bn->id;
			 }
			 $allIdLhp = array_unique($allIdLhp);
			 $allIds = array_unique($allIds);
			 $prefetchDaybu = [];
			 if (!empty($allIdLhp)) {
			     $ph = implode(',', array_fill(0, count($allIdLhp), '?'));
			     $rows = DB::select("SELECT * FROM table_daybu WHERE id_lhp IN($ph) AND huy = 0", array_values($allIdLhp));
			     foreach ($rows as $db) { $prefetchDaybu[$db->id_lhp][] = $db; }
			 }
			 $prefetchEmails = [];
			 if (!empty($allIds)) {
			     $ph = implode(',', array_fill(0, count($allIds), '?'));
			     $rows = DB::select("SELECT a.idlop, b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop IN($ph)", array_values($allIds));
			     foreach ($rows as $er) { $prefetchEmails[$er->idlop][] = $er->email; }
			 }
						 
						 /*(
						foreach ($baonghi as $key => $value){
							$ord[] = strtotime($value->id_hocphan);
						}
						array_multisort($ord, SORT_ASC, $baonghi);
						*/
						 
						 
						 //$baonghi =collect($baonghi)->sortBy('id_hocphan',SORT_REGULAR, true);
						 /*
						 $baonghi = array();
						 $daco22 = array();
						 foreach($baonghi2 as $n){
							 if ($n->lhp_id == null){
								 var_dump($n->tenlop);
								 
								 $baonghi[] = $n;
								 $daco22[$
								 foreach($baonghi2 as $m){
									 if ($m->lhp_id != null && $m->lhp_id == $n->id){
										 $baonghi[] = $m;
									 }
								 }
								 
							 }
							 
						 }*/
						 foreach($baonghi as $n){
							 
							 $id = $n->id;
							 $tenhientai = str_replace("_", "", $n->tenlop);
							 $tenhientai = str_replace("_", "",  $tenhientai);
							
							
							if ($i!=0 && ($ten == "" || $tenhientai != $ten)){
								
						
								 
								?>
								
								
								<tr style="">
									<td class="hidden-xs"></td>
									<td class="hidden-xs"></td>
									<td class="hidden-xs"></td>
									<td class="hidden-xs"></td>
									<td colspan="2" align="right"><b>Tổng</b></td>
									<td align="center"><b><?php echo $tongnghi;?></b></td>
									<!--<td style=" text-align:center"><b><?php echo $tongbu;?></b></td>-->
									<td style=" text-align:center">
									<?php
									if ($tongbu < $tongnghi){
									?>
									<span class="hidden-xs"style="color: red">Còn thiếu <?php echo $tongnghi - $tongbu;?> tiết</span><br/>
																		
									<a style="color: #FFF" data-toggle="modal" data-target="#daybu_<?php echo $idlast;?>"><button class="btn btn-success">Dạy bù </button></a>
									<?php
									}else{
										?>
										<span style="color: #008000">Đã bù đủ</span>
										<a style="color: #000; cursor:point" data-toggle="modal" data-target="#daybu_<?php echo $idlast;?>"><svg  title="Dạy bù thêm, dạy trước" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
</svg></a>
										<?php
									}
									?>
									</td>
								</tr>
								<tr style="background: #ddddcb">
									
									<td colspan="9">&nbsp;</td>
								</tr>
								<?php
								$tongnghi = 0;
								$tongbu = 0;
							}?>
							 <tr style="<?php
								if ($n->huy == 1) echo "text-decoration: line-through;";?>">
								<td style="vertical-align:middle" title="Lý do: <?php echo $n->lydo." - ".$n->id_hocphan;?>" - <?php echo $n->bid;?>" align="center">
								<?php 
								$daco = true;
								$tenhientai = str_replace("_", "", $n->tenlop);
								$tenhientai = str_replace("_", "",  $tenhientai);
									
								if ($ten == "" || $tenhientai != $ten){
									$i++;
									echo $i;
								}else{
									
									$daco = false;
									echo $i;
								}
								$idlast = $n->id;
								$tuanlast = $n->tuan;
								?>
								
								</td>
									
									<td style="vertical-align:middle"><?php 
									$time = strtotime($n->thoidiembaonghi);
									$myFormatForView = date("d/m/Y  h:m A", $time);
									echo $myFormatForView;
									?></td>
									
								<td style="vertical-align:middle"><?php 
									$time = strtotime($n->ngaybaonghi);
									$myFormatForView = date("d/m/Y", $time);
									echo $myFormatForView;
									
									?></td>
									
								<td style="vertical-align:middle" title="Tiết nghỉ: <?php echo $n->tietnghi;?>. Phòng: <?php echo $n->phong;?>. Với lý do: <?php echo $n->lydo;?>">
								
								<input type="hidden" id="ngaybaonghi_<?php echo $n->id;?>" value="<?php echo $myFormatForView;?>" />
								<?php 
								
							$tenhientai = str_replace("_", "", $n->tenlop);
							$tenhientai = str_replace("_", "",  $tenhientai);
							$tenhientai = str_replace("_", "",  $tenhientai);
							if ($ten == "" || $tenhientai != $ten){
								
								$n->tenlop = str_replace("_", "", $n->tenlop);
								$ten = trim($n->tenlop);
								echo $n->tenlop;
							}else{
								$n->tenlop = str_replace("_", "", $n->tenlop);
								echo $n->tenlop;
							}
							?>
								</td>
								<td  class="hidden-xs" title="Lý do: <?php echo $n->lydo."-".$n->bid;?>"><?php echo $n->lydo;?></td>
							
								<td align="center" style="text-align:center; vertical-align:middle" >
									<?php
										$n->tietnghi = str_replace(">", "", $n->tietnghi);
										$tam = explode("-", $n->tietnghi);
										$sotc = $tam[1]-$tam[0]+1;
										
									if ($n->huy == 0){
										$tongnghi += $sotc;
										$tongtongnghi += $sotc;
									}
									echo $sotc;
									?>
								</td>
								<td style=" vertical-align:middle; text-align:center" ><?php
								$baobu = $prefetchDaybu[$n->id_lhp] ?? [];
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
									$tongtongbu +=(int) $tietnghi;
								}else{
									
									
									if ($tongbu == 0 || $tietnghi != 0){
										
										$tongbu += (int)$tietnghi;
										$tongtongbu += (int) $tietnghi;
									}
									
								}
								
								echo $tietnghi."";
								
								?>
								<input type="hidden" id="tietnghi_<?php echo $n->id;?>" value="<?php echo $n->tiet;?>" />
								<input type="hidden" id="id_<?php echo $n->id;?>" value="<?php echo $n->bid;?>" />
								<div style="text-align:left; vertical-align:middle">
								
								<?php 

								$email_sv = "";
								$dssvlhp = $prefetchEmails[$n->id] ?? [];
									foreach($dssvlhp as $em){
										$email_sv .= $em.", ";
									}
									
									
								?>
								<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
								  <div class="modal-dialog" role="document">
									<div class="modal-content">
									  <div class="modal-header">
										<h5 class="modal-title" id="exampleModalLabel">Giảng viên thông báo email cho lớp học phần </h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										  <span aria-hidden="true">&times;</span>
										</button>
									  </div>
									
										<form action="{{route('gv.sendmail')}}" method="post">
										
									  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
									  <div class="modal-body">
									   <div class="form-group">
										  <label for="comment">Email sinh viên:</label>
										  
										<textarea class="form-control" rows="8"><?php echo $email_sv;?></textarea>
										<input type="hidden" name="email_sv" value="<?php echo $email_sv;?>" />
										
										</div>
									
									  </div>
									  <div class="modal-footer">
										<?php $title = "Thông báo học bù lớp học phần";?>
										<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
										<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_sv;?>&su=<?php echo $title;?>" target="_blank">
											<button type="button" class="btn btn-success">Gửi Thông Báo</button>
										</a>
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
										
									  </div>
									  </form>
									</div>
								  </div>
								</div>
							
								<form onsubmit="$('#loading').show(); return true;" action="<?php echo route('gv.setBaoBu');?>" method="POST">
											 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
											
										  <!-- Modal DAY BU -->
										  <div class="modal fade" id="daybu_<?php echo $n->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											  <div class="modal-content">
												<div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Yêu cầu dạy bù lớp <?php echo  $n->tenlop;;?> (<?php echo $n->thu;?> | Tiết <?php echo $n->tiet;?> | Phòng <?php echo $n->phong;?>)</h4>
												</div>
												<div class="modal-body">
												<div class="table-responsive">
												  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
													<thead>
														<tr style="font-size: 13px;">
															<th rowspan="2">Tên LHP</th>     
															<th rowspan="2" style="width: 90px;">Ngày xin dạy bù</th>
															<th  style="width:120px">Tiết dạy bù</th>
															<th  style="width:120px">Phòng trống</th>
														</tr>
													</thead>
															<tbody><tr>
														<td class="tenlop" id="tenlop_<?php echo $n->id;?>"  width="40%">{!! $n->tenlop !!}</td>
														<td>
														<?php
														$datetime = new DateTime('tomorrow + 2day');
														if (session()->get('emailadmin') != null){
															$datetime = new DateTime('tomorrow - 30day');
														}
														?>
														<input type="hidden" name="id" value="<?php echo $n->id;?>" />
														 <input type="date" class="ngaybu" placeholder="yyyy-mm-dd" class="form-control"  onchange="motiet(<?php echo $n->id;?>)" id="ngaybu_<?php echo $n->id;?>" name="ngaybu" min="<?php echo $datetime->format('Y-m-d');?>">
														<td>
															<select style="display:none" onchange="get_phong(<?php echo $n->id;?>)" id="tiet_<?php echo $n->id;?>" name="tietdau" class="form-control tietdau">
																<option value="0">(Chọn tiết)</option>
																<option value="1-2">1->2</option>
																<option value="1-3">1->3</option>
																<option value="1-4">1->4</option>
																<option value="2-3">2->3</option>
																<option value="2-4">2->4</option>
																<option value="3-4">3->4</option>
																<option value="6-7">6->7</option>
																<option value="6-8">6->8</option>
																<option value="6-9">6->9</option>
																<option value="7-8">7->8</option>
																<option value="7-9">7->9</option>
																<option value="8-9">8->9</option>
																
															</select>
														</td>
														      
<td>
<select style="display:none" id="phongdaybu" name="phong" class="form-control phongphong phong_<?php echo $n->id;?>">


																</select>
</td>															  

													</tr>
														</tbody></table>
													</div>
													<div class="pad">
													<br/>
													- Giảng viên thảo luận với sinh viên về lịch học bù và click <b>"Gửi yêu cầu dạy bù"</b>
													<br/>
													
													- Giảng viên có thể chọn ngày xin dạy bù. Hệ thống sẽ tự động truy vấn "Tiết dạy bù" phù hợp với sinh viên, "Phòng" đang trống. Giảng viên nên chọn phòng hợp lý với học phần của mình (vd: phòng đang được xếp TKB)
													<br/>
													- Đối với thời gian bù, nếu quá <80% sinh viên cấn học thì hệ thống tự động khóa thời gian này.<br/>
													- Phòng Đào tạo sẽ <b>phản hồi tự động qua email cho sinh viên và các bộ phận liên quan</b> và đăng thông tin tới sinh viên qua kênh <i>Cổng thông tin điện tử (Mục Dạy bù)</i> và Fanpage của Phòng Đào tạo.
													<br/>Mọi vấn đề trục trặc, phát sinh liên lạc qua Phòng Đào tạo <a href="tel:02363667113">02363.667.113</a> hoặc Hotline: <a href="tel:0935727727">0935727727 (Tuấn)</a>
													</div>
												</div>
												
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input onclick="check('agree_<?php echo $n->id;?>')" type="checkbox" name="checkbox" value="0" class="dy" id="agree_<?php echo $n->id;?>" /> Tôi xác nhận đồng ý báo bù
												<br/>
												
												<?php
												if (session()->get('emailadmin') != null){
												?>
												<input type="checkbox" checked value="on" name="email" /> Tôi muốn gửi email cho sinh viên được biết
												<?php
												}else{
												?>
												<input type="hidden" checked value="on" name="email" />
												<?php
												}
												?>
												</div>

												
												<div class="col-md-6">
												
														<input type="hidden" name="tenhocphan" value="{!! $n->tenlop !!}" />
														
												  <button type="submit" title="GV vui lòng chọn đầy đủ thông tin: Ngày xin dạy bù, Tiết dạy bù, Phòng trống (tra cứu bằng hệ thống)" id="guiyeucau" disabled="disabled" class="yeucau_<?php echo $n->id;?> btn btn-warning dongy">Gửi yêu cầu dạy bù</button>
												  </div>
												</div>
												
												</div>
												
											  </div>
											</div>
										  </form>
										  
										  <?php
								$time = strtotime($n->ngaybaonghi);
								if ($n->huy == true){
								?>
									Đã Hủy báo nghỉ
								<?php
								}else{
									if ($time + 24*3600 > time()){
									?>
									
									<?php
									}
								}
								?>
								</td>
								</div>
								
							 </td>
							 <td align="center">
								<?php
								if ($n->huy == 1){
									echo "<span style='color: red'>Đã hủy dạy nghỉ</span>";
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
						
							<td  class="hidden-xs"></td>
							<td  class="hidden-xs"></td>
							<td  class="hidden-xs"></td>
							<td  class="hidden-xs"></td>
							<td colspan="2" align="right" ><b>Tổng</b></td>
							<td align="center" style=" text-align:center"><b><?php echo $tongnghi;?></b></td>
							<!--<td style=" text-align:center"><b><?php echo $tongbu;?></b></td>-->
							<td style=" text-align:center">
							<?php
							if ($tongbu < $tongnghi){
							?>
							
									<span style="color: red">Còn thiếu <?php echo $tongnghi - $tongbu;?> tiết</span><br/>
							<a style="color: #FFF" data-toggle="modal" data-target="#daybu_<?php echo $idlast;?>"><button class="btn btn-success">Dạy bù</button></a>
							<?php
							}else{
								?>
								<span style="color: #008000">Đã bù đủ</span>
									<a style="color: #000; cursor:point" data-toggle="modal" data-target="#daybu_<?php echo $idlast;?>"><svg  title="Dạy bù thêm, dạy trước" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
</svg></a>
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
               <!--
			   <div class="alert alert-warning">Thống kê tình trạng báo nghỉ - dạy bù của <b><?php echo $ttGv->hodem." ".$ttGv->ten ;?></b></div>
				<div class="row">
					<div class="col-md-4">
					<br/><br/>
						- Tổng tiết đã nghỉ: <?php echo $tongtongnghi;?> tiết
					   <br/>- Tổng tiết đã bù: <?php echo $tongtongbu;?> tiết
					   <br/>- Số tiết còn chưa bù: <span style="color:red"><?php echo ($tongtongnghi - $tongtongbu) < 0 ? 0 : $tongtongnghi - $tongtongbu;?> tiết</span>
					</div>
					<style>
					@media only screen and (max-width: 600px) {
						#tuan {width: 97%  !important;
    margin-left: 2px  !important;
					}
						.pad {padding:10px !important}
					  #thongke {width: 100% !important}
					  .tenlop{width:90px !important}
					  .ngaybu {width:132px !important}
					  .modal-body {padding:0px !important}
					  #loading img {left: 100% !important}
					}
					
					</style>
					<div class="col-md-4">
						<canvas id="thongke"></canvas>
						<script>
						//pie
						$(document).ready(function(){
		
							var ctxP = document.getElementById("thongke").getContext('2d');
							var myPieChart = new Chart(ctxP, {
							type: 'pie',
							data: {
							labels: ["Số tiết chưa bù", "Số tiết đã bù"],
							datasets: [{
							data: [<?php echo $tongtongnghi - $tongtongbu;?>, <?php echo $tongtongbu;?>],
							backgroundColor: ["#F7464A", "#46BFBD"],
							hoverBackgroundColor: ["#FF5A5E", "#5AD3D1"]
							}]
							},
							options: {
							responsive: true
							}
							});
						});
						</script>
					</div>
			   </div>
			   
			   -->
					<div  id="chitiet" class="col-md-12">
						<div class="alert alert-success">Thống kê tình trạng dạy bù của Giảng viên <b><?php echo $ttGv->hodem." ".$ttGv->ten ;?></b></div>
						<table class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th class="hidden-xs">STT</th>
							
							<th>Thời điểm báo bù</th>
							<th>Ngày dạy bù</th>
							<th>Lớp học phần</th>
							<th>Tiết dạy bù </th>
							<th>Phòng dạy bù</th>
							<th class="hidden-xs">Số tiết bù</th>
							<th>Tình trạng</th>
							
							
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						   <?php
						 $i=0;
						 $baobu = DB::select("SELECT a.id, b.huy, a.tuan, b.id AS bid, a.tenlop, b.thoidiembaobu, c.chucdanh, c.hodem, c.ten, b.ngaybaobu, b.phong, b.tiet, e.tenphong FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_hocphan AS d, table_phong AS e WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND b.phong = e.id AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? ORDER BY ngaybaobu DESC", [$nhHienhanh['id'], $nhHienhanh['hocky'], $ttGv['id']]);						 
						 foreach($baobu as $n){
							 $i++;
							 if ($n->tenphong[0] == "A" || $n->tenphong[0] == "B"){
								$n->tenphong = "V.".$n->tenphong;
							}
							 ?>
							  <tr style="<?php
								if ($n->huy == 1) echo "text-decoration: line-through;";?>">
							 <td style="vertical-align:middle"  align="center">
								<?php 
								$daco = true;
								$tenhientai = str_replace("_", "", $n->tenlop);
								$tenhientai = str_replace("_", "",  $tenhientai);
									
								if ($ten == "" || $tenhientai != $ten){
									$i++;
									echo $i;
								}else{
									
									$daco = false;
									echo $i;
								}
								$idlast = $n->id;
								$tuanlast = $n->tuan;
								?>
								
								</td>
								
								<td style="vertical-align:middle"  id="ngaybaobu_<?php echo $n->bid;?>"><?php 
									$time = strtotime($n->thoidiembaobu);
									$myFormatForView = date("d/m/Y  h:m A", $time);
									echo $myFormatForView;
									?></td>
								<td style="vertical-align:middle"  id="ngaybaobu_<?php echo $n->bid;?>"><?php 
									$time = strtotime($n->ngaybaobu);
									$myFormatForView = date("d/m/Y", $time);
									echo $myFormatForView;
									?></td>
									<td style="vertical-align:middle"   id="tenlopbu_<?php echo $n->bid;?>"  title="<?php echo $n->bid;?>"><?php echo $n->tenlop;?></td>
								<td style="vertical-align:middle"  ><?php echo str_replace("-", "->", $n->tiet);?></td>
								<td style="vertical-align:middle"  ><?php echo $n->tenphong;?></td>
								<td style="vertical-align:middle"   class="hidden-xs"><?php 
									$tiet = explode("-", $n->tiet);
									if (count($tiet) > 1){
									echo ($tiet[1] - $tiet[0]+1)." tiết";
									}
								?></td>
								
								
								<td>
								<?php
								if ($n->huy == 1){
									echo "<span style='color: red'>Đã hủy dạy bù</span>";
								}else{
									if ($time  < time() - 24*3600){
										echo "<span style='color: #008000'>Đã dạy bù xong</span>";
										if (session()->get('emailadmin') != null){
											?>
											<br/>
												<button onclick="huybu(<?php echo $n->bid;?>)" class="btn btn-warning">Hủy <span class="hidden-xs">Báo bù</span>
											<?php
										}
									}else{
									
								?>
								<button onclick="huybu(<?php echo $n->bid;?>)" class="btn btn-warning">Hủy <span class="hidden-xs">Báo bù</span>
									
									</button>
								<?php								
									}
								}
								?>
								
								</td>
							</tr>
							<input type="hidden" id="tietbu_<?php echo $n->bid;?>" value="<?php echo $n->tiet;?>" />
							<input type="hidden" id="idbu_<?php echo $n->bid;?>" value="<?php echo $n->bid;?>" />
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
	
	
	
	function chitiet(){
	$('#chitiet').show();
		$([document.documentElement, document.body]).animate({
			scrollTop: $("#chitiet").offset().top
		}, 2000);
	}
	
	function check(a){
		ketqua = $('#'+a).is(':checked');
		
		temp = $('#'+a).attr("id").split("_");
		id = temp[1];
		
		
		 if ($(".phong_"+id). children("option:selected"). val() == null || $(".phong_"+id). children("option:selected"). val() == "undefined"){
		 
			 alert("Vui lòng chọn đầy đủ thông tin: Ngày báo bù, tiết và phòng");
			 $('#'+a).attr("checked", false);
			 
			 return;
		 }
		if ($(".phong_"+id). children("option:selected"). val() == "0"){
			alert("Vui lòng chọn phòng học dạy bù.\nGiảng viên nên chọn lại phòng học theo thời khóa biểu");
			$('#'+a).attr("checked", false);
			return;
			}

		if (ketqua){
			
			
			$(".dongy").attr("disabled", false);
		}else{
			$(".dongy").attr("disabled", true);
		}
	}
		function get_phong(id){
			
			ngay = $("#ngaybu_"+id).val();
			tiet = $("#tiet_"+id).val();

			if (tiet == 0){					
				$(".dongy").attr("disabled", true);
			}else{
				if($(".dy").is(':checked')){
					$(".dongy").attr("disabled", false);
				}else {
					$(".dongy").attr("disabled", true);
				}
			}
			$("#loading").show();
			$.getJSON( "/phong-ranh/"+ngay+"/"+tiet+"/"+id, function( data ) {
				console.log(data);
				
				$(".phong_"+id).show();
				$(".phong_"+id).html("");
				
				  $.each( data, function( key, val ) {
					  
					  temp = val.split("_");
					  if (temp.length==2){
						$(".phong_"+id).append(new Option(temp[1], temp[0]));  
					  }else{
						  $(".phong_"+id).append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)").attr("disabled", true));
						
					  }
				  });
				 
				});
				
					setTimeout(an, 500);
	
			//2019-11-30 2
		}
		
		function motiet(id){
			
			// XOA PHONG
			$(".phong_"+id).empty();
			// XOA TIET
			$("#tiet_"+id).empty();
			
			//DISABLE
			//$(".dongy").attr("disabled", false);
			
			var url = "{{ url('get_ajax_tiet_ranh') }}?time="+$.now();
            
			array_tiet = "";
			ngay = $("#ngaybu_"+id).val();
			var myDate = new Date(ngay);
			var day = "";
			switch(myDate.getDay()){
				case 0: day = "Chủ nhật"; break;
				case 1: day = "Hai"; break;
				case 2: day = "Ba"; break;
				case 3: day = "Tư"; break;
				case 4: day = "Năm"; break;
				case 5: day = "Sáu"; break;
				case 6: day = "Bảy"; break;
				default: day = "Chủ nhật";
			}
			$("#loading2").show();
			
			 $.ajax({
				type: "GET",
				url: url,
				cache: 'false',
				data: {ngay:ngay, id:id, day:day},
				success: function (data) {
					
					console.log(data);		
					array_tiet = data.split(",");

					
					$("#tiet_"+id)
						.empty()
						.append('<option value="0">(Chọn tiết)</option>')
						.append('<option value="1-2">1->2</option>')
						.append('<option value="1-3">1->3</option>')
						.append('<option value="1-4">1->4</option>')
						.append('<option value="2-3">2->3</option>')
						.append('<option value="2-4">2->4</option>')
						.append('<option value="3-4">3->4</option>')
						.append('<option value="6-7">6->7</option>')
						.append('<option value="6-8">6->8</option>')
						.append('<option value="6-9">6->9</option>')
						.append('<option value="7-8">7->8</option>')
						.append('<option value="7-9">7->9</option>')
						.append('<option value="8-9">8->9</option>')
					;
						
					$("#tiet_"+id+"  > option").each(function() {
						no = true;
						gvbu = false;
						gvday = false;
						for (i=0;i<array_tiet.length-1;i++){
							
							//1->2(76
							temp2 = array_tiet[i].split("(");
							//console.log(temp2);
							tiet = temp2[0];
							sv = temp2[1];
							
							
							//SV CAN HOC
							if ($(this).text() == tiet){
								phantram = 100 - parseInt((sv.split("/")[0] / sv.split("/")[1]) * 100);
								
								
								
								if (phantram < 55){
									$(this).text(this.text+" cấn ("+sv.split("/")[0] + " sinh viên bận học - "+phantram+"% sv rảnh)");
									$(this).attr('disabled', true);
								}else{
									$(this).text(this.text+" ("+sv.split("/")[0] + " / "+sv.split("/")[1]+" - "+phantram+"% sv rảnh)");
								}
								break;
							}
							
							
							//KIEM TRA GV BU
							if ($(this).text()+"bu" == tiet){
								$(this).text(this.text+" (giảng viên cấn dạy bù)");
								$(this).attr('disabled', true);
								break;
							}
							
							//KIEM TRA GV DANG DAY
							if ($(this).text()+"day" == tiet){
								$(this).text(this.text+" (giảng viên cấn dạy)");
								$(this).attr('disabled', true);
								break;
							}
						}
							
						
					});
					
					$("#tiet_"+id).show();
					setTimeout(an2, 100);
				}
			});
			
			
			
			
			
			
		}
		function an2(){
			
			$("#loading2").hide();
			
		}
		function an(){
			
			$("#loading").hide();
			
		}
		function huy(a){
		
			tenhp = $("#tenlop_"+a).html();
			id = $("#id_"+a).val();
			
			thoigian = 
			jQuery.trim($("#ngaybaonghi_"+a).val())+" - tiết "+$("#tietnghi_"+a).val();
			if (confirm("Hệ thống sẽ ghi nhận bạn HỦY BÁO NGHỈ "+tenhp+" vào "+thoigian+".\r\nBạn có chắc chắn muốn hủy báo nghỉ hay không?")){
				window.location.replace("/gv/huy-bao-nghi/"+id);
			}
		}
		
		function huybu(a){
		
			tenhp = $("#tenlopbu_"+a).html();
			
			id = $("#idbu_"+a).val();
			
			thoigian = 
			jQuery.trim($("#ngaybaobu_"+a).html())+" - tiết "+$("#tietbu_"+a).val();
			if (confirm("Hệ thống sẽ ghi nhận bạn HỦY BÁO BÙ "+tenhp+" vào "+thoigian+".\r\nBạn có chắc chắn muốn hủy báo bù hay không?")){
				window.location.replace("/gv/huy-bao-bu/"+id);
			}
		}
		
        function loadModelsSelectHocky(_hocky,_namhoc,_id_gv)
        {
            var url = "{{ url('get_ajax_hocky') }}";
            var token = '{{ csrf_token() }}';

            $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
                $('.lophocphan').html(data);
            });
        }

	function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(1), td:nth-child(2)').each(function() {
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
		
        $(document).ready(function(){
			SummerizeTable('#tuan');
			
			<?php
			if (isset($_GET['id'])){
				?>
				id = <?php echo $_GET['id'];?>;
				$("a[data-target='#daybu_"+id+"']").first().find("button").click();
				<?php
			}
			?>

            $('.phongphong').change(function(){
                phong_id = $(this).val();
                $id_gv = "{!! $ttGv['id'] !!}";
				
				if (phong_id == 0){					
					$(".dongy").attr("disabled", true);
				}else{
					if($(".dy").is(':checked')){
						
						$(".dongy").attr("disabled", false);
					}else {
						
						$(".dongy").attr("disabled", true);
					}
				}
            });
			
            $('.hocky').change(function(){
                $hocky = $(this).val();
                $namhoc = $('.namhoc').val();
                $id_gv = "{!! $ttGv['id'] !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
            });
			
			
			$("#guiyeucau").click(function() {
				var ten = $(this).attr("class");
				tens = ten.split(" ");
				id = tens[0];
				tens = id.split("_");
				id = tens[1];
				var phong = $(".phong_"+id).val();
				
				var tiet = $("#tiet_"+id).val();
				var ngaybu = $("#ngaybu_"+id).val();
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
              $id_gv = "{!! $ttGv['id'] !!}";
              loadModelsSelectNamhoc($hocky,$namhoc,$id_gv);
          });
        });
    </script>
	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="/images/popup/loading.gif"  style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
	
	
	<div id="loading2" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="/images/popup/loading.gif"  style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	
	<div style="top: 60%;left: 53%;position: fixed;margin-top: -100px;margin-left: -250px;width: 500px;">Vui lòng chờ trong vòng 3-7 giây để hệ thống truy vết</div>
	</div>
    <!-- /page content -->
@stop
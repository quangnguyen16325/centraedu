@extends('gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
               
				<div class="x_panel">
                    <div class="x_title">
					
                        <h2><span class="hidden-xs">Danh sách sinh viên </span>Lớp {!! $lophp['tenlop'] !!}</h2>
						
							<div  style="float:right"  class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="true"><button type="submit" class="btn btn-success open" style="float:right;">Gửi email</button></a>
							
							<ul style="margin-left:-90px; margin-top:0px" class="dropdown-menu" role="menu">
							  
							  <li><a data-toggle="modal" data-target="#email" id="mailbutton">Cho toàn nhóm hướng dẫn</a></li>
							  <li><a data-toggle="modal" data-target="#email2" id="mailbutton2">Cho SV chưa nộp đề cương</a></li>
							  
							</ul>
						  </div>
						
                        <div class="clearfix"></div>
                    </div>
					
					<script>
					function sortTable() {
					  var table, rows, switching, i, x, y, shouldSwitch;
					  table = document.getElementById("sortable");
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
						  x = rows[i].getElementsByTagName("TD")[1];
						  y = rows[i + 1].getElementsByTagName("TD")[1];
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
					  
					  $('.nhomchinh').each(function() {
						//id = $(this).parent().parent().attr("id");
						//alert(id);
						$(this).parent().parent().css("border-top", "solid 10px #CCC");
						});
						
					  $('.chuaco').each(function() {
						$(this).parent().parent().css("border-left", " 5px solid #bd2130");
						$(this).parent().parent().find(".avatar2").hide();
					  });
					}
					</script>
					<!-- Modal -->
					<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Giảng viên hướng dẫn thông báo email cho lớp học phần {!! $lophp['tenlop'] !!}</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 

							$email_tv = "";
							
							$iiii=0;
							if (count($dssvlhp) == 0) die();
							foreach($dssvlhp as $d){
								try{
									$ten = DB::select("SELECT * FROM table_sinhvien WHERE masv = ?", [$d->masv]);
									if (count($ten) > 0) {	
										$email_tv .= $ten[0]->email.", ";
										$dssvlhp[$iiii]->hodem = $ten[0]->hodem;
										$dssvlhp[$iiii]->ten = $ten[0]->ten;
										$dssvlhp[$iiii]->email = $ten[0]->email;
									}
									
									$iiii++;
									
								}catch(Exception $e) {
								}
							}
							
							
							?>
							<form action="{{route('gv.sendmail')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email sinh viên:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							
							<input type="hidden" name="lophp" value="<?php echo $lophp['tenlop'];?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo nhóm ".$lophp['tenlop'];?>
							<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					
										<!-- Modal -->
					<div class="modal fade" id="email2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Giảng viên hướng dẫn thông báo email sinh viên chưa nộp đề cương chi tiết</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 

							$email_tv = "";
							
							$iiii=0;
							foreach($dssvlhp as $d){
								try{
									$ten = DB::select("SELECT * FROM table_sinhvien WHERE masv = ?", [$d->masv]);
									if (count($ten) > 0) {	
									
										if ($d->nhom == "" && $d->tendetai == ""){
											$email_tv .= $ten[0]->email.", ";
											
										}
										
									}
									
									$iiii++;
									
								}catch(Exception $e) {
								}
							}
							
							$email_gv = "";
							try{
								$ttGv->email;
							}catch(Exception $e) {
								}
							?>
							<form action="{{route('gv.sendmail')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email sinh viên:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							<input type="hidden" name="email_gv" value="<?php echo $email_gv;?>" />
							<input type="hidden" name="lophp" value="<?php echo $lophp['tenlop'];?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo nhóm ".$lophp['tenlop'];?>
							<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					<script type="text/javascript">
				$(document).ready(function () {
					$(".fa-certificate").parent().parent().find('ul').show();
					$(".fa-certificate").parent().parent().find('ul>li:first-child').addClass("active");
					var chitiet = '<?php echo isset($_GET['masv']) ? $_GET['masv'] : 0;?>';
					if (chitiet != 0){
						
						
						var rowpos = $('tr#ma'+chitiet).position();

						//$(window).scrollTop(rowpos.top);

						$("#ma"+chitiet).scrollIntoView();
						//$(window).scrollTop($("#ma"+chitiet).offset().top);
						
//						$("#ma"+chitiet).animate({backgroundColor: '#FF0000'}, 'slow');
						
					}
					
					
					
					$('body').on('click', 'a#pop', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var id = $(this).data("id")
						var link = $(this).data("link")
						var doan_id = $(this).data("id2")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							width: $(window).width()-80,
							height: $(window).height()-80,
							title: pagetitle,
							   buttons: [
									{
										text: "TẢI XUỐNG",
										icons: { primary: "ui-icon-document" },
										click: function( e ) {
											window.location = link;
										}
									},
									{
										text: "ĐỒNG Ý DUYỆT",
										icons: { primary: "ui-icon-check" },
										click: function( e ) {
											window.location = "/gv/duyet-de-cuong/"+doan_id;
										}
									},
									{
										text: "YÊU CẦU SỬA",
										icon: "ui-icon-help",
										click: function( e ) {
											window.open("https://mail.google.com/mail/?view=cm&fs=1&tf=1&to="+ id+"&su=Yêu cầu chỉnh sửa đề cương chi tiết: "+pagetitle, "_newtab");
											
										}
									}
								]
						});
						$dialog.dialog('open');
					});
					
					
					$('body').on('click', 'a#pop2', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var link = $(this).data("link")
						var id = $(this).data("id")
						var doan_id = $(this).data("id2")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							width: $(window).width()-80,
							height: $(window).height()-80,
							title: pagetitle,
							   buttons: [
									{
										text: "TẢI BÁO CÁO",
										icons: { primary: "ui-icon-document" },
										click: function( e ) {
											window.location = link;
										}
									},
									{
										text: "ĐỒNG Ý CHO BẢO VỆ",
										icons: { primary: "ui-icon-check" },
										click: function( e ) {
											window.location = "/gv/duyet-bao-cao-khong-dong-y/"+doan_id;
										}
									},
									{
										text: "YÊU CẦU SỬA BÁO CÁO",
										icon: "ui-icon-help",
										click: function( e ) {
											window.open("https://mail.google.com/mail/?view=cm&fs=1&tf=1&to="+ id+"&su=Yêu cầu chỉnh sửa báo cáo: "+pagetitle, "_newtab");
											
										}
									}
								]
						});
						$dialog.dialog('open');
					});
				});
			</script>
					<?php
					$sodetai = 0;
					$soduocduyet = 0;
					$sodanopbaocao = 0;
					$chophepbaove = 0;
					
					foreach ($dssvlhp as $s){
						
						
						if ($s->tendetai != "") {
							$sodetai++;
							if ($s->xacnhandecuong != "") $soduocduyet++;
							if ($s->filebaocao != "") $sodanopbaocao++;
							if ($s->chophepbaove != "1") $chophepbaove++;
						}
						if ($s->nhom != ""){
							$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
							
							if (count($nhom) > 0) {
							
								$s->tendetai = $nhom[0]->tendetai."_";
								$s->dinhhuong = $nhom[0]->dinhhuong;
								$s->ketquadukien = $nhom[0]->ketquadukien;
								$s->filedecuong = $nhom[0]->filedecuong;
								$s->filebaocao = $nhom[0]->filebaocao;
								$s->xacnhandecuong = $nhom[0]->xacnhandecuong;
							}
							
							
							
						}
						
						
					}
						$chophepbaove = $sodanopbaocao - $chophepbaove;
					?>

					<div class="row">
						<div class="col-md-6">
							<div class="color-box space">
								<div class="shadow row">
									<div class="col-md-4 col-xs-12">
										<div class="alert-success" role="alert" style="margin-top: -15px;text-align:center;margin-bottom:10px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
											<strong>Sỉ số</strong>
										</div>
										<ul style="margin-bottom: 20px;">
											<li>Số sinh viên: <b><?php echo count($dssvlhp);?></b></li>
											<li>Số nhóm đăng ký: <b><?php echo $sodetai;?></b></li>

										</ul>
									</div>
									<div class="col-md-4 col-xs-12">
										<div class="alert-success" role="alert" style="margin-top: -15px;text-align:center;margin-bottom:10px; text-align:center; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
											<strong>Đề cương chi tiết</strong>
										</div>
										<ul style="margin-bottom: 20px;">
										
											<li>Số nhóm được duyệt đề cương: <b><?php echo $soduocduyet;?></b></li>
											<li>Số nhóm đã nộp báo cáo: <b><?php echo $sodanopbaocao;?></b></li>
										
										</ul>
									</div>
									<div class="col-md-4 col-xs-12">
										<div class=" alert-success" role="alert" style="margin-top: -15px;text-align:center;margin-bottom:10px; text-align:center; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
											<strong>Kết quả thực hiện</strong>
										</div>
										<ul style="margin-bottom: 20px;">
											<li>Số nhóm cho bảo vệ: <b><?php echo $chophepbaove;?></b></li>
											<?php if ($dotbaove != null){ 
											
											if (time() < strtotime($dotbaove[0]->ngaybatdau)){ ?>
												<div class="modal hide fade"  id="alert2" style="dislay:block; left: inherit;"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close2" data-dismiss="modal">&times;</button><h4 class="modal-title">Thông báo lịch bảo vệ đợt</h4></div>
												  <div class="modal-body"><div class="alert alert-success">
													<!--	- THỜI GIAN BẢO VỆ CHO CÁC HỘI ĐỒNG LÀ: <b><?php echo gmdate("d/m/Y",strtotime($dotbaove[0]->ngaybatdau));?></b>.
														<br/>-->
														- GV CẦN CHÚ Ý NHẬP ĐIỂM HƯỚNG DẪN TRƯỚC THỜI GIAN BẢO VỆ TẠI <a href="/gv/vao-diem-do-an"><button class="btn btn-warning">TẠI ĐÂY.</button></a><br/>
														- GV XEM LỊCH PHÂN CÔNG CỦA KHOA CHUYÊN MÔN VỀ THỜI GIAN BẢO VỆ VÀ PHÒNG HỘI ĐỒNG <a href="/gv/danh-sach-dot-bao-ve"><button class="btn btn-warning">TẠI ĐÂY.</button></a>
														<br/>
																
												  </div>
												  </div></div></div></div>	 
											<?php
											}else{
											//NEU THOI GIAN BAO VE DA KET THUC
											?>
												<div class="modal hide fade"  id="alert2" style="dislay:block; left: inherit;"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close2" data-dismiss="modal">&times;</button><h4 class="modal-title">Thông báo lịch bảo vệ đợt</h4></div>
												  <div class="modal-body"><div class="alert alert-success">
														<!--- THỜI GIAN BẢO VỆ CHO CÁC HỘI ĐỒNG LÀ: <?php echo gmdate("d/m/Y",strtotime($dotbaove[0]->ngaybatdau));?>.
														<br/>-->
														- GV CẦN CHÚ Ý IN BẢNG ĐIỂM HƯỚNG DẪN VÀ NỘP VỀ PHÒNG KT&ĐBCLGD ĐÚNG HẠN. <br/>- IN LẠI BẢNG ĐIỂM HƯỚNG DẪN  <a href="/gv/vao-diem-do-an"><button class="btn btn-warning">TẠI ĐÂY.</button></a><br/>
														
														<br/>
																
												  </div>
												  </div></div></div></div>	 
											<?php } ?>
											  <script type="text/javascript">
												$(window).on('load',function(){
													$('#alert2').modal('show');
													$('#alert2').attr('class', 'modal show fade in')
												});
												
												$( document ).ready(function() {
													 $("input").each(function() {
														<?php if (session()->get('emailkhaothi') == ""){ ?>
														//$(this).attr("data-url", "");
														<?php } ?>
														
													});
													$(" .ok").each(function() {
														
														$(this).attr("disabled", "disabled");
														$(this).parent().attr("disabled", "disabled");
														
													});
													
													$( ".close2" ).click(function() {
														
													  $( "#alert2" ).remove();
													  $( ".modal-backdrop" ).remove();
													  $( ".modal-open" ).removeClass("modal-open");
													});
													$( "#alert2" ).click(function() {
													  $( "#alert" ).remove();
													  $( ".modal-backdrop" ).remove();
													  $( ".modal-open" ).removeClass("modal-open");
													});
												});
												
											</script>
											<?php } ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<style>
							.color-box {
								margin: 15px 0;
								padding-left: 20px;
							}
							.shadow {
								background: #F7F8F9;
								padding: 3px;
								margin: 10px 0;
							}
							.tip-icon {
								background: #92CD59;
							}
							.info-tab {
								width: 40px;
								height: 40px;
								display: inline-block;
								position: relative;
								top: 8px;
							}
							.info-tab {
								float: left;
								margin-left: -23px;
							}
							.tip-icon i::before {
							background: #75b436;
						}
						.tip-icon::before {
							
						.info-tab i::before {
							width: 20px;
							height: 20px;
							box-shadow: inset 12px 0 13px rgba(0,0,0,0.5);
						}
						.info-tab i::before, .info-tab i::after {
							content: "";
							display: inline-block;
							position: absolute;
							left: 0;
							bottom: -15px;
							transform: rotateX(60deg);
						}
							</style>
							<div class="color-box space">
								<div class="shadow">
									
									<div class="tip-box">
										
									<ul>
									<?php
									$time = strtotime($dssvlhp[0]->thoigianxacnhan);
									if (time() - 604800 > $time){
									?>
									<li><b>GV không đồng ý cho sinh viên bảo vệ</b> thì <b>TẮT</b> trạng thái tại nút <button class="btn btn-success">Được phép bảo vệ</button></li>
									<li><b>GV đồng ý cho sinh viên bảo vệ</b> thì <b>TẮT</b> trạng thái tại nút <button class="btn btn-danger">Không được bảo vệ</button></li>
									<?php
									}else{
									?>
									<li><b>GV KHÔNG DUYỆT đề cương chi tiết của sinh viên </b> thì <b>TẮT</b> trạng thái tại nút <button class="btn btn-success">Đã duyệt đề cương</button></li>
									<li><b>GV DUYỆT đề cương chi tiết của sinh viên</b> thì <b>TẮT</b> trạng thái tại nút <button class="btn btn-warning">Chưa duyệt đề cương</button></li>
									<?php
									}
									?>
									
									</ul>
									
									</div>
								</div>
							</div>
						</div>
					
					
					
                    <div class="x_content">
						<table id="sortable" class="table-responsive  sortable table table-striped jambo_table bulk_action" style="background: #FFF">
						  <thead>
						  <tr>
							
							<th>Họ Tên</th>
							<th id="sortt" class="sorttable">Tên đề tài</th>
							<?php
							
							$time = strtotime($dssvlhp[0]->thoigianxacnhan);
							if (time() < $time){
							?>
							<th class="hidden-xs"  width="15%">Kết quả dự kiến</th>
							<th style="display:none">Định hướng</th>
							<?php 
							}
							?>
							<th class="hidden-xs" >Nhóm</th>
							<?php
							$time = strtotime($dssvlhp[0]->thoigianxacnhan);
							if ($time != ""){
							?>
							<th  align="center"><div style="text-align:center">Đề cương</div></th>
							<?php
							}
							$time = strtotime($dssvlhp[0]->thoigianxacnhan);
							if ($time != ""){
							?>
							<th align="center"  >Báo cáo đồ án</th>
							<?php
							}
							?>
							<th align="center" >
							Trạng thái <span class="hidden-lg"><br/></span>đồ án
							</th>

							<th align="center" class="hidden-xs">Ghi chú<br class="visible-xs" /> của GVHD</th>
							
						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							/*
							$dssvlhpnew = array();
							foreach ($i=0; $i<count($dssvlhp); $i++){
								$temp = array();
								$temp[0] = $dssvlhp[$i]->doan_chitiet_id;
								$temp[1] = $dssvlhp[$i]->sv_lophocphan_id;
								$temp[2] = $dssvlhp[$i]->nhom;
								$temp[3] = $dssvlhp[$i]->tendetai;
								$temp[4] = $dssvlhp[$i]->dinhhuong;
								$temp[5] = $dssvlhp[$i]->filedecuong;
								$temp[6] = $dssvlhp[$i]->xacnhandecuong;
								$temp[7] = $dssvlhp[$i]->filebaocao;
								$temp[8] = $dssvlhp[$i]->chophepbaove;
								
							}
							*/
							?>
								
							@foreach($dssvlhp as $item)
								
							  <tr class="even pointer" id="ma<?php echo $item->masv;?>">
							  <!--tt<?php echo $item->doan_chitiet_id;?>-->
								
								<td class=" ">
								
								<b>{!! $item->hodem !!} {!! $item->ten !!}</b> <br/>Mã SV: <?php echo strtoupper ($item->masv );?>
								<br/>
								<img  class="avatar2" src="https://daotao.vku.udn.vn/uploads/sinhvien/<?php echo $item->masv;?>.jpg" height="100" />
								
								</td>
								<td width="20%">
									<?php 
									if ($item->nhom != ""){
										$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
										
										if (count($nhom) > 0) {
										
											$item->tendetai = $nhom[0]->tendetai."_";
											$item->dinhhuong = $nhom[0]->dinhhuong;
											$item->ketquadukien = $nhom[0]->ketquadukien;
											$item->filedecuong = $nhom[0]->filedecuong;
											$item->xacnhandecuong = $nhom[0]->xacnhandecuong;
										}
										echo $item->tendetai ? "<b>".$item->tendetai."</b>" : "";
										
										
									}else{
										echo $item->tendetai ? "<b>".$item->tendetai."</b>" : "";
									}
										?>
								</td>
								<?php
								$time = strtotime($item->thoigianxacnhan);
								if (time() < $time){
								?>
								<td class="hidden-xs"  width="10%" class=" ">
									<?php echo $item->ketquadukien ? "<b>".$item->ketquadukien."</b>" : "Chưa có<span class='chuaco'></span>";?>
								</td><td  style="display:none" width="10%" class=" ">
									<?php echo $item->dinhhuong ? "<b>".$item->dinhhuong."</b>" : "Chưa có";?>
								</td>
								<?php
								}
								?>
								<td class="hidden-xs" >
								<?php 
									if ($item->tendetai == ""){
										echo "";
									}else{
										echo $item->nhom ? "<i>Thành viên</i>" : "Trưởng nhóm";
										
										if($item->nhom){
											?>
											<br/>
											<a href="/gv/cap-nhat-do-an-cua-sv/<?php echo $item->doan_chitiet_id;?>?masv=<?php echo $item->masv;?>"><button class="ok btn btn-light">Tách riêng</button></a>
											<?php
										}else{
											echo "<span class='nhomchinh'></span>";
										}
									}
								?>
								</td>
								<?php
								$time = strtotime($dssvlhp[0]->thoigianxacnhan);
								if ($time != ""){
								?>
								<td align="center">
									<?php 
									if($item->nhom == ""){
										if ($item->filedecuong == "") echo "<span style='color: red'>Chưa có</span>";
										else{
										?>
										
										<?php
										 $ngay = str_replace("|", "", $item->filedecuong);
										 if ($ngay != ""){
											$ngay = explode("-", $ngay)[0];
											$ngays = explode("/", $ngay);
											$ngay = $ngays[count($ngays)-1];
											$ngay = str_replace(".docx", "", $ngay);
											$thoigianupdecuong = gmdate("Y-m-d \TH:i:s\Z", $ngay);
										 }
										?>
										
						
										<a  style="color: #008000; font-weight:bold;" id="pop" data-id2="<?php echo $item->doan_chitiet_id;?>" data-id="<?php echo $item->email;?>" data-link="/uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>">Xem <br class="visible-xs" />đề cương</a><br/>
										<center>
										<a title="Thời gian tải đề cương là: <?php echo $thoigianupdecuong;?>" href="/uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>"><svg class="bi bi-cloud-download" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path d="M4.887 5.2l-.964-.165A2.5 2.5 0 103.5 10H6v1H3.5a3.5 3.5 0 11.59-6.95 5.002 5.002 0 119.804 1.98A2.501 2.501 0 0113.5 11H10v-1h3.5a1.5 1.5 0 00.237-2.981L12.7 6.854l.216-1.028a4 4 0 10-7.843-1.587l-.185.96z"/>
  <path fill-rule="evenodd" d="M5 12.5a.5.5 0 01.707 0L8 14.793l2.293-2.293a.5.5 0 11.707.707l-2.646 2.646a.5.5 0 01-.708 0L5 13.207a.5.5 0 010-.707z" clip-rule="evenodd"/>
  <path fill-rule="evenodd" d="M8 6a.5.5 0 01.5.5v8a.5.5 0 01-1 0v-8A.5.5 0 018 6z" clip-rule="evenodd"/>
</svg></a></center>
										<?php
										}
									}
									?>
									<br/>
									<?php
									if($item->nhom == ""){
										?>
										
									<a href="/gv/cap-nhat-do-an-cua-sv/<?php echo $item->doan_chitiet_id;?>?masv=<?php echo $item->masv;?>"><button type="" title="Giảng viên dùng tính năng này để thay đổi nội dung đề cương chi tiết của SV đã nộp quá thời hạn cho phép hoặc cập nhật thành viên nhóm" onclick="" class="ok btn">Cập nhật <br class="visible-xs">đề cương&nbsp;&nbsp; </button> </a> 
									<?php
									}
									?>
								</td>
								
								<?php
								}
								$time = strtotime($dssvlhp[0]->thoigianxacnhan);
								if ($time != ""){
								?>
								<td align="center">
									<?php 
									if($item->nhom == ""){
										
										 $ngay = str_replace("|", "", $item->filebaocao);
										 if ($ngay != ""){
											$ngay = explode("-", $ngay)[0];
											$ngays = explode("/", $ngay);
											$ngay = $ngays[count($ngays)-1];
											$thoigianupbaocao = gmdate("Y-m-d \TH:i:s\Z", $ngay);
										 }
										 
										if ($item->filebaocao == "") echo "<span style='text-align:center; color: red'>Chưa có</span>";
										else{
										?>
										
				
										<a style="color: #008000; font-weight:bold;" id="pop2" data-id2="<?php echo $item->doan_chitiet_id;?>" data-id="<?php echo $item->email;?>" data-link="/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>">Xem <br class="visible-xs">báo cáo</a>
										<br>
										<center>
										<a title="Thời gian tải đề cương là:" title="Thời gian tải báo cáo là: <?php echo $thoigianupbaocao;?>" href="/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>" ><svg class="hidden-xs bi bi-cloud-download" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path d="M4.887 5.2l-.964-.165A2.5 2.5 0 103.5 10H6v1H3.5a3.5 3.5 0 11.59-6.95 5.002 5.002 0 119.804 1.98A2.501 2.501 0 0113.5 11H10v-1h3.5a1.5 1.5 0 00.237-2.981L12.7 6.854l.216-1.028a4 4 0 10-7.843-1.587l-.185.96z"/>
  <path fill-rule="evenodd" d="M5 12.5a.5.5 0 01.707 0L8 14.793l2.293-2.293a.5.5 0 11.707.707l-2.646 2.646a.5.5 0 01-.708 0L5 13.207a.5.5 0 010-.707z" clip-rule="evenodd"/>
  <path fill-rule="evenodd" d="M8 6a.5.5 0 01.5.5v8a.5.5 0 01-1 0v-8A.5.5 0 018 6z" clip-rule="evenodd"/>
</svg></a></center>
										<?php
										if ($item->urlmanguon != ""){?>
										<a target="_blank" href="{!! $item->urlmanguon !!}">Tải <br class="visible-xs">slide, mã nguồn</a>
										<?php
										}
										}
										
									}
									?>
									<br/>
									<?php
									$time2 = strtotime($dssvlhp[0]->thoigiannop);
									if($item->nhom == ""){
										if (time() - 24*3600*5 > $time2){
										}else{
										?>
									<a href="/gv/cap-nhat-ket-qua-cua-sv/<?php echo $item->doan_chitiet_id;?>?masv=<?php echo $item->masv;?>"><button type="" onclick="" class="ok btn">Cập nhật <span class="hidden-lg"><br/></span>báo cáo&nbsp;&nbsp; <i onclick="alert('Giảng viên dùng tính năng này để thay đổi nội dung đề cương chi tiết của SV đã nộp quá thời hạn cho phép hoặc cập nhật thành viên nhóm')" class="fa fa-h-square hidden-xs"></i></button> </a>
									<?php
										}
									}
									?>
								</td>
								<?php
								}
								?>
								<?php $selecteddecuong = $item->xacnhandecuong ? 1 : 0;?>
									<?php $selectedbaocao = $item->chophepbaove ? 0 : 1;
								if ($selecteddecuong == 0) $selectedbaocao = 1;
								?>
											
									  <td width="">
									  <?php 
									  $time = strtotime($dssvlhp[0]->thoigianxacnhan);
									  $time2 = strtotime($dssvlhp[0]->thoigiannop);
									  
									  if ($time != ""){
									  if($item->nhom == ""){
											  if (!$selecteddecuong){
												if (time() - 24*3600*5 > $time2){
													echo "<span style='color:red'>Chưa duyệt đề cương</span>";
												}else{
												  ?>
												  <input <?php if (session()->get('emailkhaothi') == "" || session()->get('emailphutrach') == ""){ ?> class=" " <?php } ?>	data-onstyle="success" data-width="180" data-offstyle="danger" data-url="/gv/duyet-de-cuong/<?php echo $item->doan_chitiet_id;?>" type="checkbox" data-toggle="toggle" data-on="Đã <span class='hidden-lg'><br/></span>duyệt <span class='hidden-xs'>đề cương</span>" data-off="Chưa <br class='visible-xs'>duyệt <span class='hidden-xs'>đề cương</span>" />
												  
											  
											  <?php
											  	}
											  $time = strtotime($item->thoigianxacnhan);
											  if (time() < $time){
											  ?>
											  <br/>
											  <a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
											  <button type="" onclick="" class="ok btn">Cập nhật <br class="visible-xs">đồ án &nbsp;&nbsp; <i onclick="alert('Giảng viên dùng tính năng này để cập nhật kết quả thực hiện đồ án của SV đã nộp quá thời hạn cho phép'; return false;" class="fa fa-h-square"></i></button>
											  </a>
											  
											  <?php
											  }
											  }else{
												    //NẾU THỜI HẠN DUYỆT ĐỀ CƯƠNG CÒN 
													$time = strtotime($item->thoigianxacnhan);
													//if (time() < $time){
														if (true){
											  ?>

											  
											  <input class="ok" data-onstyle="success" data-width="180" data-offstyle="danger" data-url="/gv/duyet-de-cuong-khong-dong-y/<?php echo $item->doan_chitiet_id;?>"  type="checkbox" checked data-toggle="toggle" data-on="Đã <span class='hidden-lg'><br/></span>duyệt <span class='hidden-xs'>đề cương</span>" data-off="Chưa <br class='visible-xs'>duyệt <span class='hidden-xs'>đề cương</span>" />
											  
											  <br/>
													<?php
													}
												 }
									  }
									  }
									  $time2 = strtotime($dssvlhp[0]->thoigianxacnhan);
										if ($selecteddecuong || $time2 == ""){
											$time = strtotime($dssvlhp[0]->thoigiannop);
											if (true){

												
											  if (!$selectedbaocao){
												  
													if ($item->filebaocao == "") {
														?>
														<input class="ok" data-onstyle="success" data-width="180" data-offstyle="danger" data-url="/gv/duyet-bao-cao-khong-dong-y/<?php echo $item->doan_chitiet_id;?>" type="checkbox"  data-toggle="toggle" data-on="Cho phép được bảo vệ" data-off="Không được bảo vệ" />
												  <?php if ($item->filebaocao == "") {
													  echo "<span class='hidden-xs' style='color: red'> Chưa có báo cáo</span>";
													  ?>
													  <?php
													  if($item->nhom == ""){
														?>
													  <!--
													  <a href="<?php echo route('sv.getDoAnKetQua',$item->doan_chitiet_id); ?>">
													  <button type="" onclick="" class="btn">Cập nhật <br class="visible-xs">đồ án </button>
													  </a>
													  -->
													  <?php
													  }
												  }?>
														<?php
													}else{
												  ?>
												  <input class="ok" data-onstyle="success" data-width="180" data-offstyle="danger" data-url="/gv/duyet-bao-cao/<?php echo $item->doan_chitiet_id;?>" type="checkbox" checked data-toggle="toggle" data-on="Được phép  bảo vệ" data-off="Không được bảo vệ" />
											<?php
													}
											  }else{
												
												  if ($item->filebaocao != "" && $item->chophepbaove == 1){
													  ?>
													  <input class="ok" data-onstyle="success" data-width="180" data-offstyle="danger" data-url="/gv/duyet-bao-cao/<?php echo $item->doan_chitiet_id;?>" type="checkbox" data-toggle="toggle" data-on="Được phép  bảo vệ" data-off="Không được bảo vệ" />
													  
													  
													  <?php
												  }else{
													  
												  ?>
												  
												  <input <?php if (session()->get('emailkhaothi') == ""){ ?> class="ok" <?php } ?>	 data-onstyle="success" data-width="180" data-offstyle="danger" data-url="/gv/duyet-bao-cao-khong-dong-y/<?php echo $item->doan_chitiet_id;?>" type="checkbox"  data-toggle="toggle" data-on="Được phép  bảo vệ" data-off="Không được bảo vệ" />
												  <?php if ($item->filebaocao == "") {
													  echo "<span style='color: red'> Chưa<br class='visible-xs'> có <br class='visible-xs'> báo<br class='visible-xs'>  cáo</span>";
													  ?>
													  <?php
													  if($item->nhom == ""){
														  ?>
														  <!--
													  <a href="<?php echo route('sv.getDoAnKetQua',$item->doan_chitiet_id); ?>">
													  <button type="" onclick="" class="btn">Cập nhật <span class="hidden-lg"><br/></span>đồ án </button>
													  </a>
													  -->
													  <?php
													  }
												  }
												  }?>
												  <?php
											  }
											   }
											   
										}
									  ?>
									  </td>
									  <td class="hidden-xs">
									  <?php
										$time = strtotime($dssvlhp[0]->thoigiannop);
										if ($selecteddecuong){
											if (!$selectedbaocao){
													?>
													 <a href="/gv/nhap-diem-do-an/<?php echo $lophp['id'];?>?masv=<?php echo strtoupper($item->masv);?>"><button type="button" class="open btn btn-info"><i class="fa fa-comment"></i> Cho điểm<br class="visible-xs"> hướng dẫn</button></a><br/>
											  <?php
											}
									    }else{
											if ($time2 == "" && $item->filebaocao){
												?>
												<a href="/gv/nhap-diem-do-an/<?php echo $lophp['id'];?>?masv=<?php echo strtoupper($item->masv);?>"><button type="button" class="open btn btn-info"><i class="fa fa-comment"></i> Cho điểm<br class="visible-xs"> hướng dẫn</button></a><br/>
												<?php
											}
										}
											  ?>
											  <!--
											  <br/>
											  <button type="" onclick="" class="btn btn-danger">Không được Bảo vệ</button>
											  <br/>
											  <button type="" onclick="" class="btn btn-warning">Cho điểm hướng dẫn</button>
											  -->
											  
											  
											<textarea id="note_<?php echo $item->doan_chitiet_id;?>" onchange="updateNote('<?php echo $item->doan_chitiet_id;?>')" placeholder="Ghi chú trong quá trình hướng dẫn sinh viên" name="ghichu"><?php echo $item->ghichu;?></textarea>
											
									  </td>
							  </tr>
							 @endforeach
							 

						  </tbody>
						</table>
					</div>
            </div>
        </div></div>
		
		<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
		<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
		<script>
		  $(document).ready(function() {
			
			  
			$('.toggle').click(function() {
				url = $(this).find("input").data('url');
				if (url == "") return;
				$("#loading").show();
				$.ajax({
					type: "GET",
					url: url,
					success: function (data) {
						location.reload();
						$("#loading").hide();
					}
				});
			})
		  })
		</script>
		<script>
		
		function updateNote(id){
			 $("#loading").show();
			
			

				var url = "{{ url('save_note_gvhd') }}";
				var token = '{{ csrf_token() }}';
				var note = $.trim($("#note_"+id).val());
				

				//var a = parseFloat(document.getElementById('diem-hoc-phan').value);

				$.post(url, {
					note: note,
					id: id,
					_token: token
				}, function (data) {
					
					 $("#loading").hide();
				});
			

		}
					sortTable()
					
					
					</script>
					<style>
					@media only screen and (max-width: 600px) {
						.ui-dialog-content {width: 100% !important;}
						.color-box {padding:0px !important}
						.x_title h2 {margin: 5px 0 6px 10px;}
						table {    margin-left: 20px !important;}
						svg, textarea {display: none !important}
						
						.ui-widget.ui-widget-content {
							width: 100% !important;
							padding: 0px !important;
							margin: 0px !important;
							left: 0px !important;						
						}
						.ui-dialog-buttonset {font-size:11px !important}
						textarea {display:block !important}
					</style>
        <!-- /top tiles -->
    </div>
	<img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
    <!-- /page content -->
    
@stop
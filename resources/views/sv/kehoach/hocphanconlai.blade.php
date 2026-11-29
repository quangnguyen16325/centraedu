@extends('sv.sv_master')
@section('content')
    
	
	<?php
	
	
	
	
	
	//echo $nganh_id."<br/>";
	//fvdd($khoahoc_id);
	
	$khung = DB::select("SELECT * FROM table_khungchuongtrinh WHERE id_khoahoc = ? AND id_nganh = ?", [$khoahoc_id, $nganh_id]);
	
	
	if( $khung == null || count($khung) == 0) {
		echo "<div class='alert alert-warning'><strong>Thông báo:</strong> Chưa có dữ liệu khung chương trình đào tạo cho ngành/khóa học của bạn.</div>";
		return;
	}
	$temp = DB::select("SELECT * FROM table_khungchuongtrinh_hocphan WHERE id_khung = ? ORDER by hocky", [$khung[0]->id]);
	
	
	$hocphan_full = json_decode(\App\Helpers\CacheHelper::getRaw('config/hp_full.json'));
	
	foreach ($temp as $t){
		foreach ($hocphan_full as $hp){
			if ($hp->id == $t->id_hocphan){
				$t->tenhocphan = $hp->tenhocphan;
				$t->soTC = $hp->soTC;
				continue;
			}
		}
	}
	//KET QUA HOC TAP
	
	$ketqua = DB::select("select * FROM table_svlophocphan WHERE masv = ?", [$ttSv['masv']]);
	
	
	?>
	<button style="display:none" data-toggle="modal" data-target="#myChoice" type="button" class="btnView btn-light">Xem</button>
	
	<div class="col-md-8 col-sm-8 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Lộ trình học của Chương trình <?php echo $khung[0]->tenkhungchuongtrinh;?>

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p></p>

                    <div class="table-responsive" style="height:750px;">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                            <tr class="headings">
                                <th class="column-title"># </th>
                                <th class="column-title">Tên học phần</th>
                                <th class="column-title">Học kỳ</th>
                                <th class="column-title">Học phần bắt buộc</th>
                                <th class="column-title">Số TC</th>
                                <th class="column-title">Tình trạng</th>
                                
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1; $tongtinchi = 0;?>
							
                            @foreach($temp as $item)
							<?php
							$diemd = false;
							$diemf = false;
							$dahoc = false;
							$moncaithien = false;
							$hp_hoccaithien = array();
							$id_hocphan_thaythe = 0;
							if (!isset($item->tenhocphan)) $item->tenhocphan = "";
							if (!isset($item->soTC)) $item->soTC = "";
							if ($item->tenhocphan == "") continue;
							?>
                                <tr style="<?php
								if ($item->hocky % 2 == 0) echo "background: #DDD";
								?>" class="pointer">
                                    <td align="center" class=" ">{!! $stt++ !!}</td>
                                    
                                    
                                    <td class=" ">{!! $item->tenhocphan !!}</td>
                                    <td class=" ">{!! $item->hocky !!}</td>
                                    <td class=" "><?php
									echo $item->tuchon == 0 ? "<input disabled checked class='form-check-input' type='checkbox' value=''>" : "<code>HP Tự chọn</code>"; ?></td>
									
                                    <td class=" "><b><code>{!! $item->soTC !!}</code></b></td>
                                    
									<td><?php
									foreach ($ketqua as $kq){
										if ($kq->hocphan_id == $item->id_hocphan){
											if ($kq->diemchu == "D") {
												$diemd = true;
												
												
											}
											if ($kq->diemchu == "F") {
												$diemf = true;
												// TIM CAC HP THAY THE
												foreach ($temp as $ttt){
													if ($ttt->id_hocphan == $item->id_hocphan){
														$id_hocphan_thaythe = $ttt->id_hocphan_thaythe;
														$hp_hoccaithien = array();
														$id_hocphan_thaythe = null;
														foreach ($hocphan_full as $hp){
															if ($hp->id == $id_hocphan_thaythe){
																$moncaithien = true;
																$hp_hoccaithien[] = $hp->tenhocphan;
																$hp_hoccaithien[] = $hp->soTC;
																continue 2;
															}
														}
													}
												}
											}
											
											if ($kq->diemt10 != ""){
												$dahoc = true;
												echo $kq->diemt4 ? "Điểm T4:&nbsp;&nbsp;&nbsp;<code>".$kq->diemt4 ."</code><br/>" : "";
												echo "Điểm chữ: <code>".$kq->diemchu."</code><br/>";
											}
										}
									}
									$bonus = $item->tuchon == 0 ? "" : "";
									if (!$dahoc) echo "<button class='btn btn-warning'>".$bonus."Chưa học</button>";
									?></td>
                                </tr>
								<?php
								if ($moncaithien == true && $id_hocphan_thaythe != null){
									?>
									<tr>
										<td></td>
										<td><?php echo $hp_hoccaithien[0];?> <i>(Cải thiện)</i></td>
										
										<td></td>
										<td></td>
										<td><b><code><?php echo $hp_hoccaithien[1];?></code></b></td>
										
										
										<td>
										<?php
										
											$kqq = DB::select("select diemt4, diemchu FROM table_svlophocphan WHERE masv = ? AND hocphan_id = ? ORDER BY diemt4 DESC", [$ttSv['masv'], $id_hocphan_thaythe]);
											if ($kqq != null){
												echo $kqq[0]->diemt4 ? "Điểm T4:&nbsp;&nbsp;&nbsp;<code>".$kqq[0]->diemt4 ."</code><br/>" : "";
												echo "Điểm chữ: <code>".$kqq[0]->diemchu."</code><br/>";
											}
										?>
										</td>
									</tr>
									
									<?php
								}
								?>
                            @endforeach
								
                            </tbody>
                        </table>
						</div>
                </div>
						<table class="table table-striped jambo_table bulk_action">
						<tr style="background: yellow">
									<td></td>
									<td colspan="3"><B>Tổng tín chỉ cần hoàn thành</b></td>
									<td><code><?php echo $khung[0]->soTCTCbatbuoc;?> TC</code></td>
									<td>
									
									</td>
									
								</tr>
						<tr style="background: yellow">
									<td></td>
									<?php
							$tinchi = DB::select("SELECT sotc_tuchon, sotc_batbuoc FROM table_khungchuongtrinh_khoiluongkienthuc_chitiet WHERE id_khung = ?", [$khung[0]->id]);
							$tcbb = 0;
							$tctc = 0;
							foreach ($tinchi as $tc){
								if ($tc->sotc_batbuoc != "") $tcbb+=$tc->sotc_batbuoc;
								if ($tc->sotc_tuchon != "") $tctc+=$tc->sotc_tuchon;
							}
							
							?>
                            <td>Số TC bắt buộc: <strong><?php echo $tcbb;?></strong></td>
                            <td>Số TC tự chọn: <strong><?php echo $tctc;?></strong></td>
									
									<td>
									
									</td>
									<td></td>
									
									<td></td>
									
								</tr>
                            </tbody>
                        </table>
                    
            </div>
        </div>
		
		<?php
		if ($dot != null){
			?>
		<div class="col-md-4 col-sm-4 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách học phần tổ chức theo đúng kế hoạch đào tạo<br/> học kỳ 1 - năm học 2022-2023</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p></p>
					<?php
						$time_bd = strtotime($dot[0]->thoigianbatdau);
						
						if (time() > $time_bd){
							echo "Đã bắt đầu quá trình đăng ký, SV theo dõi <b>Đăng ký tín chỉ</b> -> <b>Phân luồng đăng ký</b>";
						}else{
						
						?>
					<table>
						<tr>
						<td width="50%">B1. Đăng ký theo nhóm: &nbsp;<span class="fa fa-fw fa-calendar"></span><b><?php 
							$createdAt = Carbon::parse($dot[0]->thoigianbatdau);
							$createdEnd = Carbon::parse($dot[0]->thoigianketthuc);
						
							?>
						
							<?php
							echo $createdAt->format('H:i d/m/Y'); ?> - <?php echo $createdEnd->format('H:i d/m/Y'); ?></b>
						
					<br/>
					
					B2. Đăng ký toàn trường:  <span class="fa fa-fw fa-calendar"></span><b> <?php 
							$createdAt = Carbon::parse($dot[0]->thoigiantoantruongbatdau);
							echo $createdAt->format('H:i d/m/Y');
							$createdAt = Carbon::parse($dot[0]->thoigiantoantruongketthuc);
							echo " - ".$createdAt->format('H:i d/m/Y');
							?>		
							<br/></b>
					B3. Hiệu chỉnh đăng ký: &nbsp; <span class="fa fa-fw fa-calendar"></span><b> <?php 
							$createdAt = Carbon::parse($dot[0]->thoigianhieuchinhbatdau);
							echo $createdAt->format('H:i d/m/Y');
							$createdAt = Carbon::parse($dot[0]->thoigianhieuchinhketthuc);
							echo " - ".$createdAt->format('H:i d/m/Y');
							?>		
						</td>
						</tr>
					</table>
					<br/>
					<i>Các đợt đăng ký khối lượng học tập, SV thường xuyên chú ý thông báo từ Phòng Đào tạo để có kết hoạch đăng ký hợp lý</i>
							<br/>
							<br/>
							
							<h2>Bước 1. Đăng ký theo nhóm TKB</h2>
							<div class="table-responsive">
							<?php
							if ($nhom != null && count($nhom) > 0){
								foreach ($nhom as $n){
								?>
								<input class="form-check-input" type="radio" name="nhom" id="nhom<?php echo $n;?>" value="<?php echo $n;?>">  <label class="form-check-label" for="nhom<?php echo $n;?>">Nhóm <?php echo $n;?></label></input>&nbsp;
								<?php
								}
							}
							?>
												
							<br/>
							<button disabled class="btnNhom  btn-lg btn-success">Chọn nhóm</button><br/>
							
							
				
				<div class="modal fade" id="myChoice" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				  <div class="modal-dialog" style="width:70%" role="document">
					<div class="modal-content">
					  <div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">DANH SÁCH CÁC LỚP HỌC PHẦN</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						  <span aria-hidden="true">&times;</span>
						</button>
					  </div>
						
					  <div class="modal-body">
					   
					  </div>
					
					  
					</div>
				  </div>
				</div>
							
						</div>
						
						<h2><span class="fa fa-fw fa-th-list"></span> B2. Chọn đăng ký các học phần chọn riêng lẻ</h2>
						<table class="table table-striped jambo_table bulk_action">
							<thead>
							<tr>
								<th style="width: 40px;">STT</th>
								<th class="hidden-xs" style="width: 10%;">Mã học phần</th>
								<th width="50%">Tên học phần</th>
								<th style="text-align:center;width: 10%;">Số tín chỉ</th>
								<th style="text-align:center">Xem chi tiết các lớp học phần</th>
								
							</tr>
							</thead>
							<tbody>
								<?php
									$i=0;
									
									if ($nhomchung != null && count($nhomchung) > 0){
									foreach($nhomchung as $c){
										
										$cochua = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? ", [$ttSv['masv'], $c->id]);
										?>
										<tr>
											<td><?php echo ++$i;?></td>
											<td class="hidden-xs" ><?php echo $c->mahocphan;?></td>
											<td><?php echo $c->tenhocphan;?></td>
											<td align="center"><?php echo $c->soTC;?></td>
											<td align="center">
											<?php
											if (count($cochua) == 0){
											?>
											<button data-id="<?php echo $c->id;?>" class="xem btn btn-success">Xem</button>
											<?php } ?>
											</td>
											
										</tr>
										<?php
									}
									}
								?>
							</tbody>
						</table>
						
					
						
						<hr/>
						<h2><span class="fa fa-fw fa-th-list"></span> B3. Chọn đăng ký học phần tự chọn</h2>
						<?php
						
						if ($nhomtuchon){
						?>
						<table class="table table-striped jambo_table bulk_action">
							<thead>
							<tr>
								<th style="width: 40px;">STT</th>
								<th class="hidden-xs" style="width: 10%;">Mã học phần</th>
								<th width="50%">Tên học phần</th>
								<th style="text-align:center;width: 10%;">Số tín chỉ</th>
								<th style="text-align:center">Xem chi tiết các lớp học phần</th>
								
							</tr>
							</thead>
							<tbody>
								<?php
									$i=0;
									
									if (count($nhomtuchon) > 0){
									foreach($nhomtuchon as $c){
										
										//MON TIENG ANH CO TRONG MIEN HOC PHI
										if ($c->id == 12 || $c->id == 22 || $c->id == 37){
											//@ NEU CO TRONG DATABASE
											$ta = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? AND namhoc = 0 AND hocky = 0", [$ttSv['masv'], $c->id]);
											
										}
										
										$cochua = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? ", [$ttSv['masv'], $c->id]);
										?>
										<tr>
											<td><?php echo ++$i;?></td>
											<td class="hidden-xs" ><?php echo $c->mahocphan;?></td>
											<td><?php echo $c->tenhocphan;?></td>
											<td align="center"><?php echo $c->soTC;?></td>
											<td align="center">
											<?php
											if (count($cochua) == 0){
											?>
											<button data-id="<?php echo $c->id;?>" class="xem btn btn-success">Xem</button>
											<?php } ?>
											</td>
											
										</tr>
										<?php
									}
									}
								?>
							</tbody>
						</table>
						<?php } ?>
						
							<h2><span class="fa fa-fw fa-th-list"></span> B4. Đăng ký toàn trường</h2>
							
						<div class="table-responsive">
							<table class="table table-striped jambo_table bulk_action">
								<thead>
								<tr class="headings">
									<th class="column-title">STT</th>
									<th class="column-title">Mã học phần</th>
									<th class="column-title">Tên học phần</th>
									<th class="column-title">Số tín chỉ</th>
									<th class="column-title">Xem chi tiết các lớp học phần</th>
								</tr>
								</thead>

								<tbody>
								<?php
									$i=0;
									$dachon = false;

									if (count($nhomtoantruong) > 0){
										
										foreach($nhomtoantruong as $c){
										
										$cochua = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? ", [$ttSv['masv'], $c->id]);
										?>
										<tr>
											<td><?php echo ++$i;?></td>
											<td class="hidden-xs" ><?php echo $c->mahocphan;?></td>
											<td><?php echo $c->tenhocphan;?></td>
											<td align="center"><?php echo $c->soTC;?></td>
											<td align="center">
											<?php
											
										
											if (count($cochua) == 0){

											?>
											<button data-id="<?php echo $c->id;?>" class="xem btn btn-success">Xem</button>
											<?php }
										
											?>
											</td>
											
										</tr>
										<?php
									}
									}
								?>
							</tbody>
							</table>
						<?php } ?>
						</div>
						
				</div>
			</div>
		</div>
		<?php } ?>
        
<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
			(function ($) {
	
			$("input:radio").click(function () {
				$(".btnNhom").attr("disabled", null);
			});

			 $('.btnNhom').click(function () {
				 
				  event.preventDefault();
				  this.blur(); 
				  
				  $(".modal-body").html("<div style='text-align:center'><img align='center' src='<?php echo env('CDN_URL');?>/images/popup/loading.gif' style='width:64px;z-index:1000;margin-left:50%' /></div>");
				  nhom = $('input[name=nhom]:checked').val();
				  $.get("/sv/chon?id="+nhom, function(html) {
				
					  $(".modal-body").html(html);
					  $(".btnView").click();
					  
				  });
			}); 
			 $('.xem').click(function () {
				event.preventDefault();
				this.blur(); 
				$(".modal-body").html("<img src='<?php echo env('CDN_URL');?>/images/popup/loading.gif' style='width:64px;z-index:1000;margin-left:50%' />");
				idhocphan = $(this).data("id");
				$(".btnView").click();
				$.get("/sv/xem-chi-tiet?id="+idhocphan, function(html) {
				  $(".modal-body").html(html);
				  
			  });
				 
		});
		})(jQuery);
		</script>
<style>
.ui-dialog {min-width: 700px }
@media (max-width: 768px){
	.modal-body {padding:1px !important; overflow: scroll;}
	.modal-dialog {
		width: 100% !important;
		margin: 30px auto;
	}
}
</style>


<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
	
		
				
@stop
@extends('sv.sv_master')
@section('content')
    
	
	<?php
	
	
	
	
	
	//echo $nganh_id."<br/>";
	//fvdd($khoahoc_id);
	
	$khung = DB::select("SELECT * FROM table_khungchuongtrinh WHERE id_khoahoc = ? AND id_nganh = ?", [$khoahoc_id, $nganh_id]);
	
	
	if( $khung == null) die("!");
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
	
	
	<div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Tiến độ học của Chương trình <?php echo $khung[0]->tenkhungchuongtrinh;?>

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
                            <?php $stt=1; $tongtinchi = 0; $chitichluy = 0;?>
							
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
											}else{
												$chitichluy+=$hp->soTC;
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
									<td><B>Tổng tín chỉ cần hoàn thành</b></td>
									<td><code><?php echo $khung[0]->soTCTCbatbuoc;?> TC</code></td>
									<td>
									Đã tích lũy
									</td>
									<td><?php echo $chitichluy;?></td>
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
		
		
		<div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Kết quả học tập</h2>
                    <div class="clearfix"></div>
                </div>
                	<div class="x_content">
                    <p></p>

                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                            <tr class="headings">
                                <th class="column-title"># </th>
                                <th class="column-title">Học kỳ</th>
                                <th class="column-title">Số TC-ĐK</th>
                                <th class="column-title">Số TC-ĐK Mới</th>
                                <th class="column-title">Điểm 4</th>
                                <th class="column-title">Điểm 10</th>
                                <th class="column-title">Điểm HB</th>
                                <th class="column-title">TC TL HK</th>
                                <th class="column-title">Xếp loại</th>
                                <th class="column-title">Điểm 4 TL</th>
                                <th class="column-title">Điểm 10 TL</th>
                                <th class="column-title">TC Tích lũy</th>
                                <th class="bulk-actions" colspan="7">
                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                                </th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php 
							$stt=1; 
							$hocvu = \App\Entity\Hocvu::select('masv','namhoc','hocky','sotcDK','soTCMoi','diemTB4','diemTB10','diemHB','soTCTLhocki','diemTL4','diemTL10','soTCTL','xeploai')->where('masv',$ttSv['masv'])
							->orderBy('namhoc')->orderBy('hocky')->get()->toArray();
							$namhoc = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhoc.json'));
							if ($hocvu == null){
							?>
							<tr>
								<td colspan="13" align="center">Hiện tại chưa có kết quả học vụ</td>
							</tr>
							<?php
							}
							?>
                            @foreach($hocvu as $item)
                                <tr class="even pointer">
                                    <td align="center" class=" ">{!! $stt++ !!}</td>
                                    <?php 
										$nam_bd_kt = "";
										foreach ($namhoc as $nnn){
											if ($nnn->id == $item['namhoc']){
												$nam_bd_kt = $nnn->nambatdau ." - ".$nnn->namketthuc;
												break;
											}
										}
									?>
                                    <td class=" ">HK {!! $item['hocky'] !!}, {!! $nam_bd_kt !!}</td>
                                    <td class=" ">{!! $item['sotcDK'] !!}</td>
                                    <td class=" ">{!! $item['soTCMoi'] !!}</td>
                                    <td class=" "><b><code>{!! $item['diemTB4'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTB10'] !!}</td>
                                    <td class=" ">{!! $item['diemHB'] !!}</td>
                                    <td class=" ">{!! $item['soTCTLhocki'] !!}</td>
                                    <td class=" "><b><code>{!! $item['xeploai'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTL4'] !!}</td>
                                    <td class=" ">{!! $item['diemTL10'] !!}</td>
                                    <td class=" ">{!! $item['soTCTL'] !!}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                
						
				</div>
			</div>
			
			 <div class="x_panel">
                <div class="x_title">
                    <h2>Tiến độ học tập</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
					<div class="progress blue">
					 <span class="progress-left">
									   <span class="progress-bar"></span>
					 </span>
					 <span class="progress-right">
									   <span class="progress-bar"></span>
					 </span>
					 <div class="progress-value">
				
									<?php
									$phantram = round($chitichluy/$khung[0]->soTCTCbatbuoc, 4)*100;
									echo $phantram;
									?>
					 </div>
				   </div>
					<style>
					.progress {
					  width: 150px;
					  height: 150px !important;
					  float: left; 
					  line-height: 150px;
					  background: none;
					  margin: 20px;
					  box-shadow: none;
					  position: relative;
					}
					.progress:after {
					  content: "";
					  width: 100%;
					  height: 100%;
					  border-radius: 50%;
					  border: 12px solid #fff;
					  position: absolute;
					  top: 0;
					  left: 0;
					}
					.progress>span {
					  width: 50%;
					  height: 100%;
					  overflow: hidden;
					  position: absolute;
					  top: 0;
					  z-index: 1;
					}
					.progress .progress-left {
					  left: 0;
					}
					.progress .progress-bar {
					  width: 100%;
					  height: 100%;
					  background: none;
					  border-width: 12px;
					  border-style: solid;
					  position: absolute;
					  top: 0;
					}
					.progress .progress-left .progress-bar {
					  left: 100%;
					  border-top-right-radius: 80px;
					  border-bottom-right-radius: 80px;
					  border-left: 0;
					  -webkit-transform-origin: center left;
					  transform-origin: center left;
					}
					.progress .progress-right {
					  right: 0;
					}
					.progress .progress-right .progress-bar {
					  left: -100%;
					  border-top-left-radius: 80px;
					  border-bottom-left-radius: 80px;
					  border-right: 0;
					  -webkit-transform-origin: center right;
					  transform-origin: center right;
					  animation: loading-1 1.8s linear forwards;
					}
					.progress .progress-value {
					  width: 90%;
					  height: 90%;
					  border-radius: 50%;
					  background: #000;
					  font-size: 24px;
					  color: #fff;
					  line-height: 135px;
					  text-align: center;
					  position: absolute;
					  top: 5%;
					  left: 5%;
					}
					.progress.blue .progress-bar {
					  border-color: #049dff;
					}
					.progress.blue .progress-left .progress-bar {
					  animation: loading-2 1.5s linear forwards 1.8s;
					}
					.progress.yellow .progress-bar {
					  border-color: #fdba04;
					}
					.progress.yellow .progress-right .progress-bar {
					  animation: loading-3 1.8s linear forwards;
					}
					.progress.yellow .progress-left .progress-bar {
					  animation: none;
					}
					@keyframes loading-1 {
					  0% {
						-webkit-transform: rotate(0deg);
						transform: rotate(0deg);
					  }
					  100% {
						-webkit-transform: rotate(180deg);
						transform: rotate(180deg);
					  }
					}
					@keyframes loading-2 {
					  0% {
						-webkit-transform: rotate(0deg);
						transform: rotate(0deg);
					  }
					  100% {
						-webkit-transform: rotate(144deg);
						transform: rotate(144deg);
					  }
					}
					@keyframes loading-3 {
					  0% {
						-webkit-transform: rotate(0deg);
						transform: rotate(0deg);
					  }
					  100% {
						-webkit-transform: rotate(135deg);
						transform: rotate(135deg);
					  }
					}
					</style>
						
				</div>
			</div>
		</div>
		
        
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
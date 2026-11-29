@extends('dbcl.master')
@section('content')

  <?php
  $namhoc2 = DB::select("SELECT batdau, ketthuc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdau;
  $tuanketthuc2 = $namhoc2[0]->ketthuc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $ngayketthuc2 = strtotime($tuanketthuc2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  $tuanhientai2 = $tuanhientai;
  
   
  if (isset($_GET['tuan'])){
	  $tuanhientai = $_GET['tuan'];
  }
  
  $weekday = date("l");
	$weekday = strtolower($weekday);
	switch($weekday) {
		case 'monday':
			$weekday = 'Hai';
			$css = 1;
			break;
		case 'tuesday':
			$weekday = 'Ba';
			$css = 2;
			break;
		case 'wednesday':
			$weekday = 'Tư';
			$css = 3;
			break;
		case 'thursday':
			$weekday = 'Năm';
			$css = 4;
			break;
		case 'friday':
			$weekday = 'Sáu';
			$css = 5;
			break;
		case 'saturday':
			$weekday = 'Bảy';
			$css = 6;
			break;
		default:
			$weekday = 'Chủ nhật';
			$css = 7;
			break;
	}
  ?>

    <!-- page content -->
	<style>
	.color {background: #CCC; vertical-align: middle !important; text-align:center; padding: .75em;  padding: var(--space-sm);
	
-webkit-box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);
-moz-box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);
box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);color: #FFF;  
}



.backgroundH {background: #f8ffdc}
th, td { 
                padding: 20px; 
                background-color:none; 
				
    vertical-align: middle !important;
            } 
table>tr:hover, table>tr>td:hover {
	background: none;
}
	.table>thead>tr>th {
    vertical-align: middle;
	}
	</style>
	
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
						<button class="btn btn-success" id="hienthidt">Phòng Đào tạo</button>
						<button class="btn btn-success" id="hienthitchc">Phòng Tổ chức Hành chính</button>
						<button class="btn btn-success" id="hienthicsvc">Phòng Cơ sở vật chất</button>
						<button class="btn btn-success" id="hienthictsv">Phòng Công tác sinh viên</button>
						<button class="btn btn-success" id="hienthittpc">Phòng Thanh tra Pháp Chế</button>
						<button class="btn btn-success" id="hienthikt">Phòng Khảo thí & ĐBCL</button>
						<button class="btn btn-success" id="hienthiqlkh">Phòng QL Khoa học & HTQT</button>
						<button class="btn btn-success" id="hienthidtn">Đoàn Thanh niên</button>
						<button class="btn btn-success" id="hienthikhoa">Khoa</button>
						
						<button class="btn btn-primary" style="float:right" id="an_mc">Ẩn MC chưa có</button>
				 <div class="clearfix"></div>
                </div>
				<script>
				
				$(document).ready(function () {
					
					
					$('#an_mc').click(function () {
						$(".mc_thieu").parent().parent().parent().parent().parent().hide();
						
					});

						
					$('#hienthidt').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("DT") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});

						
						
					});
					$('#hienthitchc').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("TCHC") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthicsvc').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("CSVC") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthictsv').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("CTSV") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthittpc').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("TTPC") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthikt').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("KT") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthiqlkh').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("QLKH") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthidtn').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("DTN") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
					$('#hienthikhoa').click(function () {
						$(".an").hide();
						
						$( ".hien" ).each(function() {
						  show = $(this).data("id");
						  if (show != ""){
							  if (show.indexOf("KHOA") != -1){
								  $(this).parent().parent().parent().parent().show();
							  }
						  }
						});
					});
				});
				</script>
				
			</div>
			
			<div class="row">
				
				<br/>
				<center>
				<b>
				ĐÁNH GIÁ CHẤT LƯỢNG<br/>
CHƯƠNG TRÌNH ĐÀO TẠO NGÀNH <style="color: #008000">QUẢN TRỊ KINH DOANH</style><br/>
<i>Theo Thông tư số 04/2016/TT-BGDĐT ngày 14/3/2016 của Bộ trưởng Bộ Giáo dục và Đào tạo ban hành Quy định về <br/>
tiêu chuẩn đánh giá chất lượng chương trình đào tạo các trình độ của giáo dục đại học </i>
				</b><br/>
				<i>
				
				</i>
				</center>
				<style>
				table td, table td * {
					vertical-align: top !important;
				}
				</style>
				<table  id="datatable-fixed-header" class="table table-striped table-bordered">
				  <thead>
				  <tr>
					<th width="15%">Tiêu chuẩn/<br/>Tiêu chí</th>
					<th width="15%" >Yêu cầu của tiêu chí 	</th>
					<th width="20%" >Mốc chuẩn tham chiếu để đánh giá tiêu chí đạt mức 4	</th>
					
					<th width="40%">
					<div class="row">
						<div class="col-md-7">
						Gợi ý nguồn minh chứng
						</div>
						<div class="col-md-2">
						Nơi ban hành
						</div>
						<div class="col-md-1">
						Mã
						</div>
						<div class="col-md-1">
						Minh chứng
						</div>
					</div>
</th>
				  </tr>
				  </thead>

				  <tbody>
					<?php
					$tieuchuan = DB::select("SELECT * FROM table_kiemdinh_tieuchuan ORDER BY `Index`");
					if (count($tieuchuan) > 0){
						foreach($tieuchuan as $tc){
					?>
					<tr>
						<td style="background: #CCC" colspan="6"><?php echo $tc->TenTieuChuan;?></td>
						
					</tr>
						<?php
						$tieuchi = DB::select("SELECT * FROM table_kiemdinh_tieuchi WHERE TieuChuanID = ".$tc->TieuChuanID." ORDER BY `Index`");
						foreach($tieuchi as $tcc){
							?>
							<tr class="an">
								<td>
									<i><b><?php echo $tc->Index." ".$tcc->Index;?>.</b></i> <?php echo $tcc->TenTieuChi;?>
								</td>
								<td>
								<?php 
								$tcc->YeuCau = str_replace("2.", "<br/>2.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("3.", "<br/>3.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("4.", "<br/>4.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("5.", "<br/>5.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("6.", "<br/>6.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("7.", "<br/>7.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("8.", "<br/>8.",$tcc->YeuCau);
								$tcc->YeuCau = str_replace("9.", "<br/>9.",$tcc->YeuCau);
								echo $tcc->YeuCau;?>
								</td>
								<td>
								<?php 
								$tcc->MocChuan = str_replace("10.", "<br/>10.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("2.", "<br/>2.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("3.", "<br/>3.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("4.", "<br/>4.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("5.", "<br/>5.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("6.", "<br/>6.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("7.", "<br/>7.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("8.", "<br/>8.",$tcc->MocChuan);
								$tcc->MocChuan = str_replace("9.", "<br/>9.",$tcc->MocChuan);
								echo $tcc->MocChuan;?>
								</td>
								<td>
								<?php 
									$minhchung = DB::select("SELECT * FROM table_kiemdinh_minhchung WHERE TieuChiID = ".$tcc->TieuChiID);
									foreach($minhchung as $mc){
										?>
										<div class="row">
											<div class="col-md-7">
											<?php
											echo $mc->NguonMinhChung;
											?>
											</div>
											
											<div class="col-md-2">
											<?php
											if ($mc->NoiBanHanh == ""){
												echo "<span onclick=\"update('".$mc->MinhChungID."')\" style='color: red'>Chưa có</span>";
											}
											echo "<div onclick=\"update('".$mc->MinhChungID."')\" class='hien' data-id='".$mc->NoiBanHanh."'>".$mc->NoiBanHanh."</div>";
											?>
											</div>
											<div class="col-md-1">
											&nbsp;
											</div>
											<div class="col-md-1">
											<?php
											$minhchungchitiet = DB::select("SELECT * FROM table_kiemdinh_minhchung_chitiet WHERE MinhChungID = ".$mc->MinhChungID);
											if (count($minhchungchitiet) > 0){
											}else{
												?>
												<a onclick="alert('Bạn chưa đủ thẩm quyền'); return false;" href="/dbcl/update/<?php echo $mc->MinhChungID;?>"><button class="mc_thieu btn btn-danger">Thiếu</button></a>
												<?php
											}
											?>
											</div>
											

										</div>
										<hr style="margin: 5px 0px;padding: 0px;background: #CCC;height: 2px;"/>
										<?php
										
									}
								?>
								
								</td>
								
							</tr>
							<?php
						}
						?>
						
					<?php
						}
					}
					?>
				  
				  </tbody>
				</table>
			</div>
		</div>
	<script>
	function update(id){
		 $("#loading").show();
	
	

		var url = "/save_noi_ban_hanh";
		var token = '{{ csrf_token() }}';
		var NoiBanHanh = prompt("Nhập tên Phòng Ban Hành:\n(TCHC, DT, CTSV, TCHC, CSVC,..)");
	
		$.get(url, {
			NoiBanHanh: NoiBanHanh,
			MinhChungID: id,
			_token: token
		}, function (data) {
			
			 $("#loading").hide();
			 document.location.reload();
		});
	

	}
	</script>

<img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
        <!-- /top tiles -->

    <!-- /page content -->
@stop
@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
  <script type="text/javascript">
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

		$( document ).ready(function() {
			SummerizeTable(".hientai");
		});
		</script>
  <?php
  if ($tongtc > 0 && $tongtc < 14){
	  ?>
	  <button style="display:none" data-toggle="modal" data-target="#btn" type="button" class="btnAlert btn-light">Xem</button>
	  <div class="modal fade" id="btn" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" style="width:70%" role="document">
			<div class="modal-content">
			  <div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">DANH SÁCH CÁC LỚP HỌC PHẦN CHỌN NHÓM</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
			  <div class="modal-body">
				<div class="alert alert-danger">
				  <strong>Cảnh báo!</strong> Bạn chưa đăng ký đủ số TC cần thiết của học kỳ (14TC)<br/>Vui lòng <b>"Chọn đăng ký các lớp học phần theo nhóm"</b> hoặc <b>"đăng ký các học phần chọn riêng lẻ"</b>.
				</div>
			  </div>
			
			  
			</div>
		  </div>
		</div>
		<script type="text/javascript">
		

		$( document ).ready(function() {
			$(".btnAlert").click();
		});
		</script>
	  <?php
  }
  ?>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
       
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        
		
	<div class="Khaosat">
        
        <table  class="table table-striped jambo_table bulk_action">
            <tr>
			
                <td>Đăng ký khối lượng học tập Học kỳ 2 - Năm học: 2021-2022</td>
                <td width="50%">Đăng ký theo nhóm: &nbsp;<span class="fa fa-fw fa-calendar"></span><b><?php 
		$createdAt = Carbon::parse($dot->thoigianbatdau);
		$createdEnd = Carbon::parse($dot->thoigianketthuc);
	
		?>
	
		<?php
		echo $createdAt->format('H:i d/m/Y'); ?> - <?php echo $createdEnd->format('H:i d/m/Y'); ?></b>
	
<br/>
Đăng ký toàn trường:  <span class="fa fa-fw fa-calendar"></span><b> <?php 
		$createdAt = Carbon::parse($dot->thoigiantoantruongbatdau);
		echo $createdAt->format('H:i d/m/Y');
		$createdAt = Carbon::parse($dot->thoigiantoantruongketthuc);
		echo " - ".$createdAt->format('H:i d/m/Y');
		?>		
		<br/></b>
Hiệu chỉnh đăng ký: &nbsp; <span class="fa fa-fw fa-calendar"></span><b> <?php 
		$createdAt = Carbon::parse($dot->thoigianhieuchinhbatdau);
		echo $createdAt->format('H:i d/m/Y');
		$createdAt = Carbon::parse($dot->thoigianhieuchinhketthuc);
		echo " - ".$createdAt->format('H:i d/m/Y');
		?>		
		</td>
		<td>Số TC ĐK tối thiểu: <b>14TC</b>. Số TC ĐK tối đa: <b>25TC</b>.<br/>Bạn đã đăng ký <b style="color: <?php echo $tongtc < 14 ? "red" : "#008000";?>"><?php echo $tongtc;?>TC</b> <?php echo $tien;?></td>
            </tr>
           
             
            
        </table>
		<button style="display:none" data-toggle="modal" data-target="#myChoice" type="button" class="btnView btn-light">Xem</button>
		<h2><span class="fa fa-fw fa-th-list"></span> Các lớp học phần đã đăng ký thành công</h2>
		
		<?php if ($dadangky == null){?>
		<center>Hiện nay bạn chưa đăng ký học phần nào cả !  </center>
		
		
			<?php
		}else{
			?>
			<table style="background: #FFF" class="hientai table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th class="hidden-xs" >Mã học phần</th>
				<th >Tên học phần</th>
				<th style="text-align:center">Số TC</th>
				
				<th style="">Giảng viên</th>
				<th style="">Thời khóa biểu</th>
				<th style="">Tuần học</th>
				<th></th>
			</tr>
			</thead>
			<tbody>
			<?php
			$i=0;
			foreach($dadangky as $item){
				
				if ($item->bid == 166) continue;
				if ($item->bid == 167) continue;
				if (!isset($item->lhp_id) && !isset($item->tenlop)) continue;
				//if (!isset($item->lhp_id)) continue;
			?>
				<tr>
					<td  style="vertical-align:middle" align="center">
					<?php 
					if ($item->lhp_id == null){
						echo ++$i;
					}else{
						echo $i;
					}
					?>
					</td>
					<td class="hidden-xs" style="vertical-align:middle"><?php echo $item->mahocphan;?></td>
					<td style="vertical-align:middle;<?php if (strpos($item->tenlop, 'Nhóm') !== false) echo " font-style:italic;";?>"><?php if (strpos($item->tenlop, 'Nhóm') !== false) echo '&nbsp;&nbsp;&nbsp;<span class="glyphicon glyphicon-menu-right"></span>';?><?php echo $item->tenlop;?></td>
					<td style="vertical-align:middle" align="center"><?php echo $item->lhp_id ? "" : $item->soTC;?></td>
					<td style="vertical-align:middle"><?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?></td>
					<td style="vertical-align:middle"><?php echo ($item->thu  == "_" || $item->thu  == "") ? "" : "T.".$item->thu;?> <?php echo $item->tiet;?> <?php 
					if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
						$item->phong = "V.".$item->phong;
						
						echo $item->phong;
					}
					?></td>
					<td style="vertical-align:middle"><?php echo $item->tuan;?></td>
					<td style="vertical-align:middle">
					<?php
					// tán (1)
					// tán (1)_
					// tán (1)_Nhóm
					//NEU LA LOP THUC HANH 
					
					if ($item->lhp_id != ""){
						//LOP LY THUYET
						if (strpos($item->tenlop, '_Nhóm 1') !== false || strpos($item->tenlop, '_Nhóm 2') !== false){
							?>
							<a onclick="return confirm('Bạn có chắc chắn muốn xóa học phần <?php echo $item->tenlop;?> không')" href="/sv/xoa-dang-ky-tung-lophp?id=<?php echo $item->bid;?>"><button class="btn btn-warning">Hủy</button></a>
							<?php
						}else{
							?>
							<a onclick="return confirm('Bạn có chắc chắn muốn xóa học phần <?php echo $item->tenlop;?> không')" href="/sv/xoa-dang-ky-tung-lophp?id=<?php echo $item->bid;?>"><button class="btn btn-warning">Hủy</button></a>
							<?php
						}
						
						//LOP THUC HANH
						
					}else{
						$cothatkhong = DB::select("SELECT id FROM table_lophocphan WHERE lhp_id = ?", [$item->aid]);
						if (count($cothatkhong) > 0){
							?>
							<a onclick="return confirm('Bạn có chắc chắn muốn xóa học phần <?php echo $item->tenlop;?> không')" href="/sv/xoa-dang-ky-tung-lophp?id=<?php echo $item->bid;?>"><button class="btn btn-warning">Hủy</button></a>
							<?php
						}else{
					?>
				
					<a onclick="return confirm('Bạn có chắc chắn muốn xóa học phần <?php echo $item->tenlop;?> không')" href="/sv/xoa-dang-ky-tung-lophp?id=<?php echo $item->bid;?>"><button class="btn btn-warning">Hủy</button>
					<?php
						}
					}
					?>
					</td>
				</tr>
			<?php
			}
		}
			?>
				<tr>
					<td colspan="3" align="right">Tổng TC</td>
					<td align="center" style="color:<?php echo $tongtc < 14 ? "red" : "#008000";?>"><?php echo $tongtc;?></td>
					<td colspan="4"></td>
				</tr>
			</tbody>
		</table>
		
		<hr/>
		<h2><span class="fa fa-fw fa-th-list"></span> B1. Chọn đăng ký các lớp học phần theo nhóm</h2>
		<center>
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
		<i>Phòng Đào tạo khuyến cáo đăng ký theo nhóm để không bị trùng lịch TKB.</i>
		</center>
		<hr/>
		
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
		
		
		<?php
		//if ($dadangky != null){
		if ($nhomchung){
		?>
		<h2><span class="fa fa-fw fa-th-list"></span> B2. Chọn đăng ký các học phần chọn riêng lẻ</h2>
		<table class="table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th class="hidden-xs" style="width: 10%;">Mã học phần</th>
				<th width="50%">Tên học phần</th>
				<th style="text-align:center;width: 10%;">Số tín chỉ</th>
				<th style="text-align:center">Xem chi tiết các lớp học phần</th>
				<th style="text-align:center">Tình trạng đã đăng ký</th>
			</tr>
			</thead>
			<tbody>
				<?php
					$i=0;
					
					if (count($nhomchung) > 0){
					foreach($nhomchung as $c){
						
						
						$cochua = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? ", [$masv, $c->id]);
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
							<td style="text-align:center">
							<?php
								
								echo count($cochua) > 0 ? "X" : "";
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

		
		
		<?php
		if ($nhomtuchon){
		?>
		<h2><span class="fa fa-fw fa-th-list"></span> B3. Chọn đăng ký học phần tự chọn <i>(tối thiểu 2 HP)</i></h2>
		<table class="table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th class="hidden-xs" style="width: 10%;">Mã học phần</th>
				<th width="50%">Tên học phần</th>
				<th style="text-align:center;width: 10%;">Số tín chỉ</th>
				<th style="text-align:center">Xem chi tiết các lớp học phần</th>
				<th style="text-align:center">Tình trạng đăng ký<span class="hidden-xs"> (đã học)</span></th>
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
							$ta = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? AND namhoc = 0 AND hocky = 0", [$masv, $c->id]);
							
						}
						
						$cochua = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? ", [$masv, $c->id]);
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
							<td style="text-align:center">
							<?php
								
								echo count($cochua) > 0 ? "X" : "";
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

<?php
		if ($nhomtoantruong){
			$time_kt = strtotime($dot->thoigiantoantruongbatdau);
			$time_bd = strtotime($dot->thoigiantoantruongbatdau);
		?>
		<h2><span class="fa fa-fw fa-th-list"></span> B4. Chọn đăng ký nhóm HP đăng ký toàn trường </h2>
		<table class="table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th class="hidden-xs" style="width: 10%;">Mã học phần</th>
				<th width="50%">Tên học phần</th>
				<th style="text-align:center;width: 10%;">Số tín chỉ</th>
				<th style="text-align:center">Xem chi tiết các lớp học phần</th>
				<th style="text-align:center">Tình trạng đăng ký<span class="hidden-xs"> (đã học)</span></th>
			</tr>
			</thead>
			<tbody>
				<?php
					$i=0;
					$dachon = false;

					if (count($nhomtoantruong) > 0){
						
						foreach($nhomtoantruong as $c){
						//MON TIENG ANH CO TRONG MIEN HOC PHI
						$ta = null;
						if ($c->id == 12 || $c->id == 22 || $c->id == 37){
							//@ NEU CO TRONG DATABASE
							$ta = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? AND namhoc = 0 AND hocky = 0", [$masv, $c->id]);
							
						}
						$cochua = DB::select("SELECT id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ? ", [$masv, $c->id]);
						?>
						<tr>
							<td><?php echo ++$i;?></td>
							<td class="hidden-xs" ><?php echo $c->mahocphan;?></td>
							<td><?php echo $c->tenhocphan;?></td>
							<td align="center"><?php echo $c->soTC;?></td>
							<td align="center">
							<?php
							
						if ((time() >= $time_bd &&  time() <= $time_kt) || session()->get("emailadmin") != ""){
							if ($ta != null || count($cochua) == 0){
							?>
							<button data-id="<?php echo $c->id;?>" class="xem btn btn-success">Xem</button>
							<?php }
						}else { 
							echo "Mở đăng ký vào: ";
							$createdAt = Carbon::parse($dot->thoigiantoantruongbatdau);
							echo $createdAt->format('H:i d/m/Y');
							$createdAt = Carbon::parse($dot->thoigiantoantruongketthuc);
							echo " - ".$createdAt->format('H:i d/m/Y');
						}
							?>
							</td>
							<td style="text-align:center">
							<?php
								if (count($cochua) > 0){
									
									echo "X";
								}else{
									echo "";
								}
								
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
		- Sinh viên căn cứ kế hoạch năm học, danh mục các học phần giảng dạy, tư vấn của Giảng viên cố vấn học tập để tiến hành đăng ký (đặc biệt là chọn các học phần tự chọn)<br/>
		- Trong trường hợp sinh viên muốn học ghép, học cải thiện, sinh viên cần chờ các thông báo tiếp theo của Phòng Đào tạo hoặc liên lạc ngay qua Fanpage <a href="https://fb.com/daotao.vku.udn.vn">Phòng Đào tạo</a> để được hỗ trợ kịp thời.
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
				  $.get("/sv/chon-nhom?id="+nhom, function(html) {
				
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
				$.get("/sv/tin-chi-xem-chi-tiet?id="+idhocphan, function(html) {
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
	
	<div id="fb-root"></div>
      <script>
        window.fbAsyncInit = function() {
          FB.init({
            xfbml            : true,
            version          : 'v8.0'
          });
        };

        (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));</script>

      <!-- Your Chat Plugin code -->
      <div class="fb-customerchat"
        attribution=setup_tool
        page_id="386727651879763"
  logged_in_greeting="Phòng Đào tạo có thể giúp gì về việc đăng ký tín chỉ cho bạn. Nếu có bất cứ vấn đề gì hãy liên lạc để Phòng giải quyết ngay"
  logged_out_greeting="Phòng Đào tạo có thể giúp gì về việc đăng ký tín chỉ cho bạn. Nếu có bất cứ vấn đề gì hãy liên lạc để Phòng giải quyết ngay">
      </div>
  <!-- /top tiles -->
<!-- /page content -->
@stop
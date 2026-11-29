    
	 <div class="modal hide fade"  id="alert" style="dislay:block"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Thông báo</h4></div>
			  <div class="modal-body"><div class="alert alert-success">
					
						  Kính gửi GV.  <?php echo $ttGv->chucvu." ".$ttGv->hodem." ".$ttGv->ten;?><br/><br/>
							Hệ thống đã khóa tài khoản của Quý thầy cô vì lý do có <b>Học phần chưa hoàn thành điểm đúng thời hạn</b><br/>
							<hr/>
							
							<?php if ($array_khoa[0] != null){
								?>
							<i class="fa fa-calendar"></i> Điểm giữa kỳ:
							<br/>
							<?php
								foreach ($array_khoa[0] as $temp){
								?>
								<br/>- Lớp học phần <b><?php echo $temp[0];?></b> : Hạn: <b><?php echo $temp[1];?></b> - Quá hạn <button class="btn btn-warning">Liên hệ Phòng KT&ĐBCLGD để mở khóa</button>
								<?php
								}
								?>
								<hr/><?php
							}
							?>
							
							
							<?php if ($array_khoa[1] != null){
								?>
							<i class="fa fa-calendar"></i> Điểm thành phần:
							<br/>
							<?php
								foreach ($array_khoa[1] as $temp){
								?>
								<br/>- Lớp học phần <b><?php echo $temp[0];?></b> : Hạn: <b><?php echo $temp[1];?></b> - Quá hạn <button class="btn btn-warning">Liên hệ Phòng KT&ĐBCLGD để mở khóa</button>
								<?php
								}?>
								<hr/><?php
							}
							?>
							<?php if ($array_khoa[2] != null){
								?>
							<i class="fa fa-calendar"></i> Điểm cuối kỳ:
							<br/>
							<?php
								foreach ($array_khoa[2] as $temp){
								?>
								<br/>- Lớp học phần <b><?php echo $temp[0];?></b> : Hạn: <b><?php echo $temp[1];?></b> - Quá hạn <button class="btn btn-warning">Liên hệ Phòng KT&ĐBCLGD để mở khóa</button>
								<?php
								}
							}
							?>
							<br/>
							<br/>
							
							Trường hợp khi bị nhỡ quá thời hạn nhập điểm, giảng viên liên lạc ngay với <b>Phòng KT&ĐBCLGD - cô Thu (0904917550)</b> để thực hiện gia hạn thời gian nhập điểm và mở hệ thống để tiếp tục thao tác
							<br/>
							<br/>
							
							Hiện tại chỉ còn ít ngày nữa để nhập điểm trước khi hệ thống khóa. Kính mong các giảng viên thực hiện đúng hạn. <b>Học phần chưa hoàn thành điểm</b><br/>
							<hr/>
							
							<?php if ($array_canhbao[0] != null){
								?>
							<i class="fa fa-calendar"></i> Điểm giữa kỳ:
							<br/>
							<?php
								foreach ($array_canhbao[0] as $temp){
								?>
								<br/>- Lớp học phần <b><?php echo $temp[0];?></b> : Hạn: <b><?php echo $temp[1];?></b> - <button class="btn btn-warning">Liên hệ Phòng KT&ĐBCLGD để mở khóa</button>
								<?php
								}
								?>
								<hr/><?php
							}
							?>
							
							
							<?php if ($array_canhbao[1] != null){
								?>
							<i class="fa fa-calendar"></i> Điểm thành phần:
							<br/>
							<?php
								foreach ($array_canhbao[1] as $temp){
								?>
								<br/>- Lớp học phần <b><?php echo $temp[0];?></b> : Hạn: <b><?php echo $temp[1];?></b> - <button class="btn btn-warning">Liên hệ Phòng KT&ĐBCLGD để mở khóa</button>
								<?php
								}?>
								<hr/><?php
							}
							?>
							<?php if ($array_canhbao[2] != null){
								?>
							<i class="fa fa-calendar"></i> Điểm cuối kỳ:
							<br/>
							<?php
								foreach ($array_canhbao[2] as $temp){
								?>
								<br/>- Lớp học phần <b><?php echo $temp[0];?></b> : Hạn: <b><?php echo $temp[1];?></b> - <button class="btn btn-warning">Liên hệ Phòng KT&ĐBCLGD để mở khóa</button>
								<?php
								}
							}
							?>
							<br/>
							<br/>
							
							
							Trân trọng
							
			  </div>
			  </div></div></div></div>	 
		  <script type="text/javascript">
			$(window).on('load',function(){
				$('#alert').modal('show');
				$('#alert').attr('class', 'modal show fade in')
			});
			
			<?php if (session()->get('emailadmin') != null) { ?>
			// If user has ADMINCP privileges, allow permanent dismissal
			$(document).ready(function() {
				$(".close").click(function() {
					$("#alert").remove();
					$(".modal-backdrop").remove();
					$(".modal-open").removeClass("modal-open");
				});
				$("#alert").click(function() {
					$("#alert").remove();
					$(".modal-backdrop").remove();
					$(".modal-open").removeClass("modal-open");
				});
			});
			<?php } ?>
			
		</script>

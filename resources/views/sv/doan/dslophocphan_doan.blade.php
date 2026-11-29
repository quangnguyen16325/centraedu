@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Đồ Án\Đề án của tôi
         
        </h2>
		
				
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
	  
	  <?php
	  if (Session::get("flash_message") != ""){
		  ?>
		  <div class="modal hide fade" id="alert" style="wid">
		  
		  <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
	  
			  <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Thông báo</h4>
        </div>
			  <div class="modal-body">
				 <div class="alert alert-success">
    <?php echo Session::get("flash_message");?></div>
			  </div>
			</div>
</div>
</div>	 
		  <script type="text/javascript">
			$(window).on('load',function(){
				$('#alert').modal('show');
				$('#alert').attr('class', 'modal show fade in')
			});
			
			$( document ).ready(function() {
				$( ".close" ).click(function() {
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				});
			});
			
		</script>
	<?php
		Session::put("flash_message", null);
	  }
	  ?>
        <p class="text-muted font-13 m-b-30">
	<div class="alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
					 - Sinh viên cần phải thực hiện đề án/đồ án gặp Giảng viên theo thời gian/phòng/lịch đăng ký hoặc liên lạc trực tiếp SĐT của giảng viên
					<br/> - Sinh viên tham khảo <b>mẫu tài liệu đề cương chi tiết đồ án / đề án</b> theo hướng dẫn của Khoa hoặc tại <a href="http://vku.udn.vn/tai-nguyen/dao-tao/">đây</a> và thực hiện theo đúng hướng dẫn thao tác quy trình thực hiện các học phần đồ án cơ sở / đề án</b></a>
					
					<br/> - Sinh viên cần lưu ý các mốc phải hoàn thành (nộp đề cương, nộp kết quả thực hiện) theo đúng thời gian quy định. Trường hợp quá thời gian quy định, vui lòng liên lạc với GVHD hoặc giáo vụ Khoa để được gia hạn thời gian nộp.
					<br/>- Sinh viên cần nộp báo cáo (bản cứng) có chữ ký xác nhận của Giảng viên trước khi ra hội đồng bảo vệ, báo cáo cần phải đáp ứng về định dạng của báo cáo khoa học
					 <br/>- Giảng viên sẽ căn cứ vào trao đổi, báo cáo hệ thống để xác nhận bạn có được <b>chấp thuận đề cương</b> hoặc <b>cho phép bảo vệ đề tài/đề án</b> hay không
					 
					</div>
        </p>
		<style>
		.glyphicon-lg{font-size:3em}
		.blockquote-box{border-right:5px solid #E6E6E6;}
		.blockquote-box .square{width:100px;min-height:30px;margin-right:22px;text-align:center!important;background-color:#E6E6E6;padding:20px 0}
		.blockquote-box.blockquote-primary{border-color:#357EBD}
		.blockquote-box.blockquote-primary .square{background-color:#428BCA;color:#FFF}
		.blockquote-box.blockquote-success{border-color:#4CAE4C}
		.blockquote-box.blockquote-success .square{background-color:#5CB85C;color:#FFF}
		.blockquote-box.blockquote-info{border-color:#46B8DA}
		
		.blockquote-box.blockquote-warning{border-color:#EEA236}
		.blockquote-box.blockquote-warning .square{background-color:#F0AD4E;color:#FFF}
		.blockquote-box.blockquote-danger{border-color:#D43F3A}
		.blockquote-box.blockquote-danger .square{background-color:#D9534F;color:#FFF}
		</style>
<script>

$(document).ready(function () {
	
	
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         id = $(this).attr("id");
		 $('#dialog'+id).dialog({width: 600});
        return false;
    });
});
</script>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>Đồ án cơ sở / Đề án / Khóa luận</th>
            <th>Liên lạc<br class="visible-xs"> GVHD</th>
            <th >Nộp <br class="visible-xs">đề cương/ <br class="visible-xs">kết quả</th>
            
            <th><i class="fa fa-bullhorn"></i> Các mốc <br class="visible-xs">/ <br class="visible-xs">Trạng thái</th>
            
            
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dsLophp as $item)
			
				<?php 
				
				$duocbaove = false; ?>
			  <tr class="even pointer">
             
                <td style="vertical-align: middle;text-align: center;" rowspan="2" class=" "><b style="text-transform:uppercase">{!! $item->tenlop !!}</b><br/><br/>
				<?php if ($item->yeucau != ""){?>
				- <a target="_blank" href="/<?php echo $item->yeucau; ?>">Xem Yêu cầu</a> <a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/<?php echo $item->yeucau; ?>">Xem online</a>
				<?php } ?>
				</td>
				<td>
				<div class="blockquote-box blockquote-info clearfix">
					<div class="square pull-left">
						<img src="<?php echo env('CDN_URL');?>/cocau/<?php echo $item->username;?>.png" style="height: 100px;padding: 0px;margin: 0px;background: #FFF;" />
					</div>
					<b style="text-transform: uppercase">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</b>
					<p>
						<a href="tel:{!! $item->phone !!}"><i class="fa fa-phone"></i> {!! $item->phone !!}</a><br/>
						<a href="mailto:{!! $item->email !!}"><i class="fa fa-inbox"></i> {!! $item->email !!}</a><br/>
					</p>
				</div>
				
				
				
				
				</td>
				
				<td class=" ">
				
				
				<?php
				
				//------------------
				//NEU LA THANH VIEN
				//------------------

				if ($item->nhom != ""){
					$truongnhom = DB::select("SELECT * FROM table_doan WHERE doan_chitiet_id = ?", [$item->nhom]);
					if (count($truongnhom) > 0){
						$item->xacnhandecuong = $truongnhom[0]->xacnhandecuong;
						$item->tendetai = $truongnhom[0]->tendetai;
						$item->filedecuong = $truongnhom[0]->filedecuong;
						$item->filebaocao = $truongnhom[0]->filebaocao;
						$item->chophepbaove = $truongnhom[0]->chophepbaove;
						$item->urlmanguon = $truongnhom[0]->urlmanguon;
					}
				}
				
				//HIEN THI THANH VIEN
				if ($item->nhom !=""){
					
				?>
				
				Bạn là thành viên của nhóm <br/><b><div style=""><?php echo $item->tendetai;?></div></b>
				
				
				<?php
				//KIỂM TRA NẾU 2 THÀNH VIÊN ĐỀU NHẦM
				$truongnhomtrung = DB::select("SELECT * FROM table_doan WHERE doan_chitiet_id = ? AND nhom != ''", [$item->nhom]);
				if (count($truongnhomtrung)>0){
					?>
					<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
					<button style="cursor:pointer" class="btn btn-success">Đổi nhóm</button>
					</a>
					<?php
				}
				
				?>
				<!--<?php echo $item->nhom;?>na-->
				<!--<?php echo $item->doan_chitiet_id;?>na-->
					<?php
					//NẾU THỜI HẠN DUYỆT ĐỀ CƯƠNG CÒN 
					$time = strtotime($item->thoigianxacnhan);
					if (time() < $time){
						//if (true){
					?>
					<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
					<button style="cursor:pointer" class="btn btn-success">Đổi nhóm</button>
					</a>
					<br class="visible-xs">
					<?php
					}
				}else{
					?>
					<?php
					//NẾU THỜI HẠN DUYỆT ĐỀ CƯƠNG CÒN 
					$time = strtotime($item->thoigianxacnhan);
					if (time() < $time){
						//if (true){
					?>
					<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
					<button style="cursor:pointer" class="btn btn-success">Đổi nhóm</button>
					</a>
					<?php
					}
					?>
					<br class="visible-xs">
					Trưởng nhóm đề tài <br/><b><div style="color: #008000"><?php echo $item->tendetai;?></div></b>
					<br class="visible-xs">
					<b>Thành viên:</b>
					<?php
						$listthanhvien = DB::select("SELECT a.*, b.*,c.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND a.nhom = ?", [$item->doan_chitiet_id]);
					if (count($listthanhvien)>0){
						foreach($listthanhvien as $t){
							echo "<br/>".$t->hodem. " ". $t->ten. " <br class='visible-xs'>(".$t->masv.")";
						}						
					}else {?>
					
						(không có)
					<?php
					}
				}
				?>
				</td>
                <td class=" ">
					<?php
					
					if($item->thoigianxacnhan == '0000-00-00 00:00:00') {}else{
					?>
					<span style="color: #008000">- <b>Xác nhận đề cương chi tiết:</b> &nbsp;
					<span class="badge">
					<?php 
						$time = strtotime($item->thoigianxacnhan);
						echo date('d-m-Y H:i A',$time);  
					?>
					</span>
					</span><br/>
					<?php
					}
					?>
					<span style="color: #008000">- <b>Nộp kết quả thực hiện đề tài:</b> 
					<span class="badge">
					<?php 
						$time = strtotime($item->thoigiannop);
						echo date('d-m-Y H:i A',$time);  
					?>
					</span>
					</span>
					
					
				</td>
                </tr>
				<tr style="background: #FFF">
				
				
                <td class=" "><b>Thời gian:</b> <br class="visible-xs">Thứ {!! $item->thu !!} ({!! $item->tiet !!}) <br/><br/><b>Phòng:</b> <?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				echo $item->phong ?>
				
				<br/>
				<br/>
				<?php
				if ($item->dghichu != ""){
					?>
					<b>Nhận xét của GV:</b> <?php echo $item->dghichu;?>
					<?php
				}					
				
				?>
				</td>
				<td class=" ">
				<?php
				//-------------------
				//XEM DE CUONG
				//-------------------
				//NEU LA MON KHONG CAN DE CUONG
				if($item->thoigianxacnhan == '0000-00-00 00:00:00') {}else{
				if ($item->filedecuong == ""){
					
					//NEU LA TRUONG NHOM
					if ($item->nhom ==""){
					?>
					<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
						<button id="{!! $item->id !!}" style="cursor:pointer" class="btn btn-success">Nộp đề cương</button>
					</a>	
					<?php 
					}else{
						$time = strtotime($item->thoigianxacnhan);
						if (time() < $time){
						?>
						<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
						<button style="cursor:pointer" class="btn btn-success">Đổi nhóm</button>
						</a>
						<?php
						echo '<span style="color: red"><i class="icon fa fa-ban"></i> Nhóm bạn chưa nộp đề cương. <br/>Liên hệ trưởng nhóm để thực hiện thao tác</span>';
						}
					}
				}else
				{
					?>
					<?php
					$decuongUrl = str_replace("|", "", $item->filedecuong);
					?>
					@if(\Illuminate\Support\Str::startsWith($decuongUrl, ['http://', 'https://']))
						<a href="{{$decuongUrl}}">Xem lại <br class="visible-xs">đề cương <br class="visible-xs">chi tiết</a><br/><br class="visible-xs">
					@else
						<a href="/uploads/{{$decuongUrl}}">Xem lại <br class="visible-xs">đề cương <br class="visible-xs">chi tiết</a><br/><br class="visible-xs">
					@endif
					<?php
					if ($item->nhom ==""){
						?>
						
				<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
						<button id="{!! $item->id !!}" style="cursor:pointer" class="btn btn-primary">Cập nhật <br class="visible-xs">đề cương <br class="visible-xs">đã sửa</button>
					</a>
					<br/>
					<?php
					}
					?>
					
					<hr/>
				
				
				<?php 
					if ($item->xacnhandecuong == "0"){
						if ($item->nhom ==""){
							//NẾU THỜI HẠN DUYỆT ĐỀ CƯƠNG CÒN 
							$time = strtotime($item->thoigianxacnhan);
							if (time() < $time){
					?>
					<a href="<?php echo route('sv.getDoAn',$item->doan_chitiet_id); ?>">
						<button id="{!! $item->id !!}" style="cursor:pointer" class="btn btn-light">Cập nhật lại đề cương</button>
					</a>
					<br/>
					<?php
							}
						}
					}
					?>
				<?php 
				} 
				}
				?>
				
				
				<?php 
				$item->filebaocao = str_replace("|", "",$item->filebaocao);
					//NEU DA NOP BAO CAO
				if ($item->filebaocao != ""){
					if (\Illuminate\Support\Str::startsWith($item->filebaocao, ['http://', 'https://'])) {
						echo "<a href='".$item->filebaocao."'>Xem lại <br class=visible-xs>báo cáo <br class='visible-xs'>đề tài</a><br/>";
					} else {
						echo "<a href='/uploads/".$item->filebaocao."'>Xem lại <br class=visible-xs>báo cáo <br class='visible-xs'>đề tài</a><br/>";
					}
				?>
				
				
				<a href="<?php echo route('sv.getDoAnKetQua',$item->doan_chitiet_id); ?>">
					<?php
					//NHÓM TRƯỞNG
					if ($item->nhom == ""){
						//NẾU THỜI HẠN DUYỆT ĐỀ CƯƠNG CÒN 
						
						$time = strtotime($item->thoigiannop);
						
						?>
					<button type=""  class="btn btn-success">Nộp lại <br class="visible-xs">kết quả <br class="visible-xs">thực hiện</button>
					<?php
						
					}
					?>
				
				</a>
				<?php
				}else{
					//NEU CHUA CO BAO CAO
				?>
					<?php
					//NHÓM TRƯỞNG
					if ($item->nhom ==""){
						//NẾU THỜI HẠN NỘP CÒN 
						$time = strtotime($item->thoigiannop);
						$time2 = strtotime($item->thoigianxacnhan);
						if (time() > $time +12*3600){
							echo "<br/><span style='color:red' title='Trường hợp SV không thể tương tác do hết thời hạn, SV có thể liên lạc với GV để GV nộp lên hệ thống'>Đã hết hạn nộp kết quả thực hiện</span>";
							?>
							    
						 <div class="modal hide fade"  id="alert" style="dislay:block"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Thông báo tình trạng thực hiện đồ án cơ sở/ đề án</h4></div>
								  <div class="modal-body"><div class="alert alert-success">
										
											  
											  - Đã hết hạn nộp kết quả thực hiện, bạn <span style="color: red">đã không được bảo vệ học phần này</span><br/>
											  - Trường hợp SV là <b>thành viên của nhóm</b> nhưng chưa thao tác làm thành viên của nhóm trưởng của mình, SV phải liên hệ sớm GVHD để nhờ cập nhật "Đề cương chi tiết" để gộp nhóm<br/>
											  - Trường hợp SV là <b>trưởng của nhóm/làm một mình</b> và không thể tương tác do hết thời hạn, SV phải liên lạc ngay với GV để nhờ GV nộp lên hệ thống<br/>
											  <br/>
											  
												Trân trọng
												
								  </div>
								  </div></div></div></div>	 
							  <script type="text/javascript">
								$(window).on('load',function(){
									$('#alert').modal('show');
									$('#alert').attr('class', 'modal show fade in')
								});
								
								$( document ).ready(function() {
									$( ".close" ).click(function() {
										
									  $( "#alert" ).remove();
									  $( ".modal-backdrop" ).remove();
									  $( ".modal-open" ).removeClass("modal-open");
									});
									$( "#alert" ).click(function() {
									  $( "#alert" ).remove();
									  $( ".modal-backdrop" ).remove();
									  $( ".modal-open" ).removeClass("modal-open");
									});
								});
								
							</script>

							<?php
						}
						else if (time() - 12*3600 < $time){
						?>
					<a href="<?php echo route('sv.getDoAnKetQua',$item->doan_chitiet_id); ?>">
					<button type=""  class="btn btn-success">Nộp kết quả thực hiện</button>
					</a>
					<?php 
						}
					}
					else{
						//NẾU THỜI HẠN NỘP CÒN 
						$time = strtotime($item->thoigiannop);
						$time2 = strtotime($item->thoigianxacnhan);
						
						
						if (time() > $time + 7*3600){
							echo "<br/><span style='color:red' title='Trường hợp SV không thể tương tác do hết thời hạn, SV có thể liên lạc với GV để GV nộp lên hệ thống'>Đã hết hạn nộp kết quả thực hiện</span>";
							?>
							    
						 <div class="modal hide fade"  id="alert" style="dislay:block"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Thông báo tình trạng thực hiện đồ án cơ sở/ đề án</h4></div>
								  <div class="modal-body"><div class="alert alert-success">
										
											  
											  - Đã hết hạn nộp kết quả thực hiện, bạn <span style="color: red">đã không được bảo vệ học phần này</span><br/>
											  - Trường hợp SV là <b>thành viên của nhóm</b> nhưng chưa thao tác làm thành viên của nhóm trưởng của mình, SV phải liên hệ sớm GVHD để nhờ cập nhật "Đề cương chi tiết" để gộp nhóm<br/>
											  - Trường hợp SV là <b>trưởng của nhóm/làm một mình</b> và không thể tương tác do hết thời hạn, SV phải liên lạc ngay với GV để nhờ GV nộp lên hệ thống<br/>
											  <br/>
											  
												Trân trọng
												
								  </div>
								  </div></div></div></div>	 
							  <script type="text/javascript">
								$(window).on('load',function(){
									$('#alert').modal('show');
									$('#alert').attr('class', 'modal show fade in')
								});
								
								$( document ).ready(function() {
									$( ".close" ).click(function() {
										
									  $( "#alert" ).remove();
									  $( ".modal-backdrop" ).remove();
									  $( ".modal-open" ).removeClass("modal-open");
									});
									$( "#alert" ).click(function() {
									  $( "#alert" ).remove();
									  $( ".modal-backdrop" ).remove();
									  $( ".modal-open" ).removeClass("modal-open");
									});
								});
								
							</script>

							<?php
						}
					}
						
					} ?>
				</td>
				<td>
				<?php
				//ĐỀ CƯƠNG
				if($item->thoigianxacnhan == '0000-00-00 00:00:00') {}else{
				if ($item->filedecuong == ""){
					echo '- Nộp đề cương chi tiết:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;<span style="background: yellow" class="badge"><span style="color: red"><i class="icon fa fa-ban"></i> Chưa nộp</span></span><br/>';
				}else {
					echo '- Nộp đề cương chi tiết: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;<span style="background: #008000" class="badge"><span style="color: #FFF"> Đã nộp</span></span><br/>';
				}
				}
				if ($item->xacnhandecuong == "1"){
					echo '- GVHD xác nhận:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="background: #008000"  class="badge"><span style="color: #FFF">Đã xác nhận</span></span>';
				}else{
					echo '- GVHD xác nhận:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span  style="background: yellow" class="badge"><span style="color: red"><i class="icon fa fa-ban"></i> Chưa xác nhận</span></span>';
				}
				
				//BÁO CÁO ĐỀ TÀI
				if ($item->filebaocao == ""){
					echo '<br/>- Nộp kết quả thực hiện đề tài: <span style="background: yellow"  class="badge"><span   style="color: red"><i class="icon fa fa-ban"></i> Chưa nộp</span></span> ';
					
				}else {
					echo '<br/>- Nộp kết quả thực hiện đề tài: <span style="background: #008000"  class="badge"><span style="color: #FFF">Đã nộp</span></span> ';
				}
				if ($item->chophepbaove == "1"){
					if ($item->filebaocao != ""){
						$duocbaove = true;
						echo "<br/> - Được phép bảo vệ đề tài: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span  style='background: #008000' class='badge'><span style='color: #FFF'>Đồng ý</span></span>";
						
						?>
						<?php
						if ($item->nhom ==""){
							$diemhuongdan = DB::select("SELECT b.diem_phu FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND a.nhom = ?", [$item->doan_chitiet_id]);
							
							
							if (count($diemhuongdan) > 0){
							$diemhd = explode(",",$diemhuongdan[0]->diem_phu);
							echo "<br/> - Điểm Hướng dẫn: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span  style='background: #008000' class='badge'><span style='color: #FFF'>".$diemhd[0]."</span></span>";
							}
						}else{
							$diemhuongdan = DB::select("SELECT b.diem_phu FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND a.nhom = ?", [$item->nhom]);
							
							
							if (count($diemhuongdan) > 0){
							$diemhd = explode(",",$diemhuongdan[0]->diem_phu);
							echo "<br/> - Điểm Hướng dẫn: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span  style='background: #008000' class='badge'><span style='color: #FFF'>".$diemhd[0]."</span></span>";
							}
						}
						
					}
					
				}else{
					if($item->thoigianxacnhan == '0000-00-00 00:00:00'){
						echo '<br/>- Được phép bảo vệ đề tài: <span style="background: yellow"  class="badge"><span   style="color: red">GVHD không cho phép bảo vệ</span></span> ';
					}
					
				}	
				?>
				
				</td>
              </tr>
				<?php 
				
				if ($duocbaove && $item->hoidong_id != ""){
					$infos = json_decode(\App\Helpers\CacheHelper::getRaw("home/doan_info.json"));
					if ($infos != null) {
						$info = array();
						foreach ($infos as $s){
							if ($s->aid == $item->hoidong_id){
								$info[] = $s;
								break;
							}
						}
						if (count($info) > 0) {
							$danhsachchitiets = json_decode(\App\Helpers\CacheHelper::getRaw("home/doan_danhsachchitiet.json"));
							$danhsachchitiet = array();
							foreach ($danhsachchitiets as $s){
								if ($s->aid == $item->hoidong_id){
									$danhsachchitiet[] = $s;
								}
							}
							$hh = DB::select("SELECT namhoc, hocky, id_hocphan FROM table_doan_dot WHERE id = ?", [$info[0]->dot_id]);
							if (count($hh) > 0) {
								$dssinhviens = json_decode(\App\Helpers\CacheHelper::getRaw("home/doan_dssinhvien.json"));
								
								$dssinhvien = array();
								foreach ($dssinhviens as $s){
									if ($s->hoidong_id == $item->hoidong_id && $s->namhoc == $hh[0]->namhoc && $s->hocky == $hh[0]->hocky){
										
										$s->id_hocphan = $hh[0]->id_hocphan;
										$dssinhvien[] = $s;
									}
								}
								
								?>
								<tr>
									<td colspan="9">
										  <div class="alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
											<i class="fa fa-calendar"></i> DANH SÁCH HỘI ĐỒNG "{!! $info[0]->ten !!}" - Học kỳ {!! $info[0]->hocky !!} Năm học {!! $info[0]->nambatdau !!}-{!! $info[0]->namketthuc !!}	 
											</div>
									
										 <table  class="table table-striped jambo_table bulk_action">
										  <thead>
										  <tr>
											<th>Tên hội đồng</th>
											<th>Phòng</th>
											<th>Ngày bắt đầu</th>
											<th>Giờ</th>
											<th>Thành viên hội đồng 1</th>
											<th>Thành viên hội đồng 2</th>
											<th>Thành viên hội đồng 3</th>
											</tr>
										  </thead>
											<tbody class="lophocphan">
											  <?php $stt=1;  
											  foreach($danhsachchitiet as $s){ ?>
											  <tr class="even pointer">
												<td><?php echo $s->ten;?></td>
												<td width=""><b><?php echo $s->tenphong;?></b> (Khu <?php echo $s->tenkhu;?>) - <?php echo $s->loaiphong;?></td>
												<td width=""><?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?></td>
												<td width=""><?php echo $s->giovaosang;?></td>
												<td width=""><?php echo $s->tenthanhvien1;?></td>
												<td width=""><?php echo $s->tenthanhvien2;?></td>
												<td width=""><?php 
												if ($s->thanhvien3 != ""){
													$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien3]);
													echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten);
												}
												?></td>
											  </tr>
											<?php }?>
										  </tbody>
										</table>
											<div class="col-md-12 col-sm-12 col-xs-12">
												<div class="x_panel">
												  <div class="x_title"><div class="clearfix"></div></div>* Sinh viên vào phòng bảo vệ trước khi diễn ra bảo vệ <b>10 phút</b> <br/>
													<div class="x_content">
														<table border="1" class="">
														  <thead>
																<tr>
																  <th rowspan="3" width="5%"><div style="text-align:center">STT</div></th>
																  <th colspan="5" width="50%"><div style="text-align:center">THÔNG TIN SINH VIÊN</div></th>
																  <th colspan="2" width="40%"><div style="text-align:center">TÌNH HÌNH THI</div></th>
																</tr>
																<tr>
																  <th rowspan="2" width="10%"><div style="text-align:center">SỐ THẺ</div></th>
																  <th rowspan="2" colspan="2"><div style="text-align:center">HỌ VÀ TÊN</div></th>
																  <th rowspan="2" width="9%"><div style="text-align:center">NGÀY SINH</div></th>
																  <th rowspan="2" width="5%"><div style="text-align:center">LỚP SH</div></th>
																  <th rowspan="2" width="5%"><div style="text-align:center">ĐỀ TÀI</div></th>
																  <th rowspan="2" width="10%"><div style="text-align:center">GHI CHÚ</div></th>
																</tr>
															  </thead>
														   <?php $stt=1;  ?>
															  <tbody class="lophocphan">
															  <?php 
																	  $dssinhvien_new = array();
																	  
																		 foreach($dssinhvien as $item){
																			 
																			 $temp = DB::select("SELECT * FROM table_doan_dot WHERE id = ? AND id_hocphan = ?", [$s->dot_id, $item->hocphan_id]);
																			 
																			 
																			 //if ($item->hocphan_id != 
																			 if ($item->nhom != ""){
																				$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
																				if (count($nhom) > 0) {
																					$item->tendetai = $nhom[0]->tendetai."_";
																					$item->dinhhuong = $nhom[0]->dinhhuong;
																					$item->ketquadukien = $nhom[0]->ketquadukien;
																					$item->filedecuong = $nhom[0]->filedecuong;
																					$item->xacnhandecuong = $nhom[0]->xacnhandecuong;
																					$item->filebaocao = $nhom[0]->filebaocao;
																					$item->chophepbaove = $nhom[0]->chophepbaove;
																				}				
																			}
																			$new = $item;
																			$dssinhvien_new[] = $new;
																		 }
																		foreach($dssinhvien_new as $item){
																			if ($item->chophepbaove == "0") continue; 
																			if ($item->filebaocao == "") continue; 
																			?>
																		  <tr class="content"<?php if ($item->masv == $ttSv->masv) echo "style='color: red' "; ?>>
																			<td align="center">{!! $stt++ !!}</td>
																			<td><div style="text-align:center">{!! $item->masv !!}</div></td>
																			<td>{!! $item->hodem !!}</td>
																			<td class="name" >{!! $item->ten !!}</td>
																			<td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
																			<td align="center">{!! $item->tenlop !!}</td>
																			<td><div style="width:300px">{!! $item->tendetai !!}</div></td>
																			<td align="center"><?php if ($item->filebaocao == "") { echo "Chưa nộp báo cáo"; }else{} ?></td>
																		  </tr>
																		 <?php } ?>
															  </tbody>
														</table>
													</div>
												</div>
											</div>
									</td>
								</tr>
				<?php 
							}
						}
					}
				}else if ($item->chophepbaove == 0 && $item->filebaocao != ""){
				?>
				<tr>
									<td colspan="9">
									<br/>
				<div class="alert alert-danger d-flex align-items-center" role="alert">
				  <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:"><use xlink:href="#exclamation-triangle-fill"/></svg>
				  <div>
					Giảng viên hướng dẫn không đồng ý cho sinh viên bảo vệ.
				  </div>
				</div>
					</td>
					</tr>
				<?php }
				?>
            @endforeach
          </tbody>
        </table>
		
		
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script type="text/javascript">
								$.noConflict();
				jQuery( document ).ready(function( $ ) {
 
					$('body').on('click', 'a#pop', function (e) {
						e.preventDefault();
						var page = $(this).attr("href");
						var pagetitle = $(this).attr("title");
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							height: 625,
							width: "90%",
							title: pagetitle
						});
						$dialog.dialog('open');
					});
				});
			</script>

  <!-- /top tiles -->
<!-- /page content -->
@stop
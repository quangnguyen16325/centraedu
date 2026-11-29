@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Chỉnh sửa đề cương chi tiết và nhóm cho sinh viên <?php  echo $ttSv != null ? $ttSv->hodem. " ".$ttSv->ten : "";?>
          <small>

            
          </small>
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
	  
	  <?php
	  if (Session::get("flash_message") != ""){
		  ?>
	  <div class="alert alert-danger">
    <strong>Thông báo </strong> <?php echo Session::get("flash_message");?></div>
	<?php
		Session::put("flash_message", null);
	  }
	  ?>
	  
        <p class="text-muted font-13 m-b-30">
	<div class="alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
					 - Sinh viên cần phải gặp Giảng viên để thực hiện đề án/đồ án theo thời gian/phòng/lịch đăng ký hoặc liên lạc trực tiếp SĐT của giảng viên
					<br/> - Sinh viên tham khảo <b>mẫu tài liệu đề cương chi tiết đồ án / đề án</b> tại <a target="_blank" href="http://vku.udn.vn/tai-nguyen/dao-tao/">đây</a>
					<br/> - Sinh viên cần lưu ý các mốc phải hoàn thành (nộp đề cương, nộp kết quả thực hiện) theo đúng thời gian quy định.
					 <br/>- Giảng viên sẽ căn cứ vào trao đổi, báo cáo hệ thống để xác nhận bạn có được <b>chấp thuận đề cương</b> hoặc <b>cho phép bảo vệ đề tài/đề án</b> hay không
					</div>
        </p>
		<div>
					<script>
					function check_truongnhom(){
						truongnhom = $("input[id='truongnhom']:checked").val();
						if (truongnhom == "on"){
							$("#table_truongnhom").show();
							$("#table_thanhvien").hide();
						}else{
							$("#table_truongnhom").hide();
							$("#table_thanhvien").show();
						}
					}
					
					</script>
					
					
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
				 <div class="alert alert-danger">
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
	  
						
						<div class="radio">
						  <label><input <?php if (!$item->nhom) echo " checked ";?> type="radio" id="truongnhom" onclick="check_truongnhom()" name="optradio">Thiết lập là trưởng nhóm hoặc làm đề tài 1 mình</label>
						  <input type="hidden" name="nhom" value="" />
						</div>
						<div class="radio">
						  <label><input <?php if ($item->nhom) echo " checked ";?> type="radio" id="thanhvien" onclick="check_truongnhom()" name="optradio">Thiết lập có nhóm</label>
						</div>
						<form action="<?php echo route('gv.capnhatDoAn',$item->doan_chitiet_id); ?>" method="post" enctype="multipart/form-data">
						{{ csrf_field() }}
							<div  style="<?php if ($item->nhom) echo "display:none";?>" width="100%" id="table_truongnhom" class="control-group">
							<hr/>
								<div class="row">
								<div class="control-group col-md-12">					
								<label class="control-label" for="basicinput">Tên đề tài</label>
									<div class="controls">
										<input required="required" value="<?php echo $item->tendetai ? $item->tendetai: "";?>" name="tendetai" tabindex="1" type="text" class="form-control"  placeholder="Điền tên đề tài đã thống nhất với giảng viên..." >
									</div>
								</div>
								</div>
								<br/>
								<?php
									$dh = str_replace("|", "",$item->dinhhuong);
								
									$dinhhuong = DB::select("SELECT dinhhuong FROM table_doan_caidat WHERE doan_id = ".$item->idlop);
										
									$dinhhuong = $dinhhuong[0]->dinhhuong;
									$cate = explode("|", $dinhhuong);
									
									if ($dinhhuong != "" && $dinhhuong != "|"){
									?>
								<div class="row">
									<div class="col-md-12 control-group">
										<label class="control-label" for="basicinput">Chọn định hướng</label>
										
										<div class="controls">
											<select name="dinhhuong" size="10" tabindex="2" data-placeholder="Chọn.." class="form-control">
												<option value="">Chọn..</option>
												@foreach($cate as $val)
													<?php $select = "";?>
													<?php if ($val == "") continue;?>
													<?php if ($val == $dh) $select = " selected ";?>
														<option <?php echo $select;?> value="{{$val}}">{{$val}}</option>
												@endforeach
											</select>
										</div>
									</div>
								</div>
									<?php } ?>
								<br/>
								<div class="row">
								<div class="control-group col-md-12">					
								<label class="control-label" for="basicinput">Kết quả dự kiến</label>
									<div class="controls">
										<textarea name="ketquadukien" tabindex="1" type="text" class="form-control"  placeholder="Điền các kết quả dự kiến của đề tài..." ><?php echo $item->ketquadukien ? $item->ketquadukien: "";?></textarea>
									</div>
								</div>
								</div>
								<br/>
								<div class="row">
									<div class="control-group col-md-12">
									
										<label class="control-label" for="basicinput">Nộp file đề cương (*.doc, *.docx) (mẫu xem <a href="http://vku.udn.vn/tai-nguyen/dao-tao/" target="_blank">tại đây</a>)</label>
										<div class="controls">
											<input accept=
"application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document, application/vnd.ms-powerpoint, application/vnd.openxmlformats-officedocument.presentationml.slideshow, application/vnd.openxmlformats-officedocument.presentationml.presentation" required="required" class="form-control" type="file" tabindex="3" name="Attachment" class="span8 img-upload">
											
										</div>
									</div>
									<div class="control-group col-md-12">
									<br/>
										<input type="submit" style="cursor:pointer" class="dialog_link btn btn-success" value="Cập nhật" />
									</div>
								</div>	
							</div>
						</form>
						<form action="<?php echo route('gv.capnhatDoAnNhom',$item->doan_chitiet_id); ?>" method="post">
						{{ csrf_field() }}
						<table style="<?php if (!$item->nhom) echo "display:none";?>" width="100%" id="table_thanhvien">
							<tr>
								<td width="10%"><b>Chọn nhóm =></b></td>
								<td>
									
									<?php 
									
										$detai = DB::select("SELECT DISTINCT(tendetai), a.doan_chitiet_id, a.doan_chitiet_id, a.tendetai, d.hodem, d.ten, a.nhom FROM table_doan AS a, table_svlophocphan AS b, table_lophocphan AS c, table_sinhvien AS d WHERE a.sv_lophocphan_id = b.id AND b.idlop = c.id AND d.masv = b.masv AND c.id_gv = ? AND idlop= ? AND b.masv != ?", [$item->id_gv ,$item->idlop, $item->masv]);
										$count = 1;
										foreach ($detai as $d){
											if ($d->nhom == '') continue;
											$count++;
										}
											
										?>
									<select name="nhom" size="10" class="form-control">
										<option value="">Chọn nhóm</option>
										<?php
										foreach ($detai as $d){
											
											$bonus = " ";
											if ($item->nhom == $d->doan_chitiet_id) $bonus = " selected ";
											if ($d->nhom != "") continue;
											if ($d->tendetai == "") continue;
											echo "<option ".$bonus." value='".$d->doan_chitiet_id."'>(Trưởng nhóm: ".$d->hodem." ".$d->ten.") - ".$d->tendetai."</option>";
										}
										?>
									</select>
								</td>
								
							</tr>
							<tr>
								<td></td>
								<td><input type="submit" style="cursor:pointer" class="dialog_link btn btn-success" value="Cập nhật" /></td>
								
							</tr>
						</table>
					</div> 
	
	<script type="text/javascript">
			
			$( document ).ready(function() {
				$(".fa-certificate").parent().parent().find('ul').show();
				$(".fa-certificate").parent().parent().find('ul>li:first-child').addClass("active");
					
			});
			
		</script>
@stop
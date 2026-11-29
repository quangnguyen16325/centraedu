@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thêm Hội đồng</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.postThemHoiDong') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <input type="hidden" name="dot_id" value="<?php echo($_GET['id'])?>">
				
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tên hội đồng <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="tenhoidong" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Ngày bắt đầu
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" id="ngay" name="ngaybatdau" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               
			   
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Ngày kết thúc
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" id="hocphan" name="ngayketthuc" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               
				
				 <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tiết để kiểm tra phòng
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
					
                       <select required onchange="get_phong()" id="tiet" name="tiet" class="form-control tietdau">
							<option value="">(Chọn tiết)</option>
							<option value="1-4">Tiết 1 (7h30 - 8h30)</option>
							<option value="1-4">Tiết 2 (8h30 - 9h30)</option>
							<option value="3-4">Tiết 3 (9h30 - 10h30)</option>
							<option value="3-4">Tiết 4  (10h30 - 11h30)</option>
							
							<option value="6-9">Tiết 6 (13h00 - 14h00)</option>
							<option value="6-9">Tiết 7 (14h00 - 15h00)</option>
							<option value="8-9">Tiết 8 (15h00 - 16h00)</option>
							<option value="8-9">Tiết 9 (16h00 - 17h00)</option>
							
							
						</select>
                    </div>
                </div>
				
				  <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giờ bắt đầu (hiển thị)
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
					
                        <input type="text"  id="hocphan" name="giovaosang" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Phòng
                    </label>
					<div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
						<select required class="form-control phong" name="phong">
							<option>(Chọn phòng)</option>
							
							
						<?php
							$sql_hocphan = "SELECT * FROM table_phong";
							$results_hocphan = DB::select( $sql_hocphan );
							foreach ($results_hocphan as $hp){
						?>	
						
							<option  value="<?php echo $hp->id;?>"><?php echo $hp->tenphong;?></option>
						<?php
							}
						?>
						</select>
                    </div>
				
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thành viên 1
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control"  name="thanhvien1">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
						?>	
						
							<option value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thành viên 2
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control"  name="thanhvien2">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
						?>	
						
							<option value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thành viên 3
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select  class="form-control"  name="thanhvien3">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
						?>	
						
							<option value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thành viên 4
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select  class="form-control"  name="thanhvien4">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
						?>	
						
							<option value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thành viên 5
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select  class="form-control"  name="thanhvien5">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
						?>	
						
							<option value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
                
				
			   
                
			   

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Tạo hội đồng</button>
                        <button class="btn btn-primary" type="reset">Nhập lại</button>
                    </div>
                </div>

            </form>
        </div>
		<script>
		function get_phong(){
			
			ngay = $("#ngay").val();
			tiet = $("#tiet").val();


			$.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
				
				$(".phong").show();
				$(".phong").html("");
				
				
				  $.each( data, function( key, val ) {
					  
					  			  
						  temp = val.split("_");
						  if (temp.length==2){
							$(".phong").append(new Option(temp[1], temp[0]));  
						  }else{
							  $(".phong").append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)").attr("disabled", true));
							
						  }
					  
				  });
				 
				});
	
			//2019-11-30 2
		}
		</script>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop
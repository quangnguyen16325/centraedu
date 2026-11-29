@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sửa Hội đồng</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <input type="hidden" name="dot_id" value="<?php echo $item->dot_id;?>">
                <input type="hidden" name="id" value="<?php echo $item->aid;?>">
                <input type="hidden" name="ngay" id="ngay" value="<?php 
				 $newDate = date("Y-m-d", strtotime($item->ngaybatdau));  
				echo $newDate;
				?>">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tên hội đồng <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="ten" value="<?php echo $item->tenhoidong;?>" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				
				
               
			     <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tiết để kiểm tra phòng
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
					
                       <select required onchange="get_phong()" id="tiet" name="tiet" class="form-control tietdau">
							<option value="">(Chọn tiết)</option>
							<option <?php echo $item->tiet == "1-4" ? "selected" : "";?> value="1-4">Tiết 1 (7h30 - 8h30)</option>
							<option <?php echo $item->tiet == "1-4" ? "selected" : "";?> value="1-4">Tiết 2 (8h30 - 9h30)</option>
							<option <?php echo $item->tiet == "3-4" ? "selected" : "";?> value="3-4">Tiết 3 (9h30 - 10h30)</option>
							<option <?php echo $item->tiet == "3-4" ? "selected" : "";?> value="3-4">Tiết 4 (10h30 - 11h30)</option>
							
							<option <?php echo $item->tiet == "6-9" ? "selected" : "";?> value="6-9">Tiết 6 (13h00 - 14h00)</option>
							<option <?php echo $item->tiet == "6-9" ? "selected" : "";?> value="6-9">Tiết 7 (14h00 - 15h00)</option>
							<option <?php echo $item->tiet == "8-9" ? "selected" : "";?> value="8-9">Tiết 8 (15h00 - 16h00)</option>
							<option <?php echo $item->tiet == "8-9" ? "selected" : "";?> value="8-9">Tiết 9 (16h00 - 17h00)</option>
							
							
						</select>
                    </div>
                </div>
               
			       <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giờ bắt đầu (hiển thị)
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
					
                        <input type="text" value="<?php echo $item->giovaosang;?>" id="hocphan" name="giovaosang" class="form-control col-md-7 col-xs-12">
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
								if ($item->phong_id == $hp->id){
									$bonus = " selected='selected' ";
								}else{
									$bonus = "";
								}
						?>	
						
							<option <?php echo $bonus;?> value="<?php echo $hp->id;?>"><?php echo $hp->tenphong;?></option>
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
								
								if ($item->thanhvien1 == $gv->id){
									$bonus = " selected='selected' ";
								}else{
									$bonus = "";
								}
						?>	
						
							<option <?php echo $bonus;?> value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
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
								if ($item->thanhvien2 == $gv->id){
									$bonus = " selected='selected' ";
								}else{
									$bonus = "";
								}
						?>	
						
							<option <?php echo $bonus;?>  value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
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
								if ($item->thanhvien3 == $gv->id && $item->thanhvien3 != 0){
									$bonus = " selected='selected' ";
								}else{
									$bonus = "";
								}
						?>	
						
							<option  <?php echo $bonus;?>  value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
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
								if ($item->thanhvien4 == $gv->id && $item->thanhvien4 != 0){
									$bonus = " selected='selected' ";
								}else{
									$bonus = "";
								}
						?>	
						
							<option  <?php echo $bonus;?>  value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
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
								if ($item->thanhvien5 == $gv->id && $item->thanhvien5 != 0){
									$bonus = " selected='selected' ";
								}else{
									$bonus = "";
								}
						?>	
						
							<option  <?php echo $bonus;?>  value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
                
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Ngày bắt đầu
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" value="<?php echo $item->ngaybatdaua;?>" id="hocphan" name="ngaybatdau" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               
			   
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Ngày kết thúc
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" value="<?php echo $item->ngayketthuca;?>" id="hocphan" name="ngayketthuc" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               
			   
            

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Sửa hội đồng</button>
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
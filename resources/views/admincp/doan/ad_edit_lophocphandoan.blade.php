@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Cập nhật lớp Đồ án</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ route('ad.postSuaLopHPDoAn', ['id' => $hpdoan->id]) }}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tên lớp học phần Đồ Án/Đề Án <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" value="<?php echo $hpdoan->tenlop?>" name="tenlop" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Học phần
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control" name="id_hocphan">
							<option>(Chọn)</option>
						<?php
							$hocphandoan = DB::select("SELECT `values` FROM table_hocphan_loai WHERE type = 1");
							
							
							$sql_hocphan = "SELECT * FROM table_hocphan WHERE id in (".$hocphandoan[0]->values.") ORDER BY tenhocphan ";
							$results_hocphan = DB::select( $sql_hocphan );
							foreach ($results_hocphan as $hp){
								if ($hp->id == $hpdoan->id_hocphan) $selected = " selected ";
								else $selected = "";
						?>	
						
							<option <?php echo $selected;?> value="<?php echo $hp->id;?>"><?php echo $hp->tenhocphan;?></option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giảng viên Hướng dẫn 1
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control"  name="id_gv">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
								if ($gv->id == $hpdoan->id_gv) $selected = " selected ";
								else $selected = "";
						?>	
						
							<option <?php echo $selected;?> value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giảng viên Hướng dẫn 2
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select  class="form-control"  name="id_gv2">
							<option>(Chọn)</option>
						<?php
							$sql_giangvien = "SELECT * FROM table_giangvien ORDER BY ten ";
							$results_giangvien = DB::select( $sql_giangvien );
							foreach ($results_giangvien as $gv){
								if ($gv->id == $hpdoan->id_gv2) $selected = " selected ";
								else $selected = "";
						?>	
						
							<option <?php echo $selected;?> value="<?php echo $gv->id;?>"><?php echo $gv->ten;?> (<?php echo $gv->chucdanh;?> <?php echo $gv->hodem;?> <?php echo $gv->ten;?>)</option>
						<?php
							}
						?>
						</select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tuần
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input value="<?php echo $hpdoan->tuan;?>" type="text" id="hocphan" name="tuan"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               
                        <input value="<?php echo $hpdoan->phong;?>" type="hidden" id="hocphan" name="phong"  class="form-control col-md-7 col-xs-12">
                        <input value="<?php echo $hpdoan->thu;?>" type="hidden" id="hocphan" name="thu" class="form-control col-md-7 col-xs-12">
                        <input value="<?php echo $hpdoan->tiet;?>" type="hidden" id="hocphan" name="tiet" class="form-control col-md-7 col-xs-12">
                 
               <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thời gian xác nhận
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
					
                        <input required type="datetime-local" id="hocphan" name="thoigianxacnhan"  class="form-control col-md-7 col-xs-12" value="<?php echo $hpdoan->thoigianxacnhan;?>">
						
						Thời gian xác nhận hiện tại: <?php echo $hpdoan->thoigianxacnhan;?>
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thời gian nộp
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input required type="datetime-local" id="hocphan" name="thoigiannop"  class="form-control col-md-7 col-xs-12"  value="<?php echo $hpdoan->thoigiannop;?>">
						Thời gian nộp báo cáo hiện tại: <?php echo $hpdoan->thoigiannop;?>
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Yêu cầu
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input value="<?php echo $hpdoan->yeucau;?>" type="text" id="hocphan" placeholder="uploads/2021/09/datn.pdf" name="yeucau"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Định hướng
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input value="<?php echo $hpdoan->dinhhuong;?>" type="text" id="hocphan"  placeholder="Đồ án tốt nghiệp|"  name="dinhhuong"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Cập nhật lớp đồ án</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop
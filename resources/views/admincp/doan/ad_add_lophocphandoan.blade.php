@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thêm lớp Đồ án</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.postThemLopHPDoAn') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tên lớp học phần Đồ Án/Đề Án <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="tenlop" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Học phần
                    </label>
					<div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
						<select required class="form-control" name="id_hocphan">
							<option>(Chọn học phần)</option>
						<?php
							
							$hocphandoan = DB::select("SELECT `values` FROM table_hocphan_loai WHERE type = 1");
							
							
							$sql_hocphan = "SELECT * FROM table_hocphan WHERE id in (".$hocphandoan[0]->values.") ORDER BY tenhocphan";
							$results_hocphan = DB::select( $sql_hocphan );
							foreach ($results_hocphan as $hp){
						?>	
						
							<option value="<?php echo $hp->id;?>"><?php echo $hp->tenhocphan;?></option>
						<?php
							}
						?>
						</select>
                    </div>
					<div class="col-md-2 col-sm-4 col-xs-12">
						<select required class="form-control" name="trongso">
							<option>(Chọn Trọng số)</option>
					
							<option value="1">Trong số hướng dẫn - bảo vệ: 1</option>
							<option value="0.3">Trong số hướng dẫn - bảo vệ: 0.3 | 0.7</option>
							<option value="0.5">Trong số hướng dẫn - bảo vệ: 0.5 | 0.5</option>
						
						</select>
                    </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giảng viên Hướng dẫn
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control"  name="id_gv">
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
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tuần
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="hocphan" name="tuan"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                        <input type="hidden" id="hocphan" name="phong"  class="form-control col-md-7 col-xs-12" value="_">
                        <input type="hidden" id="hocphan" name="thu" class="form-control col-md-7 col-xs-12" value="_">
                        <input type="hidden" id="hocphan" name="tiet" class="form-control col-md-7 col-xs-12" value="_">
                
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thời gian xác nhận
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="datetime-local" id="hocphan" name="thoigianxacnhan"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thời gian nộp
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="datetime-local" id="hocphan" name="thoigiannop"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Yêu cầu
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="hocphan" name="yeucau" placeholder="uploads/2021/09/datn.pdf" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Định hướng
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="hocphan" name="dinhhuong"  placeholder="Đồ án tốt nghiệp|"  class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Tạo lớp đồ án</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop
@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
				<h2>TINH CHỈNH ĐỢT ĐĂNG KÝ CỦA</h2>
				<form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
					<input type="hidden" name="_token" value="{!! csrf_token() !!}">
					<div class="form-group">
						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tên khóa <span class="required">*</span>
						</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<label>
							<b><?php
							$allkhoa = DB::select("SELECT * FROM table_khoahoc");
							foreach ($allkhoa as $k){
								if ($k->id == $item->khoahoc_id){
									echo "Khóa ".$k->tenkhoa." - ".$k->khoahoc;
									break;
								}
							}
							?></b></label>
						</div>
					</div>
					
					<div class="form-group">
						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tên ngành <span class="required">*</span>
						</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
							<label><b><?php
							$allkhoa = DB::select("SELECT * FROM table_nganh");
							foreach ($allkhoa as $k){
								if ($k->id == $item->nganh_id){
									echo $k->tennganh;
									break;
								}
							}
							?></b></label>
						</div>
					</div>
					<input type="hidden" name="id" value="<?php echo $item->id;?>" />
		
					<!-- editor -->
			











		<div class="row">
			<div class="col-md-4">
				<h2>Mốc Thời gian</h2>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Thời gian bắt đầu Combo<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<?php
						$datetime = new DateTime($item->thoigianbatdau);
						?>
							<input type="datetime-local" placeholder="yyyy-mm-dd" class="form-control" name="thoigianbatdau" value="<?php echo $datetime->format('Y-m-d\TH:i');?>">
						</div>
					</div>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Thời kết thúc  Combo<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<?php
						$datetime = new DateTime($item->thoigianketthuc);
						?>
							<input type="datetime-local" placeholder="yyyy-mm-dd" class="form-control" name="thoigianketthuc" value="<?php echo $datetime->format('Y-m-d\TH:i');?>">
						</div>
					</div>
					<hr/>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Thời gian bắt đầu toàn trường<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<?php
						$datetime = new DateTime($item->thoigiantoantruongbatdau);
						?>
							<input type="datetime-local"placeholder="yyyy-mm-dd" class="form-control" name="thoigiantoantruongbatdau" value="<?php echo $datetime->format('Y-m-d\TH:i');?>">
						</div>
					</div>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Thời kết thúc toàn trường<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<?php
						$datetime = new DateTime($item->thoigiantoantruongketthuc);
						?>
							<input type="datetime-local"placeholder="yyyy-mm-dd" class="form-control" name="thoigiantoantruongketthuc" value="<?php echo $datetime->format('Y-m-d\TH:i');?>">
						</div>
					</div>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Thời gian bắt đầu hiệu chỉnh<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<?php
						$datetime = new DateTime($item->thoigianhieuchinhbatdau);
						?>
							<input type="datetime-local" placeholder="yyyy-mm-dd" class="form-control" name="thoigianhieuchinhbatdau" value="<?php echo $datetime->format('Y-m-d\TH:i');?>">
						</div>
					</div>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Thời kết thúc hiệu chỉnh<span class="required">*</span></label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<?php
						$datetime = new DateTime($item->thoigianhieuchinhketthuc);
						?>
							<input type="datetime-local"placeholder="yyyy-mm-dd" class="form-control" name="thoigianhieuchinhketthuc" value="<?php echo $datetime->format('Y-m-d\TH:i');?>">
						</div>
					</div>

					
					
				</div>
				<div class="col-md-4">
					<h2>Phân phối học phần theo tiến độ đào tạo</h2>
					
					
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Các combo</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" class="form-control" id="array_combo" name="array_combo" value="<?php echo $item->array_combo;?>" />
						
						
						<br/>
						</div>
					</div>
					
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Các môn chung</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" class="form-control" id="array_monchung" name="array_monchung" value="<?php echo $item->array_monchung;?>" />
						</div>
					</div>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Các môn tự chọn</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" class="form-control" id="array_tuchon" name="array_tuchon" value="<?php echo $item->array_tuchon;?>" />
						 <span class="input-group-btn">
                            <button class="btn btn-primary" type="button" onclick="SelectName()">Chọn...</button>
                        </span>
						<script type="text/javascript">
						var popup;
						function SelectName() {
							popup = window.open("/admincp/tim-hoc-phan-tu-chon/<?php echo $item->khoahoc_id;?>-<?php echo $item->nganh_id;?>", "Popup", "width=400,height=9900"); 
							popup.focus();
						}
					</script>
						</div>
					</div>
					
					<hr/>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">HP toàn trường</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" class="form-control" id="array_toantruong" name="array_toantruong" value="<?php echo $item->array_toantruong;?>" />
						</div>
					</div>
					
				

					
				</div>
				<div class="col-md-4">
				<h2>Cấu hình tính chất của đợt đăng ký</h2>
				<div class="form-check">
						  <input class="form-check-input" type="checkbox" value="1" name="batbuoc_combo" id="flexCheckChecked" <?php echo $item->batbuoc_combo ? "checked" : "";?>/>
						  <label class="form-check-label" for="flexCheckChecked">Bắt buộc chọn nguyên combo</label>
						</div>
						<div class="form-check">
						  <input class="form-check-input" type="checkbox" value="1" name="chohoc_caithien" id="flexCheckChecked" <?php echo $item->chohoc_caithien ? "checked" : "";?>/>
						  <label class="form-check-label" for="flexCheckChecked">Cho phép học cải thiện</label>
						</div>
						<div class="form-check">
						  <input class="form-check-input" type="checkbox" value="1" name="dangkychung_combo" id="flexCheckChecked" <?php echo $item->dangkychung_combo ? "checked" : "";?>/>
						  <label class="form-check-label" title="Cho phép đăng ký HP xé lẻ với combo của nhóm khác, VD: 20CE đăng ký môn lẻ là 1 môn trong combo của 20IT" for="flexCheckChecked">Cho đăng ký các HP ngoài combo</label>
						</div>
						<hr/>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Server đăng ký</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" class="form-control" name="server2" value="<?php echo $item->server;?>" />
						

						</div>
					</div>
					<div class="form-group">
						<label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Ghi chú lớp</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" class="form-control" name="ghichu" value="<?php echo $item->ghichu;?>" />
						</div>
					</div>
				</div>
			</div>
			<div class="ln_solid"></div>
					<div class="form-group">
						<div class="col-md-12 col-sm-12 col-xs-12">
							<center><button type="submit" class="btn btn-success">Thay đổi</button></center>
							
						</div>
					</div>
					

				</form>
            </div>
        </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop
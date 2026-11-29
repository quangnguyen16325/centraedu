@extends('sv.sv_master')
@section('title', 'Báo cáo tình trạng covid')
@section('header')
@endsection
@section('content')
    <div class="row">
		<div class="col-md-1">
		&nbsp;
		</div>
		<div class="col-md-3">
			<img src="/public/images/covidsv.png" width="100%" />
		</div>
		<div class="col-md-6">
		<div class="alert alert-success">
			  <strong>Cập nhật thông tin</strong> 
			</div>
			
			
			<div style="padding:10px; margin:10px;color: #856404;background-color: #fff3cd;border-color: #ffeeba;">
			<b>Chú ý: </b>
			<br/>Sinh viên phải cập nhật chính xác thông tin về tình hình tiêm vaccine khi có sự thay đổi.<br/>
			Nếu cung cấp thông tin không chính xác sẽ bị xử lý theo Quy định !
			</div>

			
			<?php
			$covid = DB::select("SELECT * FROM table_sinhvien_tiemcovid WHERE masv = ?", [$ttSv->masv]);
			$mui1 = "";
			$mui2 = "";
			$mui3 = "";
			$khu1 = "";
			$khu2 = "";
			$khu3 = "";
			$khu4 = "";
			
			if ($covid != null){
				if ($covid[0]->lantiem == 1){
					$mui1 = " selected=selected ";
				}
				if ($covid[0]->lantiem == 2){
					$mui2 = " selected=selected ";
				}
				if ($covid[0]->lantiem == 3){
					$mui3 = " selected=selected ";
				}
				
				if ($covid[0]->vungnguyco == 1){
					$khu1 = " selected=selected ";
				}
				if ($covid[0]->vungnguyco == 2){
					$khu2 = " selected=selected ";
				}
				if ($covid[0]->vungnguyco == 3){
					$khu3 = " selected=selected ";
				}
				if ($covid[0]->vungnguyco == 4){
					$khu4 = " selected=selected ";
				}
				
			}
			?>
			<form action="" method="POST">
			{{ csrf_field() }}
			<div class="row">
				<div class="col-md-6">
			<h2>Đã tiêm:</h2> 
				<select name="lantiem" class="form-control">
					<option value="0">Chưa tiêm</option>
					<option value="1" <?php echo $mui1;?>>Tiêm mũi 1</option>
					<option value="2" <?php echo $mui2;?>>Tiêm mũi 2</option>
					<option value="3" <?php echo $mui3;?>>Tiêm mũi 3</option>
				</select>
				</div>
				<div class="col-md-6">
			
			<h2>Cấp độ vùng dịch: </h2>
				<select name="vungnguyco" class="form-control">
					<option value="0" <?php echo $khu1;?>>Cấp 1 - Nguy cơ thấp</option>
					<option value="2" <?php echo $khu2;?>>Cấp 2 - Nguy cơ trung bình</option>
					<option value="3" <?php echo $khu3;?>>Cấp 3 - Nguy cơ cao</option>
					<option value="4" <?php echo $khu4;?>>Cấp 4 - Nguy cơ nguy hiểm</option>
				</select>
				</div>
			</div>
				<br/>
			<center><input class="btn-lg btn btn-success" type="submit" name="submit" value="Lưu thông tin" /></center>
			</form>
		
		<?php
		if ($covid != null){
			?>
		<div style="text-align:right;"><b>* Đã tiêm mũi <?php echo $covid[0]->lantiem;?></b> (cập nhật : <?php echo $covid[0]->ngaycapnhat;?>)</div>
		<?php } ?>
		</div>
    </div>
@endsection

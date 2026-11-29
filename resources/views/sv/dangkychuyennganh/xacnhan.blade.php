@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
       
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        
		
	<div class="DangKy">
        
       
<style>
	option {font-weight:bold; color: #008000; font-size:15px;}
	option:disabled {
	  font-style: italic; color: #000;font-size:13px;
	}
</style>	
<div class="container">
	
	
	<h2>Nguyện vọng đăng ký chuyên ngành</h2>
	
	
	
		<input type="hidden" name="_token" value="{!! csrf_token() !!}" >
					
	
			<?php 
			
			$nganh = DB::select("SELECT * FROM table_nganh_chuyennganh");
			
			$dacodk = DB::select("SELECT * FROM table_nganh_chuyennganh_dangky WHERE masv=?", [$ttSv->masv]);
			
			if (count($dacodk) > 0) {	
				if ($dacodk[0]->nv1 != ""){
					?>
					<div class="row"><div class="">Nguyện vọng 1:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv1){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
				</b></div></div>
			<?php
				}
				
				if ($dacodk[0]->nv2 != ""){
					?>
					<div class="row"><div class="">Nguyện vọng 2:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv2){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</b></div></div>
			<?php
				}
				
				if ($dacodk[0]->nv3 != ""){
					?>
					<div class="row"><div class="">Nguyện vọng 3:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv3){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</b></div></div>
			<?php
				}
				
				if ($dacodk[0]->nv4 != ""){
					?>
					<div class="row"><div class="">Nguyện vọng 4:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv4){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</b></div></div>
			<?php
				}
				
				if ($dacodk[0]->nv5 != ""){
					?>
					<div class="row"><div class="">Nguyện vọng 5:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv5){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</b></div></div>
			<?php
				}
				
				if ($dacodk[0]->nv6 != ""){
					?>
					<div class="row"><div class="">Nguyện vọng 6:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv6){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</b></div></div>
			<?php
				}
			}
			?>
			<br/>
			<br/>
			Thời gian đăng ký: <i><?php echo $dacodk[0]->thoigianxacnhan;?></i>
			<br/>				
			<hr/>
			
			Sinh viên in phiếu đăng ký chuyên ngành (ký và ghi rõ họ tên), nộp về Khoa quản lý đào tạo.
			
			<a href="/sv/in-phieu-dang-ky-chuyen-nganh"><button class="btn btn-success">In phiếu đăng ký chuyên ngành</button></a>
			
			<?php
			if ($dacodk[0]->trangthai ==0){
				?>
				 
				<?php
				}else{
			?>
			<button class="btn btn-success" type="submit">Xác nhận đăng ký nguyện vọng và thứ tự chuyên ngành</button>
			<?php 
				}
				?>
	

    </div>
    </div>
    </div>
	
<style>
.ui-dialog {min-width: 700px }
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop
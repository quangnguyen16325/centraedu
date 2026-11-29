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
	
	
	<h2>Đăng ký chương trình đào tạo kỹ sư/cử nhân toàn cầu</h2>
	
	
	
		<input type="hidden" name="_token" value="{!! csrf_token() !!}" >
					
	
			<?php 
			
			$nganh = DB::select("SELECT * FROM table_nganh_chuyennganh");
			
			$dacodk = DB::select("SELECT * FROM table_nganh_chuyennganh_dangky WHERE masv=? AND dot = 2", [$ttSv->masv]);
			
			if (count($dacodk) > 0) {	
				if ($dacodk[0]->nv1 != ""){
					?>
					<div class="" style="padding:0px; margin:0px">Đăng ký chương trình:<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv1){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
				</b></div>
			
			<?php
				}
			}
			?>
			<br/>
			<br/>
			Thời gian đăng ký: <i><?php echo $dacodk[0]->thoigianxacnhan;?></i>
			<br/>				
			<hr/>
			
			Sau khi có thông báo quay trở lại học tập bình thường, sinh viên in phiếu đăng ký chương trình kỹ sư / cử nhân Toàn cầu (ký và ghi rõ họ tên), nộp về Khoa quản lý đào tạo.
			
			<a href="/sv/in-phieu-dang-ky-chuyen-nganh-GCP"><button class="btn btn-success">In phiếu đăng ký chương trình đào tạo kỹ sư toàn cầu</button></a>
			
			<?php
			if ($dacodk[0]->trangthai ==0){
				?>
				 
				<?php
				}else{
			?>
		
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
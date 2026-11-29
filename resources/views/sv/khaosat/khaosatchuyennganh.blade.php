@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <?php
  
	$dot = DB::table('table_dangkytinchi_dot')
		    ->where("namhoc", $nhHienhanh->id)
		    ->where("hocky", $nhHienhanh->hocky)
		    ->where("loaidangky", 2)
		    ->where("status", 1)
		    ->select('*')->first();
	
	if ($dot == null) die();
	
	
	$createdAt = Carbon::parse($dot->ngaybatdau);
	$createdEnd = Carbon::parse($dot->ngayketthuc);
	
		
  
  ?>
  
  
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Khảo sát đăng ký chuyên ngành - Thời gian khảo sát từ ngày <?php
		echo $createdAt->format('d/m/Y'); ?> đến <?php echo $createdEnd->format('d/m/Y'); ?>
       
					
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        Kết quả khảo sát đăng ký chuyên ngành có ý nghĩa rất quan trọng. Khoa sẽ tổ chức mở các lớp học phần theo định hướng chuyên nghành với số lượng đăng ký trên 30 sinh viên.
		

<?php
if(session()->get('saved') != ""){
	
	?>
	<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			<div class="alert alert-success">
			  <strong> <?php echo session()->get('saved');?></strong> 
			</div>
		</div>
	<?php
	session()->put('saved', null);
}
?>
	<div class="Khaosat">
        <?php
			$ketqua = DB::select("SELECT a.*, b.* FROM table_nganh_chuyennganh AS b,table_khaosat_chuyennganh AS a  WHERE a.id_chuyennganh = b.id AND a.masv = ?", [$ttSv->masv]);
			if (count($ketqua) > 0){
		?>
        <h2 style="color: #000; text-align:center">Chúc mừng bạn đã hoàn thành khảo sát. Kết quả khảo sát, bạn đã chọn <b><?php echo $ketqua[0]->tenChuyenNganh;?></b></h2>
		<?php
			}
		?>
       <hr/>
	   <?php
	   if (strpos($email, '20it') !== false) {
		  ?>
		<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			
			  <strong> Các chuyên ngành của Khoa Khoa học máy tính - Liên hệ FB: <a target="_blank" href="https://fb.com/cs.vku.udn.vn">https://fb.com/cs.vku.udn.vn</a> để được cố vấn chọn ngành</strong> 
			
		</div>
		<div class="container">
		<?php
			
			$khmt = DB::select("SELECT * FROM table_nganh_chuyennganh WHERE id_nganh=1");
			foreach($khmt as $item){
		?>
			
				<div class="col-md-3" style="border:solid 1px #CCC; padding:5px; cursor:pointer;">
					<div 
					<?php
					$check = DB::select("SELECT * FROM table_khaosat_chuyennganh WHERE masv = ? AND id_chuyennganh = ?", [$ttSv->masv, $item->id]);
					echo count($check) > 0 ? "style='background: #CCC;'" : "";
					?> 
					
					data-toggle="modal" data-target="#detail_<?php echo $item->id;?>"><u>Chuyên ngành</u> <br/>
					<b><?php echo $item->tenChuyenNganh;?></b>
					
					</div>
					
					<div class="modal fade" id="detail_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document" style="width:80%; height:600px">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel"><b style="text-transform:uppercase">CHI TIẾT CHUYÊN NGÀNH: <?php echo $item->tenChuyenNganh;?></b></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  
							<form action="{{route('gv.sendmail')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						  
							<div style="height:500px; overflow:auto">
								<?php echo $item->mota;?>
							</div>
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo";?>
							<a href="/sv/dang-ky-chuyen-nganh?id=<?php echo $item->id;?>">
								<button type="button" class="btn btn-success">Đăng ký chuyên ngành</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
				</div>
				
				
				
				
		<?php
			}
		?>
		
		</div>
		<br/>
		<center>
		Nếu sinh viên không chọn một trong các chuyên ngành trên thì vui lòng chọn Đăng ký ngành Công nghệ Thông tin (chung) <br/><a href="/sv/dang-ky-chuyen-nganh?id=11"><button class="btn btn-success">Chọn ngành CNTT chung</button></a></center>
		<hr/>
		<?php
	   }
	   ?>
		<br/><br/>
		<?php
		if (strpos($email, '20ce') !== false) {
			?>
		<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			
			  <strong> Các chuyên ngành của Khoa Kỹ thuật máy tính và điện tử - Liên hệ FB: <a target="_blank" href="https://fb.com/ce.vku.udn.vn">https://fb.com/ce.vku.udn.vn</a> để được cố vấn chọn ngành</strong> 
			
		</div>
		<div class="container">
		<?php
			$khmt = DB::select("SELECT * FROM table_nganh_chuyennganh WHERE id_nganh=2");
			foreach($khmt as $item){
		?>
			
				<div class="col-md-3" style="border:solid 1px #CCC; padding:5px; cursor:pointer;">
					<div 
					<?php
					$check = DB::select("SELECT * FROM table_khaosat_chuyennganh WHERE masv = ? AND id_chuyennganh = ?", [$ttSv->masv, $item->id]);
					echo count($check) > 0 ? "style='background: #CCC;'" : "";
					?> 
					
					data-toggle="modal" data-target="#detail_<?php echo $item->id;?>"><u>Chuyên ngành</u> <br/>
					<b><?php echo $item->tenChuyenNganh;?></b>
					
					</div>
					
					<div class="modal fade" id="detail_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document" style="width:80%">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel"><b style="text-transform:uppercase">CHI TIẾT CHUYÊN NGÀNH: <?php echo $item->tenChuyenNganh;?></b></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  
							<form action="{{route('gv.sendmail')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						  
							<div style="height:700px; overflow:auto">
								<?php echo $item->mota;?>
							</div>
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo";?>
							<a href="/sv/dang-ky-chuyen-nganh?id=<?php echo $item->id;?>">
								<button type="button" class="btn btn-success">Đăng ký chuyên ngành</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
				</div>
				
				
				
				
		<?php
			}
		?>
		
		</div>
		<br/>
		<center>
		Nếu sinh viên không chọn một trong các chuyên ngành trên thì vui lòng chọn Đăng ký ngành Công nghệ Kỹ thuật máy tính (chung) <br/><a href="/sv/dang-ky-chuyen-nganh?id=12"><button class="btn btn-success">Chọn ngành Công nghệ Kỹ thuật máy tính chung</button></a></center>
		<hr/>
		
		<br/><br/>
		<?php
		}
		if (strpos($email, '20ba') !== false) {
		?>
		<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			
			  <strong> Các chuyên ngành của Khoa Kinh tế số và Thương mại Điện tử - Liên hệ FB: <a target="_blank" href="https://fb.com/de.vku.udn.vn">https://fb.com/de.vku.udn.vn</a> để được cố vấn chọn ngành</strong> 
			
		</div>
		<div class="container">
		<?php
			$khmt = DB::select("SELECT * FROM table_nganh_chuyennganh WHERE id_nganh=3");
			foreach($khmt as $item){
		?>
			
				<div class="col-md-3" style="border:solid 1px #CCC; padding:5px; cursor:pointer;">
					<div 
					<?php
					$check = DB::select("SELECT * FROM table_khaosat_chuyennganh WHERE masv = ? AND id_chuyennganh = ?", [$ttSv->masv, $item->id]);
					echo count($check) > 0 ? "style='background: #CCC;'" : "";
					?> 
					
					data-toggle="modal" data-target="#detail_<?php echo $item->id;?>"><u>Chuyên ngành</u> <br/>
					<b><?php echo $item->tenChuyenNganh;?></b>
					
					</div>
					
					<div class="modal fade" id="detail_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document" style="width:80%">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel"><b style="text-transform:uppercase">CHI TIẾT CHUYÊN NGÀNH: <?php echo $item->tenChuyenNganh;?></b></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  
							<form action="{{route('gv.sendmail')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						  
							<div style="height:700px; overflow:auto">
								<?php echo $item->mota;?>
							</div>
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo";?>
							<a href="/sv/dang-ky-chuyen-nganh?id=<?php echo $item->id;?>">
								<button type="button" class="btn btn-success">Đăng ký chuyên ngành</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
				</div>
				
				
				
				
		<?php
			}
		?>
		
		</div>
		
		
		</div>
        <center>
		Nếu sinh viên không chọn một trong các chuyên ngành trên thì vui lòng chọn Đăng ký ngành Quản trị kinh doanh (chung) <br/><a href="/sv/dang-ky-chuyen-nganh?id=13"><button class="btn btn-success">Chọn ngành Quản trị kinh doanh chung</button></a></center>
		<hr/>
		<?php
		}
		?>
        
		
    
    </div>
    </div>
    </div>
	

  <!-- /top tiles -->
<!-- /page content -->
@stop
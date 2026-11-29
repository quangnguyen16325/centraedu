@section('pageTitle', 'Kết quả khảo sát đăng ký chuyên ngành')
@include('home.common.header') 

<div class="container">
    <div class="row">
        
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>
<link href="//daotao.vku.udn.vn/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="row">
		<div class="col-md-12">
			<h2>Kết quả khảo sát sự cần thiết của học phần</h2>
			
			- Tổng số sinh viên làm khảo sát: <?php echo count($soluong);?> / <?php echo count($tongsinhvien);?> sinh viên toàn trường
			<br/>
			<br/>
			
			
			
					<div class="alert alert-danger" role="alert">
					  <b>Các học phần đánh giá không cần thiết chi tiết</b>
					</div>
					
					
				
						   
							
					<table id="tuan" class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							<th>Mã SV</th>
							<th>Tên sinh viên</th>
							<th>Lớp sinh hoạt</th>
							<th>Học phần</th>
							
							<th>Thời gian đánh giá</th>
							<th>Ghi chú thêm</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
							<?php
							$i=0;
							
							foreach ($khongcan as $k){
								?>
								<tr>
								<td><?php echo ++$i;?></td>
								<td><?php echo $k->masv;?></td>
								<td></td>
								<td></td>
								<td><?php echo $k->tenhocphan;?></td>
								<td><?php echo $k->thoigiankhaosat;?></td>
								<td><?php echo $k->ghichu;?></td>
								</tr>
								<?php
							}
							?>
				
						</tbody>
					</table>
				
					<div class="alert alert-primary" role="alert">
					  <b>Các học phần đánh giá cần thiết chi tiết</b>
					</div>
					
					
				
						   
							
					<table id="tuan" class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							<th>Mã SV</th>
							<th>Tên sinh viên</th>
							<th>Lớp sinh hoạt</th>
							<th>Học phần</th>
							
							<th>Thời gian đánh giá</th>
							<th>Ghi chú thêm</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
							<?php
							$i=0;
							
							foreach ($can as $k){
								?>
								<tr>
								<td><?php echo ++$i;?></td>
								<td><?php echo $k->masv;?></td>
								<td></td>
								<td></td>
								<td><?php echo $k->tenhocphan;?></td>
								<td><?php echo $k->thoigiankhaosat;?></td>
								<td><?php echo $k->ghichu;?></td>
								</tr>
								<?php
							}
							?>
				
						</tbody>
					</table>
				
					<div class="alert alert-success" role="alert">
					  <b>Các học phần đánh giá rất cần thiết chi tiết</b>
					</div>
					
					
				
						   
							
					<table id="tuan" class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							<th>Mã SV</th>
							<th>Tên sinh viên</th>
							<th>Lớp sinh hoạt</th>
							<th>Học phần</th>
							
							<th>Thời gian đánh giá</th>
							<th>Ghi chú thêm</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
							<?php
							$i=0;
							
							foreach ($ratcan as $k){
								?>
								<tr>
								<td><?php echo ++$i;?></td>
								<td><?php echo $k->masv;?></td>
								<td></td>
								<td></td>
								<td><?php echo $k->tenhocphan;?></td>
								<td><?php echo $k->thoigiankhaosat;?></td>
								<td><?php echo $k->ghichu;?></td>
								</tr>
								<?php
							}
							?>
				
						</tbody>
					</table>
			
		</div>
	</div>
  </div>

  <script type="text/javascript">

    

      $(document).ready(function(){
      });
  </script>

 
  <!-- /top tiles -->
<!-- /page content -->
</div>
</div>
@include('home.common.footer') 
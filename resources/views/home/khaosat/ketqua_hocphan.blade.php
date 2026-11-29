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
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="row">
		<div class="col-md-12">
			<h2>Kết quả khảo sát sự cần thiết của học phần</h2>
			
			- Tổng số sinh viên làm khảo sát: <?php echo count($soluong);?> / <?php echo count($tongsinhvien);?> sinh viên toàn trường
			
			
			<br/>
			<br/>
			
			<div class="alert alert-warning" role="alert">
			Các học phần đánh giá của Ngành CNTT và CNKTMT
			</div>
			
				<table id="tuan" class="table table-striped jambo_table bulk_action">
				  <thead>
				  <tr>
					<th>STT</th>
					<th>Tên Học phần</th>
					<th>Không cần</th>
					<th>Cần</th>
					<th>Rất Cần</th>
					<th>Chi tiết</th>
				   </tr>
				   </thead>
				   <tbody class="lophocphan">
					<?php
					$i=0;
					
					foreach ($hocphan_it as $hp){
						
						?>
						<tr>
							<td><?php echo ++$i;?></td>
							<td><?php echo $hp->tenhocphan;?></td>
							<td>
							<?php
							foreach ($khongcan_it as $kc_it){
								if ($kc_it->hocphan_id == $hp->hocphan_id){
									echo $kc_it->count;
									break;
								}
							}
							?>
							</td>
							<td>
							<?php
							foreach ($can_it as $c_it){
								if ($c_it->hocphan_id == $hp->hocphan_id){
									echo $c_it->count;
									break;
								}
							}
							?>
							</td>
							<td>
							<?php
							foreach ($ratcan_it as $rc_it){
								if ($rc_it->hocphan_id == $hp->hocphan_id){
									echo $rc_it->count;
									break;
								}
							}
							?>
							</td>
							<td><a href="/khao-sat-hoc-phan-chi-tiet?hocphan_id=<?php echo $hp->hocphan_id;?>"><button class="btn btn-success">Chi tiết các phiếu khảo sát</button></a></td>
							<td></td>
						</tr>
						<?php
					}
					?>
				   </tbody>
				  </table>
			
			
			<div class="alert alert-warning" role="alert">
			Các học phần đánh giá của Ngành Quản trị kinh doanh
			</div>
			
				<table id="tuan" class="table table-striped jambo_table bulk_action">
				  <thead>
				  <tr>
					<th>STT</th>
					<th>Tên Học phần</th>
					<th>Không cần</th>
					<th>Cần</th>
					<th>Rất Cần</th>
				   </tr>
				   </thead>
				   <tbody class="lophocphan">
					<?php
					$i=0;
					
					foreach ($hocphan_ba as $hp){
						
						?>
						<tr>
							<td><?php echo ++$i;?></td>
							<td><?php echo $hp->tenhocphan;?></td>
							<td>
							<?php
							foreach ($khongcan_ba as $kc_it){
								if ($kc_it->hocphan_id == $hp->hocphan_id){
									echo $kc_it->count;
									break;
								}
							}
							?>
							</td>
							<td>
							<?php
							foreach ($can_ba as $c_it){
								if ($c_it->hocphan_id == $hp->hocphan_id){
									echo $c_it->count;
									break;
								}
							}
							?>
							</td>
							<td>
							<?php
							foreach ($ratcan_ba as $rc_it){
								if ($rc_it->hocphan_id == $hp->hocphan_id){
									echo $rc_it->count;
									break;
								}
							}
							?>
							</td>
							<td></td>
							<td></td>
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
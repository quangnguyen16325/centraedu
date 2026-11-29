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
<link href="http://daotao.vku.udn.vn/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="row">
		<div class="col-md-12">
			<h2>Kết quả khảo sát chuyên ngành</h2>
			
			<table id="tuan" class="table table-striped jambo_table bulk_action">
				  <thead>
				  <tr>
					<th>STT</th>
					<th>Chuyên Ngành</th>
					<th>Ngành</th>
					<th style=" text-align:center">Số đăng ký</th>
					<th style=" text-align:center">Chi tiết</th>
					</tr>
				  </thead>

				  <tbody class="lophocphan">
				  
			<?php
			$i=0;
			$ketqua = DB::select('SELECT COUNT(a.id) as count, b.tenChuyenNganh, b.id_nganh FROM table_khaosat_chuyennganh AS a, table_nganh_chuyennganh AS b WHERE a.id_chuyennganh = b.id  GROUP BY a.id_chuyennganh');
			foreach ($ketqua as $kq){
				?>
				<tr>
					<td><?php echo ++$i;?></td>
					<td><?php echo $kq->tenChuyenNganh;?></td>
					<td>
					<?php 
					if ($kq->id_nganh == 1) echo "Công nghệ Thông tin";
					if ($kq->id_nganh == 2) echo "Công nghệ Kỹ thuật máy tính";
					if ($kq->id_nganh == 3) echo "Quản trị kinh doanh";
					
					?>
					</td>
					<td style="text-align:center"><?php echo $kq->count;?></td>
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
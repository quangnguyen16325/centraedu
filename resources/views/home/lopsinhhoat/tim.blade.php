@section('pageTitle', 'Danh sách lớp sinh hoạt K21')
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
    <div class="x_panel">
      <div class="x_title row">
        <?php

		
		$db = DB::select("SELECT a.*, b.* FROM table_sinhvien AS a, table_lopsh AS b WHERE b.id = a.lopsh_id AND (b.khoahoc_id = 9 OR b.khoahoc_id = 10) AND a.ten =  ? ",[$ten]);
		if (count($db) == 0) die();
		?>
			 
			<div class="col-md-5">
			<h2>Tìm Sinh viên K21 có tên "<?php echo $ten;?>"</h2>
			</div>
			<div class="col-md-7 row" style="float:right">
				<form action="/tim-lop-sinh-hoat">
				<button type="submit" style="float:right;margin-top:-5px" class="tim btn btn-lg btn-success">Tìm</button>
				<input  style="float:right"type="text" name="ten" 
				class=" form-control col-md-2" placeholder="Tìm theo Tên sinh viên" />
				</form>
			</div>
			
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table  style="margin-top:-20px;" id="datatable-buttons" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Họ đêm</th>
            <th>Tên</th>  <th>Mã sv</th>
            <th>Ngày sinh</th>
            <th>Giới tính</th>
            <th width="20%">Tên lớp sinh hoạt</th>
            <th>Ghi chú</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
			<?php
				$i=0;
				foreach ($db as $d){
					?>
						<tr>
						<td><?php echo ++$i;?></td>
						<td><?php echo $d->hodem;?></td>
						<td><?php echo $d->ten;?></td>
						<td><?php echo $d->masv;?></td>
						<td><?php echo $d->ngaysinh;?></td>
						<td><?php echo $d->gioitinh ? "Nữ" : "Nam";?></td>
						<td><?php echo $d->tenlop;?></td>
						<td>Đang cập nhật</td>
						</tr>
					<?php
				}
			?>
          </tbody>
		</table>
  </div>
  <!-- /top tiles -->
<!-- /page content -->
</div>
</div>
@include('home.common.footer') 
@section('pageTitle', 'Tìm thời gian trống')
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
		<div class="col-md-4">
			<h2>Danh sách giảng viên</h2>
			
			<table id="tuan" class="table table-striped jambo_table bulk_action">
				  <thead>
				  <tr>
					<th>STT</th>
					<th>Họ tên</th>
					<th style=" text-align:center">Chọn</th>
					</tr>
				  </thead>

				  <tbody class="lophocphan">
				  <?php
				  $i=0;
				  foreach($dsgv as $gv){
					  $i++;
				  ?>
					  <tr>
						<td><?php echo $i;?></td>
						<td title="<?php echo $gv->tendonvi;?>"><?php echo $gv->chucdanh." ".$gv->hodem. " ".$gv->ten;?></td>
						<td>
							<a href="/thoi-khoa-bieu/chon-gv-tim-thoi-gian-trong?id=<?php echo $gv->id_gv;?>"><button class="btn btn-primary">Chọn</button></a>
						</td>
					  </tr>
				  <?php
				  }
				  ?>
				  </tbody>
			</table>
		</div>
		<div class="col-md-8">
			<h2>Thời gian trống</h2> 
			<select class="form-control  col-md-6" style="width:50% !important">
			<?php
			for($i=$tuanhientai; $i<30; $i++){
				?>
				<option value="<?php echo $i;?>">Tuần <?php echo $i;?>
				<?php
				$bd = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 7*60*60;
				$kt = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 7*60*60;
				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
				?>
				</option>
				<?php
			}
			?>
			</select>
			<hr/>
			<h2>Giảng viên đã chọn</h2> 
			<a href="/thoi-khoa-bieu/chon-gv-tim-thoi-gian-trong?id=empty"><button style="float:right" class="btn btn-danger">Xóa tất cả chọn GV</button></a>
			
			<table id="tuan" class="table table-striped jambo_table bulk_action">
				  <thead>
				  <tr>
					<th>STT</th>
					<th>Họ tên</th>
					<th style=" text-align:center">Xóa</th>
					</tr>
				  </thead>

				  <tbody class="lophocphan">
				  <?php
				  $i=0;
				  
					foreach($gvs as $gv){
					  $i++;
				  ?>
					  <tr>
						<td><?php echo $i;?></td>
						<td><?php echo $gv->chucdanh." ".$gv->hodem. " ".$gv->ten;?></td>
						<td align="center">
							<a href="/thoi-khoa-bieu/chon-gv-tim-thoi-gian-trong?remove_id=<?php echo $gv->id_gv;?>"><button class="btn btn-danger">Xóa chọn</button></a>
						</td>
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
@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->


<div class="row">
  <div class="col-md-6 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
          <h2>Các biểu phí hiện có</h2>
          <div class="clearfix"></div>
        </div>
    
	<script type="text/javascript">
			var popup;
			function SelectName(url) {
				
				popup = window.open(url, "Popup", "width=800,height=9900"); 
				popup.focus();
			}
		</script>
    <table id="" class="table table-striped table-bordered">
		<thead>
			<tr>
			  <th>STT</th>
			  <td>Hình thức - chương trình</td>
			  <td>Học kỳ</td>
			  <td>Khóa học</td>
			  <td>Ngành</td>
			  <td width="20%">Đơn giá / TC</td>
			  
			</tr>
		  </thead>
		  <tbody>
				<?php
					$i=0;
					$linhvuc = "";
					foreach($chitiet as $ct){
						if ($ct->aghichu != "") {
							
						}
						if ($ct->linhvuc != $linhvuc){
							$linhvuc = $ct->linhvuc;
							$i = 0;
							?>
							<tr>
					<td colspan="7" align="center" style="font-weight:bold; background-color: #f0f0f0; font-size: 16px;">
					<?php echo $ct->ten_linhvuc;?>
					</td>
							</tr>
							<?php
						}
						?>
						<tr <?php if($ct->hocky == 2) echo 'style="background-color: #f9f9f9;"'; ?>>
						  <th><?php echo ++$i;?></th>
						  <td><?php echo $ct->tenHinhThuc;?></td>
						  <td align="center" <?php if($ct->hocky == 2) echo 'style="color: blue; font-weight: bold;"'; ?>>HK <?php echo $ct->hocky;?></td>
						  <td>Khóa <?php echo $ct->khoahoc;?></td>
						  <td><?php echo $ct->tennganh;?></td>
						  <td>
						  <span class="span-<?php echo $ct->aid;?>"><?php echo number_format($ct->dongia_hocmoi);?>&nbsp; <i onclick="$(this).parent().hide();$('.text-<?php echo $ct->aid;?>').show();" style="cursor:pointer;" class="fa fa-edit"></i></span>
						  <div style="display:none" class="text-<?php echo $ct->aid;?>">
						  <input class="form-control value-<?php echo $ct->aid;?>" style="float:left; margin-right:10px;width:80px" type="text" value="<?php echo $ct->dongia_hocmoi;?>" />
						  
						  <button style="float:left" onclick="capnhat('<?php echo $ct->aid;?>')" class="btn btn-success">Cập nhật</button>
						  </div>
						  <a onclick='SelectName("/admincp/hoc-phi/xemdongia_ds/<?php echo $ct->id_khoahoc;?>-<?php echo $ct->alinhvuc;?>")'><button style="float:left" class="btn btn-primary">Danh sách</button></a></a>
						  </td>
						  
						</tr>
						<?php
					}
				?>
		  </tbody>
	</table>
	<script>
	function capnhat(id){
		price = $(".value-"+id).val();
		a = confirm("Bạn có chắc chắn xác nhận đơn giá mới là "+price+" đ đúng không?");
		if (a){
			
			$.ajax({
				url: "{{URL::to('/admincp/hoc-phi/capnhat_dongia')}}",
				type: 'GET',
				data:{id:id, price:price},
			
			}).done(function(data) {
				if (data != null) {
					alert("Đã cập nhật thành công");
					location.reload();
				} 
			});

		}
	}
	</script>
	</div>
	</div>
	<div class="col-md-6 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
          <h2>PDF</h2>
          <div class="clearfix"></div>
        </div>
		<?php
		if ($pdf != null){
		?>
		<iframe src="https://docs.google.com/viewer?embedded=true&url=<?php echo $pdf[0]->ghichu;?>" width="100%" height="1000"></iframe>
		<?php } ?>
        <div class="x_title">
          <h2>Các chương trình - hình thức học</h2>
          <div class="clearfix"></div>
        </div>
    
	
    <table id="" class="table table-striped table-bordered">
		<thead>
			<tr>
			  <th>STT</th>
			  <td>Hình thức - chương trình</td>
			  
			  <td>Thao tác</td>
			</tr>
		  </thead>
		  <tbody>
				<?php
					//$chitiet = DB::select("SELECT * FROM table_khungchuongtrinh_htdaotao");
					$i=0;
					foreach($trainingTypes as $ct){
						?>
						<tr>
						  <th><?php echo ++$i;?></th>
						  <td><?php echo $ct->tenHinhThuc;?></td>
						  
						  <td>
						  
							  <a href="/admincp/hoc-phi/xemdongia_khoahoc?id_htdaotao=<?php echo $ct->id;?>"><button class="btn btn-success">Cập nhật đơn giá</button></a>
							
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
@stop
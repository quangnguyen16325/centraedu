@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')


@section('content')
    <!-- page content -->
	<link rel="stylesheet" href="/public/css/select2.min.css" />

	
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Thay đổi GVCN</h2>
				</div>
            </div>
			
			
			<div class="row">
				<div class="col-md-4">
				GVCN hiện tại <?php
				echo ($lopsh->tenlop);
				?> là: 
				<b>
				<?php 
				if ($lopsh->gv_id == "") {
					
					echo "<span style='color:red'>Chưa có</span>";
				}else{
					
					?>
					<input type="hidden" id="gv_id" value="<?php echo $lopsh->gv_id;?>" />
					<?php
					$select = DB::select("SELECT chucdanh, hodem, ten FROM table_giangvien WHERE id = ?", [$lopsh->gv_id]);
					if ($select != null){
						echo $select[0]->chucdanh." ".$select[0]->hodem." ".$select[0]->ten;
					}
				}
				?></b>
				<br/>
				<br/>
				Cập nhật GVCN<br/>
				<select id="gv_id2" size="15">
				<option>Không có</option>
					<?php
					$select = DB::select("SELECT id, chucdanh, hodem, ten FROM table_giangvien WHERE is_gv = true");
					foreach ($select as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->chucdanh.". ".$sv->hodem." ".$sv->ten;?></option>	
						<?php
					}
					?>
				</select>
			
				</div>
				
			</div>
			<br/>
			<input type="hidden" id="id" value="<?php echo $id;?>" />
			
			<button onclick="insert()" class="btn btn-success">Cập nhật</button>
        </div>

<script src="/public/js/select2.min.js"></script>
<script>
	$("#loptruong").select2( {
	placeholder: "Chọn lớp trưởng",
	allowClear: true
	} );
	
	
	function insert(){
		var id = $("#gv_id2" ).val();
		
		url =  '/chunhiem/thaydoi-gvcn/<?php echo $id;?>/'+id;
		
		window.location.replace(url);
	}
</script>
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop
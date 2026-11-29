@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')


@section('content')
    <!-- page content -->
	<link rel="stylesheet" href="/public/css/select2.min.css" />

	
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Ban cán sự lớp</h2>
				</div>
            </div>
			
			
			<div class="row">
				<div class="col-md-4">
				Lớp trưởng của lớp <?php
				echo ($lopsh->tenlop);
				?> là: 
				<b>
				<?php 
				$role = DB::table('table_lopsh_roles')
					->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
					->where('table_lopsh_roles.lopsh_id', $id)
					->where('table_lopsh_roles.role_id', 1)
					->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
					->first();

				if (!$role) {
					echo "<span style='color:red'>Chưa có</span>";
				} else {
					?>
					<input type="hidden" id="loptruong_" value="<?php echo $role->id;?>" />
					<?php
					echo $role->hodem." ".$role->ten;
				}
				?></b>
				<br/>
				<br/>
				Cập nhật lớp trưởng<br/>
				<select id="loptruong" size="15">
				<option>Không có</option>
					<?php
					foreach ($dssvlsh as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->hodem." ".$sv->ten;?></option>	
						<?php
					}
					?>
				</select>
			
				</div>
				
				<div class="col-md-4">
				Lớp phó 1 của lớp <?php
				echo ($lopsh->tenlop);
				?> là:
				<b>
				<?php 
				// For simplicity, we assume role_id 2 is used multiple times for vice leaders. 
				// We'll take the first one as vice 1 and second as vice 2.
				$vices = DB::table('table_lopsh_roles')
					->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
					->where('table_lopsh_roles.lopsh_id', $id)
					->where('table_lopsh_roles.role_id', 2)
					->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
					->get();

				if ($vices->isEmpty()) {
					echo "<span style='color:red'>Chưa có</span>";
				} else {
					$vice1 = $vices->first();
					?>
					<input type="hidden" id="loppho1_" value="<?php echo $vice1->id;?>" />
					<?php
					echo $vice1->hodem." ".$vice1->ten;
				}
				?></b>
			
				<br/>
				<br/>
				Cập nhật lớp phó 1<br/>
				<select id="loppho1" size="15">
					<option>Không có</option>
					<?php
					foreach ($dssvlsh as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->hodem." ".$sv->ten;?></option>	
						<?php
					}
					?>
				</select>
			
				</div>
				
				<div class="col-md-4">
				Lớp phó 2 của lớp <?php
				echo ($lopsh->tenlop);
				?> là:
				<b>
				<?php 
				if ($vices->count() < 2) {
					echo "<span style='color:red'>Chưa có</span>";
				} else {
					$vice2 = $vices[1];
					?>
					<input type="hidden" id="loppho2_" value="<?php echo $vice2->id;?>" />
					<?php
					echo $vice2->hodem." ".$vice2->ten;
				}
				?></b>
			
				<br/>
				<br/>
				Cập nhật lớp phó 2<br/>
				<select id="loppho2" size="15">
				<option>Không có</option>
					<?php
					foreach ($dssvlsh as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->hodem." ".$sv->ten;?></option>	
						<?php
					}
					?>
				</select>
			
				</div>
			</div>
			
			
			
			<div class="row">
				<div class="col-md-4">
				Bí thư của lớp <?php
				echo ($lopsh->tenlop);
				?> là: 
				<b>
				<?php 
				$role = DB::table('table_lopsh_roles')
					->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
					->where('table_lopsh_roles.lopsh_id', $id)
					->where('table_lopsh_roles.role_id', 3)
					->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
					->first();

				if (!$role) {
					echo "<span style='color:red'>Chưa có</span>";
				} else {
					?>
					<input type="hidden" id="bithu_" value="<?php echo $role->id;?>" />
					<?php
					echo $role->hodem." ".$role->ten;
				}
				?></b>
				<br/>
				<br/>
				Cập nhật bí thư<br/>
				<select id="bithu" size="15">
				<option>Không có</option>
					<?php
					foreach ($dssvlsh as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->hodem." ".$sv->ten;?></option>	
						<?php
					}
					?>
				</select>
			
				</div>
				
				<div class="col-md-4">
				Phó bí thư của lớp <?php
				echo ($lopsh->tenlop);
				?> là:
				<b>
				<?php 
				$role = DB::table('table_lopsh_roles')
					->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
					->where('table_lopsh_roles.lopsh_id', $id)
					->where('table_lopsh_roles.role_id', 4)
					->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
					->first();

				if (!$role) {
					echo "<span style='color:red'>Chưa có</span>";
				} else {
					?>
					<input type="hidden" id="pbt1_" value="<?php echo $role->id;?>" />
					<?php
					echo $role->hodem." ".$role->ten;
				}
				?></b>
			
				<br/>
				<br/>
				Cập nhật Phó bí thư<br/>
				<select id="pbt1" size="15">
					<option>Không có</option>
					<?php
					foreach ($dssvlsh as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->hodem." ".$sv->ten;?></option>	
						<?php
					}
					?>
				</select>
			
				</div>
				
				<div class="col-md-4">
				Ủy viên lớp <?php
				echo ($lopsh->tenlop);
				?> là:
				<b>
				<?php 
				$role = DB::table('table_lopsh_roles')
					->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
					->where('table_lopsh_roles.lopsh_id', $id)
					->where('table_lopsh_roles.role_id', 5)
					->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
					->first();

				if (!$role) {
					echo "<span style='color:red'>Chưa có</span>";
				} else {
					?>
					<input type="hidden" id="bt2_" value="<?php echo $role->id;?>" />
					<?php
					echo $role->hodem." ".$role->ten;
				}
				?></b>
			
				<br/>
				<br/>
				Cập nhật phó bí thư<br/>
				<select id="pbt2" size="15">
				<option>Không có</option>
					<?php
					foreach ($dssvlsh as $sv){
						?>
						<option value="<?php echo $sv->id;?>"><?php echo $sv->hodem." ".$sv->ten;?></option>	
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
	
	$("#loppho1").select2( {
	placeholder: "Chọn lớp phó 1",
	allowClear: true
	} );
	
	$("#loppho2").select2( {
	placeholder: "Chọn lớp phó 2",
	allowClear: true
	} );
	
	
	$("#bithu").select2( {
	placeholder: "Chọn Bí thư",
	allowClear: true
	} );
	
	$("#pbt1").select2( {
	placeholder: "Chọn Phó bí thư",
	allowClear: true
	} );
	
	$("#pbt2").select2( {
	placeholder: "Chọn Ủy viên",
	allowClear: true
	} );
	
	function insert(){
		var id = $("#id" ).val();
		var loptruong = $("#loptruong option:selected" ).val();
		var loppho1 = $("#loppho1 option:selected" ).val();
		var loppho2 = $("#loppho2 option:selected" ).val();
		
		var bithu = $("#bithu option:selected" ).val();
		var pbt1 = $("#pbt1 option:selected" ).val();
		var pbt2 = $("#pbt2 option:selected" ).val();
		
		if (loptruong == "" || typeof loptruong === "undefined"){
			loptruong = $("#loptruong_").val();
		}
		
		if (loppho1 == "" || typeof loppho1 === "undefined"){
			loppho1 = $("#loppho1_").val();
		}
		
		if (loppho2 == "" || typeof loppho2 === "undefined"){
			loppho2 = $("#loppho2_").val();
		}
		
		if (bithu == "" || typeof bithu === "undefined"){
			bithu = $("#bithu_").val();
		}
		
		if (pbt1 == "" || typeof pbt1 === "undefined"){
			loppho1 = $("#pbt1_").val();
		}
		
		if (pbt2 == "" || typeof pbt2 === "undefined"){
			pbt2 = $("#pbt2_").val();
		}
		
		idbancansu = "_"+loptruong+"_"+loppho1+"_"+loppho2+"|_"+bithu+"_"+pbt1+"_"+pbt2+"_";
		
		url =  "/chunhiem/cap-nhat-ban-can-su/"+id+"-"+idbancansu;
		window.location.replace(url);
	}
</script>
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop
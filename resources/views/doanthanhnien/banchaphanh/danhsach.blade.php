@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')


@section('content')
    <!-- page content -->
	<link rel="stylesheet" href="/public/css/select2.min.css" />

	
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Ban chấp hành chi Đoàn</h2>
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
					->where('table_lopsh_roles.role_id', 3)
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
				Cập nhật Bí thư<br/>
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
				Phó bí thư 1 của lớp <?php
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
					<input type="hidden" id="loppho1_" value="<?php echo $role->id;?>" />
					<?php
					echo $role->hodem." ".$role->ten;
				}
				?></b>
			
				<br/>
				<br/>
				Phó bí thư 2<br/>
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
					<input type="hidden" id="loppho2_" value="<?php echo $role->id;?>" />
					<?php
					echo $role->hodem." ".$role->ten;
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
			<br/>
			<input type="hidden" id="id" value="<?php echo $id;?>" />
			
			<button onclick="insert()" class="btn btn-success">Cập nhật</button>
        </div>

<script src="/public/js/select2.min.js"></script>
<script>
$("#loptruong").select2( {
	placeholder: "Chọn Bí thư",
	allowClear: true
	} );
	
	$("#loppho1").select2( {
	placeholder: "Chọn phó bí thư 1",
	allowClear: true
	} );
	
	$("#loppho2").select2( {
	placeholder: "Chọn ủy viên",
	allowClear: true
	} );
	
	function insert(){
		var id = $("#id" ).val();
		var loptruong = $("#loptruong option:selected" ).val();
		var loppho1 = $("#loppho1 option:selected" ).val();
		var loppho2 = $("#loppho2 option:selected" ).val();
		
		if (loptruong == "" || typeof loptruong === "undefined"){
			loptruong = $("#loptruong_").val();
		}
		
		if (loppho1 == "" || typeof loppho1 === "undefined"){
			loppho1 = $("#loppho1_").val();
		}
		
		if (loppho2 == "" || typeof loppho2 === "undefined"){
			loppho2 = $("#loppho2_").val();
		}
		
		idbancansu = "_"+loptruong+"_"+loppho1+"_"+loppho2+"_";
		
		url =  "/doanthanhnien/cap-nhat-ban-chap-hanh/"+id+"-"+idbancansu;
		
		window.location.replace(url);
	}
</script>
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop
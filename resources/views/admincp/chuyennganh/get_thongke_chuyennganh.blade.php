@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kế đăng ký chuyên ngành
          
          </small>
		  </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Ngành</th>
            <th>NV1</th>
            <th>NV2</th>
            <th>NV3</th>
            <th>NV4</th>
            <th>NV5</th>
            <th>NV6</th>
			</tr>
          </thead>

			<tbody>
				<?php
				$i=0;
				$nganh = DB::select("SELECT * FROM table_nganh_chuyennganh WHERE id <11 AND id != 8");
				
				foreach ($nganh as $n){
					?>
					<tr>
					<td><?php echo ++$i;?></td>
					<td><?php echo $n->tenChuyenNganh;?></td>
					<td>
					<?php
						$nv1 = DB::select("SELECT id FROM table_nganh_chuyennganh_dangky WHERE nv1 = ".$n->id);
						echo count($nv1);
					?>
					</td>
					<td><?php
						$nv1 = DB::select("SELECT id FROM table_nganh_chuyennganh_dangky WHERE nv2 = ".$n->id);
						echo count($nv1);
					?></td>
					<td><?php
						$nv1 = DB::select("SELECT id FROM table_nganh_chuyennganh_dangky WHERE nv3 = ".$n->id);
						echo count($nv1);
					?></td>
					<td><?php
						$nv1 = DB::select("SELECT id FROM table_nganh_chuyennganh_dangky WHERE nv4 = ".$n->id);
						echo count($nv1);
					?></td>
					<td><?php
						$nv1 = DB::select("SELECT id FROM table_nganh_chuyennganh_dangky WHERE nv5 = ".$n->id);
						echo count($nv1);
					?></td>
					<td><?php
						$nv1 = DB::select("SELECT id FROM table_nganh_chuyennganh_dangky WHERE nv6 = ".$n->id);
						echo count($nv1);
					?></td>
					</tr>
					<?php
				}
				?>
          </tbody>
        </table>
		
		<button class="btn btn-warning">Thống kê sinh viên chưa đăng ký</button>
		<button class="btn btn-success">Xuất dữ liệu lọc ảo</button>
      </div>
	
   
	
	
    </div>
  </div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
(function ($) {
				
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 
					 $(".ui-dialog").remove();
					 hp = $(this).attr("id");
					 
					 $('#dialog'+hp).dialog();
					return false;
				 }
		});
		})(jQuery);
		</script>
<style>
.ui-dialog {min-width: 700px }
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}

.badge-success {
    color: #fff;
    background-color: #28a745;
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop
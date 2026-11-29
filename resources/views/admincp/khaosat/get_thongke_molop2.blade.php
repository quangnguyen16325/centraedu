@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Thống kê mở lớp
			</h2>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<p class="text-muted font-13 m-b-30">

			</p>
			<?php
			echo "<div style='clear:both'>";
			foreach ($thongke as $t) {
				echo "<div style='height:200px; overflow:auto; width:30%; margin-bottom:20px; float:left'>";
				echo "<h3><center>" . $t->tenhocphan . "</center></h3><button id='" . $t->id . "' class='mailf btn btn-danger'>Mail F</button><button id='" . $t->id . "' class='maild btn btn-warning'>Mail D</button><br/>";

				foreach ($t->chitiet as $c) {
					echo " -" . $c->masv . " " . $c->diemchu . " " . $c->diemt10 . "<br/>";
				}
			?>
				<span style="display:none" id="d_<?php echo $t->id; ?>">
					<?php
					foreach ($t->d_array as $d1) {
						echo $d1 . ",";
					}
					?>
				</span>
				<span style="display:none" id="f_<?php echo $t->id; ?>">
					<?php
					foreach ($t->f_array as $d1) {
						echo $d1 . ",";
					}
					?>
				</span>
			<?php
				echo "</div>";
			}
			echo "</div>";
			?>
		</div>




	</div>
</div>
<script>
	$(document).ready(function() {
		$(".mailf").click(function() {
			id = $(this).attr("id");
			list_masv = $("#f_" + id).html();
			window.open('/gv/ajax-chuyen-masv-to-email?list_masv=' + list_masv);

		});
		$(".maild").click(function() {
			id = $(this).attr("id");
			list_masv = $("#d_" + id).html();
			window.open('/gv/ajax-chuyen-masv-to-email?list_masv=' + list_masv);

		});
	});
</script>

<!-- /top tiles -->
<!-- /page content -->
@stop
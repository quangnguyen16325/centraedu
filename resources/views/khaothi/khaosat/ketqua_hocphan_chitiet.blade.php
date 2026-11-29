@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<div class="container">
	<div class="row">

		<!-- page content -->
		<!-- top tiles -->
		<?php
		$tuanhientai = $currentWeek;
		?>
		<link href="//daotao.vku.udn.vn/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="row">
				<div class="col-md-12 row">
					<h2>Kết quả khảo sát sự cần thiết của học phần <?php echo $tenlop; ?></h2>

					- Tổng số sinh viên làm khảo sát: <?php echo count($can) + count($khongcan) + count($ratcan); ?>
					<br />
					<br />
					<div class="col-md-4">


						<div class="alert alert-danger" role="alert">
							<b>Các học phần đánh giá không cần thiết chi tiết</b>
						</div>





						<table id="tuan" class="table table-striped jambo_table bulk_action">
							<thead>
								<tr>
									<th>STT</th>
									<th>Mã SV</th>
									<th>Tên sinh viên</th>
									<th>Lớp sinh hoạt</th>

									<th>Thời gian đánh giá</th>
									<th>Ghi chú thêm</th>
								</tr>
							</thead>

							<tbody class="lophocphan">
								<?php
								$i = 0;

								foreach ($khongcan as $k) {
								?>
									<tr>
										<td><?php echo ++$i; ?></td>
										<td><?php echo $k->masv; ?></td>
										<td><?php echo $k->hodem . " " . $k->ten; ?></td>
										<td></td>
										<td><?php echo $k->thoigiankhaosat; ?></td>
										<td><?php echo $k->ghichu; ?></td>
									</tr>
								<?php
								}
								?>

							</tbody>
						</table>
					</div>
					<div class="col-md-4">
						<div class="alert alert-warning" role="alert">
							<b>Các học phần đánh giá cần thiết chi tiết</b>
						</div>





						<table id="tuan" class="table table-striped jambo_table bulk_action">
							<thead>
								<tr>
									<th>STT</th>
									<th>Mã SV</th>
									<th>Tên sinh viên</th>
									<th>Lớp sinh hoạt</th>


									<th>Thời gian đánh giá</th>
									<th>Ghi chú thêm</th>
								</tr>
							</thead>

							<tbody class="lophocphan">
								<?php
								$i = 0;

								foreach ($can as $k) {
								?>
									<tr>
										<td><?php echo ++$i; ?></td>
										<td><?php echo $k->masv; ?></td>
										<td><?php echo $k->hodem . " " . $k->ten; ?></td>
										<td></td>

										<td><?php echo $k->thoigiankhaosat; ?></td>
										<td><?php echo $k->ghichu; ?></td>
									</tr>
								<?php
								}
								?>

							</tbody>
						</table>
					</div>
					<div class="col-md-4">
						<div class="alert alert-success" role="alert">
							<b>Các học phần đánh giá rất cần thiết chi tiết</b>
						</div>





						<table id="tuan" class="table table-striped jambo_table bulk_action">
							<thead>
								<tr>
									<th>STT</th>
									<th>Mã SV</th>
									<th>Tên sinh viên</th>
									<th>Lớp sinh hoạt</th>

									<th>Thời gian đánh giá</th>
									<th>Ghi chú thêm</th>
								</tr>
							</thead>

							<tbody class="lophocphan">
								<?php
								$i = 0;

								foreach ($ratcan as $k) {
								?>
									<tr>
										<td><?php echo ++$i; ?></td>
										<td><?php echo $k->masv; ?></td>
										<td><?php echo $k->hodem . " " . $k->ten; ?></td>
										<td></td>

										<td><?php echo $k->thoigiankhaosat; ?></td>
										<td><?php echo $k->ghichu; ?></td>
									</tr>
								<?php
								}
								?>

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<script type="text/javascript">
			$(document).ready(function() {});
		</script>


		<!-- /top tiles -->
		<!-- /page content -->
	</div>
</div>
@stop
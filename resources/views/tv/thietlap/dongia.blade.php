@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->


<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
				<h2>Thống kê đơn giá học phí các học kỳ - năm học</h2>
				<div class="clearfix"></div>
			</div>



			<b>HK <?php echo $nhHienhanh->hocky; ?> - <?php echo $nhHienhanh->nambatdau; ?> <?php echo $nhHienhanh->namketthuc; ?></b>
			<table id="" class="table table-striped table-bordered">
				<thead>
					<tr>
						<th>STT</th>
						<td>Ngành học</td>
						<td>Đơn giá học mới</td>
						<td>Đơn giá học lại</td>
						<td>Ghi chú</td>
						<td>Ngày cập nhật</td>
						<td>Miễn giảm</td>
						<td>Thao tác</td>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 0;
					foreach ($chitiet as $ct) {
					?>
						<tr>
							<th><?php echo ++$i; ?></th>
							<td><?php echo $ct->tennganh; ?></td>
							<td><?php echo number_format($ct->dongia_hocmoi); ?></td>
							<td><?php echo number_format($ct->dongia_hoclai); ?></td>

							<td><?php echo $ct->ghichu; ?></td>
							<td><?php echo $ct->DateUpdated; ?></td>
							<td><?php echo $ct->giam; ?>%</td>
							<td>
								<?php
								if ($ct->giam != 0) {
								?>
									<a href="/admincp/hoc-phi/updategiam/<?php echo $ct->nganh_id; ?>"><button class="btn btn-success">Cập nhật tiền hoẵn</button></a>
								<?php
								}
								?>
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
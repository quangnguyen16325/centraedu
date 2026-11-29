@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->


<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
				<h2>Các khóa học của chương trình - hình thức <b><?php
																	echo $tenHinhThuc;
																	?></b></h2>
				<div class="clearfix"></div>
			</div>


			<table id="datatable" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th width="5%">STT</th>
						<th>Khóa học</th>
						<th>Thông tin chi tiết</th>
						<th>Thống kê đơn giá</th>
						<th width="15%">Thao tác</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 0;
					foreach ($chitiet as $ct) {
						$st = $stats_map[$ct->id];
					?>
						<tr>
							<th align="center"><?php echo ++$i; ?></th>
							<td style="font-weight: bold; color: #2a3f54;"><?php echo $ct->khoahoc; ?></td>
							<td>
								<span class="label label-primary"><?php echo $ct->tenkhoa; ?></span>
								<br /><small><?php echo $ct->ghichu; ?></small>
							</td>
							<td>
								<?php if ($st->total > 0): ?>
									<span class="label label-success">Tổng: <?php echo $st->total; ?> bản ghi</span>
									<br />
									<small>HK1: <b><?php echo $st->hk1; ?></b> | HK2: <b><?php echo $st->hk2; ?></b></small>
								<?php else: ?>
									<span class="label label-warning">Chưa có dữ liệu</span>
								<?php endif; ?>
							</td>

							<td>
								<a href="/admincp/hoc-phi/xemdongia?id_khoahoc=<?php echo $ct->id; ?>&id_htdaotao=<?php echo $ct->id_htdaotao; ?>"><button class="btn btn-sm btn-success"><i class="fa fa-edit"></i> Cập nhật đơn giá</button></a>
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
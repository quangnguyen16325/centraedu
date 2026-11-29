@extends('admincp.ad_master')
@section('content')
<!-- page content -->

<div class="" role="main">
	<!-- top tiles -->
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_title">
					<h2>Theo dõi tình trạng nộp đơn báo nghỉ</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<table class="table table-striped jambo_table bulk_action">
						<tdead>
							<tr>
								<td align="center">STT</td>
								<td>Tên GV </td>
								<td>Lớp báo nghỉ</td>
								<td>Lý do</td>
								<td>Thời điểm báo nghỉ</td>
								<td>Thời gian báo nghỉ</td>
								<td>Trễ hạn</td>
								<td>Hành động</td>

							</tr>
						</tdead>

						<tbody>
							<?php $stt = 0; ?>
							@foreach($chuanopdon as $item)
							<?php

							$date2 = new Datetime($item->thoidiembaonghi);
							$date1 = new DateTime($item->ngaybaonghi);


							$a = $date1->diff($date2);


							if ($a->days < 2) {
							?>
								<tr>
									<td align="center"><?php echo ++$stt; ?></td>
									<td style="font-weight:bold"><?php echo $item->chucdanh . " " . $item->hodem . " " . $item->ten; ?><br />
										<i><?php echo $item->phone; ?></i>
									</td>
									<td><?php echo $item->tenlop; ?></td>
									<td><?php echo $item->lydo; ?></td>
									<td><?php echo  date_format(new DateTime($item->thoidiembaonghi), 'd/m/Y H:m:s') ?>
										<?php
										if ($item->thanhtra_id != "") {
										?><br />
											<b style="color: red">TT ghi nhận</b>
										<?php } ?>
									</td>
									<td><?php echo  date_format(new DateTime($item->ngaybaonghi), 'd/m/Y') ?>
										<?php
										// Use pre-loaded evidence data from handler instead of DB::select
										if (isset($minhchungMap[$item->bid])) {
											$minhchung = str_replace("|", "", $minhchungMap[$item->bid]);
											if (\Illuminate\Support\Str::startsWith($minhchung, ['http://', 'https://'])) {
												echo "<br/><a style='color: red' target='_blank' href='" . $minhchung . "'>Xem minh chứng</a>";
											} else {
												echo "<br/><a style='color: red' target='_blank' href='/uploads/" . $minhchung . "'>Xem minh chứng</a>";
											}
										}
										?>

									</td>
									<td>
										<span style="color: red">
											<?php
											$now = time(); // or your date as well
											$your_date = strtotime($item->ngaybaonghi);
											$datediff = $now - $your_date;

											echo round($datediff / (60 * 60 * 24));

											?> ngày
										</span>
									</td>
									<td>
										<a href="/admincp/ghi-nhan-don/<?php echo $item->id; ?>"><button class="btn btn-success">Ghi nhận</button></a>
									</td>

								</tr>
							<?php
							}
							?>
							@endforeach

						</tbody>
					</table>
				</div>
			</div>

			<div class="x_panel">
				<div class="x_title">
					<h2>Đã nộp đơn</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<table class="table table-striped jambo_table bulk_action">
						<tdead>
							<tr>
								<td align="center">STT</td>
								<td>Tên GV </td>
								<td>Lớp báo nghỉ</td>
								<td>Lý do</td>
								<td>Thời gian báo nghỉ</td>
								<td>Trễ hạn</td>
								<td>Ghi nhận đơn ngày</td>

							</tr>
						</tdead>

						<tbody>
							<?php $stt = 1; ?>
							@foreach($danopdon as $item)
							<tr>
								<td align="center"><?php echo ++$stt; ?></td>
								<td><?php echo $item->chucdanh . " " . $item->hodem . " " . $item->ten; ?><br />
									<i><?php echo $item->phone; ?></i>
								</td>
								<td><?php echo $item->tenlop; ?></td>
								<td><?php echo $item->lydo; ?></td>
								<td><?php echo  date_format(new DateTime($item->ngaybaonghi), 'd/m/Y') ?></td>
								<td>
									<span style="color: red">
										<?php
										$now = time(); // or your date as well
										$your_date = strtotime($item->ngaybaonghi);
										$datediff = $now - $your_date;

										echo round($datediff / (60 * 60 * 24));

										?> ngày
									</span>
								</td>
								<td><?php echo  date_format(new DateTime($item->daotao_nhandon_time), 'd/m/Y') ?></td>

							</tr>
							@endforeach

						</tbody>
					</table>
				</div>
			</div>


		</div>

		<!-- /top tiles -->
	</div>
	<!-- /page content -->

	@stop
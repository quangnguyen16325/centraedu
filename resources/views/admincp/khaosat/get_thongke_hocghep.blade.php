@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Thống kế khảo sát đăng ký học lại - học cải thiện HK1 - năm học 2019-2020
				<small>

					<select class="hocky">
						<?php
						$hk1 = "";
						$hk2 = "";
						$hk3 = "";
						?>
						@if ($nhHienhanh["hocky"]==1)
						@php
						$hk1 = "selected";
						@endphp
						@elseif ($nhHienhanh["hocky"]==2)
						@php
						$hk2 = "selected";
						@endphp

						@elseif ($nhHienhanh["hocky"]==3)
						@php
						$hk3 = "selected";
						@endphp
						@endif

						<option {{$hk1}} value="1">Học kỳ 1</option>
						<option {{$hk2}} value="2">Học kỳ 2</option>
						<option {{$hk3}} value="3">Học kỳ hè</option>
					</select>
					<!-- Năm học -->
					<select class="namhoc">
						<?php
						$array = array();
						?>
						@foreach ($namhoc as $item)
						<?php
						if (!in_array($item['id'], $array)) {
							$array[] = $item['id'];
							$namhientai = "";
						?>
							@if ($nhHienhanh["id"]==$item['id'])
							@php
							$namhientai = "selected";
							@endphp
							@else
							$namhientai = "";
							@endif
							<option {{$namhientai}} value="{!! $item['id'] !!}">
								Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
							</option>
						<?php
						}
						?>
						@endforeach
					</select>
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
						<th>Lớp học phần</th>
						<th width="50%">Tình trạng các lớp</th>
						<th>Số lượng đăng ký</th>
						<th>Hành động</th>
					</tr>
				</thead>

				<tbody class="lophocphan">
					<?php $stt = 1;
					$temp = 0; ?>
					@foreach($thongke as $item)

					<tr class="even pointer">
						<td class=" " align="center">
							<?php
							echo $stt . " ";
							$stt++;
							?>
						</td>
						<td class=" ">{!! $item->tenhocphan !!}</a></td>
						<td class=" ">

							<?php

							$caclopdangco = $item->caclopdangco;
							foreach ($caclopdangco as $co) {

							?>
								<div class="row">
									<div class="col-md-6">
										<a target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $co->id; ?>">
											<?php echo $co->tenlop; ?>
										</a>
									</div>
									<div class="col-md-6">

										<?php
										$count = $co->count;

										if ($count < 70) {
											echo '<span class="badge badge-success">' . $count . ' SV<span> ';
										?>
										<?php
										} else if ($count >= 70 && $count < 80) {
											echo '<span class="badge badge-warning">' . $count . ' SV<span> ';
										} else {
											echo '<span class="badge badge-danger">' . $count . ' SV<span> ';
										}
										?>
									</div>

								</div>
							<?php
							}
							?>

						</td>
						<td>
							<div style="text-align:left">

								<?php
								//NEU CAC LOP DA MO THI BO QUA
								$soluong = $item->dssinhvien;

								if (count($soluong) == 0) {
									echo "0";
								} else {
									echo '<span class="badge dialog_link" id=' .  $item->hp_id . ' style=cursor:pointer>' . count($soluong) . " <span class=hidden-xs>yêu cầu</span></span>";
								}
								?>
							</div>
							<div id="dialog{!! $item->hp_id !!}" title="Chi tiết danh sách sinh viên đăng ký học phần" style="display:none; ">
								<table class="table table-striped jambo_table bulk_action" width="100%">
									<tr>
										<td><b>ST</b></td>
										<td><b>Họ tên</b></td>
										<td><b>Mã SV</b></td>
										<td><b>Ngày đăng ký</b></td>
									</tr>
									<?php
									$i = 0;
									foreach ($soluong as $s) {
										echo "<tr>";
										echo  "<td>" . ++$i . "</td>";
										echo  "<td>" . $s->hodem . " " . $s->ten . "</td>";
										echo  "<td>" . $s->masv . "</td>";
										echo  "<td>" . $s->ngaydangky . "</td>";
										echo "</tr>";
									}
									?>
								</table>
							</div>
						</td>


						<td class=" "><a href="<?php echo route("ad.khaosat.getThongKeHocGhepChiTiet", $item->hp_id); ?>"><button class="btn btn-primary">Xử lý trực tiếp</button></a></td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>




	</div>
</div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

<script>
	(function($) {

		$('.dialog_link').click(function() {

			if (jQuery.trim($(this).text()) != "0") {

				$(".ui-dialog").remove();
				hp = $(this).attr("id");

				$('#dialog' + hp).dialog();
				return false;
			}
		});
	})(jQuery);
</script>
<style>
	.ui-dialog {
		min-width: 700px
	}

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
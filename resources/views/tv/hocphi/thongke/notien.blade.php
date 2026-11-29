@extends(session()->get('emailtv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<?php




?>
<!-- page content -->
<style>
	.ui-dialog {
		width: 50% !important
	}
</style>
<div class="" role="main">
	<!-- top tiles -->

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
				<h2>Danh sách Sinh viên nợ học phí @foreach ($namhoc as $item)
					<?php
					if ($item['id'] == $nhHienhanh['id']) {
					?>
						Học kỳ {{$nhHienhanh['hocky']}} - Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
					<?php
						break;
					}
					?>
					@endforeach

					<?php
					if ($lopsh != null) {
					?>
						của lớp <?php echo $lopsh[0]->tenlop; ?> - <?php echo $lopsh[0]->hodem . " " . $lopsh[0]->ten; ?> <br />
						ĐT: <?php echo $lopsh[0]->phone; ?> - Email: <?php echo $lopsh[0]->email; ?>

					<?php
					}
					?>

				</h2>

				<div style="float:right; width:10% !important">
					<button data-toggle="modal" data-target="#email" id="mailbutton" class="btn btn-warning">Gửi email</button>
					<a href="/admincp/hoc-phi/luu_cache?hocky=<?php echo $nhHienhanh->hocky; ?>&namhoc=<?php echo $nhHienhanh->id; ?>"><button class="btn btn-light">Nạp lại</button></a>
					<?php
					$url =  $_SERVER['REQUEST_URI'];
					$url = str_replace("thongkeNoHP", "thongkeNoHPExcel", $url);
					?>

					<a target="_blank" href="<?php echo $url; ?>"><button id="mailbutton" class="btn btn-success">Xuất Excel </button></a>
				</div>


				<div class="clearfix"></div>
			</div>
			<div class="x_content">
				<!-- Học kỳ -->
				<form method="GET" action="{{route('ad.thongkeNoHP')}}" class="form-horizontal form-label-left">
					<?php

					if (!isset($_GET['lopsh_id'])) {
					?>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">

									<option value="0">(Chọn)</option>
									<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
									<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
									<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>

								</select>
								<select name="namhoc" style="width:50%; float:left;" class="col-md-6 namhoc select2_single form-control">
									@foreach ($namhoc as $item)
									<?php
									if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
									else $e = "";
									?>
									<option <?php echo $e; ?> value="{!! $item['id'] !!}">
										Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
									</option>
									@endforeach
								</select>
							</div>
						</div>

						<div class="ln_solid"></div>


						<div class="form-group">
							<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
								<button type="submit" class="btn btn-primary">Xem danh sách nợ học phí</button>
							</div>
						</div>
					<?php
					}
					?>
				</form>
			</div>
			<div class="x_content">

				<script>
					$(document).ready(function() {


						//$('#dialog').dialog(); 
						$('.dialog_link').click(function() {
							masv = $(this).attr("id");
							$('#dialog' + masv).dialog();
							return false;
						});
					});
				</script>
				<table id="datatable-fixed-header" class="table table-striped table-bordered">
					<thead>
						<tr>
							<th width="1%">STT</th>
							<th width="20%">Thông tin SV</th>
							<th>Email</th>
							<th width="10%">Lớp SH</th>


							<th width="">Số tín chỉ đăng ký</th>
							<th width="">Số lớp đăng ký</th>
							<th width="">Học phí phải nộp</th>
							<th width="">Thao tác</th>

						</tr>
					</thead>

					<tbody>
						<?php $stt = 1; ?>
						<?php




						$email_sv = "";

						//	if ($sv == null) continue;
						$tongtien = 0;
						$email_tv = "";

						if (count($dssvlsh) > 0) {

						?>

							@foreach($dssvlsh as $item)
							<?php



							$key = $item->nganh_id . "_" . $item->khoahoc_id;
							$hoadon = isset($hoadon_map[$key]) ? $hoadon_map[$key] : null;

							if ($hoadon == null) die("Vui lòng liên lạc Phòng Kế hoạch Tài chính (02363667114) để xem đơn giá học phí của bạn");



							$tong = 0;
							$mienhp = false;

							if ($dsmien != null)
								foreach ($dsmien as $v) {
									if (strtoupper($v->masv) == strtoupper($item->masv)) {
										$mienhp = true;
									}
								}


							$giahanhp = false;
							if ($dsgiahan != null)
								foreach ($dsgiahan as $v) {
									if (strtoupper($v->masv) == strtoupper($item->masv)) {
										$giahanhp = true;
									}
								}

							$nophocphi = false;

							if ($dsdanophocphi != null)
								foreach ($dsdanophocphi as $v) {
									if (strtoupper($v->masv) == strtoupper($item->masv)) {
										$nophocphi = true;
									}
								}

							$nohp = false;
							if ($sv != null)
								foreach ($sv as $s) {

									if (strtoupper($s->masv) == strtoupper($item->masv)) {
										$nohp = true;
										break;
									}
								}
							$hocvu = false;
							if ($hocvu != null)
								foreach ($dshocvu as $s) {

									if (strtoupper($s->masv) == strtoupper($item->masv)) {
										$hocvu = true;
										break;
									}
								}
							$tsr = false;
							if ($tuyensinhrieng != null)
								foreach ($tuyensinhrieng as $s) {

									if (strtoupper($s->masv) == strtoupper($item->masv)) {
										$tsr = true;
										break;
									}
								}

							if ($hocvu) continue;

							if ($giahanhp) continue;

							if ($mienhp) continue;
							if ($nophocphi) continue;
							if ($nohp) continue;
							if ($tsr) continue;


							$email_sv .= $item->email . "\r\n";
							$tien = 0;
							try {
								$hocphi = json_decode(\App\Helpers\CacheHelper::getRaw("hocphi/" . $nhHienhanh->id . "_" . $nhHienhanh->hocky . "/" . $item->masv . '.json'));
								$khoiluong = json_decode(\App\Helpers\CacheHelper::getRaw("hocphi/" . $nhHienhanh->id . "_" . $nhHienhanh->hocky . "/khoiluong_" . $item->masv . '.json'));




								foreach ($hocphi as $key => $hp) {
									if ($hp->trangthai == 2 || $hp->trangthai == 0) continue;

									$tien += $hp->lanhoc == 1 ? $hoadon->dongia_hocmoi * $hp->soTC  : $hoadon->dongia_hoclai * $hp->soTC;
								}


								$tongtien += $tien;
							} catch (Exception $e) {
								//var_dump($hocphi);
								echo 'Caught exception: ',  $e->getMessage(), "\n";
							}
							if ($tien == 0) continue;
							?>
							<tr class="even pointer">
								<td class=" " align="center">{!! $stt++ !!}</td>
								<td class=" ">
									{!! $item->masv !!} <br>
									<b>{!! $item->hodem !!} {!! $item->ten !!}</b> <br>
								</td>
								<td>
									{!! $item->email !!}
								</td>
								<td>
									{!! $item->tenlop !!}
								</td>
								<?php

								try {
									if ($item->email != null) {
										$email_tv .= $item->email . "; ";
									}
								} catch (Exception $e) {
								}
								?>
								<td class=" " align="center">
									<?php



									echo $khoiluong->sotc;
									?>

								</td>
								<td>
									<?php echo $khoiluong->sohocphan . " lớp học phần";

									?>

								</td>
								<td align="center">
									<span style='color: red'>
										<?php





										echo number_format($tien) . "đ";
										?>

									</span>

								</td>
								<td>
									<?php
									if (session()->get("emailtv") != "") {
									?>
										<a href="/admincp/hoc-phi/sinhvien?hocky=<?php echo $nhHienhanh->hocky; ?>&namhoc=<?php echo $nhHienhanh->id; ?>&maSV=<?php echo $item->masv; ?>"><button type="button" class="btn btn-warning">Nộp học phí</button> </a>
									<?php } else { ?>
										<button onclick="alert('Bạn chưa được cấp quyền thu học phí. Vui lòng liên lạc với Phòng Kế hoạch Tài chính để được cấp quyền truy cập')" type="button" class="btn btn-light">Nộp học phí</button>
									<?php } ?>
								</td>

							</tr>
							@endforeach
						<?php } ?>
					</tbody>
				</table>
				<h3> Tổng số tiền nợ
					@foreach ($namhoc as $item2)
					<?php
					if ($item2['id'] == $nhHienhanh['id']) {
					?>
						Học kỳ {{$nhHienhanh['hocky']}} - Năm học {!! $item2["nambatdau"] !!} - {!! $item2["namketthuc"] !!}
					<?php
						break;
					}
					?>
					@endforeach
					<span style="color: red" id="tongtien">{!!number_format($tongtien)!!} </span> VND
				</h3>

				<?php
				if (count($dssvlsh) > 0) {
				?>
					<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">

									<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>

								<form action="#" method="post">


									<div class="modal-body">
										<div class="form-group">
											<label for="comment">Email:</label>

											<textarea class="form-control" rows="8"><?php echo $email_tv; ?></textarea>
											<input type="hidden" name="email_tv" value="<?php echo $email_tv; ?>" />
										</div>

									</div>
									<div class="modal-footer">
										<?php $title = "Thông báo nợ học phí"; ?>
										<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
										<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv; ?>&su=<?php echo $title; ?>" target="_blank">
											<button type="button" class="btn btn-success">Gửi Thông Báo</button>
										</a>
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>

									</div>
								</form>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
	<!-- /top tiles -->
</div>
<!-- /page content -->
@stop
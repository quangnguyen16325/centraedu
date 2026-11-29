@section('pageTitle', 'Thời khóa biểu Phòng học')
@include('home.common.header')

<?php
$nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;

$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;
$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);

$bg = json_decode(setting("app.bg_colors", "[\"335237\",\"4d5233\",\"523333\",\"334552\",\"335237\",\"334b52\",\"524833\",\"52334d\"]"), true);


if (isset($_GET['tuan'])) {
	$tuanhientai = $_GET['tuan'];
}
?>


<?php
$nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;

$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;
$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
$tuanhientai2 = $tuanhientai;

if (isset($_GET['tuan'])) {
	$tuanhientai = $_GET['tuan'];
}



$weekday = date("l");
$weekday = strtolower($weekday);
switch ($weekday) {
	case 'monday':
		$weekday = 'Hai';
		$css = 1;
		break;
	case 'tuesday':
		$weekday = 'Ba';
		$css = 2;
		break;
	case 'wednesday':
		$weekday = 'Tư';
		$css = 3;
		break;
	case 'thursday':
		$weekday = 'Năm';
		$css = 4;
		break;
	case 'friday':
		$weekday = 'Sáu';
		$css = 5;
		break;
	case 'saturday':
		$weekday = 'Bảy';
		$css = 6;
		break;
	default:
		$weekday = 'CN';
		$css = 7;
		break;
}
?>
<div class="container">
	<div class="row">

		<!-- page content -->
		<!-- top tiles -->
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_title">


					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div class="x_title row">
						<script language="JavaScript" type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

						<div class="col-md-5">
							<h2>Kế hoạch – Thời khóa biểu Phòng học Thực hành </h2>
						</div>




						<div class="clearfix"></div>
					</div>

					<div id="row">
						<div class="">
							<?php
							$option = json_decode(\App\Helpers\CacheHelper::getRaw('config/option.json'));
							$phong = json_decode(\App\Helpers\CacheHelper::getRaw('config/table_phong.json'));

							// covids_array and gvcovids_array are now passed from the controller instead of queried here. (Removed)

							$tuanbatdau = $nhHienhanh->batdaunamhoc;
							$ngaybatdau = strtotime($tuanbatdau);

							$ngaybatdau2 = strtotime($tuanbatdau);
							$ngaynghi = time() + 60 * 60 * 7;
							if (isset($_GET['today'])) {
								$ngay = $_GET['today'];
								$temp = explode("-", $ngay);
								if (count($temp) > 1) {
									$y = $temp[0];
									$m = $temp[1];
									$d = $temp[2];
									$ngaynghi = strtotime($y . "-" . $m . "-" . $d) + 60 * 60 * 7;
								}
							}
							$khoangcach = $ngaynghi - $ngaybatdau;
							$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);

							$dssang = array();
							foreach ($dsLophp as $a) {
								if ($a->tiet == "6->7" || $a->tiet == "6->8" || $a->tiet == "6->9" || $a->tiet == "7->8" || $a->tiet == "7->9" || $a->tiet == "8->9" || $a->tiet == "8->10"  || $a->tiet == "9->10") {
									continue;
								}
								$dssang[] = $a;
							}
							$dschieu = array();
							foreach ($dsLophp as $a) {
								if ($a->tiet == "1->2" || $a->tiet == "1->3" || $a->tiet == "1->4" || $a->tiet == "2->3" || $a->tiet == "2->4" || $a->tiet == "3->4"  || $a->tiet == "1->5" || $a->tiet == "3->5"  || $a->tiet == "4->5") {
									continue;
								}
								$dschieu[] = $a;
							}
							?> <h3><?php

									$now = getdate();
									$currentDate = $now["year"] . "-" . $now["mon"] . "-" . $now["mday"];
									$current = date("Y-m-d");
									$today = date("D");
									if (isset($_GET['today'])) {
										$current = $_GET['today'];
										$today = date('D', strtotime($current));
									}


									//KIÊM RA NẾU BUỔI CHIỀU THÌ ĐƯA LÊN ĐẦU
									if (date('H') > 12) {
										$dstemp = $dschieu;
										$dschieu = $dssang;
										$dssang = $dstemp;
									}
									$weekday = date("l", strtotime($current));
									$weekday = strtolower($weekday);
									switch ($weekday) {
										case 'monday':
											$weekday = 'Thứ hai';
											break;
										case 'tuesday':
											$weekday = 'Thứ ba';
											break;
										case 'wednesday':
											$weekday = 'Thứ tư';
											break;
										case 'thursday':
											$weekday = 'Thứ năm';
											break;
										case 'friday':
											$weekday = 'Thứ sáu';
											break;
										case 'saturday':
											$weekday = 'Thứ bảy';
											break;
										default:
											$weekday = 'CN';
											break;
									}

									echo "<a href='/cntt?today=" . date('d-m-Y', strtotime($current) - 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-left'></span></a> ";
									echo $weekday . " (" . date('d-m-Y', strtotime($current)) . ")";
									echo " <a href='/cntt?today=" . date('d-m-Y', strtotime($current) + 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-right'></span></a>";
									echo "- Tuần thứ " . $tuanhientai;
									echo "<span style='float:right' id='clock'></span>";
									?></h3>

							<script language="JavaScript">
								if (window.location.href == "http://daotao.vku.udn.vn/cntt") {
									window.location.href = "https://daotao.vku.udn.vn/cntt";
								}

								function gettime() {
									var date = new Date();
									var hr = date.getHours();
									var m = date.getMinutes();
									var s = date.getSeconds();
									if (m < 10) {
										m = "0" + m
									}
									if (s < 10) {
										s = "0" + s
									}
									$("#clock").html(hr + ":" + m + ":" + s);
									setTimeout("gettime()", 100)
								}
								gettime();
							</script>

							<?php
							$datenow = date("Y-m-d");
							if (isset($_GET['today'])) {

								$temp = explode("-", htmlspecialchars($_GET['today']));
								if (count($temp) > 2)
									$datenow = (int)$temp[2] . "-" . (int)$temp[1] . "-" . (int)$temp[0];
							}
							// Database queries removed and moved to TrungTamHandler (via getDashboardPreloadedData) to fix SQL Injection risks and optimize.

							if ($baonghi != null || $baobu != null) {
								//KIEM TRA CO AI NGHI HOM NAY KHONG
								echo '<h3 class="h3">Báo nghỉ - dạy bù</h3>';
								echo "<ul> ";

								foreach ($baonghi as $n) {
									$bonus = "";

							?>
									<li<?php echo $bonus; ?>><a title="Lý do nghỉ: <?php echo $n->lydo; ?> - <?php echo $n->bid; ?> " href="">Nghỉ <?php echo $n->tenlop; ?> - <?php echo $n->chucdanh; ?> <?php echo $n->hodem; ?> <?php echo $n->ten; ?> - <?php echo date_format(new DateTime($n->ngaybaonghi), 'd/m/Y'); ?></a>
										<?php
										$timestamp = strtotime($n->ngaybaonghi);
										if (time() - $timestamp  < 172800) {
										?>
											<img src="<?php echo env('CDN_URL'); ?>/images/new.gif" />
										<?php
										}
										?>
										</li>
									<?php
								}
								echo "</ul><ul>";

								foreach ($baobu as $n) {
									$bonus = "";
									if ($n->tenphong[0] == "A" || $n->tenphong[0] == "B") {
										$n->tenphong = "V." . $n->tenphong;
									}

									?>
										<li<?php echo $bonus; ?>><a style="color: #008000" href="#">Bù <?php echo $n->tenlop; ?> - <?php echo $n->chucdanh; ?> <?php echo $n->hodem; ?> <?php echo $n->ten; ?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y'); ?> - tiết <?php echo $n->tiet; ?> tại phòng <?php echo $n->tenphong; ?></a>
											<?php
											$timestamp = strtotime($n->ngaybaobu);
											if (time() - $timestamp  < 172800) {
											?>
												<img src="<?php echo env('CDN_URL'); ?>/images/new.gif" />
											<?php
											}
											?>
											</li>
										<?php
									}
									echo "</ul>";
								}

								// LICH THI


								if ($dsthi != null || $doan != null) {
										?>
										<h3 class="h3">Lịch thi hôm nay <?php echo date('d-m-Y', strtotime($current)); ?></h3>
										<table class=" table table-striped jambo_table bulk_action">
											<thead>
												<tr>
													<th>STT</th>
													<th>Tên Học phần</th>
													<th>Chi tiết suất thi</th>
												</tr>
											</thead>
											<tbody>
												<?php $stt = 1;
												foreach ($dsthi as $item) {

													$dt = new Carbon($item->ngaythi);
												?>
													<tr class="even pointer">
														<td class=" ">{!! $stt++ !!}</td>
														<td class=" ">{!! $item->tenhocphan !!} <br>{!! $item->soTC !!} - <i>{!! $item->tenhinhthuc !!}</i></td>
														<td>
															<?php
															$ds = isset($dsthi_chitiet_map[$item->id]) ? $dsthi_chitiet_map[$item->id] : [];
															foreach ($ds as $d) {
																if ($d->xuat_thi == "1->2") {
																	$name = "Suất 7h30";
																} else if ($d->xuat_thi == "3->4") {
																	$name = "Suất 9h00";
																} else if ($d->xuat_thi == "6->7") {
																	$name = "Suất 13h30";
																} else if ($d->xuat_thi == "8->9") {
																	$name = "Suất 15h00";
																}
															?>
																<a href="<?php echo route('home.DSthi', $d->aid); ?>"><button style="cursor:pointer; margin-bottom:5px; padding:2px;" class="btn btn-primary"><?php echo $name . "<br/>" . $d->tenphong; ?></button></a>
															<?php
															}
															?>
														</td>
													</tr>
												<?php }
												//LICH BAO VE DO AN
												foreach ($doan as $item) {
												?>
													<tr class="even pointer">
														<td class=" ">{!! $stt++ !!}</td>
														<td class=" ">Bảo vệ {!! $item->bten !!}<br />{!! $item->ten !!}</td>
														<td class=" "><button class="btn btn-primary">bảo vệ lúc {!! $item->giovaosang!!} tại Phòng {!! $item->phong !!} </button><button style="" class="btn btn-success">{!! $item->tenthanhvien1!!} VÀ {!! $item->tenthanhvien2!!}</button> <button class="btn btn-light"><a href="/danh-sach-hoi-dong/<?php echo $item->id; ?>">Xem danh sách</button></a></td>
													</tr>
												<?php }


												?>

											</tbody>
										</table>
									<?php
								}
									?>
						</div>
						<div class="col-md-6">
							<?php

							use Carbon\Carbon;

							$dt = Carbon::now('Asia/Ho_Chi_Minh');

							?>
							<h3 class="h3">KHU K - Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "chiều" : "sáng"; ?> </h3>

							<table class="table table-striped jambo_table bulk_action">
								<thead>
									<tr>
										<th>STT</th>
										<th>Lớp học phần</th>
										<th>Giảng viên</th>
										<th>Phòng</th>

										<th>Loại phòng</th>
										<th>Chỗ ngồi</th>
										<th>Máy chiếu</th>
										<th>Điều hòa</th>
										<th>Link Phòng Online</th>

									</tr>
								</thead>


								<?php $stt = 1;
								$temp = 0; ?>
								@foreach($dssang as $item)

								<?php
								if ($item->phong[0] == "A" || $item->phong[0] == "B"  || $item->phong[0] == "V") {
									continue;
								}
								$continue = false;
								foreach ($phong as $p) {
									if ($item->phong == $p->tenphong) {
										if ($p->loai == 3 || $p->loai == 4 || $p->loai == 5 || $p->loai == 7) {

											$item->loaiphong = $p->loaiphong;
											$item->socho = $p->socho;
											$item->maychieu = $p->maychieu;
											$item->dieuhoa = $p->dieuhoa;
											$item->loa = $p->loa;
											$item->phongonline = $p->phongonline;
										} else {
											$continue = true;
											break;
										}
									}
								}
								if ($continue) continue;

								$item->tuan = str_replace(" ", "", $item->tuan);
								$down = -1;
								//BOQUA
								$tuanhientai2 = $tuanhientai;
								try {
									switch ($item->thu) {
										case "Hai":
											if (date('w') < 1) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Ba":
											if (date('w') < 2) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Tư":
											if (date('w') < 3) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Năm":
											if (date('w') < 4) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Sáu":
											if (date('w') < 5) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Bảy":
											if (date('w') < 6) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
									}

									$ahientai = explode("," . $tuanhientai2 . ",", $item->tuan);

									$item->tuan = Helper::convert_tuan($item->tuan);

									if (strpos("," . $item->tuan . ",", "," . $tuanhientai . ",") !== false) {
									} else {
										continue;
									}
								} catch (Exception $e) {
								}
								$item->tuan = str_replace(", ", ",", $item->tuan);

								$item->tuan = Helper::convert_tuan($item->tuan);

								if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
									$item->phong = "V." . $item->phong;
								}

								?>
								<tr class="even pointer">
									<td class=" " align="center">{!! $stt++ !!}</td>
									<td class=" ">{!! $item->tenlop !!}
										<?php
										$baonghiid = false;

										foreach ($baonghi as $n) {
											if ($n->id == $item->id) {
												$baonghiid = true;
												break;
											}
										}
										if ($baonghiid == true) {
										?>
											<span style="color: red">Đã báo nghỉ</span>
										<?php
										}
										?>
									</td>

									<td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
									<td class=" ">{!! $item->phong !!} | {!! $item->tiet !!}</td>

									<?php
									if (false) { // COVID logic removed
									?>

										<td>

											<?php
											if ($baonghiid == true) {
											} else {
												$total = isset($sv_covid_count_map[$item->id]) ? $sv_covid_count_map[$item->id] : 0;

												if (in_array($item->id_gv, $gvcovids_array)) {
													echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/>Giảng viên tình trạng F0,F1</button>";
												} else {
													echo "Lớp học trực tiếp";
												}
												/*
					}else if ($total <= 0) echo "Lớp học trực tiếp";
					else if ($total <=10) echo "<button class='btn btn-success'>Lớp kết hợp <br class='visible-xs'/>trực tuyến <br class='visible-xs'/>& trực tiếp<br/> ".$total." sv F0</button>";
					else echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/> ".$total." sv F0</button>";
					*/
											}
											?>

										</td>

									<?php } ?>
									<td><?php echo isset($item->loaiphong) ? $item->loaiphong : ""; ?></td>
									<td><?php echo isset($item->socho) ? $item->socho : ""; ?></td>
									<td><?php echo isset($item->maychieu) ? "Có" : "Không"; ?></td>
									<td><?php echo isset($item->dieuhoa) ? "Có" : "Không"; ?></td>
									<td><a href="<?php echo isset($item->phongonline) ? $item->phongonline : ""; ?>">Google Meet</a></td>


								</tr>
								@endforeach

							</table>

							<h3 class="h3">KHU K - Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "sáng" : "chiều"; ?> </h3>
							<table class="table table-striped jambo_table bulk_action">
								<thead>
									<tr>
										<th>STT</th>
										<th>Lớp học phần</th>

										<th>Giảng viên</th>
										<th>Phòng</th>

										<th>Loại phòng</th>
										<th>Chỗ ngồi</th>
										<th>Máy chiếu</th>
										<th>Điều hòa</th>
										<th>Link Phòng Online</th>

									</tr>
								</thead>


								<?php $stt = 1;
								$temp = 0; ?>
								@foreach($dschieu as $item)
								<?php
								if ($item->phong[0] == "A" || $item->phong[0] == "B"  || $item->phong[0] == "V") {
									continue;
								}
								$continue = false;
								foreach ($phong as $p) {
									if ($item->phong == $p->tenphong) {
										if ($p->loai == 3 || $p->loai == 4 || $p->loai == 5 || $p->loai == 7) {
											$item->loaiphong = $p->loaiphong;
											$item->socho = $p->socho;
											$item->maychieu = $p->maychieu;
											$item->dieuhoa = $p->dieuhoa;
											$item->loa = $p->loa;
											$item->phongonline = $p->phongonline;
										} else {
											$continue = true;
											break;
										}
									}
								}
								if ($continue) continue;
								$item->tuan = str_replace(" ", "", $item->tuan);
								$down = -1;
								//BOQUA
								$tuanhientai2 = $tuanhientai;
								try {
									switch ($item->thu) {
										case "Hai":
											if (date('w') < 1) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Ba":
											if (date('w') < 2) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Tư":
											if (date('w') < 3) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Năm":
											if (date('w') < 4) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Sáu":
											if (date('w') < 5) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Bảy":
											if (date('w') < 6) $tuanhientai2 = $tuanhientai - 1;
											break;
									}

									$ahientai = explode("," . $tuanhientai2 . ",", $item->tuan);

									$item->tuan = Helper::convert_tuan($item->tuan);

									if (strpos("," . $item->tuan . ",", "," . $tuanhientai . ",") !== false) {
									} else {
										continue;
									}
								} catch (Exception $e) {
								}
								if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
									$item->phong = "V." . $item->phong;
								}

								$item->tuan = str_replace(", ", ",", $item->tuan);
								$item->tuan = Helper::convert_tuan($item->tuan);

								?>
								<tr class="even pointer">
									<td class=" " align="center">{!! $stt++ !!}</td>
									<td class=" ">{!! $item->tenlop !!}
										<?php
										$baonghiid = false;

										foreach ($baonghi as $n) {
											if ($n->id == $item->id) {
												$baonghiid = true;
												break;
											}
										}
										if ($baonghiid == true) {
										?>
											<span style="color: pink">Đã báo nghỉ</span>
										<?php
										}
										?>
									</td>

									<td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
									<td class=" ">{!! $item->phong !!} | {!! $item->tiet !!}</td>
									<?php
									if (false) { // COVID logic removed
									?>
										<td>

											<?php
											if ($baonghiid == true) {
											} else {
												$total = isset($sv_covid_count_map[$item->id]) ? $sv_covid_count_map[$item->id] : 0;

												if (in_array($item->id_gv, $gvcovids_array)) {
													echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/>Giảng viên tình trạng F0,F1</button>";
												} else {
													echo "Lớp học trực tiếp";
												}
												/*
					}else if ($total <= 0) echo "Lớp học trực tiếp";
					else if ($total <=10) echo "<button class='btn btn-success'>Lớp kết hợp <br class='visible-xs'/>trực tuyến <br class='visible-xs'/>& trực tiếp<br/> ".$total." sv F0</button>";
					else echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/> ".$total." sv F0</button>";
					*/
											}
											?>

										</td>
									<?php } ?>
									<td><?php echo isset($item->loaiphong) ? $item->loaiphong : ""; ?></td>
									<td><?php echo isset($item->socho) ? $item->socho : ""; ?></td>
									<td><?php echo isset($item->maychieu) ? "Có" : "Không"; ?></td>
									<td><?php echo isset($item->dieuhoa) ? "Có" : "Không"; ?></td>
									<td><a href="<?php echo isset($item->phongonline) ? $item->phongonline : ""; ?>">Google Meet</a></td>

								</tr>
								@endforeach

							</table>
						</div>
						<div class="col-md-6">
							<?php

							$dt = Carbon::now('Asia/Ho_Chi_Minh');


							?>
							<h3 class="h3">KHU V - Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "chiều" : "sáng"; ?> </h3>

							<table class="table table-striped jambo_table bulk_action">
								<thead>
									<tr>
										<th>STT</th>
										<th>Lớp học phần</th>
										<th>Giảng viên</th>
										<th>Phòng</th>
										<th>Loại phòng</th>
										<th>Chỗ ngồi</th>
										<th>Máy chiếu</th>
										<th>Điều hòa</th>
										<th>Link Phòng Online</th>


									</tr>
								</thead>


								<?php $stt = 1;
								$temp = 0; ?>
								@foreach($dssang as $item)

								<?php
								if ($item->phong[0] == "A" || $item->phong[0] == "B"  || $item->phong[0] == "V") {
								} else continue;
								$continue = false;
								foreach ($phong as $p) {
									if ($item->phong == $p->tenphong) {
										if ($p->loai == 3 || $p->loai == 4 || $p->loai == 5 || $p->loai == 7) {
											$item->loaiphong = $p->loaiphong;
											$item->socho = $p->socho;
											$item->maychieu = $p->maychieu;
											$item->dieuhoa = $p->dieuhoa;
											$item->loa = $p->loa;
											$item->phongonline = $p->phongonline;
										} else {
											$continue = true;
											break;
										}
									}
								}
								if ($continue) continue;
								$item->tuan = str_replace(" ", "", $item->tuan);
								$down = -1;
								//BOQUA
								$tuanhientai2 = $tuanhientai;
								try {
									switch ($item->thu) {
										case "Hai":
											if (date('w') < 1) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Ba":
											if (date('w') < 2) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Tư":
											if (date('w') < 3) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Năm":
											if (date('w') < 4) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Sáu":
											if (date('w') < 5) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Bảy":
											if (date('w') < 6) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
									}

									$ahientai = explode("," . $tuanhientai2 . ",", $item->tuan);

									$item->tuan = Helper::convert_tuan($item->tuan);

									if (strpos("," . $item->tuan . ",", "," . $tuanhientai . ",") !== false) {
									} else {
										continue;
									}
								} catch (Exception $e) {
								}
								$item->tuan = str_replace(", ", ",", $item->tuan);

								$item->tuan = Helper::convert_tuan($item->tuan);

								if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
									$item->phong = "V." . $item->phong;
								}

								?>
								<tr class="even pointer">
									<td class=" " align="center">{!! $stt++ !!}</td>
									<td class=" ">{!! $item->tenlop !!}
										<?php
										$baonghiid = false;

										foreach ($baonghi as $n) {
											if ($n->id == $item->id) {
												$baonghiid = true;
												break;
											}
										}
										if ($baonghiid == true) {
										?>
											<span style="color: red">Đã báo nghỉ</span>
										<?php
										}
										?>
									</td>

									<td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
									<td class=" ">{!! $item->phong !!} | {!! $item->tiet !!}</td>

									<?php
									if (false) { // COVID logic removed
									?>

										<td>

											<?php
											if ($baonghiid == true) {
											} else {
												$total = isset($sv_covid_count_map[$item->id]) ? $sv_covid_count_map[$item->id] : 0;

												if (in_array($item->id_gv, $gvcovids_array)) {
													echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/>Giảng viên tình trạng F0,F1</button>";
												} else {
													echo "Lớp học trực tiếp";
												}
												/*
					}else if ($total <= 0) echo "Lớp học trực tiếp";
					else if ($total <=10) echo "<button class='btn btn-success'>Lớp kết hợp <br class='visible-xs'/>trực tuyến <br class='visible-xs'/>& trực tiếp<br/> ".$total." sv F0</button>";
					else echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/> ".$total." sv F0</button>";
					*/
											}
											?>

										</td>
									<?php } ?>
									<td><?php echo isset($item->loaiphong) ? $item->loaiphong : ""; ?></td>
									<td><?php echo isset($item->socho) ? $item->socho : ""; ?></td>
									<td><?php echo isset($item->maychieu) ? "Có" : "Không"; ?></td>
									<td><?php echo isset($item->dieuhoa) ? "Có" : "Không"; ?></td>
									<td><a href="<?php echo isset($item->phongonline) ? $item->phongonline : ""; ?>">Google Meet</a></td>
								</tr>
								@endforeach

							</table>

							<h3 class="h3">KHU V - Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "sáng" : "chiều"; ?> </h3>
							<table class="table table-striped jambo_table bulk_action">
								<thead>
									<tr>
										<th>STT</th>
										<th>Lớp học phần</th>

										<th>Giảng viên</th>
										<th>Phòng</th>
										<th>Loại phòng</th>
										<th>Chỗ ngồi</th>
										<th>Máy chiếu</th>
										<th>Điều hòa</th>
										<th>Link Phòng Online</th>

									</tr>
								</thead>


								<?php $stt = 1;
								$temp = 0; ?>
								@foreach($dschieu as $item)
								<?php
								$item->loaiphong = "";
								$item->socho = "";
								$item->maychieu = "";
								$item->dieuhoa = "";
								$item->loa = "";
								$item->phongonline = "";

								if ($item->phong[0] == "A" || $item->phong[0] == "B"  || $item->phong[0] == "V") {
								} else continue;
								$continue = false;
								foreach ($phong as $p) {
									if ($item->phong == $p->tenphong) {
										if ($p->loai == 3 || $p->loai == 4 || $p->loai == 5 || $p->loai == 7) {
											$item->loaiphong = $p->loaiphong;
											$item->socho = $p->socho;
											$item->maychieu = $p->maychieu;
											$item->dieuhoa = $p->dieuhoa;
											$item->loa = $p->loa;
											$item->phongonline = $p->phongonline;
										} else {
											$continue = true;
											break;
										}
									}
								}
								if ($continue) continue;
								$item->tuan = str_replace(" ", "", $item->tuan);
								$down = -1;
								//BOQUA
								$tuanhientai2 = $tuanhientai;
								try {
									switch ($item->thu) {
										case "Hai":
											if (date('w') < 1) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Ba":
											if (date('w') < 2) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Tư":
											if (date('w') < 3) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Năm":
											if (date('w') < 4) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Sáu":
											if (date('w') < 5) $tuanhientai2 = $tuanhientai - 1;
											break;
										case "Bảy":
											if (date('w') < 6) $tuanhientai2 = $tuanhientai - 1;
											break;
									}

									$ahientai = explode("," . $tuanhientai2 . ",", $item->tuan);

									$item->tuan = Helper::convert_tuan($item->tuan);

									if (strpos("," . $item->tuan . ",", "," . $tuanhientai . ",") !== false) {
									} else {
										continue;
									}
								} catch (Exception $e) {
								}
								if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
									$item->phong = "V." . $item->phong;
								}

								$item->tuan = str_replace(", ", ",", $item->tuan);
								$item->tuan = Helper::convert_tuan($item->tuan);

								?>
								<tr class="even pointer">
									<td class=" " align="center">{!! $stt++ !!}</td>
									<td class=" ">{!! $item->tenlop !!}
										<?php
										$baonghiid = false;

										foreach ($baonghi as $n) {
											if ($n->id == $item->id) {
												$baonghiid = true;
												break;
											}
										}
										if ($baonghiid == true) {
										?>
											<span style="color: pink">Đã báo nghỉ</span>
										<?php
										}
										?>
									</td>

									<td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
									<td class=" ">{!! $item->phong !!} | {!! $item->tiet !!}</td>
									<?php
									if (false) { // COVID logic removed
									?>
										<td>

											<?php
											if ($baonghiid == true) {
											} else {
												$total = isset($sv_covid_count_map[$item->id]) ? $sv_covid_count_map[$item->id] : 0;

												if (in_array($item->id_gv, $gvcovids_array)) {
													echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/>Giảng viên tình trạng F0,F1</button>";
												} else {
													echo "Lớp học trực tiếp";
												}
												/*
					}else if ($total <= 0) echo "Lớp học trực tiếp";
					else if ($total <=10) echo "<button class='btn btn-success'>Lớp kết hợp <br class='visible-xs'/>trực tuyến <br class='visible-xs'/>& trực tiếp<br/> ".$total." sv F0</button>";
					else echo "<button class='btn btn-warning'>Lớp học trực tuyến<br/> ".$total." sv F0</button>";
					*/
											}
											?>

										</td>

									<?php } ?>
									<td><?php echo isset($item->loaiphong) ? $item->loaiphong : ""; ?></td>
									<td><?php echo isset($item->socho) ? $item->socho : ""; ?></td>
									<td><?php echo isset($item->maychieu) ? "Có" : "Không"; ?></td>
									<td><?php echo isset($item->dieuhoa) ? "Có" : "Không"; ?></td>
									<td><a href="<?php echo isset($item->phongonline) ? $item->phongonline : ""; ?>">Google Meet</a></td>
								</tr>
								@endforeach

							</table>
						</div>

					</div>

				</div>
				<?php

				if (Session::get("flash_message") != "") {

				?>
					<div class="modal hide fade" id="alert" style="wid">

						<div class="modal-dialog">

							<!-- Modal content-->
							<div class="modal-content">

								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal">&times;</button>
									<h4 class="modal-title">Thông báo</h4>
								</div>
								<div class="modal-body">
									<div class="alert alert-success">
										<?php echo Session::get("flash_message"); ?></div>
								</div>
							</div>
						</div>
					</div>
					<script type="text/javascript">
						$(window).on('load', function() {
							$('#alert').modal('show');
							$('#alert').attr('class', 'modal show fade in')
						});

						$(document).ready(function() {
							$(".close").click(function() {
								$("#alert").remove();
								$(".modal-backdrop").remove();
							});
							$("#alert").click(function() {
								$("#alert").remove();
								$(".modal-backdrop").remove();
							});
						});
					</script>
				<?php
					Session::put("flash_message", null);
				}
				?>
				<script src="https://static.codepen.io/assets/common/stopExecutionOnTimeout-db44b196776521ea816683afab021f757616c80860d31da6232dedb8d7cc4862.js"></script>

				<style>
					.h3 {
						font-family: Arial !important;
						font-weight: 400;
						font-style: 400;
						color: #333;
						font-size: 20px;
						padding-bottom: 5px;
						margin-top: 6px;
						margin-bottom: 6px;
						border-left: 4px solid #eabd01;
						/* border-right: 4px solid #eabd01; */
						background-color: #F1F1F1;
						min-height: 32px;
						font-size: 22px;
						padding-left: 12px;
						padding-top: 8px;
						padding-bottom: 8px;
					}

					@media (max-width: 575px) {
						.desktop {
							display: block !important
						}

					}
				</style>

				<style>
					$theme-signup: #03A9F4;
					$theme-signup-darken: #0288D1;
					$theme-signup-background: #2C3034;
					$theme-login: #673AB7;
					$theme-login-darken: #512DA8;
					$theme-login-background: #f9f9f9;
					$theme-dark: #212121;
					$theme-light: #e3e3e3;
					$font-default: 'Roboto', sans-serif;

					$success: #5cb85c;
					$error: #d9534f;

					body {
						margin: 0;
						height: 100%;
						overflow: hidden;
						width: 100% !important;
						box-sizing: border-box;
						font-family: $font-default;
					}

					.backRight {
						position: absolute;
						right: 0;
						width: 50%;
						height: 100%;
						background: $theme-signup;
					}

					.backLeft {
						position: absolute;
						left: 0;
						width: 50%;
						height: 100%;
						background: $theme-login;
					}

					#back {
						width: 100%;
						height: 100%;
						position: absolute;
						z-index: -999;
					}

					.canvas-back {
						position: absolute;
						top: 0;
						left: 0;
						width: 100%;
						height: 100%;
						z-index: 10;
					}

					#slideBox {
						width: 50%;
						max-height: 100%;
						height: 100%;
						overflow: hidden;
						margin-left: 50%;
						position: absolute;
						box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
					}

					.topLayer {
						width: 200%;
						height: 100%;
						position: relative;
						left: 0;
						left: -100%;
					}

					label {
						font-size: 0.8em;
						text-transform: uppercase;
					}

					input {
						background-color: transparent;
						border: 0;
						outline: 0;
						font-size: 1em;
						padding: 8px 1px;
						margin-top: 0.1em;
					}

					.left {
						width: 60%;
						height: 100%;
						overflow: scroll;
						background: $theme-signup-background;
						left: 0;
						position: absolute;

						label {
							color: $theme-light;
						}

						input {
							border-bottom: 1px solid $theme-light;
							color: $theme-light;

							&:focus,
							&:active {
								border-color: $theme-signup;
								color: $theme-signup;
							}

							&:-webkit-autofill {
								-webkit-box-shadow: 0 0 0 30px $theme-signup-background inset;
								-webkit-text-fill-color: $theme-light;
							}
						}

						a {
							color: $theme-signup;
						}
					}

					.right {
						width: 40%;
						height: 100%;

						background: $theme-login-background;
						right: 0;
						position: absolute;

						label {
							color: $theme-dark;
						}

						input {
							border-bottom: 1px solid $theme-dark;

							&:focus,
							&:active {
								border-color: $theme-login;
							}

							&:-webkit-autofill {
								-webkit-box-shadow: 0 0 0 30px $theme-login-background inset;
								-webkit-text-fill-color: $theme-dark;
							}
						}
					}

					.content {
						display: flex;
						flex-direction: column;
						justify-content: center;
						min-height: 100%;
						width: 80%;
						margin: 0 auto;
						position: relative;
					}

					.content h2 {
						font-weight: 300;
						font-size: 2.6em;
						margin: 0.2em 0 0.1em;
					}

					.left .content h2 {
						color: $theme-signup;
					}

					.right .content h2 {
						color: $theme-login;
					}

					.form-element {
						margin: 1.6em 0;

						&.form-submit {
							margin: 1.6em 0 0;
						}
					}

					.form-stack {
						display: flex;
						flex-direction: column;
					}

					.checkbox {
						-webkit-appearance: none;
						outline: none;
						background-color: $theme-light;
						border: 1px solid $theme-light;
						box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05), inset 0px -15px 10px -12px rgba(0, 0, 0, 0.05);
						padding: 12px;
						border-radius: 4px;
						display: inline-block;
						position: relative;
					}

					.checkbox:focus,
					.checkbox:checked:focus,
					.checkbox:active,
					.checkbox:checked:active {
						border-color: $theme-signup;
						box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05), inset 0px 1px 3px rgba(0, 0, 0, 0.1);
					}

					.checkbox:checked {
						outline: none;
						box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05), inset 0px -15px 10px -12px rgba(0, 0, 0, 0.05), inset 15px 10px -12px rgba(255, 255, 255, 0.1);
					}

					.checkbox:checked:after {
						outline: none;
						content: '\2713';
						color: $theme-signup;
						font-size: 1.4em;
						font-weight: 900;
						position: absolute;
						top: -4px;
						left: 4px;
					}

					.form-checkbox {
						display: flex;
						align-items: center;

						label {
							margin: 0 6px 0;
							font-size: 0.72em;
						}
					}

					button {
						padding: 0.8em 1.2em;
						margin: 0 10px 0 0;
						width: auto;
						font-weight: 600;
						text-transform: uppercase;
						font-size: 1em;
						color: #fff;
						line-height: 1em;
						letter-spacing: 0.6px;
						border-radius: 3px;
						box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1), 0 3px 6px rgba(0, 0, 0, 0.1);
						border: 0;
						outline: 0;
						transition: all 0.25s;

						&.signup {
							background: $theme-signup;
						}

						&.login {
							background: $theme-login;
						}

						&.off {
							background: none;
							box-shadow: none;
							margin: 0;

							&.signup {
								color: $theme-signup;
							}

							&.login {
								color: $theme-login;
							}
						}
					}

					button:focus,
					button:active,
					button:hover {
						box-shadow: 0 4px 7px rgba(0, 0, 0, 0.1), 0 3px 6px rgba(0, 0, 0, 0.1);

						&.signup {
							background: $theme-signup-darken;
						}

						&.login {
							background: $theme-login-darken;
						}

						&.off {
							box-shadow: none;

							&.signup {
								color: $theme-signup;
								background: $theme-dark;
							}

							&.login {
								color: $theme-login-darken;
								background: $theme-light;
							}
						}
					}

					@media only screen and (max-width: 768px) {
						#slideBox {
							width: 80%;
							margin-left: 20%;
						}

						.signup-info,
						.login-info {
							display: none;
						}
					}
				</style>
				</body>

				</html>
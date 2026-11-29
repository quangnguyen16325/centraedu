<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="robots" content="noindex, nofollow" />
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<meta name="viewport" content="width=device-width, initial-scale=1">
	<style>
		html, body {
			height: 100%;
			margin: 0;
			padding: 0;
			font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
			overflow-x: hidden;
		}
		.login-page-container {
			display: flex;
			min-height: 100vh;
			width: 100%;
			position: relative;
		}
		.login-hero-panel {
			flex: 1;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-direction: column;
			position: relative;
			overflow: hidden;
			transition: all 0.3s ease;
		}
		.login-form-panel {
			width: 33.333333%;
			min-width: 360px;
			max-width: 480px;
			height: 100vh;
			max-height: 100vh;
			overflow-y: auto;
			display: flex;
			align-items: center;
			justify-content: center;
			box-sizing: border-box;
			position: relative;
			z-index: 5;
		}
		.login-card-wrapper {
			width: 90%;
			max-width: 380px;
			padding: 20px 0;
		}

		/* Mobile Screens (< 768px) - Hide left hero panel completely */
		@media (max-width: 767px) {
			.login-hero-panel {
				display: none !important;
			}
			.login-form-panel {
				width: 100% !important;
				min-width: 100% !important;
				max-width: 100% !important;
				height: auto !important;
				max-height: none !important;
				min-height: 100vh !important;
				padding: 24px 16px !important;
			}
			.login-card-wrapper {
				width: 100% !important;
				max-width: 400px !important;
			}
		}
	</style>
	<title>{{ !empty($center_login_brand) ? $center_login_brand['title'] : setting('app.page_title', 'Centra Edu — Hệ thống đào tạo thông minh') }}</title>
	@if($is_center_domain ?? false)
	<link rel="icon" href="{{ asset(!empty($center_login_brand) ? $center_login_brand['favicon'] : 'images/centra/favicon-centra-edu.png') }}" type="image/png">
	@endif
	<!-- jQuery library -->

	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
	<link href="{{ asset('public/vendor/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('public/css/login.css') }}" rel="stylesheet">
	@include('partials.centra_login_styles')
</head>

<div id="row">
@if(setting('login.show_tkb_sv') == '1')
	<!-- Switch Mode Button -->
	<div id="switchModeBtn" onclick="toggleTkbPanel()" style="position:fixed; top:16px; left:16px; z-index:9999; width:44px; height:44px; border-radius:12px; background:rgba(255,255,255,0.95); backdrop-filter:blur(10px); box-shadow:0 4px 15px rgba(0,0,0,0.15); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.3s ease; border:1.5px solid rgba(40,53,147,0.15)">
		<span id="switchIcon" style="font-size:20px; transition:transform 0.3s ease">📋</span>
	</div>
@endif
	<div id="tkbPanel" class="hidden-xs col-md-8" style="display:none; opacity:0; transform:translateX(-30px); transition:opacity 0.4s ease, transform 0.4s ease; overflow-y:auto; height:100vh">
		<?php
		$option = json_decode(\App\Helpers\CacheHelper::getRaw('config/option.json'));


		if (false) { // COVID logic removed
			$covidsMap = [];
			$gvcovidsMap = [];
		}

		$namhoc_hocky = $nhHienhanh;
		$tuanbatdau = $namhoc_hocky->batdaunamhoc;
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
		if ($tuanhientai > 200) $tuanhientai = 22;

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

				echo "<a href='/sv?today=" . date('d-m-Y', strtotime($current) - 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-left'></span></a> ";
				echo $weekday . " (" . date('d-m-Y', strtotime($current)) . ")";
				echo " <a href='/sv?today=" . date('d-m-Y', strtotime($current) + 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-right'></span></a>";
				echo "- Tuần thứ " . $tuanhientai;
				echo "<span style='float:right' id='clock'></span>";
				?></h3>

		<script language="JavaScript">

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
		$baonghi = $preloadedData['baonghi'];
		$baobu = $preloadedData['baobu'];

		//@NEU VAN CHUA HET HOC KY 1 MA DA CO HOC KY 2 THI SAO => (HOAC TUAN > 23
		if ($nhHienhanh->hocky == 2 && $tuanhientai <= 28) {
			$baonghi2 = $preloadedData['baonghi2'];
			$baonghi = array_merge($baonghi2, $baonghi);

			$baobu2 = $preloadedData['baobu2'];
			$baobu = array_merge($baobu2, $baobu);
		}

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
						<img src="https://daotao.vku.udn.vn/images/new.gif" />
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
					<li<?php echo $bonus; ?>><a style="color: #008000" href="#">Bù <?php echo $n->tenlop; ?> - <?php echo $n->chucdanh; ?> <?php echo $n->hodem; ?> <?php echo $n->ten; ?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y'); ?> - tiết <?php echo $n->btiet ?? $n->tiet; ?> tại phòng <?php echo $n->tenphong; ?></a>
						<?php
						$timestamp = strtotime($n->ngaybaobu);
						if (time() - $timestamp  < 172800) {
						?>
							<img src="https://daotao.vku.udn.vn/images/new.gif" />
						<?php
						}
						?>
						</li>
					<?php
				}
				echo "</ul>";
			}

			// LICH THI
			$dsthi = $preloadedData['dsthi'];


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
										$ds = isset($preloadedData['dsPhongThiMap'][$item->id]) ? $preloadedData['dsPhongThiMap'][$item->id] : [];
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

			use Carbon\Carbon;

			$dt = Carbon::now('Asia/Ho_Chi_Minh');


				?>
				<h3 class="h3">Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "chiều" : "sáng"; ?> </h3>

				<table class="table table-striped jambo_table bulk_action">
					<thead>
						<tr>
							<th>STT</th>
							<th>Lớp học phần</th>
							<th>Giảng viên</th>
							<th>Phòng</th>


						</tr>
					</thead>


					<?php $stt = 1;
					$temp = 0; ?>
					@foreach($dssang as $item)

					<?php
					$item->tuan = str_replace(" ", "", $item->tuan);
					$down = -1;
					//BOQUA
					$tuanhientai2 = $tuanhientai;
					$skip = false;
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
							$skip = true;
						}
					} catch (Exception $e) {
					}
					$item->tuan = str_replace(", ", ",", $item->tuan);

					$item->tuan = Helper::convert_tuan($item->tuan);

					if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
						$item->phong = "V." . $item->phong;
					}

					?>
					@if(!$skip)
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
									$total = isset($preloadedData['dsThiMap'][$item->id]) ? $preloadedData['dsThiMap'][$item->id] : 0;

									if (isset($gvcovidsMap[$item->id_gv])) {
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

					</tr>
					@endif
					@endforeach

				</table>

				<h3 class="h3">Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "sáng" : "chiều"; ?> </h3>
				<table class="table table-striped jambo_table bulk_action">
					<thead>
						<tr>
							<th>STT</th>
							<th>Lớp học phần</th>

							<th>Giảng viên</th>
							<th>Phòng</th>

						</tr>
					</thead>


					<?php $stt = 1;
					$temp = 0; ?>
					@foreach($dschieu as $item)
					<?php
					$item->tuan = str_replace(" ", "", $item->tuan);
					$down = -1;
					//BOQUA
					$tuanhientai2 = $tuanhientai;
					$skip = false;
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
							$skip = true;
						}
					} catch (Exception $e) {
					}
					if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
						$item->phong = "V." . $item->phong;
					}

					$item->tuan = str_replace(", ", ",", $item->tuan);
					$item->tuan = Helper::convert_tuan($item->tuan);

					?>
					@if(!$skip)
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
									$total = isset($preloadedData['dsThiMap'][$item->id]) ? $preloadedData['dsThiMap'][$item->id] : 0;

									if (isset($gvcovidsMap[$item->id_gv])) {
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

					</tr>
					@endif
					@endforeach

				</table>
	</div>
@php
    $heroBg = !empty($center_login_brand['student_background'])
        ? asset($center_login_brand['student_background'])
        : asset('images/centra/bg-login-student.webp');
    $logoLight = !empty($center_login_brand['logo_dark'])
        ? asset($center_login_brand['logo_dark'])
        : asset('images/centra/logo-centra-edu-white.webp');
    $logoDark = !empty($center_login_brand['logo'])
        ? asset($center_login_brand['logo'])
        : asset('images/centra/logo-centra-edu.webp');
@endphp
<main class="ce-login-shell">
@if(setting('login.show_tkb_sv') != '1')
	<section id="heroPanel" class="ce-login-hero" aria-label="Giới thiệu Cổng Học viên Centra Edu">
		<img class="ce-login-hero__img" src="{{ $heroBg }}?v=3" alt="Không gian học tập Centra Edu" fetchpriority="high" decoding="async">
		<div class="ce-login-hero__scrim"></div>

		<div class="ce-login-hero__top">
			<a href="/" class="ce-login-hero__logo" aria-label="Trang chủ Centra Edu">
				<img src="{{ $logoLight }}" alt="Centra Edu">
			</a>
			<a href="/" class="ce-login-hero__home-link">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
				Về trang chủ
			</a>
		</div>

		<div class="ce-login-hero__content">
			<div class="ce-login-hero__badge">
				Cổng Học viên Centra Edu
			</div>
			<h1 class="ce-login-hero__title">Lộ trình học tiếng Nhật rõ ràng theo từng mục tiêu</h1>
			<p class="ce-login-hero__desc">Truy cập lớp học trực tuyến, giáo trình PDF, bài luyện thi JLPT N5–N2 và trợ lý ôn tập ngay trong tài khoản học viên.</p>
			<div class="ce-login-hero__features">
				<span class="ce-login-hero__feature">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
					Giáo trình PDF & Video bài giảng
				</span>
				<span class="ce-login-hero__feature">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
					Trợ lý AI giải đáp theo bài học
				</span>
				<span class="ce-login-hero__feature">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
					Luyện thi JLPT & Quiz trực quan
				</span>
			</div>
		</div>
	</section>
@endif

	<section class="ce-login-panel" aria-label="Biểu mẫu đăng nhập Học viên">
		<div class="ce-login-box">
			<div class="ce-login-mobile-logo">
				<img src="{{ $logoDark }}" alt="Centra Edu">
			</div>

			<nav class="ce-role-tabs" aria-label="Chọn cổng đăng nhập">
				<a href="/sv" class="ce-role-tab is-active" aria-current="page">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
					Học viên
				</a>
				<a href="/gv/dang-nhap" class="ce-role-tab">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
					Giảng viên
				</a>
				<a href="/admincp" class="ce-role-tab">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					Quản trị
				</a>
			</nav>

			<div class="ce-login-header">
				<h2>Đăng nhập Học viên</h2>
				<p>Chào mừng bạn quay lại học tập cùng Centra Edu.</p>
			</div>

			@if(session('flash_message'))
			<div class="ce-alert ce-alert--success" role="status">
				{{ session('flash_message') }}
			</div>
			@endif

			@if($errors->any())
			<div class="ce-alert ce-alert--error" role="alert">
				@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
			</div>
			@endif

			<form method="POST" action="{{ url('/sv/auth/login') }}">
				@csrf
				<div class="ce-field">
					<div class="ce-field__label-row">
						<label for="sv-login-email" class="ce-field__label">Email hoặc mã học viên</label>
					</div>
					<input id="sv-login-email" class="ce-input" type="text" name="email" value="{{ old('email') }}"
						placeholder="hv.demo@centra-edu.vn hoặc CE-HV001"
						autocomplete="username" spellcheck="false" autocapitalize="none" autocorrect="off" enterkeyhint="next" required />
				</div>
				<div class="ce-field">
					<div class="ce-field__label-row">
						<label for="sv-login-password" class="ce-field__label">Mật khẩu</label>
						<a href="{{ url('/sv/auth/forgot') }}" class="ce-field__forgot">Quên mật khẩu?</a>
					</div>
					<x-password-input id="sv-login-password" />
				</div>
				<button type="submit" class="ce-btn-primary">Đăng nhập</button>
			</form>

			@env('local')
			@if(in_array(request()->getHost(), ['localhost', '127.0.0.1', '::1'], true))
			<div class="ce-quick-demo">
				<div class="ce-quick-demo__head">
					<span class="ce-quick-demo__title">Tài khoản demo nhanh</span>
					<span class="ce-quick-demo__tag">Local</span>
				</div>
				<button type="button" class="ce-quick-demo__btn"
					onclick="document.getElementById('sv-login-email').value='hv.demo@centra-edu.vn'; document.getElementById('sv-login-password').value='Centra@2026';">
					<span>Nguyễn Bảo An (N3)</span>
					<span class="ce-quick-demo__email">hv.demo@centra-edu.vn</span>
				</button>
			</div>
			@endif
			@endenv

			<div class="ce-divider">hoặc tiếp tục với</div>

			<a href="/login/google" class="ce-oauth-btn">
				<svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
				Đăng nhập bằng Google
			</a>

			<div class="ce-login-footer">
				Chưa có tài khoản? <a href="/dang-ky">Đăng ký học viên</a>
			</div>
		</div>
	</section>
</main>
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
<script>
var tkbVisible = false;
function toggleTkbPanel() {
	var tkb = document.getElementById('tkbPanel');
	var hero = document.getElementById('heroPanel');
	var icon = document.getElementById('switchIcon');
	var btn = document.getElementById('switchModeBtn');
	if (!tkbVisible) {
		if (hero) hero.style.display = 'none';
		tkb.style.display = 'block';
		setTimeout(function() {
			tkb.style.opacity = '1';
			tkb.style.transform = 'translateX(0)';
		}, 20);
		icon.textContent = '✕';
		icon.style.transform = 'rotate(90deg)';
		btn.style.background = 'rgba(40,53,147,0.9)';
		icon.style.color = '#fff';
		tkbVisible = true;
	} else {
		tkb.style.opacity = '0';
		tkb.style.transform = 'translateX(-30px)';
		setTimeout(function() {
			tkb.style.display = 'none';
			if (hero) hero.style.display = 'flex';
		}, 400);
		icon.textContent = '📋';
		icon.style.transform = 'rotate(0deg)';
		btn.style.background = 'rgba(255,255,255,0.95)';
		icon.style.color = '';
		tkbVisible = false;
	}
}
</script>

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

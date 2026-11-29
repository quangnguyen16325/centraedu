<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="robots" content="noindex, nofollow" />
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>{{ !empty($center_login_brand) ? $center_login_brand['title'] : setting('app.page_title', 'Centra Edu — Hệ thống đào tạo thông minh') }}</title>
	@if($is_center_domain ?? false)
	<link rel="icon" href="{{ asset(!empty($center_login_brand) ? $center_login_brand['favicon'] : 'images/centra/favicon-centra-edu.png') }}" type="image/png">
	@endif
	<link href="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap/dist/css/bootstrap.min.css" defer rel="stylesheet">
	<link href="{{ asset('public/vendor/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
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
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js" async></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js" async></script>
	<link href="{{ asset('public/css/login.css') }}" rel="stylesheet" async>
	@include('partials.centra_login_styles')
</head>
<body>
<div id="row">
@if(setting('login.show_tkb_gv') == '1')
	<!-- Switch Mode Button -->
	<div id="switchModeBtn" onclick="toggleTkbPanel()" style="position:fixed; top:16px; left:16px; z-index:9999; width:44px; height:44px; border-radius:12px; background:rgba(255,255,255,0.95); backdrop-filter:blur(10px); box-shadow:0 4px 15px rgba(0,0,0,0.15); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.3s ease; border:1.5px solid rgba(40,53,147,0.15)">
		<span id="switchIcon" style="font-size:20px; transition:transform 0.3s ease">📋</span>
	</div>
@endif
	<div id="tkbPanel" class="pull-right-sm col-md-8" style="display:none; opacity:0; transform:translateX(-30px); transition:opacity 0.4s ease, transform 0.4s ease; overflow-y:auto; height:100vh">
		<?php
		$option = json_decode(\App\Helpers\CacheHelper::getRaw('config/option.json'));
		// COVID data logic removed

		$namhoc_hocky = $nhHienhanh;
		$tuanbatdau = $namhoc_hocky->batdaunamhoc;
		//$tuanbatdau = "2020-08-03";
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
				$ngaynghi = strtotime($y . "-" . $m . "-" . $d);
			}
		}
		$khoangcach = $ngaynghi - $ngaybatdau  + 60 * 60 * 7;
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

				echo "<a href='/gv?today=" . date('d-m-Y', strtotime($current) - 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-left'></span></a> ";
				echo $weekday . " (" . date('d-m-Y', strtotime($current)) . ")";
				echo " <a href='/gv?today=" . date('d-m-Y', strtotime($current) + 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-right'></span></a>";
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
						<img src="<?php echo env('CDN_URL'); ?>/images/new.gif" />
					<?php
					}
					?>
					</li>
				<?php
			}
			echo "</ul>";
			echo "<ul>";



			foreach ($baobu as $n) {
				$bonus = "";
				if ($n->tenphong[0] == "A" || $n->tenphong[0] == "B") {
					$n->tenphong = "V." . $n->tenphong;
				}
				?>
					<li<?php echo $bonus; ?>><a style="color: #008000" title="Thời điểm báo bù: {<?php echo $n->bid; ?>} - <?php echo $n->thoidiembaobu; ?>" href="">Bù <?php echo $n->tenlop; ?> - <?php echo $n->chucdanh; ?> <?php echo $n->hodem; ?> <?php echo $n->ten; ?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y'); ?> - tiết <?php echo $n->btiet ?? $n->tiet; ?> tại phòng <?php echo $n->tenphong; ?></a>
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
									<td class=" "><button class="btn btn-primary">bảo vệ lúc {!! $item->giovaosang!!} tại Phòng {!! $item->phong !!} </button><button style="" class="btn btn-success">{!! $item->tenthanhvien1!!} VÀ {!! $item->tenthanhvien2!!}</button>
										<button class="btn btn-light"><a href="/danh-sach-hoi-dong/<?php echo $item->id; ?>">Xem danh sách</button></a>
									</td>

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
				<div class="table-responsive" id="myTable">
					<table class="table table-striped jambo_table bulk_action">
						<thead>
							<tr>
								<th style="text-align:center" class="hidden-xs">STT</th>
								<th>Lớp học phần</th>
								<th>Giảng viên</th>
								<th>Phòng<br class='visible-xs' /> /<br class='visible-xs' /> Tiết</th>
								<th>Đã <br class="visible-xs" />Điểm <br class="visible-xs" />danh</th>
								<?php
								if (false) { // COVID logic removed
								?>
									<th>Chế độ lớp</th>
								<?php } ?>

							</tr>
						</thead>

						<tbody class="lophocphan">
							<?php $stt = 1;
							$trung = array();
							$temp = 0;

							?>
							@foreach($dssang as $item)

							<?php
							$item->tuan = str_replace(" ", "", $item->tuan);
							if (!isset($item->id_elearning)) $item->id_elearning = "";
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

								//echo ",".$item->tuan."-".$item->tenlop."<br/>";

								if (strpos("," . $item->tuan . ",", "," . $tuanhientai . ",") !== false) {
								} else {
									$skip = true;
								}
							} catch (Exception $e) {
							}

							$item->tuan = Helper::convert_tuan($item->tuan);

							if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
								$item->phong = "V." . $item->phong;
							}

							if (strlen($item->phong) > 10) $item->phong = "";

							?>
							@if(!$skip)
							<tr class="even pointer">
								<td class="hidden-xs" align="center">{!! $stt++ !!}</td>
								<td title="" class=" ">{!! $item->tenlop !!}</td>

								<td class=" ">{!! $item->chucdanh !!}.<br class="visible-xs" />{!! $item->hodem !!} <br class="visible-xs" /> {!! $item->ten !!}</td>
								<td class=" "><a target="_blank" href="{{ setting('app.elearning_url') }}/course/view.php?id={!! $item->id_elearning !!}">{!! $item->phong !!} <br class='visible-xs' />| <br class='visible-xs' />{!! $item->tiet !!}</a></td>
								@foreach($isdiemdanh as $item_DD)
								<?php
								if (isset($item_DD->id) && isset($item->id)) {
								?>
									@if($item_DD->id==$item->id)
									<?php $temp = 1; ?>
									@endif
								<?php
								}
								?>
								@endforeach

								<?php

								if (isset($item_DD->id) && isset($item->id)) {
								?>
									@foreach($isdaydu as $item_DD)
									@if($item_DD->id==$item->id)
									<?php $temp = 1; ?>
									@endif
									@endforeach


								<?php
								}
								$baonghiid = false;
								?>
								@if($temp==1)
								<td>

									<span style="color: #008000">Rồi</span>

				</div>
				</td>
				<?php $temp = 0; ?>
				@else
				<td>
					<?php
					$baonghiid = false;

					foreach ($baonghi as $n) {
						if ($n->id == $item->id) {

							$baonghiid = true;
							break;
						}
					}
					if ($baonghiid == false) {
					?>
						<span style="color: red">X</span>
					<?php
					} else {
					?>
						<span style="color: pink">Đã <br class="visible-xs" />báo <br class="visible-xs" />nghỉ</span>
					<?php
					}
					?>
				</td>
				@endif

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
				</tbody>
				</table>
	</div>

	<h3 class="h3">Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "sáng" : "chiều"; ?> </h3>
	<div class="table-responsive" id="myTable">
		<table class="table table-striped jambo_table bulk_action">
			<thead>
				<tr>
					<th class="hidden-xs">STT</th>
					<th>Lớp học phần</th>

					<th>Giảng viên</th>
					<th>Phòng<br class='visible-xs' /> /<br class='visible-xs' /> Tiết</th>
					<th>Đã <br class="visible-xs" />Điểm <br class="visible-xs" />danh</th>

				</tr>
			</thead>

			<tbody class="lophocphan">
				<?php $stt = 1;
				$temp = 0; ?>
				@foreach($dschieu as $item)
				<?php
				$item->tuan = str_replace(" ", "", $item->tuan);
				if (!isset($item->id_elearning)) $item->id_elearning = "";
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



				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
					$item->phong = "V." . $item->phong;
				}

				if (strlen($item->phong) > 10) $item->phong = "";

				$item->tuan = Helper::convert_tuan($item->tuan);

				?>
				@if(!$skip)
				<tr class="even pointer">
					<td class="hidden-xs" align="center">{!! $stt++ !!}</td>
					<td class=" ">{!! $item->tenlop !!}</td>

					<td class=" ">{!! $item->chucdanh !!}.<br class="visible-xs" />{!! $item->hodem !!}<br class="visible-xs" /> {!! $item->ten !!}</td>
					<td class=" "><a target="_blank" href="{{ setting('app.elearning_url') }}/course/view.php?id={!! $item->id_elearning !!}">{!! $item->phong !!}<br class='visible-xs' /> |<br class='visible-xs' /> {!! $item->tiet !!}</a></td>
					@foreach($isdiemdanh as $item_DD)
					<?php
					if (isset($item_DD->id) && isset($item->id)) {
					?>
						@if($item_DD->id==$item->id)
						<?php $temp = 1; ?>
						@endif
					<?php
					}
					?>
					@endforeach

					@foreach($isdaydu as $item_DD)
					<?php
					if (isset($item_DD->id) && isset($item->id)) {
					?>
						@if($item_DD->id==$item->id)
						<?php $temp = 1; ?>
						@endif
					<?php
					}
					$baonghiid = false;
					?>
					@endforeach


					@if($temp==1)
					<td>

						<span style="color: #008000">Rồi</span>

					</td>
					<?php $temp = 0; ?>
					@else
					<td>
						<?php
						$baonghiid = false;
						foreach ($baonghi as $n) {

							if ($n->id == $item->id) {
								$baonghiid = true;
								break;
							}
						}
						if ($baonghiid == false) {
						?>
							<span style="color: red">X</span>
						<?php
						} else {
						?>
							<span style="color: pink">Đã<br class="visible-xs" /> báo nghỉ</span>
						<?php
						}
						?>
					</td>
					@endif
					<?php
					if (false) { // COVID logic removed
					?>
						<td>

							<?php
							if ($baonghiid == true) {
							} else {
								$total = 0;
								$sv = DB::select("SELECT masv FROM table_svlophocphan WHERE idlop = ?", [$item->id]);

								foreach ($sv as $s) {
									if (in_array($s->masv, $covids_array)) {
										$total++;
									}
								}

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
				</tr>
				@endif
				@endforeach
			</tbody>
		</table>
	</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js" async></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js" async></script>
	<link href="{{ asset('public/css/login.css') }}" rel="stylesheet" async>
	@include('partials.centra_login_styles')
</head>

<div id="row">
@if(setting('login.show_tkb_gv') == '1')
<div id="switchModeBtn" onclick="toggleTkbPanel()" style="position:fixed; top:16px; left:16px; z-index:9999; width:44px; height:44px; border-radius:12px; background:rgba(255,255,255,0.95); backdrop-filter:blur(10px); box-shadow:0 4px 15px rgba(0,0,0,0.15); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.3s ease; border:1.5px solid rgba(40,53,147,0.15)">
	<span id="switchIcon" style="font-size:20px; transition:transform 0.3s ease">📋</span>
</div>
@endif
@php
    $heroBg = !empty($center_login_brand['teacher_background'])
        ? asset($center_login_brand['teacher_background'])
        : asset('images/centra/bg-login-teacher.webp');
    $logoLight = !empty($center_login_brand['logo_dark'])
        ? asset($center_login_brand['logo_dark'])
        : asset('images/centra/logo-centra-edu-white.webp');
    $logoDark = !empty($center_login_brand['logo'])
        ? asset($center_login_brand['logo'])
        : asset('images/centra/logo-centra-edu.webp');
@endphp
<main class="ce-login-shell">
	<section id="heroPanel" class="ce-login-hero" aria-label="Giới thiệu Cổng Giảng viên Centra Edu">
		<img class="ce-login-hero__img" src="{{ $heroBg }}?v=3" alt="Không gian giảng dạy Centra Edu" fetchpriority="high" decoding="async">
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
				Cổng Giảng viên Centra Edu
			</div>
			<h1 class="ce-login-hero__title">Quản lý lớp dạy và theo sát tiến độ từng học viên</h1>
			<p class="ce-login-hero__desc">Xem lịch giảng dạy, chia sẻ tài liệu PDF/Slide, điểm danh buổi học và chấm bài tập thuận tiện ngay trên một màn hình.</p>
			<div class="ce-login-hero__features">
				<span class="ce-login-hero__feature">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
					Phòng học trực tuyến tích hợp
				</span>
				<span class="ce-login-hero__feature">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
					Điểm danh & đánh giá từng buổi
				</span>
				<span class="ce-login-hero__feature">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
					Kho học liệu tập trung
				</span>
			</div>
		</div>
	</section>

	<section class="ce-login-panel" aria-label="Biểu mẫu đăng nhập Giảng viên">
		<div class="ce-login-box">
			<div class="ce-login-mobile-logo">
				<img src="{{ $logoDark }}" alt="Centra Edu">
			</div>

			<nav class="ce-role-tabs" aria-label="Chọn cổng đăng nhập">
				<a href="/sv" class="ce-role-tab">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
					Học viên
				</a>
				<a href="/gv/dang-nhap" class="ce-role-tab is-active" aria-current="page">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
					Giảng viên
				</a>
				<a href="/admincp" class="ce-role-tab">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					Quản trị
				</a>
			</nav>

			<div class="ce-login-header">
				<h2>Đăng nhập Giảng viên</h2>
				<p>Truy cập lịch giảng dạy, lớp học và chấm bài tại Centra Edu.</p>
			</div>

			@if($errors->any())
			<div class="ce-alert ce-alert--error" role="alert">
				@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
			</div>
			@endif

			<form method="POST" action="{{ url('/gv/auth/login') }}">
				@csrf
				<div class="ce-field">
					<div class="ce-field__label-row">
						<label for="gv-login-email" class="ce-field__label">Email giảng viên</label>
					</div>
					<input id="gv-login-email" class="ce-input" type="email" name="email" value="{{ old('email') }}"
						placeholder="gv.khoi@centra-edu.vn"
						autocomplete="username" spellcheck="false" enterkeyhint="next" required />
				</div>
				<div class="ce-field">
					<div class="ce-field__label-row">
						<label for="gv-login-password" class="ce-field__label">Mật khẩu</label>
					</div>
					<x-password-input id="gv-login-password" />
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
					onclick="document.getElementById('gv-login-email').value='gv.khoi@centra-edu.vn'; document.getElementById('gv-login-password').value='Centra@2026';">
					<span>ThS. Nguyễn Minh Khôi</span>
					<span class="ce-quick-demo__email">gv.khoi@centra-edu.vn</span>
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
				© {{ date('Y') }} Centra Edu · <a href="/">Trang chủ khóa học</a>
			</div>
		</div>
	</section>
</main>
</div>
<script>
	$(document).ready(function() {
		$('#row').appendTo(document.body);
	});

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

</body>

</html>

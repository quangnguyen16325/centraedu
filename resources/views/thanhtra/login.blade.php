<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="robots" content="noindex, nofollow" />
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</title>


	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
	<!-- Bootstrap -->
	<link href="{{ url('vendor/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
	<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js'></script>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/paper.js/0.11.3/paper-full.min.js'></script>

</head>

<div id="row">
	<div class="pull-right-sm col-md-12">
		<?php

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
				$ngaynghi = strtotime($y . "-" . $m . "-" . $d);
			}
		}

		$khoangcach = $ngaynghi - $ngaybatdau  + 60 * 60 * 7;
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

				echo "<a href='/thanhtra?today=" . date('d-m-Y', strtotime($current) - 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-left'></span></a> ";
				echo $weekday . " (" . date('d-m-Y', strtotime($current)) . ")";
				echo " <a href='/thanhtra?today=" . date('d-m-Y', strtotime($current) + 24 * 3600) . "'><span class='glyphicon glyphicon-chevron-right'></span></a>";
				echo "- Tuần thứ " . $tuanhientai;
				echo "<span style='float:right' id='clock'></span>";
				?></h3>
		<script language="JavaScript">
			if (window.location.href == "http://daotao.sict.udn.vn/admincp") {
				window.location.href = "http://daotao.vku.udn.vn/admincp";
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
		// Date calculation, academic year queries and Baonghi/Baobu queries 
		// are now pre-loaded from ThanhTraHandler into $baonghi and $baobu to fix SQL injection and optimize performance.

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
						<img src="/images/new.gif" />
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
					<li<?php echo $bonus; ?>><a style="color: #008000" title="Thời điểm báo bù: {<?php echo $n->bid; ?>} - <?php echo $n->thoidiembaobu; ?>" href="">Bù <?php echo $n->tenlop; ?> - <?php echo $n->chucdanh; ?> <?php echo $n->hodem; ?> <?php echo $n->ten; ?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y'); ?> - tiết <?php echo $n->tiet; ?> tại phòng <?php echo $n->tenphong; ?></a>
						<?php
						$timestamp = strtotime($n->ngaybaobu);
						if (time() - $timestamp  < 172800) {
						?>
							<img src="/images/new.gif" />
						<?php
						}
						?>
						</li>
				<?php
			}
			echo "</ul>";
		}

		use Carbon\Carbon;

		$dt = Carbon::now('Asia/Ho_Chi_Minh');


		$today = "";
		if (isset($_GET['today']) && $_GET['today'] != "") {
			$today = $_GET['today'];

			$nam = substr($today, 6, 4);

			$thang = substr($today, 3, 2);

			$ngay = substr($today, 0, 2);

			$today = $nam . "-" . $thang . "-" . $ngay;
		}
		$ngaynghi = $today ? $today : substr(Carbon::now(), 0, 10);
				?>
				<h3 class="h3">Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "chiều" : "sáng"; ?> </h3>
				<table class="table table-striped jambo_table bulk_action">
					<thead>
						<tr>
							<th class="hidden-xs">STT</th>
							<th>Lớp học phần</th>
							<th>Giảng viên</th>
							<th>Phòng / Tiết</th>
							<th>Đã nhập nội dung</th>
							<th>Đã Điểm danh</th>
							<th>Thao tác</th>


						</tr>
					</thead>

					<tbody class="lophocphan">
						<?php $stt = 1;
						$temp = 0;
						$trung = array();
						?>
						@foreach($dssang as $item)


						<?php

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


						$item->tuan = str_replace(", ", ",", $item->tuan);
						$item->tuan = str_replace(" ", "", $item->tuan);

						$item->tuan = Helper::convert_tuan($item->tuan);


						if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
							$item->phong = "V." . $item->phong;
						}

						?>
						<tr <?php
							if (!Helper::check_tiet_phong($trung, $item->tiet, $item->phong)) {
								$trung[] = $item->tiet . "-" . $item->phong;
							} else {
								echo "style='background: red'";
							}
							?> class="even pointer">
							<td class="hidden-xs" align="center">{!! $stt++ !!}</td>
							<td class=" ">{!! $item->tenlop !!}</td>

							<td class=" " title="<?php echo isset($item->phone) ? $item->phone : ""; ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
							<td class=" ">{!! $item->phong !!} | {!! $item->tiet !!}</td>
							<td>

								<?php
								$co = isset($noidungMap[$item->id]) ? true : false;
								echo $co ? "Rồi" : "<span style='color:red'>Chưa</span>";
								?>
							</td>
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
							//	$namhoc2 = DB::select("SELECT batdau FROM table_namhoc_hocky WHERE hienhanh = 1");					
							//$tuanbatdau2 = $namhoc2[0]->batdau;
							?>

							@foreach($isdaydu as $item_DD)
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
			<span style="color: red">Chưa</span>
		<?php
		} else {
		?>
			<span style="color: pink">Đã báo nghỉ</span>
		<?php
		}

		?>
	</td>
	@endif

	<td>
		<a href="tel:<?php echo isset($item->phone) ? $item->phone : ""; ?>"><button class="btn btn-lg btn-success">Điện thoại</button></a>
		<?php
		$thanhtraRecord = isset($thanhtraMap[$item->id][$item->tiet]) ? $thanhtraMap[$item->id][$item->tiet] : null;

		if ($thanhtraRecord == null) {

		?>

			<button data-toggle="modal" data-target="#dotxuat<?php echo $item->id; ?>" class="btn btn-lg btn-primary">Nghỉ đột xuất </button>
			<button data-toggle="modal" data-target="#ditre<?php echo $item->id; ?>" class="btn btn-lg btn-warning">Đi trễ</button>
			<button data-toggle="modal" data-target="#chuadiemdanh<?php echo $item->id; ?>" class="btn btn-lg btn-primary">Chưa ĐD</button>
			<button data-toggle="modal" data-target="#boday<?php echo $item->id; ?>" class="btn btn-lg btn-danger">Bỏ dạy</button>

			<div class="modal fade" id="dotxuat<?php echo $item->id; ?>" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h2>Báo cáo hiện trạng tình trạng đột xuất của GV (trước 60 phút)</h2>
						</div>
						<div class="modal-body">
							<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
								{{ csrf_field() }}
								<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng nghỉ đột xuất"></textarea>
								<br />
								<div class="control-group">
									<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
									<div class="controls">
										<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
										<input type="hidden" name="loai" value="3" />
										<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
										<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
										<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
									</div>
								</div>
								<br />
								<br />
								<button type="submit" class="btn btn-warning">Ghi nhận đột xuất</button>
							</form>
						</div>
					</div>

				</div>

			</div>

			<div class="modal fade" id="ditre<?php echo $item->id; ?>" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h2>Báo cáo hiện trạng tình trạng đi trễ của GV (> 15 phút)</h2>
						</div>
						<div class="modal-body">
							<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
								{{ csrf_field() }}
								<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng trễ"></textarea>
								<br />
								<div class="control-group">
									<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
									<div class="controls">
										<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
										<input type="hidden" name="loai" value="1" />


										<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
										<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
										<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
									</div>
								</div>
								<br />
								<br />
								<button type="submit" class="btn btn-warning">Ghi nhận đi trễ</button>
							</form>
						</div>
					</div>

				</div>

			</div>


			<div class="modal fade" id="chuadiemdanh<?php echo $item->id; ?>" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h2>Báo cáo hiện trạng tình trạng chưa điểm danh</h2>
						</div>
						<div class="modal-body">
							<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
								{{ csrf_field() }}
								<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng chưa điểm danh"></textarea>
								<br />
								<div class="control-group">
									<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
									<div class="controls">
										<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
										<input type="hidden" name="loai" value="4" />


										<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
										<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
										<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
									</div>
								</div>
								<br />
								<br />
								<button type="submit" class="btn btn-warning">Ghi nhận chưa điểm danh</button>
							</form>
						</div>
					</div>

				</div>

			</div>



			<div class="modal fade" id="boday<?php echo $item->id; ?>" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h2>Báo cáo hiện trạng GV bỏ dạy</h2>
						</div>
						<div class="modal-body">
							<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
								{{ csrf_field() }}
								<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng bỏ dạy"></textarea>
								<br />
								<div class="control-group">
									<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
									<div class="controls">
										<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
										<input type="hidden" name="loai" value="2" />

										<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
										<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
										<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
									</div>
								</div>
								<br />
								<br />
								<button type="submit" class="btn btn-warning">Ghi nhận bỏ dạy</button>
							</form>
						</div>
					</div>

				</div>

			</div>
		<?php
		} else {
			$mota = "";
			if ($thanhtraRecord->loai == 1) {
				$mota = "ĐI TRỄ";
			} else if ($thanhtraRecord->loai == 2) {
				$mota = "BỎ DAY";
			} else if ($thanhtraRecord->loai == 3) {
				$mota = "NGHỈ ĐỘT XUẤT";
			} else if ($thanhtraRecord->loai == 4) {
				$mota = "CHƯA ĐIỂM DANH";
			}
			echo "<h2>" . $mota . "</h2><br/>" . "<br/>";
			echo "<b>Mô tả:</b> " . $thanhtraRecord->mota . "<br/>";
			echo "<b>Thời gian ghi nhận:</b> " . $thanhtraRecord->thoigian;
			echo "<br/><a href='/thanhtra/xoaditre?id=" . $thanhtraRecord->id . "'><button class='btn btn-danger'>Xóa</button></a>";

		?>

			<br />
			<?php
			if ($thanhtraRecord->minhchung != "") {
				$minhchungUrl = str_replace("||", "", $thanhtraRecord->minhchung);
			?>

				@if(\Illuminate\Support\Str::startsWith($minhchungUrl, ['http://', 'https://']))
					<img height="200" src="{{$minhchungUrl}}" /><br />
				@else
					<img height="200" src="/uploads/{{$minhchungUrl}}" /><br />
				@endif
			<?php
			}
			?>



		<?php
		}
		?>
	</td>
	</tr>
	@endforeach
	</tbody>
	</table>



	<h3 class="h3">Lịch dạy buổi <?php echo $dt->format('H') > 12 ? "sáng" : "chiều"; ?> </h3>
	<table class="table table-striped jambo_table bulk_action">
		<thead>
			<tr>
				<th class="hidden-xs">STT</th>
				<th>Lớp học phần</th>

				<th>Giảng viên</th>
				<th>Phòng</th>
				<th>Đã nhập ND</th>
				<th>Đã Điểm danh</th>
				<th>Thanh tra</th>

			</tr>
		</thead>

		<tbody class="lophocphan">
			<?php $stt = 1;
			$temp = 0; ?>
			@foreach($dschieu as $item)
			<?php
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
			$item->tuan = str_replace(" ", "", $item->tuan);

			if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")) {
				$item->phong = "V." . $item->phong;
			}

			$item->tuan = Helper::convert_tuan($item->tuan);

			?>

			<tr <?php
				if (!Helper::check_tiet_phong($trung, $item->tiet, $item->phong)) {
					$trung[] = $item->tiet . "-" . $item->phong;
				} else {
					echo "style='background: red'";
				}
				?> class="even pointer">
				<td class="hidden-xs" align="center">{!! $stt++ !!}</td>
				<td class=" ">{!! $item->tenlop !!}</td>

				<td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
				<td class=" ">{!! $item->phong !!} | {!! $item->tiet !!}</td>
				<td>

					<?php
					$coObj = isset($noidungMap[$item->id]) ? $noidungMap[$item->id] : null;
					echo $coObj ? "<span title='" . $coObj->noidung . " - " . $coObj->ngaytao . "'>Rồi</span>" : "<span style='color:red'>Chưa</span>";
					?>
				</td>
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
				@if($item_DD->id==$item->id)
				<?php $temp = 1; ?>
				@endif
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
						<span style="color: red">Chưa</span>
					<?php
					} else {
					?>
						<span style="color: pink">Đã báo nghỉ</span>
					<?php
					}

					?>
				</td>
				@endif
				<td>
					<a href="tel:<?php echo isset($item->phone) ? $item->phone : ""; ?>"><button class="btn btn-lg btn-success">Điện thoại</button></a>
					<?php
					$thanhtraRecord = isset($thanhtraMap[$item->id][$item->tiet]) ? $thanhtraMap[$item->id][$item->tiet] : null;

					if ($thanhtraRecord == null) {

					?>

						<button data-toggle="modal" data-target="#dotxuat<?php echo $item->id; ?>" class="btn btn-lg btn-primary">Nghỉ đột xuất</button>
						<button data-toggle="modal" data-target="#ditre<?php echo $item->id; ?>" class="btn btn-lg btn-warning">Đi trễ</button>
						<button data-toggle="modal" data-target="#chuadiemdanh<?php echo $item->id; ?>" class="btn btn-lg btn-primary">Chưa ĐD</button>
						<button data-toggle="modal" data-target="#boday<?php echo $item->id; ?>" class="btn btn-lg btn-danger">Bỏ dạy</button>

						<div class="modal fade" id="dotxuat<?php echo $item->id; ?>" role="dialog">
							<div class="modal-dialog modal-lg">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h2>Báo cáo hiện trạng tình trạng nghỉ đột xuất</h2>
									</div>
									<div class="modal-body">
										<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
											{{ csrf_field() }}
											<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng đột xuất"></textarea>
											<br />
											<div class="control-group">
												<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
												<div class="controls">
													<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
													<input type="hidden" value="3" />

													<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
													<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
													<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
												</div>
											</div>
											<br />
											<br />
											<button type="submit" class="btn btn-warning">Ghi nhận nghỉ đột xuất</button>
										</form>
									</div>
								</div>

							</div>

						</div>
						<div class="modal fade" id="chuadiemdanh<?php echo $item->id; ?>" role="dialog">
							<div class="modal-dialog modal-lg">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h2>Báo cáo hiện trạng tình trạng chưa điểm danh</h2>
									</div>
									<div class="modal-body">
										<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
											{{ csrf_field() }}
											<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng chưa điểm danh"></textarea>
											<br />
											<div class="control-group">
												<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
												<div class="controls">
													<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
													<input type="hidden" name="loai" value="4" />


													<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
													<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
													<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
												</div>
											</div>
											<br />
											<br />
											<button type="submit" class="btn btn-warning">Ghi nhận chưa điểm danh</button>
										</form>
									</div>
								</div>

							</div>

						</div>

						<div class="modal fade" id="ditre<?php echo $item->id; ?>" role="dialog">
							<div class="modal-dialog modal-lg">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h2>Báo cáo hiện trạng tình trạng đi trễ của GV (> 15 phút)</h2>
									</div>
									<div class="modal-body">
										<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
											{{ csrf_field() }}
											<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng trễ"></textarea>
											<br />
											<div class="control-group">
												<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
												<div class="controls">
													<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
													<input type="hidden" name="loai" value="1" />

													<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
													<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
													<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />
												</div>
											</div>
											<br />
											<br />
											<button type="submit" class="btn btn-warning">Ghi nhận đi trễ</button>
										</form>
									</div>
								</div>

							</div>

						</div>


						<div class="modal fade" id="boday<?php echo $item->id; ?>" role="dialog">
							<div class="modal-dialog modal-lg">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h2>Báo cáo hiện trạng GV bỏ dạy</h2>
									</div>
									<div class="modal-body">
										<form action="/thanhtra/themditre" method="post" enctype="multipart/form-data">
											{{ csrf_field() }}
											<textarea style="height:100px;" name="mota" class="form-control" placeholder="Ghi nhận hiện trạng trễ"></textarea>
											<br />
											<div class="control-group">
												<label class="control-label" for="basicinput">Minh chứng hình ảnh</label>
												<div class="controls">
													<input class="form-control" type="file" id="basicinput" name="Attachment" multiple="multiple" class="span8 img-upload">
													<input type="hidden" name="loai" value="2" />

													<input type="hidden" name="idlop" value="<?php echo $item->id; ?>" />
													<input type="hidden" name="ngayvipham" value="<?php echo $ngaynghi; ?>" />
													<input type="hidden" name="tietvipham" value="<?php echo $item->tiet; ?>" />

												</div>
											</div>
											<br />
											<br />
											<button type="submit" class="btn btn-warning">Ghi nhận bỏ dạy</button>
										</form>
									</div>
								</div>

							</div>

						</div>
					<?php
					} else {
						$mota = "";
						if ($thanhtraRecord->loai == 1) {
							$mota = "ĐI TRỄ";
						} else if ($thanhtraRecord->loai == 2) {
							$mota = "BỎ DAY";
						} else if ($thanhtraRecord->loai == 3) {
							$mota = "NGHỈ ĐỘT XUẤT";
						} else if ($thanhtraRecord->loai == 4) {
							$mota = "CHƯA ĐIỂM DANH";
						}
						echo "<h2>" . $mota . "</h2><br/>" . "<br/>";
						echo "<b>Mô tả:</b> " . $thanhtraRecord->mota . "<br/>";
						echo "<b>Thời gian ghi nhận:</b> " . $thanhtraRecord->thoigian;
						echo "<br/><a href='/thanhtra/xoaditre?id=" . $thanhtraRecord->id . "'><button class='btn btn-danger'>Xóa</button></a>";
					?>

						<br />
						<?php
						if ($thanhtraRecord->minhchung != "") {
						?>

							<img height="200" src="/uploads/<?php echo str_replace("||", "", $thanhtraRecord->minhchung); ?> " /><br />
						<?php
						}
						?>

					<?php
					}
					?>
				</td>

			</tr>
			@endforeach
		</tbody>
	</table>
</div>

</div>


</div>
<script src="https://static.codepen.io/assets/common/stopExecutionOnTimeout-db44b196776521ea816683afab021f757616c80860d31da6232dedb8d7cc4862.js"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/paper.js/0.11.3/paper-full.min.js'></script>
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

<!-- Central Modal Large Info-->
<div class="modal fade" id="centralModalLGInfoDemo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
	aria-hidden="true">
	<div class="modal-dialog modal-lg modal-notify modal-info" role="document">
		<!--Content-->
		<div class="modal-content">
			<!--Header-->
			<div class="modal-header">
				<p class="heading lead">Modal Info</p>

				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="white-text">&times;</span>
				</button>
			</div>

			<!--Body-->
			<div class="modal-body">
				<div class="text-center">
					<i class="fas fa-check fa-4x mb-3 animated rotateIn"></i>
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Impedit iusto nulla aperiam blanditiis ad
						consequatur
						in dolores culpa, dignissimos, eius non possimus fugiat. Esse ratione fuga, enim, ab officiis totam.
					</p>
				</div>
				<img src="https://mdbootstrap.com/wp-content/uploads/2016/11/admin-dashboard-bootstrap.jpg" alt="Material Design for Bootstrap - dashboard"
					class="img-fluid">

			</div>
			<button type="button" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#centralModalLGInfoDemo">Large
			</button>
			<!--Footer-->
			<div class="modal-footer">
				<a type="button" class="btn btn-info">Get it now
					<i class="far fa-gem ml-1"></i>
				</a>
				<a type="button" class="btn btn-outline-info waves-effect" data-dismiss="modal">No, thanks</a>
			</div>
		</div>
		<!--/.Content-->
	</div>
</div>

</body>

</html>
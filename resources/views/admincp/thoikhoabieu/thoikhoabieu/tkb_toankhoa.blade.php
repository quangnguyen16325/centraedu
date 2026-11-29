@section('pageTitle', 'Thời khóa biểu - Danh sách lớp học phần Toàn khóa')
@extends('gv.master')
@section('content')

<?php
$tuanbatdau2 = $namhoc2[0]->batdau ?? '2020-01-01';
$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;
$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
?>
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">


			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<div class="x_title">
				<div class="row" style="display: flex; align-items: center; justify-content: space-between;">
					<div class="col-md-5">
						<h2>THỜI KHÓA BIỂU - DANH SÁCH LỚP HỌC PHẦN</h2>
					</div>
					<div class="col-md-7" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">

						<select class="sapxep form-control" style="width: auto; display: inline-block;">
							<?php
							$hocphan = "";
							$giangvien = "";
							$phong = "";
							?>
							@if (!isset($_GET["sapxep"]))
							@elseif ($_GET["sapxep"]=="sapxep_hocphan")
							@php $hocphan = "selected"; @endphp
							@elseif ($_GET["sapxep"]=="sapxep_giangvien")
							@php $giangvien = "selected"; @endphp
							@elseif ($_GET["sapxep"]=="sapxep_phong")
							@php $phong = "selected"; @endphp
							@endif
							<option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
							<option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
							<option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>
						</select>

						<select class="thu form-control" style="width: auto; display: inline-block;">
							<?php
							$thu2 = "";
							$thu3 = "";
							$thu4 = "";
							$thu5 = "";
							$thu6 = "";
							$thu7 = "";
							?>
							@if (!isset($_GET["thu"]))
							@elseif ($_GET["thu"]=="Hai") @php $thu2 = "selected"; @endphp
							@elseif ($_GET["thu"]=="Ba") @php $thu3 = "selected"; @endphp
							@elseif ($_GET["thu"]=="Tư") @php $thu4 = "selected"; @endphp
							@elseif ($_GET["thu"]=="Năm") @php $thu5 = "selected"; @endphp
							@elseif ($_GET["thu"]=="Sáu") @php $thu6 = "selected"; @endphp
							@elseif ($_GET["thu"]=="Bảy") @php $thu7 = "selected"; @endphp
							@endif

							<option {{$thu2}} value="">(Tất cả Thứ)</option>
							<option {{$thu2}} value="Hai">Thứ Hai</option>
							<option {{$thu3}} value="Ba">Thứ Ba</option>
							<option {{$thu4}} value="Tư">Thứ Tư</option>
							<option {{$thu5}} value="Năm">Thứ Năm</option>
							<option {{$thu6}} value="Sáu">Thứ Sáu</option>
							<option {{$thu7}} value="Bảy">Thứ Bảy</option>
						</select>

						<input type="text" name="giangvien"
							<?php if (isset($_GET['giangvien'])) {
								echo 'value="' . $_GET['giangvien'] . '"';
							} ?>
							class="giangvien form-control" style="width: 150px; display: inline-block;" placeholder="Tên Giảng viên" />

						<input type="text" name="hocphan"
							<?php if (isset($_GET['hocphan'])) {
								echo 'value="' . $_GET['hocphan'] . '"';
							} ?>
							class="hocphan form-control" style="width: 150px; display: inline-block;" placeholder="Tên học phần" />

						<button class="tim btn btn-success" style="margin-bottom: 0;">Tìm kiếm</button>

					</div>
				</div>
				<div class="clearfix"></div>
			</div>
			<div class="x_content">
				<p class="text-muted font-13 m-b-30">

				</p>

				<table style="margin-top:-20px;" class="table table-striped table-bordered">
					<thead>
						<tr>
							<th>STT</th>
							<th width="20%">Tên lớp học phần</th>

							<th width="20%">Giảng viên</th>
							<th>Thời khóa biểu</th>
							<th>Phòng học</th>
							<th>Tuần học</th>
							<th style="text-align:center">Sỉ số</th>
							<th>Lịch trình giảng dạy</th>

						</tr>
					</thead>

					<tbody class="lophocphan">
						<?php $stt = 1;
						$temp = 0;
						$ten = "";
						?>
						@foreach($dsLophp as $item)
						<?php



						$down = 100;
						//TUAN

						if ($item->tuan != "") {

							$oth = explode(">", $item->tuan);
							if (count($oth) > 0) {
								try {
									$ketthuc = $oth[1];
									$down = (int)$ketthuc - $tuanhientai;
								} catch (Exception $e) {
								}
							}
						}
						$trongso = $trongso_map[$item->id] ?? [];

						//NẾU LÀ HỌC PHẦN ĐỒ ÁN THÌ BỎ QUA
						$doan = false;
						foreach ($trongso as $i) {
							if ($i->id == 1 and ($i->trongso == 0.5 or $i->trongso == 0.3)) {
								$doan = true;
								break;
							}
						}
						//if ($doan) continue;

						?>
						<tr class="even pointer">
							<td class=" " align="center">
								<?php
								$doan = false;
								if ($item->lhp_id == "") {
									echo $stt . " ";
									$stt++;
									$thuchanh = false;
								} else {
									$thuchanh = true;
								}

								//KIEM TRA MON DO AN THI BO QUA
								$hocphanId = array(17, 32, 48, 66, 87, 5, 29, 40, 57, 72, 84, 98, 102, 53);
								if (in_array($item->hocphan_id, $hocphanId)) {
									$thuchanh = true;
									$doan = true;
								}

								//KIEM TRA GDTC
								$hocphanId = array(8, 18, 33, 50);
								if (in_array($item->hocphan_id, $hocphanId)) {
									$thuchanh = true;
								}

								?>
							</td>
							<?php

							$tenhientai = str_replace("_", "", $item->tenlop);
							if ($ten == "" || $tenhientai != $ten) {
							?>
								<td style="vertical-align:middle" class=" "><a href="#">{!! $item->tenlop !!}</a>


								</td>
							<?php
							} else {
							?>
								<td style="vertical-align:middle" class=" "><a href="#">{!! $item->tenlop !!}</a>
								<?php
							}

							//DAT TEN CHO CAI SAU
							$ten = $item->tenlop;

								?>





								<td style="vertical-align:middle" class=" ">

									{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}

								</td>

								<td class=" ">


									Thứ <?php echo $item->thu ? $item->thu . " | " : ""; ?>
									<?php echo $item->tiet ? "Tiết " . $item->tiet . " " : ""; ?>

								</td>
								<td style="vertical-align:middle">
									<?php

									if ($item->phong != "") {
										if ($item->phong[0] != "K" && $item->phong != "_") {
											echo "V." . $item->phong;
										} else {
											echo $item->phong ? $item->phong . "" : "";
										}
									} else {
										echo "Chưa xếp phòng";
									}

									?>
								</td>
								<td>
									<?php echo $item->tuan ? $item->tuan . "" : ""; ?>

									<?php
									/*
					if ($down <0){
						#ecf983
						echo "<br/><b style='color: #008000'><!--Lớp đã kết thúc--></b>";
					}else if($down == 0){
						echo "<br/>Đây là tuần học cuối cùng";
					}else if ($down <= 6){
					
						echo "<br/>Còn <b style='color: red'>".$down."</b> tuần nữa";
						}else{}
						*/
									?>
								</td>
								<td align="center">
									<?php


									if ($item->soluong == "") {
										//$c = DB::select('SELECT count(id) AS total from table_svlophocphan WHERE idlop = '.$item->id);
										//echo $c != null ? $c[0]->total : "";

									} else {
										echo $item->soluong;
									}
									?>
								</td>
								<td align="center">
									<a href="/admincp/noi-dung-giang-day/<?php echo $item->id; ?>"><i class="fa fa-print" aria-hidden="true"></i></a>
								</td>



						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<script type="text/javascript">
		function SummerizeTable(table) {
			$(table).each(function() {
				$(table).find('td:nth-child(2), td:nth-child(3), td:nth-child(5)').each(function() {
					var $this = $(this);
					var col = $this.index();
					var html = $this.html();
					var row = $(this).parent()[0].rowIndex;
					var span = 1;
					var cell_above = $($this.parent().prev().children()[col]);

					// look for cells one above another with the same text
					while (cell_above.html() === html) { // if the text is the same
						span += 1; // increase the span
						cell_above_old = cell_above; // store this cell
						cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
					}

					// if there are at least two columns with the same value, 
					// set a new span to the first and hide the other
					if (span > 1) {
						// console.log(span);
						$(cell_above_old).attr('rowspan', span);
						$this.hide();
					}

				});
			});
		}

		$(document).ready(function() {
			SummerizeTable(".table");
			$(".tkb").addClass("active");
			$('.tim').click(function() {
				var sapxep = $(".sapxep").val();
				var thu = $(".thu").val();
				var giangvien = $(".giangvien").val();
				var hocphan = $(".hocphan").val();
				window.location.href = window.location.pathname + "?sapxep=" + sapxep + "&thu=" + thu + "&giangvien=" + giangvien + "&hocphan=" + hocphan;
			});

			$('.giangvien').on('keypress', function(e) {
				if (e.which === 13) {
					$('.tim').click();
				}
			});

			$('.hocphan').on('keypress', function(e) {
				if (e.which === 13) {
					$('.tim').click();
				}
			});
		});
	</script>

	<!-- /top tiles -->
	<!-- /page content -->

	@stop
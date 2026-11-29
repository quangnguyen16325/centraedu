@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->


<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">


			<div class="col-md-7">
				<h2>Danh sách lớp học phần
			</div>
			<div class="col-md-5 row">
				<select class="sapxep form-control  col-md-6" style="width:50% !important">
					<?php
					$hocphan = "";
					$giangvien = "";
					$phong = "";
					$ngaytao = "";

					?>


					@if (!isset($_GET["sapxep"]))
					@endphp
					@elseif ($_GET["sapxep"]=="sapxep_hocphan")
					@php
					$hocphan = "selected";
					@endphp
					@elseif ($_GET["sapxep"]=="sapxep_giangvien")
					@php
					$giangvien = "selected";
					@endphp
					@elseif ($_GET["sapxep"]=="sapxep_phong")
					@php
					$phong = "selected";
					@endphp
					@elseif ($_GET["sapxep"]=="sapxep_ngaytao")
					@php
					$ngaytao = "selected";
					@endphp
					@endif
					<option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
					<option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
					<option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>
					<option {{$ngaytao}} value="sapxep_phong">Ngày tạo</option>

				</select>
				<select class="thu form-control  col-md-6" style="width:50% !important">
					<?php
					$thu2 = "";
					$thu3 = "";
					$thu4 = "";
					$thu5 = "";
					$thu6 = "";
					$thu7 = "";
					?>
					@if (!isset($_GET["thu"]))
					@endphp
					@elseif ($_GET["thu"]=="Hai")
					@php
					$thu2 = "selected";
					@endphp
					@elseif ($_GET["thu"]=="Ba")
					@php
					$thu3 = "selected";
					@endphp

					@elseif ($_GET["thu"]=="Tư")
					@php
					$thu4 = "selected";
					@endphp
					@elseif ($_GET["thu"]=="Năm")
					@php
					$thu5 = "selected";
					@endphp
					@elseif ($_GET["thu"]=="Sáu")
					@php
					$thu6 = "selected";
					@endphp
					@elseif ($_GET["thu"]=="Bảy")
					@php
					$thu7 = "selected";
					@endphp

					@endif

					<option {{$thu2}} value="">(Tất cả Thứ)</option>
					<option {{$thu2}} value="Hai">Thứ Hai</option>
					<option {{$thu3}} value="Ba">Thứ Ba</option>
					<option {{$thu4}} value="Tư">Thứ Tư</option>
					<option {{$thu5}} value="Năm">Thứ Năm</option>
					<option {{$thu6}} value="Sáu">Thứ Sáu</option>
					<option {{$thu7}} value="Bảy">Thứ Bảy</option>



				</select>
				<select class="hocky form-control col-md-5" style="width:30% !important">
					<?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])) {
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
					<?php
					} else {
					?>

						<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
						<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
						<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
					<?php
					}
					?>
				</select>

				<!-- Năm học -->
				<select class="namhoc form-control col-md-5" style="width:45% !important">
					<?php

					if (!isset($_GET['hocky'])) {
					?>
						@foreach ($namhoc as $item)
						<?php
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
						@endforeach
					<?php
					} else {
					?>
						@foreach ($namhoc as $item)
						<?php
						if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						else $e = "";
						?>
						<option <?php echo $e; ?> value="{!! $item['id'] !!}">
							Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
						</option>
						@endforeach
					<?php
					}
					?>
				</select>

				<div class="col-md-2" style="width:20% !important">
					<button class="tim btn btn-success">Tìm</button>
					<button onclick="window.location.replace('/admincp/danh-sach-lopHP-check?admin');" class="tim btn btn-primary">Lọc</button>
				</div>

			</div>
		</div>




		</h2>
		<div class="clearfix"></div>
	</div>
	<div class="x_content">
		<p class="text-muted font-13 m-b-30">

		</p>

		<table class="table ">
			<thead>
				<tr>
					<th>STT</th>
					<th width="20%">Lớp học phần</th>

					<th width="1%">Giảng viên</th>
					<th>Thời khóa biểu</th>
					<th>Sỉ số</th>
					<th>Lớp dự kiến</th>
					<th>Ghi chú</th>
				</tr>
			</thead>

			<tbody class="lophocphan">
				<?php $stt = 1;
				$temp = 0;
				$ten = "";
				?>
				@foreach($dsLophp as $item)
				<?php

				$ghichu = "";


				$trongso = $trongsoMap[$item->id];




				$c = $studentCountMap[$item->id];



				//LOAI BO CAO DANG
				if (strpos($item->tenlop, '*') !== false) {
				?>
					@continue
					<?php
				}


				//KIEM TRA LOAI BO
				if (isset($_GET['admin'])) {
					if ($c != null) {

						//NEU THAP HON 25
						if ($c->total > 25) { ?> @continue <?php }
													} else {
															?> @continue <?php
													}
												}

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
						<td class=" "><a href="#">{!! $item->tenlop !!}</a>


						</td>
					<?php
					} else {
					?>
						<td></td>
					<?php
					}

					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;

					?>





					<td class=" ">

						<a href="<?php echo route('canbo.viewcanbo', $item->gv_id); ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</a>

						<?php
						if ($item->ten2 != "") {
						?>
							<br />
							<a href="<?php echo route('canbo.viewcanbo', $item->gv_id2); ?>">{!! $item->chucdanh2 !!}.{!! $item->hodem2 !!} {!! $item->ten2 !!}</a>
						<?php
						}
						?>
					</td>

					<td class=" ">

						<?php echo $item->thu ? $item->thu . " | " : ""; ?>
						<?php echo $item->tiet ? $item->tiet . " | " : ""; ?>
						<?php echo $item->phong ? $item->phong . "" : ""; ?>
						<br />
						<?php echo $item->tuan ? $item->tuan . "" : ""; ?>
					</td>
					<td>
						<?php
						if ($c != null) {
							if ($c->total < 20) {
								$canhbao = "DỰ KIẾN HỦY";
								echo "<span style='orange'>" . $c->total . '/' . $item->soluong . '</span>';
							} else {
								echo "<span>" . $c->total . '/' . $item->soluong . '</span>';
							}
						} else {
							$canhbao = "HỦY";
							echo "<span style='color: red'>Chưa có</span>";
						}
						?>

					</td>
					<td>


					</td>


					<td align="center">
						<?php echo $ghichu; ?>
						<a href="<?php echo route('ad.themSinhvienLHP', $item->id); ?>"><button style="cursor:pointer" class="btn btn-light">Quản lý</button></a><br />
					</td>



				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$('.tim').click(function() {
			var thu = $(".thu").val();
			var hocky = $(".hocky").val();
			var namhoc = $(".namhoc").val();
			var sapxep = $(".sapxep").val();

			window.location.href = "/admincp/danh-sach-lopHP-check?thu=" + thu + "&hocky=" + hocky + "&namhoc=" + namhoc + "&sapxep=" + sapxep;

		});

	});
</script>

<!-- /top tiles -->
<!-- /page content -->
@stop
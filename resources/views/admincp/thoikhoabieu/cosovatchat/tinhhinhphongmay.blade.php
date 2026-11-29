@section('pageTitle', 'Thời khóa biểu - Kế hoạch – Thời khóa biểu giảng viên')
@extends('admincp.ad_master')
@section('content')

<?php
$nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;

$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;
$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);

$bg = json_decode(setting("app.bg_colors", "[\"335237\",\"4d5233\",\"523333\",\"334552\",\"335237\",\"334b52\",\"524833\",\"52334d\"]"), true);
$bg_select = 0;

if (isset($_GET['tuan'])) {
	$tuanhientai = $_GET['tuan'];
}
?>
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">


			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<div class="x_title row">


                <div class="col-md-12">
                    <h2 style="font-weight:bold; margin-bottom: 20px;">Khảo sát tình hình sử dụng phòng máy</h2>
                </div>
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label style="font-weight: 600;">Tuần</label>
                            <input type="number" class="form-control tuan" min="1" max="55" value="{{ $tuanhientai }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label style="font-weight: 600;">Thứ</label>
                            <select class="form-control thu">
                                <option value="Hai" {{ $weekday == 'Hai' ? 'selected' : '' }}>Thứ Hai</option>
                                <option value="Ba" {{ $weekday == 'Ba' ? 'selected' : '' }}>Thứ Ba</option>
                                <option value="Tư" {{ $weekday == 'Tư' ? 'selected' : '' }}>Thứ Tư</option>
                                <option value="Năm" {{ $weekday == 'Năm' ? 'selected' : '' }}>Thứ Năm</option>
                                <option value="Sáu" {{ $weekday == 'Sáu' ? 'selected' : '' }}>Thứ Sáu</option>
                                <option value="Bảy" {{ $weekday == 'Bảy' ? 'selected' : '' }}>Thứ Bảy</option>
                                <option value="CN" {{ $weekday == 'CN' ? 'selected' : '' }}>Chủ Nhật</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label style="font-weight: 600;">Học kỳ</label>
                            <select class="form-control hocky">
                                <option value="1" {{ (isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh['hocky']) == 1 ? 'selected' : '' }}>Học kỳ 1</option>
                                <option value="2" {{ (isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh['hocky']) == 2 ? 'selected' : '' }}>Học kỳ 2</option>
                                <option value="3" {{ (isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh['hocky']) == 3 ? 'selected' : '' }}>Học kỳ hè</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label style="font-weight: 600;">Năm học</label>
                            <select class="form-control namhoc">
                                @foreach ($namhoc as $item)
                                    <option value="{{ $item['id'] }}" {{ (isset($_GET['namhoc']) ? $_GET['namhoc'] : $nhHienhanh['id']) == $item['id'] ? 'selected' : '' }}>
                                        Năm học {{ $item['nambatdau'] }} - {{ $item['namketthuc'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label style="visibility: hidden; display:block">Tìm</label>
                            <button class="tim btn btn-success" style="width: 100%;"><i class="fa fa-search"></i> Tìm kiếm</button>
                        </div>
                    </div>
                </div>
			</div>




			</h2>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
            <style>
                .mb-3 { margin-bottom: 15px; }
				.table th {
					text-align: center;
                    background-color: #f8f9fa;
                    font-weight: 600;
                    color: #495057;
				}
                .GridHeader th { background-color: #e9ecef; }
				table td {
					padding: 0px !important;
                    border-color: #dee2e6 !important;
				}
                .table-bordered { border: 1px solid #dee2e6; }
			</style>
			<table border="1" class="table table-striped table-bordered" style="text-align:center" align="center" cellspacing="0" cellpadding="0" style="width:100%">
				<tbody>
					<tr>
						<th rowspan="2" style="width:100px;">Phòng</th>
						<th colspan="10">Tiết</th>
					</tr>
					<tr class="GridHeader">
						<th style="width:70px;">1<br />(7h30)</th>
						<th style="width:70px;">2<br />(8h30)</th>
						<th style="width:70px;">3<br />(9h30)</th>
						<th style="width:70px;">4<br />(10h00)</th>
						<th style="width:70px;">5<br />(11h30)</th>
						<th style="width:70px;">6<br />(13h00)</th>
						<th style="width:70px;">7<br />(14h00)</th>
						<th style="width:70px;">8<br />(15h00)</th>
						<th style="width:70px;">9<br />(16h00)</th>
						<th style="width:70px;">10<br />(17h00)</th>
					</tr>
					<?php

					foreach ($phong as $p) {
						$ten = $p->tenphong;
						if (!empty($p->tenphong) && ($p->tenphong[0] == "A" || $p->tenphong[0] == "B")) {
							$ten = "V." . $p->tenphong;
						}
					?>
						<tr class="GridRow">
							<td>
								<br /><?php echo $ten; ?><br>Số chỗ: <?php echo $p->socho; ?><br><br />
							</td>
							<?php

							$phong2 = $phong_map[$p->tenphong] ?? [];
							$t1 = "<td></td>";
							$t2 = "<td></td>";
							$t3 = "<td></td>";
							$t4 = "<td></td>";
							$t5 = "<td></td>";
							$t6 = "<td></td>";
							$t7 = "<td></td>";
							$t8 = "<td></td>";
							$t9 = "<td></td>";
							$t10 = "<td></td>";
							if ($phong2 != null) {
								$bg_select = rand(0, count($bg) - 1);


								foreach ($phong2 as $p2) {
									$tuans = Helper::convert_tuan($p2->tuan);

									if (strpos("," . $tuans . ",", "," . $tuanhientai . ",") !== false) {
									} else {
										continue;
									}

									if ($p2->tiet == "1->2") {
										$t1 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t2 = '';
									}
									if ($p2->tiet == "1->3") {
										$t1 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="3">' . $p2->tenlop . '</td>';
										$t2 = '';
										$t3 = '';
									}
									if ($p2->tiet == "1->4") {
										$t1 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="4">' . $p2->tenlop . '</td>';
										$t2 = '';
										$t3 = '';
										$t4 = '';
									}
									if ($p2->tiet == "2->3") {
										$t2 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t3 = '';
									}
									if ($p2->tiet == "2->4") {
										$t2 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="3">' . $p2->tenlop . '</td>';
										$t3 = '';
										$t4 = '';
									}
									if ($p2->tiet == "2->5") {
										$t2 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="4">' . $p2->tenlop . '</td>';
										$t3 = '';
										$t4 = '';
										$t5 = '';
									}
									if ($p2->tiet == "3->4") {
										$t3 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t4 = '';
									}
									if ($p2->tiet == "3->5") {
										$t3 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="3">' . $p2->tenlop . '</td>';
										$t4 = '';
										$t5 = '';
									}
									if ($p2->tiet == "4->5") {
										$t4 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t5 = '';
									}

									if ($p2->tiet == "6->7") {
										$t6 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t7 = '';
									}

									if ($p2->tiet == "6->8") {
										$t6 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="3">' . $p2->tenlop . '</td>';
										$t7 = '';
										$t8 = '';
									}
									if ($p2->tiet == "6->9") {
										$t6 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="4">' . $p2->tenlop . '</td>';
										$t7 = '';
										$t8 = '';
										$t9 = '';
									}
									if ($p2->tiet == "7->8") {
										$t7 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t8 = '';
									}
									if ($p2->tiet == "7->9") {
										$t7 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="3">' . $p2->tenlop . '</td>';
										$t8 = '';
										$t9 = '';
									}
									if ($p2->tiet == "7->10") {
										$t7 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="4">' . $p2->tenlop . '</td>';
										$t8 = '';
										$t9 = '';
										$t10 = '';
									}
									if ($p2->tiet == "8->9") {
										$t8 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t9 = '';
									}

									if ($p2->tiet == "8->10") {
										$t8 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="3">' . $p2->tenlop . '</td>';
										$t9 = '';
										$t10 = '';
									}
									if ($p2->tiet == "9->10") {
										$t9 = '<td style="color: #FFF; font-weight:bold; vertical-align: middle; background:#' . $bg[$bg_select] . '" colspan="2">' . $p2->tenlop . '</td>';
										$t10 = '';
									}
								}
							}
							echo $t1 . $t2 . $t3 . $t4 . $t5 . $t6 . $t7 . $t8 . $t9 . $t10;

							?>
						</tr>
					<?php
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$(".tkb").addClass("active");
		$('.tim').click(function() {
			//var loai = $(".loai").val(); // Removed as it was unused and broken
			var hocky = $(".hocky").val();
			var namhoc = $(".namhoc").val();
			var thu = $(".thu").val();
            var tuan = $(".tuan").val();

			window.location.href = window.location.pathname + "?thu=" + thu + "&hocky=" + hocky + "&namhoc=" + namhoc + "&tuan=" + tuan;
		});


	});
</script>

<!-- /top tiles -->
<!-- /page content -->

@stop
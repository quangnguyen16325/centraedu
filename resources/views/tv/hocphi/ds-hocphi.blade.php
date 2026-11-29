@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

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
		});
	</script>
<?php
	Session::put("flash_message", null);
}
?>

<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
				<h2>Sinh viên nộp học phí</h2>

				<div class="clearfix"></div>
			</div>

			<div class="x_content">
				<!-- Học kỳ -->
				<form method="GET" action="{{route('ad.getHPSV')}}" class="form-horizontal form-label-left">
					<div class="form-group">
						<label class="control-label col-md-3 col-sm-3 col-xs-6" for="first-name">
						</label>
						<div class="col-md-3 col-sm-3 col-xs-3">
							<select name="hocky" class="hocky2 select2_single form-control">

								<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
								<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
								<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>

							</select>
						</div>
						<div class="col-md-3 col-sm-3 col-xs-3">
							<select name="namhoc" class="namhoc2 select2_single form-control">
								<?php

								$hockyhientai = isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh->hocky;
								$namhochientai = isset($_GET['namhoc']) ? $_GET['namhoc'] : $nhHienhanh->id;
								$array = array();
								?>
								@foreach ($namhoc as $item)
								<?php
								if (!in_array($item['id'], $array)) {
									$array[] = $item['id'];
								} else {
									continue;
								}
								if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) {
									$e = "selected";
									$namhochientai = $item["nambatdau"] . " - " . $item["namketthuc"];
								} else $e = "";
								?>
								<option <?php echo $e; ?> value="{!! $item['id'] !!}">
									Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
								</option>
								@endforeach
							</select>
						</div>
					</div>



					<div class="clearfix"></div>
					<div class="form-group">
						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
						</label>
						<div class="col-md-3 col-sm-3 col-xs-12">
							<input type="text" id="masv" placeholder="Nhập Mã Sinh viên" name="maSV" class="form-control" value="{{($sinhvien==null)?"":$sinhvien->masv}}">

						</div>
						<div class="col-md-3 col-sm-3 col-xs-12">
							<button type="submit" class="btn btn-primary">Xem học phí</button>
						</div>
					</div>

					<div class="ln_solid"></div>

				</form>

				<!--<a href="/admincp/hoc-phi/luu_cache?namhoc=4&hocky=2"><button class="btn btn-success">Mỗi ngày click để truy xuất dữ liệu nợ</button></a>-->
			</div>
		</div>
	</div>
</div>
@if($sinhvien!=null)
<script>
	function khoanlephi(a) {
		if (a == true) {
			$("#khoanthuhocphi").hide();
			$("#khoanthukhac").show();
		} else {
			$("#khoanthukhac").hide();
			$("#khoanthuhocphi").show();

		}
		$("#thu").focus();
	}
</script>
<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
				<h2><b>{{$sinhvien->masv}}</b> | <a href="#" onclick="khoanlephi(false)">Sinh viên: <b>{{$sinhvien->hodem}} {{$sinhvien->ten}}</b></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" onclick="khoanlephi(true)">Các khoản lệ phí khác</a></h2>


				<a target="_blank" style="float:right; color: red" href="//daotao.vku.udn.vn/admincp/xac-nhan-hoc?namhoc=<?php echo $_GET['namhoc']; ?>&hocky=<?php echo $_GET['hocky']; ?>&masv=<?php echo $_GET['maSV']; ?>">Xác nhận khối lượng</a><br>
			</div>
			<div id="khoanthuhocphi" class="x_content">
				<table class="table table-striped jambo_table bulk_action">
					<thead>
						<tr class="headings">
							<th>
								<input type="checkbox" id="check-all" class="flat">
							</th>
							<th class="column-title">STT</th>
							<th class="column-title">Lớp học phần</th>

							<th class="column-title">Lần học</th>
							<th class="column-title">Số tín chỉ</th>
							<th class="column-title">Tiền học</th>
							<td>Hóa đơn</td>
							<th class="bulk-actions" colspan="7">
								<a class="antoo" style="color:#fff; font-weight:500;">Đã chọn ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$array_co = array();
						$problem = false;

						?>
						@if($hocphi == NULL || $hocphi=="")
						<tr>
							<td colspan="10">Chưa có hóa đơn</td>
						</tr>
						@else
						<?php $key = 1; ?>
						@foreach ($hocphi as $hp)
						<?php
						//echo("tuan|".$hp->hocphan_id);

						if (!in_array($hp->hocphan_id, $array_co)) {
							$array_co[] = $hp->hocphan_id;
						} else {

							$problem = true;
						}
						?>

						<tr class="even pointer">
							<td class="a-center ">
								@if(!$hp->dathu)
								<input type="checkbox" value="{!!$hp->svlhpid!!}" id="checkbox" class="flat" name="table_records">
								@endif
							</td>
							<td class=" " align="center">{!! $key++ !!}</td>
							<td>
								<?php
								if ($hp->tenlop == "") {
									if (strpos($hp->sobienlai, "GDGP") !== false) {
										echo "Giáo dục quốc phòng";
									}
									if (strpos($hp->sobienlai, "BHYT") !== false) {
										echo "Bảo hiểm y tế";
									}
								} else {
									echo $hp->tenlop;
								} ?>

							</td>

							<td>{!!$hp->lanhoc!!}</td>
							<td id="stc{!!$hp->svlhpid!!}" data-value="{!!$hp->masv!!}_{!!$hp->hocphan_id!!}_{!!$hp->lanhoc!!}_{!!$hp->idlop!!}_<?php echo $_GET['namhoc']; ?>_<?php echo $_GET['hocky']; ?>">{{$hp->soTC}}</td>

							<td id="hp{!!$hp->svlhpid!!}" value="78">{!! number_format(($hp->lanhoc==1)?$hoadon->dongia_hocmoi*$hp->soTC:$hoadon->dongia_hoclai*$hp->soTC) !!}</td>
							<td>

								<?php
								if ($hp->dathu) {
									$time = strtotime($hp->ngaythu);

									echo  $hp->sobienlai . " thu ngày <i>" . date('d/m/Y', $time) . "</i> &nbsp; &nbsp;";
								} ?>

								@if(($hp->dathu))
								<?php
								$str = "[";

								foreach ($hocphi as $h) {
									if ($h->sobienlai == $hp->sobienlai) {
										$str = $str . '"' . $h->hpid . '",';
									}
								}
								$str = substr($str, 0, strlen($str) - 1) . "]";
								?>
								<?php if ($hp->tenlop != "") {
								?>
									<a href="javascript: void(0)" onclick="inhoadon({{$str}})"><span class="glyphicon glyphicon-print"></span></a>
								<?php } ?>
								@endif
							</td>
						</tr>
						@endforeach

						<?php $key = 1;
						if ($chuahocphi != null) {
						?>

							@foreach ($chuahocphi as $hp)
							<?php
							if ($hp->soTC == 0) continue;
							?>

							<tr class="even pointer">
								<td class="a-center ">

									<input type="checkbox" value="{!!$hp->svlhpid!!}" id="checkbox" class="flat" name="table_records">

								</td>
								<td class=" " align="center">{!! $key++ !!}</td>
								<td>{!!$hp->tenlop!!}</td>

								<td>{!!$hp->lanhoc!!}</td>
								<td id="stc{!!$hp->svlhpid!!}" data-value="{!!$hp->masv!!}_{!!$hp->hocphan_id!!}_{!!$hp->lanhoc!!}_{!!$hp->idlop!!}_<?php echo $_GET['namhoc']; ?>_<?php echo $_GET['hocky']; ?>">{{$hp->soTC}}</td>
								<td id="hp{!!$hp->svlhpid!!}" value="78">{!! number_format(($hp->lanhoc==1)?$hoadon->dongia_hocmoi*$hp->soTC:$hoadon->dongia_hoclai*$hp->soTC) !!}</td>
								<td>

								</td>
							</tr>
							@endforeach
						<?php
						}
						?>

						@endif
					</tbody>
				</table>
				<h4> Tổng TC: <span style="color: red" id="sotc">0</span> TC (Đơn giá: <?php echo number_format($hoadon->dongia_hocmoi); ?>đ / TC)</h4>
				<h3> Số tiền học phí <span style="color: red" id="tongtien">0 </span> VND</h3>
				<?php
				// $hoanlai is now provided by handler (parameterized query - SQL injection fixed)
				if (count($hoanlai) > 0) {
					$tiengiam = $hoanlai[0]->tiengiam;

					//$tong = $tongkinhphi - $tiengiam;
				?>

					<h3> Số tiền giảm <?php echo $hoanlai[0]->ghichu; ?> <span style="color: red" id=""><?php echo number_format($tiengiam); ?> </span> VND</h3>

					<h3> Số tiền phải đóng <span style="color: red" id="tongtien2">0 </span> VND</h3>
				<?php
				} else {
				?>
					<input type="hidden" id="tongtien2" value="0" />
				<?php
				}
				?>
				<?php
				if ($problem) {
				?>
					<div class="alert alert-danger"><strong>Cảnh báo</strong>
						<br />Khối lượng đăng ký của sinh viên trong học kỳ này <span style="color: #FFF" id="sotc">gặp vấn đề</span>. Vui lòng <a style="color: yellow" href="https://fb.com/daotao.vku.udn.vn">inbox Fanpage Phòng Đào tạo</a> hoặc liên lạc Tuấn - 02363667113 để được hỗ trợ trước khi thao tác nộp học phí cho sv
					</div>
				<?php
				} else {
				?>


					<?php
					//KIEM TRA XEM CON THOI GIAN THU KHONG
					// $thoihannop and $excepts are now provided by handler

					//NEU THOI HAN DA HET VA CO EXCEPTION
					if ($thoihannop == null && $excepts != null) {

						$except = $excepts[0]->loaitru;
						$khoa = substr($sinhvien->masv, 0, 2);
						if ($khoa != $except) {
					?>
							<button class="disabled btn btn-danger">Đã quá thời hạn thu học phí</button>
							<script>
								alert("Đã quá thời hạn thu học phí");
							</script>
						<?php
						} else {
						?>
							<button id="thu" class="cfm btn btn-success"> THU TIỀN MẶT</button>
							<button id="thu2" class="cfm btn btn-primary"> GHI NHẬN CHUYỂN KHOẢN ONLINE </button>
						<?php
						}
					}

					//NEU THOI HAN NOP HET VA KHONG CO Exception
					if ($thoihannop == null && $excepts == null) {
						?>
						<button class="disabled btn btn-danger">Đã quá thời hạn thu học phí</button>
						<script>
							alert("Đã quá thời hạn thu học phí");
						</script>
						<?php
					} else if ($thoihannop == null && $excepts != null) {

						$except = $excepts[0]->loaitru;
						$khoa = substr($sinhvien->masv, 0, 2);
						if ($khoa == $except) {
						?>
							<button id="thu" class="cfm btn btn-success"> THU TIỀN MẶT</button>
							<button id="thu2" class="cfm btn btn-primary"> GHI NHẬN CHUYỂN KHOẢN ONLINE </button>
						<?php
						}
					} else {
						?>



						<button id="thu" class="cfm btn btn-success"> THU TIỀN MẶT</button>
						<button id="thu2" class="cfm btn btn-primary"> GHI NHẬN CHUYỂN KHOẢN ONLINE </button>
					<?php
					}
					?>
					<!--<button  id="thu3" class="cfm btn btn-primary"> GHI NHẬN APP AGRIBANK </button>-->
					<button id="hoadon" style="display: none" class="btn btn-warning" disabled="true"> Xuất hóa đơn </button>
					<img src="https://media.giphy.com/media/8RyJliVfFM6ac/giphy.gif" style="display: none; height: 40px" id="loading">
				<?php } ?>
			</div>

		</div>
		<div id="khoanthukhac" style="display:none" class="x_content">
			<table class="table table-striped jambo_table bulk_action">
				<thead>
					<tr class="headings">

						<th class="column-title">STT</th>
						<th class="column-title">Tên khoản thu</th>

						<th class="column-title">Nội dung</th>
						<th class="column-title">Số tiền</th>
						<td>Hóa đơn</td>
					</tr>
				</thead>
				<tbody>
					<script>
						function thaydoitenkhoanthu(linkdynamic) {
							tenkhoanthu = $("#tenkhoanthumoi").val();

							$("#thu_moi").attr("href", linkdynamic + "&noidung=" + tenkhoanthu);
							$("#thu_moi").show();

						}

						function thaydoitennoidung(linkdynamic) {
							tennoidung = $("#tennoidung").val();
							$("#thu_moi").attr("href", linkdynamic + "&noidung=" + tennoidung);
							$("#thu_moi").show();

						}
					</script>

					<?php $key = 1;

					?>
					@foreach ($cackhoanthu as $hp)
					<td><?php echo $key;
						$key++; ?></td>
					<td>
						<?php
						if ($hp->tenkhoanthu == "") {
						?>
							<input class="form-control" type="text" id="tenkhoanthumoi" onblur="thaydoitenkhoanthu('xuathoadonkhac?maSV=<?php echo $sinhvien->masv; ?>&sotien=<?php echo $hp->sotien; ?>&mauso=<?php echo $hp->mauso; ?>&kyhieu=<?php echo $hp->kihieu; ?>&id=<?php echo $hp->id; ?>&namhoc=<?php echo Request::get('namhoc'); ?>&hocky=<?php echo Request::get('hocky'); ?>')" value="" />
						<?php
						} else {
							echo $hp->tenkhoanthu;
						}
						?>
					</td>
					<td>
						<?php

						if ($hp->tenkhoanthu == "") {
						?>
							<input class="form-control" type="text" id="tennoidungmoi" onblur="thaydoitennoidung('xuathoadonkhac?maSV=<?php echo $sinhvien->masv; ?>&sotien=<?php echo $hp->sotien; ?>&mauso=<?php echo $hp->mauso; ?>&kyhieu=<?php echo $hp->kihieu; ?>&id=<?php echo $hp->id; ?>&namhoc=<?php echo Request::get('namhoc'); ?>&hocky=<?php echo Request::get('hocky'); ?>')" value="" />
						<?php
						} else {
							echo $hp->noidung;
						}
						?>

					</td>
					<td><?php echo $hp->sotien; ?></td>
					<td>

						<?php
						$danop = false;

						foreach ($hoadonlist as $hpdn) {
							if ($hpdn->khoanthu_id == $hp->id && $hpdn->khoanthu_id != "") {
								$danop = true;
							}
						}
						if ($danop) {
						?>
							Đã nộp
						<?php
						} else {
						?>
							<a
								<?php if ($hp->tenkhoanthu == "") {
									echo "style=display:none id='thu_moi'";
								} ?>
								onclick="return confirm('Bạn có chắc chắn thu hóa đơn này không?\n\nNội dung: <?php echo $hp->tenkhoanthu; ?>\nSố tiền: <?php echo $hp->sotien; ?>\n\nĐây là một thao tác rất nguy hiểm, sẽ được lưu vào hệ thống để truy vấn nếu cần thiết, do đó bạn cần cân nhắc trước khi thực hiện')" href="xuathoadonkhac?maSV=<?php echo $sinhvien->masv; ?>&sotien=<?php echo $hp->sotien; ?>&mauso=<?php echo $hp->mauso; ?>&kyhieu=<?php echo $hp->kihieu; ?>&id=<?php echo $hp->id; ?>&namhoc=<?php echo Request::get('namhoc'); ?>&hocky=<?php echo Request::get('hocky'); ?>"><button class=" btn btn-success"> THU TIỀN MẶT </button></a>

							<a
								<?php if ($hp->tenkhoanthu == "") {
									echo "style=display:none id='thu_moi'";
								} ?>
								onclick="return confirm('Bạn có chắc chắn thu hóa đơn này không?\n\nNội dung: <?php echo $hp->tenkhoanthu; ?>\nSố tiền: <?php echo $hp->sotien; ?>\n\nĐây là một thao tác rất nguy hiểm, sẽ được lưu vào hệ thống để truy vấn nếu cần thiết, do đó bạn cần cân nhắc trước khi thực hiện')" href="xuathoadonkhac?online=true&maSV=<?php echo $sinhvien->masv; ?>&sotien=<?php echo $hp->sotien; ?>&mauso=<?php echo $hp->mauso; ?>&kyhieu=<?php echo $hp->kihieu; ?>&id=<?php echo $hp->id; ?>&namhoc=<?php echo Request::get('namhoc'); ?>&hocky=<?php echo Request::get('hocky'); ?>"><button class=" btn btn-primary"> THU CHUYỂN KHOẢN</button></a>
						<?php
						}
						?>
					</td>


					<tr class="even pointer">

					</tr>


					@endforeach
				</tbody>
			</table>
			<h4> Tổng TC: <span style="color: red" id="sotc">0</span> TC (Đơn giá: <?php echo number_format($hoadon->dongia_hocmoi); ?>đ / TC)</h4>
			<h3> Số tiền <span style="color: red" id="tongtien">0 </span> VND</h3>


			<button id="hoadon" style="display: none" class="btn btn-warning" disabled="true"> Xuất hóa đơn </button>
			<img src="https://media.giphy.com/media/8RyJliVfFM6ac/giphy.gif" style="display: none; height: 40px" id="loading">
		</div>
		<h2>Danh sách hóa đơn của học kỳ <?php echo $hockyhientai; ?> năm học <?php echo $namhochientai; ?>:</h2>
		<table class="table table-bordered table-inverse table-hover">
			<thead>
				<tr>
					<th>STT</th>
					<td>Số biên lai</td>
					<td>Số tiền</td>
					<td>Người thu</td>
					<td>Ngày thu</td>
					<td>In</td>
				</tr>
			</thead>
			<tbody>
				<tr>

					@if($hoadonlist == NULL || $hoadonlist=="")
				<tr>
					<td colspan="4">Chưa có hóa đơn</td>
				</tr>
				@else

				<?php

				$sobienlai = array();

				?>
				@foreach ($hoadonlist as $key=>$item)
				<?php

				if (!in_array($item->sobienlai, $sobienlai)) {
					$sobienlai[] = $item->sobienlai;
				} else {
					continue;
				}

				?>
				@if($item->sobienlai)
				<td><a href="/admincp/hoc-phi/kiemtratructrac?masv=<?php echo Request::get('maSV'); ?>&hocky=<?php echo Request::get('hocky') ?>&namhoc=<?php echo Request::get('namhoc'); ?>"> {{$key+1}} </a></td>
				<td> {{sprintf('%0' . 7 . 's', $item->sobienlai )}} </td>
				<?php
				$tongtien = 0;

				if ($item->khoanthu_id != "") {
					// Use pre-loaded data from handler (SQL injection fixed)
					$khoankhac = isset($invoiceSpecialFees[$item->khoanthu_id]) ? $invoiceSpecialFees[$item->khoanthu_id] : [];
					$khoankhac = array_merge($invoiceBhytData, $khoankhac);

					if (count($khoankhac) > 0) {
						$tongtien = $khoankhac[0]->sotien;
					}
				}

				$str = "[";
				foreach ($hocphi as $h) {
					if ($h->sobienlai == $item->sobienlai) {
						$str = $str . '"' . $h->hpid . '",';
						$tongtien += ($h->lanhoc == 1) ? $hoadon->dongia_hocmoi * $h->soTC : $hoadon->dongia_hoclai * $h->soTC;
					}
				}
				$str = substr($str, 0, strlen($str) - 1) . "]";
				?>
				<td>{{number_format($tongtien)}}

					<?php
					if ($item->khoanthu_id == "") {
						// Use pre-loaded discount data from handler (SQL injection fixed)
						$giam = $giamData;
						if (count($giam) > 0) {
							echo "<br/>- " . number_format($giam[0]->tiengiam) . " <i>(Giảm " . $giam[0]->ghichu . ")</i>";
							echo "<br/>" . number_format($tongtien - $giam[0]->tiengiam);
						}
					}
					?>
				</td>
				<td>{{$item->hodem." ".$item->ten }}</td>

				<td>
					<?php
					$time = strtotime($item->ngaythu);
					echo date('d/m/Y', $time);
					?>
				</td>
				<td>
					<?php
					if ($item->khoanthu_id != "") {
						if (count($khoankhac) > 0) {

					?>

							<a href="xuathoadonkhac?maSV=<?php echo $khoankhac[0]->masv; ?>&noidung=<?php echo $khoankhac[0]->tenkhoanthu; ?>&sotien=<?php echo $tongtien; ?>&mauso=<?php echo $khoankhac[0]->mauso; ?>&kyhieu=<?php echo date("m") . "/" . date("Y") . "-" . $khoankhac[0]->kihieu; ?>&id=<?php echo $khoankhac[0]->khoanthu_id; ?>&namhoc=<?php echo Request::get('namhoc'); ?>&hocky=<?php echo Request::get('hocky'); ?>">In Hóa Đơn Số {{$item->sobienlai}}</a>
						<?php
						}
					} else {
						?>
						<a href="javascript: void(0)" onclick="inhoadon({{$str}})">In Hóa Đơn Số {{$item->sobienlai}}</a>
					<?php } ?>

					<?php
					if (session()->get('emailadmin') || session()->get('email') == "nlgiang@vku.udn.vn") {
					?>
						<a style="float:right" href="/admincp/hoc-phi/xoahoadon?masv={{$sinhvien->masv}}&namhoc=<?php echo Request::get('namhoc'); ?>&hocky=<?php echo Request::get('hocky'); ?>" onclick="return confirm('Bạn có chắc chắn xóa hóa đơn này không? Đây là một thao tác rất nguy hiểm, sẽ được lưu vào hệ thống để truy vấn nếu cần thiết, do đó bạn cần cân nhắc trước khi thực hiện')">Xóa</a>
					<?php
					}
					?>
				</td>

				</tr>
				@endif
				@endforeach
				@endif
			</tbody>
		</table>
		<a href="/admincp/hoc-phi/kiemtratructrac?masv=<?php echo Request::get('maSV'); ?>&hocky=<?php echo Request::get('hocky') ?>&namhoc=<?php echo Request::get('namhoc'); ?>"><button class="btn btn-primary">Khắc phục trục trặc</button></a>
	</div>
</div>

<!-- /top tiles -->
<!-- /page content -->
<script>
	var dic;
	var arr;

	$(document).ready(function() {


		function change() {
			// console.log(event);
			sotc = 0;
			tongtien = 0;
			dic = $(".flat:checked").map(function() {

				var tc = parseInt($('#stc' + $(this).val()).text());
				if (!isNaN(tc)) {
					sotc += parseInt(tc);
				}

				<?php if ($chuahocphi == null) { ?>
					if (sotc >= 14) {
						$(".cfm").prop('disabled', false);
					}
					<?php
					if (session()->get('emailadmin') || session()->get('emailtv')) {
					} else {
					?>else {
						$("#cfm").prop('disabled', true);
					}
				<?php
					}
				?>
			<?php }

				if (count($hocphi) < 2) {
			?>
				$(".cfm").prop('disabled', false);
			<?php
				}

			?>

			tongtien += retriveNumberWithoutCommas($('#hp' + $(this).val()).text());
			var res = $('#stc' + $(this).val()).attr("data-value");

			return res;
			}).toArray();


			if (dic.includes("on")) dic.splice(0, 1);
			$('#thu').css({
				display: (tongtien > 0) ? "" : "none"
			});
			$('#thu2').css({
				display: (tongtien > 0) ? "" : "none"
			});
			$('#thu3').css({
				display: (tongtien > 0) ? "" : "none"
			});

			$('#hoadon').css({
				display: (tongtien > 0) ? "" : "none"
			});
			$("#sotc").text(sotc);
			$("#tongtien").text(formatNumber(tongtien));
			tongtien2 = tongtien * 0.95;
			$("#tongtien2").text(formatNumber(tongtien2));
			// alert(event.type + ' callback');
		}

		var $checkbox = $("#check-all");

		$checkbox.click();


		$('input').on('ifChanged', function(event) {
			change();
		});

		let checkboxs = document.getElementsByTagName("input");
		for (let i = 1; i < checkboxs.length; i++) {
			checkboxs[i].checked = !checkboxs[i].checked;
		}
		change();
	});

	$(document).ready(function() {

		$('#hoadon').on('click', function(event) {
			event.preventDefault();
			/* Act on the event */
			console.log(dic);
			submit_post_via_hidden_form(
				'{!!route("ad.postXuatHoaDon")!!}', {
					_token: '{{ csrf_token() }}',
					maSV: "{{$sinhvien->masv}}",
					list_hp: dic
				}
			);
		});
		$('#thu').on('click', function(event) {
			event.preventDefault();

			namhoc = $(".namhoc2").children("option:selected").val();
			hocky = $(".hocky2").children("option:selected").val();


			ghichu = $("#tongtien2").html();
			if (ghichu != "") {
				ghichu = ghichu.replace(/,/g, '');
			} else {
				ghichu = 0;
			}

			$('#loading').css({
				display: ''
			})
			$.ajax({
				url: "{{route('ad.postThuHocPhi')}}",
				type: 'get',


				data: {
					hocphiIDList: dic,
					hocky: hocky,
					namhoc: namhoc,
					ghichu: ghichu,
					_token: '{{ csrf_token() }}'
				},
				success: function(e) {
					console.log(e);
					$('#loading').css({
						display: "none"
					});
					$('#hoadon').prop('disabled', false);
					location.reload();

				}
			})
		});

		$('#thu2').on('click', function(event) {
			event.preventDefault();

			namhoc = $(".namhoc").children("option:selected").val();
			hocky = $(".hocky").children("option:selected").val();


			ghichu = $("#tongtien2").html();
			if (ghichu != "") {
				ghichu = ghichu.replace(/,/g, '');
			} else {
				ghichu = 0;
			}

			$('#loading').css({
				display: ''
			})
			$.ajax({
				url: "{{route('ad.postThuHocPhi')}}",
				type: 'get',


				data: {
					hocphiIDList: dic,
					online: true,
					hocky: hocky,
					namhoc: namhoc,
					ghichu: ghichu,
					_token: '{{ csrf_token() }}'
				},
				success: function(e) {
					//console.log("{{route('ad.postThuHocPhi')}}?hocphiIDList="+dic+"&online=true&hocky=1&namhoc=5");
					console.log(e);
					$('#loading').css({
						display: "none"
					});
					$('#hoadon').prop('disabled', false);
					location.reload();

				}
			})
		});

		$('#thu3').on('click', function(event) {
			event.preventDefault();


			console.log(dic);
			return;
			$('#loading').css({
				display: ''
			})
			$.ajax({
				url: "{{route('ad.postThuHocPhi')}}",
				type: 'get',


				data: {
					hocphiIDList: dic,
					hocky: hocky,
					namhoc: namhoc,
					ghichu: ghichu,
					_token: '{{ csrf_token() }}'
				},
				success: function(e) {

					$('#loading').css({
						display: "none"
					});
					$('#hoadon').prop('disabled', false);
					location.reload();

				}
			})
		});
	});

	function retriveNumberWithoutCommas(x) {
		return Number(x.trim().replace(/[.*+?^${}()|[\]\\,]/g, ""));
	}

	function formatNumber(num) {
		return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
	}

	function inhoadon(bienlai) {
		submit_post_via_hidden_form(
			'{!!route("ad.postXuatHoaDon")!!}', {
				_token: '{{ csrf_token() }}',
				maSV: $("#masv").val(),
				hocky: $(".hocky").children("option:selected").val(),
				namhoc: $(".namhoc").children("option:selected").val(),
				list_hp: bienlai
			}
		);
	}

	function submit_post_via_hidden_form(url, params) {
		var f = $("<form target='_blank' method='POST' style='display:none;'></form>").attr({
			action: url
		}).appendTo(document.body);

		for (var i in params) {
			if (params.hasOwnProperty(i)) {
				$('<input type="hidden" />').attr({
					name: i,
					value: params[i]
				}).appendTo(f);
			}
		}

		f.submit();

		f.remove();
	}
</script>
@endif
@stop
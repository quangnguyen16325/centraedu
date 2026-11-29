@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<?php
$tuanhientai = $currentWeek;
?>

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">


			<div class="col-md-7">
				<h2>Danh sách các lớp học phần
			</div>
			<div class="col-md-5 row">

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
						$array = array();
					?>
						@foreach ($namhoc as $item)
						<?php
						if (in_array($item['id'], $array)) { ?> @continue <?php } else $array[] = $item['id'];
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
				</div>

			</div>
		</div>




		</h2>
		<div class="clearfix"></div>
	</div>
	<div class="x_content">
		<p class="text-muted font-13 m-b-30">

		</p>

		<table class="table table-striped table-bordered">
			<thead>
				<tr>
					<th>STT</th>
					<th width="20%">Lớp học phần</th>
					<th width="100">Trọng số</th>
					<th width="1%">Giảng viên</th>
					<th>In Điểm</th>
					<th>Thao tác</th>
					<th>Khảo thí so khớp</th>
					<th>Đào tạo so khớp</th>
					<th>Ghi chú</th>
				</tr>
			</thead>

			<tbody class="lophocphan">
				<?php $stt = 1;
				$temp = 0;
				$ten = "";
				$stthocphan = 1;
				$hocphan_ids = 0;
				?>
				@foreach($dsLophp as $item)
				<?php


				if ($item->lhp_id != "") { ?> @continue <?php }


													if ($hocphan_ids != $item->hocphan_id) {
														$tentam = "";
														$tam = explode("(", $item->tenlop);
														if (count($tam) > 0) {
															$tentam = $tam[0];
														}
														?>
					<tr>
						<td style="height:10px; background: #CCC; text-align:center">
							<?php echo $stthocphan++; ?>
						</td>
						<td style="text-transform:uppercase; height:10px; background: #CCC; text-align:center" colspan="8">
							<b><?php echo $tentam; ?></b>
							<a href="/khaothi/danh-sach-HP/<?php echo $item->hocphan_id; ?>"><button style="padding:2px; float:right" class="btn btn-success">Xuất DS SV </button>
						</td>
					</tr>
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
				<?php
													}

													$hocphan_ids = $item->hocphan_id;


													/*	
			$c = DB::table('table_svlophocphan')
			->where('idlop',$item->id)
			//->where('trangthai',0)
			->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
			*/
													$c = null;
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
						$hocphanIdDoAn = $exclusions['doanValues'];
						if (in_array($item->hocphan_id, $hocphanIdDoAn)) {
							//	$thuchanh = true;
							//	$doan = true;
						}

						//KIEM TRA GDTC
						$hocphanIdGDTC = $exclusions['gdtcValues'];
						if (in_array($item->hocphan_id, $hocphanIdGDTC)) {
							$thuchanh = true;
						}

						?>
					</td>
					<?php

					$tenhientai = str_replace("_", "", $item->tenlop);
					if ($ten == "" || $tenhientai != $ten) {
					?>
						<td class=" "><a href="/admincp/diem-hoc-phan/<?php echo $item->id; ?>">{!! $item->tenlop !!}</a></td>
					<?php
					} else {
					?>
						<td></td>
					<?php
					}

					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;

					?>




					<td width="10px" style="min-width:10px">
						<?php
						$trongso = $weightsMap[$item->id] ?? [];
						foreach ($trongso as $tsValue) {
							echo $tsValue . " ";
						}
						?>
						@foreach($trongso as $t)

						@endforeach
					</td>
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
						<br />
						{!! $item->dienthoai !!}
					</td>




					<td class="show" style="width:300px; height:100px;">
						<div>


							<a href="<?php echo route('khaothi.checkbangDiemgiuaky', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">Kiểm tra thành phần</button></a>
							<a href="<?php echo route('khaothi.checkbangDiemcuoiky', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">Kiểm tra điểm CK</button></a><a href="<?php echo route('ad.getDSEmailPublic', $item->id); ?>">
								<button style="cursor:pointer" class="btn btn-light">Email</button></a>


						</div>

					</td>

					<td class=" " style="width:250px">

						<?php if (!$thuchanh) { ?><a href="/admincp/diem-hoc-phan/<?php echo $item->id; ?>"><button class="btn btn-primary">Xem điểm</button></a><?php } ?>
						<?php
						if (session()->get('email') == "natuan@vku.udn.vn" || session()->get('email') == "ntnthu@vku.udn.vn" || session()->get('email') == "nttngan@vku.udn.vn" || session()->get('email') == "lhnthao@vku.udn.vn" || session()->get('email') == "ttthuy@vku.udn.vn" || session()->get('email') == "vtha@vku.udn.vn") {
						?>
							<?php if (!$thuchanh) { ?><a href="/admincp/trong-so/<?php echo $item->id; ?>"><button class="btn btn-light">Trọng số</button></a><?php } ?>
							<?php
							if ($item->trangthai == "0")
								if (session()->get('email') != "ntnthu@vku.udn.vn")
									if (!$thuchanh) { ?><a href="/gv/nhapdiem/<?php echo $item->id; ?>"><button class="btn btn-warning">Nhập điểm</button></a><?php } ?>
						<?php
						}
						?>
					</td>
					<td width="10%"><?php if (!$thuchanh) { ?>
							<?php
										if ($item->trangthai == 2) {
							?>
								<button class="btn btn-dark">Đã so khớp</button>
							<?php
										}
										if ($item->trangthai == 1) {
							?>
								<a href="/khaothi/bandiem/sokhop/<?php echo $item->id; ?>"><button class="btn btn-primary">Đã so khớp</button></a>
							<?php
										} else {
							?>
								<a href="/khaothi/bandiem/sokhop/<?php echo $item->id; ?>"><button class="btn btn-success">Khảo thí khóa</button></a>

						<?php
										}
									} ?>
					</td>

					<td width="10%"><?php if (!$thuchanh) { ?>
							<?php
										if ($item->trangthai == 2) {
							?><button class="btn btn-danger">Đào tạo đã KHÓA</button>
								<?php
										} else {
											if ($item->trangthai == 1) {
								?>
									<a href="/khaothi/bandiem/ptkt-sokhop/<?php echo $item->id; ?>"><button class="btn btn-success">Phụ trách Phòng <br />Khảo thí khóa</button></a>

						<?php
											}
										}
									} ?>
					</td>
					<td>
						<textarea style="color:red" id="note_<?php echo $item->id; ?>" onchange="updateNote('<?php echo $item->id; ?>')" placeholder="Ghi chú lại liên lạc GV" name="khaothi_ghichu"><?php echo $item->khaothi_ghichu; ?></textarea>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>
</div>

<script type="text/javascript">
	function updateNote(id) {
		$("#loading").show();



		var url = "{{ url('save_note_khaothi') }}";
		var token = '{{ csrf_token() }}';
		var note = $.trim($("#note_" + id).val());

		$.post(url, {
			note: note,
			id: id,
			_token: token
		}, function(data) {

			$("#loading").hide();
		});
	}


	$(document).ready(function() {
		$('.tim').click(function() {
			var thu = $(".thu").val();
			var hocky = $(".hocky").val();
			var namhoc = $(".namhoc").val();
			var sapxep = $(".sapxep").val();

			window.location.href = "/khaothi/nhanbangdiem/xem-tat-ca?hocky=" + hocky + "&namhoc=" + namhoc;

		});

	});
</script>
<img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
<!-- /top tiles -->
<!-- /page content -->

<?php
if (session()->get("email") == "lhnthao@vku.udn.vn" || session()->get("email") == "natuan@vku.udn.vn") {
?>
	<a href="/khaothi/khoa-diem?namhoc=4&hocky=2"><button class="btn btn-success btn-lg">Khóa điểm, chuyển điểm đào tạo</button></a>
<?php } ?>
<style>
	.show div {}

	.show:hover div {
		display: block !important
	}
</style>
@stop
@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->


<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">


			<div class="col-md-7">
				<h2>Danh sách các lớp học phần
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
						<th width="120">Trọng số</th>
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
					@continue($item->lhp_id != "")
					<?php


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
							$hocphanId = $monDoAnIds;
							if (in_array($item->hocphan_id, $hocphanId)) {
								//	$thuchanh = true;
								//	$doan = true;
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
							$trongso = $trongsoMap[$item->id];


							foreach ($trongso as $ts) {
								if ($ts->trongso == null) continue;
								echo $ts->trongso . " ";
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




						<td class="show" style="width:300px; white-space:nowrap;">
							<div>
								<a href="<?php echo route('gv.bangDiemDuThigiuaky', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">GK</button></a><a href="<?php echo route('ad.chonbangdiem', $item->id); ?>">
									<a href="<?php echo route('gv.bangDiemgiuaky', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">điểm GK</button></a><a href="<?php echo route('ad.chonbangdiem', $item->id); ?>">
										<a href="<?php echo route('gv.bangDiemDuThicuoiky', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">CK</button></a><a href="<?php echo route('ad.getDSEmail', $item->id); ?>">
											<a href="<?php echo route('gv.bangDiemcuoiky', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">điểm CK</button></a><a href="<?php echo route('ad.getDSEmailPublic', $item->id); ?>">
												<button style="cursor:pointer" class="btn btn-light">Email</button></a>

											<a href="<?php echo route('ad.chonbangdiem', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">DS thi</button></a>
											<a href="<?php echo route('ad.chonbangdiem2', $item->id); ?>"><button style="padding-top:0px; padding-bottom:0px; cursor:pointer" class="btn btn-light">DS phòng thi</button></a>
							</div>

						</td>

						<td class=" " style="width:280px; white-space:nowrap">

							<?php if (!$thuchanh) { ?><a href="/admincp/diem-hoc-phan/<?php echo $item->id; ?>"><button class="btn btn-primary btn-sm" style="margin:1px">Xem điểm</button></a><?php } ?>
							<?php
							if (session()->get('email') == "natuan@vku.udn.vn" || session()->get('email') == "ntnthu@vku.udn.vn" || session()->get('email') == "nttngan@vku.udn.vn" || session()->get('email') == "lhnthao@vku.udn.vn" || session()->get('email') == "ttthuy@vku.udn.vn" || session()->get('email') == "vtha@vku.udn.vn") {
							?>
								<?php if (!$thuchanh) { ?><a href="/admincp/trong-so/<?php echo $item->id; ?>"><button class="btn btn-light btn-sm" style="margin:1px">Trọng số</button></a><?php } ?>
								<?php
								if (!$thuchanh) {
									if (session()->get('email') != "ntnthu@vku.udn.vn") { ?>
										<a href="/gv/nhapdiem/<?php echo $item->id; ?>?nhap=gk"><button class="btn btn-info btn-sm" style="margin:1px">GK</button></a>
										<a href="/gv/nhapdiem/<?php echo $item->id; ?>?nhap=tp"><button class="btn btn-info btn-sm" style="margin:1px">TP</button></a>
										<a href="/gv/nhapdiem/<?php echo $item->id; ?>?nhap=ck"><button class="btn btn-info btn-sm" style="margin:1px">CK</button></a>
								<?php }
								} ?>
							<?php
							}
							?>
						</td>
						<td width="10%"><?php if (!$thuchanh) { ?>
								<?php
											if ($item->trangthai == 2) {
								?>
									<button class="btn btn-dark">Đã so khớp1</button>
								<?php
											}
											if ($item->trangthai == 1) {
								?>
									<a href="/khaothi/nhanbangdiem/sokhop/<?php echo $item->id; ?>"><button class="btn btn-primary">Đã so khớp</button></a>
								<?php
											} else {
								?>
									<a href="/khaothi/nhanbangdiem/sokhop/<?php echo $item->id; ?>"><button class="btn btn-success">Khảo thí khóa</button></a>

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
										<a href="/khaothi/nhanbangdiem/ptkt-sokhop/<?php echo $item->id; ?>"><button class="btn btn-success">Phụ trách Phòng <br />Khảo thí khóa</button></a>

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

			window.location.href = "/khaothi/danh-sach-lopHP?hocky=" + hocky + "&namhoc=" + namhoc;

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
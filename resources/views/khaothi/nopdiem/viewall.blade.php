@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Tình trạng nhập điểm</h2>

			<div class="clearfix"></div>
		</div>
		<div class="x_content">


			<div class="row" style="background: #ccc; padding:0px; position: fixed; bottom:0px; right:0px; width:85%; padding:10px; z-index:100;">
				<div class="col-md-2">Ngày cần điều chỉnh hàng loạt:</div>
				<div class="col-md-2"><input type="date" id="ngay" class="form-control" /></div>
				<input type="hidden" id="ngaythietlap" />
				<div class="col-md-2"><button onclick="ok()" class="btn btn-success">Thiết lập</button></div>
			</div>
			<script>
				function ok() {
					$("#ngaythietlap").val($("#ngay").val());
					alert("Đã thiết lập OK");


				}

				function thietlap(loai, idlop, a) {
					if ($("#ngaythietlap").val() != "") {

						$("#loading").show();

						$(a).parent().find("input").val($("#ngaythietlap").val());
						$(a).parent().find("input").css("background", 'none');

						link = "/khaothi/bandiem/luungay/" + loai + "-" + idlop + "?ngay=" + $("#ngaythietlap").val();
						$.get(link, function(data) {
							if (data != "") {
								$("#loading").hide();
							}
						});
					}
				}
				$(document).ready(function() {
					<?php
					if ($req->id != "") {
					?>
						var lop = <?php echo $req->id; ?>;
						$("#lop" + lop).css("background", "yellow");
						$([document.documentElement, document.body]).animate({
							scrollTop: $("#lop" + lop).offset().top
						}, 2000);
					<?php
					}
					?>

					$('input[type=date]').each(function() {
						if ($(this).val() == "") {
							$(this).css("background", "red");
						}
					})
				});
			</script>

			<br />
			<table id="tuan" class="table table-striped jambo_table bulk_action">

				<tr class="GridHeader">
					<th class="GridHeaderCell" rowspan="2">TT</th>
					<th class="GridHeaderCell" colspan="3">Lớp học phần</th>
					<th class="GridHeaderCell" colspan="3">Các cột điểm</th>
					<th class="GridHeaderCell" colspan="3">Hạn nhập điểm</th>
					<th class="GridHeaderCell" colspan="3">Gia hạn</th>
					<th class="GridHeaderCell" rowspan="2">Trễ hạn nhập điểm</th>
				</tr>
				<tr class="GridHeader">
					<th class="GridHeaderCell">Mã lớp </th>
					<th class="GridHeaderCell">Tên lớp </th>
					<th class="GridHeaderCell">Công thức điểm </th>
					<th class="GridHeaderCell">Giữa kỳ</th>
					<th class="GridHeaderCell">Thành phần</th>
					<th class="GridHeaderCell">Cuối kỳ</th>
					<th class="GridHeaderCell">Giữa kỳ</th>
					<th class="GridHeaderCell">Thành phần</th>
					<th class="GridHeaderCell">Cuối kỳ</th>
					<th class="GridHeaderCell">Giữa kỳ</th>
					<th class="GridHeaderCell">Thành phần</th>
					<th class="GridHeaderCell">Cuối kỳ</th>
				</tr>
				<?php
				$i = 1;

				$ten = "";
				$id_hocphanhientai2 = "";
				foreach ($lophocphan as $lop) {
					if ($lop->id_hocphan != $id_hocphanhientai2) {
						if ($id_hocphanhientai2 != "") {
				?>
							<tr style="background: #337ab785">
								<td colspan="14"></td>
							</tr>
					<?php
						}
						$id_hocphanhientai2 = $lop->id_hocphan;
					}
					?>
					<tr>
						<td id="lop<?php echo $lop->idlop; ?>"><?php echo $i++; ?></td>
						<td></td>
						<td>{!! $lop->tenlop !!}
							<br /><a target="_blank" href="/admincp/danh-sach-email-public/<?php echo $lop->idlop; ?>">DS</a>
						</td>
						<td><?php


							$trongso = $trongsoMap[$lop->idlop];

							$tami = 0;
							foreach ($trongso as $item_ts) {
								$tami++;
								if ($item_ts->trongso == 0) continue;
							?>
								{!! $item_ts->tentrongso !!} * {!! $item_ts->trongsothat !!}

							<?php
								if (count($trongso) != $tami) echo "+";
							}

							$khoadiem = $khoadiemMap[$lop->idlop];



							?>


							</span><br>
						</td>
						<td></td>
						<td></td>
						<td></td>
						<td>

							<input type="date" value="<?php echo ($khoadiem && $khoadiem->khoagiuaky) ? date('Y-m-d', strtotime($khoadiem->khoagiuaky)) : ""; ?>" /><button onclick="thietlap('khoagiuaky', <?php echo $lop->idlop; ?>, this)" class="btn btn-success">GK</button>
						</td>
						<td>
							<input type="date" value="<?php echo ($khoadiem && $khoadiem->khoathanhphan) ? date('Y-m-d', strtotime($khoadiem->khoathanhphan)) : ""; ?>" /><button onclick="thietlap('khoathanhphan', <?php echo $lop->idlop; ?>, this)" class="btn btn-success">TP</button>
						</td>
						<td>
							<input type="date" value="<?php echo ($khoadiem && $khoadiem->khoacuoiky) ? date('Y-m-d', strtotime($khoadiem->khoacuoiky)) : ""; ?>" /><button onclick="thietlap('khoacuoiky', <?php echo $lop->idlop; ?>, this)" class="btn btn-success">CK</button>
						</td>
						<td>
							<input type="date" value="<?php echo ($khoadiem && $khoadiem->khoagiuaky_giahan) ? date('Y-m-d', strtotime($khoadiem->khoagiuaky_giahan)) : ""; ?>" /><button onclick="thietlap('khoagiuaky_giahan', <?php echo $lop->idlop; ?>, this)" class="btn btn-success">V</button>
						</td>
						<td>
							<input type="date" value="<?php echo ($khoadiem && $khoadiem->khoathanhphan_giahan) ? date('Y-m-d', strtotime($khoadiem->khoathanhphan_giahan)) : ""; ?>" /><button onclick="thietlap('khoathanhphan_giahan', <?php echo $lop->idlop; ?>, this)" class="btn btn-success">V</button>
						</td>
						<td>
							<input type="date" value="<?php echo ($khoadiem && $khoadiem->khoacuoiky_giahan) ? date('Y-m-d', strtotime($khoadiem->khoacuoiky_giahan)) : ""; ?>" /><button onclick="thietlap('khoacuoiky_giahan', <?php echo $lop->idlop; ?>, this)" class="btn btn-success">V</button>
						</td>
						<td></td>
					</tr>
				<?php
				}
				?>
				<tr>
				</tr>
			</table>
		</div>
	</div>
</div>
<style>
	input[type="date"]::-webkit-datetime-edit,
	input[type="date"]::-webkit-inner-spin-button,
	input[type="date"]::-webkit-clear-button {
		color: #fff;
		position: relative;
	}

	input[type="date"]::-webkit-datetime-edit-year-field {
		position: absolute !important;
		border-left: 1px solid #8c8c8c;
		padding: 2px;
		color: #000;
		left: 56px;
	}

	input[type="date"]::-webkit-datetime-edit-month-field {
		position: absolute !important;
		border-left: 1px solid #8c8c8c;
		padding: 2px;
		color: #000;
		left: 26px;
	}


	input[type="date"]::-webkit-datetime-edit-day-field {
		position: absolute !important;
		color: #000;
		padding: 2px;
		left: 4px;

	}
</style>
</style>
<!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
	$(document).ready(function() {
		$('select').first().focus();
	});
</script>
<img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
@stop
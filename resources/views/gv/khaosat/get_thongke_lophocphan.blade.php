@extends('gv.master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">


			<div class="col-md-7">
				<h2>Danh sách các lớp học phần đã được đánh giá
			</div>
			<div class="col-md-5 row">


				<div class="col-md-2" style="width:20% !important">
					<button onclick="alert('Hiện nay chỉ mới có kết quả khảo sát lớp học phần HK2 2020-2021')" class="btn btn-success">Xem kết quả</button>
				</div>

			</div>
		</div>




		</h2>
		<div class="clearfix"></div>
	</div>
	<div class="x_content">
		<p class="text-muted font-13 m-b-30">
			<button onclick="startall(this)" class="btn btnclick btn-warning">Loading dữ liệu</button>

		</p>

		<table class="table table-striped table-bordered">
			<thead>
				<tr>
					<th>STT</th>
					<th width="10%">Họ tên</th>
					<th width="5%">Khoa</th>
					<th width="15%">Lớp học phần</th>
					<th width="20%">Số sinh viên khảo sát</th>
					<th width="20%">Tỉ lệ KS %</th>
					<th width="20%">Điểm TB / lớp HP (5 điểm)</th>
					<th width="20%">Xem chi tiết số liệu</th>


				</tr>
			</thead>

			<tbody class="lophocphan">
				<?php $stt = 1;
				$temp = 0;
				$ten = "";
				?>
				@foreach($dsLophp as $item)
				<?php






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
						$hocphanId = $exclusions['doanValues'];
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

					<td style="vertical-align:middle" class=" ">

						<a href="<?php echo route('canbo.viewcanbo', $item->gv_id); ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</a>

					</td>
					<td style="vertical-align:middle">

						<?php
						if ($item->phongban_id == 3) echo "Khoa Khoa học máy tính";
						if ($item->phongban_id == 4) echo "Khoa KTS&TMĐT";
						if ($item->phongban_id == 5) echo "Khoa Kĩ thuật máy tính và điện tử";
						if ($item->phongban_id == 14) echo "Tổ cơ bản";

						?>
					</td>
					<?php

					$tenhientai = str_replace("_", "", $item->tenlop);
					if ($ten == "" || $tenhientai != $ten) {
					?>
						<td class=" "><a href="/admincp/diem-hoc-phan/<?php echo $item->id; ?>">{!! $item->tenlop !!}</a>
						</td>
					<?php
					} else {
					?>
						<td></td>
					<?php
					}

					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;

					// Assuming $resultsMap is passed from the controller and contains the result for $item->id
					$ketqua_obj = $resultsMap[$item->id] ?? null;
					?>


					<td>
						<div style="display:none" class="loading3" id="loading3_<?php echo $item->id; ?>">
							<img width="32" src="/images/popup/loading.gif" />
						</div>

						<?php
						if ($ketqua_obj) {
							echo $ketqua_obj->soluong;
						} else {
						?>
							<button style="display:none" data-id="<?php echo $item->id; ?>" data-link="/admincp/khao-sat/thongKeLopHocPhanChiTiet3?id=<?php echo $item->id; ?>" class="check3 btn btn-success"></button>
						<?php
						}
						?>
					</td>

					<td>
						<div style="display:none" class="loading2" id="loading2_<?php echo $item->id; ?>">
							<img width="32" src="/images/popup/loading.gif" />
						</div>
						<?php
						if ($ketqua_obj) {
							echo $ketqua_obj->tile;
						} else {
						?>
							<button style="display:none" data-id="<?php echo $item->id; ?>" data-link="/admincp/khao-sat/thongKeLopHocPhanChiTiet2?id=<?php echo $item->id; ?>" class="check2 btn btn-success"> </button>
						<?php
						}
						?>
					</td>

					<td>
						<div style="display:none" class="loading1" id="loading1_<?php echo $item->id; ?>">
							<img width="32" src="/images/popup/loading.gif" />
						</div>
						<?php
						if ($ketqua_obj) {
							echo $ketqua_obj->diemtrungbinh;
						} else {
						?>

							<button style="display:none" data-id="<?php echo $item->id; ?>" data-link="/admincp/khao-sat/thongKeLopHocPhanChiTiet?id=<?php echo $item->id; ?>" class="check1 btn btn-success"> </button>

						<?php
						}
						?>
					</td>
					<td>
						<a href="{{ route('gv.khaosat.thongKeLopHocPhanChiTiet', ['id' => $item->id]) }}"><button class="btn btn-success">Chi tiết</button></a>
					</td>

				</tr>
				@endforeach
			</tbody>
		</table>


	</div>
</div>
</div>

<script type="text/javascript">
	const MIN_RANDOM = 100;
	const MAX_RANDOM = 500;
	const RANDOM_STEP = 102;

	function generateRandom(min, max, step) {
		const randomNum = min + Math.random() * (max - min);
		return Math.round(randomNum / step) * step;
	}

	function checklai() {
		$(".loadinglai2").each(function(i) {
			$(this).parent().click();
		});
		$(".loadinglai2").each(function(i) {
			$(this).parent().click();
		});
		$(".loadinglai3").each(function(i) {
			$(this).parent().click();
		});


	}

	ii1 = 0;
	ii2 = 0;
	ii3 = 0;
	size1 = 0;
	size2 = 0;
	size3 = 0;
	next = false;
	var interval = null;

	function startall(a) {
		$(a).hide();
		size1 = $(".check3").size();
		size2 = $(".check2").size();
		size3 = $(".check1").size();
		interval1 = setInterval(chay1, generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));


	}

	function chay1() {
		if (ii1 > size1) {
			interval2 = setInterval(chay2, generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
			clearInterval(interval1);
			return;
		}

		$(".check3").eq(ii1).click();
		ii1++;
	}

	function chay2() {
		if (ii2 > size2) {
			interval3 = setInterval(chay3, generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
			clearInterval(interval2);
			return;
		}

		$(".check2").eq(ii2).click();
		ii2++;
	}

	function chay3() {
		if (ii3 > size3) {

			clearInterval(interval3);
			return;
		}

		$(".check1").eq(ii3).click();
		ii3++;
	}



	function SummerizeTable(table) {
		$(table).each(function() {
			$(table).find('td:nth-child(2), td:nth-child(3)').each(function() {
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
	SummerizeTable(".table");
	$(".check1").click(function() {
		link = $(this).data("link");
		id = $(this).data("id");
		$("#loading1_" + id).find("img").addClass("loadinglai1");
		$("#loading1_" + id).show();
		$.get(link, function(data) {
			if (data != "") {
				$("#loading1_" + id).html(data);
			}
		});
	});

	$(".loading1").click(function() {

		link = $(this).parent().find("button").data("link");
		id = $(this).parent().find("button").data("id");

		$("#loading1_" + id).show();
		$.get(link, function(data) {
			if (data != "") {
				$("#loading1_" + id).html(data);
			}
		});
	});
	$(".loading2").click(function() {

		link = $(this).parent().find("button").data("link");
		id = $(this).parent().find("button").data("id");

		$("#loading2_" + id).show();
		$.get(link, function(data) {
			if (data != "") {
				$("#loading2_" + id).html(data);
			}
		});
	});


	$(".loading3").click(function() {

		link = $(this).parent().find("button").data("link");
		id = $(this).parent().find("button").data("id");

		$("#loading3_" + id).show();
		$.get(link, function(data) {
			if (data != "") {
				$("#loading3_" + id).html(data);
			}
		});
	});





	$(".check2").click(function() {
		link = $(this).data("link");
		id = $(this).data("id");
		$("#loading2_" + id).show();
		$("#loading2_" + id).find("img").addClass("loadinglai2");
		$.get(link, function(data) {
			if (data != "") {
				$("#loading2_" + id).html(data);
			}
		});
	});

	$(".check3").click(function() {
		link = $(this).data("link");
		id = $(this).data("id");
		$("#loading3_" + id).show();
		$("#loading3_" + id).find("img").addClass("loadinglai3");
		$.get(link, function(data) {
			if (data != "") {
				$("#loading3_" + id).html(data);
			}
		});
	});


	$(document).ready(function() {
		//$('.btnclick').click();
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
@stop
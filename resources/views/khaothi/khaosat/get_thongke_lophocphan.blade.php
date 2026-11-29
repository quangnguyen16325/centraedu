@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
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
				<h2>Danh sách các lớp học phần đã được đánh giá
			</div>
			<div class="col-md-5 row">
				<div class="col-md-4">
					<select class="hocky form-control" style="width:100%">
						<option value="">-- Học kỳ --</option>
						<option value="1" <?php if (isset($_GET['hocky']) && $_GET['hocky'] == '1') echo 'selected'; ?>>Học kỳ 1</option>
						<option value="2" <?php if (isset($_GET['hocky']) && $_GET['hocky'] == '2') echo 'selected'; ?>>Học kỳ 2</option>
						<option value="3" <?php if (isset($_GET['hocky']) && $_GET['hocky'] == '3') echo 'selected'; ?>>Học kỳ hè</option>
					</select>
				</div>
				<div class="col-md-5">
					<select class="namhoc form-control" style="width:100%">
						@foreach ($namhoc as $nh)
						<option value="{!! $nh['id'] !!}" <?php if (isset($_GET['namhoc']) && $_GET['namhoc'] == $nh['id']) echo 'selected'; elseif (!isset($_GET['namhoc']) && $nhHienhanh['id'] == $nh['id']) echo 'selected'; ?>>
							{!! $nh['nambatdau'] !!} - {!! $nh['namketthuc'] !!}
						</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-3">
					<button class="tim btn btn-success form-control">Tìm</button>
				</div>
			</div>
		</div>




		</h2>
		<div class="clearfix"></div>
	</div>
	<div class="x_content">
		<p class="text-muted font-13 m-b-30">
			<button onclick="startall(this)" class="btn btn-warning">Bắt đầu</button>
			<button onclick="$('.check3').show()" class="btn btn-warning">Hiển thị</button>

		</p>

		<table class="table table-striped table-bordered">
			<thead>
				<tr>
					<th>STT</th>
					<th width="10%">Họ tên</th>
					<th width="5%">Khoa</th>
					<th width="15%">Lớp học phần</th>
					<th width="20%">Số sinh viên khảo sát</th>
					<th width="20%">Tỉ lệ KS</th>
					<th width="20%">Điểm TB / lớp HP</th>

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
				$ketqua_obj = $resultsMap[$item->id] ?? null;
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

							<?php
							if ($item->trangthai == 1) {
								echo "<br/><b>Đã khóa điểm</b>";
							}
							?>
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


					<td>
						<div style="display:none" class="loading3" id="loading3_<?php echo $item->id; ?>">
							<img width="32" src="/images/popup/loading.gif" />
						</div>

						<?php
						if ($ketqua_obj) {
							echo $ketqua_obj->soluong;
						?>

						<?php
						}
						?>
						<button style="display:none" data-id="<?php echo $item->id; ?>" data-link="/admincp/khao-sat/thongKeLopHocPhanChiTiet3?id=<?php echo $item->id; ?>&namhoc=<?php echo isset($_GET['namhoc']) ? $_GET['namhoc'] : ""; ?>&hocky=<?php echo isset($_GET['hocky']) ? $_GET['hocky'] : ""; ?>" class="check3 btn btn-success"></button>
						<?php

						?>

					</td>

					<td>
						<div style="display:none" class="loading2" id="loading2_<?php echo $item->id; ?>">
							<img width="32" src="/images/popup/loading.gif" />
						</div>
						<?php
						if ($ketqua_obj) {
							echo $ketqua_obj->tile;
						}

						?>
						<button style="display:none" data-id="<?php echo $item->id; ?>" data-link="/admincp/khao-sat/thongKeLopHocPhanChiTiet2?id=<?php echo $item->id; ?>" class="check2 btn btn-success"> </button>
						<?php

						?>
					</td>

					<td>
						<div style="display:none" class="loading1" id="loading1_<?php echo $item->id; ?>">
							<img width="32" src="/images/popup/loading.gif" />
						</div>
						<?php
						if ($ketqua_obj) {
							echo $ketqua_obj->diemtrungbinh;
						}
						?>

						<button style="display:none" data-id="<?php echo $item->id; ?>" data-link="/admincp/khao-sat/thongKeLopHocPhanChiTiet?id=<?php echo $item->id; ?>" class="check1 btn btn-success"> </button>

						<?php

						?>
					</td>
					<td>
						<a target="_blank" href="{{ route('gv.khaosat.thongKeLopHocPhanChiTiet', ['id' => $item->id]) }}"><button class="btn btn-success">Chi tiết</button></a>
						<a target="_blank" href="/gv/tai-thongKeLopHocPhanChiTiet?id=<?php echo $item->id; ?>"><button class="btn btn-primary">Excel</button></a>
					</td>

				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>
</div>

<script type="text/javascript">
	const MIN_RANDOM = 1;
	const MAX_RANDOM = 100;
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

	var ii3 = 0, size3 = 0;
	var activeInterval = null;
	var finished = false;

	function showToast(msg) {
		var toast = $('<div style="position:fixed;top:20px;right:20px;background:#1e3a5f;color:#fff;padding:14px 28px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2);animation:fadeIn .3s">' + msg + '</div>');
		$('body').append(toast);
		setTimeout(function(){ toast.fadeOut(500, function(){ toast.remove(); }); }, 4000);
	}

	function startall(a) {
		if (activeInterval) return;
		$(".check1").show();
		$(".check2").show();
		$(".check3").show();
		$(a).hide();
		size3 = $(".check3").length;
		ii3 = 0;
		finished = false;
		activeInterval = setInterval(chay3, generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
	}

	function chay3() {
		if (ii3 >= size3) {
			clearInterval(activeInterval);
			activeInterval = null;
			if (!finished) {
				finished = true;
				showToast('<i class="fa fa-check-circle mr-2"></i> Đã hoàn thành tải dữ liệu khảo sát (' + size3 + ' lớp)');
			}
			return;
		}
		$(".check3").eq(ii3).click();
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
		$('.tim').click(function() {
			var thu = $(".thu").val();
			var hocky = $(".hocky").val();
			var namhoc = $(".namhoc").val();
			var sapxep = $(".sapxep").val();

			window.location.href = "/admincp/khao-sat/thongKeLopHocPhan?hocky=" + hocky + "&namhoc=" + namhoc;

		});

	});
</script>
<img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
<!-- /top tiles -->
<!-- /page content -->
@stop
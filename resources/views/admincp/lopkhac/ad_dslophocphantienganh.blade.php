@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<?php
$namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");
$tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;
$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);

?>

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">


			<div class="col-md-7">
				<h2>Danh sách lớp học phần
			</div>
			<div class="col-md-5 row">



			</div>




			</h2>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<p class="text-muted font-13 m-b-30">

			</p>
			<table class="table table-striped jambo_table bulk_action">
				<thead>
					<tr>
						<th>STT</th>
						<th width="20%">Lớp học phần</th>
						<th width="1%">SL</th>
						<th width="1%">Giảng viên</th>
						<th>Thời khóa biểu</th>
						<th colspan="2">In bảng điểm </th>
						<th>Điểm</th>
						<th>Đào tạo so khớp</th>
					</tr>
				</thead>

				<tbody class="lophocphan">
					<?php $stt = 1;
					$temp = 0;

					?>
					@foreach($dsLophp as $item)
					<?php



					$down = 100;
					//TUAN

					if ($item->tuan != "") {
						$item->tuan = Helper::convert_tuan($item->tuan);
						$oth = explode(",", $item->tuan);
						try {
							if (count($oth) > 0) {
								$ketthuc = $oth[count($oth) - 1];
								$down = (int)$ketthuc - $tuanhientai;
							}
						} catch (Exception $e) {
						}
					}
					$trongso = DB::table('table_trongso_lhp')
						->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
						->where('table_trongso_lhp.id_lhp', $item->id)
						->orderBy('table_trongso.trongso')
						->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'tentrongso', 'table_trongso.id')
						->get();

					//NẾU LÀ HỌC PHẦN ĐỒ ÁN THÌ BỎ QUA
					$doan = false;
					foreach ($trongso as $i) {
						if ($i->id == 1 and ($i->trongso == 0.5 or $i->trongso == 0.3)) {
							$doan = true;
							break;
						}
					}
					if ($doan) continue;


					$c = DB::table('table_svlophocphan')
						->where('idlop', $item->id)
						->groupBy('idlop')
						->select(DB::raw('COUNT(id) AS total'))
						->first();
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
							$doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
							$hocphanId = explode(",", $doan->values);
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
						<td class=" "><a href="<?php echo route('ad.getDiemHocPhan', $item->id); ?>">{!! $item->tenlop !!}</a>
							<a href="<?php echo route('ad.getDSEmail', $item->id); ?>">_</a>
							<a href="<?php echo route('ad.getSuaLopHP', $item->id); ?>">_</a>
							<br />
							<?php if (!$thuchanh) { ?>
								Trọng số: <i>
									<?php
									if (count($trongso) == 0) echo "<a href='trong-so/" . $item->id . "' style='color:red'>Chưa có</a>";
									?>
									@foreach($trongso as $t)
									{!! $t->trongso != 0 ? $t->trongso : "" !!}
									@endforeach
								</i>
								<a href='trong-so/<?php echo $item->id; ?>'>_</a>
							<?php } ?>

						</td>
						<td>
							<?php echo $c != null ? $c->total : "<span style='color: red'>0</span>"; ?>
							<a href='them-sinh-vien-lhp/<?php echo $item->id; ?>'>QL</a>
						</td>

						<td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>

						<td class=" ">

							<?php
							if ($down < 0) {
								#ecf983
								echo "<b style='color: #008000'>Lịch đã kết thúc</b>";
							} else if ($down == 0) {
								echo "Đây là tuần học cuối cùng";
							} else if ($down <= 6) {

								echo "Còn <b style='color: red'>" . $down . "</b> tuần nữa";
							} else {
							}
							?>
							<br />
							<?php echo $item->tuan ? $item->tuan . " | " : ""; ?>
							<?php echo $item->thu ? $item->thu . " | " : ""; ?>
							<?php echo $item->tiet ? $item->tiet . " | " : ""; ?>
							<?php echo $item->phong ? $item->phong . "" : ""; ?>
						</td>

						<td colspan="2" class=" "><?php if (!$thuchanh) { ?><a href="<?php echo route('ad.chonbangdiem', $item->id); ?>">DS Thi</a><?php } ?></td>

						<td class=" "><?php if (!$thuchanh) { ?><a href="/gv/nhapdiem/<?php echo $item->id; ?>">Nhập điểm</a><?php } ?><br />

							<?php if (!$thuchanh) { ?><a href="/admincp/diem-hoc-phan/<?php echo $item->id; ?>">Xem điểm tổng kết</a><?php } ?></td>

						<td width="10%">
							<a href="/admincp/lopHPTiengAnh/<?php echo $item->id; ?>">Cho điểm A</a>
						</td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	function loadModelsSelectHocky(_hocky, _namhoc, _page) {
		var url = "{{ url('get_ajax_hocky_admin') }}";
		var token = '{{ csrf_token() }}';
		$.post(url, {
			namhoc: _namhoc,
			hocky: _hocky,
			page: _page,
			_token: token
		}, function(data) {
			$('.lophocphan').html(data);
		});
	}

	$(document).ready(function() {
		$('.hocky').change(function() {
			var hocky = $(this).val();
			var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : ""; ?>";
			window.location.href = window.location.pathname + "?hocky=" + hocky + "&namhoc=" + namhoc;

		});
		$('.namhoc').change(function() {
			var namhoc = $(this).val();
			var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : ""; ?>";
			window.location.href = window.location.pathname + "?hocky=" + hocky + "&namhoc=" + namhoc;

		});
	});
</script>

<!-- /top tiles -->
<!-- /page content -->
@stop
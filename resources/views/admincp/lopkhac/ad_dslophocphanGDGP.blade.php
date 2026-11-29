@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->


<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">


			<div class="col-md-7">
				<h2>Danh sách lớp Giáo dục Quốc phòng</h2>
			</div>

			<div class="col-md-5">
				<a target="_blank" style="float:right" href="<?php echo route('ad.getHPThongKeGDQP'); ?>"><button class="btn btn-success">Xem danh sách nộp HP</button> </a>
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
						<th width="">Lớp học phần</th>
						<th width="">SL</th>
						<th width="">Giảng viên</th>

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

						$oth = explode(">", $item->tuan);
						if (count($oth) > 0) {
							try {
								$ketthuc = $oth[count($oth) - 1];
								$down = 0;
								//$down = (int)$ketthuc - $tuanhientai;
							} catch (Exception $e) {
							}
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
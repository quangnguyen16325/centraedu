@extends('gv.master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Xem Danh sách phòng thi của Học phần <?php echo $hocphan ? $hocphan[0]->tenhocphan : ""; ?></h2>

			<a href="/khaothi/lichthi/them-phong-thi/<?php echo $id; ?>"><button class="btn btn-success" style="float:right">Thêm suất thi</button></a>
			<button data-toggle="modal" data-target="#timnhanh" class="btn btn-primary">Xuất DS elearning</button>

			<div class="modal fade" id="timnhanh" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>

						</div>
						<div class="modal-body">

							<textarea class="form-control" style="height:500px"><?php
																				foreach ($studentsInExamRoom as $e) {
																					echo $e->email . "\r\n";
																				}
																				?></textarea>

							<a target="_blank" href="http://lms.vku.udn.vn/course"><button class="btn btn-success">Copy email DS thi dán vào lms</button></a>
						</div>
					</div>

				</div>

			</div>
		</div>
	</div>
	<div class="clearfix"></div>
</div>

<div class="row">
	<div class="col-md-7">
		<div class="x_content">

			<table class=" table table-striped jambo_table bulk_action">
				<thead>
					<tr>
						<th>Suất</th>
						<th>Tên Học phần</th>
						<th>Ngày thi</th>
						<th>Giờ thi</th>
						<th>Phòng thi</th>
						<!--<th>Tên danh sách</th>-->
						<th>Số lượng</th>

						<th>Thao tác</th>

					</tr>
				</thead>

				<tbody>
					<?php
					$stt = 1;
					$array_gv = array();
					$array_tendv = array();
					$tencacgiangvien = "";
					$tendonvi = "";
					foreach ($gv as $g) {

						if (!in_array($g->chucdanh . " " . $g->hodem . " " . $g->ten, $array_gv)) {
							$array_gv[] = $g->chucdanh . " " . $g->hodem . " " . $g->ten;
						} else {
							continue;
						}
						$tencacgiangvien .= $g->chucdanh . " " . $g->hodem . " " . $g->ten;
						$tencacgiangvien .= "<br/>";
					}

					foreach ($gv as $g) {

						if (!in_array($g->tendonvi, $array_tendv)) {
							$array_tendv[] = $g->tendonvi;
						} else {
							continue;
						}
						$tendonvi .= $g->tendonvi . "<br/>";
					}



					?>

					@foreach($ds as $item)
					<?php
					$dt = new Carbon($item->ngaythi);


					?>
					<tr class="even pointer">
						<td class=" ">{!! $item->suatthi !!}</td>
						<td class=" "><a href="/khaothi/lichthi/sua-phong-thi/<?php echo $item->aid; ?>">{!! $hocphan[0]->tenhocphan !!}</a><br></td>
						<td class=" "><?php echo date_format(new DateTime($item->ngay_thi), 'd/m/Y'); ?></td>
						<td><?php

							if ($item->xuat_thi == "1->2") {
								echo "7h30";
							} else if ($item->xuat_thi == "3->4") {
								echo "9h00";
							} else if ($item->xuat_thi == "6->7") {
								echo "13h30";
							} else if ($item->xuat_thi == "8->9") {
								echo "15h00";
							}

							?></td>
						<td><?php echo $item->tenphong; ?></td>
						<!--<td><?php echo $item->ten_danh_sach; ?></td>-->
						<td><?php
							$soluong_dacosv = $examRoomStudentCountMap[$item->aid] ?? 0;
							echo $soluong_dacosv;
							?></td>
						<!--
                            <td class=" ">
							
							<?php echo $tencacgiangvien; ?><br/>
                            </td>
							-->
						<td>
							<?php
							if (($soluong_dacosv ?? 0) != 0) {
							?>
								<a href="<?php echo route('ad.inDSthi', $item->aid); ?>"><button style="cursor:pointer" class="btn btn-primary">In danh sách thi</button></a>
								<a href="<?php echo route('ad.rutDSthi', $item->aid); ?>"><button style="cursor:pointer" class="btn btn-warning">Rút danh sách</button></a>

							<?php } else { ?>
								<a href="<?php echo route('ad.xoathi', $item->aid); ?>"><button style="cursor:pointer" class="btn btn-danger">Xóa</button></a>
							<?php } ?>
						</td>
					</tr>
					@endforeach

				</tbody>
			</table>
		</div>
	</div>
	<div class="col-md-5">

		<table class="table table-striped table-bordered">
			<thead>
				<tr>
					<th>STT</th>
					<th width="20%">Lớp học phần</th>
					<th width="100">Sỉ số lớp</th>
					<th width="100">Sỉ số đã xếp thi</th>
					<th width="1%">Giảng viên</th>
					<th>Thao tác</th>

				</tr>
			</thead>

			<tbody class="lophocphan">
				<?php $stt = 1;
				$temp = 0;
				$ten = "";
				?>
				@foreach($dsLophp as $item)
				<?php
				if ($item->lhp_id != "") { ?> @continue <?php }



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
						if (in_array($item->hocphan_id, $doanHocphanIds)) {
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


					<td>
						<?php
						$c1 = $classStudentCountMap[$item->id] ?? 0;
						echo $c1 != 0 ? $c1 : "";
						?>
					</td>
					<td>
						<?php
						$c2 = $scheduledCountMap[$item->id] ?? 0;
						echo $c2 != 0 ? $c2 : "";
						?>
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




					<td class=" " style="width:300px">


						<?php
						if ($c1 == $c2 || $c2 > 30) {
						?>
							<a href="<?php echo route('ad.chonbangdiem2', $item->id); ?>"><button style="cursor:pointer" class="btn btn-light">Làm lại DS</button></a>
						<?php
						} else {
						?>
							<a href="<?php echo route('ad.chonbangdiem2', $item->id); ?>"><button style="cursor:pointer" class="btn btn-success">Làm DS phòng thi</button></a>
						<?php
						} ?>


					</td>


				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>
</div>
</div>
<!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
	$(document).ready(function() {
		$('select').first().focus();
	});
</script>
@stop
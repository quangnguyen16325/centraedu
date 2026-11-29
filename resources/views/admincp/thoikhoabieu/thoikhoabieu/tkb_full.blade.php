@extends('gv.master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<?php
$tuanbatdau2 = $namhoc2[0]->batdaunamhoc ?? '2020-01-01';

$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;

$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);

?>

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Thời khóa biểu của giảng viên
				<?php
				$hk1 = "";
				$hk2 = "";
				$hk3 = "";
				?>
				@if ($nhHienhanh["hocky"]==1)
				@php
				$hk1 = "Học kỳ 1";
				@endphp
				@elseif ($nhHienhanh["hocky"]==2)
				@php
				$hk2 = "Học kỳ 2";
				@endphp

				@elseif ($nhHienhanh["hocky"]==3)
				@php
				$hk3 = "Học kỳ hè";
				@endphp
				@endif
				{{$hk1}}{{$hk2}}{{$hk3}}

				@foreach ($namhoc as $item)
				<?php
				$namhientai = "";
				?>
				@if ($nhHienhanh["id"]==$item['id'])
				@php
				$namhientai = "năm học ".$item['nambatdau'] ." - ". $item['namketthuc'];
				@endphp
				@else
				@endif
				{{$namhientai}}
				@endforeach

				</small>
			</h2>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<p class="text-muted font-13 m-b-30">
				<!--
    	<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			 - Tổ Đào tạo thông báo, giảng viên tham gia giảng dạy học kỳ 1 năm học 2019-2020, vui lòng nhập điểm trước ngày <b>13/01/2020</b> để Khoa thực hiện xét học vụ đúng thời gian theo quy định. GV có thể nhập điểm tại <a href="/gv/lophp">đây</a>.
			  <br/>Tổ Đào tạo nhờ GV thông báo giúp cho sinh viên về thời gian nộp học phí HK2 năm học 2019-2020. Sau thời gian quy định, những sinh viên chưa nộp học phí sẽ bị loại khỏi danh sách các lớp học phần.
					<ul>
						<li>Thứ 3, ngày 07/01/2020 (đối với sinh viên khóa 17, 18)</li>
						<li>Thứ 3, ngày 11/02/2020 (đối với sinh viên khóa 19)</li>
					</ul>
				
			  
			</div>-->

			</p>
			<style>
				.btn-group {
					display: none
				}
			</style>

			<?php

			$baobu = array();
			foreach ($baobu2 as $b) {

				foreach ($dsLophp as $l) {
					if ($b->id == $l->id) {
						$baobu[] = $b;
					}
				}
			}
			$baonghi = array();
			foreach ($baonghi2 as $b) {
				foreach ($dsLophp as $l) {
					if ($b->id == $l->id) {
						$baonghi[] = $b;
					}
				}
			}


			?>
			<?php
			$weekday = date("l");
			$weekday = strtolower($weekday);
			switch ($weekday) {
				case 'monday':
					$weekday = 'Hai';
					break;
				case 'tuesday':
					$weekday = 'Ba';
					break;
				case 'wednesday':
					$weekday = 'Tư';
					break;
				case 'thursday':
					$weekday = 'Năm';
					break;
				case 'friday':
					$weekday = 'Sáu';
					break;
				case 'saturday':
					$weekday = 'Bảy';
					break;
				default:
					$weekday = 'CN';
					break;
			}
			$cotiet = false;


			foreach ($dsLophp as $item) {
				if ($item->thu == $weekday) {
					$cotiet = true;
					break;
				}
			}
			if ($cotiet) { ?>
				<div class="alert alert-success">
					<strong>Quản lý lớp học phần ngày hôm nay (Tuần <?php echo $tuanhientai; ?>)</strong>
				</div>



				<table id="datatable-buttons2" class="table table-striped jambo_table bulk_action">

					<thead>
						<tr>
							<th class="hidden-xs">STT</th>
							<th>Lớp học phần</th>
							<th class="hidden-xs">Số lượng</th>
							<th>Thời khóa biểu</th>
							<th>Thời gian kết thúc</th>
							<th colspan="2" align="center">
								<div style="text-align:center">Quản lý lớp</div>
							</th>
						</tr>
					</thead>

					<tbody class="lophocphan">
						<?php $stt = 1;

						?>
						@foreach($dsLophp as $item)


						<?php
						$item->tuan = str_replace(" ", "", $item->tuan);
						//ĐẾM SỐ LƯỢNG SV
						$soluong = $soluong_map[$item->id] ?? 0;

						//23,27,29,31, 33,35,37,39
						//27->39
						//21->24, 27->33



						$down = -1;
						$item->tuan = str_replace(", ", ",", $item->tuan);
						$item->tuan = str_replace(" ", ",", $item->tuan);

						$item->tuan2 = $item->tuan;

						$item->tuan = Helper::convert_tuan($item->tuan);
						?>
						@unless (strpos("," . $item->tuan, "," . $tuanhientai) !== false)
						@continue
						@endunless

						<?php echo $item->thu . "tuan<br/>"; ?>
						@if ($item->thu != $weekday) @continue @endif

						<?php
						//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
						$num = $doan_map[$item->id] ?? 0;
						?>
						<tr class="even pointer">
							<td class="hidden-xs" align="center">{!! $stt++ !!}</td>
							<td class=" ">


								<?php
								if ($item->lhp_id == "" || ($item->lhp_id != "" && $num > 0)) {
								?>
									<span>{!! $item->tenlop !!}</span>
								<?php
								} else {
								?>
									<span style="font-style:italic">{!! $item->tenlop !!}</span>

								<?php
								}
								?>
							</td>
							<td class="hidden-xs">{!! $soluong!!}</td><?php
																		if ($item->phong[0] == "A" || $item->phong[0] == "B") {
																			$item->phong = "V." . $item->phong;
																		}
																		?>
							<td class=" ">Tuần {!! $item->tuan2 !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}</td>
							<td>
								<?php

								if ($item->tuan != "") {
									$tuanhientai2 = $tuanhientai;
									try {
										switch ($item->thu) {
											case "Hai":
												if (date('w') < 1) $tuanhientai2 = (int)$tuanhientai - 1;
												break;
											case "Ba":
												if (date('w') < 2) $tuanhientai2 = (int)$tuanhientai - 1;
												break;
											case "Tư":
												if (date('w') < 3) $tuanhientai2 = (int)$tuanhientai - 1;
												break;
											case "Năm":
												if (date('w') < 4) $tuanhientai2 = (int)$tuanhientai - 1;
												break;
											case "Sáu":
												if (date('w') < 5) $tuanhientai2 = (int)$tuanhientai - 1;
												break;
											case "Bảy":
												if (date('w') < 6) $tuanhientai2 = (int)$tuanhientai - 1;
												break;
										}



										$ahientai = explode("," . $tuanhientai2 . ",", $item->tuan);

										if (count($ahientai) > 1) {

											$aaa = explode(",", $ahientai[1]);
											$down = count($aaa);
										} else {
											//LAST
											$last = explode(",", $item->tuan);
											$down = (int)$last[count($last) - 1] - (int)$tuanhientai2;
										}

										if ($down == 0) {

											$tuanhientai2++;
											$ahientai = explode($tuanhientai2 . ",", $item->tuan);
											if (count($ahientai) > 1) {

												$aaa = explode(",", $ahientai[1]);
												$down = count($aaa);
											} else {
												//LAST
												$last = explode(",", $item->tuan);
												$down = (int)$last[count($last) - 1] - (int)$tuanhientai2;
											}
										}

										if ($down < 0) {
											echo "<b style='color: #008000'><!--Lớp đã kết thúc--></b>";
										} else if ($down == 0) {
											echo "<!--Đây là tuần học cuối cùng-->";
										} else {
											echo "Còn <b style='color: red'>" . $down . "</b> tuần học";
										}
									} catch (Exception $e) {
									}
								}
								?>
							</td>
							<?php
							if ($num > 0) {
							?>
								<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh<span class="hidden-xs"> lớp</span></button></a>

								</td>
								<td align="center">
									<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
								</td>

							<?php } else { ?>
								<td align="center" class=" last"><a href="{!! URL::route('gv.getNoiDungGiangDay',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-success">Lịch trình<span class="hidden-xs"> giảng day</span></button></a></td>
								<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh<span class="hidden-xs"> lớp</span></button></a>



									<div class="modal fade" id="email_<?php echo $item->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												<?php
												// Logic moved to controller if possible, but let's just make it robust inline or skip if it's too complex.
												// Ideally we should pass this $dslop or $email_tv array from the controller.
												// Let's replace this with a proper DB call using \DB facade since we just need the namespace.

												$dslop = \DB::table('table_svlophocphan')
													->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
													->where('table_svlophocphan.idlop', $item->id)
													->select('table_sinhvien.email')
													->get();

												$email_tv = "";
												foreach ($dslop as $d) {

													try {
														if ($d->email != null) {
															$email_tv .= $d->email . "; ";
														}
													} catch (Exception $e) {
													}
												}

												?>
												<form action="#" method="post">


													<div class="modal-body">
														<div class="form-group">
															<label for="comment">Email:</label>

															<textarea class="form-control" rows="8"><?php echo $email_tv; ?></textarea>
															<input type="hidden" name="email_tv" value="<?php echo $email_tv; ?>" />
														</div>

													</div>
													<div class="modal-footer">
														<?php $title = "Thông báo lớp đồ án " . $item->tenlop; ?>
														<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
														<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv; ?>&su=<?php echo $title; ?>" target="_blank">
															<button type="button" class="btn btn-success">Gửi Thông Báo</button>
														</a>
														<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>

													</div>
												</form>
											</div>
										</div>
									</div>
									<a href="#">
										<button data-toggle="modal" data-target="#email_<?php echo $item->id; ?>" type="button" class="btn btn-light">Gửi email</button>
									</a>
									<a href="/gv/danh-sach-lop/<?php echo $item->id; ?>">
										<button type="button" class="btn btn-light">Danh sách lớp</button>
									</a>
								</td>

							<?php } ?>
						</tr>
						@endforeach
					</tbody>
				</table>
			<?php
			}

			if ($cotiet) {
			?>

				<div class="alert alert-warning">
					<strong>Quản lý lớp học phần các ngày khác</strong>
				</div>
			<?php
			}
			?>
			<table class="table table-striped jambo_table bulk_action">
				<thead>
					<tr>
						<th class="hidden-xs">STT</th>
						<th>Lớp học phần</th>
						<th class="hidden-xs">Số lượng</th>
						<th>Thời khóa biểu</th>
						<th>Thời gian kết thúc</th>

						<th colspan="2" align="center">
							<div style="text-align:center">Quản lý lớp</div>
						</th>
					</tr>
				</thead>

				<tbody class="lophocphan">
					<?php $stt = 1;
					$ten = ""; ?>
					@foreach($dsLophp as $item)
					<?php

					$item->tuan = str_replace(" ", "", $item->tuan);

					$soluong = $soluong_map[$item->id] ?? 0;

					$down = -1;
					$item->tuan = str_replace(", ", ",", $item->tuan);
					$item->tuan = str_replace(" ", ",", $item->tuan);

					if (!isset($item->tuan2)) {
						$item->tuan2 = $item->tuan;
					}


					$item->tuan = Helper::convert_tuan($item->tuan);
					?>

					@if ($item->thu == $weekday) @continue @endif

					<?php
					//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
					$num = $doan_map[$item->id] ?? 0;
					?>
					<tr class="even pointer">
						<td class="hidden-xs" align="center">
							<?php
							$daco = true;
							$tenhientai = str_replace("_", "", $item->tenlop);
							$tenhientai = str_replace("_", "",  $tenhientai);


							if ($ten == "" || $tenhientai != $ten) {
								$i++;

								echo $i;
							} else {

								$daco = false;
								echo $i;
							}
							?>
						</td>
						<?php

						$tenhientai = str_replace("_", "", $item->tenlop);
						if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)) {

							$item->tenlop = str_replace("_", "", $item->tenlop);
						?>

							<td class=" "><a href="#">{!! $item->tenlop !!}</a>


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
						<td class="hidden-xs">{!! $soluong !!}</td>
						<?php
						if ($item->phong[0] == "A" || $item->phong[0] == "B") {
							$item->phong = "V." . $item->phong;
						}
						?>
						<td class=" ">Tuần {!! $item->tuan2 !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}</td>
						<td>
							<?php
							if ($item->tuan != "") {

								$tuanhientai2 = $tuanhientai;
								try {

									switch ($item->thu) {
										case "Hai":
											if (date('w') < 1) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Ba":
											if (date('w') < 2) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Tư":
											if (date('w') < 3) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Năm":
											if (date('w') < 4) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Sáu":
											if (date('w') < 5) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
										case "Bảy":
											if (date('w') < 6) $tuanhientai2 = (int)$tuanhientai - 1;
											break;
									}


									$ahientai = explode("," . $tuanhientai2 . ",", $item->tuan);

									if (count($ahientai) > 1) {
										$aaa = explode(",", $ahientai[1]);
										$down = count($aaa);
									} else {
										//LAST
										$last = explode(",", $item->tuan);
										$down = (int)$last[count($last) - 1] - (int)$tuanhientai2;
									}



									if ($down == 0) {

										$tuanhientai2++;
										$ahientai = explode($tuanhientai2 . ",", $item->tuan);
										if (count($ahientai) > 1) {

											$aaa = explode(",", $ahientai[1]);
											$down = count($aaa);
										}
									}
									if ($down < 0) {
										echo "<b style='color: #008000'><!--Lớp đã kết thúc--></b>";
									} else if ($down == 0) {
										echo "<!--Đây là tuần học cuối cùng-->";
									} else {
										echo "Còn <b style='color: red'>" . $down . "</b> tuần học";
									}
								} catch (Exception $e) {
								}
							}
							?>
						</td>


						<?php
						if ($num > 0) {
						?>
							<td align="center" class="hidden-xs">

								<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
							</td>
							<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')" class="btn btn-light">Điểm danh<span class="hidden-xs"> lớp</span></button></a>
								<div class="visible-xs">
									<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
								</div>

							</td>



						<?php } else { ?>
							<td align="center" class=" last"><a href="{!! URL::route('gv.getNoiDungGiangDay',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-success">Lịch trình<span class="hidden-xs"> giảng day</span></button></a></td>
							<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')" class="btn btn-light">Điểm danh<span class="hidden-xs"> lớp</span></button></a>

							</td>

						<?php } ?>
					</tr>
					@endforeach
				</tbody>
			</table>

		</div>
	</div>
</div>

<script type="text/javascript">
	function loadModelsSelectHocky(_hocky, _namhoc, _id_gv) {
		var url = "{{ url('get_ajax_hocky') }}";
		var token = '{{ csrf_token() }}';
		$.post(url, {
			namhoc: _namhoc,
			hocky: _hocky,
			id_gv: _id_gv,
			page: 2,
			_token: token
		}, function(data) {
			$('.lophocphan').html(data);
		});
	}

	$(document).ready(function() {
		$('.hocky').change(function() {
			$hocky = $(this).val();
			$namhoc = $('.namhoc').val();
			$id_gv = "{!! $ttGv['id'] !!}";
			loadModelsSelectHocky($hocky, $namhoc, $id_gv);
		});
	});

	function loadModelsSelectNamhoc(_hocky, _namhoc, _id_gv) {
		var url = "{{ url('get_ajax_namhoc') }}";
		var token = '{{ csrf_token() }}';
		$.post(url, {
			namhoc: _namhoc,
			hocky: _hocky,
			id_gv: _id_gv,
			page: 2,
			_token: token
		}, function(data) {
			$('.lophocphan').html(data);
		});
	}

	$(document).ready(function() {
		$('.namhoc').change(function() {
			$hocky = $('.hocky').val();
			$namhoc = $(this).val();
			$id_gv = "{!! $ttGv['id'] !!}";
			loadModelsSelectNamhoc($hocky, $namhoc, $id_gv);
		});
	});
</script>

<!-- /top tiles -->
<!-- /page content -->
@stop
@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Thống kế khảo sát đăng ký học lại - học cải thiện HK1 - năm học 2020-2021
				<small>

					<select class="hocky">
						<?php
						$hk1 = "";
						$hk2 = "";
						$hk3 = "";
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
					</select>
					<!-- Năm học -->
					<select class="namhoc">
						<?php
						$array = array(); ?>

						@foreach ($namhoc as $item)
						@if(in_array($item['id'], $array))
						@continue
						@endif
						<?php
						$array[] = $item['id'];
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
					</select>
				</small>
			</h2>
			<div style="float:right">
				<button data-toggle="modal" data-target="#email" id="mailbutton" class="btn btn-warning">Gửi email</button>
				<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					<div class="modal-dialog" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="exampleModalLabel">Danh sách Email đăng ký học ghép</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<?php

							$email_tv = "";
							foreach ($thongke as $d) {

								$email_tv .= $d->email . ", ";
							}

							?>
							<form action="{{route('gv.sendmail')}}" method="post">

								<input type="hidden" name="_token" value="{!! csrf_token() !!}">
								<div class="modal-body">
									<div class="form-group">
										<label for="comment">Email giảng viên:</label>

										<textarea class="form-control" rows="8"><?php echo $email_tv; ?></textarea>
										<input type="hidden" name="email_tv" value="<?php echo $email_tv; ?>" />
									</div>

								</div>
								<div class="modal-footer">
									<?php $title = "Thông báo về họp ghép"; ?>
									<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv; ?>&su=<?php echo $title; ?>" target="_blank">
										<button type="button" class="btn btn-success">Gửi Thông Báo</button>
									</a>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>

								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<p class="text-muted font-13 m-b-30">

			</p>
			<table class="table table-striped jambo_table bulk_action">
				<thead>
					<tr>
						<th>STT</th>
						<th>Họ tên</th>
						<th>Lớp học phần</th>
						<th>Tình trạng</th>
						<th width="40%">Tình trạng các lớp</th>
					</tr>
				</thead>

				<tbody class="lophocphan">
					<?php $stt = 1;
					$temp = 0; ?>
					@foreach($thongke as $item)

					<tr class="even pointer">
						<td class=" " align="center">
							<?php
							echo $stt . " ";
							$stt++;
							?>
						</td>

						<td class=" ">{!! $item->hodem !!} {!! $item->ten !!}<br />
							<a target="_blank" href="/admincp/tim-sinh-vien?masv={!! $item->masv !!}">{!! $item->masv !!}</a>


						</td>

						<td class=" ">{!! $item->tenhocphan !!}
							<br />
							- Kết quả học lần 1:
							<?php
							$diemt4 = $item->diemt4;
							if ($diemt4 !== null) {
								if ($diemt4 == 4) {
									echo "<span style='color: #008000'>A</span>";
								} else if ($diemt4 == 3) {
									echo "<span style='color: #008000'>B</span>";
								} else if ($diemt4 == 2) {
									echo "<span style='color: red'>C</span>";
								} else if ($diemt4 == 1) {
									echo "<span style='color: red'>D</span>";
								} else {
									echo "<span style='color: red'>F</span>";
								}
							}
							?>
							<script>
								$(document).ready(function() {
									$("#myModal<?php echo $item->masv; ?>").on("show.bs.modal", function(e) {
										var link = $(e.relatedTarget);
										$(this).find(".modal-body").load(link.attr("href"));
									});
								});
							</script>
							<br />
							<!--<a target="_blank" href="/admincp/lich-hoc-chi-tiet?masv=<?php echo $item->masv; ?>"><i class="fa fa-calendar" aria-hidden="true"></i></a>-->
							- Xem thời khóa biểu: <a href="/admincp/lich-hoc-chi-tiet?masv=<?php echo $item->masv; ?>" data-remote="false" data-toggle="modal" data-target="#myModal<?php echo $item->masv; ?>" class="btn btn-default">
								<i class="fa fa-calendar" aria-hidden="true"></i>
							</a>

							<!-- Default bootstrap modal example -->
							<div class="modal fade" id="myModal<?php echo $item->masv; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
								<div class="modal-dialog" style="width:80%">
									<div class="modal-content">

										<div class="modal-body">
											...
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
										</div>
									</div>
								</div>
							</div>

						</td>
						<td>
							<?php
							$daghepnhom = false;
							$kiemtratinhtrang = $item->kiemtratinhtrang;
							if (count($kiemtratinhtrang) == 0) {
							?>
								<span style="color: red">Chưa xử lý</span><br />
								<span title="Thời gian đăng ký khảo sát"> <i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo $item->ngaydangky; ?></span>

							<?php
							} else {
								$daghepnhom = true;
							?>
								<span style="color: #008000">Đã duyệt ghép nhóm</span>
								<br />
								<a target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $kiemtratinhtrang[0]->id; ?>">
									<?php echo $kiemtratinhtrang[0]->tenlop; ?>
								</a>

							<?php
							}
							?>
						</td>

						<td class=" ">

							<?php
							$lophocphan2 = $item->lophocphan2;
							if (!$daghepnhom) {
								$caclopdangco = $item->caclopdangco;
								foreach ($caclopdangco as $co) {







									//BUOI RANH
									$tkb = $co->thu . "_" . $co->tiet;






									$bitrung = "";
									foreach ($lophocphan2 as $v) {
										//$tkb_monhoc = $v->thu."_".$v->tiet;

										if ($co->thu == $v->thu) {
											//CHECK TIET

											switch ($v->tiet) {
												case "1->2":
													if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4") {
														$bitrung = $co->tiet;
													}
													break;

												case "1->3":
													if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
														$bitrung = $co->tiet;
													}
													break;

												case "2->3":
													if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
														$bitrung = $co->tiet;
													}
													break;

												case "2->4":
													if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
														$bitrung = $co->tiet;
													}
													break;

												case "3->4":
													if ($co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
														$bitrung = $co->tiet;
													}
													break;

												case "1->4":
													if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5" || $co->tiet == "4->5") {
														$bitrung = $co->tiet;
													}
													break;


												case "6->7":
													if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9") {
														$bitrung = $co->tiet;
													}
													break;

												case "6->8":
													if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
														$bitrung = $co->tiet;
													}
													break;

												case "7->8":
													if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
														$bitrung = $co->tiet;
													}
													break;


												case "7->9":
													if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
														$bitrung = $co->tiet;
													}
													break;


												case "8->9":
													if ($co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
														$bitrung = $co->tiet;
													}
													break;

												case "6->9":
													if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
														$bitrung = $co->tiet;
													}
													break;
											}
										}
									}



									$soluong = null; // Removed DB query
							?>
									<div class="row">
										<div class="col-md-9">
											<a target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $co->id; ?>">
												<?php echo $co->tenlop; ?>

											</a>

											<?php
											if ($bitrung != "") {
												echo "<span style='color: red'>Bị trùng lịch (" . $tkb . ")</span>";
											} else {
											?>
												<a target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $co->id; ?>?masv=<?php echo $item->masv; ?>&lanhoc=2">
													<button class="btn btn-success">Đăng ký ghép</button>
												</a>
											<?php
											}
											?>
										</div>

										<div class="col-md-3">

											<?php
											$count = $co->count;

											if ($count < 70) {
												echo '<span class="badge badge-success">' . $count . ' SV</span> ';
											?>
											<?php
											} else if ($count >= 70 && $count < 80) {
												echo '<span class="badge badge-warning">' . $count . ' SV</span> ';
											} else {
												echo '<span class="badge badge-danger">' . $count . ' SV</span> ';
											}
											?>


										</div>


									</div>
								<?php
								}
							} else {
								//KIEM TRA DA CO LOP CHUA
								$kiemtratinhtrang_lopthuchanh = $item->kiemtratinhtrang_lopthuchanh;
								if (count($kiemtratinhtrang_lopthuchanh) > 0) {
								?>
									<i>Chú ý môn này có thực hành</i>
									<br />
									<?php
									$soluong = null; // Removed DB query
									?>
									<div class="row">
										<div class="col-md-9">

											<span style="color: #008000">Đã duyệt nhóm thực hành
												<a style="color: #008000" target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $kiemtratinhtrang_lopthuchanh[0]->id; ?>">
													<?php echo $kiemtratinhtrang_lopthuchanh[0]->tenlop; ?>

												</a>
											</span>

										</div>

										<div class="col-md-3">

											<?php
											$count = $kiemtratinhtrang_lopthuchanh[0]->count;

											if ($count < 30) {
												echo '<span class="badge badge-success">' . $count . ' SV</span> ';
											?>
											<?php
											} else if ($count >= 30 && $count < 40) {
												echo '<span class="badge badge-warning">' . $count . ' SV</span> ';
											} else {
												echo '<span class="badge badge-danger">' . $count . ' SV</span> ';
											}
											?>


										</div>


									</div>

									<?php
								} else {
									//@ TRUONG HOP DA CO
									$checkthuchanh = $item->checkthuchanh;
									if (count($checkthuchanh) > 0) {
									?>
										<br />
										<i style="color:red">Chú ý môn này có thực hành</i>
										<?php
										foreach ($checkthuchanh as $co) {

											$soluong2 = null; // Removed DB query

											$tkb = $co->thu . "_" . $co->tiet;

											$bitrung2 = "";
											foreach ($lophocphan2 as $v) {
												//$tkb_monhoc = $v->thu."_".$v->tiet;

												if ($co->thu == $v->thu) {
													//CHECK TIET

													switch ($v->tiet) {
														case "1->2":
															if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "1->3":
															if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "2->3":
															if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "2->4":
															if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "3->4":
															if ($co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "1->4":
															if ($co->tiet == "1->2" || $co->tiet == "1->3" || $co->tiet == "1->4" || $co->tiet == "2->3" || $co->tiet == "2->4" || $co->tiet == "3->4" || $co->tiet == "3->5" || $co->tiet == "4->5") {
																$bitrung2 = $co->tiet;
															}
															break;


														case "6->7":
															if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "6->8":
															if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "7->8":
															if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
																$bitrung2 = $co->tiet;
															}
															break;


														case "7->9":
															if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
																$bitrung2 = $co->tiet;
															}
															break;


														case "8->9":
															if ($co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
																$bitrung2 = $co->tiet;
															}
															break;

														case "6->9":
															if ($co->tiet == "6->7" || $co->tiet == "6->8" || $co->tiet == "6->9" || $co->tiet == "7->8" || $co->tiet == "7->9" || $co->tiet == "8->9") {
																$bitrung2 = $co->tiet;
															}
															break;
													}
												}
											}



										?>
											<div class="row">
												<div class="col-md-9">
													<a target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $co->id; ?>">
														<?php echo $co->tenlop; ?>

													</a>

													<?php
													if ($bitrung2) {
														echo "<span style='color: red'>Bị trùng lịch (" . $tkb . ")</span>";
													} else {
													?>
														<a target="_blank" href="/admincp/them-sinh-vien-lhp/<?php echo $co->id; ?>?masv=<?php echo $item->masv; ?>&lanhoc=2">
															<button class="btn btn-success">Đăng ký ghép</button>
														</a>
													<?php
													}
													?>
												</div>

												<div class="col-md-3">

													<?php
													$count = $soluong2[0]->count;

													if ($count < 30) {
														echo '<span class="badge badge-success">' . $count . ' SV</span> ';
													?>
													<?php
													} else if ($count >= 30 && $count < 40) {
														echo '<span class="badge badge-warning">' . $count . ' SV</span> ';
													} else {
														echo '<span class="badge badge-danger">' . $count . ' SV</span> ';
													}
													?>


												</div>


											</div>
							<?php
										}
									}
								}
							}
							?>

						</td>

					</tr>
					@endforeach
				</tbody>
			</table>
		</div>




	</div>
</div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

<script>
	(function($) {

		$('.dialog_link').click(function() {

			if (jQuery.trim($(this).text()) != "0") {

				$(".ui-dialog").remove();
				hp = $(this).attr("id");

				$('#dialog' + hp).dialog();
				return false;
			}
		});
	})(jQuery);
</script>
<style>
	.ui-dialog {
		min-width: 700px
	}

	.badge-danger {
		color: #fff;
		background-color: #dc3545;
	}

	.badge-warning {
		color: #212529;
		background-color: #ffc107;
	}

	.badge-success {
		color: #fff;
		background-color: #28a745;
	}
</style>
<!-- /top tiles -->
<!-- /page content -->
@stop
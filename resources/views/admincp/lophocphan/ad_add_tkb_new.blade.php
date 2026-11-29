@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Thêm Thời khóa biểu</h2>
			<a style="float:right" href="<?php echo route('ad.getThemLopHPTKB2'); ?>"><button class="btn btn-success">Thêm TKB NMN&KNM</button></a>
			<a style="float:right" href="<?php echo route('ad.getThemLopHPTKB3'); ?>"><button class="btn btn-success">Thêm TKB Seminar</button></a>
			<script>
				function themten() {
					tenlop = $("#lhp_id option:selected").text();

					giatri = tenlop;
					giatri = giatri.replace(" (1)", "");
					giatri = giatri.replace(" (2)", "");
					giatri = giatri.replace(" (3)", "");
					giatri = giatri.replace(" (4)", "");
					giatri = giatri.replace(" (5)", "");
					giatri = giatri.replace(" (6)", "");
					giatri = giatri.replace(" (7)", "");
					giatri = giatri.replace(" (8)", "");
					giatri = giatri.replace(" (9)", "");
					giatri = giatri.replace(" (10)", "");
					giatri = giatri.replace(" (11)", "");
					giatri = giatri.replace(" (12)", "");
					giatri = giatri.replace(" (13)", "");
					giatri = giatri.replace(" (14)", "");
					giatri = giatri.replace(" (15)", "");
					giatri = giatri.replace(" (16)", "");
					giatri = giatri.replace(" (17)", "");

					giatri = giatri.replace("(1)", "");
					giatri = giatri.replace("(2)", "");
					giatri = giatri.replace("(3)", "");
					giatri = giatri.replace("(4)", "");
					giatri = giatri.replace("(5)", "");
					giatri = giatri.replace("(6)", "");
					giatri = giatri.replace("(7)", "");
					giatri = giatri.replace("(8)", "");
					giatri = giatri.replace("(9)", "");
					giatri = giatri.replace("(10)", "");
					giatri = giatri.replace("(11)", "");
					giatri = giatri.replace("(12)", "");
					giatri = giatri.replace("(13)", "");
					giatri = giatri.replace("(14)", "");
					giatri = giatri.replace("(15)", "");
					giatri = giatri.replace("(16)", "");
					giatri = giatri.replace("(17)", "");

					id_hocphan = 0;
					$('#id_hocphan option').each(function() {

						if ($(this).text() == giatri) {
							$(this).attr('selected', 'selected');
							id_hocphan = $(this).val();

						}
					});


					$.get("/admincp/lop-hoc-phan/them-lop-hp-tkb-ajax?tenlop=" + tenlop, function(data) {

						$("#tenlop").html(data);
					});

					/*
					$.get( "/admincp/lop-hoc-phan/them-lop-hp-tkb-ajax2?id_hocphan="+id_hocphan, function( data ) {
							
							$("#id_gv").html(data);
						});
						*/

				}
			</script>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<br />
			@include('admincp.blocks.error')
			<form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.postThemLopHP') !!}" method="POST" enctype="multipart/form-data">
				<input type="hidden" name="_token" value="{!! csrf_token() !!}">

				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12">Thêm TKB cho lớp học phần <span class="required">*</span>
					</label>
					<div class="col-md-3 col-sm-3 col-xs-12">
						<select onchange="themten()" required class="form-control" id="lhp_id" name="lhp_id">
							<option>(Chọn lớp học phần)</option>
							<?php
							foreach ($loplythuyets as $gv) {
							?>

								<option value="<?php echo $gv->id; ?>"><?php echo $gv->tenlop; ?></option>
							<?php
							}
							?>
						</select>
					</div>
				</div>

				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12">Chọn Tên lớp học phần <br /><span class="required" style='color: red'>* Chú ý chọn Nhóm thực hành</span>
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control" id="tenlop" name="tenlop">
							<option></option>
						</select>



						<input style="display:none" type="text" placeholder="Nhóm Combo" style="width:30%" id="chianhom" value="" name="chianhom" class="form-control col-md-7 col-xs-12">
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-9" for="hocphan">Học phần <br /><span class="required" style='color: red'>* Chú ý Kiểm tra hệ khuyến nghị</span>
					</label>
					<div class="col-md-3 col-sm-3 col-xs-9">
						<select required class="form-control" id="id_hocphan" name="id_hocphan">
							<option>(Lý thuyết)</option>
							<?php
							foreach ($dshp as $hp) {
							?>
								<option value="<?php echo $hp->id; ?>"><?php echo $hp->tenhocphan; ?></option>
							<?php
							}
							?>
						</select>
					</div>
					<script>
						$(document).ready(function() {
							$("#tenlop").blur(function() {
								// Print entered value in a div box


								giatri = $(this).val();
								giatri = giatri.replace("_", "");

								temp = giatri.split("-");
								if (temp.length != 1) {
									giatri = temp[0];
									$('#lhp_id option').each(function() {
										if (this.text == giatri) {
											$(this).attr('selected', 'selected');
										}
									});
								} else {
									$("#lhp_id").prop("selectedIndex", 0).val();
								}
								giatri = giatri.replace(" (1)", "");
								giatri = giatri.replace(" (2)", "");
								giatri = giatri.replace(" (3)", "");
								giatri = giatri.replace(" (4)", "");
								giatri = giatri.replace(" (5)", "");
								giatri = giatri.replace(" (6)", "");
								giatri = giatri.replace(" (7)", "");
								giatri = giatri.replace(" (8)", "");
								giatri = giatri.replace(" (9)", "");
								giatri = giatri.replace(" (10)", "");
								giatri = giatri.replace(" (11)", "");
								giatri = giatri.replace(" (12)", "");
								giatri = giatri.replace(" (13)", "");
								giatri = giatri.replace(" (14)", "");
								giatri = giatri.replace(" (15)", "");
								giatri = giatri.replace(" (16)", "");
								giatri = giatri.replace(" (17)", "");

								giatri = giatri.replace("(1)", "");
								giatri = giatri.replace("(2)", "");
								giatri = giatri.replace("(3)", "");
								giatri = giatri.replace("(4)", "");
								giatri = giatri.replace("(5)", "");
								giatri = giatri.replace("(6)", "");
								giatri = giatri.replace("(7)", "");
								giatri = giatri.replace("(8)", "");
								giatri = giatri.replace("(9)", "");
								giatri = giatri.replace("(10)", "");
								giatri = giatri.replace("(11)", "");
								giatri = giatri.replace("(12)", "");
								giatri = giatri.replace("(13)", "");
								giatri = giatri.replace("(14)", "");
								giatri = giatri.replace("(15)", "");
								giatri = giatri.replace("(16)", "");
								giatri = giatri.replace("(17)", "");


								$('#id_hocphan  option').each(function() {
									if (this.text == giatri) {
										$(this).attr('selected', 'selected');
									}
								});
							});

							$(document).ready(function() {
								$('form').on('submit', function(e) {
									e.preventDefault();
									// TRUONG HOP MA TEN CO NHOM
									this.submit();

								});
							});
						});
					</script>


				</div>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giảng viên Hướng dẫn
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control" id="id_gv" name="id_gv">
							<option>(Chọn)</option>
							<?php
							foreach ($giangviens as $gv) {
							?>
								<option value="<?php echo $gv->id; ?>"><?php echo $gv->ten; ?> (<?php echo $gv->chucdanh; ?> <?php echo $gv->hodem; ?> <?php echo $gv->ten; ?>)</option>
							<?php
							}
							?>
						</select>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tuần
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<input onchange="check_phong()" type="text" id="tuan" name="tuan" class="form-control col-md-7 col-xs-12">
					</div>
				</div>

				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thứ
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select onchange="check_phong()" name="thu" class="thu form-control">

							<option value="_">(Chọn)</option>

							<option value="Hai">Hai</option>
							<option value="Ba">Ba</option>
							<option value="Tư">Tư</option>
							<option value="Năm">Năm</option>
							<option value="Sáu">Sáu</option>
							<option value="Bảy">Bảy</option>
							<option value="Chủ nhật">Chủ nhật</option>
							<option value="_">Thông báo Sau</option>
						</select>

					</div>
				</div>
				<script>
					function check_phong() {

						tiet = $(".tiet").val();
						thu = $(".thu").val();
						tuan = $("#tuan").val();
						tuan = tuan.replace("\"", "", tuan);
						tuan = tuan.replace(" ", "", tuan);

						if (tiet == "_" || thu == "_" || tuan == "") {
							return;
						}

						$("#loading").show();
						$(".phong > option").each(function() {
							$(this).text($(this).text().replace(" _____________________(đã sử dụng)", ""));
							$(this).attr('disabled', null)
						});


						$.getJSON("/phong-ranh-theo-thu/" + tuan + "/" + thu + "/" + tiet, function(data) {
							$("#loading").hide();

							$.each(data, function(key, val) {
								$(".phong > option").each(function() {
									if ($(this).val() == val) {
										$(this).text($(this).text() + " _____________________(đã sử dụng)");
										$(this).attr('disabled', 'disabled')
									}
								});

							});


						});

					}
				</script>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tiết
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select onchange="check_phong()" name="tiet" class="tiet form-control">
							<option value="_">(Chọn)</option>
							<option value="1->2">1->2</option>
							<option value="1->3">1->3</option>
							<option value="1->4">1->4</option>
							<option value="2->3">2->3</option>
							<option value="2->4">2->4</option>
							<option value="3->4">3->4</option>
							<option value="3->5">3->5</option>
							<option value="4->5">4->5</option>
							<option value="6->7">6->7</option>
							<option value="6->8">6->8</option>
							<option value="6->9">6->9</option>
							<option value="7->8">7->8</option>
							<option value="7->9">7->9</option>
							<option value="8->9">8->9</option>
							<option value="8->10">8->10</option>
							<option value="8->10">9->10</option>
							<option value="_">Thông báo Sau</option>

						</select>
					</div>
				</div>

				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Phòng
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="phong form-control" name="phong">
							<option>(Chọn)</option>
							<?php
							foreach ($phongs as $gv) {
								if ($gv->tenphong == "") continue;
							?>

								<option value="<?php echo $gv->tenphong; ?>"><?php echo $gv->tenphong; ?> (Khu <?php echo $gv->tenkhu; ?> <?php echo $gv->loaiphong; ?>)</option>
							<?php
							}
							?>

							<option value="_">Thông báo sau</option>
						</select>
					</div>
				</div>

				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Số lượng
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" id="tuan" name="soluong" value="80" class="form-control col-md-7 col-xs-12">
					</div>
				</div>
				<div class="ln_solid"></div>
				<div class="form-group">
					<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
						<button type="submit" class="btn btn-success">Tạo lớp học phần</button>
						<button class="btn btn-primary" type="reset">Nhập lại</button>
					</div>
				</div>

			</form>
		</div>
	</div>
</div>

<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%; z-index:10000 !important; top:0px; left:0px">
	<img src="/images/popup/loading.gif" style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
</div>
<!-- /top tiles -->
<!-- /page content -->
@stop
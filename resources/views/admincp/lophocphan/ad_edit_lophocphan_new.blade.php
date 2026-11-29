@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Cập nhật lớp Học phần</h2>

			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<br />
			@include('admincp.blocks.error')
			<form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST" enctype="multipart/form-data">
				<input type="hidden" name="_token" value="{!! csrf_token() !!}">
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12">Tên lớp học phần Học phần <span class="required">*</span>
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<?php

						?>
						<input type="text" style="width:70%" value="<?php echo $hpdoan ? $hpdoan->tenlop : ""; ?>" id="tenlop" name="tenlop" required="required" class="form-control col-md-7 col-xs-12">
						<input type="text" placeholder="Nhóm" value="<?php echo $hpdoan ? $hpdoan->chianhom : ""; ?>" style="width:30%" id="nhom" name="chianhom" class="form-control col-md-7 col-xs-12">
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-9" for="hocphan">Học phần
					</label>
					<div class="col-md-3 col-sm-3 col-xs-9">
						<select onchange="lythuyet(this)" id="hocphan" required class="form-control" name="id_hocphan">
							<option>(Chọn)</option>
							<?php
							foreach ($dshp as $hp) {
								if ($hpdoan && $hp->id == $hpdoan->id_hocphan) $selected = " selected ";
								else $selected = "";
							?>

								<option <?php echo $selected; ?> value="<?php echo $hp->id; ?>"><?php echo $hp->tenhocphan; ?> (<?php echo $hp->soTC; ?>TC)</option>
							<?php
							}
							?>
						</select>
						<script>
							function lythuyet(val) {
								value = val.value;

								$.get("/admincp/lop-hoc-phan/ajax-lop-thuc-hanh/" + value, function(data) {
									$("#lhp_id").html(data);
								});
							}
						</script>
					</div>

					<script>
						$(document).ready(function() {

							check_phong();
							$("#tenlop").blur(function() {
								// Print entered value in a div box


								giatri = $(this).val();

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

								$('#id_hocphan  option').each(function() {
									if (this.text == giatri) {
										$(this).attr('selected', 'selected');
									}
								});
							});
						});
					</script>

					<div class="col-md-2 col-sm-3 col-xs-12">
						<select required class="form-control" id="lhp_id" name="lhp_id">
							<option>(Thực hành)</option>
							<?php
							foreach ($loplythuyets as $gv) {
								if ($hpdoan && $gv->id == $hpdoan->lhp_id) $selected = " selected ";
								else $selected = "";
							?>

								<option <?php echo $selected; ?> value="<?php echo $gv->id; ?>"><?php echo $gv->tenlop; ?> <?php echo $gv->id_elearning ? "" : "Lớp thực hành ------------"; ?></option>
							<?php
							}
							?>
						</select>
						<span onclick='value = $("#hocphan option:selected").val();$.get( "/admincp/lop-hoc-phan/ajax-lop-thuc-hanh/"+value, function( data ) {$("#lhp_id").html(data);});'><span class="glyphicon glyphicon-asterisk"></span></span>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giảng viên Hướng dẫn
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select required class="form-control" name="id_gv">
							<option>(Chọn)</option>
							<?php
							foreach ($giangviens as $gv) {
								if ($hpdoan && $gv->id == $hpdoan->id_gv) $selected = " selected ";
								else $selected = "";
							?>

								<option <?php echo $selected; ?> value="<?php echo $gv->id; ?>"><?php echo $gv->ten; ?> (<?php echo $gv->chucdanh; ?> <?php echo $gv->hodem; ?> <?php echo $gv->ten; ?>)</option>
							<?php
							}
							?>
						</select>
						<span style="cursor:pointer;" onclick="$('#gv2').show()" class="glyphicon glyphicon-plus"></span>
					</div>


				</div>

				<div class="form-group" id="gv2" style="
				<?php
				if ($hpdoan && $hpdoan->id_gv2 == null) {
				?>
				display:none
				<?php
				}
				?>
				">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giảng viên Hướng dẫn 2
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select class="form-control" name="id_gv2">
							<option>(Chọn)</option>
							<?php
							foreach ($giangviens as $gv) {
								if ($hpdoan && $gv->id == $hpdoan->id_gv2 && $hpdoan->id_gv2 != null) {
									$selected = " selected ";
								} else $selected = "";
							?>

								<option <?php echo $selected; ?> value="<?php echo $gv->id; ?>"><?php echo $gv->ten; ?> (<?php echo $gv->chucdanh; ?> <?php echo $gv->hodem; ?> <?php echo $gv->ten; ?>)</option>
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
						<input onchange="check_phong()" value="<?php echo $hpdoan ? $hpdoan->tuan : ""; ?>" type="text" name="tuan" class="tuan form-control col-md-7 col-xs-12">
					</div>
				</div>

				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Thứ
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<select onchange="mo_tiet()" name="thu" class="thu form-control">

							<option value="">(Chọn)</option>

							<option <?php if ($hpdoan && $hpdoan->thu == "Hai") echo "selected"; ?> value="Hai">Hai</option>
							<option <?php if ($hpdoan && $hpdoan->thu == "Ba") echo "selected"; ?> value="Ba">Ba</option>
							<option <?php if ($hpdoan && $hpdoan->thu == "Tư") echo "selected"; ?> value="Tư">Tư</option>
							<option <?php if ($hpdoan && $hpdoan->thu == "Năm") echo "selected"; ?> value="Năm">Năm</option>
							<option <?php if ($hpdoan && $hpdoan->thu == "Sáu") echo "selected"; ?> value="Sáu">Sáu</option>
							<option <?php if ($hpdoan && $hpdoan->thu == "Bảy") echo "selected"; ?> value="Bảy">Bảy</option>
							<option <?php if ($hpdoan && $hpdoan->thu == "CN") echo "selected"; ?> value="CN">Chủ nhật</option>
							<option value="_">Thông báo Sau</option>
						</select>
					</div>
				</div>


				<script>
					function mo_tiet() {

						var url = "//daotao.vku.udn.vn/get_ajax_tiet_ranh2?time=" + $.now();

						array_tiet = "";
						tuan = $(".tuan").val();
						day = $(".thu").val();

						$("#loading2").show();
						id = <?php echo $id; ?>;
						$.ajax({
							type: "GET",
							url: url,
							cache: 'false',
							data: {
								tuan: tuan,
								id: id,
								day: day
							},
							success: function(data) {

								console.log(data);
								array_tiet = data.split("|");


								$(".tiet")
									.empty()
									.append('<option value="0">(Chọn tiết)</option>')
									.append('<option value="1-2">1->2</option>')
									.append('<option value="1-3">1->3</option>')
									.append('<option value="1-4">1->4</option>')
									.append('<option value="2-3">2->3</option>')
									.append('<option value="2-4">2->4</option>')
									.append('<option value="3-4">3->4</option>')
									.append('<option value="6-7">6->7</option>')
									.append('<option value="6-8">6->8</option>')
									.append('<option value="6-9">6->9</option>')
									.append('<option value="7-8">7->8</option>')
									.append('<option value="7-9">7->9</option>')
									.append('<option value="8-9">8->9</option>')
									.append('<option value="5">5</option>')
									.append('<option value="10">10</option>');

								$(".tiet  > option").each(function() {

									no = true;
									gvbu = false;
									gvday = false;
									for (i = 0; i < array_tiet.length - 1; i++) {
										//alert(array_tiet[i]);
										//1->2(76
										temp2 = array_tiet[i].split("_");
										//console.log(temp2);
										tiet = temp2[0];

										sv = temp2[1];

										//KIEM TRA GV DANG DAY
										if ($(this).text() == tiet) {
											$(this).text(this.text + " (giảng viên cấn dạy)");
											$(this).attr('disabled', true);
											break;
										}
									}


								});


								setTimeout(an2, 100);
							}
						});


					}

					function an2() {

						$("#loading2").hide();

					}

					function check_phong() {

						tiet = $(".tiet").val();
						thu = $(".thu").val();
						tuan = $(".tuan").val();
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
							//SET LAI PHONG DANG CHON
							phongdangchon = $(".phongdangchon").val();
							$(".phong > option").each(function() {
								if (phongdangchon == $(this).val()) {

									$(this).text($(this).text().replace(" _____________________(đã sử dụng)", "_____________________(PHÒNG ĐANG CHỌN)"));
									$(this).attr('disabled', null)
								}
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
							<option <?php if ($hpdoan && $hpdoan->tiet == "1->2") echo "selected"; ?> value="1->2">1->2</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "1->3") echo "selected"; ?> value="1->3">1->3</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "1->4") echo "selected"; ?> value="1->4">1->4</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "2->3") echo "selected"; ?> value="2->3">2->3</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "2->4") echo "selected"; ?> value="2->4">2->4</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "3->4") echo "selected"; ?> value="3->4">3->4</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "3->5") echo "selected"; ?> value="3->5">3->5</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "4->5") echo "selected"; ?> value="4->5">4->5</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "6->7") echo "selected"; ?> value="6->7">6->7</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "6->8") echo "selected"; ?> value="6->8">6->8</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "6->9") echo "selected"; ?> value="6->9">6->9</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "7->8") echo "selected"; ?> value="7->8">7->8</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "7->9") echo "selected"; ?> value="7->9">7->9</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "8->9") echo "selected"; ?> value="8->9">8->9</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "8->10") echo "selected"; ?> value="8->10">8->10</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "9->10") echo "selected"; ?> value="9->10">9->10</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "5") echo "selected"; ?> value="5">5</option>
							<option <?php if ($hpdoan && $hpdoan->tiet == "10") echo "selected"; ?> value="5">10</option>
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

								$bonus = "";
								if ($hpdoan && $gv->tenphong == $hpdoan->phong) {
									$bonus = " selected ";
								}

							?>

								<option <?php echo $bonus; ?> value="<?php echo $gv->tenphong; ?>"><?php echo $gv->tenphong; ?> (Khu <?php echo $gv->tenkhu; ?> <?php echo $gv->loaiphong; ?>)</option>
							<?php
							}
							?>

							<option value="_">Thông báo sau</option>
						</select>
						<input type="hidden" class="phongdangchon" value="<?php echo $hpdoan ? $hpdoan->phong : ""; ?>" />
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Số lượng
					</label>
					<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="text" id="tuan" name="soluong" value="<?php echo $hpdoan ? $hpdoan->soluong : ""; ?>" class="form-control col-md-7 col-xs-12">
					</div>
				</div>

				<div class="ln_solid"></div>
				<div class="form-group">
					<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
						<button type="submit" class="btn btn-success">Cập nhật lớp học phần</button>
					</div>
				</div>

			</form>
		</div>
	</div>
</div>
<div id="loading2" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="/images/popup/loading.gif" style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />

	<div style="top: 60%;left: 53%;position: fixed;margin-top: -100px;margin-left: -250px;width: 500px;">Vui lòng chờ trong vòng 3-7 giây để hệ thống truy vết</div>
</div>
<!-- /top tiles -->
<!-- /page content -->
@stop
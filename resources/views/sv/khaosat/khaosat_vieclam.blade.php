@extends('sv.sv_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h3>PHIẾU KHẢO SÁT SINH VIÊN VỀ VIỆC LÀM THÊM (học kỳ 2 năm học 2020-2021)


			</h3>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<style>
				.quote-card.yellow-card {
					background: #fff0d9;
					color: #222222;
					box-shadow: 0 1px 2px rgb(34 34 34 / 12%), 0 2px 4px rgb(34 34 34 / 24%);
				}

				input[type=checkbox],
				input[type=radio] {
					margin-left: 20px
				}
			</style>
			<blockquote class="quote-card yellow-card">
				Nhằm nắm bắt thông tin về tình hình việc làm thêm của sinh viên đang theo học tại Trường, để có cơ sở xây dựng kế hoạch rèn luyện kỹ năng mềm, kỹ năng xin việc cho sinh viên trước khi tốt nghiệp và nâng cao tỉ lệ sinh viên có việc làm ngay khi ra trường. Trường Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn - Đại học Đà Nẵng tiến hành khảo sát sinh viên các thông tin sau:
			</blockquote>
			<center>

				<?php

				$a = DB::select("SELECT * FROM table_khaosat_vieclam WHERE masv = ? AND namhoc = ? AND hocky = ? ", [$ttSv->masv, 4, 2]);
				if (count($a) > 0) {
				?>
					<h2>Trong thời gian học kỳ 2 năm 2020-2021, tôi <b><?php echo $a[0]->coviec == 1 ? "CÓ" : "KHÔNG CÓ"; ?> việc làm thêm</b></h2> <i><span onclick="$('.show2').show()">(điều chỉnh khảo sát <img width="16" src="/images/edit.png" />)</span></i>
					<div class="show2" style="display:none">
						<h2>Trong thời gian học kỳ 2 năm 2020-2021, Anh/Chị vui lòng cho có việc làm thêm không?</h2>

						<button class="btn-lg btn-success" onclick="$('.co').show();$('.khong').hide();">Có</button>
						<button class="btn-lg btn-warning" onclick="$('.khong').show();$('.co').hide();">Không</button>
					</div>
					<?php
					if ($a[0]->coviec == 1) {
					?>
						<div style="text-align:justify">
							<b>Câu 1: Anh/Chị đang làm công việc gì?</b><br /><?php echo $a[0]->cau1; ?><br />
							<b> Câu 2: Công việc làm thêm có phù hợp với ngành Anh/Chị đang theo học hay không?</b><br /><?php echo $a[0]->cau2; ?><br /><br />
							<b>Câu 3: Anh/Chị đã tìm được việc làm thông qua kênh thông tin nào? <b><br /><?php echo $a[0]->cau3; ?><br /><br />
									<b>Câu 4: Tiêu chí của nhà tuyển dụng đối với vị trí việc làm mà Anh/Chị đang đảm nhận?</b><br /><?php echo $a[0]->cau4; ?><br /><br />
									<b>Câu 5: Mức thu nhập từ công việc của Anh/Chị? <b><br /><?php echo $a[0]->cau5; ?><br /><br />
											<b>Câu 6: Anh/Chị đã làm công việc này trong thời gian ban lâu?</b><br /><?php echo $a[0]->cau6; ?><br /><br />
											<b>Câu 7: Anh/Chị nhận thấy bản thân cần được bồi dưỡng kỹ năng mềm nào?</b><br /><?php echo $a[0]->cau7; ?><br /><br />
											<b>Câu 8: Ngoài việc có thêm thu nhập, công việc làm thêm đã giúp ích gì cho Anh/Chị?</b><br /><?php echo $a[0]->cau8; ?><br /><br />
											<b>Câu 9: Anh/Chị vui lòng cho biết Tên đơn vị Anh/Chị đang làm thêm<b><br /><?php echo $a[0]->cau9; ?><br /><br />
						</div>
					<?php
					} else {
					?>
						<div style="text-align:justify">
							<b>Câu 1: Anh/Chị vui lòng cho biết lý do chưa có việc làm thêm?</b><br /><?php echo $a[0]->cau1; ?><br /><br />
							<b>Câu 2: Lí do Anh/Chị đã ứng tuyển không thành công?</b><br /><?php echo $a[0]->cau2; ?><br /><br />
							<b>Câu 3: Anh/Chị đã tìm việc làm thông qua kênh thông tin nào?</b><br /><?php echo $a[0]->cau3; ?><br /><br />
							<b> Câu 4: Hiện tại công việc Anh/Chị muốn ứng tuyển là gì?</b><br /><?php echo $a[0]->cau4; ?><br /><br />
							<b>Câu 5: Anh/Chị nhận thấy bản thân cần được bồi dưỡng kỹ năng mềm nào?</b><br /><?php echo $a[0]->cau5; ?><br /><br />
							<b> Câu 6: Ngoài việc có thêm thu nhập, công việc làm thêm đã giúp ích gì cho Anh/Chị?</b><br /><?php echo $a[0]->cau6; ?><br /><br />
							<b> Câu 7: Nhà trường có thể làm gì để giúp Anh/Chị trong việc tìm kiếm việc làm?</b><br /><?php echo $a[0]->cau7; ?><br /><br />

						</div>
					<?php
					}
					?>
				<?php
				} else {
				?>

					<h2>Trong thời gian học kỳ 2 năm 2020-2021, Anh/Chị vui lòng cho có việc làm thêm không?</h2>

					<button class="btn-lg btn-success" onclick="$('.co').show();$('.khong').hide();">Có</button>
					<button class="btn-lg btn-warning" onclick="$('.khong').show();$('.co').hide();">Không</button>
				<?php
				}
				?>
			</center>

			<div class="co" style="display:none">

				<h2>Sinh viên vui lòng đánh dấu X vào ô chọn</h2>
				<form method="post">
					<input type="hidden" name="_token" value="{!! csrf_token() !!}">
					<input type="hidden" name="coviec" value="1" />
					<div class="alert alert-success">
						<h2>Câu 1: Anh/Chị đang làm công việc gì?</h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau1[]" value="Nhân viên lập trình" id="cau1_a"> <label for="cau1_a">Nhân viên lập trình</label><br />
					<input type="checkbox" class="form-check-input" name="cau1[]" value="Nhân viên bán hàng (sản phẩm công nghệ) " id="cau1_b"> <label for="cau1_b">Nhân viên bán hàng (sản phẩm công nghệ) </label><br />
					<input type="checkbox" class="form-check-input" name="cau1[]" value="Nhân viên bán hàng (các sản phẩm khác)" id="cau1_c"> <label for="cau1_c">Nhân viên bán hàng (các sản phẩm khác)</label><br />
					<input type="checkbox" class="form-check-input" name="cau1[]" value="Biên/phiên dịch" id="cau1_d"> <label for="cau1_d">Biên/phiên dịch</label><br />
					<input type="checkbox" class="form-check-input" name="cau1[]" value="Lễ tân" id="cau1_d"> <label for="cau1_d">Lễ tân</label><br />
					Khác <input type="text" name="cau1[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 2: Công việc làm thêm có phù hợp với ngành Anh/Chị đang theo học hay không?</h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau2[]" value="Phù hợp với ngành được đào tạo" id="cau2_a"> <label for="cau2_a">Phù hợp với ngành được đào tạo</label><br />
					<input type="checkbox" class="form-check-input" name="cau2[]" value="Gần với ngành được đào tạo" id="cau2_b"> <label for="cau2_b">Gần với ngành được đào tạo</label><br />
					<input type="checkbox" class="form-check-input" name="cau2[]" value="Trái với ngành được đào tạo" id="cau2_c"> <label for="cau2_c">Trái với ngành được đào tạo</label><br />
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 3: Anh/Chị đã tìm được việc làm thông qua kênh thông tin nào? </h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau3[]" value="Nhà trường giới thiệu" id="cau3_a"> <label for="cau3_a">Nhà trường giới thiệu</label><br />
					<input type="checkbox" class="form-check-input" name="cau3[]" value="Bạn bè, người thân giới thiệu" id="cau3_b"> <label for="cau3_b">Bạn bè, người thân giới thiệu</label><br />
					<input type="checkbox" class="form-check-input" name="cau3[]" value="Trung tâm giới thiệu việc làm" id="cau3_c"> <label for="cau3_c">Trung tâm giới thiệu việc làm</label><br />
					<input type="checkbox" class="form-check-input" name="cau3[]" value="Thông qua quảng cáo (Internet, báo, đài…)" id="cau3_d"> <label for="cau3_d">Thông qua quảng cáo (Internet, báo, đài…)</label><br />
					<input type="checkbox" class="form-check-input" name="cau3[]" value="Hội chợ việc làm" id="cau3_e"> <label for="cau3_e">Hội chợ việc làm</label><br />
					<input type="checkbox" class="form-check-input" name="cau3[]" value="Tự tạo việc làm" id="cau3_f"> <label for="cau3_f">Tự tạo việc làm</label><br />
					Khác <input type="text" name="cau3[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 4: Tiêu chí của nhà tuyển dụng đối với vị trí việc làm mà Anh/Chị đang đảm nhận? </h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kiến thức chuyên môn" id="cau4_1"> <label for="cau4_1">Kiến thức chuyên môn</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng giao tiếp bằng tiếng anh" id="cau4_a"> <label for="cau4_a">Kỹ năng giao tiếp bằng tiếng anh</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng giải quyết vấn đề" id="cau4_b"> <label for="cau4_b">Kỹ năng giải quyết vấn đề</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng thích nghi và hòa nhập" id="cau4_c"> <label for="cau4_c">Kỹ năng thích nghi và hòa nhập</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng tự học" id="cau4_d"> <label for="cau4_d">Kỹ năng tự học</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng giao tiếp" id="cau4_e"> <label for="cau4_e">Kỹ năng giao tiếp </label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Thuyết trình" id="cau4_f"> <label for="cau4_f">Thuyết trình</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Hợp tác" id="cau4_g"> <label for="cau4_g">Hợp tác</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Phản biện" id="cau4_h"> <label for="cau4_h">Phản biện</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Tạo lập quan hệ" id="cau4_i"> <label for="cau4_i">Tạo lập quan hệ</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng quản lý thời gian" id="cau4_j"> <label for="cau4_j">Kỹ năng quản lý thời gian</label><br />
					<input type="checkbox" class="form-check-input" name="cau4[]" value="Kỹ năng đàm phán" id="cau4_k"> <label for="cau4_k">Kỹ năng đàm phán</label><br />
					Khác <input type="text" name="cau4[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 5: Mức thu nhập từ công việc của Anh/Chị? </h2>
					</div>
					<input type="radio" class="form-check-input" name="cau5[]" value="Dưới 1 triệu" id="cau5_a"> <label for="cau5_a">Dưới 1 triệu</label><br />
					<input type="radio" class="form-check-input" name="cau5[]" value="Từ 1 triệu – 3 triệu" id="cau5_b"> <label for="cau5_b">Từ 1 triệu – 3 triệu</label><br />
					<input type="radio" class="form-check-input" name="cau5[]" value="Từ 3 triệu – 5 triệu" id="cau5_c"> <label for="cau5_c">Từ 3 triệu – 5 triệu</label><br />
					<input type="radio" class="form-check-input" name="cau5[]" value="Trên 5 triệu" id="cau5_d"> <label for="cau5_d">Trên 5 triệu</label><br />
					Khác <input type="text" name="cau5[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 6: Anh/Chị đã làm công việc này trong thời gian ban lâu?</h2>
					</div>
					<input type="radio" class="form-check-input" name="cau6[]" value="Dưới 1 tháng" id="cau6_a"> <label for="cau6_a">Dưới 1 tháng</label><br />
					<input type="radio" class="form-check-input" name="cau6[]" value="Từ 1 tháng đến 3 tháng" id="cau6_b"> <label for="cau6_b">Từ 1 tháng đến 3 tháng</label><br />
					<input type="radio" class="form-check-input" name="cau6[]" value="Từ 3 đến 6 tháng" id="cau6_c"> <label for="cau6_c">Từ 3 đến 6 tháng</label><br />
					<input type="radio" class="form-check-input" name="cau6[]" value="Từ 6 tháng đến 1 năm" id="cau6_d"> <label for="cau6_d">Từ 6 tháng đến 1 năm </label><br />
					<input type="radio" class="form-check-input" name="cau6[]" value="Trên 1 năm" id="cau6_e"> <label for="cau5_e">Trên 1 năm </label><br />
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 7: Anh/Chị nhận thấy bản thân cần được bồi dưỡng kỹ năng mềm nào? </h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng giao tiếp bằng tiếng anh" id="cau7_a"> <label for="cau7_a">Kỹ năng giao tiếp bằng tiếng anh</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng giải quyết vấn đề" id="cau7_b"> <label for="cau7_b">Kỹ năng giải quyết vấn đề</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng thích nghi và hòa nhập" id="cau7_c"> <label for="cau7_c">Kỹ năng thích nghi và hòa nhập</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng tự học" id="cau7_d"> <label for="cau7_d">Kỹ năng tự học</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng giao tiếp" id="cau7_e"> <label for="cau7_e">Kỹ năng giao tiếp </label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Thuyết trình" id="cau7_f"> <label for="cau7_f">Thuyết trình</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Hợp tác" id="cau7_g"> <label for="cau7_g">Hợp tác</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Phản biện" id="cau7_h"> <label for="cau7_h">Phản biện</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Tạo lập quan hệ" id="cau7_i"> <label for="cau7_i">Tạo lập quan hệ</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng quản lý thời gian" id="cau7_j"> <label for="cau7_j">Kỹ năng quản lý thời gian</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Kỹ năng đàm phán" id="cau7_k"> <label for="cau7_k">Kỹ năng đàm phán</label><br />
					Khác <input type="text" name="cau7[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 8: Ngoài việc có thêm thu nhập, công việc làm thêm đã giúp ích gì cho Anh/Chị?</h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau8[]" value="Trải nghiệm" id="cau8_a"> <label for="cau8_a">Trải nghiệm</label><br />
					<input type="checkbox" class="form-check-input" name="cau8[]" value="Kinh nghiệm" id="cau8_b"> <label for="cau8_b">Kinh nghiệm</label><br />
					<input type="checkbox" class="form-check-input" name="cau8[]" value="Kiến thức" id="cau8_c"> <label for="cau8_c">Kiến thức</label><br />
					<input type="checkbox" class="form-check-input" name="cau8[]" value="Kỹ năng" id="cau8_d"> <label for="cau8_d">Kỹ năng </label><br />
					Khác <input type="text" name="cau8[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 9: Anh/Chị vui lòng cho biết Tên đơn vị Anh/Chị đang làm thêm</h2>
					</div>
					<input type="text" name="cau9[]" />
					<hr />
					<h2>Những thông tin mà Anh/Chị cung cấp trong phiếu thống kê thông tin này chỉ được sử dụng cho mục đích xây dựng cẩm nang kỹ năng xin việc cho sinh viên của Nhà trường.</h2>
					Chân thành cảm ơn!
					<br />
					<br />
					<center><input type="submit" class="btn-lg btn-success" name="submit" value="Nộp phiếu khảo sát" /></center>
				</form>
			</div>

			<div class="khong" style="display:none">
				<h2>Sinh viên vui lòng đánh dấu X vào ô chọn</h2>
				<form method="post">
					<input type="hidden" name="_token" value="{!! csrf_token() !!}">
					<input type="hidden" name="coviec" value="0" />
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 1: Anh/Chị vui lòng cho biết lý do chưa có việc làm thêm? </h2>
					</div>
					<input class="form-check-input" type="radio" name="cau1[]" onclick="$('.ccau2').hide();$('.ccau3').hide();$('.ccau4').hide();" value="Do chưa có nhu cầu" id="ccau1_a"> <label for="ccau1_a">Do chưa có nhu cầu</label><br />
					<input class="form-check-input" type="radio" name="cau1[]" onclick="$('.ccau2').hide();$('.ccau4').hide();" value="Không tiếp cận được kênh thông tin việc làm" id="ccau1_b"> <label for="ccau1_b">Không tiếp cận được kênh thông tin việc làm </label><br />
					<input class="form-check-input" type="radio" name="cau1[]" value="Có nhu cầu nhưng không ứng tuyển thành công" id="ccau1_c"> <label for="ccau1_c">Có nhu cầu nhưng không ứng tuyển thành công</label><br />
					<input class="form-check-input" type="radio" name="cau1[]" onclick="$('.ccau2').hide()" value="Không tìm được công việc như mong muốn" id="ccau1_d"> <label for="ccau1_d">Không tìm được công việc như mong muốn </label><br />
					<hr class="hr-primary" />
					<div class="ccau2">
						<div class="alert alert-success">
							<h2>Câu 2: Lí do Anh/Chị đã ứng tuyển không thành công? </h2>
						</div>
						<input type="checkbox" class="form-check-input" name="cau2[]" value="Học vấn, học lực chưa phù hợp" id="ccau2_a"> <label for="ccau2_a">Học vấn, học lực chưa phù hợp</label><br />
						<input type="checkbox" class="form-check-input" name="cau2[]" value="Trình độ ngoại ngữ chưa đáp ứng yêu cầu" id="ccau2_b"> <label for="ccau2_b">Trình độ ngoại ngữ chưa đáp ứng yêu cầu</label><br />
						<input type="checkbox" class="form-check-input" name="cau2[]" value="Trình độ tin học chưa đáp ứng yêu cầu" id="ccau2_c"> <label for="ccau2_c">Trình độ tin học chưa đáp ứng yêu cầu</label><br />
						<input type="checkbox" class="form-check-input" name="cau2[]" value="Thiếu kinh nghiệm làm việc" id="ccau2_d"> <label for="ccau2_d">Thiếu kinh nghiệm làm việc </label><br />
						<input type="checkbox" class="form-check-input" name="cau2[]" value="Thiếu kỹ năng mềm" id="ccau2_e"> <label for="ccau2_e">Thiếu kỹ năng mềm </label><br />
						<input type="checkbox" class="form-check-input" name="cau2[]" value="Thiếu thông tin tuyển dụng việc làm" id="ccau2_f"> <label for="ccau2_f">Thiếu thông tin tuyển dụng việc làm </label><br />
						Khác <input type="text" name="cau2[]" value="">
						<hr class="hr-primary" />
					</div>
					<div class="ccau3">
						<div class="alert alert-success">
							<h2>Câu 3: Anh/Chị đã tìm việc làm thông qua kênh thông tin nào? </h2>
						</div>
						<input type="checkbox" class="form-check-input" name="cau3[]" value="Nhà trường giới thiệu" id="ccau3_a"> <label for="ccau3_a">Nhà trường giới thiệu</label><br />
						<input type="checkbox" class="form-check-input" name="cau3[]" value="Bạn bè, người thân giới thiệu" id="ccau3_b"> <label for="ccau3_b">Bạn bè, người thân giới thiệu</label><br />
						<input type="checkbox" class="form-check-input" name="cau3[]" value="Trung tâm giới thiệu việc làm" id="ccau3_c"> <label for="ccau3_c">Trung tâm giới thiệu việc làm</label><br />
						<input type="checkbox" class="form-check-input" name="cau3[]" value="Thông qua quảng cáo (Internet, báo, đài…)" id="ccau3_d"> <label for="ccau3_d">Thông qua quảng cáo (Internet, báo, đài…)</label><br />
						<input type="checkbox" class="form-check-input" name="cau3[]" value="Hội chợ việc làm" id="ccau3_e"> <label for="ccau3_e">Hội chợ việc làm</label><br />
						<input type="checkbox" class="form-check-input" name="cau3[]" value="Tự tạo việc làm" id="ccau3_f"> <label for="ccau3_f">Tự tạo việc làm</label><br />
						Khác <input type="text" name="cau3[]" value="">
						<hr class="hr-primary" />
					</div>
					<div class="ccau4">
						<div class="alert alert-success">
							<h2>Câu 4: Hiện tại công việc Anh/Chị muốn ứng tuyển là gì? </h2>
						</div>
						<input type="checkbox" class="form-check-input" name="cau4[]" value="Nhân viên lập trình" id="ccau4_a"> <label for="ccau4_a">Nhân viên lập trình</label><br />
						<input type="checkbox" class="form-check-input" name="cau4[]" value="Nhân viên bán hàng (sản phẩm công nghệ)" id="ccau4_b"> <label for="ccau4_b">Nhân viên bán hàng (sản phẩm công nghệ)</label><br />
						<input type="checkbox" class="form-check-input" name="cau4[]" value="Nhân viên bán hàng (các sản phẩm khác)" id="ccau4_c"> <label for="ccau4_c">Nhân viên bán hàng (các sản phẩm khác)</label><br />
						<input type="checkbox" class="form-check-input" name="cau4[]" value="Biên/phiên dịch" id="ccau4_d"> <label for="ccau4_d">Biên/phiên dịch</label><br />
						<input type="checkbox" class="form-check-input" name="cau4[]" value="Lễ tân" id="ccau4_e"> <label for="ccau4_e">Lễ tân</label><br />
						Khác <input type="text" name="cau4[]" value="">
						<hr class="hr-primary" />
					</div>
					<div class="alert alert-success">
						<h2>Câu 5: Anh/Chị nhận thấy bản thân cần được bồi dưỡng kỹ năng mềm nào? </h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng giao tiếp bằng tiếng anh" id="ccau5_a"> <label for="ccau5_a">Kỹ năng giao tiếp bằng tiếng anh</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng giải quyết vấn đề" id="ccau5_b"> <label for="ccau5_b">Kỹ năng giải quyết vấn đề</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng thích nghi và hòa nhập" id="ccau5_c"> <label for="ccau5_c">Kỹ năng thích nghi và hòa nhập</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng tự học" id="ccau5_d"> <label for="ccau5_d">Kỹ năng tự học</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng giao tiếp" id="ccau5_e"> <label for="ccau5_e">Kỹ năng giao tiếp </label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Thuyết trình" id="ccau5_f"> <label for="ccau5_f">Thuyết trình</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Hợp tác" id="ccau5_g"> <label for="ccau5_g">Hợp tác</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Phản biện" id="ccau5_h"> <label for="ccau5_h">Phản biện</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Tạo lập quan hệ" id="ccau5_i"> <label for="ccau5_i">Tạo lập quan hệ</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng quản lý thời gian" id="ccau5_j"> <label for="ccau5_j">Kỹ năng quản lý thời gian</label><br />
					<input type="checkbox" class="form-check-input" name="cau5[]" value="Kỹ năng đàm phán" id="ccau5_k"> <label for="ccau5_k">Kỹ năng đàm phán</label><br />
					Khác <input type="text" name="cau5[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 6: Ngoài việc có thêm thu nhập, công việc làm thêm đã giúp ích gì cho Anh/Chị?</h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau6[]" value="Trải nghiệm" id="ccau6_a"> <label for="ccau6_a">Trải nghiệm</label><br />
					<input type="checkbox" class="form-check-input" name="cau6[]" value="Kinh nghiệm" id="ccau6_b"> <label for="ccau6_b">Kinh nghiệm</label><br />
					<input type="checkbox" class="form-check-input" name="cau6[]" value="Kiến thức" id="ccau6_c"> <label for="ccau6_c">Kiến thức</label><br />
					<input type="checkbox" class="form-check-input" name="cau6[]" value="Kỹ năng" id="ccau6_d"> <label for="ccau6_d">Kỹ năng </label><br />
					<input type="checkbox" class="form-check-input" name="cau6[]" value="Mối quan hệ" id="ccau6_e"> <label for="ccau5_e">Mối quan hệ </label><br />
					Khác <input type="text" name="cau6[]" value="">
					<hr class="hr-primary" />
					<div class="alert alert-success">
						<h2>Câu 7: Nhà trường có thể làm gì để giúp Anh/Chị trong việc tìm kiếm việc làm?</h2>
					</div>
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Mở các lớp bồi dưỡng kỹ năng" id="ccau6_a"> <label for="ccau7_a">Mở các lớp bồi dưỡng kỹ năng</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Lồng ghép nội dung bồi dưỡng kỹ năng trong các bài giảng chính khóa" id="ccau7_b"> <label for="ccau7_b">Lồng ghép nội dung bồi dưỡng kỹ năng trong các bài giảng chính khóa</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Tổ chức các hoạt động ngoại khóa, trải nghiệm, các CLB" id="ccau7_c"> <label for="ccau7_c">Tổ chức các hoạt động ngoại khóa, trải nghiệm, các CLB</label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Tổ chức hội chợ việc làm" id="ccau7_d"> <label for="ccau7_d">Tổ chức hội chợ việc làm </label><br />
					<input type="checkbox" class="form-check-input" name="cau7[]" value="Tổ chức hoạt động tư vấn việc làm" id="ccau7_e"> <label for="ccau5_e">Tổ chức hoạt động tư vấn việc làm </label><br />
					Khác <input type="text" name="cau7" value="">

					<hr />
					<h2>Những thông tin mà Anh/Chị cung cấp trong phiếu thống kê thông tin này chỉ được sử dụng cho mục đích xây dựng cẩm nang kỹ năng xin việc cho sinh viên của Nhà trường.</h2>

					Chân thành cảm ơn!
					<br />
					<br />
					<center><input type="submit" class="btn-lg btn-primary" name="submit" value="Nộp phiếu khảo sát" /></center>
				</form>
			</div>
		</div>
	</div>
</div>


<!-- /top tiles -->
<!-- /page content -->
@stop
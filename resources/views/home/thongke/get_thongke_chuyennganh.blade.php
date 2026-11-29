@section('pageTitle', 'Cổng Thông tin đào tạo')
<!DOCTYPE html>

<head>

	<title>Cổng Thông tin đào tạo - Trường Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn, Đại học Đà Nẵng</title>

	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="robots" content="index,follow" />

	<meta http-equiv="content-language" content="vi" />
	<meta http-equiv="Content-Script-Type" content="text/javascript" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<meta name="description" content="" />
	<meta name="keywords" content="" />
	<meta name="abstract" content="" />
	<meta name="google-site-verification" content="oiI1qVQx9lpU-bSMu_Z_q5B3Ap2b0aimEVmLklQJM1U" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="distribution" content="Global" />

	<meta name="REVISIT-AFTER" content="1 DAYS" />
	<meta name="RATING" content="GENERAL" />

	<meta property="fb:app_id" content="834430776605346" />
	<meta property="fb:admins" content="100000297162906" />


	<meta property="og:url" content="https://daotao.vku.udn.vn/" />
	<meta property="og:locale" content="vi_VN" />
	<meta property="og:type" content="article" />
	<meta property="og:title" content="Hệ thống quản lý Đào tạo - Trường Đại học Công nghệ Thông tin & Truyền thông Việt - Hàn, Đại học Đà Nẵng" />
	<meta property="og:site_name" content="Cổng Thông tin đào tạo - Trường Đại học Công nghệ Thông tin & Truyền thông Việt - Hàn, Đại học Đà Nẵng" />
	<meta property='og:image' content='/public/images/logo.png'>



	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="https://daotao.vku.udn.vn/public/css/bootstrap.css" />
	<link rel="stylesheet" type="text/css" href="https://daotao.vku.udn.vn/public/css/style.css" />


	<link rel="apple-touch-icon" sizes="180x180" href="https://daotao.vku.udn.vn/public//apple-touch-icon.png">
	<link rel="icon" type="image/png" href="https://daotao.vku.udn.vn/public//favicon-32x32.png" sizes="32x32">
	<link rel="icon" type="image/png" href="https://daotao.vku.udn.vn/public//favicon-16x16.png" sizes="16x16">
	<link rel="manifest" href="https://daotao.vku.udn.vn/public//manifest.json">
	<link rel="mask-icon" href="https://daotao.vku.udn.vn/public//safari-pinned-tab.svg" color="#5bbad5">
	<meta name="theme-color" content="#ffffff">


	<script type="text/javascript" src="https://daotao.vku.udn.vn/public/js/modernizr-2.6.2.js"></script>
	<script type="text/javascript" src="https://daotao.vku.udn.vn/public/js/jquery-2.1.1.js"></script>


	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.4/js/bootstrap.min.js"></script>



	<link rel="stylesheet" type="text/css" href="https://daotao.vku.udn.vn/public/css/jquery.alerts.css" media="screen" />
	<script type="text/javascript" src="https://daotao.vku.udn.vn/public/js/jquery.alerts.js"></script>



	<script>
		var BASE_URL = "https://daotao.vku.udn.vn/";
		var DATA_URL = "https://daotao.vku.udn.vn/public/";
	</script>

</head>

<body>

	<div class="banner">


		<div class="container visible-lg visible-md">
			<div class="row" style="margin-bottom:5px; margin-top:5px">
				<div class="col-md-7">
					<a href="https://daotao.vku.udn.vn/"><img title="VKU" alt="VKU" style="width: 100%" src='<?php echo env('CDN_URL'); ?>/images/logo_2021.png' /></a>
				</div>
				<div class="col-md-5">

					<div style="text-align:right">
						<a style="text-decoration:none" href="#" title="English"><img style="margin-top:-2px" src="<?php echo env('CDN_URL'); ?>/images/english.png" alt=""> English</a>

					</div>
				</div>
			</div>
			<!--<div class="logo_bottom"></div>-->
		</div>
		<div class="container visible-sm visible-xs">
			<a href="https://daotao.vku.udn.vn/" title="VKU">
				<img title="VKU" alt="VKU" style="width: 100%" src='<?php echo env('CDN_URL'); ?>/images/logo_mobile.png' />
			</a>
		</div>
	</div>



	<nav id="top-navigator" class="navbar navbar-default " role="navigation">
		<div class="container" style="padding-left:0px;">
			<div class="navbar-header">

				<div class="hidden-lg hidden-md" style="position:absolute; top:15px; left:20px; width:100%;">
					<a href="#" title="English"><img style="margin-top:-2px;" src="<?php echo env('CDN_URL'); ?>/images/english.png" alt=""> English</a>
				</div>
			</div>
			<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>

			<div class="collapse navbar-collapse" id="myNavbar">
				<ul class="nav navbar-nav">


					<li class=" dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Giới thiệu <b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="#">Cổng thông tin đào tạo</a></li>
							<li><a href="#">Các ngành đào tạo</a></li>
							<li><a href="#">Chức năng nhiệm vụ</a></li>
							<li class=""><a target="_blank" href="/uploads/2018/quy_che_dai_hoc.pdf">Quy chế - quy định</a></li>
						</ul>
					</li>

					<li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Thông báo <b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="/thong-bao-chung">Thông báo chung</a></li>
							<li><a href="/vku-thong-bao-ctsv">Thông báo từ Công tác sinh viên</a></li>
							<li><a href="/vku-thong-bao-khtc">Thông báo từ Phòng Kế hoạch tài chính</a></li>

						</ul>
					</li>
					<li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Thời khoá biểu <b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li class="tkb"><a href="/thoi-khoa-bieu">Thời khoá biểu</a></li>
							<li class="tkb"><a href="/lich-sinh-hoat-lop">Lịch GVCN họp lớp định kỳ</a></li>
							<li class="tkb"><a href="/bieu-do-giang-day">Biểu đồ giảng dạy</a></li>

						</ul>
					</li>


					<li class=" dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Quy trình<b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="http://vku.udn.vn/tai-nguyen/dao-tao/">Biểu mẫu sinh viên</a></li>
							<li><a href="#">Quy trình giảng viên</a></li>
							<li><a href="/quy-trinh-sinh-vien/">Quy trình sinh viên</a></li>
						</ul>
					</li>


					<li class=" dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Chương trình đào tạo <b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="/ke-hoach-nam">Kế hoạch năm</a></li>
							<li><a href="/chuong-trinh">Chương trình</a></li>
							<li><a href="/danh-muc-mon-hoc">Danh mục môn học</a></li>
						</ul>
					</li>



					<li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Lịch<b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="/thoi-khoa-bieu">Lịch thời khóa biểu</a></li>
							<li><a href="/lich-sinh-hoat-lop">Lịch sinh hoạt lớp chủ nhiệm</a></li>
							<li><a href="/lich-seminar">Lịch seminar cấp Khoa</a></li>
							<li><a href="/lich-thi">Lịch thi</a></li>
							<li><a href="#">Lịch phòng học</a></li>
						</ul>
					</li>

					<li class=" dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Đăng nhập<b class="caret"></b></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="https://daotao.vku.udn.vn/sv">Sinh viên</a></li>
							<li><a href="https://daotao.vku.udn.vn/gv">Giảng viên</a></li>
							<li><a href="https://daotao.vku.udn.vn/admincp">Bộ phận khác</a></li>
						</ul>
					</li>





					<form action="http://www.google.com/search" method="get" id="search" name="frmsearch">
						<fieldset class="form-search">
							<div class="input">
								<span>
									<span class="searchInputContainer" style="width: 85%" data-moreresults="Xem thêm" data-noresult="Không tìm thấy kết quả">
										<input type="text" maxlength="255" size="20" name="query" id="search" class="txt-search" autocomplete="off" placeholder="Tìm kiếm..." style="width:90%;">
										<a style="display: inline !important; right: 0px !important"></a>
									</span>
									<input type="hidden" name="sitesearch" value="https://daotao.vku.udn.vn/" />
									<input type="hidden" name="domains" value="https://daotao.vku.udn.vn/" />
									<a class="btn-search" href="#">Tìm kiếm thông tin</a>
								</span>
							</div>
						</fieldset>
					</form>
				</ul>




			</div>

			<!-- MOBILE -->

		</div>
	</nav>

	<!--<div style="height: 12px;"></div>-->
	<div class="container body-content">
		<br />

		<style>


		</style>

		<div class="container">
			<!-- page content -->
			<!-- top tiles -->

			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
						<h2>Thống kê đăng kí chuyên ngành

							</small>
						</h2>

						- Danh sách sinh viên 21IT đã đăng ký:
						<?php
						echo $thongkeData['it_count'] . "/" . $thongkeData['itt_count'];

						?><br />
						- Danh sách sinh viên 21BA đã đăng ký:
						<?php
						echo $thongkeData['de_count'] . "/" . $thongkeData['dee_count'];

						?>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<p class="text-muted font-13 m-b-30">

						</p>
						<table class="table table-striped jambo_table bulk_action">
							<thead>
								<tr>
									<th>STT</th>
									<th>Ngành</th>
									<th>NV1</th>
									<th>NV2</th>
									<th>NV3</th>
									<th>NV4</th>
									<th>NV5</th>
								</tr>
							</thead>

							<tbody>
								<?php
								$i = 0;

								foreach ($thongkeData['nganh'] as $n) {
								?>
									<tr>
										<td><?php echo ++$i; ?></td>
										<td><?php echo $n->tenChuyenNganh; ?></td>
										<td>
											<?php
											echo isset($thongkeData['nvMap']['nv1'][$n->id]) ? $thongkeData['nvMap']['nv1'][$n->id] : 0;
											?>
										</td>
										<td><?php
											echo isset($thongkeData['nvMap']['nv2'][$n->id]) ? $thongkeData['nvMap']['nv2'][$n->id] : 0;
											?></td>
										<td><?php
											echo isset($thongkeData['nvMap']['nv3'][$n->id]) ? $thongkeData['nvMap']['nv3'][$n->id] : 0;
											?></td>
										<td><?php
											echo isset($thongkeData['nvMap']['nv4'][$n->id]) ? $thongkeData['nvMap']['nv4'][$n->id] : 0;
											?></td>
										<td><?php
											echo isset($thongkeData['nvMap']['nv5'][$n->id]) ? $thongkeData['nvMap']['nv5'][$n->id] : 0;
											?></td>


									</tr>
								<?php
								}
								?>
							</tbody>
						</table>


						<button class="btn btn-success" onclick="$('.chuadangky').hide();$('.dangky').show();">Xuất dữ liệu đã đã đăng ký</button>
						<button class="btn btn-warning" onclick="$('.dangky').hide();$('.chuadangky').show();">Thống kê sinh viên chưa đăng ký</button>
					</div>

					<h3>Danh sách sinh viên 21IT</h3>

					<table style="display:none" class="dangky table table-striped jambo_table bulk_action">
						<thead>
							<tr>
								<th>STT</th>
								<th>Mã SV</th>
								<th>Tên</th>
								<th>Lớp</th>
								<th>Email</th>
								<th>NV1</th>
								<th>NV2</th>
								<th>NV3</th>
								<th>NV4</th>
								<th>NV5</th>
								<th>Thời gian đăng ký</th>
								<th>Điểm TL thang 10</th>
							</tr>
						</thead>

						<?php
						$i = 0;

						foreach ($thongkeData['it_list'] as $ii) {
						?>
							<tr>
								<td><?php echo ++$i; ?></td>
								<td><?php echo $ii->masv; ?></td>
								<td><?php echo $ii->hodem . " " . $ii->ten; ?></td>
								<td><?php echo $ii->tenlop; ?></td>

								<td><?php echo $ii->aemail; ?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv1]) ? $thongkeData['cnMap'][$ii->nv1] : '';
									?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv2]) ? $thongkeData['cnMap'][$ii->nv2] : '';
									?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv3]) ? $thongkeData['cnMap'][$ii->nv3] : '';
									?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv4]) ? $thongkeData['cnMap'][$ii->nv4] : '';
									?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv5]) ? $thongkeData['cnMap'][$ii->nv5] : '';
									?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv6]) ? $thongkeData['cnMap'][$ii->nv6] : '';
									?></td>
								<td><?php echo $ii->thoigianxacnhan; ?></td>
								<td><?php
									echo isset($thongkeData['it_gpa_map'][$ii->masv]) ? $thongkeData['it_gpa_map'][$ii->masv] : '';
									?></td>
							</tr>
						<?php
						}
						?>

					</table>


					<table style="display:none" class="chuadangky table table-striped jambo_table bulk_action">
						<thead>
							<tr>
								<th>STT</th>
								<th>Mã SV</th>
								<th>Tên</th>
								<th>Lớp</th>
								<th>Email liên lạc</th>
								<th>Điểm TL10</th>
							</tr>
						</thead>

						<?php
						$i = 0;
						foreach ($thongkeData['chuadk_it'] as $c) {
						?>
							<tr>
								<td><?php echo ++$i;; ?></td>
								<td><?php echo $c->masv; ?></td>
								<td><?php echo $c->hodem . " " . $c->ten; ?></td>
								<td><?php echo $c->tenlop; ?></td>
								<td><?php echo $c->email; ?></td>
								<td><?php
									echo isset($thongkeData['chuadk_it_gpa_map'][$c->masv]) ? $thongkeData['chuadk_it_gpa_map'][$c->masv] : '';
									?></td>
							</tr>
						<?php
						}
						?>

					</table>

					<h3>Danh sách sinh viên 21BA</h3>
					<table style="display:none" class="dangky table table-striped jambo_table bulk_action">
						<thead>
							<tr>
								<th>STT</th>
								<th>Mã SV</th>
								<th>Tên</th>
								<th>Lớp</th>
								<th>Email</th>
								<th>NV1</th>
								<th>NV2</th>
								<th>Thời gian đăng ký</th>
								<th>Điểm TL10</th>
							</tr>
						</thead>

						<?php
						$i = 0;
						foreach ($thongkeData['de_list'] as $ii) {

						?>
							<tr>
								<td><?php echo ++$i; ?></td>
								<td><?php echo $ii->masv; ?></td>
								<td><?php echo $ii->hodem . " " . $ii->ten; ?></td>
								<td><?php echo $ii->tenlop; ?></td>

								<td><?php echo $ii->aemail; ?></td>

								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv1]) ? $thongkeData['cnMap'][$ii->nv1] : '';
									?></td>
								<td><?php
									echo isset($thongkeData['cnMap'][$ii->nv2]) ? $thongkeData['cnMap'][$ii->nv2] : '';
									?></td>
								<td><?php echo $ii->thoigianxacnhan; ?></td>
								<td><?php
									echo isset($thongkeData['de_gpa_map'][$ii->masv]) ? $thongkeData['de_gpa_map'][$ii->masv] : '';
									?></td>

							</tr>
						<?php
						}
						?>

					</table>


					<table style="display:none" class="chuadangky table table-striped jambo_table bulk_action">
						<thead>
							<tr>
								<th>STT</th>
								<th>Mã SV</th>
								<th>Tên</th>
								<th>Lớp</th>
								<th>Email liên lạc</th>
								<th>Điểm TL10</th>
							</tr>
						</thead>

						<?php
						$i = 0;
						foreach ($thongkeData['chuadk_de'] as $c) {
						?>
							<tr>
								<td><?php echo ++$i;; ?></td>
								<td><?php echo $c->masv; ?></td>
								<td><?php echo $c->hodem . " " . $c->ten; ?></td>
								<td><?php echo $c->tenlop; ?></td>
								<td><?php echo $c->email; ?></td>
								<td><?php
									echo isset($thongkeData['chuadk_de_gpa_map'][$c->masv]) ? $thongkeData['chuadk_de_gpa_map'][$c->masv] : '';
									?></td>
							</tr>
						<?php
						}
						?>

					</table>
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

		</div>
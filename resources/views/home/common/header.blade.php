<?php
$_SERVER['HTTP_HOST'] = setting('app.url', 'daotao.vku.udn.vn');
$_SERVER['SERVER_NAME'] = setting('app.url', 'daotao.vku.udn.vn');
$_SERVER['SERVER_ADDR'] = setting('app.url', 'daotao.vku.udn.vn');
?>
<!DOCTYPE html>

<head>

	<title>@yield('pageTitle') - {{ setting('app.school_name') }}</title>

	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="robots" content="index,follow" />

	<meta http-equiv="content-language" content="vi" />
	<meta http-equiv="Content-Script-Type" content="text/javascript" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<meta name="description" content="<?php echo $GLOBALS['head']['HEADER_DESCRIPTION'] ?>" />
	<meta name="keywords" content="<?php echo $GLOBALS['head']['HEADER_KEYWORD'] ?>" />
	<meta name="abstract" content="<?php echo $GLOBALS['head']['HEADER_ABSOLUTE'] ?>" />
	<meta name="google-site-verification" content="oiI1qVQx9lpU-bSMu_Z_q5B3Ap2b0aimEVmLklQJM1U" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="distribution" content="Global" />

	<meta name="REVISIT-AFTER" content="1 DAYS" />
	<meta name="RATING" content="GENERAL" />

	<meta property="fb:app_id" content="{{ setting('app.fb_app_id') }}" />
	<meta property="fb:admins" content="100000297162906" />

	<?php
	if (isset($cms)) {
		$title = $cms->Title ? $cms->Title : "";
	}

	$actual_link = request()->fullUrl();
	$avatar = setting('app.logo_url', env('CDN_URL') . "/public/images/logo.png");
	if (isset($cms)) {

		switch ($cms->CategoryID) {
			case 1:
				$avatar = env('CDN_URL') . "/public/images/thongbao.jpg";
				break;
			case 2:
				$avatar = env('CDN_URL') . "/public/images/thongbao.jpg";
				break;
			case 4:
				$avatar = env('CDN_URL') . "/public/images/thongbao.jpg";
				break;
			case 3:
				$avatar = env('CDN_URL') . "/public/images/thongbao.jpg";
				break;
		}
	}
	?>

	<meta property="og:url" content="<?php echo $actual_link; ?>" />
	<meta property="og:locale" content="vi_VN" />
	<meta property="og:type" content="article" />
	<meta property="og:title" content="<?php echo isset($title) ? $title : "Hệ thống quản lý Đào tạo - " . setting('app.school_name');  ?>" />
	<meta property="og:site_name" content="@yield('pageTitle') - {{ setting('app.school_name') }}" />
	<meta property='og:image' content='<?php echo $avatar ?>'>


	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL; ?>css/style_min.css?v=<?php echo filemtime(public_path('css/style_min.css')); ?>" />





	<script>
		var BASE_URL = "<?php echo BASE_URL; ?>";
		var DATA_URL = "<?php echo DATA_URL; ?>";
	</script>
	<?php echo $GLOBALS['head']['HEADER_JS'] ?>
	<?php require_once(VIEWS_COMMON_PATH . "Session.tpl"); ?>

</head>

<body>

	<style>
		.ntop-modern { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); font-size: 13px; }
		.ntop-modern .top-links a { color: rgba(255,255,255,0.85); text-decoration: none; padding: 8px 12px; display: inline-block; transition: all 0.2s; border-radius: 4px; }
		.ntop-modern .top-links a:hover { color: #fff; background: rgba(255,255,255,0.1); }
		.ntop-modern .top-links a i { margin-right: 4px; }
		.ntop-modern .top-right { display: flex; align-items: center; justify-content: flex-end; gap: 6px; padding: 4px 0; }
		.ntop-modern .top-right .dropdown-btn {
			background: rgba(255,255,255,0.12); color: #fff; border: 1px solid rgba(255,255,255,0.2);
			padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: 500;
			cursor: pointer; transition: all 0.2s; display: inline-block; text-decoration: none;
		}
		.ntop-modern .top-right .dropdown-btn:hover { background: rgba(255,255,255,0.22); border-color: rgba(255,255,255,0.4); }
		.ntop-modern .menu_hover > li > ul {
			background: #fff; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.15);
			border: 1px solid #e2e8f0; min-width: 260px; padding: 6px 0; z-index: 999;
		}
		.ntop-modern .menu_hover > li > ul li a {
			color: #334155 !important; padding: 8px 16px; font-size: 13px; display: block;
			transition: all 0.15s; text-decoration: none;
		}
		.ntop-modern .menu_hover > li > ul li a:hover { background: #f0f7ff; color: #1e40af !important; }
	</style>
	<div class="ntop-modern hidden-xs">
		<div class="container" style="padding:0px;">
			<div class="col-md-8 top-links" style="padding: 0;">
				<a href="/tin-tuc/"><i class="fa fa-newspaper-o"></i>Tin tức</a>
				<a href="/thong-bao/">Thông báo</a>
				<a href="https://vku.udn.vn/danh-ba">Danh bạ</a>
				<a href="https://vku.udn.vn/tai-nguyen">Biểu mẫu</a>
				<a href="https://lichtuan.vku.udn.vn/">Lịch tuần</a>
				<a href="https://vku.udn.vn/hinh-anh">Hình ảnh</a>
				<a href="https://mail.vku.udn.vn/">Email</a>
			</div>

			<div class="col-md-4 top-right">
				<ul class="menu_hover" style="margin:0; padding:0;">
					<li><a class="dropdown-btn">Đoàn thể</a>
						<ul style="right:10px">
							<li><a href="#">Đảng bộ</a></li>
							<li><a href="#">Công Đoàn</a></li>
							<li><a href="https://yu.vku.udn.vn">Đoàn Thanh niên</a></li>
						</ul>
					</li>
					<li><a class="dropdown-btn">Trung tâm</a>
						<ul style="left:10px">
							<li><a href="https://vku.udn.vn/trungtam/hltt">TT Học liệu &amp; Truyền thông</a></li>
							<li><a href="https://flic.vku.udn.vn">TT Ngoại ngữ Tin học</a></li>
							<li><a href="https://vku.udn.vn/trungtam/ttqtcntt">TT Quản trị &amp; Phát triển CNTT</a></li>
							<li><a href="http://kytucxa.vku.udn.vn">Tổ QL Ký túc xá</a></li>
						</ul>
					</li>
					<li><a class="dropdown-btn">Phòng</a>
						<ul style="left:-20px">
							<li><a href="https://vku.udn.vn/phong/tchc/">Phòng Tổ chức - Hành chính</a></li>
							<li><a href="{{ setting('app.url') }}">Phòng Đào tạo</a></li>
							<li><a href="https://ctsv.vku.udn.vn">Phòng Công tác sinh viên</a></li>
							<li><a href="https://stic.vku.udn.vn">Phòng QL Khoa học &amp; HTQT</a></li>
							<li><a href="https://ktdbcl.vku.udn.vn/">Phòng Khảo thí &amp; ĐBCLGD</a></li>
							<li><a href="https://vku.udn.vn/phong/thanhtraphapche/">Phòng Thanh tra - Pháp chế</a></li>
							<li><a href="https://vku.udn.vn/phong/csvc/">Phòng Cơ sở vật chất</a></li>
							<li><a href="https://vku.udn.vn/phong/khtc/">Phòng Kế hoạch - Tài chính</a></li>
						</ul>
					</li>
					<li><a class="dropdown-btn">Khoa</a>
						<ul style="left:-40px">
							<li><a href="https://cs.vku.udn.vn">Khoa Khoa học máy tính</a></li>
							<li><a href="https://ce.vku.udn.vn">Khoa Kỹ thuật MT &amp; Điện tử</a></li>
							<li><a href="https://de.vku.udn.vn">Khoa Kinh tế số &amp; TMĐT</a></li>
							<li><a href="https://vku.udn.vn/to/cb/">Tổ cơ bản</a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</div>
	<div class="banner">


		<div class="container visible-lg visible-md">
			<div class="row" style="margin-bottom:5px; margin-top:5px">
				<div class="col-md-7">
					<a href="{{ setting('app.url') }}"><img title="{{ setting('app.name') }}" alt="{{ setting('app.name') }}" style="height: 100px; width: auto;" src="{{ setting('app.logo_url', asset('images/logo_2021.png')) }}" /></a>
				</div>
				<div class="col-md-5">

					<div style="text-align:right">
						<?php
						if (Session::get('lang') == "en") {
						?>
							<a style="text-decoration:none" href="#" title="Tiếng Việt"><img style="margin-top:-2px" src="<?php echo BASE_URL; ?>images/vn.png" alt=""> Vietnamese</a>
						<?php
						} else {
						?>
							<a style="text-decoration:none" href="#" title="English"><img style="margin-top:-2px" src="<?php echo BASE_URL; ?>images/english.png" alt=""> English</a>
						<?php
						}
						?>

					</div>
				</div>
			</div>
			<!--<div class="logo_bottom"></div>-->
		</div>
		<div class="container visible-sm visible-xs">
			<a href="<?php echo BASE_URL; ?>" title="VKU">
				<img title="{{ setting('app.name') }}" alt="{{ setting('app.name') }}" style="width: 100%" src='{{ setting('app.logo_mobile_url') }}' />
			</a>
		</div>
	</div>



	<nav id="top-navigator" class="navbar navbar-default " role="navigation">
		<div class="container" style="padding-left:0px;">
			<div class="navbar-header">

				<div class="hidden-lg hidden-md" style="position:absolute; top:15px; left:20px; width:100%;">
					<?php if (Session::get('lang') == "en") { ?>
						<a href="#" title="Tiếng Việt"><img style="margin-top:-2px;" src="<?php echo BASE_URL; ?>images/vn.png" alt=""> Tiếng Việt</a>
				</div>
			<?php } else { ?>
				<a href="#" title="English"><img style="margin-top:-2px;" src="<?php echo BASE_URL; ?>images/english.png" alt=""> English</a>
			</div>
		<?php } ?>
		</div>
		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>

		<div class="collapse navbar-collapse" id="myNavbar">
			<ul class="nav navbar-nav">

				<?php require_once(VIEWS_COMMON_PATH . "header_navi.tpl"); ?>
				<li class="lsearch">
					<form action="https://www.google.com/search" method="get" id="search" name="frmsearch">
						<fieldset class="form-search">
							<div class="input">
								<span>
									<span class="searchInputContainer" style="width: 85%" data-moreresults="Xem thêm" data-noresult="Không tìm thấy kết quả">
										<input type="text" maxlength="255" size="20" name="query" id="search" class="txt-search" autocomplete="off" placeholder="<?php echo lang("Tìm kiếm...", "Search..."); ?>" style="width:90%;">
										<a style="display: inline !important; right: 0px !important"></a>
									</span>
									<input type="hidden" name="sitesearch" value="<?php echo BASE_URL; ?>" />
									<input type="hidden" name="domains" value="<?php echo BASE_URL; ?>" />
									<a class="btn-search" href="#"><?php echo lang("Tìm kiếm thông tin", "Search"); ?></a>
								</span>
							</div>
						</fieldset>
					</form>
				</li>
			</ul>




		</div>

		<!-- MOBILE -->

		</div>
	</nav>

	<!--<div style="height: 12px;"></div>-->
	<div class="container body-content">
		<br />
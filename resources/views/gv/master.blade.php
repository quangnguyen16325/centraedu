<?php if (session()->get('is_center_gv')) { header('Location: /gv/center'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <?php 
      $assetBase = (env('CDN_URL') ?: '') . (env('APP_ENV') === 'local' ? '' : '/public');
    ?>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@hasSection('title')@yield('title') - @endif{{ setting('app.school_name', 'Hệ thống quản lý đào tạo - Trường Đại học CNTT&TT Việt - Hàn') }}</title>
	<meta http-equiv="refresh" content="1200">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">   
    <!-- Bootstrap -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/v4-shims.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo $assetBase;?>/vendor/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?php echo $assetBase;?>/vendor/iCheck/skins/flat/green.css" rel="stylesheet">

    <!-- bootstrap-progressbar -->
    <link href="<?php echo $assetBase;?>/vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="<?php echo $assetBase;?>/vendor/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="<?php echo $assetBase;?>/vendor/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="<?php echo $assetBase;?>/vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $assetBase;?>/vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $assetBase;?>/vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $assetBase;?>/vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $assetBase;?>/vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">
	
<!--
<style>

.nav_menu {
background: hsla(0,0%,100%,0.05) !important;
}


.img-circle.profile_img {max-height:100px}
.nav-md .container.body .right_col {
    min-height: 910px;
    background-size: 1920px auto;
    background-repeat: repeat;
    background-image: url(https://zmp3-static.zadn.vn/skins/zmp3-v6.1/images/theme-background/new-year-bg-dark-2.png);
    height: calc(100vh - 90px);
}

body{
background: #731717 !important;
color: #FFF !important;
}


footer {
    background: inherit !important;
	padding : 0px !important;
}

.x_panel {
    background: inherit !important;
    border: none;
}

.left_col{
    height: calc(100%) !important;
    
    position: relative;
    z-index: 100;
    
    background-color: hsla(0,0%,100%,0.05) !important;
    
}


.nav.navbar-nav>li>a {
    color: #fdfdfd !important;
    background: rgb(255 255 255 / 80%) !important;
}


.alert-success {
    color: #a94442 !important;
    background-color: #e7e7e7 !important;
    border-color: #d6e9c6 !important;
}


.table-striped>tbody>tr:nth-of-type(odd) {
    background-color: rgb(169 68 66 / 90%) !important;
}


.table-striped>tbody>tr:nth-of-type(even) {
    background-color: rgb(167 121 120 / 40%) !important;
}


table.jambo_table thead {
    background: #555 !important;
    color: #ECF0F1 !important;
}


.btn-primary:hover {
    color: #fff !important;
    background-color: #a94442 !important;
    border-color: rgb(0 0 0 / 50%) !important;
}


.btn-primary {
    color: #fff !important;
    background-color: #a94442 !important;
    border-color: rgb(0 0 0 / 8%)  !important;
}

.btn-success {
    color: #fff !important;
    background-color: #555  !important;
    border-color: rgb(255 255 255 / 15%)  !important;
}

.btn {
    color: #a94442;
}
.alert h2 a, .round {
	color: #a94442 !important;
}

.profile_details .profile_view {
	background: #333 !important;
}

.profile_details .profile_view .list-unstyled {
	color: #000;
}

.nav.side-menu>li.active>a {
   background: rgb(119 119 119 / 70%) !important;
	
}
.dropdown-menu>li>a {color: #000  !important}
a {
    color: #fcfcfd  !important;
}
</style>
-->
    <!-- jquery -->
    <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <!-- Custom Theme Style -->
	
	<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="<?php echo $assetBase;?>/gv/build/css/custom.min.css" rel="stylesheet">
    {!! App\Controller\Admin\AutoController::canhbaodiem() !!}
      <!-- Modern UI Overlay -->
    <link href="/css/modern-overlay.css" rel="stylesheet">
      <!-- <meta name="csrf-token" content="{{ csrf_token() }}" /> -->
  </head>

  <body class="nav-md">
<style>
  <?php $sidebarColor = setting('app.sidebar_color', ''); if($sidebarColor): ?>
  .left_col, .nav_title { background-color: <?php echo htmlspecialchars($sidebarColor); ?> !important; }
  .left_col .menu_section h3, .left_col .profile_info span, .left_col .profile_info h2, .left_col .profile_info a { color: rgba(255,255,255,0.85) !important; }
  .nav.side-menu > li > a { color: rgba(255,255,255,0.8) !important; }
  .nav.side-menu > li.active > a, .nav.side-menu > li > a:hover { background: rgba(0,0,0,0.15) !important; color: #fff !important; }
  .site_title { color: #fff !important; }
  <?php endif; ?>

/* === Global Modal Polish === */
.modal-backdrop { background: rgba(15,23,42,0.6) !important; }
.modal-backdrop.in { opacity: 1 !important; }
.modal.fade .modal-dialog { transform: scale(0.95) translateY(-20px); transition: transform 0.25s ease, opacity 0.25s ease; }
.modal.in .modal-dialog { transform: scale(1) translateY(0); }

.modal-content {
  border-radius: 16px !important;
  border: none !important;
  box-shadow: 0 25px 60px rgba(0,0,0,0.2), 0 0 0 1px rgba(255,255,255,0.05) !important;
  overflow: hidden !important;
  font-family: 'Inter', -apple-system, sans-serif !important;
}
.modal-header {
  background: #f8fafc !important;
  border-bottom: 1px solid #e2e8f0 !important;
  padding: 16px 24px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
}
.modal-header .modal-title,
.modal-header h4,
.modal-header h5 {
  font-size: 16px !important;
  font-weight: 600 !important;
  color: #1e293b !important;
  margin: 0 !important;
}
.modal-header .close {
  font-size: 22px !important;
  opacity: 0.4 !important;
  color: #64748b !important;
  text-shadow: none !important;
  margin: 0 !important;
  padding: 0 !important;
  width: 32px;
  height: 32px;
  line-height: 32px;
  border-radius: 8px;
  transition: all .15s;
}
.modal-header .close:hover {
  opacity: 1 !important;
  background: #f1f5f9;
}
.modal-body {
  padding: 24px !important;
  font-size: 13px !important;
  color: #334155 !important;
  line-height: 1.6 !important;
}
.modal-body .alert {
  border-radius: 12px !important;
  border: none !important;
  padding: 16px 20px !important;
  font-size: 13px !important;
  line-height: 1.7 !important;
}
.modal-body .alert-success {
  background: linear-gradient(135deg, #ecfdf5, #d1fae5) !important;
  color: #065f46 !important;
}
.modal-body .alert b { font-weight: 600 !important; }
.modal-body .btn-warning {
  background: linear-gradient(135deg, #f59e0b, #d97706) !important;
  border: none !important;
  color: #fff !important;
  border-radius: 8px !important;
  padding: 8px 16px !important;
  font-size: 12px !important;
  font-weight: 500 !important;
  font-family: 'Inter', sans-serif !important;
}
.modal-body textarea.form-control {
  border-radius: 10px !important;
  border: 1.5px solid #e2e8f0 !important;
  font-size: 13px !important;
  padding: 12px !important;
  resize: vertical !important;
  font-family: 'Inter', monospace !important;
}
.modal-body textarea.form-control:focus {
  border-color: #2563eb !important;
  box-shadow: 0 0 0 3px rgba(37,99,235,0.1) !important;
}
.modal-footer {
  background: #f8fafc !important;
  border-top: 1px solid #e2e8f0 !important;
  padding: 14px 24px !important;
  display: flex !important;
  justify-content: flex-end !important;
  gap: 8px !important;
}
.modal-footer .btn {
  border-radius: 8px !important;
  font-size: 13px !important;
  font-weight: 500 !important;
  padding: 8px 18px !important;
  font-family: 'Inter', sans-serif !important;
  border: none !important;
}
.modal-footer .btn-primary { background: linear-gradient(135deg, #3b82f6, #2563eb) !important; color: #fff !important; }
.modal-footer .btn-success { background: linear-gradient(135deg, #10b981, #059669) !important; color: #fff !important; }
.modal-footer .btn-secondary,
.modal-footer .btn-default {
  background: #f1f5f9 !important;
  color: #475569 !important;
  border: 1px solid #e2e8f0 !important;
}
.modal-footer .btn-secondary:hover,
.modal-footer .btn-default:hover { background: #e2e8f0 !important; }
@media (min-width: 768px) {
  .modal-dialog { width: 750px !important; max-width: 95vw !important; }
}
@media (min-width: 992px) {
  .modal-dialog { width: 850px !important; }
}
/* === End Modal Polish === */
</style>
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col" style="height: calc(100%);">
          <div class="left_col scroll-view">
            <div class="clearfix"></div>
<?php
				use App\Entity\Giangvien;
				$email = session()->get('email');
				if ($email != null){
					$cache_giangvien = json_decode(\App\Helpers\CacheHelper::getRaw('config/giangvien2.json'));
					$ttGv = null;
					if ($cache_giangvien && count($cache_giangvien) > 0){
						foreach ($cache_giangvien as $gv){
						if ($gv->email == $email){
							$ttGv = $gv;
							break;
						}
					}
					}
					if ($ttGv == null){
						
						?>
					<meta http-equiv="refresh" content="2;url=/gv/" />
					<script>
						function redirect()
						{
							setTimeout(function(){window.location='/gv/'},2000);//5 secs
						}

						window.onload=redirect;
						</script>
					<?php
					die();
					} ?>
					
            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">
                 <?php
					// Get avatar from DB
					$_gvAvatar = \DB::table('table_giangvien')->where('id', $ttGv->id)->select('avatar_url', 'hodem')->first();
					$_avatarSrc = '';
					if ($_gvAvatar && !empty($_gvAvatar->avatar_url)) {
						$_avatarSrc = $_gvAvatar->avatar_url;
					} else {
						// Gender-based placeholder: Vietnamese female names often start with Thị
						$_isFemale = $_gvAvatar && (str_contains(mb_strtolower($_gvAvatar->hodem), 'thị') || str_contains(mb_strtolower($_gvAvatar->hodem), 'thi'));
						$_avatarSrc = $_isFemale ? '/images/avatar_female.png' : '/images/avatar_male.png';
					}
					$_fallbackAvatar = (str_contains(mb_strtolower($ttGv->hodem ?? ''), 'thị') || str_contains(mb_strtolower($ttGv->hodem ?? ''), 'thi')) ? '/images/avatar_female.png' : '/images/avatar_male.png';
				 ?>
				 <img src="<?php echo $_avatarSrc; ?>" onerror="this.onerror=null;this.src='<?php echo $_fallbackAvatar; ?>'" class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Xin chào,</span>
				
				<?php
					if ($ttGv == null){
						Auth::logout();
						session()->flush();
						session()->regenerate();
						?>
						<meta http-equiv="refresh" content="2;url=/gv/" />
						<script>
						function redirect()
						{
							setTimeout(function(){window.location='/gv/'},2000);//5 secs
						}

						window.onload=redirect;
						</script>
						<?php
						die();
					}
				}else{
					
				}
				?>
                <h2>{!! $ttGv->chucdanh !!}, {!! $ttGv->hodem !!} {!! $ttGv->ten  !!}</h2>
              </div>
            </div>
            <br />
            
            <div id="sidebar-menu" class="menu_section main_menu_side hidden-print main_menu">
              <div class="menu_section ">
			  <?php
					$namhoc = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh.json'));
					$tuanbatdau = $namhoc->batdaunamhoc;
					$ngaybatdau = strtotime($tuanbatdau);
					$khoangcach = time() - $ngaybatdau + 60*60*7;
					$tuanhientai_ = ceil(($khoangcach / (60 * 60 * 24)) / 7);
			  ?>
                <h3>TUẦN <?php echo $tuanhientai_;?> (<?php echo $namhoc->nambatdau." ".$namhoc->namketthuc;?>)</h3>
				 
				<?php
				if ($ttGv->phutrach != ""){
					session()->put('emailphutrach', $ttGv->phutrach);
				?>
				<center>
					 <br/>
				   <b class="h3_qlkhoa" style="cursor:pointer;">Vai Quản lý</b> | 
				   <b class="h3_canhan" style="cursor:pointer;">Vai Giảng viên</b>
				   </center>
			   </div>
			   <script>
					$( document ).ready(function() {
						if (localStorage.getItem('click') == 2){
							$(".h3_qlkhoa").css("text-decoration", "underline");	
							$(".h3_canhan").css("color", "#EEE");	
							$(".qlkhoa").hide();
						}else{
							$(".h3_canhan").css("text-decoration", "underline");	
							$(".h3_qlkhoa").css("color", "#EEE");	
							$(".canhan").hide();
						}
						$(".h3_qlkhoa").click(function(){
							localStorage.setItem('click', 1); 
							$(".canhan").hide();	
							$(".qlkhoa").show();	
							$(".h3_canhan").css("text-decoration", "underline");	
							$(".h3_qlkhoa").css("color", "#EEE");		
							$(".h3_qlkhoa").css("text-decoration", "inherit");	
							$(".h3_canhan").css("color", "inherit");			
						});
						
						$(".h3_canhan").click(function(){
							localStorage.setItem('click', 2); 
							$(".canhan").show();	
							$(".qlkhoa").hide();
							
							$(".h3_qlkhoa").css("text-decoration", "underline");	
							$(".h3_canhan").css("color", "#EEE");	
							$(".h3_canhan").css("text-decoration", "inherit");	
							$(".h3_qlkhoa").css("color", "inherit");						
						});
					});
			   </script>
			  
			    <div class="qlkhoa menu_section">
					<ul class=" nav side-menu">
					<li><a><i class="fa fa-users"></i>Thời khóa biểu<span class="fa fa-chevron-down"></span></a>
						<ul class="nav child_menu">
						<li><a href="<?php echo route('ad.getTKBGV'); ?>">Thời khóa biểu của GV</a></li>
						<li><a href="<?php echo route('ad.getTKBGVCN'); ?>">Lịch sinh hoạt chủ nhiệm</a></li>
						<li><a href="<?php echo route('ad.getTKBSeminar'); ?>">Lịch đăng ký senimar</a></li>
						<li><a href="<?php echo route('ad.getTimNgayTrong'); ?>">Tìm TKB trống</a></li>
						</ul>
					</li>
					<li><a><i class="fa fa-home"></i> Điểm danh<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
					
                      <li><a href="<?php echo route('ad.getDSLopHPDiemdanh'); ?>">Quản lý điểm danh</a></li>
					  <li><a href="<?php echo route('ad.getDSSVVangHomNay'); ?>">Thống kê SV vắng hôm nay</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVang'); ?>">Thống kê SV vắng</a></li>
                      <li><a href="<?php echo route('ad.getThongKeGiangDay'); ?>">Thống kê tiến độ giảng day</a></li>
                      <li><a href="<?php echo route('ad.getThongKeBaoNghi'); ?>">Thống kê nghỉ bù</a></li>
                    </ul>
                  </li>
					<li><a href="<?php echo route('ad.getDSLopHP'); ?>"><i class="fa fa-users"></i>Quản lý lớp HP</a></li>
					<li><a><i class="fa fa-users"></i>Quản lý Đồ án<span class="fa fa-chevron-down"></span></a>
						<ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDoAn'); ?>">Danh sách đồ án</a></li>
                      <li><a href="<?php echo route('ad.taidecuongdoan'); ?>">Danh sách đề cương chi tiết</a></li>
                      <li><a href="/danh-sach-khong-cho-bao-ve/32">Danh sách không được bảo vệ</a></li>
					  <li><a href="/danh-sach-cho-bao-ve/98">Danh sách cho bảo vệ</a></li>
                      
                      <li><a href="<?php echo route('ad.getDSDotBaoVe'); ?>">Danh sách hội đồng</a></li>
						</ul>
					</li>
					<li><a href="#"><i class="fa fa-table"></i> Học vụ<span class="fa fa-chevron-down"></span></a>
					   <ul class="nav child_menu">
						
							<li><a href="<?php echo route('ad.getlopSH'); ?>">Học vụ theo lớp</a></li>
							<li><a href="<?php echo route('ad.ketquahocvu'); ?>">Kết quả học vụ</a></li>						  
						</ul>
					  </li>
					  
					   <li><a><i class="fa fa-table"></i> Thống kê <span class="fa fa-chevron-down"></span></a>
						<ul class="nav child_menu">
						  <li><a href="#">Giảng viên chưa nộp điểm</a></li>           
						  <li><a href="/admincp/khao-sat/thongKeLopHocPhan">Khảo sát lớp học phần</a></li>           
						  <li><a href="/admincp/khao-sat/khao-sat-hoc-phan">Khảo sát sự cần thiết của học phần</a></li>           
						</ul>
					  </li>
					  
					  <li><a ><i class="fa fa-users"></i>Công tác GVCN <span class="fa fa-chevron-down"></span></a>
							<ul class="nav child_menu">
								  <li><a href="<?php echo route('ad.getGVCN'); ?>?all=true" ><i class="fa fa-user"></i>Danh sách lớp sinh hoạt</a></li>
								  <li><a href="<?php echo route('ctsv.diemrenluyen-excel'); ?>?all=true" ><i class="fa fa-user"></i>Xét điểm rèn luyện</a></li>
								  <li><a href="/ctsv/hop-lop/danh-sach" ><i class="fa fa-user"></i>Thống kê họp lớp</a></li>
								  <li><a href="#" ><i class="fa fa-user"></i>Thống kê GV xác nhận đăng ký khối lượng</a></li>
							
							</ul>
						  </li>
					</ul>
				</div>
				<div class="canhan menu_section">
				
			    <?php } ?> 
			 
                <ul class=" nav side-menu">
                  
				  
				  
				  <li><a><i class="fa fa-user"></i>Hồ sơ cán bộ <span class="fa fa-chevron-down"></span></a>
				    <ul class="nav child_menu">
                  <li><a href="<?php echo route('canbo.viewcanbo', $ttGv->id); ?>" ><i class="fa fa-users"></i>Thông tin cơ bản</a></li>
                  <li><a target="_blank" href="http://hrm.udn.vn" ><i class="fa fa-user-plus"></i>Cập nhật lý lịch cán bộ</a></li>
				  <li><a target="_blank" href="http://scv.udn.vn/login" ><i class="fa fa-user-md"></i>Quản lý lý lịch khoa học</a></li>
                  <li><a target="_blank" href="http://nckh.udn.vn" ><i class="fa fa-users"></i>Quản lý giờ khoa học</a></li>
                  <li><a href="<?php echo route('canbo.getLienhe'); ?>" ><i class="fa fa-users"></i>Danh bạ Giảng viên</a></li>
                  <li><a href="#"><i class="fa fa-phone"></i>Danh bạ sinh viên</a></li>
				  </ul>
				  </li>
				  
				  
				  <li><a ><i class="fa fa-users"></i>Giáo viên chủ nhiệm <span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
						  <li><a href="<?php echo route('gvcn.getGVCN'); ?>" ><i class="fa fa-user"></i>Quản lý Lớp sinh hoạt</a></li>
						  <li><a href="<?php echo route('gvcn.getHopLop'); ?>" ><i class="fa fa-user"></i>Quản lý họp lớp</a></li>
						  <!--<li><a href="<?php echo route('gvcn.getGVCNNoHP'); ?>" ><i class="fa fa-exclamation-triangle"></i>Danh sách nợ học phí</a></li>-->
						  <li><a href="<?php echo route('gvcn.getlopSH'); ?>" ><i class="fa fa-flag"></i>Kết quả xét học vụ</a></li>
						  <li><a href="/chunhiem/diem-ren-luyen" ><i class="fa fa-flag"></i>Xét điểm rèn luyện</a></li>
						  <li><a href="/chunhiem/duyet-khoi-luong-hoc-tap" ><i class="fa fa-balance-scale"></i>Duyệt khối lượng học tập</a></li>
					</ul>
				  </li>
				    <li><a href="#" ><i class="fa fa-calendar"></i>Thời khóa biểu <span class="fa fa-chevron-down"></span></a>
				  <ul class="nav child_menu">
					 
                  <li><a href="<?php echo route('gv.getTKB'); ?>" ><i class="fa fa-clock-o"></i>Lịch theo tuần</a>
                  <li><a href="<?php echo route('gv.getTKBFull'); ?>" ><i class="fa fa-calendar-o"></i>Thời khóa biểu</a>
                  <li><a href="<?php echo route('gv.getTKBToanKhoa'); ?>" ><i class="fa fa-calendar-plus-o"></i>Toàn khóa</a>
				  
				  
				  </ul>
				  
                  </li>
                  <li><a><i class="fa fa-table"></i> Lớp học phần <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
					  <li><a href="<?php echo route('gv.getLophocphan'); ?>" >Danh sách lớp học phần</a></li>
                      <li><a href="<?php echo route('gv.getLophocphanDD'); ?>">Quản lý điểm danh</a></li>
                      <li><a href="<?php echo route('gv.getDSLHP'); ?>">Quản lý điểm</a></li>
					  <li><a href="https://elearning.vku.udn.vn/my/" >Quản lý elearning</a></li>
                    </ul>
                  </li>

				  <li><a><i class="fa fa-certificate"></i>Lớp đồ án <span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
					 <li><a href="<?php echo route('gv.getThongDoAn'); ?>" >Danh sách lớp đồ án</a></li>
					  <li><a href="<?php echo route('gv.getDSLopHPDoAnVaoDiem'); ?>">Nhập điểm hướng dẫn</a></li>
                      <li><a href="<?php echo route('gv.getDSDotBaoVe'); ?>">Hội đồng, phản biện</a></li>
                    </ul>
					</li>
                  
                  <li><a href="#" ><i class="fa fa-calendar"></i>Báo nghỉ - dạy bù <span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
					 
					 <li><a href="<?php echo route('gv.getDSBN'); ?>" >Báo nghỉ dạy</a></li>
                      <li><a href="<?php echo route('gv.getThongKeTheoDoiDon'); ?>">Nộp đơn báo nghỉ</a></li>
                      <li><a href="<?php echo route('gv.getDayBu'); ?>">Đăng ký dạy bù</a></li>
                      
                    </ul>
				</li>
				<li><a href="/gv/thongKeLopHocPhan" ><i class="fa fa-comment"></i>Kết quả khảo sát LHP</a></li>
				<li><a href="/gv/thong-ke-gio-giang" ><i class="fa fa-bar-chart-o"></i>Thống kê giờ giảng</a></li>
				
				<?php
				if ($email == "natuan@vku.udn.vn"){
					?>
                  <li><a href="#" ><i class="fa fa-book"></i>Nghiên cứu khoa học <span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
					 
					 <li><a href="/gv/nckh/nghien-cuu-khoa-hoc" >Hoạt động NCKH</a></li>
                      <li><a href="/gv/nckh/thong-ke-nghien-cuu-khoa-hoc-cua-toi">Thống kê NCKH</a></li>
                      
                    </ul>
				</li>
				<?php } ?>
                  <?php
				  /*
                  <li><a><i class="fa fa-edit"></i> Forms <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="form.html">General Form</a></li>
                      <li><a href="form_advanced.html">Advanced Components</a></li>
                      <li><a href="form_validation.html">Form Validation</a></li>
                      <li><a href="form_wizards.html">Form Wizard</a></li>
                      <li><a href="form_upload.html">Form Upload</a></li>
                      <li><a href="form_buttons.html">Form Buttons</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-desktop"></i> UI Elements <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="general_elements.html">General Elements</a></li>
                      <li><a href="media_gallery.html">Media Gallery</a></li>
                      <li><a href="typography.html">Typography</a></li>
                      <li><a href="icons.html">Icons</a></li>
                      <li><a href="glyphicons.html">Glyphicons</a></li>
                      <li><a href="widgets.html">Widgets</a></li>
                      <li><a href="invoice.html">Invoice</a></li>
                      <li><a href="inbox.html">Inbox</a></li>
                      <li><a href="calendar.html">Calendar</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-table"></i> Tables <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="tables.html">Tables</a></li>
                      <li><a href="tables_dynamic.html">Table Dynamic</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-bar-chart-o"></i> Data Presentation <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="chartjs.html">Chart JS</a></li>
                      <li><a href="chartjs2.html">Chart JS2</a></li>
                      <li><a href="morisjs.html">Moris JS</a></li>
                      <li><a href="echarts.html">ECharts</a></li>
                      <li><a href="other_charts.html">Other Charts</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-clone"></i>Layouts <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="fixed_sidebar.html">Fixed Sidebar</a></li>
                      <li><a href="fixed_footer.html">Fixed Footer</a></li>
                    </ul>
                  </li>
                  */
				  ?>
                </ul>
              </div>
              <!--
              <div class="menu_section">
                <h3>Live On</h3>
                <ul class="nav side-menu">
                  <li><a><i class="fa fa-bug"></i> Additional Pages <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="e_commerce.html">E-commerce</a></li>
                      <li><a href="projects.html">Projects</a></li>
                      <li><a href="project_detail.html">Project Detail</a></li>
                      <li><a href="contacts.html">Contacts</a></li>
                      <li><a href="profile.html">Profile</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-windows"></i> Extras <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="page_403.html">403 Error</a></li>
                      <li><a href="page_404.html">404 Error</a></li>
                      <li><a href="page_500.html">500 Error</a></li>
                      <li><a href="plain_page.html">Plain Page</a></li>
                      <li><a href="login.html">Login Page</a></li>
                      <li><a href="pricing_tables.html">Pricing Tables</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-sitemap"></i> Multilevel Menu <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="#level1_1">Level One</a>
                        <li><a>Level One<span class="fa fa-chevron-down"></span></a>
                          <ul class="nav child_menu">
                            <li class="sub_menu"><a href="level2.html">Level Two</a>
                            </li>
                            <li><a href="#level2_1">Level Two</a>
                            </li>
                            <li><a href="#level2_2">Level Two</a>
                            </li>
                          </ul>
                        </li>
                        <li><a href="#level1_2">Level One</a>
                        </li>
                    </ul>
                  </li>
                  <li><a href="javascript:void(0)"><i class="fa fa-laptop"></i> Landing Page <span class="label label-success pull-right">Coming Soon</span></a></li>
                </ul>
              </div>
              -->
            </div>
            <!-- /sidebar menu -->

            <div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="H&#7891; s&#417; c&#225;n b&#7897;" href="<?php echo route('canbo.viewcanbo', $ttGv->id); ?>">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="To&#224;n m&#224;n h&#236;nh" href="javascript:void(0)" onclick="var e=document.documentElement;e.requestFullscreen?e.requestFullscreen():e.webkitRequestFullscreen?e.webkitRequestFullscreen():e.msRequestFullscreen&&e.msRequestFullscreen()">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" href="<?php echo route('canbo.viewcanbo', $ttGv->id); ?>" title="Th&#244;ng tin GV">
                <span class="glyphicon glyphicon-user" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="&#272;&#259;ng xu&#7845;t" href="/gv/logout">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a>
            </div>
           
            <!-- /menu footer buttons -->
          </div>
        </div>

	
		
        <!-- top navigation -->
        <div class="top_nav">
          <div class="nav_menu">
            <nav>

              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>

              <ul class="nav navbar-nav navbar-right">
                 <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo $_avatarSrc ?? '/images/avatar_male.png'; ?>" onerror="this.onerror=null;this.src='<?php echo $_fallbackAvatar ?? '/images/avatar_male.png'; ?>'" alt="">{!! $ttGv->hodem !!} {!! $ttGv->ten  !!}
                     
                  </a>
                  
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                    
                  
                    <li><a href="/gv/logout"><i class="fa fa-sign-out pull-right"></i> Đăng xuất</a></li>
                  </ul>
                  
                </li>
				<li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    {{ $currentAcademicYearLabel }}
                    <span class=" fa fa-angle-down"></span> 
                  </a>
                  
                   <ul class="dropdown-menu dropdown-usermenu pull-right" onclick="event.stopPropagation()" style="min-width: 420px;">
                  <li>
				  <?php
				  $array = array();
				  ?>
						<div class="row"style="padding-top:10px;">
							<div class="col-xs-2 col-md-1">&nbsp;</div>
							<div class="col-xs-4">
								<div class="form-group">
									<label for="hocky" class="control-label">Học kỳ:</label>
									<select name="hocky" id="hocky" class="form-control">
										  <?php
											$hk1 = "";
											$hk2 = "";
											$hk3 = "";
										  ?>
										  @if ($nh_hienhanh2->hocky==1)
										  @php
											  $hk1 = "selected";
										  @endphp
										  @elseif ($nh_hienhanh2->hocky==2)
										  @php
											  $hk2 = "selected";
										  @endphp
										  @elseif ($nh_hienhanh2->hocky==3)
										  @php
											  $hk3 = "selected";
										  @endphp
										  @endif
											  <option  {{$hk1}} value="1">Học kỳ 1</option>
											  <option  {{$hk2}} value="2">Học kỳ 2</option>
											  <option  {{$hk3}} value="3">Học kỳ hè</option>
									</select>
								</div>
							</div>
							<div class="col-xs-4">
								<div class="form-group">
									<label for="namhoc" class="control-label">Năm học:</label>
									<select class="namhoc form-control col-md-5" id="namhoc">
									 @if ($allnamhoc && count($allnamhoc) > 0)
										 @foreach ($allnamhoc as $item)
									<?php
									
									if (!in_array($item->id, $array)) $array[] = $item->id;
									else continue;
									$namhientai = "";
									?>
									@if ($nh_hienhanh2->id==$item->id)
									@php
										$namhientai = "selected";
									@endphp
									@else
									  $namhientai = "";
									@endif
									<option {{$namhientai}} value="{!! $item->id !!}">
									  {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
									</option>
								  @endforeach
									 @endif
								  </select>
								</div>
							</div>
							
							<div class="col-xs-2 col-md-3 nopadding-left">
								<label class="control-label"></label>
								<div class="form-control-static">
									<script>
									function changehocky(){
										namhoc = $('#namhoc').val();
										hocky = $('#hocky').val();
										window.location.assign("/gv/doi-hoc-ky?namhoc="+namhoc+"&hocky="+hocky);
									}
									</script>
									<button type="button" class="btn btn-primary" onclick="changehocky()">OK</button>
								</div>
							</div>
						</div>
					</li>
                  </ul>
                </li>
              </ul>
            </nav>
          </div>
        </div>
        
          <!-- top tiles -->
        <div class="right_col" role="main">
          <div class="">
           
            <div class="row">
            @yield('content')
            </div>
          </div>
        </div>


        <!-- /page content -->

        <!-- footer content -->
        <footer>
          <div class="pull-right">
            ©Bản quyền thuộc về <a href="//daotao.vku.udn.vn">Phòng Đào tạo - Trường ĐH CNTT&TT Việt - Hàn</a>, Đại học Đà Nẵng
          </div>
          <div class="clearfix"></div>
        </footer>

        <!-- /footer content -->
      </div>
    </div>
<?php
	  if (Session::get("flash_message") != ""){
		  ?>
		  <div class="modal hide fade" id="alert" style="wid">
		  
		  <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
	  
			  <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Thông báo</h4>
        </div>
			  <div class="modal-body">
				 <div class="alert alert-success">
    <?php echo Session::get("flash_message");?></div>
			  </div>
			</div>
</div>
</div>	 
		  <script type="text/javascript">
			$(window).on('load',function(){
				$('#alert').modal('show');
				$('#alert').attr('class', 'modal show fade in')
			});
			
			$( document ).ready(function() {
				$( ".close" ).click(function() {
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				  $( ".modal-open" ).removeClass("modal-open");
				});
				$( "#alert" ).click(function() {
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				  $( ".modal-open" ).removeClass("modal-open");
				});
			});
			
		</script>
	<?php
		Session::put("flash_message", null);
	  }
	  ?>
    <!-- jQuery -->
    <script src="<?php echo $assetBase;?>/vendor/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="<?php echo $assetBase;?>/vendor/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo $assetBase;?>/vendor/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="<?php echo $assetBase;?>/vendor/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="<?php echo $assetBase;?>/vendor/Chart.js/dist/Chart.min.js"></script>
    <!-- gauge.js -->
    <script src="<?php echo $assetBase;?>/vendor/gauge.js/dist/gauge.min.js"></script>
    <!-- bootstrap-progressbar -->
    <script src="<?php echo $assetBase;?>/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <!-- iCheck -->
    <script src="<?php echo $assetBase;?>/vendor/iCheck/icheck.min.js"></script>
    <!-- Skycons -->
    <script src="<?php echo $assetBase;?>/vendor/skycons/skycons.js"></script>
    <!-- Flot -->
    <script src="<?php echo $assetBase;?>/vendor/Flot/jquery.flot.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/Flot/jquery.flot.pie.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/Flot/jquery.flot.time.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/Flot/jquery.flot.stack.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="<?php echo $assetBase;?>/vendor/flot.orderbars/js/jquery.flot.orderBars.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/flot-spline/js/jquery.flot.spline.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/flot.curvedlines/curvedLines.js"></script>
    <!-- DateJS -->
    <script src="<?php echo $assetBase;?>/vendor/DateJS/build/date.js"></script>
    <!-- JQVMap -->
    <script src="<?php echo $assetBase;?>/vendor/jqvmap/dist/jquery.vmap.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="<?php echo $assetBase;?>/vendor/moment/min/moment.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- Datatables -->
    <script src="<?php echo $assetBase;?>/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/jszip/dist/jszip.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/pdfmake/build/pdfmake.min.js"></script>
    <script src="<?php echo $assetBase;?>/vendor/pdfmake/build/vfs_fonts.js"></script>

  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <!-- Custom Theme Scripts -->
    <script src="<?php echo $assetBase;?>/gv/build/js/custom.min.js"></script>
    <!-- Dropzone.js -->
    <script src="<?php echo $assetBase;?>/vendor/dropzone/dist/min/dropzone.min.js"></script>
    <!-- Myscripts -->
    <script src="<?php echo $assetBase;?>/gv/js/myscripts.js"></script>
    <script>
    $(document).ready(function() {
        @if(!View::hasSection('title'))
        var titleText = '';
        var activeMenu = $('.nav.child_menu li.current-page > a, .nav.side-menu li.active > a, .nav.side-menu li.current-page > a').last();
        if (activeMenu.length > 0) {
            var clone = activeMenu.clone();
            clone.find('span, i').remove();
                document.title = titleText + " - " + document.title;
            }
        }
        @endif
    });
    </script>
  </body>
  <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('app.google_analytics_id') }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '{{ setting("app.google_analytics_id") }}');
</script>


</html>

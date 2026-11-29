<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@hasSection('title')@yield('title') - @endif{{ setting('app.school_name', 'TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN') }}</title>
  @hasSection('disable_auto_refresh')
  @else
  <meta http-equiv="refresh" content="3600">
  @endif
  <!-- Bootstrap -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/v4-shims.min.css" rel="stylesheet">
  <!-- NProgress -->
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/nprogress/nprogress.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/iCheck/skins/flat/green.css" rel="stylesheet">

  <!-- bootstrap-progressbar -->
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
  <!-- JQVMap -->
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/jqvmap/dist/jqvmap.min.css" rel="stylesheet" />
  <!-- bootstrap-daterangepicker -->
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
  <!-- Datatables -->
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

  <!-- jquery -->
  @if(View::hasSection('class_setup_asset_fix'))
    <script src="{{ in_array(request()->getHost(), ['kotora.edu.vn', 'www.kotora.edu.vn'], true) ? '/public/vendor' : '/vendor' }}/jquery/dist/jquery.min.js"></script>
  @else
    <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
  @endif
  <!-- Custom Theme Style -->

  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <link href="<?php echo env('CDN_URL'); ?>/public/gv/build/css/custom.min.css" rel="stylesheet">
  <link href="<?php echo env('CDN_URL'); ?>/public/css/custom.css" rel="stylesheet">
  <!-- Modern UI Overlay -->
  <link href="/css/modern-overlay.css" rel="stylesheet">
  <!-- <meta name="csrf-token" content="{{ csrf_token() }}" /> -->
</head>

<body class="nav-md">
<style>
  /* === Admin Sidebar Polish === */
  .left_col, .left_col .scroll-view {
    overflow-x: hidden !important;
  }
  .left_col .scroll-view {
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    -ms-overflow-style: none;
  }
  .left_col .scroll-view::-webkit-scrollbar {
    display: none;
  }

  /* Menu sections */
  .menu_section { margin-bottom: 6px; }
  .menu_section h3 {
    font-size: 11px !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    font-weight: 600 !important;
    padding: 12px 15px 6px !important;
    margin: 0 !important;
    opacity: 0.6;
  }
  /* Side menu items */
  .nav.side-menu > li > a {
    font-size: 13px !important;
    border-radius: 0 !important;
    transition: all .15s ease !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: flex !important;
    align-items: center !important;
    position: relative !important;
    width: 100% !important;
    padding: 8px 35px 8px 15px !important;
  }
  .nav.side-menu > li > a > i {
    width: 22px !important;
    text-align: center;
    margin-right: 6px;
    font-size: 14px;
  }
  .nav.side-menu > li > a .fa-chevron-down,
  .nav.side-menu > li > a .fa-chevron-up {
    font-size: 10px !important;
    position: absolute !important;
    right: 15px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    float: none !important;
    margin: 0 !important;
  }
  /* Child menus */
  .nav.child_menu {
    border-left: none !important;
  }
  .nav-md ul.nav.child_menu li::before, .nav-md ul.nav.child_menu li::after, .nav.child_menu > li::before, .nav.child_menu > li::after {
    /* bullets and tree lines restored */
  }
  .nav.child_menu > li > a {
    font-size: 13px !important;
    padding: 10px 15px 10px 30px !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    color: rgba(255,255,255,0.7) !important;
    border-radius: 6px !important;
    margin: 2px 10px !important;
    transition: all 0.2s;
  }
  .nav.child_menu > li > a::before {
    /* bullet restored */
  }
  .nav.child_menu > li > a:hover, .nav.child_menu > li.active > a, .nav.child_menu > li.current-page > a {
    background: rgba(255,255,255,0.1) !important;
    color: #fff !important;
  }
  /* Improve parent margin & override ugly Gentellella borders */
  .nav.side-menu > li > a {
    margin: 2px 10px !important;
    border-radius: 6px !important;
  }
  .nav.side-menu > li.active > a {
    text-shadow: none !important;
    box-shadow: none !important;
  }
  .nav.side-menu > li.current-page, .nav.side-menu > li.active, 
  .nav.child_menu > li.current-page, .nav.child_menu > li.active,
  .nav-sm .nav.side-menu li.active-sm {
    border-right: none !important;
  }
  /* Sidebar arrow & child menu indent */
  .active a span.fa {
    margin-right: -7px !important;
  }
  .nav.child_menu li {
    padding-left: 0px !important;
  }
  /* Profile area */
  .profile.clearfix { display:flex !important; align-items:center !important; gap:10px !important; padding:14px 15px !important; margin:0 !important; border-bottom:1px solid rgba(255,255,255,0.1) !important; }
  .profile .profile_pic { width:36px !important; flex-shrink:0 !important; float:none !important; }
  .profile .profile_pic .profile_img { width:36px !important; height:36px !important; border-radius:10px !important; background:rgba(255,255,255,0.15) !important; object-fit:contain !important; }
  .profile .profile_info { margin-left:0 !important; padding:0 !important; float:none !important; flex:1; min-width:0; }
  .profile .profile_info span { display:block; font-size:11px; opacity:0.6; }
  .profile .profile_info a { font-size:13px; text-decoration:none; }
  .profile.clearfix + br { display:none; }

  <?php $sidebarColor = setting('app.sidebar_color', ''); if($sidebarColor): ?>
  .left_col, .nav_title { background-color: <?php echo htmlspecialchars($sidebarColor); ?> !important; }
  .left_col .menu_section h3, .left_col .profile_info span, .left_col .profile_info h2, .left_col .profile_info a { color: rgba(255,255,255,0.85) !important; }
  .nav-sm .nav.side-menu > li > a, .nav.side-menu > li > a { color: rgba(255,255,255,0.8) !important; }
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
/* === Sidebar menu spacing === */
.nav.side-menu > li > a { margin: 2px 0px !important; }
</style>
  <div class="container body">
    <div class="main_container">
      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">
          <div class="navbar nav_title" style="border: 0;">
            <a href="/admincp/dashboard" class="site_title"><i class="fa fa-university"></i> <span>{{ setting('app.sidebar_brand', 'VKU!') }}</span></a>
          </div>

          <div class="clearfix"></div>



          <!-- sidebar menu -->
          <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            @if(session('ad_nav_template') === 'demo1')
              @include('admincp.partials.admin_template_header_nativation_demo1')
            @elseif(session('ad_nav_template') === 'demo2')
              @include('admincp.partials.admin_template_header_nativation_demo2')
            @else
            <?php if (session()->get('email') == "") { ?>
              <meta http-equiv="refresh" content="2;url=/sv/" />
            <?php } else if (session()->get('emailadmin') == "admin" || session()->get('emailtchc') != "") { ?>
              <div class="menu_section">
                <h3>Quản lý chung</h3>
                <ul class="nav side-menu">

                  <li><a href="{{ route('admin.settings.index') }}"><i class="fa fa-cog"></i> Cấu hình hệ thống</a></li>
                  <li><a><i class="fa fa-newspaper-o"></i> Quản lý nội dung<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.notification.index'); ?>">Thông báo hệ thống</a></li>
                      <li><a href="{{ route('ad.cms.get.list') }}">Tin tức & Thông báo</a></li>
                      <li><a href="{{ route('ad.cms_page.index') }}">Trang thông tin</a></li>
                    </ul>
                  </li>
                </ul>
              </div>

              <div class="menu_section">
                <h3>Double Check</h3>
                <ul class="nav side-menu">
                  <li><a href="/admincp/doublecheck"><i class="fa fa-database"></i> Tất cả Tables</a></li>
                  <li><a><i class="fa fa-cogs"></i> Danh mục hệ thống<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/doublecheck/table_namhoc">Năm học</a></li>
                      <li><a href="/admincp/doublecheck/table_hocky">Học kỳ</a></li>
                      <li><a href="/admincp/doublecheck/table_namhoc_hocky">Năm học - Học kỳ</a></li>
                      <li><a href="/admincp/doublecheck/table_khoa">Khoa</a></li>
                      <li><a href="/admincp/doublecheck/table_nganh">Ngành</a></li>
                      <li><a href="/admincp/doublecheck/table_khoahoc">Khóa học</a></li>
                      <li><a href="/admincp/doublecheck/table_options">Options</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-building"></i> Tổ chức<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/doublecheck/table_donvi">Đơn vị</a></li>
                      <li><a href="/admincp/doublecheck/table_donvi_phongban">Phòng ban</a></li>
                      <li><a href="/admincp/doublecheck/table_hocphan_loai">Loại học phần</a></li>
                      <li><a href="/admincp/doublecheck/table_lopsh_chucvu">Chức vụ lớp SH</a></li>
                      <li><a href="/admincp/doublecheck/table_lopsh_roles">Roles lớp SH</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-money"></i> Học phí & Đơn giá<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/doublecheck/table_hocphi_dongia">Đơn giá HP</a></li>
                      <li><a href="/admincp/doublecheck/table_hocphi_dongia_linhvuc">Đơn giá lĩnh vực</a></li>
                      <li><a href="/admincp/doublecheck/table_trongso">Trọng số</a></li>
                      <li><a href="/admincp/doublecheck/table_trongso_hp">Trọng số HP</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-graduation-cap"></i> Chương trình ĐT<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/doublecheck/table_khungchuongtrinh_htdaotao">Hình thức ĐT</a></li>
                      <li><a href="/admincp/doublecheck/table_khungchuongtrinh_trinhdo">Trình độ</a></li>
                      <li><a href="/admincp/doublecheck/table_lichthi_hinhthuc">Hình thức thi</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-shield"></i> Hệ thống<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/doublecheck/table_audit_trail">Audit Trail</a></li>
                      <li><a href="/admincp/doublecheck/table_static_provinces">Tỉnh thành</a></li>
                      <li><a href="/admincp/doublecheck/table_settings">Settings</a></li>
                      <li><a href="/admincp/doublecheck/table_user_permissions">Phân quyền</a></li>
                    </ul>
                  </li>
                </ul>
              </div>

              <div class="menu_section">
                <h3>Quản lý người dùng</h3>
                <ul class="nav side-menu">
                  <li><a href="/ctsv/quan-ly-sinh-vien/danhsach"><i class="fa fa-mortar-board"></i> Quản lý sinh viên</a></li>
                  <li><a><i class="fa fa-users"></i>Giảng viên<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.dsdonvi'); ?>">Danh sách Đơn vị</a></li>
                      <li><a href="<?php echo route('ad.getgiangvien'); ?>">Danh sách Giảng viên</a></li>
                      <li><a href="<?php echo route('ad.getcanbo'); ?>">Danh sách cán bộ</a></li>
                      <li><a href="<?php echo route('ad.getchucnangnhiemvu'); ?>">Danh sách chức năng nhiệm vụ</a></li>
                    </ul>
                  </li>
                  <li><a href="<?php echo route('ad.nguoidung.index'); ?>"><i class="fa fa-key"></i> Người dùng phân cấp</a></li>
                  <li><a href="<?php echo route('ad.invite.index'); ?>"><i class="fa fa-envelope"></i> Lời mời kích hoạt</a></li>
                </ul>
              </div>
            <?php
            }
            if (session()->get('emailadmin') == "admin"  && session()->get('emailtchc') == "") {
            ?>
              <div class="menu_section">
                <h3>Phòng Đào tạo</h3>
                <ul class="nav side-menu">

                  <li><a><i class="fa fa-graduation-cap"></i>Học phần <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSHocPhan'); ?>">Danh sách Học phần</a></li>
                      <li><a href="<?php echo route('ad.getThemLopHP'); ?>">Thêm lớp học phần</a></li>
                    </ul>
                  </li>

                <li><a><i class="fa fa-table"></i> Chương trình<span class="fa fa-chevron-down"></span></a>
                  <ul class="nav child_menu">
                    <li><a href="/admincp/chuong-trinh-dao-tao#"> Theo khoa</a></li>
                    <li><a href="/admincp/chuong-trinh-dao-tao/all.html"> Toàn khoá</a></li>
                  </ul>
                </li>

                <li><a><i class="fa fa-table"></i> Đề cương chi tiết<span class="fa fa-chevron-down"></span></a>
                  <ul class="nav child_menu">
                    <li><a href="{{URL::to('admincp/decuong/khgd-khung-chuong-trinh/142')}}">Kế hoạch giảng dạy</a></li>
                    <li><a href="{{URL::to('admincp/decuong/danh-sach-de-cuong/0/146')}}">Danh sách đề cương</a></li>
                    <li><a href="{{URL::to('admincp/decuong/danh-sach-chuan-dau-ra-chung/142')}}">Chuẩn đầu ra chung</a></li>
                  </ul>
                </li>

                  <li><a><i class="fa fa-book"></i> Đăng ký học <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDotDKTC'); ?>">Cấu hình đợt đăng ký tín chỉ</a></li>
                      <li><a href="<?php echo route('ad.getSVDaDangKy'); ?>">Danh sách đăng ký khối lượng học tập</a></li>
                      <li><a href="#">Danh sách chưa xác nhận</a></li>
                      <li><a href="<?php echo route('ad.dangkytinchi.getSVChuaDangKy'); ?>">Danh sách chưa đăng ký</a></li>
                      <li><a href="<?php echo route('ad.getDSLopHPCheck'); ?>">Thống kê đăng ký tín chỉ</a></li>
                      <li><a href="<?php echo route('ad.getKhoiLuongTong'); ?>">Thống kê khối lượng học tập Đại học</a></li>
                      <li><a href="<?php echo route('ad.dssvlhp'); ?>">Thống kê khối lượng chi tiết_Toàn</a></li>
                      <li><a href="<?php echo route('ad.getKhoiLuongTong2'); ?>">Thống kê khối lượng học tập Học ghép</a></li>
                      <li><a href="<?php echo route('ad.dangkytinchi.getThongKeHocGhep'); ?>">Thống kê đăng ký học ghép</a></li>
                      <li>---------------------------------------</li>
                      <li><a href="<?php echo route('ad.khaosat.getThongKeHocGhep'); ?>">Thống kê khảo sát học ghép</a></li>
                      <li><a href="<?php echo route('ad.khaosat.getThongKeMoLop'); ?>">Thống kê khảo sát mở lớp</a></li>
                      <li><a href="<?php echo route('ad.khaosat.getThongKeMoLop2'); ?>">Thống kê F, D</a></li>
                      <li>---------------------------------------</li>
                      <li><a href="<?php echo route('ad.getKiemTraDangKy'); ?>">1. Thống kê lớp LT, TH trục trặc</a></li>
                      <li><a href="<?php echo route('ad.getKiemTraLopHocPhan'); ?>">2. Thống kê lớp học phần trục trặc</a></li>
                      <li><a href="<?php echo route('ad.getDSLopHPReport'); ?>">3. Thống kê phân bổ lớp / sỉ sổ</a></li>
                      <li><a href="<?php echo route('ad.getKiemTraLSVDangKyTrung'); ?>">4. Thống kê SV đăng ký dúp</a></li>
                      <li><a href="/admincp/hoc-phi/thongkeHPTrucTrac">5. Thống kê nộp HP chưa có lớp</a></li>
                      <li><a href="/admincp/hoc-phi/thongkeHPTrucTrac2">5. Thống kê có lớp chưa nộp HP</a></li>
                      <li><a href="<?php echo route('ad.getKiemTraLSVRoadmap'); ?>">6. Thống kê sai roadmap</a></li>
                      <li><a href="<?php echo route('ad.getKiemTraLThayThe'); ?>">7. Học phần thay thế đang tổ chức</a></li>
                      <li>---------------------------------------</li>
                      <li><a href="<?php echo route('ad.getDSLopHPReportExcel'); ?>">Số lượng đăng ký theo lớp học phần</a></li>
                      <li><a href="<?php echo route('ad.getKhoiLuongTongExcel'); ?>">Chi tiết khối lượng SV đăng ký</a></li>
                    </ul>
                  </li>

                  <li><a><i class="fa fa-institution"></i>Lớp học phần <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHP'); ?>">Danh sách lớp học phần</a></li>
                      <li><a href="/admincp/kiem-tra-dang-ky">Danh sách LHP có thực hành</a></li>
                      <li><a href="<?php echo route('ad.getDSLopHPTiengAnh'); ?>">Danh sách lớp TA quy đổi</a></li>
                      <li><a href="<?php echo route('ad.getDSLoplopGDPG'); ?>">Danh sách lớp GDGP</a></li>
                      <li><a href="<?php echo route('ad.getDSLoplopGDTC'); ?>">Danh sách lớp GDTC</a></li>
                      <li><a href="<?php echo route('ad.getDSLopHPReport'); ?>">Phân bổ lớp / sỉ sổ</a></li>
                      <li><a href="<?php echo route('ad.getThemLopHP'); ?>">Thêm lớp học phần</a></li>
                      <li><a href="<?php echo route('ad.getHPhaThongKe'); ?>">Thống kê điểm học phần</a></li>
                      <li><a href="<?php echo route('ad.getHPhaThongKe'); ?>">Thống kê triển khai LHP</a></li>
                    </ul>
                  </li>

                <li><a><i class="fa fa-file-text"></i> Quản lý kiểm tra<span class="fa fa-chevron-down"></span></a>
                  <ul class="nav child_menu">
                    <li><a href="<?php echo route('ad.examcourse.index'); ?>">Kiểm tra bài tập</a></li>
                    <li><a href="<?php echo route('ad.examfinal.index'); ?>">Thi kết thúc HP</a></li>
                    <li><a href="<?php echo route('ad.exam.index'); ?>">Quản lý bài thi</a></li>
                  </ul>
                </li>

                  <li><a><i class="fa fa-book"></i>Thời khóa biểu <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDiemdanh'); ?>">Lịch học hôm nay</a></li>
                      <li><a href="<?php echo route('ad.getTimNgayTrong'); ?>">Tìm TKB trống</a></li>
                      <li><a href="<?php echo route('ad.getTKBToanKhoa'); ?>">TKB toàn khóa</a></li>
                      <li><a href="<?php echo route('ad.getTKBGV'); ?>">TKB Giảng viên</a></li>
                      <li><a href="<?php echo route('ad.getTKBGVCN'); ?>">Lịch sinh hoạt chủ nhiệm</a></li>
                      <li><a href="<?php echo route('ad.getTKBSeminar'); ?>">Lịch đăng ký seminar</a></li>
                      <li><a href="#">Lịch phòng học</a></li>
                      <li><a href="#">Tìm phòng trống</a></li>
                      <li><a href="<?php echo route('ad.getThemLopHPTKB'); ?>">Thêm TKB</a></li>
                      <li><a href="/admincp/thoi-khoa-bieu-nmn?nmn=true">TKB Nhập môn ngành &KNM</a></li>
                    </ul>
                  </li>

                <li><a><i class="fa fa-institution"></i> Lớp Đồ án <span class="fa fa-chevron-down"></span></a>
                  <ul class="nav child_menu">
                    <li><a href="<?php echo route('ad.getDSLopHPDoAn'); ?>">Danh sách đồ án</a></li>
                    <li><a href="<?php echo route('ad.getDSLopHPThucTap'); ?>">Danh sách thực tập doanh nghiệp</a></li>
                    <li><a href="<?php echo route('ad.getThemLopHPDoAn'); ?>">Thêm đồ án</a></li>
                    <li><a href="<?php echo route('ad.getDAKhongBaoVe'); ?>">Danh sách không được bảo vệ</a></li>
                    <li><a href="<?php echo route('ad.getDSDotBaoVe'); ?>">Danh sách hội đồng</a></li>
                    <li><a href="<?php echo route('ad.getDAKhongBaoVe'); ?>">Nhập điểm đồ án</a></li>
                  </ul>
                </li>

                <li><a><i class="fa fa-table"></i> Học vụ<span class="fa fa-chevron-down"></span></a>
                  <ul class="nav child_menu">
                    <li><a href="<?php echo route('ad.getlopSH'); ?>">Học vụ theo lớp</a></li>
                    <li><a href="<?php echo route('ad.ketquahocvu'); ?>">Kết quả học vụ</a></li>
                    <li><a href="<?php echo route('ad.getInDiem'); ?>">In bảng điểm sinh viên</a>
                  </ul>
                </li>

                <li><a href="<?php echo route('ad.getDSLoptotnghiep'); ?>"><i class="fa fa-table"></i> Xét tốt nghiệp </a></li>

                <li><a><i class="fa fa-table"></i> Thống kê<span class="fa fa-chevron-down"></span></a>
                  <ul class="nav child_menu">
                    <li><a href="<?php echo route('ad.quymo'); ?>">Quy mô sinh viên</a></li>
                    <li><a href="<?php echo route('ad.chonthoigian'); ?>">Thống kê học vụ</a></li>
                    <li><a href="<?php echo route('ad.thongKeGioGiang'); ?>">Thống kê giờ giảng</a></li>
                    <li><a href="<?php echo route('ad.thongKeGiangVien'); ?>">Thống kê giảng viên</a></li>
                    <li><a href="<?php echo route('ad.getTinhHinhPhongMay'); ?>">Thống kê sử dụng phòng</a></li>
                    <li><a href="<?php echo route('ad.thongkedangkychuyennganh'); ?>">Thống kê đăng ký chuyên ngành</a></li>
                    <li><a href="<?php echo route('ad.thongkedangkytoancau'); ?>">Thống kê đăng ký GCP</a></li>
                  </ul>
                </li>

                <li><a href="<?php echo route('ad.progress.index'); ?>"><i class="fa fa-line-chart"></i> Tiến độ học viên</a></li>
              </div>
            <?php
            }
            if (session()->get('emailcsvc') != null) {
            ?>
              <div class="menu_section">
                <h3>Cơ sở vật chất</h3>
                <ul class="nav side-menu">
                  <li><a href="<?php echo route('ad.csvc.dashboard'); ?>"><i class="fa fa-tachometer"></i> Dashboard CSVC</a></li>
                  <li><a href="<?php echo route('ad.dsphonghoc'); ?>">Thống kê sử dụng phòng</a></li>
                  <li><a href="<?php echo route('ad.phong.index'); ?>"><i class="fa fa-building"></i> Quản lý phòng</a></li>
                  <li><a><i class="fa fa-check-square-o"></i> Điểm danh<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDiemdanh'); ?>">Quản lý điểm danh</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVang'); ?>">Thống kê SV vắng</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVangHomNay'); ?>">Thống kê SV vắng hôm nay</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVangTuanNay'); ?>">Thống kê SV vắng tuần nay</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-calendar-times-o"></i> Báo nghỉ dạy bù<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSBN'); ?>">Báo nghỉ - dạy bù</a></li>
                      <li><a href="<?php echo route('ad.getBaoNghi'); ?>">Báo nghỉ theo ngày</a></li>
                      <li><a href="<?php echo route('ad.getDSBN'); ?>">Báo bù theo ngày</a></li>
                      <li><a href="<?php echo route('ad.getThongKeGiangDay'); ?>">Thống kê tiến độ giảng dạy</a></li>
                      <li><a href="<?php echo route('ad.getThongKeBaoNghi'); ?>">Thống kê nghỉ bù</a></li>
                    </ul>
                  </li>

                  <li><a><i class="fa fa-home"></i> Quản lý đơn<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <li><a href="<?php echo route('ad.getThongKeTheoDoiDon'); ?>">Theo dõi đơn</a></li>


                    </ul>
                  </li>
                </ul>
              </div>
            <?php
            }
            if (session()->get('emailthanhtra') != null) {
            ?>
              <div class="menu_section">
                <h3>Thanh tra - pháp chế</h3>
                <ul class="nav side-menu">
                  <li><a><i class="fa fa-check-square-o"></i> Điểm danh<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDiemdanh'); ?>">Quản lý điểm danh</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVang'); ?>">Thống kê SV vắng</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVangHomNay'); ?>">Thống kê SV vắng hôm nay</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVangTuanNay'); ?>">Thống kê SV vắng tuần nay</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-calendar-times-o"></i> Báo nghỉ dạy bù<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSBN'); ?>">Báo nghỉ - dạy bù</a></li>
                      <li><a href="<?php echo route('ad.getBaoNghi'); ?>">Báo nghỉ theo ngày</a></li>
                      <li><a href="<?php echo route('ad.getDSBN'); ?>">Báo bù theo ngày</a></li>
                      <li><a href="<?php echo route('ad.getThongKeGiangDay'); ?>">Thống kê tiến độ giảng dạy</a></li>
                      <li><a href="<?php echo route('ad.getThongKeBaoNghi'); ?>">Thống kê nghỉ bù</a></li>
                    </ul>
                  </li>

                  <li><a><i class="fa fa-home"></i> Quản lý đơn<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <li><a href="<?php echo route('ad.getThongKeTheoDoiDon'); ?>">Theo dõi đơn</a></li>


                    </ul>
                  </li>
                </ul>
              </div>
            <?php
            }
            if (session()->get('emailkhaothi') != null) {
            ?>
              <div class="menu_section">
                <h3>Khảo thí</h3>
                <ul class="nav side-menu">

                  <li><a><i class="fa fa-table"></i> Lớp học phần <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('khaothi.getDSLopHP'); ?>">Nhập điểm lớp HP</a></li>
                      <li><a href="<?php echo route('khaothi.getDSLopDoan'); ?>">Nhập điểm lớp đồ án</a></li>
                      <!--<li><a href="<?php echo route('khaothi.getDSLopHP'); ?>">Quản lý đợt nhập điểm</a></li>  -->

                      <li><a href="<?php echo route('khaothi.timsinhvien'); ?>">Truy vét điểm SV</a></li>
                      <li><a href="<?php echo route('khaothi.phodiem'); ?>">Thống kê phổ điểm</a></li>

                    </ul>
                  </li>
                  <li><a><i class="fa fa-institution"></i> Lớp Đồ án <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDoAn'); ?>">Danh sách đồ án</a></li>
                      <li><a href="/danh-sach-khong-cho-bao-ve/98">Danh sách không được bảo vệ</a></li>
                      <li><a href="/danh-sach-cho-bao-ve/98">Danh sách bảo vệ</a></li>
                      <li><a href="<?php echo route('ad.getDSDotBaoVe'); ?>">Danh sách hội đồng</a></li>
                      <li><a href="<?php echo route('ad.getDAKhongBaoVe'); ?>">Nhập điểm đồ án</a></li>
                    </ul>
                  </li>


                  <li><a><i class="fa fa-table"></i> Quản lý thi <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/khaothi/lichthi/danh-sach">Quản lý đợt thi</a></li>
                      <li><a href="/admincp/hoan-thi/view">Quản lý SV hoãn thi</a></li>
                      <li><a href="/khaothi/lichthi/danh-sach-thi-lai">Quản lý đợt hoãn thi</a></li>
                      <li><a href="#">Quản lý cán bộ coi thi</a></li>
                    </ul>
                  </li>

                  <li><a><i class="fa fa-table"></i> Nhập, nộp điểm <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('khaothi.gettinhtrangnhapdiem'); ?>">Quản lý nhập điểm</a></li>
                      <li><a href="<?php echo route('khaothi.gettinhtrangnhapdiemgv'); ?>">Quản lý tình trạng nhập điểm GV</a></li>
                      <li><a href="<?php echo route('khaothi.viewall_nhanbangdiem'); ?>">Quản lý nộp bản cứng diểm</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-table"></i> Thống kê <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <li><a href="<?php echo route('admin.khaosat.danhsachmau'); ?>"><i class="fa fa-user"></i>Quản lý mẫu khảo sát</a></li>
                      <li><a href="#">Giảng viên chưa nộp điểm</a></li>
                      <li><a href="/admincp/khao-sat/thongKeLopHocPhan">Khảo sát lớp học phần</a></li>
                      <li><a href="/admincp/khao-sat/khao-sat-hoc-phan">Khảo sát sự cần thiết của học phần</a></li>


                    </ul>
                  </li>
                  <li><a href="/khaothi/khoa-diem"><i class="fa fa-table"></i> Khoá điểm <span class="fa fa-chevron-down"></span></a></li>

                </ul>
              </div>

            <?php
            }
            if (session()->get('emailtv') != null) {
            ?>
              <div class="menu_section">
                <h3>Kế hoạch tài chính</h3>
                <ul class="nav side-menu">

                  <li><a><i class="fa fa-table"></i> Học phí <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getHPSV'); ?>">Nộp học phí</a></li>
                      <li><a href="<?php echo route('ad.getBienLai'); ?>">Tra cứu biên lai</a></li>
                      <li><a href="<?php echo route('ad.thongkeHPTrucTrac'); ?>">Rà soát HP và lớp HP</a></li>

                    </ul>
                  </li>

                  <li><a><i class="fa fa-table"></i> Thiết lập <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getThietLap'); ?>">Thiết lập thời gian nộp</a></li>
                      <li><a href="<?php echo route('ad.getSuaHoaDon'); ?>">Thiết lập mã HP</a></li>
                      <li><a href="<?php echo route('ad.getDonGiaHinhThuc'); ?>">Thiết lập đơn giá</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-table"></i> Miễn giảm HP <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getMienGiamHocPhi'); ?>">Miễn giảm</a></li>
                      <li><a href="<?php echo route('ad.getMienGiamGiaHan'); ?>">Gia hạn</a></li>
                      <li><a href="<?php echo route('ad.getGiam'); ?>">Giảm Học phí</a></li>
                    </ul>
                  </li>

                  <li><a><i class="fa fa-table"></i> Thống kê <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getHPThongKe'); ?>">Thống kê học phí chung</a></li>
                      <li><a href="<?php echo route('ad.getHPThongKeHocMoi'); ?>">Thống kê học phí học mới</a></li>
                      <li><a href="<?php echo route('ad.getHPThongKeHocLai'); ?>">Thống kê học phí học lại</a></li>
                      <li><a href="#">----------------</a></li>
                      <li><a href="<?php echo route('ad.getHPThongKeGDQP'); ?>">Thống kê GDQP</a></li>
                      <li><a href="<?php echo route('ad.getHPThongKeGDTC'); ?>">Thống kê GDTC</a></li>
                      <li><a href="<?php echo route('ad.getHPThongKeBHYT'); ?>">Thống kê BHYT</a></li>
                      <!--<li><a href="/chunhiem/nohp">Danh sách nợ học phí</a></li>-->
                      <li><a href="#">----------------</a></li>
                      <li><a href="<?php echo route('ad.luu_cache_hocphi'); ?>">1. Tạo cache nợ học phí CACHE</a></li>
                      <li><a href="<?php echo route('ad.thongkeNoHP'); ?>">2. Thống kê nợ học phí</a></li>
                      <li><a href="#">----------------</a></li>
                      <li><a target="_blank" href="<?php echo route('ad.getGVCN'); ?>">Thống kê lớp sinh hoạt</a></li>
                      <li><a href="<?php echo route('ad.thongKeGioGiang'); ?>">Thống kê giờ giảng</a></li>
                      <li><a href="/admincp/hoc-phi/thongkeHPTrucTrac">Thống kê nộp HP chưa có lớp</a></li>
                      <li><a href="/admincp/hoc-phi/thongkeHPTrucTrac2">Thống kê có lớp chưa nộp HP</a></li>

                    </ul>
                  </li>
                </ul>
              </div>

            <?php
            }
            if (session()->get('emailctsv') != null) {
            ?>
              <div class="menu_section">
                <h3>Công tác sinh viên</h3>
                <ul class="nav side-menu">


                  <li><a><i class="fa fa-mortar-board"></i>Quản lý sinh viên<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <li><a href="http://vku.udn.vn/nhaphoc2021">Quản lý sinh viên nhập học</a></li>
                      <li><a href="/ctsv/quan-ly-sinh-vien/danhsach">Quản lý sinh viên</a></li>
                      <li><a href="#">Quản lý cựu sinh viên</a></li>
                      <li><a href="/admincp/tk-hocvu/quymo">Quy mô sinh viên</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-table"></i> Chính sách SV <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/hoc-phi/thongkeTuyenSinhRieng">Quản lý tuyển sinh riêng</a></li>
                      <li><a href="<?php echo route('ad.getMienGiamHocPhi'); ?>">Miễn giảm</a></li>
                      <li><a href="<?php echo route('ad.getMienGiamGiaHan'); ?>">Gia hạn</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-users"></i>Chăm sóc SV<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDiemdanh'); ?>">Quản lý điểm danh</a></li>
                      <li><a href="<?php echo route('ctsv.getNoHP'); ?>">Quản lý điểm danh SV nợ HP</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVangHomNay'); ?>">Thống kê SV vắng hôm nay</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVangTuanNay'); ?>">Thống kê SV vắng tuần qua</a></li>
                      <li><a href="<?php echo route('ad.getDSSVVang'); ?>">Thống kê SV vắng</a></li>
                      <li><a href="<?php echo route('ad.getzalotemp1'); ?>">Zalo template 1</a></li>

                    </ul>
                  </li>
                  <li><a><i class="fa fa-users"></i>Công tác GVCN <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('gvcn.getGVCN'); ?>"><i class="fa fa-user"></i>Quản lý lớp sinh hoạt</a></li>
                      <li><a href="<?php echo route('gvcn.getBanCanSu'); ?>"><i class="fa fa-user"></i>Danh sách Ban cán sự</a></li>
                      <li><a href="<?php echo route('ad.getlopSH'); ?>"><i class="fa fa-user"></i>Xét học vụ</a></li>
                      <li><a href="<?php echo route('ad.ketquahocvu'); ?>"><i class="fa fa-user"></i>Xét học vụ toàn khóa</a></li>
                      <li><a href="<?php echo route('gvcn.getGVCNNoHP'); ?>"><i class="fa fa-user"></i>Danh sách nợ học phí</a></li>
                      <li><a href="/chunhiem/diem-ren-luyen-tat-ca"><i class="fa fa-flag"></i>Xét điểm rèn luyện</a></li>
                      <li><a href="<?php echo route('ctsv.diemrenluyen-excel'); ?>"><i class="fa fa-briefcase"></i>Xuất điểm rèn luyện</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-users"></i>Công tác họp lớp <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getTKBGVCN'); ?>"><i class="fa fa-user"></i>Lịch sinh hoạt chủ nhiệm</a></li>
                      <li><a href="<?php echo route('ad.hoplop.listhoplop.nullable'); ?>"><i class="fa fa-user"></i>Quản lý biên bản họp lớp</a></li>
                      <li><a href="<?php echo route('ad.hoplop.noidungdukien.nullable'); ?>"><i class="fa fa-user"></i>Nội dung dự kiến</a></li>
                      <li><a href="<?php echo route('ad.hoplop.tonghopphanhoi.nullable'); ?>"><i class="fa fa-user"></i>Tổng hợp phản hồi</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-users"></i>Khảo sát thống kê<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.thongkekhaosatvieclam'); ?>"><i class="fa fa-user"></i>Khảo sát việc làm</a></li>
                    </ul>
                  </li>
                </ul>
              </div>

            <?php
            }
            ?>
            @endif

            <?php
            if (session()->get('emailtrungtam') != null) {
            ?>
              <div class="menu_section">
                <h3>🔴 Trung tâm đào tạo</h3>
                <ul class="nav side-menu">
                  {{-- 🎯 Quản lý đào tạo --}}
                  <li><a><i class="fa fa-graduation-cap"></i> Chương trình <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/chuong-trinh">Danh sách chương trình</a></li>
                      <li><a href="/admincp/center/chuong-trinh/them">Thêm chương trình</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-cubes"></i> Khóa học <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/khoa-hoc">Danh sách khóa học</a></li>
                      <li><a href="/admincp/center/khoa-hoc/them">Thêm khóa học mới</a></li>
                    </ul>
                  </li>
                  <li><a><i class="fa fa-users"></i> Lớp học <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/lop-hoc">Danh sách lớp</a></li>
                      <li><a href="/admincp/center/lop-hoc/them">Thêm lớp học</a></li>
                    </ul>
                  </li>
                  <li><a href="/admincp/center/lich-day"><i class="fa fa-calendar"></i> Lịch dạy trực tuyến</a></li>
                  <li><a href="/admincp/center/don-xin-nghi"><i class="fa fa-envelope-o"></i> Đơn xin nghỉ</a></li>

                  {{-- 📝 Kiểm tra & đánh giá --}}
                  <li><a><i class="fa fa-pencil-square-o"></i> Kiểm tra & Thi <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/quiz">Quiz theo bài</a></li>
                      <li><a href="/admincp/center/thi">Đề thi cuối HP</a></li>
                      <li><a href="/admincp/center/kiem-tra-dau-vao/quan-ly">Quản lý bài thi đầu vào</a></li>
                      <li><a href="/admincp/center/kiem-tra-dau-vao">Kết quả kiểm tra đầu vào</a></li>
                      <li><a href="/admincp/center/bai-tap">Bài tập về nhà</a></li>
                    </ul>
                  </li>

                  {{-- 👥 Quản lý người dùng --}}
                  <li><a><i class="fa fa-user-circle"></i> Học viên & GV <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/hoc-vien">Danh sách học viên</a></li>
                      <li><a href="/admincp/center/giang-vien">Danh sách giảng viên</a></li>
                    </ul>
                  </li>

                  {{-- 📅 Lịch & vận hành --}}
                  <li><a><i class="fa fa-calendar"></i> Vận hành <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/bao-luu">Bảo lưu lớp học</a></li>
                    </ul>
                  </li>

                  {{-- 📊 Báo cáo --}}
                  <li><a><i class="fa fa-bar-chart"></i> Báo cáo <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="/admincp/center/bao-cao/lop-hoc">Lịch sử lớp học</a></li>
                      <li><a href="/admincp/center/bao-cao/giang-day">Lịch sử giảng dạy</a></li>
                    </ul>
                  </li>
                </ul>
              </div>
            <?php
            }
            ?>

          </div>
          <!-- /sidebar menu -->

          <!-- /menu footer buttons -->
          <div class="sidebar-footer hidden-small">
            <!-- <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Logout" href="login.html">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a> -->
          </div>
          <!-- /menu footer buttons -->
        </div>
      </div>

      <!-- top navigation -->
      <div class="top_nav">
        <div class="nav_menu">
          <nav>
            <style>
              .toggle {
                width: 120px
              }
            </style>
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              <a id="header_search_toggle" style="cursor:pointer"><i class="fa fa-search"></i></a>
            </div>

            <ul class="nav navbar-nav navbar-right">
              <li class="">
                <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                  <img src="{{ setting('app.logo_url', url('public/gv/images/img.jpg')) }}" alt="">Admin
                  <span class="fa fa-angle-down"></span>
                </a>
                <ul class="dropdown-menu dropdown-usermenu pull-right">
                  <li><a href="/gv/logout"><i class="fa fa-sign-out pull-right"></i> Đăng xuất</a></li>
                </ul>
              </li>
              <li class="">
                <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                  📅 Đang xem: {{ $currentAcademicYearLabel }}
                  <span class=" fa fa-angle-down"></span>
                </a>

                <ul class="dropdown-menu dropdown-usermenu pull-right" onclick="event.stopPropagation()" style="min-width: 420px;">
                  <li>
                    <?php
                    $array = array();
                    ?>
                    <div class="row" style="padding-top:10px;">
                      <div class="col-xs-1"></div>
                      <div class="col-xs-4">
                        <div class="form-group">
                          <label for="hocky" class="control-label">Học kỳ:</label>
                          <select name="hocky" id="hocky" class="form-control">
                            <?php
                            $hk1 = "";
                            $hk2 = "";
                            $hk3 = "";
                            ?>
                            @if ($nh_hienhanh2['hocky']==1)
                            @php
                            $hk1 = "selected";
                            @endphp
                            @elseif ($nh_hienhanh2['hocky']==2)
                            @php
                            $hk2 = "selected";
                            @endphp
                            @elseif ($nh_hienhanh2['hocky']==3)
                            @php
                            $hk3 = "selected";
                            @endphp
                            @endif
                            <option {{$hk1}} value="1">Học kỳ 1</option>
                            <option {{$hk2}} value="2">Học kỳ 2</option>
                            <option {{$hk3}} value="3">Học kỳ hè</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-xs-4">
                        <div class="form-group">
                          <label for="namhoc" class="control-label">Năm học:</label>
                          <select class="namhoc form-control col-md-5" id="namhoc">
                            @foreach ($allnamhoc as $item)
                            <?php

                            if (!in_array($item->id, $array)) $array[] = $item->id;
                            else continue;
                            $namhientai = "";
                            ?>
                            @if ($nh_hienhanh2['id']==$item->id)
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
                          </select>
                        </div>
                      </div>

                      <div class="col-xs-3 nopadding-left">
                        <label class="control-label"></label>
                        <div class="form-control-static">
                          <script>
                            function changehocky() {
                              namhoc = $('#namhoc').val();
                              hocky = $('#hocky').val();

                              console.log('Changing to:', namhoc, hocky);

                              // Save via AJAX then reload with params
                              fetch('{{ route("admin.preferences.setNamHoc") }}', {
                                  method: 'POST',
                                  headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                  },
                                  body: JSON.stringify({
                                    namhoc_id: namhoc,
                                    hocky: hocky
                                  })
                                })
                                .then(response => response.json())
                                .then(data => {
                                  console.log('Saved:', data);
                                  // Reload with params
                                  const url = new URL(window.location.href);
                                  url.searchParams.set('namhoc', namhoc);
                                  url.searchParams.set('hocky', hocky);
                                  window.location.href = url.toString();
                                })
                                .catch(error => {
                                  console.error('Error:', error);
                                  // Fallback
                                  window.location.assign("/gv/doi-hoc-ky?namhoc=" + namhoc + "&hocky=" + hocky);
                                });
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
          {{ setting('app.footer_text', '©Bản quyền thuộc về Đại học Đà Nẵng - Trường Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn') }}
        </div>
        <div class="clearfix"></div>
      </footer>
      <!-- /footer content -->
    </div>
  </div>

  <!-- jQuery -->
  @unless(View::hasSection('class_setup_asset_fix'))
    <script src="{{ asset('vendor/jquery/dist/jquery.min.js') }}"></script>
  @endunless
  <!-- Bootstrap -->
  @if(View::hasSection('class_setup_asset_fix'))
    <script src="{{ in_array(request()->getHost(), ['kotora.edu.vn', 'www.kotora.edu.vn'], true) ? '/public/vendor' : '/vendor' }}/bootstrap/dist/js/bootstrap.min.js"></script>
  @else
    <script src="{{ asset('vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>
  @endif
  <!-- FastClick -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/fastclick/lib/fastclick.js"></script>
  <!-- NProgress -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/nprogress/nprogress.js"></script>
  <!-- Chart.js -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/Chart.js/dist/Chart.min.js"></script>
  <!-- gauge.js -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/gauge.js/dist/gauge.min.js"></script>
  <!-- bootstrap-progressbar -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
  <!-- iCheck -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/iCheck/icheck.min.js"></script>
  <!-- Skycons -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/skycons/skycons.js"></script>
  <!-- Flot -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/Flot/jquery.flot.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/Flot/jquery.flot.pie.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/Flot/jquery.flot.time.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/Flot/jquery.flot.stack.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/Flot/jquery.flot.resize.js"></script>
  <!-- Flot plugins -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/flot.orderbars/js/jquery.flot.orderBars.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/flot-spline/js/jquery.flot.spline.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/flot.curvedlines/curvedLines.js"></script>
  <!-- DateJS -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/DateJS/build/date.js"></script>
  <!-- JQVMap -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/jqvmap/dist/jquery.vmap.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/jqvmap/dist/maps/jquery.vmap.world.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
  <!-- bootstrap-daterangepicker -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/moment/min/moment.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
  <!-- Datatables -->
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/jszip/dist/jszip.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/pdfmake/build/pdfmake.min.js"></script>
  <script src="<?php echo env('CDN_URL'); ?>/public/vendor/pdfmake/build/vfs_fonts.js"></script>


  <!-- Custom Theme Scripts -->
  <script src="{{ url('public/gv/build/js/custom.min.js') }}"></script>
  <?php
  if (Session::get("flash_message") != "") {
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
              <?php echo Session::get("flash_message"); ?></div>
          </div>
        </div>
      </div>
    </div>
    <script type="text/javascript">
      $(document).ready(function() {

        $('#alert').modal('show');
        $('#alert').attr('class', 'modal show fade in')

        $(".close").click(function() {
          $("#alert").remove();
          $(".modal-backdrop").remove();
          $(".modal-open").removeClass("modal-open");
        });
        $("#alert").click(function() {
          $("#alert").remove();
          $(".modal-backdrop").remove();
          $(".modal-open").removeClass("modal-open");

        });
      });
    </script>
  <?php
    Session::put("flash_message", null);
  }
  ?>

  <style>
    #search .modal-dialog { width: 680px !important; max-width: 95vw !important; }
  </style>
  <div class="modal fade" id="search">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><i class="fa fa-search"></i> Tìm sinh viên</h4>
        </div>
        <div class="modal-body" id="search_content">
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    $(document).ready(function() {
      // Only the header search icon triggers the search modal
      $("#header_search_toggle").click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        $.get("/admincp/tim-sinh-vien-ajax", function(data) {
          $("#search_content").html(data);
          $('#search').modal('show');
          setTimeout(function() { $('#masv').first().focus(); }, 300);
        });
      });

      // Ensure body scroll is restored when search modal is hidden
      $('#search').on('hidden.bs.modal', function() {
        $('body').removeClass('modal-open').css('overflow', '');
        $('.modal-backdrop').remove();
      });
    });
  </script>

  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('app.google_analytics_id') }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', '{{ setting("app.google_analytics_id") }}');
  </script>
  <script>
    $(document).ready(function() {
        @if(!View::hasSection('title'))
        var titleText = '';
        var activeMenu = $('.nav.child_menu li.current-page > a, .nav.side-menu li.active > a, .nav.side-menu li.current-page > a').last();
        if (activeMenu.length > 0) {
            var clone = activeMenu.clone();
            clone.find('span, i').remove();
            titleText = clone.text().trim();
        }
        
        if (!titleText) {
            var heading = $('.module-head h3, .x_title h2, h1.page-title').first();
            if (heading.length > 0) {
                titleText = heading.text().trim();
            }
        }
        
        if (titleText) {
            document.title = titleText + " - " + document.title;
        }
        @endif
    });
  </script>
</body>

</html>
